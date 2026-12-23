// Экран проверки и подтверждения: форма кандидата, примеры, диагностика, подготовка, подтверждение,
// активация, история и конфликты версий. Настоящие формы экрана на имитации DOM с ответами маршрутов.
import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { createDocument, createPanel, waitFor, tick } from './fake-admin-dom.mjs';

const algorithm = 'rita.expression.evaluate';
const draftHash = 'a'.repeat(64);
const manifestHash = 'b'.repeat(64);
const handlerHash = 'f'.repeat(64);
const runId = '1'.repeat(32);

const expression = {
  id: algorithm, type: 'expression', purpose: 'Вычисление ограниченного арифметического выражения.',
  location: 'Rita/brain/knowledge/rules/RitaExpression.php', handler: 'RitaExpression::evaluate', version: '1',
  environment: 'php', origin: 'Исходный код сервера', state: 'registered', inputs: 'src: строка, vars: числа',
  output: 'Конечное число', limitations: 'Только поддерживаемый синтаксис.', dependencies: [], sourceHash: handlerHash,
};
const client = {
  id: 'rita.client.engineering.beam', type: 'calculation', purpose: 'Предварительный расчёт балки.',
  location: 'Rita/js/rita-engineering.mjs', handler: 'simplySupportedBeam', version: '1',
  environment: 'javascript', origin: 'Общий исходный код клиента', state: 'registered', dependencies: [], sourceHash: 'c'.repeat(64),
};

const response = (body, status = 200) => ({ ok: status >= 200 && status < 300, status, json: async () => body });

