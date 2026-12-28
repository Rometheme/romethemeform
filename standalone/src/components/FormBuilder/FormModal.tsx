import { useState, useEffect, __ } from '../../wp';
import { Button, Modal, Segmented, SwitchField, TextField } from '../../components/ui';
import ModalBrandHeader from '../../components/ModalBrandHeader';
import { DEFAULT_FORM_SETTINGS, FORM_MODAL_TABS } from '../../constants/forms';
import type { FormItem, FormPayload, FormSettings } from '../../types/forms';

type FormModalTab = 'general' | 'confirmation' | 'notification';

interface FormModalProps {
  open: boolean;
  item: FormItem | null;
  saving: boolean;
  onSave: (payload: FormPayload) => void;
  onClose: () => void;
}

export default function FormModal({ open, item, saving, onSave, onClose }: FormModalProps) {
  const [tab, setTab] = useState('general' as FormModalTab);
  const [title, setTitle] = useState('');
  const [settings, setSettings] = useState(DEFAULT_FORM_SETTINGS as FormSettings);

  useEffect(() => {
    if (!open) return;
    setTab('general');
    setTitle(item?.title ?? '');
    setSettings(item ? item.settings : DEFAULT_FORM_SETTINGS);
  }, [open, item]);

  const update = (patch: Partial<FormSettings>) => setSettings({ ...settings, ...patch });
  const confirmation = (patch: Partial<FormSettings['confirmation']>) =>
    update({ confirmation: { ...settings.confirmation, ...patch } });
  const notification = (patch: Partial<FormSettings['notification']>) =>
    update({ notification: { ...settings.notification, ...patch } });

  const submit = (e: Event) => {
    e.preventDefault();
    if (!title.trim()) {
      setTab('general');
      return;
    }
    onSave({ id: item?.id, title: title.trim(), settings });
  };

  return (
    <Modal open={open} size="lg" label={item ? __('Edit Form', 'my-plugin') : __('Add New Form', 'my-plugin')} onClose={onClose}>
      <form className="rtm-tb-modal" onSubmit={submit}>
        <ModalBrandHeader title={__('Form Builder', 'my-plugin')} />

        <Segmented
          block
          variant="soft"
          options={FORM_MODAL_TABS.map((option) => ({ ...option, label: __(option.label, 'my-plugin') }))}
          value={tab}
          ariaLabel={__('Form settings', 'my-plugin')}
          onChange={setTab}
        />

        <div className="rtm-tb-modal__body">
          {tab === 'general' && (
            <>
              <TextField
                label={__('Form Name', 'my-plugin')}
                value={title}
                placeholder={__('Contact Form', 'my-plugin')}
                required
                autoFocus
                onChange={setTitle}
              />
              <TextField
                label={__('Success Message', 'my-plugin')}
                value={settings.successMessage}
                onChange={(successMessage) => update({ successMessage })}
              />
              <TextField
                label={__('Entry Title', 'my-plugin')}
                value={settings.entryTitle}
                description={__('To set a custom entry title, enclose the input name in {{ }}.', 'my-plugin')}
                onChange={(entryTitle) => update({ entryTitle })}
              />
              <SwitchField
                label={__('Require Login', 'my-plugin')}
                description={__('Without login, users can’t submit the form.', 'my-plugin')}
                checked={settings.requireLogin}
                onChange={(requireLogin) => update({ requireLogin })}
              />
            </>
          )}

          {tab === 'confirmation' && (
            <>
              <SwitchField
                label={__('Confirmation mail to user', 'my-plugin')}
                description={__(
                  'Want to send a submission copy to the user by email? Activate this one. The form must have at least one Email widget and it should be required.',
                  'my-plugin'
                )}
                checked={settings.confirmation.enabled}
                onChange={(enabled) => confirmation({ enabled })}
              />
              {settings.confirmation.enabled && (
                <>
                  <TextField
                    label={__('Email Subject', 'my-plugin')}
                    value={settings.confirmation.subject}
                    onChange={(subject) => confirmation({ subject })}
                  />
                  <div className="rtm-tb-modal__row">
                    <TextField
                      type="email"
                      label={__('Email From', 'my-plugin')}
                      value={settings.confirmation.from}
                      placeholder="mail@example.com"
                      onChange={(from) => confirmation({ from })}
                    />
                    <TextField
                      type="email"
                      label={__('Email Reply To', 'my-plugin')}
                      value={settings.confirmation.replyTo}
                      placeholder="mail@example.com"
                      onChange={(replyTo) => confirmation({ replyTo })}
                    />
                  </div>
                  <TextField
                    multiline
                    label={__('Thank You Message', 'my-plugin')}
                    value={settings.confirmation.message}
                    onChange={(message) => confirmation({ message })}
                  />
                </>
              )}
            </>
          )}

          {tab === 'notification' && (
            <>
              <SwitchField
                label={__('Notification mail to admin', 'my-plugin')}
                description={__('Want to send a submission copy to admin by email? Activate this one.', 'my-plugin')}
                checked={settings.notification.enabled}
                onChange={(enabled) => notification({ enabled })}
              />
              {settings.notification.enabled && (
                <>
                  <TextField
                    label={__('Email Subject', 'my-plugin')}
                    value={settings.notification.subject}
                    onChange={(subject) => notification({ subject })}
                  />
                  <div className="rtm-tb-modal__row">
                    <TextField
                      label={__('Email To', 'my-plugin')}
                      value={settings.notification.to}
                      placeholder="admin@example.com"
                      description={__('Separate multiple addresses with commas.', 'my-plugin')}
                      onChange={(to) => notification({ to })}
                    />
                    <TextField
                      type="email"
                      label={__('Email From', 'my-plugin')}
                      value={settings.notification.from}
                      placeholder="mail@example.com"
                      onChange={(from) => notification({ from })}
                    />
                  </div>
                  <TextField
                    multiline
                    label={__('Admin Note', 'my-plugin')}
                    value={settings.notification.message}
                    onChange={(message) => notification({ message })}
                  />
                </>
              )}
            </>
          )}
        </div>

        <div className="rtm-tb-modal__footer">
          <Button block onClick={onClose}>
            {__('Cancel', 'my-plugin')}
          </Button>
          <Button block variant="primary" type="submit" loading={saving} disabled={!title.trim()}>
            {item ? __('Save Changes', 'my-plugin') : __('Create', 'my-plugin')}
          </Button>
        </div>
      </form>
    </Modal>
  );
}
