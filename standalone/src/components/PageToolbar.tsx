import { Card } from './ui';

interface PageToolbarProps {
  action?: any;
  children?: any;
}

export default function PageToolbar({ action, children }: PageToolbarProps) {
  return (
    <div className="rtm-page-toolbar">
      <Card className="rtm-page-tabs">
        <div className="rtm-page-tabs__main">{children}</div>
        {action}
      </Card>
    </div>
  );
}
