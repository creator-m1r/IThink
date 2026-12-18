<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Converts an explicitly versioned AL-030 interoperability DTO into the
 * narrow graph DTO consumed by Al030ProvenanceProjection.
 *
 * This is NOT a parser or validator for an arbitrary serialized
 * ProvenanceEnvelope. The AL-030 owner must first parse and validate its
 * canonical envelope, then map it to this documented projection DTO.
 */
final class Al030EnvelopeProjectionNormalizer
{
    public const DTO_SCHEMA_VERSION = 2;

    private const REQUIRED_FIELDS = [
        'projection_schema_version',
        'envelope_id',
        'schema_version',
        'producer_node_id',
        'producer_incarnation',
        'producer_role',
        'claim_refs',
        'evidence_refs',
        'source_refs',
        'lineage_edges',
        'transformation_refs',
        'input_digests',
        'output_digests',
        'causal_context',
        'created_at',
        'valid_time',
        'signature_ref',
        'authorization_scope',
        'privacy_labels',
        'retention_class',
        'trust_snapshot_ref',
        'completeness_manifest',
    ];

    /** @return array<string,mixed> */
    public function normalize(array $dto): array
    {
        $missing = array_values(array_diff(self::REQUIRED_FIELDS, array_keys($dto)));
        if ($missing !== []) {
            return $this->rejected('REQUIRED_FIELD_MISSING', ['fields' => $missing]);
        }

        if ($dto['projection_schema_version'] !== self::DTO_SCHEMA_VERSION) {
            return $this->rejected('UNSUPPORTED_PROJECTION_DTO_VERSION', [
                'received' => $dto['projection_schema_version'],
                'supported' => self::DTO_SCHEMA_VERSION,
            ]);
        }

        $allowed = array_fill_keys(self::REQUIRED_FIELDS, true);
        $unknown = array_values(array_diff(array_keys($dto), array_keys($allowed)));
        if ($unknown !== []) {
            return $this->rejected('UNRECOGNIZED_PROJECTION_FIELDS', [
                'fields' => $unknown,
                'instruction' => 'Define a new DTO schema version; do not silently discard fields.',
            ]);
        }

        $envelopeId = $this->requiredString($dto['envelope_id']);
        $producerNodeId = $this->requiredString($dto['producer_node_id']);
        $schemaVersion = $dto['schema_version'];
        if ($envelopeId === null || $producerNodeId === null || (!is_string($schemaVersion) && !is_int($schemaVersion)) || trim((string) $schemaVersion) === '') {
            return $this->rejected('ENVELOPE_ID_PRODUCER_OR_SCHEMA_VERSION_INVALID');
        }

        $listFields = [
            'claim_refs',
            'evidence_refs',
            'source_refs',
            'lineage_edges',
            'transformation_refs',
            'input_digests',
            'output_digests',
            'privacy_labels',
        ];
        foreach ($listFields as $field) {
            if (!is_array($dto[$field]) || !array_is_list($dto[$field])) {
                return $this->rejected('FIELD_MUST_BE_LIST', ['field' => $field]);
            }
        }
        foreach (['causal_context', 'valid_time'] as $field) {
            if (!is_array($dto[$field]) && $dto[$field] !== null) {
                return $this->rejected('FIELD_MUST_BE_OBJECT_OR_NULL', ['field' => $field]);
            }
        }
        if (!is_array($dto['completeness_manifest']) ||
            array_diff(array_keys($dto['completeness_manifest']), ['lineage_complete', 'gaps']) !== [] ||
            !is_bool($dto['completeness_manifest']['lineage_complete'] ?? null) ||
            !is_array($dto['completeness_manifest']['gaps'] ?? null) ||
            !array_is_list($dto['completeness_manifest']['gaps'])) {
            return $this->rejected('COMPLETENESS_MANIFEST_INVALID');
        }
        foreach ($dto['completeness_manifest']['gaps'] as $gapIndex => $gap) {
            if (!is_array($gap) || array_diff(array_keys($gap), ['code', 'details']) !== [] ||
                !is_string($gap['code'] ?? null) || trim($gap['code']) === '') {
                return $this->rejected('COMPLETENESS_GAP_INVALID', ['index' => $gapIndex]);
            }
        }
        if ($dto['completeness_manifest']['lineage_complete'] && $dto['completeness_manifest']['gaps'] !== []) {
            return $this->rejected('COMPLETENESS_MANIFEST_CONTRADICTORY');
        }
        if (!is_string($dto['producer_incarnation']) || trim($dto['producer_incarnation']) === '' ||
            !is_string($dto['producer_role']) || trim($dto['producer_role']) === '' ||
            !is_string($dto['created_at']) || trim($dto['created_at']) === '' || !is_array($dto['privacy_labels']) ||
            !is_array($dto['input_digests']) || !is_array($dto['output_digests'])) {
            return $this->rejected('ENVELOPE_METADATA_TYPE_INVALID');
        }
        foreach ($dto['privacy_labels'] as $label) {
            if (!is_string($label) || trim($label) === '') {
                return $this->rejected('PRIVACY_LABEL_INVALID');
            }
        }
        foreach (['signature_ref', 'retention_class', 'trust_snapshot_ref'] as $field) {
            if ($dto[$field] !== null && !is_string($dto[$field])) {
                return $this->rejected('OPTIONAL_METADATA_TYPE_INVALID', ['field' => $field]);
            }
        }
        if ($dto['authorization_scope'] !== null && !is_string($dto['authorization_scope']) && !is_array($dto['authorization_scope'])) {
            return $this->rejected('OPTIONAL_METADATA_TYPE_INVALID', ['field' => 'authorization_scope']);
        }

        $nodes = [];
        $nodeIds = [];
        $gaps = [];
        $referenceGroups = [
            'claim_refs' => null,
            'evidence_refs' => 'EvidenceRecord',
            'source_refs' => 'SourceRecord',
            'transformation_refs' => 'Transformation',
        ];

        foreach ($referenceGroups as $field => $fixedKind) {
            foreach ($dto[$field] as $index => $reference) {
                if (!is_array($reference)) {
                    return $this->rejected('REFERENCE_RECORD_INVALID', ['field' => $field, 'index' => $index]);
                }
                $kind = $fixedKind ?? ($reference['kind'] ?? null);
                if (!is_string($kind) || trim($kind) === '') {
                    return $this->rejected('REFERENCE_KIND_MISSING', ['field' => $field, 'index' => $index]);
                }
                if ($field === 'claim_refs' && !in_array($kind, ['Claim', 'ClaimVersion'], true)) {
                    return $this->rejected('CLAIM_REFERENCE_KIND_INVALID', ['index' => $index, 'kind' => $kind]);
                }
                $allowedReferenceFields = ['id', 'version', 'lineage_complete'];
                if ($field === 'claim_refs') {
                    $allowedReferenceFields[] = 'kind';
                }
                if (array_diff(array_keys($reference), $allowedReferenceFields) !== []) {
                    return $this->rejected('UNRECOGNIZED_REFERENCE_FIELDS', ['field' => $field, 'index' => $index]);
                }
                $normalized = $this->normalizeReference($reference, $kind);
                if ($normalized === null) {
                    return $this->rejected('REFERENCE_ID_VERSION_OR_COMPLETENESS_INVALID', ['field' => $field, 'index' => $index]);
                }
                $id = $normalized['id'];
                if (isset($nodeIds[$id])) {
                    return $this->rejected('DUPLICATE_TYPED_REFERENCE', ['nodeId' => $id]);
                }
                $nodeIds[$id] = true;
                $nodes[] = [
                    'id' => $id,
                    'kind' => $normalized['kind'],
                    'version' => $normalized['version'],
                    'lineage_complete' => $normalized['lineageComplete'],
                    'externalId' => $normalized['externalId'],
                    'externalKind' => $kind,
                ];
                if (!$normalized['lineageComplete']) {
                    $gaps[] = ['type' => 'SOURCE_LINEAGE_INCOMPLETE', 'nodeId' => $id, 'referenceGroup' => $field];
                }
                if ($normalized['kind'] === LineageNodeKind::OpaqueExternal->value) {
                    $gaps[] = ['type' => 'UNKNOWN_NODE_KIND', 'nodeId' => $id, 'externalKind' => $kind];
                }
            }
        }

        $edges = [];
        foreach ($dto['lineage_edges'] as $index => $edge) {
            if (!is_array($edge) || array_diff(array_keys($edge), ['from', 'to', 'relation']) !== [] ||
                !isset($edge['from'], $edge['to']) || !is_array($edge['from']) || !is_array($edge['to']) ||
                !array_key_exists('relation', $edge) || !is_string($edge['relation'])) {
                return $this->rejected('LINEAGE_EDGE_RECORD_INVALID', ['index' => $index]);
            }
            if (array_diff(array_keys($edge['from']), ['id', 'version', 'lineage_complete', 'kind']) !== [] ||
                array_diff(array_keys($edge['to']), ['id', 'version', 'lineage_complete', 'kind']) !== []) {
                return $this->rejected('UNRECOGNIZED_EDGE_ENDPOINT_FIELDS', ['index' => $index]);
            }
            $from = $this->normalizeReference($edge['from'], (string) ($edge['from']['kind'] ?? ''));
            $to = $this->normalizeReference($edge['to'], (string) ($edge['to']['kind'] ?? ''));
            if ($from === null || $to === null) {
                return $this->rejected('LINEAGE_EDGE_ENDPOINT_INVALID', ['index' => $index]);
            }
            foreach ([$from, $to] as $endpoint) {
                if (!isset($nodeIds[$endpoint['id']])) {
                    $nodes[] = [
                        'id' => $endpoint['id'],
                        'kind' => LineageNodeKind::OpaqueExternal->value,
                        'version' => $endpoint['version'],
                        'lineage_complete' => false,
                        'externalId' => $endpoint['externalId'],
                        'externalKind' => $endpoint['externalKind'],
                    ];
                    $nodeIds[$endpoint['id']] = true;
                    $gaps[] = ['type' => 'MISSING_NODE_REFERENCE', 'nodeId' => $endpoint['id'], 'edgeIndex' => $index];
                }
            }
            $edges[] = [
                'from' => $from['id'],
                'to' => $to['id'],
                'relation' => $edge['relation'],
            ];
        }

        foreach ($dto['completeness_manifest']['gaps'] as $gap) {
            $gaps[] = [
                'type' => 'AL030_COMPLETENESS_GAP',
                'code' => $gap['code'],
                'details' => $gap['details'] ?? null,
            ];
        }
        if (!$dto['completeness_manifest']['lineage_complete'] && $dto['completeness_manifest']['gaps'] === []) {
            $gaps[] = ['type' => 'AL030_COMPLETENESS_UNDECLARED_GAP'];
        }

        return [
            'status' => 'NORMALIZED',
            'projection' => [
                'projection_schema_version' => Al030ProvenanceProjection::PROJECTION_SCHEMA_VERSION,
                'envelope_id' => $envelopeId,
                'producer_node_id' => $producerNodeId,
                'nodes' => $nodes,
                'edges' => $edges,
                'projection_metadata' => [
                    'al030_schema_version' => $schemaVersion,
                    'producer_incarnation' => $dto['producer_incarnation'],
                    'producer_role' => $dto['producer_role'],
                    'input_digests' => $dto['input_digests'],
                    'output_digests' => $dto['output_digests'],
                    'causal_context' => $dto['causal_context'],
                    'created_at' => $dto['created_at'],
                    'valid_time' => $dto['valid_time'],
                    'signature_ref' => $dto['signature_ref'],
                    'authorization_scope' => $dto['authorization_scope'],
                    'privacy_labels' => $dto['privacy_labels'],
                    'retention_class' => $dto['retention_class'],
                    'trust_snapshot_ref' => $dto['trust_snapshot_ref'],
                    'completeness_manifest' => $dto['completeness_manifest'],
                ],
                'normalization_gaps' => $gaps,
            ],
            'limitations' => [
                'CANONICAL_AL030_ENVELOPE_PARSING_NOT_PERFORMED',
                'SIGNATURE_NOT_VERIFIED',
                'AUTHORIZATION_NOT_VERIFIED',
                'TRUST_NOT_EVALUATED',
                'ACCESS_AND_RETENTION_POLICY_NOT_EVALUATED',
                'NO_KNOWLEDGE_PROMOTION_OR_PERSISTENT_WRITE',
            ],
        ];
    }

