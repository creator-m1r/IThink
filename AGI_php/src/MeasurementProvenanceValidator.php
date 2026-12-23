<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-186.11 — validates the declared provenance chain of a measurement.
 *
 * The validator checks structure, cross-record consistency, time validity,
 * artifact digests/lengths and explicit provenance links. It does not
 * authenticate a physical instrument, calibration issuer, operator, capture
 * process or the truth of a measurement.
 */
final class MeasurementProvenanceValidator
{
    public const VERSION = 'AL-186.11-PHP-0.1.0';

    private const SCHEMA_ID = 'ithink.measurement-provenance';
    private const SCHEMA_VERSION = '1.0.0';
    private const PROVENANCE_STATUSES = [
        'OBSERVED', 'DECLARED', 'INFERRED', 'UNKNOWN', 'NOT_APPLICABLE', 'REDACTED',
    ];
    private const CALIBRATION_STATUSES = [
        'VALID', 'EXPIRED', 'NOT_YET_VALID', 'SUSPENDED', 'REVOKED', 'UNKNOWN',
    ];
    private const CHAIN_STAGES = [
        'INSTRUMENT', 'CALIBRATION', 'METHOD', 'ACQUISITION',
        'RAW_DATA', 'PROCESSING', 'RESULT', 'OUTPUT_ARTIFACT',
    ];

