// Экран публикации и отката: состояние подготовки и активации, хеши, выбранный доверенный обработчик,
// версии и журнал. Публикация фиксирует неизменяемый артефакт, но не включает версию; откат возвращает
// предыдущую активную версию после повторной серверной проверки. Предметные решения остаются на сервере.
const BASE = '/api/v1/rita';
const CONTAINER_ID = 'admAlgorithmPublication';

const STATE_LABELS = {
  draft: 'черновик', prepared: 'подготовлена', approved: 'подтверждена', published: 'опубликована',
  active: 'активна', stale: 'несовместима', rejected: 'отклонена',
};
const ACTION_LABELS = { prepare: 'подготовка', approve: 'подтверждение', publish: 'публикация', activate: 'активация', rollback: 'откат' };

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

const mark = (node, role) => {
  attr(node, 'data-role', role);
  return node;
};

const alertText = (text) => {
  const node = element('p', text, 'adm-alert');
  attr(node, 'role', 'alert');
  return node;
};

const statusText = (text) => {
  const node = element('p', text, 'adm-muted');
  attr(node, 'role', 'status');
  attr(node, 'aria-live', 'polite');
  return node;
};

const label = (state) => STATE_LABELS[state] || String(state || 'не указано');
const dash = (value) => (value === null || value === undefined || value === '' ? '—' : String(value));

