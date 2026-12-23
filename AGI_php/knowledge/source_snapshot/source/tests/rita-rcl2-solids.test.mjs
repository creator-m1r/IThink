// RCL-2: разбор машиностроительных элементов, проверка типов, порты граней и разметка metadata.portTag на настоящем
// ядре B-Rep. Проверяются точные значения параметров, имена и геометрия портов, а не только «разобралось».
import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import {
  parseRcl2, parseElement, parseMate, parseDatum, formatElement, validateElement,
  elementPorts, portNames, shaftProfile, faceGeometry, tagFaces, tagElementFaces,
  findFaceByPort, resolvePortRef, matchFace, DEFAULT_TOL,
} from '../js/rita-rcl-v2.mjs';
import { dryRunPlan } from '../../src/brep/ai/llm.js';
import {
  shaftOps, gearOps, pulleyOps, housingOps, flangeOps, gearProfile, machineryOps, machineryPlan, machineryOpsFromRcl,
  MACHINERY_KINDS, STANDARD,
} from '../../assets/js/cad/features/machinery-solids.mjs';
import {
  DESIGN_NORMS_FALLBACK, activeDesignNorms, setDesignNorms, designNormsFromSnapshot, designNormRows,
  keyGrooveDims, loadDesignNorms,
} from '../../assets/js/cad/features/design-norms.mjs';
import {
  weldmentOps, sheetOps, sheetBends, weldmentMembers, parseProfileName, sectionText, WELD_SHEET_KINDS,
} from '../../assets/js/cad/features/weldment-and-sheet.mjs';
import {
  hardwareOps, hardwarePlan, hardwareFromRow, hardwareOpsFromRcl, hardwareSpec, HARDWARE_KINDS,
} from '../../assets/js/cad/features/standard-hardware.mjs';
import { resolveDerived } from '../../assets/js/cad/cad-features-ext.mjs';
import { massProperties, solidBounds } from '../../src/brep/tessellation/exact-mesh.js';

const SHAFT = 'stepped_shaft name=тихоходный_вал axis=x at=0,0,120 steps=40:55;50:62;55:80;50:48;42:75 chamfers=1.6x45 fillets=2.0 keys=1:14x9x45;4:12x8x56';
const HOUSING = 'shell_housing name=нижний_корпус inner=280,160,140 wall=8 flange=24,14 bolt_d=12 bores=y:0,0,140:80;y:125,0,140:90 feet=40,18';
const HOUSING_BUILD = 'shell_housing name=нижний_корпус inner=280,160,140 wall=8 flange=24,14 bolt_d=12 bores=y:-62,0,90:80;y:62,0,90:60 feet=40,18 ribs=2 drain=16';
const FLANGE = 'flange_joint name=фланец dn=50 d=160 thickness=20 bolts=4 bolt_d=18 pcd=125 spigot=100,5 gasket=2';

test('RCL-2: ступенчатый вал — точные ступени, фаски, галтели и пазы', () => {
  const { element, errors } = parseElement(SHAFT);
  assert.deepEqual(errors, []);
  assert.equal(element.kind, 'stepped_shaft');
  assert.equal(element.name, 'тихоходный_вал');
  assert.equal(element.params.axis, 'x');
  assert.deepEqual(element.params.at, [0, 0, 120]);
  assert.deepEqual(element.params.steps, [[40, 55], [50, 62], [55, 80], [50, 48], [42, 75]]);
  assert.deepEqual(element.params.chamfers, { size: 1.6, angle: 45 });
  assert.equal(element.params.fillets, 2);
  assert.deepEqual(element.params.keys, [
    { step: 1, w: 14, h: 9, l: 45 },
    { step: 4, w: 12, h: 8, l: 56 },
  ]);
  assert.deepEqual(element.params.threads, []);
  assert.deepEqual(element.params.grooves, []);
});

test('RCL-2: полый корпус — внутренние размеры, стенка, фланец, расточки и лапы', () => {
  const { element, errors } = parseElement(HOUSING);
  assert.deepEqual(errors, []);
  assert.equal(element.kind, 'shell_housing');
  assert.deepEqual(element.params.inner, [280, 160, 140]);
  assert.equal(element.params.wall, 8);
  assert.deepEqual(element.params.flange, [24, 14]);
  assert.equal(element.params.bolt_d, 12);
  assert.deepEqual(element.params.bores, [
    { axis: 'y', at: [0, 0, 140], d: 80 },
    { axis: 'y', at: [125, 0, 140], d: 90 },
  ]);
  assert.deepEqual(element.params.feet, [40, 18]);
});

test('RCL-2: зубчатое колесо, шкив, фланец, рама и гнутый лист', () => {
  const gear = parseElement('gear_wheel name=колесо module=3 teeth=40 width=40 bore=30 hub=50,45 key=8,7,30').element;
  assert.equal(gear.params.module, 3);
  assert.equal(gear.params.teeth, 40);
  assert.deepEqual(gear.params.hub, [50, 45]);
  assert.deepEqual(gear.params.key, [8, 7, 30]);

  const pulley = parseElement('pulley name=шкив d=120 width=40 grooves=2 groove=10,8 bore=25').element;
  assert.equal(pulley.params.d, 120);
  assert.equal(pulley.params.grooves, 2);
  assert.deepEqual(pulley.params.groove, [10, 8]);

  const flange = parseElement('flange_joint name=фланец dn=50 d=160 thickness=20 bolts=4 bolt_d=18 pcd=125 spigot=100,5 gasket=2').element;
  assert.equal(flange.params.dn, 50);
  assert.equal(flange.params.bolts, 4);
  assert.deepEqual(flange.params.spigot, [100, 5]);

  const frame = parseElement('frame_weldment name=рама nodes=0,0,0;1000,0,0;1000,500,0;0,500,0 members=1-2:tube60x60x4;2-3:tube60x60x4;3-4:tube60x60x4;4-1:tube60x60x4 section=tube60x60x4 corner=miter').element;
  assert.deepEqual(frame.params.nodes, [[0, 0, 0], [1000, 0, 0], [1000, 500, 0], [0, 500, 0]]);
  assert.deepEqual(frame.params.members[0], { a: 1, b: 2, profile: 'tube60x60x4' });
  assert.equal(frame.params.corner, 'miter');

  const sheet = parseElement('bent_sheet name=кожух thickness=2 width=300 bends=90:2:100;90:2:50 k=0.44').element;
  assert.equal(sheet.params.thickness, 2);
  assert.deepEqual(sheet.params.bends, [{ angle: 90, radius: 2, length: 100 }, { angle: 90, radius: 2, length: 50 }]);
  assert.equal(sheet.params.k, 0.44);
});

