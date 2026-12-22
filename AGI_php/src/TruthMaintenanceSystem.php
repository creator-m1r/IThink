<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.54 — deterministic positive-rule truth maintenance.
 *
 * Reconciles current support without deleting historical propositions.
 * This is a local model status engine, not a truth oracle or immutable ledger.
 */
final class TruthMaintenanceSystem
{
    public const VERSION = 'AL-186.54-PHP-0.1.0';

    public function reconcile(
        array $knownPropositionIds,
        array $activeFactIds,
        array $rules,
        array $contradictionPairs = [],
        array $previousSnapshot = [],
        int $revision = 1
    ): array {
        if ($revision < 1) {
            return $this->invalid('REVISION_INVALID');
        }

        $compiled = $this->compile($knownPropositionIds, $activeFactIds, $rules, $contradictionPairs);
        $supported = $compiled['active_facts'];
        $changed = true;
        $round = 0;
        $maxRounds = count($compiled['propositions']) + 1;
        $firedRuleIds = [];

        // Least fixed point for finite positive rules. No unsupported cycle
        // can bootstrap itself because each rule requires all premises first.
        while ($changed && $round < $maxRounds) {
            $changed = false;
            $round++;
            foreach ($compiled['rules'] as $rule) {
                $ready = true;
                foreach ($rule['premises'] as $premiseId) {
                    if (!isset($supported[$premiseId])) {
                        $ready = false;
                        break;
                    }
                }
                if ($ready) {
                    $firedRuleIds[$rule['rule_id']] = true;
                    $target = $rule['conclusion_id'];
                    if (!isset($supported[$target])) {
                        $supported[$target] = true;
                        $changed = true;
                    }
                }
            }
        }

        $contradicted = [];
        foreach ($compiled['contradictions'] as $pair) {
            $left = $pair['left'];
            $right = $pair['right'];
            if (isset($supported[$left]) && isset($supported[$right])) {
                $contradicted[$left] = true;
                $contradicted[$right] = true;
            }
        }

        $statuses = [];
        foreach ($compiled['propositions'] as $id => $_) {
            if (isset($contradicted[$id])) {
                $statuses[$id] = 'CONFLICTED';
            } elseif (isset($supported[$id])) {
                $statuses[$id] = 'SUPPORTED';
            } elseif (isset($compiled['conclusion_ids'][$id])) {
                $statuses[$id] = 'UNSUPPORTED';
            } else {
                $statuses[$id] = 'UNKNOWN';
            }
        }
        ksort($statuses, SORT_STRING);

        $priorStatuses = is_array($previousSnapshot['statuses'] ?? null)
            ? $previousSnapshot['statuses'] : [];
        $events = [];
        foreach ($statuses as $id => $status) {
            $old = $priorStatuses[$id] ?? null;
            if ($old !== $status) {
                $events[] = [
                    'event_type'=>'PROPOSITION_STATUS_CHANGED',
                    'revision'=>$revision,
                    'proposition_id'=>$id,
                    'previous_status'=>$old,
                    'new_status'=>$status,
                    'reason'=>$this->transitionReason($old, $status),
                ];
            }
        }
        foreach ($priorStatuses as $id => $old) {
            if (!isset($statuses[$id])) {
                $events[] = [
                    'event_type'=>'PROPOSITION_NOT_IN_CURRENT_MODEL',
                    'revision'=>$revision,
                    'proposition_id'=>(string)$id,
                    'previous_status'=>$old,
                    'new_status'=>null,
                    'reason'=>'PROPOSITION_OMITTED_FROM_CURRENT_DECLARATION_HISTORY_RETAINED',
                ];
            }
        }

        $supportingRules = [];
        foreach ($compiled['rules'] as $rule) {
            if (isset($supported[$rule['conclusion_id']])) {
                $allPremisesSupported = true;
                foreach ($rule['premises'] as $premiseId) {
                    if (!isset($supported[$premiseId])) {
                        $allPremisesSupported = false;
                        break;
                    }
                }
                if ($allPremisesSupported) {
                    $supportingRules[$rule['conclusion_id']][] = $rule['rule_id'];
                }
            }
        }
        foreach ($supportingRules as &$ids) {
            sort($ids, SORT_STRING);
        }
        unset($ids);
        ksort($supportingRules, SORT_STRING);

        return [
            'schema'=>'ithink.truth-maintenance-snapshot',
            'version'=>'1.0.0',
            'engine_version'=>self::VERSION,
            'revision'=>$revision,
            'status'=>'RECONCILED',
            'statuses'=>$statuses,
            'active_fact_ids'=>array_keys($compiled['active_facts']),
            'supporting_rule_ids_by_proposition'=>$supportingRules,
            'fired_rule_ids'=>array_keys($firedRuleIds),
            'fixed_point_rounds'=>$round,
            'events'=>$events,
            'issues'=>$compiled['issues'],
            'semantics'=>[
                'rule_premises'=>'AND',
                'alternative_rules'=>'OR',
                'evaluation'=>'LEAST_FIXED_POINT',
                'negation'=>'NOT_SUPPORTED',
                'default_reasoning'=>'NOT_SUPPORTED',
                'retraction'=>'RECOMPUTE_FROM_CURRENT_ACTIVE_FACTS',
            ],
            'claims'=>[
                'historical_records_deleted'=>false,
                'real_world_truth_proven'=>false,
                'rule_soundness_proven'=>false,
                'source_independence_proven'=>false,
                'conflict_resolved_automatically'=>false,
            ],
        ];
    }

