/**
 * Чистые правила зеркала артефактов алгоритмов.
 *
 * Зеркало получает байты только из доверенного репозитория и только для артефактов,
 * уже описанных manifest `rita-algorithms/1`. Пути пользователя, каталоги данных,
 * произвольный исполняемый код из строк базы и неявная активация запрещены.
 * Копия кладётся через механизм доставки этапа 11 (версионированное хранилище копий);
 * хеш подтверждает целостность относительно ожидаемого значения, но не авторство,
 * не истинность и не заменяет независимую резервную копию.
 */
import path from 'node:path';
import { digest, isSafePath, isTimestamp, validateManifest as validateAlgorithmManifest } from './algorithms.mjs';

export const MIRROR_SCHEMA = 'rita-artifact-mirror/1';
export const ACTIVATION_SCHEMA = 'rita-artifact-activation/1';
export const META_OBJECT_ID = 'meta.algorithms-manifest';
export const RESERVED_OBJECT_IDS = Object.freeze([META_OBJECT_ID]);
export const SOURCE_SCOPE = 'algorithms';
export const TRUSTED_ORIGINS = Object.freeze(['repository']);
export const UNTRUSTED_ORIGIN_CODES = Object.freeze({
  database: 'untrusted-origin-database',
  user: 'untrusted-origin-user',
  remote: 'untrusted-origin-remote',
  manifest: 'untrusted-origin-manifest',
});

const CODE_EXTENSION = /\.(php|mjs|cjs|js|jsx|ts)$/i;
const DATA_PATH = /(^|\/)(data|temp_data|kb|kb-code|docs)\//;
const DATA_EXTENSION = /\.(sql|sqlite|sqlite3|db|json|jsonl|csv|txt|png|jpg|pdf)$/i;

const fail = (code, reason, extra = {}) => ({ ok: false, code, reason, ...extra });

const insidePath = (root, target) => {
  const base = path.resolve(root);
  const value = path.resolve(target);
  return value === base || value.startsWith(`${base}${path.sep}`);
};

/** Исполняемый исходник, а не данные и не произвольный файл пользователя. */
export function isCodePath(value) {
  if (typeof value !== 'string' || !CODE_EXTENSION.test(value)) return false;
  return !DATA_EXTENSION.test(value) && !DATA_PATH.test(value);
}

/**
 * Источник байтов. Допустим только явно доверенный репозиторий исходников:
 * строки базы, пользовательские файлы и удалённые ответы не считаются кодом.
 */
export function assertTrustedOrigin(origin) {
  if (typeof origin !== 'string' || origin.length === 0) {
    return fail('origin-required', 'Не указано происхождение артефактов');
  }
  if (TRUSTED_ORIGINS.includes(origin)) return { ok: true, code: 'ok', origin };
  return fail(
    UNTRUSTED_ORIGIN_CODES[origin] ?? 'untrusted-origin',
    'Байты алгоритмов берутся только из доверенного репозитория, а не из базы, пользователя или сети',
    { origin },
  );
}

/** Manifest должен быть полным, областью algorithms и без отсутствующих артефактов. */
export function validateArtifactManifest(manifest) {
  const check = validateAlgorithmManifest(manifest);
  if (!check.ok) return { ...check, code: 'manifest-invalid', detail: check.code };
  if (manifest.source.scope !== SOURCE_SCOPE) return fail('manifest-scope-mismatch', 'Область manifest должна быть algorithms');
  if (manifest.status !== 'complete') return fail('manifest-not-complete', 'Зеркалировать можно только полный manifest');
  if (manifest.artifacts.length === 0) return fail('manifest-empty', 'Пустой перечень артефактов запрещён');
  if (manifest.artifacts.some((item) => item.status !== 'present')) {
    return fail('manifest-not-complete', 'В manifest есть отсутствующие артефакты');
  }
  return { ok: true, code: 'ok', artifacts: manifest.artifacts.length };
}

