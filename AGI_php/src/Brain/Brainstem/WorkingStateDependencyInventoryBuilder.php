<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Brainstem;

use InvalidArgumentException;

/**
 * Builds a provenance-bound dependency inventory from one immutable Working
 * State checkpoint plus independently enumerated subsystem receipts.
 * Only explicit typed dependency metadata is recognized; arbitrary text is
 * never interpreted as an edge.
 */
final class WorkingStateDependencyInventoryBuilder
{
    public const FORMAT = 'working-state-dependency-inventory/1';
    private const REQUIRED_DOMAINS = [
        'long_term_memory', 'procedure_registry', 'goal_registry',
        'causal_trace_store', 'knowledge_store', 'external_effect_ledger',
    ];
    private const COLLECTIONS = [
        'procedure_results', 'knowledge_candidates', 'trace',
        'open_questions', 'conflicts', 'memory_refs',
    ];
    private const MAX_NODES = 100000;
    private const MAX_EDGES = 500000;

    /** @param array<string,mixed> $checkpoint @param list<array<string,mixed>> $domainReceipts */
    public function build(array $checkpoint, int $currentRevisionNo, array $domainReceipts): array
    {
        if ($currentRevisionNo < 1) {
            throw new InvalidArgumentException('DEPENDENCY_INVENTORY_CURRENT_REVISION_INVALID');
        }
        $findings = [];
        $unresolved = [];
        $systemId = $checkpoint['system_id'] ?? null;
        $stateHash = $checkpoint['state_sha256'] ?? null;
        if (($checkpoint['format'] ?? null) !== UnifiedWorkingState::FORMAT
            || !is_string($systemId) || trim($systemId) === ''
            || !is_int($checkpoint['state_version'] ?? null) || $checkpoint['state_version'] < 0
            || !is_int($checkpoint['cycle'] ?? null) || $checkpoint['cycle'] < 0
            || !is_string($stateHash) || preg_match('/^[a-f0-9]{64}$/D', $stateHash) !== 1) {
            $findings[] = ['code' => 'WORKING_STATE_CHECKPOINT_METADATA_INVALID', 'severity' => 'BLOCKING'];
        } else {
            $payload = $checkpoint;
            unset($payload['state_sha256']);
            if (!hash_equals($stateHash, UnifiedCanonical::sha256($payload))) {
                $findings[] = ['code' => 'WORKING_STATE_CHECKPOINT_HASH_MISMATCH', 'severity' => 'BLOCKING'];
            }
        }

        $nodes = [];
        $edges = [];
        foreach (self::COLLECTIONS as $field) {
            $records = $checkpoint[$field] ?? [];
            if (!is_array($records)) {
                $findings[] = ['code' => 'WORKING_STATE_COLLECTION_INVALID', 'field' => $field, 'severity' => 'BLOCKING'];
                continue;
            }
            foreach ($records as $index => $record) {
                if (!is_array($record)) {
                    $unresolved[] = ['code' => 'WORKING_STATE_RECORD_NOT_STRUCTURED', 'field' => $field, 'index' => $index];
                    continue;
                }
                $metadata = $record['dependency_metadata'] ?? null;
                if (!is_array($metadata)) {
                    $unresolved[] = ['code' => 'WORKING_STATE_DEPENDENCY_METADATA_MISSING', 'field' => $field, 'index' => $index];
                    continue;
                }
                $node = $this->normalizeNode($metadata, $currentRevisionNo, 'working_state:' . $field . ':' . (string) $index, $findings);
                if ($node === null) {
                    continue;
                }
                $content = $record;
                unset($content['dependency_metadata']);
                if (!hash_equals($node['content_sha256'], UnifiedCanonical::sha256($content))) {
                    $findings[] = ['code' => 'WORKING_STATE_RECORD_CONTENT_HASH_MISMATCH', 'node_id' => $node['id'], 'severity' => 'BLOCKING'];
                }
                $nodes[] = $node;
                $references = $metadata['dependency_refs'] ?? [];
                if (!is_array($references)) {
                    $findings[] = ['code' => 'WORKING_STATE_DEPENDENCY_REFS_INVALID', 'node_id' => $node['id'], 'severity' => 'BLOCKING'];
                    continue;
                }
                foreach ($references as $referenceIndex => $reference) {
                    if (!is_array($reference) || !is_string($reference['target_id'] ?? null)
                        || trim($reference['target_id']) === '' || !is_string($reference['relation'] ?? null)
                        || trim($reference['relation']) === '' || !is_string($reference['evidence_ref'] ?? null)
                        || trim($reference['evidence_ref']) === '') {
                        $findings[] = ['code' => 'WORKING_STATE_DEPENDENCY_REF_INVALID', 'node_id' => $node['id'], 'reference_index' => $referenceIndex, 'severity' => 'BLOCKING'];
                        continue;
                    }
                    $edges[] = [
                        'source_id' => $reference['target_id'],
                        'dependent_id' => $node['id'],
                        'relation' => $reference['relation'],
                        'evidence_ref' => $reference['evidence_ref'],
                    ];
                }
            }
        }

        $byDomain = [];
        foreach ($domainReceipts as $receiptIndex => $receipt) {
            if (!is_array($receipt) || !is_string($receipt['domain'] ?? null)
                || !in_array($receipt['domain'], self::REQUIRED_DOMAINS, true)) {
                $findings[] = ['code' => 'DOMAIN_RECEIPT_DOMAIN_INVALID', 'receipt_index' => $receiptIndex, 'severity' => 'BLOCKING'];
                continue;
            }
            $domain = $receipt['domain'];
            if (isset($byDomain[$domain])) {
                $findings[] = ['code' => 'DOMAIN_RECEIPT_DUPLICATE', 'domain' => $domain, 'severity' => 'BLOCKING'];
                continue;
            }
            $byDomain[$domain] = $receipt;
        }

        $receiptManifest = [];
        foreach (self::REQUIRED_DOMAINS as $domain) {
            $receipt = $byDomain[$domain] ?? null;
            if ($receipt === null) {
                $findings[] = ['code' => 'DOMAIN_RECEIPT_MISSING', 'domain' => $domain, 'severity' => 'BLOCKING'];
                continue;
            }
            $valid = is_string($receipt['snapshot_id'] ?? null) && trim($receipt['snapshot_id']) !== ''
                && ($receipt['source_revision_no'] ?? null) === $currentRevisionNo
                && ($receipt['coverage_complete'] ?? false) === true
                && ($receipt['enumeration_complete'] ?? false) === true
                && is_string($receipt['evidence_ref'] ?? null) && trim($receipt['evidence_ref']) !== ''
                && is_array($receipt['nodes'] ?? null) && is_array($receipt['edges'] ?? null)
                && ($receipt['enumerated_node_count'] ?? null) === count($receipt['nodes'])
                && ($receipt['enumerated_edge_count'] ?? null) === count($receipt['edges']);
            if (!$valid) {
                $findings[] = ['code' => 'DOMAIN_RECEIPT_INCOMPLETE_OR_INVALID', 'domain' => $domain, 'severity' => 'BLOCKING'];
                continue;
            }
            $receiptNodes = [];
            foreach ($receipt['nodes'] as $nodeIndex => $rawNode) {
                if (!is_array($rawNode)) {
                    $findings[] = ['code' => 'DOMAIN_NODE_INVALID', 'domain' => $domain, 'node_index' => $nodeIndex, 'severity' => 'BLOCKING'];
                    continue;
                }
                $node = $this->normalizeNode($rawNode, $currentRevisionNo, $domain . ':' . $nodeIndex, $findings);
                if ($node !== null) {
                    $receiptNodes[] = $node;
                    $nodes[] = $node;
                }
            }
            foreach ($receipt['edges'] as $edgeIndex => $edge) {
                if (!is_array($edge) || !is_string($edge['source_id'] ?? null)
                    || !is_string($edge['dependent_id'] ?? null) || !is_string($edge['relation'] ?? null)
                    || trim($edge['relation']) === '' || !is_string($edge['evidence_ref'] ?? null)
                    || trim($edge['evidence_ref']) === '') {
                    $findings[] = ['code' => 'DOMAIN_EDGE_INVALID', 'domain' => $domain, 'edge_index' => $edgeIndex, 'severity' => 'BLOCKING'];
                    continue;
                }
                $edges[] = [
                    'source_id' => $edge['source_id'],
                    'dependent_id' => $edge['dependent_id'],
                    'relation' => $edge['relation'],
                    'evidence_ref' => $edge['evidence_ref'],
                ];
            }
            $receiptManifest[] = [
                'domain' => $domain,
                'snapshot_id' => $receipt['snapshot_id'],
                'source_revision_no' => $receipt['source_revision_no'],
                'evidence_ref' => $receipt['evidence_ref'],
                'node_count' => count($receiptNodes),
                'edge_count' => count($receipt['edges']),
                'receipt_sha256' => UnifiedCanonical::sha256($receipt),
            ];
        }

        if (count($nodes) > self::MAX_NODES || count($edges) > self::MAX_EDGES) {
            $findings[] = ['code' => 'DEPENDENCY_INVENTORY_SIZE_LIMIT_EXCEEDED', 'severity' => 'BLOCKING'];
        }
        $nodeIds = [];
        foreach ($nodes as $node) {
            if (isset($nodeIds[$node['id']])) {
                $findings[] = ['code' => 'DEPENDENCY_NODE_ID_DUPLICATE', 'node_id' => $node['id'], 'severity' => 'BLOCKING'];
            }
            $nodeIds[$node['id']] = true;
        }
        $edgeKeys = [];
        foreach ($edges as $index => $edge) {
            if (!isset($nodeIds[$edge['source_id']]) || !isset($nodeIds[$edge['dependent_id']])) {
                $findings[] = ['code' => 'DEPENDENCY_EDGE_ENDPOINT_MISSING', 'edge_index' => $index, 'severity' => 'BLOCKING'];
                continue;
            }
            if ($edge['source_id'] === $edge['dependent_id']) {
                $findings[] = ['code' => 'DEPENDENCY_SELF_REFERENCE', 'edge_index' => $index, 'severity' => 'BLOCKING'];
            }
            $key = $edge['source_id'] . "\0" . $edge['dependent_id'] . "\0" . $edge['relation'];
            if (isset($edgeKeys[$key])) {
                $findings[] = ['code' => 'DEPENDENCY_EDGE_DUPLICATE', 'edge_index' => $index, 'severity' => 'BLOCKING'];
            }
            $edgeKeys[$key] = true;
        }

        usort($nodes, static fn (array $a, array $b): int => strcmp($a['id'], $b['id']));
        usort($edges, static fn (array $a, array $b): int =>
            [$a['source_id'], $a['dependent_id'], $a['relation'], $a['evidence_ref']]
            <=> [$b['source_id'], $b['dependent_id'], $b['relation'], $b['evidence_ref']]
        );
        usort($unresolved, static fn (array $a, array $b): int =>
            [$a['code'], $a['field'] ?? '', $a['index'] ?? -1]
            <=> [$b['code'], $b['field'] ?? '', $b['index'] ?? -1]
        );
        usort($findings, static fn (array $a, array $b): int =>
            [$a['code'], $a['domain'] ?? '', $a['field'] ?? '', $a['edge_index'] ?? -1]
            <=> [$b['code'], $b['domain'] ?? '', $b['field'] ?? '', $b['edge_index'] ?? -1]
        );
        $blocking = count(array_filter($findings, static fn (array $f): bool => $f['severity'] === 'BLOCKING'));
        return [
            'format' => self::FORMAT,
            'system_id' => is_string($systemId) ? $systemId : null,
            'coverage_complete' => $blocking === 0 && $unresolved === [],
            'current_checkpoint_revision_no' => $currentRevisionNo,
            'current_checkpoint_state_version' => $checkpoint['state_version'] ?? null,
            'current_checkpoint_cycle' => $checkpoint['cycle'] ?? null,
            'current_checkpoint_state_sha256' => is_string($stateHash) ? $stateHash : null,
            'source_checkpoint_sha256' => UnifiedCanonical::sha256($checkpoint),
            'nodes' => $nodes,
            'edges' => $edges,
            'node_count' => count($nodes),
            'edge_count' => count($edges),
            'domain_receipts' => $receiptManifest,
            'required_domains' => self::REQUIRED_DOMAINS,
            'covered_domains' => array_column($receiptManifest, 'domain'),
            'unresolved_working_state_records' => $unresolved,
            'findings' => $findings,
            'builder' => 'WorkingStateDependencyInventoryBuilder/1',
            'mutation_performed' => false,
            'restore_performed' => false,
            'authorization_granted' => false,
        ];
    }

