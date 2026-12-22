<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

use Throwable;

/**
 * AL-AR04-261 — Independent Scientific Claim Assessment.
 *
 * This is a bounded orchestration and evidence-gating layer. It does not
 * implement a new causal estimator, statistical engine, evidence synthesizer,
 * measurement model, competing-hypothesis matrix or knowledge repository.
 * Those responsibilities remain with the existing AL-123, AL-037, AL-053,
 * AL-054, AL-070, AL-231 and AL-239 algorithms and their adapters.
 */
final class IndependentScientificClaimAssessment
{
    public const VERSION = 'AL-AR04-261-PHP-0.1.0';
    public const SCHEMA_ID = 'ithink.independent-scientific-claim-assessment';

    private const DIMENSIONS = [
        'claim_operationalization',
        'provenance_and_protocol_fidelity',
        'measurement_validity_and_uncertainty',
        'sampling_and_selection',
        'statistical_inference_and_robustness',
        'causal_identification',
        'competing_explanations_and_falsifiers',
        'cross_study_evidence_and_independence',
        'replication_and_reproducibility_scope',
        'applicability_and_transportability',
    ];

    public function __construct(
        private readonly ScientificClaimAssessmentProvider $provider,
        private readonly ScientificReproductionReportVerifier $reproductionReportVerifier,
        private readonly ScientificAssessmentPlanVerifier $assessmentPlanVerifier
    ) {
    }

