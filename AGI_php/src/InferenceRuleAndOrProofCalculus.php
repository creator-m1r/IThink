<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.53 — explicit AND/OR inference rules and bounded proof alternatives.
 *
 * One rule is an AND: all its premises are required.
 * Multiple rules concluding the same proposition are an OR: any rule may derive it.
 * Base facts are explicit inputs. This is a finite, positive, monotonic rule system.
 */
final class InferenceRuleAndOrProofCalculus
{
    public const VERSION = 'AL-186.53-PHP-0.1.0';

    public function derive(
        array $knownFactIds,
        array $rules,
        string $targetId,
        int $maxDerivations = 1000
    ): array {
        $compiled = $this->compile($knownFactIds, $rules);
        if ($maxDerivations < 1) {
            return $this->result('INVALID_BUDGET', $targetId, [], false, $compiled['issues']);
        }
        if ($targetId === '') {
            return $this->result('INVALID_TARGET', $targetId, [], false, array_merge($compiled['issues'], [['code'=>'TARGET_ID_INVALID']]));
        }

        $budget = $maxDerivations;
        $truncated = false;
        $cycleHits = [];
        $memo = [];
        $sets = $this->proofSets($targetId, $compiled['facts'], $compiled['byConclusion'], [], $memo, $budget, $truncated, $cycleHits);
        $sets = $this->minimizeSets($sets);

        $status = $truncated ? 'INCOMPLETE' : ($sets !== [] ? 'DERIVED' : 'NOT_DERIVED');
        return [
            'schema'=>'ithink.and-or-proof-calculus',
            'version'=>'1.0.0',
            'engine_version'=>self::VERSION,
            'status'=>$status,
            'target_id'=>$targetId,
            'known_fact_count'=>count($compiled['facts']),
            'rule_count'=>count($compiled['rules']),
            'minimal_sufficient_premise_sets'=>$sets,
            'derivation_count'=>count($sets),
            'truncated'=>$truncated,
            'cycle_encounters'=>$cycleHits,
            'issues'=>$compiled['issues'],
            'semantics'=>[
                'premises_within_one_rule'=>'AND',
                'multiple_rules_for_same_conclusion'=>'OR',
                'base_fact_is_direct_support'=>true,
                'negation_supported'=>false,
                'non_monotonic_rules_supported'=>false,
                'closed_world_assumption'=>false,
            ],
            'claims'=>[
                'derivation_valid_under_declared_rules'=>true,
                'real_world_truth_proven'=>false,
                'rule_soundness_proven'=>false,
                'source_independence_proven'=>false,
                'global_completeness_proven'=>!$truncated,
            ],
            'limits'=>['max_derivations'=>$maxDerivations,'bounded_enumeration'=>true],
        ];
    }

    public function analyzeCounterfactual(
        array $knownFactIds,
        array $rules,
        string $targetId,
        array $removeFactIds = [],
        int $maxDerivations = 1000
    ): array {
        $before = $this->derive($knownFactIds, $rules, $targetId, $maxDerivations);
        $removed = array_fill_keys(array_filter($removeFactIds, 'is_string'), true);
        $remaining = [];
        foreach ($knownFactIds as $id) {
            if (is_string($id) && !isset($removed[$id])) $remaining[] = $id;
        }
        $after = $this->derive($remaining, $rules, $targetId, $maxDerivations);
        $beforeKeys = $this->setKeys($before['minimal_sufficient_premise_sets']);
        $afterKeys = $this->setKeys($after['minimal_sufficient_premise_sets']);

        return [
            'schema'=>'ithink.and-or-counterfactual',
            'version'=>'1.0.0',
            'engine_version'=>self::VERSION,
            'target_id'=>$targetId,
            'removed_fact_ids'=>array_keys($removed),
            'baseline'=>$before,
            'counterfactual'=>$after,
            'comparison'=>[
                'derivability_changed'=>($before['status'] === 'DERIVED') !== ($after['status'] === 'DERIVED'),
                'minimal_premise_sets_lost'=>array_values(array_diff($beforeKeys,$afterKeys)),
                'minimal_premise_sets_gained'=>array_values(array_diff($afterKeys,$beforeKeys)),
                'status_comparison_complete'=>$before['status'] !== 'INCOMPLETE' && $after['status'] !== 'INCOMPLETE',
            ],
            'claims'=>[
                'intervention_is_fact_removal_in_declared_model'=>true,
                'real_world_causal_effect_proven'=>false,
                'rule_soundness_proven'=>false,
                'original_inputs_mutated'=>false,
            ],
        ];
    }

