// Экран публикации и отката: состояние подготовки и активации, хеши, выбранный обработчик, версии и журнал,
// действия публикации и отката с ошибками сервера, скрытие без административной роли.
import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { createDocument, createPanel, waitFor, tick } from './fake-admin-dom.mjs';

const algorithm = 'rita.expression.evaluate';
const handlerHash = 'f'.repeat(64);
const hashOne = 'a'.repeat(64);
const hashTwo = 'b'.repeat(64);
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

const createServer = (requests, { publishStatus = 200, rollbackStatus = 200 } = {}) => {
  const versions = [
    { version: 'candidate-zero', hash: 'd'.repeat(64), state: 'prepared', source: 'admin', author: 'admin', createdAt: '2026-10-28T05:00:00+00:00', handlerVersion: '1', handlerHash, runId, active: false, previous: false },
    { version: 'candidate-one', hash: hashOne, state: 'approved', source: 'admin', author: 'admin', createdAt: '2026-10-28T05:01:00+00:00', handlerVersion: '1', handlerHash, runId, active: false, previous: true },
    { version: 'candidate-two', hash: hashTwo, state: 'active', source: 'admin', author: 'admin', createdAt: '2026-10-28T05:02:00+00:00', handlerVersion: '1', handlerHash, runId, active: true, previous: false },
  ];
  const events = [
    { id: 'e4', action: 'activate', version: 'candidate-two', actor: 'admin', occurredAt: '2026-10-28T05:03:00.000004+00:00', detail: { generation: 2, previousVersion: 'candidate-one' } },
    { id: 'e3', action: 'publish', version: 'candidate-two', actor: 'admin', occurredAt: '2026-10-28T05:02:30.000003+00:00', detail: { hash: hashTwo, handlerVersion: '1' } },
    { id: 'e2', action: 'approve', version: 'candidate-two', actor: 'admin', occurredAt: '2026-10-28T05:02:00.000002+00:00', detail: {} },
    { id: 'e1', action: 'prepare', version: 'candidate-two', actor: 'admin', occurredAt: '2026-10-28T05:01:30.000001+00:00', detail: {} },
  ];
  let active = {
    algorithmId: algorithm, active: true, compatible: true, version: 'candidate-two', hash: hashTwo,
    handlerVersion: '1', handlerHash, generation: 2, previousVersion: 'candidate-one', actor: 'admin',
    activatedAt: '2026-10-28T05:03:00+00:00', state: 'active',
  };
  const find = (name) => versions.find((entry) => entry.version === name);
  return async (url, options = {}) => {
    const method = options.method || 'GET';
    const body = options.body ? JSON.parse(options.body) : undefined;
    requests.push({ url, method, body });
    if (url === '/api/v1/rita/algorithms' && method === 'GET') return response({ items: [expression, client] });
    if (url === `/api/v1/rita/algorithms/${algorithm}/versions`) {
      return response({ algorithmId: algorithm, handlerVersion: '1', handlerHash, activeVersion: active.version, previousVersion: active.previousVersion, generation: active.generation, items: versions });
    }
    if (url === `/api/v1/rita/algorithms/${algorithm}/history?limit=50`) {
      return response({ algorithmId: algorithm, items: events, total: events.length, limit: 50, returned: events.length });
    }
    if (url === `/api/v1/rita/algorithms/${algorithm}/active`) return response(active);
    if (url === `/api/v1/rita/algorithms/${algorithm}/variants/candidate-one/publish` && method === 'POST') {
      assert.deepEqual(body, { hash: hashOne });
      if (publishStatus !== 200) return response({ detail: 'Версия ещё не подтверждена администратором.' }, publishStatus);
      const entry = find('candidate-one');
      entry.state = 'published';
      events.unshift({ id: 'e5', action: 'publish', version: 'candidate-one', actor: 'admin', occurredAt: '2026-10-28T05:04:00.000005+00:00', detail: { hash: hashOne, handlerVersion: '1' } });
      return response({ algorithmId: algorithm, version: 'candidate-one', hash: hashOne, state: 'published', published: true, active: false, handlerVersion: '1', handlerHash, runId, publishedAt: '2026-10-28T05:04:00+00:00' });
    }
    if (url === `/api/v1/rita/algorithms/${algorithm}/rollback` && method === 'POST') {
      assert.deepEqual(body, { hash: hashOne });
      if (rollbackStatus !== 200) return response({ detail: 'Нет активной версии: откатывать некуда.' }, rollbackStatus);
      find('candidate-one').state = 'active';
      find('candidate-one').active = true;
      find('candidate-one').previous = false;
      find('candidate-two').state = 'approved';
      find('candidate-two').active = false;
      find('candidate-two').previous = true;
      active = { ...active, version: 'candidate-one', hash: hashOne, generation: 3, previousVersion: 'candidate-two', activatedAt: '2026-10-28T05:05:00+00:00' };
      events.unshift({ id: 'e6', action: 'rollback', version: 'candidate-one', actor: 'admin', occurredAt: '2026-10-28T05:05:00.000006+00:00', detail: { fromVersion: 'candidate-two', toVersion: 'candidate-one', generation: 3 } });
      return response({ algorithmId: algorithm, version: 'candidate-one', hash: hashOne, state: 'active', active: true, generation: 3, previousVersion: 'candidate-two' });
    }
    throw new Error(`Неожиданный запрос: ${method} ${url}`);
  };
};

