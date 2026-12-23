// DFM механообработки: радиусы фрезы в карманах, L/d свёрл, выход резьбы — на настоящем ядре B-Rep.
// Проверяются точные числа (угол, отношение, длины, id рёбер/граней) и влияние нормы из базы, а не «вернулось непусто».
import test from 'node:test';
import assert from 'node:assert/strict';
import { dryRunPlan } from '../../src/brep/ai/llm.js';
import { dfmMachining, dfmMachiningSolid, dfmSummary, holeGroups, toolExitLength, DFM_DEFECTS } from '../../assets/js/cad/dfm/cad-dfm-machining.mjs';
import { DFM_RULES_FALLBACK, activeDfmRules, setDfmRules, loadDfmRules, dfmLimit, dfmRuleRows } from '../../assets/js/cad/dfm/dfm-norms.mjs';
import {
  dfmSheetWeldCast, dfmSheetWeldCastSolid, dfmSheetWeldCastSummary,
  bendGeometry, flangeLengths, draftAngles, bendLines, jointTorchAngle, DFM_SHEET_WELD_CAST_DEFECTS,
} from '../../assets/js/cad/dfm/cad-dfm-sheet-weld-cast.mjs';
import { weldmentAndSheetFromRcl } from '../../assets/js/cad/features/weldment-and-sheet.mjs';
import { housingOps } from '../../assets/js/cad/features/machinery-solids.mjs';
import { parseElement } from '../../Rita/js/rita-rcl-v2.mjs';
import { inspectModel, redlineSummary } from '../../assets/js/cad/cad-redline-audit.mjs';

const box = (x1, y1, z1) => ({ id: 'box', operation: 'createBox', parameters: { x0: 0, y0: 0, z0: 0, x1, y1, z1 } });
const run1 = (ops) => {
  const run = dryRunPlan(ops);
  assert.equal(run.ok, true, run.error);
  return run.model;
};
const pocket = (x1, y1, z1, w, h, d) => [
  box(x1, y1, z1),
  { id: 'p', operation: 'createCut', parameters: { solid: { $from: 'box', field: 'entities', index: 0 }, profile: { kind: 'polygon', points: [[(x1 - w) / 2, (y1 - h) / 2], [(x1 + w) / 2, (y1 - h) / 2], [(x1 + w) / 2, (y1 + h) / 2], [(x1 - w) / 2, (y1 + h) / 2]] }, origin: [0, 0, z1], normal: [0, 0, 1], mode: 'blind', depth: d } },
];
const hole = (z, depth, extra = {}) => [
  box(40, 40, z),
  { id: 'h', operation: 'createHole', parameters: { solid: { $from: 'box', field: 'entities', index: 0 }, origin: [20, 20, z], axis: [0, 0, 1], radius: 3, ...(depth ? { depth } : {}), ...extra } },
];
const codes = (v) => v.defects.map((d) => d.code);
const byCode = (v, code) => v.defects.filter((d) => d.code === code);

test('DFM: правила механообработки читаются из ответвления базы знаний', async () => {
  const rules = await loadDfmRules();
  assert.ok(rules.size >= 4);
  assert.equal(dfmLimit('dfm:machining:hole-depth', 'max'), 10);
  assert.equal(dfmLimit('dfm:machining:corner-radius', 'min'), 1);
  assert.equal(dfmLimit('dfm:machining:tool-exit', 'min'), 1);
  assert.equal(dfmLimit('dfm:machining:face-normality', 'max'), 1);
  // Ответвление содержит все 19 строк таблицы `rita_eng_dfm_rule`.
  assert.equal(dfmRuleRows().length, 19);
  // Запасной набор — точка сравнения: числа совпадают со строками SQL.
  for (const fb of DFM_RULES_FALLBACK) {
    assert.equal(dfmLimit(fb.id, 'min'), fb.min);
    assert.equal(dfmLimit(fb.id, 'max'), fb.max);
  }
});

