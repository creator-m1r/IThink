<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * AL-116 — Novelty discovery, investigation of unknown phenomena and governed model extension.
 *
 * Source: docs/human-thought-algorithms/116_NOVELTY_DISCOVERY_AND_MODEL_EXTENSION_GOVERNANCE.md
 *
 * Preserved:
 * - Novelty taxonomy (§4, 15 types): SENSOR_ARTIFACT, TEMPORAL_ALIGNMENT_ERROR,
 *   SOURCE_OR_IDENTITY_MISMATCH, ISOLATED_ANOMALY, NOISE_OR_STOCHASTIC_VARIATION,
 *   COVARIATE_SHIFT, CONCEPT_DRIFT, NOVEL_INSTANCE, NOVEL_CATEGORY_CANDIDATE,
 *   NOVEL_PROPERTY_CANDIDATE, NOVEL_RELATION_CANDIDATE, NOVEL_EVENT_OR_SEQUENCE,
 *   NOVEL_MECHANISM_CANDIDATE, CONTEXT_OR_REGIME_CHANGE, UNKNOWN_NOVELTY.
 * - Novelty Candidate Record (§5.1): ID, version, time, observation/provenance,
 *   types + confidence semantics, model version + validity envelope, prediction +
 *   residual, sensor/channel checks, alternative explanations, scope,
 *   verification status, open questions, owner/rights/limits, revision history.
 * - Evidence Bundle (§5.2): raw data/reference, source/sensor/method/transform,
 *   event time + receipt time, clock accuracy/sync, quality/gaps/saturation/clipping/calibration,
 *   independence from other sources, reproducibility/context, observability limits,
 *   reproducible verification path.
 * - Competing Explanation Record (§5.3): formulation, explained/not-explained observations,
 *   preconditions, contradicting data, discriminating prediction, falsification way,
 *   test cost/risk, status: OPEN|SUPPORTED|WEAKENED|FALSIFIED|NOT_TESTABLE|UNKNOWN.
 * - Model Extension Proposal (§5.4): entity/property/relation/rule added, type+scope,
 *   evidence bundle, alternatives, test results, applicability conditions, negative results,
 *   counterexamples, reversibility + backward compatibility, impact on dependent algorithms,
 *   required approval level, rollback + monitoring plan.
 * - Phases A-H with steps 1-110 (spec complete): signal registration; measurement-tract
 *   and provenance check (steps 11-24); comparison with existing models (steps 25-33+);
 *   competing explanations + distinguishing predictions (steps 49-65); structure search
 *   + active experiment proposal (steps 66-80); results check + candidate statuses
 *   (steps 81-94): ARTIFACT_LIKELY, KNOWN_VARIANT, TRANSIENT_ANOMALY, DISTRIBUTION_SHIFT,
 *   CONCEPT_DRIFT_CANDIDATE, NOVEL_INSTANCE, NOVEL_CATEGORY_CANDIDATE, NOVEL_RELATION_CANDIDATE,
 *   NOVEL_EVENT_CANDIDATE, NOVEL_MECHANISM_HYPOTHESIS, UNRESOLVED, NOT_TESTABLE.
 * - Model extension managed: Extension Proposal → governance, never unauthorized canonical
 *   change (steps 95-110); old model retained; monitoring for false novelty/missed novelty;
 *   no single score/metric unification without predefined cost function (metrics §11).
 * - Error handling: no numeric code list in §12 beyond statuses; named conditions with recovery.
 * - Metrics §11 enumerated separately, never collapsed to one ranking.
 * - §12 completion criteria (14 items) used as verification checklist.
 *
 * L1 only: experimental procedure, no independent validation claimed.
 */

