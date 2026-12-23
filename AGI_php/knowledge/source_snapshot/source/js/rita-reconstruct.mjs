/**
 * Реконструкция 3D по снимкам (Rita/docs/30-IMAGINATION.md, раздел 11; D-234m, поле расстояний — D-235m) — свой алгоритм Риты.
 *
 * Вторая версия (D-235m) — без «кирпичей»: вместо «клетка внутри/снаружи» — поле знаковых расстояний. Каждый силуэт —
 * двумерная карта расстояний до контура; расстояние точки объёма до конуса видимости снимка — расстояние её проекции до
 * контура (камера ортографическая); поле оболочки — наибольшее из них (пересечение конусов); для шумных наборов —
 * голосование (как голосование лучей в AliceVision), устойчивость к снимкам другой позы — отбраковкой. Поверхность проходит
 * точно по нулю поля, сетка сглаживается по Таубину (как в MeshLab: без усадки), цвет вершины смешивает все снимки по
 * тому, насколько прямо каждый смотрит на неё. Углы — грубо (15°) и точно (2°); снимки, которые не согласуются с телом
 * (другая поза), отбраковываются.
 *
 * Первая версия (вырезание клетками) — ниже, её функции остаются для проверок и узнавания:
 *
 *   1. каждый снимок — плоская проекция тела: контур (64 точки в долях рамки), рамка (ширина к высоте), угол съёмки θ
 *      вокруг вертикали (сбоку — 0°, спереди — 90°); у снимков из базы угол неизвестен;
 *   2. объём — сетка n³ клеток в кубе (x — длина, y — высота, z — ширина); клетка остаётся, только если луч из неё к
 *      каждому снимку попадает внутрь его контура (вырезание лучами, пересечение конусов видимости);
 *   3. угол неизвестного снимка — тот, при котором силуэт текущего объёма ближе всего к его контуру (перебор по кругу
 *      шагом 15°); объём и углы уточняются по очереди несколько раз;
 *   4. поверхность — облако точек на границе объёма с нормалями и полигональная сетка (surface nets: вершина в каждой
 *      клетке, где меняется «внутри/снаружи», четырёхугольник на каждое такое ребро);
 *   5. цвет вершины — из текстуры снимка, который смотрит на неё прямее всего.
 *
 * Камера — ортографическая, по горизонтали: ось снимка u = x·cosθ + z·sinθ, v = y. Масштаб: у всех горизонтальных снимков
 * общая высота тела — она единица; ширина проекции снимка — его рамка (ширина к высоте); объём — куб со стороной S по
 * горизонтали (S — самая широкая рамка) и 1 по высоте. Центр проекции снимка уточняется по текущему объёму.
 * Чистые функции — без WebGL.
 */
import { resample, shapeDistance } from './rita-shape.mjs';
import { trace } from './rita-see.mjs';
import { inside } from './rita-imagine-hull.mjs';

const DEG = Math.PI / 180;
const at = (n, i, S = 1) => ((i + 0.5) / n - 0.5) * S;   // центр клетки по горизонтали: −S/2…S/2
const idx = (n, x, y, z) => (y * n + z) * n + x;

/** Проекция точки (x, y, z) объёма (x, z: −0,5…0,5; y: 0…1) на снимок под углом θ. */
export const projectU = (x, z, th) => x * Math.cos(th) + z * Math.sin(th);

/** Пределы проекции объёма по u под углом θ и по высоте v. → [u0, u1, v0, v1] или null, если объём пуст. */
export function extent(vox, n, th, S = 1) {
  let u0 = Infinity, u1 = -Infinity, v0 = Infinity, v1 = -Infinity;
  const h = 0.5 / n, hu = (0.5 * S) / n;
  for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) {
    if (!vox[idx(n, x, y, z)]) continue;
    const u = projectU(at(n, x, S), at(n, z, S), th), v = (y + 0.5) / n;
    u0 = Math.min(u0, u - hu); u1 = Math.max(u1, u + hu); v0 = Math.min(v0, v - h); v1 = Math.max(v1, v + h);
  }
  return u0 === Infinity ? null : [u0, u1, v0, v1];
}

