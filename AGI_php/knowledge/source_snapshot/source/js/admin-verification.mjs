const BASE = '/api/v1/rita';
const CONTAINER_ID = 'admAlgorithmVerification';

const STATE_LABELS = {
  draft: 'черновик', prepared: 'подготовлена', approved: 'подтверждена', active: 'активна',
  stale: 'несовместима', published: 'опубликована', rejected: 'отклонена',
};
const ACTION_LABELS = { prepare: 'подготовка', approve: 'подтверждение', activate: 'активация', rollback: 'откат' };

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

const describeState = (state) => STATE_LABELS[state] || String(state || 'не указано');
const number = (value) => (value === null || value === undefined ? '—' : String(value));
const pairs = (values) => (values && typeof values === 'object'
  ? Object.entries(values).map(([key, value]) => `${key}=${number(value)}`).join(', ')
  : '—');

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
  items: [], selected: null, exampleCount: 1,
  draft: null, validation: null, run: null, prepared: null, approved: null, activated: null,
  versions: null, history: null, active: null, historyError: null,
  conflict: null,
  messages: { candidate: null, validation: null, examples: null, confirmation: null },
};

let ui = null;

const reveal = () => {
  const panel = container && typeof container.closest === 'function' ? container.closest('[data-adm-panel]') : null;
  if (panel) panel.hidden = false;
};

const hideForbidden = () => {
  const panel = container && typeof container.closest === 'function' ? container.closest('[data-adm-panel]') : null;
  if (panel) panel.hidden = true;
  if (container) container.replaceChildren();
};

const handleAuth = (error) => {
  if (error && (error.status === 401 || error.status === 403)) {
    hideForbidden();
    return true;
  }
  return false;
};

const setMessage = (key, tone, text) => {
  state.messages[key] = tone === null && text === null ? null : { tone, text };
};

const renderMessage = (host, message) => {
  if (!host) return;
  host.replaceChildren();
  if (!message) return;
  host.append(message.tone === 'error' ? alertText(message.text) : statusText(message.text));
};

const phpItems = () => state.items.filter((item) => item.environment === 'php');

const selectedItem = () => state.items.find((item) => item.id === state.selected) || null;

const resetWork = () => {
  state.draft = null;
  state.validation = null;
  state.run = null;
  state.prepared = null;
  state.approved = null;
  state.activated = null;
  state.conflict = null;
  state.exampleCount = 1;
  state.messages = { candidate: null, validation: null, examples: null, confirmation: null };
};

const parseDependencies = (text) => {
  const dependencies = [];
  for (const raw of String(text || '').split(/\r?\n/)) {
    const line = raw.trim();
    if (!line) continue;
    const at = line.lastIndexOf('@');
    if (at <= 0 || at === line.length - 1) throw new Error(`Зависимость «${line}» — нужен формат id@версия.`);
    dependencies.push({ id: line.slice(0, at).trim(), version: line.slice(at + 1).trim() });
  }
  return dependencies;
};

const parseJson = (text, label) => {
  try {
    return JSON.parse(String(text || ''));
  } catch (error) {
    throw new Error(`${label}: некорректный JSON (${error.message}).`);
  }
};

const collectCandidate = (item) => {
  const version = (ui.version.value || '').trim();
  const description = (ui.description.value || '').trim();
  const dependencies = parseDependencies(ui.dependencies.value);
  if (!version) throw new Error('Укажите версию кандидата.');
  if (!description) throw new Error('Укажите назначение версии.');
  let inputs;
  let config;
  if (item.type === 'expression') {
    inputs = (ui.inputs.value || '').split(',').map((name) => name.trim()).filter(Boolean);
    const expressions = {};
    for (const raw of String(ui.expressions.value || '').split(/\r?\n/)) {
      const line = raw.trim();
      if (!line) continue;
      const at = line.indexOf('=');
      if (at <= 0) throw new Error(`Формула «${line}» — нужен формат имя = выражение.`);
      const name = line.slice(0, at).trim();
      if (!name) throw new Error(`Формула «${line}» — пустое имя.`);
      if (Object.prototype.hasOwnProperty.call(expressions, name)) throw new Error(`Формула «${name}» указана дважды.`);
      expressions[name] = line.slice(at + 1).trim();
    }
    if (!Object.keys(expressions).length) throw new Error('Добавьте хотя бы одну формулу.');
    config = { expressions };
  } else {
    inputs = parseJson(ui.inputsJson.value, 'Входы');
    config = parseJson(ui.configJson.value, 'Конфигурация');
    if (!Array.isArray(inputs)) throw new Error('Входы: ожидается JSON-массив имён.');
    if (!config || typeof config !== 'object' || Array.isArray(config)) throw new Error('Конфигурация: ожидается JSON-объект.');
  }
  return {
    type: item.type, version, sourceVersion: item.version, description,
    inputs, config, dependencies, algorithmId: item.id,
  };
};

