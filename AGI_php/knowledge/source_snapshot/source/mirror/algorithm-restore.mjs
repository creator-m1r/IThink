/**
 * Чистые правила восстановления доверенной версии алгоритма.
 *
 * Восстанавливать можно только проверенную версионированную копию алгоритмов (этап 14)
 * с полным manifest `rita-algorithms/1`. Перед раскладкой проверяются совместимость версии,
 * среды исполнения и доступность зависимостей. Байты попадают только в подготовительную
 * (staging) область; активация выполняется существующим доверенным механизмом развёртывания.
 * Если такого механизма нет, результат остаётся `candidate` с явным ручным шагом.
 *
 * Хеш подтверждает целостность относительно ожидаемого значения, но не авторство,
 * не истинность и не успешное развёртывание.
 */
import { createHash } from 'node:crypto';
import { builtinModules } from 'node:module';
import path from 'node:path';
import { MANIFEST_SCHEMA, digest, isDigest, isTimestamp, isToken, validateManifest } from './algorithms.mjs';

export const RESTORE_SCHEMA = 'rita-algorithm-restore/1';
export const STATE_SCHEMA = 'rita-algorithm-restore-state/1';
export const CANDIDATE_FILE = '_restore-candidate.json';
export const MANIFEST_FILE = 'manifest.json';
export const RESTORE_STATUSES = Object.freeze(['candidate', 'activated']);
export const DIR_MODE = 0o700;
export const FILE_MODE = 0o600;

const RESTORE_ID = /^r-[0-9a-f]{32}$/;
const DECIMAL = /^(0|[1-9][0-9]{0,19})$/;
const NUMERIC_VERSION = /^\d+(?:\.\d+){0,3}$/;
const RESERVED_ROOT_FILES = Object.freeze([MANIFEST_FILE, CANDIDATE_FILE]);
const BUILTIN = new Set(builtinModules.flatMap((name) => [name, `node:${name}`]));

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

function insidePath(root, target) {
  const base = path.resolve(root);
  const value = path.resolve(target);
  return value === base || value.startsWith(`${base}${path.sep}`);
}

function asVersion(value) {
  if (typeof value !== 'string' || !NUMERIC_VERSION.test(value)) return null;
  const parts = value.split('.').map((item) => Number(item));
  while (parts.length < 4) parts.push(0);
  return parts;
}

/** Сравнение числовых версий вида 1.2.3 или 2026.10.28. Нечисловые метки не сравниваются. */
export function compareVersions(left, right) {
  const a = asVersion(left);
  const b = asVersion(right);
  if (a === null || b === null) return null;
  for (let index = 0; index < 4; index++) {
    if (a[index] !== b[index]) return a[index] < b[index] ? -1 : 1;
  }
  return 0;
}

function majorOf(value) {
  if (typeof value !== 'string') return null;
  const match = /^v?(\d+)(?:\.|$)/.exec(value.trim());
  return match ? Number(match[1]) : null;
}

/** Допустимая совместимость: диапазон версий выпуска, схема manifest и мажор Node. */
export function normalizeCompatibility(raw = {}) {
  if (!raw || typeof raw !== 'object' || Array.isArray(raw)) throw new Error('Совместимость должна быть объектом');
  if (!subsetKeys(raw, ['manifestSchemas', 'minVersion', 'maxVersion', 'allowedVersions', 'nodeMajor', 'requireComplete'])) {
    throw new Error('Лишние поля в описании совместимости');
  }
  const manifestSchemas = raw.manifestSchemas === undefined ? [MANIFEST_SCHEMA] : raw.manifestSchemas;
  if (!Array.isArray(manifestSchemas) || manifestSchemas.length === 0 ||
    manifestSchemas.some((item) => typeof item !== 'string' || item.length === 0)) {
    throw new Error('manifestSchemas должен быть непустым списком строк');
  }
  const allowedVersions = raw.allowedVersions === undefined ? [] : raw.allowedVersions;
  if (!Array.isArray(allowedVersions) || allowedVersions.some((item) => !isToken(item))) {
    throw new Error('allowedVersions должен быть списком версий');
  }
  for (const key of ['minVersion', 'maxVersion']) {
    if (raw[key] !== undefined && raw[key] !== null && !isToken(raw[key])) {
      throw new Error(`Недопустимое значение ${key}`);
    }
  }
  const nodeMajor = raw.nodeMajor === undefined ? null : raw.nodeMajor;
  if (nodeMajor !== null && (!Number.isInteger(nodeMajor) || nodeMajor <= 0)) {
    throw new Error('nodeMajor должен быть положительным целым');
  }
  const requireComplete = raw.requireComplete === undefined ? true : raw.requireComplete;
  if (typeof requireComplete !== 'boolean') throw new Error('requireComplete должен быть логическим');
  return {
    manifestSchemas: [...manifestSchemas],
    minVersion: raw.minVersion ?? null,
    maxVersion: raw.maxVersion ?? null,
    allowedVersions: [...allowedVersions],
    nodeMajor,
    requireComplete,
  };
}

