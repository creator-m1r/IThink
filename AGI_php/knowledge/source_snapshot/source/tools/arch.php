<?php
declare(strict_types=1);

/**
 * Архитектурный слой Риты (Rita/brain/knowledge/world/RitaArch.php, D-160): иерархия моделей строения, сходство по сторонам,
 * разница, самые непохожие.
 *
 *   php Rita/tools/arch.php build                         — построить иерархию моделей (rita_arch)
 *   php Rita/tools/arch.php tree [--min=3]                — дерево моделей (модели от min сущностей), области каждой
 *   php Rita/tools/arch.php show <имя>                    — место сущности в иерархии и её архитектура
 *   php Rita/tools/arch.php similar <имя> [--view=structure|count|params|context|purpose|all] [--top=8]
 *   php Rita/tools/arch.php diff <имя> -- <имя>           — разница двух архитектур по сторонам
 *   php Rita/tools/arch.php outliers [--top=10]           — архитектуры без близких соседей — с исследованием
 *   php Rita/tools/arch.php why <имя>                     — исследование сущности: почему непохожа, связи, соседи по окружению
 *   [--db=…] [--json]
 */
require __DIR__ . '/../brain/core/think/RitaThink.php';
ini_set('memory_limit', '1024M');

$opt = []; $args = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-z]+)(?:=(.*))?$/', $a, $mm)) $opt[$mm[1]] = $mm[2] ?? true; else $args[] = $a;
$m = RitaMemory::open($opt['db'] ?? null);
$m->deploy(null, getenv('RITA_MEMORY_DIR') ?: null);
$t = new RitaTrace(); $w = new RitaWorld($m, $t); $word = new RitaWord($m);
$arch = new RitaArch($m, $w);
$cmd = array_shift($args) ?? 'tree';
$find = function (string $q) use ($w, $word, $m, $t): string {
    $p = new RitaSentence($word, $m, $t, fn(string $l): bool => $word->senses($l) !== [] || $w->findByName($l, []) !== null || $w->hasHead($l));
    foreach ($p->understand((new RitaPerceive())->units($q))['nps'] as $n) if (in_array($n['kind'], ['word', 'unknown'], true)) {
        $id = $w->findByName((string)$n['head'], array_values(array_filter(array_map(fn($x) => $x['lemma'] ?? null, $n['mods']))));
        if ($id !== null) return $id;
    }
    fwrite(STDERR, "Понятия «{$q}» нет в картине мира\n"); exit(1);
};
$feat = function (string $k) use ($arch): string { [$r, $o] = explode('|', $k, 2); return (RitaArch::REL_RU[$r] ?? $r) . ' — ' . $arch->name($o); };
$out = null;

