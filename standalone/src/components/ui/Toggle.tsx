interface ToggleProps {
  checked: boolean;
  label?: string;
  labelStart?: string;
  ariaLabel?: string;
  disabled?: boolean;
  onChange: (checked: boolean) => void;
}

export default function Toggle({ checked, label, labelStart, ariaLabel, disabled, onChange }: ToggleProps) {
  return (
    <label className={`rtm-toggle${checked ? ' is-on' : ''}${disabled ? ' is-disabled' : ''}`}>
      {labelStart && <span className="rtm-toggle__label rtm-toggle__label--start">{labelStart}</span>}
      <input
        type="checkbox"
        role="switch"
        className="rtm-toggle__input"
        checked={checked}
        disabled={disabled}
        aria-label={ariaLabel}
        onChange={(e: Event) => onChange((e.target as HTMLInputElement).checked)}
      />
      <span className="rtm-toggle__track" aria-hidden="true">
        <span className="rtm-toggle__thumb" />
      </span>
      {label && <span className="rtm-toggle__label">{label}</span>}
    </label>
  );
}
