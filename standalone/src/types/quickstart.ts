export type QuickStartTier = 'all' | 'free' | 'pro';

export interface QuickStartTarget {
  tab: 'form';
  category?: string;
}

export interface QuickStartConfig {
  ajaxUrl: string;
  templateNonce: string;
  isPro: boolean;
  upgradeUrl: string;
  pluginUrl?: string;
  target: QuickStartTarget | null;
  autoOpen: boolean;
}

export interface QuickStartCategory {
  value: string;
  label: string;
}

export interface LayoutTemplate {
  template_id: number;
  post_title: string;
  template_category: string;
  preview_image?: string;
  is_pro?: boolean | number | string;
  pro?: boolean | number | string;
}

export interface QuickStartApi {
  open: (target?: Partial<QuickStartTarget>) => void;
  close: () => void;
}
