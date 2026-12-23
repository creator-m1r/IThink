/**
 * Рита — исследовательский цикл: паспорт, гипотезы, план опыта до результата, выводы (док 20 §5).
 *
 * Проверяемое продвижение, а не число действий. Гипотеза хранит формулировку, условия, ожидаемый
 * наблюдаемый эффект и способ опровержения. План опыта фиксируется ДО получения результата; результат
 * классифицирует гипотезу: supported-within-scope | refuted | inconclusive. Отрицательный результат —
 * полезный исход: он закрывает гипотезу и уменьшает повторение ошибок.
 *
 *   createResearch(input)          — паспорт: цель, критерии, автономия, бюджет, стоп, отчёт.
 *   addHypothesis(research, h)     — гипотеза (приоритет 1…6).
 *   planExperiment(research, hId)  — план опыта (изменяемое, удерживаемое, метрики, допуски, seed).
 *   recordExperimentResult(...)    — результат → supported-within-scope / refuted / inconclusive.
 *   nextExperiment(research)       — следующий опыт по приоритету, без повтора отвергнутого.
 */
export const HYPOTHESIS_STATUS = Object.freeze(['proposed', 'testing', 'supported-within-scope', 'refuted', 'inconclusive', 'superseded']);
export const EXPERIMENT_STATUS = Object.freeze(['planned', 'running', 'completed', 'failed']);
export const RESEARCH_STATUS = Object.freeze(['running', 'waiting', 'paused', 'completed', 'partial', 'failed', 'cancelled']);

const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));
const nowIso = () => new Date().toISOString();
let seq = 0;
const id = (prefix) => `${prefix}-${(seq++).toString(36)}-${Math.random().toString(36).slice(2, 7)}`;

const PRIORITY_REASON = {
  1: 'закрыть противоречие, блокирующее обязательный критерий',
  2: 'проверить наиболее влияющее допущение дешёвым опытом',
  3: 'отсеять заведомо плохие варианты аналитически',
  4: 'рассчитать лучшие и принципиально разные схемы точнее',
  5: 'проверить устойчивость решения к диапазону параметров',
  6: 'остановить повторение неудачи; сменить гипотезу или запросить данные',
};

/** Паспорт исследования: цель, критерии, границы самостоятельности, бюджет и условия остановки. */
export function createResearch(input = {}) {
  const criteria = (input.criteria ?? []).map((c, i) => ({ id: c.id ?? `criteria-${i + 1}`, kind: c.kind === 'objective' ? 'objective' : 'hard', ...copy(c) }));
  return {
    id: input.id ?? id('research'),
    goal: input.goal ?? '',
    contextRef: copy(input.contextRef ?? null),
    criteria,
    autonomy: { allowed: [...(input.autonomy?.allowed ?? [])], externalPublication: input.autonomy?.externalPublication ?? false, modifyAcceptedProject: input.autonomy?.modifyAcceptedProject ?? false, missingData: input.autonomy?.missingData ?? 'branch-or-wait' },
    budget: { ...(input.budget ?? {}) },
    stop: { ...(input.stop ?? {}) },
    report: { includeNegativeResults: input.report?.includeNegativeResults ?? true, includeReproduction: input.report?.includeReproduction ?? true },
    hypotheses: [],
    experiments: [],
    state: 'running',
    at: nowIso(),
  };
}

/** Гипотеза: формулировка, условия, ожидаемый эффект и способ опровержения (план фиксируется до результата). */
export function addHypothesis(research, { text, priority = 4, conditions = [], expectedEffect = null, refutation = null, alternatives = [], priorKnowledge = null }) {
  const h = { id: id('hyp'), text, priority: Number.isFinite(priority) ? priority : 4, conditions: [...conditions], expectedEffect: copy(expectedEffect), refutation, alternatives: [...alternatives], priorKnowledge: copy(priorKnowledge), status: 'proposed', at: nowIso() };
  research.hypotheses.push(h);
  return h;
}

/** План опыта: изменяемое/удерживаемое/метрики/контроль/допуски/seed — до результата. */
export function planExperiment(research, hypothesisId, protocol = {}) {
  const hyp = research.hypotheses.find((h) => h.id === hypothesisId);
  if (!hyp) throw new Error(`Гипотеза «${hypothesisId}» не найдена.`);
  if (research.experiments.some((e) => e.hypothesisId === hypothesisId && e.status !== 'failed')) throw new Error(`Для гипотезы «${hypothesisId}» опыт уже запланирован.`);
  const exp = { id: id('exp'), hypothesisId, protocol: { changed: [...(protocol.changed ?? [])], held: [...(protocol.held ?? [])], metrics: [...(protocol.metrics ?? [])], control: protocol.control ?? null, tolerances: copy(protocol.tolerances ?? {}), seed: protocol.seed ?? null, method: protocol.method ?? null, methodVersion: protocol.methodVersion ?? null, budget: protocol.budget ?? null }, status: 'planned', result: null, at: nowIso() };
  hyp.status = 'testing';
  research.experiments.push(exp);
  return exp;
}

