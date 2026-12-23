// Рита — сложные формы (D-31, rita-forms.mjs, Rita/kb/60-forms.sql): сечения (суперэллипс, корпус судна, профиль
// NACA), лофт через станции, команда loft в RCL и в тексте, изделия — автомобиль, самолёт, крыло, лодка, ваза;
// снимок модели без окна (Rita/tools/render.mjs).
import test from 'node:test';
import assert from 'node:assert/strict';
import { sectionPoints, loftSections } from '../../Rita/js/rita-forms.mjs';
import { createRita } from '../../Rita/js/rita.mjs';
import { planWithRita } from '../../Rita/js/rita-pipeline.mjs';
import { renderMeshes, meshesOf, encodePng } from '../../Rita/tools/render.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { kernelOperations } from '../../assets/js/cad/cad-doc.mjs';
import { aiDocument } from '../../assets/js/cad/cad-ai-document.mjs';
import { dryRunPlan } from '../../src/brep/ai/llm.js';

const r1 = createRita(loadSnapshot());
const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
const build = (q) => planWithRita(q, null, { rita: r1, prepare, current: { operations: [], bodies: [] } });
const span = (pts, k) => Math.max(...pts.map((p) => p[k])) - Math.min(...pts.map((p) => p[k]));

test('сечения: суперэллипс, корпус судна, профиль крыла NACA', () => {
  const e = sectionPoints('round', 200, 100, 2, 40);
  assert.ok(Math.abs(span(e, 0) - 200) < 1e-6 && Math.abs(span(e, 1) - 100) < 1e-6);
  const box = sectionPoints('round', 200, 100, 8, 40);
  const mid = (pts) => pts.filter((p) => Math.abs(p[0]) > 80).length;
  assert.ok(mid(box) > mid(e), 'n = 8 — ближе к прямоугольнику');
  const hull = sectionPoints('hull', 300, 120, 2.5, 20);
  assert.ok(Math.max(...hull.map((p) => p[1])) <= 1e-9 && Math.abs(Math.min(...hull.map((p) => p[1])) + 120) < 1e-6, 'палуба — b = 0, днище — на глубине h');
  const naca = sectionPoints('airfoil', 1000, 120, 0, 60);
  assert.ok(Math.abs(span(naca, 0) - 1000) < 1e-6);
  assert.ok(Math.abs(span(naca, 1) - 120) < 3, `толщина 12 %: ${span(naca, 1)}`);
  const top = naca.filter((p) => p[1] > 0), thick = top.reduce((a, p) => (p[1] > a[1] ? p : a));
  assert.ok(thick[0] > 250 && thick[0] < 350, 'наибольшая толщина — около 30 % хорды');
  const cambered = sectionPoints('airfoil', 1000, 120, 4, 60);
  assert.ok(Math.max(...cambered.map((p) => p[1])) > Math.max(...naca.map((p) => p[1])), 'изгиб поднимает спинку');
});

test('станции → сечения лофта по осям; габарит формы', () => {
  const x = loftSections([[0, 100, 50, 0], [300, 200, 100, 20]], { axis: 'x' });
  assert.deepEqual(x.sections[1].origin, [300, 0, 70]);
  assert.deepEqual(x.sections[0].normal, [1, 0, 0]);
  assert.deepEqual(x.box, [[0, -100, 0], [300, 100, 120]]);
  const z = loftSections([[0, 60, 60, 0], [200, 120, 120, 0]], { axis: 'z', at: [10, 0, 0] });
  assert.deepEqual(z.box, [[-50, -60, 0], [70, 60, 200]]);
  const wing = loftSections([[0, 400, 48, 0, 0, 0], [1000, 200, 24, 50, 0, 100]], { axis: 'y', shape: 'airfoil' });
  assert.deepEqual(wing.sections[1].normal, [0, -1, 0]);
  assert.ok(Math.abs(wing.box[1][0] - 400) < 1e-6 && Math.abs(wing.box[0][0]) < 1e-6 && wing.box[1][1] === 1000);
  assert.throws(() => loftSections([[0, 10, 10, 0]]), /два сечения/);
});

test('команда loft: RCL и текст, строится ядром', async () => {
  const one = (t) => r1.format(r1.sort(t).commands);
  assert.equal(one('Обтекатель — форма по сечениям: 0:20:20:0, 150:120:120:0, 400:20:20:50'), 'loft name=обтекатель stations=0:20:20:0;150:120:120:0;400:20:20:50');
  const p = r1.parse('loft name=крыло axis=y shape=airfoil stations=0:300:36:0:2;800:150:18:40:2:60');
  assert.deepEqual(p.errors, []);
  assert.deepEqual(p.commands[0].args.stations, [[0, 300, 36, 0, 2], [800, 150, 18, 40, 2, 60]]);
  assert.equal(r1.format(p.commands), 'loft name=крыло stations=0:300:36:0:2;800:150:18:40:2:60 axis=y shape=airfoil');
  const c = r1.compile(p.commands);
  assert.equal(c.operations[0].operation, 'createLoft');
  assert.equal(c.operations[0].parameters.sections.length, 2);
  const r = await planWithRita('x', async () => 'Обтекатель — форма по сечениям: 0:20:20:0, 150:120:120:0, 400:20:20:50', { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false });
  assert.deepEqual(r.rita.dropped, []);
  assert.equal(r.model.solids.size, 1);
});

