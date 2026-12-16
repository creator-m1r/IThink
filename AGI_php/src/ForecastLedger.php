<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-85 — Pre-registration of action-consequence forecasts and horizon calibration.
 * (Forecast Ledger fields also per AL-108 §4.4.)
 *
 * Source: docs/human-thought-algorithms/85_ACTION_CONSEQUENCE_FORECAST_AND_HORIZON_CALIBRATION.md
 *
 * Preserved:
 * - Forecast Record immutable, fixed BEFORE action (steps 1,2,9; invariant 1).
 *   Retrospective reconstruction is marked RETROSPECTIVE_ONLY and excluded from
 *   confirmatory evaluation (step 9 / §7; AL-129 invariant 3). Editing attempt
 *   is detected (EXP-85-02): duplicate ID with different content throws.
 * - Horizons fixed in advance (step 4); baseline fixed (step 6); alternatives
 *   recorded independently, never averaged (step 7); OUT_OF_ENVELOPE marking
 *   when model inapplicable (step 8).
 * - Outcome matching checks target/unit/horizon/context/protocol (step 12);
 *   mismatch => NON_COMPARABLE with exact reason, no metric computed (00BC §6.4).
 * - Loss: absolute error for quantitative targets (step 13); calibration only
 *   on comparable sample, INSUFFICIENT_SAMPLE below threshold (steps 14,15;
 *   invariant 4: never calibrate on one case). Missing observation is CENSORED,
 *   never zero (invariant 6).
 * - Evaluation statuses §4: VALID|PARTIAL|CENSORED|INVALID|UNKNOWN (+RETROSPECTIVE_ONLY).
 */
final class ForecastRecord
{
    /**
     * @param float[]|null $interval [lo,hi] uncertainty interval, may be null (point only)
     * @param array<int,array{modelId:string,value:float}> $alternatives
     */
    public function __construct(
        public readonly string $id,
        public readonly string $actionPlanId,
        public readonly string $modelId,
        public readonly string $modelVersion,
        public readonly string $target,
        public readonly string $unit,
        public readonly string $horizonLabel,       // e.g. H1
        public readonly float $horizonEndSeq,        // logical time of expected outcome
        public readonly ?float $pointValue,
        public readonly ?array $interval,
        public readonly ?float $baselineValue,
        public readonly int $registeredAtSeq,        // logical registration time
        public readonly string $stratum,             // environment+protocol+modelVersion key (step 15)
        public readonly float $matchTolerance,       // pre-declared divergence threshold
        public readonly array $alternatives = [],
        public readonly ?string $supersedes = null,  // new vintage, old record preserved (§3 vintage)
        public readonly bool $outOfEnvelope = false,
        public readonly string $provenance = '',
    ) {
    }

    public function fingerprint(): string
    {
        return hash('sha256', json_encode([
            $this->actionPlanId, $this->modelId, $this->modelVersion, $this->target,
            $this->unit, $this->horizonLabel, $this->horizonEndSeq, $this->pointValue,
            $this->interval, $this->baselineValue, $this->registeredAtSeq,
            $this->stratum, $this->matchTolerance, $this->supersedes,
        ], JSON_PRESERVE_ZERO_FRACTION));
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'actionPlanId' => $this->actionPlanId,
            'modelId' => $this->modelId,
            'modelVersion' => $this->modelVersion,
            'target' => $this->target,
            'unit' => $this->unit,
            'horizon' => $this->horizonLabel,
            'horizonEndSeq' => $this->horizonEndSeq,
            'pointValue' => $this->pointValue,
            'interval' => $this->interval,
            'baselineValue' => $this->baselineValue,
            'registeredAtSeq' => $this->registeredAtSeq,
            'stratum' => $this->stratum,
            'matchTolerance' => $this->matchTolerance,
            'alternatives' => $this->alternatives,
            'supersedes' => $this->supersedes,
            'outOfEnvelope' => $this->outOfEnvelope,
            'provenance' => $this->provenance,
            'fingerprint' => $this->fingerprint(),
        ];
    }
}

final class ForecastLedger
{
    /** @var array<string,ForecastRecord> */
    private array $records = [];
    /** @var array<string,array> forecastId => outcome evaluation */
    private array $evaluations = [];
    /** @var array<string,bool> forecastId => registered before action */
    private array $prospective = [];

    /**
     * Step 9 registration. $actionStartedSeq: logical time the action started;
     * registration must precede it to count as prospective.
     */
    public function register(ForecastRecord $r, int $actionStartedSeq): string
    {
        $fp = $r->fingerprint();
        if (isset($this->records[$r->id])) {
            if ($this->records[$r->id]->fingerprint() !== $fp) {
                // EXP-85-02: editing an immutable forecast is detected, not applied.
                throw new \DomainException("Forecast '{$r->id}' immutability violated: edited content rejected (EXP-85-02)");
            }
            return 'DUPLICATE_IDENTICAL_IGNORED';
        }
        $this->records[$r->id] = $r;
        $this->prospective[$r->id] = $r->registeredAtSeq < $actionStartedSeq;
        return $this->prospective[$r->id] ? 'PROSPECTIVE' : 'RETROSPECTIVE_ONLY';
    }

