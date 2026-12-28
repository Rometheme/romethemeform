import { __ } from '../../wp';
import Toggle from './Toggle';

interface SwitchFieldProps {
  label: string;
  badge?: any;
  control?: any;
  description?: string;
  checked: boolean;
  disabled?: boolean;
  showState?: boolean;
  togglePosition?: 'start' | 'end';
  className?: string;
  onChange: (checked: boolean) => void;
}

export default function SwitchField({
  label,
  badge,
  control,
  description,
  checked,
  disabled,
  showState = true,
  togglePosition = 'end',
  className = '',
  onChange,
}: SwitchFieldProps) {
  return (
    <div className={`rtm-switch-field${togglePosition === 'start' ? ' rtm-switch-field--toggle-start' : ''} ${className}`.trim()}>
      <div>
        <p className="rtm-field__label">
          {label}
          {badge && <span className="rtm-switch-field__badge">{badge}</span>}
        </p>
        {description && <p className="rtm-field__description">{description}</p>}
      </div>
      {control ?? (
        <Toggle
          checked={checked}
          disabled={disabled}
          labelStart={showState ? (checked ? __('Active', 'my-plugin') : __('Inactive', 'my-plugin')) : undefined}
          ariaLabel={label}
          onChange={onChange}
        />
      )}
    </div>
  );
}
