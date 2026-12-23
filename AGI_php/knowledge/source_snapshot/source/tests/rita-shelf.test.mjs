import test from 'node:test';
import assert from 'node:assert/strict';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { buildBook } from '../../Rita/js/rita-book.mjs';
import { createShelf, restoreShelf, applyToProduct, proposalPhrase } from '../../Rita/js/rita-shelf.mjs';

const L = (text, x, y, size = 10, extra = {}) => ({ text, box: { x, y, w: text.length * size * 0.5, h: size }, size, bold: false, italic: false, conf: 1, ...extra });
const page = (index, lines) => ({ index, width: 400, height: 600, lines, figures: [] });
const book1 = buildBook([
  page(0, [L('Глава 2. Ленточные конвейеры', 100, 40, 14, { bold: true }), L('Ширина ленты B = 500 мм', 50, 80), L('Шаг роликоопор на рабочей ветви 1200 мм', 50, 100), L('Диаметр ролика не менее 89 мм', 50, 120)]),
  page(1, [L('Рольганг — конвейер из вращающихся роликов, служит для перемещения грузов.', 50, 80)]),
], { title: 'Конвейеры', author: 'Иванов И. И.', year: 1958 });
const book2 = buildBook([page(0, [L('Шаг роликоопор 1000 мм на холостой ветви.', 50, 80)])], { title: 'Рольганги', author: 'Петров', year: 1960 });

test('s7: поиск по основам и числам, обе книги, страницы', () => {
  const shelf = createShelf({ books: [] }); shelf.add(book1, { id: 'b1' }); shelf.add(book2, { id: 'b2' });
  const hits = shelf.search('шаг роликоопор', { limit: 5 });
  assert.ok(hits.length >= 2, JSON.stringify(hits));
  assert.deepEqual(new Set(hits.slice(0, 2).map((h) => h.bookId)), new Set(['b1', 'b2']));
  assert.ok(hits.every((h) => typeof h.page === 'number'));
  assert.ok(shelf.search('ролики').some((h) => /роликоопор|роликов/.test(h.text)), 'основа находит роликоопор/роликов');
  assert.ok(shelf.search('89 мм').some((h) => /89/.test(h.text)), 'число с единицей');
});

test('s7: цитата — книга, страница, отрывок ≤ 300', () => {
  const shelf = createShelf(); shelf.add(book1, { id: 'b1' });
  const hit = shelf.search('89 мм')[0];
  const c = shelf.cite(hit);
  assert.equal(c.title, 'Конвейеры');
  assert.equal(c.author, 'Иванов И. И.');
  assert.ok(c.quote.length <= 300 && /89/.test(c.quote));
});

test('s7: применение к конвейеру — предложения, конфликт шага, ничего не применено', () => {
  const kb = createRita(loadSnapshot()).kb;
  const shelf = createShelf(); shelf.add(book1, { id: 'b1' }); shelf.add(book2, { id: 'b2' });
  const r = applyToProduct(shelf, 'конвейер', { kb });
  const width = r.proposals.find((p) => p.param === 'W');
  assert.ok(width && width.value === 500, JSON.stringify(r.proposals));
  assert.ok(width.source.bookId && typeof width.source.page === 'number');
  assert.ok(r.conflicts.some((c) => c.param === 'pitch' && c.values.some((v) => v.value === 1200) && c.values.some((v) => v.value === 1000)), JSON.stringify(r.conflicts));
  assert.ok(r.questions.length > 0, 'чего книга не дала — вопросы');
});

test('s7: фраза предложений доходит до изделия (ширина 500)', () => {
  const kb = createRita(loadSnapshot()).kb;
  const shelf = createShelf(); shelf.add(book1, { id: 'b1' });
  const r = applyToProduct(shelf, 'конвейер', { kb });
  const phrase = proposalPhrase('конвейер', r.proposals);
  const product = createRita(loadSnapshot()).product(phrase);
  assert.ok(product, phrase);
  assert.equal(Number(product.params.W), 500, `${phrase} → ${JSON.stringify(product.params)}`);
});

test('s7: serialize → restoreShelf даёт тот же поиск', () => {
  const shelf = createShelf(); shelf.add(book1, { id: 'b1' }); shelf.add(book2, { id: 'b2' });
  const before = shelf.search('шаг роликоопор', { limit: 5 }).map((h) => `${h.bookId}:${h.blockId}`);
  const restored = restoreShelf(shelf.serialize());
  const after = restored.search('шаг роликоопор', { limit: 5 }).map((h) => `${h.bookId}:${h.blockId}`);
  assert.deepEqual(after, before);
});

test('s7: скорость поиска по 30 книгам × 200 блоков', () => {
  const shelf = createShelf();
  for (let b = 0; b < 30; b += 1) {
    const blocks = Array.from({ length: 200 }, (_, j) => ({ id: `b${j}`, kind: 'paragraph', page: Math.floor(j / 50), text: `строка ${j} ролик шаг ${j * 10} конвейер деталь ${b}` }));
    shelf.add({ title: `Книга ${b}`, author: '', year: 1900 + b, blocks }, { id: `k${b}` });
  }
  const t0 = performance.now();
  const hits = shelf.search('шаг ролик', { limit: 5 });
  const ms = performance.now() - t0;
  assert.equal(hits.length, 5);
  assert.ok(ms < 100, `поиск ${ms.toFixed(1)} мс`); // цель в задании ≤ 20 мс; порог с запасом на CI
});
