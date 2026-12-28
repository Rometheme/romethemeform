import type { SegmentedOption } from '../types/ui';
import type { FormBuilderTab, FormSettings, FormSettingsTab } from '../types/forms';

export const FORM_BUILDER_TABS: SegmentedOption<FormBuilderTab>[] = [
  { value: 'builder', label: 'All Forms' },
  { value: 'submissions', label: 'Submissions' },
];

export const FORM_SETTINGS_TABS: SegmentedOption<FormSettingsTab>[] = [
  { value: 'recaptcha', label: 'reCAPTCHA' },
];

export const FORM_MODAL_TABS: SegmentedOption<'general' | 'confirmation' | 'notification'>[] = [
  { value: 'general', label: 'General' },
  { value: 'confirmation', label: 'Confirmation' },
  { value: 'notification', label: 'Notification' },
];

export const DEFAULT_FORM_SETTINGS: FormSettings = {
  entryTitle: 'Entry #',
  successMessage: 'Thank you! Form submitted successfully.',
  requireLogin: false,
  confirmation: { enabled: false, subject: '', from: '', replyTo: '', message: '' },
  notification: { enabled: false, subject: '', to: '', from: '', message: '' },
};