/**
 * Совместимость manifest с целью восстановления. Проверяются схема manifest, полнота
 * состава, диапазон версий, закреплённый хеш и мажор Node. Несовместимость останавливает
 * восстановление до записи каких-либо байтов.
 */
export function checkCompatibility({
  manifest, compatibility = {}, environment = {}, expectedManifestHash = null,
} = {}) {
  const policy = normalizeCompatibility(compatibility);
  const structural = validateManifest(manifest);
  if (!structural.ok) return fail('manifest-invalid', structural.reason, { detail: structural.code });

  const checks = [];
  const problems = [];

  checks.push({
    name: 'schema',
    ok: policy.manifestSchemas.includes(manifest.schemaVersion),
    code: policy.manifestSchemas.includes(manifest.schemaVersion) ? 'ok' : 'incompatible-schema',
    actual: manifest.schemaVersion,
    expected: policy.manifestSchemas,
  });

  const complete = manifest.status === 'complete' && manifest.artifacts.every((item) => item.status === 'present') &&
    manifest.artifacts.every((item) => item.missingDependencies.length === 0);
  checks.push({
    name: 'complete',
    ok: policy.requireComplete ? complete : true,
    code: policy.requireComplete && !complete ? 'incompatible-manifest' : 'ok',
    status: manifest.status,
    artifacts: manifest.artifacts.length,
    present: manifest.artifacts.filter((item) => item.status === 'present').length,
  });

  let versionCode = 'ok';
  let versionReason = 'Версия выпуска допустима';
  if (policy.allowedVersions.length > 0) {
    if (!policy.allowedVersions.includes(manifest.source.version)) {
      versionCode = 'incompatible-version';
      versionReason = 'Версия выпуска не входит в разрешённый список';
    }
  } else {
    if (policy.minVersion !== null) {
      const compared = compareVersions(manifest.source.version, policy.minVersion);
      if (compared === null || compared < 0) {
        versionCode = 'incompatible-version';
        versionReason = 'Версия выпуска ниже минимально совместимой';
      }
    }
    if (versionCode === 'ok' && policy.maxVersion !== null) {
      const compared = compareVersions(manifest.source.version, policy.maxVersion);
      if (compared === null || compared > 0) {
        versionCode = 'incompatible-version';
        versionReason = 'Версия выпуска выше максимально совместимой';
      }
    }
    if (versionCode === 'ok' && (policy.minVersion !== null || policy.maxVersion !== null) &&
      asVersion(manifest.source.version) === null) {
      versionCode = 'incompatible-version';
      versionReason = 'Версия выпуска не является числовой и не может быть сравнена';
    }
  }
  checks.push({
    name: 'version',
    ok: versionCode === 'ok',
    code: versionCode,
    reason: versionReason,
    version: manifest.source.version,
    minVersion: policy.minVersion,
    maxVersion: policy.maxVersion,
    allowedVersions: policy.allowedVersions,
  });

  let runtimeCheck = { name: 'runtime', ok: true, code: 'runtime-unknown', declared: manifest.runtime?.node ?? null, target: environment.node ?? null };
  if (policy.nodeMajor !== null) {
    const targetMajor = majorOf(environment.node);
    const declaredMajor = manifest.runtime?.node === null || manifest.runtime?.node === undefined
      ? null
      : majorOf(manifest.runtime.node);
    if (targetMajor === null) {
      runtimeCheck = { ...runtimeCheck, ok: false, code: 'runtime-unavailable', reason: 'Мажор Node цели не указан' };
    } else if (targetMajor !== policy.nodeMajor) {
      runtimeCheck = { ...runtimeCheck, ok: false, code: 'incompatible-runtime', reason: 'Мажор Node цели не совпадает с разрешённым' };
    } else if (declaredMajor !== null && declaredMajor !== policy.nodeMajor) {
      runtimeCheck = { ...runtimeCheck, ok: false, code: 'incompatible-runtime', reason: 'Manifest собран на другом мажоре Node' };
    } else {
      runtimeCheck = { ...runtimeCheck, ok: true, code: 'ok', reason: 'Среда исполнения совместима' };
    }
  }
  checks.push(runtimeCheck);

  let pinCheck = { name: 'pin', ok: true, code: 'ok', expected: expectedManifestHash };
  if (expectedManifestHash !== null) {
    if (!isDigest(expectedManifestHash)) {
      pinCheck = { ...pinCheck, ok: false, code: 'manifest-hash-invalid', reason: 'Ожидаемый хеш manifest недопустим' };
    } else if (expectedManifestHash !== manifest.hash) {
      pinCheck = { ...pinCheck, ok: false, code: 'manifest-hash-mismatch', reason: 'Хеш manifest не совпадает с закреплённым значением' };
    }
  }
  checks.push(pinCheck);

  for (const check of checks) {
    if (!check.ok) problems.push({ name: check.name, code: check.code, reason: check.reason ?? null });
  }
  const warnings = [];
  if (runtimeCheck.code === 'runtime-unknown') warnings.push('runtime-unknown');
  return {
    ok: problems.length === 0,
    code: problems[0]?.code ?? 'ok',
    reason: problems[0]?.reason ?? 'Версия совместима с целью',
    version: manifest.source.version,
    checks,
    problems,
    warnings,
  };
}

