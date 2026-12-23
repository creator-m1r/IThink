// Ячейки памяти Риты в панели администратора (Rita/js/admin-cells.mjs, маршруты /api/v1/rita/cell*): настоящий
// PHP-сервер, SQLite, вход по ролям. Руководитель центра видит ячейку, но не правит; заказчик и гость не видят раздела;
// администратор проходит весь круг на экране: ячейка из следа → правка с повтором ответа → журнал → отмена.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';
import { FakeNode, createDocument } from './fake-admin-dom.mjs';
import { mountCells, parseValue, changeText, replaySummary } from '../js/admin-cells.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const A = 'rita_relation:obj:table|has_part|obj:leg';
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };

test('значение поля из формы и тексты экрана', () => {
  assert.equal(parseValue('3'), 3);
  assert.equal(parseValue('-12'), -12);
  assert.equal(parseValue('null'), null);
  assert.equal(parseValue('три'), 'три');
  assert.equal(changeText({ fields: [{ field: 'qty', before: 4, after: 3 }] }), 'qty: 4 → 3');
  assert.match(replaySummary([{ same: false }, { same: true }]), /изменилось: 1/);
  assert.match(replaySummary([]), /повторять нечего/);
});

test('раздел «Ячейки памяти Риты»: права, правка с повтором, журнал, отмена — на настоящем сервере', { timeout: 300000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-cells-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1',
    MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite'), RITA_DB_DSN: 'sqlite:' + path.join(temp, 'brain.sqlite'), RITA_MEMORY_DIR: path.join(temp, 'memory') };
  let server;
  const jar = {};
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const users = { admin: 'SUPER_ADMIN', director: 'CENTER_DIRECTOR', customer: 'CUSTOMER' };
    for (const [who, role] of Object.entries(users)) {
      execFileSync('php', ['scripts/create-admin.php', `--email=${who}-cells@mir.test`, `--name=${who}`, `--roles=${role}`, `--password=Cells-${who}-123!`], { cwd: root, env, stdio: 'ignore' });
    }
    const port = await freePort();
    const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env, stdio: ['ignore', 'ignore', 'pipe'] });
    for (let i = 0; i < 200 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); i++) await new Promise((r) => setTimeout(r, 50));

    // fetch от лица пользователя: экран зовёт относительные адреса, куки — из входа.
    const fetchAs = (who) => async (url, options = {}) => {
      const response = await fetch(base + url, { ...options, headers: { ...(options.headers || {}), ...(who && jar[who] ? { Cookie: jar[who] } : {}) } });
      const cookie = response.headers.get('set-cookie');
      if (who && cookie && cookie.startsWith('mir_session=')) jar[who] = cookie.split(';')[0];
      return response;
    };
    const call = async (who, method, route, body) => {
      const r = await fetchAs(who)('/api/v1' + route, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', Accept: 'application/json' },
        body: body === undefined ? undefined : JSON.stringify(body) });
      return { status: r.status, body: await r.json().catch(() => null) };
    };
    for (const who of Object.keys(users)) assert.equal((await call(who, 'POST', '/auth/login', { email: `${who}-cells@mir.test`, password: `Cells-${who}-123!` })).status, 200);

    const asked = await call(null, 'POST', '/rita/think', { session: 'adm1', text: 'Сколько ножек у стола?', now: '14:00' });
    assert.match(asked.body.reply, /^Обычно у стола 4 ножки\./);

    // Права: гость и заказчик не видят, руководитель видит, но не правит.
    assert.ok([401, 403].includes((await call(null, 'GET', '/rita/cell/log')).status));
    assert.equal((await call('customer', 'GET', '/rita/cell/log')).status, 403);
    const seen = await call('director', 'GET', `/rita/cell?address=${encodeURIComponent(A)}`);
    assert.equal(seen.status, 200);
    assert.equal(seen.body.row.qty, 4);
    assert.ok(seen.body.fields.includes('qty') && !seen.body.fields.includes('subj'), 'правятся только поля вне ключа');
    assert.equal(seen.body.readers[0].input, 'Сколько ножек у стола?');
    assert.equal((await call('director', 'POST', '/rita/cell/edit', { address: A, set: { qty: 2 }, reason: 'нет права' })).status, 403);
    assert.equal((await call('admin', 'POST', '/rita/cell/edit', { address: 'rita_episode:adm1|1', set: { reply: 'x' }, reason: 'x' })).status, 422);
    assert.equal((await call('admin', 'PUT', '/rita/cell/edit', {})).status, 405);

    // Экран администратора на поддельном DOM.
    const ids = ['admCells', 'admCellsFind', 'admCellsAddress', 'admCellsMsg', 'admCellsCard', 'admCellsEdit', 'admCellsField',
      'admCellsValue', 'admCellsReason', 'admCellsReplay', 'admCellsResult', 'admCellsLog'];
    const nodes = {};
    const doc = createDocument(nodes);
    for (const id of ids) { nodes[id] = new FakeNode(id === 'admCells' ? 'section' : 'div', doc); nodes[id].id = id; }
    nodes.admCells.hidden = true;
    nodes.admCellsEdit.hidden = true;
    const screen = mountCells({ doc, fetchImpl: fetchAs('admin') });
    await screen.loadLog();
    assert.equal(nodes.admCells.hidden, false, 'администратору раздел виден');
    assert.match(nodes.admCellsLog.textContent, /Правок пока не было/);

    await screen.show(A);
    assert.equal(nodes.admCellsEdit.hidden, false);
    assert.match(nodes.admCellsCard.textContent, /qty 4/);
    assert.match(nodes.admCellsCard.textContent, /Сколько ножек у стола\?/, 'кто читал ячейку');
    assert.match(nodes.admCellsCard.textContent, /Rita\/kb\/82-brain-world\.sql:\d+/, 'где в SQL-ветке');
    nodes.admCellsField.value = 'qty';
    nodes.admCellsValue.value = '3';
    nodes.admCellsReason.value = 'у этого стола три ножки';
    nodes.admCellsReplay.checked = true;
    const edited = await screen.edit();
    assert.ok(edited?.rev, nodes.admCellsMsg.textContent);
    assert.match(nodes.admCellsResult.textContent, /qty: 4 → 3/);
    assert.match(nodes.admCellsResult.textContent, /стало: Обычно у стола 3 ножки\./, 'повтор ответа на исправленной памяти');
    assert.match(nodes.admCellsCard.textContent, /qty 3/, 'карточка перечитана');
    assert.match(nodes.admCellsLog.textContent, /qty: 4 → 3/);
    assert.match(nodes.admCellsLog.textContent, /user:usr_[0-9a-f]+/, 'автор правки — вошедший администратор');

    const undoButton = nodes.admCellsLog.querySelectorAll('button')[0];
    assert.equal(undoButton.dataset.rev, edited.rev);
    await undoButton.click();
    for (let i = 0; i < 400 && !/Отмена/.test(nodes.admCellsResult.textContent); i++) await new Promise((r) => setTimeout(r, 25));
    assert.match(nodes.admCellsResult.textContent, /стало: Обычно у стола 4 ножки\./, 'после отмены — прежний ответ');
    for (let i = 0; i < 400 && !/qty 4/.test(nodes.admCellsCard.textContent); i++) await new Promise((r) => setTimeout(r, 25));
    assert.match(nodes.admCellsCard.textContent, /qty 4/);
    assert.match(nodes.admCellsLog.textContent, /отменена/);
    assert.equal((await call('admin', 'POST', '/rita/cell/undo', { rev: edited.rev })).status, 422, 'повторная отмена отвергается');

    // Заказчику раздел не показывается.
    const nodes2 = {};
    const doc2 = createDocument(nodes2);
    for (const id of ids) { nodes2[id] = new FakeNode('div', doc2); nodes2[id].id = id; }
    nodes2.admCells.hidden = true;
    await mountCells({ doc: doc2, fetchImpl: fetchAs('customer') }).loadLog();
    assert.equal(nodes2.admCells.hidden, true, 'заказчику раздел скрыт');
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
