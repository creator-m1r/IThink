/**
 * Чистые правила многоуровневых резервных копий: manifest по договору `rita-mirror/1`,
 * проверка целостности, политика хранения с уровнями и предохранителями, оценка места.
 * Здесь нет файлового ввода-вывода и нет доверия: хеш подтверждает целостность байтов,
 * но не истинность данных и не авторство. Резервная копия — не живая реплика.
 */
import { createHash } from 'node:crypto';

export const MANIFEST_SCHEMA = 'rita-mirror/1';
export const BACKUP_SCHEMA = 'rita-backup/1';
export const STATE_SCHEMA = 'rita-backup-state/1';
export const SCOPES = ['server-memory', 'desktop-memory', 'context-memory', 'knowledge', 'algorithms'];
export const INDEPENDENCE = ['same-device', 'separate-device', 'unknown'];
export const LEVELS = ['recent', 'daily', 'weekly', 'monthly'];

export const DEFAULT_POLICY = Object.freeze({
  levels: Object.freeze([
    Object.freeze({ name: 'recent', keep: 6 }),
    Object.freeze({ name: 'daily', keep: 7 }),
    Object.freeze({ name: 'weekly', keep: 4 }),
  ]),
  minVerified: 1,
});

const TOKEN = /^[A-Za-z0-9._-]{1,128}$/;
const DECIMAL = /^(0|[1-9][0-9]{0,19})$/;
const SHA256 = /^sha256:[0-9a-f]{64}$/;
const TIMESTAMP = /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z$/;

export const isToken = (value) => typeof value === 'string' && TOKEN.test(value) && value !== '.' && value !== '..';
export const isDecimal = (value) => typeof value === 'string' && DECIMAL.test(value);
export const isDigest = (value) => typeof value === 'string' && SHA256.test(value);
export const isTimestamp = (value) => typeof value === 'string' && TIMESTAMP.test(value) &&
  Number.isFinite(Date.parse(value)) && new Date(value).toISOString() === value;

export const digest = (bytes) => `sha256:${createHash('sha256').update(bytes).digest('hex')}`;

function fail(code, reason) {
  return { ok: false, code, reason };
}

function exactKeys(value, expected) {
  if (!value || typeof value !== 'object' || Array.isArray(value)) return false;
  const keys = Object.keys(value).sort();
  return keys.length === expected.length && keys.every((key, index) => key === expected.slice().sort()[index]);
}

export function normalizeSource(source) {
  if (!exactKeys(source, ['id', 'scope', 'version'])) throw new Error('Источник должен содержать id, scope и version');
  if (!isToken(source.id) || !isToken(source.version)) throw new Error('Недопустимый идентификатор или версия источника');
  if (!SCOPES.includes(source.scope)) throw new Error('Неизвестная область источника');
  return { id: source.id, scope: source.scope, version: source.version };
}

export function normalizeRevision(revision) {
  if (!exactKeys(revision, ['epoch', 'sequence'])) throw new Error('Ревизия должна содержать epoch и sequence');
  if (!isToken(revision.epoch)) throw new Error('Недопустимая эпоха');
  if (!isDecimal(revision.sequence)) throw new Error('Последовательность — десятичная строка без ведущих нулей');
  return { epoch: revision.epoch, sequence: revision.sequence };
}

function normalizeObject(item) {
  if (!item || typeof item !== 'object') throw new Error('Объект копии должен быть описанием');
  const id = item.id;
  if (!isToken(id)) throw new Error('Недопустимый идентификатор объекта');
  const value = item.bytes;
  const bytes = Buffer.isBuffer(value) ? value
    : value instanceof Uint8Array ? Buffer.from(value)
      : typeof value === 'string' ? Buffer.from(value, 'utf8')
        : null;
  if (!bytes) throw new Error(`Нет байтов объекта ${id}`);
  return { id, bytes };
}

/** Manifest по договору: объекты сортируются по ASCII id, запрещены повторы и пустой состав. */
export function buildManifest({ source, revision, timestamp, objects, status = 'complete' }) {
  const normalizedSource = normalizeSource(source);
  const normalizedRevision = normalizeRevision(revision);
  if (!isTimestamp(timestamp)) throw new Error('Время manifest должно быть UTC с миллисекундами');
  if (!['complete', 'partial', 'failed'].includes(status)) throw new Error('Неизвестный статус копии');
  if (!Array.isArray(objects) || objects.length === 0) throw new Error('Пустой состав копии запрещён');
  const entries = objects.map(normalizeObject).sort((a, b) => (a.id < b.id ? -1 : a.id > b.id ? 1 : 0));
  for (let i = 1; i < entries.length; i++) {
    if (entries[i].id === entries[i - 1].id) throw new Error(`Повтор объекта ${entries[i].id}`);
  }
  const manifestObjects = entries.map(({ id, bytes }) => ({ id, size: String(bytes.length), hash: digest(bytes) }));
  const lines = manifestObjects.map((object) => `${object.id} ${object.size} ${object.hash}\n`).join('');
  return {
    schemaVersion: MANIFEST_SCHEMA,
    source: normalizedSource,
    revision: normalizedRevision,
    timestamp,
    hash: digest(Buffer.from(lines, 'utf8')),
    objects: manifestObjects,
    status,
  };
}

