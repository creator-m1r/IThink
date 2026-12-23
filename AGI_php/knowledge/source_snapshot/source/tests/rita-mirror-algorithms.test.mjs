import test from 'node:test';
import assert from 'node:assert/strict';
import { createHash } from 'node:crypto';
import { spawnSync } from 'node:child_process';
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import {
  buildManifest, compareManifests, describeRegistry, hashArtifacts, normalizeRegistry, validateManifest,
} from '../../Rita/mirror/algorithms.mjs';
import { openStore, scanRegistry } from '../../Rita/tools/mirror-algorithms-store.mjs';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const CLI = path.join(ROOT, 'Rita/tools/mirror-algorithms.mjs');
const REGISTRY = path.join(ROOT, 'Rita/mirror/algorithms-registry.json');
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

function fixture(files = {
  'code/a.mjs': "import { b } from './b.mjs';\nexport const a = b + 1;\n",
  'code/b.mjs': 'export const b = 1;\n',
}) {
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-algorithms-'));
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
    remove: (file) => fs.rmSync(path.join(dir, file)),
    cleanup: () => fs.rmSync(dir, { recursive: true, force: true }),
  };
}

function manifestFor(b, registry = baseRegistry, timestamp = ISO) {
  return buildManifest({
    registry,
    listRootFiles: b.listRootFiles,
    readFile: b.readFile,
    timestamp,
    runtime: { node: null },
  });
}

test('manifest алгоритмов: замыкание зависимостей, версия в хеше и точный ручной расчёт', () => {
  const b = fixture();
  try {
    const manifest = manifestFor(b);
    assert.equal(manifest.status, 'complete');
    assert.deepEqual(manifest.artifacts.map((item) => item.id), ['code.a', 'code.b']);
    const a = manifest.artifacts.find((item) => item.id === 'code.a');
    const bytesA = fs.readFileSync(path.join(b.dir, 'code/a.mjs'));
    assert.equal(a.hash, sha(bytesA));
    assert.equal(a.size, String(bytesA.length));
    assert.deepEqual(a.dependencies, ['code.b'], 'зависимость найдена по импорту, а не объявлена вручную');
    assert.deepEqual(manifest.artifacts.find((item) => item.id === 'code.b').dependencies, []);
    assert.deepEqual(manifest.packages, []);
    assert.equal(manifest.excluded.length, 2);
    assert.ok(manifest.excluded.every((item) => item.kind !== 'algorithm'));

    const bytesB = fs.readFileSync(path.join(b.dir, 'code/b.mjs'));
    const lineA = `code.a 1.0.0 ${bytesA.length} ${sha(bytesA)} code.b  \n`;
    const lineB = `code.b 1.0.0 ${bytesB.length} ${sha(bytesB)}   \n`;
    assert.equal(manifest.hash, sha(Buffer.from(lineA + lineB)), 'корневой хеш считается по строкам id, версии, размера, хеша и зависимостей');
    assert.equal(validateManifest(manifest).ok, true);

    const renamed = manifestFor(b, { ...baseRegistry, version: '1.1.0' });
    assert.notEqual(renamed.hash, manifest.hash, 'смена версии меняет корневой хеш даже при тех же байтах');
    assert.equal(renamed.artifacts[0].version, '1.1.0');

    const tampered = { ...manifest, artifacts: manifest.artifacts.map((item, index) => index === 0 ? { ...item, version: '9.9.9' } : item) };
    assert.equal(validateManifest(tampered).code, 'manifest-hash-mismatch');
    assert.equal(validateManifest({ ...manifest, artifacts: [...manifest.artifacts, manifest.artifacts[0]] }).code, 'invalid-manifest');

    b.write('extra/c.mjs', 'export const c = 3;\n');
    const perFile = manifestFor(b, { ...baseRegistry, files: [{ path: 'extra/c.mjs', version: '2.0.0' }] });
    assert.equal(perFile.artifacts.find((item) => item.id === 'extra.c').version, '2.0.0', 'версия явного файла не теряется');
  } finally {
    b.cleanup();
  }
});

