/**
 * Рита — контекстные базы опыта и перекрёстные ссылки (док 20 §4).
 *
 * Опыт хранится в разных базах по контексту (проект, исследование, предметная область), а не в одном
 * неразличимом диалоге. Каждая сущность версионируется, ссылка указывает на конкретную ревизию и не
 * является правом доступа. Resolver проверяет доступ, версию и digest; автоматическое следование на
 * «последнюю версию» не заменяет доказательство, полученное на конкретной ревизии.
 *
 *   createContextCatalog()          — каталог контекстов (в памяти; адаптеры хранилища внедряются).
 *   createContext / writeEntity     — контекст и новая ревизия сущности с digest.
 *   readEntity / resolveRef         — чтение и разрешение ссылки: resolved | denied | offline | deleted | stale | not-found.
 *   linkEntities / linksOf          — типизированные связи с применимостью и статусом проверки.
 *   dependencyCycle                 — цикл исполняемых зависимостей (part_of/derived_from) не является доказательством.
 */
const RELATIONS = Object.freeze(['derived_from', 'uses_method', 'tested_by', 'supports', 'contradicts', 'supersedes', 'applies_to', 'part_of', 'replicates', 'analogy_to']);
const RESOLVE_STATUS = Object.freeze(['resolved', 'denied', 'offline', 'deleted', 'stale', 'digest-mismatch', 'not-found']);

const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));
const nowIso = () => new Date().toISOString();

/** Стабильный некриптографический отпечаток содержимого (целостность, не истинность). */
export function digestOf(value) {
  const s = JSON.stringify(value) ?? '';
  let h = 0x811c9dc5;
  for (let i = 0; i < s.length; i++) { h ^= s.charCodeAt(i); h = Math.imul(h, 0x01000193); }
  return ('0000000' + (h >>> 0).toString(16)).slice(-8);
}

/** Канонический JSON для транспортного digest: сортировка ключей, детерминированный вид. */
export function canonicalJson(value) {
  if (value === null || typeof value !== 'object') return JSON.stringify(value);
  if (Array.isArray(value)) return `[${value.map(canonicalJson).join(',')}]`;
  return `{${Object.keys(value).sort().map((k) => `${JSON.stringify(k)}:${canonicalJson(value[k])}`).join(',')}}`;
}

/** Транспортный криптографический digest (WebCrypto SHA-256) с явными алгоритмом и версией. */
export async function transportDigestAsync(value, { algorithm = 'sha256' } = {}) {
  const subtle = globalThis.crypto?.subtle;
  if (!subtle) throw new Error('Нет WebCrypto для транспортного digest.');
  const buf = await subtle.digest('SHA-256', new TextEncoder().encode(canonicalJson(value)));
  const hex = [...new Uint8Array(buf)].map((b) => b.toString(16).padStart(2, '0')).join('');
  return { algorithm, version: 1, value: hex };
}

/** Роли доступа: read | write | publish. owner null — публичное чтение; запись/публикация — по ACL. */
export function authorize(context, action, viewer) {
  if (action === 'read' && context.owner === null) return true;
  if (viewer == null) return false;
  if (viewer === context.owner) return true;
  if (action === 'read' && (context.team ?? []).includes(viewer)) return true;
  return (context.acl?.[action] ?? []).includes(viewer);
}

export function createContextCatalog() {
  return { contexts: new Map() };
}

/** Сериализует один контекст (JSON) — для отдельных БД на контекст (док 20 §4.2). */
export function serializeContext(ctx) {
  return JSON.stringify({ id: ctx.id, kind: ctx.kind, owner: ctx.owner, team: ctx.team, acl: ctx.acl, schemaVersion: ctx.schemaVersion, entities: [...ctx.entities.entries()], links: ctx.links, tombstones: [...ctx.tombstones] });
}

/** Восстанавливает один контекст в существующий каталог. */
export function restoreContext(json, catalog) {
  const c = typeof json === 'string' ? JSON.parse(json) : json;
  const ctx = createContext(catalog, { id: c.id, kind: c.kind, owner: c.owner, team: c.team, acl: c.acl, schemaVersion: c.schemaVersion });
  for (const [id, e] of c.entities ?? []) ctx.entities.set(id, e);
  ctx.links = c.links ?? [];
  ctx.tombstones = new Set(c.tombstones ?? []);
  return ctx;
}

