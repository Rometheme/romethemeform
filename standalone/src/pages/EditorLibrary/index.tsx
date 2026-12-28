import { useEffect, useState } from '../../wp';
import { Toast } from '../../components/ui';
import QuickStartModal from './QuickStartModal';
import { useToast } from '../../hooks/useToast';
import { attachAddSectionButton, whenElementorReady } from '../../utils/elementor';
import type { QuickStartConfig, QuickStartTarget } from '../../types/quickstart';

const DEFAULT_TARGET: QuickStartTarget = { tab: 'form', category: 'all' };

export default function EditorLibrary({ config }: { config: QuickStartConfig }) {
  const base = config.target ?? DEFAULT_TARGET;
  const [open, setOpen] = useState(false);
  const [target, setTarget] = useState(base);
  const { toast, show, dismiss } = useToast();

  useEffect(() => {
    window.RTMFormQuickStart = {
      open: (next) => {
        setTarget({ ...base, ...next, tab: 'form', category: next?.category ?? base.category ?? 'all' });
        setOpen(true);
      },
      close: () => setOpen(false),
    };
    return () => {
      delete window.RTMFormQuickStart;
    };
  }, []);

  useEffect(() => {
    if (!config.autoOpen) return;
    return whenElementorReady(() => {
      setTarget(base);
      setOpen(true);
    });
  }, []);

  useEffect(() => {
    if (!config.pluginUrl) return;
    return attachAddSectionButton(config.pluginUrl, () => {
      setTarget(base);
      setOpen(true);
    });
  }, []);

  return (
    <>
      <QuickStartModal
        open={open}
        target={target}
        config={config}
        notify={show}
        onTarget={setTarget}
        onClose={() => setOpen(false)}
      />
      <Toast toast={toast} onDismiss={dismiss} />
    </>
  );
}
