<?php
declare(strict_types=1);

/**
 * Факторный опыт цифровой лаборатории (Rita/docs/82-CONSCIOUS-V2.md, D-428m).
 *
 *   php Rita/tools/lab.php run --spec=base.json --factors=factors.json [--mode=corners|lhs|box-behnken|dichotomy] \
 *        [--runs=6] [--probes=5] [--min-safety=1.6] [--converge] [--session=cli] [--db=путь.sqlite] [--hypothesis="текст"]
 *
 * factors.json — { "shape.size.1": [8, 16], "material.E": [190000, 220000] }: путь до числа в спецификации и пределы.
 * Для каждой точки плана спецификация меняется по путям и считается мостом fea-headless.mjs (ядро src/fea).
 * Режим box-behnken — рёбра куба и центр (локальная поверхность отклика), dichotomy — поиск наименьшей проходящей
 * толщины по одному фактору (порог --min-safety). --converge повторяет лучшую точку на сгущённой в 1,5 раза сетке.
 * Печатает точки, лучший и фронт Парето; план сохраняется в rita_lab_plan. Картину мира не меняет.
 */
require_once dirname(__DIR__) . '/brain/core/think/RitaThink.php';

$args = array_slice($argv, 1);
$command = array_shift($args) ?? '';
$opt = ['spec' => '', 'factors' => '', 'mode' => 'lhs', 'runs' => '6', 'session' => 'cli', 'db' => null, 'hypothesis' => '', 'maximize' => 'safety,mass:min',
    'probes' => '5', 'minSafety' => '1.0', 'centers' => '3', 'converge' => false];
foreach ($args as $a) {
    if (str_starts_with($a, '--spec=')) $opt['spec'] = substr($a, 7);
    elseif (str_starts_with($a, '--factors=')) $opt['factors'] = substr($a, 10);
    elseif (str_starts_with($a, '--mode=')) $opt['mode'] = substr($a, 7);
    elseif (str_starts_with($a, '--runs=')) $opt['runs'] = substr($a, 7);
    elseif (str_starts_with($a, '--session=')) $opt['session'] = substr($a, 10);
    elseif (str_starts_with($a, '--db=')) $opt['db'] = substr($a, 5);
    elseif (str_starts_with($a, '--hypothesis=')) $opt['hypothesis'] = substr($a, 13);
    elseif (str_starts_with($a, '--maximize=')) $opt['maximize'] = substr($a, 11);
    elseif (str_starts_with($a, '--probes=')) $opt['probes'] = substr($a, 9);
    elseif (str_starts_with($a, '--min-safety=')) $opt['minSafety'] = substr($a, 13);
    elseif (str_starts_with($a, '--centers=')) $opt['centers'] = substr($a, 10);
    elseif ($a === '--converge') $opt['converge'] = true;
    else { fwrite(STDERR, "Неизвестный аргумент: {$a}\n"); exit(2); }
}

/** Прогон одной спецификации мостом fea-headless.mjs; null — мост не ответил разбираемым JSON. */
function runBridge(string $bridge, array $spec): ?array
{
    $tmp = tempnam(sys_get_temp_dir(), 'rita-lab-') . '.json';
    file_put_contents($tmp, json_encode($spec, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION));
    $cmd = 'node ' . escapeshellarg($bridge) . ' --spec=' . escapeshellarg($tmp);
    $raw = shell_exec($cmd . ' 2>&1');
    @unlink($tmp);
    $res = is_string($raw) ? json_decode($raw, true) : null;
    return is_array($res) ? $res : null;
}

/** Метрики отклика из ответа моста: запас, перемещение, Мизес (максимум и p99 вне сингулярного ребра), масса. */
function bridgeMetrics(?array $res): array
{
    $st = (array)(($res ?? [])['static'] ?? []);
    return ['safety' => $st['safety'] ?? 0.0, 'disp' => $st['max_disp_mm'] ?? 0.0,
        'mises' => $st['max_mises_mpa'] ?? 0.0, 'p99' => $st['p99_mises_mpa'] ?? 0.0, 'mass' => $st['mass_kg'] ?? 0.0];
}

/** Поставить число по пути "a.b.0" в массив. */
function setPath(array $data, string $path, float $value): array
{
    $parts = explode('.', $path);
    $ref = &$data;
    foreach ($parts as $i => $p) {
        $last = $i === count($parts) - 1;
        $key = ctype_digit($p) ? (int)$p : $p;
        if ($last) { $ref[$key] = $value; break; }
        if (!isset($ref[$key]) || !is_array($ref[$key])) $ref[$key] = ctype_digit($parts[$i + 1]) ? [] : [];
        $ref = &$ref[$key];
    }
    return $data;
}

