import test from 'node:test';
import assert from 'node:assert/strict';
import { createProjectIntent, addVariant, addRequirement, registerCheck } from '../../Rita/js/rita-project.mjs';
import { createFreedomLoop, freedomTick } from '../../Rita/js/rita-freedom-loop.mjs';

test('полный такт «Свободы»: провал → наблюдение → выбор → исполнение → проверка', () => {
  const intent = createProjectIntent('рама, нагрузка 1000 Н');
  addVariant(intent, { id: 'v1' });
  addRequirement(intent, { id: 'req-load', name: 'нагрузка', modality: 'hard' });
  registerCheck(intent, { id: 'c1', variantId: 'v1', status: 'fail', requirementId: 'req-load' });

  const loop = createFreedomLoop({ goal: 'рама' });
  const executed = [];
  const execute = (opp) => { executed.push(opp.drive); return { improved: true }; };
  const verify = () => true;

  const states = [];
  for (let i = 0; i < 7; i++) states.push(freedomTick(loop, { intent, execute, verify }).state);

  // orienting → observing → selecting → working → verifying → observing → … (работа найдена и подтверждена)
  assert.ok(states.includes('working'), JSON.stringify(states));
  assert.ok(states.includes('verifying'), JSON.stringify(states));
  assert.equal(executed.length, 1);
  assert.equal(executed[0], 'repair');
  assert.ok(loop.freedom.attempts.some((a) => a.verified === true && a.computed?.improved === true));
});

test('неудачный ход не повторяется: отпечаток защищает очередь (F3)', () => {
  const intent = createProjectIntent('рама');
  addVariant(intent, { id: 'v1' });
  registerCheck(intent, { id: 'c1', variantId: 'v1', status: 'fail' });

  const loop = createFreedomLoop({ goal: 'рама' });
  let calls = 0;
  const execute = () => { calls++; return { improved: false }; };
  const verify = () => false;

  for (let i = 0; i < 8; i++) freedomTick(loop, { intent, execute, verify });
  assert.equal(calls, 1, 'тот же отпечаток не исполняется повторно без новых оснований');
});

test('без работы — waiting; дедлайн — stopping → finished', () => {
  const loop = createFreedomLoop({ goal: 'рама', deadlineMs: 0, now: () => 1000 });
  // дедлайн уже достигнут: первый такт переводит в stopping, затем drained — finished
  let out;
  for (let i = 0; i < 3; i++) out = freedomTick(loop, { intent: null, signals: i > 0 ? { drained: true } : {} });
  assert.equal(out.state, 'finished');
});
