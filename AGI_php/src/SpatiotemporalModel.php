<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-126 — Spatiotemporal model: every quantity has frame ID + units; transform
 * direction A←B is part of the type; interpolation ≠ observation; extrapolation ≠
 * interpolation; proximity ≠ identity (AL-106 owns time sync); loop-closure
 * residuals never silently fixed.
 *
 * Source: docs/human-thought-algorithms/126_SPATIOTEMPORAL_MODEL_IDENTIFICATION_AND_INTERPOLATION.md
 *
 * Preserved:
 * - §1 Every quantity has frame ID + units; missing either is a registration error.
 * - §2 Transform direction A←B is part of the type definition; a value is only
 *   comparable/convertible when the declared transform direction matches.
 * - §3 Interpolation is never an observation; extrapolation is never interpolation.
 *   Each sample carries an explicit SampleKind and never changes kind after creation.
 * - §4 Proximity ≠ identity: two quantities being close in value does not make them
 *   the same entity; identity requires the same quantity ID (AL-106 owns time sync).
 * - §5 Loop-closure residuals are recorded and reported, never silently corrected.
 * - L1 only: research procedure; no physical measurement or experiment claimed.
 */

enum SampleKind: string
{
    case Observed = 'OBSERVED';
    case Interpolated = 'INTERPOLATED';
    case Extrapolated = 'EXTRAPOLATED';
}

/** A single value of a quantity at a sequence position, with explicit kind. */
final class StmSample
{
    public function __construct(
        public readonly string $quantityId,
        public readonly float $seq,
        public readonly float $value,
        public readonly SampleKind $kind,
        public readonly string $method = '',
    ) {
    }

    public function isObservation(): bool
    {
        return $this->kind === SampleKind::Observed;
    }

    public function toArray(): array
    {
        return [
            'quantityId' => $this->quantityId, 'seq' => $this->seq,
            'value' => $this->value, 'kind' => $this->kind->value, 'method' => $this->method,
        ];
    }
}

/** Registered quantity with frame, unit and declared transform direction. */
final class StmQuantity
{
    public function __construct(
        public readonly string $quantityId,
        public readonly string $frameId,
        public readonly string $unit,
        public readonly string $transformDirection, // e.g. "world←sensor-a"
        /** @var array<int,array{seq:float,value:float}> observed samples, sorted on insert */
        public array $observed = [],
    ) {
    }

    public function observedRange(): ?array
    {
        if ($this->observed === []) {
            return null;
        }
        return [$this->observed[0]['seq'], $this->observed[count($this->observed) - 1]['seq']];
    }

    public function toArray(): array
    {
        return [
            'quantityId' => $this->quantityId, 'frameId' => $this->frameId,
            'unit' => $this->unit, 'transformDirection' => $this->transformDirection,
            'observedCount' => count($this->observed),
        ];
    }
}

/** Loop-closure residual record (never silently fixed). */
final class LoopClosureResidual
{
    public function __construct(
        public readonly string $loopId,
        public readonly array $pathQuantityIds,
        public readonly float $residual,
        public readonly float $tolerance,
        public readonly string $status, // WITHIN_TOLERANCE | EXCEEDS_TOLERANCE
    ) {
    }

    public function toArray(): array
    {
        return [
            'loopId' => $this->loopId, 'pathQuantityIds' => $this->pathQuantityIds,
            'residual' => $this->residual, 'tolerance' => $this->tolerance,
            'status' => $this->status,
        ];
    }
}

/** Proximity report: closeness is reported without implying identity (§4). */
final class ProximityReport
{
    public function __construct(
        public readonly bool $close,
        public readonly float $distance,
        public readonly float $tolerance,
        public readonly bool $identical,   // true only for the same quantity ID
        public readonly string $note,
    ) {
    }

    public function toArray(): array
    {
        return [
            'close' => $this->close, 'distance' => $this->distance, 'tolerance' => $this->tolerance,
            'identical' => $this->identical, 'note' => $this->note,
        ];
    }
}

final class SpatiotemporalModel
{
    /** @var array<string,StmQuantity> */
    private array $quantities = [];
    /** @var array<string,LoopClosureResidual> */
    private array $loopClosures = [];
    /** @var array<int,array<string,mixed>> registration log (frame/unit/direction checks) */
    private array $log = [];

