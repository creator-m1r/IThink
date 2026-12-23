// Итоговая приёмка админ-панели реестра Риты (этап 60): один сквозной сценарий на настоящем PHP-сервере,
// SQLite и живых файлах: кандидат → проверка → подтверждение → подготовка → активация → использование → откат.
// Проверяются роли и негативные случаи, а «использование» — это реальные серверные пути, которые читают активное
// состояние (снимок зеркала, готовность, журнал аудита, целостность manifest), а не только строка active в базе.
// Исполнения алгоритма из реестра в ветке нет — это ограничение зафиксировано в отчёте и в руководстве, поэтому
// тест не выдаёт «Действует» за работу алгоритма и отдельно проверяет, что инвентаризация обработчиков не публикует.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { createHash } from 'node:crypto';
import { mkdtempSync, readFileSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const sha256 = (value) => createHash('sha256').update(value).digest('hex');
const freePort = async () => {
  const listener = net.createServer();
  listener.listen(0, '127.0.0.1');
  await once(listener, 'listening');
  const port = listener.address().port;
  await new Promise((resolve) => listener.close(resolve));
  return port;
};

test('итоговая приёмка: кандидат → проверка → подтверждение → подготовка → активация → использование → откат', { timeout: 180000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-acceptance-'));
  const env = {
    ...process.env,
    MIR_ENV_FILE: path.join(temp, 'no-env'),
    MIR_APP_ENV: 'test',
    MIR_DB_DRIVER: 'sqlite',
    MIR_AUTO_MIGRATE: '1',
    MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite'),
  };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const stamp = Date.now();
    const password = 'Accept-rita-123!';
    const accounts = {
      admin: `accept-admin-${stamp}@mir.test`,
      director: `accept-director-${stamp}@mir.test`,
      user: `accept-user-${stamp}@mir.test`,
    };
    execFileSync('php', ['scripts/create-admin.php', `--email=${accounts.admin}`, '--name=Администратор', '--roles=ADMIN', `--password=${password}`], { cwd: root, env, stdio: 'ignore' });
    execFileSync('php', ['scripts/create-admin.php', `--email=${accounts.director}`, '--name=Руководитель Центра', '--roles=CENTER_DIRECTOR', `--password=${password}`], { cwd: root, env, stdio: 'ignore' });

    const port = await freePort();
    const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));

    const jar = {};
    const request = async (method, route, as = null, body = null, extraHeaders = {}) => {
      const headers = { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...extraHeaders };
      if (as && jar[as]) headers.Cookie = jar[as];
      const response = await fetch(base + '/api/v1' + route, {
        method, headers, body: body !== null ? JSON.stringify(body) : undefined,
      });
      const cookie = response.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      const text = await response.text();
      let parsed = null;
      try { parsed = text ? JSON.parse(text) : null; } catch { parsed = null; }
      return { status: response.status, body: parsed, headers: response.headers, text };
    };
    const versions = async (as) => (await request('GET', '/rita/versions?limit=1000', as)).body.versions;
    const one = async (id, as) => (await versions(as)).find((v) => v.id === id);
    const createVersion = async (as, name, label, source) => request('POST', '/rita/versions', as, {
      kind: 'algorithm', name, label, state: 'draft', source,
    });

    // ── Роли. Гость и обычный человек не видят реестр, руководитель Центра готовит, но не активирует. ────────────
    assert.equal((await request('GET', '/rita/access', null)).status, 401, 'гость не видит даже своих прав');
    assert.equal((await request('GET', '/rita/versions', null)).status, 403, 'гостю реестр закрыт');

    await request('POST', '/auth/register', 'user', { name: 'Обычный человек', email: accounts.user, password: 'Accept-user-123!' });
    const userAccess = await request('GET', '/rita/access', 'user');
    assert.equal(userAccess.status, 200);
    assert.equal(userAccess.body.admin, false);
    assert.deepEqual(userAccess.body.permissions, [], 'у обычного человека нет областей реестра');
    assert.equal((await request('GET', '/rita/versions', 'user')).status, 403);
    assert.equal((await createVersion('user', 'accept-forbidden', '1.0.0', 'Rita/brain/knowledge/registry/RitaVersions.php')).status, 403);

    await request('POST', '/auth/login', 'director', { email: accounts.director, password });
    await request('POST', '/auth/login', 'admin', { email: accounts.admin, password });
    const directorAccess = await request('GET', '/rita/access', 'director');
    assert.deepEqual(directorAccess.body.permissions, ['view', 'candidate.create', 'confirm']);
    assert.deepEqual((await request('GET', '/rita/access', 'admin')).body.permissions,
      ['view', 'candidate.create', 'confirm', 'activate', 'rollback']);

    // ── 1. Кандидат: черновик версии, hash считается от вида, имени, номера и источника. ────────────────────────
    const source = 'Rita/brain/competences/engineering/RitaEngineer.php';
    const created = await createVersion('director', 'accept-load-model', '2.0.0', source);
    assert.equal(created.status, 201, JSON.stringify(created.body));
    const v1 = created.body.version;
    assert.equal(v1.state, 'draft');
    assert.equal(v1.hash, sha256(`algorithm:accept-load-model:2.0.0:${source}`), 'hash черновика по ручному расчёту');
    assert.ok(v1.author && v1.author !== '', 'автор записан из сессии');
    const producer = await createVersion('director', 'accept-beam-check', '2.0.0', source);
    assert.equal(producer.status, 201);
    const v2 = producer.body.version;

    // Кандидат-связь: beam-check зависит от load-model, связь ещё не подтверждена.
    const link = await request('POST', '/rita/version-links', 'director', {
      from: v2.id, to: v1.id, kind: 'depends', critical: true, state: 'open', note: 'проверить прочность',
    });
    assert.equal(link.status, 201, JSON.stringify(link.body));
    const linkId = link.body.link.id;

    // ── 2. Проверка: влияние видит цепочку, dryRun и блокировка ничего не меняют. ──────────────────────────────
    const blockedImpact = await request('GET', `/rita/versions/${v1.id}/impact`, 'director');
    assert.equal(blockedImpact.status, 200);
    assert.equal(blockedImpact.body.canChange, false, 'открытая критичная связь запрещает изменение');
    assert.equal(blockedImpact.body.algorithms[0].id, v2.id);
    assert.equal(blockedImpact.body.algorithms[0].depth, 1);
    assert.ok(blockedImpact.body.blocking.some((b) => b.reason === 'critical-dependency-open'));
    const blockedDry = await request('POST', `/rita/versions/${v1.id}/change`, 'admin', {
      action: 'activate', dryRun: true, expectedHash: v1.hash,
    });
    assert.equal(blockedDry.status, 200);
    assert.equal(blockedDry.body.applied, false, 'dryRun не применяет');
    assert.equal(blockedDry.body.canChange, false);
    assert.equal((await one(v1.id, 'admin')).state, 'draft', 'dryRun не изменил состояние');

    // Устаревший hash и изменение без подтверждения отклоняются без записи.
    const noHash = await request('POST', `/rita/versions/${v1.id}/change`, 'admin', { action: 'activate' });
    assert.equal(noHash.status, 422, JSON.stringify(noHash.body));
    assert.equal(noHash.body.code, 'VALIDATION_ERROR');
    const staleHash = await request('POST', `/rita/versions/${v1.id}/change`, 'admin', {
      action: 'activate', expectedHash: '0'.repeat(16),
    });
    assert.equal(staleHash.status, 409);
    assert.equal(staleHash.body.code, 'VERSION_CONFLICT');
    assert.equal(staleHash.body.details.currentHash, v1.hash);
    assert.equal((await one(v1.id, 'admin')).hash, v1.hash, 'конфликт не переписал hash');

    // Руководитель Центра не активирует и не откатывает — запрет на сервере, а не в интерфейсе.
    const deniedActivate = await request('POST', `/rita/versions/${v1.id}/change`, 'director', {
      action: 'activate', expectedHash: v1.hash,
    });
    assert.equal(deniedActivate.status, 403);
    assert.equal(deniedActivate.body.details.required, 'activate');
    const deniedRollback = await request('POST', `/rita/versions/${v1.id}/change`, 'director', {
      action: 'rollback', expectedHash: v1.hash,
    });
    assert.equal(deniedRollback.status, 403);
    assert.equal(deniedRollback.body.details.required, 'rollback');
    const deniedLog = await request('GET', `/rita/versions/${v1.id}/log`, 'director');
    assert.ok(!deniedLog.body.log.some((entry) => entry.action === 'change'), 'запрещённые действия не пишут журнал');

    // Пачка с чужим hash тоже не применяется целиком.
    const rejectedBulk = await request('POST', '/rita/versions/bulk', 'admin', {
      mode: 'apply', action: 'activate', items: [{ id: v1.id, expectedHash: '0'.repeat(16) }],
    });
    assert.equal(rejectedBulk.status, 409);
    assert.equal(rejectedBulk.body.code, 'BULK_REJECTED');
    assert.equal((await one(v1.id, 'admin')).state, 'draft', 'отклонённая пачка не оставила half-applied');

    // ── 3. Подтверждение: руководитель Центра закрывает связь, проверяет схему и целостность. ─────────────────
    const closed = await request('PUT', `/rita/version-links/${linkId}`, 'director', { state: 'closed', note: 'связь сверена' });
    assert.equal(closed.status, 200, JSON.stringify(closed.body));
    assert.equal(closed.body.link.state, 'closed');
    const allowedImpact = await request('GET', `/rita/versions/${v1.id}/impact`, 'director');
    assert.equal(allowedImpact.body.canChange, true, 'после подтверждения связь не блокирует');
    assert.equal(allowedImpact.body.counts.dependencies, 0);
    const allowedDry = await request('POST', `/rita/versions/${v1.id}/change`, 'admin', {
      action: 'activate', dryRun: true, expectedHash: v1.hash,
    });
    assert.equal(allowedDry.body.canChange, true);
    assert.equal(allowedDry.body.applied, false);
    assert.equal(allowedDry.body.runtimeApplied, false);
    assert.equal(allowedDry.body.scope, 'registry');
    const schema = await request('POST', '/rita/registry/schema', 'director', {});
    assert.ok(schema.status === 200 || schema.status === 201, JSON.stringify(schema.body));
    assert.equal(schema.body.changed, false, 'повторная миграция ничего не меняет');
    const firstCheck = await request('POST', '/rita/integrity/check', 'director', { scope: 'active' });
    assert.equal(firstCheck.status, 201, JSON.stringify(firstCheck.body));
    assert.equal(firstCheck.body.run.status, 'match');

    // ── 4. Подготовка: manifest-кандидат, проверка пачки и файла переноса без записи. ─────────────────────────
    const trustedFile = 'Rita/brain/competences/engineering/RitaEngineer.php';
    const trustedHash = createHash('sha256').update(readFileSync(path.join(root, trustedFile))).digest('hex');
    const manifest = await request('POST', '/rita/manifests', 'director', {
      kind: 'artifact', name: 'accept-engineer', version: '2.0.0', file: trustedFile, state: 'draft', source: 'commit:acceptance',
    });
    assert.equal(manifest.status, 201, JSON.stringify(manifest.body));
    const manifestId = manifest.body.manifest.id;
    assert.equal(manifest.body.manifest.hash, trustedHash, 'manifest фиксирует настоящий sha256 файла');
    assert.equal(manifest.body.manifest.verified, true);
    assert.equal(manifest.body.manifest.state, 'draft', 'manifest пока кандидат');

    const bulkValidate = await request('POST', '/rita/versions/bulk', 'director', {
      mode: 'validate', action: 'activate', items: [{ id: v1.id, expectedHash: v1.hash }],
    });
    assert.equal(bulkValidate.status, 200, JSON.stringify(bulkValidate.body));
    assert.equal(bulkValidate.body.readOnly, true);
    assert.equal(bulkValidate.body.applied, false, 'validate ничего не применяет');
    assert.equal((await one(v1.id, 'director')).state, 'draft');

    const exported = await request('GET', '/rita/registry/export', 'admin');
    assert.equal(exported.status, 200);
    const beforeImport = (await versions('admin')).length;
    const importValidate = await request('POST', '/rita/registry/import', 'director', { mode: 'validate', document: exported.body });
    assert.equal(importValidate.status, 200, JSON.stringify(importValidate.body));
    assert.equal(importValidate.body.applied, false);
    assert.equal((await versions('admin')).length, beforeImport, 'проверка файла не создала записей');

    // Негатив: путь за пределы доверенных каталогов отвергается.
    const traversal = await request('POST', '/rita/manifests', 'director', {
      kind: 'artifact', name: 'accept-traversal', version: '1.0.0', file: '../../etc/passwd', state: 'draft', source: 'commit:acceptance',
    });
    assert.equal(traversal.status, 422);
    assert.equal(traversal.body.code, 'VALIDATION_ERROR');

    // Учётное состояние нового реестра отдельно от указателя исполняемого обработчика.
    const beamInput = { spanMm: 1000, widthMm: 100, heightMm: 20, loadN: 1000, material: { E: 200000, yield: 245 } };
    const beamBefore = await request('POST', '/rita/engineer/beam', null, beamInput);
    assert.equal(beamBefore.status, 200);
    const namedBeam = await createVersion('director', 'rita.engineer.beam', 'audit-only', 'Rita/brain/competences/engineering/RitaEngineer.php');
    assert.equal(namedBeam.status, 201, JSON.stringify(namedBeam.body));
    const namedBeamActivation = await request('POST', `/rita/versions/${namedBeam.body.version.id}/change`, 'admin', {
      action: 'activate', expectedHash: namedBeam.body.version.hash,
    });
    assert.equal(namedBeamActivation.status, 200, JSON.stringify(namedBeamActivation.body));
    assert.equal(namedBeamActivation.body.runtimeApplied, false, 'учётный реестр явно сообщает, что обработчик не переключён');
    assert.equal(namedBeamActivation.body.scope, 'registry');
    const namedBeamResult = await request('POST', '/rita/engineer/beam', null, beamInput);
    assert.equal(namedBeamResult.status, 200);
    assert.deepEqual(namedBeamResult.body, beamBefore.body, 'даже совпадение имени не активирует исполняемую версию');
    const namedBeamRollback = await request('POST', `/rita/versions/${namedBeam.body.version.id}/change`, 'admin', {
      action: 'rollback', expectedHash: namedBeamActivation.body.version.hash,
    });
    assert.equal(namedBeamRollback.status, 200, JSON.stringify(namedBeamRollback.body));

    // ── 5. Активация: только ADMIN, hash подтверждён, состояние меняется серверным путём. ────────────────────
    const activated = await request('POST', `/rita/versions/${v1.id}/change`, 'admin', {
      action: 'activate', expectedHash: v1.hash,
    });
    assert.equal(activated.status, 200, JSON.stringify(activated.body));
    const activeV1 = activated.body.version;
    assert.equal(activeV1.state, 'active');
    assert.notEqual(activeV1.hash, v1.hash, 'активация получила новый hash');
    assert.equal(activated.body.previousHash, v1.hash);
    assert.notEqual(activeV1.author, v1.author, 'автор смены состояния — из сессии администратора');

    const activatedV2 = await request('POST', `/rita/versions/${v2.id}/change`, 'admin', {
      action: 'activate', expectedHash: v2.hash,
    });
    assert.equal(activatedV2.status, 200, JSON.stringify(activatedV2.body));
    const activeV2 = activatedV2.body.version;
    assert.equal(activeV2.state, 'active');

    const beamAfter = await request('POST', '/rita/engineer/beam', null, beamInput);
    assert.equal(beamAfter.status, 200);
    assert.deepEqual(beamAfter.body, beamBefore.body, 'учётная активация сама не переключает исполняемую версию балки');

    const manifestActive = await request('POST', `/rita/manifests/${manifestId}/activate`, 'admin', {});
    assert.equal(manifestActive.status, 200, JSON.stringify(manifestActive.body));
    assert.equal(manifestActive.body.applied, true);
    assert.equal(manifestActive.body.manifest.state, 'active');
    assert.equal(manifestActive.body.manifest.trusted, true, 'активный manifest сверен с файлом');

    // ── 6. Использование: активное состояние читают настоящие серверные пути. ────────────────────────────────
    const snapshot = await request('GET', '/rita/registry/snapshot', 'admin');
    assert.equal(snapshot.status, 200);
    assert.equal(snapshot.body.counts.active, 2, 'снимок зеркала видит обе действующие версии');
    const group = snapshot.body.algorithms.find((a) => a.kind === 'algorithm' && a.name === 'accept-load-model');
    assert.ok(group, 'снимок содержит алгоритм');
    const snapVersion = group.versions.find((v) => v.label === '2.0.0');
    assert.equal(snapVersion.state, 'active');
    assert.equal(snapVersion.hash, activeV1.hash, 'снимок отдаёт hash действующей версии');
    const etag = snapshot.headers.get('etag');
    assert.ok(etag, 'снимок опознаёт изменение через ETag');
    const notModified = await request('GET', '/rita/registry/snapshot', 'admin', null, { 'If-None-Match': etag });
    assert.equal(notModified.status, 304, 'неизменённый реестр не перекачивается');

    const health = await request('GET', '/rita/registry/health', 'admin');
    assert.equal(health.status, 200);
    assert.equal(health.body.status, 'healthy');
    assert.equal(health.body.ready, true);
    assert.equal(health.body.counts.active, 2);
    const ready = await fetch(base + '/health/ready');
    const readyBody = await ready.json();
    assert.equal(readyBody.checks.rita_registry.status, 'healthy', 'общая готовность учитывает реестр');
    assert.equal(readyBody.checks.rita_registry.active, 2);

    const integrity = await request('POST', '/rita/integrity/check', 'director', { scope: 'active', runKey: `accept-${stamp}` });
    assert.equal(integrity.status, 201, JSON.stringify(integrity.body));
    assert.equal(integrity.body.run.status, 'match', 'действующий manifest совпадает с настоящим файлом');
    assert.equal(integrity.body.run.counts.checked, 1);
    assert.equal(integrity.body.run.counts.match, 1);
    const drift = await request('GET', '/rita/drift?state=active', 'admin');
    assert.equal(drift.body.status, 'ok');
    assert.equal(drift.body.counts.activeDrift, 0);

    const audit = await request('GET', `/rita/audit?subject=${encodeURIComponent(v1.id)}&limit=1000`, 'admin');
    assert.equal(audit.status, 200);
    const actions = audit.body.records.map((r) => r.action);
    assert.ok(actions.includes('create') && actions.includes('change'), 'журнал сохраняет создание и смену состояния');
    const changeRecord = audit.body.records.find((r) => r.action === 'change' && r.hash === activeV1.hash);
    assert.ok(changeRecord, 'смена состояния записана с новым hash');
    assert.equal(changeRecord.actor, activeV1.author, 'автор смены — администратор из RequestContext');
    const manifestAudit = await request('GET', `/rita/audit?subject=${encodeURIComponent(manifestId)}&limit=1000`, 'admin');
    assert.ok(manifestAudit.body.records.some((r) => r.action === 'activate'), 'активация manifest в журнале');

    const handlers = await request('GET', '/rita/handlers', 'admin');
    assert.equal(handlers.body.published, false, 'обработчики не публикуются автоматически');
    assert.equal(handlers.body.registeredCount, 0, 'зарегистрированных обработчиков нет');
    assert.ok(handlers.body.classes.some((c) => c.class === 'RitaEngineer'));

    const exportActive = await request('GET', '/rita/registry/export', 'admin');
    assert.ok(exportActive.body.versions.some((v) => v.id === v1.id && v.state === 'active'), 'выгрузка видит действующую версию');

    // ── 7. Откат: новое изменение с новым hash, история и журнал остаются. ───────────────────────────────────
    const rolledV2 = await request('POST', `/rita/versions/${v2.id}/change`, 'admin', {
      action: 'rollback', expectedHash: activeV2.hash,
    });
    assert.equal(rolledV2.status, 200, JSON.stringify(rolledV2.body));
    assert.equal(rolledV2.body.version.state, 'draft');
    const rolledV1 = await request('POST', `/rita/versions/${v1.id}/change`, 'admin', {
      action: 'rollback', expectedHash: activeV1.hash,
    });
    assert.equal(rolledV1.status, 200, JSON.stringify(rolledV1.body));
    assert.equal(rolledV1.body.version.state, 'draft');
    assert.notEqual(rolledV1.body.version.hash, activeV1.hash, 'откат — новое изменение, а не возврат старого hash');
    assert.equal(rolledV1.body.previousHash, activeV1.hash);

    const retiredManifest = await request('POST', `/rita/manifests/${manifestId}/retire`, 'admin', {});
    assert.equal(retiredManifest.status, 200);
    assert.equal(retiredManifest.body.manifest.state, 'retired');

    const afterSnapshot = await request('GET', '/rita/registry/snapshot', 'admin');
    assert.equal(afterSnapshot.body.counts.active, 0, 'после отката действующих версий нет');
    const afterHealth = await request('GET', '/rita/registry/health', 'admin');
    assert.equal(afterHealth.status, 200);
    assert.equal(afterHealth.body.status, 'degraded', 'без действующей версии реестр degraded, но отвечает');
    assert.equal(afterHealth.body.ready, true);
    const readyAfter = await (await fetch(base + '/health/ready')).json();
    assert.equal(readyAfter.checks.rita_registry.status, 'degraded');
    assert.equal(readyAfter.checks.rita_registry.ok, true, 'degraded не роняет общую готовность');

    const historyAfter = await request('GET', `/rita/versions/${v1.id}/log`, 'admin');
    const changeActions = historyAfter.body.log.filter((entry) => entry.action === 'change').map((entry) => entry.detail.action);
    assert.equal(changeActions.length, 2, 'журнал помнит обе смены состояния');
    assert.ok(changeActions.includes('activate') && changeActions.includes('rollback'), 'журнал помнит активацию и откат');
    assert.equal((await one(v1.id, 'admin')).state, 'draft');

    // ── 8. Негативные случаи: повтор, неверный адрес, отсутствующая запись. ─────────────────────────────────
    const duplicate = await createVersion('admin', 'accept-load-model', '2.0.0', source);
    assert.equal(duplicate.status, 409);
    assert.equal(duplicate.body.code, 'VERSION_EXISTS');
    const invalidId = await request('GET', '/rita/versions/bad$id$1/impact', 'admin');
    assert.equal(invalidId.status, 422);
    assert.equal(invalidId.body.code, 'INVALID_ID');
    assert.equal(invalidId.body.details.resource, 'versions');
    const missing = await request('GET', '/rita/versions/ver-00000000000000-deadbeef/impact', 'admin');
    assert.equal(missing.status, 404);
    assert.equal(missing.body.code, 'NOT_FOUND');
  } finally {
    if (server) server.kill('SIGTERM');
    rmSync(temp, { recursive: true, force: true });
  }
});
