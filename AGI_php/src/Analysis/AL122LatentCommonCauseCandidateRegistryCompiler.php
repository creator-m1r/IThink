<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Analysis;

use InvalidArgumentException;

/**
 * AL-AR04-272 — Evidence-linked candidate registry compiler for AL-122-07.
 *
 * It compiles externally supplied, domain-grounded mechanism proposals against
 * ready AL-271 intake cases. It does not infer a latent cause from co-occurrence,
 * estimate associations, rank candidates, compare models or mutate World Model.
 */
final class AL122LatentCommonCauseCandidateRegistryCompiler
{
    private const PARENT_FORMAT = 'ithink.al123-latent-factor-research-intake/1';
    private const OUTPUT_FORMAT = 'ithink.al122-latent-common-cause-candidate-registry/1';
    private const CANDIDATE_TYPES = [
        'PHYSICAL', 'BIOLOGICAL', 'SOCIAL', 'ORGANIZATIONAL',
        'TEMPORAL', 'MEASUREMENT', 'COMPUTATIONAL', 'UNKNOWN',
    ];
    private const TEMPORAL_POSITIONS = [
        'BEFORE_ALL_TARGETS', 'CONCURRENT_WITH_TARGETS',
        'AFTER_TARGETS', 'UNKNOWN',
    ];

