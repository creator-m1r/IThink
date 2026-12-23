/**
 * Файловое хранилище перечня алгоритмов: публикация manifest с версиями и хешами
 * доверенных PHP/JS исходников, неизменяемая история версий, проверка текущих файлов
 * и сравнение с реестром. Копии байтов здесь не хранятся: manifest фиксирует путь,
 * версию и SHA-256, но не заменяет резервную копию и не доказывает авторство.
 */
import fs from 'node:fs';
import path from 'node:path';
import { createHash } from 'node:crypto';
import {
  MANIFEST_SCHEMA, STATE_SCHEMA, buildManifest, compareManifests, describeRegistry,
  isSafePath, isTimestamp, validateManifest,
} from '../mirror/algorithms.mjs';

const MANIFEST_DIR = 'manifests';
const REFUSED_DIR = 'refused';
const STATE_FILE = 'state.json';
const REGISTRY_FILE = 'registry.json';
const JOURNAL_FILE = 'journal.jsonl';
const SKIP_DIRS = new Set(['.git', 'node_modules', '.claude']);

function sha256Hex(bytes) {
  return createHash('sha256').update(bytes).digest('hex');
}

function fsyncDir(dir) {
  try {
    const fd = fs.openSync(dir, 'r');
    try { fs.fsyncSync(fd); } finally { fs.closeSync(fd); }
  } catch {}
}

function writeAtomic(file, data) {
  const tmp = `${file}.tmp-${process.pid}-${sha256Hex(`${Date.now()}:${Math.random()}`).slice(0, 8)}`;
  const fd = fs.openSync(tmp, 'wx');
  try {
    fs.writeFileSync(fd, data);
    fs.fsyncSync(fd);
  } finally {
    fs.closeSync(fd);
  }
  try {
    fs.renameSync(tmp, file);
  } catch (error) {
    try { fs.unlinkSync(tmp); } catch {}
    throw error;
  }
  fsyncDir(path.dirname(file));
}

function writeImmutable(file, data) {
  fs.mkdirSync(path.dirname(file), { recursive: true });
  try {
    const fd = fs.openSync(file, 'wx');
    try {
      fs.writeFileSync(fd, data);
      fs.fsyncSync(fd);
    } finally {
      fs.closeSync(fd);
    }
  } catch (error) {
    if (error.code !== 'EEXIST') throw error;
    const existing = fs.readFileSync(file);
    if (!existing.equals(Buffer.from(data))) {
      const normalize = (bytes) => {
        const value = JSON.parse(bytes.toString('utf8'));
        return JSON.stringify({ ...value, timestamp: null });
      };
      if (normalize(existing) !== normalize(Buffer.from(data))) {
        throw new Error('Совпал идентификатор, но не содержимое manifest');
      }
    }
    return { repeated: true };
  }
  fsyncDir(path.dirname(file));
  return { repeated: false };
}

function lstatSafe(file) {
  try {
    return fs.lstatSync(file);
  } catch (error) {
    if (error.code === 'ENOENT') return null;
    throw error;
  }
}

function inside(root, file) {
  const base = path.resolve(root);
  const target = path.resolve(base, file);
  return target === base || target.startsWith(`${base}${path.sep}`);
}

function listFiles(root) {
  return (relativeDir) => {
    if (!isSafePath(relativeDir)) throw new Error(`Недопустимый каталог источника: ${relativeDir}`);
    const absolute = path.resolve(root, relativeDir);
    if (!inside(root, relativeDir)) throw new Error('Источник вне корня репозитория');
    const stats = lstatSafe(absolute);
    if (!stats || !stats.isDirectory()) throw new Error(`Каталог источника не найден: ${relativeDir}`);
    const out = [];
    const walk = (dir, prefix) => {
      const entries = fs.readdirSync(dir, { withFileTypes: true }).sort((a, b) => (a.name < b.name ? -1 : a.name > b.name ? 1 : 0));
      for (const entry of entries) {
        if (entry.name.startsWith('.') || SKIP_DIRS.has(entry.name)) continue;
        const absoluteEntry = path.join(dir, entry.name);
        const relativeEntry = `${prefix}/${entry.name}`;
        if (entry.isSymbolicLink()) continue;
        if (entry.isDirectory()) { walk(absoluteEntry, relativeEntry); continue; }
        if (entry.isFile()) out.push(relativeEntry);
      }
    };
    walk(absolute, relativeDir.replace(/\/+$/, ''));
    return out.sort();
  };
}

