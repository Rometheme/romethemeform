import { useEffect, useState } from '../wp';
import { TABLE_PAGE_SIZE } from '../constants/posts';

export function usePagination<T>(items: T[], resetKey: string, pageSize = TABLE_PAGE_SIZE) {
  const [page, setPage] = useState(1);
  const pageCount = Math.max(1, Math.ceil(items.length / pageSize));
  const current = Math.min(page, pageCount);

  useEffect(() => setPage(1), [resetKey]);

  return {
    page: current,
    pageCount,
    setPage,
    pageItems: items.slice((current - 1) * pageSize, current * pageSize),
  };
}
