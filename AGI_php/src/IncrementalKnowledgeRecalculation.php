<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.55 — dependency-indexed selective knowledge recalculation.
 *
 * The incremental path is used only when the rule model is unchanged and the
 * declared changed-fact set exactly matches the active-fact symmetric diff.
 * Any uncertainty triggers a full TMS reconciliation.
 */
final class IncrementalKnowledgeRecalculation
{
    public const VERSION = 'AL-186.55-PHP-0.1.0';

    public function reconcile(
        array $previousModel,
        array $currentModel,
        array $previousSnapshot,
        array $changedFactIds,
        int $revision,
        bool $verifyAgainstFull = false
    ): array {
        if ($revision < 1) {
            return $this->invalid('REVISION_INVALID');
        }

        $modelIssue = $this->modelCompatibilityIssue($previousModel, $currentModel);
        if ($modelIssue !== null) {
            return $this->fullRecalculation($currentModel, $previousSnapshot, $revision, $modelIssue);
        }
        if (!is_array($previousSnapshot['statuses'] ?? null)
            || !is_array($previousSnapshot['active_fact_ids'] ?? null)) {
            return $this->fullRecalculation(
                $currentModel, $previousSnapshot, $revision, 'PREVIOUS_SNAPSHOT_INCOMPLETE'
            );
        }

        $oldFacts = $this->setOfStrings($previousModel['active_fact_ids']);
        $snapshotFacts = $this->setOfStrings($previousSnapshot['active_fact_ids']);
        if (array_keys($oldFacts) !== array_keys($snapshotFacts)) {
            return $this->fullRecalculation(
                $currentModel, $previousSnapshot, $revision, 'PREVIOUS_SNAPSHOT_FACT_SET_MISMATCH'
            );
        }
        $newFacts = $this->setOfStrings($currentModel['active_fact_ids']);
        $actualChanges = array_unique(array_merge(
            array_diff(array_keys($oldFacts), array_keys($newFacts)),
            array_diff(array_keys($newFacts), array_keys($oldFacts))
        ));
        sort($actualChanges, SORT_STRING);
        $declaredChanges = $this->setOfStrings($changedFactIds);
        $declared = array_keys($declaredChanges);
        sort($declared, SORT_STRING);
        if ($actualChanges !== $declared) {
            return $this->fullRecalculation(
                $currentModel, $previousSnapshot, $revision, 'CHANGED_FACT_SET_MISMATCH'
            );
        }

        $statusesBefore = $previousSnapshot['statuses'];
        foreach ($statusesBefore as $id=>$status) {
            if (!is_string($id) || !in_array($status, ['SUPPORTED','UNSUPPORTED','CONFLICTED','UNKNOWN'], true)) {
                return $this->fullRecalculation(
                    $currentModel, $previousSnapshot, $revision, 'PREVIOUS_STATUS_INVALID'
                );
            }
        }

        $index = $this->buildDependencyIndex($currentModel);
        if ($index['issues'] !== []) {
            return $this->fullRecalculation(
                $currentModel, $previousSnapshot, $revision, 'CURRENT_MODEL_INVALID'
            );
        }

        $affected = $this->affectedClosure($actualChanges, $index);
        foreach ($index['propositions'] as $id=>$_) {
            if (!isset($affected[$id]) && !array_key_exists($id, $statusesBefore)) {
                return $this->fullRecalculation(
                    $currentModel, $previousSnapshot, $revision, 'PREVIOUS_SNAPSHOT_STATUS_INCOMPLETE'
                );
            }
        }

        $allIds = $index['propositions'];
        $supported = [];

        // Preserve the support truth of unaffected propositions. CONFLICTED
        // still means both sides have support; conflict is a status overlay.
        foreach ($statusesBefore as $id=>$status) {
            if (!isset($affected[$id]) && in_array($status, ['SUPPORTED','CONFLICTED'], true)) {
                $supported[$id] = true;
            }
        }
        foreach ($newFacts as $id=>$_) {
            $supported[$id] = true;
        }

        $round = 0;
        $changed = true;
        $maxRounds = count($affected) + 1;
        $fired = [];
        while ($changed && $round < $maxRounds) {
            $changed = false;
            $round++;
            foreach ($index['rules'] as $rule) {
                if (!isset($affected[$rule['conclusion_id']])) continue;
                $ready = true;
                foreach ($rule['premises'] as $premise) {
                    if (!isset($supported[$premise])) {
                        $ready = false;
                        break;
                    }
                }
                if ($ready) {
                    $fired[$rule['rule_id']] = true;
                    if (!isset($supported[$rule['conclusion_id']])) {
                        $supported[$rule['conclusion_id']] = true;
                        $changed = true;
                    }
                }
            }
        }

        $conflicted = [];
        foreach ($index['contradictions'] as $pair) {
            if (isset($supported[$pair['left']]) && isset($supported[$pair['right']])) {
                $conflicted[$pair['left']] = true;
                $conflicted[$pair['right']] = true;
            }
        }

        $statuses = [];
        foreach ($allIds as $id=>$_) {
            if (!isset($affected[$id]) && array_key_exists($id, $statusesBefore)) {
                $statuses[$id] = $statusesBefore[$id];
            } elseif (isset($conflicted[$id])) {
                $statuses[$id] = 'CONFLICTED';
            } elseif (isset($supported[$id])) {
                $statuses[$id] = 'SUPPORTED';
            } elseif (isset($index['conclusion_ids'][$id])) {
                $statuses[$id] = 'UNSUPPORTED';
            } else {
                $statuses[$id] = 'UNKNOWN';
            }
        }
        ksort($statuses, SORT_STRING);

        $events = $this->statusEvents($statusesBefore, $statuses, $revision);
        $result = [
            'schema'=>'ithink.incremental-knowledge-recalculation',
            'version'=>'1.0.0',
            'engine_version'=>self::VERSION,
            'revision'=>$revision,
            'status'=>'INCREMENTAL_RECONCILED',
            'calculation_mode'=>'SELECTIVE',
            'statuses'=>$statuses,
            'changed_fact_ids'=>$actualChanges,
            'affected_proposition_ids'=>array_keys($affected),
            'preserved_proposition_ids'=>array_values(array_diff(array_keys($allIds), array_keys($affected))),
            'fired_rule_ids'=>array_keys($fired),
            'fixed_point_rounds'=>$round,
            'events'=>$events,
            'full_recalculation_audit'=>['status'=>'NOT_REQUESTED','equivalent'=>null],
            'issues'=>[],
            'claims'=>[
                'only_affected_conclusions_recomputed'=>true,
                'unaffected_statuses_reused'=>true,
                'objective_truth_proven'=>false,
                'durable_history_written'=>false,
            ],
        ];

        if ($verifyAgainstFull) {
            $full = $this->runFull($currentModel, $previousSnapshot, $revision);
            $equivalent = ($full['statuses'] ?? null) === $statuses;
            $result['full_recalculation_audit'] = [
                'status'=>$equivalent ? 'MATCH' : 'MISMATCH',
                'equivalent'=>$equivalent,
                'reference_statuses'=>$full['statuses'] ?? [],
            ];
            if (!$equivalent) {
                $fallback = $this->fullRecalculation(
                    $currentModel, $previousSnapshot, $revision, 'INCREMENTAL_FULL_RESULT_MISMATCH'
                );
                $fallback['full_recalculation_audit'] = [
                    'status'=>'MISMATCH_FALLBACK_TO_FULL',
                    'equivalent'=>false,
                    'incremental_statuses'=>$statuses,
                ];
                return $fallback;
            }
        }

        return $result;
    }

