/**
 * Зрение Риты, этап Ф1 (Rita/docs/14-SKILLS.md): фото детали → контур силуэта и отверстий → прямые,
 * дуги и окружности → элементы эскиза в мм по известному размеру. Без нейросетей и без сервера: чистые функции над
 * изображением { width, height, data } (как ImageData — RGBA по байту) — одно ядро в браузере, в приложении, на
 * телефоне и в node:test.
 *
 *   photoSketch(image, { size, dimension, mmPerPx, sensitivity, detail, maxSide }) →
 *     { ok, entities, width, height, mmPerPx, scaled, holes, outline, preview, stats, warnings }
 *
 * Ход: оттенки серого (уменьшение до maxSide по большей стороне) → размытие → порог Оцу (+ чувствительность) → фон —
 * класс, которого больше по краю кадра → маска детали → замыкание мелких разрывов → самая большая область → отверстия
 * (области фона внутри неё) → обход контура (Мур) со сдвигом на полпикселя наружу → сглаживание → Дуглас — Пекер →
 * окружности (подбор Каса), дуги (жадно по соседним вершинам), выравнивание почти горизонтальных и вертикальных
 * сторон → масштаб → элементы { line, arc, circle } (низ детали — v = 0, середина — u = 0; v вверх).
 */

const TAU = Math.PI * 2;
const r3 = (x) => Math.round(x * 1000) / 1000 + 0;
// Дуги — точнее: тысячная радиана на R20 — 0,02 мм зазора на стыке с прямой, и профиль не замыкается.
const r6 = (x) => Math.round(x * 1e6) / 1e6 + 0;
const ccw = (a, b) => { let d = (b - a) % TAU; if (d <= 0) d += TAU; return d; };

/** Оттенки серого 0…255 с уменьшением усреднением по клетке. Прозрачное — как белый фон. → { w, h, g, k } */
export function toGray(img, maxSide = 900) {
  const { width: W, height: H, data } = img;
  const k = Math.max(1, Math.max(W, H) / maxSide);
  const w = Math.max(1, Math.round(W / k)), h = Math.max(1, Math.round(H / k));
  const g = new Float32Array(w * h);
  for (let y = 0; y < h; y++) {
    const y0 = Math.floor(y * k), y1 = Math.min(H, Math.max(y0 + 1, Math.floor((y + 1) * k)));
    for (let x = 0; x < w; x++) {
      const x0 = Math.floor(x * k), x1 = Math.min(W, Math.max(x0 + 1, Math.floor((x + 1) * k)));
      let s = 0, n = 0;
      for (let yy = y0; yy < y1; yy++) {
        for (let xx = x0; xx < x1; xx++) {
          const i = (yy * W + xx) * 4, a = data[i + 3] / 255;
          s += (0.299 * data[i] + 0.587 * data[i + 1] + 0.114 * data[i + 2]) * a + 255 * (1 - a); n++;
        }
      }
      g[y * w + x] = s / n;
    }
  }
  return { w, h, g, k };
}

/** Размытие: два прохода прямоугольным окном радиуса r по строкам и столбцам (близко к гауссову). */
export function blur(g, w, h, r = 1) {
  if (r < 1) return g;
  let a = Float32Array.from(g), b = new Float32Array(g.length);
  const pass = (src, dst, horiz) => {
    const n = horiz ? w : h, m = horiz ? h : w;
    for (let j = 0; j < m; j++) {
      const at = (i) => (horiz ? j * w + i : i * w + j);
      let s = 0;
      for (let i = -r; i <= r; i++) s += src[at(Math.min(n - 1, Math.max(0, i)))];
      for (let i = 0; i < n; i++) {
        dst[at(i)] = s / (2 * r + 1);
        s += src[at(Math.min(n - 1, i + r + 1))] - src[at(Math.max(0, i - r))];
      }
    }
  };
  for (let k = 0; k < 2; k++) { pass(a, b, true); pass(b, a, false); }
  return a;
}

