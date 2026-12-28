import { __ } from '../../wp';
import { Icon } from '../icons';

interface PaginationProps {
  page: number;
  pageCount: number;
  onChange: (page: number) => void;
}

function pageList(page: number, count: number): (number | '…')[] {
  if (count <= 7) return Array.from({ length: count }, (_, i) => i + 1);
  const pages = new Set([1, count, page - 1, page, page + 1]);
  const sorted = Array.from(pages)
    .filter((p) => p >= 1 && p <= count)
    .sort((a, b) => a - b);
  const result: (number | '…')[] = [];
  sorted.forEach((p, i) => {
    if (i > 0 && p - sorted[i - 1] > 1) result.push('…');
    result.push(p);
  });
  return result;
}

export default function Pagination({ page, pageCount, onChange }: PaginationProps) {
  if (pageCount <= 1) return null;

  return (
    <nav className="rtm-pagination" aria-label={__('Pagination', 'my-plugin')}>
      <button
        type="button"
        className="rtm-pagination__item"
        disabled={page <= 1}
        aria-label={__('Previous page', 'my-plugin')}
        onClick={() => onChange(page - 1)}
      >
        <Icon name="chevron-left" size={16} />
      </button>
      {pageList(page, pageCount).map((item, index) =>
        item === '…' ? (
          <span key={`gap-${index}`} className="rtm-pagination__item rtm-pagination__item--gap">
            …
          </span>
        ) : (
          <button
            key={item}
            type="button"
            className={`rtm-pagination__item${item === page ? ' is-active' : ''}`}
            aria-current={item === page ? 'page' : undefined}
            onClick={() => onChange(item)}
          >
            {item}
          </button>
        )
      )}
      <button
        type="button"
        className="rtm-pagination__item"
        disabled={page >= pageCount}
        aria-label={__('Next page', 'my-plugin')}
        onClick={() => onChange(page + 1)}
      >
        <Icon name="chevron-right" size={16} />
      </button>
    </nav>
  );
}
