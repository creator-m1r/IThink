// Библиотека методов (Rita/ai-engineer/38 §3, f11-1-1, D-484m): метод — строка rita_method; выбор по предусловиям и цене,
// величины текста — RitaQuantity, расчёт — RitaExpression; и тот же расчёт через настоящий разговор (слой задач).
// Запуск: node --test Rita/tests/rita-method-library.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

const CASES = [
  ['Рассчитай диаметр вала при моменте 200 Н·м', 'shaft_torsion', 34.4, 'мм'],
  ['Рассчитай диаметр вала: мощность 5 кВт, 1450 об/мин', 'shaft_power', 18.9, 'мм'],
  ['Подбери двигатель для конвейера: сила тяги 2000 Н, скорость ленты 1,5 м/с', 'conveyor_power', 3.53, 'кВт'],
  ['Рассчитай мощность насоса: подача 20 м³/ч, напор 40 м', 'pump_power', 3.11, 'кВт'],
  ['Какой ток потребляет двигатель 5 кВт на 380 В?', 'motor_current_3ph', 10.2, 'А'],
  ['Сколько времени греть 3 литра воды чайником 2 кВт от 20 до 100 градусов?', 'heat_time', 9.31, 'мин'],
  ['Какое передаточное отношение нужно: двигатель 1450 об/мин, на выходе 60 об/мин?', 'gear_ratio', 24.2, ''],
  ['Рассчитай диаметр болта под нагрузку 20 кН', 'bolt_diameter', 16, 'мм'],
];

// Детерминирование (f11-1-2, D-485m): ответ модели о методе → формула → величины и константы → размерность → число.
const DET = [
  ['Рассчитай диаметр вала при моменте 200 Н·м', 'Используйте формулу: $d = \\sqrt{\\frac{16M}{\\pi [\\tau]}}$, где $d$ — диаметр вала, $M$ — крутящий момент, $[\\tau]$ — допустимое напряжение на кручение.', true, 34.4, 'мм', true],
  ['Рассчитай толщину стенки трубы при давлении 2 МПа и диаметре 100 мм', 'Толщина стенки: s = p·D / (2·[σ]), где p — внутреннее давление, D — диаметр трубы, [σ] — допускаемое напряжение.', true, 0.833, 'мм', false],
  ['Рассчитай время разгона автомобиля массой 1000 кг до скорости 20 м/с при силе тяги 2 кН', 'Второй закон Ньютона: $F = ma$. Ускорение $a = F / m$, где $F$ — сила тяги, $m$ — масса. Время разгона: $t = v / a$, где $v$ — конечная скорость.', true, 10, 'с', false],
  ['Рассчитай мощность привода: сила 2000 Н, скорость 2 м/с', 'Мощность P = F / v, где F — сила, v — скорость.', false, null, null, null],
];

function run() {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-method-'));
  try {
    const code = `putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off');
      require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem');
      $L = new RitaMethodLibrary($m);
      $out = ['count' => count($L->methods()), 'cases' => []];
      foreach (json_decode($argv[2], true) as $t) {
        $s = $L->select('engineering', '', $t);
        $r = $s['full'] ? $L->run($s['full']) : null;
        $out['cases'][] = ['id' => $s['full']['method']['id'] ?? null, 'value' => $r['value'] ?? null, 'unit' => $r['unit'] ?? null, 'check' => $r['check_ok'] ?? null,
          'need' => $s['partial'] ? array_column($s['partial']['need'], 'sym') : []];
      }
      $D = new RitaMethodDeterminize($m);
      $det = [];
      foreach (json_decode($argv[3], true) as [$task, $model]) { $r = $D->run($model, $task); $det[] = ['ok' => $r['ok'], 'reason' => $r['reason'] ?? null, 'value' => $r['value'] ?? null, 'unit' => $r['unit'] ?? null, 'repaired' => $r['repaired'] ?? null, 'f' => $r['formula_ru'] ?? null]; }
      $out['det'] = $det;
      $think = new RitaThink($m);
      $out['talk'] = $think->think('mt', 'Рассчитай диаметр вала при моменте 200 Н·м')['reply'];
      $out['spider'] = $think->think('mt2', 'Сколько ног у паука?')['reply'];
      echo json_encode($out, JSON_UNESCAPED_UNICODE);`;
    const texts = [...CASES.map((c) => c[0]), 'Рассчитай диаметр вала'];
    return JSON.parse(execFileSync('php', ['-d', 'memory_limit=2048M', '-r', code, dir, JSON.stringify(texts), JSON.stringify(DET.map((d) => [d[0], d[1]]))], { cwd: ROOT, encoding: 'utf8', maxBuffer: 32 << 20 }));
  } finally { rmSync(dir, { recursive: true, force: true }); }
}

test('библиотека методов: выбор, расчёт, проверка, недостающее, разговор', { skip: !hasPhp }, () => {
  const out = run();
  assert.ok(out.count >= 20, `методов в библиотеке ${out.count}, нужно не меньше 20`);
  CASES.forEach(([text, id, value, unit], i) => {
    const c = out.cases[i];
    assert.equal(c.id, id, `${text}: выбран ${c.id}`);
    assert.ok(Math.abs(c.value - value) / value < 0.02, `${text}: ${c.value} вместо ${value}`);
    assert.equal(c.unit, unit);
    assert.equal(c.check, true, `${text}: проверка диапазона`);
  });
  const partial = out.cases[CASES.length];
  assert.equal(partial.id, null);
  assert.deepEqual(partial.need, ['T'], 'без данных — известно, чего не хватает: крутящего момента');
  DET.forEach(([task, , ok, value, unit, repaired], i) => {
    const d = out.det[i];
    assert.equal(d.ok, ok, `${task}: детерминирование ${d.ok ? 'прошло' : 'отклонено (' + d.reason + ')'}`);
    if (!ok) { assert.equal(d.reason, 'dims', 'неверная размерность — отказ'); return; }
    assert.ok(Math.abs(d.value - value) / value < 0.02, `${task}: ${d.value} вместо ${value}`);
    assert.equal(d.unit, unit);
    assert.equal(d.repaired, repaired, `${task}: исправление показателя по размерности`);
  });
  assert.match(out.talk, /34,4 мм/, 'разговор: расчёт по методу с результатом');
  assert.match(out.talk, /Допущения/, 'разговор: допущения названы честно');
  assert.match(out.spider, /8/, 'обычный вопрос слой задач не перехватывает');
});
