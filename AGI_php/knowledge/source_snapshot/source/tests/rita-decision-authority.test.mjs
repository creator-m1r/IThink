import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function runPhp(code) {
  const memDir = path.join(os.tmpdir(), `rita-dec-auth-${process.pid}-${Date.now()}`);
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

test('полномочия A0..A4, риск и цена информации: таблица, EVI_lab, маршрут, журнал и живой вход', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $sess = 'd1';
    $da = new RitaDecisionAuthority($mem, $sess, null);
    $out = [];

    // 0. Данные рода неопределённости и правил полномочий развёрнуты из базы знаний.
    $out['tables'] = ['uncertainty' => (int)$mem->value('SELECT COUNT(*) FROM rita_uncertainty_rule'),
      'auth_rules' => count($da->rules())];

    // 1. Уровень по признакам: безопасность → A0, внешние границы → A1, схема → A2, выбор → A3, ряд → A4.
    $levels = [];
    foreach ([['safety' => true], ['touches_external' => true], ['reversibility' => 'low'],
      ['reversibility' => 'medium', 'norm' => 'tradeoff'], ['reversibility' => 'high', 'norm' => 'strict_law']] as $d)
      $levels[] = $da->classify($d)['level'];
    $out['levels'] = $levels;

    // 2. Ожидаемая потеря от немедленного выбора: точные числа, пустой и одиночный случай.
    $out['risk'] = ['pair' => $da->risk([['p' => 0.5, 'loss' => 10], ['p' => 0.5, 'loss' => 2]]),
      'empty' => $da->risk([]), 'single' => $da->risk([['p' => 1, 'loss' => 5]])];

    // 3. Род неопределённости: физику и расчёт разрешает опыт, цель заказчика — человек.
    $out['unc'] = ['phys' => $da->uncertainty('physical'), 'goal' => $da->uncertainty('goal'),
      'comp' => $da->uncertainty('computational'), 'unknown' => $da->uncertainty('nonsense')];

    // 4. Цена информации: надёжность опыта × полная ценность сведения, минус цена опыта.
    $out['evi'] = ['default' => $da->eviLab([['p' => 0.5, 'loss' => 10], ['p' => 0.5, 'loss' => 2]]),
      'weak' => $da->eviLab([['p' => 0.5, 'loss' => 10], ['p' => 0.5, 'loss' => 2]], ['reliability' => 0.1])];

    // 5. Маршрут решения: стоп / спросить / опыт / действовать.
    $high = [['p' => 0.5, 'loss' => 40], ['p' => 0.5, 'loss' => 0]];   // риск 20
    $low  = [['p' => 0.95, 'loss' => 0], ['p' => 0.05, 'loss' => 4]];  // риск 0,2
    $out['choose'] = [
      'a0' => $da->choose(['safety' => true]),
      'a1' => $da->choose(['touches_external' => true]),
      'a2phys' => $da->choose(['reversibility' => 'low', 'outcomes' => $high]),
      'a2goal' => $da->choose(['reversibility' => 'low', 'uncertainty' => 'goal', 'outcomes' => $high]),
      'a2goal_low' => $da->choose(['reversibility' => 'low', 'uncertainty' => 'goal', 'outcomes' => $low]),
      'a3phys_high_worth' => $da->choose(['reversibility' => 'medium', 'norm' => 'tradeoff', 'outcomes' => $high]),
      'a3phys_high_weak' => $da->choose(['reversibility' => 'medium', 'norm' => 'tradeoff', 'outcomes' => $high, 'probe' => ['reliability' => 0.01]]),
      'a3goal_high' => $da->choose(['reversibility' => 'medium', 'norm' => 'tradeoff', 'uncertainty' => 'goal', 'outcomes' => $high]),
      'a3low' => $da->choose(['reversibility' => 'medium', 'norm' => 'tradeoff', 'outcomes' => $low]),
      'a4' => $da->choose(['reversibility' => 'high', 'norm' => 'strict_law', 'outcomes' => $high]),
    ];

    // 6. Журнал: запись, условие пересмотра, замена без удаления.
    $ch = $da->choose(['point' => 'профиль', 'reversibility' => 'high', 'norm' => 'strict_law', 'outcomes' => $low]);
    $seq = $da->record(['point' => 'профиль', 'chosen' => '12Б1', 'rejected' => ['14Б1']], $ch,
      ['rita_eng_profile:prof:12b1'], ['mu=0.4'], [['param' => 'L', 'op' => '>', 'value' => 8.6]]);
    $rec = $da->recent(1)[0];
    $seq2 = $da->record(['point' => 'профиль', 'chosen' => '14Б1'], $ch, [], [], []);
    $da->supersede($seq, $seq2);
    $rows = $da->recent(2);
    $out['log'] = ['seq' => $seq, 'seq2' => $seq2, 'old' => $da->revisit($rec, ['L' => 8.0]),
      'new' => $da->revisit($rec, ['L' => 9.0]), 'superseded' => $rows[1]['superseded_by'] ?? null,
      'level' => $ch['level'], 'action' => $ch['action'], 'risk' => $ch['risk']];

    // 7. Настоящий вход: взвешивание решения в сеансе сознания с записью в журнал.
    $c = new RitaConsciousness($mem, null, null);
    $c->start('s1', 'owner:test');
    $w = $c->weighDecision('s1', 'owner:test', ['point' => 'материал', 'reversibility' => 'medium', 'norm' => 'tradeoff',
      'uncertainty' => 'physical', 'chosen' => '09Г2С', 'rejected' => ['Ст3сп'], 'outcomes' => $high,
      'invalidation' => [['param' => 'T_min', 'op' => '<', 'value' => -45]]]);
    $out['weigh'] = ['level' => $w['level'], 'action' => $w['action'], 'evi' => $w['evi_lab'],
      'uncertainty' => $w['uncertainty'], 'seq' => $w['seq']];
    $st = $c->status('s1', 'owner:test');
    $out['status_decisions'] = count($st['conscious2']['decisions'] ?? []);

    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  // 0. Данные
  assert.equal(out.tables.uncertainty, 3, 'три рода неопределённости из данных');
  assert.equal(out.tables.auth_rules, 6, 'шесть правил полномочий из данных');

  // 1. Уровни
  assert.deepEqual(out.levels, ['A0', 'A1', 'A2', 'A3', 'A4']);

  // 2. Риск
  assert.equal(out.risk.pair, 4.0, 'риск = 0,5·(10−2) + 0,5·(2−2)');
  assert.equal(out.risk.empty, 0);
  assert.equal(out.risk.single, 0, 'одна гипотеза — неопределённости нет');

  // 3. Род неопределённости
  assert.equal(out.unc.phys.resolves_by, 'lab');
  assert.equal(out.unc.comp.resolves_by, 'lab');
  assert.equal(out.unc.goal.resolves_by, 'human');
  assert.equal(out.unc.unknown.kind, 'physical', 'неизвестный род приводится к физике, а не спрашивает человека');

  // 4. Цена информации
  assert.equal(out.evi.default.evi, 3.4, '0,85 · 4,0');
  assert.equal(out.evi.default.cost, 0.5);
  assert.equal(out.evi.default.net, 2.9);
  assert.equal(out.evi.default.worthwhile, true);
  assert.equal(out.evi.weak.evi, 0.4, '0,1 · 4,0');
  assert.equal(out.evi.weak.net, -0.1);
  assert.equal(out.evi.weak.worthwhile, false, 'ненадёжный опыт не стоит своей цены');

  // 5. Маршрут
  assert.equal(out.choose.a0.action, 'block');
  assert.equal(out.choose.a1.action, 'ask');
  assert.equal(out.choose.a2phys.action, 'experiment', 'физическую схему Рита проверяет опытом сама');
  assert.equal(out.choose.a2goal.action, 'ask', 'целевая развилка с высоким риском выносится человеку');
  assert.equal(out.choose.a2goal_low.action, 'act', 'малый риск не повод спрашивать');
  assert.equal(out.choose.a3phys_high_worth.action, 'experiment', 'высокий риск физики решается опытом');
  assert.equal(out.choose.a3phys_high_weak.action, 'act', 'если опыт не окупается — действуем с протоколом');
  assert.equal(out.choose.a3goal_high.action, 'ask');
  assert.equal(out.choose.a3low.action, 'act');
  assert.equal(out.choose.a4.action, 'act', 'нормативный выбор не зависит от воли человека');
  assert.equal(out.choose.a4.risk, 20);

  // 6. Журнал
  assert.equal(out.log.seq, 1);
  assert.equal(out.log.seq2, 2);
  assert.equal(out.log.old, false);
  assert.equal(out.log.new, true, 'изменение входа поднимает решение на пересмотр');
  assert.equal(out.log.superseded, 2, 'прежнее решение помечено заменённым, но не удалено');
  assert.equal(out.log.level, 'A4');
  assert.equal(out.log.risk, 0.2);

  // 7. Настоящий вход
  assert.equal(out.weigh.level, 'A3');
  assert.equal(out.weigh.action, 'experiment');
  assert.equal(out.weigh.evi, 17.0, '0,85 · 20');
  assert.equal(out.weigh.uncertainty, 'physical');
  assert.equal(out.weigh.seq, 1);
  assert.ok(out.status_decisions >= 1, 'решение видно в состоянии сеанса');
});