/**
 * Доступность зависимостей: внутренние артефакты, внешние файлы данных и внешние пакеты.
 * Внешние байты читаются отдельно; их отсутствие или другой хеш останавливают восстановление.
 */
export function checkDependencies({
  manifest, payloads, readExternal = () => null, availablePackages = [], builtinPackages = BUILTIN,
} = {}) {
  if (!Array.isArray(availablePackages)) throw new Error('availablePackages должен быть списком');
  const available = new Set([...builtinPackages, ...availablePackages]);
  const payload = payloads && typeof payloads === 'object' ? payloads : {};
  const known = new Set(manifest.artifacts.map((item) => item.id));
  const issues = [];
  const external = [];

  for (const artifact of manifest.artifacts) {
    if (artifact.status !== 'present') {
      issues.push({ id: artifact.id, code: 'artifact-missing', path: artifact.path });
      continue;
    }
    const bytes = payload[artifact.id];
    if (!Buffer.isBuffer(bytes)) {
      issues.push({ id: artifact.id, code: 'artifact-missing', path: artifact.path });
      continue;
    }
    if (String(bytes.length) !== artifact.size) {
      issues.push({ id: artifact.id, code: 'artifact-size-mismatch', path: artifact.path });
      continue;
    }
    if (digest(bytes) !== artifact.hash) issues.push({ id: artifact.id, code: 'artifact-hash-mismatch', path: artifact.path });
    for (const dependency of artifact.dependencies) {
      if (!known.has(dependency) || !Buffer.isBuffer(payload[dependency])) {
        issues.push({ id: artifact.id, code: 'dependency-unavailable', dependency, path: artifact.path });
      }
    }
    for (const missing of artifact.missingDependencies) {
      issues.push({ id: artifact.id, code: 'dependency-unavailable', specifier: missing.specifier, path: missing.path });
    }
    for (const item of artifact.external) {
      const raw = readExternal(item.path);
      const bytesExternal = Buffer.isBuffer(raw) ? raw : raw instanceof Uint8Array ? Buffer.from(raw) : null;
      if (!bytesExternal) {
        issues.push({ id: artifact.id, code: 'dependency-unavailable', path: item.path });
        continue;
      }
      if (String(bytesExternal.length) !== item.size) {
        issues.push({ id: artifact.id, code: 'dependency-size-mismatch', path: item.path });
        continue;
      }
      if (digest(bytesExternal) !== item.hash) {
        issues.push({ id: artifact.id, code: 'dependency-changed', path: item.path });
        continue;
      }
      external.push({ path: item.path, size: item.size, hash: item.hash });
    }
  }

  const packages = [];
  for (const name of manifest.packages) {
    if (available.has(name)) continue;
    packages.push(name);
    issues.push({ code: 'package-unavailable', package: name });
  }

  return {
    ok: issues.length === 0,
    code: issues[0]?.code ?? 'ok',
    reason: issues.length === 0 ? 'Зависимости доступны' : 'Не все зависимости доступны для восстановления',
    issues,
    external,
    packages,
    checkedPackages: [...manifest.packages],
  };
}