test('DFM: острые внутренние углы кармана — точные рёбра, угол и число', () => {
  const model = run1(pocket(60, 40, 30, 40, 20, 10));
  const v = dfmMachining(model);
  assert.equal(v.ok, false);
  assert.equal(v.checked.solids, 1);
  const sharp = byCode(v, 'dfm.milling.sharp_internal_corner');
  assert.equal(sharp.length, 8);                       // четыре стенки + четыре у дна
  for (const d of sharp) {
    assert.equal(d.severity, 'error');
    assert.equal(d.standard, 'ISO 2768-2:2017');
    assert.equal(d.angleDeg, 90);
    assert.equal(d.radiusMm, 0);
    assert.equal(d.limitMm, 1);
    assert.ok(typeof d.edgeId === 'string' && d.edgeId.length > 0);
    assert.equal(d.faces.length, 2);
  }
  assert.match(dfmSummary(v), /острый внутренний угол/);
  assert.equal(DFM_DEFECTS['dfm.milling.sharp_internal_corner'].length > 0, true);
});

test('DFM: малое скругление кармана (R < радиуса фрезы) и допустимое скругление', () => {
  // Вогнутая дуга радиусом 0,5 мм меньше минимального радиуса фрезы 1 мм.
  const small = run1([{ id: 'e', operation: 'createExtrude', parameters: { profile: { kind: 'polygon', points: [[0, 0], [40, 0], [40, 20], [20.5, 20], [19.5, 20], [0, 20]], arcs: [{ at: 3, mid: [20, 19.5] }] }, origin: [0, 0, 0], normal: [0, 0, 1], depth: 10 } }]);
  const vSmall = dfmMachining(small);
  const smallDef = byCode(vSmall, 'dfm.milling.small_corner_radius');
  assert.equal(smallDef.length, 1);
  assert.equal(smallDef[0].radiusMm, 0.5);
  assert.equal(smallDef[0].limitMm, 1);
  assert.equal(vSmall.ok, false);

  // Та же впадина радиусом 5 мм проходит: фреза берёт.
  const large = run1([{ id: 'e', operation: 'createExtrude', parameters: { profile: { kind: 'polygon', points: [[0, 0], [40, 0], [40, 20], [25, 20], [15, 20], [0, 20]], arcs: [{ at: 3, mid: [20, 15] }] }, origin: [0, 0, 0], normal: [0, 0, 1], depth: 10 } }]);
  assert.deepEqual(codes(dfmMachining(large)), []);
});

test('DFM: глубина отверстия к диаметру L/d — точное отношение и предел', () => {
  // Глухое отверстие Ø6 мм, глубиной 100 мм → L/d = 16,667 > 10.
  const deep = dfmMachining(run1(hole(120, 100)));
  const d = byCode(deep, 'dfm.drilling.deep_hole');
  assert.equal(d.length, 1);
  assert.equal(d[0].diameterMm, 6);
  assert.equal(d[0].depthMm, 100);
  assert.equal(d[0].ratio, 16.666667);
  assert.equal(d[0].limit, 10);
  assert.equal(d[0].severity, 'error');
  assert.ok(typeof d[0].faceId === 'string');
  assert.equal(deep.ok, false);

  // Короткое глухое отверстие Ø6×20 мм → L/d = 3,33, замечаний нет.
  assert.deepEqual(codes(dfmMachining(run1(hole(60, 20)))), []);
  // Короткое сквозное — тоже чисто.
  assert.deepEqual(codes(dfmMachining(run1(hole(60, 0)))), []);
});

