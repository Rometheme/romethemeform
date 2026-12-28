import { useRef, useEffect } from '../../wp';
import { Icon } from '../icons';

interface CheckboxProps {
  checked: boolean;
  indeterminate?: boolean;
  disabled?: boolean;
  label?: string;
  ariaLabel?: string;
  onChange: (checked: boolean) => void;
}

export default function Checkbox({ checked, indeterminate, disabled, label, ariaLabel, onChange }: CheckboxProps) {
  const ref = useRef(null);

  useEffect(() => {
    if (ref.current) (ref.current as HTMLInputElement).indeterminate = !!indeterminate && !checked;
  }, [indeterminate, checked]);

  const classes = [
    'rtm-checkbox',
    checked ? 'is-checked' : '',
    indeterminate && !checked ? 'is-mixed' : '',
    disabled ? 'is-disabled' : '',
  ]
    .filter(Boolean)
    .join(' ');

  return (
    <label className={classes}>
      <input
        ref={ref}
        type="checkbox"
        className="rtm-checkbox__input"
        checked={checked}
        disabled={disabled}
        aria-label={ariaLabel || label}
        onChange={(e: Event) => onChange((e.target as HTMLInputElement).checked)}
      />
      <span className="rtm-checkbox__box" aria-hidden="true">
        {checked ? <Icon name="check" size={12} /> : indeterminate ? <span className="rtm-checkbox__dash" /> : null}
      </span>
      {label && <span className="rtm-checkbox__label">{label}</span>}
    </label>
  );
}
