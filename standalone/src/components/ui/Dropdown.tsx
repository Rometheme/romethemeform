import { useEffect, useRef, useState } from '../../wp';
import { Icon } from '../icons';
import type { IconName } from '../icons';
import IconButton from './IconButton';
import type { SegmentedOption } from '../../types/ui';

interface DropdownProps<T extends string> {
  label: string;
  options: SegmentedOption<T>[];
  value?: T;
  triggerIcon?: IconName;
  disabled?: boolean;
  className?: string;
  onSelect: (value: T) => void;
}

export default function Dropdown<T extends string>({ label, options, value, triggerIcon, disabled, className = '', onSelect }: DropdownProps<T>) {
  const [open, setOpen] = useState(false);
  const ref = useRef(null);
  const current = options.find((o) => o.value === value);

  useEffect(() => {
    if (!open) return;
    const onDown = (e: MouseEvent) => {
      if (ref.current && !(ref.current as HTMLElement).contains(e.target as Node)) setOpen(false);
    };
    const onKey = (e: KeyboardEvent) => e.key === 'Escape' && setOpen(false);
    document.addEventListener('mousedown', onDown);
    document.addEventListener('keydown', onKey);
    return () => {
      document.removeEventListener('mousedown', onDown);
      document.removeEventListener('keydown', onKey);
    };
  }, [open]);

  return (
    <div ref={ref} className={`rtm-dropdown${open ? ' is-open' : ''}${current ? ' is-active' : ''} ${className}`.trim()}>
      {triggerIcon ? (
        <IconButton
          icon={triggerIcon}
          label={label}
          ariaHasPopup="menu"
          ariaExpanded={open}
          disabled={disabled}
          className="rtm-dropdown__icon-trigger"
          onClick={() => setOpen(!open)}
        />
      ) : (
        <button
          type="button"
          className="rtm-dropdown__toggle"
          aria-haspopup="menu"
          aria-expanded={open}
          disabled={disabled}
          onClick={() => setOpen(!open)}
        >
          {current?.label ?? label}
          <Icon name="chevron-down" size={14} className="rtm-dropdown__chevron" />
        </button>
      )}
      {open && (
        <ul className="rtm-dropdown__menu" role="menu">
          {options.map((option) => (
            <li key={option.value} role="none">
              <button
                type="button"
                role="menuitem"
                className={`rtm-dropdown__item${option.value === value ? ' is-active' : ''}`}
                onClick={() => {
                  setOpen(false);
                  onSelect(option.value);
                }}
              >
                {option.label}
                {option.locked && <Icon name="lock" size={12} />}
              </button>
            </li>
          ))}
        </ul>
      )}
    </div>
  );
}
