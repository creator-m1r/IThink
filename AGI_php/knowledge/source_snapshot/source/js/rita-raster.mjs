/**
 * Растровые примитивы Риты (конвейер «Рита видит и читает книги», этап 1): изображение → серое → двоичное,
 * связные области, проекции, наклон и выравнивание скана, утолщение/утончение, дырки, плотность краски, предпросмотр.
 * Одно ядро в браузере, приложении, на телефоне и в node:test — без DOM и canvas, без внешних библиотек.
 *
 *   toGray(image) → { width, height, gray }             RGBA {data} или {gray}; яркость 0.299R+0.587G+0.114B,
 *                                                       прозрачное — как белый фон.
 *   otsu(gray) → порог 0…255                            глобальный порог Оцу по гистограмме.
 *   binarize(gray, { method, window, k, offset }) → { width, height, bits, threshold }
 *                                                       'otsu' — глобальный; 'sauvola' — локальный
 *                                                       T = m·(1 + k·(s/128 − 1)) по окну (интегральные суммы и
 *                                                       квадраты) — неровный фон старых сканов.
 *   components(bin, { connectivity, minArea }) → { labels, items }   области краски; id по порядку обхода.
 *   По умолчанию 4-связность: буквы, касающиеся по диагонали, считаются раздельными (для пересчёта знаков).
 *   projection(bin, axis, box) → массив сумм           'x' — по столбцам, 'y' — по строкам.
 *   rotate(bin, deg) → bin                             поворот около центра, ближайший сосед, + против часовой.
 *   estimateSkew(bin, { maxDeg, stepDeg }) → угол       наклон строк: максимум дисперсии горизонтальной проекции.
 *   deskew(bin, opts) → { angle, bits }                выравнивание: поворот на −angle.
 *   crop(bin, box) / density(bin, box, cols, rows) / holes(bin, box)
 *   dilate(bin, r) / erode(bin, r) / skeleton(bin)      квадратное окно (2r+1) / утончение Чжана — Суня.
 *   blank(w, h) / drawLine / drawCircle / fillRect      построение двоичных картинок.
 *   toRgba(img) / fromGrayToRgba / addNoise(gray, { amount, seed }) / blurGray(gray, r)
 *
 * Форматы: RGBA — { width, height, data: Uint8ClampedArray }; серое — { width, height, gray: Uint8Array } (0 чёрный);
 * двоичное — { width, height, bits: Uint8Array } (1 — краска). Координаты — пиксели, начало слева сверху, y вниз.
 */

const clamp = (v, lo, hi) => (v < lo ? lo : v > hi ? hi : v);
const byte = (v) => clamp(Math.round(v), 0, 255);

/** Детерминированный ГПСЧ (mulberry32): одинаковый seed — одинаковый шум в браузере, приложении и тестах. */
export function mulberry32(seed = 1) {
  let a = seed >>> 0;
  return () => {
    a = (a + 0x6d2b79f5) | 0;
    let t = Math.imul(a ^ (a >>> 15), 1 | a);
    t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
    return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
  };
}

/** Серое изображение из RGBA или уже серого. Возвращает новый { width, height, gray: Uint8Array }. */
export function toGray(image) {
  if (!image || !(image.width > 0) || !(image.height > 0)) throw new Error('toGray: нужно изображение с width и height');
  const w = image.width | 0, h = image.height | 0, n = w * h;
  const out = new Uint8Array(n);
  if (image.gray) {
    const src = image.gray;
    for (let i = 0; i < n; i++) out[i] = byte(src[i]);
    return { width: w, height: h, gray: out };
  }
  const data = image.data;
  if (!data) throw new Error('toGray: нужен data (RGBA) или gray');
  for (let i = 0; i < n; i++) {
    const p = i * 4, a = (data[p + 3] ?? 255) / 255;
    const lum = 0.299 * data[p] + 0.587 * data[p + 1] + 0.114 * data[p + 2];
    out[i] = byte(lum * a + 255 * (1 - a));
  }
  return { width: w, height: h, gray: out };
}

/** Привести вход к серому { width, height, gray }; серое не копируется. */
function grayOf(img) {
  if (!img) throw new Error('нужно серое изображение');
  if (img.gray) return img;
  return toGray(img);
}

