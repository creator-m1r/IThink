<?php
declare(strict_types=1);

/**
 * Инварианты инженера: сплошной разбор размерностей всех областей проектирования (И3, ai-engineer/04 п.6, 11 п.36;
 * RitaDimsFull). Каждое выражение rita_design_calc разбирается на дерево; размерность выводится прямым и обратным
 * счётом (равенство слагаемых, основание степени, узлы min/max/tab), переносится из дочерних областей через префикс,
 * свободный масштаб (связная часть без опорной размерности) нормируется к безразмерному и называется допущением.
 *
 *   php Rita/tools/engineer-invariants.php [--db=<база>] [--domain=<а>[,<б>…]] [--json] [--show=N] [--quiet]
 *
 * Код выхода 0 — размерность определена у всех выражений (охват 100 %), 1 — остались несведённые строки, 2 — ошибка.
 */
require __DIR__ . '/../brain/infra/RitaMemory.php';
require_once __DIR__ . '/../brain/competences/engineering/solvers/RitaDimsFull.php';

$opt = [];
foreach (array_slice($argv, 1) as $a) if (preg_match('/^--([a-zA-Z]+)(?:=(.*))?$/s', $a, $m)) $opt[$m[1]] = $m[2] ?? true;
$root = dirname(__DIR__, 2);
$db = (string)($opt['db'] ?? '');
$tmp = '';
try {
    if ($db !== '') {
        $mem = RitaMemory::open($db);
    } elseif (is_file($root . '/Rita/var/brain.sqlite')) {
        $mem = RitaMemory::open($root . '/Rita/var/brain.sqlite');
    } else {
        $tmp = tempnam(sys_get_temp_dir(), 'engineer-invariants');
        $mem = RitaMemory::open($tmp);
        $mem->deploy();
    }
} catch (Throwable $e) {
    fwrite(STDERR, 'engineer-invariants: ' . $e->getMessage() . "\n");
    exit(2);
}

$wanted = isset($opt['domain']) ? array_values(array_filter(explode(',', (string)$opt['domain']))) : null;
$all = array_column($mem->rows('SELECT domain FROM rita_design_domain ORDER BY domain'), 'domain');
$doms = $wanted === null ? $all : array_values(array_intersect($all, $wanted));

$rules = [];
foreach ($mem->rows("SELECT code, unit FROM rita_draw_rule WHERE code <> '' AND unit <> ''") as $r) $rules[(string)$r['code']] = (string)$r['unit'];

$specs = [];
foreach ($doms as $d) {
    $specs[(string)$d] = [
        'title' => (string)$mem->value('SELECT title FROM rita_design_domain WHERE domain = ?', [$d]),
        'vars' => $mem->rows('SELECT var, unit FROM rita_design_var WHERE domain = ?', [$d]),
        'calcs' => $mem->rows('SELECT id, var, expr, code FROM rita_design_calc WHERE domain = ? ORDER BY n, id', [$d]),
        'rules' => $rules,
        'children' => $mem->rows('SELECT child, prefix, map FROM rita_design_child WHERE domain = ? ORDER BY n', [$d]),
    ];
}

$units = $mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'dim.unit' AND version = 1");
$consts = $mem->rows("SELECT key_name, dir FROM rita_order WHERE tbl = 'dim.const' AND version = 1");
$dims = RitaDimsFull::fromRows($units, $consts);
$res = $dims->auditAll($specs);
if ($tmp !== '') @unlink($tmp);

$show = (int)($opt['show'] ?? 12);
$coverage = $res['total'] ? 100.0 * $res['covered'] / $res['total'] : 100.0;
$correct = $res['checked'] ? 100.0 * $res['ok'] / $res['checked'] : 100.0;

if (isset($opt['json'])) {
    $out = [
        'domains' => $res['domains'], 'total' => $res['total'], 'covered' => $res['covered'],
        'coverage' => $coverage, 'checked' => $res['checked'], 'ok' => $res['ok'], 'correct' => $correct,
        'statuses' => $res['statuses'], 'assumed' => $res['assumed'], 'uncovered' => $res['uncovered'],
        'errors' => $res['errors'],
        'per_domain' => array_map(static fn($r) => ['total' => $r['total'], 'covered' => $r['covered'],
            'checked' => $r['checked'], 'ok' => $r['ok'], 'coverage' => $r['coverage'] * 100, 'correct' => $r['correct'] * 100], $res['report']),
    ];
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), "\n";
} else {
    if (!isset($opt['quiet'])) {
        printf("Dimensions: domains %d, expressions %d, resolved %d (%.1f %%)\n",
            $res['domains'], $res['total'], $res['covered'], $coverage);
        printf("  checked %d, matched %d (%.1f %%); violations %d\n",
            $res['checked'], $res['ok'], $correct, $res['statuses']['mismatch'] + $res['statuses']['inner']);
        if ($res['assumed']) {
            printf("  free scale normalized as dimensionless: %d values\n", count($res['assumed']));
            foreach (array_slice($res['assumed'], 0, $show) as $a) printf("    %s.%s\n", $a['domain'], $a['var']);
        }
        foreach ($res['errors'] as $e) {
            printf("  mismatch %s %s: %s = %s -> %s, got %s, expected %s%s\n", $e['domain'], $e['id'], $e['var'],
                mb_substr((string)$e['expr'], 0, 80), $e['status'], $e['got'] ?? '', $e['want'] ?? '',
                isset($e['coefficient']) && $e['coefficient'] !== null ? ', coefficient ' . $e['coefficient'] : '');
        }
        foreach (array_slice($res['uncovered'], 0, $show) as $u) {
            printf("  unresolved %s %s: %s = %s (missing: %s)\n", $u['domain'], $u['id'], $u['var'],
                mb_substr((string)$u['expr'], 0, 70), implode(',', $u['missing']));
        }
    }
    printf("Result: coverage %.1f %% — %s\n", $coverage, $coverage >= 99.999 ? 'complete' : 'incomplete');
}
exit($coverage >= 99.999 ? 0 : 1);