test('RCL-2: базы и сопряжения — ссылки «деталь.порт» и параметры', () => {
  const mate = parseMate('mate kind=coaxial a=вал.step_2_cyl b=подшипник.inner_bore offset=0.5').mate;
  assert.equal(mate.kind, 'coaxial');
  assert.equal(mate.a, 'вал.step_2_cyl');
  assert.equal(mate.b, 'подшипник.inner_bore');
  assert.equal(mate.offset, 0.5);

  const datum = parseDatum('datum name=ось_вала kind=axis at=0,0,0 normal=1,0,0').datum;
  assert.equal(datum.name, 'ось_вала');
  assert.equal(datum.kind, 'axis');
  assert.deepEqual(datum.normal, [1, 0, 0]);

  const all = parseRcl2(`${SHAFT}\n${HOUSING}\nmate kind=coincident a=вал.end_1 b=корпус.split_face\ndatum name=база kind=plane at=0,0,0 normal=0,0,-1`);
  assert.equal(all.elements.length, 2);
  assert.equal(all.mates.length, 1);
  assert.equal(all.datums.length, 1);
  assert.deepEqual(all.errors, []);
});

test('RCL-2: ошибки разбора — неизвестный элемент, пропуск, неверное значение, лишний параметр', () => {
  assert.match(parseElement('worm_gear name=x').errors[0].message, /неизвестный элемент/);
  assert.match(parseElement('stepped_shaft name=вал').errors[0].message, /не хватает «steps»/);
  assert.match(parseElement('stepped_shaft name=вал steps=40-50').errors[0].message, /значение не подходит/);
  assert.match(parseElement('stepped_shaft name=вал steps=40:50 bogus=1').errors[0].message, /нет параметра «bogus»/);
  assert.match(parseElement('stepped_shaft name=вал axis=w steps=40:50').errors[0].message, /значение не подходит/);
  const r = parseRcl2('stepped_shaft name=вал steps=40:50\nплохая строка');
  assert.equal(r.elements.length, 1);
  assert.equal(r.errors.length, 1);
  assert.equal(r.errors[0].line, 2);
});

test('RCL-2: обратная запись и проверка смысла', () => {
  const el = parseElement(SHAFT).element;
  const text = formatElement(el);
  const back = parseElement(text).element;
  assert.deepEqual(back.params, el.params, 'обратная запись сохраняет все параметры');
  assert.deepEqual(parseElement(text).errors, []);

  const bad = parseElement('stepped_shaft name=вал steps=40:50;30:0 keys=3:8x7x20').element;
  const v = validateElement(bad);
  assert.equal(v.ok, false);
  assert.ok(v.errors.some((e) => /длина ступени/.test(e.message)));
  assert.ok(v.errors.some((e) => /несуществующей ступени 3/.test(e.message)));

  const gear = parseElement('gear_wheel name=к module=3 teeth=10 width=20 bore=40').element;
  assert.equal(validateElement(gear).ok, false);
});

test('RCL-2: порты ступенчатого вала — имена и геометрия селекторов', () => {
  const el = parseElement('stepped_shaft name=вал axis=z at=0,0,0 steps=40:50;30:80;20:40').element;
  assert.deepEqual(portNames(el), [
    'step_1_cyl', 'step_2_cyl', 'step_3_cyl',
    'shoulder_1_2', 'shoulder_2_3', 'end_1', 'end_2',
  ]);
  const ports = elementPorts(el);
  const step2 = ports.find((p) => p.name === 'step_2_cyl');
  assert.deepEqual(step2.selector.axis, [0, 0, 1]);
  assert.equal(step2.selector.radius, 15);
  assert.deepEqual(step2.selector.center, [0, 0, 90]);
  const shoulder = ports.find((p) => p.name === 'shoulder_1_2');
  assert.deepEqual(shoulder.selector.normal, [0, 0, 1]);
  assert.deepEqual(shoulder.selector.center, [0, 0, 50]);
  const end1 = ports.find((p) => p.name === 'end_1');
  assert.deepEqual(end1.selector.normal, [0, 0, -1]);
  assert.deepEqual(end1.selector.center, [0, 0, 0]);
});

test('RCL-2: профиль вращения вала — замкнутый контур (r, z)', () => {
  const el = parseElement('stepped_shaft name=вал steps=40:50;30:80;20:40').element;
  const { profile, length } = shaftProfile(el);
  assert.equal(length, 170);
  assert.deepEqual(profile, [
    [0, 0], [20, 0], [20, 50], [15, 50], [15, 130], [10, 130], [10, 170], [0, 170], [0, 0],
  ]);
});

test('RCL-2: разметка граней metadata.portTag на настоящем ядре (ступенчатый вал)', () => {
  const el = parseElement('stepped_shaft name=вал axis=z at=0,0,0 steps=40:50;30:80;20:40').element;
  const { profile } = shaftProfile(el);
  const run = dryRunPlan([{ id: 'shaft', operation: 'createRevolve', parameters: { profile, origin: [0, 0, 0], axis: [0, 0, 1] } }]);
  assert.equal(run.ok, true, run.error);
  const solidId = [...run.model.solids.keys()][0];

  const res = tagElementFaces(run.model, solidId, el);
  assert.equal(res.ok, true);
  assert.deepEqual(res.missed, []);
  for (const name of ['step_1_cyl', 'step_2_cyl', 'step_3_cyl', 'shoulder_1_2', 'shoulder_2_3', 'end_1', 'end_2']) {
    const fid = res.tagged[name];
    assert.ok(fid, `порт ${name} не размечен`);
    assert.equal(run.model.faces.get(fid).metadata.portTag, name);
    assert.equal(run.model.faces.get(fid).metadata.port.name, name);
  }
  assert.equal(run.model.solids.get(solidId).metadata.ports.step_2_cyl, res.tagged.step_2_cyl);

  // Геометрия размеченной грани — в мм, как в селекторе порта.
  const g = faceGeometry(run.model, res.tagged.step_2_cyl);
  assert.equal(g.kind, 'cylinder');
  assert.equal(g.radius, 15);
  assert.ok(Math.abs(g.center[2] - 90) < 1e-6);

  // Поиск по имени и по геометрическому селектору даёт ту же грань.
  assert.equal(findFaceByPort(run.model, solidId, 'step_2_cyl'), res.tagged.step_2_cyl);
  assert.equal(findFaceByPort(run.model, solidId, { kind: 'cylinder', axis: [0, 0, 1], radius: 15, center: [0, 0, 90] }), res.tagged.step_2_cyl);
  assert.equal(findFaceByPort(run.model, solidId, 'нет_такого'), null);

  // Ссылка сборки «вал.порт» разрешается в грань тела.
  assert.equal(resolvePortRef(run.model, [{ name: 'вал', solid: solidId }], 'вал.step_1_cyl'), res.tagged.step_1_cyl);
  assert.equal(resolvePortRef(run.model, [{ name: 'вал', solid: solidId }], 'другое.step_1_cyl'), null);
});

