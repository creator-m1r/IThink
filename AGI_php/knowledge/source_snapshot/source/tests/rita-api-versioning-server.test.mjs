// Версионирование API реестра Риты (Rita/brain/api/RitaApi.php, RitaEngineRouter.php): версия в адресе и заголовке,
// добавки версии 2 рядом со старыми полями, прежние коды ошибок и файлы выгрузок. Проверяем настоящим PHP-сервером
// и SQLite: старый вызов /api/v1/rita/versions продолжает отдавать те же поля, новый /api/v2/rita/versions
// добавляет apiVersion и page, не меняя ни одного старого значения. Неподдерживаемая версия — 406.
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

test('API реестра: старый и новый вызовы совместимы, поле добавлено рядом, коды не изменились', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-api-versioning-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const adminEmail = `admin-api-${Date.now()}@mir.test`, adminPassword = 'Admin-rita-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });

    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 120 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));

    const jar = {};
    const call = async (method, fullPath, as, body, extraHeaders = {}) => {
      const r = await fetch(base + fullPath, { method, headers: {
        'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi',
        ...(as && jar[as] ? { Cookie: jar[as] } : {}), ...extraHeaders,
      }, body: body ? JSON.stringify(body) : undefined });
      const cookie = r.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return {
        status: r.status,
        body: await r.json().catch(() => null),
        apiVersion: r.headers.get('x-rita-api-version'),
        current: r.headers.get('x-rita-api-current'),
        cache: r.headers.get('cache-control'),
      };
    };

    await call('POST', '/api/v1/auth/login', 'admin', { email: adminEmail, password: adminPassword });

    const stamp = Date.now();
    const created = [];
    for (let i = 0; i < 3; i++) {
      const r = await call('POST', '/api/v1/rita/versions', 'admin', {
        kind: 'algorithm', name: `api-versioning-${stamp}-${i}`, label: `1.0.${i}`, state: 'draft', source: 'Rita/brain/api/RitaApi.php' });
      assert.equal(r.status, 201, JSON.stringify(r.body));
      created.push(r.body.version.id);
    }

    // Ручной расчёт страницы: полный список — 3 записи, страница по 2.
    const full = await call('GET', '/api/v1/rita/versions?limit=1000', 'admin');
    assert.equal(full.status, 200, JSON.stringify(full.body));
    const ids = full.body.versions.map((v) => v.id);
    assert.equal(ids.length, 3, 'в свежем реестре только созданные версии');
    assert.deepEqual([...ids].sort(), [...created].sort(), 'полный список совпадает с созданными');

    // 1. Старый вызов: те же поля, версия 1 в заголовке, добавок версии 2 нет.
    const v1p1 = await call('GET', '/api/v1/rita/versions?limit=2&offset=0', 'admin');
    assert.equal(v1p1.status, 200, JSON.stringify(v1p1.body));
    assert.equal(v1p1.apiVersion, '1', 'старый адрес — версия 1');
    assert.equal(v1p1.current, '2');
    assert.equal(v1p1.cache, 'no-store');
    assert.deepEqual(Object.keys(v1p1.body).sort(), ['count', 'format', 'limit', 'offset', 'total', 'versions'],
      'состав полей версии 1 не изменился');
    assert.equal(v1p1.body.format, 'rita-versions/1');
    assert.equal(v1p1.body.total, 3);
    assert.equal(v1p1.body.count, 2);
    assert.equal(v1p1.body.limit, 2);
    assert.equal(v1p1.body.offset, 0);
    assert.deepEqual(v1p1.body.versions.map((v) => v.id), ids.slice(0, 2), 'страница 1 совпадает с полным списком');

    const v1p2 = await call('GET', '/api/v1/rita/versions?limit=2&offset=2', 'admin');
    assert.equal(v1p2.status, 200);
    assert.deepEqual(v1p2.body.versions.map((v) => v.id), ids.slice(2), 'страница 2 совпадает с полным списком');
    assert.ok(!('apiVersion' in v1p1.body) && !('page' in v1p1.body), 'версия 1 не получает новых полей');

    // 2. Новый вызов: старые поля байт в байт те же, рядом появляются apiVersion и page.
    const v2p1 = await call('GET', '/api/v2/rita/versions?limit=2&offset=0', 'admin');
    assert.equal(v2p1.status, 200, JSON.stringify(v2p1.body));
    assert.equal(v2p1.apiVersion, '2');
    assert.equal(v2p1.body.apiVersion, '2');
    assert.equal(v2p1.body.format, 'rita-versions/1', 'имя схемы format не меняется от версии API');
    for (const key of ['total', 'count', 'limit', 'offset']) {
      assert.deepEqual(v2p1.body[key], v1p1.body[key], `поле ${key} не изменилось`);
    }
    assert.deepEqual(v2p1.body.versions, v1p1.body.versions, 'записи версии не изменились');
    assert.deepEqual(v2p1.body.page, { hasMore: true, nextOffset: 2 }, 'page рассчитан вручную: 0 + 2 < 3');

    const v2p2 = await call('GET', '/api/v2/rita/versions?limit=2&offset=2', 'admin');
    assert.equal(v2p2.status, 200);
    assert.deepEqual(v2p2.body.versions, v1p2.body.versions, 'вторая страница тоже не изменилась');
    assert.deepEqual(v2p2.body.page, { hasMore: false, nextOffset: null }, 'последняя страница: 2 + 1 = 3');
    assert.deepEqual([...v2p1.body.versions, ...v2p2.body.versions].map((v) => v.id), ids, 'страницы не пересекаются');

    // 3. Версия заголовком на прежнем адресе: новый ответ на старый путь, без смены адреса.
    const byHeader = await call('GET', '/api/rita/versions?limit=2', 'admin', null, { 'X-Rita-Api-Version': '2' });
    assert.equal(byHeader.status, 200, JSON.stringify(byHeader.body));
    assert.equal(byHeader.apiVersion, '2');
    assert.equal(byHeader.body.apiVersion, '2');
    assert.deepEqual(byHeader.body.page, { hasMore: true, nextOffset: 2 });
    assert.deepEqual(byHeader.body.versions, v1p1.body.versions, 'прежние поля те же');

    // Без номера версии и заголовка старый адрес остаётся версией 1.
    const legacy = await call('GET', '/api/rita/versions?limit=2', 'admin');
    assert.equal(legacy.apiVersion, '1');
    assert.ok(!('apiVersion' in legacy.body), 'умолчание не навязывает новое поле');

    // 4. Коды ошибок не зависят от версии: испорченный id — 422 INVALID_ID, отсутствующая запись — 404 NOT_FOUND.
    const badV1 = await call('GET', '/api/v1/rita/versions/ver-%40%40/impact', 'admin');
    const badV2 = await call('GET', '/api/v2/rita/versions/ver-%40%40/impact', 'admin');
    assert.equal(badV1.status, 422);
    assert.equal(badV2.status, 422);
    assert.equal(badV1.body.code, 'INVALID_ID');
    assert.equal(badV2.body.code, 'INVALID_ID');
    assert.equal(badV2.body.details.resource, 'versions');
    const missV1 = await call('GET', '/api/v1/rita/versions/ver-does-not-exist-01/impact', 'admin');
    const missV2 = await call('GET', '/api/v2/rita/versions/ver-does-not-exist-01/impact', 'admin');
    assert.equal(missV1.status, 404);
    assert.equal(missV2.status, 404);
    assert.equal(missV1.body.code, 'NOT_FOUND');
    assert.equal(missV2.body.code, 'NOT_FOUND');

    // Права не ослаблены ни в одной версии.
    assert.equal((await call('GET', '/api/v1/rita/versions')).status, 403);
    assert.equal((await call('GET', '/api/v2/rita/versions')).status, 403);

    // 5. Описание контракта: версии, изменения, маршруты, поля и коды в одном ответе.
    const api = await call('GET', '/api/v2/rita/api', 'admin');
    assert.equal(api.status, 200, JSON.stringify(api.body));
    assert.equal(api.apiVersion, '2');
    assert.equal(api.body.format, 'rita-api/1');
    assert.equal(api.body.requestedVersion, '2');
    assert.equal(api.body.currentVersion, '2');
    assert.equal(api.body.defaultVersion, '1');
    assert.deepEqual(api.body.supported, ['1', '2']);
    assert.equal(api.body.compatibility, 'additive-only');
    const v2 = api.body.versions.find((v) => v.version === '2');
    assert.equal(v2.status, 'current');
    assert.ok(v2.changes.some((c) => c.field === 'page' && c.compatible === true), 'добавка page объявлена совместимой');
    const versionsRoute = api.body.routes.find((r) => r.method === 'GET' && r.path === '/rita/versions');
    assert.ok(versionsRoute, 'маршрут списка версий описан');
    assert.deepEqual(versionsRoute.fields, ['format', 'versions', 'total', 'count', 'limit', 'offset']);
    assert.ok(versionsRoute.statuses.includes(403) && versionsRoute.statuses.includes(422));
    const codes = Object.fromEntries(api.body.errors.map((e) => [e.code, e.status]));
    assert.equal(codes.NOT_FOUND, 404);
    assert.equal(codes.INVALID_ID, 422);
    assert.equal(codes.UNSUPPORTED_API_VERSION, 406);
    assert.deepEqual(api.body.fields.addedIn2, ['apiVersion', 'page']);
    assert.ok(api.body.policy.length >= 4, 'правила совместимости описаны');
    assert.equal((await call('GET', '/api/v1/rita/api', 'admin')).body.requestedVersion, '1');
    assert.equal((await call('GET', '/api/v2/rita/api', 'guest')).status, 403, 'описание — администратору');

    // Выгрузка реестра не обёртывается версией: те же записи и hash, поэтому импорт не разойдётся.
    const exportV1 = await call('GET', '/api/v1/rita/registry/export', 'admin');
    const exportV2 = await call('GET', '/api/v2/rita/registry/export', 'admin');
    assert.equal(exportV1.status, 200);
    assert.equal(exportV2.status, 200);
    assert.equal(exportV2.body.hash, exportV1.body.hash, 'hash выгрузки не зависит от версии API');
    assert.deepEqual(exportV2.body.versions, exportV1.body.versions);
    assert.deepEqual(exportV2.body.links, exportV1.body.links);
    assert.ok(!('apiVersion' in exportV2.body) && !('page' in exportV2.body), 'файл выгрузки остаётся прежним');

    // 6. Неподдерживаемая версия: понятный код и список доступных версий, ничего не исполняется.
    const unsupportedPath = await call('GET', '/api/v9/rita/versions', 'admin');
    assert.equal(unsupportedPath.status, 406, JSON.stringify(unsupportedPath.body));
    assert.equal(unsupportedPath.body.code, 'UNSUPPORTED_API_VERSION');
    assert.deepEqual(unsupportedPath.body.details.supported, ['1', '2']);
    assert.equal(unsupportedPath.body.details.requested, '9');
    const unsupportedHeader = await call('GET', '/api/rita/versions', 'admin', null, { 'X-Rita-Api-Version': '9' });
    assert.equal(unsupportedHeader.status, 406);
    assert.equal(unsupportedHeader.body.code, 'UNSUPPORTED_API_VERSION');
  } finally {
    if (server) server.kill('SIGTERM');
    rmSync(temp, { recursive: true, force: true });
  }
});
