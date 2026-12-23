import test from 'node:test';
import assert from 'node:assert/strict';
import { createFreedom, addOpportunity, evaluateOpportunity, selectOpportunity, priorityOf, createIntention, recordAttempt, attemptedFingerprints, fingerprintOf } from '../../Rita/js/rita-freedom.mjs';

test('возможность получает отпечаток и статус proposed', () => {
  const f = createFreedom();
  const opp = addOpportunity(f, { drive: 'repair', targetRef: { entityId: 'frame', revision: 8 }, trigger: 'check.failed', proposedAction: 'evaluate-brace' });
  assert.equal(opp.status, 'proposed');
  assert.ok(opp.fingerprint.includes('frame'));
  assert.equal(fingerprintOf(opp), opp.fingerprint);
});

test('допустимость отсеивает нарушение жёсткого требования, устаревшую ревизию и дубликат', () => {
  const f = createFreedom();
  const a = addOpportunity(f, { contextId: 'project-a', drive: 'improve', requirementIds: ['fixed-envelope'] });
  const b = addOpportunity(f, { contextId: 'project-a', drive: 'improve', targetRef: { revision: 3 } });
  const c = addOpportunity(f, { contextId: 'project-a', drive: 'improve' });
  const seen = new Set([c.fingerprint]);
  assert.equal(evaluateOpportunity(a, { activeContext: 'project-b' }).status, 'rejected');
  assert.equal(evaluateOpportunity(a, { activeContext: 'project-a', hardRequirements: ['fixed-envelope'] }).status, 'rejected');
  assert.equal(evaluateOpportunity(b, { activeContext: 'project-a', staleRevision: 3 }).status, 'obsolete');
  assert.equal(evaluateOpportunity(c, { activeContext: 'project-a', seenFingerprints: seen }).status, 'rejected');
  const ok = evaluateOpportunity(c, { activeContext: 'project-a', toolsAvailable: true, verifyAvailable: true, budgetAvailable: true });
  assert.equal(ok.status, 'eligible');
});

test('выбор ставит обязательное исправление выше улучшения и косметики', () => {
  const f = createFreedom();
  const cosmetic = addOpportunity(f, { drive: 'improve', goalBenefit: 1 });
  const repair = addOpportunity(f, { drive: 'repair', goalBenefit: 0 });
  const verify = addOpportunity(f, { drive: 'verify' });
  for (const o of f.opportunities) o.status = 'eligible';
  const chosen = selectOpportunity(f);
  assert.equal(chosen.id, repair.id);
  assert.ok(priorityOf(repair).level < priorityOf(cosmetic).level);
});

test('намерение фиксирует baseline, попытка обновляет статус и запрещает повтор', () => {
  const f = createFreedom();
  const opp = addOpportunity(f, { drive: 'improve', proposedAction: 'reduce-mass' });
  opp.status = 'eligible';
  const intention = createIntention(f, opp.id, { baseline: { revision: 8, mass: 40 } });
  assert.equal(intention.status, 'running');
  recordAttempt(f, intention.id, { computed: { improved: true }, verified: true, fingerprint: opp.fingerprint });
  assert.equal(opp.status, 'verified');
  assert.ok(attemptedFingerprints(f).has(opp.fingerprint));
});
