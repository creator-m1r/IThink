// Автоизвлечение 1D-размерных цепей вдоль осей сборки из графа сопряжений (RitaToleranceChain, f6-2-1):
// детали с именованными гранями (положение `at` и отклонения `es`/`ei` по оси) и сопряжения `coincident`/`distance`.
// Цепь — замкнутый контур графа граней; замыкающее звено физически (f6-2-2): A_Δ = Σ ξᵢ Aᵢ, E_cΔ = Σ ξᵢ E_ci,
// T_Δ = Σ Tᵢ (максимум-минимум) либо T_Δ = t·√(Σ ξᵢ²kᵢ²(Tᵢ/3)²) (вероятностный ГОСТ 16320), es = E_cΔ ± T_Δ/2.
// Автоподбор посадок ГОСТ 25346 по функции сопряжения. Единицы — мм.
// Запуск: node --test Rita/tests/rita-tolerance.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { mkdtempSync } from './_tmp.mjs';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function call(method, payload, options = {}) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaToleranceChain.php';
    $in = json_decode(stream_get_contents(STDIN), true);
    $s = new RitaToleranceChain();
    echo json_encode($s->${method}($in['a'], $in['o'] ?? []), JSON_UNESCAPED_UNICODE);`;
  const r = spawnSync('php', ['-r', code], {
    cwd: root,
    input: JSON.stringify({ a: payload, o: options }),
    encoding: 'utf8',
    maxBuffer: 1 << 24,
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

const close = (a, e, m, tol = 1e-9) => assert.ok(Math.abs(a - e) <= tol, `${m}: получено ${a}, ждали ${e}`);
const linkOf = (chain, part) => chain.links.find((l) => l.kind === 'part' && l.part === part);

// RitaRobustSweep (f6-2-3): матрица чувствительностей ∂g_k/∂x_i и тест перегрузки ±20 % — прямой вызов модуля.
function sweepCall(model, options = {}) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaRobustSweep.php';
    $in = json_decode(stream_get_contents(STDIN), true);
    echo json_encode((new RitaRobustSweep())->sweep($in['m'], $in['o']), JSON_UNESCAPED_UNICODE);`;
  const r = spawnSync('php', ['-r', code], {
    cwd: root,
    input: JSON.stringify({ m: model, o: options }),
    encoding: 'utf8',
    maxBuffer: 1 << 24,
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}


// Вал в расточке корпуса: корпус 100 ± 0,1; вал 99,5 ± 0,05; зазор = 100 − 99,5 = 0,5 (мин-макс ±0,15).
const housingShaft = {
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

test('вал в расточке: одна цепь вдоль x, замыкающее звено и знаки звеньев', { skip: !hasPhp && 'нет php' }, () => {
  const out = call('extract', housingShaft);
  assert.equal(out.ok, true, out.error);
  assert.deepEqual(out.axes, ['x']);
  assert.equal(out.chains.length, 1);
  const c = out.chains[0];
  assert.equal(c.axis, 'x');
  close(c.nominal, 0.5, 'номинал замыкающего звена');
  close(c.es, 0.15, 'верхнее отклонение');
  close(c.ei, -0.15, 'нижнее отклонение');
  close(c.tolerance, 0.3, 'допуск максимума-минимума = 0,2 + 0,1');
  close(c.min_abs, 0.35, 'наименьший зазор');
  close(c.max_abs, 0.65, 'наибольший зазор');
  assert.equal(c.link_count, 4, 'два размера + два сопряжения');
  assert.equal(c.pass, null, 'пределы не заданы');
  assert.ok(c.parts.includes('housing') && c.parts.includes('shaft'));
  const h = linkOf(c, 'housing');
  const s = linkOf(c, 'shaft');
  assert.equal(h.sign, 1, 'корпус — увеличивающее звено');
  assert.equal(s.sign, -1, 'вал — уменьшающее звено');
  close(h.nominal, 100, 'размер корпуса');
  close(s.nominal, 99.5, 'размер вала');
});

test('пределы зазора: проход и отказ по нижней/верхней границе', { skip: !hasPhp && 'нет php' }, () => {
  const pass = call('solveAssembly', housingShaft, { target_gap_min: 0.35, target_gap_max: 0.65 });
  assert.equal(pass.ok, true, pass.error);
  assert.equal(pass.chains[0].pass, true);
  assert.equal(pass.passed, 1);
  assert.equal(pass.failed, 0);
  assert.equal(pass.gap_min, 0.35);
  assert.equal(pass.gap_max, 0.65);

  const low = call('solveAssembly', housingShaft, { target_gap_min: 0.4, target_gap_max: 0.65 });
  assert.equal(low.chains[0].pass, false, 'наименьший зазор 0,35 < 0,4');

  const high = call('solveAssembly', housingShaft, { target_gap_min: 0.35, target_gap_max: 0.6 });
  assert.equal(high.chains[0].pass, false, 'наибольший зазор 0,65 > 0,6');
  assert.equal(high.failed, 1);
});

test('две независимые цепи на одной оси — обе извлекаются', { skip: !hasPhp && 'нет php' }, () => {
  const asm = {
    parts: [
      { id: 'A', features: { a0: { axis: 'x', at: 0 }, a1: { axis: 'x', at: 100, es: 0.1, ei: -0.1 } } },
      { id: 'B', features: { b0: { axis: 'x', at: 0 }, b1: { axis: 'x', at: 99.5, es: 0.05, ei: -0.05 } } },
      { id: 'C', features: { c0: { axis: 'x', at: 0 }, c1: { axis: 'x', at: 50 } } },
      { id: 'D', features: { d0: { axis: 'x', at: 0 }, d1: { axis: 'x', at: 49 } } },
    ],
    mates: [
      { kind: 'coincident', bodyA: 'A', a: 'a0', bodyB: 'B', b: 'b0' },
      { kind: 'coincident', bodyA: 'A', a: 'a1', bodyB: 'B', b: 'b1' },
      { kind: 'coincident', bodyA: 'C', a: 'c0', bodyB: 'D', b: 'd0' },
      { kind: 'coincident', bodyA: 'C', a: 'c1', bodyB: 'D', b: 'd1' },
    ],
  };
  const out = call('extract', asm);
  assert.equal(out.ok, true, out.error);
  assert.equal(out.chains.length, 2);
  const [first, second] = out.chains;
  close(first.nominal, 0.5, 'цепь A–B');
  close(first.tolerance, 0.3, 'цепь A–B: допуск');
  close(second.nominal, 1, 'цепь C–D');
  close(second.tolerance, 0, 'цепь C–D: без допусков');
});

test('ось y — отдельная цепь; разноосное сопряжение не связывает', { skip: !hasPhp && 'нет php' }, () => {
  const asm = {
    parts: [
      { id: 'P', features: { p0: { axis: 'y', at: 0 }, p1: { axis: 'y', at: 30, es: 0.2, ei: -0.2 } } },
      { id: 'Q', features: { q0: { axis: 'y', at: 0 }, q1: { axis: 'y', at: 29 } } },
    ],
    mates: [
      { kind: 'coincident', bodyA: 'P', a: 'p0', bodyB: 'Q', b: 'q0' },
      { kind: 'coincident', bodyA: 'P', a: 'p1', bodyB: 'Q', b: 'q1' },
    ],
  };
  const out = call('extract', asm);
  assert.equal(out.ok, true, out.error);
  assert.deepEqual(out.axes, ['y']);
  assert.equal(out.chains.length, 1);
  close(out.chains[0].nominal, 1, 'зазор по y');
  close(out.chains[0].es, 0.2, 'верхнее отклонение');
  close(out.chains[0].ei, -0.2, 'нижнее отклонение');
});

test('зазор задан сопряжением distance (offset) — входит в цепь', { skip: !hasPhp && 'нет php' }, () => {
  const asm = {
    parts: [
      { id: 'H', features: { l: { axis: 'x', at: 0 }, r: { axis: 'x', at: 100 } } },
      { id: 'S', features: { sh: { axis: 'x', at: 0 }, en: { axis: 'x', at: 98 } } },
    ],
    mates: [
      { kind: 'coincident', bodyA: 'H', a: 'l', bodyB: 'S', b: 'sh' },
      { kind: 'distance', bodyA: 'H', a: 'r', bodyB: 'S', b: 'en', offset: 0.5 },
    ],
  };
  const out = call('extract', asm);
  assert.equal(out.ok, true, out.error);
  assert.equal(out.chains.length, 1);
  close(out.chains[0].nominal, 2.5, '100 − 98 + 0,5');
  close(out.chains[0].tolerance, 0, 'без допусков');
});

test('дерево без контуров — цепей нет, но ok=true', { skip: !hasPhp && 'нет php' }, () => {
  const asm = {
    parts: [
      { id: 'A', features: { a0: { axis: 'x', at: 0 }, a1: { axis: 'x', at: 100 } } },
      { id: 'B', features: { b0: { axis: 'x', at: 0 }, b1: { axis: 'x', at: 30 } } },
    ],
    mates: [{ kind: 'coincident', bodyA: 'A', a: 'a1', bodyB: 'B', b: 'b0' }],
  };
  const out = call('extract', asm);
  assert.equal(out.ok, true, out.error);
  assert.equal(out.chains.length, 0);
});

test('цепь сходится с методом максимума-минимума RitaToleranceChain::solve', { skip: !hasPhp && 'нет php' }, () => {
  const out = call('extract', housingShaft);
  const chain = out.chains[0];
  const solved = call('solve', { links: chain.links });
  assert.equal(solved.ok, true, solved.error);
  close(solved.nominal, chain.nominal, 'номинал через solve = номинал извлечённой цепи');
  assert.equal(chain.links.length, 4);
});

test('отказы — кодом: вход, деталь, грань, размер, сопряжение', { skip: !hasPhp && 'нет php' }, () => {
  const cases = [
    [{}, 'input'],
    [{ parts: [] }, 'input'],
    [{ parts: [{ id: '' }] }, 'part.0.id'],
    [{ parts: [{ id: 'A', features: [] }] }, 'part.A.features'],
    [{ parts: [{ id: 'A', features: { f: { at: 0 } } }] }, 'part.A.feature.f.axis'],
    [{ parts: [{ id: 'A', features: { f: { axis: 'x' } } }] }, 'part.A.feature.f.at'],
    [{ parts: [{ id: 'A', features: { f: { axis: 'x', at: 0, es: -0.1, ei: 0 } } }] }, 'part.A.feature.f.tolerance'],
    [{ parts: [{ id: 'A', features: { f: { axis: 'x', at: 0 } } }],
      mates: [{ kind: 'coincident', bodyA: 'A', a: 'nope', bodyB: 'A', b: 'f' }] }, 'mate.0.a'],
    [{ parts: [{ id: 'A', features: { f: { axis: 'x', at: 0 } } }],
      mates: [{ kind: 'coincident', bodyA: 'A', a: 'f', bodyB: 'A', b: 'nope' }] }, 'mate.0.b'],
  ];
  for (const [input, code] of cases) {
    const out = call('extract', input);
    assert.equal(out.ok, false, `ждали отказ ${code}`);
    assert.equal(out.error, code);
    assert.ok(!/[а-яё]/i.test(out.error), `причина кодом: ${out.error}`);
  }
});

// Порт solver.tol — настоящий вход: память разворачивается из картины мира, посадки читаются из rita_eng_fit.
function portCall(input) {
  const mem = mkdtempSync(path.join(os.tmpdir(), 'rita-tol-port-'));
  const code = `
    putenv('RITA_AUTOSYNC=off');
    require 'Rita/brain/infra/RitaMemory.php';
    require 'Rita/brain/ports/RitaPorts.php';
    $in = json_decode(stream_get_contents(STDIN), true);
    $m = RitaMemory::open(':memory:');
    $m->deploy(null, $in['mem']);
    $ctx = new RitaPorts($m);
    echo json_encode($ctx->port('solver.tol')->call($in['call']), JSON_UNESCAPED_UNICODE);`;
  const r = spawnSync('php', ['-r', code], {
    cwd: root,
    input: JSON.stringify({ mem, call: input }),
    encoding: 'utf8',
    maxBuffer: 1 << 24,
  });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

test('вероятностный ГОСТ 16320: допуск от разброса звеньев и доля выхода за поле', { skip: !hasPhp && 'нет php' }, () => {
  const ex = call('extract', housingShaft);
  const chain = ex.chains[0];
  const prob = call('solve', { links: chain.links, mode: 'probabilistic' });
  assert.equal(prob.ok, true, prob.error);
  assert.equal(prob.mode, 'probabilistic');
  const sigma = Math.sqrt(chain.links.reduce((s, l) => s + (l.es - l.ei) ** 2 / 9, 0));
  close(prob.tolerance, 3 * sigma, 'T_Δ = t·σ_Δ', 1e-9);
  close(prob.prob_reject, 0.0027, 'доля за полем при t = 3', 1e-5);

  const asm = call('solveAssembly', housingShaft, { mode: 'probabilistic' });
  assert.equal(asm.mode, 'probabilistic');
  assert.equal(asm.chains[0].mode, 'probabilistic');
  close(asm.chains[0].prob_reject, 0.0027, 'доля по цепи сборки', 1e-5);
  close(asm.prob_reject, 0.0027, 'доля по сборке', 1e-5);
});

const fitCatalog = [
  { designation: 'H7/g6', hole_class: 'H7', shaft_class: 'g6', application: 'free_rotation', clearance_min_um: 18, clearance_max_um: 68 },
  { designation: 'H7/k6', hole_class: 'H7', shaft_class: 'k6', application: 'transition_centering', clearance_min_um: -18, clearance_max_um: 25 },
  { designation: 'H7/p6', hole_class: 'H7', shaft_class: 'p6', application: 'interference', clearance_min_um: -51, clearance_max_um: -2 },
  { designation: 'H8/f7', hole_class: 'H8', shaft_class: 'f7', application: 'running', clearance_min_um: 25, clearance_max_um: 95 },
];

test('автоподбор посадки ГОСТ 25346 по функции сопряжения, виду и номиналу', { skip: !hasPhp && 'нет php' }, () => {
  const free = call('selectFits', { application: 'free_rotation', limit: 1 }, fitCatalog);
  assert.equal(free.ok, true, free.error);
  assert.equal(free.fits[0].designation, 'H7/g6');
  assert.equal(free.fits[0].shaft_class, 'g6', 'регистр вала сохранён');
  assert.equal(free.count, 1);

  const inter = call('selectFits', { kind: 'interference' }, fitCatalog);
  assert.ok(inter.fits.length >= 1 && inter.fits.every((f) => f.clearance_max_um <= 0), 'натяг только при зазорах ≤ 0');

  const near = call('selectFits', { target_clearance_um: 50 }, fitCatalog);
  assert.equal(near.fits[0].designation, 'H7/g6', 'номинал 43 ближе к 50, чем 60');

  const bad = call('selectFits', { application: 'nope' }, fitCatalog);
  assert.equal(bad.ok, true);
  assert.equal(bad.fits.length, 0);
});

test('порт solver.tol: реальный путь — посадки и вероятностный расчёт из картины мира', { skip: !hasPhp && 'нет php' }, () => {
  const sel = portCall({ action: 'select_fits', assembly: [], need: { application: 'free_rotation', limit: 1 } });
  assert.equal(sel.ok, true, sel.error);
  assert.equal(sel.fits[0].designation, 'H7/g6');
  assert.equal(sel.fits[0].application, 'free_rotation');

  const asm = {
    parts: housingShaft.parts,
    mates: [
      { id: 'm1', kind: 'coincident', bodyA: 'housing', a: 'left', bodyB: 'shaft', b: 'shoulder', application: 'transition_centering' },
      { id: 'm2', kind: 'coincident', bodyA: 'housing', a: 'right', bodyB: 'shaft', b: 'end' },
    ],
  };
  const solved = portCall({ action: 'solve_assembly', assembly: asm, options: { mode: 'probabilistic' } });
  assert.equal(solved.mode, 'probabilistic');
  assert.equal(solved.fits[0].designation, 'H7/k6', 'посадка по функции сопряжения из справочника');
  close(solved.chains[0].prob_reject, 0.0027, 'вероятностный расчёт через порт', 1e-5);
});

test('порт solver.tol: плоский вход документа 10 — цепь звеньев без сборки', { skip: !hasPhp && 'нет php' }, () => {
  const links = [
    { nominal: 50, es: 0.1, ei: 0, sign: 1 },
    { nominal: 20, es: 0, ei: -0.05, sign: -1 },
    { nominal: 20, es: 0, ei: -0.05, sign: -1 },
  ];
  const solved = portCall({ chain_links: links, target_gap_min: 9.9, target_gap_max: 10.2 });
  assert.equal(solved.ok, true, solved.error);
  close(solved.nominal, 10, 'замыкающее звено');
  close(solved.es, 0.2, 'верхнее отклонение');
  close(solved.ei, 0, 'нижнее отклонение');
  close(solved.tolerance, 0.2, 'допуск максимума-минимума');
  close(solved.min_abs, 10, 'наименьший зазор');
  close(solved.max_abs, 10.2, 'наибольший зазор');
  assert.equal(solved.gap_min, 9.9);
  assert.equal(solved.gap_max, 10.2);
  assert.equal(solved.pass, true);
  assert.deepEqual(solved.fits, [], 'у плоского входа посадок нет');

  const same = portCall({ action: 'solve', chain_links: links, options: { gap_min: 9.9, gap_max: 10.2 } });
  close(same.nominal, 10, 'явное действие solve даёт то же');

  const prob = portCall({ chain_links: links, mode: 'probabilistic' });
  assert.equal(prob.mode, 'probabilistic');
  close(prob.prob_reject, 0.0027, 'доля за тремя сигмами', 1e-5);

  // связка с чертёжной разметкой: посадка несёт и классы ГОСТ, и имена сторон (hole/shaft) для fits.mjs
  const sel = portCall({ action: 'select_fits', assembly: [], need: { application: 'free_rotation', limit: 1 } });
  assert.equal(sel.fits[0].hole_class, 'H7');
  assert.equal(sel.fits[0].hole, 'H7', 'имя стороны для разметки ЕСКД');
  assert.equal(sel.fits[0].shaft, 'g6');
});

// ---- f6-2-3: RitaRobustSweep — матрица ∂g_k/∂x_i и тест перегрузки +20 % ----

test('RitaRobustSweep: матрица чувствительностей совпадает с формулой', { skip: !hasPhp && 'нет php' }, () => {
  const model = {
    variables: [
      { name: 'P', value: 1000, kind: 'load' },
      { name: 'L', value: 500 },
      { name: 'W', value: 50000 },
    ],
    constraints: [{ name: 'stress', expression: 'P*L/W - 20' }],
  };
  const out = sweepCall(model);
  assert.equal(out.ok, true, out.error);
  assert.deepEqual(out.variables.map((v) => v.name), ['P', 'L', 'W']);
  assert.deepEqual(out.constraints.map((c) => c.name), ['stress']);
  close(out.constraints[0].g, -10, 'g = P·L/W − 20');
  assert.equal(out.constraints[0].passed, true);

  const row = out.jacobian[0];
  close(row[0], 500 / 50000, '∂g/∂P = L/W');
  close(row[1], 1000 / 50000, '∂g/∂L = P/W');
  close(row[2], -1000 * 500 / 50000 ** 2, '∂g/∂W = −P·L/W²');

  // Эластичность S = (x/g)·∂g/∂x: нагрузка и длина тянут условие вниз (−1), момент сопротивления — вверх (+1).
  const el = Object.fromEntries(out.gradients.map((g) => [g.variable, g.elasticity]));
  close(el.P, -1, 'S_P', 1e-8);
  close(el.L, -1, 'S_L', 1e-8);
  close(el.W, 1, 'S_W', 1e-8);
  close(out.gradients[0].share, 1 / 3, 'доля влияния |S|/Σ|S|', 1e-6);
});

test('RitaRobustSweep: перегрузка +20 % — robust, fragile и violated', { skip: !hasPhp && 'нет php' }, () => {
  const base = (limit) => ({
    variables: [
      { name: 'P', value: 1000, kind: 'load' },
      { name: 'L', value: 500 },
      { name: 'W', value: 50000 },
    ],
    constraints: [{ name: 'stress', expression: `P*L/W - ${limit}` }],
  });

  const robust = sweepCall(base(20));
  assert.equal(robust.ok, true, robust.error);
  assert.equal(robust.overload.factor, 0.2);
  assert.deepEqual(robust.loads, ['P']);
  assert.equal(robust.overload.up.passed, true, 'при +20 % условие ещё выполнено');
  close(robust.overload.up.min_margin, 8, 'запас при 1,2·P: 20 − 12');
  close(robust.overload.reserve, 1.0, 'запас до отказа = 10/10', 1e-6);
  assert.equal(robust.robustness.status, 'robust');

  const fragile = sweepCall(base(10.5));
  assert.equal(fragile.robustness.status, 'fragile', 'запас 0,05 < порог 0,1');
  assert.equal(fragile.overload.up.passed, false, 'при +20 % условие нарушено: 12 − 10,5 > 0');
  close(fragile.robustness.reserve, 0.05, 'запас до отказа = 0,5/10', 1e-6);

  const violated = sweepCall(base(8));
  assert.equal(violated.robustness.status, 'violated', 'условие нарушено уже в основе');
  assert.equal(violated.constraints[0].passed, false);
});

test('порт solver.tol: robust_sweep — чувствительности зазора и перегрузка +20 %', { skip: !hasPhp && 'нет php' }, () => {
  const out = portCall({ action: 'robust_sweep', assembly: housingShaft, options: { target_gap_min: 0.3, target_gap_max: 0.7 } });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.constraints.length, 2, 'нижняя и верхняя границы зазора');
  // базовый зазор 0,35…0,65 лежит внутри 0,3…0,7, условия с запасом 0,05
  close(out.constraints[0].g, 0.3 - 0.35, 'gap_min − min_abs');
  close(out.constraints[1].g, 0.65 - 0.7, 'max_abs − gap_max');
  assert.equal(out.constraints[0].passed, true);
  assert.equal(out.constraints[1].passed, true);

  // чувствительность нижней границы к номиналам звеньев ∂/∂n = −ξ: у увеличивающего −1, у уменьшающего +1
  const lowN = out.gradients.filter((g) => g.constraint === 'gap_low' && /^n\d+$/.test(g.variable)).map((g) => g.gradient);
  assert.ok(lowN.some((v) => Math.abs(v + 1) < 1e-9), 'увеличивающее звено даёт −1');
  assert.ok(lowN.some((v) => Math.abs(v - 1) < 1e-9), 'уменьшающее звено даёт +1');
  assert.ok(out.loads.length > 0 && out.loads.every((n) => /^e[si]\d+$/.test(n)), 'нагрузки — отклонения звеньев');

  assert.equal(out.overload.up.passed, true, 'зазор остаётся в поле при +20 % отклонений');
  assert.equal(out.robustness.status, 'robust');

  assert.equal(portCall({ action: 'robust_sweep', assembly: housingShaft }).error, 'gap_bounds', 'без пределов — отказ кодом');
});
