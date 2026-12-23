/**
 * Чистые правила перечня алгоритмов: реестр доверенных PHP/JS исходников, замыкание
 * зависимостей, manifest с версиями и SHA-256, отличие кода от SQL-данных и пользовательского
 * опыта, сравнение опубликованного manifest с текущими файлами.
 *
 * Хеш подтверждает совпадение байтов с ожидаемым значением, но не авторство и не истинность.
 * Manifest не доказывает, что развёрнутые файлы совпадают с исходниками, и не заменяет
 * версионированную резервную копию с проверенным восстановлением.
 */
import { createHash } from 'node:crypto';
import path from 'node:path';

export const REGISTRY_SCHEMA = 'rita-algorithms-registry/1';
export const MANIFEST_SCHEMA = 'rita-algorithms/1';
export const STATE_SCHEMA = 'rita-algorithms-state/1';
export const SCOPE = 'algorithms';
export const ALGORITHM_KIND = 'algorithm';
export const DATA_KINDS = ['knowledge', 'experience', 'snapshot', 'config', 'log', 'secret', 'other'];
export const LANGUAGES = ['php', 'js', 'other'];
export const STATUSES = ['complete', 'partial', 'failed'];

const TOKEN = /^[A-Za-z0-9._-]{1,128}$/;
const DECIMAL = /^(0|[1-9][0-9]{0,19})$/;
const SHA256 = /^sha256:[0-9a-f]{64}$/;
const TIMESTAMP = /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z$/;
const PATH_SEGMENT = /^[A-Za-z0-9._@+-]{1,128}$/;
const DATA_PATH = /(^|\/)(data|temp_data|kb|kb-code|docs)\//;
const DATA_EXTENSION = /\.(sql|sqlite|sqlite3|db|json|jsonl|csv|txt|png|jpg|pdf)$/i;
const CODE_EXTENSION = /\.(php|mjs|cjs|js|jsx|ts)$/i;

export const isToken = (value) => typeof value === 'string' && TOKEN.test(value) && value !== '.' && value !== '..';
export const isDecimal = (value) => typeof value === 'string' && DECIMAL.test(value);
export const isDigest = (value) => typeof value === 'string' && SHA256.test(value);
export const isTimestamp = (value) => typeof value === 'string' && TIMESTAMP.test(value) &&
  Number.isFinite(Date.parse(value)) && new Date(value).toISOString() === value;

export const digest = (bytes) => `sha256:${createHash('sha256').update(bytes).digest('hex')}`;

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

/** Путь к исходнику: относительный, без выхода за корень и без служебных сегментов. */
export function isSafePath(value) {
  if (typeof value !== 'string' || value.length === 0 || value.length > 512) return false;
  if (value.startsWith('/') || value.includes('\\') || value.includes('\u0000')) return false;
  const segments = value.split('/');
  if (segments.length > 12) return false;
  return segments.every((segment) => PATH_SEGMENT.test(segment) && segment !== '.' && segment !== '..');
}

export function languageOf(file) {
  const extension = path.posix.extname(String(file)).toLowerCase();
  if (extension === '.php') return 'php';
  if (['.mjs', '.cjs', '.js', '.jsx', '.ts'].includes(extension)) return 'js';
  return 'other';
}