test('DFM: выход инструмента под резьбу в глухом отверстии', () => {
  const thread = [{ axis: [0, 0, 1], center: [20, 20, 45], diameterMm: 6 }];
  // Глухое отверстие с плоским дном: у метчика нет выхода — дефект (предупреждение).
  const flat = dfmMachining(run1(hole(60, 20)), { threads: thread });
  const noRelief = byCode(flat, 'dfm.thread.no_relief');
  assert.equal(noRelief.length, 1);
  assert.equal(noRelief[0].exitMm, 0);
  assert.equal(noRelief[0].limitMm, 1);
  assert.equal(noRelief[0].severity, 'warning');
  assert.equal(noRelief[0].standard, 'ISO 6410-1:2017');
  assert.equal(flat.ok, true);                          // предупреждение не роняет вердикт
  assert.equal(flat.checked.threads, 1);

  // Глухое отверстие с вершиной сверла 118°: выход 1,7665 мм ≥ 1 мм — чисто.
  const tipModel = run1(hole(60, 20, { tipAngle: 118 }));
  const tip = dfmMachining(tipModel, { threads: thread });
  assert.deepEqual(codes(tip), []);
  const tipGroup = [...holeGroups(tipModel, new Set([...tipModel.faces.keys()])).values()][0];
  // Конический пояс вершины сверла: r/tan(59°)·(1 − 0,02) ≈ 1,7665 мм (ядро оставляет плоскую площадку 2 % у вершины).
  assert.ok(Math.abs(toolExitLength(tipModel, tipGroup) - 1.76653) < 1e-4, `выход вершины сверла ${toolExitLength(tipModel, tipGroup)}`);

  // Сквозное отверстие — выход есть по определению.
  assert.deepEqual(codes(dfmMachining(run1(hole(60, 0)), { threads: [{ axis: [0, 0, 1], center: [20, 20, 30], diameterMm: 6 }] })), []);
});

test('DFM: чистое тело и тело вращения — замечаний нет', () => {
  const plain = dfmMachining(run1([box(40, 40, 60)]));
  assert.equal(plain.ok, true);
  assert.deepEqual(plain.defects, []);
  assert.equal(plain.checked.cornerEdges, 0);
  // Ступенчатый вал телом вращения — без карманов и отверстий.
  const shaft = dfmMachining(run1([{ id: 's', operation: 'createRevolve', parameters: { profile: [[10, 0], [10, 40], [15, 40], [15, 80], [10, 80], [10, 0]], origin: [0, 0, 0], axis: [0, 0, 1] } }]));
  assert.equal(shaft.ok, true);
  assert.deepEqual(shaft.defects, []);
});

test('DFM: норма из базы знаний меняет вердикт (L/d глухого отверстия)', async () => {
  const model = run1(hole(120, 100));
  assert.equal(dfmMachining(model).ok, false);
  // Поднимаем предел L/d до 20 — то же тело проходит.
  setDfmRules({ tables: { eng_dfm_rule: [{ id: 'dfm:machining:hole-depth', process: 'machining', feature: 'blind_hole', metric: 'depth_diameter_ratio', min_value: 0, max_value: 20, unit: 'ratio', standard: 'ISO 6020-1:2018', severity: 'error', source: 'test' }] } });
  try {
    assert.equal(dfmLimit('dfm:machining:hole-depth', 'max'), 20);
    assert.equal(dfmMachining(model).ok, true);
  } finally {
    await loadDfmRules();  // вернуть правила из ответвления базы
  }
  assert.equal(dfmLimit('dfm:machining:hole-depth', 'max'), 10);
  assert.ok(activeDfmRules().size >= 4);
});

test('DFM: разбор одного тела и сводка без замечаний', () => {
  const model = run1([box(40, 40, 60)]);
  const sid = [...model.solids.keys()][0];
  const one = dfmMachiningSolid(model, sid);
  assert.equal(one.solid, sid);
  assert.equal(one.checked.solids, 1);
  assert.equal(one.ok, true);
  assert.equal(dfmSummary(one), 'Технологичность механообработки: замечаний нет.');
  assert.throws(() => dfmMachining({ faces: new Map() }), /пустая или отсутствующая модель/);
});

