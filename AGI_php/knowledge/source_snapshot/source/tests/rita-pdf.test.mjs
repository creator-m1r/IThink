// Читатель PDF (Rita/js/rita-pdf.mjs): свой лексер объектов, таблица ссылок (классическая, /Prev,
// /XRef-поток, /ObjStm, запасной поиск), фильтры и предикторы, текст с координатами и кеглем через ToUnicode/
// Encoding/Differences, картинки и признак скана. PDF собираются здесь же — файлы не нужны, кроме образца macOS.
import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { deflateSync } from 'node:zlib';
import { readPdf, openPdf } from '../../Rita/js/rita-pdf.mjs';

const LAT = (s) => Buffer.from(s, 'latin1');
const B = (...parts) => Buffer.concat(parts);
const near = (a, b, eps = 0.5) => Math.abs(a - b) <= eps;

/** Строки страницы: items на одной высоте (y ±2) слева направо; пробелы сжимаются, пустые строки — прочь. */
function linesOf(page) {
  const rows = [];
  for (const it of page.items) {
    let row = rows.find((r) => Math.abs(r.y - it.y) <= 2);
    if (!row) { row = { y: it.y, items: [] }; rows.push(row); }
    row.items.push(it);
  }
  return rows.sort((a, b) => a.y - b.y)
    .map((r) => r.items.sort((a, b) => a.x - b.x).map((i) => i.str).join('').replace(/\s+/g, ' ').trim())
    .filter((s) => s.length);
}

const content = (text, size = 12, x = 72, y = 700) =>
  `BT /F1 ${size} Tf 1 0 0 1 ${x} ${y} Tm (${text}) Tj ET`;

const helvetica = (first = 32, last = 126) => {
  const widths = Array(last - first + 1).fill(500).join(' ');
  return LAT(`<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding /FirstChar ${first} /LastChar ${last} /Widths [${widths}] >>`);
};

const streamBody = (dict, data) => {
  const d = Buffer.isBuffer(data) ? data : LAT(data);
  return B(LAT(`<< ${dict} /Length ${d.length} >>\nstream\n`), d, LAT('\nendstream'));
};

/** Классический PDF: объекты 1…max, xref-таблица, trailer. */
function buildClassic(objects, { root = 1, version = '1.4', trailerExtra = '', info = null } = {}) {
  const max = Math.max(...objects.keys());
  const parts = [];
  let pos = 0;
  const push = (b) => { parts.push(b); pos += b.length; };
  push(LAT(`%PDF-${version}\n%\xe2\xe3\xcf\xd3\n`));
  const offsets = {};
  for (let n = 1; n <= max; n++) {
    const body = objects.get(n);
    if (!body) continue;
    offsets[n] = pos;
    push(LAT(`${n} 0 obj\n`));
    push(body);
    push(LAT('\nendobj\n'));
  }
  const xrefAt = pos;
  const rows = [LAT(`xref\n0 ${max + 1}\n0000000000 65535 f \n`)];
  for (let n = 1; n <= max; n++) {
    rows.push(offsets[n] != null
      ? LAT(`${String(offsets[n]).padStart(10, '0')} 00000 n \n`)
      : LAT('0000000000 65535 f \n'));
  }
  push(B(...rows));
  push(LAT(`trailer\n<< /Size ${max + 1} /Root ${root} 0 R ${info ? `/Info ${info} 0 R ` : ''}${trailerExtra}>>\nstartxref\n${xrefAt}\n%%EOF\n`));
  return { buf: B(...parts), xrefAt, offsets, size: max + 1 };
}

/** Простая страница с текстом (Helvetica) — основа многих проверок. */
function textPdf(text, extra = {}) {
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', content(text))],
    [5, helvetica()],
  ]);
  return buildClassic(objects, extra);
}

/** Добавить ревизию (инкрементальное обновление) к классическому PDF. */
function appendRevision(base, objects, { root = 1, extra = '' } = {}) {
  const parts = [base.buf];
  let pos = base.buf.length;
  const push = (b) => { parts.push(b); pos += b.length; };
  const offsets = [];
  for (const n of [...objects.keys()].sort((a, b) => a - b)) {
    offsets.push([n, pos]);
    push(LAT(`${n} 0 obj\n`));
    push(objects.get(n));
    push(LAT('\nendobj\n'));
  }
  const xrefAt = pos;
  let x = 'xref\n';
  for (const [n, off] of offsets) x += `${n} 1\n${String(off).padStart(10, '0')} 00000 n \n`;
  push(LAT(x));
  const size = Math.max(base.size, ...objects.keys()) + 1;
  push(LAT(`trailer\n<< /Size ${size} /Root ${root} 0 R /Prev ${base.xrefAt} ${extra}>>\nstartxref\n${xrefAt}\n%%EOF\n`));
  return { buf: B(...parts), xrefAt, size };
}

