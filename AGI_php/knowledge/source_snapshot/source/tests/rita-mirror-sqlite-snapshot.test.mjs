// Этап 16: согласованный снимок локальной базы опыта SQLite (WAL) на настоящем пути оболочки.
// Проверяются: открытая база и WAL, параллельная запись, перезапуск, восстановление без удаления
// оригинала, повтор, повреждение и запрет перезаписи без явного решения.
import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import { mkdtempSync } from './_tmp.mjs';
import os from 'node:os';
import path from 'node:path';
import { spawn, spawnSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import { DatabaseSync } from 'node:sqlite';
import * as sqlite from 'node:sqlite';
import { createJournalStore } from '../../ai-cad-desktop/shell/rita-journal.mjs';
import {
  DB_OBJECT, META_OBJECT, buildManifest, digest, openSnapshotStore, validateManifest,
} from '../../Rita/mirror/sqlite-snapshot.mjs';
import { validateManifest as validateBackupManifest, rootHash } from '../../Rita/mirror/backup.mjs';

const temp = (prefix) => mkdtempSync(path.join(os.tmpdir(), prefix));

function episode(n, { attempts = 1, fixes = 1 } = {}) {
  return {
    at: `2026-10-29T10:0${n}:00.000Z`, source: 'auto', focus: 'Построение основы', provider: 'local',
    model: 'gpt-oss:20b', request: `деталь ${n}`, outcome: 'built', ops: n, secs: 1.5,
    attempts: Array.from({ length: attempts }, (_, i) => ({
      n: i + 1, class: i ? 'geometry' : 'reference', category: i ? 'hole' : 'ref',
      error: i ? null : "unknown $from ref 'plate'", reply: '{"operations":[]}', thinking: 'рассуждение',
      fixes: Array.from({ length: fixes }, () => ({ kind: 'hole', class: 'geometry', op: 'write', from: 'a', to: 'b' })),
    })),
    rita: { mode: 'short', steps: [{ line: 1, text: 'основание', rcl: 'box 1', status: 'built' }] },
  };
}

function readDb(file) {
  const db = new DatabaseSync(file, { readOnly: true });
  try {
    return {
      integrity: db.prepare('PRAGMA integrity_check').all().map((row) => Object.values(row)[0]),
      journalMode: db.prepare('PRAGMA journal_mode').get().journal_mode,
      counts: Object.fromEntries(['episodes', 'attempts', 'fixes', 'rita_steps'].map((table) =>
        [table, db.prepare(`SELECT COUNT(*) AS n FROM ${table}`).get().n])),
      brokenEpisodes: db.prepare('SELECT COUNT(*) AS n FROM episodes e WHERE NOT EXISTS (SELECT 1 FROM attempts a WHERE a.episode_id = e.id)').get().n,
      brokenFixes: db.prepare('SELECT COUNT(*) AS n FROM episodes e WHERE NOT EXISTS (SELECT 1 FROM fixes f WHERE f.episode_id = e.id)').get().n,
      foreignKeys: db.prepare('PRAGMA foreign_key_check').all().length,
    };
  } finally { db.close(); }
}

function waitForLine(child, line, timeoutMs = 15000) {
  return new Promise((resolve, reject) => {
    let buffer = '';
    const timer = setTimeout(() => reject(new Error(`Не дождались ${line}`)), timeoutMs);
    child.stdout.on('data', (chunk) => {
      buffer += String(chunk);
      if (buffer.includes(line)) { clearTimeout(timer); resolve(); }
    });
    child.once('exit', (code) => { clearTimeout(timer); reject(new Error(`Писатель завершился раньше: ${code}`)); });
  });
}

test('manifest снимка совместим с договором rita-mirror/1 и ручным расчётом корневого хеша', () => {
  const bytes = Buffer.from('abc', 'utf8');
  const manifest = buildManifest({
    source: { id: 'desktop-experience', scope: 'desktop-memory', version: 'sqlite-schema-3' },
    revision: { epoch: 'e1', sequence: '5' },
    timestamp: '2026-10-29T10:00:00.000Z',
    objects: [{ id: 'sample', bytes }],
  });
  assert.equal(manifest.hash, `sha256:${createHash('sha256').update('sample 3 sha256:ba7816bf8f01cfea414140de5dae2223b00361a396177a9cb410ff61f20015ad\n').digest('hex')}`);
  assert.equal(rootHash(manifest.objects), manifest.hash);
  assert.equal(validateManifest(manifest, { sample: bytes }).ok, true);
  assert.equal(validateBackupManifest(manifest, { sample: bytes }).ok, true, 'тот же договор принимает снимок');
  assert.equal(validateManifest(manifest, { sample: Buffer.from('bad') }).code, 'payload-hash-mismatch');
  assert.equal(validateManifest(manifest, { sample: Buffer.from('abcd') }).code, 'payload-size-mismatch');
});

test('настоящий журнал: WAL, открытая база, снимок через VACUUM INTO, проверка и повтор', () => {
  const dir = temp('mir-sqlite-snapshot-');
  const dbFile = path.join(dir, 'rita-experience.sqlite');
  const storeDir = path.join(dir, 'snapshots');
  const store = createJournalStore({ file: path.join(dir, 'rita-journal.jsonl'), dbFile, sqlite });
  for (const n of [1, 2, 3]) store.append(episode(n));
  try {
    assert.deepEqual(store.counts(), { episodes: 3, attempts: 3, fixes: 3 });
    const live = new DatabaseSync(dbFile);
    assert.equal(live.prepare('PRAGMA journal_mode').get().journal_mode, 'wal', 'живая база переведена в WAL');
    live.close();
    assert.equal(fs.existsSync(`${dbFile}-wal`), true, 'незавершённый журнал WAL существует при открытой базе');

    const result = store.snapshot({ storeDir, actorId: 'tester', reason: 'проверка', timestamp: '2026-10-29T10:10:00.000Z' });
    assert.equal(result.ok, true, JSON.stringify(result));
    assert.equal(result.code, 'created');
    assert.equal(result.sequence, '3');
    assert.equal(result.journalMode, 'wal');
    assert.equal(result.snapshotJournalMode, 'delete');
    assert.deepEqual(result.counts, { attempts: 3, episodes: 3, fixes: 3, notes: 0, ratings: 0, rita_examples: 0, rita_steps: 3 });
    assert.equal(result.placement.independence, 'same-device', 'один носитель не выдаётся за независимый');
    assert.equal(result.checkpointBefore.busy, 0);
    assert.ok(result.checkpointBefore.log >= 1);
    assert.equal(result.bytes > 0, true);

    const snapshotDir = path.join(storeDir, 'snapshots', result.snapshotId);
    assert.deepEqual(fs.readdirSync(snapshotDir).sort(), [DB_OBJECT, META_OBJECT, 'manifest.json'].sort());
    assert.equal(fs.existsSync(path.join(snapshotDir, `${DB_OBJECT}-wal`)), false, 'в снимке нет служебного WAL');
    const manifestBytes = fs.readFileSync(path.join(snapshotDir, 'manifest.json'));
    const manifest = JSON.parse(manifestBytes.toString('utf8'));
    const meta = JSON.parse(fs.readFileSync(path.join(snapshotDir, META_OBJECT), 'utf8'));
    assert.equal(manifest.source.id, 'desktop-experience');
    assert.equal(manifest.source.scope, 'desktop-memory');
    assert.equal(manifest.revision.sequence, '3');
    assert.equal(manifest.hash, rootHash(manifest.objects));
    assert.equal(validateBackupManifest(manifest, {
      [DB_OBJECT]: fs.readFileSync(path.join(snapshotDir, DB_OBJECT)),
      [META_OBJECT]: fs.readFileSync(path.join(snapshotDir, META_OBJECT)),
    }).ok, true);
    assert.equal(meta.sequence, '3');
    assert.equal(meta.source.pathHash.startsWith('sha256:'), true);
    assert.equal(meta.snapshot.hash, digest(fs.readFileSync(path.join(snapshotDir, DB_OBJECT))));
    assert.equal(meta.wal.sourceJournalMode, 'wal');
    assert.equal(meta.wal.snapshotJournalMode, 'delete');

    const inside = readDb(path.join(snapshotDir, DB_OBJECT));
    assert.deepEqual(inside.integrity, ['ok']);
    assert.equal(inside.journalMode, 'delete');
    assert.deepEqual(inside.counts, { episodes: 3, attempts: 3, fixes: 3, rita_steps: 3 });
    assert.equal(inside.foreignKeys, 0);

    const check = store.verifySnapshot({ storeDir });
    assert.equal(check.ok, true);
    assert.equal(check.results[0].code, 'ok');
    assert.equal(check.results[0].manifestHash, digest(manifestBytes));

    // Оригинал не изменён и не удалён.
    assert.equal(fs.existsSync(dbFile), true);
    assert.deepEqual(store.counts(), { episodes: 3, attempts: 3, fixes: 3 });
    const again = new DatabaseSync(dbFile);
    assert.equal(again.prepare('SELECT COUNT(*) AS n FROM episodes').get().n, 3);
    again.close();

    // Повтор того же содержимого идемпотентен: новый каталог не появляется, байты не перезаписываются.
    const before = fs.readFileSync(path.join(snapshotDir, DB_OBJECT));
    const duplicate = store.snapshot({ storeDir, actorId: 'tester', reason: 'повтор', timestamp: '2026-10-29T10:11:00.000Z' });
    assert.equal(duplicate.ok, true);
    assert.equal(duplicate.code, 'duplicate');
    assert.equal(duplicate.snapshotId, result.snapshotId);
    assert.equal(fs.readdirSync(path.join(storeDir, 'snapshots')).filter((name) => name.startsWith('snap-')).length, 1);
    assert.equal(fs.readFileSync(path.join(snapshotDir, DB_OBJECT)).equals(before), true);
  } finally { store.close(); }
});

test('перезапуск: WAL переживает закрытие, новый снимок видит новые транзакции, старый остаётся', () => {
  const dir = temp('mir-sqlite-restart-');
  const dbFile = path.join(dir, 'rita-experience.sqlite');
  const storeDir = path.join(dir, 'snapshots');
  const first = createJournalStore({ file: path.join(dir, 'rita-journal.jsonl'), dbFile, sqlite });
  first.append(episode(1));
  first.append(episode(2));
  const one = first.snapshot({ storeDir, actorId: 'tester', reason: 'до перезапуска', timestamp: '2026-10-29T10:20:00.000Z' });
  assert.equal(one.ok, true);
  first.close();

  const second = createJournalStore({ file: path.join(dir, 'rita-journal.jsonl'), dbFile, sqlite });
  try {
    assert.deepEqual(second.counts(), { episodes: 2, attempts: 2, fixes: 2 }, 'данные WAL сохранились после перезапуска');
    second.append(episode(3));
    const two = second.snapshot({ storeDir, actorId: 'tester', reason: 'после перезапуска', timestamp: '2026-10-29T10:21:00.000Z' });
    assert.equal(two.ok, true);
    assert.notEqual(two.snapshotId, one.snapshotId);
    assert.equal(two.sequence, '3');
    assert.equal(two.epoch, one.epoch, 'эпоха источника сохраняется между перезапусками');
    assert.equal(second.verifySnapshot({ storeDir }).ok, true);
    const list = second.snapshotStatus({ storeDir });
    assert.equal(list.snapshots, 2);
    assert.equal(list.latestVerified.sequence, '3');
    assert.equal(list.sources[0].lastSequence, '3');
    const old = readDb(path.join(storeDir, 'snapshots', one.snapshotId, DB_OBJECT));
    const fresh = readDb(path.join(storeDir, 'snapshots', two.snapshotId, DB_OBJECT));
    assert.deepEqual(old.counts.episodes, 2);
    assert.deepEqual(fresh.counts.episodes, 3);
  } finally { second.close(); }
});

test('восстановление в отдельный каталог: подтверждение, повтор, замена и запрет поверх оригинала', () => {
  const dir = temp('mir-sqlite-restore-');
  const dbFile = path.join(dir, 'rita-experience.sqlite');
  const storeDir = path.join(dir, 'snapshots');
  const store = createJournalStore({ file: path.join(dir, 'rita-journal.jsonl'), dbFile, sqlite });
  store.append(episode(1));
  store.append(episode(2));
  const snap = store.snapshot({ storeDir, actorId: 'tester', reason: 'для восстановления', timestamp: '2026-10-29T10:30:00.000Z' });
  try {
    const target = path.join(dir, 'restored');
    const noConfirm = store.restoreSnapshot({ storeDir, snapshotId: snap.snapshotId, targetDir: target });
    assert.equal(noConfirm.code, 'confirmation-required');
    assert.equal(fs.existsSync(target), false);

    const restored = store.restoreSnapshot({ storeDir, snapshotId: snap.snapshotId, targetDir: target, actorId: 'tester', reason: 'проверка', confirm: true });
    assert.equal(restored.ok, true, JSON.stringify(restored));
    assert.equal(restored.code, 'restored');
    const data = readDb(path.join(target, DB_OBJECT));
    assert.deepEqual(data.counts.episodes, 2);
    assert.deepEqual(data.integrity, ['ok']);
    assert.equal(fs.existsSync(path.join(target, '_restore.json')), true);
    assert.equal(fs.existsSync(dbFile), true, 'оригинал после восстановления на месте');
    assert.deepEqual(store.counts(), { episodes: 2, attempts: 2, fixes: 2 });

    const repeat = store.restoreSnapshot({ storeDir, snapshotId: snap.snapshotId, targetDir: target, actorId: 'tester', reason: 'повтор', confirm: true });
    assert.equal(repeat.code, 'already-restored');

    const foreign = path.join(dir, 'other');
    fs.mkdirSync(foreign);
    fs.writeFileSync(path.join(foreign, 'keep.txt'), 'do not lose');
    const notEmpty = store.restoreSnapshot({ storeDir, snapshotId: snap.snapshotId, targetDir: foreign, actorId: 'tester', reason: 'замена', confirm: true });
    assert.equal(notEmpty.code, 'target-not-empty');
    assert.equal(fs.readFileSync(path.join(foreign, 'keep.txt'), 'utf8'), 'do not lose', 'без --replace чужой каталог не тронут');
    const replaced = store.restoreSnapshot({ storeDir, snapshotId: snap.snapshotId, targetDir: foreign, actorId: 'tester', reason: 'замена', confirm: true, replace: true });
    assert.equal(replaced.ok, true);
    assert.equal(fs.existsSync(replaced.previousTarget), true, 'прежняя цель сохранена, а не удалена');
    assert.equal(fs.existsSync(path.join(replaced.previousTarget, 'keep.txt')), true);
    assert.equal(readDb(path.join(foreign, DB_OBJECT)).counts.episodes, 2);

    const overSource = store.restoreSnapshot({
      storeDir, snapshotId: snap.snapshotId, targetDir: dir, targetName: path.basename(dbFile), actorId: 'tester', reason: 'опасно', confirm: true,
    });
    assert.equal(overSource.code, 'target-is-source');
    const inside = store.restoreSnapshot({ storeDir, snapshotId: snap.snapshotId, targetDir: path.join(storeDir, 'inside'), actorId: 'tester', reason: 'опасно', confirm: true });
    assert.equal(inside.code, 'target-inside-store');
  } finally { store.close(); }
});

test('повреждение снимка: проверка, статус и отказ восстановления; целые копии не удаляются', () => {
  const dir = temp('mir-sqlite-corrupt-');
  const dbFile = path.join(dir, 'rita-experience.sqlite');
  const storeDir = path.join(dir, 'snapshots');
  const store = createJournalStore({ file: path.join(dir, 'rita-journal.jsonl'), dbFile, sqlite });
  store.append(episode(1));
  const good = store.snapshot({ storeDir, actorId: 'tester', reason: 'целый', timestamp: '2026-10-29T10:40:00.000Z' });
  store.append(episode(2));
  const bad = store.snapshot({ storeDir, actorId: 'tester', reason: 'будет испорчен', timestamp: '2026-10-29T10:41:00.000Z' });
  try {
    const file = path.join(storeDir, 'snapshots', bad.snapshotId, DB_OBJECT);
    const bytes = fs.readFileSync(file);
    const changed = Buffer.from(bytes);
    changed[Math.floor(changed.length / 2)] ^= 0x01;
    fs.writeFileSync(file, changed);
    const check = store.verifySnapshot({ storeDir });
    assert.equal(check.ok, false);
    assert.equal(check.results.some((item) => item.snapshotId === bad.snapshotId && item.code === 'payload-hash-mismatch'), true);
    const status = store.snapshotStatus({ storeDir });
    assert.equal(status.degraded, true);
    assert.equal(status.unverified.some((item) => item.id === bad.snapshotId), true);
    const refused = store.restoreSnapshot({ storeDir, snapshotId: bad.snapshotId, targetDir: path.join(dir, 'bad'), actorId: 'tester', reason: 'нельзя', confirm: true });
    assert.equal(refused.code, 'no-verified-snapshot');
    assert.equal(fs.existsSync(path.join(dir, 'bad')), false);
    assert.equal(fs.existsSync(path.join(storeDir, 'snapshots', bad.snapshotId, DB_OBJECT)), true, 'повреждённая копия сохранена для разбора');
    const goodCheck = store.verifySnapshot({ storeDir, snapshotId: good.snapshotId });
    assert.equal(goodCheck.ok, true, 'целая копия по-прежнему проверяется');
    const restored = store.restoreSnapshot({ storeDir, snapshotId: good.snapshotId, targetDir: path.join(dir, 'good'), actorId: 'tester', reason: 'целый', confirm: true });
    assert.equal(restored.ok, true);
    assert.equal(readDb(path.join(dir, 'good', DB_OBJECT)).counts.episodes, 1);
  } finally { store.close(); }
});

test('параллельная запись: снимок во время работы писателя остаётся согласованным и не теряет оригинал', async () => {
  const dir = temp('mir-sqlite-concurrent-');
  const dbFile = path.join(dir, 'rita-experience.sqlite');
  const storeDir = path.join(dir, 'snapshots');
  const store = createJournalStore({ file: path.join(dir, 'rita-journal.jsonl'), dbFile, sqlite });
  store.append(episode(1));
  const stop = path.join(dir, 'stop');
  const writer = spawn(process.execPath, [path.join(import.meta.dirname, 'fixtures', 'rita-experience-wal-writer.mjs'), dbFile, stop], { stdio: ['ignore', 'pipe', 'pipe'] });
  let stderr = '';
  writer.stderr.on('data', (chunk) => { stderr += String(chunk); });
  try {
    await waitForLine(writer, 'ready');
    const snapshots = [];
    for (let i = 0; i < 6; i++) {
      const result = store.snapshot({ storeDir, actorId: 'tester', reason: `во время записи ${i}`, timestamp: new Date(Date.parse('2026-10-29T11:00:00.000Z') + i * 1000).toISOString() });
      assert.equal(result.ok, true, JSON.stringify(result));
      snapshots.push(result);
    }
    fs.writeFileSync(stop, '');
    await new Promise((resolve, reject) => writer.once('exit', (code) => (code === 0 ? resolve() : reject(new Error(`Писатель: ${code} ${stderr}`)))));
    const finalCounts = store.counts();
    assert.ok(finalCounts.episodes > 1, 'параллельный писатель действительно писал');
    assert.ok(snapshots.some((item) => Number(item.sequence) < Number(finalCounts.episodes)), 'хотя бы один снимок сделан до последней транзакции');
    for (const item of snapshots) {
      const info = readDb(path.join(storeDir, 'snapshots', item.snapshotId, DB_OBJECT));
      assert.deepEqual(info.integrity, ['ok']);
      assert.equal(info.foreignKeys, 0);
      assert.equal(info.brokenEpisodes, 0, 'нет эпизода без попытки');
      assert.equal(info.brokenFixes, 0, 'нет эпизода без исправления');
      assert.equal(info.counts.attempts, info.counts.episodes);
      assert.equal(info.counts.fixes, info.counts.episodes);
      assert.equal(fs.existsSync(path.join(storeDir, 'snapshots', item.snapshotId, `${DB_OBJECT}-wal`)), false);
    }
    assert.equal(store.verifySnapshot({ storeDir }).ok, true);
    assert.equal(fs.existsSync(dbFile), true, 'оригинал на месте после всех снимков');
    const live = new DatabaseSync(dbFile);
    assert.equal(live.prepare('PRAGMA journal_mode').get().journal_mode, 'wal');
    assert.equal(live.prepare('PRAGMA integrity_check').get().integrity_check, 'ok');
    assert.equal(live.prepare('SELECT COUNT(*) AS n FROM episodes').get().n, finalCounts.episodes);
    live.close();
  } finally {
    try { fs.writeFileSync(stop, ''); } catch {}
    try { writer.kill(); } catch {}
    store.close();
  }
});

test('инструмент командной строки: create, verify, status, restore и коды отказа', () => {
  const dir = temp('mir-sqlite-cli-');
  const dbFile = path.join(dir, 'rita-experience.sqlite');
  const storeDir = path.join(dir, 'snapshots');
  const store = createJournalStore({ file: path.join(dir, 'rita-journal.jsonl'), dbFile, sqlite });
  store.append(episode(1));
  store.append(episode(2));
  store.close();
  const cli = path.join(import.meta.dirname, '..', '..', 'Rita', 'tools', 'mirror-sqlite-snapshot.mjs');
  const run = (...args) => spawnSync(process.execPath, [cli, ...args], { encoding: 'utf8' });
  const created = run('create', '--store', storeDir, '--db', dbFile, '--actor', 'tester', '--reason', 'cli');
  assert.equal(created.status, 0, created.stderr);
  const info = JSON.parse(created.stdout);
  assert.equal(info.ok, true);
  assert.equal(info.code, 'created');
  assert.equal(info.counts.episodes, 2);

  const verified = run('verify', '--store', storeDir, '--id', info.snapshotId);
  assert.equal(verified.status, 0, verified.stderr);
  assert.equal(JSON.parse(verified.stdout).results[0].code, 'ok');

  const status = run('status', '--store', storeDir, '--db', dbFile);
  assert.equal(status.status, 0, status.stderr);
  assert.equal(JSON.parse(status.stdout).latestVerified.sequence, '2');

  const target = path.join(dir, 'restored');
  const refused = run('restore', '--store', storeDir, '--id', info.snapshotId, '--target', target, '--actor', 'tester', '--reason', 'cli');
  assert.equal(refused.status, 4);
  assert.equal(JSON.parse(refused.stdout).code, 'confirmation-required');
  const restored = run('restore', '--store', storeDir, '--id', info.snapshotId, '--target', target, '--actor', 'tester', '--reason', 'cli', '--confirm');
  assert.equal(restored.status, 0, restored.stderr);
  assert.equal(JSON.parse(restored.stdout).code, 'restored');
  assert.equal(readDb(path.join(target, DB_OBJECT)).counts.episodes, 2);
});