/** Силуэт объёма под углом θ → форма (64 точки в долях рамки) и рамка (ширина к высоте). */
export function silhouetteOf(vox, n, th, px = 64, S = 1) {
  const e = extent(vox, n, th, S);
  if (!e) return null;
  const [u0, u1, v0, v1] = e, w = px, h = px, mask = new Uint8Array(w * h);
  const su = (u1 - u0) / w, sv = (v1 - v0) / h, r = 0.5 / n, ru = (0.5 * S) / n;
  for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) {
    if (!vox[idx(n, x, y, z)]) continue;
    const u = projectU(at(n, x, S), at(n, z, S), th), v = (y + 0.5) / n;
    const a = Math.max(0, Math.floor((u - ru * 1.42 - u0) / su)), b = Math.min(w - 1, Math.floor((u + ru * 1.42 - u0) / su));
    const c = Math.max(0, Math.floor((v1 - v - r) / sv)), d = Math.min(h - 1, Math.floor((v1 - v + r) / sv));
    for (let j = c; j <= d; j++) for (let i = a; i <= b; i++) mask[j * w + i] = 1;
  }
  let start = -1;
  for (let j = 0; j < w * h; j++) if (mask[j]) { start = j; break; }
  if (start < 0) return null;
  const shape = resample(trace(mask, w, h, start).map(([x, y]) => [x / (w - 1), 1 - y / (h - 1)]));
  return shape && { shape, aspect: (u1 - u0) / (v1 - v0) };
}

/**
 * Вырезание лучами: клетка остаётся, если её проекция попадает в контур каждого снимка. Контур снимка — по высоте 0…1,
 * по ширине — его рамка (aspect) вокруг центра проекции объёма-основы под этим углом (без основы — вокруг нуля).
 */
export function carve(views, n, base = null, S = 1) {
  const frames = views.map((v) => {
    const e = base ? extent(base, n, v.yaw * DEG, S) : null, c = e ? (e[0] + e[1]) / 2 : 0;
    return { v, u0: c - v.aspect / 2, w: v.aspect };
  });
  const vox = new Uint8Array(n * n * n);
  for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) {
    let ok = true;
    for (const { v, u0, w } of frames) {
      const th = v.yaw * DEG, u = (projectU(at(n, x, S), at(n, z, S), th) - u0) / w, vv = (y + 0.5) / n;
      if (!inside(v.shape, u, vv)) { ok = false; break; }
    }
    if (ok) vox[idx(n, x, y, z)] = 1;
  }
  return vox;
}

/**
 * Угол снимка по объёму: перебор по кругу (шаг step°), расстояние форм плюс разница рамок. Силуэт под θ и θ+180° —
 * зеркальный, поэтому достаточно полукруга; зеркало решает форма.
 */
export function estimateYaw(vox, n, view, step = 15, S = 1) {
  let best = { yaw: 0, d: Infinity };
  for (let deg = 0; deg < 360; deg += step) {
    const s = silhouetteOf(vox, n, deg * DEG, 64, S);
    if (!s) continue;
    const d = shapeDistance(s.shape, view.shape).d + 0.1 * Math.abs(Math.log(Math.max(0.05, s.aspect) / Math.max(0.05, view.aspect)));
    if (d < best.d) best = { yaw: deg, d };
  }
  return best;
}

/**
 * Реконструкция: views — [{ shape, aspect, yaw? }] (yaw в градусах, если известен). Сначала — объём по снимкам с
 * известным углом (без них первый снимок считается снятым сбоку), потом по очереди: углы остальных → вырезание всеми.
 * → { vox, n, yaws, S — ширина куба объёма по горизонтали при высоте 1 }
 */
export function reconstruct(views, { n = 32, rounds = 3 } = {}) {
  const known = views.map((v, i) => (v.yaw != null ? i : -1)).filter((i) => i >= 0);
  const yaws = views.map((v) => v.yaw ?? null);
  if (!known.length) { yaws[0] = 0; known.push(0); }
  // Пропорции тела: высота — 1; длина — по рамке снимка сбоку, ширина — по снимку спереди (иначе — как длина).
  const S = Math.max(...views.map((v) => v.aspect)) * 1.08;
  const kv = () => known.map((i) => ({ ...views[i], yaw: yaws[i] }));
  let base = carve(kv(), n, null, S);
  base = carve(kv(), n, base, S);                       // центры проекций — по первому объёму
  let vox = base;
  for (let r = 0; r < rounds; r++) {
    for (let i = 0; i < views.length; i++) if (!known.includes(i)) yaws[i] = estimateYaw(vox, n, views[i], 15, S).yaw;
    vox = carve(views.map((v, i) => ({ ...v, yaw: yaws[i] })), n, vox, S);
    if (!vox.some((q) => q)) vox = base;                // снимки противоречат друг другу — остаётся объём известных сторон
  }
  return { vox, n, yaws, S };
}

