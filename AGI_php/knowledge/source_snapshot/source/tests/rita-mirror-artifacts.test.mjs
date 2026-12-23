import test from 'node:test';
import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import {
  META_OBJECT_ID, assertTrustedOrigin, buildMirrorObjects, isCodePath, planArtifacts,
  resolveDestination, validateArtifactManifest, validatePlacement,
} from '../../Rita/mirror/artifact-mirror.mjs';
import { buildManifest, hashArtifacts } from '../../Rita/mirror/algorithms.mjs';
import { openStore as openAlgorithmStore } from '../../Rita/tools/mirror-algorithms-store.mjs';
import { openArtifactMirror } from '../../Rita/tools/mirror-artifacts-store.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const REGISTRY = path.join(ROOT, 'Rita/mirror/algorithms-registry.json');
const CLI = path.join(ROOT, 'Rita/tools/mirror-artifacts.mjs');
const ISO = '2026-10-28T12:00:00.000Z';
const sha = (bytes) => `sha256:${createHash('sha256').update(bytes).digest('hex')}`;

const baseRegistry = {
  schemaVersion: 'rita-algorithms-registry/1',
  version: '1.0.0',
  roots: [{ id: 'code', path: 'code', language: 'js', extensions: ['.mjs'] }],
  files: [],
  excluded: [
    { id: 'kb-sql', kind: 'knowledge', path: 'kb', reason: 'SQL-данные, а не алгоритм' },
    { id: 'experience', kind: 'experience', path: 'profile:journal.sqlite', reason: 'Пользовательский опыт' },
  ],
};

const DEFAULT_FILES = {
  'code/a.mjs': "import { b } from './b.mjs';\nexport const a = b + 1;\n",
  'code/b.mjs': 'export const b = 1;\n',
};

function fixture(files = DEFAULT_FILES) {
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-artifacts-source-'));
  for (const [file, text] of Object.entries(files)) {
    const target = path.join(dir, file);
    fs.mkdirSync(path.dirname(target), { recursive: true });
    fs.writeFileSync(target, text);
  }
  const listRootFiles = (relativeDir) => {
    const absolute = path.join(dir, relativeDir);
    if (!fs.existsSync(absolute)) throw new Error('нет каталога');
    const out = [];
    const walk = (current, prefix) => {
      for (const entry of fs.readdirSync(current, { withFileTypes: true })) {
        const relative = `${prefix}/${entry.name}`;
        if (entry.isDirectory()) walk(path.join(current, entry.name), relative);
        else out.push(relative);
      }
    };
    walk(absolute, relativeDir);
    return out.sort();
  };
  const readFile = (relativePath) => {
    const absolute = path.join(dir, relativePath);
    return fs.existsSync(absolute) && fs.statSync(absolute).isFile() ? fs.readFileSync(absolute) : null;
  };
  return {
    dir,
    listRootFiles,
    readFile,
    write: (file, text) => {
      const target = path.join(dir, file);
      fs.mkdirSync(path.dirname(target), { recursive: true });
      fs.writeFileSync(target, text);
    },
    cleanup: () => fs.rmSync(dir, { recursive: true, force: true }),
  };
}

function manifestFor(source, registry = baseRegistry, timestamp = ISO) {
  return buildManifest({
    registry,
    listRootFiles: source.listRootFiles,
    readFile: source.readFile,
    timestamp,
    runtime: { node: null },
  });
}

function workspace(files = DEFAULT_FILES) {
  const base = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-artifacts-mirror-'));
  const source = fixture(files);
  const paths = {
    base,
    source,
    repository: source.dir,
    algorithmsStoreDir: path.join(base, 'algorithms-store'),
    destinationRoot: path.join(base, 'destination'),
    mirrorRoot: path.join(base, 'destination', 'algorithms'),
    activationRoot: path.join(base, 'destination', 'deploy'),
  };
  const algorithms = openAlgorithmStore(paths.algorithmsStoreDir, {
    root: paths.repository, runtime: { node: null }, clock: () => new Date(ISO),
  });
  const published = algorithms.publish({ registry: baseRegistry, timestamp: ISO });
  assert.equal(published.ok, true, JSON.stringify(published));
  const mirror = openArtifactMirror({
    algorithmsStoreDir: paths.algorithmsStoreDir,
    repository: paths.repository,
    destinationRoot: paths.destinationRoot,
    mirrorRoot: paths.mirrorRoot,
    activationRoot: paths.activationRoot,
    tier: 'algorithms',
    clock: () => new Date(ISO),
  });
  return {
    ...paths,
    algorithms,
    mirror,
    published,
    objectPath: (backupId, artifactId) => path.join(paths.mirrorRoot, 'backups', 'algorithms', backupId, 'objects', artifactId),
    cleanup: () => {
      fs.rmSync(base, { recursive: true, force: true });
      source.cleanup();
    },
  };
}