test('RCL-2: разметка плоских граней корпуса и защита от повторной разметки', () => {
  const run = dryRunPlan([{ id: 'box', operation: 'createBox', parameters: { x0: 0, y0: 0, z0: 0, x1: 100, y1: 80, z1: 60 } }]);
  assert.equal(run.ok, true, run.error);
  const solidId = [...run.model.solids.keys()][0];
  const ports = [
    { name: 'mount_base', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, -1], center: [0, 0, 0] } },
    { name: 'top_face', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, 1], center: [0, 0, 60] } },
  ];
  const res = tagFaces(run.model, solidId, ports);
  assert.equal(res.ok, true);
  assert.deepEqual(res.missed, []);
  assert.equal(run.model.faces.get(res.tagged.mount_base).metadata.portTag, 'mount_base');
  assert.equal(run.model.faces.get(res.tagged.top_face).metadata.portTag, 'top_face');

  // Без overwrite уже размеченная грань не перезаписывается чужим портом.
  const again = tagFaces(run.model, solidId, [{ name: 'другой', kind: 'plane', selector: { kind: 'plane', normal: [0, 0, -1], center: [0, 0, 0] } }]);
  assert.equal(run.model.faces.get(again.tagged['другой']).metadata.portTag, 'mount_base');
});

test('RCL-2: сопоставление грани с селектором — допуски по углу, расстоянию и радиусу', () => {
  const plane = { kind: 'plane', center: [0, 0, 0], normal: [0, 0, 1] };
  assert.ok(matchFace(plane, { kind: 'plane', normal: [0, 0, 1], center: [0, 0, 0] }) < Infinity);
  assert.equal(matchFace(plane, { kind: 'plane', normal: [0, 0, -1], center: [0, 0, 0] }) < Infinity, true, 'нормаль в другую сторону — та же плоскость');
  assert.equal(matchFace(plane, { kind: 'plane', normal: [1, 0, 0], center: [0, 0, 0] }), Infinity);
  assert.equal(matchFace(plane, { kind: 'plane', normal: [0, 0, 1], center: [0, 0, 10] }), Infinity);

  const cyl = { kind: 'cylinder', center: [0, 0, 50], axis: [0, 0, 1], radius: 20 };
  assert.ok(matchFace(cyl, { kind: 'cylinder', axis: [0, 0, 1], radius: 20, center: [0, 0, 50] }) < Infinity);
  assert.equal(matchFace(cyl, { kind: 'cylinder', axis: [0, 0, 1], radius: 25, center: [0, 0, 50] }), Infinity);
  assert.equal(matchFace(cyl, { kind: 'cylinder', axis: [1, 0, 0], radius: 20, center: [0, 0, 50] }), Infinity);
  assert.ok(DEFAULT_TOL.dist > 0);
});

// ── генераторы тел деталей машин (machinery-solids.mjs) ──
/** Сколько граней какого вида у тела: { plane, cylinder, cone, torus, … }. */
function surfaceKinds(model) {
  const k = {};
  for (const [, f] of model.faces) k[f.surface.kind] = (k[f.surface.kind] ?? 0) + 1;
  return k;
}

const GEN_SHAFT = 'stepped_shaft name=вал axis=z at=0,0,0 steps=40:50;30:80;20:40 chamfers=1.6x45 fillets=2 keys=2:10x6x30';

test('RCL-2: генератор вала — вращение, пазы, фаски, галтели и порты', () => {
  const el = parseElement(GEN_SHAFT).element;
  const res = shaftOps(el);
  assert.equal(res.length, 170);
  assert.equal(res.operations[0].operation, 'createRevolve');
  const run = dryRunPlan(res.operations);
  assert.equal(run.ok, true, run.error);
  const solidId = [...run.model.solids.keys()][0];

  const kinds = surfaceKinds(run.model);
  assert.equal(kinds.cylinder, 6, 'три ступени — шесть полуцилиндров');
  assert.equal(kinds.cone, 4, 'две заходные фаски — четыре полуконуса');
  assert.equal(kinds.torus, 4, 'две галтели переходов — четыре полутора');

  // Точные радиусы конусов фасок и тор галтелей (мм) — фаски на ступенях Ø40 и Ø20, галтели R2 в переходах.
  const coneR = [...run.model.faces.values()].filter((f) => f.surface.kind === 'cone').map((f) => f.surface.radius * 1000);
  assert.ok(coneR.every((r) => Math.abs(r - 20) < 1e-6 || Math.abs(r - 10) < 1e-6), `конусы фасок: ${coneR}`);
  const tori = [...run.model.faces.values()].filter((f) => f.surface.kind === 'torus').map((f) => [f.surface.majorRadius * 1000, f.surface.minorRadius * 1000]);
  assert.ok(tori.every(([R, r]) => Math.abs(r - 2) < 1e-6 && (Math.abs(R - 17) < 1e-6 || Math.abs(R - 12) < 1e-6)), `торы галтелей: ${tori}`);

  const tagged = tagElementFaces(run.model, solidId, el);
  assert.equal(tagged.ok, true);
  assert.deepEqual(tagged.missed, []);
  assert.deepEqual(Object.keys(tagged.tagged).sort(), ['end_1', 'end_2', 'key_2', 'shoulder_1_2', 'shoulder_2_3', 'step_1_cyl', 'step_2_cyl', 'step_3_cyl']);

  // Дно паза — плоскость на радиусе r − t1 = 15 − 0,6·6 = 11,4 мм по середине второй ступени.
  const key = faceGeometry(run.model, tagged.tagged.key_2);
  assert.equal(key.kind, 'plane');
  assert.ok(Math.abs(Math.abs(key.normal[1]) - 1) < 1e-9);
  assert.ok(Math.abs(key.center[1] - 11.4) < 1e-6, `дно паза y=${key.center[1]}`);
  assert.ok(Math.abs(key.center[2] - 90) < 1e-6);

  // Пазы и фаски сняли материал против гладкого вала, но немного (галтели добавляют).
  const sharp = dryRunPlan([{ id: 's', operation: 'createRevolve', parameters: { profile: shaftProfile(el).profile, origin: [0, 0, 0], axis: [0, 0, 1] } }]);
  const vSharp = massProperties(sharp.model, [...sharp.model.solids.keys()][0]).volume * 1e9;
  const vGen = massProperties(run.model, solidId).volume * 1e9;
  assert.ok(vGen < vSharp && vGen > vSharp - 2000, `объём с пазом ${vGen.toFixed(0)} против гладкого ${vSharp.toFixed(0)}`);
});