test('Redline: reverse-инспектор выдаёт стабильный отчёт и замечание подшипника', () => {
  const triangles = [0, 0, 0, 40, 0, 0, 0, 30, 0, 0, 0, 20, 40, 0, 0, 0, 0, 20, 0, 0, 0, 0, 30, 20, 0, 30, 0, 0, 30, 20, 40, 0, 0, 40, 30, 20, 0, 0, 0, 20, 0, 40, 0, 20, 40, 0, 0, 20, 0, 30, 20, 40, 0, 30, 20, 0, 0, 30, 20, 40, 0, 0, 0, 20, 40, 0, 30, 20, 0, 40, 30, 20, 0, 0, 0, 40, 30, 20, 0, 40, 0, 0, 40, 30, 0, 0, 0, 20, 0, 40, 30, 20, 0, 40, 30, 0, 0, 0, 20, 40, 0, 0, 30, 20, 0, 40, 30, 20, 0, 40, 30, 0, 0, 0, 20, 40, 0, 30, 20, 0, 0, 0, 20, 40, 0, 0, 40, 30, 0, 40, 30, 20, 0, 0, 0, 40, 30, 20, 0, 0, 0, 0, 0, 20, 0, 0, 20, 0, 40, 20, 0, 0, 0, 20, 0, 40, 20, 0, 0, 40, 30, 20, 0, 0, 20, 0, 40, 30, 20, 0, 40, 20, 0, 0, 0, 30, 0, 40, 30, 20, 0, 0, 30, 0, 40, 30, 20, 0, 40, 30, 0, 0, 0, 30, 40, 30, 20, 0, 0, 30, 40, 30, 20, 0, 40, 30, 0, 0, 0, 30, 40, 30, 20, 0, 0, 40, 30, 20, 0, 0, 30, 0, 40, 30, 20, 0, 0, 30, 0, 40, 30, 20, 0, 40, 30, 0, 0, 0, 40, 0, 40, 30, 20, 0, 0, 40, 30, 20, 0, 40, 0];
  const v = inspectModel({ tris: triangles.slice(0, 27 * 9) }, { bearings: [{ id: '6207', dMm: 35, shoulderDiameterMm: 52 }] });
  assert.equal(v.checked.triangles, 27);
  assert.equal(v.defects.some((d) => d.code === 'bearing.shoulder_exceeds_inner_ring'), true);
  assert.equal(redlineSummary(v).critical, 1);
});

// ── DFM листа, сварки и литья (cad-dfm-sheet-weld-cast.mjs, f4-4-2) ─────────────────────
const sheetModel = (bends, thickness = 2) => run1(weldmentAndSheetFromRcl(`bent_sheet name=кожух thickness=${thickness} width=300 bends=${bends} k=0.44`).operations);
const shellFaces = (model, sid) => new Set([...model.shells.get(model.solids.get(sid).shells[0]).faces]);

test('DFM листа: дуги гиба, полки и толщина из луча внутрь — чистое тело', () => {
  const model = sheetModel('90:2:100;90:2:50');
  const sid = [...model.solids.keys()][0];
  const bg = bendGeometry(model, shellFaces(model, sid));
  assert.deepEqual(bg.axis.map(Math.abs), [0, 1, 0]);
  assert.ok(Math.abs(bg.thicknessMm - 2) < 0.01, `толщина листа ${bg.thicknessMm}`);
  assert.ok(Math.abs(bg.radiusMm - 2) < 0.01);
  assert.deepEqual(bg.radiiMm.map((r) => Math.round(r)), [2, 4]);
  assert.equal(bg.arcs.length, 4);

  const v = dfmSheetWeldCast(model, { solid: sid, process: 'sheet_laser_bend' });
  assert.equal(v.ok, true, JSON.stringify(v.defects));
  assert.deepEqual(v.defects, []);
  assert.equal(v.checked.bendArcs, 4);
  assert.equal(v.checked.flanges, 6);                  // три полки сверху и снизу
  assert.equal(v.checked.wallSamples > 0, true);
  assert.equal(v.rules.bendRadiusRatioMin, 0.8);
  assert.equal(v.rules.flangeRatioMin, 2.5);
  assert.equal(v.rules.holeBendRatioMin, 2);
  assert.equal(dfmSheetWeldCastSummary(v), 'Технологичность листа, сварки и литья: замечаний нет.');

  const one = dfmSheetWeldCastSolid(model, sid, { process: 'sheet_laser_bend' });
  assert.equal(one.solid, sid);
  assert.equal(one.ok, true);
  assert.equal(one.checked.solids, 1);
});