test('перенос доверенных артефактов: точные байты, проверка и идемпотентный повтор', () => {
  const w = workspace();
  try {
    const result = w.mirror.mirror({ actorId: 'team', reason: 'release-1', timestamp: ISO });
    assert.equal(result.ok, true, JSON.stringify(result));
    assert.equal(result.code, 'mirrored');
    assert.equal(result.artifactCount, 2);
    assert.equal(result.independence, 'unknown', 'независимость носителя не выдаётся за проверенную');
    assert.equal(result.manifestHash, w.published.manifest.hash);

    const stored = fs.readFileSync(w.objectPath(result.backupId, 'code.b'));
    assert.equal(sha(stored), sha(fs.readFileSync(path.join(w.repository, 'code/b.mjs'))), 'в зеркале точные байты исходника');
    const meta = JSON.parse(fs.readFileSync(w.objectPath(result.backupId, META_OBJECT_ID), 'utf8'));
    assert.equal(meta.hash, w.published.manifest.hash);
    assert.equal(meta.artifacts.length, 2);

    const verified = w.mirror.verify();
    assert.equal(verified.ok, true, JSON.stringify(verified));
    assert.equal(verified.artifactCount, 2);
    assert.equal(verified.code, 'ok');

    const status = w.mirror.status();
    assert.equal(status.ok, true);
    assert.equal(status.latest.verified, true);
    assert.equal(status.stale, false);
    assert.equal(status.current.manifestHash, w.published.manifest.hash);
    assert.equal(status.latest.manifestHash, w.published.manifest.hash);
    assert.match(status.independenceWarning, /Независимость/);

    const again = w.mirror.mirror({ actorId: 'team', reason: 'release-1', timestamp: ISO });
    assert.equal(again.ok, true);
    assert.equal(again.code, 'already-mirrored');
    assert.equal(again.backupId, result.backupId, 'повторный перенос не создаёт вторую копию');
    assert.equal(w.mirror.history().length, 1);
    assert.equal(fs.readdirSync(path.join(w.mirrorRoot, 'backups', 'algorithms')).length, 1);

    const bumped = openAlgorithmStore(w.algorithmsStoreDir, { root: w.repository, runtime: { node: null }, clock: () => new Date(ISO) });
    assert.equal(bumped.publish({ registry: { ...baseRegistry, version: '1.1.0' }, timestamp: ISO }).ok, true);
    const next = w.mirror.mirror({ actorId: 'team', reason: 'release-2', timestamp: ISO });
    assert.equal(next.ok, true);
    assert.notEqual(next.backupId, result.backupId, 'новая версия даёт отдельную копию');
    assert.equal(w.mirror.history().length, 2);
    assert.equal(fs.existsSync(w.objectPath(result.backupId, 'code.b')), true, 'прежняя копия сохранена');
  } finally {
    w.cleanup();
  }
});

test('изменение исходника останавливает перенос до публикации нового manifest', () => {
  const w = workspace();
  try {
    const first = w.mirror.mirror({ actorId: 'team', reason: 'release-1', timestamp: ISO });
    assert.equal(first.ok, true);

    w.source.write('code/b.mjs', 'export const b = 9;\n');
    const changed = w.mirror.mirror({ actorId: 'team', reason: 'release-1', timestamp: ISO });
    assert.equal(changed.ok, false);
    assert.equal(changed.code, 'source-changed');
    assert.ok(changed.issues.some((item) => item.id === 'code.b'));
    assert.equal(w.mirror.history().length, 1, 'изменённый файл не стал новой копией');
    assert.equal(w.mirror.verify().ok, true, 'существующее зеркало само не повреждено');

    const status = w.mirror.status();
    assert.equal(status.stale, true, 'текущий исходник отличается от зеркала');

    assert.equal(w.algorithms.publish({ registry: baseRegistry, timestamp: ISO }).ok, true, 'новый manifest фиксирует изменённый файл');
    const next = w.mirror.mirror({ actorId: 'team', reason: 'release-2', timestamp: ISO });
    assert.equal(next.ok, true);
    assert.notEqual(next.backupId, first.backupId);
    assert.equal(w.mirror.history().length, 2);
    assert.equal(w.mirror.verify({ backupId: next.backupId }).ok, true);
  } finally {
    w.cleanup();
  }
});

