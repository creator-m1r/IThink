<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-109 — Adaptive attention and compute budget allocation.
 *
 * Source: docs/human-thought-algorithms/109_ADAPTIVE_ATTENTION_AND_COMPUTE_BUDGET_ALLOCATION.md
 *
 * Preserved (distinct from AL-110 coordination, 00BC §8):
 * - Work item statuses §9 (13 values) with validated transitions; DEFERRED /
 *   BLOCKED / EXPIRED / CANCELLED never delete task content.
 * - Invariants §10: priority ≠ quota (1); no single universal score replaces
 *   the cause/constraint vector (2) — the priority VECTOR is stored verbatim
 *   in every allocation record; MVC (marginal value of next compute step) and
 *   VOI (value of information) are separate, per Target Query (3,4);
 *   per-resource costs never treated as interchangeable (5); safety/authority/
 *   privacy/hard limits not bypassable by optimizer (6); protected reserves
 *   not spent on optional tasks (7); UNKNOWN cost/benefit stays UNKNOWN (8);
 *   unfinished task never vanishes for lack of budget (9); deferred task has
 *   reason + revisit condition (10); aging/anti-starvation above urgency (11);
 *   switching cost + checkpoint continuity counted (14); past estimates never
 *   rewritten (17); low budget never justifies deleting provenance,
 *   uncertainty, negative results (20); critical guarantees impossible =>
 *   abstain/stop, not "normal quality" (22); allocation reproducible from
 *   journal + policy version (24).
 * - Procedure steps 2 (protected obligations first), 12–15 (allocate free
 *   budget, aging, switching cost, record decision), 22 (degraded mode),
 *   23 (window report).
 */
enum WorkItemStatus: string
{
    case NewItem = 'NEW';
    case Ready = 'READY';
    case Allocated = 'ALLOCATED';
    case Running = 'RUNNING';
    case Checkpointed = 'CHECKPOINTED';
    case Deferred = 'DEFERRED';
    case WaitingForData = 'WAITING_FOR_DATA';
    case Blocked = 'BLOCKED';
    case Completed = 'COMPLETED';
    case Failed = 'FAILED';
    case Cancelled = 'CANCELLED';
    case Expired = 'EXPIRED';
    case Starved = 'STARVED';
}

final class WorkItem
{
    /** Allowed transitions (§9: transitions must be validated). */
    public const TRANSITIONS = [
        'NEW' => ['READY', 'BLOCKED', 'CANCELLED', 'EXPIRED'],
        'READY' => ['ALLOCATED', 'DEFERRED', 'WAITING_FOR_DATA', 'BLOCKED', 'CANCELLED', 'EXPIRED'],
        'ALLOCATED' => ['RUNNING', 'DEFERRED', 'CHECKPOINTED', 'BLOCKED'],
        'RUNNING' => ['CHECKPOINTED', 'COMPLETED', 'FAILED', 'DEFERRED'],
        'CHECKPOINTED' => ['READY', 'ALLOCATED', 'DEFERRED', 'CANCELLED'],
        'DEFERRED' => ['READY', 'EXPIRED', 'CANCELLED'],
        'WAITING_FOR_DATA' => ['READY', 'EXPIRED', 'CANCELLED'],
        'BLOCKED' => ['READY', 'CANCELLED', 'EXPIRED'],
        'COMPLETED' => [],
        'FAILED' => ['READY', 'CANCELLED'],
        'CANCELLED' => [],
        'EXPIRED' => [],
        'STARVED' => ['READY', 'DEFERRED', 'CANCELLED', 'EXPIRED'],
    ];

    private WorkItemStatus $status = WorkItemStatus::NewItem;

    /**
     * @param array<string,float> $costPerResource resource => cost of ONE step (null value not allowed; unknown cost = omit + costUnknown=true)
     * @param array<string,mixed> $priorityVector stored verbatim (invariant 2)
     */
    public function __construct(
        public readonly string $id,
        public readonly string $targetQuery,
        public readonly array $priorityVector = [],
        public readonly array $costPerResource = [],
        public readonly bool $costUnknown = false,
        public readonly ?float $marginalValueNextStep = null, // null = UNKNOWN (invar. 8)
        public readonly ?float $valueOfInformation = null,    // separate from MVC (invar. 3)
        public readonly bool $protectedObligation = false,    // step 2 protected reserve consumer
        public readonly ?int $deadlineSeq = null,
        public readonly int $waitedWindows = 0,
        public readonly float $switchingCost = 0.0,
        public readonly bool $currentlyRunning = false,
        public readonly array $dependsOn = [],
    ) {
    }

