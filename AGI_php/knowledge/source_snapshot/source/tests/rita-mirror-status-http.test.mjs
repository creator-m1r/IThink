// API состояния зеркала памяти и алгоритмов (Rita/brain/api/RitaMirrorRouter.php + RitaMirrorStatus.php).
// Проверяется настоящий HTTP-путь с действующим RequestContext: гость, обычный пользователь,
// администратор, чужая и недоступная реплика, границы пользователя/проекта и отсутствие секретов.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const SECRETS = ['SECRET_MANIFEST_7f31', 'SECRET_REASON_8a42', 'SECRET_EVIDENCE_9b53', 'SECRET_STORAGE_c064'];

test('состояние зеркала: права, границы пользователя и проекта, недоступная реплика, без секретов', { timeout: 120000 }, async (t) => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-mirror-status-'));
  const env = {
    ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite',
    MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite'), MIR_FILE_STORAGE_PATH: path.join(temp, 'files'),
    MIR_KEY_PROVIDER: 'local', MIR_STAFF_MFA_REQUIRED: '0', MIR_MAIL_TRANSPORT: 'off', MIR_JOBS_INLINE: '1',
  };
  let server, logs = '';
  const sql = (query, params = []) => JSON.parse(execFileSync('php', ['-r', '$p=new PDO("sqlite:".getenv("MIR_DB_SQLITE_PATH"));$s=$p->prepare($argv[1]);$s->execute(json_decode($argv[2],true));echo json_encode($s->fetchAll(PDO::FETCH_ASSOC));', query, JSON.stringify(params)], { cwd: root, env }).toString() || '[]');
  const statements = [];
  const insert = (table, row) => {
    const keys = Object.keys(row);
    statements.push([`INSERT INTO ${table} (${keys.join(', ')}) VALUES (${keys.map((k) => ':' + k).join(', ')})`, row]);
  };
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const adminEmail = `mirror-admin-${Date.now()}@mir.test`, adminPassword = 'Mirror-status-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
    const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const port = l.address().port; await new Promise((r) => l.close(r));
    const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    server.stderr.on('data', (c) => { logs += c; });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));

    const jar = {};
    const request = async (method, route, as, body) => {
      const headers = { 'X-Requested-With': 'MIRApi', ...(body === undefined ? {} : { 'Content-Type': 'application/json' }), ...(as && jar[as] ? { Cookie: jar[as] } : {}) };
      const r = await fetch(base + '/api/v1' + route, { method, headers, ...(body === undefined ? {} : { body: JSON.stringify(body) }) });
      const cookie = r.headers.get('set-cookie'); if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null) };
    };
    const ids = {};
    for (const who of ['owner', 'member', 'stranger']) {
      const r = await request('POST', '/auth/register', who, { name: `Пользователь ${who}`, email: `${who}-${Date.now()}@mir.test`, password: 'Mirror-test-123!' });
      assert.ok(r.status < 300, `register ${who}: ${r.status} ${JSON.stringify(r.body)}`);
      ids[who] = r.body.user?.user?.id || r.body.user?.id;
    }
    await request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });
    const adminId = (await request('GET', '/engineering/me', 'admin')).body.user.id;
    assert.ok(adminId && ids.owner && ids.member && ids.stranger);

    const now = new Date();
    const at = (secondsAgo = 0) => new Date(now.getTime() - secondsAgo * 1000).toISOString().replace(/\.\d+Z$/, 'Z');

    // Команда проекта: owner — владелец организации, member — участник, stranger — снаружи.
    insert('mir_organizations', { organization_id: 'org_mirror_team', name: 'Команда зеркала', owner_id: ids.owner, created_at: at(3600), updated_at: at(3600) });
    insert('mir_organization_members', { organization_id: 'org_mirror_team', user_id: ids.member, org_role: 'ENGINEER', added_at: at(3600) });
    statements.push(['CREATE TABLE IF NOT EXISTS mir_team_projects (project_id VARCHAR(80) PRIMARY KEY, organization_id VARCHAR(64) NOT NULL, created_by VARCHAR(64), created_at VARCHAR(40) NOT NULL)']);
    insert('mir_team_projects', { project_id: 'prj_mirror', organization_id: 'org_mirror_team', created_by: ids.owner, created_at: at(3600) });

    const replica = (id, source, scope, checked = null, extra = {}) => ({
      id, source_id: source, scope, role: 'replica', independence: 'same-device',
      independence_checked_at: checked, independence_evidence: SECRETS[2], ...extra,
    });
    insert('rita_mirror_replica', replica('rep_owner', 'src-owner', 'desktop-memory'));
    insert('rita_mirror_replica', replica('rep_stranger', 'src-stranger', 'desktop-memory', at(60)));
    insert('rita_mirror_replica', replica('rep_project', 'src-project', 'knowledge', at(120), { independence: 'separate-device' }));
    insert('rita_mirror_replica', replica('rep_shared', 'src-shared', 'knowledge', null, { role: 'primary', independence: 'unknown' }));
    insert('rita_mirror_replica', replica('rep_offline', 'src-offline', 'server-memory'));
    insert('rita_mirror_replica', replica('rep_unknown', 'src-unknown', 'algorithms'));

    insert('rita_mirror_replica_access', { replica_id: 'rep_owner', visibility: 'private', owner_user_id: ids.owner, project_id: null, created_at: at(3600) });
    insert('rita_mirror_replica_access', { replica_id: 'rep_stranger', visibility: 'private', owner_user_id: ids.stranger, project_id: null, created_at: at(3600) });
    insert('rita_mirror_replica_access', { replica_id: 'rep_project', visibility: 'project', owner_user_id: ids.owner, project_id: 'prj_mirror', created_at: at(3600) });
    insert('rita_mirror_replica_access', { replica_id: 'rep_shared', visibility: 'shared', owner_user_id: null, project_id: null, created_at: at(3600) });
    insert('rita_mirror_replica_access', { replica_id: 'rep_offline', visibility: 'private', owner_user_id: ids.owner, project_id: null, created_at: at(3600) });
    insert('rita_mirror_replica_access', { replica_id: 'rep_unknown', visibility: 'private', owner_user_id: ids.owner, project_id: null, created_at: at(3600) });

    const state = (id, status, lag, error = null) => ({
      replica_id: id, status, observed_at: at(5), last_applied_revision: id === 'rep_unknown' ? null : `rev_${id.slice(4)}`,
      last_applied_at: at(lag), lag_seconds: lag, error_code: error, error_at: error === null ? null : at(10),
    });
    insert('rita_mirror_replica_state', state('rep_owner', 'online', 120));
    insert('rita_mirror_replica_state', state('rep_stranger', 'online', 30));
    insert('rita_mirror_replica_state', state('rep_project', 'online', 15));
    insert('rita_mirror_replica_state', state('rep_shared', 'online', 0));
    insert('rita_mirror_replica_state', state('rep_offline', 'offline', 3600, 'replica-unreachable'));
    // rep_unknown намеренно без строки состояния — состояние неизвестно, а не «всё хорошо».

    const revision = (id, source, scope, sequence) => ({
      id, source_id: source, scope, epoch: 'ep-2026-10', sequence: String(sequence), source_version: 'v1',
      manifest_hash: `sha256:${String(sequence).padStart(64, '0')}`, manifest: JSON.stringify({ marker: SECRETS[0], id }), created_at: at(600),
    });
    insert('rita_mirror_revision', revision('rev_owner', 'src-owner', 'desktop-memory', 7));
    insert('rita_mirror_revision', revision('rev_stranger', 'src-stranger', 'desktop-memory', 2));
    insert('rita_mirror_revision', revision('rev_project', 'src-project', 'knowledge', 5));
    insert('rita_mirror_revision', revision('rev_shared', 'src-shared', 'knowledge', 1));
    insert('rita_mirror_revision', revision('rev_offline', 'src-offline', 'server-memory', 9));
    insert('rita_mirror_revision', revision('rev_unknown', 'src-unknown', 'algorithms', 3));
    for (const [rep, rev] of [['rep_owner', 'rev_owner'], ['rep_stranger', 'rev_stranger'], ['rep_project', 'rev_project'], ['rep_shared', 'rev_shared']]) {
      insert('rita_mirror_apply_log', { replica_id: rep, revision_id: rev, applied_at: at(60) });
    }

    insert('rita_mirror_check', { id: 'chk_owner_ok', replica_id: 'rep_owner', revision_id: 'rev_owner', checked_at: at(20), result: 'ok' });
    insert('rita_mirror_check', { id: 'chk_owner_bad', replica_id: 'rep_owner', revision_id: 'rev_owner', checked_at: at(10), result: 'fail' });
    insert('rita_mirror_check', { id: 'chk_project_ok', replica_id: 'rep_project', revision_id: 'rev_project', checked_at: at(20), result: 'ok' });
    insert('rita_mirror_check', { id: 'chk_stranger_bad', replica_id: 'rep_stranger', revision_id: 'rev_stranger', checked_at: at(10), result: 'checksum-mismatch' });

    insert('rita_mirror_quarantine', {
      id: 'q_owner', source_id: 'src-owner', scope: 'desktop-memory', epoch: 'ep-2026-10', sequence: '7',
      kind: 'revision', reason_code: 'checksum-mismatch', reason_text: SECRETS[1], status: 'open', created_at: at(30),
      resolved_at: null, resolved_by: null, chosen_revision: null, outcome: null,
    });
    insert('rita_mirror_quarantine_copy', {
      quarantine_id: 'q_owner', side: 'incoming', revision_id: 'rev_owner', manifest_hash: 'sha256:' + '1'.repeat(64),
      payload_hash: 'sha256:' + '2'.repeat(64), content_hash: 'sha256:' + '3'.repeat(64), content_kind: 'manifest', storage_ref: SECRETS[3],
    });
    insert('rita_mirror_restore_event', { id: 'ev_owner_fail', replica_id: 'rep_owner', revision_id: 'rev_owner', occurred_at: at(15), action: 'restore', actor_id: ids.owner, outcome: 'failed' });

    // Точки восстановления: отдельные резервные копии, а не живые реплики. Уровень независимости
    // носителя заявлен на уровне хранения; непроверенная копия не считается доступной.
    insert('rita_mirror_backup_tier', { id: 'tier_local', independence: 'same-device', independence_checked_at: at(3600), independence_basis: SECRETS[2], capacity_bytes: null, policy_json: null, created_at: at(7200) });
    insert('rita_mirror_backup_tier', { id: 'tier_archive', independence: 'separate-device', independence_checked_at: at(1800), independence_basis: 'внешний диск, проверено владельцем', capacity_bytes: null, policy_json: null, created_at: at(7200) });
    const backup = (id, source, scope, sequence, tier, status, verified, extra = {}) => ({
      id, source_id: source, scope, epoch: 'ep-2026-10', sequence: String(sequence), source_version: 'v1', tier,
      manifest_hash: `sha256:${String(sequence).padStart(64, '0')}`, manifest: JSON.stringify({ marker: SECRETS[0], id }),
      object_count: 2, bytes: 100 + sequence, status, created_at: at(300 + sequence), verified_at: verified ? at(240) : null,
      verify_result: verified ? 'ok' : null, pinned: 0, ...extra,
    });
    insert('rita_mirror_backup', backup('bak_owner_good', 'src-owner', 'desktop-memory', 7, 'tier_archive', 'complete', true));
    insert('rita_mirror_backup', backup('bak_owner_partial', 'src-owner', 'desktop-memory', 6, 'tier_local', 'partial', false));
    insert('rita_mirror_backup', backup('bak_shared_good', 'src-shared', 'knowledge', 1, 'tier_local', 'complete', true));
    insert('rita_mirror_backup', backup('bak_stranger_good', 'src-stranger', 'desktop-memory', 2, 'tier_local', 'complete', true));

    for (const [query, params] of statements) sql(query, params);

    const json = (value) => JSON.stringify(value);
    const allText = [];

    await t.test('гость не получает состояние, пользователь — не административный раздел', async () => {
      assert.equal((await request('GET', '/rita-mirror/state')).status, 401);
      assert.equal((await request('GET', '/admin/rita-mirror/state')).status, 401);
      assert.equal((await request('GET', '/admin/rita-mirror/state', 'owner')).status, 403);
      assert.equal((await request('GET', '/rita-mirror/replicas', 'owner')).status, 200);
    });

    await t.test('обычный пользователь видит свои, общие и проектные реплики, но не чужие', async () => {
      const own = (await request('GET', '/rita-mirror/replicas', 'owner')).body;
      allText.push(json(own));
      const ownIds = own.items.map((x) => x.id);
      assert.deepEqual(ownIds, ['rep_offline', 'rep_owner', 'rep_project', 'rep_shared', 'rep_unknown']);
      assert.equal(ownIds.includes('rep_stranger'), false, 'чужая приватная реплика не видна');
      assert.equal(own.admin, false);
      const offline = own.items.find((x) => x.id === 'rep_offline');
      assert.equal(offline.status, 'offline'); assert.equal(offline.available, false);
      assert.equal(offline.error.code, 'replica-unreachable');
      assert.equal(offline.operations.find((x) => x.id === 'verify-replica').reason, 'admin-required');
      const project = own.items.find((x) => x.id === 'rep_project');
      assert.equal(project.visibility, 'project'); assert.equal(project.projectId, 'prj_mirror');
      assert.equal((await request('GET', '/rita-mirror/replicas/rep_stranger', 'owner')).status, 404, 'чужое не раскрывается даже по id');

      const member = (await request('GET', '/rita-mirror/replicas', 'member')).body;
      const memberIds = member.items.map((x) => x.id);
      assert.deepEqual(memberIds, ['rep_project', 'rep_shared'], 'участник проекта видит проектную реплику');
      const stranger = (await request('GET', '/rita-mirror/replicas', 'stranger')).body;
      allText.push(json(stranger));
      assert.deepEqual(stranger.items.map((x) => x.id), ['rep_shared', 'rep_stranger'], 'посторонний не видит проект');
    });

    await t.test('администратор видит все реплики, недоступную и неизвестную', async () => {
      const all = (await request('GET', '/admin/rita-mirror/replicas', 'admin')).body;
      allText.push(json(all));
      assert.deepEqual(all.items.map((x) => x.id), ['rep_offline', 'rep_owner', 'rep_project', 'rep_shared', 'rep_stranger', 'rep_unknown']);
      const ownerReplica = all.items.find((x) => x.id === 'rep_owner');
      assert.equal(ownerReplica.ownerUserId, ids.owner);
      assert.equal(ownerReplica.operations.find((x) => x.id === 'verify-replica').allowed, true);
      assert.equal(ownerReplica.operations.find((x) => x.id === 'restore-revision').allowed, true);
      assert.equal(ownerReplica.operations.find((x) => x.id === 'resolve-conflict').allowed, true);
      const unknown = all.items.find((x) => x.id === 'rep_unknown');
      assert.equal(unknown.status, 'unknown'); assert.equal(unknown.available, false);
      assert.equal(unknown.operations.find((x) => x.id === 'verify-replica').reason, 'replica-state-unknown');
      const offline = (await request('GET', '/admin/rita-mirror/replicas/rep_offline', 'admin')).body;
      assert.equal(offline.status, 'offline');
      assert.equal(offline.operations.find((x) => x.id === 'restore-revision').reason, 'replica-unavailable');
      assert.equal((await request('GET', '/admin/rita-mirror/replicas/rep_missing', 'admin')).status, 404);
    });

    await t.test('обычный пользователь не получает административных операций', async () => {
      const ops = (await request('GET', '/rita-mirror/replicas/rep_owner/operations', 'owner')).body;
      assert.equal(ops.available, true);
      assert.deepEqual(ops.operations.map((x) => [x.id, x.allowed, x.reason]), [
        ['read-state', true, null],
        ['verify-replica', false, 'admin-required'],
        ['restore-revision', false, 'admin-required'],
        ['retry-apply', false, 'admin-required'],
        ['resolve-conflict', false, 'admin-required'],
      ]);
      assert.equal((await request('GET', '/rita-mirror/replicas/rep_stranger/operations', 'owner')).status, 404);
    });

    await t.test('ревизии, проверки и ошибки сохраняют границы и не отдают manifest/причины', async () => {
      const revisions = (await request('GET', '/admin/rita-mirror/revisions', 'admin')).body;
      allText.push(json(revisions));
      assert.equal(revisions.total, 6);
      assert.equal(revisions.items.find((x) => x.id === 'rev_owner').sequence, 7);
      const ownerRevisions = (await request('GET', '/rita-mirror/revisions', 'owner')).body;
      assert.equal(ownerRevisions.items.some((x) => x.id === 'rev_stranger'), false, 'чужая ревизия не видна');
      assert.equal(ownerRevisions.items.find((x) => x.id === 'rev_owner').appliedTo[0].replicaId, 'rep_owner');

      const checks = (await request('GET', '/admin/rita-mirror/checks', 'admin')).body;
      allText.push(json(checks));
      assert.equal(checks.total, 4);
      assert.equal(checks.items.find((x) => x.id === 'chk_owner_bad').passed, false);
      const ownerChecks = (await request('GET', '/rita-mirror/checks', 'owner')).body;
      assert.equal(ownerChecks.items.some((x) => x.id === 'chk_stranger_bad'), false);

      const errors = (await request('GET', '/admin/rita-mirror/errors', 'admin')).body;
      allText.push(json(errors));
      assert.ok(errors.counts.quarantine >= 1); assert.ok(errors.counts.check >= 1);
      assert.ok(errors.counts.restore >= 1); assert.ok(errors.counts.replica >= 1);
      assert.ok(errors.items.some((x) => x.kind === 'quarantine' && x.code === 'checksum-mismatch'));
      assert.equal(errors.items.find((x) => x.kind === 'quarantine').reasonText, undefined, 'свободный текст причины не отдаётся');
      const ownerErrors = (await request('GET', '/rita-mirror/errors', 'owner')).body;
      assert.equal(ownerErrors.items.some((x) => x.kind === 'quarantine'), true);
      const strangerErrors = (await request('GET', '/rita-mirror/errors', 'stranger')).body;
      assert.equal(strangerErrors.items.some((x) => x.kind === 'quarantine'), false, 'чужая ошибка не видна');
    });

    await t.test('точки восстановления: только проверенные, границы источника и без manifest', async () => {
      const admin = (await request('GET', '/admin/rita-mirror/restore-points', 'admin')).body;
      allText.push(json(admin));
      assert.equal(admin.total, 4);
      assert.equal(admin.restorable, 3, 'неполная копия не считается точкой восстановления');
      const good = admin.items.find((x) => x.id === 'bak_owner_good');
      assert.equal(good.restorable, true);
      assert.equal(good.reasonCode, null);
      assert.equal(good.tier, 'tier_archive');
      assert.equal(good.tierIndependence, 'separate-device');
      assert.equal(good.independenceVerified, true);
      assert.equal(good.sequence, 7);
      assert.equal(good.sourceVersion, 'v1');
      assert.equal(good.manifestHash, `sha256:${'7'.padStart(64, '0')}`, 'хеш manifest виден, а сам manifest нет');
      const partial = admin.items.find((x) => x.id === 'bak_owner_partial');
      assert.equal(partial.restorable, false);
      assert.equal(partial.reasonCode, 'backup-incomplete');

      const owner = (await request('GET', '/rita-mirror/restore-points', 'owner')).body;
      allText.push(json(owner));
      assert.equal(owner.items.some((x) => x.id === 'bak_stranger_good'), false, 'чужая точка восстановления не видна');
      assert.deepEqual(owner.items.map((x) => x.id).sort(), ['bak_owner_good', 'bak_owner_partial', 'bak_shared_good']);
      assert.equal(owner.restorable, 2);
      assert.equal((await request('GET', '/admin/rita-mirror/restore-points', 'owner')).status, 403);
      assert.equal((await request('GET', '/rita-mirror/restore-points', 'guest')).status, 401);
      const bySource = (await request('GET', '/admin/rita-mirror/restore-points?source=src-shared', 'admin')).body;
      assert.deepEqual(bySource.items.map((x) => x.id), ['bak_shared_good']);
      assert.equal(admin.items.some((x) => 'manifest' in x || 'storageRef' in x || 'storage_ref' in x), false);
    });

    await t.test('страница администратора содержит раздел надёжности и его данные', async () => {
      const page = await fetch(base + '/web/admin.html', { headers: { Accept: 'text/html', Cookie: jar.admin } });
      const html = await page.text();
      assert.equal(page.status, 200);
      assert.match(html, /id="admReliability"/);
      assert.match(html, /data-adm-view="reliability"/);
      assert.match(html, /admin\/rita-mirror\.mjs/);
      assert.match(html, /\/api\/v1\/admin\/rita-mirror\/state/, 'страница заранее запрашивает состояние зеркала');
      assert.match(html, /\/api\/v1\/admin\/rita-mirror\/restore-points/, 'страница заранее запрашивает точки восстановления');
    });

    await t.test('сводка показывает отставание, предупреждения и разрешённые операции', async () => {
      const state = (await request('GET', '/admin/rita-mirror/state', 'admin')).body;
      allText.push(json(state));
      assert.equal(state.actor.id, adminId); assert.equal(state.actor.admin, true);
      assert.equal(state.summary.replicas, 6); assert.equal(state.summary.online, 4);
      assert.equal(state.summary.offline, 1); assert.equal(state.summary.verified, 2);
      assert.equal(state.summary.maxLagSeconds, 3600);
      assert.equal(state.summary.restorePoints, 4);
      assert.equal(state.summary.restorablePoints, 3);
      assert.ok(state.warnings.some((x) => x.code === 'replica-unavailable'));
      assert.ok(state.warnings.filter((x) => x.code === 'independence-unverified').length >= 1);
      assert.equal(state.operations.find((x) => x.id === 'verify-replica').allowed, true);
      assert.equal(state.operations.find((x) => x.id === 'resolve-conflict').allowed, true);

      const own = (await request('GET', '/rita-mirror/state', 'owner')).body;
      allText.push(json(own));
      assert.equal(own.summary.replicas, 5);
      assert.equal(own.operations.find((x) => x.id === 'verify-replica').allowed, false);
      assert.equal(own.operations.find((x) => x.id === 'verify-replica').reason, 'admin-required');
    });

    await t.test('ни один ответ не содержит секретов, manifest, storage_ref и причины', async () => {
      const text = allText.join('\n');
      for (const secret of SECRETS) assert.equal(text.includes(secret), false, `секрет ${secret} не должен попадать в ответ`);
      assert.equal(text.includes('"manifest"'), false, 'manifest не отдаётся');
      assert.equal(text.includes('storage_ref'), false, 'ссылка на хранилище не отдаётся');
      assert.equal(text.includes('reason_text'), false, 'свободный текст ошибки не отдаётся');
      assert.equal((await request('GET', '/admin/rita-mirror/state', 'admin')).body.actor.id, adminId);
    });
  } finally {
    server?.kill();
    if (process.exitCode) console.error(logs.slice(-3000));
    rmSync(temp, { recursive: true, force: true });
  }
});