/** Порог Оцу по гистограмме 0…255 (глобальный, для ровного фона). */
export function otsu(gray) {
  const g = grayOf(gray).gray;
  const hist = new Float64Array(256);
  for (let i = 0; i < g.length; i++) hist[g[i]]++;
  const total = g.length;
  let sum = 0;
  for (let i = 0; i < 256; i++) sum += i * hist[i];
  let sumB = 0, wB = 0, best = -1, t = 127;
  for (let i = 0; i < 256; i++) {
    wB += hist[i];
    if (!wB) continue;
    const wF = total - wB;
    if (!wF) break;
    sumB += i * hist[i];
    const mB = sumB / wB, mF = (sum - sumB) / wF;
    const between = wB * wF * (mB - mF) * (mB - mF);
    if (between > best) { best = between; t = i + 0.5; }
  }
  return t;
}

/** Двоичное изображение: 1 — темнее порога (краска). 'sauvola' — локальный порог по окну. */
export function binarize(gray, { method = 'otsu', window = 25, k = 0.4, offset = 0 } = {}) {
  const { width: w, height: h, gray: g } = grayOf(gray);
  const n = w * h, bits = new Uint8Array(n);
  if (method === 'sauvola') {
    const I = new Float64Array((w + 1) * (h + 1)), Q = new Float64Array((w + 1) * (h + 1));
    for (let y = 0; y < h; y++) {
      let rs = 0, rq = 0;
      for (let x = 0; x < w; x++) {
        const v = g[y * w + x];
        rs += v; rq += v * v;
        const p = (y + 1) * (w + 1) + (x + 1);
        I[p] = I[p - (w + 1)] + rs;
        Q[p] = Q[p - (w + 1)] + rq;
      }
    }
    const r = Math.max(1, Math.floor(window / 2));
    let tsum = 0, tn = 0;
    for (let y = 0; y < h; y++) {
      const y0 = Math.max(0, y - r), y1 = Math.min(h, y + r + 1);
      for (let x = 0; x < w; x++) {
        const x0 = Math.max(0, x - r), x1 = Math.min(w, x + r + 1);
        const a = y0 * (w + 1) + x0, b = y0 * (w + 1) + x1, c = y1 * (w + 1) + x0, d = y1 * (w + 1) + x1;
        const cnt = (y1 - y0) * (x1 - x0);
        const sum = I[d] - I[b] - I[c] + I[a];
        const sq = Q[d] - Q[b] - Q[c] + Q[a];
        const m = sum / cnt, varr = Math.max(0, sq / cnt - m * m), s = Math.sqrt(varr);
        const t = m * (1 + k * (s / 128 - 1)) + offset;
        tsum += t; tn++;
        bits[y * w + x] = g[y * w + x] < t ? 1 : 0;
      }
    }
    return { width: w, height: h, bits, threshold: tn ? tsum / tn : otsu({ width: w, height: h, gray: g }) };
  }
  const threshold = otsu({ width: w, height: h, gray: g }) + offset;
  for (let i = 0; i < n; i++) bits[i] = g[i] < threshold ? 1 : 0;
  return { width: w, height: h, bits, threshold };
}

/** Связные области краски. → { labels: Int32Array (0 — фон), items: [{ id, x, y, w, h, area, cx, cy }] }. */
export function components(bin, { connectivity = 4, minArea = 1 } = {}) {
  const { width: w, height: h, bits } = bin, n = w * h;
  const labels = new Int32Array(n), items = [], stack = new Int32Array(n);
  const nb = connectivity === 4
    ? [[-1, 0], [1, 0], [0, -1], [0, 1]]
    : [[-1, 0], [1, 0], [0, -1], [0, 1], [-1, -1], [1, -1], [-1, 1], [1, 1]];
  let next = 0;
  for (let s = 0; s < n; s++) {
    if (!bits[s] || labels[s]) continue;
    const id = ++next, it = { id, x: w, y: h, w: 0, h: 0, area: 0, cx: 0, cy: 0 };
    let top = 0; stack[top++] = s; labels[s] = id;
    let sx = 0, sy = 0;
    while (top) {
      const p = stack[--top], x = p % w, y = (p - x) / w;
      it.area++; sx += x; sy += y;
      if (x < it.x) it.x = x;
      if (y < it.y) it.y = y;
      if (x + 1 > it.x + it.w) it.w = x + 1 - it.x;
      if (y + 1 > it.y + it.h) it.h = y + 1 - it.y;
      for (let k = 0; k < nb.length; k++) {
        const nx = x + nb[k][0], ny = y + nb[k][1];
        if (nx < 0 || ny < 0 || nx >= w || ny >= h) continue;
        const q = ny * w + nx;
        if (bits[q] && !labels[q]) { labels[q] = id; stack[top++] = q; }
      }
    }
    it.cx = sx / it.area; it.cy = sy / it.area;
    if (it.area >= minArea) items.push(it);
  }
  return { labels, items };
}

