<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-195-A41 — deterministic dependency-lineage graph.
 *
 * Edge direction is upstream -> downstream. An ancestor of a target is any
 * node reachable by walking incoming edges from that target. Missing lineage
 * is represented as incomplete/unknown, never as independence.
 */
enum LineageNodeKind: string
{
    case Source = 'source';
    case Artifact = 'artifact';
    case Transformation = 'transformation';
    case SourceIdentity = 'source_identity';
    case Premise = 'premise';
    case Observation = 'observation';
    case Dataset = 'dataset';
    case Experiment = 'experiment';
    case Measurement = 'measurement';
    case Instrument = 'instrument';
    case Calibration = 'calibration';
    case Preprocessing = 'preprocessing';
    case Model = 'model';
    case Theory = 'theory';
    case Software = 'software';
    case Rule = 'rule';
    case IntermediateResult = 'intermediate_result';
    case FinalCandidate = 'final_candidate';
    case Prediction = 'prediction';
    case Test = 'test';
    case Publication = 'publication';
    case EvidenceItem = 'evidence_item';
    case Evaluation = 'evaluation';
    case Claim = 'claim';
    case ClaimVersion = 'claim_version';
    case SourceRecord = 'source_record';
    case EvidenceRecord = 'evidence_record';
    case Interpretation = 'interpretation';
    case Inference = 'inference';
    case Attestation = 'attestation';
    case SignatureEnvelope = 'signature_envelope';
    case VerificationRun = 'verification_run';
    case VerificationMethod = 'verification_method';
    case CitationRecord = 'citation_record';
    case ProvenanceGap = 'provenance_gap';
    case ModelExecutionRecord = 'model_execution_record';
    case ToolExecutionRecord = 'tool_execution_record';
    case SensorCalibrationRecord = 'sensor_calibration_record';
    case AuditEvent = 'audit_event';
    case HumanArbitration = 'human_arbitration';
    case IndependenceGroup = 'independence_group';
    case DependencyCluster = 'dependency_cluster';
    case ReviewDecision = 'review_decision';
    case OpaqueExternal = 'opaque_external';

    public static function fromAl030Type(string $type): ?self
    {
        $trimmed = trim($type);
        $snake = preg_replace('/(?<!^)[A-Z]/', '_$0', $trimmed) ?? $trimmed;
        $normalized = strtolower(str_replace('-', '_', $snake));
        return self::tryFrom($normalized);
    }
}

enum LineageEdgeType: string
{
    case DerivedFrom = 'DERIVED_FROM';
    case InputToTransformation = 'INPUT_TO_TRANSFORMATION';
    case TransformationToOutput = 'TRANSFORMATION_TO_OUTPUT';
    case IdentifiedSourceOf = 'IDENTIFIED_SOURCE_OF';
    case MeasuredBy = 'MEASURED_BY';
    case CalibratedBy = 'CALIBRATED_BY';
    case TransformedBy = 'TRANSFORMED_BY';
    case ComposedWith = 'COMPOSED_WITH';
    case ConstrainedBy = 'CONSTRAINED_BY';
    case EvaluatedOn = 'EVALUATED_ON';
    case ReportedIn = 'REPORTED_IN';
    case ImplementedBy = 'IMPLEMENTED_BY';
    case SharesDataWith = 'SHARES_DATA_WITH';
    case SupportedBy = 'SUPPORTED_BY';
    case RefutedBy = 'REFUTED_BY';
    case GeneratedFrom = 'GENERATED_FROM';
    case Produces = 'PRODUCES';
    case UsesModel = 'USES_MODEL';
    case UsesTheory = 'USES_THEORY';
    case ExtractedFrom = 'EXTRACTED_FROM';
    case ObservedBy = 'OBSERVED_BY';
    case Supports = 'SUPPORTS';
    case Contradicts = 'CONTRADICTS';
    case Qualifies = 'QUALIFIES';
    case VerifiedBy = 'VERIFIED_BY';
    case CopiedFrom = 'COPIED_FROM';
    case Cites = 'CITES';
    case Supersedes = 'SUPERSEDES';
    case UsedInDecision = 'USED_IN_DECISION';
    case UnresolvedRelation = 'UNRESOLVED_RELATION';