/** PNG Up (предиктор 12) по строкам фиксированной длины. */
function pngUpEncode(rows, rowLen) {
  const out = [];
  let prev = new Uint8Array(rowLen);
  for (const row of rows) {
    const r = Uint8Array.from(row);
    out.push(2);
    for (let i = 0; i < rowLen; i++) out.push((r[i] - prev[i]) & 255);
    prev = r;
  }
  return Buffer.from(out);
}

function lzwEncode(bytes, early = 1) {
  const codes = [];
  let codeLen = 9, next = 258;
  const dict = new Map();
  for (let i = 0; i < 256; i++) dict.set(String.fromCharCode(i), i);
  const emit = (code) => codes.push([code, codeLen]);
  emit(256);
  let w = null;
  for (const b of bytes) {
    const c = String.fromCharCode(b);
    if (w == null) { w = c; continue; }
    const wc = w + c;
    if (dict.has(wc)) { w = wc; continue; }
    emit(dict.get(w));
    if (next < 4096) {
      dict.set(wc, next++);
      if (next + early === (1 << codeLen) && codeLen < 12) codeLen++;
    }
    w = c;
  }
  if (w != null) emit(dict.get(w));
  emit(257);
  const bits = [];
  for (const [code, len] of codes) for (let i = len - 1; i >= 0; i--) bits.push((code >> i) & 1);
  const out = Buffer.alloc(Math.ceil(bits.length / 8));
  bits.forEach((bit, i) => { if (bit) out[i >> 3] |= 0x80 >> (i & 7); });
  return out;
}

function runLengthEncode(data) {
  const out = [];
  for (let i = 0; i < data.length; i += 128) {
    const chunk = data.subarray(i, i + 128);
    out.push(chunk.length - 1, ...chunk);
  }
  out.push(128);
  return Buffer.from(out);
}

function ascii85Encode(data) {
  const out = [];
  for (let i = 0; i < data.length; i += 4) {
    const chunk = data.subarray(i, i + 4);
    let v = 0;
    for (let k = 0; k < 4; k++) v = v * 256 + (chunk[k] ?? 0);
    if (v === 0 && chunk.length === 4) { out.push('z'); continue; }
    const chars = [];
    for (let k = 0; k < 5; k++) { chars.unshift(String.fromCharCode(33 + (v % 85))); v = Math.floor(v / 85); }
    out.push(chars.join('').slice(0, chunk.length + 1));
  }
  return out.join('') + '~>';
}

test('Образец macOS: 612×792, строки сверху вниз как в книге, кегль 12 у заголовка и строк', async () => {
  const buf = readFileSync(new URL('./fixtures/cups-book.pdf', import.meta.url));
  const t0 = performance.now();
  const r = await readPdf(buf);
  const ms = performance.now() - t0;
  assert.equal(r.version, '1.3');
  assert.equal(r.pageCount, 1);
  assert.equal(r.pages.length, 1);
  assert.equal(r.pages[0].width, 612);
  assert.equal(r.pages[0].height, 792);
  assert.equal(r.pages[0].rotate, 0);
  assert.equal(r.encrypted, false);
  const lines = linesOf(r.pages[0]);
  assert.deepEqual(lines, [
    'Глава 3. Ленточные конвейеры',
    'Ширина ленты B = 500 мм, скорость v = 1,6 м/с.',
    'Диаметр ролика не менее 89 мм (ГОСТ 22646-77).',
    'Таблица 5. Шаг роликоопор, мм',
  ]);
  // Кегль: у заголовка и строк он один и тот же (моноширинный вывод Quartz), по матрице 12 × Tm.
  const first = r.pages[0].items.filter((i) => Math.abs(i.y - r.pages[0].items[0].y) <= 0.5);
  const sizes = [...new Set(first.map((i) => Math.round(i.size * 1000) / 1000))];
  assert.deepEqual(sizes, [12]);
  for (const line of lines) {
    const ys = r.pages[0].items.filter((i) => line.includes(i.str.trim()) && i.str.trim()).map((i) => i.size);
    for (const s of ys) assert.ok(s > 0, 'кегль больше нуля');
  }
  assert.ok(ms < 5000, `чтение образца ${ms.toFixed(1)} мс`);
  console.log(`cups-book.pdf: ${ms.toFixed(1)} мс, ${r.pages[0].items.length} фрагментов текста`);
});

