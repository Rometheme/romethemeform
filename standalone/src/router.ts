import { useState, useEffect, useCallback } from './wp';
import { rtmform } from './rtmform';

function readLocation(): string {
  const params = new URLSearchParams(window.location.search);
  return params.get('path') ?? '';
}

function splitPath(full: string): [string, URLSearchParams] {
  const index = full.indexOf('?');
  return index < 0
    ? [full, new URLSearchParams()]
    : [full.slice(0, index), new URLSearchParams(full.slice(index + 1))];
}

export function pathToUrl(full: string): string {
  const [path] = splitPath(full);
  const url = new URL(window.location.href);
  if (path) {
    url.searchParams.set('path', path);
  } else {
    url.searchParams.delete('path');
  }
  return url.toString();
}

export function navigateToPath(path: string): void {
  window.history.pushState({}, '', pathToUrl(path));
  window.dispatchEvent(new PopStateEvent('popstate'));
}

export function usePath(): [string, (path: string) => void, URLSearchParams] {
  const [location, setLocation] = useState(readLocation);

  useEffect(() => {
    const onPop = () => {
      const next = readLocation();
      setLocation(next);
      const [newPath] = splitPath(next);
      rtmform.events.emit('routeChanged', { path: newPath });
      rtmform.hooks.actions.doAction('routeChanged', { path: newPath });
    };
    window.addEventListener('popstate', onPop);
    return () => window.removeEventListener('popstate', onPop);
  }, []);

  const navigate = useCallback((next: string) => {
    window.history.pushState({}, '', pathToUrl(next));
    const current = readLocation();
    setLocation(current);
    const [nextPath] = splitPath(current);
    rtmform.events.emit('routeChanged', { path: nextPath });
    rtmform.hooks.actions.doAction('routeChanged', { path: nextPath });
  }, []);

  const [path] = splitPath(location);
  const params = new URLSearchParams(window.location.search);

  return [path, navigate, params];
}

export function linkTo(path: string, navigate: (path: string) => void) {
  return {
    href: pathToUrl(path),
    onClick: (e: MouseEvent) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
      e.preventDefault();
      navigate(path);
    },
  };
}
