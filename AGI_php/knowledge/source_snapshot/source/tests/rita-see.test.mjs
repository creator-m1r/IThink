// Зрение Риты, этап Ф4 (Rita/docs/26-VISION.md): изображение → сцена из объектов с признаками и отношениями.
// Запуск: node --test Rita/tests/rita-see.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { seeScene, hsv } from '../js/rita-see.mjs';

const hasPhp = spawnSync('php', ['-v']).status === 0;

function canvas(w, h, bg = [255, 255, 255]) {
  const data = new Uint8ClampedArray(w * h * 4);
  for (let i = 0; i < w * h; i++) data.set([...bg, 255], i * 4);
  const put = (x, y, c) => { if (x >= 0 && y >= 0 && x < w && y < h) data.set(c, (y * w + x) * 4); };
  return {
    width: w, height: h, data,
    disk(cx, cy, r, c, r0 = 0) { for (let y = cy - r; y <= cy + r; y++) for (let x = cx - r; x <= cx + r; x++) { const d = Math.hypot(x - cx, y - cy); if (d <= r && d >= r0) put(x, y, c); } return this; },
    rect(x0, y0, ww, hh, c) { for (let y = y0; y < y0 + hh; y++) for (let x = x0; x < x0 + ww; x++) put(x, y, c); return this; },
    tri(ax, ay, bx, by, cx, cy, c) {
      const s = (px, py, x1, y1, x2, y2) => (px - x2) * (y1 - y2) - (x1 - x2) * (py - y2);
      for (let y = Math.min(ay, by, cy); y <= Math.max(ay, by, cy); y++) for (let x = Math.min(ax, bx, cx); x <= Math.max(ax, bx, cx); x++) {
        const d1 = s(x, y, ax, ay, bx, by), d2 = s(x, y, bx, by, cx, cy), d3 = s(x, y, cx, cy, ax, ay);
        if (!((d1 < 0 || d2 < 0 || d3 < 0) && (d1 > 0 || d2 > 0 || d3 > 0))) put(x, y, c);
      }
      return this;
    },
  };
}

test('сцена: объекты по цвету, признаки формы, отверстие кольца, углы треугольника', () => {
  const img = canvas(800, 600).disk(130, 140, 80, [220, 30, 30]).rect(320, 60, 300, 200, [30, 60, 200]).disk(470, 160, 40, [240, 220, 40])
    .tri(100, 520, 260, 520, 180, 360, [40, 170, 60]).disk(560, 440, 90, [20, 20, 20], 55);
  const s = seeScene(img, { refSize: 300 });
  assert.equal(s.format, 'rita-vision-scene/1');
  assert.equal(s.objects.length, 5, JSON.stringify(s.objects.map((o) => o.box)));
  const byHue = (lo, hi, minS = 40) => s.objects.find((o) => o.color.s >= minS && o.color.h >= lo && o.color.h < hi);
  const red = s.objects.find((o) => o.color.s >= 40 && (o.color.h < 15 || o.color.h >= 345)), blue = byHue(200, 260), yellow = byHue(45, 70), green = byHue(90, 160);
  const ring = s.objects.find((o) => o.color.v < 20);
  assert.ok(red.circularity >= 0.9 && red.aspect <= 1.1, 'круг — круглый');
  assert.equal(blue.corners, 4); assert.ok(blue.extent >= 0.95, 'прямоугольник заполняет рамку');
  assert.equal(green.corners, 3, 'у треугольника три угла');
  assert.equal(ring.holes, 1, 'у кольца отверстие');
  assert.deepEqual(blue.size, { w: 300, h: 200, unit: 'mm' }, 'масштаб по известному размеру самого большого');
  const has = (a, rel, b) => s.relations.some((r) => r.a === a.id && r.rel === rel && r.b === b.id);
  assert.ok(has(yellow, 'in', blue), 'жёлтый круг внутри синего прямоугольника');
  assert.ok(has(red, 'left', blue), 'красный круг слева от синего прямоугольника');
  assert.ok(s.stats.ms < 1500, `быстро: ${s.stats.ms} мс`);
});

test('отношение «на»: предмет стоит на полке; обводка края не становится объектом', () => {
  const img = canvas(640, 480).rect(60, 330, 520, 60, [120, 80, 40]).rect(200, 290, 80, 40, [40, 170, 60]);
  const s = seeScene(img);
  assert.equal(s.objects.length, 2);
  const [shelf, box] = [s.objects.find((o) => o.color.h < 45), s.objects.find((o) => o.color.h > 90)];
  assert.ok(s.relations.some((r) => r.a === box.id && r.rel === 'on' && r.b === shelf.id), JSON.stringify(s.relations));
  assert.ok(shelf.aspect > 6, 'полка вытянута');
});

test('пустой кадр — ни одного объекта; HSV — точно', () => {
  assert.equal(seeScene(canvas(200, 150)).objects.length, 0);
  assert.deepEqual(hsv(255, 0, 0), { h: 0, s: 100, v: 100 });
  assert.deepEqual(hsv(0, 0, 255), { h: 240, s: 100, v: 100 });
});

test('мышление над увиденным: что на изображении, размеры, на что похоже, где что', { skip: !hasPhp }, () => {
  // Синий прямоугольник 240 × 160 мм (масштаб по известному размеру), в нём жёлтый круг; слева — красный круг.
  const img = canvas(800, 600).disk(130, 160, 60, [220, 30, 30]).rect(320, 60, 360, 240, [30, 60, 200]).disk(500, 180, 50, [240, 220, 40]);
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-see-'));
  try {
    const scene = path.join(dir, 'scene.json'), db = path.join(dir, 'brain.sqlite');
    writeFileSync(scene, JSON.stringify(seeScene(img, { refSize: 240 })));
    const run = (text, extra = []) => execFileSync('php', ['Rita/tools/rita-chat.php', `--db=${db}`, '--session=see', '--time=14:00', ...extra, text],
      { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } }).trim().replace(/^Рита: /, '');
    const a = JSON.parse(run('Что на изображении?', ['--json', `--vision=${scene}`]));
    assert.equal(a.query, 'see');
    assert.deepEqual(a.defects, [], 'все формы узнаются обратным разбором');
    assert.match(a.reply, /^На изображении — синий прямоугольник, красный круг и жёлтый круг\./);
    assert.match(a.reply, /Самое большое — синий прямоугольник: 240 × 1[56]\d мм\./, 'размер в мм по масштабу');
    assert.match(a.reply, /По размеру красный круг похож на яблоко\./, 'круг 80 мм — как яблоко (rita_typical_size)');
    assert.match(a.reply, /Жёлтый круг — внутри синего прямоугольника\./);
    assert.match(a.reply, /Красный круг — слева от синего прямоугольника\./);
    // Объекты кадра — в сцене смысла: одинаковые по форме различает цвет.
    assert.equal(run('Где жёлтый круг?'), 'Жёлтый круг — внутри синего прямоугольника.');
    assert.equal(run('Где красный круг?'), 'Красный круг — слева от синего прямоугольника.');
    assert.equal(run('Что в синем прямоугольнике?'), 'В синем прямоугольнике — жёлтый круг.');
    // Пустой кадр — так и сказано.
    writeFileSync(scene, JSON.stringify(seeScene(canvas(200, 150))));
    assert.match(run('Что на картинке?', [`--vision=${scene}`]), /^На изображении я не вижу отдельных предметов/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
