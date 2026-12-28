import { useEffect, useRef, useState } from '../wp';
import { rtmform } from '../rtmform';

export const PAGE_MOUNT_HOOK = 'rtmform/page_mount';
export const PAGE_UNMOUNT_HOOK = 'rtmform/page_unmount';

export interface PageExtensionContext {
  element: HTMLDivElement;
  path: string;
  params: URLSearchParams;
  navigate: (path: string) => void;
}

interface PageExtensionSlotProps {
  path: string;
  params: URLSearchParams;
  navigate: (path: string) => void;
  fallback?: any;
  className?: string;
}

export default function PageExtensionSlot({
  path,
  params,
  navigate,
  fallback = null,
  className = '',
}: PageExtensionSlotProps) {
  const elementRef = useRef(null) as { current: HTMLDivElement | null };
  const [claimed, setClaimed] = useState(false);

  useEffect(() => {
    const element = elementRef.current;
    if (!element) return;

    setClaimed(false);

    const actions = rtmform.hooks.actions;
    const context: PageExtensionContext = { element, path, params, navigate };
    const mounted = new Map<number, (() => void) | null>();
    const claimedIds = new Set<number>();

    type ActionRegistration = ReturnType<typeof actions.getActions>[number];

    const syncClaimed = () => {
      setClaimed(claimedIds.size > 0 || element.childNodes.length > 0);
    };

    const mountRegistration = (registration: ActionRegistration) => {
      if (mounted.has(registration.id)) return;
      mounted.set(registration.id, null);

      const beforeCount = element.childNodes.length;
      const cleanup = actions.runAction(PAGE_MOUNT_HOOK, registration, context);
      const didClaim =
        typeof cleanup === 'function' ||
        cleanup === true ||
        element.childNodes.length > beforeCount;

      if (didClaim) {
        claimedIds.add(registration.id);
      }

      if (typeof cleanup === 'function') {
        const stillExists = actions.getActions(PAGE_MOUNT_HOOK).some((item) => item.id === registration.id);
        if (mounted.has(registration.id) && stillExists) {
          mounted.set(registration.id, cleanup as () => void);
        } else {
          claimedIds.delete(registration.id);
          try {
            (cleanup as () => void)();
          } catch (error) {
            console.error('Error cleaning up a page extension:', error);
          }
        }
      }

      syncClaimed();
    };

    const unmountRegistration = (registrationId: number) => {
      if (!mounted.has(registrationId)) return;
      const cleanup = mounted.get(registrationId);
      mounted.delete(registrationId);
      claimedIds.delete(registrationId);

      if (typeof cleanup === 'function') {
        try {
          cleanup();
        } catch (error) {
          console.error('Error cleaning up a page extension:', error);
        }
      }

      syncClaimed();
    };

    const unsubscribe = actions.subscribe(PAGE_MOUNT_HOOK, (change) => {
      if (change.type === 'added') {
        mountRegistration(change.registration);
      } else {
        unmountRegistration(change.registration.id);
      }
    });

    actions.getActions(PAGE_MOUNT_HOOK).forEach(mountRegistration);

    return () => {
      unsubscribe();
      actions.doAction(PAGE_UNMOUNT_HOOK, context);
      [...mounted.keys()].reverse().forEach(unmountRegistration);
      element.replaceChildren();
    };
  }, [path, params, navigate]);

  return (
    <>
      <div
        ref={elementRef}
        className={`rtmform-page-extension-slot ${className}`.trim()}
        data-page-path={path}
      />
      {!claimed && fallback}
    </>
  );
}