/** Порог Оцу по гистограмме 0…255. */
export function otsu(g) {
  const hist = new Float64Array(256);
  for (const v of g) hist[Math.max(0, Math.min(255, Math.round(v)))]++;
  const total = g.length;
  let sum = 0;
  for (let i = 0; i < 256; i++) sum += i * hist[i];
  let sumB = 0, wB = 0, best = 0, t = 127;
  for (let i = 0; i < 256; i++) {
    wB += hist[i]; if (!wB) continue;
    const wF = total - wB; if (!wF) break;
    sumB += i * hist[i];
    const mB = sumB / wB, mF = (sum - sumB) / wF, between = wB * wF * (mB - mF) ** 2;
    if (between > best) { best = between; t = i + 0.5; }
  }
  return t;
}

/** Расширение (max) или сужение (min) маски квадратным окном радиуса r — раздельно по осям. */
function morph(m, w, h, r, grow) {
  let a = m, b = new Uint8Array(m.length);
  for (const horiz of [true, false]) {
    const n = horiz ? w : h, rows = horiz ? h : w;
    for (let j = 0; j < rows; j++) {
      for (let i = 0; i < n; i++) {
        let v = grow ? 0 : 1;
        for (let d = -r; d <= r; d++) {
          const q = Math.min(n - 1, Math.max(0, i + d)), x = a[horiz ? j * w + q : q * w + j];
          if (grow ? x : !x) { v = grow ? 1 : 0; break; }
        }
        b[horiz ? j * w + i : i * w + j] = v;
      }
    }
    [a, b] = [b, new Uint8Array(m.length)];
  }
  return a;
}

/** Связные области (4-связность) пикселей со значением val. → { labels (0 — чужие), regions: [{ id, area, border, x0, y0, x1, y1, start }] } */
export function regionsOf(m, w, h, val = 1) {
  const labels = new Int32Array(w * h);
  const regions = [];
  const stack = new Int32Array(w * h);
  for (let s = 0; s < w * h; s++) {
    if (m[s] !== val || labels[s]) continue;
    const id = regions.length + 1;
    const R = { id, area: 0, border: false, x0: w, y0: h, x1: 0, y1: 0, start: s };
    let top = 0; stack[top++] = s; labels[s] = id;
    while (top) {
      const p = stack[--top], x = p % w, y = (p - x) / w;
      R.area++;
      if (x < R.x0) R.x0 = x; if (x > R.x1) R.x1 = x; if (y < R.y0) R.y0 = y; if (y > R.y1) R.y1 = y;
      if (x === 0 || y === 0 || x === w - 1 || y === h - 1) R.border = true;
      if (x > 0 && m[p - 1] === val && !labels[p - 1]) { labels[p - 1] = id; stack[top++] = p - 1; }
      if (x < w - 1 && m[p + 1] === val && !labels[p + 1]) { labels[p + 1] = id; stack[top++] = p + 1; }
      if (y > 0 && m[p - w] === val && !labels[p - w]) { labels[p - w] = id; stack[top++] = p - w; }
      if (y < h - 1 && m[p + w] === val && !labels[p + w]) { labels[p + w] = id; stack[top++] = p + w; }
    }
    regions.push(R);
  }
  return { labels, regions };
}

// Соседи по часовой стрелке (y вниз): З, СЗ, С, СВ, В, ЮВ, Ю, ЮЗ.
const N8 = [[-1, 0], [-1, -1], [0, -1], [1, -1], [1, 0], [1, 1], [0, 1], [-1, 1]];
const dirOf = (dx, dy) => N8.findIndex(([a, b]) => a === dx && b === dy);

/**
 * Обход границы области (Мур): центры граничных пикселей по часовой стрелке. start — верхний левый пиксель области
 * (первый в порядке строк), его западный сосед — снаружи.
 */