const renderCandidateForm = () => {
  if (!ui) return;
  const item = selectedItem();
  ui.candidateBody.replaceChildren();
  ui.version = null;
  if (!item) {
    ui.candidateBody.append(element('p', 'Нет серверных PHP-алгоритмов для создания кандидата.', 'adm-muted'));
    return;
  }

  const facts = element('dl', undefined, 'adm-verify__facts');
  const fact = (term, value) => {
    const row = element('div');
    row.append(element('dt', term), element('dd', value === undefined || value === null || value === '' ? '—' : value));
    facts.append(row);
  };
  fact('Алгоритм', item.id);
  fact('Тип', item.type);
  fact('Исходная версия', item.version);
  fact('Обработчик', item.handler);
  fact('Источник', item.location);

  const form = mark(element('form', undefined, 'adm-verify__form'), 'candidate-form');
  attr(form, 'aria-label', 'Создание кандидата');
  const addField = (labelText, control) => {
    const label = element('label', undefined, 'adm-verify__field');
    label.append(element('span', labelText), control);
    form.append(label);
    return control;
  };

  ui.version = mark(element('input'), 'version');
  ui.version.name = 'version';
  ui.version.type = 'text';
  ui.version.autocomplete = 'off';
  ui.version.placeholder = 'candidate-1';
  attr(ui.version, 'data-field', 'version');
  addField('Версия кандидата', ui.version);

  ui.description = mark(element('textarea'), 'description');
  ui.description.name = 'description';
  ui.description.rows = 2;
  attr(ui.description, 'data-field', 'description');
  addField('Назначение версии', ui.description);

  if (item.type === 'expression') {
    ui.inputs = mark(element('input'), 'inputs');
    ui.inputs.name = 'inputs';
    ui.inputs.type = 'text';
    ui.inputs.autocomplete = 'off';
    ui.inputs.value = 'x';
    ui.inputs.placeholder = 'x, y';
    attr(ui.inputs, 'data-field', 'inputs');
    addField('Входные переменные через запятую', ui.inputs);

    ui.expressions = mark(element('textarea'), 'expressions');
    ui.expressions.name = 'expressions';
    ui.expressions.rows = 4;
    ui.expressions.value = 'a = x*2\nb = a+1';
    ui.expressions.placeholder = 'a = x*2';
    attr(ui.expressions, 'data-field', 'expressions');
    addField('Формулы, по одной в строке: имя = выражение', ui.expressions);

    ui.inputsJson = null;
    ui.configJson = null;
  } else {
    ui.inputsJson = mark(element('textarea'), 'inputs-json');
    ui.inputsJson.name = 'inputs';
    ui.inputsJson.rows = 3;
    ui.inputsJson.value = '[]';
    attr(ui.inputsJson, 'data-field', 'inputs-json');
    addField('Входы, JSON-массив имён', ui.inputsJson);

    ui.configJson = mark(element('textarea'), 'config-json');
    ui.configJson.name = 'config';
    ui.configJson.rows = 3;
    ui.configJson.value = '{}';
    attr(ui.configJson, 'data-field', 'config-json');
    addField('Конфигурация, JSON-объект', ui.configJson);

    ui.inputs = null;
    ui.expressions = null;
  }

  ui.dependencies = mark(element('textarea'), 'dependencies');
  ui.dependencies.name = 'dependencies';
  ui.dependencies.rows = 2;
  ui.dependencies.value = (item.dependencies || []).map((dependency) => `${dependency.id}@${dependency.version}`).join('\n');
  ui.dependencies.placeholder = 'rita.expression.evaluate@1';
  attr(ui.dependencies, 'data-field', 'dependencies');
  addField('Обязательные зависимости, по одной в строке: id@версия', ui.dependencies);

  const submit = mark(element('button', 'Создать кандидата', 'button button--primary button--small'), 'create-candidate');
  submit.type = 'submit';
  form.append(submit);

  const status = mark(element('p', undefined, 'adm-verify__status'), 'candidate-status');
  attr(status, 'role', 'status');
  attr(status, 'aria-live', 'polite');
  form.append(status);

  const note = item.type === 'expression'
    ? 'Черновик сохраняется без исполнения кода. Схема проверяется тем же серверным разбором выражений.'
    : 'Схема проверки для этого типа в доверенном каталоге не определена: черновик сохранится, но проверка примеров и подтверждение отклонят его.';
  form.append(element('p', note, 'adm-muted'));

  listen(form, 'submit', async (event) => {
    if (typeof event.preventDefault === 'function') event.preventDefault();
    await createCandidate(item, submit, status);
  });

  ui.candidateBody.append(facts, form);
};

