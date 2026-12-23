// Плановые проверки целостности реестра доверенных артефактов Риты (Rita/brain/knowledge/registry/RitaIntegrity.php):
// прогон по требованию и по расписанию вызывающего записывает статусы match | drift | missing. Сервер не поднимает
// фоновый процесс: срок проверяет POST /integrity/due. Проверяем чистое состояние, drift, недоступный артефакт,
// идемпотентность повторного прогона и расписание.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, mkdirSync, rmSync, writeFileSync } from 'node:fs';
import { createHash } from 'node:crypto';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };
const sha256Text = (text) => createHash('sha256').update(text).digest('hex');

test('integrity: чистое состояние, drift, недоступный артефакт, идемпотентность и расписание', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-integrity-'));
  const fixtures = path.join(root, 'tests/fixtures', `rita-integrity-${process.pid}-${Date.now()}`);
  mkdirSync(fixtures, { recursive: true });
  const rel = (p) => path.relative(root, p).split(path.sep).join('/');
  const artifact = path.join(fixtures, 'engine.txt');
  const artifactRel = rel(artifact);
  writeFileSync(artifact, 'stable');
  const stableHash = sha256Text('stable');
  const changedHash = sha256Text('changed');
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
    const check = (input = {}) => request('POST', '/rita/integrity/check', 'admin', { source: 'cron:test', ...input });
    const runs = async () => (await request('GET', '/rita/integrity/runs', 'admin')).body.runs;

    // Только администратору; прогон и список — no-store.
    assert.equal((await request('GET', '/rita/integrity/runs')).status, 403);
    assert.equal((await request('POST', '/rita/integrity/check', null, {})).status, 403);
    await request('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    assert.equal((await request('GET', '/rita/integrity/runs', 'vera')).status, 403);
    assert.equal((await request('POST', '/rita/integrity/check', 'vera', {})).status, 403);
    await request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });

    // Чистое состояние: реестр пуст — прогон записан со статусом match и нулями, а не «ничего не произошло».
    const empty = await check();
    assert.equal(empty.status, 201, JSON.stringify(empty.body));
    assert.equal(empty.cache, 'no-store');
    assert.equal(empty.body.reused, false);
    assert.equal(empty.body.run.status, 'match');
    assert.deepEqual(empty.body.run.counts, { checked: 0, match: 0, drift: 0, missing: 0 });
    assert.deepEqual(empty.body.run.items, []);
    assert.match(empty.body.run.fingerprint, /^[a-f0-9]{64}$/);
    assert.equal(empty.body.run.author.length > 0, true, 'автор прогона — из RequestContext');

    // Совпадающий активный manifest: статус match, hash сверен с настоящим файлом.
    const register = await request('POST', '/rita/manifests', 'admin', { kind: 'artifact', name: 'integrity-fixture', version: '1.0.0', file: artifactRel, state: 'active', source: 'commit:test' });
    assert.equal(register.status, 201, JSON.stringify(register.body));
    assert.equal(register.body.manifest.status, 'ok');
    const clean = await check({ source: 'cron:nightly' });
    assert.equal(clean.status, 201);
    assert.equal(clean.body.run.status, 'match');
    assert.deepEqual(clean.body.run.counts, { checked: 1, match: 1, drift: 0, missing: 0 });
    assert.equal(clean.body.run.items.length, 1);
    assert.equal(clean.body.run.items[0].name, 'integrity-fixture');
    assert.equal(clean.body.run.items[0].status, 'match');
    assert.equal(clean.body.run.items[0].recordedHash, stableHash);
    assert.equal(clean.body.run.items[0].actualHash, stableHash);
    assert.deepEqual(clean.body.run.items[0].reasons, []);
    assert.equal(clean.body.run.source, 'cron:nightly');

    // Записанный прогон читается целиком и попадает в список.
    const listed = await runs();
    assert.equal(listed.length, 2);
    assert.equal(listed[0].id, clean.body.run.id);
    const one = await request('GET', `/rita/integrity/runs/${clean.body.run.id}`, 'admin');
    assert.equal(one.status, 200);
    assert.equal(one.body.status, 'match');
    assert.equal(one.body.items[0].status, 'match');

    // Идемпотентность без ключа: состояние не менялось — возвращается тот же прогон, дубля нет.
    const again = await check();
    assert.equal(again.status, 200);
    assert.equal(again.body.reused, true);
    assert.equal(again.body.run.id, clean.body.run.id);
    assert.equal((await runs()).length, 2, 'повторный прогон не создал дубль');

    // Идемпотентность по явному ключу вызывающего: тот же runKey — тот же записанный прогон.
    const keyed = await check({ runKey: 'nightly-2026-10-29', source: 'cron:nightly' });
    assert.equal(keyed.status, 201);
    assert.equal(keyed.body.reused, false);
    const keyedAgain = await check({ runKey: 'nightly-2026-10-29', source: 'cron:nightly' });
    assert.equal(keyedAgain.status, 200);
    assert.equal(keyedAgain.body.reused, true);
    assert.equal(keyedAgain.body.run.id, keyed.body.run.id);
    assert.equal((await runs()).length, 3);

    // Drift: файл изменён — статус drift, записанный hash прежний, фактический — новый, появился новый прогон.
    writeFileSync(artifact, 'changed');
    const drifted = await check();
    assert.equal(drifted.status, 201);
    assert.equal(drifted.body.reused, false);
    assert.equal(drifted.body.run.status, 'drift');
    assert.deepEqual(drifted.body.run.counts, { checked: 1, match: 0, drift: 1, missing: 0 });
    assert.equal(drifted.body.run.items[0].status, 'drift');
    assert.equal(drifted.body.run.items[0].recordedHash, stableHash);
    assert.equal(drifted.body.run.items[0].actualHash, changedHash);
    assert.deepEqual(drifted.body.run.items[0].reasons.map((r) => r.code), ['hash-mismatch']);

    // Недоступный артефакт: файла нет — статус missing, а не drift.
    rmSync(artifact);
    const missing = await check();
    assert.equal(missing.status, 201);
    assert.equal(missing.body.run.status, 'missing');
    assert.deepEqual(missing.body.run.counts, { checked: 1, match: 0, drift: 0, missing: 1 });
    assert.equal(missing.body.run.items[0].status, 'missing');
    assert.equal(missing.body.run.items[0].actualHash, null);
    assert.deepEqual(missing.body.run.items[0].reasons.map((r) => r.code), ['file-missing']);

    // Расписание вызывающего: запись «пора проверить», запуск — только явным /integrity/due.
    const past = new Date(Date.now() - 60_000).toISOString();
    const schedule = await request('POST', '/rita/integrity/schedules', 'admin', { name: 'ночная сверка', intervalMinutes: 60, scope: 'active', nextDueAt: past });
    assert.equal(schedule.status, 201, JSON.stringify(schedule.body));
    assert.equal(schedule.body.schedule.enabled, true);
    const scheduleList = await request('GET', '/rita/integrity/schedules', 'admin');
    assert.equal(scheduleList.body.schedules.length, 1);
    assert.equal(scheduleList.body.schedules[0].due, true);
    const runsBeforeDue = (await runs()).length;
    const due = await request('POST', '/rita/integrity/due', 'admin', {});
    assert.equal(due.status, 200);
    assert.equal(due.body.counts.due, 1);
    assert.equal(due.body.counts.created, 1);
    assert.equal(due.body.runs[0].run.trigger, 'schedule');
    assert.equal(due.body.runs[0].run.scheduleId, schedule.body.schedule.id);
    assert.equal(due.body.runs[0].run.author, clean.body.run.author, 'автор — вызывающий, из RequestContext');
    assert.match(due.body.runs[0].run.runKey, /^sched:/);
    assert.equal(due.body.runs[0].run.status, 'missing', 'плановая проверка видит то же состояние');
    const afterDue = await request('GET', '/rita/integrity/schedules', 'admin');
    assert.equal(afterDue.body.schedules[0].due, false, 'срок сдвинут после прогона');
    assert.equal(afterDue.body.schedules[0].lastRunId, due.body.runs[0].run.id);
    assert.equal((await runs()).length, runsBeforeDue + 1);

    // Повторный вызов /integrity/due сразу — срок не наступил, дубля нет.
    const dueAgain = await request('POST', '/rita/integrity/due', 'admin', {});
    assert.equal(dueAgain.body.counts.due, 0);
    assert.equal((await runs()).length, runsBeforeDue + 1, 'второй вызов не записал лишний прогон');

    // Негативные входы.
    assert.equal((await check({ scope: 'every' })).status, 422);
    assert.equal((await request('POST', '/rita/integrity/schedules', 'admin', { name: 'x', intervalMinutes: 1 })).status, 422);
    assert.equal((await request('POST', '/rita/integrity/schedules', 'admin', { name: 'ночная сверка', intervalMinutes: 60 })).status, 409);
    assert.equal((await request('GET', '/rita/integrity/runs/ichk-does-not-exist-1', 'admin')).status, 404);
    assert.equal((await request('PUT', '/rita/integrity/schedules/isch-does-not-exist-1', 'admin', { enabled: false })).status, 404);
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
    rmSync(fixtures, { recursive: true, force: true });
  }
});