    private function compile(array $known, array $active, array $rules, array $pairs): array
    {
        $propositions = [];
        $activeFacts = [];
        $activeSeen = [];
        $issues = [];

        foreach ($known as $i=>$id) {
            if (!is_string($id) || trim($id) === '') {
                $issues[] = ['code'=>'PROPOSITION_ID_INVALID','index'=>$i];
                continue;
            }
            $propositions[$id] = true;
        }
        foreach ($active as $i=>$id) {
            if (!is_string($id) || trim($id) === '') {
                $issues[] = ['code'=>'ACTIVE_FACT_ID_INVALID','index'=>$i];
                continue;
            }
            $activeSeen[$id] = true;
            $activeFacts[$id] = true;
            $propositions[$id] = true;
        }

        $ruleMap = [];
        $conclusionIds = [];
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
                    $issues[] = ['code'=>'PREMISE_ID_INVALID','rule_id'=>$id,'index'=>$j];
                    $valid = false;
                    continue;
                }
                $premises[$premise] = true;
                $propositions[$premise] = true;
            }
            if (!$valid) continue;
            $conclusion = $rule['conclusion_id'];
            $propositions[$conclusion] = true;
            $conclusionIds[$conclusion] = true;
            $ruleMap[$id] = [
                'rule_id'=>$id,
                'conclusion_id'=>$conclusion,
                'premises'=>array_keys($premises),
            ];
        }

        $contradictions = [];
        foreach ($pairs as $i=>$pair) {
            if (!is_array($pair) || !is_string($pair['left'] ?? null)
                || !is_string($pair['right'] ?? null)
                || trim($pair['left']) === '' || trim($pair['right']) === ''
                || $pair['left'] === $pair['right']) {
                $issues[] = ['code'=>'CONTRADICTION_PAIR_INVALID','index'=>$i];
                continue;
            }
            $propositions[$pair['left']] = true;
            $propositions[$pair['right']] = true;
            $contradictions[] = ['left'=>$pair['left'],'right'=>$pair['right']];
        }
        ksort($propositions, SORT_STRING);

        return [
            'propositions'=>$propositions,
            'active_facts'=>$activeFacts,
            'active_fact_ids_seen'=>$activeSeen,
            'conclusion_ids'=>$conclusionIds,
            'rules'=>array_values($ruleMap),
            'contradictions'=>$contradictions,
            'issues'=>$issues,
        ];
    }

    private function transitionReason(?string $old, string $new): string
    {
        if ($old === null) return 'INITIAL_STATUS';
        if ($old === 'CONFLICTED' && $new === 'SUPPORTED') return 'CONFLICT_NO_LONGER_ACTIVE';
        if ($new === 'SUPPORTED') return 'SUPPORT_PRESENT_AFTER_RECONCILIATION';
        if ($new === 'UNSUPPORTED') return 'NO_RULE_OR_BASE_FACT_SUPPORTS_PROPOSITION';
        if ($new === 'CONFLICTED') return 'BOTH_DECLARED_CONTRADICTORY_PROPOSITIONS_ARE_SUPPORTED';
        if ($old === 'CONFLICTED' && $new === 'SUPPORTED') return 'CONFLICT_NO_LONGER_ACTIVE';
        if ($old === 'SUPPORTED' && $new === 'UNKNOWN') return 'NO_CURRENT_SUPPORT_OR_ACTIVE_FACT_DECLARATION';
        return 'CURRENT_MODEL_RECONCILIATION';
    }

    private function invalid(string $code): array
    {
        return [
            'schema'=>'ithink.truth-maintenance-snapshot',
            'version'=>'1.0.0',
            'engine_version'=>self::VERSION,
            'status'=>'INVALID_INPUT',
            'statuses'=>[],
            'events'=>[],
            'issues'=>[['code'=>$code]],
        ];
    }
}