    private function modelCompatibilityIssue(array $previous, array $current): ?string
    {
        foreach (['known_proposition_ids','rules','contradiction_pairs'] as $key) {
            if (!array_key_exists($key, $previous) || !array_key_exists($key, $current)
                || $previous[$key] !== $current[$key]) {
                return 'MODEL_STRUCTURE_CHANGED_OR_UNDECLARED:'.$key;
            }
        }
        if (!is_array($previous['active_fact_ids'] ?? null)
            || !is_array($current['active_fact_ids'] ?? null)
            || !is_array($current['rules']) || !is_array($current['contradiction_pairs'])
            || !is_array($current['known_proposition_ids'])) {
            return 'MODEL_SCHEMA_INVALID';
        }
        return null;
    }

    private function buildDependencyIndex(array $model): array
    {
        $propositions = [];
        $conclusions = [];
        $reverse = [];
        $rules = [];
        $issues = [];
        foreach ($model['known_proposition_ids'] as $id) {
            if (!is_string($id) || trim($id)==='') {
                $issues[] = ['code'=>'PROPOSITION_ID_INVALID'];
                continue;
            }
            $propositions[$id] = true;
        }
        foreach ($model['active_fact_ids'] as $id) {
            if (!is_string($id) || trim($id)==='') {
                $issues[] = ['code'=>'ACTIVE_FACT_ID_INVALID'];
                continue;
            }
            $propositions[$id] = true;
        }
        $seenRuleIds = [];
        foreach ($model['rules'] as $i=>$rule) {
            if (!is_array($rule) || !is_string($rule['rule_id'] ?? null)
                || trim($rule['rule_id'])==='' || !is_string($rule['conclusion_id'] ?? null)
                || trim($rule['conclusion_id'])==='' || !is_array($rule['premises'] ?? null)) {
                $issues[] = ['code'=>'RULE_INVALID','index'=>$i];
                continue;
            }
            if (isset($seenRuleIds[$rule['rule_id']])) {
                $issues[] = ['code'=>'RULE_ID_DUPLICATE','rule_id'=>$rule['rule_id']];
                continue;
            }
            $seenRuleIds[$rule['rule_id']] = true;
            $premises = [];
            $valid = true;
            foreach ($rule['premises'] as $premise) {
                if (!is_string($premise) || trim($premise)==='') {
                    $valid = false;
                    $issues[] = ['code'=>'PREMISE_INVALID','rule_id'=>$rule['rule_id']];
                    continue;
                }
                $premises[$premise] = true;
                $propositions[$premise] = true;
                $reverse[$premise][$rule['conclusion_id']] = true;
            }
            if (!$valid) continue;
            $propositions[$rule['conclusion_id']] = true;
            $conclusions[$rule['conclusion_id']] = true;
            $rules[] = [
                'rule_id'=>$rule['rule_id'],
                'conclusion_id'=>$rule['conclusion_id'],
                'premises'=>array_keys($premises),
            ];
        }
        $contradictions = [];
        foreach ($model['contradiction_pairs'] as $i=>$pair) {
            if (!is_array($pair) || !is_string($pair['left'] ?? null)
                || !is_string($pair['right'] ?? null) || trim($pair['left'])===''
                || trim($pair['right'])==='' || $pair['left']===$pair['right']) {
                $issues[] = ['code'=>'CONTRADICTION_PAIR_INVALID','index'=>$i];
                continue;
            }
            $propositions[$pair['left']] = true;
            $propositions[$pair['right']] = true;
            $reverse[$pair['left']][$pair['right']] = true;
            $reverse[$pair['right']][$pair['left']] = true;
            $contradictions[] = ['left'=>$pair['left'],'right'=>$pair['right']];
        }
        ksort($propositions, SORT_STRING);
        return compact('propositions','conclusions','reverse','rules','contradictions','issues')
            + ['conclusion_ids'=>$conclusions];
    }

