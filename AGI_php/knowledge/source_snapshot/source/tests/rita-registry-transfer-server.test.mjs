// Экспорт и импорт реестра Риты (Rita/brain/knowledge/registry/RitaTransfer.php): версии алгоритмов и настроек вместе со
// состояниями и связями-зависимостями выгружаются версионированным JSON с hash. Проверяем настоящий перенос
// между двумя базами (round-trip), испорченный файл, несовместимую версию схемы, сохранность существующих и
// более новых записей без явного решения, журнал импорта и права администратора.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { createHash } from 'node:crypto';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };
const sha256 = (text) => createHash('sha256').update(text).digest('hex');
const sortById = (rows) => [...rows].sort((a, b) => (a.id < b.id ? -1 : a.id > b.id ? 1 : 0));
const canonicalJson = (doc) => JSON.stringify({
  schemaVersion: doc.schemaVersion,
  versions: sortById(doc.versions).map((v) => ({
    id: v.id, kind: v.kind, name: v.name, label: v.label, state: v.state, hash: v.hash,
    source: v.source, author: v.author, at: v.at, updatedAt: v.updatedAt,
  })),
  links: sortById(doc.links).map((l) => ({
    id: l.id, from: l.from, to: l.to, kind: l.kind, critical: l.critical, state: l.state,
    note: l.note, author: l.author, at: l.at,
  })),
});

const startServer = async (label) => {
  const temp = mkdtempSync(path.join(tmpdir(), `mir-rita-transfer-${label}-`));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
  const adminEmail = `admin-${label}-${Date.now()}@mir.test`, adminPassword = 'Admin-rita-123!';
  execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
  const port = await freePort(); const base = `http://127.0.0.1:${port}`;
  const server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
  for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));
  const jar = {};
  const request = async (method, route, as, body) => {
    const r = await fetch(base + '/api/v1' + route, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) }, body: body !== undefined ? JSON.stringify(body) : undefined });
    const cookie = r.headers.get('set-cookie'); if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
    return { status: r.status, body: await r.json().catch(() => null), cache: r.headers.get('cache-control'), disposition: r.headers.get('content-disposition') };
  };
  const login = () => request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });
  return { temp, env, server, base, request, login, adminEmail, adminPassword };
};

