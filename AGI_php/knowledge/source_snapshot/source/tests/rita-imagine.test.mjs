// Воображение Риты (Rita/docs/30-IMAGINATION.md, D-230m): образ реплики — каркасы по роду, части каркаса из картины мира,
// движение по глаголу, взаимодействие, связи и такты мысли; руки — чистые функции сцены (без WebGL).
// Запуск: node --test Rita/tests/rita-imagine.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { buildPart, layoutScene, poseAt, schedule } from '../js/rita-imagine.mjs';

const hasPhp = spawnSync('php', ['-v']).status === 0;
const CHAT = 'Rita/tools/rita-chat.php';

function session(name) {
  const dir = mkdtempSync(path.join(tmpdir(), `rita-imagine-${name}-`));
  const db = path.join(dir, 'brain.sqlite');
  const run = (text) => execFileSync('php', [CHAT, `--db=${db}`, `--session=${name}`, '--time=14:00', '--json', text],
    { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
  return { json: (text) => JSON.parse(run(text)), db, done: () => rmSync(dir, { recursive: true, force: true }) };
}

test('погоня: каркасы по роду, лапы из картины мира, убегает тот, кого ловят, связь между образами', { skip: !hasPhp }, () => {
  const s = session('chase');
  try {
    const r = s.json('Кошка ловит мышь');
    const img = r.imagine;
    assert.equal(img.format, 'rita-imagine/1');
    const [cat, mouse] = img.objects;
    assert.equal(cat.concept, 'obj:cat');
    assert.equal(cat.frame, 'quadruped', 'кошка берёт каркас рода «животное»');
    assert.ok(cat.parts.some((p) => p.part === 'лапа' && p.known), 'лапы каркаса связаны с has_part кошки');
    assert.equal(mouse.concept, 'obj:mouse');
    assert.ok(mouse.size[0] < cat.size[0], 'мышь меньше кошки: типичный размер');
    assert.deepEqual(img.motions.map((m) => m.motion), ['chase', 'flee']);
    assert.equal(img.motions[1].how, 'run');
    assert.ok(img.links.some((l) => l.rel === 'act' && l.label === 'ловить' && l.from === cat.id && l.to_obj === mouse.id));
    assert.ok(img.links.some((l) => l.rel === 'has_part' && l.name === 'лапа' && Number.isInteger(l.part)), 'связь «часть» ведёт к части каркаса');
    assert.equal(img.beats[0].t, 'hear');
    assert.equal(img.beats.at(-1).t, 'say');
    assert.equal(img.beats.at(-1).text, r.reply, 'последний такт — ответ: воображение догоняет мысль');
    assert.ok(img.beats.some((b) => b.t === 'claim' && b.links.length), 'утверждение подсвечивает связи-доказательства');
  } finally { s.done(); }
});

test('за кем гонятся, убегает так, как умеет: птица улетает', { skip: !hasPhp }, () => {
  const s = session('flee');
  try {
    const img = s.json('Кошка бежит за птицей').imagine;
    assert.deepEqual(img.motions.map((m) => [m.motion, m.how ?? null]), [['chase', null], ['flee', 'fly']]);
  } finally { s.done(); }
});

test('солнце зашло: шар с лучами в небе опускается за край земли', { skip: !hasPhp }, () => {
  const s = session('sun');
  try {
    const img = s.json('Солнце зашло').imagine;
    assert.equal(img.objects[0].concept, 'obj:sun');
    assert.equal(img.objects[0].frame, 'star');
    assert.equal(img.objects[0].place, 'sky');
    assert.equal(img.motions[0].motion, 'set');
  } finally { s.done(); }
});

test('«представь»: ответ о представленном, стая, пробелы картины мира, абстрактное не представляется', { skip: !hasPhp }, () => {
  const s = session('cue');
  try {
    const a = s.json('Представь, что кошка умеет летать');
    assert.equal(a.query, 'imagine');
    assert.match(a.reply, /^Представляю: кошка летает\./);
    assert.deepEqual(a.defects, []);
    assert.equal(a.imagine.motions[0].motion, 'fly', '«умеет летать» — движение у инфинитива');
    const b = s.json('Птицы летают').imagine;
    assert.equal(b.objects[0].count, 3, 'множественное — стая');
    assert.ok(b.gaps.includes('крыло'), 'суть птицы говорит о крыльях, а has_part нет — пробел знания');
    const c = s.json('Что такое дружба?');
    assert.equal(c.imagine, null, 'у абстрактного нет каркаса');
  } finally { s.done(); }
});

test('данные воображения: каркас у каждой строки, части — понятия картины мира', { skip: !hasPhp }, () => {
  const s = session('data');
  try {
    s.json('Привет');
    const code = `require 'Rita/brain/infra/RitaMemory.php'; $m = RitaMemory::open('${s.db}');
      $bad = $m->rows("SELECT w.concept FROM rita_wireframe w WHERE NOT EXISTS (SELECT 1 FROM rita_wireframe_part p WHERE p.frame = w.frame) OR NOT EXISTS (SELECT 1 FROM rita_concept c WHERE c.id = w.concept)");
      $bad2 = $m->rows("SELECT p.frame, p.n FROM rita_wireframe_part p WHERE p.concept <> '' AND NOT EXISTS (SELECT 1 FROM rita_concept c WHERE c.id = p.concept)");
      echo json_encode([$bad, $bad2]);`;
    const [bad, bad2] = JSON.parse(execFileSync('php', ['-r', code], { encoding: 'utf8' }));
    assert.deepEqual(bad, [], 'каждый каркас понятия существует и имеет части');
    assert.deepEqual(bad2, [], 'каждая часть каркаса указывает на понятие картины мира');
  } finally { s.done(); }
});

/* Руки: чистые функции сцены. */

const PRIMS = ['box', 'ell', 'cyl', 'cylx', 'cone', 'conex', 'disc', 'seg', 'tri', 'fin', 'rays', 'roof', 'chain'];

test('каркас части: каждая фигура даёт отрезки без NaN, сустав вращает от своей точки', () => {
  for (const prim of PRIMS) {
    const pieces = buildPart({ prim, c: [0.2, 0.5, 0.1], s: [0.3, 0.4, 0.5], joint: prim === 'box' ? 'leg_a' : '' }, [1, 2, 0.5]);
    assert.ok(pieces.length >= 1, prim);
    for (const p of pieces) {
      assert.ok(p.wire.p.length >= 6 && p.wire.p.length % 6 === 0, `${prim}: отрезки`);
      assert.ok(p.wire.p.every(Number.isFinite), `${prim}: числа`);
    }
  }
  const [leg] = buildPart({ prim: 'box', c: [0, 0.2, 0], s: [0.1, 0.4, 0.1], joint: 'leg_a' }, [1, 1, 1]);
  assert.deepEqual(leg.pivot.map((v) => +v.toFixed(6)), [0, 0.4, 0], 'лапа вращается от плеча');
  assert.equal(buildPart({ prim: 'chain', c: [0, 0.5, 0], s: [1, 0.9, 0.9], joint: 'wave' }, [1, 0.1, 0.1]).length, 10, 'змея — звенья');
});

const obj = (id, size, place = 'ground', extra = {}) => ({ id, size, place, count: 1, parts: [], ...extra });

test('расстановка: «на» — сверху, небо — далеко и высоко, погоня — убегающий впереди', () => {
  const on = layoutScene({ objects: [obj('o1', [450, 200, 250], 'ground', { rel: { to: 'o2', how: 'on' } }), obj('o2', [1200, 800, 750])], motions: [] });
  assert.equal(on.get('o1').base[1], 0.75, 'кошка на столешнице');
  assert.equal(on.get('o1').base[0], on.get('o2').base[0]);
  const sky = layoutScene({ objects: [obj('o1', [3000, 3000, 3000], 'sky')], motions: [] });
  assert.ok(sky.get('o1').base[1] > 2 && sky.get('o1').base[2] < -2);
  const chase = layoutScene({ objects: [obj('o1', [450, 200, 250]), obj('o2', [100, 40, 50])], motions: [{ obj: 'o1', motion: 'chase', target: 'o2' }, { obj: 'o2', motion: 'flee', target: 'o1', how: 'run' }] });
  assert.ok(chase.get('o2').base[0] > chase.get('o1').base[0]);
});

test('позы: повторяемы, погоня сокращает расстояние, закат опускает и «теплит» солнце, полёт — в воздухе', () => {
  const sc = { objects: [obj('o1', [450, 200, 250]), obj('o2', [100, 40, 50])], motions: [{ obj: 'o1', motion: 'chase', target: 'o2' }, { obj: 'o2', motion: 'flee', target: 'o1', how: 'run' }] };
  const lay = layoutScene(sc);
  assert.deepEqual(poseAt(sc, lay, 'o1', 1.3), poseAt(sc, lay, 'o1', 1.3), 'тот же момент — та же поза');
  const gap = (t) => poseAt(sc, lay, 'o2', t).pos[0] - poseAt(sc, lay, 'o1', t).pos[0];
  assert.ok(gap(5) < gap(0.1), 'догоняет');
  assert.ok(Math.abs(poseAt(sc, lay, 'o1', 0.3).joints.leg_a) > 0, 'лапы шагают');
  const sun = { objects: [obj('o1', [3000, 3000, 3000], 'sky')], motions: [{ obj: 'o1', motion: 'set', target: null }] };
  const sl = layoutScene(sun);
  const early = poseAt(sun, sl, 'o1', 0.5), late = poseAt(sun, sl, 'o1', 7.5);
  assert.ok(late.pos[1] < early.pos[1] && late.pos[1] < 0, 'зашло за горизонт');
  assert.ok(late.warm > early.warm, 'краснеет к закату');
  const fly = { objects: [obj('o1', [450, 200, 250])], motions: [{ obj: 'o1', motion: 'fly', target: null }] };
  assert.ok(poseAt(fly, layoutScene(fly), 'o1', 2).pos[1] > 0.3, 'в воздухе');
  assert.equal(poseAt(fly, layoutScene(fly), 'o1', null).pos[1], 0, 'до такта движения — на месте');
});

test('такты: темп человека, при отставании — быстрее, но не мгновенно', () => {
  const beats = [{ t: 'hear' }, { t: 'see' }, { t: 'link' }, { t: 'say' }];
  const calm = schedule(beats), hurry = schedule(beats, 3);
  assert.equal(calm[0].at, 0);
  assert.ok(calm.at(-1).at > 2000, 'мысль за миллисекунды — воображение за секунды');
  assert.ok(hurry.at(-1).at < calm.at(-1).at, 'очередь образов — догоняет быстрее');
  assert.ok(hurry.every((s) => s.dur >= 150), 'каждый такт успевает быть замечен');
});

/* Взгляд воображения и сверка с увиденным (D-231m). */

test('силуэт каждого каркаса — один цельный предмет для зрения; подписи силуэтов не устарели', { skip: !hasPhp }, async () => {
  const { loadFrames } = await import('../tools/imagine-signs.mjs');
  const { silhouetteImage, VIEWS } = await import('../js/rita-imagine-sight.mjs');
  const { seeScene } = await import('../js/rita-see.mjs');
  const { frames, parts } = loadFrames();
  for (const f of frames) {
    const ps = parts.filter((p) => p.frame === f.frame).map((p) => ({ part: p.part, prim: p.prim, c: [+p.cx, +p.cy, +p.cz], s: [+p.sx, +p.sy, +p.sz], joint: p.joint }));
    for (const view of VIEWS) {
      const n = seeScene(silhouetteImage(ps, [+f.length, +f.width, +f.height], view, 200)).objects.length;
      assert.equal(n, 1, `${f.concept} (${f.frame}) ${view}: части каркаса соприкасаются — силуэт цельный`);
    }
  }
  assert.equal(spawnSync('node', ['Rita/tools/imagine-signs.mjs', '--check']).status, 0, 'node Rita/tools/imagine-signs.mjs — пересчитать подписи');
});

test('сверка: «на снимке кошка?» по силуэту образа; другой образ, если он подходит явно лучше', { skip: !hasPhp }, async () => {
  const { loadFrames } = await import('../tools/imagine-signs.mjs');
  const { silhouetteImage } = await import('../js/rita-imagine-sight.mjs');
  const { seeScene } = await import('../js/rita-see.mjs');
  const { writeFileSync } = await import('node:fs');
  const { frames, parts } = loadFrames();
  const s = session('recognize');
  try {
    const shot = (concept, view, size) => {
      const f = frames.find((x) => x.concept === concept);
      const ps = parts.filter((p) => p.frame === f.frame).map((p) => ({ part: p.part, prim: p.prim, c: [+p.cx, +p.cy, +p.cz], s: [+p.sx, +p.sy, +p.sz], joint: p.joint }));
      const file = path.join(path.dirname(s.db), `${concept.slice(4)}-${view}.json`);
      writeFileSync(file, JSON.stringify(seeScene(silhouetteImage(ps, size ?? [+f.length, +f.width, +f.height], view, 220))));
      return file;
    };
    const ask = (file, text) => JSON.parse(execFileSync('php', [CHAT, `--db=${s.db}`, `--session=r${Math.random()}`, '--time=14:00', '--json', `--vision=${file}`, text],
      { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(path.dirname(s.db), 'memory') } }));
    const cat = ask(shot('obj:animal', 'side', [450, 200, 250]), 'На снимке кошка?');
    assert.equal(cat.query, 'see_check');
    assert.match(cat.reply, /^Похоже на кошку: силуэт совпадает с моим образом на \d+ %\.$/);
    assert.deepEqual(cat.defects, []);
    const bird = ask(shot('obj:bird', 'side'), 'На снимке кошка?');
    assert.match(bird.reply, /^Не похоже на кошку: .* Больше похоже на птицу — \d+ %\.$/, 'птица не кошка, хоть и четвероногое по общему силуэту близко');
    assert.match(ask(shot('obj:table', 'front'), 'Это стол?').reply, /^Похоже на стол/);
    assert.match(ask(shot('obj:chair', 'side'), 'Это стол?').reply, /Больше похоже на стул/);
    assert.match(ask(shot('obj:bird', 'side'), 'Что на изображении?').reply, /По силуэту .* — как птица: совпадение с моим образом \d+ %\./, 'без вопроса — сложная фигура названа образом');
  } finally { s.done(); }
});

/* Глаз-учитель (D-232m): маски нейросети → контуры → образы в мозге; узнаёт потом Рита сама. */

test('глаз-учитель: маска классов → самая большая область класса, контур в долях рамки, признаки силуэта', async () => {
  const { eyeObjects } = await import('../js/rita-eye.mjs');
  const w = 120, h = 80, cat = new Uint8Array(w * h);
  for (let y = 20; y < 60; y++) for (let x = 10; x < 90; x++) cat[y * w + x] = 8;      // «кошка» — прямоугольник
  for (let y = 5; y < 9; y++) for (let x = 100; x < 104; x++) cat[y * w + x] = 8;      // мелкий шум того же класса
  for (let y = 65; y < 78; y++) for (let x = 95; x < 118; x++) cat[y * w + x] = 5;      // «бутылка»
  const labels = ['background', '', '', '', '', 'bottle', '', '', 'cat'];
  const out = eyeObjects(cat, w, h, labels);
  assert.deepEqual(out.map((o) => o.label), ['cat', 'bottle']);
  const c = out[0];
  assert.deepEqual(c.box, [10, 20, 80, 40], 'рамка — самой большой области, шум отброшен');
  assert.equal(c.aspect, 2);
  assert.ok(c.contour.length >= 4 && c.contour.every(([u, v]) => u >= 0 && u <= 1 && v >= 0 && v <= 1));
  assert.ok(c.features.extent > 0.95 && c.features.corners === 4, 'признаки тем же кодом зрения');
});

test('глаз-учитель учит мозг: класс → понятие, контур — образ понятия; узнаёт потом сама, без сети', { skip: !hasPhp }, async () => {
  const { eyeObjects } = await import('../js/rita-eye.mjs');
  const { seeScene, maskFeatures } = await import('../js/rita-see.mjs');
  const { writeFileSync } = await import('node:fs');
  // «Снимок»: силуэт кошки, который каркас четвероногого не узнаёт (высокий, как сидящая кошка), и незнакомая бутылка.
  const w = 160, h = 160, cls = new Uint8Array(w * h), img = { width: w, height: h, data: new Uint8ClampedArray(w * h * 4).fill(255) };
  const put = (x, y, k) => { cls[y * w + x] = k; if (k === 8) img.data.set([40, 40, 40, 255], (y * w + x) * 4); };
  for (let y = 0; y < h; y++) for (let x = 0; x < w; x++) {
    const body = ((x - 70) / 38) ** 2 + ((y - 105) / 45) ** 2 <= 1, head = ((x - 70) / 26) ** 2 + ((y - 45) / 24) ** 2 <= 1;
    const ear = y >= 14 && y < 30 && (Math.abs(x - 55) < (y - 14) / 2 || Math.abs(x - 85) < (y - 14) / 2);
    if (body || head || ear) put(x, y, 8);
    else if (x >= 140 && x < 150 && y >= 110 && y < 150) put(x, y, 5);
  }
  const eye = { format: 'rita-eye/1', model: 'deeplab_v3', width: w, height: h, objects: eyeObjects(cls, w, h, ['background', '', '', '', '', 'bottle', '', '', 'cat']) };
  const s = session('eye');
  try {
    const dir = path.dirname(s.db);
    const run = (text, scene, sess = 'eye') => JSON.parse(execFileSync('php', [CHAT, `--db=${s.db}`, `--session=${sess}`, '--time=14:00', '--json', ...(scene ? [`--vision=${scene}`] : []), text],
      { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } }));
    const withEye = path.join(dir, 'eye.json');
    writeFileSync(withEye, JSON.stringify({ ...seeScene(img), eye }));
    const a = run('Что на изображении?', withEye);
    assert.match(a.reply, /Глаз-учитель видит на снимке кошку — запомню контур как образ\./);
    assert.match(a.reply, /Ещё он видит то, чего я пока не знаю: «bottle»\./);
    const cat = a.imagine.objects.find((o) => o.concept === 'obj:cat');
    assert.ok(cat?.contour?.points.length >= 3, 'образ увиденного — с настоящим контуром');
    // Другой разговор: «кошка идёт» — образ кошки рисуется увиденным контуром.
    const b = run('Кошка идёт', null, 'eye2');
    assert.ok(b.imagine.objects[0].contour?.points.length >= 3, 'контур запомнен в памяти понятия');
    assert.equal(b.imagine.motions[0].motion, 'walk');
    // Без сети: тот же силуэт, глаза-учителя нет — узнаёт сама по запомненному.
    const plain = path.join(dir, 'plain.json');
    writeFileSync(plain, JSON.stringify(seeScene(img)));
    const c = run('На снимке кошка?', plain, 'eye3');
    assert.match(c.reply, /^Похоже на кошку: силуэт совпадает с моим образом на \d+ %\.$/, 'узнала по увиденному раньше');
    assert.ok(c.claims[0].proof[0].startsWith('rita_contour:obj:cat|'), 'доказательство — запомненный контур, а не каркас');
    void maskFeatures;
  } finally { s.done(); }
});

