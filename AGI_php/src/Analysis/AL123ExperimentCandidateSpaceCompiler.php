<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-AR04-267 — AL-123-03 experiment candidate space compiler.
 *
 * Compiles explicitly proposed research actions into a versioned candidate set.
 * It does not invent interventions, assess safety, estimate utility, test
 * discriminability, rank candidates, authorize or execute external actions.
 */
final class AL123ExperimentCandidateSpaceCompiler
{
    private const INTAKE_FORMAT = 'ithink.al231-disagreement-research-intake/1';
    private const MAP_FORMAT = 'ithink.al123-pairwise-prediction-map/1';
    private const OUTPUT_FORMAT = 'ithink.al123-experiment-candidate-space/1';

    private const KINDS = [
        'REPEATED_OBSERVATION',
        'INDEPENDENT_MEASUREMENT_CHANNEL',
        'HIDDEN_VARIABLE_MEASUREMENT',
        'TEMPORAL_WINDOW_OR_FREQUENCY_CHANGE',
        'NATURAL_EXPERIMENT',
        'QUASI_EXPERIMENT',
        'CONTROLLED_INTERVENTION',
        'SIMULATION',
        'INDEPENDENT_REPLICATION',
        'OTHER_EXPLICITLY_DESCRIBED',
    ];

    private const AVAILABILITY = ['AVAILABLE', 'UNAVAILABLE', 'UNKNOWN'];
    private const PERMISSION_STATES = ['NOT_ASSESSED', 'REQUIRED_NOT_GRANTED', 'REQUIRED_GRANTED', 'NOT_REQUIRED_DECLARED'];
    private const SAFETY_STATES = ['NOT_ASSESSED', 'UNKNOWN', 'REVIEW_REQUIRED', 'REVIEWED_RESTRICTED', 'REVIEWED_PERMITTED'];

