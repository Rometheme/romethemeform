import { useEffect, useState, __, sprintf } from '../wp';
import * as api from '../api';
import { rtmform } from '../rtmform';
import { useCachedResource } from './useCachedResource';
import { syncMenuLock } from './useLockedMenus';
import { POST_BULK_MESSAGES } from '../constants/posts';
import { downloadCsv } from '../utils/csv';
import type { ToastTone } from './useToast';
import type { FormItem, FormListData, FormPayload } from '../types/forms';
import type { PostBulkAction } from '../types/posts';

type Notify = (tone: ToastTone, text: string) => void;

export function useForms(notify: Notify) {
  const { data, setData, error, loading, reload } = useCachedResource<FormListData>('forms', api.getForms);
  const [saving, setSaving] = useState(false);
  const [bulking, setBulking] = useState(false);
  const [toggling, setToggling] = useState([] as number[]);
  const [exporting, setExporting] = useState(0);

  useEffect(() => {
    if (data) syncMenuLock('form-builder', !(data as FormListData).formReady);
  }, [data]);

  const save = async (payload: FormPayload) => {
    setSaving(true);
    rtmform.hooks.actions.doAction('forms:before-save', { payload });
    try {
      const res = await api.saveForm(payload);
      setData(res);
      rtmform.hooks.actions.doAction('forms:after-save', { res });
      rtmform.events.emit('forms:saved', { res });
      notify('success', payload.id ? __('Form updated.', 'romethemeform') : __('Form created.', 'romethemeform'));
      return res.items.find((item) => item.id === res.savedId) ?? null;
    } catch (e) {
      notify('error', (e as Error).message);
      return null;
    } finally {
      setSaving(false);
    }
  };

  const bulk = async (action: PostBulkAction, ids: number[]) => {
    if (!ids.length) return false;
    setBulking(true);
    rtmform.hooks.actions.doAction('forms:before-bulk', { action, ids });
    try {
      const res = await api.bulkForms(action, ids);
      setData(res);
      rtmform.hooks.actions.doAction('forms:after-bulk', { action, ids, res });
      rtmform.events.emit('forms:bulk-completed', { action, ids, res });
      notify('success', sprintf(__(POST_BULK_MESSAGES[action], 'romethemeform'), res.processed ?? ids.length));
      return true;
    } catch (e) {
      notify('error', (e as Error).message);
      return false;
    } finally {
      setBulking(false);
    }
  };

  const setActive = async (item: FormItem, active: boolean) => {
    setToggling((prev: number[]) => [...prev, item.id]);
    rtmform.hooks.actions.doAction('forms:before-set-active', { item, active });
    try {
      const res = await api.bulkForms(active ? 'publish' : 'draft', [item.id]);
      setData(res);
      rtmform.hooks.actions.doAction('forms:after-set-active', { item, active, res });
      rtmform.events.emit('forms:active-changed', { item, active });
    } catch (e) {
      notify('error', (e as Error).message);
    } finally {
      setToggling((prev: number[]) => prev.filter((x) => x !== item.id));
    }
  };

  const exportCsv = async (item: FormItem) => {
    setExporting(item.id);
    rtmform.hooks.actions.doAction('forms:before-export-csv', { item });
    try {
      const res = await api.exportFormEntries(item.id);
      if (!res.rows.length) {
        notify('error', __('This form has no entries to export.', 'romethemeform'));
        return;
      }
      downloadCsv(res.filename, res.headers, res.rows);
      rtmform.hooks.actions.doAction('forms:after-export-csv', { item, res });
    } catch (e) {
      notify('error', (e as Error).message);
    } finally {
      setExporting(0);
    }
  };

  const filteredData = rtmform.hooks.filters.doFilter('forms:list', data);

  return {
    data: filteredData,
    error,
    loading,
    saving,
    bulking,
    toggling,
    exporting,
    reload,
    save,
    bulk,
    setActive,
    exportCsv,
  };
}
