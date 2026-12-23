/**
 * Файловое хранилище карантина: состояние, неизменяемые копии обеих версий и журнал.
 * Автоматическая перезапись при конфликте запрещена; разрешение — только явным выбором.
 */
import fs from 'node:fs';
import path from 'node:path';
import { createHash } from 'node:crypto';
import {
  RECORD_SCHEMA, STATE_SCHEMA, chainKey, decide, emptyChain, emptyState, resolveDecision,
} from '../mirror/conflict.mjs';

const digest = (bytes) => `sha256:${createHash('sha256').update(bytes).digest('hex')}`;
const rel = (root, file) => path.relative(root, file).split(path.sep).join('/');
const descriptor = (value) => Buffer.from(`${JSON.stringify(value, null, 2)}\n`, 'utf8');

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

function normalizePayload(payload) {
  if (payload === undefined || payload === null) return null;
  if (Buffer.isBuffer(payload)) return payload;
  if (payload instanceof Uint8Array) return Buffer.from(payload);
  if (typeof payload === 'string') return Buffer.from(payload, 'utf8');
  throw new Error('Содержимое ревизии должно быть строкой или буфером');
}

export function openStore(root, { clock = () => new Date() } = {}) {
  const stateFile = path.join(root, 'state.json');
  const journalFile = path.join(root, 'journal.jsonl');
  const copiesDir = path.join(root, 'copies');
  const revisionsDir = path.join(root, 'revisions');
  fs.mkdirSync(copiesDir, { recursive: true });
  fs.mkdirSync(revisionsDir, { recursive: true });
  let state;
  if (fs.existsSync(stateFile)) {
    state = JSON.parse(fs.readFileSync(stateFile, 'utf8'));
    if (state?.schema !== STATE_SCHEMA || typeof state.chains !== 'object' || state.chains === null) {
      throw new Error('Неизвестная схема состояния карантина');
    }
  } else {
    state = emptyState();
  }
  const now = () => clock().toISOString();

  function persist() {
    writeAtomic(stateFile, `${JSON.stringify(state, null, 2)}\n`);
  }

  function journal(entry) {
    fs.appendFileSync(journalFile, `${JSON.stringify(entry)}\n`, 'utf8');
    fsyncDir(root);
  }

  function chainFor(event, create = false) {
    const key = chainKey(event.sourceId, event.scope);
    let chain = state.chains[key] ?? null;
    if (!chain && create) {
      chain = emptyChain({ sourceId: event.sourceId, scope: event.scope, epoch: event.epoch, version: event.version });
      state.chains[key] = chain;
    }
    return chain;
  }

  function saveRevision(event, payload) {
    if (payload) {
      const file = path.join(revisionsDir, `${event.revisionId}.bin`);
      writeImmutable(file, payload);
      return { file: rel(root, file), contentHash: digest(payload) };
    }
    const file = path.join(revisionsDir, `${event.revisionId}.json`);
    const bytes = descriptor({ revisionId: event.revisionId, manifestHash: event.manifestHash, sequence: event.sequence, note: 'metadata-only' });
    writeImmutable(file, bytes);
    return { file: null, contentHash: digest(bytes) };
  }

  function preserve(conflictId, side, event, payload) {
    const dir = path.join(copiesDir, conflictId);
    const suffix = payload ? 'bin' : 'json';
    const file = path.join(dir, `${side}.${suffix}`);
    const bytes = payload ?? descriptor({
      revisionId: event.revisionId, sequence: event.sequence, manifestHash: event.manifestHash,
      payloadHash: event.payloadHash ?? null, note: 'metadata-only',
    });
    writeImmutable(file, bytes);
    return {
      side,
      revisionId: event.revisionId,
      sequence: event.sequence,
      manifestHash: event.manifestHash,
      payloadHash: event.payloadHash ?? null,
      contentHash: digest(bytes),
      file: rel(root, file),
      content: payload ? 'bytes' : 'metadata-only',
    };
  }

  function readCopy(copy) {
    const file = path.join(root, copy.file);
    if (!fs.existsSync(file)) return { ok: false, code: 'copy-unavailable' };
    const bytes = fs.readFileSync(file);
    if (digest(bytes) !== copy.contentHash) return { ok: false, code: 'copy-corrupt' };
    return { ok: true, bytes };
  }

  function record(event, payload = null) {
    const bytes = normalizePayload(payload);
    if (bytes && event?.payloadHash && digest(bytes) !== event.payloadHash) {
      throw new Error('Содержимое не совпадает с payloadHash — событие отклонено без изменения состояния');
    }
    const normalized = { ...event };
    if (bytes && !normalized.payloadHash) normalized.payloadHash = digest(bytes);
    const decision = decide(state, normalized);
    if (decision.action === 'duplicate') {
      journal({ at: now(), event: 'duplicate', sourceId: normalized.sourceId, scope: normalized.scope, sequence: normalized.sequence, revisionId: normalized.revisionId });
      return decision;
    }
    if (decision.action === 'apply') {
      const chain = chainFor(normalized, true);
      const stored = saveRevision(normalized, bytes);
      const entry = {
        revisionId: normalized.revisionId,
        sequence: normalized.sequence,
        manifestHash: normalized.manifestHash,
        payloadHash: normalized.payloadHash ?? null,
        at: now(),
      };
      chain.epoch = normalized.epoch;
      chain.version = normalized.version;
      chain.applied = { ...entry, payloadFile: stored.file };
      chain.history = chain.history.filter((item) => item.sequence !== entry.sequence);
      chain.history.push(entry);
      chain.history.sort((a, b) => (BigInt(a.sequence) < BigInt(b.sequence) ? -1 : BigInt(a.sequence) > BigInt(b.sequence) ? 1 : 0));
      persist();
      journal({ at: entry.at, event: 'applied', sourceId: normalized.sourceId, scope: normalized.scope, sequence: entry.sequence, revisionId: entry.revisionId, manifestHash: entry.manifestHash });
      return { ...decision, revisionId: entry.revisionId, sequence: entry.sequence, nextExpectedSequence: (BigInt(entry.sequence) + 1n).toString() };
    }
    if (decision.action === 'blocked') {
      const chain = chainFor(normalized, true);
      const id = `d-${digest(`${normalized.sourceId}\u0000${normalized.scope}\u0000${normalized.epoch}\u0000${normalized.sequence}\u0000${normalized.manifestHash}`).slice(7, 39)}`;
      let saved = (chain.deferred ?? []).find((item) => item.id === id) ?? null;
      if (!saved) {
        const copy = preserve(id, 'incoming', normalized, bytes);
        saved = { id, at: now(), sequence: normalized.sequence, revisionId: normalized.revisionId, manifestHash: normalized.manifestHash, file: copy.file };
        chain.deferred = [...(chain.deferred ?? []), saved];
        persist();
        journal({ at: saved.at, event: 'blocked', sourceId: normalized.sourceId, scope: normalized.scope, sequence: saved.sequence, revisionId: saved.revisionId, manifestHash: saved.manifestHash, open: decision.open });
      }
      return { ...decision, deferred: { id: saved.id, file: saved.file } };
    }
    if (decision.action !== 'quarantine') throw new Error(`Неизвестное решение: ${decision.action}`);

    const chain = chainFor(normalized, true);
    const id = `q-${digest(`${normalized.sourceId}\u0000${normalized.scope}\u0000${normalized.epoch}\u0000${normalized.sequence}\u0000${normalized.manifestHash}\u0000${decision.code}`).slice(7, 39)}`;
    const existing = (chain.conflicts ?? []).find((item) => item.id === id);
    if (existing) return { ...decision, record: existing };
    const applied = chain.applied;
    const copies = [];
    if (applied) {
      const appliedEvent = {
        revisionId: applied.revisionId, sequence: applied.sequence, manifestHash: applied.manifestHash,
        payloadHash: applied.payloadHash ?? null,
      };
      const appliedBytes = applied.payloadFile ? fs.readFileSync(path.join(root, applied.payloadFile)) : null;
      copies.push(preserve(id, 'existing', appliedEvent, appliedBytes));
    }
    copies.push(preserve(id, 'incoming', normalized, bytes));
    const record = {
      schema: RECORD_SCHEMA,
      id,
      kind: decision.code,
      reasonCode: decision.code,
      reason: decision.reason,
      sourceId: normalized.sourceId,
      scope: normalized.scope,
      epoch: normalized.epoch,
      sequence: normalized.sequence,
      version: normalized.version,
      status: 'open',
      createdAt: now(),
      resolvedAt: null,
      resolvedBy: null,
      chosenRevision: null,
      incoming: {
        revisionId: normalized.revisionId, sequence: normalized.sequence,
        manifestHash: normalized.manifestHash, payloadHash: normalized.payloadHash ?? null,
      },
      existing: applied ? {
        revisionId: applied.revisionId, sequence: applied.sequence,
        manifestHash: applied.manifestHash, payloadHash: applied.payloadHash ?? null,
      } : null,
      copies,
    };
    chain.conflicts = [...(chain.conflicts ?? []), record];
    persist();
    journal({ at: record.createdAt, event: 'quarantined', sourceId: record.sourceId, scope: record.scope, sequence: record.sequence, revisionId: record.incoming.revisionId, manifestHash: record.incoming.manifestHash, conflict: record.id, kind: record.kind });
    return { ...decision, record };
  }

  function resolve({ conflictId, choiceRevisionId, actorId, reason }) {
    let chain = null;
    let record = null;
    for (const candidate of Object.values(state.chains)) {
      const found = (candidate.conflicts ?? []).find((item) => item.id === conflictId);
      if (found) { chain = candidate; record = found; break; }
    }
    if (!record) return { ok: false, code: 'unknown-conflict' };
    const decision = resolveDecision({ record, choiceRevisionId, actorId, reason });
    if (!decision.ok) return decision;
    for (const copy of record.copies) {
      const read = readCopy(copy);
      if (!read.ok) return read;
    }
    if (decision.winner.side === 'incoming') {
      const incoming = record.copies.find((copy) => copy.side === 'incoming');
      const read = readCopy(incoming);
      if (incoming.content !== 'bytes') return { ok: false, code: 'payload-required' };
      const target = path.join(revisionsDir, `${incoming.revisionId}.bin`);
      writeImmutable(target, read.bytes);
      const entry = {
        revisionId: incoming.revisionId,
        sequence: incoming.sequence,
        manifestHash: incoming.manifestHash,
        payloadHash: incoming.payloadHash ?? null,
        at: now(),
      };
      chain.epoch = record.epoch;
      chain.version = record.version;
      chain.applied = { ...entry, payloadFile: rel(root, target) };
      chain.history = chain.history.filter((item) => item.sequence !== entry.sequence);
      chain.history.push(entry);
      chain.history.sort((a, b) => (BigInt(a.sequence) < BigInt(b.sequence) ? -1 : BigInt(a.sequence) > BigInt(b.sequence) ? 1 : 0));
    }
    record.status = 'resolved';
    record.resolvedAt = now();
    record.resolvedBy = decision.actorId;
    record.chosenRevision = decision.winner.revisionId;
    record.outcome = decision.winner.side;
    record.resolutionReason = decision.reason;
    persist();
    journal({ at: record.resolvedAt, event: 'resolved', conflict: record.id, actorId: decision.actorId, chosenRevision: decision.winner.revisionId, outcome: decision.winner.side, reason: decision.reason });
    return {
      ok: true,
      conflict: record.id,
      winner: decision.winner,
      nextExpectedSequence: decision.nextExpectedSequence,
      actorId: decision.actorId,
      reason: decision.reason,
    };
  }

  function inspect() {
    const chains = Object.values(state.chains).map((chain) => {
      const open = (chain.conflicts ?? []).filter((item) => item.status === 'open');
      return {
        sourceId: chain.sourceId,
        scope: chain.scope,
        epoch: chain.epoch,
        version: chain.version,
        applied: chain.applied ? {
          sequence: chain.applied.sequence,
          revisionId: chain.applied.revisionId,
          manifestHash: chain.applied.manifestHash,
        } : null,
        blocked: open.length > 0,
        open: open.map((item) => item.id),
        resolved: (chain.conflicts ?? []).filter((item) => item.status === 'resolved').length,
        deferred: (chain.deferred ?? []).map((item) => ({
          id: item.id, sequence: item.sequence, revisionId: item.revisionId,
          manifestHash: item.manifestHash, at: item.at, file: item.file,
        })),
      };
    });
    const conflicts = Object.values(state.chains).flatMap((chain) => (chain.conflicts ?? []).map((item) => ({
      id: item.id,
      kind: item.kind,
      status: item.status,
      sourceId: item.sourceId,
      scope: item.scope,
      epoch: item.epoch,
      sequence: item.sequence,
      reason: item.reason,
      createdAt: item.createdAt,
      resolvedAt: item.resolvedAt,
      resolvedBy: item.resolvedBy,
      chosenRevision: item.chosenRevision,
      copies: item.copies.map((copy) => ({
        side: copy.side, revisionId: copy.revisionId, sequence: copy.sequence,
        manifestHash: copy.manifestHash, content: copy.content,
      })),
    })));
    return {
      schema: state.schema,
      blocked: chains.filter((chain) => chain.blocked).map((chain) => ({ sourceId: chain.sourceId, scope: chain.scope, epoch: chain.epoch, open: chain.open })),
      chains,
      conflicts,
    };
  }

  return { root, record, resolve, inspect, journalPath: journalFile, state: () => state };
}
