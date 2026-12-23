/**
 * Рита — система побуждений («Свобода», док 21): наблюдение → возможность → намерение → попытка.
 *
 * Побуждение — программно вычисляемая причина заняться работой: незакрытое требование, ошибка,
 * противоречие или перспективная гипотеза. Не эмоция модели. Выбор идёт от допустимости (§7.1) и
 * приоритета (§7.2): исправить доказанный провал важнее косметики. baseline фиксируется до действия,
 * результат проверяется после; отпечаток не даёт повторить ту же неудачу (§9).
 *
 *   createFreedom()            — очередь возможностей, намерений и попыток.
 *   addOpportunity / fingerprintOf — возможность с отпечатком (target+revision+trigger+strategy+effect).
 *   evaluateOpportunity        — допустимость: eligible | rejected | blocked | obsolete.
 *   selectOpportunity          — по уровню приоритета и нормированной оценке.
 *   createIntention / recordAttempt — baseline и попытка с результатом.
 */
export const OPPORTUNITY_STATUS = Object.freeze(['proposed', 'eligible', 'selected', 'running', 'verified', 'rejected', 'blocked', 'deferred', 'obsolete']);

const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));
const nowIso = () => new Date().toISOString();
let seq = 0;
const id = (prefix) => `${prefix}-${(seq++).toString(36)}-${Math.random().toString(36).slice(2, 7)}`;

/** Уровень приоритета по побуждению (док 21 §7.2). */
const DRIVE_LEVEL = {
  'resolve-contradiction': 2, repair: 2, verify: 3, complete: 3, improve: 4, explore: 5, hypothesis: 5, record: 6, report: 6,
};

/** Отпечаток работы: повтор с тем же отпечатком не запускается без новых оснований (док 21 §9). */
export function fingerprintOf(opp) {
  return [opp.targetRef?.entityId ?? '', opp.targetRef?.revision ?? '', opp.trigger ?? '', opp.proposedAction ?? '', JSON.stringify(opp.expectedEffect ?? {})].join('+');
}

export function createFreedom() {
  return { opportunities: [], intentions: [], attempts: [] };
}

export function addOpportunity(freedom, opp) {
  const entry = { id: opp.id ?? id('opp'), status: 'proposed', fingerprint: fingerprintOf(opp), ...copy(opp), fingerprint: fingerprintOf(opp), at: nowIso() };
  freedom.opportunities.push(entry);
  return entry;
}

/**
 * Допустимость возможности (док 21 §7.1). Возвращает обновлённый статус и причины.
 * ctx: { activeContext, hardRequirements, staleRevision, toolsAvailable, verifyAvailable, budgetAvailable, seenFingerprints }.
 */
export function evaluateOpportunity(opp, ctx = {}) {
  const reasons = [];
  let status = 'eligible';
  if (ctx.activeContext != null && opp.contextId != null && opp.contextId !== ctx.activeContext) { status = 'rejected'; reasons.push('не относится к активной цели или разрешённому контексту'); }
  if (ctx.hardRequirements && (opp.requirementIds ?? []).some((r) => ctx.hardRequirements.includes(r))) { status = 'rejected'; reasons.push('нарушает жёсткое требование или выбранную политику'); }
  if (ctx.staleRevision != null && opp.targetRef?.revision === ctx.staleRevision) { status = 'obsolete'; reasons.push('исходная ревизия устарела'); }
  if (ctx.toolsAvailable === false) { status = 'blocked'; reasons.push('нет доступного инструмента или данных'); }
  if (ctx.verifyAvailable === false) { status = 'blocked'; reasons.push('не определено, как проверить результат'); }
  if (ctx.budgetAvailable === false) { status = 'blocked'; reasons.push('бюджет шага нельзя зарезервировать'); }
  if (ctx.seenFingerprints?.has(opp.fingerprint)) { status = 'rejected'; reasons.push('дубликат или запрещённый к повтору неудачный ход'); }
  return { ...opp, status, reasons };
}

/** Приоритет: уровень побуждения + нормированная эвристическая оценка (док 21 §7.2). */
export function priorityOf(opp) {
  const level = DRIVE_LEVEL[opp.drive] ?? 4;
  const score = (opp.goalBenefit ?? 0) + (opp.uncertaintyReduction ?? 0) + (opp.dependencyUnblock ?? 0) + (opp.evidenceNeed ?? 0) - (opp.computeCost ?? 0) - (opp.changeRisk ?? 0) - (opp.repetitionPenalty ?? 0);
  return { level, score };
}

/** Выбор следующей работы: сначала обязательное/ошибки, затем улучшения, потом гипотезы. */
export function selectOpportunity(freedom) {
  const best = peekNextOpportunity(freedom);
  if (best) best.status = 'selected';
  return best;
}

/** Read-only: та же приоритизация без изменения статуса (для отчёта/просмотра). Только прошедшие политику (eligible). */
export function peekNextOpportunity(freedom) {
  const pool = freedom.opportunities.filter((o) => o.status === 'eligible');
  if (!pool.length) return null;
  const ranked = pool.map((opp) => ({ opp, ...priorityOf(opp) })).sort((a, b) => a.level - b.level || b.score - a.score);
  return ranked[0].opp;
}

/** Намерение фиксирует baseline, критерии успеха/остановки и план до действия (док 21 §6.2, §8). */
export function createIntention(freedom, opportunityId, { baseline = null, budget = null, plan = null, success = null } = {}) {
  const opp = freedom.opportunities.find((o) => o.id === opportunityId);
  if (!opp) throw new Error(`Возможность «${opportunityId}» не найдена.`);
  const intention = { id: id('int'), opportunityId, baseline: copy(baseline), budget: copy(budget), plan: copy(plan), success: copy(success), status: 'running', at: nowIso() };
  opp.status = 'running';
  freedom.intentions.push(intention);
  return intention;
}

/**
 * Попытка: computed (наблюдение исполнителя) хранится ОТДЕЛЬНО от verified (независимый вердикт).
 * Возможность становится verified только при verified === true; false → rejected; unknown/нет проверки → blocked
 * (непроверенное не считается успехом и не зависает как «running»).
 */
export function recordAttempt(freedom, intentionId, { outcome = null, computed = null, improved = null, verified = null, fingerprint = null, strategyId = null, note = null } = {}) {
  const intention = freedom.intentions.find((i) => i.id === intentionId);
  if (!intention) throw new Error(`Намерение «${intentionId}» не найдено.`);
  const attempts = freedom.attempts.filter((a) => a.intentionId === intentionId);
  const attempt = { id: id('att'), intentionId, attempt: attempts.length + 1, computed: copy(computed ?? outcome ?? { improved }), verified, improved, fingerprint, strategyId: strategyId ?? intention.strategyId ?? null, note, at: nowIso() };
  freedom.attempts.push(attempt);
  intention.status = 'done';
  const opp = freedom.opportunities.find((o) => o.id === intention.opportunityId);
  if (opp) opp.status = verified === true ? 'verified' : verified === false ? 'rejected' : 'blocked';
  return attempt;
}

/** Все отпечатки уже выполненных попыток — для запрета повторов. */
export function attemptedFingerprints(freedom) {
  return new Set(freedom.attempts.filter((a) => a.fingerprint != null).map((a) => a.fingerprint));
}