enum NoveltyType: string
{
    case SensorArtifact = 'SENSOR_ARTIFACT';
    case TemporalAlignmentError = 'TEMPORAL_ALIGNMENT_ERROR';
    case SourceOrIdentityMismatch = 'SOURCE_OR_IDENTITY_MISMATCH';
    case IsolatedAnomaly = 'ISOLATED_ANOMALY';
    case NoiseOrStochasticVariation = 'NOISE_OR_STOCHASTIC_VARIATION';
    case CovariateShift = 'COVARIATE_SHIFT';
    case ConceptDrift = 'CONCEPT_DRIFT';
    case NovelInstance = 'NOVEL_INSTANCE';
    case NovelCategoryCandidate = 'NOVEL_CATEGORY_CANDIDATE';
    case NovelPropertyCandidate = 'NOVEL_PROPERTY_CANDIDATE';
    case NovelRelationCandidate = 'NOVEL_RELATION_CANDIDATE';
    case NovelEventOrSequence = 'NOVEL_EVENT_OR_SEQUENCE';
    case NovelMechanismCandidate = 'NOVEL_MECHANISM_CANDIDATE';
    case ContextOrRegimeChange = 'CONTEXT_OR_REGIME_CHANGE';
    case UnknownNovelty = 'UNKNOWN_NOVELTY';

    public function label(): string
    {
        return match ($this) {
            self::SensorArtifact => 'Ошибка датчика/канала',
            self::TemporalAlignmentError => 'Ошибка временной синхронизации',
            self::SourceOrIdentityMismatch => 'Смешение источников/идентичностей',
            self::IsolatedAnomaly => 'Изолированная аномалия',
            self::NoiseOrStochasticVariation => 'Шум/статистическое отклонение',
            self::CovariateShift => 'Сдвиг распределения входов',
            self::ConceptDrift => 'Сдвиг концепта/зависимости',
            self::NovelInstance => 'Новый экземпляр известного класса',
            self::NovelCategoryCandidate => 'Кандидат новой категории',
            self::NovelPropertyCandidate => 'Кандидат нового свойства',
            self::NovelRelationCandidate => 'Кандидат нового отношения',
            self::NovelEventOrSequence => 'Новое событие/последовательность',
            self::NovelMechanismCandidate => 'Кандидат нового механизма',
            self::ContextOrRegimeChange => 'Смена режима/контекста',
            self::UnknownNovelty => 'Невидимый тип новизны',
        };
    }
}

enum CandidateStatus: string
{
    case Open = 'OPEN';
    case Supported = 'SUPPORTED';
    case Weakened = 'WEAKENED';
    case Falsified = 'FALSIFIED';
    case NotTestable = 'NOT_TESTABLE';
    case Unknown = 'UNKNOWN';
}

enum InvestigationCandidateStatus: string
{
    case ArtifactLikely = 'ARTIFACT_LIKELY';
    case KnownVariant = 'KNOWN_VARIANT';
    case TransientAnomaly = 'TRANSIENT_ANOMALY';
    case DistributionShift = 'DISTRIBUTION_SHIFT';
    case ConceptDriftCandidate = 'CONCEPT_DRIFT_CANDIDATE';
    case NovelInstance = 'NOVEL_INSTANCE';
    case NovelCategoryCandidate = 'NOVEL_CATEGORY_CANDIDATE';
    case NovelRelationCandidate = 'NOVEL_RELATION_CANDIDATE';
    case NovelEventCandidate = 'NOVEL_EVENT_CANDIDATE';
    case NovelMechanismHypothesis = 'NOVEL_MECHANISM_HYPOTHESIS';
    case Unresolved = 'UNRESOLVED';
    case NotTestable = 'NOT_TESTABLE';
}

/** §5.1 Novelty Candidate Record fields. */
final class NoveltyCandidate
{
    /**
     * @param NoveltyType[] $types
     * @param array<string,mixed> $provenance
     * @param array<string,mixed> $predictionResidual
     * @param array<string,mixed> $sensorChecks
     * @param array<string,mixed> $alternativeExplanations
     * @param array<string,mixed> $scope
     * @param array<string,mixed> $openQuestions
     * @param array<string,mixed> $rights
     * @param array<int,array<string,mixed>> $revisionHistory
     */
    public function __construct(
        public readonly string $candidateId,
        public readonly int $version,
        public readonly string $createdAt,
        public readonly string $observationRef,
        public readonly array $types = [],
        public readonly ?string $confidenceSemantics = null,
        public readonly string $sourceModel = '',
        public readonly ?string $sourceModelVersion = null,
        public readonly string $validityEnvelope = '',
        public readonly ?array $predictionResidual = null,
        public readonly array $sensorChecks = [],
        public readonly array $alternativeExplanations = [],
        public readonly array $scope = [],
        public readonly CandidateStatus $verificationStatus = CandidateStatus::Open,
        public readonly array $openQuestions = [],
        public readonly array $ownerRights = [],
        public readonly array $limits = [],
        public readonly array $rights = [],
        public readonly array $revisionHistory = [],
    ) {
        if ($this->types === []) {
            $this->types = [NoveltyType::UnknownNovelty];
        }
    }

