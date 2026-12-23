import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { createReason } from '../../Rita/js/rita-reason.mjs';

const snapshot = JSON.parse(readFileSync(new URL('../../Rita/snapshot/kb.json', import.meta.url), 'utf8'));
const reason = createReason(snapshot);

test('ответы и объяснения по настоящей базе', () => {
  assert.match(reason.explain('heart').text, /кровеносная/i);
  assert.match(reason.explain('heart').text, /перекачивать кровь/i);
  assert.equal(reason.qa('столица Франции?').entity, 'france');
  assert.match(reason.qa('столица Франции?').answer, /Париж/);
  assert.match(reason.qa('где находится Нил?').answer, /Африка/);
  assert.match(reason.qa('где Неизвестноград?').answer, /не знаю/i);
  assert.throws(() => reason.explain('unknown'));
});

test('транзитивный вывод и циклы', () => {
  assert.deepEqual(reason.deduce('volga', 'located_in').reachable, ['russia', 'eurasia']);
  const r = createReason({ tables: { link: [
    { from_id: 'a', to_id: 'c', rel: 'r' }, { from_id: 'a', to_id: 'b', rel: 'r' },
    { from_id: 'b', to_id: 'a', rel: 'r' }, { from_id: 'c', to_id: 'd', rel: 'r' },
  ] } });
  assert.deepEqual(r.deduce('a', 'r').reachable, ['b', 'c', 'd']);
});

test('сравнение и аналогия учитывают множества значений и признаки', () => {
  const r = createReason({ tables: {
    entity: [{ id: 'a', kind: 'k', title_ru: 'Первый' }, { id: 'b', kind: 'k', title_ru: 'Второй' }],
    link: [{ from_id: 'a', rel: 'r', to_id: 'x' }, { from_id: 'b', rel: 'r', to_id: 'y' }],
    fact: [{ subject: 'a', predicate: 'p', object: 'общее' }, { subject: 'a', predicate: 'p', object: 'общее' }, { subject: 'b', predicate: 'p', object: 'общее' }],
    answer_tpl: [{ id: 'compare', template: 'Общее: {common}. Различия: {different}.' }],
  } });
  const comparison = r.compare('a', 'b');
  assert.deepEqual(comparison.common, [{ source: 'kind', predicate: 'kind', values: ['k'] }, { source: 'fact', predicate: 'p', values: ['общее'] }]);
  assert.deepEqual(comparison.different, [{ source: 'link', predicate: 'r', a: ['x'], b: ['y'] }]);
  assert.match(comparison.text, /Первый — x; Второй — y/);
  assert.deepEqual(r.analogy('a').map(x => [x.id, x.score]), [['a', 2], ['b', 2]]);
  assert.equal(r.analogy('a', 1).length, 1);
  assert.throws(() => r.compare('a', 'missing'));
});

test('проценты, статистика и вероятность', () => {
  const { math } = reason;
  assert.equal(math.percent({ n: 200, p: 15 }).result, 30);
  assert.equal(math.percent({ part: 3, whole: 12 }).result, 25);
  assert.deepEqual(math.stats([8, -2, 4, 2]), { sum: 12, count: 4, mean: 3, median: 3, range: 10 });
  assert.deepEqual(math.stats({ values: [3, 1, 4, 1, 5] }), { sum: 14, count: 5, mean: 2.8, median: 3, range: 4 });
  assert.deepEqual(math.probability({ favorable: 1, total: 4 }), { fraction: 0.25, percent: 25 });
  assert.throws(() => math.percent({ part: 1, whole: 0 }));
  assert.throws(() => math.stats([1, null]));
  assert.throws(() => math.probability({ favorable: 0.5, total: 4 }));
});

test('логика: приоритет, импликация и таблица истинности без исполнения кода', () => {
  const { truth } = reason.math;
  const result = truth('a and b', { a: false, b: true });
  assert.equal(result.result, false);
  assert.deepEqual(result.table.map(row => row.result), [false, false, false, true]);
  assert.equal(truth('a implies b implies c', { a: false, b: true, c: false }).result, true);
  assert.equal(truth('not (a or b) xor a', { a: false, b: false }).result, true);
  assert.throws(() => truth('a or b', { a: true }));
  assert.throws(() => truth('a;exit', { a: true }));
  assert.throws(() => truth('a', { a: 1 }));
});
