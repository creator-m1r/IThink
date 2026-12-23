<?php
declare(strict_types=1);
/**
 * Стороны явления (RitaAspect, Rita/docs/53-ASPECTS.md, D-275r).
 *   php Rita/tools/aspect.php --report [--layer=science.physics,science.chemistry] явления слоёв: стороны, доводы, род в ответе
 *   php Rita/tools/aspect.php --check [--source=world:cross/aspect] строки rita_aspect источника: понятие, термин, пример, полнота
 *   php Rita/tools/aspect.php --of=obj:electricity                  стороны одного понятия
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '2048M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$db = (string)($opt['db'] ?? $root . '/var/aspect/brain.sqlite');
@mkdir(dirname($db), 0777, true);
$mem = RitaMemory::open($db);
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-aspect-empty', $root . '/lex');
$w = new RitaWorld($mem, new RitaTrace());
$asp = new RitaAspect($mem, $w);
$cross = new RitaCross($mem, $w);
$name = fn(string $c) => trim(($w->concept($c)['mods'] ?? '') . ' ' . ($w->concept($c)['head'] ?? $c) . ' ' . preg_replace('/:[a-z_]+/', '', (string)($w->concept($c)['tail'] ?? '')));

if (isset($opt['of'])) {
    $c = (string)$opt['of'];
    foreach ($asp->of($c) as $a => $why) echo "  {$a} ({$asp->name($a)}): ", implode('; ', $why), "\n";
    echo "  род в ответе: ", $asp->shownGenus($c, (string)($w->genus($c) ?? '')), "\n";
    exit(0);
}

if (isset($opt['report'])) {
    $layer = (string)($opt['layer'] ?? '');
    $phen = array_column($mem->rows("SELECT id FROM rita_concept WHERE id LIKE 'obj:%' ORDER BY id"), 'id');
    $n = 0;
    foreach ($phen as $c) {
        $c = (string)$c;
        if (!$w->isa($c, 'obj:phenomenon') && !$w->isa($c, 'obj:process')) continue;
        if ($layer !== '' && array_filter(explode(',', $layer), fn($p) => str_starts_with($cross->layer($c), trim($p))) === []) continue;
        $n++;
        $a = $asp->of($c);
        $src = array_filter(array_merge(...array_values($a ?: [[]])), fn($x) => !str_starts_with($x, 'правило'));
        $g = (string)($w->genus($c) ?? '');
        $s = $asp->shownGenus($c, $g);
        printf("%s «%s» [%s] род %s%s; стороны: %s%s\n", $c, $name($c), $cross->layer($c), $g, $s !== $g ? " → в ответе {$s}" : '',
            $a === [] ? 'нет' : implode(', ', array_map(fn($k, $v) => "{$k} (" . implode('; ', $v) . ')', array_keys($a), $a)), $src === [] ? '  — без источника' : '');
    }
    echo "Явлений и процессов: {$n}\n";
    exit(0);
}

if (isset($opt['check'])) {
    $src = (string)($opt['source'] ?? '');
    $terms = array_column($mem->rows('SELECT id, kind FROM rita_aspect_term'), 'kind', 'id');
    $err = 0; $by = [];
    foreach ($mem->rows('SELECT concept, aspect, example, source FROM rita_aspect WHERE source LIKE ? ORDER BY concept', [$src . '%']) as $r) {
        $bad = [];
        if ($w->concept((string)$r['concept']) === null) $bad[] = 'нет понятия';
        if (!isset($terms[$r['aspect']])) $bad[] = "нет стороны {$r['aspect']} (rita_aspect_term)";
        $ex = trim((string)$r['example']);
        if (mb_strlen($ex) < 4) $bad[] = 'нет примера';
        if (preg_match('/[A-Za-z0-9]/', $ex)) $bad[] = 'в примере латиница или цифры';
        if ($bad) { $err++; echo "  ОШИБКА  {$r['concept']} {$r['aspect']}: ", implode(', ', $bad), "\n"; }
        $by[$r['concept']][$terms[$r['aspect']] ?? '?'] = true;
    }
    foreach ($by as $c => $k) if (!isset($k['essence']) || !isset($k['medium'])) { $err++; echo "  ОШИБКА  {$c}: нужна и сущность (asp:*), и хотя бы одна среда (env:*)\n"; }
    echo "Строк источника «{$src}»: понятий " . count($by) . ", ошибок {$err}\n";
    exit($err ? 1 : 0);
}
fwrite(STDERR, "нужен --report, --check или --of\n");
exit(2);
