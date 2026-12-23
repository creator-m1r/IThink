// Журнал аудита админ-панели Риты (Rita/brain/infra/RitaAudit.php): история настоящих журналов реестра версий и
// manifest с полями кто, что, версия, время и основание, фильтрами и выгрузкой JSON/CSV. Проверяем состав записи,
// фильтрацию, hash выгрузки и то, что обычный человек и гость не получают чужих данных.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { createHash } from 'node:crypto';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };

test('журнал аудита: состав записи, фильтры, выгрузка и запрет чужих данных', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-audit-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const stamp = Date.now();
    const aEmail = `audit-a-${stamp}@mir.test`, bEmail = `audit-b-${stamp}@mir.test`, password = 'Admin-rita-123!';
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
    const createVersion = async (as, name, label, source) => {
      const r = await request('POST', '/rita/versions', as, { kind: 'algorithm', name, label, source });
      assert.equal(r.status, 201, JSON.stringify(r.body));
      return r.body.version;
    };

    assert.equal((await request('GET', '/rita/audit', 'guest')).status, 403, 'гость не видит журнал');
    assert.equal((await request('GET', '/rita/audit/export?format=csv', 'guest')).status, 403, 'гость не выгружает журнал');
    await request('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-audit-${stamp}@mir.test`, password: 'Rita-test-123!' });
    assert.equal((await request('GET', '/rita/audit', 'vera')).status, 403, 'обычный человек не видит журнал');
    assert.equal((await request('GET', '/rita/audit/export', 'vera')).status, 403, 'обычный человек не выгружает журнал');
    await request('POST', '/auth/login', 'a', { email: aEmail, password });
    await request('POST', '/auth/login', 'b', { email: bEmail, password });

    // Настоящие действия двух администраторов: версии, смена состояния и manifest.
    const alpha = await createVersion('a', 'audit-alpha', '1.0.0', 'Rita/brain/knowledge/registry/RitaVersions.php');
    const alphaChange = await request('POST', `/rita/versions/${alpha.id}/change`, 'a', { action: 'activate', expectedHash: alpha.hash });
    assert.equal(alphaChange.status, 200, JSON.stringify(alphaChange.body));
    const beta = await createVersion('b', 'audit-beta', '2.0.0', 'docs/engineering/rita-admin/48-audit.md');
    const betaChange = await request('POST', `/rita/versions/${beta.id}/change`, 'b', { action: 'retire', expectedHash: beta.hash });
    assert.equal(betaChange.status, 200, JSON.stringify(betaChange.body));
    const manifest = await request('POST', '/rita/manifests', 'a', { kind: 'artifact', name: 'RitaAudit', version: '1.0.0', file: 'Rita/brain/infra/RitaAudit.php', source: 'Rita/brain/infra/RitaAudit.php' });
    assert.equal(manifest.status, 201, JSON.stringify(manifest.body));
    const manifestId = manifest.body.manifest.id;

    // 1. Состав записи: кто, что, версия, время, основание, hash и цель.
    const all = await request('GET', '/rita/audit?limit=1000', 'a');
    assert.equal(all.status, 200, JSON.stringify(all.body));
    assert.equal(all.cache, 'no-store');
    assert.equal(all.body.format, 'rita-audit/1');
    assert.ok(all.body.total >= 5, `в журнале все действия: ${all.body.total}`);
    const records = all.body.records;

    const created = records.find((r) => r.action === 'create' && r.name === 'audit-alpha');
    assert.ok(created, 'создание версии попало в журнал');
    assert.equal(created.area, 'versions');
    assert.equal(created.targetKind, 'version');
    assert.equal(created.subject, alpha.id);
    assert.ok(created.actor, 'автор из RequestContext');
    assert.equal(created.version, '1.0.0');
    assert.equal(created.basis, 'Rita/brain/knowledge/registry/RitaVersions.php', 'основание — источник версии');
    assert.equal(created.hash, alpha.hash);
    assert.match(created.at, /^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\+00:00$/);
    assert.equal(created.detail.name, 'audit-alpha');

    const changed = records.find((r) => r.action === 'change' && r.subject === alpha.id);
    assert.ok(changed, 'смена состояния попала в журнал');
    assert.equal(changed.actor, created.actor);
    assert.equal(changed.version, '1.0.0', 'версия берётся из реестра');
    assert.equal(changed.basis, 'Rita/brain/knowledge/registry/RitaVersions.php');
    assert.equal(changed.hash, alphaChange.body.version.hash, 'hash нового состояния');
    assert.equal(changed.detail.to, 'active');

    const man = records.find((r) => r.area === 'manifests' && r.subject === manifestId);
    assert.ok(man, 'регистрация manifest попала в журнал');
    assert.equal(man.action, 'register');
    assert.equal(man.targetKind, 'manifest');
    assert.equal(man.name, 'RitaAudit');
    assert.equal(man.version, '1.0.0');
    assert.equal(man.basis, 'Rita/brain/infra/RitaAudit.php');
    assert.equal(man.actor, created.actor);

    const betaCreated = records.find((r) => r.action === 'create' && r.name === 'audit-beta');
    assert.ok(betaCreated);
    assert.notEqual(betaCreated.actor, created.actor, 'авторы различаются');

    // 2. Фильтры: по автору, действию, области, цели, периоду и поиску.
    const byActor = await request('GET', `/rita/audit?actor=${encodeURIComponent(betaCreated.actor)}&limit=1000`, 'a');
    assert.equal(byActor.status, 200);
    assert.ok(byActor.body.total >= 2);
    assert.ok(byActor.body.records.every((r) => r.actor === betaCreated.actor), 'в фильтре только записи этого автора');
    assert.ok(!byActor.body.records.some((r) => r.name === 'audit-alpha'), 'чужие действия не попадают');

    const byAction = await request('GET', '/rita/audit?action=change&limit=1000', 'a');
    assert.ok(byAction.body.total >= 2);
    assert.ok(byAction.body.records.every((r) => r.action === 'change'));

    const byArea = await request('GET', '/rita/audit?area=manifests&limit=1000', 'a');
    assert.ok(byArea.body.total >= 1);
    assert.ok(byArea.body.records.every((r) => r.area === 'manifests'));

    const bySubject = await request('GET', `/rita/audit?subject=${encodeURIComponent(beta.id)}&limit=1000`, 'a');
    assert.ok(bySubject.body.total >= 2);
    assert.ok(bySubject.body.records.every((r) => r.subject === beta.id));

    const bySearch = await request('GET', '/rita/audit?q=audit-alpha&limit=1000', 'a');
    assert.ok(bySearch.body.total >= 1);
    assert.ok(bySearch.body.records.every((r) => r.name === 'audit-alpha' || r.subject === alpha.id));

    const byDate = await request('GET', '/rita/audit?from=2000-01-01&to=2999-12-31&limit=1000', 'a');
    assert.equal(byDate.body.total, all.body.total);
    assert.equal((await request('GET', '/rita/audit?from=вчера', 'a')).status, 422, 'мусорная дата — 422');
    assert.equal((await request('GET', '/rita/audit?area=unknown', 'a')).status, 422, 'неизвестная область — 422');

    const page = await request('GET', '/rita/audit?limit=1', 'a');
    assert.equal(page.body.records.length, 1, 'limit применяется после объединения журналов');
    assert.ok(page.body.total > 1);

    // 3. Выгрузка JSON: те же записи, hash канонического содержимого сходится независимо.
    const exp = await request('GET', '/rita/audit/export?area=versions', 'a');
    assert.equal(exp.status, 200, JSON.stringify(exp.body));
    assert.equal(exp.cache, 'no-store');
    assert.equal(exp.body.format, 'rita-audit/1');
    assert.equal(exp.body.schemaVersion, 1);
    assert.equal(exp.body.count, exp.body.records.length);
    assert.ok(exp.body.records.every((r) => r.area === 'versions'));
    assert.match(exp.body.hash, /^[a-f0-9]{64}$/);
    const sorted = [...exp.body.records].sort((x, y) => String(x.id).localeCompare(String(y.id)));
    const expectedHash = createHash('sha256').update(JSON.stringify({ schemaVersion: 1, records: sorted })).digest('hex');
    assert.equal(exp.body.hash, expectedHash, 'hash выгрузки считается по настоящим записям');

    // 4. Выгрузка CSV: заголовок, значения и только выбранный автор — без чужих действий.
    const csvRes = await fetch(base + `/api/v1/rita/audit/export?format=csv&actor=${encodeURIComponent(betaCreated.actor)}`, {
      headers: { Cookie: jar.a, 'X-Requested-With': 'MIRApi' } });
    assert.equal(csvRes.status, 200);
    assert.match(csvRes.headers.get('content-type') ?? '', /text\/csv/);
    assert.match(csvRes.headers.get('content-disposition') ?? '', /attachment; filename="rita-audit\.csv"/);
    const csvBuf = Buffer.from(await csvRes.arrayBuffer());
    assert.deepEqual([...csvBuf.subarray(0, 3)], [0xEF, 0xBB, 0xBF], 'CSV с BOM для Excel');
    const csv = csvBuf.toString('utf8');
    assert.match(csv, /"Время";"Кто";"Раздел";"Действие";"Цель";"Название";"Версия";"Hash";"Основание"/);
    assert.match(csv, /audit-beta/);
    assert.match(csv, /2\.0\.0/);
    assert.ok(!csv.includes('audit-alpha'), 'в выгрузке по автору нет чужих данных');
    assert.ok(!csv.includes(created.actor), 'в выгрузке нет автора чужих действий');

    assert.equal((await request('GET', '/rita/audit/export?format=xml', 'a')).status, 422, 'неизвестный формат — 422');

    // 5. Никакой записи от чтения и выгрузки.
    const after = await request('GET', '/rita/audit?limit=1000', 'a');
    assert.equal(after.body.total, all.body.total, 'просмотр и выгрузка не добавляют записей');
  } finally {
    if (server) server.kill('SIGTERM');
    rmSync(temp, { recursive: true, force: true });
  }
});
