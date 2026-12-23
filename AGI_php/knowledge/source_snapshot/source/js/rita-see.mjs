/**
 * Зрение Риты, этап Ф4 (Rita/docs/14-SKILLS.md, раздел 3; Rita/docs/26-VISION.md): изображение → сцена из объектов с
 * признаками и отношениями — описание, которое мышление (Rita/brain/perception/RitaSee.php) превращает в понятия.
 * Без нейросетей и без сервера: несколько линейных проходов по уменьшенному снимку, работает на слабом устройстве.
 *
 *   seeScene(image, { maxSide, mmPerPx, refSize, refDimension, minArea, colors }) → rita-vision-scene/1
 *
 * image — { width, height, data } RGBA (как ImageData). Ход:
 *   1. уменьшение до maxSide (среднее по клетке) — цвет и яркость;
 *   2. фон — средний цвет рамки кадра; передний план — пиксели, далёкие от фона по цвету (порог Оцу по расстоянию);
 *   3. цвета переднего плана — k-средних (k ≤ colors, детерминированно: первый центр — самый частый, дальше —
 *      самые далёкие), объект — связная область одного цвета (4-связность);
 *   4. признаки объекта: рамка, площадь, центр, периметр, круглость 4πS/P², заполненность рамки, вытянутость и наклон по
 *      моментам, выпуклость (площадь к площади выпуклой оболочки), отверстия, число углов (упрощение контура),
 *      симметрия (наложение зеркального отражения), средний цвет в RGB и HSV;
 *   5. отношения: внутри, на (лежит сверху, касаясь), над, под, слева, справа, рядом; размеры в мм — по mmPerPx или по
 *      известному размеру самого большого объекта (refSize, refDimension: 'width' | 'height' | 'max').
 *
 * Названия форм и цветов здесь не решаются: это делают таблицы ветвлений мышления (see.shape, see.color) — данные, а
 * не код. Зрение даёт числа, мышление — понятия.
 */

const r2 = (v) => Math.round(v * 100) / 100;

/** Уменьшение RGBA до maxSide по большей стороне: среднее по клетке. → { w, h, r, g, b, k } k — во сколько раз уменьшено */
export function downscale(img, maxSide = 320) {
  const k = Math.max(1, Math.ceil(Math.max(img.width, img.height) / maxSide));
  const w = Math.max(1, Math.floor(img.width / k)), h = Math.max(1, Math.floor(img.height / k));
  const r = new Float32Array(w * h), g = new Float32Array(w * h), b = new Float32Array(w * h);
  for (let y = 0; y < h; y++) for (let x = 0; x < w; x++) {
    let sr = 0, sg = 0, sb = 0, n = 0;
    for (let yy = y * k; yy < (y + 1) * k && yy < img.height; yy++) for (let xx = x * k; xx < (x + 1) * k && xx < img.width; xx++) {
      const i = (yy * img.width + xx) * 4;
      sr += img.data[i]; sg += img.data[i + 1]; sb += img.data[i + 2]; n++;
    }
    const j = y * w + x;
    r[j] = sr / n; g[j] = sg / n; b[j] = sb / n;
  }
  return { w, h, r, g, b, k };
}

/** Порог Оцу по значениям 0…255. */
function otsu(vals) {
  const hist = new Array(256).fill(0);
  for (const v of vals) hist[Math.min(255, Math.max(0, Math.round(v)))]++;
  const total = vals.length;
  let sum = 0; for (let i = 0; i < 256; i++) sum += i * hist[i];
  let sumB = 0, wB = 0, best = 0, thr = 0;
  for (let t = 0; t < 256; t++) {
    wB += hist[t]; if (!wB) continue;
    const wF = total - wB; if (!wF) break;
    sumB += t * hist[t];
    const mB = sumB / wB, mF = (sum - sumB) / wF;
    const between = wB * wF * (mB - mF) ** 2;
    if (between > best) { best = between; thr = t; }
  }
  return thr;
}

