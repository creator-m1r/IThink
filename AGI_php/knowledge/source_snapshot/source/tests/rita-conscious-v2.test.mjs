import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function runPhp(code) {
  const memDir = path.join(os.tmpdir(), `rita-conscious-v2-${process.pid}-${Date.now()}`);
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8',
      env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir },
      timeout: 120000,
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

test('сознание 2.0: рабочее пространство, калибровка, подцели, полномочия, круг сердца и состояние сеанса', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $sess = 't1'; $owner = 'owner:test';
    $c = new RitaConsciousness($mem, null, null);
    $c->start($sess, $owner);
    $out = [];

    // 1. Рабочее пространство: цель человека в фокусе, порядок детерминирован, затухание растёт.
    $ws = new RitaGlobalWorkspace($mem, $sess, null);
    $ws->submit('insight', 'a', ['cycle' => 1, 'novelty' => 0.5], [], 0.0, 1);
    $ws->submit('impasse_alert', 'i', ['cycle' => 1, 'blocks_goal' => true, 'novelty' => 0.9], ['sg:x'], 0.9, 1);
    $ws->submit('goal_active', 'goal:g', ['cycle' => 1, 'blocks_goal' => true, 'voi' => 0.5], ['rita_wm:x'], 1.0, 1);
    $f = $ws->focus();
    $out['focus'] = ['first' => $f[0]['item_id'], 'kinds' => array_column($f, 'kind'), 'count' => count($f)];
    $ws->refresh(2); $ws->refresh(3);
    $out['stale_max'] = (int)$mem->value('SELECT MAX(stale_cycles) FROM rita_gw_item');
    $out['resolved'] = $ws->resolve('goal:g');
    $out['after_resolve_first'] = $ws->focus(1)[0]['item_id'] ?? null;

    // 2. Калибровка: старт, рост на успехах, падение от отказа.
    $cal = new RitaSelfCalibration($mem, null);
    $c0 = $cal->reliability('goal');
    for ($i = 0; $i < 4; $i++) $cal->bump('goal', 'first_pass');
    $c1 = $cal->reliability('goal');
    for ($i = 0; $i < 4; $i++) $cal->bump('goal', 'blocked');
    $c2 = $cal->reliability('goal');
    $out['cal'] = ['start' => $c0, 'up' => $c1, 'down' => $c2, 'n' => $cal->stats('goal')['n']];

    // 3. Тупик → подцель: стратегия из данных, повтор не дублирует, попытки растут, решение закрывает.
    $imp = new RitaImpasseResolver($mem, null);
    $s1 = $imp->raise($sess, 'execution_failure', 'прогиб стрелы', ['address' => 'solver.frame']);
    $s2 = $imp->raise($sess, 'execution_failure', 'прогиб стрелы', ['address' => 'solver.frame']);
    $s3 = $imp->raise($sess, 'no_operator', 'нет правила', []);
    $out['subgoal'] = ['id' => $s1['id'], 'strategy' => $s1['strategy'], 'attempts' => $s2['attempts'],
      'other_strategy' => $s3['strategy'], 'open' => count($imp->open($sess)), 'unique' => $s1['id'] !== $s3['id']];
    $out['resolved_count'] = $imp->resolve($sess, 'прогиб стрелы', ['outcome' => 'goal_done']);
    $out['open_after'] = count($imp->open($sess));

    // 4. Полномочия: уровни по данным, действие, риск, журнал и условие пересмотра.
    $da = new RitaDecisionAuthority($mem, $sess, null);
    $levels = [];
    foreach ([['safety' => true], ['touches_external' => true], ['reversibility' => 'low'],
      ['reversibility' => 'medium', 'norm' => 'tradeoff'], ['reversibility' => 'high', 'norm' => 'strict_law']] as $d)
      $levels[] = $da->classify($d)['level'];
    $out['levels'] = $levels;
    $ch = $da->choose(['point' => 'профиль', 'reversibility' => 'high', 'norm' => 'strict_law',
      'outcomes' => [['p' => 0.5, 'loss' => 10], ['p' => 0.5, 'loss' => 2]]]);
    $seq = $da->record(['point' => 'профиль', 'reversibility' => 'high', 'norm' => 'strict_law', 'chosen' => '12Б1', 'rejected' => ['14Б1']],
      $ch, ['rita_eng_profile:prof:12b1'], ['mu=0.4'], [['param' => 'L', 'op' => '>', 'value' => 8.6]]);
    $rec = $da->recent(1)[0];
    $out['decision'] = ['level' => $ch['level'], 'action' => $ch['action'], 'risk' => $ch['risk'], 'seq' => $seq,
      'revisit_old' => $da->revisit($rec, ['L' => 8.0]), 'revisit_new' => $da->revisit($rec, ['L' => 9.0])];

    // 5. Живой круг сердца и состояние сеанса: сцена, калибровка, решения.
    $c->addGoal($sess, $owner, 'реши x^2 - 4 = 0');
    $res = $c->heart->beat($sess, $owner);
    $out['cycle'] = ['kind' => $res['kind'] ?? null, 'outcome' => $res['outcome'] ?? null,
      'has_v2' => isset($res['conscious2']), 'focus' => $res['conscious2']['focus'][0]['kind'] ?? null,
      'error' => $res['conscious2']['error'] ?? null];
    $w = $c->weighDecision($sess, $owner, ['point' => 'материал', 'reversibility' => 'medium', 'norm' => 'tradeoff',
      'chosen' => '09Г2С', 'rejected' => ['Ст3сп'], 'outcomes' => [['p' => 0.95, 'loss' => 0], ['p' => 0.05, 'loss' => 4]],
      'invalidation' => [['param' => 'T_min', 'op' => '<', 'value' => -45]]]);
    $out['weigh'] = ['level' => $w['level'], 'action' => $w['action'], 'seq' => $w['seq']];
    $st = $c->status($sess, $owner);
    $out['status'] = ['focus' => count($st['conscious2']['focus'] ?? []), 'subgoals' => count($st['conscious2']['open_subgoals'] ?? []),
      'calibration' => count($st['conscious2']['reliability'] ?? []), 'decision_level' => $st['conscious2']['decisions'][0]['level'] ?? null,
      'error' => $st['conscious2']['error'] ?? null];

    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  // 1. Сцена внимания
  assert.equal(out.focus.first, 'goal:g', 'прямой запрос человека должен быть в фокусе');
  assert.ok(out.focus.kinds.includes('impasse_alert'));
  assert.ok(out.focus.count <= 7, 'сцена не больше семи коалиций');
  assert.ok(out.stale_max >= 2, 'неподвижные коалиции стареют');
  assert.equal(out.resolved, true);
  assert.notEqual(out.after_resolve_first, 'goal:g', 'решённая цель уходит из фокуса');

  // 2. Калибровка
  assert.ok(out.cal.start > 0.6 && out.cal.start < 0.9, 'стартовая надёжность около 0,75');
  assert.ok(out.cal.up > out.cal.start, 'успехи поднимают надёжность');
  assert.ok(out.cal.down < out.cal.up, 'отказы снижают надёжность');
  assert.equal(out.cal.n, 8);

  // 3. Подцели
  assert.equal(out.subgoal.strategy, 'repair_then_retry');
  assert.equal(out.subgoal.attempts, 2, 'повторный тупик увеличивает попытку');
  assert.equal(out.subgoal.other_strategy, 'analogy_or_seek');
  assert.equal(out.subgoal.unique, true, 'разные тупики — разные подцели');
  assert.equal(out.subgoal.open, 2);
  assert.equal(out.resolved_count, 1);
  assert.equal(out.open_after, 1);

  // 4. Полномочия
  assert.deepEqual(out.levels, ['A0', 'A1', 'A2', 'A3', 'A4']);
  assert.equal(out.decision.level, 'A4');
  assert.equal(out.decision.action, 'act');
  assert.ok(out.decision.risk > 0, 'ожидаемая потеря больше нуля');
  assert.equal(out.decision.seq, 1);
  assert.equal(out.decision.revisit_old, false);
  assert.equal(out.decision.revisit_new, true, 'изменение входа поднимает решение на пересмотр');

  // 5. Живой круг
  assert.equal(out.cycle.kind, 'advance_goal');
  assert.equal(out.cycle.has_v2, true);
  assert.equal(out.cycle.error, null);
  assert.ok(['goal_active', 'impasse_alert', 'insight', 'self_gap'].includes(out.cycle.focus));
  assert.equal(out.weigh.level, 'A3');
  assert.equal(out.weigh.action, 'act');
  assert.ok(out.status.focus >= 1);
  assert.ok(out.status.calibration >= 1);
  assert.equal(out.status.error, null);
});