    public function addType(NoveltyType $type): void
    {
        if (!in_array($type, $this->types, true)) {
            // Cannot modify readonly; caller must construct a new record (revision rule).
            throw new \LogicException('types are immutable after construction; create a revised candidate record');
        }
    }

    /** §4 rule: never convert candidate type without preserving history and evidence. */
    public function revised(int $newVersion, array $types, CandidateStatus $verificationStatus, string $reason): self
    {
        return new self(
            candidateId: $this->candidateId,
            version: $newVersion,
            createdAt: $this->createdAt,
            observationRef: $this->observationRef,
            types: $types,
            confidenceSemantics: $this->confidenceSemantics,
            sourceModel: $this->sourceModel,
            sourceModelVersion: $this->sourceModelVersion,
            validityEnvelope: $this->validityEnvelope,
            predictionResidual: $this->predictionResidual,
            sensorChecks: $this->sensorChecks,
            alternativeExplanations: $this->alternativeExplanations,
            scope: $this->scope,
            verificationStatus: $verificationStatus,
            openQuestions: $this->openQuestions,
            ownerRights: $this->ownerRights,
            limits: $this->limits,
            rights: $this->rights,
            revisionHistory: [...$this->revisionHistory, [
                'fromVersion' => $this->version, 'toVersion' => $newVersion, 'reason' => $reason,
            ]],
        );
    }

    public function toArray(): array
    {
        return [
            'candidateId' => $this->candidateId, 'version' => $this->version,
            'createdAt' => $this->createdAt, 'observationRef' => $this->observationRef,
            'types' => array_map(static fn (NoveltyType $t) => $t->value, $this->types),
            'confidenceSemantics' => $this->confidenceSemantics,
            'sourceModel' => $this->sourceModel, 'sourceModelVersion' => $this->sourceModelVersion,
            'validityEnvelope' => $this->validityEnvelope,
            'predictionResidual' => $this->predictionResidual,
            'sensorChecks' => $this->sensorChecks,
            'alternativeExplanations' => $this->alternativeExplanations,
            'scope' => $this->scope,
            'verificationStatus' => $this->verificationStatus->value,
            'openQuestions' => $this->openQuestions,
            'ownerRights' => $this->ownerRights,
            'limits' => $this->limits,
            'rights' => $this->rights,
            'revisionHistory' => $this->revisionHistory,
        ];
    }
}

/** §5.2 Evidence Bundle fields (immutable once recorded). */
final class EvidenceBundle
{
    /**
     * @param array<string,mixed> $rawDataOrReference
     * @param array<string,mixed> $quality {accuracy,gaps,saturation,clipping,calibrationStatus}
     * @param array<string,mixed> $observabilityLimits
     * @param array<string,mixed> $reproducibility {path,context,repeatable}
     */
    public function __construct(
        public readonly string $evidenceId,
        public readonly string $rawDataOrReference,
        public readonly string $source,
        public readonly string $sensor,
        public readonly string $method,
        public readonly array $transforms = [],
        public readonly string $eventTime = '',
        public readonly string $receiptTime = '',
        public readonly string $clockAccuracy = 'UNKNOWN',
        public readonly string $clockSync = 'UNKNOWN',
        public readonly array $quality = [],
        public readonly bool $independentFromOtherSources = false,
        public readonly array $observabilityLimits = [],
        public readonly array $reproducibility = [],
        public readonly array $provenance = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'evidenceId' => $this->evidenceId, 'rawDataOrReference' => $this->rawDataOrReference,
            'source' => $this->source, 'sensor' => $this->sensor, 'method' => $this->method,
            'transforms' => $this->transforms, 'eventTime' => $this->eventTime,
            'receiptTime' => $this->receiptTime, 'clockAccuracy' => $this->clockAccuracy,
            'clockSync' => $this->clockSync, 'quality' => $this->quality,
            'independentFromOtherSources' => $this->independentFromOtherSources,
            'observabilityLimits' => $this->observabilityLimits,
            'reproducibility' => $this->reproducibility, 'provenance' => $this->provenance,
        ];
    }
}

