// Экран каталога алгоритмов: поиск, фильтр среды, список, карточка, версии, настройки, источники,
// состояния загрузки и ошибок, клавиатура. Проверка на имитации DOM с настоящими ответами маршрутов.
import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { createDocument, createPanel, waitFor, tick } from './fake-admin-dom.mjs';

const hashExpression = 'a'.repeat(64);
const hashClient = 'b'.repeat(64);
const hashVersion = 'c'.repeat(64);
const hashHandler = 'f'.repeat(64);

const expression = {
  id: 'rita.expression.evaluate', type: 'expression', purpose: 'Вычисление ограниченного арифметического выражения.',
  location: 'Rita/brain/knowledge/rules/RitaExpression.php', handler: 'RitaExpression::evaluate', version: '1',
  environment: 'php', origin: 'Исходный код сервера', state: 'registered', inputs: 'src: строка, vars: числа',
  output: 'Конечное число', limitations: 'Только поддерживаемый синтаксис.', dependencies: [], sourceHash: hashExpression,
};
const client = {
  id: 'rita.client.engineering.beam', type: 'calculation', purpose: 'Предварительный расчёт балки.',
  location: 'Rita/js/rita-engineering.mjs', handler: 'simplySupportedBeam', version: '1',
  environment: 'javascript', origin: 'Общий исходный код клиента', state: 'registered',
  callSite: 'Rita/js/rita-decide.mjs:scoreVariant', inputs: 'Пролёт, сечение, нагрузка',
  output: 'Напряжение и прогиб', limitations: 'Две опоры и сила посередине.',
  dependencies: [{ id: 'rita.expression.evaluate', version: '1' }], sourceHash: hashClient,
};

const response = (body, status = 200) => ({ ok: status >= 200 && status < 300, status, json: async () => body });

const makeFetch = (requests, { settings }) => {
  let current = settings;
  return async (url, options = {}) => {
    const method = options.method || 'GET';
    requests.push({ url, method, body: options.body });
    if (url === '/api/v1/rita/algorithms' && method === 'GET') return response({ items: [expression, client] });
    if (url === '/api/v1/rita/settings' && method === 'GET') return response({ items: [current] });
    if (url === '/api/v1/rita/settings' && method === 'PUT') {
      const body = JSON.parse(options.body);
      assert.equal(body.key, 'top_k');
      assert.equal(body.revision, current.revision, 'ревизия берётся из последнего ответа сервера');
      current = { ...current, value: body.value, source: 'admin', revision: current.revision + 1 };
      return response(current);
    }
    if (url === '/api/v1/rita/algorithms/rita.expression.evaluate/active') {
      return response({ algorithmId: expression.id, active: true, compatible: true, version: 'candidate-one', generation: 2, previousVersion: null, handlerVersion: '1', handlerHash: hashHandler, actor: 'admin', activatedAt: '2026-10-28T05:00:00+00:00' });
    }
    if (url === '/api/v1/rita/algorithms/rita.client.engineering.beam/active') {
      return response({ algorithmId: client.id, active: false, compatible: false, version: null, generation: 0, previousVersion: null });
    }
    if (url === '/api/v1/rita/algorithms/rita.expression.evaluate') return response(expression);
    if (url === '/api/v1/rita/algorithms/rita.client.engineering.beam') return response(client);
    if (url === '/api/v1/rita/algorithms/rita.expression.evaluate/versions') {
      return response({
        algorithmId: expression.id, activeVersion: 'candidate-one', previousVersion: null, generation: 2,
        handlerVersion: '1', handlerHash: hashHandler,
        items: [{ version: 'candidate-one', hash: hashVersion, state: 'active', source: 'admin', author: 'admin', createdAt: '2026-10-28T05:00:00+00:00', handlerVersion: '1', handlerHash: hashHandler, runId: 'run-one', active: true, previous: false }],
      });
    }
    if (url === '/api/v1/rita/algorithms/rita.client.engineering.beam/versions') {
      return response({ algorithmId: client.id, activeVersion: null, previousVersion: null, generation: 0, handlerVersion: '1', handlerHash: hashHandler, items: [] });
    }
    throw new Error(`Неожиданный запрос: ${method} ${url}`);
  };
};

const settingsFixture = () => ({
  key: 'top_k', value: 3, type: 'integer', min: 1, max: 100, description: 'Сколько вариантов оставлять.',
  source: 'rita_param', revision: 0, actor: null, updatedAt: null,
});