test('реестр: экспорт, round-trip, испорченный файл, схема и сохранность записей', { timeout: 180000 }, async () => {
  const a = await startServer('a');
  let b;
  try {
    // Только администратору; выгрузка не кэшируется и отдаётся файлом.
    assert.equal((await a.request('GET', '/rita/registry/export')).status, 403);
    assert.equal((await a.request('POST', '/rita/registry/import', null, { mode: 'validate', document: {} })).status, 403);
    await a.request('POST', '/auth/register', 'vera', { name: 'Вера', email: `vera-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    assert.equal((await a.request('GET', '/rita/registry/export', 'vera')).status, 403);
    assert.equal((await a.request('POST', '/rita/registry/import', 'vera', { mode: 'validate', document: {} })).status, 403);
    await a.login();

    const create = async (srv, kind, name, label, source = 'Rita/brain/knowledge/registry/RitaTransfer.php') => {
      const r = await srv.request('POST', '/rita/versions', 'admin', { kind, name, label, state: 'draft', source });
      assert.equal(r.status, 201, `${kind}:${name} — ${JSON.stringify(r.body)}`);
      return r.body.version;
    };
    const link = async (srv, body) => {
      const r = await srv.request('POST', '/rita/version-links', 'admin', body);
      assert.equal(r.status, 201, JSON.stringify(r.body));
      return r.body.link;
    };
    const listVersions = async (srv) => (await srv.request('GET', '/rita/versions', 'admin')).body.versions;
    const listLinks = async (srv) => (await srv.request('GET', '/rita/version-links', 'admin')).body.links;
    const stateOf = async (srv, id) => (await listVersions(srv)).find((v) => v.id === id);

    // Исходный реестр: алгоритм, настройка и закрытая критичная зависимость между ними.
    const alg = await create(a, 'algorithm', 'registry-load', '1.0.0');
    const set = await create(a, 'setting', 'registry-safety', '2.1.0');
    const dep = await link(a, { from: alg.id, to: set.id, kind: 'depends', critical: true, state: 'closed', note: 'проверено' });

    const exported = await a.request('GET', '/rita/registry/export', 'admin');
    assert.equal(exported.status, 200, JSON.stringify(exported.body));
    assert.equal(exported.cache, 'no-store');
    assert.match(exported.disposition ?? '', /rita-registry\.json/);
    const doc = exported.body;
    assert.equal(doc.format, 'rita-registry/1');
    assert.equal(doc.schemaVersion, 1);
    assert.equal(doc.source, 'registry');
    assert.deepEqual(doc.counts, { versions: 2, links: 1 });
    assert.deepEqual(doc.versions.map((v) => v.id).sort(), [alg.id, set.id].sort());
    assert.deepEqual(doc.links.map((l) => l.id), [dep.id]);
    assert.match(doc.hash, /^[a-f0-9]{64}$/);
    assert.equal(doc.hash, sha256(canonicalJson(doc)), 'hash файла равен sha256 канонического содержимого');
    assert.equal(doc.versions.find((v) => v.id === alg.id).hash, alg.hash, 'в файле настоящий hash версии');
    assert.equal(doc.versions.find((v) => v.id === alg.id).state, 'draft');
    assert.equal(doc.links[0].critical, true);
    assert.equal(doc.links[0].state, 'closed');

    // Чистая вторая база: проверка ничего не пишет, применение загружает реестр целиком.
    b = await startServer('b');
    await b.login();
    const validate = await b.request('POST', '/rita/registry/import', 'admin', { mode: 'validate', document: doc });
    assert.equal(validate.status, 200, JSON.stringify(validate.body));
    assert.equal(validate.cache, 'no-store');
    assert.equal(validate.body.format, 'rita-registry-import/1');
    assert.equal(validate.body.readOnly, true);
    assert.equal(validate.body.applied, false);
    assert.equal(validate.body.policy, 'skip');
    assert.deepEqual(validate.body.counts, {
      versions: 2, links: 1, inserted: 3, overwritten: 0, overwrittenNewer: 0, skipped: 0, newerKept: 0, missingTargets: 0,
    });
    assert.equal((await listVersions(b)).length, 0, 'проверка не пишет версии');
    assert.equal((await listLinks(b)).length, 0, 'проверка не пишет связи');

    const applied = await b.request('POST', '/rita/registry/import', 'admin', { mode: 'apply', document: doc });
    assert.equal(applied.status, 201, JSON.stringify(applied.body));
    assert.equal(applied.body.applied, true);
    assert.match(applied.body.importId, /^imp-/);
    assert.equal(applied.body.integrity.status, 'ok');
    assert.deepEqual(applied.body.counts, {
      versions: 2, links: 1, inserted: 3, overwritten: 0, overwrittenNewer: 0, skipped: 0, newerKept: 0, missingTargets: 0,
    });

    // Round-trip: выгрузка из второй базы совпадает с исходной по содержимому и hash.
    const reExported = await b.request('GET', '/rita/registry/export', 'admin');
    assert.equal(reExported.status, 200);
    assert.equal(reExported.body.hash, doc.hash, 'round-trip сохраняет hash содержимого');
    assert.deepEqual(reExported.body.versions, doc.versions, 'версии перенесены без изменений');
    assert.deepEqual(reExported.body.links, doc.links, 'зависимости и состояния перенесены без изменений');
    const logAlg = await b.request('GET', `/rita/versions/${alg.id}/log`, 'admin');
    const imported = logAlg.body.log.find((e) => e.action === 'import');
    assert.ok(imported, 'импорт записан в журнал версии');
    assert.equal(imported.detail.importId, applied.body.importId);
    assert.equal(imported.detail.action, 'insert');
    assert.equal(imported.detail.to.hash, alg.hash, 'в журнале hash исходной версии');
    assert.equal(imported.detail.source, alg.source);
    assert.ok(imported.author, 'автор — из RequestContext');

    // Повтор без решения ничего не меняет и не размножает записи.
    const repeat = await b.request('POST', '/rita/registry/import', 'admin', { mode: 'apply', document: doc });
    assert.equal(repeat.status, 201);
    assert.equal(repeat.body.counts.inserted, 0);
    assert.equal(repeat.body.counts.overwritten, 0);
    assert.equal(repeat.body.counts.skipped, 3);
    assert.deepEqual((await listVersions(b)).map((v) => v.id).sort(), [alg.id, set.id].sort());
    assert.equal((await listLinks(b)).length, 1);

    // Испорченный файл: изменено имя без пересчёта hash — импорт отменяется, ничего не пишется.
    const corrupted = structuredClone(doc);
    corrupted.versions[0].name = 'подменённое-имя';
    const corrupt = await b.request('POST', '/rita/registry/import', 'admin', { mode: 'apply', document: corrupted });
    assert.equal(corrupt.status, 422, JSON.stringify(corrupt.body));
    assert.equal(corrupt.body.code, 'HASH_MISMATCH');
    assert.equal(corrupt.body.details.expected, doc.hash);
    assert.notEqual(corrupt.body.details.actual, doc.hash);
    const noHash = structuredClone(doc); delete noHash.hash;
    assert.equal((await b.request('POST', '/rita/registry/import', 'admin', { mode: 'validate', document: noHash })).body.code, 'EXPORT_CORRUPTED');
    assert.equal((await b.request('POST', '/rita/registry/import', 'admin', { mode: 'validate', document: '{не json' })).body.code, 'EXPORT_CORRUPTED');
    const truncated = structuredClone(doc); truncated.versions = truncated.versions.filter((v) => v.id !== alg.id);
    const brokenRefs = await b.request('POST', '/rita/registry/import', 'admin', { mode: 'validate', document: truncated });
    assert.equal(brokenRefs.body.code, 'EXPORT_INVALID', 'связь без версии from не принимается');
    assert.equal(brokenRefs.body.details.issues[0].code, 'LINK_SOURCE_MISSING');
    assert.equal((await listVersions(b)).length, 2, 'испорченный файл не изменил реестр');

    // Несовместимая версия схемы — отказ до записи, с перечнем поддерживаемых.
    const future = structuredClone(doc); future.schemaVersion = 2;
    const schema = await b.request('POST', '/rita/registry/import', 'admin', { mode: 'validate', document: future });
    assert.equal(schema.status, 422);
    assert.equal(schema.body.code, 'SCHEMA_UNSUPPORTED');
    assert.deepEqual(schema.body.details.supported, [1]);
    assert.equal(schema.body.details.received, 2);

    // Документ можно прислать строкой (как содержимое файла).
    const asText = await b.request('POST', '/rita/registry/import', 'admin', { mode: 'validate', document: JSON.stringify(doc) });
    assert.equal(asText.status, 200);
    assert.equal(asText.body.valid, true);

    // Более новые данные и посторонняя запись: по умолчанию импорт их не трогает.
    const extra = await create(b, 'algorithm', 'registry-extra', '3.0.0');
    assert.equal((await b.request('POST', `/rita/versions/${set.id}/change`, 'admin', { action: 'activate', expectedHash: set.hash })).status, 200);
    assert.equal((await b.request('POST', `/rita/versions/${alg.id}/change`, 'admin', { action: 'activate', expectedHash: alg.hash })).status, 200);
    const newerAlg = await stateOf(b, alg.id);
    const newerSet = await stateOf(b, set.id);
    assert.notEqual(newerAlg.hash, alg.hash);
    assert.notEqual(newerSet.hash, set.hash);

    const preserved = await b.request('POST', '/rita/registry/import', 'admin', { mode: 'apply', document: doc });
    assert.equal(preserved.status, 201);
    assert.equal(preserved.body.counts.inserted, 0);
    assert.equal(preserved.body.counts.overwritten, 0);
    assert.equal(preserved.body.counts.skipped, 3);
    assert.equal(preserved.body.counts.newerKept, 2, 'две более новые версии сохранены');
    assert.deepEqual(preserved.body.versions.skipped.map((s) => s.reason).sort(), ['existing-newer', 'existing-newer']);
    assert.equal((await stateOf(b, alg.id)).state, 'active', 'новая версия не перезаписана молча');
    assert.equal((await stateOf(b, alg.id)).hash, newerAlg.hash);
    assert.equal((await stateOf(b, extra.id)).state, 'draft', 'посторонняя запись сохранена');

    // Явное решение: policy=overwrite возвращает данные файла и отдельно считает перезапись более новых.
    const overwritten = await b.request('POST', '/rita/registry/import', 'admin', { mode: 'validate', document: doc, policy: 'overwrite' });
    assert.equal(overwritten.status, 200);
    assert.equal(overwritten.body.counts.overwritten, 3);
    assert.equal(overwritten.body.counts.overwrittenNewer, 2);
    assert.equal((await stateOf(b, alg.id)).state, 'active', 'проверка overwrite ничего не пишет');

    const forced = await b.request('POST', '/rita/registry/import', 'admin', { mode: 'apply', document: doc, policy: 'overwrite' });
    assert.equal(forced.status, 201, JSON.stringify(forced.body));
    assert.equal(forced.body.counts.overwritten, 3);
    assert.equal(forced.body.counts.overwrittenNewer, 2);
    assert.equal((await stateOf(b, alg.id)).state, 'draft', 'явное решение вернуло данные файла');
    assert.equal((await stateOf(b, alg.id)).hash, alg.hash);
    assert.equal((await stateOf(b, set.id)).state, 'draft');
    assert.equal((await stateOf(b, set.id)).hash, set.hash);
    assert.equal((await stateOf(b, extra.id)).state, 'draft', 'посторонняя запись не тронута и при overwrite');
    const afterForced = await b.request('GET', '/rita/registry/export', 'admin');
    const docAlg = doc.versions.find((v) => v.id === alg.id);
    const docSet = doc.versions.find((v) => v.id === set.id);
    assert.deepEqual(afterForced.body.versions.find((v) => v.id === alg.id), docAlg, 'при overwrite данные версии снова как в файле');
    assert.deepEqual(afterForced.body.versions.find((v) => v.id === set.id), docSet);
    assert.deepEqual(afterForced.body.links, doc.links, 'связи остались как в файле');

    // Негативные входы уровня запроса.
    assert.equal((await b.request('POST', '/rita/registry/import', 'admin', { mode: 'x', document: doc })).status, 422);
    assert.equal((await b.request('POST', '/rita/registry/import', 'admin', { mode: 'validate', document: doc, policy: 'replace' })).status, 422);
    const notList = structuredClone(doc); notList.versions = { one: true };
    assert.equal((await b.request('POST', '/rita/registry/import', 'admin', { mode: 'validate', document: notList })).body.code, 'EXPORT_CORRUPTED');
    const wrongRecord = structuredClone(doc); wrongRecord.versions[0].state = 'published';
    const invalid = await b.request('POST', '/rita/registry/import', 'admin', { mode: 'validate', document: wrongRecord });
    assert.equal(invalid.status, 422);
    assert.equal(invalid.body.code, 'EXPORT_INVALID');
    assert.equal(invalid.body.details.issues[0].code, 'ITEM_INVALID');
  } finally {
    a.server?.kill();
    b?.server?.kill();
    rmSync(a.temp, { recursive: true, force: true });
    if (b) rmSync(b.temp, { recursive: true, force: true });
  }
});
