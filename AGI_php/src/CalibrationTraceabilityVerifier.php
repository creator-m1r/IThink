<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.12 — validates a declared calibration traceability graph.
 *
 * It checks graph topology, record linkage, temporal applicability, scope,
 * evidence byte integrity and declared uncertainty metadata. It does not
 * authenticate instruments, laboratories, certificates, reference standards,
 * SI realizations or the truth of an external accreditation claim.
 */
final class CalibrationTraceabilityVerifier
{
    public const VERSION = 'AL-186.12-PHP-0.1.0';
    private const SCHEMA_ID = 'ithink.calibration-traceability';
    private const SCHEMA_VERSION = '1.0.0';
    private const NODE_TYPES = ['WORKING_INSTRUMENT', 'REFERENCE_STANDARD', 'REFERENCE_REALIZATION'];
    private const EVIDENCE_STATES = ['OBSERVED', 'DECLARED', 'INFERRED', 'UNKNOWN', 'REDACTED'];

    /**
     * @param array<string,mixed> $traceability
     * @param array<string,string> $artifactBytes Artifact ID => exact bytes.
     * @param array<string,mixed> $context Optional sealed measurement context.
     * @return array<string,mixed>
     */
    public function verify(array $traceability, array $artifactBytes, array $context = []): array
    {
        $issues = [];
        $warnings = [];

        foreach (['schema_id', 'schema_version', 'traceability_id', 'target_instrument_id',
            'measurand', 'unit', 'measured_at', 'nodes', 'edges', 'root_basis'] as $field) {
            if (!array_key_exists($field, $traceability)) {
                $issues[] = $this->issue('REQUIRED_FIELD_MISSING', $field);
            }
        }
        if (($traceability['schema_id'] ?? null) !== self::SCHEMA_ID) {
            $issues[] = $this->issue('SCHEMA_ID_UNSUPPORTED', 'schema_id');
        }
        if (($traceability['schema_version'] ?? null) !== self::SCHEMA_VERSION) {
            $issues[] = $this->issue('SCHEMA_VERSION_UNSUPPORTED', 'schema_version');
        }
        foreach (['traceability_id', 'target_instrument_id', 'measurand', 'unit'] as $field) {
            if (!$this->nonEmpty($traceability[$field] ?? null)) {
                $issues[] = $this->issue('IDENTIFIER_OR_SCOPE_INVALID', $field);
            }
        }
        $measuredAt = $this->timestamp($traceability['measured_at'] ?? null);
        if ($measuredAt === null) {
            $issues[] = $this->issue('MEASUREMENT_TIMESTAMP_INVALID', 'measured_at');
        }
        if (isset($context['instrument_id'])
            && ($traceability['target_instrument_id'] ?? null) !== $context['instrument_id']) {
            $issues[] = $this->issue('TARGET_INSTRUMENT_CONTEXT_MISMATCH', 'target_instrument_id');
        }
        if (isset($context['measurand'])
            && ($traceability['measurand'] ?? null) !== $context['measurand']) {
            $issues[] = $this->issue('MEASURAND_CONTEXT_MISMATCH', 'measurand');
        }
        if (isset($context['unit']) && ($traceability['unit'] ?? null) !== $context['unit']) {
            $issues[] = $this->issue('UNIT_CONTEXT_MISMATCH', 'unit');
        }

        $nodes = $traceability['nodes'] ?? null;
        $edges = $traceability['edges'] ?? null;
        if (!is_array($nodes) || !array_is_list($nodes) || $nodes === []) {
            $issues[] = $this->issue('TRACEABILITY_NODES_INVALID', 'nodes');
            $nodes = [];
        }
        if (!is_array($edges) || !array_is_list($edges)) {
            $issues[] = $this->issue('TRACEABILITY_EDGES_INVALID', 'edges');
            $edges = [];
        }

        $nodeMap = [];
        foreach ($nodes as $index => $node) {
            $path = 'nodes.' . $index;
            if (!is_array($node)) {
                $issues[] = $this->issue('TRACEABILITY_NODE_INVALID', $path);
                continue;
            }
            $id = $node['node_id'] ?? null;
            if (!$this->nonEmpty($id) || isset($nodeMap[$id])) {
                $issues[] = $this->issue('NODE_ID_MISSING_OR_DUPLICATE', $path . '.node_id');
                continue;
            }
            $nodeMap[$id] = $node;
            if (!in_array($node['node_type'] ?? null, self::NODE_TYPES, true)) {
                $issues[] = $this->issue('NODE_TYPE_UNSUPPORTED', $path . '.node_type');
            }
            if (!$this->nonEmpty($node['entity_id'] ?? null)) {
                $issues[] = $this->issue('NODE_ENTITY_ID_MISSING', $path . '.entity_id');
            }
            if (!$this->validInterval($node['valid_from'] ?? null, $node['valid_until'] ?? null)) {
                $issues[] = $this->issue('NODE_VALIDITY_INTERVAL_INVALID', $path);
            } elseif ($measuredAt !== null && ($node['node_type'] ?? null) === 'WORKING_INSTRUMENT') {
                $from = $this->timestamp($node['valid_from']);
                $until = $this->timestamp($node['valid_until']);
                if ($from !== null && $measuredAt < $from) {
                    $issues[] = $this->issue('NODE_NOT_VALID_AT_MEASUREMENT', $path . '.valid_from');
                }
                if ($until !== null && $measuredAt > $until) {
                    $issues[] = $this->issue('NODE_EXPIRED_AT_MEASUREMENT', $path . '.valid_until');
                }
            }
            $this->validateScope($node['scope'] ?? null, $traceability, $path . '.scope', $issues);
            $this->validateUncertainty($node['uncertainty'] ?? null, $path . '.uncertainty', $issues, $warnings);
            $this->validateEvidenceState($node, $path, $issues, $warnings);
            if (isset($node['certificate_artifact'])) {
                $this->validateArtifact($node['certificate_artifact'], $path . '.certificate_artifact', $artifactBytes, $issues, $warnings);
            } elseif (($node['node_type'] ?? null) !== 'REFERENCE_REALIZATION') {
                $warnings[] = $this->issue('NODE_CERTIFICATE_NOT_SUPPLIED', $path . '.certificate_artifact');
            }
        }

        $targetFound = false;
        foreach ($nodeMap as $node) {
            if (($node['node_type'] ?? null) === 'WORKING_INSTRUMENT'
                && ($node['entity_id'] ?? null) === ($traceability['target_instrument_id'] ?? null)) {
                $targetFound = true;
            }
        }
        if (!$targetFound) {
            $issues[] = $this->issue('TARGET_INSTRUMENT_NODE_NOT_FOUND', 'target_instrument_id');
        }

        $edgeIds = [];
        $adjacency = [];
        $incoming = [];
        foreach ($edges as $index => $edge) {
            $path = 'edges.' . $index;
            if (!is_array($edge)) {
                $issues[] = $this->issue('TRACEABILITY_EDGE_INVALID', $path);
                continue;
            }
            $edgeId = $edge['edge_id'] ?? null;
            $from = $edge['from_node_id'] ?? null;
            $to = $edge['to_node_id'] ?? null;
            if (!$this->nonEmpty($edgeId) || isset($edgeIds[$edgeId])) {
                $issues[] = $this->issue('EDGE_ID_MISSING_OR_DUPLICATE', $path . '.edge_id');
            } else {
                $edgeIds[$edgeId] = true;
            }
            if (!$this->nonEmpty($from) || !$this->nonEmpty($to)
                || !isset($nodeMap[$from]) || !isset($nodeMap[$to]) || $from === $to) {
                $issues[] = $this->issue('EDGE_ENDPOINT_INVALID', $path);
                continue;
            }
            $adjacency[$from][] = $to;
            $incoming[$to] = ($incoming[$to] ?? 0) + 1;
            if (($edge['relation'] ?? null) !== 'CALIBRATED_AGAINST') {
                $issues[] = $this->issue('EDGE_RELATION_UNSUPPORTED', $path . '.relation');
            }
            $this->validateCalibrationLink($edge, $nodeMap[$from], $nodeMap[$to], $path, $measuredAt, $artifactBytes, $traceability, $issues, $warnings);
        }

        $root = $traceability['root_basis'] ?? null;
        $rootId = is_array($root) ? ($root['node_id'] ?? null) : null;
        if (!$this->nonEmpty($rootId) || !isset($nodeMap[$rootId])) {
            $issues[] = $this->issue('ROOT_BASIS_NODE_NOT_FOUND', 'root_basis.node_id');
        } else {
            if (($nodeMap[$rootId]['node_type'] ?? null) !== 'REFERENCE_REALIZATION') {
                $issues[] = $this->issue('ROOT_BASIS_NOT_REFERENCE_REALIZATION', 'root_basis.node_id');
            }
            if (count($adjacency[$rootId] ?? []) !== 0) {
                $issues[] = $this->issue('ROOT_BASIS_HAS_PARENT', 'root_basis.node_id');
            }
        }
        if (is_array($root)) {
            foreach (['basis_description', 'realization_reference', 'evidence_artifact'] as $field) {
                if (!array_key_exists($field, $root)) {
                    $issues[] = $this->issue('ROOT_BASIS_FIELD_MISSING', 'root_basis.' . $field);
                }
            }
            $this->validateArtifact($root['evidence_artifact'] ?? null, 'root_basis.evidence_artifact', $artifactBytes, $issues, $warnings);
            $this->validateEvidenceState($root, 'root_basis', $issues, $warnings);
            if (!$this->nonEmpty($root['realization_reference'] ?? null)) {
                $warnings[] = $this->issue('REFERENCE_REALIZATION_NOT_EXTERNALLY_CONFIRMED', 'root_basis.realization_reference');
            }
        }

        $cycle = $this->hasCycle($adjacency);
        if ($cycle) {
            $issues[] = $this->issue('TRACEABILITY_GRAPH_CYCLE', 'edges');
        }
        $reachable = $this->reachableFromTarget($traceability['target_instrument_id'] ?? null, $nodeMap, $adjacency);
        if ($rootId !== null && !in_array($rootId, $reachable, true)) {
            $issues[] = $this->issue('ROOT_BASIS_NOT_REACHABLE_FROM_TARGET', 'root_basis.node_id');
        }
        foreach (array_keys($nodeMap) as $nodeId) {
            if (!in_array($nodeId, $reachable, true)) {
                $warnings[] = $this->issue('TRACEABILITY_NODE_DISCONNECTED', 'nodes.' . $nodeId);
            }
        }
        foreach ($reachable as $nodeId) {
            if ($nodeId !== $rootId && count($adjacency[$nodeId] ?? []) === 0) {
                $issues[] = $this->issue('TRACEABILITY_CHAIN_TERMINATES_BEFORE_ROOT', 'nodes.' . $nodeId);
            }
        }

        $status = 'DECLARED_CHAIN_CONSISTENT';
        if ($issues !== []) {
            $status = 'INVALID';
        } elseif ($warnings !== []) {
            $status = 'INDETERMINATE';
        }
        return [
            'schema_id' => 'ithink.calibration-traceability-verification',
            'schema_version' => '1.0.0',
            'verifier_version' => self::VERSION,
            'traceability_id' => $traceability['traceability_id'] ?? null,
            'status' => $status,
            'node_count' => count($nodeMap),
            'edge_count' => count($edges),
            'reachable_node_ids' => $reachable,
            'root_node_id' => $rootId,
            'issue_count' => count($issues),
            'warning_count' => count($warnings),
            'issues' => $issues,
            'warnings' => $warnings,
            'claims' => [
                'graph_structure_checked' => true,
                'declared_calibration_links_checked' => true,
                'artifact_bytes_checked_when_supplied' => true,
                'time_and_scope_checked' => true,
                'uncertainty_metadata_checked_structurally' => true,
                'issuer_authenticity_verified' => false,
                'physical_instrument_identity_verified' => false,
                'reference_standard_authenticity_verified' => false,
                'si_traceability_independently_established' => false,
                'combined_uncertainty_independently_recalculated' => false,
            ],
            'limitations' => [
                'A connected graph is not proof that the declared calibrations physically occurred.',
                'SHA-256 and byte length establish supplied-byte consistency, not issuer authenticity or legal validity.',
                'The root reference realization is a declared anchor; external realization and accreditation claims require independent trust verification.',
                'Uncertainty values are checked for structure and non-negativity only; propagation and covariance calculations are not performed.',
                'A structurally consistent chain is not an independent SI-traceability assessment or fitness-for-purpose decision.',
            ],
        ];
    }

