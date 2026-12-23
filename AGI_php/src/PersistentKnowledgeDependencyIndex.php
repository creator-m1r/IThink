<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.56 — deterministic, persistable dependency-index snapshots.
 *
 * Storage is deliberately adapter-neutral: this class creates and verifies
 * records; a SQL repository is responsible for transactions and durability.
 */
final class PersistentKnowledgeDependencyIndex
{
    public const VERSION = 'AL-186.56-PHP-0.1.0';
    public const SCHEMA = 'ithink.knowledge-dependency-index';

    public function build(array $model, int $revision): array
    {
        if ($revision < 1) return $this->invalid('REVISION_INVALID');

        $normalized = $this->normalizeModel($model);
        if ($normalized['issues'] !== []) {
            return $this->invalid('MODEL_INVALID', $normalized['issues']);
        }

        $forward = [];
        $reverse = [];
        $ruleIdsByConclusion = [];
        foreach ($normalized['rules'] as $rule) {
            $rid = $rule['rule_id'];
            $target = $rule['conclusion_id'];
            $ruleIdsByConclusion[$target][] = $rid;
            foreach ($rule['premises'] as $premise) {
                $forward[$rid][$premise] = true;
                $reverse[$premise][$target][$rid] = true;
            }
        }

        $forwardMap = [];
        foreach ($forward as $rid=>$premises) {
            $ids = array_keys($premises);
            sort($ids, SORT_STRING);
            $forwardMap[$rid] = $ids;
        }
        ksort($forwardMap, SORT_STRING);

        $reverseMap = [];
        foreach ($reverse as $premise=>$targets) {
            $reverseMap[$premise] = [];
            foreach ($targets as $target=>$rules) {
                $ids = array_keys($rules);
                sort($ids, SORT_STRING);
                $reverseMap[$premise][$target] = $ids;
            }
            ksort($reverseMap[$premise], SORT_STRING);
        }
        ksort($reverseMap, SORT_STRING);
        foreach ($ruleIdsByConclusion as &$ids) sort($ids, SORT_STRING);
        unset($ids);
        ksort($ruleIdsByConclusion, SORT_STRING);

        $indexPayload = [
            'forward_rule_premises'=>$forwardMap,
            'reverse_premise_dependents'=>$reverseMap,
            'rule_ids_by_conclusion'=>$ruleIdsByConclusion,
            'proposition_ids'=>$normalized['proposition_ids'],
            'rule_ids'=>$normalized['rule_ids'],
            'contradiction_pairs'=>$normalized['contradiction_pairs'],
        ];
        $modelFingerprint = $this->fingerprint($normalized);
        $indexFingerprint = $this->fingerprint($indexPayload);

        return [
            'schema'=>self::SCHEMA,
            'schema_version'=>'1.0.0',
            'engine_version'=>self::VERSION,
            'revision'=>$revision,
            'model_fingerprint'=>$modelFingerprint,
            'index_fingerprint'=>$indexFingerprint,
            'fingerprint_algorithm'=>'SHA-256 over canonical JSON',
            'index'=>$indexPayload,
            'integrity'=>[
                'model_matches_index'=>true,
                'fingerprints_verified_at_build'=>true,
                'durable_storage_committed'=>false,
                'immutable_history_guaranteed'=>false,
            ],
            'issues'=>[],
        ];
    }

