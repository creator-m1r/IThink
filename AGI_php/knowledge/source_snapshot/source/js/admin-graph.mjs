// Экран графа объявленных зависимостей алгоритмов и настроек.
// Источник данных — настоящий маршрут GET /api/v1/rita/dependencies; статической демонстрации нет.
const BASE = '/api/v1/rita';
const CONTAINER_ID = 'admGraph';

const KIND_LABELS = { algorithm: 'Алгоритм', setting: 'Настройка' };
const ENVIRONMENT_LABELS = { php: 'PHP (сервер)', javascript: 'JavaScript (клиент)' };
const STATE_LABELS = {
  registered: 'зарегистрирован', draft: 'черновик', prepared: 'подготовлена', approved: 'подтверждена',
  active: 'активна', stale: 'несовместима', published: 'опубликована', rejected: 'отклонена',
};
const SOURCE_LABELS = {
  'trusted-catalog': 'доверенный каталог', rita_param: 'база знаний', admin: 'изменено администратором',
};

const container = typeof document !== 'undefined' ? document.getElementById(CONTAINER_ID) : null;

const element = (tag, text, className) => {
  const node = document.createElement(tag);
  if (text !== undefined && text !== null) node.textContent = String(text);
  if (className) node.className = className;
  return node;
};

const attr = (node, name, value) => {
  if (node && typeof node.setAttribute === 'function') node.setAttribute(name, String(value));
};

const listen = (node, type, handler) => {
  if (node && typeof node.addEventListener === 'function') node.addEventListener(type, handler);
};

const alertText = (text) => {
  const node = element('p', text, 'adm-alert');
  attr(node, 'role', 'alert');
  return node;
};

const normalize = (value) => String(value ?? '').toLocaleLowerCase('ru-RU').trim();

export const describeKind = (kind) => KIND_LABELS[kind] || String(kind || 'узел');

export const describeEnvironment = (environment) => ENVIRONMENT_LABELS[environment] || String(environment || 'среда не указана');

export const describeState = (state) => STATE_LABELS[state] || String(state || 'не указано');

export const describeSource = (source) => SOURCE_LABELS[source] || String(source || 'не указан');

const splitQuery = (query) => normalize(query).split(/\s+/).filter(Boolean);

const nodeHaystack = (node) => normalize([
  node.key, node.id, node.version, node.kind, node.environment, node.state, node.source, node.revision, node.sourceHash,
  describeKind(node.kind), describeEnvironment(node.environment), describeState(node.state), describeSource(node.source),
  node.revision === undefined || node.revision === null ? '' : 'ревизия',
].join(' '));

export const matchesNode = (node, tokens) => tokens.every((token) => nodeHaystack(node).includes(token));

/** Компоненты сильной связности отфильтрованного подграфа; цикл — компонента с достижимостью самой себя. */
export const detectCycles = (nodes, edges) => {
  const keys = (nodes || []).map((node) => node.key);
  const adjacency = new Map(keys.map((key) => [key, []]));
  for (const edge of edges || []) adjacency.get(edge.from)?.push(edge.to);
  const reach = new Map();
  for (const start of keys) {
    const seen = new Set();
    const stack = [start];
    while (stack.length) {
      const current = stack.pop();
      for (const next of adjacency.get(current) || []) {
        if (seen.has(next)) continue;
        seen.add(next);
        stack.push(next);
      }
    }
    reach.set(start, seen);
  }
  const cycles = [];
  const assigned = new Set();
  for (const key of keys) {
    if (assigned.has(key) || !reach.get(key).has(key)) continue;
    const component = [];
    for (const other of keys) {
      if (reach.get(key).has(other) && reach.get(other).has(key)) {
        component.push(other);
        assigned.add(other);
      }
    }
    cycles.push(component);
  }
  return cycles;
};

/**
 * Фильтр по среде и поиску. Поиск оставляет совпавшие узлы и их транзитивные зависимости,
 * чтобы было видно, от чего зависит найденный алгоритм. Диагностика циклов пересчитывается
 * по выбранному подграфу.
 */
