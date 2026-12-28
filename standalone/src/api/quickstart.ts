import type { LayoutTemplate, QuickStartConfig } from '../types/quickstart';

const ajaxUrl = (config: QuickStartConfig, params: Record<string, string>) =>
  `${config.ajaxUrl}?${new URLSearchParams(params).toString()}`;

export async function getLayoutLibrary(config: QuickStartConfig): Promise<LayoutTemplate[]> {
  const response = await fetch(
    ajaxUrl(config, { action: 'rform_fetch_layout_lib', wpnonce: config.templateNonce }),
    { credentials: 'same-origin' },
  );
  const json = await response.json();
  const list = json?.template ?? [];
  return (Array.isArray(list) ? list : Object.values(list)) as LayoutTemplate[];
}

export async function getLayoutContent(config: QuickStartConfig, id: number): Promise<unknown[]> {
  const response = await fetch(
    ajaxUrl(config, { action: 'rform_fetch_layout_lib', wpnonce: config.templateNonce, id: String(id) }),
    { credentials: 'same-origin' },
  );
  const json = await response.json();
  if (!Array.isArray(json?.content)) {
    throw new Error('Template content is empty');
  }
  return json.content;
}
