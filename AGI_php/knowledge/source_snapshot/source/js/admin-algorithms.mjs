const BASE = '/api/v1/rita';
const CONTAINER_ID = 'admAlgorithms';

const ENVIRONMENT_LABELS = { php: 'PHP (сервер)', javascript: 'JavaScript (клиент)' };
const STATE_LABELS = {
  registered: 'зарегистрирован', draft: 'черновик', prepared: 'подготовлена', approved: 'подтверждена',
  active: 'активна', stale: 'несовместима', published: 'опубликована', rejected: 'отклонена',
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

export const describeEnvironment = (environment) => ENVIRONMENT_LABELS[environment] || String(environment || 'не указана');

export const describeState = (state) => STATE_LABELS[state] || String(state || 'не указано');

export const describeActive = (active) => {
  if (!active) return 'нет данных об активной версии';
  if (active.error) return `активная версия: ошибка загрузки (${active.error.message})`;
  if (!active.version) return 'нет активной версии';
  const compatible = active.compatible ? 'совместима' : 'несовместима с обработчиком';
  return `активная версия: ${active.version} (поколение ${active.generation ?? 0}, ${compatible})`;
};

export const filterCatalog = (items, { query = '', environment = '' } = {}) => {
  const parts = normalize(query).split(/\s+/).filter(Boolean);
  return items.filter((item) => {
    if (environment && item.environment !== environment) return false;
    if (!parts.length) return true;
    const haystack = normalize([
      item.id, item.purpose, item.type, item.handler, item.location, item.origin, item.callSite,
      item.environment, item.state, item.version, item.inputs, item.output,
      ...(item.dependencies || []).map((dependency) => `${dependency.id} ${dependency.version}`),
    ].join(' '));
    return parts.every((part) => haystack.includes(part));
  });
};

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
  items: [], settings: [], active: new Map(), query: '', environment: '',
  selected: null, settingsError: null,
};

let ui = null;
let cardSerial = 0;

const reveal = () => {
  const panel = container && typeof container.closest === 'function' ? container.closest('[data-adm-panel]') : null;
  if (panel) panel.hidden = false;
};

const showLoading = () => {
  attr(container, 'aria-busy', 'true');
  container.replaceChildren(element('p', 'Загрузка каталога…', 'adm-muted adm-catalog__state'));
};

const showFatal = (error) => {
  attr(container, 'aria-busy', 'false');
  const retry = element('button', 'Повторить загрузку', 'button button--secondary button--small');
  retry.type = 'button';
  listen(retry, 'click', () => { start(); });
  const box = element('div', undefined, 'adm-catalog__state');
  box.append(alertText(`Не удалось загрузить каталог алгоритмов: ${error.message}`), retry);
  container.replaceChildren(box);
};

const renderStatus = (filtered) => {
  if (!state.items.length) {
    ui.status.textContent = 'Алгоритмы ещё не зарегистрированы.';
    return;
  }
  ui.status.textContent = state.query || state.environment
    ? `Показано ${filtered.length} из ${state.items.length} алгоритмов.`
    : `Зарегистрировано алгоритмов: ${state.items.length}.`;
};

const moveFocus = (event, index) => {
  if (!ui || !ui.buttons.length) return;
  if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) return;
  if (typeof event.preventDefault === 'function') event.preventDefault();
  let next = index;
  if (event.key === 'ArrowDown') next = Math.min(index + 1, ui.buttons.length - 1);
  if (event.key === 'ArrowUp') next = Math.max(index - 1, 0);
  if (event.key === 'Home') next = 0;
  if (event.key === 'End') next = ui.buttons.length - 1;
  ui.buttons[next]?.focus?.();
};

const closeCard = (restoreFocus = true) => {
  const id = state.selected;
  state.selected = null;
  cardSerial++;
  if (ui && ui.card) {
    ui.card.hidden = true;
    ui.card.replaceChildren();
  }
  if (ui) ui.buttons.forEach((button) => attr(button, 'aria-expanded', 'false'));
  if (restoreFocus && ui && id) ui.buttons.find((button) => button.dataset.id === id)?.focus?.();
};

