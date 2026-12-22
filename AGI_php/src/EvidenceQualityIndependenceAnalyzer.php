<?php
declare(strict_types=1);

namespace IThink\\AgiPhp;

/**
 * AL-186.28 — evidence quality dimensions and source-independence analysis.
 *
 * The analyzer reports recorded provenance relationships and caller-supplied
 * methodological assessments. It never infers scientific truth or a numeric score.
 */
final class EvidenceQualityIndependenceAnalyzer
{
    public const VERSION = 'AL-186.28-PHP-0.1.0';
    private const JUDGEMENTS = ['LOW_CONCERN', 'SOME_CONCERNS', 'HIGH_CONCERN', 'NOT_ASSESSED', 'NOT_APPLICABLE', 'UNKNOWN'];
    private const DOMAINS = ['STUDY_DESIGN', 'SAMPLING', 'MEASUREMENT', 'ANALYSIS', 'CONFOUNDING', 'SELECTIVE_REPORTING', 'FUNDING_CONFLICT', 'REPRODUCIBILITY', 'OTHER'];

    public function analyze(array $evidence, array $methods, array $assessments): array
    {
        $issues = [];
        foreach (['evidence' => $evidence, 'methods' => $methods, 'assessments' => $assessments] as $name => $items) {
            if (!array_is_list($items)) $issues[] = $this->issue('COLLECTION_NOT_LIST', $name);
        }
        if ($issues !== []) return $this->report('INVALID_INPUT', $issues, null);

        $methodIndex = [];
        foreach ($methods as $i => $method) {
            $path = 'methods.' . $i;
            if (!is_array($method)) { $issues[] = $this->issue('METHOD_INVALID', $path); continue; }
            $id = $method['method_id'] ?? null;
            if (!is_string($id) || trim($id) === '') { $issues[] = $this->issue('METHOD_ID_INVALID', $path); continue; }
            if (isset($methodIndex[$id])) $issues[] = $this->issue('METHOD_ID_DUPLICATE', $path . '.method_id');
            foreach (['method_name', 'procedure'] as $field) {
                if (!is_string($method[$field] ?? null) || trim($method[$field]) === '') $issues[] = $this->issue('METHOD_FIELD_REQUIRED', $path . '.' . $field);
            }
            if (isset($method['conditions']) && !is_array($method['conditions'])) $issues[] = $this->issue('METHOD_CONDITIONS_INVALID', $path . '.conditions');
            try {
                $this->encode($method);
            } catch (\\JsonException) {
                $issues[] = $this->issue('METHOD_NOT_JSON_SERIALIZABLE', $path);
            }
            $methodIndex[$id] = $method;
        }

        $evidenceIndex = [];
        $parentGraph = [];
        $originGroups = [];
        $hashGroups = [];
        foreach ($evidence as $i => $item) {
            $path = 'evidence.' . $i;
            if (!is_array($item)) { $issues[] = $this->issue('EVIDENCE_INVALID', $path); continue; }
            $id = $item['evidence_id'] ?? null;
            if (!is_string($id) || trim($id) === '') { $issues[] = $this->issue('EVIDENCE_ID_INVALID', $path); continue; }
            if (isset($evidenceIndex[$id])) $issues[] = $this->issue('EVIDENCE_ID_DUPLICATE', $path . '.evidence_id');
            if (!is_string($item['source_kind'] ?? null) || trim($item['source_kind']) === '') $issues[] = $this->issue('SOURCE_KIND_REQUIRED', $path . '.source_kind');
            $origin = $item['primary_origin_id'] ?? null;
            if ($origin !== null && (!is_string($origin) || trim($origin) === '')) $issues[] = $this->issue('PRIMARY_ORIGIN_INVALID', $path . '.primary_origin_id');
            $methodId = $item['method_id'] ?? null;
            if ($methodId !== null && (!is_string($methodId) || !isset($methodIndex[$methodId]))) $issues[] = $this->issue('METHOD_REFERENCE_UNKNOWN', $path . '.method_id');
            $parents = $item['parent_evidence_ids'] ?? [];
            if (!is_array($parents) || !array_is_list($parents)) {
                $issues[] = $this->issue('PARENT_IDS_INVALID', $path . '.parent_evidence_ids');
                $parents = [];
            }
            foreach ($parents as $parent) {
                if (!is_string($parent) || $parent === '' || $parent === $id) $issues[] = $this->issue('PARENT_ID_INVALID', $path . '.parent_evidence_ids');
                else $parentGraph[$id][] = $parent;
            }
            $digest = $item['content_sha256'] ?? null;
            if ($digest !== null && (!is_string($digest) || preg_match('/^[a-f0-9]{64}$/', $digest) !== 1)) $issues[] = $this->issue('CONTENT_DIGEST_INVALID', $path . '.content_sha256');
            if (isset($item['limitations']) && (!is_array($item['limitations']) || !array_is_list($item['limitations']))) $issues[] = $this->issue('LIMITATIONS_INVALID', $path . '.limitations');
            $evidenceIndex[$id] = $item;
            if (is_string($origin) && $origin !== '') $originGroups[$origin][] = $id;
            if (is_string($digest) && $digest !== '') $hashGroups[$digest][] = $id;
        }

        foreach ($parentGraph as $child => $parents) {
            foreach ($parents as $parent) {
                if (!isset($evidenceIndex[$parent])) $issues[] = $this->issue('PARENT_EVIDENCE_UNKNOWN', 'evidence.' . $child . '.parent_evidence_ids');
            }
        }

        $cycle = $this->findCycle($parentGraph);
        if ($cycle !== null) $issues[] = $this->issue('SOURCE_LINEAGE_CYCLE', implode(' -> ', $cycle));

        $assessmentIndex = [];
        foreach ($assessments as $i => $assessment) {
            $path = 'assessments.' . $i;
            if (!is_array($assessment)) { $issues[] = $this->issue('ASSESSMENT_INVALID', $path); continue; }
            $id = $assessment['assessment_id'] ?? null;
            if (!is_string($id) || trim($id) === '') $issues[] = $this->issue('ASSESSMENT_ID_INVALID', $path . '.assessment_id');
            elseif (isset($assessmentIndex[$id])) $issues[] = $this->issue('ASSESSMENT_ID_DUPLICATE', $path . '.assessment_id');
            else $assessmentIndex[$id] = true;
            if (!is_string($assessment['evidence_id'] ?? null) || !isset($evidenceIndex[$assessment['evidence_id']])) $issues[] = $this->issue('ASSESSMENT_EVIDENCE_UNKNOWN', $path . '.evidence_id');
            if (!is_string($assessment['domain'] ?? null) || !in_array($assessment['domain'], self::DOMAINS, true)) $issues[] = $this->issue('ASSESSMENT_DOMAIN_INVALID', $path . '.domain');
            if (!is_string($assessment['judgement'] ?? null) || !in_array($assessment['judgement'], self::JUDGEMENTS, true)) $issues[] = $this->issue('ASSESSMENT_JUDGEMENT_INVALID', $path . '.judgement');
            foreach (['rationale', 'assessed_by'] as $field) {
                if (!is_string($assessment[$field] ?? null) || trim($assessment[$field]) === '') $issues[] = $this->issue('ASSESSMENT_FIELD_REQUIRED', $path . '.' . $field);
            }
            if (!is_array($assessment['basis_evidence_ids'] ?? null) || !array_is_list($assessment['basis_evidence_ids'])) $issues[] = $this->issue('ASSESSMENT_BASIS_INVALID', $path . '.basis_evidence_ids');
            else foreach ($assessment['basis_evidence_ids'] as $basis) {
                if (!is_string($basis) || !isset($evidenceIndex[$basis])) $issues[] = $this->issue('ASSESSMENT_BASIS_UNKNOWN', $path . '.basis_evidence_ids');
            }
        }

        if ($issues !== []) return $this->report('INVALID_GRAPH', $issues, ['lineage_cycle_witness' => $cycle]);

        $pairs = [];
        $ids = array_keys($evidenceIndex);
        for ($i = 0, $n = count($ids); $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $a = $evidenceIndex[$ids[$i]];
                $b = $evidenceIndex[$ids[$j]];
                $aId = $ids[$i];
                $bId = $ids[$j];
                $sameOrigin = isset($a['primary_origin_id'], $b['primary_origin_id'])
                    && $a['primary_origin_id'] !== null && $a['primary_origin_id'] === $b['primary_origin_id'];
                $sharedAncestors = array_values(array_intersect($this->ancestors($aId, $parentGraph), $this->ancestors($bId, $parentGraph)));
                $independence = $sameOrigin ? 'SAME_PRIMARY_ORIGIN'
                    : ($sharedAncestors !== [] ? 'SHARED_UPSTREAM_ORIGIN'
                    : ((!empty($a['primary_origin_id']) && !empty($b['primary_origin_id'])) ? 'DISTINCT_RECORDED_ORIGINS' : 'INDEPENDENCE_UNKNOWN'));
                $methodComparison = $this->compareMethods($a['method_id'] ?? null, $b['method_id'] ?? null, $methodIndex);
                $pairs[] = [
                    'evidence_a' => $aId,
                    'evidence_b' => $bId,
                    'origin_relationship' => $independence,
                    'shared_ancestor_evidence_ids' => $sharedAncestors,
                    'method_comparison' => $methodComparison,
                    'independence_proven' => false,
                ];
            }
        }

