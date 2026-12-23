import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { rmSync } from 'node:fs';
import os from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-v'], { encoding: 'utf8' }).status === 0;

function runPhp(code) {
  const memDir = path.join(os.tmpdir(), `rita-self-${process.pid}-${Date.now()}`);
  try {
    const r = spawnSync('php', ['-d', 'memory_limit=1536M', '-r', code], {
      encoding: 'utf8', env: { ...process.env, RITA_AUTOSYNC: 'off', RITA_MEMORY_DIR: memDir }, timeout: 120000,
    });
    assert.equal(r.status, 0, r.stderr || r.stdout);
    return JSON.parse(r.stdout);
  } finally {
    rmSync(memDir, { recursive: true, force: true });
  }
}

test('самомодель: сила и слабость считаются по опыту, ответ в разговоре и в состоянии сеанса', { skip: !hasPhp }, () => {
  const out = runPhp(`
    require 'Rita/brain/core/RitaConsciousness.php';
    $mem = RitaMemory::open(':memory:');
    $mem->deploy(null, getenv('RITA_MEMORY_DIR'));
    $out = [];

    // 1. Опыта нет — честный отказ, а не выдуманная оценка.
    $empty = new RitaThink($mem);
    $out['empty'] = $empty->think('s0', 'В чём твоё слабое место?')['reply'];

    // 2. Опыт появился: решение уравнений идёт с первого раза, поиск лучшего уходит в отказ.
    $cal = new RitaSelfCalibration($mem, null);
    for ($i = 0; $i < 5; $i++) $cal->bump('task:solve', 'first_pass');
    for ($i = 0; $i < 4; $i++) $cal->bump('task:optimize', 'blocked');
    $model = new RitaSelfModel($mem, null);
    $s = $model->summary();
    $out['model'] = ['strong' => $s['strong']['key_name'] ?? null, 'weak' => $s['weak']['key_name'] ?? null,
      'strong_rel' => $s['strong']['reliability'] ?? null, 'weak_rel' => $s['weak']['reliability'] ?? null,
      'keys' => $s['keys'], 'cases' => $s['cases'], 'vars' => $model->vars()];

    // 3. Разговор: ответ из чисел, а не определение слова «место».
    $think = new RitaThink($mem);
    $out['weak'] = $think->think('s1', 'В чём твоё слабое место?')['reply'];
    $out['strong'] = $think->think('s1', 'В чём ты сильна?')['reply'];
    $out['limits'] = $think->think('s1', 'В чём твои ограничения?')['reply'];

    // 4. Живой круг: калибровка пополняется и по классу задачи, и по целиком.
    $c = new RitaConsciousness($mem, null, null);
    $c->start('s2', 'owner:test');
    $c->addGoal('s2', 'owner:test', 'реши x^2 - 4 = 0');
    $c->heart->beat('s2', 'owner:test');
    $out['bump'] = ['task' => (int)$mem->value("SELECT COUNT(*) FROM rita_self_calibration WHERE key_name LIKE 'task:%'"),
      'goal' => (int)$mem->value("SELECT COUNT(*) FROM rita_self_calibration WHERE key_name = 'goal'")];
    $st = $c->status('s2', 'owner:test');
    $out['status'] = ['keys' => $st['conscious2']['self_model']['keys'] ?? null, 'error' => $st['conscious2']['error'] ?? null];
    echo json_encode($out, JSON_UNESCAPED_UNICODE);
  `);

  // 1. Без опыта — честное «мало данных», и это не определение слова «место».
  assert.match(out.empty, /Опыта для честной оценки пока мало/);
  assert.doesNotMatch(out.empty, /часть пространства/);

  // 2. Модель считает силу и слабость по исходам.
  assert.equal(out.model.strong, 'task:solve');
  assert.equal(out.model.weak, 'task:optimize');
  assert.ok(out.model.strong_rel > out.model.weak_rel);
  assert.equal(out.model.keys, 2);
  assert.equal(out.model.cases, 9);
  assert.equal(out.model.vars.strong, 'решение уравнений');
  assert.equal(out.model.vars.weak, 'поиск лучшего значения');

  // 3. Ответ в разговоре — числами и словами класса задачи.
  assert.match(out.weak, /^Слабее всего у меня «поиск лучшего значения»/);
  assert.match(out.weak, /32 из 100/);
  assert.match(out.weak, /случаев: 4/);
  assert.match(out.strong, /^Сильнее всего у меня «решение уравнений»/);
  assert.match(out.strong, /91 из 100/);
  assert.match(out.limits, /^Слабее всего у меня/);
  assert.doesNotMatch(out.weak, /часть пространства/);

  // 4. Круг калибрует и задачу целиком, и её класс.
  assert.ok(out.bump.task >= 1);
  assert.ok(out.bump.goal >= 1);
  assert.ok(out.status.keys >= 1);
  assert.equal(out.status.error, null);
});
