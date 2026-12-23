// Зеркала инженерных решателей сверяются с PHP-решателями мозга на одних и тех же задачах: расхождение
// ответов — не более 1e-6 (ai-engineer/12, Эшелон B; ai-engineer/04, 15, 21). Плоская рама —
// Rita/js/solvers/rita-frame-solver.mjs ↔ RitaFrameSolver; валы, подшипники и соединения —
// Rita/js/solvers/rita-shaft-joint-solver.mjs ↔ RitaShaftSolver / RitaBearing / RitaKeyJoint /
// RitaBoltJoint / RitaWeldJoint. Отдельно те же JS-решатели проверяются по аналитике (Тимошенко,
// Анурьев), чтобы зеркало было верным и без PHP. Запуск:
//   node --test Rita/tests/rita-solvers-parity.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdirSync, rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import { solveFrame, RitaFrameSolver } from '../js/solvers/rita-frame-solver.mjs';
import {
  solveShaft,
  solveBearing,
  solveKeyJoint,
  solveBoltJoint,
  solveWeldJoint,
  solveByKind,
  RitaShaftSolver,
  RitaKeyJoint,
  RitaBoltJoint,
  RitaWeldJoint,
} from '../js/solvers/rita-shaft-joint-solver.mjs';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const E = 210000;
const A = 500;
const I = 200000;
const G_SHEAR = 80000;
const AS = 1600;
const RHO = 7.85e-6; // кг/мм³ (сталь)
const G_MM = 9806.65; // мм/с²

