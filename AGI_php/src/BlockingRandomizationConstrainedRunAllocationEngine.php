<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.32 — explicit block allocation and reproducible restricted run ordering.
 * The source design is treated as immutable input; this component emits a plan.
 */
final class BlockingRandomizationConstrainedRunAllocationEngine
{
    public const VERSION = 'AL-186.32-PHP-0.1.0';

    public function allocate(array $design, array $blocks, array $options = []): array
    {
        $issues = [];
        try { $this->encode([$design, $blocks, $options]); }
        catch (\\Throwable) { $issues[] = $this->issue('INPUT_NOT_JSON_SERIALIZABLE', 'input'); }
        $runs = $design['runs'] ?? null;
        $columns = $design['matrix_columns'] ?? null;
        if (!is_array($runs) || !array_is_list($runs) || $runs === []) $issues[] = $this->issue('DESIGN_RUNS_REQUIRED', 'design.runs');
        if (!is_array($columns) || !array_is_list($columns) || $columns === []) $issues[] = $this->issue('DESIGN_COLUMNS_REQUIRED', 'design.matrix_columns');
        if (!is_array($blocks) || !array_is_list($blocks) || $blocks === []) $issues[] = $this->issue('BLOCKS_REQUIRED', 'blocks');
        $seed = $options['randomization_seed'] ?? null;
        if ($seed !== null && (!is_string($seed) || trim($seed) === '')) $issues[] = $this->issue('RANDOMIZATION_SEED_INVALID', 'options.randomization_seed');
        $blockIds = [];
        foreach (is_array($blocks) ? $blocks : [] as $i => $block) {
            $path = 'blocks.' . $i;
            if (!is_array($block)) { $issues[] = $this->issue('BLOCK_INVALID', $path); continue; }
            $id = $block['block_id'] ?? null;
            if (!is_string($id) || trim($id) === '') $issues[] = $this->issue('BLOCK_ID_REQUIRED', $path . '.block_id');
            elseif (isset($blockIds[$id])) $issues[] = $this->issue('BLOCK_ID_DUPLICATE', $path . '.block_id');
            else $blockIds[$id] = true;
            $match = $block['match_factor_levels'] ?? [];
            if (!is_array($match) || ($match !== [] && array_is_list($match))) $issues[] = $this->issue('BLOCK_MATCH_RULE_INVALID', $path . '.match_factor_levels');
            $min = $block['min_runs'] ?? 0;
            $max = $block['max_runs'] ?? PHP_INT_MAX;
            if (!is_int($min) || $min < 0) $issues[] = $this->issue('BLOCK_MIN_RUNS_INVALID', $path . '.min_runs');
            if (!is_int($max) || $max < 1 || (is_int($min) && $max < $min)) $issues[] = $this->issue('BLOCK_MAX_RUNS_INVALID', $path . '.max_runs');
            foreach (['allowed_run_ids','prohibited_run_ids'] as $field) {
                if (isset($block[$field]) && (!is_array($block[$field]) || !array_is_list($block[$field]))) $issues[] = $this->issue('BLOCK_RUN_LIST_INVALID', $path . '.' . $field);
            }
        }
        $runIds = [];
        if (is_array($runs)) foreach ($runs as $i => $run) {
            $path = 'design.runs.' . $i;
            if (!is_array($run)) { $issues[] = $this->issue('RUN_INVALID', $path); continue; }
            $id = $run['run_id'] ?? null;
            if (!is_string($id) || trim($id) === '') $issues[] = $this->issue('RUN_ID_REQUIRED', $path . '.run_id');
            elseif (isset($runIds[$id])) $issues[] = $this->issue('RUN_ID_DUPLICATE', $path . '.run_id');
            else $runIds[$id] = true;
            $levels = $run['factor_levels'] ?? null;
            if (!is_array($levels) || ($levels !== [] && array_is_list($levels))) $issues[] = $this->issue('RUN_FACTOR_LEVELS_INVALID', $path . '.factor_levels');
            foreach (is_array($columns) ? $columns : [] as $column) {
                if (!is_string($column) || !is_array($levels) || !array_key_exists($column, $levels)) $issues[] = $this->issue('RUN_FACTOR_COLUMN_MISSING', $path . '.factor_levels.' . (string)$column);
            }
        }
        if ($issues !== []) return $this->report('INVALID_INPUT', $issues, null);

        $runById = [];
        foreach ($runs as $run) $runById[$run['run_id']] = $run;
        $normalizedBlocks = [];
        foreach ($blocks as $block) {
            $match = $block['match_factor_levels'] ?? [];
            foreach ($match as $factor => $_) {
                if (!in_array($factor, $columns, true)) $issues[] = $this->issue('BLOCK_MATCH_FACTOR_UNKNOWN', 'blocks.' . $block['block_id'] . '.match_factor_levels.' . $factor);
            }
            foreach (array_merge($block['allowed_run_ids'] ?? [], $block['prohibited_run_ids'] ?? []) as $runId) {
                if (!is_string($runId) || !isset($runById[$runId])) $issues[] = $this->issue('BLOCK_REFERENCES_UNKNOWN_RUN', 'blocks.' . $block['block_id']);
            }
            $normalizedBlocks[] = [
                'block_id' => $block['block_id'],
                'match_factor_levels' => $match,
                'min_runs' => $block['min_runs'] ?? 0,
                'max_runs' => $block['max_runs'] ?? PHP_INT_MAX,
                'allowed_run_ids' => $block['allowed_run_ids'] ?? null,
                'prohibited_run_ids' => $block['prohibited_run_ids'] ?? [],
            ];
        }
        if ($issues !== []) return $this->report('INVALID_INPUT', $issues, null);

        $assigned = [];
        $members = [];
        foreach ($normalizedBlocks as $block) $members[$block['block_id']] = [];
        foreach ($runs as $run) {
            $eligible = [];
            foreach ($normalizedBlocks as $block) {
                if ($this->matches($run, $block)) $eligible[] = $block['block_id'];
            }
            if (count($eligible) === 0) {
                $issues[] = $this->issue('RUN_HAS_NO_ELIGIBLE_BLOCK', 'runs.' . $run['run_id']);
            } elseif (count($eligible) > 1) {
                $issues[] = $this->issue('RUN_BLOCK_MATCH_AMBIGUOUS', 'runs.' . $run['run_id']);
            } else {
                $blockId = $eligible[0];
                $members[$blockId][] = $run;
                $assigned[$run['run_id']] = $blockId;
            }
        }
        if ($issues !== []) return $this->report('INFEASIBLE', $issues, null);

        foreach ($normalizedBlocks as $block) {
            $count = count($members[$block['block_id']]);
            if ($count < $block['min_runs']) $issues[] = $this->issue('BLOCK_MINIMUM_NOT_MET', 'blocks.' . $block['block_id']);
            if ($count > $block['max_runs']) $issues[] = $this->issue('BLOCK_CAPACITY_EXCEEDED', 'blocks.' . $block['block_id']);
            $allowed = $block['allowed_run_ids'];
            foreach ($members[$block['block_id']] as $run) {
                if ($allowed !== null && !in_array($run['run_id'], $allowed, true)) $issues[] = $this->issue('RUN_NOT_ALLOWED_IN_BLOCK', 'runs.' . $run['run_id']);
                if (in_array($run['run_id'], $block['prohibited_run_ids'], true)) $issues[] = $this->issue('RUN_PROHIBITED_IN_BLOCK', 'runs.' . $run['run_id']);
            }
        }
        if ($issues !== []) return $this->report('INFEASIBLE', $issues, null);

        $blockReports = [];
        $globalOrder = [];
        foreach ($normalizedBlocks as $block) {
            $blockId = $block['block_id'];
            $blockRuns = $members[$blockId];
            if ($seed !== null) {
                usort($blockRuns, function ($a, $b) use ($seed, $blockId): int {
                    $ka = hash('sha256', $seed . "\0" . $blockId . "\0" . $this->encode($a));
                    $kb = hash('sha256', $seed . "\0" . $blockId . "\0" . $this->encode($b));
                    return strcmp($ka, $kb);
                });
            } else {
                usort($blockRuns, fn($a,$b) => strcmp($a['run_id'], $b['run_id']));
            }
            $ordered = [];
            foreach ($blockRuns as $i => $run) {
                $entry = [
                    'global_run_number' => count($globalOrder) + 1,
                    'block_run_number' => $i + 1,
                    'block_id' => $blockId,
                    'source_run_id' => $run['run_id'],
                    'source_run' => $run,
                ];
                $ordered[] = $entry;
                $globalOrder[] = $entry;
            }
            $blockReports[] = [
                'block_id' => $blockId,
                'run_count' => count($ordered),
                'minimum_runs' => $block['min_runs'],
                'maximum_runs' => $block['max_runs'],
                'runs' => $ordered,
                'factor_level_counts' => $this->levelCounts($blockRuns, $columns),
            ];
        }
        $balance = $this->balanceReport($blockReports, $columns);
        $allocation = [
            'allocation_id' => 'ALLOC-' . substr(hash('sha256', $this->encode([
                'source_design_id' => $design['design_id'] ?? null,
                'blocks' => $normalizedBlocks,
                'seed' => $seed,
                'ordered_runs' => $globalOrder,
            ])), 0, 20),
            'source_design_id' => $design['design_id'] ?? null,
            'source_design_fingerprint' => hash('sha256', $this->encode($design)),
            'source_design_mutated' => false,
            'block_count' => count($blockReports),
            'run_count' => count($globalOrder),
            'blocks' => $blockReports,
            'ordered_runs' => $globalOrder,
            'balance_diagnostics' => $balance,
            'randomization' => [
                'applied_within_blocks' => $seed !== null,
                'between_block_order_randomized' => false,
                'algorithm' => $seed === null ? 'STABLE_RUN_ID_ORDER_WITHIN_DECLARED_BLOCKS' : 'SHA256_SORT_BY_SEED_BLOCK_AND_CANONICAL_RUN',
                'seed' => $seed,
                'cryptographically_random' => false,
                'randomization_scope' => 'WITHIN_BLOCK_ONLY',
            ],
            'allocation_constraints_enforced' => true,
            'statistical_block_effect_model_fitted' => false,
            'confounding_proven_absent' => false,
            'execution_authorized' => false,
            'human_approval_required' => true,
        ];
        return $this->report('ALLOCATED', [], $allocation);
    }

