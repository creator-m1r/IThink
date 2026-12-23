import test from 'node:test';
import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { buildManifest, digest, validateManifest } from '../../Rita/mirror/backup.mjs';
import { openStore } from '../../Rita/tools/mirror-backup-store.mjs';
import {
  ARCHIVE_FOOTER, ARCHIVE_MAGIC, ARCHIVE_SCHEMA, DIR_MODE, FILE_MODE, decodeArchive,
  encodeArchive, makeRestoreId, normalizeSchema, validateMarker,
} from '../../Rita/mirror/restore.mjs';
import {
  loadArchive, openRestoreWorkspace, planRestore, verifyTarget,
} from '../../Rita/tools/mirror-restore-store.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const sha = (bytes) => `sha256:${createHash('sha256').update(bytes).digest('hex')}`;
const ISO = '2026-10-28T12:00:00.000Z';
const source = { id: 'src-memory', scope: 'knowledge', version: 'v1' };
const learned = Buffer.from('{"key":"планка","text":"высота 420"}\n{"key":"фланец","text":"шесть отверстий"}\n');
const notes = Buffer.from('{"key":"note-1","text":"проверить край"}\n');
const schema = {
  schemaVersion: 'rita-memory-schema/1',
  objects: [
    {
      id: 'learned', path: 'memory/learned.jsonl', format: 'jsonl',
      fields: [{ name: 'key', type: 'string' }, { name: 'text', type: 'string' }],
    },
    {
      id: 'notes', path: 'memory/notes.jsonl', format: 'jsonl',
      fields: [{ name: 'key', type: 'string' }, { name: 'text', type: 'string' }],
    },
  ],
};

function makeManifest({ sequence = '7', timestamp = ISO, objects = { learned, notes } } = {}) {
  return buildManifest({
    source,
    revision: { epoch: 'epoch-1', sequence },
    timestamp,
    objects: Object.entries(objects).map(([id, bytes]) => ({ id, bytes })),
  });
}

function makeArchive(options = {}) {
  const payloads = options.payloads ?? { learned, notes };
  const manifest = options.manifest ?? makeManifest({ objects: payloads });
  return encodeArchive({ manifest, schema: options.schema ?? schema, payloads });
}

function craft(descriptor, payloadBytes) {
  const descriptorBytes = Buffer.from(`${JSON.stringify(descriptor, null, 2)}\n`, 'utf8');
  const body = Buffer.concat([
    Buffer.from(ARCHIVE_MAGIC, 'utf8'),
    Buffer.from(`${descriptorBytes.length}\n`, 'utf8'),
    descriptorBytes,
    ...payloadBytes,
  ]);
  return Buffer.concat([body, Buffer.from(`${ARCHIVE_FOOTER} ${body.length} ${sha(body)}\n`, 'utf8')]);
}

function bench() {
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-restore-'));
  return { dir, cleanup: () => fs.rmSync(dir, { recursive: true, force: true }) };
}

function createBackup(store, { sequence = '7', payloads = { learned, notes } } = {}) {
  return store.create({
    source,
    revision: { epoch: 'epoch-1', sequence },
    objects: Object.entries(payloads).map(([id, bytes]) => ({ id, bytes })),
    tiers: ['local'],
  });
}

function packArchive({ backupDir, archiveFile, schemaFile, backupId }) {
  return spawnSync(process.execPath, [
    'Rita/tools/mirror-restore.mjs', 'pack',
    '--store', backupDir, '--backup', backupId,
    '--schema', schemaFile, '--out', archiveFile,
    '--actor', 'owner-pack', '--reason', 'Проверка упаковки архива памяти',
  ], { cwd: ROOT, encoding: 'utf8' });
}

function listDir(dir) {
  if (!fs.existsSync(dir)) return [];
  return fs.readdirSync(dir).sort();
}

function snapshot(dir) {
  const files = [];
  const walk = (relative) => {
    const abs = relative ? path.join(dir, relative) : dir;
    for (const name of fs.readdirSync(abs).sort()) {
      const next = relative ? `${relative}/${name}` : name;
      const stats = fs.lstatSync(path.join(dir, next));
      if (stats.isDirectory()) walk(next);
      else files.push([next, sha(fs.readFileSync(path.join(dir, next)))]);
    }
  };
  walk('');
  return files;
}