/**
 * Список артефактов для переноса. readSource(путь) читает байты из доверенного
 * репозитория. Любое расхождение с manifest останавливает перенос целиком.
 */
export function planArtifacts({ manifest, readSource, origin = 'repository' } = {}) {
  const trusted = assertTrustedOrigin(origin);
  if (!trusted.ok) return trusted;
  if (typeof readSource !== 'function') throw new Error('Нужна функция чтения доверенных исходников');
  const check = validateArtifactManifest(manifest);
  if (!check.ok) return check;
  const reserved = new Set(RESERVED_OBJECT_IDS);
  const artifacts = [];
  const issues = [];
  const seen = new Set();
  for (const artifact of manifest.artifacts) {
    if (seen.has(artifact.id)) { issues.push({ id: artifact.id, code: 'duplicate-artifact' }); continue; }
    seen.add(artifact.id);
    if (reserved.has(artifact.id)) { issues.push({ id: artifact.id, code: 'reserved-id' }); continue; }
    if (!isSafePath(artifact.path)) { issues.push({ id: artifact.id, code: 'unsafe-path', path: artifact.path }); continue; }
    if (!isCodePath(artifact.path)) { issues.push({ id: artifact.id, code: 'artifact-not-code', path: artifact.path }); continue; }
    const raw = readSource(artifact.path);
    const bytes = Buffer.isBuffer(raw) ? raw : raw instanceof Uint8Array ? Buffer.from(raw) : null;
    if (!bytes) { issues.push({ id: artifact.id, code: 'source-missing', path: artifact.path }); continue; }
    if (String(bytes.length) !== artifact.size) {
      issues.push({ id: artifact.id, code: 'source-size-mismatch', path: artifact.path });
      continue;
    }
    if (digest(bytes) !== artifact.hash) { issues.push({ id: artifact.id, code: 'source-changed', path: artifact.path }); continue; }
    artifacts.push({
      id: artifact.id,
      path: artifact.path,
      language: artifact.language,
      version: artifact.version,
      size: artifact.size,
      hash: artifact.hash,
      bytes,
    });
  }
  if (issues.length > 0) {
    return fail(issues[0].code, 'Доверенные исходники не совпадают с manifest; перенос остановлен', { issues });
  }
  return { ok: true, code: 'ok', artifacts };
}

/** Объекты копии: сам manifest отдельным объектом плюс точные байты каждого артефакта. */
export function buildMirrorObjects({ manifest, artifacts } = {}) {
  const check = validateArtifactManifest(manifest);
  if (!check.ok) return check;
  if (!Array.isArray(artifacts) || artifacts.length !== manifest.artifacts.length) {
    return fail('artifact-set-mismatch', 'Состав артефактов не совпадает с manifest');
  }
  const manifestBytes = Buffer.from(JSON.stringify(manifest), 'utf8');
  const objects = [{ id: META_OBJECT_ID, bytes: manifestBytes }];
  for (const artifact of artifacts) {
    if (!Buffer.isBuffer(artifact.bytes)) return fail('artifact-bytes-missing', `Нет байтов ${artifact.id}`);
    objects.push({ id: artifact.id, bytes: artifact.bytes });
  }
  objects.sort((a, b) => (a.id < b.id ? -1 : a.id > b.id ? 1 : 0));
  return {
    ok: true,
    code: 'ok',
    objects,
    manifestBytes,
    manifestHash: digest(manifestBytes),
    rootHash: manifest.hash,
    metaObjectId: META_OBJECT_ID,
  };
}

/**
 * Семантическая проверка содержимого зеркала: manifest внутри копии, все артефакты,
 * лишние объекты и точные хеши. payloads — отображение id → байты.
 */
