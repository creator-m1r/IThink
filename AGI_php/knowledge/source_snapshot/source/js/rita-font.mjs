/**
 * Свой разбор TrueType и растеризация шрифтов для Риты (конвейер «Рита видит и читает книги», этап 1). Нужен, чтобы
 * Рита сама рисовала буквы любым шрифтом компьютера: обучающие образцы OCR и тестовые «сканы» без внешних программ,
 * DOM и canvas. Одно ядро в браузере, приложении, на телефоне и в node:test.
 *
 *   parseFont(bytes, { index }) → font {
 *     family, subfamily, unitsPerEm, ascender, descender, lineGap, xHeight, capHeight, numGlyphs,
 *     glyphIndex(codePoint) → gid (0 — нет буквы), advance(gid), contours(gid), isComposite(gid) }
 *   fontNames(bytes) → ['PT Serif', 'PT Serif Bold', …]     (для .ttc — все начертания, для .ttf — одно)
 *   renderText(font, text, { size, padding, antialias }) → { width, height, gray, baseline, xHeight, capHeight, boxes }
 *   renderGlyph(font, ch, opts) — то же для одной буквы.
 *
 * Ход разбора: sfnt/ttcf → таблицы head, maxp, hhea/hmtx, cmap (4 и 12; 3/10 → 3/1 → 0), loca, glyf (простые и
 * составные глифы), OS/2 (sxHeight/sCapHeight, иначе высота 'x'/'H'), name (семья и начертание). Координаты контуров —
 * в единицах em, y вверх. Растеризация: квадратичные сплайны TrueType (неявные точки «on» между двумя «off») режутся
 * на отрезки с отклонением ≤0,25 px, заливка по правилу ненулевой обмотки построчно с субпикселями antialias×antialias
 * → серое 0…255 (краска чёрная). Шрифты CFF ('OTTO') не поддерживаются: своя ошибка с именем шрифта.
 */

/** Прочитать байты как Uint8Array (ArrayBuffer, Buffer, Uint8Array). */
function bytesOf(input) {
  if (input instanceof Uint8Array) return input;
  if (input instanceof ArrayBuffer) return new Uint8Array(input);
  if (input && input.buffer instanceof ArrayBuffer) return new Uint8Array(input.buffer, input.byteOffset || 0, input.byteLength ?? input.buffer.byteLength);
  throw new Error('parseFont: нужны байты шрифта (Uint8Array или ArrayBuffer)');
}

function dataView(bytes) { return new DataView(bytes.buffer, bytes.byteOffset, bytes.byteLength); }

/** Смещения шрифтов в файле: .ttc — из коллекции, .ttf — один. */
function fontOffsets(bytes) {
  if (bytes.length < 12) throw new Error('parseFont: файл слишком короткий для шрифта');
  const tag = String.fromCharCode(bytes[0], bytes[1], bytes[2], bytes[3]);
  if (tag === 'ttcf') {
    const dv = dataView(bytes), n = dv.getUint32(8);
    const out = [];
    for (let i = 0; i < n; i++) {
      if (12 + i * 4 + 4 > bytes.length) break;
      out.push(dv.getUint32(12 + i * 4));
    }
    if (!out.length) throw new Error('parseFont: пустая коллекция шрифтов');
    return out;
  }
  return [0];
}

/** Таблицы шрифта: { tag → { off, length } } по каталогу sfnt. */
function readTables(bytes, base) {
  const dv = dataView(bytes);
  if (base + 12 > bytes.length) throw new Error('parseFont: нет заголовка шрифта');
  const n = dv.getUint16(base + 4);
  const tables = {};
  for (let i = 0; i < n; i++) {
    const p = base + 12 + i * 16;
    if (p + 16 > bytes.length) break;
    const tag = String.fromCharCode(bytes[p], bytes[p + 1], bytes[p + 2], bytes[p + 3]);
    tables[tag] = { off: dv.getUint32(p + 8), length: dv.getUint32(p + 12) };
  }
  return tables;
}