switch ($cmd) {
    case 'build':
        $out = $arch->build();
        if (!isset($opt['json'])) { echo "Сущностей с архитектурой: {$out['entities']}; моделей по уровням: " . json_encode($out['levels']) . "\n"; exit(0); }
        break;
    case 'tree':
        $min = (int)($opt['min'] ?? 3);
        $rows = $m->rows('SELECT * FROM rita_arch ORDER BY level DESC, size DESC');
        $kids = [];
        foreach ($rows as $r) $kids[(string)$r['parent']][] = $r;
        $print = function (?string $parent, int $depth) use (&$print, $kids, $min, $m) {
            foreach ($kids[(string)$parent] ?? [] as $r) {
                if ((int)$r['size'] < $min) continue;
                $doms = json_decode((string)$r['domains'], true) ?: [];
                $cross = count($doms) > 1 ? '  ⇄ области: ' . implode(', ', array_slice(array_keys($doms), 0, 4)) : '';
                $ex = array_column($m->rows('SELECT concept FROM rita_arch_member WHERE arch = ? ORDER BY sim DESC LIMIT 5', [$r['id']]), 'concept');
                echo str_repeat('    ', $depth) . "[{$r['id']}] {$r['title_ru']} — {$r['size']}{$cross}" . ($ex ? '  (' . implode(', ', array_map(fn($x) => preg_replace('/^obj:/', '', $x), $ex)) . ')' : '') . "\n";
                $print((string)$r['id'], $depth + 1);
            }
        };
        $print(null, 0);
        exit(0);
    case 'show':
        $id = $find(implode(' ', $args));
        $sig = $arch->signature($id);
        $models = $arch->modelsOf($id);
        if (isset($opt['json'])) { $out = ['id' => $id, 'signature' => $sig, 'models' => $models]; break; }
        echo "«{$arch->name($id)}» ({$id})\n  строение: " . implode('; ', array_map($feat, array_keys(array_filter($sig['structure'], fn($v) => $v >= 2)))) . "\n";
        if ($sig['count']) echo '  количество: ' . implode('; ', array_map(fn($k, $v) => $arch->name($k) . " × {$v}", array_keys($sig['count']), $sig['count'])) . "\n";
        if ($sig['params']) echo '  параметры: ' . implode('; ', array_map(fn($p) => "{$p[2]} {$p[0]} {$p[1]}", $sig['params'])) . "\n";
        echo "  место в иерархии моделей:\n";
        foreach ($models as $i => $mdl) echo str_repeat('    ', $i + 1) . "↑ [{$mdl['id']}] {$mdl['title_ru']} — {$mdl['size']}\n";
        exit(0);
    case 'similar':
        $id = $find(implode(' ', $args));
        $view = (string)($opt['view'] ?? 'all');
        $out = $arch->similar($id, $view, (int)($opt['top'] ?? 8));
        if (!isset($opt['json'])) {
            echo "Похожие на «{$arch->name($id)}» по стороне «" . (['structure' => 'строение', 'count' => 'количество', 'params' => 'параметры', 'context' => 'окружение', 'purpose' => 'назначение', 'all' => 'всё'][$view] ?? $view) . "»:\n";
            foreach ($out as $s) echo sprintf("  %-28s %.2f%s\n", $arch->name($s['id']), $s['sim'], $s['cross'] ? '  другая область' : '');
            exit(0);
        }
        break;
    case 'diff':
        $i = array_search('--', $args, true);
        [$qa, $qb] = $i === false ? [$args[0] ?? '', $args[1] ?? ''] : [implode(' ', array_slice($args, 0, $i)), implode(' ', array_slice($args, $i + 1))];
        $a = $find($qa); $b = $find($qb);
        $out = $arch->diff($a, $b);
        if (!isset($opt['json'])) {
            $na = $arch->name($a); $nb = $arch->name($b);
            echo "«{$na}» и «{$nb}»: сходство — " . implode(', ', array_map(fn($v, $s) => (['structure' => 'строение', 'count' => 'количество', 'params' => 'параметры', 'context' => 'окружение', 'purpose' => 'назначение', 'all' => 'всё'][$v]) . ' ' . ($s === null ? '—' : round($s, 2)), array_keys($out['sim']), $out['sim'])) . "\n";
            echo '  общее строение: ' . (implode('; ', array_map($feat, $out['structure']['shared'])) ?: '—') . "\n";
            echo "  только у «{$na}»: " . (implode('; ', array_map($feat, $out['structure']['only_a'])) ?: '—') . "\n";
            echo "  только у «{$nb}»: " . (implode('; ', array_map($feat, $out['structure']['only_b'])) ?: '—') . "\n";
            $roles = array_column($m->rows('SELECT role, title_ru FROM rita_purpose_role'), 'title_ru', 'role');
            foreach ($out['purpose'] as $k => [$x, $y]) { $r = explode('|', $k)[1]; $fmt = fn($v) => $v === null ? '—' : ($v[1] !== null ? $v[1] . ' чел.' : $v[0]); echo '  назначение, ' . ($roles[$r] ?? $r) . ': ' . $fmt($x) . ' и ' . $fmt($y) . "\n"; }
            foreach ($out['count'] as $p => [$x, $y]) echo "  {$arch->name($p)}: " . ($x ?? '—') . ' и ' . ($y ?? '—') . "\n";
            foreach ($out['params'] as $p => [$x, $y]) echo '  ' . ($x[2] ?? $y[2]) . ': ' . ($x ? "{$x[0]} {$x[1]}" : '—') . ' и ' . ($y ? "{$y[0]} {$y[1]}" : '—') . "\n";
            exit(0);
        }
        break;
    case 'outliers':
        // Непохожие не удаляются, а исследуются: почему непохожи, как связаны с миром, где им место.
        $out = $arch->outliers((int)($opt['top'] ?? 10));
        foreach ($out as &$o) $o['why'] = $arch->investigate($o['id']);
        unset($o);
        if (!isset($opt['json'])) {
            foreach ($out as $o) {
                echo sprintf("\n— %s (ближайший сосед по строению %.2f)\n", $arch->name($o['id']), $o['best']);
                foreach ($o['why']['why'] as $x) echo "   почему: {$x}\n";
                if ($o['why']['in']) echo '   на неё ссылаются: ' . implode('; ', array_slice($o['why']['in'], 0, 4)) . "\n";
                echo "   гипотеза: {$o['why']['hypothesis']}\n";
            }
            exit(0);
        }
        break;
    case 'why':
        $id = $find(implode(' ', $args));
        $out = $arch->investigate($id);
        if (!isset($opt['json'])) {
            echo "«{$arch->name($id)}»" . ($out['kind'] ? " — {$out['kind']}" : '') . '; области: ' . (implode(', ', $out['domains']) ?: '—') . "\n";
            foreach ($out['why'] as $x) echo "  почему непохожа: {$x}\n";
            echo '  её связи: ' . (implode('; ', $out['out']) ?: '—') . "\n  на неё ссылаются: " . (implode('; ', array_slice($out['in'], 0, 8)) ?: '—') . "\n";
            foreach ($out['context_neighbors'] as $n) echo sprintf("  сосед по окружению: %-26s %.2f  %s\n", $arch->name($n['id']), $n['sim'], implode(', ', $n['domains']));
            echo "  гипотеза: {$out['hypothesis']}\n";
            exit(0);
        }
        break;
}
echo json_encode($out, JSON_UNESCAPED_UNICODE), "\n";
