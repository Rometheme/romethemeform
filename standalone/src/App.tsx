import { __ } from './wp';
import { usePath } from './router';
import { findMenuItem } from './data/menu';
import Sidebar from './components/Sidebar';
import FormBuilder from './components/FormBuilder';
import FormSettings from './pages/FormSettings';
import NoticeCard from './components/NoticeCard';
import PageExtensionSlot from './slots/PageExtensionSlot';

export default function App() {
  const [path, navigate, params] = usePath();
  const item = findMenuItem(path);

  return (
    <div className="rtm-layout">
      <Sidebar currentPath={path} onNavigate={navigate} />
      <main className="rtm-content">
        {path === '' || path === 'forms' ? (
          <FormBuilder initialTab="builder" onNavigate={navigate} />
        ) : path === 'entries' ? (
          <FormBuilder initialTab="submissions" onNavigate={navigate} />
        ) : path === 'settings' ? (
          <FormSettings />
        ) : (
          <PageExtensionSlot
            path={path}
            params={params}
            navigate={navigate}
            fallback={
              <div className="rtm-page">
                <NoticeCard
                  title={item ? item.title : __('Page not found', 'romethemeform')}
                  text={__('The requested RTMForm page could not be found.', 'romethemeform')}
                />
              </div>
            }
          />
        )}
      </main>
    </div>
  );
}
