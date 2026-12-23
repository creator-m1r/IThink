/**
 * Глаз-учитель (Rita/docs/30-IMAGINATION.md, раздел 10; D-232m): готовая сегментирующая нейросеть в браузере
 * (MediaPipe Image Segmenter, DeepLab v3, 21 класс: кошка, собака, птица, человек, стул, стол, машина…) размечает
 * снимок по пикселям. Это учитель, а не мышление Риты: его ответ — гипотеза. Из маски каждого класса — признаки
 * силуэта (тем же кодом зрения) и настоящий контур; мозг сопоставляет класс с понятием картины мира, запоминает контур
 * как образ понятия, увиденный в реальности, и воображение рисует его вместо каркаса.
 *
 * Нейросеть грузится только по требованию (около 3 МБ) с CDN; без сети зрение Риты работает как прежде.
 * Чистая часть (eyeObjects: маска классов → объекты с контурами) не зависит от нейросети — её проверяет тест.
 */
import { maskFeatures, trace } from './rita-see.mjs';
import { resample } from './rita-shape.mjs';

const VISION = 'https://cdn.jsdelivr.net/npm/@mediapipe/tasks-vision@0.10.14';
const MODEL = 'https://storage.googleapis.com/mediapipe-models/image_segmenter/deeplab_v3/float32/1/deeplab_v3.tflite';
export const EYE_MODEL = 'deeplab_v3';

let eye = null;

/** Загрузить нейросеть (один раз). → { segment(image), labels } */
export function loadEye() {
  eye ??= (async () => {
    const v = await import(`${VISION}/vision_bundle.mjs`);
    const files = await v.FilesetResolver.forVisionTasks(`${VISION}/wasm`);
    const seg = await v.ImageSegmenter.createFromOptions(files, {
      baseOptions: { modelAssetPath: MODEL }, outputCategoryMask: true, outputConfidenceMasks: false, runningMode: 'IMAGE',
    });
    return { seg, labels: seg.getLabels() };
  })();
  return eye;
}

/** Упрощение замкнутого контура (Дуглас — Пекер) до точек с допуском eps пикселей. */
export function simplify(pts, eps) {
  if (pts.length < 4) return pts.slice();
  const keep = new Uint8Array(pts.length);
  const dp = (a, b) => {
    let far = -1, fd = 0;
    const [x1, y1] = pts[a], [x2, y2] = pts[b], len = Math.hypot(x2 - x1, y2 - y1) || 1;
    for (let i = a + 1; i < b; i++) { const d = Math.abs((x2 - x1) * (y1 - pts[i][1]) - (x1 - pts[i][0]) * (y2 - y1)) / len; if (d > fd) { fd = d; far = i; } }
    if (fd > eps) { keep[far] = 1; dp(a, far); dp(far, b); }
  };
  let far = 0, fd = 0;
  for (let i = 1; i < pts.length; i++) { const d = Math.hypot(pts[i][0] - pts[0][0], pts[i][1] - pts[0][1]); if (d > fd) { fd = d; far = i; } }
  keep[0] = keep[far] = 1;
  dp(0, far); dp(far, pts.length - 1);
  return pts.filter((_, i) => keep[i]);
}

/**
 * Маска классов (по пикселю — номер класса, 0 — фон) → объекты: для каждого класса — самая большая связная область,
 * её доля кадра, рамка, признаки силуэта и контур в долях рамки (u вправо, v вверх, 0…1), не больше maxPoints точек.
 */
/** Байты → base64 (браузер и node). */
const b64 = (bytes) => (typeof Buffer !== 'undefined' ? Buffer.from(bytes).toString('base64') : btoa(Array.from(bytes, (c) => String.fromCharCode(c)).join('')));

/**
 * Цвет предмета под маской (D-233m): палитра — три самых частых цвета (квантование по 32 уровня на канал, среднее
 * внутри корзины), текстура — рамка предмета, уменьшенная до side × side (64: цвет восстановленной модели, D-235m), прозрачная вне маски (RGBA, base64).
 */