const fact = (list, term, value) => {
  const row = element('div');
  row.append(element('dt', term), element('dd', value === undefined || value === null || value === '' ? '—' : value));
  list.append(row);
};

const renderList = () => {
  if (!ui) return;
  const filtered = filterCatalog(state.items, state);
  if (state.selected && !filtered.some((item) => item.id === state.selected)) closeCard(false);
  ui.buttons = [];
  ui.activeNodes = new Map();
  ui.list.replaceChildren();

  for (const item of filtered) {
    const activeNode = element('span', describeActive(state.active.get(item.id)), 'adm-catalog__active');
    const button = element('button', undefined, 'adm-catalog__item');
    button.type = 'button';
    button.dataset.id = item.id;
    attr(button, 'aria-controls', 'admAlgorithmCard');
    attr(button, 'aria-expanded', String(state.selected === item.id));
    button.append(
      element('span', item.id, 'adm-catalog__id'),
      element('span', describeEnvironment(item.environment), 'adm-catalog__env'),
      element('span', item.handler, 'adm-catalog__handler'),
      activeNode,
    );
    listen(button, 'click', () => { openCard(item.id); });
    listen(button, 'keydown', (event) => moveFocus(event, ui.buttons.indexOf(button)));
    const row = element('li');
    row.append(button);
    ui.list.append(row);
    ui.buttons.push(button);
    ui.activeNodes.set(item.id, activeNode);
  }

  if (!filtered.length) {
    const empty = element('li', 'Ничего не найдено по заданным условиям.', 'adm-muted');
    ui.list.append(empty);
  }
  renderStatus(filtered);
};

const renderActive = (card, active) => {
  const box = element('section', undefined, 'adm-catalog__active-box');
  box.append(element('h4', 'Активная версия'), element('p', describeActive(active)));
  if (active && active.version) {
    const facts = element('dl', undefined, 'adm-catalog__facts');
    fact(facts, 'Поколение', active.generation);
    fact(facts, 'Обработчик', `${active.handlerVersion ?? '—'} · ${active.handlerHash ?? '—'}`);
    fact(facts, 'Предыдущая версия', active.previousVersion);
    fact(facts, 'Активировал', active.actor);
    fact(facts, 'Время активации', active.activatedAt);
    box.append(facts);
  }
  card.append(box);
};

const renderVersions = (card, versionsResult) => {
  const box = element('section', undefined, 'adm-catalog__versions');
  if (versionsResult.status !== 'fulfilled') {
    box.append(element('h4', 'Версии'), alertText(`Не удалось загрузить версии: ${versionsResult.reason.message}`));
    card.append(box);
    return;
  }
  const versions = versionsResult.value;
  box.append(element('h4', `Версии (${versions.items.length})`));
  box.append(element('p', `Поколение ${versions.generation}: активная — ${versions.activeVersion || 'нет'}, предыдущая — ${versions.previousVersion || 'нет'}.`, 'adm-muted'));
  if (!versions.items.length) {
    box.append(element('p', 'Сохранённых версий пока нет.', 'adm-muted'));
  } else {
    const list = element('ol', undefined, 'adm-grants');
    for (const version of versions.items) {
      const marks = [version.active ? 'активна' : '', version.previous ? 'предыдущая' : ''].filter(Boolean).join(', ');
      list.append(element('li',
        `${version.version} · ${describeState(version.state)}${marks ? ` · ${marks}` : ''}`
        + ` · автор: ${version.author} · ${version.createdAt}`
        + ` · SHA-256: ${version.hash} · обработчик: ${version.handlerVersion || '—'}`
        + ` · прогон: ${version.runId || '—'}`));
    }
    box.append(list);
  }
  card.append(box);
};