test('RCL-2: генератор вала — канавки ступени и любая ось', () => {
  const el = parseElement('stepped_shaft name=вал axis=z steps=40:50;30:80;20:40 grooves=2:4x2').element;
  assert.deepEqual(portNames(el), ['step_1_cyl', 'step_2_cyl', 'step_3_cyl', 'shoulder_1_2', 'shoulder_2_3', 'end_1', 'end_2', 'groove_1']);
  const run = dryRunPlan(shaftOps(el).operations);
  assert.equal(run.ok, true, run.error);
  const solidId = [...run.model.solids.keys()][0];
  const tagged = tagElementFaces(run.model, solidId, el);
  assert.ok(tagged.tagged.groove_1, 'канавка не размечена');
  const g = faceGeometry(run.model, tagged.tagged.groove_1);
  assert.equal(g.kind, 'cylinder');
  assert.ok(Math.abs(g.radius - 13) < 1e-6, `дно канавки 15 − 2 = 13, а ${g.radius}`);
  assert.ok(Math.abs(g.center[2] - 90) < 1e-6, 'канавка по середине ступени');

  // Оси x и y — те же размеры, только вдоль другой оси.
  for (const axis of ['x', 'y']) {
    const e2 = parseElement(`stepped_shaft name=вал axis=${axis} steps=40:50;30:80;20:40`).element;
    const r2 = dryRunPlan(shaftOps(e2).operations);
    assert.equal(r2.ok, true, `${axis}: ${r2.error}`);
    const b = solidBounds(r2.model, [...r2.model.solids.keys()][0]);
    const size = b.max.map((m, i) => (m - b.min[i]) * 1000);
    assert.ok(Math.abs(size[['x', 'y', 'z'].indexOf(axis)] - 170) < 1e-6, `длина вдоль ${axis}`);
    assert.ok(Math.abs(size[['x', 'y', 'z'].indexOf(axis === 'x' ? 'y' : 'x')] - 40) < 1e-6, 'диаметр самой толстой ступени');
  }
});

test('RCL-2: генератор зубчатого колеса — венец, ступица, паз, облегчение и отверстия', () => {
  const el = parseElement('gear_wheel name=колесо module=3 teeth=40 width=40 bore=30 hub=50,45 key=8,7,30 web=16 holes=14,6').element;
  const res = gearOps(el);
  assert.equal(res.tipRadius, 63);
  const run = dryRunPlan(res.operations);
  assert.equal(run.ok, true, run.error);
  const solidId = [...run.model.solids.keys()][0];

  const b = solidBounds(run.model, solidId);
  assert.ok(Math.abs(b.max[0] * 1000 - 63) < 0.01, `радиус вершин 63, а ${b.max[0] * 1000}`);
  assert.ok(Math.abs(b.min[2] * 1000 + 2.5) < 0.01 && Math.abs(b.max[2] * 1000 - 42.5) < 0.01, 'ступица выступает по 2,5 мм на сторону');

  const tagged = tagElementFaces(run.model, solidId, el);
  assert.deepEqual(tagged.missed, ['pitch_cyl'], 'делительный цилиндр — мнимый, его грани нет');
  for (const n of ['bore', 'face_1', 'face_2', 'keyway']) assert.ok(tagged.tagged[n], `порт ${n} не размечен`);
  const bore = faceGeometry(run.model, tagged.tagged.bore);
  assert.equal(bore.kind, 'cylinder');
  assert.ok(Math.abs(bore.radius - 15) < 1e-6);
  const key = faceGeometry(run.model, tagged.tagged.keyway);
  assert.equal(key.kind, 'plane');
  assert.ok(Math.abs(key.center[1] - 17.8) < 1e-6, `дно паза 15 + 0,4·7 = 17,8, а ${key.center[1]}`);

  // Облегчение диска и шесть отверстий сняли больше четверти материала сплошного венца.
  const solid = dryRunPlan([{ id: 'g', operation: 'createExtrude', parameters: { profile: { kind: 'polygon', points: gearProfile(3, 40) }, origin: [0, 0, 0], normal: [0, 0, 1], depth: 40 } }]);
  const vSolid = massProperties(solid.model, [...solid.model.solids.keys()][0]).volume * 1e9;
  const vGear = massProperties(run.model, solidId).volume * 1e9;
  assert.ok(vGear < vSolid * 0.7, `колесо ${vGear.toFixed(0)} против сплошного ${vSolid.toFixed(0)}`);
});

test('RCL-2: генератор шкива — ручьи, ступица и порты', () => {
  const el = parseElement('pulley name=шкив d=120 width=40 grooves=2 groove=10,8 bore=25').element;
  const run = dryRunPlan(pulleyOps(el).operations);
  assert.equal(run.ok, true, run.error);
  const solidId = [...run.model.solids.keys()][0];
  const radii = [...run.model.faces.values()].filter((f) => f.surface.kind === 'cylinder').map((f) => f.surface.radius * 1000);
  assert.ok(radii.some((r) => Math.abs(r - 60) < 1e-6), 'наружный Ø120');
  assert.ok(radii.some((r) => Math.abs(r - 52) < 1e-6), 'дно ручья 60 − 8');
  assert.ok(radii.some((r) => Math.abs(r - 12.5) < 1e-6), 'посадочное Ø25');

  const tagged = tagElementFaces(run.model, solidId, el);
  assert.deepEqual(tagged.missed, []);
  for (const n of ['bore', 'rim', 'face_1', 'face_2', 'groove_1', 'groove_2']) assert.ok(tagged.tagged[n], `порт ${n} не размечен`);
  const g1 = faceGeometry(run.model, tagged.tagged.groove_1);
  assert.ok(Math.abs(g1.radius - 52) < 1e-6);
  assert.ok(Math.abs(g1.center[2] - 10) < 1e-6, 'первый ручей — по середине своей доли ширины');
});

test('RCL-2: эвольвентный профиль колеса — радиусы вершин и впадин', () => {
  const pts = gearProfile(3, 40);
  const r = pts.map(([x, y]) => Math.hypot(x, y));
  assert.ok(Math.abs(Math.max(...r) - 63) < 1e-6, 'радиус вершин m(z+2)/2');
  assert.ok(Math.abs(Math.min(...r) - 56.25) < 1e-6, 'радиус впадин rp − 1,25m');
  assert.equal(STANDARD.pressureAngleDeg, 20);
  assert.throws(() => gearProfile(3, 4), /от 6/);
});

test('RCL-2: лента редактора — createMachinery разворачивается в операции ядра', () => {
  const ops = resolveDerived([{ id: 'm', operation: 'createMachinery', parameters: { rcl: 'stepped_shaft name=вал axis=x steps=40:55;50:62 chamfers=1.6x45 fillets=2 keys=1:14x9x45' } }]);
  assert.equal(ops[0].operation, 'createRevolve');
  assert.ok(ops.some((o) => o.operation === 'createCombine'), 'паз вырезан');
  assert.ok(ops.some((o) => o.operation === 'createChamfer'), 'фаска');
  assert.ok(ops.some((o) => o.operation === 'createFillet'), 'галтель');
  const run = dryRunPlan(ops);
  assert.equal(run.ok, true, run.error);
});

test('RCL-2: генератор — подписи шагов, перечень видов и отказ на чужом виде', () => {
  const el = parseElement('pulley name=ш d=120 width=40 grooves=2 groove=10,8 bore=25').element;
  const plan = machineryPlan(el);
  assert.ok(plan.plan.length >= 1);
  assert.match(plan.plan[0], /Шкив/);
  assert.deepEqual(MACHINERY_KINDS, ['stepped_shaft', 'gear_wheel', 'pulley', 'shell_housing', 'flange_joint', 'frame_weldment', 'bent_sheet']);
  assert.deepEqual(WELD_SHEET_KINDS, ['frame_weldment', 'bent_sheet']);
  assert.throws(() => machineryOps({ kind: 'worm_gear', params: {} }), /не строит тела/);
  assert.equal(machineryOpsFromRcl('gear_wheel name=k module=2 teeth=20 width=20 bore=10').kind, 'gear_wheel');
  assert.throws(() => machineryOpsFromRcl('stepped_shaft name=вал'), /не разобрана/);
});