const dist = (r1, g1, b1, r2_, g2, b2) => Math.sqrt(0.3 * (r1 - r2_) ** 2 + 0.59 * (g1 - g2) ** 2 + 0.11 * (b1 - b2) ** 2);

/** RGB 0…255 → HSV: h 0…359, s и v 0…100. */
export function hsv(r, g, b) {
  const mx = Math.max(r, g, b), mn = Math.min(r, g, b), d = mx - mn;
  let h = 0;
  if (d > 0) {
    if (mx === r) h = 60 * (((g - b) / d) % 6);
    else if (mx === g) h = 60 * ((b - r) / d + 2);
    else h = 60 * ((r - g) / d + 4);
  }
  if (h < 0) h += 360;
  return { h: Math.round(h) % 360, s: Math.round(mx === 0 ? 0 : (d / mx) * 100), v: Math.round((mx / 255) * 100) };
}

/** Фон и передний план: фон — средний цвет рамки, передний план — дальше порога Оцу по расстоянию от фона. */
function foreground(px) {
  const { w, h, r, g, b } = px;
  let br = 0, bg = 0, bb = 0, n = 0;
  for (let x = 0; x < w; x++) for (const y of [0, h - 1]) { const j = y * w + x; br += r[j]; bg += g[j]; bb += b[j]; n++; }
  for (let y = 0; y < h; y++) for (const x of [0, w - 1]) { const j = y * w + x; br += r[j]; bg += g[j]; bb += b[j]; n++; }
  br /= n; bg /= n; bb /= n;
  const d = new Float32Array(w * h);
  for (let j = 0; j < w * h; j++) d[j] = dist(r[j], g[j], b[j], br, bg, bb);
  // Порог Оцу, но не выше 45: на снимке с очень тёмными объектами Оцу уходит высоко и теряет светлые (жёлтый на белом).
  const thr = Math.min(45, Math.max(18, otsu(d)));
  const fg = new Uint8Array(w * h);
  for (let j = 0; j < w * h; j++) fg[j] = d[j] > thr ? 1 : 0;
  return { fg, bg: [Math.round(br), Math.round(bg), Math.round(bb)], thr };
}

/** k-средних по цветам переднего плана; детерминированно. → массив меток кластера (−1 — фон) и центры. */
function clusterColors(px, fg, maxK) {
  const { w, h, r, g, b } = px;
  const idx = [];
  for (let j = 0; j < w * h; j++) if (fg[j]) idx.push(j);
  if (idx.length === 0) return { label: new Int16Array(w * h).fill(-1), centers: [] };
  // Первый центр — самый частый грубый цвет (по 32 уровня), следующие — самые далёкие от уже выбранных.
  const counts = new Map();
  for (const j of idx) { const key = (r[j] >> 5) * 64 + (g[j] >> 5) * 8 + (b[j] >> 5); counts.set(key, (counts.get(key) || 0) + 1); }
  let bestKey = 0, bestN = -1;
  for (const [key, c] of counts) if (c > bestN) { bestN = c; bestKey = key; }
  const centers = [[((bestKey >> 6) & 7) * 32 + 16, ((bestKey >> 3) & 7) * 32 + 16, (bestKey & 7) * 32 + 16]];
  const step = Math.max(1, Math.floor(idx.length / 4000));
  while (centers.length < maxK) {
    let far = -1, farD = 0;
    for (let i = 0; i < idx.length; i += step) {
      const j = idx[i];
      let md = Infinity;
      for (const c of centers) md = Math.min(md, dist(r[j], g[j], b[j], c[0], c[1], c[2]));
      if (md > farD) { farD = md; far = j; }
    }
    if (far < 0 || farD < 40) break;   // заметно другого цвета нет — кластеров хватит
    centers.push([r[far], g[far], b[far]]);
  }
  const label = new Int16Array(w * h).fill(-1);
  for (let it = 0; it < 6; it++) {
    const acc = centers.map(() => [0, 0, 0, 0]);
    for (const j of idx) {
      let bi = 0, bd = Infinity;
      for (let c = 0; c < centers.length; c++) { const dd = dist(r[j], g[j], b[j], ...centers[c]); if (dd < bd) { bd = dd; bi = c; } }
      label[j] = bi; acc[bi][0] += r[j]; acc[bi][1] += g[j]; acc[bi][2] += b[j]; acc[bi][3]++;
    }
    for (let c = 0; c < centers.length; c++) if (acc[c][3]) centers[c] = [acc[c][0] / acc[c][3], acc[c][1] / acc[c][3], acc[c][2] / acc[c][3]];
  }
  return { label, centers };
}

