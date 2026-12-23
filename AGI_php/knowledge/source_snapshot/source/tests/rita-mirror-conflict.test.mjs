import test from 'node:test';
import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { comparable, decide, emptyState } from '../../Rita/mirror/conflict.mjs';
import { openStore } from '../../Rita/tools/mirror-quarantine-store.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const digest = (bytes) => `sha256:${createHash('sha256').update(bytes).digest('hex')}`;
const at = () => new Date('2026-10-28T12:00:00.000Z');

function tempStore() {
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-mirror-conflict-'));
  const store = openStore(dir, { clock: at });
  return { dir, store, cleanup: () => fs.rmSync(dir, { recursive: true, force: true }) };
}

function revision({ seq, rev, text, epoch = 'epoch-1', version = 'v1', sourceId = 'src-1', scope = 'knowledge' }) {
  const payload = Buffer.from(text, 'utf8');
  return {
    event: {
      sourceId, scope, epoch, version, revisionId: rev, sequence: seq,
      manifestHash: digest(Buffer.from(`${rev}:${text}`, 'utf8')), payloadHash: digest(payload),
    },
    payload,
  };
}

function readCopy(dir, copy) {
  return fs.readFileSync(path.join(dir, copy.file));
}

test('следующая ревизия применяется, повтор идемпотентен, содержимое сохраняется', () => {
  const bench = tempStore();
  try {
    const first = revision({ seq: '1', rev: 'r1', text: 'alpha' });
    const applied = bench.store.record(first.event, first.payload);
    assert.equal(applied.action, 'apply');
    assert.equal(applied.nextExpectedSequence, '2');

    const again = bench.store.record(first.event, first.payload);
    assert.equal(again.action, 'duplicate');
    assert.equal(again.code, 'identical-replay');

    const second = revision({ seq: '2', rev: 'r2', text: 'beta' });
    assert.equal(bench.store.record(second.event, second.payload).action, 'apply');

    const state = bench.store.state();
    const chain = state.chains['src-1\u0000knowledge'];
    assert.equal(chain.applied.sequence, '2');
    assert.equal(chain.applied.revisionId, 'r2');
    assert.equal(chain.applied.payloadHash, digest(Buffer.from('beta')));
    assert.equal(chain.history.length, 2);
    assert.equal(fs.readFileSync(path.join(bench.dir, chain.applied.payloadFile), 'utf8'), 'beta');
    assert.deepEqual(bench.store.inspect().blocked, []);
  } finally { bench.cleanup(); }
});

test('конфликт одного хеша сохраняет обе версии, не перезаписывает применённую и останавливает применение', () => {
  const bench = tempStore();
  try {
    const one = revision({ seq: '1', rev: 'r1', text: 'alpha' });
    const two = revision({ seq: '2', rev: 'r2', text: 'beta' });
    bench.store.record(one.event, one.payload);
    bench.store.record(two.event, two.payload);
    const appliedFile = path.join(bench.dir, bench.store.state().chains['src-1\u0000knowledge'].applied.payloadFile);

    const hostile = revision({ seq: '2', rev: 'r3', text: 'evil' });
    const result = bench.store.record(hostile.event, hostile.payload);
    assert.equal(result.action, 'quarantine');
    assert.equal(result.code, 'same-sequence-hash-mismatch');
    assert.match(result.reason, /хеш/);
    assert.equal(result.record.copies.length, 2);

    const existing = result.record.copies.find((copy) => copy.side === 'existing');
    const incoming = result.record.copies.find((copy) => copy.side === 'incoming');
    assert.equal(readCopy(bench.dir, existing).toString('utf8'), 'beta');
    assert.equal(readCopy(bench.dir, incoming).toString('utf8'), 'evil');
    assert.equal(fs.readFileSync(appliedFile, 'utf8'), 'beta', 'применённая версия не перезаписана');

    const next = revision({ seq: '3', rev: 'r4', text: 'gamma' });
    const blocked = bench.store.record(next.event, next.payload);
    assert.equal(blocked.action, 'blocked');
    assert.equal(blocked.code, 'blocked-by-quarantine');
    assert.deepEqual(blocked.open, [result.record.id]);
    assert.equal(fs.readFileSync(path.join(bench.dir, blocked.deferred.file), 'utf8'), 'gamma', 'заблокированная версия сохранена');

    const view = bench.store.inspect();
    assert.equal(view.blocked.length, 1);
    assert.equal(view.chains[0].deferred.length, 1);
    assert.equal(view.chains[0].deferred[0].revisionId, 'r4');
    assert.equal(view.conflicts[0].status, 'open');
    assert.match(view.conflicts[0].reason, /обе версии сохранены/);

    const repeat = bench.store.record(hostile.event, hostile.payload);
    assert.equal(repeat.record.id, result.record.id, 'повтор конфликта идемпотентен');
    assert.equal(bench.store.state().chains['src-1\u0000knowledge'].conflicts.length, 1);
  } finally { bench.cleanup(); }
});

