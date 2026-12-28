import { useEffect, useRef, useState, __ } from '../../wp';
import { Button, Select, TextField, Toast } from '../../components/ui';
import PageHeader from '../../components/PageHeader';
import PageTabs from '../../components/PageTabs';
import PanelCard from '../../components/PanelCard';
import ResourceState from '../../components/ResourceState';
import SettingsExtensionSlot from '../../slots/SettingsExtensionSlot';
import { useSettings } from '../../hooks/useSettings';
import { useToast } from '../../hooks/useToast';
import { useReveal } from '../../motion/useReveal';
import { FORM_SETTINGS_TABS } from '../../constants/forms';
import { rtmform } from '../../rtmform';
import type { FormGlobalSettings, FormSettingsTab, RecaptchaVersion } from '../../types/forms';
import type { SegmentedOption } from '../../types/ui';

function getSettingsTabs(): SegmentedOption<FormSettingsTab>[] {
  const filtered = rtmform.hooks.filters.applyFilters(
    'rtmform/settings_tab',
    FORM_SETTINGS_TABS.map((option) => ({ ...option })),
  ) as SegmentedOption<FormSettingsTab>[];

  const options = Array.isArray(filtered) ? filtered : FORM_SETTINGS_TABS;

  return options
    .filter(
      (option): option is SegmentedOption<FormSettingsTab> =>
        !!option && typeof option.value === 'string' && typeof option.label === 'string',
    )
    .map((option) => ({
      ...option,
      label: __(option.label, 'romethemeform'),
    }));
}

const DEFAULT_SETTINGS: FormGlobalSettings = {
  version: 'v2',
  keys: {
    v2: { siteKey: '', secretKey: '' },
    v3: { siteKey: '', secretKey: '' },
  },
};

export default function FormSettings() {
  const { toast, show, dismiss } = useToast();
  const settings = useSettings(show);
  const scope = useRef(null);

  const [tab, setTab] = useState('recaptcha' as FormSettingsTab);
  const [tabs, setTabs] = useState(getSettingsTabs);
  const [draft, setDraft] = useState(DEFAULT_SETTINGS as FormGlobalSettings);

  const data = settings.data;

  useEffect(() => {
    const updateTabs = () => setTabs(getSettingsTabs());
    const unsubscribe = rtmform.hooks.filters.subscribe('rtmform/settings_tab', updateTabs);
    updateTabs();
    return unsubscribe;
  }, []);

  useEffect(() => {
    if (tabs.length > 0 && !tabs.some((option) => option.value === tab)) {
      setTab(tabs[0].value);
    }
  }, [tabs, tab]);

  useEffect(() => {
    if (!data) return;
    setDraft({
      version: data.version === 'v3' ? 'v3' : 'v2',
      keys: {
        v2: {
          siteKey: data.keys?.v2?.siteKey ?? '',
          secretKey: data.keys?.v2?.secretKey ?? '',
        },
        v3: {
          siteKey: data.keys?.v3?.siteKey ?? '',
          secretKey: data.keys?.v3?.secretKey ?? '',
        },
      },
    });
  }, [data]);

  useReveal(scope, { selector: '[data-reveal-item]', stagger: 0.03, dependencies: [!!data, tab] });

  const activeVersion: RecaptchaVersion = draft.version === 'v3' ? 'v3' : 'v2';
  const activeKeys = draft.keys[activeVersion];

  const updateKey = (field: 'siteKey' | 'secretKey', value: string) => {
    setDraft((prev) => ({
      ...prev,
      keys: {
        ...prev.keys,
        [activeVersion]: {
          ...prev.keys[activeVersion],
          [field]: value,
        },
      },
    }));
  };

  const handleSave = async (event: Event) => {
    event.preventDefault();
    await settings.save(draft);
  };

  return (
    <div ref={scope} className="rtm-page rtm-settings">
      <PageHeader title={__('Form Settings ✨', 'romethemeform')} />

      <PageTabs
        options={tabs}
        value={tab}
        ariaLabel={__('Form Settings sections', 'romethemeform')}
        onChange={setTab}
      />

      {!data ? (
        <ResourceState
          error={settings.error}
          loading={settings.loading}
          label={__('Loading form settings', 'romethemeform')}
          skeleton="table"
          onRetry={() => settings.reload()}
        />
      ) : (
        <>
          {tab === 'recaptcha' && (
            <form onSubmit={handleSave} className="rtm-settings__form" data-reveal-item>
              <PanelCard
                title={__('Google reCAPTCHA', 'romethemeform')}
                icon="shield"
                subtitle={__(
                  'reCAPTCHA is a free service that protects your website from spam and abuse. It uses advanced risk analysis techniques to tell humans and bots apart.',
                  'romethemeform',
                )}
              >
                <div className="rtm-recaptcha__grid">
                  <div className="rtm-recaptcha__field rtm-recaptcha__version">
                    <span className="rtm-field-label">
                      {__('reCAPTCHA Version', 'romethemeform')}
                    </span>
                    <Select
                      block
                      value={activeVersion}
                      ariaLabel={__('reCAPTCHA Version', 'romethemeform')}
                      options={[
                        { value: 'v2', label: 'reCAPTCHA v2' },
                        { value: 'v3', label: 'reCAPTCHA v3' },
                      ]}
                      onChange={(value) =>
                        setDraft((prev) => ({
                          ...prev,
                          version: value === 'v3' ? 'v3' : 'v2',
                        }))
                      }
                    />
                  </div>

                  <div className="rtm-recaptcha__field">
                    <TextField
                      label={__('Site Key', 'romethemeform')}
                      type="password"
                      placeholder={
                        activeVersion === 'v3'
                          ? __('Enter your reCAPTCHA v3 site key', 'romethemeform')
                          : __('Enter your reCAPTCHA v2 site key', 'romethemeform')
                      }
                      value={activeKeys.siteKey}
                      onChange={(value) => updateKey('siteKey', value.trim())}
                    />
                  </div>

                  <div className="rtm-recaptcha__field">
                    <TextField
                      type="password"
                      label={__('Secret Key', 'romethemeform')}
                      placeholder={
                        activeVersion === 'v3'
                          ? __('Enter your reCAPTCHA v3 secret key', 'romethemeform')
                          : __('Enter your reCAPTCHA v2 secret key', 'romethemeform')
                      }
                      value={activeKeys.secretKey}
                      onChange={(value) => updateKey('secretKey', value.trim())}
                    />
                  </div>
                </div>

                <p className="rtm-settings__help">
                  {__('Configure your Google reCAPTCHA keys via the admin panel. Don\'t have one yet?', 'romethemeform')}{' '}
                  <a
                    href="https://www.google.com/recaptcha/admin/create"
                    target="_blank"
                    rel="noopener noreferrer"
                  >
                    {__('Create from here.', 'romethemeform')}
                  </a>
                </p>

                <div className="rtm-settings__footer">
                  <Button
                    variant="primary"
                    type="submit"
                    icon="check"
                    loading={settings.saving}
                    loadingText={__('Saving', 'romethemeform')}
                  >
                    {__('Save changes', 'romethemeform')}
                  </Button>
                </div>
              </PanelCard>
            </form>
          )}

          <SettingsExtensionSlot tab={tab} />
        </>
      )}

      <Toast toast={toast} onDismiss={dismiss} />
    </div>
  );
}
