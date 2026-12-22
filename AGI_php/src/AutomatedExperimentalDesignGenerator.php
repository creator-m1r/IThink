<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.31 — bounded, deterministic generation of factorial DOE candidates.
 * Generated matrices are proposals only and never authorize physical execution.
 */
final class AutomatedExperimentalDesignGenerator
{
    public const VERSION = 'AL-186.31-PHP-0.1.0';

    public function generate(array $factors, array $options = []): array
    {
        $issues = [];
        if (!array_is_list($factors) || $factors === []) $issues[] = $this->issue('FACTORS_REQUIRED', 'factors');
        $ids = [];
        foreach ($factors as $i => $factor) {
            $path = 'factors.' . $i;
            if (!is_array($factor)) { $issues[] = $this->issue('FACTOR_INVALID', $path); continue; }
            $id = $factor['factor_id'] ?? null;
            if (!is_string($id) || trim($id) === '') $issues[] = $this->issue('FACTOR_ID_REQUIRED', $path . '.factor_id');
            elseif (isset($ids[$id])) $issues[] = $this->issue('FACTOR_ID_DUPLICATE', $path . '.factor_id');
            else $ids[$id] = true;
            if (!is_array($factor['levels'] ?? null) || !array_is_list($factor['levels']) || count($factor['levels']) < 2) {
                $issues[] = $this->issue('FACTOR_LEVELS_INVALID', $path . '.levels');
            } else {
                foreach ($factor['levels'] as $level) {
                    if (!is_scalar($level) || is_bool($level) || (is_string($level) && trim($level) === '') || (is_float($level) && !is_finite($level))) {
                        $issues[] = $this->issue('FACTOR_LEVEL_INVALID', $path . '.levels');
                    }
                }
            }
        }
        $type = $options['design_type'] ?? 'FULL_FACTORIAL';
        if (!in_array($type, ['FULL_FACTORIAL', 'FRACTIONAL_FACTORIAL'], true)) $issues[] = $this->issue('DESIGN_TYPE_INVALID', 'options.design_type');
        $replicates = $options['replicates'] ?? 1;
        if (!is_int($replicates) || $replicates < 1) $issues[] = $this->issue('REPLICATES_INVALID', 'options.replicates');
        $maxRuns = $options['max_runs'] ?? 10000;
        if (!is_int($maxRuns) || $maxRuns < 1) $issues[] = $this->issue('MAX_RUNS_INVALID', 'options.max_runs');
        $seed = $options['randomization_seed'] ?? null;
        if ($seed !== null && (!is_string($seed) || trim($seed) === '')) $issues[] = $this->issue('RANDOMIZATION_SEED_INVALID', 'options.randomization_seed');

        $factorIds = array_keys($ids);
        $generators = $options['fractional_generators'] ?? [];
        if (!is_array($generators) || ($generators !== [] && array_is_list($generators))) $issues[] = $this->issue('GENERATORS_INVALID', 'options.fractional_generators');
        if ($type === 'FRACTIONAL_FACTORIAL') {
            if ($factors !== [] && count(array_filter($factors, fn($f) => is_array($f) && count($f['levels'] ?? []) === 2)) !== count($factors)) {
                $issues[] = $this->issue('FRACTIONAL_REQUIRES_TWO_LEVEL_FACTORS', 'factors');
            }
            foreach ($generators as $target => $generator) {
                if (!is_string($target) || !isset($ids[$target])) $issues[] = $this->issue('GENERATOR_TARGET_UNKNOWN', 'options.fractional_generators.' . (string)$target);
                if (!is_array($generator) || !is_array($generator['factors'] ?? null) || !array_is_list($generator['factors']) || ($generator['factors'] ?? []) === []) {
                    $issues[] = $this->issue('GENERATOR_FACTORS_INVALID', 'options.fractional_generators.' . (string)$target);
                    continue;
                }
                if (!in_array($generator['sign'] ?? 1, [-1, 1], true)) $issues[] = $this->issue('GENERATOR_SIGN_INVALID', 'options.fractional_generators.' . (string)$target . '.sign');
                $seenSources = [];
                foreach ($generator['factors'] as $source) {
                    if (!is_string($source) || !isset($ids[$source]) || $source === $target) {
                        $issues[] = $this->issue('GENERATOR_SOURCE_INVALID', 'options.fractional_generators.' . (string)$target . '.factors');
                    } elseif (isset($seenSources[$source])) {
                        $issues[] = $this->issue('GENERATOR_SOURCE_DUPLICATE', 'options.fractional_generators.' . (string)$target . '.factors');
                    } else {
                        $seenSources[$source] = true;
                    }
                }
            }
        } elseif ($generators !== []) {
            $issues[] = $this->issue('GENERATORS_REQUIRE_FRACTIONAL_DESIGN', 'options.fractional_generators');
        }
        foreach ($generators as $target => $generator) {
            if (is_string($target) && in_array($target, $factorIds, true) && is_array($generator)) {
                foreach ($generator['factors'] ?? [] as $source) {
                    if ($source === $target || isset($generators[$source])) $issues[] = $this->issue('GENERATOR_DEPENDENCY_CYCLE_OR_CHAIN_UNSUPPORTED', 'options.fractional_generators.' . $target);
                }
            }
        }
        if ($issues !== []) return $this->report('INVALID_INPUT', $issues, null);

        $baseIds = array_values(array_filter($factorIds, fn($id) => !array_key_exists($id, $generators)));
        if ($type === 'FRACTIONAL_FACTORIAL' && $generators === []) return $this->report('INVALID_INPUT', [$this->issue('FRACTIONAL_GENERATORS_REQUIRED', 'options.fractional_generators')], null);
        $baseFactors = array_values(array_filter($factors, fn($f) => in_array($f['factor_id'], $baseIds, true)));
        $baseCount = 1;
        foreach ($baseFactors as $factor) {
            $baseCount *= count($factor['levels']);
            if ($baseCount > $maxRuns) return $this->report('RUN_LIMIT_EXCEEDED', [$this->issue('BASE_DESIGN_EXCEEDS_MAX_RUNS', 'options.max_runs')], null);
        }
        $rawRows = [[]];
        foreach ($baseFactors as $factor) {
            $expanded = [];
            foreach ($rawRows as $row) foreach ($factor['levels'] as $level) {
                $next = $row; $next[$factor['factor_id']] = $level; $expanded[] = $next;
            }
            $rawRows = $expanded;
        }
        if ($type === 'FRACTIONAL_FACTORIAL') {
            foreach ($rawRows as &$row) {
                foreach ($generators as $target => $generator) {
                    $product = (int)($generator['sign'] ?? 1);
                    foreach ($generator['factors'] as $source) {
                        $sourceFactor = null;
                        foreach ($factors as $f) if ($f['factor_id'] === $source) { $sourceFactor = $f; break; }
                        $index = array_search($row[$source], $sourceFactor['levels'], true);
                        $product *= ($index === 0 ? -1 : 1);
                    }
                    $targetFactor = null;
                    foreach ($factors as $f) if ($f['factor_id'] === $target) { $targetFactor = $f; break; }
                    $row[$target] = $targetFactor['levels'][$product === -1 ? 0 : 1];
                }
            }
            unset($row);
        }
        foreach ($rawRows as &$row) {
            $ordered = [];
            foreach ($factorIds as $id) $ordered[$id] = $row[$id];
            $row = $ordered;
        }
        unset($row);
        $baseRunCount = count($rawRows);
        if ($baseRunCount * $replicates > $maxRuns) return $this->report('RUN_LIMIT_EXCEEDED', [$this->issue('REPLICATED_DESIGN_EXCEEDS_MAX_RUNS', 'options.max_runs')], null);

        $expandedRuns = [];
        for ($rep = 1; $rep <= $replicates; $rep++) foreach ($rawRows as $row) {
            $expandedRuns[] = ['treatment' => $row, 'replicate' => $rep];
        }
        $schedule = $expandedRuns;
        if ($seed !== null) {
            usort($schedule, function ($a, $b) use ($seed): int {
                $ka = hash('sha256', $seed . "\0" . $this->encode($a));
                $kb = hash('sha256', $seed . "\0" . $this->encode($b));
                return strcmp($ka, $kb);
            });
        }
        $runs = [];
        foreach ($schedule as $i => $item) $runs[] = [
            'run_number' => $i + 1,
            'run_id' => 'RUN-' . str_pad((string)($i + 1), 6, '0', STR_PAD_LEFT),
            'replicate' => $item['replicate'],
            'factor_levels' => $item['treatment'],
        ];

        $alias = $this->aliasStructure($factorIds, $generators);
        $matrix = array_map(fn($run) => array_values(array_map(fn($id) => $run['factor_levels'][$id], $factorIds)), $runs);
        $result = [
            'design_id' => 'DOE-' . substr(hash('sha256', $this->encode(['factors'=>$factors,'options'=>$options,'runs'=>$runs])), 0, 20),
            'design_type' => $type,
            'factor_order' => $factorIds,
            'base_run_count' => $baseRunCount,
            'replicate_count' => $replicates,
            'total_run_count' => count($runs),
            'runs' => $runs,
            'matrix_columns' => $factorIds,
            'matrix' => $matrix,
            'fractional_generators' => $generators,
            'defining_relation' => $alias['defining_relation'],
            'alias_groups_main_and_two_factor' => $alias['alias_groups'],
            'design_resolution' => $alias['resolution'],
            'randomization' => [
                'applied' => $seed !== null,
                'algorithm' => $seed === null ? 'NONE' : 'SHA256_SORT_BY_SEED_AND_RUN_CANONICAL_JSON',
                'seed' => $seed,
                'cryptographically_random' => false,
            ],
            'blocking' => ['implemented' => false, 'reason' => 'BLOCKING_REQUIRES_EXPLICIT_BLOCK_MODEL_AND_VALIDATION'],
            'execution_authorized' => false,
            'human_approval_required' => true,
            'statistical_power_estimated' => false,
            'response_model_fitted' => false,
        ];
        return $this->report('GENERATED', [], $result);
    }