test('Экран публикации показывает состояние, хеши и обработчик, публикует и откатывает версию', async () => {
  const doc = createDocument();
  const { panel, container } = createPanel(doc, { view: 'publication', containerId: 'admAlgorithmPublication' });
  doc.nodes.admAlgorithmPublication = container;
  const requests = [];
  const previous = { document: globalThis.document, fetch: globalThis.fetch };
  try {
    globalThis.document = doc;
    globalThis.fetch = createServer(requests);

    await import('../../Rita/js/admin-publication.mjs?screen=flow');
    await waitFor(() => container.querySelector('[data-role="publish"]') && container.textContent.includes('Версии (3)'), 'состояние публикации');

    assert.equal(panel.hidden, false, 'раздел открыт администратору после ответа каталога');
    assert.equal(container.querySelector('[data-role="algorithm"]').value, algorithm, 'выбран серверный PHP-алгоритм');
    assert.match(container.textContent, /Выбранный обработчик/);
    assert.match(container.textContent, /RitaExpression::evaluate/);
    assert.match(container.textContent, /Rita\/brain\/knowledge\/rules\/RitaExpression\.php/);
    assert.match(container.textContent, new RegExp(handlerHash), 'виден SHA-256 обработчика');
    assert.match(container.textContent, /Активная версия candidate-two/);
    assert.match(container.textContent, /Поколение 2/);
    assert.match(container.textContent, /candidate-two · активна/);
    assert.match(container.textContent, /candidate-one · подтверждена · предыдущая/);
    assert.match(container.textContent, /candidate-zero · подготовлена/);
    assert.match(container.textContent, new RegExp(hashOne), 'виден хеш версии');
    assert.match(container.textContent, /Подготовка и подтверждение не публикуют версию/);
    assert.match(container.textContent, /Журнал действий \(4\)/);
    assert.match(container.textContent, /публикация · candidate-two/);
    assert.match(container.textContent, /Откатить к предыдущей активной версии/);
    assert.match(container.textContent, /candidate-one · подтверждена · предыдущая/);

    const publishButton = container.querySelector('[data-role="publish"]');
    assert.equal(publishButton.getAttribute('data-version'), 'candidate-one');
    await publishButton.click();
    await waitFor(() => container.textContent.includes('Версия опубликована: candidate-one'), 'публикация версии');
    assert.match(container.textContent, /Сервер пока исполняет прежнюю активную версию/);
    assert.match(container.textContent, /candidate-one · опубликована · предыдущая/);
    assert.match(container.textContent, /Опубликована, но не активирована/);
    const publishRequest = requests.find((request) => request.method === 'POST' && request.url.endsWith('/publish'));
    assert.deepEqual(publishRequest.body, { hash: hashOne });

    await container.querySelector('[data-role="rollback"]').click();
    await waitFor(() => container.textContent.includes('Откат выполнен: candidate-one'), 'откат версии');
    assert.match(container.textContent, /поколение 3, прежняя версия candidate-two/);
    assert.match(container.textContent, /candidate-one · активна/);
    assert.match(container.textContent, /candidate-two · подтверждена · предыдущая/);
    assert.match(container.textContent, /Активная версия candidate-one/);
    assert.match(container.textContent, /Журнал действий \(6\)/);
    const rollbackRequest = requests.find((request) => request.method === 'POST' && request.url.endsWith('/rollback'));
    assert.deepEqual(rollbackRequest.body, { hash: hashOne });
  } finally {
    globalThis.document = previous.document;
    globalThis.fetch = previous.fetch;
  }
});