test('Helvetica WinAnsi: Tm и Td дают x=72, y=высота−700, вторая строка ниже на 14 pt', async () => {
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', 'BT /F1 12 Tf 1 0 0 1 72 700 Tm (Hello) Tj 0 -14 Td (World) Tj ET')],
    [5, helvetica()],
  ]);
  const r = await readPdf(buildClassic(objects).buf);
  const hs = r.pages[0].items.filter((i) => i.str === 'Hello');
  const ws = r.pages[0].items.filter((i) => i.str === 'World');
  assert.equal(hs.length, 1);
  assert.equal(ws.length, 1);
  assert.ok(near(hs[0].x, 72), `x ${hs[0].x}`);
  assert.ok(near(hs[0].y, 792 - 700), `y ${hs[0].y}`);
  assert.ok(near(ws[0].x, 72), `x второй ${ws[0].x}`);
  assert.ok(near(ws[0].y, 792 - 700 + 14), `y второй ${ws[0].y}`);
  assert.ok(near(ws[0].y - hs[0].y, 14), 'вторая строка ниже на 14 pt');
  assert.ok(near(hs[0].size, 12), 'кегль 12');
  // Ширина: 5 знаков × 500/1000 × 12 = 30 pt.
  assert.ok(near(hs[0].w, 30), `ширина ${hs[0].w}`);
});

test('Type0 Identity-H + ToUnicode (bfrange-массив): «Привет, конвейер» без искажений', async () => {
  const text = 'Привет, конвейер';
  const codes = text.split('').map((_, i) => (i + 1).toString(16).padStart(4, '0')).join('');
  const dst = text.split('').map((ch) => `<${ch.charCodeAt(0).toString(16).padStart(4, '0')}>`).join('');
  const cmap = `/CIDInit /ProcSet findresource begin
12 dict begin
begincmap
1 begincodespacerange
<0000><FFFF>
endcodespacerange
1 beginbfrange
<0001><0010>[${dst}]
endbfrange
endcmap
end
end`;
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 6 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', `BT /F1 12 Tf 1 0 0 1 72 700 Tm <${codes}> Tj ET`)],
    [5, streamBody('', cmap)],
    [6, LAT('<< /Type /Font /Subtype /Type0 /BaseFont /TestCyr /Encoding /Identity-H /DescendantFonts [7 0 R] /ToUnicode 5 0 R >>')],
    [7, LAT('<< /Type /Font /Subtype /CIDFontType2 /BaseFont /TestCyr /CIDSystemInfo << /Registry (Adobe) /Ordering (Identity) /Supplement 0 >> /DW 1000 >>')],
  ]);
  const r = await readPdf(buildClassic(objects, { version: '1.5' }).buf);
  const items = r.pages[0].items;
  assert.equal(items.map((i) => i.str).join(''), text);
  assert.ok(near(items[0].x, 72) && near(items[0].y, 92), 'место строки');
  assert.ok(items.every((i) => i.size === 12));
  assert.ok(!items.some((i) => /\uFFFD/.test(i.str)), 'нет символа замены');
});

test('Простой TrueType /Differences: afii10017, afii10018 → «АБ»', async () => {
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', 'BT /F1 20 Tf 72 700 Td <C0C1> Tj ET')],
    [5, LAT('<< /Type /Font /Subtype /TrueType /BaseFont /TestCyr /Encoding << /Type /Encoding /Differences [192 /afii10017 /afii10018] >> /FirstChar 192 /LastChar 193 /Widths [600 600] >>')],
  ]);
  const r = await readPdf(buildClassic(objects).buf);
  assert.equal(r.pages[0].items.map((i) => i.str).join(''), 'АБ');
  assert.ok(near(r.pages[0].items[0].size, 20));
});

