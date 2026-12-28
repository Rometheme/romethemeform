import { __ } from '../../wp';
import { Badge, Button, IconButton } from '../../components/ui';

interface QuickStartTemplateCardProps {
  title: string;
  image?: string;
  isPro?: boolean;
  locked?: boolean;
  upgradeUrl: string;
  importing?: boolean;
  disabled?: boolean;
  onPreview?: () => void;
  onImport: () => void;
}

export default function QuickStartTemplateCard({
  title,
  image,
  isPro,
  locked,
  upgradeUrl,
  importing,
  disabled,
  onPreview,
  onImport,
}: QuickStartTemplateCardProps) {
  return (
    <article className="rtm-kit rtm-kit--template rtm-quickstart__card">
      <div className="rtm-kit__media">
        {image && <img src={image} alt="" loading="lazy" />}
        {isPro && (
          <span className="rtm-kit__badge">
            <Badge tone="pro" icon="crown-fill" href={upgradeUrl} title={__('Upgrade to Pro', 'romethemeform')}>
              {__('PRO', 'romethemeform')}
            </Badge>
          </span>
        )}
      </div>

      <div className="rtm-kit__body">
        <div className="rtm-kit__meta">
          <h3 className="rtm-kit__title" title={title}>
            {title}
          </h3>
        </div>

        <div className="rtm-kit__actions">
          {locked ? (
            <Button icon="crown" block href={upgradeUrl} external>
              {__('Upgrade to Pro', 'romethemeform')}
            </Button>
          ) : (
            <Button icon="plus" block loading={importing} disabled={disabled && !importing} onClick={() => onImport()}>
              {importing ? __('Importing...', 'romethemeform') : __('Import', 'romethemeform')}
            </Button>
          )}
          {onPreview && (
            <IconButton icon="eye" label={`${__('Preview', 'romethemeform')} ${title}`} onClick={() => onPreview()} />
          )}
        </div>
      </div>
    </article>
  );
}
