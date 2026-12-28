import { __ } from '../wp';
import { Checkbox } from './ui';

export interface DataColumn<T> {
  key: string;
  label: string | JSX.Element;
  className?: string;
  render: (item: T) => any;
}

interface DataTableProps<T> {
  items: T[];
  columns: DataColumn<T>[];
  getKey: (item: T) => number;
  selected: number[];
  emptyText: string;
  onSelect: (ids: number[]) => void;
}

export default function DataTable<T>({ items, columns, getKey, selected, emptyText, onSelect }: DataTableProps<T>) {
  const ids = items.map(getKey);
  const checkedCount = ids.filter((id) => selected.includes(id)).length;

  const toggle = (id: number, checked: boolean) =>
    onSelect(checked ? [...selected, id] : selected.filter((x) => x !== id));

  return (
    <div className="rtm-data-table__scroll">
      <table className="rtm-data-table">
        <thead>
          <tr>
            <th className="rtm-data-table__check">
              <Checkbox
                checked={ids.length > 0 && checkedCount === ids.length}
                indeterminate={checkedCount > 0}
                disabled={!ids.length}
                ariaLabel={__('Select all', 'my-plugin')}
                onChange={(checked) => onSelect(checked ? ids : [])}
              />
            </th>
            {columns.map((column) => (
              <th key={column.key} className={column.className}>
                {column.label}
              </th>
            ))}
          </tr>
        </thead>
        <tbody>
          {items.length ? (
            items.map((item) => {
              const id = getKey(item);
              const isSelected = selected.includes(id);
              return (
                <tr key={id} className={`rtm-data-table__row${isSelected ? ' is-selected' : ''}`} data-reveal-item>
                  <td className="rtm-data-table__check">
                    <Checkbox checked={isSelected} ariaLabel={`#${id}`} onChange={(checked) => toggle(id, checked)} />
                  </td>
                  {columns.map((column) => (
                    <td key={column.key} className={column.className}>
                      {column.render(item)}
                    </td>
                  ))}
                </tr>
              );
            })
          ) : (
            <tr>
              <td colSpan={columns.length + 1} className="rtm-data-table__empty">
                {emptyText}
              </td>
            </tr>
          )}
        </tbody>
      </table>
    </div>
  );
}
