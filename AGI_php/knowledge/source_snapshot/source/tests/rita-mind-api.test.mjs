// API разума Риты: прямой вывод, объяснение, структурная аналогия, диалог, неоднозначность,
// творчество, единый реестр алгоритмов и цепочка. Проверяются значения, пределы и настоящий HTTP-путь
// с подставным провайдером ask.
import test from 'node:test';
import assert from 'node:assert/strict';
import { execFileSync, spawn } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const root = decodeURIComponent(new URL('../..', import.meta.url).pathname);

function php(requires, source) {
  const code = `require 'server/http/problem-details.php'; ${requires}\n${source}`;
  return JSON.parse(execFileSync('php', ['-r', code], { cwd: root, encoding: 'utf8' }));
}

const inferenceRequires = "require 'Rita/brain/knowledge/rules/RitaInference.php';";

test('прямой вывод: минимальная глубина, трасса и пределы', () => {
  const result = php(inferenceRequires, `
    $in = [
      'facts' => [
        ['id'=>'f1','subject'=>'a','predicate'=>'is_a','object'=>'b'],
        ['id'=>'f2','subject'=>'b','predicate'=>'is_a','object'=>'c'],
        ['id'=>'f3','subject'=>'c','predicate'=>'is_a','object'=>'d'],
      ],
      'rules' => [['id'=>'r1','if'=>[
        ['subject'=>'?x','predicate'=>'is_a','object'=>'?y'],
        ['subject'=>'?y','predicate'=>'is_a','object'=>'?z'],
      ],'then'=>['subject'=>'?x','predicate'=>'is_a','object'=>'?z']]],
      'limits' => ['maxDepth'=>8,'maxSteps'=>20,'maxMillis'=>2000],
    ];
    $r = (new RitaInference())->run($in);
    $triples = array_map(fn($f)=>[$f['subject'],$f['predicate'],$f['object'],$f['depth']], $r['facts']);
    print json_encode(['format'=>$r['format'],'stop'=>$r['stop'],'partial'=>$r['partial'],'facts'=>$triples,
      'steps'=>$r['steps'],'proof'=>array_values(array_filter($r['proof'], fn($p)=>$p['fact']==='f4')),'used'=>$r['used']]);`);
  assert.equal(result.format, 'rita-reason/1');
  assert.equal(result.stop, 'complete');
  assert.equal(result.partial, false);
  assert.deepEqual(result.facts, [
    ['a', 'is_a', 'b', 0], ['b', 'is_a', 'c', 0], ['c', 'is_a', 'd', 0],
    ['a', 'is_a', 'c', 1], ['b', 'is_a', 'd', 1], ['a', 'is_a', 'd', 2],
  ]);
  assert.equal(result.steps.length, 3);
  assert.deepEqual(result.steps[0], { id: 's1', rule: 'r1', premises: ['f1', 'f2'], conclusion: 'f4', depth: 1 });
  assert.deepEqual(result.proof, [{ fact: 'f4', step: 's1' }]);
  assert.equal(result.used.maxDepth, 2);

  const depth = php(inferenceRequires, `
    $in = ['facts'=>[['id'=>'f1','subject'=>'a','predicate'=>'is_a','object'=>'b'],['id'=>'f2','subject'=>'b','predicate'=>'is_a','object'=>'c'],['id'=>'f3','subject'=>'c','predicate'=>'is_a','object'=>'d']],
      'rules'=>[['id'=>'r1','if'=>[['?x','is_a','?y'],['?y','is_a','?z']],'then'=>['?x','is_a','?z']]],
      'limits'=>['maxDepth'=>1,'maxSteps'=>20,'maxMillis'=>2000]];
    $r = (new RitaInference())->run($in);
    print json_encode(['stop'=>$r['stop'],'partial'=>$r['partial'],'steps'=>count($r['steps']),'facts'=>count($r['facts']),'reason'=>$r['reason']]);`);
  assert.equal(depth.stop, 'depth_limit');
  assert.equal(depth.partial, true);
  assert.equal(depth.steps, 2);
  assert.equal(depth.facts, 5);
  assert.equal(depth.reason.limit, 1);

  const steps = php(inferenceRequires, `
    $in = ['facts'=>[['id'=>'f1','subject'=>'a','predicate'=>'is_a','object'=>'b'],['id'=>'f2','subject'=>'b','predicate'=>'is_a','object'=>'c'],['id'=>'f3','subject'=>'c','predicate'=>'is_a','object'=>'d']],
      'rules'=>[['id'=>'r1','if'=>[['?x','is_a','?y'],['?y','is_a','?z']],'then'=>['?x','is_a','?z']]],
      'limits'=>['maxDepth'=>8,'maxSteps'=>1,'maxMillis'=>2000]];
    $r = (new RitaInference())->run($in);
    print json_encode(['stop'=>$r['stop'],'partial'=>$r['partial'],'steps'=>count($r['steps']),'reason'=>$r['reason']]);`);
  assert.equal(steps.stop, 'step_limit');
  assert.equal(steps.partial, true);
  assert.equal(steps.steps, 1);
  assert.equal(steps.reason.limit, 1);

  const time = php(inferenceRequires, `
    $r = (new RitaInference())->run(['facts'=>[['subject'=>'a','predicate'=>'is_a','object'=>'b'],['subject'=>'b','predicate'=>'is_a','object'=>'c']],
      'rules'=>[['id'=>'r1','if'=>[['?x','is_a','?y'],['?y','is_a','?z']],'then'=>['?x','is_a','?z']]],
      'limits'=>['maxDepth'=>8,'maxSteps'=>20,'maxMillis'=>0]]);
    print json_encode(['stop'=>$r['stop'],'partial'=>$r['partial']]);`);
  assert.equal(time.stop, 'time_limit');
  assert.equal(time.partial, true);

  const bad = php(inferenceRequires, `
    try { (new RitaInference())->run(['rules'=>[['id'=>'r1','if'=>[],'then'=>['?x','is_a','?z']]]]); $error = null; }
    catch (InvalidArgumentException $e) { $error = $e->getMessage(); }
    print json_encode(['error'=>$error]);`);
  assert.match(bad.error, /посылок/);

  const flood = php(inferenceRequires, `
    $facts = [];
    for ($i = 1; $i <= 40; $i++) $facts[] = ['subject'=>'e'.$i,'predicate'=>'p','object'=>'v'.$i];
    try {
      (new RitaInference())->run(['facts'=>$facts, 'rules'=>[['id'=>'too-many','if'=>[['?a','p','?b'],['?c','p','?d'],['?e','p','?f'],['?g','p','?h']],'then'=>['?a','p','?h']]]]);
      $error = null;
    } catch (InvalidArgumentException $e) { $error = $e->getMessage(); }
    print json_encode(['error'=>$error]);`);
  assert.match(flood.error, /Слишком много совпадений/);
});

