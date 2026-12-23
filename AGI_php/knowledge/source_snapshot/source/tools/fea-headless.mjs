#!/usr/bin/env node
// МКЭ без страницы: сцена → треугольники → воксели → расчёт ядром src/fea (Rita/docs/82-CONSCIOUS-V2.md, D-428m).
//
//   node Rita/tools/fea-headless.mjs --spec=spec.json
//   node Rita/tools/fea-headless.mjs --spec=-            (спецификация из stdin)
//
// Спецификация:
// {
//   "analysis": "static" | "modal" | "buckling" | "thermal",
//   "shape": { "type": "box", "size": [100, 10, 10], "at": [0, 0, 0] },   // мм
//   "material": "steel" | "steel3" | "aluminum" | … | { E, nu, yield, rho, … },
//   "element_mm": 5,                       // необязательно: иначе по числу элементов
//   "supports": [{ "face": "-x", "mode": "fixed" | "slide" }],
//   "loads": [{ "face": "+z", "kind": "force", "force": [0, 0, -100] } |
//             { "face": "+z", "kind": "pressure", "pressure": 1 }],
//   "gravity": [0, 0, -9810],              // мм/с²
//   "modes": 6, "buckles": 3
// }
// Ответ: JSON с метриками расчёта (напряжения, запас, перемещения, реакции, частоты, множитель).
// Единицы: мм, Н, МПа, Гц. Ничего не пишет на диск.
import { readFileSync } from 'node:fs';
import { voxelize, buildMesh, surfaceOnFace, solve, solveModal, solveBuckling, solveThermal } from '../../src/fea/fea.js';
import { FEA_MATERIALS, materialError, elementSize } from '../../src/fea/materials.js';

const arg = (k, d) => { const a = process.argv.find((x) => x.startsWith(`--${k}=`)); return a ? a.slice(k.length + 3) : d; };
const specArg = arg('spec', '');
if (!specArg) { console.error('нужен --spec=файл.json или --spec=-'); process.exit(2); }
const spec = JSON.parse(readFileSync(specArg === '-' ? 0 : specArg, 'utf8'));
const fail = (m) => { console.error(m); process.exit(1); };

const analysis = String(spec.analysis ?? 'static');
if (!['static', 'modal', 'buckling', 'thermal'].includes(analysis)) fail(`unknown analysis: ${analysis}`);

// Материал: имя из справочника или свои свойства.
const material = typeof spec.material === 'string' ? FEA_MATERIALS[spec.material] : spec.material;
if (!material) fail(`unknown material: ${spec.material}`);
const mErr = materialError(material);
if (mErr) fail(mErr);

// Тело: пока коробка — точные треугольники каждой грани (мм).
const shape = spec.shape ?? { type: 'box', size: [100, 10, 10], at: [0, 0, 0] };
if (shape.type !== 'box') fail('shape.type: пока только box');
const [L, B, H] = shape.size.map(Number);
const [ox, oy, oz] = (shape.at ?? [0, 0, 0]).map(Number);
if (!(L > 0 && B > 0 && H > 0)) fail('shape.size: положительные размеры');

const v = (x, y, z) => [ox + x, oy + y, oz + z];
const p000 = v(0, 0, 0), p100 = v(L, 0, 0), p110 = v(L, B, 0), p010 = v(0, B, 0);
const p001 = v(0, 0, H), p101 = v(L, 0, H), p111 = v(L, B, H), p011 = v(0, B, H);
const faces = {
  '-x': [p000, p001, p011, p010], '+x': [p100, p101, p111, p110],
  '-y': [p000, p001, p101, p100], '+y': [p010, p011, p111, p110],
  '-z': [p000, p010, p110, p100], '+z': [p001, p011, p111, p101],
};
const quadTris = ([a, b, c, d]) => [...a, ...b, ...c, ...a, ...c, ...d];
const faceTris = Object.fromEntries(Object.entries(faces).map(([k, q]) => [k, quadTris(q)]));
const allTris = Object.values(faceTris).flat();

const h = Number(spec.element_mm) > 0 ? Number(spec.element_mm) : elementSize(allTris, Number(spec.elements) > 0 ? Number(spec.elements) : 20000);
const vox = voxelize(allTris, h);
const mesh = buildMesh(vox);
if (!mesh.elems.length) fail('сетка пуста: уменьшите element_mm');

const surfaceOf = (faceName) => {
  const tris = faceTris[faceName];
  if (!tris) fail(`unknown face: ${faceName}`);
  return surfaceOnFace(mesh, vox, tris);
};
const supports = (spec.supports ?? []).map((s) => {
  const surface = surfaceOf(String(s.face));
  if (!surface.length) fail(`грань ${s.face} не нашлась в сетке`);
  return { surface, mode: s.mode === 'slide' ? 'slide' : 'fixed' };
});
const loads = (spec.loads ?? []).map((l) => {
  const surface = surfaceOf(String(l.face));
  if (!surface.length) fail(`грань ${l.face} не нашлась в сетке`);
  if (l.kind === 'pressure') return { surface, pressure: Number(l.pressure) || 0 };
  const f = (l.force ?? [0, 0, 0]).map(Number);
  return { surface, force: f };
});
const gravity = Array.isArray(spec.gravity) ? spec.gravity.map(Number) : null;

const out = { analysis, material: material.label ?? 'custom', element_mm: +h.toFixed(3), elements: mesh.elems.length, nodes: mesh.nNodes };
if (analysis === 'static' || analysis === 'buckling') {
  const r = solve(vox, mesh, material, { supports, loads, gravity });
  const sm = r?.summary;
  if (!sm) fail(r?.error ?? 'solve failed');
  out.static = { converged: r.converged, iterations: r.iterations, residual: r.residual,
    max_mises_mpa: sm.maxStressMPa, p99_mises_mpa: sm.stress99MPa, safety: sm.safetyFactor,
    max_disp_mm: sm.maxDisplacementMm, mass_kg: sm.massKg, applied_n: sm.appliedN, reaction_n: sm.reactionN,
    reactions_n: sm.reactionsN };
  if (analysis === 'buckling') {
    const b = solveBuckling(vox, mesh, material, { supports, loads, gravity, buckles: Number(spec.buckles) || 3 });
    out.buckling = b?.summary ? { critical_factor: b.summary.criticalFactor, factors: b.summary.factors, critical_load_n: b.summary.criticalLoadN } : { error: b?.error ?? 'buckling failed' };
  }
} else if (analysis === 'modal') {
  const r = solveModal(vox, mesh, material, { supports, modes: Number(spec.modes) || 6 });
  out.modal = r?.summary ? { frequencies_hz: r.summary.frequenciesHz, effective_mass: r.summary.effectiveMass, mass_kg: r.summary.massKg } : { error: r?.error ?? 'modal failed' };
} else {
  const r = solveThermal(vox, mesh, material, {
    temperatures: (spec.temperatures ?? []).map((t) => ({ surface: surfaceOf(String(t.face)), T: Number(t.T) })),
    fluxes: (spec.fluxes ?? []).map((f) => ({ surface: surfaceOf(String(f.face)), power: Number(f.power) })),
    volumePower: Number(spec.volumePower) || 0,
  });
  out.thermal = r?.summary ? { min_c: r.summary.minTempC, max_c: r.summary.maxTempC, overheat: r.summary.overheat,
    balance_error: r.summary.balanceError, max_flux_wm2: r.summary.maxFluxWm2 } : { error: r?.error ?? 'thermal failed' };
}
console.log(JSON.stringify(out));