    /** @param array<string,mixed> $input @return array<string,mixed> */
    public function assess(array $input): array
    {
        foreach (['claim', 'al260_report', 'al260_attestation', 'evidence_bundle', 'assessment_context'] as $field) {
            if (!array_key_exists($field, $input)) {
                return $this->report('INCONCLUSIVE', 'AL261_REQUIRED_FIELD_MISSING', [
                    'field' => $field,
                ]);
            }
        }

        $claim = $this->toArray($input['claim']);
        $al260 = $this->toArray($input['al260_report']);
        $al260Attestation = $this->toArray($input['al260_attestation']);
        $bundle = $this->toArray($input['evidence_bundle']);
        $context = $this->toArray($input['assessment_context']);
        if ($claim === null || $al260 === null || $al260Attestation === null || $bundle === null || $context === null) {
            return $this->report('INVALID_EVIDENCE', 'AL261_INPUT_OBJECT_INVALID');
        }

        $claimValidation = $this->validateClaim($claim);
        if ($claimValidation !== null) {
            return $this->report('INVALID_EVIDENCE', $claimValidation);
        }
        $al260Validation = $this->validateAl260Report($al260);
        if ($al260Validation !== null) {
            return $this->report('INVALID_EVIDENCE', $al260Validation);
        }
        try {
            $attestation = $this->reproductionReportVerifier->verifyReport($al260, $al260Attestation);
        } catch (Throwable $error) {
            return $this->report('INCONCLUSIVE', 'AL261_AL260_ATTESTATION_VERIFIER_UNAVAILABLE', [
                'exception_type' => $error::class,
            ]);
        }
        if (($attestation['status'] ?? null) !== 'VERIFIED'
            || ($attestation['report_sha256'] ?? null) !== ($al260['report_sha256'] ?? null)
            || !is_string($attestation['provider_id'] ?? null)
            || trim($attestation['provider_id']) === ''
            || !is_string($attestation['provider_version'] ?? null)
            || trim($attestation['provider_version']) === '') {
            return $this->report(
                in_array($attestation['status'] ?? null, ['UNAVAILABLE', 'INDETERMINATE'], true)
                    ? 'INCONCLUSIVE' : 'INVALID_EVIDENCE',
                'AL261_AL260_EXTERNAL_ATTESTATION_NOT_VERIFIED',
                ['attestation' => $attestation]
            );
        }

        $bundleValidation = $this->validateEvidenceBundle($bundle);
        if ($bundleValidation !== null) {
            return $this->report('INVALID_EVIDENCE', $bundleValidation);
        }
        $contextValidation = $this->validateContext($context);
        if ($contextValidation !== null) {
            return $this->report('INVALID_EVIDENCE', $contextValidation);
        }
        $planAttestation = null;
        if ($context['review_mode'] === 'CONFIRMATORY') {
            $plan = $context['assessment_plan'];
            $planAttestation = $context['assessment_plan_attestation'] ?? null;
            if (!is_array($planAttestation)) {
                return $this->report('INCONCLUSIVE', 'AL261_CONFIRMATORY_PLAN_ATTESTATION_MISSING');
            }
            try {
                $planVerification = $this->assessmentPlanVerifier->verifyPlan($plan, $planAttestation);
            } catch (Throwable $error) {
                return $this->report('INCONCLUSIVE', 'AL261_CONFIRMATORY_PLAN_VERIFIER_UNAVAILABLE', [
                    'exception_type' => $error::class,
                ]);
            }
            if (($planVerification['status'] ?? null) !== 'VERIFIED'
                || ($planVerification['plan_sha256'] ?? null) !== ($plan['plan_sha256'] ?? null)
                || !is_string($planVerification['provider_id'] ?? null)
                || trim($planVerification['provider_id']) === ''
                || !is_string($planVerification['provider_version'] ?? null)
                || trim($planVerification['provider_version']) === '') {
                return $this->report(
                    in_array($planVerification['status'] ?? null, ['UNAVAILABLE', 'INDETERMINATE'], true)
                        ? 'INCONCLUSIVE' : 'INVALID_EVIDENCE',
                    'AL261_CONFIRMATORY_PLAN_NOT_INDEPENDENTLY_VERIFIED',
                    ['plan_verification' => $planVerification]
                );
            }
        }

        $scope = $al260['evidence']['scope'] ?? [];
        $experimentId = $scope['experiment_id'] ?? null;
        if (!is_string($experimentId) || trim($experimentId) === '') {
            return $this->report('INVALID_EVIDENCE', 'AL261_AL260_EXPERIMENT_SCOPE_MISSING');
        }

        $assessmentContext = $context;
        $assessmentContext['al260_external_attestation'] = $attestation;
        $assessmentContext['confirmatory_plan_attestation'] = $planAttestation;
        $assessmentContext['computational_reproduction'] = [
            'al260_verdict' => $al260['verdict'],
            'experiment_id' => $experimentId,
            'replay_plan_id' => $scope['replay_plan_id'] ?? null,
            'replay_plan_sha256' => $scope['replay_plan_sha256'] ?? null,
            'report_sha256' => $al260['report_sha256'],
            'interpretation' => 'Same-data computational reproduction only; not an independent replication and not proof of claim truth.',
        ];
        $assessmentContext['evidence_bundle'] = $bundle;

        $knownEvidence = [];
        foreach ($bundle['evidence_items'] as $item) {
            $knownEvidence[$item['evidence_id'] . '@' . $item['version']] = $item;
        }

        $assessments = [];
        foreach (self::DIMENSIONS as $dimension) {
            try {
                $assessment = $this->provider->assessDimension(
                    $dimension,
                    $claim,
                    $assessmentContext
                );
            } catch (Throwable $error) {
                $assessments[$dimension] = [
                    'dimension' => $dimension,
                    'status' => 'INDETERMINATE',
                    'provider_id' => 'UNAVAILABLE',
                    'provider_version' => 'UNKNOWN',
                    'findings' => [],
                    'evidence_refs' => [],
                    'assumptions' => [],
                    'limitations' => ['Provider exception: ' . $error::class],
                    'error' => 'AL261_ASSESSMENT_PROVIDER_EXCEPTION',
                ];
                continue;
            }
            $assessments[$dimension] = $this->normalizeAssessment($dimension, $assessment, $knownEvidence, $claim['claim_type']);
        }

        $verdict = $this->deriveVerdict($assessments);
        $report = $this->report($verdict, null, [
            'claim_id' => $claim['claim_id'],
            'claim_version' => $claim['version'],
            'claim_type' => $claim['claim_type'],
            'experiment_id' => $experimentId,
            'al260_verdict' => $al260['verdict'],
            'dimension_count' => count(self::DIMENSIONS),
            'assessment_count' => count($assessments),
        ], [
            'claim' => $claim,
            'computational_reproduction' => $assessmentContext['computational_reproduction'],
            'dimension_assessments' => array_values($assessments),
            'evidence_bundle' => $bundle,
            'assessment_context' => $context,
        ]);

        return $report;
    }

