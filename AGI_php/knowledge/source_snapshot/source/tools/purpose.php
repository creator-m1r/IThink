<?php
declare(strict_types=1);

/**
 * Назначение с ролями — анализ и синтез для любой области (Rita/brain/reasoning/RitaPurpose.php, D-160).
 *
 *   php Rita/tools/purpose.php choose <род> --need="перевезти группу из 30 человек"   — виды рода по пригодности
 *   php Rita/tools/purpose.php synth <род> --need="…"                                  — гипотеза новой системы
 *   php Rita/tools/purpose.php compare <имя> -- <имя>                                  — разница назначений
 *   [--db=…] [--json]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';

$opt = []; $args = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/u', $a, $mm)) $opt[$mm[1]] = $mm[2] ?? true; else $args[] = $a;
$m = RitaMemory::open($opt['db'] ?? null);
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$t = new RitaTrace(); $w = new RitaWorld($m, $t); $word = new RitaWord($m);
$p = new RitaPurpose($m, $w);
$arch = new RitaArch($m, $w);
$parser = new RitaSentence($word, $m, $t, fn(string $l): bool => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
$find = function (string $q) use ($w, $parser): string {
    foreach ($parser->understand((new RitaPerceive())->units($q))['nps'] as $n) if (in_array($n['kind'], ['word', 'unknown'], true)) {
        $id = $w->findByName((string)$n['head'], array_values(array_filter(array_map(fn($x) => $x['lemma'] ?? null, $n['mods']))));
        if ($id !== null) return $id;
    }
    fwrite(STDERR, "Понятия «{$q}» нет в картине мира\n"); exit(1);
};
$need = function () use ($opt, $parser, $w): array {
    $sit = $parser->understand((new RitaPerceive())->units((string)($opt['need'] ?? '')));
    $ids = array_values(array_filter(array_map(fn($n) => $n['kind'] === 'word' ? $w->findByName((string)$n['head'], []) : null, $sit['nps'])));
    return (new RitaPurpose($GLOBALS['m'], $w))->requirements(array_values(array_filter(array_column($sit['readings'], 'lemma'), 'is_string')), $ids, $sit['nums']);
};
$cmd = array_shift($args) ?? 'choose';
switch ($cmd) {
    case 'choose':
        $g = $find(implode(' ', $args)); $req = $need();
        $out = $p->choose($g, $req);
        if (isset($opt['json'])) break;
        echo "Требования: " . json_encode($req, JSON_UNESCAPED_UNICODE) . "\n";
        foreach ($out as $c) echo sprintf("  %-22s %5.2f  %s%s\n", $arch->name($c['id']), $c['score'], implode('; ', array_map(fn($k, $v) => "{$k}: {$v}", array_keys($c['why']), $c['why'])), $c['missing'] ? '  | не хватает: ' . implode('; ', $c['missing']) : '');
        exit(0);
    case 'synth':
        $g = $find(implode(' ', $args)); $req = $need();
        $out = $p->synthesize($g, $req);
        if (isset($opt['json'])) break;
        if ($out === null) { echo "Ни у одного вида нет подходящего назначения\n"; exit(0); }
        echo "Основа: «{$arch->name($out['base'])}» — {$out['note']}\n";
        foreach ($out['borrow'] as $b) echo "  роль «{$b['role']}» — как у «{$arch->name($b['from'])}»: {$b['value']}\n";
        exit(0);
    case 'compare':
        $i = array_search('--', $args, true);
        $a = $find(implode(' ', array_slice($args, 0, $i))); $b = $find(implode(' ', array_slice($args, $i + 1)));
        $out = $p->compare($a, $b);
        if (isset($opt['json'])) break;
        foreach ($out as $d) echo "  {$d['title']}: «{$arch->name($a)}» — {$d['a']}, «{$arch->name($b)}» — {$d['b']}\n";
        exit(0);
}
echo json_encode($out, JSON_UNESCAPED_UNICODE), "\n";
