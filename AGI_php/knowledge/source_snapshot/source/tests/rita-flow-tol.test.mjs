// Клиентское зеркало потоков/тепла и размерных цепей (rita-flow-tol-solver.mjs, f6-1-4): сверка с PHP-решателями
// мозга RitaFlowThermalSolver и RitaToleranceChain до 1e-6 (ai-engineer/12, Эшелон B) и независимая проверка по
// закрытым формулам (Ньютон — Рафсон сети, ε(NTU), ГОСТ 16320), чтобы зеркало было верным и без PHP.
// Запуск: node --test Rita/tests/rita-flow-tol.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { mkdtempSync } from './_tmp.mjs';
import {
  solveFlow, solveTolerance, solveByKind, buildFlowData,
  extractChains, solveAssembly, selectFits,
  RitaFlowThermalSolver, RitaToleranceChain,
} from '../js/solvers/rita-flow-tol-solver.mjs';
import {
  parseFitCode, fitChainLinks, fitClearanceChain, fitsToDrawing, gdtFrames, checkFitCatalog,
} from '../js/solvers/rita-flow-tol-fits.mjs';
import { planFits } from '../../assets/js/cad/drawing/eskd-annotations-svg-dxf.mjs';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

const G = 9.80665;
const RHO = 998.21;
const CP = 4182;
const PVAP = 2339;
const PATM = 101325;

// Справочники картины мира для клиента — те же числа, что строки Rita/kb (99-eng-knowledge-vessels-fluids.sql,
// 99-repair-fluid-network.sql). В PHP они читаются из базы, в браузере приходят снимком через buildFlowData.
const DATA = {
  factor: { npsh_margin_min: 0.5, atmosphere_pa: PATM, gravity: G },
  fluid: {
    water: {
      density: [
        { t: 0, v: 999.84 }, { t: 20, v: 998.21 }, { t: 40, v: 992.22 },
        { t: 60, v: 983.20 }, { t: 80, v: 971.79 }, { t: 100, v: 958.35 },
      ],
      dynamic_viscosity: [
        { t: 0, v: 1.792e-3 }, { t: 20, v: 1.002e-3 }, { t: 40, v: 0.653e-3 },
        { t: 60, v: 0.467e-3 }, { t: 80, v: 0.355e-3 }, { t: 100, v: 0.282e-3 },
      ],
      specific_heat: [{ t: 20, v: 4182 }, { t: 60, v: 4185 }],
      vapor_pressure: [
        { t: 20, v: 2339 }, { t: 40, v: 7384 }, { t: 60, v: 19946 },
        { t: 80, v: 47373 }, { t: 100, v: 101325 },
      ],
    },
  },
  local_loss: { 'elbow_90/long_radius': 0.3, 'elbow_90/short_radius': 0.9, 'gate_valve/open': 0.15 },
  roughness: { carbon_steel: 0.00005, carbon_steel_used: 0.0002 },
};

const fluidBlock = { name: 'water', density: RHO, viscosity: 1.002e-3, cp: CP, vapor_pressure: PVAP, temperature_c: 20 };

const pipe = (extra = {}) => ({
  network: {
    nodes: [
      { id: 'a', head: 10, fixed: true },
      { id: 'b', head: 0, fixed: true },
    ],
    branches: [{ id: 'p', from: 'a', to: 'b', length_m: 100, diameter_m: 0.2, zeta: 0, R: 1000, ...extra }],
  },
  fluid: fluidBlock,
});

const pumpScene = (extra = {}) => ({
  ambient_K: 293.15,
  fluid: 'water',
  network: {
    nodes: [
      { id: 'tank', head: 0, fixed: true },
      { id: 'load', power_w: 1500, limit_K: 350 },
    ],
    branches: [
      { id: 'pump', from: 'tank', to: 'load', kind: 'pump', length_m: 0, diameter_m: 0.05,
        pump: { head0_m: 20, a: 5000, efficiency: 0.7, npsh_r_m: 4, suction_node: 'tank' } },
      { id: 'return', from: 'load', to: 'tank', length_m: 0, diameter_m: 0.05, R: 200000 },
    ],
    velocity_limit_mps: 10,
  },
  thermal: {
    exchangers: [{ id: 'cooler', hot_node: 'load', cold_node: 'ambient', k_w_m2k: 500, area_m2: 0.5 }],
  },
  ...extra,
});

