/**
 * Файловое хранилище версионированных резервных копий.
 * Отличается от живой реплики: каждая копия неизменяема, имеет manifest и проверку,
 * лежит отдельно по уровням хранения (носителям) с честно показанной независимостью.
 * Политика хранения не удаляет последнюю проверенную копию и не трогает непроверенные.
 */
import fs from 'node:fs';
import path from 'node:path';
import { createHash } from 'node:crypto';
import {
  BACKUP_SCHEMA, STATE_SCHEMA, buildManifest, checkSpace, describeIndependence, digest,
  estimateBackupBytes, normalizeIndependence, normalizePolicy, normalizeRevision,
  normalizeSource, planRetention, validateManifest,
} from '../mirror/backup.mjs';

const sortedNames = (dir) => fs.readdirSync(dir).sort();
const newestFirst = (a, b) => (a.createdAt < b.createdAt ? 1 : a.createdAt > b.createdAt ? -1 : (a.id < b.id ? 1 : a.id > b.id ? -1 : 0));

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

function writeImmutable(file, bytes) {
  fs.mkdirSync(path.dirname(file), { recursive: true });
  try {
    const fd = fs.openSync(file, 'wx');
    try {
      fs.writeFileSync(fd, bytes);
      fs.fsyncSync(fd);
    } finally {
      fs.closeSync(fd);
    }
    fsyncDir(path.dirname(file));
  } catch (error) {
    if (error.code !== 'EEXIST') throw error;
    const existing = fs.readFileSync(file);
    if (!existing.equals(Buffer.from(bytes))) throw new Error(`Файл уже существует с другим содержимым: ${file}`);
  }
}

const normalizeBytes = (value) => {
  if (Buffer.isBuffer(value)) return value;
  if (value instanceof Uint8Array) return Buffer.from(value);
  if (typeof value === 'string') return Buffer.from(value, 'utf8');
  return null;
};

function backupId({ source, revision, contentHash, tier }) {
  const key = `${source.id}\u0000${source.scope}\u0000${revision.epoch}\u0000${revision.sequence}\u0000${contentHash}\u0000${tier}`;
  return `b-${createHash('sha256').update(key).digest('hex').slice(0, 32)}`;
}

