/**
 * Чистые правила восстановления памяти: неделимый архив (manifest + схема + байты),
 * проверка схемы и прав, план восстановления и безопасный повтор.
 * Хеш подтверждает целостность относительно ожидаемого значения, но не истинность фактов.
 * Архив создаётся из проверенной версионированной копии, а не из живой реплики.
 */
import { createHash } from 'node:crypto';
import {
  digest, isDigest, isTimestamp, isToken, normalizeRevision, normalizeSource, validateManifest,
} from './backup.mjs';

export const ARCHIVE_SCHEMA = 'rita-memory-archive/1';
export const ARCHIVE_MAGIC = 'RITA-MEMORY-ARCHIVE/1\n';
export const ARCHIVE_FOOTER = 'RITA-ARCHIVE-END/1';
export const SCHEMA_SCHEMA = 'rita-memory-schema/1';
export const STATE_SCHEMA = 'rita-restore-state/1';
export const MARKER_SCHEMA = 'rita-restore-marker/1';
export const FORMATS = ['jsonl', 'json', 'text'];
export const FIELD_TYPES = ['string', 'number', 'boolean'];
export const RESERVED_PATHS = ['manifest.json', 'schema.json', '_restore.json'];
export const DIR_MODE = 0o700;
export const FILE_MODE = 0o600;

const TOKEN = /^[A-Za-z0-9._-]{1,128}$/;
const PATH_SEGMENT = /^[A-Za-z0-9._-]{1,128}$/;
const DECIMAL = /^(0|[1-9][0-9]{0,19})$/;
const FIELD_NAME = /^[A-Za-z0-9._-]{1,64}$/;

const fail = (code, reason, extra = {}) => ({ ok: false, code, reason, ...extra });

function exactKeys(value, expected) {
  if (!value || typeof value !== 'object' || Array.isArray(value)) return false;
  const keys = Object.keys(value).sort();
  return keys.length === expected.length && keys.every((key, index) => key === expected.slice().sort()[index]);
}

function subsetKeys(value, allowed) {
  if (!value || typeof value !== 'object' || Array.isArray(value)) return false;
  return Object.keys(value).every((key) => allowed.includes(key));
}

export function isSafeRelativePath(value) {
  if (typeof value !== 'string' || value.length === 0 || value.length > 512) return false;
  if (value.startsWith('/') || value.includes('\\') || value.includes('\u0000')) return false;
  const segments = value.split('/');
  if (segments.length > 8) return false;
  return segments.every((segment) => PATH_SEGMENT.test(segment) && segment !== '.' && segment !== '..');
}

function normalizeField(field) {
  if (!exactKeys(field, ['name', 'type'])) throw new Error('Поле схемы должно содержать только name и type');
  if (!FIELD_NAME.test(String(field.name))) throw new Error(`Недопустимое имя поля: ${field.name}`);
  if (!FIELD_TYPES.includes(field.type)) throw new Error(`Недопустимый тип поля ${field.name}`);
  return { name: field.name, type: field.type };
}

