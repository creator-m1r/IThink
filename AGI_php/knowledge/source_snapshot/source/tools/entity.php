<?php
declare(strict_types=1);

/**
 * Карточка сущности (Rita/docs/27-BRAIN-ENTITIES.md, D-159): классы понятия, его поля с типами, значения (с
 * наследованием), пустые поля и проверка типа каждого значения.
 *
 *   php Rita/tools/entity.php <имя понятия> [--db=…] [--json]
 *   php Rita/tools/entity.php --gaps=<obj:класс> [--limit=20]   — сущности класса с незаполненными полями (задания учителю)
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';

$opt = []; $args = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $m)) $opt[$m[1]] = $m[2] ?? true; else $args[] = $a;
$m = RitaMemory::open($opt['db'] ?? null);
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$t = new RitaTrace(); $w = new RitaWorld($m, $t); $word = new RitaWord($m);
$b = new RitaBranch($m, $t); $b->setIsa(fn($x, $y) => $w->isa($x, $y));
$speak = new RitaSpeak($word, $w, $b, $m, $t);
$name = function (string $id) use ($w, $speak): string { try { return $speak->phrase($id, 'nom'); } catch (Throwable) { return (string)($w->concept($id)['head'] ?? $id); } };

/** Карточка: поля, значения, проверка типа. */
$card = function (string $id) use ($w, $name): array {
    $fields = [];
    foreach ($w->slots($id) as $slot) {
        $vals = [];
        foreach ($w->fieldValues($id, $slot) as $v) {
            if (isset($v['obj'])) { $ok = $w->fieldTypeOk($slot, (string)$v['obj']); $vals[] = ['value' => $name((string)$v['obj']), 'id' => $v['obj'], 'type' => $ok === null ? 'не проверить' : ($ok ? 'верно' : 'не тот тип')]; }
            else $vals[] = ['value' => $v['value'] . ' ' . $v['unit'] . ($v['note'] !== '' ? " ({$v['note']})" : ''), 'type' => 'число'];
        }
        $fields[] = ['slot' => $slot['slot'], 'title' => $slot['title_ru'], 'class' => $name((string)$slot['class']), 'values' => $vals];
    }
    return $fields;
};

if (isset($opt['gaps'])) {
    // Сущности класса (все виды) и их пустые поля — что учителю заполнять первым.
    $cls = (string)$opt['gaps'];
    $out = [];
    foreach ($m->rows("SELECT DISTINCT subj FROM rita_relation WHERE rel = 'is_a' AND status IN ('kb', 'confirmed')") as $r) {
        $id = (string)$r['subj'];
        if ($id === $cls || !$w->isa($id, $cls) || $m->value("SELECT 1 FROM rita_relation WHERE rel = 'is_a' AND obj = ?", [$id])) continue;   // только листья
        $empty = array_values(array_map(fn($f) => $f['title'], array_filter($card($id), fn($f) => $f['values'] === [])));
        if ($empty !== []) $out[] = ['id' => $id, 'name' => $name($id), 'empty' => $empty];
        if (count($out) >= (int)($opt['limit'] ?? 20)) break;
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
    exit(0);
}

$q = implode(' ', $args);
$p = new RitaSentence($word, $m, $t, fn(string $l): bool => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
$np = null;
foreach ($p->understand((new RitaPerceive())->units($q))['nps'] as $n) if (in_array($n['kind'], ['word', 'unknown'], true)) { $np = $n; break; }
$id = $np ? $w->findByName((string)$np['head'], array_values(array_filter(array_map(fn($x) => $x['lemma'] ?? null, $np['mods'])))) : null;
if ($id === null) { fwrite(STDERR, "Понятия «{$q}» нет в картине мира\n"); exit(1); }
$chain = [$name($id)];
for ($i = 0, $x = $id; $i < 6 && ($g = $w->genus($x)) !== null; $i++, $x = $g) $chain[] = $name($g);
$fields = $card($id);
if (isset($opt['json'])) { echo json_encode(['id' => $id, 'classes' => $chain, 'fields' => $fields], JSON_UNESCAPED_UNICODE), "\n"; exit(0); }
echo implode(' ← ', $chain), "  ({$id})\n";
if ($fields === []) echo "  у родов этого понятия полей пока нет\n";
foreach ($fields as $f) {
    $v = $f['values'] === [] ? '— пусто' : implode(', ', array_map(fn($x) => $x['value'] . ($x['type'] !== 'верно' && $x['type'] !== 'число' ? " [{$x['type']}]" : ''), $f['values']));
    echo sprintf("  %-22s %s   (поле класса «%s»)\n", $f['title'], $v, $f['class']);
}
