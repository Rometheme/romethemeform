export type PostStatus = 'publish' | 'draft' | 'pending' | 'private' | 'future' | 'trash' | 'spam';

export type PostView = 'all' | 'publish' | 'draft' | 'spam' | 'trash';

export type PostBulkAction = 'publish' | 'draft' | 'trash' | 'restore' | 'delete' | 'spam' | 'unspam';

export interface LinkedPost {
  id: number;
  title: string;
  url: string;
}

export interface PostOption {
  id: number;
  title: string;
}