test('RCL-2: генератор корпуса — полость, фланец, лапы, рёбра, бобышки и расточки', () => {
  const el = parseElement(HOUSING_BUILD).element;
  const res = housingOps(el);
  assert.equal(res.wall, 8);
  assert.deepEqual(res.outer, [296, 176, 148]);
  assert.equal(res.operations[0].operation, 'createBox');
  assert.equal(res.operations[1].operation, 'createShell');
  assert.equal(res.operations[1].parameters.open, '+Z');
  const run = dryRunPlan(res.operations);
  assert.equal(run.ok, true, run.error);
  const solidId = [...run.model.solids.keys()][0];

  // Корпус полый: объём много меньше сплошной заготовки (вскрытие сверху, стенка 8).
  const v = massProperties(run.model, solidId).volume * 1e9;
  const solidBox = 296 * 176 * 148;
  assert.ok(v > 0 && v < solidBox * 0.45, `объём корпуса ${v.toFixed(0)} против заготовки ${solidBox}`);

  // Габарит: лапы/фланец по x, фланец по y, разъём по высоте.
  const b = solidBounds(run.model, solidId);
  assert.ok(Math.abs(b.max[0] * 1000 - 188) < 1e-6, 'вылет лапы 148 + 40');
  assert.ok(Math.abs(b.max[1] * 1000 - 112) < 1e-6, 'фланец 88 + 24');
  assert.ok(Math.abs(b.max[2] * 1000 - 148) < 1e-6, 'высота до разъёма 140 + 8');

  const tagged = tagElementFaces(run.model, solidId, el);
  assert.deepEqual(tagged.missed, []);
  for (const n of ['mount_base', 'split_face', 'cavity_bottom', 'cavity_left', 'cavity_right', 'cavity_front', 'cavity_back', 'bore_1', 'bore_2']) {
    assert.ok(tagged.tagged[n], `порт ${n} не размечен`);
  }

  const base = faceGeometry(run.model, tagged.tagged.mount_base);
  assert.equal(base.kind, 'plane');
  assert.ok(Math.abs(base.normal[2] + 1) < 1e-9 && Math.abs(base.center[2]) < 1e-6, 'основание в z = 0');
  const split = faceGeometry(run.model, tagged.tagged.split_face);
  assert.ok(Math.abs(split.normal[2] - 1) < 1e-9 && Math.abs(split.center[2] - 148) < 1e-6, 'разъём в z = 148');
  const floor = faceGeometry(run.model, tagged.tagged.cavity_bottom);
  assert.ok(Math.abs(floor.center[2] - 8) < 1e-6, 'дно полости на толщине стенки z = 8');
  const left = faceGeometry(run.model, tagged.tagged.cavity_left);
  assert.ok(Math.abs(left.center[0] + 140) < 1e-6, 'стенка полости x = −140');

  // Расточки — настоящие сквозные цилиндры с осью вдоль y на заданных осях.
  const bore1 = faceGeometry(run.model, tagged.tagged.bore_1);
  assert.equal(bore1.kind, 'cylinder');
  assert.ok(Math.abs(bore1.radius - 40) < 1e-6, `радиус расточки ${bore1.radius}`);
  assert.ok(Math.abs(Math.abs(bore1.axis[1]) - 1) < 1e-9, 'ось расточки вдоль y');
  const bore2 = faceGeometry(run.model, tagged.tagged.bore_2);
  assert.ok(Math.abs(bore2.radius - 30) < 1e-6, `радиус второй расточки ${bore2.radius}`);
});

test('RCL-2: генератор корпуса — расточка вдоль другой оси', () => {
  const el = parseElement('shell_housing name=корпус inner=200,120,100 wall=6 bores=x:0,-40,60:60').element;
  const run = dryRunPlan(housingOps(el).operations);
  assert.equal(run.ok, true, run.error);
  const solidId = [...run.model.solids.keys()][0];
  const tagged = tagElementFaces(run.model, solidId, el);
  assert.deepEqual(tagged.missed, []);
  const bore = faceGeometry(run.model, tagged.tagged.bore_1);
  assert.equal(bore.kind, 'cylinder');
  assert.ok(Math.abs(bore.radius - 30) < 1e-6, `радиус расточки ${bore.radius}`);
  assert.ok(Math.abs(Math.abs(bore.axis[0]) - 1) < 1e-9, 'ось расточки вдоль x');
});

test('RCL-2: генератор фланца — кольцо, поясок, круговой массив отверстий и порты', () => {
  const el = parseElement(FLANGE).element;
  const res = flangeOps(el);
  assert.equal(res.pcd, 125);
  assert.equal(res.operations[0].operation, 'createTube');
  const run = dryRunPlan(res.operations);
  assert.equal(run.ok, true, run.error);
  const solidId = [...run.model.solids.keys()][0];

  const b = solidBounds(run.model, solidId);
  assert.ok(Math.abs(b.max[0] * 1000 - 80) < 1e-6 && Math.abs(b.min[0] * 1000 + 80) < 1e-6, 'наружный Ø160');
  assert.ok(Math.abs(b.max[2] * 1000 - 25) < 1e-6, 'толщина 20 + поясок 5');

  const tagged = tagElementFaces(run.model, solidId, el);
  assert.deepEqual(tagged.missed, []);
  for (const n of ['seal_face', 'back_face', 'bore', 'spigot', 'bolt_hole_1', 'bolt_hole_2', 'bolt_hole_3', 'bolt_hole_4']) {
    assert.ok(tagged.tagged[n], `порт ${n} не размечен`);
  }

  const seal = faceGeometry(run.model, tagged.tagged.seal_face);
  assert.equal(seal.kind, 'plane');
  assert.ok(Math.abs(seal.normal[2] - 1) < 1e-9 && Math.abs(seal.center[2] - 20) < 1e-6, 'уплотнительная плоскость z = 20');
  const back = faceGeometry(run.model, tagged.tagged.back_face);
  assert.ok(Math.abs(back.normal[2] + 1) < 1e-9 && Math.abs(back.center[2]) < 1e-6, 'тыльная плоскость z = 0');
  const bore = faceGeometry(run.model, tagged.tagged.bore);
  assert.equal(bore.kind, 'cylinder');
  assert.equal(bore.radius, 25);
  const spigot = faceGeometry(run.model, tagged.tagged.spigot);
  assert.equal(spigot.kind, 'cylinder');
  assert.equal(spigot.radius, 50);
  assert.ok(Math.abs(spigot.center[2] - 22.5) < 1e-6, 'поясок по середине высоты 20 + 5/2');

  // Круговой массив: первое отверстие на +x, второе на +y (шаг 90°), радиус Ø18/2.
  const h1 = faceGeometry(run.model, tagged.tagged.bolt_hole_1);
  assert.equal(h1.kind, 'cylinder');
  assert.ok(Math.abs(h1.radius - 9) < 1e-6, `радиус болтового отверстия ${h1.radius}`);
  assert.ok(Math.abs(h1.center[0] - 62.5) < 1e-6 && Math.abs(h1.center[1]) < 1e-6, 'отверстие 1 на pcd/2 по +x');
  const h2 = faceGeometry(run.model, tagged.tagged.bolt_hole_2);
  assert.ok(Math.abs(h2.center[0]) < 1e-6 && Math.abs(h2.center[1] - 62.5) < 1e-6, 'отверстие 2 на pcd/2 по +y');
});

