/**
 * Правила конфликтов и карантина ревизий зеркала.
 * Чистые функции без ввода-вывода: одинаковые решения в инструментах и на сервере.
 * Хеш подтверждает целостность относительно ожидаемого значения, но не истинность данных,
 * поэтому конфликт никогда не разрешается автоматическим выбором стороны.
 */

export const STATE_SCHEMA = 'rita-mirror-conflict/1';
export const RECORD_SCHEMA = 'rita-mirror-quarantine/1';
export const SCOPES = ['server-memory', 'desktop-memory', 'context-memory', 'knowledge', 'algorithms'];

const TOKEN = /^[A-Za-z0-9._-]{1,128}$/;
const DECIMAL = /^(0|[1-9][0-9]{0,19})$/;
const DIGEST = /^sha256:[0-9a-f]{64}$/;

export const isToken = (value) => typeof value === 'string' && TOKEN.test(value) && value !== '.' && value !== '..';
export const isDecimal = (value) => typeof value === 'string' && DECIMAL.test(value);
export const isDigest = (value) => typeof value === 'string' && DIGEST.test(value);
export const chainKey = (sourceId, scope) => `${sourceId}\u0000${scope}`;
export const nextSequence = (sequence) => (BigInt(sequence) + 1n).toString();

export const emptyState = () => ({ schema: STATE_SCHEMA, chains: {} });

export function emptyChain({ sourceId, scope, epoch, version }) {
  return { sourceId, scope, epoch, version, applied: null, history: [], conflicts: [], deferred: [] };
}

export function validateEvent(event) {
  if (!event || typeof event !== 'object' || Array.isArray(event)) return ['event'];
  const errors = [];
  if (!isToken(event.sourceId)) errors.push('sourceId');
  if (!SCOPES.includes(event.scope)) errors.push('scope');
  if (!isToken(event.epoch)) errors.push('epoch');
  if (!isToken(event.version)) errors.push('version');
  if (!isToken(event.revisionId)) errors.push('revisionId');
  if (!isDecimal(event.sequence)) errors.push('sequence');
  if (!isDigest(event.manifestHash)) errors.push('manifestHash');
  if (event.payloadHash !== undefined && !isDigest(event.payloadHash)) errors.push('payloadHash');
  return errors;
}

const samePayload = (a, b) => (!a.payloadHash && !b.payloadHash) ||
  Boolean(a.payloadHash && b.payloadHash && a.payloadHash === b.payloadHash);

function quarantine(code, reason, extra = {}) {
  return { action: 'quarantine', code, reason, ...extra };
}

function blocked(open) {
  return {
    action: 'blocked',
    code: 'blocked-by-quarantine',
    open: open.map((conflict) => conflict.id),
    reason: `Применение остановлено: есть неразрешённый конфликт (${open.map((conflict) => conflict.id).join(', ')}); сначала выберите ревизию явно.`,
  };
}

/** Классификация входящей ревизии относительно сохранённого состояния цепочки. */
export function decide(state, event) {
  const errors = validateEvent(event);
  if (errors.length) throw new Error(`Некорректное событие: ${errors.join(', ')}`);
  const chain = state?.chains?.[chainKey(event.sourceId, event.scope)] ?? null;
  const open = (chain?.conflicts ?? []).filter((conflict) => conflict.status === 'open');

  if (chain && chain.epoch !== event.epoch) {
    return quarantine('unknown-epoch',
      `Неизвестная эпоха источника ${event.epoch}: явная регистрация эпохи не выполнена, применение остановлено.`);
  }

  if (chain?.applied) {
    const applied = chain.applied;
    if (event.sequence === applied.sequence) {
      if (event.manifestHash === applied.manifestHash && samePayload(event, applied)) {
        return { action: 'duplicate', code: 'identical-replay', revisionId: event.revisionId, sequence: event.sequence };
      }
      return quarantine('same-sequence-hash-mismatch',
        `Конфликт: для последовательности ${event.sequence} уже применена ревизия с другим хешем; обе версии сохранены, автоматическая перезапись остановлена.`);
    }
    if (open.length) return blocked(open);
    const sequence = BigInt(event.sequence);
    const current = BigInt(applied.sequence);
    if (sequence < current) {
      const known = chain.history.find((entry) => entry.sequence === event.sequence);
      if (known && known.manifestHash === event.manifestHash && samePayload(event, known)) {
        return { action: 'duplicate', code: 'identical-replay', revisionId: event.revisionId, sequence: event.sequence };
      }
      return quarantine('stale-hash-mismatch',
        `Повтор старой последовательности ${event.sequence} не совпадает по хешу с сохранённой ревизией; применение остановлено.`);
    }
    if (sequence === current + 1n) {
      if (chain.version !== event.version) {
        return quarantine('source-version-mismatch',
          `Версия источника ${event.version} отличается от зафиксированной ${chain.version}; требуется явная регистрация и решение.`);
      }
      return { action: 'apply', code: 'next-revision' };
    }
    return quarantine('sequence-gap',
      `Пропуск в последовательности: ожидалась ${nextSequence(applied.sequence)}, пришла ${event.sequence}; событие сохранено, применение остановлено.`);
  }

  if (open.length) return blocked(open);
  if (event.sequence === '1') return { action: 'apply', code: 'initial-revision' };
  return quarantine('missing-base',
    `Нет согласованной начальной точки: первая ревизия должна иметь последовательность 1; выполните начальную загрузку.`);
}

/** Сравнимы ли две ревизии одной цепочки: источник, область и эпоха обязаны совпадать. */
export function comparable(a, b) {
  for (const field of ['sourceId', 'scope', 'epoch']) {
    if (a?.[field] !== b?.[field]) {
      return { comparable: false, reason: `Разные ${field}: ревизии не сравниваются и не сливаются автоматически.` };
    }
  }
  return { comparable: true };
}

/** Проверка явного выбора ревизии человеком. Без выбора решение не принимается. */
export function resolveDecision({ record, choiceRevisionId, actorId, reason }) {
  if (!record || record.status !== 'open') return { ok: false, code: 'not-open' };
  if (!isToken(actorId)) return { ok: false, code: 'actor-required' };
  if (typeof reason !== 'string' || reason.trim().length < 3 || reason.length > 1000 || /[\u0000-\u001f]/.test(reason)) {
    return { ok: false, code: 'reason-required' };
  }
  const copies = Array.isArray(record.copies) ? record.copies : [];
  const ids = copies.map((copy) => copy?.revisionId);
  if (copies.length !== 2 || new Set(ids).size !== 2 || ids.some((id) => !isToken(id))) {
    return { ok: false, code: 'ambiguous-copies' };
  }
  if (copies.some((copy) => !isDigest(copy.manifestHash) || !isDecimal(copy.sequence) ||
      (copy.payloadHash !== undefined && copy.payloadHash !== null && !isDigest(copy.payloadHash)))) {
    return { ok: false, code: 'invalid-copy' };
  }
  const matches = copies.filter((copy) => copy.revisionId === choiceRevisionId);
  if (matches.length !== 1) return { ok: false, code: 'unknown-choice' };
  const winner = matches[0];
  const loser = copies.find((copy) => copy !== winner);
  if (winner.manifestHash === loser.manifestHash && samePayload(winner, loser)) return { ok: false, code: 'not-a-conflict' };
  return {
    ok: true,
    winner,
    loser,
    actorId,
    reason: reason.trim(),
    nextExpectedSequence: nextSequence(winner.sequence),
    applyIncoming: winner.side === 'incoming',
  };
}
