/**
 * Объём из контуров (Rita/docs/30-IMAGINATION.md, раздел 10; D-233m): контуры одного понятия, увиденные с разных сторон
 * (сбоку, спереди, сверху), вытягиваются в объём и пересекаются — визуальная оболочка (shape-from-silhouette). Стороны,
 * которых Рита ещё не видела, берутся у её воображения — силуэта каркаса того же понятия. По оболочке натягивается
 * каркасная сетка: срезы по высоте и по длине.
 *
 * Контур — точки в долях рамки (u вправо, v вверх, 0…1). Вид side: u — длина (x), v — высота (y); front: u — ширина (z),
 * v — высота; top: u — длина, v — ширина. Чистые функции — без WebGL.
 */

/** Точка внутри многоугольника (чётность пересечений). */
export function inside(poly, u, v) {
  let c = false;
  for (let i = 0, j = poly.length - 1; i < poly.length; j = i++) {
    const [ui, vi] = poly[i], [uj, vj] = poly[j];
    if ((vi > v) !== (vj > v) && u < ((uj - ui) * (v - vi)) / (vj - vi) + ui) c = !c;
  }
  return c;
}

/**
 * Оболочка в сетке n × n × n (x — длина, y — высота, z — ширина; доли 0…1). views — { side?, front?, top? }: контуры;
 * вида нет — он не ограничивает. → Uint8Array (индекс (y·n + z)·n + x)
 */
export function visualHull(views, n = 28) {
  const vox = new Uint8Array(n * n * n);
  const c = (i) => (i + 0.5) / n;
  for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) {
    const X = c(x), Y = c(y), Z = c(z);
    if (views.side && !inside(views.side, X, Y)) continue;
    if (views.front && !inside(views.front, Z, Y)) continue;
    if (views.top && !inside(views.top, X, Z)) continue;
    vox[(y * n + z) * n + x] = 1;
  }
  return vox;
}

/** Контур среза (marching squares) двумерной маски m × m → отрезки в долях 0…1 (a, b — оси среза). */
function sliceSegments(get, m) {
  const out = [];
  const at = (i) => i / m;
  for (let j = -1; j < m; j++) for (let i = -1; i < m; i++) {
    const q = [get(i, j), get(i + 1, j), get(i + 1, j + 1), get(i, j + 1)];
    const k = q[0] | (q[1] << 1) | (q[2] << 2) | (q[3] << 3);
    if (k === 0 || k === 15) continue;
    const e = [[at(i + 1), at(j + 0.5)], [at(i + 1.5), at(j + 1)], [at(i + 1), at(j + 1.5)], [at(i + 0.5), at(j + 1)]];
    // Рёбра клетки: 0 — низ, 1 — право, 2 — верх, 3 — лево; пары по таблице marching squares.
    const pairs = { 1: [[3, 0]], 2: [[0, 1]], 3: [[3, 1]], 4: [[1, 2]], 5: [[3, 0], [1, 2]], 6: [[0, 2]], 7: [[3, 2]],
      8: [[2, 3]], 9: [[0, 2]], 10: [[0, 1], [2, 3]], 11: [[1, 2]], 12: [[1, 3]], 13: [[0, 1]], 14: [[0, 3]] }[k];
    for (const [a, b] of pairs) out.push([e[a], e[b]]);
  }
  return out;
}

/**
 * Каркасная сетка оболочки: срезы по высоте (горизонтали) и по длине (поперечные кольца). dims — [L, H, W] метры,
 * начало — середина основания. → Float32Array отрезков (по 6 чисел)
 */
export function hullSegments(vox, n, [L, H, W], { levels = 9, ribs = 7 } = {}) {
  const v = (x, y, z) => (x >= 0 && y >= 0 && z >= 0 && x < n && y < n && z < n ? vox[(y * n + z) * n + x] : 0);
  const out = [];
  const P = (fx, fy, fz) => [(fx - 0.5) * L, fy * H, (fz - 0.5) * W];
  for (let k = 1; k <= levels; k++) {
    const y = Math.min(n - 1, Math.floor((k / (levels + 1)) * n)), fy = (y + 0.5) / n;
    for (const [[a1, b1], [a2, b2]] of sliceSegments((i, j) => v(i, y, j), n)) out.push(...P(a1, fy, b1), ...P(a2, fy, b2));
  }
  for (let k = 1; k <= ribs; k++) {
    const x = Math.min(n - 1, Math.floor((k / (ribs + 1)) * n)), fx = (x + 0.5) / n;
    for (const [[a1, b1], [a2, b2]] of sliceSegments((i, j) => v(x, j, i), n)) out.push(...P(fx, b1, a1), ...P(fx, b2, a2));
  }
  return new Float32Array(out);
}

/** Объём оболочки — доля занятых клеток (для проверки и сравнения образов). */
export const hullFill = (vox) => vox.reduce((s, x) => s + x, 0) / vox.length;
