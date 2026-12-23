// Гранулярные права админ-панели Риты (Rita/brain/infra/RitaAccess.php, RitaEngineRouter.php): поверх действующих
// ADMIN_ROLES области «просмотр», «создание кандидатов», «подтверждение», «активация» и «откат». Проверяем
// настоящим PHP-сервером и SQLite: роль без активации видит реестр, создаёт и подтверждает, но получает 403 на
// активацию и откат и не обходит запрет через черновик сразу в active, пачку или импорт. Администратор — полный
// доступ. Запрещённое действие не пишет ни состояния, ни журнала.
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

test('гранулярные права: просмотр, кандидаты, подтверждение, активация, откат', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-rights-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const stamp = Date.now();
    const password = 'Admin-rita-123!';
    const accounts = {
      super: `rights-super-${stamp}@mir.test`,
      admin: `rights-admin-${stamp}@mir.test`,
      director: `rights-director-${stamp}@mir.test`,
    };
    execFileSync('php', ['scripts/create-admin.php', `--email=${accounts.super}`, '--name=Суперадмин', '--roles=SUPER_ADMIN', `--password=${password}`], { cwd: root, env, stdio: 'ignore' });
    execFileSync('php', ['scripts/create-admin.php', `--email=${accounts.admin}`, '--name=Администратор', '--roles=ADMIN', `--password=${password}`], { cwd: root, env, stdio: 'ignore' });
    execFileSync('php', ['scripts/create-admin.php', `--email=${accounts.director}`, '--name=Руководитель Центра', '--roles=CENTER_DIRECTOR', `--password=${password}`], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));

    const jar = {};
    const request = async (method, route, as, body) => {
      const r = await fetch(base + '/api/v1' + route, { method, headers: {
        'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) },
        body: body ? JSON.stringify(body) : undefined });
      const cookie = r.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null) };
    };
    const create = async (as, name, state = 'draft') => {
      const r = await request('POST', '/rita/versions', as, { kind: 'algorithm', name, label: '1.0.0', state, source: 'Rita/brain/infra/RitaAccess.php' });
      return r;
    };

    // Гость не видит даже собственных прав; обычный человек — не администратор и реестр ему закрыт.
    assert.equal((await request('GET', '/rita/access', 'guest')).status, 401, 'права — после входа');
    await request('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-rights-${stamp}@mir.test`, password: 'Rita-test-123!' });
    const veraAccess = await request('GET', '/rita/access', 'vera');
    assert.equal(veraAccess.status, 200);
    assert.equal(veraAccess.body.admin, false, 'обычный человек не администратор');
    assert.deepEqual(veraAccess.body.permissions, [], 'областей прав у обычного человека нет');
    assert.equal((await request('GET', '/rita/versions', 'vera')).status, 403, 'просмотр реестра — только администратору');

    await request('POST', '/auth/login', 'director', { email: accounts.director, password });
    await request('POST', '/auth/login', 'admin', { email: accounts.admin, password });
    await request('POST', '/auth/login', 'super', { email: accounts.super, password });

    // 1. Руководитель Центра — администратор, но без активации и отката.
    const dirAccess = await request('GET', '/rita/access', 'director');
    assert.equal(dirAccess.status, 200);
    assert.equal(dirAccess.body.format, 'rita-access/1');
    assert.equal(dirAccess.body.admin, true);
    assert.deepEqual(dirAccess.body.permissions, ['view', 'candidate.create', 'confirm']);
    const area = Object.fromEntries(dirAccess.body.areas.map((a) => [a.code, a.allowed]));
    assert.equal(area.view, true);
    assert.equal(area['candidate.create'], true);
    assert.equal(area.confirm, true);
    assert.equal(area.activate, false);
    assert.equal(area.rollback, false);

    // Просмотр доступен: список версий, журнал, инвентаризация обработчиков.
    assert.equal((await request('GET', '/rita/versions', 'director')).status, 200);
    assert.equal((await request('GET', '/rita/audit', 'director')).status, 200);
    assert.equal((await request('GET', '/rita/handlers', 'director')).status, 200);

    // 2. Создание кандидата и подтверждение связи доступны.
    const candidate = await create('director', 'rights-candidate', 'draft');
    assert.equal(candidate.status, 201, JSON.stringify(candidate.body));
    assert.equal(candidate.body.version.state, 'draft');
    const second = await create('director', 'rights-target', 'draft');
    assert.equal(second.status, 201);
    const link = await request('POST', '/rita/version-links', 'director', { from: candidate.body.version.id, to: second.body.version.id, kind: 'depends', critical: true, state: 'open' });
    assert.equal(link.status, 201, JSON.stringify(link.body));
    const closed = await request('PUT', `/rita/version-links/${link.body.link.id}`, 'director', { state: 'closed', note: 'зависимость сверена' });
    assert.equal(closed.status, 200, 'подтверждение связи доступно роли с confirm');

    // 3. Активация и откат запрещены — 403, состояние не меняется.
    const before = await request('GET', '/rita/versions', 'director');
    const candidateNow = before.body.versions.find((v) => v.id === candidate.body.version.id);
    const deniedActivate = await request('POST', `/rita/versions/${candidate.body.version.id}/change`, 'director', { action: 'activate', expectedHash: candidateNow.hash });
    assert.equal(deniedActivate.status, 403, JSON.stringify(deniedActivate.body));
    assert.equal(deniedActivate.body.code, 'PERMISSION_DENIED');
    assert.equal(deniedActivate.body.details.required, 'activate');
    const deniedRollback = await request('POST', `/rita/versions/${candidate.body.version.id}/change`, 'director', { action: 'rollback', expectedHash: candidateNow.hash });
    assert.equal(deniedRollback.status, 403, JSON.stringify(deniedRollback.body));
    assert.equal(deniedRollback.body.details.required, 'rollback');

    const after = await request('GET', '/rita/versions', 'director');
    assert.equal(after.body.versions.find((v) => v.id === candidate.body.version.id).state, 'draft', 'запрещённая активация не изменила состояние');
    assert.equal(after.body.versions.find((v) => v.id === candidate.body.version.id).hash, candidateNow.hash, 'hash не переписан');
    const log = await request('GET', `/rita/versions/${candidate.body.version.id}/log`, 'director');
    assert.equal(log.status, 200);
    assert.ok(!log.body.log.some((r) => r.action === 'change'), 'запрещённые действия не пишут журнал изменений');

    // 4. Обход через «сразу active», пачку и импорт закрыт.
    const activeCreate = await create('director', 'rights-bypass-active', 'active');
    assert.equal(activeCreate.status, 403, 'нельзя создать действующую версию без права активации');
    assert.equal(activeCreate.body.details.required, 'activate');
    const bulk = await request('POST', '/rita/versions/bulk', 'director', {
      mode: 'apply', action: 'activate', items: [{ id: candidate.body.version.id, expectedHash: candidateNow.hash }] });
    assert.equal(bulk.status, 403, 'пачка не обходит запрет активации');
    assert.equal(bulk.body.details.required, 'activate');

    const adminList = await request('GET', '/rita/versions', 'admin');
    const adminCandidate = adminList.body.versions.find((v) => v.id === candidate.body.version.id);
    assert.equal(adminCandidate.state, 'draft', 'после запрещённой пачки версия всё ещё черновик');
    // Настоящая действующая версия от администратора: выгрузка с ней не должна применяться ограниченной ролью.
    const adminSource = await create('admin', 'rights-import-source', 'draft');
    assert.equal(adminSource.status, 201);
    const adminSourceActive = await request('POST', `/rita/versions/${adminSource.body.version.id}/change`, 'admin', { action: 'activate', expectedHash: adminSource.body.version.hash });
    assert.equal(adminSourceActive.status, 200, JSON.stringify(adminSourceActive.body));
    const exportDoc = await request('GET', '/rita/registry/export', 'admin');
    assert.equal(exportDoc.status, 200);
    assert.ok(exportDoc.body.versions.some((v) => v.state === 'active'), 'в файле есть действующая версия');
    const foreign = await request('POST', '/rita/registry/import', 'director', { mode: 'apply', document: exportDoc.body });
    assert.equal(foreign.status, 403, 'импорт с действующими версиями требует активации');
    assert.equal(foreign.body.details.required, 'activate');
    const validate = await request('POST', '/rita/registry/import', 'director', { mode: 'validate', document: exportDoc.body });
    assert.equal(validate.status, 200, 'проверка файла — просмотр, без записи');

    // 5. Manifest: кандидат можно зарегистрировать, активировать — нет.
    const manifestActive = await request('POST', '/rita/manifests', 'director', { kind: 'artifact', name: 'rights-active', version: '1.0.0', file: 'Rita/brain/infra/RitaAccess.php', state: 'active', source: 'commit:test' });
    assert.equal(manifestActive.status, 403, 'активный manifest без права активации не регистрируется');
    assert.equal(manifestActive.body.details.required, 'activate');
    const manifestDraft = await request('POST', '/rita/manifests', 'director', { kind: 'artifact', name: 'rights-draft', version: '1.0.0', file: 'Rita/brain/infra/RitaAccess.php', state: 'draft', source: 'commit:test' });
    assert.equal(manifestDraft.status, 201, JSON.stringify(manifestDraft.body));
    const manifestId = manifestDraft.body.manifest.id;
    const manifestActivate = await request('POST', `/rita/manifests/${manifestId}/activate`, 'director', {});
    assert.equal(manifestActivate.status, 403, 'активация manifest запрещена');
    assert.equal(manifestActivate.body.details.required, 'activate');
    const manifestRebase = await request('POST', `/rita/manifests/${manifestId}/rebaseline`, 'director', { version: '1.0.1', source: 'commit:test' });
    assert.equal(manifestRebase.status, 403, 'rebaseline делает manifest активным и тоже требует активации');
    assert.equal(manifestRebase.body.details.required, 'activate');

    // 6. Администратор — полный доступ: все области и все действия проходят.
    const adminAccess = await request('GET', '/rita/access', 'admin');
    assert.equal(adminAccess.body.admin, true);
    assert.deepEqual(adminAccess.body.permissions, ['view', 'candidate.create', 'confirm', 'activate', 'rollback']);
    const adminCandidateCreate = await create('admin', 'rights-admin-full', 'draft');
    assert.equal(adminCandidateCreate.status, 201);
    let current = adminCandidateCreate.body.version;
    for (const action of ['activate', 'rollback', 'retire']) {
      const r = await request('POST', `/rita/versions/${current.id}/change`, 'admin', { action, expectedHash: current.hash });
      assert.equal(r.status, 200, `${action}: ${JSON.stringify(r.body)}`);
      current = r.body.version;
    }
    assert.equal(current.state, 'retired');
    const adminManifestActivate = await request('POST', `/rita/manifests/${manifestId}/activate`, 'admin', {});
    assert.equal(adminManifestActivate.status, 200, JSON.stringify(adminManifestActivate.body));
    assert.equal(adminManifestActivate.body.manifest.state, 'active');

    // 7. Суперадминистратор тоже получает полный набор, а чужие роли не расширяют права.
    const superAccess = await request('GET', '/rita/access', 'super');
    assert.deepEqual(superAccess.body.permissions, ['view', 'candidate.create', 'confirm', 'activate', 'rollback']);
  } finally {
    if (server) server.kill('SIGTERM');
    rmSync(temp, { recursive: true, force: true });
  }
});