test('PDF 1.5: таблица ссылок потоком /XRef + объекты в /ObjStm читаются', async () => {
  const contentData = deflateSync(LAT('BT /F1 12 Tf 72 700 Td (Compressed PDF) Tj ET'));
  const font = `<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding /FirstChar 32 /LastChar 126 /Widths [${Array(95).fill(500).join(' ')}] >>`;
  const compressed = [
    [1, '<< /Type /Catalog /Pages 2 0 R >>'],
    [2, '<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>'],
    [3, '<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>'],
    [5, font],
  ];
  let header = '', body = '';
  compressed.forEach(([n, src], i) => {
    header += `${n} ${body.length} `;
    body += `${src}\n`;
    void i;
  });
  const objStmData = LAT(header + body);
  const objStmFirst = header.length;
  const parts = [];
  let pos = 0;
  const push = (b) => { parts.push(b); pos += b.length; };
  push(LAT('%PDF-1.5\n%\xe2\xe3\xcf\xd3\n'));
  const offsets = {};
  offsets[4] = pos;
  push(LAT('4 0 obj\n'));
  push(streamBody('/Filter /FlateDecode', contentData));
  push(LAT('\nendobj\n'));
  offsets[6] = pos;
  push(LAT('6 0 obj\n'));
  push(streamBody(`/Type /ObjStm /N ${compressed.length} /First ${objStmFirst}`, objStmData));
  push(LAT('\nendobj\n'));
  offsets[7] = pos;
  const W = [1, 2, 2];
  const row = (type, a, b) => Buffer.from([type, (a >> 8) & 255, a & 255, (b >> 8) & 255, b & 255]);
  const rows = [row(0, 0, 0)];
  rows.push(row(2, 6, 0));
  rows.push(row(2, 6, 1));
  rows.push(row(2, 6, 2));
  rows.push(row(1, offsets[4], 0));
  rows.push(row(2, 6, 3));
  rows.push(row(1, offsets[6], 0));
  rows.push(row(1, offsets[7], 0));
  const xrefData = deflateSync(Buffer.concat(rows));
  push(LAT('7 0 obj\n'));
  push(B(streamBody(`/Type /XRef /Size 8 /W [${W.join(' ')}] /Index [0 8] /Root 1 0 R /Filter /FlateDecode`, xrefData), LAT('\nendobj\n')));
  push(LAT(`startxref\n${offsets[7]}\n%%EOF\n`));
  const buf = B(...parts);
  const opened = await openPdf(buf);
  assert.ok(opened.entries instanceof Map);
  assert.equal(opened.entries.get(4).type, 1);
  assert.equal(opened.entries.get(1).type, 2);
  assert.equal(opened.entries.get(1).stream, 6);
  const r = await readPdf(buf);
  assert.equal(r.pageCount, 1);
  assert.equal(r.pages[0].items.map((i) => i.str).join(''), 'Compressed PDF');
  assert.equal(r.pages[0].width, 612);
  // Тот же файл с испорченным startxref: запасной поиск находит ObjStm и разворачивает объекты.
  const s = buf.toString('latin1');
  const sx = s.lastIndexOf('startxref');
  const nl = s.indexOf('\n', sx) + 1;
  const end = s.indexOf('\n', nl);
  const corrupt = B(LAT(s.slice(0, nl)), LAT('1'.padEnd(end - nl, ' ')), LAT(s.slice(end)));
  const rf = await readPdf(corrupt);
  assert.equal(rf.pages[0].items.map((i) => i.str).join(''), 'Compressed PDF');
});

test('Инкрементальное обновление: новая ревизия меняет текст страницы', async () => {
  const base = textPdf('OLD TEXT');
  const rev2 = appendRevision(base, new Map([
    [4, streamBody('', content('NEW TEXT'))],
  ]));
  const r = await readPdf(rev2.buf);
  const text = r.pages[0].items.map((i) => i.str).join('');
  assert.match(text, /NEW TEXT/);
  assert.doesNotMatch(text, /OLD/);
  assert.equal(r.pageCount, 1);
});

test('Картинка Flate DeviceRGB 2×2: пиксели RGBA и место на странице', async () => {
  const pixels = Buffer.from([
    255, 0, 0, 0, 255, 0,
    0, 0, 255, 255, 255, 0,
  ]);
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 200 200] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /XObject << /Im1 5 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', 'q 100 0 0 50 10 20 cm /Im1 Do Q')],
    [5, streamBody('/Type /XObject /Subtype /Image /Width 2 /Height 2 /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode', deflateSync(pixels))],
  ]);
  const r = await readPdf(buildClassic(objects).buf);
  assert.equal(r.pages[0].items.length, 0);
  assert.equal(r.pages[0].images.length, 1);
  const im = r.pages[0].images[0];
  assert.equal(im.pixelWidth, 2);
  assert.equal(im.pixelHeight, 2);
  assert.equal(im.filter, 'FlateDecode');
  assert.equal(im.colorSpace, 'DeviceRGB');
  assert.equal(im.bpc, 8);
  assert.ok(near(im.x, 10), `x ${im.x}`);
  assert.ok(near(im.w, 100), `w ${im.w}`);
  assert.ok(near(im.h, 50), `h ${im.h}`);
  assert.ok(near(im.y, 200 - 20 - 50), `y ${im.y}`);
  assert.equal(im.decoded.width, 2);
  assert.equal(im.decoded.height, 2);
  assert.deepEqual([...im.decoded.data], [
    255, 0, 0, 255, 0, 255, 0, 255,
    0, 0, 255, 255, 255, 255, 0, 255,
  ]);
  assert.equal(r.pages[0].scanned, false);
});

