// Активация версии: подтверждение → атомарное переключение указателя → переживание перезапуска → отказ записи
// сохраняет прежнюю версию. Конкурентные переключения выполняются отдельными PHP-процессами на общей SQLite.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const algorithm = 'rita.expression.evaluate';
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

test('Активация: подтверждение, атомарность, повтор, конкурентность и перезапуск', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-activation-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite'), MIR_DB_BUSY_TIMEOUT_MS: '10000' };
  const servers = [];
  const jar = {};
  let base = '';
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const adminEmail = `admin-activation-${Date.now()}@mir.test`, adminPassword = 'Admin-activation-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });

    const start = async () => {
      const port = await freePort();
      base = `http://127.0.0.1:${port}`;
      const child = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env, stdio: ['ignore', 'ignore', 'pipe'] });
      let errors = '';
      child.stderr.on('data', (d) => { errors += d; });
      servers.push(child);
      for (let n = 0; n < 100; n++) {
        if (await fetch(base + '/health').then((r) => r.ok).catch(() => false)) return child;
        if (child.exitCode !== null) throw new Error(`Сервер завершился: ${errors}`);
        await sleep(50);
      }
      throw new Error(`Сервер не поднялся: ${errors}`);
    };
    const stop = async (child) => {
      child.kill();
      await once(child, 'close').catch(() => {});
    };
    const request = async (method, route, as, body) => {
      const r = await fetch(base + '/api/v1' + route, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) }, body: body === undefined ? undefined : JSON.stringify(body) });
      const cookie = r.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null) };
    };
    const login = async () => assert.equal((await request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword })).status, 200);
    const phpDb = (code, ...args) => execFileSync('php', ['-r', code, env.MIR_DB_SQLITE_PATH, ...args], { cwd: root, encoding: 'utf8' });
    const dbJson = (query, ...args) => JSON.parse(phpDb('$p=new PDO("sqlite:".$argv[1]); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $s=$p->prepare($argv[2]); $s->execute(array_slice($argv,3)); print json_encode($s->fetchAll(PDO::FETCH_ASSOC));', query, ...args));

    const variants = `/rita/algorithms/${algorithm}/variants`;
    const ready = async (version, expressions, expected) => {
      const draft = { type: 'expression', version, sourceVersion: '1', description: `Проверка ${version}`, inputs: ['x'], config: { expressions }, dependencies: [] };
      const saved = await request('POST', variants, 'admin', draft);
      assert.equal(saved.status, 201);
      const examples = [{ input: { x: 3 }, expected }];
      const run = await request('POST', `${variants}/${version}/test`, 'admin', { hash: saved.body.hash, examples });
      assert.equal(run.status, 200);
      assert.equal(run.body.passed, true);
      const prepared = await request('POST', `${variants}/${version}/prepare`, 'admin', { hash: saved.body.hash, runId: run.body.id });
      assert.equal(prepared.status, 200);
      assert.equal(prepared.body.state, 'prepared');
      return { hash: prepared.body.hash, draftHash: saved.body.hash, runId: run.body.id };
    };
    const approve = async (version, hash) => {
      const response = await request('POST', `${variants}/${version}/approve`, 'admin', { hash });
      assert.equal(response.status, 200, JSON.stringify(response.body));
      assert.equal(response.body.state, 'approved');
      return response.body;
    };

    await start();
    await login();

    const unconfirmed = await ready('candidate-unconfirmed', { a: 'x*2' }, { a: 6 });
    assert.equal((await request('POST', `${variants}/candidate-unconfirmed/activate`, null, { hash: unconfirmed.hash })).status, 403);
    assert.equal((await request('POST', `${variants}/candidate-unconfirmed/activate`, 'admin', { hash: '0'.repeat(64) })).status, 409);
    assert.equal((await request('POST', `${variants}/candidate-unconfirmed/activate`, 'admin', { hash: unconfirmed.hash })).status, 409, 'без подтверждения нельзя');
    assert.equal((await request('POST', `${variants}/candidate-unconfirmed/activate`, 'admin', { extra: 1 })).status, 422);
    assert.equal((await request('POST', `${variants}/candidate-unconfirmed/activate`, 'admin', { hash: null })).status, 422);
    assert.equal((await request('POST', '/rita/algorithms/unknown/variants/x/activate', 'admin', {})).status, 404);
    assert.equal((await request('POST', `${variants}/candidate-unconfirmed/approve`, null, { hash: unconfirmed.hash })).status, 403);
    assert.equal((await request('POST', `${variants}/candidate-unconfirmed/approve`, 'admin', {})).status, 422);
    assert.equal((await request('POST', `${variants}/candidate-unconfirmed/approve`, 'admin', { hash: '0'.repeat(64) })).status, 409);

    const first = await ready('candidate-one', { a: 'x*2', b: 'a+1' }, { a: 6, b: 7 });
    const approved = await approve('candidate-one', first.hash);
    assert.deepEqual(await request('POST', `${variants}/candidate-one/approve`, 'admin', { hash: first.hash }).then((x) => x.body), approved, 'подтверждение идемпотентно');
    const activated = await request('POST', `${variants}/candidate-one/activate`, 'admin');
    assert.equal(activated.status, 200);
    assert.deepEqual([activated.body.version, activated.body.state, activated.body.active, activated.body.generation], ['candidate-one', 'active', true, 1]);
    assert.equal(activated.body.hash, first.hash);
    assert.equal(activated.body.previousVersion, null);
    const repeated = await request('POST', `${variants}/candidate-one/activate`, 'admin', { hash: first.hash });
    assert.equal(repeated.status, 200);
    assert.deepEqual(repeated.body, activated.body, 'повторный вызов идемпотентен');
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/active`, null)).status, 403);
    const active = await request('GET', `/rita/algorithms/${algorithm}/active`, 'admin');
    assert.deepEqual([active.body.active, active.body.compatible, active.body.version, active.body.generation], [true, true, 'candidate-one', 1]);
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/active/run`, null, { inputs: { x: 3 } })).status, 403);
    const run = await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } });
    assert.deepEqual([run.status, run.body.values.a, run.body.values.b, run.body.version], [200, 6, 7, 'candidate-one']);
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: '3' } })).status, 422);
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: {} })).status, 422);

    // Отказ записи: срабатывает триггер SQLite, прежняя активная версия должна остаться.
    const second = await ready('candidate-two', { a: 'x*5', b: 'a+3' }, { a: 15, b: 18 });
    await approve('candidate-two', second.hash);
    phpDb(`$p=new PDO("sqlite:".$argv[1]); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $p->exec("CREATE TRIGGER fail_active_v2 BEFORE UPDATE ON rita_algorithm_active WHEN NEW.version='candidate-two' BEGIN SELECT RAISE(ABORT,'write failure'); END");`);
    const failed = await request('POST', `${variants}/candidate-two/activate`, 'admin', { hash: second.hash });
    assert.equal(failed.status, 503);
    const afterFailure = await request('GET', `/rita/algorithms/${algorithm}/active`, 'admin');
    assert.deepEqual([afterFailure.body.version, afterFailure.body.generation], ['candidate-one', 1], 'прежняя версия сохранена');
    assert.deepEqual((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } })).body.values, { a: 6, b: 7 });
    assert.deepEqual(dbJson('SELECT version, state FROM rita_algorithm_version WHERE algorithm_id = ? ORDER BY version', algorithm).filter((x) => x.version === 'candidate-two'), [{ version: 'candidate-two', state: 'approved' }]);
    phpDb('$p=new PDO("sqlite:".$argv[1]); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $p->exec("DROP TRIGGER fail_active_v2");');

    // Перезапуск PHP: активный указатель и содержимое версии читаются из базы заново.
    const beforeRestart = await request('GET', `/rita/algorithms/${algorithm}/active`, 'admin');
    await stop(servers[0]);
    await start();
    await login();
    const afterRestart = await request('GET', `/rita/algorithms/${algorithm}/active`, 'admin');
    assert.deepEqual(afterRestart.body, beforeRestart.body);
    const afterRun = await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } });
    assert.deepEqual(afterRun.body.values, { a: 6, b: 7 });

    // Конкурентное переключение двумя отдельными процессами: оба проходят последовательно, указатель один.
    const third = await ready('candidate-three', { a: 'x*3', b: 'a+1' }, { a: 9, b: 10 });
    const fourth = await ready('candidate-four', { a: 'x*4', b: 'a+2' }, { a: 12, b: 14 });
    await approve('candidate-three', third.hash);
    await approve('candidate-four', fourth.hash);
    const worker = (version, hash) => new Promise((resolve) => {
      const child = spawn('php', ['Rita/tests/activation-worker.php', env.MIR_DB_SQLITE_PATH, algorithm, version, hash, `worker-${version}`], { cwd: root, env });
      let out = '', err = '';
      child.stdout.on('data', (d) => { out += d; });
      child.stderr.on('data', (d) => { err += d; });
      child.on('close', (code) => resolve({ code, out, err }));
    });
    const results = await Promise.all([worker('candidate-three', third.hash), worker('candidate-four', fourth.hash)]);
    for (const result of results) {
      assert.equal(result.code, 0, result.err || result.out);
      assert.equal(JSON.parse(result.out).ok, true);
    }
    const final = await request('GET', `/rita/algorithms/${algorithm}/active`, 'admin');
    assert.ok(['candidate-three', 'candidate-four'].includes(final.body.version));
    assert.equal(final.body.generation, 3);
    assert.equal(final.body.compatible, true);
    assert.equal(dbJson("SELECT version FROM rita_algorithm_version WHERE algorithm_id = ? AND state = 'active'", algorithm).length, 1, 'одна активная версия');
    assert.equal(dbJson("SELECT version FROM rita_algorithm_active WHERE algorithm_id = ?", algorithm)[0].version, final.body.version);
    const finalRun = await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } });
    assert.deepEqual(finalRun.body.values, final.body.version === 'candidate-three' ? { a: 9, b: 10 } : { a: 12, b: 14 });

    await stop(servers[1]);
    await start();
    await login();
    const restarted = await request('GET', `/rita/algorithms/${algorithm}/active`, 'admin');
    assert.deepEqual([restarted.body.version, restarted.body.generation, restarted.body.hash], [final.body.version, 3, final.body.hash]);
  } finally {
    for (const server of servers) server.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
