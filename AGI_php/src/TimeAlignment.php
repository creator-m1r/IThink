<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-106 — Asynchronous time alignment and event-order reconstruction.
 *
 * Source: docs/human-thought-algorithms/106_ASYNCHRONOUS_TIME_ALIGNMENT_AND_EVENT_ORDER_RECONSTRUCTION.md
 *
 * Preserved:
 * - Steps 2–3: clock domains inventoried; timestamp KIND separated
 *   (event|capture|ingest|processing|unknown). Event time is never derived
 *   from delivery time without a latency model (§4.10).
 * - Step 5: linear clock mapping t_ref = a·t + b on a stated validity interval
 *   only; no extrapolation presented as validated (validity flag STALE).
 * - Steps 9–11: reference INTERVALS with uncertainty; strict order only when
 *   intervals do not overlap; overlapping/unlinked pairs stay
 *   CONCURRENT_OR_UNRESOLVED — partial order is never faked into a total one.
 * - Step 10: causal constraints (same-source local sequence, send→receive)
 *   are independent of wall-clock intervals.
 * - Step 12: cycles in the precedence graph are reported as a conflict set;
 *   edges are never silently deleted (handed to AL-103 semantics).
 * - Steps 14–15: mapping outside validity => STALE/DEGRADED; raw timestamps
 *   immutable, aligned values are derived fields with mapping version.
 * - Step 1: without a stated TemporalAlignmentRequirement the result cannot
 *   be VALIDATED_FOR_TASK.
 */
final class ClockDomain
{
    public function __construct(
        public readonly string $id,
        public readonly float $scaleA = 1.0,          // rate ratio vs reference
        public readonly float $offsetB = 0.0,          // offset vs reference
        public readonly float $uncertaintyHalfWidth = 0.0, // §9 composition declared by caller
        public readonly ?float $validFromRef = null,
        public readonly ?float $validToRef = null,
        public readonly string $unit = 's',
    ) {
    }

    public function toRef(float $t): float
    {
        return $this->scaleA * $t + $this->offsetB;
    }

    public function inValidity(float $refT): bool
    {
        if ($this->validFromRef !== null && $refT < $this->validFromRef) {
            return false;
        }
        if ($this->validToRef !== null && $refT > $this->validToRef) {
            return false;
        }
        return true;
    }
}

final class TimedEvent
{
    public function __construct(
        public readonly string $id,
        public readonly string $sourceId,
        public readonly string $clockDomainId,
        public readonly float $rawTimestamp,   // immutable (§5)
        public readonly string $timestampKind = 'event', // event|capture|ingest|processing|unknown
        public readonly ?int $localSeq = null, // trustworthy local order within one source
        public readonly string $provenance = '',
    ) {
    }
}

