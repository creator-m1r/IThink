// Растр Риты (Rita/js/rita-raster.mjs): пороги Оцу и Сауволы на неровном фоне, связные области и дырки,
// наклон строк, утончение, площадная плотность. Числа — против ручного расчёта.
import test from 'node:test';
import assert from 'node:assert/strict';
import {
  toGray, otsu, binarize, components, projection, rotate, estimateSkew, deskew, crop, density, holes,
  dilate, erode, skeleton, blank, drawLine, drawCircle, fillRect, toRgba, fromGrayToRgba, addNoise, blurGray,
} from '../../Rita/js/rita-raster.mjs';

/** Серое изображение W×H: value(x, y) → 0…255. */
function gray(W, H, value) {
  const g = new Uint8Array(W * H);
  for (let y = 0; y < H; y++) for (let x = 0; x < W; x++) g[y * W + x] = value(x, y);
  return { width: W, height: H, gray: g };
}
const variance = (a) => {
  let m = 0;
  for (const v of a) m += v;
  m /= a.length;
  let s = 0;
  for (const v of a) s += (v - m) * (v - m);
  return s / a.length;
};
const inRect = (r, x, y) => x >= r.x && x < r.x + r.w && y >= r.y && y < r.y + r.h;

test('toGray: яркость 0.299R+0.587G+0.114B, прозрачное — белое', () => {
  const data = new Uint8ClampedArray([255, 0, 0, 255, 0, 255, 0, 255, 0, 0, 255, 255, 0, 0, 0, 0]);
  const g = toGray({ width: 2, height: 2, data });
  assert.deepEqual([...g.gray], [76, 150, 29, 255]); // 0.299·255≈76,25; 0.587·255≈149,7; 0.114·255≈29,1
});

test('Оцу на двух уровнях 40 и 200: порог между ними, тёмное — краска', () => {
  const img = gray(100, 60, (x) => (x < 50 ? 40 : 200));
  const t = otsu(img);
  assert.ok(t > 40 && t < 200, `порог ${t}`);
  const b = binarize(img);
  assert.ok(b.threshold > 40 && b.threshold < 200);
  for (let y = 0; y < 60; y++) for (let x = 0; x < 100; x++) assert.equal(b.bits[y * 100 + x], x < 50 ? 1 : 0);
});

test('Саувола на плавном фоне 120…250: все прямоугольники найдены, фон чист; Оцу ошибается', () => {
  const W = 500, H = 300;
  const rects = [70, 190, 310, 430].map((cx) => ({ x: cx - 4, y: 80, w: 8, h: 140 }));
  const img = gray(W, H, (x, y) => (rects.some((r) => inRect(r, x, y)) ? 30 : 120 + (130 * x) / (W - 1)));
  const sauvola = binarize(img, { method: 'sauvola', window: 25, k: 0.34 });
  for (const r of rects) {
    let paint = 0;
    for (let y = r.y; y < r.y + r.h; y++) for (let x = r.x; x < r.x + r.w; x++) paint += sauvola.bits[y * W + x];
    assert.ok(paint / (r.w * r.h) > 0.95, `прямоугольник ${r.x}: краски ${paint}/${r.w * r.h}`);
  }
  let bg = 0, falsePaint = 0;
  for (let y = 0; y < H; y++) for (let x = 0; x < W; x++) {
    if (rects.some((r) => inRect(r, x, y))) continue;
    bg++;
    if (sauvola.bits[y * W + x]) falsePaint++;
  }
  assert.ok(falsePaint / bg < 0.01, `ложная краска Сауволы ${(100 * falsePaint / bg).toFixed(2)} %`);
  // Глобальный порог Оцу режет градиент: левая часть фона темнее порога.
  const global = binarize(img);
  let otsuFalse = 0;
  for (let y = 0; y < H; y++) for (let x = 0; x < W; x++) {
    if (!rects.some((r) => inRect(r, x, y)) && global.bits[y * W + x]) otsuFalse++;
  }
  assert.ok(otsuFalse / bg > 0.05, `ложная краска Оцу ${(100 * otsuFalse / bg).toFixed(2)} %`);
  assert.ok(otsuFalse > falsePaint, 'Оцу должно быть заметно хуже Сауволы');
});