const createCandidate = async (item, submit, status) => {
  let candidate;
  try { candidate = collectCandidate(item); }
  catch (error) { status.replaceChildren(alertText(error.message)); return; }
  const body = {
    type: candidate.type, version: candidate.version, sourceVersion: candidate.sourceVersion,
    description: candidate.description, inputs: candidate.inputs, config: candidate.config,
    dependencies: candidate.dependencies,
  };
  submit.disabled = true;
  state.conflict = null;
  setMessage('candidate', null, null);
  status.replaceChildren(statusText('Сохранение черновика…'));
  try {
    const draft = await requestJson(`/algorithms/${encodeURIComponent(item.id)}/variants`, {
      method: 'POST', body: JSON.stringify(body),
    });
    state.draft = draft;
    state.validation = null;
    state.run = null;
    state.prepared = null;
    state.approved = null;
    state.activated = null;
    state.exampleCount = 1;
    setMessage('candidate', null, `Кандидат создан: ${draft.version}. Статус — черновик (${draft.hash.slice(0, 12)}…).`);
    status.replaceChildren(statusText(state.messages.candidate.text));
    renderDiagnostics();
    renderExamples();
    renderConfirmation();
    renderConflicts();
    await validateDraft();
  } catch (error) {
    if (handleAuth(error)) return;
    if (error.status === 409) {
      state.conflict = { action: 'create', message: error.message, version: candidate.version };
      setMessage('candidate', 'error', `Конфликт версий: ${error.message}`);
      status.replaceChildren(alertText(`Конфликт версий: ${error.message}`));
      renderConflicts();
      await loadHistory();
    } else {
      setMessage('candidate', 'error', `Черновик не создан: ${error.message}`);
      status.replaceChildren(alertText(`Черновик не создан: ${error.message}`));
    }
  } finally {
    submit.disabled = false;
  }
};

const validateDraft = async () => {
  if (!state.draft || !ui) return;
  const item = selectedItem();
  if (!item) return;
  setMessage('validation', null, 'Проверка схемы…');
  renderDiagnostics();
  try {
    const result = await requestJson(`/algorithms/${encodeURIComponent(item.id)}/variants/${encodeURIComponent(state.draft.version)}/validate`, {
      method: 'POST', body: JSON.stringify({ hash: state.draft.hash }),
    });
    state.validation = result;
    setMessage('validation', null, null);
  } catch (error) {
    if (handleAuth(error)) return;
    if (error.status === 409) {
      state.conflict = { action: 'validate', message: error.message, version: state.draft.version };
      setMessage('validation', 'error', `Конфликт версий: ${error.message}`);
      renderConflicts();
      await loadHistory();
    } else {
      setMessage('validation', 'error', `Проверка схемы не выполнена: ${error.message}`);
    }
  }
  renderDiagnostics();
  renderConflicts();
};

const renderDiagnostics = () => {
  if (!ui) return;
  if (!state.draft) {
    ui.diagnostics.hidden = true;
    ui.diagnosticsBody.replaceChildren();
    return;
  }
  ui.diagnostics.hidden = false;
  ui.diagnosticsBody.replaceChildren();
  const draft = state.draft;
  const facts = element('dl', undefined, 'adm-verify__facts');
  const fact = (term, value) => {
    const row = element('div');
    row.append(element('dt', term), element('dd', value === undefined || value === null || value === '' ? '—' : value));
    facts.append(row);
  };
  fact('Версия', draft.version);
  fact('SHA-256 черновика', draft.hash);
  fact('Исходная версия', draft.sourceVersion);
  fact('Входы', Array.isArray(draft.inputs) ? draft.inputs.join(', ') || 'нет' : '—');
  fact('Выходы', draft.config && draft.config.expressions ? Object.keys(draft.config.expressions).join(', ') : '—');
  ui.diagnosticsBody.append(facts);

  if (state.messages.validation) renderMessage(ui.diagnosticsBody, state.messages.validation);
  if (state.validation) {
    const errors = Array.isArray(state.validation.errors) ? state.validation.errors : [];
    if (state.validation.valid) {
      ui.diagnosticsBody.append(statusText('Проверка схемы: кандидат допустим.'));
    } else {
      ui.diagnosticsBody.append(alertText(`Проверка схемы: найдено ошибок — ${errors.length}.`));
      if (errors.length) {
        const list = element('ul', undefined, 'adm-verify__errors');
        for (const error of errors) {
          list.append(mark(element('li', `${error.field || '—'}: ${error.message || 'ошибка'}`), 'diagnostic-error'));
        }
        ui.diagnosticsBody.append(list);
      }
    }
    ui.diagnosticsBody.append(element('p', 'Проверка схемы не является подтверждением и не активирует версию.', 'adm-muted'));
  }
  const retry = mark(element('button', 'Проверить схему снова', 'button button--tertiary button--small'), 'validate');
  retry.type = 'button';
  listen(retry, 'click', () => { validateDraft(); });
  ui.diagnosticsBody.append(retry);
};