test('без однозначного явного выбора конфликт не разрешается и обе копии остаются', () => {
  const bench = tempStore();
  try {
    const one = revision({ seq: '1', rev: 'r1', text: 'alpha' });
    const two = revision({ seq: '2', rev: 'r2', text: 'beta' });
    bench.store.record(one.event, one.payload);
    bench.store.record(two.event, two.payload);
    const hostile = revision({ seq: '2', rev: 'r3', text: 'evil' });
    const conflict = bench.store.record(hostile.event, hostile.payload).record;
    const ids = conflict.copies.map((copy) => copy.revisionId);

    assert.deepEqual(bench.store.resolve({ conflictId: conflict.id, choiceRevisionId: ids[1], actorId: '', reason: 'Выбор владельца' }), { ok: false, code: 'actor-required' });
    assert.deepEqual(bench.store.resolve({ conflictId: conflict.id, choiceRevisionId: ids[1], actorId: 'owner-1', reason: 'ок' }), { ok: false, code: 'reason-required' });
    assert.equal(bench.store.resolve({ conflictId: conflict.id, choiceRevisionId: 'r-unknown', actorId: 'owner-1', reason: 'Выбор владельца' }).code, 'unknown-choice');
    assert.equal(bench.store.resolve({ conflictId: conflict.id, choiceRevisionId: ids.join(','), actorId: 'owner-1', reason: 'Выбор владельца' }).code, 'unknown-choice');
    assert.equal(bench.store.resolve({ conflictId: 'q-other', choiceRevisionId: ids[1], actorId: 'owner-1', reason: 'Выбор владельца' }).code, 'unknown-conflict');

    const view = bench.store.inspect();
    assert.equal(view.blocked.length, 1);
    assert.equal(view.conflicts[0].status, 'open');
    for (const copy of conflict.copies) {
      assert.ok(fs.existsSync(path.join(bench.dir, copy.file)), `копия ${copy.side} сохранена`);
    }
    assert.equal(bench.store.state().chains['src-1\u0000knowledge'].applied.revisionId, 'r2');
  } finally { bench.cleanup(); }
});

test('выбор входящей ревизии продолжает применение со следующей последовательности', () => {
  const bench = tempStore();
  try {
    const one = revision({ seq: '1', rev: 'r1', text: 'alpha' });
    const two = revision({ seq: '2', rev: 'r2', text: 'beta' });
    bench.store.record(one.event, one.payload);
    bench.store.record(two.event, two.payload);
    const oldFile = bench.store.state().chains['src-1\u0000knowledge'].applied.payloadFile;
    const hostile = revision({ seq: '2', rev: 'r3', text: 'evil' });
    const conflict = bench.store.record(hostile.event, hostile.payload).record;
    const incoming = conflict.copies.find((copy) => copy.side === 'incoming');

    const resolved = bench.store.resolve({
      conflictId: conflict.id, choiceRevisionId: 'r3', actorId: 'owner-1', reason: 'Сверено с журналом источника',
    });
    assert.equal(resolved.ok, true);
    assert.equal(resolved.winner.side, 'incoming');
    assert.equal(resolved.nextExpectedSequence, '3');

    const chain = bench.store.state().chains['src-1\u0000knowledge'];
    assert.equal(chain.applied.revisionId, 'r3');
    assert.equal(chain.applied.sequence, '2');
    assert.equal(chain.history.length, 2);
    assert.equal(chain.history.filter((entry) => entry.sequence === '2').length, 1);
    assert.equal(fs.readFileSync(path.join(bench.dir, chain.applied.payloadFile), 'utf8'), 'evil');
    assert.equal(fs.readFileSync(path.join(bench.dir, oldFile), 'utf8'), 'beta', 'старая применённая версия сохранена');
    assert.equal(readCopy(bench.dir, incoming).toString('utf8'), 'evil', 'копия карантина сохранена после решения');

    const view = bench.store.inspect();
    assert.deepEqual(view.blocked, []);
    assert.equal(view.conflicts[0].status, 'resolved');

    const next = revision({ seq: '3', rev: 'r4', text: 'gamma' });
    assert.equal(bench.store.record(next.event, next.payload).action, 'apply');
    assert.equal(bench.store.state().chains['src-1\u0000knowledge'].applied.sequence, '3');

    const lines = fs.readFileSync(bench.store.journalPath, 'utf8').trim().split('\n').map((line) => JSON.parse(line));
    assert.ok(lines.some((line) => line.event === 'quarantined'));
    assert.ok(lines.some((line) => line.event === 'resolved' && line.actorId === 'owner-1' && line.chosenRevision === 'r3'));
  } finally { bench.cleanup(); }
});