test('Экран публикации показывает ошибки сервера и не открывается без административной роли', async () => {
  const previous = { document: globalThis.document, fetch: globalThis.fetch };
  try {
    const doc = createDocument();
    const { panel, container } = createPanel(doc, { view: 'publication', containerId: 'admAlgorithmPublication' });
    doc.nodes.admAlgorithmPublication = container;
    globalThis.document = doc;
    const requests = [];
    globalThis.fetch = createServer(requests, { publishStatus: 409, rollbackStatus: 409 });

    await import('../../Rita/js/admin-publication.mjs?screen=errors');
    await waitFor(() => container.querySelector('[data-role="publish"]'), 'кнопка публикации');
    assert.equal(panel.hidden, false);

    await container.querySelector('[data-role="publish"]').click();
    await waitFor(() => container.textContent.includes('Публикация не выполнена: Версия ещё не подтверждена администратором.'), 'ошибка публикации');
    assert.equal(container.querySelector('[data-role="publish"]').disabled, false, 'после ошибки кнопка остаётся доступной');

    await container.querySelector('[data-role="rollback"]').click();
    await waitFor(() => container.textContent.includes('Откат не выполнен: Нет активной версии: откатывать некуда.'), 'ошибка отката');

    const forbiddenDoc = createDocument();
    const forbidden = createPanel(forbiddenDoc, { view: 'publication', containerId: 'admAlgorithmPublication' });
    forbiddenDoc.nodes.admAlgorithmPublication = forbidden.container;
    globalThis.document = forbiddenDoc;
    globalThis.fetch = async () => response({ detail: 'Только администратору.' }, 403);
    await import('../../Rita/js/admin-publication.mjs?screen=forbidden');
    await tick();
    await tick();
    assert.equal(forbidden.panel.hidden, true, 'раздел не открывается без административной роли');
    assert.equal(forbidden.container.textContent, '');
  } finally {
    globalThis.document = previous.document;
    globalThis.fetch = previous.fetch;
  }
});

test('Экран публикации подключён к панели, не исполняет данные и объявляет состояния для чтения с экрана', () => {
  const html = readFileSync(new URL('../../web/admin.html', import.meta.url), 'utf8');
  const css = readFileSync(new URL('../../web/admin/admin.css', import.meta.url), 'utf8');
  const source = readFileSync(new URL('../../Rita/js/admin-publication.mjs', import.meta.url), 'utf8');
  assert.match(html, /data-adm-view="publication"/);
  assert.match(html, /id="admPublication"[^>]*data-adm-panel="publication"/);
  assert.match(html, /id="admAlgorithmPublication"/);
  assert.match(html, /Rita\/js\/admin-publication\.mjs/);
  assert.match(css, /\.adm-pub__facts/);
  assert.match(css, /\.adm-pub__versions/);
  assert.doesNotMatch(source, /\beval\s*\(/);
  assert.doesNotMatch(source, /new Function/);
  assert.doesNotMatch(source, /innerHTML/);
  assert.match(source, /aria-live/);
  assert.match(source, /role', 'alert'/);
  assert.match(source, /data-role/);
});
