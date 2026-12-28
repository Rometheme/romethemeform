import { createPortal, useEffect } from '../../wp';
import { Icon } from '../icons';
import IconButton from './IconButton';
import type { ToastMessage } from '../../hooks/useToast';

interface ToastProps {
  toast: ToastMessage | null;
  onDismiss: () => void;
  duration?: number;
  placement?: 'default' | 'center-bottom';
}

export default function Toast({
  toast,
  onDismiss,
  duration = 4000,
  placement = 'default',
}: ToastProps) {
  useEffect(() => {
    if (!toast) return;
    const timer = window.setTimeout(onDismiss, duration);
    return () => window.clearTimeout(timer);
  }, [toast]);

  if (!toast) return null;

  const content = (
    <div
      className={`rtm-toast rtm-toast--${toast.tone}${placement === 'center-bottom' ? ' rtm-toast--center-bottom' : ''}`}
      role="status"
      aria-live="polite"
    >
      <Icon name={toast.tone === 'success' ? 'check' : 'alert'} />
      <span>{toast.text}</span>
      <IconButton icon="x" label="Dismiss" variant="ghost" size="sm" className="rtm-toast__close" onClick={onDismiss} />
    </div>
  );

  if (placement !== 'center-bottom') return content;

  const portalTarget =
    document.getElementById('rtmform-root') ?? document.getElementById('my-plugin-root') ?? document.body;

  return createPortal(content, portalTarget);
}