try {
    if ($command !== 'run') throw new InvalidArgumentException('Команда: run.');
    if ($opt['spec'] === '' || !is_file($opt['spec'])) throw new InvalidArgumentException('Нужен существующий --spec=файл.json.');
    if ($opt['factors'] === '' || !is_file($opt['factors'])) throw new InvalidArgumentException('Нужен существующий --factors=файл.json.');
    $base = json_decode((string)file_get_contents($opt['spec']), true, 64, JSON_THROW_ON_ERROR);
    $factors = json_decode((string)file_get_contents($opt['factors']), true, 64, JSON_THROW_ON_ERROR);
    if (!is_array($base) || !is_array($factors) || $factors === []) throw new InvalidArgumentException('Спецификация и факторы — объекты JSON.');

    $mem = RitaMemory::open($opt['db']);
    $mem->deploy();
    $lab = new RitaLabDirector($mem, null);
    $bridge = dirname(__DIR__) . '/tools/fea-headless.mjs';

    if ($opt['mode'] === 'dichotomy') {
        if (count($factors) !== 1) throw new InvalidArgumentException('Режим dichotomy — ровно один фактор.');
        $minSafety = (float)$opt['minSafety'];
        $runs = [];
        $feasible = function (float $x) use ($base, $factors, $bridge, $minSafety, &$runs): bool {
            $name = (string)array_key_first($factors);
            $metrics = bridgeMetrics(runBridge($bridge, setPath($base, $name, $x)));
            $runs[] = ['values' => [$name => $x], 'metrics' => $metrics];
            return $metrics['safety'] >= $minSafety;
        };
        $search = $lab->dichotomy($factors, $feasible, (int)$opt['probes']);
        $verdict = $search['verdict'] === 'infeasible' ? 'infeasible' : 'pending';
        $planId = $lab->record($opt['session'], (string)($base['analysis'] ?? 'static'), (string)$opt['hypothesis'], $factors, $runs,
            $verdict, $search['found'] !== null ? (string)$search['found'] : '');
        echo json_encode(['plan' => $planId, 'mode' => $opt['mode'], 'runs' => $runs, 'dichotomy' => $search],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), "\n";
        exit(0);
    }

    if ($opt['mode'] === 'box-behnken') $points = $lab->boxBehnken($factors, (int)$opt['centers']);
    elseif ($opt['mode'] === 'corners') $points = $lab->corners($factors);
    else $points = $lab->lhs($factors, (int)$opt['runs']);

    $runs = [];
    foreach ($points as $point) {
        $spec = $base;
        foreach ((array)$point['values'] as $path => $value) $spec = setPath($spec, (string)$path, (float)$value);
        $res = runBridge($bridge, $spec);
        if ($res === null) { $runs[] = ['values' => $point['values'], 'metrics' => [], 'error' => 'bridge-failed']; continue; }
        $runs[] = ['values' => $point['values'], 'metrics' => bridgeMetrics($res), 'elements' => $res['elements'] ?? null];
    }
    $maximize = [];
    foreach (explode(',', $opt['maximize']) as $m) {
        $m = trim($m);
        if ($m === '') continue;
        if (str_ends_with($m, ':min')) $maximize[substr($m, 0, -4)] = -1;
        else $maximize[str_ends_with($m, ':max') ? substr($m, 0, -4) : $m] = 1;
    }
    $pick = $lab->evaluate($runs, $maximize);
    $planId = $lab->record($opt['session'], (string)($base['analysis'] ?? 'static'), (string)$opt['hypothesis'], $factors, $runs,
        'pending', '');
    $out = ['plan' => $planId, 'mode' => $opt['mode'], 'runs' => $runs, 'best' => $pick['best'], 'pareto' => count($pick['pareto'])];
    if ($opt['converge'] && is_array($pick['best'])) {
        $bestSpec = $base;
        foreach ((array)$pick['best']['values'] as $path => $value) $bestSpec = setPath($bestSpec, (string)$path, (float)$value);
        $fine = runBridge($bridge, $lab->refineMesh($bestSpec, 1.5));
        $mesh = $lab->meshConvergence($pick['best'], $fine ?? [], 0.08);
        $lab->finish($planId, $mesh['verdict'], 'conserve=' . number_format($mesh['conserve'], 6, '.', ''));
        $out['mesh'] = $mesh;
    }
    echo json_encode($out, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), "\n";
} catch (Throwable $e) {
    fwrite(STDERR, $e->getMessage() . "\n");
    exit(1);
}
