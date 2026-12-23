import test from 'node:test';
import assert from 'node:assert/strict';
import { createJournal, appendEvent, verify, checkpoint, replayFrom, EVENT_TYPES } from '../../Rita/js/rita-journal.mjs';

test('события append-only и связываются хеш-цепочкой', () => {
  const j = createJournal();
  appendEvent(j, { type: 'goal.recorded', refs: { goal: 'рама' } });
  appendEvent(j, { type: 'hypothesis.proposed' });
  assert.equal(j.events[0].seq, 1);
  assert.equal(j.events[1].prevDigest, j.events[0].digest);
  assert.equal(verify(j), true);
});

test('подделка события обнаруживается', () => {
  const j = createJournal();
  appendEvent(j, { type: 'experiment.planned' });
  j.events[0].reason = 'изменено задним числом';
  assert.equal(verify(j), false);
});

test('доверенный контрольный digest ловит усечение хвоста', () => {
  const j = createJournal();
  appendEvent(j, { type: 'check.failed' });
  appendEvent(j, { type: 'report.ready' });
  j.trustedDigest = j.events[j.events.length - 1].digest;
  assert.equal(verify(j), true);
  j.events.pop();
  assert.equal(verify(j), false);
});

test('checkpoint и проигрывание хвоста при восстановлении', () => {
  const j = createJournal();
  appendEvent(j, { type: 'goal.recorded' });
  const cp = checkpoint(j, { best: 'v1' });
  appendEvent(j, { type: 'experiment.completed' });
  appendEvent(j, { type: 'report.ready' });
  assert.equal(cp.seq, 1);
  assert.equal(replayFrom(j, cp.seq).length, 2);
  assert.equal(replayFrom(j, cp.seq)[0].type, 'experiment.completed');
});

test('типы событий зафиксированы', () => {
  assert.ok(EVENT_TYPES.includes('checkpoint.saved'));
  assert.ok(EVENT_TYPES.includes('claim.updated'));
});

test('идемпотентный ключ шага и checkpoint на той же seq не дублируются (R-10)', () => {
  const j = createJournal();
  const a = appendEvent(j, { id: 'step-1', type: 'experiment.planned' });
  const b = appendEvent(j, { id: 'step-1', type: 'experiment.planned' });
  assert.equal(j.events.length, 1);
  assert.equal(a.digest, b.digest);
  const cp1 = checkpoint(j, { best: 'v1' });
  const cp2 = checkpoint(j, { best: 'v1' });
  assert.equal(j.checkpoints.length, 1);
  assert.equal(cp1.digest, cp2.digest);
  assert.throws(() => checkpoint(j, { best: 'v2' }), /конфликт/, 'другое состояние на той же seq — конфликт');
  assert.equal(verify(j), true);
});