export const filterGraph = (graph, { query = '', environment = '' } = {}) => {
  const nodes = Array.isArray(graph && graph.nodes) ? graph.nodes : [];
  const edges = Array.isArray(graph && graph.edges) ? graph.edges : [];
  const missing = Array.isArray(graph && graph.missingDependencies) ? graph.missingDependencies : [];
  const tokens = splitQuery(query);

  const eligible = environment
    ? nodes.filter((node) => node.kind === 'algorithm' && node.environment === environment)
    : nodes;
  const eligibleKeys = new Set(eligible.map((node) => node.key));

  let keptKeys;
  if (tokens.length) {
    const matched = eligible.filter((node) => matchesNode(node, tokens)).map((node) => node.key);
    keptKeys = new Set(matched);
    const stack = [...matched];
    while (stack.length) {
      const key = stack.pop();
      for (const edge of edges) {
        if (edge.from !== key || !eligibleKeys.has(edge.to) || keptKeys.has(edge.to)) continue;
        keptKeys.add(edge.to);
        stack.push(edge.to);
      }
    }
  } else {
    keptKeys = eligibleKeys;
  }

  const keptNodes = nodes.filter((node) => keptKeys.has(node.key));
  const keptEdges = edges.filter((edge) => keptKeys.has(edge.from) && keptKeys.has(edge.to));
  return {
    format: (graph && graph.format) || 'rita-dependency-graph/1',
    nodes: keptNodes,
    edges: keptEdges,
    missingDependencies: missing.filter((edge) => keptKeys.has(edge.from)),
    cycles: detectCycles(keptNodes, keptEdges),
  };
};

const compareComponents = (left, right) => left.nodes.map((node) => node.key).join(' ')
  .localeCompare(right.nodes.map((node) => node.key).join(' '));

/**
 * Лес для доступного дерева: циклы собраны в одну ветвь, чтобы обход не зацикливался.
 * Направление ребра — от потребителя к зависимости, поэтому корни — потребители без входящих рёбер.
 */
export const buildForest = (graph) => {
  const nodes = Array.isArray(graph && graph.nodes) ? graph.nodes : [];
  const edges = Array.isArray(graph && graph.edges) ? graph.edges : [];
  const cycles = Array.isArray(graph && graph.cycles) ? graph.cycles : detectCycles(nodes, edges);
  const byKey = new Map(nodes.map((node) => [node.key, node]));
  const componentOf = new Map();
  const components = [];

  const make = (keys, cyclic) => {
    const present = keys.filter((key) => byKey.has(key));
    if (!present.length) return null;
    const component = {
      id: (cyclic ? 'cycle:' : 'node:') + [...present].sort().join('|'),
      cyclic: Boolean(cyclic),
      keys: present,
      nodes: present.map((key) => byKey.get(key)),
      children: [],
      missing: [],
    };
    for (const key of present) componentOf.set(key, component);
    components.push(component);
    return component;
  };

  for (const cycle of cycles) make(cycle, true);
  for (const node of nodes) if (!componentOf.has(node.key)) make([node.key], false);

  for (const edge of edges) {
    const from = componentOf.get(edge.from);
    const to = componentOf.get(edge.to);
    if (!from || !to || from === to || from.children.includes(to)) continue;
    from.children.push(to);
  }
  for (const edge of Array.isArray(graph && graph.missingDependencies) ? graph.missingDependencies : []) {
    const from = componentOf.get(edge.from);
    if (from) from.missing.push(edge);
  }

  for (const component of components) component.children.sort(compareComponents);
  const hasParent = new Set(components.flatMap((component) => component.children));
  const roots = components.filter((component) => !hasParent.has(component)).sort(compareComponents);
  return { components, roots };
};

const requestJson = async (path) => {
  const response = await fetch(BASE + path, {
    credentials: 'same-origin',
    headers: { Accept: 'application/json', 'X-Requested-With': 'MIRApi' },
  });
  const body = await response.json().catch(() => null);
  if (!response.ok) {
    const error = new Error((body && (body.detail || body.message)) || `Ошибка ${response.status}`);
    error.status = response.status;
    error.body = body;
    throw error;
  }
  return body;
};

