/**
 * Рита — общий контракт проекта: ProjectIntent (ревизия ТЗ) и CheckRegistry (обязательства/попытки/доказательства).
 *
 * Разделены (док 26/27, N1):
 *   requirement — что обязательно для человека (модальность hard | preference | assumption);
 *   obligation  — чем и в какой области требование проверяется (план обязательных проверок);
 *   attempt     — конкретный запуск проверки с точными ревизиями и неизменяемой историей;
 *   acceptance  — выбор на основании актуальных доказательств.
 *
 * Ключевые правила:
 *   — у каждого hard-требования есть план проверки; нет плана/результата — unknown, а не pass;
 *   — ревизии совпадают точно («из будущего»/старое не принимается — stale/отказ);
 *   — новая корректная попытка замещает старую, истории не теряется;
 *   — противоречивые результаты одной ревизии — конфликт (unknown), а не произвольный pass;
 *   — not-applicable требует основания;
 *   — агрегатор read-only: fail > stale > unknown > pass; pass только при полном покрытии.
 *
 * Совместимость: registerCheck/aggregateChecks остаются адаптерами прежнего вида.
 */
export const CHECK_STATUS = Object.freeze(['pass', 'fail', 'unknown', 'not-applicable']);
export const CHECK_RESULT = Object.freeze(['pass', 'fail', 'unknown', 'not-applicable', 'stale']);
export const REQUIREMENT_MODALITY = Object.freeze(['hard', 'preference', 'assumption']);
export const EVIDENCE_RESOLVER = Symbol('rita.evidenceResolver');

const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));
const nowIso = () => new Date().toISOString();
let seq = 0;
const id = (prefix) => `${prefix}-${(seq++).toString(36)}-${Math.random().toString(36).slice(2, 7)}`;
const modalityOf = (m) => (REQUIREMENT_MODALITY.includes(m) ? m : 'hard');

function normalizeRequirement(r, index) {
  return { id: r.id ?? id('req'), name: r.name ?? r.id ?? `требование-${index + 1}`, value: r.value ?? null, unit: r.unit ?? null, modality: modalityOf(r.modality), note: r.note ?? r.text ?? null, source: copy(r.source ?? null) };
}

function normalizeVariant(v, index) {
  return { ...v, id: v.id ?? `v${index + 1}`, name: v.name ?? `вариант ${index + 1}`, documentRevision: Number.isInteger(v.documentRevision) ? v.documentRevision : 1 };
}

const obKey = (requirementId, variantId) => `ob:${requirementId}:${variantId ?? 'all'}`;

/** План обязательных проверок: каждому hard-требованию и варианту — обязательство. */
export function planObligations(intent) {
  const variants = intent.variants ?? [];
  for (const req of intent.requirements ?? []) {
    if (req.modality !== 'hard') continue;
    if (variants.length) {
      // варианты есть — обязательства по каждому; глобальное ('all') больше не нужно
      intent.obligations = (intent.obligations ?? []).filter((o) => !(o.requirementId === req.id && o.variantId == null && !intent.checks?.some((a) => a.obligationId === o.id)));
      for (const v of variants) {
        const oid = obKey(req.id, v.id);
        if (!intent.obligations.some((o) => o.id === oid)) intent.obligations.push({ id: oid, requirementId: req.id, variantId: v.id, mandatory: true, method: null, applicability: 'required' });
      }
    } else {
      const oid = obKey(req.id, null);
      if (!intent.obligations.some((o) => o.id === oid)) intent.obligations.push({ id: oid, requirementId: req.id, variantId: null, mandatory: true, method: null, applicability: 'required' });
    }
  }
  return intent.obligations;
}

/** Создаёт состояние проекта (v2) и планирует обязательства по hard-требованиям. */
export function createProjectIntent(input = {}) {
  const raw = typeof input === 'string' ? { text: input } : (input ?? {});
  const intent = {
    schemaVersion: 2,
    id: raw.id ?? id('project'),
    text: raw.text ?? raw.goal ?? '',
    requirements: (raw.requirements ?? []).map(normalizeRequirement),
    obligations: [...(raw.obligations ?? [])],
    checks: [], // попытки проверок (attempts) — неизменяемая история
    assumptions: [...(raw.assumptions ?? [])],
    architecture: { nodes: [...(raw.architecture?.nodes ?? [])], edges: [...(raw.architecture?.edges ?? [])] },
    steps: [...(raw.steps ?? [])],
    variants: (raw.variants ?? []).map(normalizeVariant),
    decisions: [...(raw.decisions ?? [])],
    openQuestions: [...(raw.openQuestions ?? [])],
    knowledgeVersion: raw.knowledgeVersion ?? null,
    requirementsRevision: Number.isInteger(raw.requirementsRevision) ? raw.requirementsRevision : 1,
    revisionLog: [...(raw.revisionLog ?? [])],
  };
  planObligations(intent);
  return intent;
}

