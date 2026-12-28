import { useRef } from '../../wp';
import { Icon } from '../icons';
import { useSlidingIndicator } from '../../motion/useSlidingIndicator';
import type { ControlSize, SegmentedOption, SegmentedVariant } from '../../types/ui';

interface SegmentedProps<T extends string> {
  options: SegmentedOption<T>[];
  value: T;
  size?: ControlSize;
  variant?: SegmentedVariant;
  block?: boolean;
  ariaLabel?: string;
  className?: string;
  onChange: (value: T) => void;
}

export default function Segmented<T extends string>({
  options,
  value,
  size = 'md',
  variant = 'pill',
  block,
  ariaLabel,
  className = '',
  onChange,
}: SegmentedProps<T>) {
  const rootRef = useRef(null);
  const indicatorRef = useRef(null);

  useSlidingIndicator(rootRef, indicatorRef, `${value}|${options.map((o) => o.label).join('|')}`, {
    activeSelector: '.rtm-segmented__item.is-active',
  });

  const classes = [
    'rtm-segmented',
    variant !== 'pill' ? `rtm-segmented--${variant}` : '',
    size === 'sm' ? 'rtm-segmented--sm' : '',
    block ? 'rtm-segmented--block' : '',
    className,
  ]
    .filter(Boolean)
    .join(' ');

  return (
    <div ref={rootRef} className={classes} role="tablist" aria-label={ariaLabel}>
      <span ref={indicatorRef} className="rtm-segmented__indicator" aria-hidden="true" />
      {options.map((option) => {
        const selected = option.value === value;
        return (
          <button
            key={option.value}
            type="button"
            role="tab"
            aria-selected={selected}
            className={`rtm-segmented__item${selected ? ' is-active' : ''}${option.locked ? ' is-locked' : ''}`}
            onClick={() => onChange(option.value)}
          >
            {option.label}
            {option.locked && <Icon name="lock" size={12} className="rtm-segmented__lock" />}
          </button>
        );
      })}
    </div>
  );
}
