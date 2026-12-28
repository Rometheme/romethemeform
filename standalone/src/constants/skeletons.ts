import type { SkeletonConfig, SkeletonNode } from '../types/skeleton';

const line: SkeletonNode = { type: 'block', height: 12, radius: 'pill' };

const table: SkeletonNode = {
  type: 'card',
  padding: 0,
  overflow: 'hidden',
  children: [
    { type: 'block', height: 48, tone: 'soft', radius: 0 },
    {
      type: 'repeat',
      count: 6,
      wrapper: 'stack',
      item: {
        type: 'row',
        gap: 16,
        padding: '18px 24px',
        children: [
          { type: 'block', width: 18, height: 18, radius: 'sm' },
          { ...line, flex: 2 },
          { ...line, flex: 1 },
          { ...line, flex: 1 },
        ],
      },
    },
  ],
};

const config: SkeletonConfig = {
  partials: {},
  pages: {
    table,
    'form-builder': {
      type: 'stack',
      gap: 16,
      children: [
        {
          type: 'row',
          justify: 'between',
          gap: 16,
          children: [
            { type: 'block', width: 200, height: 28 },
            { type: 'block', width: 140, height: 40 },
          ],
        },
        { type: 'block', height: 56, tone: 'soft', radius: 'md' },
        table,
      ],
    },
    'editor-grid': {
      type: 'repeat',
      count: 6,
      wrapper: 'grid',
      columns: 'repeat(auto-fill, minmax(220px, 1fr))',
      gap: 16,
      item: {
        type: 'card',
        padding: 0,
        overflow: 'hidden',
        children: [
          { type: 'block', height: 150, radius: 0, tone: 'soft' },
          {
            type: 'stack',
            gap: 12,
            padding: '14px 12px 12px',
            children: [
              { ...line, width: '70%' },
              { type: 'block', height: 36, radius: 'md' },
            ],
          },
        ],
      },
    },
  },
};

export function getSkeletonConfig(): SkeletonConfig {
  return config;
}
