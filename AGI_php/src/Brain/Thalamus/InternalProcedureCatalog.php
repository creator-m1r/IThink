<?php
declare(strict_types=1);

namespace IThink\AgiPhp\Brain\Thalamus;

use IThink\AgiPhp\Brain\Brainstem\InternalInvocation;
use IThink\AgiPhp\Brain\Brainstem\InternalProcedure;
use IThink\AgiPhp\Brain\Brainstem\InternalResult;

use InvalidArgumentException;
use IThink\AgiPhp\Brain\Cerebellum\BeamModeSolver;
use IThink\AgiPhp\Brain\Cerebellum\BearingLifeSolver;
use IThink\AgiPhp\Brain\Cerebellum\BoltJointSolver;
use IThink\AgiPhp\Brain\Cerebellum\BucklingSolver;
use IThink\AgiPhp\Brain\Cerebellum\ContactStressSolver;
use IThink\AgiPhp\Brain\Cerebellum\ContractShapeValidator;
use IThink\AgiPhp\Brain\Cerebellum\DenseMatrix;
use IThink\AgiPhp\Brain\Cerebellum\DimensionsSolver;
use IThink\AgiPhp\Brain\Cerebellum\ElasticFoundationBeamSolver;
use IThink\AgiPhp\Brain\Cerebellum\EngineeringMethodDeterminizer;
use IThink\AgiPhp\Brain\Cerebellum\EngineeringMethodLibrary;
use IThink\AgiPhp\Brain\Cerebellum\EvaluationRunComparator;
use IThink\AgiPhp\Brain\Cerebellum\ExactExpressionAlgebra;
use IThink\AgiPhp\Brain\Cerebellum\ExactFractionCalculator;
use IThink\AgiPhp\Brain\Cerebellum\ExactLinearAlgebraSolver;
use IThink\AgiPhp\Brain\Cerebellum\ExperimentDesignEngine;
use IThink\AgiPhp\Brain\Cerebellum\ExpressionEvaluator;
use IThink\AgiPhp\Brain\Cerebellum\FatigueSolver;
use IThink\AgiPhp\Brain\Cerebellum\FormalConjectureSolver;
use IThink\AgiPhp\Brain\Cerebellum\FormulaAlgebra;
use IThink\AgiPhp\Brain\Cerebellum\FullDimensionsSolver;
use IThink\AgiPhp\Brain\Cerebellum\GearSolver;
use IThink\AgiPhp\Brain\Cerebellum\IsolationSolver;
use IThink\AgiPhp\Brain\Cerebellum\KeyJointSolver;
use IThink\AgiPhp\Brain\Cerebellum\ProfilePickerSolver;
use IThink\AgiPhp\Brain\Cerebellum\PropositionalLogicSolver;
use IThink\AgiPhp\Brain\Cerebellum\QuantityExtractor;
use IThink\AgiPhp\Brain\Cerebellum\RobustSensitivitySweep;
use IThink\AgiPhp\Brain\Cerebellum\SectionPropertiesSolver;
use IThink\AgiPhp\Brain\Cerebellum\SelfReliabilityCalibrator;
use IThink\AgiPhp\Brain\Cerebellum\SpringSolver;
use IThink\AgiPhp\Brain\Cerebellum\StressConcentrationSolver;
use IThink\AgiPhp\Brain\Cerebellum\ThermalStressSolver;
use IThink\AgiPhp\Brain\Cerebellum\ToleranceChainSolver;
use IThink\AgiPhp\Brain\Cerebellum\WeldJointSolver;
use IThink\AgiPhp\Brain\FrontalLobe\AbductiveExplanationEngine;
use IThink\AgiPhp\Brain\FrontalLobe\AdaptiveDepthBudget;
use IThink\AgiPhp\Brain\FrontalLobe\AlgorithmChainEngine;
use IThink\AgiPhp\Brain\FrontalLobe\CounterfactualExperimentEngine;
use IThink\AgiPhp\Brain\FrontalLobe\CounterfactualPartRemoval;
use IThink\AgiPhp\Brain\FrontalLobe\CreativeTransformPlanner;
use IThink\AgiPhp\Brain\FrontalLobe\DecisionAuthorityEvaluator;
use IThink\AgiPhp\Brain\FrontalLobe\DecisionRevisionPlanner;
use IThink\AgiPhp\Brain\FrontalLobe\DynamicsSceneSimulator;
use IThink\AgiPhp\Brain\FrontalLobe\EpistemicCalibrationEngine;
use IThink\AgiPhp\Brain\FrontalLobe\GlobalWorkspaceAttention;
use IThink\AgiPhp\Brain\FrontalLobe\HypothesisLoopEngine;
use IThink\AgiPhp\Brain\FrontalLobe\HypothesisMetaReviewer;
use IThink\AgiPhp\Brain\FrontalLobe\ImpasseResolutionEngine;
use IThink\AgiPhp\Brain\FrontalLobe\InnerCouncilReviewer;
use IThink\AgiPhp\Brain\FrontalLobe\KnowledgeGapQuestionPlanner;
use IThink\AgiPhp\Brain\FrontalLobe\MechanismChainReasoner;
use IThink\AgiPhp\Brain\FrontalLobe\QuestionHintRanker;
use IThink\AgiPhp\Brain\FrontalLobe\PrototypeMutationOperator;
use IThink\AgiPhp\Brain\FrontalLobe\PrototypeReadinessGate;
use IThink\AgiPhp\Brain\FrontalLobe\PurposeRoleMatcher;
use IThink\AgiPhp\Brain\FrontalLobe\ReflectionLineEngine;
use IThink\AgiPhp\Brain\FrontalLobe\SelfModelEngine;
use IThink\AgiPhp\Brain\FrontalLobe\SuperpositionCollapseEngine;
use IThink\AgiPhp\Brain\FrontalLobe\TaskPlanParser;
use IThink\AgiPhp\Brain\FrontalLobe\WeaknessRemedyAnalyzer;
use IThink\AgiPhp\Brain\Hippocampus\CandidateAdmissionPolicy;
use IThink\AgiPhp\Brain\Hippocampus\MemoryConsentPolicy;
use IThink\AgiPhp\Brain\Hippocampus\MemoryShelfClassifier;
use IThink\AgiPhp\Brain\Hippocampus\TeacherSelfCheckEngine;
use IThink\AgiPhp\Brain\LimbicSystem\MotiveResolver;
use IThink\AgiPhp\Brain\LimbicSystem\ValueRuleEvaluator;
use IThink\AgiPhp\Brain\OccipitalLobe\ShapeCoreAverager;
use IThink\AgiPhp\Brain\OccipitalLobe\SilhouetteRecognizer;
use IThink\AgiPhp\Brain\OccipitalLobe\VisualSceneInterpreter;
use IThink\AgiPhp\Brain\TemporalLobe\ClaimConsistencyAnalyzer;
use IThink\AgiPhp\Brain\TemporalLobe\EntityAmbiguityResolver;
use IThink\AgiPhp\Brain\TemporalLobe\EntityEssenceClassifier;
use IThink\AgiPhp\Brain\TemporalLobe\KnowledgeInferenceEngine;
use IThink\AgiPhp\Brain\TemporalLobe\SnapshotKnowledgeReasoner;
use IThink\AgiPhp\Brain\TemporalLobe\SymbolicDialogueEngine;
use IThink\AgiPhp\Brain\ParietalLobe\KnowledgeGraphRingTraversal;
use IThink\AgiPhp\Brain\ParietalLobe\PartDecompositionEngine;
use IThink\AgiPhp\Brain\ParietalLobe\PrototypeSlotAligner;
use IThink\AgiPhp\Brain\ParietalLobe\PrototypeSlotBinder;
use IThink\AgiPhp\Brain\ParietalLobe\StructuralAnalogyEngine;
use IThink\AgiPhp\Brain\Hippocampus\LearningCorpusPartitioner;
use IThink\AgiPhp\Brain\Hippocampus\SqlCandidateMemoryImporter;
use IThink\AgiPhp\Brain\Cerebellum\SqlKnowledgeScanner;
use IThink\AgiPhp\Brain\TemporalLobe\TemporalEventEnvelopeFactory;
use IThink\AgiPhp\Brain\TemporalLobe\TemporalGapConflictAnalyzer;
use IThink\AgiPhp\Brain\TemporalLobe\TemporalHypothesisComparisonEngine;
use IThink\AgiPhp\Brain\TemporalLobe\TemporalOrderingResolver;
use IThink\AgiPhp\Brain\TemporalLobe\TemporalStateHypothesisEngine;
use IThink\AgiPhp\InterpretHandler;
use IThink\AgiPhp\OperationsResearchHandler;
use IThink\AgiPhp\ProcessorId;
use IThink\AgiPhp\ProcessorInvocation;

/**
 * Built-in internal procedures of the single cognitive system.
 *
 * Every entry is a capability of one mind, registered by capability ID and
 * version. None owns a separate identity, goal hierarchy or long-term memory.
 */
final class InternalProcedureCatalog
{
    public static function createRegistry(): ProcedureRegistry
    {
        $registry = new ProcedureRegistry();
        foreach (self::procedures() as $procedure) {
            $registry->register($procedure);
        }
        return $registry;
    }

    /** @return list<InternalProcedure> */
    public static function procedures(): array
    {
        return [
            self::interpretProcedure(),
            self::operationsResearchProcedure(),
            self::essenceProcedure(),
            self::graphRingsProcedure(),
            self::corpusPartitionProcedure(),
            self::candidateValidationProcedure(),
            self::sqlScanProcedure(),
            self::sqlImportProcedure(),
            self::temporalEventEnvelopeProcedure(),
            self::temporalOrderingProcedure(),
            self::temporalGapConflictProcedure(),
            self::temporalStateHypothesesProcedure(),
            self::temporalCompareHypothesesProcedure(),
            self::knowledgeGapPlanningProcedure(),
            self::depthBudgetProcedure(),
            self::memoryShelfProcedure(),
            self::valueRuleProcedure(),
            self::partDecompositionProcedure(),
            self::mechanismChainProcedure(),
            self::counterfactualRemovalProcedure(),
            self::prototypeReadinessProcedure(),
            self::prototypeSlotAlignProcedure(),
            self::superpositionCollapseProcedure(),
            self::prototypeMutationProcedure(),
            self::epistemicCalibrationProcedure(),
            self::selfReliabilityProcedure(),
            self::decisionAuthorityProcedure(),
            self::structuralAnalogyProcedure(),
            self::weaknessRemedyProcedure(),
            self::hypothesisMetaReviewProcedure(),
            self::prototypeSlotBindProcedure(),
            self::taskPlanProcedure(),
            self::motiveResolveProcedure(),
            self::claimConsistencyProcedure(),
            self::decisionRevisionProcedure(),
            self::silhouetteRecognizeProcedure(),
            self::visualSceneProcedure(),
            self::exactFractionProcedure(),
            self::creativeTransformProcedure(),
            self::innerCouncilReviewProcedure(),
            self::qualityCompareProcedure(),
            self::impasseResolveProcedure(),
            self::intuitionRankProcedure(),
            self::contractValidateProcedure(),
            self::consentPolicyProcedure(),
            self::shapeCoreProcedure(),
            self::algorithmChainProcedure(),
            self::expressionEvalProcedure(),
            self::purposeRolesProcedure(),
            self::knowledgeInferProcedure(),
            self::dynamicsSceneProcedure(),
            self::abductionProcedure(),
            self::reflectionLinesProcedure(),
            self::teacherSelfCheckProcedure(),
            self::hypothesisLoopProcedure(),
            self::counterfactualExperimentProcedure(),
            self::selfModelProcedure(),
            self::globalWorkspaceProcedure(),
            self::experimentDesignProcedure(),
            self::snapshotReasonProcedure(),
            self::entityAmbiguityProcedure(),
            self::symbolicDialogueProcedure(),
            self::quantityExtractProcedure(),
            self::methodLibraryProcedure(),
            self::methodDeterminizeProcedure(),
            self::sectionPropertiesProcedure(),
            self::springSolverProcedure(),
            self::bearingLifeProcedure(),
            self::thermalStressProcedure(),
            self::bucklingSolverProcedure(),
            self::fatigueSolverProcedure(),
            self::beamModeProcedure(),
            self::weldJointProcedure(),
            self::keyJointProcedure(),
            self::isolationSolverProcedure(),
            self::boltJointProcedure(),
            self::gearSolverProcedure(),
            self::contactStressProcedure(),
            self::profilePickerProcedure(),
            self::stressConcentrationProcedure(),
            self::elasticFoundationBeamProcedure(),
            self::denseMatrixProcedure(),
            self::robustnessSweepProcedure(),
            self::toleranceChainProcedure(),
            self::dimensionsCheckProcedure(),
            self::dimensionsAuditProcedure(),
            self::propositionalLogicProcedure(),
            self::symbolicAlgebraProcedure(),
            self::exactLinearAlgebraProcedure(),
            self::formalConjectureProcedure(),
            self::formulaAlgebraProcedure(),
        ];
    }

    private static function interpretProcedure(): InternalProcedure
    {
        return new CallbackProcedure('core.interpret', '1.0.0', [
            'title' => 'Structured lemma interpretation',
            'domain' => 'core',
            'input_contract' => ['lemmas' => 'list<array>', 'term_definitions' => 'map<string,string>?'],
            'output_contract' => ['records' => 'list<array>', 'semantic_claims_verified' => 'false'],
            'preconditions' => ['explicit_structured_lemma_input'],
            'failure_modes' => ['INVALID_LEMMA_INPUT', 'HANDLER_FAILURE'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $lemmas = $invocation->input['lemmas'] ?? null;
            if (!is_array($lemmas)) {
                throw new InvalidArgumentException('core.interpret requires a lemma list.');
            }
            $handler = new InterpretHandler();
            $handlerResult = $handler->execute(new ProcessorInvocation(
                'unified-' . $invocation->cycle . '-' . $invocation->procedureId,
                ProcessorId::Interpret->value,
                $invocation->cycle,
                'explicit unified procedure invocation',
                [
                    'lemmas' => $lemmas,
                    'term_definitions' => is_array($invocation->input['term_definitions'] ?? null)
                        ? $invocation->input['term_definitions']
                        : [],
                ]
            ));
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $handlerResult->summary,
                output: $handlerResult->output,
                evidenceRefs: $handlerResult->evidenceRefs,
                limitations: [
                    'Interpretation preserves the supplied structure and unresolved fields; it does not verify semantic claims or create an own conclusion.',
                ],
                verificationStatus: 'NOT_VERIFIED',
                warnings: $handlerResult->warnings
            );
        });
    }