test('четыре режима пульса: работа человека, опыт лаборатории, внутренний рост и покой с замедлением', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $owner = 'owner:test'; $now = 100000;
    $clock = function() use (&$now) { return $now; };
    $c = new RitaConsciousness($mem, $clock, null);
    $beat = function(string $id) use ($c, $mem, $owner) {
      $mem->exec('UPDATE rita_conscious_session SET next_tick = 0 WHERE id = ?', [$id]);
      return $c->tick($id, $owner);
    };
    $gap = fn(?array $r) => (int)($r['pulse']['gap'] ?? -1);
    $mode = fn(?array $r) => (string)($r['pulse']['mode'] ?? '');
    $next = fn(string $id) => (int)$mem->value('SELECT next_tick FROM rita_conscious_session WHERE id = ?', [$id]);
    $silence = function(string $id) use ($mem, $now) {
      $mem->exec('UPDATE rita_pulse_state SET human_at = ? WHERE session_id = ?', [$now - 3600, $id]);
    };
    $out = [];

    // 1. Работа человека: удар сразу, следующая пауза нулевая.
    $c->start('p1', $owner);
    $c->addGoal('p1', $owner, 'реши x^2 - 4 = 0');
    $r = $beat('p1');
    $out['immediate'] = ['mode' => $mode($r), 'gap' => $gap($r), 'kind' => $r['kind'], 'next' => $next('p1'), 'now' => $now,
      'status' => $c->status('p1', $owner)['pulse']['mode']];

    // 2. Опыт лаборатории: незавершённый план удерживает короткий пульс и после тишины человека.
    $c->start('p2', $owner); $silence('p2');
    $mem->exec("INSERT INTO rita_lab_plan (plan_id, session_id, bench_kind, hypothesis, factors, runs, verdict, surrogate_law, created_at) VALUES ('lab1', 'p2', 'beam', 'h', '[]', '[]', 'pending', '', ?)", [$now]);
    $r = $beat('p2');
    $out['lab'] = ['mode' => $mode($r), 'gap' => $gap($r), 'next' => $next('p2'), 'now' => $now];

    // 3. Внутренний рост: при тишине человека открытая подцель даёт редкий, но растущий пульс.
    $c->start('p3', $owner); $silence('p3');
    $imp = new RitaImpasseResolver($mem, $clock);
    $imp->raise('p3', 'no_operator', 'нет правила', []);
    $a = $beat('p3'); $b = $beat('p3'); $c3 = $beat('p3');
    $out['consolidate'] = ['modes' => [$mode($a), $mode($b), $mode($c3)], 'gaps' => [$gap($a), $gap($b), $gap($c3)],
      'kinds' => [$a['kind'], $b['kind'], $c3['kind']], 'status' => $c->status('p3', $owner)['pulse']['rest_level']];

    // 4. Покой: без работы и без задач пауза удваивается до предела.
    $c->start('p4', $owner); $silence('p4');
    $mem->exec("UPDATE rita_conscious_session SET concept_cursor = 'zzzzzzzz' WHERE id = 'p4'");
    $rest = [];
    for ($i = 0; $i < 5; $i++) {
      // Полный обход понятий закончен: каждый круг остаётся покоем за пределами базы.
      $mem->exec("UPDATE rita_conscious_session SET concept_cursor = 'zzzzzzzz' WHERE id = 'p4'");
      $r = $beat('p4');
      $rest[] = ['mode' => $mode($r), 'gap' => $gap($r), 'kind' => $r['kind'], 'next' => $next('p4')];
    }
    $out['rest'] = $rest;
    $out['after'] = $c->status('p4', $owner)['pulse'];
    $out['now'] = $now;
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  assert.equal(out.immediate.mode, 'IMMEDIATE', 'задача человека — немедленный пульс');
  assert.equal(out.immediate.gap, 0);
  assert.equal(out.immediate.next, out.immediate.now, 'следующий удар сразу');
  assert.equal(out.immediate.kind, 'advance_goal');
  assert.equal(out.immediate.status, 'IMMEDIATE', 'режим виден в состоянии сеанса');

  assert.equal(out.lab.mode, 'LAB', 'незавершённый опыт лаборатории — режим LAB');
  assert.equal(out.lab.gap, 1);
  assert.equal(out.lab.next, out.lab.now + 1);

  assert.deepEqual(out.consolidate.modes, ['CONSOLIDATE', 'CONSOLIDATE', 'CONSOLIDATE']);
  assert.deepEqual(out.consolidate.gaps, [15, 30, 60], 'рост замедляется ступенями 15 → 30 → 60');
  assert.notEqual(out.consolidate.kinds[0], 'advance_goal');
  assert.equal(out.consolidate.status, 3, 'ступень роста сохраняется между ударами');

  assert.deepEqual(out.rest.map((x) => x.mode), ['REST', 'REST', 'REST', 'REST', 'REST']);
  assert.deepEqual(out.rest.map((x) => x.kind), ['idle', 'idle', 'idle', 'idle', 'idle']);
  assert.deepEqual(out.rest.map((x) => x.gap), [30, 60, 120, 240, 300], 'покой удваивается до предела 300');
  assert.ok(out.rest.every((x) => x.next === out.now + x.gap), 'пауза записана в следующий удар');
  assert.equal(out.after.mode, 'REST');
  assert.equal(out.after.rest_level, 4, 'ступень замедления у предела');
});

