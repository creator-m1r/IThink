// Плоская стержневая рама (RitaFrameSolver, ai-engineer/04 и 15): метод перемещений, шарниры статической
// конденсацией, Холецкий с детектором механизма. Единицы — мм, Н, МПа. Запуск:
// node --test Rita/tests/rita-frame-solver.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdirSync, rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '../..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const E = 210000;
const A = 500;
const I = 200000;

function solve(scene) {
  const memDir = path.join(os.tmpdir(), `rita-frame-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      require 'Rita/brain/infra/RitaMemory.php';
      require 'Rita/brain/competences/engineering/solvers/RitaFrameSolver.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
      $scene = json_decode(stream_get_contents(STDIN), true);
      echo json_encode((new RitaFrameSolver($m))->solve($scene), JSON_UNESCAPED_UNICODE);`;
    const r = spawnSync('php', ['-d', 'memory_limit=512M', '-r', code], {
      cwd: root,
      input: JSON.stringify(scene),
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

test('консольная балка: прогиб F·L³/(3EI) и вертикальная реакция', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    nodes: [[0, 0], [1000, 0]],
    elements: [{ i: 0, j: 1, E, A, I }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [{ node: 1, fy: -1000 }],
  });
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  const expected = (1000 * 1000 ** 3) / (3 * E * I);
  assert.ok(Math.abs(Math.abs(out.displacements[1][1]) - expected) <= expected * 0.01, `прогиб ${out.displacements[1][1]}, ждали ${-expected}`);
  assert.ok(Math.abs(out.reactions[0][1] - 1000) <= 1e-6, `реакция ${out.reactions[0][1]}`);
  assert.ok(Math.abs(Math.abs(out.max_moment) - 1000 * 1000) <= 1e6 * 0.01, `момент ${out.max_moment}`);
});

test('балка на двух шарнирных опорах с силой посередине: прогиб F·L³/(48EI)', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    nodes: [[0, 0], [500, 0], [1000, 0]],
    elements: [
      { i: 0, j: 1, E, A, I, releases: { i: ['rz'] } },
      { i: 1, j: 2, E, A, I, releases: { j: ['rz'] } },
    ],
    supports: [{ node: 0, fix: ['ux', 'uy'] }, { node: 2, fix: ['ux', 'uy'] }],
    loads: [{ node: 1, fy: -1000 }],
  });
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  const expected = (1000 * 1000 ** 3) / (48 * E * I);
  assert.ok(Math.abs(Math.abs(out.displacements[1][1]) - expected) <= expected * 0.02, `прогиб ${out.displacements[1][1]}, ждали ${-expected}`);
  assert.ok(Math.abs(out.reactions[0][1] + out.reactions[2][1] - 1000) <= 1e-6, 'сумма реакций по y');
});

test('Г-образная рама: сумма реакций равна нагрузке, момент в узле излома — сила на плечо', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    nodes: [[0, 0], [0, 1000], [1000, 1000]],
    elements: [{ i: 0, j: 1, E, A, I }, { i: 1, j: 2, E, A, I }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [{ node: 2, fy: -1000 }],
  });
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  const fx = out.reactions.reduce((sum, r) => sum + r[0], 0);
  const fy = out.reactions.reduce((sum, r) => sum + r[1], 0);
  assert.ok(Math.abs(fx) <= 1e-6, `сумма реакций по x ${fx}`);
  assert.ok(Math.abs(fy - 1000) <= 1e-6, `сумма реакций по y ${fy}`);
  const arm = 1000 * 1000;
  assert.ok(Math.abs(out.max_moment - arm) <= arm * 0.02, `момент ${out.max_moment}, ждали ${arm}`);
  const corner = Math.max(...out.forces[1].M.map(Math.abs));
  assert.ok(Math.abs(corner - arm) <= arm * 0.02, `момент у излома ${corner}`);
});

test('рама без достаточных опор: механизм найден, ответа нет', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    nodes: [[0, 0], [1000, 0]],
    elements: [{ i: 0, j: 1, E, A, I }],
    supports: [{ node: 0, fix: ['ux', 'uy'] }],
    loads: [{ node: 1, fy: -1000 }],
  });
  assert.equal(out.ok, false);
  assert.ok(out.mechanism && Number.isInteger(out.mechanism.node) && ['ux', 'uy', 'rz'].includes(out.mechanism.dof), JSON.stringify(out.mechanism));
});

