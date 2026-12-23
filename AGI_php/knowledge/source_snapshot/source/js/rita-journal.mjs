/**
 * Рита — журнал исследования: append-only события, checkpoint и хеш-цепочка (док 20 §6.3).
 *
 * Исправление — новое событие, а не перезапись. Хеш-цепочка обнаруживает изменение при наличии
 * доверенного контрольного digest; она подтверждает целостность, а не истинность вычисления.
 * Checkpoint хранит состояние и номер последнего атомарно зафиксированного события; восстановление
 * проигрывает хвост журнала.
 */
import { digestOf } from './rita-context.mjs';

const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));
const nowIso = () => new Date().toISOString();
const same = (a, b) => JSON.stringify(a ?? null) === JSON.stringify(b ?? null);

export const EVENT_TYPES = Object.freeze(['goal.recorded', 'hypothesis.proposed', 'experiment.planned', 'job.leased', 'experiment.completed', 'check.failed', 'claim.updated', 'question.opened', 'budget.changed', 'checkpoint.saved', 'report.ready']);

export function createJournal() {
  return { events: [], checkpoints: [], trustedDigest: null };
}

/**
 * Добавляет событие append-only и связывает его с предыдущим через хеш-цепочку. id — идемпотентный ключ шага:
 * повтор с тем же содержимым возвращает прежнюю запись, с другим — конфликт (не подмена старого).
 */
export function appendEvent(journal, event) {
  if (event.id != null) {
    const existing = journal.events.find((e) => e.id === event.id);
    if (existing) {
      if (existing.type === event.type && same(existing.refs, event.refs ?? null)) return existing;
      throw new Error(`Событие с ключом «${event.id}» уже есть с другим содержимым — конфликт.`);
    }
  }
  const seq = journal.events.length + 1;
  const prevDigest = journal.events[seq - 2]?.digest ?? null;
  const payload = { id: event.id ?? null, seq, type: event.type, actor: event.actor ?? null, refs: copy(event.refs ?? null), reason: event.reason ?? null, cost: copy(event.cost ?? null), at: event.at ?? nowIso() };
  const entry = { ...payload, prevDigest, digest: digestOf({ ...payload, prevDigest }) };
  journal.events.push(entry);
  return entry;
}

/** Целостность хеш-цепочки; пустой журнал не проходит, если ожидается подтверждённый хвост. */
export function verify(journal) {
  for (let i = 0; i < journal.events.length; i++) {
    const e = journal.events[i];
    const expectedPrev = i === 0 ? null : journal.events[i - 1].digest;
    if (e.prevDigest !== expectedPrev) return false;
    const payload = { id: e.id, seq: e.seq, type: e.type, actor: e.actor, refs: e.refs, reason: e.reason, cost: e.cost, at: e.at };
    if (digestOf({ ...payload, prevDigest: e.prevDigest }) !== e.digest) return false;
  }
  if (journal.trustedDigest != null) {
    if (!journal.events.length) return false;
    if (journal.events[journal.events.length - 1].digest !== journal.trustedDigest) return false;
  }
  return true;
}

/**
 * Checkpoint: полное состояние + номер последнего зафиксированного события. Повтор на той же seq с тем же
 * состоянием идемпотентен; с другим — конфликт (нельзя молча подменить сохранённое состояние).
 */
export function checkpoint(journal, state) {
  const seq = journal.events.length;
  const digest = digestOf({ seq, state });
  const existing = journal.checkpoints.find((cp) => cp.seq === seq);
  if (existing) {
    if (existing.digest === digest) return existing;
    throw new Error('Checkpoint на той же seq с другим состоянием — конфликт.');
  }
  const cp = { seq, state: copy(state), digest, at: nowIso() };
  journal.checkpoints.push(cp);
  return cp;
}

/** События после указанного номера (проигрывание хвоста при восстановлении). */
export function replayFrom(journal, seq) {
  return journal.events.filter((e) => e.seq > seq);
}