/** Проекция краски: 'x' — суммы по столбцам (длина w), 'y' — по строкам (длина h). */
export function projection(bin, axis, box) {
  const { width: w, height: h, bits } = bin;
  const b = box || { x: 0, y: 0, w, h };
  const x0 = Math.max(0, Math.floor(b.x)), y0 = Math.max(0, Math.floor(b.y));
  const x1 = Math.min(w, Math.ceil(b.x + b.w)), y1 = Math.min(h, Math.ceil(b.y + b.h));
  if (axis === 'x') {
    const out = new Float64Array(Math.max(0, x1 - x0));
    for (let y = y0; y < y1; y++) for (let x = x0; x < x1; x++) if (bits[y * w + x]) out[x - x0]++;
    return out;
  }
  if (axis === 'y') {
    const out = new Float64Array(Math.max(0, y1 - y0));
    for (let y = y0; y < y1; y++) for (let x = x0; x < x1; x++) if (bits[y * w + x]) out[y - y0]++;
    return out;
  }
  throw new Error(`projection: ось '${axis}' — нужна 'x' или 'y'`);
}

/**
 * Поворот около центра на deg градусов, + против часовой (ось y вниз), размер и начало те же. Ближайший сосед:
 * для пикселя результата берём точку источника, повёрнутую на −deg.
 */
export function rotate(bin, deg) {
  const { width: w, height: h, bits } = bin;
  const out = new Uint8Array(w * h);
  const a = (deg * Math.PI) / 180, c = Math.cos(a), s = Math.sin(a);
  const cx = (w - 1) / 2, cy = (h - 1) / 2;
  for (let y = 0; y < h; y++) {
    const dy = y - cy;
    for (let x = 0; x < w; x++) {
      const dx = x - cx;
      const sx = Math.round(cx + dx * c - dy * s), sy = Math.round(cy + dx * s + dy * c);
      let v = 0;
      if (sx >= 0 && sy >= 0 && sx < w && sy < h) v = bits[sy * w + sx];
      out[y * w + x] = v;
    }
  }
  return { width: w, height: h, bits: out };
}

/** Дисперсия горизонтальной проекции (строк): ровные строки текста дают резкие пики. */
function rowVariance(bin) {
  const p = projection(bin, 'y'), n = p.length;
  if (!n) return 0;
  let m = 0;
  for (let i = 0; i < n; i++) m += p[i];
  m /= n;
  let v = 0;
  for (let i = 0; i < n; i++) v += (p[i] - m) * (p[i] - m);
  return v / n;
}

/**
 * Наклон строк: угол a, при котором поворот на −a даёт самый резкий профиль строк. Знак согласован с rotate():
 * картинку повернули на +2,5° → estimateSkew вернёт +2,5°, а deskew повернёт на −2,5°.
 */
export function estimateSkew(bin, { maxDeg = 5, stepDeg = 0.1 } = {}) {
  const steps = Math.max(1, Math.round(maxDeg / stepDeg));
  let best = 0, bestV = -Infinity;
  for (let i = -steps; i <= steps; i++) {
    const a = i * stepDeg;
    const v = rowVariance(rotate(bin, -a));
    if (v > bestV) { bestV = v; best = a; }
  }
  return best;
}

/** Выровнять наклон: угол из estimateSkew и повёрнутое на −angle изображение. */
export function deskew(bin, opts = {}) {
  const angle = estimateSkew(bin, opts);
  const r = rotate(bin, -angle);
  return { angle, width: r.width, height: r.height, bits: r.bits };
}