test('шарнирно опёртая балка под равномерной нагрузкой: момент q·L²/8 и реакции q·L/2', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const L = 1000;
  const q = -5;
  const out = solve({
    nodes: [[0, 0], [L, 0]],
    elements: [{ i: 0, j: 1, E, A, I, q, releases: { i: ['rz'], j: ['rz'] } }],
    supports: [{ node: 0, fix: ['ux', 'uy'] }, { node: 1, fix: ['ux', 'uy'] }],
    loads: [],
  });
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  const expectedMoment = (Math.abs(q) * L ** 2) / 8;
  assert.ok(Math.abs(out.max_moment - expectedMoment) <= expectedMoment * 0.02, `момент ${out.max_moment}, ждали ${expectedMoment}`);
  assert.ok(Math.abs(Math.abs(out.forces[0].M[1]) - expectedMoment) <= expectedMoment * 0.02, `момент посередине ${out.forces[0].M[1]}`);
  const expectedReaction = (Math.abs(q) * L) / 2;
  for (const node of [0, 1]) {
    assert.ok(Math.abs(Math.abs(out.reactions[node][1]) - expectedReaction) <= expectedReaction * 0.02, `реакция узла ${node}: ${out.reactions[node][1]}, ждали ${expectedReaction}`);
  }
  assert.ok(Math.abs(out.forces[0].M[0]) <= expectedMoment * 0.02, `момент в начале ${out.forces[0].M[0]}`);
  assert.ok(Math.abs(out.forces[0].M[2]) <= expectedMoment * 0.02, `момент в конце ${out.forces[0].M[2]}`);
});

test('консоль под равномерной нагрузкой: момент в заделке q·L²/2 и прогиб конца q·L⁴/(8EI)', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const L = 1000;
  const q = -5;
  const out = solve({
    nodes: [[0, 0], [L, 0]],
    elements: [{ i: 0, j: 1, E, A, I, q }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [],
  });
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  const expectedMoment = (Math.abs(q) * L ** 2) / 2;
  assert.ok(Math.abs(Math.abs(out.forces[0].M[0]) - expectedMoment) <= expectedMoment * 0.02, `момент в заделке ${out.forces[0].M[0]}, ждали ${expectedMoment}`);
  assert.ok(Math.abs(out.max_moment - expectedMoment) <= expectedMoment * 0.02, `момент ${out.max_moment}, ждали ${expectedMoment}`);
  const expectedDeflection = (Math.abs(q) * L ** 4) / (8 * E * I);
  assert.ok(Math.abs(Math.abs(out.displacements[1][1]) - expectedDeflection) <= expectedDeflection * 0.05, `прогиб ${out.displacements[1][1]}, ждали ${expectedDeflection}`);
  const expectedReaction = Math.abs(q) * L;
  assert.ok(Math.abs(Math.abs(out.reactions[0][1]) - expectedReaction) <= expectedReaction * 0.02, `реакция ${out.reactions[0][1]}, ждали ${expectedReaction}`);
});

test('гибкая консоль из 60 стержней: прогиб F·L³/(3EI), а не мнимый механизм (L-236)', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const L = 60000;
  const step = 1000;
  const count = 60;
  const Aflex = 572;
  const Iflex = 26000;
  const nodes = [];
  for (let k = 0; k <= count; k++) nodes.push([k * step, 0]);
  const elements = [];
  for (let k = 0; k < count; k++) elements.push({ i: k, j: k + 1, E, A: Aflex, I: Iflex });
  const out = solve({
    nodes,
    elements,
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [{ node: count, fy: -100 }],
  });
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  assert.equal(out.mechanism, null);
  const expected = (100 * L ** 3) / (3 * E * Iflex);
  const deflection = Math.abs(out.displacements[count][1]);
  assert.ok(Number.isFinite(deflection), `прогиб ${out.displacements[count][1]}`);
  assert.ok(Math.abs(deflection - expected) <= expected * 0.03, `прогиб ${deflection}, ждали ${expected}`);
});

test('две вертикальные стойки без горизонтальной связи: механизм назван, ответа нет', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    nodes: [[0, 0], [0, 1000], [1000, 0], [1000, 1000]],
    elements: [{ i: 0, j: 1, E, A, I }, { i: 2, j: 3, E, A, I }],
    supports: [{ node: 0, fix: ['ux', 'uy'] }, { node: 2, fix: ['ux', 'uy'] }],
    loads: [{ node: 1, fx: -100 }],
  });
  assert.equal(out.ok, false);
  assert.ok(out.mechanism && Number.isInteger(out.mechanism.node) && ['ux', 'uy', 'rz'].includes(out.mechanism.dof), JSON.stringify(out.mechanism));
});

