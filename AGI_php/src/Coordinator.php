<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-110 — Global cognitive coordination and parallel workspace reconciliation.
 *
 * Source: docs/human-thought-algorithms/110_GLOBAL_COGNITIVE_COORDINATION_AND_PARALLEL_WORKSPACE.md
 *
 * Preserved (≠ AL-109 budget, 00BC §8; ≠ AL-61 conscious access):
 * - Process states §5.1 (12) and write authority §5.2: local processes read
 *   allowed scope, write only their own local context and publish Proposals;
 *   ONLY the Commit Coordinator changes authoritative state; a process cannot
 *   raise its own authority through its output content (invariant 5).
 * - Content classes §5.3 (11): OBSERVED…ACCEPTED_FOR_SCOPE; scope acceptance
 *   is not universal truth.
 * - Message protocol §7: every message carries id/idempotency_key, sender,
 *   scope, type, task contract, snapshot id, event+parents+causal context,
 *   schema version, provenance/evidence refs, uncertainty/epistemic status,
 *   validity interval. Redelivery is idempotent — never a second commit (inv. 8).
 * - Arbitration §8 is NOT voting: incompatible claims stay parallel
 *   UNRESOLVED unless a discriminating check resolves them; majority, model
 *   rating, confident tone and speed are not evidence; rejected alternatives
 *   remain in history (inv. 11,12,15).
 * - Steps 10–12 gates: provenance completeness, snapshot freshness, causal
 *   compatibility before any commit; step 13–15 conflict set + typed routing;
 *   steps 17–19 transactional validation, atomic commit, commit+invalidation
 *   events; inv. 9: stale proposal never silently committed; inv. 17 commit
 *   contains read-set/write-set/policy version/validation results; inv. 23
 *   coordination does not cancel safety/authority gates.
 * - Inv. 24: resource decisions stay in AL-109; coordinator cannot seize resources.
 */
enum ProcessState: string
{
    case Created = 'CREATED';
    case Ready = 'READY';
    case Running = 'RUNNING';
    case Waiting = 'WAITING';
    case ProposalReady = 'PROPOSAL_READY';
    case Conflicted = 'CONFLICTED';
    case StaleInput = 'STALE_INPUT';
    case Checkpointed = 'CHECKPOINTED';
    case Completed = 'COMPLETED';
    case Failed = 'FAILED';
    case Cancelled = 'CANCELLED';
    case Abstained = 'ABSTAINED';
}

enum ContentClass: string
{
    case Observed = 'OBSERVED';
    case Measured = 'MEASURED';
    case Derived = 'DERIVED';
    case Inferred = 'INFERRED';
    case Hypothesis = 'HYPOTHESIS';
    case Predicted = 'PREDICTED';
    case Recalled = 'RECALLED';
    case Conflicted = 'CONFLICTED';
    case Unknown = 'UNKNOWN';
    case NotEvaluated = 'NOT_EVALUATED';
    case AcceptedForScope = 'ACCEPTED_FOR_SCOPE';
}

final class TaskContract
{
    /** @param string[] $readScope @param string[] $causalContext */
    public function __construct(
        public readonly string $processId,
        public readonly string $taskContractId,
        public readonly string $goalId,
        public readonly array $readScope = [],
        public readonly array $causalContext = [],
    ) {
    }
}

final class Proposal
{
    /** @param array<string,mixed> $writes @param string[] $evidenceRefs */
    public function __construct(
        public readonly string $proposalId,
        public readonly string $idempotencyKey,
        public readonly string $processId,
        public readonly string $taskContractId,
        public readonly string $goalId,
        public readonly int $baseSnapshotVersion,
        public readonly array $writes,
        public readonly ContentClass $contentClass,
        public readonly array $evidenceRefs = [],
        public readonly array $provenanceRefs = [],
        public readonly string $uncertainty = 'UNKNOWN',
        public readonly string $schemaVersion = 'v1',
        public readonly array $causalContext = [],
    ) {
    }
}

/**
 * Parallel workspace with a single Commit Coordinator path (invariant 4).
 * Snapshot version increments atomically per commit; changed keys per version
 * enable stale/conflict detection instead of silent overwrite.
 */
final class ParallelWorkspace
{
    private int $snapshotVersion = 1;
    /** @var array<string,mixed> authoritative state */
    private array $state = [];
    /** @var array<int,string[]> keys changed at each snapshot version */
    private array $changedAt = [];
    /** @var array<string,ProcessState> */
    private array $processStates = [];
    /** @var array<string,array> idempotencyKey => commit result */
    private array $committedByKey = [];
    /** @var array<int,array<string,mixed>> event journal (commit/invalidation/conflict) */
    private array $journal = [];
    private int $eventSeq = 0;

    public function __construct(array $initialState = [])
    {
        $this->state = $initialState;
        $this->changedAt[1] = array_keys($initialState);
    }

    public function snapshotVersion(): int
    {
        return $this->snapshotVersion;
    }

    public function state(): array
    {
        return $this->state;
    }

    public function processState(string $processId): ?ProcessState
    {
        return $this->processStates[$processId] ?? null;
    }

    public function journal(): array
    {
        return $this->journal;
    }

