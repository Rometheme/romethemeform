import { Card } from './ui';
import { Icon, IconName } from './icons';

interface NoticeCardProps {
  title: string;
  text: string;
  icon?: IconName;
  actions?: any;
}

export default function NoticeCard({ title, text, icon, actions }: NoticeCardProps) {
  return (
    <Card className="rtm-locked">
      {icon && (
        <span className="rtm-locked__icon">
          <Icon name={icon} size={22} />
        </span>
      )}
      <h2 className="rtm-locked__title">{title}</h2>
      <p className="rtm-locked__text">{text}</p>
      {actions && <div className="rtm-locked__actions">{actions}</div>}
    </Card>
  );
}
