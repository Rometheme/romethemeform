export const TABLE_PAGE_SIZE = 20;

export const POST_VIEWS: SegmentedOption<PostView>[] = [
  { value: 'all', label: 'All' },
  { value: 'publish', label: 'Publish' },
  { value: 'draft', label: 'Draft' },
  { value: 'trash', label: 'Trash' },
];

export const ENTRY_VIEWS: SegmentedOption<PostView>[] = [
  { value: 'all', label: 'All' },
  { value: 'publish', label: 'Publish' },
  { value: 'draft', label: 'Draft' },
  { value: 'spam', label: 'Spam' },
  { value: 'trash', label: 'Trash' },
];

export const POST_BULK_ACTIONS: SegmentedOption<PostBulkAction | ''>[] = [
  { value: '', label: 'Bulk Actions' },
  { value: 'publish', label: 'Publish' },
  { value: 'draft', label: 'Move to Draft' },
  { value: 'trash', label: 'Move to Trash' },
];

export const ENTRY_BULK_ACTIONS: SegmentedOption<PostBulkAction | ''>[] = [
  { value: '', label: 'Bulk Actions' },
  { value: 'spam', label: 'Mark as Spam' },
  { value: 'trash', label: 'Move to Trash' },
];

export const ENTRY_SPAM_ACTIONS: SegmentedOption<PostBulkAction | ''>[] = [
  { value: '', label: 'Bulk Actions' },
  { value: 'unspam', label: 'Not Spam' },
  { value: 'trash', label: 'Move to Trash' },
];

export const POST_TRASH_ACTIONS: SegmentedOption<PostBulkAction | ''>[] = [
  { value: '', label: 'Bulk Actions' },
  { value: 'restore', label: 'Restore' },
  { value: 'delete', label: 'Delete Permanently' },
];

export const POST_STATUS_LABELS: Record<PostStatus, string> = {
  publish: 'Published',
  draft: 'Draft',
  pending: 'Pending',
  private: 'Private',
  future: 'Scheduled',
  trash: 'Trash',
  spam: 'Spam',
};

export const POST_BULK_MESSAGES: Record<PostBulkAction, string> = {
  publish: '%d item(s) published.',
  draft: '%d item(s) moved to draft.',
  trash: '%d item(s) moved to trash.',
  restore: '%d item(s) restored.',
  delete: '%d item(s) permanently deleted.',
  spam: '%d item(s) marked as spam.',
  unspam: '%d item(s) moved out of spam.',
};

export const inPostView = (status: PostStatus, view: PostView) =>
  view === 'all' ? status !== 'trash' && status !== 'spam' : status === view;