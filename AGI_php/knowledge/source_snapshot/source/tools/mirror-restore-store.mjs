/**
 * Файловое восстановление памяти: dry-run, изолированная цель, проверка схемы, прав
 * и точных байтов до переключения, сохранение прежней цели и источника, история.
 * Архив — снимок проверенной версионированной копии, а не живая реплика; сам хеш
 * не подтверждает достоверность фактов.
 */
import fs from 'node:fs';
import path from 'node:path';
import { createHash } from 'node:crypto';
import { digest, validateManifest } from '../mirror/backup.mjs';
import {
  DIR_MODE, FILE_MODE, STATE_SCHEMA, buildMarker, buildPlan, checkPayloadSchema,
  checkSchemaAgainstManifest, decodeArchive, judgePermissions,
  normalizeSchema, validateMarker,
} from '../mirror/restore.mjs';

const sha = (bytes) => `sha256:${createHash('sha256').update(bytes).digest('hex')}`;

function fsyncDir(dir) {
  try {
    const fd = fs.openSync(dir, 'r');
    try { fs.fsyncSync(fd); } finally { fs.closeSync(fd); }
  } catch {}
}

function writeAtomic(file, data) {
  const tmp = `${file}.tmp-${process.pid}-${createHash('sha256').update(`${Date.now()}:${Math.random()}`).digest('hex').slice(0, 8)}`;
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

function writeExact(file, bytes, mode = FILE_MODE) {
  fs.mkdirSync(path.dirname(file), { recursive: true, mode: DIR_MODE });
  const fd = fs.openSync(file, 'wx', mode);
  try {
    fs.writeFileSync(fd, bytes);
    fs.fsyncSync(fd);
  } finally {
    fs.closeSync(fd);
  }
  fs.chmodSync(file, mode);
}

function mkdirExact(dir) {
  const missing = [];
  let current = path.resolve(dir);
  while (!fs.existsSync(current)) {
    missing.push(current);
    const parent = path.dirname(current);
    if (parent === current) break;
    current = parent;
  }
  for (const item of missing.reverse()) {
    fs.mkdirSync(item, { mode: DIR_MODE });
    fs.chmodSync(item, DIR_MODE);
  }
}

const pad = (value) => String(value).padStart(2, '0');
function stamp(clock) {
  const date = clock();
  return `${date.getUTCFullYear()}${pad(date.getUTCMonth() + 1)}${pad(date.getUTCDate())}`
    + `T${pad(date.getUTCHours())}${pad(date.getUTCMinutes())}${pad(date.getUTCSeconds())}`
    + `.${String(date.getUTCMilliseconds()).padStart(3, '0')}Z`;
}

function lstatSafe(file) {
  try {
    return fs.lstatSync(file);
  } catch (error) {
    if (error.code === 'ENOENT') return null;
    throw error;
  }
}

function nearestExisting(dir) {
  let current = path.resolve(dir);
  while (true) {
    const stats = lstatSafe(current);
    if (stats) return { path: current, stats };
    const parent = path.dirname(current);
    if (parent === current) return null;
    current = parent;
  }
}

export function loadArchive(archivePath) {
  let bytes;
  try {
    bytes = fs.readFileSync(archivePath);
  } catch (error) {
    if (error.code === 'ENOENT') return { ok: false, code: 'archive-missing', reason: 'Файл архива не найден' };
    return { ok: false, code: 'archive-unreadable', reason: 'Файл архива не читается' };
  }
  const decoded = decodeArchive(bytes);
  if (!decoded.ok) return decoded;
  return { ...decoded, archivePath: path.resolve(archivePath), bytes };
}

function readMarker(dir) {
  const file = path.join(dir, '_restore.json');
  if (!fs.existsSync(file)) return { marker: null, corrupt: false };
  try {
    return { marker: JSON.parse(fs.readFileSync(file, 'utf8')), corrupt: false };
  } catch {
    return { marker: null, corrupt: true };
  }
}

/** Проверка уже разложенной цели: состав, точные байты, схема, права и отметка. */
export function verifyRestored(dir, expected = null) {
  const target = path.resolve(dir);
  const stats = lstatSafe(target);
  if (!stats) return { ok: false, code: 'target-missing', reason: 'Цель отсутствует' };
  if (stats.isSymbolicLink()) return { ok: false, code: 'target-symlink', reason: 'Цель — символическая ссылка' };
  if (!stats.isDirectory()) return { ok: false, code: 'target-not-directory', reason: 'Цель не каталог' };
  const dirMode = stats.mode & 0o777;
  if (dirMode !== DIR_MODE) {
    return { ok: false, code: 'permissions-mismatch', reason: `Права каталога ${dirMode.toString(8)}, нужны ${DIR_MODE.toString(8)}` };
  }
  let schema;
  try {
    schema = normalizeSchema(JSON.parse(fs.readFileSync(path.join(target, 'schema.json'), 'utf8')));
  } catch (error) {
    return { ok: false, code: fs.existsSync(path.join(target, 'schema.json')) ? 'schema-invalid' : 'schema-missing', reason: error.message };
  }
  let manifest;
  let manifestBytes;
  try {
    manifestBytes = fs.readFileSync(path.join(target, 'manifest.json'));
    manifest = JSON.parse(manifestBytes.toString('utf8'));
  } catch (error) {
    return { ok: false, code: 'manifest-invalid', reason: error.message };
  }
  const expectedFiles = new Set(['manifest.json', 'schema.json', '_restore.json', ...schema.objects.map((item) => item.path)]);
  const requiredFiles = new Set(['manifest.json', 'schema.json', '_restore.json',
    ...schema.objects.filter((item) => item.required).map((item) => item.path)]);
  const expectedDirs = new Set();
  for (const object of schema.objects) {
    const segments = object.path.split('/');
    for (let index = 1; index < segments.length; index++) expectedDirs.add(segments.slice(0, index).join('/'));
  }
  const walk = (relative) => {
    const abs = relative ? path.join(target, ...relative.split('/')) : target;
    for (const name of fs.readdirSync(abs).sort()) {
      const next = relative ? `${relative}/${name}` : name;
      const stats = lstatSafe(path.join(target, ...next.split('/')));
      if (!stats) return { ok: false, code: 'unexpected-file', reason: `Пропал элемент цели: ${next}` };
      if (stats.isSymbolicLink()) return { ok: false, code: 'unexpected-file', reason: `Символическая ссылка в цели: ${next}` };
      if (stats.isDirectory()) {
        if (!expectedDirs.has(next)) return { ok: false, code: 'unexpected-file', reason: `Лишний каталог в цели: ${next}` };
        const nested = walk(next);
        if (!nested.ok) return nested;
      } else if (!expectedFiles.has(next)) {
        return { ok: false, code: 'unexpected-file', reason: `Лишний файл в цели: ${next}` };
      }
    }
    return { ok: true, code: 'ok' };
  };
  const tree = walk('');
  if (!tree.ok) return tree;
  for (const relative of requiredFiles) {
    if (!lstatSafe(path.join(target, ...relative.split('/')))) {
      return { ok: false, code: 'payload-missing', reason: `Нет файла ${relative}` };
    }
  }
  for (const name of ['manifest.json', 'schema.json', '_restore.json']) {
    const fileStats = lstatSafe(path.join(target, name));
    if (!fileStats) continue;
    if (!fileStats.isFile() || (fileStats.mode & 0o777) !== FILE_MODE) {
      return { ok: false, code: 'permissions-mismatch', reason: `Права служебного файла ${name} не ${FILE_MODE.toString(8)}` };
    }
  }
  const payloads = {};
  for (const object of schema.objects) {
    const file = path.join(target, object.path);
    const fileStats = lstatSafe(file);
    if (!fileStats) {
      if (object.required) return { ok: false, code: 'payload-missing', reason: `Нет файла объекта ${object.id}` };
      continue;
    }
    if (fileStats.isSymbolicLink() || !fileStats.isFile()) {
      return { ok: false, code: 'payload-not-file', reason: `Объект ${object.id} не обычный файл` };
    }
    const mode = fileStats.mode & 0o777;
    if (mode !== FILE_MODE) {
      return { ok: false, code: 'permissions-mismatch', reason: `Права файла ${object.id}: ${mode.toString(8)}, нужны ${FILE_MODE.toString(8)}` };
    }
    const segments = object.path.split('/').slice(0, -1);
    for (let index = 1; index <= segments.length; index++) {
      const part = path.join(target, ...segments.slice(0, index));
      const partStats = lstatSafe(part);
      if (!partStats || !partStats.isDirectory() || (partStats.mode & 0o777) !== DIR_MODE) {
        return { ok: false, code: 'permissions-mismatch', reason: `Права каталога объекта ${object.id} не ${DIR_MODE.toString(8)}` };
      }
    }
    payloads[object.id] = fs.readFileSync(file);
  }
  const manifestCheck = validateManifest(manifest, payloads);
  if (!manifestCheck.ok) return { ok: false, code: manifestCheck.code, reason: manifestCheck.reason };
  const mapped = checkSchemaAgainstManifest(schema, manifest);
  if (!mapped.ok) return { ok: false, code: mapped.code, reason: mapped.reason };
  const payloadCheck = checkPayloadSchema(schema, payloads);
  if (!payloadCheck.ok) return { ok: false, code: payloadCheck.code, reason: payloadCheck.reason };
  const read = readMarker(target);
  if (!read.marker) {
    return { ok: false, code: read.corrupt ? 'marker-corrupt' : 'marker-missing', reason: 'Нет годной отметки восстановления' };
  }
  const markerCheck = validateMarker(read.marker);
  if (!markerCheck.ok) return markerCheck;
  const manifestHash = digest(manifestBytes);
  if (read.marker.manifestHash !== manifestHash) return { ok: false, code: 'marker-mismatch', reason: 'Отметка не совпадает с manifest.json' };
  if (read.marker.manifestRootHash !== manifest.hash) return { ok: false, code: 'marker-mismatch', reason: 'Отметка не совпадает с корневым хешем' };
  if (expected) {
    const pairs = [
      ['restoreId', read.marker.restoreId, expected.restoreId],
      ['archiveHash', read.marker.archiveHash, expected.archiveHash],
      ['manifestHash', read.marker.manifestHash, expected.manifestHash],
      ['manifestRootHash', read.marker.manifestRootHash, expected.manifestRootHash],
      ['target', read.marker.target, expected.target],
    ];
    for (const [field, actual, wanted] of pairs) {
      if (wanted !== undefined && actual !== wanted) {
        return { ok: false, code: 'marker-mismatch', reason: `Цель восстановлена не этим архивом: ${field}` };
      }
    }
  }
  return {
    ok: true,
    code: 'ok',
    marker: read.marker,
    manifest,
    manifestHash,
    schema,
    objects: manifest.objects.length,
    bytes: manifest.objects.reduce((total, object) => total + Number(object.size), 0),
    records: payloadCheck.records,
  };
}

function inspectTarget(target) {
  const stats = lstatSafe(target);
  if (!stats) return { exists: false, isDirectory: false, isSymlink: false, entries: [], marker: null, markerCorrupt: false, verified: false };
  const state = {
    exists: true,
    isDirectory: stats.isDirectory(),
    isSymlink: stats.isSymbolicLink(),
    mode: stats.mode,
    uid: typeof stats.uid === 'number' ? stats.uid : null,
    entries: [],
    marker: null,
    markerCorrupt: false,
    verified: false,
  };
  if (!state.isDirectory || state.isSymlink) return state;
  state.entries = fs.readdirSync(target).sort();
  const read = readMarker(target);
  state.marker = read.marker;
  state.markerCorrupt = read.corrupt;
  if (read.marker) {
    const check = verifyRestored(target, {
      restoreId: read.marker.restoreId,
      archiveHash: read.marker.archiveHash,
      manifestHash: read.marker.manifestHash,
      manifestRootHash: read.marker.manifestRootHash,
      target: read.marker.target,
    });
    state.verified = check.ok === true;
    state.verifyCode = check.code;
  }
  return state;
}

function assemblePlan({
  archive, archivePath, targetDir, replace = false, platform = process.platform,
  expectedUid = null, workspaceRoot = null,
} = {}) {
  const target = path.resolve(targetDir);
  const archiveAbs = path.resolve(archivePath);
  const state = inspectTarget(target);
  const parent = nearestExisting(path.dirname(target));
  const permissions = judgePermissions({
    platform,
    expectedUid,
    target: state,
    parent: parent ? { exists: true, mode: parent.stats.mode, uid: parent.stats.uid } : { exists: false },
  });
  const relations = {
    targetIsArchive: archiveAbs === target,
    archiveInsideTarget: archiveAbs.startsWith(`${target}${path.sep}`),
    targetInsideWorkspace: Boolean(workspaceRoot) && (() => {
      const root = path.resolve(workspaceRoot);
      return target === root || target.startsWith(`${root}${path.sep}`);
    })(),
  };
  const plan = buildPlan({ archive, target, targetState: state, permissions, relations, replace });
  return { ...plan, archive, archivePath: archiveAbs };
}

export function planRestore({
  archivePath, targetDir, replace = false, platform = process.platform,
  expectedUid = null, workspaceRoot = null,
} = {}) {
  if (typeof archivePath !== 'string' || archivePath.length === 0) return { ok: false, code: 'archive-missing', reason: 'Не указан архив' };
  if (typeof targetDir !== 'string' || targetDir.length === 0) return { ok: false, code: 'target-required', reason: 'Не указана цель восстановления' };
  const archive = loadArchive(archivePath);
  if (!archive.ok) return archive;
  return assemblePlan({ archive, archivePath, targetDir, replace, platform, expectedUid, workspaceRoot });
}

export function verifyTarget(targetDir, expected = null) {
  return verifyRestored(targetDir, expected);
}

export function describeRestorePlan(plan) {
  return {
    ok: plan.ok,
    code: plan.code,
    reason: plan.reason,
    restoreId: plan.restoreId,
    archiveHash: plan.archiveHash,
    manifestHash: plan.manifestHash,
    source: plan.source,
    revision: plan.revision,
    target: plan.target,
    objects: plan.objects,
    bytes: plan.bytes,
    repeated: plan.repeated === true,
    replaceRequired: plan.replaceRequired === true,
    previousRequired: plan.previousRequired === true,
    checks: plan.checks,
    warnings: plan.warnings,
    actions: plan.actions,
    integrityNote: plan.integrityNote,
  };
}

function emptyState() {
  return { schema: STATE_SCHEMA, restores: [] };
}

export function openRestoreWorkspace(root, { clock = () => new Date() } = {}) {
  const workRoot = path.resolve(root);
  fs.mkdirSync(workRoot, { recursive: true });
  const stateFile = path.join(workRoot, 'state.json');
  const journalFile = path.join(workRoot, 'journal.jsonl');
  let state;
  if (fs.existsSync(stateFile)) {
    state = JSON.parse(fs.readFileSync(stateFile, 'utf8'));
    if (state?.schema !== STATE_SCHEMA || !Array.isArray(state.restores)) {
      throw new Error('Неизвестная схема истории восстановления');
    }
  } else {
    state = emptyState();
  }
  const now = () => clock().toISOString();
  const persist = () => writeAtomic(stateFile, `${JSON.stringify(state, null, 2)}\n`);
  const journal = (entry) => {
    fs.appendFileSync(journalFile, `${JSON.stringify(entry)}\n`, 'utf8');
    fsyncDir(workRoot);
  };

  function plan({ archivePath, targetDir, replace = false } = {}) {
    return planRestore({
      archivePath,
      targetDir,
      replace,
      platform: process.platform,
      expectedUid: typeof process.getuid === 'function' ? process.getuid() : null,
      workspaceRoot: workRoot,
    });
  }

  function recordRefusal({ outcome, code, plan: attempt, actorId, reason, archiveHash, target }) {
    const at = now();
    const entry = {
      outcome,
      code,
      restoreId: attempt?.restoreId ?? null,
      archiveHash: archiveHash ?? attempt?.archiveHash ?? null,
      manifestHash: attempt?.manifestHash ?? null,
      target: target ?? attempt?.target ?? null,
      actorId,
      reason,
      startedAt: at,
      finishedAt: at,
      repeated: false,
      archivePreserved: null,
    };
    state.restores.push(entry);
    persist();
    journal({
      at, event: 'restore-refused', outcome, code, restoreId: entry.restoreId,
      archiveHash: entry.archiveHash, target: entry.target, actorId, basis: reason,
    });
    return entry;
  }

  function buildStaging({ staging, archive, marker }) {
    if (fs.existsSync(staging)) {
      const check = verifyRestored(staging, {
        restoreId: marker.restoreId,
        archiveHash: marker.archiveHash,
        manifestHash: marker.manifestHash,
        manifestRootHash: marker.manifestRootHash,
        target: marker.target,
      });
      if (check.ok) return { adopted: true };
      const stale = `${staging}.stale-${stamp(clock)}`;
      fs.renameSync(staging, stale);
      journal({ at: now(), event: 'staging-quarantined', from: staging, to: stale, code: check.code });
    }
    mkdirExact(staging);
    writeExact(path.join(staging, 'manifest.json'), archive.manifestBytes);
    writeExact(path.join(staging, 'schema.json'), Buffer.from(`${JSON.stringify(archive.schema, null, 2)}\n`, 'utf8'));
    for (const object of archive.schema.objects) {
      if (!Object.hasOwn(archive.payloads, object.id)) continue;
      const file = path.join(staging, ...object.path.split('/'));
      mkdirExact(path.dirname(file));
      writeExact(file, Buffer.from(archive.payloads[object.id]));
    }
    writeExact(path.join(staging, '_restore.json'), Buffer.from(`${JSON.stringify(marker, null, 2)}\n`, 'utf8'));
    fsyncDir(staging);
    return { adopted: false };
  }

  function rollback({ target, staging, previous }) {
    try { if (fs.existsSync(staging)) fs.rmSync(staging, { recursive: true, force: true }); } catch {}
    if (previous && !fs.existsSync(target) && fs.existsSync(previous)) {
      try { fs.renameSync(previous, target); } catch {}
    }
  }

  function apply({
    archivePath, targetDir, actorId, reason, confirm = false, replace = false,
  } = {}) {
    if (confirm !== true) return { ok: false, code: 'confirmation-required', reason: 'Нужно явное подтверждение --confirm' };
    if (typeof actorId !== 'string' || actorId.trim().length < 1) return { ok: false, code: 'actor-required', reason: 'Нужен автор восстановления' };
    if (typeof reason !== 'string' || reason.trim().length < 3) return { ok: false, code: 'reason-required', reason: 'Нужна причина восстановления' };
    const archive = loadArchive(archivePath);
    if (!archive.ok) {
      recordRefusal({
        outcome: 'refused', code: archive.code, plan: { target: path.resolve(targetDir) },
        actorId: actorId.trim(), reason: reason.trim(), archiveHash: null,
      });
      return { ok: false, code: archive.code, reason: archive.reason, target: path.resolve(targetDir), recorded: true };
    }
    const attempt = assemblePlan({
      archive,
      archivePath,
      targetDir,
      replace,
      platform: process.platform,
      expectedUid: typeof process.getuid === 'function' ? process.getuid() : null,
      workspaceRoot: workRoot,
    });
    if (!attempt.ok) {
      recordRefusal({
        outcome: 'refused', code: attempt.code, plan: attempt,
        actorId: actorId.trim(), reason: reason.trim(), archiveHash: attempt.archiveHash ?? null,
      });
      return { ...describeRestorePlan(attempt), recorded: true };
    }
    if (attempt.repeated) {
      const at = now();
      const entry = {
        outcome: 'already-restored',
        code: 'already-restored',
        restoreId: attempt.restoreId,
        archiveHash: attempt.archiveHash,
        manifestHash: attempt.manifestHash,
        target: attempt.target,
        actorId: actorId.trim(),
        reason: reason.trim(),
        startedAt: at,
        finishedAt: at,
        repeated: true,
        archivePreserved: true,
        previous: null,
      };
      state.restores.push(entry);
      persist();
      journal({
        at, event: 'restore-repeat', restoreId: entry.restoreId, archiveHash: entry.archiveHash,
        target: entry.target, actorId: entry.actorId, basis: entry.reason,
      });
      return { ...describeRestorePlan(attempt), repeated: true, recorded: true };
    }

    const target = attempt.target;
    const staging = `${target}.restore-${attempt.restoreId.slice(2, 10)}`;
    const startedAt = now();
    let plannedPrevious = attempt.previousRequired ? `${target}.replaced-${stamp(clock)}` : null;
    if (plannedPrevious && fs.existsSync(plannedPrevious)) {
      plannedPrevious = `${plannedPrevious}-${createHash('sha256').update(`${Date.now()}:${Math.random()}`).digest('hex').slice(0, 6)}`;
    }
    const marker = buildMarker({
      restoreId: attempt.restoreId,
      archive,
      target,
      actorId,
      reason,
      restoredAt: startedAt,
      previous: plannedPrevious,
    });
    let previous = null;
    try {
      buildStaging({ staging, archive, marker });
      const staged = verifyRestored(staging, {
        restoreId: marker.restoreId,
        archiveHash: marker.archiveHash,
        manifestHash: marker.manifestHash,
        manifestRootHash: marker.manifestRootHash,
        target: marker.target,
      });
      if (!staged.ok) throw Object.assign(new Error(staged.reason), { code: staged.code });
      const exists = lstatSafe(target);
      if (exists && fs.readdirSync(target).length > 0) {
        previous = plannedPrevious;
        fs.renameSync(target, previous);
        fsyncDir(path.dirname(target));
      } else if (exists) {
        fs.rmdirSync(target);
      }
      try {
        fs.renameSync(staging, target);
      } catch (error) {
        if (previous) {
          try { fs.renameSync(previous, target); } catch {}
          previous = null;
        }
        throw error;
      }
      fsyncDir(path.dirname(target));
      const after = verifyRestored(target, {
        restoreId: marker.restoreId,
        archiveHash: marker.archiveHash,
        manifestHash: marker.manifestHash,
        manifestRootHash: marker.manifestRootHash,
        target: marker.target,
      });
      if (!after.ok) {
        const failed = `${target}.failed-${stamp(clock)}`;
        fs.renameSync(target, failed);
        if (previous && fs.existsSync(previous)) fs.renameSync(previous, target);
        throw Object.assign(new Error(after.reason), { code: 'post-switch-verification-failed', failed, after });
      }
      let sourcePreserved = false;
      try {
        sourcePreserved = sha(fs.readFileSync(archivePath)) === attempt.archiveHash;
      } catch {}
      const finishedAt = now();
      const entry = {
        outcome: sourcePreserved ? 'restored' : 'restored-source-changed',
        code: 'ok',
        restoreId: attempt.restoreId,
        archiveHash: attempt.archiveHash,
        manifestHash: attempt.manifestHash,
        source: attempt.source,
        revision: attempt.revision,
        target,
        previous,
        actorId: actorId.trim(),
        reason: reason.trim(),
        startedAt,
        finishedAt,
        repeated: false,
        archivePreserved: sourcePreserved,
        objectCount: attempt.objects,
        bytes: attempt.bytes,
      };
      state.restores.push(entry);
      persist();
      journal({
        at: finishedAt, event: 'restored', restoreId: entry.restoreId, archiveHash: entry.archiveHash,
        manifestHash: entry.manifestHash, source: entry.source, revision: entry.revision,
        target, previous, actorId: entry.actorId, basis: entry.reason,
        objects: entry.objectCount, bytes: entry.bytes, archivePreserved: sourcePreserved,
      });
      return {
        ...describeRestorePlan(attempt),
        ok: true,
        repeated: false,
        previous,
        archivePreserved: sourcePreserved,
        warnings: sourcePreserved ? attempt.warnings : [...attempt.warnings, 'source-archive-changed'],
        recorded: true,
      };
    } catch (error) {
      rollback({ target, staging, previous });
      recordRefusal({
        outcome: 'failed', code: error.code ?? 'restore-failed', plan: attempt,
        actorId: actorId.trim(), reason: reason.trim(), archiveHash: attempt.archiveHash,
      });
      return {
        ...describeRestorePlan(attempt),
        ok: false,
        code: error.code ?? 'restore-failed',
        reason: error.message,
        failedTarget: error.failed ?? null,
        rollback: { target, previous },
      };
    }
  }

  function status() {
    const latest = state.restores.length ? state.restores[state.restores.length - 1] : null;
    const byTarget = new Map();
    for (const entry of state.restores) {
      if (typeof entry.target !== 'string' || entry.target.length === 0) continue;
      byTarget.set(entry.target, entry);
    }
    const verified = [...byTarget.keys()].map((target) => {
      try {
        const check = verifyTarget(target);
        return { target, ok: check.ok, code: check.code, restoreId: check.ok ? check.marker.restoreId : null };
      } catch {
        return { target, ok: false, code: 'target-unreadable', restoreId: null };
      }
    });
    return {
      schema: state.schema,
      now: now(),
      root: workRoot,
      restores: state.restores.length,
      latest,
      targets: verified,
      history: state.restores.slice(-20),
      integrityNote: 'История подтверждает выполненные проверки, но не достоверность записанных фактов',
    };
  }

  return { root: workRoot, plan, apply, status, verify: verifyTarget, journalPath: journalFile, state: () => state };
}