test('алгоритмы отличаются от SQL-данных и пользовательского опыта; небезопасный путь отклоняется', () => {
  assert.throws(() => normalizeRegistry({ ...baseRegistry, roots: [{ path: 'rita/kb', language: 'js' }] }), /данные/);
  assert.throws(() => normalizeRegistry({ ...baseRegistry, roots: [{ path: 'docs', language: 'js' }] }), /данные/);
  assert.throws(() => normalizeRegistry({ ...baseRegistry, files: [{ path: 'code/schema.sql' }] }), /данные/);
  assert.throws(() => normalizeRegistry({ ...baseRegistry, files: [{ path: '../outside.mjs' }] }), /Небезопасный/);
  assert.throws(() => normalizeRegistry({
    ...baseRegistry,
    excluded: [{ id: 'bad', kind: 'algorithm', path: 'code', reason: 'нельзя' }],
  }), /не может быть алгоритмом/);
  const described = describeRegistry(baseRegistry);
  assert.deepEqual(described.excluded.map((item) => item.kind), ['experience', 'knowledge']);
  assert.equal(described.roots[0].path, 'code');
});

test('отсутствующий файл и зависимость без артефакта делают manifest неполным', () => {
  const broken = fixture({
    'code/a.mjs': "import { gone } from './gone.mjs';\nexport const a = gone;\n",
  });
  try {
    const manifest = manifestFor(broken);
    assert.equal(manifest.status, 'partial');
    const a = manifest.artifacts.find((item) => item.id === 'code.a');
    assert.equal(a.status, 'present');
    assert.equal(a.missingDependencies.length, 1);
    assert.equal(a.missingDependencies[0].code, 'dependency-missing');
    assert.equal(a.missingDependencies[0].path, 'code/gone.mjs');
    assert.equal(validateManifest(manifest).ok, true, 'частичный manifest структурно допустим и честно помечен');
    const dishonest = validateManifest({ ...manifest, status: 'complete' });
    assert.equal(dishonest.ok, false);
    assert.equal(dishonest.code, 'dependency-missing', 'полный manifest не может скрывать отсутствующую зависимость');
  } finally {
    broken.cleanup();
  }

  const missing = fixture({ 'code/b.mjs': 'export const b = 2;\n' });
  try {
    const registry = { ...baseRegistry, files: [{ path: 'code/absent.mjs' }] };
    const manifest = manifestFor(missing, registry);
    assert.equal(manifest.status, 'partial');
    const absent = manifest.artifacts.find((item) => item.id === 'code.absent');
    assert.equal(absent.status, 'missing');
    assert.equal(absent.hash, null);
    assert.equal(absent.size, '0');
    assert.equal(validateManifest(manifest).ok, true);
  } finally {
    missing.cleanup();
  }
});

test('настоящий реестр: опубликован manifest всех PHP/JS алгоритмов с ручной сверкой SHA-256', () => {
  const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-algorithms-store-'));
  try {
    const registry = JSON.parse(fs.readFileSync(REGISTRY, 'utf8'));
    const store = openStore(dir, { root: ROOT, runtime: { node: null }, clock: () => new Date(ISO) });
    const result = store.publish({ registry, timestamp: ISO });
    assert.equal(result.ok, true, JSON.stringify(result).slice(0, 500));
    assert.ok(result.artifactCount >= 150, `ожидались все зависимые исходники, получено ${result.artifactCount}`);
    const manifest = result.manifest;
    assert.equal(manifest.status, 'complete');
    assert.equal(manifest.source.scope, 'algorithms');
    assert.equal(manifest.runtime.node, null);
    const php = manifest.artifacts.find((item) => item.path === 'Rita/brain/api/RitaEngine.php');
    const js = manifest.artifacts.find((item) => item.path === 'Rita/js/rita-sort.mjs');
    assert.ok(php && js, 'настоящие PHP и JS алгоритмы попали в перечень');
    assert.equal(php.hash, sha(fs.readFileSync(path.join(ROOT, 'Rita/brain/api/RitaEngine.php'))));
    assert.equal(js.hash, sha(fs.readFileSync(path.join(ROOT, 'Rita/js/rita-sort.mjs'))));
    assert.ok(php.dependencies.includes('server.rita.learning.RitaMind'), 'PHP require_once разобран в зависимость');
    assert.ok(manifest.excluded.some((item) => item.kind === 'knowledge'), 'SQL-знания отделены от алгоритмов');
    assert.ok(manifest.excluded.some((item) => item.kind === 'experience'), 'пользовательский опыт отделён от алгоритмов');
    assert.ok(manifest.artifacts.every((item) => !/\.sql$/.test(item.path)), 'SQL-файлы не выданы за алгоритмы');

    const verified = store.verify({ timestamp: ISO });
    assert.equal(verified.ok, true, JSON.stringify(verified));
    assert.equal(verified.manifestId, result.manifestId);
    const state = store.status();
    assert.equal(state.ok, true);
    assert.equal(state.current.artifactCount, result.artifactCount);
    assert.equal(state.history.length, 1);
    assert.equal(store.inventory().published.manifestId, result.manifestId);
  } finally {
    fs.rmSync(dir, { recursive: true, force: true });
  }
});