export function traceRegion(labels, w, h, id, start) {
  const inside = (x, y) => x >= 0 && y >= 0 && x < w && y < h && labels[y * w + x] === id;
  const sx = start % w, sy = (start - sx) / w;
  const pts = [[sx, sy]];
  let x = sx, y = sy, b = 0, second = null;
  for (let guard = 0; guard < 4 * w * h + 8; guard++) {
    let moved = false;
    for (let k = 1; k <= 8; k++) {
      const d = (b + k) % 8, nx = x + N8[d][0], ny = y + N8[d][1];
      if (!inside(nx, ny)) continue;
      const prev = N8[(d + 7) % 8];
      const px = x + prev[0], py = y + prev[1];
      if (x === sx && y === sy && second && nx === second[0] && ny === second[1]) return pts;
      b = dirOf(px - nx, py - ny);
      x = nx; y = ny; moved = true;
      if (!second) second = [x, y];
      pts.push([x, y]);
      break;
    }
    if (!moved) return pts; // один пиксель
  }
  return pts;
}

/** Площадь со знаком (y вниз: > 0 — по часовой стрелке на экране). */
const areaOf = (p) => { let s = 0; for (let i = 0; i < p.length; i++) { const a = p[i], b = p[(i + 1) % p.length]; s += a[0] * b[1] - b[0] * a[1]; } return s / 2; };

/**
 * Замкнутый контур по центрам пикселей → сглаженный и сдвинутый на полпикселя наружу (граница области проходит по
 * краю пикселей, а не по их центрам; без сдвига деталь выходила бы на пиксель меньше, отверстие — тоже меньше).
 */
export function refineContour(pts, passes = 2) {
  let p = pts.slice();
  if (p.length > 2 && p[0][0] === p.at(-1)[0] && p[0][1] === p.at(-1)[1]) p.pop();
  const n = p.length;
  if (n < 3) return p.map((q) => [...q]);
  for (let k = 0; k < passes; k++) p = p.map((q, i) => { const a = p[(i - 1 + n) % n], c = p[(i + 1) % n]; return [(a[0] + 2 * q[0] + c[0]) / 4, (a[1] + 2 * q[1] + c[1]) / 4]; });
  const s = Math.sign(areaOf(p)) || 1;
  return p.map((q, i) => {
    const a = p[(i - 1 + n) % n], c = p[(i + 1) % n];
    const tx = c[0] - a[0], ty = c[1] - a[1], l = Math.hypot(tx, ty) || 1;
    // Наружная нормаль у обхода по часовой стрелке (y вниз): (ty, −tx) / l.
    return [q[0] + (0.5 * s * ty) / l, q[1] - (0.5 * s * tx) / l];
  });
}

/** Окружность по точкам (Каса, наименьшие квадраты). → { c: [x, y], r, rms } или null */
export function fitCircle(pts) {
  const n = pts.length;
  if (n < 3) return null;
  let mx = 0, my = 0;
  for (const [x, y] of pts) { mx += x; my += y; }
  mx /= n; my /= n;
  let suu = 0, svv = 0, suv = 0, suuu = 0, svvv = 0, suvv = 0, svuu = 0;
  for (const [x, y] of pts) {
    const u = x - mx, v = y - my;
    suu += u * u; svv += v * v; suv += u * v; suuu += u * u * u; svvv += v * v * v; suvv += u * v * v; svuu += v * u * u;
  }
  const det = suu * svv - suv * suv;
  if (Math.abs(det) < 1e-9) return null;
  const A = (suuu + suvv) / 2, B = (svvv + svuu) / 2;
  const uc = (A * svv - B * suv) / det, vc = (B * suu - A * suv) / det;
  const c = [uc + mx, vc + my], r = Math.sqrt(uc * uc + vc * vc + (suu + svv) / n);
  let e = 0;
  for (const [x, y] of pts) e += (Math.hypot(x - c[0], y - c[1]) - r) ** 2;
  return { c, r, rms: Math.sqrt(e / n) };
}