const addExampleRow = () => {
  if (!ui) return;
  const draft = state.draft;
  if (!draft) return;
  const inputs = Array.isArray(draft.inputs) ? draft.inputs : [];
  const outputs = draft.config && draft.config.expressions ? Object.keys(draft.config.expressions) : [];
  const index = state.exampleCount;
  state.exampleCount += 1;
  const row = element('fieldset', undefined, 'adm-verify__example');
  attr(row, 'data-example', String(index));
  row.append(element('legend', `Пример ${index + 1}`));
  const grid = element('div', undefined, 'adm-verify__example-grid');
  for (const name of inputs) {
    const label = element('label', undefined, 'adm-verify__field');
    const input = mark(element('input'), 'example-input');
    input.type = 'number';
    input.step = 'any';
    input.value = index === 0 ? '3' : '';
    attr(input, 'data-example', String(index));
    attr(input, 'data-example-input', name);
    attr(input, 'aria-label', `Вход ${name} примера ${index + 1}`);
    label.append(element('span', `Вход ${name}`), input);
    grid.append(label);
  }
  for (const name of outputs) {
    const label = element('label', undefined, 'adm-verify__field');
    const input = mark(element('input'), 'example-expected');
    input.type = 'number';
    input.step = 'any';
    input.value = '';
    attr(input, 'data-example', String(index));
    attr(input, 'data-example-expected', name);
    attr(input, 'aria-label', `Эталон ${name} примера ${index + 1}`);
    label.append(element('span', `Эталон ${name}`), input);
    grid.append(label);
  }
  row.append(grid);
  if (state.exampleCount > 1) {
    const remove = mark(element('button', 'Удалить пример', 'button button--tertiary button--small'), 'remove-example');
    remove.type = 'button';
    attr(remove, 'data-example', String(index));
    listen(remove, 'click', () => {
      state.exampleCount = Math.max(1, state.exampleCount - 1);
      renderExampleRows();
    });
    row.append(remove);
  }
  ui.exampleRows.append(row);
};

const renderExampleRows = () => {
  if (!ui) return;
  ui.exampleRows.replaceChildren();
  const count = state.exampleCount;
  state.exampleCount = 0;
  for (let index = 0; index < count; index++) addExampleRow();
  if (ui.exampleRows.children.length < 1) {
    state.exampleCount = 0;
    addExampleRow();
  }
};

const collectExamples = () => {
  if (!state.draft) throw new Error('Сначала создайте кандидата.');
  if (ui.examplesJson) {
    const examples = parseJson(ui.examplesJson.value, 'Примеры');
    if (!Array.isArray(examples) || !examples.length) throw new Error('Примеры: нужен непустой JSON-массив.');
    return examples;
  }
  const rows = Array.from(ui.exampleRows.children);
  if (!rows.length) throw new Error('Добавьте хотя бы один пример.');
  return rows.map((row, index) => {
    const input = {};
    const expected = {};
    for (const node of row.querySelectorAll('[data-example-input]')) {
      const raw = String(node.value || '').trim();
      if (raw === '' || !Number.isFinite(Number(raw))) throw new Error(`Пример ${index + 1}: заполните вход ${node.getAttribute('data-example-input')}.`);
      input[node.getAttribute('data-example-input')] = Number(raw);
    }
    for (const node of row.querySelectorAll('[data-example-expected]')) {
      const raw = String(node.value || '').trim();
      if (raw === '' || !Number.isFinite(Number(raw))) throw new Error(`Пример ${index + 1}: заполните эталон ${node.getAttribute('data-example-expected')}.`);
      expected[node.getAttribute('data-example-expected')] = Number(raw);
    }
    return { input, expected };
  });
};

const runExamples = async () => {
  if (!state.draft || !ui) return;
  const item = selectedItem();
  if (!item) return;
  let examples;
  try { examples = collectExamples(); }
  catch (error) {
    setMessage('examples', 'error', error.message);
    renderMessage(ui.examplesStatus, state.messages.examples);
    return;
  }
  ui.examplesSubmit.disabled = true;
  setMessage('examples', null, 'Выполняется проверка примеров…');
  renderMessage(ui.examplesStatus, state.messages.examples);
  try {
    const result = await requestJson(`/algorithms/${encodeURIComponent(item.id)}/variants/${encodeURIComponent(state.draft.version)}/test`, {
      method: 'POST', body: JSON.stringify({ hash: state.draft.hash, examples }),
    });
    state.run = result;
    state.prepared = null;
    state.approved = null;
    state.activated = null;
    const passed = result.examples.filter((example) => example.passed).length;
    setMessage('examples', null, `Прогон сохранён: ${result.passed ? 'все примеры пройдены' : 'есть непройденные примеры'} (${passed} из ${result.examples.length}).`);
    renderRunDiagnostics();
    renderConfirmation();
    renderConflicts();
  } catch (error) {
    if (handleAuth(error)) return;
    if (error.status === 409) {
      state.conflict = { action: 'test', message: error.message, version: state.draft.version };
      setMessage('examples', 'error', `Конфликт версий: ${error.message}`);
      renderConflicts();
      await loadHistory();
    } else {
      setMessage('examples', 'error', `Примеры отклонены: ${error.message}`);
    }
  } finally {
    if (ui && ui.examplesSubmit) ui.examplesSubmit.disabled = false;
  }
  renderMessage(ui.examplesStatus, state.messages.examples);
  renderConflicts();
};

