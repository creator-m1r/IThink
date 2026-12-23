/**
 * Зеркало доверенных артефактов алгоритмов на отдельном назначении.
 *
 * Байты берутся только из репозитория и сверяются с текущим manifest `rita-algorithms/1`.
 * Перенос выполняется существующим механизмом доставки этапа 11 — версионированным
 * хранилищем резервных копий: копия неизменяема, проверяется по SHA-256, повтор
 * идемпотентен, повреждение не перезаписывается молча. Активация (раскладка файлов в
 * разрешённую цель) только явная, после проверки, без исполнения кода из базы.
 */
import fs from 'node:fs';
import path from 'node:path';
import { createHash } from 'node:crypto';
import {
  ACTIVATION_SCHEMA, META_OBJECT_ID, buildMirrorObjects, insidePath, inspectMirror,
  isActivationMarker, normalizeActivation, planArtifacts, validateArtifactManifest, validatePlacement,
  activationMarker,
} from '../mirror/artifact-mirror.mjs';
import { compareManifests, digest, isTimestamp } from '../mirror/algorithms.mjs';
import { validateManifest as validateBackupManifest } from '../mirror/backup.mjs';
import { openStore as openAlgorithmStore } from './mirror-algorithms-store.mjs';
import { openStore as openBackupStore } from './mirror-backup-store.mjs';

const OBJECT_NAME = /^[A-Za-z0-9._-]{1,128}$/;
const MARKER_FILE = '_mirror-active.json';
const ACTIVATION_JOURNAL = 'artifact-activations.jsonl';

const sha256Hex = (bytes) => createHash('sha256').update(bytes).digest('hex');

function fsyncDir(dir) {
  try {
    const fd = fs.openSync(dir, 'r');
    try { fs.fsyncSync(fd); } finally { fs.closeSync(fd); }
  } catch {}
}