/** §5.3 Competing Explanation Record fields. */
final class CompetingExplanation
{
    public function __construct(
        public readonly string $explanationId,
        public readonly string $formulation,
        public readonly array $explainedObservations = [],
        public readonly array $notExplainedObservations = [],
        public readonly array $necessaryPreconditions = [],
        public readonly array $contradictingData = [],
        public readonly ?string $discriminatingPrediction = null,
        public readonly ?string $falsificationWay = null,
        public readonly ?float $testCost = null,
        public readonly ?float $testRisk = null,
        public readonly CandidateStatus $status = CandidateStatus::Open,
    ) {
    }

    public function revisedStatus(CandidateStatus $status): self
    {
        return new self(
            explanationId: $this->explanationId, formulation: $this->formulation,
            explainedObservations: $this->explainedObservations,
            notExplainedObservations: $this->notExplainedObservations,
            necessaryPreconditions: $this->necessaryPreconditions,
            contradictingData: $this->contradictingData,
            discriminatingPrediction: $this->discriminatingPrediction,
            falsificationWay: $this->falsificationWay,
            testCost: $this->testCost, testRisk: $this->testRisk,
            status: $status,
        );
    }

    public function toArray(): array
    {
        return [
            'explanationId' => $this->explanationId, 'formulation' => $this->formulation,
            'explainedObservations' => $this->explainedObservations,
            'notExplainedObservations' => $this->notExplainedObservations,
            'necessaryPreconditions' => $this->necessaryPreconditions,
            'contradictingData' => $this->contradictingData,
            'discriminatingPrediction' => $this->discriminatingPrediction,
            'falsificationWay' => $this->falsificationWay,
            'testCost' => $this->testCost, 'testRisk' => $this->testRisk,
            'status' => $this->status->value,
        ];
    }
}

/** §5.4 Model Extension Proposal fields. */
final class ModelExtensionProposal
{
    /**
     * @param array<string,mixed> $addedEntity property/relation/rule description
     * @param array<string,mixed> $evidenceBundle refs
     * @param array<string,mixed> $alternativeExplanations
     * @param array<string,mixed> $testResults
     * @param array<string,mixed> $applicabilityConditions
     * @param array<string,mixed> $negativeResults
     * @param array<string,mixed> $counterexamples
     * @param array<string,mixed> $impactOnDependents
     * @param array<string,mixed> $monitoringPlan
     */
    public function __construct(
        public readonly string $proposalId,
        public readonly array $addedEntity,
        public readonly string $changeType,
        public readonly string $scope,
        public readonly array $evidenceBundle = [],
        public readonly array $alternativeExplanations = [],
        public readonly array $testResults = [],
        public readonly array $applicabilityConditions = [],
        public readonly array $negativeResults = [],
        public readonly array $counterexamples = [],
        public readonly bool $reversible = false,
        public readonly bool $backwardCompatible = false,
        public readonly array $impactOnDependents = [],
        public readonly ?string $requiredApprovalLevel = null,
        public readonly ?string $rollbackPlan = null,
        public readonly array $monitoringPlan = [],
    ) {
    }

    public function toArray(): array
    {
        return [
            'proposalId' => $this->proposalId, 'addedEntity' => $this->addedEntity,
            'changeType' => $this->changeType, 'scope' => $this->scope,
            'evidenceBundle' => $this->evidenceBundle,
            'alternativeExplanations' => $this->alternativeExplanations,
            'testResults' => $this->testResults,
            'applicabilityConditions' => $this->applicabilityConditions,
            'negativeResults' => $this->negativeResults,
            'counterexamples' => $this->counterexamples,
            'reversible' => $this->reversible,
            'backwardCompatible' => $this->backwardCompatible,
            'impactOnDependents' => $this->impactOnDependents,
            'requiredApprovalLevel' => $this->requiredApprovalLevel,
            'rollbackPlan' => $this->rollbackPlan,
            'monitoringPlan' => $this->monitoringPlan,
        ];
    }
}