test('надсмысл проекта и жизнь подцелей: застревание, зацикливание, болтанка, застой допущения, завал, исчерпание', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $sess = 't2'; $owner = 'owner:test';
    $c = new RitaConsciousness($mem, null, null);
    $c->start($sess, $owner);
    $out = [];
    $meta = new RitaMetaProject($mem, $sess, null);
    $imp = new RitaImpasseResolver($mem, null);
    $ws = new RitaGlobalWorkspace($mem, $sess, null);

    // 1. Застревание: активная задача и круги без продвижения.
    $c->addGoal($sess, $owner, 'реши x^2 - 4 = 0');
    for ($i = 1; $i <= 5; $i++) $mem->exec('INSERT INTO rita_conscious_cycle (session_id, cycle_no, kind, outcome, branch_addr, evidence, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)',
      [$sess, 100 + $i, 'review_episode', 'no_change', 'consciousness.next#18', '[]', time()]);
    $w1 = $meta->observe(200);
    $out['stagnation'] = ['new' => in_array('stagnation:project', $w1['new_ids'], true), 'open' => array_column($meta->open(10), 'kind')];

    // 2. Зацикливание и болтанка одного предмета.
    for ($i = 0; $i < 3; $i++) $imp->raise($sess, 'execution_failure', 'прогиб стрелы', []);
    $imp->raise($sess, 'operator_conflict', 'прогиб стрелы', []);
    $w2 = $meta->observe(201);
    $kinds = array_column($meta->open(20), 'kind');
    $out['loop'] = ['repair_loop' => in_array('repair_loop', $kinds, true), 'oscillation' => in_array('oscillation', $kinds, true)];

    // 3. Завал подцелей и застой допущения.
    $imp->raise($sess, 'no_operator', 'нет правила А', []);
    $imp->raise($sess, 'no_operator', 'нет правила Б', []);
    $ws->submit('assumption_risk', 'assumption:mu', ['cycle' => 300, 'blocks_goal' => false], ['rita_measure:x'], 0.0, 300);
    for ($i = 0; $i < 9; $i++) $ws->refresh(300 + $i);
    $meta->observe(310);
    $kinds = array_column($meta->open(20), 'kind');
    $out['backlog'] = in_array('subgoal_backlog', $kinds, true);
    $out['stale'] = in_array('stale_assumption', $kinds, true);

    // 4. Исчезло условие — находка закрыта, но строка осталась.
    $imp->resolve($sess, 'прогиб стрелы', ['outcome' => 'goal_done']);
    $w3 = $meta->observe(311);
    $left = array_column($meta->open(20), 'id');
    $out['closed'] = ['resolved_ids' => $w3['resolved_ids'], 'loop_gone' => !in_array('loop:прогиб стрелы', $left, true),
      'oscillation_gone' => !in_array('oscillation:прогиб стрелы', $left, true)];

    // 5. Жизнь подцели в покое: попытка за круг, исчерпание — кандидат в пробел знаний.
    $c->cancelGoal($sess, $owner, 1);
    $steps = [];
    for ($i = 0; $i < 5; $i++) {
      $mem->exec("UPDATE rita_conscious_session SET next_tick = 0 WHERE id = ? AND owner_id = ?", [$sess, $owner]);
      $r = $c->heart->beat($sess, $owner);
      $steps[] = $r['conscious2']['subgoal_step']['attempts'] ?? null;
    }
    $out['lifecycle'] = ['attempts' => $steps,
      'infeasible' => (int)$mem->value("SELECT COUNT(*) FROM rita_subgoal WHERE session_id = ? AND state = 'infeasible'", [$sess]),
      'gap' => (int)$mem->value("SELECT COUNT(*) FROM rita_conscious_candidate WHERE session_id = ? AND kind = 'knowledge_gap' AND target LIKE 'subgoal:%'", [$sess])];
    $st = $c->status($sess, $owner);
    $out['status'] = ['watch' => count($st['conscious2']['watch'] ?? []), 'subgoals' => count($st['conscious2']['open_subgoals'] ?? []), 'error' => $st['conscious2']['error'] ?? null];
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  assert.equal(out.stagnation.new, true, 'застревание замечается');
  assert.ok(out.stagnation.open.includes('stagnation'));
  assert.equal(out.loop.repair_loop, true, 'зацикливание ремонта замечается');
  assert.equal(out.loop.oscillation, true, 'болтанка видов тупика замечается');
  assert.equal(out.backlog, true, 'завал подцелей замечается');
  assert.equal(out.stale, true, 'застой допущения замечается');
  assert.ok(out.closed.resolved_ids.includes('loop:прогиб стрелы'));
  assert.equal(out.closed.loop_gone, true);
  assert.equal(out.closed.oscillation_gone, true);
  assert.ok(out.lifecycle.attempts[0] >= 2, 'в свободном круге подцель получает попытку');
  assert.ok(Math.max(...out.lifecycle.attempts.map((n) => n ?? 0)) >= 5, 'попытки доходят до предела');
  assert.ok(out.lifecycle.infeasible >= 1, 'исчерпанная подцель помечена');
  assert.ok(out.lifecycle.gap >= 1, 'исчерпанная подцель стала кандидатом в пробел знаний');
  assert.equal(out.status.error, null);
  assert.ok(out.status.watch >= 0);
});