test('DCT-картинка на всю страницу без текста → scanned, байты целы', async () => {
  const jpeg = Buffer.from([0xff, 0xd8, 0xff, 0xe0, 0x00, 0x10, 0x4a, 0x46, 0x49, 0x46, 0xff, 0xd9]);
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 200 300] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /XObject << /Scan 5 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', 'q 200 0 0 300 0 0 cm /Scan Do Q')],
    [5, streamBody('/Type /XObject /Subtype /Image /Width 200 /Height 300 /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode', jpeg)],
  ]);
  const r = await readPdf(buildClassic(objects).buf);
  const page = r.pages[0];
  assert.equal(page.scanned, true);
  assert.equal(page.items.length, 0);
  assert.equal(page.images.length, 1);
  assert.equal(page.images[0].filter, 'DCTDecode');
  assert.equal(page.images[0].decoded, null);
  assert.deepEqual(Buffer.from(page.images[0].bytes), jpeg);
  assert.ok(near(page.images[0].x, 0) && near(page.images[0].y, 0));
  // images: false — картинки не собираем, но признак скана по площади сохраняется.
  const noImages = await readPdf(buildClassic(objects).buf, { images: false });
  assert.deepEqual(noImages.pages[0].images, []);
  assert.equal(noImages.pages[0].scanned, true);
});

test('Поток ссылок с PNG Up предиктором; ASCII85; битый startxref — запасной поиск', async () => {
  // 1) /XRef-поток сжатый Flate + предиктор 12 (Up): таблица должна прочитаться.
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', content('PREDICTOR'))],
    [5, helvetica()],
  ]);
  const parts = [];
  let pos = 0;
  const push = (b) => { parts.push(b); pos += b.length; };
  push(LAT('%PDF-1.5\n%\xe2\xe3\xcf\xd3\n'));
  const offsets = {};
  for (const n of [1, 2, 3, 4, 5]) {
    offsets[n] = pos;
    push(LAT(`${n} 0 obj\n`));
    push(objects.get(n));
    push(LAT('\nendobj\n'));
  }
  offsets[6] = pos;
  const W = [1, 4, 2];
  const row = (type, a, b) => {
    const r = Buffer.alloc(7);
    r[0] = type;
    r.writeUInt32BE(a, 1);
    r.writeUInt16BE(b, 5);
    return r;
  };
  const rows = [row(0, 0, 0)];
  for (const n of [1, 2, 3, 4, 5]) rows.push(row(1, offsets[n], 0));
  rows.push(row(1, offsets[6], 0));
  const predicted = pngUpEncode(rows, 7);
  const xrefData = deflateSync(predicted);
  push(LAT('6 0 obj\n'));
  push(B(streamBody('/Type /XRef /Size 7 /W [1 4 2] /Index [0 7] /Root 1 0 R /Filter /FlateDecode /DecodeParms << /Predictor 12 /Columns 7 >>', xrefData), LAT('\nendobj\n')));
  push(LAT(`startxref\n${offsets[6]}\n%%EOF\n`));
  const withPredictor = B(...parts);
  const opened = await openPdf(withPredictor);
  assert.ok(opened.entries instanceof Map, 'таблица ссылок прочитана, а не запасной путь');
  assert.equal(opened.entries.get(6).type, 1);
  assert.equal(opened.entries.get(6).offset, offsets[6]);
  const r1 = await readPdf(withPredictor);
  assert.equal(r1.pages[0].items.map((i) => i.str).join(''), 'PREDICTOR');

  // 2) ASCII85-поток содержимого + испорченный startxref → поиск «n g obj» по файлу.
  const a85 = ascii85Encode(LAT(content('ASCII85 OK')));
  const objects2 = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('/Filter /ASCII85Decode', B(LAT(a85)))],
    [5, helvetica()],
  ]);
  const broken = buildClassic(objects2);
  const s = broken.buf.toString('latin1');
  const sx = s.lastIndexOf('startxref');
  const nl = s.indexOf('\n', sx) + 1;
  const end = s.indexOf('\n', nl);
  const corrupt = B(LAT(s.slice(0, nl)), LAT('1'.padEnd(end - nl, ' ')), LAT(s.slice(end)));
  const r2 = await readPdf(corrupt);
  assert.equal(r2.pages[0].items.map((i) => i.str).join(''), 'ASCII85 OK');
  assert.equal((await openPdf(corrupt)).entries, undefined, 'битый startxref: сработал запасной поиск');
});