/** Схема памяти: какие объекты куда раскладываются и какие поля обязаны быть в записях. */
export function normalizeSchema(raw) {
  if (!exactKeys(raw, ['schemaVersion', 'objects'])) throw new Error('Схема должна содержать schemaVersion и objects');
  if (raw.schemaVersion !== SCHEMA_SCHEMA) throw new Error('Неизвестная версия схемы памяти');
  if (!Array.isArray(raw.objects) || raw.objects.length === 0) throw new Error('Пустая схема памяти запрещена');
  const objects = raw.objects.map((item) => {
    if (!subsetKeys(item, ['id', 'path', 'format', 'required', 'fields'])) throw new Error('Лишние поля в описании объекта схемы');
    if (!isToken(item.id)) throw new Error('Недопустимый идентификатор объекта схемы');
    if (!isSafeRelativePath(item.path)) throw new Error(`Небезопасный путь объекта ${item.id}`);
    if (RESERVED_PATHS.includes(item.path) || /^(_restore|manifest\.json|schema\.json)(\/|$)/.test(item.path)) {
      throw new Error(`Путь ${item.path} занят служебным файлом`);
    }
    if (!FORMATS.includes(item.format)) throw new Error(`Неизвестный формат объекта ${item.id}`);
    const required = item.required === undefined ? true : item.required;
    if (typeof required !== 'boolean') throw new Error('Признак required должен быть логическим');
    const fields = item.fields === undefined ? [] : item.fields;
    if (!Array.isArray(fields)) throw new Error('Поля схемы должны быть списком');
    if ((item.format === 'jsonl' || item.format === 'json') && fields.length === 0) {
      throw new Error(`Для формата ${item.format} нужны обязательные поля`);
    }
    if (item.format === 'text' && fields.length !== 0) throw new Error('Текстовый объект не описывает поля');
    const normalizedFields = fields.map(normalizeField);
    const names = normalizedFields.map((field) => field.name);
    if (new Set(names).size !== names.length) throw new Error(`Повтор поля в объекте ${item.id}`);
    return { id: item.id, path: item.path, format: item.format, required, fields: normalizedFields };
  }).sort((a, b) => (a.id < b.id ? -1 : a.id > b.id ? 1 : 0));
  const ids = objects.map((item) => item.id);
  if (new Set(ids).size !== ids.length) throw new Error('Повтор объекта в схеме');
  const paths = objects.map((item) => item.path);
  if (new Set(paths).size !== paths.length) throw new Error('Повтор пути в схеме');
  for (const left of paths) {
    for (const right of paths) {
      if (left !== right && right.startsWith(`${left}/`)) throw new Error(`Путь ${left} пересекается с ${right}`);
    }
  }
  return { schemaVersion: SCHEMA_SCHEMA, objects };
}

export function schemaSignature(schema) {
  return digest(Buffer.from(JSON.stringify(normalizeSchema(schema)), 'utf8'));
}

export function checkSchemaAgainstManifest(schema, manifest) {
  const declared = new Map(schema.objects.map((item) => [item.id, item]));
  const present = new Set(manifest.objects.map((item) => item.id));
  for (const object of schema.objects) {
    if (object.required && !present.has(object.id)) {
      return fail('schema-object-missing', `В архиве нет обязательного объекта ${object.id}`, { object: object.id });
    }
  }
  for (const id of present) {
    if (!declared.has(id)) return fail('unmapped-object', `Объект ${id} не описан схемой`, { object: id });
  }
  return { ok: true, code: 'ok' };
}

function checkRecord(object, record, index) {
  if (!record || typeof record !== 'object' || Array.isArray(record)) {
    return fail('schema-mismatch', `Запись ${index} объекта ${object.id} не является объектом`,
      { object: object.id, record: index, field: null });
  }
  for (const field of object.fields) {
    if (!Object.hasOwn(record, field.name)) {
      return fail('schema-mismatch', `Нет поля ${field.name} в записи ${index} объекта ${object.id}`,
        { object: object.id, record: index, field: field.name, expected: field.type, actual: 'missing' });
    }
    const value = record[field.name];
    const actual = value === null ? 'null' : typeof value;
    if (actual !== field.type || (field.type === 'number' && !Number.isFinite(value))) {
      return fail('schema-mismatch', `Тип поля ${field.name} в записи ${index} объекта ${object.id} не ${field.type}`,
        { object: object.id, record: index, field: field.name, expected: field.type, actual });
    }
  }
  return { ok: true, code: 'ok', records: 1 };
}

