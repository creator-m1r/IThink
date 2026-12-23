// Рита программирует по команде в разговоре (D-492m): «напиши функцию …» → навык программирования (порт code);
// расчётные методы библиотеки — функции с именами по смыслу и русским описанием; код в ответе не портит речь.
// Запуск: node --test Rita/tests/rita-code-talk.test.mjs
import { test } from 'node:test';
import { strict as assert } from 'node:assert';
import { execFileSync, spawnSync } from 'node:child_process';
import { mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..', '..');
const hasPhp = spawnSync('php', ['-m'], { encoding: 'utf8' }).stdout?.includes('pdo_sqlite');

test('Рита пишет код по команде', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-code-talk-'));
  try {
    const code = `putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off'); require 'Rita/brain/core/think/RitaThink.php';
      $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem'); $t = new RitaThink($m); $o = [];
      foreach (['Напиши функцию расчёта мощности насоса', 'Напиши функцию факториала на python', 'Сколько ног у паука?'] as $q) $o[] = $t->think('t' . count($o), $q);
      $o[] = (int)$m->value("SELECT COUNT(*) FROM rc_code_algo WHERE status = 'method'");
      echo json_encode(array_map(fn($r) => is_array($r) ? ['reply' => $r['reply'], 'query' => $r['query']] : $r, $o), JSON_UNESCAPED_UNICODE);`;
    const [pump, fact, spider, n] = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2048M', '-r', code, dir], { cwd: ROOT, encoding: 'utf8', maxBuffer: 32 << 20 }));
    assert.equal(pump.query, 'code');
    assert.match(pump.reply, /function pumpPower\(flowRate, head\)/, 'имя функции и параметров по смыслу');
    assert.match(pump.reply, /плотность воды 1000 кг\/м³/, 'допущение в единицах показа');
    assert.match(pump.reply, /\n  const density = 1000\.0;\n/, 'код цел: строки и числа не тронуты речью');
    assert.match(fact.reply, /def factorial\(n: int\) -> int:/, 'язык из команды');
    assert.match(fact.reply, /range\(2, n \+ 1\)/, 'цифры в коде не стали словами');
    assert.notEqual(spider.query, 'code', 'обычный вопрос не уходит в программирование');
    assert.ok(n >= 20, 'методы библиотеки перенесены в алгоритмы: ' + n);
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

// Шифр кода (D-493m): короткая запись → файл с именами по смыслу и тестами; правка, удаление, вопрос о структуре.
test('шифр кода: создать, править, спросить', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-cipher-'));
  try {
    const code = `putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off'); require 'Rita/brain/core/think/RitaThink.php';
      require_once 'Rita/brain/competences/code/src/RitaCodeCipher.php';
      $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem'); $c = new RitaCodeCipher(new RitaCode($m)); $o = [];
      foreach (json_decode($argv[2], true) as $x) { $r = $c->run($x, $argv[1] . '/out'); $o[] = ['ok' => $r['ok'], 'brief' => $r['brief'] ?? '', 'src' => $r['source'] ?? '', 'err' => $r['errors']]; }
      echo json_encode($o, JSON_UNESCAPED_UNICODE);`;
    const steps = ['@ geo.js\nF1 circle_area r = pi*r^2\nF2 ring_area R r = F1(R) - F1(r)\nT F1 2 = 12.566\nT F2 3 2 = 15.708',
      '@ geo.js\n-F2\nF3 square_area a = a^2\nT F3 3 = 9', '? geo.js', '@ geo.js\nT F3 3 = 10'];
    const [mk, edit, ask, bad] = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2048M', '-r', code, dir, JSON.stringify(steps)], { cwd: ROOT, encoding: 'utf8', maxBuffer: 32 << 20 }));
    assert.equal(mk.ok, true, JSON.stringify(mk.err));
    assert.match(mk.src, /\/\*\* Площадь круга\./, 'описание по смыслу имени из картины мира');
    assert.match(mk.src, /function ringArea\(outerRadius, radius\)/, 'имена параметров по смыслу символов');
    assert.match(mk.src, /return circleArea\(outerRadius\) - circleArea\(radius\);/, 'ссылка F1 → вызов функции');
    assert.equal(edit.ok, true); assert.doesNotMatch(edit.src, /ringArea/, '-F2 удалила функцию'); assert.match(edit.src, /function squareArea\(sideA\)/);
    assert.equal(ask.brief, 'geo.js: F1 circle_area(radius) ✓1; F3 square_area(side_a) ✓1', 'обратный шифр структуры');
    assert.equal(bad.ok, false); assert.match(bad.brief, /fail: F3 #2/, 'названо, какой тест упал');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('шифр кода: условие, свёртки списка, процедура с типами (L-312m)', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-cipher-rich-'));
  try {
    const code = `putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off'); require 'Rita/brain/core/think/RitaThink.php';
      require_once 'Rita/brain/competences/code/src/RitaCodeCipher.php';
      $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem'); $c = new RitaCodeCipher(new RitaCode($m)); $o = [];
      foreach (json_decode($argv[2], true) as $x) { $r = $c->run($x, $argv[1] . '/out'); $o[] = ['ok' => $r['ok'], 'brief' => $r['brief'] ?? '', 'src' => $r['source'] ?? '', 'err' => $r['errors']]; }
      echo json_encode($o, JSON_UNESCAPED_UNICODE);`;
    const steps = [
      '@ rich.py\nF1 keep e thr = if(e >= thr, 1, 0)\nF2 mid xs[] = sum(xs) / count(xs)\nF3 band xs[] = max(xs) - min(xs)\nF4 tier e thr lo = if(e >= thr, 2, if(e >= lo, 1, 0))\n'
        + 'F5 wins a:list b:list -> int\n  n = 0\n  for i in 0..a.len {\n  if a[i] > b[i] { n += 1 }\n  }\n  return n\n'
        + 'T F1 0.7 0.6 = 1\nT F1 0.5 0.6 = 0\nT F2 [1, 2, 3] = 2\nT F3 [4, 1, 9] = 8\nT F4 0.5 0.6 0.4 = 1\nT F5 [3, 1, 2] [1, 2, 0] = 2',
      '@ rich2.py\nF1 bad xs[] = sum(xs) +\nT F1 [1] = 1',
    ];
    const [rich, bad] = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2048M', '-r', code, dir, JSON.stringify(steps)], { cwd: ROOT, encoding: 'utf8', maxBuffer: 32 << 20 }));
    assert.equal(rich.ok, true, JSON.stringify(rich.err));
    assert.match(rich.src, /def keep\(expectation: float, threshold: float\)[\s\S]*?if expectation >= threshold:\n\s+return 1\.0\n\s+else:\n\s+return 0\.0/, 'условие на вершине — ветвление, символы по смыслу');
    assert.match(rich.src, /for v1 in values:\n\s+acc1 \+= v1\n\s+return acc1 \/ len\(values\)/, 'свёртка — цикл перед return');
    assert.match(rich.src, /def wins\(\w+: list\[float\], \w+: list\[float\]\) -> int:/, 'процедура с типами входов и итога');
    assert.match(rich.brief, /F5 wins\(\w+, \w+\) ✓1 \| ok/, 'обратный шифр без типов');
    assert.equal(bad.ok, false, 'оборванная формула не принимается');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});

test('шифр кода: порт Риты и учитель в процедуре PHP (D-507m)', { skip: !hasPhp }, () => {
  const dir = mkdtempSync(path.join(tmpdir(), 'rita-cipher-link-'));
  try {
    const code = `putenv('RITA_AUTOSYNC=off'); putenv('RITA_NET=off'); require 'Rita/brain/core/think/RitaThink.php';
      require_once 'Rita/brain/competences/code/src/RitaCodeCipher.php';
      $m = RitaMemory::open($argv[1] . '/b.sqlite'); $m->deploy(null, $argv[1] . '/mem'); $c = new RitaCodeCipher(new RitaCode($m)); $o = [];
      foreach (json_decode($argv[2], true) as $x) { $r = $c->run($x, $argv[1] . '/out'); $o[] = ['ok' => $r['ok'], 'brief' => $r['brief'] ?? '', 'src' => $r['source'] ?? '', 'err' => $r['errors']]; }
      $o[] = is_file($argv[1] . '/out/rita_runtime.php');
      echo json_encode($o, JSON_UNESCAPED_UNICODE);`;
    const steps = [
      '@ link.php\nF1 solved q:str -> int\n  r = rita_port("solve", {text: q})\n  if r["ok"] { return 1 }\n  return 0\n'
        + 'F2 teacher q:str -> str\n  return ask_model("Ты учитель", q)\n'
        + 'T F1 "Машина ехала 2 часа со скоростью 80 км/ч. Какое расстояние она проехала?" = 1\nT F2 "привет" = ""',
      '@ link.py\nF1 solved q:str -> int\n  r = rita_port("solve", {text: q})\n  return 1\nT F1 "x" = 1',
    ];
    const env = { ...process.env, RITA_ROOT: ROOT, RITA_DB: path.join(dir, 'b.sqlite'), RITA_TEACHER_URL: 'http://127.0.0.1:9/v1', RITA_AUTOSYNC: 'off' };
    const [php, py, runtime] = JSON.parse(execFileSync('php', ['-d', 'memory_limit=2048M', '-r', code, dir, JSON.stringify(steps)], { cwd: ROOT, env, encoding: 'utf8', maxBuffer: 32 << 20 }));
    assert.equal(php.ok, true, JSON.stringify(php.err));
    assert.match(php.src, /ritaPort\('solve', \['text' => \$q\]\)/, 'вызов порта Риты');
    assert.match(php.src, /askModel\('Ты учитель', \$q\)/, 'вопрос учителю');
    assert.equal(runtime, true, 'опора лежит рядом с файлом');
    assert.equal(py.ok, false, 'порт Риты — только в PHP');
  } finally { rmSync(dir, { recursive: true, force: true }); }
});
