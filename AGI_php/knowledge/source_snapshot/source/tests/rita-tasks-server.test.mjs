// Автономная работа Риты на сервере (Rita/brain/api/RitaTasks.php): задача ставится на сайте, исполнитель на Node
// (rita-auto.mjs + createHttpTaskStore — тот же клиент, что у страницы) берёт её, работает на ядре и пишет дерево хода
// на сервер; человек видит дерево и итог, задачи разных людей не смешиваются, пустая очередь — 204.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';
import { createRita } from '../../Rita/js/rita.mjs';
import { createHttpTaskStore, createTaskExecutor, controlTask, noteTask } from '../../Rita/js/rita-auto.mjs';
import { resolveProduct } from '../../Rita/js/rita-engineer.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { dryRunPlan, describeModel } from '../../src/brep/ai/llm.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };
const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };

test('задачи Риты на сервере: постановка, исполнитель на Node, дерево хода, пауза, чужие задачи не видны', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-tasks-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));
    const login = async (name) => {
      const r = await fetch(base + '/api/v1/auth/register', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' },
        body: JSON.stringify({ name, email: `${name}-${Date.now()}@mir.test`, password: 'Rita-tasks-123!' }) });
      return r.headers.get('set-cookie').split(';')[0];
    };
    const vera = await login('vera'), ivan = await login('ivan');
    assert.equal((await fetch(base + '/api/v1/rita/tasks', { headers: { 'X-Requested-With': 'MIRApi' } })).status, 401, 'гостю — нет');
    const storeOf = (cookie) => createHttpTaskStore({ base: `${base}/api/v1/rita/tasks`, headers: { Cookie: cookie } });
    const vs = storeOf(vera), is = storeOf(ivan);

    // Вера ставит две задачи на сайте.
    const t1 = await vs.create({ text: 'Спроектируй стол для мастерской 1600×800, высота 750', limits: { variants: 12 } });
    const t2 = await vs.create({ text: 'Стеллаж для книг 900×300×1800', limits: { variants: 8 } });
    assert.equal(t1.status, 'queued');
    assert.deepEqual((await is.list()).map((t) => t.id), [], 'чужие задачи не видны');
    assert.equal(await is.get(t1.id), null);
    assert.equal(await is.claim('ivan-pc'), null, 'исполнитель Ивана задачи Веры не берёт');

    // Исполнитель Веры (Node, Rita/tools/worker.mjs делает то же) выполняет очередь.
    const rita = createRita(loadSnapshot());
    const ex = createTaskExecutor({ rita, store: vs, prepare, dryRun: dryRunPlan, describe: describeModel, resolveParams: (n) => resolveProduct(n, rita.kb)?.params ?? [] }, { executor: 'vera-pc' });
    assert.equal((await ex.tick()).status, 'done');
    assert.equal((await ex.tick()).status, 'done');
    assert.equal(await ex.tick(), null, 'очередь пуста — 204');

    const g = await vs.get(t1.id);
    assert.equal(g.task.status, 'done');
    assert.equal(g.task.executor, 'vera-pc');
    assert.ok(g.nodes.length >= 4);
    assert.equal(g.nodes[0].kind, 'intake');
    const result = g.nodes.find((n) => n.kind === 'result');
    assert.equal(result.parent, g.task.best.node);
    assert.match(g.task.result.rcl, /box name=столешница/);
    assert.ok(g.nodes.filter((n) => n.kind === 'variant').every((n) => typeof n.score === 'number'));
    const forged = await fetch(`${base}/api/v1/rita/tasks/${t1.id}`, { method: 'PATCH', headers: { Cookie: vera, 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' },
      body: JSON.stringify({ state: { forged: true }, executorToken: 'not-the-lease' }) });
    assert.equal(forged.status, 403, 'чужой lease не меняет состояние исполнителя');

    // Заметка человека и лёгкое чтение (исполнителю между вариантами — только статус и заметки).
    const note = await noteTask(vs, t1.id, 'толщина столешницы 30');
    assert.deepEqual((await vs.get(t1.id, { nodes: 'notes' })).nodes.map((n) => n.id), [note.id]);
    assert.deepEqual((await vs.get(t1.id, { nodes: 'none' })).nodes, []);
    // «Ещё варианты» законченной задачи — с той же точки; заметка — вариантом.
    assert.equal((await controlTask(vs, t1.id, 'resume', { more: 2 })).status, 'queued');
    assert.equal((await ex.tick()).status, 'done');
    assert.ok((await vs.get(t1.id)).nodes.some((n) => n.kind === 'variant' && n.parent === note.id));

    // Пауза и продолжение — статусом задачи.
    const t3 = await vs.create({ text: 'Стол 1200×700, высота 750' });
    assert.equal((await vs.update(t3.id, { status: 'paused' })).status, 'paused');
    assert.equal(await ex.tick(), null, 'на паузе — не берётся');
    await vs.update(t3.id, { status: 'queued' });
    assert.equal((await ex.tick()).status, 'done');
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