    private function validateCalibrationLink(array $edge, array $fromNode, array $toNode, string $path, ?int $measuredAt, array $artifactBytes, array $traceability, array &$issues, array &$warnings): void
    {
        $cal = $edge['calibration_record'] ?? null;
        if (!is_array($cal)) {
            $issues[] = $this->issue('EDGE_CALIBRATION_RECORD_MISSING', $path . '.calibration_record');
            return;
        }
        foreach (['calibration_id', 'certificate_artifact', 'calibrated_at', 'valid_from', 'valid_until', 'status', 'measurand', 'range', 'unit', 'standard_uncertainty'] as $field) {
            if (!array_key_exists($field, $cal)) {
                $issues[] = $this->issue('EDGE_CALIBRATION_FIELD_MISSING', $path . '.calibration_record.' . $field);
            }
        }
        $calibratedAt = $this->timestamp($cal['calibrated_at'] ?? null);
        if ($calibratedAt === null) {
            $issues[] = $this->issue('EDGE_CALIBRATION_TIMESTAMP_INVALID', $path . '.calibration_record.calibrated_at');
        }
        if (!$this->validInterval($cal['valid_from'] ?? null, $cal['valid_until'] ?? null)) {
            $issues[] = $this->issue('EDGE_CALIBRATION_INTERVAL_INVALID', $path . '.calibration_record');
        } elseif ($calibratedAt !== null) {
            $from = $this->timestamp($cal['valid_from']);
            $until = $this->timestamp($cal['valid_until']);
            if ($from !== null && $calibratedAt < $from) {
                $issues[] = $this->issue('EDGE_CALIBRATION_NOT_YET_VALID', $path . '.calibration_record.valid_from');
            }
            if ($until !== null && $calibratedAt > $until) {
                $issues[] = $this->issue('EDGE_CALIBRATION_EXPIRED', $path . '.calibration_record.valid_until');
            }
        }
        if (($cal['status'] ?? null) !== 'VALID') {
            $warnings[] = $this->issue('EDGE_CALIBRATION_STATUS_NOT_VALID', $path . '.calibration_record.status');
        }
        if (($cal['calibrated_entity_id'] ?? null) !== ($fromNode['entity_id'] ?? null)) {
            $issues[] = $this->issue('EDGE_CALIBRATED_ENTITY_MISMATCH', $path . '.calibration_record.calibrated_entity_id');
        }
        if (($cal['reference_entity_id'] ?? null) !== ($toNode['entity_id'] ?? null)) {
            $issues[] = $this->issue('EDGE_REFERENCE_ENTITY_MISMATCH', $path . '.calibration_record.reference_entity_id');
        }
        foreach ([$fromNode, $toNode] as $nodeIndex => $linkedNode) {
            $nodeFrom = $this->timestamp($linkedNode['valid_from'] ?? null);
            $nodeUntil = $this->timestamp($linkedNode['valid_until'] ?? null);
            if ($calibratedAt !== null && $nodeFrom !== null && $calibratedAt < $nodeFrom) {
                $issues[] = $this->issue('EDGE_NODE_NOT_VALID_AT_CALIBRATION', $path . '.linked_nodes.' . $nodeIndex . '.valid_from');
            }
            if ($calibratedAt !== null && $nodeUntil !== null && $calibratedAt > $nodeUntil) {
                $issues[] = $this->issue('EDGE_NODE_EXPIRED_AT_CALIBRATION', $path . '.linked_nodes.' . $nodeIndex . '.valid_until');
            }
        }
        if (($cal['measurand'] ?? null) !== ($traceability['measurand'] ?? null)) {
            $issues[] = $this->issue('EDGE_MEASURAND_SCOPE_MISMATCH', $path . '.calibration_record.measurand');
        }
        if (($cal['unit'] ?? null) !== ($traceability['unit'] ?? null)) {
            $issues[] = $this->issue('EDGE_UNIT_SCOPE_MISMATCH', $path . '.calibration_record.unit');
        }
        $u = $cal['standard_uncertainty'] ?? null;
        if ((!is_int($u) && !is_float($u)) || !is_finite((float) $u) || $u < 0) {
            $issues[] = $this->issue('EDGE_CALIBRATION_UNCERTAINTY_INVALID', $path . '.calibration_record.standard_uncertainty');
        }
        $this->validateArtifact($cal['certificate_artifact'] ?? null, $path . '.calibration_record.certificate_artifact', $artifactBytes, $issues, $warnings);
        if (!$this->nonEmpty($cal['issuer'] ?? null)) {
            $warnings[] = $this->issue('EDGE_CALIBRATION_ISSUER_UNKNOWN', $path . '.calibration_record.issuer');
        }
        $this->validateEvidenceState($cal, $path . '.calibration_record', $issues, $warnings);
    }

