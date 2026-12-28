import { __, sprintf } from '../wp';
import { Card, Pagination, SearchInput, Segmented } from './ui';
import type { SegmentedOption } from '../types/ui';

interface TablePanelProps<V extends string> {
  views: SegmentedOption<V>[];
  view: V;
  query: string;
  searchPlaceholder: string;
  shown: number;
  total: number;
  page: number;
  pageCount: number;
  toolbar?: any;
  footer?: any;
  children?: any;
  onView: (view: V) => void;
  onQuery: (query: string) => void;
  onPage: (page: number) => void;
}

export default function TablePanel<V extends string>({
  views,
  view,
  query,
  searchPlaceholder,
  shown,
  total,
  page,
  pageCount,
  toolbar,
  footer,
  children,
  onView,
  onQuery,
  onPage,
}: TablePanelProps<V>) {
  const hasFooter = total > 0 && (footer || pageCount > 1);

  return (
    <Card padding="none" className="rtm-table-panel">
      <div className="rtm-table-panel__head">
        <Segmented variant="underline" options={views} value={view} ariaLabel={__('Status', 'my-plugin')} onChange={onView} />
        <SearchInput value={query} placeholder={searchPlaceholder} className="rtm-table-panel__search" onChange={onQuery} />
      </div>

      <div className="rtm-table-panel__filters">
        {toolbar}
        <span className="rtm-table-panel__count">{sprintf(__('Showing %1$d of %2$d items', 'my-plugin'), shown, total)}</span>
      </div>

      {children}

      {hasFooter && (
        <div className="rtm-table-panel__foot">
          {footer}
          <Pagination page={page} pageCount={pageCount} onChange={onPage} />
        </div>
      )}
    </Card>
  );
}
