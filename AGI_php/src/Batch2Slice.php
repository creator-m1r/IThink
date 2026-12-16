<?php
declare(strict_types=1);

namespace IThink\AgiPhp;

/**
 * Batch-2 slice — AL-107..127 chain on one Engine tick (L1 research fixture).
 *
 * Extends the 00BC §6 vertical-slice pattern to the batch-2 recipe set:
 * AL-107 episode linking, AL-113 agency attribution, AL-114 intentions,
 * AL-115 scenario branches, AL-116 novelty governance, AL-117 symbol grounding,
 * AL-118 relation networks, AL-119 inductive rule discovery, AL-120 meta-rules,
 * AL-121 representation discovery, AL-122 thinking operators, AL-123 estimand
 * compilation, AL-124 skill lifecycle, AL-125 world-model sufficiency,
 * AL-126 spatiotemporal model, AL-127 affordance model.
 *
 * L1 synthetic fixture: no physical claim; no maturity inflation (00BC §11).
 */
final class Batch2Slice
{
    /**
     * @return array<string,mixed> full slice report
     */
    public function run(): array
    {
        $trace = new ProcessTrace();
        $trace->declareRequiredOperations([
            'engine.tick', 'episode.link', 'agency.attribute', 'intention.trigger',
            'scenario.branch', 'novelty.investigate', 'symbol.ground', 'relation.network',
            'inductive.discover', 'meta.induce', 'representation.discover', 'operator.check',
            'estimand.compile', 'skill.lifecycle', 'sufficiency.check', 'spatiotemporal.check',
            'affordance.check', 'contract.check', 'forecast.register', 'forecast.observe',
            'diagnose', 'transition.predict', 'learner.candidate', 'governance.decide',
            'world.publish', 'time.align', 'budget.allocate', 'coordinator.commit',
            'capability.evaluate',
        ]);
        $seq = 0;
        $log = function (string $op, string $algo, string $detail = '') use ($trace, &$seq): string {
            $seq++;
            $id = "ev-$seq-$op";
            $trace->record(new TraceEvent(
                eventId: $id,
                seq: $seq,
                operationId: $op,
                algorithmId: $algo,
                eventTimeSeq: $seq,
                registeredTimeSeq: $seq,
                causalRefs: $GLOBALS['__slice2_prev'] ?? [],
                detail: $detail,
            ));
            $GLOBALS['__slice2_prev'] = [$id];
            return $id;
        };

        // ── AL-15: one real Engine tick ──
        $engine = new Engine();
        $card = $engine->runTick([
            'goalRecord' => new GoalRecord(
                question: 'Link episodes, attribute agency, and evaluate affordances for the damped system',
                whyImportant: 'batch-2 slice fixture (AL-107..127)',
                successCriterion: 'chain completes; no self-admission; active model unchanged without approval',
                errorCost: 'низкая (синтетика)',
                reversibility: 'обратимо',
                responsible: 'batch2-slice-fixture',
                mission: 'IThink batch-2 slice',
            ),
            'lemmas' => [['id' => 'L-s2-1', 'formulation' => 'damped scalar system has parameter b', 'type' => 'O']],
            'hasModel' => true,
            'checkableDataExists' => true,
            'observation' => 'observed next-velocity outcomes recorded',
            'observationSource' => 'synthetic simulator (labelled)',
        ]);
        $log('engine.tick', 'AL-15', 'tick=' . $card->number());

        // ── AL-107 Episode Linking ──
        $episodeLinker = new EpisodeLinker();
        $episodeA = new EpisodeNode(
            episodeId: 'ep-A',
            content: 'scalar system observed at t=10',
            validFromSeq: 1,
            validToSeq: 2,
            entityIds: ['entity-velocity'],
        );
        $episodeB = new EpisodeNode(
            episodeId: 'ep-B',
            content: 'scalar system observed at t=20',
            validFromSeq: 3,
            validToSeq: 4,
            entityIds: ['entity-velocity'],
        );
        $episodeLinkResult = $episodeLinker->linkEpisodes([$episodeA, $episodeB]);
        $log('episode.link', 'AL-107', 'links=' . count($episodeLinkResult['links'] ?? []));

        // ── AL-113 Agency Attribution ──
        $agencyAttributor = new AgencyAttributor();
        $goalSnapshot = new GoalSnapshot113(
            goalId: 'g-s2-1',
            description: 'evaluate damped system parameters',
            achieved: false,
        );
        $agencyResult = $agencyAttributor->attribute($goalSnapshot, ['observation-1', 'observation-2'], 'agent-1');
        $log('agency.attribute', 'AL-113', 'status=' . ($agencyResult['finalStatus'] ?? 'UNKNOWN'));

        // ── AL-114 Intentions ──
        $intentionController = new IntentionController();
        $intentionId = $intentionController->register(new IntentionRecord(
            intentionId: 'int-s2-1',
            goalRef: 'g-s2-1',
            actionSchemaRef: 'schema-damped-step',
            deadlineSeq: 100,
        ));
        $log('intention.trigger', 'AL-114', 'state=' . $intentionId->state()->value);

        // ── AL-115 Scenario Branches ──
        $portfolio = new ScenarioPortfolio();
        $branchA = new ScenarioBranch(
            branchId: 'br-A',
            type: ScenarioBranchType::HypothesisExploration,
            description: 'parameter b=0.5 (candidate)',
        );
        $branchB = new ScenarioBranch(
            branchId: 'br-B',
            type: ScenarioBranchType::Baseline,
            description: 'parameter b=0.1 (baseline)',
        );
        $portfolio->addBranch($branchA);
        $portfolio->addBranch($branchB);
        $scenarioEval = $portfolio->evaluate();
        $log('scenario.branch', 'AL-115', 'branches=' . count($scenarioEval['branches'] ?? []));

        // ── AL-116 Novelty Governance ──
        $investigator = new NoveltyInvestigator();
        $noveltyCandidate = new NoveltyCandidate(
            candidateId: 'nov-s2-1',
            noveltyType: NoveltyType::NovelParameter,
            description: 'candidate parameter b=0.5 differs from baseline b=0.1',
        );
        $noveltyResult = $investigator->investigate($noveltyCandidate, ['evidence-1'], ['counter-1']);
        $log('novelty.investigate', 'AL-116', 'status=' . ($noveltyResult['status'] ?? 'UNKNOWN'));

        // ── AL-117 Symbol Grounding ──
        $symbolGrounder = new SymbolGrounder();
        $symbolRecord = new SymbolRecord(
            symbolId: 'sym-velocity',
            surfaceForm: 'velocity',
            referentType: 'quantity',
            referentId: 'entity-velocity',
        );
        $symbolGrounder->registerSymbol($symbolRecord);
        $symbolResult = $symbolGrounder->ground('sym-velocity', ['sense-1']);
        $log('symbol.ground', 'AL-117', 'grounded=' . ($symbolResult['grounded'] ?? false));

        // ── AL-118 Relation Network ──
        $relationNetwork = new RelationNetwork();
        $predSchema = $relationNetwork->registerPredicate([
            'predicateId' => 'pred-damping',
            'name' => 'damping_coefficient',
            'domainTypes' => ['system'],
            'rangeTypes' => ['parameter'],
        ]);
        $claimResult = $relationNetwork->formClaim([
            'predicateId' => 'pred-damping',
            'subject' => ['id' => 'entity-system'],
            'object' => ['id' => 'entity-b'],
        ]);
        $log('relation.network', 'AL-118', 'claim=' . ($claimResult['claim']['claimId'] ?? '?'));

        // ── AL-119 Inductive Rule Discovery ──
        $catalog = [
            new CatalogOperator('op-observe', 'v1', ['system'], ['parameter']),
            new CatalogOperator('op-step', 'v1', ['parameter'], ['prediction']),
        ];
        $irdManager = new InductiveRuleDiscoveryManager($catalog);
        $searchResult = $irdManager->searchCompositions([
            'requiredInputType' => 'system',
            'requiredOutputType' => 'prediction',
            'effectObservable' => true,
            'effectVerifiable' => true,
            'maxDepth' => 3,
            'budgetOps' => 50.0,
        ]);
        $log('inductive.discover', 'AL-119', 'status=' . ($searchResult['status'] ?? 'UNKNOWN'));

        // ── AL-120 Meta Rule Manager ──
        $metaManager = new MetaRuleManager($catalog);
        $metaManager->defineTask([
            'taskId' => 'task-s2-1',
            'level' => 'L2',
            'object' => 'rules',
            'method' => 'pattern-matching',
            'strategy' => 'group-by-signature',
            'biasLanguage' => 'none',
            'domain' => 'damped-system',
            'budget' => 100,
            'historyRecords' => [
                ['ruleId' => 'r-1', 'transformationSignature' => 'param-fit', 'evidenceRefs' => ['e-1']],
                ['ruleId' => 'r-2', 'transformationSignature' => 'param-fit', 'evidenceRefs' => ['e-2']],
            ],
        ]);
        $metaPatterns = $metaManager->induceMetaPatterns();
        $log('meta.induce', 'AL-120', 'patterns=' . count($metaPatterns['patterns'] ?? []));

        // ── AL-121 Representation Discovery ──
        $repManager = new RepresentationDiscoveryManager();
        $repManager->registerCandidate(
            candidateId: 'rep-s2-1',
            name: 'parametric-gain-representation',
            noveltyAssessment: NoveltyAssessment::Extension,
            maturityLevel: MaturityLevel::L0,
            rawSchema: ['gain' => 'float'],
            derivedSchema: ['gain' => 'float|interval'],
            oldRepresentation: null,
            alternativeRepresentations: [],
            coverage: ['damped-system'],
            conflicts: [],
            provenance: ['slice-2-fixture'],
            metrics: [],
            scope: 'damped-system',
            assumptionSetRef: 'asm-s2-1',
        );
        $log('representation.discover', 'AL-121', 'registered=rep-s2-1');

        // ── AL-122 Thinking Operators ──
        $operatorManager = new OperatorDiscoveryManager($catalog);
        $operatorCheck = $operatorManager->checkSpecified('damping-step', 'observation', 'prediction');
        $log('operator.check', 'AL-122', 'stop=' . ($operatorCheck['stop'] ?? 'none'));

        // ── AL-123 Estimand Compiler ──
        $estimandCompiler = new EstimandCompiler();
        $estimandResult = $estimandCompiler->compileEstimand([
            'estimandId' => 'est-s2-1',
            'questionRef' => 'what is the damping coefficient b?',
            'targetParameter' => 'damping coefficient b',
            'identification' => [
                'strategy' => 'least-squares on train episodes',
                'sufficient' => true,
                'assumptionIds' => ['asm-1'],
            ],
            'estimability' => [
                'result' => 'ESTIMABLE',
                'checks' => ['sufficient-data', 'model-identifiable'],
            ],
        ]);
        $log('estimand.compile', 'AL-123', 'status=' . ($estimandResult['estimand']['status'] ?? '?'));

        // ── AL-124 Skill Lifecycle ──
        $skillManager = new SkillLifecycleManager();
        $skillManager->registerSkill('skill-s2-1', ['data-1'], ['VALID']);
        $skillManager->propose('skill-s2-1');
        $skillManager->promoteToCandidate('skill-s2-1');
        $skillManager->enterShadow('skill-s2-1');
        $skillActivateResult = $skillManager->activate('skill-s2-1', []); // no governance => GOVERNANCE_NOT_APPROVED
        $log('skill.lifecycle', 'AL-124', 'activate=' . ($skillActivateResult['error'] ?? 'ok'));

        // ── AL-125 World Model Sufficiency ──
        $worldModelSufficiency = new WorldModelSufficiency();
        $wsRecord = new WorldStateRecord(
            worldModelId: 'damped-scalar-world',
            stateVersion: 1,
            parentVersion: null,
            scope: 'synthetic-lab scalar velocity',
            validTime: 't≤15',
            recordedTime: 'slice2-start',
            attributes: [
                new StateAttribute('gain', 0.9, KnowledgeStatus::Derived, 'dimensionless', [0.0, 2.0], 'baseline model v1(b=0.1)'),
                new StateAttribute('velocity', 2.0, KnowledgeStatus::Measured, 'm/s', null, 'sensor-src'),
            ],
            evidenceRefs: ['evidence-1'],
            applicabilityScope: 'synthetic-lab only',
        );
        $worldModelSufficiency->register($wsRecord);
        $sufficiencyResult = $worldModelSufficiency->evaluate('damped-scalar-world', 1);
        $log('sufficiency.check', 'AL-125', 'verdict=' . ($sufficiencyResult['sufficiency']['verdict'] ?? '?'));

        // ── AL-126 Spatiotemporal Model ──
        $spatiotemporalModel = new SpatiotemporalModel();
        $regQty = $spatiotemporalModel->registerQuantity('qty-velocity', 'frame-lab', 'm/s', 'world←sensor');
        $spatiotemporalModel->addObservation('qty-velocity', 1.0, 2.0);
        $spatiotemporalModel->addObservation('qty-velocity', 3.0, 0.5);
        $interpResult = $spatiotemporalModel->interpolate('qty-velocity', 2.0);
        $log('spatiotemporal.check', 'AL-126', 'interp=' . ($interpResult['sample']['value'] ?? '?'));

        // ── AL-127 Affordance Model ──
        $affordanceModel = new AffordanceModel();
        $affordanceModel->registerHypothesis('aff-s2-1', [
            'agentId' => 'agent-learner',
            'objectId' => 'entity-damped-system',
            'toolId' => 'tool-none',
            'environmentId' => 'env-synthetic-lab',
            'actionSchemaId' => 'schema-damped-step',
            'goalId' => 'g-s2-1',
            'contextId' => 'ctx-s2-1',
        ]);
        $affordanceModel->addComponent('aff-s2-1', AffordanceComponent::Geometric);
        $affordanceResult = $affordanceModel->getComponentStatus('aff-s2-1', AffordanceComponent::Geometric);
        $log('affordance.check', 'AL-127', 'component=' . $affordanceResult);

        // ── AL-74 Contracts (baseline from VerticalSlice) ──
        $producer = new OperationContract(
            operationId: 'forecast-ledger', version: 'v1', owner: 'AL-85',
            maturityStatus: 'L1',
            purpose: 'issue immutable forecast records',
            inputs: ['initialState' => new FieldSchema('float', true, 'm/s')],
            outputs: ['gainPrediction' => new FieldSchema('float', true, 'm/s', null, true, 'interval-or-point')],
            preconditions: ['state_snapshot_fixed'],
            postconditions: ['forecast_registered_before_action', 'provenance_attached'],
            uncertaintyModel: 'point+interval, semantics declared per record',
            provenanceRequired: true,
            sideEffects: [],
            errorCodes: ['NON_COMPARABLE', 'RETROSPECTIVE_ONLY'],
        );
        $consumer = new OperationContract(
            operationId: 'prediction-error-learner', version: 'v1', owner: 'AL-129',
            maturityStatus: 'L1',
            purpose: 'validate learning candidates against evidence bundle',
            inputs: ['gainPrediction' => new FieldSchema('float', true, 'm/s', null, true, 'interval-or-point')],
            outputs: ['admissionProposal' => new FieldSchema('array', true)],
            preconditions: ['forecast_registered_before_action', 'provenance_attached'],
            postconditions: ['candidate_not_self_admitted', 'evidence_bundle_complete'],
            uncertaintyModel: 'interval-or-point required on inputs',
            provenanceRequired: true,
            sideEffects: [],
            errorCodes: ['NON_COMPARABLE', 'RETROSPECTIVE_ONLY', 'REQUEST_EVIDENCE'],
        );
        $contractReport = (new ContractChecker())->checkComposition($producer, $consumer);
        $log('contract.check', 'AL-74', 'status=' . $contractReport['status']);

        // ── AL-85 forecast ledger + AL-128 transitions + AL-86 diagnosis + AL-129 learner ──
        $ledger = new ForecastLedger();
        $train = [['id' => 'ep-t1', 'x' => 2.0], ['id' => 'ep-t2', 'x' => 4.0]];
        $holdout = [['id' => 'ep-h1', 'x' => 1.0], ['id' => 'ep-h2', 'x' => -3.0]];
        foreach (array_merge($train, $holdout) as $i => $ep) {
            $fid = 'fc-' . $ep['id'];
            $ledger->register(new ForecastRecord(
                id: $fid, actionPlanId: 'slice2-plan', modelId: 'damped-scalar',
                modelVersion: 'v1(b=0.1)', target: 'nextVelocity', unit: 'm/s',
                horizonLabel: 'H1', horizonEndSeq: 10 + $i,
                pointValue: 0.9 * $ep['x'], interval: [0.9 * $ep['x'] - 0.05, 0.9 * $ep['x'] + 0.05],
                baselineValue: $ep['x'], registeredAtSeq: 1,
                stratum: 'synthetic-lab/protocol-v1/model-v1', matchTolerance: 0.05,
                provenance: 'AL-128 branch v1(b=0.1)',
            ), actionStartedSeq: 5);
            $log('forecast.register', 'AL-85', $fid);
        }
        foreach (array_merge($train, $holdout) as $ep) {
            $fid = 'fc-' . $ep['id'];
            $ledger->recordOutcome($fid, 0.5 * $ep['x'], 'm/s', 'nextVelocity', 'synthetic-lab/protocol-v1/model-v1', 'executed');
            $log('forecast.observe', 'AL-85', $fid);
        }
        $trainFull = array_map(static fn ($e) => ['id' => $e['id'], 'x' => $e['x'], 'y' => 0.5 * $e['x']], $train);
        $holdoutFull = array_map(static fn ($e) => ['id' => $e['id'], 'x' => $e['x'], 'y' => 0.5 * $e['x']], $holdout);
        $regressionFull = [['id' => 'ep-reg-1', 'x' => 0.0, 'y' => 0.0]];

        $diagnosis = (new PredictionErrorDiagnosis())->diagnose([
            'comparable' => true, 'scenarioDeviation' => false, 'executionDeviation' => false,
            'measurementDefect' => false, 'parameterConsistent' => true, 'structuralEvidence' => false,
            'latentEvidence' => false, 'stochasticEvidence' => false, 'contextShift' => false,
            'firstDivergenceSeq' => 10, 'divergenceInterval' => [10, 10],
            'residualComponents' => ['bias' => 'residual ∝ state'],
            'evidenceRefs' => ['fc-ep-t1', 'fc-ep-t2'], 'discriminatingTestAvailable' => true,
        ]);
        $log('diagnose', 'AL-86', 'status=' . $diagnosis['status']);

        $learner = new PredictionErrorLearner();
        $learned = $learner->buildAndValidateParametricCandidate(
            candidateId: 'LC-s2-gain-1',
            baseline: new GainModel(0.9, 'v1(b=0.1)'),
            trainEpisodes: $trainFull,
            diagnosticReport: $diagnosis,
            holdoutEpisodes: $holdoutFull,
            regressionEpisodes: $regressionFull,
            evidenceRefs: ['fc-ep-t1', 'fc-ep-t2'],
            contextEnvelope: ['xRange' => [-3.0, 4.0], 'source' => 'slice-2 synthetic-lab'],
        );
        $log('learner.candidate', 'AL-129', 'gate=' . $learned['gateStatus']);

        // ── AL-108 governance (no self-admission) ──
        $gate = new GovernanceGate();
        $store = new WorldStateStore($gate);
        $store->bootstrap(new WorldStateRecord(
            worldModelId: 'damped-scalar-world', stateVersion: 1, parentVersion: null,
            scope: 'synthetic-lab scalar velocity', validTime: 't≤15', recordedTime: 'slice2-start',
            attributes: [new StateAttribute('gain', 0.9, KnowledgeStatus::Derived, 'dimensionless', [0.0, 2.0], 'baseline')],
            evidenceRefs: ['evidence-1'], applicabilityScope: 'synthetic-lab only',
        ));
        $pendingRecord = $gate->decide('LC-s2-gain-1', GovernanceDecision::Admitted, '', '', 'awaiting external owner');
        $log('governance.decide', 'AL-108/88', 'decision=' . $pendingRecord['decision']);

        $activeAfterPending = $store->active()?->stateVersion;
        $log('world.publish', 'AL-108', 'active=' . $activeAfterPending);

        // ── AL-109/110/112 (baseline participants) ──
        $budget = (new BudgetAllocator())->allocate([
            new WorkItem('slice2-diagnose', 'diagnose', ['urgency' => 'high'], ['cpu' => 1.0], false, 0.9, 0.5),
            new WorkItem('slice2-probe', 'probe', ['urgency' => 'low'], ['cpu' => 5.0], false, 0.1, null, false, 9, 0),
        ], new ResourcePool(['cpu' => 2.0], ['cpu' => 0.0]));
        $log('budget.allocate', 'AL-109', 'allocated=' . count($budget['allocations']));

        $workspace = new ParallelWorkspace(['worldGain' => 0.9]);
        $commit = $workspace->submitProposal(new Proposal(
            proposalId: 'prop-s2-1', idempotencyKey: 'slice2-commit-1', processId: 'slice2-runner',
            taskContractId: 'tc-s2', goalId: 'batch2-slice',
            baseSnapshotVersion: $workspace->snapshotVersion(),
            writes: ['slice2CandidateGain' => 0.5],
            contentClass: ContentClass::Derived,
            evidenceRefs: ['fc-ep-t1'], provenanceRefs: ['fc-ep-t1'],
            uncertainty: 'holdout-validated synthetic scope',
        ));
        $log('coordinator.commit', 'AL-110', 'status=' . $commit['status']);

        $registry = new CapabilityRegistry();
        $registry->add(new CapabilityClaim(
            id: 'cap-slice2', componentId: 'php-slice2-runner', operation: 'run batch-2 slice fixture',
            envelopeConditions: ['synthetic-lab'], preconditions: ['php>=8.1'],
            status: CapabilityStatus::ImplementedUnverified, evidenceRefs: [], authorityGranted: true,
        ));
        $capEval = $registry->evaluateAttempt('cap-slice2', ['synthetic-lab']);
        $log('capability.evaluate', 'AL-112', 'decision=' . $capEval['decision']);

        $audit = $trace->audit();

        return [
            'scenario' => 'batch-2 slice (AL-107..127) synthetic fixture; no physical claim',
            'tickQuote' => ['tickNumber' => $card->number(), 'episodeId' => $card->episodeId],
            'contract' => $contractReport,
            'episodeLinking' => $episodeLinkResult,
            'agencyAttribution' => $agencyResult,
            'intentionState' => $intentionId->state()->value,
            'scenarioBranches' => $scenarioEval,
            'noveltyGovernance' => $noveltyResult,
            'symbolGrounding' => $symbolResult,
            'relationNetwork' => $claimResult,
            'inductiveDiscovery' => $searchResult,
            'metaPatterns' => $metaPatterns,
            'representationDiscovery' => ['candidateRegistered' => 'rep-s2-1'],
            'thinkingOperators' => $operatorCheck,
            'estimand' => $estimandResult,
            'skillLifecycle' => ['activateResult' => $skillActivateResult],
            'worldModelSufficiency' => $sufficiencyResult,
            'spatiotemporal' => $interpResult,
            'affordance' => ['component' => $affordanceResult],
            'diagnosis' => $diagnosis,
            'learned' => $learned,
            'governance' => [
                'pendingDecision' => $pendingRecord,
                'activeUnchangedWithoutApproval' => ($activeAfterPending === 1),
            ],
            'budget' => $budget,
            'coordinator' => $commit,
            'capability' => $capEval,
            'audit' => $audit,
            'trace' => $trace->events(),
            'limits' => [
                'synthetic scenario only — no physical measurement, no independent replication',
                'zero holdout error on synthetic data confirms implementation/spec agreement for this fixture only (00BC §11)',
                'does not prove consciousness, understanding, or AGI',
                'L1 status not raised by passing tests (00BC §6.5.11)',
            ],
        ];
    }
}