function writeAtomic(file, data, mode = 0o600) {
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

function writeImmutable(file, bytes, mode = 0o600) {
  fs.mkdirSync(path.dirname(file), { recursive: true, mode: 0o700 });
  try {
    const fd = fs.openSync(file, 'wx', mode);
    try {
      fs.writeFileSync(fd, bytes);
      fs.fsyncSync(fd);
    } finally {
      fs.closeSync(fd);
    }
  } catch (error) {
    if (error.code !== 'EEXIST') throw error;
    const existing = fs.readFileSync(file);
    if (!existing.equals(Buffer.from(bytes))) throw new Error(`Файл уже существует с другим содержимым: ${path.basename(file)}`);
  }
  fsyncDir(path.dirname(file));
}

function lstatSafe(file) {
  try {
    return fs.lstatSync(file);
  } catch (error) {
    if (error.code === 'ENOENT') return null;
    throw error;
  }
}

const inside = (root, file) => {
  const base = path.resolve(root);
  const target = path.resolve(base, file);
  return target === base || target.startsWith(`${base}${path.sep}`);
};

function readSource(root) {
  return (relativePath) => {
    const stats = lstatSafe(path.resolve(root, relativePath));
    if (!stats || !stats.isFile() || stats.isSymbolicLink()) return null;
    try {
      return fs.readFileSync(path.resolve(root, relativePath));
    } catch {
      return null;
    }
  };
}

function readMarker(file) {
  if (!fs.existsSync(file)) return null;
  try {
    return JSON.parse(fs.readFileSync(file, 'utf8'));
  } catch {
    return null;
  }
}

function snapshotTarget(target, manifest) {
  const expected = new Set(['_mirror-active.json']);
  for (const artifact of manifest.artifacts) expected.add(artifact.path.split('/').join(path.sep));
  const actual = [];
  const walk = (dir, prefix) => {
    const entries = fs.readdirSync(dir, { withFileTypes: true });
    for (const entry of entries) {
      const relative = prefix === '' ? entry.name : `${prefix}/${entry.name}`;
      const absolute = path.join(dir, entry.name);
      if (entry.isSymbolicLink()) { actual.push({ path: relative, code: 'symlink' }); continue; }
      if (entry.isDirectory()) { walk(absolute, relative); continue; }
      if (!expected.has(relative.split('/').join(path.sep))) actual.push({ path: relative, code: 'extra' });
    }
  };
  walk(target, '');
  const files = [];
  for (const artifact of manifest.artifacts) {
    const absolute = path.join(target, artifact.path);
    const stats = lstatSafe(absolute);
    if (!stats || !stats.isFile() || stats.isSymbolicLink()) { files.push({ id: artifact.id, code: 'missing' }); continue; }
    const bytes = fs.readFileSync(absolute);
    if (String(bytes.length) !== artifact.size) files.push({ id: artifact.id, code: 'size-mismatch' });
    else if (digest(bytes) !== artifact.hash) files.push({ id: artifact.id, code: 'hash-mismatch' });
  }
  return { ok: actual.length === 0 && files.length === 0, actual, files };
}

/**
 * algorithmsStoreDir — хранилище перечня этапа 13; repository — доверенные исходники;
 * destinationRoot — настроенное основание назначения; mirrorRoot — каталог зеркала
 * внутри основания; activationRoot — отдельное основание для раскладки.
 */
export function openArtifactMirror({
  algorithmsStoreDir, repository, destinationRoot, mirrorRoot, activationRoot = null,
  tier = 'algorithms', clock = () => new Date(),
} = {}) {
  if (!algorithmsStoreDir || !repository || !destinationRoot || !mirrorRoot) {
    throw new Error('Нужны хранилище manifest, репозиторий, основание назначения и каталог зеркала');
  }
  const placement = validatePlacement({ repository, mirrorRoot, destinationRoot, algorithmsStoreDir, activationRoot });
  if (!placement.ok) throw new Error(`${placement.code}: ${placement.reason}`);
  const real = (value) => {
    try { return fs.realpathSync(value); } catch { return path.resolve(value); }
  };
  if (insidePath(real(repository), real(mirrorRoot)) || insidePath(real(mirrorRoot), real(repository))) {
    throw new Error('destination-inside-source: зеркало и репозиторий пересекаются по настоящим путям');
  }
  if (activationRoot !== null &&
    (insidePath(real(mirrorRoot), real(activationRoot)) || insidePath(real(activationRoot), real(mirrorRoot)))) {
    throw new Error('activation-overlaps-mirror: цель активации и зеркало пересекаются по настоящим путям');
  }

  const algorithmStore = openAlgorithmStore(algorithmsStoreDir, { root: repository, clock });
  const backups = openBackupStore(mirrorRoot, { clock });
  const sourceReader = readSource(path.resolve(repository));
  const journalPath = path.join(mirrorRoot, ACTIVATION_JOURNAL);

  const journal = (event) => {
    fs.mkdirSync(mirrorRoot, { recursive: true });
    fs.appendFileSync(journalPath, `${JSON.stringify(event)}\n`, 'utf8');
    fsyncDir(mirrorRoot);
  };

  const at = (timestamp) => {
    if (timestamp !== undefined && !isTimestamp(timestamp)) throw new Error('Время должно быть UTC с миллисекундами');
    return timestamp ?? clock().toISOString();
  };

  const current = () => {
    const state = algorithmStore.status();
    if (!state.current) return null;
    const manifest = algorithmStore.loadManifest(state.current.manifestId);
    return manifest ? { manifest, state: state.current } : null;
  };

  const mirrorRecords = () => backups.list().filter((record) => record.source?.scope === 'algorithms');

  function readCopy(record) {
    const dir = path.join(mirrorRoot, 'backups', record.tier, record.id);
    const manifestPath = path.join(dir, 'manifest.json');
    if (!fs.existsSync(manifestPath)) return { ok: false, code: 'mirror-missing' };
    let manifest;
    try {
      manifest = JSON.parse(fs.readFileSync(manifestPath, 'utf8'));
    } catch {
      return { ok: false, code: 'mirror-manifest-corrupt' };
    }
    const objectsDir = path.join(dir, 'objects');
    const payloads = {};
    if (fs.existsSync(objectsDir)) {
      for (const name of fs.readdirSync(objectsDir).sort()) {
        if (!OBJECT_NAME.test(name)) return { ok: false, code: 'unexpected-object' };
        payloads[name] = fs.readFileSync(path.join(objectsDir, name));
      }
    }
    return { ok: true, code: 'ok', manifest, payloads };
  }

  function inspectCopy(record, { sourceManifest = null } = {}) {
    const raw = readCopy(record);
    if (!raw.ok) return { ok: false, code: raw.code, issues: [{ code: raw.code }], backupId: record.id, tier: record.tier };
    const structural = validateBackupManifest(raw.manifest, raw.payloads);
    const semantic = inspectMirror({ backupManifest: raw.manifest, payloads: raw.payloads, sourceManifest });
    const issues = [...semantic.issues];
    if (!structural.ok) issues.push({ code: structural.code });
    return {
      ok: structural.ok && semantic.ok,
      code: !semantic.ok ? semantic.code : !structural.ok ? structural.code : 'ok',
      reason: structural.ok ? semantic.reason ?? null : structural.reason,
      backupId: record.id,
      tier: record.tier,
      manifestHash: semantic.manifestHash ?? null,
      artifactCount: semantic.artifactCount ?? 0,
      manifest: semantic.manifest ?? null,
      payloads: raw.payloads,
      issues,
    };
  }

  function verify({ backupId = null, tier = null, mark = true } = {}) {
    const records = mirrorRecords().filter((record) => (backupId === null || record.id === backupId) &&
      (tier === null || record.tier === tier));
    if (records.length === 0) return { ok: false, code: backupId ? 'mirror-missing' : 'mirror-empty' };
    const results = records.map((record) => {
      if (mark) backups.verify({ id: record.id, tier: record.tier });
      const inspected = inspectCopy(record);
      return {
        ok: inspected.ok,
        code: inspected.code,
        backupId: record.id,
        tier: record.tier,
        manifestHash: inspected.manifestHash,
        artifactCount: inspected.artifactCount,
        issues: inspected.issues,
      };
    });
    if (results.length === 1) return results[0];
    return {
      ok: results.every((item) => item.ok),
      code: results.every((item) => item.ok) ? 'ok' : results.find((item) => !item.ok).code,
      results,
    };
  }

  function mirror({ actorId = 'system', reason = 'artifact-mirror', timestamp } = {}) {
    const time = at(timestamp);
    const sourceCurrent = current();
    if (!sourceCurrent) return { ok: false, code: 'not-published', reason: 'Manifest алгоритмов ещё не опубликован' };
    const manifest = sourceCurrent.manifest;
    const check = validateArtifactManifest(manifest);
    if (!check.ok) {
      journal({ at: time, event: 'mirror-refused', code: check.code, actorId, reason });
      return { ok: false, code: check.code, reason: check.reason };
    }
    const planned = planArtifacts({ manifest, readSource: sourceReader, origin: 'repository' });
    if (!planned.ok) {
      journal({ at: time, event: 'mirror-refused', code: planned.code, actorId, reason, manifestHash: manifest.hash });
      return {
        ok: false, code: planned.code, reason: planned.reason, issues: planned.issues,
        manifestHash: manifest.hash, manifestId: sourceCurrent.state.manifestId,
      };
    }
    const built = buildMirrorObjects({ manifest, artifacts: planned.artifacts });
    if (!built.ok) return { ok: false, code: built.code, reason: built.reason };
    const created = backups.create({
      source: manifest.source,
      revision: manifest.revision,
      objects: built.objects,
      tiers: [tier],
      timestamp: time,
    });
    if (!created.ok) {
      journal({ at: time, event: 'mirror-refused', code: created.code, actorId, reason, manifestHash: manifest.hash });
      return created;
    }
    const entry = (created.backups ?? []).find((item) => item.tier === tier);
    if (!entry || entry.verified !== true) {
      journal({ at: time, event: 'mirror-refused', code: 'mirror-corrupt', actorId, reason, backupId: entry?.id ?? null });
      return {
        ok: false,
        code: 'mirror-corrupt',
        reason: 'Копия в назначении не прошла проверку; молча не перезаписываю повреждённое зеркало',
        backupId: entry?.id ?? null,
        tier,
        verifyCode: entry?.verifyCode ?? null,
      };
    }
    const inspected = verify({ backupId: entry.id, tier, mark: false });
    if (!inspected.ok) {
      journal({ at: time, event: 'mirror-refused', code: inspected.code, actorId, reason, backupId: entry.id });
      return { ...inspected, reason: 'Семантическая проверка зеркала не прошла', tier };
    }
    const code = entry.action === 'duplicate' ? 'already-mirrored' : 'mirrored';
    const state = backups.state();
    journal({
      at: time, event: 'mirror', code, backupId: entry.id, tier,
      artifactCount: planned.artifacts.length, manifestHash: manifest.hash, actorId, reason,
    });
    return {
      ok: true,
      code,
      backupId: entry.id,
      tier,
      action: entry.action,
      artifactCount: planned.artifacts.length,
      manifestHash: manifest.hash,
      metadataHash: built.manifestHash,
      independence: state.tiers[tier]?.independence ?? 'unknown',
      verified: true,
    };
  }

  /**
   * Проверенная копия по явному идентификатору: manifest алгоритмов и точные байты
   * артефактов. Без явного backupId копия не выбирается автоматически.
   */
  function readVerifiedCopy({ backupId = null, tier: copyTier = null } = {}) {
    if (typeof backupId !== 'string' || backupId.length === 0) {
      return { ok: false, code: 'backup-required', reason: 'Нужен явный идентификатор проверенной копии' };
    }
    const record = mirrorRecords().find((item) => item.id === backupId && (copyTier === null || item.tier === copyTier));
    if (!record) return { ok: false, code: 'mirror-missing', reason: 'Проверенная копия с таким идентификатором не найдена' };
    backups.verify({ id: record.id, tier: record.tier });
    const inspected = inspectCopy(record);
    if (!inspected.ok) {
      return {
        ok: false,
        code: inspected.code,
        reason: 'Копия не прошла проверку целостности',
        issues: inspected.issues,
        backupId: record.id,
        tier: record.tier,
      };
    }
    const tierStatus = backups.status().tiers.find((item) => item.name === record.tier) ?? null;
    return {
      ok: true,
      code: 'ok',
      backupId: record.id,
      tier: record.tier,
      record,
      manifest: inspected.manifest,
      manifestHash: inspected.manifestHash,
      manifestBytes: inspected.payloads[META_OBJECT_ID],
      payloads: inspected.payloads,
      artifactCount: inspected.artifactCount,
      independence: tierStatus?.independence ?? 'unknown',
      createdAt: record.createdAt,
    };
  }

  function status({ tier: onlyTier = null } = {}) {
    const backupStatus = backups.status();
    const records = mirrorRecords().filter((record) => onlyTier === null || record.tier === onlyTier);
    const sourceCurrent = current();
    const selectedTier = onlyTier ?? tier;
    const tierStatus = backupStatus.tiers.find((item) => item.name === selectedTier) ?? null;
    let latest = null;
    let stale = false;
    let changes = null;
    let sourceDrift = null;
    if (sourceCurrent) {
      const live = planArtifacts({ manifest: sourceCurrent.manifest, readSource: sourceReader });
      sourceDrift = live.ok ? { ok: true, code: 'ok', issues: [] } : { ok: false, code: live.code, issues: live.issues };
    }
    if (records.length > 0) {
      const record = records[0];
      const inspected = inspectCopy(record);
      latest = {
        backupId: record.id,
        tier: record.tier,
        createdAt: record.createdAt,
        manifestHash: inspected.manifestHash,
        artifactCount: inspected.artifactCount,
        verified: inspected.ok,
        code: inspected.ok ? 'ok' : inspected.code,
      };
      if (inspected.manifest && sourceCurrent) {
        const compared = compareManifests(inspected.manifest, sourceCurrent.manifest);
        stale = !compared.ok || sourceDrift?.ok === false;
        changes = sourceDrift?.ok === false ? sourceDrift.issues : compared.changes;
      }
    }
    return {
      ok: records.length > 0,
      code: records.length === 0 ? 'mirror-empty' : latest?.verified ? 'ok' : 'mirror-degraded',
      tier: selectedTier,
      independence: tierStatus?.independence ?? 'unknown',
      independenceDescription: tierStatus?.independenceDescription ?? 'Независимость носителя не проверена',
      tiers: backupStatus.tiers,
      mirrors: records.map((record) => ({
        id: record.id,
        tier: record.tier,
        createdAt: record.createdAt,
        manifestHash: record.manifestHash,
        artifactCount: record.objectCount - 1,
        verified: record.verified,
        pinned: record.pinned,
        revision: record.revision,
      })),
      verified: records.filter((record) => record.verified === true).length,
      latest,
      stale,
      changes,
      sourceDrift,
      current: sourceCurrent ? {
        manifestId: sourceCurrent.state.manifestId,
        manifestHash: sourceCurrent.manifest.hash,
        artifactCount: sourceCurrent.manifest.artifacts.length,
      } : null,
      independenceWarning: tierStatus?.independence === 'separate-device'
        ? null
        : 'Независимость носителя не проверена: зеркало и исходники могут лежать на одном диске',
    };
  }

  function history() {
    return mirrorRecords();
  }

  function activations() {
    if (!fs.existsSync(journalPath)) return [];
    return fs.readFileSync(journalPath, 'utf8').split('\n').filter(Boolean).map((line) => {
      try { return JSON.parse(line); } catch { return { event: 'invalid-record' }; }
    });
  }

  function activate({
    target, confirm = false, actorId = null, reason = null, backupId = null,
    tier: targetTier = null, replace = false, timestamp,
  } = {}) {
    const gate = normalizeActivation({ confirm, actorId, reason });
    if (!gate.ok) return gate;
    if (!activationRoot) return { ok: false, code: 'activation-policy-required', reason: 'Не настроено основание активации' };
    if (typeof target !== 'string' || target.length === 0) return { ok: false, code: 'target-required' };
    const placementCheck = validatePlacement({
      repository, mirrorRoot, destinationRoot, algorithmsStoreDir, activationRoot,
    });
    if (!placementCheck.ok) return placementCheck;
    const resolved = path.resolve(target);
    if (!inside(activationRoot, resolved) || resolved === path.resolve(activationRoot)) {
      return { ok: false, code: 'target-outside-policy', reason: 'Цель активации вне настроенного основания' };
    }
    const targetStats = lstatSafe(resolved);
    if (targetStats && targetStats.isSymbolicLink()) {
      return { ok: false, code: 'target-symlink', reason: 'Цель активации не может быть символической ссылкой' };
    }
    const time = at(timestamp);

    const candidates = mirrorRecords()
      .filter((record) => (backupId === null || record.id === backupId) && (targetTier === null || record.tier === targetTier));
    if (candidates.length === 0) return { ok: false, code: backupId ? 'mirror-missing' : 'mirror-empty' };
    const skipped = [];
    let chosen = null;
    for (const record of candidates) {
      backups.verify({ id: record.id, tier: record.tier });
      const inspected = inspectCopy(record);
      if (inspected.ok) { chosen = { record, inspected }; break; }
      skipped.push({ backupId: record.id, code: inspected.code, issues: inspected.issues });
    }
    if (!chosen) {
      journal({ at: time, event: 'activation-refused', code: 'no-verified-mirror', actorId: gate.actorId, reason: gate.reason });
      return { ok: false, code: 'no-verified-mirror', reason: 'Нет проверенного зеркала; активация остановлена', skipped };
    }
    const { record, inspected } = chosen;
    const manifest = inspected.manifest;
    const payloads = inspected.payloads;

    const markerPath = path.join(resolved, MARKER_FILE);
    if (fs.existsSync(resolved)) {
      const targetInfo = lstatSafe(resolved);
      if (targetInfo && !targetInfo.isDirectory()) {
        if (!replace) return { ok: false, code: 'target-not-directory', target: resolved };
      } else {
        const entries = fs.readdirSync(resolved);
        if (entries.length > 0) {
          const marker = readMarker(markerPath);
          const sameManifest = isActivationMarker(marker) && marker.manifestHash === manifest.hash;
          if (!replace && sameManifest) {
            const snapshot = snapshotTarget(resolved, manifest);
            if (snapshot.ok) {
              journal({
                at: time, event: 'activation-repeat', backupId: record.id, tier: record.tier,
                manifestHash: manifest.hash, actorId: gate.actorId, reason: gate.reason,
              });
              return {
                ok: true, code: 'already-active', target: resolved, backupId: record.id,
                tier: record.tier, manifestHash: manifest.hash, artifactCount: manifest.artifacts.length,
              };
            }
            journal({ at: time, event: 'activation-refused', code: 'target-modified', actorId: gate.actorId, reason: gate.reason });
            return { ok: false, code: 'target-modified', target: resolved, issues: [...snapshot.actual, ...snapshot.files] };
          }
          if (!replace) {
            return { ok: false, code: 'target-not-empty', target: resolved, chosen: record.id };
          }
        }
      }
    }

    const staging = `${resolved}.tmp-${sha256Hex(`${Date.now()}:${Math.random()}`).slice(0, 10)}`;
    let previous = null;
    try {
      fs.mkdirSync(staging, { recursive: true, mode: 0o700 });
      for (const artifact of manifest.artifacts) {
        const bytes = payloads[artifact.id];
        if (!Buffer.isBuffer(bytes)) throw new Error(`Нет байтов артефакта ${artifact.id}`);
        if (digest(bytes) !== artifact.hash) throw new Error(`Артефакт ${artifact.id} повреждён перед раскладкой`);
        const destination = path.join(staging, artifact.path);
        if (!inside(staging, artifact.path) || path.resolve(destination) === path.resolve(staging)) {
          throw new Error(`Небезопасный путь артефакта ${artifact.id}`);
        }
        writeImmutable(destination, bytes, 0o600);
        const written = fs.readFileSync(destination);
        if (digest(written) !== artifact.hash) throw new Error(`Записанный артефакт ${artifact.id} не совпал`);
      }
      const marker = activationMarker({
        manifestHash: manifest.hash,
        backupId: record.id,
        tier: record.tier,
        actorId: gate.actorId,
        reason: gate.reason,
        timestamp: time,
        artifactCount: manifest.artifacts.length,
      });
      writeAtomic(path.join(staging, MARKER_FILE), `${JSON.stringify(marker, null, 2)}\n`, 0o600);
      fsyncDir(staging);
      if (fs.existsSync(resolved)) {
        previous = `${resolved}.replaced-${time.replace(/[:.]/g, '-')}`;
        fs.renameSync(resolved, previous);
      }
      fs.mkdirSync(path.dirname(resolved), { recursive: true });
      fs.renameSync(staging, resolved);
      fsyncDir(path.dirname(resolved));
    } catch (error) {
      try { fs.rmSync(staging, { recursive: true, force: true }); } catch {}
      if (previous && !fs.existsSync(resolved)) { try { fs.renameSync(previous, resolved); } catch {} }
      journal({ at: time, event: 'activation-refused', code: 'activation-failed', actorId: gate.actorId, reason: gate.reason });
      return { ok: false, code: 'activation-failed', reason: error.message, backupId: record.id };
    }

    journal({
      at: time, event: 'activated', backupId: record.id, tier: record.tier,
      manifestHash: manifest.hash, artifactCount: manifest.artifacts.length,
      actorId: gate.actorId, reason: gate.reason,
      targetRef: path.relative(path.resolve(activationRoot), resolved),
    });
    return {
      ok: true,
      code: 'activated',
      target: resolved,
      backupId: record.id,
      tier: record.tier,
      manifestHash: manifest.hash,
      artifactCount: manifest.artifacts.length,
      previousTarget: previous,
      skipped,
    };
  }

  return {
    mirrorRoot,
    repository: path.resolve(repository),
    placement,
    tier,
    mirror,
    verify,
    status,
    history,
    readVerifiedCopy,
    activations,
    activate,
    current,
    backups,
    metaObjectId: META_OBJECT_ID,
    activationSchema: ACTIVATION_SCHEMA,
  };
}
