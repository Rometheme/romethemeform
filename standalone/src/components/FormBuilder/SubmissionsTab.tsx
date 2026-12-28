import { useEffect, useMemo, useRef, useState, __ } from '../../wp';
import { Select } from '../../components/ui';
import TablePanel from '../../components/TablePanel';
import DataTable, { DataColumn } from '../../components/DataTable';
import BulkActions from '../../components/BulkActions';
import RowActions from '../../components/RowActions';
import PostDateCell from '../../components/PostDateCell';
import LinkedPosts from '../../components/LinkedPosts';
import ResourceState from '../../components/ResourceState';
import { usePagination } from '../../hooks/usePagination';
import { useReveal } from '../../motion/useReveal';
import {
  ENTRY_BULK_ACTIONS,
  ENTRY_SPAM_ACTIONS,
  ENTRY_VIEWS,
  POST_TRASH_ACTIONS,
  inPostView,
} from '../../constants/posts';
import { monthOptions } from '../../utils/posts';
import EntryDrawer from './EntryDrawer';
import type { useFormEntries } from '../../hooks/useFormEntries';
import type { SegmentedOption } from '../../types/ui';
import type { FormEntry, FormEntryData } from '../../types/forms';
import type { PostBulkAction, PostView } from '../../types/posts';

interface SubmissionsTabProps {
  entries: ReturnType<typeof useFormEntries>;
  formFilter: string;
  onFormFilter: (formId: string) => void;
}

