import { Fragment, __ } from '../../wp';
import { getSkeletonConfig } from '../../constants/skeletons';
import type {
  SkeletonAlign,
  SkeletonBlockNode,
  SkeletonCardNode,
  SkeletonGridNode,
  SkeletonJustify,
  SkeletonLayoutKey,
  SkeletonNode,
  SkeletonRadius,
  SkeletonRepeatNode,
  SkeletonRowNode,
  SkeletonSize,
  SkeletonStackNode,
  SkeletonTone,
} from '../../types/skeleton';

const ALIGN_MAP: Record<SkeletonAlign, string> = {
  start: 'flex-start',
  center: 'center',
  end: 'flex-end',
  stretch: 'stretch',
};

const JUSTIFY_MAP: Record<SkeletonJustify, string> = {
  start: 'flex-start',
  center: 'center',
  end: 'flex-end',
  between: 'space-between',
};

const RADIUS_MAP: Record<Exclude<SkeletonRadius, number>, string> = {
  none: '0px',
  sm: '4px',
  md: '8px',
  lg: '12px',
  pill: '999px',
  circle: '50%',
};

const toSize = (value?: SkeletonSize): string | undefined => {
  if (value === undefined) return undefined;
  return typeof value === 'number' ? `${value}px` : value;
};

const toRadius = (radius?: SkeletonRadius): string | undefined => {
  if (radius === undefined) return undefined;
  return typeof radius === 'number' ? `${radius}px` : RADIUS_MAP[radius];
};

const toColumns = (columns?: number | string): string => {
  if (columns === undefined) return 'minmax(0, 1fr)';
  return typeof columns === 'number' ? `repeat(${columns}, minmax(0, 1fr))` : columns;
};

export interface SkeletonBlockProps {
  width?: SkeletonSize;
  height?: SkeletonSize;
  minHeight?: SkeletonSize;
  maxWidth?: SkeletonSize;
  radius?: SkeletonRadius;
  ratio?: string;
  tone?: SkeletonTone;
  flex?: number | string;
  alignSelf?: SkeletonAlign;
  className?: string;
}

export function SkeletonBlock({
  width,
  height,
  minHeight,
  maxWidth,
  radius = 'sm',
  ratio,
  tone = 'default',
  flex,
  alignSelf,
  className = '',
}: SkeletonBlockProps) {
  const style: Record<string, string | number | undefined> = {
    width: toSize(width),
    height: toSize(height),
    minHeight: toSize(minHeight),
    maxWidth: toSize(maxWidth),
    borderRadius: toRadius(radius),
    aspectRatio: ratio,
    flex,
    alignSelf: alignSelf ? ALIGN_MAP[alignSelf] : undefined,
  };

  const classes = [
    'rtm-skeleton-block',
    tone !== 'default' ? `rtm-skeleton-block--${tone}` : '',
    className,
  ]
    .filter(Boolean)
    .join(' ');

  return <span className={classes} style={style} aria-hidden="true" />;
}

function renderBlock(node: SkeletonBlockNode, key: string) {
  return (
    <SkeletonBlock
      key={key}
      width={node.width}
      height={node.height}
      minHeight={node.minHeight}
      maxWidth={node.maxWidth}
      radius={node.radius}
      ratio={node.ratio}
      tone={node.tone}
      flex={node.flex}
      alignSelf={node.alignSelf}
    />
  );
}

function renderStack(
  node: SkeletonStackNode,
  key: string,
  partials: Record<string, SkeletonNode>,
  visited: Set<string>,
) {
  const style: Record<string, string | number | undefined> = {
    gap: toSize(node.gap),
    alignItems: node.align ? ALIGN_MAP[node.align] : undefined,
    justifyContent: node.justify ? JUSTIFY_MAP[node.justify] : undefined,
    padding: toSize(node.padding),
    flex: node.flex,
    minHeight: toSize(node.minHeight),
  };

  return (
    <div key={key} className="rtm-skeleton-stack" style={style}>
      {node.children.map((child, idx) => renderNode(child, `${key}-${idx}`, partials, visited))}
    </div>
  );
}

function renderRow(
  node: SkeletonRowNode,
  key: string,
  partials: Record<string, SkeletonNode>,
  visited: Set<string>,
) {
  const style: Record<string, string | number | undefined> = {
    gap: toSize(node.gap),
    alignItems: node.align ? ALIGN_MAP[node.align] : undefined,
    justifyContent: node.justify ? JUSTIFY_MAP[node.justify] : undefined,
    flexWrap: node.wrap ? 'wrap' : undefined,
    padding: toSize(node.padding),
    flex: node.flex,
  };

  return (
    <div key={key} className="rtm-skeleton-row" style={style}>
      {node.children.map((child, idx) => renderNode(child, `${key}-${idx}`, partials, visited))}
    </div>
  );
}

function renderGrid(
  node: SkeletonGridNode,
  key: string,
  partials: Record<string, SkeletonNode>,
  visited: Set<string>,
) {
  const style: Record<string, string | number | undefined> = {
    '--rtm-sk-cols': toColumns(node.columns),
    gap: toSize(node.gap),
    alignItems: node.align ? ALIGN_MAP[node.align] : undefined,
  };

  const classes = [
    'rtm-skeleton-grid',
    node.collapseAt ? `rtm-skeleton-grid--collapse-${node.collapseAt}` : '',
  ]
    .filter(Boolean)
    .join(' ');

  return (
    <div key={key} className={classes} style={style}>
      {node.children.map((child, idx) => renderNode(child, `${key}-${idx}`, partials, visited))}
    </div>
  );
}