export function openStore(root, { clock = () => new Date(), freeBytes = null } = {}) {
  const stateFile = path.join(root, 'state.json');
  const journalFile = path.join(root, 'journal.jsonl');
  const backupsDir = path.join(root, 'backups');
  fs.mkdirSync(backupsDir, { recursive: true });
  let state;
  if (fs.existsSync(stateFile)) {
    state = JSON.parse(fs.readFileSync(stateFile, 'utf8'));
    if (state?.schema !== STATE_SCHEMA || typeof state.tiers !== 'object' || state.tiers === null ||
        !Array.isArray(state.backups)) {
      throw new Error('Неизвестная схема состояния резервных копий');
    }
    state.policy ??= {};
    state.policy.tiers ??= {};
  } else {
    state = { schema: STATE_SCHEMA, tiers: {}, policy: { default: normalizePolicy(), tiers: {} }, backups: [], lastPrune: null };
  }
  const now = () => clock().toISOString();

  const persist = () => writeAtomic(stateFile, `${JSON.stringify(state, null, 2)}\n`);
  const journal = (entry) => {
    fs.appendFileSync(journalFile, `${JSON.stringify(entry)}\n`, 'utf8');
    fsyncDir(root);
  };

  const tierDir = (tier) => path.join(backupsDir, tier);
  const backupDir = (tier, id) => path.join(tierDir(tier), id);
  const objectDir = (tier, id) => path.join(backupDir(tier, id), 'objects');

  function ensureTier(name) {
    if (!state.tiers[name]) {
      state.tiers[name] = { independence: 'unknown', checkedAt: null, basis: null, capacityBytes: null, createdAt: now() };
      journal({ at: now(), event: 'tier-registered', tier: name, independence: 'unknown' });
    }
    return state.tiers[name];
  }

  function configureTier(name, options = {}) {
    if (typeof name !== 'string' || !/^[A-Za-z0-9._-]{1,64}$/.test(name) || name === '.' || name === '..') {
      return { ok: false, code: 'invalid-tier' };
    }
    let independence;
    try {
      independence = normalizeIndependence(options);
    } catch (error) {
      return { ok: false, code: 'independence-unverified', reason: error.message };
    }
    let capacityBytes = options.capacityBytes ?? null;
    if (capacityBytes !== null) {
      capacityBytes = Number(capacityBytes);
      if (!Number.isFinite(capacityBytes) || capacityBytes < 0) return { ok: false, code: 'invalid-capacity' };
    }
    const tier = ensureTier(name);
    Object.assign(tier, independence, { capacityBytes });
    if (options.policy !== undefined) state.policy.tiers[name] = normalizePolicy(options.policy);
    persist();
    journal({ at: now(), event: 'tier-configured', tier: name, independence: independence.independence, capacityBytes });
    return { ok: true, code: 'ok', tier: { name, ...independence, capacityBytes }, description: describeIndependence(independence.independence) };
  }

  function usedBytes(tier) {
    return state.backups.filter((record) => record.tier === tier).reduce((total, record) => total + record.bytes, 0);
  }

  function availableBytes(tier) {
    const config = state.tiers[tier] ?? {};
    if (config.capacityBytes !== null && config.capacityBytes !== undefined) {
      return { available: Number(config.capacityBytes) - usedBytes(tier), source: 'capacity' };
    }
    if (typeof freeBytes === 'function') {
      try {
        const value = Number(freeBytes({ tier, root }));
        if (Number.isFinite(value)) return { available: value, source: 'provider' };
      } catch {}
    }
    try {
      const stats = fs.statfsSync(root);
      return { available: Number(stats.bavail) * Number(stats.bsize), source: 'filesystem' };
    } catch {
      return { available: null, source: 'unknown' };
    }
  }

  function readBackup(tier, id) {
    const file = path.join(backupDir(tier, id), 'manifest.json');
    if (!fs.existsSync(file)) return { ok: false, code: 'backup-missing' };
    const manifestBytes = fs.readFileSync(file);
    let manifest;
    try {
      manifest = JSON.parse(manifestBytes.toString('utf8'));
    } catch {
      return { ok: false, code: 'manifest-corrupt' };
    }
    const objectFiles = objectDir(tier, id);
    const payloads = {};
    if (fs.existsSync(objectFiles)) {
      for (const name of sortedNames(objectFiles)) payloads[name] = fs.readFileSync(path.join(objectFiles, name));
    }
    const check = validateManifest(manifest, payloads);
    if (!check.ok) return { ...check, manifestBytes, manifest };
    const manifestHash = digest(manifestBytes);
    if (digest(Buffer.from(JSON.stringify(manifest, null, 2) + '\n', 'utf8')) !== manifestHash) {
      return { ok: false, code: 'manifest-format-mismatch', manifestBytes, manifest };
    }
    return { ok: true, code: 'ok', manifest, manifestBytes, manifestHash, payloads };
  }

  function writeNew(tier, id, manifestBytes, objects) {
    const target = backupDir(tier, id);
    fs.mkdirSync(tierDir(tier), { recursive: true });
    if (fs.existsSync(target)) {
      const existing = readBackup(tier, id);
      if (!existing.ok) throw new Error(`Существующая копия ${id} повреждена: ${existing.code}`);
      return { existing: true };
    }
    const temp = path.join(tierDir(tier), `.tmp-${createHash('sha256').update(`${id}:${Date.now()}:${Math.random()}`).digest('hex').slice(0, 12)}`);
    fs.mkdirSync(path.join(temp, 'objects'), { recursive: true });
    try {
      writeImmutable(path.join(temp, 'manifest.json'), manifestBytes);
      for (const object of objects) writeImmutable(path.join(temp, 'objects', object.id), object.bytes);
      fsyncDir(path.join(temp, 'objects'));
      fs.renameSync(temp, target);
      fsyncDir(tierDir(tier));
    } catch (error) {
      try { fs.rmSync(temp, { recursive: true, force: true }); } catch {}
      throw error;
    }
    return { existing: false };
  }

  function verifyRecord(record) {
    const read = readBackup(record.tier, record.id);
    if (read.ok && read.manifestHash !== record.manifestHash) {
      record.verified = false;
      record.verifiedAt = null;
      record.verifyCode = 'record-hash-mismatch';
      return { ok: false, code: 'record-hash-mismatch', reason: 'Manifest не совпадает с записью состояния' };
    }
    record.verified = read.ok === true;
    record.verifiedAt = read.ok ? now() : null;
    record.verifyCode = read.code;
    return read;
  }

  function create({ source, revision, objects, tiers, tier, timestamp } = {}) {
    const normalizedSource = normalizeSource(source);
    const normalizedRevision = normalizeRevision(revision);
    if (!Array.isArray(objects) || objects.length === 0) throw new Error('Пустой состав резервной копии запрещён');
    const payloads = objects.map((object) => {
      const bytes = normalizeBytes(object?.bytes);
      if (!bytes || typeof object?.id !== 'string') throw new Error('У каждого объекта нужны id и байты');
      return { id: object.id, bytes };
    });
    const targets = Array.isArray(tiers) && tiers.length ? [...tiers] : [tier ?? Object.keys(state.tiers)[0] ?? 'local'];
    const uniqueTargets = [...new Set(targets)];
    for (const name of uniqueTargets) {
      if (typeof name !== 'string' || !/^[A-Za-z0-9._-]{1,64}$/.test(name) || name === '.' || name === '..') {
        return { ok: false, code: 'invalid-tier', reason: 'Недопустимое имя уровня хранения' };
      }
    }
    const manifest = buildManifest({
      source: normalizedSource,
      revision: normalizedRevision,
      timestamp: timestamp ?? now(),
      objects: payloads,
    });
    const manifestBytes = Buffer.from(`${JSON.stringify(manifest, null, 2)}\n`, 'utf8');
    const manifestHash = digest(manifestBytes);
    const required = estimateBackupBytes(payloads);

    const plan = uniqueTargets.map((name) => {
      ensureTier(name);
      const space = availableBytes(name);
      return { tier: name, required, ...space, check: checkSpace({ required, available: space.available }) };
    });
    const blocked = plan.filter((item) => !item.check.ok);
    if (blocked.length) {
      persist();
      journal({ at: now(), event: 'create-refused', reason: 'insufficient-space', required, tiers: uniqueTargets });
      return {
        ok: false,
        code: 'insufficient-space',
        reason: 'Недостаточно места: ни одна копия не записана',
        details: blocked.map((item) => ({
          tier: item.tier, required: item.required, available: item.available,
          missing: item.check.missing ?? null, source: item.source,
        })),
      };
    }

    const results = [];
    for (const name of uniqueTargets) {
      ensureTier(name);
      const id = backupId({ source: normalizedSource, revision: normalizedRevision, contentHash: manifest.hash, tier: name });
      const record = state.backups.find((item) => item.id === id);
      if (record) {
        verifyRecord(record);
        persist();
        journal({ at: now(), event: 'duplicate', backup: id, tier: name, verified: record.verified });
        results.push({ tier: name, id, action: 'duplicate', verified: record.verified, verifyCode: record.verifyCode });
        continue;
      }
      const written = writeNew(name, id, manifestBytes, payloads);
      const entry = {
        schema: BACKUP_SCHEMA,
        id,
        tier: name,
        source: normalizedSource,
        revision: normalizedRevision,
        createdAt: manifest.timestamp,
        manifestHash,
        objectCount: payloads.length,
        bytes: payloads.reduce((total, item) => total + item.bytes.length, 0),
        independence: state.tiers[name].independence,
        verified: false,
        verifiedAt: null,
        verifyCode: null,
        pinned: false,
        status: manifest.status,
      };
      if (written.existing) {
        const stored = readBackup(name, id);
        if (!stored.ok) throw new Error(`Существующая копия ${id} повреждена: ${stored.code}`);
        entry.createdAt = stored.manifest.timestamp;
        entry.manifestHash = stored.manifestHash;
        entry.objectCount = stored.manifest.objects.length;
        entry.bytes = stored.manifest.objects.reduce((total, object) => total + Number(object.size), 0);
        entry.status = stored.manifest.status;
      }
      const read = verifyRecord(entry);
      state.backups.push(entry);
      persist();
      journal({
        at: now(), event: written.existing ? 'adopted' : 'created', backup: id, tier: name,
        manifestHash: entry.manifestHash, objects: entry.objectCount, bytes: entry.bytes, verified: entry.verified, verifyCode: entry.verifyCode,
      });
      results.push({
        tier: name, id, action: written.existing ? 'adopted' : 'created',
        verified: entry.verified, verifyCode: entry.verifyCode,
      });
      if (!read.ok) {
        return { ok: false, code: 'verification-failed', reason: read.reason, backup: id, tier: name, results };
      }
    }
    return { ok: true, code: 'ok', manifestHash, manifest, backups: results };
  }

  function verify({ id, tier } = {}) {
    const targets = state.backups.filter((record) => (id ? record.id === id : true) && (tier ? record.tier === tier : true));
    if (targets.length === 0) return { ok: false, code: id ? 'unknown-backup' : 'unknown-tier', tier: tier ?? null };
    const results = targets.map((record) => {
      const read = verifyRecord(record);
      journal({
        at: now(), event: 'verified', backup: record.id, tier: record.tier,
        result: read.code, ok: read.ok === true,
      });
      return {
        id: record.id, tier: record.tier, ok: read.ok === true, code: read.code,
        reason: read.reason ?? null, revision: record.revision, createdAt: record.createdAt,
      };
    });
    persist();
    return { ok: results.every((item) => item.ok), code: 'ok', results };
  }

  function list() {
    return state.backups
      .slice()
      .sort((a, b) => (a.createdAt < b.createdAt ? 1 : a.createdAt > b.createdAt ? -1 : (a.id < b.id ? 1 : -1)))
      .map((record) => ({
        id: record.id,
        tier: record.tier,
        source: record.source,
        revision: record.revision,
        createdAt: record.createdAt,
        manifestHash: record.manifestHash,
        objectCount: record.objectCount,
        bytes: record.bytes,
        verified: record.verified,
        verifiedAt: record.verifiedAt,
        verifyCode: record.verifyCode,
        pinned: record.pinned,
        status: record.status,
      }));
  }

  function status() {
    const tiers = Object.entries(state.tiers).map(([name, config]) => {
      const records = state.backups.filter((record) => record.tier === name);
      const verified = records.filter((record) => record.verified === true).sort(newestFirst);
      const latest = verified[0] ?? null;
      return {
        name,
        independence: config.independence,
        independenceDescription: describeIndependence(config.independence),
        independenceCheckedAt: config.checkedAt,
        independenceBasis: config.basis,
        capacityBytes: config.capacityBytes,
        usedBytes: usedBytes(name),
        availableBytes: availableBytes(name).available,
        backups: records.length,
        verified: verified.length,
        latestVerified: latest ? {
          id: latest.id, createdAt: latest.createdAt, revision: latest.revision,
          ageSeconds: Math.max(0, Math.floor((clock().getTime() - Date.parse(latest.createdAt)) / 1000)),
        } : null,
        degraded: records.length > 0 && (!latest || records.some((record) => record.verified !== true)),
      };
    });
    const unverified = state.backups.filter((record) => record.verified !== true);
    return {
      schema: state.schema,
      now: now(),
      tiers,
      independenceWarning: tiers.every((tier) => tier.independence === 'unknown')
        ? 'Независимость носителей не проверена: копии могут лежать на одном диске'
        : null,
      backups: state.backups.length,
      unverified: unverified.map((record) => ({ id: record.id, tier: record.tier, verifyCode: record.verifyCode })),
      lastPrune: state.lastPrune,
      policy: { default: state.policy.default, tiers: state.policy.tiers },
    };
  }

  function prune({ tier, policy, actorId = 'system', reason = 'retention' } = {}) {
    const targets = Object.keys(state.tiers).filter((name) => !tier || name === tier);
    const report = [];
    for (const name of targets) {
      const records = state.backups.filter((record) => record.tier === name);
      if (records.length === 0) continue;
      for (const record of records) verifyRecord(record);
      const plan = planRetention(records, policy ?? state.policy.tiers[name] ?? state.policy.default);
      let deletedBytes = 0;
      const deleted = [];
      for (const item of plan.remove) {
        const record = records.find((entry) => entry.id === item.id);
        if (!record || record.verified !== true) continue;
        const leftVerified = records.filter((entry) => entry.verified === true && entry.id !== record.id).length;
        if (leftVerified < plan.policy.minVerified) continue;
        fs.rmSync(backupDir(name, record.id), { recursive: true, force: true });
        state.backups = state.backups.filter((entry) => entry.id !== record.id);
        deletedBytes += record.bytes;
        deleted.push({ id: record.id, reason: item.reason, bytes: record.bytes });
        journal({ at: now(), event: 'pruned', backup: record.id, tier: name, reason: item.reason, actorId, basis: reason });
      }
      persist();
      report.push({
        tier: name,
        deleted,
        deletedBytes,
        kept: plan.keep,
        newestVerified: plan.newestVerified,
        verifiedCount: plan.verifiedCount,
      });
    }
    state.lastPrune = { at: now(), actorId, reason, tiers: targets };
    persist();
    return { ok: true, code: 'ok', report };
  }

  function remove({ id, actorId, reason, confirm = false } = {}) {
    if (confirm !== true) return { ok: false, code: 'confirmation-required' };
    if (typeof actorId !== 'string' || actorId.trim().length < 1) return { ok: false, code: 'actor-required' };
    if (typeof reason !== 'string' || reason.trim().length < 3) return { ok: false, code: 'reason-required' };
    const record = state.backups.find((entry) => entry.id === id);
    if (!record) return { ok: false, code: 'unknown-backup' };
    const sameTier = state.backups.filter((entry) => entry.tier === record.tier);
    for (const entry of sameTier) verifyRecord(entry);
    const verifiedOthers = sameTier.filter((entry) => entry.verified === true && entry.id !== id);
    if (record.verified === true && verifiedOthers.length === 0) {
      persist();
      return { ok: false, code: 'last-verified-protected', reason: 'Нельзя удалить единственную проверенную копию' };
    }
    fs.rmSync(backupDir(record.tier, record.id), { recursive: true, force: true });
    state.backups = state.backups.filter((entry) => entry.id !== id);
    persist();
    journal({ at: now(), event: 'removed', backup: id, tier: record.tier, actorId, reason });
    return { ok: true, code: 'ok', removed: id, tier: record.tier };
  }

  function restore({
    backupId, tier, targetDir, actorId, reason, confirm = false, replace = false,
  } = {}) {
    if (confirm !== true) return { ok: false, code: 'confirmation-required' };
    if (typeof actorId !== 'string' || actorId.trim().length < 1) return { ok: false, code: 'actor-required' };
    if (typeof reason !== 'string' || reason.trim().length < 3) return { ok: false, code: 'reason-required' };
    if (typeof targetDir !== 'string' || targetDir.length === 0) return { ok: false, code: 'target-required' };
    const target = path.resolve(targetDir);
    const inside = path.resolve(root);
    if (target === inside || target.startsWith(`${inside}${path.sep}`)) {
      return { ok: false, code: 'target-inside-store', reason: 'Нельзя восстанавливать внутрь хранилища копий' };
    }

    const candidates = state.backups
      .filter((record) => (backupId ? record.id === backupId : true) && (tier ? record.tier === tier : true))
      .sort(newestFirst);
    if (candidates.length === 0) return { ok: false, code: 'unknown-backup' };
    if (backupId && candidates[0].id !== backupId) return { ok: false, code: 'unknown-backup' };

    const skipped = [];
    let chosen = null;
    let read = null;
    for (const record of candidates) {
      const attempt = verifyRecord(record);
      if (attempt.ok) { chosen = record; read = attempt; break; }
      skipped.push({ id: record.id, tier: record.tier, code: attempt.code, reason: attempt.reason ?? null });
    }
    if (!chosen) {
      persist();
      journal({ at: now(), event: 'restore-refused', reason: 'no-verified-backup', skipped: skipped.map((item) => item.id) });
      return { ok: false, code: 'no-verified-backup', skipped, reason: 'Нет проверенной копии для восстановления' };
    }

    if (fs.existsSync(target)) {
      const entries = fs.readdirSync(target);
      if (entries.length > 0 && replace !== true) {
        persist();
        return { ok: false, code: 'target-not-empty', target, chosen: chosen.id };
      }
    }
    const staging = `${target}.tmp-${createHash('sha256').update(`${Date.now()}:${Math.random()}`).digest('hex').slice(0, 10)}`;
    fs.mkdirSync(path.join(staging, 'objects'), { recursive: true });
    let previous = null;
    try {
      writeImmutable(path.join(staging, 'manifest.json'), read.manifestBytes);
      for (const object of read.manifest.objects) {
        writeImmutable(path.join(staging, 'objects', object.id), read.payloads[object.id]);
      }
      const recheck = validateManifest(JSON.parse(fs.readFileSync(path.join(staging, 'manifest.json'), 'utf8')), Object.fromEntries(
        read.manifest.objects.map((object) => [object.id, fs.readFileSync(path.join(staging, 'objects', object.id))]),
      ));
      if (!recheck.ok) throw new Error(`Восстановленная копия не прошла проверку: ${recheck.code}`);
      fsyncDir(path.join(staging, 'objects'));
      if (fs.existsSync(target)) {
        previous = `${target}.replaced-${now().replace(/[:.]/g, '-')}`;
        fs.renameSync(target, previous);
      }
      fs.mkdirSync(path.dirname(target), { recursive: true });
      fs.renameSync(staging, target);
      fsyncDir(path.dirname(target));
    } catch (error) {
      try { fs.rmSync(staging, { recursive: true, force: true }); } catch {}
      if (previous && !fs.existsSync(target)) { try { fs.renameSync(previous, target); } catch {} }
      persist();
      return { ok: false, code: 'restore-failed', reason: error.message, chosen: chosen.id };
    }

    const degraded = skipped.length > 0;
    persist();
    journal({
      at: now(), event: 'restored', backup: chosen.id, tier: chosen.tier, target,
      actorId, reason, degraded, skipped: skipped.map((item) => ({ id: item.id, code: item.code })),
      revision: chosen.revision, manifestHash: chosen.manifestHash,
    });
    return {
      ok: true,
      code: 'ok',
      backup: chosen.id,
      tier: chosen.tier,
      source: chosen.source,
      revision: chosen.revision,
      manifestHash: chosen.manifestHash,
      target,
      objects: read.manifest.objects.length,
      bytes: chosen.bytes,
      degraded,
      skipped,
      previousTarget: previous,
    };
  }

  function pin({ id, pinned = true } = {}) {
    const record = state.backups.find((entry) => entry.id === id);
    if (!record) return { ok: false, code: 'unknown-backup' };
    record.pinned = pinned === true;
    persist();
    journal({ at: now(), event: 'pin', backup: id, pinned: record.pinned });
    return { ok: true, code: 'ok', id, pinned: record.pinned };
  }

  return {
    root,
    create,
    verify,
    restore,
    prune,
    remove,
    pin,
    list,
    status,
    configureTier,
    state: () => state,
    journalPath: journalFile,
  };
}
