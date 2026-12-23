import test from 'node:test';
import assert from 'node:assert/strict';
import { createRitaModes, getMode, setMode, route } from '../../Rita/js/rita-modes.mjs';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';

test('режим по умолчанию, переключение и неизвестное значение', async () => {
  assert.equal(getMode({}), 'flow');
  assert.equal(getMode({ ritaMode: 'other' }), 'flow');
  assert.equal(setMode({}, 'reasoning').ritaMode, 'reasoning');
  const seen = [];
  const modes = createRitaModes({ flow: (input) => ({ input, complete: true, events: [] }), onEvent: (e) => seen.push(e) });
  assert.equal(modes.getMode(), 'flow');
  modes.setMode('reasoning');
  assert.equal(modes.getMode(), 'reasoning');
  assert.equal((await modes.route('box name=x size=1,1,1', { mode: 'flow' })).result.complete, true);
  assert.equal(seen.length, 0);
});

test('оба маршрута вызываются с заглушками модели и ядра', async () => {
  const calls = [];
  const modes = createRitaModes({
    flow: (input) => { calls.push(['flow', input]); return { complete: true, accepted: input, events: [] }; },
    ask: null,
  });
  const flow = await route('команда', { modes, mode: 'flow' });
  const reasoning = await route({ text: 'задача' }, { modes, mode: 'reasoning', parseRequirements: () => ({ unknowns: [] }), missingRequirements: () => [] });
  assert.equal(flow.mode, 'flow');
  assert.equal(reasoning.mode, 'reasoning');
  assert.deepEqual(calls[0], ['flow', 'команда']);
});

test('createRita передаёт проверку ядром в Поток', () => {
  const snapshot = loadSnapshot(); let checked = 0;
  const rita = createRita(snapshot, { check: (commands) => { checked++; return { accepted: commands, rejected: [] }; } });
  const result = rita.modes.route('box name=основание size=10,10,10', { mode: 'flow' });
  return result.then((x) => { assert.equal(x.result.complete, true); assert.equal(checked, 1); });
});

test('сквозное рассуждение проверяет предложение и передаёт решение в Поток', async () => {
  const kb = loadSnapshot();
  const funnel = [];
  const modes = createRitaModes({ mode: 'reasoning', flow: (input) => {
    funnel.push(input);
    return { complete: true, accepted: input, events: [] };
  } });
  const ctx = { kb, mode: 'reasoning' };
  const first = await modes.route('Нужен сварочный стол 1200x800 из стали Ст3 на нагрузку 300 кг', ctx);
  assert.ok(first.questions.some((q) => q.name === 'attachment'), 'Рита должна спросить о креплении');
  const answered = await modes.route({ answer: 'свободностоящее' }, ctx);
  assert.equal(answered.mode, 'reasoning');
  const rejected = await modes.route({ proposal: 'столешница — стальная пластина 2 мм, пролёт 1100 мм' }, ctx);
  assert.equal(rejected.session.state, 'review');
  assert.match(rejected.session.messages.at(-1).text, /не принимаю|нужно не меньше/i);
  const accepted = await modes.route({ proposal: 'столешница — стальная пластина 40 мм, пролёт 1100 мм' }, ctx);
  assert.equal(accepted.session.state, 'proposed');
  const final = await modes.route({ decision: { command: 'box name=столешница size=1100,800,40', rationale: 'проходит расчёт' } }, ctx);
  assert.equal(final.result.complete, true);
  assert.equal(funnel.length, 1);
});

test('рассуждение подтверждает понимание одной фразой (осмысленный ответ)', async () => {
  const kb = loadSnapshot();
  const modes = createRitaModes({ mode: 'reasoning', flow: () => ({ complete: true, events: [] }) });
  const first = await modes.route('Нужен стол 1200×800 из стали Ст3', { kb, mode: 'reasoning' });
  assert.ok(typeof first.brief === 'string' && first.brief.length > 0, 'brief должен возвращаться');
  assert.match(first.brief, /стол/i);
});

test('семантический вопрос: неоднозначная ссылка на сцену попадает в clarify', async () => {
  const kb = loadSnapshot();
  const modes = createRitaModes({ mode: 'reasoning', flow: () => ({ complete: true, events: [] }) });
  const first = await modes.route('нужен стол, этот вал', { kb, mode: 'reasoning', bodies: [{ id: 'b1', name: 'вал' }, { id: 'b2', name: 'вал приводной' }] });
  assert.ok(first.clarify.some((q) => /вал/.test(q)), JSON.stringify(first.clarify));
});