/** Облако точек: клетки на границе объёма и нормали (наружу, по разнице соседей). → [{ p: [x, y, z], nrm: [x, y, z] }] */
export function surfacePoints(vox, n, S = 1) {
  const g = (x, y, z) => (x < 0 || y < 0 || z < 0 || x >= n || y >= n || z >= n ? 0 : vox[idx(n, x, y, z)]);
  const out = [];
  for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) {
    if (!g(x, y, z) || (g(x - 1, y, z) && g(x + 1, y, z) && g(x, y - 1, z) && g(x, y + 1, z) && g(x, y, z - 1) && g(x, y, z + 1))) continue;
    const nx = g(x - 1, y, z) - g(x + 1, y, z), ny = g(x, y - 1, z) - g(x, y + 1, z), nz = g(x, y, z - 1) - g(x, y, z + 1), l = Math.hypot(nx, ny, nz) || 1;
    out.push({ p: [at(n, x, S), (y + 0.5) / n, at(n, z, S)], nrm: [nx / l, ny / l, nz / l] });
  }
  return out;
}

/**
 * Полигональная сетка (surface nets): поле сглаживается, вершина — в каждой клетке 2×2×2 с переменой знака (среднее
 * точек перехода на её рёбрах), грань — на каждое ребро решётки с переменой знака. → { pos: Float32Array, nrm, tri: Uint32Array }
 */
export function surfaceMesh(vox, n, S = 1) {
  // Сглаживание 3×3×3: ступени клеток становятся склонами.
  const f = new Float32Array((n + 2) ** 3), N = n + 2, F = (x, y, z) => (y * N + z) * N + x;
  for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) {
    let s = 0, c = 0;
    for (let dy = -1; dy <= 1; dy++) for (let dz = -1; dz <= 1; dz++) for (let dx = -1; dx <= 1; dx++) {
      const X = x + dx, Y = y + dy, Z = z + dz;
      s += X < 0 || Y < 0 || Z < 0 || X >= n || Y >= n || Z >= n ? 0 : vox[idx(n, X, Y, Z)]; c++;
    }
    f[F(x + 1, y + 1, z + 1)] = s / c - 0.5;
  }
  const vid = new Int32Array(N ** 3).fill(-1), pos = [];
  const corner = [[0, 0, 0], [1, 0, 0], [0, 1, 0], [1, 1, 0], [0, 0, 1], [1, 0, 1], [0, 1, 1], [1, 1, 1]];
  const edges = [[0, 1], [2, 3], [4, 5], [6, 7], [0, 2], [1, 3], [4, 6], [5, 7], [0, 4], [1, 5], [2, 6], [3, 7]];
  for (let y = 0; y < N - 1; y++) for (let z = 0; z < N - 1; z++) for (let x = 0; x < N - 1; x++) {
    const v = corner.map(([a, b, c]) => f[F(x + a, y + b, z + c)]);
    if (v.every((q) => q > 0) || v.every((q) => q <= 0)) continue;
    let sx = 0, sy = 0, sz = 0, k = 0;
    for (const [a, b] of edges) {
      if ((v[a] > 0) === (v[b] > 0)) continue;
      const t = v[a] / (v[a] - v[b]);
      sx += corner[a][0] + (corner[b][0] - corner[a][0]) * t; sy += corner[a][1] + (corner[b][1] - corner[a][1]) * t; sz += corner[a][2] + (corner[b][2] - corner[a][2]) * t; k++;
    }
    vid[F(x, y, z)] = pos.length / 3;
    // Клетка сетки поля (x, y, z) ↔ центр клетки объёма x − 1: координата объёма = (x − 1 + 0,5 + смещение) / n.
    pos.push(((x - 0.5 + sx / k) / n - 0.5) * S, (y - 0.5 + sy / k) / n, ((z - 0.5 + sz / k) / n - 0.5) * S);
  }
  const tri = [];
  const quad = (a, b, c, d, flip) => { if ([a, b, c, d].some((q) => q < 0)) return; if (flip) tri.push(a, c, b, a, d, c); else tri.push(a, b, c, a, c, d); };
  for (let y = 1; y < N - 1; y++) for (let z = 1; z < N - 1; z++) for (let x = 1; x < N - 1; x++) {
    const here = f[F(x, y, z)] > 0;
    if (x < N - 1 && here !== (f[F(x + 1, y, z)] > 0)) quad(vid[F(x, y - 1, z - 1)], vid[F(x, y, z - 1)], vid[F(x, y, z)], vid[F(x, y - 1, z)], !here);
    if (y < N - 1 && here !== (f[F(x, y + 1, z)] > 0)) quad(vid[F(x - 1, y, z - 1)], vid[F(x - 1, y, z)], vid[F(x, y, z)], vid[F(x, y, z - 1)], !here);
    if (z < N - 1 && here !== (f[F(x, y, z + 1)] > 0)) quad(vid[F(x - 1, y - 1, z)], vid[F(x, y - 1, z)], vid[F(x, y, z)], vid[F(x - 1, y, z)], !here);
  }
  // Нормали вершин — по сумме нормалей граней.
  const nrm = new Float32Array(pos.length);
  for (let i = 0; i < tri.length; i += 3) {
    const [a, b, c] = [tri[i] * 3, tri[i + 1] * 3, tri[i + 2] * 3];
    const ux = pos[b] - pos[a], uy = pos[b + 1] - pos[a + 1], uz = pos[b + 2] - pos[a + 2], vx = pos[c] - pos[a], vy = pos[c + 1] - pos[a + 1], vz = pos[c + 2] - pos[a + 2];
    const nx = uy * vz - uz * vy, ny = uz * vx - ux * vz, nz = ux * vy - uy * vx;
    for (const q of [a, b, c]) { nrm[q] += nx; nrm[q + 1] += ny; nrm[q + 2] += nz; }
  }
  for (let i = 0; i < nrm.length; i += 3) { const l = Math.hypot(nrm[i], nrm[i + 1], nrm[i + 2]) || 1; nrm[i] /= l; nrm[i + 1] /= l; nrm[i + 2] /= l; }
  return { pos: new Float32Array(pos), nrm, tri: new Uint32Array(tri) };
}

