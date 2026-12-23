// Руководство администратора реестра Риты (docs/engineering/rita-admin/README.md): проверяем, что оно не
// расходится с настоящей панелью и серверным путём. Первая проверка читает разметку, app.mjs, роутер и контракт API;
// вторая проходит описанный в руководстве путь на живом PHP-сервере и SQLite: кандидат → проверка → dryRun →
// активация → журнал → откат, а также доказывает, что проверка пачки не меняет состояние.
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
const read = (rel) => readFileSync(new URL(rel, import.meta.url), 'utf8');
const guide = read('../../docs/engineering/rita-admin/README.md');
const router = read('../../Rita/brain/api/RitaEngineRouter.php');
const versions = read('../../Rita/brain/knowledge/registry/RitaVersions.php');
const api = read('../../Rita/brain/api/RitaApi.php');
const app = read('../../web/admin/app.mjs');
const html = read('../../web/admin.html');
const access = read('../../Rita/brain/infra/RitaAccess.php');
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };

test('руководство администратора: панель, права и маршруты совпадают с кодом', () => {
  // Панель и раздел реестра действительно есть по описанному адресу.
  assert.match(guide, /\/admin\b/, 'руководство называет адрес панели');
  assert.match(guide, /Реестр алгоритмов/, 'руководство называет раздел меню');
  assert.match(html, /data-adm-view="registry"/, 'пункт меню реестра есть в разметке');
  for (const id of ['admRegistry', 'admRegistryCreate', 'admRegistryTable', 'admRegistryState',
    'admRegistryPrev', 'admRegistryNext', 'admRegistryConflict', 'admRegistryRetry', 'admRegistryRights']) {
    assert.match(html, new RegExp(`id="${id}"`), `в панели нет #${id}`);
  }

  // Действия и права описаны по настоящим областям и настоящему серверному пути.
  for (const role of ['ADMIN', 'SUPER_ADMIN', 'CENTER_DIRECTOR']) {
    assert.match(guide, new RegExp(role), `руководство не называет роль ${role}`);
    assert.match(access, new RegExp(role), `в RitaAccess нет роли ${role}`);
  }
  assert.match(access, /'CENTER_DIRECTOR' => \['view', 'candidate\.create', 'confirm'\]/, 'у руководителя Центра нет активации и отката');
  assert.match(app, /api\('GET', '\/rita\/access'\)/, 'панель запрашивает свои области с сервера');
  assert.match(app, /changeBody\(action, v\.hash\)/, 'действие отправляет hash показанной версии');
  assert.match(app, /\/rita\/versions\/\$\{encodeURIComponent\(v\.id\)\}\/change/, 'активация идёт настоящим серверным путём');
  assert.match(app, /loadRegistry\(\{ quiet: true \}\)/, 'после конфликта список перечитывается');
  assert.match(versions, /VERSION_IMPACT_BLOCKED/, 'сервер запрещает изменение при критичной зависимости');
  assert.match(versions, /VERSION_CONFLICT/, 'сервер различает конфликт одновременной правки');

  // Каждый маршрут, названный в руководстве в виде `МЕТОД /api/v1/rita/…`, есть в контракте RitaApi::ROUTES.
  const contract = new Set();
  for (const m of api.matchAll(/\['method' => '([A-Z]+)', 'path' => '([^']+)'/g)) contract.add(`${m[1]} ${m[2]}`);
  const documented = [...guide.matchAll(/`(GET|POST|PUT|PATCH|DELETE) (\/api\/v1\/rita[^`\s]*)`/g)]
    .map(([, method, route]) => `${method} ${route.replace(/^\/api\/v1/, '')}`);
  assert.ok(documented.length >= 15, 'в руководстве есть справочник маршрутов');
  for (const route of documented) assert.ok(contract.has(route), `маршрута ${route} нет в RitaApi::ROUTES`);
  assert.match(router, /'\/access'/, 'маршрут своих прав существует');
  assert.match(router, /'\/access'[\s\S]*RitaAccess::summary/, 'права отдаёт RitaAccess');

  // Руководство честно говорит, что вне панели, и это подтверждается кодом интерфейса.
  assert.match(guide, /Нет экранов/, 'перечислены отсутствующие экраны');
  assert.match(guide, /только через API/, 'сказано, где искать остальные возможности');
  assert.match(guide, /GET \/api\/v1\/rita\/api/, 'назван способ узнать контракт');
  assert.doesNotMatch(app, /impact|version-links|versions\/bulk|registry\/(?:export|import|snapshot|health|schema)|manifests|drift|integrity|handlers/,
    'панель не содержит экранов, которых, по руководству, нет');

  // Раздел «что не считается активацией» и ограничения не пустые.
  assert.match(guide, /Что не считается активацией/);
  for (const phrase of ['dryRun', 'validate', 'Черновик', 'не доказательство', 'живого пути']) {
    assert.match(guide, new RegExp(phrase, 'i'), `руководство не объясняет: ${phrase}`);
  }
});

test('руководство администратора: описанный путь работает на живом сервере', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-guide-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const stamp = Date.now();
    const email = `guide-${stamp}@mir.test`, password = 'Admin-rita-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${email}`, '--name=Администратор', '--roles=ADMIN', `--password=${password}`], { cwd: root, env, stdio: 'ignore' });
    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));

    const jar = {};
    const request = async (method, route, body, as = 'admin') => {
      const r = await fetch(base + '/api/v1' + route, { method, headers: {
        'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) },
        body: body ? JSON.stringify(body) : undefined });
      const cookie = r.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null) };
    };
    const list = async () => (await request('GET', '/rita/versions')).body.versions;
    const one = async (id) => (await list()).find((v) => v.id === id);
    const log = async (id) => (await request('GET', `/rita/versions/${id}/log`)).body.log;
    const changes = async (id) => (await log(id)).filter((e) => e.action === 'change');

    // Гость и обычный человек не видят реестр — как написано в руководстве.
    assert.equal((await request('GET', '/rita/versions', null, null)).status, 403);
    await request('POST', '/auth/login', { email, password });
    assert.equal((await request('GET', '/rita/versions')).status, 200);

    // 1. Создать кандидата: панель не присылает state, сервер делает черновик и считает hash от полей.
    const name = 'guide-load-model', label = '1.0.0', source = 'Rita/kb/rules/load.sql';
    const created = await request('POST', '/rita/versions', { kind: 'algorithm', name, label, source });
    assert.equal(created.status, 201, JSON.stringify(created.body));
    const candidate = created.body.version;
    assert.equal(candidate.state, 'draft', 'новый кандидат — черновик');
    assert.equal(candidate.hash, createHash('sha256').update(`${'algorithm'}:${name}:${label}:${source}`).digest('hex'), 'hash считается от вида, имени, номера и источника');
    assert.ok(typeof candidate.author === 'string' && candidate.author !== '', 'автор записан из сессии');

    // 2. Проверить: влияние читается, dryRun ничего не меняет.
    const impact = await request('GET', `/rita/versions/${candidate.id}/impact`);
    assert.equal(impact.status, 200, JSON.stringify(impact.body));
    assert.equal(impact.body.readOnly, true);
    assert.equal(impact.body.canChange, true);
    assert.equal(impact.body.version.state, 'draft');
    const dry = await request('POST', `/rita/versions/${candidate.id}/change`, { action: 'activate', dryRun: true, expectedHash: candidate.hash });
    assert.equal(dry.status, 200, JSON.stringify(dry.body));
    assert.equal(dry.body.applied, false, 'dryRun не применяет изменение');
    assert.equal((await one(candidate.id)).state, 'draft');
    assert.equal((await changes(candidate.id)).length, 0, 'dryRun не пишет журнал изменений');

    // 3. Подтверждение hash обязательно; чужой и устаревший hash не проходят.
    const noHash = await request('POST', `/rita/versions/${candidate.id}/change`, { action: 'activate' });
    assert.equal(noHash.status, 422, 'без expectedHash изменение запрещено');
    const wrong = await request('POST', `/rita/versions/${candidate.id}/change`, { action: 'activate', expectedHash: 'a'.repeat(64) });
    assert.equal(wrong.status, 409);
    assert.equal(wrong.body.code, 'VERSION_CONFLICT', 'устаревший hash — конфликт, а не активация');
    assert.equal((await one(candidate.id)).state, 'draft', 'отказ ничего не записал');

    // 4. Активировать: состояние active, новый hash, автор и запись change в журнале.
    const activated = await request('POST', `/rita/versions/${candidate.id}/change`, { action: 'activate', expectedHash: candidate.hash });
    assert.equal(activated.status, 200, JSON.stringify(activated.body));
    assert.equal(activated.body.applied, true);
    assert.equal(activated.body.version.state, 'active');
    assert.notEqual(activated.body.version.hash, candidate.hash, 'активация меняет hash');
    let entries = await changes(candidate.id);
    assert.equal(entries.length, 1);
    assert.equal(entries[0].detail.to, 'active');
    assert.equal(entries[0].detail.hash, activated.body.version.hash);
    assert.ok(entries[0].author, 'автор берётся из RequestContext');
    assert.equal((await one(candidate.id)).state, 'active');

    // 5. Проверка пачки (mode=validate) — не активация второго кандидата.
    const second = (await request('POST', '/rita/versions', { kind: 'setting', name: 'guide-safety', label: '1.0.0', source: 'Rita/kb/rules/safety.sql' })).body.version;
    const validated = await request('POST', '/rita/versions/bulk', { mode: 'validate', action: 'activate', items: [{ id: second.id, expectedHash: second.hash }] });
    assert.equal(validated.status, 200, JSON.stringify(validated.body));
    assert.equal(validated.body.readOnly, true);
    assert.equal(validated.body.applied, false, 'проверка пачки ничего не применяет');
    assert.equal((await one(second.id)).state, 'draft');
    assert.equal((await changes(second.id)).length, 0, 'проверка пачки не пишет журнал изменений');

    // 6. Откат: возврат в черновик — новое изменение с новым hash, а не восстановление старого hash.
    const activeHash = activated.body.version.hash;
    const rolled = await request('POST', `/rita/versions/${candidate.id}/change`, { action: 'rollback', expectedHash: activeHash });
    assert.equal(rolled.status, 200, JSON.stringify(rolled.body));
    assert.equal(rolled.body.version.state, 'draft');
    assert.notEqual(rolled.body.version.hash, activeHash, 'откат тоже меняет hash');
    entries = await changes(candidate.id);
    assert.equal(entries.length, 2);
    assert.deepEqual(entries.map((e) => e.detail.to).sort(), ['active', 'draft']);

    // Журнал аудита видит ту же историю, что и журнал версии.
    const audit = await request('GET', '/rita/audit?area=versions');
    assert.equal(audit.status, 200);
    assert.ok(audit.body.records.some((r) => r.subject === candidate.id && r.action === 'change'), 'активация и откат видны в журнале аудита');
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