function readFiles(root) {
  return (relativePath) => {
    if (!isSafePath(relativePath)) return null;
    if (!inside(root, relativePath)) return null;
    const stats = lstatSafe(path.resolve(root, relativePath));
    if (!stats || !stats.isFile() || stats.isSymbolicLink()) return null;
    try {
      return fs.readFileSync(path.resolve(root, relativePath));
    } catch {
      return null;
    }
  };
}

const pad = (value) => String(value).padStart(2, '0');
function utc(clock) {
  const date = clock();
  if (!(date instanceof Date) || Number.isNaN(date.getTime())) throw new Error('Часы вернули неверное время');
  return date.toISOString();
}

function emptyState() {
  return {
    schemaVersion: STATE_SCHEMA,
    current: null,
    history: [],
    lastCheck: null,
    refused: 0,
    updatedAt: null,
  };
}

/** Перечень по реестру и настоящим файлам без записи в хранилище. */
export function scanRegistry({ registry, root = process.cwd(), timestamp, runtime = null }) {
  if (!registry) throw new Error('Нужен реестр алгоритмов');
  if (!isTimestamp(timestamp)) throw new Error('Время перечня должно быть UTC с миллисекундами');
  return buildManifest({
    registry,
    listRootFiles: listFiles(path.resolve(root)),
    readFile: readFiles(path.resolve(root)),
    timestamp,
    runtime: runtime ?? { node: process.version },
  });
}

