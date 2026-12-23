// Сравнение прогонов: каждый случай отдельно, неполные и несопоставимые прогоны не повышают качество.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawn, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import net from 'node:net';
import { once } from 'node:events';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;
const hasSqlite = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('сравнение сохраняет регрессии и не принимает неподтверждённые отчёты за проверку', { skip: !hasPhp && 'нет php' }, () => {
  const code = `require 'Rita/brain/reasoning/RitaQuality.php';
    $run=fn($statuses,$artifact='a',$complete=true)=>['format'=>'rita-quality-run/1',
      'suite'=>['id'=>'test','hash'=>str_repeat('1',64),'evaluator_hash'=>str_repeat('2',64),'total'=>4],
      'environment'=>['runtime'=>'php','platform'=>'test','storage'=>'sqlite','budget'=>200],
      'artifact_hash'=>str_repeat($artifact,64),'complete'=>$complete,
      'cases'=>array_map(fn($k,$v)=>['id'=>$k,'status'=>$v],array_keys($statuses),array_values($statuses))];
    $a=['a'=>'pass','b'=>'fail','c'=>'fail','d'=>'pass'];
    $cmp=fn($x,$y)=>RitaQuality::compare(RitaQuality::normalize($x),RitaQuality::normalize($y));
    $better=$cmp($run($a),$run(['a'=>'pass','b'=>'pass','c'=>'fail','d'=>'pass'],'b'));
    $regression=$cmp($run($a),$run(['a'=>'fail','b'=>'pass','c'=>'pass','d'=>'pass'],'b'));
    $partial=$cmp($run($a),$run(['a'=>'pass','b'=>'pass','c'=>'error','d'=>'pass'],'b'));
    $same=$cmp($run($a),$run(['a'=>'pass','b'=>'pass','c'=>'fail','d'=>'pass']));
    $changed=$run($a,'b'); $changed['suite']['hash']=str_repeat('3',64); $different=$cmp($run($a),$changed);
    $env=$run($a,'b'); $env['environment']['budget']=201; $differentEnv=$cmp($run($a),$env);
    $short=$run(['a'=>'pass','b'=>'fail','c'=>'fail'],'b',false); $differentCases=$cmp($run($a),$short);
    $half=$cmp($run(['a'=>'pass','b'=>'fail','c'=>'fail'],'a',false),$short);
    $dup=$run($a); $dup['cases'][1]['id']='a'; try { RitaQuality::normalize($dup); $bad=false; } catch (InvalidArgumentException $e) { $bad=true; }
    $badCount=$run($a); array_pop($badCount['cases']); try { RitaQuality::normalize($badCount); $countRejected=false; } catch (InvalidArgumentException $e) { $countRejected=true; }
    $reordered=$run(array_reverse($a,true),'b'); $equal=$cmp($run($a),$reordered);
    $mixed=$cmp($run($a),$run(['a'=>'fail','b'=>'pass','c'=>'error','d'=>'pass'],'b'));
    echo json_encode(compact('better','regression','partial','same','different','differentEnv','differentCases','half','bad','countRejected','equal','mixed'));`;
  const run = spawnSync('php', ['-r', code], { encoding: 'utf8' });
  assert.equal(run.status, 0, run.stderr);
  const r = JSON.parse(run.stdout);
  assert.equal(r.better.verdict, 'improved');
  assert.deepEqual(r.better.improved, ['b']);
  assert.equal(r.better.verified, false);
  assert.equal(r.better.activation_allowed, false);
  assert.equal(r.regression.verdict, 'regressed');
  assert.deepEqual(r.regression.regressed, ['a']);
  assert.deepEqual(r.regression.improved, ['b', 'c'], 'рост суммы не скрывает потерю случая');
  assert.equal(r.partial.verdict, 'insufficient_evidence');
  assert.deepEqual(r.partial.incomplete, ['c']);
  assert.equal(r.same.verdict, 'inconsistent');
  assert.equal(r.different.verdict, 'not_comparable');
  assert.equal(r.different.baseline_passed, null);
  assert.equal(r.differentEnv.verdict, 'not_comparable');
  assert.equal(r.differentCases.verdict, 'not_comparable');
  assert.equal(r.half.verdict, 'insufficient_evidence');
  assert.equal(r.bad, true);
  assert.equal(r.countRejected, true);
  assert.equal(r.equal.verdict, 'equal', 'порядок строк не влияет на сравнение');
  assert.equal(r.mixed.verdict, 'regressed', 'известная регрессия не скрывается неполными случаями');
  assert.deepEqual(r.mixed.incomplete, ['c']);
});

