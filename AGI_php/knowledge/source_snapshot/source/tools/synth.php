<?php
declare(strict_types=1);

/**
 * Задачи из своих формул (D-591n): синтетические данные с проверкой — обучение без учителя и без сети.
 *
 *   php Rita/tools/synth.php                       — 5 задач на каждый вид из rita_synth_kind → Rita/bench/synth.json
 *   php Rita/tools/synth.php --per-kind=20 --seed=7
 *   php Rita/tools/synth.php --print               — показать, что получилось (первые 10)
 *
 * Как: шаблон вопроса и пределы значений — данные (99-bench.sql, rita_synth_kind); формула — данные (rita_formula);
 * числа берёт линейный конгруэнтный генератор с фиксированным зерном; ожидаемый ответ считает тот же разбор формулы.
 * Повтор с тем же зерном даёт те же задачи — прогон воспроизводим (Rita/docs/18-QUALITY.md, повторяемость).
 *
 * Набор попадает в split=hidden: Рита их не видела, ответ сверяется числом. Прогон:
 *   php Rita/tools/bench.php --split=hidden --extra=Rita/bench/synth.json
 */

putenv('RITA_AUTOSYNC=off');
putenv('RITA_NET=off');
$root = dirname(__DIR__, 2);
chdir($root);
require 'Rita/brain/infra/RitaMemory.php';
require 'Rita/tools/_text-grams.php';

$opt = ['per-kind' => 5, 'seed' => 1, 'out' => 'Rita/bench/synth.json', 'print' => false];
foreach (array_slice($argv, 1) as $a) {
    if ($a === '--print') $opt['print'] = true;
    elseif (str_starts_with($a, '--per-kind=')) $opt['per-kind'] = max(1, (int)substr($a, 11));
    elseif (str_starts_with($a, '--seed=')) $opt['seed'] = (int)substr($a, 7);
    elseif (str_starts_with($a, '--out=')) $opt['out'] = substr($a, 6);
}

/** Копия рабочей базы во временном каталоге: формулы и понятия читаются, но рабочая память не меняется. */
function benchTempDb(): string
{
    $src = 'Rita/var/brain.sqlite';
    if (!is_file($src)) throw new RuntimeException('нет базы: ' . $src);
    $dst = sys_get_temp_dir() . '/rita-synth-' . getmypid() . '-' . bin2hex(random_bytes(3)) . '.sqlite';
    if (!copy($src, $dst)) throw new RuntimeException('не скопировала базу');
    return $dst;
}

/** Линейный конгруэнтный генератор: одинаковое зерно — одинаковые задачи (без random_bytes, без времени). */
function lcg(int &$s): int { $s = (1103515245 * $s + 12345) & 0x7fffffff; return $s; }
function pick(int $lo, int $hi, int &$s): int { return $lo + lcg($s) % ($hi - $lo + 1); }

/** Разбор формулы: числа, имена (pi), + - * / ^ и скобки. Никакого eval — только объявленные знаки. */
function calc(string $expr, array $vars = []): float
{
    $src = str_replace([' ', ','], ['', '.'], $expr);
    $i = 0; $n = strlen($src);
    $peek = static fn(): string => $src[$GLOBALS['__i']] ?? '';
    $GLOBALS['__i'] = 0;
    $parseExpr = function () use (&$parseExpr, &$parseTerm, &$src, &$n): float {
        $v = $parseTerm();
        while (true) {
            $c = $src[$GLOBALS['__i']] ?? '';
            if ($c !== '+' && $c !== '-') return $v;
            $GLOBALS['__i']++;
            $r = $parseTerm();
            $v = $c === '+' ? $v + $r : $v - $r;
        }
    };
    $parseTerm = function () use (&$parseTerm, &$parsePow, &$src): float {
        $v = $parsePow();
        while (true) {
            $c = $src[$GLOBALS['__i']] ?? '';
            if ($c !== '*' && $c !== '/') return $v;
            $GLOBALS['__i']++;
            $r = $parsePow();
            $v = $c === '*' ? $v * $r : ($r == 0.0 ? throw new RuntimeException('деление на ноль') : $v / $r);
        }
    };
    $parsePow = function () use (&$parsePow, &$parseAtom, &$src): float {
        $v = $parseAtom();
        while (($src[$GLOBALS['__i']] ?? '') === '^') {
            $GLOBALS['__i']++;
            $v = $v ** $parseAtom();
        }
        return $v;
    };
    $parseAtom = function () use (&$parseExpr, &$src, &$n, $vars): float {
        $c = $src[$GLOBALS['__i']] ?? '';
        if ($c === '(') { $GLOBALS['__i']++; $v = $parseExpr(); if (($src[$GLOBALS['__i']] ?? '') !== ')') throw new RuntimeException('нет закрывающей скобки'); $GLOBALS['__i']++; return $v; }
        if ($c === '-') { $GLOBALS['__i']++; return -$GLOBALS['__parseAtomRef'](); }
        if (preg_match('~\G\d+(?:\.\d+)?~', $src, $m, 0, $GLOBALS['__i'])) { $GLOBALS['__i'] += strlen($m[0]); return (float)$m[0]; }
        if (preg_match('~\G[A-Za-z_][A-Za-z_0-9]*~', $src, $m, 0, $GLOBALS['__i'])) {
            $GLOBALS['__i'] += strlen($m[0]);
            if ($m[0] === 'pi') return M_PI;
            if (!array_key_exists($m[0], $vars)) throw new RuntimeException('нет значения ' . $m[0]);
            return (float)$vars[$m[0]];
        }
        throw new RuntimeException('не разобрала формулу: ' . $src);
    };
    $GLOBALS['__parseAtomRef'] = $parseAtom;
    $v = $parseExpr();
    if ($GLOBALS['__i'] !== $n) throw new RuntimeException('лишние знаки: ' . substr($src, $GLOBALS['__i']));
    return $v;
}

