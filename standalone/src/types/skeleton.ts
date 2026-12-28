export type SkeletonAlign = 'start' | 'center' | 'end' | 'stretch';
export type SkeletonJustify = 'start' | 'center' | 'end' | 'between';
export type SkeletonRadius = 'none' | 'sm' | 'md' | 'lg' | 'pill' | 'circle' | number;
export type SkeletonTone = 'default' | 'soft' | 'strong';
export type SkeletonCollapse = 'lg' | 'md' | 'sm';
export type SkeletonSize = number | string;

export interface SkeletonBlockNode {
  type: 'block';
  width?: SkeletonSize;
  height?: SkeletonSize;
  minHeight?: SkeletonSize;
  maxWidth?: SkeletonSize;
  radius?: SkeletonRadius;
  ratio?: string;
  tone?: SkeletonTone;
  flex?: number | string;
  alignSelf?: SkeletonAlign;
}

export interface SkeletonDividerNode {
  type: 'divider';
  marginY?: number;
}

export interface SkeletonStackNode {
  type: 'stack';
  gap?: number;
  align?: SkeletonAlign;
  justify?: SkeletonJustify;
  padding?: SkeletonSize;
  flex?: number | string;
  minHeight?: SkeletonSize;
  children: SkeletonNode[];
}

export interface SkeletonRowNode {
  type: 'row';
  gap?: number;
  align?: SkeletonAlign;
  justify?: SkeletonJustify;
  wrap?: boolean;
  padding?: SkeletonSize;
  flex?: number | string;
  children: SkeletonNode[];
}

export interface SkeletonGridNode {
  type: 'grid';
  columns?: number | string;
  gap?: number;
  align?: SkeletonAlign;
  collapseAt?: SkeletonCollapse;
  children: SkeletonNode[];
}

export interface SkeletonCardNode {
  type: 'card';
  variant?: 'surface' | 'inset' | 'flush';
  direction?: 'column' | 'row';
  gap?: number;
  padding?: SkeletonSize;
  align?: SkeletonAlign;
  justify?: SkeletonJustify;
  minHeight?: SkeletonSize;
  flex?: number | string;
  overflow?: 'hidden' | 'visible';
  children: SkeletonNode[];
}

export interface SkeletonRepeatNode {
  type: 'repeat';
  count: number;
  item: SkeletonNode;
  wrapper?: 'none' | 'stack' | 'grid' | 'row';
  columns?: number | string;
  gap?: number;
  divided?: boolean;
  collapseAt?: SkeletonCollapse;
}

export interface SkeletonRefNode {
  type: 'ref';
  partial: string;
}

export type SkeletonNode =
  | SkeletonBlockNode
  | SkeletonDividerNode
  | SkeletonStackNode
  | SkeletonRowNode
  | SkeletonGridNode
  | SkeletonCardNode
  | SkeletonRepeatNode
  | SkeletonRefNode;

export type SkeletonBuiltinLayoutKey =
  | 'quickstart'
  | 'widgets'
  | 'extensions'
  | 'templates'
  | 'kit-detail'
  | 'addons'
  | 'site-builder'
  | 'form-builder'
  | 'table'
  | 'mega-menu'
  | 'popup-builder'
  | 'settings'
  | 'settings-form'
  | 'account'
  | 'system'
  | 'mcp'
  | 'changelog'
  | 'editor-grid'
  | 'editor-panel'
  | 'addon-extensions';

export type SkeletonLayoutKey = SkeletonBuiltinLayoutKey | (string & {});

export interface SkeletonConfig {
  partials: Record<string, SkeletonNode>;
  pages: Record<string, SkeletonNode>;
}