    /** @param array<string,mixed> $raw @param list<array<string,mixed>> $findings @return array<string,mixed>|null */
    private function normalizeNode(array $raw, int $currentRevisionNo, string $source, array &$findings): ?array
    {
        $id = $raw['node_id'] ?? $raw['id'] ?? null;
        $kind = $raw['kind'] ?? null;
        $revision = $raw['created_revision_no'] ?? null;
        $stateVersion = $raw['created_state_version'] ?? null;
        $cycle = $raw['created_cycle'] ?? null;
        $hash = $raw['content_sha256'] ?? null;
        if (!is_string($id) || trim($id) === '' || !is_string($kind) || trim($kind) === ''
            || !is_int($revision) || $revision < 1 || $revision > $currentRevisionNo
            || !is_int($stateVersion) || $stateVersion < 0 || !is_int($cycle) || $cycle < 0
            || !is_string($hash) || preg_match('/^[a-f0-9]{64}$/D', $hash) !== 1) {
            $findings[] = ['code' => 'DEPENDENCY_NODE_METADATA_INVALID', 'source' => $source, 'severity' => 'BLOCKING'];
            return null;
        }
        return [
            'id' => $id,
            'kind' => $kind,
            'created_revision_no' => $revision,
            'created_state_version' => $stateVersion,
            'created_cycle' => $cycle,
            'content_sha256' => $hash,
        ];
    }
}