    /**
     * §1+§2: register quantity. Frame ID, unit and transform direction are all
     * mandatory; missing any is a registration error, not a default.
     */
    public function registerQuantity(string $quantityId, string $frameId, string $unit, string $transformDirection): array
    {
        if ($quantityId === '' || $frameId === '' || $unit === '' || $transformDirection === '') {
            return ['error' => 'REGISTRATION_INCOMPLETE',
                'recovery' => 'quantity requires id, frame ID, unit and transform direction A←B'];
        }
        if (isset($this->quantities[$quantityId])) {
            return ['error' => 'QUANTITY_ALREADY_REGISTERED'];
        }
        if (!str_contains($transformDirection, '←')) {
            return ['error' => 'TRANSFORM_DIRECTION_MISSING_ARROW',
                'recovery' => 'direction must be of form A←B'];
        }
        $this->quantities[$quantityId] = new StmQuantity($quantityId, $frameId, $unit, $transformDirection);
        $this->log[] = ['op' => 'register', 'quantityId' => $quantityId, 'frameId' => $frameId, 'unit' => $unit];
        return ['quantity' => $this->quantities[$quantityId]->toArray()];
    }

    /** Add an observed sample (kind OBSERVED only — AL-106 owns time sync for ordering). */
    public function addObservation(string $quantityId, float $seq, float $value): array
    {
        $q = $this->quantities[$quantityId] ?? null;
        if (!$q) {
            return ['error' => 'QUANTITY_NOT_REGISTERED'];
        }
        $q->observed[] = ['seq' => $seq, 'value' => $value];
        usort($q->observed, static fn (array $a, array $b) => $a['seq'] <=> $b['seq']);
        return ['sample' => (new StmSample($quantityId, $seq, $value, SampleKind::Observed, 'direct'))->toArray()];
    }

    /**
     * §3: interpolate between two nearest observed samples. Result kind is
     * INTERPOLATED — never reported as an observation. Null outside observed range.
     */
    public function interpolate(string $quantityId, float $seq): array
    {
        $q = $this->quantities[$quantityId] ?? null;
        if (!$q) {
            return ['error' => 'QUANTITY_NOT_REGISTERED'];
        }
        $n = count($q->observed);
        if ($n < 2) {
            return ['error' => 'INSUFFICIENT_OBSERVATIONS',
                'recovery' => 'interpolation needs ≥2 observed samples'];
        }
        $range = $q->observedRange();
        if ($seq < $range[0] || $seq > $range[1]) {
            return ['error' => 'OUTSIDE_OBSERVED_RANGE',
                'recovery' => 'requested position is outside observed support; use extrapolate explicitly (extrapolation ≠ interpolation)'];
        }
        $lo = null;
        $hi = null;
        foreach ($q->observed as $s) {
            if ($s['seq'] <= $seq) {
                $lo = $s;
            }
            if ($s['seq'] >= $seq) {
                $hi = $s;
                break;
            }
        }
        if ($lo === null || $hi === null) {
            return ['error' => 'INTERPOLATION_WINDOW_NOT_FOUND'];
        }
        $value = $lo['seq'] === $hi['seq']
            ? $lo['value']
            : $lo['value'] + ($hi['value'] - $lo['value']) * (($seq - $lo['seq']) / ($hi['seq'] - $lo['seq']));
        $sample = new StmSample($quantityId, $seq, $value, SampleKind::Interpolated, "linear between seq {$lo['seq']} and {$hi['seq']}");
        return ['sample' => $sample->toArray(), 'isObservation' => false];
    }

    /**
     * §3: extrapolate outside the observed range. Result kind is EXTRAPOLATED —
     * explicitly distinct from interpolation; method recorded.
     */
    public function extrapolate(string $quantityId, float $seq): array
    {
        $q = $this->quantities[$quantityId] ?? null;
        if (!$q) {
            return ['error' => 'QUANTITY_NOT_REGISTERED'];
        }
        $range = $q->observedRange();
        if ($range === null || $seq >= $range[0] && $seq <= $range[1]) {
            return ['error' => 'INSIDE_OBSERVED_RANGE',
                'recovery' => 'position is within observed support; use interpolate (extrapolation ≠ interpolation)'];
        }
        $n = count($q->observed);
        if ($seq < $range[0]) {
            $a = $q->observed[0];
            $b = $q->observed[min(1, $n - 1)];
        } else {
            $a = $q->observed[max(0, $n - 2)];
            $b = $q->observed[$n - 1];
        }
        $slope = ($b['seq'] === $a['seq']) ? 0.0 : ($b['value'] - $a['value']) / ($b['seq'] - $a['seq']);
        $value = $b['value'] + $slope * ($seq - $b['seq']);
        $sample = new StmSample($quantityId, $seq, $value, SampleKind::Extrapolated, "linear extrapolation from seq {$a['seq']}..{$b['seq']}");
        return ['sample' => $sample->toArray(), 'isInterpolation' => false];
    }