test('RCL-2: лента редактора — createMachinery разворачивает корпус и фланец', () => {
  const h = resolveDerived([{ id: 'h', operation: 'createMachinery', parameters: { rcl: 'shell_housing name=корпус inner=200,120,100 wall=6' } }]);
  assert.equal(h[0].operation, 'createBox');
  assert.ok(h.some((o) => o.operation === 'createShell'), 'корпус вскрыт');
  const f = resolveDerived([{ id: 'f', operation: 'createMachinery', parameters: { rcl: 'flange_joint name=ф dn=50 d=160 thickness=20' } }]);
  assert.equal(f[0].operation, 'createTube');
  assert.ok(f.some((o) => o.operation === 'createHolePattern'), 'болтовые отверстия');
  const run = dryRunPlan(h.concat(f));
  assert.equal(run.ok, true, run.error);
});

// ── сварные рамы и гнутый лист (weldment-and-sheet.mjs, f4-1-4) ──
const FRAME = 'frame_weldment name=рама nodes=0,0,0;1000,0,0;1000,500,0;0,500,0 members=1-2:tube60x60x4;2-3:tube60x60x4;3-4:tube60x60x4;4-1:tube60x60x4 section=tube60x60x4 corner=miter';
const FRAME_BUTT = 'frame_weldment name=рама nodes=0,0,0;1000,0,0;1000,500,0;0,500,0 members=1-2:tube60x60x4;2-3:tube60x60x4;3-4:tube60x60x4;4-1:tube60x60x4 section=tube60x60x4 corner=butt';
const BENT = 'bent_sheet name=кожух thickness=2 width=300 bends=90:2:100;90:2:50 k=0.44';

test('RCL-2/ф4: рама — профиль ГОСТ, раскроечный список и подрезка торцов «в ус»', () => {
  assert.deepEqual(parseProfileName('tube60x60x4'), { kind: 'square', w: 60, h: 60, t: 4 });
  assert.deepEqual(parseProfileName('rect60x40x3'), { kind: 'rect', w: 60, h: 40, t: 3 });
  assert.equal(parseProfileName('pipe42.4x3').d, 42.4);
  assert.equal(sectionText(parseProfileName('pipe42.4x3')), 'pipe 42.4x3');
  assert.throws(() => parseProfileName('worm_gear 10x10'), /неизвестный род|неизвестное сечение/);

  const el = parseElement(FRAME).element;
  const res = weldmentOps(el);
  assert.equal(res.operations.length, 1, 'один профиль — одна операция каркаса');
  assert.equal(res.operations[0].operation, 'createStructural');
  assert.equal(res.operations[0].parameters.section, 'square 60x60x4');
  assert.equal(res.operations[0].parameters.corner, 'miter');
  assert.equal(res.operations[0].parameters.segments.length, 4);

  // Раскрой: две стороны по 1000 и две по 500 (по осям узлов), торцы подрезаны «в ус» под 45°.
  assert.equal(res.members.length, 4);
  assert.deepEqual(res.members.map((m) => m.length).sort((a, b) => a - b), [500, 500, 1000, 1000]);
  for (const m of res.members) {
    assert.equal(m.start.bevelDeg, 45, 'торец «в ус» 45°');
    assert.equal(m.end.bevelDeg, 45);
    assert.equal(m.start.coped, false);
    assert.equal(m.section, 'Труба квадратная 60×60×4');
  }

  const run = dryRunPlan(res.operations);
  assert.equal(run.ok, true, run.error);
  assert.equal(run.model.solids.size, 4, 'четыре стержня — четыре тела');
  const b0 = solidBounds(run.model, [...run.model.solids.keys()][0]);
  assert.ok(Math.abs(b0.max[0] * 1000 - 1030) < 1e-6 && Math.abs(b0.min[0] * 1000 + 30) < 1e-6, 'стержень 1000 выходит за узел на полпрофиля 30');
  assert.ok(Math.abs((b0.max[1] - b0.min[1]) * 1000 - 60) < 1e-6, 'сечение 60 по y');
  const v = massProperties(run.model, [...run.model.solids.keys()][0]).volume * 1e9;
  assert.ok(v > 0 && v < 1060 * 60 * 60 * 0.5, `объём пустотелого стержня ${v.toFixed(0)}`);
});

test('RCL-2/ф4: рама впритык — торцы квадратные, один стержень проходит насквозь', () => {
  const el = parseElement(FRAME_BUTT).element;
  const res = weldmentOps(el);
  assert.equal(res.operations[0].parameters.corner, 'butt');
  for (const m of res.members) {
    assert.equal(m.start.bevelDeg, 0, 'торец встык — квадрат');
    assert.equal(m.end.bevelDeg, 0);
  }
  assert.ok(res.members.some((m) => m.finished > m.length + 0.1), 'проходящий стержень длиннее номинала');
  const run = dryRunPlan(res.operations);
  assert.equal(run.ok, true, run.error);
  assert.equal(run.model.solids.size, 4);
});

test('RCL-2/ф4: рама — разные профили стержней дают отдельные операции каркаса', () => {
  const el = parseElement('frame_weldment name=рама nodes=0,0,0;400,0,0;400,200,0 members=1-2:tube60x60x4;2-3:pipe42.4x3 section=tube60x60x4 corner=miter').element;
  const res = weldmentOps(el);
  assert.equal(res.operations.length, 2, 'два профиля — две операции');
  assert.deepEqual(res.sections.sort(), ['pipe 42.4x3', 'square 60x60x4']);
  const run = dryRunPlan(res.operations);
  assert.equal(run.ok, true, run.error);
  assert.equal(run.model.solids.size, 2);
});

