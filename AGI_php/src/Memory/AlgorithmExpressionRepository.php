<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Memory;

use InvalidArgumentException;
use PDO;
use RuntimeException;
use Throwable;

/**
 * Persists source-grounded expression AST snapshots for non-executable graphs.
 * Operator semantics and value vocabularies are read from SQL registries.
 */
final class AlgorithmExpressionRepository
{
    private PDO $pdo;
    private MemoryRepository $memory;

    public function __construct(PDO $pdo, MemoryRepository $memory)
    {
        if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) !== 'sqlite') {
            throw new InvalidArgumentException('AlgorithmExpressionRepository requires SQLite PDO');
        }
        $this->pdo = $pdo;
        $this->memory = $memory;
    }

    /** @param array<string,mixed> $input */
    public function storeExpressionSet(array $input): array
    {
        foreach (['graph_id', 'parser_key', 'parser_version', 'expressions'] as $field) {
            if (!array_key_exists($field, $input)) {
                throw new InvalidArgumentException('Missing expression-set field: ' . $field);
            }
        }
        foreach (['graph_id', 'parser_key', 'parser_version'] as $field) {
            $this->requiredString($input[$field], $field);
        }
        if (!is_array($input['expressions']) || $input['expressions'] === []) {
            throw new InvalidArgumentException('Expression set must contain a non-empty expressions array');
        }

        $snapshotSeed = hash('sha256', MemoryRepository::encodeCanonical($input));
        $setId = 'exs-' . substr(hash('sha256', $input['graph_id'] . "\0" . $input['parser_key'] . "\0" . $input['parser_version'] . "\0" . $snapshotSeed), 0, 40);

        $graphQuery = $this->pdo->prepare(
            'SELECT g.*, c.document_id, c.document_version, c.source_content_sha256
             FROM memory_operation_graphs g
             JOIN memory_structured_candidates c ON c.candidate_id=g.candidate_id
             WHERE g.graph_id=:id'
        );
        $graphQuery->execute([':id' => $input['graph_id']]);
        $graphHeader = $graphQuery->fetch();
        if (!$graphHeader) {
            throw new InvalidArgumentException('Operation graph not found');
        }
        $graphRepository = new AlgorithmOperationGraphRepository($this->pdo, $this->memory);
        $graph = $graphRepository->getGraph((string) $input['graph_id']);
        if ($graph === null) {
            throw new RuntimeException('Operation graph disappeared during expression preparation');
        }
        $document = $this->memory->getDocument((string) $graphHeader['document_id'], (int) $graphHeader['document_version']);
        if ($document === null || !hash_equals((string) $graphHeader['source_content_sha256'], (string) $document['content_sha256'])) {
            throw new InvalidArgumentException('Expression source document version/hash mismatch');
        }

        $nodeTypes = $this->registry('memory_expression_node_types', 'node_type_key');
        $valueTypes = $this->registry('memory_expression_value_types', 'value_type_key');
        $operators = $this->registry('memory_expression_operator_types', 'operator_key');
        $graphVariables = [];
        foreach ($graph['variables'] as $variable) {
            $graphVariables[(string) $variable['scope_key'] . "\0" . (string) $variable['variable_key']] = $variable;
        }
        $graphTargets = [
            'node' => array_fill_keys(array_column($graph['nodes'], 'node_key'), true),
            'edge' => array_fill_keys(array_column($graph['edges'], 'edge_key'), true),
            'variable' => [],
            'unbound' => [],
        ];
        foreach ($graph['variables'] as $variable) {
            $graphTargets['variable'][$variable['scope_key'] . '/' . $variable['variable_key']] = true;
        }

        $expressions = [];
        $allSourceExtractions = [];
        $allTypeIssues = [];
        $allStructuralIssues = [];
        $setPayload = [];
        foreach ($input['expressions'] as $expression) {
            if (!is_array($expression)) {
                throw new InvalidArgumentException('Every expression must be an object-like array');
            }
            foreach (['expression_key', 'purpose', 'target_kind', 'target_key', 'slot_key', 'root_node_key', 'nodes', 'edges'] as $field) {
                if (!array_key_exists($field, $expression)) {
                    throw new InvalidArgumentException('Missing expression field: ' . $field);
                }
            }
            $expressionKey = $this->requiredString($expression['expression_key'], 'expression_key');
            if (isset($expressions[$expressionKey])) {
                throw new InvalidArgumentException('Duplicate expression key: ' . $expressionKey);
            }
            $purpose = $this->requiredString($expression['purpose'], 'purpose');
            $targetKind = $this->requiredString($expression['target_kind'], 'target_kind');
            $targetKey = $this->optionalString($expression['target_key'], 'target_key');
            $targetScopeKey = $this->requiredString($expression['target_scope_key'] ?? 'graph', 'target_scope_key');
            $slotKey = $this->requiredString($expression['slot_key'], 'slot_key');
            if (!isset($graphTargets[$targetKind])) {
                throw new InvalidArgumentException('Unsupported expression target kind: ' . $targetKind);
            }
            if ($targetKind !== 'unbound') {
                $targetIdentity = $targetKind === 'variable' ? $targetScopeKey . '/' . $targetKey : $targetKey;
                if (!isset($graphTargets[$targetKind][$targetIdentity])) {
                    throw new InvalidArgumentException('Expression target does not exist in graph: ' . $targetKind . '/' . $targetIdentity);
                }
            } elseif ($targetKey !== '') {
                throw new InvalidArgumentException('Unbound expression target_key must be empty');
            }
            if (!is_array($expression['nodes']) || $expression['nodes'] === [] || !is_array($expression['edges'])) {
                throw new InvalidArgumentException('Expression nodes must be non-empty and edges must be an array');
            }

            $nodes = [];
            $nodeIds = [];
            $parents = [];
            $children = [];
            foreach (array_values($expression['nodes']) as $ordinal => $node) {
                if (!is_array($node)) {
                    throw new InvalidArgumentException('Every expression node must be an object-like array');
                }
                foreach (['node_key', 'node_type_key', 'source_extraction_id', 'source_start_byte', 'source_end_byte', 'source_excerpt'] as $field) {
                    if (!array_key_exists($field, $node)) {
                        throw new InvalidArgumentException('Missing expression node field: ' . $field);
                    }
                }
                $nodeKey = $this->requiredString($node['node_key'], 'node_key');
                $nodeType = $this->requiredString($node['node_type_key'], 'node_type_key');
                if (isset($nodeIds[$nodeKey])) {
                    throw new InvalidArgumentException('Duplicate expression node key: ' . $nodeKey);
                }
                if (!isset($nodeTypes[$nodeType])) {
                    throw new InvalidArgumentException('Unknown SQL expression node type: ' . $nodeType);
                }
                $operatorKey = $node['operator_key'] ?? null;
                $literalType = $node['literal_type_key'] ?? null;
                $variableKey = $node['variable_key'] ?? null;
                $variableScope = $node['variable_scope_key'] ?? 'graph';
                if ($nodeType === 'operator') {
                    $operatorKey = $this->requiredString($operatorKey, 'operator_key');
                    if (!isset($operators[$operatorKey])) {
                        throw new InvalidArgumentException('Unknown SQL expression operator: ' . $operatorKey);
                    }
                } elseif ($operatorKey !== null) {
                    throw new InvalidArgumentException('Only operator AST nodes may declare operator_key');
                }
                if ($nodeType === 'literal') {
                    $literalType = $this->requiredString($literalType, 'literal_type_key');
                    if (!isset($valueTypes[$literalType])) {
                        throw new InvalidArgumentException('Unknown SQL expression literal type: ' . $literalType);
                    }
                    if (!array_key_exists('literal_value', $node)) {
                        throw new InvalidArgumentException('Literal AST node requires literal_value');
                    }
                    $literalValue = $node['literal_value'];
                    $allowedKinds = json_decode((string) $valueTypes[$literalType]['json_value_kinds_json'], true, 512, JSON_THROW_ON_ERROR);
                    $actualKind = $this->jsonValueKind($literalValue);
                    if (!in_array($actualKind, $allowedKinds, true)) {
                        throw new InvalidArgumentException('Literal JSON value kind does not match declared type: ' . $literalType);
                    }
                } else {
                    $literalValue = null;
                    if ($literalType !== null || array_key_exists('literal_value', $node)) {
                        throw new InvalidArgumentException('Only literal AST nodes may declare literal values');
                    }
                }
                if ($nodeType === 'variable_reference') {
                    $variableKey = $this->requiredString($variableKey, 'variable_key');
                    $variableScope = $this->requiredString($variableScope, 'variable_scope_key');
                    if (!isset($graphVariables[$variableScope . "\0" . $variableKey])) {
                        throw new InvalidArgumentException('Expression variable reference is unresolved: ' . $variableScope . '/' . $variableKey);
                    }
                } elseif ($variableKey !== null || array_key_exists('variable_scope_key', $node)) {
                    throw new InvalidArgumentException('Only variable_reference AST nodes may declare variable_key or variable_scope_key');
                }
                $source = $this->validateSourceSpan(
                    $this->requiredString($node['source_extraction_id'], 'source_extraction_id'),
                    $this->requiredInteger($node['source_start_byte'], 'source_start_byte'),
                    $this->requiredInteger($node['source_end_byte'], 'source_end_byte'),
                    $this->requiredString($node['source_excerpt'], 'source_excerpt'),
                    $graphHeader,
                    $document
                );
                $allSourceExtractions[$source['extraction_id']] = true;
                $nodeId = 'exn-' . substr(hash('sha256', $setId . "\0" . $expressionKey . "\0" . $nodeKey), 0, 40);
                $nodeIds[$nodeKey] = $nodeId;
                $nodes[$nodeKey] = [
                    'expression_node_id' => $nodeId,
                    'node_key' => $nodeKey,
                    'node_type_key' => $nodeType,
                    'operator_key' => $operatorKey,
                    'literal_type_key' => $literalType,
                    'literal_value' => $literalValue,
                    'variable_key' => $variableKey,
                    'variable_scope_key' => $variableScope,
                    'ordinal' => array_key_exists('ordinal', $node) ? $this->requiredInteger($node['ordinal'], 'ordinal') : $ordinal,
                    'source' => $source,
                ];
            }

            $edges = [];
            $childCounts = [];
            foreach ($expression['edges'] as $edgeOrdinal => $edge) {
                if (!is_array($edge)) {
                    throw new InvalidArgumentException('Every expression edge must be an object-like array');
                }
                foreach (['parent_node_key', 'child_node_key'] as $field) {
                    if (!array_key_exists($field, $edge)) {
                        throw new InvalidArgumentException('Missing expression edge field: ' . $field);
                    }
                }
                $parent = $this->requiredString($edge['parent_node_key'], 'parent_node_key');
                $child = $this->requiredString($edge['child_node_key'], 'child_node_key');
                if (!isset($nodes[$parent], $nodes[$child]) || $parent === $child) {
                    throw new InvalidArgumentException('Expression edge references missing or identical nodes');
                }
                if (isset($parents[$child])) {
                    throw new InvalidArgumentException('Expression AST node has more than one parent: ' . $child);
                }
                $parents[$child] = $parent;
                $ordinal = array_key_exists('child_ordinal', $edge) ? $this->requiredInteger($edge['child_ordinal'], 'child_ordinal') : $edgeOrdinal;
                if (isset($childCounts[$parent][$ordinal])) {
                    throw new InvalidArgumentException('Duplicate child ordinal under expression parent: ' . $parent);
                }
                $childCounts[$parent][$ordinal] = true;
                $children[$parent][] = ['key' => $child, 'ordinal' => $ordinal, 'role' => $this->optionalString($edge['argument_role'] ?? '', 'argument_role')];
                $edges[] = [
                    'parent_node_key' => $parent,
                    'child_node_key' => $child,
                    'child_ordinal' => $ordinal,
                    'argument_role' => $this->optionalString($edge['argument_role'] ?? '', 'argument_role'),
                ];
            }

            $rootKey = $this->requiredString($expression['root_node_key'], 'root_node_key');
            if (!isset($nodes[$rootKey])) {
                throw new InvalidArgumentException('Expression root node does not exist');
            }
            $roots = [];
            foreach (array_keys($nodes) as $nodeKey) {
                if (!isset($parents[$nodeKey])) {
                    $roots[] = $nodeKey;
                }
            }
            $structuralIssues = [];
            if (count($roots) !== 1 || $roots[0] !== $rootKey) {
                $structuralIssues[] = ['code' => 'EXPRESSION_ROOT_COUNT', 'roots' => $roots, 'declared_root' => $rootKey];
            }
            if (isset($parents[$rootKey])) {
                $structuralIssues[] = ['code' => 'DECLARED_ROOT_HAS_PARENT', 'root_node_key' => $rootKey];
            }
            $visited = [];
            $active = [];
            $inferred = [];
            $typeIssues = [];
            $this->inferNodeType($rootKey, $nodes, $children, $operators, $valueTypes, $graphVariables, $visited, $active, $inferred, $typeIssues);
            if (count($visited) !== count($nodes)) {
                $structuralIssues[] = ['code' => 'DISCONNECTED_OR_CYCLIC_NODES', 'visited_count' => count($visited), 'node_count' => count($nodes)];
            }
            foreach ($nodes as $nodeKey => $node) {
                if (!isset($visited[$nodeKey])) {
                    $typeIssues[] = ['code' => 'UNRESOLVED_NODE_TYPE', 'node_key' => $nodeKey];
                }
            }
            $expressionType = $inferred[$rootKey] ?? 'unknown';
            foreach ($typeIssues as $typeIssue) {
                if (in_array($typeIssue['code'] ?? '', ['AST_CYCLE', 'LEAF_NODE_HAS_CHILDREN'], true)) {
                    $structuralIssues[] = $typeIssue;
                }
            }
            $allStructuralIssues = array_merge($allStructuralIssues, array_map(
                static fn(array $issue): array => ['expression_key' => $expressionKey] + $issue,
                $structuralIssues
            ));
            $allTypeIssues = array_merge($allTypeIssues, array_map(
                static fn(array $issue): array => ['expression_key' => $expressionKey] + $issue,
                $typeIssues
            ));
            $expressions[$expressionKey] = [
                'expression_key' => $expressionKey,
                'purpose' => $purpose,
                'target_kind' => $targetKind,
                'target_key' => $targetKey,
                'slot_key' => $slotKey,
                'target_scope_key' => $targetScopeKey,
                'root_node_key' => $rootKey,
                'root_type_key' => $expressionType,
                'nodes' => array_values($nodes),
                'edges' => $edges,
            ];
            $setPayload[$expressionKey] = $expressions[$expressionKey];
        }

        $structuralStatus = $allStructuralIssues === [] ? 'STRUCTURALLY_VALID' : 'INCOMPLETE';
        $hasTypeMismatch = false;
        $hasUnknownType = false;
        foreach ($allTypeIssues as $issue) {
            if (($issue['code'] ?? '') === 'TYPE_MISMATCH' || ($issue['code'] ?? '') === 'OPERATOR_ARITY_MISMATCH') {
                $hasTypeMismatch = true;
            } else {
                $hasUnknownType = true;
            }
        }
        $typeStatus = $hasTypeMismatch ? 'TYPE_INVALID' : ($hasUnknownType ? 'TYPE_UNRESOLVED' : 'TYPE_CHECKED');
        $canonical = [
            'graph_id' => $input['graph_id'],
            'parser_key' => $input['parser_key'],
            'parser_version' => $input['parser_version'],
            'expressions' => $setPayload,
        ];
        $contentHash = hash('sha256', MemoryRepository::encodeCanonical($canonical));
        $now = gmdate('Y-m-d\TH:i:s\Z');

        $this->begin();
        try {
            $latestReview = $this->pdo->prepare(
                'SELECT decision FROM memory_document_extraction_reviews
                 WHERE extraction_id=:id ORDER BY rowid DESC LIMIT 1'
            );
            foreach (array_keys($allSourceExtractions) as $extractionId) {
                $latestReview->execute([':id' => $extractionId]);
                if ($latestReview->fetchColumn() !== 'ACCEPTED_FOR_STRUCTURING') {
                    throw new InvalidArgumentException('Expression source review changed before persistence');
                }
            }
            $existing = $this->pdo->prepare('SELECT content_sha256,expression_revision FROM memory_operation_expression_sets WHERE expression_set_id=:id');
            $existing->execute([':id' => $setId]);
            $stored = $existing->fetch();
            if ($stored) {
                if (!hash_equals((string) $stored['content_sha256'], $contentHash)) {
                    throw new RuntimeException('Expression-set identity collision');
                }
                $this->pdo->commit();
                return [
                    'status' => 'UNCHANGED',
                    'expression_set_id' => $setId,
                    'expression_revision' => (int) $stored['expression_revision'],
                    'structural_status' => $structuralStatus,
                    'type_status' => $typeStatus,
                    'execution_authorized' => false,
                ];
            }
            $revisionQuery = $this->pdo->prepare(
                'SELECT COALESCE(MAX(expression_revision),0)+1 FROM memory_operation_expression_sets
                 WHERE graph_id=:graph AND parser_key=:parser AND parser_version=:version'
            );
            $revisionQuery->execute([':graph' => $input['graph_id'], ':parser' => $input['parser_key'], ':version' => $input['parser_version']]);
            $revision = (int) $revisionQuery->fetchColumn();
            $setInsert = $this->pdo->prepare(
                'INSERT INTO memory_operation_expression_sets
                 (expression_set_id,graph_id,expression_revision,parser_key,parser_version,content_sha256,
                  structural_status,type_status,validation_report_json,execution_authorized,created_at)
                 VALUES (:id,:graph,:revision,:parser,:version,:hash,:structural,:type,:report,0,:created)'
            );
            $report = ['structural_issues' => $allStructuralIssues, 'type_issues' => $allTypeIssues, 'note' => 'Static AST checks do not evaluate expressions, prove algorithm correctness, or authorize execution.'];
            $setInsert->execute([
                ':id' => $setId, ':graph' => $input['graph_id'], ':revision' => $revision,
                ':parser' => $input['parser_key'], ':version' => $input['parser_version'],
                ':hash' => $contentHash, ':structural' => $structuralStatus, ':type' => $typeStatus,
                ':report' => MemoryRepository::encodeCanonical($report), ':created' => $now,
            ]);

            foreach ($expressions as $expression) {
                $nodeIdByKey = [];
                foreach ($expression['nodes'] as $node) {
                    $nodeIdByKey[$node['node_key']] = $node['expression_node_id'];
                }
                $rootId = $nodeIdByKey[$expression['root_node_key']];
                $expressionId = 'ex-' . substr(hash('sha256', $setId . "\0" . $expression['expression_key']), 0, 40);
                $expressionInsert = $this->pdo->prepare(
                    'INSERT INTO memory_operation_expressions
                     (expression_id,expression_set_id,expression_key,purpose,target_kind,target_key,target_scope_key,slot_key,root_node_id,created_at)
                     VALUES (:id,:set,:key,:purpose,:kind,:target,:target_scope,:slot,:root,:created)'
                );
                $nodeInsert = $this->pdo->prepare(
                    'INSERT INTO memory_operation_expression_nodes
                     (expression_node_id,expression_set_id,expression_key,node_key,node_type_key,operator_key,literal_type_key,
                      literal_value_json,variable_key,variable_scope_key,ordinal,source_extraction_id,source_start_byte,
                      source_end_byte,source_excerpt,source_excerpt_sha256,created_at)
                     VALUES (:id,:set,:expression,:key,:type,:operator,:literal_type,:literal,:variable,:scope,:ordinal,
                      :extraction,:start,:end,:excerpt,:excerpt_hash,:created)'
                );
                foreach ($expression['nodes'] as $node) {
                    $nodeInsert->execute([
                        ':id' => $node['expression_node_id'], ':set' => $setId, ':expression' => $expression['expression_key'],
                        ':key' => $node['node_key'], ':type' => $node['node_type_key'], ':operator' => $node['operator_key'],
                        ':literal_type' => $node['literal_type_key'], ':literal' => MemoryRepository::encodeCanonical($node['literal_value']),
                        ':variable' => $node['variable_key'], ':scope' => $node['variable_scope_key'], ':ordinal' => $node['ordinal'],
                        ':extraction' => $node['source']['extraction_id'], ':start' => $node['source']['start_byte'],
                        ':end' => $node['source']['end_byte'], ':excerpt' => $node['source']['excerpt'],
                        ':excerpt_hash' => $node['source']['excerpt_sha256'], ':created' => $now,
                    ]);
                }
                $expressionInsert->execute([
                    ':id' => $expressionId, ':set' => $setId, ':key' => $expression['expression_key'],
                    ':purpose' => $expression['purpose'], ':kind' => $expression['target_kind'],
                    ':target' => $expression['target_key'], ':target_scope' => $expression['target_scope_key'], ':slot' => $expression['slot_key'],
                    ':root' => $rootId, ':created' => $now,
                ]);
                $edgeInsert = $this->pdo->prepare(
                    'INSERT INTO memory_operation_expression_edges
                     (expression_edge_id,expression_set_id,expression_key,parent_node_id,child_node_id,child_ordinal,argument_role,created_at)
                     VALUES (:id,:set,:expression,:parent,:child,:ordinal,:role,:created)'
                );
                foreach ($expression['edges'] as $edge) {
                    $edgeInsert->execute([
                        ':id' => 'exe-' . substr(hash('sha256', $setId . "\0" . $expression['expression_key'] . "\0" . $edge['parent_node_key'] . "\0" . $edge['child_node_key']), 0, 40),
                        ':set' => $setId, ':expression' => $expression['expression_key'],
                        ':parent' => $nodeIdByKey[$edge['parent_node_key']], ':child' => $nodeIdByKey[$edge['child_node_key']],
                        ':ordinal' => $edge['child_ordinal'], ':role' => $edge['argument_role'], ':created' => $now,
                    ]);
                }
            }

            $eventPayload = MemoryRepository::encodeCanonical([
                'graph_id' => $input['graph_id'], 'expression_set_id' => $setId,
                'expression_revision' => $revision, 'content_sha256' => $contentHash,
                'expression_count' => count($expressions), 'structural_status' => $structuralStatus,
                'type_status' => $typeStatus, 'execution_authorized' => false,
            ]);
            $eventInsert = $this->pdo->prepare(
                'INSERT INTO memory_events
                 (event_id,event_type,entity_type,entity_id,occurred_at,actor_id,reason,payload_json,payload_hash)
                 VALUES (:id,:type,:entity_type,:entity_id,:at,:actor,:reason,:payload,:hash)'
            );
            $eventInsert->execute([
                ':id' => bin2hex(random_bytes(16)), ':type' => 'MEMORY_OPERATION_EXPRESSION_SET_CREATED',
                ':entity_type' => 'memory_operation_expression_set', ':entity_id' => $setId,
                ':at' => $now, ':actor' => 'algorithm-expression-repository',
                ':reason' => 'source_grounded_expression_ast_persisted', ':payload' => $eventPayload,
                ':hash' => hash('sha256', $eventPayload),
            ]);
            $this->pdo->commit();
            return [
                'status' => 'EXPRESSION_SET_CREATED', 'expression_set_id' => $setId,
                'expression_revision' => $revision, 'structural_status' => $structuralStatus,
                'type_status' => $typeStatus, 'execution_authorized' => false,
                'validation_report' => $report,
            ];
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }

    public function getExpressionSet(string $expressionSetId): ?array
    {
        $query = $this->pdo->prepare('SELECT * FROM memory_operation_expression_sets WHERE expression_set_id=:id');
        $query->execute([':id' => $expressionSetId]);
        $set = $query->fetch();
        if (!$set) {
            return null;
        }
        $set['validation_report'] = json_decode($set['validation_report_json'], true, 512, JSON_THROW_ON_ERROR);
        unset($set['validation_report_json']);
        $expressionQuery = $this->pdo->prepare('SELECT * FROM memory_operation_expressions WHERE expression_set_id=:id ORDER BY expression_key');
        $expressionQuery->execute([':id' => $expressionSetId]);
        $set['expressions'] = $expressionQuery->fetchAll();
        foreach ($set['expressions'] as &$expression) {
            $nodeQuery = $this->pdo->prepare('SELECT * FROM memory_operation_expression_nodes WHERE expression_set_id=:set AND expression_key=:key ORDER BY ordinal,node_key');
            $nodeQuery->execute([':set' => $expressionSetId, ':key' => $expression['expression_key']]);
            $expression['nodes'] = $nodeQuery->fetchAll();
            foreach ($expression['nodes'] as &$node) {
                $node['literal_value'] = json_decode($node['literal_value_json'], true, 512, JSON_THROW_ON_ERROR);
                unset($node['literal_value_json']);
            }
            unset($node);
            $edgeQuery = $this->pdo->prepare('SELECT * FROM memory_operation_expression_edges WHERE expression_set_id=:set AND expression_key=:key ORDER BY child_ordinal');
            $edgeQuery->execute([':set' => $expressionSetId, ':key' => $expression['expression_key']]);
            $expression['edges'] = $edgeQuery->fetchAll();
        }
        unset($expression);
        return $set;
    }

    private function inferNodeType(
        string $nodeKey,
        array $nodes,
        array $children,
        array $operators,
        array $valueTypes,
        array $graphVariables,
        array &$visited,
        array &$active,
        array &$inferred,
        array &$issues
    ): string {
        if (isset($active[$nodeKey])) {
            $issues[] = ['code' => 'AST_CYCLE', 'node_key' => $nodeKey];
            return 'unknown';
        }
        if (isset($visited[$nodeKey])) {
            return $inferred[$nodeKey] ?? 'unknown';
        }
        $active[$nodeKey] = true;
        $node = $nodes[$nodeKey];
        $childRows = $children[$nodeKey] ?? [];
        usort($childRows, static fn(array $a, array $b): int => $a['ordinal'] <=> $b['ordinal']);
        $type = 'unknown';
        if ($node['node_type_key'] === 'literal') {
            if ($childRows !== []) {
                $issues[] = ['code' => 'LEAF_NODE_HAS_CHILDREN', 'node_key' => $nodeKey];
            }
            $type = (string) $node['literal_type_key'];
        } elseif ($node['node_type_key'] === 'variable_reference') {
            if ($childRows !== []) {
                $issues[] = ['code' => 'LEAF_NODE_HAS_CHILDREN', 'node_key' => $nodeKey];
            }
            $variable = $graphVariables[$node['variable_scope_key'] . "\0" . $node['variable_key']];
            $type = (string) $variable['variable_type_key'];
            if ($type === 'unknown') {
                $issues[] = ['code' => 'VARIABLE_TYPE_UNRESOLVED', 'node_key' => $nodeKey, 'variable_key' => $node['variable_key']];
            }
        } elseif ($node['node_type_key'] === 'operator') {
            $operandTypes = [];
            foreach ($childRows as $child) {
                $operandTypes[] = $this->inferNodeType($child['key'], $nodes, $children, $operators, $valueTypes, $graphVariables, $visited, $active, $inferred, $issues);
            }
            $operator = $operators[$node['operator_key']];
            $count = count($operandTypes);
            if ($count < (int) $operator['arity_min'] || $count > (int) $operator['arity_max']) {
                $issues[] = ['code' => 'OPERATOR_ARITY_MISMATCH', 'node_key' => $nodeKey, 'operator_key' => $node['operator_key'], 'expected_min' => (int) $operator['arity_min'], 'expected_max' => (int) $operator['arity_max'], 'actual' => $count];
            } else {
                $allowed = json_decode((string) $operator['operand_type_keys_json'], true, 512, JSON_THROW_ON_ERROR);
                foreach ($operandTypes as $operandType) {
                    if ($operandType === 'unknown') {
                        $issues[] = ['code' => 'OPERAND_TYPE_UNRESOLVED', 'node_key' => $nodeKey, 'operator_key' => $node['operator_key']];
                    } elseif (!in_array($operandType, $allowed, true)) {
                        $issues[] = ['code' => 'TYPE_MISMATCH', 'node_key' => $nodeKey, 'operator_key' => $node['operator_key'], 'actual_type' => $operandType, 'allowed_types' => $allowed];
                    }
                }
            }
            $type = (string) $operator['result_type_key'];
            if ($type === 'unknown') {
                $issues[] = ['code' => 'OPERATOR_RESULT_TYPE_UNRESOLVED', 'node_key' => $nodeKey, 'operator_key' => $node['operator_key']];
            }
        } else {
            foreach ($childRows as $child) {
                $this->inferNodeType($child['key'], $nodes, $children, $operators, $valueTypes, $graphVariables, $visited, $active, $inferred, $issues);
            }
            $issues[] = ['code' => 'EXPRESSION_NODE_TYPE_UNRESOLVED', 'node_key' => $nodeKey];
        }
        unset($active[$nodeKey]);
        $visited[$nodeKey] = true;
        $inferred[$nodeKey] = $type;
        return $type;
    }

    private function validateSourceSpan(string $extractionId, int $start, int $end, string $excerpt, array $graphHeader, array $document): array
    {
        if ($start < 0 || $end <= $start || $excerpt === '') {
            throw new InvalidArgumentException('Expression source span must be non-empty with valid offsets');
        }
        $query = $this->pdo->prepare(
            'SELECT * FROM memory_document_extractions WHERE extraction_id=:id AND document_id=:document AND document_version=:version'
        );
        $query->execute([':id' => $extractionId, ':document' => $graphHeader['document_id'], ':version' => (int) $graphHeader['document_version']]);
        $extraction = $query->fetch();
        if (!$extraction || $extraction['extraction_kind'] !== 'algorithm_section_candidate'
            || !hash_equals((string) $graphHeader['source_content_sha256'], (string) $extraction['source_content_sha256'])) {
            throw new InvalidArgumentException('Expression extraction does not belong to the graph source version');
        }
        $reviews = $this->memory->listDocumentExtractionReviews($extractionId);
        if ($reviews === [] || $reviews[count($reviews) - 1]['decision'] !== 'ACCEPTED_FOR_STRUCTURING') {
            throw new InvalidArgumentException('Expression source requires latest review acceptance');
        }
        if ($start < (int) $extraction['start_byte'] || $end > (int) $extraction['end_byte']) {
            throw new InvalidArgumentException('Expression source span is outside reviewed extraction');
        }
        $actual = substr((string) $document['content_text'], $start, $end - $start);
        if ($actual !== $excerpt) {
            throw new InvalidArgumentException('Expression excerpt differs from immutable document bytes');
        }
        return ['extraction_id' => $extractionId, 'start_byte' => $start, 'end_byte' => $end, 'excerpt' => $excerpt, 'excerpt_sha256' => hash('sha256', $excerpt)];
    }

    private function registry(string $table, string $key): array
    {
        if (!in_array($table, ['memory_expression_node_types', 'memory_expression_value_types', 'memory_expression_operator_types'], true)) {
            throw new InvalidArgumentException('Unsupported expression registry');
        }
        $rows = $this->pdo->query('SELECT * FROM ' . $table)->fetchAll();
        $result = [];
        foreach ($rows as $row) {
            $result[(string) $row[$key]] = $row;
        }
        return $result;
    }

    private function jsonValueKind(mixed $value): string
    {
        return match (gettype($value)) {
            'boolean' => 'boolean',
            'integer' => 'integer',
            'double' => 'double',
            'string' => 'string',
            default => 'unsupported',
        };
    }

    private function requiredString(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException('Expression field must be a non-empty string: ' . $field);
        }
        return $value;
    }

    private function optionalString(mixed $value, string $field): string
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException('Expression field must be a string: ' . $field);
        }
        return $value;
    }

    private function requiredInteger(mixed $value, string $field): int
    {
        if (!is_int($value) || $value < 0) {
            throw new InvalidArgumentException('Expression field must be a non-negative integer: ' . $field);
        }
        return $value;
    }

    private function begin(): void
    {
        if ($this->pdo->inTransaction()) {
            throw new RuntimeException('AlgorithmExpressionRepository does not accept nested transactions');
        }
        $this->pdo->beginTransaction();
    }
}
