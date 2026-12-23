import test from 'node:test';
import assert from 'node:assert/strict';
import {
  SCAN_LAYOUT_BASELINE,
  evaluateScanLayout,
  evolveScanLayouts,
} from '../../src/scan/benchmark.js';

test('эволюционный стенд улучшает ручной шаблон не менее чем на 15 процентов', () => {
  const report = evolveScanLayouts({ seed: 29, population: 30, generations: 26 });
  assert.equal(report.baseline.candidate.cameraCount, SCAN_LAYOUT_BASELINE.cameraCount);
  assert.equal(report.winner.feasible, true, JSON.stringify(report.winner));
  assert.ok(report.improvement >= 0.15, `improvement=${report.improvement}`);
  assert.ok(report.winner.coverage > report.baseline.coverage);
  assert.equal(report.passed, true);
  assert.equal(report.evaluations, 30 * 27);
});

test('оценка layout воспроизводима и отбраковывает недостаточную жёсткость', () => {
  const a = evaluateScanLayout({ arcStiffness: 0.9, cameraCount: 6 });
  const b = evaluateScanLayout({ arcStiffness: 0.9, cameraCount: 6 });
  assert.deepEqual(a, b);
  const failed = evaluateScanLayout({ arcStiffness: 0.45, cameraCount: 8 });
  assert.equal(failed.feasible, false);
  assert.equal(failed.constraints.vibration, false);
});