test('мысленный опыт: та же сцена в разных средах, порог и снятие допущения в круге', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $sess = 't4'; $owner = 'owner:test';
    $c = new RitaConsciousness($mem, null, null);
    $c->start($sess, $owner);
    $out = [];
    $cf = new RitaCounterfactual($mem, new RitaWorld($mem, new RitaTrace()));
    $scene = ['process' => 'proc:altitude_fall', 'roles' => ['object' => 'obj:thing', 'medium' => 'obj:atmosphere'],
      'set' => ['object.m' => 1, 'object.k_drag' => 0.5, 'object.h' => 10, 'object.v' => 0], 'dt' => 0.1, 't_end' => 20];

    // 1. Разные среды: падение на Земле и на Луне расходится по времени и скорости.
    $sw = $cf->sweep($scene, ['exec:earth_surface', 'exec:moon_surface']);
    $earth = $sw['runs']['exec:earth_surface']; $moon = $sw['runs']['exec:moon_surface'];
    $out['sweep'] = ['diverges' => $sw['diverges'], 'runs' => count($sw['runs']),
      't_earth' => $earth['t_last'], 't_moon' => $moon['t_last'],
      'v_earth' => $earth['final']['object.v'] ?? null, 'v_moon' => $moon['final']['object.v'] ?? null,
      'state_same' => $earth['state'] === $moon['state'], 'change_keys' => array_keys($sw['changes']['exec:moon_surface'] ?? [])];

    // 2. Одна среда: сравнивать нечего — честное null, а не «различий нет».
    $out['single'] = $cf->sweep($scene, ['exec:moon_surface', 'exec:moon_surface'])['diverges'];

    // 3. Порог: при каком сопротивлении меняется исход.
    $th = $cf->thresholdScan($scene, 'object.k_drag', 0.0, 2.0, 5);
    $out['scan'] = ['changed_at' => $th['changed_at'], 'points' => count($th['points']),
      't_grow' => $th['points'][4]['t_last'] > $th['points'][0]['t_last']];

    // 4. Круг: рискованное допущение проверяется опытом; с различием — откладывается, без различия — снимается.
    $ws = new RitaGlobalWorkspace($mem, $sess, null);
    // Пара сред с одинаковыми постоянными: опыт покажет «различий нет» — допущение снимается.
    $dyn = new RitaDynamics($mem, new RitaWorld($mem, new RitaTrace()));
    $envsAll = array_column($mem->rows('SELECT id FROM rita_exec_env ORDER BY id'), 'id');
    $pair = null;
    for ($i = 0; $i < count($envsAll) && $pair === null; $i++) for ($j = $i + 1; $j < count($envsAll); $j++)
      if ($dyn->envParams($envsAll[$i]) == $dyn->envParams($envsAll[$j])) { $pair = [$envsAll[$i], $envsAll[$j]]; break 2; }
    $ws->submit('assumption_risk', 'assumption:fall', ['cycle' => 1, 'scene' => $scene, 'envs' => ['exec:earth_surface', 'exec:moon_surface']], [], 0.0, 1);
    $ws->submit('assumption_risk', 'assumption:single', ['cycle' => 1, 'scene' => $scene, 'envs' => ['exec:moon_surface', 'exec:moon_surface']], [], 0.0, 1);
    if ($pair !== null) $ws->submit('assumption_risk', 'assumption:same', ['cycle' => 1, 'scene' => $scene, 'envs' => $pair], [], 0.0, 1);
    $out['pair'] = $pair;
    $mem->exec("UPDATE rita_conscious_session SET next_tick = 0 WHERE id = ? AND owner_id = ?", [$sess, $owner]);
    $r = $c->heart->beat($sess, $owner);
    $out['heart'] = ['lab' => $r['conscious2']['lab'] ?? null,
      'deferred' => (int)$mem->value("SELECT COUNT(*) FROM rita_gw_item WHERE session_id = ? AND state = 'deferred'", [$sess]),
      'resolved' => (int)$mem->value("SELECT COUNT(*) FROM rita_gw_item WHERE session_id = ? AND state = 'resolved'", [$sess]),
      'error' => $r['conscious2']['error'] ?? null];
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  assert.equal(out.sweep.diverges, true, 'Земля и Луна расходятся');
  assert.equal(out.sweep.runs, 2);
  assert.ok(out.sweep.t_moon > out.sweep.t_earth, 'на Луне падение дольше');
  assert.equal(out.sweep.state_same, true, 'состояние одно и то же');
  assert.ok(out.sweep.change_keys.includes('t_last'));
  assert.ok(out.sweep.change_keys.includes('values'));
  assert.equal(out.single, null, 'одна среда — сравнивать нечего');
  assert.equal(out.scan.points, 5);
  assert.notEqual(out.scan.changed_at, null, 'порог найден');
  assert.equal(out.scan.t_grow, true, 'с ростом сопротивления падение дольше');
  assert.equal(out.heart.error, null);
  assert.ok(Array.isArray(out.heart.lab));
  assert.ok(out.heart.lab.length >= 2, 'риски проверены опытом');
  assert.equal(out.heart.lab.find((x) => x.item === 'assumption:fall')?.diverges, true);
  assert.equal(out.heart.lab.find((x) => x.item === 'assumption:single')?.diverges, null, 'одна среда не подтверждает и не снимает');
  assert.ok(out.heart.deferred >= 2, 'различие и непроверенное откладываются');
  if (out.pair !== null) {
    assert.equal(out.heart.lab.find((x) => x.item === 'assumption:same')?.diverges, false, 'равные среды не расходятся');
    assert.ok(out.heart.resolved >= 1, 'отсутствие различия снимает допущение');
  }
});

