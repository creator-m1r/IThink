import test from 'node:test';
import assert from 'node:assert/strict';
import { createComputeBroker, registerTool, submitJob, leaseJob, heartbeat, expireLeases, completeJob, verifyJob, acceptJob, cancelJob, validateInput, jobStatuses } from '../../Rita/js/rita-compute.mjs';

const t0 = Date.now();
const brokerOf = () => createComputeBroker({ now: () => t0 + 1000 });

test('вход проверяется по схеме: обязательность, строгое число, пределы, размер массива', () => {
  assert.deepEqual(validateInput({ a: { required: true, type: 'number', min: 0 } }, {}), ['a: обязательно']);
  assert.deepEqual(validateInput({ a: { type: 'number', min: 0 } }, { a: -1 }), ['a: меньше 0']);
  assert.deepEqual(validateInput({ a: { type: 'number', max: 10 } }, { a: 100 }), ['a: больше 10']);
  assert.deepEqual(validateInput({ a: { type: 'array', maxLength: 2 } }, { a: [1, 2, 3] }), ['a: массив слишком велик или не массив']);
  assert.deepEqual(validateInput({ a: { type: 'number', min: 0 } }, { a: 5 }), []);
  // строгие числа: null и строка не приводятся к числу
  assert.deepEqual(validateInput({ a: { type: 'number' } }, { a: null }), ['a: должно быть числом']);
  assert.deepEqual(validateInput({ a: { type: 'number' } }, { a: '5' }), ['a: должно быть числом']);
  assert.deepEqual(validateInput({ a: { type: 'number' } }, { a: true }), ['a: должно быть числом']);
});

test('задание с неизвестным инструментом или неверным входом блокируется', () => {
  const b = brokerOf();
  registerTool(b, { id: 'beam-check', version: '1.0.0', inputSchema: { spanMm: { required: true, type: 'number', min: 1 } } });
  assert.equal(submitJob(b, { tool: { id: 'beam-check', version: '9.9' }, input: {} }).status, 'blocked');
  assert.equal(submitJob(b, { tool: { id: 'beam-check', version: '1.0.0' }, input: {} }).status, 'blocked');
  assert.equal(submitJob(b, { tool: { id: 'beam-check', version: '1.0.0' }, input: { spanMm: 1200, loadN: 3000 } }).status, 'queued');
});

test('аренда, heartbeat и fencing: старый lease не перезаписывает новый', () => {
  const b = brokerOf();
  registerTool(b, { id: 't', version: '1' });
  submitJob(b, { tool: { id: 't', version: '1' }, input: {} });
  const leased = leaseJob(b, { executor: 'worker-1' });
  assert.equal(leased.job.status, 'leased');
  assert.equal(heartbeat(b, { jobId: leased.job.id, leaseId: leased.lease.id, leaseEpoch: leased.lease.epoch }).ok, true);
  assert.equal(heartbeat(b, { jobId: leased.job.id, leaseId: leased.lease.id, leaseEpoch: 99 }).ok, false, 'чужой leaseEpoch не проходит');
});

test('истёкшая аренда возвращает задание в очередь с новым attempt', () => {
  let now = 0;
  const b = createComputeBroker({ now: () => now });
  registerTool(b, { id: 't', version: '1' });
  submitJob(b, { tool: { id: 't', version: '1' }, input: {} });
  const leased = leaseJob(b, { executor: 'w', leaseMs: 1000 });
  now = 2000;
  const expired = expireLeases(b);
  assert.equal(expired.length, 1);
  const job = b.jobs.get(leased.job.id);
  assert.equal(job.status, 'retryable');
  assert.equal(job.attempt, 2);
});

test('приём результата идемпотентен; старый результат не принимается как новый', () => {
  const b = brokerOf();
  registerTool(b, { id: 't', version: '1' });
  submitJob(b, { tool: { id: 't', version: '1' }, input: {} });
  const leased = leaseJob(b, { executor: 'w' });
  const first = completeJob(b, { jobId: leased.job.id, leaseId: leased.lease.id, leaseEpoch: leased.lease.epoch, output: { ok: true }, version: '1' });
  assert.equal(first.status, 'computed');
  const again = completeJob(b, { jobId: leased.job.id, leaseId: leased.lease.id, leaseEpoch: leased.lease.epoch, output: { ok: true }, version: '1' });
  assert.equal(again.status, 'computed', 'повтор с тем же digest не дублирует');
  assert.equal(acceptJob(b, { jobId: leased.job.id, verdict: 'accepted' }).status, 'rejected', 'computed нельзя принять без verifier');
  assert.equal(verifyJob(b, { jobId: leased.job.id, attempt: 1, outputDigest: first.job.result.outputDigest, method: 'test' }).status, 'passed');
  assert.equal(acceptJob(b, { jobId: leased.job.id, verdict: 'accepted' }).status, 'accepted');
  // старый attempt не принимается как новый
  assert.equal(acceptJob(b, { jobId: leased.job.id, verdict: 'accepted', expectedAttempt: 99 }).status, 'rejected');
});