test('архив памяти: усечение, подмена и неподходящая схема отклоняются до записи', () => {
  const sample = Buffer.from('abc');
  const manifest = buildManifest({
    source: { id: 'test-source', scope: 'knowledge', version: 'v1' },
    revision: { epoch: 'epoch-1', sequence: '42' },
    timestamp: ISO,
    objects: [{ id: 'sample', bytes: sample }],
  });
  assert.equal(manifest.objects[0].hash, 'sha256:ba7816bf8f01cfea414140de5dae2223b00361a396177a9cb410ff61f20015ad');
  const archive = encodeArchive({
    manifest,
    schema: { schemaVersion: 'rita-memory-schema/1', objects: [{ id: 'sample', path: 'sample.txt', format: 'text' }] },
    payloads: { sample },
  });
  const decoded = decodeArchive(archive);
  assert.equal(decoded.ok, true, JSON.stringify(decoded));
  assert.equal(decoded.archiveHash, sha(archive));
  assert.equal(decoded.manifestHash, sha(Buffer.from(JSON.stringify(manifest))));
  assert.equal(decoded.manifest.hash, manifest.hash);

  const footerIndex = archive.lastIndexOf(Buffer.from(`${ARCHIVE_FOOTER} `, 'utf8'));
  assert.ok(footerIndex > 0);
  const footerLine = archive.subarray(footerIndex, archive.length - 1).toString('utf8');
  const [word, bodyLength, bodyHash] = footerLine.split(' ');
  const body = archive.subarray(0, footerIndex);
  assert.equal(word, ARCHIVE_FOOTER);
  assert.equal(Number(bodyLength), body.length, 'длина тела считается без служебной строки');
  assert.equal(bodyHash, sha(body));

  for (const keep of [archive.length - 1, archive.length - 24, Math.floor(archive.length / 2), 8]) {
    const truncated = archive.subarray(0, keep);
    const check = decodeArchive(truncated);
    assert.equal(check.ok, false);
    assert.equal(check.code, 'archive-truncated', `усечение до ${keep} байт обнаружено`);
  }

  const flipped = Buffer.from(archive);
  const index = flipped.indexOf(Buffer.from('abc'));
  assert.ok(index > ARCHIVE_MAGIC.length);
  flipped[index] ^= 0x01;
  assert.equal(decodeArchive(flipped).code, 'archive-hash-mismatch', 'подмена байта без правки хвоста видна по хешу тела');

  const tamperedBody = Buffer.from(body);
  tamperedBody[index] ^= 0x01;
  const refooted = Buffer.concat([tamperedBody, Buffer.from(`${ARCHIVE_FOOTER} ${tamperedBody.length} ${sha(tamperedBody)}\n`, 'utf8')]);
  assert.equal(decodeArchive(refooted).code, 'payload-hash-mismatch', 'пересчитанный хвост не скрывает подмену объекта');

  const badSchema = {
    schemaVersion: 'rita-memory-schema/1',
    objects: [{
      id: 'learned', path: 'memory/learned.jsonl', format: 'jsonl',
      fields: [{ name: 'key', type: 'string' }, { name: 'missing', type: 'string' }],
    }, {
      id: 'notes', path: 'memory/notes.jsonl', format: 'jsonl',
      fields: [{ name: 'key', type: 'string' }, { name: 'text', type: 'string' }],
    }],
  };
  const crafted = craft({ schemaVersion: ARCHIVE_SCHEMA, manifest: makeManifest(), schema: badSchema }, [learned, notes]);
  const schemaCheck = decodeArchive(crafted);
  assert.equal(schemaCheck.ok, false);
  assert.equal(schemaCheck.code, 'schema-mismatch');
  assert.equal(schemaCheck.problems[0].field, 'missing');
  assert.ok(!JSON.stringify(schemaCheck).includes('высота'), 'значения записей не попадают в сообщение');

  const extra = craft({ schemaVersion: ARCHIVE_SCHEMA, manifest: makeManifest(), schema }, [learned, notes, Buffer.from('x')]);
  assert.equal(decodeArchive(extra).code, 'archive-layout-invalid');

  assert.throws(() => normalizeSchema({ schemaVersion: 'rita-memory-schema/1', objects: [{ id: 'a', path: '../evil', format: 'text' }] }), /Небезопасный/);
  assert.throws(() => normalizeSchema({ schemaVersion: 'rita-memory-schema/1', objects: [{ id: 'a', path: 'manifest.json', format: 'text' }] }), /занят/);
  assert.throws(() => normalizeSchema({ schemaVersion: 'rita-memory-schema/1', objects: [
    { id: 'a', path: 'x/y', format: 'text' }, { id: 'b', path: 'x/y', format: 'text' },
  ] }), /Повтор пути/);
  assert.throws(() => normalizeSchema({ schemaVersion: 'rita-memory-schema/1', objects: [{ id: 'a', path: 'x', format: 'jsonl', fields: [] }] }), /обязательные поля/);
  assert.throws(() => makeArchive({ payloads: { learned: Buffer.from('{"key":"only"}\n'), notes } }), /Нет поля text/);
  assert.throws(() => makeArchive({ payloads: { learned, notes, extra: Buffer.from('x') } }), /не описан схемой/);
});

