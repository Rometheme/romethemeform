import { useMemo, useState, __ } from '../../wp';
import { Button } from '../../components/ui';
import ResourceState from '../../components/ResourceState';
import QuickStartSidebar from './QuickStartSidebar';
import QuickStartToolbar from './QuickStartToolbar';
import QuickStartTemplateCard from './QuickStartTemplateCard';
import { useCachedResource } from '../../hooks/useCachedResource';
import { getLayoutLibrary } from '../../api/quickstart';
import { categoryLabel, isProLayout, matchesCategory } from '../../utils/quickstart';
import type { LayoutTemplate, QuickStartCategory, QuickStartConfig, QuickStartTier } from '../../types/quickstart';

interface LibraryPanelProps {
  category: string;
  config: QuickStartConfig;
  importing: string;
  onCategory: (category: string) => void;
  onImport: (template: LayoutTemplate) => void;
}

const ROOT_CATEGORY = 'forms';

export default function LibraryPanel({ category, config, importing, onCategory, onImport }: LibraryPanelProps) {
  const { data, error, loading, reload } = useCachedResource<LayoutTemplate[]>(
    'quickstart-layouts',
    () => getLayoutLibrary(config),
  );
  const [tier, setTier] = useState('all' as QuickStartTier);
  const [search, setSearch] = useState('');
  const [preview, setPreview] = useState(null as LayoutTemplate | null);

  const pool = useMemo(
    () => (data ?? []).filter((item: LayoutTemplate) => matchesCategory(String(item.template_category), ROOT_CATEGORY)),
    [data],
  );

  const categories: QuickStartCategory[] = useMemo(() => {
    const all = { value: 'all', label: __('All Templates', 'romethemeform') };
    const slugs: string[] = Array.from(new Set(pool.map((item: LayoutTemplate) => String(item.template_category))));
    const children = slugs
      .filter((slug) => slug !== ROOT_CATEGORY)
      .map((slug) => ({ value: slug, label: categoryLabel(slug.slice(ROOT_CATEGORY.length + 1)) }));
    return [all, ...children];
  }, [pool]);

  const visible = useMemo(() => {
    const term = search.trim().toLowerCase();
    return pool.filter((item: LayoutTemplate) => {
      const slug = String(item.template_category);
      if (category !== 'all' && !matchesCategory(slug, category)) return false;
      if (tier !== 'all' && isProLayout(item) !== (tier === 'pro')) return false;
      return !term || item.post_title.toLowerCase().includes(term);
    });
  }, [pool, category, tier, search]);

  let body;
  if (!data) {
    body = (
      <ResourceState
        error={error}
        loading={loading}
        label={__('Loading templates…', 'romethemeform')}
        skeleton="editor-grid"
        onRetry={reload}
      />
    );
  } else if (!visible.length) {
    body = (
      <p className="rtm-quickstart__empty">
        {pool.length
          ? __('No templates match your filter.', 'romethemeform')
          : __('No templates are available yet. Please check back soon.', 'romethemeform')}
      </p>
    );
  } else {
    body = (
      <div className="rtm-quickstart__grid">
        {visible.map((item: LayoutTemplate) => {
          const pro = isProLayout(item);
          return (
            <QuickStartTemplateCard
              key={item.template_id}
              title={item.post_title}
              image={item.preview_image}
              isPro={pro}
              locked={pro && !config.isPro}
              upgradeUrl={config.upgradeUrl}
              importing={importing === `layout-${item.template_id}`}
              disabled={!!importing}
              onPreview={item.preview_image ? () => setPreview(item) : undefined}
              onImport={() => onImport(item)}
            />
          );
        })}
      </div>
    );
  }

  if (preview) {
    return (
      <div className="rtm-quickstart__preview">
        <Button icon="arrow-left" variant="ghost" size="sm" onClick={() => setPreview(null)}>
          {__('Back to templates', 'romethemeform')}
        </Button>
        <img src={preview.preview_image} alt={preview.post_title} />
      </div>
    );
  }

  return (
    <div className="rtm-quickstart__layout">
      <QuickStartSidebar caption={__('Categories', 'romethemeform')} items={categories} value={category} onChange={onCategory} />
      <div className="rtm-quickstart__main">
        <QuickStartToolbar
          tier={tier}
          search={search}
          placeholder={__('Search Template...', 'romethemeform')}
          onTier={setTier}
          onSearch={setSearch}
        />
        <div className="rtm-quickstart__scroll">{body}</div>
      </div>
    </div>
  );
}