test('аналогия и абдукция: аналог из другой отрасли, перенос ролей и различающая проверка', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    require_once 'Rita/brain/core/conscious/RitaAnalogyEngine.php';
    require_once 'Rita/brain/core/conscious/RitaAbduction.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $sess = 't5'; $owner = 'owner:test';
    $c = new RitaConsciousness($mem, null, null);
    $c->start($sess, $owner);
    $out = [];
    $an = new RitaAnalogyEngine($mem, new RitaWorld($mem, new RitaTrace()));

    // 1. Схемы и область процесса, аналоги только из других отраслей, порядок по сходству.
    $schemas = $an->schemas('proc:water_electrolysis');
    $ad = $an->analogues('proc:water_electrolysis', 4);
    $sorted = true;
    for ($i = 1; $i < count($ad); $i++) if ($ad[$i]['score'] > $ad[$i - 1]['score']) $sorted = false;
    $out['analogy'] = ['schemas' => count($schemas), 'domain' => $an->domainOf('proc:water_electrolysis'),
      'n' => count($ad), 'same_domain' => array_filter($ad, fn($a) => $a['domain'] === 'dom:science.chemistry') !== [],
      'sorted' => $sorted, 'shared' => $ad !== [] && ($ad[0]['shared'] ?? []) !== []];
    $out['text'] = $an->processOfText('электролиз воды');

    // 2. Абдукция: гипотезы-причины поломки и различающая проверка.
    $ab = new RitaAbduction($mem);
    $hy = $ab->causes('ev:part_breaks', 2);
    $test = $ab->discriminatingTest($hy);
    $out['abduction'] = ['n' => count($hy), 'first' => $hy[0] ?? null,
      'all_valid' => array_filter($hy, fn($h) => $h['depth'] >= 1 && $h['paths'] >= 1 && $h['score'] > 0) === $hy,
      'test' => $test];

    // 3. Круг: тупик «нет правила» даёт аналог в другой отрасли и кандидата во временной памяти.
    $imp = new RitaImpasseResolver($mem, null);
    $imp->raise($sess, 'no_operator', 'электролиз воды', []);
    $mem->exec('UPDATE rita_conscious_session SET next_tick = 0 WHERE id = ? AND owner_id = ?', [$sess, $owner]);
    $r = $c->heart->beat($sess, $owner);
    $out['heart'] = ['analogy' => $r['conscious2']['analogy'] ?? null,
      'candidates' => (int)$mem->value("SELECT COUNT(*) FROM rita_conscious_candidate WHERE session_id = ? AND kind = 'analogy'", [$sess]),
      'error' => $r['conscious2']['error'] ?? null];
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  assert.ok(out.analogy.schemas >= 3, 'у электролиза несколько универсальных схем');
  assert.equal(out.analogy.domain, 'dom:science.chemistry');
  assert.ok(out.analogy.n >= 2, 'аналоги найдены');
  assert.equal(out.analogy.same_domain, false, 'аналоги — из других отраслей');
  assert.equal(out.analogy.sorted, true, 'порядок по сходству');
  assert.equal(out.analogy.shared, true, 'у аналога есть общая схема');
  assert.equal(out.text, 'proc:water_electrolysis', 'процесс узнаётся по тексту');
  assert.ok(out.abduction.n >= 3, 'гипотезы-причины найдены');
  assert.equal(out.abduction.all_valid, true, 'у каждой гипотезы путь и опора');
  assert.notEqual(out.abduction.test, null, 'есть различающая проверка');
  assert.ok(typeof out.abduction.test.observe === 'string');
  assert.ok(out.abduction.test.split[1] >= 2);
  assert.equal(out.heart.error, null);
  assert.equal(out.heart.analogy.process, 'proc:water_electrolysis');
  assert.ok(out.heart.analogy.candidates.length >= 2);
  assert.ok(out.heart.candidates >= 1, 'кандидат-аналогия во временной памяти');
});