/** Проверка данных по схеме: значения не попадают в сообщения, только имена полей и типы. */
export function checkPayloadSchema(schema, payloads) {
  let records = 0;
  for (const object of schema.objects) {
    if (!Object.hasOwn(payloads, object.id)) {
      if (object.required) return fail('schema-object-missing', `Нет байтов обязательного объекта ${object.id}`, { object: object.id });
      continue;
    }
    const bytes = payloads[object.id];
    if (!Buffer.isBuffer(bytes) && !(bytes instanceof Uint8Array)) {
      return fail('schema-mismatch', `Объект ${object.id} без байтов`, { object: object.id });
    }
    const text = Buffer.from(bytes).toString('utf8');
    if (object.format === 'text') { records++; continue; }
    if (object.format === 'jsonl') {
      const lines = text.split('\n').filter((line) => line.trim().length > 0);
      for (const [index, line] of lines.entries()) {
        let record;
        try {
          record = JSON.parse(line);
        } catch {
          return fail('schema-parse', `Запись ${index} объекта ${object.id} не разбирается как JSON`,
            { object: object.id, record: index });
        }
        const check = checkRecord(object, record, index);
        if (!check.ok) return check;
        records++;
      }
      continue;
    }
    let parsed;
    try {
      parsed = JSON.parse(text);
    } catch {
      return fail('schema-parse', `Объект ${object.id} не разбирается как JSON`, { object: object.id });
    }
    const list = Array.isArray(parsed) ? parsed : [parsed];
    for (const [index, record] of list.entries()) {
      const check = checkRecord(object, record, index);
      if (!check.ok) return check;
      records++;
    }
  }
  return { ok: true, code: 'ok', records };
}

/** Неделимый архив: шапка с длиной описания, описание (manifest + схема), байты объектов, служебный хвост. */
export function encodeArchive({ manifest, schema, payloads }) {
  const check = validateManifest(manifest, payloads);
  if (!check.ok) throw new Error(`Manifest и байты не сходятся: ${check.code}`);
  const normalized = normalizeSchema(schema);
  const mapped = checkSchemaAgainstManifest(normalized, manifest);
  if (!mapped.ok) throw new Error(mapped.reason);
  const payloadCheck = checkPayloadSchema(normalized, payloads);
  if (!payloadCheck.ok) throw new Error(payloadCheck.reason);
  const descriptor = Buffer.from(`${JSON.stringify({ schemaVersion: ARCHIVE_SCHEMA, manifest, schema: normalized }, null, 2)}\n`, 'utf8');
  const parts = [Buffer.from(ARCHIVE_MAGIC, 'utf8'), Buffer.from(`${descriptor.length}\n`, 'utf8'), descriptor];
  for (const object of manifest.objects) parts.push(Buffer.from(payloads[object.id]));
  const body = Buffer.concat(parts);
  const footer = Buffer.from(`${ARCHIVE_FOOTER} ${body.length} ${digest(body)}\n`, 'utf8');
  return Buffer.concat([body, footer]);
}

