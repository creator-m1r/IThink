import test from 'node:test';
import assert from 'node:assert/strict';
import { evaluateBenchmark } from '../../Rita/tools/benchmark.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';
import { normalize } from '../../Rita/js/rita-text.mjs';

test('независимые задачи: понимание, параметры, модули, вопрос и сборка ядром', () => {
  const report = evaluateBenchmark();
  assert.equal(report.failed, 0, report.results.filter((x) => !x.ok).map((x) => `${x.id}: ${x.failures.join('; ')}`).join('\n'));
  assert.equal(report.passed, report.total);
});

test('контрольные запросы не входят в обучающие примеры базы', () => {
  const trained = new Set(loadSnapshot().tables.example.map((x) => normalize(x.text).replace(/\s+/g, ' ').trim()));
  for (const x of evaluateBenchmark().results) assert.ok(!trained.has(normalize(x.text).replace(/\s+/g, ' ').trim()), x.id);
});