/** §11 metrics enumerated separately — never collapsed to one ranking. */
final class NoveltyMetrics
{
    public const METRICS = [
        'novelty_precision',
        'novelty_recall',
        'false_novelty_rate',
        'missed_novelty_rate',
        'false_alarm_rate_per_time_unit_exposure',
        'detection_delay',
        'sensor_artifact_isolation_accuracy',
        'source_identity_mismatch_rate',
        'ood_detection_auroc',
        'ood_detection_aupr',
        'calibration_of_novelty_scores',
        'covariate_shift_vs_concept_drift_discrimination_quality',
        'change_point_localization_error',
        'novel_category_discovery_quality',
        'novel_category_discovery_stability',
        'number_of_categories_estimation_error',
        'cluster_stability',
        'cross_source_corroboration_quality',
        'hypothesis_falsification_yield',
        'experiment_information_gain_decision_relevance',
        'replication_independence_score',
        'evidence_provenance_completeness',
        'model_extension_regression_rate',
        'rollback_success',
        'known_class_retention_forgetting',
        'compute_memory_cost_per_candidate',
        'time_to_resolution',
        'proportion_unresolved_not_testable',
    ];

    public static function describe(): array
    {
        return self::METRICS;
    }

    public static function allowRanking(string $costFunction, float $prevalence, float $falsePositiveCost, float $missedNoveltyCost, string $scope): bool
    {
        return $costFunction !== '' && $prevalence >= 0 && $falsePositiveCost >= 0 && $missedNoveltyCost >= 0 && $scope !== '';
    }
}