/** Структурное чтение архива без файлового ввода-вывода; усечение и подмена обнаруживаются. */
export function decodeArchive(input) {
  const bytes = Buffer.isBuffer(input) ? input : Buffer.from(input ?? '');
  if (bytes.length === 0) return fail('archive-truncated', 'Архив пуст');
  if (bytes.length < ARCHIVE_MAGIC.length + 2) return fail('archive-truncated', 'Архив оборван до шапки');
  if (!bytes.subarray(0, ARCHIVE_MAGIC.length).equals(Buffer.from(ARCHIVE_MAGIC, 'utf8'))) {
    return fail('archive-magic', 'Неизвестный формат архива памяти');
  }
  if (bytes[bytes.length - 1] !== 0x0a) return fail('archive-truncated', 'Нет завершающей строки: архив оборван');
  const end = bytes.length - 1;
  const hashStart = end - 71;
  if (hashStart < ARCHIVE_MAGIC.length) return fail('archive-truncated', 'Служебная строка конца архива не найдена');
  const footerHash = bytes.subarray(hashStart, end).toString('utf8');
  if (!isDigest(footerHash)) return fail('archive-truncated', 'Служебная строка конца архива повреждена');
  if (bytes[hashStart - 1] !== 0x20) return fail('archive-truncated', 'Служебная строка конца архива повреждена');
  let digitStart = hashStart - 1;
  while (digitStart > 0 && bytes[digitStart - 1] >= 0x30 && bytes[digitStart - 1] <= 0x39) digitStart--;
  if (digitStart === hashStart - 1) return fail('archive-truncated', 'В служебной строке нет длины тела');
  const bodyLengthText = bytes.subarray(digitStart, hashStart - 1).toString('utf8');
  if (!DECIMAL.test(bodyLengthText)) return fail('archive-truncated', 'Недопустимая длина тела архива');
  const bodyLength = Number(bodyLengthText);
  if (!Number.isSafeInteger(bodyLength) || bodyLength < 0) return fail('archive-truncated', 'Недопустимая длина тела архива');
  if (bytes[digitStart - 1] !== 0x20) return fail('archive-truncated', 'Служебная строка конца архива повреждена');
  const footerStart = digitStart - 1 - ARCHIVE_FOOTER.length;
  if (footerStart < ARCHIVE_MAGIC.length) return fail('archive-truncated', 'Служебная строка конца архива не найдена');
  if (bytes.subarray(footerStart, digitStart - 1).toString('utf8') !== ARCHIVE_FOOTER) {
    return fail('archive-truncated', 'Служебная строка конца архива не найдена');
  }
  const body = bytes.subarray(0, footerStart);
  if (body.length < bodyLength) {
    return fail('archive-truncated', `Архив оборван: ${body.length} из ${bodyLength} байт`, { expectedLength: bodyLength, actualLength: body.length });
  }
  if (body.length > bodyLength) return fail('archive-length-mismatch', 'Длина тела архива больше заявленной');
  if (digest(body) !== footerHash) return fail('archive-hash-mismatch', 'Хеш тела архива не совпадает со служебной строкой');

  const lengthBreak = body.indexOf(0x0a, ARCHIVE_MAGIC.length);
  if (lengthBreak < 0) return fail('archive-truncated', 'Нет длины описания архива');
  const descriptorLength = body.subarray(ARCHIVE_MAGIC.length, lengthBreak).toString('utf8');
  if (!DECIMAL.test(descriptorLength) || Number(descriptorLength) <= 0) {
    return fail('archive-layout-invalid', 'Недопустимая длина описания архива');
  }
  const descriptorStart = lengthBreak + 1;
  const descriptorEnd = descriptorStart + Number(descriptorLength);
  if (descriptorEnd > body.length) return fail('archive-truncated', 'Описание архива оборвано');
  let descriptor;
  try {
    descriptor = JSON.parse(body.subarray(descriptorStart, descriptorEnd).toString('utf8'));
  } catch {
    return fail('archive-descriptor-corrupt', 'Описание архива не разбирается как JSON');
  }
  if (!exactKeys(descriptor, ['schemaVersion', 'manifest', 'schema']) || descriptor.schemaVersion !== ARCHIVE_SCHEMA) {
    return fail('archive-descriptor-invalid', 'Описание архива не по договору');
  }
  const manifest = descriptor.manifest;
  if (!manifest || !Array.isArray(manifest.objects)) return fail('archive-descriptor-invalid', 'В архиве нет manifest');
  let total = 0;
  for (const object of manifest.objects) {
    if (!DECIMAL.test(String(object?.size)) || !Number.isSafeInteger(Number(object.size))) {
      return fail('archive-descriptor-invalid', 'Недопустимый размер объекта в manifest');
    }
    total += Number(object.size);
  }
  if (descriptorEnd + total !== body.length) {
    return fail('archive-layout-invalid', 'Сумма размеров объектов не совпадает с телом архива');
  }
  const payloads = {};
  let offset = descriptorEnd;
  for (const object of manifest.objects) {
    const size = Number(object.size);
    payloads[object.id] = body.subarray(offset, offset + size);
    offset += size;
  }
  const manifestCheck = validateManifest(manifest, payloads);
  if (!manifestCheck.ok) return fail(manifestCheck.code, manifestCheck.reason);
  let schema;
  try {
    schema = normalizeSchema(descriptor.schema);
  } catch (error) {
    return fail('schema-invalid', error.message);
  }
  const mapped = checkSchemaAgainstManifest(schema, manifest);
  if (!mapped.ok) return fail(mapped.code, mapped.reason, { object: mapped.object ?? null });
  const payloadCheck = checkPayloadSchema(schema, payloads);
  if (!payloadCheck.ok) return fail(payloadCheck.code, payloadCheck.reason, { problems: [payloadCheck] });
  const manifestBytes = Buffer.from(JSON.stringify(manifest), 'utf8');
  return {
    ok: true,
    code: 'ok',
    archiveHash: digest(bytes),
    bodyHash: footerHash,
    size: bytes.length,
    manifest,
    manifestBytes,
    manifestHash: digest(manifestBytes),
    schema,
    schemaSignature: schemaSignature(schema),
    payloads,
    objectCount: manifest.objects.length,
    payloadBytes: total,
    records: payloadCheck.records,
  };
}

