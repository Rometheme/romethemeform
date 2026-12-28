import { useEffect, useState, __ } from '../wp';
import { getMenuItems, MenuGroup } from '../data/menu';
import { linkTo } from '../router';
import { rtmform } from '../rtmform';
import { Icon } from './icons';
import Collapse from '../motion/Collapse';
import BrandLogo from './BrandLogo';

const STORAGE_KEY = 'rtmform_sidebar_expanded';

function readInitialExpanded(): boolean {
  try {
    return window.localStorage.getItem(STORAGE_KEY) === '1';
  } catch {
    return false;
  }
}

interface SidebarProps {
  currentPath: string;
  onNavigate: (path: string) => void;
}

export default function Sidebar({ currentPath, onNavigate }: SidebarProps) {
  const version = window.RTMFORM_DASHBOARD?.version ?? '';
  const isPro = Boolean(window.RTMFORM_DASHBOARD?.isPro);
  const [groups, setGroups] = useState(getMenuItems);
  const [expanded, setExpanded] = useState(readInitialExpanded);

  useEffect(() => {
    const sync = () => setGroups(getMenuItems());
    const unsubscribe = rtmform.hooks.filters.subscribe('rtmform/menu_items', sync);
    sync();
    return unsubscribe;
  }, []);

  const toggleExpanded = () => {
    setExpanded((prev: boolean) => {
      const next = !prev;
      try {
        window.localStorage.setItem(STORAGE_KEY, next ? '1' : '0');
      } catch {
        // ignore storage errors
      }
      return next;
    });
  };

  return (
    <aside className={`rtm-sidebar rtm-sidebar--rail${expanded ? ' is-expanded' : ''}`}>
      <div className="rtm-sidebar__head">
        <div className="rtm-sidebar__brand">
          <BrandLogo size={expanded ? 'lg' : 'md'} />
          {expanded && version && <span className="rtm-sidebar__version">v{version}</span>}
        </div>
        {expanded ? (
          <div className={`rtm-license${isPro ? ' is-pro' : ''}`}>
            <span className="rtm-license__value">
              <Icon name="shield" size={14} />
              {isPro ? __('Pro', 'romethemeform') : __('Free', 'romethemeform')}
            </span>
          </div>
        ) : (
          <div
            className={`rtm-license rtm-license--compact${isPro ? ' is-pro' : ''}`}
            title={isPro ? __('Pro', 'romethemeform') : __('Free', 'romethemeform')}
          >
            <span className="rtm-license__value">
              <Icon name="shield" size={14} />
            </span>
          </div>
        )}
      </div>

      <nav className="rtm-sidebar__nav" aria-label={__('RTMForm menu', 'romethemeform')}>
        {groups.map((group) => (
          <SidebarGroup
            key={group.id}
            group={group}
            expanded={expanded}
            currentPath={currentPath}
            onNavigate={onNavigate}
          />
        ))}
      </nav>

      <div className="rtm-sidebar__foot">
        <button
          type="button"
          className="rtm-sidebar__toggle"
          aria-expanded={expanded}
          aria-label={expanded ? __('Collapse sidebar', 'romethemeform') : __('Expand sidebar', 'romethemeform')}
          title={expanded ? __('Collapse sidebar', 'romethemeform') : __('Expand sidebar', 'romethemeform')}
          onClick={toggleExpanded}
        >
          <Icon name={expanded ? 'panel-left-close' : 'panel-left-open'} size={18} />
          {expanded && <span>{__('Collapse', 'romethemeform')}</span>}
        </button>
      </div>
    </aside>
  );
}

interface SidebarGroupProps extends SidebarProps {
  group: MenuGroup;
  expanded: boolean;
}

function SidebarGroup({ group, expanded, currentPath, onNavigate }: SidebarGroupProps) {
  const [open, setOpen] = useState(true);
  const listId = `rtm-sidebar-group-${group.id}`;

  if (!expanded) {
    return (
      <div className="rtm-sidebar__group is-rail">
        <ul className="rtm-sidebar__items is-rail">
          {group.items.map((item) => {
            const active =
              item.path === currentPath ||
              (item.path === '' && currentPath === 'forms');
            const label = __(item.title, 'romethemeform');

            return (
              <li key={item.path}>
                <a
                  {...linkTo(item.path, onNavigate)}
                  className={`rtm-sidebar__item is-rail${active ? ' is-active' : ''}`}
                  aria-label={label}
                  aria-current={active ? 'page' : undefined}
                  title={label}
                  data-tooltip={label}
                >
                  <Icon name={item.icon ?? group.icon} size={18} />
                </a>
              </li>
            );
          })}
        </ul>
      </div>
    );
  }

  return (
    <div className={`rtm-sidebar__group${open ? ' is-open' : ''}`}>
      <button
        type="button"
        className="rtm-sidebar__group-toggle"
        aria-expanded={open}
        aria-controls={listId}
        onClick={() => setOpen(!open)}
      >
        <span className="rtm-sidebar__group-icon">
          <Icon name={group.icon} />
        </span>
        <span className="rtm-sidebar__group-title">{__(group.title, 'romethemeform')}</span>
        <Icon name="chevron-down" className="rtm-sidebar__chevron" />
      </button>

      <Collapse open={open} id={listId}>
        <ul className="rtm-sidebar__items">
          {group.items.map((item) => {
            const active =
              item.path === currentPath ||
              (item.path === '' && currentPath === 'forms');

            return (
              <li key={item.path}>
                <a
                  {...linkTo(item.path, onNavigate)}
                  className={`rtm-sidebar__item${active ? ' is-active' : ''}`}
                  aria-current={active ? 'page' : undefined}
                >
                  <span className="rtm-sidebar__item-label">
                    <Icon name={item.icon ?? group.icon} size={15} />
                    <span>{__(item.title, 'romethemeform')}</span>
                  </span>
                  {item.badge && <span className="rtm-sidebar__badge">{item.badge}</span>}
                </a>
              </li>
            );
          })}
        </ul>
      </Collapse>
    </div>
  );
}
