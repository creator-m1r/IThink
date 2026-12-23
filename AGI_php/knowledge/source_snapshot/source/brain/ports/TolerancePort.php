<?php
declare(strict_types=1);

require_once __DIR__ . '/../competences/engineering/solvers/RitaToleranceChain.php';
require_once __DIR__ . '/../competences/engineering/solvers/RitaRobustSweep.php';

/**
 * Порт размерных цепей (RitaToleranceChain, f6-2-1/f6-2-2/f6-2-3): сборка — детали с именованными гранями (положение
 * `at` и отклонения `es`/`ei` по оси) и сопряжения `coincident`/`distance`/`offset`/`flush` — уходит в решатель, а
 * обратно приходит граф осей и замкнутые 1D-цепи с замыкающим звеном и допуском по контракту solver.tol. Действие
 * `extract` — только извлечение; `solve_assembly` дополнительно проверяет наименьший и наибольший зазор по пределам
 * `target_gap_min`/`target_gap_max`, а в режиме `probabilistic` считает вероятностный допуск ГОСТ 16320 и долю выхода
 * за поле; `select_fits` подбирает посадку ГОСТ 25346/25347 по функции сопряжения; `robust_sweep` (RitaRobustSweep) —
 * матрица чувствительностей зазора к размерам и отклонениям звеньев и тест перегрузки ±20 % (рост всех отклонений на
 * 20 %). Справочник посадок `rita_eng_fit` порт читает сам (индексированно, с пересмотром по поколению таблицы) —
 * данные берутся из картины мира, а не из кода.
 *
 * Кроме сборки порт принимает и плоский вход документа 10 (`{chain_links, target_gap_min, target_gap_max, mode}`)
 * без действия и сборки: готовая цепь звеньев уходит прямо в `RitaToleranceChain::solve`. Каждая подобранная посадка
 * несёт и классы ГОСТ (`hole_class`/`shaft_class`), и имена сторон (`hole`/`shaft`) для чертёжной разметки ЕСКД
 * (`assets/js/cad/fits.mjs`, `cad-gdt.mjs`) — так расчёт допусков переносится на лист без ручного ввода.
 */
final class TolerancePort extends RitaPort
{
    public const NAME = 'solver.tol';
    public const AREA = '';
    public const ABOUT = '';
    public const IN = ['action' => '?string', 'assembly' => '?array', 'chain_links' => '?array', 'options' => '?array', 'need' => '?array'];
    public const OUT = 'solver-tol';
    public const USES = [];
    public const FILES = ['Rita/brain/competences/engineering/solvers/RitaToleranceChain.php', 'Rita/brain/competences/engineering/solvers/RitaRobustSweep.php', 'Rita/docs/84-ENG-SOLVERS.md'];
    public const SAMPLE = ['action' => 'extract', 'assembly' => [
        'parts' => [
            ['id' => 'housing', 'features' => [
                'left' => ['axis' => 'x', 'at' => 0.0],
                'right' => ['axis' => 'x', 'at' => 100.0, 'es' => 0.1, 'ei' => -0.1],
            ]],
            ['id' => 'shaft', 'features' => [
                'shoulder' => ['axis' => 'x', 'at' => 0.0, 'es' => 0.05, 'ei' => -0.05],
                'end' => ['axis' => 'x', 'at' => 99.5],
            ]],
        ],
        'mates' => [
            ['id' => 'm1', 'kind' => 'coincident', 'bodyA' => 'housing', 'a' => 'left', 'bodyB' => 'shaft', 'b' => 'shoulder'],
            ['id' => 'm2', 'kind' => 'coincident', 'bodyA' => 'housing', 'a' => 'right', 'bodyB' => 'shaft', 'b' => 'end'],
        ],
    ]];

    /** @var list<array>|null справочник посадок из картины мира */
    private ?array $fitCache = null;
    private string $fitGen = '';