export function makeRestoreId({ archiveHash, manifestHash, target }) {
  if (!isDigest(archiveHash) || !isDigest(manifestHash) || typeof target !== 'string' || target.length === 0) {
    throw new Error('Для идентификатора восстановления нужны хеши архива и manifest и путь цели');
  }
  return `r-${createHash('sha256').update(`${archiveHash}\u0000${manifestHash}\u0000${target}`).digest('hex').slice(0, 32)}`;
}

function normalizeTargetState(state = {}) {
  const exists = state.exists === true;
  const entries = Array.isArray(state.entries) ? state.entries : [];
  return {
    exists,
    isDirectory: state.isDirectory === true,
    isSymlink: state.isSymlink === true,
    entries,
    marker: state.marker ?? null,
    markerCorrupt: state.markerCorrupt === true,
    verified: state.verified === true,
  };
}

/** Правила прав: владелец и биты режима проверяются до переключения. */
export function judgePermissions({ platform, expectedUid, target, parent } = {}) {
  if (platform !== 'darwin' && platform !== 'linux' && platform !== 'freebsd' && platform !== 'openbsd') {
    return { ok: true, checked: false, code: 'permissions-unknown', reason: 'Права файлов не проверяются на этой платформе', problems: [] };
  }
  const problems = [];
  const info = target ?? {};
  if (info.exists === true) {
    if (info.isSymlink === true) problems.push({ code: 'target-symlink', reason: 'Цель — символическая ссылка' });
    else if (info.isDirectory !== true) problems.push({ code: 'target-not-directory', reason: 'Цель не каталог' });
    else {
      if ((Number(info.mode) & 0o002) !== 0) problems.push({ code: 'world-writable-target', reason: 'Цель доступна на запись всем' });
      if ((Number(info.mode) & 0o200) === 0) problems.push({ code: 'target-not-writable', reason: 'Нет права владельца на запись в цель' });
      if (expectedUid !== null && expectedUid !== undefined && info.uid !== expectedUid) {
        problems.push({ code: 'target-owner-mismatch', reason: 'Цель принадлежит другому пользователю' });
      }
    }
  }
  if (parent && parent.exists === true && (Number(parent.mode) & 0o200) === 0) {
    problems.push({ code: 'parent-not-writable', reason: 'Нет права владельца на запись в родительский каталог' });
  }
  const ownerChecked = expectedUid !== null && expectedUid !== undefined && info.exists === true;
  return {
    ok: problems.length === 0,
    checked: true,
    ownerChecked,
    code: problems[0]?.code ?? 'ok',
    reason: problems[0]?.reason ?? 'Права цели позволяют восстановление',
    problems,
  };
}

