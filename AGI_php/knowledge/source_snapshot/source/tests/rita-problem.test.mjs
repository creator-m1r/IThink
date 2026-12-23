// Исследовательский конвейер (Rita/docs/36-RESEARCH.md) на реальном PHP и SQLite: постановка, путь по сети законов,
// исполнение ударами сердца, проверка, исследование, ответ из вопроса с пониманием области, рецепты, мерило.
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';

const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');
const skip = !hasPhp && 'нет php с pdo_sqlite';

const php = (body) => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-problem-'));
  try {
    const code = `require 'Rita/brain/core/RitaConsciousness.php';
      $m=RitaMemory::open(':memory:'); $m->deploy(); $now=1000; $clock=function() use (&$now) { return $now; };
      $c=new RitaConsciousness($m, $clock); $n=0;
      $solve=function($text) use ($c, &$n) { $s='r'.(++$n); $c->start($s,'user:1');
        try { $c->addGoal($s,'user:1',$text); } catch (InvalidArgumentException $e) { return ['question'=>$e->getMessage()]; }
        for ($i=0; $i<100; $i++) { $t=$c->tick($s,'user:1'); if ($t===null || $t['kind']!=='advance_goal') break; }
        $g=$c->status($s,'user:1')['goals'][0]; $by=[]; foreach ($g['steps'] as $st) $by[$st['op']][]=$st['result'];
        return ['state'=>$g['state'],'ops'=>array_column($g['steps'],'op'),'by'=>$by,'answer'=>$g['answer']]; };
      ${body}`;
    const r = spawnSync('php', ['-r', code], { encoding: 'utf8', env: { ...process.env, RITA_MEMORY_DIR: path.join(dir, 'memory') } });
    assert.equal(r.status, 0, r.stderr);
    return JSON.parse(r.stdout);
  } finally { rmSync(dir, { recursive: true, force: true }); }
};

test('сквозной путь: постановка → законы → проверка → исследование → ответ из вопроса с пониманием области', { skip, timeout: 120000 }, () => {
  const r = php(`echo json_encode($solve('Поезд прошёл 120 км за 2 часа, затем увеличил скорость на 20 %. За сколько он пройдёт ещё 180 км?'), JSON_UNESCAPED_UNICODE);`);
  assert.equal(r.state, 'done');
  assert.deepEqual(r.ops, ['model', 'law', 'law', 'law', 'verify', 'explore', 'answer']);
  assert.match(r.by.model[0].summary, /^Задача: найти время на втором этапе\. Дано: путь на первом этапе 120 км, время на первом этапе 2 часа/);
  assert.match(r.by.law[0].summary, /отсюда v = 120 км \/ 2 часа = 60 км\/ч/, 'звено по закону с подстановкой');
  assert.match(r.by.law[1].summary, /после «увеличил скорость на 20 %»: 72 км\/ч/, 'изменение между этапами');
  assert.match(r.by.law[2].summary, /из 72 км\/ч = 180 км \/ t находим t = 2,5 часа/, 'закон решён относительно терма справа');
  assert.equal(r.by.verify[0].checks.dims, true);
  assert.equal(r.by.verify[0].checks.substitution, true);
  assert.match(r.by.explore[0].summary, /ответ изменится так/);
  assert.match(r.answer, /^Он пройдёт ещё 180 км за 2,5 часа\./, 'вопрос переделан в ответ');
  assert.match(r.answer, /скорость на втором этапе — 72 километра в час/, 'промежуточная величина объясняет ответ');
  assert.match(r.answer, /Почему так: скорость показывает/, 'причина закона из картины мира');
  assert.match(r.answer, /Поезд — транспортное средство/, 'предмет задачи из картины мира');
});