    private function affectedClosure(array $changedIds, array $index): array
    {
        $affected = [];
        $queue = [];
        foreach ($changedIds as $id) {
            if (!is_string($id) || trim($id)==='') continue;
            $affected[$id] = true;
            $queue[] = $id;
        }
        for ($cursor=0; $cursor<count($queue); $cursor++) {
            $id = $queue[$cursor];
            foreach ($index['reverse'][$id] ?? [] as $dependent=>$_) {
                if (!isset($affected[$dependent])) {
                    $affected[$dependent] = true;
                    $queue[] = $dependent;
                }
            }
        }
        return $affected;
    }

    private function statusEvents(array $before, array $after, int $revision): array
    {
        $events = [];
        foreach ($after as $id=>$status) {
            $old = $before[$id] ?? null;
            if ($old !== $status) {
                $events[] = [
                    'event_type'=>'PROPOSITION_STATUS_CHANGED',
                    'revision'=>$revision,
                    'proposition_id'=>$id,
                    'previous_status'=>$old,
                    'new_status'=>$status,
                    'reason'=>'INCREMENTAL_DEPENDENCY_RECALCULATION',
                ];
            }
        }
        foreach ($before as $id=>$old) {
            if (!array_key_exists($id, $after)) {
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
        return $events;
    }

    private function fullRecalculation(array $model, array $previous, int $revision, string $reason): array
    {
        $full = $this->runFull($model, $previous, $revision);
        $full['schema'] = 'ithink.incremental-knowledge-recalculation';
        $full['engine_version'] = self::VERSION;
        $full['calculation_mode'] = 'FULL_FALLBACK';
        $full['fallback_reason'] = $reason;
        $full['full_recalculation_audit'] = ['status'=>'REFERENCE_EXECUTION','equivalent'=>true];
        return $full;
    }

    private function runFull(array $model, array $previous, int $revision): array
    {
        $engine = new TruthMaintenanceSystem();
        return $engine->reconcile(
            $model['known_proposition_ids'] ?? [],
            $model['active_fact_ids'] ?? [],
            $model['rules'] ?? [],
            $model['contradiction_pairs'] ?? [],
            $previous,
            $revision
        );
    }

    private function setOfStrings(array $values): array
    {
        $set = [];
        foreach ($values as $value) {
            if (is_string($value) && trim($value)!=='') $set[$value] = true;
        }
        ksort($set, SORT_STRING);
        return $set;
    }

    private function invalid(string $code): array
    {
        return [
            'schema'=>'ithink.incremental-knowledge-recalculation',
            'version'=>'1.0.0',
            'engine_version'=>self::VERSION,
            'status'=>'INVALID_INPUT',
            'statuses'=>[],
            'events'=>[],
            'issues'=>[['code'=>$code]],
        ];
    }
}
