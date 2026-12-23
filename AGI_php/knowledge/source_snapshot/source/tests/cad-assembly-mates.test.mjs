/**
 * Ядро 3D-сопряжений: невязки и аналитический Якобиан (f4-2-1).
 * Проверяются точные числа невязок, знаки, соответствие аналитического Якобиана численному,
 * сборка общей системы, проверка готовой посадки и настоящий путь через rita-compile.
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {
  rodrigues, rightJacobian, skew,
  worldDir, worldPoint, pointDerivative, directionDerivative,
  evaluateMate, mateJacobian, mateResidualNorm, checkMateFrames, buildMateSystem,
  numericJacobian, residualFunction, poseToParams, identityPose,
  featureFromFrame, MATE_RESIDUAL_ROWS,
  solveLinear, normalEquations, lmStep, solveLevenbergMarquardt, solveMateFrames,
  axisAngleOf, transformFrame, createMoveFromPose,
  transpose, rref, matrixRank, nullSpace, normalizeColumns,
  analyzeDOF, findMinimalConflict, analyzeAssembly,
  mateGraph, mateBody, composePose, relativePose, rodriguesFromMatrix, generateAssemblyMoves,
} from '../../assets/js/cad/assembly/cad-assembly-mates.mjs';

const close = (a, b, tol = 1e-9) => Math.abs(a - b) <= tol;
const closeV = (a, b, tol = 1e-9) => a.length === b.length && a.every((x, i) => close(x, b[i], tol));
const maxDiff = (A, B) => {
  let m = 0;
  for (let i = 0; i < A.length; i += 1) for (let j = 0; j < A[i].length; j += 1) m = Math.max(m, Math.abs(A[i][j] - B[i][j]));
  return m;
};

test('Родриг: ось z на 90° и ортонормированность с определителем +1', () => {
  const pose = { t: [0, 0, 0], w: [0, 0, Math.PI / 2] };
  assert.ok(closeV(worldDir(pose, [1, 0, 0]), [0, 1, 0], 1e-12));
  assert.ok(closeV(worldDir(pose, [0, 1, 0]), [-1, 0, 0], 1e-12));
  const R = rodrigues([0.4, -0.7, 0.2]);
  const c0 = [R[0][0], R[1][0], R[2][0]];
  const c1 = [R[0][1], R[1][1], R[2][1]];
  const c2 = [R[0][2], R[1][2], R[2][2]];
  const d = (a, b) => a[0] * b[0] + a[1] * b[1] + a[2] * b[2];
  assert.ok(close(d(c0, c1), 0, 1e-12) && close(d(c1, c2), 0, 1e-12) && close(d(c0, c2), 0, 1e-12));
  assert.ok(close(d(c0, c0), 1, 1e-12) && close(d(c1, c1), 1, 1e-12) && close(d(c2, c2), 1, 1e-12));
  const cr = [c1[1] * c2[2] - c1[2] * c2[1], c1[2] * c2[0] - c1[0] * c2[2], c1[0] * c2[1] - c1[1] * c2[0]];
  assert.ok(closeV(cr, c0, 1e-12), 'определитель +1 (правая тройка)');
});

test('Производная точки и направления по q совпадает с численной', () => {
  const pose = { t: [1, 2, 3], w: [0.3, -0.4, 0.5] };
  const pLocal = [10, 20, 30];
  const q = poseToParams(pose, identityPose());
  const numPoint = numericJacobian((x) => worldPoint({ t: x.slice(0, 3), w: x.slice(3, 6) }, pLocal), q);
  const anPoint = pointDerivative(pose, pLocal);
  for (let i = 0; i < 3; i += 1) for (let k = 0; k < 6; k += 1) assert.ok(close(anPoint[k][i], numPoint[i][k], 1e-6));
  const numDir = numericJacobian((x) => worldDir({ t: x.slice(0, 3), w: x.slice(3, 6) }, [1, 2, 3]), q);
  const anDir = directionDerivative(pose, [1, 2, 3]);
  for (let i = 0; i < 3; i += 1) {
    for (let k = 0; k < 3; k += 1) assert.ok(close(anDir[k][i], 0, 1e-12), 'направление не зависит от t');
    for (let k = 3; k < 6; k += 1) assert.ok(close(anDir[k][i], numDir[i][k], 1e-6));
  }
  assert.ok(close(skew([1, 2, 3])[0][1], -3) && close(skew([1, 2, 3])[1][0], 3));
  const Jr0 = rightJacobian([0, 0, 0]);
  assert.ok(closeV(Jr0[0], [1, 0, 0], 1e-12) && closeV(Jr0[1], [0, 1, 0], 1e-12) && closeV(Jr0[2], [0, 0, 1], 1e-12), 'в нуле правый Якобиан единичен');
});

const planeA = { kind: 'plane', center: [0, 0, 0], normal: [0, 0, 1] };
const planeB = { kind: 'plane', center: [0, 0, 5], normal: [0, 0, 1] };

test('coincident: невязки плоскостей и аналитический Якобиан', () => {
  const mate = { kind: 'coincident', a: planeA, b: planeB, offset: 5 };
  const ev = evaluateMate(mate, identityPose(), identityPose());
  assert.equal(ev.rows, 4);
  assert.equal(ev.rows, MATE_RESIDUAL_ROWS.coincident);
  assert.ok(closeV(ev.residual, [0, 0, 0, 0], 1e-12), 'плоскости совмещены с зазором 5 мм');
  assert.ok(checkMateFrames('coincident', planeA, planeB, { offset: 5 }).satisfied);

  // Наклон на 0.2 рад вокруг x: невязка направлений (z × nB) = [sin 0.2, 0, 0].
  const poseB = { t: [0, 0, 0], w: [0.2, 0, 0] };
  const ev2 = evaluateMate(mate, identityPose(), poseB);
  assert.ok(close(ev2.residual[0], Math.sin(0.2), 1e-12) && close(ev2.residual[1], 0, 1e-12) && close(ev2.residual[2], 0, 1e-12));
  const num = numericJacobian(residualFunction(mate), poseToParams(identityPose(), poseB));
  assert.ok(maxDiff(ev2.jacobian, num) < 1e-5, `Якобиан совпал (разница ${maxDiff(ev2.jacobian, num)})`);
  // Сдвиг B ещё на 2 мм вдоль нормали меняет только дистанционную строку: 7 − 5 = 2.
  const poseB2 = { t: [0, 0, 2], w: [0, 0, 0] };
  const ev3 = evaluateMate(mate, identityPose(), poseB2);
  assert.ok(close(ev3.residual[3], 2, 1e-12));
});

test('coaxial: соосность вала и отверстия, радиальный сдвиг 5 мм', () => {
  const a = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 10 };
  const b = { kind: 'cylinder', center: [3, 4, 0], axis: [0, 0, 1], radius: 10 };
  const mate = { kind: 'coaxial', a, b };
  const ev = evaluateMate(mate, identityPose(), identityPose());
  assert.equal(ev.rows, MATE_RESIDUAL_ROWS.coaxial);
  assert.ok(closeV(ev.residual, [0, 0, 0, 4, -3, 0], 1e-12));
  assert.ok(close(mateResidualNorm(mate, identityPose(), identityPose()), 5, 1e-12), 'оси разнесены на 5 мм');
  const num = numericJacobian(residualFunction(mate), poseToParams(identityPose(), identityPose()));
  assert.ok(maxDiff(ev.jacobian, num) < 1e-5);

  const aligned = { kind: 'coaxial', a, b: { ...b, center: [0, 0, -7] } };
  assert.ok(close(mateResidualNorm(aligned, identityPose(), identityPose()), 0, 1e-12));
  assert.ok(checkMateFrames('coaxial', a, { ...b, center: [0, 0, 20] }).satisfied);
  const tilted = evaluateMate({ kind: 'coaxial', a, b: { ...b, center: [0, 0, 0] } }, identityPose(), { t: [0, 0, 0], w: [0.1, 0, 0] });
  assert.ok(tilted.residual.slice(0, 3).some((v) => Math.abs(v) > 1e-3), 'наклонённая ось даёт невязку направлений');
});

test('parallel, perpendicular, angle: значения и производные', () => {
  const z = { kind: 'axis', center: [0, 0, 0], axis: [0, 0, 1] };
  const x = { kind: 'axis', center: [0, 0, 0], axis: [1, 0, 0] };
  assert.ok(closeV(evaluateMate({ kind: 'parallel', a: z, b: z }, identityPose(), identityPose()).residual, [0, 0, 0], 1e-12));
  assert.ok(closeV(evaluateMate({ kind: 'parallel', a: z, b: x }, identityPose(), identityPose()).residual, [0, 1, 0], 1e-12));
  assert.ok(close(evaluateMate({ kind: 'perpendicular', a: z, b: x }, identityPose(), identityPose()).residual[0], 0, 1e-12));
  assert.ok(close(evaluateMate({ kind: 'perpendicular', a: z, b: z }, identityPose(), identityPose()).residual[0], 1, 1e-12));

  const ang60 = { kind: 'angle', a: z, b: z, angleDeg: 60 };
  const poseB = { t: [0, 0, 0], w: [0, Math.PI / 3, 0] };
  assert.ok(close(evaluateMate(ang60, identityPose(), poseB).residual[0], 0, 1e-12), 'угол 60° сошёлся');
  assert.ok(close(evaluateMate({ kind: 'angle', a: z, b: z, angleDeg: 0 }, identityPose(), poseB).residual[0], -0.5, 1e-12));

  for (const mate of [{ kind: 'parallel', a: z, b: x }, { kind: 'perpendicular', a: z, b: x }, ang60]) {
    const ev = evaluateMate(mate, identityPose(), poseB);
    const num = numericJacobian(residualFunction(mate), poseToParams(identityPose(), poseB));
    assert.ok(maxDiff(ev.jacobian, num) < 1e-5, `${mate.kind}: разница ${maxDiff(ev.jacobian, num)}`);
  }
});

test('gear_ratio: межосевое расстояние и передаточное число', () => {
  const a = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 40 };
  const b = { kind: 'cylinder', center: [100, 0, 0], axis: [0, 0, 1], radius: 60 };
  const mate = { kind: 'gear_ratio', a, b, ratio: 1.5, centerDist: 100 };
  assert.equal(MATE_RESIDUAL_ROWS.gear_ratio, 5);
  assert.ok(close(mateResidualNorm(mate, identityPose(), identityPose()), 0, 1e-12), 'ав = 100 мм сошлось');
  const off = { kind: 'gear_ratio', a, b: { ...b, center: [100, 5, 0] }, ratio: 1.5, centerDist: 100 };
  assert.ok(close(evaluateMate(off, identityPose(), identityPose()).residual[3], 25, 1e-12), 'смещение 5 мм → 25');
  const num = numericJacobian(residualFunction(off), poseToParams(identityPose(), identityPose()));
  assert.ok(maxDiff(evaluateMate(off, identityPose(), identityPose()).jacobian, num) < 1e-5);
  // Передаточное число входит в невязку: шестерня A повернулась на 0,3 рад — колесо B должно уйти на −0,3/i.
  const turnA = { t: [0, 0, 0], w: [0, 0, 0.3] };
  for (const i of [1.5, 3]) {
    const m2 = { ...mate, ratio: i };
    assert.ok(close(evaluateMate(m2, turnA, { t: [0, 0, 0], w: [0, 0, -0.3 / i] }).residual[4], 0, 1e-12), `i = ${i}: согласованный поворот`);
    assert.ok(Math.abs(evaluateMate(m2, turnA, identityPose()).residual[4] - 0.3) < 1e-12, `i = ${i}: B стоит — невязка 0,3`);
  }
  assert.ok(Math.abs(evaluateMate(mate, turnA, { t: [0, 0, 0], w: [0, 0, -0.2] }).residual[4]) < 1e-12, 'i = 1,5: −0,2 рад');
  assert.ok(Math.abs(evaluateMate({ ...mate, ratio: 3 }, turnA, { t: [0, 0, 0], w: [0, 0, -0.2] }).residual[4] + 0.3) < 1e-12, 'i = 3 даёт другую невязку');
  const inner = { ...mate, mesh: 'internal' };
  assert.ok(Math.abs(evaluateMate(inner, turnA, { t: [0, 0, 0], w: [0, 0, 0.2] }).residual[4]) < 1e-12, 'внутреннее зацепление — в одну сторону');
  const numTurn = numericJacobian(residualFunction(mate), poseToParams(turnA, { t: [0, 0, 0], w: [0, 0, -0.1] }));
  assert.ok(maxDiff(evaluateMate(mate, turnA, { t: [0, 0, 0], w: [0, 0, -0.1] }).jacobian, numTurn) < 1e-5, 'Якобиан с поворотом');
  assert.throws(() => evaluateMate({ kind: 'gear_ratio', a, b, ratio: 0, centerDist: 100 }, identityPose(), identityPose()), /передаточное/);
  assert.throws(() => evaluateMate({ kind: 'gear_ratio', a, b, ratio: 2, centerDist: 0 }, identityPose(), identityPose()), /межосевое/);
});

test('Общая система: строки, столбцы и нулевая невязка согласованной сборки', () => {
  const a = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 40 };
  const b = { kind: 'cylinder', center: [100, 0, 0], axis: [0, 0, 1], radius: 60 };
  const poses = { base: identityPose(), gear1: identityPose(), gear2: { t: [100, 0, 0], w: [0, 0, 0] } };
  const mates = [
    { kind: 'coaxial', bodyA: 'gear1', bodyB: 'base', a, b: { ...a, center: [0, 0, 0] } },
    { kind: 'gear_ratio', bodyA: 'gear1', bodyB: 'gear2', a, b: { ...b, center: [0, 0, 0] }, ratio: 1.5, centerDist: 100 },
  ];
  const sys = buildMateSystem({ poses, mates, fixed: 'base' });
  assert.equal(sys.rows, 6 + 5);
  assert.equal(sys.cols, 12, 'два свободных тела по 6');
  assert.deepEqual(sys.variables, ['gear1', 'gear2']);
  assert.ok(sys.residual.every((v) => close(v, 0, 1e-12)), 'согласованная сборка: Φ = 0');

  const sys2 = buildMateSystem({ poses, mates, fixed: 'gear1' });
  assert.equal(sys2.cols, 12, 'закреплён gear1 — свободны base и gear2');
  // Явный список переменных: одно сопряжение с закреплённым первым телом — 6 столбцов.
  const sys3 = buildMateSystem({ poses, mates: [mates[1]], fixed: 'gear1', variables: ['gear1', 'gear2'] });
  assert.equal(sys3.cols, 6);
  assert.deepEqual(sys3.variables, ['gear2']);
  assert.equal(sys3.jacobian[0].length, 6);
});

test('featureFromFrame принимает рамку faceFrame и отбрасывает нулевую нормаль', () => {
  const f = featureFromFrame({ kind: 'plane', center: [1, 2, 3], normal: [0, 0, 10] });
  assert.equal(f.type, 'plane');
  assert.ok(closeV(f.normal, [0, 0, 1], 1e-12));
  const c = featureFromFrame({ kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 2], radius: 7 });
  assert.equal(c.type, 'axis');
  assert.equal(c.radius, 7);
  assert.throws(() => featureFromFrame({ kind: 'plane', center: [0, 0, 0], normal: [0, 0, 0] }), /нулев/);
});

test('Левенберг — Марквардт: линейная система, нормальные уравнения и демпфированный шаг', () => {
  const A = [[4, 1, 0], [1, 3, 1], [0, 1, 2]], b = [1, 2, 3];
  const x = solveLinear(A, b);
  assert.ok(x, 'невырожденная система решена');
  for (let i = 0; i < 3; i += 1) assert.ok(close(A[i][0] * x[0] + A[i][1] * x[1] + A[i][2] * x[2], b[i], 1e-12));
  assert.equal(solveLinear([[1, 1], [1, 1]], [1, 1]), null, 'вырожденная матрица → null');
  assert.throws(() => solveLinear([[1, 2]], [1]), /квадратная/);

  const ne = normalEquations([[1, 0], [0, 2]], [2, 4], 2);
  assert.ok(close(ne.H[0][0], 1, 1e-12) && close(ne.H[1][1], 4, 1e-12));
  assert.ok(close(ne.H[0][1], 0, 1e-12) && close(ne.H[1][0], 0, 1e-12), 'H симметрична');
  assert.ok(close(ne.g[0], 2, 1e-12) && close(ne.g[1], 8, 1e-12), 'g = JᵀΦ');

  const step = lmStep({ jacobian: [[1]], residual: [2], cols: 1 }, 0.1);
  assert.ok(close(step.delta[0], -2 / 1.1, 1e-12), 'Δq = −(JᵀJ + λI)⁻¹JᵀΦ');
  const diagStep = lmStep({ jacobian: [[2]], residual: [3], cols: 1 }, 0.5, { diagonal: true });
  assert.ok(close(diagStep.delta[0], -1, 1e-12), 'демпфирование по diag(JᵀJ): g = 6, 4 + 0.5·4 = 6 → Δ = −1');
  assert.throws(() => lmStep({ jacobian: [[1]], residual: [1], cols: 1 }, -1), /отрицательным/);
});

test('Левенберг — Марквардт: соосная посадка из нулевого положения за ≤12 шагов', () => {
  const a = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 10 };
  const b = { kind: 'cylinder', center: [3, 4, 0], axis: [0, 0, 1], radius: 10 };
  const r = solveMateFrames('coaxial', a, b);
  assert.ok(r.converged, `сошлось (${r.reason})`);
  assert.ok(r.iterations >= 1 && r.iterations <= 12, `шагов ${r.iterations}`);
  assert.ok(r.maxAbs < 1e-9, `‖Φ‖∞ = ${r.maxAbs}`);
  assert.ok(closeV(r.pose.t, [-3, -4, 0], 1e-9), 'сдвиг в точку соосности');
  assert.ok(closeV(r.pose.w, [0, 0, 0], 1e-9), 'поворота нет');
  assert.ok(close(r.pose.t[2], 0, 1e-12), 'вдоль свободной оси движение не навязано');
  assert.ok(close(r.norm, 0, 1e-9) && r.history.length === r.iterations);
  assert.ok(r.history.some((h) => h.accepted), 'хотя бы один шаг принят');
  assert.ok(checkMateFrames('coaxial', a, r.frameB).satisfied, 'рамка B после решения соосна');
  assert.ok(closeV(r.frameB.center, [0, 0, 0], 1e-9));
});

test('solveMateFrames: перпендикулярные оси «parallel» решаются повторным запуском', () => {
  const z = { kind: 'axis', center: [0, 0, 0], axis: [0, 0, 1] };
  const x = { kind: 'axis', center: [0, 0, 0], axis: [1, 0, 0] };
  const stop = solveMateFrames('parallel', z, x, { restarts: false });
  assert.equal(stop.converged, false, 'у невязки есть стационарная точка при строгой перпендикулярности');
  const r = solveMateFrames('parallel', z, x);
  assert.ok(r.converged, `повторный запуск сошёлся (${r.reason})`);
  assert.ok(r.attempts > 1, `попыток ${r.attempts}`);
  assert.ok(r.maxAbs < 1e-9, `‖Φ‖∞ = ${r.maxAbs}`);
  const axis = transformFrame(x, r.pose).axis;
  assert.ok(Math.abs(axis[2]) > 1 - 1e-9, 'ось B стала параллельна оси A');
});

test('Левенберг — Марквардт: сборка трёх тел (соосность + зубчатая пара) решается совместно', () => {
  const cyl = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 10 };
  const poses = {
    base: identityPose(),
    gear1: { t: [3, 4, 0], w: [0, 0, 0] },
    gear2: { t: [105, 6, 0], w: [0, 0, 0] },
  };
  const mates = [
    { kind: 'coaxial', bodyA: 'base', bodyB: 'gear1', a: cyl, b: cyl },
    { kind: 'gear_ratio', bodyA: 'gear1', bodyB: 'gear2', a: cyl, b: cyl, ratio: 1.5, centerDist: 100 },
  ];
  const r = solveLevenbergMarquardt({ poses, mates, fixed: 'base' });
  assert.ok(r.converged && r.reason === 'converged');
  assert.ok(r.iterations <= 12, `шагов ${r.iterations}`);
  assert.ok(r.maxAbs < 1e-9, `‖Φ‖∞ = ${r.maxAbs}`);
  assert.deepEqual(r.variables, ['gear1', 'gear2']);
  assert.ok(closeV(r.poses.gear1.t, [0, 0, 0], 1e-9), 'шестерня 1 села на ось корпуса');
  const g1 = r.poses.gear1, g2 = r.poses.gear2;
  assert.ok(close(Math.hypot(g2.t[0] - g1.t[0], g2.t[1] - g1.t[1]), 100, 1e-6), 'межосевое расстояние 100 мм');
  const system = buildMateSystem({ poses: r.poses, mates, fixed: 'base' });
  assert.ok(Math.max(...system.residual.map(Math.abs)) < 1e-9, 'Φ сборки в решении ноль');
});

test('Левенберг — Марквардт: переопределённая сборка даёт конфликт, а не ложное решение', () => {
  const top = { kind: 'plane', center: [0, 0, 10], normal: [0, 0, 1] };
  const bottom = { kind: 'plane', center: [0, 0, 0], normal: [0, 0, -1] };
  const r = solveLevenbergMarquardt({
    poses: { base: identityPose(), moving: identityPose() },
    mates: [
      { kind: 'coincident', bodyA: 'base', bodyB: 'moving', a: top, b: top, offset: 0 },
      { kind: 'coincident', bodyA: 'base', bodyB: 'moving', a: bottom, b: bottom, offset: 3 },
    ],
    fixed: 'base',
  });
  assert.equal(r.converged, false, 'противоречие не выдаётся за решение');
  assert.ok(['stalled', 'max-iterations'].includes(r.reason), `причина ${r.reason}`);
  assert.ok(close(r.maxAbs, 1.5, 1e-6), `наименьшая невязка компромисса ${r.maxAbs}`);
  assert.ok(close(r.poses.moving.t[2], -1.5, 1e-6), 'середина конфликта 0 и −3');
  assert.ok(r.history.some((h) => !h.accepted), 'отвергнутые шаги видны в истории');
});

test('solveMateFrames: плоскость с зазором садится без поворота; createMove повторяет положение', () => {
  const planeA = { kind: 'plane', center: [0, 0, 0], normal: [0, 0, 1] };
  const planeB = { kind: 'plane', center: [2, 3, 7], normal: [0, 0, 1] };
  const r = solveMateFrames('coincident', planeA, planeB, { offset: 5 });
  assert.ok(r.converged);
  assert.ok(closeV(r.pose.t, [0, 0, -2], 1e-9), 'зазор 5 мм при исходных 7 мм → сдвиг −2');
  assert.ok(close(r.rotateDeg, 0, 1e-12));
  assert.ok(closeV(r.frameB.center, [2, 3, 5], 1e-9));
  assert.ok(checkMateFrames('coincident', planeA, r.frameB, { offset: 5 }).satisfied);
  assert.ok(Math.max(...evaluateMate({ kind: 'coincident', a: planeA, b: planeB, offset: 5 }, identityPose(), r.pose).residual.map(Math.abs)) < 1e-9);

  const pose = { t: [1, 2, 3], w: [0, 0, Math.PI / 2] };
  const aa = axisAngleOf(pose);
  assert.ok(close(aa.angleDeg, 90, 1e-12) && closeV(aa.axis, [0, 0, 1], 1e-12));
  const c = [10, 0, 0];
  const move = createMoveFromPose(pose, c);
  assert.ok(closeV(move.translate, [-9, 12, 3], 1e-12), 'T = t + R·c − c: поворот вокруг центра');
  assert.ok(close(move.rotateDeg, 90, 1e-12) && closeV(move.axis, [0, 0, 1], 1e-12));
  const R = rodrigues(pose.w), p = [10, 0, 0];
  const sent = [0, 1, 2].map((k) => move.translate[k] + c[k] + R[k][0] * (p[0] - c[0]) + R[k][1] * (p[1] - c[1]) + R[k][2] * (p[2] - c[2]));
  const want = worldPoint(pose, p);
  assert.ok(closeV(sent, want, 1e-12), 'операция createMove даёт то же положение');
  const frame = transformFrame(planeB, r.pose);
  assert.ok(closeV(frame.center, [2, 3, 5], 1e-9) && closeV(frame.normal, [0, 0, 1], 1e-12));
});

test('Настоящий путь: компилятор rita-compile хранит проверку невязки сопряжения', async () => {
  const { createRita } = await import('../../Rita/js/rita.mjs');
  const { loadSnapshot } = await import('../../Rita/tools/eval.mjs');
  const rita = createRita(loadSnapshot());
  const parsed = rita.parse('cylinder name=sleeve d=20 h=40 at=0,0,0\ncylinder name=shaft d=10 h=60 at=40,0,0\nmate body=shaft with=sleeve type=coaxial');
  assert.deepEqual(parsed.errors, []);
  const compiled = rita.compile(parsed.commands);
  assert.deepEqual(compiled.errors, []);
  const op = compiled.operations.find((x) => x.parameters?.mate);
  assert.ok(op, 'операция сопряжения создана');
  assert.equal(typeof op.parameters.mate.verify, 'number', 'компилятор вызвал ядро сопряжений');
  assert.ok(op.parameters.mate.verify < 1e-6, `невязка ${op.parameters.mate.verify} мала`);
  assert.equal(op.parameters.mate.method, 'levenberg-marquardt', 'посадку уточнил решатель Левенберга — Марквардта');
  assert.equal(typeof op.parameters.mate.iterations, 'number');
  assert.ok(op.parameters.mate.maxAbs < 1e-9, `‖Φ‖∞ = ${op.parameters.mate.maxAbs}`);
  assert.equal(typeof op.parameters.rotateDeg, 'number');
  const t = op.parameters.translate;
  const movedB = { ...op.parameters.mate.faceB, center: op.parameters.mate.faceB.center.map((x, k) => x + t[k]) };
  assert.ok(closeV(movedB.center, [0, 0, 20], 1e-6), 'шек соосен втулке по центрам');
  assert.ok(checkMateFrames('coaxial', op.parameters.mate.faceA, movedB).satisfied, 'после хода тела сопряжение выполнено');
});

// ── f4-2-3: анализ DOF и минимального конфликта переопределения ─────────────

test('Линейная алгебра: ранг, ядро, RREF и нормировка столбцов', () => {
  assert.equal(matrixRank([[1, 2], [2, 4]]), 1, 'вторая строка кратна первой');
  assert.equal(matrixRank([[1, 0], [0, 1], [1, 1]]), 2);
  assert.equal(matrixRank([]), 0);
  assert.deepEqual(transpose([[1, 2, 3], [4, 5, 6]]), [[1, 4], [2, 5], [3, 6]]);

  const ns = nullSpace([[1, 2], [2, 4]]);
  assert.equal(ns.rank, 1);
  assert.equal(ns.nullity, 1);
  const v = ns.basis[0];
  assert.ok(close(v[0] * 1 + v[1] * 2, 0, 1e-9), 'вектор ядра обнуляет строку');
  assert.ok(close(v[0] * 2 + v[1] * 4, 0, 1e-9));

  const rr = rref([[1, 2], [3, 4]]);
  assert.equal(rr.rank, 2);
  assert.ok(close(rr.R[0][0], 1, 1e-12) && close(rr.R[0][1], 0, 1e-12));
  assert.ok(close(rr.R[1][0], 0, 1e-12) && close(rr.R[1][1], 1, 1e-12));
  // Нормировка столбцов: огромный разброс масштабов (мм против мм·рад⁻¹) не сбивает ранг.
  assert.equal(matrixRank([[1e-6, 0], [0, 1e6]]), 2);
  const nc = normalizeColumns([[3, 0], [0, 4]]);
  assert.ok(close(nc.scales[0], 3, 1e-12) && close(nc.scales[1], 4, 1e-12));
  assert.ok(close(nc.A[0][0], 1, 1e-12) && close(nc.A[1][1], 1, 1e-12));
});

test('Анализ DOF: свободное звено, соосность и изоляция', () => {
  const alone = analyzeDOF({ poses: { body: identityPose() } });
  assert.equal(alone.dof, 6, 'тело без сопряжений имеет все шесть степеней свободы');
  assert.deepEqual(alone.floating, ['body']);
  assert.ok(alone.bodies[0].isolated);
  assert.ok(alone.underConstrained);

  const cyl = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 10 };
  const r = analyzeDOF({
    poses: { base: identityPose(), shaft: identityPose() },
    mates: [{ kind: 'coaxial', bodyA: 'base', bodyB: 'shaft', a: cyl, b: cyl }],
    fixed: 'base',
  });
  assert.equal(r.cols, 6);
  assert.equal(r.rank, 4, 'соосность снимает четыре степени свободы');
  assert.equal(r.dof, 2, 'остаются ход вдоль оси и поворот вокруг неё');
  assert.equal(r.redundant, 2, 'из шести строк невязки независимы четыре');
  assert.equal(r.bodies.find((b) => b.id === 'shaft').dof, 2);
  assert.deepEqual(r.floating, [], 'вал не парит — он связан с корпусом');
  assert.ok(r.underConstrained, 'остаточные степени свободы есть');
});

test('Анализ DOF: парящее звено в цепи и полностью закреплённое тело', () => {
  const cyl = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 10 };
  const r = analyzeDOF({
    poses: { base: identityPose(), hub: identityPose(), screw: identityPose() },
    mates: [{ kind: 'coaxial', bodyA: 'base', bodyB: 'hub', a: cyl, b: cyl }],
    fixed: 'base',
  });
  assert.equal(r.dof, 8, 'два свободных тела: 12 − 4');
  assert.ok(r.floating.includes('screw'), 'винт ничем не удержан');
  assert.ok(r.bodies.find((b) => b.id === 'screw').isolated);
  assert.equal(r.bodies.find((b) => b.id === 'hub').dof, 2);

  const plane = { kind: 'plane', center: [0, 0, 0], normal: [0, 0, 1] };
  const box = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 5 };
  const xaxis = { kind: 'axis', center: [0, 0, 0], axis: [1, 0, 0] };
  const locked = analyzeDOF({
    poses: { base: identityPose(), part: identityPose() },
    mates: [
      { kind: 'coincident', bodyA: 'base', bodyB: 'part', a: plane, b: plane, offset: 0 },
      { kind: 'coaxial', bodyA: 'base', bodyB: 'part', a: box, b: box },
      { kind: 'parallel', bodyA: 'base', bodyB: 'part', a: xaxis, b: xaxis },
    ],
    fixed: 'base',
  });
  assert.equal(locked.dof, 0, 'торец + ось + метка поворота закрепляют тело полностью');
  assert.equal(locked.bodies.find((b) => b.id === 'part').dof, 0);
  assert.deepEqual(locked.mobile, []);
});

test('Минимальный конфликт: согласованная сборка и два противоречивых сопряжения', () => {
  const top = { kind: 'plane', center: [0, 0, 10], normal: [0, 0, 1] };
  const bottom = { kind: 'plane', center: [0, 0, 0], normal: [0, 0, -1] };

  const good = findMinimalConflict({
    poses: { base: identityPose(), moving: identityPose() },
    mates: [{ kind: 'coincident', bodyA: 'base', bodyB: 'moving', a: top, b: top, offset: 0 }],
    fixed: 'base',
  });
  assert.equal(good.conflict, false);
  assert.equal(good.reason, 'consistent');
  assert.deepEqual(good.subset, []);

  const poses = { base: identityPose(), moving: identityPose() };
  const mates = [
    { kind: 'coincident', bodyA: 'base', bodyB: 'moving', a: top, b: top, offset: 0 },
    { kind: 'coincident', bodyA: 'base', bodyB: 'moving', a: bottom, b: bottom, offset: 3 },
  ];
  const solved = solveLevenbergMarquardt({ poses, mates, fixed: 'base' });
  const bad = findMinimalConflict({ poses: solved.poses, mates, fixed: 'base' });
  assert.equal(bad.conflict, true, 'противоречие распознано');
  assert.deepEqual(bad.subset, [0, 1], 'минимальный конфликт — оба сопряжения');
  assert.equal(bad.size, 2);
  assert.equal(bad.reason, 'overconstrained');
  assert.ok(bad.residualNorm > 1e-6);
  assert.ok(bad.gradientNorm < 1e-6, 'в стационарной точке градиент почти ноль');
});

test('Минимальный конфликт: лишнее сопряжение вне конфликтной пары не попадает', () => {
  const top = { kind: 'plane', center: [0, 0, 10], normal: [0, 0, 1] };
  const bottom = { kind: 'plane', center: [0, 0, 0], normal: [0, 0, -1] };
  const cyl = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 10 };
  const poses = { base: identityPose(), moving: identityPose() };
  const mates = [
    { kind: 'coaxial', bodyA: 'base', bodyB: 'moving', a: cyl, b: cyl },
    { kind: 'coincident', bodyA: 'base', bodyB: 'moving', a: top, b: top, offset: 0 },
    { kind: 'coincident', bodyA: 'base', bodyB: 'moving', a: bottom, b: bottom, offset: 3 },
  ];
  const solved = solveLevenbergMarquardt({ poses, mates, fixed: 'base' });
  const bad = findMinimalConflict({ poses: solved.poses, mates, fixed: 'base' });
  assert.equal(bad.conflict, true);
  assert.deepEqual(bad.subset, [1, 2], 'конфликтуют только две плоскости, соосность согласована');
});

test('Разбор сборки: сходимость, DOF и конфликт в одном отчёте', () => {
  const cyl = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 10 };
  const ok = analyzeAssembly({
    poses: { base: identityPose(), shaft: { t: [3, 4, 0], w: [0, 0, 0] } },
    mates: [{ kind: 'coaxial', bodyA: 'base', bodyB: 'shaft', a: cyl, b: cyl }],
    fixed: 'base',
  });
  assert.equal(ok.consistent, true);
  assert.equal(ok.ok, true);
  assert.equal(ok.rank, 4);
  assert.equal(ok.dof, 2);
  assert.equal(ok.underConstrained, true);
  assert.equal(ok.fullyConstrained, false);
  assert.ok(ok.solve.converged, `решение сошлось (${ok.solve.reason})`);
  assert.equal(ok.floating.length, 0);

  const top = { kind: 'plane', center: [0, 0, 10], normal: [0, 0, 1] };
  const bottom = { kind: 'plane', center: [0, 0, 0], normal: [0, 0, -1] };
  const bad = analyzeAssembly({
    poses: { base: identityPose(), moving: identityPose() },
    mates: [
      { kind: 'coincident', bodyA: 'base', bodyB: 'moving', a: top, b: top, offset: 0 },
      { kind: 'coincident', bodyA: 'base', bodyB: 'moving', a: bottom, b: bottom, offset: 3 },
    ],
    fixed: 'base',
  });
  assert.equal(bad.consistent, false);
  assert.equal(bad.ok, false);
  assert.deepEqual(bad.conflictMates, [0, 1]);
});

test('Настоящий путь: компилятор rita-compile хранит разбор сборки (DOF и конфликт)', async () => {
  const { createRita } = await import('../../Rita/js/rita.mjs');
  const { loadSnapshot } = await import('../../Rita/tools/eval.mjs');
  const rita = createRita(loadSnapshot());

  const parsed = rita.parse('cylinder name=sleeve d=20 h=40 at=0,0,0\ncylinder name=shaft d=10 h=60 at=40,0,0\nmate body=shaft with=sleeve type=coaxial');
  assert.deepEqual(parsed.errors, []);
  const compiled = rita.compile(parsed.commands);
  assert.deepEqual(compiled.errors, []);
  const asm = compiled.scene.assembly;
  assert.ok(asm, 'разбор сборки записан в сцену');
  assert.equal(asm.rank, 4);
  assert.equal(asm.dof, 2);
  assert.equal(asm.consistent, true);
  assert.equal(asm.fixed, 'sleeve');
  assert.deepEqual(asm.floating, []);
  assert.equal(asm.bodies.find((b) => b.id === 'shaft').dof, 2, 'вал сохраняет две степени свободы');

  const badText = 'box name=base size=100,100,20 at=0,0,0\nbox name=plate size=60,60,10 at=0,0,30\n'
    + 'mate body=plate with=base type=coincident face=top other=bottom offset=0\n'
    + 'mate body=plate with=base type=coincident face=top other=bottom offset=5';
  const badParsed = rita.parse(badText);
  assert.deepEqual(badParsed.errors, []);
  const badCompiled = rita.compile(badParsed.commands);
  assert.deepEqual(badCompiled.errors, []);
  const badAsm = badCompiled.scene.assembly;
  assert.equal(badAsm.consistent, false, 'две несовместимые посадки распознаны');
  assert.deepEqual(badAsm.conflictMates, [0, 1]);
  assert.equal(badAsm.fixed, 'base');
});

// ── f4-2-4: топология сборки, композиция положений и параметрические createMove ──

test('mateGraph: дерево не замыкает контур, обход от опоры и роли тел', () => {
  const cyl = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 10 };
  const tree = [
    { kind: 'coaxial', bodyA: 'base', bodyB: 'shaft', a: cyl, b: cyl },
    { kind: 'coaxial', bodyA: 'shaft', bodyB: 'gear', a: cyl, b: cyl },
  ];
  const g = mateGraph({ mates: tree, fixed: 'base' });
  assert.deepEqual(g.bodies.sort(), ['base', 'gear', 'shaft']);
  assert.equal(g.closedLoop, false);
  assert.equal(g.edges[0].closesLoop, false);
  assert.equal(g.edges[1].closesLoop, false);
  assert.deepEqual(g.order, ['base', 'shaft', 'gear'], 'обход в ширину от опоры');
  assert.equal(g.components.length, 1);

  const loop = [...tree, { kind: 'gear_ratio', bodyA: 'shaft', bodyB: 'gear', a: cyl, b: cyl, ratio: 1, centerDist: 100 }];
  const gl = mateGraph({ mates: loop, fixed: 'base' });
  assert.equal(gl.closedLoop, true);
  assert.equal(gl.edges[2].closesLoop, true, 'третье ребро замыкает контур base–shaft–gear');
  // Роли из соглашений входов: явные bodyA/bodyB и a.body/b.body.
  const g3 = mateGraph({ mates: [{ bodyA: 'm', bodyB: 'w' }, { a: { body: 'x' }, b: { body: 'y' } }] });
  assert.deepEqual(g3.bodies.sort(), ['m', 'w', 'x', 'y']);
  assert.equal(g3.closedLoop, false);
  assert.equal(mateBody({ with: 'w', moving: 'm' }, 'a'), 'm');
});

test('composePose и relativePose: относительное положение обращает композицию', () => {
  const from = { t: [1, 2, 3], w: [0.2, -0.3, 0.5] };
  const to = { t: [-4, 0.5, 2], w: [0.1, 0.2, -0.1] };
  const rel = relativePose(from, to);
  const back = composePose(rel, from);
  assert.ok(closeV(back.t, to.t, 1e-9), `точка сошлась (${back.t})`);
  assert.ok(closeV(back.w, to.w, 1e-9), `поворот сошёлся (${back.w})`);
  // rodriguesFromMatrix — обратная к rodrigues.
  const w = [0.7, 0.1, -0.4];
  assert.ok(closeV(rodriguesFromMatrix(rodrigues(w)), w, 1e-9));
  assert.ok(closeV(rodriguesFromMatrix(rodrigues([0, 0, 0])), [0, 0, 0], 1e-12));
  // Точка единичного относительного хода — исходная: compose(identity, p) = p.
  assert.ok(closeV(composePose(identityPose(), to).t, to.t, 1e-12));
});

test('generateAssemblyMoves: замкнутый контур зубчатых пар решается совместно, а не по порядку', () => {
  const gFrame = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 10 };
  const aFrame0 = { kind: 'cylinder', center: [100, 0, 0], axis: [0, 0, 1], radius: 10 };
  const bFrame0 = { kind: 'cylinder', center: [0, 100, 0], axis: [0, 0, 1], radius: 10 };
  const mates = [
    { kind: 'gear_ratio', bodyA: 'g', bodyB: 'a', a: gFrame, b: aFrame0, ratio: 1, centerDist: 100 },
    { kind: 'gear_ratio', bodyA: 'a', bodyB: 'b', a: aFrame0, b: bFrame0, ratio: 1, centerDist: 100 },
    { kind: 'gear_ratio', bodyA: 'g', bodyB: 'b', a: gFrame, b: bFrame0, ratio: 1, centerDist: 100 },
  ];
  const gen = generateAssemblyMoves({
    poses: { g: identityPose(), a: identityPose(), b: identityPose() }, mates, fixed: 'g',
    bodies: [{ id: 'a', center: [100, 0, 0] }, { id: 'b', center: [0, 100, 0] }],
  });
  assert.ok(gen.converged, `сошлось (${gen.reason})`);
  assert.ok(gen.maxAbs < 1e-9, `‖Φ‖∞ = ${gen.maxAbs}`);
  assert.equal(gen.variables.length, 2, 'свободны a и b, опора g закреплена');
  assert.equal(gen.moves.length, 2, 'оба свободных тела получили ход');
  assert.equal(gen.graph.closedLoop, true);
  // Параметры движения — ровно операция createMove: t + R·c − c вокруг центра.
  for (const m of gen.moves) {
    const ref = createMoveFromPose(m.pose, m.center);
    assert.ok(closeV(m.translate, ref.translate, 1e-12) && close(m.rotateDeg, ref.rotateDeg, 1e-12) && closeV(m.axis, ref.axis, 1e-12));
  }
  // Ходы распределены: обе оси двинулись (по 100 → равносторонний треугольник со стороной 100).
  const moveA = gen.moves.find((m) => m.bodyId === 'a');
  const moveB = gen.moves.find((m) => m.bodyId === 'b');
  assert.ok(Math.hypot(...moveA.translate) > 1e-3 && Math.hypot(...moveB.translate) > 1e-3, 'двинулись оба тела');
  const aF1 = transformFrame(aFrame0, gen.poses.a);
  const bF1 = transformFrame(bFrame0, gen.poses.b);
  assert.ok(checkMateFrames('gear_ratio', gFrame, aF1, { ratio: 1, centerDist: 100 }).satisfied, 'g–a: 100 мм');
  assert.ok(checkMateFrames('gear_ratio', aF1, bF1, { ratio: 1, centerDist: 100 }).satisfied, 'a–b: 100 мм');
  assert.ok(checkMateFrames('gear_ratio', gFrame, bF1, { ratio: 1, centerDist: 100 }).satisfied, 'g–b: 100 мм');
});

test('generateAssemblyMoves: противоречивый контур не выдаёт себя за решение', () => {
  const gFrame = { kind: 'cylinder', center: [0, 0, 0], axis: [0, 0, 1], radius: 10 };
  const aFrame0 = { kind: 'cylinder', center: [100, 0, 0], axis: [0, 0, 1], radius: 10 };
  const bFrame0 = { kind: 'cylinder', center: [0, 100, 0], axis: [0, 0, 1], radius: 10 };
  const mates = [
    { kind: 'gear_ratio', bodyA: 'g', bodyB: 'a', a: gFrame, b: aFrame0, ratio: 1, centerDist: 100 },
    { kind: 'gear_ratio', bodyA: 'a', bodyB: 'b', a: aFrame0, b: bFrame0, ratio: 1, centerDist: 100 },
    { kind: 'gear_ratio', bodyA: 'g', bodyB: 'b', a: gFrame, b: bFrame0, ratio: 1, centerDist: 400 },
  ];
  const gen = generateAssemblyMoves({ fixed: 'g', mates });
  assert.equal(gen.converged, false, 'невязка не исчезает (400 против 200 максимум)');
  assert.ok(gen.maxAbs > 1e-3, `остаток невязки ${gen.maxAbs}`);
});

test('Настоящий путь: замкнутый контур RCL даёт топологию сборки и параметрические ходы', async () => {
  const { createRita } = await import('../../Rita/js/rita.mjs');
  const { loadSnapshot } = await import('../../Rita/tools/eval.mjs');
  const rita = createRita(loadSnapshot());
  const text = 'cylinder name=base d=100 h=20 at=0,0,0\n'
    + 'cylinder name=shaft1 d=20 h=60 at=40,0,20\n'
    + 'cylinder name=shaft2 d=20 h=60 at=-40,0,20\n'
    + 'mate body=shaft1 with=base type=coaxial\n'
    + 'mate body=shaft2 with=base type=coaxial\n'
    + 'mate body=shaft1 with=shaft2 type=coaxial';
  const parsed = rita.parse(text);
  assert.deepEqual(parsed.errors, []);
  const compiled = rita.compile(parsed.commands);
  assert.deepEqual(compiled.errors, []);
  const topo = compiled.scene.assemblyTopology;
  assert.ok(topo, 'топология сборки записана');
  assert.equal(topo.closedLoop, true, 'три соосности замыкают контур base–shaft1–shaft2');
  assert.deepEqual(topo.bodies.sort(), ['base', 'shaft1', 'shaft2']);
  assert.ok(Array.isArray(compiled.scene.assemblyMoves), 'список параметрических ходов записан');
  assert.equal(compiled.scene.assemblyError, undefined, 'контур согласован, ошибки нет');
  assert.equal(compiled.scene.assembly.consistent, true);
  assert.equal(compiled.scene.assembly.rank, 8, 'три соосности дают 8 независимых ограничений');
  assert.equal(compiled.scene.assembly.dof, 4, 'два вала на общей оси сохраняют по смещению и повороту по z');
});