    /** @return string|null */
    private function validateClaim(array $claim): ?string
    {
        foreach (['claim_id', 'version', 'statement', 'claim_type', 'scope'] as $field) {
            if (!array_key_exists($field, $claim)) {
                return 'AL261_CLAIM_FIELD_MISSING:' . $field;
            }
        }
        foreach (['claim_id', 'version', 'statement'] as $field) {
            if (!is_string($claim[$field]) || trim($claim[$field]) === '') {
                return 'AL261_CLAIM_FIELD_INVALID:' . $field;
            }
        }
        if (!in_array($claim['claim_type'], [
            'DESCRIPTIVE', 'ASSOCIATIONAL', 'PREDICTIVE', 'CAUSAL', 'MECHANISTIC', 'GENERALIZING',
        ], true)) {
            return 'AL261_CLAIM_TYPE_INVALID';
        }
        if (!is_array($claim['scope']) || $claim['scope'] === []) {
            return 'AL261_CLAIM_SCOPE_REQUIRED';
        }
        if (!isset($claim['operational_definitions']) || !is_array($claim['operational_definitions'])
            || $claim['operational_definitions'] === []) {
            return 'AL261_OPERATIONAL_DEFINITIONS_REQUIRED';
        }
        if (!isset($claim['predictions']) || !is_array($claim['predictions'])
            || !isset($claim['falsifiers']) || !is_array($claim['falsifiers'])) {
            return 'AL261_PREDICTIONS_AND_FALSIFIERS_REQUIRED';
        }
        return null;
    }

    private function validateAl260Report(array $report): ?string
    {
        if (($report['schema_id'] ?? null) !== IndependentScientificReproductionComparator::SCHEMA_ID
            || ($report['comparator_version'] ?? null) !== IndependentScientificReproductionComparator::VERSION) {
            return 'AL261_AL260_SCHEMA_OR_VERSION_INVALID';
        }
        if (!in_array($report['verdict'] ?? null, [
            'REPRODUCED', 'PARTIAL', 'NOT_REPRODUCED', 'INCONCLUSIVE', 'INVALID_EVIDENCE',
        ], true)) {
            return 'AL261_AL260_VERDICT_INVALID';
        }
        if (!is_string($report['report_sha256'] ?? null)
            || !preg_match('/^[a-f0-9]{64}$/D', $report['report_sha256'])) {
            return 'AL261_AL260_REPORT_DIGEST_MISSING_OR_INVALID';
        }
        $copy = $report;
        unset($copy['report_sha256']);
        try {
            $expected = hash('sha256', ReplayPlanValidator::canonicalJson($copy));
        } catch (Throwable) {
            return 'AL261_AL260_REPORT_CANONICALIZATION_FAILED';
        }
        if (!hash_equals($expected, $report['report_sha256'])) {
            return 'AL261_AL260_REPORT_DIGEST_MISMATCH';
        }
        $claims = $report['claims'] ?? null;
        if (!is_array($claims)
            || ($claims['scientific_validity_verified'] ?? null) !== false
            || ($claims['hypothesis_truth_established'] ?? null) !== false
            || ($claims['knowledge_promoted'] ?? null) !== false
            || ($claims['authorization_granted'] ?? null) !== false) {
            return 'AL261_AL260_EPISTEMIC_BOUNDARY_INVALID';
        }
        if (!is_array($report['evidence']['scope'] ?? null)) {
            return 'AL261_AL260_SCOPE_INVALID';
        }
        return null;
    }

