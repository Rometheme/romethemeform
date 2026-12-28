import { useCallback, useRef, useEffect, useState, createPortal, __ } from '../../wp';
import IconButton from './IconButton';

interface DrawerProps {
  open: boolean;
  title: string;
  footer?: any;
  onClose: () => void;
  children?: any;
}

const EXIT_FALLBACK_MS = 240;

const portalTarget = () =>
  document.getElementById('rtmform-root') ?? document.getElementById('my-plugin-root') ?? document.body;

export default function Drawer({ open, title, footer, onClose, children }: DrawerProps) {
  const ref = useRef(null);
  const [closing, setClosing] = useState(false);
  const closingRef = useRef(false);
  const timerRef = useRef(null as ReturnType<typeof setTimeout> | null);

  const clearTimer = useCallback(() => {
    if (timerRef.current !== null) {
      clearTimeout(timerRef.current);
      timerRef.current = null;
    }
  }, []);

  const finishClose = useCallback(() => {
    if (!closingRef.current) return;
    clearTimer();
    closingRef.current = false;
    setClosing(false);
    onClose();
  }, [clearTimer, onClose]);

  const close = useCallback(() => {
    if (closingRef.current) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      onClose();
      return;
    }

    closingRef.current = true;
    setClosing(true);
    clearTimer();
    timerRef.current = setTimeout(finishClose, EXIT_FALLBACK_MS);
  }, [onClose, clearTimer, finishClose]);

  useEffect(() => {
    if (!open) return;
    clearTimer();
    closingRef.current = false;
    setClosing(false);
  }, [open, clearTimer]);

  useEffect(() => {
    return () => clearTimer();
  }, [clearTimer]);

  useEffect(() => {
    if (!open) return;
    const previous = document.activeElement as HTMLElement | null;
    const onKey = (e: KeyboardEvent) => e.key === 'Escape' && close();
    document.addEventListener('keydown', onKey);
    (ref.current as HTMLElement | null)?.querySelector<HTMLElement>('.rtm-drawer__panel')?.focus();

    return () => {
      document.removeEventListener('keydown', onKey);
      previous?.focus();
    };
  }, [open, close]);

  if (!open) return null;

  return createPortal(
    <div ref={ref} className={`rtm-drawer${closing ? ' is-closing' : ''}`}>
      <div className="rtm-drawer__backdrop" onClick={() => close()} />
      <aside
        className="rtm-drawer__panel"
        role="dialog"
        aria-modal="true"
        aria-label={title}
        tabIndex={-1}
        onAnimationEnd={(event) => {
          if (closing && event.target === event.currentTarget && event.animationName === 'rtm-drawer-exit') {
            finishClose();
          }
        }}
      >
        <header className="rtm-drawer__head">
          <h2 className="rtm-drawer__title">{title}</h2>
          <IconButton icon="x" label={__('Close', 'romethemeform')} onClick={() => close()} />
        </header>
        <div className="rtm-drawer__body">{children}</div>
        {footer && <footer className="rtm-drawer__foot">{footer}</footer>}
      </aside>
    </div>,
    portalTarget()
  );
}
