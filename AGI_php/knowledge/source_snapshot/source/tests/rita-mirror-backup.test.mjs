import test from 'node:test';
import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import {
  buildManifest, checkSpace, estimateBackupBytes, normalizeIndependence, planRetention, validateManifest,
} from '../../Rita/mirror/backup.mjs';
import { openStore } from '../../Rita/tools/mirror-backup-store.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const sha = (bytes) => `sha256:${createHash('sha256').update(bytes).digest('hex')}`;
const ISO = '2026-10-28T12:00:00.000Z';

function bench(start = Date.UTC(2026, 9, 20, 12, 0, 0)) {
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-backup-'));
  let moment = start;
  const clock = () => new Date(moment);
  const advance = (ms) => { moment += ms; };
  return {
    dir,
    clock,
    advance,
    store: openStore(dir, { clock }),
    cleanup: () => fs.rmSync(dir, { recursive: true, force: true }),
  };
}

const source = { id: 'src-1', scope: 'knowledge', version: 'v1' };
const objects = [{ id: 'kb', bytes: Buffer.from('alpha') }, { id: 'learned', bytes: Buffer.from('beta-1') }];

function create(store, { sequence, text = 'payload', tiers } = {}) {
  const payload = Buffer.from(text, 'utf8');
  return store.create({
    source,
    revision: { epoch: 'epoch-1', sequence },
    objects: [{ id: 'kb', bytes: payload }],
    tiers,
  });
}

function objectFile(root, tier, id, objectId = 'kb') {
  return path.join(root, 'backups', tier, id, 'objects', objectId);
}

test('manifest строится по договору, хеши совпадают с ручным расчётом, повреждение отклоняется', () => {
  const sample = Buffer.from('abc');
  const manifest = buildManifest({
    source: { id: 'test-source', scope: 'knowledge', version: 'v1' },
    revision: { epoch: 'epoch-1', sequence: '42' },
    timestamp: ISO,
    objects: [{ id: 'sample', bytes: sample }],
  });
  assert.equal(manifest.objects[0].hash, 'sha256:ba7816bf8f01cfea414140de5dae2223b00361a396177a9cb410ff61f20015ad');
  const line = 'sample 3 sha256:ba7816bf8f01cfea414140de5dae2223b00361a396177a9cb410ff61f20015ad\n';
  assert.equal(manifest.hash, sha(Buffer.from(line)));
  assert.equal(validateManifest(manifest, { sample }).ok, true);
  assert.equal(validateManifest(manifest, { sample: Buffer.from('abd') }).code, 'payload-hash-mismatch');
  assert.equal(validateManifest({ ...manifest, objects: [{ ...manifest.objects[0], size: '4' }] }, { sample }).code, 'payload-size-mismatch');
  assert.equal(validateManifest({ ...manifest, hash: manifest.objects[0].hash }, { sample }).code, 'manifest-hash-mismatch');
  assert.equal(validateManifest({ ...manifest, secret: 'x' }, { sample }).code, 'invalid-manifest');

  const built = buildManifest({ source, revision: { epoch: 'e', sequence: '1' }, timestamp: ISO, objects });
  assert.deepEqual(built.objects.map((item) => item.id), ['kb', 'learned'], 'объекты отсортированы по ASCII id');
  assert.throws(() => buildManifest({ source, revision: { epoch: 'e', sequence: '1' }, timestamp: ISO, objects: [objects[0], objects[0]] }), /Повтор/);
  assert.throws(() => buildManifest({ source, revision: { epoch: 'e', sequence: '01' }, timestamp: ISO, objects }), /Последовательность/);
  assert.throws(() => buildManifest({ source: { ...source, scope: 'other' }, revision: { epoch: 'e', sequence: '1' }, timestamp: ISO, objects }), /область/);
  assert.throws(() => normalizeIndependence({ independence: 'separate-device' }), /дата проверки/);
  assert.throws(() => normalizeIndependence({ independence: 'separate-device', checkedAt: ISO, basis: '' }), /основание/);
  assert.deepEqual(normalizeIndependence({ independence: 'unknown', checkedAt: ISO, basis: 'x' }),
    { independence: 'unknown', checkedAt: null, basis: null }, 'без проверки уровень остаётся unknown');
});