test('исчезнувший файл: проверка и сравнение замечают, текущий manifest не подменяется', () => {
  const b = fixture();
  const storeDir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-algorithms-missing-'));
  try {
    const store = openStore(storeDir, { root: b.dir, runtime: { node: null }, clock: () => new Date(ISO) });
    const published = store.publish({ registry: baseRegistry, timestamp: ISO });
    assert.equal(published.ok, true);
    const keptId = published.manifestId;

    b.remove('code/b.mjs');
    const verified = store.verify({ timestamp: ISO });
    assert.equal(verified.ok, false);
    assert.equal(verified.code, 'artifact-missing');
    assert.deepEqual(verified.issues.map((item) => item.id), ['code.b']);

    const checked = store.check({ registry: baseRegistry, timestamp: ISO });
    assert.equal(checked.ok, false);
    assert.ok(checked.changes.some((item) => item.id === 'code.b' && item.code === 'artifact-missing'));

    const refused = store.publish({ registry: baseRegistry, timestamp: ISO });
    assert.equal(refused.ok, false);
    assert.equal(refused.code, 'artifacts-missing');
    assert.equal(store.status().current.manifestId, keptId, 'хороший текущий manifest остался');
    assert.equal(store.status().history.length, 1);
    assert.equal(store.status().refused, 1);

    b.write('code/b.mjs', 'export const b = 1;\n');
    assert.equal(store.verify({ timestamp: ISO }).ok, true, 'возвращённый тот же файл снова совпадает');
  } finally {
    fs.rmSync(storeDir, { recursive: true, force: true });
    b.cleanup();
  }
});

test('смена версии и содержимого видна отдельно, история версий не удаляется', () => {
  const b = fixture();
  const storeDir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-algorithms-version-'));
  try {
    const store = openStore(storeDir, { root: b.dir, runtime: { node: null }, clock: () => new Date(ISO) });
    const first = store.publish({ registry: baseRegistry, timestamp: ISO });
    assert.equal(first.ok, true);

    const bumped = { ...baseRegistry, version: '1.1.0' };
    const beforePublish = store.check({ registry: bumped, timestamp: ISO });
    assert.equal(beforePublish.ok, false);
    assert.ok(beforePublish.changes.every((item) => item.code === 'version-changed' || item.code === 'dependency-changed'));
    assert.equal(store.status().current.manifestId, first.manifestId, 'смена версии не перезаписывает текущий manifest сама');

    const second = store.publish({ registry: bumped, timestamp: ISO });
    assert.equal(second.ok, true);
    assert.notEqual(second.manifestId, first.manifestId);
    assert.equal(store.status().history.length, 2);
    assert.ok(fs.existsSync(path.join(storeDir, 'manifests', `${first.manifestId}.json`)), 'прежний manifest сохранён');
    assert.equal(store.verify({ timestamp: ISO }).ok, true);

    b.write('code/b.mjs', 'export const b = 3;\n');
    const verified = store.verify({ timestamp: ISO });
    assert.equal(verified.ok, false);
    assert.ok(verified.issues.some((item) => item.id === 'code.b' && item.code === 'artifact-changed'));
    const checked = store.check({ registry: bumped, timestamp: ISO });
    assert.ok(checked.changes.some((item) => item.id === 'code.b' && item.code === 'artifact-changed'));
    assert.equal(store.status().history.length, 2, 'проверка не создаёт новую версию');
  } finally {
    fs.rmSync(storeDir, { recursive: true, force: true });
    b.cleanup();
  }
});

