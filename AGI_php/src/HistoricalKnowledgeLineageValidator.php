<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Structural validator for the provenance graph of historical-to-civilian
 * knowledge conversion.
 *
 * This component validates record envelopes, entity-specific payload fields,
 * relation endpoints and permitted relation directions. It does not infer
 * semantic safety, verify source authenticity, establish scientific truth,
 * persist records, or authorize deployment.
 */
final class HistoricalKnowledgeLineageValidator
{
    private const ENTITY_TYPES = [
        'HistoricalSource',
        'MethodCandidate',
        'ScientificMethod',
        'CivilianApplication',
        'ValidationRecord',
    ];

    /** @var array<string,array{from:string,to:string}> */
    private const RELATION_TYPES = [
        'supports_extraction' => ['from' => 'HistoricalSource', 'to' => 'MethodCandidate'],
        'formalized_as' => ['from' => 'MethodCandidate', 'to' => 'ScientificMethod'],
        'evaluated_for' => ['from' => 'ScientificMethod', 'to' => 'CivilianApplication'],
        'validated_by' => ['from' => 'CivilianApplication', 'to' => 'ValidationRecord'],
        'evaluates_method' => ['from' => 'ValidationRecord', 'to' => 'ScientificMethod'],
        'evaluates_application' => ['from' => 'ValidationRecord', 'to' => 'CivilianApplication'],
    ];