test('структурная аналогия: сопоставление подграфов и перенос-гипотеза', () => {
  const result = php("require 'Rita/brain/reasoning/RitaAssociation.php';", `
    $snapshot = ['version'=>'t1','tables'=>[
      'entity'=>[['id'=>'a'],['id'=>'b'],['id'=>'x'],['id'=>'y']],
      'link'=>[
        ['from_id'=>'a','to_id'=>'x','rel'=>'is_a'],
        ['from_id'=>'a','to_id'=>'x','rel'=>'has_part'],
        ['from_id'=>'b','to_id'=>'y','rel'=>'is_a'],
      ],
    ]];
    $r = (new RitaAssociation($snapshot))->run(['source'=>'a','target'=>'b']);
    print json_encode($r);`);
  assert.equal(result.format, 'rita-analogy/1');
  assert.deepEqual(result.mapping, [{ source: 'a', target: 'b' }, { source: 'x', target: 'y' }]);
  assert.deepEqual(result.matched, [{ source_edge: 'a:is_a:x', target_edge: 'b:is_a:y' }]);
  assert.deepEqual(result.transfers, [{ id: 't1',
    proposition: { subject: 'b', predicate: 'has_part', object: 'y' },
    based_on: ['a:has_part:x', 'mapping:a:b'], status: 'hypothesis' }]);
  assert.match(result.question, /гипотеза/i);

  const empty = php("require 'Rita/brain/reasoning/RitaAssociation.php';", `
    $r = (new RitaAssociation(['tables'=>['entity'=>[['id'=>'a'],['id'=>'b']],'link'=>[]]]))->run(['source'=>'a','target'=>'b']);
    print json_encode(['matched'=>$r['matched'],'transfers'=>$r['transfers'],'question'=>$r['question']]);`);
  assert.deepEqual(empty.matched, []);
  assert.deepEqual(empty.transfers, []);
  assert.match(empty.question, /Общих связей/);
});

