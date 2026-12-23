// Реальный PHP и SQLite: круг сознания, состояние, изоляция, пауза и отдельный фоновый процесс.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawn, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { once } from 'node:events';
import path from 'node:path';
import net from 'node:net';
import { createHash } from 'node:crypto';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

test('круги сохраняют кандидатов и след, пауза и ошибки не теряют контрольную точку', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-conscious-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php';
      require 'Rita/brain/core/RitaCell.php';
      $m=RitaMemory::open(':memory:'); $m->deploy(); $now=1000;
      $c=new RitaConsciousness($m, function() use (&$now) { return $now; });
      $start=$c->start('first','user:1');
      $m->exec("INSERT INTO rita_episode (session,turn,input,act,query,move,scope,reply,rev) VALUES (?,?,?,?,?,?,?,?,?)", ['first',1,'личный вопрос','question','unknown_words','ask','in','не знаю','r1']);
      $first=$c->tick('first','user:1'); $tooEarly=$c->tick('first','user:1');
      $c->command('first','user:1','pause'); $now+=10; $paused=$c->tick('first','user:1');
      $c->command('first','user:1','resume'); $second=$c->tick('first','user:1');
      $before=$c->status('first','user:1');
      $m->exec("DELETE FROM rita_branch WHERE tbl='consciousness.next'"); $now+=10;
      try { $c->tick('first','user:1'); $failed=false; } catch (Throwable $e) { $failed=true; }
      $after=$c->status('first','user:1');
      try { $c->status('first','user:2'); $private=false; } catch (InvalidArgumentException $e) { $private=true; }
      try { (new RitaCell($m))->resolve('rita_conscious_session:first'); $cell=false; } catch (InvalidArgumentException $e) { $cell=true; }
      try { (new RitaMachineDb($m))->row('rita_conscious_session','first'); $machine=false; } catch (Throwable $e) { $machine=true; }
      $c->heartbeat('test-worker'); $status=$c->status('first','user:1');
      try { $c->dismiss('first','user:2','episode','1'); $dismissPrivate=false; } catch (InvalidArgumentException $e) { $dismissPrivate=true; }
      $dismissed=$c->dismiss('first','user:1','episode','1'); $again=$c->dismiss('first','user:1','episode','1');
      $history=$m->value("SELECT state FROM rita_conscious_candidate WHERE session_id='first' AND kind='episode' AND target='1'");
      echo json_encode(compact('start','first','tooEarly','paused','second','before','after','failed','private','cell','machine','status','dismissPrivate','dismissed','again','history'), JSON_UNESCAPED_UNICODE);`;
    const run = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.equal(r.start.state, 'running');
    assert.equal(r.start.worker_online, false);
    assert.equal(r.first.kind, 'review_episode');
    assert.equal(r.first.outcome, 'candidate');
    assert.equal(r.first.review, 'insufficient_evidence');
    assert.match(r.first.branch, /^rita_branch:consciousness\.next@1#/);
    assert.equal(r.tooEarly, null);
    assert.equal(r.paused, null);
    assert.equal(r.second.kind, 'inspect_concept');
    assert.equal(r.before.cycles, 2);
    assert.equal(r.failed, true);
    assert.equal(r.after.cycles, 2, 'ошибка откатывает номер круга');
    assert.deepEqual([r.private, r.cell, r.machine], [true, true, true]);
    assert.equal(r.status.worker_online, true);
    assert.ok(r.status.candidates.some((x) => x.kind === 'episode' && x.target === '1'));
    assert.doesNotMatch(JSON.stringify(r.status), /личный вопрос/, 'текст разговора не копируется в статус');
    assert.equal(r.dismissPrivate, true);
    assert.equal(r.dismissed.candidate_count, r.status.candidate_count - 1);
    assert.equal(r.again.candidate_count, r.dismissed.candidate_count);
    assert.equal(r.history, 'dismissed', 'решение сохраняется в локальной памяти');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('рефлексия круга не читает и не изменяет карты чужих сеансов', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-conscious-person-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php';
      $m=RitaMemory::open(':memory:'); $m->deploy(); $now=1000;
      $c=new RitaConsciousness($m, function() use (&$now) { return $now; });
      $c->start('alice','user:alice'); $c->start('bob','user:bob');
      $m->exec("UPDATE rita_conscious_session SET concept_cursor = ? WHERE id = ?", [str_repeat('z', 50), 'alice']);
      $m->exec("INSERT INTO rita_board (session,turn,n,kind,text,body,at) VALUES (?,?,?,?,?,?,?)", ['alice',1,1,'block:answer','реплика Алисы','{}','2026-11-01 10:00:00']);
      $m->exec("INSERT INTO rita_board (session,turn,n,kind,text,body,at) VALUES (?,?,?,?,?,?,?)", ['bob',1,1,'block:answer','реплика Боба','{}','2026-11-01 11:00:00']);
      $m->exec("INSERT INTO rita_conscious_goal (session_id,goal_no,goal_text,state,plan,step_no,results,evals,created_at,updated_at) VALUES (?,?,?,?,?,0,?,0,?,?)", ['bob',1,'задача Боба','active','[]','[]',$now,$now]);
      $pm=new RitaPersonMap($m); $ready=$pm->ready('alice');
      $m->exec("INSERT INTO rita_board (session,turn,n,kind,text,body,at) VALUES (?,?,?,?,?,?,?)", ['alice',2,1,'block:solve','задача','{\"ok\":false}','2026-11-01 10:00:00']);
      $m->exec("INSERT INTO rita_conscious_goal (session_id,goal_no,goal_text,state,plan,step_no,results,evals,created_at,updated_at) VALUES (?,?,?,?,?,0,?,0,?,?)", ['alice',1,'задача Алисы','active','[]','[]',$now,$now]);
      $ownBusy=$pm->ready('alice');
      $m->exec("UPDATE rita_conscious_goal SET state='done' WHERE session_id='alice'");
      $m->exec("UPDATE rita_conscious_goal SET state='done' WHERE session_id='bob'");
      $r=$c->tick('alice','user:alice');
      $maps=$m->rows('SELECT DISTINCT session FROM rita_person_map ORDER BY session');
      echo json_encode(compact('ready','ownBusy','r','maps'), JSON_UNESCAPED_UNICODE);`;
    const run = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.deepEqual(r.ready, [true, 'calm'], 'чужая задача не блокирует рефлексию своего сеанса');
    assert.deepEqual(r.ownBusy, [false, 'busy'], 'своя незавершённая задача важнее рефлексии');
    assert.equal(r.r.kind, 'idle');
    assert.deepEqual(r.maps.map((m) => m.session), ['alice']);
    assert.deepEqual(r.r.evidence, ['person_map:alice']);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('карта замечает новую реплику даже в ту же секунду', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-person-cursor-'));
  try {
    const code = `require 'Rita/brain/reasoning/RitaPersonMap.php'; $m=RitaMemory::open(':memory:'); $m->deploy();
      $add=fn($turn,$n=1) => $m->exec("INSERT INTO rita_board (session,turn,n,kind,text,body,at) VALUES (?,?,?,?,?,?,?)", ['same', $turn, $n, 'block:answer', 'текст', '{}', '2026-11-01 10:00:00']);
      $add(1); $pm=new RitaPersonMap($m); $pm->reflect('same');
      $m->exec("UPDATE rita_person_map SET at='2026-11-01 10:00:00' WHERE session='same'");
      $add(2); $pending=$pm->pendingFor('same'); $all=$pm->pending(); $map=$pm->reflect('same'); $after=$pm->pendingFor('same'); $stored=$pm->get('same');
      $add(2,2); $sameTurn=$pm->pendingFor('same'); $pm->reflect('same');
      $m->exec("DELETE FROM rita_person_map WHERE session='same' AND k='__board_cursor'"); $legacy=$pm->pendingFor('same');
      echo json_encode(compact('pending','all','map','after','stored','sameTurn','legacy'), JSON_UNESCAPED_UNICODE);`;
    const run = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.equal(r.pending, true);
    assert.deepEqual(r.all, ['same']);
    assert.equal(r.map.style.messages, 2);
    assert.equal(r.after, false);
    assert.equal(r.sameTurn, true, 'новая запись того же хода замечена');
    assert.equal(r.legacy, true, 'старая карта без курсора пересчитывается');
    assert.equal(r.stored.__board_cursor, undefined, 'служебный курсор не меняет контракт карты');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('сбой записи карты не оставляет половину рефлексии и не ломает внешнюю транзакцию', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-person-atomic-'));
  try {
    const code = `require 'Rita/brain/reasoning/RitaPersonMap.php'; $m=RitaMemory::open(':memory:'); $m->deploy();
      $m->exec("INSERT INTO rita_board (session,turn,n,kind,text,body,at) VALUES (?,?,?,?,?,?,?)", ['s1',1,1,'block:answer','первая','{}','2026-11-01 10:00:00']);
      $pm=new RitaPersonMap($m); $pm->reflect('s1');
      $before=$m->rows('SELECT k,v,at FROM rita_person_map WHERE session = ? ORDER BY k',['s1']);
      $m->exec("INSERT INTO rita_board (session,turn,n,kind,text,body,at) VALUES (?,?,?,?,?,?,?)", ['s1',2,1,'block:answer','вторая','{}','2026-11-01 10:00:00']);
      $m->pdo->exec("CREATE TRIGGER fail_person_map BEFORE INSERT ON rita_person_map WHEN NEW.k = 'style' BEGIN SELECT RAISE(ABORT, 'injected failure'); END");
      try { $pm->reflect('s1'); $failed=false; } catch (Throwable $e) { $failed=true; }
      $after=$m->rows('SELECT k,v,at FROM rita_person_map WHERE session = ? ORDER BY k',['s1']);
      $m->pdo->beginTransaction();
      try { $pm->reflect('s1'); $nestedFailed=false; } catch (Throwable $e) { $nestedFailed=true; }
      $outerAlive=$m->pdo->inTransaction(); $m->pdo->rollBack();
      echo json_encode(compact('failed','nestedFailed','outerAlive','before','after'),JSON_UNESCAPED_UNICODE);`;
    const run = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.equal(r.failed, true);
    assert.equal(r.nestedFailed, true);
    assert.equal(r.outerAlive, true);
    assert.deepEqual(r.after, r.before);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('пробел перепроверяется, но новая связь не объявляется доказанным улучшением', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-conscious-gap-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php';
      $m=RitaMemory::open(':memory:'); $m->deploy(); $now=1000;
      $m->exec("INSERT INTO rita_concept (id,class,head,status,source,rev) VALUES ('000-conscious-test','object','образец','kb','test','kb')");
      $c=new RitaConsciousness($m, function() use (&$now) { return $now; }); $c->start('s1','user:1');
      $first=$c->tick('s1','user:1');
      $m->exec("INSERT INTO rita_relation (subj,rel,obj,status,source,rev) VALUES ('000-conscious-test','has_prop','obj:table','confirmed','test','test')");
      $now+=300; $next=$c->tick('s1','user:1'); $status=$c->status('s1','user:1');
      echo json_encode(compact('first','next','status'), JSON_UNESCAPED_UNICODE);`;
    const run = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.equal(r.first.outcome, 'candidate');
    assert.equal(r.next.kind, 'review_gap');
    assert.equal(r.next.outcome, 'evidence_changed');
    assert.equal(r.next.review, 'insufficient_evidence');
    assert.equal(r.status.candidates[0].state, 'changed');
    assert.equal(r.status.candidates[0].evidence.current_confirmed_relations, 1);
    assert.deepEqual(r.status.candidates[0].evidence.relation_addresses, ['rita_relation:000-conscious-test|has_prop|obj:table']);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('ошибка одного сеанса не останавливает круги остальных', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-conscious-failure-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php'; $m=RitaMemory::open(':memory:'); $m->deploy();
      $c=new RitaConsciousness($m, fn()=>1000); $c->start('a-bad','user:1'); $c->start('b-good','user:2');
      $m->exec("INSERT INTO rita_conscious_candidate (session_id,kind,target,state,evidence,created_cycle,next_review) VALUES ('a-bad','knowledge_gap','obj:cat','candidate','broken',1,0)");
      $count=$c->runReady(); $bad=$c->status('a-bad','user:1'); $good=$c->status('b-good','user:2');
      echo json_encode(compact('count','bad','good'), JSON_UNESCAPED_UNICODE);`;
    const run = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.equal(r.count, 1);
    assert.equal(r.bad.cycles, 0);
    assert.equal(r.bad.last_result.outcome, 'failed');
    assert.equal(r.good.cycles, 1);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('при заполненной очереди пробел не теряется и повторяется после освобождения места', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-conscious-limit-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php'; $m=RitaMemory::open(':memory:'); $m->deploy();
      $m->exec("INSERT INTO rita_concept (id,class,head,status,source,rev) VALUES ('000-capacity','object','образец','kb','test','kb')");
      $c=new RitaConsciousness($m, fn()=>1000); $c->start('full','user:1');
      $m->pdo->beginTransaction();
      for ($i=1; $i<=1000; $i++) $m->exec("INSERT INTO rita_conscious_candidate (session_id,kind,target,state,evidence,created_cycle,next_review) VALUES (?,?,?,?,?,?,?)", ['full','episode',(string)$i,'candidate','{}',1,999999]);
      $m->pdo->commit();
      $full=$c->tick('full','user:1'); $before=$c->status('full','user:1');
      $c->dismiss('full','user:1','episode','1'); $after=$c->tick('full','user:1'); $status=$c->status('full','user:1');
      echo json_encode(compact('full','before','after','status'), JSON_UNESCAPED_UNICODE);`;
    const run = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.equal(r.full.outcome, 'capacity');
    assert.equal(r.before.next_tick, 1300);
    assert.equal(r.after.outcome, 'candidate');
    assert.ok(r.status.candidates.some((c) => c.target === '000-capacity'));
    assert.equal(r.status.candidate_count, 1000);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('отдельный процесс продолжает круги без входов и соблюдает паузу', { skip, timeout: 300000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-conscious-worker-'));
  const db = path.join(dir, 'brain.sqlite');
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const cli = (cmd, extra = []) => {
    const r = spawnSync('php', ['Rita/tools/rita-conscious.php', cmd, `--db=${db}`, '--session=work', '--owner=user:1', ...extra], { encoding: 'utf8', env });
    assert.equal(r.status, 0, r.stderr);
    return JSON.parse(r.stdout);
  };
  let worker;
  try {
    cli('start');
    worker = spawn('php', ['Rita/tools/rita-conscious.php', 'work', `--db=${db}`, '--interval=1'], { env, stdio: 'ignore' });
    let s;
    for (let i = 0; i < 100; i++) {
      await new Promise((r) => setTimeout(r, 100));
      s = cli('status');
      if (s.cycles >= 2) break;
    }
    assert.ok(s.cycles >= 2, `без обращения должно быть не меньше двух кругов: ${s.cycles}`);
    assert.equal(s.worker_online, true);
    worker.kill('SIGTERM'); await once(worker, 'exit');
    const previous = cli('status');
    assert.equal(previous.worker_online, false);
    worker = spawn('php', ['Rita/tools/rita-conscious.php', 'work', `--db=${db}`, '--interval=1'], { env, stdio: 'ignore' });
    for (let i = 0; i < 100; i++) {
      await new Promise((r) => setTimeout(r, 100));
      s = cli('status');
      if (s.cycles > previous.cycles) break;
    }
    assert.ok(s.cycles > previous.cycles, 'после перезапуска исполнитель продолжает сохранённый сеанс');
    const paused = cli('pause');
    await new Promise((r) => setTimeout(r, 1200));
    assert.equal(cli('status').cycles, paused.cycles);
    assert.equal(cli('resume').state, 'running');
    assert.equal(cli('stop').state, 'stopped');
  } finally {
    if (worker && worker.exitCode === null) { worker.kill('SIGTERM'); await once(worker, 'exit'); }
    rmSync(dir, { recursive: true, force: true });
  }
});

test('два исполнителя не выполняют один и тот же круг дважды', { skip, timeout: 300000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-conscious-race-'));
  const db = path.join(dir, 'brain.sqlite');
  const env = { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') };
  try {
    const started = spawnSync('php', ['Rita/tools/rita-conscious.php', 'start', `--db=${db}`, '--session=race', '--owner=user:1'], { encoding: 'utf8', env });
    assert.equal(started.status, 0, started.stderr);
    const run = () => new Promise((resolve, reject) => {
      const p = spawn('php', ['Rita/tools/rita-conscious.php', 'work', `--db=${db}`, '--once'], { env });
      let out = '', err = ''; p.stdout.on('data', (x) => { out += x; }); p.stderr.on('data', (x) => { err += x; });
      p.on('error', reject); p.on('close', (code) => resolve({ code, out, err }));
    });
    const results = await Promise.all([run(), run()]);
    for (const r of results) assert.equal(r.code, 0, r.err);
    assert.equal(results.reduce((n, r) => n + JSON.parse(r.out).cycles, 0), 1);
    const status = spawnSync('php', ['Rita/tools/rita-conscious.php', 'status', `--db=${db}`, '--session=race', '--owner=user:1'], { encoding: 'utf8', env });
    assert.equal(JSON.parse(status.stdout).cycles, 1);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('фокус сознания показывает основание настоящего RitaThink и изолирован по сеансу', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-conscious-focus-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php'; require_once 'Rita/brain/core/think/RitaThink.php';
      $m=RitaMemory::open(':memory:'); $m->deploy(); $now=1000; $brain=new RitaThink($m);
      $c=new RitaConsciousness($m, fn()=>$now, fn($text,$session)=>$brain->think($session,$text));
      $c->start('alice','user:alice'); $c->start('bob','user:bob');
      $m->exec("UPDATE rita_relation SET status='hypothesis', source='test' WHERE subj='obj:cat' AND rel='can' AND obj='act:purr'");
      $known=$brain->think('alice','Что такое стол?');
      $unknown=$brain->think('bob','Что такое глёкос?');
      $hyp=$brain->think('alice','Кошка умеет мурлыкать?');
      $a=$c->status('alice','user:alice'); $b=$c->status('bob','user:bob');
      echo json_encode(compact('known','unknown','hyp','a','b'),JSON_UNESCAPED_UNICODE);`;
    const run = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.equal(r.a.focus.question_ref, 'rita_wm:alice|basis#2');
    assert.equal(r.a.focus.source, 'rita_wm:alice|basis#2');
    assert.ok(r.a.focus.claims.some((c) => c.status === 'hypothesis'), 'гипотеза сохраняет свой статус');
    assert.ok(r.b.focus.claims.some((c) => c.status === 'unknown'), 'неизвестное сохраняет свой статус');
    assert.doesNotMatch(JSON.stringify(r.a), /глёкос/);
    assert.equal(r.b.focus.question_ref, 'rita_wm:bob|basis#1');
    assert.deepEqual(r.a.focus, JSON.parse(JSON.stringify(r.a.focus)), 'снимок сериализуется повторяемо');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('отложенная самопроверка использует сохранённые основания соответствующих ходов', { skip, timeout: 300000 }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-focus-audit-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php'; require_once 'Rita/brain/core/think/RitaThink.php';
      $m=RitaMemory::open(':memory:'); $m->deploy(); $now=1000;
      $c=new RitaConsciousness($m, function() use (&$now) { return $now; }); $c->start('audit','user:a'); $c->start('other','user:b');
      $brain=new RitaThink($m);
      $one=$brain->think('audit','Что такое стол?'); $two=$brain->think('audit','Что такое глёкос?'); $three=$brain->think('audit','Что такое кошка?');
      $before=$c->status('audit','user:a');
      $c->command('audit','user:a','pause'); $paused=$c->tick('audit','user:a'); $c->command('audit','user:a','resume');
      $a=$c->tick('audit','user:a'); $now+=5; $b=$c->tick('audit','user:a'); $now+=5; $d=$c->tick('audit','user:a');
      $m->exec("INSERT INTO rita_episode (session,turn,input,act,query,move,scope,reply,rev) VALUES (?,?,?,?,?,?,?,?,?)", ['audit',4,'meta','meta','meta','answer','in','ok','r']);
      $stale=$c->status('audit','user:a'); $other=$c->status('other','user:b');
      try { $c->status('audit','user:b'); $denied=false; } catch (InvalidArgumentException $e) { $denied=true; }
      echo json_encode(compact('one','two','three','before','paused','a','b','d','stale','other','denied'),JSON_UNESCAPED_UNICODE);`;
    const run = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.equal(r.before.focus.current, true);
    assert.equal(r.paused, null);
    assert.deepEqual([r.a.kind, r.b.kind, r.d.kind], ['review_episode', 'review_episode', 'review_episode']);
    assert.deepEqual([r.a.evidence.focus.source, r.b.evidence.focus.source, r.d.evidence.focus.source],
      ['rita_wm:audit|basis-2#1', 'rita_wm:audit|basis-1#2', 'rita_wm:audit|basis#3']);
    assert.equal(r.a.evidence.focus.question_digest, createHash('sha256').update('Что такое стол?').digest('hex'));
    assert.equal(r.a.evidence.focus.question_digest_scope, 'basis_prefix_300');
    assert.ok(r.b.evidence.focus.claims.some((claim) => claim.status === 'unknown'));
    assert.equal(r.stale.focus.current, false);
    assert.equal(r.stale.focus.latest_episode_turn, 4);
    assert.equal(r.other.focus, null);
    assert.equal(r.denied, true);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('HTTP: управление сознанием владельцем, изоляция и ответ в чате только на запрос', { skip, timeout: 300000 }, async () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-conscious-http-'));
  const env = { ...process.env, MIR_ENV_FILE: path.join(dir, 'no-env'), MIR_APP_ENV: 'test', MIR_DB_DRIVER: 'sqlite', MIR_AUTO_MIGRATE: '1',
    MIR_DB_SQLITE_PATH: path.join(dir, 'mir.sqlite'), MIR_FILE_STORAGE_PATH: path.join(dir, 'files'), MIR_MAIL_TRANSPORT: 'off',
    RITA_DB_DSN: 'sqlite:' + path.join(dir, 'brain.sqlite'), RITA_MEMORY_DIR: path.join(dir, 'memory') };
  const listener = net.createServer(); listener.listen(0, '127.0.0.1'); await once(listener, 'listening');
  const port = listener.address().port; await new Promise((r) => listener.close(r));
  const base = `http://127.0.0.1:${port}/api/v1`;
  let server;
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
    assert.equal((await request('POST', '/rita/consciousness/start', { session: 'active' })).status, 401);
    const register = async (name) => {
      const email = `${name}-${Date.now()}@mir.test`; const password = 'Conscious-test-123!';
      const r = await request('POST', '/auth/register', { name, email, password });
      if (r.cookie) return r.cookie;
      const l = await request('POST', '/auth/login', { email, password });
      assert.ok(l.cookie, JSON.stringify([r, l])); return l.cookie;
    };
    const alice = await register('Alice'); const bob = await register('Bob');
    const started = await request('POST', '/rita/consciousness/start', { session: 'active' }, alice);
    assert.equal(started.status, 200, JSON.stringify(started.body));
    assert.equal(started.body.state, 'running');
    assert.equal((await request('GET', '/rita/consciousness?session=active', undefined, bob)).status, 422);
    assert.equal((await request('POST', '/rita/consciousness/start', { session: 'active' }, bob)).status, 422);
    assert.equal((await request('POST', '/rita/think', { session: 'active', text: 'Привет' })).status, 404);
    const open = await request('POST', '/rita/think', { session: 'active', event: 'open' }, alice);
    assert.equal(open.body.reply, '');
    const idle = await request('POST', '/rita/think', { session: 'active', event: 'idle' }, alice);
    assert.equal(idle.body.reply, '');
    const reply = await request('POST', '/rita/think', { session: 'active', text: 'Что такое стол?' }, alice);
    assert.equal(reply.status, 200, JSON.stringify(reply.body));
    assert.match(reply.body.reply, /^Стол — это мебель\./);
    const tick = spawnSync('php', ['Rita/tools/rita-conscious.php', 'work', '--once'], { encoding: 'utf8', env });
    assert.equal(tick.status, 0, tick.stderr);
    assert.equal(JSON.parse(tick.stdout).cycles, 1);
    const status = await request('GET', '/rita/consciousness?session=active', undefined, alice);
    assert.equal(status.body.cycles, 1);
    assert.equal(status.body.recent_cycles[0].kind, 'review_episode');
    assert.equal(status.body.worker_online, false, 'одноразовый исполнитель завершился');
    assert.doesNotMatch(JSON.stringify(status.body), /Что такое стол/);
    const insert = spawnSync('php', ['-r', `$p=new PDO($argv[1]); $p->exec("INSERT INTO rita_conscious_candidate (session_id,kind,target,state,evidence,created_cycle,next_review) VALUES ('active','knowledge_gap','obj:table','candidate','{}',1,0)");`, env.RITA_DB_DSN], { encoding: 'utf8', env });
    assert.equal(insert.status, 0, insert.stderr);
    const item = { session: 'active', kind: 'knowledge_gap', target: 'obj:table' };
    assert.equal((await request('POST', '/rita/consciousness/dismiss', item, bob)).status, 422);
    const dismissed = await request('POST', '/rita/consciousness/dismiss', item, alice);
    assert.equal(dismissed.status, 200);
    assert.equal(dismissed.body.candidate_count, 0);
    // Задача из нескольких действий в чате становится целью; сознание решает её кругами, итог — по вопросу человека.
    const task = await request('POST', '/rita/think', { session: 'active', text: 'Реши x^2 - 5x + 6 = 0, затем построй график' }, alice);
    assert.equal(task.status, 200, JSON.stringify(task.body));
    assert.equal(task.body.query, 'goal');
    assert.match(task.body.reply, /^Взяла задачу №1, шаги: решить уравнение, построить график\./);
    assert.equal((await request('POST', '/rita/consciousness/goal', { session: 'active', text: 'найди минимум x^2' }, bob)).status, 422);
    const direct = await request('POST', '/rita/consciousness/goal', { session: 'active', text: 'найди минимум y = (x - 1)^2 от -5 до 5' }, alice);
    assert.equal(direct.status, 200, JSON.stringify(direct.body));
    assert.equal(direct.body.goal.goal, 2);
    assert.equal((await request('POST', '/rita/consciousness/goal', { session: 'active', text: 'построй график' }, alice)).status, 422);
    const worker = spawn('php', ['Rita/tools/rita-conscious.php', 'work', '--interval=1'], { env, stdio: 'ignore' });
    let goals;
    try {
      for (let i = 0; i < 200; i++) {
        goals = (await request('GET', '/rita/consciousness?session=active', undefined, alice)).body;
        if (goals.goal_count === 0) break;
        await new Promise((r) => setTimeout(r, 100));
      }
    } finally { worker.kill('SIGTERM'); await once(worker, 'exit'); }
    assert.equal(goals.goal_count, 0, 'исполнитель сам довёл обе задачи');
    assert.deepEqual(goals.goals.map((g) => g.state), ['done', 'done']);
    const asked = await request('POST', '/rita/think', { session: 'active', text: 'Как там задача?' }, alice);
    assert.equal(asked.body.query, 'goal_status');
    assert.match(asked.body.reply, /Задача №1 — готово\. Корни: x = 2; x = 3/);
    assert.match(asked.body.reply, /Задача №2 — готово\. Наименьшее значение 0 при x = 1/);
    // Исследовательская задача из чата (36-RESEARCH): постановка и путь — сразу, неполное условие — вопрос, а не задача.
    const research = await request('POST', '/rita/think', { session: 'active', text: 'Поезд прошёл 120 км за 2 часа, затем увеличил скорость на 20 %. За сколько он пройдёт ещё 180 км?' }, alice);
    assert.match(research.body.reply, /^Взяла задачу №3: поставила условие, нашла путь из 3 шаг\(ов\) по законам/);
    const lacking = await request('POST', '/rita/think', { session: 'active', text: 'Велосипедист проехал 30 км. Сколько времени он был в пути?' }, alice);
    assert.match(lacking.body.reply, /^Чтобы найти время, не хватает: скорость/);
    assert.equal((await request('POST', '/rita/consciousness/pause', { session: 'active' }, alice)).body.state, 'paused');
    assert.equal((await request('POST', '/rita/consciousness/resume', { session: 'active' }, alice)).body.state, 'running');
    assert.equal((await request('POST', '/rita/consciousness/stop', { session: 'active' }, alice)).body.state, 'stopped');
    assert.equal((await request('POST', '/rita/consciousness/resume', { session: 'active' }, alice)).status, 422);
  } finally {
    if (server && server.exitCode === null) { server.kill('SIGTERM'); await once(server, 'exit'); }
    rmSync(dir, { recursive: true, force: true });
  }
});