test('DFM листа: короткая полка и малый радиус гиба — точные отношения', () => {
  const short = sheetModel('90:2:3;90:2:50');
  const vs = dfmSheetWeldCast(short, { solid: [...short.solids.keys()][0], process: 'sheet_laser_bend' });
  const fl = vs.defects.filter((d) => d.code === 'dfm.sheet.flange_too_short');
  assert.equal(fl.length, 2);
  assert.equal(fl[0].flangeMm, 3);
  assert.ok(Math.abs(fl[0].ratio - 0.75) < 1e-3, `отношение полки ${fl[0].ratio}`);
  assert.equal(fl[0].limit, 2.5);
  assert.equal(fl[0].standard, 'DIN 6935:2011');
  assert.equal(fl[0].severity, 'error');
  assert.equal(vs.ok, false);

  const small = sheetModel('90:1:100;90:1:50');
  const vr = dfmSheetWeldCast(small, { solid: [...small.solids.keys()][0], process: 'sheet_laser_bend' });
  const rad = vr.defects.filter((d) => d.code === 'dfm.sheet.small_bend_radius');
  assert.equal(rad.length, 1);
  assert.ok(Math.abs(rad[0].radiusMm - 1) < 0.01);
  assert.ok(Math.abs(rad[0].ratio - 0.5) < 1e-3);
  assert.equal(rad[0].limit, 0.8);
  assert.equal(rad[0].standard, 'DIN 6935:2011');
});

test('DFM листа: отверстие у линии гиба (геометрия рёбер «дуга — полка»)', () => {
  const model = sheetModel('90:2:100;90:2:50');
  const sid = [...model.solids.keys()][0];
  const lines = bendLines(model, shellFaces(model, sid));
  assert.ok(lines.length >= 4, `линий гиба ${lines.length}`);
  assert.ok(lines.every((l) => typeof l.edgeId === 'string' && l.a.length === 3));

  const near = dfmSheetWeldCast(model, { solid: sid, process: 'sheet_laser_bend', holes: [{ center: [-98, 100, 0], radiusMm: 1 }] });
  const hb = near.defects.filter((d) => d.code === 'dfm.sheet.hole_to_bend');
  assert.equal(hb.length, 1);
  assert.equal(hb[0].gapMm, 1);
  assert.equal(hb[0].ratio, 0.5);
  assert.equal(hb[0].limit, 2);
  assert.equal(hb[0].standard, 'DIN 6935:2011');
  assert.ok(typeof hb[0].edgeId === 'string' && hb[0].edgeId.length > 0);

  const far = dfmSheetWeldCast(model, { solid: sid, process: 'sheet_laser_bend', holes: [{ center: [-50, 100, 0], radiusMm: 1 }] });
  assert.deepEqual(far.defects.filter((d) => d.code === 'dfm.sheet.hole_to_bend'), []);
});

test('DFM литья: уклоны выемки и тонкая стенка', () => {
  const cube = run1([{ id: 'b', operation: 'createBox', parameters: { x0: 0, y0: 0, z0: 0, x1: 40, y1: 30, z1: 20 } }]);
  const bid = [...cube.solids.keys()][0];
  assert.equal(draftAngles(cube, [...shellFaces(cube, bid)], [0, 0, 1]).length, 4);
  const vb = dfmSheetWeldCast(cube, { solid: bid, process: 'casting', drawAxis: [0, 0, 1] });
  const nd = vb.defects.filter((d) => d.code === 'dfm.casting.no_draft');
  assert.equal(nd.length, 4);
  for (const d of nd) { assert.equal(d.draftDeg, 0); assert.equal(d.limitDeg, 1); assert.equal(d.severity, 'error'); assert.equal(d.standard, 'ISO 8062-3:2023'); }

  const taper = run1([{ id: 'b', operation: 'createExtrude', parameters: { profile: { kind: 'polygon', points: [[0, 0], [40, 0], [40, 30], [0, 30]] }, origin: [0, 0, 0], normal: [0, 0, 1], depth: 20, taperDeg: 5 } }]);
  const tid = [...taper.solids.keys()][0];
  const vt = dfmSheetWeldCast(taper, { solid: tid, process: 'casting', drawAxis: [0, 0, 1] });
  assert.deepEqual(vt.defects.filter((d) => d.code === 'dfm.casting.no_draft'), []);
  assert.ok(draftAngles(taper, [...shellFaces(taper, tid)], [0, 0, 1]).every((a) => Math.abs(a.draftDeg - 5) < 0.1));

  const housing = housingOps(parseElement('shell_housing name=корпус inner=80,60,40 wall=2 flange=20,12 bolt_d=10 feet=30,14').element);
  const hm = run1(housing.operations);
  const hid = [...hm.solids.keys()][0];
  const vh = dfmSheetWeldCast(hm, { solid: hid, process: 'casting', drawAxis: [0, 0, 1] });
  const tw = vh.defects.filter((d) => d.code === 'dfm.casting.thin_wall');
  assert.equal(tw.length, 1);
  assert.equal(tw[0].limitMm, 3);
  assert.ok(Math.abs(tw[0].thicknessMm - 2) < 0.05, `толщина ${tw[0].thicknessMm}`);
  assert.equal(vh.checked.bendArcs, 0);               // у корпуса нет дуг гиба — проверки листа не запускаются
});

