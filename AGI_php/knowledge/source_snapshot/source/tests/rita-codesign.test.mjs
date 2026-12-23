import test from 'node:test';
import assert from 'node:assert/strict';
import { createCodesign, addCodesignMessage, commandFromDecision, checkProposalByCalculation, materialOf } from '../../Rita/js/rita-codesign.mjs';

test('материал различает марки: 09Г2С, АМг6, Д16 и Ст3 — разные свойства (R-04)', () => {
  assert.equal(materialOf('рама из 09Г2С', {}).label, 'Сталь 09Г2С');
  assert.equal(materialOf('корпус АМг6', {}).label, 'Алюминий АМг6');
  assert.equal(materialOf('лист Д16', {}).label, 'Алюминий Д16Т');
  assert.equal(materialOf('стол из Ст3', {}).label, 'Сталь Ст3');
  assert.notEqual(materialOf('09Г2С', {}).yield, materialOf('Ст3', {}).yield);
  assert.notEqual(materialOf('АМг6', {}).yield, materialOf('Д16', {}).yield);
});

test('совместное проектирование проверяет предложение и не соглашается молча', () => {
  const requirements = { goal: 'стол', loads: [{ name: 'mass', value: 300, unit: 'kg' }], materials: [{ value: 'steel3', title: 'Сталь Ст3' }], geometry: [{ name: 'span', value: 1100 }, { name: 'width', value: 300 }] };
  const s = createCodesign({ requirements }, { maxRounds: 2 });
  addCodesignMessage(s, { type: 'proposal', text: 'Пластина 2 мм, пролёт 1100 мм, ширина 300 мм под 300 кг' });
  assert.ok(s.messages.some((m) => m.type === 'critique' && /не принимаю/.test(m.text)));
  assert.match(s.messages.find((m) => m.type === 'critique').text, /МПа/);
  assert.equal(s.state, 'review');
});

test('без схемы или материала Рита задаёт вопрос, а не угадывает', () => {
  const result = checkProposalByCalculation('деталь толщиной 10 мм под 100 кг', { loads: [{ value: 100, unit: 'kg' }] });
  assert.equal(result.feasible, null);
  assert.match(result.reason, /материал/);
});

test('верная поправка, лимит раундов и команда Потока', () => {
  const s = createCodesign({ goal: 'стойка' }, { maxRounds: 1 });
  addCodesignMessage(s, { type: 'proposal', text: 'Стальная стойка 10 мм' }, { checkProposal: () => ({ feasible: true, summary: 'запас 2,1' }) });
  addCodesignMessage(s, { type: 'decision', payload: { id: 'v1', command: 'box name=стойка size=50,50,700' } });
  assert.equal(s.state, 'decided');
  assert.equal(s.command.mode, 'flow');
  assert.equal(commandFromDecision({ type: 'decision', payload: { command: 'box' } }).type, 'command');
});

test('решение без довода не принимается молча', () => {
  const s = createCodesign({ goal: 'стойка' });
  addCodesignMessage(s, { type: 'decision', payload: { id: 'v1', command: 'box name=стойка size=50,50,700' } });
  assert.equal(s.decision, null);
  assert.equal(s.state, 'review');
  assert.ok(s.messages.some((m) => m.type === 'question'));
});

test('подсказка модели компактна и все типы сообщений допустимы', () => {
  let asked = '';
  const s = createCodesign({ requirements: { goal: 'кронштейн', load: '100 кг' } }, { ask: (p) => { asked = p; return null; } });
  assert.ok(asked.length < 3000);
  for (const type of ['proposal', 'critique', 'question', 'answer', 'decision', 'command']) addCodesignMessage(s, { type, text: type });
  assert.ok(s.messages.length >= 7);
});

test('отказ называет критерий, который не прошёл; диаметр — в любом падеже; сила — в ньютонах', () => {
  // Живой прогон с GPT-5.6 Luna: пластина 10 мм под 300 кг проходит по напряжению, но не по прогибу.
  const table = { loads: [{ name: 'mass', value: 300, unit: 'kg' }], materials: [{ value: 'steel', title: 'сталь' }], geometry: [{ kind: 'dimensions', value: [1200, 800], names: ['length', 'width'] }] };
  const thin = checkProposalByCalculation('Столешница — стальная пластина 10 мм, пролёт 1100 мм', table);
  assert.equal(thin.feasible, false);
  assert.match(thin.reason, /^не принимаю: .*прогиб [\d,]+ мм при допустимых [\d,]+ мм — не проходит; напряжение/);
  assert.match(thin.reason, /нужно не меньше 12 мм$/);
  const column = { loads: [{ name: 'force', value: 20000, unit: 'N' }], materials: [{ value: 'steel', title: 'сталь' }], geometry: [] };
  const slim = checkProposalByCalculation('стойка диаметром 30 мм высотой 2000 мм', column);
  assert.equal(slim.feasible, false);
  assert.match(slim.reason, /нагрузка 20000 Н — сила 20000 Н при допустимой 9811 Н .*не меньше 36 мм/);
  const rod = checkProposalByCalculation('стержень диаметром 6 мм', { ...column, loads: [{ name: 'force', value: 5000, unit: 'N' }] });
  assert.match(rod.reason, /нужно не меньше 7,5 мм/);
});