/** Путь staging: только внутри настроенного основания, без пересечения с репозиторием и зеркалом. */
export function validateStagingLocation({ stagingRoot, stagingDir, repository = null, mirrorRoot = null } = {}) {
  if (typeof stagingRoot !== 'string' || stagingRoot.length === 0) return fail('staging-policy-required', 'Не настроено основание подготовительной области');
  if (typeof stagingDir !== 'string' || stagingDir.length === 0) return fail('staging-required', 'Не указана подготовительная область');
  const root = path.resolve(stagingRoot);
  const target = path.resolve(stagingDir);
  if (target === root) return fail('staging-is-policy-root', 'Подготовительная область не может совпадать с основанием');
  if (!insidePath(root, target)) return fail('staging-outside-policy', 'Подготовительная область вне настроенного основания');
  if (typeof repository === 'string' && repository.length > 0 &&
    (insidePath(repository, target) || insidePath(target, repository))) {
    return fail('staging-inside-source', 'Подготовительная область не может лежать в репозитории или содержать его');
  }
  if (typeof mirrorRoot === 'string' && mirrorRoot.length > 0 &&
    (insidePath(mirrorRoot, target) || insidePath(target, mirrorRoot))) {
    return fail('staging-overlaps-mirror', 'Подготовительная область не может пересекаться с зеркалом');
  }
  return { ok: true, code: 'ok', stagingRoot: root, stagingDir: target };
}

export function makeRestoreId({ manifestHash, stagingDir } = {}) {
  if (!isDigest(manifestHash) || typeof stagingDir !== 'string' || stagingDir.length === 0) {
    throw new Error('Для идентификатора восстановления нужны хеш manifest и путь staging');
  }
  return `r-${createHash('sha256').update(`${manifestHash}\u0000${path.resolve(stagingDir)}`).digest('hex').slice(0, 32)}`;
}

/** Ручной шаг: существующего доверенного механизма развёртывания в репозитории нет. */
export function manualActivationStep({ stagingDir, version, targetHint = null } = {}) {
  const where = typeof stagingDir === 'string' && stagingDir.length > 0 ? stagingDir : '<подготовительная область>';
  const target = typeof targetHint === 'string' && targetHint.length > 0 ? targetHint : '<каталог развёртывания>';
  return [
    `Версия ${version ?? '<версия>'} подготовлена в ${where}, но не активирована:`,
    'доверенного программного механизма развёртывания алгоритмов в репозитории нет.',
    `1. Проверьте файлы и manifest в ${where} на изолированной копии.`,
    `2. Разверните ${target} штатной процедурой (docs/production/DEPLOYMENT.md), сохранив прежнюю версию.`,
    '3. Перезапустите worker/php-fpm только после проверки health/ready.',
  ].join('\n');
}