test('DFM сварки: доступ горелки (35…55°) и обход вогнутых рёбер', () => {
  const cube = run1([{ id: 'b', operation: 'createBox', parameters: { x0: 0, y0: 0, z0: 0, x1: 40, y1: 30, z1: 20 } }]);
  const bid = [...cube.solids.keys()][0];
  assert.equal(jointTorchAngle([1, 0, 0], [0, 1, 0]), 45);
  // Прямой угол 90° → горелка под 45° — в пределе.
  assert.deepEqual(dfmSheetWeldCast(cube, { solid: bid, joints: [{ id: 'j1', normals: [[1, 0, 0], [0, 1, 0]] }] }).defects.filter((d) => d.code === 'dfm.weld.torch_access'), []);
  // Острый стык 60° → 30° — горелка не подлезет.
  const acute = dfmSheetWeldCast(cube, { solid: bid, joints: [{ id: 'j2', normals: [[1, 0, 0], [Math.cos(Math.PI / 3), Math.sin(Math.PI / 3), 0]] }] });
  const ta = acute.defects.filter((d) => d.code === 'dfm.weld.torch_access');
  assert.equal(ta.length, 1);
  assert.equal(ta[0].torchAngleDeg, 30);
  assert.equal(ta[0].limitMinDeg, 35);
  assert.equal(ta[0].limitMaxDeg, 55);
  assert.equal(ta[0].standard, 'ISO 9692-1:2013');
  // Встык в одной плоскости 180° → 90° — нужна разделка кромок.
  assert.equal(dfmSheetWeldCast(cube, { solid: bid, joints: [{ id: 'j3', normals: [[0, 0, 1], [0, 0, -1]] }] }).defects.filter((d) => d.code === 'dfm.weld.torch_access').length, 1);

  // Обход вогнутых рёбер тела: карман 90° даёт 8 швов под 45° — все проходят.
  const pocket = run1([
    { id: 'box', operation: 'createBox', parameters: { x0: 0, y0: 0, z0: 0, x1: 60, y1: 40, z1: 30 } },
    { id: 'p', operation: 'createCut', parameters: { solid: { $from: 'box', field: 'entities', index: 0 }, profile: { kind: 'polygon', points: [[20, 10], [40, 10], [40, 30], [20, 30]] }, origin: [0, 0, 30], normal: [0, 0, 1], mode: 'blind', depth: 10 } },
  ]);
  const pid = [...pocket.solids.keys()][0];
  const scan = dfmSheetWeldCast(pocket, { solid: pid, scanJoints: true });
  assert.equal(scan.checked.joints, 8);
  assert.deepEqual(scan.defects.filter((d) => d.code === 'dfm.weld.torch_access'), []);
});

