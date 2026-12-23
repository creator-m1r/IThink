// Рита — вертикальный кейс на настоящем ядре B-Rep (аудит §10 п.8): запрос человека → понимание →
// две конструктивные схемы (тонкая/толстая столешница) → реестр проверок → честный выбор → исследование →
// внутренний проверяющий → отчёт доказательств. Все шаги строятся общим ядром JavaScript.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { evaluateVariant } from '../../Rita/js/rita-auto.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { dryRunPlan, describeModel } from '../../src/brep/ai/llm.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { createResearch, addHypothesis } from '../../Rita/js/rita-experiment.mjs';
import { createReview, addFinding, resolveFinding } from '../../Rita/js/rita-review.mjs';
import { createProjectIntent, registerCheckAttempt, createEvidenceResolver } from '../../Rita/js/rita-project.mjs';
import { evidenceReport, reportSummary } from '../../Rita/js/rita-report.mjs';

test('вертикальный кейс: верстак под нагрузкой — две схемы, честный выбор и отчёт доказательств', async () => {
  const rita = createRita(loadSnapshot());
  const text = 'Верстак 2400×700, стальная столешница, выдержит нагрузку 1000 кг';
  const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
  const env = { rita, prepare, dryRun: dryRunPlan, describe: describeModel };

  // 1. Понимание одной фразой.
  const understanding = rita.semantics.understand(text, { kb: rita.kb });
  assert.match(understanding.brief, /верстак/i);
  assert.ok(understanding.statements.loads.some((l) => l.value === 1000 && l.unit === 'kg'));

  // 2. Две конструктивные схемы на настоящем ядре.
  const thin = await evaluateVariant(text, { over: { t: 20 } }, env);
  const thick = await evaluateVariant(text, { over: { t: 50 } }, env);
  assert.equal(thin.ok, true, 'тонкая схема строится ядром');
  assert.equal(thick.ok, true, 'толстая схема строится ядром');
  assert.equal(thin.feasible, false, 'тонкая не проходит нагрузку');
  assert.equal(thick.feasible, true, 'толстая проходит нагрузку');

  // 3. Реестр проверок + честный выбор.
  const intent = rita.project.createProjectIntent(text);
  rita.project.addRequirement(intent, { id: 'req-load', name: 'нагрузка', modality: 'hard', value: 1000, unit: 'kg' });
  for (const [id, v] of [['thin', thin], ['thick', thick]]) {
    rita.project.addVariant(intent, { id });
    rita.project.registerCheck(intent, { id: `${id}-brep`, variantId: id, status: 'pass', method: 'brep', mandatory: true });
    rita.project.registerCheck(intent, { id: `${id}-load`, variantId: id, status: v.feasible === true ? 'pass' : 'fail', method: 'beam-model-v1', requirementId: 'req-load', mandatory: true });
  }
  const decision = rita.project.decide(intent, {});
  assert.equal(decision.selected.variantId, 'thick');
  assert.equal(decision.bestAttempt, null);

  // 4. Исследование: гипотеза подтверждается результатом ядра.
  const research = createResearch({ goal: 'верстак 2400×700' });
  const h = addHypothesis(research, { text: 'толстая столешница пройдёт нагрузку 1000 кг', priority: 2 });
  research.hypotheses[0].status = 'testing';
  const outcome = { matched: thick.feasible === true, verified: true, evidence: { feasible: thick.feasible, t: 50 } };
  // recordExperimentResult требует план: делаем его прямо через план + результат.
  const plan = rita.experiment.planExperiment(research, h.id, { changed: ['t'], metrics: ['feasible'] });
  rita.experiment.recordExperimentResult(research, plan.id, outcome);
  assert.equal(research.hypotheses[0].status, 'supported-within-scope');

  // 5. Внутренний проверяющий: замечание без повторной проверки не закрывается.
  const review = createReview();
  const finding = addFinding(review, { severity: 'blocking', targetRef: { entityId: 'thin' }, claim: 'тонкая столешница не проходит нагрузку' });
  const evidenceIntent = createProjectIntent();
  registerCheckAttempt(evidenceIntent, { id: 'kernel-rebuild', status: 'pass', targetRef: { entityId: 'thin' } });
  resolveFinding(review, finding.id, { verdict: 'resolved', verificationRefs: ['kernel-rebuild'], evidenceResolver: createEvidenceResolver(evidenceIntent) });
  assert.equal(finding.status, 'resolved');

  // 6. Отчёт доказательств.
  const report = evidenceReport({ intent, research, review });
  assert.equal(report.failedCount, 1);
  assert.equal(report.verifiedCount, 3, 'brep у обеих схем + нагрузка толстой');
  assert.equal(report.variants.find((v) => v.id === 'thin').status, 'fail');
  assert.equal(report.variants.find((v) => v.id === 'thick').status, 'pass');
  assert.match(reportSummary(report), /3 прошло, 1 не прошло/);
});
