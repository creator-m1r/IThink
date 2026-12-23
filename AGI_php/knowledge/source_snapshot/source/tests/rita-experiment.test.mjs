import test from 'node:test';
import assert from 'node:assert/strict';
import { createResearch, addHypothesis, planExperiment, recordExperimentResult, nextExperiment, researchSummary, HYPOTHESIS_STATUS } from '../../Rita/js/rita-experiment.mjs';

test('паспорт исследования фиксирует цель, критерии и границы самостоятельности', () => {
  const r = createResearch({ goal: 'снизить массу рамы при заданном прогибе', criteria: [{ id: 'deflection', kind: 'hard' }, { id: 'mass', kind: 'objective' }] });
  assert.equal(r.goal, 'снизить массу рамы при заданном прогибе');
  assert.equal(r.criteria[0].kind, 'hard');
  assert.equal(r.criteria[1].kind, 'objective');
  assert.equal(r.autonomy.externalPublication, false);
  assert.equal(r.state, 'running');
});

test('план опыта фиксируется до результата; повторный план той же гипотезы запрещён', () => {
  const r = createResearch({ goal: 'проверить раскос' });
  const h = addHypothesis(r, { text: 'раскос уменьшит прогиб при меньшем приросте массы', priority: 2 });
  planExperiment(r, h.id, { changed: ['brace'], held: ['load'], metrics: ['deflectionMm', 'massKg'] });
  assert.equal(h.status, 'testing');
  assert.throws(() => planExperiment(r, h.id), /уже запланирован/);
});

test('результат классифицирует гипотезу: подтверждение, опровержение, неопределённость', () => {
  const r = createResearch({ goal: 'x' });
  const proto = { metrics: ['deflectionMm'] };
  const h1 = addHypothesis(r, { text: 'a' }); const e1 = planExperiment(r, h1.id, proto);
  const h2 = addHypothesis(r, { text: 'b' }); const e2 = planExperiment(r, h2.id, proto);
  const h3 = addHypothesis(r, { text: 'c' }); const e3 = planExperiment(r, h3.id, proto);
  recordExperimentResult(r, e1.id, { matched: true, evidence: { deflectionMm: 0.8 }, verified: true });
  recordExperimentResult(r, e2.id, { matched: false, evidence: { deflectionMm: 2.1 }, verified: true });
  recordExperimentResult(r, e3.id, { matched: null });
  assert.equal(h1.status, 'supported-within-scope');
  assert.equal(h2.status, 'refuted');
  assert.equal(h3.status, 'inconclusive');
  assert.throws(() => recordExperimentResult(r, e1.id, { matched: true }), /уже завершён/);
});

test('A-06: matched=true без свидетельства не подтверждает гипотезу', () => {
  const r = createResearch({ goal: 'x' });
  const h = addHypothesis(r, { text: 'без доказательства' });
  const e = planExperiment(r, h.id, { metrics: ['deflectionMm'] });
  recordExperimentResult(r, e.id, { matched: true });
  assert.equal(h.status, 'inconclusive', 'заявление исполнителя без evidence — не доказательство');
  // пустой протокол тоже не даёт supported
  const r2 = createResearch({ goal: 'x' });
  const h2 = addHypothesis(r2, { text: 'пустой план' });
  const e2 = planExperiment(r2, h2.id);
  recordExperimentResult(r2, e2.id, { matched: true, evidence: { x: 1 } });
  assert.equal(h2.status, 'inconclusive');
});

test('следующий опыт выбирается по приоритету и не повторяет отвергнутое', () => {
  const r = createResearch({ goal: 'рама' });
  const hLow = addHypothesis(r, { text: 'косметика', priority: 4 });
  const hHigh = addHypothesis(r, { text: 'обязательная проверка прогиба', priority: 1 });
  const hRefuted = addHypothesis(r, { text: 'отвергнутый раскос', priority: 2 });
  planExperiment(r, hRefuted.id, { metrics: ['deflectionMm'] });
  recordExperimentResult(r, r.experiments[0].id, { matched: false, evidence: { deflectionMm: 3 }, verified: true });
  const next = nextExperiment(r);
  assert.equal(next.hypothesisId, hHigh.id);
  assert.match(next.reason, /противоречие|обязательного критерия/);
  // после планирования высокого — следующий по приоритету
  planExperiment(r, hHigh.id);
  assert.equal(nextExperiment(r).hypothesisId, hLow.id);
  void hLow;
});

test('сводка считает подтверждённое и опровергнутое', () => {
  const r = createResearch({ goal: 'x' });
  addHypothesis(r, { text: 'a' });
  const s = researchSummary(r);
  assert.equal(s.hypotheses, 1);
  assert.equal(s.proposed, 1);
  assert.ok(HYPOTHESIS_STATUS.includes('refuted'));
});