const renderCard = (id, itemResult, versionsResult, activeResult) => {
  if (!ui) return;
  const card = ui.card;
  attr(card, 'aria-busy', 'false');
  card.replaceChildren();

  const head = element('div', undefined, 'adm-catalog__card-head');
  const close = element('button', 'Закрыть', 'button button--tertiary button--small');
  close.type = 'button';
  listen(close, 'click', () => closeCard());
  head.append(element('h3', id, 'adm-catalog__card-title'), close);
  card.append(head);

  const active = activeResult.status === 'fulfilled' ? activeResult.value : { error: activeResult.reason };
  if (itemResult.status !== 'fulfilled') {
    card.append(alertText(`Карточка недоступна: ${itemResult.reason.message}`));
    renderActive(card, active);
    renderVersions(card, versionsResult);
    return;
  }

  const item = itemResult.value;
  if (item.purpose) card.append(element('p', item.purpose));

  const facts = element('dl', undefined, 'adm-catalog__facts');
  fact(facts, 'Тип', item.type);
  fact(facts, 'Среда', describeEnvironment(item.environment));
  fact(facts, 'Состояние', describeState(item.state));
  fact(facts, 'Версия контракта', item.version);
  fact(facts, 'Входы', item.inputs);
  fact(facts, 'Результат', item.output);
  fact(facts, 'Ограничения', item.limitations);
  card.append(facts);

  const sources = element('section', undefined, 'adm-catalog__sources');
  sources.append(element('h4', 'Источники'));
  const sourceFacts = element('dl', undefined, 'adm-catalog__facts');
  fact(sourceFacts, 'Происхождение', item.origin);
  fact(sourceFacts, 'Файл', item.location);
  fact(sourceFacts, 'Обработчик', item.handler);
  if (item.callSite) fact(sourceFacts, 'Вызов', item.callSite);
  fact(sourceFacts, 'SHA-256', item.sourceHash);
  fact(sourceFacts, 'Зависимости', item.dependencies && item.dependencies.length
    ? item.dependencies.map((dependency) => `${dependency.id} (версия ${dependency.version})`).join(', ')
    : 'нет');
  sources.append(sourceFacts);
  card.append(sources);

  renderActive(card, active);
  renderVersions(card, versionsResult);
};

const openCard = async (id) => {
  if (!ui) return;
  state.selected = id;
  ui.buttons.forEach((button) => attr(button, 'aria-expanded', String(button.dataset.id === id)));
  const card = ui.card;
  card.hidden = false;
  attr(card, 'aria-busy', 'true');
  card.replaceChildren(element('p', 'Загрузка карточки…', 'adm-muted'));
  card.focus?.();
  card.scrollIntoView?.({ block: 'nearest' });

  const serial = ++cardSerial;
  const path = `/algorithms/${encodeURIComponent(id)}`;
  const [itemResult, versionsResult, activeResult] = await Promise.allSettled([
    requestJson(path), requestJson(`${path}/versions`), requestJson(`${path}/active`),
  ]);
  if (serial !== cardSerial) return;
  if (activeResult.status === 'fulfilled') {
    state.active.set(id, activeResult.value);
    const activeNode = ui.activeNodes.get(id);
    if (activeNode) activeNode.textContent = describeActive(activeResult.value);
  }
  renderCard(id, itemResult, versionsResult, activeResult);
};

