// Анализ влияния версии Риты (Rita/brain/knowledge/registry/RitaVersions.php): ответ строится по реестру связей
// rita_version / rita_version_link. Проверяем цепочку зависимостей, изолированный узел, отсутствующую
// зависимость и запрет изменения при незакрытой критичной связи; права — только администратору.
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

test('влияние версии: цепочка, изолированный узел, отсутствующая зависимость, запрет изменения', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-versions-'));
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

    // Только администратору.
    assert.equal((await request('GET', '/rita/versions')).status, 403);
    await request('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    assert.equal((await request('GET', '/rita/versions', 'vera')).status, 403);
    assert.equal((await request('GET', '/rita/versions/ver-anything-01/impact', 'vera')).status, 403);
    await request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });

    const create = async (kind, name, label, state = 'draft') => {
      const r = await request('POST', '/rita/versions', 'admin', { kind, name, label, state, source: 'Rita/brain/knowledge/registry/RitaVersions.php' });
      assert.equal(r.status, 201, `${kind}:${name} — ${JSON.stringify(r.body)}`);
      assert.equal(r.body.version.kind, kind);
      assert.equal(r.body.version.name, name);
      assert.equal(r.body.version.state, state);
      assert.match(r.body.version.hash, /^[a-f0-9]{64}$/);
      assert.equal(r.body.version.source, 'Rita/brain/knowledge/registry/RitaVersions.php');
      assert.ok(r.body.version.author, 'автор записан сервером');
      return r.body.version;
    };
    const link = async (from, to, critical = true) => {
      const r = await request('POST', '/rita/version-links', 'admin', { from, to, kind: 'depends', critical });
      assert.equal(r.status, 201, JSON.stringify(r.body));
      return r.body.link;
    };
    const close = async (id) => {
      const r = await request('PUT', `/rita/version-links/${id}`, 'admin', { state: 'closed' });
      assert.equal(r.status, 200, JSON.stringify(r.body));
      assert.equal(r.body.link.state, 'closed');
    };

    // Цепочка: beam → loads → safety. Рядом — изолированный узел и похожее по имени правило, не связанное с цепочкой.
    const beam = await create('algorithm', 'beam-check', '1.0.0');
    const loads = await create('algorithm', 'load-model', '2.0.0');
    const safety = await create('setting', 'safety-factor', '1.0.0');
    const isolated = await create('algorithm', 'isolated-check', '1.0.0');
    const orphan = await create('setting', 'missing-links', '1.0.0');
    const similar = await create('setting', 'safety-factor-other', '1.0.0');
    await create('setting', 'safety-factor', '1.0.1'); // вторая версия того же правила — в цепочку не входит
    const beamLoads = await link(beam.id, loads.id, true);
    const loadsSafety = await link(loads.id, safety.id, true);
    const missing = await link(orphan.id, 'ver-missing-0001', true);

    // Цепочка зависимостей до safety: прямые зависимые (loads) и транзитивный (beam); настройки — пусто.
    let impact = await request('GET', `/rita/versions/${safety.id}/impact`, 'admin');
    assert.equal(impact.status, 200);
    assert.equal(impact.cache, 'no-store');
    assert.equal(impact.body.format, 'rita-version-impact/1');
    assert.equal(impact.body.source, 'registry');
    assert.equal(impact.body.readOnly, true);
    assert.equal(impact.body.version.id, safety.id);
    assert.deepEqual(impact.body.algorithms.map((a) => a.name), ['load-model', 'beam-check']);
    assert.deepEqual(impact.body.algorithms.map((a) => a.depth), [1, 2]);
    assert.deepEqual(impact.body.settings, []);
    assert.deepEqual(impact.body.dependents.map((d) => d.id), [loads.id, beam.id]);
    assert.deepEqual(impact.body.dependents[1].path, [safety.id, loads.id, beam.id]);
    assert.ok(!impact.body.dependents.some((d) => d.id === similar.id), 'несвязанная версия не попадает');
    assert.ok(!impact.body.dependents.some((d) => d.id === beam.id && d.state !== 'draft'));
    assert.deepEqual(impact.body.dependencies, []);
    assert.equal(impact.body.counts.algorithms, 2);
    assert.equal(impact.body.canChange, false, 'открытая критичная связь запрещает изменение');
    assert.ok(impact.body.blocking.some((b) => b.reason === 'critical-dependency-open' && b.link === loadsSafety.id));
    assert.ok(impact.body.blocking.some((b) => b.reason === 'critical-dependency-open' && b.link === beamLoads.id), 'запрет видит всю цепочку');

    // Dry run показывает то же, ничего не меняя.
    const dry = await request('POST', `/rita/versions/${safety.id}/change`, 'admin', { action: 'activate', dryRun: true, expectedHash: safety.hash });
    assert.equal(dry.status, 200);
    assert.equal(dry.body.applied, false);
    assert.equal(dry.body.canChange, false);
    assert.equal((await request('POST', `/rita/versions/${safety.id}/change`, 'admin', { action: 'activate', expectedHash: safety.hash })).status, 409);

    // Закрываем критичные связи; анализ по-прежнему видит цепочку, но изменение разрешено.
    await close(loadsSafety.id);
    impact = await request('GET', `/rita/versions/${safety.id}/impact`, 'admin');
    assert.equal(impact.body.canChange, false, 'вторая незакрытая связь цепочки ещё держит');
    await close(beamLoads.id);
    impact = await request('GET', `/rita/versions/${safety.id}/impact`, 'admin');
    assert.equal(impact.body.canChange, true);
    assert.deepEqual(impact.body.blocking, []);
    assert.deepEqual(impact.body.algorithms.map((a) => a.name), ['load-model', 'beam-check']);

    const changed = await request('POST', `/rita/versions/${safety.id}/change`, 'admin', { action: 'activate', expectedHash: safety.hash });
    assert.equal(changed.status, 200);
    assert.equal(changed.body.applied, true);
    assert.equal(changed.body.version.state, 'active');
    assert.notEqual(changed.body.version.hash, safety.hash, 'состояние меняется вместе с hash');
    assert.match(changed.body.version.hash, /^[a-f0-9]{64}$/);
    assert.equal(changed.body.version.source, 'Rita/brain/knowledge/registry/RitaVersions.php');
    assert.equal(changed.body.impact.canChange, true);

    // Журнал: hash, источник и автор у изменения.
    const log = await request('GET', `/rita/versions/${safety.id}/log`, 'admin');
    assert.equal(log.status, 200);
    const changeEntry = log.body.log.find((e) => e.action === 'change');
    assert.ok(changeEntry, 'изменение записано в журнал');
    assert.equal(changeEntry.detail.to, 'active');
    assert.equal(changeEntry.detail.hash, changed.body.version.hash);
    assert.equal(changeEntry.detail.source, safety.source);
    assert.ok(changeEntry.author);

    // Изолированный узел: ни зависимых, ни зависимостей — менять можно.
    const alone = await request('GET', `/rita/versions/${isolated.id}/impact`, 'admin');
    assert.equal(alone.status, 200);
    assert.deepEqual(alone.body.dependents, []);
    assert.deepEqual(alone.body.algorithms, []);
    assert.deepEqual(alone.body.settings, []);
    assert.deepEqual(alone.body.dependencies, []);
    assert.deepEqual(alone.body.blocking, []);
    assert.equal(alone.body.canChange, true);
    assert.equal((await request('POST', `/rita/versions/${isolated.id}/change`, 'admin', { action: 'activate', expectedHash: isolated.hash })).status, 200);
    const logs = await request('GET', `/rita/versions/${isolated.id}/log`, 'admin');
    assert.ok(logs.body.log.some((e) => e.action === 'change' && e.detail.to === 'active'));

    // Отсутствующая зависимость: показана в missing и запрещает изменение.
    const miss = await request('GET', `/rita/versions/${orphan.id}/impact`, 'admin');
    assert.equal(miss.status, 200);
    assert.equal(miss.body.dependencies.length, 1);
    assert.equal(miss.body.dependencies[0].to, 'ver-missing-0001');
    assert.equal(miss.body.dependencies[0].missing, true);
    assert.equal(miss.body.missing.length, 1);
    assert.equal(miss.body.missing[0].link, missing.id);
    assert.equal(miss.body.canChange, false);
    assert.ok(miss.body.blocking.some((b) => b.reason === 'missing-critical-dependency'));
    const blocked = await request('POST', `/rita/versions/${orphan.id}/change`, 'admin', { action: 'activate', expectedHash: orphan.hash });
    assert.equal(blocked.status, 409);
    assert.equal(blocked.body.code, 'VERSION_IMPACT_BLOCKED');
    assert.equal(blocked.body.details.impact.canChange, false);
    assert.equal(blocked.body.details.impact.missing[0].to, 'ver-missing-0001');

    // Негативные входы: повтор версии, связь на себя, неизвестная связь и версия.
    assert.equal((await request('POST', '/rita/versions', 'admin', { kind: 'algorithm', name: 'beam-check', label: '1.0.0', source: 'x.php' })).status, 409);
    assert.equal((await request('POST', '/rita/version-links', 'admin', { from: beam.id, to: beam.id, critical: true })).status, 422);
    assert.equal((await request('PUT', '/rita/version-links/lnk-does-not-exist-1', 'admin', { state: 'closed' })).status, 404);
    assert.equal((await request('GET', '/rita/versions/ver-does-not-exist-01/impact', 'admin')).status, 404);
    assert.equal((await request('POST', `/rita/versions/${isolated.id}/change`, 'admin', { action: 'unknown' })).status, 422);
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