function decodeName(raw, platform) {
  if (platform === 0 || platform === 3) {
    let s = '';
    for (let i = 0; i + 1 < raw.length; i += 2) s += String.fromCharCode((raw[i] << 8) | raw[i + 1]);
    return s.replace(/\u0000/g, '').trim();
  }
  let s = '';
  for (let i = 0; i < raw.length; i++) s += String.fromCharCode(raw[i]);
  return s.replace(/\u0000/g, '').trim();
}

/** Семья и начертание из таблицы name (nameID 1 и 2); предпочтение — платформа 3, английский. */
function readNames(bytes, tables) {
  const t = tables.name;
  if (!t) return { family: '', subfamily: '' };
  const dv = dataView(bytes);
  try {
    const count = dv.getUint16(t.off + 2), strings = t.off + dv.getUint16(t.off + 4);
    const found = { 1: '', 2: '', 4: '' };
    const rank = { 1: 9, 2: 9, 4: 9 };
    for (let i = 0; i < count; i++) {
      const p = t.off + 6 + i * 12;
      const platform = dv.getUint16(p), language = dv.getUint16(p + 4), nameID = dv.getUint16(p + 6);
      if (!(nameID in found)) continue;
      const len = dv.getUint16(p + 8), off = strings + dv.getUint16(p + 10);
      if (off + len > bytes.length) continue;
      const raw = bytes.subarray(off, off + len);
      const text = decodeName(raw, platform);
      if (!text) continue;
      const score = platform === 3 ? (language === 0x409 ? 0 : 1) : platform === 0 ? 2 : 3;
      if (score < rank[nameID]) { rank[nameID] = score; found[nameID] = text; }
    }
    return { family: found[1] || found[4] || '', subfamily: found[2] || '' };
  } catch {
    return { family: '', subfamily: '' };
  }
}

/** Имена начертаний файла: .ttc — все, .ttf — одно. */
export function fontNames(input) {
  const bytes = bytesOf(input), out = [];
  for (const base of fontOffsets(bytes)) {
    let names;
    try { names = readNames(bytes, readTables(bytes, base)); } catch { continue; }
    const family = names.family || 'без имени';
    const sub = names.subfamily && !/^regular$/i.test(names.subfamily) ? ` ${names.subfamily}` : '';
    const name = `${family}${sub}`;
    if (!out.includes(name)) out.push(name);
  }
  return out;
}

/** Поддерживаемый cmap (форматы 4 и 12) → функция codePoint → gid. */
function readCmap(bytes, tables) {
  const t = tables.cmap;
  if (!t) return () => 0;
  const dv = dataView(bytes);
  const count = dv.getUint16(t.off + 2);
  const candidates = [];
  for (let i = 0; i < count; i++) {
    const p = t.off + 4 + i * 8;
    const platform = dv.getUint16(p), encoding = dv.getUint16(p + 2), off = t.off + dv.getUint32(p + 4);
    const score = platform === 3 && encoding === 10 ? 0 : platform === 3 && encoding === 1 ? 1 : platform === 0 ? 2 : platform === 3 && encoding === 0 ? 3 : 4;
    const format = dv.getUint16(off);
    if (format === 4 || format === 12) candidates.push({ off, format, score });
  }
  candidates.sort((a, b) => a.score - b.score);
  if (!candidates.length) return () => 0;
  const { off, format } = candidates[0];
  if (format === 12) {
    const groups = dv.getUint32(off + 12);
    return (cp) => {
      if (cp < 0 || cp > 0x10ffff) return 0;
      let lo = 0, hi = groups - 1;
      while (lo <= hi) {
        const mid = (lo + hi) >> 1, p = off + 16 + mid * 12;
        const start = dv.getUint32(p), end = dv.getUint32(p + 4), gid = dv.getUint32(p + 8);
        if (cp < start) hi = mid - 1;
        else if (cp > end) lo = mid + 1;
        else return gid + (cp - start);
      }
      return 0;
    };
  }
  const segCount = dv.getUint16(off + 6) / 2;
  const endOff = off + 14, startOff = endOff + segCount * 2 + 2;
  const deltaOff = startOff + segCount * 2, rangeOff = deltaOff + segCount * 2;
  return (cp) => {
    if (cp < 0 || cp > 0xffff) return 0;
    for (let i = 0; i < segCount; i++) {
      if (dv.getUint16(endOff + i * 2) < cp) continue;
      const start = dv.getUint16(startOff + i * 2);
      if (start > cp) return 0;
      const delta = dv.getInt16(deltaOff + i * 2), range = dv.getUint16(rangeOff + i * 2);
      if (range === 0) return (cp + delta) & 0xffff;
      const addr = rangeOff + i * 2 + range + (cp - start) * 2;
      if (addr + 2 > bytes.length) return 0;
      const gid = dv.getUint16(addr);
      return gid ? (gid + delta) & 0xffff : 0;
    }
    return 0;
  };
}

