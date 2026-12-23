// Рита на сервере (Rita/brain): база знаний Rita/kb/*.sql → база платформы (SQLite в тесте, MySQL на хостинге) →
// снимок GET /api/v1/rita/kb → то же ядро JavaScript разбирает все примеры так же, как со снимком сборки; оценки,
// заметки и примеры пользователей; общие выученные веса (администратор).
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync, readFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { createHash } from 'node:crypto';
import { once } from 'node:events';
import { createRita } from '../../Rita/js/rita.mjs';
import { evaluateExamples } from '../../Rita/tools/eval.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };

test('Рита: база знаний через PHP и базу данных, опыт пользователей, общие веса', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-'));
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
      return { status: r.status, body: await r.json().catch(() => null) };
    };

    // Снимок с сервера = снимок сборки: те же таблицы и строки; Рита на нём разбирает все примеры.
    const kb = await request('GET', '/rita/kb');
    assert.equal(kb.status, 200);
    assert.equal(kb.body.format, 'rita-kb/1');
    const local = JSON.parse(readFileSync(path.join(root, 'Rita/snapshot/kb.json'), 'utf8'));
    // meta на сервере — ещё и служебное (хеш и время загрузки базы знаний).
    for (const t of Object.keys(local.tables).filter((x) => x !== 'meta')) assert.equal(kb.body.tables[t].length, local.tables[t].length, `таблица ${t}`);
    assert.equal(typeof kb.body.tables.weight[0].w, 'number', 'числа — числами');
    const r1 = createRita(kb.body);
    const ev = evaluateExamples(r1.kb);
    assert.equal(ev.ok, ev.total, ev.fails.map((f) => `${f.id}: ${f.diff.join('; ')}`).join('\n'));

    // Инженерное рассуждение на PHP: публичный чистый расчёт, без изменения базы или геометрии.
    const engineering = await request('POST', '/rita/engineer', null, { product: 'стол', params: { L: 2400, t: 12 }, improve: true });
    assert.equal(engineering.status, 200);
    assert.equal(engineering.body.params.t, 37);
    assert.ok(engineering.body.fixed.some((x) => x.id === 'top-sag'));
    assert.equal((await request('POST', '/rita/engineer', null, { product: 'стол', params: { L: 'bad' } })).status, 422);
    assert.equal((await request('POST', '/rita/engineer', null, { product: 'неведомое изделие' })).body.status, 'unknown-product');
    const beam = await request('POST', '/rita/engineer/beam', null, { spanMm: 1000, widthMm: 100, heightMm: 20, loadN: 1000, material: { E: 200000, yield: 245 } });
    assert.equal(beam.status, 200);
    assert.equal(beam.body.stressMPa, 37.5);
    assert.equal(beam.body.feasible, true);
    assert.equal((await request('POST', '/rita/engineer/beam', null, { spanMm: 0 })).status, 422);

    // Опыт пользователей: оценка гостя — да, снимок гостя — нет, снимок вошедшего — да.
    assert.equal((await request('POST', '/rita/rating', null, { episodeAt: '2026-10-25T10:00:00Z', request: 'плита 100×60×8', score: -1, comment: 'не та толщина', correction: 'box name=плита size=100,60,8' })).status, 200);
    const shot = 'data:image/png;base64,iVBORw0KGgo=';
    assert.equal((await request('POST', '/rita/note', null, { kind: 'screenshot', image: shot })).status, 401);
    const email = `vera-${Date.now()}@mir.test`;
    await request('POST', '/auth/register', 'vera', { name: 'Вера', email, password: 'Rita-test-123!' });
    assert.equal((await request('POST', '/rita/note', 'vera', { kind: 'screenshot', image: shot, text: 'стойка не по центру' })).status, 200);
    assert.equal((await request('POST', '/rita/note', 'vera', { kind: 'link', url: 'ftp://x' })).status, 422);
    assert.equal((await request('POST', '/rita/example', 'vera', { text: 'Лист 500×300×2', expect: 'box name=лист size=500,300,2' })).status, 200);
    assert.equal((await request('GET', '/rita/feedback', 'vera')).status, 403, 'опыт на разбор — администратору');
    await request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });
    execFileSync('php', ['Rita/tests/settings-secret-fixture.php', env.MIR_DB_SQLITE_PATH], { cwd: root, env });
    assert.equal((await request('GET', '/rita/settings')).status, 403);
    assert.equal((await request('GET', '/rita/settings', 'vera')).status, 403);
    assert.equal((await request('PUT', '/rita/settings', 'vera', { key: 'top_k', value: 5, revision: 0 })).status, 403);
    const settings = (await request('GET', '/rita/settings', 'admin')).body.items;
    const top = settings.find((x) => x.key === 'top_k');
    assert.deepEqual([top.value, top.type, top.min, top.max, top.source, top.revision], [3, 'integer', 1, 100, 'rita_param', 0]);
    assert.ok(!JSON.stringify(settings).includes('secret'));
    assert.ok(!JSON.stringify((await request('GET', '/rita/kb')).body).includes('secret'));
    assert.equal((await request('PUT', '/rita/settings', 'admin', { key: 'secret_api_key', value: 1, revision: 0 })).status, 422);
    assert.equal((await request('PUT', '/rita/settings', 'admin', { key: 'top_k', value: 2.5, revision: 0 })).status, 422);
    assert.equal((await request('PUT', '/rita/settings', 'admin', { key: 'top_k', value: 101, revision: 0 })).status, 422);
    const changed = await request('PUT', '/rita/settings', 'admin', { key: 'top_k', value: 5, revision: 0 });
    assert.equal(changed.status, 200);
    assert.deepEqual([changed.body.value, changed.body.source, changed.body.revision], [5, 'admin', 1]);
    assert.equal((await request('PUT', '/rita/settings', 'admin', { key: 'top_k', value: 4, revision: 0 })).status, 409);
    const changedKb = (await request('GET', '/rita/kb')).body;
    assert.notEqual(changedKb.version, kb.body.version);
    assert.equal(changedKb.tables.param.find((x) => x.k === 'top_k').v, 5);
    assert.equal(createRita(changedKb).kb.param('top_k', 3), 5);
    assert.equal((await request('GET', '/rita/settings', 'admin')).body.items.find((x) => x.key === 'top_k').revision, 1);
    assert.equal((await request('GET', '/rita/algorithms')).status, 403);
    assert.equal((await request('GET', '/rita/algorithms', 'vera')).status, 403);
    const catalog = await request('GET', '/rita/algorithms', 'admin');
    assert.equal(catalog.status, 200);
    assert.equal(catalog.body.items.find((x) => x.id === 'rita.client.engineering.beam').environment, 'javascript');
    const id = catalog.body.items[0].id;
    assert.equal((await request('GET', `/rita/algorithms/${id}`)).status, 403);
    assert.equal((await request('GET', `/rita/algorithms/${id}`, 'vera')).status, 403);
    assert.deepEqual((await request('GET', `/rita/algorithms/${id}`, 'admin')).body, catalog.body.items[0]);
    assert.equal((await request('GET', '/rita/algorithms/unknown', 'admin')).status, 404);
    const draftPath = '/rita/algorithms/rita.engineer.beam/variants';
    const draft = { type: 'calculation', version: 'candidate-1', sourceVersion: '1', description: 'Проверка балки', inputs: { spanMm: 1000 }, config: { limit: 5 }, dependencies: [] };
    assert.equal((await request('POST', draftPath, null, draft)).status, 403);
    assert.equal((await request('POST', draftPath, 'vera', draft)).status, 403);
    assert.equal((await request('POST', draftPath, 'admin', { ...draft, type: 'unknown' })).status, 422);
    assert.equal((await request('POST', draftPath, 'admin', { ...draft, description: 'x'.repeat(61000) })).status, 413);
    const created = await request('POST', draftPath, 'admin', draft);
    assert.equal(created.status, 201);
    const { hash, ...content } = created.body;
    assert.equal(hash, createHash('sha256').update(JSON.stringify(content)).digest('hex'));
    assert.equal(content.algorithmId, 'rita.engineer.beam');
    assert.equal(content.sourceHash, catalog.body.items.find((x) => x.id === content.algorithmId).sourceHash);
    assert.equal(content.status, 'draft');
    assert.ok(content.author);
    assert.deepEqual(content.inputs, draft.inputs);
    assert.deepEqual(content.config, draft.config);
    const stored = JSON.parse(execFileSync('php', ['-r', '$p=new PDO("sqlite:".$argv[1]); $s=$p->prepare("SELECT content, content_hash FROM rita_algorithm_draft WHERE algorithm_id=? AND version=?"); $s->execute([$argv[2],$argv[3]]); print json_encode($s->fetch(PDO::FETCH_ASSOC));', env.MIR_DB_SQLITE_PATH, content.algorithmId, content.version], { encoding: 'utf8' }));
    assert.deepEqual(JSON.parse(stored.content), content);
    assert.equal(stored.content_hash, hash);
    assert.equal((await request('POST', draftPath, 'admin', draft)).status, 409);
    assert.equal((await request('POST', draftPath, 'admin', { ...draft, version: 'candidate-2', dependencies: [{ id: 'missing', version: '1' }] })).status, 422);
    assert.equal((await request('POST', '/rita/algorithms/rita.engineer.assess/variants', 'admin', { ...draft, type: 'product-rules' })).status, 422);
    const exprPath = '/rita/algorithms/rita.expression.evaluate/variants';
    const candidate = { type: 'expression', version: 'expr-good', sourceVersion: '1', description: 'Формулы', inputs: ['x'], config: { expressions: { a: 'x*2', b: 'a+1/(x-x)' } }, dependencies: [] };
    const verifyCandidate = async (data) => {
      const saved = await request('POST', exprPath, 'admin', data);
      assert.equal(saved.status, 201);
      const route = `${exprPath}/${data.version}/validate`;
      assert.equal((await request('POST', route, 'vera', { hash: saved.body.hash })).status, 403);
      const result = await request('POST', route, 'admin', { hash: saved.body.hash });
      assert.equal(result.status, 200);
      assert.deepEqual([result.body.version, result.body.hash], [data.version, saved.body.hash]);
      assert.equal((await request('POST', route, 'admin', { hash: '0'.repeat(64) })).status, 409);
      return result.body;
    };
    assert.equal((await verifyCandidate(candidate)).valid, true);
    const exampleDraft = { ...candidate, version: 'example-test', config: { expressions: { b: 'a+1', a: 'x*2' } } };
    const exampleSaved = await request('POST', exprPath, 'admin', exampleDraft);
    const exampleRoute = `${exprPath}/example-test/test`;
    const examples = [{ input: { x: 3 }, expected: { a: 6, b: 7 } }, { input: { x: 4 }, expected: { a: 8, b: 10 } }];
    assert.equal((await request('POST', exampleRoute, 'vera', { hash: exampleSaved.body.hash, examples })).status, 403);
    const exampleRun = await request('POST', exampleRoute, 'admin', { hash: exampleSaved.body.hash, examples });
    assert.equal(exampleRun.status, 200);
    assert.deepEqual(exampleRun.body.examples.map((x) => [x.actual.a, x.actual.b, x.passed]), [[6, 7, true], [8, 9, false]]);
    assert.equal(exampleRun.body.passed, false);
    assert.equal(exampleRun.body.handlerHash, exampleSaved.body.sourceHash);
    const successful = await request('POST', exampleRoute, 'admin', { hash: exampleSaved.body.hash, examples: examples.slice(0, 1) });
    assert.equal(successful.body.passed, true);
    const prepareRoute = `${exprPath}/example-test/prepare`;
    const prepareInput = { hash: exampleSaved.body.hash, runId: successful.body.id };
    assert.equal((await request('POST', prepareRoute, null, prepareInput)).status, 403);
    assert.equal((await request('POST', prepareRoute, 'vera', prepareInput)).status, 403);
    assert.equal((await request('POST', prepareRoute, 'admin', { ...prepareInput, runId: exampleRun.body.id })).status, 409);
    assert.equal((await request('POST', prepareRoute, 'admin', { ...prepareInput, hash: '0'.repeat(64) })).status, 409);
    assert.equal((await request('POST', '/rita/algorithms/unknown/variants/example-test/prepare', 'admin', prepareInput)).status, 422);
    const prepared = await request('POST', prepareRoute, 'admin', prepareInput);
    assert.equal(prepared.status, 200);
    assert.equal(prepared.body.state, 'prepared');
    assert.equal(prepared.body.active, false);
    assert.equal(prepared.body.manifest.handlerHash, exampleSaved.body.sourceHash);
    assert.equal(prepared.body.manifest.draft.config.expressions.b, 'a+1');
    assert.deepEqual((await request('POST', prepareRoute, 'admin', prepareInput)).body, prepared.body);
    const registryRow = JSON.parse(execFileSync('php', ['-r', '$p=new PDO("sqlite:".$argv[1]); $s=$p->query("SELECT hash,data_json FROM rita_algorithm_version WHERE version=\u0027example-test\u0027"); print json_encode($s->fetch(PDO::FETCH_ASSOC));', env.MIR_DB_SQLITE_PATH], { encoding: 'utf8' }));
    assert.equal(registryRow.hash, prepared.body.hash);
    assert.equal(createHash('sha256').update(registryRow.data_json).digest('hex'), prepared.body.hash);
    assert.deepEqual(JSON.parse(registryRow.data_json), prepared.body.manifest);
    execFileSync('php', ['-r', '$p=new PDO("sqlite:".$argv[1]); $p->exec("UPDATE rita_algorithm_version SET hash=\u0027".str_repeat("0",64)."\u0027 WHERE version=\u0027example-test\u0027");', env.MIR_DB_SQLITE_PATH]);
    assert.equal((await request('POST', prepareRoute, 'admin', prepareInput)).status, 409);
    const persisted = JSON.parse(execFileSync('php', ['-r', '$p=new PDO("sqlite:".$argv[1]); $s=$p->prepare("SELECT result_json FROM rita_algorithm_example_run WHERE id=?"); $s->execute([$argv[2]]); print $s->fetchColumn();', env.MIR_DB_SQLITE_PATH, successful.body.id], { encoding: 'utf8' }));
    assert.deepEqual(persisted, successful.body);
    assert.equal((await request('POST', exampleRoute, 'admin', { hash: exampleSaved.body.hash, examples: [] })).status, 422);
    const zeroDraft = await request('POST', exprPath, 'admin', { ...candidate, version: 'example-zero', config: { expressions: { a: '1/x' } } });
    const zero = await request('POST', `${exprPath}/example-zero/test`, 'admin', { hash: zeroDraft.body.hash, examples: [{ input: { x: 0 }, expected: { a: 0 } }] });
    assert.equal(zero.body.passed, false);
    assert.match(zero.body.examples[0].error, /ноль/);
    execFileSync('php', ['-r', '$p=new PDO("sqlite:".$argv[1]); $p->exec("UPDATE rita_algorithm_draft SET content=content || \u0027 \u0027 WHERE version=\u0027example-test\u0027");', env.MIR_DB_SQLITE_PATH]);
    assert.equal((await request('POST', exampleRoute, 'admin', { hash: exampleSaved.body.hash, examples: examples.slice(0, 1) })).status, 409);
    for (const [version, expressions, field] of [
      ['expr-unknown', { a: 'x+unknown' }, 'config.expressions.a'],
      ['expr-cycle', { a: 'b+1', b: 'a+1' }, 'config.expressions.a'],
      ['expr-injection', { a: 'system(x)' }, 'config.expressions.a'],
      ['expr-unsupported', { a: 'x%2' }, 'config.expressions.a'],
    ]) {
      const result = await verifyCandidate({ ...candidate, version, config: { expressions } });
      assert.equal(result.valid, false);
      assert.ok(result.errors.some((e) => e.field === field));
    }
    // Балка проверяется по своей схеме: у этого черновика входы — объект, а не список входов расчёта.
    const unsupported = await request('POST', `${draftPath}/${draft.version}/validate`, 'admin', { hash });
    assert.equal(unsupported.body.valid, false);
    assert.equal(unsupported.body.errors[0].field, 'inputs');
    const page = await request('GET', '/rita/algorithms?limit=2&offset=1', 'admin');
    assert.deepEqual(page.body, { items: catalog.body.items.slice(1, 3), total: catalog.body.items.length, limit: 2, offset: 1 });
    assert.deepEqual((await request('GET', '/rita/algorithms?offset=99', 'admin')).body.items, []);
    for (const q of ['limit=0', 'limit=101', 'offset=-1', 'limit[]=2', 'offset=1.5']) {
      assert.equal((await request('GET', `/rita/algorithms?${q}`, 'admin')).status, 422);
    }
    assert.ok(!JSON.stringify(page.body).includes('secret'));
    assert.equal((await request('GET', '/rita/dependencies')).status, 403);
    assert.equal((await request('GET', '/rita/dependencies', 'vera')).status, 403);
    const graph = await request('GET', '/rita/dependencies', 'admin');
    assert.equal(graph.status, 200);
    assert.deepEqual(graph.body.edges, [
      { from: 'algorithm:rita.client.engineering.product-load@1', to: 'algorithm:rita.client.engineering.beam@1', type: 'depends_on', source: 'trusted-catalog' },
      { from: 'algorithm:rita.engineer.assess@1', to: 'algorithm:rita.expression.evaluate@1', type: 'depends_on', source: 'trusted-catalog' },
    ]);
    assert.ok(graph.body.nodes.some((x) => x.key === 'setting:top_k' && x.revision === 1));
    assert.equal(graph.body.nodes.find((x) => x.key === 'algorithm:rita.client.engineering.beam@1').environment, 'javascript');
    assert.equal(graph.body.nodes.find((x) => x.key === 'algorithm:rita.engineer.assess@1').environment, 'php');
    assert.ok(!JSON.stringify(graph.body).includes('secret'));
    assert.deepEqual(graph.body.cycles, []);
    const filtered = await request('GET', '/rita/dependencies?id=rita.engineer.assess', 'admin');
    assert.deepEqual(filtered.body.nodes.map((x) => x.key), ['algorithm:rita.engineer.assess@1', 'algorithm:rita.expression.evaluate@1']);
    assert.equal((await request('GET', '/rita/dependencies?id=unknown', 'admin')).status, 404);
    const fb = await request('GET', '/rita/feedback', 'admin');
    assert.equal(fb.status, 200);
    assert.deepEqual(fb.body.feedback.map((x) => x.kind).sort(), ['example', 'note', 'rating']);
    const note = fb.body.feedback.find((x) => x.kind === 'note');
    assert.equal(note.has_image, 1);
    assert.equal((await request('GET', `/rita/feedback/${note.id}/image`, 'admin')).body.image, shot);
    assert.equal((await request('PUT', `/rita/feedback/${note.id}`, 'admin', { status: 'used' })).status, 200);

    // Зрение Риты: образец «фото → эскиз» — только от вошедших; администратор видит, открывает целиком и размечает класс.
    const photo = { image: 'data:image/jpeg;base64,/9j/4AAQSkZJRg==', name: 'плита', summary: 'Деталь 300 × 200 мм: 4 прям., 0 дуг; отверстия: Ø40, Ø40',
      params: { size: 300, dimension: 'width', sensitivity: 0, detail: 0.5 }, result: { width: 300, height: 200, holes: [{ kind: 'circle', d: 40 }] },
      entities: [{ kind: 'line', u1: -150, v1: 0, u2: 150, v2: 0 }, { kind: 'circle', uc: -75, vc: 100, r: 20 }] };
    assert.equal((await request('POST', '/rita/photo', null, photo)).status, 401);
    assert.equal((await request('POST', '/rita/photo', 'vera', { ...photo, image: 'http://x/y.jpg' })).status, 422);
    assert.equal((await request('POST', '/rita/photo', 'vera', photo)).status, 200);
    assert.equal((await request('GET', '/rita/photo', 'vera')).status, 403);
    const photos = (await request('GET', '/rita/photo?status=new', 'admin')).body.photos;
    assert.equal(photos.length, 1);
    assert.equal(photos[0].result.width, 300);
    assert.equal(photos[0].image, undefined, 'в списке — без фото');
    const one = (await request('GET', `/rita/photo/${photos[0].id}`, 'admin')).body;
    assert.equal(one.image, photo.image);
    assert.deepEqual(one.entities, photo.entities);
    assert.equal((await request('PUT', `/rita/photo/${photos[0].id}`, 'admin', { label: 'плита', status: 'used' })).status, 200);
    assert.equal((await request('GET', `/rita/photo/${photos[0].id}`, 'admin')).body.label, 'плита');

    // Общие выученные веса и слова → в снимке; Рита со снимком сервера понимает выученное.
    assert.equal((await request('PUT', '/rita/learned', 'vera', { learned: [] })).status, 403);
    const saved = await request('PUT', '/rita/learned', 'admin', { learned: [{ feature: 'part:лист', target: 'cmd:box', delta: 2.5 }], lexemes: [{ form: 'лист', concept: 'part:лист', w: 1, mode: 'stem', lang: 'ru' }] });
    assert.equal(saved.status, 200);
    const kb2 = (await request('GET', '/rita/kb')).body;
    assert.deepEqual(kb2.learned, [{ feature: 'part:лист', target: 'cmd:box', delta: 2.5 }]);
    assert.notEqual(kb2.version, kb.body.version);
    const r2 = createRita(kb2, { learned: kb2.learned });
    for (const lx of kb2.lexemes) r2.kb.addLexeme(lx);
    assert.equal(r2.format(r2.sort('Лист 500×300×2').commands), 'box name=лист size=500,300,2');
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