    private function validateEvidenceBundle(array $bundle): ?string
    {
        if (!isset($bundle['evidence_items']) || !is_array($bundle['evidence_items'])
            || !array_is_list($bundle['evidence_items']) || $bundle['evidence_items'] === []) {
            return 'AL261_EVIDENCE_ITEMS_REQUIRED';
        }
        $seen = [];
        foreach ($bundle['evidence_items'] as $item) {
            if (!is_array($item)
                || !isset($item['evidence_id'], $item['version'], $item['evidence_kind'], $item['provenance_ref'])
                || !is_string($item['evidence_id']) || trim($item['evidence_id']) === ''
                || !is_string($item['version']) || trim($item['version']) === ''
                || !is_string($item['evidence_kind']) || trim($item['evidence_kind']) === ''
                || !is_string($item['provenance_ref']) || trim($item['provenance_ref']) === '') {
                return 'AL261_EVIDENCE_ITEM_INVALID';
            }
            $key = $item['evidence_id'] . '@' . $item['version'];
            if (isset($seen[$key])) {
                return 'AL261_DUPLICATE_EVIDENCE_VERSION';
            }
            $seen[$key] = true;
            if (!isset($item['source_independence_group']) || !is_string($item['source_independence_group'])
                || trim($item['source_independence_group']) === '') {
                return 'AL261_SOURCE_INDEPENDENCE_GROUP_REQUIRED';
            }
            if (!isset($item['evidence_status']) || !in_array($item['evidence_status'], [
                'VERIFIED', 'UNVERIFIED', 'DISPUTED', 'REJECTED', 'UNKNOWN',
            ], true)) {
                return 'AL261_EVIDENCE_STATUS_INVALID';
            }
        }
        return null;
    }

    private function validateContext(array $context): ?string
    {
        foreach (['assessment_id', 'assessment_version', 'review_mode', 'assessment_plan'] as $field) {
            if (!isset($context[$field])) {
                return 'AL261_CONTEXT_FIELD_MISSING:' . $field;
            }
        }
        if (!is_string($context['assessment_id']) || trim($context['assessment_id']) === ''
            || !is_string($context['assessment_version']) || trim($context['assessment_version']) === ''
            || !in_array($context['review_mode'], ['EXPLORATORY', 'CONFIRMATORY', 'RETROSPECTIVE'], true)
            || !is_array($context['assessment_plan'])) {
            return 'AL261_CONTEXT_INVALID';
        }
        if ($context['review_mode'] === 'CONFIRMATORY') {
            $plan = $context['assessment_plan'];
            if (($plan['frozen_before_result_review'] ?? null) !== true
                || !is_string($plan['plan_sha256'] ?? null)
                || !preg_match('/^[a-f0-9]{64}$/D', $plan['plan_sha256'])) {
                return 'AL261_CONFIRMATORY_PLAN_NOT_FROZEN';
            }
            $copy = $plan;
            unset($copy['plan_sha256']);
            try {
                $expected = hash('sha256', ReplayPlanValidator::canonicalJson($copy));
            } catch (Throwable) {
                return 'AL261_CONFIRMATORY_PLAN_CANONICALIZATION_FAILED';
            }
            if (!hash_equals($expected, $plan['plan_sha256'])) {
                return 'AL261_CONFIRMATORY_PLAN_DIGEST_MISMATCH';
            }
            foreach (['preregistered_at', 'result_review_started_at'] as $timeField) {
                if (!is_string($plan[$timeField] ?? null)
                    || !preg_match('/^\\d{4}-\\d{2}-\\d{2}T\\d{2}:\\d{2}:\\d{2}(?:\\.\\d+)?(?:Z|[+-]\\d{2}:\\d{2})$/D', $plan[$timeField])) {
                    return 'AL261_CONFIRMATORY_PLAN_TIME_INVALID';
                }
            }
            try {
                $registered = new \DateTimeImmutable($plan['preregistered_at']);
                $reviewStarted = new \DateTimeImmutable($plan['result_review_started_at']);
                if ($registered >= $reviewStarted) {
                    return 'AL261_CONFIRMATORY_PLAN_NOT_PREREGISTERED';
                }
            } catch (Throwable) {
                return 'AL261_CONFIRMATORY_PLAN_TIME_INVALID';
            }
        }
        return null;
    }

