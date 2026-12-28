import type { LinkedPost, PostOption, PostStatus } from "./posts";

export type FormBuilderTab = "builder" | "submissions";

export type FormSettingsTab = "recaptcha" | string;

export type RecaptchaVersion = "v2" | "v3";

export interface RecaptchaKeyPair {
  siteKey: string;
  secretKey: string;
}

export interface FormGlobalSettings {
  version: RecaptchaVersion;
  keys: {
    v2: RecaptchaKeyPair;
    v3: RecaptchaKeyPair;
  };
}

export interface FormEmailSettings {
  enabled: boolean;
  subject: string;
  from: string;
  message: string;
}

export interface FormConfirmation extends FormEmailSettings {
  replyTo: string;
}

export interface FormNotification extends FormEmailSettings {
  to: string;
}

export interface FormSettings {
  entryTitle: string;
  successMessage: string;
  requireLogin: boolean;
  confirmation: FormConfirmation;
  notification: FormNotification;
}

export interface FormItem {
  id: number;
  title: string;
  status: PostStatus;
  entries: number;
  display: LinkedPost[];
  shortcode: string;
  author: string;
  date: string;
  month: string;
  monthLabel: string;
  editUrl: string;
  elementorUrl: string;
  settings: FormSettings;
  lang?: string | null;
  translations?: FormTranslation[];
}

export interface FormAccess {
  formReady: boolean;
  isPro: boolean;
  processed?: number;
}

export interface FormLanguage {
  slug: string;
  name: string;
  locale?: string;
  flag?: string;
}

export interface FormTranslation {
  lang: string;
  id: number | null;
  editUrl: string;
  addUrl: string;
}

export interface FormListData extends FormAccess {
  items: FormItem[];
  savedId?: number;
  language_available?: boolean;
  languages?: FormLanguage[];
}

export interface FormPayload {
  id?: number;
  title: string;
  settings: FormSettings;
}

export interface FormEntry {
  id: number;
  title: string;
  status: PostStatus;
  read: boolean;
  formId: number;
  formTitle: string;
  referer: LinkedPost | null;
  date: string;
  month: string;
  monthLabel: string;
}

export interface FormEntryData extends FormAccess {
  forms: PostOption[];
  items: FormEntry[];
}

/** Item file upload pada sebuah field entry. */
export interface FormEntryFile {
  attachment_id: number;
  field_name: string;
  file_name: string;
  url: string;
  mime_type: string;
  file_size: number;
}

/** Nilai field: string biasa, atau array (checkbox, file upload, dll.). */
export type FormEntryFieldValue = string | Array<string | FormEntryFile>;

export interface FormEntryField {
  key: string;
  label: string;
  value: FormEntryFieldValue;
}

export interface FormEntryDetail {
  id: number;
  title: string;
  status: PostStatus;
  read: boolean;
  formTitle: string;
  referer: LinkedPost | null;
  ip: string;
  submittedAt: string;
  fields: FormEntryField[];
}

export interface FormExport {
  filename: string;
  headers: string[];
  rows: string[][];
}