test('повреждение зеркала обнаруживается и не перезаписывается повтором', () => {
  const w = workspace();
  try {
    const first = w.mirror.mirror({ actorId: 'team', reason: 'release-1', timestamp: ISO });
    assert.equal(first.ok, true);
    const object = w.objectPath(first.backupId, 'code.b');
    const corrupted = Buffer.from('export const b = 6;\n');
    fs.writeFileSync(object, corrupted);

    const verified = w.mirror.verify({ backupId: first.backupId });
    assert.equal(verified.ok, false);
    assert.equal(verified.code, 'artifact-hash-mismatch');
    assert.ok(verified.issues.some((item) => item.id === 'code.b' && item.code === 'artifact-hash-mismatch'));

    const status = w.mirror.status();
    assert.equal(status.latest.verified, false);
    assert.equal(status.code, 'mirror-degraded');

    const repeat = w.mirror.mirror({ actorId: 'team', reason: 'release-1', timestamp: ISO });
    assert.equal(repeat.ok, false);
    assert.equal(repeat.code, 'mirror-corrupt');
    assert.deepEqual(fs.readFileSync(object), corrupted, 'повреждённая копия не перезаписана молча');

    const activated = w.mirror.activate({
      target: path.join(w.activationRoot, 'live'), confirm: true, actorId: 'team', reason: 'release-1', timestamp: ISO,
    });
    assert.equal(activated.ok, false);
    assert.equal(activated.code, 'no-verified-mirror');
    assert.equal(fs.existsSync(path.join(w.activationRoot, 'live')), false);
  } finally {
    w.cleanup();
  }
});

test('пользовательские пути и код из базы запрещены; активация только внутри основания', () => {
  assert.equal(resolveDestination({ base: '/tmp/policy', requested: '/tmp/other' }).code, 'destination-outside-policy');
  assert.equal(resolveDestination({ base: '/tmp/policy', requested: '/tmp/policy' }).code, 'destination-is-policy-root');
  assert.equal(resolveDestination({ base: '/tmp/policy', requested: '/tmp/policy/../escape' }).code, 'destination-outside-policy');
  assert.equal(resolveDestination({ base: '/tmp/policy', requested: '/tmp/policy/mirror' }).ok, true);

  assert.equal(validatePlacement({
    repository: '/srv/repo', mirrorRoot: '/srv/repo/mirror', destinationRoot: '/srv',
  }).code, 'destination-inside-source');
  assert.equal(validatePlacement({
    repository: '/srv/repo', mirrorRoot: '/srv/dest/mirror', destinationRoot: '/srv/dest',
    activationRoot: '/srv/dest/mirror/live',
  }).code, 'activation-overlaps-mirror');

  const base = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-artifacts-policy-'));
  try {
    assert.throws(() => openArtifactMirror({
      algorithmsStoreDir: path.join(base, 'algorithms'),
      repository: path.join(base, 'repo'),
      destinationRoot: path.join(base, 'destination'),
      mirrorRoot: path.join(base, 'outside'),
      tier: 'algorithms',
      clock: () => new Date(ISO),
    }), /destination-outside-policy/);
  } finally {
    fs.rmSync(base, { recursive: true, force: true });
  }

  assert.equal(assertTrustedOrigin('repository').ok, true);
  assert.equal(assertTrustedOrigin('database').code, 'untrusted-origin-database');
  assert.equal(assertTrustedOrigin('user').code, 'untrusted-origin-user');
  assert.equal(isCodePath('code/a.mjs'), true);
  assert.equal(isCodePath('code/schema.sql'), false);
  assert.equal(isCodePath('data/a.mjs'), false);

  const source = fixture();
  try {
    const manifest = manifestFor(source);
    const fromDb = planArtifacts({ manifest, readSource: source.readFile, origin: 'database' });
    assert.equal(fromDb.ok, false);
    assert.equal(fromDb.code, 'untrusted-origin-database');

    const reservedArtifacts = manifest.artifacts
      .map((item, index) => index === 0 ? { ...item, id: META_OBJECT_ID } : item)
      .sort((a, b) => (a.id < b.id ? -1 : a.id > b.id ? 1 : 0));
    const reserved = { ...manifest, artifacts: reservedArtifacts, hash: hashArtifacts(reservedArtifacts) };
    assert.equal(planArtifacts({ manifest: reserved, readSource: source.readFile }).code, 'reserved-id');

    const data = {
      ...manifest,
      artifacts: manifest.artifacts.map((item, index) => index === 0 ? { ...item, path: 'code/schema.sql' } : item),
    };
    data.hash = hashArtifacts(data.artifacts);
    assert.equal(validateArtifactManifest(data).code, 'manifest-invalid');

    assert.equal(buildMirrorObjects({ manifest, artifacts: manifest.artifacts }).code, 'artifact-bytes-missing');
  } finally {
    source.cleanup();
  }
});

