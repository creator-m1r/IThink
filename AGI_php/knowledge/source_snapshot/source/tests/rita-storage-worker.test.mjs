import test from 'node:test';
import assert from 'node:assert/strict';
import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { createContextStore } from '../../Rita/tools/context-store.mjs';
import { runInWorker, executeJob } from '../../Rita/tools/compute-worker.mjs';
import { createComputeBroker, registerTool, submitJob } from '../../Rita/js/rita-compute.mjs';
import { createContext, writeEntity, linkEntities, resolveRef } from '../../Rita/js/rita-context.mjs';

test('SQLite-хранилище контекстов переживает перезапуск (R2 физически)', () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-context-'));
  const file = path.join(dir, 'contexts.sqlite');
  const store = createContextStore(file);
  const catalog = store.load();
  createContext(catalog, { id: 'project-a', owner: 'alice' });
  writeEntity(catalog, 'project-a', { id: 'frame', payload: { load: 100 } });
  writeEntity(catalog, 'project-a', { id: 'frame', payload: { load: 200 } });
  linkEntities(catalog, { sourceRef: { contextId: 'project-a', entityId: 'frame' }, targetRef: { contextId: 'project-a', entityId: 'method' }, relation: 'uses_method' });
  store.save(catalog);
  store.close();

  const reopened = createContextStore(file);
  const catalog2 = reopened.load();
  assert.equal(resolveRef(catalog2, { contextId: 'project-a', entityId: 'frame' }, { viewer: 'alice' }).current, 2);
  assert.equal(catalog2.contexts.get('project-a').links.length, 1);
  assert.equal(resolveRef(catalog2, { contextId: 'project-a', entityId: 'frame' }, { viewer: 'eve' }).status, 'denied');
  reopened.close();
  rmSync(dir, { recursive: true, force: true });
});

test('worker_threads исполняет модуль и ловит таймаут (R1 физически)', async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-worker-'));
  const ok = path.join(dir, 'ok.mjs');
  writeFileSync(ok, "import { parentPort, workerData } from 'node:worker_threads';\nparentPort.postMessage({ out: workerData.x * 2 });\n");
  assert.deepEqual(await runInWorker(ok, { x: 21 }), { out: 42 });

  const hang = path.join(dir, 'hang.mjs');
  writeFileSync(hang, "import { setTimeout as wait } from 'node:timers/promises';\nawait wait(5000);\n");
  await assert.rejects(runInWorker(hang, {}, { timeoutMs: 100 }), /Таймаут/);
  rmSync(dir, { recursive: true, force: true });
});

test('executeJob: lease → run → complete → verify → accept; без проверки не принимает (A-04)', async () => {
  const broker = createComputeBroker();
  registerTool(broker, { id: 'double', version: '1' });
  submitJob(broker, { tool: { id: 'double', version: '1' }, input: { x: 5 } });
  const ok = await executeJob(broker, { run: (input) => ({ out: input.x * 2 }), verify: async (output) => { await new Promise((resolve) => setTimeout(resolve, 1)); return output.out === 10; } });
  assert.equal(ok.status, 'accepted');
  assert.equal(ok.job.result.output.out, 10);

  const b2 = createComputeBroker();
  registerTool(b2, { id: 'double', version: '1' });
  submitJob(b2, { tool: { id: 'double', version: '1' }, input: { x: 5 } });
  const noVerify = await executeJob(b2, { run: () => ({ out: 999 }) });
  assert.equal(noVerify.status, 'unverified', 'без verifier правдоподобное, но неверное число не принимается');
  assert.notEqual([...b2.jobs.values()][0].status, 'accepted');

  const b3 = createComputeBroker();
  registerTool(b3, { id: 'double', version: '1' });
  submitJob(b3, { tool: { id: 'double', version: '1' }, input: { x: 5 } });
  const bad = await executeJob(b3, { run: () => ({ out: 999 }), verify: () => false });
  assert.equal(bad.status, 'unverified');
  assert.equal([...b3.jobs.values()][0].status, 'rejected');

  const b4 = createComputeBroker();
  registerTool(b4, { id: 'double', version: '1', verification: { level: 'none' } });
  submitJob(b4, { tool: { id: 'double', version: '1' }, input: { x: 5 } });
  const bypass = await executeJob(b4, { run: () => ({ out: 10 }) });
  assert.equal(bypass.status, 'unverified', 'уровень none не обходит независимую проверку');
  assert.equal([...b4.jobs.values()][0].status, 'rejected');
});