test('восстановление на изолированную цель: dry-run без записи, точные байты и безопасный повтор', () => {
  const b = bench();
  const backupDir = path.join(b.dir, 'backups');
  const archiveFile = path.join(b.dir, 'memory.archive');
  const schemaFile = path.join(b.dir, 'schema.json');
  const work = path.join(b.dir, 'restore-work');
  const target = path.join(b.dir, 'memory-target');
  try {
    fs.writeFileSync(schemaFile, JSON.stringify(schema));
    const store = openStore(backupDir);
    store.configureTier('local', { independence: 'unknown' });
    const created = createBackup(store);
    assert.equal(created.ok, true, JSON.stringify(created));
    const backupId = created.backups[0].id;
    assert.equal(backupId.length > 2, true);

    const packed = packArchive({ backupDir, archiveFile, schemaFile, backupId });
    assert.equal(packed.status, 0, packed.stderr);
    const packResult = JSON.parse(packed.stdout);
    assert.equal(packResult.ok, true);
    assert.equal(packResult.objects, 2);
    assert.equal(packResult.records, 3);
    assert.equal(packResult.archiveHash, sha(fs.readFileSync(archiveFile)));
    assert.equal(fs.existsSync(target), false);

    const plan = planRestore({ archivePath: archiveFile, targetDir: target, expectedUid: typeof process.getuid === 'function' ? process.getuid() : null });
    assert.equal(plan.ok, true, JSON.stringify(plan.checks));
    assert.equal(plan.code, 'ok');
    assert.deepEqual(plan.checks.map((check) => check.name), ['archive', 'hash', 'schema', 'target', 'permissions']);
    assert.equal(plan.checks.find((check) => check.name === 'schema').records, 3);
    assert.deepEqual(plan.actions.map((action) => action.step), ['stage', 'switch', 'verify']);
    assert.equal(fs.existsSync(target), false, 'dry-run ничего не создаёт');
    assert.equal(fs.existsSync(`${target}.restore-${plan.restoreId.slice(2, 10)}`), false);
    assert.equal(fs.existsSync(path.join(work, 'state.json')), false);

    const workspace = openRestoreWorkspace(work);
    const applied = workspace.apply({
      archivePath: archiveFile,
      targetDir: target,
      actorId: 'owner-1',
      reason: 'Восстановление памяти после проверки копии',
      confirm: true,
    });
    assert.equal(applied.ok, true, JSON.stringify(applied));
    assert.equal(applied.restoreId, plan.restoreId);
    assert.equal(applied.previous, null);
    assert.equal(applied.archivePreserved, true);
    assert.equal(applied.repeated, false);

    assert.equal(fs.readFileSync(path.join(target, 'memory', 'learned.jsonl')).equals(learned), true);
    assert.equal(fs.readFileSync(path.join(target, 'memory', 'notes.jsonl')).equals(notes), true);
    const manifestBytes = fs.readFileSync(path.join(target, 'manifest.json'));
    const manifest = JSON.parse(manifestBytes.toString('utf8'));
    assert.equal(validateManifest(manifest, { learned, notes }).ok, true);
    assert.equal(sha(manifestBytes), applied.manifestHash);
    const marker = JSON.parse(fs.readFileSync(path.join(target, '_restore.json'), 'utf8'));
    assert.equal(validateMarker(marker).ok, true);
    assert.equal(marker.restoreId, applied.restoreId);
    assert.equal(marker.actorId, 'owner-1');
    assert.equal(marker.target, target);
    assert.equal(marker.previous, null);
    assert.deepEqual(JSON.parse(fs.readFileSync(path.join(target, 'schema.json'), 'utf8')), normalizeSchema(schema));

    assert.equal(fs.statSync(target).mode & 0o777, DIR_MODE);
    assert.equal(fs.statSync(path.join(target, 'memory')).mode & 0o777, DIR_MODE);
    assert.equal(fs.statSync(path.join(target, 'memory', 'learned.jsonl')).mode & 0o777, FILE_MODE);
    assert.equal(fs.statSync(path.join(target, 'manifest.json')).mode & 0o777, FILE_MODE);
    assert.equal(verifyTarget(target).ok, true);

    const before = snapshot(target);
    const repeated = workspace.apply({
      archivePath: archiveFile,
      targetDir: target,
      actorId: 'owner-2',
      reason: 'Повторное восстановление того же архива',
      confirm: true,
    });
    assert.equal(repeated.ok, true, JSON.stringify(repeated));
    assert.equal(repeated.repeated, true);
    assert.equal(repeated.code, 'already-restored');
    assert.deepEqual(snapshot(target), before, 'повтор не пересобирает цель');
    assert.deepEqual(listDir(b.dir).filter((name) => name.startsWith('memory-target.replaced-')), [], 'повтор не создаёт копий прежней цели');
    assert.deepEqual(listDir(b.dir).filter((name) => name.startsWith('memory-target.restore-')), []);

    const history = JSON.parse(fs.readFileSync(path.join(work, 'state.json'), 'utf8'));
    assert.equal(history.restores.length, 2);
    assert.deepEqual(history.restores.map((entry) => entry.outcome), ['restored', 'already-restored']);
    assert.equal(history.restores[0].restoreId, applied.restoreId);
    assert.equal(history.restores[0].objectCount, 2);
    assert.equal(history.restores[1].repeated, true);
    const journal = fs.readFileSync(path.join(work, 'journal.jsonl'), 'utf8').trim().split('\n').map((line) => JSON.parse(line));
    assert.equal(journal.filter((entry) => entry.event === 'restored').length, 1);
    assert.equal(journal.filter((entry) => entry.event === 'restore-repeat').length, 1);
    assert.ok(!JSON.stringify(journal).includes('высота'), 'содержимое памяти не пишется в журнал');

    assert.equal(sha(fs.readFileSync(archiveFile)), packResult.archiveHash, 'исходный архив не изменён');
    const status = workspace.status();
    assert.equal(status.restores, 2);
    assert.equal(status.targets[0].ok, true);
    assert.equal(status.targets[0].target, target);
  } finally {
    b.cleanup();
  }
});