test('неоднозначность: альтернативы и честная неизвестность', () => {
  const snapshot = `['tables'=>['entity'=>[
    ['id'=>'australia','title_ru'=>'Австралия','kind'=>'country'],
    ['id'=>'australia_continent','title_ru'=>'Австралия','kind'=>'continent'],
    ['id'=>'france','title_ru'=>'Франция','kind'=>'country'],
  ]]]`;
  const result = php("require 'Rita/brain/language/understanding/RitaAmbiguity.php';", `
    $s = ${snapshot};
    $a = new RitaAmbiguity($s);
    print json_encode([$a->run(['text'=>'Австралия']), $a->run(['text'=>'Франция']), $a->run(['text'=>'Неизвестноград']),
      $a->run(['text'=>'расскажи про Австралию'])]);`);
  assert.equal(result[0].status, 'ambiguous');
  assert.equal(result[0].selected, null);
  assert.deepEqual(result[0].meanings.map((m) => m.entity), ['australia', 'australia_continent']);
  assert.match(result[0].question, /страна.*континент/);
  assert.equal(result[1].status, 'resolved');
  assert.equal(result[1].selected, 'm1');
  assert.equal(result[1].selected, result[1].meanings[0].id);
  assert.equal(result[2].status, 'unknown');
  assert.deepEqual(result[2].meanings, []);
  assert.match(result[2].question, /Не знаю/);
  assert.equal(result[3].status, 'ambiguous');
});

test('творчество: варианты, ограничения и новизна относительно связей', () => {
  const base = php("require 'Rita/brain/reasoning/RitaCreation.php';", `
    $snapshot = ['version'=>'c1','tables'=>[
      'entity'=>[['id'=>'a'],['id'=>'b'],['id'=>'c'],['id'=>'d']],
      'link'=>[['from_id'=>'a','to_id'=>'b','rel'=>'r']],
    ]];
    $r = (new RitaCreation($snapshot))->run(['elements'=>['d','c','b','a'],
      'constraints'=>[['id'=>'need-a','requires'=>['a']]],'limits'=>['maxVariants'=>20,'maxElements'=>2]]);
    print json_encode($r);`);
  assert.equal(base.format, 'rita-create/1');
  assert.equal(base.stop, 'complete');
  assert.equal(base.partial, false);
  const by = (elements) => base.variants.find((v) => v.elements.join(',') === elements);
  assert.equal(by('a,b').status, 'candidate');
  assert.equal(by('a,b').novelty.score, 0);
  assert.equal(by('a,b').novelty.method, 'link-pair-novelty/1');
  assert.equal(by('b,c').status, 'rejected');
  assert.equal(by('a').status, 'candidate');
  assert.equal(by('a').novelty.score, 1);
  assert.ok(base.variants.every((v) => v.constraints[0].id === 'need-a'));

  const limited = php("require 'Rita/brain/reasoning/RitaCreation.php';", `
    $snapshot = ['tables'=>['entity'=>[['id'=>'a'],['id'=>'b'],['id'=>'c']]]];
    $r = (new RitaCreation($snapshot))->run(['elements'=>['a','b','c'],'limits'=>['maxVariants'=>2]]);
    print json_encode(['partial'=>$r['partial'],'stop'=>$r['stop'],'count'=>count($r['variants']),'used'=>$r['used']]);`);
  assert.equal(limited.partial, true);
  assert.equal(limited.stop, 'step_limit');
  assert.equal(limited.count, 2);
});