const renderExamples = () => {
  if (!ui) return;
  if (!state.draft) {
    ui.examples.hidden = true;
    ui.examplesBody.replaceChildren();
    return;
  }
  ui.examples.hidden = false;
  ui.examplesBody.replaceChildren();
  ui.examplesJson = null;
  ui.exampleRows = null;
  const item = selectedItem();
  const form = mark(element('form', undefined, 'adm-verify__form'), 'examples-form');
  attr(form, 'aria-label', 'Проверочные примеры');

  if (item && item.type === 'expression' && state.draft.config && state.draft.config.expressions) {
    ui.exampleRows = mark(element('div', undefined, 'adm-verify__examples'), 'example-rows');
    form.append(ui.exampleRows);
    state.exampleCount = 0;
    addExampleRow();
    const add = mark(element('button', 'Добавить пример', 'button button--tertiary button--small'), 'add-example');
    add.type = 'button';
    listen(add, 'click', () => { addExampleRow(); });
    form.append(add);
  } else {
    ui.examplesJson = mark(element('textarea'), 'examples-json');
    ui.examplesJson.rows = 5;
    ui.examplesJson.value = JSON.stringify([{ input: {}, expected: {} }], null, 1);
    attr(ui.examplesJson, 'data-field', 'examples-json');
    const label = element('label', undefined, 'adm-verify__field');
    label.append(element('span', 'Примеры, JSON-массив {input, expected}'), ui.examplesJson);
    form.append(label);
  }

  ui.examplesSubmit = mark(element('button', 'Проверить примеры', 'button button--primary button--small'), 'run-examples');
  ui.examplesSubmit.type = 'submit';
  form.append(ui.examplesSubmit);
  ui.examplesStatus = mark(element('div'), 'examples-status');
  attr(ui.examplesStatus, 'role', 'status');
  attr(ui.examplesStatus, 'aria-live', 'polite');
  form.append(ui.examplesStatus);
  listen(form, 'submit', (event) => {
    if (typeof event.preventDefault === 'function') event.preventDefault();
    runExamples();
  });

  ui.runDiagnostics = mark(element('section', undefined, 'adm-verify__run'), 'run-diagnostics');
  ui.runDiagnostics.hidden = true;
  ui.examplesBody.append(form, ui.runDiagnostics);
  renderMessage(ui.examplesStatus, state.messages.examples);
  renderRunDiagnostics();
};

const renderRunDiagnostics = () => {
  if (!ui || !ui.runDiagnostics) return;
  if (!state.run) {
    ui.runDiagnostics.hidden = true;
    ui.runDiagnostics.replaceChildren();
    return;
  }
  const run = state.run;
  ui.runDiagnostics.hidden = false;
  ui.runDiagnostics.replaceChildren();
  ui.runDiagnostics.append(element('h4', 'Диагностика прогона'));
  const passed = run.examples.filter((example) => example.passed).length;
  ui.runDiagnostics.append(element('p', `Прогон примеров: пройдено ${passed} из ${run.examples.length}.`));
  const facts = element('dl', undefined, 'adm-verify__facts');
  const fact = (term, value) => {
    const row = element('div');
    row.append(element('dt', term), element('dd', value === undefined || value === null || value === '' ? '—' : value));
    facts.append(row);
  };
  fact('Идентификатор прогона', run.id);
  fact('Кандидат', `${run.version} · ${run.hash}`);
  fact('Обработчик', `${run.handlerVersion || '—'} · ${run.handlerHash || '—'}`);
  fact('Результат', run.passed ? 'пройден' : 'не пройден');
  ui.runDiagnostics.append(facts);
  const list = element('ol', undefined, 'adm-verify__run-list');
  run.examples.forEach((example, index) => {
    const item = element('li');
    item.append(element('b', `Пример ${index + 1}: ${example.passed ? 'пройден' : 'не пройден'}.`));
    item.append(element('span', ` факт: ${pairs(example.actual)}`));
    if (!example.passed && example.expected) item.append(element('span', ` · эталон: ${pairs(example.expected)}`));
    if (example.error) item.append(element('span', ` · ошибка: ${example.error}`));
    list.append(item);
  });
  ui.runDiagnostics.append(list);
  if (!run.passed) ui.runDiagnostics.append(element('p', 'Подготовка недоступна, пока не пройдены все примеры.', 'adm-muted'));
};

