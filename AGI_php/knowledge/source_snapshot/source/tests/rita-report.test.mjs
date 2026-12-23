import test from 'node:test';
import assert from 'node:assert/strict';
import { createProjectIntent, addVariant, addRequirement, registerCheck, bumpDocumentRevision, decide } from '../../Rita/js/rita-project.mjs';
import { createResearch, addHypothesis, planExperiment, recordExperimentResult } from '../../Rita/js/rita-experiment.mjs';
import { createJournal, appendEvent } from '../../Rita/js/rita-journal.mjs';
import { createFreedom, addOpportunity } from '../../Rita/js/rita-freedom.mjs';
import { createReview, addFinding, resolveFinding, createBarrier, barrierPassed } from '../../Rita/js/rita-review.mjs';
import { evidenceReport, reportSummary } from '../../Rita/js/rita-report.mjs';

test('вертикальный кейс: рама с двумя схемами и честным отчётом доказательств', () => {
  // ТЗ и два варианта.
  const intent = createProjectIntent('рама конвейера, нагрузка 1000 Н');
  addVariant(intent, { id: 'thin', name: 'тонкий профиль' });
  addVariant(intent, { id: 'braced', name: 'с раскосом' });
  addRequirement(intent, { id: 'req-deflection', name: 'прогиб', modality: 'hard' });
  registerCheck(intent, { id: 'thin-deflection', variantId: 'thin', status: 'fail', requirementId: 'req-deflection', method: 'beam-model-v1' });
  registerCheck(intent, { id: 'braced-deflection', variantId: 'braced', status: 'pass', requirementId: 'req-deflection', method: 'beam-model-v1' });
  // честный выбор: только braced допустим
  const decision = decide(intent, {});
  assert.equal(decision.selected.variantId, 'braced');
  assert.equal(decision.bestAttempt, null);

  // изменение геометрии делает проверку stale.
  bumpDocumentRevision(intent, 'braced');
  assert.equal(decide(intent, {}).selected, null, 'старый расчёт не годится для новой геометрии');

  // исследование: гипотеза о раскосе.
  const research = createResearch({ goal: 'рама конвейера' });
  const h = addHypothesis(research, { text: 'раскос уменьшит прогиб', priority: 2 });
  const e = planExperiment(research, h.id, { changed: ['brace'], metrics: ['deflectionMm'] });
  recordExperimentResult(research, e.id, { matched: true, evidence: { deflectionMm: 0.8 }, verified: true });

  // журнал.
  const journal = createJournal();
  appendEvent(journal, { type: 'goal.recorded', refs: { goal: 'рама' } });
  appendEvent(journal, { type: 'experiment.completed' });

  // свобода: следующее — обязательная проверка, а не косметика.
  const freedom = createFreedom();
  addOpportunity(freedom, { drive: 'repair', text: 'проверить прогиб' });
  addOpportunity(freedom, { drive: 'improve', text: 'покрасить' });
  for (const o of freedom.opportunities) o.status = 'eligible';

  // проверяющий: блокирующее замечание без проверки не закрывается.
  const review = createReview();
  const finding = addFinding(review, { severity: 'blocking', claim: 'прогиб превышен', targetRef: { entityId: 'thin' } });
  resolveFinding(review, finding.id, { verdict: 'resolved', verificationRefs: [] });
  assert.equal(finding.status, 'testing', 'нельзя закрыть критическое замечание без повторной проверки');
  const barrier = createBarrier(review, { targetRef: { entityId: 'thin' }, eventSeq: 2 });
  assert.equal(barrierPassed(review, barrier, { eventSeq: 2 }), false);

  // отчёт.
  const report = evidenceReport({ intent, research, review, freedom, journal });
  assert.equal(report.goal, 'рама конвейера, нагрузка 1000 Н');
  assert.equal(report.failedCount, 1);
  assert.equal(report.unknownCount, 1, 'устаревшая проверка braced должна учитываться отдельно');
  assert.equal(report.hypotheses.supported, 1);
  assert.equal(report.blockingFindings.length, 1);
  assert.equal(report.next.drive, 'repair', 'следующий шаг — обязательная проверка');
  assert.equal(report.events, 2);
  const summary = reportSummary(report);
  assert.match(summary, /0 прошло, 1 не прошло, 1 неизвестно/);
  assert.match(summary, /незакрытых замечаний: 1/);
});

test('без доказательств отчёт честно говорит «не готово»', () => {
  const report = evidenceReport({});
  assert.equal(report.outcome, 'no-evidence');
  assert.match(reportSummary(report), /не готов/);
});