/**
 * Разобрать .ttf или .ttc. index — номер шрифта в коллекции. Без CFF: 'OTTO' → ошибка с именем начертания.
 */
export function parseFont(input, { index = 0 } = {}) {
  const bytes = bytesOf(input), offsets = fontOffsets(bytes);
  if (!Number.isInteger(index) || index < 0 || index >= offsets.length) {
    throw new Error(`parseFont: в файле ${offsets.length} шрифт(ов), нет номера ${index}`);
  }
  const base = offsets[index];
  const dv = dataView(bytes);
  const version = dv.getUint32(base);
  const tables = readTables(bytes, base);
  const names = readNames(bytes, tables);
  const label = names.family ? (names.subfamily && !/^regular$/i.test(names.subfamily) ? `${names.family} ${names.subfamily}` : names.family) : 'без имени';
  if (version === 0x4f54544f || tables['CFF '] || tables.CFF2) {
    throw new Error(`Шрифт CFF не поддерживается: ${label}`);
  }
  const head = tables.head, maxp = tables.maxp, hhea = tables.hhea, hmtx = tables.hmtx, loca = tables.loca, glyf = tables.glyf;
  if (!head || !maxp || !hhea || !hmtx || !loca || !glyf) throw new Error(`Шрифт повреждён или не TrueType: ${label}`);
  const unitsPerEm = dv.getUint16(head.off + 18) || 1000;
  const locFormat = dv.getInt16(head.off + 50);
  const numGlyphs = dv.getUint16(maxp.off + 4);
  const ascender = dv.getInt16(hhea.off + 4);
  const descender = dv.getInt16(hhea.off + 6);
  const lineGap = dv.getInt16(hhea.off + 8);
  const numMetrics = dv.getUint16(hhea.off + 34);

  const locaAt = (gid) => (locFormat === 0 ? dv.getUint16(loca.off + gid * 2) * 2 : dv.getUint32(loca.off + gid * 4));
  const glyphSlice = (gid) => {
    if (!(gid >= 0) || gid >= numGlyphs) return null;
    const a = locaAt(gid), b = locaAt(gid + 1);
    if (!(b > a) || glyf.off + b > bytes.length) return null;
    return { off: glyf.off + a, len: b - a };
  };

  const glyphIndex = readCmap(bytes, tables);

  const advance = (gid) => {
    if (!numMetrics || !(gid >= 0)) return 0;
    const i = Math.min(gid, numMetrics - 1);
    return dv.getUint16(hmtx.off + i * 4);
  };

  /** Простой глиф: флаги с повторами, короткие/длинные приращения координат. */
  const simpleContours = (off, nCont) => {
    let p = off + 10;
    const ends = [];
    for (let i = 0; i < nCont; i++) { ends.push(dv.getUint16(p)); p += 2; }
    const instr = dv.getUint16(p); p += 2 + instr;
    const nPts = nCont ? ends[nCont - 1] + 1 : 0;
    const flags = new Uint8Array(nPts);
    for (let i = 0; i < nPts;) {
      const f = bytes[p++];
      flags[i++] = f;
      if (f & 0x08) {
        let rep = bytes[p++];
        while (rep-- > 0 && i < nPts) flags[i++] = f;
      }
    }
    const xs = new Int32Array(nPts), ys = new Int32Array(nPts);
    let x = 0;
    for (let i = 0; i < nPts; i++) {
      const f = flags[i];
      if (f & 0x02) { const d = bytes[p++]; x += f & 0x10 ? d : -d; }
      else if (!(f & 0x10)) { x += dv.getInt16(p); p += 2; }
      xs[i] = x;
    }
    let y = 0;
    for (let i = 0; i < nPts; i++) {
      const f = flags[i];
      if (f & 0x04) { const d = bytes[p++]; y += f & 0x20 ? d : -d; }
      else if (!(f & 0x20)) { y += dv.getInt16(p); p += 2; }
      ys[i] = y;
    }
    const out = [];
    let s = 0;
    for (const e of ends) {
      if (e < s || e >= nPts) break;
      const contour = [];
      for (let i = s; i <= e; i++) contour.push({ x: xs[i], y: ys[i], on: !!(flags[i] & 0x01) });
      out.push(contour);
      s = e + 1;
    }
    return out;
  };

  const f2dot14 = (p) => dv.getInt16(p) / 16384;

  /** Составной глиф: компоненты с переносом и масштабом/поворотом. */
  const compositeContours = (off, depth, seen) => {
    const out = [];
    let p = off + 10, guard = 0;
    while (guard++ < 64) {
      if (p + 4 > bytes.length) break;
      const flags = dv.getUint16(p), compGid = dv.getUint16(p + 2);
      p += 4;
      let dx = 0, dy = 0;
      if (flags & 0x0001) {
        if (flags & 0x0002) { dx = dv.getInt16(p); dy = dv.getInt16(p + 2); }
        else { dx = dv.getUint16(p); dy = dv.getUint16(p + 2); }
        p += 4;
      } else if (flags & 0x0002) { dx = dv.getInt8(p); dy = dv.getInt8(p + 1); p += 2; }
      else { dx = bytes[p]; dy = bytes[p + 1]; p += 2; }
      let a = 1, b = 0, c = 0, d = 1;
      if (flags & 0x0008) { a = d = f2dot14(p); p += 2; }
      else if (flags & 0x0040) { a = f2dot14(p); d = f2dot14(p + 2); p += 4; }
      else if (flags & 0x0080) { a = f2dot14(p); b = f2dot14(p + 2); c = f2dot14(p + 4); d = f2dot14(p + 6); p += 8; }
      const parts = rawContours(compGid, depth + 1, seen);
      for (const contour of parts) {
        out.push(contour.map((pt) => ({ x: a * pt.x + c * pt.y + dx, y: b * pt.x + d * pt.y + dy, on: pt.on })));
      }
      if (!(flags & 0x0020)) break;
    }
    return out;
  };

  const rawContours = (gid, depth, seen) => {
    if (depth > 8 || seen.has(gid)) return [];
    const sl = glyphSlice(gid);
    if (!sl) return [];
    const nCont = dv.getInt16(sl.off);
    if (nCont >= 0) return simpleContours(sl.off, nCont);
    return compositeContours(sl.off, depth, new Set(seen).add(gid));
  };

  const contours = (gid) => rawContours(gid, 0, new Set());
  const isComposite = (gid) => {
    const sl = glyphSlice(gid);
    return !!sl && dv.getInt16(sl.off) < 0;
  };

  const bbox = (gid) => {
    const sl = glyphSlice(gid);
    if (!sl) return null;
    return { xMin: dv.getInt16(sl.off + 2), yMin: dv.getInt16(sl.off + 4), xMax: dv.getInt16(sl.off + 6), yMax: dv.getInt16(sl.off + 8) };
  };

  const os2 = tables['OS/2'];
  let xHeight = 0, capHeight = 0;
  if (os2 && os2.length >= 90 && dv.getUint16(os2.off) >= 2) {
    xHeight = dv.getInt16(os2.off + 86);
    capHeight = dv.getInt16(os2.off + 88);
  }
  if (!(xHeight > 0)) { const bb = bbox(glyphIndex(0x78)); if (bb) xHeight = bb.yMax; }
  if (!(capHeight > 0)) { const bb = bbox(glyphIndex(0x48)); if (bb) capHeight = bb.yMax; }

  return {
    family: names.family || 'без имени',
    subfamily: names.subfamily || '',
    unitsPerEm,
    ascender: ascender || Math.round(unitsPerEm * 0.8),
    descender: descender || -Math.round(unitsPerEm * 0.2),
    lineGap,
    xHeight: xHeight || Math.round(unitsPerEm * 0.5),
    capHeight: capHeight || Math.round(unitsPerEm * 0.7),
    numGlyphs,
    glyphIndex,
    advance,
    contours,
    isComposite,
  };
}

