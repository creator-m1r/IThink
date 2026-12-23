// Сердце и ядро Риты на реальном PHP и SQLite: ядро планирует и оценивает, сердце бьётся порциями с курсором;
// пауза, отмена, права.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

const php = (body) => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-heart-core-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php';
      $m=RitaMemory::open(':memory:'); $m->deploy(); $now=1000; $clock=function() use (&$now) { return $now; };
      $c=new RitaConsciousness($m, $clock, fn($text, $s) => ['reply' => 'Стол — это мебель.', 'move' => 'answer', 'query' => 'define']);
      $c->start('s1','user:1'); $g=$c->core;
      $plan=function($t) use ($g) { try { return array_map(fn($s)=>['op'=>$s['op'],'expr'=>$s['expr']??null,'ranges'=>$s['ranges']??null,'assumed'=>$s['assumed']??[]], $g->plan($t)['steps']); } catch (InvalidArgumentException $e) { return ['error'=>$e->getMessage()]; } };
      $run=function($limit=500) use ($c) { $kinds=[]; for ($i=0; $i<$limit; $i++) { $t=$c->tick('s1','user:1'); if ($t===null) break; $kinds[]=$t['kind'].':'.$t['outcome']; if ($t['kind']!=='advance_goal') break; } return $kinds; };
      ${body}`;
    const r = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(r.status, 0, r.stderr);
    return JSON.parse(r.stdout);
  } finally { rmSync(dir, { recursive: true, force: true }); }
};

test('план: шаги по таблице ветвлений, формула и диапазоны наследуются, недостающее — вопрос', { skip, timeout: 120000 }, () => {
  const r = php(`echo json_encode([
    'three' => $plan('Реши уравнение x^2 - 5x + 6 = 0, построй график и найди минимум'),
    'two' => $plan('найди максимум f = -(a-2)^2 - (b+1)^2 + 3 при a от 0 до 5, b от -3 до 3'),
    'range' => $plan('Возьми y = (x-3)^2 + 1 на отрезке от 0 до 6 шаг 0,5; построй таблицу значений, затем найди лучшие показатели'),
    'fixed' => $plan('построй график y = k*x + 1 при k = 2 от 0 до 4, потом реши k*x + 1 = 5'),
    'noformula' => $plan('построй график и найди минимум'),
    'unknowns' => $plan('реши a*x + b = 0'),
    'chat' => [$g->isTask('реши x^2-5x+6=0'), $g->isTask('Что такое стол?'), $g->isTask('реши x^2 = 4, затем построй график'), $g->isTask('подбери x от 0 до 3, чтобы x^2 - 2x было наименьшим')],
  ], JSON_UNESCAPED_UNICODE);`);
  assert.deepEqual(r.three.map((s) => s.op), ['solve', 'table', 'minimize']);
  assert.equal(r.three[0].expr, 'x^2 - 5*x + 6', 'неявное умножение и «= 0»');
  assert.deepEqual(r.three[0].assumed, ['range:x'], 'диапазон не задан — допущение помечено');
  assert.deepEqual(r.two.map((s) => s.op), ['maximize']);
  assert.deepEqual(r.two[0].ranges, { a: [0, 5], b: [-3, 3] });
  assert.equal(r.two[0].expr, '0-(a-2)^2 - (b+1)^2 + 3', 'унарный минус перед степенью');
  assert.deepEqual(r.range.map((s) => [s.op, s.expr, s.ranges.x]), [['table', '(x-3)^2 + 1', [0, 6]], ['minimize', '(x-3)^2 + 1', [0, 6]]]);
  assert.deepEqual(r.fixed.map((s) => [s.op, s.expr]), [['table', 'k*x + 1'], ['solve', '(k*x + 1)-(5)']]);
  assert.match(r.noformula.error, /нужна формула/);
  assert.match(r.unknowns.error, /несколько неизвестных/);
  assert.deepEqual(r.chat, [false, false, true, true], 'одиночное уравнение остаётся разговору, многошаговое и перебор — сознанию');
});

test('сознание само доводит задачу из трёх шагов: порции с курсором, проверка, затем самообучение', { skip, timeout: 120000 }, () => {
  const r = php(`$added=$c->addGoal('s1','user:1','Реши уравнение x^2 - 5x + 6 = 0, построй график и найди минимум');
    $first=$c->tick('s1','user:1'); $mid=$m->row("SELECT step_no, work_state FROM rita_conscious_goal WHERE session_id='s1'");
    // Новый объект — как перезапуск исполнителя: работа продолжается с сохранённого курсора.
    $c=new RitaConsciousness($m, $clock); $kinds=$run();
    $status=$c->status('s1','user:1'); $goal=$status['goals'][0];
    echo json_encode(compact('added','first','mid','kinds','status','goal'), JSON_UNESCAPED_UNICODE);`);
  assert.equal(r.added.goal.steps.length, 3);
  assert.equal(r.first.kind, 'advance_goal');
  // Уравнение-многочлен решается точно за один круг (табличный решатель, 38-EQUATIONS); график и перебор минимума —
  // ограниченными порциями с курсором.
  assert.equal(r.first.outcome, 'step_done', 'многочлен — точно, одним кругом');
  assert.match(r.first.branch, /^rita_branch:consciousness\.next@1#8$/);
  assert.equal(r.mid.step_no, 1);
  assert.ok(r.kinds.filter((k) => k === 'advance_goal:progress').length >= 1, 'перебор минимума — больше одного круга: ' + r.kinds.join(' '));
  assert.deepEqual(r.kinds.filter((k) => /step_done|goal_done/.test(k)), ['advance_goal:step_done', 'advance_goal:goal_done']);
  assert.notEqual(r.kinds.at(-1).split(':')[0], 'advance_goal', 'после задачи — самообучение');
  assert.equal(r.goal.state, 'done');
  const [solve, table, min] = r.goal.steps.map((s) => s.result);
  assert.deepEqual(solve.roots, [2, 3]);
  assert.match(solve.summary, /проверено подстановкой/);
  assert.deepEqual(table.ranges.x, [0, 5], 'график — вокруг найденных корней');
  assert.ok(table.points.length > 50);
  assert.equal(min.value, -0.25);
  assert.equal(min.at.x, 2.5);
  assert.equal(min.status, 'computed');
  assert.match(r.goal.answer, /x = 2; x = 3.*Наименьшее значение −0,25 при x = 2,5/);
  assert.equal(r.status.goal_count, 0);
});

test('перебор двух параметров, касание, разрыв, граница и честные статусы', { skip, timeout: 120000 }, () => {
  const r = php(`$c->addGoal('s1','user:1','найди максимум f = -(a-2)^2 - (b+1)^2 + 3 при a от 0 до 5, b от -3 до 3');
    $c->addGoal('s1','user:1','реши x^2 - 4x + 4 = 0 от -10 до 10 и построй график');
    $c->addGoal('s1','user:1','реши 1/x = 0 от -5 до 5, затем построй график');
    $c->addGoal('s1','user:1','найди минимум y = 2*x + 1 при x от 0 до 3');
    $run(2000); $goals=array_reverse($c->status('s1','user:1')['goals']);
    echo json_encode(array_map(fn($x)=>['state'=>$x['state'],'results'=>array_map(fn($s)=>$s['result'],$x['steps'])], $goals), JSON_UNESCAPED_UNICODE);`);
  assert.ok(r.every((g) => g.state === 'done'), JSON.stringify(r.map((g) => g.state)));
  assert.equal(r[0].results[0].value, 3);
  assert.deepEqual(r[0].results[0].at, { a: 2, b: -1 });
  assert.deepEqual(r[1].results[0].roots, [2], 'кратный корень без смены знака');
  assert.deepEqual(r[2].results[0].roots, [], 'смена знака через разрыв — не корень');
  assert.ok(r[2].results[1].points.some((p) => p[1] === null), 'точка вне области определения — пропуск');
  assert.equal(r[3].results[0].value, 1);
  assert.deepEqual(r[3].results[0].edge, ['x']);
  assert.equal(r[3].results[0].status, 'hypothesis', 'лучшее на границе — не окончательный ответ');
  assert.match(r[3].results[0].summary, /на границе диапазона/);
});

test('мышление как шаг, пауза, отмена, права владельца и отказ без формулы', { skip, timeout: 120000 }, () => {
  const r = php(`$think=$c->addGoal('s1','user:1','Что такое стол, а потом реши x + 1 = 3')['goal'];
    $c->command('s1','user:1','pause'); $now+=10; $paused=$c->tick('s1','user:1');
    $c->command('s1','user:1','resume'); $kinds=$run(); $done=$c->status('s1','user:1')['goals'][0];
    $long=$c->addGoal('s1','user:1','найди минимум (a-1)^2 + (b-2)^2 + (c-3)^2')['goal']; $c->tick('s1','user:1');
    $cancelled=$c->cancelGoal('s1','user:1',$long['goal'])['goals'][0]; $after=$c->tick('s1','user:1');
    try { $c->addGoal('s1','user:2','реши x = 1 и построй график'); $foreign=false; } catch (InvalidArgumentException $e) { $foreign=true; }
    try { $c->cancelGoal('s1','user:2',1); $foreignCancel=false; } catch (InvalidArgumentException $e) { $foreignCancel=true; }
    try { $c->addGoal('s1','user:1','найди минимум и построй график'); $bad=null; } catch (InvalidArgumentException $e) { $bad=$e->getMessage(); }
    $report=$c->goalReport('s1','user:1');
    echo json_encode(compact('think','paused','kinds','done','cancelled','after','foreign','foreignCancel','bad','report'), JSON_UNESCAPED_UNICODE);`);
  assert.deepEqual(r.think.steps.map((s) => s.op), ['think', 'solve']);
  assert.equal(r.paused, null, 'на паузе задачи не идут');
  assert.equal(r.done.state, 'done');
  assert.equal(r.done.steps[0].result.summary, 'Стол — это мебель.');
  assert.deepEqual(r.done.steps[1].result.roots, [2]);
  assert.equal(r.cancelled.state, 'cancelled');
  assert.notEqual(r.after.kind, 'advance_goal', 'отменённая задача не продолжается');
  assert.deepEqual([r.foreign, r.foreignCancel], [true, true]);
  assert.match(r.bad, /нужна формула/);
  assert.match(r.report, /Задача №2 — отменена\.\nЗадача №1 — готово\. Стол — это мебель\. Корень: x = 2/);
});

test('шаг мышления сохраняет статус и доказательство вместо повышения ответа до известного', { skip, timeout: 120000 }, () => {
  const r = php(`$case=function($claims,$move='answer',$defects=[]) use ($g) {
      return $g->judge(['op'=>'think'], ['reply'=>'Ответ', 'move'=>$move, 'query'=>'test', 'claims'=>$claims, 'defects'=>$defects]);
    };
    $direct=[
      'known'=>$case([['status'=>'known','proof'=>['rita_relation:a|is_a|b']]]),
      'derived'=>$case([['status'=>'derived','proof'=>['rita_relation:a|is_a|b']]]),
      'computed'=>$case([['status'=>'computed','proof'=>['rita_formula:f']]]),
      'given'=>$case([['status'=>'known','proof'=>['rita_relation:a|is_a|b']],['status'=>'given','proof'=>['dialog:s1:1']]]),
      'assumed'=>$case([['status'=>'assumed','proof'=>[]]]),
      'candidate'=>$case([['status'=>'candidate','proof'=>['rita_relation:a|can|b']]]),
      'hypothesis'=>$case([['status'=>'hypothesis','proof'=>['rita_relation:a|can|b']]]),
      'unknown'=>$case([['status'=>'unknown','proof'=>[]]]),
      'missing'=>$case([]), 'bad'=>$case([['status'=>'unexpected','proof'=>[]]]), 'malformed'=>$case(['не утверждение']),
      'badproof'=>$case([['status'=>'known','proof'=>['rita_relation:a|is_a|b',42]]]),
      'ask'=>$case([['status'=>'known','proof'=>[]]],'ask'),
      'defect'=>$case([['status'=>'known','proof'=>[]]],'answer',['bad-generation'])
    ];
    $c=new RitaConsciousness($m, $clock, fn($text,$session)=>['reply'=>'Не знаю.', 'move'=>'answer', 'query'=>'test',
      'claims'=>[['status'=>'unknown','proof'=>['dialog:source:1']]], 'defects'=>[]]);
    $c->addGoal('s1','user:1','Что такое флюк, а потом реши x + 1 = 3');
    $beat=$c->tick('s1','user:1'); $goal=$c->status('s1','user:1')['goals'][0];
    echo json_encode(compact('direct','beat','goal'),JSON_UNESCAPED_UNICODE);`);
  assert.equal(r.direct.known.status, 'known');
  assert.equal(r.direct.derived.status, 'derived');
  assert.equal(r.direct.computed.status, 'computed');
  assert.equal(r.direct.given.status, 'given');
  assert.deepEqual(r.direct.given.proof, ['rita_relation:a|is_a|b', 'dialog:s1:1']);
  assert.equal(r.direct.hypothesis.status, 'hypothesis');
  assert.equal(r.direct.assumed.status, 'assumed');
  assert.equal(r.direct.candidate.status, 'hypothesis');
  for (const k of ['unknown', 'missing', 'bad', 'malformed', 'badproof', 'ask', 'defect']) assert.equal(r.direct[k].status, 'unknown', k);
  assert.equal(r.beat.kind, 'advance_goal');
  assert.equal(r.goal.steps[0].result.status, 'unknown');
  assert.deepEqual(r.goal.steps[0].result.proof, ['dialog:source:1']);
});

test('неизвестное настоящего мозга остаётся неизвестным в результате задачи', { skip, timeout: 120000 }, () => {
  const r = php(`require_once 'Rita/brain/core/think/RitaThink.php';
    $brain=new RitaThink($m);
    $c=new RitaConsciousness($m,$clock,fn($text,$session)=>$brain->think($session,$text));
    $c->addGoal('s1','user:1','Что такое глёкос, а потом реши x + 1 = 3');
    $beat=$c->tick('s1','user:1'); $goal=$c->status('s1','user:1')['goals'][0];
    echo json_encode(compact('beat','goal'),JSON_UNESCAPED_UNICODE);`);
  assert.equal(r.beat.kind, 'advance_goal');
  assert.equal(r.goal.steps[0].result.status, 'unknown');
  assert.match(r.goal.steps[0].result.summary, /не знаю|не поняла/i);
});

test('ядро решает, не делая; сердце делает, не решая: выбор, оценка сырого итога и пульс', { skip, timeout: 120000 }, () => {
  const r = php(`$c->addGoal('s1','user:1','реши x^2 - 4 = 0, затем построй график');
    $session=$m->row("SELECT * FROM rita_conscious_session WHERE id='s1'");
    $decided=$c->core->decide($session, $now); $untouched=$m->row("SELECT step_no, work_state, evals FROM rita_conscious_goal WHERE session_id='s1'");
    $step=['op'=>'solve','vars'=>['x'],'ranges'=>['x'=>[-10.0,10.0]],'expr'=>'x^2 - 4','fixed'=>[],'assumed'=>[]];
    $judged=$c->core->judge($step, ['roots'=>[2.0, -2.0, 5.0], 'h'=>0.01]);
    $failed=$c->core->judge($step, ['error'=>'нет данных']);
    $busy=$c->tick('s1','user:1'); $busyPulse=(int)$m->value("SELECT next_tick FROM rita_conscious_session WHERE id='s1'");
    $run(); $rest=$m->row("SELECT next_tick, last_result FROM rita_conscious_session WHERE id='s1'");
    echo json_encode(['kind'=>$decided['kind'],'address'=>$decided['address'],'goal'=>isset($decided['goal']),'untouched'=>$untouched,'judged'=>$judged,'failed'=>$failed,
      'busy'=>$busy['kind'],'busyPulse'=>$busyPulse,'now'=>$now,'restPulse'=>(int)$rest['next_tick'],'restKind'=>json_decode($rest['last_result'],true)['kind'],'REST'=>RitaHeart::REST], JSON_UNESCAPED_UNICODE);`);
  assert.equal(r.kind, 'advance_goal');
  assert.match(r.address, /consciousness\.next@1#8$/);
  assert.equal(r.goal, true);
  assert.deepEqual(r.untouched, { step_no: 0, work_state: null, evals: 0 }, 'решение ядра ничего не исполняет');
  assert.deepEqual(r.judged.roots, [-2, 2], 'кандидат 5 отвергнут подстановкой');
  assert.equal(r.judged.rejected, 1);
  assert.equal(r.failed.state, 'failed');
  assert.match(r.failed.summary, /Шаг не выполнен: нет данных/);
  assert.equal(r.busy, 'advance_goal');
  assert.equal(r.busyPulse, r.now, 'есть работа — частый пульс: следующий удар сразу');
  assert.notEqual(r.restKind, 'advance_goal');
  assert.equal(r.restPulse, r.now + r.REST, 'нет работы — покой между ударами');
});