    /**
     * True only when the edge asserts provenance/dependency ancestry.
     * Evidentiary associations (supports, cites, contradicts, etc.) remain
     * in the graph but must not be mistaken for derivation ancestry.
     */
    public function isProvenanceDependency(): bool
    {
        return match ($this) {
            self::DerivedFrom,
            self::InputToTransformation,
            self::TransformationToOutput,
            self::IdentifiedSourceOf,
            self::MeasuredBy,
            self::CalibratedBy,
            self::TransformedBy,
            self::ComposedWith,
            self::ImplementedBy,
            self::GeneratedFrom,
            self::Produces,
            self::UsesModel,
            self::UsesTheory,
            self::ExtractedFrom,
            self::ObservedBy,
            self::CopiedFrom,
            self::ConstrainedBy,
            self::EvaluatedOn => true,
            self::ReportedIn,
            self::SupportedBy,
            self::RefutedBy,
            self::Supports,
            self::Contradicts,
            self::Qualifies,
            self::VerifiedBy,
            self::SharesDataWith,
            self::Cites,
            self::Supersedes,
            self::UsedInDecision,
            self::UnresolvedRelation => false,
        };
    }

    /** Symmetric dependency associations do not belong in the directed ancestry DAG. */
    public function isDependencyAssociation(): bool
    {
        return $this === self::SharesDataWith;
    }

    /** Map AL-030 relation names into the internal typed vocabulary. */
    public static function fromAl030Relation(string $relation): ?self
    {
        return match (strtolower(trim($relation))) {
            'derived_from' => self::DerivedFrom,
            'extracted_from' => self::ExtractedFrom,
            'observed_by' => self::ObservedBy,
            'measured_by' => self::MeasuredBy,
            'transformed_by' => self::TransformedBy,
            'supports' => self::Supports,
            'contradicts' => self::Contradicts,
            'qualifies' => self::Qualifies,
            'verified_by' => self::VerifiedBy,
            'copied_from' => self::CopiedFrom,
            'cites' => self::Cites,
            'supersedes' => self::Supersedes,
            'used_in_decision' => self::UsedInDecision,
            'calibrated_by' => self::CalibratedBy,
            'composed_with' => self::ComposedWith,
            'constrained_by' => self::ConstrainedBy,
            'evaluated_on' => self::EvaluatedOn,
            'reported_in' => self::ReportedIn,
            'shares_data_with' => self::SharesDataWith,
            default => null,
        };
    }
}

final class LineageGraph
{
    /** @var array<string,array<string,mixed>> */
    private array $nodes = [];
    /** @var array<string,array<int,array<string,mixed>>> */
    private array $incoming = [];
    /** @var array<string,array<int,array<string,mixed>>> */
    private array $outgoing = [];
    /** @var array<string,true> */
    private array $edgeKeys = [];