const renderSetting = (setting) => {
  const form = element('form', undefined, 'adm-catalog__setting');
  form.dataset.key = setting.key;
  const label = element('label', undefined, 'adm-catalog__setting-field');
  label.append(element('span', setting.key, 'adm-catalog__setting-key'));
  const input = element('input');
  input.type = 'number';
  input.step = setting.type === 'integer' ? '1' : 'any';
  input.min = String(setting.min);
  input.max = String(setting.max);
  input.value = String(setting.value);
  attr(input, 'aria-label', `Значение настройки ${setting.key}`);
  label.append(input);

  const save = element('button', 'Сохранить', 'button button--primary button--small');
  save.type = 'submit';
  const meta = element('span', `тип: ${setting.type === 'integer' ? 'целое' : 'число'} · от ${setting.min} до ${setting.max}`
    + ` · источник: ${setting.source} · ревизия: ${setting.revision}`, 'adm-muted adm-catalog__setting-meta');
  const description = element('span', setting.description || '', 'adm-muted adm-catalog__setting-desc');
  const rowStatus = element('span', undefined, 'adm-catalog__setting-status');
  attr(rowStatus, 'role', 'status');
  attr(rowStatus, 'aria-live', 'polite');
  form.append(label, save, meta, description, rowStatus);

  listen(form, 'submit', async (event) => {
    if (typeof event.preventDefault === 'function') event.preventDefault();
    const value = Number(input.value);
    if (String(input.value).trim() === '' || !Number.isFinite(value)) {
      rowStatus.textContent = 'Введите число.';
      return;
    }
    save.disabled = true;
    rowStatus.textContent = 'Сохранение…';
    try {
      const target = state.settings.find((item) => item.key === setting.key) || setting;
      const updated = await requestJson('/settings', {
        method: 'PUT', body: JSON.stringify({ key: setting.key, value, revision: target.revision }),
      });
      const index = state.settings.findIndex((item) => item.key === setting.key);
      if (index >= 0) state.settings[index] = updated;
      input.value = String(updated.value);
      meta.textContent = `тип: ${updated.type === 'integer' ? 'целое' : 'число'} · от ${updated.min} до ${updated.max}`
        + ` · источник: ${updated.source} · ревизия: ${updated.revision}`;
      rowStatus.textContent = `Сохранено: ${updated.key} = ${updated.value} (ревизия ${updated.revision}).`;
    } catch (error) {
      if (error.status === 409) {
        rowStatus.textContent = 'Ревизия изменилась. Список настроек обновлён — повторите сохранение.';
        await loadSettings();
      } else {
        rowStatus.textContent = `Не сохранено: ${error.message}`;
      }
    } finally {
      save.disabled = false;
    }
  });
  return form;
};

const renderSettingsList = () => {
  if (!ui) return;
  ui.settingsList.replaceChildren();
  if (state.settingsError) {
    const retry = element('button', 'Повторить', 'button button--secondary button--small');
    retry.type = 'button';
    listen(retry, 'click', () => { loadSettings(); });
    ui.settingsList.append(alertText(`Настройки недоступны: ${state.settingsError.message}`), retry);
    ui.settingsNotice.textContent = '';
    return;
  }
  ui.settingsNotice.textContent = `Доступно настроек: ${state.settings.length}.`;
  if (!state.settings.length) {
    ui.settingsList.append(element('p', 'Зарегистрированных настроек нет.', 'adm-muted'));
    return;
  }
  for (const setting of state.settings) ui.settingsList.append(renderSetting(setting));
};

const loadSettings = async () => {
  try {
    const body = await requestJson('/settings');
    state.settings = Array.isArray(body && body.items) ? body.items : [];
    state.settingsError = null;
  } catch (error) {
    state.settings = [];
    state.settingsError = error;
  }
  renderSettingsList();
};

