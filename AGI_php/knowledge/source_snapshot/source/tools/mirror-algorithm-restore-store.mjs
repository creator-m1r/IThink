/**
 * Восстановление доверенной версии алгоритма из проверенного зеркала (этап 14).
 *
 * Порядок: явно выбранная копия → проверка manifest и SHA-256 → совместимость версии,
 * среды и зависимостей → раскладка только в подготовительную область → проверка
 * записанных байтов → отметка `candidate`. Активация вызывается только через
 * переданный доверенный механизм; без него статус остаётся `candidate` с ручным шагом.
 * Код из базы не исполняется, содержимое артефактов не попадает в журнал.
 */
import fs from 'node:fs';
import path from 'node:path';
import { createHash } from 'node:crypto';
import {
  CANDIDATE_FILE, DIR_MODE, FILE_MODE, MANIFEST_FILE, RESTORE_SCHEMA, STATE_SCHEMA,
  buildMarker, buildPlan, checkCompatibility, checkDependencies, makeRestoreId, manualActivationStep,
  markActivated, validateMarker, validateStagingLocation,
} from '../mirror/algorithm-restore.mjs';
import { digest, isSafePath, isTimestamp, validateManifest } from '../mirror/algorithms.mjs';

const MAX_ENTRIES = 4000;

function sha256Hex(bytes) {
  return createHash('sha256').update(bytes).digest('hex');
}

function fsyncDir(dir) {
  try {
    const fd = fs.openSync(dir, 'r');
    try { fs.fsyncSync(fd); } finally { fs.closeSync(fd); }
  } catch {}
}

function lstatSafe(file) {
  try {
    return fs.lstatSync(file);
  } catch (error) {
    if (error.code === 'ENOENT') return null;
    throw error;
  }
}

