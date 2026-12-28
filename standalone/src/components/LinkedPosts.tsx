import type { LinkedPost } from '../types/posts';

interface LinkedPostsProps {
  posts: LinkedPost[];
  empty?: string;
  accent?: boolean;
}

export default function LinkedPosts({ posts, empty = '—', accent }: LinkedPostsProps) {
  if (!posts.length) return <span className="rtm-linked-posts__empty">{empty}</span>;

  return (
    <span className={`rtm-linked-posts${accent ? ' rtm-linked-posts--accent' : ''}`} title={posts.map((p) => p.title).join(', ')}>
      {posts.map((post, index) => (
        <span key={post.id}>
          {index > 0 && ', '}
          <a href={post.url} target="_blank" rel="noreferrer" className="rtm-linked-posts__link">
            {post.title || `#${post.id}`}
          </a>
        </span>
      ))}
    </span>
  );
}
