import apiFetch from '@wordpress/api-fetch';
import { rtmform } from '../rtmform';
import type {
  FormEntryData,
  FormEntryDetail,
  FormExport,
  FormGlobalSettings,
  FormListData,
  FormPayload,
} from '../types/forms';
import type { PostBulkAction } from '../types/posts';

type RequestOptions = {
  method?: 'GET' | 'POST';
  data?: object;
};

function request<T>(endpoint: string, options: RequestOptions = {}): Promise<T> {
  const config = window.RTMFORM_DASHBOARD;
  if (!config?.restUrl || !config.nonce) {
    throw new Error('RTMForm dashboard API configuration is missing.');
  }

  const baseUrl = config.restUrl.endsWith('/') ? config.restUrl : `${config.restUrl}/`;
  const path = endpoint.replace(/^\/+/, '');
  const fetchArgs = rtmform.hooks.filters.doFilter('rtmform/api_request', {
    url: `${baseUrl}${path}`,
    method: options.method ?? 'GET',
    data: options.data,
    headers: { 'X-WP-Nonce': config.nonce },
  }, endpoint);

  return apiFetch(fetchArgs);
}

function withFormAccess(data: FormListData): FormListData {
  const config = window.RTMFORM_DASHBOARD;

  return {
    ...data,
    formReady: true,
    isPro: Boolean(config?.isPro),
  };
}

export async function getForms(): Promise<FormListData> {
  return withFormAccess(await request<FormListData>('forms'));
}

export const saveForm = (payload: FormPayload): Promise<FormListData> =>
  request<FormListData>('forms/save', { method: 'POST', data: payload }).then(withFormAccess);

export const bulkForms = (
  action: PostBulkAction,
  ids: number[],
): Promise<FormListData> =>
  request<FormListData>('forms/bulk', { method: 'POST', data: { action, ids } }).then(withFormAccess);

export const getFormEntries = (): Promise<FormEntryData> => request('entries');

export const bulkFormEntries = (
  action: PostBulkAction,
  ids: number[],
): Promise<FormEntryData> => request('entries/bulk', { method: 'POST', data: { action, ids } });

export const exportFormEntries = (formId: number): Promise<FormExport> =>
  request(`forms/${formId}/export`);

export const exportAllFormEntries = (formId = 0): Promise<FormExport> =>
  request(`entries/export${formId ? `?form=${formId}` : ''}`);

export const markFormEntryRead = (id: number, read: boolean) =>
  request<{ id: number; read: boolean }>(`entries/${id}/read`, {
    method: 'POST',
    data: { read },
  });

export const getFormEntry = (id: number): Promise<FormEntryDetail> => request(`entries/${id}`);

export const getSettings = (): Promise<FormGlobalSettings> => request('settings');

export const saveSettings = (payload: FormGlobalSettings): Promise<FormGlobalSettings> =>
  request('settings', { method: 'POST', data: payload });