test('Экран каталога: список, поиск, среда, карточка, версии, источники, настройки и клавиатура', async () => {
  const doc = createDocument();
  const { panel, container } = createPanel(doc);
  doc.nodes.admAlgorithms = container;
  const requests = [];
  const previous = { document: globalThis.document, fetch: globalThis.fetch };
  try {
    globalThis.document = doc;
    globalThis.fetch = makeFetch(requests, { settings: settingsFixture() });

    await import('../../Rita/js/admin-algorithms.mjs?screen=1');
    await waitFor(() => container.querySelectorAll('.adm-catalog__item').length === 2, 'список алгоритмов');

    assert.equal(panel.hidden, false, 'раздел показан после загрузки каталога');
    assert.match(container.textContent, /Зарегистрировано алгоритмов: 2\./);
    assert.match(container.textContent, /rita\.expression\.evaluate/);
    assert.match(container.textContent, /PHP \(сервер\)/);
    assert.match(container.textContent, /RitaExpression::evaluate/);
    assert.match(container.textContent, /активная версия: candidate-one \(поколение 2, совместима\)/);
    assert.match(container.textContent, /JavaScript \(клиент\)/);
    assert.match(container.textContent, /simplySupportedBeam/);
    assert.match(container.textContent, /нет активной версии/);

    const environment = container.querySelector('select');
    environment.value = 'javascript';
    await environment.dispatch('change');
    let items = container.querySelectorAll('.adm-catalog__item');
    assert.equal(items.length, 1);
    assert.equal(items[0].dataset.id, client.id);
    assert.match(container.textContent, /Показано 1 из 2 алгоритмов\./);

    environment.value = '';
    await environment.dispatch('change');
    const query = container.querySelector('input');
    query.value = 'beam javascript';
    await query.dispatch('input');
    items = container.querySelectorAll('.adm-catalog__item');
    assert.deepEqual(items.map((item) => item.dataset.id), [client.id]);

    query.value = 'beam php';
    await query.dispatch('input');
    assert.equal(container.querySelectorAll('.adm-catalog__item').length, 0);
    assert.match(container.textContent, /Ничего не найдено по заданным условиям\./);

    query.value = 'beam';
    const form = container.querySelector('form[role="search"]');
    await form.dispatch('reset');
    assert.equal(container.querySelectorAll('.adm-catalog__item').length, 2);
    assert.match(container.textContent, /Зарегистрировано алгоритмов: 2\./);

    items = container.querySelectorAll('.adm-catalog__item');
    items[0].focus();
    await items[0].dispatch('keydown', { key: 'ArrowDown' });
    assert.equal(doc.activeElement, items[1], 'стрелка вниз переводит фокус');
    await items[1].dispatch('keydown', { key: 'Home' });
    assert.equal(doc.activeElement, items[0], 'Home возвращает к первому');
    await items[0].dispatch('keydown', { key: 'End' });
    assert.equal(doc.activeElement, items[1], 'End переводит к последнему');

    const card = container.querySelector('#admAlgorithmCard');
    const clientButton = container.querySelectorAll('.adm-catalog__item').find((item) => item.dataset.id === client.id);
    await clientButton.click();
    assert.equal(card.hidden, false);
    assert.equal(card.focused, true);
    assert.match(card.textContent, /Загрузка карточки…/);
    await waitFor(() => card.textContent.includes('Сохранённых версий пока нет.'), 'карточка клиентского алгоритма');
    assert.match(card.textContent, /Предварительный расчёт балки/);
    assert.match(card.textContent, /Общий исходный код клиента/);
    assert.match(card.textContent, /Rita\/js\/rita-engineering\.mjs/);
    assert.match(card.textContent, new RegExp(hashClient));
    assert.match(card.textContent, /нет активной версии/);
    assert.match(card.textContent, /Зависимости rita\.expression\.evaluate \(версия 1\)/);

    const expressionButton = container.querySelectorAll('.adm-catalog__item').find((item) => item.dataset.id === expression.id);
    await expressionButton.click();
    await waitFor(() => card.textContent.includes('candidate-one · активна'), 'версии серверного алгоритма');
    assert.match(card.textContent, /активная версия: candidate-one \(поколение 2, совместима\)/);
    assert.match(card.textContent, new RegExp(hashVersion));
    assert.match(card.textContent, /прогон: run-one/);
    assert.match(card.textContent, /Источники/);
    assert.match(card.textContent, /Rita\/brain\/knowledge\/rules\/RitaExpression\.php/);
    assert.match(card.textContent, /Версии \(1\)/);

    const settingForm = container.querySelectorAll('form').find((node) => node.dataset.key === 'top_k');
    assert.ok(settingForm, 'настройка top_k показана');
    const input = settingForm.querySelector('input');
    assert.equal(input.value, '3');
    input.value = '5';
    await settingForm.dispatch('submit');
    assert.match(settingForm.textContent, /Сохранено: top_k = 5 \(ревизия 1\)\./);
    assert.match(settingForm.textContent, /источник: admin · ревизия: 1/);
    const puts = requests.filter((request) => request.method === 'PUT');
    assert.equal(puts.length, 1);
    assert.equal(puts[0].url, '/api/v1/rita/settings');
    assert.deepEqual(JSON.parse(puts[0].body), { key: 'top_k', value: 5, revision: 0 });

    input.value = '6';
    await settingForm.dispatch('submit');
    assert.match(settingForm.textContent, /Сохранено: top_k = 6 \(ревизия 2\)\./);
    assert.equal(requests.filter((request) => request.method === 'PUT').length, 2);
    assert.deepEqual(JSON.parse(requests.filter((request) => request.method === 'PUT')[1].body), { key: 'top_k', value: 6, revision: 1 });
  } finally {
    globalThis.document = previous.document;
    globalThis.fetch = previous.fetch;
  }
});

