// Word Риты: книга → OOXML (.docx) → обратно текст. Проверяются части упаковки, стили заголовков, таблица,
// рисунок со связью rId, свойства документа и сохранение спецсимволов.
import test from 'node:test';
import assert from 'node:assert/strict';
import { bookToDocx, docxToText } from '../../Rita/js/rita-docx.mjs';
import { unzip } from '../../assets/js/cad/cad-formats.mjs';

const PNG_1X1 = Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAFgwJ/lZc9WQAAAABJRU5ErkJggg==', 'base64');

const block = (kind, text, extra = {}) => ({ id: `b${kind}${text.length}`, kind, level: 0, text, page: 1, box: { x: 0, y: 0, w: 1, h: 1 }, rows: null, figureId: null, conf: 1, ...extra });

const book = {
  title: 'Конвейеры и роликоопоры',
  author: 'И. И. Иванов',
  year: '1977',
  source: 'scan: book.pdf',
  pageCount: 2,
  blocks: [
    block('heading', 'Глава 3. Ленточные конвейеры', { level: 1 }),
    block('paragraph', 'Ширина ленты B = 500 мм.'),
    block('table', 'Параметр | Значение | Ед.', {
      rows: [['Параметр', 'Значение', 'Ед.'], ['Ширина', '500', 'мм'], ['Диаметр', '89', 'мм']],
    }),
    block('figure', '', { figureId: 'fig12' }),
    block('caption', 'Рис. 12. Схема привода', { figureId: 'fig12' }),
    block('heading', '3.2. Роликоопоры', { level: 2, page: 2 }),
    block('paragraph', 'Спецсимволы: <tag> & "ё" № § ×.', { page: 2 }),
  ],
};

test('bookToDocx: все части OOXML, стиль Heading1, таблица 3×3, рисунок и связь rId', async () => {
  const bytes = bookToDocx(book, { images: { fig12: { bytes: new Uint8Array(PNG_1X1), type: 'png', widthPx: 1, heightPx: 1 } }, lang: 'ru-RU' });
  assert.ok(bytes instanceof Uint8Array);
  const files = await unzip(bytes);
  for (const name of ['[Content_Types].xml', '_rels/.rels', 'docProps/core.xml', 'docProps/app.xml', 'word/document.xml',
    'word/styles.xml', 'word/_rels/document.xml.rels', 'word/media/image1.png']) {
    assert.ok(files.has(name), `нет части ${name}`);
  }
  const doc = new TextDecoder().decode(files.get('word/document.xml'));
  const rels = new TextDecoder().decode(files.get('word/_rels/document.xml.rels'));
  const core = new TextDecoder().decode(files.get('docProps/core.xml'));
  const styles = new TextDecoder().decode(files.get('word/styles.xml'));

  assert.match(doc, /<w:pStyle w:val="Heading1"\/>/);
  assert.match(doc, /<w:pStyle w:val="Heading2"\/>/);
  assert.match(doc, /<w:pStyle w:val="Caption"\/>/);
  assert.equal((doc.match(/<w:tr[ >]/g) ?? []).length, 3);
  assert.match(doc, /<w:tbl>/);
  assert.match(doc, /<w:drawing>/);
  assert.match(doc, /<wp:inline /);
  const embed = /r:embed="(rId\d+)"/.exec(doc);
  assert.ok(embed);
  assert.match(rels, new RegExp(`Id="${embed[1]}"[^>]*Target="media/image1\\.png"`));
  assert.match(styles, /w:styleId="FootnoteText"/);
  assert.match(styles, /w:name w:val="Сноска"/);
  assert.match(styles, /Times New Roman/);
  assert.match(styles, /w:lang w:val="ru-RU"/);
  assert.match(core, /<dc:title>Конвейеры и роликоопоры<\/dc:title>/);
  assert.match(core, /<dc:creator>И\. И\. Иванов<\/dc:creator>/);
  assert.match(core, /<dc:description>scan: book\.pdf<\/dc:description>/);
  assert.deepEqual([...files.get('word/media/image1.png')], [...PNG_1X1]);
});

test('docxToText: все абзацы и заголовки по порядку, спецсимволы сохранены', async () => {
  const text = await docxToText(bookToDocx(book, { images: { fig12: { bytes: new Uint8Array(PNG_1X1), type: 'png', widthPx: 1, heightPx: 1 } } }));
  const parts = [
    'Конвейеры и роликоопоры',
    'Глава 3. Ленточные конвейеры',
    'Ширина ленты B = 500 мм.',
    'Параметр',
    'Ширина',
    'Рис. 12. Схема привода',
    '3.2. Роликоопоры',
    'Спецсимволы: <tag> & "ё" № § ×.',
  ];
  let at = -1;
  for (const part of parts) {
    const next = text.indexOf(part, at + 1);
    assert.ok(next > at, `«${part}» не найдено по порядку`);
    at = next;
  }
  assert.ok(text.includes('Спецсимволы: <tag> & "ё" № § ×.'));
  assert.ok(!text.includes('&lt;tag&gt;'));
});

test('bookToDocx: pageBreaks вставляет разрыв страницы между страницами источника', async () => {
  const files = await unzip(bookToDocx(book, { pageBreaks: true }));
  const doc = new TextDecoder().decode(files.get('word/document.xml'));
  assert.match(doc, /<w:br w:type="page"\/>/);
});
