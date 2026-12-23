<?php
declare(strict_types=1);

/**
 * Словарь Риты для внешнего поставщика знаний (D-675m): понятия картины мира, виды связей, области, единицы — только
 * записи базы знаний (status = 'kb'), без выученного в разговорах и памяти машины. Поставщик (параллельный проект
 * MIR_Text_Determinism) пишет находки в словах Риты: id понятия, вид связи, область. Выгрузка детерминирована:
 * порядок по id, JSON без пробелов, манифест с SHA-256 каждого файла.
 *
 *   php Rita/tools/vocab-export.php --out=<папка> [--db=Rita/var/brain.sqlite]
 */

require __DIR__ . '/../brain/core/think/RitaThink.php';

$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__, 2);
$out = (string)($opt['out'] ?? '');
if ($out === '') { fwrite(STDERR, "usage: php Rita/tools/vocab-export.php --out=<dir> [--db=<brain.sqlite>]\n"); exit(2); }
$mem = RitaMemory::open((string)($opt['db'] ?? $root . '/Rita/var/brain.sqlite'));
@mkdir($out, 0777, true);

$json = fn($v) => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
$files = [];
$write = function (string $name, string $body) use ($out, &$files): void {
    file_put_contents("$out/$name", $body);
    $files[$name] = ['sha256' => hash('sha256', $body), 'bytes' => strlen($body)];
};

// Понятия базы знаний: имя (признаки, главное слово, хвост), класс, роды, области, первая суть.
$genus = []; $doms = []; $ess = [];
foreach ($mem->rows("SELECT subj, obj FROM rita_relation WHERE rel = 'is_a' AND status = 'kb' ORDER BY subj, n, obj") as $r) $genus[$r['subj']][] = $r['obj'];
foreach ($mem->rows('SELECT concept, domain FROM rita_domain_member ORDER BY concept, domain') as $r) $doms[$r['concept']][] = $r['domain'];
foreach ($mem->rows("SELECT concept, note_ru FROM rita_essence WHERE kind = 'essential' AND n = 1 ORDER BY concept") as $r) $ess[$r['concept']] ??= mb_substr((string)$r['note_ru'], 0, 300);
$lines = [];
foreach ($mem->rows("SELECT id, class, head, mods, tail FROM rita_concept WHERE status = 'kb' ORDER BY id") as $c) {
    $id = (string)$c['id'];
    $lines[] = $json(['id' => $id, 'class' => (string)$c['class'], 'head' => (string)$c['head'], 'mods' => (string)$c['mods'], 'tail' => (string)$c['tail'],
        'genus' => array_values(array_unique($genus[$id] ?? [])), 'domains' => $doms[$id] ?? [], 'essence' => $ess[$id] ?? '']);
}
$write('concepts.jsonl', implode("\n", $lines) . "\n");

// Виды связей: id, название, наследуется ли по роду, транзитивна ли.
$rels = array_map(fn($r) => ['id' => (string)$r['id'], 'title_ru' => (string)$r['title_ru'], 'inherit' => (int)$r['inherit'], 'transitive' => (int)$r['transitive'], 'note_ru' => (string)$r['note_ru']],
    $mem->rows('SELECT id, title_ru, inherit, transitive, note_ru FROM rita_rel_type ORDER BY ord, id'));
$write('relations.json', $json($rels) . "\n");

// Области: дерево (путь), понятие области и его имя.
$heads = array_column($mem->rows('SELECT id, head, mods FROM rita_concept'), null, 'id');
$domains = array_map(fn($r) => ['id' => (string)$r['id'], 'parent' => (string)($r['parent'] ?? ''), 'path' => (string)$r['path'], 'concept' => (string)($r['concept'] ?? ''),
    'name' => trim((string)($heads[$r['concept'] ?? '']['mods'] ?? '') . ' ' . (string)($heads[$r['concept'] ?? '']['head'] ?? ''))],
    $mem->rows('SELECT id, parent, path, concept FROM rita_domain ORDER BY path, id'));
$write('domains.json', $json($domains) . "\n");

// Единицы измерения: форма → основная единица и множители.
$units = array_map(fn($r) => ['form' => (string)$r['form'], 'base' => (string)$r['base'], 'num' => (string)$r['num'], 'den' => (string)$r['den']],
    $mem->rows('SELECT form, base, num, den FROM rita_si_unit ORDER BY form'));
$write('units.json', $json($units) . "\n");

$commit = trim((string)@shell_exec('git -C ' . escapeshellarg($root) . ' rev-parse --short HEAD 2>/dev/null'));
$manifest = ['schema' => 'rita-vocab/1', 'source_commit' => $commit, 'kb_hash' => (string)$mem->value("SELECT v FROM rita_meta WHERE k = 'brain_kb_hash'"),
    'counts' => ['concepts' => count($lines), 'relations' => count($rels), 'domains' => count($domains), 'units' => count($units)], 'files' => $files];
file_put_contents("$out/manifest.json", json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "\n");
printf("rita-vocab/1: concepts=%d relations=%d domains=%d units=%d -> %s\n", count($lines), count($rels), count($domains), count($units), $out);