test('DFM сварки/литья: резкий перепад сечений соседних стенок > 1:3', () => {
  // Уголок: тонкая вертикальная стенка 10 мм и толстая горизонтальная 40 мм — перепад 1:4 в узле.
  const step = run1([{ id: 'e', operation: 'createExtrude', parameters: {
    profile: { kind: 'polygon', points: [[0, 0], [60, 0], [60, 40], [10, 40], [10, 60], [0, 60]] },
    origin: [0, 0, 0], normal: [0, 0, 1], depth: 40,
  } }]);
  const sid = [...step.solids.keys()][0];
  const weld = dfmSheetWeldCast(step, { solid: sid, process: 'weldment' });
  const ws = weld.defects.filter((d) => d.code === 'dfm.weld.section_step');
  assert.equal(ws.length, 6);                          // тонкая стенка граничит с шестью толстыми
  for (const d of ws) {
    assert.equal(d.severity, 'warning');                 // предупреждение не роняет вердикт
    assert.equal(d.thicknessMm, 40);
    assert.equal(d.thinMm, 10);
    assert.equal(d.ratio, 4);
    assert.equal(d.limit, 3);
    assert.equal(d.standard, 'ISO 5817:2014');
    assert.equal(d.faces.length, 2);
    assert.ok(typeof d.edgeId === 'string' && d.edgeId.length > 0);
  }
  assert.equal(weld.ok, true);
  assert.equal(weld.checked.sectionPairs, 10);
  assert.equal(weld.rules.sectionStepRatioMax, 3);

  // То же тело как отливка: свой предел и своя норма.
  const cast = dfmSheetWeldCast(step, { solid: sid, process: 'casting' });
  const cs = cast.defects.filter((d) => d.code === 'dfm.casting.section_step');
  assert.equal(cs.length, 6);
  for (const d of cs) { assert.equal(d.standard, 'ISO 8062-3:2023'); assert.equal(d.ratio, 4); assert.equal(d.limit, 3); }
  assert.equal(cast.rules.castSectionStepRatioMax, 3);

  // Ровная плита (перепад сечений 1:2 без стенок-торцов) и куб — замечаний нет.
  const plate = run1([box(80, 40, 20)]);
  const pid = [...plate.solids.keys()][0];
  assert.deepEqual(dfmSheetWeldCast(plate, { solid: pid, process: 'weldment' }).defects.filter((d) => d.code === 'dfm.weld.section_step'), []);
  const cube = run1([{ id: 'b', operation: 'createBox', parameters: { x0: 0, y0: 0, z0: 0, x1: 40, y1: 30, z1: 20 } }]);
  const cid = [...cube.solids.keys()][0];
  assert.deepEqual(dfmSheetWeldCast(cube, { solid: cid, process: 'casting', drawAxis: [0, 0, 1] }).defects.filter((d) => d.code === 'dfm.casting.section_step'), []);
  assert.equal(DFM_SHEET_WELD_CAST_DEFECTS['dfm.casting.section_step'].length > 0, true);
  assert.match(dfmSheetWeldCastSummary(weld), /перепад толщины/);
});

test('DFM листа/сварки/литья: правило из базы меняет вердикт', async () => {
  const short = sheetModel('90:2:3;90:2:50');
  const sid = [...short.solids.keys()][0];
  assert.equal(dfmSheetWeldCast(short, { solid: sid, process: 'sheet_laser_bend' }).ok, false);
  setDfmRules({ tables: { eng_dfm_rule: [{ id: 'dfm:sheet:flange-width', process: 'sheet_laser_bend', feature: 'bend', metric: 'flange_radius_ratio', min_value: 0.5, max_value: 100, unit: 'ratio', standard: 'DIN 6935:2011', severity: 'error', source: 'test' }] } });
  try {
    assert.equal(dfmLimit('dfm:sheet:flange-width', 'min'), 0.5);
    assert.deepEqual(dfmSheetWeldCast(short, { solid: sid, process: 'sheet_laser_bend' }).defects.filter((d) => d.code === 'dfm.sheet.flange_too_short'), []);
  } finally {
    await loadDfmRules();
  }
  assert.equal(dfmLimit('dfm:sheet:flange-width', 'min'), 2.5);
  assert.equal(dfmSheetWeldCast(short, { solid: sid, process: 'sheet_laser_bend' }).ok, false);
});

test('DFM листа/сварки/литья: пустое тело — отказ, сводка с замечаниями', () => {
  assert.throws(() => dfmSheetWeldCast({ faces: new Map() }), /пустая или отсутствующая модель/);
  assert.equal(DFM_SHEET_WELD_CAST_DEFECTS['dfm.sheet.hole_to_bend'].length > 0, true);
  const v = dfmSheetWeldCast(sheetModel('90:2:3;90:2:50'), { process: 'sheet_laser_bend' });
  assert.match(dfmSheetWeldCastSummary(v), /полка гиба/);
});