/** Сцены сверки: консоль, две опоры, Г-рама, механизмы, распределённая нагрузка, наклонный стержень. */
const SCENES = [
  {
    name: 'консольная балка',
    scene: {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [{ node: 1, fy: -1000 }],
    },
  },
  {
    name: 'две шарнирные опоры, сила посередине',
    scene: {
      nodes: [[0, 0], [500, 0], [1000, 0]],
      elements: [
        { i: 0, j: 1, E, A, I, releases: { i: ['rz'] } },
        { i: 1, j: 2, E, A, I, releases: { j: ['rz'] } },
      ],
      supports: [{ node: 0, fix: ['ux', 'uy'] }, { node: 2, fix: ['ux', 'uy'] }],
      loads: [{ node: 1, fy: -1000 }],
    },
  },
  {
    name: 'Г-образная рама',
    scene: {
      nodes: [[0, 0], [0, 1000], [1000, 1000]],
      elements: [{ i: 0, j: 1, E, A, I }, { i: 1, j: 2, E, A, I }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [{ node: 2, fy: -1000 }],
    },
  },
  {
    name: 'механизм: нет закрепления поворота',
    scene: {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I }],
      supports: [{ node: 0, fix: ['ux', 'uy'] }],
      loads: [{ node: 1, fy: -1000 }],
    },
  },
  {
    name: 'две стойки без горизонтальной связи',
    scene: {
      nodes: [[0, 0], [0, 1000], [1000, 0], [1000, 1000]],
      elements: [{ i: 0, j: 1, E, A, I }, { i: 2, j: 3, E, A, I }],
      supports: [{ node: 0, fix: ['ux', 'uy'] }, { node: 2, fix: ['ux', 'uy'] }],
      loads: [{ node: 1, fx: -100 }],
    },
  },
  {
    name: 'шарнирно опёртая балка под равномерной нагрузкой',
    scene: {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I, q: -5, releases: { i: ['rz'], j: ['rz'] } }],
      supports: [{ node: 0, fix: ['ux', 'uy'] }, { node: 1, fix: ['ux', 'uy'] }],
      loads: [],
    },
  },
  {
    name: 'консоль под равномерной нагрузкой',
    scene: {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I, q: -5 }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [],
    },
  },
  {
    name: 'гибкая консоль из 60 стержней',
    scene: (() => {
      const step = 1000;
      const count = 60;
      const nodes = [];
      for (let k = 0; k <= count; k++) nodes.push([k * step, 0]);
      const elements = [];
      for (let k = 0; k < count; k++) elements.push({ i: k, j: k + 1, E, A: 572, I: 26000 });
      return {
        nodes,
        elements,
        supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
        loads: [{ node: count, fy: -100 }],
      };
    })(),
  },
  {
    name: 'наклонная консоль под силой (проекции и угол стержня)',
    scene: {
      nodes: [[0, 0], [1000, 1000]],
      elements: [{ i: 0, j: 1, E, A, I }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [{ node: 1, fx: 400, fy: -800 }],
    },
  },
  {
    name: 'консоль под сосредоточенным моментом',
    scene: {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [{ node: 1, mz: 500000 }],
    },
  },
  {
    name: 'Г-рама с равномерной нагрузкой на ригель',
    scene: {
      nodes: [[0, 0], [0, 1200], [1500, 1200]],
      elements: [{ i: 0, j: 1, E, A, I }, { i: 1, j: 2, E, A, I, q: -3 }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [],
    },
  },
  {
    name: 'балка Тимошенко: сдвиг G и As увеличивают прогиб',
    scene: {
      nodes: [[0, 0], [100, 0]],
      elements: [{ i: 0, j: 1, E, A: 2000, I, G: G_SHEAR, As: AS }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [{ node: 1, fy: -1000 }],
    },
  },
  {
    name: 'собственный вес: реакции w·L/2 и момент w·L²/8',
    scene: {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A: 2000, I, rho: RHO, releases: { i: ['rz'], j: ['rz'] } }],
      supports: [{ node: 0, fix: ['ux', 'uy'] }, { node: 1, fix: ['ux', 'uy'] }],
      loads: [],
      gravity: [0, -G_MM],
    },
  },
  {
    name: 'проверки Мизеса, прогиба и устойчивости',
    scene: {
      nodes: [[0, 0], [0, 1000]],
      elements: [{ i: 0, j: 1, E, A, I, yield: 235, W: 200000, end: 'fixed-free' }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [{ node: 1, fy: -1000 }],
      deflection_limit: 10,
    },
  },
  {
    name: 'первая частота консоли с концевой массой',
    scene: {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [],
      masses: { 1: 100 },
      excitation_frequency: 3.0,
    },
  },
];

/** Прогон PHP-решателя по всем сценам разом (одна развёртка базы — быстрее, чем по сцене). */
function phpAnswers(scenes) {
  const memDir = path.join(os.tmpdir(), `rita-parity-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      require 'Rita/brain/infra/RitaMemory.php';
      require 'Rita/brain/competences/engineering/solvers/RitaFrameSolver.php';
      $m = RitaMemory::open(':memory:');
      $scenes = json_decode(stream_get_contents(STDIN), true);
      $solver = new RitaFrameSolver($m);
      $out = [];
      foreach ($scenes as $scene) $out[] = $solver->solve($scene);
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
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

/** Рекурсивная сверка ответов: числа — до 1e-6 от масштаба, остальное — точно. */
function compare(actual, expected, at, errors) {
  if (typeof expected === 'number') {
    if (typeof actual !== 'number' || !Number.isFinite(actual)) {
      errors.push(`${at}: не число (${actual})`);
      return;
    }
    const tol = 1e-6 * Math.max(1, Math.abs(expected), Math.abs(actual));
    if (Math.abs(actual - expected) > tol) errors.push(`${at}: JS ${actual} ≠ PHP ${expected} (Δ ${Math.abs(actual - expected)})`);
    return;
  }
  if (expected === null || typeof expected !== 'object') {
    if (actual !== expected) errors.push(`${at}: JS ${JSON.stringify(actual)} ≠ PHP ${JSON.stringify(expected)}`);
    return;
  }
  if (Array.isArray(expected)) {
    if (!Array.isArray(actual) || actual.length !== expected.length) {
      errors.push(`${at}: длина JS ${actual?.length} ≠ PHP ${expected.length}`);
      return;
    }
    expected.forEach((value, k) => compare(actual[k], value, `${at}[${k}]`, errors));
    return;
  }
  if (typeof actual !== 'object' || actual === null) {
    errors.push(`${at}: JS не объект`);
    return;
  }
  const keys = new Set([...Object.keys(expected), ...Object.keys(actual)]);
  for (const key of keys) compare(actual[key], expected[key], `${at}.${key}`, errors);
}

test('JS-зеркало совпадает с PHP на 15 сценах до 1e-6', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const answers = phpAnswers(SCENES.map((s) => s.scene));
  const errors = [];
  SCENES.forEach((item, index) => {
    const js = solveFrame(item.scene);
    compare(js, answers[index], item.name, errors);
  });
  assert.equal(errors.length, 0, `\n${errors.slice(0, 20).join('\n')}`);
});

test('JS-зеркало, зеркальный класс RitaFrameSolver даёт тот же ответ', () => {
  const scene = SCENES[0].scene;
  const viaClass = new RitaFrameSolver().solve(scene);
  const errors = [];
  compare(viaClass, solveFrame(scene), 'class', errors);
  assert.equal(errors.length, 0, errors.join('\n'));
});

test('JS-консоль: прогиб F·L³/(3EI) и реакция по нагрузке', () => {
  const out = solveFrame(SCENES[0].scene);
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  const expected = (1000 * 1000 ** 3) / (3 * E * I);
  assert.ok(Math.abs(Math.abs(out.displacements[1][1]) - expected) <= expected * 0.01, `прогиб ${out.displacements[1][1]}`);
  assert.ok(Math.abs(out.reactions[0][1] - 1000) <= 1e-6, `реакция ${out.reactions[0][1]}`);
  assert.ok(Math.abs(Math.abs(out.max_moment) - 1e6) <= 1e4, `момент ${out.max_moment}`);
});

test('JS-балка на двух шарнирных опорах под q: момент q·L²/8 и реакции q·L/2', () => {
  const out = solveFrame(SCENES[5].scene);
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  const expected = (5 * 1000 ** 2) / 8;
  assert.ok(Math.abs(out.max_moment - expected) <= expected * 0.02, `момент ${out.max_moment}, ждали ${expected}`);
  for (const node of [0, 1]) {
    assert.ok(Math.abs(Math.abs(out.reactions[node][1]) - 2500) <= 50, `реакция узла ${node}: ${out.reactions[node][1]}`);
  }
});

test('JS-наклонная консоль: сумма реакций равна нагрузке', () => {
  const out = solveFrame(SCENES[8].scene);
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  const fx = out.reactions.reduce((sum, r) => sum + r[0], 0);
  const fy = out.reactions.reduce((sum, r) => sum + r[1], 0);
  assert.ok(Math.abs(fx + 400) <= 1e-3, `сумма реакций по x ${fx}`);
  assert.ok(Math.abs(fy - 800) <= 1e-3, `сумма реакций по y ${fy}`);
});

test('JS-механизм: узел и незакреплённая степень свободы названы, ответа нет', () => {
  const out = solveFrame(SCENES[3].scene);
  assert.equal(out.ok, false);
  assert.ok(out.mechanism && Number.isInteger(out.mechanism.node) && ['ux', 'uy', 'rz'].includes(out.mechanism.dof), JSON.stringify(out.mechanism));
});

test('JS-отказы сцены: код места без выдумок', () => {
  assert.equal(solveFrame({ nodes: [] }).error, 'no_nodes');
  assert.equal(solveFrame().error, 'no_nodes');
  assert.equal(solveFrame({ nodes: [[0, 0]], elements: [{ i: 0, j: 0, E, A, I }] }).error, 'element.nodes');
  const noSection = solveFrame({ nodes: [[0, 0], [1, 0]], elements: [{ i: 0, j: 1, E: 0, A, I }] });
  assert.equal(noSection.error, 'element.section');
  const badSupport = solveFrame({ nodes: [[0, 0]], elements: [], supports: [{ node: 0, fix: ['nope'] }] });
  assert.equal(badSupport.error, 'support.dof');
  const badLoad = solveFrame({ nodes: [[0, 0]], elements: [], loads: [{ node: 5, fy: -1 }] });
  assert.equal(badLoad.error, 'load.node');
});

// ---------------------------------------------------------------------------------------------
// Валы, подшипники и соединения (Rita/js/solvers/rita-shaft-joint-solver.mjs)
// ---------------------------------------------------------------------------------------------

const STEEL = { E: 210000, yield: 235 };
const KEY = { d: 40, b: 12, h: 8, l: 50, T: 400000 };
const BOLT = {
  d: 12,
  area: 84.3,
  planes: 2,
  t: 10,
  F: 50000,
  kind: 'shear',
  limits: { shear: 150, bearing: 360, tension: 160 },
  count: 2,
};

/** Задачи сверки зеркала валов/подшипников/соединений: по каждой — вид решателя и вход. */
const JOINT_CASES = [
  { solver: 'shaft', input: { steps: [{ d: 30, L: 200 }], supports: [], loads: [{ at: 200, Fy: -1000 }], material: STEEL } },
  { solver: 'shaft', input: { steps: [{ d: 30, L: 200 }], supports: [0, 200], loads: [{ at: 0, T: 100000 }, { at: 200, T: -100000 }], material: STEEL } },
  { solver: 'shaft', input: { steps: [{ d: 40, L: 300 }], supports: [0, 300], loads: [{ at: 150, Fy: -10000 }], material: STEEL } },
  { solver: 'shaft', input: { steps: [{ d: 40, L: 100 }, { d: 20, L: 100 }], supports: [], loads: [{ at: 200, Fy: -5000 }], material: STEEL } },
  { solver: 'shaft', input: { steps: [{ d: 30, L: 250 }], supports: [], loads: [{ at: 250, Fy: -6000, Fz: 8000 }], material: STEEL } },
  { solver: 'shaft', input: { steps: [{ d: 30, L: 300 }], supports: [], loads: [{ at: 100, Fy: -1000 }, { at: 300, Fy: -2000 }], material: STEEL } },
  { solver: 'shaft', input: { steps: [{ d: 30, L: 200 }], supports: [0], loads: [{ at: 200, Fy: -1000 }], material: STEEL } },
  { solver: 'shaft', input: { steps: [{ d: 30, L: 300 }], supports: [0, 150, 300], loads: [{ at: 150, Fy: -1000 }], material: STEEL } },
  { solver: 'shaft', input: { steps: [{ d: 30, L: 300 }], supports: [150, 150], loads: [{ at: 150, Fy: -1000 }], material: STEEL } },
  { solver: 'shaft', input: { steps: [{ d: 30, L: 200 }], supports: [], loads: [{ at: 200, Fy: -1000 }], material: STEEL, misalignment_limit: 0.01 } },
  { solver: 'shaft', input: { steps: [{ d: 30, L: 400 }], supports: [0, 400], wheels: [{ at: 200, dw: 200, T: 200000, kind: 'gear', alpha: 20, beta: 15, hand: 1 }], material: STEEL } },
  { solver: 'shaft', input: { steps: [{ d: 40, L: 400 }], supports: [0, 200, 400], wheels: [{ at: 200, dw: 120, T: 150000, kind: 'belt', phi: 30 }], material: STEEL } },
  { solver: 'shaft', input: { steps: [{ d: 30, L: 400 }], supports: [0, 400], wheels: [{ at: 200, dw: 100, T: 100000, kind: 'belt' }], material: STEEL, misalignment_limit: 0.01, deflection_limit: 0.5 } },
  { solver: 'bearing', input: { C: 30000, P: 5000, n: 1000, kind: 'ball' } },
  { solver: 'bearing', input: { C: 50000, P: 10000, n: 500, kind: 'roller' } },
  { solver: 'bearing', input: { C: 40000, P: 8000, n: 750, kind: 'ball', a1: 0.62, a23: 0.8 } },
  { solver: 'key', input: { ...KEY, limits: { bearing: 150, shear: 300 } } },
  { solver: 'key', input: { ...KEY, limits: { bearing: 500, shear: 100 } } },
  { solver: 'bolt', input: BOLT },
  { solver: 'bolt', input: { ...BOLT, limits: { ...BOLT.limits, bearing: 200 } } },
  { solver: 'bolt', input: { ...BOLT, kind: 'tension', F: 20000 } },
  { solver: 'weld', input: { leg: 6, length: 200, F: 50000, planes: 1, limits: { shear: 150 } } },
  { solver: 'weld', input: { leg: 6, length: 200, M: 400000, planes: 1, limits: { shear: 150 } } },
  { solver: 'weld', input: { leg: 6, length: 200, F: 50000, M: 400000, planes: 1, limits: { shear: 150 } } },
  { solver: 'weld', input: { leg: 5, length: 100, F: 20000, planes: 2, count: 3, limits: { shear: 150 } } },
  { solver: 'weld', input: { leg: 8, length: 150, M: 300000, planes: 1, limits: { shear: 150 } } },
];

/** Прогон PHP-решателей валов и соединений по всем случаям разом (одна развёртка базы). */
function phpJointAnswers(cases) {
  const memDir = path.join(os.tmpdir(), `rita-joint-parity-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      require 'Rita/brain/infra/RitaMemory.php';
      require 'Rita/brain/competences/engineering/solvers/RitaShaftSolver.php';
      require 'Rita/brain/competences/engineering/solvers/RitaBearing.php';
      require 'Rita/brain/competences/engineering/solvers/RitaKeyJoint.php';
      require 'Rita/brain/competences/engineering/solvers/RitaBoltJoint.php';
      require 'Rita/brain/competences/engineering/solvers/RitaWeldJoint.php';
      $m = RitaMemory::open(':memory:');
      $cases = json_decode(stream_get_contents(STDIN), true);
      $shaft = new RitaShaftSolver($m);
      $out = [];
      foreach ($cases as $case) {
        switch ($case['solver']) {
          case 'shaft': $out[] = $shaft->solve($case['input']); break;
          case 'bearing': $out[] = (new RitaBearing())->solve($case['input']); break;
          case 'key': $out[] = (new RitaKeyJoint())->solve($case['input']); break;
          case 'bolt': $out[] = (new RitaBoltJoint())->solve($case['input']); break;
          case 'weld': $out[] = (new RitaWeldJoint())->solve($case['input']); break;
          default: $out[] = null;
        }
      }
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const r = spawnSync('php', ['-d', 'memory_limit=512M', '-r', code], {
      cwd: root,
      input: JSON.stringify(cases.map((c) => ({ solver: c.solver, input: c.input }))),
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

test('JS-зеркало валов и соединений совпадает с PHP на 26 случаях до 1e-6', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const answers = phpJointAnswers(JOINT_CASES);
  const errors = [];
  JOINT_CASES.forEach((item, index) => {
    const js = solveByKind(item.solver, item.input);
    compare(js, answers[index], `${item.solver}[${index}]`, errors);
  });
  assert.equal(errors.length, 0, `\n${errors.slice(0, 20).join('\n')}`);
});

test('JS-зеркало: классы RitaShaftSolver/RitaKeyJoint/RitaBoltJoint дают тот же ответ', () => {
  const scene = { steps: [{ d: 30, L: 200 }], supports: [], loads: [{ at: 200, Fy: -1000 }], material: STEEL };
  const errors = [];
  compare(new RitaShaftSolver().solve(scene), solveShaft(scene), 'shaft', errors);
  compare(new RitaKeyJoint().solve(KEY), solveKeyJoint(KEY), 'key', errors);
  compare(new RitaBoltJoint().solve(BOLT), solveBoltJoint(BOLT), 'bolt', errors);
  assert.equal(errors.length, 0, errors.join('\n'));
});

test('JS-вал: консоль σ = 32·F·L/(πd³) и запас yield/σ', () => {
  const out = solveShaft({ steps: [{ d: 30, L: 200 }], supports: [], loads: [{ at: 200, Fy: -1000 }], material: STEEL });
  assert.equal(out.ok, true, out.error);
  const expected = (32 * 1000 * 200) / (Math.PI * 30 ** 3);
  assert.ok(Math.abs(out.max_stress - expected) <= expected * 1e-9, `σ ${out.max_stress}, ждали ${expected}`);
  assert.ok(Math.abs(out.safety - 235 / expected) <= (235 / expected) * 1e-9);
  assert.ok(Math.abs(out.critical_section) <= 1e-9, `опасное сечение ${out.critical_section}`);
});

test('JS-вал: чистое кручение σэкв = √3·16T/(πd³) и защемление консоли M = ΣF·a', () => {
  const torsion = solveShaft({
    steps: [{ d: 30, L: 200 }],
    supports: [0, 200],
    loads: [{ at: 0, T: 100000 }, { at: 200, T: -100000 }],
    material: STEEL,
  });
  const tau = (16 * 100000) / (Math.PI * 30 ** 3);
  assert.ok(Math.abs(torsion.max_stress - Math.sqrt(3) * tau) <= Math.sqrt(3) * tau * 1e-9, `σэкв ${torsion.max_stress}`);

  const clamp = solveShaft({
    steps: [{ d: 30, L: 300 }],
    supports: [],
    loads: [{ at: 100, Fy: -1000 }, { at: 300, Fy: -2000 }],
    material: STEEL,
  });
  assert.equal(clamp.ok, true, clamp.error);
  assert.ok(Math.abs(clamp.reactions[0].Mz - 700000) <= 1e-6, `Mz ${clamp.reactions[0].Mz}`);
  assert.ok(Math.abs(clamp.reactions[0].Fy - 3000) <= 1e-6, `Fy ${clamp.reactions[0].Fy}`);
});

test('JS-подшипник: L10 = (C/P)^p, L10h и поправка a1·a23', () => {
  const ball = solveBearing({ C: 30000, P: 5000, n: 1000, kind: 'ball' });
  assert.equal(ball.p, 3);
  assert.ok(Math.abs(ball.l10 - 216) <= 1e-9);
  assert.ok(Math.abs(ball.l10h - (1e6 * 216) / (60 * 1000)) <= 1e-9);

  const roller = solveBearing({ C: 50000, P: 10000, n: 500, kind: 'roller' });
  assert.ok(Math.abs(roller.l10 - 5 ** (10 / 3)) <= 1e-9);

  const adjusted = solveBearing({ C: 40000, P: 8000, n: 750, kind: 'ball', a1: 0.62, a23: 0.8 });
  assert.ok(Math.abs(adjusted.adjusted - 0.62 * 0.8 * 125) <= 1e-9);
});

test('JS-шпонка: смятие и срез, определяющий вид — наименьший запас', () => {
  const out = solveKeyJoint({ ...KEY, limits: { bearing: 150, shear: 300 } });
  const force = (2 * KEY.T) / KEY.d;
  assert.ok(Math.abs(out.bearing_stress - force / ((KEY.h / 2) * KEY.l)) <= 1e-9);
  assert.ok(Math.abs(out.shear_stress - force / (KEY.b * KEY.l)) <= 1e-9);
  assert.equal(out.governing, 'bearing');

  const shearGoverns = solveKeyJoint({ ...KEY, limits: { bearing: 500, shear: 100 } });
  assert.equal(shearGoverns.governing, 'shear');
});

test('JS-болт: срез, смятие и растяжение; определяющий — наименьший запас', () => {
  const shear = solveBoltJoint(BOLT);
  assert.ok(Math.abs(shear.shear_stress - BOLT.F / (BOLT.area * BOLT.planes * BOLT.count)) <= 1e-9);
  assert.ok(Math.abs(shear.bearing_stress - BOLT.F / (BOLT.d * BOLT.t * BOLT.count)) <= 1e-9);
  assert.equal(shear.tension_stress, null);

  const bearing = solveBoltJoint({ ...BOLT, limits: { ...BOLT.limits, bearing: 200 } });
  assert.equal(bearing.governing, 'bearing');

  const tension = solveBoltJoint({ ...BOLT, kind: 'tension', F: 20000 });
  assert.equal(tension.governing, 'tension');
  assert.ok(Math.abs(tension.tension_stress - 20000 / (BOLT.area * BOLT.count)) <= 1e-9);
});

test('JS-шов: срез, изгиб и суммарное напряжение', () => {
  const shear = solveWeldJoint({ leg: 6, length: 200, F: 50000, planes: 1, limits: { shear: 150 } });
  const tau = 50000 / (0.7 * 6 * 200);
  assert.ok(Math.abs(shear.shear_stress - tau) <= 1e-9);

  const bending = solveWeldJoint({ leg: 6, length: 200, M: 400000, planes: 1, limits: { shear: 150 } });
  const bend = 400000 / ((0.7 * 6 * 200 ** 2) / 6);
  assert.ok(Math.abs(bending.bending_stress - bend) <= 1e-9);

  const total = solveWeldJoint({ leg: 6, length: 200, F: 50000, M: 400000, planes: 1, limits: { shear: 150 } });
  assert.ok(Math.abs(total.total_stress - Math.hypot(tau, bend)) <= 1e-9);

  const scaled = solveWeldJoint({ leg: 5, length: 100, F: 20000, planes: 2, count: 3, limits: { shear: 150 } });
  assert.ok(Math.abs(scaled.shear_stress - 20000 / (0.7 * 5 * 100 * 2 * 3)) <= 1e-9);
});

test('JS-вал: отказы схемы кодом без выдумок, три опоры — многоопорный вал', () => {
  assert.equal(solveShaft({ steps: [], material: STEEL }).error, 'steps.none');
  assert.equal(solveShaft({ steps: [{ d: 0, L: 100 }], material: STEEL }).error, 'steps.diameter');
  assert.equal(solveShaft({ steps: [{ d: 30, L: 0 }], material: STEEL }).error, 'steps.length');
  assert.equal(solveShaft({ steps: [{ d: 30, L: 100 }], material: { E: 0, yield: 235 } }).error, 'material.E');
  assert.equal(solveShaft({ steps: [{ d: 30, L: 100 }], material: { E: 210000, yield: 0 } }).error, 'material.yield');
  assert.equal(solveShaft({ steps: [{ d: 30, L: 100 }], supports: [0], material: STEEL }).error, 'support.count');
  assert.equal(solveShaft({ steps: [{ d: 30, L: 100 }], supports: [50, 50], material: STEEL }).error, 'support.same');
  const multi = solveShaft({ steps: [{ d: 30, L: 100 }], supports: [0, 50, 100], loads: [{ at: 50, Fy: -1000 }], material: STEEL });
  assert.equal(multi.ok, true, multi.error);
  assert.equal(multi.reactions.length, 3);
  assert.equal(multi.misalignment.length, 3);
});

test('JS-соединения: отказы кодом (размеры, плоскости, недостающий предел)', () => {
  assert.equal(solveBearing({ C: 0, P: 1, n: 1 }).error, 'C');
  assert.equal(solveBearing({ C: 1, P: 1, n: 1, kind: 'cone' }).error, 'kind');
  assert.equal(solveKeyJoint({ ...KEY, h: 40, limits: { bearing: 1, shear: 1 } }).error, 'height');
  assert.equal(solveKeyJoint({ ...KEY, limits: { bearing: 1 } }).error, 'limit');
  assert.equal(solveBoltJoint({ ...BOLT, planes: 3 }).error, 'planes');
  assert.equal(solveBoltJoint({ ...BOLT, limits: { bearing: 360 } }).error, 'limit');
  assert.equal(solveBoltJoint({ ...BOLT, kind: 'tension', limits: { shear: 150 } }).error, 'limit');
  assert.equal(solveWeldJoint({ leg: 6, length: 200, planes: 1, limits: { shear: 150 } }).error, 'load');
  assert.equal(solveWeldJoint({ leg: 6, length: 200, F: 1, planes: 1 }).error, 'limit');
});

test('JS-вал: колесо даёт Ft/Fr/Fa и сосредоточенный момент от осевой силы', () => {
  const out = solveShaft({
    steps: [{ d: 40, L: 400 }],
    supports: [0, 400],
    wheels: [{ at: 200, dw: 200, T: 200000, kind: 'gear', alpha: 20, beta: 15, hand: 1 }],
    material: STEEL,
  });
  assert.equal(out.ok, true, out.error);
  const ft = (2 * 200000) / 200;
  assert.ok(Math.abs(out.wheels[0].Ft - ft) <= 1e-9, `Ft ${out.wheels[0].Ft}`);
  assert.ok(Math.abs(out.wheels[0].Fa - ft * Math.tan((15 * Math.PI) / 180)) <= 1e-9, `Fa ${out.wheels[0].Fa}`);
  assert.ok(Math.abs(out.wheels[0].axial_moment - out.wheels[0].Fa * 100) <= 1e-9);
  assert.equal(out.misalignment.length, 2);
});

test('JS-вал: упругая линия даёт прогиб под венцом и проверки по пределам', () => {
  const out = solveShaft({
    steps: [{ d: 30, L: 400 }],
    supports: [0, 400],
    wheels: [{ at: 200, dw: 100, T: 100000, kind: 'belt' }],
    material: STEEL,
    misalignment_limit: 0.01,
    deflection_limit: 0.5,
  });
  assert.equal(out.ok, true, out.error);
  assert.equal(out.deflections.length, 1);
  assert.ok(out.deflections[0].deflection > 0, `прогиб ${out.deflections[0].deflection}`);
  const kinds = out.checks.map((c) => c.kind);
  assert.ok(kinds.includes('misalignment') && kinds.includes('deflection'), JSON.stringify(kinds));
});

test('JS-рама: Тимошенко, собственный вес, проверки СП и f₁ на настоящем пути', () => {
  const L = 100;
  const tim = solveFrame({
    nodes: [[0, 0], [L, 0]],
    elements: [{ i: 0, j: 1, E, A: 2000, I, G: 80000, As: 1600 }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [{ node: 1, fy: -1000 }],
  });
  const euler = (1000 * L ** 3) / (3 * E * I);
  const shear = (1000 * L) / (80000 * 1600);
  assert.ok(Math.abs(Math.abs(tim.displacements[1][1]) - (euler + shear)) <= (euler + shear) * 1e-9, 'прогиб Тимошенко');

  const weight = solveFrame({
    nodes: [[0, 0], [1000, 0]],
    elements: [{ i: 0, j: 1, E, A: 2000, I, rho: RHO, releases: { i: ['rz'], j: ['rz'] } }],
    supports: [{ node: 0, fix: ['ux', 'uy'] }, { node: 1, fix: ['ux', 'uy'] }],
    loads: [],
    gravity: [0, -G_MM],
  });
  const w = (RHO * 2000 * G_MM) / 1000;
  assert.ok(Math.abs(weight.reactions[0][1] - (w * 1000) / 2) <= 1e-6, `реакция ${weight.reactions[0][1]}`);

  const checked = solveFrame({
    nodes: [[0, 0], [0, 1000]],
    elements: [{ i: 0, j: 1, E, A, I, yield: 235, W: 200000, end: 'fixed-free' }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [{ node: 1, fy: -1000 }],
    deflection_limit: 10,
  });
  const mises = checked.checks.find((c) => c.kind === 'stress_mises');
  assert.ok(mises && mises.standard === 'sp16.13330.2017/8.2.1', 'проверка Мизеса');

  const freq = solveFrame({
    nodes: [[0, 0], [1000, 0]],
    elements: [{ i: 0, j: 1, E, A, I }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [],
    masses: { 1: 100 },
  });
  assert.ok(Math.abs(freq.frequency - Math.sqrt(126000 / 100) / (2 * Math.PI)) <= 1e-6, `f₁ ${freq.frequency}`);
});

test('стенд сверки: 43 случая (рама + вал, подшипники, соединения) проходят целиком', () => {
  const r = spawnSync(process.execPath, ['tools/solvers-parity-check.mjs'], { cwd: root, encoding: 'utf8', maxBuffer: 1 << 26 });
  assert.equal(r.status, 0, r.stdout + r.stderr);
  assert.match(r.stdout, /случаев: 43/);
});
