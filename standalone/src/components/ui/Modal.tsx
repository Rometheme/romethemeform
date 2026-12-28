import { useCallback, useRef, useEffect, useState, createPortal } from '../../wp';
import IconButton from './IconButton';
import type { ModalSize } from '../../types/ui';

interface ModalProps {
  open: boolean;
  label: string;
  size?: ModalSize;
  dismissible?: boolean;
  onClose: () => void;
  children?: any;
}

const EXIT_FALLBACK_MS = 240;

const portalTarget = () =>
  document.getElementById('rtmform-root') ??
  document.getElementById('rtm-quickstart-root') ??
  document.getElementById('my-plugin-root') ??
  document.body;

export default function Modal({
  open,
  label,
  size = 'md',
  dismissible = true,
  onClose,
  children,
}: ModalProps) {
  const ref = useRef(null);
  const closeRef = useRef(null);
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
    if (!dismissible || closingRef.current) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      onClose();
      return;
    }

    closingRef.current = true;
    setClosing(true);
    clearTimer();
    timerRef.current = setTimeout(finishClose, EXIT_FALLBACK_MS);
  }, [dismissible, onClose, clearTimer, finishClose]);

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
    const { body, documentElement } = document;
    const previousOverflow = body.style.overflow;
    const previousPadding = body.style.paddingRight;
    const scrollbarWidth = window.innerWidth - documentElement.clientWidth;
    const onKey = (event: KeyboardEvent) => {
      if (event.key === 'Escape') close();
    };

    if (scrollbarWidth > 0) {
      const currentPadding = parseFloat(window.getComputedStyle(body).paddingRight) || 0;
      body.style.paddingRight = `${currentPadding + scrollbarWidth}px`;
    }
    body.style.overflow = 'hidden';
    document.addEventListener('keydown', onKey);
    (closeRef.current as HTMLElement | null)?.querySelector('button')?.focus();

    return () => {
      body.style.overflow = previousOverflow;
      body.style.paddingRight = previousPadding;
      document.removeEventListener('keydown', onKey);
      previous?.focus();
    };
  }, [open, dismissible, close]);

  if (!open) return null;

  return createPortal(
    <div ref={ref} className={`rtm-modal rtm-modal--${size}${closing ? ' is-closing' : ''}`}>
      <div className="rtm-modal__backdrop" onClick={() => close()} />
      <div
        className="rtm-modal__dialog"
        role="dialog"
        aria-modal="true"
        aria-label={label}
        onAnimationEnd={(event) => {
          if (closing && event.target === event.currentTarget && event.animationName === 'rtm-modal-exit') {
            finishClose();
          }
        }}
      >
        <span ref={closeRef} className="rtm-modal__close">
          <IconButton
            icon="x"
            label="Close"
            variant="ghost"
            disabled={!dismissible}
            onClick={() => close()}
          />
        </span>
        {children}
      </div>
    </div>,
    portalTarget()
  );
}