/* Ядро образов и объём из зрения (D-233m): форма 64 точки, позы, стороны, оболочка, цвет, ключевые кадры. */

test('форма: 64 точки против часовой от верхней; расстояние, перетекание, ключевые позы', async () => {
  const { resample, shapeDistance, morph, keyframe, SHAPE_N } = await import('../js/rita-shape.mjs');
  const sq = resample([[0, 0], [1, 0], [1, 1], [0, 1]]), cw = resample([[0, 1], [1, 1], [1, 0], [0, 0]]);
  assert.equal(sq.length, SHAPE_N);
  assert.deepEqual(sq[0], [0, 1], 'от верхней левой');
  assert.ok(shapeDistance(sq, cw).d < 1e-9, 'обход по часовой приводится к тому же');
  const tall = resample([[0.3, 0], [0.7, 0], [0.7, 1], [0.3, 1]]);
  const d = shapeDistance(sq, tall).d;
  assert.ok(d > 0.1);
  assert.ok(Math.abs(shapeDistance(morph(sq, tall, 0.5), sq).d - d / 2) < 0.02, 'середина перетекания — на полпути');
  assert.deepEqual(keyframe([sq, tall], 0), sq);
  assert.ok(shapeDistance(keyframe([sq, tall], 0.5), tall).d < 1e-6, 'по кругу ключей — через каждый');
});

