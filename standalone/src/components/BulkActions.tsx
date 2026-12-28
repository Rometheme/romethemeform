import { useState, __ } from '../wp';
import { Button, Select } from './ui';
import type { SegmentedOption } from '../types/ui';

interface BulkActionsProps<T extends string> {
  options: SegmentedOption<T | ''>[];
  selected: number;
  busy: boolean;
  onApply: (action: T) => void;
}

export default function BulkActions<T extends string>({ options, selected, busy, onApply }: BulkActionsProps<T>) {
  const [action, setAction] = useState('' as T | '');
  const current = options.some((o) => o.value === action) ? action : '';

  return (
    <div className="rtm-table-panel__bulk">
      <Select
        options={options}
        value={current}
        ariaLabel={__('Bulk actions', 'my-plugin')}
        className="rtm-table-panel__select"
        onChange={setAction}
      />
      <Button variant="primary" loading={busy} disabled={!current || !selected} onClick={() => current && onApply(current as T)}>
        {__('Apply', 'my-plugin')}
      </Button>
    </div>
  );
}