$mem = RitaMemory::open(benchTempDb());
$mem->pdo->exec((string)file_get_contents('Rita/kb/99-bench.sql'));
$kinds = $mem->rows('SELECT k.*, f.expr FROM rita_synth_kind k LEFT JOIN rita_formula f ON f.id = k.formula ORDER BY k.kind');
$seed = (int)$opt['seed'];
$cands = [];
$skipped = [];
foreach ($kinds as $k) {
    if (empty($k['expr'])) { $skipped[] = $k['kind'] . ': нет формулы ' . $k['formula']; continue; }
    $limits = (array)json_decode((string)$k['vars'], true);
    // Формула может быть уравнением («v = s/t»): считаем правую часть — она даёт искомую величину по входным.
    $expr = str_contains((string)$k['expr'], '=') ? trim(explode('=', (string)$k['expr'], 2)[1]) : (string)$k['expr'];
    // Готовим с запасом: часть задач отсеет деконтаминация (отбор данных, а не подгонка ответа).
    for ($j = 1; $j <= $opt['per-kind'] * 3; $j++) {
        $vals = [];
        foreach ($limits as $name => [$lo, $hi]) $vals[$name] = pick((int)$lo, (int)$hi, $seed);
        try { $value = calc($expr, $vals); }
        catch (Throwable $e) { $skipped[] = $k['kind'] . ': ' . $e->getMessage(); break; }
        $text = (string)$k['ask'];
        foreach ($vals as $name => $v) $text = str_replace('{' . $name . '}', (string)$v, $text);
        $num = rtrim(rtrim(number_format($value, 4, '.', ''), '0'), '.');
        $cands[] = [
            'id' => 'synth-' . $k['kind'] . '-' . $j,
            'kind' => (string)$k['kind'],
            'split' => 'hidden',
            'turns' => [$text],
            'expect' => '(?<![0-9])' . str_replace('.', '[.,]', $num) . '(?![0-9])',
            'source' => 'synth/' . $k['kind'],
            'note' => 'значения: ' . json_encode($vals, JSON_UNESCAPED_UNICODE),
            'value' => $num,
            'tol' => 0.01,
            'j' => $j,
        ];
    }
}

// Отбор: задача, чья формулировка уже есть в обучении, — не экзамен. Один проход по корпусу на всю партию.
$grams = [];
foreach ($cands as $i => $t) {
    $cands[$i]['gram'] = rita_shingles(rita_words(implode(' ', $t['turns'])));
    foreach ($cands[$i]['gram'] as $g) $grams[$g] = true;
}
$index = $grams ? rita_gram_index(rita_corpus_files(), $grams) : ['count' => [], 'where' => []];
$picked = [];
$dropped = 0;
foreach ($cands as $t) {
    $bad = false;
    foreach ($t['gram'] as $g) { $c = $index['count'][$g] ?? 0; if ($c > 0 && $c <= RITA_BOILER) { $bad = true; break; } }
    if ($bad) { $dropped++; continue; }
    $k = $t['kind'];
    if (count($picked[$k] ?? []) >= $opt['per-kind']) continue;
    unset($t['gram'], $t['j']);
    $picked[$k][] = $t;
}
$tasks = [];
foreach ($picked as $list) foreach ($list as $t) $tasks[] = $t;

$dir = dirname($opt['out']);
if (!is_dir($dir)) mkdir($dir, 0775, true);
file_put_contents($opt['out'], json_encode($tasks, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
printf("задач: %d → %s (зерно %d, по %d на вид; отсеяно как пересекающиеся с обучением: %d)\n", count($tasks), $opt['out'], $opt['seed'], $opt['per-kind'], $dropped);
foreach ($skipped as $s) echo "  пропуск: {$s}\n";
if ($opt['print']) foreach (array_slice($tasks, 0, 10) as $t) printf("  %s: %s → %s\n", $t['id'], $t['turns'][0], $t['value']);
