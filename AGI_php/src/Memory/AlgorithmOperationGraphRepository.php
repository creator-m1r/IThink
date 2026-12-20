<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

/**
 * Stores source-grounded, non-executable algorithm operation graph candidates.
 *
 * The operation vocabulary is loaded from SQL registries. This class contains
 * generic persistence and graph-integrity mechanics, not domain knowledge.
 */
final class AlgorithmOperationGraphRepository
{
    private PDO $pdo;
    private MemoryRepository $memory;

    public function __construct(PDO $pdo, MemoryRepository $memory)
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('AlgorithmOperationGraphRepository requires SQLite PDO');
        }
        $this->pdo = $pdo;
        $this->memory = $memory;
    }

    /**
     * @param array<string,mixed> $graph
     * @return array<string,mixed>
     */
    public function storeGraph(array $graph): array
    {
        foreach (['candidate_id', 'parser_key', 'parser_version', 'nodes', 'edges', 'variables'] as $field) {
            if (!array_key_exists($field, $graph)) {
                throw new InvalidArgumentException('Missing operation graph field: ' . $field);
            }
        }
        foreach (['candidate_id', 'parser_key', 'parser_version'] as $field) {
            if (!is_string($graph[$field]) || trim($graph[$field]) === '') {
                throw new InvalidArgumentException('Operation graph field must be a non-empty string: ' . $field);
            }
        }
        foreach (['nodes', 'edges', 'variables'] as $field) {
            if (!is_array($graph[$field])) {
                throw new InvalidArgumentException('Operation graph collection must be an array: ' . $field);
            }
        }
        if ($graph['nodes'] === []) {
            throw new InvalidArgumentException('Operation graph must contain at least one node');
        }

        $candidate = $this->memory->getStructuredCandidate((string) $graph['candidate_id']);
        if ($candidate === null) {
            throw new InvalidArgumentException('Structured algorithm candidate not found');
        }
        $profileQuery = $this->pdo->prepare(
            'SELECT target_record_type FROM memory_structuring_profiles
             WHERE profile_key=:key AND profile_version=:version'
        );
        $profileQuery->execute([
            ':key' => $candidate['profile_key'],
            ':version' => $candidate['profile_version'],
        ]);
        if ($profileQuery->fetchColumn() !== 'algorithm') {
            throw new InvalidArgumentException('Operation graph requires an algorithm passport candidate');
        }
        $document = $this->memory->getDocument((string) $candidate['document_id'], (int) $candidate['document_version']);
        if ($document === null || !hash_equals((string) $candidate['source_content_sha256'], (string) $document['content_sha256'])) {
            throw new InvalidArgumentException('Operation graph candidate source version/hash mismatch');
        }

        // Allocate a snapshot identity before deriving child IDs. Including the
        // snapshot identity prevents a later graph revision from colliding with
        // node/edge/variable primary keys from an earlier immutable snapshot.
        $snapshotSeed = hash('sha256', MemoryRepository::encodeCanonical([
            'candidate_id' => $candidate['candidate_id'],
            'parser_key' => $graph['parser_key'],
            'parser_version' => $graph['parser_version'],
            'nodes' => $graph['nodes'],
            'edges' => $graph['edges'],
            'variables' => $graph['variables'],
        ]));
        $graphId = 'og-' . substr(hash('sha256', $candidate['candidate_id'] . "\0" . $graph['parser_key'] . "\0" . $graph['parser_version'] . "\0" . $snapshotSeed), 0, 40);

        $nodeTypes = $this->registry('memory_operation_node_types', 'node_type_key');
        $edgeTypes = $this->registry('memory_operation_edge_types', 'edge_type_key');
        $variableTypes = $this->registry('memory_operation_variable_types', 'variable_type_key');

        $nodes = [];
        $nodeIds = [];
        $entryKeys = [];
        $terminalKeys = [];
        foreach (array_values($graph['nodes']) as $index => $node) {
            if (!is_array($node)) {
                throw new InvalidArgumentException('Every operation node must be an object-like array');
            }
            foreach (['node_key', 'node_type_key', 'source_extraction_id', 'source_start_byte', 'source_end_byte', 'source_excerpt'] as $required) {
                if (!array_key_exists($required, $node)) {
                    throw new InvalidArgumentException('Missing operation node field: ' . $required);
                }
            }
            $key = $this->requiredString($node['node_key'], 'node_key');
            $typeKey = $this->requiredString($node['node_type_key'], 'node_type_key');
            if (isset($nodeIds[$key])) {
                throw new InvalidArgumentException('Duplicate operation node key: ' . $key);
            }
            if (!isset($nodeTypes[$typeKey])) {
                throw new InvalidArgumentException('Unknown SQL operation node type: ' . $typeKey);
            }
            $source = $this->validateSourceSpan(
                $this->requiredString($node['source_extraction_id'], 'source_extraction_id'),
                $this->requiredInteger($node['source_start_byte'], 'source_start_byte'),
                $this->requiredInteger($node['source_end_byte'], 'source_end_byte'),
                $this->requiredString($node['source_excerpt'], 'source_excerpt'),
                $candidate,
                $document
            );
            $nodeId = 'ogn-' . substr(hash('sha256', $graphId . "\0" . $key), 0, 40);
            $nodeIds[$key] = $nodeId;
            $type = $nodeTypes[$typeKey];
            if ((int) $type['is_entry'] === 1) {
                $entryKeys[] = $key;
            }
            if ((int) $type['is_terminal'] === 1) {
                $terminalKeys[] = $key;
            }
            $nodes[] = [
                'node_id' => $nodeId,
                'node_key' => $key,
                'node_type_key' => $typeKey,
                'ordinal' => array_key_exists('ordinal', $node) ? $this->requiredInteger($node['ordinal'], 'ordinal') : $index,
                'label' => $this->optionalString($node['label'] ?? '', 'label'),
                'description' => $this->optionalString($node['description'] ?? '', 'description'),
                'payload' => $this->optionalArray($node['payload'] ?? [], 'node.payload'),
                'source' => $source,
            ];
        }

        $edges = [];
        $edgeKeys = [];
        $controlAdjacency = [];
        $controlLabels = [];
        foreach ($graph['edges'] as $edge) {
            if (!is_array($edge)) {
                throw new InvalidArgumentException('Every operation edge must be an object-like array');
            }
            foreach (['edge_key', 'from_node_key', 'to_node_key', 'edge_type_key', 'source_extraction_id', 'source_start_byte', 'source_end_byte', 'source_excerpt'] as $required) {
                if (!array_key_exists($required, $edge)) {
                    throw new InvalidArgumentException('Missing operation edge field: ' . $required);
                }
            }
            $edgeKey = $this->requiredString($edge['edge_key'], 'edge_key');
            if (isset($edgeKeys[$edgeKey])) {
                throw new InvalidArgumentException('Duplicate operation edge key: ' . $edgeKey);
            }
            $edgeKeys[$edgeKey] = true;
            $fromKey = $this->requiredString($edge['from_node_key'], 'from_node_key');
            $toKey = $this->requiredString($edge['to_node_key'], 'to_node_key');
            $typeKey = $this->requiredString($edge['edge_type_key'], 'edge_type_key');
            if (!isset($nodeIds[$fromKey], $nodeIds[$toKey])) {
                throw new InvalidArgumentException('Operation edge references an unknown node key');
            }
            if (!isset($edgeTypes[$typeKey])) {
                throw new InvalidArgumentException('Unknown SQL operation edge type: ' . $typeKey);
            }
            $source = $this->validateSourceSpan(
                $this->requiredString($edge['source_extraction_id'], 'source_extraction_id'),
                $this->requiredInteger($edge['source_start_byte'], 'source_start_byte'),
                $this->requiredInteger($edge['source_end_byte'], 'source_end_byte'),
                $this->requiredString($edge['source_excerpt'], 'source_excerpt'),
                $candidate,
                $document
            );
            $edgeId = 'oge-' . substr(hash('sha256', $graphId . "\0" . $edgeKey), 0, 40);
            $type = $edgeTypes[$typeKey];
            if (in_array($type['edge_domain'], ['CONTROL', 'EXCEPTION'], true)) {
                $controlAdjacency[$fromKey][] = $toKey;
                $label = $type['control_label'];
                if (is_string($label) && $label !== '') {
                    $controlLabels[$fromKey][] = $label;
                }
            }
            $edges[] = [
                'edge_id' => $edgeId,
                'edge_key' => $edgeKey,
                'from_node_id' => $nodeIds[$fromKey],
                'to_node_id' => $nodeIds[$toKey],
                'from_node_key' => $fromKey,
                'to_node_key' => $toKey,
                'edge_type_key' => $typeKey,
                'condition' => $this->optionalArray($edge['condition'] ?? [], 'edge.condition'),
                'payload' => $this->optionalArray($edge['payload'] ?? [], 'edge.payload'),
                'source' => $source,
            ];
        }

        $variables = [];
        $variableKeys = [];
        foreach ($graph['variables'] as $variable) {
            if (!is_array($variable)) {
                throw new InvalidArgumentException('Every operation variable must be an object-like array');
            }
            foreach (['variable_key', 'variable_type_key', 'mutability', 'source_extraction_id', 'source_start_byte', 'source_end_byte', 'source_excerpt'] as $required) {
                if (!array_key_exists($required, $variable)) {
                    throw new InvalidArgumentException('Missing operation variable field: ' . $required);
                }
            }
            $key = $this->requiredString($variable['variable_key'], 'variable_key');
            $scope = $this->optionalString($variable['scope_key'] ?? 'graph', 'scope_key');
            $identity = $scope . "\0" . $key;
            if (isset($variableKeys[$identity])) {
                throw new InvalidArgumentException('Duplicate operation variable in scope: ' . $scope . '/' . $key);
            }
            $variableKeys[$identity] = true;
            $typeKey = $this->requiredString($variable['variable_type_key'], 'variable_type_key');
            if (!isset($variableTypes[$typeKey])) {
                throw new InvalidArgumentException('Unknown SQL operation variable type: ' . $typeKey);
            }
            $mutability = (string) $variable['mutability'];
            if (!in_array($mutability, ['CONSTANT', 'MUTABLE', 'UNKNOWN'], true)) {
                throw new InvalidArgumentException('Unsupported variable mutability: ' . $mutability);
            }
            $source = $this->validateSourceSpan(
                $this->requiredString($variable['source_extraction_id'], 'source_extraction_id'),
                $this->requiredInteger($variable['source_start_byte'], 'source_start_byte'),
                $this->requiredInteger($variable['source_end_byte'], 'source_end_byte'),
                $this->requiredString($variable['source_excerpt'], 'source_excerpt'),
                $candidate,
                $document
            );
            $variableId = 'ogv-' . substr(hash('sha256', $graphId . "\0" . $scope . "\0" . $key), 0, 40);
            $variables[] = [
                'variable_id' => $variableId,
                'variable_key' => $key,
                'variable_type_key' => $typeKey,
                'scope_key' => $scope,
                'mutability' => $mutability,
                'initial_value' => $variable['initial_value'] ?? null,
                'description' => $this->optionalString($variable['description'] ?? '', 'description'),
                'source' => $source,
            ];
        }

        $structuralReport = $this->validateStructure($nodes, $edges, $nodeTypes, $controlAdjacency, $controlLabels, $entryKeys, $terminalKeys);
        $graphPayload = [
            'candidate_id' => $candidate['candidate_id'],
            'parser_key' => $graph['parser_key'],
            'parser_version' => $graph['parser_version'],
            'nodes' => $nodes,
            'edges' => $edges,
            'variables' => $variables,
        ];
        $graphHash = hash('sha256', MemoryRepository::encodeCanonical($graphPayload));
        $now = gmdate('Y-m-d\TH:i:s\Z');

        $this->begin();
        try {
            // Recheck every source review inside the write transaction so a
            // stale acceptance cannot be persisted after a later rejection.
            $reviewedExtractionIds = [];
            foreach ([$nodes, $edges, $variables] as $records) {
                foreach ($records as $record) {
                    $reviewedExtractionIds[$record['source']['extraction_id']] = true;
                }
            }
            $latestReview = $this->pdo->prepare(
                'SELECT decision FROM memory_document_extraction_reviews
                 WHERE extraction_id=:id ORDER BY rowid DESC LIMIT 1'
            );
            foreach (array_keys($reviewedExtractionIds) as $extractionId) {
                $latestReview->execute([':id' => $extractionId]);
                if ($latestReview->fetchColumn() !== 'ACCEPTED_FOR_STRUCTURING') {
                    throw new InvalidArgumentException('A source extraction review changed before graph persistence');
                }
            }

            $existing = $this->pdo->prepare('SELECT graph_content_sha256,graph_revision FROM memory_operation_graphs WHERE graph_id=:id');
            $existing->execute([':id' => $graphId]);
            $stored = $existing->fetch();
            if ($stored) {
                if (!hash_equals((string) $stored['graph_content_sha256'], $graphHash)) {
                    throw new RuntimeException('Operation graph identity collision');
                }
                $this->pdo->commit();
                return [
                    'status' => 'UNCHANGED',
                    'graph_id' => $graphId,
                    'graph_revision' => (int) $stored['graph_revision'],
                    'structural_status' => $structuralReport['status'],
                    'execution_authorized' => false,
                ];
            }

            $revisionQuery = $this->pdo->prepare(
                'SELECT COALESCE(MAX(graph_revision),0)+1 FROM memory_operation_graphs
                 WHERE candidate_id=:candidate AND parser_key=:parser AND parser_version=:version'
            );
            $revisionQuery->execute([
                ':candidate' => $candidate['candidate_id'],
                ':parser' => $graph['parser_key'],
                ':version' => $graph['parser_version'],
            ]);
            $revision = (int) $revisionQuery->fetchColumn();

            $header = $this->pdo->prepare(
                'INSERT INTO memory_operation_graphs
                 (graph_id,candidate_id,graph_revision,parser_key,parser_version,source_content_sha256,graph_content_sha256,
                  graph_status,structural_status,completeness_json,structural_report_json,semantic_validation,
                  termination_analysis,evidence_validation,safety_review,execution_authorized,created_at)
                 VALUES (:id,:candidate,:revision,:parser,:version,:source_hash,:graph_hash,
                  \'CANDIDATE\',:structural,:completeness,:report,\'NOT_PERFORMED\',
                  \'NOT_PERFORMED\',\'NOT_PERFORMED\',\'NOT_PERFORMED\',0,:created)'
            );
            $header->execute([
                ':id' => $graphId,
                ':candidate' => $candidate['candidate_id'],
                ':revision' => $revision,
                ':parser' => $graph['parser_key'],
                ':version' => $graph['parser_version'],
                ':source_hash' => $candidate['source_content_sha256'],
                ':graph_hash' => $graphHash,
                ':structural' => $structuralReport['status'],
                ':completeness' => MemoryRepository::encodeCanonical([
                    'node_count' => count($nodes),
                    'edge_count' => count($edges),
                    'variable_count' => count($variables),
                    'entry_count' => count($entryKeys),
                    'terminal_count' => count($terminalKeys),
                    'structurally_complete' => $structuralReport['status'] === 'STRUCTURALLY_VALID',
                    'semantic_validation' => 'NOT_PERFORMED',
                    'execution_authorized' => false,
                ]),
                ':report' => MemoryRepository::encodeCanonical($structuralReport),
                ':created' => $now,
            ]);

            $nodeInsert = $this->pdo->prepare(
                'INSERT INTO memory_operation_graph_nodes
                 (node_id,graph_id,node_key,node_type_key,ordinal,label,description,payload_json,
                  source_extraction_id,source_start_byte,source_end_byte,source_excerpt,source_excerpt_sha256,created_at)
                 VALUES (:id,:graph,:key,:type,:ordinal,:label,:description,:payload,
                  :extraction,:start,:end,:excerpt,:excerpt_hash,:created)'
            );
            foreach ($nodes as $node) {
                $nodeInsert->execute([
                    ':id' => $node['node_id'], ':graph' => $graphId, ':key' => $node['node_key'],
                    ':type' => $node['node_type_key'], ':ordinal' => $node['ordinal'],
                    ':label' => $node['label'], ':description' => $node['description'],
                    ':payload' => MemoryRepository::encodeCanonical($node['payload']),
                    ':extraction' => $node['source']['extraction_id'],
                    ':start' => $node['source']['start_byte'], ':end' => $node['source']['end_byte'],
                    ':excerpt' => $node['source']['excerpt'], ':excerpt_hash' => $node['source']['excerpt_sha256'],
                    ':created' => $now,
                ]);
            }

            $edgeInsert = $this->pdo->prepare(
                'INSERT INTO memory_operation_graph_edges
                 (edge_id,graph_id,edge_key,from_node_id,to_node_id,edge_type_key,condition_json,payload_json,
                  source_extraction_id,source_start_byte,source_end_byte,source_excerpt,source_excerpt_sha256,created_at)
                 VALUES (:id,:graph,:key,:from_node,:to_node,:type,:condition,:payload,
                  :extraction,:start,:end,:excerpt,:excerpt_hash,:created)'
            );
            foreach ($edges as $edge) {
                $edgeInsert->execute([
                    ':id' => $edge['edge_id'], ':graph' => $graphId, ':key' => $edge['edge_key'],
                    ':from_node' => $edge['from_node_id'], ':to_node' => $edge['to_node_id'],
                    ':type' => $edge['edge_type_key'],
                    ':condition' => MemoryRepository::encodeCanonical($edge['condition']),
                    ':payload' => MemoryRepository::encodeCanonical($edge['payload']),
                    ':extraction' => $edge['source']['extraction_id'],
                    ':start' => $edge['source']['start_byte'], ':end' => $edge['source']['end_byte'],
                    ':excerpt' => $edge['source']['excerpt'], ':excerpt_hash' => $edge['source']['excerpt_sha256'],
                    ':created' => $now,
                ]);
            }

            $variableInsert = $this->pdo->prepare(
                'INSERT INTO memory_operation_graph_variables
                 (variable_id,graph_id,variable_key,variable_type_key,scope_key,mutability,initial_value_json,description,
                  source_extraction_id,source_start_byte,source_end_byte,source_excerpt,source_excerpt_sha256,created_at)
                 VALUES (:id,:graph,:key,:type,:scope,:mutability,:initial,:description,
                  :extraction,:start,:end,:excerpt,:excerpt_hash,:created)'
            );
            foreach ($variables as $variable) {
                $variableInsert->execute([
                    ':id' => $variable['variable_id'], ':graph' => $graphId,
                    ':key' => $variable['variable_key'], ':type' => $variable['variable_type_key'],
                    ':scope' => $variable['scope_key'], ':mutability' => $variable['mutability'],
                    ':initial' => MemoryRepository::encodeCanonical(['value' => $variable['initial_value']]),
                    ':description' => $variable['description'],
                    ':extraction' => $variable['source']['extraction_id'],
                    ':start' => $variable['source']['start_byte'], ':end' => $variable['source']['end_byte'],
                    ':excerpt' => $variable['source']['excerpt'], ':excerpt_hash' => $variable['source']['excerpt_sha256'],
                    ':created' => $now,
                ]);
            }

            $eventPayload = MemoryRepository::encodeCanonical([
                'candidate_id' => $candidate['candidate_id'],
                'graph_revision' => $revision,
                'graph_content_sha256' => $graphHash,
                'node_count' => count($nodes),
                'edge_count' => count($edges),
                'variable_count' => count($variables),
                'structural_status' => $structuralReport['status'],
                'execution_authorized' => false,
            ]);
            $eventInsert = $this->pdo->prepare(
                'INSERT INTO memory_events
                 (event_id,event_type,entity_type,entity_id,occurred_at,actor_id,reason,payload_json,payload_hash)
                 VALUES (:id,:type,:entity_type,:entity_id,:at,:actor,:reason,:payload,:hash)'
            );
            $eventInsert->execute([
                ':id' => bin2hex(random_bytes(16)),
                ':type' => 'MEMORY_OPERATION_GRAPH_CREATED',
                ':entity_type' => 'memory_operation_graph',
                ':entity_id' => $graphId,
                ':at' => $now,
                ':actor' => 'algorithm-operation-graph-repository',
                ':reason' => 'source_grounded_operation_graph_persisted',
                ':payload' => $eventPayload,
                ':hash' => hash('sha256', $eventPayload),
            ]);

            $this->pdo->commit();
            return [
                'status' => 'OPERATION_GRAPH_CREATED',
                'graph_id' => $graphId,
                'graph_revision' => $revision,
                'structural_status' => $structuralReport['status'],
                'structural_report' => $structuralReport,
                'graph_status' => 'CANDIDATE',
                'semantic_validation' => 'NOT_PERFORMED',
                'termination_analysis' => 'NOT_PERFORMED',
                'evidence_validation' => 'NOT_PERFORMED',
                'safety_review' => 'NOT_PERFORMED',
                'execution_authorized' => false,
            ];
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }

    /** Read a graph snapshot and all of its ordered records. */
    public function getGraph(string $graphId): ?array
    {
        $query = $this->pdo->prepare('SELECT * FROM memory_operation_graphs WHERE graph_id=:id');
        $query->execute([':id' => $graphId]);
        $graph = $query->fetch();
        if (!$graph) {
            return null;
        }
        $graph['completeness'] = json_decode($graph['completeness_json'], true, 512, JSON_THROW_ON_ERROR);
        $graph['structural_report'] = json_decode($graph['structural_report_json'], true, 512, JSON_THROW_ON_ERROR);
        unset($graph['completeness_json'], $graph['structural_report_json']);
        $nodeQuery = $this->pdo->prepare('SELECT * FROM memory_operation_graph_nodes WHERE graph_id=:id ORDER BY ordinal,node_key');
        $nodeQuery->execute([':id' => $graphId]);
        $graph['nodes'] = $nodeQuery->fetchAll();
        foreach ($graph['nodes'] as &$node) {
            $node['payload'] = json_decode($node['payload_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($node['payload_json']);
        }
        unset($node);

        $edgeQuery = $this->pdo->prepare('SELECT * FROM memory_operation_graph_edges WHERE graph_id=:id ORDER BY edge_key');
        $edgeQuery->execute([':id' => $graphId]);
        $graph['edges'] = $edgeQuery->fetchAll();
        foreach ($graph['edges'] as &$edge) {
            $edge['condition'] = json_decode($edge['condition_json'], true, 512, JSON_THROW_ON_ERROR);
            $edge['payload'] = json_decode($edge['payload_json'], true, 512, JSON_THROW_ON_ERROR);
            unset($edge['condition_json'], $edge['payload_json']);
        }
        unset($edge);

        $variableQuery = $this->pdo->prepare('SELECT * FROM memory_operation_graph_variables WHERE graph_id=:id ORDER BY scope_key,variable_key');
        $variableQuery->execute([':id' => $graphId]);
        $graph['variables'] = $variableQuery->fetchAll();
        foreach ($graph['variables'] as &$variable) {
            $initialEnvelope = json_decode($variable['initial_value_json'], true, 512, JSON_THROW_ON_ERROR);
            $variable['initial_value'] = $initialEnvelope['value'] ?? null;
            unset($variable['initial_value_json']);
        }
        unset($variable);
        return $graph;
    }

    /** @return array<string,array<string,mixed>> */
    private function registry(string $table, string $key): array
    {
        if (!in_array($table, [
            'memory_operation_node_types',
            'memory_operation_edge_types',
            'memory_operation_variable_types',
        ], true)) {
            throw new InvalidArgumentException('Unsupported operation registry');
        }
        $rows = $this->pdo->query('SELECT * FROM ' . $table)->fetchAll();
        $result = [];
        foreach ($rows as $row) {
            $result[(string) $row[$key]] = $row;
        }
        return $result;
    }

    /** Verify that a source span is exact, reviewed, and inside the candidate document. */
    private function validateSourceSpan(
        string $extractionId,
        int $startByte,
        int $endByte,
        string $excerpt,
        array $candidate,
        array $document
    ): array {
        if ($startByte < 0 || $endByte <= $startByte || $excerpt === '') {
            throw new InvalidArgumentException('Operation graph source span must be non-empty and have valid byte offsets');
        }
        $query = $this->pdo->prepare(
            'SELECT * FROM memory_document_extractions
             WHERE extraction_id=:id AND document_id=:document AND document_version=:version'
        );
        $query->execute([
            ':id' => $extractionId,
            ':document' => $candidate['document_id'],
            ':version' => (int) $candidate['document_version'],
        ]);
        $extraction = $query->fetch();
        if (!$extraction || !hash_equals((string) $candidate['source_content_sha256'], (string) $extraction['source_content_sha256'])) {
            throw new InvalidArgumentException('Operation graph source extraction does not belong to candidate source version');
        }
        if ($extraction['extraction_kind'] !== 'algorithm_section_candidate') {
            throw new InvalidArgumentException('Operation graph provenance requires an algorithm section extraction');
        }
        $reviews = $this->memory->listDocumentExtractionReviews($extractionId);
        if ($reviews === [] || $reviews[count($reviews) - 1]['decision'] !== 'ACCEPTED_FOR_STRUCTURING') {
            throw new InvalidArgumentException('Operation graph provenance requires latest review acceptance');
        }
        if ($startByte < (int) $extraction['start_byte'] || $endByte > (int) $extraction['end_byte']) {
            throw new InvalidArgumentException('Operation graph source span is outside its reviewed extraction');
        }
        $actual = substr((string) $document['content_text'], $startByte, $endByte - $startByte);
        if ($actual !== $excerpt) {
            throw new InvalidArgumentException('Operation graph source excerpt differs from immutable document bytes');
        }
        return [
            'extraction_id' => $extractionId,
            'start_byte' => $startByte,
            'end_byte' => $endByte,
            'excerpt' => $excerpt,
            'excerpt_sha256' => hash('sha256', $excerpt),
        ];
    }

    private function validateStructure(
        array $nodes,
        array $edges,
        array $nodeTypes,
        array $adjacency,
        array $labels,
        array $entryKeys,
        array $terminalKeys
    ): array {
        $issues = [];
        if (count($entryKeys) !== 1) {
            $issues[] = ['code' => 'ENTRY_COUNT', 'expected' => 1, 'actual' => count($entryKeys)];
        }
        if ($terminalKeys === []) {
            $issues[] = ['code' => 'NO_TERMINAL_NODE'];
        }
        foreach ($nodes as $node) {
            $required = json_decode((string) $nodeTypes[$node['node_type_key']]['required_control_outputs_json'], true, 512, JSON_THROW_ON_ERROR);
            $actual = array_values(array_unique($labels[$node['node_key']] ?? []));
            foreach ($required as $requiredLabel) {
                if (!in_array($requiredLabel, $actual, true)) {
                    $issues[] = [
                        'code' => 'MISSING_CONTROL_ALTERNATIVE',
                        'node_key' => $node['node_key'],
                        'required_output' => $requiredLabel,
                    ];
                }
            }
        }

        $reachable = [];
        if (count($entryKeys) === 1) {
            $queue = [$entryKeys[0]];
            $queueIndex = 0;
            while ($queueIndex < count($queue)) {
                $current = $queue[$queueIndex++];
                if (isset($reachable[$current])) {
                    continue;
                }
                $reachable[$current] = true;
                foreach ($adjacency[$current] ?? [] as $next) {
                    if (!isset($reachable[$next])) {
                        $queue[] = $next;
                    }
                }
            }
        }
        foreach ($nodes as $node) {
            if (!isset($reachable[$node['node_key']])) {
                $issues[] = ['code' => 'UNREACHABLE_NODE', 'node_key' => $node['node_key']];
            }
        }
        return [
            'status' => $issues === [] ? 'STRUCTURALLY_VALID' : 'INCOMPLETE',
            'issues' => $issues,
            'reachable_node_keys' => array_keys($reachable),
            'entry_node_keys' => $entryKeys,
            'terminal_node_keys' => $terminalKeys,
            'control_edge_count' => count($adjacency) === 0 ? 0 : array_sum(array_map('count', $adjacency)),
            'note' => 'Structural validity does not prove semantic correctness, termination, safety, evidence quality, or executability.',
        ];
    }

    private function requiredString(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException('Operation graph field must be a non-empty string: ' . $field);
        }
        return $value;
    }

    private function requiredInteger(mixed $value, string $field): int
    {
        if (!is_int($value) || $value < 0) {
            throw new InvalidArgumentException('Operation graph field must be a non-negative integer: ' . $field);
        }
        return $value;
    }

    private function optionalString(mixed $value, string $field): string
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException('Operation graph field must be a string: ' . $field);
        }
        return $value;
    }

    private function optionalArray(mixed $value, string $field): array
    {
        if (!is_array($value)) {
            throw new InvalidArgumentException('Operation graph field must be an array: ' . $field);
        }
        return $value;
    }

    private function begin(): void
    {
        if ($this->pdo->inTransaction()) {
            throw new RuntimeException('AlgorithmOperationGraphRepository does not accept nested transactions');
        }
        $this->pdo->beginTransaction();
    }
}