// --- Общее линейное ядро RitaDenseMatrix (плоские матрицы, Холецкий, QR, Рэлей) ---
function phpJson(script) {
  const code = `
    require 'Rita/brain/competences/engineering/solvers/RitaDenseMatrix.php';
    ${script}`;
  const r = spawnSync('php', ['-r', code], { cwd: root, encoding: 'utf8', maxBuffer: 1 << 24 });
  assert.equal(r.status, 0, r.stderr || r.stdout);
  return JSON.parse(r.stdout);
}

function near(actual, expected, tol, message) {
  assert.ok(Math.abs(actual - expected) <= tol, `${message}: получено ${actual}, ждали ${expected}`);
}

test('RitaDenseMatrix: Холецкий решает положительно определённую систему 3×3', { skip: !hasPhp && 'нет php' }, () => {
  const K = [[4, 1, 0], [1, 3, 1], [0, 1, 2]];
  const b = [1, 2, 3];
  const out = phpJson(`
    $K = RitaDenseMatrix::fromRows(${JSON.stringify(K)});
    echo json_encode(RitaDenseMatrix::solveSymmetric($K, ${JSON.stringify(b)}));`);
  assert.equal(out.ok, true, JSON.stringify(out));
  // невязка K·x − b должна обратиться в ноль
  for (let i = 0; i < 3; i++) {
    let residual = -b[i];
    for (let j = 0; j < 3; j++) residual += K[i][j] * out.x[j];
    near(residual, 0, 1e-10, `невязка строки ${i}`);
  }
});

test('RitaDenseMatrix: Холецкий называет механизм на вырожденной матрице, без деления на ноль', { skip: !hasPhp && 'нет php' }, () => {
  const out = phpJson(`
    $K = RitaDenseMatrix::fromRows([[1.0, 1.0], [1.0, 1.0]]);
    echo json_encode($K->cholesky());`);
  assert.equal(out.ok, false);
  assert.ok(Number.isInteger(out.bad) && out.bad >= 0 && out.bad < 2, JSON.stringify(out));
});

test('RitaDenseMatrix: первая частота методом обратных итераций — младшее собственное значение цепи 2 степеней свободы', { skip: !hasPhp && 'нет php' }, () => {
  const k = 1000;
  const m = 2;
  const out = phpJson(`
    $K = RitaDenseMatrix::fromRows([[${2 * k}.0, -${k}.0], [-${k}.0, ${2 * k}.0]]);
    $M = RitaDenseMatrix::diagonal([${m}.0, ${m}.0]);
    echo json_encode(RitaDenseMatrix::firstFrequency($K, $M));`);
  assert.equal(out.ok, true, JSON.stringify(out));
  assert.equal(out.converged, true, `не сошлось за ${out.iterations} итераций`);
  near(out.eigenvalue, k / m, 1e-9, 'младшее λ');
  near(out.frequency, Math.sqrt(k / m) / (2 * Math.PI), 1e-9, 'f₁');
});

test('RitaDenseMatrix: частное Рэлея сверху оценивает младшее λ и точно на собственной форме', { skip: !hasPhp && 'нет php' }, () => {
  const out = phpJson(`
    $K = RitaDenseMatrix::fromRows([[4.0, 1.0], [1.0, 4.0]]);
    $M = RitaDenseMatrix::diagonal([1.0, 1.0]);
    $eig = [1.0, -1.0];
    echo json_encode([
      'eigenvector' => RitaDenseMatrix::rayleighQuotient($K, $M, $eig),
      'trial' => RitaDenseMatrix::rayleighQuotient($K, $M, [1.0, 0.0]),
      'smallest' => RitaDenseMatrix::firstFrequency($K, $M)['eigenvalue'],
    ]);`);
  near(out.eigenvector, 3, 1e-12, 'λ собственной формы');
  assert.ok(out.trial >= out.smallest - 1e-12, `Рэлей ${out.trial} ниже младшего ${out.smallest}`);
});

test('RitaDenseMatrix: метод обратных итераций отказывает на вырожденной K, называя степень свободы', { skip: !hasPhp && 'нет php' }, () => {
  const out = phpJson(`
    $K = RitaDenseMatrix::fromRows([[1.0, 1.0], [1.0, 1.0]]);
    $M = RitaDenseMatrix::diagonal([1.0, 1.0]);
    echo json_encode(RitaDenseMatrix::firstFrequency($K, $M));`);
  assert.equal(out.ok, false);
  assert.ok(Number.isInteger(out.bad), JSON.stringify(out));
});