/** Связные области одной метки (4-связность). → { comp: Int32Array (−1 — нет), regions: [{ id, pixels }] } */
function regions(label, w, h) {
  const comp = new Int32Array(w * h).fill(-1);
  const out = [];
  const stack = new Int32Array(w * h);
  for (let s = 0; s < w * h; s++) {
    if (label[s] < 0 || comp[s] >= 0) continue;
    const id = out.length, lab = label[s];
    let top = 0; stack[top++] = s; comp[s] = id;
    const pixels = [];
    while (top) {
      const j = stack[--top]; pixels.push(j);
      const x = j % w, y = (j - x) / w;
      if (x > 0 && comp[j - 1] < 0 && label[j - 1] === lab) { comp[j - 1] = id; stack[top++] = j - 1; }
      if (x < w - 1 && comp[j + 1] < 0 && label[j + 1] === lab) { comp[j + 1] = id; stack[top++] = j + 1; }
      if (y > 0 && comp[j - w] < 0 && label[j - w] === lab) { comp[j - w] = id; stack[top++] = j - w; }
      if (y < h - 1 && comp[j + w] < 0 && label[j + w] === lab) { comp[j + w] = id; stack[top++] = j + w; }
    }
    out.push({ id, lab, pixels });
  }
  return { comp, regions: out };
}

/** Выпуклая оболочка (монотонная цепь) и её площадь. */
function hullArea(pts) {
  if (pts.length < 3) return 0;
  const p = pts.slice().sort((a, b) => a[0] - b[0] || a[1] - b[1]);
  const cross = (o, a, b) => (a[0] - o[0]) * (b[1] - o[1]) - (a[1] - o[1]) * (b[0] - o[0]);
  const lo = [], up = [];
  for (const q of p) { while (lo.length >= 2 && cross(lo[lo.length - 2], lo[lo.length - 1], q) <= 0) lo.pop(); lo.push(q); }
  for (let i = p.length - 1; i >= 0; i--) { const q = p[i]; while (up.length >= 2 && cross(up[up.length - 2], up[up.length - 1], q) <= 0) up.pop(); up.push(q); }
  const hull = lo.slice(0, -1).concat(up.slice(0, -1));
  let a = 0;
  for (let i = 0; i < hull.length; i++) { const [x1, y1] = hull[i], [x2, y2] = hull[(i + 1) % hull.length]; a += x1 * y2 - x2 * y1; }
  return Math.abs(a) / 2;
}

/** Обход границы маски (Мур) от верхнего левого пикселя: точки контура по часовой стрелке. Нужен и глазу-учителю (rita-eye.mjs). */
export function trace(mask, w, h, start) {
  const dirs = [[1, 0], [1, 1], [0, 1], [-1, 1], [-1, 0], [-1, -1], [0, -1], [1, -1]];
  const inside = (x, y) => x >= 0 && y >= 0 && x < w && y < h && mask[y * w + x];
  const sx = start % w, sy = (start - sx) / w;
  const pts = [[sx, sy]];
  let x = sx, y = sy, d = 6;   // пришли сверху
  for (let guard = 0; guard < 4 * w * h; guard++) {
    let moved = false;
    for (let k = 0; k < 8; k++) {
      const nd = (d + 6 + k) % 8;   // ищем по часовой стрелке, начиная слева от прихода
      const nx = x + dirs[nd][0], ny = y + dirs[nd][1];
      if (inside(nx, ny)) { x = nx; y = ny; d = nd; moved = true; break; }
    }
    if (!moved || (x === sx && y === sy)) break;
    pts.push([x, y]);
  }
  return pts;
}

