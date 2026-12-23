/**
 * Форма контура (Rita/docs/30-IMAGINATION.md, раздел 10; D-233m): контур любого снимка приводится к одному виду —
 * N точек равным шагом по длине, против часовой стрелки, от самой верхней точки. Тогда формы можно сравнивать, усреднять
 * (ядро образов: средняя форма позы из многих снимков) и плавно переводить одну в другую (ключевые позы анимации).
 * Точки — доли рамки (u вправо, v вверх, 0…1). Те же правила сравнения и среднего — в мозге (mind/RitaShapeCore.php).
 */
export const SHAPE_N = 64;

const area = (p) => p.reduce((s, [u, v], i) => { const [u2, v2] = p[(i + 1) % p.length]; return s + u * v2 - u2 * v; }, 0) / 2;

/** Контур → N точек равным шагом, против часовой, от верхней (при равенстве — левой). */
export function resample(points, n = SHAPE_N) {
  let p = points.filter((q, i) => i === 0 || q[0] !== points[i - 1][0] || q[1] !== points[i - 1][1]);
  if (p.length < 3) return null;
  if (area(p) < 0) p = p.slice().reverse();
  let top = 0;
  for (let i = 1; i < p.length; i++) if (p[i][1] > p[top][1] || (p[i][1] === p[top][1] && p[i][0] < p[top][0])) top = i;
  p = p.slice(top).concat(p.slice(0, top));
  const seg = p.map((q, i) => Math.hypot(p[(i + 1) % p.length][0] - q[0], p[(i + 1) % p.length][1] - q[1]));
  const total = seg.reduce((a, b) => a + b, 0);
  if (!(total > 0)) return null;
  const out = [];
  let i = 0, acc = 0;
  for (let k = 0; k < n; k++) {
    const want = (k * total) / n;
    while (acc + seg[i] < want && i < p.length - 1) { acc += seg[i]; i++; }
    const t = seg[i] ? (want - acc) / seg[i] : 0, a = p[i], b = p[(i + 1) % p.length];
    out.push([Math.round((a[0] + (b[0] - a[0]) * t) * 1000) / 1000, Math.round((a[1] + (b[1] - a[1]) * t) * 1000) / 1000]);
  }
  return out;
}

/** Расстояние форм: среднее расстояние точек при лучшем сдвиге начала (±n/8). → { d, shift } */
export function shapeDistance(a, b) {
  const n = a.length, w = Math.max(1, Math.round(n / 8));
  let best = { d: Infinity, shift: 0 };
  for (let s = -w; s <= w; s++) {
    let d = 0;
    for (let i = 0; i < n; i++) { const q = b[(i + s + n) % n]; d += Math.hypot(a[i][0] - q[0], a[i][1] - q[1]); }
    if (d / n < best.d) best = { d: d / n, shift: s };
  }
  return best;
}

/** Промежуточная форма между a и b (t от 0 до 1) — после выравнивания начала. */
export function morph(a, b, t) {
  const { shift } = shapeDistance(a, b), n = a.length;
  return a.map(([u, v], i) => { const q = b[(i + shift + n) % n]; return [u + (q[0] - u) * t, v + (q[1] - v) * t]; });
}

/** Ключевые позы по кругу: момент phase (0…1) → форма, плавно проходящая через все ключи. */
export function keyframe(keys, phase) {
  if (!keys.length) return null;
  if (keys.length === 1) return keys[0];
  const x = (((phase % 1) + 1) % 1) * keys.length, i = Math.floor(x), t = x - i;
  const s = t * t * (3 - 2 * t);   // мягкий вход и выход
  return morph(keys[i], keys[(i + 1) % keys.length], s);
}