test('усечённый архив: отказ до переключения, история попытки, цель не тронута', () => {
  const b = bench();
  const backupDir = path.join(b.dir, 'backups');
  const archiveFile = path.join(b.dir, 'memory.archive');
  const schemaFile = path.join(b.dir, 'schema.json');
  const work = path.join(b.dir, 'work');
  const target = path.join(b.dir, 'target');
  const untouched = path.join(b.dir, 'never-created');
  try {
    fs.writeFileSync(schemaFile, JSON.stringify(schema));
    const store = openStore(backupDir);
    store.configureTier('local');
    const backupId = createBackup(store).backups[0].id;
    const packed = packArchive({ backupDir, archiveFile, schemaFile, backupId });
    assert.equal(packed.status, 0, packed.stderr);
    const workspace = openRestoreWorkspace(work);
    const good = workspace.apply({
      archivePath: archiveFile, targetDir: target, actorId: 'owner', reason: 'Первое восстановление', confirm: true,
    });
    assert.equal(good.ok, true, JSON.stringify(good));
    const baseline = snapshot(target);

    const full = fs.readFileSync(archiveFile);
    const truncatedFile = path.join(b.dir, 'truncated.archive');
    fs.writeFileSync(truncatedFile, full.subarray(0, full.length - 40));

    const plan = planRestore({ archivePath: truncatedFile, targetDir: untouched });
    assert.equal(plan.ok, false);
    assert.equal(plan.code, 'archive-truncated');
    assert.equal(fs.existsSync(untouched), false, 'отказ не создаёт цель');

    const refused = workspace.apply({
      archivePath: truncatedFile, targetDir: untouched, actorId: 'owner', reason: 'Проверка усечённого архива', confirm: true,
    });
    assert.equal(refused.ok, false);
    assert.equal(refused.code, 'archive-truncated');
    assert.equal(fs.existsSync(untouched), false);
    assert.equal(fs.existsSync(`${untouched}.restore-${plan.restoreId ?? 'none'}`), false);

    const refusedExisting = workspace.apply({
      archivePath: truncatedFile, targetDir: target, actorId: 'owner', reason: 'Проверка усечённого архива на цели', confirm: true,
    });
    assert.equal(refusedExisting.ok, false);
    assert.equal(refusedExisting.code, 'archive-truncated');
    assert.deepEqual(snapshot(target), baseline, 'усечённый архив не тронул восстановленную цель');

    const flippedFile = path.join(b.dir, 'flipped.archive');
    const flipped = Buffer.from(full);
    flipped[flipped.indexOf(Buffer.from('шесть'))] ^= 0x01;
    fs.writeFileSync(flippedFile, flipped);
    const manifestRefused = workspace.apply({
      archivePath: flippedFile, targetDir: target, actorId: 'owner', reason: 'Проверка подмены байта', confirm: true,
    });
    assert.equal(manifestRefused.ok, false);
    assert.equal(manifestRefused.code, 'archive-hash-mismatch');
    assert.deepEqual(snapshot(target), baseline, 'подмена байта не тронула восстановленную цель');

    const history = JSON.parse(fs.readFileSync(path.join(work, 'state.json'), 'utf8'));
    assert.deepEqual(history.restores.map((entry) => entry.code), ['ok', 'archive-truncated', 'archive-truncated', 'archive-hash-mismatch']);
    assert.deepEqual(history.restores.slice(1).map((entry) => entry.outcome), ['refused', 'refused', 'refused']);
    const journal = fs.readFileSync(path.join(work, 'journal.jsonl'), 'utf8').trim().split('\n').map((line) => JSON.parse(line));
    assert.equal(journal.filter((entry) => entry.event === 'restore-refused').length, 3);

    const tampered = path.join(target, 'memory', 'learned.jsonl');
    fs.writeFileSync(tampered, '{"key":"планка","text":"подменено"}\n{"key":"фланец","text":"шесть отверстий"}\n');
    const changed = workspace.apply({
      archivePath: archiveFile, targetDir: target, actorId: 'owner', reason: 'Повтор после изменения цели', confirm: true,
    });
    assert.equal(changed.ok, false, 'изменённая цель не выдаётся за уже восстановленную');
    assert.equal(changed.code, 'target-modified');
    assert.equal(fs.readFileSync(tampered, 'utf8').includes('подменено'), true, 'изменение цели не затёрто молча');

    const replaced = workspace.apply({
      archivePath: archiveFile, targetDir: target, actorId: 'owner-2', reason: 'Явная замена изменённой цели', confirm: true, replace: true,
    });
    assert.equal(replaced.ok, true, JSON.stringify(replaced));
    assert.ok(replaced.previous, 'изменённая цель сохранена отдельно');
    assert.equal(fs.readFileSync(path.join(replaced.previous, 'memory', 'learned.jsonl'), 'utf8').includes('подменено'), true);
    assert.equal(fs.readFileSync(path.join(target, 'memory', 'learned.jsonl')).equals(learned), true);

    fs.writeFileSync(path.join(target, 'memory', 'extra.txt'), 'лишнее');
    const extra = planRestore({ archivePath: archiveFile, targetDir: target });
    assert.equal(extra.ok, false);
    assert.equal(extra.code, 'target-modified', 'лишний файл не выдаётся за уже восстановленную цель');
    assert.equal(fs.existsSync(path.join(target, 'memory', 'extra.txt')), true);
  } finally {
    b.cleanup();
  }
});