    /**
     * Validate a complete or partially assembled provenance graph.
     *
     * @param array<int,array<string,mixed>> $records
     * @param array<int,array<string,mixed>> $relations
     * @return array{status:string,valid:bool,lineage_complete:bool,may_be_deployed:bool,record_count:int,relation_count:int,errors:array<int,string>,warnings:array<int,string>}
     */
    public static function validateGraph(array $records, array $relations): array
    {
        $errors = [];
        $warnings = [];
        $recordMap = [];
        if ($records === []) {
            $errors[] = 'records:must_be_non_empty';
        }

        foreach ($records as $index => $record) {
            if (!is_array($record)) {
                $errors[] = 'records[' . $index . ']:must_be_array';
                continue;
            }
            $recordErrors = self::validateRecord($record);
            foreach ($recordErrors as $error) {
                $errors[] = 'records[' . $index . '].' . $error;
            }
            $recordId = $record['record_id'] ?? null;
            if (is_string($recordId) && trim($recordId) !== '') {
                if (isset($recordMap[$recordId])) {
                    $errors[] = 'duplicate_record_id:' . $recordId;
                } else {
                    $recordMap[$recordId] = $record;
                }
            }
        }

        $relationIds = [];
        $relationKeys = [];
        $incoming = [];
        $outgoing = [];

        foreach ($relations as $index => $relation) {
            if (!is_array($relation)) {
                $errors[] = 'relations[' . $index . ']:must_be_array';
                continue;
            }

            foreach (['relation_id', 'from_record_id', 'relation_type', 'to_record_id', 'created_at', 'created_by'] as $field) {
                if (!isset($relation[$field]) || !is_string($relation[$field]) || trim($relation[$field]) === '') {
                    $errors[] = 'relations[' . $index . '].' . $field . ':must_be_non_empty_string';
                }
            }
            if (!isset($relation['evidence_refs']) || !is_array($relation['evidence_refs'])) {
                $errors[] = 'relations[' . $index . '].evidence_refs:must_be_array';
            }
            if (isset($relation['evidence_refs']) && is_array($relation['evidence_refs'])) {
                foreach ($relation['evidence_refs'] as $refIndex => $ref) {
                    if (!is_string($ref) || trim($ref) === '') {
                        $errors[] = 'relations[' . $index . '].evidence_refs[' . $refIndex . ']:must_be_non_empty_string';
                    }
                }
            }

            $relationId = $relation['relation_id'] ?? null;
            if (is_string($relationId) && $relationId !== '') {
                if (isset($relationIds[$relationId])) {
                    $errors[] = 'duplicate_relation_id:' . $relationId;
                }
                $relationIds[$relationId] = true;
            }

            $fromId = $relation['from_record_id'] ?? null;
            $toId = $relation['to_record_id'] ?? null;
            $type = $relation['relation_type'] ?? null;
            if (!is_string($fromId) || !is_string($toId) || !is_string($type)) {
                continue;
            }
            if (!isset($recordMap[$fromId])) {
                $errors[] = 'relation_source_not_found:' . $fromId;
                continue;
            }
            if (!isset($recordMap[$toId])) {
                $errors[] = 'relation_target_not_found:' . $toId;
                continue;
            }
            if (!isset(self::RELATION_TYPES[$type])) {
                $errors[] = 'unsupported_relation_type:' . $type;
                continue;
            }

            $expected = self::RELATION_TYPES[$type];
            $actualFrom = $recordMap[$fromId]['entity_type'] ?? null;
            $actualTo = $recordMap[$toId]['entity_type'] ?? null;
            if ($actualFrom !== $expected['from'] || $actualTo !== $expected['to']) {
                $errors[] = 'relation_type_mismatch:' . $type . ':' . $fromId . '->' . $toId;
                continue;
            }

            $edgeKey = $fromId . "\0" . $type . "\0" . $toId;
            if (isset($relationKeys[$edgeKey])) {
                $errors[] = 'duplicate_relation_edge:' . $edgeKey;
            }
            $relationKeys[$edgeKey] = true;
            $outgoing[$fromId][$type] = true;
            $incoming[$toId][$type] = true;
        }

        foreach ($recordMap as $recordId => $record) {
            $type = $record['entity_type'] ?? null;
            if ($type === 'HistoricalSource' && empty($outgoing[$recordId]['supports_extraction'])) {
                $warnings[] = 'open_lineage:source_without_method_candidate:' . $recordId;
            } elseif ($type === 'MethodCandidate' && empty($incoming[$recordId]['supports_extraction'])) {
                $warnings[] = 'open_lineage:method_candidate_without_source:' . $recordId;
            } elseif ($type === 'ScientificMethod' && empty($incoming[$recordId]['formalized_as'])) {
                $warnings[] = 'open_lineage:scientific_method_without_candidate:' . $recordId;
            } elseif ($type === 'CivilianApplication' && empty($incoming[$recordId]['evaluated_for'])) {
                $warnings[] = 'open_lineage:civilian_application_without_method:' . $recordId;
            } elseif ($type === 'ValidationRecord') {
                if (empty($incoming[$recordId]['validated_by'])) {
                    $warnings[] = 'open_lineage:validation_without_application:' . $recordId;
                }
                if (empty($outgoing[$recordId]['evaluates_method'])) {
                    $warnings[] = 'open_lineage:validation_without_method_reference:' . $recordId;
                }
                if (empty($outgoing[$recordId]['evaluates_application'])) {
                    $warnings[] = 'open_lineage:validation_without_application_reference:' . $recordId;
                }
            }
        }

        $valid = $errors === [];
        $complete = $valid && $warnings === [];
        return [
            'status' => !$valid ? 'INVALID' : ($complete ? 'LINEAGE_COMPLETE' : 'VALID_WITH_OPEN_LINEAGE'),
            'valid' => $valid,
            'lineage_complete' => $complete,
            // A valid provenance graph is not a deployment approval.
            'may_be_deployed' => false,
            'record_count' => count($records),
            'relation_count' => count($relations),
            'errors' => $errors,
            'warnings' => $warnings,
        ];
    }