/** Одна операция изменения требования: повышает ревизию и пересобирает план обязательств. */
export function upsertRequirement(intent, requirement) {
  const entry = normalizeRequirement(requirement, (intent.requirements ?? []).length);
  const existing = intent.requirements.findIndex((r) => r.id === entry.id);
  if (existing >= 0) intent.requirements[existing] = entry; else intent.requirements.push(entry);
  intent.requirementsRevision = (intent.requirementsRevision ?? 1) + 1;
  intent.revisionLog.push({ rev: intent.requirementsRevision, kind: 'requirements', note: requirement?.note ?? `требование ${entry.name}`, at: nowIso() });
  planObligations(intent);
  return entry;
}

/** Совместимый алиас: добавление требования = upsert (с повышением ревизии). */
export function addRequirement(intent, requirement) {
  return upsertRequirement(intent, requirement);
}

/** Добавляет вариант и планирует для него обязательства по уже известным hard-требованиям. */
export function addVariant(intent, variant) {
  const entry = normalizeVariant(variant, (intent.variants ?? []).length);
  (intent.variants ??= []).push(entry);
  planObligations(intent);
  return entry;
}

export function bumpRequirementsRevision(intent, note = null) {
  intent.requirementsRevision = (intent.requirementsRevision ?? 1) + 1;
  (intent.revisionLog ??= []).push({ rev: intent.requirementsRevision, kind: 'requirements', note, at: nowIso() });
  planObligations(intent);
  return intent;
}

export function bumpDocumentRevision(intent, variantId, note = null) {
  let variant = (intent.variants ?? []).find((v) => v.id === variantId);
  if (!variant) { variant = addVariant(intent, { id: variantId }); }
  variant.documentRevision = (variant.documentRevision ?? 1) + 1;
  (intent.revisionLog ??= []).push({ rev: variant.documentRevision, kind: 'document', variantId, note, at: nowIso() });
  return intent;
}

/** Точное совпадение ревизий: старая или «из будущего» — устарела. */
export function isStale(check, intent = {}) {
  const reqRev = intent.requirementsRevision ?? 1;
  if (check.requirementsRevision != null && check.requirementsRevision !== reqRev) return true;
  if (intent.knowledgeVersion != null && check.knowledgeVersion !== intent.knowledgeVersion) return true;
  if (intent.knowledgeVersion == null && check.knowledgeVersion != null) return true;
  if (check.variantId != null) {
    const variant = (intent.variants ?? []).find((v) => v.id === check.variantId);
    if (!variant) return true;
    if (check.documentRevision != null && check.documentRevision !== (variant.documentRevision ?? 1)) return true;
  }
  return false;
}

/** Актуальный результат одной попытки; любое расхождение ревизий, включая неприменимость, устаревает. */
export function checkResult(check, intent = {}) {
  const result = isStale(check, intent) ? 'stale' : check.status;
  return { ...check, result, stale: result === 'stale' };
}