    /**
     * @param array<string,mixed> $intake Verified AL-265 packet.
     * @param array<string,mixed> $predictionMap AL-266 map.
     * @param list<array<string,mixed>> $candidateProposals Explicitly supplied proposals.
     * @param array<string,mixed> $searchCoverage Declared candidate-generation scope.
     * @return array<string,mixed>
     */
    public function compile(
        array $intake,
        array $predictionMap,
        array $candidateProposals,
        array $searchCoverage
    ): array {
        $this->verifyIntake($intake);
        $this->verifyPredictionMap($predictionMap, $intake);
        if (!array_is_list($candidateProposals)) {
            throw new InvalidArgumentException('AL267_CANDIDATE_PROPOSALS_MUST_BE_LIST');
        }
        $this->validateSearchCoverage($searchCoverage);

        $hypotheses = $intake['hypotheses'] ?? null;
        if (!is_array($hypotheses) || count($hypotheses) < 2) {
            throw new InvalidArgumentException('AL267_AT_LEAST_TWO_HYPOTHESES_REQUIRED');
        }
        $hypothesisIndex = [];
        foreach ($hypotheses as $hypothesis) {
            if (!is_array($hypothesis)
                || !is_string($hypothesis['hypothesis_id'] ?? null)
                || !is_string($hypothesis['version'] ?? null)
                || trim($hypothesis['hypothesis_id']) === ''
                || trim($hypothesis['version']) === '') {
                throw new InvalidArgumentException('AL267_HYPOTHESIS_IDENTITY_INVALID');
            }
            if (isset($hypothesisIndex[$hypothesis['hypothesis_id']])) {
                throw new InvalidArgumentException('AL267_DUPLICATE_HYPOTHESIS_ID');
            }
            $hypothesisIndex[$hypothesis['hypothesis_id']] = [
                'hypothesis_id' => $hypothesis['hypothesis_id'],
                'version' => $hypothesis['version'],
            ];
        }

        $candidates = [];
        $seen = [];
        foreach ($candidateProposals as $index => $proposal) {
            if (!is_array($proposal)) {
                throw new InvalidArgumentException('AL267_CANDIDATE_PROPOSAL_MUST_BE_STRUCTURED');
            }
            $candidate = $this->validateCandidate($proposal, $index);
            if (isset($seen[$candidate['candidate_id']])) {
                throw new InvalidArgumentException('AL267_DUPLICATE_CANDIDATE_ID');
            }
            $seen[$candidate['candidate_id']] = true;
            $candidate['hypothesis_scope'] = array_values($hypothesisIndex);
            $candidate['prediction_map_ref'] = [
                'map_sha256' => $predictionMap['map_sha256'],
                'format' => $predictionMap['format'],
            ];
            $candidate['candidate_completeness'] = $this->completeness($candidate);
            $candidates[] = $candidate;
        }

        $available = 0;
        $unavailable = 0;
        $unknown = 0;
        $incomplete = 0;
        foreach ($candidates as $candidate) {
            if ($candidate['availability'] === 'AVAILABLE') {
                $available++;
            } elseif ($candidate['availability'] === 'UNAVAILABLE') {
                $unavailable++;
            } else {
                $unknown++;
            }
            if ($candidate['candidate_completeness']['status'] !== 'COMPLETE_DECLARATION') {
                $incomplete++;
            }
        }

        $status = $candidates === []
            ? 'NO_CANDIDATE_PROPOSALS'
            : (($incomplete > 0 || $unknown > 0)
                ? 'CANDIDATE_SPACE_INCOMPLETE'
                : 'CANDIDATE_SPACE_COMPILED_NOT_DISCRIMINABILITY_ASSESSED');

        $result = [
            'format' => self::OUTPUT_FORMAT,
            'schema_version' => '1.0.0',
            'algorithm_id' => 'AL-AR04-267',
            'parent_intake' => [
                'packet_sha256' => $intake['packet_sha256'],
                'matrix_id' => $intake['source_matrix']['matrix_id'] ?? null,
                'matrix_version' => $intake['source_matrix']['matrix_version'] ?? null,
            ],
            'parent_prediction_map' => [
                'format' => $predictionMap['format'],
                'map_sha256' => $predictionMap['map_sha256'],
                'status' => $predictionMap['status'] ?? 'UNKNOWN',
            ],
            'status' => $status,
            'search_coverage' => $searchCoverage,
            'search_coverage_boundary' => 'CANDIDATES_ARE_COMPLETE_ONLY_WITHIN_DECLARED_SEARCH_COVERAGE; GLOBAL_EXHAUSTIVENESS_NOT_ESTABLISHED',
            'hypothesis_scope' => array_values($hypothesisIndex),
            'candidate_count' => count($candidates),
            'summary' => [
                'available_count' => $available,
                'unavailable_count' => $unavailable,
                'unknown_availability_count' => $unknown,
                'incomplete_declaration_count' => $incomplete,
            ],
            'candidates' => $candidates,
            'epistemic_boundaries' => [
                'candidate_generation_method' => 'COMPILATION_OF_EXPLICIT_PROPOSALS; NO_AUTONOMOUS_PHYSICAL_ACTION_INVENTION',
                'discriminability_assessment' => 'NOT_PERFORMED',
                'diagnostic_utility_assessment' => 'NOT_PERFORMED',
                'model_adequacy_assessment' => 'NOT_PERFORMED',
                'robust_ranking' => 'NOT_PERFORMED',
                'safety_assessment' => 'NOT_PERFORMED',
                'authorization_granted' => false,
                'experiment_selected' => false,
                'protocol_locked' => false,
                'execution_performed' => false,
                'knowledge_promoted' => false,
            ],
        ];
        $result['candidate_space_sha256'] = hash('sha256', $this->canonicalJson($result));
        return $result;
    }

    /** @param array<string,mixed> $intake */
    private function verifyIntake(array $intake): void
    {
        if (($intake['format'] ?? null) !== self::INTAKE_FORMAT) {
            throw new InvalidArgumentException('AL267_INVALID_AL265_INTAKE_FORMAT');
        }
        $digest = $intake['packet_sha256'] ?? null;
        if (!is_string($digest) || preg_match('/^[a-f0-9]{64}$/D', $digest) !== 1) {
            throw new InvalidArgumentException('AL267_AL265_PACKET_DIGEST_INVALID');
        }
        $withoutDigest = $intake;
        unset($withoutDigest['packet_sha256']);
        if (!hash_equals(hash('sha256', $this->canonicalJson($withoutDigest)), $digest)) {
            throw new InvalidArgumentException('AL267_AL265_PACKET_DIGEST_MISMATCH');
        }
    }

    /** @param array<string,mixed> $map @param array<string,mixed> $intake */
    private function verifyPredictionMap(array $map, array $intake): void
    {
        if (($map['format'] ?? null) !== self::MAP_FORMAT
            || ($map['algorithm_id'] ?? null) !== 'AL-AR04-266') {
            throw new InvalidArgumentException('AL267_INVALID_AL266_PREDICTION_MAP');
        }
        $digest = $map['map_sha256'] ?? null;
        if (!is_string($digest) || preg_match('/^[a-f0-9]{64}$/D', $digest) !== 1) {
            throw new InvalidArgumentException('AL267_AL266_MAP_DIGEST_INVALID');
        }
        $withoutDigest = $map;
        unset($withoutDigest['map_sha256']);
        if (!hash_equals(hash('sha256', $this->canonicalJson($withoutDigest)), $digest)) {
            throw new InvalidArgumentException('AL267_AL266_MAP_DIGEST_MISMATCH');
        }
        if (($map['source_intake']['packet_sha256'] ?? null) !== $intake['packet_sha256']) {
            throw new InvalidArgumentException('AL267_INTAKE_MAP_PROVENANCE_MISMATCH');
        }
        if (!is_array($map['hypothesis_pairs'] ?? null)
            || !is_array($map['typed_predictions'] ?? null)) {
            throw new InvalidArgumentException('AL267_AL266_MAP_STRUCTURE_INVALID');
        }
    }