const renderConfirmation = () => {
  if (!ui) return;
  if (!state.draft) {
    ui.confirmation.hidden = true;
    ui.confirmationBody.replaceChildren();
    return;
  }
  ui.confirmation.hidden = false;
  ui.confirmationBody.replaceChildren();
  const item = selectedItem();

  const canPrepare = Boolean(state.run && state.run.passed && !state.prepared && !state.approved);
  const prepare = mark(element('button', 'Подготовить версию', 'button button--primary button--small'), 'prepare');
  prepare.type = 'button';
  prepare.disabled = !canPrepare;
  listen(prepare, 'click', () => { prepareVersion(prepare); });

  const canApprove = Boolean(state.prepared && !state.approved);
  const approve = mark(element('button', 'Подтвердить версию', 'button button--primary button--small'), 'approve');
  approve.type = 'button';
  approve.disabled = !canApprove;
  listen(approve, 'click', () => { approveVersion(approve); });

  const canActivate = Boolean(state.approved && !state.activated);
  const activate = mark(element('button', 'Активировать подтверждённую версию', 'button button--secondary button--small'), 'activate');
  activate.type = 'button';
  activate.disabled = !canActivate;
  listen(activate, 'click', () => { activateVersion(activate); });

  const actions = element('div', undefined, 'adm-verify__actions');
  actions.append(prepare, approve, activate);
  ui.confirmationBody.append(actions);

  const status = mark(element('div'), 'confirmation-status');
  attr(status, 'role', 'status');
  attr(status, 'aria-live', 'polite');
  ui.confirmationBody.append(status);

  if (!state.run || !state.run.passed) {
    ui.confirmationBody.append(element('p', 'Сначала пройдите проверку примеров: без успешного прогона подготовка невозможна.', 'adm-muted'));
  }
  if (state.prepared) {
    const boxes = element('section', undefined, 'adm-verify__state-box');
    boxes.append(element('h4', 'Подготовленная версия'));
    const facts = element('dl', undefined, 'adm-verify__facts');
    const fact = (term, value) => {
      const row = element('div');
      row.append(element('dt', term), element('dd', value === undefined || value === null || value === '' ? '—' : value));
      facts.append(row);
    };
    fact('Версия', state.prepared.manifest ? state.prepared.manifest.version : state.prepared.version);
    fact('SHA-256 манифеста', state.prepared.hash);
    fact('Состояние', describeState(state.prepared.state));
    fact('Активна', state.prepared.active ? 'да' : 'нет');
    boxes.append(facts);
    boxes.append(element('p', 'Подготовка и подтверждение не активируют версию: сервер продолжает работу с прежней активной версией.', 'adm-muted'));
    ui.confirmationBody.append(boxes);
  }
  if (state.approved) {
    const boxes = element('section', undefined, 'adm-verify__state-box');
    boxes.append(element('h4', 'Подтверждённая версия'));
    const facts = element('dl', undefined, 'adm-verify__facts');
    const fact = (term, value) => {
      const row = element('div');
      row.append(element('dt', term), element('dd', value === undefined || value === null || value === '' ? '—' : value));
      facts.append(row);
    };
    fact('Версия', state.approved.version);
    fact('Состояние', describeState(state.approved.state));
    fact('Подтверждена', state.approved.approved ? 'да' : 'нет');
    boxes.append(facts);
    boxes.append(element('p', 'Подтверждение не означает активацию, пока сервер не переключён на эту версию.', 'adm-muted'));
    ui.confirmationBody.append(boxes);
  }
  if (state.activated) {
    const boxes = element('section', undefined, 'adm-verify__state-box');
    boxes.append(element('h4', 'Активная версия'));
    const facts = element('dl', undefined, 'adm-verify__facts');
    const fact = (term, value) => {
      const row = element('div');
      row.append(element('dt', term), element('dd', value === undefined || value === null || value === '' ? '—' : value));
      facts.append(row);
    };
    fact('Версия', state.activated.version);
    fact('Поколение', state.activated.generation);
    fact('Прежняя версия', state.activated.previousVersion);
    boxes.append(facts);
    boxes.append(element('p', 'Сервер исполняет активную версию через отдельный серверный маршрут active/run.', 'adm-muted'));
    ui.confirmationBody.append(boxes);
  }
  if (state.messages.confirmation) {
    ui.confirmationBody.append(state.messages.confirmation.tone === 'error'
      ? alertText(state.messages.confirmation.text)
      : statusText(state.messages.confirmation.text));
  }
  if (item && state.draft) {
    ui.confirmationBody.append(element('p', `Кандидат ${state.draft.version} для ${item.id}.`, 'adm-muted'));
  }
};

const prepareVersion = async (button) => {
  if (!state.draft || !state.run || !ui) return;
  const item = selectedItem();
  if (!item) return;
  button.disabled = true;
  setMessage('confirmation', null, 'Подготовка версии…');
  renderConfirmation();
  try {
    const result = await requestJson(`/algorithms/${encodeURIComponent(item.id)}/variants/${encodeURIComponent(state.draft.version)}/prepare`, {
      method: 'POST', body: JSON.stringify({ hash: state.draft.hash, runId: state.run.id }),
    });
    state.prepared = result;
    setMessage('confirmation', null, `Версия подготовлена: ${result.manifest ? result.manifest.version : state.draft.version}. Подтверждение — отдельный шаг; активации нет.`);
    await loadHistory();
  } catch (error) {
    if (handleAuth(error)) return;
    if (error.status === 409) {
      state.conflict = { action: 'prepare', message: error.message, version: state.draft.version };
      setMessage('confirmation', 'error', `Конфликт версий: ${error.message}`);
      renderConflicts();
      await loadHistory();
    } else {
      setMessage('confirmation', 'error', `Подготовка не выполнена: ${error.message}`);
    }
  }
  renderConfirmation();
  renderConflicts();
};

const approveVersion = async (button) => {
  if (!state.prepared || !ui) return;
  const item = selectedItem();
  if (!item) return;
  button.disabled = true;
  setMessage('confirmation', null, 'Подтверждение версии…');
  renderConfirmation();
  try {
    const result = await requestJson(`/algorithms/${encodeURIComponent(item.id)}/variants/${encodeURIComponent(state.prepared.manifest ? state.prepared.manifest.version : state.draft.version)}/approve`, {
      method: 'POST', body: JSON.stringify({ hash: state.prepared.hash }),
    });
    state.approved = result;
    setMessage('confirmation', null, `Версия подтверждена: ${result.version}. Это не активация — сервер ещё не использует её.`);
    await loadHistory();
  } catch (error) {
    if (handleAuth(error)) return;
    if (error.status === 409) {
      state.conflict = { action: 'approve', message: error.message, version: state.draft.version };
      setMessage('confirmation', 'error', `Конфликт версий: ${error.message}`);
      renderConflicts();
      await loadHistory();
    } else {
      setMessage('confirmation', 'error', `Подтверждение не выполнено: ${error.message}`);
    }
  }
  renderConfirmation();
  renderConflicts();
};