test('/Encrypt → encrypted: true, размеры страниц есть, исключения нет', async () => {
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', content('SECRET'))],
    [5, helvetica()],
    [6, LAT('<< /Filter /Standard /V 1 /R 2 /O (0123456789abcdef) /U (0123456789abcdef) /P -4 >>')],
  ]);
  const r = await readPdf(buildClassic(objects, { trailerExtra: '/Encrypt 6 0 R ' }).buf);
  assert.equal(r.encrypted, true);
  assert.equal(r.pageCount, 1);
  assert.equal(r.pages[0].width, 612);
  assert.equal(r.pages[0].height, 792);
  assert.deepEqual(r.pages[0].items, []);
  assert.deepEqual(r.pages[0].images, []);
});

test('Закладки и сведения: /Outlines с /Dest и Info UTF-16', async () => {
  const title = 'Книга о конвейерах';
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R /Outlines 6 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', content('Outline'))],
    [5, helvetica()],
    [6, LAT('<< /Type /Outlines /First 7 0 R /Last 9 0 R /Count 4 >>')],
    [7, LAT('<< /Title <FEFF0413043B04300432043000200031> /Parent 6 0 R /Dest [3 0 R /Fit] /Next 9 0 R /First 8 0 R /Count 1 >>')],
    [8, LAT('<< /Title <FEFF04200430043704340435043B00200031002E0031> /Parent 7 0 R /Dest [3 0 R /XYZ 0 700 null] >>')],
    [9, LAT('<< /Title <FEFF0413043B04300432043000200032> /Parent 6 0 R /Prev 7 0 R /Dest [3 0 R /Fit] >>')],
    [10, LAT('<< /Title <FEFF041A043D0438043304300020043E0020043A043E043D0432043504390435044004300445> /Author <FEFF0420043804420430> >>')],
  ]);
  const r = await readPdf(buildClassic(objects, { info: 10 }).buf);
  assert.equal(r.info.Title, title);
  assert.equal(r.info.Author, 'Рита');
  assert.deepEqual(r.outline.map((o) => o.title), ['Глава 1', 'Раздел 1.1', 'Глава 2']);
  assert.deepEqual(r.outline.map((o) => o.level), [0, 1, 0]);
  assert.deepEqual(r.outline.map((o) => o.page), [0, 0, 0]);
});

test('Фильтры: ASCIIHex, LZW, RunLength и цепочка ASCII85→Flate', async () => {
  const phrase = (s, y) => content(s, 12, 72, y);
  const chainRaw = LAT(phrase('CHAIN', 620));
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 9 0 R >> >> /Contents [4 0 R 5 0 R 6 0 R 7 0 R] >>')],
    [4, streamBody('/Filter /ASCIIHexDecode', B(LAT(phrase('HEX', 700).split('').map((c) => c.charCodeAt(0).toString(16).padStart(2, '0')).join('')), LAT('>')))],
    [5, streamBody('/Filter /LZWDecode', lzwEncode(LAT(phrase('LZW', 680))))],
    [6, streamBody('/Filter /RunLengthDecode', runLengthEncode(LAT(phrase('RLE', 660))))],
    [7, streamBody('/Filter [/ASCII85Decode /FlateDecode]', LAT(ascii85Encode(deflateSync(chainRaw))))],
    [9, helvetica()],
  ]);
  const r = await readPdf(buildClassic(objects).buf);
  const text = r.pages[0].items.map((i) => i.str).join(' ');
  for (const word of ['HEX', 'LZW', 'RLE', 'CHAIN']) assert.match(text, new RegExp(word));
  const lines = linesOf(r.pages[0]);
  assert.deepEqual(lines, ['HEX', 'LZW', 'RLE', 'CHAIN']);
});