    /**
     * @param array<int,array<string,mixed>> $nodes Each node requires id and kind.
     * @param array<int,array<string,mixed>> $edges Each edge requires from and to.
     */
    public function __construct(array $nodes, array $edges)
    {
        foreach ($nodes as $node) {
            $id = (string) ($node['id'] ?? '');
            $kind = (string) ($node['kind'] ?? '');
            if ($id === '' || $kind === '') {
                throw new \InvalidArgumentException('A41_LINEAGE_NODE_ID_OR_KIND_MISSING');
            }
            if (LineageNodeKind::tryFrom($kind) === null) {
                throw new \InvalidArgumentException('A41_LINEAGE_UNKNOWN_NODE_KIND:' . $kind);
            }
            if (isset($this->nodes[$id])) {
                throw new \InvalidArgumentException('A41_LINEAGE_DUPLICATE_NODE:' . $id);
            }
            $node['lineageComplete'] = (bool) ($node['lineageComplete'] ?? true);
            $this->nodes[$id] = $node;
            $this->incoming[$id] = [];
            $this->outgoing[$id] = [];
        }

        foreach ($edges as $edge) {
            $from = (string) ($edge['from'] ?? '');
            $to = (string) ($edge['to'] ?? '');
            $type = (string) ($edge['type'] ?? LineageEdgeType::DerivedFrom->value);
            if (LineageEdgeType::tryFrom($type) === null) {
                throw new \InvalidArgumentException('A41_LINEAGE_UNKNOWN_EDGE_TYPE:' . $type);
            }
            if ($from === '' || $to === '' || !isset($this->nodes[$from]) || !isset($this->nodes[$to])) {
                throw new \InvalidArgumentException('A41_LINEAGE_EDGE_ENDPOINT_UNKNOWN');
            }
            if ($from === $to) {
                throw new \InvalidArgumentException('A41_LINEAGE_SELF_LOOP:' . $from);
            }
            $key = $from . "\0" . $to . "\0" . $type;
            if (isset($this->edgeKeys[$key])) {
                throw new \InvalidArgumentException('A41_LINEAGE_DUPLICATE_EDGE');
            }
            $this->edgeKeys[$key] = true;
            $normalized = ['from' => $from, 'to' => $to, 'type' => $type];
            $this->outgoing[$from][] = $normalized;
            $this->incoming[$to][] = $normalized;
        }

        $this->assertAcyclic();
    }

    /** Reject cycles before any ancestry result can be emitted. */
    private function assertAcyclic(): void
    {
        $indegree = [];
        foreach ($this->nodes as $id => $_node) {
            $indegree[$id] = 0;
            foreach ($this->incoming[$id] as $edge) {
                if (LineageEdgeType::from($edge['type'])->isProvenanceDependency()) {
                    $indegree[$id]++;
                }
            }
        }
        $queue = [];
        foreach ($indegree as $id => $degree) {
            if ($degree === 0) {
                $queue[] = $id;
            }
        }
        $visited = 0;
        for ($head = 0; $head < count($queue); $head++) {
            $id = $queue[$head];
            $visited++;
            foreach ($this->outgoing[$id] as $edge) {
                if (!LineageEdgeType::from($edge['type'])->isProvenanceDependency()) {
                    continue;
                }
                $next = $edge['to'];
                $indegree[$next]--;
                if ($indegree[$next] === 0) {
                    $queue[] = $next;
                }
            }
        }
        if ($visited !== count($this->nodes)) {
            throw new \InvalidArgumentException('A41_LINEAGE_CYCLE_DETECTED');
        }
    }

    /** @return array<string,mixed> */
    public function ancestorReport(string $targetId): array
    {
        if (!isset($this->nodes[$targetId])) {
            return [
                'target' => $targetId,
                'status' => 'TARGET_NOT_FOUND',
                'ancestors' => [],
                'roots' => [],
                'complete' => false,
            ];
        }

        $seen = [$targetId => true];
        $queue = [$targetId];
        $ancestors = [];
        $roots = [];
        $complete = $this->nodes[$targetId]['lineageComplete'];

        for ($head = 0; $head < count($queue); $head++) {
            $current = $queue[$head];
            foreach ($this->incoming[$current] as $edge) {
                if (!LineageEdgeType::from($edge['type'])->isProvenanceDependency()) {
                    continue;
                }
                $parent = $edge['from'];
                if (isset($seen[$parent])) {
                    continue;
                }
                $seen[$parent] = true;
                $queue[] = $parent;
                $ancestors[] = $parent;
                if (!$this->nodes[$parent]['lineageComplete']) {
                    $complete = false;
                }
                $hasProvenanceParent = false;
                foreach ($this->incoming[$parent] as $parentEdge) {
                    if (LineageEdgeType::from($parentEdge['type'])->isProvenanceDependency()) {
                        $hasProvenanceParent = true;
                        break;
                    }
                }
                if (!$hasProvenanceParent) {
                    $roots[] = $parent;
                }
            }
        }

        sort($ancestors, SORT_STRING);
        sort($roots, SORT_STRING);
        return [
            'target' => $targetId,
            'status' => $complete ? 'LINEAGE_COMPLETE' : 'LINEAGE_INCOMPLETE',
            'ancestors' => $ancestors,
            'roots' => $roots,
            'complete' => $complete,
        ];
    }