test('сознание сравнивает поставленные отчёты в отдельном круге и не активирует их', { skip: !hasSqlite && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-quality-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php';
      $m=RitaMemory::open(':memory:'); $m->deploy(); $now=1000; $c=new RitaConsciousness($m,fn()=>$now);
      $c->start('quality','user:1');
      $run=fn($values,$artifact)=>['format'=>'rita-quality-run/1',
        'suite'=>['id'=>'test','hash'=>str_repeat('1',64),'evaluator_hash'=>str_repeat('2',64),'total'=>2],
        'environment'=>['runtime'=>'php','platform'=>'test','storage'=>'sqlite','budget'=>200],
        'artifact_hash'=>str_repeat($artifact,64),'complete'=>true,'cases'=>$values,'private_text'=>'не сохранять'];
      $a=$run([['id'=>'a','status'=>'pass'],['id'=>'b','status'=>'fail']],'a');
      $b=$run([['id'=>'a','status'=>'pass'],['id'=>'b','status'=>'pass']],'b');
      $first=$c->submitComparison('quality','user:1',$a,$b);
      $b['cases']=array_reverse($b['cases']); $again=$c->submitComparison('quality','user:1',$a,$b);
      try { $c->submitComparison('quality','user:2',$a,$b); $foreign=false; } catch (InvalidArgumentException $e) { $foreign=true; }
      $m->exec("INSERT INTO rita_conscious_candidate (session_id,kind,target,state,evidence,created_cycle,next_review) VALUES ('quality','knowledge_gap','obj:cat','candidate','broken',1,0)");
      $before=(int)$m->value('SELECT COUNT(*) FROM rita_relation');
      $beat=$c->tick('quality','user:1'); $status=$c->status('quality','user:1');
      $after=(int)$m->value('SELECT COUNT(*) FROM rita_relation');
      $stored=$m->row('SELECT baseline, candidate FROM rita_conscious_review WHERE session_id=?', ['quality']);
      echo json_encode(compact('first','again','foreign','beat','status','before','after','stored'),JSON_UNESCAPED_UNICODE);`;
    const run = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.equal(r.first.review_id, r.again.review_id, 'порядок случаев не создаёт повторную проверку');
    assert.equal(r.first.status.reviews[0].state, 'pending');
    assert.equal(r.foreign, true);
    assert.equal(r.beat.kind, 'compare_reports');
    assert.match(r.beat.branch, /consciousness\.next@1#48$/);
    assert.equal(r.beat.review, 'insufficient_evidence');
    assert.equal(r.status.reviews[0].state, 'done');
    assert.equal(r.status.reviews[0].result.verdict, 'improved');
    assert.equal(r.status.reviews[0].result.verified, false);
    assert.equal(r.status.reviews[0].result.activation_allowed, false);
    assert.equal(r.before, r.after, 'сравнение не меняет картину мира');
    assert.doesNotMatch(JSON.stringify(r.stored), /не сохранять/);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('повреждённый отчёт не блокирует следующие круги', { skip: !hasSqlite && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-quality-corrupt-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php'; $m=RitaMemory::open(':memory:'); $m->deploy();
      $now=1000; $c=new RitaConsciousness($m,function() use (&$now) {return $now;}); $c->start('s1','user:1');
      $r=['format'=>'rita-quality-run/1','suite'=>['id'=>'test','hash'=>str_repeat('1',64),'evaluator_hash'=>str_repeat('2',64),'total'=>1],
        'environment'=>['runtime'=>'php','platform'=>'test','storage'=>'sqlite','budget'=>200], 'artifact_hash'=>str_repeat('a',64),
        'complete'=>true,'cases'=>[['id'=>'case','status'=>'pass']]];
      $c->submitComparison('s1','user:1',$r,$r); $m->exec("UPDATE rita_conscious_review SET baseline='invalid' WHERE session_id='s1'");
      $failed=$c->tick('s1','user:1'); $status=$c->status('s1','user:1'); $now+=5; $next=$c->tick('s1','user:1');
      echo json_encode(compact('failed','status','next'));`;
    const run = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.equal(r.failed.outcome, 'comparison_failed');
    assert.equal(r.status.reviews[0].state, 'failed');
    assert.equal(r.status.reviews[0].result.reason, 'invalid_report');
    assert.equal(r.status.reviews[0].result.activation_allowed, false);
    assert.equal(r.next.kind, 'inspect_concept');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('отчёт настоящего мерила проходит через CLI и сохраняет ограничение неполного прогона', { skip: !hasSqlite && 'нет php с pdo_sqlite', timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-quality-bench-'));
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory'), RITA_MACHINE: 'quality-test' };
  try {
    const measure = () => {
      const r = spawnSync('php', ['Rita/tools/problem-bench.php', '--quality-run', '--set=held-out', '--only=h-bus'], { encoding: 'utf8', env });
      assert.equal(r.status, 0, r.stderr); return JSON.parse(r.stdout);
    };
    const a = measure(), b = measure();
    assert.deepEqual(a, b, 'одинаковые код, память и условия дают одинаковый отчёт');
    assert.equal(a.complete, false);
    assert.equal(a.cases.length, 1);
    assert.doesNotMatch(JSON.stringify(a), /Автобус|150 км/, 'тексты эталона не попадают в отчёт');
    const baseline = path.join(dir, 'before.json'), candidate = path.join(dir, 'after.json'), db = path.join(dir, 'brain.sqlite');
    writeFileSync(baseline, JSON.stringify(a)); writeFileSync(candidate, JSON.stringify(b));
    const cli = (...args) => {
      const r = spawnSync('php', ['Rita/tools/rita-conscious.php', ...args, `--db=${db}`], { encoding: 'utf8', env });
      assert.equal(r.status, 0, r.stderr); return JSON.parse(r.stdout);
    };
    cli('start', '--session=quality', '--owner=user:1');
    cli('compare', '--session=quality', '--owner=user:1', `--baseline=${baseline}`, `--candidate=${candidate}`);
    assert.equal(cli('work', '--once').cycles, 1);
    const status = cli('status', '--session=quality', '--owner=user:1');
    assert.equal(status.reviews[0].result.verdict, 'insufficient_evidence');
    assert.equal(status.reviews[0].result.verified, false);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('HTTP ставит сравнение владельца в круг, не допускает чужой сеанс', { skip: !hasSqlite && 'нет php с pdo_sqlite', timeout: 300000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-quality-http-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(dir, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1',
    MIR_DB_SQLITE_PATH: path.join(dir, 'mir.sqlite'), MIR_FILE_STORAGE_PATH: path.join(dir, 'files'), MIR_MAIL_TRANSPORT: 'off',
    RITA_DB_DSN: 'sqlite:' + path.join(dir, 'brain.sqlite'), RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const listener = net.createServer(); listener.listen(0, '127.0.0.1'); await once(listener, 'listening');
  const port = listener.address().port; await new Promise((r) => listener.close(r));
  const base = `http://127.0.0.1:${port}/api/v1`; let server;
  try {
    const migrate = spawnSync('php', ['scripts/db-migrate.php'], { encoding: 'utf8', env });
    assert.equal(migrate.status, 0, migrate.stderr);
    server = spawn('php', ['-d', 'display_errors=0', '-S', `127.0.0.1:${port}`, '-t', '.', 'server/dev-router.php'], { env, stdio: 'ignore' });
    for (let i = 0; i < 100 && !(await fetch(`http://127.0.0.1:${port}/health`).then((r) => r.ok).catch(() => false)); i++) await new Promise((r) => setTimeout(r, 100));
    const request = async (method, route, body, cookie) => {
      const r = await fetch(base + route, { method, headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'MIRApi', ...(cookie ? { Cookie: cookie } : {}) },
        ...(body === undefined ? {} : { body: JSON.stringify(body) }) });
      return { status: r.status, cookie: r.headers.get('set-cookie')?.split(';')[0], body: await r.json().catch(() => null) };
    };
    const register = async (name) => {
      const email = `${name}-${Date.now()}@mir.test`; const password = 'Quality-test-123!';
      const r = await request('POST', '/auth/register', { name, email, password });
      if (r.cookie) return r.cookie;
      const l = await request('POST', '/auth/login', { email, password }); assert.ok(l.cookie, JSON.stringify([r, l])); return l.cookie;
    };
    const alice = await register('Alice'); const bob = await register('Bob');
    assert.equal((await request('POST', '/rita/consciousness/start', { session: 'quality' }, alice)).status, 200);
    const report = (artifact, status) => ({ format: 'rita-quality-run/1',
      suite: { id: 'test', hash: '1'.repeat(64), evaluator_hash: '2'.repeat(64), total: 1 },
      environment: { runtime: 'php', platform: 'test', storage: 'sqlite', budget: 200 },
      artifact_hash: artifact.repeat(64), complete: true, cases: [{ id: 'case', status }] });
    const body = { session: 'quality', baseline: report('a', 'fail'), candidate: report('b', 'pass') };
    assert.equal((await request('POST', '/rita/consciousness/compare', body)).status, 401);
    assert.equal((await request('POST', '/rita/consciousness/compare', body, bob)).status, 422);
    const queued = await request('POST', '/rita/consciousness/compare', body, alice);
    assert.equal(queued.status, 200, JSON.stringify(queued.body));
    assert.equal(queued.body.status.reviews[0].state, 'pending');
    const repeated = await request('POST', '/rita/consciousness/compare', body, alice);
    assert.equal(repeated.body.review_id, queued.body.review_id);
    const worker = spawnSync('php', ['Rita/tools/rita-conscious.php', 'work', '--once'], { encoding: 'utf8', env });
    assert.equal(worker.status, 0, worker.stderr);
    const status = await request('GET', '/rita/consciousness?session=quality', undefined, alice);
    assert.equal(status.body.reviews[0].result.verdict, 'improved');
    assert.equal(status.body.reviews[0].result.verified, false);
    assert.equal(status.body.reviews[0].result.activation_allowed, false);
  } finally {
    if (server && server.exitCode === null) { server.kill('SIGTERM'); await once(server, 'exit'); }
    rmSync(dir, { recursive: true, force: true });
  }
});