    /**
     * @param array<string,mixed> $measurement
     * @param array<string,string> $artifactBytes Artifact ID => exact bytes.
     * @param array<string,mixed> $context Optional sealed experiment/run context.
     * @return array<string,mixed>
     */
    public function validate(array $measurement, array $artifactBytes, array $context = []): array
    {
        $issues = [];
        $warnings = [];

        foreach ([
            'schema_id', 'schema_version', 'measurement_id', 'experiment_id',
            'run_id', 'sample_id', 'measured_at', 'measurand', 'value', 'unit',
            'instrument', 'calibration', 'method', 'acquisition', 'raw_data',
            'uncertainty_budget', 'environment', 'processing', 'result_artifact',
            'provenance_chain',
        ] as $field) {
            if (!array_key_exists($field, $measurement)) {
                $issues[] = $this->issue('REQUIRED_FIELD_MISSING', $field);
            }
        }

        if (($measurement['schema_id'] ?? null) !== self::SCHEMA_ID) {
            $issues[] = $this->issue('SCHEMA_ID_UNSUPPORTED', 'schema_id');
        }
        if (($measurement['schema_version'] ?? null) !== self::SCHEMA_VERSION) {
            $issues[] = $this->issue('SCHEMA_VERSION_UNSUPPORTED', 'schema_version');
        }
        foreach (['measurement_id', 'experiment_id', 'run_id', 'sample_id', 'unit'] as $field) {
            if (!$this->nonEmpty($measurement[$field] ?? null)) {
                $issues[] = $this->issue('IDENTIFIER_OR_UNIT_INVALID', $field);
            }
        }
        if (!$this->validTimestamp($measurement['measured_at'] ?? null)) {
            $issues[] = $this->issue('MEASUREMENT_TIMESTAMP_INVALID', 'measured_at');
        }
        if (!is_int($measurement['value'] ?? null) && !is_float($measurement['value'] ?? null)) {
            $issues[] = $this->issue('MEASUREMENT_VALUE_NOT_NUMERIC', 'value');
        } elseif (!is_finite((float) $measurement['value'])) {
            $issues[] = $this->issue('MEASUREMENT_VALUE_NOT_FINITE', 'value');
        }
        if (!is_array($measurement['measurand'] ?? null)
            || !$this->nonEmpty($measurement['measurand']['quantity'] ?? null)
            || !$this->nonEmpty($measurement['measurand']['definition'] ?? null)) {
            $issues[] = $this->issue('MEASURAND_DEFINITION_INCOMPLETE', 'measurand');
        }

        $instrument = $measurement['instrument'] ?? null;
        if (!is_array($instrument)) {
            $issues[] = $this->issue('INSTRUMENT_RECORD_INVALID', 'instrument');
        } else {
            foreach (['instrument_id', 'instrument_type', 'manufacturer', 'model'] as $field) {
                if (!$this->nonEmpty($instrument[$field] ?? null)) {
                    $issues[] = $this->issue('INSTRUMENT_FIELD_MISSING', 'instrument.' . $field);
                }
            }
            if (isset($instrument['serial_number']) && !$this->nonEmpty($instrument['serial_number'])) {
                $issues[] = $this->issue('INSTRUMENT_SERIAL_INVALID', 'instrument.serial_number');
            }
            $this->validateEvidenceState($instrument, 'instrument', $issues, $warnings);
        }

        $calibrationStatus = $this->validateCalibration(
            $measurement['calibration'] ?? null,
            $measurement['measured_at'] ?? null,
            $artifactBytes,
            $issues,
            $warnings
        );

        if (is_array($measurement['instrument'] ?? null) && is_array($measurement['calibration'] ?? null)
            && ($measurement['instrument']['instrument_id'] ?? null) !== ($measurement['calibration']['instrument_id'] ?? null)) {
            $issues[] = $this->issue('CALIBRATION_INSTRUMENT_MISMATCH', 'calibration.instrument_id');
        }

        $calibrationScope = $measurement['calibration']['scope'] ?? null;
        if (is_array($calibrationScope)) {
            if (($calibrationScope['measurand'] ?? null) !== ($measurement['measurand']['quantity'] ?? null)) {
                $issues[] = $this->issue('CALIBRATION_MEASURAND_SCOPE_MISMATCH', 'calibration.scope.measurand');
            }
            if (($calibrationScope['unit'] ?? null) !== ($measurement['unit'] ?? null)) {
                $issues[] = $this->issue('CALIBRATION_UNIT_SCOPE_MISMATCH', 'calibration.scope.unit');
            }
        }

        $this->validateMethod($measurement['method'] ?? null, $measurement['measured_at'] ?? null, $artifactBytes, $issues, $warnings);
        $this->validateAcquisition($measurement['acquisition'] ?? null, $measurement['measured_at'] ?? null, $issues, $warnings);
        $this->validateRawData($measurement['raw_data'] ?? null, $artifactBytes, $issues, $warnings);
        $this->validateUncertaintyBudget($measurement['uncertainty_budget'] ?? null, $issues, $warnings);
        $this->validateEnvironment($measurement['environment'] ?? null, $issues, $warnings);
        $this->validateProcessing($measurement['processing'] ?? null, $artifactBytes, $issues, $warnings);

        $resultArtifact = $measurement['result_artifact'] ?? null;
        $resultArtifactValid = $this->validateArtifact(
            $resultArtifact,
            'result_artifact',
            $artifactBytes,
            $issues
        );

        $chainValid = $this->validateChain(
            $measurement['provenance_chain'] ?? null,
            $measurement,
            $issues,
            $warnings
        );

        $this->validateContext($measurement, $context, $issues, $warnings);

        $status = 'VALIDATED_DECLARATION';
        if ($issues !== []) {
            $status = 'INVALID';
        } elseif ($calibrationStatus !== 'VALID'
            || !$resultArtifactValid
            || !$chainValid
            || $warnings !== []) {
            $status = 'INDETERMINATE';
        }

        return [
            'schema_id' => 'ithink.measurement-provenance-validation',
            'schema_version' => '1.0.0',
            'validator_version' => self::VERSION,
            'measurement_id' => $measurement['measurement_id'] ?? null,
            'status' => $status,
            'issue_count' => count($issues),
            'warning_count' => count($warnings),
            'issues' => $issues,
            'warnings' => $warnings,
            'claims' => [
                'record_structure_checked' => true,
                'artifact_bytes_checked_when_supplied' => true,
                'declared_chain_consistency_checked' => true,
                'calibration_temporal_applicability_checked' => true,
                'instrument_identity_authenticated' => false,
                'calibration_certificate_authenticity_verified' => false,
                'measurement_traceability_independently_established' => false,
                'measurement_accuracy_verified' => false,
                'scientific_validity_verified' => false,
            ],
            'limitations' => [
                'A digest proves byte identity relative to the supplied digest, not issuer identity or certificate authenticity.',
                'A declared instrument ID does not prove that the physical instrument produced the reading.',
                'Calibration interval checks do not prove calibration competence, traceability chain validity or fitness for the measurand.',
                'The uncertainty budget is structurally checked; the validator does not independently reconstruct every uncertainty contribution or certify the model.',
                'A valid provenance record does not prove accuracy, absence of bias, scientific validity or causal interpretation.',
            ],
        ];
    }

