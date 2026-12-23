<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.33 — deterministic construction of nested experimental-unit hierarchies.
 * This component constructs allocation structure; it does not fit a statistical model.
 */
final class SplitPlotMultiStageExperimentalDesignEngine
{
    public const VERSION = 'AL-186.33-PHP-0.1.0';

    public function generate(array $unitLevels, array $factors, array $options = []): array
    {
        $issues = [];
        try { $this->canonicalJson([$unitLevels, $factors, $options]); }
        catch (\Throwable) { return $this->report('INVALID_INPUT', [$this->issue('INPUT_NOT_JSON_SERIALIZABLE', 'input')], null); }
        if (!array_is_list($unitLevels) || $unitLevels === []) $issues[] = $this->issue('UNIT_LEVELS_REQUIRED', 'unit_levels');
        if (!array_is_list($factors)) $issues[] = $this->issue('FACTORS_MUST_BE_LIST', 'factors');
        $seed = $options['randomization_seed'] ?? null;
        if ($seed !== null && (!is_string($seed) || trim($seed) === '')) $issues[] = $this->issue('RANDOMIZATION_SEED_INVALID', 'options.randomization_seed');
        $maxUnits = $options['max_unit_count'] ?? 10000;
        $maxRuns = $options['max_run_count'] ?? 10000;
        if (!is_int($maxUnits) || $maxUnits < 1) $issues[] = $this->issue('MAX_UNIT_COUNT_INVALID', 'options.max_unit_count');
        if (!is_int($maxRuns) || $maxRuns < 1) $issues[] = $this->issue('MAX_RUN_COUNT_INVALID', 'options.max_run_count');

        $levelIds = [];
        foreach (is_array($unitLevels) ? $unitLevels : [] as $i => $level) {
            $path = 'unit_levels.' . $i;
            if (!is_array($level)) { $issues[] = $this->issue('UNIT_LEVEL_INVALID', $path); continue; }
            $id = $level['unit_level_id'] ?? null;
            if (!is_string($id) || trim($id) === '') $issues[] = $this->issue('UNIT_LEVEL_ID_REQUIRED', $path . '.unit_level_id');
            elseif (isset($levelIds[$id])) $issues[] = $this->issue('UNIT_LEVEL_ID_DUPLICATE', $path . '.unit_level_id');
            else $levelIds[$id] = $i;
            $parent = $level['parent_unit_level_id'] ?? null;
            if ($i === 0 && $parent !== null) $issues[] = $this->issue('ROOT_PARENT_MUST_BE_NULL', $path . '.parent_unit_level_id');
            if ($i > 0 && (!is_string($parent) || !isset($levelIds[$parent]) || $levelIds[$parent] >= $i)) $issues[] = $this->issue('PARENT_LEVEL_MUST_PRECEDE_CHILD', $path . '.parent_unit_level_id');
            $rep = $level['replicates_per_parent'] ?? 1;
            if (!is_int($rep) || $rep < 1) $issues[] = $this->issue('REPLICATES_INVALID', $path . '.replicates_per_parent');
            if (!in_array($level['unit_type'] ?? null, ['WHOLE_PLOT','SUBPLOT','SUB_SUBPLOT','BATCH','LOT','SAMPLE','CUSTOM'], true)) $issues[] = $this->issue('UNIT_TYPE_INVALID', $path . '.unit_type');
        }

        $factorIds = [];
        foreach (is_array($factors) ? $factors : [] as $i => $factor) {
            $path = 'factors.' . $i;
            if (!is_array($factor)) { $issues[] = $this->issue('FACTOR_INVALID', $path); continue; }
            $id = $factor['factor_id'] ?? null;
            if (!is_string($id) || trim($id) === '') $issues[] = $this->issue('FACTOR_ID_REQUIRED', $path . '.factor_id');
            elseif (isset($factorIds[$id])) $issues[] = $this->issue('FACTOR_ID_DUPLICATE', $path . '.factor_id');
            else $factorIds[$id] = true;
            $levelId = $factor['unit_level_id'] ?? null;
            if (!is_string($levelId) || !isset($levelIds[$levelId])) $issues[] = $this->issue('FACTOR_UNIT_LEVEL_UNKNOWN', $path . '.unit_level_id');
            $values = $factor['levels'] ?? null;
            if (!is_array($values) || !array_is_list($values) || $values === []) $issues[] = $this->issue('FACTOR_LEVELS_REQUIRED', $path . '.levels');
            elseif (count($values) !== count(array_unique(array_map(fn($v)=>$this->canonicalJson($v), $values)))) $issues[] = $this->issue('FACTOR_LEVEL_DUPLICATE', $path . '.levels');
        }
        if ($issues !== []) return $this->report('INVALID_INPUT', $issues, null);

        $factorsByLevel = [];
        foreach ($factors as $factor) $factorsByLevel[$factor['unit_level_id']][] = $factor;
        $contexts = [[
            'parent_unit_id' => null,
            'factor_levels' => [],
            'unit_path' => [],
        ]];
        $allUnits = [];
        $stageReports = [];
        foreach ($unitLevels as $levelIndex => $level) {
            $levelId = $level['unit_level_id'];
            $localFactors = $factorsByLevel[$levelId] ?? [];
            $replicates = $level['replicates_per_parent'] ?? 1;
            $combinationCount = $this->combinationCount($localFactors, $maxUnits);
            $parentCombinationCount = $combinationCount === null ? null : $this->multiplyWithinLimit(count($contexts), $combinationCount, $maxUnits);
            $projectedStageCount = $parentCombinationCount === null ? null : $this->multiplyWithinLimit($parentCombinationCount, $replicates, $maxUnits);
            if ($projectedStageCount === null || $projectedStageCount > $maxRuns || count($allUnits) > $maxUnits - $projectedStageCount) {
                return $this->report('RESOURCE_LIMIT_EXCEEDED', [$this->issue('DESIGN_STAGE_EXCEEDS_LIMIT_BEFORE_MATERIALIZATION', 'unit_levels.' . $levelIndex)], null);
            }
            $combinations = $this->cartesian($localFactors);
            $nextContexts = [];
            $stageUnits = [];
            foreach ($contexts as $contextIndex => $context) {
                $candidates = [];
                foreach ($combinations as $comboIndex => $combo) {
                    for ($replicate = 1; $replicate <= $replicates; $replicate++) {
                        $candidate = [
                            'factor_levels' => array_merge($context['factor_levels'], $combo),
                            'replicate_number' => $replicate,
                            'combination_index' => $comboIndex + 1,
                            'parent_unit_id' => $context['parent_unit_id'],
                            'parent_path' => $context['unit_path'],
                        ];
                        $candidates[] = $candidate;
                    }
                }
                if ($seed !== null) {
                    usort($candidates, function($a,$b) use($seed,$levelId,$context): int {
                        $prefix = $seed . "\0" . $levelId . "\0" . ($context['parent_unit_id'] ?? 'ROOT') . "\0";
                        return strcmp(hash('sha256',$prefix.$this->canonicalJson($a)),hash('sha256',$prefix.$this->canonicalJson($b)));
                    });
                } else {
                    usort($candidates, fn($a,$b)=>[$a['combination_index'],$a['replicate_number']] <=> [$b['combination_index'],$b['replicate_number']]);
                }
                foreach ($candidates as $position => $candidate) {
                    $unitId = 'UNIT-' . substr(hash('sha256', $this->canonicalJson([
                        'level' => $levelId,
                        'parent' => $context['parent_unit_id'],
                        'candidate' => $candidate,
                        'position' => $position + 1,
                    ])),0,20);
                    $unit = [
                        'unit_id' => $unitId,
                        'unit_level_id' => $levelId,
                        'unit_type' => $level['unit_type'],
                        'parent_unit_id' => $context['parent_unit_id'],
                        'parent_path' => $context['unit_path'],
                        'stage_order' => $position + 1,
                        'replicate_number' => $candidate['replicate_number'],
                        'factor_levels_applied_at_this_unit' => $this->onlyFactors($candidate['factor_levels'], $localFactors),
                        'cumulative_factor_levels' => $candidate['factor_levels'],
                        'randomization_scope' => 'WITHIN_SIBLINGS_OF_SAME_PARENT',
                    ];
                    $stageUnits[] = $unit;
                    $allUnits[] = $unit;
                    $nextContexts[] = [
                        'parent_unit_id' => $unitId,
                        'factor_levels' => $candidate['factor_levels'],
                        'unit_path' => array_merge($context['unit_path'], [$unitId]),
                    ];
                    if (count($allUnits) > $maxUnits || count($nextContexts) > $maxRuns) {
                        return $this->report('RESOURCE_LIMIT_EXCEEDED', [$this->issue('GENERATED_HIERARCHY_EXCEEDS_LIMIT','options')], null);
                    }
                }
            }
            $stageReports[] = [
                'unit_level_id' => $levelId,
                'unit_type' => $level['unit_type'],
                'parent_unit_level_id' => $level['parent_unit_level_id'] ?? null,
                'factor_ids' => array_values(array_map(fn($f)=>$f['factor_id'],$localFactors)),
                'factor_combination_count' => count($combinations),
                'replicates_per_parent' => $replicates,
                'unit_count' => count($stageUnits),
                'units' => $stageUnits,
                'candidate_error_stratum' => 'UNIT_LEVEL:' . $levelId,
                'error_stratum_is_statistically_validated' => false,
            ];
            $contexts = $nextContexts;
        }
        $terminalLevel = $unitLevels[count($unitLevels)-1]['unit_level_id'];
        $terminalUnits = array_values(array_filter($allUnits,fn($u)=>$u['unit_level_id']===$terminalLevel));
        $result = [
            'design_id' => 'SPLIT-' . substr(hash('sha256',$this->canonicalJson([
                'unit_levels'=>$unitLevels,'factors'=>$factors,'seed'=>$seed,'stages'=>$stageReports
            ])),0,20),
            'hierarchy_depth' => count($unitLevels),
            'unit_level_count' => count($unitLevels),
            'factor_count' => count($factors),
            'experimental_unit_count' => count($allUnits),
            'terminal_run_count' => count($terminalUnits),
            'unit_levels' => $stageReports,
            'all_units' => $allUnits,
            'terminal_runs' => array_map(fn($u)=>[
                'run_id' => 'RUN-' . substr(hash('sha256',$u['unit_id']),0,20),
                'terminal_unit_id' => $u['unit_id'],
                'parent_unit_id' => $u['parent_unit_id'],
                'unit_path' => $u['parent_path'],
                'factor_levels' => $u['cumulative_factor_levels'],
                'terminal_unit_type' => $u['unit_type'],
            ],$terminalUnits),
            'randomization' => [
                'applied' => $seed !== null,
                'seed' => $seed,
                'algorithm' => $seed === null ? 'CANONICAL_FACTOR_COMBINATION_AND_REPLICATE_ORDER' : 'SHA256_SEEDED_SORT_WITHIN_PARENT',
                'scope' => 'EACH_UNIT_LEVEL_WITHIN_EACH_PARENT',
                'cryptographically_random' => false,
            ],
            'candidate_error_strata' => array_map(fn($l)=>[
                'unit_level_id'=>$l['unit_level_id'],
                'stratum_id'=>'UNIT_LEVEL:'.$l['unit_level_id'],
                'statistical_error_term_confirmed'=>false,
            ],$stageReports),
            'source_design_mutated' => false,
            'statistical_model_fitted' => false,
            'variance_components_estimated' => false,
            'execution_authorized' => false,
            'human_approval_required' => true,
        ];
        return $this->report('GENERATED', [], $result);
    }