    /**
     * §2: convert a value between two quantities only when the declared
     * transform direction matches (A←B part of the type).
     */
    public function convertible(string $fromQuantityId, string $toQuantityId): bool
    {
        $from = $this->quantities[$fromQuantityId] ?? null;
        $to = $this->quantities[$toQuantityId] ?? null;
        if (!$from || !$to) {
            return false;
        }
        if ($from->unit !== $to->unit) {
            return false;
        }
        // Direction must declare target←source.
        return $to->transformDirection === ($to->frameId . '←' . $from->frameId);
    }

    /**
     * §4: proximity ≠ identity. Closeness is reported numerically; identity is
     * true only for the same quantity ID (AL-106 owns time sync).
     */
    public function proximity(string $quantityIdA, string $quantityIdB, float $tolerance, ?float $seqA = null, ?float $seqB = null): array
    {
        $a = $this->quantities[$quantityIdA] ?? null;
        $b = $this->quantities[$quantityIdB] ?? null;
        if (!$a || !$b) {
            return ['error' => 'QUANTITY_NOT_REGISTERED'];
        }
        $va = $this->valueAt($quantityIdA, $seqA);
        $vb = $this->valueAt($quantityIdB, $seqB);
        if ($va === null || $vb === null) {
            return ['error' => 'VALUE_UNAVAILABLE', 'recovery' => 'no observed sample available for the requested position'];
        }
        $distance = abs($va - $vb);
        $identical = $quantityIdA === $quantityIdB;
        $report = new ProximityReport(
            close: $distance <= $tolerance,
            distance: $distance,
            tolerance: $tolerance,
            identical: $identical,
            note: $identical
                ? 'same quantity ID: identity holds'
                : 'proximity is not identity: different quantities remain distinct even when values are close (§4)',
        );
        return ['proximity' => $report->toArray()];
    }

    private function valueAt(string $quantityId, ?float $seq): ?float
    {
        $q = $this->quantities[$quantityId] ?? null;
        if (!$q || $q->observed === []) {
            return null;
        }
        if ($seq === null) {
            return $q->observed[count($q->observed) - 1]['value'];
        }
        $best = null;
        $bestDist = PHP_FLOAT_MAX;
        foreach ($q->observed as $s) {
            $d = abs($s['seq'] - $seq);
            if ($d < $bestDist) {
                $bestDist = $d;
                $best = $s['value'];
            }
        }
        return $best;
    }

    /**
     * §5: record a loop-closure residual. Residuals exceeding tolerance are
     * reported, never silently fixed; every record is kept.
     */
    public function recordLoopClosure(string $loopId, array $pathQuantityIds, float $residual, float $tolerance): array
    {
        $status = abs($residual) <= $tolerance ? 'WITHIN_TOLERANCE' : 'EXCEEDS_TOLERANCE';
        $rec = new LoopClosureResidual($loopId, $pathQuantityIds, $residual, $tolerance, $status);
        $this->loopClosures[$loopId] = $rec;
        return ['loopClosure' => $rec->toArray(),
            'note' => $status === 'EXCEEDS_TOLERANCE'
                ? 'residual reported to diagnosis (AL-86); never silently fixed (§5)'
                : 'residual within tolerance; still recorded'];
    }

    public function quantity(string $quantityId): ?StmQuantity
    {
        return $this->quantities[$quantityId] ?? null;
    }

    public function loopClosures(): array
    {
        return array_map(static fn (LoopClosureResidual $r) => $r->toArray(), $this->loopClosures);
    }

    public function invariants(): array
    {
        return [
            'every_quantity_has_frame_id_and_units',
            'transform_direction_is_part_of_type_definition',
            'interpolation_is_not_observation',
            'extrapolation_is_not_interpolation',
            'proximity_is_not_identity',
            'loop_closure_residuals_never_silently_fixed',
            'time_sync_owned_by_AL-106',
        ];
    }

    public function metrics(): array
    {
        return [
            'frame_id/unit completeness rate',
            'transform direction match rate',
            'interpolation error vs held-out observations',
            'extrapolation error growth by horizon',
            'proximity/identity confusion count (target zero)',
            'loop-closure residuals exceeding tolerance (reported, not fixed)',
        ];
    }
}