    private function validateScope(mixed $scope, array $traceability, string $path, array &$issues): void
    {
        if (!is_array($scope)
            || ($scope['measurand'] ?? null) !== ($traceability['measurand'] ?? null)
            || ($scope['unit'] ?? null) !== ($traceability['unit'] ?? null)
            || !$this->nonEmpty($scope['range'] ?? null)) {
            $issues[] = $this->issue('NODE_SCOPE_INCOMPLETE_OR_MISMATCHED', $path);
        }
    }

    private function validateUncertainty(mixed $uncertainty, string $path, array &$issues, array &$warnings): void
    {
        if (!is_array($uncertainty)) {
            $issues[] = $this->issue('NODE_UNCERTAINTY_RECORD_INVALID', $path);
            return;
        }
        if ((!is_int($uncertainty['standard_uncertainty'] ?? null)
                && !is_float($uncertainty['standard_uncertainty'] ?? null))
            || !is_finite((float) ($uncertainty['standard_uncertainty'] ?? NAN))
            || ($uncertainty['standard_uncertainty'] ?? -1) < 0) {
            $issues[] = $this->issue('NODE_STANDARD_UNCERTAINTY_INVALID', $path . '.standard_uncertainty');
        }
        if (!$this->nonEmpty($uncertainty['unit'] ?? null)) {
            $issues[] = $this->issue('NODE_UNCERTAINTY_UNIT_MISSING', $path . '.unit');
        }
        if (!$this->nonEmpty($uncertainty['source_ref'] ?? null)) {
            $warnings[] = $this->issue('NODE_UNCERTAINTY_SOURCE_UNKNOWN', $path . '.source_ref');
        }
        if (($uncertainty['independent_recalculation'] ?? null) !== true) {
            $warnings[] = $this->issue('NODE_UNCERTAINTY_NOT_INDEPENDENTLY_RECALCULATED', $path . '.independent_recalculation');
        }
    }

