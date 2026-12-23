/**
 * Рита — outbox межконтекстных ссылок (док 20 §4.5; аудит 26/27, N4 §7.3).
 *
 * Межбазовые записи без распределённой транзакции: сущность и outbox-событие пишутся одной транзакцией
 * исходной БД; событие доставляется в целевую БД с idempotency key; цель создаёт ссылку/ack своей
 * транзакцией; источник отмечает доставку. Повтор не создаёт дубликат. Пока ссылка pending/offline,
 * доказательство остаётся unknown (resolver не считает её подтверждённой).
 *
 *   createOutbox() / enqueue / deliver / pending / acknowledged
 *   deliver(outbox, key, { apply }) — apply(event) выполняет запись в цель (может бросить — тогда pending).
 */
const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));
const nowIso = () => new Date().toISOString();
const same = (a, b) => JSON.stringify(a ?? null) === JSON.stringify(b ?? null);

export const OUTBOX_STATUS = Object.freeze(['pending', 'acknowledged', 'rejected']);

export function createOutbox() {
  return { entries: [] };
}

/** Ставит событие в outbox. idempotencyKey обязателен; повтор того же ключа с другим содержимым — конфликт. */
export function enqueue(outbox, event) {
  const key = event?.idempotencyKey;
  if (!key) throw new Error('Нужен idempotencyKey.');
  const existing = outbox.entries.find((e) => e.idempotencyKey === key);
  if (existing) {
    if (existing.event?.operation === event.operation && same(existing.event?.payload, event.payload ?? null)) return existing;
    throw new Error(`Outbox: ключ «${key}» уже есть с другим содержимым — конфликт.`);
  }
  const entry = { idempotencyKey: key, event: copy(event), status: 'pending', attempts: 0, at: nowIso(), deliveredAt: null, ack: null, error: null };
  outbox.entries.push(entry);
  return entry;
}

/**
 * Доставляет событие в цель. Уже доставленное — идемпотентно (без повтора apply). Ошибка оставляет pending
 * (прерванная доставка повторяема). Успех — acknowledged с ответом цели.
 */
export function deliver(outbox, key, { apply, now = nowIso } = {}) {
  const entry = outbox.entries.find((e) => e.idempotencyKey === key);
  if (!entry) return { status: 'not-found', key };
  if (entry.status === 'acknowledged') return { status: 'acknowledged', entry };
  if (typeof apply !== 'function') throw new Error('Нужен apply(event) для доставки.');
  entry.attempts += 1;
  try { entry.ack = copy(apply(entry.event) ?? null); entry.status = 'acknowledged'; entry.deliveredAt = now(); entry.error = null; }
  catch (err) { entry.status = 'pending'; entry.error = String(err?.message ?? err); return { status: 'pending', reason: entry.error, entry }; }
  return { status: 'acknowledged', entry };
}

/** Недоставленные события — обязательная ссылка pending не считается доказательством. */
export function pending(outbox) {
  return outbox.entries.filter((e) => e.status === 'pending');
}

export function acknowledged(outbox) {
  return outbox.entries.filter((e) => e.status === 'acknowledged');
}

/** Сериализация/восстановление outbox для checkpoint (без функций). */
export function serializeOutbox(outbox) {
  return JSON.stringify({ entries: outbox.entries });
}

export function restoreOutbox(json) {
  const data = typeof json === 'string' ? JSON.parse(json) : json;
  return { entries: copy(data.entries ?? []) };
}
