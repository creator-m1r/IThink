// N3 (аудит 26/27): асинхронный возобновляемый цикл исследования и конфликты журнала.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createResearch, addHypothesis, researchSummary } from '../../Rita/js/rita-experiment.mjs';
import { runNight, runResearch } from '../../Rita/js/rita-coordinator.mjs';
import { createJournal, appendEvent, checkpoint, verify } from '../../Rita/js/rita-journal.mjs';

const researchWith = (n = 2) => {
  const r = createResearch({ goal: 'рама' });
  for (let i = 0; i < n; i++) addHypothesis(r, { text: `гипотеза ${i + 1}`, priority: i + 1, expectedEffect: { metric: 'deflectionMm', direction: 'min' } });
  return r;
};

test('A-07: runNight при нулевом бюджете и незакрытых гипотезах — partial, не completed', () => {
  const research = researchWith(1);
  const r = runNight(research, { budget: { maxExperiments: 0 }, execute: () => ({ matched: true, evidence: { deflectionMm: 1 } }) });
  assert.equal(r.status, 'partial');
  assert.equal(r.summary.proposed, 1);
});

test('N3: runResearch ждёт асинхронный execute и корректно завершает', async () => {
  const research = researchWith(2);
  const state = { research, budget: { maxExperiments: 10, deadlineMs: Infinity } };
  let calls = 0;
  const out = await runResearch(state, { execute: async (next) => { await new Promise((res) => setTimeout(res, 20)); calls++; return { matched: true, evidence: { deflectionMm: 0.8 }, verified: true }; } });
  assert.equal(calls, 2, 'async execute дождались для каждой гипотезы');
  assert.equal(out.status, 'completed');
  assert.equal(out.research.hypotheses.filter((h) => h.status === 'supported-within-scope').length, 2);
  assert.equal(state.budget.spent, 2);
  assert.equal(verify(out.journal), true);
});

test('N3: runResearch при нулевом бюджете — partial, state и статус согласованы', async () => {
  const research = researchWith(1);
  const state = { research, budget: { maxExperiments: 0, deadlineMs: Infinity } };
  const out = await runResearch(state, { execute: () => ({ matched: true }) });
  assert.equal(out.status, 'partial');
  assert.equal(state.status, 'partial');
  assert.equal(out.state.phase, 'done');
  assert.equal(out.runs, 0);
});

test('N3: AbortSignal до исполнения — cancelled, ничего не построено', async () => {
  const research = researchWith(2);
  const state = { research, budget: { maxExperiments: 10, deadlineMs: Infinity } };
  const controller = new AbortController();
  controller.abort();
  const out = await runResearch(state, { execute: () => ({ matched: true }), signal: controller.signal });
  assert.equal(out.status, 'cancelled');
  assert.equal(state.budget.spent, 0);
});

test('N3: ошибка исполнителя — failed с причиной', async () => {
  const research = researchWith(1);
  const state = { research, budget: {} };
  const out = await runResearch(state, { execute: async () => { throw new Error('сбой расчёта'); } });
  assert.equal(out.status, 'failed');
  assert.match(out.error, /сбой расчёта/);
});

test('N3: состояние сериализуемо (нет функций) и checkpoint сохраняет полный план', async () => {
  const research = researchWith(1);
  const state = { research, budget: { maxExperiments: 10, deadlineMs: Infinity } };
  const out = await runResearch(state, { execute: () => ({ matched: false, evidence: { deflectionMm: 5 } }) });
  assert.doesNotThrow(() => JSON.stringify(out.state));
  const cp = out.journal.checkpoints.at(-1);
  assert.ok(cp.state.research.hypotheses.length === 1, 'в checkpoint — полный план гипотез, а не только сводка');
});

test('журнал: повтор ключа с другим содержимым — конфликт; checkpoint на той же seq с другим state — конфликт', () => {
  const j = createJournal();
  appendEvent(j, { id: 'step-1', type: 'experiment.planned', refs: { hypothesis: 'h1' } });
  assert.equal(appendEvent(j, { id: 'step-1', type: 'experiment.planned', refs: { hypothesis: 'h1' } }).seq, 1, 'тот же ключ и содержимое — идемпотентно');
  assert.throws(() => appendEvent(j, { id: 'step-1', type: 'experiment.completed', refs: { hypothesis: 'h1' } }), /конфликт/);
  const cp = checkpoint(j, { phase: 'search' });
  assert.equal(checkpoint(j, { phase: 'search' }).digest, cp.digest);
  assert.throws(() => checkpoint(j, { phase: 'done' }), /конфликт/);
});

test('журнал: пустой журнал не проходит проверку при ожидаемом доверенном хвосте', () => {
  const j = createJournal();
  j.trustedDigest = 'deadbeef';
  assert.equal(verify(j), false);
  appendEvent(j, { type: 'goal.recorded' });
  j.trustedDigest = j.events[0].digest;
  assert.equal(verify(j), true);
});