test('активация: подтверждение, автор и причина, повтор и явная замена', () => {
  const w = workspace();
  try {
    const mirrored = w.mirror.mirror({ actorId: 'team', reason: 'release-1', timestamp: ISO });
    assert.equal(mirrored.ok, true);
    const target = path.join(w.activationRoot, 'live');

    assert.equal(w.mirror.activate({ target, timestamp: ISO }).code, 'confirmation-required');
    assert.equal(w.mirror.activate({ target, confirm: true, actorId: 'team', timestamp: ISO }).code, 'reason-required');
    assert.equal(w.mirror.activate({ target, confirm: true, reason: 'release-1', timestamp: ISO }).code, 'actor-required');
    assert.equal(w.mirror.activate({
      target: path.join(w.base, 'outside'), confirm: true, actorId: 'team', reason: 'release-1', timestamp: ISO,
    }).code, 'target-outside-policy');
    fs.mkdirSync(w.activationRoot, { recursive: true });
    fs.symlinkSync(path.join(w.base, 'elsewhere'), path.join(w.activationRoot, 'link'));
    assert.equal(w.mirror.activate({
      target: path.join(w.activationRoot, 'link'), confirm: true, actorId: 'team', reason: 'release-1', timestamp: ISO,
    }).code, 'target-symlink');

    const activated = w.mirror.activate({ target, confirm: true, actorId: 'team', reason: 'release-1', timestamp: ISO });
    assert.equal(activated.ok, true, JSON.stringify(activated));
    assert.equal(activated.code, 'activated');
    assert.equal(fs.readFileSync(path.join(target, 'code/b.mjs'), 'utf8'), 'export const b = 1;\n');
    const marker = JSON.parse(fs.readFileSync(path.join(target, '_mirror-active.json'), 'utf8'));
    assert.equal(marker.manifestHash, mirrored.manifestHash);
    assert.equal(marker.executed, false, 'активация только раскладывает файлы и не исполняет код');
    assert.equal(marker.artifactCount, 2);

    const repeat = w.mirror.activate({ target, confirm: true, actorId: 'team', reason: 'release-1', timestamp: ISO });
    assert.equal(repeat.ok, true);
    assert.equal(repeat.code, 'already-active');
    assert.equal(fs.readdirSync(w.activationRoot).filter((name) => name.includes('.replaced-')).length, 0);

    fs.writeFileSync(path.join(target, 'code/b.mjs'), 'export const b = 0;\n');
    const modified = w.mirror.activate({ target, confirm: true, actorId: 'team', reason: 'release-1', timestamp: ISO });
    assert.equal(modified.ok, false);
    assert.equal(modified.code, 'target-modified');
    assert.equal(fs.readFileSync(path.join(target, 'code/b.mjs'), 'utf8'), 'export const b = 0;\n', 'изменённая цель не перезаписана');

    const replaced = w.mirror.activate({
      target, confirm: true, actorId: 'team', reason: 'restore-trusted', replace: true, timestamp: ISO,
    });
    assert.equal(replaced.ok, true);
    assert.equal(replaced.code, 'activated');
    assert.ok(replaced.previousTarget.endsWith('.replaced-2026-10-28T12-00-00-000Z') || replaced.previousTarget.includes('.replaced-'));
    assert.equal(fs.readFileSync(path.join(replaced.previousTarget, 'code/b.mjs'), 'utf8'), 'export const b = 0;\n', 'прежняя цель сохранена');
    assert.equal(fs.readFileSync(path.join(target, 'code/b.mjs'), 'utf8'), 'export const b = 1;\n');

    const events = w.mirror.activations().map((item) => item.event);
    assert.ok(events.includes('activated'));
    assert.ok(events.includes('activation-repeat'));
  } finally {
    w.cleanup();
  }
});

