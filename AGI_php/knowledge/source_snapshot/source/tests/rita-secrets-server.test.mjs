// Аудит секретов админ-панели Риты (Rita/brain/infra/RitaSecrets.php): настройки, manifest и журналы не отдают
// наружу ключи, пароли, токены и абсолютные пути сервера. Проверяем настоящий API и SQLite: секрет не попадает в
// список, журнал, аудит и выгрузки, а обычные значения (относительный путь, имя, версия) по-прежнему видны.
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
const php = (code, env = process.env) => execFileSync('php', ['-r', code], { cwd: root, env, encoding: 'utf8' });

test('маскирование: секреты и пути скрыты, обычные значения не тронуты', () => {
  const json = php(`require "Rita/brain/infra/RitaSecrets.php";
echo json_encode(RitaSecrets::mask([
  "password" => "hunter2",
  "api_key" => "sk-live-abcdefghijklmnop",
  "author" => "Иван",
  "source" => "Rita/brain/knowledge/registry/RitaVersions.php",
  "path" => "/Users/alice/.ssh/id_rsa",
  "note" => "token=abc123 доступ",
  "name" => "beam-check",
  "hash" => str_repeat("a", 64)
]), JSON_UNESCAPED_UNICODE);`);
  const v = JSON.parse(json);
  assert.equal(v.password, '***');
  assert.equal(v.api_key, '***');
  assert.equal(v.author, 'Иван', 'автор — обычное значение');
  assert.equal(v.source, 'Rita/brain/knowledge/registry/RitaVersions.php', 'относительный путь виден');
  assert.equal(v.name, 'beam-check');
  assert.equal(v.hash, 'a'.repeat(64), 'hash виден');
  assert.ok(!v.path.includes('alice') && !v.path.includes('/Users'), `абсолютный путь скрыт: ${v.path}`);
  assert.ok(v.path.endsWith('/id_rsa'));
  assert.ok(!v.note.includes('abc123'), 'токен не попал в заметку');
  assert.ok(v.note.startsWith('token=***'));
});