test('выбор сохранённой ревизии оставляет её применённой и разрешает следующую', () => {
  const bench = tempStore();
  try {
    const one = revision({ seq: '1', rev: 'r1', text: 'alpha' });
    bench.store.record(one.event, one.payload);
    const other = revision({ seq: '1', rev: 'r2', text: 'other' });
    const conflict = bench.store.record(other.event, other.payload).record;

    const resolved = bench.store.resolve({
      conflictId: conflict.id, choiceRevisionId: 'r1', actorId: 'owner-2', reason: 'Оставлена проверенная копия',
    });
    assert.equal(resolved.ok, true);
    assert.equal(resolved.winner.side, 'existing');
    assert.equal(resolved.nextExpectedSequence, '2');
    assert.equal(bench.store.state().chains['src-1\u0000knowledge'].applied.revisionId, 'r1');

    const next = revision({ seq: '2', rev: 'r3', text: 'beta' });
    assert.equal(bench.store.record(next.event, next.payload).action, 'apply');
    assert.equal(bench.store.state().chains['src-1\u0000knowledge'].applied.sequence, '2');
    for (const copy of conflict.copies) assert.ok(fs.existsSync(path.join(bench.dir, copy.file)));
  } finally { bench.cleanup(); }
});

test('пропуск, старая ревизия, чужая эпоха и другая версия источника уходят в карантин', () => {
  const bench = tempStore();
  try {
    const one = revision({ seq: '1', rev: 'r1', text: 'alpha' });
    bench.store.record(one.event, one.payload);
    const gap = revision({ seq: '3', rev: 'r3', text: 'gamma' });
    const gapResult = bench.store.record(gap.event, gap.payload);
    assert.equal(gapResult.code, 'sequence-gap');
    assert.match(gapResult.reason, /ожидалась 2/);
    assert.equal(bench.store.resolve({ conflictId: gapResult.record.id, choiceRevisionId: 'r3', actorId: 'owner-1', reason: 'Проверен журнал' }).ok, true);
    assert.equal(bench.store.state().chains['src-1\u0000knowledge'].applied.sequence, '3');

    const late = revision({ seq: '2', rev: 'r2', text: 'beta' });
    const lateResult = bench.store.record(late.event, late.payload);
    assert.equal(lateResult.code, 'stale-hash-mismatch');

    const epoch = revision({ seq: '4', rev: 'r4', text: 'delta', epoch: 'epoch-2' });
    assert.equal(bench.store.record(epoch.event, epoch.payload).code, 'unknown-epoch');
  } finally { bench.cleanup(); }

  const versionBench = tempStore();
  try {
    const one = revision({ seq: '1', rev: 'r1', text: 'alpha' });
    versionBench.store.record(one.event, one.payload);
    const upgraded = revision({ seq: '2', rev: 'r2', text: 'beta', version: 'v2' });
    const result = versionBench.store.record(upgraded.event, upgraded.payload);
    assert.equal(result.code, 'source-version-mismatch');
    const view = versionBench.store.inspect();
    assert.equal(view.chains[0].applied.sequence, '1', 'применённая версия не сдвинута');
  } finally { versionBench.cleanup(); }

  const emptyBench = tempStore();
  try {
    const middle = revision({ seq: '2', rev: 'r2', text: 'beta' });
    assert.equal(emptyBench.store.record(middle.event, middle.payload).code, 'missing-base');
  } finally { emptyBench.cleanup(); }
});

test('разные источник, область или эпоха не считаются сравнимой ревизией', () => {
  assert.deepEqual(comparable({ sourceId: 'a', scope: 'knowledge', epoch: 'e' }, { sourceId: 'a', scope: 'knowledge', epoch: 'e' }), { comparable: true });
  assert.equal(comparable({ sourceId: 'a', scope: 'knowledge', epoch: 'e' }, { sourceId: 'b', scope: 'knowledge', epoch: 'e' }).comparable, false);
  assert.equal(comparable({ sourceId: 'a', scope: 'knowledge', epoch: 'e' }, { sourceId: 'a', scope: 'algorithms', epoch: 'e' }).comparable, false);
  assert.equal(comparable({ sourceId: 'a', scope: 'knowledge', epoch: 'e1' }, { sourceId: 'a', scope: 'knowledge', epoch: 'e2' }).comparable, false);
  assert.throws(() => decide(emptyState(), { sourceId: 'a', scope: 'knowledge', epoch: 'e', version: 'v', revisionId: 'r', sequence: '01', manifestHash: digest(Buffer.from('x')) }), /sequence/);
});

