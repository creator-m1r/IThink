<?php
declare(strict_types=1);
/**
 * История догадок (RitaGuess, Rita/docs/57-ENTITY-TRANSFORMER.md, Т4): откуда у Риты каждое значение.
 *   php Rita/tools/guess.php --deduce=has_part                          вывести законами (наверняка, до догадок)
 *   php Rita/tools/guess.php --propose=used_for [--limit=50]            догадки для сущностей без связи
 *   php Rita/tools/guess.php --apply                                    применить вердикты Luna (rita_guess_verdict)
 *   php Rita/tools/guess.php --check --source=world:guesses/gv1          проверить вердикты дорожки
 *   php Rita/tools/guess.php --list [--rel=used_for] [--status=hypothesis]
 *   php Rita/tools/guess.php --confirm=obj:x,used_for,act:y --by=human [--ref=…] [--kind=human|verdict|probe]
 *   php Rita/tools/guess.php --refute=obj:x,used_for,act:y --by=human [--expected=act:z]
 *   php Rita/tools/guess.php --promote                                  подтверждённое законом: список для супервизора (не пишет)
 *   php Rita/tools/guess.php --accept=s,rel,v --by=owner|claude --why=…  перенос в картину мира: только супервизор (П-246)
 *   php Rita/tools/guess.php --history=obj:x,used_for,act:y              откуда значение
 * Память — Rita/var/brain.sqlite (как у сервера Риты) или --db.
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '4096M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$mem = RitaMemory::open((string)($opt['db'] ?? $root . '/var/brain.sqlite'));
$mem->deploy($root . '/kb', $root . '/memory', $root . '/lex');
$w = new RitaWorld($mem, new RitaTrace());
$p = new RitaPredict($mem, $w, new RitaVector($mem, $w));
$g = new RitaGuess($mem, $p, new RitaEvidence($mem));
$triple = fn(string $x) => array_pad(explode(',', $x), 3, '');
$j = fn($x) => print(json_encode($x, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n");
if (isset($opt['deduce'])) { echo 'выведено законами: ' . $g->deduce((string)$opt['deduce'], (int)($opt['limit'] ?? 1000)) . "\n"; exit(0); }
if (isset($opt['check'])) {
    // Проверка вердиктов дорожки: подтверждение — только с законом и источником; тройка — существующие понятия.
    $err = 0; $src = (string)($opt['source'] ?? '');
    foreach ($mem->rows('SELECT * FROM rita_guess_verdict WHERE source LIKE ?', [$src . '%']) as $r) {
        $bad = [];
        if (!in_array($r['verdict'], ['confirm', 'reject'], true)) $bad[] = 'verdict — confirm | reject';
        if ($r['verdict'] === 'confirm' && (trim((string)$r['law_text']) === '' || trim((string)$r['source_ref']) === '')) $bad[] = 'подтверждение — только с законом (law_text) и источником (source_ref)';
        foreach (['subj', 'obj'] as $k) if ($w->concept((string)$r[$k]) === null) $bad[] = "нет понятия {$r[$k]}";
        if ($bad) { $err++; echo "  ОШИБКА  {$r['subj']} {$r['rel']} {$r['obj']}: " . implode(', ', $bad) . "\n"; }
    }
    echo "Вердиктов «{$src}»: ошибок {$err}\n"; exit($err ? 1 : 0);
}
if (isset($opt['apply'])) { [$ok, $no] = $g->applyVerdicts(); echo "вердикты Luna: подтверждено законом {$ok}, отклонено {$no}\n"; exit(0); }
if (isset($opt['propose'])) { $rel = (string)$opt['propose']; $p->load([$rel]); echo 'новых догадок: ' . $g->propose($rel, (int)($opt['limit'] ?? 50)) . "\n"; exit(0); }
if (isset($opt['confirm']) || isset($opt['refute'])) {
    [$s, $rel, $v] = $triple((string)($opt['confirm'] ?? $opt['refute']));
    $st = $g->verdict($s, $rel, $v, isset($opt['confirm']) ? 1 : -1, (string)($opt['by'] ?? 'human'), (string)($opt['ref'] ?? 'guess.php'), (string)($opt['expected'] ?? ''), (string)($opt['kind'] ?? 'human'));
    echo "статус: " . ($st ?: 'кандидат') . "\n"; exit(0);
}
if (isset($opt['promote'])) { $j($g->ready()); exit(0); }
if (isset($opt['accept'])) {
    [$s, $rel, $v] = $triple((string)$opt['accept']);
    $ok = $g->accept(new RitaSelf($mem, $w), $s, $rel, $v, (string)($opt['by'] ?? ''), (string)($opt['why'] ?? ''));
    echo $ok ? "перенесено\n" : "не перенесено: нужен супервизор и догадка, подтверждённая законом\n"; exit($ok ? 0 : 1);
}
if (isset($opt['history'])) { [$s, $rel, $v] = $triple((string)$opt['history']); $j($g->history($s, $rel, $v)); exit(0); }
$args = []; $sql = 'SELECT subj, rel, obj, score, status, why FROM rita_mask_hypothesis WHERE 1 = 1';
if (isset($opt['rel'])) { $sql .= ' AND rel = ?'; $args[] = $opt['rel']; }
if (isset($opt['status'])) { $sql .= ' AND status = ?'; $args[] = $opt['status']; }
foreach ($mem->rows($sql . ' ORDER BY score DESC LIMIT 50', $args) as $r) printf("%s %s %s  %.2f  [%s] %s\n", $r['subj'], $r['rel'], $r['obj'], $r['score'], $r['status'], $r['why']);
