// Массовые операции над реестром версий Риты (Rita/brain/knowledge/registry/RitaBulk.php): проверка пачки без записи и
// применение одной транзакцией с отчётом по каждой версии. Проверяем все успешные, невалидный элемент,
// конфликт версии (устаревший expectedHash) и полный откат уже записанных элементов; права — администратору.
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

test('массовые операции: все успешны, невалидный элемент, конфликт версии и откат пачки', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-bulk-'));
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
    const bulk = (body) => request('POST', '/rita/versions/bulk', 'admin', body);
    const create = async (kind, name, label = '1.0.0') => {
      const r = await request('POST', '/rita/versions', 'admin', { kind, name, label, state: 'draft', source: 'Rita/brain/knowledge/registry/RitaBulk.php' });
      assert.equal(r.status, 201, `${kind}:${name} — ${JSON.stringify(r.body)}`);
      assert.equal(r.body.version.state, 'draft');
      assert.match(r.body.version.hash, /^[a-f0-9]{64}$/);
      return r.body.version;
    };
    const states = async () => Object.fromEntries((await request('GET', '/rita/versions', 'admin')).body.versions.map((v) => [v.id, v.state]));
    const logActions = async (id) => (await request('GET', `/rita/versions/${id}/log`, 'admin')).body.log.map((e) => e.action);

    // Только администратору.
    assert.equal((await request('POST', '/rita/versions/bulk', null, { mode: 'validate', action: 'activate', items: [] })).status, 403);
    await request('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    assert.equal((await request('POST', '/rita/versions/bulk', 'vera', { mode: 'validate', action: 'activate', items: [] })).status, 403);
    await request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });

    // Все успешны: проверка ничего не пишет, применение переводит все версии в active одной пачкой.
    const a = await create('algorithm', 'bulk-a');
    const b = await create('algorithm', 'bulk-b');
    const c = await create('setting', 'bulk-c');
    const items = [
      { id: a.id, expectedHash: a.hash },
      { id: b.id, expectedHash: b.hash },
      { id: c.id, expectedHash: c.hash },
    ];
    const preview = await bulk({ mode: 'validate', action: 'activate', items });
    assert.equal(preview.status, 200, JSON.stringify(preview.body));
    assert.equal(preview.cache, 'no-store');
    assert.equal(preview.body.format, 'rita-bulk/1');
    assert.equal(preview.body.mode, 'validate');
    assert.equal(preview.body.readOnly, true);
    assert.equal(preview.body.applied, false);
    assert.equal(preview.body.valid, true);
    assert.equal(preview.body.counts.ok, 3);
    assert.deepEqual(preview.body.items.map((i) => i.status), ['ok', 'ok', 'ok']);
    let current = await states();
    assert.equal(current[a.id], 'draft', 'проверка не меняет состояние');
    assert.equal(current[b.id], 'draft');
    assert.equal(current[c.id], 'draft');
    assert.deepEqual((await logActions(a.id)).filter((x) => x === 'change'), [], 'проверка не пишет журнал изменений');

    const applied = await bulk({ mode: 'apply', action: 'activate', items });
    assert.equal(applied.status, 200, JSON.stringify(applied.body));
    assert.equal(applied.body.applied, true);
    assert.equal(applied.body.rolledBack, false);
    assert.equal(applied.body.valid, true);
    assert.match(applied.body.batchId, /^blk-/);
    assert.equal(applied.body.counts.applied, 3);
    assert.deepEqual(applied.body.items.map((i) => i.status), ['ok', 'ok', 'ok']);
    assert.deepEqual(applied.body.items.map((i) => i.applied), [true, true, true]);
    assert.deepEqual(applied.body.items.map((i) => i.version.state), ['active', 'active', 'active']);
    assert.notEqual(applied.body.items[0].version.hash, a.hash, 'состояние меняется вместе с hash');
    current = await states();
    assert.equal(current[a.id], 'active');
    assert.equal(current[b.id], 'active');
    assert.equal(current[c.id], 'active');
    const logA = await request('GET', `/rita/versions/${a.id}/log`, 'admin');
    const changeA = logA.body.log.find((e) => e.action === 'change');
    assert.ok(changeA, 'изменение каждой версии записано в журнал');
    assert.equal(changeA.detail.to, 'active');
    assert.equal(changeA.detail.hash, applied.body.items[0].version.hash);
    assert.ok(changeA.author, 'автор — из RequestContext');

    // Невалидный элемент: первый уже записан, второй отсутствует — вся пачка откатывается, первый снова draft.
    const d = await create('algorithm', 'bulk-d');
    const invalid = await bulk({ mode: 'apply', action: 'activate', items: [
      { id: d.id, expectedHash: d.hash },
      { id: 'ver-missing-0001' },
    ] });
    assert.equal(invalid.status, 409, JSON.stringify(invalid.body));
    assert.equal(invalid.body.code, 'BULK_REJECTED');
    const invalidReport = invalid.body.details.report;
    assert.equal(invalidReport.applied, false);
    assert.equal(invalidReport.rolledBack, true, 'записанный до отказа элемент откачен');
    assert.equal(invalidReport.counts['rolled-back'], 1);
    assert.equal(invalidReport.counts['not-found'], 1);
    assert.equal(invalidReport.items[0].status, 'rolled-back');
    assert.equal(invalidReport.items[0].code, 'BATCH_ROLLED_BACK');
    assert.equal(invalidReport.items[0].applied, false);
    assert.ok(invalidReport.items[0].attemptedVersion, 'видно, что пытались применить');
    assert.equal(invalidReport.items[1].status, 'not-found');
    assert.equal((await states())[d.id], 'draft', 'половина пачки не осталась применённой');
    assert.deepEqual((await logActions(d.id)).filter((x) => x === 'change'), [], 'откаченное изменение не в журнале версии');

    // Конфликт версии: показ (validate) устарел — версию изменили отдельно. Пачка применяет первый элемент,
    // на втором видит другой hash и откатывает уже записанный первый.
    const f = await create('algorithm', 'bulk-f');
    const g = await create('algorithm', 'bulk-g');
    const confirmed = await bulk({ mode: 'validate', action: 'activate', items: [
      { id: g.id, expectedHash: g.hash },
      { id: f.id, expectedHash: f.hash },
    ] });
    assert.equal(confirmed.body.valid, true);
    const single = await request('POST', `/rita/versions/${f.id}/change`, 'admin', { action: 'activate', expectedHash: f.hash });
    assert.equal(single.status, 200);
    assert.equal(single.body.applied, true);
    assert.notEqual(single.body.version.hash, f.hash);

    const conflict = await bulk({ mode: 'apply', action: 'activate', items: [
      { id: g.id, expectedHash: g.hash },
      { id: f.id, expectedHash: f.hash },
    ] });
    assert.equal(conflict.status, 409, JSON.stringify(conflict.body));
    assert.equal(conflict.body.code, 'BULK_REJECTED');
    const conflictReport = conflict.body.details.report;
    assert.equal(conflictReport.items[0].status, 'rolled-back');
    assert.equal(conflictReport.items[1].status, 'conflict');
    assert.equal(conflictReport.items[1].code, 'VERSION_CONFLICT');
    assert.equal(conflictReport.items[1].expectedHash, f.hash);
    assert.notEqual(conflictReport.items[1].version.hash, f.hash, 'в отчёте виден настоящий hash версии');
    current = await states();
    assert.equal(current[g.id], 'draft', 'записанный до конфликта элемент откачен');
    assert.equal(current[f.id], 'active', 'отдельное изменение версии не откатывается чужой пачкой');
    assert.deepEqual((await logActions(g.id)).filter((x) => x === 'change'), [], 'откат убрал и запись журнала');

    // Блокировка критичной зависимостью видна и в проверке, и в применении; состояние не меняется.
    const h = await create('algorithm', 'bulk-h');
    const dependency = await create('setting', 'bulk-i');
    assert.equal((await request('POST', '/rita/version-links', 'admin', { from: h.id, to: dependency.id, kind: 'depends', critical: true })).status, 201);
    const blockedPreview = await bulk({ mode: 'validate', action: 'activate', items: [{ id: h.id }] });
    assert.equal(blockedPreview.status, 200);
    assert.equal(blockedPreview.body.valid, false);
    assert.equal(blockedPreview.body.counts.blocked, 1);
    assert.equal(blockedPreview.body.items[0].code, 'VERSION_IMPACT_BLOCKED');
    assert.ok(blockedPreview.body.items[0].blocking.length > 0);
    const blockedApply = await bulk({ mode: 'apply', action: 'activate', items: [{ id: h.id }] });
    assert.equal(blockedApply.status, 409);
    assert.equal(blockedApply.body.details.report.items[0].status, 'blocked');
    assert.equal((await states())[h.id], 'draft');

    // Повтор версии в пачке — конфликт, а не двойное изменение.
    const k = await create('algorithm', 'bulk-k');
    const duplicate = await bulk({ mode: 'validate', action: 'activate', items: [{ id: k.id }, { id: k.id }] });
    assert.equal(duplicate.status, 200);
    assert.equal(duplicate.body.valid, false);
    assert.deepEqual(duplicate.body.items.map((i) => i.code), [null, 'DUPLICATE_ITEM']);

    // Негативные входы уровня запроса.
    assert.equal((await bulk({ mode: 'x', action: 'activate', items: [{ id: a.id }] })).status, 422);
    assert.equal((await bulk({ mode: 'apply', action: 'x', items: [{ id: a.id }] })).status, 422);
    assert.equal((await bulk({ mode: 'validate', action: 'activate', items: [] })).status, 422);
    assert.equal((await bulk({ mode: 'validate', action: 'activate', items: 'nope' })).status, 422);
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
