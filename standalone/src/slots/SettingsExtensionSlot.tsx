import { useEffect, useRef } from '../wp';
import { rtmform } from '../rtmform';

export const SETTINGS_TAB_MOUNT_HOOK = 'rtmform/settings_tab_mount';
export const SETTINGS_TAB_UNMOUNT_HOOK = 'rtmform/settings_tab_unmount';

export interface SettingsExtensionContext {
  element: HTMLDivElement;
  tab: string;
}

interface SettingsExtensionSlotProps {
  tab: string;
  className?: string;
}

export default function SettingsExtensionSlot({ tab, className = '' }: SettingsExtensionSlotProps) {
  const elementRef = useRef(null) as { current: HTMLDivElement | null };

  useEffect(() => {
    const element = elementRef.current;
    if (!element) return;

    const actions = rtmform.hooks.actions;
    const context: SettingsExtensionContext = { element, tab };
    const mounted = new Map<number, (() => void) | null>();

    type ActionRegistration = ReturnType<typeof actions.getActions>[number];

    const mountRegistration = (registration: ActionRegistration) => {
      if (mounted.has(registration.id)) return;
      mounted.set(registration.id, null);

      const cleanup = actions.runAction(SETTINGS_TAB_MOUNT_HOOK, registration, context);
      if (typeof cleanup === 'function') {
        const stillExists = actions.getActions(SETTINGS_TAB_MOUNT_HOOK).some((item) => item.id === registration.id);
        if (mounted.has(registration.id) && stillExists) {
          mounted.set(registration.id, cleanup as () => void);
        } else {
          try {
            (cleanup as () => void)();
          } catch (error) {
            console.error('Error cleaning up a settings extension:', error);
          }
        }
      }
    };

    const unmountRegistration = (registrationId: number) => {
      if (!mounted.has(registrationId)) return;
      const cleanup = mounted.get(registrationId);
      mounted.delete(registrationId);

      if (typeof cleanup === 'function') {
        try {
          cleanup();
        } catch (error) {
          console.error('Error cleaning up a settings extension:', error);
        }
      }
    };

    const unsubscribe = actions.subscribe(SETTINGS_TAB_MOUNT_HOOK, (change) => {
      if (change.type === 'added') {
        mountRegistration(change.registration);
      } else {
        unmountRegistration(change.registration.id);
      }
    });

    actions.getActions(SETTINGS_TAB_MOUNT_HOOK).forEach(mountRegistration);

    return () => {
      unsubscribe();
      actions.doAction(SETTINGS_TAB_UNMOUNT_HOOK, context);
      [...mounted.keys()].reverse().forEach(unmountRegistration);
      element.replaceChildren();
    };
  }, [tab]);

  return (
    <div
      ref={elementRef}
      className={`rtmform-settings-extension-slot ${className}`.trim()}
      data-settings-tab={tab}
    />
  );
}
