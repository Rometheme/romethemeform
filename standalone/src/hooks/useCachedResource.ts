import { useState, useEffect, useCallback, useRef } from '../wp';

type Updater<T> = T | null | ((prev: T | null) => T | null);

const store = new Map<string, unknown>();
const pending = new Map<string, Promise<unknown>>();

function request<T>(key: string, fetcher: () => Promise<T>): Promise<T> {
  let job = pending.get(key) as Promise<T> | undefined;
  if (!job) {
    job = fetcher().finally(() => pending.delete(key));
    pending.set(key, job);
  }
  return job;
}

export function invalidateResources(keys: string[]) {
  keys.forEach((key) => {
    store.delete(key);
    pending.delete(key);
  });
}

export function prefetchResource<T>(key: string, fetcher: () => Promise<T>) {
  if (store.has(key) || pending.has(key)) return;
  request(key, fetcher)
    .then((data) => store.set(key, data))
    .catch(() => undefined);
}

export function useCachedResource<T>(key: string, fetcher: () => Promise<T>) {
  const [data, setState] = useState((store.get(key) as T | undefined) ?? null);
  const [error, setError] = useState('');
  const [loading, setLoading] = useState(false);
  const fetcherRef = useRef(fetcher);
  fetcherRef.current = fetcher;

  const setData = useCallback(
    (next: Updater<T>) =>
      setState((prev: T | null) => {
        const value = typeof next === 'function' ? (next as (p: T | null) => T | null)(prev) : next;
        if (value === null) store.delete(key);
        else store.set(key, value);
        return value;
      }),
    [key]
  );

  const load = useCallback(async () => {
    setLoading(true);
    setError('');
    try {
      setData(await request(key, () => fetcherRef.current()));
    } catch (e) {
      if (!store.has(key)) setError((e as Error).message);
    } finally {
      setLoading(false);
    }
  }, [key, setData]);

  useEffect(() => {
    setState((store.get(key) as T | undefined) ?? null);
    load();
  }, [load]);

  return { data: data as T | null, setData, error, loading, reload: load };
}