const state = { full: null, graph: null, query: '', environment: '', focus: null };

let ui = null;

const reveal = () => {
  const panel = container && typeof container.closest === 'function' ? container.closest('[data-adm-panel]') : null;
  if (panel) panel.hidden = false;
};

const showLoading = () => {
  attr(container, 'aria-busy', 'true');
  container.replaceChildren(element('p', 'Загрузка графа зависимостей…', 'adm-muted adm-graph__state'));
};

const showFatal = (error) => {
  attr(container, 'aria-busy', 'false');
  const retry = element('button', 'Повторить загрузку', 'button button--secondary button--small');
  retry.type = 'button';
  listen(retry, 'click', () => { start(); });
  const box = element('div', undefined, 'adm-graph__state');
  box.append(alertText(`Не удалось загрузить граф зависимостей: ${error.message}`), retry);
  container.replaceChildren(box);
};

const dispatchCard = async (id) => {
  if (!id || typeof document === 'undefined' || typeof document.dispatchEvent !== 'function') return false;
  const event = typeof CustomEvent === 'function'
    ? new CustomEvent('rita:open-algorithm', { detail: { id }, bubbles: true })
    : { type: 'rita:open-algorithm', detail: { id } };
  await document.dispatchEvent(event);
  return true;
};

const badge = (text, modifier) => element('span', text, `adm-graph__badge adm-graph__badge--${modifier}`);

const renderNode = (node) => {
  const item = element('li', undefined, 'adm-graph__node');
  item.dataset.key = node.key;
  item.dataset.kind = node.kind;

  const head = element('div', undefined, 'adm-graph__node-head');
  const name = element('span', node.kind === 'algorithm' ? node.id : `настройка: ${node.id}`, 'adm-graph__name');
  head.append(name, badge(describeKind(node.kind), node.kind));
  if (node.kind === 'algorithm') {
    head.append(badge(`среда: ${describeEnvironment(node.environment)}`, 'environment'));
    head.append(badge(`состояние: ${describeState(node.state)}`, 'state'));
    if (node.version) head.append(badge(`версия ${node.version}`, 'version'));
  } else {
    head.append(badge(`ревизия ${node.revision ?? 0}`, 'revision'));
  }
  item.append(head);

  const provenance = element('p', undefined, 'adm-graph__provenance');
  if (node.kind === 'algorithm') {
    provenance.append(
      element('span', `происхождение: ${describeSource(node.source)}`, 'adm-graph__source'),
      element('span', ` · файл зарегистрирован, SHA-256: ${node.sourceHash || '—'}`, 'adm-graph__hash'),
    );
  } else {
    provenance.append(
      element('span', `настройка базы знаний · источник значения: ${node.source}`, 'adm-graph__source'),
      element('span', ` · ревизия ${node.revision ?? 0}`, 'adm-graph__revision'),
    );
  }
  item.append(provenance);

  const actions = element('div', undefined, 'adm-graph__actions');
  const note = element('span', undefined, 'adm-muted adm-graph__note');
  attr(note, 'role', 'status');
  attr(note, 'aria-live', 'polite');
  const only = element('button', 'Только этот узел', 'button button--tertiary button--small');
  only.type = 'button';
  attr(only, 'aria-label', `Показать только узел ${node.id} и его зависимости`);
  listen(only, 'click', () => { openFocus(node, only, note); });
  if (node.kind === 'algorithm') {
    const open = element('button', 'Открыть карточку', 'button button--quaternary button--small');
    open.type = 'button';
    attr(open, 'aria-label', `Открыть карточку алгоритма ${node.id}`);
    listen(open, 'click', async () => {
      const opened = await dispatchCard(node.id);
      note.textContent = opened ? 'Карточка открыта в каталоге алгоритмов.' : 'Карточка недоступна.';
    });
    actions.append(open);
  }
  actions.append(only, note);
  item.append(actions);
  return item;
};

const renderMissing = (edges) => {
  const list = element('ul', undefined, 'adm-graph__missing-list');
  for (const edge of edges) {
    const item = element('li', `Отсутствующая зависимость: ${edge.to}`, 'adm-graph__missing');
    item.append(element('span', ` · объявлена: ${describeSource(edge.source)} · тип: ${edge.type}`, 'adm-muted'));
    list.append(item);
  }
  return list;
};