    private function validateArtifact(mixed $artifact, string $path, array $artifactBytes, array &$issues, array &$warnings): void
    {
        if (!is_array($artifact)
            || !$this->nonEmpty($artifact['artifact_id'] ?? null)
            || !is_string($artifact['sha256'] ?? null)
            || preg_match('/^[a-f0-9]{64}$/D', $artifact['sha256']) !== 1
            || !is_int($artifact['byte_length'] ?? null)
            || $artifact['byte_length'] < 0) {
            $issues[] = $this->issue('ARTIFACT_DESCRIPTOR_INVALID', $path);
            return;
        }
        $id = $artifact['artifact_id'];
        if (!array_key_exists($id, $artifactBytes)) {
            $warnings[] = $this->issue('ARTIFACT_BYTES_NOT_SUPPLIED', $path);
            return;
        }
        if (!hash_equals($artifact['sha256'], hash('sha256', $artifactBytes[$id]))) {
            $issues[] = $this->issue('ARTIFACT_SHA256_MISMATCH', $path . '.sha256');
        }
        if (strlen($artifactBytes[$id]) !== $artifact['byte_length']) {
            $issues[] = $this->issue('ARTIFACT_LENGTH_MISMATCH', $path . '.byte_length');
        }
    }

    private function validateEvidenceState(array $record, string $path, array &$issues, array &$warnings): void
    {
        $state = $record['evidence_status'] ?? 'UNKNOWN';
        if (!in_array($state, self::EVIDENCE_STATES, true)) {
            $issues[] = $this->issue('EVIDENCE_STATUS_INVALID', $path . '.evidence_status');
        } elseif (in_array($state, ['UNKNOWN', 'INFERRED', 'REDACTED'], true)) {
            $warnings[] = $this->issue('EVIDENCE_NOT_DIRECTLY_OBSERVED', $path . '.evidence_status');
        }
        if (in_array($state, ['OBSERVED', 'DECLARED'], true) && !$this->nonEmpty($record['source_ref'] ?? null)) {
            $issues[] = $this->issue('EVIDENCE_SOURCE_REFERENCE_MISSING', $path . '.source_ref');
        }
    }

