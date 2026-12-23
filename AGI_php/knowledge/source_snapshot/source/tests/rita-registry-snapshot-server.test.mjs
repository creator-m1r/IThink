// Снимок реестра для зеркала (Rita/brain/infra/RitaSnapshot.php): настоящий PHP-сервер и SQLite. Проверяем состав
// снимка (алгоритмы, их версии и hash), независимый пересчёт hash, стабильность при неизменном реестре,
// обнаружение изменения после активации и создания версии, ETag/304 и то, что свободный текст с секретами в
// снимок не копируется. Права — только администратору.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { createHash } from 'node:crypto';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };
const sha256 = (text) => createHash('sha256').update(text).digest('hex');
const versionFields = (v) => ({ id: v.id, label: v.label, state: v.state, hash: v.hash, at: v.at, updatedAt: v.updatedAt });
const groupFields = (a) => ({ kind: a.kind, name: a.name, versions: a.versions.map(versionFields) });
const groupsCanonical = (doc) => JSON.stringify({ schemaVersion: doc.schemaVersion, algorithms: doc.algorithms.map((a) => ({ ...groupFields(a), hash: a.hash })) });

const startServer = async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-snapshot-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
  const adminEmail = `admin-snapshot-${Date.now()}@mir.test`, adminPassword = 'Admin-rita-123!';
  execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
  const port = await freePort(); const base = `http://127.0.0.1:${port}`;
  const server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
  for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));
  const jar = {};
  const call = async (method, route, as, body, headers = {}) => {
    const url = route.startsWith('/api/') ? base + route : base + '/api/v1' + route;
    const r = await fetch(url, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}), ...headers }, body: body !== undefined ? JSON.stringify(body) : undefined });
    const cookie = r.headers.get('set-cookie'); if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
    const text = await r.text();
    return {
      status: r.status, text, body: text ? JSON.parse(text) : null,
      etag: r.headers.get('etag'), hashHeader: r.headers.get('x-rita-snapshot-hash'),
      cache: r.headers.get('cache-control'), disposition: r.headers.get('content-disposition'),
      apiVersion: r.headers.get('x-rita-api-version'),
    };
  };
  const login = () => call('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });
  return { temp, server, call, login };
};