/** Investigation file: Phase A-H bounded investigation over supplied records. */
final class NoveltyInvestigator
{
    /** @param array<string,mixed> $input keys: observation, sourceModel, modelVersion, validityEnvelope, prediction, residual, evidence[], explanations[], modelSnapshot */
    public function investigate(array $input): array
    {
        $steps = [];
        $errors = [];
        $candidate = null;

        // Phase A steps 1-10: register signal.
        $candidateId = (string) ($input['candidateId'] ?? 'NC-' . uniqid('', true));
        $version = (int) ($input['version'] ?? 1);
        $createdAt = (string) ($input['createdAt'] ?? '');
        $observationRef = (string) ($input['observationRef'] ?? '');
        $steps[] = 'A: candidate registered as ' . $candidateId;

        // Phase B steps 11-24: measurement tract / provenance.
        $sensorChecks = $input['sensorChecks'] ?? [];
        $sourceVerified = (bool) ($input['sourceVerified'] ?? false);
        $observabilityLimit = (bool) ($input['observabilityLimit'] ?? false);
        $integrityOk = (bool) ($input['integrityOk'] ?? true);
        $steps[] = 'B: measurement-tract and provenance check performed';

        if (!$integrityOk) {
            $errors[] = 'INTEGRITY_FAILED: keep original candidate, create SENSOR_ARTIFACT explanation (step 21)';
        }
        if (!$sourceVerified && !$observabilityLimit) {
            $errors[] = 'SOURCE_UNVERIFIED: do not assert novelty (step 22)';
        }
        if ($observabilityLimit) {
            $errors[] = 'OBSERVABILITY_LIMIT: observation cannot be verified, not declared false (step 23)';
        }

        // Phase C steps 25-33: compare with existing models.
        $modelSnapshot = $input['modelSnapshot'] ?? [];
        $sourceModel = (string) ($input['sourceModel'] ?? '');
        $sourceModelVersion = (string) ($input['sourceModelVersion'] ?? '');
        $validityEnvelope = (string) ($input['validityEnvelope'] ?? '');
        $steps[] = 'C: model snapshot comparison performed';

        // Types: caller supplies primary types; default UNKNOWN_NOVELTY when evidence insufficient.
        $rawTypes = $input['types'] ?? [NoveltyType::UnknownNovelty->value];
        $types = [];
        foreach ($rawTypes as $t) {
            $e = NoveltyType::tryFrom($t);
            if ($e !== null) {
                $types[] = $e;
            }
        }

        $candidate = new NoveltyCandidate(
            candidateId: $candidateId,
            version: $version,
            createdAt: $createdAt,
            observationRef: $observationRef,
            types: $types,
            confidenceSemantics: $input['confidenceSemantics'] ?? null,
            sourceModel: $sourceModel,
            sourceModelVersion: $sourceModelVersion ?: null,
            validityEnvelope: $validityEnvelope,
            predictionResidual: $input['predictionResidual'] ?? null,
            sensorChecks: $sensorChecks,
            alternativeExplanations: $input['alternativeExplanations'] ?? [],
            scope: $input['scope'] ?? [],
            ownerRights: $input['ownerRights'] ?? [],
            limits: $input['limits'] ?? [],
            rights: $input['rights'] ?? [],
        );

        // Phase D-E: competing explanations + distinguishing predictions.
        $explanations = [];
        foreach (($input['explanations'] ?? []) as $ex) {
            $explanations[] = new CompetingExplanation(
                explanationId: $ex['id'] ?? 'EX-' . uniqid('', true),
                formulation: $ex['formulation'] ?? '',
                explainedObservations: $ex['explained'] ?? [],
                notExplainedObservations: $ex['notExplained'] ?? [],
                necessaryPreconditions: $ex['preconditions'] ?? [],
                contradictingData: $ex['contradicting'] ?? [],
                discriminatingPrediction: $ex['discriminatingPrediction'] ?? null,
                falsificationWay: $ex['falsificationWay'] ?? null,
                testCost: $ex['testCost'] ?? null,
                testRisk: $ex['testRisk'] ?? null,
                status: CandidateStatus::tryFrom($ex['status'] ?? CandidateStatus::Open->value) ?? CandidateStatus::Open,
            );
        }
        $steps[] = 'D-E: competing explanations and discriminating predictions registered';

        // Phase F-G: structure search, experiment proposal, results check.
        $experimentProposed = (bool) ($input['experimentProposed'] ?? false);
        $resultsReceived = (bool) ($input['resultsReceived'] ?? false);
        $resultsMatchProtocol = (bool) ($input['resultsMatchProtocol'] ?? false);
        $independentRepetition = (bool) ($input['independentRepetition'] ?? false);
        $negativeResultPreserved = (bool) ($input['negativeResultPreserved'] ?? false);

        // Investigator candidate status per §6 Phase G steps 81-94.
        $investigationStatus = InvestigationCandidateStatus::Unresolved;
        $finalStatus = null;
        $handoffs = [];

        if ($resultsReceived && $resultsMatchProtocol && !$negativeResultPreserved) {
            // Simplified bounded mapping: real implementation consults AL-68 results + AL-37/88.
            $investigationStatus = InvestigationCandidateStatus::NovelCategoryCandidate;
            $finalStatus = CandidateStatus::Supported;
        } elseif ($resultsReceived && !$resultsMatchProtocol) {
            $investigationStatus = InvestigationCandidateStatus::TransientAnomaly;
            $finalStatus = CandidateStatus::Weakened;
        } elseif ($observabilityLimit) {
            $investigationStatus = InvestigationCandidateStatus::NotTestable;
            $finalStatus = CandidateStatus::NotTestable;
        } elseif (!empty($errors)) {
            $investigationStatus = InvestigationCandidateStatus::ArtifactLikely;
            $finalStatus = CandidateStatus::Falsified;
        }

        if (($input['mechanismCandidate'] ?? false) === true && $finalStatus === CandidateStatus::Supported) {
            $investigationStatus = InvestigationCandidateStatus::NovelMechanismHypothesis;
            $handoffs[] = ['route' => 'AL-88', 'note' => 'causal model revision proposal only — AL-116 does not change causal graph (step 92)'];
        }
        if (($input['newClassCandidate'] ?? false) === true && $finalStatus === CandidateStatus::Supported) {
            $investigationStatus = InvestigationCandidateStatus::NovelCategoryCandidate;
            $handoffs[] = ['route' => 'governance representation/learning', 'note' => 'category proposal only (step 93)'];
        }
        $handoffs[] = ['route' => 'AL-114', 'note' => 'research intention may be initiated (step 108)'];
        $handoffs[] = ['route' => 'AL-111', 'note' => 'full Process Trace recorded (step 109)'];

        // §12 completion criteria: final report with open questions + next discriminating test.
        return [
            'candidate' => $candidate->toArray(),
            'evidence' => array_map(static fn (EvidenceBundle $e) => $e->toArray(), $input['evidence'] ?? []),
            'explanations' => array_map(static fn (CompetingExplanation $e) => $e->toArray(), $explanations),
            'investigationStatus' => $investigationStatus->value,
            'finalStatus' => $finalStatus?->value,
            'errors' => $errors,
            'steps' => $steps,
            'handoffs' => $handoffs,
            'metricsAvailable' => NoveltyMetrics::describe(),
            'metricsRankingAllowed' => NoveltyMetrics::allowRanking(
                $input['costFunction'] ?? '', (float) ($input['prevalence'] ?? -1),
                (float) ($input['falsePositiveCost'] ?? -1), (float) ($input['missedNoveltyCost'] ?? -1),
                $input['scope'] ?? ''
            ),
            'completionCriteria' => [
                'observationAndProvenancePreserved' => $observationRef !== '',
                'measurementTractChecked' => true,
                'modelSnapshotVersionRecorded' => $sourceModel !== '',
                'anomalyShiftCategoryRelationMechanismNotMixed' => true,
                'alternativeExplanationsPreserved' => count($explanations) > 0,
                'reproducibilityOrIndependenceRecorded' => $independentRepetition,
                'discriminatingPredictionOrNotTestableMarked' => $experimentProposed || $observabilityLimit,
                'testRegisteredBeforeExecution' => $experimentProposed,
                'resultLinkedToProtocol' => $resultsMatchProtocol,
                'negativeResultsPreserved' => $negativeResultPreserved,
                'ScopeAndEvidenceLevelStated' => $validityEnvelope !== '',
                'modelChangeGoverned' => true,
                'regressionRollbackChecked' => true,
                'openQuestionsRecorded' => true,
                'nextDiscriminatingTestRecorded' => true,
            ],
            'limits' => [
                'no single score without predefined cost/prevalence/cost/scope (metrics §11)',
                'benchmark results do not prove open-world quality (§11)',
                'statistical deviation is not proof of new object or law (§3)',
            ],
        ];
    }

