// Этап 40. Приёмка админ-панели Риты на настоящем PHP-сервере и SQLite: черновик → проверка схемы →
// примеры → подготовка → подтверждение → публикация → активация доверенного обработчика → использование
// публичным маршрутом → перезапуск → откат. Отдельно проверяются негативные случаи и роли
// ADMIN / CENTER_DIRECTOR / CUSTOMER / гость.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const algorithm = 'rita.engineer.beam';
const beamInput = { spanMm: 1000, widthMm: 100, heightMm: 20, loadN: 1000, material: { E: 200000, yield: 245 } };
const declaredInputs = ['spanMm', 'widthMm', 'heightMm', 'loadN', 'material'];
const freePort = async () => { const listener = net.createServer(); listener.listen(0, '127.0.0.1'); await once(listener, 'listening'); const port = listener.address().port; await new Promise((resolve) => listener.close(resolve)); return port; };
const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

test('Приёмка: полный цикл версии, негативные случаи и роли на настоящем сервере', { timeout: 180000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-acceptance-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite'), MIR_DB_BUSY_TIMEOUT_MS: '10000' };
  const servers = [];
  const jar = {};
  let base = '';
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const stamp = Date.now();
    const accounts = {
      admin: { email: `admin-accept-${stamp}@mir.test`, password: 'Admin-accept-123!', roles: 'ADMIN' },
      director: { email: `director-accept-${stamp}@mir.test`, password: 'Director-accept-123!', roles: 'CENTER_DIRECTOR' },
      customer: { email: `customer-accept-${stamp}@mir.test`, password: 'Customer-accept-123!', roles: 'CUSTOMER' },
    };
    for (const account of Object.values(accounts)) {
      execFileSync('php', ['scripts/create-admin.php', `--email=${account.email}`, `--name=${account.roles}`, `--roles=${account.roles}`, `--password=${account.password}`], { cwd: root, env, stdio: 'ignore' });
    }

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
      const response = await fetch(base + '/api/v1' + route, {
        method,
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) },
        body: body === undefined ? undefined : JSON.stringify(body),
      });
      const cookie = response.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: response.status, body: await response.json().catch(() => null) };
    };
    const login = async (as, account) => assert.equal((await request('POST', '/auth/login', as, { email: account.email, password: account.password })).status, 200);
    const phpDb = (code, ...args) => execFileSync('php', ['-r', code, env.MIR_DB_SQLITE_PATH, ...args], { cwd: root, encoding: 'utf8' });
    const dbJson = (query, ...args) => JSON.parse(phpDb('$p=new PDO("sqlite:".$argv[1]); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $s=$p->prepare($argv[2]); $s->execute(array_slice($argv,3)); print json_encode($s->fetchAll(PDO::FETCH_ASSOC));', query, ...args));

    const variants = `/rita/algorithms/${algorithm}/variants`;
    const route = (version, tail = '') => `${variants}/${version}${tail}`;
    const draft = (version, limits) => ({ type: 'calculation', version, sourceVersion: '1', description: `Приёмка ${version}`, inputs: declaredInputs, config: { limits }, dependencies: [] });
    const create = async (as, version, limits) => {
      const response = await request('POST', variants, as, draft(version, limits));
      assert.equal(response.status, 201, JSON.stringify(response.body));
      return response.body.hash;
    };
    const validate = (as, version, hash) => request('POST', route(version, '/validate'), as, { hash });
    const run = (as, version, hash, expected) => request('POST', route(version, '/test'), as, { hash, examples: [{ input: beamInput, expected }] });
    const prepare = (as, version, hash, runId) => request('POST', route(version, '/prepare'), as, { hash, runId });
    const approve = (as, version, hash) => request('POST', route(version, '/approve'), as, { hash });
    const publish = (as, version, hash) => request('POST', route(version, '/publish'), as, { hash });
    const activate = (as, version, hash) => request('POST', route(version, '/activate'), as, { hash });
    const beam = (as) => request('POST', '/rita/engineer/beam', as, beamInput);
    const expectedSix = { stressMPa: 37.5, allowableStressMPa: 40.833, allowableDeflectionMm: 1.25, stressRatio: 0.918, deflectionRatio: 1.25 };
    const expectedEight = { stressMPa: 37.5, allowableStressMPa: 30.625, allowableDeflectionMm: 4, stressRatio: 1.224, deflectionRatio: 0.391 };
    const approved = async (as, version, limits, expected) => {
      const draftHash = await create(as, version, limits);
      assert.equal((await validate(as, version, draftHash)).body.valid, true);
      const testing = await run(as, version, draftHash, expected);
      assert.equal(testing.status, 200, JSON.stringify(testing.body));
      assert.equal(testing.body.passed, true, JSON.stringify(testing.body.examples));
      const prepared = await prepare(as, version, draftHash, testing.body.id);
      assert.equal(prepared.status, 200, JSON.stringify(prepared.body));
      const confirmed = await approve(as, version, prepared.body.hash);
      assert.equal(confirmed.status, 200, JSON.stringify(confirmed.body));
      return { draftHash, runId: testing.body.id, manifestHash: prepared.body.hash };
    };
    const activeVersion = async () => (await request('GET', `/rita/algorithms/${algorithm}/active`, 'admin')).body;

    await start();
    for (const [name, account] of Object.entries(accounts)) await login(name, account);

    // 1. Роли: читать административный реестр могут ADMIN и CENTER_DIRECTOR, гость и CUSTOMER — нет.
    assert.equal((await request('GET', '/rita/algorithms', null)).status, 403, 'гость не читает каталог');
    assert.equal((await request('GET', '/rita/algorithms', 'customer')).status, 403, 'заказчик не читает каталог');
    assert.equal((await request('GET', '/rita/algorithms', 'admin')).status, 200);
    assert.equal((await request('GET', '/rita/algorithms', 'director')).status, 200);
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/versions`, 'customer')).status, 403);
    assert.equal((await request('POST', variants, null, draft('guest-version', { safetyFactor: 2 }))).status, 403);
    assert.equal((await request('POST', variants, 'customer', draft('customer-version', { safetyFactor: 2 }))).status, 403);
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin', {})).status, 404, 'до подготовки алгоритма откатывать нечего');

    // 2. Негативные кандидаты: неверный предел и попытка передать код отклоняются схемой.
    const badLimitsHash = await create('admin', 'accept-bad-limits', { safetyFactor: -1 });
    const badLimits = await validate('admin', 'accept-bad-limits', badLimitsHash);
    assert.equal(badLimits.body.valid, false);
    assert.equal(badLimits.body.errors[0].field, 'config.limits.safetyFactor');
    const codeHash = (await request('POST', variants, 'admin', { ...draft('accept-code', { safetyFactor: 2 }), config: { limits: { safetyFactor: 2 }, code: 'system("id")' } })).body.hash;
    const code = await validate('admin', 'accept-code', codeHash);
    assert.equal(code.body.valid, false);
    assert.equal(code.body.errors[0].field, 'config');

    // 3. Черновик → схема → провальный прогон остаётся видимым и не готовит версию.
    const sixHash = await create('admin', 'accept-six', { safetyFactor: 6, deflectionRatio: 800 });
    assert.equal((await validate('admin', 'accept-six', sixHash)).body.valid, true);
    const wrongRun = await run('admin', 'accept-six', sixHash, { allowableStressMPa: 999 });
    assert.equal(wrongRun.status, 200);
    assert.equal(wrongRun.body.passed, false, 'неверный эталон не выдаётся за успех');
    const blockedPrepare = await prepare('admin', 'accept-six', sixHash, wrongRun.body.id);
    assert.equal(blockedPrepare.status, 409, 'провальный прогон не готовит версию');
    const goodRun = await run('admin', 'accept-six', sixHash, expectedSix);
    assert.equal(goodRun.body.passed, true, JSON.stringify(goodRun.body.examples));

    // 4. Подготовка → подтверждение (CENTER_DIRECTOR) → публикация (ADMIN) ≠ активация.
    const preparedSix = await prepare('admin', 'accept-six', sixHash, goodRun.body.id);
    assert.equal(preparedSix.status, 200);
    assert.equal(preparedSix.body.state, 'prepared');
    const earlyPublish = await publish('admin', 'accept-six', preparedSix.body.hash);
    assert.equal(earlyPublish.status, 409, 'подготовленную версию публиковать нельзя');
    const confirmedSix = await approve('director', 'accept-six', preparedSix.body.hash);
    assert.equal(confirmedSix.status, 200, JSON.stringify(confirmedSix.body));
    assert.equal(confirmedSix.body.state, 'approved');
    assert.equal((await request('POST', route('accept-six', '/publish'), 'admin', { hash: '0'.repeat(64) })).status, 409, 'чужой хеш публикации');
    const publishedSix = await publish('admin', 'accept-six', preparedSix.body.hash);
    assert.equal(publishedSix.status, 200, JSON.stringify(publishedSix.body));
    assert.deepEqual([publishedSix.body.state, publishedSix.body.published, publishedSix.body.active], ['published', true, false]);
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin', {})).status, 409, 'без активной версии откат отклоняется');

    // 5. Публикация не изменила настоящий публичный расчёт; активируют только ADMIN/DIRECTOR.
    const beforeActivation = await beam(null);
    assert.equal(Object.hasOwn(beforeActivation.body, 'config'), false);
    assert.deepEqual([beforeActivation.body.allowableStressMPa, beforeActivation.body.allowableDeflectionMm, beforeActivation.body.status], [122.5, 4, 'pass']);
    assert.equal((await activate('customer', 'accept-six', publishedSix.body.hash)).status, 403, 'заказчик не активирует');
    assert.equal((await activate(null, 'accept-six', publishedSix.body.hash)).status, 403, 'гость не активирует');
    const activatedSix = await activate('admin', 'accept-six', publishedSix.body.hash);
    assert.equal(activatedSix.status, 200, JSON.stringify(activatedSix.body));
    assert.equal(activatedSix.body.active, true);
    const afterSix = await beam(null);
    assert.deepEqual([afterSix.body.config.source, afterSix.body.config.version, afterSix.body.config.hash], ['published', 'accept-six', preparedSix.body.hash]);
    assert.deepEqual([afterSix.body.allowableStressMPa, afterSix.body.allowableDeflectionMm, afterSix.body.stressRatio, afterSix.body.deflectionRatio, afterSix.body.status], [40.833, 1.25, 0.918, 1.25, 'fail']);

    // 6. Вторая версия от CENTER_DIRECTOR проходит тот же цикл и переключает настоящий расчёт.
    const eight = await approved('director', 'accept-eight', { safetyFactor: 8 }, expectedEight);
    const publishedEight = await publish('admin', 'accept-eight', eight.manifestHash);
    assert.equal(publishedEight.body.active, false);
    const activatedEight = await activate('director', 'accept-eight', publishedEight.body.hash);
    assert.equal(activatedEight.body.generation, 2);
    const afterEight = await beam(null);
    assert.deepEqual([afterEight.body.config.version, afterEight.body.allowableStressMPa, afterEight.body.allowableDeflectionMm], ['accept-eight', 30.625, 4]);

    // 7. Перезапуск PHP: действует та же версия, реестр читается из базы.
    await stop(servers[0]);
    await start();
    await login('admin', accounts.admin);
    assert.deepEqual([(await activeVersion()).version, (await activeVersion()).compatible, (await activeVersion()).generation], ['accept-eight', true, 2]);
    assert.equal((await beam(null)).body.config.version, 'accept-eight');

    // 8. Откат возвращает предыдущую активную версию, история и версии не удаляются.
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'customer', {})).status, 403, 'заказчик не откатывает');
    const rollback = await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin', { hash: preparedSix.body.hash });
    assert.equal(rollback.status, 200, JSON.stringify(rollback.body));
    assert.deepEqual([rollback.body.version, rollback.body.previousVersion, rollback.body.generation], ['accept-six', 'accept-eight', 3]);
    const afterRollback = await beam(null);
    assert.deepEqual([afterRollback.body.config.version, afterRollback.body.allowableStressMPa, afterRollback.body.allowableDeflectionMm], ['accept-six', 40.833, 1.25]);
    const versions = (await request('GET', `/rita/algorithms/${algorithm}/versions`, 'admin')).body;
    assert.deepEqual([versions.activeVersion, versions.previousVersion, versions.generation], ['accept-six', 'accept-eight', 3]);
    const states = Object.fromEntries(versions.items.map((entry) => [entry.version, entry.state]));
    assert.equal(states['accept-six'], 'active');
    assert.equal(states['accept-eight'], 'approved');
    const history = (await request('GET', `/rita/algorithms/${algorithm}/history?limit=50`, 'admin')).body;
    assert.equal(history.items.filter((event) => event.action === 'publish').length, 2);
    assert.equal(history.items.filter((event) => event.action === 'rollback').length, 1);
    assert.ok(history.items.every((event) => typeof event.actor === 'string' && event.actor.length > 0), 'у каждого события есть автор');

    // 9. Повторный перезапуск после отката и несовместимый указатель не выдаются за действующую версию.
    await stop(servers[1]);
    await start();
    await login('admin', accounts.admin);
    assert.equal((await beam(null)).body.config.version, 'accept-six');
    phpDb('$p=new PDO("sqlite:".$argv[1]); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $s=$p->prepare("UPDATE rita_algorithm_active SET handler_hash = ? WHERE algorithm_id = ?"); $s->execute([$argv[2], $argv[3]]);', '0'.repeat(64), algorithm);
    const stale = await activeVersion();
    assert.deepEqual([stale.active, stale.compatible, stale.state], [false, false, 'stale']);
    const fallback = await beam(null);
    assert.equal(Object.hasOwn(fallback.body, 'config'), false);
    assert.deepEqual([fallback.body.allowableStressMPa, fallback.body.allowableDeflectionMm, fallback.body.status], [122.5, 4, 'pass']);
    assert.deepEqual(dbJson('SELECT version, generation FROM rita_algorithm_active WHERE algorithm_id = ?', algorithm), [{ version: 'accept-six', generation: 3 }]);
    assert.equal(dbJson('SELECT COUNT(*) AS n FROM rita_algorithm_version WHERE algorithm_id = ?', algorithm)[0].n, 2, 'версии не удалены');
  } finally {
    for (const server of servers) server.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
