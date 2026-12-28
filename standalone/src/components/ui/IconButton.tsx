import { Icon, IconName } from '../icons';
import type { IconButtonVariant, ControlSize } from '../../types/ui';

interface IconButtonProps {
  icon: IconName;
  label: string;
  variant?: IconButtonVariant;
  size?: ControlSize;
  href?: string;
  external?: boolean;
  disabled?: boolean;
  className?: string;
  ariaHasPopup?: boolean | 'menu' | 'listbox' | 'tree' | 'grid' | 'dialog';
  ariaExpanded?: boolean;
  onClick?: () => void;
}

export default function IconButton({
  icon,
  label,
  variant = 'default',
  size = 'md',
  href,
  external,
  disabled,
  className = '',
  ariaHasPopup,
  ariaExpanded,
  onClick,
}: IconButtonProps) {
  const classes = ['rtm-icon-btn', `rtm-icon-btn--${variant}`, size === 'sm' ? 'rtm-icon-btn--sm' : '', className]
    .filter(Boolean)
    .join(' ');
  const glyph = <Icon name={icon} size={size === 'sm' ? 14 : 16} />;

  if (href && !disabled) {
    return (
      <a
        className={classes}
        href={href}
        aria-label={label}
        title={label}
        target={external ? '_blank' : undefined}
        rel={external ? 'noreferrer' : undefined}
      >
        {glyph}
      </a>
    );
  }

  return (
    <button
      type="button"
      className={classes}
      aria-label={label}
      aria-haspopup={ariaHasPopup}
      aria-expanded={ariaExpanded}
      title={label}
      disabled={disabled}
      onClick={onClick}
    >
      {glyph}
    </button>
  );
}