function renderCard(
  node: SkeletonCardNode,
  key: string,
  partials: Record<string, SkeletonNode>,
  visited: Set<string>,
) {
  const variant = node.variant ?? 'surface';
  const classes = [
    'rtm-skeleton-card',
    `rtm-skeleton-card--${variant}`,
    node.direction === 'row' ? 'rtm-skeleton-card--row' : '',
    node.overflow === 'hidden' ? 'rtm-skeleton-card--clip' : '',
  ]
    .filter(Boolean)
    .join(' ');

  const style: Record<string, string | number | undefined> = {
    gap: toSize(node.gap),
    padding: toSize(node.padding),
    alignItems: node.align ? ALIGN_MAP[node.align] : undefined,
    justifyContent: node.justify ? JUSTIFY_MAP[node.justify] : undefined,
    minHeight: toSize(node.minHeight),
    flex: node.flex,
  };

  return (
    <div key={key} className={classes} style={style}>
      {node.children.map((child, idx) => renderNode(child, `${key}-${idx}`, partials, visited))}
    </div>
  );
}

function renderRepeat(
  node: SkeletonRepeatNode,
  key: string,
  partials: Record<string, SkeletonNode>,
  visited: Set<string>,
) {
  const count = Math.max(0, node.count);
  const items = Array.from({ length: count }, (_, idx) => {
    const child = renderNode(node.item, `${key}-${idx}`, partials, visited);
    if (!node.divided) return child;
    return (
      <div key={`${key}-div-${idx}`} className="rtm-skeleton-divided__item">
        {child}
      </div>
    );
  });

  const wrapper = node.wrapper ?? (node.columns ? 'grid' : node.divided ? 'stack' : 'none');

  if (wrapper === 'grid') {
    const style: Record<string, string | number | undefined> = {
      '--rtm-sk-cols': toColumns(node.columns),
      gap: toSize(node.gap),
    };
    const classes = [
      'rtm-skeleton-grid',
      node.collapseAt ? `rtm-skeleton-grid--collapse-${node.collapseAt}` : '',
    ]
      .filter(Boolean)
      .join(' ');

    return (
      <div key={key} className={classes} style={style}>
        {items}
      </div>
    );
  }

  if (wrapper === 'stack') {
    const classes = [
      'rtm-skeleton-stack',
      node.divided ? 'rtm-skeleton-divided' : '',
    ]
      .filter(Boolean)
      .join(' ');

    return (
      <div key={key} className={classes} style={{ gap: toSize(node.gap) }}>
        {items}
      </div>
    );
  }

  if (wrapper === 'row') {
    return (
      <div key={key} className="rtm-skeleton-row" style={{ gap: toSize(node.gap) }}>
        {items}
      </div>
    );
  }

  return <Fragment key={key}>{items}</Fragment>;
}

function renderNode(
  node: SkeletonNode,
  key: string,
  partials: Record<string, SkeletonNode>,
  visited: Set<string>,
): any {
  switch (node.type) {
    case 'block':
      return renderBlock(node, key);
    case 'divider':
      return (
        <span
          key={key}
          className="rtm-skeleton-divider"
          style={node.marginY !== undefined ? { marginBlock: `${node.marginY}px` } : undefined}
          aria-hidden="true"
        />
      );
    case 'stack':
      return renderStack(node, key, partials, visited);
    case 'row':
      return renderRow(node, key, partials, visited);
    case 'grid':
      return renderGrid(node, key, partials, visited);
    case 'card':
      return renderCard(node, key, partials, visited);
    case 'repeat':
      return renderRepeat(node, key, partials, visited);
    case 'ref': {
      if (visited.has(node.partial)) return null;
      const target = partials[node.partial];
      if (!target) return null;
      const nextVisited = new Set(visited);
      nextVisited.add(node.partial);
      return renderNode(target, `${key}-ref-${node.partial}`, partials, nextVisited);
    }
    default:
      return null;
  }
}

export interface SkeletonProps {
  layout: SkeletonLayoutKey | SkeletonNode;
  label?: string;
  className?: string;
  partials?: Record<string, SkeletonNode>;
}

export default function Skeleton({
  layout,
  label = __('Loading', 'my-plugin'),
  className = '',
  partials,
}: SkeletonProps) {
  const config = getSkeletonConfig();
  const rootNode = typeof layout === 'string' ? config.pages[layout] : layout;
  if (!rootNode) return null;

  const mergedPartials = partials ? { ...config.partials, ...partials } : config.partials;

  return (
    <div
      className={`rtm-skeleton${className ? ` ${className}` : ''}`}
      role="status"
      aria-busy="true"
    >
      <div className="rtm-skeleton__canvas" aria-hidden="true">
        {renderNode(rootNode, 'root', mergedPartials, new Set())}
      </div>
      {label && <span className="screen-reader-text">{label}</span>}
    </div>
  );
}