test('политика хранения: уровни, закрепление и защита последней проверенной; место считается по размеру', () => {
  const records = [
    { id: 'd1', createdAt: '2026-10-01T10:00:00.000Z', verified: true },
    { id: 'd2', createdAt: '2026-10-02T10:00:00.000Z', verified: true },
    { id: 'd3', createdAt: '2026-10-03T10:00:00.000Z', verified: false },
    { id: 'p1', createdAt: '2026-09-01T10:00:00.000Z', verified: true, pinned: true },
  ];
  const plan = planRetention(records, { levels: [{ name: 'recent', keep: 1 }], minVerified: 3 });
  assert.deepEqual(plan.remove.map((item) => item.id), [], 'непроверенная d3 и закреплённая p1 не удаляются, проверенных хватает');
  assert.equal(plan.newestVerified, 'd2');
  assert.equal(plan.keep.find((item) => item.id === 'p1').reason, 'pinned');
  assert.ok(!plan.remove.some((item) => item.id === 'd3'), 'непроверенная копия не удаляется автоматически');
  const stash = planRetention(records, { levels: [{ name: 'recent', keep: 0 }], minVerified: 1 });
  assert.equal(stash.keep.find((item) => item.id === 'd3').reason, 'unverified-kept');
  assert.ok(!stash.remove.some((item) => item.id === 'd3'));

  const many = [1, 2, 3, 4, 5, 6, 7].map((day) => ({
    id: `w${day}`, createdAt: `2026-10-0${day}T10:00:00.000Z`, verified: true,
  })).reverse();
  const weekly = planRetention(many, { levels: [{ name: 'recent', keep: 1 }, { name: 'daily', keep: 2 }], minVerified: 1 });
  assert.deepEqual(weekly.remove.map((item) => item.id), ['w5', 'w4', 'w3', 'w2', 'w1']);
  assert.ok(weekly.keep.find((item) => item.id === 'w7').reason.startsWith('level:'), 'новейшая копия уровня recent');
  assert.equal(weekly.keep.find((item) => item.id === 'w7').reason, 'level:recent');
  assert.ok(!weekly.remove.some((item) => item.id === 'w7' || item.id === 'w6'));

  const noneVerified = records.map((item) => ({ ...item, verified: false }));
  assert.deepEqual(planRetention(noneVerified, { levels: [{ name: 'recent', keep: 0 }], minVerified: 1 }).remove, []);

  const required = estimateBackupBytes([{ bytes: Buffer.alloc(1000) }, { bytes: Buffer.alloc(24) }]);
  assert.equal(required, 1024 + 2 * 256 + 4096);
  assert.deepEqual(checkSpace({ required: 500, available: 499 }), { ok: false, checked: true, code: 'insufficient-space', required: 500, available: 499, missing: 1 });
  assert.equal(checkSpace({ required: 500, available: null }).checked, false);
});

test('копии пишутся на два уровня, повтор идемпотентен, независимость показана честно', () => {
  const b = bench();
  try {
    assert.equal(b.store.configureTier('local', { independence: 'same-device', checkedAt: ISO, basis: 'Проверено владельцем: тот же диск' }).ok, true);
    assert.equal(b.store.configureTier('archive', { independence: 'separate-device' }).code, 'independence-unverified');
    b.store.configureTier('archive');

    const first = create(b.store, { sequence: '1', text: 'gamma', tiers: ['local', 'archive'] });
    assert.equal(first.ok, true, JSON.stringify(first));
    assert.equal(first.backups.length, 2);
    const local = first.backups.find((item) => item.tier === 'local');
    const archive = first.backups.find((item) => item.tier === 'archive');
    assert.notEqual(local.id, archive.id);
    for (const item of first.backups) {
      assert.equal(item.verified, true);
      const file = objectFile(b.dir, item.tier, item.id);
      assert.equal(sha(fs.readFileSync(file)), sha(Buffer.from('gamma')), 'записаны точные байты');
      const manifest = JSON.parse(fs.readFileSync(path.join(b.dir, 'backups', item.tier, item.id, 'manifest.json'), 'utf8'));
      assert.equal(validateManifest(manifest, { kb: fs.readFileSync(file) }).ok, true);
    }

    const again = create(b.store, { sequence: '1', text: 'gamma', tiers: ['local', 'archive'] });
    assert.equal(again.ok, true);
    assert.deepEqual(again.backups.map((item) => item.action), ['duplicate', 'duplicate']);
    assert.equal(b.store.list().length, 2, 'повтор не создаёт вторых копий');

    const status = b.store.status();
    assert.equal(status.tiers.find((item) => item.name === 'local').independence, 'same-device');
    assert.equal(status.tiers.find((item) => item.name === 'archive').independence, 'unknown');
    assert.match(status.tiers.find((item) => item.name === 'archive').independenceDescription, /не проверена/);
    assert.equal(status.unverified.length, 0);
    assert.equal(status.tiers.find((item) => item.name === 'local').latestVerified.revision.sequence, '1');
    assert.equal(b.store.verify({ tier: 'nope' }).code, 'unknown-tier', 'пустой выбор уровня не выдаётся за успех');
  } finally { b.cleanup(); }
});

