<?php
declare(strict_types=1);

/**
 * Рассудочные операции сознания (Rita/docs/82-CONSCIOUS-V2.md, D-427m): структурная аналогия и абдукция.
 *
 *   php Rita/tools/conscious-ops.php analogy --process=proc:water_electrolysis [--limit=5] [--all-domains]
 *   php Rita/tools/conscious-ops.php transfer --from=proc:a --to=proc:b
 *   php Rita/tools/conscious-ops.php causes --effect=ev:part_breaks [--depth=3]
 *   php Rita/tools/conscious-ops.php explain --obs=ev:part_breaks,ev:crack_appears [--depth=3]   — одна причина нескольких симптомов (D-470r)
 *
 * Только чтение картины мира: печатает гипотезы и аналоги, ничего не записывает.
 */
require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';
require_once dirname(__DIR__) . '/brain/core/conscious/RitaAnalogyEngine.php';
require_once dirname(__DIR__) . '/brain/core/conscious/RitaAbduction.php';

$args = array_slice($argv, 1);
$command = array_shift($args) ?? '';
$opt = ['process' => '', 'from' => '', 'to' => '', 'effect' => '', 'obs' => '', 'depth' => '3', 'limit' => '5', 'all-domains' => false];
foreach ($args as $a) {
    if ($a === '--all-domains') $opt['all-domains'] = true;
    elseif (str_starts_with($a, '--process=')) $opt['process'] = substr($a, 10);
    elseif (str_starts_with($a, '--from=')) $opt['from'] = substr($a, 7);
    elseif (str_starts_with($a, '--to=')) $opt['to'] = substr($a, 5);
    elseif (str_starts_with($a, '--effect=')) $opt['effect'] = substr($a, 9);
    elseif (str_starts_with($a, '--obs=')) $opt['obs'] = substr($a, 6);
    elseif (str_starts_with($a, '--depth=')) $opt['depth'] = substr($a, 8);
    elseif (str_starts_with($a, '--limit=')) $opt['limit'] = substr($a, 8);
    else { fwrite(STDERR, "Неизвестный аргумент: {$a}\n"); exit(2); }
}

try {
    if (!in_array($command, ['analogy', 'transfer', 'causes', 'explain'], true)) throw new InvalidArgumentException('Команда: analogy, transfer, causes или explain.');
    $mem = RitaMemory::open(null);
    $mem->deploy();
    $world = new RitaWorld($mem, new RitaTrace());
    if ($command === 'explain') {
        $obs = array_values(array_filter(array_map('trim', explode(',', $opt['obs']))));
        if ($obs === []) throw new InvalidArgumentException('Нужен --obs=ev:…,ev:…');
        $out = (new RitaAbduction($mem))->explain($obs, (int)$opt['depth']);
    } elseif ($command === 'causes') {
        if ($opt['effect'] === '') throw new InvalidArgumentException('Нужен --effect=ev:… или proc:…');
        $ab = new RitaAbduction($mem);
        $hypotheses = $ab->causes($opt['effect'], (int)$opt['depth']);
        $out = ['effect' => $opt['effect'], 'hypotheses' => $hypotheses, 'test' => $ab->discriminatingTest($hypotheses)];
    } elseif ($command === 'transfer') {
        if ($opt['from'] === '' || $opt['to'] === '') throw new InvalidArgumentException('Нужны --from= и --to=.');
        $an = new RitaAnalogyEngine($mem, $world);
        $out = ['from' => $opt['from'], 'to' => $opt['to'], 'roles' => $an->transfer($opt['from'], $opt['to'])];
    } else {
        if ($opt['process'] === '') throw new InvalidArgumentException('Нужен --process=proc:…');
        $an = new RitaAnalogyEngine($mem, $world);
        $out = ['process' => $opt['process'], 'schemas' => $an->schemas($opt['process']), 'domain' => $an->domainOf($opt['process']),
            'analogues' => $an->analogues($opt['process'], (int)$opt['limit'], !$opt['all-domains'])];
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), "\n";
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