test('замена цели сохраняет прежнее содержимое, источник и историю', () => {
  const b = bench();
  const backupDir = path.join(b.dir, 'backups');
  const archiveFile = path.join(b.dir, 'memory.archive');
  const schemaFile = path.join(b.dir, 'schema.json');
  const work = path.join(b.dir, 'work');
  const target = path.join(b.dir, 'live-memory');
  try {
    fs.writeFileSync(schemaFile, JSON.stringify(schema));
    const store = openStore(backupDir);
    store.configureTier('local');
    const backupId = createBackup(store).backups[0].id;
    const packed = packArchive({ backupDir, archiveFile, schemaFile, backupId });
    assert.equal(packed.status, 0, packed.stderr);
    const archiveHash = JSON.parse(packed.stdout).archiveHash;
    fs.mkdirSync(target, { mode: 0o700 });
    fs.chmodSync(target, 0o700);
    fs.writeFileSync(path.join(target, 'important.txt'), 'старая память не удаляется молча');

    const workspace = openRestoreWorkspace(work);
    const refused = workspace.apply({
      archivePath: archiveFile, targetDir: target, actorId: 'owner', reason: 'Проверка непустой цели', confirm: true,
    });
    assert.equal(refused.ok, false);
    assert.equal(refused.code, 'target-not-empty');
    assert.equal(refused.replaceRequired, true);
    assert.equal(fs.readFileSync(path.join(target, 'important.txt'), 'utf8'), 'старая память не удаляется молча');
    assert.deepEqual(listDir(b.dir).filter((name) => name.startsWith('live-memory.replaced-')), []);

    const applied = workspace.apply({
      archivePath: archiveFile, targetDir: target, actorId: 'owner', reason: 'Замена с сохранением прежней цели', confirm: true, replace: true,
    });
    assert.equal(applied.ok, true, JSON.stringify(applied));
    assert.ok(applied.previous);
    assert.equal(path.dirname(applied.previous), b.dir);
    assert.equal(fs.readFileSync(path.join(applied.previous, 'important.txt'), 'utf8'), 'старая память не удаляется молча');
    assert.equal(fs.readFileSync(path.join(target, 'memory', 'learned.jsonl')).equals(learned), true);
    const replacedMarker = JSON.parse(fs.readFileSync(path.join(target, '_restore.json'), 'utf8'));
    assert.equal(validateMarker(replacedMarker).ok, true);
    assert.equal(replacedMarker.previous, applied.previous, 'отметка указывает на сохранённую прежнюю цель');
    assert.equal(sha(fs.readFileSync(archiveFile)), archiveHash, 'источник сохранён');

    const history = JSON.parse(fs.readFileSync(path.join(work, 'state.json'), 'utf8'));
    assert.deepEqual(history.restores.map((entry) => entry.outcome), ['refused', 'restored']);
    assert.equal(history.restores[0].code, 'target-not-empty');
    assert.equal(history.restores[1].previous, applied.previous);
    assert.equal(history.restores[1].archivePreserved, true);
  } finally {
    b.cleanup();
  }
});