const createServer = (requests, { validation = { valid: true, errors: [] }, testStatus = 200 } = {}) => {
  const versions = [];
  const events = [];
  let active = { algorithmId: algorithm, active: false, compatible: false, version: null, generation: 0, previousVersion: null };
  let draft = null;
  const addEvent = (action, version) => {
    events.unshift({ id: `e${events.length + 1}`, action, version, actor: 'admin', occurredAt: `2026-10-28T05:0${events.length}:00+00:00`, detail: {} });
  };
  const version = (name, state, hash) => {
    const found = versions.find((entry) => entry.version === name);
    if (found) { found.state = state; found.active = state === 'active'; return found; }
    const entry = { version: name, hash, state, source: 'admin', author: 'admin', createdAt: '2026-10-28T05:00:00+00:00', handlerVersion: '1', handlerHash, runId, active: state === 'active', previous: false };
    versions.unshift(entry);
    return entry;
  };
  return async (url, options = {}) => {
    const method = options.method || 'GET';
    const body = options.body ? JSON.parse(options.body) : undefined;
    requests.push({ url, method, body });
    if (url === '/api/v1/rita/algorithms' && method === 'GET') return response({ items: [expression, client] });
    if (url === `/api/v1/rita/algorithms/${algorithm}/versions`) return response({ algorithmId: algorithm, activeVersion: active.version, previousVersion: active.previousVersion, generation: active.generation, handlerVersion: '1', handlerHash, items: versions });
    if (url === `/api/v1/rita/algorithms/${algorithm}/history?limit=20`) return response({ algorithmId: algorithm, items: events, total: events.length, limit: 20, returned: events.length });
    if (url === `/api/v1/rita/algorithms/${algorithm}/active`) return response(active);
    if (url === `/api/v1/rita/algorithms/${algorithm}/variants` && method === 'POST') {
      if (versions.some((entry) => entry.version === body.version)) return response({ detail: 'Версия алгоритма уже существует.' }, 409);
      if (draft && draft.version === body.version) return response({ detail: 'Версия черновика уже существует.' }, 409);
      draft = { algorithmId: algorithm, type: body.type, version: body.version, sourceVersion: body.sourceVersion, description: body.description, inputs: body.inputs, config: body.config, dependencies: body.dependencies, author: 'admin', origin: 'admin', status: 'draft', createdAt: '2026-10-28T05:00:00+00:00', hash: draftHash };
      return response(draft, 201);
    }
    if (url === `/api/v1/rita/algorithms/${algorithm}/variants/candidate-one/validate` && method === 'POST') {
      assert.equal(body.hash, draftHash);
      if (!validation.valid) return response({ algorithmId: algorithm, version: 'candidate-one', hash: draftHash, ...validation });
      return response({ algorithmId: algorithm, version: 'candidate-one', hash: draftHash, ...validation });
    }
    if (url === `/api/v1/rita/algorithms/${algorithm}/variants/candidate-one/test` && method === 'POST') {
      assert.equal(body.hash, draftHash);
      if (testStatus !== 200) return response({ detail: 'Некорректный или неподдерживаемый кандидат.' }, testStatus);
      const results = body.examples.map((example) => {
        const a = example.input.x * 2;
        const b = a + 1;
        const passed = example.expected.a === a && example.expected.b === b;
        return { input: example.input, expected: example.expected, actual: { a, b }, passed, error: null };
      });
      return response({ id: runId, algorithmId: algorithm, version: 'candidate-one', hash: draftHash, handlerVersion: '1', handlerHash, actor: 'admin', createdAt: '2026-10-28T05:00:00+00:00', passed: results.every((example) => example.passed), examples: results });
    }
    if (url === `/api/v1/rita/algorithms/${algorithm}/variants/candidate-one/prepare` && method === 'POST') {
      assert.deepEqual(body, { hash: draftHash, runId });
      version('candidate-one', 'prepared', manifestHash);
      addEvent('prepare', 'candidate-one');
      return response({ manifest: { format: 'rita-php-manifest/1', algorithmId: algorithm, version: 'candidate-one' }, hash: manifestHash, state: 'prepared', active: false });
    }
    if (url === `/api/v1/rita/algorithms/${algorithm}/variants/candidate-one/approve` && method === 'POST') {
      assert.deepEqual(body, { hash: manifestHash });
      version('candidate-one', 'approved', manifestHash);
      addEvent('approve', 'candidate-one');
      return response({ algorithmId: algorithm, version: 'candidate-one', hash: manifestHash, state: 'approved', approved: true, active: false });
    }
    if (url === `/api/v1/rita/algorithms/${algorithm}/variants/candidate-one/activate` && method === 'POST') {
      assert.deepEqual(body, { hash: manifestHash });
      version('candidate-one', 'active', manifestHash);
      active = { algorithmId: algorithm, active: true, compatible: true, version: 'candidate-one', hash: manifestHash, handlerVersion: '1', handlerHash, generation: 1, previousVersion: null, actor: 'admin', activatedAt: '2026-10-28T05:02:00+00:00', state: 'active' };
      addEvent('activate', 'candidate-one');
      return response({ algorithmId: algorithm, version: 'candidate-one', hash: manifestHash, state: 'active', active: true, generation: 1, previousVersion: null });
    }
    throw new Error(`Неожиданный запрос: ${method} ${url}`);
  };
};