test('отмена до расчёта и статусы наблюдателя', () => {
  const b = brokerOf();
  registerTool(b, { id: 't', version: '1' });
  const { job } = submitJob(b, { tool: { id: 't', version: '1' }, input: {} });
  assert.equal(cancelJob(b, { jobId: job.id }).status, 'cancelled');
  assert.equal(jobStatuses(b)[0].status, 'cancelled');
});

// ── N2: A-03 срок, размер, capabilities, epoch; A-04 verifier ──

test('A-03: истёкшая аренда отклоняет завершение даже без уборщика', () => {
  let now = 0;
  const b = createComputeBroker({ now: () => now });
  registerTool(b, { id: 't', version: '1' });
  submitJob(b, { tool: { id: 't', version: '1' }, input: {} });
  const leased = leaseJob(b, { executor: 'w', leaseMs: 1000 });
  now = 2000; // уборщик не вызывался
  const r = completeJob(b, { jobId: leased.job.id, leaseId: leased.lease.id, leaseEpoch: leased.lease.epoch, output: { ok: true } });
  assert.equal(r.status, 'rejected');
  assert.match(r.reason, /истекл/);
});

test('A-03: выход сверх лимита байтов отклоняется', () => {
  const b = brokerOf();
  registerTool(b, { id: 't', version: '1', outputMaxBytes: 2 });
  submitJob(b, { tool: { id: 't', version: '1' }, input: {} });
  const leased = leaseJob(b, { executor: 'w' });
  const r = completeJob(b, { jobId: leased.job.id, leaseId: leased.lease.id, leaseEpoch: leased.lease.epoch, output: { s: 'x'.repeat(100) }, version: '1' });
  assert.equal(r.status, 'rejected');
  assert.match(r.reason, /байт/);
});

test('A-03: выход проверяется по схеме', () => {
  const b = brokerOf();
  registerTool(b, { id: 't', version: '1', outputSchema: { out: { required: true, type: 'number', min: 0 } } });
  submitJob(b, { tool: { id: 't', version: '1' }, input: {} });
  const leased = leaseJob(b, { executor: 'w' });
  assert.equal(completeJob(b, { jobId: leased.job.id, leaseId: leased.lease.id, leaseEpoch: leased.lease.epoch, output: { out: 'bad' }, version: '1' }).status, 'rejected');
});

test('A-04: неизвестный тип схемы и отсутствующая версия результата блокируются', () => {
  const b = brokerOf();
  assert.throws(() => registerTool(b, { id: 'bad', version: '1', outputSchema: { out: { type: 'future-type' } } }), /Неподдерживаемый тип схемы/);
  registerTool(b, { id: 't', version: '1' });
  submitJob(b, { tool: { id: 't', version: '1' }, input: {} });
  const leased = leaseJob(b, { executor: 'w' });
  const r = completeJob(b, { jobId: leased.job.id, leaseId: leased.lease.id, leaseEpoch: leased.lease.epoch, output: { ok: true } });
  assert.equal(r.status, 'rejected');
  assert.match(r.reason, /версия/);
});

test('A-03: исполнитель без нужных capabilities не получает задание', () => {
  const b = brokerOf();
  registerTool(b, { id: 'gpu-tool', version: '1', capabilities: ['gpu'] });
  const submitted = submitJob(b, { tool: { id: 'gpu-tool', version: '1' }, input: {}, requiredCapabilities: [] });
  assert.deepEqual(submitted.job.requiredCapabilities, ['gpu'], 'задача не может снять capability инструмента');
  assert.equal(leaseJob(b, { executor: 'cpu', capabilities: ['cpu'] }), null);
  const leased = leaseJob(b, { executor: 'gpu', capabilities: ['cpu', 'gpu'] });
  assert.ok(leased && leased.job.status === 'leased');
});

test('A-03: epoch аренды растёт; старый epoch не завершает новую аренду', () => {
  let now = 0;
  const b = createComputeBroker({ now: () => now });
  registerTool(b, { id: 't', version: '1' });
  submitJob(b, { tool: { id: 't', version: '1' }, input: {} });
  const first = leaseJob(b, { executor: 'w', leaseMs: 1000 });
  now = 2000; expireLeases(b);
  const second = leaseJob(b, { executor: 'w2', leaseMs: 1000 });
  assert.ok(second.lease.epoch > first.lease.epoch, 'epoch монотонно растёт');
  const stale = completeJob(b, { jobId: second.job.id, leaseId: first.lease.id, leaseEpoch: first.lease.epoch, output: { ok: true } });
  assert.equal(stale.status, 'rejected', 'старый epoch не проходит');
});
