interface ElementorNode {
  id?: string;
  elements?: ElementorNode[];
  [key: string]: unknown;
}

interface ElementorWindow extends Window {
  elementor?: {
    loaded?: boolean;
    elementsModel?: unknown;
    elements?: { models?: Array<{ cid: string }> };
    $previewContents?: any;
    on?: (event: string, cb: () => void) => void;
  };
  elementorCommon?: { helpers?: { getUniqueId?: () => string } };
  $e?: { run: (command: string, args?: Record<string, unknown>) => unknown };
}

let pendingInsertIndex: number | null = null;

const editor = () => window as ElementorWindow;

const fallbackId = () => Math.random().toString(16).slice(2, 9);

const withFreshIds = (nodes: ElementorNode[], makeId: () => string): ElementorNode[] =>
  nodes.map((node) => ({
    ...node,
    id: makeId(),
    elements: Array.isArray(node.elements) ? withFreshIds(node.elements, makeId) : node.elements,
  }));

export function isElementorReady(): boolean {
  const win = editor();
  return Boolean(win.elementor?.loaded && win.$e && win.elementor.elementsModel);
}

export function insertElementorContent(content: unknown[]): void {
  const win = editor();
  if (!win.$e || !win.elementor) {
    throw new Error('Elementor is not ready');
  }
  const makeId = () => win.elementorCommon?.helpers?.getUniqueId?.() ?? fallbackId();
  const options = typeof pendingInsertIndex === 'number' ? { at: pendingInsertIndex } : {};
  pendingInsertIndex = null;
  win.$e.run('document/elements/import', {
    model: win.elementor.elementsModel,
    data: { content: withFreshIds(content as ElementorNode[], makeId) },
    options,
  });
}

export function whenElementorReady(callback: () => void): () => void {
  if (isElementorReady()) {
    callback();
    return () => undefined;
  }
  const timer = window.setInterval(() => {
    if (!isElementorReady()) return;
    window.clearInterval(timer);
    callback();
  }, 300);
  return () => window.clearInterval(timer);
}

const PREVIEW_BTN_STYLE_ID = 'rform-add-template-style';
const PREVIEW_BTN_CLASS = 'rform-add-template';

function injectPreviewStyle(doc: Document): void {
  if (doc.getElementById(PREVIEW_BTN_STYLE_ID)) return;
  const style = doc.createElement('style');
  style.id = PREVIEW_BTN_STYLE_ID;
  style.textContent = `
.${PREVIEW_BTN_CLASS} {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  height: 40px;
  width: 40px;
  margin-left: 5px;
  color: #fff;
  font-size: 16px;
  border-radius: 50%;
  transition: all 0.3s;
  cursor: pointer;
  background-color: #505050;
}
.${PREVIEW_BTN_CLASS}:hover {
  box-shadow: 0 0 4px 1px rgba(0, 0, 0, 0.33);
}
.${PREVIEW_BTN_CLASS} img {
  width: 20px;
  height: 20px;
  display: block;
}
`;
  (doc.head || doc.documentElement).appendChild(style);
}

export function attachAddSectionButton(pluginUrl: string, onOpen: () => void): () => void {
  const iconSrc = `${pluginUrl}assets/images/rform.svg`;
  let disposed = false;
  let observer: MutationObserver | null = null;
  let timer: number | null = null;

  const createButton = (doc: Document): HTMLDivElement => {
    const btn = doc.createElement('div');
    btn.className = PREVIEW_BTN_CLASS;
    btn.setAttribute('role', 'button');
    btn.setAttribute('tabindex', '0');
    btn.setAttribute('title', 'RTMForm Quick-Start Templates');
    btn.setAttribute('aria-label', 'RTMForm Quick-Start Templates');
    const img = doc.createElement('img');
    img.src = iconSrc;
    img.alt = 'RTMForm';
    btn.appendChild(img);

    const handleOpen = (ev: Event) => {
      ev.preventDefault();
      ev.stopPropagation();

      const inlineSection = btn.closest('.elementor-add-section-inline');
      pendingInsertIndex = null;
      if (inlineSection) {
        const nextEl = inlineSection.nextElementSibling;
        const cid = nextEl?.getAttribute('data-model-cid');
        const closeBtn = inlineSection.querySelector('.elementor-add-section-close') as HTMLElement | null;
        closeBtn?.click();
        const models = editor().elementor?.elements?.models;
        if (cid && Array.isArray(models)) {
          const idx = models.findIndex((m) => m?.cid === cid);
          if (idx >= 0) pendingInsertIndex = idx;
        }
      }

      onOpen();
    };

    btn.addEventListener('click', handleOpen);
    btn.addEventListener('keydown', (ev: KeyboardEvent) => {
      if (ev.key === 'Enter' || ev.key === ' ') handleOpen(ev);
    });
    return btn;
  };

  const injectButtons = (doc: Document) => {
    // Do not inject if RTMKit's button is already present
    if (doc.querySelector('.rkit-add-template')) return;
    injectPreviewStyle(doc);
    doc.querySelectorAll('.elementor-add-section-inner .elementor-add-template-button').forEach((tplBtn) => {
      const parent = tplBtn.parentElement;
      if (!parent || parent.querySelector(`.${PREVIEW_BTN_CLASS}`)) return;
      tplBtn.insertAdjacentElement('afterend', createButton(doc));
    });
  };

  const setup = () => {
    if (disposed) return false;
    const contents = editor().elementor?.$previewContents;
    const doc: Document | undefined = contents && contents[0] ? contents[0] : undefined;
    if (!doc || !doc.querySelector('.elementor-add-section-inner')) return false;

    injectButtons(doc);
    if (observer) observer.disconnect();
    observer = new MutationObserver(() => injectButtons(doc));
    observer.observe(doc.body, { childList: true, subtree: true });
    return true;
  };

  if (!setup()) {
    timer = window.setInterval(() => {
      if (setup() && timer !== null) {
        window.clearInterval(timer);
        timer = null;
      }
    }, 300);
  }

  return () => {
    disposed = true;
    if (timer !== null) window.clearInterval(timer);
    if (observer) observer.disconnect();
  };
}
