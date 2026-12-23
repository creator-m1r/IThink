<?php
declare(strict_types=1);

/**
 * Самоизученное Риты (Rita/brain/knowledge/world/RitaSelf.php): что Рита записала себе сама из книг, уроков и разговоров,
 * где это в картине мира и откуда; утвердить или извлечь.
 *
 *   php Rita/tools/self-knowledge.php [--db=Rita/var/lab/brain.sqlite] [--json] [--origin=книга|урок|разговор]
 *   php Rita/tools/self-knowledge.php approve <id> [<id> …] [--by=имя]
 *   php Rita/tools/self-knowledge.php remove <id> [<id> …] [--by=имя]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';

$opt = []; $args = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? true; else $args[] = $a;
$root = dirname(__DIR__);
$m = RitaMemory::open($opt['db'] ?? $root . '/var/lab/brain.sqlite');
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: $root . '/var/lab/memory');
$self = new RitaSelf($m, new RitaWorld($m, new RitaTrace()));
$by = (string)($opt['by'] ?? 'owner');   // супервизор — RitaLearned::SUPERVISORS; иной --by только предлагает (П-246)

$cmd = $args[0] ?? 'list';
if (in_array($cmd, ['approve', 'remove'], true)) {
    $done = [];
    foreach (array_slice($args, 1) as $id) $done[$id] = $cmd === 'approve' ? $self->approve($id, $by, (string)($opt['why'] ?? '')) : $self->remove($id, $by);
    echo isset($opt['json']) ? json_encode($done, JSON_UNESCAPED_UNICODE) : implode("\n", array_map(fn($id, $ok) => ($ok ? 'готово: ' : 'не найдено: ') . $id, array_keys($done), $done)), "\n";
    exit(in_array(false, $done, true) ? 1 : 0);
}
$rows = $self->list();
if (isset($opt['origin'])) $rows = array_values(array_filter($rows, fn($r) => $r['origin'] === $opt['origin']));
if (isset($opt['json'])) { echo json_encode($rows, JSON_UNESCAPED_UNICODE), "\n"; exit(0); }
foreach ($rows as $r) echo ($r['status'] === 'approved' ? '✓ ' : '· ') . "[{$r['origin']}] {$r['kind']}: {$r['what']}\n    где: {$r['where']}\n    id: {$r['id']} · {$r['source']}\n";
echo count($rows) . " записей\n";