    /**
     * @param array<string,mixed> $record
     * @return array<int,string>
     */
    public static function validateRecord(array $record): array
    {
        $errors = [];
        foreach (['record_id', 'entity_type', 'schema_version', 'created_at', 'created_by'] as $field) {
            if (!isset($record[$field]) || !is_string($record[$field]) || trim($record[$field]) === '') {
                $errors[] = $field . ':must_be_non_empty_string';
            }
        }
        if (($record['schema_version'] ?? null) !== '1.0') {
            $errors[] = 'schema_version:unsupported_value';
        }
        $entityType = $record['entity_type'] ?? null;
        if (!is_string($entityType) || !in_array($entityType, self::ENTITY_TYPES, true)) {
            $errors[] = 'entity_type:unsupported_value';
        }
        if (!isset($record['payload']) || !is_array($record['payload'])) {
            $errors[] = 'payload:must_be_array';
            return $errors;
        }

        $required = self::payloadContract(is_string($entityType) ? $entityType : '');
        if ($required === null) {
            return $errors;
        }
        foreach ($required as $field => $kind) {
            if (!array_key_exists($field, $record['payload'])) {
                $errors[] = 'payload.' . $field . ':missing';
                continue;
            }
            $value = $record['payload'][$field];
            if ($kind === 'string' && (!is_string($value) || trim($value) === '')) {
                $errors[] = 'payload.' . $field . ':must_be_non_empty_string';
            } elseif ($kind === 'array' && !is_array($value)) {
                $errors[] = 'payload.' . $field . ':must_be_array';
            } elseif ($kind === 'non_empty_array' && (!is_array($value) || $value === [])) {
                $errors[] = 'payload.' . $field . ':must_be_non_empty_array';
            }
        }

        if ($entityType === 'ScientificMethod' && isset($record['payload']['evidence_status'])
            && !in_array($record['payload']['evidence_status'], ['UNASSESSED', 'SOURCE_CLAIM', 'HISTORICALLY_REPORTED', 'FORMALIZED', 'REPRODUCED', 'INDEPENDENTLY_REPLICATED', 'EMPIRICALLY_VALIDATED_IN_DOMAIN', 'REJECTED'], true)) {
            $errors[] = 'payload.evidence_status:unsupported_value';
        }
        if ($entityType === 'ValidationRecord' && isset($record['payload']['result_status'])
            && !in_array($record['payload']['result_status'], ['NOT_RUN', 'FAILED', 'PARTIAL', 'PASSED', 'INDEPENDENTLY_REPLICATED'], true)) {
            $errors[] = 'payload.result_status:unsupported_value';
        }
        if ($entityType === 'CivilianApplication' && isset($record['payload']['risk_status'])
            && !in_array($record['payload']['risk_status'], ['NOT_ASSESSED', 'LOW', 'MODERATE', 'HIGH', 'PROHIBITED'], true)) {
            $errors[] = 'payload.risk_status:unsupported_value';
        }
        return $errors;
    }

    /**
     * The field contract requires explicit empty arrays where "none known"
     * is a meaningful declaration. Missing and empty are not interchangeable.
     *
     * @return array<string,string>|null
     */
    private static function payloadContract(string $entityType): ?array
    {
        return match ($entityType) {
            'HistoricalSource' => [
                'source_reference' => 'string',
                'source_type' => 'string',
                'historical_context' => 'string',
                'original_purpose' => 'string',
                'integrity_status' => 'string',
                'extraction_refs' => 'non_empty_array',
                'rights_status' => 'string',
                'bias_and_interest' => 'array',
            ],
            'MethodCandidate' => [
                'candidate_description' => 'string',
                'problem_class' => 'string',
                'extracted_claims' => 'non_empty_array',
                'risk_review_status' => 'string',
                'transfer_notes' => 'array',
                'unresolved_questions' => 'array',
            ],
            'ScientificMethod' => [
                'method_name' => 'string',
                'formal_definition' => 'string',
                'problem_class' => 'string',
                'inputs' => 'non_empty_array',
                'operations' => 'non_empty_array',
                'outputs' => 'non_empty_array',
                'assumptions' => 'array',
                'limitations' => 'non_empty_array',
                'counterexamples' => 'array',
                'evidence_status' => 'string',
                'reproducibility_procedure' => 'string',
            ],
            'CivilianApplication' => [
                'civilian_purpose' => 'string',
                'civilian_domain' => 'string',
                'system_boundary' => 'string',
                'beneficiaries' => 'non_empty_array',
                'affected_parties' => 'array',
                'assumptions' => 'array',
                'risk_status' => 'string',
                'deployment_limits' => 'non_empty_array',
            ],
            'ValidationRecord' => [
                'validation_scope' => 'string',
                'procedure_reference' => 'string',
                'result_status' => 'string',
                'reviewer_id' => 'string',
                'evidence_references' => 'array',
                'limitations' => 'non_empty_array',
                'tested_version' => 'string',
                'execution_environment' => 'string',
            ],
            default => null,
        };
    }
}