test('диалог: контекст, уточнение, честное «не знаю» и подставной ask', () => {
  const snapshot = `['tables'=>[
    'entity'=>[
      ['id'=>'heart','title_ru'=>'Сердце','kind'=>'organ'],
      ['id'=>'circulatory','title_ru'=>'Кровеносная система','kind'=>'system'],
      ['id'=>'australia','title_ru'=>'Австралия','kind'=>'country'],
      ['id'=>'australia_continent','title_ru'=>'Австралия','kind'=>'continent'],
    ],
    'fact'=>[['id'=>'heart_function','subject'=>'heart','predicate'=>'function','object'=>'перекачивать кровь']],
    'link'=>[['from_id'=>'heart','to_id'=>'circulatory','rel'=>'part_of']],
  ]]`;
  const result = php("require 'Rita/brain/reasoning/RitaDialogue.php';", `
    RitaAsk::useProvider(null);
    $s = ${snapshot};
    $d = new RitaDialogue($s);
    $first = $d->run(['state'=>[], 'text'=>'расскажи про сердце']);
    $second = $d->run(['state'=>$first['state'], 'text'=>'а где оно?']);
    $amb = $d->run(['state'=>[], 'text'=>'расскажи про Австралию']);
    $answer = $d->run(['state'=>$amb['state'], 'text'=>'континент']);
    $unknown = $d->run(['state'=>[], 'text'=>'что такое квантовая запутанность?']);
    RitaAsk::useProvider(fn($q,$c)=>['text'=>'Модель: '.$q, 'model'=>'stub/1'], 'stub/1');
    $model = $d->run(['state'=>[], 'text'=>'что такое квантовая запутанность?']);
    RitaAsk::useProvider(function () { throw new RuntimeException('провайдер недоступен'); }, 'broken/1');
    $failed = $d->run(['state'=>[], 'text'=>'что такое квантовая запутанность?']);
    RitaAsk::useProvider(null);
    print json_encode([$first,$second,$amb,$answer,$unknown,$model,$failed]);`);
  const [first, second, amb, answer, unknown, model, failed] = result;
  assert.equal(first.source, 'symbolic');
  assert.deepEqual(first.state.context, ['heart']);
  assert.ok(first.evidence.includes('heart_function'));
  assert.match(first.reply, /Сердце/);
  assert.equal(second.state.context[0], 'heart');
  assert.match(second.reply, /Кровеносная/);
  assert.equal(amb.state.pending.length, 1);
  assert.equal(amb.questions[0].status, 'open');
  assert.match(amb.reply, /страна.*континент/);
  assert.equal(answer.state.pending.length, 0);
  assert.equal(answer.questions[0].status, 'answered');
  assert.ok(answer.state.context.includes('australia_continent'));
  assert.match(answer.reply, /Австралия/);
  assert.equal(unknown.source, 'unknown');
  assert.match(unknown.reply, /Не знаю/);
  assert.equal(model.source, 'model');
  assert.equal(model.model, 'stub/1');
  assert.match(model.reply, /Модель:/);
  assert.equal(failed.source, 'unknown');
  assert.match(failed.reply, /недоступен/);
});

