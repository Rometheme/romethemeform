import { Icon, IconName } from '../icons';
import type { BadgeTone } from '../../types/ui';

interface BadgeProps {
  tone?: BadgeTone;
  dot?: boolean;
  icon?: IconName;
  title?: string;
  href?: string;
  children?: any;
}

export default function Badge({ tone = 'accent', dot = true, icon, title, href, children }: BadgeProps) {
  const content = (
    <>
      {icon ? (
        <Icon name={icon} size={10} className="rtm-badge__icon" />
      ) : (
        dot && <span className="rtm-badge__dot" aria-hidden="true" />
      )}
      {children}
    </>
  );

  if (href) {
    return (
      <a
        className={`rtm-badge rtm-badge--${tone} rtm-badge--link`}
        title={title}
        href={href}
        target="_blank"
        rel="noopener noreferrer"
      >
        {content}
      </a>
    );
  }

  return (
    <span className={`rtm-badge rtm-badge--${tone}`} title={title}>
      {content}
    </span>
  );
}
