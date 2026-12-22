<?php
declare(strict_types=1);

namespace IThink\\AgiPhp;

/**
 * AL-186.27 — explicit evidence/claim provenance graph.
 *
 * Structural relations are recorded, not interpreted as proof of truth.
 * No confidence score, source-quality score or automatic fact promotion is made.
 */
final class ResearchEvidenceClaimProvenanceEngine
{
    public const VERSION = 'AL-186.27-PHP-0.1.0';
    private const SCHEMA_ID = 'ithink.research-evidence-claim-provenance';

    private const EVIDENCE_TYPES = [
        'OBSERVATION', 'SOURCE_DOCUMENT', 'EXPERIMENT_RESULT',
        'COMPUTED_RESULT', 'HYPOTHESIS', 'HUMAN_REVIEW', 'REFERENCE',
    ];
    private const CLAIM_STATES = [
        'OBSERVED', 'REPORTED', 'DERIVED', 'HYPOTHESIS',
        'PROVISIONAL_CONCLUSION', 'REVIEWED_CONCLUSION',
    ];
    private const RELATIONS = [
        'SUPPORTS', 'REFUTES', 'DERIVED_FROM', 'DEPENDS_ON',
        'ASSUMES', 'VERIFIED_BY', 'CONTRADICTS',
    ];

