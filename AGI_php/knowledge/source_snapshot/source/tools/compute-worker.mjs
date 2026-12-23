/**
 * Рита — собственный вычислительный исполнитель на worker_threads (R1 физически, Node/desktop).
 *
 * `runInWorker` запускает поставленный приложением модуль в отдельном потоке с таймаутом и завершением;
 * `executeJob` связывает диспетчер вычислений (lease → выполнение → complete → accept) с исполнителем.
 * Произвольный код модели сюда не попадает: только зафиксированный модуль инструмента (toolId + version).
 */
import { Worker } from 'node:worker_threads';
import { leaseJob, completeJob, verifyJob, acceptJob } from '../../Rita/js/rita-compute.mjs';

/** Запускает worker-скрипт с данными; таймаут завершает поток и отклоняет промис. */
export function runInWorker(workerPath, workerData, { timeoutMs = 30_000 } = {}) {
  return new Promise((resolve, reject) => {
    const worker = new Worker(workerPath, { workerData });
    let settled = false;
    const timer = setTimeout(() => { if (!settled) { settled = true; worker.terminate(); reject(new Error('Таймаут вычисления.')); } }, timeoutMs);
    worker.once('message', (msg) => { if (settled) return; settled = true; clearTimeout(timer); worker.terminate(); resolve(msg); });
    worker.once('error', (err) => { if (settled) return; settled = true; clearTimeout(timer); worker.terminate(); reject(err); });
    worker.once('exit', (code) => { if (!settled && code !== 0) { settled = true; clearTimeout(timer); reject(new Error(`Исполнитель завершился с кодом ${code}.`)); } });
  });
}

/**
 * Проводит одно задание через диспетчер: аренда → run(input, tool) → complete → независимая проверка → accept.
 * run — внедряемый инструмент; verify(output, input, tool) → true — обязательная проверка результата.
 * Отсутствие поля error НЕ означает успех: без verify (или при verify !== true) результат не принимается.
 */
export async function executeJob(broker, { executor = 'worker', run, verify = null, capabilities = null, leaseMs = 60_000 } = {}) {
  if (typeof run !== 'function') throw new Error('Нужен run(input, tool) для исполнения задания.');
  const leased = leaseJob(broker, { executor, capabilities, leaseMs });
  if (!leased) return null;
  const { job, lease } = leased;
  const done = (status, reason) => ({ status, reason, job: broker.jobs.get(job.id) });
  let output;
  try { output = await run(job.input, job.tool); }
  catch (err) { output = { error: String(err?.message ?? err) }; }
  if (output && typeof output === 'object' && output.error) {
    completeJob(broker, { jobId: job.id, leaseId: lease.id, leaseEpoch: lease.epoch, output, version: job.tool.version });
    acceptJob(broker, { jobId: job.id, verdict: 'rejected', reason: String(output.error) });
    return done('failed', String(output.error));
  }
  const completed = completeJob(broker, { jobId: job.id, leaseId: lease.id, leaseEpoch: lease.epoch, output, version: job.tool.version });
  if (completed.status !== 'computed') return done(completed.status, completed.reason);
  let verdict;
  try { verdict = typeof verify === 'function' ? await verify(completed.job.result.output, job.input, job.tool) : false; }
  catch (err) {
    acceptJob(broker, { jobId: job.id, verdict: 'rejected', reason: String(err?.message ?? err) });
    return done('unverified', `ошибка проверки: ${String(err?.message ?? err)}`);
  }
  if (verdict !== true) { acceptJob(broker, { jobId: job.id, verdict: 'rejected', reason: 'результат не прошёл независимую проверку' }); return done('unverified', 'результат не прошёл независимую проверку'); }
  const checked = verifyJob(broker, { jobId: job.id, attempt: job.attempt, outputDigest: completed.job.result.outputDigest, method: 'worker-verifier' });
  if (checked.status !== 'passed') return done('unverified', checked.reason);
  const accepted = acceptJob(broker, { jobId: job.id, verdict: 'accepted' });
  return { status: accepted.status, job: accepted.job };
}