test('Экран проверки: кандидат, примеры, диагностика, подготовка, подтверждение, активация и история', async () => {
  const doc = createDocument();
  const { panel, container } = createPanel(doc, { view: 'verification', containerId: 'admAlgorithmVerification' });
  doc.nodes.admAlgorithmVerification = container;
  const requests = [];
  const previous = { document: globalThis.document, fetch: globalThis.fetch };
  try {
    globalThis.document = doc;
    globalThis.fetch = createServer(requests);

    await import('../../Rita/js/admin-verification.mjs?screen=flow');
    await waitFor(() => container.querySelector('[data-role="candidate-form"]') && container.textContent.includes('Версии (0)'), 'форма кандидата и история');

    assert.equal(panel.hidden, false, 'раздел открыт администратору после ответа каталога');
    assert.match(container.textContent, /Права проверяет сервер/);
    const select = container.querySelector('[data-role="algorithm"]');
    assert.equal(select.value, algorithm, 'выбран серверный PHP-алгоритм');
    assert.match(container.textContent, /Исходная версия/);

    const versionInput = container.querySelector('[data-field="version"]');
    versionInput.value = 'candidate-one';
    container.querySelector('[data-field="description"]').value = 'Версия для проверки экрана';
    await container.querySelector('[data-role="candidate-form"]').dispatch('submit');

    await waitFor(() => container.textContent.includes('Проверка схемы: кандидат допустим.'), 'диагностика схемы');
    assert.match(container.textContent, /Кандидат создан: candidate-one/);
    assert.match(container.textContent, new RegExp(draftHash));
    assert.match(container.textContent, /Выходы a, b/);
    assert.equal(container.querySelector('[data-role="diagnostics"]').hidden, false);
    assert.equal(container.querySelector('[data-role="examples"]').hidden, false);
    assert.equal(container.querySelector('[data-role="prepare"]').disabled, true, 'без успешного прогона подготовка недоступна');

    const x = container.querySelector('[data-example-input="x"]');
    assert.ok(x, 'поле входа примера построено из черновика');
    x.value = '3';
    container.querySelector('[data-example-expected="a"]').value = '6';
    container.querySelector('[data-example-expected="b"]').value = '7';
    await container.querySelector('[data-role="examples-form"]').dispatch('submit');

    await waitFor(() => container.textContent.includes('Прогон примеров: пройдено 1 из 1.'), 'диагностика прогона');
    assert.match(container.textContent, /Пример 1: пройден/);
    assert.match(container.textContent, /факт: a=6, b=7/);
    assert.match(container.textContent, new RegExp(runId));
    assert.equal(container.querySelector('[data-role="prepare"]').disabled, false, 'успешный прогон открывает подготовку');

    await container.querySelector('[data-role="prepare"]').click();
    await waitFor(() => container.textContent.includes('Версия подготовлена: candidate-one.'), 'подготовка версии');
    assert.match(container.textContent, /Подготовленная версия/);
    assert.match(container.textContent, new RegExp(manifestHash));
    assert.match(container.textContent, /Подготовка и подтверждение не активируют версию/);
    assert.equal(container.querySelector('[data-role="approve"]').disabled, false);

    await container.querySelector('[data-role="approve"]').click();
    await waitFor(() => container.textContent.includes('Версия подтверждена: candidate-one.'), 'подтверждение версии');
    assert.match(container.textContent, /Подтверждённая версия/);
    assert.match(container.textContent, /Подтверждение не означает активацию/);
    assert.equal(container.querySelector('[data-role="activate"]').disabled, false);

    await container.querySelector('[data-role="activate"]').click();
    await waitFor(() => container.textContent.includes('Версия активирована: candidate-one, поколение 1.'), 'активация версии');
    assert.match(container.textContent, /Активная версия: candidate-one \(поколение 1, совместима с обработчиком\)/);
    assert.match(container.textContent, /candidate-one · активна/);
    assert.match(container.textContent, /Журнал действий \(3\)/);
    assert.match(container.textContent, /подготовка · candidate-one/);
    assert.match(container.textContent, /подтверждение · candidate-one/);
    assert.match(container.textContent, /активация · candidate-one/);
    assert.match(container.textContent, /Конфликты версий/);
    assert.match(container.textContent, /версия candidate-one уже сохранена в реестре/);

    await container.querySelector('[data-role="candidate-form"]').dispatch('submit');
    await waitFor(() => container.textContent.includes('Конфликт версий: Версия алгоритма уже существует.'), 'конфликт версии при повторном создании');
    assert.match(container.querySelector('[data-role="candidate-status"]').textContent, /Конфликт версий/);

    const posts = requests.filter((request) => request.method === 'POST').map((request) => request.url);
    assert.deepEqual(posts, [
      `/api/v1/rita/algorithms/${algorithm}/variants`,
      `/api/v1/rita/algorithms/${algorithm}/variants/candidate-one/validate`,
      `/api/v1/rita/algorithms/${algorithm}/variants/candidate-one/test`,
      `/api/v1/rita/algorithms/${algorithm}/variants/candidate-one/prepare`,
      `/api/v1/rita/algorithms/${algorithm}/variants/candidate-one/approve`,
      `/api/v1/rita/algorithms/${algorithm}/variants/candidate-one/activate`,
      `/api/v1/rita/algorithms/${algorithm}/variants`,
    ]);
  } finally {
    globalThis.document = previous.document;
    globalThis.fetch = previous.fetch;
  }
});

