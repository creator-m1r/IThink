import test from 'node:test';
import assert from 'node:assert/strict';
import { spawn, execFileSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';
import { fileURLToPath } from 'node:url';
import { createReason } from '../../Rita/js/rita-reason.mjs';

const root = fileURLToPath(new URL('../..', import.meta.url));

test('согласование рождения в PHP и браузере с грамматикой и без неё', () => {
  const snapshot = { tables: {
    entity: [
      { id: 'monet', title_ru: 'Моне', gender: 'm' },
      { id: 'woman', title_ru: 'Анна', gender: 'f' },
      { id: 'heart', title_ru: 'Сердце', gender: 'n' },
      { id: 'children', title_ru: 'Дети', number: 'pl' },
      { id: 'unknown', title_ru: 'Неизвестный' },
    ],
    fact: ['monet', 'woman', 'heart', 'children', 'unknown'].map(subject => ({ subject, predicate: 'born', object: '1840' })),
  } };
  const php = 'require "Rita/brain/reasoning/RitaReason.php"; $r = new RitaReason(json_decode(stream_get_contents(STDIN), true)); print json_encode([$r->explain("monet"), $r->explain("woman"), $r->explain("heart"), $r->explain("children"), $r->explain("unknown"), $r->qa("когда Моне?")]);';
  for (const withGrammar of [false, true]) {
    if (withGrammar) {
      snapshot.tables.lemma = [{ lemma: 'родиться', paradigm: 'birth', stem: 'роди' }];
      snapshot.tables.ending = ['м', 'ла', 'ло', 'ли'].map((ending, i) => ({ paradigm: 'birth', gram: ['past_m', 'past_f', 'past_n', 'past_pl'][i], ending }));
    }
    const browser = createReason(snapshot);
    const results = [
      JSON.parse(execFileSync('php', ['-r', php], { cwd: root, input: JSON.stringify(snapshot) })),
      ['monet', 'woman', 'heart', 'children', 'unknown'].map(id => browser.explain(id)).concat(browser.qa('когда Моне?')),
    ];
    for (const [monet, woman, heart, children, unknown, qa] of results) {
      assert.match(monet.text, withGrammar ? /Моне.*родимся/u : /Моне.*родился/u);
      assert.match(woman.text, /Анна.*родилась/u);
      assert.match(heart.text, /Сердце.*родилось/u);
      assert.match(children.text, /Дети.*родились/u);
      assert.doesNotMatch(unknown.text, /родил/u);
      assert.equal(qa.answer, withGrammar ? 'Моне родимся: 1840.' : 'Моне родился: 1840.');
    }
  }
});

test('вывод: обход в ширину, циклы, веса и правила на заданном снимке', () => {
  const snapshot = { tables: { link: [
    { from_id: 'human', to_id: 'mammal', rel: 'is_a', w: 0 },
    { from_id: 'mammal', to_id: 'vertebrate', rel: 'is_a', w: 0.2 },
    { from_id: 'vertebrate', to_id: 'animal', rel: 'is_a', w: 1 },
    { from_id: 'animal', to_id: 'human', rel: 'is_a', w: 1 },
    { from_id: 'human', to_id: 'b', rel: 'custom' },
    { from_id: 'human', to_id: 'a', rel: 'custom' },
    { from_id: 'a', to_id: 'c', rel: 'custom' },
    { from_id: 'b', to_id: 'c', rel: 'custom' },
  ], reason: [{ kind: 'transitive', rule: '{"rel":"custom"}' }] } };
  const php = 'require "Rita/brain/reasoning/RitaReason.php"; $r = new RitaReason(json_decode(stream_get_contents(STDIN), true)); print json_encode([$r->deduce("human", "custom"), $r->infer("human")]);';
  const [deduced, inferred] = JSON.parse(execFileSync('php', ['-r', php], { cwd: root, input: JSON.stringify(snapshot) }));
  assert.deepEqual(deduced, { entity: 'human', rel: 'custom', reachable: ['a', 'b', 'c'] });
  assert.deepEqual(inferred.facts.filter(f => f.predicate === 'is_a').map(f => f.object), ['mammal', 'vertebrate', 'animal']);
  assert.deepEqual(inferred.facts.filter(f => f.predicate === 'custom').map(f => f.object), ['a', 'b', 'c']);
});

test('сравнение множеств значений, включая отсутствующие и повторные', () => {
  const snapshot = { tables: {
    entity: [{ id: 'a', kind: 'one', title_ru: 'Первый' }, { id: 'b', kind: 'two', title_ru: 'Второй' }],
    fact: [{ subject: 'a', predicate: 'p', object: 'общий' }, { subject: 'a', predicate: 'p', object: 'общий' }, { subject: 'a', predicate: 'p', object: 'лишний' }, { subject: 'b', predicate: 'p', object: 'общий' }],
    link: [{ from_id: 'b', rel: 'r', to_id: 'a' }],
    answer_tpl: [{ id: 'compare', template: 'Общее: {common}. Различия: {different}.' }],
  } };
  const php = 'require "Rita/brain/reasoning/RitaReason.php"; $r = new RitaReason(json_decode(stream_get_contents(STDIN), true)); print json_encode($r->compare("a", "b"));';
  const result = JSON.parse(execFileSync('php', ['-r', php], { cwd: root, input: JSON.stringify(snapshot) }));
  assert.deepEqual(result.common, [{ source: 'fact', predicate: 'p', values: ['общий'] }]);
  assert.deepEqual(result.different, [
    { source: 'kind', predicate: 'kind', a: ['one'], b: ['two'] },
    { source: 'link', predicate: 'r', a: [], b: ['a'] },
    { source: 'fact', predicate: 'p', a: ['лишний'], b: [] },
  ]);
  assert.match(result.text, /Общее: p: общий/);
  assert.match(result.text, /Второй — Первый/);
});

test('аналогия считает уникальные общие связи и предикаты', () => {
  const snapshot = { tables: {
    entity: [{ id: 'a', kind: 'k', title_ru: 'Первый' }, { id: 'b', kind: 'k', title_ru: 'Второй' }, { id: 'c', kind: 'k', title_ru: 'Третий' }, { id: 'd', kind: 'other', title_ru: 'Другой' }],
    link: [{ from_id: 'a', rel: 'r', to_id: 'x' }, { from_id: 'a', rel: 'r', to_id: 'y' }, { from_id: 'b', rel: 'r', to_id: 'z' }, { from_id: 'c', rel: 'other', to_id: 'a' }, { from_id: 'd', rel: 'r', to_id: 'x' }],
    fact: [{ subject: 'a', predicate: 'p', object: 'x' }, { subject: 'b', predicate: 'p', object: 'y' }, { subject: 'c', predicate: 'r', object: 'x' }],
  } };
  const php = 'require "Rita/brain/reasoning/RitaReason.php"; $r = new RitaReason(json_decode(stream_get_contents(STDIN), true)); print json_encode([$r->analogy("a"), $r->analogy("a", 1)]);';
  const [result, limited] = JSON.parse(execFileSync('php', ['-r', php], { cwd: root, input: JSON.stringify(snapshot) }));
  const common = [{ source: 'link', predicate: 'r' }, { source: 'fact', predicate: 'p' }];
  assert.deepEqual(result, [
    { id: 'a', title: 'Первый', score: 2, common },
    { id: 'b', title: 'Второй', score: 2, common },
    { id: 'c', title: 'Третий', score: 0, common: [] },
  ]);
  assert.deepEqual(limited, [result[0]]);
});

test('вывод через HTTP и настоящий снимок базы', { timeout: 120000 }, async t => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-reason-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env });
    const listener = net.createServer();
    listener.listen(0, '127.0.0.1');
    await once(listener, 'listening');
    const port = listener.address().port;
    await new Promise(resolve => listener.close(resolve));
    const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { cwd: root, env });
    for (let n = 0; n < 100 && !(await fetch(base + '/health').then(r => r.ok).catch(() => false)); n++) await new Promise(resolve => setTimeout(resolve, 50));
    const post = async (route, body) => {
      const response = await fetch(base + '/api/v1/rita/reason/' + route, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' }, body: JSON.stringify(body) });
      return { status: response.status, body: await response.json() };
    };
    const math = async (route, body) => {
      const response = await fetch(base + '/api/v1/rita/math/' + route, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' }, body: JSON.stringify(body) });
      return { status: response.status, body: await response.json() };
    };
    for (const [route, input, expected] of [
      ['percent', { n: 200, p: 15 }, { result: 30 }],
      ['percent', { part: 3, whole: 12 }, { result: 25 }],
      ['proportion', { a: 2, b: 3, c: 4 }, { x: 6 }],
      ['stats', { values: [3, 1, 4, 1, 5] }, { sum: 14, count: 5, mean: 2.8, median: 3, range: 4 }],
      ['stats', { values: [8, -2, 4, 2] }, { sum: 12, count: 4, mean: 3, median: 3, range: 10 }],
      ['probability', { favorable: 1, total: 4 }, { fraction: 0.25, percent: 25 }],
    ]) {
      const result = await math(route, input);
      assert.equal(result.status, 200, route);
      assert.deepEqual(result.body, expected, route);
    }
    for (const [route, input] of [
      ['percent', { part: 1, whole: 0 }], ['percent', { n: '200', p: 15 }],
      ['proportion', { a: 0, b: 3, c: 4 }], ['stats', { values: [] }],
      ['stats', { values: [1, null] }], ['probability', { favorable: 5, total: 4 }],
      ['probability', { favorable: 1, total: 0 }], ['probability', { favorable: 0.5, total: 4 }],
    ]) assert.equal((await math(route, input)).status, 422, route);
    const truth = await math('truth', { expr: 'a and b', vars: { a: false, b: true } });
    assert.equal(truth.status, 200);
    assert.deepEqual(truth.body, { result: false, table: [
      { vars: { a: false, b: false }, result: false },
      { vars: { a: false, b: true }, result: false },
      { vars: { a: true, b: false }, result: false },
      { vars: { a: true, b: true }, result: true },
    ] });
    assert.equal((await math('truth', { expr: 'a implies b', vars: { a: true, b: false } })).body.result, false);
    assert.equal((await math('truth', { expr: 'not (a or b) xor a', vars: { a: false, b: false } })).body.result, true);
    assert.equal((await math('truth', { expr: 'a implies b implies c', vars: { a: false, b: true, c: false } })).body.result, true);
    for (const input of [{ expr: 'a and', vars: { a: true } }, { expr: 'a or b', vars: { a: true } }, { expr: 'a', vars: { a: 1 } }, { expr: 'a;exit', vars: { a: true } }]) {
      assert.equal((await math('truth', input)).status, 422);
    }
    for (const [input, expected] of [
      [{ all_a_b: true, all_b_c: true }, { all_a_c: true, some_a_c: false, no_a_c: false }],
      [{ some_a_b: true, all_b_c: true }, { all_a_c: false, some_a_c: true, no_a_c: false }],
      [{ all_a_b: true, no_b_c: true }, { all_a_c: false, some_a_c: false, no_a_c: true }],
      [{ all_a_b: true, some_b_c: true }, { all_a_c: false, some_a_c: false, no_a_c: false }],
    ]) assert.deepEqual((await math('syllogism', input)).body, expected);
    assert.equal((await math('syllogism', { some_a_b: true, no_a_b: true })).status, 422);
    for (const [op, expected] of [['union', [1, 2, 3, 4]], ['intersection', [3]], ['difference', [1, 2]]]) {
      const result = await math('sets', { a: [1, 2, 3, 2], b: [3, 4, 4], op });
      assert.equal(result.status, 200);
      assert.deepEqual(result.body, expected);
    }
    assert.deepEqual((await math('sets', { a: [1, '1', null], b: ['1'], op: 'difference' })).body, [1, null]);
    assert.equal((await math('sets', { a: [], b: [], op: 'invalid' })).status, 422);
    const volga = await post('deduce', { entity: 'volga', rel: 'located_in' });
    assert.equal(volga.status, 200);
    assert.deepEqual(volga.body.reachable, ['russia', 'eurasia']);
    const nile = await post('deduce', { entity: 'nile', rel: 'located_in' });
    assert.equal(nile.status, 200);
    assert.deepEqual(nile.body.reachable, ['africa']);
    const human = await post('infer', { entity: 'human' });
    assert.equal(human.status, 200);
    assert.ok(human.body.facts.some(f => f.predicate === 'is_a' && f.object === 'mammals'));
    assert.equal((await post('deduce', { entity: 'volga' })).status, 422);
    for (const [question, type, entity, expected] of [
      ['когда открыли Америку?', 'when', 'america_discovery', '1492'],
      ['столица Франции?', 'capital', 'france', 'Париж'],
      ['где находится Нил?', 'where', 'nile', 'Африка'],
      ['кто открыл закон всемирного тяготения?', 'who', 'gravity_law', 'Ньютон'],
    ]) {
      const result = await post('qa', { question });
      assert.equal(result.status, 200, question);
      assert.equal(result.body.type, type, question);
      assert.equal(result.body.entity, entity, question);
      assert.ok(result.body.answer.includes(expected), question + ': ' + result.body.answer);
    }
    const unknown = await post('qa', { question: 'где находится Неизвестноград?' });
    assert.equal(unknown.status, 200);
    assert.match(unknown.body.answer, /не знаю/i);
    assert.equal((await post('qa', { question: '' })).status, 422);
    const countries = await post('compare', { a: 'russia', b: 'france' });
    assert.equal(countries.status, 200);
    assert.equal(countries.body.a, 'russia');
    assert.equal(countries.body.b, 'france');
    assert.ok(countries.body.common.some(x => x.source === 'kind' && x.values.includes('country')));
    assert.ok(countries.body.common.some(x => x.source === 'link' && x.predicate === 'located_in' && x.values.includes('eurasia')));
    assert.deepEqual(countries.body.different.find(x => x.source === 'fact' && x.predicate === 'capital'), { source: 'fact', predicate: 'capital', a: ['Москва'], b: ['Париж'] });
    assert.match(countries.body.text, /^Общее: /);
    assert.match(countries.body.text, /Москва/);
    assert.match(countries.body.text, /Париж/);
    const scientists = await post('compare', { a: 'newton', b: 'einstein' });
    assert.equal(scientists.status, 200);
    assert.ok(scientists.body.common.some(x => x.source === 'kind' && x.values.includes('scientist')));
    assert.ok(scientists.body.common.some(x => x.source === 'fact' && x.predicate === 'field' && x.values.includes('физика')));
    assert.deepEqual(scientists.body.different.find(x => x.source === 'fact' && x.predicate === 'country'), { source: 'fact', predicate: 'country', a: ['Англия'], b: ['Германия'] });
    assert.equal((await post('compare', { a: 'unknown', b: 'france' })).status, 404);
    assert.equal((await post('compare', { a: 'france', b: 'unknown' })).status, 404);
    assert.equal((await post('compare', { a: 'france' })).status, 422);
    const professions = await post('analogy', { entity: 'doctor' });
    assert.equal(professions.status, 200);
    assert.equal(professions.body[0].id, 'doctor');
    assert.ok(professions.body.some(x => x.id !== 'doctor'));
    const analogCountries = await post('analogy', { entity: 'russia', limit: 100 });
    assert.equal(analogCountries.status, 200);
    assert.equal(analogCountries.body[0].id, 'russia');
    assert.ok(analogCountries.body.some(x => x.id === 'france'));
    assert.equal((await post('analogy', { entity: 'unknown' })).status, 404);
    assert.equal((await post('analogy', { entity: 'doctor', limit: 0 })).status, 422);
    assert.equal((await post('analogy', { entity: 'doctor', limit: '2' })).status, 422);
    assert.equal((await post('analogy', { entity: 'doctor', limit: 1 })).body.length, 1);
    for (const [entity, words] of [
      ['heart', [/сердце/i, /кровеносная/i, /перекачивать/i]],
      ['russia', [/страна/i, /Москва/]],
      ['newton', [/учёный/i, /физика/i]],
    ]) {
      const result = await post('explain', { entity });
      assert.equal(result.status, 200);
      assert.equal(result.body.entity, entity);
      for (const word of words) assert.match(result.body.text, word);
      assert.ok(result.body.facts.length > 0);
      assert.ok(result.body.links.every(link => link.from_id === entity && ['part_of', 'is_a', 'located_in'].includes(link.rel)));
    }
    const heart = (await post('explain', { entity: 'heart' })).body;
    assert.ok(heart.facts.some(f => f.predicate === 'function' && f.object === 'перекачивать кровь'));
    assert.ok(heart.links.some(l => l.rel === 'part_of' && l.to_id === 'circulatory'));
    assert.equal((await post('explain', { entity: 'unknown' })).status, 404);
    assert.equal((await post('explain', { entity: '' })).status, 422);
    const first = await post('dialogue', { state: {}, text: 'расскажи про сердце' });
    assert.equal(first.status, 200);
    assert.equal(first.body.context, 'heart');
    assert.match(first.body.reply, /сердце/i);
    const where = await post('dialogue', { state: first.body.next, text: 'а где оно?' });
    assert.equal(where.status, 200);
    assert.equal(where.body.context, 'heart');
    assert.match(where.body.reply, /кровеносная/i);
    const france = await post('dialogue', { state: where.body.next, text: 'расскажи про Францию' });
    assert.equal(france.body.context, 'france');
    assert.match(france.body.reply, /Франция/i);
    const capital = await post('dialogue', { state: france.body.next, text: 'а столица?' });
    assert.equal(capital.body.context, 'france');
    assert.match(capital.body.reply, /Париж/);
    const compare = await post('dialogue', { state: capital.body.next, text: 'сравни с Россией' });
    assert.equal(compare.body.context, 'france');
    assert.match(compare.body.reply, /Москва/);
    assert.match(compare.body.reply, /Париж/);
    const similar = await post('dialogue', { state: capital.body.next, text: 'и что ещё?' });
    assert.equal(similar.body.context, 'france');
    const expectedSimilar = (await post('analogy', { entity: 'france', limit: 10000 })).body.filter(x => x.id !== 'france').slice(0, 5);
    assert.ok(expectedSimilar.length > 0);
    assert.equal(similar.body.reply, `Похожие: ${expectedSimilar.map(x => x.title).join(', ')}.`);
    const noContext = await post('dialogue', { state: {}, text: 'а где оно?' });
    assert.equal(noContext.body.context, null);
    assert.match(noContext.body.reply, /уточните/i);
    assert.equal((await post('dialogue', { state: 'heart', text: 'где?' })).status, 422);
    assert.equal((await post('dialogue', { state: {}, text: '' })).status, 422);
    await t.test('в базе есть требуемая цепочка human → mammal → vertebrate → animal', () => {
      for (const object of ['mammal', 'vertebrate', 'animal']) assert.ok(human.body.facts.some(f => f.predicate === 'is_a' && f.object === object), object);
    });
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
