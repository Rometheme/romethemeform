import { useState, __, sprintf } from '../wp';
import * as api from '../api';
import { rtmform } from '../rtmform';
import { useCachedResource } from './useCachedResource';
import { POST_BULK_MESSAGES } from '../constants/posts';
import { downloadCsv } from '../utils/csv';
import type { ToastTone } from './useToast';
import type { FormEntryData, FormEntryDetail } from '../types/forms';
import type { PostBulkAction } from '../types/posts';

type Notify = (tone: ToastTone, text: string) => void;

export function useFormEntries(notify: Notify) {
  const { data, setData, error, loading, reload } = useCachedResource<FormEntryData>('forms:entries', api.getFormEntries);
  const [bulking, setBulking] = useState(false);
  const [detail, setDetail] = useState(null as FormEntryDetail | null);
  const [opening, setOpening] = useState(0);
  const [exporting, setExporting] = useState(false);

  const patchRead = (id: number, read: boolean) =>
    setData((prev: FormEntryData | null) =>
      prev ? { ...prev, items: prev.items.map((item) => (item.id === id ? { ...item, read } : item)) } : prev
    );

  const bulk = async (action: PostBulkAction, ids: number[]) => {
    if (!ids.length) return false;
    setBulking(true);
    rtmform.hooks.actions.doAction('entries:before-bulk', { action, ids });
    try {
      const res = await api.bulkFormEntries(action, ids);
      setData(res);
      rtmform.hooks.actions.doAction('entries:after-bulk', { action, ids, res });
      rtmform.events.emit('entries:bulk-completed', { action, ids, res });
      notify('success', sprintf(__(POST_BULK_MESSAGES[action], 'romethemeform'), res.processed ?? ids.length));
      if (detail && ids.includes(detail.id)) setDetail(null);
      return true;
    } catch (e) {
      notify('error', (e as Error).message);
      return false;
    } finally {
      setBulking(false);
    }
  };

  const open = async (id: number) => {
    setOpening(id);
    rtmform.hooks.actions.doAction('entries:before-open', { id });
    try {
      const entry = await api.getFormEntry(id);
      setDetail(entry);
      rtmform.hooks.actions.doAction('entries:after-open', { id, entry });
      if (!entry.read) {
        patchRead(id, true);
        api.markFormEntryRead(id, true).catch(() => patchRead(id, false));
      }
    } catch (e) {
      notify('error', (e as Error).message);
    } finally {
      setOpening(0);
    }
  };

  const exportAll = async (formId = 0) => {
    setExporting(true);
    rtmform.hooks.actions.doAction('entries:before-export-csv', { formId });
    try {
      const res = await api.exportAllFormEntries(formId);
      if (!res.rows.length) {
        notify('error', __('There are no submissions to export.', 'romethemeform'));
        return;
      }
      downloadCsv(res.filename, res.headers, res.rows);
      rtmform.hooks.actions.doAction('entries:after-export-csv', { formId, res });
    } catch (e) {
      notify('error', (e as Error).message);
    } finally {
      setExporting(false);
    }
  };

  const filteredData = rtmform.hooks.filters.doFilter('entries:list', data);

  return {
    data: filteredData,
    error,
    loading,
    bulking,
    detail,
    opening,
    exporting,
    reload,
    bulk,
    open,
    exportAll,
    close: () => setDetail(null),
  };
}