/**
 * Цвет вершин: снимок, который смотрит на вершину прямее всего (|нормаль · направление взгляда|), его текстура в точке
 * проекции. views — [{ yaw, texture: { w, h, px } }], extents — пределы проекции объёма под углом снимка.
 */
export function vertexColors(mesh, views, vox, n, S = 1, fallback = [0.75, 0.85, 1]) {
  const col = new Float32Array(mesh.pos.length);
  const ex = views.map((v) => extent(vox, n, v.yaw * DEG, S));
  for (let i = 0; i < mesh.pos.length; i += 3) {
    let best = -1, bd = -1;
    views.forEach((v, k) => {
      if (!v.texture || !ex[k]) return;
      const th = v.yaw * DEG, d = Math.abs(-Math.sin(th) * mesh.nrm[i] + Math.cos(th) * mesh.nrm[i + 2]);
      if (d > bd) { bd = d; best = k; }
    });
    let c = fallback;
    if (best >= 0) {
      const v = views[best], e = ex[best], th = v.yaw * DEG;
      const u = (projectU(mesh.pos[i], mesh.pos[i + 2], th) - e[0]) / (e[1] - e[0]), vv = (mesh.pos[i + 1] - e[2]) / (e[3] - e[2]);
      const t = v.texture, x = Math.min(t.w - 1, Math.max(0, Math.floor(u * t.w))), y = Math.min(t.h - 1, Math.max(0, Math.floor((1 - vv) * t.h))), j = (y * t.w + x) * 4;
      if (t.px[j + 3] > 0) c = [t.px[j] / 255, t.px[j + 1] / 255, t.px[j + 2] / 255];
    }
    col[i] = c[0]; col[i + 1] = c[1]; col[i + 2] = c[2];
  }
  return col;
}

/* ─────────── Вторая версия: поле расстояний (D-235m) ─────────── */

/** Расстояние от точки до отрезка. */
function segDist(px, py, ax, ay, bx, by) {
  const dx = bx - ax, dy = by - ay, l = dx * dx + dy * dy;
  const t = l ? Math.max(0, Math.min(1, ((px - ax) * dx + (py - ay) * dy) / l)) : 0;
  return Math.hypot(px - ax - t * dx, py - ay - t * dy);
}

/**
 * Поле силуэта: знаковое расстояние до контура (внутри — минус) на сетке G × G в настоящих единицах снимка: по ширине —
 * рамка (aspect), по высоте — 1, с запасом m по краям. → { G, x0, y0, sx, sy, d: Float32Array }
 */
export function silhouetteField(shape, aspect, G = 96) {
  const m = 0.12 * Math.max(1, aspect), x0 = -m, y0 = -m, sx = (aspect + 2 * m) / (G - 1), sy = (1 + 2 * m) / (G - 1);
  const P = shape.map(([u, v]) => [u * aspect, v]);
  const d = new Float32Array(G * G);
  for (let j = 0; j < G; j++) for (let i = 0; i < G; i++) {
    const x = x0 + i * sx, y = y0 + j * sy;
    let best = Infinity;
    for (let k = 0; k < P.length; k++) { const a = P[k], b = P[(k + 1) % P.length]; const q = segDist(x, y, a[0], a[1], b[0], b[1]); if (q < best) best = q; }
    d[j * G + i] = inside(shape, x / aspect, y) ? -best : best;
  }
  return { G, x0, y0, sx, sy, d, aspect };
}