test('испорченная последняя копия не считается хорошей: откат на раннюю, хранение не удаляет её', () => {
  const b = bench();
  const outside = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-backup-restore-'));
  try {
    b.store.configureTier('local', { independence: 'unknown' });
    const ids = [];
    for (const [index, text] of ['one', 'two', 'three', 'four'].entries()) {
      b.advance(24 * 60 * 60 * 1000);
      const result = create(b.store, { sequence: String(index + 1), text });
      assert.equal(result.ok, true, JSON.stringify(result));
      ids.push(result.backups[0].id);
    }
    const latest = ids[3];
    const earlier = ids[2];
    fs.writeFileSync(objectFile(b.dir, 'local', latest), 'evil');

    const verified = b.store.verify();
    assert.equal(verified.ok, false);
    assert.equal(verified.results.find((item) => item.id === latest).code, 'payload-hash-mismatch');
    assert.equal(b.store.status().tiers[0].latestVerified.id, earlier, 'точка восстановления сместилась на проверенную копию');
    assert.equal(b.store.status().tiers[0].degraded, true);

    const pruned = b.store.prune({ policy: { levels: [{ name: 'recent', keep: 1 }, { name: 'daily', keep: 2 }], minVerified: 1 } });
    assert.equal(pruned.ok, true);
    const deleted = pruned.report[0].deleted.map((item) => item.id);
    assert.ok(!deleted.includes(earlier), 'последняя проверенная копия не удалена');
    assert.ok(!deleted.includes(latest), 'испорченная копия сохранена для разбора');
    assert.ok(fs.existsSync(path.join(b.dir, 'backups', 'local', latest)), 'каталог испорченной копии не удалён');
    assert.equal(pruned.report[0].verifiedCount, 3);

    const restored = b.store.restore({
      targetDir: path.join(outside, 'restore'),
      actorId: 'owner-1',
      reason: 'Восстановление после обнаружения повреждения',
      confirm: true,
    });
    assert.equal(restored.ok, true, JSON.stringify(restored));
    assert.equal(restored.backup, earlier);
    assert.equal(restored.degraded, true);
    assert.deepEqual(restored.skipped.map((item) => item.code), ['payload-hash-mismatch']);
    assert.equal(fs.readFileSync(path.join(outside, 'restore', 'objects', 'kb'), 'utf8'), 'three');
    const manifest = JSON.parse(fs.readFileSync(path.join(outside, 'restore', 'manifest.json'), 'utf8'));
    assert.equal(validateManifest(manifest, { kb: Buffer.from('three') }).ok, true);
    assert.equal(sha(fs.readFileSync(path.join(outside, 'restore', 'manifest.json'))), restored.manifestHash);

    const refused = b.store.restore({
      backupId: latest,
      targetDir: path.join(outside, 'restore2'),
      actorId: 'owner-1',
      reason: 'Проверка испорченной копии',
      confirm: true,
    });
    assert.equal(refused.ok, false);
    assert.equal(refused.code, 'no-verified-backup');

    const journal = fs.readFileSync(b.store.journalPath, 'utf8').trim().split('\n').map((line) => JSON.parse(line));
    const event = journal.find((item) => item.event === 'restored');
    assert.equal(event.backup, earlier);
    assert.equal(event.degraded, true);
    assert.equal(event.actorId, 'owner-1');
    assert.ok(!JSON.stringify(journal).includes('evil'), 'содержимое копий не попадает в журнал');
  } finally {
    b.cleanup();
    fs.rmSync(outside, { recursive: true, force: true });
  }
});