function writeAtomic(file, data, mode = FILE_MODE) {
  const tmp = `${file}.tmp-${process.pid}-${sha256Hex(`${Date.now()}:${Math.random()}`).slice(0, 8)}`;
  const fd = fs.openSync(tmp, 'wx', mode);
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

function writeNewFile(file, bytes, mode = FILE_MODE) {
  fs.mkdirSync(path.dirname(file), { recursive: true, mode: DIR_MODE });
  const fd = fs.openSync(file, 'wx', mode);
  try {
    fs.writeFileSync(fd, bytes);
    fs.fsyncSync(fd);
  } finally {
    fs.closeSync(fd);
  }
}

function readJson(file) {
  if (!fs.existsSync(file)) return { ok: false, code: 'missing' };
  try {
    return { ok: true, value: JSON.parse(fs.readFileSync(file, 'utf8')) };
  } catch {
    return { ok: false, code: 'corrupt' };
  }
}

function listTree(root) {
  const files = [];
  const links = [];
  let count = 0;
  const walk = (dir, prefix) => {
    const entries = fs.readdirSync(dir, { withFileTypes: true }).sort((a, b) => (a.name < b.name ? -1 : a.name > b.name ? 1 : 0));
    for (const entry of entries) {
      count++;
      if (count > MAX_ENTRIES) throw new Error('Слишком много файлов в подготовительной области');
      const relative = prefix === '' ? entry.name : `${prefix}/${entry.name}`;
      const absolute = path.join(dir, entry.name);
      if (entry.isSymbolicLink()) { links.push(relative); continue; }
      if (entry.isDirectory()) { walk(absolute, relative); continue; }
      files.push(relative);
    }
  };
  if (fs.existsSync(root)) walk(root, '');
  return { files, links, count };
}

function inside(root, file) {
  const base = path.resolve(root);
  const target = path.resolve(base, file);
  return target === base || target.startsWith(`${base}${path.sep}`);
}

function modeOf(file) {
  try { return fs.statSync(file).mode & 0o777; } catch { return null; }
}

/** Проверка подготовленной версии: отметка, manifest, точные байты и режимы. */
export function verifyStaging(stagingDir) {
  const root = path.resolve(stagingDir);
  const info = lstatSafe(root);
  if (!info) return { ok: false, code: 'staging-missing', reason: 'Подготовительная область не найдена', stagingDir: root };
  if (info.isSymbolicLink()) return { ok: false, code: 'staging-symlink', reason: 'Подготовительная область — символическая ссылка', stagingDir: root };
  if (!info.isDirectory()) return { ok: false, code: 'staging-not-directory', reason: 'Подготовительная область не каталог', stagingDir: root };

  const markerRead = readJson(path.join(root, CANDIDATE_FILE));
  if (!markerRead.ok) {
    return {
      ok: false,
      code: markerRead.code === 'missing' ? 'marker-missing' : 'marker-corrupt',
      reason: markerRead.code === 'missing' ? 'Нет отметки восстановления' : 'Отметка восстановления не разбирается',
      stagingDir: root,
    };
  }
  const marker = markerRead.value;
  const markerCheck = validateMarker(marker);
  if (!markerCheck.ok) return { ok: false, code: markerCheck.code, reason: markerCheck.reason, stagingDir: root, marker };
  if (path.resolve(marker.stagingDir) !== root) {
    return { ok: false, code: 'marker-mismatch', reason: 'Отметка относится к другому каталогу', stagingDir: root, marker };
  }

  const manifestRead = readJson(path.join(root, MANIFEST_FILE));
  if (!manifestRead.ok) {
    return { ok: false, code: 'manifest-missing', reason: 'Нет manifest восстановленной версии', stagingDir: root, marker };
  }
  const manifest = manifestRead.value;
  const manifestBytes = fs.readFileSync(path.join(root, MANIFEST_FILE));
  const structure = validateManifest(manifest);
  if (!structure.ok) {
    return { ok: false, code: structure.code, reason: structure.reason, stagingDir: root, marker, manifest };
  }
  if (manifest.hash !== marker.manifestHash) {
    return { ok: false, code: 'manifest-hash-mismatch', reason: 'Manifest не совпадает с отметкой восстановления', stagingDir: root, marker, manifest };
  }
  if (digest(manifestBytes) !== marker.manifestBytesHash) {
    return { ok: false, code: 'manifest-bytes-mismatch', reason: 'Точные байты manifest не совпадают с отметкой', stagingDir: root, marker, manifest };
  }
  if (String(manifestBytes.length) === '0') {
    return { ok: false, code: 'manifest-missing', reason: 'Manifest восстановленной версии пуст', stagingDir: root, marker, manifest };
  }
  if (manifest.source.version !== marker.version ||
    manifest.revision.epoch !== marker.revision.epoch || manifest.revision.sequence !== marker.revision.sequence ||
    manifest.source.id !== marker.source.id || manifest.source.scope !== marker.source.scope ||
    manifest.artifacts.length !== marker.artifactCount) {
    return { ok: false, code: 'marker-mismatch', reason: 'Отметка не совпадает с manifest по версии, ревизии или составу', stagingDir: root, marker, manifest };
  }
  const payloads = {};
  const issues = [];
  const expectedFiles = new Set([MANIFEST_FILE, CANDIDATE_FILE]);

  for (const artifact of manifest.artifacts ?? []) {
    if (!isSafePath(artifact.path)) {
      issues.push({ id: artifact.id, code: 'unsafe-path', path: artifact.path });
      continue;
    }
    const file = path.join(root, artifact.path);
    if (!inside(root, artifact.path) || path.resolve(file) === root) {
      issues.push({ id: artifact.id, code: 'unsafe-path', path: artifact.path });
      continue;
    }
    expectedFiles.add(artifact.path.split('/').join(path.sep));
    const stats = lstatSafe(file);
    if (!stats || !stats.isFile() || stats.isSymbolicLink()) {
      issues.push({ id: artifact.id, code: 'artifact-missing', path: artifact.path });
      continue;
    }
    const bytes = fs.readFileSync(file);
    payloads[artifact.id] = bytes;
    if (String(bytes.length) !== artifact.size) issues.push({ id: artifact.id, code: 'artifact-size-mismatch', path: artifact.path });
    else if (digest(bytes) !== artifact.hash) issues.push({ id: artifact.id, code: 'artifact-hash-mismatch', path: artifact.path });
    if ((stats.mode & 0o777) !== FILE_MODE) issues.push({ id: artifact.id, code: 'file-mode-mismatch', path: artifact.path });
  }

  let tree;
  try {
    tree = listTree(root);
  } catch (error) {
    return { ok: false, code: 'staging-invalid', reason: error.message, stagingDir: root, marker };
  }
  for (const link of tree.links) issues.push({ code: 'symlink-in-staging', path: link });
  for (const file of tree.files) {
    if (!expectedFiles.has(file)) issues.push({ code: 'unexpected-file', path: file });
  }
  if ((info.mode & 0o777) !== DIR_MODE) issues.push({ code: 'dir-mode-mismatch', path: '.' });

  if (issues.length > 0) {
    return {
      ok: false,
      code: issues[0].code,
      reason: 'Подготовленная версия не совпадает с отметкой и manifest',
      stagingDir: root,
      marker,
      manifest,
      issues,
    };
  }
  return {
    ok: true,
    code: marker.status === 'activated' ? 'activated' : 'candidate',
    status: marker.status,
    stagingDir: root,
    marker,
    manifest,
    manifestHash: marker.manifestHash,
    artifactCount: manifest.artifacts.length,
    bytes: manifest.artifacts.reduce((total, item) => total + Number(item.size), 0),
    integrityNote: marker.integrityNote,
  };
}

function emptyState() {
  return {
    schemaVersion: STATE_SCHEMA,
    restores: [],
    lastEvent: null,
    updatedAt: null,
  };
}

/**
 * mirror — открытое зеркало артефактов (этап 14); stagingRoot — основание подготовительных
 * областей; workDir — журнал и история; activationHandler — доверенный механизм развёртывания.
 */
export function openAlgorithmRestore({
  mirror, stagingRoot, workDir, compatibility = {}, environment = {}, availablePackages = [],
  readExternal = null, activationHandler = null, targetHint = null, clock = () => new Date(),
} = {}) {
  if (!mirror || typeof mirror.readVerifiedCopy !== 'function') {
    throw new Error('Нужно открытое зеркало артефактов с проверенными копиями');
  }
  if (!stagingRoot || !workDir) throw new Error('Нужны основание staging и рабочий каталог истории');
  const stagingBase = path.resolve(stagingRoot);
  const work = path.resolve(workDir);
  const statePath = path.join(work, 'state.json');
  const journalPath = path.join(work, 'journal.jsonl');
  const rootRepository = mirror.repository ?? null;
  const mirrorRoot = mirror.mirrorRoot ?? null;

  const now = (timestamp) => {
    const value = timestamp ?? clock().toISOString();
    if (!isTimestamp(value)) throw new Error('Время должно быть UTC с миллисекундами');
    return value;
  };

  const readState = () => {
    if (!fs.existsSync(statePath)) return emptyState();
    let raw;
    try {
      raw = JSON.parse(fs.readFileSync(statePath, 'utf8'));
    } catch {
      throw new Error('История восстановления повреждена; не сбрасываю её молча');
    }
    if (!raw || raw.schemaVersion !== STATE_SCHEMA || !Array.isArray(raw.restores)) {
      throw new Error('Неизвестный формат истории восстановления');
    }
    return raw;
  };

  const saveState = (state) => {
    fs.mkdirSync(work, { recursive: true, mode: DIR_MODE });
    writeAtomic(statePath, `${JSON.stringify(state, null, 2)}\n`);
  };

  const journal = (event) => {
    fs.mkdirSync(work, { recursive: true, mode: DIR_MODE });
    fs.appendFileSync(journalPath, `${JSON.stringify(event)}\n`, 'utf8');
    fsyncDir(work);
  };

  const externalReader = (relativePath) => {
    if (typeof readExternal === 'function') return readExternal(relativePath);
    if (rootRepository === null || !isSafePath(relativePath)) return null;
    const file = path.resolve(rootRepository, relativePath);
    if (!inside(rootRepository, relativePath)) return null;
    const stats = lstatSafe(file);
    if (!stats || !stats.isFile() || stats.isSymbolicLink()) return null;
    try { return fs.readFileSync(file); } catch { return null; }
  };

  const inspect = ({ backupId, tier = null, expectedManifestHash = null } = {}) => {
    const copy = mirror.readVerifiedCopy({ backupId, tier });
    if (!copy.ok) return { ok: false, code: copy.code, reason: copy.reason, copy };
    const compatibilityCheck = checkCompatibility({
      manifest: copy.manifest,
      compatibility,
      environment,
      expectedManifestHash,
    });
    const dependencyCheck = checkDependencies({
      manifest: copy.manifest,
      payloads: copy.payloads,
      readExternal: externalReader,
      availablePackages,
    });
    return {
      ok: compatibilityCheck.ok && dependencyCheck.ok,
      code: !compatibilityCheck.ok ? compatibilityCheck.code : dependencyCheck.code,
      copy,
      compatibility: compatibilityCheck,
      dependencies: dependencyCheck,
      manifest: copy.manifest,
      manifestHash: copy.manifestHash,
    };
  };

  const stagingState = ({ stagingDir, replace = false, expectedRestoreId = null } = {}) => {
    const location = validateStagingLocation({
      stagingRoot: stagingBase,
      stagingDir,
      repository: rootRepository,
      mirrorRoot,
    });
    const info = location.ok ? lstatSafe(location.stagingDir) : null;
    const exists = Boolean(info);
    let entries = [];
    if (info && info.isDirectory()) {
      try { entries = fs.readdirSync(location.stagingDir).sort(); } catch { entries = []; }
    }
    const markerPath = location.ok ? path.join(location.stagingDir, CANDIDATE_FILE) : '';
    const marker = exists && info.isDirectory() ? (readJson(markerPath).value ?? null) : null;
    let verified = false;
    if (marker !== null && expectedRestoreId !== null && marker.restoreId === expectedRestoreId) {
      verified = verifyStaging(location.stagingDir).ok === true;
    }
    return {
      location,
      stagingDir: location.ok ? location.stagingDir : path.resolve(stagingDir ?? ''),
      exists,
      isDirectory: info?.isDirectory() === true,
      isSymlink: info?.isSymbolicLink() === true,
      entries,
      marker,
      verified,
      replace,
    };
  };

  const plan = ({ backupId, tier = null, stagingDir, replace = false, expectedManifestHash = null } = {}) => {
    if (typeof backupId !== 'string' || backupId.length === 0) {
      return { ok: false, code: 'backup-required', reason: 'Нужен явный идентификатор версии (backupId)' };
    }
    if (typeof stagingDir !== 'string' || stagingDir.length === 0) {
      return { ok: false, code: 'staging-required', reason: 'Нужна подготовительная область' };
    }
    const location = validateStagingLocation({
      stagingRoot: stagingBase,
      stagingDir,
      repository: rootRepository,
      mirrorRoot,
    });
    if (!location.ok) return { ok: false, code: location.code, reason: location.reason };

    const inspected = inspect({ backupId, tier, expectedManifestHash });
    if (!inspected.ok && !inspected.copy?.ok) {
      return { ok: false, code: inspected.code, reason: inspected.reason, inspected };
    }
    const restoreId = makeRestoreId({ manifestHash: inspected.copy.manifestHash, stagingDir: location.stagingDir });
    const state = stagingState({ stagingDir: location.stagingDir, replace, expectedRestoreId: restoreId });
    const result = buildPlan({
      copy: inspected.copy,
      compatibility: inspected.compatibility,
      dependencies: inspected.dependencies,
      staging: state,
      activation: {
        mechanism: typeof activationHandler === 'function' ? 'trusted-deploy' : 'none',
        targetHint,
      },
      replace,
    });
    return {
      ...result,
      stagingDir: location.stagingDir,
      compatibility: inspected.compatibility,
      dependencies: inspected.dependencies,
      copy: {
        backupId: inspected.copy.backupId,
        tier: inspected.copy.tier,
        manifestHash: inspected.copy.manifestHash,
        version: inspected.copy.manifest.source.version,
        independence: inspected.copy.independence,
        createdAt: inspected.copy.createdAt,
      },
    };
  };

  const record = (entry) => {
    const state = readState();
    state.restores.push(entry);
    state.lastEvent = { at: entry.finishedAt ?? entry.startedAt, code: entry.code, outcome: entry.outcome, restoreId: entry.restoreId };
    state.updatedAt = entry.finishedAt ?? entry.startedAt;
    saveState(state);
  };

  function restore({
    backupId, tier = null, stagingDir, actorId, reason, confirm = false, replace = false,
    expectedManifestHash = null, timestamp,
  } = {}) {
    if (confirm !== true) return { ok: false, code: 'confirmation-required', reason: 'Восстановление требует явного подтверждения' };
    if (typeof actorId !== 'string' || actorId.trim().length === 0) return { ok: false, code: 'actor-required', reason: 'Нужен автор восстановления' };
    if (typeof reason !== 'string' || reason.trim().length < 3) return { ok: false, code: 'reason-required', reason: 'Нужна причина восстановления' };
    const startedAt = now(timestamp);
    const prepared = plan({ backupId, tier, stagingDir, replace, expectedManifestHash });
    if (!prepared.ok) {
      journal({ at: startedAt, event: 'restore-refused', code: prepared.code, reason: prepared.reason ?? null, backupId: backupId ?? null });
      record({
        restoreId: prepared.restoreId ?? null,
        backupId: backupId ?? null,
        tier,
        stagingDir: prepared.stagingDir ?? stagingDir ?? null,
        outcome: 'refused',
        code: prepared.code,
        actorId: actorId ?? null,
        reason: typeof reason === 'string' ? reason.trim() : null,
        startedAt,
        finishedAt: startedAt,
        artifactCount: 0,
        manifestHash: prepared.manifestHash ?? null,
      });
      return prepared;
    }

    if (prepared.code === 'already-staged') {
      const verified = verifyStaging(prepared.stagingDir);
      if (verified.ok) {
        journal({ at: startedAt, event: 'restore-repeat', code: 'already-staged', restoreId: prepared.restoreId, stagingDir: prepared.stagingDir });
        record({
          restoreId: prepared.restoreId,
          backupId: prepared.backupId,
          tier: prepared.tier,
          stagingDir: prepared.stagingDir,
          outcome: verified.status,
          code: 'already-staged',
          actorId: actorId.trim(),
          reason: reason.trim(),
          startedAt,
          finishedAt: startedAt,
          artifactCount: prepared.artifactCount,
          manifestHash: prepared.manifestHash,
          status: verified.status,
        });
        return { ...prepared, ok: true, code: 'already-staged', status: verified.status };
      }
      return { ok: false, code: 'staging-modified', reason: verified.reason, stagingDir: prepared.stagingDir };
    }

    const copy = prepared.copy;
    const expected = inspect({ backupId, tier, expectedManifestHash });
    if (!expected.ok || expected.manifestHash !== prepared.manifestHash) {
      const code = expected.ok ? 'mirror-changed' : expected.code;
      const message = expected.ok
        ? 'Проверенная копия изменилась между планом и раскладкой'
        : expected.reason;
      journal({ at: startedAt, event: 'restore-refused', code, reason: message, backupId: backupId ?? null });
      record({
        restoreId: prepared.restoreId,
        backupId: copy.backupId,
        tier: copy.tier,
        stagingDir: prepared.stagingDir,
        outcome: 'refused',
        code,
        actorId: actorId.trim(),
        reason: reason.trim(),
        startedAt,
        finishedAt: startedAt,
        artifactCount: 0,
        manifestHash: prepared.manifestHash,
      });
      return { ok: false, code, reason: message, stagingDir: prepared.stagingDir };
    }
    const marker = buildMarker({
      restoreId: prepared.restoreId,
      status: 'candidate',
      backupId: copy.backupId,
      tier: copy.tier,
      manifest: expected.manifest,
      manifestHash: expected.manifestHash,
      manifestBytesHash: digest(expected.copy.manifestBytes),
      stagingDir: prepared.stagingDir,
      actorId,
      reason,
      createdAt: startedAt,
      mechanism: 'none',
      executed: false,
      manualStep: manualActivationStep({
        stagingDir: prepared.stagingDir,
        version: expected.manifest.source.version,
        targetHint,
      }),
    });

    let previous = null;
    const staging = prepared.stagingDir;
    const temp = `${staging}.tmp-${sha256Hex(`${Date.now()}:${Math.random()}`).slice(0, 10)}`;
    try {
      if (fs.existsSync(staging)) {
        const entries = fs.readdirSync(staging);
        if (entries.length > 0) {
          if (replace !== true) return { ok: false, code: 'staging-not-empty', stagingDir: staging };
          previous = `${staging}.stale-${startedAt.replace(/[:.]/g, '-')}`;
          fs.renameSync(staging, previous);
        }
      }
      fs.mkdirSync(path.dirname(temp), { recursive: true, mode: DIR_MODE });
      fs.mkdirSync(temp, { recursive: false, mode: DIR_MODE });
      for (const artifact of expected.manifest.artifacts) {
        const bytes = expected.copy.payloads[artifact.id];
        if (!Buffer.isBuffer(bytes)) throw new Error(`Нет байтов артефакта ${artifact.id}`);
        if (digest(bytes) !== artifact.hash) throw new Error(`Артефакт ${artifact.id} повреждён перед раскладкой`);
        if (!isSafePath(artifact.path) || path.resolve(temp, artifact.path) === path.resolve(temp)) {
          throw new Error(`Небезопасный путь артефакта ${artifact.id}`);
        }
        const file = path.join(temp, artifact.path);
        writeNewFile(file, bytes);
        const written = fs.readFileSync(file);
        if (digest(written) !== artifact.hash) throw new Error(`Записанный артефакт ${artifact.id} не совпал`);
        if (modeOf(file) !== FILE_MODE) fs.chmodSync(file, FILE_MODE);
      }
      writeAtomic(path.join(temp, MANIFEST_FILE), expected.copy.manifestBytes ?? Buffer.from(JSON.stringify(expected.manifest)), FILE_MODE);
      writeAtomic(path.join(temp, CANDIDATE_FILE), `${JSON.stringify(marker, null, 2)}\n`, FILE_MODE);
      fs.chmodSync(temp, DIR_MODE);
      fsyncDir(temp);
      if (fs.existsSync(staging) && fs.readdirSync(staging).length === 0) fs.rmdirSync(staging);
      fs.mkdirSync(path.dirname(staging), { recursive: true });
      fs.renameSync(temp, staging);
      fsyncDir(path.dirname(staging));
    } catch (error) {
      try { fs.rmSync(temp, { recursive: true, force: true }); } catch {}
      if (previous && !fs.existsSync(staging)) { try { fs.renameSync(previous, staging); } catch {} }
      journal({ at: startedAt, event: 'restore-refused', code: 'staging-failed', reason: error.message, backupId: backupId ?? null });
      record({
        restoreId: prepared.restoreId,
        backupId: copy.backupId,
        tier: copy.tier,
        stagingDir: staging,
        outcome: 'refused',
        code: 'staging-failed',
        actorId: actorId.trim(),
        reason: reason.trim(),
        startedAt,
        finishedAt: startedAt,
        artifactCount: 0,
        manifestHash: prepared.manifestHash,
      });
      return { ok: false, code: 'staging-failed', reason: error.message, stagingDir: staging, previous };
    }

    const verified = verifyStaging(staging);
    if (!verified.ok) {
      journal({ at: startedAt, event: 'restore-refused', code: verified.code, reason: verified.reason, restoreId: prepared.restoreId });
      return { ok: false, ...verified, restoreId: prepared.restoreId };
    }

    journal({
      at: startedAt, event: 'staged', code: 'candidate', restoreId: prepared.restoreId,
      backupId: copy.backupId, tier: copy.tier, manifestHash: expected.manifestHash,
      version: expected.manifest.source.version, artifactCount: expected.manifest.artifacts.length,
      stagingRef: path.relative(stagingBase, staging), previousRef: previous === null ? null : path.basename(previous),
    });
    record({
      restoreId: prepared.restoreId,
      backupId: copy.backupId,
      tier: copy.tier,
      stagingDir: staging,
      outcome: 'candidate',
      code: 'candidate',
      actorId: actorId.trim(),
      reason: reason.trim(),
      startedAt,
      finishedAt: startedAt,
      artifactCount: expected.manifest.artifacts.length,
      manifestHash: expected.manifestHash,
      status: 'candidate',
    });
    return {
      ok: true,
      code: 'candidate',
      status: 'candidate',
      restoreId: prepared.restoreId,
      backupId: copy.backupId,
      tier: copy.tier,
      stagingDir: staging,
      previousDir: previous,
      manifestHash: expected.manifestHash,
      version: expected.manifest.source.version,
      revision: { ...expected.manifest.revision },
      artifactCount: expected.manifest.artifacts.length,
      bytes: prepared.bytes,
      mechanism: 'none',
      activated: false,
      manualStep: marker.activation.manualStep,
      checks: prepared.checks,
      warnings: prepared.warnings,
      integrityNote: prepared.integrityNote,
    };
  }

  function activate({ stagingDir, actorId, reason, confirm = false, timestamp } = {}) {
    if (confirm !== true) return { ok: false, code: 'confirmation-required', reason: 'Активация требует явного подтверждения' };
    if (typeof actorId !== 'string' || actorId.trim().length === 0) return { ok: false, code: 'actor-required', reason: 'Нужен автор активации' };
    if (typeof reason !== 'string' || reason.trim().length < 3) return { ok: false, code: 'reason-required', reason: 'Нужна причина активации' };
    const at = now(timestamp);
    const verified = verifyStaging(stagingDir);
    if (!verified.ok) return { ok: false, ...verified };
    if (verified.status === 'activated') {
      return { ok: true, code: 'already-activated', status: 'activated', stagingDir: verified.stagingDir, restoreId: verified.marker.restoreId };
    }
    const expected = inspect({
      backupId: verified.marker.backupId,
      tier: verified.marker.tier,
      expectedManifestHash: verified.marker.manifestHash,
    });
    if (!expected.ok || expected.manifestHash !== verified.marker.manifestHash) {
      const code = expected.ok ? 'mirror-changed' : expected.code;
      journal({
        at, event: 'activation-refused', code, restoreId: verified.marker.restoreId,
        stagingRef: path.relative(stagingBase, verified.stagingDir),
      });
      return {
        ok: false,
        code,
        reason: expected.ok ? 'Проверенная копия изменилась после подготовки' : expected.reason,
        status: 'candidate',
        stagingDir: verified.stagingDir,
        restoreId: verified.marker.restoreId,
        manualStep: verified.marker.activation.manualStep,
      };
    }
    if (typeof activationHandler !== 'function') {
      journal({
        at, event: 'activation-refused', code: 'activation-mechanism-missing',
        restoreId: verified.marker.restoreId, stagingRef: path.relative(stagingBase, verified.stagingDir),
      });
      return {
        ok: false,
        code: 'activation-mechanism-missing',
        reason: 'Нет доверенного механизма развёртывания; версия остаётся candidate',
        status: 'candidate',
        stagingDir: verified.stagingDir,
        restoreId: verified.marker.restoreId,
        manualStep: verified.marker.activation.manualStep,
      };
    }
    let result;
    try {
      result = activationHandler({
        stagingDir: verified.stagingDir,
        manifest: verified.manifest,
        marker: verified.marker,
        actorId: actorId.trim(),
        reason: reason.trim(),
      });
    } catch (error) {
      result = { ok: false, code: 'activation-failed', reason: error.message };
    }
    if (!result || result.ok !== true) {
      const code = result?.code ?? 'activation-failed';
      journal({
        at, event: 'activation-refused', code, restoreId: verified.marker.restoreId,
        stagingRef: path.relative(stagingBase, verified.stagingDir),
      });
      return {
        ok: false,
        code,
        reason: result?.reason ?? 'Доверенный механизм развёртывания отказал',
        status: 'candidate',
        stagingDir: verified.stagingDir,
        restoreId: verified.marker.restoreId,
        manualStep: verified.marker.activation.manualStep,
      };
    }
    const activated = markActivated(verified.marker, {
      activatedAt: at,
      mechanism: typeof result.mechanism === 'string' && result.mechanism.length > 0 ? result.mechanism : 'trusted-deploy',
    });
    writeAtomic(path.join(verified.stagingDir, CANDIDATE_FILE), `${JSON.stringify(activated, null, 2)}\n`, FILE_MODE);
    journal({
      at, event: 'activated', code: 'activated', restoreId: activated.restoreId,
      stagingRef: path.relative(stagingBase, verified.stagingDir),
      manifestHash: activated.manifestHash, version: activated.version,
    });
    record({
      restoreId: activated.restoreId,
      backupId: activated.backupId,
      tier: activated.tier,
      stagingDir: verified.stagingDir,
      outcome: 'activated',
      code: 'activated',
      actorId: actorId.trim(),
      reason: reason.trim(),
      startedAt: at,
      finishedAt: at,
      artifactCount: activated.artifactCount,
      manifestHash: activated.manifestHash,
      status: 'activated',
    });
    return {
      ok: true,
      code: 'activated',
      status: 'activated',
      stagingDir: verified.stagingDir,
      restoreId: activated.restoreId,
      manifestHash: activated.manifestHash,
      version: activated.version,
      artifactCount: activated.artifactCount,
      manualStep: null,
    };
  }

  function status() {
    const state = readState();
    const stages = state.restores
      .filter((entry) => entry.stagingDir && fs.existsSync(entry.stagingDir))
      .map((entry) => {
        const verified = verifyStaging(entry.stagingDir);
        return {
          restoreId: entry.restoreId,
          stagingDir: entry.stagingDir,
          code: verified.code,
          ok: verified.ok,
          status: verified.status ?? entry.status ?? null,
          version: verified.marker?.version ?? null,
          manifestHash: verified.marker?.manifestHash ?? entry.manifestHash ?? null,
        };
      });
    return {
      ok: true,
      restores: state.restores.length,
      candidates: stages.filter((item) => item.ok && item.status === 'candidate').length,
      activated: stages.filter((item) => item.ok && item.status === 'activated').length,
      degraded: stages.filter((item) => !item.ok).length,
      history: state.restores.slice(-20),
      stages,
      activationMechanism: typeof activationHandler === 'function' ? 'trusted-deploy' : 'none',
      independenceWarning: mirror.status?.().independenceWarning ?? 'Независимость носителя зеркала не проверена',
    };
  }

  return {
    stagingRoot: stagingBase,
    workDir: work,
    mirror,
    plan,
    inspect,
    restore,
    activate,
    verifyStaging,
    status,
    history: () => readState().restores,
    journalPath,
    candidateFile: CANDIDATE_FILE,
    restoreSchema: RESTORE_SCHEMA,
  };
}
