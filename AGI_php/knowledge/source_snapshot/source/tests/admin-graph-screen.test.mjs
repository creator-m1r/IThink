// Экран графа: цикл, поиск, отдельный узел, фильтр среды, происхождение и переход в настоящую карточку.
// Данные — ответы маршрутов GET /dependencies и GET /algorithms; статической демонстрации нет.
import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { createDocument, createPanel, waitFor, tick } from './fake-admin-dom.mjs';
import { buildForest, detectCycles, filterGraph, matchesNode } from '../../Rita/js/admin-graph.mjs';

const algorithm = (id, environment, hash) => ({
  key: `algorithm:${id}@1`, kind: 'algorithm', id, version: '1', source: 'trusted-catalog',
  state: 'registered', sourceHash: hash, environment,
});

const assess = algorithm('rita.engineer.assess', 'php', 'a'.repeat(64));
const evaluate = algorithm('rita.expression.evaluate', 'php', 'b'.repeat(64));
const product = algorithm('rita.client.engineering.product-load', 'javascript', 'c'.repeat(64));
const beam = algorithm('rita.client.engineering.beam', 'javascript', 'd'.repeat(64));
const cycleX = algorithm('x', 'php', 'e'.repeat(64));
const cycleY = algorithm('y', 'php', 'f'.repeat(64));
const selfLoop = algorithm('self', 'php', '1'.repeat(64));
const broken = algorithm('broken', 'php', '2'.repeat(64));
const setting = { key: 'setting:top_k', kind: 'setting', id: 'top_k', source: 'rita_param', revision: 1 };

const edge = (from, to) => ({ from, to, type: 'depends_on', source: 'trusted-catalog' });

const graphFixture = () => ({
  format: 'rita-dependency-graph/1',
  nodes: [assess, evaluate, product, beam, cycleX, cycleY, selfLoop, broken, setting].map((node) => ({ ...node })),
  edges: [
    edge(assess.key, evaluate.key),
    edge(product.key, beam.key),
    edge(cycleX.key, cycleY.key),
    edge(cycleY.key, cycleX.key),
    edge(selfLoop.key, selfLoop.key),
  ],
  cycles: [[cycleX.key, cycleY.key], [selfLoop.key]],
  missingDependencies: [edge(broken.key, 'algorithm:absent@1')],
});

test('Граф: цикл, поиск с зависимостями, отдельный узел и фильтр среды', () => {
  const full = filterGraph(graphFixture());
  assert.deepEqual(detectCycles(full.nodes, full.edges), [[cycleX.key, cycleY.key], [selfLoop.key]]);
  assert.deepEqual(full.cycles, [[cycleX.key, cycleY.key], [selfLoop.key]], 'цикл и петля найдены в полном графе');
  assert.deepEqual(full.missingDependencies, [edge(broken.key, 'algorithm:absent@1')]);

  const javascript = filterGraph(graphFixture(), { environment: 'javascript' });
  assert.deepEqual(javascript.nodes.map((node) => node.id), [
    'rita.client.engineering.product-load', 'rita.client.engineering.beam',
  ]);
  assert.deepEqual(javascript.edges, [edge(product.key, beam.key)], 'зависимость остаётся внутри среды');
  assert.deepEqual(javascript.cycles, []);
  assert.deepEqual(javascript.missingDependencies, []);

  const found = filterGraph(graphFixture(), { query: 'ASSESS' });
  assert.deepEqual(found.nodes.map((node) => node.key), [assess.key, evaluate.key], 'поиск оставляет транзитивные зависимости');
  assert.deepEqual(found.edges, [edge(assess.key, evaluate.key)]);

  const alone = filterGraph(graphFixture(), { query: 'beam' });
  assert.deepEqual(alone.nodes.map((node) => node.key), [beam.key], 'отдельный узел без потребителя');
  assert.deepEqual(alone.edges, []);
  const aloneForest = buildForest(alone);
  assert.equal(aloneForest.roots.length, 1);
  assert.equal(aloneForest.roots[0].cyclic, false);
  assert.deepEqual(aloneForest.roots[0].children, []);

  const byHash = filterGraph(graphFixture(), { query: 'd'.repeat(12) });
  assert.deepEqual(byHash.nodes.map((node) => node.key), [beam.key], 'поиск по отпечатку файла');
  assert.equal(matchesNode(setting, ['top_k', 'ревизия']), true);
  assert.equal(matchesNode(setting, ['top_k', 'php']), false);
});

test('Лес графа: цикл одной ветвью, отдельный узел и отсутствующая зависимость', () => {
  const forest = buildForest(filterGraph(graphFixture()));
  const cyclic = forest.components.find((component) => component.cyclic && component.nodes.length === 2);
  assert.ok(cyclic, 'цикл собран в одну компоненту');
  assert.deepEqual(cyclic.nodes.map((node) => node.id), ['x', 'y']);
  const single = forest.components.find((component) => !component.cyclic && component.nodes[0].id === 'broken');
  assert.deepEqual(single.missing.map((item) => item.to), ['algorithm:absent@1']);
  const settingNode = forest.components.find((component) => component.nodes[0].key === setting.key);
  assert.equal(settingNode.nodes[0].revision, 1);
  assert.deepEqual(settingNode.children, []);
  assert.equal(forest.roots.some((component) => component.nodes[0].id === 'self'), true, 'петля — корень без входа');
});

