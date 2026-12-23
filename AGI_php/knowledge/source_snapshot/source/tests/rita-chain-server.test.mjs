// Цепочки алгоритмов на настоящем PHP-сервере: публичный запуск с бюджетами, частичный результат,
// возобновление, отказ при цикле и закрытый реестр связей для администратора.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => {
  const listener = net.createServer();
  listener.listen(0, '127.0.0.1');
  await once(listener, 'listening');
  const port = listener.address().port;
  await new Promise((resolve) => listener.close(resolve));
  return port;
};

const beam = { input: { spanMm: 1000, widthMm: 100, heightMm: 20, loadN: 1000, material: { E: 200000, yield: 250 } } };
const steps = [
  { id: 's1', algorithm: 'rita.engineer.beam', args: beam },
  { id: 's2', algorithm: 'rita.expression.evaluate', args: { src: 's*2', vars: { s: { $step: 's1', path: ['stressMPa'] } } } },
  { id: 's3', algorithm: 'rita.expression.evaluate', args: { src: 'x+1', vars: { x: { $step: 's2' } } } },
];

test('цепочка на сервере: полный запуск, предел, возобновление и реестр', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-chain-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  const jar = {};
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const adminEmail = `admin-chain-${Date.now()}@mir.test`, adminPassword = 'Admin-chain-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort();
    const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env, stdio: ['ignore', 'ignore', 'pipe'] });
    for (let n = 0; n < 200; n++) {
      if (await fetch(base + '/health').then((response) => response.ok).catch(() => false)) break;
      await new Promise((resolve) => setTimeout(resolve, 50));
    }
    const request = async (method, route, as, body) => {
      const response = await fetch(base + '/api/v1' + route, {
        method,
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) },
        body: body === undefined ? undefined : JSON.stringify(body),
      });
      const cookie = response.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: response.status, body: await response.json().catch(() => null) };
    };
    const login = async (as, email, password) => assert.equal((await request('POST', '/auth/login', as, { email, password })).status, 200);
    const run = (body) => request('POST', '/rita/chain/run', null, body);

    const complete = await run({ steps, limits: { maxDepth: 10, maxSteps: 10, maxMillis: 10000 } });
    assert.equal(complete.status, 200);
    assert.equal(complete.body.format, 'rita-chain/1');
    assert.equal(complete.body.stop, 'complete');
    assert.equal(complete.body.partial, false);
    assert.equal(complete.body.results.s1.stressMPa, 37.5);
    assert.equal(complete.body.results.s2, 75);
    assert.equal(complete.body.results.s3, 76);
    assert.equal(complete.body.used.steps, 3);
    assert.equal(complete.body.resume, null);

    const limited = await run({ steps, limits: { maxDepth: 2, maxSteps: 10, maxMillis: 10000 } });
    assert.equal(limited.status, 200);
    assert.equal(limited.body.stop, 'depth_limit');
    assert.equal(limited.body.partial, true);
    assert.equal(limited.body.reason.step, 's3');
    assert.equal(limited.body.reason.depth, 3);
    assert.equal(limited.body.used.steps, 2);
    assert.equal(limited.body.results.s1.stressMPa, 37.5);
    assert.equal(limited.body.results.s2, 75);
    assert.equal(Object.keys(limited.body.results).length, 2);
    assert.equal(limited.body.resume.format, 'rita-chain-resume/1');

    const resumed = await run({ steps, limits: { maxDepth: 10, maxSteps: 10, maxMillis: 10000 }, resume: limited.body.resume });
    assert.equal(resumed.status, 200);
    assert.equal(resumed.body.stop, 'complete');
    assert.equal(resumed.body.used.steps, 3);
    assert.equal(resumed.body.results.s3, 76);
    assert.deepEqual(resumed.body.steps.map((step) => step.status), ['resumed', 'resumed', 'done']);

    const cancelled = await run({ steps, cancel: true });
    assert.equal(cancelled.status, 200);
    assert.equal(cancelled.body.stop, 'cancelled');
    assert.equal(cancelled.body.used.steps, 0);
    assert.deepEqual(cancelled.body.results, {});

    const cycle = await run({ steps: [
      { id: 'a', algorithm: 'rita.expression.evaluate', args: { src: '1' }, dependsOn: ['b'] },
      { id: 'b', algorithm: 'rita.expression.evaluate', args: { src: '2' }, dependsOn: ['a'] },
    ] });
    assert.equal(cycle.status, 422);
    assert.match(cycle.body.message, /Цикл цепочки/);
    assert.equal((await run({ steps: [{ id: 'a', algorithm: 'rita.client.engineering.beam', args: {} }] })).status, 422);
    assert.equal((await run({ steps: [{ id: 'a', algorithm: 'rita.engineer.beam', args: { input: { spanMm: 0, widthMm: 100, heightMm: 20, loadN: 1000, material: { E: 200000, yield: 250 } } } }] })).status, 422);
    assert.equal((await run({ steps: [] })).status, 422);
    assert.equal((await run({ steps, limits: { maxSteps: 65 } })).status, 422);
    assert.equal((await run({ steps, resume: { format: 'rita-chain-resume/1', chain: 'x', done: {}, used: { steps: 0, elapsedMs: 0 } } })).status, 422);
    assert.equal((await run({ steps, cancel: 'yes' })).status, 422);

    assert.equal((await request('GET', '/rita/chain/algorithms')).status, 403);
    await login('admin', adminEmail, adminPassword);
    const registry = await request('GET', '/rita/chain/algorithms', 'admin');
    assert.equal(registry.status, 200);
    assert.equal(registry.body.format, 'rita-chain-registry/1');
    assert.deepEqual(registry.body.nodes.map((node) => node.id), ['rita.chain.run', 'rita.engineer.assess', 'rita.engineer.beam', 'rita.expression.evaluate']);
    assert.ok(registry.body.edges.some((edge) => edge.type === 'uses' && edge.from.startsWith('algorithm:rita.engineer.assess')));
    assert.ok(registry.body.edges.some((edge) => edge.type === 'composes' && edge.to.startsWith('algorithm:rita.expression.evaluate')));
    assert.deepEqual(registry.body.cycles, []);
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
