import { __ } from '../wp';
import { Dropdown, Segmented } from './ui';
import PageToolbar from './PageToolbar';
import type { SegmentedOption } from '../types/ui';

interface PageTabsProps<T extends string> {
  options: SegmentedOption<T>[];
  value: T;
  ariaLabel: string;
  maxVisible?: number;
  action?: any;
  onChange: (value: T) => void;
}

export default function PageTabs<T extends string>({ options, value, ariaLabel, maxVisible, action, onChange }: PageTabsProps<T>) {
  const limit = maxVisible && options.length > maxVisible + 1 ? maxVisible : options.length;
  const visible = options.slice(0, limit);
  const overflow = options.slice(limit);

  return (
    <PageToolbar action={action}>
      <div className="rtm-page-tabs__list">
        <Segmented options={visible} value={value} ariaLabel={ariaLabel} onChange={onChange} />
        {overflow.length > 0 && (
          <Dropdown
            label={__('More', 'my-plugin')}
            options={overflow}
            value={overflow.some((o) => o.value === value) ? value : undefined}
            className="rtm-page-tabs__more"
            onSelect={onChange}
          />
        )}
      </div>
    </PageToolbar>
  );
}