test('RitaDenseMatrix: QR решает систему и восстанавливает A, Q ортогональна', { skip: !hasPhp && 'нет php' }, () => {
  const A = [[1, 2], [3, 4]];
  const out = phpJson(`
    $A = RitaDenseMatrix::fromRows(${JSON.stringify(A)});
    $qr = $A->qr();
    echo json_encode(['x' => RitaDenseMatrix::qrSolve($A, [5.0, 6.0]), 'Q' => $qr['Q']->toRows(), 'R' => $qr['R']->toRows()]);`);
  near(out.x[0], -4, 1e-9, 'x0');
  near(out.x[1], 4.5, 1e-9, 'x1');
  for (let i = 0; i < 2; i++) {
    for (let j = 0; j < 2; j++) {
      let qtq = 0;
      let qr = 0;
      for (let k = 0; k < 2; k++) {
        qtq += out.Q[k][i] * out.Q[k][j];
        qr += out.Q[i][k] * out.R[k][j];
      }
      near(qtq, i === j ? 1 : 0, 1e-12, `QᵀQ[${i}][${j}]`);
      near(qr, A[i][j], 1e-12, `QR[${i}][${j}]`);
    }
  }
});

// --- Балка Тимошенко, собственный вес и конденсация шарниров (f3-2-2) ---
const G_SHEAR = 80000;
const AS = 1600;
const RHO = 7.85e-6; // кг/мм³ (сталь)
const G_MM = 9806.65; // мм/с²

function solveSpace(scene) {
  const memDir = path.join(os.tmpdir(), `rita-frame3d-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      require 'Rita/brain/infra/RitaMemory.php';
      require 'Rita/brain/competences/engineering/solvers/RitaFrame3DSolver.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
      $scene = json_decode(stream_get_contents(STDIN), true);
      echo json_encode((new RitaFrame3DSolver($m))->solve($scene), JSON_UNESCAPED_UNICODE);`;
    const r = spawnSync('php', ['-d', 'memory_limit=512M', '-r', code], {
      cwd: root,
      input: JSON.stringify(scene),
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

test('плоская балка Тимошенко: прогиб консоли F·L³/(3EI) + F·L/(G·As), сдвиг увеличивает прогиб', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const L = 100;
  const F = 1000;
  const euler = (F * L ** 3) / (3 * E * I);
  const shear = (F * L) / (G_SHEAR * AS);
  const timoshenko = solve({
    nodes: [[0, 0], [L, 0]],
    elements: [{ i: 0, j: 1, E, A: 2000, I, G: G_SHEAR, As: AS }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [{ node: 1, fy: -F }],
  });
  assert.equal(timoshenko.ok, true, timoshenko.error || JSON.stringify(timoshenko.mechanism));
  near(Math.abs(timoshenko.displacements[1][1]), euler + shear, (euler + shear) * 1e-9, 'прогиб Тимошенко');
  const eulerOnly = solve({
    nodes: [[0, 0], [L, 0]],
    elements: [{ i: 0, j: 1, E, A: 2000, I }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [{ node: 1, fy: -F }],
  });
  assert.ok(Math.abs(eulerOnly.displacements[1][1]) < Math.abs(timoshenko.displacements[1][1]), 'сдвиг обязан увеличивать прогиб');
});

test('плоская балка: собственный вес ρ·A·g даёт реакции w·L/2 и момент w·L²/8', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const L = 1000;
  const w = (RHO * 2000 * G_MM) / 1000;
  const out = solve({
    nodes: [[0, 0], [L, 0]],
    elements: [{ i: 0, j: 1, E, A: 2000, I, rho: RHO, releases: { i: ['rz'], j: ['rz'] } }],
    supports: [{ node: 0, fix: ['ux', 'uy'] }, { node: 1, fix: ['ux', 'uy'] }],
    loads: [],
    gravity: [0, -G_MM],
  });
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  near(out.reactions[0][1], (w * L) / 2, 1e-6, 'реакция узла 0');
  near(out.reactions[1][1], (w * L) / 2, 1e-6, 'реакция узла 1');
  near(out.forces[0].M[1], (w * L * L) / 8, 1e-6, 'момент посередине');
});

test('плоская балка: плотность без гравитации — отказ gravity, а не тихий ноль', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = solve({
    nodes: [[0, 0], [1000, 0]],
    elements: [{ i: 0, j: 1, E, A: 2000, I, rho: RHO }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [],
  });
  assert.equal(out.ok, false);
  assert.equal(out.error, 'gravity');
});

test('пространственная балка 12×12 Тимошенко: прогиб консоли F·L³/(3EI) + F·L/(G·As)', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const L = 100;
  const F = 1000;
  const euler = (F * L ** 3) / (3 * E * I);
  const shear = (F * L) / (G_SHEAR * AS);
  const out = solveSpace({
    nodes: [[0, 0, 0], [L, 0, 0]],
    elements: [{ i: 0, j: 1, E, G: G_SHEAR, A: 2000, Iy: I, Iz: I, J: 100000, Asy: AS, Asz: AS }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'uz', 'rx', 'ry', 'rz'] }],
    loads: [{ node: 1, fy: -F }],
  });
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  near(Math.abs(out.displacements[1][1]), euler + shear, (euler + shear) * 1e-9, 'прогиб Тимошенко 3D');
});

test('пространственная балка: собственный вес даёт реакции w·L/2 и момент w·L²/8', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const L = 1000;
  const w = (RHO * 2000 * G_MM) / 1000;
  const out = solveSpace({
    nodes: [[0, 0, 0], [L, 0, 0]],
    elements: [{ i: 0, j: 1, E, G: G_SHEAR, A: 2000, Iy: I, Iz: I, J: 100000, rho: RHO, releases: { i: ['rz', 'ry'], j: ['rz', 'ry'] } }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'uz', 'rx'] }, { node: 1, fix: ['ux', 'uy', 'uz', 'rx'] }],
    loads: [],
    gravity: [0, -G_MM, 0],
  });
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  near(out.reactions[0][1], (w * L) / 2, 1e-6, 'реакция узла 0');
  near(out.reactions[1][1], (w * L) / 2, 1e-6, 'реакция узла 1');
  near(out.forces[0].Mz[1], (w * L * L) / 8, 1e-6, 'момент Mz посередине');
});