/** Разрешает ссылку на доказательство: попытка существует, статус pass, та же ревизия/контекст. */
export function resolveEvidence(intent, ref, expected = null) {
  const expectedRequirements = new Set(expected?.requirementIds ?? []);
  const expectedVariant = expected?.variantId ?? expected?.targetRef?.variantId ?? null;
  const expectedRevision = expected?.documentRevision ?? expected?.targetRef?.revision ?? null;
  const matches = (attempt) => {
    if (expectedRequirements.size && !expectedRequirements.has(attempt.requirementId)) return { status: 'foreign', ref };
    if (expectedVariant != null && attempt.variantId !== expectedVariant) return { status: 'foreign', ref };
    if (expected?.targetRef?.entityId != null && attempt.targetRef?.entityId !== expected.targetRef.entityId) return { status: 'foreign', ref };
    if (expected?.contextId != null && attempt.contextId !== expected.contextId) return { status: 'foreign', ref };
    if (expected?.method != null && attempt.method !== expected.method) return { status: 'foreign', ref };
    if (expected?.requirementsRevision != null && attempt.requirementsRevision !== expected.requirementsRevision) return { status: 'stale', ref };
    if (expectedRevision != null && attempt.documentRevision !== expectedRevision) return { status: 'stale', ref };
    return null;
  };
  if (typeof ref === 'string') {
    const attempt = (intent?.checks ?? []).find((a) => a.id === ref);
    if (!attempt) return { status: 'missing', ref };
    const mismatch = matches(attempt);
    if (mismatch) return mismatch;
    const eff = checkResult(attempt, intent);
    return { status: eff.result === 'pass' ? 'pass' : eff.result, ref, attempt };
  }
  const attempt = (intent?.checks ?? []).find((a) => a.id === ref?.id);
  if (!attempt) return { status: 'missing', ref };
  if (ref?.requirementId && attempt.requirementId !== ref.requirementId) return { status: 'foreign', ref };
  if (ref?.variantId != null && attempt.variantId != null && attempt.variantId !== ref.variantId) return { status: 'foreign', ref };
  if (ref?.requirementsRevision != null && attempt.requirementsRevision !== ref.requirementsRevision) return { status: 'stale', ref };
  if (ref?.documentRevision != null && attempt.documentRevision !== ref.documentRevision) return { status: 'stale', ref };
  const mismatch = matches(attempt);
  if (mismatch) return mismatch;
  const eff = checkResult(attempt, intent);
  return { status: eff.result === 'pass' ? 'pass' : eff.result, ref, attempt };
}

/** Доверенный resolver для ревью: он может вернуть только попытку из данного ProjectIntent. */
export function createEvidenceResolver(intent) {
  const resolver = (ref, expected = null) => resolveEvidence(intent, ref, expected);
  Object.defineProperty(resolver, EVIDENCE_RESOLVER, { value: intent, enumerable: false });
  return resolver;
}

export function isEvidenceResolver(resolver) {
  return typeof resolver === 'function' && resolver[EVIDENCE_RESOLVER] != null;
}

/**
 * Регистрирует попытку проверки (attempt). Требует существующего проекта/варианта/обязательства или создаёт
 * обязательство по requirementId; строго проверяет ревизии; хранит неизменяемую историю.
 */
export function registerCheckAttempt(intent, check) {
  if (!CHECK_STATUS.includes(check.status)) throw new Error(`Неизвестный статус проверки «${check.status}».`);
  const suppliedObligation = check.obligationId ? (intent.obligations ?? []).find((o) => o.id === check.obligationId) : null;
  if (check.obligationId && !suppliedObligation) throw new Error(`Неизвестное обязательство «${check.obligationId}».`);
  const variantId = check.variantId ?? suppliedObligation?.variantId ?? null;
  if (variantId != null && !(intent.variants ?? []).some((v) => v.id === variantId)) throw new Error(`Неизвестный вариант «${variantId}».`);
  const requirementId = check.requirementId ?? suppliedObligation?.requirementId ?? null;
  if (requirementId != null && !(intent.requirements ?? []).some((r) => r.id === requirementId)) throw new Error(`Неизвестное требование «${requirementId}».`);
  if (!requirementId && !check.obligationId && !check.id && !check.method) throw new Error('Проверке нужен id, method, requirementId или obligationId.');
  const oid = check.obligationId ?? (requirementId ? obKey(requirementId, variantId) : `sys:${variantId ?? 'all'}:${check.id ?? check.method}`);
  let obligation = intent.obligations.find((o) => o.id === oid);
  if (!obligation) { obligation = { id: oid, requirementId, variantId, mandatory: check.mandatory !== false, method: check.method ?? null, applicability: 'required' }; intent.obligations.push(obligation); }
  if (obligation.requirementId !== requirementId || obligation.variantId !== variantId) throw new Error(`Попытка не соответствует обязательству «${oid}».`);
  if (obligation.method != null && check.method != null && obligation.method !== check.method) throw new Error(`Метод проверки не соответствует обязательству «${oid}».`);
  const variant = (intent.variants ?? []).find((v) => v.id === variantId);
  const reqRev = check.requirementsRevision ?? (intent.requirementsRevision ?? 1);
  if (reqRev !== (intent.requirementsRevision ?? 1)) throw new Error(`Попытка относится к ревизии ТЗ ${reqRev}, текущая ${intent.requirementsRevision}.`);
  const docRev = check.documentRevision ?? (variant ? (variant.documentRevision ?? 1) : null);
  if (variant && docRev !== (variant.documentRevision ?? 1)) throw new Error(`Попытка относится к ревизии документа ${docRev}, текущая ${variant.documentRevision}.`);
  const entry = {
    id: check.id ?? id('check'), obligationId: oid, requirementId, variantId, attemptSequence: (intent.checks ?? []).length + 1,
    requirementsRevision: reqRev, documentRevision: docRev, knowledgeVersion: check.knowledgeVersion ?? intent.knowledgeVersion ?? null,
    method: check.method ?? obligation.method ?? null, scope: check.scope ?? obligation.scope ?? null, status: check.status,
    mandatory: check.mandatory ?? obligation.mandatory !== false,
    inputs: copy(check.inputs ?? {}), outputs: copy(check.outputs ?? {}), limit: check.limit ?? null, assumptions: [...(check.assumptions ?? [])],
    applicabilityReason: check.applicabilityReason ?? null, targetRef: copy(check.targetRef ?? null), contextId: check.contextId ?? null,
    source: check.source ?? null, note: check.note ?? null, at: check.at ?? nowIso(),
  };
  (intent.checks ??= []).push(entry);
  return entry;
}

