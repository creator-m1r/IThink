// Конкурентная работа администраторов в реестре версий Риты (Rita/brain/knowledge/registry/RitaVersions.php): правка состояния
// идёт с подтверждённым hash (expectedHash или If-Match). Две правки одной версии дают один успех и один
// 409 VERSION_CONFLICT: второй запрос ничего не пишет, чужая работа остаётся, а после перечитывания списка повтор
// с актуальным hash проходит. Проверяем одновременные запросы, повтор после конфликта и негативные входы.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };

test('конкурентные правки версии: конфликт 409, сохранение чужой работы, повтор после перезагрузки', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-lock-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const stamp = Date.now();
    const aEmail = `alpha-${stamp}@mir.test`, bEmail = `beta-${stamp}@mir.test`;
    const password = 'Admin-rita-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${aEmail}`, '--name=Админ А', '--roles=SUPER_ADMIN', `--password=${password}`], { cwd: root, env, stdio: 'ignore' });
    execFileSync('php', ['scripts/create-admin.php', `--email=${bEmail}`, '--name=Админ Б', '--roles=SUPER_ADMIN', `--password=${password}`], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));

    const jar = {};
    const request = async (method, route, as, body, extra = {}) => {
      const r = await fetch(base + '/api/v1' + route, { method, headers: {
        'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...extra, ...(as && jar[as] ? { Cookie: jar[as] } : {}) },
        body: body ? JSON.stringify(body) : undefined });
      const cookie = r.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null), cache: r.headers.get('cache-control') };
    };
    const change = (as, id, action, hash) => request('POST', `/rita/versions/${id}/change`, as, { action, expectedHash: hash });
    const list = async (as) => (await request('GET', '/rita/versions', as)).body.versions;
    const one = async (as, id) => (await list(as)).find((v) => v.id === id);
    const create = async (name) => {
      const r = await request('POST', '/rita/versions', 'a', { kind: 'algorithm', name, label: '1.0.0', state: 'draft', source: 'Rita/brain/knowledge/registry/RitaVersions.php' });
      assert.equal(r.status, 201, JSON.stringify(r.body));
      assert.equal(r.body.version.state, 'draft');
      assert.match(r.body.version.hash, /^[a-f0-9]{64}$/);
      return r.body.version;
    };
    const changes = async (as, id) => (await request('GET', `/rita/versions/${id}/log`, as)).body.log.filter((e) => e.action === 'change');

    // Только администратору.
    await request('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-${stamp}@mir.test`, password: 'Rita-test-123!' });
    assert.equal((await request('GET', '/rita/versions', 'vera')).status, 403);
    assert.equal((await request('POST', '/rita/versions/ver-anything-01/change', 'vera', { action: 'activate', expectedHash: 'a'.repeat(64) })).status, 403);
    await request('POST', '/auth/login', 'a', { email: aEmail, password });
    await request('POST', '/auth/login', 'b', { email: bEmail, password });

    // 1. Две правки одной версии: первый администратор успел, второй получил 409 без записи.
    const v = await create('concurrent-edit');
    const loadedA = await one('a', v.id), loadedB = await one('b', v.id);
    assert.equal(loadedA.hash, v.hash);
    assert.equal(loadedB.hash, v.hash, 'оба администратора видят одну и ту же версию');

    const first = await change('a', v.id, 'activate', loadedA.hash);
    assert.equal(first.status, 200, JSON.stringify(first.body));
    assert.equal(first.cache, 'no-store');
    assert.equal(first.body.applied, true);
    assert.equal(first.body.previousHash, v.hash);
    assert.equal(first.body.version.state, 'active');
    assert.notEqual(first.body.version.hash, v.hash);

    const conflict = await change('b', v.id, 'retire', loadedB.hash);
    assert.equal(conflict.status, 409, JSON.stringify(conflict.body));
    assert.equal(conflict.body.code, 'VERSION_CONFLICT');
    assert.match(conflict.body.message, /другой администратор/);
    assert.match(conflict.body.message, /не применено/);
    assert.equal(conflict.body.details.expectedHash, v.hash);
    assert.equal(conflict.body.details.current.hash, first.body.version.hash, 'в конфликте видна актуальная версия');
    assert.equal(conflict.body.details.current.state, 'active');

    const afterConflict = await one('a', v.id);
    assert.equal(afterConflict.state, 'active', 'успешная правка первого администратора не потеряна');
    assert.equal(afterConflict.hash, first.body.version.hash);
    let log = await changes('a', v.id);
    assert.equal(log.length, 1, 'конфликтующий запрос не оставил строку журнала');
    assert.equal(log[0].detail.to, 'active');

    // 2. Повтор после перезагрузки: второй администратор перечитывает список и меняет уже актуальную версию.
    const reloadedB = await one('b', v.id);
    assert.equal(reloadedB.hash, first.body.version.hash);
    assert.equal(reloadedB.state, 'active');
    const retry = await change('b', v.id, 'retire', reloadedB.hash);
    assert.equal(retry.status, 200, JSON.stringify(retry.body));
    assert.equal(retry.body.version.state, 'retired');
    assert.equal(retry.body.previousHash, reloadedB.hash);
    assert.notEqual(retry.body.version.hash, reloadedB.hash);
    log = await changes('a', v.id);
    assert.equal(log.length, 2, 'обе успешные правки в журнале');
    assert.equal(new Set(log.map((e) => e.author)).size, 2, 'авторы разные — из RequestContext');
    assert.deepEqual(log.map((e) => e.detail.to).sort(), ['active', 'retired']);

    // 3. Одновременные запросы с одним hash: ровно один успех и один конфликт, чужая работа цела.
    const race = await create('concurrent-race');
    const [raceA, raceB] = await Promise.all([
      change('a', race.id, 'activate', race.hash),
      change('b', race.id, 'retire', race.hash),
    ]);
    assert.equal([raceA, raceB].filter((r) => r.status === 200).length, 1, 'одновременно применяется ровно одна правка');
    assert.equal([raceA, raceB].filter((r) => r.status === 409).length, 1, 'вторая правка получает конфликт');
    const winner = raceA.status === 200 ? raceA : raceB;
    const loser = raceA.status === 409 ? raceA : raceB;
    const loserWho = loser === raceA ? 'a' : 'b';
    const loserAction = loser === raceA ? 'activate' : 'retire';
    assert.equal(loser.body.code, 'VERSION_CONFLICT');
    assert.equal(loser.body.details.current.hash, winner.body.version.hash);
    const afterRace = await one('a', race.id);
    assert.equal(afterRace.hash, winner.body.version.hash, 'в реестре осталась ровно работа победителя');
    assert.equal(afterRace.state, winner.body.version.state);
    const raceReload = await one(loserWho, race.id);
    const raceRetry = await change(loserWho, race.id, loserAction, raceReload.hash);
    assert.equal(raceRetry.status, 200, JSON.stringify(raceRetry.body));
    assert.equal((await changes('a', race.id)).length, 2);

    // 4. Тот же контракт через заголовок If-Match (weak-тег и кавычки допускаются).
    const headerVersion = await create('concurrent-header');
    const byHeader = await request('POST', `/rita/versions/${headerVersion.id}/change`, 'a', { action: 'activate' }, { 'If-Match': `"${headerVersion.hash}"` });
    assert.equal(byHeader.status, 200, JSON.stringify(byHeader.body));
    assert.equal(byHeader.body.version.state, 'active');
    const staleHeader = await request('POST', `/rita/versions/${headerVersion.id}/change`, 'b', { action: 'retire' }, { 'If-Match': headerVersion.hash });
    assert.equal(staleHeader.status, 409);
    assert.equal(staleHeader.body.code, 'VERSION_CONFLICT');
    const freshHeader = await request('POST', `/rita/versions/${headerVersion.id}/change`, 'b', { action: 'retire' }, { 'If-Match': `W/"${byHeader.body.version.hash}"` });
    assert.equal(freshHeader.status, 200, JSON.stringify(freshHeader.body));
    assert.equal(freshHeader.body.version.state, 'retired');

    // 5. Негативные входы: без подтверждения и с мусором правка не проходит; неизвестной версии нет.
    const guarded = await create('concurrent-guard');
    const noHash = await request('POST', `/rita/versions/${guarded.id}/change`, 'a', { action: 'activate' });
    assert.equal(noHash.status, 422, JSON.stringify(noHash.body));
    assert.match(noHash.body.message, /expectedHash/);
    assert.equal((await one('a', guarded.id)).state, 'draft', 'без подтверждения версия не изменилась');
    const badHash = await change('a', guarded.id, 'activate', 'not-a-hash');
    assert.equal(badHash.status, 422);
    assert.equal((await change('a', 'ver-missing-0001', 'activate', 'a'.repeat(64))).status, 404);
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
