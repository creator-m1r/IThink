import test from 'node:test';
import assert from 'node:assert/strict';
import { classifyIntent, extractConstraints, canonical, scopeOfNumber, resolveReferences, detectContradictions, understand, brief, questionsFor } from '../../Rita/js/rita-understand.mjs';

test('намерение реплики распознаётся, вопрос не считается постройкой', () => {
  assert.equal(classifyIntent('Спроектируй стол 1200×800').intent, 'build');
  assert.equal(classifyIntent('Измени высоту на 750').intent, 'edit');
  assert.equal(classifyIntent('Рассчитай прогиб рамы').intent, 'calculate');
  assert.equal(classifyIntent('Сравни два варианта').intent, 'compare');
  assert.equal(classifyIntent('Объясни, почему выбрана эта схема').intent, 'explain');
  assert.equal(classifyIntent('Обсудим подход к раме').intent, 'discuss');
  assert.equal(classifyIntent('Какая нагрузка обязательна?').isQuestion, true);
  assert.equal(classifyIntent('А если груз будет вдвое тяжелее?').isCounterfactual, true);
  assert.equal(classifyIntent('не 500, а 600').isCorrection, true);
});

test('отрицания и условия становятся ограничениями', () => {
  const c = extractConstraints('Без средней ноги, там должен проезжать ящик; не шире 600, но желательно около 500; только если прогиб допустим; не меняй габариты');
  assert.ok(c.some((x) => x.kind === 'forbidden' && /средней ноги/.test(x.object)));
  assert.ok(c.some((x) => x.kind === 'bound' && x.value === 600));
  assert.ok(c.some((x) => x.kind === 'preference' && x.value === 500 && x.hard === false));
  assert.ok(c.some((x) => x.kind === 'condition'));
  assert.ok(c.some((x) => x.kind === 'fixed'));
});

test('цеховые синонимы приводятся к каноническому понятию', () => {
  assert.equal(canonical('станина'), 'рама');
  assert.equal(canonical('косынка'), 'усилитель');
  assert.equal(canonical('подушка'), 'опора');
  assert.equal(canonical('фланец'), 'фланец');
});

test('область числа отделяет сечение и стенку от габарита', () => {
  assert.equal(scopeOfNumber('труба 40×40×3 из профиля', 3), 'section');
  assert.equal(scopeOfNumber('корпус со стенкой 2', 2), 'wall');
  assert.equal(scopeOfNumber('держать 300 кг', 300), 'mass');
  assert.equal(scopeOfNumber('нагрузка 1000 Н', 1000), 'load');
  assert.equal(scopeOfNumber('двигатель 1,5 кВт', 1.5), 'power');
});

test('ссылки на сцену и разговор распознаются с проверкой однозначности', () => {
  const bodies = [{ id: 'b1', name: 'вал' }, { id: 'b2', name: 'вал приводной' }];
  const r = resolveReferences('этот вал и левый узел, как у соседнего стола', { bodies });
  assert.ok(r.some((x) => x.term.includes('вал') && x.ambiguous));
  assert.ok(r.some((x) => x.term === 'левый узел'));
  assert.ok(r.some((x) => x.term === 'как у соседнего'));
});

test('поправка «не A, а B» — не противоречие; разнобой значений — конфликт', () => {
  const corr = detectContradictions('не 500, а 600');
  assert.equal(corr.corrections.length, 1);
  const conflict = detectContradictions('ширина 500', [{ name: 'width', value: 500 }, { name: 'width', value: 600, relation: 'не меньше' }]);
  assert.ok(conflict.conflicts.some((c) => c.kind === 'conflict'));
});

test('понимание даёт краткую сводку и критические вопросы', () => {
  const u = understand('Нужен конвейер для коробок по 25 кг, пять штук одновременно, длина 3 м', {});
  assert.equal(u.intent.intent, 'build');
  assert.ok(u.statements.loads.some((l) => l.value === 25 && l.unit === 'kg'));
  assert.match(u.brief, /конвейер/i);
  assert.ok(Array.isArray(u.questions));
});

test('вопрос не повторяет уже известное', () => {
  const u = understand('Стол 1200×800, сталь Ст3, нагрузка 300 кг', {});
  const q = questionsFor(u, {});
  assert.ok(!q.some((x) => /габариты|пролёт/.test(x)), JSON.stringify(q));
});
