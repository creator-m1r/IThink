import test from 'node:test';
import assert from 'node:assert/strict';
import { createSession, startSession, pauseSession, resumeSession, finishSession, advanceSession, SESSION_STATE } from '../../Rita/js/rita-session.mjs';

test('жизненный цикл: off → orienting → observing → selecting → working → verifying', () => {
  const s = startSession(createSession({ goal: 'рама конвейера' }));
  assert.equal(s.state, 'orienting');
  advanceSession(s, {});
  assert.equal(s.state, 'observing');
  advanceSession(s, { opportunities: [{ id: 'a' }] });
  assert.equal(s.state, 'selecting');
  advanceSession(s, { selected: 'opp-1' });
  assert.equal(s.state, 'working');
  advanceSession(s, { workingDone: true });
  assert.equal(s.state, 'verifying');
  advanceSession(s, { verified: true });
  assert.equal(s.state, 'observing');
});

test('без цели — waiting; ответ выводит в observing; неудача возвращает к выбору', () => {
  const s = startSession(createSession({}));
  advanceSession(s, {});
  assert.equal(s.state, 'waiting');
  advanceSession(s, { goal: 'стол' });
  assert.equal(s.state, 'observing');
  advanceSession(s, { opportunities: [{ id: 'x' }] });
  advanceSession(s, { selected: 'x' });
  advanceSession(s, { workingDone: true });
  advanceSession(s, { verified: false, retriesLeft: true });
  assert.equal(s.state, 'selecting');
});

test('локальные задачи исчерпаны — exploring, гипотеза — снова working', () => {
  const s = startSession(createSession({ goal: 'g' }));
  advanceSession(s, {});
  advanceSession(s, { opportunities: [] });
  assert.equal(s.state, 'exploring');
  advanceSession(s, { hypothesis: 'другой силовой путь' });
  assert.equal(s.state, 'working');
});

test('пауза запоминает состояние и продолжает с него', () => {
  const s = startSession(createSession({ goal: 'g' }));
  advanceSession(s, {});
  advanceSession(s, { opportunities: [{ id: 'x' }] });
  pauseSession(s);
  assert.equal(s.state, 'paused');
  assert.equal(s.pausedFrom, 'selecting');
  advanceSession(s, {}); // пауза не двигается
  assert.equal(s.state, 'paused');
  advanceSession(s, { resume: true });
  assert.equal(s.state, 'selecting');
});

test('дедлайн/бюджет ведут в stopping → finished; команда человека — сразу finished', () => {
  const s = startSession(createSession({ goal: 'g' }));
  advanceSession(s, { deadlineReached: true });
  assert.equal(s.state, 'stopping');
  advanceSession(s, { drained: true });
  assert.equal(s.state, 'finished');
  const s2 = startSession(createSession({ goal: 'g' }));
  finishSession(s2, 'команда человека');
  assert.equal(s2.state, 'finished');
});

test('состояния зафиксированы и покрывают все ветки дока 21', () => {
  assert.deepEqual(SESSION_STATE, ['off', 'orienting', 'observing', 'selecting', 'working', 'verifying', 'exploring', 'diversifying', 'waiting', 'paused', 'stopping', 'finished']);
});