test('RCL-2/ф4: гнутый лист — развёртка по K-фактору, тело и плоская заготовка', () => {
  const el = parseElement(BENT).element;
  const sb = sheetBends(el);
  // Развёртка = полки 100 + 50 + 50, гибы 2 × (π/2)·(R + K·t) = 2 × 4,5238934.
  assert.equal(sb.flatLength, 209.047787);
  assert.deepEqual(sb.bends.map((b) => b.angleDeg), [90, 90]);
  assert.deepEqual(sb.bends.map((b) => b.radius), [2, 2]);
  assert.equal(sb.bends[0].at, 102.261947, 'линия гиба 1 — по середине зоны гиба');
  assert.equal(sb.bends[1].at, 156.78584);
  assert.ok(sb.height > 50, `высота гиба ${sb.height}`);

  const so = sheetOps(el);
  assert.equal(so.flatLength, 209.047787);
  assert.deepEqual(so.flat.bendLines, [102.261947, 156.78584]);
  assert.equal(so.width, 300);
  assert.equal(so.thickness, 2);

  const run = dryRunPlan(so.operations);
  assert.equal(run.ok, true, run.error);
  assert.equal(run.model.solids.size, 2, 'гнутая деталь и развёртка — два тела');
  const fb = solidBounds(run.model, [...run.model.solids.keys()][1]);
  assert.ok(Math.abs((fb.max[0] - fb.min[0]) * 1000 - 209.047787) < 1e-3, 'длина развёртки');
  assert.ok(Math.abs((fb.max[1] - fb.min[1]) * 1000 - 300) < 1e-6, 'ширина листа');
  assert.ok(Math.abs((fb.max[2] - fb.min[2]) * 1000 - 2) < 1e-6, 'толщина листа');

  const cylR = [...run.model.faces.values()].filter((f) => f.surface.kind === 'cylinder').map((f) => f.surface.radius * 1000);
  assert.ok(cylR.some((r) => Math.abs(r - 2) < 1e-4), `внутренний радиус гиба 2: ${cylR}`);
  assert.ok(cylR.some((r) => Math.abs(r - 4) < 1e-4), `наружный радиус гиба 4: ${cylR}`);
});

test('RCL-2/ф4: крепёж из rita_eng_std_part — болт, шайба, шпонка и отказ на незнакомом роде', () => {
  assert.ok(HARDWARE_KINDS.includes('bolt') && HARDWARE_KINDS.includes('motor'));

  const bolt = hardwareFromRow({ id: 'std:bolt_m12x40_88', kind: 'bolt', dims_json: '{"d":12,"L":40,"S":18,"k":7.5,"grade":8.8}', mass_kg: 0.064 });
  assert.deepEqual(bolt.dims, { d: 12, L: 40, S: 18, k: 7.5, grade: 8.8 });
  assert.equal(bolt.mass_kg, 0.064);
  const br = dryRunPlan(hardwareOps(bolt).operations);
  assert.equal(br.ok, true, br.error);
  const bs = solidBounds(br.model, [...br.model.solids.keys()][0]);
  assert.ok(Math.abs((bs.max[2] - bs.min[2]) * 1000 - 47.5) < 1e-6, 'стержень 40 + головка 7,5');
  assert.ok(Math.abs((bs.max[0] - bs.min[0]) * 1000 - 18) < 0.01, 'шестигранник 18 под ключ');

  const washer = hardwareFromRow({ id: 'std:washer_m12', kind: 'washer', dims_json: '{"d":13,"D":24,"s":2.5}', mass_kg: 0.01 });
  const wr = dryRunPlan(hardwareOps(washer).operations);
  assert.equal(wr.ok, true, wr.error);
  const ws = solidBounds(wr.model, [...wr.model.solids.keys()][0]);
  assert.ok(Math.abs((ws.max[0] - ws.min[0]) * 1000 - 24) < 1e-6 && Math.abs((ws.max[2] - ws.min[2]) * 1000 - 2.5) < 1e-6, 'шайба Ø24×2,5');

  const key = hardwareSpec({ kind: 'key', b: 14, h: 9, L: 45 });
  const kr = dryRunPlan(hardwareOps(key).operations);
  assert.equal(kr.ok, true, kr.error);
  assert.ok(Math.abs(hardwareOps(key).mass_kg - 14 * 9 * 45 * 7.85e-6) < 1e-5, 'масса шпонки из объёма');

  assert.throws(() => hardwareSpec({ kind: 'worm', d: 1 }), /не строится/);
  assert.throws(() => hardwareSpec({ kind: 'bolt', d: 12 }), /не хватает размеров/);
});

test('RCL-2/ф4: подшипник и двигатель АИР — честные тела и габариты', () => {
  const brg = hardwareFromRow({ id: 'std:brg_6208', kind: 'bearing_ball', dims_json: '{"d":40,"D":80,"B":18}', mass_kg: 0.368 });
  const bres = hardwareOps(brg);
  assert.ok(bres.solids.length >= 8, 'кольца и шарики — отдельные тела');
  const brun = dryRunPlan(bres.operations);
  assert.equal(brun.ok, true, brun.error);
  assert.equal(brun.model.solids.size, bres.solids.length, 'каждое тело построено отдельно');
  const bb = solidBounds(brun.model, [...brun.model.solids.keys()][0]);
  assert.ok(Math.abs((bb.max[0] - bb.min[0]) * 1000 - 80) < 1e-6 && Math.abs((bb.max[2] - bb.min[2]) * 1000 - 18) < 1e-6, 'габарит подшипника Ø80×18');

  const motor = hardwareFromRow({ id: 'std:motor_air100s4', kind: 'motor', dims_json: '{"P_kW":3.0,"rpm":1500,"L":400,"W":280,"H":315,"h":100,"d1":28,"A":160,"B":140,"C":63}', mass_kg: 38 });
  const mops = hardwareOps(motor);
  assert.equal(mops.shaftAxis, 'x');
  const mrun = dryRunPlan(mops.operations);
  assert.equal(mrun.ok, true, mrun.error);
  const mb = solidBounds(mrun.model, [...mrun.model.solids.keys()][0]);
  assert.ok(Math.abs((mb.max[0] - mb.min[0]) * 1000 - 400) < 1e-3, 'длина двигателя по валу');
  assert.ok(Math.abs((mb.max[1] - mb.min[1]) * 1000 - 280) < 1e-3, 'ширина двигателя');
  assert.ok(Math.abs((mb.max[2] - mb.min[2]) * 1000 - 315) < 1e-6, 'высота двигателя');
  assert.ok(hardwarePlan(motor).plan.length >= 3, 'подписи шагов построения');
});

test('RCL-2/ф4: лента редактора — createMachinery разворачивает раму, лист и стандартное изделие', () => {
  const frame = resolveDerived([{ id: 'f', operation: 'createMachinery', parameters: { rcl: FRAME } }]);
  assert.equal(frame[0].operation, 'createStructural');
  const sheet = resolveDerived([{ id: 's', operation: 'createMachinery', parameters: { rcl: BENT } }]);
  assert.equal(sheet.length, 2);
  assert.ok(sheet.every((o) => o.operation === 'createExtrude'));
  const std = resolveDerived([{ id: 'b', operation: 'createMachinery', parameters: { rcl: 'std_part name=подшипник kind=bearing_ball d=40 D=80 B=18' } }]);
  assert.ok(std.some((o) => o.operation === 'createTube') && std.some((o) => o.operation === 'createSphere'), 'кольца и шарики');
  const run = dryRunPlan(frame.concat(sheet, std));
  assert.equal(run.ok, true, run.error);
  assert.equal(hardwareOpsFromRcl('std_part name=ш kind=washer d=13 D=24 s=2.5').kind, 'washer');
  assert.equal(machineryOpsFromRcl(`std_part name=б kind=bolt d=12 L=40 S=18 k=7.5`).kind, 'bolt');
});