export function buildMarker({
  restoreId, status = 'candidate', backupId, tier, manifest, manifestHash, manifestBytesHash, stagingDir,
  actorId, reason, createdAt, activatedAt = null, mechanism = 'none', executed = false, manualStep,
} = {}) {
  if (typeof restoreId !== 'string' || !RESTORE_ID.test(restoreId)) throw new Error('Недопустимый идентификатор восстановления');
  if (!RESTORE_STATUSES.includes(status)) throw new Error('Недопустимое состояние восстановления');
  if (typeof backupId !== 'string' || backupId.length === 0) throw new Error('Нужен идентификатор копии');
  if (typeof tier !== 'string' || tier.length === 0) throw new Error('Нужен уровень хранения копии');
  if (!isDigest(manifestHash)) throw new Error('Недопустимый хеш manifest');
  if (!isDigest(manifestBytesHash)) throw new Error('Недопустимый хеш точных байтов manifest');
  if (!isTimestamp(createdAt)) throw new Error('Время восстановления должно быть UTC с миллисекундами');
  if (activatedAt !== null && !isTimestamp(activatedAt)) throw new Error('Время активации должно быть UTC с миллисекундами');
  if (typeof actorId !== 'string' || actorId.trim().length === 0) throw new Error('Нужен автор восстановления');
  if (typeof reason !== 'string' || reason.trim().length < 3) throw new Error('Нужна причина восстановления');
  if (typeof stagingDir !== 'string' || !path.isAbsolute(stagingDir)) throw new Error('Путь staging должен быть абсолютным');
  if (typeof manualStep !== 'string' || manualStep.trim().length === 0) throw new Error('Нужен ручной шаг активации');
  if (!Number.isSafeInteger(manifest.artifacts.length)) throw new Error('Недопустимый состав manifest');
  return {
    schemaVersion: RESTORE_SCHEMA,
    restoreId,
    status,
    backupId,
    tier,
    manifestHash,
    manifestBytesHash,
    version: manifest.source.version,
    revision: { epoch: manifest.revision.epoch, sequence: manifest.revision.sequence },
    source: { id: manifest.source.id, scope: manifest.source.scope, version: manifest.source.version },
    stagingDir,
    artifactCount: manifest.artifacts.length,
    bytes: manifest.artifacts.reduce((total, item) => total + Number(item.size), 0),
    actorId: actorId.trim(),
    reason: reason.trim(),
    createdAt,
    activatedAt,
    activation: { mechanism, executed: executed === true, manualStep },
    integrityNote: 'Хеш подтверждает целостность версии, но не достоверность и не успешное развёртывание',
  };
}