test('Картинки: DeviceGray 1 бит, Indexed, DeviceCMYK и TIFF-предиктор 2', async () => {
  const gray = Buffer.from([0x80, 0x40]);
  const indexed = Buffer.from([0x40]);
  const cmyk = Buffer.from([0, 255, 255, 0]);
  const tiffPixels = Buffer.from([10, 20, 30, 5, 5, 5]);
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 200 200] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /XObject << /G 5 0 R /I 6 0 R /C 7 0 R /T 8 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', 'q 40 0 0 40 10 150 cm /G Do Q q 40 0 0 40 60 150 cm /I Do Q q 40 0 0 40 110 150 cm /C Do Q q 40 0 0 40 10 100 cm /T Do Q')],
    [5, streamBody('/Type /XObject /Subtype /Image /Width 2 /Height 2 /ColorSpace /DeviceGray /BitsPerComponent 1', gray)],
    [6, streamBody('/Type /XObject /Subtype /Image /Width 2 /Height 1 /ColorSpace [/Indexed /DeviceRGB 1 <FF00000000FF>] /BitsPerComponent 1', indexed)],
    [7, streamBody('/Type /XObject /Subtype /Image /Width 1 /Height 1 /ColorSpace /DeviceCMYK /BitsPerComponent 8', cmyk)],
    [8, streamBody('/Type /XObject /Subtype /Image /Width 2 /Height 1 /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /FlateDecode /DecodeParms << /Predictor 2 /Colors 3 /BitsPerComponent 8 /Columns 2 >>', deflateSync(tiffPixels))],
  ]);
  const r = await readPdf(buildClassic(objects).buf);
  const by = Object.fromEntries(r.pages[0].images.map((im) => [im.id, im]));
  assert.deepEqual([...by.G.decoded.data], [255, 255, 255, 255, 0, 0, 0, 255, 0, 0, 0, 255, 255, 255, 255, 255]);
  assert.deepEqual([...by.I.decoded.data], [255, 0, 0, 255, 0, 0, 255, 255]);
  assert.deepEqual([...by.C.decoded.data], [255, 0, 0, 255]);
  assert.equal(by.C.colorSpace, 'DeviceCMYK');
  assert.deepEqual([...by.T.decoded.data], [10, 20, 30, 255, 15, 25, 35, 255]);
});

test('Кириллица cp1251 без /Encoding — эвристика; TJ, T* и TL', async () => {
  const cp = Buffer.from([0xcf, 0xf0, 0xe8, 0xe2, 0xe5, 0xf2]);
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', `BT /F1 12 Tf 72 700 Td (AB) Tj 0 -14 Td <${cp.toString('hex').toUpperCase()}> Tj ET`)],
    [5, LAT('<< /Type /Font /Subtype /Type1 /BaseFont /TestCyr >>')],
  ]);
  // TJ: «Hel» и «lo» с кернингом; T* переводит на 14 pt вниз (TL задан ранее).
  const objects2 = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', `BT /F1 12 Tf 14 TL 72 700 Td [(Hel) -120 (lo)] TJ T* (World) Tj (Quote) ' 0 0 (DQuote) " ET`)],
    [5, helvetica()],
  ]);
  const r = await readPdf(buildClassic(objects).buf);
  assert.equal(r.pages[0].items.map((i) => i.str).join(''), 'ABПривет');
  const r2 = await readPdf(buildClassic(objects2).buf);
  assert.equal(r2.pages[0].items.map((i) => i.str).join(''), 'HelloWorldQuoteDQuote');
  const hel = r2.pages[0].items.filter((i) => i.str === 'Hel')[0];
  const lo = r2.pages[0].items.filter((i) => i.str === 'lo')[0];
  assert.ok(lo.x > hel.x, 'TJ двигает вторую часть вправо');
  assert.ok(near(lo.x - hel.x, 3 * 6 + 1.44, 0.01), `кернинг -120 даёт 1,44 pt: ${lo.x - hel.x}`);
  const world = r2.pages[0].items.filter((i) => i.str === 'World')[0];
  assert.ok(near(world.y - hel.y, 14), 'T* опускает на TL=14');
  const quote = r2.pages[0].items.filter((i) => i.str === 'Quote')[0];
  const dquote = r2.pages[0].items.filter((i) => i.str === 'DQuote')[0];
  assert.ok(near(quote.y - world.y, 14), 'оператор \' переводит строку');
  assert.ok(near(dquote.y - quote.y, 14), 'оператор " переводит строку');
});

test('Косвенная длина потока /Length n 0 R', async () => {
  const data = content('Indirect');
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>')],
    [4, B(LAT(`<< /Length 6 0 R >>\nstream\n`), LAT(data), LAT('\nendstream'))],
    [5, helvetica()],
    [6, LAT(String(data.length))],
  ]);
  const buf = buildClassic(objects).buf;
  const opened = await openPdf(buf);
  const st = opened.resolve(opened.pages[0].Contents);
  const decoded = await opened.decodeStream(st);
  assert.equal(Buffer.from(decoded).toString('latin1'), data);
  const r = await readPdf(buf);
  assert.equal(r.pages[0].items.map((i) => i.str).join(''), 'Indirect');
});