test('соосный круглый loft становится точным телом вращения: оболочка и булев вырез сохраняют замкнутую B-Rep', () => {
  const make = (rcl) => {
    const parsed = r1.parse(rcl); assert.deepEqual(parsed.errors, []);
    const comp = r1.compile(parsed.commands); assert.deepEqual(comp.errors, []);
    const checked = kernelOperations(aiDocument(comp.operations)); assert.equal(checked.ok, true, checked.error);
    const result = dryRunPlan(checked.resolved); assert.equal(result.ok, true, result.error);
    return { comp, result };
  };
  const body = 'loft name=vase axis=z shape=round stations=0:100:100:0;200:80:80:0;400:40:40:0';
  const hollow = make(`${body}\nshell body=vase wall=2 open=top`);
  assert.equal(hollow.comp.operations[0].operation, 'createRevolve', 'соосные окружности — точная поверхность вращения');
  assert.equal(hollow.result.model.solids.size, 1);
  const cut = make('loft name=body axis=x shape=round stations=0:100:100:-50;200:150:150:-75;400:80:80:-40\ncylinder name=cutter d=40 h=450 axis=x at=-10,0,0\nsubtract body=body with=cutter');
  assert.equal(cut.comp.operations[0].operation, 'createRevolve');
  assert.equal(cut.result.model.solids.size, 1);
});

test('эллиптический round loft с n=2 строится точной NURBS-оболочкой и допускает булев вырез', () => {
  const rcl = 'loft name=body axis=x shape=round stations=0:100:80:-40;200:150:100:-50;400:80:60:-30 exact\ncylinder name=cutter d=40 h=450 axis=x at=-10,0,0\nsubtract body=body with=cutter';
  const parsed = r1.parse(rcl); assert.deepEqual(parsed.errors, []);
  const comp = r1.compile(parsed.commands); assert.deepEqual(comp.errors, []);
  assert.equal(comp.operations[0].operation, 'createNurbsBody');
  const checked = kernelOperations(aiDocument(comp.operations)); assert.equal(checked.ok, true, checked.error);
  const result = dryRunPlan(checked.resolved); assert.equal(result.ok, true, result.error);
  assert.equal(result.model.solids.size, 1);
});

test('автомобиль: кузов и салон по сечениям, колёса на земле; род — внедорожник выше седана', async () => {
  const car = r1.product('Автомобиль 4500×1800×1450');
  assert.deepEqual(car.commands.map((c) => c.cmd), ['loft', 'loft', 'cylinder']);
  const r = await build('Автомобиль 4500×1800×1450');
  assert.deepEqual(r.rita.dropped, []);
  assert.equal(r.model.solids.size, 6, 'кузов, салон, 4 колеса');
  const bodies = r1.compile(car.commands).bodies;
  const all = bodies.map((b) => b.box);
  assert.ok(Math.abs(Math.max(...all.map((b) => b[1][2])) - 1450) < 1, 'высота — 1450');
  assert.ok(Math.abs(Math.max(...all.map((b) => b[1][0])) - 4500) < 1, 'длина — 4500');
  assert.ok(bodies.filter((b) => /колесо/.test(b.name)).every((b) => Math.abs(b.box[0][2]) < 1e-6), 'колёса стоят на земле');
  const suv = r1.product('Внедорожник');
  assert.deepEqual(suv.chain, ['внедорожник', 'автомобиль']);
  assert.ok(suv.params.H > car.params.H && suv.params.cl > car.params.cl);
  assert.equal(r1.product('Нужна машина для бездорожья').name, 'внедорожник', 'по назначению');
  assert.equal(r1.product('Стиральная машина'), null, '«машина» — не всегда автомобиль');
});

test('самолёт, крыло, лодка, ваза, бутылка, обтекатель — строятся ядром без снятых шагов', async () => {
  for (const [q, n] of [['Самолёт размахом 1400', 5], ['Крыло размахом 1200 с хордой 300', 1], ['Лодка 3600×1300', 1], ['Ваза', 1], ['Бутылка', 1], ['Обтекатель', 1]]) {
    const r = await build(q);
    assert.deepEqual(r.rita.dropped, [], q);
    assert.equal(r.model.solids.size, n, q);
  }
  const w = r1.product('Крыло размахом 1200 с хордой 300');
  assert.deepEqual([w.params.L, w.params.W], [1200, 300]);
});