const catalogItem = (node) => ({
  id: node.id, type: 'calculation', purpose: node.id === assess.id ? 'Проверка изделия по правилам.' : 'Вычисление.',
  location: `server/${node.id}.php`, handler: 'handler', version: '1', environment: node.environment,
  origin: 'Исходный код сервера', state: 'registered', inputs: 'вход', output: 'выход', limitations: 'нет',
  dependencies: [], sourceHash: node.sourceHash,
});

const response = (body, status = 200) => ({ ok: status >= 200 && status < 300, status, json: async () => body });

const makeFetch = (requests) => async (url, options = {}) => {
  const method = options.method || 'GET';
  requests.push({ url, method });
  if (url === '/api/v1/rita/algorithms') return response({ items: [catalogItem(assess), catalogItem(beam)] });
  if (url === '/api/v1/rita/settings') return response({ items: [setting] });
  if (url.endsWith('/active')) {
    const id = url.split('/').at(-2);
    return response({ algorithmId: id, active: false, compatible: false, version: null, generation: 0, previousVersion: null });
  }
  if (url === '/api/v1/rita/dependencies') return response(graphFixture());
  if (url === `/api/v1/rita/dependencies?id=${encodeURIComponent(assess.key)}`) {
    return response({
      format: 'rita-dependency-graph/1', nodes: [assess, evaluate], edges: [edge(assess.key, evaluate.key)],
      cycles: [], missingDependencies: [],
    });
  }
  if (url === `/api/v1/rita/algorithms/${assess.id}`) return response(catalogItem(assess));
  if (url === `/api/v1/rita/algorithms/${assess.id}/versions`) {
    return response({ algorithmId: assess.id, activeVersion: null, previousVersion: null, generation: 0, items: [] });
  }
  throw new Error(`Неожиданный запрос: ${method} ${url}`);
};

test('Экран графа: легенда, происхождение, фильтр, поиск, отдельный узел и переход в карточку', async () => {
  const doc = createDocument();
  const catalog = createPanel(doc);
  const graph = createPanel(doc, { containerId: 'admGraph' });
  doc.nodes.admAlgorithms = catalog.container;
  doc.nodes.admGraph = graph.container;
  const requests = [];
  const previous = { document: globalThis.document, fetch: globalThis.fetch };
  try {
    globalThis.document = doc;
    globalThis.fetch = makeFetch(requests);

    await import('../../Rita/js/admin-algorithms.mjs?graph-catalog=1');
    await waitFor(() => catalog.container.querySelectorAll('.adm-catalog__item').length === 2, 'каталог');
    await import('../../Rita/js/admin-graph.mjs?graph-screen=1');
    await waitFor(() => graph.container.querySelectorAll('.adm-graph__node').length >= 9, 'дерево графа');

    assert.equal(graph.panel.hidden, false, 'раздел показан администратору');
    assert.match(graph.container.textContent, /Условные обозначения/);
    assert.match(graph.container.textContent, /алгоритм PHP \(сервер\)/);
    assert.match(graph.container.textContent, /алгоритм JavaScript \(клиент\)/);
    assert.match(graph.container.textContent, /цикл взаимных зависимостей/);
    assert.match(graph.container.textContent, /отсутствующая объявленная зависимость/);
    assert.match(graph.container.textContent, /происхождение: доверенный каталог/);
    assert.match(graph.container.textContent, new RegExp(assess.sourceHash));
    assert.match(graph.container.textContent, /настройка: top_k/);
    assert.match(graph.container.textContent, /ревизия 1/);
    assert.match(graph.container.textContent, /Цикл из 2 узл\.: x → y/);
    assert.match(graph.container.textContent, /Отсутствующая зависимость: algorithm:absent@1/);
    assert.match(graph.container.textContent, /Узлов: 9, зависимостей: 5/);

    const environment = graph.container.querySelector('select');
    assert.deepEqual(environment.querySelectorAll('option').map((option) => option.value).sort(), ['', 'javascript', 'php']);
    environment.value = 'javascript';
    await environment.dispatch('change');
    assert.equal(graph.container.querySelectorAll('.adm-graph__node').length, 2);
    assert.match(graph.container.textContent, /Показано 2 из 9 узлов/);
    assert.match(graph.container.textContent, /rita\.client\.engineering\.product-load/);
    assert.doesNotMatch(graph.container.textContent, /rita\.engineer\.assess/);
    assert.doesNotMatch(graph.container.textContent, /Цикл из/);

    environment.value = '';
    await environment.dispatch('change');
    const query = graph.container.querySelector('input');
    query.value = 'ASSESS';
    await query.dispatch('input');
    assert.match(graph.container.textContent, /Показано 2 из 9 узлов/);
    assert.match(graph.container.textContent, /rita\.expression\.evaluate/, 'транзитивная зависимость показана');

    query.value = 'beam';
    await query.dispatch('input');
    assert.equal(graph.container.querySelectorAll('.adm-graph__node').length, 1, 'отдельный узел');
    assert.equal(graph.container.querySelectorAll('.adm-graph__children').length, 0);

    query.value = 'assess';
    await query.dispatch('input');
    const assessNode = graph.container.querySelectorAll('.adm-graph__node').find((node) => node.dataset.key === assess.key);
    assert.ok(assessNode);
    const only = assessNode.querySelectorAll('button').find((button) => button.textContent === 'Только этот узел');
    await only.click();
    await waitFor(() => graph.container.textContent.includes('Отдельный узел: rita.engineer.assess'), 'фокус на узле');
    assert.ok(requests.some((request) => request.url === `/api/v1/rita/dependencies?id=${encodeURIComponent(assess.key)}`), 'настоящий маршрут отдельного узла');
    assert.equal(graph.container.querySelectorAll('.adm-graph__node').length, 2);
    assert.match(graph.container.textContent, /Показаны его транзитивные зависимости/);

    const reset = graph.container.querySelectorAll('button').find((button) => button.textContent === 'Показать весь граф');
    await reset.click();
    assert.match(graph.container.textContent, /Показано 2 из 9 узлов/, 'сброс фокуса сохраняет условия поиска');

    query.value = '';
    await query.dispatch('input');
    assert.match(graph.container.textContent, /Узлов: 9, зависимостей: 5/);
    const cardSource = graph.container.querySelectorAll('.adm-graph__node').find((node) => node.dataset.key === assess.key);
    const openCard = cardSource.querySelectorAll('button').find((button) => button.textContent === 'Открыть карточку');
    await openCard.click();
    await waitFor(() => catalog.container.querySelector('#admAlgorithmCard')?.textContent.includes('Проверка изделия по правилам.'), 'карточка каталога');
    assert.ok(requests.some((request) => request.url === `/api/v1/rita/algorithms/${assess.id}`), 'карточка запрошена у сервера');
    assert.match(cardSource.textContent, /Карточка открыта в каталоге алгоритмов\./);
  } finally {
    globalThis.document = previous.document;
    globalThis.fetch = previous.fetch;
  }
});