/** Окно двоичного изображения (всё за границей — фон). */
export function crop(bin, box) {
  const { width: W, height: H, bits } = bin;
  const x0 = Math.round(box.x), y0 = Math.round(box.y), w = Math.max(0, Math.round(box.w)), h = Math.max(0, Math.round(box.h));
  const out = new Uint8Array(w * h);
  for (let y = 0; y < h; y++) {
    const sy = y0 + y;
    if (sy < 0 || sy >= H) continue;
    for (let x = 0; x < w; x++) {
      const sx = x0 + x;
      if (sx >= 0 && sx < W) out[y * w + x] = bits[sy * W + sx];
    }
  }
  return { width: w, height: h, bits: out };
}

/**
 * Доля краски в ячейках сетки cols×rows: окно отображается целиком, дробные границы ячеек учитываются площадью
 * перекрытия с пикселями. Всё за границей изображения — фон.
 */
export function density(bin, box, cols, rows) {
  const { width: W, height: H, bits } = bin;
  const b = box || { x: 0, y: 0, w: W, h: H };
  const C = Math.max(1, cols | 0), R = Math.max(1, rows | 0);
  const out = new Float32Array(C * R);
  const cw = b.w / C, ch = b.h / R;
  for (let r = 0; r < R; r++) {
    const y0 = b.y + r * ch, y1 = y0 + ch;
    const py0 = Math.max(0, Math.floor(y0)), py1 = Math.min(H, Math.ceil(y1));
    for (let c = 0; c < C; c++) {
      const x0 = b.x + c * cw, x1 = x0 + cw;
      const px0 = Math.max(0, Math.floor(x0)), px1 = Math.min(W, Math.ceil(x1));
      let paint = 0;
      for (let py = py0; py < py1; py++) {
        const oy = Math.min(y1, py + 1) - Math.max(y0, py);
        if (oy <= 0) continue;
        for (let px = px0; px < px1; px++) {
          if (!bits[py * W + px]) continue;
          const ox = Math.min(x1, px + 1) - Math.max(x0, px);
          if (ox > 0) paint += ox * oy;
        }
      }
      out[r * C + c] = paint / ((x1 - x0) * (y1 - y0));
    }
  }
  return out;
}

/** Число замкнутых «дырок»: связные области фона внутри окна, не касающиеся его края. */
export function holes(bin, box) {
  const { width: W, height: H, bits } = bin;
  const b = box || { x: 0, y: 0, w: W, h: H };
  const x0 = Math.max(0, Math.round(b.x)), y0 = Math.max(0, Math.round(b.y));
  const x1 = Math.min(W, Math.round(b.x + b.w)), y1 = Math.min(H, Math.round(b.y + b.h));
  const w = x1 - x0, h = y1 - y0;
  if (w <= 0 || h <= 0) return 0;
  const seen = new Uint8Array(w * h), stack = new Int32Array(w * h);
  const isBg = (x, y) => !bits[(y0 + y) * W + (x0 + x)];
  let top = 0;
  const push = (x, y) => {
    if (x < 0 || y < 0 || x >= w || y >= h) return;
    const p = y * w + x;
    if (seen[p] || !isBg(x, y)) return;
    seen[p] = 1; stack[top++] = p;
  };
  for (let x = 0; x < w; x++) { push(x, 0); push(x, h - 1); }
  for (let y = 0; y < h; y++) { push(0, y); push(w - 1, y); }
  const flood = () => {
    while (top) {
      const p = stack[--top], x = p % w, y = (p - x) / w;
      push(x - 1, y); push(x + 1, y); push(x, y - 1); push(x, y + 1);
    }
  };
  flood();
  let count = 0;
  for (let p = 0; p < w * h; p++) {
    if (seen[p] || !isBg(p % w, (p - (p % w)) / w)) continue;
    seen[p] = 1; stack[top++] = p; flood();
    count++;
  }
  return count;
}