test('инструмент на настоящем пути: mirror, verify, повтор, повреждение и активация', () => {
  const w = workspace();
  const common = [
    '--algorithms-store', w.algorithmsStoreDir,
    '--repository', w.repository,
    '--destination-root', w.destinationRoot,
    '--mirror', w.mirrorRoot,
    '--activation-root', w.activationRoot,
    '--timestamp', ISO,
  ];
  const run = (...args) => spawnSync(process.execPath, [CLI, ...args], { encoding: 'utf8' });
  try {
    const first = run('mirror', ...common, '--actor', 'team', '--reason', 'release-1');
    assert.equal(first.status, 0, first.stderr);
    assert.match(first.stdout, /"code": "mirrored"/);

    const verify = run('verify', ...common);
    assert.equal(verify.status, 0, verify.stderr);

    const repeat = run('mirror', ...common, '--actor', 'team', '--reason', 'release-1');
    assert.equal(repeat.status, 0, repeat.stderr);
    assert.match(repeat.stdout, /"code": "already-mirrored"/);

    const history = run('history', ...common);
    assert.equal(history.status, 0);

    const live = path.join(w.activationRoot, 'live');
    const activated = run('activate', ...common, '--target', live, '--confirm', '--actor', 'team', '--reason', 'release-1');
    assert.equal(activated.status, 0, activated.stderr);
    assert.match(activated.stdout, /"code": "activated"/);
    assert.equal(fs.readFileSync(path.join(live, 'code/b.mjs'), 'utf8'), 'export const b = 1;\n');

    const backupId = JSON.parse(first.stdout).backupId;
    fs.writeFileSync(w.objectPath(backupId, 'code.b'), Buffer.from('export const b = 6;\n'));
    const broken = run('verify', ...common);
    assert.equal(broken.status, 3);
    assert.match(broken.stdout, /artifact-hash-mismatch/);

    const refused = run('mirror', ...common, '--actor', 'team', '--reason', 'release-1');
    assert.equal(refused.status, 3);
    assert.match(refused.stdout, /mirror-corrupt/);

    const blocked = run('activate', ...common, '--target', path.join(w.activationRoot, 'other'),
      '--confirm', '--actor', 'team', '--reason', 'release-1');
    assert.equal(blocked.status, 3, 'повреждённое зеркало не активируется');
    assert.match(blocked.stdout, /no-verified-mirror/);
  } finally {
    w.cleanup();
  }
});

test('настоящий реестр: зеркало всех PHP/JS артефактов совпадает с manifest', () => {
  const base = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-artifacts-real-'));
  try {
    const registry = JSON.parse(fs.readFileSync(REGISTRY, 'utf8'));
    const algorithmsStoreDir = path.join(base, 'algorithms-store');
    const algorithms = openAlgorithmStore(algorithmsStoreDir, {
      root: ROOT, runtime: { node: null }, clock: () => new Date(ISO),
    });
    const published = algorithms.publish({ registry, timestamp: ISO });
    assert.equal(published.ok, true, JSON.stringify(published).slice(0, 500));
    assert.ok(published.artifactCount >= 150);

    const mirror = openArtifactMirror({
      algorithmsStoreDir,
      repository: ROOT,
      destinationRoot: path.join(base, 'destination'),
      mirrorRoot: path.join(base, 'destination', 'algorithms'),
      activationRoot: path.join(base, 'destination', 'deploy'),
      tier: 'algorithms',
      clock: () => new Date(ISO),
    });
    const result = mirror.mirror({ actorId: 'test', reason: 'real-registry', timestamp: ISO });
    assert.equal(result.ok, true, JSON.stringify(result).slice(0, 500));
    assert.equal(result.artifactCount, published.artifactCount);
    assert.equal(result.manifestHash, published.manifest.hash);

    const verified = mirror.verify();
    assert.equal(verified.ok, true, JSON.stringify(verified).slice(0, 500));
    assert.equal(verified.artifactCount, published.artifactCount);

    const php = published.manifest.artifacts.find((item) => item.path === 'Rita/brain/api/RitaEngine.php');
    assert.ok(php, 'настоящий PHP-артефакт попал в зеркало');
    const stored = fs.readFileSync(path.join(base, 'destination', 'algorithms', 'backups', 'algorithms', result.backupId, 'objects', php.id));
    assert.equal(sha(stored), php.hash, 'байты PHP в зеркале совпадают с manifest');
    assert.equal(sha(fs.readFileSync(path.join(ROOT, 'Rita/brain/api/RitaEngine.php'))), php.hash);
  } finally {
    fs.rmSync(base, { recursive: true, force: true });
  }
});