    /** Return the exact common recorded ancestors of two targets. */
    public function commonAncestors(string $leftId, string $rightId): array
    {
        $left = $this->ancestorReport($leftId);
        $right = $this->ancestorReport($rightId);
        $common = array_values(array_intersect($left['ancestors'], $right['ancestors']));
        sort($common, SORT_STRING);
        return $common;
    }

    /**
     * No shared recorded ancestor is deliberately NOT called independence.
     * Independence requires additional source-specific evidence outside graph
     * reachability alone.
     */
    public function compareTargets(string $leftId, string $rightId): array
    {
        $left = $this->ancestorReport($leftId);
        $right = $this->ancestorReport($rightId);
        if ($leftId === $rightId && $left['status'] !== 'TARGET_NOT_FOUND') {
            return [
                'left' => $leftId,
                'right' => $rightId,
                'status' => 'IDENTICAL_TARGET',
                'commonAncestors' => [$leftId],
                'sharedDependencyEdges' => [],
                'leftLineageStatus' => $left['status'],
                'rightLineageStatus' => $right['status'],
            ];
        }
        if ($left['status'] === 'TARGET_NOT_FOUND' || $right['status'] === 'TARGET_NOT_FOUND') {
            $status = 'TARGET_NOT_FOUND';
        } else {
            $common = array_values(array_intersect($left['ancestors'], $right['ancestors']));
            sort($common, SORT_STRING);
            $sharedAssociations = $this->dependencyAssociationsBetween($leftId, $rightId);
            if ($common !== [] || $sharedAssociations !== []) {
                $status = 'SHARED_DEPENDENCY_FOUND';
            } elseif (!$left['complete'] || !$right['complete']) {
                $status = 'UNKNOWN_LINEAGE';
            } else {
                $status = 'NO_SHARED_RECORDED_ANCESTOR_NOT_PROOF_OF_INDEPENDENCE';
            }
        }
        $common = ($left['status'] !== 'TARGET_NOT_FOUND' && $right['status'] !== 'TARGET_NOT_FOUND')
            ? $this->commonAncestors($leftId, $rightId)
            : [];
        $sharedAssociations = ($left['status'] !== 'TARGET_NOT_FOUND' && $right['status'] !== 'TARGET_NOT_FOUND')
            ? $this->dependencyAssociationsBetween($leftId, $rightId)
            : [];
        return [
            'left' => $leftId,
            'right' => $rightId,
            'status' => $status,
            'commonAncestors' => $common,
            'sharedDependencyEdges' => $sharedAssociations,
            'leftLineageStatus' => $left['status'],
            'rightLineageStatus' => $right['status'],
        ];
    }

    /**
     * Return symmetric/shared dependency associations recorded directly between targets.
     * These links affect dependency grouping but are not ancestry edges and do not
     * participate in the provenance DAG cycle check.
     */
    private function dependencyAssociationsBetween(string $leftId, string $rightId): array
    {
        $matches = [];
        foreach ([[$leftId, $rightId], [$rightId, $leftId]] as [$from, $to]) {
            foreach ($this->outgoing[$from] ?? [] as $edge) {
                $type = LineageEdgeType::from($edge['type']);
                if ($edge['to'] === $to && $type->isDependencyAssociation()) {
                    $matches[] = $edge;
                }
            }
        }
        usort($matches, static fn (array $a, array $b): int => [$a['from'], $a['to'], $a['type']] <=> [$b['from'], $b['to'], $b['type']]);
        return $matches;
    }