test('объём из контуров: пересечение сторон, сетка срезов, цвет из текстуры, позы меняют объём', async () => {
  const { visualHull, hullSegments, hullFill } = await import('../js/rita-imagine-hull.mjs');
  const { resample } = await import('../js/rita-shape.mjs');
  const { coreModel, coreSegments } = await import('../js/rita-imagine.mjs');
  const box = resample([[0, 0], [1, 0], [1, 1], [0, 1]]), tri = resample([[0, 0], [1, 0], [0.5, 1]]);
  assert.ok(hullFill(visualHull({ side: box, front: box }, 16)) > 0.95, 'квадрат с двух сторон — куб');
  assert.ok(Math.abs(hullFill(visualHull({ side: tri, front: box }, 24)) - 0.5) < 0.06, 'треугольник сбоку — клин в половину объёма');
  assert.ok(hullSegments(visualHull({ side: tri }, 16), 16, [1, 1, 1]).length > 60);
  const red = Buffer.from(new Uint8Array(4 * 4 * 4).map((_, i) => [200, 40, 30, 255][i % 4])).toString('base64');
  const o = { size: [450, 200, 250], parts: [{ prim: 'ell', c: [0, 0.5, 0], s: [1, 0.8, 1], joint: '' }],
    core: [{ view: 'front', pose: 1, n: 5, shape: tri, aspect: 0.8, palette: ['#c87828'], texture: { w: 4, h: 4, rgba: red } },
      { view: 'front', pose: 2, n: 1, shape: box, aspect: 1, palette: [], texture: null }] };
  const m = coreModel(o, [0.45, 0.25, 0.2]);
  assert.equal(m.main, 'front');
  assert.ok(m.keys.side?.length === 1, 'невиданная сторона — из силуэта каркаса');
  assert.ok(Math.abs(m.dims[2] - 0.25 * 0.8) < 1e-9, 'ширина — по рамке увиденного спереди');
  const a = coreSegments(m, 0), b = coreSegments(m, 0.5);
  assert.notEqual(a.pos.length, b.pos.length, 'поза меняет объём');
  assert.ok(Math.abs(a.col[0] - 200 / 255) < 1e-6 && Math.abs(a.col[1] - 40 / 255) < 1e-6, 'цвет — из текстуры увиденного');
});

