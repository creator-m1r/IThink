import test from 'node:test';
import assert from 'node:assert/strict';
import { createReview, addFinding, addMessage, resolveFinding, markFinding, blockingFindings, createBarrier, barrierPassed, SEVERITY } from '../../Rita/js/rita-review.mjs';
import { createProjectIntent, registerCheckAttempt, createEvidenceResolver } from '../../Rita/js/rita-project.mjs';

const resolverFor = (entries, { requirementsRevision = 1, targetRef = null } = {}) => {
  const intent = createProjectIntent({ requirementsRevision });
  for (const [id, status] of Object.entries(entries)) registerCheckAttempt(intent, { id, status, requirementsRevision, targetRef });
  return createEvidenceResolver(intent);
};

test('замечание фиксирует серьёзность, ревизию и требования', () => {
  const r = createReview();
  const f = addFinding(r, { severity: 'blocking', targetRef: { entityId: 'variant-3', revision: 8 }, requirementsRevision: 3, claim: 'расчёт для стали, а столешница фанерная', requirementIds: ['top-material'] });
  assert.equal(f.status, 'open');
  assert.ok(SEVERITY.includes('blocking'));
  assert.equal(r.findings.length, 1);
});

test('критическое замечание не закрывается без повторной проверки', () => {
  const r = createReview();
  const f = addFinding(r, { severity: 'blocking', claim: 'прогиб превышен' });
  resolveFinding(r, f.id, { verdict: 'resolved', verificationRefs: [] });
  assert.equal(f.status, 'testing');
  resolveFinding(r, f.id, { verdict: 'resolved', verificationRefs: ['recheck-v9'], evidenceResolver: resolverFor({ 'recheck-v9': 'pass' }) });
  assert.equal(f.status, 'resolved');
});

test('A-05: выдуманная/чужая/устаревшая ссылка не закрывает замечание', () => {
  const r = createReview();
  const f = addFinding(r, { severity: 'blocking', requirementsRevision: 1, claim: 'прогиб' });
  resolveFinding(r, f.id, { verdict: 'resolved', verificationRefs: ['does-not-exist'], evidenceResolver: resolverFor({}) });
  assert.equal(f.status, 'testing', 'несуществующее доказательство не закрывает');
  resolveFinding(r, f.id, { verdict: 'resolved', verificationRefs: ['stale-ref'], evidenceResolver: resolverFor({ 'stale-ref': 'pass' }, { requirementsRevision: 2 }) });
  assert.equal(f.status, 'testing', 'устаревшее доказательство не закрывает');
  resolveFinding(r, f.id, { verdict: 'resolved', verificationRefs: ['ok'], evidenceResolver: resolverFor({ ok: 'pass' }) });
  assert.equal(f.status, 'resolved');
});

test('dismissed требует основания — согласие без проверки не принимается', () => {
  const r = createReview();
  const f = addFinding(r, { severity: 'major', claim: 'пересечение' });
  resolveFinding(r, f.id, { verdict: 'dismissed' });
  assert.equal(f.status, 'testing');
});

test('inconclusive остаётся недоказанным и блокирует, если серьёзность blocking', () => {
  const r = createReview();
  const f = addFinding(r, { severity: 'blocking', claim: 'спор без данных' });
  resolveFinding(r, f.id, { verdict: 'inconclusive' });
  assert.equal(f.status, 'inconclusive');
  assert.ok(blockingFindings(r).some((x) => x.id === f.id));
});

test('stale и duplicate отмечаются и не входят в блокирующие', () => {
  const r = createReview();
  const f = addFinding(r, { severity: 'blocking', claim: 'x' });
  markFinding(r, f.id, 'stale', 'ревизия объекта изменилась');
  assert.equal(f.status, 'stale');
  assert.equal(blockingFindings(r).length, 0);
});

test('барьер ревью: события не обработаны или есть блокирующее — не пройден', () => {
  const r = createReview();
  const f = addFinding(r, { severity: 'blocking', targetRef: { entityId: 'v1' }, claim: 'прогиб' });
  const barrier = createBarrier(r, { targetRef: { entityId: 'v1' }, eventSeq: 5 });
  assert.equal(barrierPassed(r, barrier, { eventSeq: 4 }), false);
  assert.equal(barrierPassed(r, barrier, { eventSeq: 6 }), false);
  resolveFinding(r, f.id, { verdict: 'resolved', verificationRefs: ['calc-v2'], evidenceResolver: resolverFor({ 'calc-v2': 'pass' }, { targetRef: { entityId: 'v1' } }) });
  assert.equal(barrierPassed(r, barrier, { eventSeq: 6 }), true);
});

test('A-05: барьер не проходит без разрешённых requiredChecks', () => {
  const r = createReview();
  const barrier = createBarrier(r, { eventSeq: 1, requiredChecks: ['brep', 'load'] });
  assert.equal(barrierPassed(r, barrier, { eventSeq: 2 }), false, 'нет resolver — обязательные проверки не подтверждены');
  assert.equal(barrierPassed(r, barrier, { eventSeq: 2, resolve: (id) => (id === 'brep' ? 'pass' : 'fail') }), false);
  assert.equal(barrierPassed(r, barrier, { eventSeq: 2, evidenceResolver: resolverFor({ brep: 'pass', load: 'pass' }) }), true);
});

test('типы сообщений внутреннего диалога зафиксированы', () => {
  const r = createReview();
  addMessage(r, { type: 'finding', text: 'замечание' });
  addMessage(r, { type: 'evidence', text: 'проверка' });
  assert.equal(r.messages.length, 2);
  assert.throws(() => addMessage(r, { type: 'garbage' }), /Неизвестный тип/);
});
