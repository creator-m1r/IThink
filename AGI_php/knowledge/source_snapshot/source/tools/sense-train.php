<?php
declare(strict_types=1);
/**
 * Т5 трансформера на сущностях (Rita/docs/57-ENTITY-TRANSFORMER.md, D-291r): обучение формулы выбора смысла многозначного
 * имени — Σ w_f · f (RitaWorld::senseFeatures: область, зависимость, соседи, слова, внимание к понятиям реплики, активация).
 * Мерило строится из картины мира: у имени с несколькими понятиями для каждого смысла — контексты трёх видов:
 *   сосед  — понятие, связанное со смыслом и не связанное с остальными смыслами (реплика «растяжение металла»);
 *   дальний — понятие через одно (сосед соседа), не связанное напрямую ни с одним смыслом: нужно обобщение;
 *   область — только область разговора.
 * Части — по имени (хеш): учебная, проверочная, экзамен (L-48); шаг принимается по учебной и проверочной, экзамен — отчёт.
 *   php Rita/tools/sense-train.php [--rounds=3] [--write] [--stats] [--show=N]
 * --write — выученное в Rita/kb/99-brain-sense.sql (rita_order sense.weight, с мерой до и после).
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '4096M');
$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__);
@mkdir($root . '/var/attn', 0777, true);
$mem = RitaMemory::open((string)($opt['db'] ?? $root . '/var/attn/brain.sqlite'));
$mem->deploy($root . '/kb', sys_get_temp_dir() . '/rita-attn-empty', $root . '/lex');
$w = new RitaWorld($mem, new RitaTrace());

// Многозначные имена: главное слово и признаки совпадают, понятий несколько.
$groups = [];
foreach ($mem->rows("SELECT id, head, mods FROM rita_concept WHERE tail = '' OR tail IS NULL ORDER BY id") as $r) $groups[$r['head'] . '|' . $r['mods']][] = (string)$r['id'];
$groups = array_filter($groups, fn($g) => count($g) > 1);
$nb = function (string $c) use ($mem): array {
    static $cache = [];
    if (isset($cache[$c])) return $cache[$c];
    $o = [];
    foreach ($mem->rows('SELECT obj AS x FROM rita_relation WHERE subj = ? UNION SELECT subj AS x FROM rita_relation WHERE obj = ?', [$c, $c]) as $r) $o[(string)$r['x']] = true;
    unset($o[$c]);
    return $cache[$c] = array_keys($o);
};
$domOf = fn(string $c) => (string)($mem->value('SELECT domain FROM rita_domain_member WHERE concept = ? ORDER BY domain LIMIT 1', [$c]) ?? '');
$nameOf = function (string $c) use ($w): array { $x = $w->concept($c) ?? []; return array_values(array_filter(array_merge(explode(' ', (string)($x['mods'] ?? '')), [(string)($x['head'] ?? '')]))); };
$part = function (string $key): string { $h = crc32($key) % 10; return $h < 6 ? 'train' : ($h < 8 ? 'valid' : 'exam'); };

$T = ['train' => [], 'valid' => [], 'exam' => []];
foreach ($groups as $key => $cands) {
    $p = $part($key);
    $nbs = []; foreach ($cands as $c) $nbs[$c] = $nb($c);
    foreach ($cands as $gold) {
        $others = array_diff($cands, [$gold]);
        $otherNb = []; foreach ($others as $o) foreach ($nbs[$o] as $x) $otherNb[$x] = true;
        $own = array_values(array_filter($nbs[$gold], fn($x) => !isset($otherNb[$x]) && !in_array($x, $cands, true) && $w->concept($x) !== null));
        mt_srand(crc32($gold));
        if ($own !== []) { $x = $own[mt_rand(0, count($own) - 1)]; $T[$p][] = ['kind' => 'сосед', 'gold' => $gold, 'cands' => $cands, 'ctx' => ['concepts' => [$x], 'lemmas' => $nameOf($x)]]; }
        // Дальний: сосед соседа, не связанный напрямую ни с одним смыслом.
        $far = [];
        foreach (array_slice($own, 0, 8) as $x) foreach ($nb($x) as $y) if (!in_array($y, $cands, true) && $w->concept($y) !== null && !in_array($y, $nbs[$gold], true) && !isset($otherNb[$y])) $far[$y] = true;
        if ($far !== []) { $far = array_keys($far); $y = $far[mt_rand(0, count($far) - 1)]; $T[$p][] = ['kind' => 'дальний', 'gold' => $gold, 'cands' => $cands, 'ctx' => ['concepts' => [$y], 'lemmas' => $nameOf($y)]]; }
        $d = $domOf($gold);
        if ($d !== '') $T[$p][] = ['kind' => 'область', 'gold' => $gold, 'cands' => $cands, 'ctx' => ['domain' => $d]];
    }
}
if (isset($opt['stats'])) { printf("имён с несколькими понятиями: %d; задач: учебная %d, проверочная %d, экзамен %d\n", count($groups), count($T['train']), count($T['valid']), count($T['exam'])); }

// Признаки — один раз; затем формула считается в памяти.
$t0 = microtime(true);
foreach ($T as $pn => &$tasks) foreach ($tasks as &$t) $t['f'] = $w->senseFeatures($t['cands'], $t['ctx']);
unset($tasks, $t);
$act = new RitaActivation($mem);
$W0 = $w->senseWeights();
$keys = array_keys($W0);
$score = function (array $t, array $W) use ($act): string {
    $best = null; $bv = -INF; $bAct = -INF;
    foreach ($t['f'] as $c => $f) {
        $s = 0.0; foreach ($f as $k => $v) $s += ($W[$k] ?? 0) * $v;
        // Равенство очков — по активации (как senseByContext).
        if ($s > $bv + 1e-9 || (abs($s - $bv) <= 1e-9 && $f['act'] > $bAct + 1e-9)) { $bv = $s; $best = (string)$c; $bAct = $f['act']; }
    }
    return (string)$best;
};
$acc = function (string $p, array $W, ?string $kind = null) use (&$T, $score): float {
    $h = 0; $n = 0;
    foreach ($T[$p] as $t) { if ($kind !== null && $t['kind'] !== $kind) continue; $n++; if ($score($t, $W) === $t['gold']) $h++; }
    return $n ? $h / $n : 0.0;
};
$pct = fn($x) => sprintf('%.1f %%', 100 * $x);
$report = function (string $title, array $W) use ($acc, $pct) {
    echo $title . ': ';
    foreach (['train' => 'учебная', 'valid' => 'проверочная', 'exam' => 'экзамен'] as $p => $n) {
        echo "{$n} " . $pct($acc($p, $W));
        echo ' (' . implode(', ', array_map(fn($k) => $k . ' ' . $pct($acc($p, $W, $k)), ['сосед', 'дальний', 'область'])) . '); ';
    }
    echo "\n";
};
printf("признаки посчитаны за %.1f с\n", microtime(true) - $t0);
$report('до', $W0);

// Покоординатный поиск (×2, ÷2, 0, ±шаг), принятие — рост учебной не меньше gain и проверочная не хуже.
$W = $W0; $gain = 0.003;
$tr = $acc('train', $W); $va = $acc('valid', $W);
$rounds = (int)($opt['rounds'] ?? 3);
for ($r = 0; $r < $rounds; $r++) {
    $moved = false;
    foreach ($keys as $k) {
        $v0 = $W[$k];
        $tries = array_unique([$v0 * 2, $v0 / 2, 0.0, $v0 + 0.5, $v0 - 0.5, $v0 + 2, $v0 == 0.0 ? 1.0 : $v0 * 4]);
        foreach ($tries as $v) {
            if (abs($v - $v0) < 1e-9) continue;
            $W[$k] = (float)$v;
            $x = $acc('train', $W);
            $y = $x >= $tr + $gain ? $acc('valid', $W) : -1;
            if ($x >= $tr + $gain && $y >= $va) { $tr = $x; $va = $y; $v0 = (float)$v; $moved = true; }
            else $W[$k] = $v0;
        }
    }
    if (!$moved) break;
}
$report('после', $W);
foreach ($W as $k => $v) if (abs($v - $W0[$k]) > 1e-9) echo "    {$k}: " . round($W0[$k], 3) . ' → ' . round($v, 3) . "\n";

if (isset($opt['show'])) {
    $n = (int)$opt['show'];
    foreach ($T['valid'] as $t) if ($score($t, $W) !== $t['gold'] && $n-- > 0) {
        echo "  [{$t['kind']}] верно {$t['gold']}, выбрано " . $score($t, $W) . '; контекст ' . json_encode($t['ctx'], JSON_UNESCAPED_UNICODE) . "\n";
    }
}

if (isset($opt['write'])) {
    $q = fn($s) => "'" . str_replace("'", "''", (string)$s) . "'";
    $sql = "-- Выученные веса выбора смысла (Т5, php Rita/tools/sense-train.php --write, " . date('Y-m-d') . "; руками не править — переобучить).\n"
        . "--   учебная " . $pct($acc('train', $W0)) . ' → ' . $pct($acc('train', $W)) . ', проверочная ' . $pct($acc('valid', $W0)) . ' → ' . $pct($acc('valid', $W))
        . ', экзамен ' . $pct($acc('exam', $W0)) . ' → ' . $pct($acc('exam', $W)) . "\n";
    $n = 1;
    foreach ($W as $k => $v) $sql .= "REPLACE INTO rita_order (tbl, version, n, key_name, dir) VALUES ('sense.weight', 1, " . $n++ . ", " . $q($k) . ", " . round($v, 4) . ");\n";
    file_put_contents($root . '/kb/99-brain-sense.sql', $sql);
    echo "записано: Rita/kb/99-brain-sense.sql\n";
}