test('components: три прямоугольника и кольцо — четыре области, площади и дырка', () => {
  const bin = blank(200, 160);
  fillRect(bin, 10, 10, 30, 20);
  fillRect(bin, 60, 10, 20, 20);
  fillRect(bin, 120, 100, 40, 30);
  drawCircle(bin, 165, 60, 25, 3);
  const { items, labels } = components(bin);
  assert.equal(items.length, 4);
  assert.deepEqual([items[0].area, items[1].area, items[3].area], [600, 400, 1200]);
  assert.equal(items[2].id, 3);
  assert.deepEqual([items[0].x, items[0].y, items[0].w, items[0].h], [10, 10, 30, 20]);
  assert.equal(labels[10 * 200 + 10], 1);
  assert.equal(labels[5 * 200 + 5], 0);
  // Кольцо: площадь близка к длине окружности × толщину.
  const ring = items[2];
  assert.ok(ring, 'кольцо найдено');
  const expected = 2 * Math.PI * 25 * 3;
  assert.ok(Math.abs(ring.area - expected) / expected < 0.1, `площадь кольца ${ring.area} ≈ ${expected.toFixed(0)}`);
  assert.equal(holes(bin, { x: ring.x, y: ring.y, w: ring.w, h: ring.h }), 1);
});

test('holes: фигура из двух колец с перемычкой — две дырки', () => {
  const bin = blank(180, 100);
  drawCircle(bin, 40, 50, 22, 3);
  drawCircle(bin, 90, 50, 22, 3);
  drawLine(bin, 62, 50, 68, 50, 1);
  const { items } = components(bin);
  assert.equal(items.length, 1, 'кольца и перемычка — одна область');
  assert.equal(holes(bin, { x: items[0].x, y: items[0].y, w: items[0].w, h: items[0].h }), 2);
});

test('estimateSkew/deskew: строки, повёрнутые на 2,5°, выравниваются', () => {
  const bin = blank(400, 300);
  for (let i = 0; i < 8; i++) fillRect(bin, 80, 35 + i * 28, 240, 10);
  const tilted = rotate(bin, 2.5);
  const angle = estimateSkew(tilted);
  assert.ok(Math.abs(angle - 2.5) <= 0.2, `оценка ${angle}`);
  const before = variance(projection(tilted, 'y'));
  const fixed = deskew(tilted);
  const after = variance(projection({ width: 400, height: 300, bits: fixed.bits }, 'y'));
  assert.ok(Math.abs(fixed.angle - 2.5) <= 0.2, `угол выравнивания ${fixed.angle}`);
  assert.ok(after > before, `дисперсия после ${after.toFixed(1)} > до ${before.toFixed(1)}`);
});

test('skeleton: линия толщиной 7 px длиной 100 → толщина 1, длина 90…102', () => {
  const bin = blank(160, 100);
  drawLine(bin, 20, 50, 119, 50, 7);
  const sk = skeleton(bin);
  for (let x = 50; x <= 80; x++) {
    let n = 0;
    for (let y = 0; y < 100; y++) n += sk.bits[y * 160 + x];
    assert.ok(n >= 1 && n <= 2, `столбец ${x}: ${n} px`);
  }
  let lo = 160, hi = -1;
  for (let y = 0; y < 100; y++) for (let x = 0; x < 160; x++) if (sk.bits[y * 160 + x]) { lo = Math.min(lo, x); hi = Math.max(hi, x); }
  assert.ok(hi - lo + 1 >= 90 && hi - lo + 1 <= 102, `длина ${hi - lo + 1}`);
});

test('density: квадрат на левой половине в сетке 2×1 → [1, 0]', () => {
  const bin = blank(100, 50);
  fillRect(bin, 0, 0, 50, 50);
  const d = density(bin, { x: 0, y: 0, w: 100, h: 50 }, 2, 1);
  assert.ok(Math.abs(d[0] - 1) < 1e-6, `левая ${d[0]}`);
  assert.ok(Math.abs(d[1]) < 1e-6, `правая ${d[1]}`);
  // Дробные границы ячеек: ширина 100 на 3 ячейки (33,3 px), краска — x < 50.
  const d2 = density(bin, { x: 0, y: 0, w: 100, h: 50 }, 3, 1);
  assert.ok(Math.abs(d2[0] - 1) < 1e-6, `ячейка 0: ${d2[0]}`);
  assert.ok(Math.abs(d2[1] - (50 - 100 / 3) / (100 / 3)) < 1e-6, `ячейка 1: ${d2[1]}`);
  assert.ok(Math.abs(d2[2]) < 1e-6, `ячейка 2: ${d2[2]}`);
});