export function validateMarker(marker) {
  if (!exactKeys(marker, [
    'schemaVersion', 'restoreId', 'status', 'backupId', 'tier', 'manifestHash', 'manifestBytesHash', 'version', 'revision',
    'source', 'stagingDir', 'artifactCount', 'bytes', 'actorId', 'reason', 'createdAt', 'activatedAt',
    'activation', 'integrityNote',
  ])) return fail('marker-invalid', 'Отметка восстановления не по договору');
  if (marker.schemaVersion !== RESTORE_SCHEMA) return fail('marker-invalid', 'Неизвестная версия отметки восстановления');
  if (typeof marker.restoreId !== 'string' || !RESTORE_ID.test(marker.restoreId)) return fail('marker-invalid', 'Недопустимый идентификатор восстановления');
  if (!RESTORE_STATUSES.includes(marker.status)) return fail('marker-invalid', 'Недопустимое состояние восстановления');
  if (typeof marker.backupId !== 'string' || marker.backupId.length === 0) return fail('marker-invalid', 'В отметке нет копии');
  if (typeof marker.tier !== 'string' || marker.tier.length === 0) return fail('marker-invalid', 'В отметке нет уровня хранения');
  if (!isDigest(marker.manifestHash)) return fail('marker-invalid', 'Недопустимый хеш manifest');
  if (!isDigest(marker.manifestBytesHash)) return fail('marker-invalid', 'Недопустимый хеш байтов manifest');
  if (!isToken(marker.version)) return fail('marker-invalid', 'Недопустимая версия');
  if (!exactKeys(marker.revision, ['epoch', 'sequence']) || !isToken(marker.revision.epoch) ||
    typeof marker.revision.sequence !== 'string' || !DECIMAL.test(marker.revision.sequence)) {
    return fail('marker-invalid', 'Недопустимая ревизия');
  }
  if (!exactKeys(marker.source, ['id', 'scope', 'version']) || !isToken(marker.source.id) ||
    marker.source.scope !== 'algorithms' || !isToken(marker.source.version)) {
    return fail('marker-invalid', 'Недопустимый источник');
  }
  if (typeof marker.stagingDir !== 'string' || !path.isAbsolute(marker.stagingDir)) return fail('marker-invalid', 'Недопустимый путь staging');
  if (!Number.isSafeInteger(marker.artifactCount) || marker.artifactCount <= 0) return fail('marker-invalid', 'Недопустимое число артефактов');
  if (!Number.isSafeInteger(marker.bytes) || marker.bytes < 0) return fail('marker-invalid', 'Недопустимый размер');
  if (typeof marker.actorId !== 'string' || marker.actorId.length === 0) return fail('marker-invalid', 'В отметке нет автора');
  if (typeof marker.reason !== 'string' || marker.reason.length < 3) return fail('marker-invalid', 'В отметке нет причины');
  if (!isTimestamp(marker.createdAt)) return fail('marker-invalid', 'Недопустимое время создания');
  if (marker.activatedAt !== null && !isTimestamp(marker.activatedAt)) return fail('marker-invalid', 'Недопустимое время активации');
  if (!exactKeys(marker.activation, ['mechanism', 'executed', 'manualStep'])) return fail('marker-invalid', 'Недопустимое описание активации');
  if (typeof marker.activation.mechanism !== 'string' || marker.activation.mechanism.length === 0) return fail('marker-invalid', 'Не указан механизм активации');
  if (typeof marker.activation.executed !== 'boolean') return fail('marker-invalid', 'Признак исполнения должен быть логическим');
  if (typeof marker.activation.manualStep !== 'string' || marker.activation.manualStep.trim().length === 0) return fail('marker-invalid', 'Нет ручного шага');
  if (marker.status === 'activated' && (marker.activatedAt === null || marker.activation.executed !== true)) {
    return fail('marker-invalid', 'Активированная отметка должна иметь время и признак исполнения');
  }
  const expected = makeRestoreId({ manifestHash: marker.manifestHash, stagingDir: marker.stagingDir });
  if (expected !== marker.restoreId) return fail('marker-mismatch', 'Отметка не совпадает со своими хешами и путём');
  return { ok: true, code: 'ok' };
}

export function markActivated(marker, { activatedAt, mechanism = 'trusted-deploy' } = {}) {
  const check = validateMarker(marker);
  if (!check.ok) throw new Error(check.reason);
  if (!isTimestamp(activatedAt)) throw new Error('Время активации должно быть UTC с миллисекундами');
  return {
    ...marker,
    status: 'activated',
    activatedAt,
    activation: { ...marker.activation, mechanism, executed: true },
  };
}

/**
 * План восстановления без записи. `staging` описывает текущее состояние каталога:
 * exists, isDirectory, isSymlink, entries, marker, markerValid, verified.
 */