export function rootHash(objects) {
  return digest(Buffer.from(objects.map((object) => `${object.id} ${object.size} ${object.hash}\n`).join(''), 'utf8'));
}

/** Структурная проверка manifest и сверка точных байтов объектов. */
export function validateManifest(manifest, payloads = {}) {
  if (!exactKeys(manifest, ['schemaVersion', 'source', 'revision', 'timestamp', 'hash', 'objects', 'status'])) {
    return fail('invalid-manifest', 'Состав полей manifest не по договору');
  }
  if (manifest.schemaVersion !== MANIFEST_SCHEMA) return fail('invalid-manifest', 'Неизвестная версия manifest');
  try {
    normalizeSource(manifest.source);
    normalizeRevision(manifest.revision);
  } catch (error) {
    return fail('invalid-manifest', error.message);
  }
  if (!isTimestamp(manifest.timestamp)) return fail('invalid-manifest', 'Недопустимое время manifest');
  if (!isDigest(manifest.hash)) return fail('invalid-manifest', 'Недопустимый корневой хеш');
  if (!['complete', 'partial', 'failed'].includes(manifest.status)) return fail('invalid-manifest', 'Неизвестный статус');
  if (!Array.isArray(manifest.objects) || manifest.objects.length === 0) return fail('invalid-manifest', 'Пустой состав');
  if (!payloads || typeof payloads !== 'object') return fail('payload-missing', 'Нет содержимого для сверки');
  let previous = null;
  for (const object of manifest.objects) {
    if (!exactKeys(object, ['id', 'size', 'hash'])) return fail('invalid-manifest', 'Состав полей объекта не по договору');
    if (!isToken(object.id) || !isDecimal(object.size) || !isDigest(object.hash)) {
      return fail('invalid-manifest', 'Недопустимое описание объекта');
    }
    if (previous !== null && !(previous < object.id)) return fail('invalid-manifest', 'Объекты не упорядочены или повторяются');
    previous = object.id;
    if (!Object.hasOwn(payloads, object.id)) return fail('payload-missing', `Нет объекта ${object.id}`);
    const bytes = payloads[object.id];
    if (!Buffer.isBuffer(bytes) && !(bytes instanceof Uint8Array)) return fail('payload-missing', `Объект ${object.id} без байтов`);
    if (String(bytes.length) !== object.size) return fail('payload-size-mismatch', `Размер ${object.id} не совпадает`);
    if (digest(Buffer.from(bytes)) !== object.hash) return fail('payload-hash-mismatch', `Хеш ${object.id} не совпадает`);
  }
  if (rootHash(manifest.objects) !== manifest.hash) return fail('manifest-hash-mismatch', 'Корневой хеш не совпадает');
  return { ok: true, code: 'ok', reason: 'Manifest и содержимое совпадают' };
}

/** Проверка готовности копии к восстановлению: только complete с совпавшими байтами. */
export function verifyCopy({ manifest, payloads }) {
  const check = validateManifest(manifest, payloads);
  if (!check.ok) return check;
  if (manifest.status !== 'complete') return fail('incomplete', 'Копия неполная и не годится для восстановления');
  return { ok: true, code: 'ok', reason: 'Копия цела и полна' };
}

/** Уровень независимости без фактической проверки — только unknown. */
export function normalizeIndependence({ independence = 'unknown', checkedAt = null, basis = null } = {}) {
  if (!INDEPENDENCE.includes(independence)) throw new Error('Неизвестный уровень независимости');
  if (independence === 'unknown') return { independence: 'unknown', checkedAt: null, basis: null };
  if (!isTimestamp(checkedAt)) throw new Error('Для проверенной независимости нужна дата проверки');
  if (typeof basis !== 'string' || basis.trim().length < 3 || basis.length > 500) {
    throw new Error('Для проверенной независимости нужно основание (не секрет и не путь пользователя)');
  }
  return { independence, checkedAt, basis: basis.trim() };
}

export function describeIndependence(independence) {
  if (independence === 'separate-device') return 'Отдельный физический носитель (заявлено и проверено)';
  if (independence === 'same-device') return 'Тот же носитель — не защита от отказа диска';
  return 'Неизвестно: независимость носителя не проверена';
}