        $profiles = [];
        foreach ($evidenceIndex as $id => $item) {
            $profiles[] = [
                'evidence_id' => $id,
                'primary_origin_id' => $item['primary_origin_id'] ?? null,
                'method_id' => $item['method_id'] ?? null,
                'source_kind' => $item['source_kind'],
                'limitations' => $item['limitations'] ?? [],
                'quality_assessments' => array_values(array_filter($assessments, fn($a) => ($a['evidence_id'] ?? null) === $id)),
                'quality_score' => null,
            ];
        }

        return $this->report('ANALYZED', [], [
            'evidence_count' => count($evidenceIndex),
            'method_count' => count($methodIndex),
            'assessment_count' => count($assessments),
            'origin_groups' => $this->groups($originGroups),
            'exact_content_duplicate_groups' => $this->groups($hashGroups),
            'pairwise_origin_analysis' => $pairs,
            'evidence_profiles' => $profiles,
            'lineage_cycle' => false,
            'independence_proven' => false,
            'quality_scored' => false,
            'scientific_truth_established' => false,
        ]);
    }

    private function compareMethods(?string $a, ?string $b, array $methods): string
    {
        if ($a === null || $b === null || !isset($methods[$a], $methods[$b])) return 'METHOD_COMPARISON_UNKNOWN';
        return hash('sha256', $this->encode($methods[$a])) === hash('sha256', $this->encode($methods[$b]))
            ? 'MATCHING_RECORDED_METHOD' : 'DIFFERENT_RECORDED_METHOD';
    }

    private function ancestors(string $id, array $graph): array
    {
        $seen = [];
        $walk = function (string $node) use (&$walk, &$seen, $graph): void {
            foreach ($graph[$node] ?? [] as $parent) {
                if (isset($seen[$parent])) continue;
                $seen[$parent] = true;
                $walk($parent);
            }
        };
        $walk($id);
        $values = array_keys($seen);
        sort($values, SORT_STRING);
        return $values;
    }

    private function findCycle(array $graph): ?array
    {
        $state = [];
        $stack = [];
        $visit = function (string $node) use (&$visit, &$state, &$stack, $graph): ?array {
            $state[$node] = 1;
            $stack[] = $node;
            foreach ($graph[$node] ?? [] as $next) {
                if (($state[$next] ?? 0) === 1) {
                    $pos = array_search($next, $stack, true);
                    return array_merge(array_slice($stack, $pos === false ? 0 : $pos), [$next]);
                }
                if (($state[$next] ?? 0) === 0) {
                    $cycle = $visit($next);
                    if ($cycle !== null) return $cycle;
                }
            }
            array_pop($stack);
            $state[$node] = 2;
            return null;
        };
        $nodes = array_unique(array_merge(array_keys($graph), ...array_values($graph ?: [[]])));
        foreach ($nodes as $node) {
            if (($state[$node] ?? 0) === 0) {
                $cycle = $visit((string)$node);
                if ($cycle !== null) return $cycle;
            }
        }
        return null;
    }

    private function groups(array $groups): array
    {
        $result = [];
        foreach ($groups as $key => $ids) if (count($ids) > 1) $result[] = ['group_key' => $key, 'evidence_ids' => $ids];
        return $result;
    }

    private function encode(mixed $value): string
    {
        return json_encode($this->canonicalize($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
    }

    private function canonicalize(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (array_is_list($value)) return array_map(fn($v) => $this->canonicalize($v), $value);
        $keys = array_keys($value);
        usort($keys, fn($a, $b) => strcmp((string)$a, (string)$b));
        $out = [];
        foreach ($keys as $key) $out[$key] = $this->canonicalize($value[$key]);
        return $out;
    }

    private function issue(string $code, string $path): array { return ['code' => $code, 'path' => $path]; }

    private function report(string $status, array $issues, ?array $result): array
    {
        return ['schema_id' => 'ithink.evidence-quality-independence-report', 'schema_version' => '1.0.0',
            'engine_version' => self::VERSION, 'status' => $status, 'issue_count' => count($issues),
            'issues' => $issues, 'result' => $result];
    }
}
