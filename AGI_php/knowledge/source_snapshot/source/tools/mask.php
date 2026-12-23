<?php
declare(strict_types=1);
/**
 * Предобучение «предскажи скрытую роль» (RitaMask, Rita/docs/51-ENTITY-MODEL.md, этап 10).
 *   php Rita/tools/mask.php [--limit=300] [--nolearn]     — прогон на отложенных строках, мера hit@1, hit@3
 *   php Rita/tools/mask.php --predict=obj:cat --rel=has_part — догадки о скрытом значении
 *   php Rita/tools/mask.php --weights=5 [--limit=300]     — обучение весов осей вектора по скрытым ролям (этап 11)
 *   php Rita/tools/mask.php --hypothesize=has_part,used_for — гипотезы по аналогии о недостающих связях (этап 13)
 *   php Rita/tools/mask.php --history                     — прогоны по порядку (мера растёт?)
 * База — --db (по умолчанию Rita/var/evidence/brain.sqlite).
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '3072M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
$db = (string)($opt['db'] ?? $root . '/var/evidence/brain.sqlite');
@mkdir(dirname($db), 0777, true);
$mem = RitaMemory::open($db);
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-mask-empty', $root . '/lex');
$w = new RitaWorld($mem, new RitaTrace());
$mask = new RitaMask($mem, $w, new RitaVector($mem, $w), isset($opt['nolearn']) ? null : new RitaEvidence($mem));
// Единая система (D-274r): сборка гипотез с весами из данных; --base — прежний предсказатель (род + похожие) для сравнения.
if (!isset($opt['base']) && !isset($opt['weights'])) { $vv = new RitaVector($mem, $w); $mask->useEnsemble(new RitaPredict($mem, $w, $vv), array_filter(explode(',', (string)$mem->value("SELECT dir FROM rita_order WHERE tbl = 'mask.method' AND version = 1 AND key_name = 'rels'")))); }
if (isset($opt['predict'])) { foreach (array_slice($mask->predict((string)$opt['predict'], (string)($opt['rel'] ?? 'has_part')), 0, 8) as $g) printf("  %.3f %s\n", $g['score'], $g['value']); exit(0); }
if (isset($opt['weights'])) {
    // Обучение весов осей (этап 11): шаг за шагом, пока мера растёт; каждый шаг — в журнал (rita_learn_step).
    $vec = new RitaVector($mem, $w); $m2 = new RitaMask($mem, $w, $vec, null); $ls = new RitaLearnStep($mem, new RitaCross($mem, $w));
    for ($i = 0; $i < (int)$opt['weights']; $i++) {
        $st = $ls->stepWeights($m2, $vec, (int)($opt['limit'] ?? 300));
        printf("шаг %d: %s %s → %s; учебные hit@3 %.3f → %.3f, отложенные %.3f → %.3f (%s)\n", $i + 1, $st['target'], json_encode($st['patch']), $st['status'],
            $st['before']['train']['hit3'], $st['after']['train']['hit3'], $st['before']['holdout']['hit3'], $st['after']['holdout']['hit3'], $st['why']);
        if ($st['status'] !== 'proposed') break;
        $vec->setWeights([$st['target'] => $st['patch']['weight']]);   // в этом прогоне — дальше от принятого (руководитель вписывает в данные)
    }
    exit(0);
}
if (isset($opt['hypothesize'])) {
    foreach (explode(',', (string)$opt['hypothesize']) as $rel) printf("Гипотез по аналогии (%s): %d\n", $rel, $mask->hypothesize($rel, (int)($opt['limit'] ?? 200)));
    foreach ($mem->rows("SELECT subj, rel, obj, score, voters FROM rita_mask_hypothesis WHERE status = 'hypothesis' ORDER BY score DESC LIMIT 15") as $h) printf("  %.2f (%d голосов) %s %s %s\n", $h['score'], $h['voters'], $h['subj'], $h['rel'], $h['obj']);
    exit(0);
}
if (isset($opt['history'])) { foreach ($mem->rows('SELECT * FROM rita_mask_run ORDER BY id') as $r) printf("  %s задач %d: hit@1 %.3f, hit@3 %.3f (%s)\n", $r['at'], $r['tasks'], $r['hit1'], $r['hit3'], $r['note']); exit(0); }
$r = $mask->run((int)($opt['limit'] ?? 300), !isset($opt['nolearn']));
printf("Скрытых ролей %d: угадано первой догадкой %.1f %%, в первых трёх %.1f %%\n", $r['tasks'], 100 * $r['hit1'], 100 * $r['hit3']);
foreach ($r['sample'] as $s) printf("  %s → %s; догадки: %s\n", $s['task'], $s['answer'], implode(', ', $s['guess']));