final class TimeAligner
{
    /**
     * @param TimedEvent[] $events
     * @param array<string,ClockDomain> $domains
     * @param array<int,array{0:string,1:string}> $causalPairs send→receive event id pairs (step 10)
     * @param array{requiredResolution:?float,goal:string} $requirement step 1
     */
    public function align(array $events, array $domains, array $causalPairs = [], array $requirement = []): array
    {
        $byId = [];
        $aligned = [];
        foreach ($events as $e) {
            $byId[$e->id] = $e;
            $d = $domains[$e->clockDomainId] ?? null;
            if ($d === null) {
                $aligned[$e->id] = ['event' => $e->id, 'status' => 'UNKNOWN_DOMAIN', 'refInterval' => null];
                continue;
            }
            $ref = $d->toRef($e->rawTimestamp);
            $hw = abs($d->scaleA) * $d->uncertaintyHalfWidth;
            $valid = $d->inValidity($ref);
            $aligned[$e->id] = [
                'event' => $e->id,
                'source' => $e->sourceId,
                'kind' => $e->timestampKind,
                'raw' => $e->rawTimestamp,
                'refEstimate' => $ref,
                'refInterval' => [$ref - $hw, $ref + $hw],
                'mapping' => "linear a={$d->scaleA} b={$d->offsetB} domain={$d->id} v1",
                'status' => $valid ? 'ALIGNED' : 'STALE_DEGRADED', // step 14
                'usableForStrictOrder' => $e->timestampKind === 'event' || $e->timestampKind === 'capture',
            ];
        }

        // Step 10: precedence edges from causal pairs + same-source local sequence.
        $edges = [];
        foreach ($causalPairs as [$from, $to]) {
            if (isset($byId[$from], $byId[$to])) {
                $edges[] = ['from' => $from, 'to' => $to, 'kind' => 'causal_send_receive'];
            }
        }
        $bySource = [];
        foreach ($events as $e) {
            if ($e->localSeq !== null) {
                $bySource[$e->sourceId][] = $e;
            }
        }
        foreach ($bySource as $list) {
            usort($list, static fn (TimedEvent $x, TimedEvent $y) => $x->localSeq <=> $y->localSeq);
            for ($i = 1; $i < count($list); $i++) {
                $edges[] = ['from' => $list[$i - 1]->id, 'to' => $list[$i]->id, 'kind' => 'local_sequence'];
            }
        }

        // Step 12: cycle detection over precedence graph (edges preserved, never deleted).
        $cycle = $this->findCycle($edges);

        // Steps 10–11: pairwise relations (strict only for non-overlapping usable intervals).
        $relations = [];
        $ids = array_keys($aligned);
        $n = count($ids);
        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $a = $aligned[$ids[$i]];
                $b = $aligned[$ids[$j]];
                $rel = 'CONCURRENT_OR_UNRESOLVED';
                if (($a['refInterval'] ?? null) !== null && ($b['refInterval'] ?? null) !== null
                    && ($a['usableForStrictOrder'] ?? false) && ($b['usableForStrictOrder'] ?? false)) {
                    if ($a['refInterval'][1] < $b['refInterval'][0]) {
                        $rel = 'BEFORE';
                    } elseif ($b['refInterval'][1] < $a['refInterval'][0]) {
                        $rel = 'AFTER';
                    }
                }
                $relations[] = ['a' => $ids[$i], 'b' => $ids[$j], 'relation' => $rel];
            }
        }

        // Step 1: no requirement => cannot claim VALIDATED_FOR_TASK.
        $reqOk = ($requirement['requiredResolution'] ?? null) !== null;
        return [
            'requirement' => $requirement,
            'validatedForTask' => $reqOk,
            'aligned' => $aligned,
            'precedenceEdges' => $edges,
            'constraintConflict' => $cycle !== null ? ['status' => 'TEMPORAL_CONSTRAINT_CONFLICT', 'cycle' => $cycle, 'note' => 'all edges preserved; hand to AL-103'] : null,
            'relations' => $relations,
        ];
    }

    private function findCycle(array $edges): ?array
    {
        $adj = [];
        foreach ($edges as $e) {
            $adj[$e['from']][] = $e['to'];
        }
        $state = []; // 0=unvisited 1=stack 2=done
        $stack = [];
        $cycle = null;
        $dfs = function (string $u) use (&$dfs, &$adj, &$state, &$stack, &$cycle): void {
            if ($cycle !== null) {
                return;
            }
            $state[$u] = 1;
            $stack[] = $u;
            foreach ($adj[$u] ?? [] as $v) {
                if (($state[$v] ?? 0) === 1) {
                    $pos = array_search($v, $stack, true);
                    $cycle = array_slice($stack, (int) $pos);
                    $cycle[] = $v;
                    return;
                }
                if (($state[$v] ?? 0) === 0) {
                    $dfs($v);
                }
                if ($cycle !== null) {
                    return;
                }
            }
            array_pop($stack);
            $state[$u] = 2;
        };
        foreach (array_keys($adj) as $u) {
            if (($state[$u] ?? 0) === 0) {
                $dfs($u);
            }
            if ($cycle !== null) {
                break;
            }
        }
        return $cycle;
    }
}
