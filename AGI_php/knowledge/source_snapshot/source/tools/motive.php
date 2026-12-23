<?php
declare(strict_types=1);

/**
 * Движущая причина сущности (Rita/brain/reasoning/RitaMotive.php, D-175) — с гипотезами и их происхождением: своя
 * запись, род, правило класса, аналогия. Рита вслух говорит только записанное; гипотезы видны здесь.
 *
 *   php Rita/tools/motive.php <имя> [--act=<глагол>] [--db=…] [--json]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';

$opt = []; $args = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/u', $a, $mm)) $opt[$mm[1]] = $mm[2] ?? true; else $args[] = $a;
$m = RitaMemory::open($opt['db'] ?? null);
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$t = new RitaTrace(); $w = new RitaWorld($m, $t); $word = new RitaWord($m);
$p = new RitaSentence($word, $m, $t, fn(string $l): bool => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
$id = null;
foreach ($p->understand((new RitaPerceive())->units(implode(' ', $args)))['nps'] as $n) if (($id = $w->findByName((string)$n['head'], array_values(array_filter(array_map(fn($x) => $x['lemma'] ?? null, $n['mods']))))) !== null) break;
if ($id === null) { fwrite(STDERR, "Понятия нет в картине мира\n"); exit(1); }
$act = isset($opt['act']) ? ($m->value("SELECT id FROM rita_concept WHERE id LIKE 'act:%' AND head = ?", [(string)$opt['act']]) ?: null) : null;
$d = (new RitaMotive($m, $w))->driveOf($id, $act);
if (isset($opt['json'])) { echo json_encode(['id' => $id, 'drive' => $d], JSON_UNESCAPED_UNICODE), "\n"; exit(0); }
if ($d === null) { echo "Причина не найдена ни в записях, ни в правилах, ни по аналогии\n"; exit(0); }
echo ($d['kind'] === 'motive' ? 'Мотив' : 'Движущая сила') . ": {$d['cause']} — {$d['origin']}" . ($d['hypothesis'] ? ' (гипотеза, вслух не говорится)' : '') . "\n  {$d['why']}\n";