/** Значение поля силуэта в точке (x, y) снимка: внутри сетки — билинейно, вне — значение края плюс расстояние до сетки. */
export function sampleField(F, x, y) {
  const fx = (x - F.x0) / F.sx, fy = (y - F.y0) / F.sy, G = F.G;
  const cx = Math.max(0, Math.min(G - 1.0001, fx)), cy = Math.max(0, Math.min(G - 1.0001, fy));
  const i = Math.floor(cx), j = Math.floor(cy), tx = cx - i, ty = cy - j;
  const a = F.d[j * G + i], b = F.d[j * G + i + 1], c = F.d[(j + 1) * G + i], e = F.d[(j + 1) * G + i + 1];
  const v = (a * (1 - tx) + b * tx) * (1 - ty) + (c * (1 - tx) + e * tx) * ty;
  const ox = (fx - cx) * F.sx, oy = (fy - cy) * F.sy;
  return ox || oy ? Math.max(v, 0) + Math.hypot(ox, oy) : v;
}

/**
 * Поле оболочки на сетке n³ (точки — центры клеток): для каждого снимка — расстояние проекции точки до его контура;
 * поле — наибольшее (пересечение), при tolerance = k — (k+1)-е по величине: k несогласных снимков не вырезают тело.
 * views — [{ F, yaw, center }] (center — середина проекции тела под углом снимка). → Float32Array (снаружи — плюс)
 */
export function hullField(views, n, S, tolerance = 0) {
  const f = new Float32Array(n * n * n), ds = new Float32Array(views.length);
  const cs = views.map((v) => Math.cos(v.yaw * DEG)), sn = views.map((v) => Math.sin(v.yaw * DEG));
  const k = Math.min(tolerance, Math.max(0, views.length - 2));
  for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) {
    const X = at(n, x, S), Y = (y + 0.5) / n, Z = at(n, z, S);
    for (let i = 0; i < views.length; i++) {
      const v = views[i];
      ds[i] = sampleField(v.F, X * cs[i] + Z * sn[i] - (v.center - v.F.aspect / 2), Y);
    }
    if (k === 0) { let m = -Infinity; for (let i = 0; i < ds.length; i++) if (ds[i] > m) m = ds[i]; f[idx(n, x, y, z)] = m; }
    else { const sorted = Array.from(ds).sort((a, b) => b - a); f[idx(n, x, y, z)] = sorted[k]; }
  }
  return f;
}

/** Клетки внутри поля (значение ≤ 0). */
export const occupancy = (field) => { const v = new Uint8Array(field.length); for (let i = 0; i < field.length; i++) v[i] = field[i] <= 0 ? 1 : 0; return v; };

/** Нормали вершин по граням. */
function vertexNormals(pos, tri) {
  const nrm = new Float32Array(pos.length);
  for (let i = 0; i < tri.length; i += 3) {
    const a = tri[i] * 3, b = tri[i + 1] * 3, c = tri[i + 2] * 3;
    const ux = pos[b] - pos[a], uy = pos[b + 1] - pos[a + 1], uz = pos[b + 2] - pos[a + 2], vx = pos[c] - pos[a], vy = pos[c + 1] - pos[a + 1], vz = pos[c + 2] - pos[a + 2];
    const nx = uy * vz - uz * vy, ny = uz * vx - ux * vz, nz = ux * vy - uy * vx;
    for (const q of [a, b, c]) { nrm[q] += nx; nrm[q + 1] += ny; nrm[q + 2] += nz; }
  }
  for (let i = 0; i < nrm.length; i += 3) { const l = Math.hypot(nrm[i], nrm[i + 1], nrm[i + 2]) || 1; nrm[i] /= l; nrm[i + 1] /= l; nrm[i + 2] /= l; }
  return nrm;
}

/**
 * Поверхность по нулю поля (surface nets): вершина в каждой клетке с переменой знака — среднее точек нуля на её рёбрах
 * по линейной интерполяции настоящих расстояний (а не 0/1 клеток), грань — на каждое ребро с переменой знака. Поле
 * обрамлено «снаружи», поверхность замкнута. → { pos, nrm, tri }
 */
