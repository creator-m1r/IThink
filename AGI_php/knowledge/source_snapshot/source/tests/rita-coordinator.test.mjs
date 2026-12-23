import test from 'node:test';
import assert from 'node:assert/strict';
import { createResearch, addHypothesis, researchSummary } from '../../Rita/js/rita-experiment.mjs';
import { createReview, addFinding } from '../../Rita/js/rita-review.mjs';
import { verify } from '../../Rita/js/rita-journal.mjs';
import { runNight } from '../../Rita/js/rita-coordinator.mjs';

test('ночной исполнитель: гипотезы → опыты → выводы → checkpoint и журнал', () => {
  const research = createResearch({ goal: 'снизить массу рамы' });
  addHypothesis(research, { text: 'раскос уменьшит прогиб', priority: 2, expectedEffect: { metric: 'deflectionMm', direction: 'min' } });
  addHypothesis(research, { text: 'выше профиль', priority: 4, expectedEffect: { metric: 'deflectionMm', direction: 'min' } });
  const executed = [];
   const result = runNight(research, { budget: { maxExperiments: 2 }, execute: (next) => { executed.push(next.hypothesisId); return { matched: next.priority === 2, verified: true, evidence: { deflectionMm: next.priority === 2 ? 0.8 : 2.4 } }; } });
  assert.equal(result.runs, 2);
  assert.equal(result.status, 'completed');
  assert.equal(executed.length, 2);
  assert.equal(result.summary.supported, 1);
  assert.equal(result.summary.refuted, 1);
  assert.equal(verify(result.journal), true);
  assert.ok(result.journal.checkpoints.length > 0);
});

test('останавливается по дедлайну и по исчерпанию гипотез', () => {
  const research = createResearch({ goal: 'x' });
  addHypothesis(research, { text: 'a', priority: 1 });
  addHypothesis(research, { text: 'b', priority: 1 });
  // дедлайн уже прошёл — ни одного опыта
  const stopped = runNight(research, { budget: { deadlineMs: 0 }, now: () => 1000, startMs: 1000, execute: () => ({ matched: true }) });
  assert.equal(stopped.runs, 0);
  // без лимита — все гипотезы
  const all = runNight(research, { budget: { maxExperiments: 10 }, execute: () => ({ matched: true }) });
  assert.equal(all.runs, 2);
  assert.equal(all.next, null, 'гипотезы исчерпаны');
});

test('блокирующее замечание проверяющего не даёт «completed»', () => {
  const research = createResearch({ goal: 'рама' });
  addHypothesis(research, { text: 'раскос', priority: 2 });
  const review = createReview();
  addFinding(review, { severity: 'blocking', claim: 'не проверено кручение' });
  const result = runNight(research, { review, execute: () => ({ matched: true }) });
  assert.equal(result.status, 'partial');
  assert.equal(result.blockedFindings.length, 1);
});
