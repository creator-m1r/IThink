// Книга Риты: страницы (PDF/OCR) → главы, абзацы, переносы, таблица, подпись, знания. Синтетическая книга из
// четырёх страниц с колонтитулами и номерами; числа и тексты проверяются точно.
import test from 'node:test';
import assert from 'node:assert/strict';
import { linesFromItems, buildBook, extractKnowledge, bookToMarkdown } from '../../Rita/js/rita-book.mjs';

function line(text, x, y, { size = 10, w = null, h = null, bold = false, italic = false, conf = 1 } = {}) {
  const hh = h ?? size * 1.2;
  return { text, box: { x, y, w: w ?? Math.max(20, text.length * size * 0.55), h: hh }, size, bold, italic, conf };
}
const page = (index, lines, figures = []) => ({ index, width: 600, height: 800, lines, figures });
const header = (n) => line(`Конвейеры    ${n}`, 40, 10, { w: 200 });
const number = (n) => line(String(n), 290, 775, { w: 20 });

const pages = [
  page(1, [
    header(25),
    line('Глава 3. Ленточные конвейеры', 60, 100, { size: 16, bold: true, w: 380 }),
    line('Рольганг — это устройство для перемещения грузов.', 60, 140, { w: 350 }),
    line('Ширина ленты B = 500 мм.', 60, 154, { w: 250 }),
    line('Диаметр ролика не менее 89 мм.', 80, 170, { w: 280 }),
    line('3.2. Роликоопоры', 60, 200, { size: 12, w: 200 }),
    line('Лента опирается на роли-', 60, 230, { w: 250 }),
    line('коопоры, установленные на раме.', 60, 244, { w: 300 }),
    line('ГОСТ 22646-77 устанавливает профили ленты.', 60, 270, { w: 320 }),
    line('Рис. 12. Схема привода', 60, 310, { w: 220 }),
    line('Таблица 5. Параметры', 60, 470, { w: 220 }),
    line('Параметр  Значение  Ед.', 60, 490, { w: 300 }),
    line('Ширина  500  мм', 60, 504, { w: 300 }),
    line('Диаметр  89  мм', 60, 518, { w: 300 }),
    number(25),
  ], [{ id: 'fig12', box: { x: 100, y: 340, w: 220, h: 110 } }]),
  page(2, [
    header(26),
    line('Натяжение создаётся из-', 60, 130, { w: 240 }),
    line('за перемещения барабана.', 60, 144, { w: 260 }),
    line('нагрузка 200 кгс', 80, 170, { w: 150 }),
    line('давление 6 кгс/см²', 60, 200, { w: 180 }),
    line('Стандарт 22646-', 60, 230, { w: 160 }),
    line('77 действует.', 60, 244, { w: 120 }),
    line('Текст распознан неуверенно.', 60, 300, { conf: 0.5 }),
    line('1) Примечание к таблице.', 60, 650, { size: 8 }),
    number(26),
  ]),
  page(3, [header(27), line('Последняя страница книги.', 60, 100, { w: 220 }), number(27)]),
  page(4, [line('Приложение.', 60, 100, { w: 100 }), number(28)]),
];

test('linesFromItems: одна базовая линия, порядок по x, пробел при большом разрыве', () => {
  const lines = linesFromItems([
    { str: 'мир', x: 70, y: 10, w: 30, h: 10, size: 10 },
    { str: 'Привет', x: 10, y: 10.5, w: 50, h: 10, size: 10 },
    { str: '!', x: 61, y: 10.2, w: 3, h: 10, size: 10 },
    { str: 'Вторая', x: 10, y: 40, w: 50, h: 10, size: 10 },
  ]);
  assert.equal(lines.length, 2);
  assert.equal(lines[0].text, 'Привет! мир');
  assert.equal(lines[1].text, 'Вторая');
  assert.deepEqual(lines[0].box, { x: 10, y: 10, w: 90, h: 10.5 });
});

