// История версий и контролируемый откат: просмотр версий и журнала, повторная проверка перед откатом,
// сохранение истории, права гостя/пользователя/администратора и переживание перезапуска PHP.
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

test('История версий: просмотр, журнал, откат, права и перезапуск', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-history-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite'), MIR_DB_BUSY_TIMEOUT_MS: '10000' };
  const servers = [];
  const jar = {};
  let base = '';
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const stamp = Date.now();
    const adminEmail = `admin-history-${stamp}@mir.test`, adminPassword = 'Admin-history-123!';
    const userEmail = `user-history-${stamp}@mir.test`, userPassword = 'User-history-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
    execFileSync('php', ['scripts/create-admin.php', `--email=${userEmail}`, '--name=Пользователь', '--roles=CUSTOMER', `--password=${userPassword}`], { cwd: root, env, stdio: 'ignore' });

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
    const login = async (as, email, password) => assert.equal((await request('POST', '/auth/login', as, { email, password })).status, 200);
    const phpDb = (code, ...args) => execFileSync('php', ['-r', code, env.MIR_DB_SQLITE_PATH, ...args], { cwd: root, encoding: 'utf8' });
    const dbJson = (query, ...args) => JSON.parse(phpDb('$p=new PDO("sqlite:".$argv[1]); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $s=$p->prepare($argv[2]); $s->execute(array_slice($argv,3)); print json_encode($s->fetchAll(PDO::FETCH_ASSOC));', query, ...args));

    const variants = `/rita/algorithms/${algorithm}/variants`;
    const ready = async (version, expressions, expected) => {
      const draft = { type: 'expression', version, sourceVersion: '1', description: `Проверка ${version}`, inputs: ['x'], config: { expressions }, dependencies: [] };
      const saved = await request('POST', variants, 'admin', draft);
      assert.equal(saved.status, 201);
      const run = await request('POST', `${variants}/${version}/test`, 'admin', { hash: saved.body.hash, examples: [{ input: { x: 3 }, expected }] });
      assert.equal(run.status, 200);
      assert.equal(run.body.passed, true);
      const prepared = await request('POST', `${variants}/${version}/prepare`, 'admin', { hash: saved.body.hash, runId: run.body.id });
      assert.equal(prepared.status, 200);
      assert.equal(prepared.body.state, 'prepared');
      const approved = await request('POST', `${variants}/${version}/approve`, 'admin', { hash: prepared.body.hash });
      assert.equal(approved.status, 200, JSON.stringify(approved.body));
      assert.equal(approved.body.state, 'approved');
      return { hash: approved.body.hash, draftHash: saved.body.hash, runId: run.body.id };
    };
    const activate = async (version, hash) => {
      const response = await request('POST', `${variants}/${version}/activate`, 'admin', { hash });
      assert.equal(response.status, 200, JSON.stringify(response.body));
      assert.equal(response.body.version, version);
      return response.body;
    };
    const stateMap = () => Object.fromEntries(dbJson('SELECT version, state FROM rita_algorithm_version WHERE algorithm_id = ? ORDER BY version', algorithm).map((row) => [row.version, row.state]));
    const auditCount = () => Number(dbJson('SELECT COUNT(*) AS n FROM rita_algorithm_audit WHERE algorithm_id = ?', algorithm)[0].n);

    await start();
    await login('admin', adminEmail, adminPassword);
    await login('user', userEmail, userPassword);

    // Первая версия: до переключения результат считается по candidate-one.
    const first = await ready('candidate-one', { a: 'x*2', b: 'a+1' }, { a: 6, b: 7 });
    const firstRun = await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } });
    assert.equal(firstRun.status, 409, 'до активации запускать нечего');
    await activate('candidate-one', first.hash);
    assert.deepEqual((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } })).body.values, { a: 6, b: 7 });

    // Откатывать некуда: предыдущей активной версии ещё нет.
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin')).status, 409);

    // Отрицательные проверки прав и входных данных.
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/versions`, null)).status, 403);
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/versions`, 'user')).status, 403);
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/history`, null)).status, 403);
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/history`, 'user')).status, 403);
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, null)).status, 403);
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'user')).status, 403);
    assert.equal((await request('GET', '/rita/algorithms/unknown/versions', 'admin')).status, 404);
    assert.equal((await request('GET', '/rita/algorithms/unknown/history', 'admin')).status, 404);
    assert.equal((await request('POST', '/rita/algorithms/unknown/rollback', 'admin', {})).status, 404);
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/history?limit=0`, 'admin')).status, 422);
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/history?limit=201`, 'admin')).status, 422);
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/history?limit=abc`, 'admin')).status, 422);
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin', { extra: 1 })).status, 422);
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin', { hash: null })).status, 422);

    // Вторая версия: после переключения активна именно она, результат меняется.
    const second = await ready('candidate-two', { a: 'x*5', b: 'a+3' }, { a: 15, b: 18 });
    await activate('candidate-two', second.hash);
    const afterSwitch = await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } });
    assert.deepEqual([afterSwitch.body.version, afterSwitch.body.values], ['candidate-two', { a: 15, b: 18 }]);

    // Просмотр версий и журнала: обе версии сохранены, активна candidate-two, предыдущая — candidate-one.
    const versions = await request('GET', `/rita/algorithms/${algorithm}/versions`, 'admin');
    assert.equal(versions.status, 200);
    assert.equal(versions.body.activeVersion, 'candidate-two');
    assert.equal(versions.body.previousVersion, 'candidate-one');
    assert.equal(versions.body.generation, 2);
    assert.deepEqual(versions.body.items.map((v) => v.version).sort(), ['candidate-one', 'candidate-two']);
    const one = versions.body.items.find((v) => v.version === 'candidate-one');
    const two = versions.body.items.find((v) => v.version === 'candidate-two');
    assert.deepEqual([one.state, one.active, one.previous, one.hash], ['approved', false, true, first.hash]);
    assert.deepEqual([two.state, two.active, two.previous, two.hash], ['active', true, false, second.hash]);
    assert.deepEqual([one.handlerVersion, one.runId], ['1', first.runId]);

    const journal = await request('GET', `/rita/algorithms/${algorithm}/history`, 'admin');
    assert.equal(journal.status, 200);
    assert.equal(journal.body.total, 6);
    assert.deepEqual(new Set(journal.body.items.map((e) => e.action)), new Set(['prepare', 'approve', 'activate']));
    assert.ok(journal.body.items.every((e) => e.actor.length > 0 && e.occurredAt.endsWith('+00:00')));
    const limited = await request('GET', `/rita/algorithms/${algorithm}/history?limit=2`, 'admin');
    assert.deepEqual([limited.body.limit, limited.body.returned, limited.body.total], [2, 2, 6]);

    // Неверный хеш и лишние поля не меняют активную версию.
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin', { hash: '0'.repeat(64) })).status, 409);
    assert.deepEqual((await request('GET', `/rita/algorithms/${algorithm}/active`, 'admin')).body.version, 'candidate-two');
    assert.deepEqual((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } })).body.values, { a: 15, b: 18 });

    // Контролируемый откат: candidate-one снова активна, история не удалена.
    const rolledBack = await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin', { hash: one.hash });
    assert.equal(rolledBack.status, 200, JSON.stringify(rolledBack.body));
    assert.deepEqual([rolledBack.body.version, rolledBack.body.state, rolledBack.body.active, rolledBack.body.generation, rolledBack.body.previousVersion], ['candidate-one', 'active', true, 3, 'candidate-two']);
    assert.equal(rolledBack.body.hash, first.hash);
    assert.deepEqual((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } })).body.values, { a: 6, b: 7 });
    assert.deepEqual(stateMap(), { 'candidate-one': 'active', 'candidate-two': 'approved' });
    assert.equal(auditCount(), 7);
    assert.equal(dbJson('SELECT COUNT(*) AS n FROM rita_algorithm_version WHERE algorithm_id = ?', algorithm)[0].n, 2, 'история версий не удалена');

    const afterRollback = await request('GET', `/rita/algorithms/${algorithm}/history`, 'admin');
    assert.equal(afterRollback.body.total, 7);
    assert.deepEqual([afterRollback.body.items[0].action, afterRollback.body.items[0].version], ['rollback', 'candidate-one']);
    assert.deepEqual([afterRollback.body.items[0].detail.fromVersion, afterRollback.body.items[0].detail.toVersion], ['candidate-two', 'candidate-one']);
    const afterVersions = await request('GET', `/rita/algorithms/${algorithm}/versions`, 'admin');
    assert.deepEqual([afterVersions.body.activeVersion, afterVersions.body.previousVersion, afterVersions.body.generation], ['candidate-one', 'candidate-two', 3]);
    assert.deepEqual(afterVersions.body.items.map((v) => [v.version, v.state, v.active, v.previous]).sort(), [['candidate-one', 'active', true, false], ['candidate-two', 'approved', false, true]]);

    // Повторный откат возвращает candidate-two: история допускает обратный переход.
    const forward = await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin');
    assert.equal(forward.status, 200, JSON.stringify(forward.body));
    assert.deepEqual([forward.body.version, forward.body.generation, forward.body.previousVersion], ['candidate-two', 4, 'candidate-one']);
    assert.deepEqual((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } })).body.values, { a: 15, b: 18 });
    assert.equal(auditCount(), 8);

    // Изменённый черновик откатываемой версии отклоняет откат, активной остаётся candidate-two.
    const tampered = JSON.stringify({ algorithmId: algorithm, type: 'expression', version: 'candidate-one', sourceVersion: '1', sourceHash: one.handlerHash, description: 'подмена', inputs: ['x'], config: { expressions: { a: 'x*7', b: 'a+1' } }, dependencies: [] });
    phpDb('$p=new PDO("sqlite:".$argv[1]); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $s=$p->prepare("UPDATE rita_algorithm_draft SET content = ? WHERE algorithm_id = ? AND version = ?"); $s->execute([$argv[2], $argv[3], $argv[4]]);', tampered, algorithm, 'candidate-one');
    const rejected = await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin', { hash: one.hash });
    assert.equal(rejected.status, 409);
    assert.deepEqual((await request('GET', `/rita/algorithms/${algorithm}/active`, 'admin')).body.version, 'candidate-two');
    assert.deepEqual((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } })).body.values, { a: 15, b: 18 });
    assert.equal(auditCount(), 8, 'неуспешный откат не добавляет событие');

    // Перезапуск PHP: версии, указатель и журнал читаются из базы заново.
    const beforeRestart = { versions: (await request('GET', `/rita/algorithms/${algorithm}/versions`, 'admin')).body, history: (await request('GET', `/rita/algorithms/${algorithm}/history`, 'admin')).body };
    await stop(servers[0]);
    await start();
    await login('admin', adminEmail, adminPassword);
    const restartedVersions = (await request('GET', `/rita/algorithms/${algorithm}/versions`, 'admin')).body;
    const restartedHistory = (await request('GET', `/rita/algorithms/${algorithm}/history`, 'admin')).body;
    assert.deepEqual(restartedVersions, beforeRestart.versions);
    assert.deepEqual(restartedHistory, beforeRestart.history);
    assert.deepEqual([restartedVersions.activeVersion, restartedVersions.generation], ['candidate-two', 4]);
    assert.equal(restartedHistory.total, 8);
    assert.deepEqual((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } })).body.values, { a: 15, b: 18 });
  } finally {
    for (const server of servers) server.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