test('ядро образов в мозге: стороны снимков, позы копятся, среднее не растёт; пакетный инструмент', { skip: !hasPhp }, async () => {
  const { eyeObjects } = await import('../js/rita-eye.mjs');
  const { writeFileSync } = await import('node:fs');
  const W = 120, H = 120;
  const shot = (inside, name) => {
    const cls = new Uint8Array(W * H), rgba = new Uint8ClampedArray(W * H * 4);
    for (let y = 0; y < H; y++) for (let x = 0; x < W; x++) if (inside(x, y)) { cls[y * W + x] = 8; rgba.set([210, 120, 40, 255], (y * W + x) * 4); }
    return { format: 'rita-eye/1', model: 'deeplab_v3', width: W, height: H, name, objects: eyeObjects(cls, W, H, ['background', '', '', '', '', '', '', '', 'cat'], { rgba }) };
  };
  const sitting = (dx) => (x, y) => ((x - 60 - dx) / 30) ** 2 + ((y - 75) / 40) ** 2 <= 1 || ((x - 60 - dx) / 20) ** 2 + ((y - 30) / 18) ** 2 <= 1;
  const lying = (x, y) => ((x - 60) / 55) ** 2 + ((y - 90) / 18) ** 2 <= 1;
  const s = session('core');
  try {
    const file = path.join(path.dirname(s.db), 'eye.jsonl');
    writeFileSync(file, [shot(sitting(0), 'a'), shot(sitting(3), 'b'), shot(sitting(-2), 'c'), shot(lying, 'd')].map((e) => JSON.stringify(e)).join('\n') + '\n');
    s.json('Привет');
    const out = execFileSync('php', ['Rita/tools/eye-learn.php', file, `--db=${s.db}`], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(path.dirname(s.db), 'memory') } });
    assert.match(out, /Снимков: 4/);
    const poses = [...out.matchAll(/obj:cat\s+(\w+)\s+поза (\d+): (\d+)/g)].map((m) => [m[1], +m[2], +m[3]]);
    assert.equal(poses.length, 2, `две позы: сидит и лежит — ${out}`);
    assert.deepEqual(poses.map((p) => p[2]).sort(), [1, 3], 'три похожих снимка — одна поза, лежачий — своя');
    assert.ok(poses.every(([v]) => ['side', 'front'].includes(v)), 'стороны снимков — сбоку или спереди');
    const img = s.json('Кошка идёт').imagine.objects[0];
    assert.equal(img.core.length, 2);
    assert.ok(img.core[0].n === 3 && img.core[0].shape.length === 64 && img.core[0].palette[0] === '#d27828', 'средняя форма, палитра снимков');
    assert.ok(img.core[0].texture?.w > 0, 'текстура — для цвета модели');
  } finally { s.done(); }
});