test('неполное условие — вопрос о недостающем, противоречивое — гипотеза, избыточное — второй путь', { skip, timeout: 120000 }, () => {
  const r = php(`echo json_encode([
    'missing' => $solve('Велосипедист проехал 30 км. Сколько времени он был в пути?'),
    'both' => $solve('Площадь прямоугольника 30 см². Каков его периметр?'),
    'clash' => $solve('Тело массой 2 кг под действием силы 7 Н движется с ускорением 3 м/с². Какую работу совершит сила на пути 5 м?'),
    'twice' => $solve('Тело массой 2 кг прошло 10 м за 2 с, его кинетическая энергия 25 Дж. Какова скорость тела?'),
    'square' => $solve('Прямоугольник имеет длину 6 м, ширину 4 м и периметр 20 м. Какова его площадь?'),
  ], JSON_UNESCAPED_UNICODE);`);
  assert.match(r.missing.question, /^Чтобы найти время, не хватает: скорость\./);
  assert.match(r.both.question, /не хватает: длина и ширина/, 'не хватает двух — названы обе');
  assert.equal(r.clash.by.verify[0].status, 'hypothesis');
  assert.match(r.clash.by.verify[0].summary, /данные противоречат друг другу/);
  assert.match(r.clash.answer, /это гипотеза/);
  assert.equal(r.twice.by.verify[0].status, 'derived', 'два независимых закона дали одно');
  assert.match(r.twice.answer, /Скорость тела — 5 метров в секунду\..*проверен двумя независимыми путями/);
  assert.match(r.square.answer, /^Его площадь — 24 квадратных метра/, 'законы квадрата не применяются к прямоугольнику');
  assert.match(r.square.by.verify[0].summary, /избыточные данные согласованы/);
});

test('постановка с оглядкой на путь: роль числа без названия и искомое по единице — допущения', { skip, timeout: 120000 }, () => {
  const r = php(`echo json_encode([
    'role' => $solve('Сила 50 Н переместила ящик на 4 м. Какую работу совершила сила?'),
    'unit' => $solve('Сад прямоугольной формы длиной 30 м и шириной 20 м. Сколько метров забора нужно, чтобы обнести сад?'),
    'liters' => $solve('Аквариум длиной 50 см, шириной 30 см и высотой 40 см. Сколько литров воды в нём помещается?'),
  ], JSON_UNESCAPED_UNICODE);`);
  assert.match(r.role.answer, /200 джоулей/);
  assert.match(r.role.by.model[0].summary, /«4 м» — путь/);
  assert.match(r.unit.answer, /^100 метров забора нужно, чтобы обнести сад\./);
  assert.match(r.unit.by.model[0].summary, /искомое понято как периметр/);
  assert.match(r.liters.answer, /^60 литров воды в нём помещается\./);
});

test('обучение на решённом: проверенный путь — рецепт, три проверки — путь из опыта без поиска', { skip, timeout: 120000 }, () => {
  const r = php(`$t='Поезд прошёл 120 км за 2 часа. Какова его скорость?'; $states=[];
    for ($k=0; $k<3; $k++) { $solve($t); $states[]=$m->row('SELECT state, verified FROM rita_conscious_recipe'); }
    $fourth=$solve('Автобус прошёл 90 км за 3 часа. Какова его скорость?');
    $recipes=(int)$m->value('SELECT COUNT(*) FROM rita_conscious_recipe');
    echo json_encode(compact('states','fourth','recipes'), JSON_UNESCAPED_UNICODE);`);
  assert.deepEqual(r.states.map((s) => [s.state, Number(s.verified)]), [['candidate', 1], ['candidate', 2], ['confirmed', 3]]);
  assert.match(r.fourth.by.model[0].summary, /Путь из опыта: этот вид задачи решён и проверен 3 раз/);
  assert.match(r.fourth.answer, /^Его скорость — 30 километров в час/);
  assert.equal(r.recipes, 1, 'другие числа той же задачи — тот же рецепт');
});

test('мерило: основной и отложенный наборы решаются полностью', { skip, timeout: 300000 }, () => {
  for (const set of ['', '--set=held-out']) {
    const run = spawnSync('php', ['Rita/tools/problem-bench.php', '--json', ...(set ? [set] : [])], { encoding: 'utf8' });
    assert.equal(run.status, 0, run.stderr);
    const r = JSON.parse(run.stdout);
    assert.equal(r.ok, r.total, set + ': ' + r.rows.filter((x) => !x.ok).map((x) => `${x.id}: ${x.why}`).join('; '));
  }
});