test('нехватка места обнаруживается до записи на всех уровнях; копия не появляется', () => {
  const b = bench();
  try {
    b.store.configureTier('local', { capacityBytes: 5000 });
    const big = Buffer.alloc(6000, 7);
    const result = b.store.create({
      source, revision: { epoch: 'epoch-1', sequence: '1' }, objects: [{ id: 'kb', bytes: big }], tiers: ['local'],
    });
    assert.equal(result.ok, false);
    assert.equal(result.code, 'insufficient-space');
    assert.equal(result.details[0].available, 5000);
    assert.ok(result.details[0].missing > 0);
    assert.equal(b.store.list().length, 0);
    assert.equal(fs.existsSync(path.join(b.dir, 'backups', 'local')), false, 'частичной записи нет');

    b.store.configureTier('roomy', { capacityBytes: 1000000 });
    b.store.configureTier('tiny', { capacityBytes: 5000 });
    const two = b.store.create({
      source, revision: { epoch: 'epoch-1', sequence: '2' }, objects: [{ id: 'kb', bytes: big }], tiers: ['roomy', 'tiny'],
    });
    assert.equal(two.ok, false);
    assert.equal(two.details.length, 1);
    assert.equal(two.details[0].tier, 'tiny');
    assert.equal(fs.existsSync(path.join(b.dir, 'backups', 'roomy')), false, 'на свободный уровень тоже ничего не записано');
    assert.equal(b.store.list().length, 0);
    assert.equal(b.store.status().tiers.find((item) => item.name === 'roomy').usedBytes, 0);
  } finally { b.cleanup(); }
});

test('восстановление требует явных данных, не перезаписывает чужое, не трогает единственную копию', () => {
  const b = bench();
  const outside = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-backup-target-'));
  try {
    b.store.configureTier('local');
    const first = create(b.store, { sequence: '1', text: 'first' });
    const id = first.backups[0].id;

    assert.equal(b.store.remove({ id, actorId: 'owner', reason: 'Проверка защиты', confirm: true }).code, 'last-verified-protected');
    assert.ok(fs.existsSync(objectFile(b.dir, 'local', id)));

    assert.equal(b.store.restore({ targetDir: path.join(b.dir, 'r1'), actorId: 'o', reason: 'нужно' }).code, 'confirmation-required');
    assert.equal(b.store.restore({ targetDir: path.join(b.dir, 'r1'), actorId: '', reason: 'нужно', confirm: true }).code, 'actor-required');
    assert.equal(b.store.restore({ targetDir: path.join(b.dir, 'r1'), actorId: 'o', reason: '', confirm: true }).code, 'reason-required');
    assert.equal(b.store.restore({ targetDir: path.join(b.dir, 'inside', 'x'), actorId: 'o', reason: 'внутрь', confirm: true }).code, 'target-inside-store');
    assert.equal(b.store.restore({ targetDir: b.dir, actorId: 'o', reason: 'корень', confirm: true }).code, 'target-inside-store');

    const target = path.join(outside, 'restore-here');
    fs.mkdirSync(target);
    fs.writeFileSync(path.join(target, 'important.txt'), 'не удалять молча');
    assert.equal(b.store.restore({ targetDir: target, actorId: 'o', reason: 'занято', confirm: true }).code, 'target-not-empty');
    assert.equal(fs.readFileSync(path.join(target, 'important.txt'), 'utf8'), 'не удалять молча');

    b.advance(24 * 60 * 60 * 1000);
    create(b.store, { sequence: '2', text: 'second' });
    const replaced = b.store.restore({
      targetDir: target, actorId: 'owner-2', reason: 'Явная замена цели', confirm: true, replace: true,
    });
    assert.equal(replaced.ok, true, JSON.stringify(replaced));
    assert.ok(replaced.previousTarget, 'прежняя цель отложена, а не уничтожена');
    assert.equal(fs.readFileSync(path.join(replaced.previousTarget, 'important.txt'), 'utf8'), 'не удалять молча');
    assert.equal(fs.readFileSync(path.join(target, 'objects', 'kb'), 'utf8'), 'second');
    assert.equal(b.store.remove({ id: replaced.backup, actorId: 'owner-2', reason: 'Удаление после переноса', confirm: true }).ok, true);
    assert.equal(b.store.list().length, 1);
  } finally {
    b.cleanup();
    fs.rmSync(outside, { recursive: true, force: true });
  }
});