    public function verify(array $storedIndex, array $model): array
    {
        if (($storedIndex['schema'] ?? null) !== self::SCHEMA
            || ($storedIndex['schema_version'] ?? null) !== '1.0.0'
            || !is_array($storedIndex['index'] ?? null)
            || !is_string($storedIndex['model_fingerprint'] ?? null)
            || !is_string($storedIndex['index_fingerprint'] ?? null)) {
            return ['status'=>'INVALID_INDEX','valid'=>false,'issues'=>[['code'=>'INDEX_ENVELOPE_INVALID']]];
        }

        $rebuilt = $this->build($model, (int)($storedIndex['revision'] ?? 0));
        if (($rebuilt['status'] ?? null) === 'INVALID_INPUT') {
            return ['status'=>'MODEL_INVALID','valid'=>false,'issues'=>$rebuilt['issues']];
        }

        $storedIndexDigest = $this->fingerprint($storedIndex['index']);
        $modelMatches = hash_equals($rebuilt['model_fingerprint'], $storedIndex['model_fingerprint']);
        $indexSelfConsistent = hash_equals($storedIndexDigest, $storedIndex['index_fingerprint']);
        $indexMatchesModel = hash_equals($rebuilt['index_fingerprint'], $storedIndex['index_fingerprint']);

        if (!$modelMatches || !$indexSelfConsistent || !$indexMatchesModel) {
            return [
                'status'=>'STALE_OR_TAMPERED',
                'valid'=>false,
                'model_matches'=>$modelMatches,
                'index_self_consistent'=>$indexSelfConsistent,
                'index_matches_model'=>$indexMatchesModel,
                'issues'=>[['code'=>'FINGERPRINT_MISMATCH']],
            ];
        }

        return [
            'status'=>'VERIFIED',
            'valid'=>true,
            'model_matches'=>true,
            'index_self_consistent'=>true,
            'index_matches_model'=>true,
            'revision'=>$storedIndex['revision'],
            'model_fingerprint'=>$storedIndex['model_fingerprint'],
            'index_fingerprint'=>$storedIndex['index_fingerprint'],
            'issues'=>[],
        ];
    }

    public function restore(array $storedIndex, array $model): array
    {
        $verification = $this->verify($storedIndex, $model);
        if (!$verification['valid']) {
            return [
                'status'=>'RESTORE_REJECTED',
                'index'=>null,
                'verification'=>$verification,
                'fallback_required'=>true,
            ];
        }
        return [
            'status'=>'RESTORED',
            'index'=>$storedIndex,
            'verification'=>$verification,
            'fallback_required'=>false,
        ];
    }

    /**
     * Build a new immutable candidate and report edge-level changes.
     * The old index is never modified in-place.
     */
    public function rebuildWithDiff(array $previousIndex, array $currentModel, int $revision): array
    {
        if (($previousIndex['schema'] ?? null) !== self::SCHEMA
            || !is_array($previousIndex['index'] ?? null)
            || !is_string($previousIndex['index_fingerprint'] ?? null)
            || !hash_equals(
                $this->fingerprint($previousIndex['index']),
                $previousIndex['index_fingerprint']
            )) {
            return $this->invalid('PREVIOUS_INDEX_INVALID');
        }
        $next = $this->build($currentModel, $revision);
        if (($next['status'] ?? null) === 'INVALID_INPUT') return $next;

        $oldEdges = $this->edgeSet($previousIndex['index']['reverse_premise_dependents'] ?? []);
        $newEdges = $this->edgeSet($next['index']['reverse_premise_dependents']);
        $added = array_values(array_diff(array_keys($newEdges), array_keys($oldEdges)));
        $removed = array_values(array_diff(array_keys($oldEdges), array_keys($newEdges)));
        sort($added, SORT_STRING);
        sort($removed, SORT_STRING);

        return [
            'status'=>'REBUILT_WITH_DIFF',
            'previous_index_fingerprint'=>$previousIndex['index_fingerprint'] ?? null,
            'new_index'=>$next,
            'added_dependency_edges'=>$added,
            'removed_dependency_edges'=>$removed,
            'claims'=>[
                'previous_index_mutated'=>false,
                'new_index_matches_current_model'=>true,
                'diff_is_database_transaction'=>false,
            ],
        ];
    }