export function buildPlan({
  copy, compatibility, dependencies, staging, activation = {}, replace = false,
} = {}) {
  if (!copy?.ok) return fail(copy?.code ?? 'mirror-unavailable', copy?.reason ?? 'Нет проверенной копии');
  if (!compatibility?.ok) {
    return fail(compatibility?.code ?? 'incompatible-version', compatibility?.reason ?? 'Версия несовместима', {
      checks: compatibility?.checks ?? [],
    });
  }
  if (!dependencies?.ok) {
    return fail(dependencies?.code ?? 'dependency-unavailable', dependencies?.reason ?? 'Зависимости недоступны', {
      issues: dependencies?.issues ?? [],
    });
  }
  const state = staging ?? {};
  const restoreId = makeRestoreId({ manifestHash: copy.manifestHash, stagingDir: state.stagingDir ?? '' });
  const manualStep = manualActivationStep({
    stagingDir: state.stagingDir,
    version: copy.manifest.source.version,
    targetHint: activation.targetHint ?? null,
  });
  const mechanism = activation.mechanism ?? 'none';
  const checks = [
    { name: 'manifest', ok: true, code: 'ok', hash: copy.manifestHash, version: copy.manifest.source.version },
    { name: 'compatibility', ok: true, code: 'ok', checks: compatibility.checks },
    { name: 'dependencies', ok: true, code: 'ok', external: dependencies.external.length, packages: dependencies.checkedPackages.length },
  ];

  let stagingCheck = {
    name: 'staging',
    ok: true,
    code: 'ok',
    exists: state.exists === true,
    entries: Array.isArray(state.entries) ? state.entries.length : 0,
  };
  let repeated = false;
  if (!state.location?.ok) {
    stagingCheck = { ...stagingCheck, ok: false, code: state.location?.code ?? 'staging-invalid', reason: state.location?.reason ?? null };
  } else if (state.isSymlink === true) {
    stagingCheck = { ...stagingCheck, ok: false, code: 'staging-symlink', reason: 'Подготовительная область — символическая ссылка' };
  } else if (state.exists === true && state.isDirectory !== true) {
    stagingCheck = { ...stagingCheck, ok: false, code: 'staging-not-directory', reason: 'Подготовительная область существует, но это не каталог' };
  } else if (state.marker !== null && state.marker !== undefined) {
    const markerCheck = validateMarker(state.marker);
    if (!markerCheck.ok) {
      stagingCheck = { ...stagingCheck, ok: false, code: markerCheck.code, reason: markerCheck.reason };
    } else if (state.marker.restoreId === restoreId) {
      if (state.verified === true) {
        stagingCheck = { ...stagingCheck, code: 'already-staged', reason: 'Та же версия уже подготовлена без изменений' };
        repeated = true;
      } else {
        stagingCheck = { ...stagingCheck, ok: false, code: 'staging-modified', reason: 'Подготовленная область изменена после раскладки' };
      }
    } else {
      stagingCheck = { ...stagingCheck, ok: false, code: 'staging-occupied', reason: 'В области уже лежит другая версия' };
    }
  } else if (state.exists === true && (state.entries?.length ?? 0) > 0 && replace !== true) {
    stagingCheck = {
      ...stagingCheck,
      ok: false,
      code: 'staging-not-empty',
      reason: 'Подготовительная область непуста; прежнюю нужно сохранить явной заменой',
      replaceRequired: true,
    };
  }
  checks.push(stagingCheck);

  const failed = checks.find((check) => check.ok === false);
  const code = failed ? failed.code : (repeated ? 'already-staged' : 'ok');
  const actions = repeated
    ? [{ step: 'verify', dir: state.stagingDir }]
    : [
      { step: 'write-staging', dir: state.stagingDir, objects: copy.manifest.artifacts.length },
      { step: 'verify-staging', dir: state.stagingDir },
      { step: 'mark-candidate', file: CANDIDATE_FILE },
      mechanism === 'none'
        ? { step: 'manual-activation', reason: 'Нет доверенного механизма развёртывания' }
        : { step: 'trusted-activation', mechanism },
    ];

  return {
    ok: checks.every((check) => check.ok === true),
    code,
    reason: failed?.reason ?? (repeated ? 'Подготовленная версия уже соответствует manifest' : 'Проверки пройдены до записи'),
    restoreId,
    backupId: copy.backupId,
    tier: copy.tier,
    manifestHash: copy.manifestHash,
    version: copy.manifest.source.version,
    revision: { ...copy.manifest.revision },
    stagingDir: state.stagingDir,
    artifactCount: copy.manifest.artifacts.length,
    bytes: copy.manifest.artifacts.reduce((total, item) => total + Number(item.size), 0),
    repeated,
    replaceRequired: stagingCheck.replaceRequired === true,
    mechanism,
    candidate: mechanism === 'none',
    manualStep,
    checks,
    actions,
    warnings: [
      ...(compatibility.warnings ?? []),
      ...(copy.independence === 'separate-device' ? [] : ['independence-unknown']),
    ],
    integrityNote: 'Хеш подтверждает целостность копии, но не достоверность и не успешное развёртывание',
  };
}

export { insidePath, RESERVED_ROOT_FILES };