/** Плоская ломаная из квадратичного сплайна с отклонением не больше tol (px). */
function flattenQuad(p0, p1, p2, tol, out) {
  const dev = Math.hypot(p0.x - 2 * p1.x + p2.x, p0.y - 2 * p1.y + p2.y) / 4;
  const n = Math.max(1, Math.ceil(Math.sqrt(dev / tol)));
  for (let i = 1; i <= n; i++) {
    const t = i / n, u = 1 - t;
    out.push({ x: u * u * p0.x + 2 * u * t * p1.x + t * t * p2.x, y: u * u * p0.y + 2 * u * t * p1.y + t * t * p2.y });
  }
}

/** Контур TrueType (точки on/off) → замкнутая ломаная в пикселях. */
function flattenContour(contour, tol = 0.25) {
  if (!contour || contour.length < 2) return [];
  const pts = contour;
  const n = pts.length;
  // Неявные точки «on» между двумя «off» — сразу, чтобы дальше шли только пары «off → on».
  const expanded = [];
  for (let i = 0; i < n; i++) {
    const p = pts[i], q = pts[(i + 1) % n];
    expanded.push(p);
    if (!p.on && !q.on) expanded.push({ x: (p.x + q.x) / 2, y: (p.y + q.y) / 2, on: true });
  }
  const k = expanded.findIndex((p) => p.on);
  if (k < 0) return [];
  const list = expanded.slice(k).concat(expanded.slice(0, k));
  const out = [{ x: list[0].x, y: list[0].y }];
  let cur = out[0], i = 1;
  while (i < list.length) {
    const p = list[i];
    if (p.on) { cur = { x: p.x, y: p.y }; out.push(cur); i++; continue; }
    const wraps = i + 1 >= list.length;
    const next = wraps ? list[0] : list[i + 1];
    flattenQuad(cur, p, next, tol, out);
    cur = { x: next.x, y: next.y };
    i += 2;
  }
  return out;
}

