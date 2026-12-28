interface SpinnerProps {
  label?: string;
  size?: 'sm' | 'md';
}

export default function Spinner({ label, size = 'md' }: SpinnerProps) {
  return (
    <span className={`rtm-spinner${size === 'sm' ? ' rtm-spinner--sm' : ''}`} role="status">
      <span className="rtm-spinner__ring" aria-hidden="true" />
      {label && <span className="screen-reader-text">{label}</span>}
    </span>
  );
}
