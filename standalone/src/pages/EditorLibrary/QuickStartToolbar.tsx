import { __ } from '../../wp';
import { SearchInput, Segmented } from '../../components/ui';
import type { QuickStartTier } from '../../types/quickstart';

const TIERS: { value: QuickStartTier; label: string }[] = [
  { value: 'all', label: 'All' },
  { value: 'free', label: 'Free' },
  { value: 'pro', label: 'Pro' },
];

interface QuickStartToolbarProps {
  tier?: QuickStartTier;
  search: string;
  placeholder: string;
  onTier?: (tier: QuickStartTier) => void;
  onSearch: (search: string) => void;
  children?: any;
}

export default function QuickStartToolbar({ tier, search, placeholder, onTier, onSearch, children }: QuickStartToolbarProps) {
  return (
    <div className="rtm-quickstart__toolbar">
      {tier && onTier ? (
        <Segmented
          size="sm"
          ariaLabel={__('Plan', 'romethemeform')}
          value={tier}
          options={TIERS.map((item) => ({ value: item.value, label: __(item.label, 'romethemeform') }))}
          onChange={onTier}
        />
      ) : (
        <div className="rtm-quickstart__toolbar-start">{children}</div>
      )}
      <SearchInput className="rtm-quickstart__search" value={search} placeholder={placeholder} onChange={onSearch} />
    </div>
  );
}