test('права цели проверяются до переключения: чужая запись, недоступный родитель, ссылка', () => {
  const b = bench();
  const backupDir = path.join(b.dir, 'backups');
  const archiveFile = path.join(b.dir, 'memory.archive');
  const schemaFile = path.join(b.dir, 'schema.json');
  const work = path.join(b.dir, 'work');
  const target = path.join(b.dir, 'target');
  const lockedParent = path.join(b.dir, 'locked');
  try {
    fs.writeFileSync(schemaFile, JSON.stringify(schema));
    const store = openStore(backupDir);
    store.configureTier('local');
    const backupId = createBackup(store).backups[0].id;
    assert.equal(packArchive({ backupDir, archiveFile, schemaFile, backupId }).status, 0);

    fs.mkdirSync(target, { mode: 0o700 });
    fs.chmodSync(target, 0o777);
    assert.equal(planRestore({ archivePath: archiveFile, targetDir: target }).code, 'world-writable-target');
    fs.chmodSync(target, 0o500);
    assert.equal(planRestore({ archivePath: archiveFile, targetDir: target }).code, 'target-not-writable');
    fs.chmodSync(target, 0o700);

    fs.mkdirSync(lockedParent, { mode: 0o500 });
    fs.chmodSync(lockedParent, 0o500);
    const insideLocked = path.join(lockedParent, 'memory');
    const locked = planRestore({ archivePath: archiveFile, targetDir: insideLocked });
    assert.equal(locked.ok, false);
    assert.equal(locked.code, 'parent-not-writable');
    fs.chmodSync(lockedParent, 0o700);

    const symlink = path.join(b.dir, 'link-target');
    fs.symlinkSync(target, symlink);
    assert.equal(planRestore({ archivePath: archiveFile, targetDir: symlink }).code, 'target-symlink');

    const insideWork = path.join(work, 'memory');
    assert.equal(planRestore({ archivePath: archiveFile, targetDir: insideWork, workspaceRoot: work }).code, 'target-inside-workspace');

    const archiveInside = path.join(target, 'inside.archive');
    fs.copyFileSync(archiveFile, archiveInside);
    assert.equal(planRestore({ archivePath: archiveInside, targetDir: target }).code, 'archive-inside-target');
    fs.unlinkSync(archiveInside);
    assert.equal(planRestore({ archivePath: archiveFile, targetDir: archiveFile }).code, 'target-is-archive');

    const workspace = openRestoreWorkspace(work);
    const applied = workspace.apply({
      archivePath: archiveFile, targetDir: target, actorId: 'owner', reason: 'Восстановление с проверкой прав', confirm: true, replace: true,
    });
    assert.equal(applied.ok, true, JSON.stringify(applied));
    assert.equal(fs.statSync(target).mode & 0o777, DIR_MODE);
    fs.chmodSync(path.join(target, 'manifest.json'), 0o644);
    const modeCheck = verifyTarget(target);
    assert.equal(modeCheck.ok, false);
    assert.equal(modeCheck.code, 'permissions-mismatch');
  } finally {
    b.cleanup();
  }
});