/** Совместимый адаптер прежнего API: проверка → попытка (создаёт обязательство по requirementId/id). */
export function registerCheck(intent, check) {
  return registerCheckAttempt(intent, check);
}

/**
 * Агрегатор приёмки (read-only). Для каждого hard-требования — покрытие; для каждого обязательства — активная
 * попытка нужной ревизии. Нет плана/результата, конфликт, устаревание, неприменимость без основания → не pass.
 */
export function aggregateChecks(intent, { variantId = null } = {}) {
  const reqRev = intent.requirementsRevision ?? 1;
  if (variantId != null && !(intent.variants ?? []).some((v) => v.id === variantId)) {
    return {
      variantId, status: 'unknown',
      checks: [{ id: `missing-variant:${variantId}`, requirementId: null, variantId, method: null, mandatory: true, status: 'unknown', result: 'unknown', reason: `неизвестный вариант «${variantId}»`, missing: true }],
      blocking: [{ id: `missing-variant:${variantId}`, requirementId: null, result: 'unknown', reason: `неизвестный вариант «${variantId}»` }],
      counts: { total: 1, applicable: 1, mandatory: 1, passed: 0 },
    };
  }
  const relevantObl = (intent.obligations ?? []).filter((o) => variantId == null || o.variantId == null || o.variantId === variantId);
  const evaluations = [];
  for (const req of (intent.requirements ?? []).filter((r) => r.modality === 'hard')) {
    if (!relevantObl.some((o) => o.requirementId === req.id)) evaluations.push({ id: `missing:${req.id}`, requirementId: req.id, result: 'unknown', mandatory: true, missing: true, reason: `нет плана проверки требования «${req.name ?? req.id}»` });
  }
  for (const ob of relevantObl) {
    const variant = (intent.variants ?? []).find((v) => v.id === ob.variantId);
    const docRev = variant ? (variant.documentRevision ?? 1) : null;
    const attempts = (intent.checks ?? []).filter((a) => a.obligationId === ob.id && a.requirementId === (ob.requirementId ?? null) && a.variantId === (ob.variantId ?? null));
    const exact = attempts.filter((a) => a.requirementsRevision === reqRev && (ob.variantId == null || a.documentRevision === docRev));
    const statuses = [...new Set(exact.map((a) => a.status))];
    let result, reason = null;
    if (!attempts.length) { result = 'unknown'; reason = 'нет результата проверки'; }
    else if (!exact.length) { result = 'stale'; reason = 'результат относится к прошлой ревизии'; }
    else if (statuses.length > 1) { result = 'unknown'; reason = 'противоречивые результаты на одной ревизии'; }
    else if (statuses[0] === 'not-applicable' && !exact.some((a) => a.note || a.applicabilityReason)) { result = 'unknown'; reason = 'неприменимость без основания'; }
    else result = statuses[0];
    evaluations.push({ id: ob.id, obligationId: ob.id, requirementId: ob.requirementId ?? null, method: ob.method ?? null, result, mandatory: ob.mandatory !== false, reason });
  }
  const applicable = evaluations.filter((e) => e.result !== 'not-applicable');
  const mandatory = applicable.filter((e) => e.mandatory);
  const blocking = mandatory.filter((e) => e.result !== 'pass');
  let status;
  if (blocking.some((e) => e.result === 'fail')) status = 'fail';
  else if (blocking.some((e) => e.result === 'stale')) status = 'stale';
  else if (blocking.length) status = 'unknown';
  else if (!mandatory.length) status = 'unknown';
  else status = 'pass';
  return {
    variantId, status,
    checks: evaluations.map((e) => ({ id: e.id, requirementId: e.requirementId, variantId: variantId ?? null, method: e.method, mandatory: e.mandatory, status: e.result, result: e.result, reason: e.reason, missing: !!e.missing })),
    blocking: blocking.map((e) => ({ id: e.id, requirementId: e.requirementId, result: e.result, reason: e.reason })),
    counts: { total: evaluations.length, applicable: applicable.length, mandatory: mandatory.length, passed: mandatory.filter((e) => e.result === 'pass').length },
  };
}