/** План восстановления: dry-run без записи. Коды отказа — первый не прошедший шаг. */
export function buildPlan({
  archive, target, targetState, permissions, relations = {}, replace = false,
} = {}) {
  if (!archive?.ok) throw new Error('План строится только для проверенного архива');
  const state = normalizeTargetState(targetState);
  const restoreId = makeRestoreId({ archiveHash: archive.archiveHash, manifestHash: archive.manifestHash, target });
  const checks = [
    { name: 'archive', ok: true, code: 'ok', reason: 'Архив цел и разбирается по договору', size: archive.size, archiveHash: archive.archiveHash },
    {
      name: 'hash', ok: true, code: 'ok', reason: 'Байты объектов и manifest совпадают',
      manifestHash: archive.manifestHash, rootHash: archive.manifest.hash, objects: archive.objectCount,
    },
    {
      name: 'schema', ok: true, code: 'ok', reason: 'Схема памяти и записи соответствуют',
      objects: archive.schema.objects.length, records: archive.records,
    },
  ];

  const relationFailures = [
    ['targetIsArchive', 'target-is-archive', 'Цель совпадает с файлом архива'],
    ['archiveInsideTarget', 'archive-inside-target', 'Архив лежит внутри цели: замена уничтожила бы источник'],
    ['targetInsideWorkspace', 'target-inside-workspace', 'Цель внутри рабочей области журнала восстановления'],
  ];
  let targetCheck = { name: 'target', ok: true, code: 'ok', exists: state.exists, entries: state.entries.length };
  let repeated = false;
  for (const [key, code, reason] of relationFailures) {
    if (relations[key] === true) { targetCheck = { ...targetCheck, ok: false, code, reason }; break; }
  }
  if (targetCheck.ok && state.isSymlink) {
    targetCheck = { ...targetCheck, ok: false, code: 'target-symlink', reason: 'Цель — символическая ссылка' };
  }
  if (targetCheck.ok && state.exists && !state.isDirectory) {
    targetCheck = { ...targetCheck, ok: false, code: 'target-not-directory', reason: 'Цель существует, но это не каталог' };
  }
  if (targetCheck.ok && state.marker && state.marker.restoreId === restoreId) {
    if (state.verified === true) {
      targetCheck = { ...targetCheck, code: 'already-restored', reason: 'Цель уже содержит этот архив без изменений' };
      repeated = true;
    } else if (replace === true) {
      targetCheck = { ...targetCheck, code: 'target-modified', reason: 'Цель изменена после восстановления; заменяется с сохранением прежней' };
    } else {
      targetCheck = { ...targetCheck, ok: false, code: 'target-modified', reason: 'Цель изменена после восстановления: нужен явный повтор с заменой' };
    }
  }
  if (targetCheck.ok && !repeated && state.exists && state.entries.length > 0 && replace !== true) {
    targetCheck = {
      ...targetCheck, ok: false, code: 'target-not-empty',
      reason: 'Цель непуста; прежнее содержимое сохраняется отдельно только при явной замене',
      replaceRequired: true,
    };
  }
  checks.push(targetCheck);
  checks.push({
    name: 'permissions',
    ok: permissions?.ok !== false,
    checked: permissions?.checked === true,
    ownerChecked: permissions?.ownerChecked === true,
    code: permissions?.code ?? 'ok',
    reason: permissions?.reason ?? null,
    problems: permissions?.problems ?? [],
  });

  const warnings = [];
  if (permissions?.checked === false) warnings.push('permissions-unverified');
  if (!repeated && state.exists && state.entries.length > 0) warnings.push('previous-will-be-kept');

  const failed = checks.find((check) => check.ok === false);
  const code = failed ? failed.code : (repeated ? 'already-restored' : 'ok');
  const staging = `${target}.restore-${restoreId.slice(2, 10)}`;
  const actions = [];
  if (repeated) {
    actions.push({ step: 'verify', target, reason: 'Повторная проверка цели без записи' });
  } else {
    actions.push({ step: 'stage', dir: staging, objects: archive.objectCount, bytes: archive.payloadBytes });
    if (state.exists && state.entries.length > 0) {
      actions.push({ step: 'keep-previous', from: target, to: `${target}.replaced-<время>` });
    }
    actions.push({ step: 'switch', from: staging, to: target });
    actions.push({ step: 'verify', target });
  }

  return {
    ok: checks.every((check) => check.ok === true),
    code,
    reason: failed?.reason ?? (repeated ? 'Цель уже соответствует архиву' : 'Проверки пройдены до переключения'),
    restoreId,
    archiveHash: archive.archiveHash,
    manifestHash: archive.manifestHash,
    manifestRootHash: archive.manifest.hash,
    source: archive.manifest.source,
    revision: archive.manifest.revision,
    target,
    objects: archive.objectCount,
    bytes: archive.payloadBytes,
    repeated,
    replaceRequired: targetCheck.replaceRequired === true,
    previousRequired: !repeated && state.exists && state.entries.length > 0,
    checks,
    warnings,
    actions,
    integrityNote: 'Хеш подтверждает целостность архива, но не достоверность записанных фактов',
  };
}