test('сцена выбирает шаг: в свободном круге двигается подцель, чья коалиция весомее', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $sess = 't6'; $owner = 'owner:test';
    $c = new RitaConsciousness($mem, null, null);
    $c->start($sess, $owner);
    $ws = new RitaGlobalWorkspace($mem, $sess, null);
    $imp = new RitaImpasseResolver($mem, null);

    // Две подцели: «А» набрала больше попыток, но внимание на «Б» — её только что назвал человек.
    $a = $imp->raise($sess, 'no_operator', 'нет правила А', []);
    $imp->raise($sess, 'no_operator', 'нет правила А', []);
    $imp->raise($sess, 'no_operator', 'нет правила А', []);
    $b = $imp->raise($sess, 'no_operator', 'нет правила Б', []);
    $ws->submit('impasse_alert', 'impasse:нет правила Б', ['cycle' => 1, 'blocks_goal' => true, 'novelty' => 0.9], [$b['id']], 1.0, 1);

    $mem->exec("UPDATE rita_conscious_session SET next_tick = 0 WHERE id = ? AND owner_id = ?", [$sess, $owner]);
    $r = $c->heart->beat($sess, $owner);
    $step = $r['conscious2']['subgoal_step'] ?? null;
    $rows = [];
    foreach ($mem->rows('SELECT subject_ref, attempts FROM rita_subgoal WHERE session_id = ? ORDER BY subject_ref', [$sess]) as $x) $rows[$x['subject_ref']] = (int)$x['attempts'];
    $out['pick'] = ['chosen' => $step['id'] ?? null, 'subject' => $step['id'] === $a['id'] ? 'А' : ($step['id'] === $b['id'] ? 'Б' : null), 'attempts' => $rows];
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  assert.equal(out.pick.subject, 'Б', 'двигается та подцель, что в фокусе внимания');
  assert.equal(out.pick.attempts['нет правила А'], 3, 'подцель вне внимания не тронута');
  assert.equal(out.pick.attempts['нет правила Б'], 2, 'подцель внимания получила попытку');
});

test('аукцион внимания: коалиции, цена оператора, рефрактерное затухание и журнал широковещания', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $sess = 't7'; $owner = 'owner:test';
    $c = new RitaConsciousness($mem, null, null);
    $c->start($sess, $owner);
    $out = [];
    $ws = new RitaGlobalWorkspace($mem, $sess, null);

    // 1. Две коалиции: цель человека весомее находки.
    $ws->submit('goal_active', 'goal:g', ['cycle' => 1, 'blocks_goal' => true], ['rita_wm:g'], 1.0, 1);
    $ws->submit('insight', 'ins', ['cycle' => 1, 'novelty' => 1.0], ['rita_analogy:x'], 0.0, 1);
    $out['subs'] = $ws->subscribers();
    $out['order'] = array_column($ws->focus(), 'item_id');

    // 2. Аукцион: только заявки победившей коалиции, готовые и в пределах цены; побеждает самый дешёвый.
    $au = $ws->auction(10, [
      ['item_id' => 'goal:g', 'module' => 'slow', 'operator' => 'repair', 'cost' => 5],
      ['item_id' => 'goal:g', 'module' => 'fast', 'operator' => 'advance_goal', 'cost' => 1],
      ['item_id' => 'goal:g', 'module' => 'costly', 'operator' => 'rebuild', 'cost' => 99],
      ['item_id' => 'goal:g', 'module' => 'blocked', 'operator' => 'none', 'cost' => 0, 'ready' => false],
      ['item_id' => 'ins', 'module' => 'foreign', 'operator' => 'analogy', 'cost' => 0],
    ]);
    $out['auction'] = ['winner' => $au['winner']['item_id'], 'module' => $au['module'],
      'operator' => $au['operator'], 'cost' => $au['cost'], 'bids' => count($au['bids'])];

    // 3. Рефрактерный период: после stall_ticks вес застрявшей коалиции режется множителем.
    $s2 = $ws->score('goal_active', 0.0, ['blocks_goal' => true], 2);
    $s3 = $ws->score('goal_active', 0.0, ['blocks_goal' => true], 3);
    $out['refractory'] = ['before' => $s2, 'after' => $s3, 'ratio' => $s2 > 0 ? round($s3 / $s2, 3) : null];

    // 4. Широковещание: фокус записан в журнал, заявки и услышанные порты сохранены.
    $b = $ws->broadcast(11, [['item_id' => 'goal:g', 'module' => 'core', 'operator' => 'advance_goal', 'cost' => 1]], new RitaPorts($mem));
    $last = $ws->lastBroadcast(1)[0];
    $out['broadcast'] = ['item' => $b['winner']['item_id'], 'cycle' => $b['cycle'],
      'journal' => $last['cycle'], 'operator' => $last['operator'], 'cost' => $last['cost'],
      'heard' => count($last['heard']), 'rows' => (int)$mem->value('SELECT COUNT(*) FROM rita_gw_broadcast WHERE session_id = ?', [$sess])];

    // 5. Живой круг: главная коалиция широковещается из сердца, статус показывает журнал.
    $mem->exec("UPDATE rita_conscious_session SET next_tick = 0 WHERE id = ? AND owner_id = ?", [$sess, $owner]);
    $r = $c->heart->beat($sess, $owner);
    $out['cycle'] = ['kind' => $r['kind'], 'focus' => $r['conscious2']['broadcast']['item'] ?? null,
      'broadcast_kind' => $r['conscious2']['broadcast']['kind'] ?? null,
      'operator' => $r['conscious2']['broadcast']['operator'] ?? null,
      'error' => $r['conscious2']['broadcast']['error'] ?? null];
    $st = $c->status($sess, $owner);
    $out['status'] = ['broadcasts' => count($st['conscious2']['broadcasts'] ?? []), 'error' => $st['conscious2']['error'] ?? null];
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  assert.ok(out.subs.includes('eng.synth'), 'специалисты заданы данными rita_order');
  assert.equal(out.order[0], 'goal:g', 'прямой запрос человека впереди находки');
  assert.equal(out.auction.winner, 'goal:g');
  assert.equal(out.auction.module, 'fast', 'побеждает самый дешёвый готовый оператор');
  assert.equal(out.auction.operator, 'advance_goal');
  assert.equal(out.auction.cost, 1);
  assert.equal(out.auction.bids, 4, 'заявки чужих коалиций и непригодные отброшены');
  assert.ok(out.refractory.ratio < 0.6 && out.refractory.ratio > 0.2, 'застрявшая коалиция теряет вес вдвое');
  assert.equal(out.broadcast.item, 'goal:g');
  assert.equal(out.broadcast.journal, 11);
  assert.equal(out.broadcast.operator, 'advance_goal');
  assert.equal(out.broadcast.cost, 1);
  assert.ok(out.broadcast.heard >= 1, 'подписчики портов услышаны');
  assert.equal(out.broadcast.rows, 2, 'оба круга записаны в журнал');
  assert.ok(typeof out.cycle.kind === 'string' && out.cycle.kind !== '', 'круг сердца назвал свой вид');
  assert.equal(out.cycle.focus, 'goal:g');
  assert.equal(out.cycle.broadcast_kind, 'goal_active');
  assert.equal(out.cycle.operator, 'advance_goal', 'сердце само назначает оператора главной коалиции');
  assert.equal(out.cycle.error, null);
  assert.ok(out.status.broadcasts >= 2, 'статус отдаёт журнал широковещания');
  assert.equal(out.status.error, null);
});

