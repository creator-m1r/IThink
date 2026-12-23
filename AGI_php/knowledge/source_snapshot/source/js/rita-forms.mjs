/**
 * Формы Риты — кривые поверхности по сечениям (D-31, docs/ai-cad/autonomous/16-RITA.md, «Сложные формы»): кузов
 * автомобиля, крыло, корпус лодки, фюзеляж, обтекатель, ваза. Тело — лофт (createLoft, solid, гладкий) через сечения
 * вдоль оси. Сечение — суперэллипс (от эллипса n = 2 до почти прямоугольника n = 6…10), корпус судна (днище —
 * половина суперэллипса, палуба плоская) или профиль крыла NACA.
 * Чистые функции: одно ядро для сайта, приложения, телефона и node:test.
 *
 *   stationsOf(text)                    — запись «p:w:h:z[:n[:u]];…» → [[p, w, h, z, n, u], …] (RCL, тип stations)
 *   sectionPoints(shape, w, h, n, N)    — точки замкнутого сечения в его плоскости (a — ширина, b — высота)
 *   loftSections(stations, opts)        — станции → сечения createLoft { points, origin, normal, closed } и габарит
 *
 * Станция: p — место вдоль оси; w — ширина (вторая ось), h — высота (третья ось); z — низ сечения по высоте (у оси z —
 * смещение центра по Y); n — округлость суперэллипса (у крыла — изгиб профиля в процентах хорды); u — смещение по
 * второй оси (у крыла — передняя кромка).
 *   ось x: сечение в плоскости YZ, ширина — по Y (симметрично около u), высота — по Z от z;
 *   ось y: сечение в плоскости XZ, ширина — по X, высота — по Z;
 *   ось z: сечение в плоскости XY (ваза, бутылка), ширина — по X, высота — по Y.
 */

const r3 = (x) => Math.round(x * 1000) / 1000 + 0;
const MIN = 0.5; // мм: нос и хвост — не точка, иначе лофт вырождается

/** Нормаль плоскости сечения: рамка ядра (placementFrame) даёт a → вторую ось, b → третью (см. шапку). */
const PLANE = { x: { normal: [1, 0, 0], a: 1, b: 2, p: 0 }, y: { normal: [0, -1, 0], a: 0, b: 2, p: 1 }, z: { normal: [0, 0, 1], a: 0, b: 1, p: 2 } };

/** Точки сечения: суперэллипс |a/A|^n + |b/B|^n = 1 около (0, 0) или профиль NACA (передняя кромка в 0, хорда w). */
export function sectionPoints(shape, w, h, n = 2, N = 40) {
  w = Math.max(MIN, w); h = Math.max(MIN, h);
  if (shape === 'airfoil') {
    // NACA 4: толщина t = h / w, изгиб m = n % хорды на 40 % хорды; задняя кромка замкнута.
    const t = h / w, m = Math.max(0, Math.min(9, n)) / 100, pc = 0.4, M = Math.max(8, Math.round(N / 2));
    const yt = (x) => 5 * t * (0.2969 * Math.sqrt(x) - 0.126 * x - 0.3516 * x * x + 0.2843 * x ** 3 - 0.1036 * x ** 4);
    const yc = (x) => (m ? (x < pc ? (m / pc ** 2) * (2 * pc * x - x * x) : (m / (1 - pc) ** 2) * (1 - 2 * pc + 2 * pc * x - x * x)) : 0);
    const xs = Array.from({ length: M + 1 }, (_, i) => (1 - Math.cos((Math.PI * i) / M)) / 2);
    const upper = xs.slice().reverse().map((x) => [x * w, (yc(x) + yt(x)) * w]);
    const lower = xs.slice(1, -1).map((x) => [x * w, (yc(x) - yt(x)) * w]);
    return [...upper, ...lower].map((p) => p.map(r3));
  }
  const e = 2 / Math.max(1, n);
  if (shape === 'hull') {
    // Корпус судна: днище — нижняя половина суперэллипса глубиной h, палуба — прямая (b = 0 — верх сечения).
    const M = Math.max(8, N);
    const pts = [];
    for (let k = 0; k <= M; k++) {
      const th = Math.PI + (Math.PI * k) / M, c = Math.cos(th), s = Math.sin(th);
      pts.push([r3((w / 2) * Math.sign(c) * Math.abs(c) ** e), r3(h * Math.sign(s) * Math.abs(s) ** e)]);
    }
    return pts;
  }
  const pts = [];
  for (let k = 0; k < N; k++) {
    const th = (2 * Math.PI * k) / N, c = Math.cos(th), s = Math.sin(th);
    pts.push([r3((w / 2) * Math.sign(c) * Math.abs(c) ** e), r3((h / 2) * Math.sign(s) * Math.abs(s) ** e)]);
  }
  return pts;
}

/** Запись станций «p:w:h:z[:n[:u]]» через «;» → массивы чисел или null. */
export function stationsOf(text) {
  const list = String(text ?? '').split(';').map((x) => x.trim()).filter(Boolean).map((x) => x.split(':').map(Number));
  return list.length && list.every((s) => s.length >= 4 && s.length <= 6 && s.every(Number.isFinite)) ? list : null;
}

/**
 * Станции → сечения лофта и габарит тела. opts: { axis: 'x' | 'y' | 'z', shape: 'round' | 'airfoil', at: [x, y, z] }.
 * → { sections: [{ points, origin, normal, closed }], box: [[…], […]] }. Станции идут по возрастанию p.
 */
export function loftSections(stations, { axis = 'x', shape = 'round', at = [0, 0, 0], samples = 40 } = {}) {
  const P = PLANE[axis] ?? PLANE.x;
  if (!Array.isArray(stations) || stations.length < 2) throw new Error('у формы нужны хотя бы два сечения');
  const list = stations.map(([p, w, h, z, n, u]) => ({ p, w, h, z: z ?? 0, n: n ?? (shape === 'airfoil' ? 0 : 2), u: u ?? 0 })).sort((a, b) => a.p - b.p);
  if (list.some((s, i) => i && s.p - list[i - 1].p < MIN)) throw new Error('сечения формы стоят в одном месте');
  const lo = [Infinity, Infinity, Infinity], hi = [-Infinity, -Infinity, -Infinity];
  const sections = list.map((s) => {
    const pts = sectionPoints(shape, s.w, s.h, s.n, samples);
    const o = [...at];
    o[P.p] += s.p;
    // Круглое сечение — около центра: по ширине — u, по высоте — от низа z (у оси z — центр в z). Крыло — от кромки.
    o[P.a] += s.u;
    o[P.b] += shape === 'airfoil' || axis === 'z' ? s.z : shape === 'hull' ? s.z + Math.max(MIN, s.h) : s.z + Math.max(MIN, s.h) / 2;
    for (const [a, b] of pts) {
      const q = [...o]; q[P.a] += a; q[P.b] += b;
      for (let k = 0; k < 3; k++) { lo[k] = Math.min(lo[k], q[k]); hi[k] = Math.max(hi[k], q[k]); }
    }
    return { points: pts, origin: o.map(r3), normal: P.normal, closed: true };
  });
  return { sections, box: [lo.map(r3), hi.map(r3)] };
}
