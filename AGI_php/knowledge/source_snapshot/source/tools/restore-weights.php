<?php
declare(strict_types=1);

/**
 * Веса восстановления по трём уровням (RitaRestore, Rita/docs/46-RESTORE.md, раздел 5): автор (человек, руководитель, база
 * знаний) → агент (Алиса и другие компетентные агенты) → Рита (свои, restore-learn.php). Для места берётся самый
 * авторитетный уровень; решение на весах одной Риты помечается «проверить».
 *
 *   php Rita/tools/restore-weights.php                    — все веса: ситуация, признак, автор / агент / Рита
 *   php Rita/tools/restore-weights.php review             — на проверку: веса Риты, которых не перекрывает ни автор, ни агент
 *   php Rita/tools/restore-weights.php set --tier=author --by=Сергей --situation=end/verb --name=world --value=8
 *   php Rita/tools/restore-weights.php confirm --situation=end/verb --tier=author --by=Сергей   — проверенные веса Риты
 *        ситуации переходят на уровень проверившего (автор или агент); веса Риты остаются как история
 *   php Rita/tools/restore-weights.php drop --situation=end/verb --tier=agent                     — убрать веса уровня
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
require_once __DIR__ . '/../brain/language/understanding/RitaRestore.php';

$arg = function (string $k, ?string $d = null) use ($argv): ?string { foreach ($argv as $a) if (str_starts_with($a, "--{$k}=")) return substr($a, strlen($k) + 3); return $d; };
$cmd = $argv[1] ?? 'list';
if (str_starts_with($cmd, '--')) $cmd = 'list';
$m = RitaMemory::open(dirname(__DIR__) . '/var/lab/brain.sqlite');
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$tierRu = ['author' => 'автор', 'agent' => 'агент', 'rita' => 'Рита'];
$need = fn(string $k) => $arg($k) ?? throw new InvalidArgumentException("нужно --{$k}=");
try {
    switch ($cmd) {
        case 'set':
            $tier = $need('tier');
            if (!in_array($tier, ['author', 'agent'], true)) throw new InvalidArgumentException('--tier=author или agent (уровень Риты пишет только restore-learn.php)');
            if (!in_array($need('name'), [...RitaRestore::FEATURES, 'floor'], true)) throw new InvalidArgumentException('--name=' . implode('|', RitaRestore::FEATURES));
            $m->exec('REPLACE INTO rita_restore_weights (situation, name, tier, value, source, note) VALUES (?, ?, ?, ?, ?, ?)',
                [$need('situation'), $need('name'), $tier, (float)$need('value'), "{$tier}:" . $need('by'), $arg('note', 'выставлено вручную ' . date('Y-m-d'))]);
            echo "записано: {$arg('situation')} {$arg('name')} = {$arg('value')} ({$tierRu[$tier]}, {$arg('by')})\n";
            break;
        case 'confirm':
            $tier = $need('tier'); $sit = $need('situation'); $by = $need('by');
            if (!in_array($tier, ['author', 'agent'], true)) throw new InvalidArgumentException('--tier=author или agent');
            $rows = $m->rows("SELECT name, value, note FROM rita_restore_weights WHERE situation = ? AND tier = 'rita'", [$sit]);
            foreach ($rows as $r) $m->exec('REPLACE INTO rita_restore_weights (situation, name, tier, value, source, note) VALUES (?, ?, ?, ?, ?, ?)',
                [$sit, $r['name'], $tier, $r['value'], "{$tier}:{$by}", 'проверено ' . date('Y-m-d') . ' — веса Риты: ' . $r['note']]);
            echo 'подтверждено весов: ', count($rows), " ({$sit} → {$tierRu[$tier]}, {$by})\n";
            break;
        case 'drop':
            $m->exec('DELETE FROM rita_restore_weights WHERE situation = ? AND tier = ?', [$need('situation'), $need('tier')]);
            echo "убрано\n";
            break;
        case 'review':
            $n = 0;
            foreach ($m->rows("SELECT r.situation, r.name, r.value, r.note FROM rita_restore_weights r WHERE r.tier = 'rita'
                    AND NOT EXISTS (SELECT 1 FROM rita_restore_weights o WHERE o.situation = r.situation AND o.name = r.name AND o.tier IN ('author', 'agent')) ORDER BY r.situation, r.name") as $r) {
                printf("%-16s %-8s %7.3g   %s\n", $r['situation'], $r['name'], $r['value'], $r['note']); $n++;
            }
            echo $n ? "\nна проверку: {$n} весов Риты (подтвердить — confirm, свои — set)\n" : "на проверку ничего: все веса Риты перекрыты автором или агентом\n";
            break;
        default:
            $all = [];
            foreach ($m->rows('SELECT situation, name, tier, value, source FROM rita_restore_weights ORDER BY situation, name') as $r) $all[$r['situation']][$r['name']][$r['tier']] = [$r['value'], $r['source']];
            printf("%-16s %-8s %10s %10s %10s  решает\n", 'ситуация', 'признак', 'автор', 'агент', 'Рита');
            foreach ($all as $sit => $names) foreach ($names as $nm => $t) {
                $by = array_values(array_filter(RitaRestore::TIERS, fn($x) => isset($t[$x])))[0];
                printf("%-16s %-8s %10s %10s %10s  %s\n", $sit, $nm, isset($t['author']) ? round($t['author'][0], 3) : '·', isset($t['agent']) ? round($t['agent'][0], 3) : '·', isset($t['rita']) ? round($t['rita'][0], 3) : '·', $tierRu[$by] . ($by === 'rita' ? ' — проверить' : ''));
            }
    }
} catch (InvalidArgumentException $e) { fwrite(STDERR, $e->getMessage() . "\n"); exit(2); }