test('chunking: успешный тупик сжимается в рецепт временной памяти, третий подтверждает, подтверждённый решает в один шаг', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $sess = 't8';
    $out = [];
    $imp = new RitaImpasseResolver($mem, null);

    // 1. Тупик → подцель → решение трижды: рецепт зреет и на третьем совпадении подтверждается.
    $grow = [];
    for ($i = 0; $i < 3; $i++) {
      $imp->raise($sess, 'execution_failure', 'прогиб стрелы', []);
      $imp->resolve($sess, 'прогиб стрелы', ['operator' => 'repair_l3', 'result' => 'fixed']);
      $r = $imp->recipe('execution_failure', 'прогиб стрелы');
      $grow[] = ['n' => $r['confirmations'], 'state' => $r['state']];
    }
    $out['grow'] = $grow;
    $rec = $imp->recipe('execution_failure', 'прогиб стрелы');
    $out['chain'] = ['kind' => $rec['chain']['condition']['impasse_kind'], 'subject' => $rec['chain']['condition']['subject'],
      'strategy' => $rec['chain']['operator'], 'resolution' => $rec['chain']['resolution']];

    // 2. Подтверждённый рецепт закрывает тот же тупик в один шаг, не открывая подцели.
    $again = $imp->raise($sess, 'execution_failure', 'прогиб стрелы', []);
    $out['reuse'] = ['state' => $again['state'], 'reused' => $again['reused'] ?? false,
      'has_recipe' => isset($again['outcome']['from_recipe']), 'operator' => $again['outcome']['operator'] ?? null];
    $out['open_after_reuse'] = count($imp->open($sess));

    // 3. Чужой вид тупика на том же предмете не подхватывает рецепт: своя подцель.
    $out['distinct'] = $imp->recipe('no_operator', 'прогиб стрелы') === null;
    $imp->raise($sess, 'no_operator', 'прогиб стрелы', []);
    $out['other_open'] = count($imp->open($sess));

    // 4. Обобщение по схеме: разные предметы одной ситуации делят один рецепт и переиспользуют его.
    foreach (['A', 'B', 'C'] as $tag)
      $imp->chunk($sess, ['impasse_kind' => 'operator_tie', 'subject_ref' => 'выбор материала ' . $tag, 'strategy' => 'lab_compare'],
        ['schema' => 'подбор опоры', 'operator' => 'lab_compare']);
    $shared = $imp->recipe('operator_tie', 'любой', 'подбор опоры');
    $out['shared'] = ['n' => $shared['confirmations'], 'state' => $shared['state'], 'subject' => $shared['subject_ref']];
    $re = $imp->raise($sess, 'operator_tie', 'выбор материала D', ['schema' => 'подбор опоры']);
    $out['shared_reuse'] = ['state' => $re['state'], 'has_recipe' => isset($re['outcome']['from_recipe'])];

    $out['total'] = count($imp->recipes(50));
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  assert.deepEqual(out.grow, [{ n: 1, state: 'candidate' }, { n: 2, state: 'candidate' }, { n: 3, state: 'confirmed' }],
    'рецепт подтверждается на третьем совпавшем разрешении');
  assert.equal(out.chain.kind, 'execution_failure');
  assert.equal(out.chain.subject, 'прогиб стрелы');
  assert.equal(out.chain.strategy, 'repair_then_retry', 'оператор цепочки — стратегия из данных');
  assert.equal(out.chain.resolution, 'repair_l3', 'в цепочке остаётся найденный оператор разрешения');
  assert.equal(out.reuse.state, 'resolved');
  assert.equal(out.reuse.reused, true);
  assert.equal(out.reuse.has_recipe, true, 'исход несёт ссылку на рецепт');
  assert.equal(out.reuse.operator, 'repair_l3', 'рецепт отдаёт найденный оператор разрешения');
  assert.equal(out.open_after_reuse, 0, 'подтверждённый рецепт не оставляет открытой подцели');
  assert.equal(out.distinct, true, 'рецепт привязан к виду тупика');
  assert.equal(out.other_open, 1, 'чужой тупик идёт обычным порядком');
  assert.equal(out.shared.n, 3);
  assert.equal(out.shared.state, 'confirmed');
  assert.equal(out.shared.subject, 'выбор материала C', 'в рецепте хранится последний подтвердивший предмет');
  assert.equal(out.shared_reuse.state, 'resolved');
  assert.equal(out.shared_reuse.has_recipe, true, 'рецепт по схеме обобщает разные предметы');
  assert.equal(out.total, 2, 'два разных тупика — два рецепта');
});

