import test from 'node:test';
import assert from 'node:assert/strict';
import { createProjectIntent, addVariant, addRequirement, registerCheck, bumpDocumentRevision } from '../../Rita/js/rita-project.mjs';
import { createReview, addFinding } from '../../Rita/js/rita-review.mjs';
import { createFreedom, selectOpportunity, createIntention, recordAttempt } from '../../Rita/js/rita-freedom.mjs';
import { observeProject, feedFreedom } from '../../Rita/js/rita-observe.mjs';

test('наблюдатель превращает провал и устаревшую проверку в возможности', () => {
  const intent = createProjectIntent('рама');
  addVariant(intent, { id: 'v1' });
  addRequirement(intent, { id: 'req-load', name: 'нагрузка', modality: 'hard' });
  registerCheck(intent, { id: 'c1', variantId: 'v1', status: 'fail', requirementId: 'req-load', method: 'beam' });
  addVariant(intent, { id: 'v2' });
  registerCheck(intent, { id: 'c2', variantId: 'v2', status: 'pass', method: 'beam' });
  bumpDocumentRevision(intent, 'v2'); // c2 — старая ревизия → stale
  const ops = observeProject(intent);
  assert.ok(ops.some((o) => o.drive === 'repair' && o.targetRef.entityId === 'v1'));
  assert.ok(ops.some((o) => o.drive === 'verify' && o.trigger === 'check.stale' && o.targetRef.entityId === 'v2'));
});

test('блокирующее замечание проверяющего становится возможностью исправить', () => {
  const intent = createProjectIntent('рама');
  const review = createReview();
  addFinding(review, { severity: 'blocking', targetRef: { entityId: 'v1' }, claim: 'не проверено кручение', requirementIds: ['req-torsion'] });
  const ops = observeProject(intent, review);
  assert.ok(ops.some((o) => o.drive === 'repair' && /кручение/.test(o.observation)));
});

test('полный цикл F2: наблюдение → очередь → выбор → намерение → попытка', () => {
  const intent = createProjectIntent('рама, нагрузка 1000 Н');
  addVariant(intent, { id: 'v1' });
  addRequirement(intent, { id: 'req-load', name: 'нагрузка', modality: 'hard' });
  registerCheck(intent, { id: 'c1', variantId: 'v1', status: 'fail', requirementId: 'req-load' });
  const freedom = createFreedom();
  const added = feedFreedom(freedom, observeProject(intent));
  assert.equal(added.length, 1);
  const opp = selectOpportunity(freedom);
  assert.equal(opp.drive, 'repair');
  const intention = createIntention(freedom, opp.id, { baseline: { revision: 1 } });
  recordAttempt(freedom, intention.id, { computed: { improved: true }, verified: true, fingerprint: opp.fingerprint });
  assert.equal(opp.status, 'verified');
  // повторное наблюдение того же провала не создаёт дубль
  assert.equal(feedFreedom(freedom, observeProject(intent)).length, 0);
});
