export type IconName =
  | 'alert'
  | 'arrow-left'
  | 'book'
  | 'check'
  | 'chevron-down'
  | 'chevron-left'
  | 'chevron-right'
  | 'copy'
  | 'crown'
  | 'crown-fill'
  | 'download'
  | 'external'
  | 'eye'
  | 'eye-off'
  | 'forms'
  | 'headset'
  | 'inbox'
  | 'loading'
  | 'lock'
  | 'panel-left-close'
  | 'panel-left-open'
  | 'plus'
  | 'search'
  | 'settings'
  | 'shield'
  | 'trash'
  | 'undo'
  | 'upload-cloud'
  | 'x';

interface IconProps {
  name: IconName;
  size?: number;
  className?: string;
}

const paths: Record<IconName, string> = {
  alert: 'M12 8v4m0 4h.01M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z',
  'arrow-left': 'M19 12H5m7 7-7-7 7-7',
  loading: 'M21 12a9 9 0 1 1-6.219-8.56',
  book: 'M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 0 4 22V5.5Zm0 0V22',
  check: 'm5 12 4 4L19 6',
  'chevron-down': 'm6 9 6 6 6-6',
  'chevron-left': 'm15 18-6-6 6-6',
  'chevron-right': 'm9 18 6-6-6-6',
  copy: 'M8 8V4a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-4M4 8h10a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V10a2 2 0 0 1 2-2Z',
  crown: 'M11.562 3.266a.5.5 0 0 1 .876 0L15.39 8.87a1 1 0 0 0 1.516.294L21.183 5.5a.5.5 0 0 1 .798.519l-2.834 10.246a1 1 0 0 1-.956.734H5.81a1 1 0 0 1-.957-.734L2.02 6.02a.5.5 0 0 1 .798-.519l4.276 3.664a1 1 0 0 0 1.516-.294zM5 21h14',
  'crown-fill': 'M11.562 3.266a.5.5 0 0 1 .876 0L15.39 8.87a1 1 0 0 0 1.516.294L21.183 5.5a.5.5 0 0 1 .798.519l-2.834 10.246a1 1 0 0 1-.956.734H5.81a1 1 0 0 1-.957-.734L2.02 6.02a.5.5 0 0 1 .798-.519l4.276 3.664a1 1 0 0 0 1.516-.294zM5 21h14',
  download: 'M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4m7 0 2 2 2-2m-2 2V3',
  external: 'M14 3h7v7m-1-6L10 14m9-1v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h6',
  eye: 'M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Zm10 3a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z',
  'eye-off': 'M3 3l18 18M10.6 10.6A2 2 0 0 0 13.4 13.4M9.9 5.2A10 10 0 0 1 12 5c6.5 0 10 7 10 7a18 18 0 0 1-3.2 4.3M6.2 6.2A18 18 0 0 0 2 12s3.5 7 10 7a10 10 0 0 0 5.4-1.6',
  forms: 'M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9h6m-6 4h4',
  headset: 'M3 13v-2a9 9 0 0 1 18 0v2m-18 0v5a2 2 0 0 0 2 2h2v-7H5a2 2 0 0 0-2 2Zm18-2v5a2 2 0 0 1-2 2h-2v-7h2a2 2 0 0 1 2 2Z',
  inbox: 'M4 4h16v12h-4l-2 3h-4l-2-3H4V4Zm0 10h4l2 3h4l2-3h4',
  lock: 'M5 10h14v11H5zM8 10V7a4 4 0 0 1 8 0v3',
  'panel-left-close': 'M3 5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5Zm6-2v18m6-12-3 3 3 3',
  'panel-left-open': 'M3 5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5Zm6-2v18m4-12 3 3-3 3',
  plus: 'M12 5v14m-7-7h14',
  search: 'M11 19a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm6-2 4 4',
  settings: 'M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm7.4-3a7.4 7.4 0 0 0-.1-1l2.1-1.6-2-3.5-2.5 1a7.4 7.4 0 0 0-1.7-1L14.8 3h-5.6l-.4 2.9a7.4 7.4 0 0 0-1.7 1l-2.5-1-2 3.5L4.7 11a7.4 7.4 0 0 0 0 2l-2.1 1.6 2 3.5 2.5-1a7.4 7.4 0 0 0 1.7 1L9.2 21h5.6l.4-2.9a7.4 7.4 0 0 0 1.7-1l2.5 1 2-3.5-2.1-1.6c.1-.3.1-.7.1-1Z',
  shield: 'm12 22 1.5-.7A13 13 0 0 0 21 9V5l-9-3-9 3v4a13 13 0 0 0 7.5 12.3L12 22Zm-3-10 2 2 4-4',
  trash: 'M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v7m4-7v7',
  undo: 'M3 10h10a8 8 0 0 1 8 8v2M3 10l6-6m-6 6 6 6',
  'upload-cloud': 'M16 16l-4-4-4 4m4-4v12M20 16.6A5 5 0 0 0 18 7h-1.3A8 8 0 1 0 4 15.3',
  x: 'M18 6 6 18M6 6l12 12',
};

export function Icon({ name, size = 16, className }: IconProps) {
  return (
    <svg
      className={className}
      width={size}
      height={size}
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth="1.8"
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
    >
      <path d={paths[name]} />
    </svg>
  );
}

export default Icon;