test('buildBook: колонтитулы, номера, заголовки, переносы, таблица, подпись', () => {
  const book = buildBook(pages, { title: 'Конвейеры', author: 'И. И. Иванов', year: 1977, source: 'scan.pdf' });

  assert.equal(book.pageCount, 4);
  assert.deepEqual(book.removed, { headers: 3, footers: 0, pageNumbers: 4, hyphens: 1 });
  assert.ok(!book.blocks.some((b) => b.text.includes('Конвейеры 2')));
  assert.ok(!book.blocks.some((b) => /^\d+$/.test(b.text)));

  const h1 = book.blocks.find((b) => b.kind === 'heading' && b.text.startsWith('Глава 3.'));
  assert.equal(h1.level, 1);
  const h2 = book.blocks.find((b) => b.kind === 'heading' && b.text === '3.2. Роликоопоры');
  assert.equal(h2.level, 2);
  assert.deepEqual(book.outline.map((x) => [x.level, x.text]), [[1, 'Глава 3. Ленточные конвейеры'], [2, '3.2. Роликоопоры']]);
  assert.ok(book.outline.every((x) => x.blockId && x.page === 1));

  const hyphenated = book.blocks.find((b) => b.kind === 'paragraph' && b.text.includes('коопоры'));
  assert.equal(hyphenated.text, 'Лента опирается на роликоопоры, установленные на раме.');
  assert.ok(!book.blocks.some((b) => /роли-/.test(b.text)));
  assert.ok(book.blocks.some((b) => b.text.includes('из-за перемещения')));
  assert.ok(book.blocks.some((b) => b.text.includes('22646-77 действует')));

  const p1 = book.blocks.find((b) => b.kind === 'paragraph' && b.text.startsWith('Рольганг'));
  const p2 = book.blocks.find((b) => b.kind === 'paragraph' && b.text.startsWith('Диаметр ролика'));
  assert.equal(p1.text, 'Рольганг — это устройство для перемещения грузов. Ширина ленты B = 500 мм.');
  assert.equal(p2.text, 'Диаметр ролика не менее 89 мм.');
  assert.notEqual(p1.id, p2.id);

  const table = book.blocks.find((b) => b.kind === 'table');
  assert.deepEqual(table.rows, [['Параметр', 'Значение', 'Ед.'], ['Ширина', '500', 'мм'], ['Диаметр', '89', 'мм']]);
  assert.equal(table.title, 'Таблица 5. Параметры');

  const caption = book.blocks.find((b) => b.kind === 'caption' && b.text.startsWith('Рис.'));
  assert.equal(caption.figureId, 'fig12');
  const figure = book.blocks.find((b) => b.kind === 'figure');
  assert.equal(figure.figureId, 'fig12');
  assert.equal(figure.page, 1);
  assert.ok(book.blocks.indexOf(figure) < book.blocks.indexOf(caption));

  const note = book.blocks.find((b) => b.kind === 'footnote');
  assert.equal(note.text, '1) Примечание к таблице.');
  assert.equal(note.page, 2);

  assert.equal(book.stats.lowConfidence.length, 1);
  assert.equal(book.stats.lowConfidence[0].text, 'Текст распознан неуверенно.');
  assert.equal(book.stats.lowConfidence[0].conf, 0.5);
  assert.equal(book.stats.blocks, book.blocks.length);

  assert.match(bookToMarkdown(book), /^# Конвейеры/m);
  assert.match(bookToMarkdown(book), /^# Глава 3\. Ленточные конвейеры$/m);
  assert.match(bookToMarkdown(book), /\| Ширина \| 500 \| мм \|/);
});

test('extractKnowledge: требования в СИ, ГОСТ, термин, таблица', () => {
  const book = buildBook(pages);
  const k = extractKnowledge(book);

  const width = k.requirements.find((r) => r.param === 'B');
  assert.equal(width.value, 500);
  assert.equal(width.unit, 'мм');
  assert.equal(width.relation, '=');
  assert.deepEqual(width.si, { value: 500, unit: 'mm' });
  assert.equal(width.page, 1);

  const diameter = k.requirements.find((r) => r.param === 'диаметр' && r.value === 89);
  assert.equal(diameter.relation, '≥');
  assert.equal(diameter.unit, 'мм');
  assert.deepEqual(diameter.si, { value: 89, unit: 'mm' });

  const load = k.requirements.find((r) => r.value === 200);
  assert.equal(load.unit, 'кгс');
  assert.equal(load.si.unit, 'N');
  assert.ok(Math.abs(load.si.value - 1961.33) <= 0.01);

  const pressure = k.requirements.find((r) => r.value === 6);
  assert.equal(pressure.unit, 'кгс/см²');
  assert.equal(pressure.si.unit, 'MPa');
  assert.ok(Math.abs(pressure.si.value - 0.5884) <= 0.0001);

  assert.ok(k.standards.some((s) => s.code === 'ГОСТ 22646-77' && s.page === 1));
  const term = k.terms.find((t) => t.term === 'Рольганг');
  assert.equal(term.page, 1);
  assert.equal(term.definition, 'устройство для перемещения грузов.');
  assert.equal(k.tables.length, 1);
  assert.equal(k.tables[0].title, 'Таблица 5. Параметры');
  assert.deepEqual(k.tables[0].rows[1], ['Ширина', '500', 'мм']);
});

test('buildBook: две колонки читаются слева направо, формула и заголовок N.N.N', () => {
  const p = page(1, [
    line('Левая первая строка.', 40, 100, { w: 220 }),
    line('Левая вторая строка.', 40, 114, { w: 220 }),
    line('Левая третья строка.', 40, 128, { w: 220 }),
    line('Правая первая строка.', 320, 100, { w: 220 }),
    line('Правая вторая строка.', 320, 114, { w: 220 }),
    line('Правая третья строка.', 320, 128, { w: 220 }),
    line('3.2.1. Ролики', 40, 170, { w: 180 }),
    line('F = m · a', 40, 200, { w: 120 }),
  ]);
  const book = buildBook([p]);
  const paragraphs = book.blocks.filter((b) => b.kind === 'paragraph');
  assert.equal(paragraphs[0].text, 'Левая первая строка. Левая вторая строка. Левая третья строка.');
  assert.equal(paragraphs[1].text, 'Правая первая строка. Правая вторая строка. Правая третья строка.');
  const h = book.blocks.find((b) => b.kind === 'heading');
  assert.equal(h.level, 3);
  assert.equal(h.text, '3.2.1. Ролики');
  assert.equal(book.blocks.find((b) => b.kind === 'formula').text, 'F = m · a');
});

test('extractKnowledge: т → кг, см и м → мм, ат → МПа', () => {
  const p = page(1, [
    line('Масса 2 т', 40, 100, { w: 120 }),
    line('Длина 3 м', 40, 120, { w: 120 }),
    line('Ширина 4 см', 40, 140, { w: 120 }),
    line('Давление 5 ат', 40, 160, { w: 140 }),
  ]);
  const k = extractKnowledge(buildBook([p]));
  assert.deepEqual(k.requirements.find((r) => r.value === 2).si, { value: 2000, unit: 'kg' });
  assert.deepEqual(k.requirements.find((r) => r.value === 3).si, { value: 3000, unit: 'mm' });
  assert.deepEqual(k.requirements.find((r) => r.value === 4).si, { value: 40, unit: 'mm' });
  const at = k.requirements.find((r) => r.value === 5);
  assert.equal(at.si.unit, 'MPa');
  assert.ok(Math.abs(at.si.value - 0.4903325) <= 1e-6);
});