test('реестр алгоритмов разума: узлы, рёбра и отсутствие циклов', () => {
  const result = php("require 'Rita/brain/knowledge/registry/RitaAlgorithms.php';", `
    $r = RitaAlgorithms::registry();
    print json_encode(['format'=>$r['format'],'ids'=>array_map(fn($n)=>$n['id'],$r['nodes']),'edges'=>$r['edges'],
      'cycles'=>$r['cycles'],'missing'=>$r['missingDependencies'],'types'=>$r['linkTypes']]);`);
  assert.equal(result.format, 'rita-algorithms/1');
  for (const id of ['rita.mind.api', 'rita.reason.infer', 'rita.explain.concept', 'rita.association.analogy',
    'rita.ambiguity.resolve', 'rita.creation.generate', 'rita.dialogue.turn', 'rita.chain.run']) assert.ok(result.ids.includes(id), id);
  assert.deepEqual(result.cycles, []);
  assert.deepEqual(result.missing, []);
  assert.deepEqual([...new Set(result.edges.map((e) => e.type))].sort(), ['calls', 'composes', 'uses']);
  assert.ok(result.edges.some((e) => e.from === 'algorithm:rita.mind.api@1' && e.to === 'algorithm:rita.reason.infer@1' && e.type === 'calls'));
  assert.ok(result.edges.some((e) => e.from === 'algorithm:rita.dialogue.turn@1' && e.to === 'algorithm:rita.ambiguity.resolve@1' && e.type === 'uses'));
});

