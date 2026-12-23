// Зрение Риты, этап Ф1 (Rita/js/rita-photo.mjs, Rita/docs/14-SKILLS.md): синтетические
// «фото» со сглаженными краями и шумом → контур, отверстия, прямые, дуги и окружности → размеры по известному размеру
// (±1 %) → эскиз на плоскости XZ проходит ядро и выдавливается в тело.
import test from 'node:test';
import assert from 'node:assert/strict';
import { photoSketch, describePhotoSketch, fitCircle, otsu } from '../../Rita/js/rita-photo.mjs';
import { dryRunPlan } from '../../src/brep/ai/llm.js';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';

/** Фото W×H: inside(x, y) — деталь (тёмная на светлом или светлая на тёмном), сглаживание 4×4, шум ±noise/2. */
function photo(W, H, inside, { bg = 235, fg = 60, noise = 8, seed = 1 } = {}) {
  let r = seed;
  const rnd = () => { r = (r * 16807) % 2147483647; return r / 2147483647; };
  const data = new Uint8ClampedArray(W * H * 4);
  for (let y = 0; y < H; y++) for (let x = 0; x < W; x++) {
    let c = 0;
    for (let a = 0; a < 4; a++) for (let b = 0; b < 4; b++) if (inside(x + (a + 0.5) / 4, y + (b + 0.5) / 4)) c++;
    const v = bg + ((fg - bg) * c) / 16 + (rnd() - 0.5) * noise, i = (y * W + x) * 4;
    data[i] = v; data[i + 1] = v * 0.98; data[i + 2] = v * 0.95; data[i + 3] = 255;
  }
  return { width: W, height: H, data };
}
const circ = (cx, cy, rr) => (x, y) => (x - cx) ** 2 + (y - cy) ** 2 <= rr * rr;
const near = (a, b, rel = 0.01, msg) => assert.ok(Math.abs(a - b) <= rel * Math.abs(b) + 1e-9, `${msg ?? ''} ${a} ≈ ${b}`);
const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
const extrude = (entities, depth = 10) => dryRunPlan(prepare([
  { id: 'photo', operation: 'createSketch', parameters: { plane: 'XZ', entities } },
  { id: 'body', operation: 'createExtrude', parameters: { sketch: 'photo', profileIndex: 0, depth } },
]));

test('плита с двумя отверстиями: прямоугольник 300×200 и Ø40 — точные размеры, ровные стороны, тело с отверстиями', () => {
  const img = photo(800, 600, (x, y) => x >= 100 && x <= 700 && y >= 100 && y <= 500 && !circ(250, 300, 40)(x, y) && !circ(550, 300, 40)(x, y));
  const r = photoSketch(img, { size: 300, dimension: 'width' });
  assert.equal(r.ok, true);
  near(r.width, 300); near(r.height, 200);
  assert.deepEqual(r.outline, { kind: 'outline', lines: 4, arcs: 0 });
  const lines = r.entities.filter((e) => e.kind === 'line');
  // Стороны выровнены: каждая прямая — строго горизонтальная или вертикальная.
  for (const l of lines) assert.ok(l.u1 === l.u2 || l.v1 === l.v2, JSON.stringify(l));
  assert.deepEqual(r.holes.map((h) => h.kind), ['circle', 'circle']);
  for (const h of r.holes) near(h.d, 40, 0.02, 'Ø');
  near(Math.abs(r.holes[0].at[0]), 75, 0.02); near(r.holes[0].at[1], 100, 0.02);
  // Низ детали — на v = 0, середина — на u = 0.
  assert.ok(Math.min(...lines.flatMap((l) => [l.v1, l.v2])) < 0.5);
  const run = extrude(r.entities, 10);
  assert.equal(run.ok, true, run.error);
  assert.equal(run.model.solids.size, 1);
  assert.match(describePhotoSketch(r), /300 × 200 мм.*Ø40(,\d)?, Ø40/);
});

test('фланец: круг Ø200, центральное Ø48 и шесть Ø16 по окружности', () => {
  const img = photo(700, 700, (x, y) => circ(350, 350, 250)(x, y) && !circ(350, 350, 60)(x, y)
    && ![0, 1, 2, 3, 4, 5].some((k) => circ(350 + 170 * Math.cos((k * Math.PI) / 3), 350 + 170 * Math.sin((k * Math.PI) / 3), 20)(x, y)));
  const r = photoSketch(img, { size: 200, dimension: 'max' });
  assert.equal(r.outline.kind, 'circle'); near(r.outline.d, 200);
  const d = r.holes.map((h) => h.d).sort((a, b) => a - b);
  assert.equal(d.length, 7);
  for (const x of d.slice(0, 6)) near(x, 16, 0.03, 'болт');
  near(d[6], 48, 0.02, 'центр');
  // Первый элемент — внешний контур: его выдавливание и даёт тело (отверстия — внутри).
  assert.equal(r.entities[0].kind, 'circle');
  const run = extrude(r.entities, 12);
  assert.equal(run.ok, true, run.error);
});

