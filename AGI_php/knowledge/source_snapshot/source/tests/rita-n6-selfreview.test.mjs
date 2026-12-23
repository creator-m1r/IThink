// N6 (аудит 26/27): внутренний проверяющий — снимок, детерминированные замечания, test_request, поздние замечания.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createProjectIntent, addVariant, addRequirement, registerCheck, registerCheckAttempt, createEvidenceResolver, bumpDocumentRevision } from '../../Rita/js/rita-project.mjs';
import { createReview, addFinding, resolveFinding, createBarrier, barrierPassed, blockingFindings } from '../../Rita/js/rita-review.mjs';
import { snapshotForRevision, deterministicFindings, observeFindings, testRequestFor, reconcileFinding } from '../../Rita/js/rita-selfreview.mjs';

const evidenceFor = (ids, options = {}) => {
  const intent = createProjectIntent({ requirementsRevision: options.requirementsRevision ?? 1 });
  for (const id of ids) registerCheckAttempt(intent, { id, status: 'pass', requirementsRevision: intent.requirementsRevision, documentRevision: options.documentRevision ?? null, targetRef: options.targetRef ?? null });
  return createEvidenceResolver(intent);
};

test('N6: непо­крытое требование и провал — замечания проверяющего (без правок сцены)', () => {
  const intent = createProjectIntent('рама');
  addVariant(intent, { id: 'v1' });
  addRequirement(intent, { id: 'req-load', name: 'нагрузка', modality: 'hard' });
  addRequirement(intent, { id: 'req-clearance', name: 'проход', modality: 'hard' });
  registerCheck(intent, { id: 'c-load', variantId: 'v1', status: 'fail', requirementId: 'req-load', method: 'beam' });
  const findings = deterministicFindings(intent, { variantId: 'v1' });
  const coverage = findings.find((f) => f.kind === 'coverage');
  const check = findings.find((f) => f.kind === 'check');
  assert.ok(coverage && coverage.question && coverage.severity === 'blocking', 'непокрытый проход — блокирующее замечание');
  assert.ok(check && check.requirementIds.includes('req-load'), 'провал нагрузки — замечание');
  // сцена/проект не изменены правилами
  assert.equal(intent.checks.length, 1);
});

test('N6: stale-проверка → замечание; повторное наблюдение не дублирует', () => {
  const intent = createProjectIntent('полка');
  addVariant(intent, { id: 'v1' });
  registerCheck(intent, { id: 'c', variantId: 'v1', status: 'pass', method: 'beam' });
  bumpDocumentRevision(intent, 'v1');
  const review = createReview();
  const first = observeFindings(intent, review, { variantId: 'v1' });
  assert.ok(first.added.some((f) => f.kind === 'stale'));
  const again = observeFindings(intent, review, { variantId: 'v1' });
  assert.equal(again.added.length, 0, 'повтор не создаёт дубликат по отпечатку');
});

test('N6: снимок ревизии неизменяем (проверяющий читает, не правит)', () => {
  const intent = createProjectIntent('рама');
  addVariant(intent, { id: 'v1' });
  addRequirement(intent, { id: 'req-load', name: 'нагрузка', modality: 'hard' });
  const snap = snapshotForRevision(intent, { variantId: 'v1' });
  snap.requirements[0].name = 'подмена';
  assert.equal(intent.requirements[0].name, 'нагрузка', 'изменение снимка не трогает проект');
});

test('N6: test_request — задание compute, а не правка', () => {
  const intent = createProjectIntent('рама');
  addVariant(intent, { id: 'v1' });
  addRequirement(intent, { id: 'req-load', modality: 'hard' });
  const review = createReview();
  observeFindings(intent, review, { variantId: 'v1' });
  const finding = review.findings.find((f) => f.requirementIds?.includes('req-load'));
  const req = testRequestFor(finding);
  assert.equal(req.tool.id, 'recheck');
  assert.equal(req.input.requirementId, 'req-load');
  assert.ok(req.findingId && req.question);
});

test('N6: замечание закрывается только реальным доказательством (N1); позднее — stale, не откат', () => {
  const review = createReview();
  const f = addFinding(review, { severity: 'blocking', claim: 'пропущен проход', targetRef: { entityId: 'v1', revision: 1 } });
  resolveFinding(review, f.id, { verdict: 'resolved', verificationRefs: ['fake'], resolve: () => 'missing' });
  assert.equal(f.status, 'testing', 'выдуманное доказательство не закрывает');
  resolveFinding(review, f.id, { verdict: 'resolved', verificationRefs: ['real'], evidenceResolver: evidenceFor(['real'], { targetRef: { entityId: 'v1', revision: 1 }, documentRevision: 1 }) });
  assert.equal(f.status, 'resolved', 'реальная проверка закрывает');
  // позднее замечание к другой ревизии — stale, не откатывает текущую
  const late = addFinding(review, { severity: 'blocking', claim: 'поздняя тревога', targetRef: { entityId: 'v1', revision: 1 } });
  reconcileFinding(review, late.id, 2);
  assert.equal(late.status, 'stale');
  assert.equal(blockingFindings(review).some((x) => x.id === late.id), false);
});

test('N6: барьер проходит только по разрешённым обязательным проверкам', () => {
  const review = createReview();
  const barrier = createBarrier(review, { eventSeq: 1, requiredChecks: ['brep', 'load'] });
  assert.equal(barrierPassed(review, barrier, { eventSeq: 2 }), false, 'нет подтверждения');
  assert.equal(barrierPassed(review, barrier, { eventSeq: 2, resolve: (id) => (id === 'brep' ? 'pass' : 'unknown') }), false);
  assert.equal(barrierPassed(review, barrier, { eventSeq: 2, evidenceResolver: evidenceFor(['brep', 'load']) }), true);
});
