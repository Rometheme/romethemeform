import { useLayoutEffect } from '../wp';

interface RevealOptions {
  selector?: string;
  y?: number;
  stagger?: number;
  dependencies?: unknown[];
}

export function useReveal(scope: { current: Element | null }, options: RevealOptions = {}) {
  const { selector = '[data-reveal]', y = 16, stagger = 0.06, dependencies = [] } = options;

  useLayoutEffect(() => {
    const root = scope.current;
    if (!root || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const elements = Array.from(root.querySelectorAll<HTMLElement>(selector));
    elements.forEach((element, index) => {
      element.style.setProperty('--rtm-reveal-y', `${y}px`);
      element.style.setProperty('--rtm-reveal-delay', `${index * stagger}s`);
      element.classList.add('rtm-reveal-enter');
    });

    return () => {
      elements.forEach((element) => {
        element.classList.remove('rtm-reveal-enter');
        element.style.removeProperty('--rtm-reveal-y');
        element.style.removeProperty('--rtm-reveal-delay');
      });
    };
  }, [scope, selector, y, stagger, ...dependencies]);
}
