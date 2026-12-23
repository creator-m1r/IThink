// Готовность реестра алгоритмов и настроек (Rita/brain/knowledge/registry/RitaHealth.php): настоящий PHP-сервер и SQLite.
// Проверяем три состояния — healthy, degraded и unavailable, — что при недоступном хранилище ответ не бывает
// healthy, что проверка подключена к общему /health/ready и что данные реестра не попадают в публичную сводку.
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
const issueCodes = (body) => (body?.checks?.activeVersion?.issues ?? []).map((i) => i.code);

test('готовность реестра: healthy, degraded и unavailable', { timeout: 180000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-health-'));
  const dbPath = path.join(temp, 'mir.sqlite');
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: dbPath };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const adminEmail = `admin-health-${Date.now()}@mir.test`, adminPassword = 'Admin-rita-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));
    const jar = {};
    const call = async (method, route, as, body, headers = {}) => {
      const url = route.startsWith('/health') || route.startsWith('/api/') ? base + route : base + '/api/v1' + route;
      const r = await fetch(url, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}), ...headers }, body: body !== undefined ? JSON.stringify(body) : undefined });
      const cookie = r.headers.get('set-cookie'); if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      const text = await r.text();
      return { status: r.status, text, body: text ? JSON.parse(text) : null, cache: r.headers.get('cache-control'), apiVersion: r.headers.get('x-rita-api-version') };
    };
    const health = (as = 'admin', headers = {}) => call('GET', '/rita/registry/health', as, undefined, headers);

    // Только администратору с областью просмотра: сводка не отдаётся гостю и обычному человеку.
    assert.equal((await health(null)).status, 403, 'гость не видит готовность реестра');
    await call('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    assert.equal((await health('vera')).status, 403, 'обычный человек не видит готовность реестра');
    await call('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });

    // Маршрут описан в контракте API: поля и статус отказа видны клиенту и поддержке.
    const api = await call('GET', '/rita/api', 'admin');
    assert.equal(api.status, 200);
    const route = api.body.routes.find((r) => r.method === 'GET' && r.path === '/rita/registry/health');
    assert.ok(route, 'маршрут здоровья описан в контракте');
    assert.deepEqual(route.fields, ['format', 'status', 'healthy', 'ready', 'at', 'checks', 'counts']);
    assert.ok(route.statuses.includes(503), '503 при недоступном хранилище описан');

    // Пустой реестр: хранилище доступно, но действующей версии нет — degraded, а не healthy и не отказ.
    const empty = await health();
    assert.equal(empty.status, 200, JSON.stringify(empty.body));
    assert.equal(empty.cache, 'no-store');
    assert.equal(empty.body.format, 'rita-registry-health/1');
    assert.equal(empty.body.status, 'degraded');
    assert.equal(empty.body.healthy, false);
    assert.equal(empty.body.ready, true);
    assert.equal(empty.body.checks.storage.ok, true);
    assert.equal(empty.body.checks.storage.driver, 'sqlite');
    assert.equal(empty.body.checks.activeVersion.ok, false);
    assert.equal(empty.body.counts.active, 0);
    assert.deepEqual(issueCodes(empty.body), ['no-active-version']);

    // Общий /health/ready видит реестр и не скрывает degraded; сводка без имён и hash.
    const readyDegraded = await call('GET', '/health/ready');
    assert.equal(readyDegraded.status, 200, JSON.stringify(readyDegraded.body));
    assert.equal(readyDegraded.body.checks.rita_registry.status, 'degraded');
    assert.equal(readyDegraded.body.checks.rita_registry.ok, true, 'degraded не блокирует общую готовность');

    const secret = 'ghp_' + 'B'.repeat(24);
    const create = async (kind, name, label, hash) => {
      const r = await call('POST', '/rita/versions', 'admin', { kind, name, label, state: 'active', hash, source: `token=${secret} path=/Users/alice/.ssh/id_rsa` });
      assert.equal(r.status, 201, `${kind}:${name}@${label} — ${JSON.stringify(r.body)}`);
      return r.body.version;
    };

    // Здоровая активная версия: hash нужного вида, вид и номер допустимы.
    const active = await create('algorithm', 'health-load', '1.0.0', 'deadbeef');
    const healthy = await health();
    assert.equal(healthy.status, 200);
    assert.equal(healthy.body.status, 'healthy');
    assert.equal(healthy.body.healthy, true);
    assert.equal(healthy.body.ready, true);
    assert.equal(healthy.body.checks.activeVersion.ok, true);
    assert.equal(healthy.body.checks.activeVersion.active, 1);
    assert.equal(healthy.body.checks.activeVersion.valid, 1);
    assert.deepEqual(healthy.body.checks.activeVersion.issues, []);
    assert.equal(healthy.body.counts.active, 1);
    assert.equal(healthy.body.counts.valid, 1);
    assert.match(healthy.body.at, /^\d{4}-\d{2}-\d{2}T/);
    assert.ok(!healthy.text.includes(secret), 'секрет из source не попал в готовность');
    assert.ok(!healthy.text.includes('/Users/alice'), 'абсолютный путь не попал в готовность');

    // Версия 2 только дополняет ответ, не меняя состояние готовности.
    const v2 = await call('GET', '/api/v2/rita/registry/health', 'admin');
    assert.equal(v2.status, 200);
    assert.equal(v2.apiVersion, '2');
    assert.equal(v2.body.apiVersion, '2');
    assert.equal(v2.body.status, 'healthy');

    // Испорченный hash действующей версии — integrity нарушена, это degraded с точной причиной.
    const sql = (statement) => execFileSync('php', ['-r', `$p = new PDO('sqlite:${dbPath.replace(/'/g, "\\'")}'); $p->exec(${JSON.stringify(statement)});`], { cwd: root, env, stdio: 'ignore' });
    sql(`UPDATE rita_version SET hash = 'not-a-hash' WHERE id = '${active.id}'`);
    const brokenHash = await health();
    assert.equal(brokenHash.status, 200);
    assert.equal(brokenHash.body.status, 'degraded');
    assert.equal(brokenHash.body.counts.active, 1);
    assert.equal(brokenHash.body.counts.valid, 0);
    assert.deepEqual(issueCodes(brokenHash.body), ['hash-invalid']);
    sql(`UPDATE rita_version SET hash = 'deadbeef' WHERE id = '${active.id}'`);
    assert.equal((await health()).body.status, 'healthy');

    // Две действующие версии одного алгоритма — неоднозначность: degraded, обе записи видны в причинах.
    const duplicate = await create('algorithm', 'health-load', '1.1.0', 'cafebabe');
    const degraded = await health();
    assert.equal(degraded.status, 200, JSON.stringify(degraded.body));
    assert.equal(degraded.body.status, 'degraded');
    assert.equal(degraded.body.healthy, false);
    assert.equal(degraded.body.ready, true);
    assert.equal(degraded.body.checks.storage.ok, true);
    assert.equal(degraded.body.checks.activeVersion.ok, false);
    assert.equal(degraded.body.counts.active, 2);
    assert.equal(degraded.body.counts.valid, 1, 'повтор действующей версии не считается целым');
    assert.deepEqual(issueCodes(degraded.body), ['duplicate-active']);
    assert.equal(degraded.body.checks.activeVersion.issues[0].id, duplicate.id);

    // Убрали неоднозначность — снова healthy.
    const retired = await call('POST', `/rita/versions/${duplicate.id}/change`, 'admin', { action: 'retire', expectedHash: duplicate.hash });
    assert.equal(retired.status, 200, JSON.stringify(retired.body));
    assert.equal((await health()).body.status, 'healthy');

    // Критичная открытая связь в отсутствующую версию — целостность активной версии нарушена.
    const link = await call('POST', '/rita/version-links', 'admin', {
      from: active.id, to: 'ver-20000101000000-ffffffff', kind: 'depends', critical: true, state: 'open',
    });
    assert.equal(link.status, 201, JSON.stringify(link.body));
    const dangling = await health();
    assert.equal(dangling.status, 200);
    assert.equal(dangling.body.status, 'degraded');
    assert.ok(issueCodes(dangling.body).includes('critical-link-missing'), JSON.stringify(dangling.body));
    // Закрыли связь — снова healthy.
    assert.equal((await call('PUT', `/rita/version-links/${link.body.link.id}`, 'admin', { state: 'closed' })).status, 200);
    assert.equal((await health()).body.status, 'healthy');

    // Хранилище пропало: ответ не healthy, а unavailable с 503. Перед этим состояние было здоровым.
    execFileSync('php', ['-r', `$p = new PDO('sqlite:${dbPath.replace(/'/g, "\\'")}'); $p->exec('DROP TABLE rita_version');`], { cwd: root, env, stdio: 'ignore' });
    const unavailable = await health();
    assert.equal(unavailable.status, 503, JSON.stringify(unavailable.body));
    assert.equal(unavailable.body.status, 'unavailable');
    assert.equal(unavailable.body.healthy, false);
    assert.equal(unavailable.body.ready, false);
    assert.equal(unavailable.body.checks.storage.ok, false);
    assert.equal(unavailable.body.checks.storage.error, 'unavailable');
    assert.equal(unavailable.body.checks.activeVersion.ok, false);
    assert.equal(unavailable.body.checks.activeVersion.error, 'storage-unavailable');
    assert.ok(!unavailable.text.includes('deadbeef'), 'при отказе не выдаются данные реестра');

    // Общая готовность тоже честно краснеет: реестр недоступен.
    const readyDown = await call('GET', '/health/ready');
    assert.equal(readyDown.status, 503, JSON.stringify(readyDown.body));
    assert.equal(readyDown.body.status, 'not_ready');
    assert.equal(readyDown.body.checks.rita_registry.status, 'unavailable');
    assert.equal(readyDown.body.checks.rita_registry.ok, false);
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
