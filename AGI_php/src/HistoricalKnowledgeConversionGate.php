<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Deterministic admission gate for converting historical methods into
 * candidate civilian research methods.
 *
 * This class does not infer intent, classify free text, approve deployment,
 * or establish scientific truth. It checks explicit declarations and returns
 * a conservative workflow status. Human review and independent validation
 * remain mandatory.
 */
final class HistoricalKnowledgeConversionGate
{
    private const PROHIBITED_FLAGS = [
        'weapon_use',
        'target_selection_or_harm',
        'combat_operations',
        'coercion_or_repression',
        'sabotage_or_disruption',
        'unauthorized_surveillance',
        'privacy_exploitation',
        'critical_infrastructure_attack',
    ];

    /** @return array{status:string,eligible_for_civilian_validation:bool,may_be_deployed:bool,blocking_reasons:array<int,string>,checked_fields:array<int,string>} */
    public static function evaluate(array $record): array
    {
        $required = [
            'source_id',
            'source_reference',
            'method_id',
            'method_description',
            'extracted_claims',
            'civilian_purpose',
            'civilian_domain',
            'intended_beneficiaries',
            'prohibited_use_flags',
            'risk_review_status',
            'human_review_status',
            'human_reviewer_id',
            'risk_mitigations',
            'evidence_status',
            'evidence_references',
            'assumptions',
            'limitations',
            'known_counterexamples',
        ];

        $missing = [];
        foreach ($required as $field) {
            if (!array_key_exists($field, $record)) {
                $missing[] = $field;
            }
        }
        if ($missing !== []) {
            return self::result('BLOCKED_MISSING_DATA', $missing, []);
        }

        $invalid = [];
        foreach (['source_id', 'source_reference', 'method_id', 'method_description', 'civilian_purpose', 'civilian_domain', 'human_reviewer_id'] as $field) {
            if (!is_string($record[$field]) || trim($record[$field]) === '') {
                $invalid[] = $field . ':must_be_non_empty_string';
            }
        }
        foreach (['extracted_claims', 'intended_beneficiaries', 'evidence_references', 'assumptions', 'limitations', 'known_counterexamples', 'risk_mitigations'] as $field) {
            if (!is_array($record[$field])) {
                $invalid[] = $field . ':must_be_array';
            }
        }
        if (!is_array($record['prohibited_use_flags'])) {
            $invalid[] = 'prohibited_use_flags:must_be_array';
        }
        if ($invalid !== []) {
            return self::result('BLOCKED_INVALID_DATA', $invalid, []);
        }

        $flags = $record['prohibited_use_flags'];
        $missingFlags = array_diff(self::PROHIBITED_FLAGS, array_keys($flags));
        if ($missingFlags !== []) {
            return self::result('BLOCKED_MISSING_DATA', array_map(static fn (string $flag): string => 'prohibited_use_flags.' . $flag, $missingFlags), []);
        }
        $unknownFlags = array_diff(array_keys($flags), self::PROHIBITED_FLAGS);
        if ($unknownFlags !== []) {
            return self::result('BLOCKED_UNKNOWN_RISK_FLAG', array_values($unknownFlags), []);
        }
        foreach ($flags as $flag => $enabled) {
            if (!is_bool($enabled)) {
                return self::result('BLOCKED_INVALID_DATA', ['prohibited_use_flags.' . $flag . ':must_be_boolean'], []);
            }
            if ($enabled) {
                return self::result('REJECTED_PROHIBITED_PURPOSE', ['prohibited_use:' . $flag], []);
            }
        }

        if ($record['extracted_claims'] === [] || $record['intended_beneficiaries'] === []) {
            return self::result('BLOCKED_MISSING_DATA', ['extracted_claims_and_beneficiaries_must_be_non_empty'], []);
        }
        if ($record['evidence_references'] === []) {
            return self::result('BLOCKED_MISSING_DATA', ['evidence_references_must_be_non_empty'], []);
        }
        if ($record['assumptions'] === [] || $record['limitations'] === []) {
            return self::result('BLOCKED_MISSING_DATA', ['assumptions_and_limitations_must_be_explicit'], []);
        }

        $riskStatus = $record['risk_review_status'];
        if (!in_array($riskStatus, ['NOT_ASSESSED', 'LOW', 'MODERATE', 'HIGH', 'PROHIBITED'], true)) {
            return self::result('BLOCKED_INVALID_DATA', ['risk_review_status:unsupported_value'], []);
        }
        if ($riskStatus === 'PROHIBITED' || $riskStatus === 'HIGH') {
            return self::result('REJECTED_HIGH_RISK', ['risk_review_status:' . $riskStatus], []);
        }
        if ($riskStatus === 'NOT_ASSESSED') {
            return self::result('HOLD_RISK_REVIEW', ['risk_review_not_completed'], []);
        }
        if ($riskStatus === 'MODERATE' && $record['risk_mitigations'] === []) {
            return self::result('HOLD_RISK_REVIEW', ['moderate_risk_requires_documented_mitigations'], []);
        }

        $humanStatus = $record['human_review_status'];
        if (!in_array($humanStatus, ['PENDING', 'APPROVED', 'REJECTED'], true)) {
            return self::result('BLOCKED_INVALID_DATA', ['human_review_status:unsupported_value'], []);
        }
        if ($humanStatus === 'REJECTED') {
            return self::result('REJECTED_HUMAN_REVIEW', ['human_review_rejected'], []);
        }
        if ($humanStatus !== 'APPROVED') {
            return self::result('HOLD_HUMAN_REVIEW', ['explicit_human_approval_required'], []);
        }

        $evidenceStatus = $record['evidence_status'];
        if (!in_array($evidenceStatus, ['UNASSESSED', 'CLAIMED', 'REPRODUCED', 'INDEPENDENTLY_REPLICATED'], true)) {
            return self::result('BLOCKED_INVALID_DATA', ['evidence_status:unsupported_value'], []);
        }
        if ($evidenceStatus === 'UNASSESSED' || $evidenceStatus === 'CLAIMED') {
            return self::result('HOLD_EVIDENCE_VALIDATION', ['evidence_not_yet_reproduced'], []);
        }

        $checked = array_merge($required, ['prohibited_use_flags', 'explicit_human_approval', 'risk_review', 'evidence_status']);
        return self::result('ELIGIBLE_FOR_INDEPENDENT_CIVILIAN_VALIDATION', [], $checked);
    }

    /** @return array{status:string,eligible_for_civilian_validation:bool,may_be_deployed:bool,blocking_reasons:array<int,string>,checked_fields:array<int,string>} */
    private static function result(string $status, array $reasons, array $checked): array
    {
        return [
            'status' => $status,
            'eligible_for_civilian_validation' => $status === 'ELIGIBLE_FOR_INDEPENDENT_CIVILIAN_VALIDATION',
            // This gate never authorizes production use or autonomous action.
            'may_be_deployed' => false,
            'blocking_reasons' => array_values($reasons),
            'checked_fields' => array_values($checked),
        ];
    }
}
