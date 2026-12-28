import { Button } from './ui';

export interface RowAction {
  label: string;
  href?: string;
  external?: boolean;
  danger?: boolean;
  disabled?: boolean;
  onClick?: () => void;
}

interface RowActionsProps {
  actions: RowAction[];
}

export default function RowActions({ actions }: RowActionsProps) {
  return (
    <div className="rtm-row-actions">
      {actions.map((action) => (
        <Button
          key={action.label}
          variant={action.danger ? 'link-danger' : 'link-muted'}
          size="sm"
          href={action.href}
          external={action.external}
          disabled={action.disabled}
          onClick={action.onClick}
        >
          {action.label}
        </Button>
      ))}
    </div>
  );
}