test('пространственная балка: конденсация шарниров на обоих концах — прогиб F·L³/(48EI)', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const L = 1000;
  const F = 1000;
  const Asec = 500;
  const expected = (F * L ** 3) / (48 * E * I);
  const out = solveSpace({
    nodes: [[0, 0, 0], [L / 2, 0, 0], [L, 0, 0]],
    elements: [
      { i: 0, j: 1, E, G: G_SHEAR, A: Asec, Iy: I, Iz: I, J: 100000, releases: { i: ['rz'] } },
      { i: 1, j: 2, E, G: G_SHEAR, A: Asec, Iy: I, Iz: I, J: 100000, releases: { j: ['rz'] } },
    ],
    supports: [{ node: 0, fix: ['ux', 'uy', 'uz', 'rx', 'ry'] }, { node: 2, fix: ['uy', 'uz', 'ry'] }],
    loads: [{ node: 1, fy: -F }],
  });
  assert.equal(out.ok, true, out.error || JSON.stringify(out.mechanism));
  near(Math.abs(out.displacements[1][1]), expected, expected * 1e-9, 'прогиб шарнирной балки 3D');
});

// --- Проверки предельных состояний: Мизес, прогиб, устойчивость и частота f₁ (f3-2-3) ---
function solveMany(scenes) {
  const memDir = path.join(os.tmpdir(), `rita-frame-checks-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      require 'Rita/brain/infra/RitaMemory.php';
      require 'Rita/brain/competences/engineering/solvers/RitaFrameSolver.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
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

const BUCKLING_E = 210000;
const BUCKLING_RY = 235;
const BUCKLING_L = { fixedFreeMu: 2, area: 500, inertia: 200000 };

/** φ(λ̄) по формуле СП 16.13330 — независимый пересчёт в тесте. */
function spPhi(lambdaBar, Ry = BUCKLING_RY, E = BUCKLING_E) {
  if (lambdaBar <= 0.4) return 1;
  const phi = 1 - (0.073 - (5.53 * Ry * lambdaBar) / E) * lambdaBar ** 2;
  return phi > 0 ? phi : 0;
}

test('проверки Мизеса, прогиба, устойчивости и f₁ на настоящем пути решателя', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const F = 1000;
  const [beam, failDeflection, column, shortColumn, frequency, resonanceBad, resonanceOk, noData] = solveMany([
    {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I, yield: BUCKLING_RY, W: 200000 }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [{ node: 1, fy: -F }],
      deflection_limit: 10,
    },
    {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I, yield: BUCKLING_RY, W: 200000 }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [{ node: 1, fy: -F }],
      deflection_limit: 5,
    },
    {
      nodes: [[0, 0], [0, 1000]],
      elements: [{ i: 0, j: 1, E, A, I, yield: BUCKLING_RY, W: 200000, end: 'fixed-free' }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [{ node: 1, fy: -F }],
    },
    {
      nodes: [[0, 0], [0, 100]],
      elements: [{ i: 0, j: 1, E, A: BUCKLING_L.area, I: BUCKLING_L.inertia, yield: BUCKLING_RY, W: 200000, end: 'fixed-free' }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [{ node: 1, fy: -F }],
    },
    {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [],
      masses: { 1: 100 },
    },
    {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [],
      masses: { 1: 100 },
      excitation_frequency: 5.649440047238,
    },
    {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [],
      masses: { 1: 100 },
      excitation_frequency: 3.0,
    },
    {
      nodes: [[0, 0], [1000, 0]],
      elements: [{ i: 0, j: 1, E, A, I }],
      supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
      loads: [{ node: 1, fy: -F }],
      checks: true,
    },
  ]);

  // Мизес: σ = M/W = 5 МПа, τ = F/A = 2 МПа, σэкв = √(5² + 3·2²) = √37.
  assert.equal(beam.ok, true, beam.error);
  const mises = beam.checks.find((c) => c.kind === 'stress_mises');
  assert.ok(mises, 'нет проверки Мизеса');
  near(mises.have, Math.sqrt(37), 1e-9, 'σэкв консоли');
  near(mises.safety_factor, BUCKLING_RY / Math.sqrt(37), 1e-9, 'запас по Мизесу');
  near(mises.limit, BUCKLING_RY, 1e-9, 'предел Ry·γc');
  assert.equal(mises.passed, true);
  assert.equal(mises.section, 'start');
  assert.equal(mises.standard, 'sp16.13330.2017/8.2.1');

  // Прогиб F·L³/(3EI) = 7,9365 мм: при пределе 10 проходит, при 5 — нет.
  const pass = beam.checks.find((c) => c.kind === 'deflection');
  const bad = failDeflection.checks.find((c) => c.kind === 'deflection');
  const expectedDeflection = (F * 1000 ** 3) / (3 * E * I);
  near(pass.have, expectedDeflection, 1e-9, 'прогиб консоли');
  assert.equal(pass.passed, true);
  assert.equal(pass.limit, 10);
  assert.equal(bad.passed, false);
  assert.equal(bad.limit, 5);
  near(bad.safety_factor, 5 / expectedDeflection, 1e-9, 'запас по прогибу');

  // Устойчивость: μ = 2, λ = 2000/√(I/A) = 100, λ̄ = λ·√(Ry/E).
  const lambda = (BUCKLING_L.fixedFreeMu * 1000) / Math.sqrt(BUCKLING_L.inertia / BUCKLING_L.area);
  const lambdaBar = lambda * Math.sqrt(BUCKLING_RY / BUCKLING_E);
  const capacity = spPhi(lambdaBar) * BUCKLING_L.area * BUCKLING_RY;
  const buckling = column.checks.find((c) => c.kind === 'buckling');
  assert.ok(buckling, 'нет проверки устойчивости');
  near(buckling.slenderness, lambda, 1e-9, 'гибкость λ');
  near(buckling.lambda_bar, lambdaBar, 1e-9, 'условная гибкость λ̄');
  near(buckling.phi, spPhi(lambdaBar), 1e-12, 'φ по кривой b');
  near(buckling.limit, capacity, 1e-6, 'несущая способность φ·A·Ry');
  near(buckling.safety_factor, capacity / F, 1e-6, 'запас устойчивости');
  assert.equal(buckling.passed, true);
  assert.equal(buckling.mu, 2);
  const short = shortColumn.checks.find((c) => c.kind === 'buckling');
  assert.ok(short, 'нет проверки короткой стойки');
  near(short.phi, 1, 1e-12, 'короткая стойка: φ = 1');
  assert.ok(short.limit > buckling.limit, 'короткая стойка несёт больше длинной');

  // Первая частота консоли с концевой массой m: f₁ = √(3EI/(L³·m))/2π.
  near(frequency.frequency, Math.sqrt(126000 / 100) / (2 * Math.PI), 1e-9, 'f₁ консоли с массой');
  const resonance = resonanceBad.checks.find((c) => c.kind === 'resonance');
  assert.ok(resonance, 'нет проверки отстройки от резонанса');
  near(resonance.have, 0, 1e-6, 'на резонансе отстройка равна нулю');
  assert.equal(resonance.passed, false);
  const safe = resonanceOk.checks.find((c) => c.kind === 'resonance');
  assert.equal(safe.passed, true);
  near(safe.have, Math.abs(frequency.frequency / 3 - 1), 1e-9, 'отстройка от 3 Гц');

  // Каждая проверка называет величины, которыми управляется её условие (поле governing_vars контракта solver.frame).
  assert.deepEqual(mises.governing_vars, ['N', 'M', 'Q', 'A', 'W', 'As'], 'величины проверки Мизеса');
  assert.deepEqual(buckling.governing_vars, ['N', 'L', 'I', 'A', 'Ry', 'mu'], 'величины устойчивости');
  assert.deepEqual(pass.governing_vars, ['delta_max', 'delta_limit'], 'величины прогиба');
  assert.deepEqual(resonance.governing_vars, ['frequency', 'excitation_frequency'], 'величины отстройки');
  assert.equal(pass.standard, 'sp20.13330.2016', 'норма прогиба — СП 20.13330');
  assert.equal(resonance.standard, 'sp20.13330.2016', 'норма отстройки — СП 20.13330');

  // Запрошены проверки, а данных о сечении нет — отказ кодом, а не тихий пропуск.
  assert.equal(noData.ok, false);
  assert.equal(noData.error, 'check.section');
});

// --- Подбор оптимального профиля из rita_eng_profile и порт solver.frame (f3-2-4) ---
function phpRun(body, input) {
  const memDir = path.join(os.tmpdir(), `rita-profile-${process.pid}-${Date.now()}-${Math.random().toString(36).slice(2)}`);
  mkdirSync(memDir, { recursive: true });
  try {
    const code = `
      $root = getcwd();
      require_once $root . '/Rita/brain/infra/RitaMemory.php';
      require_once $root . '/Rita/brain/competences/engineering/solvers/RitaFrameSolver.php';
      require_once $root . '/Rita/brain/core/think/RitaThink.php';
      require_once $root . '/Rita/brain/ports/RitaPorts.php';
      $m = RitaMemory::open(':memory:');
      $m->deploy(null, getenv('RITA_MEMORY_DIR'));
      $in = json_decode(stream_get_contents(STDIN), true);
      $solver = new RitaFrameSolver($m);
      $picker = new RitaProfilePicker($m);
      $ports = new RitaPorts($m);
      $out = null;
      ${body}
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const r = spawnSync('php', ['-d', 'memory_limit=512M', '-r', code], {
      cwd: root,
      input: JSON.stringify(input ?? null),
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

test('RitaProfilePicker: самый лёгкий профиль по требованию Wy в ряду tube_rect', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = phpRun(`$out = [
    $picker->pick(['kind' => 'tube_rect', 'min_Wy' => 20000.0]),
    $picker->pick(['kind' => 'tube_rect', 'min_Wy' => 15000.0]),
    $picker->pick(['kind' => 'tube_rect', 'min_Wy' => 1000000.0]),
  ];`);
  // 80×80×4 — первый по ряду с Wy ≥ 20000 (у 60×60×4 Wy = 15 690).
  assert.equal(out[0].id, 'prof:30245_80x80x4');
  assert.ok(out[0].Wy >= 20000 && out[0].mass > 0, JSON.stringify(out[0]));
  // 60×60×4 — первый с Wy ≥ 15000, но легче 80×80×4.
  assert.equal(out[1].id, 'prof:30245_60x60x4');
  assert.ok(out[1].Wy >= 15000 && out[1].Wy < out[0].Wy, `Wy ${out[1].Wy}`);
  assert.ok(out[1].mass < out[0].mass, 'лёгкий профиль должен быть дешевле по массе');
  assert.equal(out[2], null, 'нет подходящего профиля — null, а не выдуманное сечение');
});

test('RitaProfilePicker: ряд профилей по возрастанию массы, табличные моменты ГОСТ', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const out = phpRun(`$out = [
    array_map(fn(array $p): array => [$p['id'], $p['mass']], $picker->series('tube_rect')),
    array_map(fn(array $p): array => [$p['id'], $p['mass'], $p['Wy'], $p['Iy']], $picker->series('ibeam')),
  ];`);
  const tubes = out[0];
  assert.equal(tubes[0][0], 'prof:30245_20x20x2', 'самый лёгкий профиль ряда');
  for (let k = 1; k < tubes.length; k++) assert.ok(tubes[k][1] >= tubes[k - 1][1], `масса растёт: ${tubes[k][0]}`);
  // Двутавр 10 по ГОСТ 8239-89: Ix = 198 см⁴, Wx = 39,7 см³ — берутся из справочника, а не выводятся.
  const beam = out[1].find((r) => r[0] === 'prof:8239_100');
  assert.ok(beam, 'двутавр 10 в ряду');
  near(beam[3], 1.98e6, 1e-9, 'Iy двутавра 10');
  near(beam[2], 3.97e4, 1e-9, 'Wy двутавра 10');
});

test('RitaFrameSolver::design: самый лёгкий профиль, проходящий Мизес консоли', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const scene = {
    nodes: [[0, 0], [1000, 0]],
    elements: [{ i: 0, j: 1, E, end: 'fixed-free' }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [{ node: 1, fy: -1000 }],
    material: { yield: BUCKLING_RY },
    auto_profile: { kind: 'tube_rect' },
  };
  const out = phpRun('$out = $solver->design($in);', scene);
  assert.equal(out.selected, true, JSON.stringify(out.attempts));
  assert.equal(out.profile_id, 'prof:30245_40x40x3', 'лёгкая труба 30×30×2 Мизес не держит, 40×40×3 держит');
  const mises = out.checks.find((c) => c.kind === 'stress_mises');
  assert.ok(mises && mises.passed === true, 'выбранный профиль проходит Мизес');
  // 30×30×2 — предыдущий по ряду, он обязан провалить прочность.
  const at30 = out.attempts.find((a) => a.id === 'prof:30245_30x30x2');
  assert.ok(at30 && at30.passed === false && at30.failed.includes('stress_mises'), JSON.stringify(at30));
  // Перебор идёт по возрастанию массы, выбранный — первый проходящий, то есть самый лёгкий.
  for (let k = 1; k < out.attempts.length; k++) assert.ok(out.attempts[k].mass_kg_m >= out.attempts[k - 1].mass_kg_m, 'масса кандидатов растёт');
  assert.equal(out.attempts[out.attempts.length - 1].passed, true, 'выбранный профиль проходит');
  assert.equal(out.profiles[0], 'prof:30245_40x40x3', 'сечение стержня — из выбранного профиля');
});

test('RitaFrameSolver::design: предельный прогиб поднимает профиль на следующий проходящий', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const scene = {
    nodes: [[0, 0], [1000, 0]],
    elements: [{ i: 0, j: 1, E, end: 'fixed-free' }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [{ node: 1, fy: -1000 }],
    material: { yield: BUCKLING_RY },
    deflection_limit: 5.0,
    auto_profile: { kind: 'tube_rect' },
  };
  const out = phpRun('$out = $solver->design($in);', scene);
  assert.equal(out.profile_id, 'prof:30245_60x60x4', 'прочнейшая 40×40×3 по прогибу не проходит, 50×50×3 тоже');
  const at50 = out.attempts.find((a) => a.id === 'prof:30245_50x50x3');
  assert.ok(at50 && at50.failed.includes('deflection'), JSON.stringify(at50));
  const defl = out.checks.find((c) => c.kind === 'deflection');
  assert.ok(defl && defl.passed === true && defl.limit === 5.0, JSON.stringify(defl));
  assert.ok(out.max_deflection <= 5.0, `прогиб ${out.max_deflection}`);
});

test('RitaFrameSolver: требование profile у стержня заполняет сечение и попадает в усилия', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const scene = {
    nodes: [[0, 0], [1000, 0]],
    elements: [{ i: 0, j: 1, E, profile: { kind: 'tube_rect', min_Wy: 20000.0 } }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [{ node: 1, fy: -1000 }],
  };
  const out = phpRun('$out = $solver->solve($in);', scene);
  assert.equal(out.ok, true, out.error);
  assert.equal(out.profiles[0], 'prof:30245_80x80x4');
  const iy = (80 * 80 ** 3 - 72 * 72 ** 3) / 12; // Iy трубы 80×80×4
  const expected = (1000 * 1000 ** 3) / (3 * E * iy);
  near(Math.abs(out.displacements[1][1]), expected, expected * 0.02, 'прогиб с сечением выбранного профиля');
});

test('порт solver.frame: сцена с auto_profile идёт путём подбора и отдаёт выбранный профиль', { skip: !hasPhp && 'нет php с pdo_sqlite' }, () => {
  const scene = {
    nodes: [[0, 0], [1000, 0]],
    elements: [{ i: 0, j: 1, E, end: 'fixed-free' }],
    supports: [{ node: 0, fix: ['ux', 'uy', 'rz'] }],
    loads: [{ node: 1, fy: -1000 }],
    material: { yield: BUCKLING_RY },
    auto_profile: { kind: 'tube_rect' },
  };
  const out = phpRun('$out = $ports->port("solver.frame")->call(["scene" => $in]);', scene);
  assert.equal(out.ok, true, out.error);
  assert.equal(out.selected, true);
  assert.equal(out.profile_id, 'prof:30245_40x40x3');
  assert.ok(Array.isArray(out.attempts) && out.attempts.length >= 4, 'перебраны кандидаты до первого проходящего');
  assert.ok(out.profile && out.profile.mass_kg_m > 0 && out.profile.area_mm2 > 0, JSON.stringify(out.profile));
});