/** Морфология квадратным окном (2r+1) раздельно по осям: расширение (grow) или сужение. */
function morph(bin, r, grow) {
  const { width: w, height: h, bits } = bin;
  const n = w * h, R = Math.max(0, Math.round(r));
  if (R === 0) return { width: w, height: h, bits: Uint8Array.from(bits) };
  let a = Uint8Array.from(bits), b = new Uint8Array(n);
  for (let pass = 0; pass < 2; pass++) {
    const horiz = pass === 0, len = horiz ? w : h, rows = horiz ? h : w;
    for (let j = 0; j < rows; j++) {
      for (let i = 0; i < len; i++) {
        let v = grow ? 0 : 1;
        for (let d = -R; d <= R; d++) {
          const q = clamp(i + d, 0, len - 1);
          const s = a[horiz ? j * w + q : q * w + j];
          if (grow ? s : !s) { v = grow ? 1 : 0; break; }
        }
        b[horiz ? j * w + i : i * w + j] = v;
      }
    }
    const t = a; a = b; b = t;
  }
  return { width: w, height: h, bits: a };
}

/** Расширение краски квадратным окном радиуса r. */
export function dilate(bin, r) { return morph(bin, r, true); }

/** Сужение краски квадратным окном радиуса r. */
export function erode(bin, r) { return morph(bin, r, false); }

/**
 * Утончение Чжана — Суня: каждая итерация удаляет граничные пиксели, у которых 2…6 соседей и ровно один переход
 * «фон → краска» по кольцу; два подпрохода дают линию толщиной 1 px.
 */
/**
 * Удаление ступенчатых углов после Чжана–Суня: точка удаляется, если это не конец и не развилка
 * (число переходов A === 1), у неё есть вертикальный и горизонтальный 4-сосед, а диагональ между ними пуста.
 * Повторяется до устойчивости — скелет на кривых становится 8-связной линией без «лестниц».
 */
function fgComponents(nb) {
  const P = [[0, -1], [1, -1], [1, 0], [1, 1], [0, 1], [-1, 1], [-1, 0], [-1, -1]];
  const seen = new Array(8).fill(false);
  let c = 0;
  for (let i = 0; i < 8; i += 1) {
    if (!nb[i] || seen[i]) continue;
    c += 1;
    const stack = [i];
    seen[i] = true;
    while (stack.length) {
      const j = stack.pop();
      const [jx, jy] = P[j];
      for (let k = 0; k < 8; k += 1) {
        if (!nb[k] || seen[k]) continue;
        const [kx, ky] = P[k];
        if (Math.abs(jx - kx) <= 1 && Math.abs(jy - ky) <= 1) { seen[k] = true; stack.push(k); }
      }
    }
  }
  return c;
}

/**
 * Удаление ступенчатых L-углов после Чжана–Суня. Точка удаляется, если: не конец (B ≥ 2), у неё ровно
 * два 4-соседа — вертикальный и горизонтальный (не противоположные), диагональ между ними пуста, соседей
 * не больше трёх, и после удаления 8-соседи остаются одной связной группой. Повтор до устойчивости.
 */
function thinCorners(img, w, h) {
  const at = (x, y) => (x < 0 || y < 0 || x >= w || y >= h ? 0 : img[y * w + x]);
  let changed = true, guard = 0;
  while (changed && guard++ < 200) {
    changed = false;
    const del = [];
    const delSet = new Set();
    for (let y = 1; y < h - 1; y += 1) {
      for (let x = 1; x < w - 1; x += 1) {
        if (!img[y * w + x]) continue;
        const p2 = at(x, y - 1), p3 = at(x + 1, y - 1), p4 = at(x + 1, y), p5 = at(x + 1, y + 1);
        const p6 = at(x, y + 1), p7 = at(x - 1, y + 1), p8 = at(x - 1, y), p9 = at(x - 1, y - 1);
        const nb = [p2, p3, p4, p5, p6, p7, p8, p9];
        const B = p2 + p3 + p4 + p5 + p6 + p7 + p8 + p9;
        if (B < 2 || B > 3) continue; // конец или развилка
        const four = p2 + p4 + p6 + p8;
        if (four !== 2) continue; // нужен ровно один вертикальный и один горизонтальный 4-сосед
        let diagEmpty = false;
        if (p2 && p4) diagEmpty = !p3;
        else if (p4 && p6) diagEmpty = !p5;
        else if (p6 && p8) diagEmpty = !p7;
        else if (p8 && p2) diagEmpty = !p9;
        if (!diagEmpty) continue;
        if (fgComponents(nb) !== 1) continue; // удаление не должно рвать соседей
        let clash = false;
        for (let dy = -1; dy <= 1 && !clash; dy += 1) {
          for (let dx = -1; dx <= 1; dx += 1) {
            if (!dx && !dy) continue;
            if (delSet.has((y + dy) * w + (x + dx))) { clash = true; break; }
          }
        }
        if (clash) continue; // за проход удаляем только попарно несоседние углы
        delSet.add(y * w + x);
        del.push(y * w + x);
      }
    }
    if (del.length) { changed = true; for (const p of del) img[p] = 0; }
  }
}