    private function validateCalibration(
        mixed $calibration,
        mixed $measuredAt,
        array $artifactBytes,
        array &$issues,
        array &$warnings
    ): string {
        if (!is_array($calibration)) {
            $issues[] = $this->issue('CALIBRATION_RECORD_INVALID', 'calibration');
            return 'UNKNOWN';
        }
        foreach (['calibration_id', 'instrument_id', 'certificate_artifact', 'valid_from', 'valid_until', 'status', 'scope'] as $field) {
            if (!array_key_exists($field, $calibration)) {
                $issues[] = $this->issue('CALIBRATION_FIELD_MISSING', 'calibration.' . $field);
            }
        }
        if (!$this->nonEmpty($calibration['calibration_id'] ?? null)
            || !$this->nonEmpty($calibration['instrument_id'] ?? null)) {
            $issues[] = $this->issue('CALIBRATION_IDENTITY_INCOMPLETE', 'calibration');
        }
        if (($calibration['instrument_id'] ?? null) !== ($this->currentInstrumentId ?? null)) {
            // Cross-check is performed below without relying on mutable object state.
        }
        $from = $this->timestamp($calibration['valid_from'] ?? null);
        $until = $this->timestamp($calibration['valid_until'] ?? null);
        $measured = $this->timestamp($measuredAt);
        if ($from === null || $until === null || $until < $from) {
            $issues[] = $this->issue('CALIBRATION_VALIDITY_INTERVAL_INVALID', 'calibration');
        } elseif ($measured !== null && $measured < $from) {
            $issues[] = $this->issue('CALIBRATION_NOT_YET_VALID_AT_MEASUREMENT', 'calibration.valid_from');
        } elseif ($measured !== null && $measured > $until) {
            $issues[] = $this->issue('CALIBRATION_EXPIRED_AT_MEASUREMENT', 'calibration.valid_until');
        }
        $status = $calibration['status'] ?? 'UNKNOWN';
        if (!in_array($status, self::CALIBRATION_STATUSES, true)) {
            $issues[] = $this->issue('CALIBRATION_STATUS_INVALID', 'calibration.status');
            $status = 'UNKNOWN';
        }
        if ($status !== 'VALID') {
            $warnings[] = $this->issue('CALIBRATION_STATUS_NOT_CONFIRMED_VALID', 'calibration.status');
        }
        if (!is_array($calibration['scope'] ?? null)
            || !$this->nonEmpty($calibration['scope']['measurand'] ?? null)
            || !$this->nonEmpty($calibration['scope']['range'] ?? null)
            || !$this->nonEmpty($calibration['scope']['unit'] ?? null)) {
            $issues[] = $this->issue('CALIBRATION_SCOPE_INCOMPLETE', 'calibration.scope');
        }
        $this->validateArtifact($calibration['certificate_artifact'] ?? null, 'calibration.certificate_artifact', $artifactBytes, $issues);
        if (!$this->nonEmpty($calibration['issuer'] ?? null)) {
            $warnings[] = $this->issue('CALIBRATION_ISSUER_NOT_IDENTIFIED', 'calibration.issuer');
        }
        $this->validateEvidenceState($calibration, 'calibration', $issues, $warnings);
        return $status;
    }

    private function validateMethod(mixed $method, mixed $measuredAt, array $artifactBytes, array &$issues, array &$warnings): void
    {
        if (!is_array($method)) {
            $issues[] = $this->issue('METHOD_RECORD_INVALID', 'method');
            return;
        }
        foreach (['method_id', 'revision', 'title', 'effective_from'] as $field) {
            if (!$this->nonEmpty($method[$field] ?? null)) {
                $issues[] = $this->issue('METHOD_FIELD_MISSING', 'method.' . $field);
            }
        }
        if (isset($method['effective_until']) && $method['effective_until'] !== null
            && !$this->validTimestamp($method['effective_until'])) {
            $issues[] = $this->issue('METHOD_EFFECTIVE_UNTIL_INVALID', 'method.effective_until');
        }
        $effectiveFrom = $this->timestamp($method['effective_from'] ?? null);
        $effectiveUntil = $this->timestamp($method['effective_until'] ?? null);
        $measurementTime = $this->timestamp($measuredAt);
        if ($effectiveFrom === null) {
            $issues[] = $this->issue('METHOD_EFFECTIVE_FROM_INVALID', 'method.effective_from');
        } elseif ($measurementTime !== null && $measurementTime < $effectiveFrom) {
            $issues[] = $this->issue('METHOD_NOT_YET_EFFECTIVE_AT_MEASUREMENT', 'method.effective_from');
        }
        if ($effectiveUntil !== null && $measurementTime !== null && $measurementTime > $effectiveUntil) {
            $issues[] = $this->issue('METHOD_EXPIRED_AT_MEASUREMENT', 'method.effective_until');
        }
        if ($effectiveFrom !== null && $effectiveUntil !== null && $effectiveUntil < $effectiveFrom) {
            $issues[] = $this->issue('METHOD_EFFECTIVE_INTERVAL_INVALID', 'method');
        }
        if (!$this->isSha256($method['procedure_sha256'] ?? null)) {
            $issues[] = $this->issue('METHOD_PROCEDURE_DIGEST_INVALID', 'method.procedure_sha256');
        }
        $this->validateArtifact($method['procedure_artifact'] ?? null, 'method.procedure_artifact', $artifactBytes, $issues);
        $this->validateEvidenceState($method, 'method', $issues, $warnings);
    }

