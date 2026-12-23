// Таксономия ошибок админ-панели Риты (Rita/brain/infra/RitaErrors.php): единый набор кодов, HTTP-статусов и
// русских объяснений. Проверяем настоящим PHP-сервером и SQLite, что четыре разных сбоя дают четыре разных кода и
// сообщения, а старый путь «валидный идентификатор, но записи нет» остаётся 404 NOT_FOUND.
//
//   невалидный id      → 422 INVALID_ID
//   конфликт версии    → 409 VERSION_CONFLICT
//   запрет прав        → 403 PERMISSION_DENIED
//   недоступная БД     → 503 DATABASE_UNAVAILABLE
//
// Отдельный сервер с MySQL на закрытом порту нужен, чтобы недоступность базы была настоящей, а не подставленной.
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
const cyrillic = (text) => typeof text === 'string' && /[А-Яа-яЁё]/.test(text);

async function startServer(env) {
  const port = await freePort();
  const base = `http://127.0.0.1:${port}`;
  const server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
  for (let n = 0; n < 120 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) {
    await new Promise((r) => setTimeout(r, 50));
  }
  return { server, base };
}

test('ошибки реестра: разные коды и понятные русские сообщения', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-errors-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let main;
  let broken;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const stamp = Date.now();
    const password = 'Admin-rita-123!';
    const accounts = {
      admin: `errors-admin-${stamp}@mir.test`,
      director: `errors-director-${stamp}@mir.test`,
    };
    execFileSync('php', ['scripts/create-admin.php', `--email=${accounts.admin}`, '--name=Администратор', '--roles=ADMIN', `--password=${password}`], { cwd: root, env, stdio: 'ignore' });
    execFileSync('php', ['scripts/create-admin.php', `--email=${accounts.director}`, '--name=Руководитель Центра', '--roles=CENTER_DIRECTOR', `--password=${password}`], { cwd: root, env, stdio: 'ignore' });

    main = await startServer(env);
    const jar = {};
    const request = async (method, route, as, body) => {
      const r = await fetch(main.base + '/api/v1' + route, { method, headers: {
        'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) },
        body: body ? JSON.stringify(body) : undefined });
      const cookie = r.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null) };
    };

    await request('POST', '/auth/login', 'admin', { email: accounts.admin, password });
    await request('POST', '/auth/login', 'director', { email: accounts.director, password });

    // 1. Невалидный id в пути — 422 INVALID_ID, а не «маршрут не найден».
    const badId = await request('GET', '/rita/versions/ver-%40%40/impact', 'admin');
    assert.equal(badId.status, 422, JSON.stringify(badId.body));
    assert.equal(badId.body.code, 'INVALID_ID');
    assert.ok(cyrillic(badId.body.message), 'сообщение по-русски');
    assert.equal(badId.body.details.resource, 'versions');

    // Совместимость: идентификатор правильной формы, но записи нет — по-прежнему 404 NOT_FOUND.
    const missing = await request('GET', '/rita/versions/ver-does-not-exist-01/impact', 'admin');
    assert.equal(missing.status, 404);
    assert.equal(missing.body.code, 'NOT_FOUND', 'валидный id без записи — отдельный код, не INVALID_ID');

    // 2. Конфликт: подтверждён другой hash — 409 VERSION_CONFLICT, версия не изменена.
    const created = await request('POST', '/rita/versions', 'admin', {
      kind: 'algorithm', name: `errors-conflict-${stamp}`, label: '1.0.0', state: 'draft', source: 'Rita/brain/knowledge/registry/RitaVersions.php' });
    assert.equal(created.status, 201, JSON.stringify(created.body));
    const version = created.body.version;
    const conflict = await request('POST', `/rita/versions/${version.id}/change`, 'admin', { action: 'activate', expectedHash: 'b'.repeat(64) });
    assert.equal(conflict.status, 409, JSON.stringify(conflict.body));
    assert.equal(conflict.body.code, 'VERSION_CONFLICT');
    assert.ok(cyrillic(conflict.body.message));
    assert.equal(conflict.body.details.expectedHash, 'b'.repeat(64));
    assert.equal(conflict.body.details.current.hash, version.hash, 'показана актуальная версия');

    // 3. Запрет прав: руководитель Центра без области activate — 403 PERMISSION_DENIED.
    const denied = await request('POST', `/rita/versions/${version.id}/change`, 'director', { action: 'activate', expectedHash: version.hash });
    assert.equal(denied.status, 403, JSON.stringify(denied.body));
    assert.equal(denied.body.code, 'PERMISSION_DENIED');
    assert.ok(cyrillic(denied.body.message));
    assert.equal(denied.body.details.required, 'activate');

    // Коды и сообщения четырёх разных сбоев не совпадают.
    const conflictCode = conflict.body.code;
    const deniedCode = denied.body.code;
    const badIdCode = badId.body.code;

    // 4. Недоступная база — 503 DATABASE_UNAVAILABLE на отдельном сервере с мёртвым MySQL.
    const deadPort = await freePort();
    broken = await startServer({ ...env, MIR_DB_DRIVER: 'mysql', MIR_DB_HOST: '127.0.0.1', MIR_DB_PORT: String(deadPort), MIR_DB_NAME: 'mir', MIR_DB_USER: 'mir', MIR_DB_PASSWORD: 'x', MIR_AUTO_MIGRATE: '0' });
    const dbDown = await fetch(broken.base + '/api/v1/rita/versions', { headers: { 'X-Requested-With': 'MIRApi' } });
    const dbDownBody = await dbDown.json().catch(() => null);
    assert.equal(dbDown.status, 503, JSON.stringify(dbDownBody));
    assert.equal(dbDownBody.code, 'DATABASE_UNAVAILABLE');
    assert.ok(cyrillic(dbDownBody.message), 'сообщение о недоступной базе по-русски');

    const codes = [badIdCode, conflictCode, deniedCode, dbDownBody.code];
    const messages = [badId.body.message, conflict.body.message, denied.body.message, dbDownBody.message];
    assert.equal(new Set(codes).size, 4, `четыре разных кода: ${codes.join(', ')}`);
    assert.equal(new Set(messages).size, 4, 'четыре разных сообщения');

    // 5. Тот же набор отдаётся администратору для расшифровки кодов.
    const catalog = await request('GET', '/rita/error-codes', 'admin');
    assert.equal(catalog.status, 200, JSON.stringify(catalog.body));
    assert.equal(catalog.body.format, 'rita-error-codes/1');
    const byCode = Object.fromEntries(catalog.body.codes.map((c) => [c.code, c]));
    for (const [code, status] of [['INVALID_ID', 422], ['VERSION_CONFLICT', 409], ['PERMISSION_DENIED', 403], ['DATABASE_UNAVAILABLE', 503]]) {
      assert.ok(byCode[code], `в наборе есть ${code}`);
      assert.equal(byCode[code].status, status, `${code}: статус`);
      assert.ok(cyrillic(byCode[code].title), `${code}: русское название`);
      assert.ok(cyrillic(byCode[code].message), `${code}: русское объяснение`);
      assert.ok(cyrillic(byCode[code].hint), `${code}: русская подсказка`);
    }
    assert.equal((await request('GET', '/rita/error-codes', 'guest')).status, 403, 'набор кодов — администратору');
  } finally {
    if (main) main.server.kill('SIGTERM');
    if (broken) broken.server.kill('SIGTERM');
    rmSync(temp, { recursive: true, force: true });
  }
});
