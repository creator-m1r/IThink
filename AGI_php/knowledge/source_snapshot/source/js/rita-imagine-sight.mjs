/**
 * Взгляд воображения (Rita/docs/30-IMAGINATION.md, раздел 8; D-231m): каркас образа → силуэт на плоскости → признаки
 * силуэта тем же кодом, что зрение считает признаки объекта кадра (Rita/js/rita-see.mjs, maskFeatures). Так
 * воображаемое и увиденное говорят одними числами, и мозг сравнивает их без обучения: кошка сбоку, стол спереди.
 *
 * Силуэт — объединение залитых проекций частей каркаса: тело, голова, ножка — выпуклая оболочка точек части; отрезки
 * (хвост, усики, лучи) — линии толщиной в долю кадра. Виды: side — сбоку (длина × высота), front — спереди (ширина ×
 * высота), top — сверху (длина × ширина).
 */
import { buildPart } from './rita-imagine.mjs';
import { maskFeatures, trace } from './rita-see.mjs';
import { resample } from './rita-shape.mjs';

export const VIEWS = ['side', 'front', 'top'];
const LINE = new Set(['seg', 'rays']);

/** Точка каркаса (м, Y вверх) → точка вида (u вправо, v вверх). */
const project = (p, view) => (view === 'side' ? [p[0], p[1]] : view === 'front' ? [p[2], p[1]] : [p[0], -p[2]]);

function hull(pts) {
  const p = pts.slice().sort((a, b) => a[0] - b[0] || a[1] - b[1]);
  if (p.length < 3) return p;
  const cross = (o, a, b) => (a[0] - o[0]) * (b[1] - o[1]) - (a[1] - o[1]) * (b[0] - o[0]);
  const lo = [], up = [];
  for (const q of p) { while (lo.length >= 2 && cross(lo.at(-2), lo.at(-1), q) <= 0) lo.pop(); lo.push(q); }
  for (let i = p.length - 1; i >= 0; i--) { const q = p[i]; while (up.length >= 2 && cross(up.at(-2), up.at(-1), q) <= 0) up.pop(); up.push(q); }
  return lo.slice(0, -1).concat(up.slice(0, -1));
}

/**
 * Силуэт каркаса: маска px × px (1 — образ). parts — части из rita_wireframe_part (как в сцене воображения), size —
 * [длина, ширина, высота] мм. → { mask, w, h }
 */
export function silhouette(parts, size, view = 'side', px = 128) {
  const [L, W, H] = size.map((v) => Math.max(0.02, v / 1000));
  const shapes = [];
  for (const part of parts) for (const piece of buildPart(part, [L, H, W])) {
    const pts = [];
    for (let i = 0; i < piece.wire.p.length; i += 3) pts.push(project([piece.wire.p[i] + piece.pivot[0], piece.wire.p[i + 1] + piece.pivot[1], piece.wire.p[i + 2] + piece.pivot[2]], view));
    shapes.push({ line: LINE.has(part.prim), pts });
  }
  let u0 = Infinity, v0 = Infinity, u1 = -Infinity, v1 = -Infinity;
  for (const s of shapes) for (const [u, v] of s.pts) { u0 = Math.min(u0, u); v0 = Math.min(v0, v); u1 = Math.max(u1, u); v1 = Math.max(v1, v); }
  const pad = 4, k = (px - 2 * pad) / Math.max(u1 - u0, v1 - v0, 1e-6);
  const w = Math.ceil((u1 - u0) * k) + 2 * pad, h = Math.ceil((v1 - v0) * k) + 2 * pad;
  const mask = new Uint8Array(w * h);
  const toPx = ([u, v]) => [pad + (u - u0) * k, h - pad - (v - v0) * k];
  const thick = Math.max(1.2, px * 0.018);
  for (const s of shapes) {
    const q = s.pts.map(toPx);
    if (s.line) {
      for (let i = 0; i + 1 < q.length; i += 2) {
        const [ax, ay] = q[i], [bx, by] = q[i + 1], n = Math.ceil(Math.hypot(bx - ax, by - ay)) + 1;
        for (let t = 0; t <= n; t++) {
          const x = ax + ((bx - ax) * t) / n, y = ay + ((by - ay) * t) / n;
          for (let dy = -thick; dy <= thick; dy++) for (let dx = -thick; dx <= thick; dx++) {
            const X = Math.round(x + dx), Y = Math.round(y + dy);
            if (dx * dx + dy * dy <= thick * thick && X >= 0 && Y >= 0 && X < w && Y < h) mask[Y * w + X] = 1;
          }
        }
      }
      continue;
    }
    const hl = hull(q);
    if (hl.length < 3) continue;
    let x0 = w, y0 = h, x1 = 0, y1 = 0;
    for (const [x, y] of hl) { x0 = Math.min(x0, x); y0 = Math.min(y0, y); x1 = Math.max(x1, x); y1 = Math.max(y1, y); }
    for (let y = Math.max(0, Math.floor(y0)); y <= Math.min(h - 1, Math.ceil(y1)); y++) for (let x = Math.max(0, Math.floor(x0)); x <= Math.min(w - 1, Math.ceil(x1)); x++) {
      let inside = true;
      for (let i = 0; i < hl.length; i++) {
        const [ax, ay] = hl[i], [bx, by] = hl[(i + 1) % hl.length];
        if ((bx - ax) * (y + 0.5 - ay) - (by - ay) * (x + 0.5 - ax) < -0.5) { inside = false; break; }
      }
      if (inside) mask[y * w + x] = 1;
    }
  }
  return { mask, w, h };
}

/** Подпись образа: признаки силуэта в каждом виде. → { side: features, front: features, top: features } */
export function signature(parts, size, px = 128) {
  const out = {};
  for (const view of VIEWS) { const { mask, w, h } = silhouette(parts, size, view, px); out[view] = maskFeatures(mask, w, h); }
  return out;
}

/** Силуэт как картинка RGBA (чёрный образ на белом) — проверить зрение на собственном образе. */
export function silhouetteImage(parts, size, view = 'side', px = 240, margin = 40) {
  const { mask, w, h } = silhouette(parts, size, view, px);
  const W = w + 2 * margin, Hh = h + 2 * margin, data = new Uint8ClampedArray(W * Hh * 4).fill(255);
  for (let y = 0; y < h; y++) for (let x = 0; x < w; x++) if (mask[y * w + x]) data.set([40, 40, 40, 255], ((y + margin) * W + x + margin) * 4);
  return { width: W, height: Hh, data };
}

/**
 * Форма силуэта каркаса для вида (64 точки в долях рамки, как у ядра образов): сторона, которой Рита ещё не видела,
 * берётся у её воображения (D-233m).
 */
export function silhouetteShape(parts, size, view, px = 96) {
  const { mask, w, h } = silhouette(parts, size, view, px);
  let start = -1, x0 = w, y0 = h, x1 = 0, y1 = 0;
  for (let j = 0; j < w * h; j++) if (mask[j]) { if (start < 0) start = j; const x = j % w, y = (j - x) / w; x0 = Math.min(x0, x); x1 = Math.max(x1, x); y0 = Math.min(y0, y); y1 = Math.max(y1, y); }
  if (start < 0) return null;
  const pts = trace(mask, w, h, start).map(([x, y]) => [(x - x0) / Math.max(1, x1 - x0), 1 - (y - y0) / Math.max(1, y1 - y0)]);
  return resample(pts);
}
