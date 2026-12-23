// Административная история версий: список версий, журнал и кнопка контролируемого отката.
import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';

class FakeNode {
  constructor(tag) {
    this.tag = tag;
    this.children = [];
    this.text = '';
    this.className = '';
    this.disabled = false;
    this.listeners = {};
  }
  set textContent(value) { this.text = String(value); this.children = []; }
  get textContent() { return [this.text, ...this.children.map((child) => child.textContent)].filter(Boolean).join(' '); }
  append(...nodes) { this.children.push(...nodes); }
  replaceChildren(...nodes) { this.children = nodes; }
  addEventListener(type, handler) { (this.listeners[type] ||= []).push(handler); }
}

const walk = (node, visit) => {
  visit(node);
  for (const child of node.children) walk(child, visit);
};

const tick = () => new Promise((resolve) => setTimeout(resolve, 0));
const waitFor = async (check, label) => {
  for (let i = 0; i < 100; i++) {
    const value = check();
    if (value) return value;
    await tick();
  }
  throw new Error(`Не дождались: ${label}`);
};

test('История версий показывает версии и журнал, кнопка отката вызывает настоящий маршрут', async () => {
  const container = new FakeNode('div');
  const requests = [];
  let rolledBack = false;
  const algorithm = 'rita.expression.evaluate';
  const hashOne = 'a'.repeat(64), hashTwo = 'b'.repeat(64);
  const versions = () => ({
    algorithmId: algorithm,
    activeVersion: rolledBack ? 'candidate-one' : 'candidate-two',
    previousVersion: rolledBack ? 'candidate-two' : 'candidate-one',
    generation: rolledBack ? 3 : 2,
    items: [
      { version: 'candidate-one', state: rolledBack ? 'active' : 'approved', author: 'admin', createdAt: '2026-10-28T05:00:00+00:00', hash: hashOne, handlerVersion: '1', runId: 'run-one', active: rolledBack, previous: !rolledBack },
      { version: 'candidate-two', state: rolledBack ? 'approved' : 'active', author: 'admin', createdAt: '2026-10-28T05:01:00+00:00', hash: hashTwo, handlerVersion: '1', runId: 'run-two', active: !rolledBack, previous: rolledBack },
    ],
  });
  const history = () => ({
    algorithmId: algorithm,
    total: rolledBack ? 4 : 3,
    limit: 20,
    returned: rolledBack ? 4 : 3,
    items: [
      ...(rolledBack ? [{ id: 'e4', action: 'rollback', version: 'candidate-one', actor: 'admin', occurredAt: '2026-10-28T05:03:00.000001+00:00', detail: { fromVersion: 'candidate-two', toVersion: 'candidate-one', generation: 3 } }] : []),
      { id: 'e3', action: 'activate', version: 'candidate-two', actor: 'admin', occurredAt: '2026-10-28T05:02:00+00:00', detail: { generation: 2 } },
      { id: 'e2', action: 'approve', version: 'candidate-two', actor: 'admin', occurredAt: '2026-10-28T05:01:30+00:00', detail: {} },
      { id: 'e1', action: 'prepare', version: 'candidate-two', actor: 'admin', occurredAt: '2026-10-28T05:01:00+00:00', detail: {} },
    ],
  });

  const previousDocument = globalThis.document, previousFetch = globalThis.fetch;
  try {
    globalThis.document = { getElementById: (id) => id === 'admAlgorithmHistory' ? container : null, createElement: (tag) => new FakeNode(tag) };
    globalThis.fetch = async (url, options = {}) => {
      requests.push({ url, method: options.method || 'GET', body: options.body });
      if (url === '/api/v1/rita/algorithms') return { ok: true, json: async () => ({ items: [{ id: algorithm, purpose: 'Выражения' }] }) };
      if (url === `/api/v1/rita/algorithms/${algorithm}/versions`) return { ok: true, json: async () => versions() };
      if (url === `/api/v1/rita/algorithms/${algorithm}/history?limit=20`) return { ok: true, json: async () => history() };
      if (url === `/api/v1/rita/algorithms/${algorithm}/rollback` && options.method === 'POST') {
        rolledBack = true;
        return { ok: true, json: async () => ({ algorithmId: algorithm, version: 'candidate-one', generation: 3, previousVersion: 'candidate-two' }) };
      }
      throw new Error(`Неожиданный запрос: ${options.method || 'GET'} ${url}`);
    };

    await import('../../Rita/js/admin-history.mjs');
    const button = await waitFor(() => {
      let found = null;
      walk(container, (node) => { if (node.tag === 'button' && node.textContent.includes('Откатить')) found = node; });
      return found && container.textContent.includes('Журнал действий') ? found : null;
    }, 'кнопка отката и журнал');

    assert.equal(button.disabled, false);
    assert.match(container.textContent, /candidate-one · подтверждена · предыдущая/);
    assert.match(container.textContent, /candidate-two · активна/);
    assert.match(container.textContent, /активация · candidate-two/);
    assert.match(container.textContent, /подготовка · candidate-two/);
    assert.match(container.textContent, new RegExp(hashOne));

    await button.listeners.click[0]();

    const rollbackRequest = requests.find((request) => request.method === 'POST');
    assert.equal(rollbackRequest.url, `/api/v1/rita/algorithms/${algorithm}/rollback`);
    assert.deepEqual(JSON.parse(rollbackRequest.body), { hash: hashOne });
    assert.match(container.textContent, /Откат выполнен: candidate-one, поколение 3/);
    assert.match(container.textContent, /candidate-one · активна/);
    assert.match(container.textContent, /candidate-two · подтверждена · предыдущая/);
    assert.match(container.textContent, /откат · candidate-one · admin с candidate-two на candidate-one, поколение 3/);
    assert.match(container.textContent, /Журнал действий \(4\)/);

    const html = readFileSync(new URL('../../web/admin.html', import.meta.url), 'utf8');
    assert.match(html, /Rita\/js\/admin-history\.mjs/);
    assert.match(html, /id="admAlgorithmHistory"/);
  } finally {
    globalThis.document = previousDocument;
    globalThis.fetch = previousFetch;
  }
});