    private function compile(array $knownFactIds, array $rules): array
    {
        $facts = [];
        $issues = [];
        foreach ($knownFactIds as $i=>$id) {
            if (!is_string($id) || trim($id) === '') {
                $issues[] = ['code'=>'FACT_ID_INVALID','index'=>$i];
                continue;
            }
            $facts[$id] = true;
        }

        $ruleMap = [];
        $byConclusion = [];
        foreach ($rules as $i=>$rule) {
            if (!is_array($rule) || !is_string($rule['rule_id'] ?? null)
                || trim($rule['rule_id']) === ''
                || !is_string($rule['conclusion_id'] ?? null)
                || trim($rule['conclusion_id']) === ''
                || !is_array($rule['premises'] ?? null)) {
                $issues[] = ['code'=>'RULE_INVALID','index'=>$i];
                continue;
            }
            $id = $rule['rule_id'];
            if (isset($ruleMap[$id])) {
                $issues[] = ['code'=>'RULE_ID_DUPLICATE','rule_id'=>$id];
                continue;
            }
            $premises = [];
            $valid = true;
            foreach ($rule['premises'] as $j=>$premise) {
                if (!is_string($premise) || trim($premise) === '') {
                    $issues[] = ['code'=>'PREMISE_ID_INVALID','rule_id'=>$id,'premise_index'=>$j];
                    $valid = false;
                    continue;
                }
                $premises[$premise] = true;
            }
            if (!$valid) continue;
            $normalized = [
                'rule_id'=>$id,
                'conclusion_id'=>$rule['conclusion_id'],
                'premises'=>array_keys($premises),
            ];
            $ruleMap[$id] = $normalized;
            $byConclusion[$normalized['conclusion_id']][] = $normalized;
        }
        return ['facts'=>$facts,'rules'=>$ruleMap,'byConclusion'=>$byConclusion,'issues'=>$issues];
    }

    private function proofSets(
        string $proposition,
        array $facts,
        array $byConclusion,
        array $stack,
        array &$memo,
        int &$budget,
        bool &$truncated,
        array &$cycleHits
    ): array {
        if (isset($facts[$proposition])) return [[$proposition]];
        if (isset($memo[$proposition])) return $memo[$proposition];
        if (in_array($proposition, $stack, true)) {
            $cycleHits[$proposition] = true;
            return [];
        }
        $stack[] = $proposition;
        $results = [];

        foreach ($byConclusion[$proposition] ?? [] as $rule) {
            $combined = [[]];
            foreach ($rule['premises'] as $premise) {
                $premiseSets = $this->proofSets($premise,$facts,$byConclusion,$stack,$memo,$budget,$truncated,$cycleHits);
                if ($premiseSets === []) {
                    $combined = [];
                    break;
                }
                $next = [];
                foreach ($combined as $partial) {
                    foreach ($premiseSets as $premiseSet) {
                        if ($budget <= 0) {
                            $truncated = true;
                            break 2;
                        }
                        $next[] = array_values(array_unique(array_merge($partial,$premiseSet)));
                        $budget--;
                    }
                }
                $combined = $this->minimizeSets($next);
            }
            foreach ($combined as $set) $results[] = $set;
            $results = $this->minimizeSets($results);
        }

        $memo[$proposition] = $results;
        return $results;
    }

    private function minimizeSets(array $sets): array
    {
        $unique = [];
        foreach ($sets as $set) {
            $set = array_values(array_unique(array_filter($set,'is_string')));
            sort($set,SORT_STRING);
            $unique[implode("\0",$set)] = $set;
        }
        $ordered = array_values($unique);
        usort($ordered,static fn($a,$b)=>count($a)<=>count($b) ?: strcmp(implode("\0",$a),implode("\0",$b)));
        $minimal = [];
        foreach ($ordered as $candidate) {
            $superset = false;
            foreach ($minimal as $accepted) {
                if (count(array_diff($accepted,$candidate)) === 0) {
                    $superset = true;
                    break;
                }
            }
            if (!$superset) $minimal[] = $candidate;
        }
        return $minimal;
    }

    private function setKeys(array $sets): array
    {
        $keys = [];
        foreach ($sets as $set) $keys[] = implode("\0",$set);
        sort($keys,SORT_STRING);
        return $keys;
    }

    private function result(string $status, string $targetId, array $sets, bool $truncated, array $issues): array
    {
        return [
            'schema'=>'ithink.and-or-proof-calculus','version'=>'1.0.0',
            'engine_version'=>self::VERSION,'status'=>$status,'target_id'=>$targetId,
            'minimal_sufficient_premise_sets'=>$sets,'derivation_count'=>count($sets),
            'truncated'=>$truncated,'issues'=>$issues,
        ];
    }
}