const renderComponent = (component) => {
  const branch = element('li', undefined, 'adm-graph__branch');
  branch.dataset.cyclic = String(component.cyclic);

  if (component.cyclic) {
    const label = component.nodes.map((node) => node.id).join(' → ');
    const cycle = element('p', `Цикл из ${component.nodes.length} узл.: ${label}`, 'adm-graph__cycle');
    attr(cycle, 'role', 'note');
    branch.append(cycle);
    const members = element('ul', undefined, 'adm-graph__cycle-nodes');
    for (const node of component.nodes) members.append(renderNode(node));
    branch.append(members);
  } else {
    branch.append(renderNode(component.nodes[0]));
  }

  if (component.missing.length) branch.append(renderMissing(component.missing));
  if (component.children.length) {
    const children = element('ul', undefined, 'adm-graph__children');
    for (const child of component.children) children.append(renderComponent(child));
    branch.append(children);
  }
  return branch;
};

const renderStatus = (view, forest) => {
  if (!ui) return;
  const total = Array.isArray(state.full && state.full.nodes) ? state.full.nodes.length : view.nodes.length;
  const filtered = state.query || state.environment;
  ui.status.textContent = filtered
    ? `Показано ${view.nodes.length} из ${total} узлов, зависимостей: ${view.edges.length}, циклов: ${forest.components.filter((item) => item.cyclic).length}.`
    : `Узлов: ${view.nodes.length}, зависимостей: ${view.edges.length}, циклов: ${forest.components.filter((item) => item.cyclic).length}, отсутствующих зависимостей: ${view.missingDependencies.length}.`;

  ui.focusBox.replaceChildren();
  if (state.focus) {
    ui.focusBox.hidden = false;
    ui.focusBox.append(
      element('p', `Отдельный узел: ${state.focus.label}. Показаны его транзитивные зависимости.`, 'adm-graph__focus-text'),
    );
    const reset = element('button', 'Показать весь граф', 'button button--secondary button--small');
    reset.type = 'button';
    listen(reset, 'click', () => {
      state.graph = state.full;
      state.focus = null;
      render();
    });
    ui.focusBox.append(reset);
  } else {
    ui.focusBox.hidden = true;
  }
};

const render = () => {
  if (!ui || !state.graph) return;
  const view = filterGraph(state.graph, state);
  const forest = buildForest(view);
  ui.tree.replaceChildren();
  if (!view.nodes.length) {
    ui.tree.append(element('li', 'Ничего не найдено по заданным условиям.', 'adm-muted adm-graph__empty'));
  } else {
    for (const root of forest.roots) ui.tree.append(renderComponent(root));
  }
  renderStatus(view, forest);
  attr(container, 'aria-busy', 'false');
};

const openFocus = async (node, button, note) => {
  button.disabled = true;
  note.textContent = 'Загрузка узла…';
  try {
    const body = await requestJson(`/dependencies?id=${encodeURIComponent(node.key)}`);
    if (!body || !Array.isArray(body.nodes)) throw new Error('Сервер не вернул узлы графа.');
    state.graph = body;
    state.focus = { key: node.key, id: node.id, label: node.id };
    render();
  } catch (error) {
    note.textContent = `Не удалось открыть узел: ${error.message}`;
  } finally {
    button.disabled = false;
  }
};

const renderLegend = () => {
  const legend = element('section', undefined, 'adm-graph__legend-box');
  const title = element('h4', 'Условные обозначения');
  legend.append(title);
  const list = element('ul', undefined, 'adm-graph__legend');
  for (const [text, modifier] of [
    ['алгоритм PHP (сервер)', 'php'],
    ['алгоритм JavaScript (клиент)', 'javascript'],
    ['настройка базы знаний', 'setting'],
    ['ребро «потребитель → зависимость», тип depends_on, источник — доверенный каталог', 'edge'],
    ['цикл взаимных зависимостей', 'cycle'],
    ['отсутствующая объявленная зависимость', 'missing'],
  ]) {
    const item = element('li');
    item.append(badge('■', modifier), element('span', text));
    list.append(item);
  }
  legend.append(list);
  legend.append(element('p', 'Происхождение указано у каждого узла: для алгоритма — доверенный каталог, состояние и SHA-256 файла; для настройки — источник значения и ревизия. Регистрация не означает публикацию или активацию версии.', 'adm-muted'));
  return legend;
};