/** Число углов: упрощение замкнутого контура (Дуглас — Пекер) с допуском от размера. */
function corners(pts, eps) {
  if (pts.length < 4) return pts.length;
  const dp = (a, b) => {
    let far = -1, fd = 0;
    const [x1, y1] = pts[a], [x2, y2] = pts[b];
    const len = Math.hypot(x2 - x1, y2 - y1) || 1;
    for (let i = a + 1; i < b; i++) {
      const dd = Math.abs((x2 - x1) * (y1 - pts[i][1]) - (x1 - pts[i][0]) * (y2 - y1)) / len;
      if (dd > fd) { fd = dd; far = i; }
    }
    return fd > eps ? [...dp(a, far), ...dp(far, b).slice(1)] : [a, b];
  };
  // Разрезать контур в самой далёкой от начала точке и упростить обе половины.
  let far = 0, fd = 0;
  for (let i = 1; i < pts.length; i++) { const dd = Math.hypot(pts[i][0] - pts[0][0], pts[i][1] - pts[0][1]); if (dd > fd) { fd = dd; far = i; } }
  const ext = pts.concat([pts[0]]);
  const saved = pts; pts = ext;
  const keep = [...dp(0, far), ...dp(far, ext.length - 1).slice(1)];
  pts = saved;
  return Math.max(0, keep.length - 1);
}

/** Признаки одного объекта. */
function features(reg, w, h, compMask) {
  const n = reg.pixels.length;
  let minX = w, minY = h, maxX = 0, maxY = 0, sx = 0, sy = 0;
  for (const j of reg.pixels) { const x = j % w, y = (j - x) / w; sx += x; sy += y; if (x < minX) minX = x; if (y < minY) minY = y; if (x > maxX) maxX = x; if (y > maxY) maxY = y; }
  const cx = sx / n, cy = sy / n, bw = maxX - minX + 1, bh = maxY - minY + 1;
  let mxx = 0, myy = 0, mxy = 0, perim = 0;
  const border = [];
  for (const j of reg.pixels) {
    const x = j % w, y = (j - x) / w;
    mxx += (x - cx) ** 2; myy += (y - cy) ** 2; mxy += (x - cx) * (y - cy);
    const edge = x === 0 || y === 0 || x === w - 1 || y === h - 1 || !compMask[j - 1] || !compMask[j + 1] || !compMask[j - w] || !compMask[j + w];
    if (edge) { perim++; border.push([x, y]); }
  }
  mxx /= n; myy /= n; mxy /= n;
  const tr = mxx + myy, det = mxx * myy - mxy * mxy, disc = Math.sqrt(Math.max(0, tr * tr / 4 - det));
  const l1 = tr / 2 + disc, l2 = Math.max(1e-6, tr / 2 - disc);
  // Отверстия: области не-объекта внутри рамки, не касающиеся её края.
  const box = new Uint8Array(bw * bh);
  for (const j of reg.pixels) { const x = j % w, y = (j - x) / w; box[(y - minY) * bw + (x - minX)] = 1; }
  let holes = 0, holeArea = 0;
  const seen = new Uint8Array(bw * bh);
  const st = [];
  for (let s = 0; s < bw * bh; s++) {
    if (box[s] || seen[s]) continue;
    let touch = false, area = 0; st.length = 0; st.push(s); seen[s] = 1;
    while (st.length) {
      const j = st.pop(); area++;
      const x = j % bw, y = (j - x) / bw;
      if (x === 0 || y === 0 || x === bw - 1 || y === bh - 1) touch = true;
      for (const [nx, ny] of [[x - 1, y], [x + 1, y], [x, y - 1], [x, y + 1]]) {
        if (nx < 0 || ny < 0 || nx >= bw || ny >= bh) continue;
        const k = ny * bw + nx; if (!box[k] && !seen[k]) { seen[k] = 1; st.push(k); }
      }
    }
    if (!touch && area >= Math.max(2, n * 0.004)) { holes++; holeArea += area; }
  }
  // Симметрия: доля пикселей, у которых есть зеркальный двойник относительно вертикали через центр рамки.
  let mirror = 0;
  for (let y = 0; y < bh; y++) for (let x = 0; x < bw; x++) if (box[y * bw + x] && box[y * bw + (bw - 1 - x)]) mirror++;
  const filled = n + holeArea;   // для формы — вместе с отверстиями (кольцо — круг с дыркой)
  const start = reg.pixels.reduce((a, j) => (j < a ? j : a), Infinity);
  const contour = trace(compMask, w, h, start);
  const P = Math.max(perim, 1) * 0.95;   // пиксельный периметр завышает длину наклонных сторон
  return {
    box: [minX, minY, bw, bh], cx, cy, area: n,
    aspect: r2(Math.max(bw, bh) / Math.min(bw, bh)),
    extent: r2(filled / (bw * bh)),
    circularity: r2(Math.min(1, (4 * Math.PI * filled) / (P * P))),
    convexity: r2(Math.min(1, filled / Math.max(1, hullArea(border)))),
    elongation: r2(Math.sqrt(l1 / l2)),
    angle: Math.round((0.5 * Math.atan2(2 * mxy, mxx - myy) * 180) / Math.PI),
    holes, corners: corners(contour, Math.max(1.5, Math.sqrt(filled) * 0.06)),
    symmetry: r2(mirror / n),
  };
}

