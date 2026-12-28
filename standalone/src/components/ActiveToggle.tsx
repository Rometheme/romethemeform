import { __ } from '../wp';
import { Toggle } from './ui';

interface ActiveToggleProps {
  active: boolean;
  disabled?: boolean;
  onChange: (active: boolean) => void;
}

export default function ActiveToggle({ active, disabled, onChange }: ActiveToggleProps) {
  return (
    <span className="rtm-active-toggle">
      <Toggle
        checked={active}
        disabled={disabled}
        label={active ? __('Active', 'my-plugin') : __('Inactive', 'my-plugin')}
        ariaLabel={__('Active', 'my-plugin')}
        onChange={onChange}
      />
    </span>
  );
}