export function inspectMirror({ backupManifest, payloads, sourceManifest = null } = {}) {
  if (!backupManifest || !Array.isArray(backupManifest.objects) || backupManifest.objects.length === 0) {
    return fail('mirror-manifest-corrupt', 'В копии нет manifest объектов');
  }
  if (!payloads || typeof payloads !== 'object') return fail('mirror-payload-missing', 'Нет содержимого копии');
  const issues = [];
  const objectIds = new Set(backupManifest.objects.map((item) => item.id));
  const meta = backupManifest.objects.find((item) => item.id === META_OBJECT_ID);
  if (!meta) return fail('meta-missing', 'В зеркале нет manifest алгоритмов');
  const metaBytes = payloads[META_OBJECT_ID];
  if (!Buffer.isBuffer(metaBytes)) return fail('meta-missing', 'В зеркале нет байтов manifest алгоритмов');
  if (String(metaBytes.length) !== meta.size || digest(metaBytes) !== meta.hash) {
    return fail('meta-corrupt', 'Объект manifest алгоритмов повреждён');
  }
  let manifest;
  try {
    manifest = JSON.parse(metaBytes.toString('utf8'));
  } catch {
    return fail('meta-corrupt', 'Manifest алгоритмов не разбирается');
  }
  const check = validateArtifactManifest(manifest);
  if (!check.ok) return fail('meta-invalid', `Manifest внутри зеркала неверен: ${check.detail ?? check.code}`);

  if (sourceManifest !== null) {
    const sourceCheck = validateArtifactManifest(sourceManifest);
    if (!sourceCheck.ok) return fail('source-manifest-invalid', sourceCheck.reason);
    if (manifest.hash !== sourceManifest.hash) {
      issues.push({ code: 'source-changed', expected: manifest.hash, actual: sourceManifest.hash });
    }
  }

  const artifactIds = new Set();
  for (const artifact of manifest.artifacts) {
    artifactIds.add(artifact.id);
    if (!objectIds.has(artifact.id)) {
      issues.push({ id: artifact.id, code: 'artifact-missing', path: artifact.path });
      continue;
    }
    const bytes = payloads[artifact.id];
    if (!Buffer.isBuffer(bytes)) { issues.push({ id: artifact.id, code: 'artifact-missing', path: artifact.path }); continue; }
    if (String(bytes.length) !== artifact.size) {
      issues.push({ id: artifact.id, code: 'artifact-size-mismatch', path: artifact.path });
      continue;
    }
    if (digest(bytes) !== artifact.hash) issues.push({ id: artifact.id, code: 'artifact-hash-mismatch', path: artifact.path });
  }
  for (const object of backupManifest.objects) {
    if (object.id === META_OBJECT_ID) continue;
    if (!artifactIds.has(object.id)) issues.push({ id: object.id, code: 'unexpected-object' });
  }
  return {
    ok: issues.length === 0,
    code: issues.length === 0 ? 'ok' : issues[0].code,
    issues,
    manifest,
    artifactCount: manifest.artifacts.length,
    manifestHash: manifest.hash,
  };
}

/**
 * Размещение зеркала и цели активации. Пользователь не задаёт произвольный путь:
 * оба каталога обязаны лежать внутри настроенного основания, не совпадать с ним,
 * не пересекаться с репозиторием, хранилищем manifest и друг с другом.
 */