test('снимок реестра: состав, стабильность, обнаружение изменения, без секретов', { timeout: 180000 }, async () => {
  const srv = await startServer();
  try {
    // Снимок — только администратору с областью просмотра.
    assert.equal((await srv.call('GET', '/rita/registry/snapshot')).status, 403, 'гость не получает реестр');
    await srv.call('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    assert.equal((await srv.call('GET', '/rita/registry/snapshot', 'vera')).status, 403, 'обычный человек не получает реестр');
    await srv.login();

    const create = async (kind, name, label, source = 'Rita/brain/infra/RitaSnapshot.php') => {
      const r = await srv.call('POST', '/rita/versions', 'admin', { kind, name, label, state: 'draft', source });
      assert.equal(r.status, 201, `${kind}:${name}@${label} — ${JSON.stringify(r.body)}`);
      return r.body.version;
    };

    // Секрет в свободном поле source не должен попасть в снимок ни в каком виде.
    const secret = 'ghp_' + 'A'.repeat(24);
    const a1 = await create('algorithm', 'snapshot-load', '1.0.0', `token=${secret} path=/Users/alice/.ssh/id_rsa`);
    const a2 = await create('algorithm', 'snapshot-load', '1.10.0');
    const setting = await create('setting', 'snapshot-safety', '2.0.0');

    const first = await srv.call('GET', '/rita/registry/snapshot', 'admin');
    assert.equal(first.status, 200, JSON.stringify(first.body));
    assert.match(first.cache ?? '', /no-cache/, 'снимок можно перепроверять по ETag');
    assert.equal(first.disposition, 'attachment; filename="rita-snapshot.json"');
    assert.match(first.etag ?? '', /^"sha256-[a-f0-9]{64}"$/);
    assert.equal(first.hashHeader, first.body.hash, 'hash виден и в заголовке');
    const doc = first.body;

    // Состав: версионированный документ, настоящие алгоритмы и настройки сгруппированы по виду и имени.
    assert.equal(doc.format, 'rita-registry-snapshot/1');
    assert.equal(doc.schemaVersion, 1);
    assert.equal(doc.source, 'registry');
    assert.match(doc.snapshotVersion, /^[a-f0-9]{12}$/);
    assert.equal(doc.snapshotVersion, doc.hash.slice(0, 12));
    assert.deepEqual(doc.counts, { algorithms: 2, versions: 3, active: 0 });
    assert.deepEqual(doc.algorithms.map((a) => `${a.kind}:${a.name}`), ['algorithm:snapshot-load', 'setting:snapshot-safety']);
    const load = doc.algorithms.find((a) => a.name === 'snapshot-load');
    assert.deepEqual(load.versions.map((v) => v.id), [a1.id, a2.id], 'версии идут в естественном порядке номеров');
    assert.deepEqual(load.versions.map((v) => v.label), ['1.0.0', '1.10.0']);
    assert.equal(load.versions[0].hash, a1.hash, 'в снимке настоящий hash версии');
    assert.equal(load.versions[0].state, 'draft');
    assert.equal(doc.algorithms.find((a) => a.name === 'snapshot-safety').versions[0].id, setting.id);

    // В записях нет свободного текста: только то, что нужно зеркалу.
    for (const group of doc.algorithms) assert.deepEqual(Object.keys(group).sort(), ['hash', 'kind', 'name', 'versions']);
    for (const group of doc.algorithms) for (const version of group.versions) {
      assert.deepEqual(Object.keys(version).sort(), ['at', 'hash', 'id', 'label', 'state', 'updatedAt']);
    }
    assert.ok(!first.text.includes(secret), 'токен из source не попал в снимок');
    assert.ok(!first.text.includes('/Users/alice'), 'абсолютный путь не попал в снимок');
    assert.ok(!first.text.includes('alice'), 'имя владельца пути не попал в снимок');

    // Hash снимка — sha256 канонического содержимого; hash группы — sha256 её устойчивых полей.
    assert.equal(doc.hash, sha256(groupsCanonical(doc)), 'hash снимка совпадает с ручным расчётом');
    // Hash группы считается по её виду, имени и версиям — без подстановок и времени.
    for (const group of doc.algorithms) {
      const canonical = JSON.stringify({ kind: group.kind, name: group.name, versions: group.versions.map(versionFields) });
      assert.equal(group.hash, sha256(canonical));
    }

    // Стабильность: при неизменном реестре документ и ETag те же байт в байт.
    const second = await srv.call('GET', '/rita/registry/snapshot', 'admin');
    assert.deepEqual(second.body, doc, 'повторный снимок без изменений совпадает');
    assert.equal(second.etag, first.etag);

    // If-None-Match: совпавший ETag — 304 без тела, поэтому зеркало не забирает тот же файл снова.
    const cached = await srv.call('GET', '/rita/registry/snapshot', 'admin', undefined, { 'If-None-Match': first.etag });
    assert.equal(cached.status, 304, JSON.stringify(cached.body));
    assert.equal(cached.text, '', 'у 304 нет тела');
    assert.equal(cached.etag, first.etag);

    // Версия 2 не обёртывает снимок: файл и hash не зависят от версии API.
    const v2 = await srv.call('GET', '/api/v2/rita/registry/snapshot', 'admin');
    assert.equal(v2.status, 200, JSON.stringify(v2.body));
    assert.equal(v2.apiVersion, '2');
    assert.ok(!('apiVersion' in v2.body) && !('page' in v2.body), 'снимок не получает добавок версии API');
    assert.deepEqual(v2.body, doc);

    // Обнаружение изменения: активация меняет состояние, hash версии, hash снимка и ETag.
    const activated = await srv.call('POST', `/rita/versions/${a2.id}/change`, 'admin', { action: 'activate', expectedHash: a2.hash });
    assert.equal(activated.status, 200, JSON.stringify(activated.body));
    const changed = await srv.call('GET', '/rita/registry/snapshot', 'admin');
    assert.notEqual(changed.body.hash, doc.hash, 'hash снимка изменился');
    assert.notEqual(changed.body.snapshotVersion, doc.snapshotVersion);
    assert.notEqual(changed.etag, first.etag, 'ETag изменился');
    assert.equal(changed.body.counts.active, 1);
    const changedLoad = changed.body.algorithms.find((a) => a.name === 'snapshot-load');
    assert.equal(changedLoad.versions.find((v) => v.id === a2.id).state, 'active');
    assert.notEqual(changedLoad.hash, load.hash, 'hash группы изменился');
    assert.equal(changed.body.hash, sha256(groupsCanonical(changed.body)), 'hash нового снимка тоже верен');

    // Старый ETag больше не подходит, новый — отдаёт 304.
    assert.equal((await srv.call('GET', '/rita/registry/snapshot', 'admin', undefined, { 'If-None-Match': first.etag })).status, 200, 'устаревший ETag — свежий снимок');
    assert.equal((await srv.call('GET', '/rita/registry/snapshot', 'admin', undefined, { 'If-None-Match': changed.etag })).status, 304);

    // Новая версия тоже обнаруживается; порядок номеров остаётся естественным.
    const a3 = await create('algorithm', 'snapshot-load', '1.2.0');
    const added = await srv.call('GET', '/rita/registry/snapshot', 'admin');
    assert.notEqual(added.body.hash, changed.body.hash, 'появление версии изменило hash');
    assert.equal(added.body.counts.versions, 4);
    assert.deepEqual(added.body.algorithms.find((a) => a.name === 'snapshot-load').versions.map((v) => v.label), ['1.0.0', '1.2.0', '1.10.0']);
    assert.equal(added.body.algorithms.find((a) => a.name === 'snapshot-load').versions[1].id, a3.id);
  } finally {
    srv.server?.kill();
    rmSync(srv.temp, { recursive: true, force: true });
  }
});