    private function aliasStructure(array $factorIds, array $generators): array
    {
        // Each defining word carries its sign. Discarding signs would lose the
        // distinction between positive and negative alias relationships.
        $words = ['' => ['factors' => [], 'sign' => 1]];
        foreach ($generators as $target => $generator) {
            $factors = array_values(array_unique(array_merge([$target], $generator['factors'])));
            sort($factors, SORT_STRING);
            $generatorSign = (int)($generator['sign'] ?? 1);
            $snapshot = $words;
            foreach ($snapshot as $entry) {
                $xor = array_values(array_unique(array_merge(
                    array_diff($entry['factors'], $factors),
                    array_diff($factors, $entry['factors'])
                )));
                sort($xor, SORT_STRING);
                $key = implode('*', $xor);
                $words[$key] = ['factors' => $xor, 'sign' => $entry['sign'] * $generatorSign];
            }
        }
        $nonIdentity = array_values(array_filter($words, fn($entry) => count($entry['factors']) > 0));
        $resolution = $nonIdentity === [] ? 'INFINITY' : min(array_map(fn($entry) => count($entry['factors']), $nonIdentity));
        $defining = [];
        foreach ($words as $entry) {
            $term = $entry['factors'] === [] ? 'I' : implode('*', $entry['factors']);
            $defining[] = ($entry['sign'] < 0 ? '- ' : '+ ') . $term;
        }

        $effects = [];
        foreach ($factorIds as $id) $effects[] = [$id];
        for ($i = 0; $i < count($factorIds); $i++) {
            for ($j = $i + 1; $j < count($factorIds); $j++) $effects[] = [$factorIds[$i], $factorIds[$j]];
        }
        $aliasGroups = [];
        foreach ($effects as $effect) {
            $members = [];
            foreach ($words as $entry) {
                $alias = array_values(array_unique(array_merge(
                    array_diff($effect, $entry['factors']),
                    array_diff($entry['factors'], $effect)
                )));
                sort($alias, SORT_STRING);
                $label = $alias === [] ? 'I' : implode('*', $alias);
                $members[] = ($entry['sign'] < 0 ? '- ' : '+ ') . $label;
            }
            sort($members, SORT_STRING);
            $aliasGroups[] = [
                'requested_effect' => implode('*', $effect),
                'alias_class' => array_values(array_unique($members)),
            ];
        }
        return [
            'defining_relation' => $defining,
            'resolution' => $resolution,
            'alias_groups' => $aliasGroups,
        ];
    }

    private function encode(mixed $value): string
    {
        return json_encode($this->canonicalize($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
    }
    private function canonicalize(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (array_is_list($value)) return array_map(fn($v)=>$this->canonicalize($v),$value);
        $keys=array_keys($value); usort($keys,fn($a,$b)=>strcmp((string)$a,(string)$b));
        $out=[]; foreach($keys as $key)$out[$key]=$this->canonicalize($value[$key]); return $out;
    }
    private function issue(string $code,string $path):array{return ['code'=>$code,'path'=>$path];}
    private function report(string $status,array $issues,?array $result):array{return ['schema_id'=>'ithink.automated-experimental-design-report','schema_version'=>'1.0.0','engine_version'=>self::VERSION,'status'=>$status,'issue_count'=>count($issues),'issues'=>$issues,'result'=>$result];}
}
