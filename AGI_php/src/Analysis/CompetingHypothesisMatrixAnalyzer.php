<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;
use JsonException;

/**
 * AL-AR04-231 — deterministic, bounded Analysis of Competing Hypotheses matrix.
 *
 * The analyzer structures human/reviewer-coded evidence relations. It does not
 * interpret source content, assign truth probabilities, or select a winner.
 */
final class CompetingHypothesisMatrixAnalyzer
{
    private const RELATIONS = ['CONSISTENT', 'INCONSISTENT', 'NEUTRAL', 'NOT_APPLICABLE', 'UNKNOWN'];
    private const DIAGNOSTICITY = ['HIGH', 'MEDIUM', 'LOW', 'UNKNOWN'];
    private const EVIDENCE_STATUS = ['VERIFIED', 'UNVERIFIED', 'REJECTED', 'DISPUTED', 'UNKNOWN'];
    private const OBSERVATION_STATES = [
        'OBSERVED',
        'NOT_OBSERVED_WITH_CAPABILITY',
        'NOT_OBSERVED_WITHOUT_CAPABILITY',
        'NOT_COLLECTED',
        'UNKNOWN',
    ];

    /**
     * @param list<array{id:string,version:string,statement:string,scope:array,predictions:array,falsifiers:array,assumptions?:array}> $hypotheses
     * @param list<array{id:string,description:string,review_status:string,observation_state:string,source_ref?:?string,source_independence_group?:?string,observed_at?:?string}> $evidence
     * @param list<array{id:string,hypothesis_id:string,evidence_id:string,relation:string,diagnosticity:string,rationale:string,coder_id:string,assumptions?:array}> $relations
     * @return array<string,mixed>
     */
    public function analyze(
        array $hypotheses,
        array $evidence,
        array $relations,
        int $maxHypotheses = 32,
        int $maxEvidence = 256,
        int $maxRelations = 8192
    ): array {
        if ($maxHypotheses < 2 || $maxEvidence < 1 || $maxRelations < 1) {
            throw new InvalidArgumentException('All matrix limits must be positive; maxHypotheses must be at least 2');
        }
        if (count($hypotheses) < 2) {
            throw new InvalidArgumentException('At least two competing hypotheses are required');
        }
        if (count($hypotheses) > $maxHypotheses || count($evidence) > $maxEvidence || count($relations) > $maxRelations) {
            throw new InvalidArgumentException('Input exceeds declared matrix bounds; no partial matrix was produced');
        }
        if ($evidence === []) {
            throw new InvalidArgumentException('At least one atomic evidence record is required');
        }

        $hypothesisIndex = [];
        foreach ($hypotheses as $hypothesis) {
            if (!is_array($hypothesis) || !isset($hypothesis['id'], $hypothesis['version'], $hypothesis['statement'])) {
                throw new InvalidArgumentException('Hypothesis requires id, version, and statement');
            }
            $id = $this->requiredString($hypothesis['id'], 'hypothesis id');
            if (isset($hypothesisIndex[$id])) {
                throw new InvalidArgumentException('Duplicate hypothesis id: ' . $id);
            }
            foreach (['scope', 'predictions', 'falsifiers'] as $field) {
                if (!isset($hypothesis[$field]) || !is_array($hypothesis[$field])) {
                    throw new InvalidArgumentException('Hypothesis ' . $id . ' requires array field ' . $field);
                }
            }
            $assumptions = $hypothesis['assumptions'] ?? [];
            if (!is_array($assumptions)) {
                throw new InvalidArgumentException('Hypothesis assumptions must be an array');
            }
            $hypothesisIndex[$id] = [
                'id' => $id,
                'version' => $this->requiredString($hypothesis['version'], 'hypothesis version'),
                'statement' => $this->requiredString($hypothesis['statement'], 'hypothesis statement'),
                'scope' => $hypothesis['scope'],
                'predictions' => $hypothesis['predictions'],
                'falsifiers' => $hypothesis['falsifiers'],
                'assumptions' => $assumptions,
                'operationalization_status' => ($hypothesis['predictions'] !== [] && $hypothesis['falsifiers'] !== [])
                    ? 'OPERATIONALIZED'
                    : 'INCOMPLETE_PREDICTIONS_OR_FALSIFIERS',
            ];
        }
        ksort($hypothesisIndex, SORT_STRING);

        $evidenceIndex = [];
        foreach ($evidence as $item) {
            if (!is_array($item) || !isset($item['id'], $item['description'], $item['review_status'], $item['observation_state'])) {
                throw new InvalidArgumentException('Evidence requires id, description, review_status, and observation_state');
            }
            $id = $this->requiredString($item['id'], 'evidence id');
            if (isset($evidenceIndex[$id])) {
                throw new InvalidArgumentException('Duplicate evidence id: ' . $id);
            }
            $reviewStatus = $this->enumString($item['review_status'], self::EVIDENCE_STATUS, 'evidence review_status');
            $observationState = $this->enumString($item['observation_state'], self::OBSERVATION_STATES, 'evidence observation_state');
            $evidenceIndex[$id] = [
                'id' => $id,
                'description' => $this->requiredString($item['description'], 'evidence description'),
                'review_status' => $reviewStatus,
                'observation_state' => $observationState,
                'source_ref' => $this->optionalString($item['source_ref'] ?? null, 'evidence source_ref'),
                'source_independence_group' => $this->optionalString($item['source_independence_group'] ?? null, 'source independence group'),
                'observed_at' => $this->optionalString($item['observed_at'] ?? null, 'evidence observed_at'),
            ];
        }
        ksort($evidenceIndex, SORT_STRING);

        $relationIndex = [];
        $relationIds = [];
        foreach ($relations as $record) {
            if (!is_array($record) || !isset(
                $record['id'], $record['hypothesis_id'], $record['evidence_id'],
                $record['relation'], $record['diagnosticity'], $record['rationale'], $record['coder_id']
            )) {
                throw new InvalidArgumentException('Relation requires id, hypothesis_id, evidence_id, relation, diagnosticity, rationale, and coder_id');
            }
            $id = $this->requiredString($record['id'], 'relation id');
            if (isset($relationIds[$id])) {
                throw new InvalidArgumentException('Duplicate relation id: ' . $id);
            }
            $relationIds[$id] = true;
            $hypothesisId = $this->requiredString($record['hypothesis_id'], 'relation hypothesis_id');
            $evidenceId = $this->requiredString($record['evidence_id'], 'relation evidence_id');
            if (!isset($hypothesisIndex[$hypothesisId])) {
                throw new InvalidArgumentException('Relation references unknown hypothesis: ' . $hypothesisId);
            }
            if (!isset($evidenceIndex[$evidenceId])) {
                throw new InvalidArgumentException('Relation references unknown evidence: ' . $evidenceId);
            }
            $assumptions = $record['assumptions'] ?? [];
            if (!is_array($assumptions)) {
                throw new InvalidArgumentException('Relation assumptions must be an array');
            }
            $normalized = [
                'id' => $id,
                'hypothesis_id' => $hypothesisId,
                'evidence_id' => $evidenceId,
                'relation' => $this->enumString($record['relation'], self::RELATIONS, 'relation'),
                'diagnosticity' => $this->enumString($record['diagnosticity'], self::DIAGNOSTICITY, 'diagnosticity'),
                'rationale' => $this->requiredString($record['rationale'], 'relation rationale'),
                'coder_id' => $this->requiredString($record['coder_id'], 'relation coder_id'),
                'assumptions' => $assumptions,
            ];
            $relationIndex[$evidenceId][$hypothesisId][] = $normalized;
        }

        foreach ($relationIndex as &$byHypothesis) {
            foreach ($byHypothesis as &$cell) {
                usort($cell, static fn(array $a, array $b): int => [$a['coder_id'], $a['id']] <=> [$b['coder_id'], $b['id']]);
            }
            unset($cell);
            ksort($byHypothesis, SORT_STRING);
        }
        unset($byHypothesis);
        ksort($relationIndex, SORT_STRING);

        $matrix = [];
        $missingCells = [];
        $unknownCells = [];
        $codingDisagreements = [];
        $contradictions = [];
        $hypothesisProfiles = [];
        foreach ($hypothesisIndex as $hypothesisId => $hypothesis) {
            $hypothesisProfiles[$hypothesisId] = [
                'hypothesis_id' => $hypothesisId,
                'consistent_evidence_ids' => [],
                'inconsistent_evidence_ids' => [],
                'verified_inconsistent_evidence_ids' => [],
                'provisional_inconsistent_evidence_ids' => [],
                'neutral_evidence_ids' => [],
                'not_applicable_evidence_ids' => [],
                'unknown_evidence_ids' => [],
                'uncoded_evidence_ids' => [],
                'operationalization_status' => $hypothesis['operationalization_status'],
                'disposition' => 'NOT_DECIDED',
            ];
        }

        foreach ($evidenceIndex as $evidenceId => $item) {
            $cells = [];
            $evidenceHasCodingDisagreement = false;
            $observedRelations = [];
            foreach ($hypothesisIndex as $hypothesisId => $_hypothesis) {
                $assignments = $relationIndex[$evidenceId][$hypothesisId] ?? [];
                $cellRelations = [];
                foreach ($assignments as $assignment) {
                    $cellRelations[$assignment['relation']] = true;
                }
                $cellRelationValues = array_keys($cellRelations);
                sort($cellRelationValues, SORT_STRING);
                $cellStatus = $assignments === [] ? 'MISSING_CODING'
                    : (count($cellRelationValues) > 1 ? 'CODING_DISAGREEMENT' : $cellRelationValues[0]);
                $cells[] = [
                    'hypothesis_id' => $hypothesisId,
                    'status' => $cellStatus,
                    'assignments' => $assignments,
                ];
                if ($assignments === []) {
                    $missingCells[] = ['evidence_id' => $evidenceId, 'hypothesis_id' => $hypothesisId];
                    $hypothesisProfiles[$hypothesisId]['uncoded_evidence_ids'][] = $evidenceId;
                    continue;
                }
                if (in_array('UNKNOWN', $cellRelationValues, true)) {
                    $unknownCells[] = ['evidence_id' => $evidenceId, 'hypothesis_id' => $hypothesisId];
                }
                if (count($cellRelationValues) > 1) {
                    $evidenceHasCodingDisagreement = true;
                    $codingDisagreements[] = [
                        'evidence_id' => $evidenceId,
                        'hypothesis_id' => $hypothesisId,
                        'relation_values' => $cellRelationValues,
                        'assignment_ids' => array_column($assignments, 'id'),
                    ];
                }
                foreach ($cellRelationValues as $value) {
                    $observedRelations[$value] = true;
                    $profileField = match ($value) {
                        'CONSISTENT' => 'consistent_evidence_ids',
                        'INCONSISTENT' => 'inconsistent_evidence_ids',
                        'NEUTRAL' => 'neutral_evidence_ids',
                        'NOT_APPLICABLE' => 'not_applicable_evidence_ids',
                        default => 'unknown_evidence_ids',
                    };
                    $hypothesisProfiles[$hypothesisId][$profileField][] = $evidenceId;
                    if ($value === 'INCONSISTENT') {
                        $verified = $item['review_status'] === 'VERIFIED' && count($cellRelationValues) === 1;
                        $hypothesisProfiles[$hypothesisId][$verified ? 'verified_inconsistent_evidence_ids' : 'provisional_inconsistent_evidence_ids'][] = $evidenceId;
                        $contradictions[] = [
                            'evidence_id' => $evidenceId,
                            'hypothesis_id' => $hypothesisId,
                            'assignment_ids' => array_column(array_filter(
                                $assignments,
                                static fn(array $assignment): bool => $assignment['relation'] === 'INCONSISTENT'
                            ), 'id'),
                            'evidence_review_status' => $item['review_status'],
                            'status' => $verified
                                ? 'RECORDED_CONTRADICTION_REQUIRES_CONTEXTUAL_REVIEW'
                                : ($item['review_status'] !== 'VERIFIED'
                                    ? 'PROVISIONAL_CONTRADICTION_NOT_VERIFIED'
                                    : 'CONTRADICTORY_CODER_ASSIGNMENTS_UNRESOLVED'),
                        ];
                    }
                }
            }

            $relationKinds = array_keys(array_intersect_key(
                $observedRelations,
                array_flip(['CONSISTENT', 'INCONSISTENT', 'NEUTRAL'])
            ));
            $hasUnknown = isset($observedRelations['UNKNOWN']) || isset($observedRelations['NOT_APPLICABLE']);
            $hasMissing = count(array_filter($cells, static fn(array $cell): bool => $cell['status'] === 'MISSING_CODING')) > 0;
            $diagnosticStatus = ($hasUnknown || $hasMissing || $evidenceHasCodingDisagreement)
                ? 'INDETERMINATE'
                : (isset($observedRelations['CONSISTENT'], $observedRelations['INCONSISTENT'])
                    ? 'CONTRASTING'
                    : (count($relationKinds) > 1 ? 'DIFFERENTIATING' : 'NON_DIFFERENTIATING'));

            $matrix[] = [
                'evidence' => $item,
                'cells' => $cells,
                'diagnostic_status' => $diagnosticStatus,
                'relation_kinds_present' => $relationKinds,
                'interpretation_warning' => 'Diagnostic status describes coded relations only; it is not causal evidence or a probability.',
            ];
        }

        foreach ($hypothesisProfiles as &$profile) {
            foreach ([
                'consistent_evidence_ids', 'inconsistent_evidence_ids', 'verified_inconsistent_evidence_ids',
                'provisional_inconsistent_evidence_ids', 'neutral_evidence_ids',
                'not_applicable_evidence_ids', 'unknown_evidence_ids', 'uncoded_evidence_ids',
            ] as $field) {
                $profile[$field] = array_values(array_unique($profile[$field]));
                sort($profile[$field], SORT_STRING);
            }
            if ($profile['inconsistent_evidence_ids'] !== []) {
                $profile['disposition'] = 'CONTRADICTORY_EVIDENCE_REQUIRES_REVIEW';
            } elseif ($profile['consistent_evidence_ids'] !== []) {
                $profile['disposition'] = 'HAS_CONSISTENT_EVIDENCE_NO_WINNER_SELECTED';
            } else {
                $profile['disposition'] = 'INSUFFICIENT_CODED_EVIDENCE';
            }
        }
        unset($profile);

        $independenceGroups = [];
        foreach ($evidenceIndex as $evidenceId => $item) {
            $group = $item['source_independence_group'];
            if ($group !== null) {
                $independenceGroups[$group][] = $evidenceId;
            }
        }
        foreach ($independenceGroups as &$members) {
            sort($members, SORT_STRING);
        }
        unset($members);
        ksort($independenceGroups, SORT_STRING);

        $canonical = [
            'hypotheses' => array_values($hypothesisIndex),
            'evidence' => array_values($evidenceIndex),
            'relations' => $this->flattenRelations($relationIndex),
        ];
        $matrixVersion = 'ACH-' . hash('sha256', $this->encode($canonical));
        $allHypothesesHaveVerifiedContradictions = true;
        foreach ($hypothesisProfiles as $profile) {
            if ($profile['verified_inconsistent_evidence_ids'] === []) {
                $allHypothesesHaveVerifiedContradictions = false;
                break;
            }
        }

        return [
            'analysis_contract' => 'AL-AR04-231',
            'analysis_version' => '1.0.0',
            'matrix_version' => $matrixVersion,
            'status' => ($missingCells !== [] || $unknownCells !== [] || $codingDisagreements !== [])
                ? 'COMPLETE_WITH_UNRESOLVED_MATRIX_CELLS'
                : 'COMPLETE_CODED_MATRIX_REQUIRES_HUMAN_INTERPRETATION',
            'execution_authorized' => false,
            'hypotheses' => array_values($hypothesisIndex),
            'evidence' => array_values($evidenceIndex),
            'matrix' => $matrix,
            'hypothesis_profiles' => array_values($hypothesisProfiles),
            'diagnostic_contradictions' => $contradictions,
            'missing_cells' => $missingCells,
            'unknown_cells' => $unknownCells,
            'coding_disagreements' => $codingDisagreements,
            'source_independence_groups' => $independenceGroups,
            'all_hypotheses_have_verified_contradictions' => $allHypothesesHaveVerifiedContradictions,
            'new_hypothesis_branch_recommended' => $allHypothesesHaveVerifiedContradictions,
            'ranking' => null,
            'probabilities' => null,
            'decision' => 'NO_HYPOTHESIS_SELECTED',
            'limitations' => [
                'Relations are supplied by a reviewer; this analyzer does not read or interpret evidence content.',
                'Evidence review status, reliability, diagnosticity, and causal relevance are separate dimensions.',
                'An INCONSISTENT relation is a review-coded contradiction, not an automatic falsification.',
                'UNKNOWN, missing coding, and NOT_APPLICABLE are not converted to NEUTRAL.',
                'NOT_OBSERVED_WITHOUT_CAPABILITY, NOT_COLLECTED, and UNKNOWN do not imply that an event did not occur.',
                'Source independence groups identify declared shared lineage only; missing group data does not prove independence.',
                'Multiple coders are preserved; disagreement is surfaced, not averaged or silently overwritten.',
                'No numeric score, ranking, posterior probability, or truth decision is generated.',
                'All-hypotheses contradiction is a prompt to consider a new branch, not proof that every hypothesis is false.',
                'The matrix is an immutable-in-content analysis result; persistence and version history belong to a separate repository layer.',
            ],
        ];
    }

    private function flattenRelations(array $relationIndex): array
    {
        $result = [];
        foreach ($relationIndex as $byHypothesis) {
            foreach ($byHypothesis as $assignments) {
                foreach ($assignments as $assignment) {
                    $result[] = $assignment;
                }
            }
        }
        usort($result, static fn(array $a, array $b): int => $a['id'] <=> $b['id']);
        return $result;
    }

    private function encode(array $value): string
    {
        try {
            return json_encode($value, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (JsonException $error) {
            throw new InvalidArgumentException('Matrix input cannot be encoded canonically', 0, $error);
        }
    }

    private function requiredString(mixed $value, string $field): string
    {
        if (!is_string($value) || trim($value) === '') {
            throw new InvalidArgumentException($field . ' must be a non-empty string');
        }
        return $value;
    }

    private function optionalString(mixed $value, string $field): ?string
    {
        if ($value === null) {
            return null;
        }
        return $this->requiredString($value, $field);
    }

    private function enumString(mixed $value, array $allowed, string $field): string
    {
        $normalized = $this->requiredString($value, $field);
        if (!in_array($normalized, $allowed, true)) {
            throw new InvalidArgumentException('Unsupported ' . $field . ': ' . $normalized);
        }
        return $normalized;
    }
}