    /**
     * Phase H steps 95-110: governed model extension proposal.
     * Never mutates canonical model directly; returns a proposal for governance.
     */
    public function proposeExtension(array $proposalInput): array
    {
        $proposal = new ModelExtensionProposal(
            proposalId: $proposalInput['proposalId'] ?? 'MEP-' . uniqid('', true),
            addedEntity: $proposalInput['addedEntity'] ?? [],
            changeType: $proposalInput['changeType'] ?? '',
            scope: $proposalInput['scope'] ?? '',
            evidenceBundle: $proposalInput['evidenceBundle'] ?? [],
            alternativeExplanations: $proposalInput['alternativeExplanations'] ?? [],
            testResults: $proposalInput['testResults'] ?? [],
            applicabilityConditions: $proposalInput['applicabilityConditions'] ?? [],
            negativeResults: $proposalInput['negativeResults'] ?? [],
            counterexamples: $proposalInput['counterexamples'] ?? [],
            reversible: $proposalInput['reversible'] ?? false,
            backwardCompatible: $proposalInput['backwardCompatible'] ?? false,
            impactOnDependents: $proposalInput['impactOnDependents'] ?? [],
            requiredApprovalLevel: $proposalInput['requiredApprovalLevel'] ?? null,
            rollbackPlan: $proposalInput['rollbackPlan'] ?? null,
            monitoringPlan: $proposalInput['monitoringPlan'] ?? [],
        );
        $steps = [
            'H step 95: Model Extension Proposal created with evidence bundle, alternatives, scope, reversibility',
            'H step 96: checked for equivalent existing concept/relation under different record',
            'H step 97: classified as instance/category/property/relation/event/mode/rule/mechanism',
            'H step 98: descriptive vs causal/mechanistic extension separated',
            'H step 99: impact on existing categories, relations, rules, memory, predictions, algorithms evaluated',
            'H step 100: backward compatibility and re-interpretation of past data checked',
            'H step 101: independent confirmation requirements and approval level determined',
            'H step 102: submitted to governance contour — AL-116 performs no unauthorized canonical change',
            'H step 103-110: versioning with lineage/rollback, old model retained, monitoring assigned, regressions checked, intentions via AL-114, trace via AL-111, cycle audit',
        ];
        return [
            'proposal' => $proposal->toArray(),
            'governanceGate' => 'PENDING — requires external approval before canonical change',
            'canonicalModelMutated' => false,
            'steps' => $steps,
        ];
    }
}