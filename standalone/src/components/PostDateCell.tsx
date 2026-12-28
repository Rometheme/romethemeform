import { __ } from '../wp';
import { POST_STATUS_LABELS } from '../constants/posts';
import type { PostStatus } from '../types/posts';

interface PostDateCellProps {
  status?: PostStatus;
  date: string;
}

export default function PostDateCell({ status, date }: PostDateCellProps) {
  return (
    <span className="rtm-date-cell">
      {status && <span>{__(POST_STATUS_LABELS[status] ?? status, 'my-plugin')}</span>}
      <span>{date}</span>
    </span>
  );
}