export function colorOf(mask, rgba, w, [x0, y0, bw, bh], side = 64) {
  const bins = new Map();
  for (let j = 0; j < w * (rgba.length / 4 / w); j++) {
    if (!mask[j]) continue;
    const r = rgba[j * 4], g = rgba[j * 4 + 1], b = rgba[j * 4 + 2], key = (r >> 5) * 64 + (g >> 5) * 8 + (b >> 5);
    const e = bins.get(key) ?? [0, 0, 0, 0];
    e[0] += r; e[1] += g; e[2] += b; e[3]++;
    bins.set(key, e);
  }
  const hex = (e) => '#' + [0, 1, 2].map((i) => Math.round(e[i] / e[3]).toString(16).padStart(2, '0')).join('');
  const palette = [...bins.values()].sort((a, b) => b[3] - a[3]).slice(0, 3).map(hex);
  const tw = bw >= bh ? side : Math.max(4, Math.round((side * bw) / bh)), th = bh >= bw ? side : Math.max(4, Math.round((side * bh) / bw));
  const tex = new Uint8Array(tw * th * 4);
  for (let y = 0; y < th; y++) for (let x = 0; x < tw; x++) {
    const sx = x0 + Math.min(bw - 1, Math.floor(((x + 0.5) * bw) / tw)), sy = y0 + Math.min(bh - 1, Math.floor(((y + 0.5) * bh) / th)), j = sy * w + sx;
    tex.set([rgba[j * 4], rgba[j * 4 + 1], rgba[j * 4 + 2], mask[j] ? 255 : 0], (y * tw + x) * 4);
  }
  return { palette, texture: { w: tw, h: th, rgba: b64(tex) } };
}

export function eyeObjects(cat, w, h, labels, { minShare = 0.01, maxPoints = 140, rgba = null } = {}) {
  const out = [];
  const present = new Set(cat);
  for (const k of [...present].sort((a, b) => a - b)) {
    if (k === 0 || !labels[k]) continue;
    // Самая большая связная область класса (4-связность).
    const comp = new Int32Array(w * h).fill(-1), stack = new Int32Array(w * h);
    let bestId = -1, bestN = 0, id = 0;
    for (let s = 0; s < w * h; s++) {
      if (cat[s] !== k || comp[s] >= 0) continue;
      let top = 0, n = 0; stack[top++] = s; comp[s] = id;
      while (top) {
        const j = stack[--top]; n++;
        const x = j % w;
        if (x > 0 && cat[j - 1] === k && comp[j - 1] < 0) { comp[j - 1] = id; stack[top++] = j - 1; }
        if (x < w - 1 && cat[j + 1] === k && comp[j + 1] < 0) { comp[j + 1] = id; stack[top++] = j + 1; }
        if (j >= w && cat[j - w] === k && comp[j - w] < 0) { comp[j - w] = id; stack[top++] = j - w; }
        if (j + w < w * h && cat[j + w] === k && comp[j + w] < 0) { comp[j + w] = id; stack[top++] = j + w; }
      }
      if (n > bestN) { bestN = n; bestId = id; }
      id++;
    }
    if (bestN < minShare * w * h) continue;
    const mask = new Uint8Array(w * h);
    let x0 = w, y0 = h, x1 = 0, y1 = 0, start = -1;
    for (let j = 0; j < w * h; j++) if (comp[j] === bestId) {
      mask[j] = 1; if (start < 0) start = j;
      const x = j % w, y = (j - x) / w;
      if (x < x0) x0 = x; if (x > x1) x1 = x; if (y < y0) y0 = y; if (y > y1) y1 = y;
    }
    const bw = x1 - x0 + 1, bh = y1 - y0 + 1;
    let line = trace(mask, w, h, start);
    let eps = Math.max(1, Math.hypot(bw, bh) * 0.0035);
    let pts = simplify(line, eps);
    while (pts.length > maxPoints) { eps *= 1.4; pts = simplify(line, eps); }
    const r3 = (v) => Math.round(v * 1000) / 1000;
    const contour = pts.map(([x, y]) => [r3((x - x0) / Math.max(1, bw - 1)), r3(1 - (y - y0) / Math.max(1, bh - 1))]);
    out.push({
      label: labels[k], share: Math.round((bestN / (w * h)) * 1000) / 10, box: [x0, y0, bw, bh], aspect: r3(bw / bh),
      features: maskFeatures(mask, w, h),
      shape: resample(contour),   // 64 точки — для ядра образов: сравнить, усреднить, перевести одну позу в другую
      ...(rgba ? colorOf(mask, rgba, w, [x0, y0, bw, bh]) : {}),
      contour,
    });
  }
  return out.sort((a, b) => b.share - a.share);
}

/** Снимок (img, canvas, ImageBitmap) → разметка глаза-учителя rita-eye/1. */
export async function look(image) {
  const { seg, labels } = await loadEye();
  const t0 = performance.now();
  const r = seg.segment(image);
  const m = r.categoryMask;
  const cat = m.getAsUint8Array().slice();
  // Пиксели снимка в размере маски — для цвета и текстуры предмета.
  const cv = new OffscreenCanvas(m.width, m.height), cx = cv.getContext('2d');
  cx.drawImage(image, 0, 0, m.width, m.height);
  const rgba = cx.getImageData(0, 0, m.width, m.height).data;
  const objects = eyeObjects(cat, m.width, m.height, labels, { rgba });
  m.close?.();
  return { format: 'rita-eye/1', model: EYE_MODEL, width: m.width, height: m.height, ms: Math.round(performance.now() - t0), objects };
}
