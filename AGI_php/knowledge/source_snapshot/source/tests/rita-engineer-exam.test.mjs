import test from 'node:test';
import assert from 'node:assert/strict';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import {
  checkEquilibrium,
  checkMassConservation,
  checkMonotonicity,
  checkUnitInvariance,
  runMetamorphicSuite,
  runScanEvolutionGate,
} from '../../tools/engineer-invariants.mjs';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');

const TETRA = [0, 0, 0, 10, 0, 0, 0, 10, 0, 0, 0, 0, 10, 0, 0, 0, 0, 10, 0, 0, 0, 0, 10, 0, 0, 0, 10, 10, 0, 0, 0, 10, 0, 0, 0, 10];

const holdoutSet = (echelons) => ({ schema: 'rita-holdout/1', echelons });

const runHoldout = (set, extra = []) => {
  const dir = mkdtempSync(path.join(tmpdir(), 'hc-test-'));
  const file = path.join(dir, 'set.json');
  writeFileSync(file, JSON.stringify(set));
  try {
    return spawnSync('php', [path.join('Rita', 'tools', 'holdout-check.php'), `--set=${file}`, ...extra], {
      cwd: root, encoding: 'utf8', timeout: 120000,
    });
  } finally {
    rmSync(dir, { recursive: true, force: true });
  }
};

test('holdout-check: эшелоны B и D проходят на настоящих решателе и движке разбора', () => {
  const run = runHoldout(holdoutSet({
    B: { threshold: 0.005, items: [
      { id: 'sol-bearing', kind: 'bearing', input: { C: 30000, P: 3000, n: 1500, kind: 'ball' }, expect: { l10: 1000, l10h: 11111.11111111111 } },
      { id: 'sol-frame', kind: 'frame', input: { nodes: [[0, 0], [500, 0], [1000, 0]], elements: [{ i: 0, j: 1, E: 200000, A: 1000, I: 1000000 }, { i: 1, j: 2, E: 200000, A: 1000, I: 1000000 }], supports: [{ node: 0, fix: ['ux', 'uy'] }, { node: 2, fix: ['uy'] }], loads: [{ node: 1, fy: -1000 }] }, expect: { max_deflection: 0.10416666666666666 } },
    ] },
    D: { threshold: 0.9, max_false: 0.05, items: [
      { id: 'rl-clash', kind: 'redline', input: { tris: TETRA }, options: { assembly: { bodies: [{ id: 'a' }, { id: 'b' }], interference: [{ a: 'a', b: 'b', volumeMm3: 500 }] } }, expect: { codes: ['assembly.interference'] } },
      { id: 'rl-clean', kind: 'redline', input: { tris: TETRA }, expect: { codes: [] } },
    ] },
  }), ['--json']);
  assert.equal(run.status, 0, run.stderr);
  const report = JSON.parse(run.stdout);
  assert.equal(report.accepted, true, run.stdout);
  assert.equal(report.echelons.B.metric, 1);
  assert.equal(report.echelons.B.ok, true);
  assert.equal(report.echelons.D.metric, 1);
  assert.equal(report.echelons.D.false_alarm, 0);
});

test('holdout-check: неверное число в эшелоне B отвергается допуском', () => {
  const run = runHoldout(holdoutSet({
    B: { threshold: 0.005, items: [
      { id: 'bad', kind: 'bearing', input: { C: 30000, P: 3000, n: 1500 }, expect: { l10: 2000 } },
    ] },
  }), ['--json']);
  assert.equal(run.status, 1, run.stdout);
  const report = JSON.parse(run.stdout);
  assert.equal(report.accepted, false);
  assert.ok(report.errors.includes('B.tolerance'), JSON.stringify(report.errors));
});

test('holdout-check: заложенный дефект в эшелоне D находится, ложная тревога ловится', () => {
  const run = runHoldout(holdoutSet({
    D: { threshold: 1.0, max_false: 0.0, items: [
      { id: 'rl-clearance', kind: 'redline', input: { tris: TETRA }, options: { assembly: { bodies: [{ id: 'a' }, { id: 'b' }], clearances: [{ a: 'a', b: 'b', minimumMm: 2, requiredMm: 5 }] } }, expect: { codes: ['assembly.clearance_below_limit'] } },
      { id: 'rl-dirty-clean', kind: 'redline', input: { tris: TETRA }, options: { assembly: { bodies: [{ id: 'a' }, { id: 'b' }], interference: [{ a: 'a', b: 'b', volumeMm3: 100 }] } }, expect: { codes: [] } },
    ] },
  }), ['--json']);
  assert.equal(run.status, 1, run.stdout);
  const report = JSON.parse(run.stdout);
  assert.equal(report.echelons.D.metric, 1);
  assert.equal(report.echelons.D.ok, false);
  assert.ok(report.errors.includes('D.false_alarm'), JSON.stringify(report.errors));
});

test('holdout-check: тексты заданий не попадают в вывод', () => {
  const sentinel = 'SENTINEL_QUESTION_TEXT_XYZ';
  const run = runHoldout(holdoutSet({
    B: { threshold: 0.005, items: [
      { id: 'leak', kind: 'bearing', input: { C: 30000, P: 3000, n: 1500 }, note: sentinel, expect: { l10: 1000 } },
    ] },
  }), ['--json']);
  assert.equal(run.status, 0, run.stderr);
  assert.equal(run.stdout.includes(sentinel), false, 'question text leaked into the report');
});

