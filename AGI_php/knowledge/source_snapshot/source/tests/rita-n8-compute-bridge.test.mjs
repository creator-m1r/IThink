// N2+N3/N8: «ночь» идёт через диспетчер вычислений — lease → run → complete → verify → accept.
import test from 'node:test';
import assert from 'node:assert/strict';
import { createComputeBroker, registerTool, submitJob, researchExecutor } from '../../Rita/js/rita-compute.mjs';
import { createResearch, addHypothesis } from '../../Rita/js/rita-experiment.mjs';
import { runResearch } from '../../Rita/js/rita-coordinator.mjs';

test('N8: ночь через compute broker — задание принято, гипотеза подтверждена доказательством', async () => {
  const broker = createComputeBroker();
  registerTool(broker, { id: 'beam', version: '1' });
  const research = createResearch({ goal: 'рама' });
  addHypothesis(research, { text: 'толстая проходит', priority: 1, expectedEffect: { metric: 'deflectionMm', direction: 'min' } });
  const execute = researchExecutor(broker, {
    tool: { id: 'beam', version: '1' },
    run: () => ({ matched: true, deflectionMm: 0.8 }),
    verify: (o) => typeof o.deflectionMm === 'number',
  });
  const out = await runResearch({ research, budget: { maxExperiments: 5 } }, { execute });
  assert.equal(out.status, 'completed');
  assert.equal(research.hypotheses[0].status, 'supported-within-scope');
  const job = [...broker.jobs.values()][0];
  assert.equal(job.status, 'accepted', 'результат принят после независимой проверки');
});

test('N8: verifier отклонил — задание rejected и гипотеза не подтверждена', async () => {
  const broker = createComputeBroker();
  registerTool(broker, { id: 'beam', version: '1' });
  const research = createResearch({ goal: 'рама' });
  addHypothesis(research, { text: 'сомнительное', priority: 1, expectedEffect: { metric: 'deflectionMm' } });
  const execute = researchExecutor(broker, { tool: { id: 'beam', version: '1' }, run: () => ({ matched: true, deflectionMm: 5 }), verify: () => false });
  const out = await runResearch({ research, budget: { maxExperiments: 5 } }, { execute });
  assert.equal([...broker.jobs.values()][0].status, 'rejected');
  assert.notEqual(research.hypotheses[0].status, 'supported-within-scope', 'непроверенное не подтверждается');
  assert.ok(['inconclusive', 'failed'].includes(out.status === 'failed' ? 'failed' : research.hypotheses[0].status));
});

test('N8: потеря исполнителя в середине ночи — failed, задание не accepted', async () => {
  const broker = createComputeBroker();
  registerTool(broker, { id: 'beam', version: '1' });
  const research = createResearch({ goal: 'рама' });
  addHypothesis(research, { text: 'обрыв', priority: 1, expectedEffect: { metric: 'deflectionMm' } });
  const execute = researchExecutor(broker, { tool: { id: 'beam', version: '1' }, run: async () => { throw new Error('worker потерян'); }, verify: () => true });
  const out = await runResearch({ research, budget: { maxExperiments: 5 } }, { execute });
  assert.equal(out.status, 'failed');
  assert.match(out.error, /worker потерян/);
  assert.notEqual([...broker.jobs.values()][0].status, 'accepted');
});

test('исследование исполняет своё задание, не забирая чужое из очереди', async () => {
  const broker = createComputeBroker();
  registerTool(broker, { id: 'beam', version: '1', capabilities: ['cpu'] });
  const other = submitJob(broker, { taskId: 'other', tool: { id: 'beam', version: '1' }, input: { hypothesisId: 'other' } });
  const execute = researchExecutor(broker, { tool: { id: 'beam', version: '1' }, capabilities: ['cpu'], run: (input) => ({ matched: true, hypothesisId: input.hypothesisId }), verify: async () => true });
  const result = await execute({ hypothesisId: 'ours' }, {}, { id: 'research' });
  assert.equal(result.evidence.hypothesisId, 'ours');
  assert.equal(other.job.status, 'queued');
  assert.equal(broker.jobs.get(result.jobId).status, 'accepted');
});

test('истечение аренды во время проверки не подтверждает гипотезу', async () => {
  let now = 0;
  const broker = createComputeBroker({ now: () => now });
  registerTool(broker, { id: 'beam', version: '1' });
  const execute = researchExecutor(broker, { tool: { id: 'beam', version: '1' }, run: () => ({ matched: true }), verify: async () => { now = 60001; return true; } });
  const result = await execute({ hypothesisId: 'h' }, {}, { id: 'research' });
  assert.equal(result.matched, null);
  assert.match(result.error, /истекл/);
  assert.notEqual([...broker.jobs.values()][0].status, 'accepted');
});

test('ошибка проверяющего не превращается в подтверждение', async () => {
  const broker = createComputeBroker();
  registerTool(broker, { id: 'beam', version: '1' });
  const execute = researchExecutor(broker, { tool: { id: 'beam', version: '1' }, run: () => ({ matched: true }), verify: async () => { throw new Error('ошибка verifier'); } });
  const result = await execute({ hypothesisId: 'h' }, {}, { id: 'research' });
  assert.equal(result.matched, null);
  assert.match(result.error, /ошибка verifier/);
  assert.equal([...broker.jobs.values()][0].status, 'rejected');
});