export default function SubmissionsTab({ entries, formFilter, onFormFilter }: SubmissionsTabProps) {
  const scope = useRef(null);
  const [view, setView] = useState('all' as PostView);
  const [query, setQuery] = useState('');
  const [month, setMonth] = useState('all');
  const [pageFilter, setPageFilter] = useState('all');
  const [selected, setSelected] = useState([] as number[]);

  const data: FormEntryData | null = entries.data;
  const items: FormEntry[] = data?.items ?? [];
  const search = query.trim().toLowerCase();

  useEffect(() => setSelected([]), [formFilter]);

  const scoped: FormEntry[] = useMemo(
    () =>
      items.filter(
        (item) =>
          (formFilter === 'all' || String(item.formId) === formFilter) &&
          (pageFilter === 'all' || String(item.referer?.id ?? 0) === pageFilter)
      ),
    [items, formFilter, pageFilter]
  );

  const visible: FormEntry[] = useMemo(
    () =>
      scoped.filter(
        (item) =>
          inPostView(item.status, view) &&
          (month === 'all' || item.month === month) &&
          (!search || item.title.toLowerCase().includes(search) || item.formTitle.toLowerCase().includes(search))
      ),
    [scoped, view, month, search]
  );

  const pager = usePagination(visible, `${view}|${month}|${search}|${formFilter}|${pageFilter}`);

  useReveal(scope, { selector: '[data-reveal-item]', stagger: 0.03, dependencies: [!!data, view, formFilter, pager.page] });

  if (!data) {
    return (
      <ResourceState
        error={entries.error}
        loading={entries.loading}
        label={__('Loading submissions', 'my-plugin')}
        skeleton="table"
        onRetry={() => entries.reload()}
      />
    );
  }

  const viewOptions: SegmentedOption<PostView>[] = ENTRY_VIEWS.map((option) => ({
    ...option,
    label: `${__(option.label, 'my-plugin')} (${scoped.filter((item) => inPostView(item.status, option.value)).length})`,
  }));

  const formOptions: SegmentedOption[] = [
    { value: 'all', label: __('All Forms', 'my-plugin') },
    ...data.forms.map((form) => ({ value: String(form.id), label: form.title })),
  ];

  const pages = new Map<string, string>();
  items.forEach((item) => item.referer && pages.set(String(item.referer.id), item.referer.title));
  const pageOptions: SegmentedOption[] = [
    { value: 'all', label: __('All Pages', 'my-plugin') },
    ...Array.from(pages.entries()).map(([value, label]) => ({ value, label })),
  ];

  const runBulk = async (action: PostBulkAction, ids: number[]) => {
    if (action === 'delete' && !window.confirm(__('Delete the selected submissions permanently?', 'my-plugin'))) return;
    if (await entries.bulk(action, ids)) setSelected((prev: number[]) => prev.filter((id) => !ids.includes(id)));
  };

  const columns: DataColumn<FormEntry>[] = [
    {
      key: 'title',
      label: __('Title', 'my-plugin'),
      render: (item) => (
        <>
          <div className={`rtm-data-table__title${item.read ? '' : ' is-unread'}`}>{item.title}</div>
          <RowActions
            actions={
              item.status === 'trash'
                ? [
                    { label: __('Restore', 'my-plugin'), disabled: entries.bulking, onClick: () => runBulk('restore', [item.id]) },
                    { label: __('Delete Permanently', 'my-plugin'), danger: true, disabled: entries.bulking, onClick: () => runBulk('delete', [item.id]) },
                  ]
                : [
                    {
                      label: entries.opening === item.id ? __('Opening…', 'my-plugin') : __('View', 'my-plugin'),
                      disabled: entries.opening !== 0,
                      onClick: () => entries.open(item.id),
                    },
                    { label: __('Trash', 'my-plugin'), danger: true, disabled: entries.bulking, onClick: () => runBulk('trash', [item.id]) },
                  ]
            }
          />
        </>
      ),
    },
    { key: 'form', label: __('Form Name', 'my-plugin'), render: (item) => item.formTitle },
    {
      key: 'referer',
      label: __('Referral Page', 'my-plugin'),
      className: 'rtm-data-table__truncate',
      render: (item) => <LinkedPosts posts={item.referer ? [item.referer] : []} accent />,
    },
    { key: 'date', label: __('Date', 'my-plugin'), render: (item) => <PostDateCell status={item.status} date={item.date} /> },
  ];

  const bulkActions = (
    <BulkActions
      options={view === 'trash' ? POST_TRASH_ACTIONS : view === 'spam' ? ENTRY_SPAM_ACTIONS : ENTRY_BULK_ACTIONS}
      selected={selected.length}
      busy={entries.bulking}
      onApply={(action) => runBulk(action as PostBulkAction, selected)}
    />
  );

  return (
    <div ref={scope}>
      <TablePanel
        views={viewOptions}
        view={view}
        query={query}
        searchPlaceholder={__('Search Submission..', 'my-plugin')}
        shown={pager.pageItems.length}
        total={visible.length}
        page={pager.page}
        pageCount={pager.pageCount}
        onPage={pager.setPage}
        onView={(next) => {
          setView(next);
          setSelected([]);
        }}
        onQuery={setQuery}
        toolbar={
          <>
            {bulkActions}
            <Select
              options={pageOptions}
              value={pageFilter}
              ariaLabel={__('Filter by page', 'my-plugin')}
              className="rtm-table-panel__select"
              onChange={setPageFilter}
            />
            <Select
              options={formOptions}
              value={formOptions.some((o) => o.value === formFilter) ? formFilter : 'all'}
              ariaLabel={__('Filter by form', 'my-plugin')}
              className="rtm-table-panel__select"
              onChange={onFormFilter}
            />
            <Select
              options={monthOptions(items, __('All Time', 'my-plugin'))}
              value={month}
              ariaLabel={__('Filter by date', 'my-plugin')}
              className="rtm-table-panel__select"
              onChange={setMonth}
            />
          </>
        }
        footer={bulkActions}
      >
        <DataTable
          items={pager.pageItems}
          columns={columns}
          getKey={(item) => item.id}
          selected={selected}
          emptyText={
            view === 'trash'
              ? __('Trash is empty.', 'my-plugin')
              : view === 'spam'
                ? __('No spam submissions.', 'my-plugin')
                : __('No submission yet.', 'my-plugin')
          }
          onSelect={setSelected}
        />
      </TablePanel>

      <EntryDrawer
        entry={entries.detail}
        busy={entries.bulking}
        onAction={(action, id) => runBulk(action, [id])}
        onClose={entries.close}
      />
    </div>
  );
}