// ---------------------------------------------------------------------------------------------
// PHP-решатели одним процессом
// ---------------------------------------------------------------------------------------------

function phpFlow(scenes) {
  const memDir = mkdtempSync(path.join(os.tmpdir(), 'rita-flow-tol-'));
  const code = `
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/competences/engineering/solvers/RitaFlowThermalSolver.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $scenes = json_decode(stream_get_contents(STDIN), true);
    $out = [];
    foreach ($scenes as $s) $out[] = (new RitaFlowThermalSolver($m))->solve($s);
    echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
  const r = spawnSync('php', ['-d', 'memory_limit=512M', '-r', code], {
    cwd: root,
    input: JSON.stringify(scenes),
    encoding: 'utf8',
    maxBuffer: 1 << 26,
    env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

function phpTolerance(cases) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaToleranceChain.php';
    $cases = json_decode(stream_get_contents(STDIN), true);
    $out = [];
    foreach ($cases as $c) {
      if ($c['gaps'] !== null) $out[] = (new RitaToleranceChain())->solve($c['chain'], $c['gaps']);
      else $out[] = (new RitaToleranceChain())->solve($c['chain']);
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
  const r = spawnSync('php', ['-r', code], {
    cwd: root,
    input: JSON.stringify(cases),
    encoding: 'utf8',
    maxBuffer: 1 << 24,
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

/** Рекурсивная сверка ответов: числа — до 1e-6 от масштаба, остальное — точно. */
function compare(actual, expected, at, errors) {
  if (typeof expected === 'number') {
    if (typeof actual !== 'number' || !Number.isFinite(actual)) { errors.push(`${at}: не число`); return; }
    const tol = 1e-6 * Math.max(1, Math.abs(expected), Math.abs(actual));
    if (Math.abs(actual - expected) > tol) errors.push(`${at}: JS ${actual} ≠ PHP ${expected}`);
    return;
  }
  if (expected === null || typeof expected !== 'object') {
    if (actual !== expected) errors.push(`${at}: JS ${JSON.stringify(actual)} ≠ PHP ${JSON.stringify(expected)}`);
    return;
  }
  if (Array.isArray(expected)) {
    if (!Array.isArray(actual) || actual.length !== expected.length) { errors.push(`${at}: длина`); return; }
    expected.forEach((v, k) => compare(actual[k], v, `${at}[${k}]`, errors));
    return;
  }
  if (typeof actual !== 'object' || actual === null) { errors.push(`${at}: не объект`); return; }
  for (const key of new Set([...Object.keys(expected), ...Object.keys(actual)])) compare(actual[key], expected[key], `${at}.${key}`, errors);
}

function close(actual, expected, message, tol = 1e-6) {
  const scale = Math.max(1, Math.abs(expected));
  assert.ok(Math.abs(actual - expected) <= tol * scale, `${message}: получено ${actual}, ждали ${expected}`);
}

// ---------------------------------------------------------------------------------------------
// Потоки и тепло
// ---------------------------------------------------------------------------------------------

/** Сцены сверки PHP ↔ JS (явная жидкость — без базы; имя жидкости и потери — со справочниками). */
function flowCases() {
  const continuity = pipe();
  continuity.network.nodes = [
    { id: 'tank', head: 10, fixed: true },
    { id: 'user', demand: 0.001 },
  ];
  continuity.network.branches = [{ id: 'line', from: 'tank', to: 'user', length_m: 0, diameter_m: 0.2, R: 1000 }];

  const local = pipe();
  local.network.branches = [{ id: 'p', from: 'a', to: 'b', length_m: 100, diameter_m: 0.2, zeta: 0, component: 'elbow_90', state: 'long_radius' }];

  const rough = pipe();
  rough.network.branches = [{ id: 'p', from: 'a', to: 'b', length_m: 100, diameter_m: 0.2, zeta: 0, material: 'carbon_steel' }];
  const branched = {
    fluid: fluidBlock,
    network: {
      nodes: [
        { id: 'tank', head: 10, fixed: true },
        { id: 'b', demand: 0.001 },
        { id: 'c', demand: 0.002 },
      ],
      branches: [
        { id: 'line_b', from: 'tank', to: 'b', length_m: 0, diameter_m: 0.2, R: 1000 },
        { id: 'line_c', from: 'tank', to: 'c', length_m: 0, diameter_m: 0.2, R: 2000 },
      ],
    },
  };

  const counterflow = pumpScene();
  counterflow.network.nodes.push({ id: 'cold', head: 0, fixed: true, fixed_temp_K: 293.2 });
  counterflow.thermal.exchangers[0].cold_node = 'cold';
  counterflow.thermal.exchangers[0].flow_cold_m3s = 0.0005;

  const wall = {
    ambient_K: 293.15,
    fluid: fluidBlock,
    network: {
      nodes: [
        { id: 'tank', head: 0, fixed: true },
        { id: 'motor', power_w: 800, limit_K: 400 },
      ],
      branches: [{ id: 'line', from: 'tank', to: 'motor', length_m: 0, diameter_m: 0.05, R: 500 }],
    },
    thermal: {
      walls: [{ id: 'case', node: 'motor', k_w_m2k: 12, area_m2: 0.4, fin_area_m2: 0.2, fin_efficiency: 0.9 }],
    },
  };

  const free = pumpScene();
  free.network.nodes[0].fixed = false;
  free.network.nodes[1].fixed = false;

  const badDiameter = pumpScene();
  badDiameter.network.branches[0].diameter_m = 0;

  const badNode = pumpScene();
  badNode.network.branches[1].to = 'nowhere';

  const badThermal = pumpScene();
  badThermal.thermal.exchangers[0].hot_node = 'nowhere';

  const noAmbient = pumpScene();
  delete noAmbient.ambient_K;

  return [
    { name: 'ветвь с явным сопротивлением', scene: pipe() },
    { name: 'неразрывность свободного узла', scene: continuity },
    { name: 'насос, NPSH и теплообмен', scene: pumpScene() },
    { name: 'разветвлённая сеть', scene: branched },
    { name: 'местные потери из картины мира', scene: local },
    { name: 'шероховатость материала трубы', scene: rough },
    { name: 'противоточная холодная сторона', scene: counterflow },
    { name: 'стенка с оребрением и предел температуры', scene: wall },
    { name: 'отказ: все узлы свободны', scene: free },
    { name: 'отказ: нулевой диаметр', scene: badDiameter },
    { name: 'отказ: узел ветви не найден', scene: badNode },
    { name: 'отказ: узел теплообменника не найден', scene: badThermal },
    { name: 'отказ: нет температуры среды', scene: noAmbient },
    { name: 'отказ: пустая сцена', scene: {} },
  ];
}

test('JS-зеркало потока совпадает с PHP на 14 сценах до 1e-6', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const cases = flowCases();
  const php = phpFlow(cases.map((c) => c.scene));
  const errors = [];
  cases.forEach((c, i) => {
    const js = solveFlow(c.scene, DATA);
    compare(js, php[i], c.name, errors);
  });
  assert.deepEqual(errors, []);
});

test('JS-поток: ветвь Q = sqrt(ΔH/R), давление ρ·g·H, класс RitaFlowThermalSolver', () => {
  const out = solveFlow(pipe(), DATA);
  assert.equal(out.ok, true, out.error);
  close(out.flow_m3s.p, Math.sqrt(10 / 1000), 'Q');
  close(out.pressures_pa.a, RHO * G * 10, 'p_a');
  close(out.pressures_pa.b, 0, 'p_b');
  assert.equal(out.iterations, 1);
  assert.equal(new RitaFlowThermalSolver(DATA).solve(pipe()).flow_m3s.p, out.flow_m3s.p);
  assert.equal(solveByKind('flow', pipe(), DATA).flow_m3s.p, out.flow_m3s.p);
});

test('JS-поток: рабочая точка насоса, NPSH и установившаяся температура', () => {
  const out = solveFlow(pumpScene(), DATA);
  assert.equal(out.ok, true, out.error);
  const q = Math.sqrt(20 / 205000);
  close(out.flow_m3s.pump, q, 'Q насоса');
  const p = out.pumps[0];
  close(p.head_m, 200000 * q * q, 'напор = потери контура');
  close(p.hydraulic_power_w, RHO * G * q * (20 - 5000 * q * q), 'гидравлическая мощность');
  close(p.shaft_power_w, p.hydraulic_power_w / 0.7, 'мощность на валу');
  const area = (Math.PI * 0.05 * 0.05) / 4;
  const v = q / area;
  const npshA = (PATM - PVAP) / (RHO * G) + (v * v) / (2 * G);
  close(p.npsh_a_m, npshA, 'NPSH_a');
  close(p.margin_m, npshA - 4, 'запас');
  close(p.required_margin_m, 0.5, 'требуемый запас');
  assert.equal(out.npsh.passed, true);
  const ch = RHO * CP * q;
  const g = (1 - Math.exp(-250 / ch)) * ch;
  close(out.temps_K.load, 293.15 + 1500 / g, 'T нагрузки');
  close(out.thermal.exchangers[0].heat_w, 1500, 'снятое тепло');
  close(out.thermal.balance_error_w, 0, 'баланс');
  assert.equal(out.checks.find((c) => c.kind === 'temperature').passed, true);
  assert.equal(out.checks.find((c) => c.kind === 'velocity').passed, true);
});

test('JS-поток: местное сопротивление и шероховатость меняют расход как у PHP', () => {
  const friction = (extra = {}) => {
    const s = pipe();
    s.network.branches = [{ id: 'p', from: 'a', to: 'b', length_m: 100, diameter_m: 0.2, zeta: 0, ...extra }];
    return s;
  };
  const base = solveFlow(friction(), DATA);
  const withLoss = solveFlow(friction({ component: 'elbow_90', state: 'long_radius' }), DATA);
  assert.ok(withLoss.flow_m3s.p < base.flow_m3s.p, 'с отводом расход меньше');
  const withRough = solveFlow(friction({ material: 'carbon_steel' }), DATA);
  assert.ok(withRough.flow_m3s.p < base.flow_m3s.p, 'с трением о стенку расход меньше');
  assert.ok(withRough.branches[0].friction_factor > 0, 'коэффициент Дарси найден');
  assert.ok(withLoss.branches[0].head_loss_m > base.branches[0].head_loss_m, 'потери выросли');
});

test('JS-поток: отказы — кодом без выдумок', () => {
  assert.equal(solveFlow({}, DATA).error, 'input');
  const noFluid = pumpScene();
  delete noFluid.fluid;
  assert.equal(solveFlow(noFluid, DATA).error, 'fluid');
  const noData = pumpScene();
  assert.equal(solveFlow(noData, null).error, 'fluid', 'без справочников имя жидкости не разрешается');
  const free = pumpScene();
  free.network.nodes[0].fixed = false;
  free.network.nodes[1].fixed = false;
  assert.equal(solveFlow(free, DATA).error, 'network.reference');
});

test('buildFlowData: строки снимка дают те же справочники, что база PHP', () => {
  const data = buildFlowData({
    rita_eng_flow_factor: [
      { factor_kind: 'npsh_margin_min', value: 0.5, verified: 1 },
      { factor_kind: 'gravity', value: G, verified: 1 },
      { factor_kind: 'ignored', value: 7, verified: 0 },
    ],
    rita_eng_fluid_property: [
      { fluid: 'water', property: 'density', temperature_c: 20, value: 998.21, unit: 'kg/m3', verified: 1 },
    ],
    rita_eng_fluid_curve: [
      { fluid: 'water', property: 'dynamic_viscosity', temperature_c: 20, value: 1.002, unit: 'mPa.s', verified: 1 },
      { fluid: 'water', property: 'specific_heat', temperature_c: 20, value: 4182, unit: 'J/(kg.K)', verified: 1 },
      { fluid: 'water', property: 'vapor_pressure', temperature_c: 20, value: 2339, unit: 'Pa', verified: 1 },
    ],
    rita_eng_local_loss: [{ component: 'elbow_90', state: 'long_radius', zeta: 0.3, verified: 1 }],
    rita_eng_roughness: [{ material: 'carbon_steel', roughness_mm: 0.05, verified: 1 }],
  });
  assert.equal(data.factor.npsh_margin_min, 0.5);
  assert.equal(data.factor.ignored, undefined, 'непроверенные строки не берутся');
  assert.equal(data.fluid.water.dynamic_viscosity[0].v, 1.002e-3, 'мПа·с приведены к СИ');
  assert.equal(data.local_loss['elbow_90/long_radius'], 0.3);
  assert.equal(data.roughness.carbon_steel, 0.00005);
  const out = solveFlow(pumpScene(), data);
  assert.equal(out.ok, true, out.error);
  close(out.pumps[0].required_margin_m, 0.5, 'запас NPSH из собранных справочников');
});

// ---------------------------------------------------------------------------------------------
// Размерные цепи
// ---------------------------------------------------------------------------------------------

const chainSample = {
  links: [
    { nominal: 50, es: 0.1, ei: 0, sign: 1 },
    { nominal: 20, es: 0, ei: -0.05, sign: -1 },
    { nominal: 20, es: 0, ei: -0.05, sign: -1 },
  ],
  gap_min: 9.9,
  gap_max: 10.2,
};

test('JS-зеркало размерной цепи совпадает с PHP на 6 случаях до 1e-6', { skip: !hasPhp && 'нет php' }, () => {
  const cases = [
    { chain: chainSample, gaps: null },
    { chain: { ...chainSample, gap_max: 0.05 }, gaps: null },
    { chain: { links: chainSample.links }, gaps: null },
    { chain: { links: [] }, gaps: null },
    { chain: { links: [{ nominal: 10, es: -0.1, ei: 0, sign: 1 }] }, gaps: null },
    { chain: chainSample.links, gaps: { gap_min: 0.05, gap_max: 0.15 } },
  ];
  const php = phpTolerance(cases);
  const errors = [];
  cases.forEach((c, i) => {
    const js = c.gaps !== null ? solveTolerance(c.chain, c.gaps) : solveTolerance(c.chain);
    compare(js, php[i], `tol[${i}]`, errors);
  });
  assert.deepEqual(errors, []);
});

test('JS-цепь: замыкающее звено, допуск и проверка зазора по ГОСТ 16320', () => {
  const out = solveTolerance(chainSample);
  assert.equal(out.ok, true, out.error);
  assert.equal(out.nominal, 10);
  assert.equal(out.es, 0.2);
  assert.equal(out.ei, 0);
  assert.equal(out.tolerance, 0.2);
  assert.equal(out.min_abs, 10);
  assert.equal(out.max_abs, 10.2);
  assert.equal(out.pass, true);
  assert.equal(new RitaToleranceChain().solve(chainSample).nominal, 10);
  assert.equal(solveByKind('tol', chainSample).nominal, 10);
  assert.equal(solveByKind('tol', { chain: chainSample.links, gaps: { gap_min: 9.9, gap_max: 10.2 } }).pass, true);
  assert.equal(solveByKind('tol', chainSample, DATA).pass, true, 'справочники цепи не мешают');
});

test('JS-цепь: отказы и пределы зазора — кодом и null', () => {
  assert.equal(solveTolerance({ links: [] }).error, 'empty chain');
  assert.equal(solveTolerance({ links: [{ nominal: 10, es: -0.1, ei: 0, sign: 1 }] }).error, 'negative tolerance');
  const out = solveTolerance({ links: chainSample.links });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.pass, null);
  assert.equal(out.gap_min, null);
  assert.equal(out.gap_max, null);
  assert.equal(solveTolerance(chainSample, { gap_min: 0.2, gap_max: 0.1 }).error, 'gap_min is greater than gap_max');
  assert.equal(solveTolerance({ links: chainSample.links, limits: { gap_min: 9.9, gap_max: 10.2 } }).pass, true);
});

// ---------------------------------------------------------------------------------------------
// Зеркало извлечения цепей и подбора посадок (f6-2-4): сверка PHP ↔ JS
// ---------------------------------------------------------------------------------------------

/** Прямой вызов метода PHP RitaToleranceChain для списка случаев `{a, o}`. */
function phpTolMethod(method, cases) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaToleranceChain.php';
    $cases = json_decode(stream_get_contents(STDIN), true);
    $out = [];
    foreach ($cases as $c) {
      $s = new RitaToleranceChain();
      $out[] = $s->${method}($c['a'], $c['o'] ?? []);
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
  const r = spawnSync('php', ['-r', code], {
    cwd: root, input: JSON.stringify(cases), encoding: 'utf8', maxBuffer: 1 << 24,
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

const tolAsm = {
  parts: [
    { id: 'housing', features: {
      left: { axis: 'x', at: 0 },
      right: { axis: 'x', at: 100, es: 0.1, ei: -0.1 },
    } },
    { id: 'shaft', features: {
      shoulder: { axis: 'x', at: 0, es: 0.05, ei: -0.05 },
      end: { axis: 'x', at: 99.5 },
    } },
  ],
  mates: [
    { id: 'm1', kind: 'coincident', bodyA: 'housing', a: 'left', bodyB: 'shaft', b: 'shoulder' },
    { id: 'm2', kind: 'coincident', bodyA: 'housing', a: 'right', bodyB: 'shaft', b: 'end' },
  ],
};

const fitCatalogSample = [
  { designation: 'H7/g6', hole_class: 'H7', shaft_class: 'g6', application: 'free_rotation', clearance_min_um: 18, clearance_max_um: 68 },
  { designation: 'H7/k6', hole_class: 'H7', shaft_class: 'k6', application: 'transition_centering', clearance_min_um: -18, clearance_max_um: 25 },
  { designation: 'H7/p6', hole_class: 'H7', shaft_class: 'p6', application: 'interference', clearance_min_um: -51, clearance_max_um: -2 },
  { designation: 'H8/f7', hole_class: 'H8', shaft_class: 'f7', application: 'running', clearance_min_um: 25, clearance_max_um: 95 },
];

test('JS-зеркало извлечения 1D-цепей совпадает с PHP на сценах сборки', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const gaps = { target_gap_min: 0.35, target_gap_max: 0.65 };
  const cases = [
    { a: tolAsm, o: {} },
    { a: tolAsm, o: gaps },
    { a: {
      parts: [
        { id: 'A', features: { a0: { axis: 'x', at: 0 }, a1: { axis: 'x', at: 50 } } },
        { id: 'B', features: { b0: { axis: 'x', at: 0 }, b1: { axis: 'x', at: 49.5, es: 0.1, ei: 0 } } },
      ],
      mates: [
        { kind: 'coincident', bodyA: 'A', a: 'a0', bodyB: 'B', b: 'b0' },
        { kind: 'coincident', bodyA: 'A', a: 'a1', bodyB: 'B', b: 'b1' },
      ],
    }, o: {} },
    { a: { parts: [{ id: 'A', features: { f: { axis: 'x', at: 0 } } }],
      mates: [{ kind: 'coincident', bodyA: 'A', a: 'nope', bodyB: 'A', b: 'f' }] }, o: {} },
    { a: {}, o: {} },
    { a: tolAsm, o: { axes: ['y'] } },
  ];
  const php = phpTolMethod('extract', cases);
  const errors = [];
  cases.forEach((c, i) => compare(extractChains(c.a, c.o), php[i], `extract[${i}]`, errors));
  assert.deepEqual(errors, []);
});

test('JS-зеркало сводки сборки (solveAssembly) совпадает с PHP, включая вероятностный режим', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const gaps = { target_gap_min: 0.35, target_gap_max: 0.65 };
  const cases = [
    { a: tolAsm, o: gaps },
    { a: tolAsm, o: { ...gaps, mode: 'probabilistic' } },
    { a: tolAsm, o: { target_gap_min: 0.4, target_gap_max: 0.65 } },
  ];
  const php = phpTolMethod('solveAssembly', cases);
  const errors = [];
  cases.forEach((c, i) => compare(solveAssembly(c.a, c.o), php[i], `assembly[${i}]`, errors));
  assert.deepEqual(errors, []);
});

test('JS-зеркало автоподбора посадок (selectFits) совпадает с PHP', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const needs = [
    { application: 'free_rotation', limit: 1 },
    { kind: 'interference' },
    { target_clearance_um: 50 },
    { application: 'nope' },
    { hole_class: 'H7', limit: 4 },
  ];
  const cases = needs.map((a) => ({ a, o: fitCatalogSample }));
  const php = phpTolMethod('selectFits', cases);
  const errors = [];
  needs.forEach((n, i) => compare(selectFits(n, fitCatalogSample), php[i], `selectFits[${i}]`, errors));
  assert.deepEqual(errors, []);
});

// ---------------------------------------------------------------------------------------------
// Связка посадок с чертёжными модулями (f6-2-4): fits.mjs (ISO 286) и cad-gdt.mjs (рамки)
// ---------------------------------------------------------------------------------------------

test('связка: стандартная посадка даёт звенья цепи и предельный зазор по ISO 286 (fits.mjs)', () => {
  assert.deepEqual(parseFitCode('H7/k6'), { hole: 'H7', shaft: 'k6' });
  assert.deepEqual(parseFitCode('k6'), { hole: null, shaft: 'k6' });
  assert.deepEqual(parseFitCode('H7'), { hole: 'H7', shaft: null });
  assert.equal(parseFitCode('не посадка'), null);

  const c = fitChainLinks(40, 'H7', 'k6');
  assert.equal(c.ok, true, c.error);
  assert.equal(c.designation, 'H7/k6');
  close(c.hole.es, 0.025, 'отверстие H7: ES');
  close(c.hole.ei, 0, 'отверстие H7: EI');
  close(c.shaft.es, 0.018, 'вал k6: es');
  close(c.shaft.ei, 0.002, 'вал k6: ei');
  close(c.clearance.min_um, -18, 'наименьший зазор (натяг) 18 мкм', 1e-6);
  close(c.clearance.max_um, 23, 'наибольший зазор 23 мкм', 1e-6);
  assert.equal(c.clearance.character, 'transition');

  // звенья цепи (отверстие +, вал −) дают то же замыкающее звено, что и характеристика посадки
  const fc = fitClearanceChain(40, 'H7', 'k6');
  assert.equal(fc.chain.ok, true, fc.chain.error);
  close(fc.chain.nominal, 0, 'номинал замыкающего звена');
  close(fc.chain.min_abs, -0.018, 'наименьший зазор цепи', 1e-9);
  close(fc.chain.max_abs, 0.023, 'наибольший зазор цепи', 1e-9);
  close(fc.chain.tolerance, 0.041, 'допуск посадки');

  const g6 = fitChainLinks(30, 'H7', 'g6');
  assert.equal(g6.clearance.character, 'clearance');
  close(g6.clearance.min_um, 7, 'H7/g6 Ø30: зазор от 7 мкм', 1e-6);
  close(g6.clearance.max_um, 41, 'H7/g6 Ø30: зазор до 41 мкм', 1e-6);

  assert.equal(fitChainLinks(40, 'H7', 'zz9').ok, false, 'непокрытая посадка — отказ');
  assert.equal(fitChainLinks(0, 'H7', 'k6').error, 'diameter');
});

test('связка: посадки решателя → разметка листа ЕСКД (planFits), рамки — cad-gdt.mjs', () => {
  const selected = [
    { designation: 'H7/k6', hole_class: 'H7', shaft_class: 'k6', clearance_min_um: -18, clearance_max_um: 23 },
  ];
  const { fits, warnings } = fitsToDrawing(selected, { diameter: 40 });
  assert.deepEqual(warnings, []);
  assert.equal(fits[0].d, 40);
  assert.equal(fits[0].hole, 'H7');
  assert.equal(fits[0].shaft, 'k6');
  assert.equal(fits[0].kind, 'fit');

  const planned = planFits({ assembly: true, metadata: { fits } });
  assert.equal(planned[0].label, '⌀40 H7/k6', 'дробь посадки на сборочном листе');
  assert.equal(planned[0].character, 'transition');
  assert.equal(planned[0].deviation, 'переходная: натяг до 18 · зазор до 23 мкм');

  const g = gdtFrames([
    { d: 40, sym: 'position', val: 0.05, datums: 'ABC' },
    { d: 40, sym: 'runout', val: 0.03 },
    { d: 40, sym: 'nope', val: 0.02 },
  ]);
  assert.equal(g.gdt[0].text, 'Ø0,05', 'позиционный допуск — с диаметральной зоной');
  assert.equal(g.gdt[0].glyph, '⌖');
  assert.equal(g.gdt[1].text, '0,03', 'биение — без префикса');
  assert.equal(g.gdt[1].glyph, '↗');
  assert.ok(g.warnings.includes('gdt.2.sym'), 'неизвестный вид — предупреждение');

  const noDiameter = fitsToDrawing(selected);
  assert.deepEqual(noDiameter.fits, []);
  assert.ok(noDiameter.warnings.includes('fit.0.diameter'), 'без номинала разметки нет');
});

test('связка: сверка справочника картины мира с ISO 286 — совпадение и дрейф', () => {
  const good = checkFitCatalog([
    { designation: 'H7/k6', hole_class: 'H7', shaft_class: 'k6', clearance_min_um: -18, clearance_max_um: 23 },
  ], 40);
  assert.equal(good.ok, true);
  assert.equal(good.items[0].consistent, true);
  close(good.items[0].standard_um[0], -18, 'ISO 286: наименьший зазор', 1e-6);
  close(good.items[0].standard_um[1], 23, 'ISO 286: наибольший зазор', 1e-6);

  const drift = checkFitCatalog([
    { designation: 'H7/k6', hole_class: 'H7', shaft_class: 'k6', clearance_min_um: -10, clearance_max_um: 30 },
  ], 40);
  assert.equal(drift.items[0].consistent, false);
  assert.ok(drift.warnings.includes('fit.0.drift'), 'расхождение — дрейф, не отказ');
});
