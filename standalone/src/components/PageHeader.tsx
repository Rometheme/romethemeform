import { __ } from '../wp';
import { Card, Button } from './ui';
import { LINKS } from '../constants/links';

interface PageHeaderProps {
  title: any;
  meta?: any;
  action?: any;
}

export default function PageHeader({ title, meta, action }: PageHeaderProps) {
  return (
    <Card className="rtm-page-header">
      <div className="rtm-page-header__heading">
        <h1 className="rtm-page-header__title">{title}</h1>
        {meta}
      </div>

      <div className="rtm-page-header__actions">
        {action}
        <Button icon="headset" href={LINKS.support} external>
          {__('Support', 'romethemeform')}
        </Button>
        <Button icon="book" href={LINKS.documentation} external>
          {__('Documentation', 'romethemeform')}
        </Button>
      </div>
    </Card>
  );
}
