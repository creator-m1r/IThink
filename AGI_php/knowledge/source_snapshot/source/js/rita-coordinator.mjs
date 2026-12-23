/**
 * Рита — координатор исследования (ночной исполнитель, R3; асинхронный возобновляемый цикл — аудит 26/27, N3).
 *
 * Связывает исследовательский цикл (rita-experiment) с журналом (rita-journal), ревью и реестром доказательств.
 * Координатор не объявляет факт сам: план опыта и резерв бюджета фиксируются ДО исполнения, результат
 * записывается после; отрицательные исходы сохраняются. Побочные действия и ожидание исполнителя — async;
 * Promise не передаётся в recordExperimentResult как готовый объект.
 *
 *   runNight(research, env)      — синхронный короткий прогон (совместимость; status учитывает остаток гипотез).
 *   runResearch(state, env)      — асинхронный возобновляемый цикл: Serialize state (без функций), await
 *                                  execute, AbortSignal, checkpoints после устойчивых переходов.
 *     state: { schemaVersion, research, phase, status, budget:{maxExperiments,deadlineMs,spent,reserved}, startedAt, lastEventSeq }
 *     env:   { execute, journal, review, now, signal, onEvent, save, startMs }
 *     → { status, state, research, journal, blockedFindings, next, error?, runs }
 */
import { createJournal, appendEvent, checkpoint } from './rita-journal.mjs';
import { nextExperiment, planExperiment, recordExperimentResult, recordExperimentFailure, researchSummary } from './rita-experiment.mjs';
import { blockingFindings } from './rita-review.mjs';

const copy = (x) => (x == null ? null : JSON.parse(JSON.stringify(x)));

/** Сериализуемая часть состояния (без функций/объектов среды). */
function serializeState(state) {
  return { schemaVersion: state.schemaVersion, research: state.research, phase: state.phase, status: state.status, budget: state.budget, startedAt: state.startedAt, lastEventSeq: state.lastEventSeq ?? null, reason: state.reason ?? null };
}

export function runNight(research, env = {}) {
  const journal = env.journal ?? createJournal();
  const now = env.now ?? (() => Date.now());
  const start = env.startMs ?? now();
  const maxExperiments = env.budget?.maxExperiments ?? 24;
  const deadlineMs = env.budget?.deadlineMs ?? Infinity;
  const onEvent = env.onEvent ?? (() => {});
  const execute = env.execute;
  if (typeof execute !== 'function') throw new Error('Для запуска ночной работы нужен execute(next, exp, research).');

  appendEvent(journal, { id: 'research.start', type: 'goal.recorded', refs: { goal: research.goal } });
  let runs = 0;
  while (runs < maxExperiments && now() - start < deadlineMs) {
    const next = nextExperiment(research);
    if (!next) break;
    const exp = planExperiment(research, next.hypothesisId, next.protocol);
    appendEvent(journal, { id: `exp.${exp.id}`, type: 'experiment.planned', refs: { hypothesis: next.hypothesisId } });
    let outcome;
    try {
      outcome = execute(next, exp, research) ?? { matched: null };
      if (outcome && typeof outcome.then === 'function') throw new Error('runNight не поддерживает async execute; используйте runResearch.');
    }
    catch (err) { outcome = { matched: null, note: String(err?.message ?? err), verified: false }; }
    recordExperimentResult(research, exp.id, outcome);
    appendEvent(journal, { id: `res.${exp.id}`, type: 'experiment.completed', refs: { hypothesis: next.hypothesisId, matched: outcome?.matched ?? null } });
    onEvent({ type: 'experiment.completed', hypothesis: next.hypothesisId, matched: outcome?.matched ?? null });
    runs++;
  }

  const summary = researchSummary(research);
  checkpoint(journal, summary);
  appendEvent(journal, { id: 'research.finish', type: 'report.ready', refs: summary });
  const blockedFindings = env.review ? blockingFindings(env.review) : [];
  const next = nextExperiment(research);
  // исчерпанный бюджет/дедлайн при незакрытых гипотезах — partial, а не «готово»
  const unresolved = research.hypotheses.some((h) => ['proposed', 'testing', 'inconclusive'].includes(h.status));
  const status = blockedFindings.length || next || unresolved ? 'partial' : 'completed';
  research.state = status;
  return { status, runs, summary, journal, blockedFindings, next };
}

/**
 * Асинхронный возобновляемый исследовательский цикл. Ждёт execute, уважает AbortSignal, сохраняет
 * сериализуемое состояние и checkpoints, различает completed/partial/waiting/failed/cancelled.
 */
