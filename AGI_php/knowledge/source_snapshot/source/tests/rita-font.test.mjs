// Свой растеризатор TrueType Риты (Rita/js/rita-font.mjs): разбор .ttf/.ttc, cmap, контуры, составные
// глифы и отрисовка «Шх», «I», «ё» системными шрифтами macOS. Нет файла — тест пропускается, а не падает.
import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import { parseFont, fontNames, renderText, renderGlyph } from '../../Rita/js/rita-font.mjs';

const GEORGIA = '/System/Library/Fonts/Supplemental/Georgia.ttf';
const PTSERIF = '/System/Library/Fonts/Supplemental/PTSerif.ttc';
const ARIAL = '/System/Library/Fonts/Supplemental/Arial.ttf';
const read = (path) => (fs.existsSync(path) ? fs.readFileSync(path) : null);

/** Прямоугольник краски в области x∈[x0, x1): крайние строки и число пикселей. */
function inkBox(gray, width, height, x0 = 0, x1 = width) {
  let minY = Infinity, maxY = -1, count = 0;
  for (let y = 0; y < height; y++) {
    for (let x = Math.max(0, Math.floor(x0)); x < Math.min(width, Math.ceil(x1)); x++) {
      if (gray[y * width + x] < 128) { count++; minY = Math.min(minY, y); maxY = Math.max(maxY, y); }
    }
  }
  return { minY, maxY, height: maxY >= minY ? maxY - minY + 1 : 0, count };
}

test('glyphIndex: «Ж», «ё», «A», «7» есть в Georgia', (t) => {
  const bytes = read(GEORGIA);
  if (!bytes) return t.skip('нет шрифта Georgia.ttf');
  const font = parseFont(bytes);
  for (const ch of ['Ж', 'ё', 'A', '7']) {
    const gid = font.glyphIndex(ch.codePointAt(0));
    assert.notEqual(gid, 0, `${ch}: gid 0`);
    assert.ok(gid < font.numGlyphs);
  }
  assert.equal(font.glyphIndex(0x10fffd), 0, 'неизвестной буквы нет');
});

test('fontNames(PTSerif.ttc): несколько начертаний', (t) => {
  const bytes = read(PTSERIF);
  if (!bytes) return t.skip('нет шрифта PTSerif.ttc');
  const names = fontNames(bytes);
  assert.ok(names.length >= 3, `начертаний ${names.length}: ${names.join(', ')}`);
  assert.equal(new Set(names).size, names.length, 'имена не повторяются');
  assert.ok(names[0].startsWith('PT Serif'), names[0]);
  // index — номер начертания в коллекции; за границей — понятная ошибка.
  const regular = parseFont(bytes, { index: 0 }), italic = parseFont(bytes, { index: 1 });
  assert.equal(regular.family, 'PT Serif');
  assert.notEqual(regular.subfamily, italic.subfamily);
  assert.throws(() => parseFont(bytes, { index: 99 }), /нет номера 99/);
});

test('fontNames(Georgia.ttf): одно имя; CFF-шрифт — своя ошибка с именем', (t) => {
  const bytes = read(GEORGIA);
  if (bytes) {
    const names = fontNames(bytes);
    assert.equal(names.length, 1);
    assert.ok(names[0].startsWith('Georgia'), names[0]);
  }
  /** Минимальный sfnt 'OTTO' с одной таблицей name: проверяем текст ошибки, не разбор CFF. */
  const family = 'Тест CFF';
  const chars = [...family].flatMap((ch) => { const c = ch.codePointAt(0); return [c >> 8, c & 255]; });
  const nameLength = 6 + 12 + chars.length;
  const out = new Uint8Array(28 + nameLength), dv = new DataView(out.buffer);
  dv.setUint32(0, 0x4f54544f); // 'OTTO'
  dv.setUint16(4, 1);
  out.set([0x6e, 0x61, 0x6d, 0x65], 12); // 'name'
  dv.setUint32(20, 28);
  dv.setUint32(24, nameLength);
  dv.setUint16(28, 0); dv.setUint16(30, 1); dv.setUint16(32, 18);
  dv.setUint16(34, 3); dv.setUint16(36, 1); dv.setUint16(38, 0x409); dv.setUint16(40, 1);
  dv.setUint16(42, chars.length); dv.setUint16(44, 0);
  out.set(chars, 46);
  assert.deepEqual(fontNames(out), [family]);
  assert.throws(() => parseFont(out), /^Error: Шрифт CFF не поддерживается: Тест CFF$/);
});

