<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-030 -> AL-195-A41 normalized provenance projection adapter.
 *
 * This adapter consumes a normalized projection envelope produced only after
 * the canonical AL-030 envelope has been parsed by its owning subsystem.
 * It does not authenticate signatures, authorize producers, evaluate trust,
 * or accept evidence into persistent knowledge.
 */
final class Al030ProvenanceProjection
{
    public const PROJECTION_SCHEMA_VERSION = 1;

    /**
     * Expected normalized envelope:
     * [
     *   'projection_schema_version' => 1,
     *   'envelope_id' => string,
     *   'producer_node_id' => string,
     *   'nodes' => [
     *     ['id' => string, 'kind' => AL-030 node type, 'version' => ?string,
     *      'lineage_complete' => bool]
     *   ],
     *   'edges' => [
     *     ['from' => string, 'to' => string, 'relation' => AL-030 relation]
     *   ]
     * ]
     *
     * @return array<string,mixed>
     */
    public function project(array $envelope): array
    {
        $schemaVersion = $envelope['projection_schema_version'] ?? null;
        if ($schemaVersion !== self::PROJECTION_SCHEMA_VERSION) {
            return $this->rejected('UNSUPPORTED_PROJECTION_SCHEMA', [
                'receivedSchemaVersion' => $schemaVersion,
            ]);
        }

        $envelopeId = trim((string) ($envelope['envelope_id'] ?? ''));
        $producerNodeId = trim((string) ($envelope['producer_node_id'] ?? ''));
        if ($envelopeId === '' || $producerNodeId === '') {
            return $this->rejected('ENVELOPE_ID_OR_PRODUCER_MISSING');
        }
        if (!isset($envelope['nodes']) || !is_array($envelope['nodes']) || !array_is_list($envelope['nodes'])) {
            return $this->rejected('NODE_LIST_MISSING_OR_INVALID');
        }
        if (!isset($envelope['edges']) || !is_array($envelope['edges']) || !array_is_list($envelope['edges'])) {
            return $this->rejected('EDGE_LIST_MISSING_OR_INVALID');
        }

        $nodesById = [];
        $gaps = is_array($envelope['normalization_gaps'] ?? null) ? $envelope['normalization_gaps'] : [];
        $projectionMetadata = is_array($envelope['projection_metadata'] ?? null) ? $envelope['projection_metadata'] : [];
        foreach ($envelope['nodes'] as $index => $record) {
            if (!is_array($record)) {
                return $this->rejected('NODE_RECORD_INVALID', ['nodeIndex' => $index]);
            }
            $id = trim((string) ($record['id'] ?? ''));
            $kindToken = trim((string) ($record['kind'] ?? ''));
            $externalKind = trim((string) ($record['externalKind'] ?? $kindToken));
            if ($id === '' || $kindToken === '') {
                return $this->rejected('NODE_ID_OR_KIND_MISSING', ['nodeIndex' => $index]);
            }
            if (isset($nodesById[$id])) {
                return $this->rejected('DUPLICATE_NODE_ID', ['nodeId' => $id]);
            }

            $mappedKind = LineageNodeKind::fromAl030Type($kindToken);
            if ($mappedKind === null && $externalKind !== $kindToken) {
                $mappedKind = LineageNodeKind::fromAl030Type($externalKind);
            }
            $completeDeclared = array_key_exists('lineage_complete', $record);
            $lineageComplete = $completeDeclared ? (bool) $record['lineage_complete'] : false;
            $node = [
                'id' => $id,
                'kind' => ($mappedKind ?? LineageNodeKind::OpaqueExternal)->value,
                'version' => isset($record['version']) ? (string) $record['version'] : null,
                'lineageComplete' => $lineageComplete && $mappedKind !== null,
            ];
            if ($externalKind !== $kindToken) {
                $node['externalKind'] = $externalKind;
            }
            if ($mappedKind === null || $mappedKind === LineageNodeKind::OpaqueExternal) {
                $gaps[] = [
                    'type' => 'UNKNOWN_NODE_KIND',
                    'nodeId' => $id,
                    'externalKind' => $externalKind,
                ];
            }
            if (!$completeDeclared) {
                $gaps[] = ['type' => 'LINEAGE_COMPLETENESS_UNDECLARED', 'nodeId' => $id];
            } elseif (!$lineageComplete) {
                $gaps[] = ['type' => 'SOURCE_LINEAGE_INCOMPLETE', 'nodeId' => $id];
            }
            $nodesById[$id] = $node;
        }

        $edges = [];
        foreach ($envelope['edges'] as $index => $record) {
            if (!is_array($record)) {
                return $this->rejected('EDGE_RECORD_INVALID', ['edgeIndex' => $index]);
            }
            $from = trim((string) ($record['from'] ?? ''));
            $to = trim((string) ($record['to'] ?? ''));
            $externalRelation = trim((string) ($record['relation'] ?? ''));
            if ($from === '' || $to === '') {
                return $this->rejected('EDGE_ENDPOINT_MISSING', ['edgeIndex' => $index]);
            }

            foreach ([$from, $to] as $endpoint) {
                if (!isset($nodesById[$endpoint])) {
                    $nodesById[$endpoint] = [
                        'id' => $endpoint,
                        'kind' => LineageNodeKind::OpaqueExternal->value,
                        'version' => null,
                        'lineageComplete' => false,
                        'externalKind' => 'unresolved_endpoint',
                    ];
                    $gaps[] = ['type' => 'MISSING_NODE_REFERENCE', 'nodeId' => $endpoint, 'edgeIndex' => $index];
                }
            }

            $mappedRelation = $externalRelation === ''
                ? null
                : LineageEdgeType::fromAl030Relation($externalRelation);
            if ($mappedRelation === null) {
                $edges[] = [
                    'from' => $from,
                    'to' => $to,
                    'type' => LineageEdgeType::UnresolvedRelation->value,
                ];
                $nodesById[$from]['lineageComplete'] = false;
                $nodesById[$to]['lineageComplete'] = false;
                $gaps[] = [
                    'type' => 'UNKNOWN_RELATION',
                    'from' => $from,
                    'to' => $to,
                    'externalRelation' => $externalRelation,
                ];
                continue;
            }

            $edges[] = [
                'from' => $from,
                'to' => $to,
                'type' => $mappedRelation->value,
            ];
        }

        try {
            $graph = new LineageGraph(array_values($nodesById), $edges);
        } catch (\InvalidArgumentException $exception) {
            return $this->rejected('INVALID_PROJECTED_GRAPH', [
                'cause' => $exception->getMessage(),
            ]);
        }

        $hasIncompleteNode = false;
        foreach ($nodesById as $node) {
            if (!$node['lineageComplete']) {
                $hasIncompleteNode = true;
                break;
            }
        }

        $snapshot = $graph->toArray();
        return [
            'status' => ($gaps === [] && !$hasIncompleteNode) ? 'PROJECTED_COMPLETE' : 'PROJECTED_PARTIAL',
            'acceptanceStatus' => 'NOT_ASSESSED',
            'envelopeId' => $envelopeId,
            'producerNodeId' => $producerNodeId,
            'projectionSchemaVersion' => self::PROJECTION_SCHEMA_VERSION,
            'sourceEnvelopeMetadata' => $projectionMetadata,
            'graph' => $snapshot,
            'graphHash' => $snapshot['graphHash'],
            'gaps' => $gaps,
            'limitations' => [
                'AL030_CANONICAL_ENVELOPE_VALIDATION_NOT_PERFORMED_HERE',
                'SIGNATURE_NOT_VERIFIED',
                'PRODUCER_AUTHORIZATION_NOT_VERIFIED',
                'TRUST_PROFILE_NOT_EVALUATED',
                'ACCESS_AND_RETENTION_POLICY_NOT_EVALUATED',
                'NO_KNOWLEDGE_PROMOTION_OR_PERSISTENT_WRITE',
            ],
        ];
    }

    /** @return array<string,mixed> */
    private function rejected(string $reason, array $details = []): array
    {
        return [
            'status' => 'REJECTED',
            'acceptanceStatus' => 'NOT_ASSESSED',
            'reason' => $reason,
            'details' => $details,
            'graph' => null,
            'graphHash' => null,
            'gaps' => [],
            'limitations' => [
                'NO_SIGNATURE_OR_AUTHORIZATION_VALIDATION',
                'NO_KNOWLEDGE_PROMOTION_OR_PERSISTENT_WRITE',
            ],
        ];
    }
}