/**
 * Заливка ломаных по правилу ненулевой обмотки: построчно, antialias×antialias подпикселей. Возвращает Uint8Array
 * серого (0 — чёрная краска, 255 — белый фон).
 */
function rasterizePolys(polys, width, height, antialias) {
  const aa = Math.max(1, Math.round(antialias));
  const cov = new Float32Array(width * height);
  const edges = [];
  for (const poly of polys) {
    for (let i = 0; i < poly.length; i++) {
      const a = poly[i], b = poly[(i + 1) % poly.length];
      if (a.y === b.y) continue;
      edges.push({ x0: a.x, y0: a.y, x1: b.x, y1: b.y, dir: b.y > a.y ? 1 : -1 });
    }
  }
  const yMin = (e) => Math.min(e.y0, e.y1), yMax = (e) => Math.max(e.y0, e.y1);
  for (let py = 0; py < height; py++) {
    for (let sy = 0; sy < aa; sy++) {
      const y = py + (sy + 0.5) / aa;
      const cross = [];
      for (let e = 0; e < edges.length; e++) {
        const ed = edges[e];
        if (y < yMin(ed) || y >= yMax(ed)) continue;
        const t = (y - ed.y0) / (ed.y1 - ed.y0);
        cross.push({ x: ed.x0 + t * (ed.x1 - ed.x0), dir: ed.dir });
      }
      if (!cross.length) continue;
      cross.sort((a, b) => a.x - b.x);
      for (let sx = 0; sx < aa; sx++) {
        let k = 0, wind = 0;
        const xsub = (sx + 0.5) / aa;
        for (let px = 0; px < width; px++) {
          const x = px + xsub;
          while (k < cross.length && cross[k].x <= x) { wind += cross[k].dir; k++; }
          if (wind !== 0) cov[py * width + px]++;
        }
      }
    }
  }
  const gray = new Uint8Array(width * height);
  const denom = aa * aa;
  for (let i = 0; i < gray.length; i++) gray[i] = 255 - Math.round((255 * cov[i]) / denom);
  return gray;
}