    public function analyze(array $evidence, array $claims, array $relations): array
    {
        $issues = [];
        if (!array_is_list($evidence)) $issues[] = $this->issue('EVIDENCE_NOT_LIST', 'evidence');
        if (!array_is_list($claims)) $issues[] = $this->issue('CLAIMS_NOT_LIST', 'claims');
        if (!array_is_list($relations)) $issues[] = $this->issue('RELATIONS_NOT_LIST', 'relations');
        if ($issues !== []) return $this->report('INVALID_INPUT', $issues, null);

        $evidenceById = [];
        foreach ($evidence as $i => $item) {
            $path = 'evidence.' . $i;
            if (!is_array($item)) { $issues[] = $this->issue('EVIDENCE_INVALID', $path); continue; }
            $id = $item['evidence_id'] ?? null;
            $type = $item['evidence_type'] ?? null;
            if (!is_string($id) || trim($id) === '') { $issues[] = $this->issue('EVIDENCE_ID_INVALID', $path . '.evidence_id'); continue; }
            if (isset($evidenceById[$id])) $issues[] = $this->issue('EVIDENCE_ID_DUPLICATE', $path . '.evidence_id');
            if (!is_string($type) || !in_array($type, self::EVIDENCE_TYPES, true)) $issues[] = $this->issue('EVIDENCE_TYPE_INVALID', $path . '.evidence_type');
            if (!is_string($item['description'] ?? null) || trim($item['description']) === '') $issues[] = $this->issue('EVIDENCE_DESCRIPTION_INVALID', $path . '.description');
            if (isset($item['artifact_sha256']) && (!is_string($item['artifact_sha256']) || preg_match('/^[a-f0-9]{64}$/', $item['artifact_sha256']) !== 1)) {
                $issues[] = $this->issue('ARTIFACT_SHA256_INVALID', $path . '.artifact_sha256');
            }
            $evidenceById[$id] = $item;
        }

        $claimsById = [];
        foreach ($claims as $i => $claim) {
            $path = 'claims.' . $i;
            if (!is_array($claim)) { $issues[] = $this->issue('CLAIM_INVALID', $path); continue; }
            $id = $claim['claim_id'] ?? null;
            $state = $claim['epistemic_state'] ?? null;
            if (!is_string($id) || trim($id) === '') { $issues[] = $this->issue('CLAIM_ID_INVALID', $path . '.claim_id'); continue; }
            if (isset($claimsById[$id])) $issues[] = $this->issue('CLAIM_ID_DUPLICATE', $path . '.claim_id');
            if (!is_string($claim['statement'] ?? null) || trim($claim['statement']) === '') $issues[] = $this->issue('CLAIM_STATEMENT_INVALID', $path . '.statement');
            if (!is_string($state) || !in_array($state, self::CLAIM_STATES, true)) $issues[] = $this->issue('CLAIM_EPISTEMIC_STATE_INVALID', $path . '.epistemic_state');
            $claimsById[$id] = $claim;
        }

        $support = [];
        $refute = [];
        $adjacency = [];
        $relationIds = [];
        foreach ($relations as $i => $relation) {
            $path = 'relations.' . $i;
            if (!is_array($relation)) { $issues[] = $this->issue('RELATION_INVALID', $path); continue; }
            $id = $relation['relation_id'] ?? null;
            $from = $relation['from_id'] ?? null;
            $to = $relation['to_id'] ?? null;
            $kind = $relation['relation_type'] ?? null;
            if (!is_string($id) || trim($id) === '') $issues[] = $this->issue('RELATION_ID_INVALID', $path . '.relation_id');
            elseif (isset($relationIds[$id])) $issues[] = $this->issue('RELATION_ID_DUPLICATE', $path . '.relation_id');
            else $relationIds[$id] = true;
            if (!is_string($kind) || !in_array($kind, self::RELATIONS, true)) $issues[] = $this->issue('RELATION_TYPE_INVALID', $path . '.relation_type');
            if (!is_string($from) || !is_string($to) || $from === $to) {
                $issues[] = $this->issue('RELATION_ENDPOINT_INVALID', $path);
                continue;
            }
            $fromExists = isset($evidenceById[$from]) || isset($claimsById[$from]);
            $toExists = isset($evidenceById[$to]) || isset($claimsById[$to]);
            if (!$fromExists || !$toExists) $issues[] = $this->issue('RELATION_ENDPOINT_UNKNOWN', $path);
            if (is_string($kind) && in_array($kind, ['DERIVED_FROM', 'DEPENDS_ON'], true) && $fromExists && $toExists) {
                $adjacency[$from][] = $to;
            }
            if (is_string($kind) && in_array($kind, ['SUPPORTS', 'REFUTES'], true)) {
                if (isset($evidenceById[$from]) && isset($claimsById[$to])) {
                    if ($kind === 'SUPPORTS') $support[$to][] = $id;
                    else $refute[$to][] = $id;
                } else {
                    $issues[] = $this->issue('SUPPORT_REFUTE_DIRECTION_INVALID', $path);
                }
            }
        }

        $cycle = $this->findCycle($adjacency);
        if ($cycle !== null) $issues[] = $this->issue('PROVENANCE_CYCLE', implode(' -> ', $cycle));
        if ($issues !== []) return $this->report('INVALID_GRAPH', $issues, [
            'cycle_witness' => $cycle,
            'evidence_count' => count($evidence),
            'claim_count' => count($claims),
            'relation_count' => count($relations),
        ]);

        $assessments = [];
        foreach ($claims as $claim) {
            $id = $claim['claim_id'];
            $s = count($support[$id] ?? []);
            $r = count($refute[$id] ?? []);
            $structural = $s > 0 && $r > 0 ? 'CONTESTED'
                : ($s > 0 ? 'HAS_SUPPORT_LINKS' : ($r > 0 ? 'HAS_REFUTATION_LINKS' : 'NO_EVIDENCE_LINKS'));
            $assessments[] = [
                'claim_id' => $id,
                'epistemic_state' => $claim['epistemic_state'],
                'support_relation_count' => $s,
                'refutation_relation_count' => $r,
                'structural_assessment' => $structural,
                'is_truth_established' => false,
                'support_relation_ids' => $support[$id] ?? [],
                'refutation_relation_ids' => $refute[$id] ?? [],
            ];
        }

        $graph = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => '1.0.0',
            'evidence' => $evidence,
            'claims' => $claims,
            'relations' => $relations,
        ];
        try {
            $fingerprint = hash('sha256', $this->encode($graph));
        } catch (\\JsonException) {
            return $this->report('INVALID_GRAPH', [$this->issue('GRAPH_NOT_JSON_SERIALIZABLE', 'graph')], null);
        }
        return $this->report('GRAPH_ANALYZED', [], [
            'graph_fingerprint_sha256' => $fingerprint,
            'evidence_count' => count($evidence),
            'claim_count' => count($claims),
            'relation_count' => count($relations),
            'claim_assessments' => $assessments,
            'provenance_cycle' => false,
            'truth_established' => false,
            'automatic_fact_promotion' => false,
            'source_quality_scored' => false,
        ]);
    }

    private function findCycle(array $adjacency): ?array
    {
        $state = [];
        $stack = [];
        $visit = function (string $node) use (&$visit, &$state, &$stack, $adjacency): ?array {
            $state[$node] = 1;
            $stack[] = $node;
            foreach ($adjacency[$node] ?? [] as $next) {
                if (($state[$next] ?? 0) === 1) {
                    $position = array_search($next, $stack, true);
                    return array_merge(array_slice($stack, $position === false ? 0 : $position), [$next]);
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
        $nodes = array_unique(array_merge(array_keys($adjacency), ...array_values($adjacency ?: [[]])));
        foreach ($nodes as $node) {
            if (($state[$node] ?? 0) === 0) {
                $cycle = $visit((string)$node);
                if ($cycle !== null) return $cycle;
            }
        }
        return null;
    }

    private function encode(mixed $value): string
    {
        return json_encode($this->canonicalize($value),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRESERVE_ZERO_FRACTION | JSON_THROW_ON_ERROR);
    }

    private function canonicalize(mixed $value): mixed
    {
        if (!is_array($value)) return $value;
        if (array_is_list($value)) return array_map(fn($item) => $this->canonicalize($item), $value);
        $keys = array_keys($value);
        usort($keys, fn($a, $b) => strcmp((string)$a, (string)$b));
        $result = [];
        foreach ($keys as $key) $result[$key] = $this->canonicalize($value[$key]);
        return $result;
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }

    private function report(string $status, array $issues, ?array $result): array
    {
        return [
            'schema_id' => 'ithink.research-evidence-claim-provenance-report',
            'schema_version' => '1.0.0',
            'engine_version' => self::VERSION,
            'status' => $status,
            'issue_count' => count($issues),
            'issues' => $issues,
            'result' => $result,
        ];
    }
}
