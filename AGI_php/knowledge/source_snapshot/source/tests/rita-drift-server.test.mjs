// Обнаружение расхождений (drift) доверенных артефактов Риты (Rita/brain/knowledge/registry/RitaDrift.php): активный manifest
// сравнивается с настоящим файлом по sha256, версии и пути; для handler — с живой инвентаризацией методов.
// Проверяем совпадение, изменённый файл, подменённый hash, отсутствующий артефакт, путь за пределы доверенных
// каталогов и запрет молчаливой активации при drift.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync, writeFileSync, readFileSync } from 'node:fs';
import { createHash } from 'node:crypto';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };
const sha256 = (file) => createHash('sha256').update(readFileSync(file)).digest('hex');
const sha256Text = (text) => createHash('sha256').update(text).digest('hex');

test('drift: совпадение, изменённый файл, подменённый hash, отсутствующий артефакт', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-drift-'));
  const fixtures = path.join(root, 'tests/fixtures', `rita-drift-${process.pid}-${Date.now()}`);
  mkdirSync(fixtures, { recursive: true });
  const rel = (p) => path.relative(root, p).split(path.sep).join('/');
  const artifact = path.join(fixtures, 'engine.txt');
  writeFileSync(artifact, 'alpha');
  const artifactRel = rel(artifact);
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const adminEmail = `admin-${Date.now()}@mir.test`, adminPassword = 'Admin-rita-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));
    const jar = {};
    const request = async (method, route, as, body) => {
      const r = await fetch(base + '/api/v1' + route, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) }, body: body ? JSON.stringify(body) : undefined });
      const cookie = r.headers.get('set-cookie'); if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null), cache: r.headers.get('cache-control') };
    };
    const register = async (input, expected = 201) => {
      const r = await request('POST', '/rita/manifests', 'admin', { source: 'commit:test', ...input });
      assert.equal(r.status, expected, JSON.stringify(r.body));
      return r.body;
    };
    const findManifest = (list, name) => list.manifests.find((m) => m.name === name);

    // Только администратору; отчёт и список — no-store.
    assert.equal((await request('GET', '/rita/drift')).status, 403);
    assert.equal((await request('GET', '/rita/manifests')).status, 403);
    await request('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    assert.equal((await request('GET', '/rita/drift', 'vera')).status, 403);
    assert.equal((await request('POST', '/rita/manifests', 'vera', { name: 'x', version: '1.0.0', file: artifactRel })).status, 403);
    await request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });

    // Совпадение: активный manifest реального файла сервера, hash вычислен сервером из содержимого.
    const engineerFile = 'Rita/brain/competences/engineering/RitaEngineer.php';
    const engineer = await register({ name: 'rita-engineer', version: '1.0.0', file: engineerFile, state: 'active' });
    assert.equal(engineer.manifest.status, 'ok');
    assert.equal(engineer.manifest.verified, true);
    assert.equal(engineer.manifest.trusted, true);
    assert.equal(engineer.manifest.state, 'active');
    assert.equal(engineer.manifest.hash, sha256(path.join(root, engineerFile)), 'hash зафиксирован по настоящему файлу');
    assert.deepEqual(engineer.manifest.reasons, []);
    const okReport = await request('GET', '/rita/drift', 'admin');
    assert.equal(okReport.status, 200);
    assert.equal(okReport.cache, 'no-store');
    assert.equal(okReport.body.format, 'rita-drift/1');
    assert.equal(okReport.body.status, 'ok');
    assert.equal(okReport.body.activeDrift, 0);
    assert.deepEqual(okReport.body.drift, []);

    // Изменённый файл: активный manifest остаётся active, но статус drift с записанным и фактическим hash.
    const first = await register({ kind: 'artifact', name: 'drift-fixture', version: '1.0.0', file: artifactRel, state: 'active' });
    assert.equal(first.manifest.status, 'ok');
    assert.equal(first.manifest.hash, sha256Text('alpha'));
    const firstHash = first.manifest.hash;
    writeFileSync(artifact, 'beta');
    let report = await request('GET', '/rita/drift', 'admin');
    assert.equal(report.status, 200);
    assert.equal(report.body.status, 'drift');
    assert.equal(report.body.activeDrift, 1);
    let drift = findManifest(report.body, 'drift-fixture');
    assert.equal(drift.status, 'drift');
    assert.equal(drift.verified, false);
    assert.equal(drift.trusted, false, 'расхождение снимает доверие');
    assert.equal(drift.state, 'active', 'состояние не переписывается молча');
    assert.equal(drift.hash, firstHash, 'зафиксированный hash остаётся прежним');
    assert.equal(drift.reasons.length, 1);
    assert.equal(drift.reasons[0].code, 'hash-mismatch');
    assert.equal(drift.reasons[0].file, artifactRel);
    assert.equal(drift.reasons[0].recordedHash, firstHash);
    assert.equal(drift.reasons[0].actualHash, sha256Text('beta'));
    assert.equal(drift.actual.hash, sha256Text('beta'));
    assert.equal((await request('GET', `/rita/manifests/${first.manifest.id}`, 'admin')).body.status, 'drift');

    // Молчаливой активации нет: activate при drift — 409 и состояние/версия/hash не меняются.
    const blocked = await request('POST', `/rita/manifests/${first.manifest.id}/activate`, 'admin', {});
    assert.equal(blocked.status, 409);
    assert.equal(blocked.body.code, 'MANIFEST_DRIFT');
    assert.equal(blocked.body.details.drift.reasons[0].code, 'hash-mismatch');
    const afterBlocked = await request('GET', `/rita/manifests/${first.manifest.id}`, 'admin');
    assert.equal(afterBlocked.body.hash, firstHash);
    assert.equal(afterBlocked.body.version, '1.0.0');
    assert.equal(afterBlocked.body.state, 'active');

    // Файл вернули к исходному содержимому — снова ok, активация ничего не меняет.
    writeFileSync(artifact, 'alpha');
    const restored = await request('GET', `/rita/manifests/${first.manifest.id}`, 'admin');
    assert.equal(restored.body.status, 'ok');
    const noop = await request('POST', `/rita/manifests/${first.manifest.id}/activate`, 'admin', {});
    assert.equal(noop.status, 200);
    assert.equal(noop.body.applied, false);

    // Явная новая версия: rebaseline принимает настоящий файл, пишет старый и новый hash/версию в журнал.
    writeFileSync(artifact, 'gamma');
    const rebased = await request('POST', `/rita/manifests/${first.manifest.id}/rebaseline`, 'admin', { version: '1.0.1', note: 'проверено человеком' });
    assert.equal(rebased.status, 200, JSON.stringify(rebased.body));
    assert.equal(rebased.body.manifest.status, 'ok');
    assert.equal(rebased.body.manifest.hash, sha256Text('gamma'));
    assert.equal(rebased.body.manifest.version, '1.0.1');
    assert.equal(rebased.body.manifest.state, 'active');
    const log = await request('GET', `/rita/manifests/${first.manifest.id}/log`, 'admin');
    assert.equal(log.status, 200);
    assert.equal(log.body.format, 'rita-manifest-log/1');
    const entry = log.body.log.find((e) => e.action === 'rebaseline');
    assert.ok(entry, 'явная новая версия записана в журнал');
    assert.equal(entry.detail.fromHash, firstHash);
    assert.equal(entry.detail.toHash, sha256Text('gamma'));
    assert.equal(entry.detail.fromVersion, '1.0.0');
    assert.equal(entry.detail.toVersion, '1.0.1');
    assert.ok(entry.author, 'автор — из RequestContext');
    assert.ok(log.body.log.some((e) => e.action === 'register' && e.detail.hash === firstHash));

    // Подменённый hash: файл не менялся, но запись не совпадает — drift с настоящим hash файла.
    const replacedFile = path.join(fixtures, 'replaced.txt');
    writeFileSync(replacedFile, 'delta');
    const replaced = await register({ name: 'replaced-hash', version: '1.0.0', file: rel(replacedFile), hash: '0'.repeat(64) });
    assert.equal(replaced.manifest.status, 'drift');
    assert.equal(replaced.manifest.reasons[0].code, 'hash-mismatch');
    assert.equal(replaced.manifest.reasons[0].recordedHash, '0'.repeat(64));
    assert.equal(replaced.manifest.reasons[0].actualHash, sha256Text('delta'));
    // Активировать с подменённым hash нельзя, и manifest не создаётся.
    const wrongActive = await request('POST', '/rita/manifests', 'admin', { name: 'replaced-hash-active', version: '1.0.0', file: rel(replacedFile), hash: 'f'.repeat(64), state: 'active', source: 'commit:test' });
    assert.equal(wrongActive.status, 409);
    assert.equal(wrongActive.body.code, 'MANIFEST_DRIFT');
    const listAfterWrong = await request('GET', '/rita/manifests?state=active', 'admin');
    assert.ok(!findManifest(listAfterWrong.body, 'replaced-hash-active'), 'неактивированный manifest не записан');

    // Отсутствующий артефакт: честный drift file-missing и запрет активации.
    const gone = path.join(fixtures, 'gone.txt');
    const missing = await register({ name: 'missing-artifact', version: '1.0.0', file: rel(gone), hash: '1'.repeat(64) });
    assert.equal(missing.manifest.status, 'drift');
    assert.deepEqual(missing.manifest.reasons, [{ code: 'file-missing', file: rel(gone) }]);
    assert.equal(missing.manifest.actual.exists, false);
    assert.equal((await request('POST', `/rita/manifests/${missing.manifest.id}/activate`, 'admin', {})).status, 409);

    // Обработчик: живая инвентаризация. beam есть — ok; выдуманный метод — handler-missing.
    const beam = await register({ kind: 'handler', name: 'RitaEngineer::beam', version: '1.0.0', file: engineerFile, state: 'draft' });
    assert.equal(beam.manifest.status, 'ok');
    const activated = await request('POST', `/rita/manifests/${beam.manifest.id}/activate`, 'admin', {});
    assert.equal(activated.status, 200);
    assert.equal(activated.body.applied, true);
    assert.equal(activated.body.manifest.trusted, true);
    const ghost = await register({ kind: 'handler', name: 'RitaEngineer::notARealHandler', version: '1.0.0', file: engineerFile, state: 'draft' });
    assert.equal(ghost.manifest.status, 'drift');
    assert.ok(ghost.manifest.reasons.some((r) => r.code === 'handler-missing' && r.handler === 'RitaEngineer::notARealHandler'));

    // Чужие и недоверенные пути не принимаются.
    for (const bad of ['../etc/passwd', '/etc/passwd', 'Rita/server/../RitaEngine.php', 'data/academy/secret.txt', 'config/local.env']) {
      const r = await request('POST', '/rita/manifests', 'admin', { name: `bad-${bad}`, version: '1.0.0', file: bad, hash: '2'.repeat(64), source: 'test' });
      assert.equal(r.status, 422, bad);
    }
    // Чужой класс-обработчик — тоже 422.
    assert.equal((await request('POST', '/rita/manifests', 'admin', { kind: 'handler', name: 'PDO::prepare', version: '1.0.0', file: engineerFile, source: 'test' })).status, 422);

    // Негативные входы: повтор, неизвестный manifest, неверная версия, нечего фиксировать.
    assert.equal((await request('POST', '/rita/manifests', 'admin', { name: 'drift-fixture', version: '2.0.0', file: artifactRel, source: 'test' })).status, 409);
    assert.equal((await request('GET', '/rita/manifests/man-does-not-exist-1', 'admin')).status, 404);
    assert.equal((await request('POST', '/rita/manifests/man-does-not-exist-1/activate', 'admin', {})).status, 404);
    assert.equal((await request('POST', '/rita/manifests/man-does-not-exist-1/rebaseline', 'admin', { version: '1.0.1' })).status, 404);
    assert.equal((await request('GET', '/rita/manifests/man-does-not-exist-1/log', 'admin')).status, 404);
    assert.equal((await request('POST', `/rita/manifests/${first.manifest.id}/rebaseline`, 'admin', { version: 'плохая версия' })).status, 422);
    assert.equal((await request('POST', `/rita/manifests/${missing.manifest.id}/rebaseline`, 'admin', { version: '1.0.1' })).status, 422);

    // Отзыв доверия: состояние retired и запись в журнал; активный отчёт его не считает.
    const retired = await request('POST', `/rita/manifests/${beam.manifest.id}/retire`, 'admin', {});
    assert.equal(retired.status, 200);
    assert.equal(retired.body.manifest.state, 'retired');
    report = await request('GET', '/rita/drift', 'admin');
    assert.ok(!report.body.manifests.some((m) => m.name === 'RitaEngineer::beam'), 'отозванный не в активном отчёте');
    assert.ok(report.body.drift.every((m) => m.status === 'drift'));
    const beamLog = await request('GET', `/rita/manifests/${beam.manifest.id}/log`, 'admin');
    assert.ok(beamLog.body.log.some((e) => e.action === 'retire'));
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
    rmSync(fixtures, { recursive: true, force: true });
  }
});
