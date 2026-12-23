import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { createKnowledge, evaluateExpression, expressionNames } from '../../Rita/js/rita-knowledge.mjs';

const snapshot = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
const knowledge = createKnowledge(snapshot);

test('граф по настоящему снимку', () => {
  const monet = knowledge.entity('monet');
  assert.equal(monet.title_ru, 'Клод Моне');
  assert.ok(monet.facts.some((f) => f.predicate === 'born' && f.object === '1840'));
  assert.ok(monet.outgoing.some((l) => l.to_id === 'impressionism' && l.to_title_ru === 'Импрессионизм'));
  assert.ok(knowledge.neighbors('impression_sunrise').some((n) => n.entity.id === 'monet' && n.direction === 'incoming' && n.facts.some((f) => f.predicate === 'born')));
  assert.ok(knowledge.search('МОЦ').some((e) => e.id === 'mozart'));
  assert.equal(knowledge.search('').length, 50);
  assert.equal(knowledge.entity('missing'), null);
  assert.deepEqual(knowledge.neighbors('missing'), []);
});

test('безопасная арифметика и формулы снимка', () => {
  assert.equal(evaluateExpression('2+3*4'), 14);
  assert.equal(knowledge.solve('2+3*4').value, 14);
  assert.equal(evaluateExpression('2^3^2'), 512);
  assert.equal(evaluateExpression('sqrt(9)+sin(90)'), 4);
  assert.equal(evaluateExpression('tab(5,0,0,10,20)'), 10);
  assert.equal(evaluateExpression('round(-1.5)'), -1);
  assert.deepEqual(expressionNames('sqrt(a^2+b^2)+pi'), ['a', 'b']);
  assert.equal(knowledge.solveFormula('pythagorean', { a: 3, b: 4 }).result, 5);
  assert.equal(knowledge.solveFormula('ohms_law', { I: 2, R: 3 }).result, 6);
  assert.ok(Math.abs(knowledge.solveFormula('area_circle', { r: 5 }).result - 25 * Math.PI) < 1e-10);
  for (const expr of ['1/0', 'sqrt(-1)', '2+)', 'globalThis.alert(1)', 'tab(1,1,2,1,3)', '1e999', '2**3', '('.repeat(70) + '1' + ')'.repeat(70), '1'.repeat(4097)]) assert.throws(() => evaluateExpression(expr), expr);
  assert.throws(() => knowledge.solve('1/0'));
  assert.throws(() => knowledge.solveFormula('area_circle', {}));
  assert.throws(() => knowledge.solveFormula('missing', {}));
});

test('рассказы и книги из снимка', () => {
  const bio = knowledge.story('monet');
  assert.match(bio.text, /Родился в 1840 году/);
  assert.equal(bio.text, bio.sentences.join(' '));
  assert.ok(bio.source_facts.some((f) => f.predicate === 'born'));
  assert.match(knowledge.story('morisot').text, /Родилась/);
  assert.match(knowledge.story('impression_sunrise').text, /Автор: Клод Моне/);
  assert.match(knowledge.story('impressionism').text, /Клод Моне/);
  const book = knowledge.bookSummary('war_and_peace');
  assert.equal(book.author, 'Лев Толстой');
  assert.match(book.text, /война, семья, история/);
  assert.throws(() => knowledge.story('missing'));
  assert.throws(() => knowledge.bookSummary('missing'));
  const minimal = createKnowledge({ tables: { book: [{ id: 'j', title: 'Журнал', genre: 'журнал', plot: 'Обзор.', themes: 'наука' }] } });
  assert.equal(minimal.journalSummary('j').text, '«Журнал» — журнал. Обзор. Темы: наука.');
});