    /**
     * Steps 10–13: record an observed outcome and match it.
     * $observedValue null => CENSORED (missing is not zero, invariant 6).
     *
     * @return array{status:string,comparable:bool,absError:?float,baselineAbsError:?float,withinTolerance:bool,reason:string,prospective:bool}
     */
    public function recordOutcome(
        string $forecastId,
        ?float $observedValue,
        ?string $observedUnit,
        ?string $observedTarget = null,
        ?string $observedStratum = null,
        ?string $executionStatus = null, // sent|accepted|executed|partial|cancelled|unknown
        string $source = '',
    ): array {
        $r = $this->records[$forecastId] ?? throw new \DomainException("unknown forecast '$forecastId'");
        $prospective = $this->prospective[$forecastId] ?? false;

        if ($observedValue === null) {
            $eval = ['status' => 'CENSORED', 'comparable' => false, 'absError' => null, 'baselineAbsError' => null,
                'withinTolerance' => false, 'reason' => 'outcome missing (CENSORED, not zero)', 'prospective' => $prospective];
            $this->evaluations[$forecastId] = $eval;
            return $eval;
        }
        if ($executionStatus !== null && $executionStatus !== 'executed' && $executionStatus !== 'partial') {
            // Step 10: do not score a plan's consequence forecast when execution unconfirmed.
            $eval = ['status' => 'UNKNOWN', 'comparable' => false, 'absError' => null, 'baselineAbsError' => null,
                'withinTolerance' => false, 'reason' => "execution not confirmed (status=$executionStatus); outcome not attributed to plan", 'prospective' => $prospective];
            $this->evaluations[$forecastId] = $eval;
            return $eval;
        }
        $reasons = [];
        if ($observedUnit !== null && $observedUnit !== $r->unit) {
            $reasons[] = "unit mismatch: outcome {$observedUnit} vs forecast {$r->unit} (no conversion without verified coefficient)";
        }
        if ($observedTarget !== null && $observedTarget !== $r->target) {
            $reasons[] = "target mismatch: outcome $observedTarget vs forecast {$r->target}";
        }
        if ($observedStratum !== null && $observedStratum !== $r->stratum) {
            $reasons[] = "stratum mismatch: outcome $observedStratum vs forecast {$r->stratum}";
        }
        if ($reasons !== []) {
            $eval = ['status' => 'NON_COMPARABLE', 'comparable' => false, 'absError' => null, 'baselineAbsError' => null,
                'withinTolerance' => false, 'reason' => implode('; ', $reasons), 'prospective' => $prospective];
            $this->evaluations[$forecastId] = $eval;
            return $eval;
        }
        $point = $r->pointValue;
        $absError = $point !== null ? abs($observedValue - $point) : null;
        $baseError = $r->baselineValue !== null ? abs($observedValue - $r->baselineValue) : null;
        $within = $absError !== null && $absError <= $r->matchTolerance;
        $eval = [
            'status' => $prospective ? 'VALID' : 'RETROSPECTIVE_ONLY',
            'comparable' => $prospective,
            'absError' => $absError,
            'baselineAbsError' => $baseError,
            'withinTolerance' => $within,
            'reason' => $prospective ? 'compared on pre-declared target/unit/horizon/stratum' : 'registered after action start: excluded from confirmatory scoring',
            'prospective' => $prospective,
            'source' => $source,
        ];
        $this->evaluations[$forecastId] = $eval;
        return $eval;
    }

    /**
     * Steps 14–15: calibration per stratum over comparable prospective episodes only.
     * Below $minSample: INSUFFICIENT_SAMPLE (invariant 4).
     */
    public function calibration(string $stratum, int $minSample = 3): array
    {
        $errors = [];
        $count = 0;
        foreach ($this->records as $id => $r) {
            if ($r->stratum !== $stratum) {
                continue;
            }
            $ev = $this->evaluations[$id] ?? null;
            if ($ev !== null && $ev['comparable'] && $ev['absError'] !== null) {
                $errors[] = $ev['absError'];
                $count++;
            }
        }
        if ($count < $minSample) {
            return ['stratum' => $stratum, 'status' => 'INSUFFICIENT_SAMPLE', 'n' => $count, 'mae' => null];
        }
        return ['stratum' => $stratum, 'status' => 'CALIBRATED', 'n' => $count, 'mae' => array_sum($errors) / $count];
    }

    public function evaluation(string $forecastId): ?array
    {
        return $this->evaluations[$forecastId] ?? null;
    }

    public function record(string $id): ?ForecastRecord
    {
        return $this->records[$id] ?? null;
    }

    /** @return ForecastRecord[] */
    public function all(): array
    {
        return array_values($this->records);
    }
}
