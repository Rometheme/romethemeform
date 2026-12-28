import { Icon } from '../icons';

interface SearchInputProps {
  value: string;
  placeholder?: string;
  ariaLabel?: string;
  className?: string;
  onChange: (value: string) => void;
}

export default function SearchInput({ value, placeholder, ariaLabel, className = '', onChange }: SearchInputProps) {
  return (
    <label className={`rtm-search ${className}`.trim()}>
      <Icon name="search" className="rtm-search__icon" />
      <input
        type="search"
        className="rtm-search__input"
        value={value}
        placeholder={placeholder}
        aria-label={ariaLabel || placeholder}
        onInput={(e: Event) => onChange((e.target as HTMLInputElement).value)}
      />
    </label>
  );
}