/* Реконструкция 3D по снимкам (D-234m): углы сама, вырезание лучами, облако точек, сетка, цвет. */

test('реконструкция: углы неизвестных снимков находит сама, объём близок к настоящему, сетка и цвет', async () => {
  const { reconstruct, silhouetteOf, surfaceMesh, surfacePoints, vertexColors } = await import('../js/rita-reconstruct.mjs');
  const n = 28, S0 = 1.6;
  const animal = (X, Y, Z) => (X / 0.5) ** 2 + ((Y - 0.55) / 0.22) ** 2 + (Z / 0.25) ** 2 <= 1 || ((X - 0.5) / 0.17) ** 2 + ((Y - 0.8) / 0.17) ** 2 + (Z / 0.16) ** 2 <= 1
    || (Y < 0.5 && Math.abs(Math.abs(X) - 0.3) < 0.07 && Math.abs(Math.abs(Z) - 0.13) < 0.07);
  const grid = (k) => { const v = new Uint8Array(n ** 3); for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) if (animal(((x + 0.5) / n - 0.5) * k, (y + 0.5) / n, ((z + 0.5) / n - 0.5) * k)) v[(y * n + z) * n + x] = 1; return v; };
  const truth = grid(S0);
  const yaws = [0, 90, 35, 60];
  const views = yaws.map((d, i) => ({ ...silhouetteOf(truth, n, (d * Math.PI) / 180, 64, S0), yaw: i < 2 ? d : undefined }));
  const iou = (r) => { const t = grid(r.S); let best = 0;
    for (let dx = -4; dx <= 4; dx++) for (let dz = -4; dz <= 4; dz++) { let a = 0, b = 0;
      for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) { const X = x + dx, Z = z + dz; const tv = X >= 0 && Z >= 0 && X < n && Z < n ? t[(y * n + Z) * n + X] : 0, vv = r.vox[(y * n + z) * n + x]; a += tv && vv; b += tv || vv; }
      best = Math.max(best, a / b); }
    return best; };
  const r = reconstruct(views, { n });
  // Тело симметрично слева и справа: θ и −θ (и θ ± 180°) дают тот же силуэт — угол верен с точностью до зеркала.
  const near = (a, b) => [b, -b, 180 - b, 180 + b].some((c) => Math.abs((((a - c) % 360) + 540) % 360 - 180) <= 15);
  assert.ok(near(r.yaws[2], 35) && near(r.yaws[3], 60), `углы: ${r.yaws}`);
  assert.ok(iou(r) > 0.6, `объём близок к настоящему: ${iou(r).toFixed(2)}`);
  const m = surfaceMesh(r.vox, n, r.S);
  assert.ok(m.tri.length / 3 > 1000 && m.pos.every(Number.isFinite), 'полигональная сетка');
  assert.ok(surfacePoints(r.vox, n, r.S).length > 500, 'облако точек на поверхности');
  const tex = { w: 2, h: 2, px: new Uint8Array([10, 200, 30, 255, 10, 200, 30, 255, 10, 200, 30, 255, 10, 200, 30, 255]) };
  const col = vertexColors(m, views.map((v, i) => ({ ...v, yaw: r.yaws[i], texture: tex })), r.vox, n, r.S);
  assert.ok(Math.abs(col[1] - 200 / 255) < 1e-6, 'цвет вершины — из текстуры снимка');
});

