import test from 'node:test';
import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { buildManifest } from '../../Rita/mirror/algorithms.mjs';
import { openStore as openAlgorithmStore } from '../../Rita/tools/mirror-algorithms-store.mjs';
import { openArtifactMirror } from '../../Rita/tools/mirror-artifacts-store.mjs';
import { openAlgorithmRestore, verifyStaging } from '../../Rita/tools/mirror-algorithm-restore-store.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const REGISTRY = path.join(ROOT, 'Rita/mirror/algorithms-registry.json');
const CLI = path.join(ROOT, 'Rita/tools/mirror-algorithm-restore.mjs');
const ISO = '2026-10-29T10:00:00.000Z';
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

const EXTERNAL_FILES = {
  ...DEFAULT_FILES,
  'code/a.mjs': "import { b } from './b.mjs';\nimport cfg from './config.json';\nimport lodash from 'lodash';\nexport const a = b + lodash;\n",
  'code/config.json': '{"value":1}\n',
};

function fixture(files = DEFAULT_FILES) {
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-algorithm-source-'));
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
    remove: (file) => fs.rmSync(path.join(dir, file), { force: true }),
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

function workspace(files = DEFAULT_FILES, options = {}) {
  const base = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-algorithm-restore-'));
  const source = fixture(files);
  const algorithmsStoreDir = path.join(base, 'algorithms-store');
  const destinationRoot = path.join(base, 'destination');
  const mirrorRoot = path.join(destinationRoot, 'algorithms');
  const stagingRoot = path.join(base, 'staging');
  const work = path.join(base, 'work');
  const algorithms = openAlgorithmStore(algorithmsStoreDir, {
    root: source.dir, runtime: { node: null }, clock: () => new Date(ISO),
  });
  const registry = options.registry ?? baseRegistry;
  const published = algorithms.publish({ registry, timestamp: ISO });
  assert.equal(published.ok, true, JSON.stringify(published).slice(0, 500));
  const mirror = openArtifactMirror({
    algorithmsStoreDir,
    repository: source.dir,
    destinationRoot,
    mirrorRoot,
    tier: 'algorithms',
    clock: () => new Date(ISO),
  });
  const mirrored = mirror.mirror({ actorId: 'team', reason: 'release', timestamp: ISO });
  assert.equal(mirrored.ok, true, JSON.stringify(mirrored).slice(0, 500));
  const makeRestore = (more = {}) => openAlgorithmRestore({
    mirror,
    stagingRoot,
    workDir: work,
    compatibility: more.compatibility ?? {},
    environment: more.environment ?? { node: process.version },
    availablePackages: more.availablePackages ?? [],
    activationHandler: more.activationHandler ?? null,
    clock: () => new Date(ISO),
  });
  return {
    base,
    source,
    algorithms,
    published,
    mirrored,
    mirrorRoot,
    stagingRoot,
    work,
    mirror,
    restore: makeRestore(),
    makeRestore,
    objectPath: (artifactId) => path.join(mirrorRoot, 'backups', 'algorithms', mirrored.backupId, 'objects', artifactId),
    cleanup: () => {
      fs.rmSync(base, { recursive: true, force: true });
      source.cleanup();
    },
  };
}

function stagingPath(w, name = 'v1') {
  return path.join(w.stagingRoot, name);
}

function markerOf(dir) {
  return JSON.parse(fs.readFileSync(path.join(dir, '_restore-candidate.json'), 'utf8'));
}

test('совместимость версии, среды и зависимостей проверяется до записи', () => {
  const w = workspace();
  try {
    const old = w.makeRestore({ compatibility: { minVersion: '2.0.0' } }).plan({
      backupId: w.mirrored.backupId, stagingDir: stagingPath(w), timestamp: ISO,
    });
    assert.equal(old.ok, false);
    assert.equal(old.code, 'incompatible-version');
    assert.equal(fs.existsSync(stagingPath(w)), false, 'несовместимая версия не раскладывается');

    const allowed = w.makeRestore({ compatibility: { allowedVersions: ['1.0.0'] } }).plan({
      backupId: w.mirrored.backupId, stagingDir: stagingPath(w), timestamp: ISO,
    });
    assert.equal(allowed.ok, true, JSON.stringify(allowed.checks));
    assert.equal(allowed.code, 'ok');

    const runtime = w.makeRestore({
      compatibility: { nodeMajor: 22 }, environment: { node: 'v20.9.0' },
    }).plan({ backupId: w.mirrored.backupId, stagingDir: stagingPath(w), timestamp: ISO });
    assert.equal(runtime.ok, false);
    assert.equal(runtime.code, 'incompatible-runtime');

    const pinned = w.makeRestore().plan({
      backupId: w.mirrored.backupId,
      stagingDir: stagingPath(w),
      expectedManifestHash: `sha256:${'0'.repeat(64)}`,
      timestamp: ISO,
    });
    assert.equal(pinned.ok, false);
    assert.equal(pinned.code, 'manifest-hash-mismatch');
    assert.equal(fs.existsSync(stagingPath(w)), false);

    const none = w.makeRestore().plan({ stagingDir: stagingPath(w), timestamp: ISO });
    assert.equal(none.ok, false);
    assert.equal(none.code, 'backup-required', 'копия выбирается только явно');
  } finally {
    w.cleanup();
  }
});

test('внешние файлы и пакеты: отсутствие и подмена останавливают восстановление', () => {
  const w = workspace(EXTERNAL_FILES);
  try {
    const external = w.published.manifest.artifacts.find((item) => item.path === 'code/a.mjs');
    assert.deepEqual(external.external.map((item) => item.path), ['code/config.json']);
    assert.deepEqual(w.published.manifest.packages, ['lodash']);

    const missingPackage = w.makeRestore().plan({
      backupId: w.mirrored.backupId, stagingDir: stagingPath(w), timestamp: ISO,
    });
    assert.equal(missingPackage.ok, false);
    assert.equal(missingPackage.code, 'package-unavailable');
    assert.ok(missingPackage.issues.some((item) => item.package === 'lodash'));

    const withPackage = w.makeRestore({ availablePackages: ['lodash'] }).plan({
      backupId: w.mirrored.backupId, stagingDir: stagingPath(w), timestamp: ISO,
    });
    assert.equal(withPackage.ok, true, JSON.stringify(withPackage.checks));
    assert.equal(withPackage.dependencies.external.length, 1);

    w.source.remove('code/config.json');
    const missingExternal = w.makeRestore({ availablePackages: ['lodash'] }).plan({
      backupId: w.mirrored.backupId, stagingDir: stagingPath(w), timestamp: ISO,
    });
    assert.equal(missingExternal.ok, false);
    assert.equal(missingExternal.code, 'dependency-unavailable');
    assert.ok(missingExternal.issues.some((item) => item.path === 'code/config.json'));

    w.source.write('code/config.json', '{"value":2}\n');
    const changedExternal = w.makeRestore({ availablePackages: ['lodash'] }).plan({
      backupId: w.mirrored.backupId, stagingDir: stagingPath(w), timestamp: ISO,
    });
    assert.equal(changedExternal.ok, false);
    assert.equal(changedExternal.code, 'dependency-changed');
    assert.equal(fs.existsSync(stagingPath(w)), false, 'отказ по зависимости не создаёт staging');
  } finally {
    w.cleanup();
  }
});

test('восстановление только в staging, точные байты, candidate и безопасный повтор', () => {
  const w = workspace();
  try {
    const staged = w.restore.restore({
      backupId: w.mirrored.backupId,
      stagingDir: stagingPath(w),
      actorId: 'owner-1',
      reason: 'Восстановление проверенной версии',
      confirm: true,
      timestamp: ISO,
    });
    assert.equal(staged.ok, true, JSON.stringify(staged));
    assert.equal(staged.code, 'candidate');
    assert.equal(staged.status, 'candidate');
    assert.equal(staged.activated, false);
    assert.equal(staged.mechanism, 'none');
    assert.match(staged.manualStep, /не активирована/);
    assert.deepEqual(fs.readFileSync(path.join(stagingPath(w), 'code', 'a.mjs')), fs.readFileSync(w.objectPath('code.a')));
    assert.deepEqual(fs.readFileSync(path.join(stagingPath(w), 'code', 'b.mjs')), fs.readFileSync(w.objectPath('code.b')));
    assert.equal(fs.statSync(stagingPath(w)).mode & 0o777, 0o700);
    assert.equal(fs.statSync(path.join(stagingPath(w), 'code', 'b.mjs')).mode & 0o777, 0o600);

    const marker = markerOf(stagingPath(w));
    assert.equal(marker.status, 'candidate');
    assert.equal(marker.manifestHash, w.published.manifest.hash);
    assert.equal(marker.activation.executed, false);
    assert.equal(marker.source.scope, 'algorithms');
    assert.equal(marker.version, '1.0.0');

    const verified = verifyStaging(stagingPath(w));
    assert.equal(verified.ok, true, JSON.stringify(verified));
    assert.equal(verified.status, 'candidate');
    const manifestBytes = fs.readFileSync(path.join(stagingPath(w), 'manifest.json'));
    assert.equal(marker.manifestBytesHash, sha(manifestBytes), 'отметка связывает точные байты manifest');

    const manifest = JSON.parse(manifestBytes.toString('utf8'));
    fs.writeFileSync(path.join(stagingPath(w), 'manifest.json'), JSON.stringify({ ...manifest, timestamp: '2026-10-29T11:00:00.000Z' }));
    const tamperedManifest = verifyStaging(stagingPath(w));
    assert.equal(tamperedManifest.ok, false);
    assert.equal(tamperedManifest.code, 'manifest-bytes-mismatch', 'смена поля вне корневого хеша видна по точным байтам');
    fs.writeFileSync(path.join(stagingPath(w), 'manifest.json'), manifestBytes);

    const before = fs.statSync(path.join(stagingPath(w), 'code', 'b.mjs')).mtimeMs;
    const again = w.restore.restore({
      backupId: w.mirrored.backupId,
      stagingDir: stagingPath(w),
      actorId: 'owner-2',
      reason: 'Повтор того же восстановления',
      confirm: true,
      timestamp: ISO,
    });
    assert.equal(again.ok, true);
    assert.equal(again.code, 'already-staged');
    assert.equal(fs.statSync(path.join(stagingPath(w), 'code', 'b.mjs')).mtimeMs, before, 'повтор не перезаписывает staging');

    const history = w.restore.history();
    assert.deepEqual(history.map((item) => item.code), ['candidate', 'already-staged']);

    fs.writeFileSync(path.join(stagingPath(w), 'code', 'b.mjs'), 'export const b = 0;\n');
    const changed = w.restore.restore({
      backupId: w.mirrored.backupId,
      stagingDir: stagingPath(w),
      actorId: 'owner-3',
      reason: 'Повтор после изменения staging',
      confirm: true,
      timestamp: ISO,
    });
    assert.equal(changed.ok, false);
    assert.equal(changed.code, 'staging-modified');
    assert.equal(fs.readFileSync(path.join(stagingPath(w), 'code', 'b.mjs'), 'utf8'), 'export const b = 0;\n', 'изменённая область не затёрта');
  } finally {
    w.cleanup();
  }
});

test('пользовательские пути запрещены; непустая и незавершённая staging сохраняются отдельно', () => {
  const w = workspace();
  try {
    const outside = path.join(w.base, 'outside');
    const escaped = w.restore.restore({
      backupId: w.mirrored.backupId, stagingDir: outside, actorId: 'owner', reason: 'Путь вне основания', confirm: true, timestamp: ISO,
    });
    assert.equal(escaped.ok, false);
    assert.equal(escaped.code, 'staging-outside-policy');
    assert.equal(fs.existsSync(outside), false);

    fs.mkdirSync(w.stagingRoot, { recursive: true });
    fs.symlinkSync(path.join(w.base, 'elsewhere'), path.join(w.stagingRoot, 'link'));
    const symlink = w.restore.restore({
      backupId: w.mirrored.backupId, stagingDir: path.join(w.stagingRoot, 'link'), actorId: 'owner', reason: 'Ссылка вместо staging', confirm: true, timestamp: ISO,
    });
    assert.equal(symlink.ok, false);
    assert.equal(symlink.code, 'staging-symlink');

    const occupied = stagingPath(w, 'occupied');
    fs.mkdirSync(occupied, { recursive: true, mode: 0o700 });
    fs.writeFileSync(path.join(occupied, 'leftover.txt'), 'не удалять молча');
    const refused = w.restore.restore({
      backupId: w.mirrored.backupId, stagingDir: occupied, actorId: 'owner', reason: 'Непустая область', confirm: true, timestamp: ISO,
    });
    assert.equal(refused.ok, false);
    assert.equal(refused.code, 'staging-not-empty');
    assert.equal(refused.replaceRequired, true);
    assert.equal(fs.readFileSync(path.join(occupied, 'leftover.txt'), 'utf8'), 'не удалять молча');

    const replaced = w.restore.restore({
      backupId: w.mirrored.backupId, stagingDir: occupied, actorId: 'owner', reason: 'Явная замена staging', confirm: true, replace: true, timestamp: ISO,
    });
    assert.equal(replaced.ok, true, JSON.stringify(replaced));
    assert.ok(replaced.previousDir.endsWith('.stale-2026-10-29T10-00-00-000Z'));
    assert.equal(fs.readFileSync(path.join(replaced.previousDir, 'leftover.txt'), 'utf8'), 'не удалять молча');
    assert.equal(verifyStaging(occupied).ok, true);
    assert.equal(fs.existsSync(path.join(occupied, 'leftover.txt')), false);
  } finally {
    w.cleanup();
  }
});

test('активация: без механизма candidate, отказ механизма сохраняет staging, успех отмечается', () => {
  const w = workspace();
  try {
    const stagingDir = stagingPath(w);
    const staged = w.restore.restore({
      backupId: w.mirrored.backupId, stagingDir, actorId: 'owner', reason: 'Подготовка версии', confirm: true, timestamp: ISO,
    });
    assert.equal(staged.ok, true);

    const noMechanism = w.restore.activate({
      stagingDir, actorId: 'owner', reason: 'Попытка активации', confirm: true, timestamp: ISO,
    });
    assert.equal(noMechanism.ok, false);
    assert.equal(noMechanism.code, 'activation-mechanism-missing');
    assert.equal(noMechanism.status, 'candidate');
    assert.match(noMechanism.manualStep, /DEPLOYMENT/);
    assert.equal(markerOf(stagingDir).status, 'candidate');

    const failing = w.makeRestore({
      activationHandler: () => ({ ok: false, code: 'deploy-refused', reason: 'Сервер не принял версию' }),
    }).activate({ stagingDir, actorId: 'owner', reason: 'Отказ механизма', confirm: true, timestamp: ISO });
    assert.equal(failing.ok, false);
    assert.equal(failing.code, 'deploy-refused');
    assert.equal(failing.status, 'candidate');
    assert.equal(verifyStaging(stagingDir).ok, true, 'отказ активации не портит staging');
    assert.equal(markerOf(stagingDir).status, 'candidate');

    let seen = null;
    const succeeding = w.makeRestore({
      activationHandler: (payload) => { seen = payload; return { ok: true, mechanism: 'test-deploy' }; },
    }).activate({ stagingDir, actorId: 'owner', reason: 'Успешная активация', confirm: true, timestamp: ISO });
    assert.equal(succeeding.ok, true, JSON.stringify(succeeding));
    assert.equal(succeeding.code, 'activated');
    assert.equal(seen.manifest.source.version, '1.0.0');
    const marker = markerOf(stagingDir);
    assert.equal(marker.status, 'activated');
    assert.equal(marker.activation.executed, true);
    assert.equal(marker.activation.mechanism, 'test-deploy');
    assert.equal(marker.activatedAt, ISO);

    const repeat = w.makeRestore().activate({
      stagingDir, actorId: 'owner', reason: 'Повтор активации', confirm: true, timestamp: ISO,
    });
    assert.equal(repeat.ok, true);
    assert.equal(repeat.code, 'already-activated');

    const journal = fs.readFileSync(path.join(w.work, 'journal.jsonl'), 'utf8').trim().split('\n').map((line) => JSON.parse(line));
    assert.equal(journal.filter((item) => item.event === 'activation-refused').length, 2);
    assert.equal(journal.filter((item) => item.event === 'activated').length, 1);

    fs.writeFileSync(path.join(stagingDir, 'code', 'b.mjs'), 'export const b = 7;\n');
    const damaged = w.makeRestore({
      activationHandler: () => ({ ok: true }),
    }).activate({ stagingDir, actorId: 'owner', reason: 'Активация изменённой области', confirm: true, timestamp: ISO });
    assert.equal(damaged.ok, false);
    assert.equal(damaged.code, 'artifact-hash-mismatch', 'изменённая staging не активируется');
  } finally {
    w.cleanup();
  }
});

test('повреждённое зеркало и отказ проверок не создают staging', () => {
  const w = workspace();
  try {
    const object = w.objectPath('code.b');
    const corrupted = Buffer.from('export const b = 6;\n');
    fs.writeFileSync(object, corrupted);

    const plan = w.restore.plan({ backupId: w.mirrored.backupId, stagingDir: stagingPath(w), timestamp: ISO });
    assert.equal(plan.ok, false);
    assert.equal(plan.code, 'artifact-hash-mismatch');
    assert.equal(fs.existsSync(stagingPath(w)), false);

    const restored = w.restore.restore({
      backupId: w.mirrored.backupId, stagingDir: stagingPath(w), actorId: 'owner', reason: 'Повреждённая копия', confirm: true, timestamp: ISO,
    });
    assert.equal(restored.ok, false);
    assert.equal(restored.code, 'artifact-hash-mismatch');
    assert.equal(fs.existsSync(stagingPath(w)), false);
    assert.deepEqual(fs.readFileSync(object), corrupted, 'повреждённая копия не исправляется молча');

    const journal = fs.readFileSync(path.join(w.work, 'journal.jsonl'), 'utf8').trim().split('\n').map((line) => JSON.parse(line));
    assert.equal(journal.filter((item) => item.event === 'restore-refused').length, 1);
  } finally {
    w.cleanup();
  }
});

test('инструмент: plan, restore, verify, activate и status на настоящем пути', () => {
  const w = workspace();
  const common = [
    '--algorithms-store', path.join(w.base, 'algorithms-store'),
    '--repository', w.source.dir,
    '--destination-root', path.join(w.base, 'destination'),
    '--mirror', w.mirrorRoot,
    '--staging-root', w.stagingRoot,
    '--work', w.work,
    '--timestamp', ISO,
  ];
  const stagingDir = stagingPath(w, 'cli');
  const run = (...args) => spawnSync(process.execPath, [CLI, ...args], { encoding: 'utf8' });
  try {
    const plan = run('plan', ...common, '--backup', w.mirrored.backupId, '--staging', stagingDir);
    assert.equal(plan.status, 0, plan.stderr || plan.stdout);
    assert.match(plan.stdout, /"code": "ok"/);

    const noConfirm = run('restore', ...common, '--backup', w.mirrored.backupId, '--staging', stagingDir, '--actor', 'owner', '--reason', 'Без подтверждения');
    assert.equal(noConfirm.status, 4);
    assert.match(noConfirm.stdout, /confirmation-required/);
    assert.equal(fs.existsSync(stagingDir), false);

    const restored = run('restore', ...common, '--backup', w.mirrored.backupId, '--staging', stagingDir, '--actor', 'owner-cli', '--reason', 'Проверка инструмента', '--confirm');
    assert.equal(restored.status, 0, restored.stderr || restored.stdout);
    assert.match(restored.stdout, /"code": "candidate"/);
    assert.equal(fs.readFileSync(path.join(stagingDir, 'code', 'b.mjs'), 'utf8'), 'export const b = 1;\n');

    const verified = run('verify', '--staging', stagingDir);
    assert.equal(verified.status, 0, verified.stderr);
    assert.match(verified.stdout, /"status": "candidate"/);

    const blocked = run('activate', ...common, '--staging', stagingDir, '--actor', 'owner-cli', '--reason', 'Активация', '--confirm');
    assert.equal(blocked.status, 4);
    assert.match(blocked.stdout, /activation-mechanism-missing/);

    const status = run('status', ...common);
    assert.equal(status.status, 0, status.stderr);
    const view = JSON.parse(status.stdout);
    assert.equal(view.restores, 1);
    assert.equal(view.candidates, 1);
    assert.equal(view.activationMechanism, 'none');
    assert.equal(view.stages[0].ok, true);
  } finally {
    w.cleanup();
  }
});

test('настоящий реестр: доверенная версия восстанавливается в staging как candidate', () => {
  const base = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-algorithm-real-'));
  try {
    const registry = JSON.parse(fs.readFileSync(REGISTRY, 'utf8'));
    const algorithmsStoreDir = path.join(base, 'algorithms-store');
    const algorithms = openAlgorithmStore(algorithmsStoreDir, {
      root: ROOT, runtime: { node: null }, clock: () => new Date(ISO),
    });
    const published = algorithms.publish({ registry, timestamp: ISO });
    assert.equal(published.ok, true, JSON.stringify(published).slice(0, 500));
    assert.ok(published.artifactCount >= 170);

    const mirror = openArtifactMirror({
      algorithmsStoreDir,
      repository: ROOT,
      destinationRoot: path.join(base, 'destination'),
      mirrorRoot: path.join(base, 'destination', 'algorithms'),
      tier: 'algorithms',
      clock: () => new Date(ISO),
    });
    const mirrored = mirror.mirror({ actorId: 'test', reason: 'real-registry', timestamp: ISO });
    assert.equal(mirrored.ok, true, JSON.stringify(mirrored).slice(0, 500));

    const restore = openAlgorithmRestore({
      mirror,
      stagingRoot: path.join(base, 'staging'),
      workDir: path.join(base, 'work'),
      compatibility: { minVersion: '2026.1.0' },
      environment: { node: process.version },
      clock: () => new Date(ISO),
    });
    const stagingDir = path.join(base, 'staging', 'release');
    const staged = restore.restore({
      backupId: mirrored.backupId, stagingDir, actorId: 'test', reason: 'Проверка настоящего реестра', confirm: true, timestamp: ISO,
    });
    assert.equal(staged.ok, true, JSON.stringify(staged).slice(0, 500));
    assert.equal(staged.code, 'candidate');
    assert.equal(staged.manifestHash, published.manifest.hash);

    const php = published.manifest.artifacts.find((item) => item.path === 'Rita/brain/api/RitaEngine.php');
    assert.ok(php, 'настоящий PHP-артефакт попал в staging');
    assert.equal(sha(fs.readFileSync(path.join(stagingDir, php.path))), php.hash);
    assert.equal(sha(fs.readFileSync(path.join(ROOT, php.path))), php.hash);

    const verified = verifyStaging(stagingDir);
    assert.equal(verified.ok, true, JSON.stringify(verified).slice(0, 500));
    assert.equal(verified.status, 'candidate');
    assert.equal(verified.artifactCount, published.artifactCount);
  } finally {
    fs.rmSync(base, { recursive: true, force: true });
  }
});