/** Дуглас — Пекер для замкнутого контура. → номера вершин (по возрастанию). */
export function simplifyClosed(p, eps) {
  const n = p.length;
  if (n < 4) return p.map((_, i) => i);
  // Опоры — две самые далёкие точки: от первой — самая дальняя, от неё — самая дальняя.
  const far = (i0) => { let best = i0, d = -1; for (let i = 0; i < n; i++) { const q = Math.hypot(p[i][0] - p[i0][0], p[i][1] - p[i0][1]); if (q > d) { d = q; best = i; } } return best; };
  const a = far(0), b = far(a);
  const [i0, i1] = a < b ? [a, b] : [b, a];
  const keep = new Set([i0, i1]);
  const seg = (s, e) => { // s → e по кругу
    const len = (e - s + n) % n;
    if (len < 2) return;
    const A = p[s], B = p[e], dx = B[0] - A[0], dy = B[1] - A[1], L = Math.hypot(dx, dy) || 1;
    let best = -1, d = -1;
    for (let k = 1; k < len; k++) {
      const i = (s + k) % n, q = Math.abs((p[i][0] - A[0]) * dy - (p[i][1] - A[1]) * dx) / L;
      if (q > d) { d = q; best = i; }
    }
    if (d > eps) { keep.add(best); seg(s, best); seg(best, e); }
  };
  seg(i0, i1); seg(i1, i0);
  return [...keep].sort((x, y) => x - y);
}

/** Точки контура от вершины i до j по кругу (включительно). */
const span = (p, i, j) => { const out = [], n = p.length; for (let k = i; ; k = (k + 1) % n) { out.push(p[k]); if (k === j) break; } return out; };

/**
 * Контур → участки: окружность целиком, либо цепочка прямых и дуг между вершинами упрощения. Дуга — три и больше
 * соседних отрезка упрощения, точки между которыми ложатся на одну окружность (погрешность ≤ max(0,6 px, 2 % R)).
 */
export function fitContour(p, { eps = 1.5 } = {}) {
  const whole = fitCircle(p);
  if (whole && p.length >= 16 && whole.r > 3 && whole.rms < Math.max(0.5, 0.03 * whole.r)) return { circle: whole };
  let idx = simplifyClosed(p, eps);
  if (idx.length < 3) return { circle: whole };
  // Начало — в самом остром углу, чтобы дуга не разрезалась началом обхода.
  const turn = (k) => {
    const a = p[idx[(k - 1 + idx.length) % idx.length]], b = p[idx[k]], c = p[idx[(k + 1) % idx.length]];
    const u = [b[0] - a[0], b[1] - a[1]], v = [c[0] - b[0], c[1] - b[1]];
    return Math.abs(Math.atan2(u[0] * v[1] - u[1] * v[0], u[0] * v[0] + u[1] * v[1]));
  };
  let s0 = 0;
  for (let k = 1; k < idx.length; k++) if (turn(k) > turn(s0)) s0 = k;
  idx = [...idx.slice(s0), ...idx.slice(0, s0)];
  const m = idx.length, parts = [];
  for (let k = 0; k < m;) {
    let best = null;
    for (let j = k + 3; j <= m; j++) {
      const pts = span(p, idx[k], idx[j % m]);
      const f = fitCircle(pts);
      // Допуск — в пикселях: относительный (2 % R) у большого радиуса пропускал прямые стороны как пологие дуги.
      if (!f || f.rms > Math.min(Math.max(0.5, 0.01 * f.r), 0.5 * eps + 0.3)) break;
      // Повороты отрезков — в одну сторону, дуга не больше 330°.
      const sweep = sweepOf(pts, f.c);
      if (Math.abs(sweep) > (330 * Math.PI) / 180) break;
      best = { j, f, pts };
    }
    if (best && Math.abs(sweepOf(best.pts, best.f.c)) > (25 * Math.PI) / 180) {
      parts.push({ kind: 'arc', from: idx[k], to: idx[best.j % m], c: best.f.c, r: best.f.r, mid: best.pts[best.pts.length >> 1] });
      k = best.j;
    } else { parts.push({ kind: 'line', from: idx[k], to: idx[(k + 1) % m] }); k++; }
  }
  // Соседние дуги одной окружности (обход мог начаться посреди дуги) — одна дуга.
  // Прямая, все точки которой лежат на окружности соседней дуги, — тоже часть дуги (кусок до начала обхода).
  const onArc = (line, arc) => span(p, line.from, line.to).every((q) => Math.abs(Math.hypot(q[0] - arc.c[0], q[1] - arc.c[1]) - arc.r) < 0.5 * eps + 0.5);
  const same = (a, b) => (a.kind === 'arc' && b.kind === 'arc' && Math.hypot(a.c[0] - b.c[0], a.c[1] - b.c[1]) < 0.06 * a.r && Math.abs(a.r - b.r) < 0.06 * a.r)
    || (a.kind === 'line' && b.kind === 'arc' && onArc(a, b)) || (a.kind === 'arc' && b.kind === 'line' && onArc(b, a));
  for (let k = 0; parts.length > 2 && k < parts.length; k++) {
    const j = (k + 1) % parts.length;
    if (!same(parts[k], parts[j])) continue;
    const pts = span(p, parts[k].from, parts[j].to), f = fitCircle(pts);
    if (!f || Math.abs(sweepOf(pts, f.c)) > (330 * Math.PI) / 180) continue;
    parts[k] = { kind: 'arc', from: parts[k].from, to: parts[j].to, c: f.c, r: f.r, mid: pts[pts.length >> 1] };
    parts.splice(j, 1);
    if (j === 0) parts.unshift(parts.pop()); // склеили последнюю с первой — она снова первая
    k--;
  }
  return { parts };
}