test('надсмысл: болтанка выбранного значения в журнале решений и глубина цепочки допущений без опоры на требование человека', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $sess = 't9';
    $out = [];
    $meta = new RitaMetaProject($mem, $sess, null);
    $da = new RitaDecisionAuthority($mem, $sess, null);

    // 1. Болтанка ремонта в журнале решений: выбранный диаметр вала ходит 250 ↔ 240 циклом длины 2.
    foreach ([250, 240, 250, 240] as $d)
      $da->record(['point' => 'диаметр вала', 'chosen' => $d], ['level' => 'A3', 'action' => 'act', 'risk' => 0.1]);
    $meta->observe(1);
    $open = $meta->open(30);
    $osc = null;
    foreach ($open as $f) if (str_starts_with($f['id'], 'oscillation:point:')) $osc = $f;
    $out['osc'] = ['found' => $osc !== null, 'kind' => $osc['kind'] ?? null, 'period' => $osc['payload']['period'] ?? null,
      'values' => $osc['payload']['values'] ?? null, 'id_has_point' => str_contains((string)($osc['id'] ?? ''), 'диаметр вала')];

    // 2. Ровный рост того же решения болтанкой не считается.
    foreach ([200, 210, 220, 230] as $d)
      $da->record(['point' => 'толщина стенки', 'chosen' => $d], ['level' => 'A3', 'action' => 'act', 'risk' => 0.1]);

    // 3. Глубина допущений: цепочка из пяти решений друг на друге, все на допущениях, без требования человека.
    $prev = $da->record(['point' => 'опора A', 'chosen' => 'сх1'], ['level' => 'A3', 'action' => 'act', 'risk' => 0.1], ['assumption:mu'], ['mu=0.4']);
    for ($i = 1; $i <= 4; $i++)
      $prev = $da->record(['point' => 'опора ' . $i, 'chosen' => 'сх' . ($i + 1)], ['level' => 'A3', 'action' => 'act', 'risk' => 0.1], ['decision:' . $prev], ['profile' . $i]);
    $meta->observe(2);
    $open = $meta->open(30);
    $chain = null; $steady = false;
    foreach ($open as $f) {
      if ($f['kind'] === 'unverified_chain_depth') $chain = $f;
      if ($f['kind'] === 'oscillation' && str_contains((string)$f['id'], 'толщина стенки')) $steady = true;
    }
    $out['chain'] = ['found' => $chain !== null, 'depth' => $chain['payload']['depth'] ?? null, 'seq' => $chain['payload']['seq'] ?? null,
      'subject' => $chain['subject'] ?? null, 'last_seq' => $prev];
    $out['steady_osc'] = $steady;

    // 4. Та же цепочка, но с опорой на требование человека, находкой не считается.
    $sess2 = 't9b';
    $meta2 = new RitaMetaProject($mem, $sess2, null);
    $da2 = new RitaDecisionAuthority($mem, $sess2, null);
    $prev2 = $da2->record(['point' => 'опора A', 'chosen' => 'сх1'], ['level' => 'A3', 'action' => 'act', 'risk' => 0.1], ['rita-spec/1'], ['mu=0.4']);
    for ($i = 1; $i <= 4; $i++)
      $prev2 = $da2->record(['point' => 'опора ' . $i, 'chosen' => 'сх' . ($i + 1)], ['level' => 'A3', 'action' => 'act', 'risk' => 0.1], ['decision:' . $prev2], ['profile' . $i]);
    $meta2->observe(1);
    $out['grounded'] = count(array_filter($meta2->open(30), fn($f) => $f['kind'] === 'unverified_chain_depth'));

    // 5. Решение убрано из работы (заменено новым) — цепочка распускается, находка закрывается.
    $da->supersede($prev, $prev + 1);
    $w = $meta->observe(3);
    $left = array_column($meta->open(30), 'id');
    $out['closed'] = ['resolved_has_chain' => in_array('chain:' . $prev, $w['resolved_ids'], true),
      'chain_gone' => !in_array('chain:' . $prev, $left, true)];
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  assert.equal(out.osc.found, true, 'цикл выбранного значения замечается');
  assert.equal(out.osc.kind, 'oscillation');
  assert.equal(out.osc.period, 2, 'наименьший период болтанки');
  assert.deepEqual(out.osc.values, ['250', '240', '250', '240'], 'ряд значений от старого к новому');
  assert.equal(out.osc.id_has_point, true, 'находка привязана к точке решения');
  assert.equal(out.steady_osc, false, 'ровный рост не болтанка');
  assert.equal(out.chain.found, true, 'длинная цепочка допущений замечается');
  assert.equal(out.chain.depth, 5, 'глубина цепочки по числу звеньев');
  assert.equal(out.chain.seq, out.chain.last_seq, 'находка на последнем звене');
  assert.equal(out.chain.subject, 'опора 4');
  assert.equal(out.grounded, 0, 'опора на требование человека снимает находку');
  assert.equal(out.closed.resolved_has_chain, true, 'выбывшее звено закрывает находку');
  assert.equal(out.closed.chain_gone, true);
});