    private function normalizeAssessment(string $dimension, mixed $assessment, array $knownEvidence, string $claimType): array
    {
        if (!is_array($assessment)) {
            return [
                'dimension' => $dimension, 'status' => 'INDETERMINATE',
                'provider_id' => 'INVALID_PROVIDER_RESULT', 'provider_version' => 'UNKNOWN',
                'findings' => [], 'evidence_refs' => [], 'assumptions' => [],
                'limitations' => ['Provider returned a non-array result.'],
            ];
        }
        $status = $assessment['status'] ?? null;
        $validStatus = in_array($status, ['PASS', 'CONCERN', 'FAIL', 'INDETERMINATE', 'NOT_APPLICABLE'], true);
        $providerValid = is_string($assessment['provider_id'] ?? null)
            && trim($assessment['provider_id']) !== ''
            && is_string($assessment['provider_version'] ?? null)
            && trim($assessment['provider_version']) !== '';
        $arraysValid = is_array($assessment['findings'] ?? null)
            && array_is_list($assessment['findings'])
            && is_array($assessment['evidence_refs'] ?? null)
            && array_is_list($assessment['evidence_refs'])
            && is_array($assessment['assumptions'] ?? null)
            && array_is_list($assessment['assumptions'])
            && is_array($assessment['limitations'] ?? null)
            && array_is_list($assessment['limitations']);
        foreach (['findings', 'evidence_refs', 'assumptions', 'limitations'] as $listField) {
            if (is_array($assessment[$listField] ?? null)) {
                foreach ($assessment[$listField] as $entry) {
                    if (!is_string($entry) || trim($entry) === '') {
                        $arraysValid = false;
                    }
                }
            }
        }
        if (!$validStatus || !$providerValid || !$arraysValid) {
            return [
                'dimension' => $dimension, 'status' => 'INDETERMINATE',
                'provider_id' => 'INVALID_PROVIDER_RESULT', 'provider_version' => 'UNKNOWN',
                'findings' => [], 'evidence_refs' => [], 'assumptions' => [],
                'limitations' => ['Provider result schema invalid.'],
            ];
        }
        if ($status === 'NOT_APPLICABLE'
            && (!is_string($assessment['not_applicable_reason'] ?? null)
                || trim($assessment['not_applicable_reason']) === '')) {
            $status = 'INDETERMINATE';
        }
        $normalizedRefs = [];
        foreach ($assessment['evidence_refs'] as $reference) {
            if (!is_string($reference) || !isset($knownEvidence[$reference])) {
                $status = 'INDETERMINATE';
                continue;
            }
            $normalizedRefs[$reference] = true;
            if ($status === 'PASS' && ($knownEvidence[$reference]['evidence_status'] ?? null) !== 'VERIFIED') {
                $status = 'INDETERMINATE';
            }
        }
        if ($status === 'PASS' && $normalizedRefs === []) {
            $status = 'INDETERMINATE';
        }
        if (($assessment['status'] ?? null) === 'NOT_APPLICABLE') {
            if ($dimension !== 'causal_identification'
                || $claimType === 'CAUSAL'
                || ($assessment['not_applicable_reason'] ?? null) !== 'CLAIM_TYPE_NOT_CAUSAL') {
                $status = 'INDETERMINATE';
            }
        }
        $algorithmArtifacts = [];
        $limitations = array_values($assessment['limitations']);
        if (array_key_exists('matrix_report', $assessment)) {
            $matrixReport = $assessment['matrix_report'];
            $validMatrixArtifact = $dimension === 'competing_explanations_and_falsifiers'
                && $assessment['provider_id'] === 'AL-AR04-231'
                && $assessment['provider_version'] === '1.0.0'
                && is_array($matrixReport)
                && ($matrixReport['analysis_contract'] ?? null) === 'AL-AR04-231'
                && ($matrixReport['analysis_version'] ?? null) === '1.0.0'
                && is_string($matrixReport['matrix_version'] ?? null)
                && trim($matrixReport['matrix_version']) !== ''
                && ($matrixReport['execution_authorized'] ?? null) === false
                && ($matrixReport['decision'] ?? null) === 'NO_HYPOTHESIS_SELECTED'
                && ($matrixReport['ranking'] ?? null) === null
                && ($matrixReport['probabilities'] ?? null) === null
                && is_array($matrixReport['hypotheses'] ?? null)
                && array_is_list($matrixReport['hypotheses'])
                && count($matrixReport['hypotheses']) >= 2
                && is_array($matrixReport['evidence'] ?? null)
                && array_is_list($matrixReport['evidence'])
                && $matrixReport['evidence'] !== []
                && is_array($matrixReport['matrix'] ?? null)
                && array_is_list($matrixReport['matrix'])
                && $matrixReport['matrix'] !== [];
            if ($validMatrixArtifact) {
                $algorithmArtifacts['al231_matrix_report'] = $matrixReport;
            } else {
                $status = 'INDETERMINATE';
                $limitations[] = 'AL-231 matrix artifact failed identity or epistemic-boundary validation and was not retained.';
            }
        }
        return [
            'dimension' => $dimension,
            'status' => $status,
            'provider_id' => $assessment['provider_id'],
            'provider_version' => $assessment['provider_version'],
            'findings' => array_values($assessment['findings']),
            'evidence_refs' => array_keys($normalizedRefs),
            'assumptions' => array_values($assessment['assumptions']),
            'limitations' => $limitations,
            'algorithm_artifacts' => $algorithmArtifacts,
            'not_applicable_reason' => $assessment['not_applicable_reason'] ?? null,
        ];
    }