/** Сериализует каталог контекстов (JSON) — контракт персистентности для SQLite/IndexedDB-адаптера (R2). */
export function serializeCatalog(catalog) {
  return JSON.stringify({ contexts: [...catalog.contexts.values()].map((ctx) => JSON.parse(serializeContext(ctx))) });
}

/** Восстанавливает каталог из сериализованного вида; ссылки и версии сохраняются (R2). */
export function restoreCatalog(json) {
  const data = typeof json === 'string' ? JSON.parse(json) : json;
  const catalog = createContextCatalog();
  for (const c of data.contexts ?? []) restoreContext(c, catalog);
  return catalog;
}

/** Создаёт контекст. owner null — публично читаемый; team — читатели; acl — { read, write, publish }. */
export function createContext(catalog, { id, kind = 'project', owner = null, team = [], schemaVersion = 1, acl = {} }) {
  const context = { id, kind, owner, team: [...team], schemaVersion, acl: { read: [...(acl.read ?? [])], write: [...(acl.write ?? [])], publish: [...(acl.publish ?? [])] }, entities: new Map(), links: [], tombstones: new Set() };
  catalog.contexts.set(id, context);
  return context;
}

function contextOf(catalog, contextId) {
  return catalog.contexts.get(contextId);
}

/** Пишет новую ревизию сущности (revision по умолчанию — следующая) и возвращает её с digest. */
export function writeEntity(catalog, contextId, { id, type = 'entity', payload = null, author = null, revision = null }) {
  const ctx = contextOf(catalog, contextId);
  if (!ctx) throw new Error(`Контекст «${contextId}» не найден.`);
  const existing = ctx.entities.get(id);
  const rev = revision ?? (existing ? existing.current + 1 : 1);
  if (!Number.isInteger(rev) || rev < 1 || (existing && rev <= existing.current)) throw new Error(`Ревизия сущности «${id}» должна возрастать монотонно.`);
  const entity = { id, type, revision: rev, payload: copy(payload), digest: digestOf({ id, type, revision: rev, payload }), author, at: nowIso() };
  const revisions = existing ? [...existing.revisions, entity] : [entity];
  ctx.entities.set(id, { id, type, current: rev, revisions });
  return entity;
}

/** Удаляет сущность: остаётся tombstone, содержимое недоступно (каскадного удаления чужих контекстов нет). */
export function deleteEntity(catalog, contextId, id) {
  const ctx = contextOf(catalog, contextId);
  if (!ctx) return false;
  ctx.entities.delete(id);
  ctx.tombstones.add(id);
  return true;
}

function visibleTo(context, viewer) {
  return authorize(context, 'read', viewer);
}

/**
 * Разрешает ссылку для текущего использования { contextId, entityId, revision?, digest? }.
 * ACL проверяется до служебных сведений об offline; неактуальная ревизия — stale.
 * @returns {{ status, ref, entity?, current?, reason? }}
 */
export function resolveRef(catalog, ref, { viewer = null } = {}) {
  const ctx = contextOf(catalog, ref.contextId);
  if (!ctx) return { status: 'not-found', ref, reason: `контекст «${ref.contextId}» не найден` };
  if (!visibleTo(ctx, viewer)) return { status: 'denied', ref, reason: 'нет доступа' };
  if (ctx.storage && ctx.storage.ready === false) return { status: 'offline', ref, reason: 'хранилище недоступно' };
  if (ctx.tombstones.has(ref.entityId)) return { status: 'deleted', ref, reason: 'сущность удалена' };
  const entry = ctx.entities.get(ref.entityId);
  if (!entry) return { status: 'not-found', ref, reason: `сущность «${ref.entityId}» не найдена` };
  const latest = entry.revisions[entry.revisions.length - 1];
  if (ref.revision != null && ref.revision !== entry.current) return { status: 'stale', ref, current: entry.current, entity: entry.revisions.find((r) => r.revision === ref.revision) ?? null, reason: `ревизия ${ref.revision} устарела (текущая ${entry.current})` };
  if (ref.digest != null && ref.digest !== latest.digest) return { status: 'stale', ref, current: entry.current, entity: null, reason: 'digest не совпадает' };
  return { status: 'resolved', ref, current: entry.current, entity: latest };
}

/**
 * Историческая ссылка: ровно указанная неизменяемая ревизия (более новая не делает прежнюю нечитаемой).
 * Несовпадение digest не возвращает payload как допустимое доказательство.
 */
