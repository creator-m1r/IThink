<?php
declare(strict_types=1);

/**
 * Исследование состава (RitaCompose): база «в объёме» для научной работы, новых материалов и изделий.
 *
 *   php Rita/tools/compose.php --has=водород           — что содержит водород (по роду, глубине, слою)
 *   php Rita/tools/compose.php --compare=вода,метан    — общее и разное, где составы расходятся и встречаются
 *   php Rita/tools/compose.php --similar=сталь         — самые похожие по составу и чем отличаются
 *   --json, --db=путь.sqlite
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/language/understanding/RitaCompose.php';

$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$m = RitaMemory::open($opt['db'] ?? null);
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$w = new RitaWorld($m, new RitaTrace());
$c = new RitaCompose($m, $w);
$id = function (string $name) use ($w): string {
    $name = trim($name);
    if (str_contains($name, ':')) return $name;
    return $w->findByName($name, []) ?? $w->anyByHead($name) ?? throw new InvalidArgumentException("Нет понятия «{$name}»");
};
try {
    if (isset($opt['has'])) $r = $c->containing($id((string)$opt['has']));
    elseif (isset($opt['compare'])) { [$a, $b] = array_map($id, explode(',', (string)$opt['compare'], 2)); $r = $c->compare($a, $b); }
    elseif (isset($opt['similar'])) $r = $c->similar($id((string)$opt['similar']));
    else { fwrite(STDERR, "Нужно --has=, --compare=a,b или --similar=\n"); exit(1); }
} catch (InvalidArgumentException $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(1); }
if (isset($opt['json'])) { echo json_encode($r, JSON_UNESCAPED_UNICODE), "\n"; exit; }
if (isset($opt['has'])) {
    echo "Содержат «{$r['name']}»: {$r['total']}\n";
    foreach ($r['groups'] as $g) echo "  {$g['name']}: " . implode(', ', array_map(fn($i) => $i['name'] . ($i['depth'] > 1 ? ' (через ' . implode(' → ', array_slice($i['path'], 1, -1)) . ')' : ''), $g['items'])) . "\n";
} elseif (isset($opt['compare'])) {
    echo "«{$r['a']['name']}» и «{$r['b']['name']}»: сходство состава " . round($r['similarity'] * 100) . " %" . ($r['diverge_depth'] !== null ? ", расходятся на глубине {$r['diverge_depth']}" : ', состав одинаковый') . "\n";
    echo "  общее: " . (implode(', ', array_map(fn($x) => "{$x['name']} [{$x['layer']}]", $r['common'])) ?: '—') . "\n";
    echo "  только у «{$r['a']['name']}»: " . (implode(', ', array_column($r['only_a'], 'name')) ?: '—') . "\n";
    echo "  только у «{$r['b']['name']}»: " . (implode(', ', array_column($r['only_b'], 'name')) ?: '—') . "\n";
} else foreach ($r as $x) printf("  %-22s %3d %%  общее: %s; иное: %s\n", $x['name'], round($x['similarity'] * 100), implode(', ', $x['common']) ?: '—', implode(', ', array_slice($x['differ'], 0, 5)) ?: '—');