test('незавершённая подготовка не подменяется готовой целью и не удаляется', () => {
  const b = bench();
  const backupDir = path.join(b.dir, 'backups');
  const archiveFile = path.join(b.dir, 'memory.archive');
  const schemaFile = path.join(b.dir, 'schema.json');
  const work = path.join(b.dir, 'work');
  const target = path.join(b.dir, 'target');
  try {
    fs.writeFileSync(schemaFile, JSON.stringify(schema));
    const store = openStore(backupDir);
    store.configureTier('local');
    const backupId = createBackup(store).backups[0].id;
    assert.equal(packArchive({ backupDir, archiveFile, schemaFile, backupId }).status, 0);

    const plan = planRestore({ archivePath: archiveFile, targetDir: target });
    const staging = `${target}.restore-${plan.restoreId.slice(2, 10)}`;
    fs.mkdirSync(staging, { mode: 0o700 });
    fs.writeFileSync(path.join(staging, 'leftover.txt'), 'обрыв подготовки');

    const workspace = openRestoreWorkspace(work);
    const applied = workspace.apply({
      archivePath: archiveFile, targetDir: target, actorId: 'owner', reason: 'Восстановление после обрыва', confirm: true,
    });
    assert.equal(applied.ok, true, JSON.stringify(applied));
    const stale = listDir(b.dir).filter((name) => name.startsWith(`${path.basename(staging)}.stale-`));
    assert.equal(stale.length, 1, 'незавершённая подготовка отложена, а не удалена');
    assert.equal(fs.readFileSync(path.join(b.dir, stale[0], 'leftover.txt'), 'utf8'), 'обрыв подготовки');
    assert.equal(verifyTarget(target).ok, true);
    assert.equal(fs.existsSync(path.join(target, 'leftover.txt')), false);

    const journal = fs.readFileSync(path.join(work, 'journal.jsonl'), 'utf8').trim().split('\n').map((line) => JSON.parse(line));
    assert.equal(journal.filter((entry) => entry.event === 'staging-quarantined').length, 1);
  } finally {
    b.cleanup();
  }
});