    /**
     * Connected components over known shared ancestors. Unknown pairs are
     * reported separately and are never silently treated as independent.
     *
     * @param string[] $targetIds
     */
    public function dependencyComponents(array $targetIds): array
    {
        $ids = array_values(array_unique($targetIds));
        foreach ($ids as $id) {
            if (!isset($this->nodes[$id])) {
                return ['status' => 'TARGET_NOT_FOUND', 'components' => [], 'unknownPairs' => [], 'missingTarget' => $id];
            }
        }
        $parent = [];
        foreach ($ids as $id) {
            $parent[$id] = $id;
        }
        $find = static function (string $x) use (&$parent): string {
            while ($parent[$x] !== $x) {
                $x = $parent[$x];
            }
            return $x;
        };
        $unknownPairs = [];
        $sharedPairs = [];
        for ($i = 0; $i < count($ids); $i++) {
            for ($j = $i + 1; $j < count($ids); $j++) {
                $assessment = $this->compareTargets($ids[$i], $ids[$j]);
                if ($assessment['status'] === 'SHARED_DEPENDENCY_FOUND') {
                    $a = $find($ids[$i]);
                    $b = $find($ids[$j]);
                    if ($a !== $b) {
                        $parent[$b] = $a;
                    }
                    $sharedPairs[] = $assessment;
                } elseif ($assessment['status'] === 'UNKNOWN_LINEAGE') {
                    $unknownPairs[] = $assessment;
                }
            }
        }
        $groups = [];
        foreach ($ids as $id) {
            $root = $find($id);
            $groups[$root][] = $id;
        }
        $components = array_values($groups);
        foreach ($components as &$component) {
            sort($component, SORT_STRING);
        }
        unset($component);
        usort($components, static fn (array $a, array $b): int => strcmp($a[0], $b[0]));
        return [
            'status' => $unknownPairs === [] ? 'KNOWN_DEPENDENCIES_PARTITIONED' : 'PARTITION_WITH_UNKNOWN_PAIRS',
            'components' => $components,
            'sharedPairs' => $sharedPairs,
            'unknownPairs' => $unknownPairs,
        ];
    }

    /** Recursively normalize associative keys while preserving list order. */
    private static function canonicalizeValue(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (array_is_list($value)) {
            return array_map([self::class, 'canonicalizeValue'], $value);
        }
        ksort($value, SORT_STRING);
        foreach ($value as $key => $nested) {
            $value[$key] = self::canonicalizeValue($nested);
        }
        return $value;
    }

    /**
     * Canonical, deterministic graph export suitable for immutable storage.
     * Node/edge order and nested associative metadata are normalized.
     */
    public function toArray(): array
    {
        $nodes = array_values($this->nodes);
        usort($nodes, static fn (array $a, array $b): int => strcmp((string) $a['id'], (string) $b['id']));
        foreach ($nodes as &$node) {
            $node = self::canonicalizeValue($node);
        }
        unset($node);

        $edges = [];
        foreach ($this->outgoing as $outgoing) {
            foreach ($outgoing as $edge) {
                $edges[] = $edge;
            }
        }
        usort($edges, static function (array $a, array $b): int {
            return [$a['from'], $a['to'], $a['type']] <=> [$b['from'], $b['to'], $b['type']];
        });

        $payload = ['schemaVersion' => 1, 'nodes' => $nodes, 'edges' => $edges];
        $payload['graphHash'] = hash(
            'sha256',
            json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        );
        return $payload;
    }

    /** Stable hash of the canonical graph snapshot. */
    public function graphHash(): string
    {
        return $this->toArray()['graphHash'];
    }

    /** Deterministic fingerprint of the known ancestry and node versions. */
    public function fingerprint(string $targetId): ?string
    {
        $report = $this->ancestorReport($targetId);
        if ($report['status'] === 'TARGET_NOT_FOUND') {
            return null;
        }
        $ids = array_merge([$targetId], $report['ancestors']);
        sort($ids, SORT_STRING);
        $records = [];
        $included = array_fill_keys($ids, true);
        foreach ($ids as $id) {
            $records[] = self::canonicalizeValue($this->nodes[$id]);
        }
        $edges = [];
        foreach ($ids as $id) {
            foreach ($this->outgoing[$id] as $edge) {
                if (isset($included[$edge['to']]) && LineageEdgeType::from($edge['type'])->isProvenanceDependency()) {
                    $edges[] = $edge;
                }
            }
        }
        usort($edges, static fn (array $a, array $b): int => [$a['from'], $a['to'], $a['type']] <=> [$b['from'], $b['to'], $b['type']]);
        $payload = ['nodes' => $records, 'edges' => $edges];
        return hash('sha256', json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }
}