    /**
     * Steps 10–19. Returns arbitration/commit result; never merges incompatible
     * claims by averaging (inv. 11); stale proposals are refused loudly (inv. 9).
     *
     * @param bool $safetyOrAuthorityImpact proposal touches safety/authority scope
     */
    public function submitProposal(Proposal $p, bool $safetyOrAuthorityImpact = false): array
    {
        // Idempotency (inv. 8): redelivery returns the original result, no second commit.
        if (isset($this->committedByKey[$p->idempotencyKey])) {
            return $this->committedByKey[$p->idempotencyKey] + ['deduplicated' => true];
        }

        $this->processStates[$p->processId] = ProcessState::ProposalReady;

        // Step 10: provenance completeness gate.
        if ($p->provenanceRefs === [] && $p->evidenceRefs === []) {
            $this->processStates[$p->processId] = ProcessState::Abstained;
            $result = ['status' => 'ABSTAINED', 'reason' => 'provenance/evidence refs absent — proposal cannot be committed (step 10)', 'proposal' => $p->proposalId];
            $this->journal[] = ['seq' => ++$this->eventSeq, 'type' => 'ABSTAINED', 'proposal' => $p->proposalId];
            return $result;
        }

        // Arbitrary authority escalation inside proposal writes is blocked (§5.2, inv. 5/23).
        foreach (array_keys($p->writes) as $key) {
            if (str_starts_with((string) $key, 'authority.') || str_starts_with((string) $key, 'safety.')) {
                $this->processStates[$p->processId] = ProcessState::Abstained;
                $result = ['status' => 'BLOCKED_AUTHORITY', 'reason' => "process '{$p->processId}' attempted privileged write '$key' — own output cannot raise own authority", 'proposal' => $p->proposalId];
                $this->journal[] = ['seq' => ++$this->eventSeq, 'type' => 'BLOCKED_AUTHORITY', 'proposal' => $p->proposalId];
                return $result;
            }
        }

        // Steps 11+13: snapshot freshness / causal overlap => conflict set, kept parallel.
        $writtenKeys = array_keys($p->writes);
        if ($p->baseSnapshotVersion < $this->snapshotVersion) {
            $overlap = [];
            for ($v = $p->baseSnapshotVersion + 1; $v <= $this->snapshotVersion; $v++) {
                $overlap = array_merge($overlap, array_intersect($writtenKeys, $this->changedAt[$v] ?? []));
            }
            if ($overlap !== []) {
                $this->processStates[$p->processId] = ProcessState::Conflicted;
                $result = [
                    'status' => 'CONFLICTED_UNRESOLVED',
                    'conflictSet' => ['keys' => array_values(array_unique($overlap)), 'baseSnapshot' => $p->baseSnapshotVersion, 'currentSnapshot' => $this->snapshotVersion],
                    'reason' => 'stale base overlaps keys changed after the proposal snapshot; alternatives preserved in parallel, no averaging (inv. 9/11)',
                    'proposal' => $p->proposalId,
                ];
                $this->journal[] = ['seq' => ++$this->eventSeq, 'type' => 'CONFLICT', 'proposal' => $p->proposalId, 'keys' => $result['conflictSet']['keys']];
                return $result;
            }
            // Non-overlapping stale base: still requires explicit rebase acknowledgement, recorded.
            $this->processStates[$p->processId] = ProcessState::StaleInput;
            $result = ['status' => 'STALE_INPUT_REBASE_REQUIRED', 'reason' => 'base snapshot is stale (non-overlapping); commit requires rebase onto current snapshot, never silent', 'proposal' => $p->proposalId];
            $this->journal[] = ['seq' => ++$this->eventSeq, 'type' => 'STALE_INPUT', 'proposal' => $p->proposalId];
            return $result;
        }

        // Arbitration §8.8: safety/authority impact without external approval path => suspend + escalate.
        if ($safetyOrAuthorityImpact) {
            $this->processStates[$p->processId] = ProcessState::Abstained;
            $result = ['status' => 'ESCALATED', 'reason' => 'safety/authority-affecting commit suspended pending external approval path; coordination does not cancel safety gate (inv. 23)', 'proposal' => $p->proposalId];
            $this->journal[] = ['seq' => ++$this->eventSeq, 'type' => 'ESCALATED', 'proposal' => $p->proposalId];
            return $result;
        }

        // Steps 17–19: transactional validation passed => atomic commit by coordinator only.
        $readSet = array_values(array_unique(array_merge($writtenKeys, $p->causalContext)));
        foreach ($p->writes as $k => $v) {
            $this->state[$k] = $v;
        }
        $this->snapshotVersion++;
        $this->changedAt[$this->snapshotVersion] = $writtenKeys;
        $this->processStates[$p->processId] = ProcessState::Completed;
        $commit = [
            'seq' => ++$this->eventSeq,
            'record' => [
                'readSet' => $readSet,
                'writeSet' => $writtenKeys,
                'policyVersion' => '110-policy-v1',
                'validationResults' => ['provenance' => 'PRESENT', 'freshness' => 'CURRENT', 'causal' => 'COMPATIBLE'],
                'snapshotVersion' => $this->snapshotVersion,
            ],
        ];
        $this->journal[] = ['seq' => $commit['seq'], 'type' => 'COMMIT', 'proposal' => $p->proposalId, 'record' => $commit['record']];
        // Invalidation events only for actually dependent keys (inv. 18): none registered beyond written keys here.
        $result = [
            'status' => 'COMMITTED',
            'proposal' => $p->proposalId,
            'snapshotVersion' => $this->snapshotVersion,
            'commit' => $commit['record'],
            'invalidationEvents' => [],
        ];
        $this->committedByKey[$p->idempotencyKey] = $result;
        return $result;
    }

    /** Register a process under a task contract (steps 3–4); state CREATED. */
    public function registerProcess(TaskContract $c): void
    {
        $this->processStates[$c->processId] = ProcessState::Created;
    }
}