/** Совместимый алиас агрегатора. */
export function evaluateAcceptance(intent, opts = {}) {
  return aggregateChecks(intent, opts);
}

export function isAcceptable(intent, { variantId = null } = {}) {
  return aggregateChecks(intent, { variantId }).status === 'pass';
}

/** Честный выбор: только вариант с актуальным полным покрытием; иначе bestAttempt с диагнозом. */
export function decide(intent, ctx = {}) {
  const candidates = (ctx.candidates ?? intent.variants ?? []).map((v) => ({ ...copy(v) }));
  const rank = typeof ctx.rank === 'function' ? ctx.rank : () => 0;
  const evaluated = candidates.map((variant) => ({ variant, checks: aggregateChecks(intent, { variantId: variant.id }), objectives: copy(ctx.objectives ? ctx.objectives(variant) : variant.objectives ?? null) }));
  const acceptable = evaluated.filter((e) => e.checks.status === 'pass');
  const chosen = acceptable.length ? [...acceptable].sort((a, b) => rank(a, b))[0] : null;
  const bestAttempt = evaluated.length ? [...evaluated].sort((a, b) => rank(a, b))[0] : null;
  const decision = {
    id: id('decision'), at: nowIso(), author: ctx.author ?? 'rita', confirmedBy: ctx.confirmedBy ?? null, requirementsRevision: intent.requirementsRevision ?? 1,
    selected: chosen ? { variantId: chosen.variant.id, documentRevision: chosen.variant.documentRevision ?? null, checks: chosen.checks.checks.map((c) => ({ id: c.id, result: c.result })) } : null,
    bestAttempt: chosen ? null : bestAttempt ? { variantId: bestAttempt.variant.id, status: bestAttempt.checks.status, blocking: bestAttempt.checks.blocking } : null,
    rationale: rationaleFor(chosen, bestAttempt), criteria: copy(ctx.criteria ?? null),
  };
  if (ctx.record !== false) (intent.decisions ??= []).push(decision);
  return decision;
}

function rationaleFor(chosen, bestAttempt) {
  if (chosen) return `Выбран вариант «${chosen.variant.name ?? chosen.variant.id}»: все обязательные проверки актуальны и проходят.`;
  if (bestAttempt) return `Допустимого варианта нет. Ближайший — «${bestAttempt.variant.name ?? bestAttempt.variant.id}» (статус «${bestAttempt.checks.status}»): ${bestAttempt.checks.blocking.map((b) => b.reason).join('; ')}.`;
  return 'Вариантов для выбора нет.';
}

export function summarize(intent) {
  const req = intent.requirementsRevision ?? 1;
  const hard = (intent.requirements ?? []).filter((r) => r.modality === 'hard');
  const prefs = (intent.requirements ?? []).filter((r) => r.modality === 'preference');
  const assumed = (intent.requirements ?? []).filter((r) => r.modality === 'assumption');
  const parts = [`ТЗ ${intent.text ? `«${intent.text}»` : '(не задано)'}`, `ревизия требований ${req}`];
  if (hard.length) parts.push(`обязательно: ${hard.map((r) => r.name).join(', ')}`);
  if (prefs.length) parts.push(`желательно: ${prefs.map((r) => r.name).join(', ')}`);
  if (assumed.length) parts.push(`допущения: ${assumed.map((r) => r.name).join(', ')}`);
  parts.push(`вариантов: ${(intent.variants ?? []).length}, обязательств: ${(intent.obligations ?? []).length}, попыток: ${(intent.checks ?? []).length}`);
  parts.push(`приёмка: ${aggregateChecks(intent, { variantId: null }).status}`);
  const decisions = intent.decisions ?? [];
  if (decisions.length) parts.push(`последнее решение: ${decisions[decisions.length - 1].rationale}`);
  return parts.join('; ');
}