test('повторная публикация идемпотентна, зависимость без артефакта не публикуется', () => {
  const b = fixture();
  const storeDir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-algorithms-repeat-'));
  try {
    const store = openStore(storeDir, { root: b.dir, runtime: { node: null }, clock: () => new Date(ISO) });
    assert.equal(store.publish({ registry: baseRegistry, timestamp: ISO }).ok, true);
    const again = store.publish({ registry: baseRegistry, timestamp: '2026-10-28T13:00:00.000Z' });
    assert.equal(again.ok, true);
    assert.equal(again.code, 'already-published');
    assert.equal(again.repeated, true);
    assert.equal(store.status().history.length, 1);
    assert.equal(fs.readdirSync(path.join(storeDir, 'manifests')).length, 1);

    const brokenDir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-algorithms-broken-'));
    try {
      b.write('code/a.mjs', "import { gone } from './gone.mjs';\nexport const a = gone;\n");
      const broken = openStore(brokenDir, { root: b.dir, runtime: { node: null }, clock: () => new Date(ISO) });
      const refused = broken.publish({ registry: baseRegistry, timestamp: ISO });
      assert.equal(refused.ok, false);
      assert.equal(refused.code, 'artifacts-missing');
      assert.equal(refused.dependencyIssues, 1);
      const counted = refused.manifest.artifacts.find((item) => item.id === 'code.gone');
      assert.equal(counted.status, 'missing', 'цель отсутствующей зависимости видна отдельной записью');
      assert.equal(broken.status().current, null);
      assert.equal(broken.status().history.length, 0);
      const auditFile = fs.readdirSync(path.join(brokenDir, 'refused'));
      assert.equal(auditFile.length, 1, 'неполный manifest сохранён для разбора');
    } finally {
      fs.rmSync(brokenDir, { recursive: true, force: true });
    }
  } finally {
    fs.rmSync(storeDir, { recursive: true, force: true });
    b.cleanup();
  }
});

test('инструмент на настоящем пути: inventory, publish, verify, check и коды возврата', () => {
  const b = fixture();
  const storeDir = fs.mkdtempSync(path.join(os.tmpdir(), 'rita-algorithms-cli-'));
  const registryFile = path.join(storeDir, 'registry.json');
  try {
    fs.writeFileSync(registryFile, `${JSON.stringify(baseRegistry, null, 2)}\n`);
    const run = (...args) => spawnSync(process.execPath, [CLI, ...args], { encoding: 'utf8' });

    const inventory = run('inventory', '--registry', registryFile, '--root', b.dir);
    assert.equal(inventory.status, 0, inventory.stderr);
    assert.match(inventory.stdout, /Алгоритмы: 2 из 2/);
    assert.match(inventory.stdout, /Не алгоритмы/);

    const publish = run('publish', '--store', path.join(storeDir, 'store'), '--registry', registryFile, '--root', b.dir, '--timestamp', ISO);
    assert.equal(publish.status, 0, publish.stderr);
    assert.match(publish.stdout, /"artifactCount": 2/);

    const verify = run('verify', '--store', path.join(storeDir, 'store'), '--root', b.dir, '--timestamp', ISO);
    assert.equal(verify.status, 0, verify.stderr);

    const status = run('status', '--store', path.join(storeDir, 'store'));
    assert.equal(status.status, 0);
    assert.match(status.stdout, /"artifactCount": 2/);

    b.write('code/b.mjs', 'export const b = 99;\n');
    const broken = run('verify', '--store', path.join(storeDir, 'store'), '--root', b.dir, '--timestamp', ISO);
    assert.equal(broken.status, 3, 'изменение файла — код 3, а не успех');

    const bumped = { ...baseRegistry, version: '2.0.0' };
    const bumpedFile = path.join(storeDir, 'registry-v2.json');
    fs.writeFileSync(bumpedFile, `${JSON.stringify(bumped, null, 2)}\n`);
    const check = run('check', '--store', path.join(storeDir, 'store'), '--registry', bumpedFile, '--root', b.dir, '--timestamp', ISO);
    assert.equal(check.status, 3);
    assert.match(check.stdout, /version-changed/);
    assert.match(check.stdout, /artifact-changed/);
  } finally {
    fs.rmSync(storeDir, { recursive: true, force: true });
    b.cleanup();
  }
});

test('scanRegistry не пишет в хранилище и совпадает с публикацией по хешу', () => {
  const b = fixture();
  try {
    const scanned = scanRegistry({ registry: baseRegistry, root: b.dir, timestamp: ISO, runtime: null });
    const built = manifestFor(b);
    assert.equal(scanned.hash, built.hash);
    assert.equal(scanned.status, 'complete');
    assert.equal(hashArtifacts(scanned.artifacts), scanned.hash);
    const compared = compareManifests(built, scanned);
    assert.equal(compared.ok, true);
    assert.deepEqual(compared.changes, []);
  } finally {
    b.cleanup();
  }
});
