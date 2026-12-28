import './styles/index.css';
import './styles/editor.css';
import { createElement, createRoot } from './wp';
import EditorLibrary from './pages/EditorLibrary';

const QUICKSTART_ROOT_ID = 'rtm-quickstart-root';

function mount() {
  // Never mount standalone QuickStart if RTMKit QuickStart is present.
  const win = window as any;
  if (win.RTMKIT_QUICKSTART || win.RTMKitQuickStart) return;

  const config = window.RTMFORM_QUICKSTART;
  if (!config || document.getElementById(QUICKSTART_ROOT_ID)) return;

  const el = document.createElement('div');
  el.id = QUICKSTART_ROOT_ID;
  el.className = 'rtmkit rtm-quickstart-root';
  document.body.appendChild(el);

  const app = createElement(EditorLibrary, { config });
  if (typeof createRoot === 'function') {
    createRoot(el).render(app);
  } else if (typeof (wp.element as any).render === 'function') {
    (wp.element as any).render(app, el);
  }
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', mount);
} else {
  mount();
}