/** Угол, на который точки поворачиваются вокруг центра (со знаком). */
function sweepOf(pts, c) {
  let s = 0;
  for (let i = 1; i < pts.length; i++) {
    let d = Math.atan2(pts[i][1] - c[1], pts[i][0] - c[0]) - Math.atan2(pts[i - 1][1] - c[1], pts[i - 1][0] - c[0]);
    if (d > Math.PI) d -= TAU; if (d < -Math.PI) d += TAU;
    s += d;
  }
  return s;
}

/**
 * Участки контура → элементы эскиза в мм. toUV(x, y) — из пикселей в (u, v). Цепочка — общие вершины: концы дуг
 * ставятся на окружность, и прямые сходятся с дугами точно (иначе профиль не замкнулся бы). Короткая прямая между двумя
 * прямыми — срезанный сглаживанием угол: вершина — в пересечении соседей. Почти горизонтальные и вертикальные прямые
 * (до snapDeg) выравниваются — у оборудования такие стороны почти всегда прямые углы.
 */
export function toEntities(p, fit, toUV, { snapDeg = 3, corner = 0 } = {}) {
  if (fit.circle) {
    const [uc, vc] = toUV(...fit.circle.c), e = toUV(fit.circle.c[0] + fit.circle.r, fit.circle.c[1]);
    return [{ kind: 'circle', uc: r3(uc), vc: r3(vc), r: r3(Math.hypot(e[0] - uc, e[1] - vc)) }];
  }
  // Части: { kind, C, R, M } — от вершины k к вершине k + 1 (по кругу).
  const parts = fit.parts.map((x) => {
    if (x.kind !== 'arc') return { kind: 'line' };
    const C = toUV(...x.c), E = toUV(x.c[0] + x.r, x.c[1]);
    return { kind: 'arc', C, R: Math.hypot(E[0] - C[0], E[1] - C[1]), M: toUV(...x.mid) };
  });
  const V = fit.parts.map((x) => toUV(...p[x.from]));
  const n = () => parts.length;
  const nx = (k) => (k + 1) % n(), pv = (k) => (k - 1 + n()) % n();
  // Концы дуг — на окружность.
  parts.forEach((a, k) => {
    if (a.kind !== 'arc') return;
    for (const i of [k, nx(k)]) { const q = V[i], d = Math.hypot(q[0] - a.C[0], q[1] - a.C[1]) || 1; V[i] = [a.C[0] + ((q[0] - a.C[0]) * a.R) / d, a.C[1] + ((q[1] - a.C[1]) * a.R) / d]; }
  });
  const len = (k) => Math.hypot(V[nx(k)][0] - V[k][0], V[nx(k)][1] - V[k][1]);
  // Срезанные углы: короткая прямая между двумя прямыми, которые не параллельны.
  for (let k = 0; corner > 0 && n() > 3 && k < n(); k++) {
    if (parts[k].kind !== 'line' || parts[pv(k)].kind !== 'line' || parts[nx(k)].kind !== 'line' || len(k) >= corner) continue;
    const A = V[pv(k)], B = V[k], C = V[nx(k)], D = V[nx(nx(k))];
    const d1 = [B[0] - A[0], B[1] - A[1]], d2 = [D[0] - C[0], D[1] - C[1]], den = d1[0] * d2[1] - d1[1] * d2[0];
    if (Math.abs(den) < 0.2 * Math.hypot(...d1) * Math.hypot(...d2)) continue; // почти параллельны — это ступенька
    const t = ((C[0] - A[0]) * d2[1] - (C[1] - A[1]) * d2[0]) / den;
    const X = [A[0] + d1[0] * t, A[1] + d1[1] * t];
    if (Math.hypot(X[0] - B[0], X[1] - B[1]) > 2 * corner) continue;
    // Часть k (V[k] → V[k+1]) уходит, вершина — в X. У последней части её конец — V[0].
    if (k === n() - 1) { V[0] = X; V.pop(); parts.pop(); } else { V[k] = X; V.splice(k + 1, 1); parts.splice(k, 1); }
    k--;
  }
  // Выравнивание по осям — только прямые, концы которых не на дугах.
  const tol = Math.tan((snapDeg * Math.PI) / 180);
  parts.forEach((s, k) => {
    if (s.kind !== 'line' || parts[pv(k)].kind === 'arc' || parts[nx(k)].kind === 'arc') return;
    const a = V[k], b = V[nx(k)], dx = b[0] - a[0], dy = b[1] - a[1];
    if (Math.abs(dy) <= tol * Math.abs(dx)) { const v = (a[1] + b[1]) / 2; a[1] = v; b[1] = v; }
    else if (Math.abs(dx) <= tol * Math.abs(dy)) { const u = (a[0] + b[0]) / 2; a[0] = u; b[0] = u; }
  });
  const out = [];
  parts.forEach((s, k) => {
    const a = V[k], b = V[nx(k)];
    if (s.kind === 'line') {
      if (Math.hypot(b[0] - a[0], b[1] - a[1]) > 1e-6) out.push({ kind: 'line', u1: r6(a[0]), v1: r6(a[1]), u2: r6(b[0]), v2: r6(b[1]) });
      return;
    }
    const C = s.C, M = s.M;
    const aA = Math.atan2(a[1] - C[1], a[0] - C[0]), aB = Math.atan2(b[1] - C[1], b[0] - C[0]), aM = Math.atan2(M[1] - C[1], M[0] - C[0]);
    // Против часовой от a к b, если середина на этом пути; иначе — от b к a.
    const [a0, sw] = ccw(aA, aM) < ccw(aA, aB) ? [aA, ccw(aA, aB)] : [aB, ccw(aB, aA)];
    out.push({ kind: 'arc', uc: r6(C[0]), vc: r6(C[1]), r: r6(s.R), a0: r6(a0), a1: r6(a0 + sw) });
  });
  return out;
}