/**
 * Результат опыта классифицирует гипотезу. matched — наблюдение исполнителя, не доказательство:
 * supported требуется только при наличии evidence и непустого плана опыта (метрики/изменяемое/удерживаемое).
 * matched — заявление исполнителя; verified — разрешение проверяющего, а не синоним matched.
 */
export function recordExperimentResult(research, experimentId, { matched = null, evidence = null, verified = false, note = null } = {}) {
  const exp = research.experiments.find((e) => e.id === experimentId);
  if (!exp) throw new Error(`Опыт «${experimentId}» не найден.`);
  if (exp.status === 'completed') throw new Error(`Опыт «${experimentId}» уже завершён.`);
  const hyp = research.hypotheses.find((h) => h.id === exp.hypothesisId);
  const hasEvidence = evidence != null && typeof evidence === 'object' && !Array.isArray(evidence) && Object.keys(evidence).length > 0;
  const p = exp.protocol ?? {};
  const hasProtocol = ['metrics', 'changed', 'held'].some((k) => Array.isArray(p[k]) && p[k].length);
  const metricSpecs = Array.isArray(p.metrics) ? p.metrics : [];
  const metricValue = (spec) => {
    const key = typeof spec === 'string' ? spec : spec?.key ?? spec?.id ?? spec?.name;
    return { key, value: key && hasEvidence ? evidence[key] : undefined, spec: typeof spec === 'object' ? spec : {} };
  };
  const metricsValid = hasEvidence && metricSpecs.every((spec) => {
    const { value, spec: meta } = metricValue(spec);
    if (value === undefined || value === null) return false;
    if (meta.type === 'string') return typeof value === 'string' && value.length > 0;
    if (meta.type === 'boolean') return typeof value === 'boolean';
    return (typeof value === 'number' && Number.isFinite(value)) || typeof value === 'boolean';
  });
  const effect = hyp.expectedEffect;
  const observed = effect?.metric ? metricValue(effect.metric).value : undefined;
  let effectMatches = true;
  if (effect?.metric && typeof observed === 'number' && Number.isFinite(observed)) {
    if (effect.max != null) effectMatches = observed <= effect.max;
    if (effect.min != null) effectMatches = effectMatches && observed >= effect.min;
    if (effect.target != null) effectMatches = effectMatches && Math.abs(observed - effect.target) <= (effect.tolerance ?? 0);
  }
  const evidenceValid = hasEvidence && (metricSpecs.length === 0 || metricsValid);
  const independent = verified === true;
  let status;
  if (independent && evidenceValid && hasProtocol && (matched === false || effectMatches === false)) status = 'refuted';
  else if (independent && matched === true && evidenceValid && hasProtocol && effectMatches) status = 'supported-within-scope';
  else status = 'inconclusive';
  exp.status = 'completed';
  exp.result = { matched, evidence: copy(evidence), note, verified: independent, evidenceValid, effectMatches, at: nowIso() };
  hyp.status = status;
  return { experiment: exp, hypothesis: hyp };
}

/** Технический сбой исполнения: опыт не подтверждён, но его причина не теряется. */
export function recordExperimentFailure(research, experimentId, error) {
  const exp = research.experiments.find((e) => e.id === experimentId);
  if (!exp) throw new Error(`Опыт «${experimentId}» не найден.`);
  if (exp.status === 'completed' || exp.status === 'failed') throw new Error(`Опыт «${experimentId}» уже завершён.`);
  const hyp = research.hypotheses.find((h) => h.id === exp.hypothesisId);
  exp.status = 'failed';
  exp.result = { matched: null, evidence: null, verified: false, error: String(error ?? 'сбой исполнения'), at: nowIso() };
  if (hyp) hyp.status = 'inconclusive';
  return { experiment: exp, hypothesis: hyp };
}

/** Следующий опыт: наивысший приоритет среди предложенных и ещё не запланированных гипотез. */
export function nextExperiment(research) {
  const planned = new Set(research.experiments.map((e) => e.hypothesisId));
  const open = research.hypotheses.filter((h) => h.status === 'proposed' && !planned.has(h.id));
  if (!open.length) return null;
  open.sort((a, b) => (a.priority ?? 4) - (b.priority ?? 4));
  const best = open[0];
  const metric = best.expectedEffect?.metric;
  return { hypothesisId: best.id, priority: best.priority ?? 4, text: best.text, protocol: { metrics: metric ? [metric] : [] }, reason: PRIORITY_REASON[best.priority ?? 4] ?? 'проверить гипотезу' };
}

/** Сводка исследования: сколько подтверждено, опровергнуто, неизвестно. */
export function researchSummary(research) {
  const count = (s) => research.hypotheses.filter((h) => h.status === s).length;
  return {
    goal: research.goal,
    hypotheses: research.hypotheses.length,
    supported: count('supported-within-scope'),
    refuted: count('refuted'),
    inconclusive: count('inconclusive'),
    proposed: count('proposed'),
    state: research.state,
  };
}
