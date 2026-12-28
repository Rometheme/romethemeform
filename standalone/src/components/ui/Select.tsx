import { useEffect, useRef, useState, createPortal } from '../../wp';
import { Icon } from '../icons';
import type { IconName } from '../icons';
import type { SegmentedOption } from '../../types/ui';

interface SelectProps<T extends string> {
  options: SegmentedOption<T>[];
  value: T;
  prefix?: string;
  icon?: IconName;
  ariaLabel?: string;
  disabled?: boolean;
  block?: boolean;
  className?: string;
  onChange: (value: T) => void;
}

interface MenuPosition {
  top: number;
  left: number;
  width: number;
  maxHeight: number;
  above: boolean;
}

const MENU_GAP = 6;
const MENU_MAX = 280;

let uid = 0;

const portalTarget = () =>
  document.getElementById('rtmform-root') ?? document.getElementById('my-plugin-root') ?? document.body;

export default function Select<T extends string>({
  options,
  value,
  prefix,
  icon,
  ariaLabel,
  disabled,
  block,
  className = '',
  onChange,
}: SelectProps<T>) {
  const rootRef = useRef(null);
  const menuRef = useRef(null);
  const idRef = useRef(`rtm-select-${++uid}`);
  const [open, setOpen] = useState(false);
  const [active, setActive] = useState(-1);
  const [position, setPosition] = useState(null as MenuPosition | null);

  const selectedIndex = options.findIndex((o) => o.value === value);
  const current = options[selectedIndex];
  const label = ariaLabel || prefix || '';
  const classes = ['rtm-select', block ? 'rtm-select--block' : '', current?.description ? 'rtm-select--described' : '', disabled ? 'is-disabled' : '', open ? 'is-open' : '', className]
    .filter(Boolean)
    .join(' ');

  const place = () => {
    const root = rootRef.current as HTMLElement | null;
    if (!root) return;
    const rect = root.getBoundingClientRect();
    const below = window.innerHeight - rect.bottom - MENU_GAP * 2;
    const aboveSpace = rect.top - MENU_GAP * 2;
    const above = below < Math.min(MENU_MAX, 160) && aboveSpace > below;
    setPosition({
      top: above ? rect.top - MENU_GAP : rect.bottom + MENU_GAP,
      left: rect.left,
      width: rect.width,
      maxHeight: Math.max(120, Math.min(MENU_MAX, above ? aboveSpace : below)),
      above,
    });
  };

  const openMenu = (index = selectedIndex) => {
    if (disabled || !options.length) return;
    place();
    setActive(index < 0 ? 0 : index);
    setOpen(true);
  };

  const close = (refocus = true) => {
    setOpen(false);
    if (refocus) ((rootRef.current as HTMLElement | null)?.querySelector('button') as HTMLButtonElement | null)?.focus();
  };

  const choose = (index: number) => {
    const option = options[index];
    if (!option || option.locked) return;
    close();
    if (option.value !== value) onChange(option.value);
  };

  useEffect(() => {
    if (!open) return;
    const onDown = (e: MouseEvent) => {
      const target = e.target as Node;
      const root = rootRef.current as HTMLElement | null;
      const menu = menuRef.current as HTMLElement | null;
      if (root?.contains(target) || menu?.contains(target)) return;
      close(false);
    };
    const onScroll = (e: Event) => {
      const menu = menuRef.current as HTMLElement | null;
      if (menu && menu.contains(e.target as Node)) return;
      place();
    };
    document.addEventListener('mousedown', onDown);
    window.addEventListener('resize', place);
    window.addEventListener('scroll', onScroll, true);
    return () => {
      document.removeEventListener('mousedown', onDown);
      window.removeEventListener('resize', place);
      window.removeEventListener('scroll', onScroll, true);
    };
  }, [open]);

  useEffect(() => {
    if (!open || active < 0) return;
    const menu = menuRef.current as HTMLElement | null;
    (menu?.children[active] as HTMLElement | undefined)?.scrollIntoView({ block: 'nearest' });
  }, [open, active]);

  useEffect(() => {
    if (disabled && open) setOpen(false);
  }, [disabled]);

  const step = (from: number, dir: number) => {
    for (let i = 1; i <= options.length; i++) {
      const next = (from + dir * i + options.length) % options.length;
      if (!options[next].locked) return next;
    }
    return from;
  };

  const onKeyDown = (e: KeyboardEvent) => {
    if (disabled) return;
    if (!open) {
      if (['ArrowDown', 'ArrowUp', 'Enter', ' '].includes(e.key)) {
        e.preventDefault();
        openMenu();
      }
      return;
    }
    switch (e.key) {
      case 'ArrowDown':
        e.preventDefault();
        setActive(step(active, 1));
        break;
      case 'ArrowUp':
        e.preventDefault();
        setActive(step(active, -1));
        break;
      case 'Home':
        e.preventDefault();
        setActive(step(-1, 1));
        break;
      case 'End':
        e.preventDefault();
        setActive(step(options.length, -1));
        break;
      case 'Enter':
      case ' ':
        e.preventDefault();
        choose(active);
        break;
      case 'Escape':
        e.preventDefault();
        e.stopPropagation();
        close();
        break;
      case 'Tab':
        close(false);
        break;
    }
  };

  const listId = `${idRef.current}-list`;

  return (
    <div ref={rootRef} className={classes}>
      {icon && (
        <span className="rtm-select__icon" aria-hidden="true">
          <Icon name={icon} size={12} />
        </span>
      )}
      <span className="rtm-select__value" aria-hidden="true" title={current?.label}>
        {current?.image && <img className="rtm-select__image" src={current.image} alt="" />}
        {prefix && `${prefix} `}
        {current?.label}
        {current?.description && <span className="rtm-select__description">{current.description}</span>}
      </span>
      <Icon name="chevron-down" size={14} className="rtm-select__chevron" />
      <button
        type="button"
        className="rtm-select__input"
        role="combobox"
        aria-haspopup="listbox"
        aria-expanded={open}
        aria-controls={open ? listId : undefined}
        aria-activedescendant={open && active >= 0 ? `${idRef.current}-${active}` : undefined}
        aria-label={current ? `${label} ${current.label}`.trim() : label}
        disabled={disabled}
        onClick={() => (open ? close() : openMenu())}
        onKeyDown={onKeyDown}
      />
      {open &&
        position &&
        createPortal(
          <ul
            ref={menuRef}
            id={listId}
            role="listbox"
            aria-label={label}
            className={`rtm-select__menu${position.above ? ' is-above' : ''}`}
            style={{
              top: `${position.top}px`,
              left: `${position.left}px`,
              width: `${position.width}px`,
              maxHeight: `${position.maxHeight}px`,
            }}
          >
            {options.map((option, index) => (
              <li
                key={option.value}
                id={`${idRef.current}-${index}`}
                role="option"
                aria-selected={option.value === value}
                aria-disabled={option.locked || undefined}
                title={option.label}
                className={[
                  'rtm-select__option',
                  option.value === value ? 'is-selected' : '',
                  index === active ? 'is-active' : '',
                  option.locked ? 'is-locked' : '',
                ]
                  .filter(Boolean)
                  .join(' ')}
                onMouseEnter={() => !option.locked && setActive(index)}
                onMouseDown={(e: MouseEvent) => e.preventDefault()}
                onClick={() => choose(index)}
              >
                <span className="rtm-select__option-label">
                  {option.image && <img className="rtm-select__image" src={option.image} alt="" />}
                  {option.label}
                  {option.description && <span className="rtm-select__option-description">{option.description}</span>}
                </span>
                {option.locked ? <Icon name="lock" size={12} /> : option.value === value && <Icon name="check" size={14} />}
              </li>
            ))}
          </ul>,
          portalTarget()
        )}
    </div>
  );
}