    private function matches(array $run, array $block): bool
    {
        if ($block['allowed_run_ids'] !== null && !in_array($run['run_id'], $block['allowed_run_ids'], true)) return false;
        if (in_array($run['run_id'], $block['prohibited_run_ids'], true)) return false;
        foreach ($block['match_factor_levels'] as $factor => $value) {
            if (!array_key_exists($factor, $run['factor_levels']) || $run['factor_levels'][$factor] !== $value) return false;
        }
        return true;
    }

    private function levelCounts(array $runs, array $columns): array
    {
        $counts = [];
        foreach ($columns as $column) {
            $counts[$column] = [];
            foreach ($runs as $run) {
                $key = $this->encode($run['factor_levels'][$column]);
                $label = (string)$run['factor_levels'][$column];
                if (!isset($counts[$column][$key])) $counts[$column][$key] = ['level' => $run['factor_levels'][$column], 'count' => 0];
                $counts[$column][$key]['count']++;
            }
            $counts[$column] = array_values($counts[$column]);
        }
        return $counts;
    }

    private function balanceReport(array $blocks, array $columns): array
    {
        $report = [];
        foreach ($columns as $column) {
            $levels = [];
            foreach ($blocks as $block) foreach ($block['factor_level_counts'][$column] as $entry) {
                $key = $this->encode($entry['level']);
                $levels[$key]['level'] = $entry['level'];
                $levels[$key]['counts_by_block'][$block['block_id']] = $entry['count'];
            }
            foreach ($levels as &$entry) foreach ($blocks as $block) {
                $entry['counts_by_block'][$block['block_id']] ??= 0;
            }
            unset($entry);
            $ranges = [];
            foreach ($levels as $entry) {
                $values = array_values($entry['counts_by_block']);
                $ranges[] = max($values) - min($values);
            }
            $report[$column] = [
                'level_counts_by_block' => array_values($levels),
                'maximum_count_range_across_blocks' => $ranges === [] ? 0 : max($ranges),
                'is_balanced' => $ranges === [] ? true : max($ranges) === 0,
                'interpretation' => 'DESCRIPTIVE_DIAGNOSTIC_ONLY_NOT_A_DESIGN_OPTIMALITY_CLAIM',
            ];
        }
        return $report;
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
    private function report(string $status,array $issues,?array $result):array{return ['schema_id'=>'ithink.blocking-randomization-allocation-report','schema_version'=>'1.0.0','engine_version'=>self::VERSION,'status'=>$status,'issue_count'=>count($issues),'issues'=>$issues,'result'=>$result];}
}