const requestJson = async (path, options = {}) => {
  const response = await fetch(BASE + path, {
    credentials: 'same-origin',
    ...options,
    headers: {
      Accept: 'application/json',
      'X-Requested-With': 'MIRApi',
      ...(options.body ? { 'Content-Type': 'application/json' } : {}),
      ...(options.headers || {}),
    },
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

const state = {
  items: [], selected: null, versions: null, history: null, active: null,
  error: null, notice: null, actionError: null,
};

const panel = () => (container && typeof container.closest === 'function' ? container.closest('[data-adm-panel]') : null);

const reveal = () => {
  const host = panel();
  if (host) host.hidden = false;
};

const hideForbidden = () => {
  const host = panel();
  if (host) host.hidden = true;
  if (container) container.replaceChildren();
};

const handleAuth = (error) => {
  if (error && (error.status === 401 || error.status === 403)) {
    hideForbidden();
    return true;
  }
  return false;
};

const phpItems = () => state.items.filter((item) => item.environment === 'php');

const selectedItem = () => state.items.find((item) => item.id === state.selected) || null;

const facts = (entries) => {
  const list = element('dl', undefined, 'adm-pub__facts');
  for (const [term, value] of entries) {
    const row = element('div');
    row.append(element('dt', term), element('dd', dash(value)));
    list.append(row);
  }
  return list;
};

const countStates = (versions) => {
  const counts = { prepared: 0, approved: 0, published: 0, active: 0 };
  for (const version of versions && Array.isArray(versions.items) ? versions.items : []) {
    if (Object.prototype.hasOwnProperty.call(counts, version.state)) counts[version.state] += 1;
  }
  return counts;
};

const renderHandler = (item) => {
  const section = mark(element('section', undefined, 'adm-pub__section'), 'handler');
  section.append(element('h3', 'Выбранный обработчик'));
  section.append(facts([
    ['Идентификатор', item.id],
    ['Тип', item.type],
    ['Назначение', item.purpose],
    ['Обработчик', item.handler],
    ['Файл', item.location],
    ['Среда', item.environment === 'php' ? 'сервер PHP' : item.environment],
    ['Версия обработчика', item.version],
    ['SHA-256 обработчика', item.sourceHash],
    ['Входы', item.inputs],
    ['Выход', item.output],
    ['Ограничения', item.limitations],
    ['Зависимости', (item.dependencies || []).map((dep) => `${dep.id}@${dep.version}`).join(', ') || 'нет'],
  ]));
  return section;
};

const renderSummary = (versions, active) => {
  const counts = countStates(versions);
  const section = mark(element('section', undefined, 'adm-pub__section'), 'summary');
  section.append(element('h3', 'Состояние подготовки и активации'));
  section.append(facts([
    ['Активная версия', active && active.version ? active.version : 'нет'],
    ['Поколение', active ? active.generation : 0],
    ['Предыдущая активная версия', active && active.previousVersion ? active.previousVersion : 'нет'],
    ['Совместимость активной версии', active && active.version ? (active.active ? 'совместима с текущим обработчиком' : 'несовместима с текущим обработчиком') : 'активной версии нет'],
    ['Активный хеш', active && active.hash ? active.hash : null],
    ['Подготовлено версий', counts.prepared],
    ['Подтверждено версий', counts.approved],
    ['Опубликовано версий', counts.published],
    ['Активных версий', counts.active],
  ]));
  const note = statusText('Подготовка и подтверждение не публикуют версию. Публикация фиксирует неизменяемый артефакт, '
    + 'но сервер не начинает её исполнять; исполнение меняет только отдельная активация.');
  section.append(note);
  return section;
};

const renderVersions = (versions) => {
  const section = mark(element('section', undefined, 'adm-pub__section'), 'versions');
  section.append(element('h3', `Версии (${versions && Array.isArray(versions.items) ? versions.items.length : 0})`));
  if (!versions || !Array.isArray(versions.items) || !versions.items.length) {
    section.append(statusText('Сохранённых версий пока нет.'));
    return section;
  }
  const list = element('ol', undefined, 'adm-pub__versions');
  for (const version of versions.items) {
    const marks = [version.active ? 'активна' : '', version.previous ? 'предыдущая' : ''].filter(Boolean).join(', ');
    const row = element('li');
    row.append(element('p',
      `${version.version} · ${label(version.state)}${marks ? ` · ${marks}` : ''} · SHA-256: ${dash(version.hash)}`
      + ` · обработчик: ${dash(version.handlerVersion)} · SHA-256 обработчика: ${dash(version.handlerHash)}`
      + ` · прогон: ${dash(version.runId)} · автор: ${dash(version.author)} · ${dash(version.createdAt)}`));
    if (version.state === 'approved') {
      const button = mark(element('button', 'Опубликовать', 'button button--primary button--small'), 'publish');
      attr(button, 'data-version', version.version);
      button.type = 'button';
      listen(button, 'click', () => publishVersion(version));
      row.append(button, statusText('Версия подтверждена, но ещё не опубликована.'));
    } else if (version.state === 'published') {
      row.append(statusText('Опубликована, но не активирована: сервер её пока не исполняет.'));
    } else if (version.state === 'active') {
      row.append(statusText('Активна: сервер исполняет именно эту версию.'));
    }
    list.append(row);
  }
  section.append(list);
  return section;
};

const renderRollback = (versions) => {
  const section = mark(element('section', undefined, 'adm-pub__section'), 'rollback-section');
  section.append(element('h3', 'Откат'));
  const previous = versions ? versions.previousVersion : null;
  const target = versions && Array.isArray(versions.items)
    ? versions.items.find((version) => version.version === previous) : null;
  const button = mark(element('button', 'Откатить к предыдущей активной версии', 'button button--tertiary button--small'), 'rollback');
  button.type = 'button';
  button.disabled = !previous;
  listen(button, 'click', () => rollback(previous, target));
  section.append(button);
  section.append(statusText(previous
    ? `Предыдущая активная версия: ${previous}. Откат заново проверит манифест, черновик, прогон и доверенный обработчик.`
    : 'Предыдущей активной версии нет — откатывать некуда.'));
  return section;
};

const renderHistory = (history) => {
  const section = mark(element('section', undefined, 'adm-pub__section'), 'history');
  section.append(element('h3', `Журнал действий (${history && history.total !== undefined ? history.total : 0})`));
  if (!history || !Array.isArray(history.items) || !history.items.length) {
    section.append(statusText('Записей в журнале пока нет.'));
    return section;
  }
  const list = element('ol', undefined, 'adm-pub__journal');
  for (const event of history.items) {
    const detail = event.detail || {};
    const from = detail.fromVersion ? ` с ${detail.fromVersion}` : '';
    const to = detail.toVersion ? ` на ${detail.toVersion}` : '';
    const generation = detail.generation !== undefined ? `, поколение ${detail.generation}` : '';
    list.append(element('li',
      `${dash(event.occurredAt)} · ${ACTION_LABELS[event.action] || event.action} · ${dash(event.version)}`
      + ` · ${dash(event.actor)}${from}${to}${generation}`));
  }
  section.append(list);
  return section;
};

const render = () => {
  if (!container) return;
  const item = selectedItem();
  const children = [];
  children.push(element('h3', 'Публикация версии'));
  children.push(element('p', 'Публикация доступна только для подтверждённой версии. Она записывает неизменяемый '
    + 'артефакт с хешем и происхождением, но не включает версию: сервер начинает исполнять её только после '
    + 'отдельной активации. Откат возвращает предыдущую активную версию.', 'adm-muted'));

  if (state.notice) children.push(statusText(state.notice));
  if (state.actionError) children.push(alertText(state.actionError));

  const selector = element('label', 'Алгоритм', 'adm-pub__select');
  const select = mark(element('select'), 'algorithm');
  for (const entry of phpItems()) {
    const option = element('option', `${entry.id} — ${entry.purpose || entry.type}`);
    option.value = entry.id;
    select.append(option);
  }
  select.value = state.selected || '';
  listen(select, 'change', () => {
    state.selected = select.value;
    state.versions = null;
    state.history = null;
    state.active = null;
    state.error = null;
    state.notice = null;
    state.actionError = null;
    loadAlgorithm();
  });
  selector.append(select);
  children.push(selector);

  if (!item) {
    children.push(statusText('Серверных PHP-алгоритмов в доверенном каталоге нет.'));
    container.replaceChildren(...children);
    return;
  }

  children.push(renderHandler(item));

  if (state.error) {
    children.push(alertText(`Не удалось прочитать реестр версий: ${state.error.message}`));
  } else {
    children.push(renderSummary(state.versions, state.active));
    children.push(renderVersions(state.versions));
    children.push(renderRollback(state.versions));
    children.push(renderHistory(state.history));
  }

  const refresh = mark(element('button', 'Обновить состояние', 'button button--tertiary button--small'), 'refresh');
  refresh.type = 'button';
  listen(refresh, 'click', () => loadAlgorithm());
  children.push(refresh);

  container.replaceChildren(...children);
};

const publishVersion = async (version) => {
  if (!state.selected) return;
  state.actionError = null;
  state.notice = null;
  try {
    const result = await requestJson(`/algorithms/${encodeURIComponent(state.selected)}/variants/${encodeURIComponent(version.version)}/publish`, {
      method: 'POST', body: JSON.stringify({ hash: version.hash }),
    });
    state.notice = result.active
      ? `Версия ${result.version} уже активна; публикация не меняет исполнение.`
      : `Версия опубликована: ${result.version}, SHA-256 ${result.hash}. Сервер пока исполняет прежнюю активную версию.`;
  } catch (error) {
    if (handleAuth(error)) return;
    state.actionError = `Публикация не выполнена: ${error.message}`;
  }
  await loadAlgorithm();
};

const rollback = async (previous, target) => {
  if (!state.selected) return;
  if (!previous) {
    state.actionError = 'Откат не выполнен: предыдущей активной версии нет.';
    render();
    return;
  }
  if (!target) {
    state.actionError = 'Откат не выполнен: предыдущая версия не найдена в списке версий.';
    render();
    return;
  }
  state.actionError = null;
  state.notice = null;
  try {
    const result = await requestJson(`/algorithms/${encodeURIComponent(state.selected)}/rollback`, {
      method: 'POST', body: JSON.stringify({ hash: target.hash }),
    });
    state.notice = `Откат выполнен: ${result.version}, поколение ${result.generation}, прежняя версия ${result.previousVersion}.`;
  } catch (error) {
    if (handleAuth(error)) return;
    state.actionError = `Откат не выполнен: ${error.message}`;
  }
  await loadAlgorithm();
};

const loadAlgorithm = async () => {
  if (!container || !state.selected) return;
  const query = encodeURIComponent(state.selected);
  attr(container, 'aria-busy', 'true');
  try {
    const [versions, history, active] = await Promise.all([
      requestJson(`/algorithms/${query}/versions`),
      requestJson(`/algorithms/${query}/history?limit=50`),
      requestJson(`/algorithms/${query}/active`),
    ]);
    state.versions = versions;
    state.history = history;
    state.active = active;
    state.error = null;
  } catch (error) {
    if (handleAuth(error)) return;
    state.error = error;
  }
  attr(container, 'aria-busy', 'false');
  render();
};

const start = async () => {
  if (!container) return;
  state.items = [];
  state.notice = null;
  state.actionError = null;
  state.error = null;
  attr(container, 'aria-busy', 'true');
  container.replaceChildren(statusText('Загрузка серверного каталога…'));
  try {
    const catalog = await requestJson('/algorithms');
    if (!catalog || !Array.isArray(catalog.items)) throw new Error('Сервер не вернул список алгоритмов.');
    state.items = catalog.items;
    reveal();
    const available = phpItems();
    if (!available.length) {
      state.selected = null;
      attr(container, 'aria-busy', 'false');
      render();
      return;
    }
    if (!state.selected || !available.some((item) => item.id === state.selected)) state.selected = available[0].id;
    await loadAlgorithm();
  } catch (error) {
    if (handleAuth(error)) return;
    reveal();
    attr(container, 'aria-busy', 'false');
    const retry = element('button', 'Повторить загрузку', 'button button--secondary button--small');
    retry.type = 'button';
    listen(retry, 'click', () => { start(); });
    container.replaceChildren(alertText(`Не удалось загрузить каталог алгоритмов: ${error.message}`), retry);
  }
};

if (container) start();
