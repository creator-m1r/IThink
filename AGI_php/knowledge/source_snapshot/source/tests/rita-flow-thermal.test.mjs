// Гидравлическая и тепловая сеть (RitaFlowThermalSolver, f6-1-3): узловой метод Ньютона — Рафсона, насос с NPSH и
// теплообмен (ai-engineer/15, §3в; ai-engineer/04, §4). Единицы СИ: м, м³/с, Па, К, Вт.
// Запуск: node --test Rita/tests/rita-flow-thermal.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdirSync, rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

const G = 9.80665;
const RHO = 998.21;
const CP = 4182;
const PVAP = 2339;
const PATM = 101325;

function php(code, input) {
  const memDir = path.join(os.tmpdir(), `rita-flow-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=512M', '-r', code], {
      cwd: root,
      input: JSON.stringify(input),
      encoding: 'utf8',
      maxBuffer: 1 << 26,
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

function solve(scene) {
  return php(`
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/competences/engineering/solvers/RitaFlowThermalSolver.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $scene = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaFlowThermalSolver($m))->solve($scene), JSON_UNESCAPED_UNICODE);`, scene);
}

function close(actual, expected, message, tol = 1e-4) {
  const scale = Math.max(1, Math.abs(expected));
  assert.ok(Math.abs(actual - expected) <= tol * scale, `${message}: получено ${actual}, ждали ${expected}`);
}

const pipe = (extra = {}) => ({
  network: {
    nodes: [
      { id: 'a', head: 10, fixed: true },
      { id: 'b', head: 0, fixed: true },
    ],
    branches: [{ id: 'p', from: 'a', to: 'b', length_m: 100, diameter_m: 0.2, zeta: 0, R: 1000, ...extra }],
  },
  fluid: { name: 'water', density: RHO, viscosity: 1.002e-3, cp: CP, vapor_pressure: PVAP, temperature_c: 20 },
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

test('ветвь с явным сопротивлением: Q = sqrt(ΔH/R), давление и напор по узлам', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(pipe());
  assert.equal(out.ok, true, out.error);
  close(out.flow_m3s.p, Math.sqrt(10 / 1000), 'Q = sqrt(ΔH/R)');
  close(out.pressures_pa.a, RHO * G * 10, 'p_a = ρ·g·H');
  close(out.pressures_pa.b, 0, 'p_b = 0');
  assert.equal(out.iterations, 1);
  assert.equal(out.nodes.find((n) => n.id === 'a').fixed, true);
});

test('неразрывность в свободном узле: расход равен отбору, напор падает на R·Q²', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const scene = pipe({
    R: 1000,
  });
  scene.network.nodes = [
    { id: 'tank', head: 10, fixed: true },
    { id: 'user', demand: 0.001 },
  ];
  scene.network.branches = [{ id: 'line', from: 'tank', to: 'user', length_m: 0, diameter_m: 0.2, R: 1000 }];
  delete scene.network.branches[0].zeta;
  const out = solve(scene);
  assert.equal(out.ok, true, out.error);
  close(out.flow_m3s.line, 0.001, 'Q = demand');
  close(out.nodes.find((n) => n.id === 'user').head_m, 10 - 1000 * 1e-6, 'H = H_tank − R·Q²');
});

test('насос: рабочая точка H0 − aQ² = R·Q², мощность и кавитационный запас', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(pumpScene());
  assert.equal(out.ok, true, out.error);
  const q = Math.sqrt(20 / 205000);
  close(out.flow_m3s.pump, q, 'Q насоса');
  close(out.flow_m3s.return, q, 'Q обратной линии');
  const p = out.pumps[0];
  close(p.head_m, 20 - 5000 * q * q, 'рабочий напор');
  close(p.head_m, 200000 * q * q, 'напор = потери контура');
  close(p.hydraulic_power_w, RHO * G * q * (20 - 5000 * q * q), 'гидравлическая мощность');
  close(p.shaft_power_w, p.hydraulic_power_w / 0.7, 'мощность на валу');
  const area = Math.PI * 0.05 * 0.05 / 4;
  const v = q / area;
  const npshA = (PATM - PVAP) / (RHO * G) + v * v / (2 * G);
  close(p.npsh_a_m, npshA, 'NPSH_a');
  close(p.margin_m, npshA - 4, 'NPSH_a − NPSH_r');
  close(p.required_margin_m, 0.5, 'требуемый запас из картины мира');
  assert.equal(out.npsh.passed, true);
  assert.equal(out.checks.find((c) => c.kind === 'npsh').passed, true);
  close(out.pressures_pa.tank, 0, 'давление в баке');
  close(out.pressures_pa.load, RHO * G * 200000 * q * q, 'давление в узле нагрузки');
});

test('теплообмен: установившаяся температура из Q = ε·C_min·(T − T_среды) и баланс тепла', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve(pumpScene());
  assert.equal(out.ok, true, out.error);
  const q = out.flow_m3s.pump;
  const ch = RHO * CP * q;
  const ua = 500 * 0.5;
  const ntu = ua / ch;
  const eff = 1 - Math.exp(-ntu);
  const g = eff * ch;
  const t = 293.15 + 1500 / g;
  const loadTemp = out.temps_K.load;
  close(loadTemp, t, 'температура нагрузки', 1e-6);
  const hx = out.thermal.exchangers[0];
  close(hx.conductance_w_k, g, 'G = ε·C_min', 1e-6);
  close(hx.heat_w, 1500, 'снятое тепло равно выделению', 1e-6);
  close(out.thermal.total_source_w, 1500, 'источники');
  close(out.thermal.total_removed_w, 1500, 'стоки');
  close(out.thermal.balance_error_w, 0, 'баланс', 1e-6);
  close(hx.dt_ln_K, loadTemp - 293.15, 'ΔT_ln при постоянной среде');
  assert.equal(out.checks.find((c) => c.kind === 'temperature').passed, true);
  assert.equal(out.checks.find((c) => c.kind === 'velocity').passed, true);
});

test('местные потери из картины мира: отвод elbow_90 long_radius увеличивает сопротивление', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const base = pipe();
  base.network.nodes = [{ id: 'a', head: 10, fixed: true }, { id: 'b', head: 0, fixed: true }];
  base.network.branches = [{ id: 'p', from: 'a', to: 'b', length_m: 100, diameter_m: 0.2, zeta: 0 }];
  const lost = structuredClone(base);
  lost.network.branches[0].component = 'elbow_90';
  lost.network.branches[0].state = 'long_radius';
  const a = solve(base);
  const b = solve(lost);
  assert.equal(a.ok, true, a.error);
  assert.equal(b.ok, true, b.error);
  assert.ok(b.flow_m3s.p < a.flow_m3s.p, `с местным сопротивлением расход меньше: ${b.flow_m3s.p} < ${a.flow_m3s.p}`);
  assert.ok(b.branches[0].head_loss_m > a.branches[0].head_loss_m, 'потери выросли');
});

test('нехватка NPSH: проверка не проходит, но расчёт остаётся верным', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const scene = pumpScene();
  scene.network.branches[0].pump.npsh_r_m = 30;
  const out = solve(scene);
  assert.equal(out.ok, true, out.error);
  assert.equal(out.pumps[0].passed, false);
  assert.equal(out.checks.find((c) => c.kind === 'npsh').passed, false);
  assert.ok(out.npsh_margin_m < 0);
});

test('разветвлённая сеть: два свободных узла, расход каждого равен своему отбору', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const scene = {
    fluid: { name: 'water', density: RHO, viscosity: 1.002e-3, cp: CP, vapor_pressure: PVAP, temperature_c: 20 },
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
  const out = solve(scene);
  assert.equal(out.ok, true, out.error);
  close(out.flow_m3s.line_b, 0.001, 'Q_b = 0,001');
  close(out.flow_m3s.line_c, 0.002, 'Q_c = 0,002');
  close(out.nodes.find((n) => n.id === 'b').head_m, 10 - 1000 * 1e-6, 'H_b');
  close(out.nodes.find((n) => n.id === 'c').head_m, 10 - 2000 * 4e-6, 'H_c');
  assert.ok(out.iterations > 0);
});

test('теплообмен с конечной теплоёмкостью холодной стороны: противоточная эффективность', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const scene = pumpScene();
  scene.network.nodes.push({ id: 'cold', head: 0, fixed: true, fixed_temp_K: 293.2 });
  scene.thermal.exchangers[0].cold_node = 'cold';
  scene.thermal.exchangers[0].flow_cold_m3s = 0.0005;
  const out = solve(scene);
  assert.equal(out.ok, true, out.error);
  const q = out.flow_m3s.pump;
  const ch = RHO * CP * q;
  const cc = RHO * CP * 0.0005;
  const cmin = Math.min(ch, cc);
  const cr = cmin / Math.max(ch, cc);
  const ntu = 250 / cmin;
  const ex = Math.exp(-ntu * (1 - cr));
  const eff = (1 - ex) / (1 - cr * ex);
  const g = eff * cmin;
  close(out.thermal.exchangers[0].effectiveness, eff, 'ε противоточная', 1e-6);
  close(out.temps_K.load, 293.2 + 1500 / g, 'T нагрузки при конечной холодной стороне', 1e-6);
  close(out.thermal.exchangers[0].heat_w, 1500, 'тепло снято', 1e-6);
  assert.ok(Number.isFinite(out.thermal.exchangers[0].dt_ln_K));
});

test('отказы — кодом: вход, жидкость, опора напоров, диаметр, узел, тепло', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  assert.equal(solve({}).error, 'input');

  const noFluid = pumpScene();
  delete noFluid.fluid;
  assert.equal(solve(noFluid).error, 'fluid');

  const allFree = pumpScene();
  allFree.network.nodes[0].fixed = false;
  allFree.network.nodes[1].fixed = false;
  assert.equal(solve(allFree).error, 'network.reference');

  const badDiameter = pumpScene();
  badDiameter.network.branches[0].diameter_m = 0;
  assert.equal(solve(badDiameter).error, 'branch.diameter');

  const badNode = pumpScene();
  badNode.network.branches[1].to = 'nowhere';
  assert.equal(solve(badNode).error, 'network.node');

  const badThermal = pumpScene();
  badThermal.thermal.exchangers[0].hot_node = 'nowhere';
  assert.equal(solve(badThermal).error, 'thermal.node');

  const noAmbient = pumpScene();
  delete noAmbient.ambient_K;
  assert.equal(solve(noAmbient).error, 'thermal.ambient');
});

test('порт solver.flow: пример проходит контракт, вызов из RitaPorts — настоящий путь', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = php(`
    require_once 'Rita/brain/ports/RitaPorts.php';
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, getenv('RITA_MEMORY_DIR'));
    $ctx = new RitaPorts($m);
    $port = $ctx->port('solver.flow');
    $self = $port->selfCheck();
    $res = $port->call(FlowThermalPort::SAMPLE);
    echo json_encode(['self' => $self, 'out' => $res], JSON_UNESCAPED_UNICODE);`, null);
  assert.deepEqual(out.self, [], 'пример держит контракт');
  assert.equal(out.out.ok, true, out.out.error);
  assert.equal(out.out.pumps.length, 1);
  assert.ok(out.out.temps_K.load > 293.15, 'нагрузка нагрета');
  assert.ok(Object.keys(out.out.pressures_pa).includes('tank'));
});