test('увиденные снимки с текстурами идут в образ; сцена восстанавливает модель', { skip: !hasPhp }, async () => {
  const { eyeObjects } = await import('../js/rita-eye.mjs');
  const { reconstructModel } = await import('../js/rita-imagine.mjs');
  const { writeFileSync } = await import('node:fs');
  const W = 120, H = 100;
  const shot = (inside, name) => {
    const cls = new Uint8Array(W * H), rgba = new Uint8ClampedArray(W * H * 4);
    for (let y = 0; y < H; y++) for (let x = 0; x < W; x++) if (inside(x, y)) { cls[y * W + x] = 12; rgba.set([230, 220, 200, 255], (y * W + x) * 4); }
    return { format: 'rita-eye/1', model: 'deeplab_v3', width: W, height: H, name, objects: eyeObjects(cls, W, H, ['background', '', '', '', '', '', '', '', '', '', '', '', 'dog'], { rgba }) };
  };
  const body = (cx, rx) => (x, y) => ((x - cx) / rx) ** 2 + ((y - 45) / 22) ** 2 <= 1 || (y >= 60 && y < 95 && (Math.abs(x - cx + rx * 0.6) < 6 || Math.abs(x - cx - rx * 0.6) < 6));
  const s = session('recon');
  try {
    const file = path.join(path.dirname(s.db), 'eye.jsonl');
    writeFileSync(file, [shot(body(60, 50), 'side'), shot(body(60, 22), 'front'), shot(body(60, 38), 'oblique')].map((e) => JSON.stringify(e)).join('\n') + '\n');
    s.json('Привет');
    execFileSync('php', ['Rita/tools/eye-learn.php', file, `--db=${s.db}`], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(path.dirname(s.db), 'memory') } });
    const dog = s.json('Собака идёт').imagine.objects[0];
    assert.equal(dog.seen.length, 3);
    assert.ok(dog.seen.every((x) => x.texture?.w > 0 && x.points.length >= 3), 'контуры с текстурами');
    const rec = reconstructModel(dog);
    assert.ok(rec && rec.mesh.tri.length > 300 && rec.points.length > 300, 'модель восстановлена');
    assert.ok(Math.abs(rec.col[0] - 230 / 255) < 1e-6, 'цвет модели — со снимков');
  } finally { s.done(); }
});

