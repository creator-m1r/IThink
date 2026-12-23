// N8 (аудит 26/27, §11): проверяемая исследовательская ночь на настоящем B-Rep.
// Верстак под нагрузкой: две реальные конструкции (тонкая не проходит — отклонена, толстая проходит),
// независимый расчёт как доказательство, честный partial при бюджете, никакого ложного pass при смене ТЗ.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { evaluateVariant } from '../../Rita/js/rita-auto.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { dryRunPlan, describeModel } from '../../src/brep/ai/llm.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { createResearch, addHypothesis } from '../../Rita/js/rita-experiment.mjs';
import { runResearch } from '../../Rita/js/rita-coordinator.mjs';
import { createProjectIntent, addVariant, addRequirement, registerCheck, bumpRequirementsRevision, aggregateChecks, decide } from '../../Rita/js/rita-project.mjs';
import { evidenceReport, reportSummary } from '../../Rita/js/rita-report.mjs';

const TEXT = 'Верстак 2400×700, стальная столешница, выдержит нагрузку 1000 кг';

function realEnv() {
  const rita = createRita(loadSnapshot());
  const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
  return { rita, prepare, dryRun: dryRunPlan, describe: describeModel };
}

test('N8: ночь на B-Rep — две конструкции, отклонённая гипотеза, доказательства', async () => {
  const env = realEnv();
  const research = createResearch({ goal: TEXT });
  // Две гипотезы-стратегии (сечение): тонкая и толстая.
  const thin = addHypothesis(research, { text: 'тонкая столешница 20 мм', priority: 1, expectedEffect: { metric: 'deflectionMm', direction: 'min' } });
  thin.plan = { t: 20 };
  const thick = addHypothesis(research, { text: 'толстая столешница 50 мм', priority: 2, expectedEffect: { metric: 'deflectionMm', direction: 'min' } });
  thick.plan = { t: 50 };

  const builds = [];
  const execute = async (next) => {
    const h = research.hypotheses.find((x) => x.id === next.hypothesisId);
    const v = await evaluateVariant(TEXT, { over: { t: h.plan.t } }, env);
    const structural = v.metrics?.structural ?? null;
    builds.push({ t: h.plan.t, ok: v.ok, feasible: v.feasible, deflectionMm: structural?.deflectionMm ?? null });
    // независимое доказательство — реальный расчёт ядра, а не заявление модели
    return { matched: v.ok && v.feasible === true, verified: true, evidence: { feasible: v.feasible, deflectionMm: structural?.deflectionMm ?? null, t: h.plan.t } };
  };

  const out = await runResearch({ research, budget: { maxExperiments: 10, deadlineMs: Infinity } }, { execute });
  assert.equal(out.status, 'completed');
  assert.equal(builds.length, 2, 'две реальные постройки на ядре');
  const refuted = builds.find((b) => b.feasible === false);
  const supported = builds.find((b) => b.feasible === true);
  assert.ok(refuted && supported, 'одна схема не проходит, другая проходит');
  assert.equal(research.hypotheses.filter((h) => h.status === 'refuted').length, 1, 'отклонённая гипотеза с причиной');
  assert.equal(research.hypotheses.filter((h) => h.status === 'supported-within-scope').length, 1);

  const report = evidenceReport({ intent: null, research });
  assert.ok(report.hypotheses.supported >= 1 && report.hypotheses.refuted >= 1);
  assert.match(reportSummary(report), /проверок|следующий шаг|Доказательств/);
});

test('N8: смена ТЗ делает расчёт stale — ложного pass нет', () => {
  const intent = createProjectIntent(TEXT);
  addVariant(intent, { id: 'v1' });
  addRequirement(intent, { id: 'req-load', name: 'нагрузка', modality: 'hard', value: 1000, unit: 'kg' });
  registerCheck(intent, { id: 'c-load', variantId: 'v1', status: 'pass', requirementId: 'req-load', method: 'beam' });
  assert.equal(decide(intent, {}).selected?.variantId, 'v1', 'при старом ТЗ — допустимо');
  bumpRequirementsRevision(intent, 'нагрузка выросла до 1500 кг');
  assert.equal(aggregateChecks(intent, { variantId: 'v1' }).status, 'stale', 'старое доказательство не годится');
  assert.equal(decide(intent, {}).selected, null, 'ложного pass после смены ТЗ нет');
});

test('N8: исчерпанный бюджет при незакрытых гипотезах — partial, не completed', async () => {
  const research = createResearch({ goal: TEXT });
  addHypothesis(research, { text: 'ещё не проверено', priority: 1, expectedEffect: { metric: 'deflectionMm' } });
  const out = await runResearch({ research, budget: { maxExperiments: 0, deadlineMs: Infinity } }, { execute: () => ({ matched: true }) });
  assert.equal(out.status, 'partial');
});

test('N8: потеря исполнителя — failed, никакого ложного completed', async () => {
  const research = createResearch({ goal: TEXT });
  addHypothesis(research, { text: 'опыт с обрывом', priority: 1, expectedEffect: { metric: 'deflectionMm' } });
  const out = await runResearch({ research, budget: { maxExperiments: 5 } }, { execute: async () => { throw new Error('worker потерян'); } });
  assert.equal(out.status, 'failed');
  assert.match(out.error, /worker потерян/);
});