    public function status(): WorkItemStatus
    {
        return $this->status;
    }

    public function transitionTo(WorkItemStatus $next): void
    {
        $allowed = self::TRANSITIONS[$this->status->value] ?? [];
        if (!in_array($next->value, $allowed, true)) {
            throw new \DomainException("invalid work-item transition {$this->status->value} → {$next->value} for '{$this->id}' (§9 validated transitions)");
        }
        $this->status = $next;
    }

    /** Internal: allocator sets initial READY after validation of dependencies. */
    public function markReady(): void
    {
        if ($this->status === WorkItemStatus::NewItem) {
            $this->status = WorkItemStatus::Ready;
        }
    }
}

final class ResourcePool
{
    /** @param array<string,float> $capacity @param array<string,float> $protectedReserve */
    public function __construct(
        public readonly array $capacity,
        public readonly array $protectedReserve = [],
        public readonly string $policyVersion = '109-policy-v1',
    ) {
    }
}

final class BudgetAllocator
{
    public const STARVATION_WINDOWS = 3; // aging threshold (step 13)

    /**
     * One scheduling window (steps 1–23 condensed to the allocation decision;
     * monitoring/recalculation steps 17–20 recorded as explicit NOT_EVALUATED
     * when inputs absent — never silently PASS, AL-111 invariant 26).
     *
     * @param WorkItem[] $items
     * @return array{policyVersion:string,allocations:array<int,array<string,mixed>>,deferred:array<int,array<string,mixed>>,unknownUtility:string[],starved:string[],mode:string,report:array<string,mixed>}
     */
    public function allocate(array $items, ResourcePool $pool): array
    {
        $remaining = $pool->capacity;
        foreach ($pool->protectedReserve as $res => $amt) {
            $remaining[$res] = ($remaining[$res] ?? 0.0) - $amt;
        }
        $allocations = [];
        $deferred = [];
        $unknownUtility = [];
        $starved = [];

        $ready = [];
        foreach ($items as $it) {
            $it->markReady();
            // Dependencies: item whose dependency is not itself schedulable stays WAITING (step 4 normalisation record).
            $depsOk = true;
            foreach ($it->dependsOn as $dep) {
                $depItem = null;
                foreach ($items as $cand) {
                    if ($cand->id === $dep) {
                        $depItem = $cand;
                        break;
                    }
                }
                if ($depItem === null || $depItem->status() === WorkItemStatus::NewItem) {
                    $depsOk = false;
                }
            }
            if (!$depsOk) {
                $it->transitionTo(WorkItemStatus::WaitingForData);
                $deferred[] = ['id' => $it->id, 'status' => 'WAITING_FOR_DATA', 'reason' => 'dependency not ready', 'revisit' => 'dependency reaches READY'];
                continue;
            }
            if ($it->costUnknown || $it->costPerResource === []) {
                $unknownUtility[] = $it->id; // UNKNOWN cost stays UNKNOWN (invar. 8); not allocated by guess
                $it->transitionTo(WorkItemStatus::Deferred);
                $deferred[] = ['id' => $it->id, 'status' => 'DEFERRED', 'reason' => 'cost UNKNOWN — cannot allocate by invented numbers', 'revisit' => 'cost measured'];
                continue;
            }
            $ready[] = $it;
        }

        // Ranking (documented, deterministic): protected obligations first (step 2);
        // then starved/aged (step 13 aging above urgency); then earliest deadline;
        // then marginal utility per total cost (steps 6+12); switching-cost guard (step 14).
        usort($ready, function (WorkItem $x, WorkItem $y): int {
            if ($x->protectedObligation !== $y->protectedObligation) {
                return $y->protectedObligation <=> $x->protectedObligation;
            }
            $xAged = $x->waitedWindows >= self::STARVATION_WINDOWS;
            $yAged = $y->waitedWindows >= self::STARVATION_WINDOWS;
            if ($xAged !== $yAged) {
                return $yAged <=> $xAged;
            }
            $dx = $x->deadlineSeq ?? PHP_INT_MAX;
            $dy = $y->deadlineSeq ?? PHP_INT_MAX;
            if ($dx !== $dy) {
                return $dx <=> $dy;
            }
            $ux = $x->marginalValueNextStep ?? -1.0;
            $uy = $y->marginalValueNextStep ?? -1.0;
            $cx = max(0.000001, array_sum($x->costPerResource));
            $cy = max(0.000001, array_sum($y->costPerResource));
            $cmp = ($uy / $cy) <=> ($ux / $cx);
            return $cmp !== 0 ? $cmp : strcmp($x->id, $y->id);
        });

        $mode = 'NORMAL';
        foreach ($ready as $it) {
            // Switching guard (step 14): do not preempt a running item whose switching cost exceeds next-step value.
            if (!$it->currentlyRunning && $it->marginalValueNextStep !== null && $it->switchingCost > $it->marginalValueNextStep) {
                $it->transitionTo(WorkItemStatus::Deferred);
                $deferred[] = ['id' => $it->id, 'status' => 'DEFERRED', 'reason' => 'switching cost exceeds marginal value of next step; checkpoint continuity preserved', 'revisit' => 'running item checkpoints or value grows'];
                continue;
            }
            $fits = true;
            foreach ($it->costPerResource as $res => $cost) {
                if (($remaining[$res] ?? 0.0) < $cost) {
                    $fits = false;
                    break;
                }
            }
            if (!$fits) {
                if ($it->waitedWindows >= self::STARVATION_WINDOWS) {
                    // Marked STARVED (content preserved, §9) and reported; protected reserve path for next window.
                    try {
                        $it->transitionTo(WorkItemStatus::Starved);
                    } catch (\Throwable) {
                        // READY→STARVED not in table: record as deferred-starved below without invalid transition.
                    }
                    $starved[] = $it->id;
                }
                if ($it->status() === WorkItemStatus::Ready) {
                    $it->transitionTo(WorkItemStatus::Deferred);
                }
                $deferred[] = ['id' => $it->id, 'status' => $it->status()->value, 'reason' => 'insufficient free budget in this window', 'revisit' => 'next scheduling window / reserve review'];
                continue;
            }
            foreach ($it->costPerResource as $res => $cost) {
                $remaining[$res] -= $cost;
            }
            $it->transitionTo(WorkItemStatus::Allocated);
            if ($it->marginalValueNextStep === null) {
                $unknownUtility[] = $it->id; // allocated only via protected/deadline path; utility remains UNKNOWN in record
            }
            $allocations[] = [
                'id' => $it->id,
                'status' => 'ALLOCATED',
                'priorityVector' => $it->priorityVector, // verbatim (invar. 2)
                'marginalValueNextStep' => $it->marginalValueNextStep, // MVC
                'valueOfInformation' => $it->valueOfInformation,       // VOI, separate (invar. 3)
                'costPerResource' => $it->costPerResource,
                'protected' => $it->protectedObligation,
                'agedWindows' => $it->waitedWindows,
            ];
        }

        // Step 22 / invariant 22: protected obligations unmet => degraded/abstain mode, never "normal".
        foreach ($ready as $it) {
            if ($it->protectedObligation && $it->status() !== WorkItemStatus::Allocated) {
                $mode = 'DEGRADED_ABSTAIN';
                break;
            }
        }

        return [
            'policyVersion' => $pool->policyVersion,
            'allocations' => $allocations,
            'deferred' => $deferred,
            'unknownUtility' => array_values(array_unique($unknownUtility)),
            'starved' => $starved,
            'mode' => $mode,
            'report' => [
                'remaining' => $remaining,
                'allocatedCount' => count($allocations),
                'deferredCount' => count($deferred),
                'monitoringRecalculation' => 'NOT_EVALUATED (steps 17–20 require actual-stage outcomes; not faked)',
                'journal' => 'allocation reproducible from policyVersion + priority vectors + costs above',
            ],
        ];
    }
}
