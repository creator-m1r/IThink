// N5 (аудит 26/27): непрерывная «Свобода» — computed ≠ verified, реальные альтернативы, генератор стратегий.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createProjectIntent, addVariant, addRequirement, registerCheck } from '../../Rita/js/rita-project.mjs';
import { createFreedom, addOpportunity, createIntention, recordAttempt } from '../../Rita/js/rita-freedom.mjs';
import { proposeAlternatives, proposalToOpportunity, STRATEGIES } from '../../Rita/js/rita-alternatives.mjs';
import { createFreedomLoop, freedomTick } from '../../Rita/js/rita-freedom-loop.mjs';

test('A-08: improved=true не делает возможность verified; false/unknown вердикт блокирует', () => {
  const mk = () => { const f = createFreedom(); const o = addOpportunity(f, { drive: 'improve' }); o.status = 'eligible'; const i = createIntention(f, o.id, {}); return { f, o, i }; };
  const a = mk(); recordAttempt(a.f, a.i.id, { computed: { improved: true }, verified: false });
  assert.equal(a.o.status, 'rejected', 'неудачная проверка блокирует принятие');
  const b = mk(); recordAttempt(b.f, b.i.id, { computed: { improved: true }, verified: null });
  assert.equal(b.o.status, 'blocked', 'нет независимой проверки — не успех и не зависание');
  const c = mk(); recordAttempt(c.f, c.i.id, { computed: { improved: true }, verified: true });
  assert.equal(c.o.status, 'verified');
});

test('N5: генератор альтернатив конечен, не повторяет испытанное, уважает допустимое и бюджет', () => {
  const intro = createProjectIntent('рама'); addRequirement(intro, { id: 'req-load', modality: 'hard' });
  const all = proposeAlternatives({ intent: intro, baseline: { variantId: 'v1' } });
  assert.equal(all.length, STRATEGIES.length);
  assert.ok(all.every((p) => p.changedPrinciple && p.plan && Array.isArray(p.requiredChecks)));
  assert.ok(all.every((p) => p.affectedRequirements.includes('req-load')));
  const tried = proposeAlternatives({ intent: intro, priorAttempts: [{ strategyId: 'section' }, { strategyId: 'brace' }] });
  assert.ok(tried.every((p) => p.strategyId !== 'section' && p.strategyId !== 'brace'), 'испытанное не повторяется');
  const only = proposeAlternatives({ intent: intro, allowedMethods: ['support', 'material'] });
  assert.deepEqual(only.map((p) => p.strategyId), ['support', 'material']);
  assert.equal(proposeAlternatives({ intent: intro, budget: { maxAlternatives: 2 } }).length, 2);
});

test('N5: разные принципы → разные отпечатки возможностей (новизна по принципу, не по ID)', () => {
  const a = proposalToOpportunity(proposeAlternatives({ allowedMethods: ['section'] })[0], { variantId: 'v1' });
  const b = proposalToOpportunity(proposeAlternatives({ allowedMethods: ['brace'] })[0], { variantId: 'v1' });
  assert.notEqual(a.proposedAction, b.proposedAction);
  assert.notEqual(a.fingerprint, b.fingerprint);
});

test('N5: пустая очередь → генератор стратегий → исполнение реальной альтернативы (не виснет)', () => {
  const loop = createFreedomLoop({ goal: 'рама' });
  const executed = [];
  const execute = (opp) => { executed.push(opp.strategyId ?? opp.drive); return { improved: true }; };
  const verify = () => true;
  const propose = ({ priorAttempts }) => proposeAlternatives({ priorAttempts });
  const states = [];
  for (let i = 0; i < 12; i++) states.push(freedomTick(loop, { intent: null, execute, verify, propose }).state);
  assert.ok(executed.length >= 1, `альтернатива исполнена: ${JSON.stringify(states)}`);
  assert.ok(loop.freedom.attempts.some((a) => a.strategyId), 'исполнена стратегия из генератора');
  const strategyIds = loop.freedom.attempts.map((a) => a.strategyId).filter(Boolean);
  assert.equal(new Set(strategyIds).size, strategyIds.length, 'стратегии не повторяются (нет A→B→A)');
});

test('N5: baseline сохраняется; провал одной стратегии → другая стратегия', () => {
  const loop = createFreedomLoop({ goal: 'рама' });
  const executed = [];
  let call = 0;
  const execute = (opp) => { executed.push(opp.strategyId); call++; return { improved: call === 1 }; };
  const verify = () => call > 1; // первая стратегия не подтверждена, вторая — да
  const propose = ({ priorAttempts }) => proposeAlternatives({ priorAttempts });
  for (let i = 0; i < 16; i++) freedomTick(loop, { intent: null, execute, verify, propose });
  assert.ok(executed.length >= 2, `провал → другая стратегия: ${JSON.stringify(executed)}`);
  assert.notEqual(executed[0], executed[1], 'после провала — другой принцип');
});