test('незавершённая запись и потеря состояния не выдают мусор за готовую копию', () => {
  const b = bench();
  try {
    b.store.configureTier('local');
    const first = create(b.store, { sequence: '1', text: 'alpha' });
    const id = first.backups[0].id;
    const leftover = path.join(b.dir, 'backups', 'local', '.tmp-crash');
    fs.mkdirSync(path.join(leftover, 'objects'), { recursive: true });
    fs.writeFileSync(path.join(leftover, 'manifest.json'), '{"schema":');
    fs.writeFileSync(path.join(leftover, 'objects', 'kb'), 'garbage');

    assert.equal(openStore(b.dir).list().length, 1, 'недописанная временная область не видна как копия');
    assert.equal(openStore(b.dir).verify().ok, true);

    fs.rmSync(path.join(b.dir, 'state.json'));
    const reopened = openStore(b.dir, { clock: b.clock });
    assert.deepEqual(reopened.list(), [], 'состояние потеряно, запись ещё не восстановлена');
    const adopted = create(reopened, { sequence: '1', text: 'alpha' });
    assert.equal(adopted.ok, true, JSON.stringify(adopted));
    assert.equal(adopted.backups[0].action, 'adopted', 'готовая копия принята без перезаписи');
    assert.equal(adopted.backups[0].id, id);
    assert.equal(adopted.backups[0].verified, true);
    assert.equal(reopened.list()[0].manifestHash, first.manifestHash);
    assert.equal(fs.readFileSync(objectFile(b.dir, 'local', id), 'utf8'), 'alpha');
    assert.equal(fs.existsSync(leftover), true, 'посторонняя временная область не удалена');
  } finally { b.cleanup(); }
});

test('инструмент: создание, проверка, повреждение, откат и состояние на настоящем пути', () => {
  const b = bench();
  const outside = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-backup-cli-'));
  try {
    const payload = path.join(b.dir, 'payload.bin');
    fs.writeFileSync(payload, 'cli-one');
    const inputFile = path.join(b.dir, 'input.json');
    const writeInput = (sequence, text, file) => {
      fs.writeFileSync(file, text);
      fs.writeFileSync(inputFile, JSON.stringify({
        source, revision: { epoch: 'epoch-1', sequence }, objects: [{ id: 'kb', file }],
      }));
    };
    writeInput('1', 'cli-one', payload);
    const call = (...args) => spawnSync(process.execPath, ['Rita/tools/mirror-backup.mjs', ...args, '--store', b.dir], { cwd: ROOT, encoding: 'utf8' });

    const created = call('create', '--input', inputFile, '--tier', 'local');
    assert.equal(created.status, 0, created.stderr);
    const first = JSON.parse(created.stdout);
    assert.equal(first.ok, true);
    const firstId = first.backups[0].id;

    const duplicate = call('create', '--input', inputFile, '--tier', 'local');
    assert.equal(duplicate.status, 0);
    assert.equal(JSON.parse(duplicate.stdout).backups[0].action, 'duplicate');

    b.advance(24 * 60 * 60 * 1000);
    const secondPayload = path.join(b.dir, 'payload2.bin');
    writeInput('2', 'cli-two', secondPayload);
    const second = call('create', '--input', inputFile, '--tier', 'local');
    assert.equal(second.status, 0);
    const secondId = JSON.parse(second.stdout).backups[0].id;

    fs.writeFileSync(objectFile(b.dir, 'local', secondId), 'cli-xxx');
    const verify = call('verify', '--tier', 'local');
    assert.equal(verify.status, 3);
    assert.equal(JSON.parse(verify.stdout).results.length, 2, 'уровень хранения выбран верно');
    assert.equal(JSON.parse(verify.stdout).results.find((item) => item.id === secondId).code, 'payload-hash-mismatch');

    const status = call('status');
    assert.equal(status.status, 0);
    const view = JSON.parse(status.stdout);
    assert.equal(view.tiers[0].latestVerified.id, firstId);
    assert.equal(view.tiers[0].degraded, true);
    assert.match(view.tiers[0].independenceDescription, /не проверена/);

    const target = path.join(outside, 'cli-restore');
    const restore = call('restore', '--target', target, '--actor', 'owner-cli', '--reason', 'Проверка отката', '--confirm');
    assert.equal(restore.status, 0, restore.stderr);
    const outcome = JSON.parse(restore.stdout);
    assert.equal(outcome.backup, firstId);
    assert.equal(outcome.degraded, true);
    assert.equal(fs.readFileSync(path.join(target, 'objects', 'kb'), 'utf8'), 'cli-one');

    const pruned = call('prune', '--tier', 'local', '--keep-recent', '1', '--keep-daily', '0', '--keep-weekly', '0', '--min-verified', '1');
    assert.equal(pruned.status, 0);
    assert.ok(fs.existsSync(objectFile(b.dir, 'local', firstId)), 'проверенная копия осталась');
    assert.equal(openStore(b.dir).list().length, 2, 'испорченная копия тоже осталась');

    const removed = call('remove', '--backup', secondId, '--actor', 'owner-cli', '--reason', 'Разбор завершён', '--confirm');
    assert.equal(removed.status, 0, removed.stderr);
    assert.equal(openStore(b.dir).list().length, 1);
  } finally {
    b.cleanup();
    fs.rmSync(outside, { recursive: true, force: true });
  }
});
