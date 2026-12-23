// Публикация версии на настоящем PHP-сервере и SQLite: подготовка → подтверждение → публикация → активация,
// откат, ошибки публикации, права гостя/пользователя/администратора, переживание перезапуска и перезагрузка экрана.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';
import { createDocument, createPanel, waitFor } from './fake-admin-dom.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const algorithm = 'rita.expression.evaluate';
const freePort = async () => { const listener = net.createServer(); listener.listen(0, '127.0.0.1'); await once(listener, 'listening'); const port = listener.address().port; await new Promise((resolve) => listener.close(resolve)); return port; };
const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

test('Публикация и откат: настоящий сервер, права, переключение и перезагрузка', { timeout: 180000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-publication-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite'), MIR_DB_BUSY_TIMEOUT_MS: '10000' };
  const servers = [];
  const jar = {};
  const previous = { document: globalThis.document, fetch: globalThis.fetch };
  const realFetch = globalThis.fetch;
  let base = '';
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const stamp = Date.now();
    const adminEmail = `admin-publication-${stamp}@mir.test`, adminPassword = 'Admin-publication-123!';
    const userEmail = `user-publication-${stamp}@mir.test`, userPassword = 'User-publication-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
    execFileSync('php', ['scripts/create-admin.php', `--email=${userEmail}`, '--name=Пользователь', '--roles=CUSTOMER', `--password=${userPassword}`], { cwd: root, env, stdio: 'ignore' });

    const start = async () => {
      const port = await freePort();
      base = `http://127.0.0.1:${port}`;
      const child = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env, stdio: ['ignore', 'ignore', 'pipe'] });
      let errors = '';
      child.stderr.on('data', (data) => { errors += data; });
      servers.push(child);
      for (let attempt = 0; attempt < 100; attempt++) {
        if (await fetch(base + '/health').then((response) => response.ok).catch(() => false)) return child;
        if (child.exitCode !== null) throw new Error(`Сервер завершился: ${errors}`);
        await sleep(50);
      }
      throw new Error(`Сервер не поднялся: ${errors}`);
    };
    const stop = async (child) => { child.kill(); await once(child, 'close').catch(() => {}); };
    const request = async (method, route, as, body) => {
      const response = await realFetch(base + '/api/v1' + route, {
        method,
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) },
        body: body === undefined ? undefined : JSON.stringify(body),
      });
      const cookie = response.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: response.status, body: await response.json().catch(() => null) };
    };
    const login = async (as, email, password) => assert.equal((await request('POST', '/auth/login', as, { email, password })).status, 200);
    const phpDb = (code, ...args) => execFileSync('php', ['-r', code, env.MIR_DB_SQLITE_PATH, ...args], { cwd: root, encoding: 'utf8' });
    const dbJson = (query, ...args) => JSON.parse(phpDb('$p=new PDO("sqlite:".$argv[1]); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $s=$p->prepare($argv[2]); $s->execute(array_slice($argv,3)); print json_encode($s->fetchAll(PDO::FETCH_ASSOC));', query, ...args));

    const variants = `/rita/algorithms/${algorithm}/variants`;
    const ready = async (version, expressions, expected) => {
      const draft = { type: 'expression', version, sourceVersion: '1', description: `Публикация ${version}`, inputs: ['x'], config: { expressions }, dependencies: [] };
      const saved = await request('POST', variants, 'admin', draft);
      assert.equal(saved.status, 201, JSON.stringify(saved.body));
      const run = await request('POST', `${variants}/${version}/test`, 'admin', { hash: saved.body.hash, examples: [{ input: { x: 3 }, expected }] });
      assert.equal(run.status, 200, JSON.stringify(run.body));
      assert.equal(run.body.passed, true);
      const prepared = await request('POST', `${variants}/${version}/prepare`, 'admin', { hash: saved.body.hash, runId: run.body.id });
      assert.equal(prepared.status, 200, JSON.stringify(prepared.body));
      assert.equal(prepared.body.state, 'prepared');
      return { draftHash: saved.body.hash, manifestHash: prepared.body.hash, runId: run.body.id };
    };
    const approve = async (version, hash) => {
      const response = await request('POST', `${variants}/${version}/approve`, 'admin', { hash });
      assert.equal(response.status, 200, JSON.stringify(response.body));
      assert.equal(response.body.state, 'approved');
      return response.body;
    };
    const publish = async (version, hash) => {
      const response = await request('POST', `${variants}/${version}/publish`, 'admin', hash === undefined ? {} : { hash });
      assert.equal(response.status, 200, JSON.stringify(response.body));
      return response.body;
    };
    const activate = async (version, hash) => {
      const response = await request('POST', `${variants}/${version}/activate`, 'admin', { hash });
      assert.equal(response.status, 200, JSON.stringify(response.body));
      return response.body;
    };
    const auditCount = () => Number(dbJson('SELECT COUNT(*) AS n FROM rita_algorithm_audit WHERE algorithm_id = ?', algorithm)[0].n);
    const stateMap = () => Object.fromEntries(dbJson('SELECT version, state FROM rita_algorithm_version WHERE algorithm_id = ? ORDER BY version', algorithm).map((row) => [row.version, row.state]));

    await start();
    await login('admin', adminEmail, adminPassword);
    await login('user', userEmail, userPassword);

    // Отказ доступа к публикации и откату для гостя и пользователя без роли.
    assert.equal((await request('POST', `${variants}/pub-one/publish`, null, {})).status, 403, 'гость не публикует');
    assert.equal((await request('POST', `${variants}/pub-one/publish`, 'user', {})).status, 403, 'пользователь без роли не публикует');
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, null, {})).status, 403);
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'user', {})).status, 403);
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/versions`, 'user')).status, 403);
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/history`, 'user')).status, 403);

    // Первая версия: до подтверждения публиковать нельзя, публикация не активирует.
    const one = await ready('pub-one', { a: 'x*2', b: 'a+1' }, { a: 6, b: 7 });
    const beforeApprove = await request('POST', `${variants}/pub-one/publish`, 'admin', { hash: one.manifestHash });
    assert.equal(beforeApprove.status, 409, 'подготовленную версию публиковать нельзя');
    await approve('pub-one', one.manifestHash);
    assert.equal((await request('POST', `${variants}/pub-one/publish`, 'admin', { hash: '0'.repeat(64) })).status, 409, 'неверный хеш публикации');
    assert.equal((await request('POST', `${variants}/pub-one/publish`, 'admin', { extra: 1 })).status, 422, 'лишние поля публикации');
    assert.equal((await request('POST', '/rita/algorithms/unknown/variants/pub-one/publish', 'admin', {})).status, 404, 'неизвестный алгоритм');

    const publishedOne = await publish('pub-one', one.manifestHash);
    assert.deepEqual([publishedOne.version, publishedOne.state, publishedOne.published, publishedOne.active], ['pub-one', 'published', true, false]);
    assert.equal(publishedOne.hash, one.manifestHash);
    assert.equal(publishedOne.handlerVersion, '1');
    assert.equal(auditCount(), 3, 'подготовка, подтверждение и публикация');
    const repeated = await publish('pub-one', one.manifestHash);
    assert.equal(repeated.state, 'published');
    assert.equal(auditCount(), 3, 'повторная публикация не добавляет событие');
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } })).status, 409, 'публикация не включает версию');

    // Активация опубликованной версии включает её: настоящий серверный путь считает по её формулам.
    await activate('pub-one', publishedOne.hash);
    assert.deepEqual((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } })).body.values, { a: 6, b: 7 });

    // Вторая версия: публикация и активация переключают исполнение.
    const two = await ready('pub-two', { a: 'x*5', b: 'a+3' }, { a: 15, b: 18 });
    await approve('pub-two', two.manifestHash);
    const publishedTwo = await publish('pub-two', two.manifestHash);
    assert.deepEqual([publishedTwo.state, publishedTwo.active], ['published', false]);
    await activate('pub-two', publishedTwo.hash);
    const afterSwitch = await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } });
    assert.deepEqual([afterSwitch.body.version, afterSwitch.body.values], ['pub-two', { a: 15, b: 18 }]);

    const versions = (await request('GET', `/rita/algorithms/${algorithm}/versions`, 'admin')).body;
    assert.deepEqual([versions.activeVersion, versions.previousVersion, versions.generation], ['pub-two', 'pub-one', 2]);
    const oneEntry = versions.items.find((entry) => entry.version === 'pub-one');
    const twoEntry = versions.items.find((entry) => entry.version === 'pub-two');
    assert.deepEqual([oneEntry.state, oneEntry.hash], ['approved', one.manifestHash]);
    assert.deepEqual([twoEntry.state, twoEntry.hash], ['active', two.manifestHash]);
    const history = (await request('GET', `/rita/algorithms/${algorithm}/history?limit=50`, 'admin')).body;
    assert.equal(history.total, 8, 'prepare, approve, publish и activate на две версии');
    assert.deepEqual(new Set(history.items.map((event) => event.action)), new Set(['prepare', 'approve', 'publish', 'activate']));
    assert.equal(history.items.filter((event) => event.action === 'publish').length, 2);

    // Откат возвращает первую версию, история и опубликованные записи сохраняются.
    const rolledBack = await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin', { hash: oneEntry.hash });
    assert.equal(rolledBack.status, 200, JSON.stringify(rolledBack.body));
    assert.deepEqual([rolledBack.body.version, rolledBack.body.generation, rolledBack.body.previousVersion], ['pub-one', 3, 'pub-two']);
    assert.deepEqual((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } })).body.values, { a: 6, b: 7 });
    assert.deepEqual(stateMap(), { 'pub-one': 'active', 'pub-two': 'approved' });
    assert.equal(auditCount(), 9, 'откат добавил одно событие');
    assert.equal(dbJson('SELECT COUNT(*) AS n FROM rita_algorithm_version WHERE algorithm_id = ?', algorithm)[0].n, 2, 'версии не удалены');

    // Перезапуск PHP: публикация и активация читаются из базы заново.
    const beforeRestart = {
      versions: (await request('GET', `/rita/algorithms/${algorithm}/versions`, 'admin')).body,
      history: (await request('GET', `/rita/algorithms/${algorithm}/history?limit=50`, 'admin')).body,
      active: (await request('GET', `/rita/algorithms/${algorithm}/active`, 'admin')).body,
    };
    await stop(servers[0]);
    await start();
    await login('admin', adminEmail, adminPassword);
    const restartedVersions = (await request('GET', `/rita/algorithms/${algorithm}/versions`, 'admin')).body;
    const restartedHistory = (await request('GET', `/rita/algorithms/${algorithm}/history?limit=50`, 'admin')).body;
    assert.deepEqual(restartedVersions, beforeRestart.versions);
    assert.deepEqual(restartedHistory, beforeRestart.history);
    assert.deepEqual([restartedVersions.activeVersion, restartedVersions.generation], ['pub-one', 3]);
    assert.deepEqual((await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: { x: 3 } })).body.values, { a: 6, b: 7 });

    // Перезагрузка страницы: экран заново читает серверное состояние и показывает публикацию, активацию и историю.
    const doc = createDocument();
    const { panel, container } = createPanel(doc, { view: 'publication', containerId: 'admAlgorithmPublication' });
    doc.nodes.admAlgorithmPublication = container;
    globalThis.document = doc;
    globalThis.fetch = (url, options = {}) => realFetch(base + url, {
      ...options,
      headers: { ...(options.headers || {}), Cookie: jar.admin },
    });
    await import('../../Rita/js/admin-publication.mjs?http=reload');
    await waitFor(() => container.querySelector('[data-role="publish"]') && container.textContent.includes('Версии (2)'), 'экран после перезагрузки', { attempts: 2000, delay: 10 });
    assert.equal(panel.hidden, false);
    assert.match(container.textContent, /RitaExpression::evaluate/);
    assert.match(container.textContent, new RegExp(one.manifestHash));
    assert.match(container.textContent, /Активная версия pub-one/);
    assert.match(container.textContent, /pub-one · активна/);
    assert.match(container.textContent, /pub-two · подтверждена · предыдущая/);
    assert.match(container.textContent, /публикация · pub-one/);
    assert.match(container.textContent, /публикация · pub-two/);
    assert.match(container.textContent, /откат · pub-one/);
    assert.match(container.textContent, /Откатить к предыдущей активной версии/);
  } finally {
    globalThis.document = previous.document;
    globalThis.fetch = previous.fetch;
    for (const server of servers) server.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
