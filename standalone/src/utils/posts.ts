import { __ } from '../wp';
import type { SegmentedOption } from '../types/ui';

interface Dated {
  month: string;
  monthLabel: string;
}

export function monthOptions(items: Dated[], allLabel = __('All Dates', 'my-plugin')): SegmentedOption[] {
  const months = new Map<string, string>();
  items.forEach((item) => months.set(item.month, item.monthLabel));

  return [
    { value: 'all', label: allLabel },
    ...Array.from(months.entries())
      .sort((a, b) => b[0].localeCompare(a[0]))
      .map(([value, label]) => ({ value, label })),
  ];
}