export function validatePlacement({ repository, mirrorRoot, destinationRoot, algorithmsStoreDir = null, activationRoot = null } = {}) {
  if (typeof repository !== 'string' || repository.length === 0 ||
    typeof mirrorRoot !== 'string' || mirrorRoot.length === 0 ||
    typeof destinationRoot !== 'string' || destinationRoot.length === 0) {
    return fail('placement-required', 'Нужны репозиторий, зеркало и настроенное основание назначения');
  }
  const repo = path.resolve(repository);
  const mirror = path.resolve(mirrorRoot);
  const destination = path.resolve(destinationRoot);
  const check = resolveDestination({ base: destination, requested: mirror });
  if (!check.ok) return check;
  if (insidePath(repo, mirror) || insidePath(mirror, repo)) {
    return fail('destination-inside-source', 'Зеркало не может лежать внутри репозитория или содержать его');
  }
  if (algorithmsStoreDir !== null) {
    const algorithms = path.resolve(algorithmsStoreDir);
    if (insidePath(algorithms, mirror) || insidePath(mirror, algorithms)) {
      return fail('destination-inside-algorithm-store', 'Зеркало не может пересекаться с хранилищем manifest алгоритмов');
    }
  }
  if (activationRoot !== null) {
    const activation = path.resolve(activationRoot);
    const activationCheck = resolveDestination({ base: destination, requested: activation });
    if (!activationCheck.ok) return activationCheck;
    if (insidePath(mirror, activation) || insidePath(activation, mirror)) {
      return fail('activation-overlaps-mirror', 'Цель активации не может пересекаться с зеркалом');
    }
    if (insidePath(repo, activation) || insidePath(activation, repo)) {
      return fail('activation-inside-source', 'Цель активации не может лежать в репозитории или содержать его');
    }
  }
  return { ok: true, code: 'ok', mirror, destination, activation: activationRoot === null ? null : path.resolve(activationRoot) };
}

/** Путь внутри настроенного основания; выход за основание и равенство основанию запрещены. */
export function resolveDestination({ base, requested } = {}) {
  if (typeof base !== 'string' || base.length === 0) return fail('policy-required', 'Не настроено основание назначения');
  if (typeof requested !== 'string' || requested.length === 0) return fail('destination-required', 'Не указан путь назначения');
  const root = path.resolve(base);
  const target = path.resolve(requested);
  if (target === root) return fail('destination-is-policy-root', 'Путь не может совпадать с основанием назначения');
  if (!insidePath(root, target)) return fail('destination-outside-policy', 'Путь вне настроенного основания назначения');
  return { ok: true, code: 'ok', path: target, base: root };
}

/** Активация только явная: подтверждение, автор и причина обязательны. */
export function normalizeActivation({ confirm = false, actorId = null, reason = null } = {}) {
  if (confirm !== true) return fail('confirmation-required', 'Активация требует явного подтверждения');
  if (typeof actorId !== 'string' || actorId.trim().length === 0) return fail('actor-required', 'Нужен автор решения');
  if (typeof reason !== 'string' || reason.trim().length < 3) return fail('reason-required', 'Нужна причина активации');
  return { ok: true, code: 'ok', actorId: actorId.trim(), reason: reason.trim() };
}

export function activationMarker({
  manifestHash, backupId, tier, actorId, reason, timestamp, artifactCount,
} = {}) {
  if (typeof manifestHash !== 'string' || !/^sha256:[0-9a-f]{64}$/.test(manifestHash)) {
    throw new Error('Недопустимый корневой хеш manifest');
  }
  if (!isTimestamp(timestamp)) throw new Error('Время активации должно быть UTC с миллисекундами');
  return {
    schemaVersion: ACTIVATION_SCHEMA,
    manifestHash,
    backupId,
    tier,
    actorId,
    reason,
    timestamp,
    artifactCount,
    executed: false,
  };
}

export function isActivationMarker(value) {
  return Boolean(value) && typeof value === 'object' && value.schemaVersion === ACTIVATION_SCHEMA &&
    typeof value.manifestHash === 'string' && value.executed === false;
}

/** Информация о размещении и независимости без выдачи за проверенную защиту носителя. */
export function describeMirrorPlacement(placement, independence = 'unknown') {
  const level = ['same-device', 'separate-device', 'unknown'].includes(independence) ? independence : 'unknown';
  return {
    independent: level === 'separate-device',
    independence: level,
    destination: placement?.destination ?? null,
    mirror: placement?.mirror ?? null,
    activation: placement?.activation ?? null,
  };
}

export { insidePath };