/**
 * Фото → эскиз.
 *   size + dimension ('width' | 'height' | 'max') — известный размер детали в мм; или mmPerPx; без них — размеры в
 *     пикселях снимка (scaled: false);
 *   sensitivity −1…1 — сдвиг порога: больше — в деталь попадают и светлые места (тени, блики);
 *   detail 0…1 — подробность контура: больше — мельче изломы;
 *   minHole — доля площади детали, меньше которой отверстие не берётся (шум).
 * preview — для показа поверх фото: контуры в пикселях исходного снимка.
 */
export function photoSketch(image, { size = null, dimension = 'width', mmPerPx = null, sensitivity = 0, detail = 0.5, maxSide = 900, minHole = 0.0004 } = {}) {
  const warnings = [];
  const { w, h, g, k } = toGray(image, maxSide);
  const sm = blur(g, w, h, Math.max(1, Math.round(Math.max(w, h) / 450)));
  const t0 = otsu(sm);
  // Фон — класс, которого больше по краю кадра.
  let light = 0, edge = 0;
  for (let x = 0; x < w; x++) for (const y of [0, h - 1]) { edge++; if (sm[y * w + x] > t0) light++; }
  for (let y = 0; y < h; y++) for (const x of [0, w - 1]) { edge++; if (sm[y * w + x] > t0) light++; }
  const bgLight = light >= edge / 2;
  // Контраст: средние двух классов должны различаться — иначе порог делит шум однородного снимка.
  let sa = 0, na = 0, sb = 0, nb = 0;
  for (const v of sm) { if (v > t0) { sa += v; na++; } else { sb += v; nb++; } }
  if (!na || !nb || sa / na - sb / nb < 25) return { ok: false, error: 'Деталь не найдена: снимок почти однородный, деталь не отличается от фона. Нужен контрастный фон.', warnings };
  const sens = Math.max(-1, Math.min(1, sensitivity));
  let t = t0 + (bgLight ? 1 : -1) * sens * 40;
  let m = new Uint8Array(w * h);
  for (let i = 0; i < m.length; i++) m[i] = bgLight ? (sm[i] <= t ? 1 : 0) : (sm[i] > t ? 1 : 0);
  let lightFix = false;
  if (bgLight) {
    // Неравномерный свет и тени: свет фона — сильное размытие снимка по пикселям фона (деталь не в счёт), порог — по
    // отношению «пиксель / фон». Тень темнее фона на 20–30 %, деталь — в разы: тень уходит в фон.
    const R = Math.max(4, Math.round(Math.max(w, h) / 10));
    const wgt = new Float32Array(w * h), val = new Float32Array(w * h);
    for (let i = 0; i < wgt.length; i++) { wgt[i] = m[i] ? 0 : 1; val[i] = m[i] ? 0 : sm[i]; }
    const bw = blur(wgt, w, h, R), bv = blur(val, w, h, R);
    const ratio = new Float32Array(w * h);
    for (let i = 0; i < ratio.length; i++) ratio[i] = Math.min(255, (200 * sm[i]) / Math.max(1, bv[i] / Math.max(1e-3, bw[i])));
    const tr = otsu(ratio) + sens * 40;
    const m2 = new Uint8Array(w * h);
    let a1 = 0, a2 = 0;
    for (let i = 0; i < m2.length; i++) { m2[i] = ratio[i] <= tr ? 1 : 0; a1 += m[i]; a2 += m2[i]; }
    // Деталь не должна исчезнуть: если по отношению осталось меньше трети — свет ровный, порог прежний.
    if (a2 > a1 / 3) { m = m2; t = tr; lightFix = true; }
  }
  const close = Math.max(1, Math.round(Math.max(w, h) / 400));
  m = morph(morph(m, w, h, close, true), w, h, close, false);
  const fg = regionsOf(m, w, h, 1);
  if (!fg.regions.length) return { ok: false, error: 'Деталь не найдена: на фото нет области, отличной от фона. Нужен контрастный однородный фон.', warnings };
  const obj = fg.regions.reduce((a, b) => (b.area > a.area ? b : a));
  if (obj.area < 0.002 * w * h) return { ok: false, error: 'Деталь слишком мала в кадре — снимите крупнее.', warnings };
  if (obj.border) warnings.push('Деталь касается края кадра — часть могла не войти в снимок; размеры по этой стороне неточны.');
  const fill = obj.area / (w * h);
  if (fill > 0.9) warnings.push('Деталь занимает почти весь кадр — проверьте, что фон отделился (чувствительность).');
  // Только деталь: остальное — фон; области фона внутри неё — отверстия.
  const only = new Uint8Array(w * h);
  for (let i = 0; i < only.length; i++) only[i] = fg.labels[i] === obj.id ? 1 : 0;
  const bg = regionsOf(only, w, h, 0);
  const holes = bg.regions.filter((r) => !r.border && r.area >= Math.max(12, minHole * obj.area));
  const eps = Math.max(0.8, (1.6 - 1.2 * Math.max(0, Math.min(1, detail))) * Math.max(1, Math.max(w, h) / 600));
  const outer = refineContour(traceRegion(fg.labels, w, h, obj.id, obj.start));
  const inner = holes.map((r) => refineContour(traceRegion(bg.labels, w, h, r.id, r.start)));
  // Габарит детали в пикселях исходного снимка — по уточнённому контуру.
  const xs = outer.map((q) => q[0]), ys = outer.map((q) => q[1]);
  const bx0 = Math.min(...xs), bx1 = Math.max(...xs), by0 = Math.min(...ys), by1 = Math.max(...ys);
  const pxW = (bx1 - bx0) * k, pxH = (by1 - by0) * k;
  let s = Number(mmPerPx) > 0 ? Number(mmPerPx) : null;
  if (!s && Number(size) > 0) {
    const px = dimension === 'height' ? pxH : dimension === 'max' ? Math.max(pxW, pxH) : pxW;
    s = Number(size) / px;
  }
  const scaled = !!s;
  if (!s) { s = 1; warnings.push('Масштаб не задан — размеры в пикселях снимка. Укажите известный размер детали.'); }
  const cx = (bx0 + bx1) / 2;
  const toUV = (x, y) => [(x - cx) * k * s, (by1 - y) * k * s];
  const outFit = fitContour(outer, { eps });
  // Срезанный угол — короче пяти допусков упрощения (в мм): сглаживание скругляет угол на 2–3 пикселя.
  const corner = 5 * eps * k * s;
  const entities = toEntities(outer, outFit, toUV, { corner });
  const outerEntities = entities.slice();
  const holeInfo = [];
  inner.forEach((p, i) => {
    const f = fitContour(p, { eps });
    const es = toEntities(p, f, toUV, { corner });
    entities.push(...es);
    const r = holes[i];
    holeInfo.push(f.circle ? { kind: 'circle', d: r3(2 * f.circle.r * k * s), at: toUV(...f.circle.c).map(r3) } : { kind: 'outline', w: r3((r.x1 - r.x0 + 1) * k * s), h: r3((r.y1 - r.y0 + 1) * k * s), entities: es.length });
  });
  const nOuter = outerEntities.length;
  const outline = outFit.circle ? { kind: 'circle', d: r3(2 * outFit.circle.r * k * s) }
    : { kind: 'outline', lines: entities.slice(0, nOuter).filter((x) => x.kind === 'line').length, arcs: entities.slice(0, nOuter).filter((x) => x.kind === 'arc').length };
  return {
    ok: true, entities, width: r3(pxW * s), height: r3(pxH * s), mmPerPx: r3(s * 1e6) / 1e6, scaled, outline, holes: holeInfo,
    preview: { width: image.width, height: image.height, outer: outer.map(([x, y]) => [x * k, y * k]), holes: inner.map((p) => p.map(([x, y]) => [x * k, y * k])) },
    stats: { threshold: Math.round(t), background: bgLight ? 'light' : 'dark', lightFix, fill: r3(fill), work: [w, h], touchesBorder: obj.border },
    warnings,
  };
}

/** Короткая сводка для человека и агента: «Деталь 300 × 200 мм: 4 прямые, 2 дуги; отверстия: Ø20, Ø20». */
export function describePhotoSketch(r) {
  if (!r?.ok) return r?.error ?? 'Не распознано.';
  const u = r.scaled ? 'мм' : 'px';
  const f = (x) => String(Math.round(x * 10) / 10).replace('.', ',');
  const shape = r.outline.kind === 'circle' ? `круг Ø${f(r.outline.d)}` : `${r.outline.lines} прям., ${r.outline.arcs} дуг`;
  const holes = r.holes.length ? `; отверстия: ${r.holes.map((x) => (x.kind === 'circle' ? `Ø${f(x.d)}` : `${f(x.w)}×${f(x.h)}`)).join(', ')}` : '';
  return `Деталь ${f(r.width)} × ${f(r.height)} ${u}: ${shape}${holes}`;
}