// ── нормы деталей из базы знаний (au-z4, AUDIT-z №4): rita_design_norm_value → снимок → тело ──
const SNAPSHOT = JSON.parse(readFileSync(new URL('../snapshot/kb.json', import.meta.url), 'utf8'));

test('RCL-2/нормы: строки rita_design_norm_value есть в снимке и задают нормы генераторов', async () => {
  const rows = SNAPSHOT.tables.design_norm_value;
  assert.ok(Array.isArray(rows) && rows.length >= 6, 'в снимке базы нет строк норм rita_design_norm_value');
  const byId = new Map(rows.map((r) => [r.id, r]));
  assert.equal(byId.get('gear.pressure_angle_deg').value, 20);
  assert.equal(byId.get('gear.pressure_angle_deg').unit, 'deg');
  assert.equal(byId.get('gear.pressure_angle_deg').standard, 'ГОСТ 13755-81');
  assert.equal(byId.get('gear.addendum_factor').value, 1);
  assert.equal(byId.get('gear.dedendum_factor').value, 1.25);
  assert.equal(byId.get('key.shaft_depth_factor').value, 0.6);
  assert.equal(byId.get('key.hub_depth_factor').value, 0.4);
  assert.equal(byId.get('sheet.k_factor').value, 0.44);
  assert.ok(byId.get('key.shaft_depth_factor').note_ru.includes('паз'), 'у нормы нет русской подписи');

  // Числа таблицы совпадают с запасным набором — запасное значение есть точка сравнения для генераторов.
  assert.deepEqual(designNormsFromSnapshot(SNAPSHOT), { ...DESIGN_NORMS_FALLBACK });
  assert.equal(designNormRows(SNAPSHOT).length, 6);
  assert.equal(STANDARD.pressureAngleDeg, 20, 'прежний экспорт STANDARD сохраняет точку сравнения');

  // Загрузчик читает снимок (в node — файлом, в браузере — fetch) и обновляет текущий набор норм.
  const loaded = await loadDesignNorms({ readFile: (u, enc) => readFileSync(u, enc) });
  assert.equal(loaded.addendumFactor, 1);
  assert.equal(loaded.sheetKFactor, 0.44);
  assert.equal(activeDesignNorms().pressureAngleDeg, 20);
});

test('RCL-2/нормы: изменённая норма в таблице меняет тело колеса', () => {
  try {
    const el = parseElement('gear_wheel name=колесо module=3 teeth=40 width=40 bore=30').element;
    const base = gearOps(el, { standard: designNormsFromSnapshot(SNAPSHOT) });
    assert.equal(base.tipRadius, 63, 'радиус вершин m(z+2)/2 при ha* = 1');
    assert.equal(base.rootRadius, 56.25, 'радиус впадин при hf* = 1,25');

    // Правка строки таблицы (ha* 1 → 1,2): радиус вершин и наружный габарит тела растут.
    const tallerRows = SNAPSHOT.tables.design_norm_value.map((r) => (r.id === 'gear.addendum_factor' ? { ...r, value: 1.2 } : r));
    const altered = gearOps(el, { standard: designNormsFromSnapshot({ tables: { design_norm_value: tallerRows } }) });
    assert.equal(altered.tipRadius, 63.6, 'ha* 1,2 → rp + 1,2m');
    assert.notEqual(altered.tipRadius, base.tipRadius);
    const runA = dryRunPlan(base.operations), runB = dryRunPlan(altered.operations);
    assert.equal(runA.ok && runB.ok, true);
    const bA = solidBounds(runA.model, [...runA.model.solids.keys()][0]);
    const bB = solidBounds(runB.model, [...runB.model.solids.keys()][0]);
    assert.ok(Math.abs(bB.max[0] * 1000 - 63.6) < 0.01 && Math.abs(bA.max[0] * 1000 - 63) < 0.01, 'правка нормы изменила тело');

    // Правка hf* (1,25 → 1,4) углубляет впадины профиля.
    const deepRows = SNAPSHOT.tables.design_norm_value.map((r) => (r.id === 'gear.dedendum_factor' ? { ...r, value: 1.4 } : r));
    const deeper = gearProfile(3, 40, designNormsFromSnapshot({ tables: { design_norm_value: deepRows } }));
    const rMin = Math.min(...deeper.map(([x, y]) => Math.hypot(x, y)));
    assert.ok(Math.abs(rMin - 55.8) < 1e-6, `hf* 1,4 → rp − 1,4m = 55,8, а ${rMin}`);
  } finally {
    setDesignNorms(DESIGN_NORMS_FALLBACK);
  }
});

test('RCL-2/нормы: глубина шпоночного паза — из строки rita_eng_std_part, иначе доля высоты', () => {
  assert.deepEqual(keyGrooveDims(null, 14, 9), { t1: 5.4, t2: 3.6, source: 'factor' });
  assert.deepEqual(keyGrooveDims([{ b: 14, h: 9, t1: 5.5, t2: 3.8 }], 14, 9), { t1: 5.5, t2: 3.8, source: 'std_part' });

  // Вал, паз 10×6: строки справочника нет — работает доля; со строкой справочника паз глубже по ГОСТ.
  const el = parseElement(GEN_SHAFT).element; // keys=2:10x6x30
  const base = dryRunPlan(shaftOps(el).operations);
  const baseTag = tagElementFaces(base.model, [...base.model.solids.keys()][0], el);
  const yBase = faceGeometry(base.model, baseTag.tagged.key_2).center[1];
  assert.ok(Math.abs(yBase - 11.4) < 1e-6, `доля 0,6·6 = 3,6 → 15 − 3,6 = 11,4, а ${yBase}`);

  const withRow = dryRunPlan(shaftOps(el, { keyTable: [{ b: 10, h: 6, t1: 3.3, t2: 2.5 }] }).operations);
  const rowTag = tagElementFaces(withRow.model, [...withRow.model.solids.keys()][0], el);
  const yRow = faceGeometry(withRow.model, rowTag.tagged.key_2).center[1];
  assert.ok(Math.abs(yRow - 11.7) < 1e-6, `справочник t1 = 3,3 → 15 − 3,3 = 11,7, а ${yRow}`);
});

test('RCL-2/нормы: K-фактор гибки берётся из нормы, если не задан в детали', () => {
  try {
    const el = { kind: 'bent_sheet', name: 'кожух', params: { thickness: 2, bends: [{ angle: 90, radius: 2, length: 100 }, { angle: 90, radius: 2, length: 50 }] } };
    assert.equal(sheetBends(el).flatLength, 209.047787, 'K-фактор по норме 0,44');
    setDesignNorms({ ...DESIGN_NORMS_FALLBACK, sheetKFactor: 0.5 });
    const changed = sheetBends(el);
    assert.ok(Math.abs(changed.flatLength - 209.424778) < 1e-4, `K = 0,5 → развёртка ${changed.flatLength}`);
    assert.notEqual(changed.flatLength, 209.047787);
  } finally {
    setDesignNorms(DESIGN_NORMS_FALLBACK);
  }
});