test('Экран графа: ошибка загрузки с повтором и скрытие без прав', async () => {
  const previous = { document: globalThis.document, fetch: globalThis.fetch };
  try {
    const failedDoc = createDocument();
    const failed = createPanel(failedDoc, { containerId: 'admGraph' });
    failedDoc.nodes.admGraph = failed.container;
    globalThis.document = failedDoc;
    globalThis.fetch = async () => response({ detail: 'Граф временно недоступен.' }, 500);

    await import('../../Rita/js/admin-graph.mjs?graph-screen=error');
    await waitFor(() => failed.container.textContent.includes('Не удалось загрузить граф зависимостей'), 'ошибка графа');
    assert.equal(failed.panel.hidden, false);
    assert.equal(failed.container.querySelector('.adm-alert').getAttribute('role'), 'alert');
    assert.ok(failed.container.querySelectorAll('button').some((button) => button.textContent === 'Повторить загрузку'));

    const forbiddenDoc = createDocument();
    const forbidden = createPanel(forbiddenDoc, { containerId: 'admGraph' });
    forbiddenDoc.nodes.admGraph = forbidden.container;
    globalThis.document = forbiddenDoc;
    globalThis.fetch = async () => response({ detail: 'Только администратору.' }, 403);

    await import('../../Rita/js/admin-graph.mjs?graph-screen=forbidden');
    await tick();
    await tick();
    assert.equal(forbidden.panel.hidden, true, 'без прав раздел не открывается');
    assert.equal(forbidden.container.textContent, '');
  } finally {
    globalThis.document = previous.document;
    globalThis.fetch = previous.fetch;
  }
});

test('Граф подключён к странице и не содержит статической демонстрации', () => {
  const html = readFileSync(new URL('../../web/admin.html', import.meta.url), 'utf8');
  const css = readFileSync(new URL('../../web/admin/admin.css', import.meta.url), 'utf8');
  const source = readFileSync(new URL('../../Rita/js/admin-graph.mjs', import.meta.url), 'utf8');
  assert.match(html, /id="admAlgorithmsPanel"[^>]*data-adm-panel="algorithms"/);
  assert.match(html, /id="admGraph"[^>]*aria-labelledby="admGraphTitle"/);
  assert.match(html, /Rita\/js\/admin-graph\.mjs/);
  assert.match(source, /\/dependencies/);
  assert.match(source, /aria-live/);
  assert.match(source, /цикл/i);
  assert.doesNotMatch(source, /\beval\s*\(/);
  assert.doesNotMatch(source, /new Function/);
  assert.doesNotMatch(source, /innerHTML/);
  assert.doesNotMatch(source, /rita\.engineer\.assess/);
  assert.match(css, /\.adm-graph__node/);
  assert.match(css, /\.adm-graph__node button:focus-visible/);
  assert.match(css, /\.adm-graph__legend/);
});