test('Экран показывает ошибки диагностики и отказ сервера на примерах, без прав остаётся скрытым', async () => {
  const previous = { document: globalThis.document, fetch: globalThis.fetch };
  try {
    const doc = createDocument();
    const { panel, container } = createPanel(doc, { view: 'verification', containerId: 'admAlgorithmVerification' });
    doc.nodes.admAlgorithmVerification = container;
    globalThis.document = doc;
    const requests = [];
    globalThis.fetch = createServer(requests, {
      validation: { valid: false, errors: [{ field: 'config.expressions.a', message: 'Неизвестная переменная z.' }] },
      testStatus: 422,
    });

    await import('../../Rita/js/admin-verification.mjs?screen=errors');
    await waitFor(() => container.querySelector('[data-role="candidate-form"]') && container.textContent.includes('Версии (0)'), 'форма кандидата');
    assert.equal(panel.hidden, false);

    container.querySelector('[data-field="version"]').value = 'candidate-one';
    container.querySelector('[data-field="description"]').value = 'Некорректный кандидат';
    await container.querySelector('[data-role="candidate-form"]').dispatch('submit');

    await waitFor(() => container.textContent.includes('Проверка схемы: найдено ошибок — 1.'), 'ошибки схемы');
    const errorNode = container.querySelector('[data-role="diagnostic-error"]');
    assert.ok(errorNode, 'ошибка диагностики показана');
    assert.match(errorNode.textContent, /config\.expressions\.a: Неизвестная переменная z\./);

    container.querySelector('[data-example-input="x"]').value = '3';
    container.querySelector('[data-example-expected="a"]').value = '99';
    container.querySelector('[data-example-expected="b"]').value = '7';
    await container.querySelector('[data-role="examples-form"]').dispatch('submit');
    await waitFor(() => container.textContent.includes('Примеры отклонены: Некорректный или неподдерживаемый кандидат.'), 'отказ примеров');

    const forbiddenDoc = createDocument();
    const forbidden = createPanel(forbiddenDoc, { view: 'verification', containerId: 'admAlgorithmVerification' });
    forbiddenDoc.nodes.admAlgorithmVerification = forbidden.container;
    globalThis.document = forbiddenDoc;
    globalThis.fetch = async () => response({ detail: 'Только администратору.' }, 403);
    await import('../../Rita/js/admin-verification.mjs?screen=forbidden');
    await tick();
    await tick();
    assert.equal(forbidden.panel.hidden, true, 'раздел не открывается без административной роли');
    assert.equal(forbidden.container.textContent, '');
  } finally {
    globalThis.document = previous.document;
    globalThis.fetch = previous.fetch;
  }
});

test('Экран подключён к панели, не исполняет данные и объявляет состояния для чтения с экрана', () => {
  const html = readFileSync(new URL('../../web/admin.html', import.meta.url), 'utf8');
  const css = readFileSync(new URL('../../web/admin/admin.css', import.meta.url), 'utf8');
  const source = readFileSync(new URL('../../Rita/js/admin-verification.mjs', import.meta.url), 'utf8');
  assert.match(html, /data-adm-view="verification"/);
  assert.match(html, /id="admVerification"[^>]*data-adm-panel="verification"/);
  assert.match(html, /id="admAlgorithmVerification"/);
  assert.match(html, /Rita\/js\/admin-verification\.mjs/);
  for (const id of ['admStats', 'admPeople', 'admModerators', 'admProvider', 'admDesign', 'admAlgorithmsPanel', 'admSessions', 'admLimits', 'admWorks', 'admAi']) {
    assert.match(html, new RegExp(`id="${id}"`));
  }
  assert.match(css, /\.adm-verify__form/);
  assert.match(css, /\.adm-verify__example/);
  assert.match(css, /\.adm-verify__conflicts/);
  assert.doesNotMatch(source, /\beval\s*\(/);
  assert.doesNotMatch(source, /new Function/);
  assert.doesNotMatch(source, /innerHTML/);
  assert.match(source, /aria-live/);
  assert.match(source, /role', 'alert'/);
  assert.match(source, /data-role/);
});
