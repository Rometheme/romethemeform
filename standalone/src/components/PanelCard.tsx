import { Card } from './ui';
import { Icon, IconName } from './icons';

interface PanelCardProps {
  title: any;
  icon?: IconName;
  subtitle?: any;
  action?: any;
  className?: string;
  children?: any;
}

export default function PanelCard({ title, icon, subtitle, action, className = '', children }: PanelCardProps) {
  return (
    <Card padding="none" className={`rtm-panel ${className}`.trim()}>
      <header className="rtm-panel__head">
        <div className="rtm-panel__heading">
          <h2 className="rtm-panel__title">
            {icon && <Icon name={icon} size={20} className="rtm-panel__icon" />}
            {title}
          </h2>
          {subtitle && <p className="rtm-panel__subtitle">{subtitle}</p>}
        </div>
        {action && <div className="rtm-panel__action">{action}</div>}
      </header>
      <div className="rtm-panel__body">{children}</div>
    </Card>
  );
}
