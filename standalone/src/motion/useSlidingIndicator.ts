import { useCallback, useEffect, useLayoutEffect } from '../wp';

interface SlidingIndicatorOptions {
  activeSelector?: string;
}

export function useSlidingIndicator(
  scope: { current: HTMLElement | null },
  indicator: { current: HTMLElement | null },
  activeKey: unknown,
  options: SlidingIndicatorOptions = {}
) {
  const { activeSelector = '.is-active' } = options;

  const place = useCallback(() => {
    const root = scope.current;
    const bar = indicator.current;
    if (!root || !bar) return;

    const target = root.querySelector(activeSelector) as HTMLElement | null;
    if (!target) {
      bar.style.visibility = 'hidden';
      return;
    }

    bar.style.left = `${target.offsetLeft}px`;
    bar.style.top = `${target.offsetTop}px`;
    bar.style.width = `${target.offsetWidth}px`;
    bar.style.height = `${target.offsetHeight}px`;
    bar.style.visibility = 'visible';
  }, [scope, indicator, activeSelector]);

  useLayoutEffect(place, [place, activeKey]);

  useEffect(() => {
    const root = scope.current;
    if (!root || typeof ResizeObserver === 'undefined') return;

    const observer = new ResizeObserver(place);
    observer.observe(root);
    Array.from(root.children)
      .filter((child) => child !== indicator.current)
      .forEach((child) => observer.observe(child));

    return () => observer.disconnect();
  }, [activeKey, indicator, place, scope]);
}
