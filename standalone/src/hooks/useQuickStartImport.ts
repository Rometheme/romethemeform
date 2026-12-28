import { useState, __ } from '../wp';
import { getLayoutContent } from '../api/quickstart';
import { insertElementorContent } from '../utils/elementor';
import type { ToastTone } from './useToast';
import type { LayoutTemplate, QuickStartConfig } from '../types/quickstart';

type Notify = (tone: ToastTone, text: string) => void;

export function useQuickStartImport(config: QuickStartConfig, notify: Notify, onDone: () => void) {
  const [importing, setImporting] = useState('');

  const importLayout = async (template: LayoutTemplate) => {
    const key = `layout-${template.template_id}`;
    setImporting(key);
    try {
      const content = await getLayoutContent(config, template.template_id);
      insertElementorContent(content);
      notify('success', `${template.post_title} ${__('imported.', 'romethemeform')}`);
      onDone();
    } catch (e) {
      notify('error', (e as Error).message || __('This template could not be imported.', 'romethemeform'));
    } finally {
      setImporting('');
    }
  };

  return { importing, importLayout };
}