export function skeleton(bin) {
  const { width: w, height: h } = bin;
  const img = Uint8Array.from(bin.bits);
  const at = (x, y) => (x < 0 || y < 0 || x >= w || y >= h ? 0 : img[y * w + x]);
  let changed = true, guard = 0;
  while (changed && guard++ < 200) {
    changed = false;
    for (let step = 0; step < 2; step++) {
      const del = [];
      for (let y = 0; y < h; y++) {
        for (let x = 0; x < w; x++) {
          if (!img[y * w + x]) continue;
          const p2 = at(x, y - 1), p3 = at(x + 1, y - 1), p4 = at(x + 1, y), p5 = at(x + 1, y + 1);
          const p6 = at(x, y + 1), p7 = at(x - 1, y + 1), p8 = at(x - 1, y), p9 = at(x - 1, y - 1);
          const B = p2 + p3 + p4 + p5 + p6 + p7 + p8 + p9;
          if (B < 2 || B > 6) continue;
          const seq = [p2, p3, p4, p5, p6, p7, p8, p9, p2];
          let A = 0;
          for (let k = 0; k < 8; k++) if (!seq[k] && seq[k + 1]) A++;
          if (A !== 1) continue;
          if (step === 0) {
            if (p2 * p4 * p6) continue;
            if (p4 * p6 * p8) continue;
          } else {
            if (p2 * p4 * p8) continue;
            if (p2 * p6 * p8) continue;
          }
          del.push(y * w + x);
        }
      }
      if (del.length) { changed = true; for (const p of del) img[p] = 0; }
    }
  }
  thinCorners(img, w, h);
  return { width: w, height: h, bits: img };
}

/** Пустое двоичное изображение. */
export function blank(width, height) {
  const w = Math.max(1, Math.round(width)), h = Math.max(1, Math.round(height));
  return { width: w, height: h, bits: new Uint8Array(w * h) };
}

/** Отрезок толщиной thickness (≥1; 1 — линия Брезенхема, иначе расстояние до отрезка). */
export function drawLine(bin, x0, y0, x1, y1, thickness = 1) {
  const { width: w, height: h, bits } = bin;
  const t = Math.max(1, thickness);
  const put = (x, y) => { if (x >= 0 && y >= 0 && x < w && y < h) bits[y * w + x] = 1; };
  if (t <= 1) {
    let x = Math.round(x0), y = Math.round(y0);
    const xe = Math.round(x1), ye = Math.round(y1);
    const dx = Math.abs(xe - x), dy = -Math.abs(ye - y), sx = x < xe ? 1 : -1, sy = y < ye ? 1 : -1;
    let err = dx + dy;
    for (;;) {
      put(x, y);
      if (x === xe && y === ye) break;
      const e2 = 2 * err;
      if (e2 >= dy) { err += dy; x += sx; }
      if (e2 <= dx) { err += dx; y += sy; }
    }
    return bin;
  }
  const r = t / 2, ax = x0, ay = y0, bx = x1, by = y1;
  const dx = bx - ax, dy = by - ay, len2 = dx * dx + dy * dy;
  const xa = Math.max(0, Math.floor(Math.min(ax, bx) - r)), xb = Math.min(w - 1, Math.ceil(Math.max(ax, bx) + r));
  const ya = Math.max(0, Math.floor(Math.min(ay, by) - r)), yb = Math.min(h - 1, Math.ceil(Math.max(ay, by) + r));
  for (let y = ya; y <= yb; y++) {
    for (let x = xa; x <= xb; x++) {
      let u = len2 ? ((x - ax) * dx + (y - ay) * dy) / len2 : 0;
      u = clamp(u, 0, 1);
      const px = ax + u * dx, py = ay + u * dy;
      if ((x - px) ** 2 + (y - py) ** 2 <= r * r) bits[y * w + x] = 1;
    }
  }
  return bin;
}