    private function multiplyWithinLimit(int $left, int $right, int $limit): ?int
    {
        if ($left < 0 || $right < 0 || ($right !== 0 && $left > intdiv($limit, $right))) return null;
        return $left * $right;
    }
    private function combinationCount(array $factors, int $limit): ?int
    {
        $count = 1;
        foreach ($factors as $factor) {
            $levelCount = count($factor['levels']);
            if ($levelCount < 1 || $count > intdiv($limit, $levelCount)) return null;
            $count *= $levelCount;
        }
        return $count;
    }
    private function cartesian(array $factors): array
    {
        $rows = [[]];
        foreach ($factors as $factor) {
            $next = [];
            foreach ($rows as $row) foreach ($factor['levels'] as $value) {
                $row[$factor['factor_id']] = $value;
                $next[] = $row;
            }
            $rows = $next;
        }
        return $rows;
    }
    private function onlyFactors(array $levels,array $factors):array
    {
        $out=[]; foreach($factors as $factor)$out[$factor['factor_id']]=$levels[$factor['factor_id']]; return $out;
    }
    private function canonicalJson(mixed $value):string
    {
        return json_encode($this->canonicalize($value),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION|JSON_THROW_ON_ERROR);
    }
    private function canonicalize(mixed $value):mixed
    {
        if(!is_array($value))return $value;
        if(array_is_list($value))return array_map(fn($v)=>$this->canonicalize($v),$value);
        $keys=array_keys($value);usort($keys,fn($a,$b)=>strcmp((string)$a,(string)$b));
        $out=[];foreach($keys as $key)$out[$key]=$this->canonicalize($value[$key]);return $out;
    }
    private function issue(string $code,string $path):array{return ['code'=>$code,'path'=>$path];}
    private function report(string $status,array $issues,?array $result):array{return ['schema_id'=>'ithink.split-plot-multistage-design-report','schema_version'=>'1.0.0','engine_version'=>self::VERSION,'status'=>$status,'issue_count'=>count($issues),'issues'=>$issues,'result'=>$result];}
}