const activateVersion = async (button) => {
  if (!state.approved || !ui) return;
  const item = selectedItem();
  if (!item) return;
  button.disabled = true;
  setMessage('confirmation', null, 'Активация версии…');
  renderConfirmation();
  try {
    const result = await requestJson(`/algorithms/${encodeURIComponent(item.id)}/variants/${encodeURIComponent(state.approved.version)}/activate`, {
      method: 'POST', body: JSON.stringify({ hash: state.approved.hash }),
    });
    state.activated = result;
    setMessage('confirmation', null, `Версия активирована: ${result.version}, поколение ${result.generation}. Прежняя — ${result.previousVersion || 'нет'}.`);
    await loadHistory();
  } catch (error) {
    if (handleAuth(error)) return;
    if (error.status === 409) {
      state.conflict = { action: 'activate', message: error.message, version: state.approved.version };
      setMessage('confirmation', 'error', `Конфликт версий: ${error.message}`);
      renderConflicts();
      await loadHistory();
    } else {
      setMessage('confirmation', 'error', `Активация не выполнена: ${error.message}`);
    }
  }
  renderConfirmation();
  renderConflicts();
};

const conflictNotices = () => {
  const notices = [];
  if (state.conflict) notices.push(`Конфликт версий: ${state.conflict.message}`);
  if (state.active && state.active.version && state.active.compatible === false) {
    notices.push(`Конфликт версий: активная версия ${state.active.version} несовместима с текущим доверенным обработчиком ${state.active.handlerVersion || ''}.`);
  }
  const item = selectedItem();
  if (item && state.active && state.active.version && state.active.handlerVersion && state.active.handlerVersion !== item.version) {
    notices.push(`Конфликт версий: активная версия ${state.active.version} создана для обработчика ${state.active.handlerVersion}, текущий — ${item.version}.`);
  }
  if (ui && ui.version && state.versions && Array.isArray(state.versions.items)) {
    const version = String(ui.version.value || '').trim();
    if (version && state.versions.items.some((entry) => entry.version === version)) {
      notices.push(`Конфликт версий: версия ${version} уже сохранена в реестре — повторное создание вернёт 409.`);
    }
  }
  return [...new Set(notices)];
};

const renderConflicts = () => {
  if (!ui || !ui.conflicts) return;
  const notices = conflictNotices();
  ui.conflicts.replaceChildren();
  if (!notices.length) return;
  ui.conflicts.append(element('h4', 'Конфликты версий'));
  for (const notice of notices) ui.conflicts.append(alertText(notice));
};

const renderHistory = () => {
  if (!ui) return;
  ui.historyBody.replaceChildren();
  if (state.historyError) {
    const retry = mark(element('button', 'Повторить загрузку истории', 'button button--secondary button--small'), 'refresh-history');
    retry.type = 'button';
    listen(retry, 'click', () => { loadHistory(); });
    ui.historyBody.append(alertText(`История недоступна: ${state.historyError.message}`), retry);
    ui.conflicts.replaceChildren();
    return;
  }
  const active = state.active;
  ui.historyBody.append(element('h4', 'Активная версия'));
  if (!active) {
    ui.historyBody.append(element('p', 'Данные об активной версии не загружены.', 'adm-muted'));
  } else if (!active.version) {
    ui.historyBody.append(element('p', 'Активной версии нет.', 'adm-muted'));
  } else {
    ui.historyBody.append(element('p', `Активная версия: ${active.version} (поколение ${active.generation ?? 0}, `
      + `${active.compatible ? 'совместима с обработчиком' : 'несовместима с обработчиком'}).`));
  }

  renderConflicts();

  const versions = state.versions;
  ui.historyBody.append(element('h4', `Версии (${versions ? versions.items.length : 0})`));
  if (!versions || !versions.items.length) {
    ui.historyBody.append(element('p', 'Сохранённых версий пока нет.', 'adm-muted'));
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
    ui.historyBody.append(list);
  }

  const history = state.history;
  ui.historyBody.append(element('h4', `Журнал действий (${history ? history.total : 0})`));
  if (!history || !history.items.length) {
    ui.historyBody.append(element('p', 'Записей в журнале пока нет.', 'adm-muted'));
  } else {
    const list = element('ol');
    for (const event of history.items) {
      list.append(element('li',
        `${event.occurredAt} · ${ACTION_LABELS[event.action] || event.action} · ${event.version || '—'} · ${event.actor}`));
    }
    ui.historyBody.append(list);
  }
};