/** Служебная отметка восстановления: связывает цель с архивом и автором решения. */
export function buildMarker({
  restoreId, archive, target, actorId, reason, restoredAt, previous = null,
}) {
  if (!isToken(restoreId)) throw new Error('Недопустимый идентификатор восстановления');
  if (!isTimestamp(restoredAt)) throw new Error('Время восстановления должно быть UTC с миллисекундами');
  if (typeof actorId !== 'string' || actorId.trim().length === 0) throw new Error('Нужен автор восстановления');
  if (typeof reason !== 'string' || reason.trim().length < 3) throw new Error('Нужна причина восстановления');
  return {
    schemaVersion: MARKER_SCHEMA,
    restoreId,
    archiveHash: archive.archiveHash,
    manifestHash: archive.manifestHash,
    manifestRootHash: archive.manifest.hash,
    source: normalizeSource(archive.manifest.source),
    revision: normalizeRevision(archive.manifest.revision),
    target,
    actorId: actorId.trim(),
    reason: reason.trim(),
    restoredAt,
    previous: typeof previous === 'string' && previous.length > 0 ? previous : null,
  };
}

export function validateMarker(marker) {
  if (!exactKeys(marker, ['schemaVersion', 'restoreId', 'archiveHash', 'manifestHash', 'manifestRootHash',
    'source', 'revision', 'target', 'actorId', 'reason', 'restoredAt', 'previous'])) {
    return fail('marker-invalid', 'Отметка восстановления не по договору');
  }
  if (marker.schemaVersion !== MARKER_SCHEMA) return fail('marker-invalid', 'Неизвестная версия отметки восстановления');
  if (typeof marker.restoreId !== 'string' || !/^r-[0-9a-f]{32}$/.test(marker.restoreId)) return fail('marker-invalid', 'Недопустимый идентификатор восстановления');
  if (!isDigest(marker.archiveHash) || !isDigest(marker.manifestHash) || !isDigest(marker.manifestRootHash)) {
    return fail('marker-invalid', 'Недопустимые хеши в отметке восстановления');
  }
  try {
    normalizeSource(marker.source);
    normalizeRevision(marker.revision);
  } catch (error) {
    return fail('marker-invalid', error.message);
  }
  if (typeof marker.target !== 'string' || marker.target.length === 0) return fail('marker-invalid', 'В отметке нет цели');
  if (typeof marker.actorId !== 'string' || marker.actorId.length === 0) return fail('marker-invalid', 'В отметке нет автора');
  if (typeof marker.reason !== 'string' || marker.reason.length < 3) return fail('marker-invalid', 'В отметке нет причины');
  if (!isTimestamp(marker.restoredAt)) return fail('marker-invalid', 'Недопустимое время восстановления');
  if (marker.previous !== null && (typeof marker.previous !== 'string' || marker.previous.length === 0)) {
    return fail('marker-invalid', 'Недопустимая ссылка на прежнюю цель');
  }
  const expected = makeRestoreId({ archiveHash: marker.archiveHash, manifestHash: marker.manifestHash, target: marker.target });
  if (expected !== marker.restoreId) return fail('marker-mismatch', 'Отметка не совпадает со своими хешами и целью');
  return { ok: true, code: 'ok' };
}