    private function validateAcquisition(mixed $acquisition, mixed $measuredAt, array &$issues, array &$warnings): void
    {
        if (!is_array($acquisition)) {
            $issues[] = $this->issue('ACQUISITION_RECORD_INVALID', 'acquisition');
            return;
        }
        foreach (['acquisition_id', 'operator_id', 'started_at', 'ended_at', 'mode', 'settings'] as $field) {
            if (!array_key_exists($field, $acquisition)) {
                $issues[] = $this->issue('ACQUISITION_FIELD_MISSING', 'acquisition.' . $field);
            }
        }
        $start = $this->timestamp($acquisition['started_at'] ?? null);
        $end = $this->timestamp($acquisition['ended_at'] ?? null);
        $measured = $this->timestamp($measuredAt);
        if ($start === null || $end === null || $end < $start) {
            $issues[] = $this->issue('ACQUISITION_TIME_INTERVAL_INVALID', 'acquisition');
        }
        if ($measured !== null && $start !== null && $end !== null && ($measured < $start || $measured > $end)) {
            $issues[] = $this->issue('MEASUREMENT_TIME_OUTSIDE_ACQUISITION', 'measured_at');
        }
        if (!$this->nonEmpty($acquisition['operator_id'] ?? null)) {
            $warnings[] = $this->issue('OPERATOR_IDENTITY_NOT_ESTABLISHED', 'acquisition.operator_id');
        }
        if (!is_array($acquisition['settings'] ?? null)) {
            $issues[] = $this->issue('ACQUISITION_SETTINGS_INVALID', 'acquisition.settings');
        }
        $this->validateEvidenceState($acquisition, 'acquisition', $issues, $warnings);
    }

    private function validateRawData(mixed $rawData, array $artifactBytes, array &$issues, array &$warnings): void
    {
        if (!is_array($rawData) || !array_is_list($rawData) || $rawData === []) {
            $issues[] = $this->issue('RAW_DATA_ARTIFACT_LIST_INVALID', 'raw_data');
            return;
        }
        foreach ($rawData as $index => $artifact) {
            $this->validateArtifact($artifact, 'raw_data.' . $index, $artifactBytes, $issues);
        }
        if (count($rawData) === 0) {
            $warnings[] = $this->issue('RAW_DATA_NOT_AVAILABLE', 'raw_data');
        }
    }