test('секреты не попадают в API, журнал и выгрузки, обычные значения видны', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-secrets-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  const db = (sql) => php('$pdo = new PDO("sqlite:" . getenv("MIR_DB_SQLITE_PATH")); echo (string)$pdo->query(' + JSON.stringify(sql) + ')->fetchColumn();', env);
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const adminEmail = `admin-secrets-${Date.now()}@mir.test`, adminPassword = 'Admin-rita-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));

    const jar = {};
    const request = async (method, route, as, body) => {
      const r = await fetch(base + '/api/v1' + route, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) }, body: body !== undefined ? JSON.stringify(body) : undefined });
      const cookie = r.headers.get('set-cookie'); if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null), cache: r.headers.get('cache-control'), headers: r.headers };
    };
    const login = () => request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });
    const createVersion = async (name, label, source) => {
      const r = await request('POST', '/rita/versions', 'admin', { kind: 'algorithm', name, label, source });
      assert.equal(r.status, 201, JSON.stringify(r.body));
      return r.body.version;
    };

    assert.equal((await request('GET', '/rita/audit')).status, 403, 'гость не видит журнал');
    await login();

    const normalSource = 'Rita/brain/knowledge/registry/RitaVersions.php';
    const normal = await createVersion('secret-audit-normal', '1.0.0', normalSource);
    assert.equal(normal.source, normalSource, 'обычный относительный путь виден');
    const secretSource = 'token=ghp_abcdefghijklmnopqrstuvwxyz0123456789 path=/Users/alice/.ssh/id_rsa';
    const secret = await createVersion('secret-audit-secret', '2.0.0', secretSource);
    assert.ok(!secret.source.includes('ghp_'), `токен скрыт в ответе: ${secret.source}`);
    assert.ok(!secret.source.includes('alice') && !secret.source.includes('/Users'), `путь скрыт в ответе: ${secret.source}`);
    assert.match(secret.source, /^token=\*{3} path=…\/id_rsa$/, secret.source);

    // Данные в базе не переписаны: маскируется только ответ.
    assert.ok(db("SELECT source FROM rita_version WHERE name = 'secret-audit-secret'").includes('ghp_'), 'в базе значение сохранено');

    // Список версий и журнал версии: секрет скрыт, обычный источник виден.
    const list = await request('GET', '/rita/versions', 'admin');
    assert.equal(list.status, 200);
    const listedSecret = list.body.versions.find((v) => v.id === secret.id);
    const listedNormal = list.body.versions.find((v) => v.id === normal.id);
    assert.equal(listedNormal.source, normalSource);
    assert.ok(!JSON.stringify(listedSecret).includes('ghp_'));
    const log = await request('GET', `/rita/versions/${secret.id}/log`, 'admin');
    assert.equal(log.status, 200);
    const creation = log.body.log.find((e) => e.action === 'create');
    assert.ok(creation, 'создание в журнале');
    assert.ok(!JSON.stringify(creation).includes('ghp_'), 'секрет не попал в журнал версии');
    assert.ok(!JSON.stringify(creation).includes('alice'), 'путь не попал в журнал версии');
    const normalLog = await request('GET', `/rita/versions/${normal.id}/log`, 'admin');
    assert.equal(normalLog.body.log.find((e) => e.action === 'create').detail.source, normalSource);

    // Связь с секретом в заметке: ответ тоже без пароля.
    const link = await request('POST', '/rita/version-links', 'admin', { from: normal.id, to: secret.id, note: 'password=hunter2 подтверждено' });
    assert.equal(link.status, 201, JSON.stringify(link.body));
    assert.equal(link.body.link.note, 'password=*** подтверждено');
    const links = await request('GET', '/rita/version-links', 'admin');
    assert.ok(!JSON.stringify(links.body).includes('hunter2'));

    // Manifest: логин с паролем в источнике скрыт, файл и версия видны.
    const manifest = await request('POST', '/rita/manifests', 'admin', { kind: 'artifact', name: 'secret-audit-manifest', version: '1.0.0', file: 'Rita/brain/infra/RitaSecrets.php', source: 'https://user:S3cr3t@example.com/repo.git' });
    assert.equal(manifest.status, 201, JSON.stringify(manifest.body));
    const man = manifest.body.manifest;
    assert.equal(man.file, 'Rita/brain/infra/RitaSecrets.php', 'нормальный файл виден');
    assert.equal(man.version, '1.0.0');
    assert.equal(man.source, 'https://***@example.com/repo.git', 'логин и пароль в URL скрыты');
    assert.ok(!JSON.stringify(man).includes('S3cr3t'));
    const manLog = await request('GET', `/rita/manifests/${man.id}/log`, 'admin');
    assert.ok(!JSON.stringify(manLog.body).includes('S3cr3t'), 'секрет не попал в журнал manifest');
    assert.equal(manLog.body.log.find((e) => e.action === 'register').detail.file, 'Rita/brain/infra/RitaSecrets.php');

    // Проверка целостности: секрет в источнике прогона скрыт.
    const check = await request('POST', '/rita/integrity/check', 'admin', { scope: 'draft', source: 'token=abc123 проверка' });
    assert.equal(check.status, 201, JSON.stringify(check.body));
    assert.equal(check.body.run.source, 'token=*** проверка');
    const runs = await request('GET', '/rita/integrity/runs', 'admin');
    assert.ok(!JSON.stringify(runs.body).includes('abc123'));

    // Журнал аудита: основание секретной записи замаскировано, обычное — видно.
    const audit = await request('GET', '/rita/audit?limit=1000', 'admin');
    assert.equal(audit.status, 200);
    assert.ok(!JSON.stringify(audit.body).includes('ghp_'), 'секрет не попал в аудит');
    assert.ok(!JSON.stringify(audit.body).includes('hunter2'));
    assert.ok(!JSON.stringify(audit.body).includes('S3cr3t'));
    const auditSecret = audit.body.records.find((r) => r.subject === secret.id && r.action === 'create');
    assert.ok(auditSecret);
    assert.ok(!auditSecret.basis.includes('ghp_'), `основание замаскировано: ${auditSecret.basis}`);
    assert.match(auditSecret.basis, /^token=\*{3}/);
    assert.ok(!auditSecret.basis.includes('alice'));
    const auditNormal = audit.body.records.find((r) => r.subject === normal.id && r.action === 'create');
    assert.equal(auditNormal.basis, normalSource, 'обычное основание видно');

    // Выгрузка аудита JSON и CSV: секретов нет, обычные данные есть.
    const auditJson = await request('GET', '/rita/audit/export?format=json', 'admin');
    assert.equal(auditJson.status, 200);
    assert.ok(!JSON.stringify(auditJson.body).includes('ghp_'));
    assert.ok(JSON.stringify(auditJson.body).includes(normalSource));
    const csvRes = await fetch(base + '/api/v1/rita/audit/export?format=csv', { headers: { Cookie: jar.admin, 'X-Requested-With': 'MIRApi' } });
    const csv = Buffer.from(await csvRes.arrayBuffer()).toString('utf8');
    assert.ok(!csv.includes('ghp_') && !csv.includes('hunter2') && !csv.includes('S3cr3t') && !csv.includes('alice'), 'в CSV нет секретов');
    assert.ok(csv.includes(normalSource), 'в CSV виден обычный источник');

    // Выгрузка реестра: секрет скрыт, hash сходится с тем, что реально выгружено (проверка импорта проходит).
    const registry = await request('GET', '/rita/registry/export', 'admin');
    assert.equal(registry.status, 200);
    assert.ok(!JSON.stringify(registry.body).includes('ghp_'), 'секрет не попал в выгрузку реестра');
    assert.ok(!JSON.stringify(registry.body).includes('alice'));
    assert.equal(registry.body.versions.find((v) => v.id === normal.id).source, normalSource);
    const validated = await request('POST', '/rita/registry/import', 'admin', { mode: 'validate', document: registry.body });
    assert.equal(validated.status, 200, JSON.stringify(validated.body));
    assert.equal(validated.body.valid, true);
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
