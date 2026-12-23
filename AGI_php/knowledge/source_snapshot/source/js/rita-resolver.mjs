/**
 * Рита — resolver опыта: поиск применимых карточек по контекстам (док 20 §4.6).
 *
 * Поиск идёт по разрешённым контекстам, применимость проверяется ДО оценки сходства текста; полезные
 * ссылки проходятся с лимитом глубины; устаревшие и опровергнутые версии отсеиваются; противоречия
 * показываются, а не усредняются молча. Карточка — последняя ревизия сущности контекста.
 *
 *   searchExperience(catalog, { viewer, query, contexts, applicability, maxDepth, limit })
 *     → { cards, contradictions }
 *   matchesQuery(card, query) / checkApplicability(card, required) — примитивы сопоставления.
 */

const esc = (s) => String(s ?? '').toLowerCase().replace(/ё/g, 'е');
const haystackOf = (card, entityId) => esc(`${card?.title ?? ''} ${(card?.tags ?? []).join(' ')} ${entityId}`);

/** Доля слов запроса, найденных в карточке; без запроса — 1 (все, при условии применимости). */
export function matchesQuery(card, query, entityId = '') {
  const words = esc(query).split(/[\s,;]+/).filter(Boolean);
  if (!words.length) return 1;
  const hay = haystackOf(card, entityId);
  if (!hay.trim()) return 0;
  return words.filter((w) => hay.includes(w)).length / words.length;
}

/** Применимость: поле отсутствует — unknown (null); значение или диапазон не подходит — false. */
export function checkApplicability(card, required) {
  const a = card ?? {};
  if (!required) return true;
  let unknown = false;
  for (const [key, want] of Object.entries(required)) {
    if (a[key] == null) { unknown = true; continue; }
    const have = a[key];
    if (want && typeof want === 'object' && want.min != null && want.max != null) {
      const lo = have.min ?? have, hi = have.max ?? have;
      if (Number(hi) < Number(want.min) || Number(lo) > Number(want.max)) return false;
    } else if (have !== want) return false;
  }
  return unknown ? null : true;
}

function latestCard(catalog, contextId, entityId) {
  const entry = catalog.contexts.get(contextId)?.entities.get(entityId);
  if (!entry) return null;
  const latest = entry.revisions[entry.revisions.length - 1];
  return { payload: latest?.payload ?? {}, revision: entry.current, entityId, contextId };
}

/**
 * Поиск применимого опыта. contexts = null — все доступные; applicability — { loadN: {min,max}, material, scheme }.
 * Результат: cards (применимые первыми, неизвестная применимость после, неприменимые исключены) и contradictions.
 */
export function searchExperience(catalog, { viewer = null, query = '', contexts = null, applicability = null, maxDepth = 3, limit = 20 } = {}) {
  const cards = [];
  const contradictions = [];
  for (const ctx of catalog.contexts.values()) {
    if (contexts && !contexts.includes(ctx.id)) continue;
    if (!isVisible(ctx, viewer)) continue;
    for (const [entityId, entry] of ctx.entities) {
      const { payload, revision } = latestCard(catalog, ctx.id, entityId);
      if (payload?.status === 'superseded' || payload?.status === 'refuted' || payload?.status === 'dismissed') continue;
      const relevance = matchesQuery(payload, query, entityId);
      if (relevance === 0) continue;
      const applicable = checkApplicability(payload?.applicability, applicability);
      if (applicable === false) continue;
      cards.push({ contextId: ctx.id, entityId, revision, title: payload?.title ?? entityId, applicable, relevance, payload });
    }
  }
  // Полезные ссылки (uses_method/derived_from/applies_to) — проход с лимитом глубины; противоречия — отдельно.
  const seen = new Set(cards.map((c) => `${c.contextId}:${c.entityId}`));
  let frontier = cards.map((c) => ({ contextId: c.contextId, entityId: c.entityId }));
  for (let depth = 0; depth < maxDepth && frontier.length; depth++) {
    const next = [];
    for (const ref of frontier) {
      for (const link of catalog.contexts.get(ref.contextId)?.links ?? []) {
        if (link.sourceRef.entityId !== ref.entityId) continue;
        // незавершённая (pending/offline) ссылка ещё не доказательство
        if (link.status && link.status !== 'resolved') continue;
        if (link.relation === 'contradicts') { contradictions.push({ a: ref, b: link.targetRef, relation: 'contradicts' }); continue; }
        if (!['uses_method', 'derived_from', 'applies_to', 'tested_by'].includes(link.relation)) continue;
        const key = `${link.targetRef.contextId}:${link.targetRef.entityId}`;
        if (seen.has(key)) continue;
        seen.add(key);
        const card = latestCard(catalog, link.targetRef.contextId, link.targetRef.entityId);
        if (!card) continue;
        if (card.payload?.status === 'superseded' || card.payload?.status === 'refuted') continue;
        cards.push({ contextId: link.targetRef.contextId, entityId: link.targetRef.entityId, revision: card.revision, title: card.payload?.title ?? link.targetRef.entityId, applicable: null, relevance: 1, via: ref, relation: link.relation, payload: card.payload });
        next.push({ contextId: link.targetRef.contextId, entityId: link.targetRef.entityId });
      }
    }
    frontier = next;
  }
  const sortApplicable = (c) => (c.applicable === true ? 0 : c.applicable === null ? 1 : 2);
  cards.sort((a, b) => sortApplicable(a) - sortApplicable(b) || b.relevance - a.relevance);
  return { cards: cards.slice(0, limit), contradictions };
}

function isVisible(ctx, viewer) {
  if (ctx.owner === null) return true;
  if (viewer === null) return false;
  return viewer === ctx.owner || ctx.team?.includes(viewer);
}
