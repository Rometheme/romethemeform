import { rtmform } from '../rtmform';
import type { IconName } from '../components/icons';

export interface MenuItem {
  title: string;
  path: string;
  icon?: IconName;
  badge?: string;
}

export interface MenuGroup {
  id: string;
  title: string;
  icon: IconName;
  items: MenuItem[];
}

export const MENU_BASE: MenuGroup[] = [
  {
    id: 'form-builder',
    title: 'Form Builder',
    icon: 'forms',
    items: [
      { title: 'All Forms', path: '', icon: 'forms' },
      { title: 'Submissions', path: 'entries', icon: 'inbox' },
    ],
  },
  {
    id: 'settings',
    title: 'Settings',
    icon: 'settings',
    items: [
      { title: 'Form Settings', path: 'settings', icon: 'settings' },
    ],
  },
];

export function getMenuItems(): MenuGroup[] {
  const filtered = rtmform.hooks.filters.doFilter(
    'rtmform/menu_items',
    MENU_BASE.map((group) => ({
      ...group,
      items: group.items.map((item) => ({ ...item })),
    })),
  );

  return Array.isArray(filtered) ? filtered : MENU_BASE;
}

export function findMenuItem(path: string, groups: MenuGroup[] = getMenuItems()): MenuItem | undefined {
  for (const group of groups) {
    const found = group.items.find((item) => item.path === path);
    if (found) return found;
  }
  return undefined;
}