    /** @return array{id:string,kind:string,version:?string,lineageComplete:bool,externalId:string,externalKind:string}|null */
    private function normalizeReference(array $reference, string $kind): ?array
    {
        $externalId = $this->requiredString($reference['id'] ?? null);
        $versionValue = $reference['version'] ?? null;
        $complete = $reference['lineage_complete'] ?? null;
        if ($externalId === null || ($versionValue !== null && !is_string($versionValue)) || !is_bool($complete)) {
            return null;
        }
        $version = $versionValue;
        $mappedKind = LineageNodeKind::fromAl030Type($kind);
        $internalKind = $mappedKind?->value ?? LineageNodeKind::OpaqueExternal->value;
        $identityKind = $mappedKind?->value ?? ('external_' . rawurlencode($kind));
        $nodeId = $identityKind . ':' . rawurlencode($externalId) . ':' . rawurlencode($version ?? '');
        return [
            'id' => $nodeId,
            'kind' => $internalKind,
            'version' => $version,
            'lineageComplete' => $complete && $mappedKind !== null,
            'externalId' => $externalId,
            'externalKind' => $kind,
        ];
    }

    private function requiredString(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }
        $value = trim($value);
        return $value === '' ? null : $value;
    }

    /** @return array<string,mixed> */
    private function rejected(string $reason, array $details = []): array
    {
        return [
            'status' => 'REJECTED',
            'reason' => $reason,
            'details' => $details,
            'projection' => null,
            'limitations' => [
                'CANONICAL_AL030_ENVELOPE_PARSING_NOT_PERFORMED',
                'NO_KNOWLEDGE_PROMOTION_OR_PERSISTENT_WRITE',
            ],
        ];
    }
}