export function resolveHistorical(catalog, ref, { viewer = null } = {}) {
  const ctx = contextOf(catalog, ref.contextId);
  if (!ctx) return { status: 'not-found', ref, reason: `контекст «${ref.contextId}» не найден` };
  if (!visibleTo(ctx, viewer)) return { status: 'denied', ref, reason: 'нет доступа' };
  if (ctx.storage && ctx.storage.ready === false) return { status: 'offline', ref, reason: 'хранилище недоступно' };
  if (ctx.tombstones.has(ref.entityId)) return { status: 'deleted', ref, reason: 'сущность удалена' };
  const entry = ctx.entities.get(ref.entityId);
  if (!entry) return { status: 'not-found', ref, reason: `сущность «${ref.entityId}» не найдена` };
  const rev = ref.revision ?? entry.current;
  const entity = entry.revisions.find((r) => r.revision === rev);
  if (!entity) return { status: 'not-found', ref, reason: `ревизии ${rev} нет` };
  if (ref.digest != null && ref.digest !== entity.digest) return { status: 'digest-mismatch', ref, entity: null, reason: 'digest не совпадает' };
  return { status: 'resolved', ref, current: entry.current, entity };
}

/** Ссылка для приёмки: нужна актуальная ревизия и совпадение входов (иначе stale, не доказательство). */
export function resolveForAcceptance(catalog, ref, { viewer = null, expectedInputs = null } = {}) {
  const hist = resolveHistorical(catalog, ref, { viewer });
  if (hist.status !== 'resolved') return hist;
  if (ref.revision != null && ref.revision !== hist.current) return { status: 'stale', ref, current: hist.current, entity: hist.entity, reason: 'не актуальная ревизия для приёмки' };
  const expected = expectedInputs ?? ref.expectedInputs ?? null;
  if (expected != null) {
    const actual = hist.entity?.payload?.inputsDigest ?? hist.entity?.payload?.inputs ?? null;
    if (actual == null || digestOf(actual) !== digestOf(expected)) return { status: 'stale', ref, current: hist.current, entity: hist.entity, reason: 'входы не совпадают с текущими' };
  }
  return hist;
}

/** Читает сущность по ссылке (последняя или указанная ревизия); нет доступа/сущности — null. */
export function readEntity(catalog, ref, { viewer = null } = {}) {
  const r = resolveRef(catalog, ref, { viewer });
  if (r.status !== 'resolved' && r.status !== 'stale') return null;
  return r.entity;
}

/** Типизированная связь между ревизиями. status: pending → resolved | rejected (после проверки обоих концов). */
export function linkEntities(catalog, { sourceRef, targetRef, relation = 'applies_to', author = null, justification = null, applicability = null, status = 'pending' }) {
  if (!RELATIONS.includes(relation)) throw new Error(`Неизвестный тип связи «${relation}».`);
  const ctx = contextOf(catalog, sourceRef.contextId);
  if (!ctx) throw new Error(`Контекст «${sourceRef.contextId}» не найден.`);
  const link = { id: `link-${ctx.links.length + 1}`, sourceRef: copy(sourceRef), targetRef: copy(targetRef), relation, author, justification, applicability: copy(applicability ?? {}), status, at: nowIso() };
  ctx.links.push(link);
  return link;
}

/** Связи, исходящие из сущности (sourceRef.entityId). */
export function linksOf(catalog, contextId, entityId) {
  const ctx = contextOf(catalog, contextId);
  if (!ctx) return [];
  return ctx.links.filter((l) => l.sourceRef.entityId === entityId);
}

/** Исполняемые зависимости part_of/derived_from → топологическая сортировка; null при цикле (не доказательство). */
export function dependencyOrder(catalog, contextId) {
  const ctx = contextOf(catalog, contextId);
  if (!ctx) return [];
  const edges = new Map();
  for (const l of ctx.links) {
    if (l.relation !== 'part_of' && l.relation !== 'derived_from') continue;
    const a = l.sourceRef.entityId, b = l.targetRef.entityId;
    if (!edges.has(a)) edges.set(a, new Set());
    edges.get(a).add(b);
  }
  const order = [];
  const state = new Map();
  const visit = (n) => {
    const st = state.get(n) ?? 0;
    if (st === 1) return false;
    if (st === 2) return true;
    state.set(n, 1);
    for (const m of edges.get(n) ?? []) if (!visit(m)) return false;
    state.set(n, 2);
    order.push(n);
    return true;
  };
  for (const n of edges.keys()) if (!visit(n)) return null;
  return order;
}

export { RELATIONS, RESOLVE_STATUS };