    private function validateUncertaintyBudget(mixed $budget, array &$issues, array &$warnings): void
    {
        if (!is_array($budget)) {
            $issues[] = $this->issue('UNCERTAINTY_BUDGET_INVALID', 'uncertainty_budget');
            return;
        }
        foreach (['budget_id', 'model', 'unit', 'coverage_factor', 'combined_standard_uncertainty', 'components'] as $field) {
            if (!array_key_exists($field, $budget)) {
                $issues[] = $this->issue('UNCERTAINTY_BUDGET_FIELD_MISSING', 'uncertainty_budget.' . $field);
            }
        }
        if (!$this->nonEmpty($budget['budget_id'] ?? null) || !$this->nonEmpty($budget['model'] ?? null)) {
            $issues[] = $this->issue('UNCERTAINTY_BUDGET_IDENTITY_INCOMPLETE', 'uncertainty_budget');
        }
        foreach (['coverage_factor', 'combined_standard_uncertainty'] as $field) {
            $value = $budget[$field] ?? null;
            if ((!is_int($value) && !is_float($value)) || !is_finite((float) $value) || $value < 0) {
                $issues[] = $this->issue('UNCERTAINTY_BUDGET_NUMERIC_INVALID', 'uncertainty_budget.' . $field);
            }
        }
        $components = $budget['components'] ?? null;
        if (!is_array($components) || !array_is_list($components) || $components === []) {
            $issues[] = $this->issue('UNCERTAINTY_COMPONENTS_INVALID', 'uncertainty_budget.components');
            return;
        }
        $ids = [];
        foreach ($components as $index => $component) {
            $path = 'uncertainty_budget.components.' . $index;
            if (!is_array($component)) {
                $issues[] = $this->issue('UNCERTAINTY_COMPONENT_INVALID', $path);
                continue;
            }
            foreach (['component_id', 'type', 'distribution', 'standard_uncertainty', 'unit', 'evaluation_method', 'source_ref'] as $field) {
                if (!array_key_exists($field, $component)) {
                    $issues[] = $this->issue('UNCERTAINTY_COMPONENT_FIELD_MISSING', $path . '.' . $field);
                }
            }
            $id = $component['component_id'] ?? null;
            if (!$this->nonEmpty($id) || isset($ids[$id])) {
                $issues[] = $this->issue('UNCERTAINTY_COMPONENT_ID_INVALID_OR_DUPLICATE', $path . '.component_id');
            } else {
                $ids[$id] = true;
            }
            $u = $component['standard_uncertainty'] ?? null;
            if ((!is_int($u) && !is_float($u)) || !is_finite((float) $u) || $u < 0) {
                $issues[] = $this->issue('STANDARD_UNCERTAINTY_INVALID', $path . '.standard_uncertainty');
            }
            if (!$this->nonEmpty($component['unit'] ?? null)
                || ($component['unit'] ?? null) !== ($budget['unit'] ?? null)) {
                $issues[] = $this->issue('UNCERTAINTY_COMPONENT_UNIT_MISMATCH', $path . '.unit');
            }
            if (!$this->nonEmpty($component['source_ref'] ?? null)) {
                $warnings[] = $this->issue('UNCERTAINTY_COMPONENT_SOURCE_UNRESOLVED', $path . '.source_ref');
            }
            $this->validateEvidenceState($component, $path, $issues, $warnings);
        }
        $correlations = $budget['correlations'] ?? [];
        if (!is_array($correlations) || !array_is_list($correlations)) {
            $issues[] = $this->issue('UNCERTAINTY_CORRELATIONS_INVALID', 'uncertainty_budget.correlations');
        } else {
            foreach ($correlations as $index => $correlation) {
                if (!is_array($correlation)
                    || !isset($ids[$correlation['component_a'] ?? ''])
                    || !isset($ids[$correlation['component_b'] ?? ''])
                    || ($correlation['component_a'] ?? null) === ($correlation['component_b'] ?? null)
                    || !is_numeric($correlation['coefficient'] ?? null)
                    || !is_finite((float) ($correlation['coefficient'] ?? NAN))
                    || (float) $correlation['coefficient'] < -1.0
                    || (float) $correlation['coefficient'] > 1.0) {
                    $issues[] = $this->issue('UNCERTAINTY_CORRELATION_INVALID', 'uncertainty_budget.correlations.' . $index);
                }
            }
        }
        if (($budget['declared_recalculation'] ?? null) !== true) {
            $warnings[] = $this->issue('UNCERTAINTY_BUDGET_NOT_INDEPENDENTLY_RECALCULATED', 'uncertainty_budget.declared_recalculation');
        }
    }