/* Реконструкция по полю расстояний (D-235m): без кирпичей, Таубин без усадки, отбраковка чужой позы, смешение цвета. */

test('поле расстояний: объём не хуже вырезания клетками, поверхность глаже, Таубин не худит, чужая поза отбракована', async () => {
  const R = await import('../js/rita-reconstruct.mjs');
  const S0 = 1.6, nT = 56;
  const animal = (X, Y, Z) => (X / 0.5) ** 2 + ((Y - 0.55) / 0.22) ** 2 + (Z / 0.25) ** 2 <= 1 || ((X - 0.5) / 0.17) ** 2 + ((Y - 0.8) / 0.17) ** 2 + (Z / 0.16) ** 2 <= 1
    || (Y < 0.5 && Math.abs(Math.abs(X) - 0.3) < 0.07 && Math.abs(Math.abs(Z) - 0.13) < 0.07);
  const grid = (n, k, f = animal) => { const v = new Uint8Array(n ** 3); for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) if (f(((x + 0.5) / n - 0.5) * k, (y + 0.5) / n, ((z + 0.5) / n - 0.5) * k)) v[(y * n + z) * n + x] = 1; return v; };
  const truth = grid(nT, S0);
  const iou = (vox, n, S) => { const t = grid(n, S); let best = 0;
    for (let dx = -4; dx <= 4; dx++) for (let dz = -4; dz <= 4; dz++) { let a = 0, b = 0;
      for (let y = 0; y < n; y++) for (let z = 0; z < n; z++) for (let x = 0; x < n; x++) { const X = x + dx, Z = z + dz; const tv = X >= 0 && Z >= 0 && X < n && Z < n ? t[(y * n + Z) * n + X] : 0, vv = vox[(y * n + z) * n + x]; a += tv && vv; b += tv || vv; }
      best = Math.max(best, a / b); }
    return best; };
  const views = [0, 90, 35, 60, 140, 110].map((d, i) => ({ ...R.silhouetteOf(truth, nT, (d * Math.PI) / 180, 96, S0), yaw: i < 2 ? d : undefined }));
  const old = R.reconstruct(views, { n: 32 }), nw = R.reconstructField(views, { n: 40 });
  assert.ok(iou(nw.vox, 40, nw.S) >= iou(old.vox, 32, old.S) - 0.03, `объём: поле ${iou(nw.vox, 40, nw.S).toFixed(2)}, клетки ${iou(old.vox, 32, old.S).toFixed(2)}`);
  const raw = R.fieldMesh(nw.field, 40, nw.S), sm = R.taubin(raw, 12);
  assert.ok(R.roughness(sm) < R.roughness(R.surfaceMesh(old.vox, 32, old.S)), 'поверхность глаже ступенчатой');
  const vol = (m) => { let v = 0; for (let i = 0; i < m.tri.length; i += 3) { const [a, b, c] = [m.tri[i] * 3, m.tri[i + 1] * 3, m.tri[i + 2] * 3], p = m.pos; v += (p[a] * (p[b + 1] * p[c + 2] - p[b + 2] * p[c + 1]) - p[a + 1] * (p[b] * p[c + 2] - p[b + 2] * p[c]) + p[a + 2] * (p[b] * p[c + 1] - p[b + 1] * p[c])) / 6; } return Math.abs(v); };
  assert.ok(Math.abs(vol(sm) / vol(raw) - 1) < 0.03, 'сглаживание Таубина не худит тело');
  // Снимок лежачего тела среди снимков стоящего — другой позы: в отбраковку.
  const lying = (X, Y, Z) => (X / 0.75) ** 2 + ((Y - 0.3) / 0.3) ** 2 + (Z / 0.3) ** 2 <= 1;
  const mixed = R.reconstructField([...views, { ...R.silhouetteOf(grid(nT, S0, lying), nT, 0.5, 96, S0) }], { n: 32 });
  assert.ok(mixed.dropped.includes(views.length), `чужая поза отбракована: ${mixed.dropped}`);
  // Смешение цвета: снимок, который смотрит прямо, весит больше.
  const red = { w: 2, h: 2, px: new Uint8Array(16).map((_, i) => [255, 0, 0, 255][i % 4]) }, blue = { w: 2, h: 2, px: new Uint8Array(16).map((_, i) => [0, 0, 255, 255][i % 4]) };
  const mesh = { pos: new Float32Array([0, 0.5, 0]), nrm: new Float32Array([0, 0, 1]), tri: new Uint32Array() };
  const c = R.blendColors(mesh, [{ yaw: 0, aspect: 1, center: 0, texture: red }, { yaw: 80, aspect: 1, center: 0, texture: blue }]);
  assert.ok(c[0] > 0.9 && c[2] < 0.1, 'вершина, смотрящая на снимок сбоку, — его цвет');
});