test('снимок модели без окна: сетка тел → PNG', async () => {
  const r = await build('Ваза');
  const meshes = meshesOf(r.model);
  assert.equal(meshes.length, 1);
  const f = renderMeshes(meshes, { size: 120 });
  let filled = 0; for (let i = 0; i < f.rgb.length; i += 3) if (f.rgb[i] !== 246) filled++;
  assert.ok(filled > 1000, `закрашено ${filled} точек`);
  const png = encodePng(f.w, f.h, f.rgb);
  assert.deepEqual([...png.subarray(0, 4)], [137, 80, 78, 71]);
});

test('изделие по фото: силуэт вида спереди → размеры изделия; масштаб — размер во фразе или на фото', async () => {
  const { photoSketch } = await import('../../Rita/js/rita-photo.mjs');
  // Синтетический снимок: светлый фон, тёмный силуэт 300 × 160 px.
  const W = 400, H = 260, data = new Uint8ClampedArray(W * H * 4).fill(255);
  for (let y = 50; y < 210; y++) for (let x = 50; x < 350; x++) { const i = (y * W + x) * 4; data[i] = data[i + 1] = data[i + 2] = 40; }
  const sk = photoSketch({ width: W, height: H, data });
  assert.ok(sk.ok && !sk.scaled);
  const x = r1.fromPhoto('Стол длиной 1200', sk);
  assert.equal(x.L, 1200);
  assert.ok(Math.abs(x.H - 640) <= 10, `высота по пропорции фото: ${x.H}`);
  assert.equal(x.product.name, 'стол');
  assert.ok(Math.abs(x.product.params.H - x.H) < 1e-6 && x.product.params.L === 1200);
  const scaled = r1.fromPhoto('Шкаф', { ok: true, width: 600, height: 1800, scaled: true, outline: { kind: 'outline' } });
  assert.deepEqual([scaled.product.params.L, scaled.product.params.H], [600, 1800], 'размеры с фото в мм');
  const round = r1.fromPhoto('Ваза', { ok: true, width: 140, height: 260, scaled: true, outline: { kind: 'outline' } });
  assert.deepEqual([round.product.params.D, round.product.params.H], [140, 260]);
  assert.equal(r1.fromPhoto('Непонятная штука', sk), null);
});

test('тор и поворот при создании (К-2, К-3): RCL, текст, ядро', async () => {
  const one = (t) => r1.format(r1.sort(t).commands);
  assert.equal(one('Уплотнение — тор диаметром 100, сечение 8'), 'torus name=уплотнение d=100 s=8');
  assert.equal(one('Спинка — брус 400×20×300 в точке (0, 0, 450) с наклоном 10°'), 'box name=спинка size=400,20,300 at=0,0,450 rot=10');
  const c = r1.compile(r1.parse('torus name=кольцо d=100 s=8\nbox name=спинка size=400,20,300 at=0,0,450 rot=-10').commands);
  assert.equal(c.operations[0].operation, 'createTorus');
  assert.deepEqual(c.bodies[0].box, [[-54, -54, 0], [54, 54, 8]], 'тор лежит на полу');
  assert.equal(c.operations.at(-1).operation, 'createMove');
  assert.ok(c.bodies[1].box[1][1] > 60, 'спинка наклонена назад (верх — к +Y)');
  const r = await planWithRita('x', async () => 'Обод — тор диаметром 600, сечение 40\nСпинка — брус 400×20×300 в точке (0, 0, 450) с наклоном 10°', { rita: r1, prepare, current: { operations: [], bodies: [] }, direct: false });
  assert.deepEqual(r.rita.dropped, []);
  assert.equal(r.model.solids.size, 2);
  assert.deepEqual(r.rita.engineering, [], 'наклонная деталь — не «висит в воздухе»');
});

test('призма и крепёж: шестигранник под ключ, болт М10×50 одним телом, гайка, шайба; правило короткого болта', async () => {
  assert.equal(r1.format(r1.sort('Головка — шестигранник под ключ 16 высотой 6.4').commands), 'prism name=головка s=16 h=6.4');
  const hex = r1.compile(r1.parse('prism name=п s=16 h=6').commands);
  const b = hex.bodies[0].box;
  assert.ok(Math.abs(b[1][1] - b[0][1] - 16) < 1e-6, 'между гранями — 16');
  assert.ok(Math.abs(b[1][0] - b[0][0] - 16 / Math.cos(Math.PI / 6)) < 0.01, 'по вершинам — s / cos 30°');
  const bolt = r1.product('Болт М10×50');
  assert.deepEqual([bolt.params.d, bolt.params.L, bolt.params.s], [10, 50, 16]);
  const r = await build('Болт М10×50');
  assert.equal(r.model.solids.size, 1);
  assert.deepEqual(r.rita.dropped, []);
  for (const q of ['Гайка М8', 'Шайба М12', 'Шестигранная стойка М3×10']) assert.deepEqual((await build(q)).rita.dropped, [], q);
  assert.equal(r1.product('Гайка М8').params.d, 8, 'у крепежа — номинал резьбы, а не отверстие под болт');
  assert.ok(r1.product('Болт М6×5').checks.some((c) => c.id === 'bolt-short'));
});