    private function deriveVerdict(array $assessments): string
    {
        $statuses = array_column($assessments, 'status');
        if (in_array('FAIL', $statuses, true)) {
            return 'INSUFFICIENT_SUPPORT';
        }
        if (in_array('INDETERMINATE', $statuses, true)) {
            return 'INCONCLUSIVE';
        }
        if (in_array('CONCERN', $statuses, true)) {
            return 'SUPPORTED_WITH_LIMITATIONS';
        }
        if (in_array('PASS', $statuses, true) && array_diff($statuses, ['PASS', 'NOT_APPLICABLE']) === []) {
            return 'SUPPORTED_WITHIN_DECLARED_SCOPE';
        }
        return 'INCONCLUSIVE';
    }

    private function report(string $verdict, ?string $error, array $details = [], array $evidence = []): array
    {
        $report = [
            'schema_id' => self::SCHEMA_ID,
            'schema_version' => '1.0.0',
            'assessment_version' => self::VERSION,
            'verdict' => $verdict,
            'error' => $error,
            'details' => $details,
            'evidence' => $evidence,
            'claims' => [
                'claim_supported_within_declared_scope' => $verdict === 'SUPPORTED_WITHIN_DECLARED_SCOPE',
                'claim_supported_with_limitations' => $verdict === 'SUPPORTED_WITH_LIMITATIONS',
                'claim_truth_established' => false,
                'causality_established_without_identification' => false,
                'universal_generalization_established' => false,
                'knowledge_promoted' => false,
                'authorization_granted' => false,
                'execution_performed' => false,
            ],
        ];
        try {
            $report['report_sha256'] = hash('sha256', ReplayPlanValidator::canonicalJson($report));
        } catch (Throwable) {
            // A digest is intentionally omitted if canonicalization fails.
        }
        return $report;
    }

    private function toArray(mixed $value): ?array
    {
        if (is_object($value)) {
            $value = get_object_vars($value);
        }
        return is_array($value) ? $value : null;
    }
}