export function normalizePolicy(policy) {
  const source = policy ?? DEFAULT_POLICY;
  const levels = Array.isArray(source.levels) && source.levels.length ? source.levels : DEFAULT_POLICY.levels;
  const normalized = levels.map((level) => {
    const name = String(level?.name ?? '');
    if (!LEVELS.includes(name)) throw new Error(`Неизвестный уровень хранения: ${name}`);
    const keep = Number(level?.keep);
    if (!Number.isInteger(keep) || keep < 0 || keep > 100000) throw new Error('Недопустимое число копий уровня');
    return { name, keep };
  });
  const minVerified = source.minVerified === undefined ? 1 : Number(source.minVerified);
  if (!Number.isInteger(minVerified) || minVerified < 1) throw new Error('minVerified не меньше единицы');
  return { levels: normalized, minVerified };
}

const newestFirst = (a, b) => (a.createdAt < b.createdAt ? 1 : a.createdAt > b.createdAt ? -1 : (a.id < b.id ? 1 : a.id > b.id ? -1 : 0));
const dayKey = (iso) => iso.slice(0, 10);
const monthKey = (iso) => iso.slice(0, 7);
function weekKey(iso) {
  const date = new Date(`${iso.slice(0, 10)}T00:00:00.000Z`);
  const target = new Date(date.valueOf());
  target.setUTCDate(target.getUTCDate() - ((date.getUTCDay() + 6) % 7) + 3);
  const firstThursday = target.valueOf();
  target.setUTCMonth(0, 1);
  if (target.getUTCDay() !== 4) target.setUTCMonth(0, 1 + ((4 - target.getUTCDay()) + 7) % 7);
  const week = 1 + Math.ceil((firstThursday - target.valueOf()) / 604800000);
  return `${date.getUTCFullYear()}-W${String(week).padStart(2, '0')}`;
}

/**
 * План хранения: уровни recent/daily/weekly/monthly, закреплённые копии,
 * последняя проверенная копия и minVerified. Непроверенные копии не удаляются
 * автоматически, единственная хорошая копия защищена.
 */
export function planRetention(records, rawPolicy) {
  const policy = normalizePolicy(rawPolicy);
  if (!Array.isArray(records)) throw new Error('Записи копий должны быть списком');
  const sorted = [...records].sort(newestFirst);
  const keep = new Map();
  const keepItem = (id, reason) => { if (!keep.has(id)) keep.set(id, reason); };

  for (const level of policy.levels) {
    if (level.keep === 0) continue;
    if (level.name === 'recent') {
      for (const record of sorted.slice(0, level.keep)) keepItem(record.id, 'level:recent');
      continue;
    }
    const keyOf = level.name === 'daily' ? dayKey : level.name === 'weekly' ? weekKey : monthKey;
    const buckets = new Map();
    for (const record of sorted) {
      const key = keyOf(record.createdAt);
      if (!buckets.has(key)) buckets.set(key, record);
    }
    for (const record of [...buckets.values()].slice(0, level.keep)) keepItem(record.id, `level:${level.name}`);
  }

  const verified = sorted.filter((record) => record.verified === true);
  for (const record of sorted.filter((item) => item.pinned === true)) keepItem(record.id, 'pinned');
  if (verified.length > 0) keepItem(verified[0].id, 'newest-verified');

  let keptVerified = verified.filter((record) => keep.has(record.id)).length;
  for (const record of verified) {
    if (keptVerified >= policy.minVerified) break;
    if (!keep.has(record.id)) { keepItem(record.id, 'min-verified'); keptVerified++; }
  }

  const removable = verified.filter((record) => !keep.has(record.id) && record.pinned !== true);
  const remove = removable.map((record) => ({ id: record.id, reason: 'beyond-retention' }));
  return {
    remove,
    keep: sorted.map((record) => ({ id: record.id, reason: keep.get(record.id) ?? (record.verified ? 'retained' : 'unverified-kept') })),
    newestVerified: verified.length ? verified[0].id : null,
    verifiedCount: verified.length,
    policy,
  };
}

/** Полная оценка требуемого места: байты объектов плюс запас на manifest и каталоги. */
export function estimateBackupBytes(objects) {
  if (!Array.isArray(objects)) throw new Error('Объекты копии должны быть списком');
  const payload = objects.reduce((total, item) => total + (Buffer.isBuffer(item?.bytes) ? item.bytes.length
    : item?.bytes instanceof Uint8Array ? item.bytes.byteLength
      : typeof item?.bytes === 'string' ? Buffer.byteLength(item.bytes) : 0), 0);
  const count = objects.length;
  return payload + count * 256 + 4096;
}

export function checkSpace({ required, available }) {
  if (!Number.isFinite(required) || required < 0) throw new Error('Недопустимая оценка требуемого места');
  if (available === null || available === undefined) return { ok: true, checked: false, required, available: null };
  if (!Number.isFinite(available) || available < 0) throw new Error('Недопустимая оценка свободного места');
  if (available < required) {
    return { ok: false, checked: true, code: 'insufficient-space', required, available, missing: required - available };
  }
  return { ok: true, checked: true, required, available };
}