    /** @param array<string,mixed> $coverage */
    private function validateSearchCoverage(array $coverage): void
    {
        foreach (['search_id', 'scope_description', 'searched_candidate_families', 'excluded_candidate_families', 'search_limitations'] as $field) {
            if (!array_key_exists($field, $coverage)) {
                throw new InvalidArgumentException('AL267_SEARCH_COVERAGE_FIELD_REQUIRED_' . strtoupper($field));
            }
        }
        if (!is_string($coverage['search_id']) || trim($coverage['search_id']) === ''
            || !is_string($coverage['scope_description']) || trim($coverage['scope_description']) === ''
            || !is_array($coverage['searched_candidate_families']) || !array_is_list($coverage['searched_candidate_families'])
            || !is_array($coverage['excluded_candidate_families']) || !array_is_list($coverage['excluded_candidate_families'])
            || !is_array($coverage['search_limitations']) || !array_is_list($coverage['search_limitations'])) {
            throw new InvalidArgumentException('AL267_SEARCH_COVERAGE_STRUCTURE_INVALID');
        }
        foreach (['searched_candidate_families', 'excluded_candidate_families', 'search_limitations'] as $field) {
            foreach ($coverage[$field] as $entry) {
                if (!is_string($entry) || trim($entry) === '') {
                    throw new InvalidArgumentException('AL267_SEARCH_COVERAGE_ENTRY_INVALID_' . strtoupper($field));
                }
            }
        }
    }