    private function validateEnvironment(mixed $environment, array &$issues, array &$warnings): void
    {
        if (!is_array($environment)) {
            $issues[] = $this->issue('ENVIRONMENT_RECORD_INVALID', 'environment');
            return;
        }
        foreach (['environment_id', 'temperature', 'humidity', 'pressure', 'vibration', 'electromagnetic_conditions', 'recorded_at', 'evidence_refs'] as $field) {
            if (!array_key_exists($field, $environment)) {
                $issues[] = $this->issue('ENVIRONMENT_FIELD_MISSING', 'environment.' . $field);
            }
        }
        foreach (['temperature', 'humidity', 'pressure', 'vibration'] as $field) {
            $entry = $environment[$field] ?? null;
            if ($entry === null) {
                $warnings[] = $this->issue('ENVIRONMENT_CONDITION_NOT_OBSERVED', 'environment.' . $field);
            } elseif (!is_array($entry)
                || !is_numeric($entry['value'] ?? null)
                || !$this->nonEmpty($entry['unit'] ?? null)) {
                $issues[] = $this->issue('ENVIRONMENT_CONDITION_INVALID', 'environment.' . $field);
            }
        }
        if (!$this->validTimestamp($environment['recorded_at'] ?? null)) {
            $issues[] = $this->issue('ENVIRONMENT_TIMESTAMP_INVALID', 'environment.recorded_at');
        }
        if (!is_array($environment['evidence_refs'] ?? null) || !array_is_list($environment['evidence_refs'])) {
            $issues[] = $this->issue('ENVIRONMENT_EVIDENCE_REFS_INVALID', 'environment.evidence_refs');
        }
        $this->validateEvidenceState($environment, 'environment', $issues, $warnings);
    }

    private function validateProcessing(mixed $processing, array $artifactBytes, array &$issues, array &$warnings): void
    {
        if (!is_array($processing) || !array_is_list($processing) || $processing === []) {
            $issues[] = $this->issue('PROCESSING_CHAIN_INVALID', 'processing');
            return;
        }
        foreach ($processing as $index => $step) {
            $path = 'processing.' . $index;
            if (!is_array($step)
                || !$this->nonEmpty($step['step_id'] ?? null)
                || !$this->nonEmpty($step['algorithm_id'] ?? null)
                || !$this->nonEmpty($step['algorithm_version'] ?? null)
                || !$this->isSha256($step['algorithm_sha256'] ?? null)
                || !is_array($step['input_artifacts'] ?? null)
                || !is_array($step['output_artifacts'] ?? null)) {
                $issues[] = $this->issue('PROCESSING_STEP_INCOMPLETE', $path);
                continue;
            }
            foreach (['input_artifacts', 'output_artifacts'] as $listField) {
                foreach ($step[$listField] as $i => $artifact) {
                    $this->validateArtifact($artifact, $path . '.' . $listField . '.' . $i, $artifactBytes, $issues);
                }
            }
        }
    }

    private function validateChain(mixed $chain, array $measurement, array &$issues, array &$warnings): bool
    {
        if (!is_array($chain) || !array_is_list($chain) || count($chain) !== count(self::CHAIN_STAGES)) {
            $issues[] = $this->issue('PROVENANCE_CHAIN_INVALID', 'provenance_chain');
            return false;
        }
        $seen = [];
        $previous = null;
        foreach ($chain as $index => $entry) {
            $path = 'provenance_chain.' . $index;
            if (!is_array($entry)
                || ($entry['stage'] ?? null) !== self::CHAIN_STAGES[$index]
                || !$this->nonEmpty($entry['record_id'] ?? null)
                || !$this->nonEmpty($entry['record_type'] ?? null)
                || !$this->nonEmpty($entry['source_ref'] ?? null)
                || !$this->validTimestamp($entry['recorded_at'] ?? null)) {
                $issues[] = $this->issue('PROVENANCE_CHAIN_ENTRY_INVALID', $path);
                continue;
            }
            $recordId = $entry['record_id'];
            if (isset($seen[$recordId])) {
                $issues[] = $this->issue('PROVENANCE_CHAIN_CYCLE_OR_DUPLICATE', $path . '.record_id');
            }
            $seen[$recordId] = true;
            if ($previous !== null && ($entry['predecessor_record_id'] ?? null) !== $previous) {
                $issues[] = $this->issue('PROVENANCE_CHAIN_LINK_BROKEN', $path . '.predecessor_record_id');
            }
            $previous = $recordId;
        }
        if (($chain[0]['record_id'] ?? null) !== ($measurement['instrument']['instrument_id'] ?? null)) {
            $issues[] = $this->issue('CHAIN_INSTRUMENT_MISMATCH', 'provenance_chain.0.record_id');
        }
        if (($chain[1]['record_id'] ?? null) !== ($measurement['calibration']['calibration_id'] ?? null)) {
            $issues[] = $this->issue('CHAIN_CALIBRATION_MISMATCH', 'provenance_chain.1.record_id');
        }
        if (($chain[2]['record_id'] ?? null) !== ($measurement['method']['method_id'] ?? null)) {
            $issues[] = $this->issue('CHAIN_METHOD_MISMATCH', 'provenance_chain.2.record_id');
        }
        if (($chain[3]['record_id'] ?? null) !== ($measurement['acquisition']['acquisition_id'] ?? null)) {
            $issues[] = $this->issue('CHAIN_ACQUISITION_MISMATCH', 'provenance_chain.3.record_id');
        }
        if (($chain[7]['record_id'] ?? null) !== ($measurement['result_artifact']['artifact_id'] ?? null)) {
            $issues[] = $this->issue('CHAIN_RESULT_ARTIFACT_MISMATCH', 'provenance_chain.7.record_id');
        }
        return $issues === [];
    }

