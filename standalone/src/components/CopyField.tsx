import { useState, __ } from '../wp';
import { Icon } from './icons';

interface CopyFieldProps {
  value: string;
}

export default function CopyField({ value }: CopyFieldProps) {
  const [copied, setCopied] = useState(false);

  const copy = async () => {
    try {
      await navigator.clipboard.writeText(value);
    } catch {
      const area = document.createElement('textarea');
      area.value = value;
      document.body.appendChild(area);
      area.select();
      document.execCommand('copy');
      area.remove();
    }
    setCopied(true);
    window.setTimeout(() => setCopied(false), 1500);
  };

  return (
    <button
      type="button"
      className={`rtm-copy${copied ? ' is-copied' : ''}`}
      title={copied ? __('Copied!', 'my-plugin') : __('Click to copy', 'my-plugin')}
      onClick={copy}
    >
      <code className="rtm-copy__value">{value}</code>
      <Icon name={copied ? 'check' : 'copy'} size={14} className="rtm-copy__icon" />
    </button>
  );
}
