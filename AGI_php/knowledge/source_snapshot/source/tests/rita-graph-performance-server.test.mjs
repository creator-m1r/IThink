// Производительность реестра Риты (этап 51): большой граф версий и связей не подвешивает сервер, страницы
// версий/связей и показ влияния соблюдают limit/offset, порядок устойчив, а неполный обход графа не разрешает
// менять версию. Граф наполняется настоящими строками SQLite, запросы идут через настоящий PHP-сервер.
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

const SMALL = 300;
const BIG = 5200;
const CHAIN = 40;
const AT = '2026-10-29T00:00:00Z';
const id = (prefix, n, width) => `${prefix}-${String(n).padStart(width, '0')}`;

test('большой граф: страницы, пределы, устойчивый порядок и время ответа', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-graph-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const adminEmail = `admin-${Date.now()}@mir.test`, adminPassword = 'Admin-rita-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });

    // Наполняем базу напрямую: 300 зависимых у малого узла, 5200 у большого (перебор предела обхода),
    // цепочка 40 узлов (проверка предела глубины) и индексы реестра.
    const seed = `
$pdo = new PDO("sqlite:" . getenv("MIR_DB_SQLITE_PATH"));
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$v = $pdo->prepare("INSERT INTO rita_version (id, kind, name, label, state, hash, source, author, at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$l = $pdo->prepare("INSERT INTO rita_version_link (id, from_id, to_id, kind, critical, state, note, author, at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$at = ${JSON.stringify(AT)};
$addVersion = function ($vid, $kind = "algorithm") use ($v, $at) { $v->execute([$vid, $kind, $vid, "1.0.0", "draft", hash("sha256", $vid), "Rita/tests/rita-graph-performance-server.test.mjs", "seed", $at, $at]); };
$addLink = function ($lid, $from, $to) use ($l, $at) { $l->execute([$lid, $from, $to, "depends", 0, "open", null, "seed", $at]); };
$pdo->beginTransaction();
$addVersion("ver-hub-small-01", "setting");
for ($i = 1; $i <= ${SMALL}; $i++) { $vid = "ver-small-" . str_pad((string)$i, 4, "0", STR_PAD_LEFT); $addVersion($vid); $addLink("lnk-small-" . str_pad((string)$i, 4, "0", STR_PAD_LEFT), $vid, "ver-hub-small-01"); }
$addVersion("ver-hub-big-001", "setting");
for ($i = 1; $i <= ${BIG}; $i++) { $vid = "ver-big-" . str_pad((string)$i, 5, "0", STR_PAD_LEFT); $addVersion($vid); $addLink("lnk-big-" . str_pad((string)$i, 5, "0", STR_PAD_LEFT), $vid, "ver-hub-big-001"); }
for ($i = 0; $i < ${CHAIN}; $i++) $addVersion("ver-chain-" . str_pad((string)$i, 3, "0", STR_PAD_LEFT));
for ($i = 1; $i < ${CHAIN}; $i++) $addLink("lnk-chain-" . str_pad((string)$i, 3, "0", STR_PAD_LEFT), "ver-chain-" . str_pad((string)$i, 3, "0", STR_PAD_LEFT), "ver-chain-" . str_pad((string)($i - 1), 3, "0", STR_PAD_LEFT));
$pdo->commit();
echo "seeded";
`;
    assert.equal(execFileSync('php', ['-r', seed], { cwd: root, env, encoding: 'utf8' }), 'seeded');

    const indexNames = execFileSync('php', ['-r', '$pdo = new PDO("sqlite:" . getenv("MIR_DB_SQLITE_PATH")); echo implode(",", $pdo->query("SELECT name FROM sqlite_master WHERE type=\'index\' ORDER BY name")->fetchAll(PDO::FETCH_COLUMN));'], { cwd: root, env, encoding: 'utf8' });
    for (const name of ['rita_version_at', 'rita_version_link_to', 'rita_version_link_from', 'rita_version_log_subject']) {
      assert.ok(indexNames.split(',').includes(name), `нет индекса ${name}: ${indexNames}`);
    }

    const port = await freePort(); const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then((r) => r.ok).catch(() => false)); n++) await new Promise((r) => setTimeout(r, 50));
    const jar = {};
    const request = async (method, route, as, body) => {
      const r = await fetch(base + '/api/v1' + route, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) }, body: body ? JSON.stringify(body) : undefined });
      const cookie = r.headers.get('set-cookie'); if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: r.status, body: await r.json().catch(() => null) };
    };
    await request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });

    // Права: гость и обычный человек не видят ни графа, ни страниц.
    assert.equal((await request('GET', '/rita/versions/ver-guest-check-01/impact')).status, 403);
    assert.equal((await request('GET', '/rita/versions')).status, 403);

    // Малый граф: 300 зависимых, ответ ограничен 200, порядок и окно устойчивы.
    let t0 = Date.now();
    const small = await request('GET', '/rita/versions/ver-hub-small-01/impact', 'admin');
    assert.ok(Date.now() - t0 < 8000, `влияние малого графа дольше 8 с: ${Date.now() - t0} мс`);
    assert.equal(small.status, 200);
    assert.equal(small.body.counts.dependents, SMALL);
    assert.equal(small.body.dependents.length, 200, 'показ ограничен значением по умолчанию');
    assert.equal(small.body.returned.dependents, 200);
    assert.equal(small.body.limit, 200);
    assert.equal(small.body.counts.algorithms, SMALL);
    assert.equal(small.body.truncated, false);
    assert.equal(small.body.analysisComplete, true);
    assert.equal(small.body.canChange, true, 'некритичные связи не блокируют изменение');

    const full = await request('GET', '/rita/versions/ver-hub-small-01/impact?limit=2000', 'admin');
    assert.equal(full.body.dependents.length, SMALL);
    const pageA = await request('GET', '/rita/versions/ver-hub-small-01/impact?limit=100&offset=100', 'admin');
    const pageB = await request('GET', '/rita/versions/ver-hub-small-01/impact?limit=100&offset=100', 'admin');
    assert.deepEqual(pageA.body.dependents.map((d) => d.id), pageB.body.dependents.map((d) => d.id), 'порядок страницы устойчив');
    assert.deepEqual(pageA.body.dependents.map((d) => d.id), full.body.dependents.slice(100, 200).map((d) => d.id), 'страница = окно полного списка');
    const first = await request('GET', '/rita/versions/ver-hub-small-01/impact?limit=100&offset=0', 'admin');
    assert.equal(first.body.dependents.filter((d) => pageA.body.dependents.some((x) => x.id === d.id)).length, 0, 'страницы не пересекаются');

    // Предел глубины: цепочка из 40 узлов даёт 32 зависимых (глубины 1…32), а depth=1 — только прямой.
    const chainAll = await request('GET', '/rita/versions/ver-chain-000/impact', 'admin');
    assert.equal(chainAll.body.counts.dependents, 32);
    assert.deepEqual(chainAll.body.dependents.map((d) => d.depth).slice(0, 3), [1, 2, 3]);
    assert.equal(chainAll.body.dependents.at(-1).depth, 32);
    const chainOne = await request('GET', '/rita/versions/ver-chain-000/impact?depth=1', 'admin');
    assert.deepEqual(chainOne.body.dependents.map((d) => d.id), ['ver-chain-001']);
    assert.equal(chainOne.body.depth, 1);

    // Большой граф: 5200 зависимых выше предела узлов. Ответ не зависает, но неполный анализ запрещает правку.
    t0 = Date.now();
    const big = await request('GET', '/rita/versions/ver-hub-big-001/impact', 'admin');
    const bigMs = Date.now() - t0;
    assert.ok(bigMs < 8000, `влияние большого графа дольше 8 с: ${bigMs} мс`);
    assert.equal(big.status, 200);
    assert.equal(big.body.counts.dependents, 5000, 'обход ограничен пределом узлов');
    assert.equal(big.body.dependents.length, 200);
    assert.equal(big.body.truncated, true);
    assert.equal(big.body.analysisComplete, false);
    assert.equal(big.body.canChange, false, 'неполный обход не разрешает изменение');
    assert.ok(big.body.blocking.some((b) => b.reason === 'analysis-truncated'));
    const bigPage = await request('GET', '/rita/versions/ver-hub-big-001/impact?limit=50&offset=50', 'admin');
    assert.equal(bigPage.body.dependents.length, 50);
    assert.equal(bigPage.body.offset, 50);

    // Страницы реестра: total по фильтру, устойчивость, отсутствие повторов и пределы.
    t0 = Date.now();
    const v1 = await request('GET', '/rita/versions?limit=50&offset=0', 'admin');
    assert.ok(Date.now() - t0 < 8000, `страница версий дольше 8 с: ${Date.now() - t0} мс`);
    assert.equal(v1.status, 200);
    assert.equal(v1.body.total, SMALL + BIG + CHAIN + 2);
    assert.equal(v1.body.count, 50);
    assert.equal(v1.body.limit, 50);
    assert.equal(v1.body.offset, 0);
    const v1Again = await request('GET', '/rita/versions?limit=50&offset=0', 'admin');
    assert.deepEqual(v1.body.versions.map((v) => v.id), v1Again.body.versions.map((v) => v.id), 'порядок версий устойчив');
    const v2 = await request('GET', '/rita/versions?limit=50&offset=50', 'admin');
    assert.equal(v2.body.offset, 50);
    assert.equal(v2.body.versions.filter((v) => v1.body.versions.some((x) => x.id === v.id)).length, 0, 'страницы версий не пересекаются');
    const vFilter = await request('GET', '/rita/versions?kind=algorithm&limit=10&offset=0', 'admin');
    assert.equal(vFilter.body.total, SMALL + BIG + CHAIN);
    assert.ok(vFilter.body.versions.every((v) => v.kind === 'algorithm'));
    const vClamp = await request('GET', '/rita/versions?limit=99999&offset=0', 'admin');
    assert.equal(vClamp.body.limit, 1000);
    assert.equal(vClamp.body.count, 1000, 'предел страницы версий соблюдается');
    const vTail = await request('GET', `/rita/versions?limit=1000&offset=${v1.body.total - 10}`, 'admin');
    assert.equal(vTail.body.count, 10);

    // Страницы связей: тот же договор limit/offset и устойчивый порядок.
    const l1 = await request('GET', '/rita/version-links?limit=50&offset=0', 'admin');
    assert.equal(l1.status, 200);
    assert.equal(l1.body.total, SMALL + BIG + (CHAIN - 1));
    assert.equal(l1.body.count, 50);
    const l2 = await request('GET', '/rita/version-links?limit=50&offset=50', 'admin');
    assert.equal(l2.body.links.filter((x) => l1.body.links.some((y) => y.id === x.id)).length, 0);
    const lClamp = await request('GET', '/rita/version-links?limit=99999&offset=0', 'admin');
    assert.equal(lClamp.body.limit, 2000);
    assert.equal(lClamp.body.count, 2000, 'предел страницы связей соблюдается');
    const toHub = await request('GET', '/rita/version-links?to=ver-hub-small-01&limit=2000', 'admin');
    assert.equal(toHub.body.total, SMALL);
    assert.equal(toHub.body.count, SMALL);
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
