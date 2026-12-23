<?php
declare(strict_types=1);
/**
 * Цепочка «опыт → веса → алгоритм из блоков → правила → сверка с правилами людей» (RitaRuleChain, Rita/docs/54-WEIGHTS-TO-RULES.md).
 *   php Rita/tools/chain.php [--rels=has_part,used_for,made_of,can] [--limit=300] [--json] [--nodoubts] [--mode=research --deviation=0.3 --variants=5]
 * Противоречия правилам людей пишутся в Rita/kb/world/doubts/chain.sql (база сомнений).
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '4096M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$db = (string)($opt['db'] ?? $root . '/var/chain/brain.sqlite');
@mkdir(dirname($db), 0777, true);
$mem = RitaMemory::open($db);
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-chain-empty', $root . '/lex');
$w = new RitaWorld($mem, new RitaTrace());
$rels = explode(',', (string)($opt['rels'] ?? 'has_part,used_for,made_of,can'));
$p = new RitaPredict($mem, $w, new RitaVector($mem, $w));
$p->setValid(true);   // три части мерила: учебная, проверочная, отложенная (L-48)
$p->load($rels);
$chain = new RitaRuleChain($mem, $p);
if (isset($opt['limit'])) $chain->set('limit', (string)$opt['limit']);
// Режим весов на прогон (иначе — настройка человека rita_mode): --mode=research --deviation=0.3
foreach (['mode', 'deviation', 'variants', 'tolerance'] as $k) if (isset($opt[$k])) $chain->set("mode:{$k}", (string)$opt[$k]);
$rep = $chain->run($rels);
// Противоречия правилам людей — в базу сомнений (решает владелец; файл собирается прогоном, руками не править).
if (!isset($opt['nodoubts'])) {
    $q = fn($s) => "'" . str_replace("'", "''", (string)$s) . "'";
    $rows = [];
    foreach ($rep['match'] as $k => [$o, $h, $n]) if ($o === 'противоречит')
        $rows[] = '  (' . implode(', ', [$q('d:chain:' . $k), "'rule'", $q("правило людей {$h} ({$k}) не подтверждается данными Риты"), $q($n), "'kept'",
            $q("rita_rule_human {$h}; прогон {$rep['run']} (php Rita/tools/chain.php)"), $q('исключения — другой слой (виды с собственными умениями) или ошибки данных'), "'open'", 'NULL', "'r'", $q(date('Y-m-d')), "'world:doubts/chain'"]) . ')';
    file_put_contents($root . '/kb/world/doubts/chain.sql', "-- Противоречия своих правил правилам людей (собирается php Rita/tools/chain.php — руками не править).\nDELETE FROM rita_doubt WHERE source = 'world:doubts/chain';\n"
        . ($rows ? "REPLACE INTO rita_doubt (id, kind, subject, why, action, now_at, layer, status, decision, found_by, found_on, source) VALUES\n" . implode(",\n", $rows) . ";\n" : ''));
}
if (isset($opt['json'])) { echo json_encode($rep, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit(0); }
$pct = fn($x) => sprintf('%.1f %%', 100 * $x);
$br = fn(array $b) => match ($b[0]) { 'first' => "{$b[1]} ≥ {$b[2]}", 'agree' => "согласие {$b[1]}+{$b[2]}", 'sum' => 'сумма весов', 'ask' => 'спросить', default => $b[0] };
echo "Прогон {$rep['run']}\n";
foreach ($rep['rels'] as $rel => $r) {
    echo "\n== {$rel}\n  веса: " . implode(', ', array_map(fn($h, $v) => "{$h} {$v}", array_keys($r['weights']), $r['weights'])) . "  →  учебная {$pct($r['weights_train'])}, отложенная {$pct($r['weights_holdout'])}\n";
    echo '  важность (падение без гипотезы): ' . implode(', ', array_map(fn($h, $v) => "{$h} " . $pct($v), array_keys($r['importance']), $r['importance'])) . "\n";
    echo '  алгоритм: ' . implode(' → иначе ', array_map($br, $r['algorithm'])) . "\n";
    if ($i = $r['intuition'] ?? null) {
        $q = fn($a, $b) => $b > 0 ? $pct($a / $b) : '—';
        echo "  интуиция (внимание) и обоснование (правила): согласны {$i['agree'][0]} раз — интуиция права {$q($i['agree'][1], $i['agree'][0])}; расходятся {$i['disagree'][0]} — права интуиция {$q($i['disagree'][1], $i['disagree'][0])}, правила {$q($i['disagree'][2], $i['disagree'][0])}; правил нет {$i['only_intuition'][0]} — интуиция права {$q($i['only_intuition'][1], $i['only_intuition'][0])}\n";
    }
    foreach ($r['variants'] ?? [] as $i => $v) echo '  вариант ' . ($i + 1) . ': веса ' . implode(', ', array_map(fn($h, $x) => "{$h} {$x}", array_keys($v['weights']), $v['weights'])) . " — учебная {$pct($v['train'])}, отложенная {$pct($v['holdout'])}; алгоритм: " . implode(' → ', array_map($br, $v['branches'])) . "\n";
    echo "  алгоритм на отложенных {$pct($r['algo_holdout'])}; потеря против весов {$pct($r['loss'])} (чистый, без весов: {$pct($r['pure_loss'])}); соседей {$r['neighbors']}\n";
}
echo "\nСверка правил с правилами людей:\n";
$cnt = [];
foreach ($rep['match'] as $k => [$o, $h, $n]) { $cnt[$o] = ($cnt[$o] ?? 0) + 1; echo "  [{$o}] {$k}" . ($h ? " ({$h})" : '') . " — {$n}\n"; }
echo 'Итог сверки: ' . implode(', ', array_map(fn($k, $v) => "{$k} {$v}", array_keys($cnt), $cnt)) . "\n";