    protected function run(array $in): mixed
    {
        $action = strtolower(trim((string)($in['action'] ?? '')));
        $options = (array)($in['options'] ?? []);
        $solver = new RitaToleranceChain();

        // Плоский вход документа 10: цепь звеньев и пределы зазора — без действия и сборки (f6-2-4).
        if (($action === '' || $action === 'solve') && (isset($in['chain_links']) || isset($in['links']))) {
            return $this->solveChain($solver, $in, $options);
        }

        $assembly = (array)($in['assembly'] ?? []);

        if ($action === 'select_fits') {
            $need = (array)($in['need'] ?? $options['need'] ?? []);
            $catalog = $options['fits'] ?? null;
            if (!is_array($catalog)) $catalog = $this->fitCatalog();
            return $solver->selectFits($need, $catalog);
        }

        if ($action === 'robust_sweep') return $this->robustSweep($solver, $assembly, $options);

        if (!array_key_exists('fits', $options)) $options['fits'] = $this->fitCatalog();
        return match ($action) {
            'extract' => $solver->extract($assembly, $options),
            'solve_assembly' => $solver->solveAssembly($assembly, $options),
            default => throw new InvalidArgumentException('solver.tol: unknown action'),
        };
    }

    /**
     * Плоский вход документа 10 (`{chain_links, target_gap_min, target_gap_max, mode}`) — готовая 1D-цепь без
     * сборки: звенья `[nominal, es, ei, sign]` уходят прямо в `RitaToleranceChain::solve`, пределы зазора — в
     * абсолютные границы. Ключи режима (`mode`, `risk`, `scatter`) берутся из входа, затем из `options`.
     * @return array
     */
    private function solveChain(RitaToleranceChain $solver, array $in, array $options): array
    {
        $links = $in['chain_links'] ?? $in['links'] ?? [];
        $chain = ['links' => is_array($links) ? array_values($links) : []];
        foreach (['mode', 'risk', 'scatter'] as $key) {
            if (array_key_exists($key, $in)) $chain[$key] = $in[$key];
            elseif (array_key_exists($key, $options)) $chain[$key] = $options[$key];
        }
        $gaps = [];
        $min = $in['target_gap_min'] ?? $in['gap_min'] ?? $options['target_gap_min'] ?? $options['gap_min'] ?? null;
        $max = $in['target_gap_max'] ?? $in['gap_max'] ?? $options['target_gap_max'] ?? $options['gap_max'] ?? null;
        if ($min !== null) $gaps['gap_min'] = $min;
        if ($max !== null) $gaps['gap_max'] = $max;
        $result = $solver->solve($chain, $gaps === [] ? null : $gaps);
        $result['fits'] = [];
        return $result;
    }