test('holdout-check: без набора выходит с кодом 2', () => {
  const run = spawnSync('php', [path.join('Rita', 'tools', 'holdout-check.php')], {
    cwd: root, encoding: 'utf8', env: { ...process.env, RITA_HOLDOUT: '' }, timeout: 30000,
  });
  assert.equal(run.status, 2);
  assert.match(run.stderr, /no set/);
});

const closeTo = (actual, expected, tolerance, label) => {
  assert.ok(Math.abs(actual - expected) <= tolerance, `${label}: ${actual} != ${expected}`);
};

test('метаморфный экзамен проходит на реальных решателях', () => {
  const report = runMetamorphicSuite();
  assert.equal(report.ok, true, JSON.stringify(report.checks, null, 2));
  assert.equal(report.failed, 0);
  assert.equal(report.passed, 8);
});

test('монотонность не пропускает решатель, уменьшающий метрику при росте нагрузки', () => {
  const check = checkMonotonicity({
    solve: (input) => ({ value: 100 / input.load }),
    input: { load: 10 },
    increase: (input) => ({ load: input.load * 1.5 }),
    extract: (answer) => answer.value,
    label: 'deliberate regression',
  });
  assert.equal(check.ok, false);
  assert.equal(check.before, 10);
  assert.equal(check.after, 100 / 15);
});

test('проверка единиц требует точного результата, а не только успешного статуса', () => {
  const check = checkUnitInvariance({
    solve: (input) => ({ result: input.force * input.length }),
    input: { force: 1000, length: 2 },
    convert: (input) => ({ force: input.force / 1000, length: input.length }),
    normalize: (answer) => answer,
  });
  assert.equal(check.ok, false);
  assert.equal(check.mismatches[0].expected, 2000);
  assert.equal(check.mismatches[0].actual, 2);
});

test('масса и равновесие имеют численный остаток и допуск', () => {
  const mass = checkMassConservation({
    bodies: [{ volumeMm3: 1e6, densityKgM3: 7850 }, { volumeMm3: 2e6, densityKgM3: 2700 }],
    reportedMass: 13.25,
  });
  assert.equal(mass.ok, true);
  assert.equal(mass.expected, 13.25);

  const equilibrium = checkEquilibrium({
    externalForces: [[10, -20, 0]],
    reactions: [[-10, 20, 0]],
    externalMoments: [[0, 0, 3]],
    reactionMoments: [[0, 0, -3]],
  });
  assert.equal(equilibrium.ok, true);
  assert.equal(equilibrium.forceNorm, 0);
  assert.equal(equilibrium.momentNorm, 0);
});

test('эволюционные ворота съёмочной установки превосходят ручной шаблон', () => {
  const gate = runScanEvolutionGate();
  assert.equal(gate.ok, true, JSON.stringify(gate.checks, null, 2));
  assert.equal(gate.passed, 4);
  assert.equal(gate.failed, 0);
  assert.equal(gate.checks.find((check) => check.kind === 'scan-improvement').ok, true);
  closeTo(gate.baselineCoverage, 0.2963888888888889, 1e-12, 'baselineCoverage');
  closeTo(gate.winnerCoverage, 0.9328703703703703, 1e-12, 'winnerCoverage');
  closeTo(gate.improvement, 2.1474539206497965, 1e-12, 'improvement');
  assert.ok(gate.improvement >= 0.15);
  assert.equal(gate.feasible, true);
  assert.equal(gate.winner.cameraCount, 5);
  assert.equal(gate.winner.fovDeg, 75);
  assert.equal(gate.winner.driveCount, 1);
  assert.ok(gate.vibrationMm <= 0.05);
  assert.ok(gate.cycleTimeSec <= 25);
  assert.equal(gate.evaluations, 810);

  const again = runScanEvolutionGate();
  assert.deepEqual(again.winner, gate.winner);
  closeTo(again.improvement, gate.improvement, 0, 'reproducible improvement');
});

test('эволюционные ворота отвергают недостижимый порог улучшения', () => {
  const gate = runScanEvolutionGate({ minImprovement: 5 });
  assert.equal(gate.ok, false);
  const improvement = gate.checks.find((check) => check.kind === 'scan-improvement');
  assert.equal(improvement.ok, false);
  assert.equal(improvement.minImprovement, 5);
  assert.ok(improvement.improvement < 5);
});

test('эволюционные ворота отвергают невыполнимую жёсткость дуги', () => {
  const gate = runScanEvolutionGate({ maxVibrationMm: 0.001 });
  assert.equal(gate.ok, false);
  const feasibility = gate.checks.find((check) => check.kind === 'scan-feasibility');
  assert.equal(feasibility.ok, false);
  assert.equal(feasibility.constraints.vibration, false);
  assert.ok(feasibility.vibrationMm > 0.001);
});

test('настоящий вход: node tools/engineer-invariants.mjs --scan', () => {
  const run = spawnSync(process.execPath, [path.join('tools', 'engineer-invariants.mjs'), '--scan', '--json'], {
    cwd: root,
    encoding: 'utf8',
    timeout: 120000,
  });
  assert.equal(run.status, 0, run.stderr);
  const gate = JSON.parse(run.stdout);
  assert.equal(gate.ok, true);
  closeTo(gate.improvement, 2.1474539206497965, 1e-12, 'cli improvement');
  assert.equal(gate.checks.length, 4);
});