export function fieldMesh(field, n, S = 1) {
  const N = n + 2, F = (x, y, z) => (y * N + z) * N + x;
  const g = new Float32Array(N ** 3).fill(1);
  for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) g[F(x + 1, y + 1, z + 1)] = field[idx(n, x, y, z)];
  const vid = new Int32Array(N ** 3).fill(-1), pos = [];
  const corner = [[0, 0, 0], [1, 0, 0], [0, 1, 0], [1, 1, 0], [0, 0, 1], [1, 0, 1], [0, 1, 1], [1, 1, 1]];
  const edges = [[0, 1], [2, 3], [4, 5], [6, 7], [0, 2], [1, 3], [4, 6], [5, 7], [0, 4], [1, 5], [2, 6], [3, 7]];
  const v = new Float32Array(8);
  for (let y = 0; y < N - 1; y++) for (let z = 0; z < N - 1; z++) for (let x = 0; x < N - 1; x++) {
    let pos0 = 0, neg = 0;
    for (let c = 0; c < 8; c++) { v[c] = g[F(x + corner[c][0], y + corner[c][1], z + corner[c][2])]; if (v[c] > 0) pos0++; else neg++; }
    if (!pos0 || !neg) continue;
    let sx = 0, sy = 0, sz = 0, k = 0;
    for (const [a, b] of edges) {
      if ((v[a] > 0) === (v[b] > 0)) continue;
      const t = v[a] / (v[a] - v[b]);
      sx += corner[a][0] + (corner[b][0] - corner[a][0]) * t; sy += corner[a][1] + (corner[b][1] - corner[a][1]) * t; sz += corner[a][2] + (corner[b][2] - corner[a][2]) * t; k++;
    }
    vid[F(x, y, z)] = pos.length / 3;
    pos.push(((x - 0.5 + sx / k) / n - 0.5) * S, (y - 0.5 + sy / k) / n, ((z - 0.5 + sz / k) / n - 0.5) * S);
  }
  const tri = [];
  const quad = (a, b, c, d, flip) => { if (a < 0 || b < 0 || c < 0 || d < 0) return; if (flip) tri.push(a, c, b, a, d, c); else tri.push(a, b, c, a, c, d); };
  for (let y = 1; y < N - 1; y++) for (let z = 1; z < N - 1; z++) for (let x = 1; x < N - 1; x++) {
    const here = g[F(x, y, z)] > 0;
    if (here !== (g[F(x + 1, y, z)] > 0)) quad(vid[F(x, y - 1, z - 1)], vid[F(x, y, z - 1)], vid[F(x, y, z)], vid[F(x, y - 1, z)], !here);
    if (here !== (g[F(x, y + 1, z)] > 0)) quad(vid[F(x - 1, y, z - 1)], vid[F(x - 1, y, z)], vid[F(x, y, z)], vid[F(x, y, z - 1)], !here);
    if (here !== (g[F(x, y, z + 1)] > 0)) quad(vid[F(x - 1, y - 1, z)], vid[F(x, y - 1, z)], vid[F(x, y, z)], vid[F(x - 1, y, z)], !here);
  }
  const P = new Float32Array(pos), T = new Uint32Array(tri);
  return { pos: P, nrm: vertexNormals(P, T), tri: T };
}

/**
 * Сглаживание Таубина (как в MeshLab): шаг λ к среднему соседей и шаг μ < −λ назад — рябь уходит, тело не усыхает.
 * → новая сетка с пересчитанными нормалями
 */
export function taubin(mesh, iterations = 8, lambda = 0.5, mu = -0.53) {
  const n = mesh.pos.length / 3, nb = Array.from({ length: n }, () => new Set());
  for (let i = 0; i < mesh.tri.length; i += 3) {
    const a = mesh.tri[i], b = mesh.tri[i + 1], c = mesh.tri[i + 2];
    nb[a].add(b); nb[a].add(c); nb[b].add(a); nb[b].add(c); nb[c].add(a); nb[c].add(b);
  }
  const lists = nb.map((s) => [...s]);
  let p = Float32Array.from(mesh.pos);
  const step = (f) => {
    const q = new Float32Array(p.length);
    for (let i = 0; i < n; i++) {
      const L = lists[i];
      if (!L.length) { q[i * 3] = p[i * 3]; q[i * 3 + 1] = p[i * 3 + 1]; q[i * 3 + 2] = p[i * 3 + 2]; continue; }
      let mx = 0, my = 0, mz = 0;
      for (const j of L) { mx += p[j * 3]; my += p[j * 3 + 1]; mz += p[j * 3 + 2]; }
      mx /= L.length; my /= L.length; mz /= L.length;
      q[i * 3] = p[i * 3] + f * (mx - p[i * 3]); q[i * 3 + 1] = p[i * 3 + 1] + f * (my - p[i * 3 + 1]); q[i * 3 + 2] = p[i * 3 + 2] + f * (mz - p[i * 3 + 2]);
    }
    p = q;
  };
  for (let k = 0; k < iterations; k++) { step(lambda); step(mu); }
  return { pos: p, nrm: vertexNormals(p, mesh.tri), tri: mesh.tri };
}

/** Середина проекции тела (клетки поля ≤ 0) под углом θ — центр, вокруг которого кладётся рамка снимка. */
function centerAt(field, n, th, S) {
  const e = extent(occupancy(field), n, th, S);
  return e ? (e[0] + e[1]) / 2 : 0;
}

/**
 * Угол снимка: грубо по кругу (15°), потом точно около лучшего (±8° шагом 2°). Расстояние — форма плюс ширина силуэта
 * (рамка при общей высоте) с весом wAspect: форма нормирована по рамке, и без ширины поворот тела почти не виден.
 * → { yaw, d }
 */
