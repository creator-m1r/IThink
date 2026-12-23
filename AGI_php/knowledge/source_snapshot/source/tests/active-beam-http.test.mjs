// Этап 39: доверенный опубликованный обработчик rita.engineer.beam подключён к настоящему публичному
// маршруту POST /api/v1/rita/engineer/beam. Без активной версии расчёт прежний; публикация сама по себе
// ничего не меняет; активация меняет пределы и результат; перезапуск PHP и откат проверяются по HTTP.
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
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

test('Балка: прежний расчёт без версии, публикация ≠ активация, активация, перезапуск и откат', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-beam-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite'), MIR_DB_BUSY_TIMEOUT_MS: '10000' };
  const servers = [];
  const jar = {};
  let base = '';
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const adminEmail = `admin-beam-${Date.now()}@mir.test`, adminPassword = 'Admin-beam-123!';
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
    const stop = async (child) => { child.kill(); await once(child, 'close').catch(() => {}); };
    const request = async (method, route, as, body) => {
      const r = await fetch(base + '/api/v1' + route, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) }, body: body === undefined ? undefined : JSON.stringify(body) });
      const cookie = r.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null) };
    };
    const login = async () => assert.equal((await request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword })).status, 200);
    const beam = async (as, input = beamInput) => request('POST', '/rita/engineer/beam', as, input);
    const phpDb = (code, ...args) => execFileSync('php', ['-r', code, env.MIR_DB_SQLITE_PATH, ...args], { cwd: root, encoding: 'utf8' });
    const dbJson = (query, ...args) => JSON.parse(phpDb('$p=new PDO("sqlite:".$argv[1]); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $s=$p->prepare($argv[2]); $s->execute(array_slice($argv,3)); print json_encode($s->fetchAll(PDO::FETCH_ASSOC));', query, ...args));

    const variants = `/rita/algorithms/${algorithm}/variants`;
    const declared = ['spanMm', 'widthMm', 'heightMm', 'loadN', 'material'];
    const ready = async (version, limits, expected) => {
      const draft = { type: 'calculation', version, sourceVersion: '1', description: `Пределы балки ${version}`, inputs: declared, config: { limits }, dependencies: [] };
      const saved = await request('POST', variants, 'admin', draft);
      assert.equal(saved.status, 201, JSON.stringify(saved.body));
      const validate = await request('POST', `${variants}/${version}/validate`, 'admin', { hash: saved.body.hash });
      assert.equal(validate.body.valid, true, JSON.stringify(validate.body));
      const run = await request('POST', `${variants}/${version}/test`, 'admin', { hash: saved.body.hash, examples: [{ input: beamInput, expected }] });
      assert.equal(run.status, 200, JSON.stringify(run.body));
      assert.equal(run.body.passed, true, JSON.stringify(run.body.examples));
      const prepared = await request('POST', `${variants}/${version}/prepare`, 'admin', { hash: saved.body.hash, runId: run.body.id });
      assert.equal(prepared.status, 200, JSON.stringify(prepared.body));
      assert.equal(prepared.body.state, 'prepared');
      const approved = await request('POST', `${variants}/${version}/approve`, 'admin', { hash: prepared.body.hash });
      assert.equal(approved.status, 200, JSON.stringify(approved.body));
      assert.equal(approved.body.state, 'approved');
      const published = await request('POST', `${variants}/${version}/publish`, 'admin', { hash: prepared.body.hash });
      assert.equal(published.status, 200, JSON.stringify(published.body));
      assert.equal(published.body.state, 'published');
      assert.equal(published.body.active, false);
      return { hash: prepared.body.hash, draftHash: saved.body.hash };
    };
    const activate = async (version, hash) => {
      const response = await request('POST', `${variants}/${version}/activate`, 'admin', { hash });
      assert.equal(response.status, 200, JSON.stringify(response.body));
      assert.equal(response.body.state, 'active');
      assert.equal(response.body.active, true);
      return response.body;
    };

    await start();
    await login();

    // 1. Исходный результат настоящего публичного маршрута без активной версии: ручной расчёт.
    // Признаков версии в ответе нет — поведение прежнее поле в поле.
    const baseline = await beam(null);
    assert.equal(baseline.status, 200, JSON.stringify(baseline.body));
    assert.deepEqual([baseline.body.stressMPa, baseline.body.allowableStressMPa,
      baseline.body.deflectionMm, baseline.body.allowableDeflectionMm, baseline.body.stressRatio, baseline.body.deflectionRatio,
      baseline.body.status, baseline.body.feasible], [37.5, 122.5, 1.563, 4, 0.306, 0.391, 'pass', true]);
    assert.equal(Object.hasOwn(baseline.body, 'config'), false);
    assert.equal(Object.hasOwn(baseline.body, 'limits'), false);
    assert.equal((await request('GET', `/rita/algorithms/${algorithm}/active`, null)).status, 403);

    // Схема версии ограничена данными; произвольный код и неверные пределы отклоняются проверкой.
    const badDraft = { type: 'calculation', version: 'beam-bad', sourceVersion: '1', description: 'Плохая версия', inputs: declared, config: { limits: { safetyFactor: -1 } }, dependencies: [] };
    const badSaved = await request('POST', variants, 'admin', badDraft);
    assert.equal(badSaved.status, 201);
    const badValidate = await request('POST', `${variants}/beam-bad/validate`, 'admin', { hash: badSaved.body.hash });
    assert.equal(badValidate.body.valid, false);
    assert.equal(badValidate.body.errors[0].field, 'config.limits.safetyFactor');
    const codeDraft = { ...badDraft, version: 'beam-code', config: { limits: { safetyFactor: 2 }, code: 'system("id")' } };
    const codeSaved = await request('POST', variants, 'admin', codeDraft);
    const codeValidate = await request('POST', `${variants}/beam-code/validate`, 'admin', { hash: codeSaved.body.hash });
    assert.equal(codeValidate.body.valid, false);
    assert.equal(codeValidate.body.errors[0].field, 'config');

    // 2. Публикация не является активацией: настоящий маршрут пока прежний.
    const v1 = await ready('beam-six', { safetyFactor: 6, deflectionRatio: 800 },
      { stressMPa: 37.5, allowableStressMPa: 40.833, allowableDeflectionMm: 1.25, stressRatio: 0.918, deflectionRatio: 1.25 });
    const afterPublish = await beam(null);
    assert.equal(Object.hasOwn(afterPublish.body, 'config'), false);
    assert.deepEqual([afterPublish.body.allowableStressMPa, afterPublish.body.allowableDeflectionMm, afterPublish.body.status], [122.5, 4, 'pass']);

    // 3. Активация меняет результат настоящего маршрута. Гость вправе считать, но не активировать.
    assert.equal((await request('POST', `${variants}/beam-six/activate`, null, { hash: v1.hash })).status, 403);
    const active1 = await activate('beam-six', v1.hash);
    assert.equal(active1.previousVersion, null);
    const changed1 = await beam(null);
    assert.equal(changed1.status, 200);
    assert.deepEqual([changed1.body.config.source, changed1.body.config.version, changed1.body.config.hash],
      ['published', 'beam-six', v1.hash]);
    assert.deepEqual(changed1.body.limits, { safetyFactor: 6, deflectionRatio: 800 });
    assert.deepEqual([changed1.body.stressMPa, changed1.body.allowableStressMPa, changed1.body.allowableDeflectionMm,
      changed1.body.stressRatio, changed1.body.deflectionRatio, changed1.body.status, changed1.body.passesStress,
      changed1.body.passesDeflection], [37.5, 40.833, 1.25, 0.918, 1.25, 'fail', true, false]);

    // 4. Перезапуск PHP: действует та же версия, результат читается из базы.
    await stop(servers[0]);
    await start();
    await login();
    const afterRestart = await beam(null);
    assert.deepEqual([afterRestart.body.config.source, afterRestart.body.config.version, afterRestart.body.allowableStressMPa,
      afterRestart.body.allowableDeflectionMm, afterRestart.body.status], ['published', 'beam-six', 40.833, 1.25, 'fail']);

    // 5. Вторая опубликованная версия меняет результат ещё раз.
    const v2 = await ready('beam-eight', { safetyFactor: 8 },
      { stressMPa: 37.5, allowableStressMPa: 30.625, allowableDeflectionMm: 4, stressRatio: 1.224, deflectionRatio: 0.391 });
    await activate('beam-eight', v2.hash);
    const changed2 = await beam(null);
    assert.deepEqual([changed2.body.config.version, changed2.body.limits.safetyFactor, changed2.body.limits.deflectionRatio],
      ['beam-eight', 8, 250]);
    assert.deepEqual([changed2.body.allowableStressMPa, changed2.body.allowableDeflectionMm, changed2.body.stressRatio,
      changed2.body.deflectionRatio, changed2.body.status], [30.625, 4, 1.224, 0.391, 'fail']);

    // 6. Откат возвращает предыдущую действующую версию и её результат.
    assert.equal((await request('POST', `/rita/algorithms/${algorithm}/rollback`, null, { hash: v1.hash })).status, 403);
    const rollback = await request('POST', `/rita/algorithms/${algorithm}/rollback`, 'admin', { hash: v1.hash });
    assert.equal(rollback.status, 200, JSON.stringify(rollback.body));
    assert.deepEqual([rollback.body.version, rollback.body.previousVersion, rollback.body.generation], ['beam-six', 'beam-eight', 3]);
    const afterRollback = await beam(null);
    assert.deepEqual([afterRollback.body.config.version, afterRollback.body.allowableStressMPa,
      afterRollback.body.allowableDeflectionMm, afterRollback.body.status], ['beam-six', 40.833, 1.25, 'fail']);

    // 7. Перезапуск после отката: действует beam-six, в базе ровно один активный указатель.
    await stop(servers[1]);
    await start();
    await login();
    const restarted = await beam(null);
    assert.deepEqual([restarted.body.config.version, restarted.body.allowableStressMPa, restarted.body.status], ['beam-six', 40.833, 'fail']);
    assert.deepEqual(dbJson('SELECT version, generation FROM rita_algorithm_active WHERE algorithm_id = ?', algorithm), [{ version: 'beam-six', generation: 3 }]);
    assert.deepEqual(dbJson("SELECT version, state FROM rita_algorithm_version WHERE algorithm_id = ? ORDER BY version", algorithm).filter((x) => x.state === 'active'), [{ version: 'beam-six', state: 'active' }]);

    // 8. Административный запуск активной версии идёт тем же доверенным обработчиком.
    const adminRun = await request('POST', `/rita/algorithms/${algorithm}/active/run`, 'admin', { inputs: beamInput });
    assert.equal(adminRun.status, 200, JSON.stringify(adminRun.body));
    assert.deepEqual([adminRun.body.version, adminRun.body.values.allowableStressMPa, adminRun.body.values.allowableDeflectionMm],
      ['beam-six', 40.833, 1.25]);

    // 9. Расхождение указателя с доверенным обработчиком — не активация: публичный путь возвращает прежний расчёт.
    phpDb('$p=new PDO("sqlite:".$argv[1]); $p->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); $s=$p->prepare("UPDATE rita_algorithm_active SET handler_hash = ? WHERE algorithm_id = ?"); $s->execute([$argv[2], $argv[3]]);',
      '0'.repeat(64), algorithm);
    const staleActive = await request('GET', `/rita/algorithms/${algorithm}/active`, 'admin');
    assert.deepEqual([staleActive.body.active, staleActive.body.compatible, staleActive.body.state], [false, false, 'stale']);
    const staleBeam = await beam(null);
    assert.equal(Object.hasOwn(staleBeam.body, 'config'), false);
    assert.deepEqual([staleBeam.body.allowableStressMPa, staleBeam.body.allowableDeflectionMm, staleBeam.body.status], [122.5, 4, 'pass']);
  } finally {
    for (const server of servers) server.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