test('Г-образный кронштейн и продолговатая деталь: углы без срезов, дуги R20', () => {
  const L = photoSketch(photo(900, 700, (x, y) => (x >= 150 && x <= 750 && y >= 500 && y <= 600) || (x >= 150 && x <= 250 && y >= 100 && y <= 600)), { size: 120 });
  near(L.width, 120); near(L.height, 100);
  assert.deepEqual(L.outline, { kind: 'outline', lines: 6, arcs: 0 });
  const vs = [...new Set(L.entities.flatMap((e) => [e.v1, e.v2]).map((v) => Math.round(v)))].sort((a, b) => a - b);
  assert.deepEqual(vs, [0, 20, 100]); // полка толщиной 20
  assert.equal(extrude(L.entities, 30).ok, true);
  const slot = photoSketch(photo(900, 500, (x, y) => (x >= 200 && x <= 700 && y >= 150 && y <= 350) || circ(200, 250, 100)(x, y) || circ(700, 250, 100)(x, y)), { size: 140 });
  near(slot.width, 140); near(slot.height, 40);
  assert.deepEqual(slot.outline, { kind: 'outline', lines: 2, arcs: 2 });
  for (const a of slot.entities.filter((e) => e.kind === 'arc')) { near(a.r, 20, 0.02, 'R'); near(Math.abs(a.uc), 50, 0.02, 'центр дуги'); }
  assert.equal(extrude(slot.entities, 8).ok, true);
});

test('светлая деталь на тёмном фоне; масштаб по высоте; без масштаба — пиксели и предупреждение', () => {
  const img = photo(600, 800, (x, y) => x >= 200 && x <= 400 && y >= 100 && y <= 700, { bg: 30, fg: 220 });
  const r = photoSketch(img, { size: 600, dimension: 'height' });
  assert.equal(r.stats.background, 'dark');
  near(r.height, 600); near(r.width, 200);
  const px = photoSketch(img);
  assert.equal(px.scaled, false);
  near(px.width, 200, 0.02);
  assert.ok(px.warnings.some((w) => /Масштаб не задан/.test(w)));
});

test('неравномерный свет и тень на светлом фоне: тень не входит в деталь, размеры верны', () => {
  let r0 = 7;
  const rnd = () => { r0 = (r0 * 16807) % 2147483647; return r0 / 2147483647; };
  const W = 1200, H = 900, data = new Uint8ClampedArray(W * H * 4);
  const inside = (x, y) => x >= 200 && x <= 1000 && y >= 200 && y <= 700 && (x - 600) ** 2 + (y - 450) ** 2 > 80 ** 2;
  const shadow = (x, y) => !inside(x, y) && x >= 215 && x <= 1015 && y >= 215 && y <= 718;
  for (let y = 0; y < H; y++) for (let x = 0; x < W; x++) {
    const light = 170 + 70 * (x / W) + 15 * Math.sin(y / 90);
    const v = (inside(x, y) ? 70 + 25 * (y / H) : shadow(x, y) ? light - 45 : light) + (rnd() - 0.5) * 30, i = (y * W + x) * 4;
    data[i] = v; data[i + 1] = v * 0.97; data[i + 2] = v * 0.93; data[i + 3] = 255;
  }
  const r = photoSketch({ width: W, height: H, data }, { size: 400 });
  assert.equal(r.stats.lightFix, true);
  near(r.width, 400); near(r.height, 250, 0.02);
  assert.equal(r.holes.length, 1);
  near(r.holes[0].d, 80, 0.03, 'Ø');
});

test('нет детали или она в край кадра — понятный ответ', () => {
  const empty = photo(300, 200, () => false);
  const r = photoSketch(empty, { size: 100 });
  assert.equal(r.ok, false);
  assert.match(r.error, /Деталь не найдена|мала/);
  const cut = photoSketch(photo(400, 300, (x, y) => x >= 200 && y >= 50 && y <= 250), { size: 100 });
  assert.ok(cut.warnings.some((w) => /края кадра/.test(w)));
});

test('подбор окружности и порог', () => {
  const pts = Array.from({ length: 50 }, (_, k) => [10 + 5 * Math.cos(k / 8), -3 + 5 * Math.sin(k / 8)]);
  const f = fitCircle(pts);
  near(f.c[0], 10, 1e-6); near(f.c[1], -3, 1e-6); near(f.r, 5, 1e-6);
  assert.ok(f.rms < 1e-9);
  const t = otsu(Float32Array.from([...Array(100).fill(30), ...Array(100).fill(200)]));
  assert.ok(t > 30 && t < 200);
});