    private function validateArtifact(mixed $artifact, string $path, array $artifactBytes, array &$issues): bool
    {
        if (!is_array($artifact)
            || !$this->nonEmpty($artifact['artifact_id'] ?? null)
            || !$this->isSha256($artifact['sha256'] ?? null)
            || !is_int($artifact['byte_length'] ?? null)
            || $artifact['byte_length'] < 0) {
            $issues[] = $this->issue('ARTIFACT_DESCRIPTOR_INVALID', $path);
            return false;
        }
        $id = $artifact['artifact_id'];
        if (!array_key_exists($id, $artifactBytes)) {
            $issues[] = $this->issue('ARTIFACT_BYTES_NOT_SUPPLIED', $path);
            return false;
        }
        $bytes = $artifactBytes[$id];
        if (!hash_equals($artifact['sha256'], hash('sha256', $bytes))) {
            $issues[] = $this->issue('ARTIFACT_SHA256_MISMATCH', $path . '.sha256');
            return false;
        }
        if (strlen($bytes) !== $artifact['byte_length']) {
            $issues[] = $this->issue('ARTIFACT_LENGTH_MISMATCH', $path . '.byte_length');
            return false;
        }
        return true;
    }

    private function validateEvidenceState(array $record, string $path, array &$issues, array &$warnings): void
    {
        $status = $record['evidence_status'] ?? 'UNKNOWN';
        if (!in_array($status, self::PROVENANCE_STATUSES, true)) {
            $issues[] = $this->issue('EVIDENCE_STATUS_INVALID', $path . '.evidence_status');
        } elseif (in_array($status, ['UNKNOWN', 'INFERRED', 'REDACTED'], true)) {
            $warnings[] = $this->issue('EVIDENCE_STATUS_NOT_DIRECTLY_OBSERVED', $path . '.evidence_status');
        }
        if (in_array($status, ['OBSERVED', 'DECLARED'], true)
            && !$this->nonEmpty($record['source_ref'] ?? null)) {
            $issues[] = $this->issue('EVIDENCE_SOURCE_REFERENCE_MISSING', $path . '.source_ref');
        }
    }

    private function validateContext(array $measurement, array $context, array &$issues, array &$warnings): void
    {
        foreach (['experiment_id', 'run_id'] as $field) {
            if (isset($context[$field]) && ($measurement[$field] ?? null) !== $context[$field]) {
                $issues[] = $this->issue('MEASUREMENT_CONTEXT_LINK_MISMATCH', $field);
            }
        }
        if (isset($context['sample_id']) && ($measurement['sample_id'] ?? null) !== $context['sample_id']) {
            $issues[] = $this->issue('MEASUREMENT_SAMPLE_LINK_MISMATCH', 'sample_id');
        }
        if (!isset($context['experiment_id'], $context['run_id'], $context['sample_id'])) {
            $warnings[] = $this->issue('SEALED_EXPERIMENT_CONTEXT_NOT_FULLY_SUPPLIED', 'context');
        }
    }

    private function issue(string $code, string $path): array
    {
        return ['code' => $code, 'path' => $path];
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    private function isSha256(mixed $value): bool
    {
        return is_string($value) && preg_match('/^[a-f0-9]{64}$/D', $value) === 1;
    }

    private function validTimestamp(mixed $value): bool
    {
        return $this->timestamp($value) !== null;
    }

    private function timestamp(mixed $value): ?int
    {
        if (!is_string($value) || trim($value) === '') {
            return null;
        }
        try {
            $date = new \DateTimeImmutable($value);
            return $date->getTimestamp();
        } catch (\Throwable) {
            return null;
        }
    }
}
