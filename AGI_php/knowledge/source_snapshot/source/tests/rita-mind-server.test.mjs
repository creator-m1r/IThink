// Разум Риты на сервере (Rita/brain/learning/RitaMind.php) вместе с ядром JavaScript (rita-mind.mjs): изделие, выученное
// из постройки, — на сервер; другой человек подтверждает; оценки «верно» → сервер сам доверяет изделие всем → оно в
// снимке базы, и Рита любого пользователя строит его сама. Вопросы Риты и ответ «как табурет» → изделие-потомок.
// Схема с кодом не принимается.
import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';
import { createRita } from '../../Rita/js/rita.mjs';
import { loadSnapshot } from '../../Rita/tools/eval.mjs';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);
const freePort = async () => { const l = net.createServer(); l.listen(0, '127.0.0.1'); await once(l, 'listening'); const p = l.address().port; await new Promise((r) => l.close(r)); return p; };

test('разум Риты: выучить, подтвердить, оценить опытом, доверить всем; вопросы и ответы', { timeout: 120000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-mind-'));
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
    for (const who of ['vera', 'oleg']) await request('POST', '/auth/register', who, { name: who, email: `${who}-${Date.now()}@mir.test`, password: 'Rita-test-123!' });
    await request('POST', '/auth/login', 'admin', { email: adminEmail, password: adminPassword });

    // Рита у Веры выучила «пуф» из постройки модели (схема от габарита) и отправила на сервер.
    const local = createRita(loadSnapshot());
    const built = local.parse('box name=сиденье size=400,400,60 at=0,0,360\nbox name=ножка size=40,40,360 at=20,20,0;340,20,0;20,340,0;340,340,0\nbox name=подушка size=400,400,80 at=0,0,420');
    const g = local.learnProduct('пуф', built.commands, { remember: false, text: 'Спроектируй пуф 400×400×500' });
    assert.ok(g.fidelity && g.scaled, 'схема повторяет постройку и строится крупнее');
    const item = { product: g.product, kind: g.kind, src: 'model' };
    assert.equal((await request('POST', '/rita/product', null, item)).status, 401, 'учить — вошедшим');
    const learned = await request('POST', '/rita/product', 'vera', item);
    assert.equal(learned.status, 200);
    assert.deepEqual([learned.body.action, learned.body.status], ['learned', 'new']);
    // Олег учит то же изделие — подтверждение; другую схему чужого изделия не принимает.
    assert.equal((await request('POST', '/rita/product', 'oleg', item)).body.action, 'confirmed');
    const other = await request('POST', '/rita/product', 'oleg', { ...item, product: { ...item.product, defaults: 'L=500;W=500;H=450' } });
    assert.equal(other.body.action, 'conflict');
    // Пока не проверено опытом — в снимке его нет.
    assert.deepEqual((await request('GET', '/rita/kb')).body.products, []);

    // Код в схеме и неизвестные команды не принимаются.
    for (const bad of ['box name=<script> size=1,1,1', 'eval code=1', 'box name=a size={L}"']) {
      const r = await request('POST', '/rita/product', 'vera', { product: { ...item.product, name: 'плохой', template: bad } });
      assert.equal(r.status, 422, bad);
    }
    assert.equal((await request('POST', '/rita/product', 'vera', { product: { name: 'стол', template: 'box size=1,1,1' } })).status, 422, 'изделие базы знаний — не переучивается');

    // Повторные оценки одного человека считаются одним мнением для распространения знания.
    const sameVoter = { ...item, product: { ...item.product, name: 'пуф опора', title_ru: 'Пуф-опора', words: 'пуф опора' } };
    assert.equal((await request('POST', '/rita/product', 'vera', sameVoter)).body.status, 'new');
    await request('POST', '/rita/rating', 'vera', { request: 'Пуф опора 600×500×450', score: 1 });
    await request('POST', '/rita/rating', 'vera', { request: 'Пуф опора для прихожей', score: 1 });

    // Опыт: две оценки «верно» по запросам с пуфом, одна «не то» без исправления по другому запросу.
    await request('POST', '/rita/rating', 'vera', { request: 'Пуф 600×500×450', score: 1 });
    await request('POST', '/rita/rating', 'oleg', { request: 'пуф для прихожей', score: 1 });
    await request('POST', '/rita/rating', 'oleg', { request: 'Табурет-стремянка', score: -1 });
    assert.equal((await request('POST', '/rita/reflect', 'vera')).status, 403, 'оценить опыт сейчас — администратору');
    const rep = await request('POST', '/rita/reflect', 'admin');
    assert.equal(rep.status, 200);
    assert.deepEqual(rep.body.trusted, ['пуф'], 'две оценки «верно» — доверить всем');
    assert.equal(rep.body.questions, 1, 'запрос «не то» без исправления — вопрос');
    // Повтор оценки не копит счёт.
    const again = await request('POST', '/rita/reflect', 'admin');
    assert.deepEqual(again.body.trusted, []);
    assert.equal(again.body.questions, 0, 'одно исправление не создаёт повторный вопрос при каждом отражении');
    const list = (await request('GET', '/rita/products', 'admin')).body.products;
    const trustedPuff = list.find((x) => x.name === 'пуф');
    assert.deepEqual([trustedPuff.good, trustedPuff.bad, trustedPuff.confirms, trustedPuff.status], [2, 0, 2, 'trusted']);
    const sameVoterPuff = list.find((x) => x.name === 'пуф опора');
    assert.deepEqual([sameVoterPuff.good, sameVoterPuff.bad, sameVoterPuff.status], [1, 0, 'new']);

    // Проверенное — в снимке: Рита любого пользователя (новый экземпляр) строит пуф сама.
    const snap = (await request('GET', '/rita/kb')).body;
    assert.equal(snap.products.length, 1);
    const anyone = createRita(snap);
    const p = anyone.product('Пуф 600×500×450');
    assert.equal(p?.name, 'пуф');
    assert.equal(p.commands.find((c) => c.args.name === 'ножка').args.at.length, 4);
    assert.deepEqual(p.commands.find((c) => c.args.name === 'сиденье').args.size, [600, 500, 60]);

    // Вопросы Риты: копятся, видны всем; ответ «как скамья …» — изделие-потомок с размерами из ответа.
    const q = { kind: 'unknown_product', subject: 'банкетка', ask: 'Не знаю, что такое «банкетка». На что это похоже?', options: ['как скамья', 'как табурет'], request: 'Сделай банкетку' };
    assert.equal((await request('POST', '/rita/question', null, q)).body.n, 1);
    assert.equal((await request('POST', '/rita/question', null, q)).body.n, 2);
    const open = (await request('GET', '/rita/questions')).body.questions;
    assert.ok(open.some((x) => x.id === 'unknown_product:банкетка' && x.n === 2 && x.options.length === 2));
    assert.equal((await request('POST', '/rita/answer', null, { id: 'unknown_product:банкетка', answer: 'как скамья' })).status, 401);
    // Ответ из найденного Ритой (15.11) — с источником; источник-мусор не принимается.
    const source = { name: 'Википедия', title: 'Банкетка', url: 'https://ru.wikipedia.org/wiki/%D0%91%D0%B0%D0%BD%D0%BA%D0%B5%D1%82%D0%BA%D0%B0', quote: 'Банкетка — короткая скамья без спинки.' };
    const ans = await request('POST', '/rita/answer', 'oleg', { id: 'unknown_product:банкетка', answer: 'Это как скамья, только короче: 1000×350, высота 420', source });
    assert.equal(ans.status, 200);
    assert.equal(ans.body.learned.name, 'банкетка');
    const bench = (await request('GET', '/rita/products?status=new', 'admin')).body.products.find((x) => x.name === 'банкетка');
    assert.deepEqual([bench.base, bench.defaults, bench.template], ['скамья', 'L=1000;W=350;H=420', '...']);
    assert.equal(bench.src, 'web');
    assert.deepEqual([bench.source.title, bench.source.url, bench.source.quote], [source.title, source.url, source.quote]);
    assert.equal(trustedPuff.source ?? null, null, 'у выученного из постройки источника нет');
    const junk = await request('POST', '/rita/product', 'vera', { ...item, product: { ...item.product, name: 'пуфик', words: 'пуфик' }, source: { url: 'javascript:alert(1)' } });
    assert.equal(junk.body.action, 'learned');
    assert.equal((await request('GET', '/rita/products', 'admin')).body.products.find((x) => x.name === 'пуфик').source, null);
    assert.ok(bench.words.split(',').includes('банкетку'));
    assert.equal((await request('PUT', '/rita/product', 'admin', { name: 'банкетка', status: 'trusted' })).status, 200);
    const kb2 = (await request('GET', '/rita/kb')).body;
    assert.equal(kb2.products.find((x) => x.product.name === 'банкетка').source.url, source.url, 'источник — в снимке для всех');
    const all = createRita(kb2);
    assert.equal(all.kb.learnedProducts().find((x) => x.product.name === 'банкетка').source.title, 'Банкетка');
    assert.deepEqual(all.product('Банкетка').params.L, 1000, 'потомок скамьи — строится по её схеме');
    assert.ok(all.product('Банкетка').commands.some((c) => c.args.name === 'опора'));
    // Тот же проверенный опыт доступен серверному инженеру с родом, размерами и правилами скамьи.
    const engineered = await request('POST', '/rita/engineer', null, { product: 'банкетка' });
    assert.equal(engineered.status, 200);
    assert.deepEqual(engineered.body.chain, ['банкетка', 'скамья']);
    assert.deepEqual([engineered.body.params.L, engineered.body.params.W, engineered.body.params.H], [1000, 350, 420]);

    // Состояние разума — журнал решений.
    const mind = (await request('GET', '/rita/mind', 'admin')).body;
    assert.deepEqual(mind.products, { new: 2, trusted: 2 }); // «пуфик» и «пуф-опора» ещё не проверены опытом
    for (const a of ['learn', 'confirm', 'trust', 'ask', 'answer', 'reflect']) assert.ok(mind.log.some((x) => x.action === a), a);
    assert.equal((await request('GET', '/rita/mind', 'vera')).status, 403);
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
