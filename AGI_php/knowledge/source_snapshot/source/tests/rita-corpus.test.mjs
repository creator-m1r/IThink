import test from 'node:test';
import assert from 'node:assert/strict';
import { selectBuilt, summarizeCorpus } from '../../Rita/tools/corpus.mjs';

test('корпус: отбирает построенные без снятых, дедуп по запросу', () => {
  const entries = [
    { request: 'Плита 100', ok: true, solids: 1, mode: 'rita', steps: [{ status: 'built', rcl: 'box name=a size=1,1,1' }] },
    { request: 'Плита 100', ok: true, solids: 1, mode: 'rita', steps: [{ status: 'built', rcl: 'box name=a size=1,1,1' }] },
    { request: 'Рама 200', ok: true, solids: 2, mode: 'reasoner', steps: [{ status: 'built', rcl: 'box' }, { status: 'dropped', rcl: 'x', reason: 'плохо' }] },
    { request: 'Нет', ok: false, error: 'ядро', steps: [] },
  ];
  const corpus = selectBuilt(entries);
  assert.equal(corpus.length, 1);
  assert.equal(corpus[0].request, 'Плита 100');
  assert.match(corpus[0].rcl, /box name=a/);
  // maxDropped=1 включает и «Раму 200»
  assert.equal(selectBuilt(entries, { maxDropped: 1 }).length, 2);
});

test('сводка корпуса: незнакомые, причины снятия, счётчики', () => {
  const entries = [
    { request: 'a', ok: true, solids: 1, misses: [{ unknown: ['краях', 'краях', 'x'] }], steps: [{ status: 'dropped', reason: 'шаг 3 плохо' }] },
    { request: 'b', ok: false, error: 'ядро отказало' },
  ];
  const s = summarizeCorpus(entries);
  assert.equal(s.requests, 2);
  assert.equal(s.built, 1);
  assert.equal(s.failed, 1);
  assert.equal(s.unknownTop[0][0], 'краях');
  assert.equal(s.unknownTop[0][1], 2);
  assert.ok(s.dropReasons.length >= 1);
});

test('verifyItem: построенный RCL пересобирается ядром, битый — нет', async () => {
  const { createRita } = await import('../../Rita/js/rita.mjs');
  const { loadSnapshot } = await import('../../Rita/tools/eval.mjs');
  const { kernelOperations } = await import('../../assets/js/cad/cad-doc.mjs');
  const { aiDocument } = await import('../../assets/js/cad/cad-ai-document.mjs');
  const { dryRunPlan } = await import('../../src/brep/ai/llm.js');
  const { verifyItem } = await import('../../Rita/tools/corpus.mjs');
  const rita = createRita(loadSnapshot());
  const prepare = (ops) => { const k = kernelOperations(aiDocument(ops)); if (!k.ok) throw new Error(k.error); return k.resolved; };
  const env = { rita, prepare, dryRun: dryRunPlan };
  const ok = verifyItem({ request: 'куб', rcl: 'box name=куб size=10,10,10' }, env);
  assert.equal(ok.verified, true);
  assert.ok(ok.bodies >= 1);
  const bad = verifyItem({ request: 'битый', rcl: 'box name=битый' }, env);
  assert.equal(bad.verified, false);
});
