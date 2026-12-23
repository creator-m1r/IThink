// Обучение Риты по прогону 2000 (D-83): принятые слова, цвета и изделие «вешалка»; ошибочные догадки отклонены.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';

const { tables } = loadSnapshot();
const has = (form, concept) => tables.lexeme.some((l) => l.form === form && l.concept === concept);

test('обучение: принятые слова (стена, бок, беж, листовая, цвета)', () => {
  for (const [form, concept] of [
    ['стена', 'cue:wall'], ['бок', 'dir:right'], ['беж', 'mat:#d9c7a3'],
    ['листов', 'part:лист'], ['охр', 'mat:#cc7722'], ['бронз', 'mat:#cd7f32'], ['желт', 'mat:#e6d24a'],
  ]) assert.ok(has(form, concept), `${form} → ${concept}`);
});

test('обучение: ошибочные догадки отклонены', () => {
  assert.ok(!has('стендов', 'cue:wall'), 'стенд — не стена');
  assert.ok(!has('dir', 'cue:diam'), 'dir — не диаметр');
});

test('обучение: изделие «вешалка» — пластина с отверстием и скруглением', () => {
  const r1 = createRita(loadSnapshot());
  const w = r1.product('Вешалка для полотенец 200×40×5 с отверстием 12 и скруглением 4');
  assert.equal(w?.name, 'вешалка');
  assert.deepEqual([w.params.L, w.params.W, w.params.t, w.params.d, w.params.r], [200, 40, 5, 12, 4]);
  assert.deepEqual(w.commands.map((c) => c.cmd), ['box', 'hole', 'fillet']);
  const h = r1.product('Вешалка для одежды длиной 150, шириной 50, отверстие 10, скругление 3');
  assert.equal(h?.name, 'вешалка');
  assert.deepEqual([h.params.L, h.params.W, h.params.d, h.params.r], [150, 50, 10, 3]);
});

test('обучение: цвета доходят до команды', () => {
  const r1 = createRita(loadSnapshot());
  const pick = (t) => r1.sort(t).commands.find((c) => c.cmd === 'color')?.args?.color;
  assert.equal(pick('покрась в беж'), '#d9c7a3');
  assert.equal(pick('покрась в охру'), '#cc7722');
  assert.equal(pick('покрась в бронзу'), '#cd7f32');
  assert.equal(pick('покрась в жёлтый'), '#e6d24a');
});