/** Идентификатор артефакта выводится из пути, поэтому уникален и не зависит от порядка обхода. */
export function idForPath(file) {
  // Новые корни Rita/ сохраняют прежние логические id манифеста (server.rita.…, assets.js.rita.…).
  const normalized = String(file)
    .replace(/^Rita\/brain\//, 'server/rita/')
    .replace(/^Rita\/js\//, 'assets/js/rita/')
    .replace(/^Rita\/mirror\//, 'rita/mirror/')
    .replace(/^Rita\/tools\//, 'rita/tools/');
  const withoutExtension = normalized.replace(/\.[^./]+$/, '').split('/').join('.');
  const raw = withoutExtension.replace(/[^A-Za-z0-9._-]+/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, '');
  const id = raw.slice(0, 128);
  if (isToken(id)) return id;
  return `artifact-${createHash('sha256').update(String(file)).digest('hex').slice(0, 24)}`;
}

function looksLikeData(file) {
  return DATA_EXTENSION.test(file) || DATA_PATH.test(file);
}

function normalizeRoot(root) {
  if (!subsetKeys(root, ['id', 'path', 'language', 'extensions'])) throw new Error('Лишние поля в источнике реестра');
  if (root.id !== undefined && !isToken(root.id)) throw new Error('Недопустимый идентификатор источника реестра');
  if (!isSafePath(root.path)) throw new Error(`Небезопасный путь источника: ${root.path}`);
  if (looksLikeData(`${root.path}/x`)) throw new Error(`Источник ${root.path} похож на данные, а не на алгоритмы`);
  if (!LANGUAGES.includes(root.language)) throw new Error(`Неизвестный язык источника ${root.path}`);
  const extensions = root.extensions === undefined
    ? (root.language === 'php' ? ['.php'] : ['.mjs', '.js', '.cjs'])
    : root.extensions;
  if (!Array.isArray(extensions) || extensions.length === 0) throw new Error('Нужен непустой список расширений');
  for (const extension of extensions) {
    if (typeof extension !== 'string' || !/^\.[a-z0-9]+$/i.test(extension)) throw new Error(`Недопустимое расширение ${extension}`);
  }
  return { id: root.id ?? idForPath(root.path), path: root.path, language: root.language, extensions };
}

function normalizeFile(file) {
  if (!subsetKeys(file, ['path', 'language', 'version'])) throw new Error('Лишние поля в файле реестра');
  if (!isSafePath(file.path)) throw new Error(`Небезопасный путь файла: ${file.path}`);
  if (looksLikeData(file.path)) throw new Error(`Файл ${file.path} содержит данные, а не алгоритм`);
  const language = file.language ?? languageOf(file.path);
  if (!LANGUAGES.includes(language)) throw new Error(`Неизвестный язык файла ${file.path}`);
  if (language === 'other' || !CODE_EXTENSION.test(file.path)) throw new Error(`Файл ${file.path} не является исходником PHP/JS`);
  if (file.version !== undefined && !isToken(file.version)) throw new Error(`Недопустимая версия файла ${file.path}`);
  return { path: file.path, language, version: file.version };
}

function normalizeExcluded(item) {
  if (!exactKeys(item, ['id', 'kind', 'path', 'reason'])) throw new Error('Исключение должно содержать id, kind, path и reason');
  if (!isToken(item.id)) throw new Error('Недопустимый идентификатор исключения');
  if (!DATA_KINDS.includes(item.kind)) throw new Error(`Исключение ${item.id} не может быть алгоритмом`);
  if (typeof item.path !== 'string' || item.path.length === 0 || item.path.length > 200 ||
    item.path.includes('\u0000') || item.path.startsWith('/') || item.path.includes('..') || item.path.includes('\\')) {
    throw new Error(`Недопустимый путь исключения ${item.id}`);
  }
  if (typeof item.reason !== 'string' || item.reason.trim().length === 0 || item.reason.length > 300) {
    throw new Error(`Нужна причина исключения ${item.id}`);
  }
  return { id: item.id, kind: item.kind, path: item.path, reason: item.reason };
}

/** Реестр: доверенные корни и файлы алгоритмов, отдельно — данные и пользовательский опыт. */
export function normalizeRegistry(raw) {
  if (!subsetKeys(raw, ['schemaVersion', 'version', 'roots', 'files', 'excluded', 'versions'])) {
    throw new Error('Лишние поля в реестре алгоритмов');
  }
  if (raw.schemaVersion !== REGISTRY_SCHEMA) throw new Error('Неизвестная версия реестра алгоритмов');
  if (!isToken(raw.version)) throw new Error('Недопустимая версия выпуска алгоритмов');
  const roots = raw.roots === undefined ? [] : raw.roots;
  const files = raw.files === undefined ? [] : raw.files;
  if (!Array.isArray(roots) || !Array.isArray(files)) throw new Error('roots и files должны быть списками');
  if (roots.length === 0 && files.length === 0) throw new Error('Пустой реестр алгоритмов запрещён');
  const normalizedRoots = roots.map(normalizeRoot);
  const normalizedFiles = files.map(normalizeFile);
  const excluded = raw.excluded === undefined ? [] : raw.excluded;
  if (!Array.isArray(excluded)) throw new Error('excluded должен быть списком');
  const normalizedExcluded = excluded.map(normalizeExcluded);
  const excludedIds = normalizedExcluded.map((item) => item.id);
  if (new Set(excludedIds).size !== excludedIds.length) throw new Error('Повтор исключения в реестре');
  const versions = raw.versions === undefined ? {} : raw.versions;
  if (!versions || typeof versions !== 'object' || Array.isArray(versions)) throw new Error('versions должен быть объектом');
  const normalizedVersions = {};
  for (const [file, version] of Object.entries(versions)) {
    if (!isSafePath(file)) throw new Error(`Небезопасный путь версии: ${file}`);
    if (!isToken(version)) throw new Error(`Недопустимая версия ${file}`);
    normalizedVersions[file] = version;
  }
  const paths = [...normalizedRoots.map((root) => root.path), ...normalizedFiles.map((file) => file.path)];
  if (new Set(paths).size !== paths.length) throw new Error('Повтор источника или файла в реестре');
  return {
    schemaVersion: REGISTRY_SCHEMA,
    version: raw.version,
    roots: normalizedRoots,
    files: normalizedFiles,
    excluded: normalizedExcluded.sort((a, b) => (a.id < b.id ? -1 : a.id > b.id ? 1 : 0)),
    versions: normalizedVersions,
  };
}

function specifiersOf(language, source) {
  const text = String(source);
  const found = [];
  const push = (value) => { if (value && !found.includes(value)) found.push(value); };
  if (language === 'php') {
    const pattern = /\b(?:require|require_once|include|include_once)\s*\(?\s*(__DIR__\s*\.\s*)?['"]([^'"\n]+)['"]/g;
    let match;
    while ((match = pattern.exec(text))) {
      const specifier = match[1] ? `.${match[2].startsWith('/') ? '' : '/'}${match[2]}` : match[2];
      push(specifier);
    }
    return found;
  }
  if (language !== 'js') return found;
  const patterns = [
    /^[ \t]*(?:import|export)\b[^\n]*?\bfrom\s*['"]([^'"\n]+)['"]/gm,
    /^[ \t]*import\s*['"]([^'"\n]+)['"]/gm,
    /\bimport\s*\(\s*['"]([^'"\n]+)['"]\s*\)/g,
  ];
  for (const pattern of patterns) {
    let match;
    while ((match = pattern.exec(text))) push(match[1]);
  }
  return found;
}

export { specifiersOf as collectSpecifiers };

function resolveSpecifier(fromFile, specifier) {
  if (specifier.startsWith('/')) return { path: specifier, unsafe: true };
  if (!specifier.startsWith('.')) return null;
  const target = path.posix.normalize(path.posix.join(path.posix.dirname(fromFile), specifier));
  if (!isSafePath(target)) return { path: target, unsafe: true };
  return { path: target, unsafe: false };
}

function asBytes(value) {
  if (value === null || value === undefined) return null;
  if (Buffer.isBuffer(value)) return value;
  if (value instanceof Uint8Array) return Buffer.from(value);
  if (typeof value === 'string') return Buffer.from(value, 'utf8');
  return null;
}

function artifactLine(artifact) {
  const dependencies = artifact.dependencies.join(',');
  const external = artifact.external.map((item) => `${item.path}=${item.hash}`).join(',');
  const missing = artifact.missingDependencies.map((item) => `${item.code}:${item.specifier}:${item.path}`).join(',');
  return `${artifact.id} ${artifact.version} ${artifact.size} ${artifact.hash ?? '-'} ${dependencies} ${external} ${missing}\n`;
}

export function hashArtifacts(artifacts) {
  const sorted = artifacts.slice().sort((a, b) => (a.id < b.id ? -1 : a.id > b.id ? 1 : 0));
  return digest(Buffer.from(sorted.map(artifactLine).join(''), 'utf8'));
}

/**
 * Manifest из реестра и настоящих файлов. listRootFiles(путь) возвращает файлы каталога,
 * readFile(путь) — байты или null. Зависимости-исходники добавляются в перечень замыканием;
 * отсутствующий импорт остаётся в missingDependencies и делает manifest частичным.
 */
export function buildManifest({
  registry, listRootFiles, readFile, timestamp, source, revision, runtime = null,
}) {
  const normalized = normalizeRegistry(registry);
  if (!isTimestamp(timestamp)) throw new Error('Время manifest должно быть UTC с миллисекундами');
  const sourceValue = source ?? { id: 'rita-algorithms', scope: SCOPE, version: normalized.version };
  if (!exactKeys(sourceValue, ['id', 'scope', 'version'])) throw new Error('Источник должен содержать id, scope и version');
  if (!isToken(sourceValue.id) || !isToken(sourceValue.version)) throw new Error('Недопустимый источник manifest');
  if (sourceValue.scope !== SCOPE) throw new Error('Область алгоритмов должна быть algorithms');
  const revisionValue = revision ?? { epoch: `algorithms-${normalized.version}`, sequence: '1' };
  if (!exactKeys(revisionValue, ['epoch', 'sequence'])) throw new Error('Ревизия должна содержать epoch и sequence');
  if (!isToken(revisionValue.epoch) || !isDecimal(revisionValue.sequence)) throw new Error('Недопустимая ревизия manifest');
  if (runtime !== null && (!exactKeys(runtime, ['node']) || (runtime.node !== null && !isToken(runtime.node)))) {
    throw new Error('runtime должен содержать только node');
  }

  const cache = new Map();
  const read = (file) => {
    if (!cache.has(file)) cache.set(file, asBytes(readFile(file)));
    return cache.get(file);
  };
  const entries = new Map();
  const queue = [];
  const packages = new Set();
  const rootErrors = [];

  const enqueue = (file, language, version = null) => {
    if (entries.has(file)) {
      if (version !== null) entries.get(file).version = version;
      return;
    }
    if (queue.includes(file)) return;
    queue.push(file);
    entries.set(file, {
      path: file,
      language,
      version: version ?? normalized.versions[file] ?? normalized.version,
    });
  };

  for (const root of normalized.roots) {
    let files;
    try {
      files = listRootFiles(root.path);
    } catch (error) {
      rootErrors.push({ path: root.path, code: 'source-unreadable' });
      continue;
    }
    if (!Array.isArray(files)) throw new Error(`listRootFiles(${root.path}) должен вернуть список`);
    const selected = files.filter((file) => isSafePath(file) && root.extensions.includes(path.posix.extname(file).toLowerCase()));
    if (selected.length === 0) rootErrors.push({ path: root.path, code: 'source-empty' });
    for (const file of selected) enqueue(file, root.language);
  }
  for (const file of normalized.files) enqueue(file.path, file.language, file.version);

  const artifacts = [];
  while (queue.length > 0) {
    const file = queue.shift();
    const entry = entries.get(file);
    const bytes = read(file);
    const dependencies = new Set();
    const external = new Map();
    const missingDependencies = [];
    if (bytes) {
      for (const specifier of specifiersOf(entry.language, bytes)) {
        const target = resolveSpecifier(file, specifier);
        if (!target) {
          packages.add(specifier);
          continue;
        }
        if (target.unsafe) {
          missingDependencies.push({ specifier, path: target.path, code: 'dependency-outside' });
          continue;
        }
        const targetBytes = read(target.path);
        if (CODE_EXTENSION.test(target.path)) {
          enqueue(target.path, languageOf(target.path));
          dependencies.add(idForPath(target.path));
          if (!targetBytes) missingDependencies.push({ specifier, path: target.path, code: 'dependency-missing' });
        } else if (!targetBytes) {
          missingDependencies.push({ specifier, path: target.path, code: 'dependency-missing' });
        } else {
          external.set(target.path, { path: target.path, size: String(targetBytes.length), hash: digest(targetBytes) });
        }
      }
    }
    artifacts.push({
      id: idForPath(file),
      path: file,
      language: entry.language,
      version: entry.version,
      size: bytes ? String(bytes.length) : '0',
      hash: bytes ? digest(bytes) : null,
      dependencies: [...dependencies].sort(),
      external: [...external.values()].sort((a, b) => (a.path < b.path ? -1 : a.path > b.path ? 1 : 0)),
      missingDependencies,
      status: bytes ? 'present' : 'missing',
    });
  }

  artifacts.sort((a, b) => (a.id < b.id ? -1 : a.id > b.id ? 1 : 0));
  const ids = artifacts.map((item) => item.id);
  if (new Set(ids).size !== ids.length) throw new Error('Столкновение идентификаторов артефактов');
  const known = new Set(ids);
  for (const artifact of artifacts) {
    artifact.dependencies = artifact.dependencies.filter((id) => {
      if (known.has(id)) return true;
      artifact.missingDependencies.push({ specifier: id, path: '', code: 'dependency-missing' });
      return false;
    });
  }

  const present = artifacts.filter((item) => item.status === 'present').length;
  const broken = artifacts.filter((item) => item.status !== 'present' || item.missingDependencies.length > 0).length;
  const status = rootErrors.length === 0 && broken === 0 && present === artifacts.length && artifacts.length > 0
    ? 'complete'
    : present === 0 && artifacts.length > 0 ? 'failed' : 'partial';
  const packagesList = [...packages]
    .filter((item) => /^(?:node:)?[A-Za-z0-9@][A-Za-z0-9@/._-]{0,127}$/.test(item))
    .sort();
  const body = {
    schemaVersion: MANIFEST_SCHEMA,
    source: { id: sourceValue.id, scope: SCOPE, version: sourceValue.version },
    revision: { epoch: revisionValue.epoch, sequence: revisionValue.sequence },
    timestamp,
    hash: hashArtifacts(artifacts),
    artifacts,
    excluded: normalized.excluded,
    packages: packagesList,
    runtime: runtime ?? { node: null },
    status,
  };
  return body;
}

/** Структурная проверка manifest и пересчёт корневого хеша; содержимое файлов не читается. */
export function validateManifest(manifest) {
  if (!exactKeys(manifest, [
    'schemaVersion', 'source', 'revision', 'timestamp', 'hash', 'artifacts', 'excluded', 'packages', 'runtime', 'status',
  ])) return fail('invalid-manifest', 'Состав полей manifest не по договору');
  if (manifest.schemaVersion !== MANIFEST_SCHEMA) return fail('invalid-manifest', 'Неизвестная версия manifest');
  if (!exactKeys(manifest.source, ['id', 'scope', 'version']) || manifest.source.scope !== SCOPE ||
    !isToken(manifest.source.id) || !isToken(manifest.source.version)) {
    return fail('invalid-manifest', 'Недопустимый источник manifest');
  }
  if (!exactKeys(manifest.revision, ['epoch', 'sequence']) || !isToken(manifest.revision.epoch) ||
    !isDecimal(manifest.revision.sequence)) return fail('invalid-manifest', 'Недопустимая ревизия manifest');
  if (!isTimestamp(manifest.timestamp)) return fail('invalid-manifest', 'Недопустимое время manifest');
  if (!isDigest(manifest.hash)) return fail('invalid-manifest', 'Недопустимый корневой хеш');
  if (!STATUSES.includes(manifest.status)) return fail('invalid-manifest', 'Неизвестный статус manifest');
  if (!Array.isArray(manifest.artifacts) || manifest.artifacts.length === 0) return fail('invalid-manifest', 'Пустой перечень алгоритмов');
  if (!Array.isArray(manifest.excluded)) return fail('invalid-manifest', 'excluded должен быть списком');
  if (!Array.isArray(manifest.packages) || manifest.packages.some((item) => typeof item !== 'string') ||
    manifest.packages.some((item, index) => index > 0 && item <= manifest.packages[index - 1])) {
    return fail('invalid-manifest', 'packages должен быть отсортированным списком строк');
  }
  if (!exactKeys(manifest.runtime, ['node']) || (manifest.runtime.node !== null && !isToken(manifest.runtime.node))) {
    return fail('invalid-manifest', 'Недопустимая среда исполнения');
  }
  const ids = new Set();
  let previous = null;
  for (const artifact of manifest.artifacts) {
    if (!exactKeys(artifact, [
      'id', 'path', 'language', 'version', 'size', 'hash', 'dependencies', 'external', 'missingDependencies', 'status',
    ])) return fail('invalid-manifest', 'Состав полей артефакта не по договору');
    if (!isToken(artifact.id)) return fail('invalid-manifest', 'Недопустимый идентификатор артефакта');
    if (ids.has(artifact.id)) return fail('invalid-manifest', `Повтор артефакта ${artifact.id}`);
    ids.add(artifact.id);
    if (previous !== null && artifact.id < previous) return fail('invalid-manifest', 'Артефакты не отсортированы по ASCII id');
    previous = artifact.id;
    if (!isSafePath(artifact.path)) return fail('invalid-manifest', `Небезопасный путь артефакта ${artifact.id}`);
    if (looksLikeData(artifact.path)) return fail('invalid-manifest', `Артефакт ${artifact.id} похож на данные, а не на алгоритм`);
    if (!LANGUAGES.includes(artifact.language)) return fail('invalid-manifest', 'Неизвестный язык артефакта');
    if (!isToken(artifact.version)) return fail('invalid-manifest', 'Недопустимая версия артефакта');
    if (!isDecimal(artifact.size)) return fail('invalid-manifest', 'Недопустимый размер артефакта');
    if (!['present', 'missing'].includes(artifact.status)) return fail('invalid-manifest', 'Неизвестное состояние артефакта');
    if (artifact.status === 'present' && !isDigest(artifact.hash)) return fail('invalid-manifest', 'Нет хеша у присутствующего артефакта');
    if (artifact.status === 'missing' && artifact.hash !== null) return fail('invalid-manifest', 'У отсутствующего артефакта не должно быть хеша');
    if (!Array.isArray(artifact.dependencies) || !Array.isArray(artifact.external) || !Array.isArray(artifact.missingDependencies)) {
      return fail('invalid-manifest', 'Зависимости артефакта должны быть списками');
    }
    if (artifact.dependencies.some((id) => !isToken(id))) return fail('invalid-manifest', 'Недопустимая зависимость');
    if (artifact.dependencies.some((id, index) => index > 0 && id <= artifact.dependencies[index - 1])) {
      return fail('invalid-manifest', 'Зависимости не отсортированы');
    }
    for (let index = 0; index < artifact.external.length; index++) {
      const item = artifact.external[index];
      if (!exactKeys(item, ['path', 'size', 'hash']) || !isSafePath(item.path) || !isDecimal(item.size) || !isDigest(item.hash)) {
        return fail('invalid-manifest', 'Недопустимая внешняя зависимость');
      }
      if (index > 0 && item.path <= artifact.external[index - 1].path) {
        return fail('invalid-manifest', 'Внешние зависимости не отсортированы');
      }
    }
    for (const item of artifact.missingDependencies) {
      if (!exactKeys(item, ['specifier', 'path', 'code']) || typeof item.specifier !== 'string' ||
        typeof item.code !== 'string' || (item.path !== '' && !isSafePath(item.path))) {
        return fail('invalid-manifest', 'Недопустимая отсутствующая зависимость');
      }
    }
  }
  for (const artifact of manifest.artifacts) {
    for (const id of artifact.dependencies) {
      if (!ids.has(id)) return fail('dependency-missing', `Зависимость ${id} не описана в manifest`);
    }
    if (manifest.status === 'complete' && artifact.missingDependencies.length > 0) {
      return fail('dependency-missing', `У артефакта ${artifact.id} есть отсутствующая зависимость`);
    }
  }
  for (const item of manifest.excluded) {
    try {
      normalizeExcluded(item);
    } catch (error) {
      return fail('invalid-manifest', error.message);
    }
    if (ids.has(item.id)) return fail('invalid-manifest', 'Исключение не может быть артефактом');
  }
  if (hashArtifacts(manifest.artifacts) !== manifest.hash) return fail('manifest-hash-mismatch', 'Корневой хеш не совпадает с составом');
  const present = manifest.artifacts.filter((item) => item.status === 'present').length;
  if (manifest.status === 'complete' && (present !== manifest.artifacts.length ||
    manifest.artifacts.some((item) => item.missingDependencies.length > 0))) {
    return fail('status-mismatch', 'Полный manifest содержит отсутствующие артефакты или зависимости');
  }
  if (manifest.status === 'partial' && present === 0) return fail('status-mismatch', 'Частичный manifest без единого артефакта');
  return { ok: true, code: 'ok', artifacts: manifest.artifacts.length, excluded: manifest.excluded.length };
}

/** Сравнение опубликованного manifest с построенным по текущим файлам и реестру. */
export function compareManifests(stored, fresh) {
  const storedCheck = validateManifest(stored);
  if (!storedCheck.ok) return fail(storedCheck.code, `Опубликованный manifest: ${storedCheck.reason}`);
  const freshCheck = validateManifest(fresh);
  if (!freshCheck.ok) return fail(freshCheck.code, `Текущий manifest: ${freshCheck.reason}`);
  const before = new Map(stored.artifacts.map((item) => [item.id, item]));
  const after = new Map(fresh.artifacts.map((item) => [item.id, item]));
  const changes = [];
  const add = (id, code, extra = {}) => changes.push({ id, code, ...extra });
  for (const [id, item] of before) {
    const now = after.get(id);
    if (!now) { add(id, 'artifact-removed', { path: item.path, beforeHash: item.hash }); continue; }
    if (now.status === 'missing') { add(id, 'artifact-missing', { path: now.path }); continue; }
    if (now.path !== item.path) add(id, 'path-changed', { before: item.path, after: now.path });
    if (now.language !== item.language) add(id, 'language-changed', { before: item.language, after: now.language });
    if (now.hash !== item.hash) add(id, 'artifact-changed', { beforeHash: item.hash, afterHash: now.hash });
    else if (now.version !== item.version) add(id, 'version-changed', { before: item.version, after: now.version });
    if (now.dependencies.join(',') !== item.dependencies.join(',')) {
      add(id, 'dependency-changed', { before: item.dependencies.join(','), after: now.dependencies.join(',') });
    }
    if (now.missingDependencies.length > 0) {
      for (const missing of now.missingDependencies) add(id, missing.code, { specifier: missing.specifier, path: missing.path });
    }
  }
  for (const [id, item] of after) {
    if (!before.has(id)) add(id, 'artifact-added', { path: item.path, afterHash: item.hash });
  }
  if (fresh.status !== 'complete' && changes.length === 0) changes.push({ id: '*', code: 'manifest-partial' });
  return {
    ok: changes.length === 0,
    code: changes.length === 0 ? 'unchanged' : changes[0].code,
    changes,
    storedHash: stored.hash,
    freshHash: fresh.hash,
  };
}

/** Перечень для человека: отдельно алгоритмы и отдельно данные/опыт, с зависимостями. */
export function describeRegistry(registry) {
  const normalized = normalizeRegistry(registry);
  return {
    version: normalized.version,
    roots: normalized.roots.map((root) => ({ id: root.id, path: root.path, language: root.language })),
    files: normalized.files.map((file) => ({ path: file.path, language: file.language, version: file.version ?? normalized.version })),
    excluded: normalized.excluded.map((item) => ({ ...item })),
  };
}