test('renderText(Georgia, «Шх», size 100): высота «х» = xHeight, «Ш» выше, сумма продвижений = ширина', (t) => {
  const bytes = read(GEORGIA);
  if (!bytes) return t.skip('нет шрифта Georgia.ttf');
  const font = parseFont(bytes);
  const r = renderText(font, 'Шх', { size: 100, padding: 2, antialias: 4 });
  const whole = inkBox(r.gray, r.width, r.height);
  assert.ok(whole.count > 0, 'краска есть');
  const sh = inkBox(r.gray, r.width, r.height, r.boxes[0].x, r.boxes[0].x + r.boxes[0].advance);
  const x = inkBox(r.gray, r.width, r.height, r.boxes[1].x, r.boxes[1].x + r.boxes[1].advance);
  const xHeightPx = (font.xHeight * 100) / font.unitsPerEm;
  assert.ok(Math.abs(x.height - xHeightPx) <= 3, `высота «х» ${x.height} ≈ ${xHeightPx.toFixed(1)}`);
  assert.ok(sh.height > x.height + 10, `«Ш» ${sh.height} выше «х» ${x.height}`);
  const advanceSum = r.boxes.reduce((s, b) => s + b.advance, 0);
  assert.ok(Math.abs(advanceSum - (r.width - 2 * 2)) <= 1, `сумма ${advanceSum} ≈ ${r.width - 4}`);
  assert.equal(r.boxes.map((b) => b.ch).join(''), 'Шх');
  assert.ok(Math.abs(r.xHeight - xHeightPx) < 1e-9);
  assert.ok(Math.abs(r.capHeight - (font.capHeight * 100) / font.unitsPerEm) < 1e-9);
});

test('Arial «I» size 200: ширина ствола в растре = ширине из контуров ±2 px', (t) => {
  const bytes = read(ARIAL);
  if (!bytes) return t.skip('нет шрифта Arial.ttf');
  const font = parseFont(bytes);
  const scale = 200 / font.unitsPerEm;
  const cs = font.contours(font.glyphIndex('I'.codePointAt(0)));
  let lo = Infinity, hi = -Infinity;
  for (const c of cs) for (const p of c) { lo = Math.min(lo, p.x); hi = Math.max(hi, p.x); }
  const contourWidth = (hi - lo) * scale;
  const r = renderText(font, 'I', { size: 200 });
  const whole = inkBox(r.gray, r.width, r.height);
  const mid = Math.floor((whole.minY + whole.maxY) / 2);
  let left = Infinity, right = -Infinity;
  for (let x = 0; x < r.width; x++) if (r.gray[mid * r.width + x] < 128) { left = Math.min(left, x); right = Math.max(right, x); }
  const stem = right - left + 1;
  assert.ok(Math.abs(stem - contourWidth) <= 2, `ствол ${stem} ≈ ${contourWidth.toFixed(1)}`);
});

test('составной глиф («ё»/«й») рисуется с надстрочным элементом выше x-height', (t) => {
  const fonts = [
    { path: GEORGIA, ch: 'ё' },
    { path: ARIAL, ch: 'ё' },
    { path: PTSERIF, ch: 'й' },
  ];
  for (const { path, ch } of fonts) {
    const bytes = read(path);
    if (!bytes) continue;
    const font = parseFont(bytes);
    const gid = font.glyphIndex(ch.codePointAt(0));
    if (!font.isComposite(gid)) continue;
    const r = renderText(font, ch, { size: 100 });
    const box = inkBox(r.gray, r.width, r.height);
    const above = r.baseline - box.minY;
    const xHeightPx = (font.xHeight * 100) / font.unitsPerEm;
    assert.ok(above > xHeightPx + 1, `${path.split('/').pop()} «${ch}»: верх ${above.toFixed(1)} > x-height ${xHeightPx.toFixed(1)}`);
    t.diagnostic(`составной: ${font.family} «${ch}», верх ${above.toFixed(1)} px, x-height ${xHeightPx.toFixed(1)} px`);
    return;
  }
  t.skip('ни в одном шрифте «ё»/«й» не составной');
});

test('неизвестная буква: gid 0, renderText не падает', (t) => {
  const bytes = read(GEORGIA);
  if (!bytes) return t.skip('нет шрифта Georgia.ttf');
  const font = parseFont(bytes);
  const unknown = String.fromCodePoint(0x10fffd);
  assert.equal(font.glyphIndex(unknown.codePointAt(0)), 0);
  const r = renderText(font, unknown, { size: 32 });
  assert.ok(r.width > 0 && r.height > 0);
  assert.ok(r.gray instanceof Uint8Array);
  assert.equal(r.boxes[0].ch, unknown);
});

test('renderGlyph: одна буква тем же путём; время renderText 60 букв size 32', (t) => {
  const bytes = read(GEORGIA);
  if (!bytes) return t.skip('нет шрифта Georgia.ttf');
  const font = parseFont(bytes);
  const one = renderGlyph(font, 'Ж', { size: 64 });
  assert.equal(one.boxes.length, 1);
  assert.ok(one.boxes[0].w > 0, 'ширина краски');
  const text = [...'АБВГДЕЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯабвгдежзийклмнопрстуфхцчшщъыьэюя'].slice(0, 60).join('');
  assert.equal([...text].length, 60);
  const t0 = performance.now();
  const r = renderText(font, text, { size: 32 });
  const ms = performance.now() - t0;
  t.diagnostic(`renderText 60 букв size 32: ${ms.toFixed(1)} мс, ${r.width}×${r.height}`);
  assert.ok(ms < 5000, `слишком долго: ${ms.toFixed(0)} мс`);
});
