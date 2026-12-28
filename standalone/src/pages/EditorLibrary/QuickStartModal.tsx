import { __ } from '../../wp';
import { Modal } from '../../components/ui';
import LibraryPanel from './LibraryPanel';
import { useQuickStartImport } from '../../hooks/useQuickStartImport';
import type { ToastTone } from '../../hooks/useToast';
import type { QuickStartConfig, QuickStartTarget } from '../../types/quickstart';

interface QuickStartModalProps {
  open: boolean;
  target: QuickStartTarget;
  config: QuickStartConfig;
  notify: (tone: ToastTone, text: string) => void;
  onTarget: (target: QuickStartTarget) => void;
  onClose: () => void;
}

export default function QuickStartModal({ open, target, config, notify, onTarget, onClose }: QuickStartModalProps) {
  const { importing, importLayout } = useQuickStartImport(config, notify, onClose);
  const pluginUrl = config.pluginUrl ?? '';
  const title = __('Quick-Start Templates', 'romethemeform');

  return (
    <Modal open={open} size="xl" label={title} dismissible={!importing} onClose={onClose}>
      <div className="rtm-quickstart">
        <header className="rtm-quickstart__head">
          {pluginUrl && (
            <span className="rtm-quickstart__mark">
              <img src={`${pluginUrl}assets/images/rform.svg`} alt="" />
            </span>
          )}
          <div>
            <h2 className="rtm-quickstart__title">{title}</h2>
            <p className="rtm-quickstart__subtitle">
              {__('Start from a ready-made design, then make it yours in Elementor.', 'romethemeform')}
            </p>
          </div>
        </header>

        <div className="rtm-quickstart__panel">
          <LibraryPanel
            category={target.category ?? 'all'}
            config={config}
            importing={importing}
            onCategory={(category) => onTarget({ ...target, category })}
            onImport={importLayout}
          />
        </div>
      </div>
    </Modal>
  );
}
