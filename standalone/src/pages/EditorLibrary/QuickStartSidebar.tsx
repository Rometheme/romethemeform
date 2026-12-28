import { Button } from '../../components/ui';
import type { QuickStartCategory } from '../../types/quickstart';

interface QuickStartSidebarProps {
  caption: string;
  items: QuickStartCategory[];
  value: string;
  onChange: (value: string) => void;
}

export default function QuickStartSidebar({ caption, items, value, onChange }: QuickStartSidebarProps) {
  return (
    <nav className="rtm-quickstart__sidebar" aria-label={caption}>
      <span className="rtm-quickstart__caption">{caption}</span>
      {items.map((item) => (
        <Button
          key={item.value}
          variant="ghost"
          size="sm"
          block
          className={`rtm-quickstart__nav${item.value === value ? ' is-active' : ''}`}
          aria-current={item.value === value ? 'true' : undefined}
          onClick={() => onChange(item.value)}
        >
          {item.label?.split(' ')[0] ?? item.label}
        </Button>
      ))}
    </nav>
  );
}