export function openStore(dir, { clock = () => new Date(), root = process.cwd(), runtime = null } = {}) {
  if (!dir) throw new Error('Нужен каталог хранилища алгоритмов');
  const storeDir = path.resolve(dir);
  const repository = path.resolve(root);
  const statePath = path.join(storeDir, STATE_FILE);
  const registryPath = path.join(storeDir, REGISTRY_FILE);
  const journalPath = path.join(storeDir, JOURNAL_FILE);

  const readState = () => {
    if (!fs.existsSync(statePath)) return emptyState();
    let raw;
    try {
      raw = JSON.parse(fs.readFileSync(statePath, 'utf8'));
    } catch {
      throw new Error('Состояние хранилища алгоритмов повреждено; не сбрасываю его молча');
    }
    if (!raw || raw.schemaVersion !== STATE_SCHEMA || !Array.isArray(raw.history)) {
      throw new Error('Неизвестный формат состояния хранилища алгоритмов');
    }
    return raw;
  };

  const saveState = (state) => {
    fs.mkdirSync(storeDir, { recursive: true });
    writeAtomic(statePath, `${JSON.stringify(state, null, 2)}\n`);
  };

  const journal = (event) => {
    fs.mkdirSync(storeDir, { recursive: true });
    fs.appendFileSync(journalPath, `${JSON.stringify(event)}\n`);
  };

  const manifestPath = (manifestId) => path.join(storeDir, MANIFEST_DIR, `${manifestId}.json`);

  const loadManifest = (manifestId) => {
    const file = manifestPath(manifestId);
    if (!fs.existsSync(file)) return null;
    return JSON.parse(fs.readFileSync(file, 'utf8'));
  };

  const currentManifest = () => {
    const state = readState();
    if (!state.current) return null;
    return { state, manifest: loadManifest(state.current.manifestId) };
  };

  const storedRegistry = () => {
    if (!fs.existsSync(registryPath)) return null;
    try {
      return JSON.parse(fs.readFileSync(registryPath, 'utf8'));
    } catch {
      throw new Error('Копия реестра алгоритмов повреждена');
    }
  };

  const buildFrom = (registry, timestamp) => buildManifest({
    registry,
    listRootFiles: listFiles(repository),
    readFile: readFiles(repository),
    timestamp,
    runtime: runtime ?? { node: process.version },
  });

  const publish = ({ registry, timestamp = utc(clock) } = {}) => {
    if (!registry) throw new Error('Нужен реестр алгоритмов');
    if (!isTimestamp(timestamp)) throw new Error('Время публикации должно быть UTC с миллисекундами');
    let manifest;
    try {
      manifest = buildFrom(registry, timestamp);
    } catch (error) {
      journal({ action: 'publish', at: timestamp, code: 'registry-invalid', reason: error.message });
      return { ok: false, code: 'registry-invalid', reason: error.message };
    }
    const manifestId = manifest.hash.replace(/^sha256:/, '');
    const check = validateManifest(manifest);
    if (!check.ok) {
      journal({ action: 'publish', at: timestamp, manifestId, code: check.code });
      return { ok: false, code: check.code, reason: check.reason, manifest };
    }
    const body = `${JSON.stringify(manifest, null, 2)}\n`;
    if (manifest.status !== 'complete') {
      writeImmutable(path.join(storeDir, REFUSED_DIR, `${manifestId}.json`), body);
      const state = readState();
      state.refused += 1;
      const missing = manifest.artifacts.filter((item) => item.status !== 'present').length;
      const dependencyIssues = manifest.artifacts.reduce((sum, item) => sum + item.missingDependencies.length, 0);
      const code = missing > 0 ? 'artifacts-missing' : dependencyIssues > 0 ? 'dependency-missing' : 'manifest-partial';
      state.lastCheck = {
        at: timestamp,
        kind: 'publish',
        ok: false,
        code,
        manifestId,
        artifactCount: manifest.artifacts.length,
        missing,
        dependencyIssues,
      };
      state.updatedAt = timestamp;
      saveState(state);
      journal({
        action: 'refused', at: timestamp, manifestId, status: manifest.status,
        missing: state.lastCheck.missing, dependencyIssues: state.lastCheck.dependencyIssues,
      });
      return {
        ok: false,
        code: state.lastCheck.code,
        manifest,
        manifestId,
        missing: state.lastCheck.missing,
        dependencyIssues: state.lastCheck.dependencyIssues,
      };
    }
    const written = writeImmutable(manifestPath(manifestId), body);
    const state = readState();
    const entry = {
      manifestId,
      hash: manifest.hash,
      version: manifest.source.version,
      publishedAt: timestamp,
      artifactCount: manifest.artifacts.length,
      status: manifest.status,
    };
    if (!state.history.some((item) => item.manifestId === manifestId)) state.history.push(entry);
    state.current = {
      manifestId,
      hash: manifest.hash,
      version: manifest.source.version,
      publishedAt: timestamp,
      artifactCount: manifest.artifacts.length,
      status: manifest.status,
    };
    state.lastCheck = { at: timestamp, kind: 'publish', ok: true, code: 'published', manifestId };
    state.updatedAt = timestamp;
    saveState(state);
    writeAtomic(registryPath, `${JSON.stringify(registry, null, 2)}\n`);
    if (!written.repeated) journal({ action: 'published', at: timestamp, manifestId, artifactCount: manifest.artifacts.length });
    return {
      ok: true,
      code: written.repeated ? 'already-published' : 'published',
      repeated: written.repeated,
      manifest,
      manifestId,
      artifactCount: manifest.artifacts.length,
      excluded: manifest.excluded.length,
    };
  };

  const verify = ({ timestamp = utc(clock) } = {}) => {
    if (!isTimestamp(timestamp)) throw new Error('Время проверки должно быть UTC с миллисекундами');
    const current = currentManifest();
    if (!current) return { ok: false, code: 'not-published', reason: 'Manifest алгоритмов ещё не опубликован' };
    const check = validateManifest(current.manifest);
    if (!check.ok) {
      journal({ action: 'verify', at: timestamp, manifestId: current.state.current.manifestId, code: check.code });
      return { ok: false, code: check.code, reason: check.reason, manifestId: current.state.current.manifestId };
    }
    const issues = [];
    for (const artifact of current.manifest.artifacts) {
      if (artifact.status === 'missing') {
        issues.push({ id: artifact.id, code: 'artifact-missing', path: artifact.path });
        continue;
      }
      const bytes = readFiles(repository)(artifact.path);
      if (!bytes) {
        issues.push({ id: artifact.id, code: 'artifact-missing', path: artifact.path });
        continue;
      }
      const hash = `sha256:${sha256Hex(bytes)}`;
      if (hash !== artifact.hash) issues.push({ id: artifact.id, code: 'artifact-changed', path: artifact.path });
      else if (String(bytes.length) !== artifact.size) issues.push({ id: artifact.id, code: 'artifact-size-mismatch', path: artifact.path });
      for (const missing of artifact.missingDependencies) {
        issues.push({ id: artifact.id, code: missing.code, specifier: missing.specifier, path: missing.path });
      }
    }
    const state = readState();
    const result = {
      ok: issues.length === 0,
      code: issues.length === 0 ? 'verified' : issues[0].code,
      manifestId: current.state.current.manifestId,
      artifactCount: current.manifest.artifacts.length,
      issues,
      checkedAt: timestamp,
    };
    state.lastCheck = {
      at: timestamp,
      kind: 'verify',
      ok: result.ok,
      code: result.code,
      manifestId: result.manifestId,
      artifactCount: result.artifactCount,
      issueCount: issues.length,
    };
    state.updatedAt = timestamp;
    saveState(state);
    journal({
      action: 'verify', at: timestamp, manifestId: result.manifestId, code: result.code, issueCount: issues.length,
    });
    return result;
  };

  const check = ({ registry, timestamp = utc(clock) } = {}) => {
    if (!isTimestamp(timestamp)) throw new Error('Время сравнения должно быть UTC с миллисекундами');
    const current = currentManifest();
    if (!current) return { ok: false, code: 'not-published', reason: 'Manifest алгоритмов ещё не опубликован' };
    const source = registry ?? storedRegistry();
    if (!source) return { ok: false, code: 'registry-missing', reason: 'Нет ни переданного, ни сохранённого реестра' };
    let fresh;
    try {
      fresh = buildFrom(source, timestamp);
    } catch (error) {
      journal({ action: 'check', at: timestamp, code: 'registry-invalid', reason: error.message });
      return { ok: false, code: 'registry-invalid', reason: error.message };
    }
    const compared = compareManifests(current.manifest, fresh);
    const state = readState();
    state.lastCheck = {
      at: timestamp,
      kind: 'check',
      ok: compared.ok,
      code: compared.code,
      manifestId: current.state.current.manifestId,
      freshHash: fresh.hash,
      changeCount: compared.changes.length,
    };
    state.updatedAt = timestamp;
    saveState(state);
    journal({
      action: 'check', at: timestamp, manifestId: state.lastCheck.manifestId,
      code: compared.code, changeCount: compared.changes.length,
    });
    return { ...compared, checkedAt: timestamp, fresh, current: current.manifest };
  };

  const status = () => {
    const state = readState();
    return {
      ok: Boolean(state.current),
      code: state.current ? 'published' : 'not-published',
      current: state.current,
      lastCheck: state.lastCheck,
      history: state.history.slice(),
      refused: state.refused,
    };
  };

  const history = () => readState().history.slice();

  const inventory = ({ registry } = {}) => {
    const source = registry ?? storedRegistry();
    if (!source) return { ok: false, code: 'registry-missing' };
    const described = describeRegistry(source);
    const current = currentManifest();
    return {
      ok: true,
      ...described,
      published: current ? current.state.current : null,
      algorithms: described.roots.length + described.files.length,
    };
  };

  return { dir: storeDir, root: repository, publish, verify, check, status, history, inventory, loadManifest };
}

export { MANIFEST_SCHEMA, STATE_SCHEMA };
