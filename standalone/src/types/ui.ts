import type { IconName } from '../components/icons';

export type ButtonVariant = 'primary' | 'secondary' | 'outline' | 'danger' | 'ghost' | 'link' | 'link-muted' | 'link-danger';

export type ButtonAs = 'button' | 'a' | 'span' | 'div' | 'label' | ((props: any) => any);

export type IconButtonVariant = 'default' | 'danger' | 'ghost';

export type ControlSize = 'sm' | 'md';

export type ModalSize = 'md' | 'lg' | 'xl' | 'video';

export type SegmentedVariant = 'pill' | 'underline' | 'soft';

export type BadgeTone = 'accent' | 'warning' | 'danger' | 'neutral' | 'pro';

export interface SegmentedOption<T extends string = string> {
  value: T;
  label: string;
  locked?: boolean;
  description?: string;
  image?: string;
}

export interface LinkItem {
  label: string;
  href: string;
  external?: boolean;
}

export interface CommunityLink extends LinkItem {
  icon: IconName;
  title: string;
}