const buildShell = () => {
  container.replaceChildren();
  ui = {};

  const form = element('form', undefined, 'adm-catalog__filters');
  attr(form, 'role', 'search');
  attr(form, 'aria-label', 'Поиск и фильтр алгоритмов');

  const queryLabel = element('label', undefined, 'adm-catalog__query');
  queryLabel.append(element('span', 'Поиск'));
  const query = element('input');
  query.type = 'search';
  query.name = 'q';
  query.autocomplete = 'off';
  query.placeholder = 'Название, обработчик, файл, назначение';
  attr(query, 'aria-label', 'Поиск по каталогу алгоритмов');
  attr(query, 'aria-controls', 'admAlgorithmList');
  queryLabel.append(query);

  const environmentLabel = element('label');
  environmentLabel.append(element('span', 'Среда'));
  const environment = element('select');
  environment.name = 'environment';
  attr(environment, 'aria-label', 'Среда исполнения');
  attr(environment, 'aria-controls', 'admAlgorithmList');
  const allOption = element('option', 'Все среды');
  allOption.value = '';
  environment.append(allOption);
  for (const name of [...new Set(state.items.map((item) => item.environment).filter(Boolean))].sort()) {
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

  const status = element('p', undefined, 'adm-muted adm-catalog__status');
  attr(status, 'role', 'status');
  attr(status, 'aria-live', 'polite');

  const layout = element('div', undefined, 'adm-catalog__layout');
  const list = element('ul', undefined, 'adm-catalog__list');
  list.id = 'admAlgorithmList';
  attr(list, 'aria-label', 'Зарегистрированные алгоритмы');
  const card = element('article', undefined, 'adm-catalog__card');
  card.id = 'admAlgorithmCard';
  card.tabIndex = -1;
  card.hidden = true;
  attr(card, 'aria-label', 'Карточка алгоритма');
  layout.append(list, card);

  const settingsSection = element('section', undefined, 'adm-catalog__settings');
  attr(settingsSection, 'aria-labelledby', 'admAlgorithmSettingsTitle');
  const settingsTitle = element('h3', 'Настройки разбора и обучения');
  settingsTitle.id = 'admAlgorithmSettingsTitle';
  settingsSection.append(
    settingsTitle,
    element('p', 'Значения хранятся в базе знаний. Сохранение меняет ревизию и не активирует версии алгоритмов.', 'adm-muted'),
  );
  const settingsNotice = element('p', undefined, 'adm-muted');
  attr(settingsNotice, 'role', 'status');
  attr(settingsNotice, 'aria-live', 'polite');
  const settingsList = element('div', undefined, 'adm-catalog__setting-list');
  settingsSection.append(settingsNotice, settingsList);

  container.append(form, status, layout, settingsSection);
  ui = { form, query, environment, status, list, card, buttons: [], activeNodes: new Map(), settingsNotice, settingsList };

  listen(form, 'submit', (event) => {
    if (typeof event.preventDefault === 'function') event.preventDefault();
    state.query = query.value;
    state.environment = environment.value;
    renderList();
  });
  listen(form, 'reset', (event) => {
    if (typeof event.preventDefault === 'function') event.preventDefault();
    query.value = '';
    environment.value = '';
    state.query = '';
    state.environment = '';
    renderList();
  });
  listen(form, 'keydown', (event) => {
    if (event.key !== 'Escape') return;
    if (typeof event.preventDefault === 'function') event.preventDefault();
    query.value = '';
    environment.value = '';
    state.query = '';
    state.environment = '';
    renderList();
    query.focus?.();
  });
  listen(query, 'input', () => { state.query = query.value; renderList(); });
  listen(environment, 'change', () => { state.environment = environment.value; renderList(); });
};

const start = async () => {
  if (!container) return;
  cardSerial++;
  state.items = [];
  state.settings = [];
  state.active = new Map();
  state.query = '';
  state.environment = '';
  state.selected = null;
  state.settingsError = null;
  showLoading();

  try {
    const [catalog, settingsBody] = await Promise.all([
      requestJson('/algorithms'),
      requestJson('/settings').then((body) => ({ body })).catch((error) => ({ error })),
    ]);
    if (!catalog || !Array.isArray(catalog.items)) throw new Error('Сервер не вернул список алгоритмов.');
    state.items = catalog.items;
    if (settingsBody.error) {
      state.settings = [];
      state.settingsError = settingsBody.error;
    } else {
      state.settings = Array.isArray(settingsBody.body && settingsBody.body.items) ? settingsBody.body.items : [];
    }

    await Promise.all(state.items.map(async (item) => {
      try {
        state.active.set(item.id, await requestJson(`/algorithms/${encodeURIComponent(item.id)}/active`));
      } catch (error) {
        state.active.set(item.id, { error });
      }
    }));

    reveal();
    buildShell();
    renderList();
    renderSettingsList();
    attr(container, 'aria-busy', 'false');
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

// Переход из графа зависимостей: открываем настоящую карточку этого же экрана.
if (typeof document !== 'undefined' && typeof document.addEventListener === 'function') {
  document.addEventListener('rita:open-algorithm', (event) => {
    const id = event && event.detail ? event.detail.id : null;
    if (!id || !ui) return undefined;
    return openCard(String(id));
  });
}

if (container) start();
