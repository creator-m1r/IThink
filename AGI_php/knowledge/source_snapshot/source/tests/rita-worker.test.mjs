// Исполнитель задач Риты на Node (Rita/tools/worker.mjs): база задач приложения без самого приложения — задача из
// командной строки доходит до итога, дерево хода — в той же базе; два исполнителя одну задачу не берут.
import test from 'node:test';
import assert from 'node:assert/strict';
import * as sqlite from 'node:sqlite';
import { execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { createTaskDb } from '../../ai-cad-desktop/shell/rita-tasks.mjs';
import { sqliteTaskStore, createWorker, signIn } from '../../Rita/tools/worker.mjs';
import { newTask } from '../../Rita/js/rita-auto.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

test('worker.mjs --db: задача из командной строки — до итога, дерево в базе приложения', { timeout: 60000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-worker-'));
  try {
    const file = path.join(dir, 'rita-tasks.sqlite');
    const out = execFileSync(process.execPath, ['Rita/tools/worker.mjs', '--db', file, '--no-model', '--no-research', '--once', '--executor', 'test-node', '--task', 'Стол 1200×700, высота 750'], { cwd: root, encoding: 'utf8' });
    assert.match(out, /поставлена задача/);
    assert.match(out, /✓ Стол 1200×700, высота 750 — done, лучший — счёт/);
    const db = createTaskDb({ file, sqlite });
    const [t] = db.list();
    assert.equal(t.status, 'done');
    assert.equal(t.executor, 'test-node');
    const g = db.get(t.id);
    assert.equal(g.nodes[0].kind, 'intake');
    assert.ok(g.nodes.some((n) => n.kind === 'result'));
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('два исполнителя у одной базы: задачу берёт один; своя начатая — после перезапуска', async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-worker-'));
  try {
    const file = path.join(dir, 'rita-tasks.sqlite');
    const a = sqliteTaskStore(createTaskDb({ file, sqlite })), b = sqliteTaskStore(createTaskDb({ file, sqlite }));
    const t = await a.create(newTask('Стеллаж 900×300×1800'));
    assert.equal((await a.claim('page')).id, t.id);
    assert.equal(await b.claim('node'), null, 'взятую не берёт другой');
    assert.equal((await a.claim('page')).id, t.id, 'своя начатая — снова ему');
    const w = createWorker({ store: b, executor: 'node' });
    assert.equal(await w.tick(), null);
    await a.update(t.id, { status: 'queued', executor: null });
    assert.equal((await w.tick()).status, 'done');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('вход на сайт: сессия из окружения как есть, без данных — понятная ошибка', async () => {
  assert.equal(await signIn('http://x', { cookie: 'mir_session=abc; Path=/' }), 'mir_session=abc');
  await assert.rejects(signIn('http://x', {}), /MIR_COOKIE или MIR_EMAIL/);
  const fake = async () => ({ ok: true, headers: { get: () => 'mir_session=xyz; HttpOnly' } });
  assert.equal(await signIn('http://x', { email: 'a@b', password: 'p', fetchImpl: fake }), 'mir_session=xyz');
});
