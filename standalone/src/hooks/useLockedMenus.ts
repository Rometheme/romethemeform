import { useEffect, useState } from '../wp';
import { invalidateResources } from './useCachedResource';

const MENU_RESOURCES: Record<string, string[]> = {
  'form-builder': ['forms', 'forms:entries', 'forms:settings'],
  'woo-builder': ['themebuilder:woo-builder'],
  'mega-menu': ['megamenu'],
  'popup-builder': ['popup'],
};

let locked: string[] = Array.isArray(window.MY_PLUGIN?.lockedMenus) ? window.MY_PLUGIN!.lockedMenus! : [];
const listeners = new Set<(value: string[]) => void>();

export function setLockedMenus(next: string[] | undefined, invalidate = true) {
  if (!Array.isArray(next)) return;
  const changed = [...new Set([...locked, ...next])].filter((path) => locked.includes(path) !== next.includes(path));
  if (!changed.length) return;

  locked = next;
  if (invalidate) invalidateResources(changed.flatMap((path) => MENU_RESOURCES[path] ?? []));
  listeners.forEach((listener) => listener(locked));
}

export function syncMenuLock(path: string, isLocked: boolean) {
  if (locked.includes(path) === isLocked) return;
  setLockedMenus(isLocked ? [...locked, path] : locked.filter((p) => p !== path), false);
}

export function useLockedMenus(): string[] {
  const [value, setValue] = useState(locked);

  useEffect(() => {
    listeners.add(setValue);
    setValue(locked);
    return () => {
      listeners.delete(setValue);
    };
  }, []);

  return value;
}