/**
 * Признаки силуэта по готовой маске (1 — предмет): те же числа, что у объекта кадра. Так воображение Риты
 * (Rita/js/rita-imagine-sight.mjs) считает свои силуэты тем же кодом, что зрение — увиденное, и их можно сравнить.
 */
export function maskFeatures(mask, w, h) {
  const pixels = [];
  for (let j = 0; j < w * h; j++) if (mask[j]) pixels.push(j);
  if (!pixels.length) return null;
  const { box, cx, cy, area, angle, ...f } = features({ pixels }, w, h, mask);
  return f;
}

/**
 * Изображение → сцена. Объекты меньше minArea (доля кадра) отбрасываются как шум.
 * @returns {{ format: string, width: number, height: number, scale: object, background: object, objects: object[], relations: object[], stats: object }}
 */
export function seeScene(image, { maxSide = 320, mmPerPx = null, refSize = null, refDimension = 'width', minArea = 0.002, colors = 6 } = {}) {
  const t0 = Date.now();
  const px = downscale(image, maxSide);
  const { w, h } = px;
  const { fg, bg } = foreground(px);
  const { label, centers } = clusterColors(px, fg, colors);
  const { comp, regions: regs } = regions(label, w, h);
  const minPx = Math.max(6, Math.round(minArea * w * h));
  const kept = regs.filter((r) => r.pixels.length >= minPx).sort((a, b) => b.pixels.length - a.pixels.length);
  const objects = [];
  for (const reg of kept) {
    const mask = new Uint8Array(w * h);
    for (const j of reg.pixels) mask[j] = 1;
    const f = features(reg, w, h, mask);
    const [cr, cg, cb] = centers[reg.lab];
    objects.push({ id: 'o' + (objects.length + 1), _reg: reg, ...f, color: { r: Math.round(cr), g: Math.round(cg), b: Math.round(cb), ...hsv(cr, cg, cb) } });
  }
  // Обводка — не предмет: тонкий почти пустой объект (смешанные цвета на краю после уменьшения), рамка которого
  // совпадает с рамкой соседнего объекта.
  const near = (a, b) => a.every((v, i) => Math.abs(v - b[i]) <= 3);
  for (let i = objects.length - 1; i >= 0; i--) {
    const o = objects[i];
    if (o.extent < 0.12 && o.convexity < 0.2 && objects.some((p) => p !== o && near(o.box, p.box))) objects.splice(i, 1);
  }
  objects.forEach((o, i) => { o.id = 'o' + (i + 1); });
  // Масштаб: мм на пиксель исходного снимка → на пиксель уменьшенного.
  let mm = mmPerPx ? mmPerPx * px.k : null;
  if (!mm && refSize && objects.length) {
    const [, , bw, bh] = objects[0].box;
    const side = refDimension === 'height' ? bh : refDimension === 'max' ? Math.max(bw, bh) : bw;
    mm = refSize / side;
  }
  // Отношения: внутри (рамка в рамке и пиксели окружены), на, над, под, слева, справа, рядом.
  const relations = [];
  const inBox = (a, b) => a.box[0] >= b.box[0] && a.box[1] >= b.box[1] && a.box[0] + a.box[2] <= b.box[0] + b.box[2] && a.box[1] + a.box[3] <= b.box[1] + b.box[3];
  for (const a of objects) for (const b of objects) {
    if (a === b) continue;
    if (inBox(a, b) && a.area < b.area) { relations.push({ a: a.id, rel: 'in', b: b.id }); continue; }
    if (inBox(b, a) && b.area < a.area) continue;
    const ax0 = a.box[0], ax1 = a.box[0] + a.box[2], bx0 = b.box[0], bx1 = b.box[0] + b.box[2];
    const ay1 = a.box[1] + a.box[3], by0 = b.box[1];
    const overlapX = Math.min(ax1, bx1) - Math.max(ax0, bx0);
    const gapY = by0 - ay1;   // a выше b
    if (overlapX > 0.3 * Math.min(a.box[2], b.box[2]) && gapY >= -1 && gapY <= Math.max(2, 0.03 * h) && a.area < b.area) relations.push({ a: a.id, rel: 'on', b: b.id });
    else if (overlapX > 0 && gapY > 0) relations.push({ a: a.id, rel: 'above', b: b.id });
    const overlapY = Math.min(a.box[1] + a.box[3], b.box[1] + b.box[3]) - Math.max(a.box[1], b.box[1]);
    if (overlapY > 0 && ax1 <= bx0) relations.push({ a: a.id, rel: 'left', b: b.id });
    const gap = Math.max(bx0 - ax1, ax0 - bx1, b.box[1] - ay1, a.box[1] - (b.box[1] + b.box[3]));
    if (gap > 0 && gap < 0.5 * Math.min(Math.max(a.box[2], a.box[3]), Math.max(b.box[2], b.box[3])) && a.id < b.id) relations.push({ a: a.id, rel: 'near', b: b.id });
  }
  const scale = mm ? { mmPerPx: r2(mm / px.k), source: mmPerPx ? 'given' : 'ref' } : { mmPerPx: null, source: 'none' };
  const out = objects.map(({ _reg, cx, cy, box, area, ...o }) => ({
    ...o,
    box: box.map((v) => v * px.k), center: [Math.round(cx * px.k), Math.round(cy * px.k)],
    share: r2((area / (w * h)) * 100),   // доля кадра, %
    size: mm ? { w: Math.round(box[2] * mm), h: Math.round(box[3] * mm), unit: 'mm' } : { w: box[2] * px.k, h: box[3] * px.k, unit: 'px' },
  }));
  return {
    format: 'rita-vision-scene/1', width: image.width, height: image.height, scale,
    background: { r: bg[0], g: bg[1], b: bg[2], ...hsv(...bg) },
    objects: out, relations,
    stats: { ms: Date.now() - t0, analysed: [w, h], clusters: centers.length, regions: regs.length },
  };
}