    /**
     * @param array<string,mixed> $intake AL-271 signed-by-digest intake report
     * @param list<array<string,mixed>> $proposals domain-grounded candidate proposals
     * @param list<array<string,mixed>> $domainEvidence evidence provenance registry
     * @return array<string,mixed>
     */
    public function compile(array $intake, array $proposals, array $domainEvidence): array
    {
        $this->verifyIntake($intake);
        if (!array_is_list($proposals) || !array_is_list($domainEvidence)) {
            throw new InvalidArgumentException('AL272_INPUT_COLLECTIONS_MUST_BE_LISTS');
        }

        $cases = [];
        foreach ($intake['intake_cases'] as $case) {
            $cases[$case['intake_case_id']] = $case;
        }

        $evidenceIndex = [];
        foreach ($domainEvidence as $record) {
            if (!is_array($record)
                || !$this->nonEmpty($record['evidence_ref'] ?? null)
                || !$this->nonEmpty($record['source_id'] ?? null)
                || !$this->nonEmpty($record['independence_group'] ?? null)
                || !in_array($record['provenance_status'] ?? null, ['VERIFIED_PROVENANCE', 'UNVERIFIED_PROVENANCE'], true)) {
                throw new InvalidArgumentException('AL272_DOMAIN_EVIDENCE_RECORD_INVALID');
            }
            $ref = $record['evidence_ref'];
            if (isset($evidenceIndex[$ref])) {
                throw new InvalidArgumentException('AL272_DUPLICATE_DOMAIN_EVIDENCE_REF');
            }
            $evidenceIndex[$ref] = $record;
        }

        $seenProposalIds = [];
        $candidates = [];
        foreach ($proposals as $proposal) {
            if (!is_array($proposal)
                || !$this->nonEmpty($proposal['proposal_id'] ?? null)
                || !$this->nonEmpty($proposal['intake_case_id'] ?? null)) {
                throw new InvalidArgumentException('AL272_PROPOSAL_ID_OR_CASE_INVALID');
            }
            $proposalId = $proposal['proposal_id'];
            if (isset($seenProposalIds[$proposalId])) {
                throw new InvalidArgumentException('AL272_DUPLICATE_PROPOSAL_ID');
            }
            $seenProposalIds[$proposalId] = true;

            $caseId = $proposal['intake_case_id'];
            if (!isset($cases[$caseId])) {
                throw new InvalidArgumentException('AL272_UNKNOWN_INTAKE_CASE');
            }
            if ($cases[$caseId]['status'] !== 'READY_FOR_AL122_REVIEW_ONLY') {
                throw new InvalidArgumentException('AL272_INTAKE_CASE_NOT_READY');
            }

            $type = $proposal['candidate_type'] ?? null;
            if (!in_array($type, self::CANDIDATE_TYPES, true)) {
                throw new InvalidArgumentException('AL272_CANDIDATE_TYPE_INVALID');
            }
            foreach (['mechanism_statement', 'origin_ref'] as $field) {
                if (!$this->nonEmpty($proposal[$field] ?? null)) {
                    throw new InvalidArgumentException('AL272_REQUIRED_PROPOSAL_FIELD_MISSING');
                }
            }
            if (!in_array($proposal['origin_kind'] ?? null, ['DOMAIN_MECHANISM_RECORD', 'INDEPENDENT_SOURCE', 'EXPERT_REVIEW'], true)) {
                throw new InvalidArgumentException('AL272_CANDIDATE_ORIGIN_KIND_INVALID');
            }

            $targetDimensions = $this->validateTargetDimensions($proposal['target_dimensions'] ?? null, $cases[$caseId]);
            $paths = $this->validateInfluencePaths($proposal['hypothesized_influence_paths'] ?? null, $targetDimensions);
            $temporal = $proposal['temporal_position'] ?? null;
            if (!in_array($temporal, self::TEMPORAL_POSITIONS, true)) {
                throw new InvalidArgumentException('AL272_TEMPORAL_POSITION_INVALID');
            }
            $implications = $this->validateFalsifiableImplications($proposal['falsifiable_implications'] ?? null);

            $refs = $proposal['domain_evidence_refs'] ?? null;
            if (!is_array($refs) || !array_is_list($refs) || $refs === []) {
                throw new InvalidArgumentException('AL272_DOMAIN_EVIDENCE_REFS_REQUIRED');
            }
            $seenRefs = [];
            $resolvedEvidence = [];
            foreach ($refs as $ref) {
                if (!$this->nonEmpty($ref) || isset($seenRefs[$ref]) || !isset($evidenceIndex[$ref])) {
                    throw new InvalidArgumentException('AL272_DOMAIN_EVIDENCE_REF_UNRESOLVED_OR_DUPLICATE');
                }
                $seenRefs[$ref] = true;
                $resolvedEvidence[] = $evidenceIndex[$ref];
            }

            $verifiedGroups = [];
            $verifiedSources = [];
            foreach ($resolvedEvidence as $record) {
                if ($record['provenance_status'] === 'VERIFIED_PROVENANCE') {
                    $verifiedGroups[$record['independence_group']] = true;
                    $verifiedSources[$record['source_id']] = true;
                }
            }
            $evidenceStatus = count($verifiedGroups) >= 2 && count($verifiedSources) >= 2
                ? 'MULTI_SOURCE_PROVENANCE_VERIFIED'
                : (count($verifiedSources) >= 1 ? 'SINGLE_OR_NONINDEPENDENT_SOURCE_ONLY' : 'NO_VERIFIED_SOURCE_PROVENANCE');

            $temporalStatus = match ($temporal) {
                'BEFORE_ALL_TARGETS' => 'TEMPORALLY_COMPATIBLE_WITH_COMMON_CAUSE_CANDIDATE',
                'AFTER_TARGETS' => 'TEMPORALLY_INCOMPATIBLE_WITH_COMMON_CAUSE_ROLE',
                default => 'TEMPORAL_ORDER_UNRESOLVED',
            };
            $candidateStatus = $temporal === 'AFTER_TARGETS'
                ? 'RETAINED_AS_ALTERNATIVE_NOT_COMMON_CAUSE'
                : ($evidenceStatus === 'MULTI_SOURCE_PROVENANCE_VERIFIED'
                    && $temporal === 'BEFORE_ALL_TARGETS'
                    ? 'PROVENANCE_COMPLETE_CANDIDATE_UNRANKED'
                    : 'PROVISIONAL_CANDIDATE_REQUIRES_REVIEW');

            foreach ($paths as $pathRecord) {
                if (!isset($seenRefs[$pathRecord['domain_mechanism_ref']])) {
                    throw new InvalidArgumentException('AL272_INFLUENCE_PATH_EVIDENCE_REF_UNRESOLVED');
                }
            }
            usort($resolvedEvidence, static fn (array $a, array $b): int => strcmp($a['evidence_ref'], $b['evidence_ref']));
            $normalizedEvidenceRefs = array_keys($seenRefs);
            sort($normalizedEvidenceRefs, SORT_STRING);

            $candidateId = 'LFC-' . substr(hash('sha256', $this->canonicalJson([
                'intake_case_id' => $caseId,
                'proposal_id' => $proposalId,
                'candidate_type' => $type,
                'mechanism_statement' => $proposal['mechanism_statement'],
                'target_dimensions' => $targetDimensions,
                'origin_ref' => $proposal['origin_ref'],
            ])), 0, 24);

            $candidates[] = [
                'candidate_id' => $candidateId,
                'proposal_id' => $proposalId,
                'intake_case_id' => $caseId,
                'candidate_type' => $type,
                'mechanism_statement' => $proposal['mechanism_statement'],
                'origin_kind' => $proposal['origin_kind'],
                'origin_ref' => $proposal['origin_ref'],
                'target_dimensions' => $targetDimensions,
                'hypothesized_influence_paths' => $paths,
                'temporal_position' => $temporal,
                'temporal_status' => $temporalStatus,
                'falsifiable_implications' => $implications,
                'domain_evidence_refs' => $normalizedEvidenceRefs,
                'resolved_evidence' => $resolvedEvidence,
                'verified_source_count' => count($verifiedSources),
                'verified_independence_group_count' => count($verifiedGroups),
                'evidence_status' => $evidenceStatus,
                'candidate_status' => $candidateStatus,
                'ranking' => 'NOT_PERFORMED',
                'model_comparison' => 'NOT_PERFORMED',
                'causal_edges_created' => false,
                'latent_variable_entity_created' => false,
                'limitations' => [
                    'A_DOMAIN_PROPOSAL_IS_NOT_AN_OBSERVATION_OF_THE_LATENT_FACTOR',
                    'CO_OCCURRENCE_IN_AL271_DOES_NOT_ESTABLISH_ASSOCIATION_OR_CAUSATION',
                    'SOURCE_PROVENANCE_VERIFICATION_DOES_NOT_PROVE_SOURCE_CONTENT_IS_TRUE',
                    'A_CANDIDATE_WITH_FALSIFIABLE_IMPLICATIONS_IS_NOT_YET_EMPIRICALLY_TESTED',
                ],
            ];
        }

        usort($candidates, static fn (array $a, array $b): int => strcmp($a['candidate_id'], $b['candidate_id']));
        $result = [
            'format' => self::OUTPUT_FORMAT,
            'schema_version' => '1.0.0',
            'algorithm_id' => 'AL-AR04-272',
            'parent_intake_sha256' => $intake['intake_sha256'],
            'candidate_count' => count($candidates),
            'candidates' => $candidates,
            'routing' => [
                'candidate_generation_owner' => 'AL-122-07',
                'candidate_comparison_owner' => 'AL-122-08_NOT_PERFORMED',
                'measurement_and_selection_differentiation' => 'AL-122-02_03_04_AND_AL-130_REVIEW',
                'hypothesis_governance' => 'AL-131_GOVERNED_REVIEW_REQUIRED',
                'dynamic_state_estimation' => 'AL-164_ONLY_AFTER_CANDIDATE_AND_MODEL_CONTRACT',
                'measurement_construct_validity' => 'AL-210_WHEN_CONSTRUCT_CLAIMED',
            ],
            'epistemic_boundaries' => [
                'candidate_hypotheses_compiled' => count($candidates) > 0,
                'latent_factor_exists' => 'NOT_ESTABLISHED',
                'candidate_ranked' => false,
                'model_comparison_performed' => false,
                'causal_edges_created' => false,
                'world_model_mutated' => false,
                'knowledge_promoted' => false,
                'experiment_selected_or_authorized' => false,
                'experiment_executed' => false,
            ],
        ];
        $result['registry_sha256'] = hash('sha256', $this->canonicalJson($result));
        return $result;
    }

