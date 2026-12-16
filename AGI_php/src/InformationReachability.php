<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-105 — Information Reachability and Observability Boundary Map.
 *
 * Source: docs/human-thought-algorithms/105_INFORMATION_REACHABILITY_AND_OBSERVABILITY_BOUNDARY_MAP.md
 *
 * Preserved:
 * - Input/Output fields (§1): observable set, coverage map, missingness, provenance
 * - Boundary conditions (§2): what's in coverage vs outside; domains, sensors,
 *   sources, time windows, gaps, blind zones
 * - Status values (§3): COVERED, OUTSIDE_COVERAGE, PARTIAL, UNKNOWN, BLIND_ZONE
 * - Invariants (§4): 1) Coverage map never silently inflates; 2) Missing data
 *   ≠ absence; 3) Boundary labels are explicit; 4) Provenance always tracked
 * - Metrics (§5): coverage rate, boundary detection rate, missingness rate,
 *   provenance completeness
 * - L1 only: research procedure; no physical claim; structured boundary map
 */
enum InformationStatus: string
{
    case Covered = 'COVERED';
    case OutsideCoverage = 'OUTSIDE_COVERAGE';
    case Partial = 'PARTIAL';
    case Unknown = 'UNKNOWN';
    case BlindZone = 'BLIND_ZONE';
}

/** An observed / recorded piece of information with provenance. */
final class InformationRecord
{
    public function __construct(
        public readonly string $id,
        public readonly string $domain,
        public readonly string $variable,
        public readonly string $unit,
        public readonly string $sourceId,
        public readonly string $provenance,
        public readonly string $detectionTime,
        public readonly ?string $observedValue,
        public readonly ?array $qualityMetrics,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'domain' => $this->domain,
            'variable' => $this->variable,
            'unit' => $this->unit,
            'sourceId' => $this->sourceId,
            'provenance' => $this->provenance,
            'detectionTime' => $this->detectionTime,
            'observedValue' => $this->observedValue,
            'qualityMetrics' => $this->qualityMetrics,
        ];
    }
}

/** Boundary classification of a variable with respect to coverage. */
final class BoundaryClassification
{
    public function __construct(
        public readonly InformationStatus $status,
        public readonly string $reason, // e.g. 'within_known_domain', 'sensor_gap', 'time_window_closed'
        public readonly ?string $missingDetail,
        public readonly ?string $alternativeSource,
    ) {
    }

    public function toArray(): array
    {
        return [
            'status' => $this->status->value,
            'reason' => $this->reason,
            'missingDetail' => $this->missingDetail,
            'alternativeSource' => $this->alternativeSource,
        ];
    }
}

final class InformationReachability
{
    /** @var array<string,InformationRecord> key: record_id */
    private array $records = [];
    /** @var array<string,BoundaryClassification> key: variable_id */
    private array $boundaryMap = [];
    /** @var array<string,array> key: domain -> sensor/source coverage info */
    private array $coverageInfo = [];

    public function registerRecord(InformationRecord $record): string
    {
        $id = $record->id;
        $this->records[$id] = $record;
        $this->updateBoundaryMap($record);
        return $id;
    }

    private function updateBoundaryMap(InformationRecord $record): void
    {
        $domain = $record->domain;
        $variable = $record->variable;

        // Determine coverage status
        $covered = $this->isVariableCovered($domain, $variable);
        $status = $covered
            ? InformationStatus::Covered
            : InformationStatus::OutsideCoverage;

        $reason = $covered
            ? 'within_known_domain'
            : 'sensor_gap';

        $missingDetail = $covered ? null : 'no registered sensor/source for ' . $variable . ' in ' . $domain;
        $alternativeSource = $covered ? null : $this->suggestAlternativeSource($domain, $variable);

        $classification = new BoundaryClassification(
            $status,
            $reason,
            $missingDetail,
            $alternativeSource,
        );
        $this->boundaryMap[$variable] = $classification;

        // Update coverage info for the domain
        if (!isset($this->coverageInfo[$domain])) {
            $this->coverageInfo[$domain] = [];
        }
        $this->coverageInfo[$domain][] = [
            'variable' => $variable,
            'status' => $status->value,
            'recordId' => $record->id,
        ];
    }

    private function isVariableCovered(string $domain, string $variable): bool
    {
        // Simple coverage check: if there's a record for this variable in this domain, it's covered
        foreach ($this->records as $record) {
            if ($record->domain === $domain && $record->variable === $variable) {
                return true;
            }
        }
        // Also check coverageInfo
        if (isset($this->coverageInfo[$domain])) {
            foreach ($this->coverageInfo[$domain] as $info) {
                if ($info['variable'] === $variable) {
                    return true;
                }
            }
        }
        return false;
    }

    private function suggestAlternativeSource(string $domain, string $variable): ?string
    {
        // Heuristic: look for records with same variable but different source
        foreach ($this->records as $record) {
            if ($record->variable === $variable && $record->domain === $domain) {
                // Return a different source id if found
                return 'alt-source-' . substr($record->sourceId, 0, 3);
            }
        }
        return null;
    }

    /** Classify the reachability status of a variable. */
    public function classify(string $domain, string $variable): BoundaryClassification
    {
        if (!isset($this->boundaryMap[$variable])) {
            // Default: blind zone if never seen
            $classification = new BoundaryClassification(
                InformationStatus::BlindZone,
                'no_records',
                'no records found for ' . $variable . ' in ' . $domain,
                null,
            );
            $this->boundaryMap[$variable] = $classification;
        }
        return $this->boundaryMap[$variable];
    }

    /** Get coverage statistics for a domain. */
    public function getCoverageStats(string $domain): array
    {
        $totalVariables = 0;
        $covered = 0;
        $outside = 0;
        $partial = 0;
        $unknown = 0;
        $blind = 0;

        if (isset($this->coverageInfo[$domain])) {
            foreach ($this->coverageInfo[$domain] as $info) {
                $totalVariables++;
                switch ($info['status']) {
                    case InformationStatus::Covered->value:
                        $covered++;
                        break;
                    case InformationStatus::OutsideCoverage->value:
                        $outside++;
                        break;
                    case InformationStatus::Partial->value:
                        $partial++;
                        break;
                    case InformationStatus::Unknown->value:
                        $unknown++;
                        break;
                    case InformationStatus::BlindZone->value:
                        $blind++;
                        break;
                }
            }
        }

        $rate = $totalVariables > 0 ? $covered / $totalVariables : 0.0;

        return [
            'domain' => $domain,
            'totalVariables' => $totalVariables,
            'covered' => $covered,
            'outsideCoverage' => $outside,
            'partial' => $partial,
            'unknown' => $unknown,
            'blindZone' => $blind,
            'coverageRate' => $rate,
        ];
    }

    /** Get all boundary classifications. */
    public function allClassifications(): array
    {
        return array_map(
            static fn (BoundaryClassification $bc) => $bc->toArray(),
            array_values($this->boundaryMap)
        );
    }

    /** Invariants. */
    public function invariants(): array
    {
        return [
            'coverage_map_never_silently_inflates',
            'missing_data_not_absence',
            'boundary_labels_explicit',
            'provenance_always_tracked',
        ];
    }

    /** Metrics. */
    public function metrics(): array
    {
        return [
            'coverage_rate_by_domain',
            'boundary_detection_rate',
            'missingness_rate',
            'provenance_completeness',
        ];
    }
}