test('Наследование MediaBox/Resources/CropBox и maxPages', async () => {
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R 4 0 R] /Count 2 /MediaBox [0 0 612 792] /CropBox [0 0 300 400] /Resources << /Font << /F1 7 0 R >> >> >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Contents 5 0 R >>')],
    [4, LAT('<< /Type /Page /Parent 2 0 R /Contents 6 0 R >>')],
    [5, streamBody('', content('One', 12, 20, 300))],
    [6, streamBody('', content('Two', 12, 20, 300))],
    [7, helvetica()],
  ]);
  const buf = buildClassic(objects).buf;
  const one = await readPdf(buf, { maxPages: 1 });
  assert.equal(one.pageCount, 2);
  assert.equal(one.pages.length, 1);
  assert.equal(one.pages[0].width, 300);
  assert.equal(one.pages[0].height, 400);
  assert.equal(one.pages[0].items.map((i) => i.str).join(''), 'One');
  assert.ok(near(one.pages[0].items[0].y, 400 - 300), `y по CropBox ${one.pages[0].items[0].y}`);
  const both = await readPdf(buf);
  assert.equal(both.pages.length, 2);
  assert.equal(both.pages[1].items.map((i) => i.str).join(''), 'Two');
});

test('Форма /Form с /Matrix и своими ресурсами; встроенная картинка BI…EI пропускается', async () => {
  const inline = B(LAT('q BI /W 1 /H 1 /BPC 8 /CS /G ID '), Buffer.from([0x80]), LAT(' EI Q'));
  const pageContent = B(
    LAT('q 1 0 0 1 100 0 cm /Fm Do Q BT /F1 12 Tf 72 600 Td (Before) Tj ET '),
    inline,
    LAT(' BT /F1 12 Tf 72 580 Td (After) Tj ET'),
  );
  const formContent = 'BT /F1 12 Tf 1 0 0 1 0 700 Tm (Form) Tj ET';
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 7 0 R >> /XObject << /Fm 4 0 R >> >> /Contents 5 0 R >>')],
    [4, streamBody('/Type /XObject /Subtype /Form /Matrix [1 0 0 1 0 50] /Resources << /Font << /F1 7 0 R >> >>', formContent)],
    [5, streamBody('', pageContent)],
    [7, helvetica()],
  ]);
  const r = await readPdf(buildClassic(objects).buf);
  const texts = r.pages[0].items.map((i) => i.str);
  assert.deepEqual(texts, ['Form', 'Before', 'After']);
  const form = r.pages[0].items[0];
  assert.ok(near(form.x, 100), `x формы ${form.x}`);
  assert.ok(near(form.y, 792 - 700 - 50), `y формы с Matrix ${form.y}`);
  const after = r.pages[0].items[2];
  assert.ok(near(after.y, 792 - 580), 'текст после BI…EI читается');
});

test('Полужирный и курсив — по имени шрифта и /FontWeight', async () => {
  const objects = new Map([
    [1, LAT('<< /Type /Catalog /Pages 2 0 R >>')],
    [2, LAT('<< /Type /Pages /Kids [3 0 R] /Count 1 /MediaBox [0 0 612 792] >>')],
    [3, LAT('<< /Type /Page /Parent 2 0 R /Resources << /Font << /F1 5 0 R /F2 6 0 R >> >> /Contents 4 0 R >>')],
    [4, streamBody('', 'BT /F1 12 Tf 72 700 Td (Bold) Tj /F2 12 Tf 0 -14 Td (Heavy) Tj ET')],
    [5, LAT('<< /Type /Font /Subtype /Type1 /BaseFont /Test-BoldOblique /Encoding /WinAnsiEncoding /FirstChar 32 /LastChar 126 /Widths [' + Array(95).fill(500).join(' ') + '] >>')],
    [6, LAT('<< /Type /Font /Subtype /TrueType /BaseFont /Test /FontDescriptor << /Type /FontDescriptor /FontName /Test /Flags 64 /FontWeight 700 >> /Encoding /WinAnsiEncoding /FirstChar 32 /LastChar 126 /Widths [' + Array(95).fill(500).join(' ') + '] >>')],
  ]);
  const r = await readPdf(buildClassic(objects).buf);
  const bold = r.pages[0].items.find((i) => i.str === 'Bold');
  const heavy = r.pages[0].items.find((i) => i.str === 'Heavy');
  assert.equal(bold.bold, true);
  assert.equal(bold.italic, true);
  assert.equal(heavy.bold, true, '/FontWeight 700');
  assert.equal(heavy.italic, true, 'флаг Italic (64)');
});