    private function normalizeModel(array $model): array
    {
        $issues = [];
        foreach (['known_proposition_ids','rules','contradiction_pairs'] as $key) {
            if (!is_array($model[$key] ?? null)) {
                $issues[] = ['code'=>'MODEL_FIELD_INVALID','field'=>$key];
            }
        }
        if ($issues !== []) return ['issues'=>$issues];

        $propositions = [];
        foreach ($model['known_proposition_ids'] as $i=>$id) {
            if (!is_string($id) || trim($id)==='') {
                $issues[] = ['code'=>'PROPOSITION_ID_INVALID','index'=>$i];
            } else {
                $propositions[$id] = true;
            }
        }

        $rules = [];
        $seen = [];
        foreach ($model['rules'] as $i=>$rule) {
            if (!is_array($rule) || !is_string($rule['rule_id'] ?? null)
                || trim($rule['rule_id'])==='' || !is_string($rule['conclusion_id'] ?? null)
                || trim($rule['conclusion_id'])==='' || !is_array($rule['premises'] ?? null)) {
                $issues[] = ['code'=>'RULE_INVALID','index'=>$i];
                continue;
            }
            $rid = $rule['rule_id'];
            if (isset($seen[$rid])) {
                $issues[] = ['code'=>'RULE_ID_DUPLICATE','rule_id'=>$rid];
                continue;
            }
            $seen[$rid] = true;
            $premises = [];
            foreach ($rule['premises'] as $j=>$premise) {
                if (!is_string($premise) || trim($premise)==='') {
                    $issues[] = ['code'=>'PREMISE_INVALID','rule_id'=>$rid,'index'=>$j];
                    continue;
                }
                $premises[$premise] = true;
                $propositions[$premise] = true;
            }
            $propositions[$rule['conclusion_id']] = true;
            $ids = array_keys($premises);
            sort($ids, SORT_STRING);
            $rules[] = [
                'rule_id'=>$rid,
                'conclusion_id'=>$rule['conclusion_id'],
                'premises'=>$ids,
            ];
        }
        usort($rules, static fn(array $a,array $b): int => strcmp($a['rule_id'],$b['rule_id']));

        $pairs = [];
        foreach ($model['contradiction_pairs'] as $i=>$pair) {
            if (!is_array($pair) || !is_string($pair['left'] ?? null)
                || !is_string($pair['right'] ?? null) || trim($pair['left'])===''
                || trim($pair['right'])==='' || $pair['left']===$pair['right']) {
                $issues[] = ['code'=>'CONTRADICTION_PAIR_INVALID','index'=>$i];
                continue;
            }
            $sides = [$pair['left'],$pair['right']];
            sort($sides, SORT_STRING);
            $pairs[implode("\0",$sides)] = ['left'=>$sides[0],'right'=>$sides[1]];
            $propositions[$sides[0]] = true;
            $propositions[$sides[1]] = true;
        }
        ksort($propositions, SORT_STRING);
        ksort($pairs, SORT_STRING);
        $ruleIds = array_column($rules,'rule_id');
        return [
            'proposition_ids'=>array_keys($propositions),
            'rule_ids'=>$ruleIds,
            'rules'=>$rules,
            'contradiction_pairs'=>array_values($pairs),
            'issues'=>$issues,
        ];
    }

    private function edgeSet(array $reverse): array
    {
        $edges = [];
        foreach ($reverse as $premise=>$targets) {
            if (!is_array($targets)) continue;
            foreach ($targets as $target=>$ruleIds) {
                if (!is_array($ruleIds)) continue;
                foreach ($ruleIds as $ruleId) {
                    $key = $premise."\0".$target."\0".$ruleId;
                    $edges[$key] = true;
                }
            }
        }
        return $edges;
    }

    private function fingerprint(array $value): string
    {
        $json = json_encode($this->canonicalize($value), JSON_UNESCAPED_UNICODE
            | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        return hash('sha256', $json);
    }

    private function canonicalize(array $value): array
    {
        foreach ($value as $key=>$item) {
            if (is_array($item)) $value[$key] = $this->canonicalize($item);
        }
        if (!array_is_list($value)) ksort($value, SORT_STRING);
        return $value;
    }

    private function invalid(string $code, array $details = []): array
    {
        return [
            'schema'=>self::SCHEMA,
            'schema_version'=>'1.0.0',
            'engine_version'=>self::VERSION,
            'status'=>'INVALID_INPUT',
            'index'=>null,
            'issues'=>array_merge([['code'=>$code]],$details),
        ];
    }
}