    /**
     * Матрица чувствительностей зазора к размерам и отклонениям звеньев цепи и тест перегрузки (f6-2-3). Условия
     * `gap_low = gap_min − наименьший зазор` и `gap_high = наибольший зазор − gap_max` собираются выражением по
     * переменным-звеньям (`n<i>` номинал, `es<i>`/`ei<i>` отклонения) по знаку ξᵢ: при ξ = +1 в нижнюю границу
     * входит `n + ei`, в верхнюю `n + es`; при ξ = −1 знак обратный. Нагрузки — отклонения всех звеньев: их рост на
     * 20 % (по умолчанию) показывает запас до отказа по процессу. Цепь берётся из `extract` (первая не прошедшая
     * пределы), пределы `target_gap_min`/`target_gap_max` обязательны.
     */
    private function robustSweep(RitaToleranceChain $solver, array $assembly, array $options): array
    {
        $gapMin = $this->bound($options['target_gap_min'] ?? ($assembly['target_gap_min'] ?? null));
        $gapMax = $this->bound($options['target_gap_max'] ?? ($assembly['target_gap_max'] ?? null));
        if ($gapMin === null && $gapMax === null) return $this->robustFail('gap_bounds');

        $ex = $solver->extract($assembly, $options);
        if (($ex['ok'] ?? false) !== true) return $this->robustFail((string)($ex['error'] ?? 'input'));
        $chains = $ex['chains'] ?? [];
        if ($chains === []) return $this->robustFail('chain');

        $chain = null;
        if (isset($options['chain']) && is_numeric($options['chain']) && isset($chains[(int)$options['chain']])) {
            $chain = $chains[(int)$options['chain']];
        } else {
            foreach ($chains as $c) if (($c['pass'] ?? null) === false) { $chain = $c; break; }
            if ($chain === null) $chain = $chains[0];
        }
        $links = array_values((array)($chain['links'] ?? []));
        if ($links === []) return $this->robustFail('chain');

        $variables = [];
        $minTerms = [];
        $maxTerms = [];
        $loads = [];
        foreach ($links as $i => $link) {
            $n = 'n' . $i;
            $es = 'es' . $i;
            $ei = 'ei' . $i;
            $variables[] = ['name' => $n, 'value' => (float)($link['nominal'] ?? 0.0), 'kind' => 'size'];
            $variables[] = ['name' => $es, 'value' => (float)($link['es'] ?? 0.0), 'kind' => 'deviation'];
            $variables[] = ['name' => $ei, 'value' => (float)($link['ei'] ?? 0.0), 'kind' => 'deviation'];
            if ((int)($link['sign'] ?? 1) === 1) {
                $minTerms[] = '(' . $n . ' + ' . $ei . ')';
                $maxTerms[] = '(' . $n . ' + ' . $es . ')';
            } else {
                $minTerms[] = '-(' . $n . ' + ' . $es . ')';
                $maxTerms[] = '-(' . $n . ' + ' . $ei . ')';
            }
            $loads[] = $es;
            $loads[] = $ei;
        }

        $constraints = [];
        if ($gapMin !== null) {
            $constraints[] = ['name' => 'gap_low', 'kind' => 'clearance',
                'expression' => RitaRobustSweep::number($gapMin) . ' - (' . implode(' + ', $minTerms) . ')'];
        }
        if ($gapMax !== null) {
            $constraints[] = ['name' => 'gap_high', 'kind' => 'clearance',
                'expression' => '(' . implode(' + ', $maxTerms) . ') - ' . RitaRobustSweep::number($gapMax)];
        }

        $model = ['variables' => $variables, 'constraints' => $constraints, 'loads' => $loads];
        $sweepOptions = [];
        foreach (['load_factor', 'robust_margin'] as $key) if (isset($options[$key])) $sweepOptions[$key] = $options[$key];
        return (new RitaRobustSweep())->sweep($model, $sweepOptions);
    }

    private function bound(mixed $value): ?float
    {
        if (is_bool($value) || $value === null || !is_numeric($value)) return null;
        $n = (float)$value;
        return is_finite($n) ? $n : null;
    }

    /** @return array */
    private function robustFail(string $error): array
    {
        return ['ok' => false, 'error' => $error, 'warnings' => [], 'variables' => [], 'constraints' => [],
            'jacobian' => [], 'gradients' => [], 'loads' => [], 'overload' => null, 'robustness' => null];
    }

    /**
     * Справочник рекомендуемых посадок `rita_eng_fit` из картины мира. Читается одним индексированным запросом и
     * пересматривается только при смене поколения таблицы (`mem->tableGen`), поэтому подбор в цикле по кандидатам
     * не читает базу повторно. Таблицы нет (снимок без инженерных знаний) — пустой справочник, без падения.
     * @return list<array>
     */
    private function fitCatalog(): array
    {
        try {
            $gen = $this->ctx->mem->tableGen('rita_eng_fit');
            if ($this->fitCache === null || $this->fitGen !== $gen) {
                $rows = $this->ctx->mem->rows(
                    'SELECT designation, hole_class, shaft_class, application, clearance_min_um, clearance_max_um '
                    . 'FROM rita_eng_fit WHERE verified = 1 ORDER BY designation');
                $this->fitCache = array_values($rows);
                $this->fitGen = $gen;
            }
            return $this->fitCache;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** Паспорт: область и назначение берутся из контракта (JSON — данные), потому что в PHP им места нет. */
    public static function passport(): array
    {
        $p = parent::passport();
        $file = dirname(__DIR__, 3) . '/Rita/contracts/solver-tol.json';
        $c = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
        if (is_array($c)) { $p['area'] = (string)($c['area'] ?? ''); $p['about'] = (string)($c['about'] ?? ''); }
        return $p;
    }
}