test('Экран каталога показывает ошибку загрузки и повтор, а без прав остаётся скрытым', async () => {
  const previous = { document: globalThis.document, fetch: globalThis.fetch };
  try {
    const failedDoc = createDocument();
    const failed = createPanel(failedDoc);
    failedDoc.nodes.admAlgorithms = failed.container;
    globalThis.document = failedDoc;
    globalThis.fetch = async () => response({ detail: 'База временно недоступна.' }, 500);

    await import('../../Rita/js/admin-algorithms.mjs?screen=error');
    await waitFor(() => failed.container.textContent.includes('Не удалось загрузить каталог алгоритмов'), 'ошибка каталога');
    assert.equal(failed.panel.hidden, false, 'ошибку видно администратору');
    assert.match(failed.container.textContent, /База временно недоступна\./);
    assert.equal(failed.container.querySelector('.adm-alert').getAttribute('role'), 'alert');
    assert.ok(failed.container.querySelectorAll('button').some((button) => button.textContent === 'Повторить загрузку'));

    const forbiddenDoc = createDocument();
    const forbidden = createPanel(forbiddenDoc);
    forbiddenDoc.nodes.admAlgorithms = forbidden.container;
    globalThis.document = forbiddenDoc;
    globalThis.fetch = async () => response({ detail: 'Только администратору.' }, 403);

    await import('../../Rita/js/admin-algorithms.mjs?screen=forbidden');
    await tick();
    await tick();
    assert.equal(forbidden.panel.hidden, true, 'раздел не открывается без прав');
    assert.equal(forbidden.container.textContent, '');

    const partialDoc = createDocument();
    const partial = createPanel(partialDoc);
    partialDoc.nodes.admAlgorithms = partial.container;
    globalThis.document = partialDoc;
    globalThis.fetch = async (url) => {
      if (url === '/api/v1/rita/algorithms') return response({ items: [expression, client] });
      if (url === '/api/v1/rita/settings') return response({ detail: 'Настройки недоступны.' }, 500);
      if (url.endsWith('/active') && url.includes('rita.expression.evaluate')) return response({ detail: 'Сервер лёг.' }, 500);
      if (url.endsWith('/active')) return response({ algorithmId: client.id, active: false, compatible: false, version: null, generation: 0 });
      throw new Error(`Неожиданный запрос: ${url}`);
    };

    await import('../../Rita/js/admin-algorithms.mjs?screen=partial');
    await waitFor(() => partial.container.querySelectorAll('.adm-catalog__item').length === 2, 'частично загруженный экран');
    assert.equal(partial.panel.hidden, false);
    assert.match(partial.container.textContent, /активная версия: ошибка загрузки \(Сервер лёг\.\)/);
    assert.match(partial.container.textContent, /Настройки недоступны: Настройки недоступны\./);
    assert.ok(partial.container.querySelectorAll('button').some((button) => button.textContent === 'Повторить'), 'ошибку настроек можно повторить');
  } finally {
    globalThis.document = previous.document;
    globalThis.fetch = previous.fetch;
  }
});

test('Раздел каталога подключён к странице, прежние разделы и стили сохранены', () => {
  const html = readFileSync(new URL('../../web/admin.html', import.meta.url), 'utf8');
  const css = readFileSync(new URL('../../web/admin/admin.css', import.meta.url), 'utf8');
  assert.match(html, /data-adm-view="algorithms"/);
  assert.match(html, /id="admAlgorithmsPanel"[^>]*data-adm-panel="algorithms"/);
  assert.match(html, /id="admAlgorithms"/);
  assert.match(html, /id="admAlgorithmHistory"/);
  assert.match(html, /Rita\/js\/admin-algorithms\.mjs/);
  for (const id of ['admStats', 'admPeople', 'admModerators', 'admProvider', 'admDesign', 'admSessions', 'admLimits', 'admWorks', 'admAI']) {
    if (id === 'admAI') assert.match(html, /id="admAi"/);
    else assert.match(html, new RegExp(`id="${id}"`));
  }
  assert.match(css, /\.adm-catalog__item:focus-visible/);
  assert.match(css, /\.adm-catalog__card:focus-visible/);
});

test('Экран не исполняет код из данных и объявляет изменения для клавиатуры и чтения с экрана', () => {
  const source = readFileSync(new URL('../../Rita/js/admin-algorithms.mjs', import.meta.url), 'utf8');
  assert.doesNotMatch(source, /\beval\s*\(/);
  assert.doesNotMatch(source, /new Function/);
  assert.doesNotMatch(source, /innerHTML/);
  assert.match(source, /textContent/);
  assert.match(source, /aria-live/);
  assert.match(source, /aria-controls/);
  assert.match(source, /ArrowDown/);
  assert.match(source, /tabIndex = -1/);
  assert.match(source, /scrollIntoView/);
});