test('инструмент: pack, inspect, plan, restore, verify и status на настоящем пути', () => {
  const b = bench();
  const backupDir = path.join(b.dir, 'backups');
  const archiveFile = path.join(b.dir, 'cli.archive');
  const truncatedFile = path.join(b.dir, 'cli-truncated.archive');
  const schemaFile = path.join(b.dir, 'schema.json');
  const work = path.join(b.dir, 'cli-work');
  const target = path.join(b.dir, 'cli-target');
  try {
    fs.writeFileSync(schemaFile, JSON.stringify(schema));
    const store = openStore(backupDir);
    store.configureTier('local');
    const backupId = createBackup(store).backups[0].id;
    const call = (...args) => spawnSync(process.execPath, ['Rita/tools/mirror-restore.mjs', ...args], { cwd: ROOT, encoding: 'utf8' });

    const packed = packArchive({ backupDir, archiveFile, schemaFile, backupId });
    assert.equal(packed.status, 0, packed.stderr);

    const inspect = call('inspect', '--archive', archiveFile);
    assert.equal(inspect.status, 0, inspect.stderr);
    const view = JSON.parse(inspect.stdout);
    assert.equal(view.source.id, 'src-memory');
    assert.equal(view.revision.sequence, '7');
    assert.deepEqual(view.objects.map((object) => object.id), ['learned', 'notes']);

    const dry = call('plan', '--archive', archiveFile, '--target', target);
    assert.equal(dry.status, 0, dry.stderr);
    assert.equal(JSON.parse(dry.stdout).ok, true);
    assert.equal(fs.existsSync(target), false);

    const noConfirm = call('restore', '--archive', archiveFile, '--target', target, '--work', work, '--actor', 'owner', '--reason', 'Без подтверждения');
    assert.equal(noConfirm.status, 4);
    assert.equal(JSON.parse(noConfirm.stdout).code, 'confirmation-required');
    assert.equal(fs.existsSync(target), false);

    const restored = call('restore', '--archive', archiveFile, '--target', target, '--work', work, '--actor', 'owner-cli', '--reason', 'Проверка инструмента', '--confirm');
    assert.equal(restored.status, 0, restored.stderr);
    assert.equal(JSON.parse(restored.stdout).ok, true);

    const again = call('restore', '--archive', archiveFile, '--target', target, '--work', work, '--actor', 'owner-cli', '--reason', 'Повтор инструмента', '--confirm');
    assert.equal(again.status, 0, again.stderr);
    assert.equal(JSON.parse(again.stdout).repeated, true);

    const verified = call('verify', '--target', target);
    assert.equal(verified.status, 0, verified.stderr);

    const full = fs.readFileSync(archiveFile);
    fs.writeFileSync(truncatedFile, full.subarray(0, full.length - 32));
    const badPlan = call('plan', '--archive', truncatedFile, '--target', path.join(b.dir, 'bad-target'));
    assert.equal(badPlan.status, 3);
    assert.equal(JSON.parse(badPlan.stdout).code, 'archive-truncated');
    assert.equal(fs.existsSync(path.join(b.dir, 'bad-target')), false);

    const status = call('status', '--work', work);
    assert.equal(status.status, 0, status.stderr);
    const viewStatus = JSON.parse(status.stdout);
    assert.equal(viewStatus.restores, 2);
    assert.deepEqual(viewStatus.history.map((entry) => entry.outcome), ['restored', 'already-restored']);
    assert.equal(viewStatus.targets[0].ok, true);
  } finally {
    b.cleanup();
  }
});