    private function hasCycle(array $adjacency): bool
    {
        $state = [];
        $visit = function (string $node) use (&$visit, &$state, $adjacency): bool {
            if (($state[$node] ?? 0) === 1) {
                return true;
            }
            if (($state[$node] ?? 0) === 2) {
                return false;
            }
            $state[$node] = 1;
            foreach ($adjacency[$node] ?? [] as $next) {
                if ($visit($next)) {
                    return true;
                }
            }
            $state[$node] = 2;
            return false;
        };
        foreach (array_keys($adjacency) as $node) {
            if ($visit((string) $node)) {
                return true;
            }
        }
        return false;
    }

    private function reachableFromTarget(mixed $targetInstrumentId, array $nodeMap, array $adjacency): array
    {
        $start = null;
        foreach ($nodeMap as $id => $node) {
            if (($node['node_type'] ?? null) === 'WORKING_INSTRUMENT'
                && ($node['entity_id'] ?? null) === $targetInstrumentId) {
                $start = $id;
                break;
            }
        }
        if ($start === null) {
            return [];
        }
        $visited = [];
        $queue = [$start];
        while ($queue !== []) {
            $current = array_shift($queue);
            if (isset($visited[$current])) {
                continue;
            }
            $visited[$current] = true;
            foreach ($adjacency[$current] ?? [] as $next) {
                $queue[] = $next;
            }
        }
        return array_keys($visited);
    }

    private function validInterval(mixed $from, mixed $until): bool
    {
        $start = $this->timestamp($from);
        $end = $this->timestamp($until);
        return $start !== null && $end !== null && $end >= $start;
    }

    private function timestamp(mixed $value): ?int
    {
        if (!is_string($value) || trim($value) === '') {
            return null;
        }
        try {
            return (new \DateTimeImmutable($value))->getTimestamp();
        } catch (\Throwable) {
            return null;
        }
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }
}