export function refineYaw(vox, n, view, S, wAspect = 0.3) {
  const score = (deg) => {
    const s = silhouetteOf(vox, n, deg * DEG, 64, S);
    return s ? shapeDistance(s.shape, view.shape).d + wAspect * Math.abs(Math.log(Math.max(0.05, s.aspect) / Math.max(0.05, view.aspect))) : Infinity;
  };
  let best = { yaw: 0, d: Infinity };
  for (let deg = 0; deg < 360; deg += 15) { const d = score(deg); if (d < best.d) best = { yaw: deg, d }; }
  const c = best.yaw;
  for (let deg = c - 8; deg <= c + 8; deg += 2) { const d = score(deg); if (d < best.d) best = { yaw: ((deg % 360) + 360) % 360, d }; }
  return best;
}

/**
 * Реконструкция по полю расстояний: views — [{ shape, aspect, yaw? }]. Сначала — поле по снимкам с известным углом
 * (без них первый считается снятым сбоку), центры проекций — по нему; потом по кругу: угол каждого остального (грубо
 * и точно) — по телу из всех других снимков → поле всеми. Снимки, которые явно не согласуются с телом (расстояние формы больше двух медиан и 0,06 или больше порога
 * согласия agree), отбраковываются. symmetric — тело зеркально (животные, люди, машины): к каждому снимку под θ
 * добавляется он же под −θ — видов вдвое больше, зеркальная неоднозначность угла снята.
 * Голосование (tolerance = k: k несогласных снимков не вырезают тело) — для шумных наборов; по умолчанию выключено: на
 * чистых силуэтах оно оставляет лишний объём, а устойчивость даёт отбраковка. Итог — на сетке n³.
 * → { field, vox, n, yaws, S, used, dropped, fit, centers, mirror, symmetric }
 */
export function reconstructField(views, { n = 48, coarse = 28, rounds = 3, tolerance = null, symmetric = false, agree = 0.1, wAspect = 0.3 } = {}) {
  const yaws = views.map((v) => v.yaw ?? null);
  const known = yaws.map((y, i) => (y != null ? i : -1)).filter((i) => i >= 0);
  if (!known.length) { yaws[0] = 0; known.push(0); }
  const S = Math.max(...views.map((v) => v.aspect)) * 1.08;
  const F = views.map((v) => silhouetteField(v.shape, v.aspect));
  const centers = views.map(() => 0), mirror = views.map(() => 0);
  const tol = () => tolerance ?? 0;
  // Симметрия (symmetric): тело зеркально относительно продольной плоскости (z → −z) — снимок под θ даёт и снимок под −θ.
  const solve = (ids, nn) => hullField(ids.map((i) => ({ F: F[i], yaw: yaws[i], center: centers[i] }))
    .concat(symmetric ? ids.map((i) => ({ F: F[i], yaw: -yaws[i], center: mirror[i] })) : []), nn, S, tol(ids));
  const recenter = (field, nn, ids) => { for (const i of ids) { centers[i] = centerAt(field, nn, yaws[i] * DEG, S); mirror[i] = centerAt(field, nn, -yaws[i] * DEG, S); } };
  let used = [...known];
  let field = solve(used, coarse);
  recenter(field, coarse, used);
  field = solve(used, coarse);
  const base = field;
  const fit = views.map(() => 0);
  const unknown = views.map((_, i) => i).filter((i) => !known.includes(i));
  // Угол снимка — по телу из всех остальных снимков (оценка с исключением): иначе снимок, уже вырезанный под прежним
  // углом, сам подтверждает свою ошибку. Первый круг — по известным и уже поставленным, дальше — по всем остальным.
  const placed = [...known];
  for (let r = 0; r < rounds && unknown.length; r++) {
    for (const i of unknown) {
      let fi = solve(placed.filter((j) => j !== i), coarse);
      if (!occupancy(fi).some((q) => q)) fi = base;
      const b = refineYaw(occupancy(fi), coarse, views[i], S, wAspect);
      yaws[i] = b.yaw; fit[i] = b.d;
      centers[i] = centerAt(fi, coarse, yaws[i] * DEG, S); mirror[i] = centerAt(fi, coarse, -yaws[i] * DEG, S);
      if (!placed.includes(i)) placed.push(i);
    }
    field = solve(placed, coarse);
    if (!occupancy(field).some((q) => q)) field = base;
    else recenter(field, coarse, placed);
  }
  // Отбраковка: снимок другой позы (или чужого тела) расходится с телом сильнее остальных или больше порога согласия.
  const ds = unknown.map((i) => fit[i]).sort((a, b) => a - b), med = ds.length ? ds[Math.floor(ds.length / 2)] : 0;
  const dropped = unknown.filter((i) => fit[i] > Math.min(agree, Math.max(0.06, 2 * med)));
  used = [...known, ...unknown.filter((i) => !dropped.includes(i))];
  const fine = solve(used, n);
  recenter(fine, n, used);
  const final = solve(used, n);
  return { field: final, vox: occupancy(final), n, yaws, S, used, dropped, fit, centers: [...centers], mirror: [...mirror], symmetric };
}