/**
 * Текст шрифтом: контуры глифов в px (y вниз), заливка с субпикселями. size — кегль (1 em) в px; padding — поля
 * вокруг; antialias — число подпикселей на пиксель по каждой оси. boxes — метки букв: x — начало по продвижению,
 * w — ширина краски, advance — продвижение (в px).
 */
export function renderText(font, text, { size = 32, padding = 2, antialias = 4 } = {}) {
  if (!font || !font.unitsPerEm) throw new Error('renderText: нужен шрифт из parseFont');
  const scale = size / font.unitsPerEm;
  const chars = [...String(text ?? '')];
  const advs = chars.map((ch) => font.advance(font.glyphIndex(ch.codePointAt(0))));
  const totalAdvance = advs.reduce((s, a) => s + a, 0) * scale;
  const pad = Math.max(0, Math.round(padding));
  const asc = Math.round(font.ascender * scale), desc = Math.round(font.descender * scale);
  const width = Math.max(1, Math.ceil(totalAdvance) + pad * 2);
  const height = Math.max(1, asc - desc + pad * 2);
  const baseline = pad + asc;
  const polys = [], boxes = [];
  let pen = 0;
  for (let i = 0; i < chars.length; i++) {
    const ch = chars[i], gid = font.glyphIndex(ch.codePointAt(0)), adv = advs[i] * scale;
    const x0 = pad + pen;
    const cs = font.contours(gid);
    let inkLo = Infinity, inkHi = -Infinity;
    for (const contour of cs) {
      const flat = flattenContour(contour.map((p) => ({ x: x0 + p.x * scale, y: baseline - p.y * scale, on: p.on })));
      if (flat.length < 2) continue;
      for (const p of flat) { if (p.x < inkLo) inkLo = p.x; if (p.x > inkHi) inkHi = p.x; }
      polys.push(flat);
    }
    boxes.push({ ch, x: x0, w: inkHi > inkLo ? inkHi - inkLo : 0, advance: adv });
    pen += adv;
  }
  const gray = rasterizePolys(polys, width, height, antialias);
  return {
    width, height, gray, baseline,
    xHeight: font.xHeight * scale, capHeight: font.capHeight * scale,
    boxes,
  };
}

/** Одна буква — то же, что renderText для строки из одного символа. */
export function renderGlyph(font, ch, opts = {}) {
  return renderText(font, [...String(ch ?? '')][0] ?? '', opts);
}
