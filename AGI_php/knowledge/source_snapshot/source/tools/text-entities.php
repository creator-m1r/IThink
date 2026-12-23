<?php
declare(strict_types=1);
/**
 * Рита читает текст и выдаёт сущности (Т6, Rita/docs/57-ENTITY-TRANSFORMER.md, раздел 9, D-291r): по предложениям —
 * сущности (понятие, как найдено, роль, признаки-свойства), действия и кто — что делает — с чем.
 *   php Rita/tools/text-entities.php "Текст." | --file=путь.txt [--json] [--limit=N предложений]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '2048M');
$opt = []; $args = [];
foreach (array_slice($argv, 1) as $a) { if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true; else $args[] = $a; }
$text = isset($opt['file']) ? (string)file_get_contents((string)$opt['file']) : implode(' ', $args);
if (trim($text) === '') { fwrite(STDERR, "Нужен текст или --file\n"); exit(2); }
if (isset($opt['limit'])) $text = implode(' ', array_slice(RitaTextEntities::sentences($text), 0, (int)$opt['limit']));
$m = RitaMemory::open((string)($opt['db'] ?? sys_get_temp_dir() . '/rita-text-coverage.sqlite'));
$m->deploy(null, sys_get_temp_dir() . '/rita-text-coverage-memory');
$r = (new RitaTextEntities($m))->read($text);
if (isset($opt['json'])) { echo json_encode($r, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n"; exit; }
$how = ['exact' => '=', 'context' => '≈', 'genus' => '⊂', 'kinds' => '∪', 'word' => '~', 'name' => '@', 'pointer' => '→', 'number' => '#', 'idiom' => '§', 'unknown' => '?'];
echo 'Область текста: ' . ($r['domain'] ?? '—') . "\n";
foreach ($r['sentences'] as $s) {
    echo "\n«{$s['text']}»\n";
    foreach ($s['entities'] ?? [] as $e) {
        $props = implode(', ', array_map(fn($p) => $p['word'] . ':' . $p['kind'] . ($p['id'] ? '→' . $p['id'] . (isset($p['pole']) && $p['pole'] ? ($p['pole'] > 0 ? '+' : '−') : '') : ''), $e['props']));
        printf("  %s %-28s %s%s%s%s\n", $how[$e['how']] ?? '?', trim(implode(' ', $e['mods']) . ' ' . $e['head']), (string)$e['id'],
            ($e['role'] ? "  роль {$e['role']}" : '') . (isset($e['ref']) ? "  ⇢ {$e['ref']}" : ''), $e['det'] ? '  опр. ' . implode(',', array_keys($e['det'])) : '', $props !== '' ? "  [{$props}]" : '');
    }
    foreach ($s['frames'] ?? [] as $f) printf("  ⇒ %s (%s%s): кто %s; что %s; при чём %s\n", $f['action'], $f['kind'], $f['id'] ? ' ' . $f['id'] : '', $f['subj'] ?? '—', implode(', ', $f['obj']) ?: '—', implode(', ', $f['obl']) ?: '—');
}
$st = $r['stats'];
$pc = fn($a, $b) => $b ? round(100 * $a / $b, 1) . ' %' : '—';
echo "\nСущности " . $pc($st['known'], $st['entities']) . " ({$st['entities']}), признаки " . $pc($st['props_known'], $st['props']) . " ({$st['props']}), действия " . $pc($st['actions_known'], $st['actions']) . " ({$st['actions']})\n";