export async function runResearch(state, env = {}) {
  const execute = env.execute;
  if (typeof execute !== 'function') throw new Error('Нужен execute(next, exp, research).');
  const now = env.now ?? (() => Date.now());
  const signal = env.signal ?? { aborted: false };
  const journal = env.journal ?? createJournal();
  const onEvent = env.onEvent ?? (() => {});
  if (!Number.isInteger(state.schemaVersion)) state.schemaVersion = 1;
  state.phase ??= 'intake';
  state.status ??= 'running';
  state.budget ??= { maxExperiments: 24, deadlineMs: Infinity, spent: 0, reserved: 0 };
  if (state.budget.spent == null) state.budget.spent = 0;
  if (state.budget.reserved == null) state.budget.reserved = 0;
  if (state.startedAt == null) state.startedAt = env.startMs ?? now();
  const research = state.research;
  const save = async (patch = {}) => {
    Object.assign(state, patch);
    if (env.store?.save) await env.store.save(serializeState(state));
  };
  const done = async (status, extra = {}) => {
    research.state = status;
    if (state.budget.reserved > 0) state.budget.reserved = 0;
    await save({ phase: 'done', status, ...('reason' in extra ? { reason: extra.reason } : {}) });
    appendEvent(journal, { id: `research.finish:${journal.events.length}`, type: 'report.ready', refs: { status, ...('error' in extra ? { error: extra.error } : {}) } });
    checkpoint(journal, serializeState(state));
    return { status, state, research, journal, blockedFindings: env.review ? blockingFindings(env.review) : [], next: nextExperiment(research), runs: state.budget.spent, ...extra };
  };
  const pending = () => nextExperiment(research) != null || research.hypotheses.some((h) => ['testing', 'inconclusive'].includes(h.status));

  appendEvent(journal, { id: `research.start:${research.id ?? 'r'}`, type: 'goal.recorded', refs: { goal: research.goal } });

  while (true) {
    if (signal.aborted) return done('cancelled', { reason: signal.reason ?? 'остановлено человеком' });
    if (state.budget.maxExperiments != null && state.budget.spent >= state.budget.maxExperiments) return done(pending() ? 'partial' : 'completed', pending() ? { reason: 'исчерпан бюджет вариантов' } : {});
    if ((state.budget.deadlineMs ?? Infinity) !== Infinity && now() - state.startedAt >= state.budget.deadlineMs) return done(pending() ? 'partial' : 'completed', pending() ? { reason: 'истёк срок' } : {});
    const next = nextExperiment(research);
    if (!next) return done(pending() ? 'partial' : 'completed', pending() ? { reason: 'остались неподтверждённые гипотезы' } : {});
    // план опыта и резерв бюджета ДО исполнения
    const exp = planExperiment(research, next.hypothesisId, next.protocol);
    state.budget.reserved += 1;
    appendEvent(journal, { id: `exp.plan:${exp.id}`, type: 'experiment.planned', refs: { hypothesis: next.hypothesisId } });
    await save({ phase: 'search' });
    let outcome;
    try { outcome = await execute(next, exp, research); }
    catch (err) {
      if (signal.aborted) return done('cancelled', { reason: err?.message ?? 'прервано' });
      recordExperimentFailure(research, exp.id, err?.message ?? err);
      state.budget.reserved = Math.max(0, state.budget.reserved - 1);
      appendEvent(journal, { id: `exp.failed:${exp.id}`, type: 'experiment.completed', refs: { hypothesis: next.hypothesisId, error: String(err?.message ?? err) } });
      await save({ phase: 'search' });
      return done('failed', { error: String(err?.message ?? err) });
    }
    if (signal.aborted) return done('cancelled', { reason: signal.reason ?? 'остановлено человеком' });
    if (outcome && outcome.error) {
      recordExperimentResult(research, exp.id, { matched: null, evidence: outcome.evidence ?? null, verified: false, note: String(outcome.error) });
      state.budget.spent += 1;
      state.budget.reserved = Math.max(0, state.budget.reserved - 1);
      appendEvent(journal, { id: `exp.failed:${exp.id}`, type: 'experiment.completed', refs: { hypothesis: next.hypothesisId, error: String(outcome.error) } });
      await save({ phase: 'search' });
      return done('failed', { error: String(outcome.error) });
    }
    recordExperimentResult(research, exp.id, outcome ?? { matched: null });
    state.budget.spent += 1;
    state.budget.reserved = Math.max(0, state.budget.reserved - 1);
    appendEvent(journal, { id: `exp.res:${exp.id}`, type: 'experiment.completed', refs: { hypothesis: next.hypothesisId, matched: outcome?.matched ?? null } });
    onEvent({ type: 'experiment.completed', hypothesis: next.hypothesisId, matched: outcome?.matched ?? null });
    await save({ phase: 'search' });
    checkpoint(journal, serializeState(state));
  }
}