test('crop, projection, dilate/erode, toRgba, addNoise, blurGray — рабочие примитивы', () => {
  const bin = blank(50, 40);
  fillRect(bin, 10, 10, 5, 5);
  const c = crop(bin, { x: 8, y: 8, w: 10, h: 10 });
  assert.equal(c.width, 10);
  assert.equal(c.bits[2 * 10 + 2], 1);
  assert.deepEqual([...projection(bin, 'x')].slice(10, 15), [5, 5, 5, 5, 5]);
  assert.equal(projection(bin, 'x')[0], 0);
  const d = dilate(bin, 1);
  assert.equal(d.bits[9 * 50 + 9], 1);
  assert.equal(erode(d, 1).bits[9 * 50 + 9], 0);
  const rgba = toRgba(bin);
  assert.deepEqual([...rgba.data.slice((12 * 50 + 12) * 4, (12 * 50 + 12) * 4 + 4)], [0, 0, 0, 255]);
  assert.deepEqual([...fromGrayToRgba({ width: 1, height: 1, gray: new Uint8Array([200]) }).data], [200, 200, 200, 255]);
  const g = gray(40, 30, () => 128);
  const noisy = addNoise(g, { amount: 0.1, seed: 7 }), noisy2 = addNoise(g, { amount: 0.1, seed: 7 });
  let diff = 0;
  for (let i = 0; i < 1200; i++) if (noisy.gray[i] !== 128) diff++;
  assert.deepEqual(noisy.gray, noisy2.gray, 'seed повторяет шум');
  assert.ok(diff > 60 && diff < 180, `шума ${diff}/1200`);
  const soft = blurGray(gray(20, 1, (x) => (x < 10 ? 0 : 255)), 2);
  assert.ok(soft.gray[10] > 0 && soft.gray[10] < 255, 'граница размыта');
});

test('skeleton: кольцо и прямоугольник без ступенек, крест — одна развилка', () => {
  const stat = (sk) => {
    let n = 0, over = 0, ends = 0;
    for (let y = 1; y < sk.height - 1; y++) for (let x = 1; x < sk.width - 1; x++) {
      if (!sk.bits[y * sk.width + x]) continue;
      n++;
      let k = 0;
      for (let dy = -1; dy <= 1; dy++) for (let dx = -1; dx <= 1; dx++) if ((dx || dy) && sk.bits[(y + dy) * sk.width + x + dx]) k++;
      if (k > 2) over++;
      if (k === 1) ends++;
    }
    return { n, over, ends };
  };
  const ring = blank(200, 200); drawCircle(ring, 100, 100, 60, 7);
  const sr = skeleton(ring), cr = stat(sr);
  assert.ok(cr.n >= 330 && cr.n <= 400, `длина кольца ${cr.n} ≈ 2πr`);
  assert.equal(cr.over, 0, 'у кольца нет точек с более чем двумя соседями');
  assert.equal(cr.ends, 0, 'кольцо замкнуто');
  assert.equal(holes(sr, { x: 0, y: 0, w: 200, h: 200 }), 1);
  const rect = blank(300, 200);
  for (const [a, b, c, d] of [[50, 50, 250, 50], [250, 50, 250, 150], [250, 150, 50, 150], [50, 150, 50, 50]]) drawLine(rect, a, b, c, d, 3);
  const crc = stat(skeleton(rect));
  assert.equal(crc.over, 0, 'у прямоугольника углы без ступенек');
  assert.equal(crc.ends, 0);
  const cross = blank(200, 200);
  drawLine(cross, 20, 100, 180, 100, 3); drawLine(cross, 100, 20, 100, 180, 3);
  const ccr = stat(skeleton(cross));
  assert.equal(ccr.ends, 4, 'у креста четыре конца');
  // Плюс при 8-соседстве: центр и четыре соседа видят перекладину по диагонали — минимум 5 узлов одной развилки.
  assert.ok(ccr.over >= 1 && ccr.over <= 5, `одна развилка, точек ${ccr.over}`);
});