const loadHistory = async () => {
  if (!ui || !state.selected) return;
  const item = selectedItem();
  if (!item) return;
  const path = `/algorithms/${encodeURIComponent(item.id)}`;
  const [versions, history, active] = await Promise.allSettled([
    requestJson(`${path}/versions`),
    requestJson(`${path}/history?limit=20`),
    requestJson(`${path}/active`),
  ]);
  if (versions.status === 'rejected' && handleAuth(versions.reason)) return;
  if (history.status === 'rejected' && handleAuth(history.reason)) return;
  if (active.status === 'rejected' && handleAuth(active.reason)) return;
  state.versions = versions.status === 'fulfilled' ? versions.value : null;
  state.history = history.status === 'fulfilled' ? history.value : null;
  state.active = active.status === 'fulfilled' ? active.value : null;
  const failure = versions.status === 'rejected' ? versions.reason : history.status === 'rejected' ? history.reason : null;
  state.historyError = failure;
  renderHistory();
};

const buildShell = () => {
  container.replaceChildren();
  container.append(element('p', 'Создание кандидата, проверочные примеры, диагностика и подтверждение версии. '
    + 'Права проверяет сервер: без административной роли маршруты отвечают 403.', 'adm-muted'));

  const selectLabel = element('label', undefined, 'adm-verify__field adm-verify__select');
  selectLabel.append(element('span', 'Серверный алгоритм'));
  const select = mark(element('select'), 'algorithm');
  select.name = 'algorithm';
  attr(select, 'aria-label', 'Серверный алгоритм для проверки');
  const items = phpItems();
  for (const item of items) {
    const option = element('option', `${item.id} · ${item.type}`);
    option.value = item.id;
    select.append(option);
  }
  selectLabel.append(select);
  container.append(selectLabel);

  const candidateHost = mark(element('section', undefined, 'adm-verify__section'), 'candidate');
  candidateHost.append(element('h3', 'Кандидат версии'));
  const candidateBody = element('div');
  candidateHost.append(candidateBody);
  container.append(candidateHost);

  const diagnostics = mark(element('section', undefined, 'adm-verify__section'), 'diagnostics');
  diagnostics.hidden = true;
  diagnostics.append(element('h3', 'Диагностика кандидата'));
  const diagnosticsBody = element('div');
  diagnostics.append(diagnosticsBody);
  container.append(diagnostics);

  const examples = mark(element('section', undefined, 'adm-verify__section'), 'examples');
  examples.hidden = true;
  examples.append(element('h3', 'Проверочные примеры'));
  const examplesBody = element('div');
  examples.append(examplesBody);
  container.append(examples);

  const confirmation = mark(element('section', undefined, 'adm-verify__section'), 'confirmation');
  confirmation.hidden = true;
  confirmation.append(element('h3', 'Подтверждение версии'));
  const confirmationBody = element('div');
  confirmation.append(confirmationBody);
  container.append(confirmation);

  const history = mark(element('section', undefined, 'adm-verify__section'), 'history');
  const historyHead = element('div', undefined, 'adm-verify__history-head');
  historyHead.append(element('h3', 'История версий и конфликты'));
  const refresh = mark(element('button', 'Обновить историю', 'button button--tertiary button--small'), 'refresh-history');
  refresh.type = 'button';
  listen(refresh, 'click', () => { loadHistory(); });
  historyHead.append(refresh);
  history.append(historyHead);
  const conflicts = mark(element('div', undefined, 'adm-verify__conflicts'), 'conflicts');
  const historyBody = mark(element('div'), 'history-body');
  history.append(conflicts, historyBody);
  container.append(history);

  ui = {
    select, candidateHost, candidateBody, diagnostics, diagnosticsBody, examples, examplesBody,
    confirmation, confirmationBody, history, conflicts, historyBody,
    version: null, description: null, inputs: null, expressions: null, inputsJson: null, configJson: null,
    dependencies: null, exampleRows: null, examplesSubmit: null, examplesStatus: null, runDiagnostics: null,
  };
  candidateHost.replaceChildren(element('h3', 'Кандидат версии'), candidateBody);

  select.value = items[0] ? items[0].id : '';
  state.selected = items[0] ? items[0].id : null;
  listen(select, 'change', () => {
    state.selected = select.value;
    resetWork();
    renderCandidateForm();
    renderDiagnostics();
    renderExamples();
    renderConfirmation();
    loadHistory();
  });
  renderCandidateForm();
  renderDiagnostics();
  renderExamples();
  renderConfirmation();
  loadHistory();
};

const start = async () => {
  if (!container) return;
  resetWork();
  state.items = [];
  state.historyError = null;
  attr(container, 'aria-busy', 'true');
  container.replaceChildren(element('p', 'Загрузка серверных алгоритмов…', 'adm-muted'));
  try {
    const catalog = await requestJson('/algorithms');
    if (!catalog || !Array.isArray(catalog.items)) throw new Error('Сервер не вернул список алгоритмов.');
    state.items = catalog.items;
    reveal();
    buildShell();
    attr(container, 'aria-busy', 'false');
  } catch (error) {
    if (handleAuth(error)) return;
    reveal();
    attr(container, 'aria-busy', 'false');
    const retry = element('button', 'Повторить загрузку', 'button button--secondary button--small');
    retry.type = 'button';
    listen(retry, 'click', () => { start(); });
    container.replaceChildren(alertText(`Не удалось загрузить алгоритмы: ${error.message}`), retry);
  }
};

if (container) start();