/**
 * Цвет вершин смешением: каждый снимок даёт цвет своей текстуры в проекции вершины с весом |нормаль · взгляд|³ — чем
 * прямее смотрит снимок, тем больше вклад; швов между снимками нет. Вне маски снимок не голосует.
 * views — [{ yaw, aspect, center, texture: { w, h, px } }]
 */
export function blendColors(mesh, views, fallback = [0.75, 0.85, 1]) {
  const col = new Float32Array(mesh.pos.length);
  const tex = (t, u, v) => {
    const x = u * t.w - 0.5, y = (1 - v) * t.h - 0.5, i = Math.max(0, Math.min(t.w - 2, Math.floor(x))), j = Math.max(0, Math.min(t.h - 2, Math.floor(y)));
    const tx = Math.max(0, Math.min(1, x - i)), ty = Math.max(0, Math.min(1, y - j)), out = [0, 0, 0];
    let wa = 0;
    for (const [dx, dy, w] of [[0, 0, (1 - tx) * (1 - ty)], [1, 0, tx * (1 - ty)], [0, 1, (1 - tx) * ty], [1, 1, tx * ty]]) {
      const q = ((j + dy) * t.w + i + dx) * 4;
      if (t.px[q + 3] === 0) continue;
      out[0] += t.px[q] * w; out[1] += t.px[q + 1] * w; out[2] += t.px[q + 2] * w; wa += w;
    }
    return wa > 0.2 ? [out[0] / wa / 255, out[1] / wa / 255, out[2] / wa / 255] : null;
  };
  for (let i = 0; i < mesh.pos.length; i += 3) {
    let r = 0, g = 0, b = 0, W = 0;
    for (const v of views) {
      if (!v.texture) continue;
      const th = v.yaw * DEG, w = Math.abs(-Math.sin(th) * mesh.nrm[i] + Math.cos(th) * mesh.nrm[i + 2]) ** 3 + 0.02;
      const u = (projectU(mesh.pos[i], mesh.pos[i + 2], th) - (v.center - v.aspect / 2)) / v.aspect;
      const c = tex(v.texture, u, mesh.pos[i + 1]);
      if (!c) continue;
      r += c[0] * w; g += c[1] * w; b += c[2] * w; W += w;
    }
    const c = W > 0 ? [r / W, g / W, b / W] : fallback;
    col[i] = c[0]; col[i + 1] = c[1]; col[i + 2] = c[2];
  }
  return col;
}

/**
 * Шероховатость сетки — средний угол (в градусах) между нормалями соседних граней. У вырезания клетками — ступени с
 * прямыми углами (кирпичи), у поля расстояний со сглаживанием — плавная поверхность.
 */
export function roughness(mesh) {
  const fn = [], edge = new Map(), p = mesh.pos, t = mesh.tri;
  for (let i = 0; i < t.length; i += 3) {
    const a = t[i] * 3, b = t[i + 1] * 3, c = t[i + 2] * 3;
    const ux = p[b] - p[a], uy = p[b + 1] - p[a + 1], uz = p[b + 2] - p[a + 2], vx = p[c] - p[a], vy = p[c + 1] - p[a + 1], vz = p[c + 2] - p[a + 2];
    const nx = uy * vz - uz * vy, ny = uz * vx - ux * vz, nz = ux * vy - uy * vx, l = Math.hypot(nx, ny, nz) || 1;
    const f = fn.length; fn.push([nx / l, ny / l, nz / l]);
    for (const [q, r] of [[t[i], t[i + 1]], [t[i + 1], t[i + 2]], [t[i + 2], t[i]]]) {
      const k = q < r ? q * 4294967296 + r : r * 4294967296 + q;
      const o = edge.get(k);
      if (o === undefined) edge.set(k, f); else if (!Array.isArray(o)) edge.set(k, [o, f]);
    }
  }
  let sum = 0, cnt = 0;
  for (const v of edge.values()) {
    if (!Array.isArray(v)) continue;
    const [a, b] = v, d = fn[a][0] * fn[b][0] + fn[a][1] * fn[b][1] + fn[a][2] * fn[b][2];
    sum += Math.acos(Math.max(-1, Math.min(1, d))); cnt++;
  }
  return cnt ? (sum / cnt) * (180 / Math.PI) : 0;
}