    private function verifyIntake(array $intake): void
    {
        if (($intake['format'] ?? null) !== self::PARENT_FORMAT
            || ($intake['algorithm_id'] ?? null) !== 'AL-AR04-271'
            || !is_string($intake['intake_sha256'] ?? null)) {
            throw new InvalidArgumentException('AL272_PARENT_INTAKE_INVALID');
        }
        $digest = $intake['intake_sha256'];
        $without = $intake;
        unset($without['intake_sha256']);
        if (preg_match('/^[a-f0-9]{64}$/D', $digest) !== 1
            || !hash_equals(hash('sha256', $this->canonicalJson($without)), $digest)) {
            throw new InvalidArgumentException('AL272_PARENT_INTAKE_DIGEST_MISMATCH');
        }
        if (!is_array($intake['intake_cases'] ?? null) || !array_is_list($intake['intake_cases'])) {
            throw new InvalidArgumentException('AL272_PARENT_CASES_INVALID');
        }
    }

    private function validateTargetDimensions(mixed $targets, array $case): array
    {
        if (!is_array($targets) || !array_is_list($targets) || count($targets) < 2) {
            throw new InvalidArgumentException('AL272_AT_LEAST_TWO_TARGET_DIMENSIONS_REQUIRED');
        }
        $available = [];
        foreach ($case['observed_dimensions'] as $dimension) {
            $key = $this->dimensionKey($dimension);
            $available[$key] = true;
        }
        $normalized = [];
        $seen = [];
        foreach ($targets as $target) {
            if (!is_array($target)
                || !$this->nonEmpty($target['variable_id'] ?? null)
                || !$this->nonEmpty($target['outcome_id'] ?? null)
                || !$this->nonEmpty($target['unit'] ?? null)) {
                throw new InvalidArgumentException('AL272_TARGET_DIMENSION_INVALID');
            }
            $key = $this->dimensionKey($target);
            if (isset($seen[$key]) || !isset($available[$key])) {
                throw new InvalidArgumentException('AL272_TARGET_DIMENSION_NOT_IN_INTAKE_CASE');
            }
            $seen[$key] = true;
            $normalized[] = [
                'variable_id' => $target['variable_id'],
                'outcome_id' => $target['outcome_id'],
                'unit' => $target['unit'],
            ];
        }
        if (count($normalized) < 2) {
            throw new InvalidArgumentException('AL272_AT_LEAST_TWO_TARGET_DIMENSIONS_REQUIRED');
        }
        usort($normalized, fn (array $a, array $b): int => strcmp($this->dimensionKey($a), $this->dimensionKey($b)));
        return $normalized;
    }