const buildShell = () => {
  container.replaceChildren();
  ui = {};

  const form = element('form', undefined, 'adm-catalog__filters adm-graph__filters');
  attr(form, 'role', 'search');
  attr(form, 'aria-label', 'Поиск и фильтр графа зависимостей');

  const queryLabel = element('label', undefined, 'adm-catalog__query');
  queryLabel.append(element('span', 'Поиск'));
  const query = element('input');
  query.type = 'search';
  query.name = 'q';
  query.autocomplete = 'off';
  query.placeholder = 'Идентификатор, версия, состояние, отпечаток';
  attr(query, 'aria-label', 'Поиск по узлам графа');
  attr(query, 'aria-controls', 'admGraphTree');
  queryLabel.append(query);

  const environmentLabel = element('label');
  environmentLabel.append(element('span', 'Среда'));
  const environment = element('select');
  environment.name = 'environment';
  attr(environment, 'aria-label', 'Среда исполнения');
  attr(environment, 'aria-controls', 'admGraphTree');
  const allOption = element('option', 'Все среды');
  allOption.value = '';
  environment.append(allOption);
  const environments = [...new Set((state.full && state.full.nodes ? state.full.nodes : [])
    .filter((node) => node.kind === 'algorithm' && node.environment)
    .map((node) => node.environment))].sort();
  for (const name of environments) {
    const option = element('option', describeEnvironment(name));
    option.value = name;
    environment.append(option);
  }
  environmentLabel.append(environment);

  const submit = element('button', 'Показать', 'button button--secondary button--small');
  submit.type = 'submit';
  const reset = element('button', 'Сбросить', 'button button--tertiary button--small');
  reset.type = 'reset';
  form.append(queryLabel, environmentLabel, submit, reset);

  const status = element('p', undefined, 'adm-muted adm-graph__status');
  attr(status, 'role', 'status');
  attr(status, 'aria-live', 'polite');
  const focusBox = element('div', undefined, 'adm-graph__focus');
  focusBox.hidden = true;

  const tree = element('ul', undefined, 'adm-graph__tree');
  tree.id = 'admGraphTree';
  attr(tree, 'aria-label', 'Дерево зависимостей алгоритмов и настроек');

  container.append(form, status, focusBox, renderLegend(), tree);
  ui = { form, query, environment, status, focusBox, tree };

  const apply = () => {
    state.query = query.value;
    state.environment = environment.value;
    render();
  };
  listen(form, 'submit', (event) => {
    if (typeof event.preventDefault === 'function') event.preventDefault();
    apply();
  });
  listen(form, 'reset', (event) => {
    if (typeof event.preventDefault === 'function') event.preventDefault();
    query.value = '';
    environment.value = '';
    apply();
  });
  listen(form, 'keydown', (event) => {
    if (event.key !== 'Escape') return;
    if (typeof event.preventDefault === 'function') event.preventDefault();
    query.value = '';
    environment.value = '';
    apply();
    query.focus?.();
  });
  listen(query, 'input', apply);
  listen(environment, 'change', apply);
};

const start = async () => {
  if (!container) return;
  state.full = null;
  state.graph = null;
  state.query = '';
  state.environment = '';
  state.focus = null;
  showLoading();
  try {
    const body = await requestJson('/dependencies');
    if (!body || !Array.isArray(body.nodes)) throw new Error('Сервер не вернул узлы графа.');
    state.full = body;
    state.graph = body;
    reveal();
    buildShell();
    render();
  } catch (error) {
    if (error.status === 401 || error.status === 403) {
      attr(container, 'aria-busy', 'false');
      container.replaceChildren();
      return;
    }
    reveal();
    showFatal(error);
  }
};

if (container) start();
