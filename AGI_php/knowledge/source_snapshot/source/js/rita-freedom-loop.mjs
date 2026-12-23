/**
 * Рита — исполнитель «Свободы»: связывает автомат сессии с наблюдателем, очередью возможностей и попытками.
 *
 * Это шов, который дергает кнопка «Свобода» в интерфейсе (или worker): каждый такт — наблюдение → выбор →
 * намерение → исполнение → независимая проверка. Детерминированная часть (статусы, приоритеты, отпечатки) —
 * в rita-session / rita-freedom / rita-observe / rita-review; здесь — их связывание и смена состояний.
 * improved (наблюдение) НЕ равно verified (успех): возможность становится verified только при verify === true.
 * Исчерпанная очередь переходит в генератор альтернатив (rita-alternatives), а не висит в working.
 *
 *   createFreedomLoop({ goal, budget, deadlineMs, now }) → { session, freedom, intent, review, lastResult, priorAttempts }
 *   freedomTick(loop, { intent, review, execute, verify, propose, signals }) → { state, selected, result, verified }
 */
import { createSession, startSession, advanceSession } from './rita-session.mjs';
import { createFreedom, selectOpportunity, createIntention, recordAttempt } from './rita-freedom.mjs';
import { observeProject, feedFreedom } from './rita-observe.mjs';
import { blockingFindings } from './rita-review.mjs';
import { proposeAlternatives, proposalToOpportunity } from './rita-alternatives.mjs';

export function createFreedomLoop({ goal = null, budget = null, deadlineMs = null, now = () => Date.now() } = {}) {
  return { session: startSession(createSession({ goal, budget, deadlineMs, now })), freedom: createFreedom(), intent: null, review: null, lastResult: null };
}

/**
 * Один такт. execute(opportunity, loop) → computed { improved, outcome?, note? }; verify(computed, opportunity) → true|false|null
 * (независимая проверка). propose({ intent, baseline, priorAttempts, budget }) → альтернативы при исчерпанной очереди.
 */
export function freedomTick(loop, { intent = null, review = null, execute = null, verify = null, propose = null, signals = {} } = {}) {
  const s = loop.session;
  if (intent) loop.intent = intent;
  if (review) loop.review = review;

  const opps = observeProject(loop.intent, loop.review);
  feedFreedom(loop.freedom, opps, { toolsAvailable: signals.toolsAvailable ?? true, verifyAvailable: signals.verifyAvailable ?? true, budgetAvailable: signals.budgetAvailable ?? true });
  // исчерпанная очередь: сгенерировать реальные альтернативы (не «висеть» в exploring)
  if (s.state === 'exploring' && typeof propose === 'function') {
    const baseline = signals.baseline ?? loop.lastResult?.baseline ?? null;
    const proposals = propose({ intent: loop.intent, baseline, priorAttempts: loop.freedom.attempts, budget: s.budget }) ?? [];
    feedFreedom(loop.freedom, proposals.map((p) => proposalToOpportunity(p, baseline)), { toolsAvailable: true, verifyAvailable: true, budgetAvailable: true });
  }
  const blocking = loop.review ? blockingFindings(loop.review) : [];
  const eligible = loop.freedom.opportunities.filter((o) => o.status === 'eligible');

  let selected = loop.freedom.opportunities.find((o) => o.status === 'selected') ?? null;
  if (s.state === 'selecting' && !selected) selected = selectOpportunity(loop.freedom);

  let result = null;
  if (s.state === 'working' && selected && typeof execute === 'function') {
    const intention = createIntention(loop.freedom, selected.id, { baseline: signals.baseline ?? loop.intent?.requirementsRevision ?? null, plan: selected.plan ?? null });
    intention.strategyId = selected.strategyId ?? null;
    let computed;
    try { computed = execute(selected, loop) ?? { improved: null }; }
    catch (err) { computed = { improved: false, error: String(err?.message ?? err), retryable: true }; }
    const verdict = typeof verify === 'function' ? verify(computed, selected) : null;
    recordAttempt(loop.freedom, intention.id, { computed, verified: verdict, fingerprint: selected.fingerprint, note: computed.note ?? computed.error ?? null, strategyId: selected.strategyId ?? null });
    result = { ...computed, verified: verdict };
    loop.lastResult = result;
  }

  // verified — только независимый вердикт; improved (наблюдение) само успех не подтверждает
  const verified = result ? (result.verified === true ? true : result.verified === false ? false : null) : (loop.lastResult?.verified ?? null);
  const deadlineReached = s.deadlineMs != null && s.startedAt != null && s.now() - s.startedAt >= s.deadlineMs;
  const budgetExhausted = s.budget?.maxAttempts != null && loop.freedom.attempts.length >= s.budget.maxAttempts;
  advanceSession(s, {
    ...signals,
    opportunities: eligible,
    blockingFindings: blocking,
    selected: selected?.id ?? null,
    noEligible: !eligible.length && !blocking.length,
    workingDone: result != null,
    verified,
    retriesLeft: verified === false,
    deadlineReached,
    budgetExhausted,
  });
  return { state: s.state, selected: selected?.id ?? null, result, verified };
}
