import { useState, __ } from '../wp';
import { useCachedResource } from './useCachedResource';
import * as api from '../api';
import { rtmform } from '../rtmform';
import type { ToastTone } from './useToast';
import type { FormGlobalSettings } from '../types/forms';

type Notify = (tone: ToastTone, text: string) => void;

export function useSettings(notify: Notify) {
  const { data, setData, error, loading, reload } = useCachedResource<FormGlobalSettings>('forms:settings', api.getSettings);
  const [saving, setSaving] = useState(false);

  const save = async (payload: FormGlobalSettings) => {
    setSaving(true);
    rtmform.hooks.actions.doAction('settings:before-save', { payload });
    try {
      const filteredPayload = rtmform.hooks.filters.doFilter('settings:save-payload', payload);
      const saved = await api.saveSettings(filteredPayload);
      setData(saved);
      notify('success', __('Form settings saved.', 'romethemeform'));
      rtmform.hooks.actions.doAction('settings:after-save', { settings: saved });
      rtmform.events.emit('settings:saved', { settings: saved });
      return saved;
    } catch (e) {
      notify('error', (e as Error).message);
      return null;
    } finally {
      setSaving(false);
    }
  };

  const filteredData = rtmform.hooks.filters.doFilter('settings:config', data, {
    path: '/settings',
    method: 'GET',
  });

  return { data: filteredData, error, loading, reload, saving, save };
}