    private static function operationsResearchProcedure(): InternalProcedure
    {
        return new CallbackProcedure('analysis.operations_research', '1.0.0', [
            'title' => 'Bounded quantitative operations analysis',
            'domain' => 'analysis',
            'input_contract' => ['operations_research' => 'structured model'],
            'output_contract' => ['result' => 'structured analysis candidate'],
            'preconditions' => ['explicit_structured_model', 'civilian_use_boundary'],
            'failure_modes' => ['INVALID_MODEL', 'UNSUPPORTED_OPERATION', 'VERIFIER_REJECTION'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $request = $invocation->input['operations_research'] ?? $invocation->input;
            if (!is_array($request)) {
                throw new InvalidArgumentException('analysis.operations_research requires a structured model.');
            }
            $handler = new OperationsResearchHandler();
            $handlerResult = $handler->execute(new ProcessorInvocation(
                'unified-' . $invocation->cycle . '-' . $invocation->procedureId,
                ProcessorId::OperationsResearch->value,
                $invocation->cycle,
                'explicit unified procedure invocation',
                ['operations_research' => $request]
            ));
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $handlerResult->summary,
                output: $handlerResult->output,
                evidenceRefs: $handlerResult->evidenceRefs,
                limitations: [
                    'Quantitative optima are conditional on the supplied model, data, constraints and units; the result is not a decision or authorization.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY',
                warnings: $handlerResult->warnings
            );
        });
    }

    private static function essenceProcedure(): InternalProcedure
    {
        return new CallbackProcedure('knowledge.essence_classify', '1.0.0', [
            'title' => 'Essential, typical and accidental trait evaluation',
            'domain' => 'knowledge',
            'input_contract' => ['definition' => 'typed concept traits', 'observations' => 'typed observations'],
            'output_contract' => ['classification' => 'MATCH|REJECT|INDETERMINATE candidate'],
            'preconditions' => ['explicit_essential_traits', 'explicit_observation_status'],
            'failure_modes' => ['MALFORMED_DEFINITION', 'MALFORMED_OBSERVATION'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $classification = (new EntityEssenceClassifier())->classify(
                is_array($invocation->input['definition'] ?? null) ? $invocation->input['definition'] : [],
                is_array($invocation->input['observations'] ?? null) ? $invocation->input['observations'] : []
            );
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Candidate identity classification: ' . $classification['status'] . ' for ' . $classification['concept_id'],
                output: ['classification' => $classification],
                limitations: [
                    'Identity classification is a candidate only; missing observations remain UNKNOWN and identities are never merged.',
                    'Typical and accidental trait differences do not veto identity.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function graphRingsProcedure(): InternalProcedure
    {
        return new CallbackProcedure('knowledge.graph_rings', '1.0.0', [
            'title' => 'Bounded directed ring traversal over a relation snapshot',
            'domain' => 'knowledge',
            'input_contract' => [
                'operation' => 'around|out|nearest|analogy',
                'edges' => 'list<edge>',
                'relation_order' => 'map<string,int>',
            ],
            'output_contract' => ['result' => 'ring map, directional list, path or analogy candidate'],
            'preconditions' => ['explicit_relation_snapshot', 'explicit_relation_order'],
            'failure_modes' => ['INVALID_EDGE', 'INVALID_OPERATION', 'BUDGET_EXCEEDED'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $edges = $invocation->input['edges'] ?? [];
            $relationOrder = $invocation->input['relation_order'] ?? [];
            $budget = (int) ($invocation->input['default_budget'] ?? 300);
            if (!is_array($edges) || !is_array($relationOrder)) {
                throw new InvalidArgumentException('knowledge.graph_rings requires edges and relation_order arrays.');
            }
            $graph = new KnowledgeGraphRingTraversal($edges, $relationOrder, $budget);
            $operation = (string) ($invocation->input['operation'] ?? 'around');
            $output = match ($operation) {
                'around' => ['operation' => 'around', 'result' => $graph->around(
                    is_array($invocation->input['seeds'] ?? null) ? $invocation->input['seeds'] : [],
                    (int) ($invocation->input['max_ring'] ?? 2),
                    isset($invocation->input['budget']) ? (int) $invocation->input['budget'] : null
                )],
                'out' => ['operation' => 'out', 'result' => $graph->out(
                    (string) ($invocation->input['node'] ?? ''),
                    (string) ($invocation->input['relation'] ?? '')
                )],
                'nearest' => (static function () use ($graph, $invocation): array {
                    $target = (string) ($invocation->input['target_node'] ?? '');
                    $found = $graph->nearest(
                        (string) ($invocation->input['from'] ?? ''),
                        static fn (string $node): bool => $node === $target,
                        (int) ($invocation->input['max_ring'] ?? 2),
                        isset($invocation->input['budget']) ? (int) $invocation->input['budget'] : null
                    );
                    return ['operation' => 'nearest', 'result' => $found];
                })(),
                'analogy' => ['operation' => 'analogy', 'result' => $graph->analogy(
                    (string) ($invocation->input['node'] ?? ''),
                    is_array($invocation->input['relations'] ?? null) ? $invocation->input['relations'] : [],
                    is_array($invocation->input['skip'] ?? null) ? $invocation->input['skip'] : [],
                    (int) ($invocation->input['max_ring'] ?? 2)
                )],
                default => throw new InvalidArgumentException('Unsupported graph operation: ' . $operation),
            };
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Graph ring procedure completed: ' . $operation,
                output: $output,
                limitations: [
                    'Traversal is read-only over the supplied snapshot; reverse traversal records direction and never implies symmetry.',
                    'Analogy candidates are similarity signals, not identity proof or truth.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function corpusPartitionProcedure(): InternalProcedure
    {
        return new CallbackProcedure('learning.corpus_partition', '1.0.0', [
            'title' => 'Deterministic learning and holdout corpus partition',
            'domain' => 'learning',
            'input_contract' => ['sources' => 'list<source>', 'holdout_every' => 'int>=2', 'chunk_chars' => 'int>=1'],
            'output_contract' => ['partition' => 'learn/check units with manifest hash'],
            'preconditions' => ['explicit_source_texts'],
            'failure_modes' => ['INVALID_SOURCE', 'INVALID_HOLDOUT_PARAMETER'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $partition = (new LearningCorpusPartitioner())->partition(
                is_array($invocation->input['sources'] ?? null) ? $invocation->input['sources'] : [],
                (int) ($invocation->input['holdout_every'] ?? 5),
                (int) ($invocation->input['chunk_chars'] ?? 100000)
            );
            return new InternalResult(
                status: $partition['training_eligible'] ? InternalResult::STATUS_COMPLETED : InternalResult::STATUS_PARTIAL,
                summary: 'Corpus partition: ' . $partition['status'] . '; learn=' . $partition['learn_count'] . ', check=' . $partition['check_count'],
                output: ['partition' => $partition],
                limitations: [
                    'Holdout units never enter training; without a holdout unit candidate confirmation is disabled.',
                    'The deterministic every-Nth strategy is a baseline and does not by itself prevent correlated-source leakage.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function candidateValidationProcedure(): InternalProcedure
    {
        return new CallbackProcedure('knowledge.candidate_package_validate', '1.0.0', [
            'title' => 'Candidate knowledge package validation',
            'domain' => 'knowledge',
            'input_contract' => ['package' => 'versioned candidate package'],
            'output_contract' => ['validated_candidate' => 'candidate-only record descriptor'],
            'preconditions' => ['untrusted_package_data'],
            'failure_modes' => ['UNSUPPORTED_FORMAT', 'READY_PACKAGE_REJECTED', 'MISSING_PROVENANCE'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $package = $invocation->input['package'] ?? null;
            if (!is_array($package)) {
                throw new InvalidArgumentException('knowledge.candidate_package_validate requires a package array.');
            }
            $policy = new CandidateAdmissionPolicy();
            $validated = $policy->validate($package);
            $record = $policy->toMemoryRecord($validated);
            $source = $validated['source'];
            $sourceId = 'unified-source-' . substr(hash('sha256', implode("\0", [
                (string) $source['url'],
                (string) $source['finalUrl'],
                (string) $source['title'],
                (string) $source['format'],
                (string) $source['extractionVersion'],
            ])), 0, 40);
            $proposal = [
                'record_id' => $record['record_id'],
                'record_type' => $record['record_type'],
                'logical_key' => $record['logical_key'],
                'title' => $record['title'],
                'status' => 'candidate',
                'review_required' => true,
                'content' => $record['content'],
                'source' => [
                    'source_id' => $sourceId,
                    'source_type' => 'candidate_knowledge_source',
                    'title' => (string) $source['title'],
                    'locator' => (string) $source['finalUrl'],
                    'publisher' => (string) ($source['author'] ?? ''),
                    'content_hash' => null,
                    'metadata' => [
                        'source_url' => $source['url'],
                        'format' => $source['format'],
                        'extraction_version' => $source['extractionVersion'],
                    ],
                    'created_by' => 'knowledge_import',
                ],
            ];
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Candidate package validated and staged as a quarantined candidate proposal.',
                output: [
                    'fingerprint' => $validated['fingerprint'],
                    'source_candidate_status' => $record['content']['source_candidate_status'],
                    'admission_status' => 'CANDIDATE',
                ],
                memoryProposals: [$proposal],
                limitations: [
                    'Package validation is not knowledge admission; the candidate remains review-required and non-executable.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function sqlScanProcedure(): InternalProcedure
    {
        return new CallbackProcedure('knowledge.sql_snapshot_scan', '1.0.0', [
            'title' => 'Passive SQL knowledge snapshot scan',
            'domain' => 'knowledge',
            'input_contract' => ['sql' => 'UTF-8 SQL text', 'source' => 'provenance descriptor'],
            'output_contract' => ['summary' => 'statement, schema, row, operation and issue counts'],
            'preconditions' => ['matching_git_blob_sha', 'non_executing_snapshot'],
            'failure_modes' => ['SOURCE_HASH_MISMATCH', 'INVALID_SOURCE_DESCRIPTOR', 'LIMIT_EXCEEDED'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $sql = $invocation->input['sql'] ?? null;
            $source = $invocation->input['source'] ?? null;
            if (!is_string($sql) || !is_array($source)) {
                throw new InvalidArgumentException('knowledge.sql_snapshot_scan requires sql and source.');
            }
            $scan = (new SqlKnowledgeScanner())->scan(
                $sql,
                $source,
                (string) ($invocation->input['rights_classification'] ?? 'RIGHTS_REVIEW_REQUIRED'),
                false,
                (int) ($invocation->input['max_candidates'] ?? 10000),
                (int) ($invocation->input['max_statements'] ?? 100000),
                (int) ($invocation->input['max_issues'] ?? 1000)
            );
            return new InternalResult(
                status: $scan['issue_count'] === 0 ? InternalResult::STATUS_COMPLETED : InternalResult::STATUS_PARTIAL,
                summary: 'SQL snapshot scanned passively: ' . $scan['statement_count'] . ' statements, ' . $scan['parsed_schema_count'] . ' schemas, ' . $scan['parsed_row_count'] . ' rows, ' . $scan['issue_count'] . ' issues.',
                output: self::sqlScanSummary($scan),
                limitations: [
                    'SQL text is parsed passively and never executed against any database.',
                    'Unsupported statements remain counted or reported as issues; no candidate is promoted to verified knowledge.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY',
                warnings: $scan['issue_count'] > 0 ? ['SQL snapshot contains statements outside the narrow passive grammar; see issues.'] : []
            );
        });
    }

    private static function sqlImportProcedure(): InternalProcedure
    {
        return new CallbackProcedure('knowledge.sql_snapshot_stage', '1.0.0', [
            'title' => 'Stage passive SQL knowledge snapshot candidates',
            'domain' => 'knowledge',
            'input_contract' => ['sql' => 'UTF-8 SQL text', 'source' => 'provenance descriptor'],
            'output_contract' => ['summary' => 'scan counts', 'memory_proposals' => 'quarantined candidate proposals'],
            'preconditions' => ['matching_git_blob_sha', 'non_executing_snapshot'],
            'failure_modes' => ['SOURCE_HASH_MISMATCH', 'CANDIDATE_LIMIT_EXCEEDED', 'INVALID_CANDIDATE'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $sql = $invocation->input['sql'] ?? null;
            $source = $invocation->input['source'] ?? null;
            if (!is_string($sql) || !is_array($source)) {
                throw new InvalidArgumentException('knowledge.sql_snapshot_stage requires sql and source.');
            }
            $scan = (new SqlKnowledgeScanner())->scan(
                $sql,
                $source,
                (string) ($invocation->input['rights_classification'] ?? 'RIGHTS_REVIEW_REQUIRED'),
                true,
                (int) ($invocation->input['max_candidates'] ?? 10000),
                (int) ($invocation->input['max_statements'] ?? 100000),
                (int) ($invocation->input['max_issues'] ?? 1000)
            );
            $proposals = [];
            foreach (['schema' => 'schema', 'row' => 'row', 'operation' => 'operation'] as $group => $kind) {
                $items = match ($group) {
                    'schema' => $scan['schema_references'],
                    'row' => $scan['row_candidates'],
                    'operation' => $scan['operation_candidates'],
                };
                foreach ($items as $candidate) {
                    $proposals[] = SqlCandidateMemoryImporter::buildMemoryProposal($candidate, $kind);
                }
            }
            return new InternalResult(
                status: $scan['issue_count'] === 0 ? InternalResult::STATUS_COMPLETED : InternalResult::STATUS_PARTIAL,
                summary: 'SQL snapshot staged: ' . count($proposals) . ' candidate proposals from ' . $scan['statement_count'] . ' statements.',
                output: self::sqlScanSummary($scan) + ['proposal_count' => count($proposals)],
                memoryProposals: $proposals,
                limitations: [
                    'All proposals are quarantined candidates only; the runtime commits them as candidate records requiring review.',
                    'Source SQL is never executed and no candidate becomes verified or executable.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY',
                warnings: $scan['issue_count'] > 0 ? ['SQL snapshot contains statements outside the narrow passive grammar; see issues.'] : []
            );
        });
    }

    private static function temporalEventEnvelopeProcedure(): InternalProcedure
    {
        return new CallbackProcedure('temporal.event_envelope', '1.0.0', [
            'title' => 'Immutable temporal event candidate envelope',
            'domain' => 'temporal',
            'input_contract' => ['operation_candidate' => 'non-executable candidate', 'temporal' => 'explicit axes', 'evidence' => 'list<evidence>'],
            'output_contract' => ['envelope' => 'temporal event candidate'],
            'preconditions' => ['non_executable_source_candidate', 'explicit_time_axes', 'evidence_references'],
            'failure_modes' => ['INVALID_SOURCE', 'INVALID_TIME_AXIS', 'MISSING_EVIDENCE'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $envelope = (new TemporalEventEnvelopeFactory())->create(
                is_array($invocation->input['operation_candidate'] ?? null) ? $invocation->input['operation_candidate'] : [],
                is_array($invocation->input['temporal'] ?? null) ? $invocation->input['temporal'] : [],
                is_array($invocation->input['evidence'] ?? null) ? $invocation->input['evidence'] : [],
                (string) ($invocation->input['review_status'] ?? 'UNREVIEWED')
            );
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Temporal event candidate created: ' . $envelope['event_id'],
                output: ['envelope' => $envelope],
                limitations: [
                    'Event ordering is not derived; before/after states remain unknown and replay is prohibited.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function temporalOrderingProcedure(): InternalProcedure
    {
        return new CallbackProcedure('temporal.order_resolve', '1.0.0', [
            'title' => 'Reviewed precedence partial-order resolution',
            'domain' => 'temporal',
            'input_contract' => ['events' => 'list<event>', 'claims' => 'list<reviewed claim>'],
            'output_contract' => ['resolution' => 'ORDER_TOTAL|ORDER_PARTIAL_AMBIGUOUS|ORDER_CONFLICT_CYCLE'],
            'preconditions' => ['reviewed_precedence_claims', 'attached_evidence'],
            'failure_modes' => ['INVALID_EVENT', 'UNREVIEWED_CLAIM', 'INVALID_CLAIM'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $resolution = (new TemporalOrderingResolver())->resolve(
                is_array($invocation->input['events'] ?? null) ? $invocation->input['events'] : [],
                is_array($invocation->input['claims'] ?? null) ? $invocation->input['claims'] : []
            );
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Temporal order resolution: ' . $resolution['resolution_status'],
                output: ['resolution' => $resolution],
                limitations: [
                    'Only explicitly reviewed precedence claims create edges; timestamps, source ordinals and array order never do.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function temporalGapConflictProcedure(): InternalProcedure
    {
        return new CallbackProcedure('temporal.gap_conflict_analyze', '1.0.0', [
            'title' => 'Evidence gap and contradictory assertion analysis',
            'domain' => 'temporal',
            'input_contract' => ['events' => 'list<event>', 'assertions' => 'reviewed assertions', 'coverage_windows' => 'list<interval>', 'coverage_evidence' => 'list<interval>'],
            'output_contract' => ['analysis' => 'conflicts and coverage gaps'],
            'preconditions' => ['reviewed_assertions', 'explicit_coverage_windows'],
            'failure_modes' => ['INVALID_EVENT', 'INVALID_ASSERTION', 'INVALID_INTERVAL'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $analysis = (new TemporalGapConflictAnalyzer())->analyze(
                is_array($invocation->input['events'] ?? null) ? $invocation->input['events'] : [],
                is_array($invocation->input['assertions'] ?? null) ? $invocation->input['assertions'] : [],
                is_array($invocation->input['coverage_windows'] ?? null) ? $invocation->input['coverage_windows'] : [],
                is_array($invocation->input['coverage_evidence'] ?? null) ? $invocation->input['coverage_evidence'] : []
            );
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Temporal evidence analysis completed without selecting a winner.',
                output: ['analysis' => $analysis],
                limitations: [
                    'Evidence gaps mean the supplied evidence does not cover the window, not that no event occurred.',
                    'Conflicting assertions remain unresolved and are never averaged or voted away.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function temporalStateHypothesesProcedure(): InternalProcedure
    {
        return new CallbackProcedure('temporal.state_hypotheses', '1.0.0', [
            'title' => 'Bounded alternative state hypotheses',
            'domain' => 'temporal',
            'input_contract' => ['events' => 'list<event>', 'ordering_resolution' => 'resolution', 'assertions' => 'reviewed assertions', 'scopes' => 'explicit scopes'],
            'output_contract' => ['hypotheses' => 'alternative state candidates'],
            'preconditions' => ['reviewed_assertions', 'matching_ordering_event_set'],
            'failure_modes' => ['INVALID_EVENT', 'ORDER_SET_MISMATCH', 'HYPOTHESIS_LIMIT_EXCEEDED'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $hypotheses = (new TemporalStateHypothesisEngine())->generate(
                is_array($invocation->input['events'] ?? null) ? $invocation->input['events'] : [],
                is_array($invocation->input['ordering_resolution'] ?? null) ? $invocation->input['ordering_resolution'] : [],
                is_array($invocation->input['assertions'] ?? null) ? $invocation->input['assertions'] : [],
                is_array($invocation->input['scopes'] ?? null) ? $invocation->input['scopes'] : [],
                (int) ($invocation->input['max_hypotheses'] ?? 256)
            );
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Temporal state hypothesis candidates generated without selecting a winner.',
                output: ['hypotheses' => $hypotheses],
                limitations: [
                    'Partial assertion overlap is never extrapolated; different values remain unresolved alternatives.',
                    'Ordering is validated for event-set consistency but is not used to choose a state value.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function temporalCompareHypothesesProcedure(): InternalProcedure
    {
        return new CallbackProcedure('temporal.compare_hypotheses', '1.0.0', [
            'title' => 'Explicit pairwise hypothesis comparison',
            'domain' => 'temporal',
            'input_contract' => ['hypothesis_set' => 'hypotheses', 'assertions' => 'reviewed assertions', 'events' => 'events', 'pairs' => 'explicit pairs'],
            'output_contract' => ['comparisons' => 'comparison candidates without ranking'],
            'preconditions' => ['explicit_selected_pairs', 'classifications_not_inferred_from_text'],
            'failure_modes' => ['INVALID_PAIR', 'SOURCE_MISMATCH', 'LIMIT_EXCEEDED'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $comparisons = (new TemporalHypothesisComparisonEngine())->compare(
                is_array($invocation->input['hypothesis_set'] ?? null) ? $invocation->input['hypothesis_set'] : [],
                is_array($invocation->input['assertions'] ?? null) ? $invocation->input['assertions'] : [],
                is_array($invocation->input['events'] ?? null) ? $invocation->input['events'] : [],
                is_array($invocation->input['pairs'] ?? null) ? $invocation->input['pairs'] : [],
                is_array($invocation->input['required_evidence_classes'] ?? null) ? $invocation->input['required_evidence_classes'] : []
            );
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Pairwise temporal hypothesis comparison completed without winner selection.',
                output: ['comparisons' => $comparisons],
                limitations: [
                    'Comparison preserves contradictory alternatives; it never ranks, votes, reconstructs state or promotes facts.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function knowledgeGapPlanningProcedure(): InternalProcedure
    {
        return new CallbackProcedure('planning.knowledge_gap_questions', '1.0.0', [
            'title' => 'Knowledge gap prioritization into candidate questions',
            'domain' => 'planning',
            'input_contract' => ['concepts' => 'concept slots and relations', 'unclear' => 'unclear fragments', 'limit' => 'int', 'templates' => 'map?'],
            'output_contract' => ['questions' => 'ranked candidate gap questions'],
            'preconditions' => ['explicit_concept_slots_or_counts'],
            'failure_modes' => ['INVALID_CONCEPT', 'INVALID_SLOT', 'INVALID_CONFIG', 'INVALID_LIMIT'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $plan = (new KnowledgeGapQuestionPlanner())->plan($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Knowledge gap planner produced ' . $plan['selected_count'] . ' candidate question(s) from ' . $plan['total_candidate_gaps'] . ' gap(s).',
                output: ['plan' => $plan],
                limitations: [
                    'Questions are candidates for inquiry only; no answer is invented, verified or promoted.',
                    'Missing fields and sparse architecture signal uncertainty, not a negative fact.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function depthBudgetProcedure(): InternalProcedure
    {
        return new CallbackProcedure('executive.depth_budget', '1.0.0', [
            'title' => 'Adaptive depth-level budget resolution',
            'domain' => 'executive',
            'input_contract' => ['level' => 'string', 'budgets' => 'map<level,map<string,int>>', 'levels' => 'list<string>?', 'default_level' => 'string?'],
            'output_contract' => ['budget' => 'resolved level budgets with unlimited markers'],
            'preconditions' => ['explicit_budget_data'],
            'failure_modes' => ['UNDECLARED_LEVEL', 'INVALID_BUDGET', 'MISSING_BUDGET_DATA'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $level = $invocation->input['level'] ?? 'normal';
            if (!is_string($level)) {
                throw new InvalidArgumentException('executive.depth_budget requires level string.');
            }
            $budgets = $invocation->input['budgets'] ?? null;
            if (!is_array($budgets)) {
                throw new InvalidArgumentException('executive.depth_budget requires explicit budgets data.');
            }
            $levels = is_array($invocation->input['levels'] ?? null)
                ? $invocation->input['levels']
                : ['fast', 'normal', 'deep', 'max'];
            $defaultLevel = is_string($invocation->input['default_level'] ?? null)
                ? $invocation->input['default_level']
                : 'normal';
            $budget = (new AdaptiveDepthBudget())->resolve($level, $budgets, $levels, $defaultLevel);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Depth budget resolved to level ' . $budget['resolved_level'] . '.',
                output: ['budget' => $budget],
                limitations: [
                    'Budget resolution allocates internal effort only; it grants no external authority or resource guarantee.',
                    'Zero budget means no explicit restriction and is represented as effective=null.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function memoryShelfProcedure(): InternalProcedure
    {
        return new CallbackProcedure('memory.shelf_classify', '1.0.0', [
            'title' => 'Deterministic candidate memory shelf triage',
            'domain' => 'memory',
            'input_contract' => ['records' => 'list<record>', 'config' => 'map?'],
            'output_contract' => ['classification' => 'useful/review/junk/conflict candidates'],
            'preconditions' => ['explicit_record_text_and_features'],
            'failure_modes' => ['INVALID_RECORD', 'INVALID_FEATURE', 'INVALID_CONFIG'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $records = $invocation->input['records'] ?? null;
            if (!is_array($records)) {
                throw new InvalidArgumentException('memory.shelf_classify requires records list.');
            }
            $config = is_array($invocation->input['config'] ?? null) ? $invocation->input['config'] : [];
            $classification = (new MemoryShelfClassifier($config))->classify($records);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Memory shelf triage classified ' . $classification['record_count'] . ' record(s) without mutation.',
                output: ['classification' => $classification],
                limitations: [
                    'Shelf assignment is a candidate triage signal; it never deletes, promotes or moves records into long-term memory.',
                    'Unknown lexical facts remain null rather than being guessed.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function valueRuleProcedure(): InternalProcedure
    {
        return new CallbackProcedure('values.evaluate_rules', '1.0.0', [
            'title' => 'Explicit value-rule evidence evaluation',
            'domain' => 'values',
            'input_contract' => ['facts' => 'structured facts', 'rules' => 'list<rule>', 'value_order' => 'list<string>?'],
            'output_contract' => ['evaluation' => 'served and contradicted values with rule trace'],
            'preconditions' => ['explicit_rules_and_facts'],
            'failure_modes' => ['INVALID_RULE', 'INVALID_CONDITION', 'INVALID_OPERATOR'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $facts = $invocation->input['facts'] ?? null;
            $rules = $invocation->input['rules'] ?? null;
            if (!is_array($facts) || !is_array($rules)) {
                throw new InvalidArgumentException('values.evaluate_rules requires facts and rules.');
            }
            $order = is_array($invocation->input['value_order'] ?? null) ? $invocation->input['value_order'] : [];
            $evaluation = (new ValueRuleEvaluator())->evaluate($facts, $rules, $order);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Value rules matched ' . count($evaluation['matched_rule_ids']) . ' rule(s).',
                output: ['evaluation' => $evaluation],
                limitations: [
                    'Value evaluation is an explicit rule calculation; it does not choose an action, grant authority or replace human judgment.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function partDecompositionProcedure(): InternalProcedure
    {
        return new CallbackProcedure('parietal.decompose_concept', '1.0.0', [
            'title' => 'Bounded concept decomposition into parts, composition and materials',
            'domain' => 'structure',
            'input_contract' => [
                'topic' => 'string',
                'relations' => 'list<{concept,rel,object,qty?,own?}>',
                'isa' => 'map<concept,list<parent>>?',
                'leaf_kinds' => 'list<string>?',
                'max_steps' => 'int 1..100000?',
            ],
            'output_contract' => ['decomposition' => 'ordered steps, leaves, indivisible and unknown concepts'],
            'preconditions' => ['explicit_relation_rows', 'explicit_inheritance_edges', 'explicit_leaf_kinds'],
            'failure_modes' => ['INVALID_TOPIC', 'INVALID_RELATION', 'INVALID_ISA', 'INVALID_MAX_STEPS'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $decomposition = (new PartDecompositionEngine())->decompose($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Concept decomposition produced ' . $decomposition['step_count'] . ' step(s) and ' . count($decomposition['leaves']) . ' leaf/leaves'
                    . ($decomposition['cut'] ? ' (bounded cut)' : '') . '.',
                output: ['decomposition' => $decomposition],
                limitations: [
                    'Decomposition follows only explicitly supplied relations and inheritance rows; it never queries a world database or invents missing relations.',
                    'Unknown leaves are reported as unknown rather than treated as indivisible; decomposition does not prove identity or essence.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function mechanismChainProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.mechanism_chain', '1.0.0', [
            'title' => 'Longest candidate mechanism chain from explicit events and causal edges',
            'domain' => 'reasoning',
            'input_contract' => [
                'whole' => 'string',
                'parts' => 'list<string>?',
                'events' => 'list<{event_id,subject,verb}>',
                'causal_edges' => 'list<{cause,effect}>',
                'origin_verbs' => 'list<string>?',
                'max_events' => 'int 1..10000?',
            ],
            'output_contract' => ['analysis' => 'candidate chain, triggers, excluded origin events and counts'],
            'preconditions' => ['explicit_event_table', 'explicit_causal_edges'],
            'failure_modes' => ['INVALID_EVENT', 'INVALID_CAUSAL_EDGE', 'LIMIT_EXCEEDED'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $analysis = (new MechanismChainReasoner())->analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Mechanism chain analysis: ' . $analysis['status'] . ' with length ' . $analysis['chain_length'] . '.',
                output: ['analysis' => $analysis],
                limitations: [
                    'The chain is a candidate ordering from supplied causal edges; it is not validated valid-time order and does not prove mechanism truth.',
                    'Cycles are cut per path; no external cause or missing event is invented.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function counterfactualRemovalProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.counterfactual_removal', '1.0.0', [
            'title' => 'Counterfactual analysis of removing one part from a whole',
            'domain' => 'reasoning',
            'input_contract' => [
                'whole' => 'string',
                'part' => 'string',
                'parts_of' => 'map<concept,list<part>>',
                'essential_parts' => 'map<concept,list<{part,note?}>>',
                'essential_notes' => 'map<concept,string>?',
                'genus' => 'map<concept,concept>?',
                'siblings' => 'map<concept,list<concept>>?',
                'functions' => 'map<concept,list<purpose>>?',
                'isa' => 'map<concept,list<parent>>?',
                'mechanism_chain' => 'list<event>?',
            ],
            'output_contract' => ['analysis' => 'candidate part_of, broken, alternative, lost purposes and breaks'],
            'preconditions' => ['explicit_part_relations', 'explicit_essential_traits'],
            'failure_modes' => ['INVALID_PART_MAP', 'INVALID_ESSENTIAL_TRAIT', 'INVALID_MECHANISM_CHAIN'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $analysis = (new CounterfactualPartRemoval())->analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $analysis['part_of']
                    ? 'Counterfactual removal of ' . $analysis['matched_part'] . ': ' . ($analysis['broken'] ? 'essential trait broken' : 'essence intact')
                    : 'Requested part is not an explicit part of the whole.',
                output: ['analysis' => $analysis],
                limitations: [
                    'Counterfactual result is candidate-only and relies on explicitly supplied essential traits, alternatives and purposes.',
                    'No event is replayed, no world state is modified and nothing is promoted to fact.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function prototypeReadinessProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.proto_readiness', '1.0.0', [
            'title' => 'Explicit data gate before bounded prototype search',
            'domain' => 'executive',
            'input_contract' => [
                'parents' => 'list<{id,facts,slots?}>',
                'context' => '{required_slots?,source_kinds?,new_share?,unfound?}',
                'rules' => '{min_confirmed_share?,max_saturation_new_share?,required_source_kinds?}?',
            ],
            'output_contract' => ['dossier' => 'ready flag, checks, failed list, evidence share and source kinds'],
            'preconditions' => ['explicit_parent_facts', 'explicit_source_and_saturation_context'],
            'failure_modes' => ['INVALID_PARENT', 'INVALID_FACT', 'INVALID_RULE'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $dossier = (new PrototypeReadinessGate())->check($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Prototype readiness gate: ' . ($dossier['ready'] ? 'READY' : 'NOT_READY (' . implode(', ', $dossier['failed']) . ')'),
                output: ['dossier' => $dossier],
                limitations: [
                    'A ready dossier only permits bounded internal search; it grants no truth, deployment or external action authority.',
                    'Missing unfound list, low confirmed share, saturation or insufficient source kinds keep the gate closed.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function prototypeSlotAlignProcedure(): InternalProcedure
    {
        return new CallbackProcedure('parietal.prototype_slot_align', '1.0.0', [
            'title' => 'Deterministic alignment of parent-class prototype slots',
            'domain' => 'structure',
            'input_contract' => [
                'parents' => 'list<{id,facts}>',
                'alphas' => 'map<parent,number>?',
                'isa' => 'map<concept,list<parent>>?',
                'opposite_of' => 'list<{from,to,proof?}>?',
                'disjoint_pairs' => 'list<{a,b,proof?}>?',
            ],
            'output_contract' => ['alignment' => 'slots with categories, candidates, free candidates, conflicts, stats and distances'],
            'preconditions' => ['explicit_parent_facts', 'explicit_opposition_data'],
            'failure_modes' => ['INVALID_PARENT', 'INVALID_FACT', 'INVALID_ALPHA', 'DUPLICATE_SLOT_KEY'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $alignment = (new PrototypeSlotAligner())->align($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Prototype slot alignment produced ' . count($alignment['slots']) . ' slot(s).',
                output: ['alignment' => $alignment],
                limitations: [
                    'Slot categories and incompatibility are derived only from explicit facts and opposition declarations; no identity merge is performed.',
                    'Complementary slots keep an explicit free none-candidate instead of guessing a missing value.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function superpositionCollapseProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.superposition_collapse', '1.0.0', [
            'title' => 'Bounded collapse of aligned prototype slots under an explicit situation',
            'domain' => 'reasoning',
            'input_contract' => [
                'alignment' => 'prototype slot alignment',
                'situation' => '{forbid?,require?,pins?,bounds?,environment?}?',
                'arcs' => 'list<{a,b,relation?,pairs}>?',
                'options' => '{max_prototypes?,max_nodes?,adapter_weight?}?',
                'isa' => 'map<concept,list<parent>>?',
                'oppositions' => 'list<{a,b}>?',
                'readiness' => 'readiness gate input?',
                'mutation' => 'mutation operator context and ordered operators?',
            ],
            'output_contract' => ['collapse' => 'consistent flag, slot domains, AC-3 removals and ranked prototype recipes'],
            'preconditions' => ['aligned_prototype_slots', 'explicit_situation_and_arcs'],
            'failure_modes' => ['INVALID_ALIGNMENT', 'INVALID_SITUATION', 'INVALID_ARC', 'INVALID_OPTION'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $collapse = (new SuperpositionCollapseEngine())->collapse($invocation->input);
            $reasonLabel = $collapse['reason'] ?? ($collapse['inconsistent'][0]['reason'] ?? 'unspecified');
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Superposition collapse: ' . ($collapse['consistent'] ? 'consistent' : 'inconsistent (' . (string) $reasonLabel . ')')
                    . ', prototypes=' . count($collapse['prototypes']) . ', evaluated=' . $collapse['evaluated'] . '.',
                output: ['collapse' => $collapse],
                limitations: [
                    'Prototypes are ranked candidate recipes by cost and deterministic tie-break; no winner, truth or external action is selected.',
                    'Contradictory recipes are reported as needs_mutation; mutation runs only when an explicit mutation context and ordered operators are supplied, and never promotes facts.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function prototypeMutationProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.proto_mutate', '1.0.0', [
            'title' => 'Explicit operator-driven resolution of contradictory prototype recipes',
            'domain' => 'reasoning',
            'input_contract' => [
                'recipe' => '{values, conflicts, needs_mutation?}',
                'slots' => 'aligned prototype slots',
                'operators' => 'ordered list<{id,action,kind?,lo?,hi?,title?}>',
                'slot_kinds' => 'map<rel,string>?',
                'isa' => 'map<concept,list<parent>>?',
                'opposite_of' => 'list<{from,to}>?',
                'disjoint_pairs' => 'list<{a,b}>?',
                'siblings' => 'map<concept,list<concept>>?',
                'genus' => 'map<concept,concept>?',
                'children' => 'map<concept,list<concept>>?',
            ],
            'output_contract' => ['resolution' => 'applied mutations, unhandled conflicts and updated recipe'],
            'preconditions' => ['explicit_conflict_list', 'explicit_ordered_operators', 'explicit_world_neighbors'],
            'failure_modes' => ['INVALID_RECIPE', 'INVALID_OPERATOR', 'INVALID_CONTEXT', 'INVALID_CONFLICT'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $resolution = (new PrototypeMutationOperator())->mutate($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Prototype mutation resolved ' . $resolution['resolved'] . ' conflict(s), unhandled=' . count($resolution['unhandled']) . '.',
                output: ['resolution' => $resolution],
                limitations: [
                    'Mutation applies only explicitly supplied ordered operators over explicit world neighbor/opposition data; it does not invent values or operators.',
                    'Unhandled conflicts remain in needs_mutation; mutation result stays a candidate recipe, not truth or a selected winner.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function epistemicCalibrationProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.epistemic_calibrate', '1.0.0', [
            'title' => 'Two-dimensional epistemic calibration and false-precision guard',
            'domain' => 'judgment',
            'input_contract' => [
                'operation' => 'truth|revise|chain|interval|honest|false_precision',
                'params' => 'map<string,number>?',
                'evidence' => 'list<evidence> for truth',
                'families' => 'map<prefix,family> for truth',
                'a' => 'assessment for revise',
                'b' => 'assessment for revise',
                'links' => 'list<link> for chain',
                'item' => 'interval input for interval',
                'value' => 'number for honest',
                'lo' => 'number for honest',
                'hi' => 'number for honest',
                'text' => 'string for false_precision',
                'rel' => 'number for false_precision',
            ],
            'output_contract' => ['operation' => 'selected operation', 'result' => 'calibrated candidate assessment'],
            'preconditions' => ['explicit_evidence_or_values', 'explicit_source_family_mapping'],
            'failure_modes' => ['UNSUPPORTED_OPERATION', 'INVALID_INPUT', 'INVALID_PARAM'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $operation = $invocation->input['operation'] ?? 'truth';
            if (!is_string($operation)) {
                throw new InvalidArgumentException('epistemic operation must be a string.');
            }
            $params = $invocation->input['params'] ?? [];
            if (!is_array($params)) {
                throw new InvalidArgumentException('params must be an array.');
            }
            $engine = new EpistemicCalibrationEngine($params);
            $input = $invocation->input;
            $result = match ($operation) {
                'truth' => $engine->truth(
                    is_array($input['evidence'] ?? null) ? $input['evidence'] : throw new InvalidArgumentException('truth requires evidence list.'),
                    is_array($input['families'] ?? null) ? $input['families'] : []
                ),
                'revise' => $engine->revise(
                    is_array($input['a'] ?? null) ? $input['a'] : throw new InvalidArgumentException('revise requires assessment a.'),
                    is_array($input['b'] ?? null) ? $input['b'] : throw new InvalidArgumentException('revise requires assessment b.')
                ),
                'chain' => $engine->chain(
                    is_array($input['links'] ?? null) ? $input['links'] : throw new InvalidArgumentException('chain requires links list.')
                ),
                'interval' => $engine->interval(
                    is_array($input['item'] ?? null) ? $input['item'] : throw new InvalidArgumentException('interval requires item array.')
                ),
                'honest' => $engine->honest(
                    isset($input['value']) && (is_int($input['value']) || is_float($input['value'])) ? (float) $input['value'] : throw new InvalidArgumentException('honest requires numeric value.'),
                    isset($input['lo']) && (is_int($input['lo']) || is_float($input['lo'])) ? (float) $input['lo'] : throw new InvalidArgumentException('honest requires numeric lo.'),
                    isset($input['hi']) && (is_int($input['hi']) || is_float($input['hi'])) ? (float) $input['hi'] : throw new InvalidArgumentException('honest requires numeric hi.')
                ),
                'false_precision' => $engine->falsePrecision(
                    is_string($input['text'] ?? null) ? $input['text'] : throw new InvalidArgumentException('false_precision requires text.'),
                    isset($input['rel']) && (is_int($input['rel']) || is_float($input['rel'])) ? (float) $input['rel'] : throw new InvalidArgumentException('false_precision requires numeric rel.')
                ),
                default => throw new InvalidArgumentException('Unsupported epistemic operation: ' . $operation),
            };
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Epistemic calibration completed: ' . $operation . '.',
                output: ['operation' => $operation, 'result' => $result],
                limitations: [
                    'Calibration scores are candidate assessments over explicitly supplied evidence; they do not prove truth or authorize action.',
                    'Interval propagation through an arbitrary callable is available to direct PHP callers; runtime data input intentionally exposes only serializable operations.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function selfReliabilityProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.self_reliability', '1.0.0', [
            'title' => 'Experience-based procedural reliability counters and rates',
            'domain' => 'procedural',
            'input_contract' => [
                'operation' => 'record|stats|all|rate',
                'state' => 'map<key,counters>?',
                'key' => 'string for record/stats',
                'event' => 'calibration event for record',
                'counters' => 'counters for rate',
                'weights' => 'map<string,number>?',
                'limit' => 'int 1..200 for all?',
            ],
            'output_contract' => ['operation' => 'selected operation', 'result' => 'updated state or reliability statistics'],
            'preconditions' => ['explicit_counters_state'],
            'failure_modes' => ['UNKNOWN_EVENT', 'INVALID_KEY', 'INVALID_COUNTER', 'INVALID_WEIGHT'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $operation = $invocation->input['operation'] ?? 'stats';
            if (!is_string($operation)) {
                throw new InvalidArgumentException('operation must be a string.');
            }
            $state = $invocation->input['state'] ?? [];
            if (!is_array($state)) {
                throw new InvalidArgumentException('state must be an array.');
            }
            $weights = $invocation->input['weights'] ?? [];
            if (!is_array($weights)) {
                throw new InvalidArgumentException('weights must be an array.');
            }
            $calibrator = new SelfReliabilityCalibrator();
            $result = match ($operation) {
                'record' => (static function () use ($calibrator, $invocation, $state, $weights): array {
                    $key = $invocation->input['key'] ?? null;
                    $event = $invocation->input['event'] ?? null;
                    if (!is_string($key) || !is_string($event)) {
                        throw new InvalidArgumentException('record requires string key and event.');
                    }
                    $next = $calibrator->record($state, $key, $event);
                    return ['state' => $next, 'stats' => $calibrator->stats(mb_substr(trim($key), 0, 60), $next, $weights)];
                })(),
                'stats' => (static function () use ($calibrator, $invocation, $state, $weights): array {
                    $key = $invocation->input['key'] ?? null;
                    if (!is_string($key)) {
                        throw new InvalidArgumentException('stats requires string key.');
                    }
                    return $calibrator->stats($key, $state, $weights);
                })(),
                'all' => $calibrator->all($state, $weights, is_int($invocation->input['limit'] ?? null) ? $invocation->input['limit'] : 20),
                'rate' => (static function () use ($calibrator, $invocation, $weights): array {
                    $counters = $invocation->input['counters'] ?? null;
                    if (!is_array($counters)) {
                        throw new InvalidArgumentException('rate requires counters map.');
                    }
                    return ['reliability' => $calibrator->rate($counters, $weights)];
                })(),
                default => throw new InvalidArgumentException('Unsupported reliability operation: ' . $operation),
            };
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Self-reliability calibration completed: ' . $operation . '.',
                output: ['operation' => $operation, 'result' => $result],
                limitations: [
                    'Reliability is an experience estimate over explicit counters with a prior; it does not grant authority or certainty.',
                    'The procedure is pure: recording returns a new state map and never writes to long-term memory or a database.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function decisionAuthorityProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.decision_authority', '1.0.0', [
            'title' => 'Authority level, expected-loss and action recommendation over explicit rules',
            'domain' => 'decision',
            'input_contract' => [
                'operation' => 'evaluate|revisit',
                'rules' => 'ordered list<{id,level,safety,touches_external,reversibility,norm,note?}>',
                'thresholds' => 'map<string,number>?',
                'uncertainty_rules' => 'map<kind,resolver>?',
                'decision' => '{safety?,touches_external?,reversibility?,norm?,uncertainty?,outcomes?,probe?,point?}',
                'conditions' => 'list<{param,op,value}> for revisit',
                'params' => 'map<string,scalar> for revisit',
            ],
            'output_contract' => ['evaluation or revisit_required candidate result'],
            'preconditions' => ['explicit_ordered_authority_rules', 'explicit_outcomes_and_thresholds'],
            'failure_modes' => ['INVALID_RULE', 'INVALID_DECISION', 'INVALID_CONDITION', 'UNSUPPORTED_OPERATION'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $operation = $invocation->input['operation'] ?? 'evaluate';
            if (!is_string($operation)) {
                throw new InvalidArgumentException('operation must be a string.');
            }
            if ($operation === 'evaluate') {
                $evaluation = (new DecisionAuthorityEvaluator())->evaluate($invocation->input);
                return new InternalResult(
                    status: InternalResult::STATUS_COMPLETED,
                    summary: 'Decision authority: level=' . $evaluation['choice']['level']
                        . ', action=' . $evaluation['choice']['action']
                        . ', risk=' . $evaluation['risk'] . '.',
                    output: ['operation' => 'evaluate', 'evaluation' => $evaluation],
                    limitations: [
                        'The result is a candidate recommendation computed from explicit policy rules, thresholds and outcomes; no action is executed.',
                        'Rules and thresholds require policy review; expected-loss arithmetic does not prove that a decision is safe.',
                    ],
                    verificationStatus: 'SELF_CHECKED_ONLY'
                );
            }
            if ($operation === 'revisit') {
                $conditions = $invocation->input['conditions'] ?? null;
                $params = $invocation->input['params'] ?? null;
                if (!is_array($conditions) || !array_is_list($conditions) || !is_array($params)) {
                    throw new InvalidArgumentException('revisit requires conditions list and params map.');
                }
                $required = (new DecisionAuthorityEvaluator())->revisit($conditions, $params);
                return new InternalResult(
                    status: InternalResult::STATUS_COMPLETED,
                    summary: 'Decision revisit check: ' . ($required ? 'REVISIT_REQUIRED' : 'NO_TRIGGER') . '.',
                    output: ['operation' => 'revisit', 'revisit_required' => $required],
                    limitations: [
                        'Revision check evaluates explicit invalidation conditions only; cascade and journal persistence are outside this procedure.',
                    ],
                    verificationStatus: 'SELF_CHECKED_ONLY'
                );
            }
            throw new InvalidArgumentException('Unsupported decision authority operation: ' . $operation);
        });
    }

    private static function structuralAnalogyProcedure(): InternalProcedure
    {
        return new CallbackProcedure('parietal.structural_analogy', '1.0.0', [
            'title' => 'Bounded deterministic structural analogy between two snapshot nodes',
            'domain' => 'structure',
            'input_contract' => [
                'source' => 'string id up to 60 chars',
                'target' => 'string id up to 60 chars, different from source',
                'limit' => 'int 1..100?',
                'snapshot' => '{version?,entities|tables.entity,links|tables.link}',
            ],
            'output_contract' => ['analogy' => 'mapping, matched edges, hypothesis transfers and verification question'],
            'preconditions' => ['explicit_snapshot_entities_and_links'],
            'failure_modes' => ['INVALID_ID', 'MISSING_ENTITY', 'INVALID_SNAPSHOT', 'INVALID_LIMIT'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $analogy = (new StructuralAnalogyEngine())->analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Structural analogy mapped ' . count($analogy['mapping']) . ' node(s), matched ' . count($analogy['matched']) . ' edge(s), transfers=' . count($analogy['transfers']) . '.',
                output: ['analogy' => $analogy],
                limitations: [
                    'Matched edges are structural evidence only; transferred propositions remain hypotheses, never facts.',
                    'Bounds: at most 100 mapped nodes, 20 transfers and 2000 ms wall clock; elapsed time is informational and non-deterministic.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function weaknessRemedyProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.weakness_remedies', '1.0.0', [
            'title' => 'Weakness, remedy and stronger-material evaluation over explicit relations',
            'domain' => 'reasoning',
            'input_contract' => [
                'topic' => 'string',
                'relations' => 'list<{concept,rel,object,from?}>',
                'isa' => 'map<concept,list<parent>>?',
                'weaknesses' => 'list<{concept,part?,failure,cause?,note?,addr?}>',
                'remedies' => 'list<{failure,target,...}>?',
                'weakness_params' => 'map<failure,param>?',
                'measures' => 'list<{concept,param,num,den?,unit,title?}>?',
                'material_class' => 'string? for material isa check',
            ],
            'output_contract' => ['analysis' => 'weakness candidates with remedies and stronger material alternative'],
            'preconditions' => ['explicit_relation_rows', 'explicit_weakness_and_remedy_data'],
            'failure_modes' => ['INVALID_TOPIC', 'INVALID_RELATION', 'INVALID_WEAKNESS', 'INVALID_MEASURE'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $analysis = (new WeaknessRemedyAnalyzer())->analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Weakness analysis produced ' . $analysis['count'] . ' candidate weakness(es) for ' . $analysis['topic'] . '.',
                output: ['analysis' => $analysis],
                limitations: [
                    'Weakness, remedy and material alternatives depend solely on explicit input data; missing measurements remain absent.',
                    'Rational comparisons avoid division; material_class must be supplied to reproduce class-based material checks.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function hypothesisMetaReviewProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.hypothesis_meta_review', '1.0.0', [
            'title' => 'Metacognitive candidate review of one hypothesis over explicit session data',
            'domain' => 'judgment',
            'input_contract' => [
                'subject' => 'string',
                'relation' => 'string',
                'hypothesis' => '{value,evidence,origin,score,state?,checks?}',
                'alternatives' => 'list<{score}>?',
                'rules' => 'map<body,[support,made,conf]|{support,made,conf}>?',
                'chains' => 'map<body,list<list<node>>>?',
                'slice_fans' => 'map<node,number>?',
                'global_fan' => 'map<value,number>?',
                'kinds' => 'list<string>?',
                'config' => 'map<string,number>?',
            ],
            'output_contract' => ['review' => 'verdict, flaws, notes, cause, consequence and algorithm steps'],
            'preconditions' => ['explicit_hypothesis_evidence_and_rules'],
            'failure_modes' => ['INVALID_HYPOTHESIS', 'INVALID_RULES', 'INVALID_CHAINS', 'INVALID_CONFIG'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $review = (new HypothesisMetaReviewer())->review($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Hypothesis meta review: ' . $review['verdict'] . ($review['flaws'] === [] ? '' : ' (' . implode(', ', $review['flaws']) . ')') . '.',
                output: ['review' => $review],
                limitations: [
                    'Verdict grounded/weak/suspect is a candidate review over explicit rule statistics and chains; it does not confirm truth.',
                    'No journal is written, no hypothesis is selected and no fact is promoted.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function prototypeSlotBindProcedure(): InternalProcedure
    {
        return new CallbackProcedure('parietal.prototype_slot_bind', '1.0.0', [
            'title' => 'Bind free and conflicting prototype slots from explicit candidate pools',
            'domain' => 'structure',
            'input_contract' => [
                'alignment' => 'prototype slot alignment',
                'situation' => '{forbid?,require?,pins?,environment?}?',
                'candidate_pools' => 'map<slot_key,list<{value,unit?,status?,proof?,use?,role?}>>',
                'isa' => 'map<concept,list<parent>>?',
                'oppositions' => 'list<{a,b}>?',
                'limit' => 'int 0..1000?',
            ],
            'output_contract' => ['alignment' => 'alignment with bound candidates and bindings count per slot'],
            'preconditions' => ['aligned_prototype_slots', 'explicit_candidate_pools'],
            'failure_modes' => ['INVALID_ALIGNMENT', 'INVALID_POOL', 'INVALID_SITUATION', 'INVALID_LIMIT'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $bound = (new PrototypeSlotBinder())->bind($invocation->input);
            $added = array_sum($bound['bindings']);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Prototype slot binding added ' . $added . ' candidate(s) across ' . count($bound['bindings']) . ' slot(s).',
                output: ['alignment' => $bound],
                limitations: [
                    'Bound candidates come only from explicit pools filtered by explicit forbids, requirements, pins and oppositions.',
                    'Binding prepares a candidate alignment for bounded collapse; it does not choose values, prove truth or mutate long-term memory.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function taskPlanProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.task_plan', '1.0.0', [
            'title' => 'Deterministic task text parsing into an ordered candidate plan',
            'domain' => 'planning',
            'input_contract' => [
                'operation' => 'plan|bind|render|signalled',
                'task' => 'string for plan',
                'vocab' => '{word,label,kernel} explicit vocabulary',
                'plan' => 'plan object for bind/render/signalled',
                'act_map' => 'map<step_text,act_id|null>? for bind',
            ],
            'output_contract' => ['plan or rendered text or signalled flag'],
            'preconditions' => ['explicit_vocabulary', 'pure_text_input'],
            'failure_modes' => ['UNSUPPORTED_OPERATION', 'INVALID_VOCAB', 'INVALID_PLAN', 'INVALID_ACT_MAP'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $operation = $invocation->input['operation'] ?? 'plan';
            if (!is_string($operation)) {
                throw new InvalidArgumentException('operation must be a string.');
            }
            $input = $invocation->input;
            return match ($operation) {
                'plan' => (static function () use ($input): InternalResult {
                    $task = $input['task'] ?? null;
                    $vocab = $input['vocab'] ?? null;
                    if (!is_string($task) || !is_array($vocab)) {
                        throw new InvalidArgumentException('plan requires string task and vocab array.');
                    }
                    $plan = TaskPlanParser::plan($task, $vocab);
                    return new InternalResult(
                        status: InternalResult::STATUS_COMPLETED,
                        summary: 'Task plan parsed: shape=' . $plan['shape'] . ', steps=' . count($plan['steps']) . ', questions=' . count($plan['questions']) . '.',
                        output: ['operation' => 'plan', 'plan' => $plan],
                        limitations: [
                            'Parsing is a pure function of text and explicit vocabulary; no memory is read and no step is executed.',
                            'Unresolved or short steps remain explicit questions; plan steps are candidates only.',
                        ],
                        verificationStatus: 'SELF_CHECKED_ONLY'
                    );
                })(),
                'bind' => (static function () use ($input): InternalResult {
                    $plan = $input['plan'] ?? null;
                    $vocab = $input['vocab'] ?? null;
                    if (!is_array($plan) || !is_array($vocab)) {
                        throw new InvalidArgumentException('bind requires plan and vocab arrays.');
                    }
                    $actMap = $input['act_map'] ?? [];
                    if (!is_array($actMap)) {
                        throw new InvalidArgumentException('act_map must be a map.');
                    }
                    foreach ($actMap as $text => $act) {
                        if (!is_string($text) || ($act !== null && !is_string($act))) {
                            throw new InvalidArgumentException('act_map must map strings to strings or null.');
                        }
                    }
                    $bound = TaskPlanParser::bind($plan, $vocab, static function (string $text) use ($actMap): array {
                        $act = $actMap[$text] ?? null;
                        return ['act' => is_string($act) ? $act : null];
                    });
                    return new InternalResult(
                        status: InternalResult::STATUS_COMPLETED,
                        summary: 'Task plan bound: steps=' . count($bound['steps']) . ', questions=' . count($bound['questions']) . '.',
                        output: ['operation' => 'bind', 'plan' => $bound],
                        limitations: [
                            'Explicit act_map is the only action resolver; unmatched steps stay unknown or kernel matched and never execute.',
                        ],
                        verificationStatus: 'SELF_CHECKED_ONLY'
                    );
                })(),
                'render' => (static function () use ($input): InternalResult {
                    $plan = $input['plan'] ?? null;
                    $vocab = $input['vocab'] ?? null;
                    if (!is_array($plan) || !is_array($vocab)) {
                        throw new InvalidArgumentException('render requires plan and vocab arrays.');
                    }
                    $text = TaskPlanParser::render($plan, $vocab);
                    return new InternalResult(
                        status: InternalResult::STATUS_COMPLETED,
                        summary: 'Task plan rendered with ' . count($plan['steps']) . ' step(s).',
                        output: ['operation' => 'render', 'text' => $text],
                        limitations: ['Rendered text is a presentation of candidate steps and questions, not an execution authorization.'],
                        verificationStatus: 'SELF_CHECKED_ONLY'
                    );
                })(),
                'signalled' => (static function () use ($input): InternalResult {
                    $plan = $input['plan'] ?? null;
                    if (!is_array($plan)) {
                        throw new InvalidArgumentException('signalled requires plan array.');
                    }
                    $signalled = TaskPlanParser::signalled($plan);
                    return new InternalResult(
                        status: InternalResult::STATUS_COMPLETED,
                        summary: 'Task plan signal detection: ' . ($signalled ? 'SIGNALLED' : 'NOT_SIGNALLED') . '.',
                        output: ['operation' => 'signalled', 'signalled' => $signalled],
                        limitations: ['Signals are explicit ordering, goal or loop markers from the supplied vocabulary.'],
                        verificationStatus: 'SELF_CHECKED_ONLY'
                    );
                })(),
                default => throw new InvalidArgumentException('Unsupported task plan operation: ' . $operation),
            };
        });
    }

    private static function motiveResolveProcedure(): InternalProcedure
    {
        return new CallbackProcedure('limbic.motive_resolve', '1.0.0', [
            'title' => 'Layered motive and driving-cause resolution over explicit data',
            'domain' => 'motivation',
            'input_contract' => [
                'subject' => 'string',
                'act' => 'string|null?',
                'isa' => 'map<concept,list<parent>>?',
                'drives' => 'map<concept,list<{act,kind,cause,why}>>?',
                'drive_rules' => 'map<class,list<{act,kind,cause,why}>>?',
                'analogies' => 'list<{subject,drives}>?',
                'heads' => 'map<concept,string>?',
                'living_class' => 'string?',
                'matter_class' => 'string?',
            ],
            'output_contract' => ['motive' => 'resolved candidate motive with layer and hypothesis flag'],
            'preconditions' => ['explicit_drives_rules_and_analogies'],
            'failure_modes' => ['INVALID_SUBJECT', 'INVALID_DRIVE', 'INVALID_RULE', 'INVALID_ANALOGY'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $resolution = (new MotiveResolver())->resolve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Motive resolution: ' . ($resolution['layer'] ?? 'none') . ', known=' . ($resolution['known'] ? 'true' : 'false') . '.',
                output: ['motive' => $resolution],
                limitations: [
                    'Drives and rules come only from explicit input; class rules, inert fallback and analogy results remain hypotheses.',
                    'Resolution does not verify truth, change the subject or write memory.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function claimConsistencyProcedure(): InternalProcedure
    {
        return new CallbackProcedure('temporal.claim_consistency', '1.0.0', [
            'title' => 'Claim reconciliation and temporal co-existence analysis',
            'domain' => 'temporal',
            'input_contract' => [
                'operation' => 'reconcile|together|century|century_span',
                'props' => 'list<{entity,attr,value?,source,y_from?}>',
                'statements' => 'list<{id,source,subj,act,obj,neg}>? for reconcile',
                'single_attributes' => 'list<string>?',
                'exclude_sources' => 'list<string>?',
                'conflicts' => 'list<{kind,subject,attr}>? for together',
                'a' => 'string for together',
                'b' => 'string for together',
                'year' => 'integer for century operations',
            ],
            'output_contract' => ['analysis' => 'conflicts, agreements, co-existence answer or century span'],
            'preconditions' => ['explicit_props_and_statements'],
            'failure_modes' => ['UNSUPPORTED_OPERATION', 'INVALID_PROPERTY', 'INVALID_STATEMENT', 'INVALID_CONFLICT'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $analysis = (new ClaimConsistencyAnalyzer())->analyze($invocation->input);
            $summary = match ($analysis['operation']) {
                'reconcile' => 'Claim reconciliation: conflicts=' . $analysis['conflict_count'] . ', agrees=' . $analysis['agree_count'] . '.',
                'together' => 'Temporal co-existence: answer=' . $analysis['answer'] . '.',
                default => 'Century mapping: year=' . $analysis['year'] . ', century=' . $analysis['century'] . '.',
            };
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['analysis' => $analysis],
                limitations: [
                    'Conflicts preserve both sides and are never resolved by choosing a winner; missing or disputed years stay unknown.',
                    'Only explicit input rows are considered; no database is queried or modified.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function decisionRevisionProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.decision_revision_plan', '1.0.0', [
            'title' => 'Decision review plan after an explicit specification patch',
            'domain' => 'decision',
            'input_contract' => [
                'operation' => 'analyze_patch|flatten',
                'before' => 'array spec before patch',
                'after' => 'array spec after patch',
                'decisions' => 'list<{seq,point?,project?,assumptions?,grounds?,invalidation?,superseded_by?}>',
                'project' => 'string?',
                'spec' => 'array spec for flatten',
            ],
            'output_contract' => ['revision_plan or flattened map'],
            'preconditions' => ['explicit_before_after_and_decisions'],
            'failure_modes' => ['UNSUPPORTED_OPERATION', 'INVALID_SPEC', 'INVALID_DECISION', 'INVALID_CONDITION'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $operation = $invocation->input['operation'] ?? 'analyze_patch';
            if (!is_string($operation)) {
                throw new InvalidArgumentException('operation must be a string.');
            }
            $planner = new DecisionRevisionPlanner();
            if ($operation === 'flatten') {
                $spec = $invocation->input['spec'] ?? null;
                if (!is_array($spec)) {
                    throw new InvalidArgumentException('flatten requires spec array.');
                }
                $flat = $planner->flatten($spec);
                return new InternalResult(
                    status: InternalResult::STATUS_COMPLETED,
                    summary: 'Specification flattened to ' . count($flat) . ' key(s).',
                    output: ['operation' => 'flatten', 'flattened' => $flat],
                    limitations: ['Flattening preserves explicit values and short aliases; it does not interpret domain meaning.'],
                    verificationStatus: 'SELF_CHECKED_ONLY'
                );
            }
            if ($operation === 'analyze_patch') {
                $report = $planner->analyzePatch($invocation->input);
                return new InternalResult(
                    status: InternalResult::STATUS_COMPLETED,
                    summary: 'Decision revision plan: changed=' . $report['changed_count'] . ', revisions=' . $report['revision_count'] . '.',
                    output: ['operation' => 'analyze_patch', 'revision_plan' => $report],
                    limitations: [
                        'Review plan is candidate-only: decisions are not mutated or deleted and no journal is written.',
                        'Cascade follows explicit decision:seq grounds only; reviewer identity and authorization are outside this procedure.',
                    ],
                    verificationStatus: 'SELF_CHECKED_ONLY'
                );
            }
            throw new InvalidArgumentException('Unsupported decision revision operation: ' . $operation);
        });
    }

    private static function silhouetteRecognizeProcedure(): InternalProcedure
    {
        return new CallbackProcedure('occipital.silhouette_recognize', '1.0.0', [
            'title' => 'Weighted silhouette match over explicit templates and contours',
            'domain' => 'perception',
            'input_contract' => [
                'operation' => 'match|best|view',
                'object' => '{aspect?,extent?,circularity?,convexity?,elongation?,symmetry?,holes?,corners?} fractions',
                'concept' => 'string for match/view',
                'except' => 'string|null for best',
                'templates' => 'list<{concept(frame id),view,percent-scale features,holes,corners}>',
                'contours' => 'list<{concept,n,features fractions,source?}>?',
                'weights' => 'map<feature,number>?',
                'views' => 'list<string>?',
                'frames' => 'map<concept,frame>?',
                'exclude_source' => 'string|null?',
                'like_limit' => 'int? default 60',
            ],
            'output_contract' => ['recognition' => 'match candidate with distance, score and address or view name'],
            'preconditions' => ['explicit_object_features_and_templates'],
            'failure_modes' => ['INVALID_OBJECT', 'INVALID_TEMPLATE', 'INVALID_OPERATION', 'INVALID_WEIGHTS'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $recognition = (new SilhouetteRecognizer())->analyze($invocation->input);
            $summary = 'Silhouette ' . $recognition['operation'] . ': ';
            if ($recognition['operation'] === 'view') {
                $summary .= 'view=' . $recognition['result']['view'];
            } else {
                $match = $recognition['result']['match'];
                $summary .= $match === null ? 'no template match' : 'concept=' . $match['concept'] . ', score=' . $match['score'] . ', distance=' . round($match['distance'], 6);
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary . '.',
                output: ['recognition' => $recognition],
                limitations: [
                    'Recognition is a candidate nearest silhouette with a score; it never proves identity and does not decode images.',
                    'Template feature signs use percent scale (fraction x100), object features use fractions; weights and contours are explicit inputs.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function visualSceneProcedure(): InternalProcedure
    {
        return new CallbackProcedure('occipital.interpret_scene', '1.0.0', [
            'title' => 'Rule-table interpretation of explicit scene objects and relations',
            'domain' => 'perception',
            'input_contract' => [
                'scene' => '{objects:list<object>,relations?:list,scale?:{mmPerPx?}}',
                'shape_rules' => 'list<{value,when:map<feature,condition>}>',
                'color_rules' => 'list<{value,when}>',
                'size_rules' => 'list<{value,when}>',
                'defaults' => '{shape?,color?,size?}?',
                'typical_sizes' => 'list<{concept,length,width,height}>?',
                'known_concepts' => 'list<string>?',
                'excluded_size_concepts' => 'list<string>?',
            ],
            'output_contract' => ['scene' => 'objects with shape/color/size/like candidates, filtered relations and scale flag'],
            'preconditions' => ['explicit_scene_features_and_rule_tables'],
            'failure_modes' => ['INVALID_SCENE', 'INVALID_RULE', 'INVALID_TYPICAL_SIZE', 'INVALID_CONDITION'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $scene = (new VisualSceneInterpreter())->analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Visual scene interpreted: objects=' . count($scene['objects']) . ', relations=' . count($scene['relations']) . ', scale=' . ($scene['scale'] ? 'true' : 'false') . '.',
                output: ['scene' => $scene],
                limitations: [
                    'Interpretation is a candidate-only classification by explicit ordered rule tables; no image decoding or identity proof is performed.',
                    'Size similarity uses explicit typical sizes in millimetres with 2/3..1.5 side ratio and log error.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function exactFractionProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.exact_fraction', '1.0.0', [
            'title' => 'Exact rational arithmetic and expression evaluation',
            'domain' => 'procedural',
            'input_contract' => [
                'operation' => 'fraction|reduce|op|evaluate|text',
                'value' => 'decimal/comma string for fraction',
                'num' => 'int for reduce', 'den' => 'non-zero int for reduce',
                'op' => '+|-|*|/|:|^ for op',
                'a' => '[numerator,denominator] for op', 'b' => '[numerator,denominator] for op',
                'units' => 'list<{t|type,num?|text?}> for evaluate',
                'fraction' => '[numerator,denominator] for text',
            ],
            'output_contract' => ['fraction' => 'exact fraction, formatted text or evaluation result'],
            'preconditions' => ['integer_fraction_inputs'],
            'failure_modes' => ['INVALID_NUMBER', 'DIVISION_BY_ZERO', 'POWER_OUT_OF_RANGE', 'UNSUPPORTED_OPERATION'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new ExactFractionCalculator())->analyze($invocation->input);
            $result = $report['result'];
            $summary = 'Exact fraction operation ' . $report['operation'] . ': ' . (is_array($result) ? '[' . $result[0] . ',' . $result[1] . ']' : (is_string($result) ? $result : 'none')) . '.';
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['fraction' => $report],
                limitations: [
                    'Arithmetic uses integer fractions only; floating point is not used for calculation results.',
                    'Evaluation returns null for malformed or non-evaluable unit streams; power exponent is bounded to 0..64.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function creativeTransformProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.creative_transform', '1.0.0', [
            'title' => 'Candidate feature transfer from donor concept to base concept',
            'domain' => 'reasoning',
            'input_contract' => [
                'base' => 'string',
                'donor' => 'string',
                'relations' => 'list<{concept,rel,object,from?}>',
                'isa' => 'map<concept,list<parent>>?',
                'essence' => 'list<{concept,kind,rel?,obj?,note?}>?',
            ],
            'output_contract' => ['transform' => 'candidate transferred parts/uses/can, both flag, kept essence or reason'],
            'preconditions' => ['explicit_relations_and_essence'],
            'failure_modes' => ['INVALID_CONCEPT', 'INVALID_RELATION', 'INVALID_ISA', 'INVALID_ESSENCE'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $transform = (new CreativeTransformPlanner())->analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $transform['ok']
                    ? 'Creative transform candidate: parts=' . count($transform['parts']) . ', uses=' . count($transform['uses']) . ', can=' . count($transform['can']) . ', both=' . ($transform['both'] ? 'true' : 'false') . '.'
                    : 'Creative transform rejected: ' . (string) $transform['reason'] . '.',
                output: ['transform' => $transform],
                limitations: [
                    'The transform is a hypothesis candidate from explicit relations and essence; opposite donors are rejected and nothing is stored.',
                    'Satisfying donor essence only marks a possible combination of two essences; verification remains external.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function innerCouncilReviewProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.inner_council_review', '1.0.0', [
            'title' => 'Deterministic four-role council review of a candidate dossier',
            'domain' => 'decision',
            'input_contract' => [
                'operation' => 'review|rank',
                'dossier' => 'dossier object for review',
                'dossiers' => 'list<dossier> for rank',
                'rules' => 'ordered list<{role,feature,op,value,force,fix?,code?}>',
            ],
            'output_contract' => ['review or ranking' => 'verdict, role votes/findings/missing, vetoes, fixes'],
            'preconditions' => ['explicit_ordered_council_rules', 'explicit_dossier_features'],
            'failure_modes' => ['INVALID_DOSSIER', 'INVALID_RULE', 'UNSUPPORTED_OPERATION'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $operation = $invocation->input['operation'] ?? 'review';
            if (!is_string($operation)) {
                throw new InvalidArgumentException('operation must be a string.');
            }
            $reviewer = new InnerCouncilReviewer();
            if ($operation === 'review') {
                $dossier = $invocation->input['dossier'] ?? null;
                if (!is_array($dossier)) {
                    throw new InvalidArgumentException('review requires dossier array.');
                }
                $review = $reviewer->review(['dossier' => $dossier, 'rules' => $invocation->input['rules'] ?? []]);
                return new InternalResult(
                    status: InternalResult::STATUS_COMPLETED,
                    summary: 'Inner council verdict: ' . $review['verdict'] . ', vetoes=' . count($review['vetoes']) . ', fixes=' . count($review['fixes']) . '.',
                    output: ['operation' => 'review', 'review' => $review],
                    limitations: [
                        'Council verdict is a candidate review over explicit rules and dossier features; it does not execute repair or authorize action.',
                        'Missing mandatory evidence yields no_evidence; rule table and dossier must be supplied explicitly.',
                    ],
                    verificationStatus: 'SELF_CHECKED_ONLY'
                );
            }
            if ($operation === 'rank') {
                $ranking = $reviewer->rank([
                    'dossiers' => $invocation->input['dossiers'] ?? [],
                    'rules' => $invocation->input['rules'] ?? [],
                ]);
                return new InternalResult(
                    status: InternalResult::STATUS_COMPLETED,
                    summary: 'Inner council ranked ' . $ranking['count'] . ' candidate dossier(s).',
                    output: ['operation' => 'rank', 'ranking' => $ranking],
                    limitations: ['Ranking is candidate prioritization by verdict, veto count and candidate id; it does not select or execute a winner.'],
                    verificationStatus: 'SELF_CHECKED_ONLY'
                );
            }
            throw new InvalidArgumentException('Unsupported inner council operation: ' . $operation);
        });
    }

    private static function qualityCompareProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.quality_compare', '1.0.0', [
            'title' => 'Normalize and compare submitted evaluation run reports',
            'domain' => 'procedural',
            'input_contract' => [
                'operation' => 'normalize|compare',
                'run' => 'report for normalize',
                'base' => 'baseline report for compare',
                'candidate' => 'candidate report for compare',
            ],
            'output_contract' => ['normalized_run or comparison' => 'verdict, improved, regressed, incomplete and counts'],
            'preconditions' => ['explicit_submitted_reports', 'strict_report_format'],
            'failure_modes' => ['INVALID_REPORT', 'INVALID_SUITE', 'INVALID_CASE', 'UNSUPPORTED_OPERATION'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $operation = $invocation->input['operation'] ?? 'compare';
            if (!is_string($operation)) {
                throw new InvalidArgumentException('operation must be a string.');
            }
            if ($operation === 'normalize') {
                $run = $invocation->input['run'] ?? null;
                if (!is_array($run)) {
                    throw new InvalidArgumentException('normalize requires run array.');
                }
                $normalized = EvaluationRunComparator::normalize($run);
                return new InternalResult(
                    status: InternalResult::STATUS_COMPLETED,
                    summary: 'Evaluation report normalized: suite=' . $normalized['suite']['id'] . ', cases=' . count($normalized['cases']) . '.',
                    output: ['operation' => 'normalize', 'normalized_run' => $normalized],
                    limitations: ['Normalization validates report structure only; it does not verify origin or authenticity of the submitted report.'],
                    verificationStatus: 'SELF_CHECKED_ONLY'
                );
            }
            if ($operation === 'compare') {
                $comparison = (new EvaluationRunComparator())->compare([
                    'base' => $invocation->input['base'] ?? null,
                    'candidate' => $invocation->input['candidate'] ?? null,
                ]);
                return new InternalResult(
                    status: InternalResult::STATUS_COMPLETED,
                    summary: 'Evaluation comparison: verdict=' . $comparison['verdict'] . ', improved=' . count($comparison['improved']) . ', regressed=' . count($comparison['regressed']) . '.',
                    output: ['operation' => 'compare', 'comparison' => $comparison],
                    limitations: [
                        'Reports are treated as submitted_reports (verified=false); comparison never allows activation and cannot hide a regression.',
                        'A regression on any case yields verdict regressed regardless of improvements elsewhere.',
                    ],
                    verificationStatus: 'SELF_CHECKED_ONLY'
                );
            }
            throw new InvalidArgumentException('Unsupported quality comparison operation: ' . $operation);
        });
    }

    private static function impasseResolveProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.impasse_resolve', '1.0.0', [
            'title' => 'Pure impasse-to-subgoal resolution state machine with recipe chunking',
            'domain' => 'reasoning',
            'input_contract' => [
                'operation' => 'from_outcome|strategy|raise|attempt|chunk|resolve|reuse|open',
                'state' => '{subgoals,recipes}?',
                'config' => '{strategies?,recipe_confirm?,recipe_reuse?,recipe_keep?}?',
                'session' => 'string', 'subject_ref' => 'string', 'evidence' => 'array?',
                'impasse_kind' => 'no_operator|operator_tie|operator_conflict|execution_failure|insufficient_evidence',
                'outcome' => 'string|array?', 'id' => 'string', 'subgoal' => 'array', 'proof' => 'array?',
                'schema' => 'string|null?', 'now' => 'int? default 0', 'limit' => 'int?',
            ],
            'output_contract' => ['result' => 'updated state, subgoal view, recipe view or resolution result'],
            'preconditions' => ['explicit_state_map', 'explicit_evidence_and_config'],
            'failure_modes' => ['INVALID_STATE', 'UNKNOWN_IMPASSE_KIND', 'EMPTY_SUBJECT', 'SUBGOAL_NOT_FOUND'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new ImpasseResolutionEngine())->perform($invocation->input);
            $result = $report['result'];
            $summary = 'Impasse operation ' . $report['operation'] . ' completed';
            if (is_array($result)) {
                if (isset($result['subgoal']) && is_array($result['subgoal'])) {
                    $summary .= ': ' . $result['subgoal']['id'] . ' ' . $result['subgoal']['state'] . ' attempts=' . $result['subgoal']['attempts'];
                } elseif (isset($result['recipe']) && is_array($result['recipe'])) {
                    $summary .= ': recipe ' . $result['recipe']['state'] . ' confirmations=' . $result['recipe']['confirmations'];
                } elseif (isset($result['resolved_count'])) {
                    $summary .= ': resolved=' . $result['resolved_count'];
                } elseif (isset($result['open'])) {
                    $summary .= ': open=' . count($result['open']);
                }
            } elseif (is_string($result) || $result === null) {
                $summary .= ': ' . ($result ?? 'null');
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary . '.',
                output: ['operation' => $report['operation'], 'result' => $result],
                limitations: [
                    'State is explicit and pure; nothing is written to long-term memory and no candidate table is modified.',
                    'Recipes are temporary hypotheses confirmed only by repeated explicit resolutions; trimming keeps confirmed recipes and removes weaker candidates first.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function intuitionRankProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.intuition_rank', '1.0.0', [
            'title' => 'Rank candidate question kinds into a hypothesis hint',
            'domain' => 'reasoning',
            'input_contract' => [
                'branch' => '{kind,value} explicit branch decision',
                'text' => 'string?', 'subject' => 'string|null?',
                'topics' => 'list<{id,name?}> max 3',
                'asked' => '{kind,address?}?',
                'evidence' => 'map<topic_id,map<basis,map<kind,{score,evidence}>>>',
                'labels' => 'map<kind,string>', 'kind_order' => 'map<kind,int>?',
                'hints' => '{guess?,none?}?', 'prepared' => 'map<topic|kind,array>?',
            ],
            'output_contract' => ['intuition' => 'status, likely top five candidates, rendered hint and branch'],
            'preconditions' => ['explicit_branch_decision', 'explicit_evidence_sets'],
            'failure_modes' => ['INVALID_TOPICS', 'INVALID_EVIDENCE', 'INVALID_LABELS', 'INVALID_BRANCH'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $intuition = (new QuestionHintRanker())->rank($invocation->input);
            $summary = 'Intuition ranking: ' . $intuition['status'];
            if ($intuition['likely'] !== []) {
                $summary .= ', top=' . $intuition['likely'][0]['kind'] . ' (basis=' . $intuition['likely'][0]['basis'] . ')';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary . '.',
                output: ['intuition' => $intuition],
                limitations: [
                    'Candidates and hint are hypotheses only; prepared answers keep their supplied status and are not verified here.',
                    'Evidence sets, branch decision and labels are explicit inputs; no lexicon or world lookup is performed.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function contractValidateProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.contract_validate', '1.0.0', [
            'title' => 'Validate a value against an explicit tree-shaped data contract',
            'domain' => 'procedural',
            'input_contract' => [
                'shape' => 'object|list|string|int|number|bool|any|yesno|fraction|enum shape tree',
                'value' => 'any value',
                'name' => 'string root path? default value',
            ],
            'output_contract' => ['validation' => 'valid flag, violation paths and count'],
            'preconditions' => ['explicit_shape_tree'],
            'failure_modes' => ['INVALID_SHAPE', 'MISSING_VALUE', 'INVALID_PATH'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $validation = (new ContractShapeValidator())->validate($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Contract validation: ' . ($validation['valid'] ? 'VALID' : 'INVALID (' . $validation['violation_count'] . ' violation(s))') . '.',
                output: ['validation' => $validation],
                limitations: [
                    'Validation checks only the explicit shape tree; it does not prove domain truth or coerce values.',
                    'Violation paths are reported directly; strict mode and environment guards are outside this procedure.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function consentPolicyProcedure(): InternalProcedure
    {
        return new CallbackProcedure('memory.consent_policy', '1.0.0', [
            'title' => 'Memory consent policy: allowed record kinds, body minimization and phrase parsing',
            'domain' => 'memory',
            'input_contract' => [
                'operation' => 'allows|reduce|parse',
                'level' => 'full|medium|minimal|none',
                'kind' => 'memory record kind',
                'body' => 'record body for reduce',
                'text' => 'string for parse',
                'pending' => 'bool? for parse',
                'lexicon' => 'list<{phrase,action}> for parse',
                'answers' => 'list<{phrase,action}>? appended when pending',
            ],
            'output_contract' => ['result' => 'allowance flags, reduced body or parsed consent action'],
            'preconditions' => ['explicit_consent_level_or_lexicon'],
            'failure_modes' => ['INVALID_LEVEL', 'INVALID_KIND', 'INVALID_LEXICON'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new MemoryConsentPolicy())->evaluate($invocation->input);
            $result = $report['result'];
            if (is_array($result) && isset($result['allowed'])) {
                $summary = 'Consent policy allows=' . ($result['allowed'] ? 'true' : 'false') . ', text_allowed=' . ($result['text_allowed'] ? 'true' : 'false') . '.';
            } elseif (is_array($result) && isset($result['do'])) {
                $summary = 'Consent phrase parsed to action ' . $result['do'] . (isset($result['level']) ? ':' . $result['level'] : '') . '.';
            } else {
                $summary = 'Consent policy operation ' . $report['operation'] . ' completed.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['consent' => $report],
                limitations: [
                    'Policy is pure: deletion, stripping stored texts and consent persistence remain explicit external operations.',
                    'Phrase lexicon is supplied by the caller and is expected to be normalized (lower case, no ё).',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function shapeCoreProcedure(): InternalProcedure
    {
        return new CallbackProcedure('occipital.shape_core', '1.0.0', [
            'title' => 'Shape-core pose clustering, sliding average and shape distance',
            'domain' => 'perception',
            'input_contract' => [
                'operation' => 'learn|cores|distance',
                'state' => '{cores:list<core>}?',
                'concept' => 'string', 'view' => 'string?',
                'object' => '{shape,features?,aspect?,palette?,texture?} for learn',
                'source' => 'string', 'config' => '{split?,max?,aspect?}?',
                'poses' => 'int? for cores',
                'shape_a' => 'shape for distance', 'shape_b' => 'shape for distance',
            ],
            'output_contract' => ['result' => 'updated state with learn result, selected cores or distance pair'],
            'preconditions' => ['explicit_shape_state_and_observations'],
            'failure_modes' => ['INVALID_SHAPE', 'INVALID_STATE', 'INVALID_CONFIG', 'INVALID_OPERATION'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new ShapeCoreAverager())->analyze($invocation->input);
            $result = $report['result'];
            if ($report['operation'] === 'learn') {
                $summary = 'Shape core learn: ' . ($result['result'] === null ? 'no shape' : ('view=' . $result['result']['view'] . ', pose=' . $result['result']['pose'] . ', n=' . $result['result']['n'] . ', new=' . ($result['result']['new'] ? 'true' : 'false')));
            } elseif ($report['operation'] === 'cores') {
                $summary = 'Shape cores selected: ' . count($result['cores']) . '.';
            } else {
                $summary = 'Shape distance=' . round($result[0], 6) . ', shift=' . $result[1] . '.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary . '.',
                output: ['shape_core' => $report],
                limitations: [
                    'State is explicit and pure; view selection is supplied by the caller (for example from silhouette recognition).',
                    'Cluster averages are candidate representations, not identity proof or a reconstructed 3D model.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function algorithmChainProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.algorithm_chain', '1.0.0', [
            'title' => 'Validate trusted algorithm chain DAG/budgets or build its dependency registry',
            'domain' => 'planning',
            'input_contract' => [
                'operation' => 'validate|registry',
                'algorithms' => 'list<{id,version,environment?,dependencies?,...}>',
                'spec' => '{steps,limits?} for validate',
                'resume' => 'resume snapshot? for validate',
            ],
            'output_contract' => ['validation or registry' => 'normalized plan with fingerprint or graph nodes/edges/cycles'],
            'preconditions' => ['explicit_algorithm_catalog'],
            'failure_modes' => ['INVALID_STEP', 'UNKNOWN_ALGORITHM', 'CYCLE', 'LIMIT_EXCEEDED', 'INVALID_RESUME'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $operation = $invocation->input['operation'] ?? 'validate';
            if (!is_string($operation)) {
                throw new InvalidArgumentException('operation must be a string.');
            }
            $algorithms = $invocation->input['algorithms'] ?? [];
            if (!is_array($algorithms) || !array_is_list($algorithms)) {
                throw new InvalidArgumentException('algorithms must be a list.');
            }
            if ($operation === 'registry') {
                $registry = AlgorithmChainEngine::registry($algorithms);
                return new InternalResult(
                    status: InternalResult::STATUS_COMPLETED,
                    summary: 'Algorithm chain registry: nodes=' . count($registry['nodes']) . ', edges=' . count($registry['edges']) . ', cycles=' . count($registry['cycles']) . ', missing=' . count($registry['missingDependencies']) . '.',
                    output: ['operation' => 'registry', 'registry' => $registry],
                    limitations: ['Registry reports explicit catalog nodes/edges and missing dependencies only; it does not verify source hashes or execute algorithms.'],
                    verificationStatus: 'SELF_CHECKED_ONLY'
                );
            }
            if ($operation === 'validate') {
                $spec = $invocation->input['spec'] ?? null;
                if (!is_array($spec)) {
                    throw new InvalidArgumentException('validate requires spec array.');
                }
                $resume = $invocation->input['resume'] ?? null;
                if ($resume !== null && !is_array($resume)) {
                    throw new InvalidArgumentException('resume must be an array or null.');
                }
                $engine = new AlgorithmChainEngine($algorithms);
                $validation = $engine->validate($spec, $resume);
                return new InternalResult(
                    status: InternalResult::STATUS_COMPLETED,
                    summary: 'Algorithm chain valid: steps=' . $validation['step_count'] . ', max_depth=' . $validation['max_depth'] . '.',
                    output: ['operation' => 'validate', 'validation' => $validation],
                    limitations: [
                        'Validation performs DAG, reference, limit and resume-prefix checks only; it never executes algorithms.',
                        'Actual execution requires PHP callables supplied directly to the engine class, not JSON procedure input.',
                    ],
                    verificationStatus: 'SELF_CHECKED_ONLY'
                );
            }
            throw new InvalidArgumentException('Unsupported algorithm chain operation: ' . $operation);
        });
    }

    private static function expressionEvalProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.expression_eval', '1.0.0', [
            'title' => 'Safe arithmetic formula evaluation, name extraction and validation',
            'domain' => 'procedural',
            'input_contract' => [
                'operation' => 'evaluate|names|validate',
                'expr' => 'formula string',
                'vars' => 'map<string,number>? for evaluate',
                'names' => 'list<string> for validate',
            ],
            'output_contract' => ['result' => 'number, name list or valid flag'],
            'preconditions' => ['explicit_formula_and_variables'],
            'failure_modes' => ['INVALID_FORMULA', 'DIVISION_BY_ZERO', 'NON_FINITE', 'MISSING_PARAMETER', 'UNKNOWN_FUNCTION'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new ExpressionEvaluator())->analyze($invocation->input);
            $result = $report['result'];
            if (is_float($result) || is_int($result)) {
                $summary = 'Expression evaluated to ' . $result . '.';
            } elseif (is_array($result) && isset($result['valid'])) {
                $summary = 'Expression validated successfully.';
            } else {
                $summary = 'Expression names extracted: ' . count((array) $result) . '.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['expression' => $report],
                limitations: [
                    'No eval and no PHP calls are used; formulas are bounded to 4096 bytes, depth 64 and explicit functions.',
                    'Validation checks syntax and arity/names only; it does not verify dimensional consistency or physical meaning.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function purposeRolesProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.purpose_roles', '1.0.0', [
            'title' => 'Role-based purpose requirements, fit, ranking, comparison and synthesis',
            'domain' => 'reasoning',
            'input_contract' => [
                'operation' => 'requirements|plan|fit|choose|compare|synthesize',
                'lemmas' => 'list<string>?', 'concepts' => 'list<string>?', 'numbers' => 'list<number|[num,den]>?',
                'quantity_lexicon' => 'map<word,[min,max]>?', 'stop_words' => 'list<string>?',
                'quantity_condition_lemmas' => 'list<string>?', 'heads' => 'map<concept,string>?',
                'need' => 'int?', 'capacity' => 'int?', 'id' => 'string?', 'genus' => 'string?',
                'a' => 'string?', 'b' => 'string?',
                'requirements' => '{concepts,range,words}?',
                'purpose_of' => 'map<concept,map<act,map<role,[value|null,capacity|null]>>>?',
                'isa' => 'map<concept,list<parent>>?', 'role_titles' => 'map<role,title>?',
            ],
            'output_contract' => ['result' => 'requirements, capacity plan, fit, ranking, comparison or synthesis candidate'],
            'preconditions' => ['explicit_purpose_roles_and_requirements'],
            'failure_modes' => ['INVALID_REQUIREMENTS', 'INVALID_PURPOSE', 'INVALID_OPERATION', 'INVALID_LEXICON'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new PurposeRoleMatcher())->evaluate($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Purpose roles operation ' . $report['operation'] . ' completed.',
                output: ['purpose_roles' => $report],
                limitations: [
                    'Purpose roles, quantities and concept heads are explicit data; no world lookup or natural-language speech is performed.',
                    'Ranking and synthesis produce candidates only; synthesis does not create or store a new concept.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function knowledgeInferProcedure(): InternalProcedure
    {
        return new CallbackProcedure('temporal.knowledge_infer', '1.0.0', [
            'title' => 'Rule-based temporal/domain inference and law matching over explicit knowledge',
            'domain' => 'temporal',
            'input_contract' => [
                'operation' => 'infer|match_laws',
                'derived_source' => 'string? default infer',
                'rules' => 'infer:list<{id,cond,make}> | match_laws:map<make,rule_id>',
                'props' => 'list<{entity,attr,source?,y_from?}>?',
                'links' => 'list<{a,rel,b}>?', 'sorts' => 'list<{item,axis,value}>?',
                'conflicts' => 'list<{kind,subject,attr}>?',
                'laws' => 'list<{id,name,note?}>?',
                'ideas' => 'list<{id,label,scope?,genus_labels?,authors?}>?',
            ],
            'output_contract' => ['result' => 'derived properties with provenance or law links/sorts'],
            'preconditions' => ['explicit_props_links_and_rules'],
            'failure_modes' => ['INVALID_RULE', 'INVALID_PROPERTY', 'INVALID_LINK', 'INVALID_LAW', 'INVALID_IDEA'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new KnowledgeInferenceEngine())->analyze($invocation->input);
            $result = $report['result'];
            if ($report['operation'] === 'infer') {
                $summary = 'Knowledge inference derived ' . $result['derived_count'] . ' property(ies) across ' . $result['rules_applied'] . ' rule(s).';
            } else {
                $summary = 'Law matching recognized ' . $result['known_count'] . ' idea(s); links=' . count($result['links']) . '.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['knowledge_inference' => $report],
                limitations: [
                    'Inference operates only over explicit properties/links/sorts; disputed attributes never derive values.',
                    'Derived records preserve rule and source provenance and are not persisted or promoted to verified facts.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function dynamicsSceneProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.dynamics_scene', '1.0.0', [
            'title' => 'Deterministic dynamic scene simulation over explicit rules and triggers',
            'domain' => 'reasoning',
            'input_contract' => [
                'operation' => 'simulate|narrate',
                'scene' => '{id?,env,process,roles,set?,t_end?,dt?}',
                'environments' => 'map<env,{parent?,params:list<{sym,num,den}>}>?',
                'env_names' => 'map<env,string>?', 'process_names' => 'map<process,string>?',
                'process_rules' => 'map<process,list<{sym,expr}>>?',
                'process_triggers' => 'map<process,list<{role,state,cond,say,next?,stop?}>>?',
                'isa' => 'map<concept,list<parent>>?', 'made_of' => 'map<concept,list<material>>?',
                'parameter_symbols' => 'map<sym,list<{param,mult}>>?',
                'measures' => 'list<{concept,param,num,den}>?',
                'param_rules' => 'map<sym,list<{class,expr,note?}>>?',
                'result' => 'simulation result for narrate',
            ],
            'output_contract' => ['result' => 'events, track, state, values, missing and derived data or narration text'],
            'preconditions' => ['explicit_scene_rules_and_measures'],
            'failure_modes' => ['INVALID_SCENE', 'INVALID_ENVIRONMENT', 'INVALID_RULE', 'INVALID_TRIGGER', 'INVALID_MEASURE'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new DynamicsSceneSimulator())->analyze($invocation->input);
            $result = $report['result'];
            if ($report['operation'] === 'narrate') {
                $summary = 'Dynamics narration rendered.';
            } else {
                $summary = 'Dynamics scene simulated: events=' . count($result['events']) . ', state_roles=' . count($result['state']) . ', missing=' . count($result['missing']) . '.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary . '.',
                output: ['dynamics' => $report],
                limitations: [
                    'Simulation uses only explicit environments, measures, rules and triggers; missing values are reported, never invented.',
                    'No database persistence and no physical validation are performed; results remain candidate dynamics.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function abductionProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.abduction', '1.0.0', [
            'title' => 'Abductive cause hypotheses, consequences and discriminating observation',
            'domain' => 'reasoning',
            'input_contract' => [
                'operation' => 'causes|consequences|discriminating_test|explain|param',
                'graph' => '{causal,process_triggers,process_links,events?,process_names?,isa?}',
                'effect' => 'string?', 'cause' => 'string?', 'depth' => 'int?',
                'hypotheses' => 'list<{cause?|causes?,p?}>?', 'skip' => 'list<string>?', 'about' => 'list<string>?|null',
                'observations' => 'list<string>?', 'key' => 'string?', 'params' => 'map<string,number>?',
            ],
            'output_contract' => ['result' => 'causes, consequence depths, hypotheses with p and discriminating test or parameter value'],
            'preconditions' => ['explicit_causal_process_graph'],
            'failure_modes' => ['INVALID_OPERATION', 'INVALID_GRAPH', 'INVALID_HYPOTHESES', 'INVALID_GRAPH_EDGE'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new AbductiveExplanationEngine())->analyze($invocation->input);
            $result = $report['result'];
            $operation = $report['operation'];
            if ($operation === 'explain' && is_array($result)) {
                $summary = 'Abduction explained ' . count($result['observations'] ?? []) . ' observation(s); hypotheses=' . count($result['hypotheses'] ?? []) . ', sure=' . (($result['sure'] ?? false) ? 'true' : 'false') . '.';
            } elseif ($operation === 'causes' && is_array($result)) {
                $summary = 'Abduction found ' . count($result) . ' cause hypothesis(es).';
            } elseif ($operation === 'discriminating_test') {
                $summary = $result === null ? 'No discriminating observation found.' : 'Discriminating observation proposed: ' . $result['observe'] . '.';
            } else {
                $summary = 'Abduction operation ' . $operation . ' completed.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['abduction' => $report],
                limitations: [
                    'Causal network edges are explicit input; no world lookup, confirmation or persistence is performed.',
                    'Hypotheses and information gain are candidates only and never establish a cause as true.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function reflectionLinesProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.reflect_lines', '1.0.0', [
            'title' => 'Reflection claims over explicit essence, relations, events, laws and examples',
            'domain' => 'reasoning',
            'input_contract' => [
                'operation' => 'reflect|line',
                'topic' => 'string', 'order' => 'list<string>? for reflect', 'line' => 'string?',
                'told' => 'list<string>?', 'lines' => 'int?', 'ring' => 'int?', 'times' => 'int?',
                'concepts' => 'map<id,{head?,mods?}>', 'relations' => 'list<{subj,rel,obj,qty?,n?}>?',
                'essence' => 'list<{concept,kind,note,n}>?', 'genera' => 'map<concept,list<parent>>?',
                'events' => 'list<{id,subj}>?', 'causal' => 'list<{cause,effect}>?',
                'decomposition_steps' => 'list<{rel,items,qty}>?', 'weaknesses' => 'list<{where,owner,genus,part,failure,note,addr}>?',
                'laws' => 'list<{id,name,note,terms}>?', 'constants' => 'list<string>?',
                'measures' => 'list<{concept,param,title,num,den,unit}>?', 'place' => 'map<concept,array>?',
                'self_concept' => 'string?', 'relation_order' => 'map<rel,int>?',
            ],
            'output_contract' => ['result' => 'ordered claims with line kinds, roles, values, status and provenance proof'],
            'preconditions' => ['explicit_knowledge_snapshot'],
            'failure_modes' => ['INVALID_OPERATION', 'INVALID_SNAPSHOT', 'INVALID_TOPIC', 'INVALID_LINE'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new ReflectionLineEngine())->analyze($invocation->input);
            $result = $report['result'];
            if ($report['operation'] === 'line') {
                $summary = $result['claim'] === null ? 'Reflection line produced no claim.' : 'Reflection line produced ' . $result['claim']['kind'] . '.';
            } else {
                $summary = 'Reflection produced ' . count($result['claims']) . ' claim(s) using ' . count($result['used_lines']) . ' new line(s).';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['reflection' => $report],
                limitations: [
                    'Reflection uses only explicit snapshot data; no database lookup, speech rendering or persistence occurs.',
                    'Claims preserve source provenance and status but are not independently verified facts.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function teacherSelfCheckProcedure(): InternalProcedure
    {
        return new CallbackProcedure('memory.teacher_self_check', '1.0.0', [
            'title' => 'Teacher sandbox self-check rules T1..T10 over explicit world and morphology data',
            'domain' => 'memory',
            'input_contract' => [
                'operation' => 'concept|relation|rule', 'row' => 'array',
                'genus_id' => 'string|null?', 'existing' => 'string|null?',
                'subj' => 'string|null?', 'rel' => 'string?', 'obj' => 'string|null?',
                'world' => '{concepts,relations,isa?,domains?,domain_parent?,morphology?,known_heads?,stage_decisions?,empty_genera?,holders?,long_term_statuses?}',
            ],
            'output_contract' => ['result' => 'notes list for concept/rule or single note/null for relation'],
            'preconditions' => ['explicit_world_morphology_and_stage_decisions'],
            'failure_modes' => ['INVALID_OPERATION', 'INVALID_ROW', 'INVALID_WORLD', 'INVALID_MORPHOLOGY', 'INVALID_STAGE_DECISIONS'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new TeacherSelfCheckEngine())->analyze($invocation->input);
            $result = $report['result'];
            if ($report['operation'] === 'relation') {
                $summary = $result['note'] === null ? 'Teacher relation self-check produced no notes.' : 'Teacher relation self-check produced a T6/T7 note.';
            } else {
                $summary = 'Teacher self-check produced ' . count($result['notes']) . ' note(s).';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['teacher_self_check' => $report],
                limitations: [
                    'Self-check depends on explicit concepts, relations, morphology and stage decisions; no admission or status change is made.',
                    'All notes remain advisory check findings, not final truth or identity decisions.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function hypothesisLoopProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.hypothesis_loop', '1.0.0', [
            'title' => 'Free hypothesis loop over read-only graph with explicit session state and checks',
            'domain' => 'reasoning',
            'input_contract' => [
                'operation' => 'layer|open|close|slice|activate|mine_rules|check|part_rank|propose|configurations|chains|slice_fan|session_rules|kinds|global_fan|quantity_graph|quantity_chain|remember|journal|journal_summary|cfg',
                'graph' => '{out:map<subj,map<rel,list<obj>>>,doubted_edges?:list<[subj,rel,obj]>}?',
                'state' => '{sessions?,journal?,own?,next_session?,next_journal?,config?}?',
                'config' => 'map<string,number>?', 'base_scores' => 'map<subj|rel,list<{value,score}>>?',
                'task' => 'string?', 'seeds' => 'list<string>?', 'hide' => 'list<[subj,rel]|[subj,rel,obj]>?', 'goal' => 'string?',
                'session_id' => 'int?', 'node' => 'string?', 'start' => 'string?', 'target' => 'string?',
                'subj' => 'string?', 'rel' => 'string?', 'obj' => 'string?', 'origin' => 'string?',
                'from' => 'string[]|string?', 'to' => 'string?', 'k' => 'int?', 'conf' => 'number?', 'support' => 'int?',
                'class' => 'string?', 'state_transitions' => 'list<{class,from_state,to_state,cond,process}>?',
                'design' => '{vars?,calcs?,children?}?', 'domain' => 'string?', 'pre' => 'string?', 'map' => 'string?',
                'quantity_graph' => '{edges:map<var,map<target,string>>}?', 'max' => 'int?',
                'confidence' => 'number?', 'hypothesis' => 'array?', 'note' => 'string?', 'at' => 'string?',
            ],
            'output_contract' => ['result' => 'operation result and updated explicit state'],
            'preconditions' => ['explicit_read_only_graph_and_state'],
            'failure_modes' => ['INVALID_OPERATION', 'UNKNOWN_SESSION', 'INVALID_GRAPH', 'INVALID_SESSION_STATE', 'INVALID_HYPOTHESIS'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new HypothesisLoopEngine())->analyze($invocation->input);
            $result = $report['result'];
            $summary = 'Hypothesis loop operation ' . $report['operation'] . ' completed';
            if ($report['operation'] === 'propose') {
                $summary .= '; candidates=' . count($result) . '.';
            } elseif ($report['operation'] === 'open') {
                $summary .= '; session=' . $result['session_id'] . ', nodes=' . $result['slice']['nodes'] . ', edges=' . $result['slice']['edges'] . '.';
            } else {
                $summary .= '.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['hypothesis_loop' => $report],
                limitations: [
                    'Sessions, journal and own-picture rows are transient explicit state; nothing is written to a database or general graph.',
                    'Proposals and rules are hypotheses only; hard checks do not prove truth and duplicate journal rows never raise confidence.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function counterfactualExperimentProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.counterfactual_experiment', '1.0.0', [
            'title' => 'Counterfactual multi-environment sweep, threshold scan, causal ripple and knockout',
            'domain' => 'reasoning',
            'input_contract' => [
                'operation' => 'sweep|compare|threshold_scan|ripple|knockout',
                'scene' => 'dynamics scene with process and env overrides',
                'envs' => 'list<string>?', 'environments' => 'map<env,array>?',
                'processes' => 'list<string>?', 'process_names' => 'map<process,string>?',
                'process_rules' => 'map<process,list<{sym,expr}>>?', 'process_triggers' => 'map<process,list<array>>?',
                'env_names' => 'map<env,string>?', 'isa' => 'map<concept,list<parent>>?',
                'made_of' => 'map<concept,list<material>>?', 'parameter_symbols' => 'map<sym,list<array>>?',
                'measures' => 'list<array>?', 'param_rules' => 'map<sym,list<array>>?',
                'set_key' => 'string?', 'lo' => 'number?', 'hi' => 'number?', 'steps' => 'int?',
                'default_environment' => 'string?', 'a' => 'run?', 'b' => 'run?',
                'causal' => 'list<{cause,effect,n?}>?', 'events' => 'list<string>?',
                'removed' => 'list<string>?', 'depth' => 'int?', 'width' => 'int?',
            ],
            'output_contract' => ['result' => 'runs, divergences, threshold points, ripple list or knockout report'],
            'preconditions' => ['explicit_dynamics_scene_and_causal_edges'],
            'failure_modes' => ['INVALID_OPERATION', 'UNKNOWN_ENVIRONMENT', 'UNKNOWN_PROCESS', 'INVALID_SCENE', 'INVALID_CAUSAL'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new CounterfactualExperimentEngine())->analyze($invocation->input);
            $result = $report['result'];
            $summary = match ($report['operation']) {
                'sweep' => 'Counterfactual sweep ran ' . count($result['runs'] ?? []) . ' environment(s); diverges=' . (($result['diverges'] ?? null) === null ? 'null' : (($result['diverges'] ?? false) ? 'true' : 'false')) . '.',
                'threshold_scan' => 'Threshold scan produced ' . count($result['points'] ?? []) . ' point(s).',
                'ripple' => 'Causal ripple found ' . count($result) . ' consequence(s).',
                'knockout' => 'Knockout lost ' . count($result['lost'] ?? []) . ' and weakened ' . count($result['weak'] ?? []) . ' consequence(s).',
                default => 'Counterfactual operation ' . $report['operation'] . ' completed.',
            };
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['counterfactual_experiment' => $report],
                limitations: [
                    'Experiments run over explicit dynamics data only; no database journal, world mutation or physical proof occurs.',
                    'Divergence and ripple results are candidate comparisons, not scientific conclusions.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function selfModelProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.self_model', '1.0.0', [
            'title' => 'Experience-based self-model summary, speech variables and skill lookup',
            'domain' => 'reasoning',
            'input_contract' => [
                'operation' => 'summary|say_code|vars|skills|skill',
                'calibration_state' => 'map<key_name,counters>?', 'weights' => 'map<string,number>?',
                'min_cases' => 'int?', 'task_labels' => 'map<string,string>?',
                'skills' => 'list<{id,port,task,note,cue,n?}>?', 'ports' => 'map<port,true>?',
                'lemmas' => 'list<string>?',
            ],
            'output_contract' => ['result' => 'summary, speech code, substitutions, skills or matched skill with experience'],
            'preconditions' => ['explicit_calibration_state_labels_skills_and_ports'],
            'failure_modes' => ['INVALID_OPERATION', 'INVALID_CALIBRATION', 'INVALID_SKILLS', 'INVALID_PORTS'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new SelfModelEngine())->analyze($invocation->input);
            $result = $report['result'];
            if ($report['operation'] === 'summary') {
                $summary = 'Self-model summarized ' . $result['keys'] . ' task key(s).';
            } elseif ($report['operation'] === 'say_code') {
                $summary = 'Self-model speech code: ' . $result['code'] . '.';
            } elseif ($report['operation'] === 'skill') {
                $summary = $result === null ? 'No available skill matched lemmas.' : 'Skill matched: ' . $result['id'] . '.';
            } else {
                $summary = 'Self-model operation ' . $report['operation'] . ' completed.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['self_model' => $report],
                limitations: [
                    'Calibration counters, task labels, skill descriptors and available ports are explicit input; no database or code introspection is used.',
                    'Reliability and availability are descriptive statistics, not a guarantee of future correctness.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function globalWorkspaceProcedure(): InternalProcedure
    {
        return new CallbackProcedure('frontal.global_workspace', '1.0.0', [
            'title' => 'Coalition attention scoring, focus selection, auction and broadcast history',
            'domain' => 'reasoning',
            'input_contract' => [
                'operation' => 'score|submit|refresh|focus|items|salience|best_of|main|resolve|defer|snapshot|subscribers|auction|broadcast|last_broadcast',
                'session' => 'string', 'state' => '{session?,items?,broadcasts?,config?}?', 'config' => 'map<string,number|string>?',
                'kind' => 'coalition kind?', 'item_id' => 'string?', 'item_ids' => 'list<string>?',
                'payload' => 'map?', 'proof' => 'list<scalar>?', 'human_prio' => 'number?',
                'stale_cycles' => 'int?', 'cycle' => 'int?', 'limit' => 'int?',
                'bids' => 'list<{item_id,module?,operator,cost?,ready?}>?', 'at' => 'int?',
            ],
            'output_contract' => ['result' => 'operation result and updated explicit workspace state'],
            'preconditions' => ['explicit_session_coalitions_and_bids'],
            'failure_modes' => ['INVALID_OPERATION', 'INVALID_KIND', 'INVALID_STATE', 'INVALID_CONFIG', 'INVALID_BIDS'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new GlobalWorkspaceAttention())->analyze($invocation->input);
            $result = $report['result'];
            if ($report['operation'] === 'snapshot') {
                $summary = 'Workspace snapshot: open=' . $result['open'] . ', resolved=' . $result['resolved'] . ', focus=' . count($result['focus']) . '.';
            } elseif ($report['operation'] === 'auction' || $report['operation'] === 'broadcast') {
                $broadcast = $report['operation'] === 'broadcast' ? $result['broadcast'] : $result;
                $summary = $broadcast === null ? 'Workspace has no focused coalition to broadcast.' : 'Workspace auction selected operator ' . $broadcast['operator'] . '.';
            } else {
                $summary = 'Global workspace operation ' . $report['operation'] . ' completed.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['global_workspace' => $report],
                limitations: [
                    'Coalitions, bids and broadcast history are transient explicit state; no database, port object or external dispatch is performed.',
                    'Attention weights and auction selection are deterministic policy outputs, not evidence or external action.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function experimentDesignProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.experiment_design', '1.0.0', [
            'title' => 'Factorial plans, Pareto evaluation, quadratic response surface, mesh and kinematics checks',
            'domain' => 'procedural',
            'input_contract' => [
                'operation' => 'corners|lhs|evaluate|dichotomy|box_behnken|fit_quadratic|predict_quadratic|mesh_convergence|refine_mesh|kinematics_angles|kinematics_verdict|record|record_kinematics|finish|plan|recent',
                'factors' => 'map<name,[lo,hi]>?', 'runs' => 'list<{values?,metrics?}>?', 'runs_count' => 'int?',
                'maximize' => 'map<metric,int>?', 'factor' => 'map<name,[lo,hi]>?', 'feasible' => 'list<[lo,hi]|{lo,hi}>?',
                'probes' => 'int?', 'centers' => 'int?', 'metric' => 'string?', 'model' => 'quadratic model?',
                'values' => 'map<string,number>?', 'coarse' => 'static/metrics run?', 'fine' => 'static/metrics run?',
                'tol' => 'number?', 'spec' => 'mesh spec?', 'from_deg' => 'number?', 'to_deg' => 'number?',
                'step_deg' => 'number?', 'inclusive' => 'bool?', 'rows' => 'list<{deg,ok?,locked?,muDeg?,gapMm?}>?',
                'min_transmission_deg' => 'number?', 'min_gap' => 'number?',
                'state' => '{plans?:map<plan_id,plan>}?', 'session' => 'string?', 'bench' => 'string?',
                'hypothesis' => 'string?', 'plan' => '{angles:list<number>}?', 'verdict' => 'string?',
                'surrogate' => 'string?', 'now' => 'int?', 'plan_id' => 'string?', 'limit' => 'int?',
            ],
            'output_contract' => ['result' => 'plan, evaluation, dichotomy, response model, checks or updated explicit plan state'],
            'preconditions' => ['explicit_factors_or_measurement_data'],
            'failure_modes' => ['INVALID_OPERATION', 'INVALID_FACTORS', 'UNKNOWN_METRIC', 'SINGULAR_MODEL', 'INVALID_KINEMATICS'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new ExperimentDesignEngine())->analyze($invocation->input);
            $result = $report['result'];
            $summary = 'Experiment design operation ' . $report['operation'] . ' completed';
            if (in_array($report['operation'], ['corners', 'lhs', 'box_behnken'], true)) {
                $summary .= '; points=' . count($result['plan'] ?? []) . '.';
            } elseif ($report['operation'] === 'evaluate') {
                $summary .= '; pareto=' . count($result['pareto'] ?? []) . '.';
            } else {
                $summary .= '.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['experiment_design' => $report],
                limitations: [
                    'No experiment, mesh solver or mechanism simulator is executed; all data and plans are explicit input/state.',
                    'Plans, fits and verdicts are candidate calculations, not proof of physical validity or optimality.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function snapshotReasonProcedure(): InternalProcedure
    {
        return new CallbackProcedure('temporal.snapshot_reason', '1.0.0', [
            'title' => 'Snapshot question answering, explanation, comparison, analogy, reachability and transitive inference',
            'domain' => 'language',
            'input_contract' => [
                'operation' => 'qa|explain|compare|analogy|deduce|infer|dialogue',
                'snapshot' => 'explicit snapshot {tables:{entity?,link?,fact?,reason?,answer_tpl?,lemma?,ending?}}',
                'question' => 'string?', 'entity' => 'string?', 'a' => 'string?', 'b' => 'string?',
                'rel' => 'string?', 'limit' => 'int?', 'state' => 'map?',
            ],
            'output_contract' => ['result' => 'answer, explanation, comparison, analogy list, reachability or inferred fact candidates'],
            'preconditions' => ['explicit_snapshot_data'],
            'failure_modes' => ['INVALID_OPERATION', 'INVALID_SNAPSHOT', 'UNKNOWN_ENTITY', 'INVALID_INPUT'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new SnapshotKnowledgeReasoner())->analyze($invocation->input);
            $result = $report['result'];
            $summary = 'Snapshot reasoning operation ' . $report['operation'] . ' completed.';
            if ($report['operation'] === 'qa' && is_array($result)) {
                $summary = 'Snapshot QA answer: ' . (string) ($result['answer'] ?? '');
            } elseif ($report['operation'] === 'analogy' && is_array($result)) {
                $summary = 'Snapshot analogy candidates: ' . count($result) . '.';
            } elseif ($report['operation'] === 'compare' && is_array($result)) {
                $summary = 'Snapshot comparison common=' . count($result['common'] ?? []) . ', different=' . count($result['different'] ?? []) . '.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['snapshot_reasoning' => $report],
                limitations: [
                    'Answers are computed only from the explicit snapshot; no database is opened and no fact is promoted.',
                    'The default unknown answer is explicit; the engine never invents an entity or a missing attribute.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function entityAmbiguityProcedure(): InternalProcedure
    {
        return new CallbackProcedure('temporal.resolve_ambiguity', '1.0.0', [
            'title' => 'Snapshot entity mention resolution with explicit ambiguity questions',
            'domain' => 'language',
            'input_contract' => ['text' => 'string', 'snapshot' => 'explicit snapshot {tables:{entity?:list<array>}}'],
            'output_contract' => ['result' => 'status resolved|ambiguous|unknown, meanings and question'],
            'preconditions' => ['explicit_snapshot_entities'],
            'failure_modes' => ['INVALID_INPUT', 'INVALID_SNAPSHOT'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new EntityAmbiguityResolver())->analyze($invocation->input);
            $summary = 'Ambiguity resolution status: ' . $report['status'] . ', meanings=' . count($report['meanings']);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['ambiguity_resolution' => $report],
                limitations: [
                    'Meanings are found entities of the supplied snapshot, not chosen senses; ambiguous input returns a question.',
                    'No word sense is invented and no entity is picked arbitrarily.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function symbolicDialogueProcedure(): InternalProcedure
    {
        return new CallbackProcedure('temporal.symbolic_dialogue', '1.0.0', [
            'title' => 'Multi-turn symbolic dialogue over an explicit knowledge snapshot',
            'domain' => 'language',
            'input_contract' => [
                'snapshot' => 'explicit snapshot {tables?:map}',
                'state' => 'dialogue state {id?,topic?,focus?,context?,history?,pending?,questions?}?',
                'text' => 'string', 'use_model' => 'bool? (default true)',
            ],
            'output_contract' => ['result' => 'reply, updated dialogue state, questions, evidence, source'],
            'preconditions' => ['explicit_snapshot_and_state'],
            'failure_modes' => ['INVALID_STATE', 'INVALID_INPUT', 'INVALID_SNAPSHOT'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new SymbolicDialogueEngine())->analyze($invocation->input);
            $summary = 'Symbolic dialogue reply source=' . $report['source'] . '.';
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['symbolic_dialogue' => $report],
                limitations: [
                    'Dialogue state is explicit input/returned state; no session store is opened.',
                    'No free-fluency model provider is connected; model turns are reported as unknown and never become facts.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function quantityExtractProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.quantity_extract', '1.0.0', [
            'title' => 'Quantity extraction and unit dimension checks over explicit unit data',
            'domain' => 'measurement',
            'input_contract' => [
                'operation' => 'extract|unit_of|same_dim (default extract)',
                'units' => 'list<{form,base,num,den}>?',
                'aliases' => 'list<{form,same}>?',
                'text' => 'string for extract',
                'unit' => 'string for unit_of',
                'a' => 'dimension map for same_dim',
                'b' => 'dimension map for same_dim',
            ],
            'output_contract' => ['result' => 'list<{value,unit,si,dim,at,before}> or unit analysis or equality'],
            'preconditions' => ['explicit_units_and_aliases_or_named_unit_only'],
            'failure_modes' => ['INVALID_UNIT_ROW', 'INVALID_OPERATION', 'UNKNOWN_FIELD', 'INVALID_DIMENSIONS'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new QuantityExtractor())->analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Quantity extractor operation ' . $report['operation'] . ' completed.',
                output: ['quantity_extractor' => $report],
                limitations: [
                    'Unit forms, aliases, factors and base relations come only from explicitly supplied data.',
                    'Case-insensitive unit lookup is used only when the lowercase form is unambiguous.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function methodLibraryProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.method_library', '1.0.0', [
            'title' => 'Engineering method selection and safe calculation over explicit method data',
            'domain' => 'measurement',
            'input_contract' => [
                'operation' => 'methods|quantities|select|run|round',
                'methods' => 'list<array> of method rows?',
                'config' => 'map assume_cost,near,digits?',
                'units' => 'list<array>?', 'aliases' => 'list<array>?',
                'kind' => 'string for select', 'path' => 'string for select', 'text' => 'string for select/quantities',
                'choice' => 'selected method choice map for run',
                'value' => 'number for round', 'digits' => 'int?',
            ],
            'output_contract' => ['result' => 'method list, quantities, selection or calculation candidate'],
            'preconditions' => ['explicit_method_and_unit_data'],
            'failure_modes' => ['INVALID_METHOD_DATA', 'INVALID_OPERATION', 'INVALID_CHOICE', 'CALCULATION_FAILED'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new EngineeringMethodLibrary())->analyze($invocation->input);
            $result = $report['result'];
            $summary = 'Method library operation ' . $report['operation'] . ' completed.';
            if ($report['operation'] === 'select' && is_array($result)) {
                $summary .= ' considered=' . (int) ($result['considered'] ?? 0)
                    . ', full=' . (($result['full'] ?? null) !== null ? 'yes' : 'no')
                    . ', partial=' . (($result['partial'] ?? null) !== null ? 'yes' : 'no') . '.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['method_library' => $report],
                limitations: [
                    'Selection matches explicit method rows; assumptions are reported as params and never hidden.',
                    'A selected calculation is a candidate numeric result; physical correctness is not verified.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function methodDeterminizeProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.method_determinize', '1.0.0', [
            'title' => 'Formula determinization with dimensional check and binding to explicit task quantities',
            'domain' => 'measurement',
            'input_contract' => [
                'operation' => 'run|equations|normalize|meanings|pretty|round',
                'model_text' => 'string for run', 'task_text' => 'string for run',
                'text' => 'string for equations/normalize/meanings',
                'lhs' => 'string for pretty', 'expr' => 'string for pretty',
                'quantity_words' => 'list<{stem,unit,shown,factor}>?',
                'symbol_hints' => 'map|rows?', 'constants' => 'list<array>?',
                'unit_dims' => 'map|rows?', 'config' => 'map?',
                'units' => 'list<array>?', 'aliases' => 'list<array>?',
            ],
            'output_contract' => ['result' => 'candidate formula calculation, equations, meanings or normalized expression'],
            'preconditions' => ['explicit_dictionary_data_for_determinization'],
            'failure_modes' => ['NO_FORMULA', 'NO_BINDING', 'EVAL_FAILED', 'DIMENSION_MISMATCH', 'INVALID_INPUT'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new EngineeringMethodDeterminizer())->analyze($invocation->input);
            $result = $report['result'];
            $summary = 'Method determinization operation ' . $report['operation'] . ' completed.';
            if ($report['operation'] === 'run' && is_array($result)) {
                $summary .= ' ok=' . (!empty($result['ok']) ? 'yes' : 'no');
                if (!empty($result['reason'])) {
                    $summary .= ', reason=' . (string) $result['reason'];
                }
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: $summary,
                output: ['method_determinizer' => $report],
                limitations: [
                    'Dimensional check is numeric over explicit base-dimension data; it does not prove physical validity.',
                    'Unbound symbols return an explicit need list or failure reason; no missing value is guessed.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function sectionPropertiesProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.section_properties', '1.0.0', [
            'title' => 'Geometric properties of rectangle, circle, ring and I-beam sections',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['shape' => 'rect|circle|ring|ibeam', 'b,h,d,di,tw,tf' => 'dimensions in mm'],
            'output_contract' => ['ok', 'area', 'iy', 'iz', 'wy', 'wz', 'iy_torsion', 'error'],
            'preconditions' => ['explicit_section_dimensions'],
            'failure_modes' => ['shape', 'b', 'h', 'd', 'di', 'ring', 'tw', 'tf', 'flange', 'web', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new SectionPropertiesSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Section properties solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['section_properties' => $result],
                limitations: [
                    'Only geometric characteristics of the listed simple sections are computed.',
                    'Section shape and dimensions must be supplied explicitly; results are candidates, not verified design approvals.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function springSolverProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.spring_solver', '1.0.0', [
            'title' => 'Helical spring stiffness, deflection, Wahl stress and safety',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['d,D,n,G,F' => 'spring dimensions and load', 'limits.shear' => 'explicit shear limit'],
            'output_contract' => ['ok', 'rate', 'deflection', 'index', 'stress', 'safety', 'error'],
            'preconditions' => ['index_ge_4', 'positive_shear_limit'],
            'failure_modes' => ['d', 'D', 'n', 'G', 'F', 'index', 'limit', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new SpringSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Spring solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['spring_solver' => $result],
                limitations: [
                    'Wahl stress formula applies only when index C >= 4.',
                    'The shear limit is not invented; an explicit positive limit is required.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function bearingLifeProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.bearing_life', '1.0.0', [
            'title' => 'Rolling bearing nominal and adjusted rating life',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['C,P,n' => 'load rating, equivalent load, speed', 'kind' => 'ball|roller', 'a1,a23' => 'optional life factors'],
            'output_contract' => ['ok', 'p', 'l10', 'l10h', 'adjusted', 'error'],
            'preconditions' => ['positive_C_P_n_a1_a23', 'known_bearing_kind'],
            'failure_modes' => ['C', 'P', 'n', 'kind', 'a1', 'a23', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new BearingLifeSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Bearing life solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['bearing_life' => $result],
                limitations: [
                    'Rating life is computed only from the explicit load rating, load, speed, kind and life factors.',
                    'Lubrication, contamination and application-specific reliability are outside this solver.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function thermalStressProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.thermal_stress', '1.0.0', [
            'title' => 'Thermal elongation and restrained-bar stress',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['L,A,E,alpha,dT' => 'bar properties and temperature change', 'fix' => 'free|both|one', 'limit' => 'optional allowable stress'],
            'output_contract' => ['ok', 'elongation', 'stress', 'force', 'safety', 'error'],
            'preconditions' => ['valid_fixation', 'positive_limit_for_both'],
            'failure_modes' => ['L', 'A', 'E', 'alpha', 'fix', 'limit', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new ThermalStressSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Thermal stress solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['thermal_stress' => $result],
                limitations: [
                    'Linear thermal expansion with uniform temperature change only.',
                    'Full restraint requires an explicit positive allowable stress for the safety factor.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function bucklingSolverProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.buckling_solver', '1.0.0', [
            'title' => 'Euler buckling of a single bar with optional yield limitation',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['L,E,I,A,N' => 'bar geometry and axial force', 'end' => 'pinned|fixed-free|fixed-fixed|fixed-pinned', 'yield' => 'optional MPa'],
            'output_contract' => ['ok', 'mu', 'pcr', 'slenderness', 'critical_stress', 'safety', 'yield_limited', 'error'],
            'preconditions' => ['known_end_condition', 'positive_geometry_and_force'],
            'failure_modes' => ['L', 'E', 'I', 'A', 'end', 'N', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new BucklingSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Buckling solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['buckling_solver' => $result],
                limitations: [
                    'Single bar Euler buckling only; no global structural eigenvalue analysis.',
                    'Yield limitation applies only when a positive yield value is supplied.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function fatigueSolverProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.fatigue_solver', '1.0.0', [
            'title' => 'Shaft fatigue cycle, effective amplitude, Goodman and Soderberg safety',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['smax,smin,s_1,s_b,yield' => 'stress parameters in MPa', 'ka,kd,ku,kv' => 'optional positive coefficients'],
            'output_contract' => ['ok', 'amplitude', 'mean', 'effective_amplitude', 'goodman', 'soderberg', 'error'],
            'preconditions' => ['smax_ge_smin', 'positive_strength_and_coefficients'],
            'failure_modes' => ['smax.smin', 's_1', 's_b', 'yield', 'ka', 'kd', 'ku', 'kv', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new FatigueSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Fatigue solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['fatigue_solver' => $result],
                limitations: [
                    'Only Goodman and Soderberg mean-stress criteria over explicit stress parameters are evaluated.',
                    'Fatigue curves, cycle counts and normative concentration factors are not inferred.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function beamModeProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.beam_mode', '1.0.0', [
            'title' => 'First bending natural frequency of a beam by Rayleigh estimate',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['L,E,I,A,rho' => 'beam properties in mm, MPa, kg/mm3', 'end' => 'pinned|fixed-free|fixed-fixed'],
            'output_contract' => ['ok', 'lambda', 'omega', 'frequency', 'error'],
            'preconditions' => ['positive_beam_properties', 'known_end_condition'],
            'failure_modes' => ['L', 'E', 'I', 'A', 'rho', 'end', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new BeamModeSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Beam mode solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['beam_mode' => $result],
                limitations: [
                    'Rayleigh estimate of the first bending frequency only.',
                    'Input units are fixed to mm, MPa and kg/mm3; no unit conversion is inferred.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function weldJointProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.weld_joint', '1.0.0', [
            'title' => 'Fillet weld shear and in-plane bending stress with explicit shear limit',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['leg,length,F,M' => 'weld geometry and loads', 'planes' => '1|2', 'count' => 'optional positive integer', 'limits.shear' => 'MPa'],
            'output_contract' => ['ok', 'throat', 'shear_stress', 'bending_stress', 'total_stress', 'safety', 'error'],
            'preconditions' => ['positive_geometry_count', 'valid_planes', 'nonzero_nonnegative_load', 'positive_shear_limit'],
            'failure_modes' => ['leg', 'length', 'count', 'planes', 'load', 'limit', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new WeldJointSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Weld joint solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['weld_joint' => $result],
                limitations: [
                    'Uses the fixed 0.7 throat ratio and explicit shear limit.',
                    'Only shear plus in-plane bending resultant stress is evaluated.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function keyJointProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.key_joint', '1.0.0', [
            'title' => 'Prismatic key bearing and shear stress with governing safety',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['d,b,h,l,T' => 'shaft, key and torque parameters', 'limits.bearing,limits.shear' => 'MPa'],
            'output_contract' => ['ok', 'force', 'bearing_stress', 'shear_stress', 'safety', 'governing', 'error'],
            'preconditions' => ['height_lt_shaft_diameter', 'positive_geometry_and_torque', 'explicit_both_limits'],
            'failure_modes' => ['d', 'b', 'h', 'l', 'T', 'height', 'limit', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new KeyJointSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Key joint solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['key_joint' => $result],
                limitations: [
                    'Prismatic key only with bearing and shear checks over explicit limits.',
                    'No fit selection, stress concentration or normative coefficient is inferred.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function isolationSolverProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.isolation_solver', '1.0.0', [
            'title' => 'Vibration isolation natural frequency and force transmissibility',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['m,k,c' => 'mass, stiffness and damping', 'f|rpm' => 'excitation frequency or speed', 'F' => 'force'],
            'output_contract' => ['ok', 'fn', 'zeta', 'ratio', 'transmissibility', 'force', 'error'],
            'preconditions' => ['positive_mass_stiffness', 'nonnegative_damping', 'positive_frequency_or_speed'],
            'failure_modes' => ['m', 'k', 'c', 'f', 'rpm', 'resonance', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new IsolationSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Isolation solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['isolation_solver' => $result],
                limitations: [
                    'Single-degree-of-freedom harmonic isolation model only.',
                    'Undamped resonance is rejected explicitly instead of returning an infinite value.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function boltJointProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.bolt_joint', '1.0.0', [
            'title' => 'Bolted joint shear, bearing and tension with explicit limits',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['d,area,planes,t,F,kind' => 'bolt geometry and load', 'count' => 'optional positive integer', 'limits' => 'shear,bearing,tension MPa'],
            'output_contract' => ['ok', 'shear_stress', 'bearing_stress', 'tension_stress', 'safety', 'governing', 'error'],
            'preconditions' => ['positive_dimensions_and_count', 'valid_planes_and_kind', 'required_limits_positive'],
            'failure_modes' => ['d', 'area', 't', 'count', 'planes', 'kind', 'F', 'limit', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new BoltJointSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Bolt joint solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['bolt_joint' => $result],
                limitations: [
                    'Applicable checks depend on kind: shear with bearing for shear, tension only for tension.',
                    'Preload, friction and bolt-group effects are outside this solver.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function gearSolverProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.gear_solver', '1.0.0', [
            'title' => 'Spur gear dimensions, tangential force, Hertz contact and bending stress',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['m,z1,z2,b,T1,E' => 'gear geometry and load', 'nu,Y' => 'optional Poisson ratio and shape factor', 'limits.contact,limits.bending' => 'MPa'],
            'output_contract' => ['ok', 'd1', 'd2', 'ratio', 'center', 'force', 'contact_stress', 'bending_stress', 'safety', 'governing', 'error'],
            'preconditions' => ['teeth_ge_8', 'positive_geometry_and_modulus', 'poisson_between_minus1_and_1', 'positive_form_factor_and_limits'],
            'failure_modes' => ['m', 'z', 'b', 'T', 'E', 'nu', 'Y', 'limit', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new GearSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Gear solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['gear_solver' => $result],
                limitations: [
                    'Spur cylindrical pair with equal Poisson ratios and explicit form factor.',
                    'Contact and bending formulas are candidate calculations, not verified gear design.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function contactStressProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.contact_stress', '1.0.0', [
            'title' => 'Hertz contact patch, pressure, approach and safety factor',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['kind' => 'sphere-sphere|sphere-plane|cylinder-cylinder', 'F,E1,E2,nu1,nu2,R1,R2,L,limit' => 'contact parameters'],
            'output_contract' => ['ok', 'a', 'b', 'p0', 'approach', 'safety', 'error'],
            'preconditions' => ['valid_contact_kind', 'positive_moduli_radii_force_limit', 'poisson_between_minus1_and_half'],
            'failure_modes' => ['kind', 'F', 'E1', 'E2', 'nu1', 'nu2', 'R1', 'R2', 'L', 'limit', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new ContactStressSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Contact stress solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['contact_stress' => $result],
                limitations: [
                    'Hertz elastic contact only for the three explicit geometry kinds.',
                    'Approach is undefined for cylinder-cylinder contact and returned as null.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function profilePickerProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.profile_picker', '1.0.0', [
            'title' => 'Rolled-section profile selection from explicit profile rows',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['operation' => 'pick|filter|series|normalize', 'profiles' => 'explicit profile rows', 'need' => 'kind,min_Wy,min_Iy,max_h,max_mass', 'kind' => 'optional section kind', 'row' => 'row for normalize'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['explicit_profile_rows', 'positive_area_and_height'],
            'failure_modes' => ['operation', 'profiles', 'need', 'kind', 'row'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new ProfilePickerSolver())->analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Profile picker operation ' . $report['operation'] . ' completed.',
                output: ['profile_picker' => $report],
                limitations: [
                    'Profiles are supplied explicitly; no database or catalogue file is opened.',
                    'Derived geometry is a fallback for placeholder catalogue values and is a candidate calculation only.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function stressConcentrationProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.stress_concentration', '1.0.0', [
            'title' => 'Stress concentration factors and GOST 25.504 fatigue safety from explicit tables',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['curves' => 'factor_kind,feature,x,value rows', 'materials' => 'endurance rows', 'asymmetry' => 'psi rows', 'allowable' => 'safety rows', 'operation' => 'interpolate|feature_of|argument_of|coefficients|safety|endurance|asymmetry|required_safety'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['explicit_curves_and_tables', 'no_extrapolation_outside_curve_nodes'],
            'failure_modes' => ['operation', 'arguments', 'fatigue.diameter', 'fatigue.kind', 'fatigue.notch', 'fatigue.k_sigma', 'fatigue.k_tau', 'fatigue.epsilon_sigma', 'fatigue.epsilon_tau', 'fatigue.beta'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new StressConcentrationSolver())->analyze($invocation->input);
            $result = $report['result'];
            $detail = is_array($result) && array_key_exists('ok', $result)
                ? ' ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) && is_string($result['error']) ? ', error=' . $result['error'] : '') . '.'
                : '.';
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Stress concentration operation ' . $report['operation'] . ' completed' . $detail,
                output: ['stress_concentration' => $report],
                limitations: [
                    'Curves, material endurance, asymmetry and allowable values are supplied explicitly as data.',
                    'Out-of-range curve arguments fail explicitly; no extrapolation is performed.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function elasticFoundationBeamProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.elastic_foundation_beam', '1.0.0', [
            'title' => 'Beam on elastic Winkler foundation deflection, moment and reactions',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['L,E,I,k' => 'positive beam and foundation parameters', 'steps' => 'integer >= 5', 'end' => 'cantilever|pinned', 'loads' => 'x and P pairs'],
            'output_contract' => ['ok', 'y', 'max_deflection', 'max_moment', 'reactions', 'error'],
            'preconditions' => ['positive_parameters', 'steps_at_least_5', 'loads_within_beam'],
            'failure_modes' => ['L', 'E', 'I', 'k', 'steps', 'load', 'end', 'calculation'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $result = (new ElasticFoundationBeamSolver())->solve($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Elastic foundation beam solved: ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) ? ', error=' . (string) $result['error'] : '') . '.',
                output: ['elastic_foundation_beam' => $result],
                limitations: [
                    'Finite-difference Winkler model with the explicit step count; results are candidate calculations.',
                    'Concentrated loads are placed at the nearest node.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function denseMatrixProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.dense_matrix', '1.0.0', [
            'title' => 'Dense matrix Cholesky, QR, Rayleigh quotient and first frequency',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['operation' => 'solve_symmetric|cholesky|qr|qr_solve|first_frequency|rayleigh_quotient|matvec|mul|subarray|to_rows', 'matrix' => 'square numeric rows', 'mass' => 'square numeric rows', 'rhs' => 'numeric vector', 'x' => 'numeric vector'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['square_numeric_matrix', 'matching_vector_or_mass_matrix'],
            'failure_modes' => ['operation', 'matrix.shape', 'matrix', 'mass', 'rhs', 'x', 'x0', 'tol', 'max_iter', 'factor', 'indices'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = DenseMatrix::analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Dense matrix operation ' . $report['operation'] . ' completed.',
                output: ['dense_matrix' => $report],
                limitations: [
                    'Matrix rows and vectors are supplied explicitly; no unit conversion is performed.',
                    'Cholesky/first-frequency results report a mechanism or singularity as explicit failure fields rather than guessing.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function robustnessSweepProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.robustness_sweep', '1.0.0', [
            'title' => 'Sensitivity Jacobian, elasticity, overload test and robustness status',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['operation' => 'sweep|overload|number', 'model' => 'variables, constraints, optional loads and thresholds', 'options' => 'load_factor, robust_margin, step', 'value' => 'number for number operation'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['unique_variable_and_constraint_names', 'constraints_reference_declared_variables'],
            'failure_modes' => ['operation', 'variables', 'constraints', 'variable.duplicate', 'constraint.duplicate', 'constraint.*.variable', 'constraint.*.expression', 'constraint.*.evaluate', 'calculation error'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new RobustSensitivitySweep())->analyze($invocation->input);
            $result = $report['result'];
            $detail = is_array($result) && array_key_exists('ok', $result)
                ? ' ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) && is_string($result['error']) ? ', error=' . $result['error'] : '') . '.'
                : '.';
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Robustness sweep operation ' . $report['operation'] . ' completed' . $detail,
                output: ['robustness_sweep' => $report],
                limitations: [
                    'Conditions and limits are supplied as expressions over explicit variables; no standard values are embedded.',
                    'Overload reserve uses a linear estimate based on the computed finite-difference sensitivity matrix.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function toleranceChainProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.tolerance_chain', '1.0.0', [
            'title' => '1D dimensional chain, assembly chain extraction and GOST fit selection',
            'domain' => 'engineering_mechanics',
            'input_contract' => ['operation' => 'solve|extract|solve_assembly|select_fits', 'chain' => 'links, mode, risk, scatter, gap limits', 'gaps' => 'optional gap_min, gap_max', 'assembly' => 'parts with named faces, mates, optional fits and targets', 'options' => 'mode, risk, scatter, axes, target gap limits, fits, fit_requests', 'need' => 'application, kind, target clearance, class filters, limit', 'catalog' => 'list of fit rows'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['explicit_chain_or_assembly_or_fit_catalog_input', 'mm_units_for_chain_values'],
            'failure_modes' => ['operation', 'empty chain', 'mode', 'negative tolerance', 'link.*', 'gap_min is not a number', 'gap_max is not a number', 'gap_min is greater than gap_max', 'input', 'part.*', 'mate.*', 'link.tolerance', 'calculation error'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new ToleranceChainSolver())->analyze($invocation->input);
            $result = $report['result'];
            $detail = is_array($result) && array_key_exists('ok', $result)
                ? ' ok=' . (!empty($result['ok']) ? 'yes' : 'no')
                    . (isset($result['error']) && is_string($result['error']) ? ', error=' . $result['error'] : '') . '.'
                : '.';
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Tolerance chain operation ' . $report['operation'] . ' completed' . $detail,
                output: ['tolerance_chain' => $report],
                limitations: [
                    'Chain values and fit catalogs are supplied explicitly; no standards database or SQL is opened.',
                    'Probabilistic mode uses the normal-law tail approximation and caller-supplied risk and scatter values.',
                    'Extracted assembly chains are candidate results and do not confirm engineering suitability.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function dimensionsCheckProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.dimensions_check', '1.0.0', [
            'title' => 'Expression dimensional check, unit lookup and dimension parsing',
            'domain' => 'measurement',
            'input_contract' => ['operation' => 'check|parse_dim|show|units_of|of_unit', 'units' => 'list<{key_name,dir}>?', 'constants' => 'list<{key_name,dir}>?', 'consts_enabled' => 'bool?', 'expr' => 'string for check', 'var_units' => 'map quantity => unit or dimension', 'result_unit' => 'string?', 'dim' => 'dimension map for show/units_of', 'unit' => 'string for of_unit'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['explicit_dimension_rows_or_instance_rows', 'units_are_data_not_scale'],
            'failure_modes' => ['InvalidArgumentException on unknown field or invalid type/operation', 'check status ok|mismatch|inner|unknown|no_unit'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new DimensionsSolver([]))->analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Dimensions check operation ' . $report['operation'] . ' completed.',
                output: ['dimensions_check' => $report],
                limitations: [
                    'Units and hidden constants are supplied explicitly; no standards database or SQL is opened.',
                    'Scale is ignored: only base-dimension exponents M, L, T, K, A are compared.',
                    'A dimension match does not confirm the numerical correctness or safety of a formula.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function dimensionsAuditProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.dimensions_audit', '1.0.0', [
            'title' => 'Full SI dimensional analysis, backward inference and domain audit',
            'domain' => 'measurement',
            'input_contract' => ['operation' => 'check|audit_all|audit_domain|parse_dim|show|units_of|of_unit|expr_vars', 'units' => 'list<{key_name,dir}>?', 'constants' => 'list<{key_name,dir}>?', 'empirical' => 'list<{key_name,dir}>?', 'consts_enabled' => 'bool?', 'expr' => 'string for check/expr_vars', 'var_units' => 'map quantity => unit or dimension', 'result_unit' => 'string?', 'domains' => 'map domain => spec for audit_all', 'name' => 'domain name for audit_domain', 'spec' => 'domain spec for audit_domain', 'dim' => 'dimension map for show/units_of', 'unit' => 'string for of_unit'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['explicit_dimension_rows_or_instance_rows', 'domains_use_vars_calcs_rules_children_specs'],
            'failure_modes' => ['InvalidArgumentException on unknown field or invalid type/operation', 'check status ok|mismatch|inner|unknown|no_unit', 'uncovered rows reported explicitly'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = (new FullDimensionsSolver([]))->analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Full dimensions operation ' . $report['operation'] . ' completed.',
                output: ['dimensions_audit' => $report],
                limitations: [
                    'Units, hidden constants and empirical coefficients are supplied explicitly; no SQL is opened.',
                    'Backward inference and free-scale normalization are dimension hypotheses, not proof of formula correctness.',
                    'An empirical coefficient proposal names the missing dimension but does not validate the formula.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function propositionalLogicProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.propositional_logic', '1.0.0', [
            'title' => 'Propositional logic parsing, truth tables and entailment',
            'domain' => 'formal_mathematics',
            'input_contract' => ['operation' => 'parse|value|vars|table|entails', 'expr' => 'string or formula string', 'formula' => 'string alias for expr', 'formulas' => 'non-empty list<string> for vars', 'assignment' => 'map variable => bool for value', 'premises' => 'list<string> for entails', 'conclusion' => 'string for entails'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['explicit_formula_strings', 'propositional_connectives_only'],
            'failure_modes' => ['InvalidArgumentException on unknown field or invalid type/operation', 'unparsed|empty|alphabet|tail|end|paren|token|too_many'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = PropositionalLogicSolver::analyze($invocation->input);
            $result = $report['result'];
            $detail = is_array($result) && array_key_exists('class', $result)
                ? ' class=' . (string) $result['class'] . '.'
                : (is_array($result) && array_key_exists('follows', $result)
                    ? ' follows=' . (!empty($result['follows']) ? 'yes' : 'no') . '.'
                    : '.');
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Propositional logic operation ' . $report['operation'] . ' completed' . $detail,
                output: ['propositional_logic' => $report],
                limitations: [
                    'Formula strings are explicit input; no external dictionaries or SQL are loaded.',
                    'Truth tables enumerate at most 12 variables, so enumeration is complete only inside that bound.',
                    'Entailment is evaluated over binary truth values only, without modal or predicate semantics.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function symbolicAlgebraProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.symbolic_algebra', '1.0.0', [
            'title' => 'Exact rational arithmetic, symbolic expression normal form and trig reduction',
            'domain' => 'formal_mathematics',
            'input_contract' => ['operation' => 'normalize|parse|rational_form|show|same|exact|float|vars|rational|rational_op|rational_compare|rational_float', 'expr' => 'string for parse/form operations', 'lhs' => 'string for same', 'rhs' => 'string for same', 'assignment' => 'map variable => rational or number', 'value' => 'rational string or integer', 'op' => '+|-|*|/|^|neg for rational_op', 'a' => 'rational operand', 'b' => 'rational operand'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['explicit_expression_or_rational_value', 'gmp_extension_available'],
            'failure_modes' => ['InvalidArgumentException on unknown field or invalid type/operation', 'empty|alphabet|tail|end|paren|token|word|node|division by zero', 'unparsed|non-integer exponent or oversized exponent'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = ExactExpressionAlgebra::analyze($invocation->input);
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Symbolic algebra operation ' . $report['operation'] . ' completed.',
                output: ['symbolic_algebra' => $report],
                limitations: [
                    'Expressions are explicit strings; no external term dictionary or SQL is loaded.',
                    'Equality of normal forms proves rational/trigonometric identities inside the supported algebra only.',
                    'Numeric float evaluation is only a counterexample search aid and is not a proof.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function exactLinearAlgebraProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.exact_linear_algebra', '1.0.0', [
            'title' => 'Exact rational matrices and vectors: determinant, inverse, rank and products',
            'domain' => 'formal_mathematics',
            'input_contract' => ['operation' => 'det|mul|add|transpose|rank|inverse|dot|cross|text', 'a' => 'matrix or vector of rational strings/integers', 'b' => 'matrix or vector of rational strings/integers', 'sign' => '1 or -1 for add'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['explicit_matrix_or_vector_input', 'gmp_extension_available'],
            'failure_modes' => ['InvalidArgumentException on unknown field or invalid type/operation', 'square|sizes', 'invalid rational entry or fraction'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = ExactLinearAlgebraSolver::analyze($invocation->input);
            $result = $report['result'];
            $detail = $result === null && $report['operation'] === 'inverse' ? ' singular.' : '.';
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Exact linear algebra operation ' . $report['operation'] . ' completed' . $detail,
                output: ['exact_linear_algebra' => $report],
                limitations: [
                    'Matrices and vectors are explicit rational inputs; no SQL or external data is opened.',
                    'All arithmetic is exact over GMP rationals; singular matrices yield a null inverse.',
                    'A computed rank, inverse or determinant does not establish suitability for an engineering application.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function formalConjectureProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.formal_conjecture', '1.0.0', [
            'title' => 'Claim verification with proved, refuted and open outcomes plus prime factorisation',
            'domain' => 'formal_mathematics',
            'input_contract' => ['operation' => 'check|primes', 'claim' => 'structured claim array with kind identity|sum|forall|prime_forall|ineq', 'n' => 'integer or integer string for primes'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['explicit_structured_claim', 'gmp_extension_available'],
            'failure_modes' => ['InvalidArgumentException on unknown field or invalid type/operation', 'verdict proved|refuted|open', 'method unparsed|division_by_zero|unknown_kind|unknown predicate'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = FormalConjectureSolver::analyze($invocation->input);
            $result = $report['result'];
            $detail = $report['operation'] === 'check' && is_array($result)
                ? ' verdict=' . ($result['verdict'] ?? '?') . ', method=' . ($result['method'] ?? '?') . '.'
                : '.';
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Formal conjecture operation ' . $report['operation'] . ' completed' . $detail,
                output: ['formal_conjecture' => $report],
                limitations: [
                    'Claims are explicit structured data; no natural-language dictionary or SQL is loaded.',
                    'Open remains open: matching examples, finite grids and failed parse attempts never prove a claim.',
                    'Counterexample search is bounded and a missing counterexample is not a proof.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    private static function formulaAlgebraProcedure(): InternalProcedure
    {
        return new CallbackProcedure('cerebellum.formula_algebra', '1.0.0', [
            'title' => 'Algebraic formula trees: parse, human/ASCII/MathML notation, step-by-step isolation and polynomial recognition',
            'domain' => 'formal_mathematics',
            'input_contract' => ['operation' => 'parse|show|ascii|has|value|isolate|mathml|equation|token|polynomial', 'expr' => 'formula string for parse/polynomial', 'ast' => 'formula tree list for show/ascii/has/value/mathml', 'symbol' => 'string for has', 'vars' => 'map<string,number> for value', 'left' => 'string for isolate', 'right' => 'string for isolate', 'unknown' => 'string for isolate', 'names' => 'map<string,string> for show/mathml/equation', 'outer' => 'non-negative int for show', 'right_assoc' => 'bool for show', 'parts' => 'list<formula tree|[\'ml\',string]|[\'v\',string]> for equation', 'token' => 'string for token', 'variable' => 'string for polynomial', 'fixed' => 'map<string,number> for polynomial'],
            'output_contract' => ['format', 'operation', 'result', 'sql_used', 'input_mutated'],
            'preconditions' => ['explicit_formula_or_tree_input', 'expression_evaluator_available'],
            'failure_modes' => ['InvalidArgumentException on unknown field or invalid type/operation', 'truncated formula|missing closing parenthesis|unparsed formula', 'unknown must occur exactly once', 'cannot invert function|cannot isolate exponent'],
        ], static function (InternalInvocation $invocation): InternalResult {
            $report = FormulaAlgebra::analyze($invocation->input);
            $detail = '.';
            if ($report['operation'] === 'isolate' && is_array($report['result'])) {
                $detail = ' steps=' . count((array) ($report['result']['steps'] ?? [])) . '.';
            } elseif ($report['operation'] === 'polynomial') {
                $detail = $report['result'] === null ? ' not a degree-two polynomial.' : ' coefficients found.';
            } elseif ($report['operation'] === 'parse' && is_array($report['result'])) {
                $detail = ' root=' . (string) ($report['result'][0] ?? '?') . '.';
            }
            return new InternalResult(
                status: InternalResult::STATUS_COMPLETED,
                summary: 'Formula algebra operation ' . $report['operation'] . ' completed' . $detail,
                output: ['formula_algebra' => $report],
                limitations: [
                    'Formula strings and trees are explicit input; no external dictionaries, SQL or files are loaded.',
                    'Numerical evaluation delegates to ExpressionEvaluator and is bounded to finite floating-point results.',
                    'Isolation assumes quantities are positive when taking even roots and does not verify physical domain constraints.',
                    'Polynomial recognition is limited to degree at most two over floating-point samples and does not replace exact algebra.',
                ],
                verificationStatus: 'SELF_CHECKED_ONLY'
            );
        });
    }

    /**
     * @param array<string,mixed> $scan
     * @return array<string,mixed>
     */
    private static function sqlScanSummary(array $scan): array
    {
        return [
            'format' => $scan['format'],
            'source' => $scan['source'],
            'rights_classification' => $scan['rights_classification'],
            'source_sha256' => $scan['source_sha256'],
            'statement_count' => $scan['statement_count'],
            'statement_kinds' => $scan['statement_kinds'],
            'parsed_schema_count' => $scan['parsed_schema_count'],
            'parsed_row_statement_count' => $scan['parsed_row_statement_count'],
            'parsed_row_count' => $scan['parsed_row_count'],
            'parsed_operation_count' => $scan['parsed_operation_count'],
            'schema_reference_count' => $scan['schema_reference_count'],
            'row_candidate_count' => $scan['row_candidate_count'],
            'operation_candidate_count' => $scan['operation_candidate_count'],
            'issue_count' => $scan['issue_count'],
            'issues_truncated' => $scan['issues_truncated'],
            'issues' => $scan['issues'],
            'execution_status' => $scan['execution_status'],
            'sql_executed' => $scan['sql_executed'],
        ];
    }
}
