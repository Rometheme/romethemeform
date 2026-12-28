import { ActionHooks, FilterHooks } from './hooks';
import { EventSystem } from './events';
import * as uiComponents from '../components/ui';
import PanelCard from '../components/PanelCard';
import * as wp from '../wp';

const components = {
  ...uiComponents,
  PanelCard,
};

type ReactRoot = ReturnType<typeof wp.createRoot>;

const reactRoots = new WeakMap<HTMLElement, ReactRoot>();

function mount(container: HTMLElement, element: Parameters<ReactRoot['render']>[0]): () => void {
  if (!(container instanceof HTMLElement)) {
    throw new Error('[RTMForm] Invalid React mount container.');
  }

  if (reactRoots.has(container)) {
    throw new Error('[RTMForm] A React root is already mounted in this container.');
  }

  const root = wp.createRoot(container);
  reactRoots.set(container, root);
  root.render(element);

  let mounted = true;
  return () => {
    if (!mounted) return;
    mounted = false;
    if (reactRoots.get(container) !== root) return;
    root.unmount();
    reactRoots.delete(container);
  };
}

const react = Object.freeze({
  createElement: (...args: any[]) => wp.createElement(...args),
  get Fragment() {
    return wp.Fragment;
  },
  createRoot: (...args: any[]) => wp.createRoot(...args),
  mount,
  useState: (...args: any[]) => wp.useState(...args),
  useEffect: (...args: any[]) => wp.useEffect(...args),
  useRef: (...args: any[]) => wp.useRef(...args),
  useMemo: (...args: any[]) => wp.useMemo(...args),
  useCallback: (...args: any[]) => wp.useCallback(...args),
});

export const rtmform = {
  version: window.RTMFORM_DASHBOARD?.version ?? '1.2.9',
  hooks: {
    actions: new ActionHooks(),
    filters: new FilterHooks(),
  },
  events: new EventSystem(),
  components,
  react,
};

if (typeof window !== 'undefined') {
  window.rtmform = rtmform;
}
