export class FakeNode {
  constructor(tag = 'div', doc = null) {
    this.tag = String(tag).toLowerCase();
    this.tagName = this.tag.toUpperCase();
    this.doc = doc;
    this.children = [];
    this.parent = null;
    this.attributes = {};
    this.dataset = {};
    this.listeners = {};
    this.className = '';
    this.id = '';
    this.type = '';
    this.name = '';
    this.value = '';
    this.placeholder = '';
    this.autocomplete = '';
    this.min = '';
    this.max = '';
    this.step = '';
    this.tabIndex = 0;
    this.hidden = false;
    this.disabled = false;
    this.focused = false;
    this._text = '';
  }

  set textContent(value) {
    this._text = String(value);
    this.children = [];
  }

  get textContent() {
    return [this._text, ...this.children.map((child) => child.textContent)].filter((part) => part !== '').join(' ');
  }

  append(...nodes) {
    for (const node of nodes) if (node && typeof node === 'object') node.parent = this;
    this.children.push(...nodes);
  }

  prepend(...nodes) {
    for (const node of nodes) if (node && typeof node === 'object') node.parent = this;
    this.children.unshift(...nodes);
  }

  replaceChildren(...nodes) {
    for (const node of nodes) if (node && typeof node === 'object') node.parent = this;
    this.children = [...nodes];
    this._text = '';
  }

  setAttribute(name, value) {
    this.attributes[name] = String(value);
    if (name === 'id') this.id = String(value);
    if (name === 'class') this.className = String(value);
    if (name === 'hidden') this.hidden = true;
    if (name.startsWith('data-')) this.dataset[name.slice(5).replace(/-([a-z])/g, (_, letter) => letter.toUpperCase())] = String(value);
  }

  getAttribute(name) {
    return Object.prototype.hasOwnProperty.call(this.attributes, name) ? this.attributes[name] : null;
  }

  removeAttribute(name) {
    delete this.attributes[name];
    if (name === 'hidden') this.hidden = false;
  }

  addEventListener(type, handler) {
    (this.listeners[type] ||= []).push(handler);
  }

  removeEventListener(type, handler) {
    this.listeners[type] = (this.listeners[type] || []).filter((item) => item !== handler);
  }

  focus() {
    this.focused = true;
    if (this.doc) this.doc.activeElement = this;
  }

  blur() {
    this.focused = false;
  }

  scrollIntoView() {}

  closest(selector) {
    let node = this;
    while (node) {
      if (selector === '[data-adm-panel]' && node.dataset && node.dataset.admPanel) return node;
      node = node.parent;
    }
    return null;
  }

  querySelectorAll(selector) {
    const found = [];
    const tagged = selector.match(/^([a-z0-9]+)\[([^\]=]+)(?:="([^"]*)")?\]$/i);
    const matches = (node) => {
      if (tagged) {
        if (node.tag !== tagged[1].toLowerCase()) return false;
        if (tagged[3] === undefined) return Object.prototype.hasOwnProperty.call(node.attributes, tagged[2]);
        return node.attributes[tagged[2]] === tagged[3];
      }
      if (selector.startsWith('.')) return node.className.split(/\s+/).includes(selector.slice(1));
      if (selector.startsWith('#')) return node.id === selector.slice(1);
      if (selector.startsWith('[') && selector.endsWith(']')) {
        const body = selector.slice(1, -1);
        const [name, raw] = body.split('=');
        if (raw === undefined) return Object.prototype.hasOwnProperty.call(node.attributes, name);
        return node.attributes[name] === raw.replace(/^"|"$/g, '');
      }
      return node.tag === selector.toLowerCase();
    };
    const visit = (node) => {
      for (const child of node.children) {
        if (matches(child)) found.push(child);
        visit(child);
      }
    };
    visit(this);
    return found;
  }

  querySelector(selector) {
    return this.querySelectorAll(selector)[0] || null;
  }

  async dispatch(type, event = {}) {
    const detail = {
      type, target: this, currentTarget: this, key: '', defaultPrevented: false,
      preventDefault() { this.defaultPrevented = true; },
      ...event,
    };
    for (const handler of [...(this.listeners[type] || [])]) await handler(detail);
    return detail;
  }

  async click() {
    return this.dispatch('click', {});
  }
}

export const createDocument = (nodes = {}) => {
  const doc = {
    activeElement: null,
    nodes,
    listeners: {},
    getElementById(id) { return nodes[id] || null; },
    createElement(tag) { return new FakeNode(tag, doc); },
    querySelector() { return null; },
    addEventListener(type, handler) { (this.listeners[type] ||= []).push(handler); },
    removeEventListener(type, handler) {
      this.listeners[type] = (this.listeners[type] || []).filter((item) => item !== handler);
    },
    async dispatchEvent(event) {
      for (const handler of [...(this.listeners[event.type] || [])]) await handler(event);
      return true;
    },
  };
  return doc;
};

export const createPanel = (doc, { view = 'algorithms', containerId = 'admAlgorithms' } = {}) => {
  const panel = new FakeNode('section', doc);
  panel.id = `${containerId}Panel`;
  panel.dataset.admPanel = view;
  panel.hidden = true;
  const container = new FakeNode('div', doc);
  container.id = containerId;
  panel.append(container);
  return { panel, container };
};

export const walk = (node, visit) => {
  visit(node);
  for (const child of node.children) walk(child, visit);
};

export const tick = () => new Promise((resolve) => setTimeout(resolve, 0));

export const waitFor = async (check, label, { attempts = 600, delay = 5 } = {}) => {
  for (let index = 0; index < attempts; index++) {
    const value = check();
    if (value) return value;
    await new Promise((resolve) => setTimeout(resolve, delay));
  }
  throw new Error(`Не дождались: ${label}`);
};