/** Окружность (контур, не диск) толщиной thickness. */
export function drawCircle(bin, cx, cy, r, thickness = 1) {
  const { width: w, height: h, bits } = bin;
  const t = Math.max(1, thickness), half = Math.max(0.5, t / 2);
  const x0 = Math.max(0, Math.floor(cx - r - half)), x1 = Math.min(w - 1, Math.ceil(cx + r + half));
  const y0 = Math.max(0, Math.floor(cy - r - half)), y1 = Math.min(h - 1, Math.ceil(cy + r + half));
  for (let y = y0; y <= y1; y++) {
    for (let x = x0; x <= x1; x++) {
      const d = Math.sqrt((x - cx) ** 2 + (y - cy) ** 2);
      if (Math.abs(d - r) <= half) bits[y * w + x] = 1;
    }
  }
  return bin;
}

/** Заливка прямоугольника. */
export function fillRect(bin, x, y, w, h) {
  const { width: W, height: H, bits } = bin;
  const x0 = Math.max(0, Math.round(x)), y0 = Math.max(0, Math.round(y)), x1 = Math.min(W, Math.round(x + w)), y1 = Math.min(H, Math.round(y + h));
  for (let yy = y0; yy < y1; yy++) for (let xx = x0; xx < x1; xx++) bits[yy * W + xx] = 1;
  return bin;
}

/** Двоичное или серое → RGBA для предпросмотра (краска чёрная, фон белый; серое — как есть). */
export function toRgba(img) {
  const { width: w, height: h } = img, data = new Uint8ClampedArray(w * h * 4);
  if (img.bits) {
    for (let i = 0; i < w * h; i++) {
      const v = img.bits[i] ? 0 : 255, p = i * 4;
      data[p] = v; data[p + 1] = v; data[p + 2] = v; data[p + 3] = 255;
    }
  } else {
    const g = img.gray || toGray(img).gray;
    for (let i = 0; i < w * h; i++) {
      const p = i * 4, v = g[i];
      data[p] = v; data[p + 1] = v; data[p + 2] = v; data[p + 3] = 255;
    }
  }
  return { width: w, height: h, data };
}

/** Серое → RGBA (то же представление, что у toRgba). */
export function fromGrayToRgba(gray) { return toRgba(grayOf(gray)); }

/** Шум «соль-перец»: доля amount пикселей становится чёрной или белой (поровну), seed — детерминированный. */
export function addNoise(gray, { amount = 0.05, seed = 1 } = {}) {
  const { width: w, height: h, gray: g } = grayOf(gray);
  const out = Uint8Array.from(g), rnd = mulberry32(seed);
  const p = clamp(Number(amount) || 0, 0, 1);
  if (!p) return { width: w, height: h, gray: out };
  const hits = Math.round(w * h * p);
  for (let k = 0; k < hits; k++) {
    const i = Math.floor(rnd() * w * h);
    out[i] = rnd() < 0.5 ? 0 : 255;
  }
  return { width: w, height: h, gray: out };
}

/** Коробочное размытие серого радиуса r (два прохода, край — повтор крайнего пикселя). */
export function blurGray(gray, r = 1) {
  const { width: w, height: h, gray: g } = grayOf(gray);
  const R = Math.max(0, Math.round(r));
  if (!R) return { width: w, height: h, gray: Uint8Array.from(g) };
  let a = Float32Array.from(g), b = new Float32Array(w * h);
  for (let pass = 0; pass < 2; pass++) {
    const horiz = pass === 0, len = horiz ? w : h, rows = horiz ? h : w;
    for (let j = 0; j < rows; j++) {
      const at = (i) => (horiz ? j * w + i : i * w + j);
      let s = 0;
      for (let i = -R; i <= R; i++) s += a[at(clamp(i, 0, len - 1))];
      for (let i = 0; i < len; i++) {
        b[at(i)] = s / (2 * R + 1);
        s += a[at(Math.min(len - 1, i + R + 1))] - a[at(Math.max(0, i - R))];
      }
    }
    const t = a; a = b; b = t;
  }
  const out = new Uint8Array(w * h);
  for (let i = 0; i < out.length; i++) out[i] = byte(a[i]);
  return { width: w, height: h, gray: out };
}