    /** @param array<string,mixed> $proposal @return array<string,mixed> */
    private function validateCandidate(array $proposal, int $index): array
    {
        foreach (['candidate_id', 'candidate_kind', 'goal', 'operation', 'conditions', 'measured_outputs', 'possible_outcomes', 'resource_requirements', 'required_permissions', 'availability', 'unavailability_reasons', 'safety_state'] as $field) {
            if (!array_key_exists($field, $proposal)) {
                throw new InvalidArgumentException('AL267_CANDIDATE_FIELD_REQUIRED_' . strtoupper($field));
            }
        }
        foreach (['candidate_id', 'goal', 'operation'] as $field) {
            if (!is_string($proposal[$field]) || trim($proposal[$field]) === '') {
                throw new InvalidArgumentException('AL267_CANDIDATE_FIELD_INVALID_' . strtoupper($field));
            }
        }
        if (!in_array($proposal['candidate_kind'], self::KINDS, true)) {
            throw new InvalidArgumentException('AL267_CANDIDATE_KIND_UNSUPPORTED');
        }
        if (!in_array($proposal['availability'], self::AVAILABILITY, true)) {
            throw new InvalidArgumentException('AL267_CANDIDATE_AVAILABILITY_INVALID');
        }
        if (!in_array($proposal['safety_state'], self::SAFETY_STATES, true)) {
            throw new InvalidArgumentException('AL267_CANDIDATE_SAFETY_STATE_INVALID');
        }
        if (!is_array($proposal['conditions']) || $proposal['conditions'] === []
            || !is_array($proposal['measured_outputs']) || !array_is_list($proposal['measured_outputs'])
            || !is_array($proposal['possible_outcomes']) || !array_is_list($proposal['possible_outcomes'])
            || !is_array($proposal['resource_requirements'])
            || !is_array($proposal['required_permissions']) || !array_is_list($proposal['required_permissions'])
            || !is_array($proposal['unavailability_reasons']) || !array_is_list($proposal['unavailability_reasons'])) {
            throw new InvalidArgumentException('AL267_CANDIDATE_STRUCTURED_FIELDS_INVALID');
        }
        if (!in_array($proposal['permission_state'] ?? 'NOT_ASSESSED', self::PERMISSION_STATES, true)) {
            throw new InvalidArgumentException('AL267_CANDIDATE_PERMISSION_STATE_INVALID');
        }
        foreach (['measured_outputs', 'possible_outcomes', 'required_permissions', 'unavailability_reasons'] as $field) {
            foreach ($proposal[$field] as $entry) {
                if (!is_string($entry) || trim($entry) === '') {
                    throw new InvalidArgumentException('AL267_CANDIDATE_LIST_ENTRY_INVALID_' . strtoupper($field));
                }
            }
        }
        if ($proposal['availability'] === 'UNAVAILABLE' && $proposal['unavailability_reasons'] === []) {
            throw new InvalidArgumentException('AL267_UNAVAILABLE_CANDIDATE_REASON_REQUIRED');
        }
        if ($proposal['availability'] === 'AVAILABLE' && $proposal['unavailability_reasons'] !== []) {
            throw new InvalidArgumentException('AL267_AVAILABLE_CANDIDATE_HAS_UNAVAILABILITY_REASON');
        }
        if ($proposal['safety_state'] === 'REVIEWED_PERMITTED'
            && ($proposal['permission_state'] ?? 'NOT_ASSESSED') !== 'REQUIRED_GRANTED'
            && ($proposal['permission_state'] ?? 'NOT_ASSESSED') !== 'NOT_REQUIRED_DECLARED') {
            throw new InvalidArgumentException('AL267_PERMITTED_SAFETY_STATE_WITHOUT_PERMISSION_BASIS');
        }
        if (in_array($proposal['permission_state'] ?? 'NOT_ASSESSED', ['REQUIRED_GRANTED', 'REQUIRED_NOT_GRANTED'], true)
            && $proposal['required_permissions'] === []) {
            throw new InvalidArgumentException('AL267_PERMISSION_STATE_WITHOUT_PERMISSION_REFERENCE');
        }
        if ($proposal['candidate_kind'] === 'CONTROLLED_INTERVENTION'
            && ($proposal['permission_state'] ?? 'NOT_ASSESSED') === 'NOT_REQUIRED_DECLARED') {
            throw new InvalidArgumentException('AL267_CONTROLLED_INTERVENTION_CANNOT_SELF_DECLARE_NO_PERMISSION');
        }

        return [
            'candidate_id' => $proposal['candidate_id'],
            'candidate_kind' => $proposal['candidate_kind'],
            'goal' => $proposal['goal'],
            'operation' => $proposal['operation'],
            'conditions' => $proposal['conditions'],
            'measured_outputs' => $proposal['measured_outputs'],
            'possible_outcomes' => $proposal['possible_outcomes'],
            'resource_requirements' => $proposal['resource_requirements'],
            'required_permissions' => $proposal['required_permissions'],
            'permission_state' => $proposal['permission_state'] ?? 'NOT_ASSESSED',
            'availability' => $proposal['availability'],
            'unavailability_reasons' => $proposal['unavailability_reasons'],
            'safety_state' => $proposal['safety_state'],
            'reversibility' => $proposal['reversibility'] ?? ['status' => 'UNKNOWN'],
            'search_basis' => $proposal['search_basis'] ?? ['status' => 'NOT_SUPPLIED'],
            'source_refs' => $proposal['source_refs'] ?? [],
            'notes' => $proposal['notes'] ?? [],
        ];
    }

    /** @param array<string,mixed> $candidate @return array<string,mixed> */
    private function completeness(array $candidate): array
    {
        $missing = [];
        if ($candidate['resource_requirements'] === []) {
            $missing[] = 'resource_requirements';
        }
        if ($candidate['measured_outputs'] === []) {
            $missing[] = 'measured_outputs';
        }
        if ($candidate['possible_outcomes'] === []) {
            $missing[] = 'possible_outcomes';
        }
        if ($candidate['required_permissions'] === []
            && $candidate['permission_state'] === 'NOT_ASSESSED') {
            $missing[] = 'required_permissions_or_explicit_permission_state';
        }
        if ($candidate['search_basis'] === ['status' => 'NOT_SUPPLIED']) {
            $missing[] = 'search_basis';
        }
        if ($candidate['availability'] === 'UNKNOWN') {
            $missing[] = 'availability';
        }
        if ($candidate['safety_state'] === 'NOT_ASSESSED' || $candidate['safety_state'] === 'UNKNOWN') {
            $missing[] = 'safety_review';
        }
        return [
            'status' => $missing === [] ? 'COMPLETE_DECLARATION' : 'INCOMPLETE_DECLARATION',
            'missing_fields' => $missing,
        ];
    }

    private function canonicalJson(mixed $value): string
    {
        $json = json_encode($this->sortRecursively($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        if (!is_string($json)) {
            throw new InvalidArgumentException('AL267_CANONICAL_JSON_ENCODING_FAILED');
        }
        return $json;
    }

    private function sortRecursively(mixed $value): mixed
    {
        if (!is_array($value)) {
            return $value;
        }
        if (!array_is_list($value)) {
            ksort($value, SORT_STRING);
        }
        foreach ($value as $key => $child) {
            $value[$key] = $this->sortRecursively($child);
        }
        return $value;
    }
}