    private function validateInfluencePaths(mixed $paths, array $targets): array
    {
        if (!is_array($paths) || !array_is_list($paths) || count($paths) !== count($targets)) {
            throw new InvalidArgumentException('AL272_INFLUENCE_PATHS_MUST_COVER_EACH_TARGET');
        }
        $targetKeys = [];
        foreach ($targets as $target) $targetKeys[$this->dimensionKey($target)] = true;
        $seen = [];
        $normalized = [];
        foreach ($paths as $path) {
            if (!is_array($path) || !$this->nonEmpty($path['target_variable_id'] ?? null)
                || !$this->nonEmpty($path['path_statement'] ?? null)
                || !$this->nonEmpty($path['domain_mechanism_ref'] ?? null)) {
                throw new InvalidArgumentException('AL272_INFLUENCE_PATH_INVALID');
            }
            $matches = array_values(array_filter($targets, static fn (array $t): bool => $t['variable_id'] === $path['target_variable_id']));
            if (count($matches) !== 1) {
                throw new InvalidArgumentException('AL272_INFLUENCE_PATH_TARGET_MISMATCH');
            }
            $key = $this->dimensionKey($matches[0]);
            if (isset($seen[$key])) throw new InvalidArgumentException('AL272_DUPLICATE_INFLUENCE_PATH');
            $seen[$key] = true;
            $normalized[] = [
                'target_variable_id' => $path['target_variable_id'],
                'path_statement' => $path['path_statement'],
                'domain_mechanism_ref' => $path['domain_mechanism_ref'],
            ];
        }
        if (count($seen) !== count($targetKeys)) {
            throw new InvalidArgumentException('AL272_INFLUENCE_PATHS_MUST_COVER_EACH_TARGET');
        }
        usort($normalized, static fn (array $a, array $b): int => strcmp($a['target_variable_id'], $b['target_variable_id']));
        return $normalized;
    }

    private function validateFalsifiableImplications(mixed $implications): array
    {
        if (!is_array($implications) || !array_is_list($implications) || $implications === []) {
            throw new InvalidArgumentException('AL272_FALSIFIABLE_IMPLICATION_REQUIRED');
        }
        $seen = [];
        $normalized = [];
        foreach ($implications as $item) {
            if (!is_array($item) || !$this->nonEmpty($item['implication_id'] ?? null)
                || !$this->nonEmpty($item['description'] ?? null)
                || !$this->nonEmpty($item['observation_that_would_count_against_candidate'] ?? null)) {
                throw new InvalidArgumentException('AL272_FALSIFIABLE_IMPLICATION_INVALID');
            }
            $id = $item['implication_id'];
            if (isset($seen[$id])) throw new InvalidArgumentException('AL272_DUPLICATE_IMPLICATION_ID');
            $seen[$id] = true;
            $normalized[] = [
                'implication_id' => $id,
                'description' => $item['description'],
                'observation_that_would_count_against_candidate' => $item['observation_that_would_count_against_candidate'],
            ];
        }
        usort($normalized, static fn (array $a, array $b): int => strcmp($a['implication_id'], $b['implication_id']));
        return $normalized;
    }

    private function dimensionKey(array $dimension): string
    {
        return $this->canonicalJson([
            'variable_id' => $dimension['variable_id'] ?? null,
            'outcome_id' => $dimension['outcome_id'] ?? null,
            'unit' => $dimension['unit'] ?? null,
        ]);
    }

    private function nonEmpty(mixed $value): bool
    {
        return is_string($value) && trim($value) !== '';
    }

    private function canonicalJson(mixed $value): string
    {
        $sort = function (mixed $item) use (&$sort): mixed {
            if (!is_array($item)) return $item;
            if (!array_is_list($item)) ksort($item, SORT_STRING);
            foreach ($item as $key => $child) $item[$key] = $sort($child);
            return $item;
        };
        $json = json_encode($sort($value), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        if (!is_string($json)) throw new InvalidArgumentException('AL272_CANONICAL_JSON_FAILED');
        return $json;
    }
}