test('повреждённое содержимое отклоняется без изменения состояния', () => {
  const bench = tempStore();
  try {
    const one = revision({ seq: '1', rev: 'r1', text: 'alpha' });
    bench.store.record(one.event, one.payload);
    const two = revision({ seq: '2', rev: 'r2', text: 'beta' });
    assert.throws(() => bench.store.record({ ...two.event, payloadHash: digest(Buffer.from('other')) }, two.payload), /payloadHash/);
    const view = bench.store.inspect();
    assert.equal(view.chains[0].applied.sequence, '1');
    assert.equal(view.conflicts.length, 0);
    assert.equal(fs.readdirSync(path.join(bench.dir, 'revisions')).length, 1);
  } finally { bench.cleanup(); }
});

test('инструмент: запись, карантин, показ причины и разрешение на настоящем файловом пути', () => {
  const bench = tempStore();
  try {
    const base = revision({ seq: '1', rev: 'r1', text: 'alpha' });
    const conflict = revision({ seq: '1', rev: 'r2', text: 'evil' });
    const eventFile = (name, item) => {
      const file = path.join(bench.dir, name);
      fs.writeFileSync(file, JSON.stringify({ ...item.event, payloadBase64: item.payload.toString('base64') }));
      return file;
    };
    const call = (...args) => spawnSync(process.execPath, ['Rita/tools/mirror-quarantine.mjs', ...args, '--store', bench.dir], { cwd: ROOT, encoding: 'utf8' });

    const first = call('record', '--event', eventFile('one.json', base));
    assert.equal(first.status, 0, first.stderr);
    assert.equal(JSON.parse(first.stdout).action, 'apply');

    const second = call('record', '--event', eventFile('two.json', conflict));
    assert.equal(second.status, 3, second.stderr);
    const quarantined = JSON.parse(second.stdout);
    assert.equal(quarantined.code, 'same-sequence-hash-mismatch');

    const seen = call('inspect');
    assert.equal(seen.status, 0);
    const view = JSON.parse(seen.stdout);
    assert.equal(view.blocked.length, 1);
    assert.match(view.conflicts[0].reason, /хеш/);

    const resolved = call('resolve', '--conflict', quarantined.record.id, '--choose', 'r2', '--actor', 'owner-cli', '--reason', 'Проверено вручную');
    assert.equal(resolved.status, 0, resolved.stderr);
    assert.equal(JSON.parse(resolved.stdout).ok, true);

    const after = JSON.parse(call('inspect').stdout);
    assert.deepEqual(after.blocked, []);
    assert.equal(after.chains[0].applied.revisionId, 'r2');

    const repeated = call('resolve', '--conflict', quarantined.record.id, '--choose', 'r2', '--actor', 'owner-cli', '--reason', 'Проверено вручную');
    assert.equal(repeated.status, 4);
    assert.equal(JSON.parse(repeated.stdout).code, 'not-open');
  } finally { bench.cleanup(); }
});

test('состояние пишется целиком и читается после повторного открытия', () => {
  const bench = tempStore();
  try {
    const one = revision({ seq: '1', rev: 'r1', text: 'alpha' });
    bench.store.record(one.event, one.payload);
    const two = revision({ seq: '1', rev: 'r2', text: 'other' });
    const conflict = bench.store.record(two.event, two.payload).record;
    bench.store.resolve({ conflictId: conflict.id, choiceRevisionId: 'r1', actorId: 'owner-1', reason: 'Оставлена проверенная копия' });

    const leftovers = fs.readdirSync(bench.dir).filter((name) => name.includes('.tmp-'));
    assert.deepEqual(leftovers, []);
    fs.writeFileSync(path.join(bench.dir, 'state.json.tmp-999'), '{"partial":');
    const reopened = openStore(bench.dir, { clock: at });
    const view = reopened.inspect();
    assert.equal(view.chains[0].applied.revisionId, 'r1');
    assert.equal(view.conflicts[0].status, 'resolved');
    assert.equal(view.conflicts[0].resolvedBy, 'owner-1');
  } finally { bench.cleanup(); }

  const broken = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-mirror-conflict-broken-'));
  try {
    fs.writeFileSync(path.join(broken, 'state.json'), '{"schema":');
    assert.throws(() => openStore(broken), /JSON|Unexpected/);
  } finally { fs.rmSync(broken, { recursive: true, force: true }); }
});