test('HTTP: права, пределы, честные коды и подставной ask', { timeout: 180000 }, async () => {
  const temp = mkdtempSync(path.join(tmpdir(), 'mir-rita-mind-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(temp, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1', MIR_DB_SQLITE_PATH: path.join(temp, 'mir.sqlite') };
  let server;
  const jar = {};
  try {
    execFileSync('php', ['scripts/db-migrate.php'], { cwd: root, env, stdio: 'ignore' });
    const adminEmail = `admin-mind-${Date.now()}@mir.test`, adminPassword = 'Admin-mind-123!';
    execFileSync('php', ['scripts/create-admin.php', `--email=${adminEmail}`, '--name=Администратор', '--roles=SUPER_ADMIN', `--password=${adminPassword}`], { cwd: root, env, stdio: 'ignore' });
    const listener = net.createServer();
    listener.listen(0, '127.0.0.1');
    await once(listener, 'listening');
    const port = listener.address().port;
    await new Promise((resolve) => listener.close(resolve));
    const base = `http://127.0.0.1:${port}`;
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'Rita/tests/mind-server.php'], { cwd: root, env, stdio: ['ignore', 'ignore', 'pipe'] });
    for (let n = 0; n < 200; n++) {
      if (await fetch(base + '/health').then((response) => response.ok).catch(() => false)) break;
      await new Promise((resolve) => setTimeout(resolve, 50));
    }
    const request = async (method, route, as, body) => {
      const response = await fetch(base + '/api/v1/rita' + route, {
        method,
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(as && jar[as] ? { Cookie: jar[as] } : {}) },
        body: body === undefined ? undefined : JSON.stringify(body),
      });
      const cookie = response.headers.get('set-cookie');
      if (as && cookie && cookie.startsWith('mir_session=')) jar[as] = cookie.split(';')[0];
      return { status: response.status, body: await response.json().catch(() => null) };
    };
    const post = (route, body) => request('POST', route, null, body);
    const loginResponse = await fetch(base + '/api/v1/auth/login', { method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi' },
      body: JSON.stringify({ email: adminEmail, password: adminPassword }) });
    assert.equal(loginResponse.status, 200);
    const loginCookie = loginResponse.headers.get('set-cookie');
    assert.ok(loginCookie && loginCookie.startsWith('mir_session='));
    jar.admin = loginCookie.split(';')[0];

    const facts = [
      { id: 'f1', subject: 'a', predicate: 'is_a', object: 'b' },
      { id: 'f2', subject: 'b', predicate: 'is_a', object: 'c' },
      { id: 'f3', subject: 'c', predicate: 'is_a', object: 'd' },
    ];
    const rules = [{ id: 'r1', if: [{ subject: '?x', predicate: 'is_a', object: '?y' }, { subject: '?y', predicate: 'is_a', object: '?z' }], then: { subject: '?x', predicate: 'is_a', object: '?z' } }];
    const reason = await post('/reason', { facts, rules, limits: { maxDepth: 8, maxSteps: 20, maxMillis: 2000 } });
    assert.equal(reason.status, 200);
    assert.equal(reason.body.format, 'rita-reason/1');
    assert.equal(reason.body.stop, 'complete');
    assert.equal(reason.body.partial, false);
    assert.deepEqual(reason.body.facts.filter((f) => f.depth > 0).map((f) => [f.subject, f.object, f.depth]),
      [['a', 'c', 1], ['b', 'd', 1], ['a', 'd', 2]]);
    assert.equal(reason.body.steps.length, 3);
    const limited = await post('/reason', { facts, rules, limits: { maxDepth: 1, maxSteps: 20, maxMillis: 2000 } });
    assert.equal(limited.status, 200);
    assert.equal(limited.body.stop, 'depth_limit');
    assert.equal(limited.body.partial, true);
    assert.equal(limited.body.steps.length, 2);
    const seeded = await post('/reason', { entity: 'volga', relation: 'located_in' });
    assert.equal(seeded.status, 200);
    assert.ok(seeded.body.facts.some((f) => f.subject === 'volga' && f.predicate === 'located_in' && f.object === 'russia'));
    assert.equal((await post('/reason', { facts, rules, nope: 1 })).status, 422);
    assert.equal((await post('/reason', { entity: '__nope__' })).status, 404);

    const explain = await post('/explain', { entity: 'heart' });
    assert.equal(explain.status, 200);
    assert.equal(explain.body.format, 'rita-explain/1');
    assert.equal(explain.body.title, 'Сердце');
    assert.ok(explain.body.evidence.length > 0);
    assert.ok(explain.body.evidence.includes('heart_function'));
    assert.equal(explain.body.reasoning.stop, 'complete');
    assert.match(explain.body.text, /Кровеносная/);
    assert.equal((await post('/explain', { entity: '__nope__' })).status, 404);
    assert.equal((await post('/explain', {})).status, 422);

    const analogy = await post('/analogy', { source: 'russia', target: 'france' });
    assert.equal(analogy.status, 200);
    assert.equal(analogy.body.format, 'rita-analogy/1');
    assert.ok(analogy.body.mapping.some((p) => p.source === 'russia' && p.target === 'france'));
    assert.ok(analogy.body.matched.length >= 1);
    assert.ok(Array.isArray(analogy.body.transfers));
    assert.equal((await post('/analogy', { source: '__nope__', target: 'france' })).status, 404);

    const ambiguous = await post('/ambiguous', { text: 'Австралия' });
    assert.equal(ambiguous.status, 200);
    assert.equal(ambiguous.body.status, 'ambiguous');
    assert.equal(ambiguous.body.selected, null);
    assert.deepEqual(ambiguous.body.meanings.map((m) => m.entity), ['australia', 'australia_continent']);
    assert.match(ambiguous.body.question, /страна.*континент/);
    assert.equal((await post('/ambiguous', { text: 'Франция' })).body.status, 'resolved');
    assert.equal((await post('/ambiguous', { text: 'Неизвестноград' })).body.status, 'unknown');
    assert.equal((await post('/ambiguous', {})).status, 422);

    const created = await post('/create', { elements: ['australia', 'russia', 'france'],
      constraints: [{ id: 'need-russia', requires: ['russia'] }], limits: { maxVariants: 10, maxElements: 2 } });
    assert.equal(created.status, 200);
    assert.equal(created.body.format, 'rita-create/1');
    assert.equal(created.body.stop, 'complete');
    const candidates = created.body.variants.filter((v) => v.status === 'candidate').map((v) => v.elements.join(','));
    assert.ok(candidates.includes('australia,russia'));
    assert.ok(candidates.includes('france,russia'));
    assert.ok(!candidates.includes('australia,france'));
    assert.equal((await post('/create', { elements: ['__nope__'] })).status, 422);

    const first = await post('/dialogue', { state: {}, text: 'расскажи про сердце' });
    assert.equal(first.status, 200);
    assert.equal(first.body.source, 'symbolic');
    assert.deepEqual(first.body.state.context, ['heart']);
    assert.ok(first.body.evidence.includes('heart_function'));
    assert.match(first.body.reply, /Сердце/);
    const where = await post('/dialogue', { state: first.body.state, text: 'а где оно?' });
    assert.equal(where.status, 200);
    assert.match(where.body.reply, /Кровеносная/);
    const ambiguousTurn = await post('/dialogue', { state: {}, text: 'расскажи про Австралию' });
    assert.equal(ambiguousTurn.status, 200);
    assert.equal(ambiguousTurn.body.state.pending.length, 1);
    assert.equal(ambiguousTurn.body.questions[0].status, 'open');
    assert.match(ambiguousTurn.body.reply, /страна.*континент/);
    const resolvedTurn = await post('/dialogue', { state: ambiguousTurn.body.state, text: 'континент' });
    assert.equal(resolvedTurn.status, 200);
    assert.equal(resolvedTurn.body.state.pending.length, 0);
    assert.equal(resolvedTurn.body.questions[0].status, 'answered');
    assert.ok(resolvedTurn.body.state.context.includes('australia_continent'));
    assert.equal((await post('/dialogue', { state: {}, text: 'что такое квантовая запутанность?', useModel: true })).status, 403);
    const modelTurn = await request('POST', '/dialogue', 'admin', { state: {}, text: 'что такое квантовая запутанность?', useModel: true });
    assert.equal(modelTurn.status, 200);
    assert.equal(modelTurn.body.source, 'model');
    assert.equal(modelTurn.body.model, 'stub-ask/1');
    assert.match(modelTurn.body.reply, /Подставная модель/);
    assert.equal((await post('/dialogue', { state: {}, text: 'x'.repeat(2001) })).status, 422);

    assert.equal((await request('GET', '/algorithms')).status, 403);
    const registry = await request('GET', '/algorithms', 'admin');
    assert.equal(registry.status, 200);
    assert.equal(registry.body.format, 'rita-algorithms/1');
    assert.ok(registry.body.items.some((n) => n.id === 'rita.engineer.beam'));
    assert.ok(registry.body.nodes.some((n) => n.id === 'rita.reason.infer'));
    assert.ok(registry.body.nodes.some((n) => n.id === 'rita.chain.run'));
    assert.deepEqual(registry.body.cycles, []);
    assert.ok(registry.body.edges.some((e) => e.type === 'calls'));
    assert.ok(registry.body.edges.some((e) => e.type === 'uses'));

    const chainSteps = [
      { id: 's1', algorithm: 'rita.engineer.beam', args: { input: { spanMm: 1000, widthMm: 100, heightMm: 20, loadN: 1000, material: { E: 200000, yield: 250 } } } },
      { id: 's2', algorithm: 'rita.expression.evaluate', args: { src: 's*2', vars: { s: { $step: 's1', path: ['stressMPa'] } } } },
    ];
    const chain = await post('/chain', { steps: chainSteps });
    assert.equal(chain.status, 200);
    assert.equal(chain.body.results.s1.stressMPa, 37.5);
    assert.equal(chain.body.results.s2, 75);
    assert.equal((await post('/chain', { steps: [
      { id: 'a', algorithm: 'rita.expression.evaluate', args: { src: '1' }, dependsOn: ['b'] },
      { id: 'b', algorithm: 'rita.expression.evaluate', args: { src: '2' }, dependsOn: ['a'] },
    ] })).status, 422);
    assert.equal((await post('/chain', { steps: chainSteps, cancel: 'yes' })).status, 422);

    const legacyExplain = await post('/reason/explain', { entity: 'heart' });
    assert.equal(legacyExplain.status, 200);
    assert.equal(legacyExplain.body.entity, 'heart');
  } finally {
    server?.kill();
    rmSync(temp, { recursive: true, force: true });
  }
});
