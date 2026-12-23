# IThink AGI PHP — L1 Research Implementation

**Status:** Research L1 implementation. Does NOT claim AGI is achieved.

## Overview

This repository implements a deterministic cognitive core in PHP based on the IThink algorithms
(2026-12-15 audit / `ITHINK_NO_SIMPLIFICATION = TRUE`). The engine follows the unified cognitive
cycle (recipe `15_UNIFIED_COGNITIVE_CYCLE.md`), predictive loop (recipe `11_PREDICTIVE_LOOP.md`),
workspace/broadcast (recipe `12_WORKSPACE_BROADCAST.md`), router registry (recipe `13_MODULAR_ROUTING_AND_ACTION_SELECTION.md`),
episodic/structured memory (recipe `14_COMPLEMENTARY_MEMORY_AND_LEARNING.md`), confidence assessment
(recipe `63_METACOGNITIVE_EVALUATION_AND_CONFIDENCE_CONTROL.md`), and contradiction analysis
(recipe `103_CONTRADICTION_DIAGNOSIS_AND_EPISTEMIC_SOURCE_LOCALIZATION.md`).

**2026-12-16 extension:** the missing executable vertical slice from
`docs/architecture/00BC_COGNITIVE_ALGORITHM_INTEGRATION_AUDIT_2026-12-16.md` §6 (P2) is
implemented in PHP (`php bin/ithink.php slice`, `src/VerticalSlice.php`): typed contracts
(74), provenance ledger (75), immutable forecast ledger (85), prediction-error diagnosis
(86), time alignment (106), persistent world state + governance gate (108), adaptive budget
(109), global coordination (110), process observability/self-audit (111), capability registry
(112), action-consequence transitions (128), and prediction-error learning without
self-admission (129). See "2026-12-16 Extension" below for the full traceability matrix,
including algorithms that are specified in the repository but **not yet** implemented here
(declared scope boundary — source texts are never simplified or deleted).

### Processor execution boundary (EXP-81)

Phase 7 dispatches the selected primary ProcessorId through an explicit ProcessorRegistry. The default registry includes the built-in `InterpretHandler` and the explicitly requested, bounded civilian `OperationsResearchHandler`; all other ProcessorId values remain unregistered. An explicitly supplied empty registry still returns `NOT_REGISTERED`. A registered handler can return `COMPLETED`; exceptions are recorded as `FAILED`. The TickCard stores `processor_execution`.

The Interpret handler preserves the complete source lemma, consumes supplied annotations, marks limited lexical candidates and reports missing semantic work as `PARTIAL`; it does not generate semantic structure from arbitrary free text or verify claims. The OperationsResearch handler accepts only an explicit structured civilian model and currently supports min-cost transportation, M/M/1 queue metrics, classical EOQ, rectangular minimum-cost assignment (Hungarian algorithm), deterministic critical-path scheduling (CPM) and bounded exact small-instance RCPSP. Engine accepts an explicit upstream overloaded boolean; if absent, its internal routing state is UNKNOWN, not proof of normal load. When true, Meta is routed before OperationsResearch; because Meta has no built-in handler yet, dispatch returns NOT_REGISTERED and blocks the solver, but does not perform full load shedding. Automatic overload measurement and signal provenance are not yet integrated. It does not accept a human decision, write memory or authorize real-world action. Handler completion does **not** mean its output was independently verified or integrated: `integration_status` remains `NOT_ATTEMPTED`. Deferred processors are not launched automatically. CPM validation is tracked separately in [EXP-84](../docs/experiments/84_AL242_CPM_VALIDATION_PLAN.md); assignment validation is tracked in [EXP-85](../docs/experiments/85_AL242_ASSIGNMENT_VALIDATION_PLAN.md); resource-constrained scheduling is tracked in [EXP-86](../docs/experiments/86_AL242_RCPSP_VALIDATION_PLAN.md). All these scenarios remain not_started until executed. See [EXP-81](../docs/experiments/81_PROCESSOR_HANDLER_REGISTRY_AND_REAL_EXECUTION_BOUNDARY.md), [EXP-82](../docs/experiments/82_INTERPRET_HANDLER_FIRST_BUILTIN_PROCESSOR_IMPLEMENTATION.md), [AL-242](../docs/architecture/00AR-04_AL-AR04-242_CIVILIAN_OPERATIONS_RESEARCH_AND_RESOURCE_OPTIMIZATION.md) and [EXP-83](../docs/experiments/83_AL242_CIVILIAN_OPERATIONS_RESEARCH_VALIDATION_PLAN.md) for contracts and limits.

## Core Sequence (one tick)

The unified tick runs 13 phases per cycle (recipes 00, 01, 03, 04, 07, 09, 11, 12, 13, 14, 63, 103):

1. **Reset / clear per-tick state** — new TickCard, new Workspace, new GoalStack
2. **Goal** — G1/G2/G3 from GoalStack (hierarchical mission/goal/subgoal via `GoalStack`)
3. **Sense** — lemmas from input (consumed; 01 INPUT_AND_LEMMAS extraction not reimplemented)
4. **Workspace** — propose/compete/select up to hard cap 5 (09 rule 2, 12 W2/Att3 scores)
5. **Route** — Router::selectProcessor() → primary processor ID from ranked needs (13 §2a R1–R5)
6. **Predict** — PredictiveLoop::predict() with P1–P7, outcome_type at phase 6
7. **Act** — ActionSelector A1–A5 with Go/NoGo columns, RPE functional classification
8. **Process** — profile-specific operation (processor runs its task)
9. **Compare & Error** — observe, compare, error cause (86 category), patch OR escalate (P2–P7)
10. **Learn** — episode recorded (one per tick, 00BB invariant 1), lesson candidate → StructuredStore
11. **Meta** — ConfidenceAssessor assess (63 Phase A–E); control decision; NOT a permission to act
12. **Check** — six stop conditions (04 §7): goal achieved, deadline, error cost, reversibility, conflict, overload
13. **Final** — broadcast.final distinct from broadcast.tick; optional post-tick summary

## Key Types Preserved

- **Primitive** enum: 15 base + 8 extended primitives (Goal, Decompose, Extract, ..., Process, Broadcast, Learn, Meta, Conflict, Scope, Attribute, Commit)
- **PredictionStatus** enum: `made | internal_commit | DEFERRED_NO_MODEL`
- **OutcomeType** enum: `observed | internal_commit | deferred | no_model`
- **ErrorCauseCategory** enum: 86 categories (DataError, LinkError, ..., Unknown) with `allowsPatch()` logic
- **ConfidenceValue** class: `level` (high|medium|low) + `basis` + `unchecked` (never fakes probability)
- **ConflictAnalyzer** (103): MCS minimal sets, source localization candidates, competing explanations
- **GoalRecord**: seven decision fields (goal, why important, in/out scope, success criterion, hard/desirable constraints, deadline, error cost, reversibility, responsible, mission)
- **GoalStack**: hierarchical levels Mission → Goal → Subgoal → Option, with explicit push/pop log
- **Workspace**: active / deferred broadcast with 0..2 scoring scale (12 W2 or 16 Att3); hard cap 5; chunking
- **ProcessorId** enum: 13 processors (input, interpret, model, alt, predict, verify, workspace, decide, memory, meta, conflict, reachability, operations_research)
- **Prediction** class: mandatory fields horizon, observable, threshold, alternatives, safeTest, fixationTime, confidence, deferredReason, formulateAt, statement
- **Router** / **RouterPolicy**: ranked processor selection with pair rules (Verify/Alt, Model/Alt), RPE functional
- **ActionSelector**: base candidates A1 (preferred/collect_data/defer/alternative/keep_as_is/change_goal); A3 RPE; A4 explore/exploit; A5 SwitchIn
- **TickCard**: 23 core fields + extension fields (goalStack, optionId, predictionStatus, outcomeType, modelVersion, confidence, conflicts, stopCondition, authority, reversibility)
- **OutcomeType** / **PredictionStatus** / **ConfidenceValue** — see enums above
- **CompareOutcome** enum: Match / Partial / Divergence / Incomparable

## Installation

```bash
cd AGI_php
composer install  # installs php dependencies (mbstring)
```

Or run without Composer: the minimal PSR-4 autoloader (`src/autoload.php`) maps `IThink\AgiPhp\*` → `src/`.

## CLI Usage

```bash
# Run one tick with lemmas
php bin/ithink.php tick --goal "Почему не рендерится 3D?" \
  --criterion "найдена причина и предложено исправление" \
  --lemmas '[{"id":"L-1","formulation":"OpenGL контекст не создаётся","type":"O","source":"log.txt"}]'

# Run a structured civilian transportation optimization through Engine
php bin/ithink.php tick --goal "Распределить запас между пунктами обслуживания" \
  --operations-research '{"operation":"transportation","supply":{"Plant-A":4},"demand":{"Clinic-X":4},"routes":[{"from":"Plant-A","to":"Clinic-X","unit_cost":3}]}'

# Run a structured civilian assignment through the Hungarian algorithm
php bin/ithink.php tick --goal "Назначить работы доступным станкам" \
  --operations-research '{"operation":"assignment","agents":["CNC-1","CNC-2"],"tasks":["Part-A","Part-B","Part-C"],"costs":[[4,1,3],[2,0,5]]}'

# Run a small resource-constrained project schedule (RCPSP)
php bin/ithink.php tick --goal "Составить расписание работ при ограничении мощности станка" \
  --operations-research '{"operation":"rcpsp","tasks":{"Cut":{"duration":3,"resources":{"CNC":1}},"Mill":{"duration":2,"predecessors":["Cut"],"resources":{"CNC":1}}},"resource_capacities":{"CNC":1},"max_search_nodes":100000}'

# Run demo (3-tick sequence)
php bin/ithink.php demo

# Help
php bin/ithink.php help

# 00BC §6 vertical slice (synthetic fixture: forecast → error → diagnosis →
# candidate → holdout/regression → governance, active model unchanged without approval)
php bin/ithink.php slice
php bin/ithink.php slice --output text

# Full test suite (296 main check() assertions; AL-181 through AL-186 and AL-252/AL-256 add focused standalone harnesses wired into this runner). The suite has not yet been executed locally. The last observed 173-check GitHub Actions result predates EXP-82; CL prohibits further Actions runs without owner approval.
php tests/run.php

# Focused AL-181 protocol readiness audit checks
php tests/al181_experiment_protocol_auditor.php

# Focused AL-182 append-only experiment event ledger checks
php tests/al182_experiment_event_ledger.php

# Focused AL-252 deterministic transfer-evaluation replay checks
php tests/al252_transfer_evaluation_replay.php

# AL-252/AL-254 focused harness (29 authored AL-252/AL-254 assertions; NOT RUN)
# AL-185 packager harness (35 authored assertions; NOT RUN)
php tests/al185_research_object_packager.php

# AL-186/AL-255/AL-256 evidence, preparation and target admission harness (53 authored assertions; NOT RUN)
php tests/al186_reproducibility_evidence.php

# Focused AL-257 Ed25519 human approval record harness (11 authored assertions; NOT RUN)
php tests/al257_human_approval_record.php

# Focused AL-183 experimental lifecycle state projector checks
php tests/al183_experimental_state_projector.php

# Focused AL-184 artifact byte-integrity and provenance checks
php tests/al184_artifact_evidence_verifier.php
```

## File Layout (AGI_php)

```
AGI_php/
├── composer.json          # PSR-4 manifest, php>=8.1, ext-mbstring
├── composer.lock          # generated by composer install
├── src/
│   ├── autoload.php       # minimal PSR-4 autoloader
│   ├── HumanApprovalRecord.php # AL-257 Ed25519 human decision verifier and AL-182 event recorder
│   ├── Primitive.php      # enum Primitive: 15+8
│   ├── Lemma.php          # Lemma + enums LemmaType, LemmaLayer (3 layers)
│   ├── GoalStack.php      # GoalRecord (7 fields) + hierarchical GoalStack
│   ├── Workspace.php      # WsItem (score 0..2) + Workspace: active/deferred/broadcast; cap 5; chunking
│   ├── TickCard.php       # 23-field tick card + extension fields; enums OutcomeType/PredictionStatus/ConfidenceValue
│   ├── PredictiveLoop.php # Prediction + PredictiveLoop P1–P7, observe+compare+error+patch+escalate
│   ├── Router.php         # ProcessorId registry + Router R1–R5 + ActionSelector Go/NoGo/RPE/explore-exploit
│   ├── ProcessorExecution.php # explicit ProcessorHandler contract, ProcessorRegistry allow-list and ProcessorDispatcher (NOT_REGISTERED/COMPLETED/FAILED)
│   ├── InterpretHandler.php # first built-in Interpret stage-3 handler; conservative structured annotations and unresolved-field reporting
│   ├── OperationsResearch.php # deterministic civilian transportation min-cost flow, M/M/1 queue, classical EOQ, rectangular assignment via Hungarian algorithm, critical-path method (CPM) and bounded exact RCPSP; tests include a separate exhaustive 2×2 transportation oracle over 36 deterministic models and CPM cases, 24 independent exhaustive 3×4 assignment-oracle fixtures, a small independent time-indexed RCPSP oracle and interval-release regressions (not yet executed on this HEAD)
│   ├── OperationsResearchHandler.php # explicit Engine adapter; result is not a decision, memory write or authorized action
│   ├── ConfidenceAssessor.php # 63 Phase A–E (qualitative, no fake probability)
│   ├── ConflictAnalyzer.php # 103 Phases A–G (MCS, source localization, explanations)
│   ├── Contracts.php        # 74 typed operation contracts + G74-E01..E09 checker
│   ├── Provenance.php       # 75 multi-parent transformation lineage, stable source identity, checksum compatibility (G75-E01..E12)
│   ├── LineageGraph.php     # AL-195-A41 typed DAG, common ancestors, dependency components, canonical snapshot hashes
│   ├── Al030ProvenanceProjection.php # AL-030 normalized graph projection; partial/gap-safe, no evidence acceptance
│   ├── Al030EnvelopeProjectionNormalizer.php # strict v2 envelope projection DTO; preserves versions, digests, causal/policy metadata and gaps
│   ├── ForecastLedger.php   # 85 immutable Forecast Records, NON_COMPARABLE, calibration
│   ├── PredictionErrorDiagnosis.php # 86 cause classes A–K, NOT_IDENTIFIABLE equivalence sets
│   ├── TimeAlignment.php    # 106 clock domains, intervals, partial order, cycle conflicts
│   ├── WorldState.php       # 108 WSR/knowledge statuses + GovernanceGate + WorldStateStore
│   ├── BudgetAllocator.php  # 109 work items, protected reserves, aging, DEFER/STARVED
│   ├── Coordinator.php      # 110 parallel workspace, proposals, commit coordinator, idempotency
│   ├── Observability.php    # 111 process trace + self-audit (incomplete trace ≠ PASS)
│   ├── CapabilityRegistry.php # 112 capability claims, competence boundaries, snapshots
│   ├── TransitionPredictor.php # 128 transition branches A–G, no-op baseline, disagreement kept
│   ├── PredictionErrorLearner.php # 129 phases A–F, candidates, holdout/regression vetoes, NO self-admission
│   ├── EpisodeLinking.php       # AL-107 episode linking (continuity statuses, bridge hypotheses)
│   ├── Al178MemoryConsolidator.php # AL-178 deterministic typed-feature recurrence candidates; no admission, no canonical memory mutation
│   ├── Al179ConceptGraphBuilder.php # AL-179 typed concept graph validation/projections; no semantic inference or canonical mutation
│   ├── Al180AnalogyEvaluator.php # AL-180 explicit graph mapping evaluation; unverified transfer candidates only
│   ├── Al181ExperimentProtocolAuditor.php # AL-181 preregistered experiment protocol readiness audit; no execution
│   ├── ExperimentEventLedger.php # AL-182 SQLite append-only, hash-chained experimental event history
│   ├── TransferEvaluationReplay.php # AL-252 read-only AL-182/AL-183/AL-250 transfer evaluation replay
│   ├── TransferEvaluationEvidenceBinder.php # AL-254 binds AL-252 report to AL-185 package and AL-186 evidence
│   ├── IndependentReplayPreparation.php # AL-255 validates original evidence and seals a pre-execution replay request
│   ├── ReplayNodeAdmissionGate.php # AL-256 verifies target node compatibility/independence; human review only, no execution
│   ├── ExperimentalStateProjector.php # AL-183 deterministic replay and lifecycle transition validator
│   ├── ArtifactStoreResolver.php # confined local artifact-store:// locator resolver
│   ├── ArtifactEvidenceVerifier.php # AL-184 streaming SHA-256/length and lineage audit
│   ├── AgencyAttribution.php    # AL-113 agency attribution (match/contribution verdicts, role vector)
│   ├── Intentions.php           # AL-114 intentions (trigger → registered → active → monitoring)
│   ├── ScenarioBranches.php     # AL-115 scenario branches (portfolio, evaluation, pruning)
│   ├── NoveltyGovernance.php    # AL-116 novelty governance (evidence bundle, counterexamples)
│   ├── SymbolGrounding.php      # AL-117 symbol grounding (symbol/concept/sense records, semantic tests)
│   ├── RelationNetwork.php      # AL-118 relation networks (predicates, claims, inference rules)
│   ├── InductiveRuleDiscovery.php # AL-119 inductive rule discovery (goal types, candidate statuses)
│   ├── MetaRuleManager.php      # AL-120 meta rules (meta-induction tasks, pattern induction)
│   ├── RepresentationDiscovery.php # AL-121 representation discovery (candidate representations, maturity)
│   ├── ThinkingOperators.php    # AL-122 thinking operators (operator contracts, equivalence search)
│   ├── EstimandCompiler.php     # AL-123 estimand compilation (identification, decision relevance)
│   ├── SkillLifecycle.php       # AL-124 skill lifecycle (S0→S5 states, shadow mode, governance-gated activation)
│   ├── WorldModelSufficiency.php # AL-125 world-model sufficiency (knowledge statuses, attributes, applicability scope)
│   ├── SpatiotemporalModel.php  # AL-126 spatiotemporal model (frame ID + units, transform direction A←B)
│   ├── AffordanceModel.php      # AL-127 affordance modeling and validation (14 components, no self-admission)
│   ├── Batch2Slice.php         # Batch-2 placeholder report; hard-coded fixture values, NOT an AL-107..127 orchestrator
│   ├── DiscrepancyDiagnosis.php # AL-130 structured discrepancy diagnosis (fault hypothesis matrix)
│   ├── InformationReachability.php # AL-105 information reachability / observability boundary map
│   ├── NonObservation.php    # AL-104 non-observation / justified absence audit
│   ├── LocalSystemObjective.php # AL-102 local system objective alignment audit
│   ├── UnplannedConsequences.php # AL-101 unplanned consequence discovery & verification
│   └── VerticalSlice.php        # 00BC §6 vertical slice fixture orchestrating all of the above on one tick
│   └── Memory/
│       ├── EpisodicBuffer.php   # fast episodic per-tick buffer
│       └── StructuredStore.php  # slow structured/semantic rule store
│   └── Engine.php         # orchestrates all 13 phases; one episode per tick
├── bin/
│   └── ithink.php         # CLI entry point
├── data/                  # optional data directory
├── tests/                # test suite (PHPUnit optional)
└── examples/             # demo scripts / usage examples
```

## Normative References (core recipes)

| Recipe | Source |
|--------|--------|
| 00 | `docs/human-thought-algorithms/00_MVP_CYCLE.md` |
| 01 | `docs/human-thought-algorithms/01_INPUT_AND_LEMMAS.md` |
| 03 | `docs/human-thought-algorithms/03_REASONING_PIPELINE.md` |
| 04 | `docs/human-thought-algorithms/04_DECISION_AND_OUTPUT.md` |
| 07 | `docs/human-thought-algorithms/07_ALTERNATIVE_MODELS_AND_COUNTEREXAMPLES.md` |
| 09 | `docs/human-thought-algorithms/09_WORKING_MEMORY_AND_COGNITIVE_LOAD.md` |
| 11 | `docs/human-thought-algorithms/11_PREDICTIVE_LOOP.md` |
| 12 | `docs/human-thought-algorithms/12_WORKSPACE_BROADCAST.md` |
| 13 | `docs/human-thought-algorithms/13_MODULAR_ROUTING_AND_ACTION_SELECTION.md` |
| 14 | `docs/human-thought-algorithms/14_COMPLEMENTARY_MEMORY_AND_LEARNING.md` |
| 63 | `docs/human-thought-algorithms/63_METACOGNITIVE_EVALUATION_AND_CONFIDENCE_CONTROL.md` |
| 103 | `docs/human-thought-algorithms/103_CONTRADICTION_DIAGNOSIS_AND_EPISTEMIC_SOURCE_LOCALIZATION.md` |
| 15 | `docs/human-thought-algorithms/15_UNIFIED_COGNITIVE_CYCLE.md` |
| 74 | `docs/human-thought-algorithms/74_TYPED_OPERATION_CONTRACTS_AND_INTERFACE_COMPATIBILITY.md` |
| 75 | `docs/human-thought-algorithms/75_INFORMATION_TRANSFORMATION_AND_LOSS_PROVENANCE.md` |
| 85 | `docs/human-thought-algorithms/85_ACTION_CONSEQUENCE_FORECAST_AND_HORIZON_CALIBRATION.md` |
| 86 | `docs/human-thought-algorithms/86_CAUSAL_PREDICTION_ERROR_DECOMPOSITION_AND_DIAGNOSIS.md` |
| 106 | `docs/human-thought-algorithms/106_ASYNCHRONOUS_TIME_ALIGNMENT_AND_EVENT_ORDER_RECONSTRUCTION.md` |
| 108 | `docs/human-thought-algorithms/108_PERSISTENT_WORLD_STATE_MODEL_AND_CONTINUOUS_STATE_FORECASTING.md` |
| 109 | `docs/human-thought-algorithms/109_ADAPTIVE_ATTENTION_AND_COMPUTE_BUDGET_ALLOCATION.md` |
| 110 | `docs/human-thought-algorithms/110_GLOBAL_COGNITIVE_COORDINATION_AND_PARALLEL_WORKSPACE.md` |
| 111 | `docs/human-thought-algorithms/111_METACOGNITIVE_PROCESS_OBSERVABILITY_AND_SELF_AUDIT.md` |
| 112 | `docs/human-thought-algorithms/112_SELF_MODEL_CAPABILITY_REGISTRY_AND_SYSTEM_BOUNDARIES.md` |
| 128 | `docs/human-thought-algorithms/128_ACTION_CONSEQUENCE_PREDICTION_AND_WORLD_STATE_TRANSITIONS.md` |
| 129 | `docs/human-thought-algorithms/129_PREDICTION_ERROR_DRIVEN_MODEL_LEARNING_AND_VALIDATION.md` |
| 00BC | `docs/architecture/00BC_COGNITIVE_ALGORITHM_INTEGRATION_AUDIT_2026-12-16.md` (§6 vertical slice, §6.4 failures, §6.5 criteria) |
| 00BB | `docs/architecture/00BB_AGI_RUNTIME_MODULE_MAP.md` §§23–48 (AL-106…129 registrations) |

## 2026-12-16 Extension — Traceability Matrix (vertical slice)

Implemented in PHP this batch (each preserves its recipe's phases, statuses, errors
and stop/refusal paths; see class docblocks for per-invariant mapping):

| Recipe | PHP module | Key preserved semantics |
|---|---|---|
| 74 Contracts | `Contracts.php` | UNKNOWN≠COMPATIBLE; unit/uncertainty/provenance/authority blocks (G74-E01…E09) |
| 75 Provenance | `Provenance.php` | immutable sources, loss register, EVIDENCE_INCOMPLETE, NEEDS_REVIEW downstream |
| 85 Forecast | `ForecastLedger.php` | pre-registered immutable forecasts; RETROSPECTIVE_ONLY; NON_COMPARABLE; CENSORED≠0; calibration INSUFFICIENT_SAMPLE |
| 86 Diagnosis | `PredictionErrorDiagnosis.php` | cause classes A–K; NOT_IDENTIFIABLE equivalence sets; measurement→AL-74/75 routing |
| 106 Time | `TimeAlignment.php` | kind-separated timestamps; intervals; CONCURRENT_OR_UNRESOLVED; cycle conflicts preserved |
| 108 World | `WorldState.php` | 11 knowledge statuses; candidate→shadow→governance→publish; active unchanged while PENDING |
| 109 Budget | `BudgetAllocator.php` | protected reserves; MVC≠VOI; aging/starvation; UNKNOWN stays UNKNOWN; DEFERRED keeps content |
| 110 Coordination | `Coordinator.php` | only Commit Coordinator writes authoritative state; idempotent redelivery; stale≠silent commit; arbitration≠voting |
| 111 Observability | `Observability.php` | immutable trace; incomplete trace AUDIT_INCOMPLETE; skipped checks NOT_EVALUATED, never PASS |
| 112 Capability | `CapabilityRegistry.php` | 11 claim statuses (non-linear); boundary kinds cannot/unauthorised/unconnected/untested/unknown kept distinct |
| 128 Transitions | `TransitionPredictor.php` | branches A–G; no-op baseline; disagreement never averaged; blocked affordance ⇒ INVALID |
| 129 Learning | `PredictionErrorLearner.php` | phases A–F; holdout disjointness enforced; regression veto; Evidence Bundle → governance; **no self-admission** |
| 107 Episode Linking | `EpisodeLinking.php` | continuity statuses, bridge hypotheses, provenance audit, time sync (AL-106 owned) |
| 113 Agency Attribution | `AgencyAttribution.php` | match/contribution verdicts, role vector, authority, level hierarchy |
| 114 Intentions | `Intentions.php` | trigger → registered → active → monitoring → done/suspended; deadline enforcement |
| 115 Scenario Branches | `ScenarioBranches.php` | branch types, evaluation, pruning, portfolio conflict resolution |
| 116 Novelty Governance | `NoveltyGovernance.php` | phases A–G; evidence bundle, counterexamples, governance gate, no self-admission |
| 117 Symbol Grounding | `SymbolGrounding.php` | symbol/concept/sense records, semantic tests, change proposals, CONFLICTED status |
| 118 Relation Networks | `RelationNetwork.php` | predicates, claims, inference rules, proof traces, conflict records |
| 119 Inductive Rule Discovery | `InductiveRuleDiscovery.php` | goal types, candidate statuses, stop conditions, phase A–H, investigation log |
| 120 Meta Rules | `MetaRuleManager.php` | meta-induction tasks, pattern candidates, projectability, governance proposals |
| 121 Representation Discovery | `RepresentationDiscovery.php` | candidate sets, maturity guard, scope/conflict/provenance, NOT_REQUIRED participants |
| 122 Thinking Operators | `ThinkingOperators.php` | operator contracts, candidates, equivalence search, stop conditions |
| 123 Estimand Compilation | `EstimandCompiler.php` | identification/estimability, decision-relevant, refutation rules, handoffs |
| 124 Skill Lifecycle | `SkillLifecycle.php` | S0→S5 states, shadow mode, governance-gated activation, rollback trace |
| 125 World Model Sufficiency | `WorldModelSufficiency.php` | knowledge statuses, attributes, applicability scope, verdict/obligation flags |
| 126 Spatiotemporal Model | `SpatiotemporalModel.php` | frame ID + units, transform direction, interpolation≠observation, loop closure residuals |
| 127 Affordance Model | `AffordanceModel.php` | agent/embodiment/tool/environment, 14 components, 9 statuses, envelope, no self-admission |
| AL-139 Self-Model, Metacognitive Monitoring & Competence Control | `SystemIdentity.php`, `ComponentLifecycleTracker.php`, `CapabilityContractChecker.php`, `CompetenceRegistry.php`, `RuntimeSnapshotCollector.php`, `ExecutionTraceRecorder.php`, `SelfAssessmentEstimator.php`, `ResourceEnvelopeManager.php`, `ComponentLifecycleStatus.php`, `CapabilityRecordStatus.php` | Record classes implementing AL-139 L1 specification: SystemIdentity, ComponentLifecycleStatus (10 values), CapabilityRecordStatus (9 values); runtime components proposed but not yet implemented (per §14 of spec). |
| 00BC §6 | `VerticalSlice.php` + `slice` CLI | §6.1 scenario, §6.3 artifacts (unused parts explicit `NOT_REQUIRED`), §6.5 criteria checked |

Specified in the repository, **not yet implemented in PHP** (declared scope boundary;
normative texts remain untouched in `docs/`, per `ITHINK_NO_SIMPLIFICATION = TRUE`):

- AL-130…158 (00BB §§49–77): structured discrepancy diagnosis, hypothesis synthesis/
  falsification, concept discovery, meta-abstraction, computational principles, autonomous
  research tasks, multilevel causal world model, spatiotemporal model, observer model,
  self-model monitoring, memory architecture, attention/WM, goals/planning, decisions,
  causal explanation chains, fault localisation/recovery, pattern induction, compositional
  synthesis, semantic IR, hierarchical abstraction, counterfactuals, experience learning,
  semantic memory, semantic query planning, falsification, causal reasoning, invariant
  discovery, compositional concepts, relational operator induction.
- Recipes 16–62, 64–102, 104–105 remain L1-specified only in this PHP core except where
  already consumed (63, 103, 86-routing targets); Engine tick behaviour is unchanged.

### Batch-2 fixture implementation status

`Batch2Slice::run()` currently returns a hard-coded synthetic report. It does not instantiate or execute the AL-107…127 component classes, does not call `Engine::runTick()`, and does not derive its reported values from runtime evidence. The Batch-2 checks in `tests/run.php` validate the shape and selected literal values of this report; they are not integration tests of the AL-107…127 chain. The CLI command `slice2` must therefore be treated as a placeholder demonstration, not as evidence that the full Batch-2 chain is integrated or executable.

## Philosophy

- **Deterministic**: every tick produces the same output for the same input (no hidden RNG, no silent state changes).
- **Traceable**: every field on the tick card has a documented source; every processor is registered in the Router.
- **No fake numeric calibration**: confidence is qualitative (high/medium/low) with explicit basis; numeric probability is never faked (63 invariant 8/27).
- **Explosion forbidden**: from P and not-P, arbitrary Q is never derived (103 invariant 4).
- **Learned lessons are candidates only**: structured-store rules enter as `status: candidate`; verified only by external check.

## Known L1 Limitations

- No C++ MirEngine integration (CBridge not wired in this core).
- No OpenGL / Metal renderer (standalone cognitive core only).
- No real text extraction (01 lemma extraction consumed as input).
- No comparable-task history for competence calibration (63 records UNKNOWN).
- No Brier / drift tracking (requires historical data store).
- Confidence → control recommendation only; authority and safety checked externally.
- Conflict analysis marks conclusions provisional/contested; never deletes or auto-revises.
- Vertical slice is a *synthetic* fixture (labelled): zero holdout error confirms
  implementation/spec agreement for that fixture only (00BC §11). No physical measurement,
  independent replication, cross-device conformance, or EXP execution is claimed; L1 status
  is not raised by passing unit tests (00BC §6.5.11). AL-129 never admits its own candidates —
  publication requires `GovernanceGate` with external approver + approval reference.
- AL-130…158 are registered above as specified-not-implemented; they are not silently absent —
  same rule as `NOT_REQUIRED` participants in the slice trace.

## License

MIT (see composer.json).

## Durable SQL Memory Core v1

The CLI initializes a local SQLite database at `var/memory/ithink.sqlite` and passes a SQL-backed `MemoryRepository` into `Engine`. The database is outside Git. The first CLI run imports the legacy rules and episodes JSON package only when the SQL memory has no records or episodes. Subsequent runtime knowledge reads/writes use SQL.

- Schema: `../database/schema/001_memory_core.sql`
- Infrastructure-only connection config: `config/memory.php`
- Database bootstrap: `src/Memory/MemoryDatabase.php`
- Knowledge repository: `src/Memory/MemoryRepository.php`
- Legacy seed importer: `src/Memory/MemoryBootstrap.php`
- Explicit initialization: `php bin/memory-init.php`
- Migration 009: `../database/schema/009_experiment_event_ledger.sql` — append-only experiment event history and local hash-chain integrity

The Engine's episodic buffer and structured rule store use SQL when a repository is injected. Tests or isolated callers that instantiate `Engine` without a repository retain the in-memory adapter. This is a deliberate dependency-injection boundary, not a second production knowledge store.


## Experimental event history (AL-182)

Migration 009 is installed by `MemoryDatabase::installSchema()`. `ExperimentEventLedger` records experiment registration, protocol/version references, authorization records, actions, deviations, explicit deviation assessments, observations, measurements, artifact digests, corrections, analysis and review requests. Event rows are append-only in SQLite; the current head is a compare-and-swap index. Corrections are new events and never rewrite old event payloads.

```php
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\ExperimentEventLedger;

$pdo = MemoryDatabase::connectFromConfig();
$database = new MemoryDatabase($pdo);
$database->installSchema();
$ledger = new ExperimentEventLedger($pdo);

$created = $ledger->createExperiment(
    'EXP-001', '2026-12-22T10:00:00Z', 'researcher-1',
    'Register approved protocol run.',
    ['id' => 'H-001', 'version' => '3'],
    ['id' => 'P-001', 'version' => '1'],
    'EV-001'
);

$integrity = $ledger->verifyIntegrity('EXP-001');
```

A successful local integrity check is not proof of authenticity, scientific validity, or protection against a privileged database administrator. L1 does not execute experiments, authorize actions, verify physical instruments, or promote hypotheses. See [AL-182](../docs/human-thought-algorithms/182_APPEND_ONLY_EXPERIMENTAL_EVENT_HISTORY_AND_EVIDENCE_LINEAGE.md), [Research 10](../docs/sources/10_EXPERIMENTAL_DATA_PROVENANCE_EVENT_SOURCING_AND_INTEGRITY.md) and [EXP-114](../docs/experiments/114_AL182_EXPERIMENT_EVENT_LEDGER_VALIDATION_PLAN.md).

## Experimental lifecycle state projection (AL-183)

`ExperimentalStateProjector::project($events)` replays AL-182 event objects in sequence order and validates protocol freeze, run-scoped external authorization records, isolated run lifecycles, acquisition boundaries, mandatory deviation assessment before run completion, analysis/result prerequisites, hypothesis review and dependency-recheck ordering, and correction references. It returns a versioned state projection with structured violations and timestamp warnings. Invalid transitions do not update the projected lifecycle state.

The projector does not verify the AL-182 hash chain itself. Call `ExperimentEventLedger::verifyIntegrity()` before `loadEvents()` and projection. It does not grant authorization, execute equipment, verify the real-world signer, or promote hypotheses. See [AL-183](../docs/human-thought-algorithms/183_EXPERIMENTAL_LIFECYCLE_STATE_MACHINE_AND_EVENT_SEQUENCE_VALIDATION.md), [Research 11](../docs/sources/11_PROVENANCE_CONSTRAINTS_EVENT_ORDERING_AND_WORKFLOW_STATE_MACHINES.md), and [EXP-115](../docs/experiments/115_AL183_EXPERIMENTAL_STATE_MACHINE_VALIDATION_PLAN.md).

```php
use IThink\AgiPhp\ExperimentalStateProjector;

$integrity = $ledger->verifyIntegrity('EXP-001');
if ($integrity['status'] !== 'AL182_INTEGRITY_VERIFIED_LOCAL') {
    throw new RuntimeException('Experiment event history integrity check failed.');
}
$history = $ledger->loadEvents('EXP-001');
$projection = (new ExperimentalStateProjector())->project($history['events'], $integrity['head_hash']);
```

A state-valid report means only that the supplied sequence satisfies the implemented AL-183 transition rules. It does not prove that the external authorization is authentic or that a physical experiment occurred.

## Experimental artifact evidence verification (AL-184)

AL-184 checks the actual bytes behind artifact refs recorded in AL-182. Configure an explicit local artifact root; a locator such as `artifact-store://experiment/raw/run-01.bin` resolves only below that root. HTTP(S), `file://`, arbitrary absolute paths and path traversal are not followed.

`ArtifactEvidenceVerifier` streams each file through SHA-256, compares the measured byte count and digest with the append-only artifact reference, and checks declared provenance. Raw acquisition records should include versioned equipment, calibration and acquisition software references, capture method and operator. Derived artifacts with role prefix `DERIVED_` require source artifact IDs, versioned software/workflow references, a parameter digest and the event ID that registered the output. The verifier reuses the existing typed `LineageGraph` (AL-195-A41) for ancestry and cycle checks.

```php
use IThink\AgiPhp\ArtifactStoreResolver;
use IThink\AgiPhp\ArtifactEvidenceVerifier;

$integrity = $ledger->verifyIntegrity('EXP-001');
if ($integrity['status'] !== 'AL182_INTEGRITY_VERIFIED_LOCAL') {
    throw new RuntimeException('Experiment event history integrity check failed.');
}
$history = $ledger->loadEvents('EXP-001');
$projection = (new ExperimentalStateProjector())->project($history['events'], $integrity['head_hash']);
$report = (new ArtifactEvidenceVerifier(
    new ArtifactStoreResolver('/srv/ithink/artifact-store')
))->verify($history['events'], $integrity['head_hash']);
```

Overall statuses are `AL184_BYTE_INTEGRITY_VERIFIED`, `AL184_INCOMPLETE` and `AL184_FAILED`. The report also separates `byte_integrity_status` from `lineage.status`: a file can have VERIFIED bytes while its capture provenance remains INCOMPLETE. Missing files or incomplete provenance never become overall PASS; hash/length mismatches and unsafe locators fail. Byte integrity does not authenticate the recorder, prove that a sensor made the measurement, validate calibration, establish scientific validity or prove independent reproducibility. The verifier does not fetch remote URLs, execute workflows, mutate events or build a BagIt/RO-Crate archive.

See [AL-184](../docs/human-thought-algorithms/184_ARTIFACT_BYTE_INTEGRITY_AND_PROVENANCE_VERIFICATION.md), [Research 12](../docs/sources/12_ARTIFACT_FIXITY_RESEARCH_OBJECT_PACKAGING_AND_PROVENANCE.md) and [EXP-116](../docs/experiments/116_AL184_ARTIFACT_EVIDENCE_VALIDATION_PLAN.md). The focused test harness has been added but has not been executed locally.

## Portable research object packaging (AL-185)

AL-185 builds a directory-based BagIt 1.0 package containing an Attached RO-Crate 1.2 metadata document. It requires a verified AL-182 event-log head, a valid AL-183 lifecycle projection, and an AL-184 artifact report pinned to the same head. Only artifacts whose AL-184 byte status is `BYTE_INTEGRITY_VERIFIED` are copied. Source bytes are streamed again while copying and checked against the event reference; changed or mismatching sources abort publication.

The package contains:
- original AL-182 event history;
- AL-183 lifecycle projection;
- AL-184 artifact evidence report;
- package completeness report;
- verified artifact bytes under `data/artifacts/`;
- SHA-256 and SHA-512 payload manifests;
- SHA-256 tag manifest;
- RO-Crate 1.2 JSON-LD metadata describing every payload file.

An AL-184 incomplete report may produce an explicitly `INCOMPLETE` research object; unverified files are omitted and listed. An AL-184 hard failure blocks packaging. Protocol/hypothesis documents and software, workflow, calibration or environment dependencies are embedded only when registered as AL-182 artifact refs; otherwise their references remain visible but are not dereferenced. A valid BagIt container is not proof of scientific validity, measurement authenticity, package authenticity or independent reproducibility. The implementation does not execute workflows, fetch remote resources, sign packages or create ZIP/TAR archives.

```php
use IThink\AgiPhp\ArtifactStoreResolver;
use IThink\AgiPhp\ArtifactEvidenceVerifier;
use IThink\AgiPhp\ExperimentalStateProjector;
use IThink\AgiPhp\ResearchObjectPackager;

$integrity = $ledger->verifyIntegrity('EXP-001');
if ($integrity['status'] !== 'AL182_INTEGRITY_VERIFIED_LOCAL') {
    throw new \RuntimeException('AL-182 event history is not verified.');
}
$history = $ledger->loadEvents('EXP-001');
$projection = (new ExperimentalStateProjector())->project(
    $history['events'],
    $integrity['head_hash']
);
$artifactResolver = new ArtifactStoreResolver('/srv/ithink/artifact-store');
$artifactReport = (new ArtifactEvidenceVerifier($artifactResolver))
    ->verify($history['events'], $integrity['head_hash']);

$package = (new ResearchObjectPackager($artifactResolver))->build(
    $history['events'],
    $integrity,
    $projection,
    $artifactReport,
    '/srv/ithink/packages',
    'EXP-001-v1'
);
```

Standalone package verification:
`ResearchObjectPackager::verifyPackage('/srv/ithink/packages/EXP-001-v1')`. It rechecks the exported AL-182 hash chain against the package head, then checks AL-183/AL-184 cross-links and BagIt/RO-Crate payload coverage without SQLite.

See [AL-185](../docs/human-thought-algorithms/185_PORTABLE_RESEARCH_OBJECT_PACKAGING_AND_REPRODUCIBILITY_BUNDLE.md), [Research 13](../docs/sources/13_BAGIT_ROCRATE_AND_WORKFLOW_RUN_PROVENANCE.md) and [EXP-117](../docs/experiments/117_AL185_RESEARCH_OBJECT_PACKAGE_VALIDATION_PLAN.md). Focused harness: `php tests/al185_research_object_packager.php` (35 focused assertions). It has been added but has not been executed locally.

AL-186 focused harnesses (all registered in `tests/run.php`; authored assertions have not been executed):

```bash
php tests/al186_environment_manifest.php
php tests/al186_workflow_definition.php
php tests/al186_execution_record.php
php tests/al186_replay_plan.php
php tests/al186_environment_independence.php
php tests/al186_reproduction_comparator.php
```



## Repository document memory

Full Markdown/TXT knowledge documents can be imported explicitly into SQL:
`php bin/memory-import-docs.php`
Optional relative roots can be supplied, for example:
`php bin/memory-import-docs.php docs/architecture skills`

The importer stores the complete source text in `memory_document_versions`, keeps immutable revisions and SHA-256 content hashes, records source rows, and stores document-identity extraction as unresolved evidence. It does not choose canonical document identities or automatically promote document contents into verified facts, algorithms, or skills. Import is explicit; it is not run automatically during ordinary CLI startup.


## SQL-backed algorithm operation graph and expression AST

After importing and reviewing a document section and creating an algorithm passport candidate, a source-grounded operation graph can be stored explicitly from JSON:

`php bin/memory-store-operation-graph.php graph-input.json`

The next layer stores typed expression trees against an existing graph:

`php bin/memory-store-expression-ast.php expression-set-input.json`

Migration 005 stores graph/node/edge/variable registries and immutable graph snapshots. Migration 006 stores expression node/value/operator registries, expression-set snapshots, AST nodes and ordered child edges. The expression repository checks tree topology, exact source spans, reviewed extraction state, graph variable references, operator arity and declared operand types. It does not evaluate expressions, prove semantic fidelity, perform dimensional analysis or authorize execution.

Contracts: `docs/architecture/06_SQL_ALGORITHM_OPERATION_GRAPH.md` and `docs/architecture/07_SQL_TYPED_EXPRESSION_AST.md`. Manual plans: EXP-96 and EXP-97. Both remain NOT_STARTED until local manual validation is actually performed. GitHub Actions (CL) must not be used without explicit owner approval.


## Explicit expression dependency analysis

An immutable expression-set snapshot can be analyzed in-process without mutating SQL:

```php
use IThink\AgiPhp\Analysis\ExpressionDependencyAnalyzer;
use IThink\AgiPhp\Memory\AlgorithmExpressionRepository;

$expressionRepository = new AlgorithmExpressionRepository($pdo, $memory);
$expressionSet = $expressionRepository->getExpressionSet($expressionSetId);
if ($expressionSet === null) {
    throw new RuntimeException('Expression set not found');
}
$dependencyReport = (new ExpressionDependencyAnalyzer())->analyze($expressionSet);
```

The analyzer extracts explicit variable-reference → variable-target dependencies, detects strongly connected dependency components, reports multiple writers and references without a writer in the current snapshot, and preserves expression attribution. It does not evaluate AST operators, infer assignment order, prove initialization, or authorize execution.

Contract: `docs/architecture/08_EXPRESSION_DEPENDENCY_ANALYSIS.md`. Manual validation: EXP-98, 30 scenarios, all NOT_STARTED. GitHub Actions (CL) must not be used without explicit owner approval.


## Control-flow definite-assignment analysis

A hydrated operation graph can be checked for reads that are not definitely assigned on every represented incoming control-flow path:

```php
use IThink\AgiPhp\Analysis\ControlFlowDefiniteAssignmentAnalyzer;

$graph = $graphRepository->getGraph($graphId);
if ($graph === null) {
    throw new RuntimeException('Graph not found');
}

// Effects must come from explicit, reviewed source-grounded mappings.
// Variable IDs use the exact scope/key encoding: strlen(scope) . ':' . scope . ':' . key.
$effects = [
    'read-temperature' => ['reads' => ['5:plant:temp'], 'writes' => []],
    'set-target' => ['reads' => [], 'writes' => ['5:plant:target']],
];

// Confirm these edge keys have CONTROL or EXCEPTION domains in the active SQL registry.
$controlTypes = ['sequential', 'true', 'false', 'loop_body', 'loop_exit', 'branch', 'exception'];
$report = (new ControlFlowDefiniteAssignmentAnalyzer())->analyze($graph, $effects, $controlTypes);
```

Contract: `docs/architecture/09_CONTROL_FLOW_DEFINITE_ASSIGNMENT.md`. Manual validation: EXP-99, 35 scenarios, all NOT_STARTED. The analyzer uses only explicitly supplied node effects and selected control/exception edges; it does not infer effects, evaluate branch predicates, or execute graph nodes. The current graph hydration cannot distinguish absent initial value from explicit JSON null, so only non-null initial values count as definitely assigned. GitHub Actions (CL) must not be used without explicit owner approval.


## Bounded symbolic path exploration

The operation graph can be explored under explicitly reviewed Boolean edge predicates:

```php
use IThink\AgiPhp\Analysis\SymbolicPathAnalyzer;

$graph = $graphRepository->getGraph($graphId);
if ($graph === null) {
    throw new RuntimeException('Graph not found');
}
$edgePredicates = [
    // Replace illustrative edge keys with actual verified graph edge keys.
    'edge-true' => [['atom' => 'sensor_ready', 'polarity' => true, 'source' => 'verified-source-span']],
    'edge-false' => [['atom' => 'sensor_ready', 'polarity' => false, 'source' => 'verified-source-span']],
];
$report = (new SymbolicPathAnalyzer())->analyze(
    $graph,
    $edgePredicates,
    ['sequential', 'true', 'false', 'loop_body', 'loop_exit', 'exception'],
    500,
    128
);
```

Contract: `docs/architecture/10_SYMBOLIC_PATH_EXPLORATION.md`. Manual validation: EXP-100, 32 scenarios, all NOT_STARTED. This is bounded enumeration with same-atom/opposite-polarity contradiction detection only. A path without a detected contradiction is not proven feasible. Loops are cut, and path/depth caps produce explicit incomplete results. GitHub Actions (CL) must not be used without explicit owner approval.


## Bounded propositional logic analysis

The analysis layer can normalize and exhaustively evaluate explicitly supplied Boolean AST formulas, within a declared atom limit:

```php
use IThink\AgiPhp\Analysis\PropositionalLogicAnalyzer;

$formulas = [
    ['id' => 'F-ready', 'formula' => ['op' => 'atom', 'name' => 'sensor_ready']],
    ['id' => 'F-start', 'formula' => [
        'op' => 'implies',
        'left' => ['op' => 'atom', 'name' => 'sensor_ready'],
        'right' => ['op' => 'atom', 'name' => 'power_available'],
    ]],
];
$report = (new PropositionalLogicAnalyzer())->analyze($formulas, 12);
```

Contract: `docs/architecture/11_PROPOSITIONAL_LOGIC_ANALYSIS.md`. Manual validation: EXP-101, 32 scenarios, all NOT_STARTED. The truth table is exact for the supplied propositional model only; exceeding the atom limit withholds all logical conclusions. This does not establish that source predicates were translated correctly and does not execute source code. GitHub Actions (CL) must not be used without explicit owner approval.


## Evidence-grounded forward inference

The inference engine derives signed Boolean facts only from admitted evidence-backed facts and evidence-backed rules:

```php
use IThink\AgiPhp\Analysis\EvidenceGroundedInferenceEngine;

$evidence = [
    ['id' => 'SRC-1', 'status' => 'VERIFIED', 'source_type' => 'manual', 'source_ref' => 'procedure-A', 'locator' => 'section-2'],
    ['id' => 'SRC-2', 'status' => 'VERIFIED', 'source_type' => 'manual', 'source_ref' => 'rulebook-B', 'locator' => 'rule-7'],
];
$facts = [
    ['id' => 'FACT-1', 'atom' => 'sensor_ready', 'polarity' => true, 'evidence_ids' => ['SRC-1']],
];
$rules = [
    [
        'id' => 'RULE-1',
        'premises' => [['atom' => 'sensor_ready', 'polarity' => true]],
        'conclusion' => ['atom' => 'system_permitted', 'polarity' => true],
        'evidence_ids' => ['SRC-2'],
    ],
];
$report = (new EvidenceGroundedInferenceEngine())->infer($facts, $rules, $evidence);
```

Contract: `docs/architecture/12_EVIDENCE_GROUNDED_INFERENCE.md`. Manual validation: EXP-102, 37 scenarios, all NOT_STARTED. The caller's VERIFIED status is an upstream review assertion, not a source-authentication result. Conflicts remain unresolved, missing facts never imply negation, and bounds are explicit. GitHub Actions (CL) must not be used without explicit owner approval.


## Competing-hypothesis evidence matrix (AL-AR04-231)

The bounded matrix analyzer compares reviewer-coded evidence against a set of explicit alternative hypotheses. It preserves missing cells, unknown relations, contradictory evidence, coder disagreement and declared source-dependence groups. It does not choose a winning hypothesis or calculate unsupported probabilities.

```php
use IThink\AgiPhp\Analysis\CompetingHypothesisMatrixAnalyzer;

$hypotheses = [
    [
        'id' => 'H-A', 'version' => '1',
        'statement' => 'Mechanism A explains the observation',
        'scope' => ['system' => 'test-rig-1'],
        'predictions' => ['signal rises under condition X'],
        'falsifiers' => ['signal remains unchanged under condition X'],
        'assumptions' => ['sensor calibration is valid'],
    ],
    [
        'id' => 'H-B', 'version' => '1',
        'statement' => 'Measurement drift explains the observation',
        'scope' => ['system' => 'test-rig-1'],
        'predictions' => ['reference channel drifts with temperature'],
        'falsifiers' => ['reference channel remains stable'],
        'assumptions' => [],
    ],
];
$evidence = [
    [
        'id' => 'E-1', 'description' => 'Reference channel measurement',
        'review_status' => 'VERIFIED', 'observation_state' => 'OBSERVED',
        'source_ref' => 'dataset:run-17',
        'source_independence_group' => 'dataset:run-17',
    ],
];
$relations = [
    [
        'id' => 'R-1', 'hypothesis_id' => 'H-A', 'evidence_id' => 'E-1',
        'relation' => 'INCONSISTENT', 'diagnosticity' => 'HIGH',
        'rationale' => 'The observation conflicts with the preregistered prediction.',
        'coder_id' => 'reviewer-1',
    ],
    [
        'id' => 'R-2', 'hypothesis_id' => 'H-B', 'evidence_id' => 'E-1',
        'relation' => 'CONSISTENT', 'diagnosticity' => 'HIGH',
        'rationale' => 'The observation matches the preregistered prediction.',
        'coder_id' => 'reviewer-1',
    ],
];
$report = (new CompetingHypothesisMatrixAnalyzer())->analyze($hypotheses, $evidence, $relations);
```

Contract: `docs/architecture/13_COMPETING_HYPOTHESIS_EVIDENCE_MATRIX.md`. Manual validation: EXP-103, 41 scenarios, all NOT_STARTED. The analyzer is a pure bounded analysis component: persistence, immutable revision history and evidence review remain separate responsibilities. GitHub Actions (CL) must not be used without explicit owner approval.


## Persistent hypothesis and evidence memory (ALG-LOGIC-004)

The existing SQL memory bootstrap now installs migration `007_hypothesis_evidence_memory.sql`. The typed repository stores immutable hypothesis versions, evidence records, reviewer links, complete ACH matrix snapshots and append-only audit events in the same SQLite memory database.

```php
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\HypothesisMemoryRepository;

$pdo = MemoryDatabase::connectFromConfig();
$database = new MemoryDatabase($pdo);
$database->installSchema();

$hypothesisMemory = new HypothesisMemoryRepository($pdo);
$hypothesisMemory->registerHypothesis([
    'hypothesis_id' => 'H-A',
    'statement' => 'Mechanism A explains the measured change',
    'formalization' => [],
    'scope' => ['system' => 'test-rig-1'],
    'assumptions' => ['sensor calibration is valid'],
    'predictions' => ['signal rises under condition X'],
    'falsifiers' => ['signal remains unchanged under condition X'],
], 'reviewer-1', 'initial registration');

$historicalVersionOne = $hypothesisMemory->getHypothesis('H-A', 1);
```

Revisions require an expected current version; stale writes are rejected. Evidence, evidence links and matrix snapshots are immutable. The repository does not establish truth, authenticate actors or automatically promote/falsify hypotheses. Contract: `docs/architecture/14_PERSISTENT_HYPOTHESIS_EVIDENCE_MEMORY.md`; manual validation: EXP-104, 44 scenarios, all NOT_STARTED. A standalone smoke harness is available at `php tests/hypothesis_memory_repository.php` (not yet executed). GitHub Actions (CL) must not be used without explicit owner approval.


## Knowledge dependency and impact propagation (ALG-LOGIC-005)

Migration `008_knowledge_dependency_impact.sql` installs a typed cross-registry dependency graph. Each edge explicitly points from a prerequisite/source to a dependent object. Endpoints can identify exact versions of hypotheses, conclusions, algorithms, skills, decisions or external entities; the analyzer never infers edges from text.

```php
use IThink\AgiPhp\Memory\MemoryDatabase;
use IThink\AgiPhp\Memory\KnowledgeDependencyRepository;

$pdo = MemoryDatabase::connectFromConfig();
$database = new MemoryDatabase($pdo);
$database->installSchema();
$dependencies = new KnowledgeDependencyRepository($pdo);

$dependencies->addDependency([
    'dependency_id' => 'DEP-1',
    'source_kind' => 'evidence',
    'source_id' => 'E-17',
    'dependent_kind' => 'hypothesis',
    'dependent_id' => 'H-4',
    'dependent_version' => '2',
    'relation_type' => 'EVIDENCE_SUPPORTS_HYPOTHESIS',
    'provenance' => ['review_ref' => 'review-2026-17'],
], 'reviewer-1');

$impact = $dependencies->analyzeAndStoreImpact(
    'evidence',
    'E-17',
    null,
    'evidence-review:E-17:change-1',
    ['max_depth' => 32, 'max_nodes' => 1000, 'max_edges' => 5000],
    'reviewer-1',
    'upstream evidence changed; dependent knowledge requires review'
);
```

The analyzer is breadth-first, deterministic, cycle-aware and explicitly bounded. A versioned root follows only edges with the exact source version; null is not a wildcard. Truncated reports are marked INCOMPLETE. The report and its ordered provenance paths are immutable. Reachable dependents receive `RECHECK_REQUIRED` review events; no lifecycle status, truth value, algorithm availability or skill authorization is changed.

Contract: [ALG-LOGIC-005](../docs/architecture/15_KNOWLEDGE_DEPENDENCY_AND_IMPACT_PROPAGATION.md). Manual validation: [EXP-105](../docs/experiments/105_KNOWLEDGE_DEPENDENCY_IMPACT_VALIDATION_PLAN.md), 48 scenarios, all NOT_STARTED. Smoke harness: `php tests/knowledge_dependency_impact.php` (not yet executed). GitHub Actions (CL) must not be used without explicit owner approval.


## Unified mind capability runtime

The new parallel version integrates all transferred capabilities into one cognitive runtime without project-origin modules:

- `src/Brain/` organizes code by functional brain departments; see [src/Brain/README.md](src/Brain/README.md) and [docs/brain/README.md](../docs/brain/README.md).
- `bin/unified-cycle.php` and `tests/` use relative repository paths; documentation links are relative.
- `src/Brain/Brainstem/UnifiedMindRuntime.php` owns one Cognitive Identity, one versioned `UnifiedWorkingState`, one goal hierarchy and one accountability trace.
- `src/Brain/Thalamus/InternalProcedureCatalog.php` exposes 91 built-in capabilities by procedure ID/version: interpretation, quantitative analysis, essence classification, graph rings, corpus partition, candidate package validation, passive SQL snapshot scan/stage, temporal reasoning, claim consistency, knowledge inference and law matching, snapshot reasoning (question answering, explanation, comparison, analogy, reachability, transitive inference), entity ambiguity resolution, symbolic multi-turn dialogue, quantity extraction and unit dimension checks, engineering method library selection/calculation, method determinization with binding and dimensional check, section properties, helical spring, bearing life, thermal stress, buckling, fatigue, beam mode frequency, weld joint, key joint, vibration isolation, bolted joint, spur gear, Hertz contact, rolled-section profile picker, stress concentration/fatigue safety, elastic foundation beam, dense matrix, robustness sweep, dimensional tolerance chain/fit selection solvers, dimensional analysis (basic dimensional check plus full SI analysis with backward inference and domain audit), formal mathematics (propositional logic parsing/truth tables/entailment, exact rational arithmetic and symbolic polynomial normal forms with trigonometric reduction, exact rational linear algebra, formal claim verification with proved/refuted/open outcomes and prime factorisation), algebraic formula trees (parse, human/ASCII/MathML notation, step-by-step isolation and degree-two polynomial recognition), knowledge-gap question planning, task plan parsing, adaptive depth budget, memory shelf classification, value-rule evaluation, motive resolution, concept decomposition, mechanism chains, counterfactual part removal, prototype readiness, prototype slot alignment, prototype slot binding, superposition collapse, prototype mutation, epistemic calibration, self reliability, decision authority, decision revision planning, structural analogy, weakness remedies, hypothesis meta review, purpose role matching, dynamics scene simulation, abductive explanation, reflection lines, teacher self-check, hypothesis loop, counterfactual experiments, self-model, global workspace, experiment design, silhouette recognition, visual scene interpretation, exact fraction arithmetic, safe expression evaluation, creative transform, inner council review, evaluation run comparison, impasse resolution, intuition ranking, contract shape validation, memory consent policy, shape core averaging and algorithm chain validation.
- `src/Brain/Hippocampus/UnifiedMemoryGateway.php` is the only write path to shared long-term memory (`namespace unified_memory`); it stores only candidate records/checkpoints, rejects non-candidate admission, preserves idempotency and reports conflicts without overwrite.
- `src/Brain/FrontalLobe/`, `ParietalLobe/`, `TemporalLobe/`, `OccipitalLobe/`, `Hippocampus/`, `Cerebellum/`, `LimbicSystem/` hold pure capability implementations with no separate memory or identity; `OccipitalLobe/` contains explicit silhouette recognition and visual scene interpretation procedures.
- `bin/unified-cycle.php` runs a demonstration cycle (or `--request=FILE.json`).

```bash
php bin/unified-cycle.php
php tests/unified_mind_runtime.php
php tests/extended_brain_capabilities.php
php tests/structural_and_prototype_capabilities.php
php tests/calibration_and_decision_capabilities.php
php tests/analogy_weakness_review_bind_capabilities.php
php tests/planning_motive_consistency_revision_capabilities.php
php tests/perception_fraction_transform_capabilities.php
php tests/council_quality_impasse_intuition_capabilities.php
php tests/contract_consent_shapecore_chain_capabilities.php
php tests/expression_purpose_inference_dynamics_capabilities.php
php tests/abduction_reflection_teacher_hypothesis_capabilities.php
php tests/counterfactual_selfmode_workspace_design_capabilities.php
php tests/snapshot_reason_ambiguity_dialogue_capabilities.php
php tests/engineering_methods_capabilities.php
php tests/engineering_mechanics_capabilities.php
php tests/engineering_core_capabilities.php
php tests/tolerance_chain_capabilities.php
php tests/dimensions_capabilities.php
php tests/formal_mathematics_capabilities.php
php tests/formula_algebra_capabilities.php
```

Specification: [UNIFIED_BRAIN_CAPABILITY_RUNTIME.md](../docs/brain/Brainstem/UNIFIED_BRAIN_CAPABILITY_RUNTIME.md). Local validation reports: [EXP-111](../docs/brain/Brainstem/EXP-111_UNIFIED_MIND_CAPABILITY_RUNTIME_VALIDATION.md), [EXP-112](../docs/brain/FrontalLobe/EXP-112_STRUCTURAL_AND_PROTOTYPE_VALIDATION.md), [EXP-113](../docs/brain/FrontalLobe/EXP-113_CALIBRATION_AND_DECISION_VALIDATION.md), [EXP-114](../docs/brain/FrontalLobe/EXP-114_ANALOGY_WEAKNESS_META_BIND_VALIDATION.md), [EXP-115](../docs/brain/FrontalLobe/EXP-115_PLANNING_MOTIVE_CONSISTENCY_REVISION_VALIDATION.md), [EXP-116](../docs/brain/FrontalLobe/EXP-116_PERCEPTION_FRACTION_TRANSFORM_VALIDATION.md), [EXP-117](../docs/brain/FrontalLobe/EXP-117_COUNCIL_QUALITY_IMPASSE_INTUITION_VALIDATION.md), [EXP-118](../docs/brain/FrontalLobe/EXP-118_CONTRACT_CONSENT_SHAPECORE_CHAIN_VALIDATION.md), [EXP-119](../docs/brain/FrontalLobe/EXP-119_EXPRESSION_PURPOSE_INFERENCE_DYNAMICS_VALIDATION.md), [EXP-120](../docs/brain/FrontalLobe/EXP-120_ABDUCTION_REFLECTION_TEACHER_HYPOTHESIS_VALIDATION.md), [EXP-121](../docs/brain/FrontalLobe/EXP-121_COUNTERFACTUAL_SELFMODEL_WORKSPACE_DESIGN_VALIDATION.md), [EXP-122](../docs/brain/TemporalLobe/EXP-122_SNAPSHOT_REASONING_AMBIGUITY_DIALOGUE_VALIDATION.md), [EXP-123](../docs/brain/Cerebellum/EXP-123_QUANTITY_METHOD_DETERMINIZE_VALIDATION.md), [EXP-124](../docs/brain/Cerebellum/EXP-124_ENGINEERING_SOLVERS_VALIDATION.md), [EXP-125](../docs/brain/Cerebellum/EXP-125_ENGINEERING_CORE_VALIDATION.md), [EXP-126](../docs/brain/Cerebellum/EXP-126_TOLERANCE_CHAIN_VALIDATION.md), [EXP-127](../docs/brain/Cerebellum/EXP-127_DIMENSIONS_VALIDATION.md), [EXP-128](../docs/brain/Cerebellum/EXP-128_FORMAL_MATH_VALIDATION.md), [EXP-129](../docs/brain/Cerebellum/EXP-129_FORMULA_ALGEBRA_VALIDATION.md). Section map: [docs/brain/README.md](../docs/brain/README.md). Local test suite: `php tests/run.php` passes 402 checks; all 41 capability/unified and helper tests pass locally. GitHub Actions are not used without explicit owner approval.

## Computational environment and independent reproduction (AL-186)

AL-186 defines the evidence model for computational environment capture, immutable workflow definitions, original execution records, preregistered replay plans, independent replay attempts, independence assessment and uncertainty-aware result comparison. It separates environment declaration from observed capture, replay attempt from successful reproduction, and reproducibility from scientific validity.

Implemented initial PHP slice:
- `src/EnvironmentManifestBuilder.php` — bounded PHP/runtime and host capture using PHP APIs and readable system files; no shell execution or network probing. Unsupported facts remain UNKNOWN.
- `src/EnvironmentManifestValidator.php` — v1.0.0 manifest envelope, observation provenance, timestamps, evidence references and secret-like environment-variable validation.
- `src/WorkflowDefinitionValidator.php` — workflow envelope, digest syntax, runner identity, ordered steps, argv arrays, timeout/retry declarations, network policy and safety metadata. It never executes the workflow.
- `src/ExecutionRecordValidator.php` — immutable run record, original/replay linkage, execution timing, termination semantics, step records, artifact references, AL-182 event pins and record self-digest. It does not authenticate execution or verify external artifact bytes.
- `src/ReplayPlanValidator.php` — sealed replay plan, target original run and digest, required input artifacts, required matches, explicit allowed differences, environment requirements, acceptance criteria, uncertainty model, nondeterminism, comparator pins, execution constraints, stop conditions, AL-182 event references and revision lineage.
- `src/EnvironmentIndependenceAssessor.php` — dimension-by-dimension comparison of host identity, hardware profile, OS, runtime, container, resource limits, libraries, lockfiles, external services and capture implementation; preserves unknowns and common-cause edges without a scalar score or authenticated-independence claim.
- `src/ReproductionComparator.php` — digest-pinned exact-byte, SHA-256, canonical-JSON and numeric-tolerance comparators; numerical results preserve units, declared uncertainty model and MATCH/MISMATCH/INDETERMINATE guard-band outcome.
- `src/ReproducibilityEvidenceVerifier.php` — cross-validates original/replay records, manifests, workflow, replay plan, supplied artifact bytes, AL-182 event history, per-run event heads and preregistration chronology; re-evaluates required matches against pinned expected values.
- `src/ReproducibilityReportBuilder.php` — builds a digest-linked, machine-readable and human-oriented report with PASS/FAIL/UNKNOWN checks, preserved findings/evidence sections, bounded claims, limitations and next actions; it never re-verifies or upgrades the source verdict.
- `src/AcceptanceCriteriaEvaluator.php` — extracts measurements from digest-verified output artifact bytes using sealed original/replay JSON Pointer bindings; enforces units, pinned numeric profiles and uncertainty models; returns PASS/FAIL/INDETERMINATE/NOT_EVALUATED.
Run the acceptance evaluator harness locally with `php tests/al186_acceptance_criteria.php`; run the end-to-end evidence harness with `php tests/al186_reproducibility_evidence.php`; run all registered tests with `php tests/run.php`. These commands are documented for the owner; they have not been run in this work session.

Focused harnesses:
- `tests/al186_environment_manifest.php` — 20 assertions.
- `tests/al186_workflow_definition.php` — 16 assertions.
- `tests/al186_execution_record.php` — 34 assertions.
- `tests/al186_replay_plan.php` — 48 assertions.
- `tests/al186_environment_independence.php` — 33 assertions.
- `tests/al186_reproduction_comparator.php` — 29 assertions.
- `tests/al186_reproducibility_evidence.php` — 53 assertions (8 AL-255 preparation + 8 AL-256 admission checks; one pre-existing assertion count corrected).
- `tests/al186_reproducibility_report.php` — 45 assertions.
- `tests/al186_acceptance_criteria.php` — 39 assertions.
The nine AL-186 focused tests are registered in `tests/run.php`; 329 assertions across registered and focused standalone harnesses are authored but have not been executed.

ReplayPlanValidator verifies plan structure and its self-digest, but a self-digest does not prove that the plan existed before execution or authenticate its author. Temporal preregistration must be verified against trusted AL-182 event history and later execution records.
ReplayPlan schema 1.1.0 requires each acceptance criterion to pin distinct original/replay output artifact IDs and JSON Pointers. AcceptanceCriteriaEvaluator first verifies the sealed ReplayPlan digest, then extracts measurements from the supplied bytes and rechecks artifact digest/length, enforces literal unit equality and a digest-pinned numeric comparator/uncertainty model. It supports LTE, GTE, ABS_DIFF_LTE, REL_DIFF_LTE, EQ, NEQ and IN_SET with explicit uncertainty decision states. Any unresolved criterion prevents ALL_PASSED; a complete set containing failures is reported as ACCEPTANCE_CRITERIA_FAILED. EnvironmentIndependenceAssessor also evaluates the ReplayPlan's declared environment requirements; an explicit UNKNOWN allowance is visible and never proves physical independence. No automatic unit conversion or scientific-validity claim is made. AL-182 hash-chain validity does not authenticate the exporter or trusted time source.
ReproducibilityReportBuilder preserves the source verdict and digest-links its output. It does not re-run the verifier, authenticate the source report, or elevate missing/unknown checks.

EnvironmentIndependenceAssessor compares observed dimensions but cannot authenticate host identity or prove physical independence. ReproductionComparator compares only supplied values and does not verify external artifact bytes or establish scientific validity. The implementation is an unvalidated initial slice, not a complete AL-186 runtime. No independent replay or scientific reproducibility claim is made. Manual validation only; GitHub Actions/CI must not be used without explicit owner approval.

AL-256 `ReplayNodeAdmissionGate` re-verifies the AL-255 request, validates the target EnvironmentManifest, reuses the AL-186 EnvironmentIndependenceAssessor and performs a narrow PHP CLI/process-memory compatibility check. `admission_status` is `HUMAN_REVIEW_REQUIRED` or `HOLD`; malformed source/target evidence returns `AL256_ADMISSION_REJECTED`. The former is not approval. Unknown runner/resource requirements block admission. The default EnvironmentManifestBuilder does not yet observe `process_memory_limit_bytes`, so a plan requiring `max_memory_bytes` remains HOLD until a trusted capture adapter supplies that field. Target-side execution isolation remains `NOT_ASSESSED`; no approval is signed and no workflow is executed. See [AL-256](../docs/architecture/00AR-04_AL-AR04-256_TARGET_NODE_ADMISSION_GATE.md) and [EXP-132](../docs/experiments/132_AL256_TARGET_NODE_ADMISSION_VALIDATION_PLAN.md) (70 scenarios, NOT_STARTED).

AL-257 `HumanApprovalRecord` verifies a root-pinned Ed25519 signer certificate and exact signed decision scope, then records `REVIEW_DECISION_RECORDED` through the existing AL-182 integrity check and CAS append. Decisions are bound to AL-255 request, AL-256 report, target manifest, experiment and workflow digests; nonce reuse is rejected. `APPROVED_REVOCATION_UNCHECKED` is human approval evidence only: certificate revocation is not checked, the system clock is not externally authenticated, and the unsigned AL-256 report's origin is not authenticated by its self-digest. AL-258 must rebuild AL-255/256 evidence, check revocation and trusted time, and independently enforce sandbox policy before execution. No new SQL migration is added. See [AL-257](../docs/architecture/00AR-04_AL-AR04-257_HUMAN_APPROVAL_RECORD.md), [EXP-133](../docs/experiments/133_AL257_HUMAN_APPROVAL_VALIDATION_PLAN.md) (90 scenarios, NOT_STARTED), and `tests/al257_human_approval_record.php` (11 assertions, NOT RUN).

AL-254 binds the AL-252 transfer-evaluation report to the existing AL-185 package through `TransferEvaluationEvidenceBinder`. The binder calls `ReproducibilityEvidenceVerifier`, stores its complete input bundle except repeated AL-182 history and artifact bytes, and later reconstructs those bytes from the verified AL-185 package. AL-185 accepts optional `data/supplemental/*.json` payloads and includes them in BagIt SHA-256/SHA-512 manifests and the RO-Crate graph. The AL-254 supplement is not a second package format. AL-186 verdicts remain bounded; an INCOMPLETE/INVALID report is preserved as such and never promoted to REPRODUCED.

Contract: `docs/human-thought-algorithms/186_COMPUTATIONAL_ENVIRONMENT_CAPTURE_AND_INDEPENDENT_REPRODUCTION.md`. Research: `docs/sources/14_COMPUTATIONAL_ENVIRONMENT_PROVENANCE_AND_REPRODUCIBILITY.md`. Validation plan: `docs/experiments/118_AL186_ENVIRONMENT_AND_REPRODUCIBILITY_VALIDATION_PLAN.md` (194 scenarios, NOT_STARTED).


AL-258 `ControlledReplayExecutor` adds a fail-closed orchestration boundary for one independent replay. It reconstructs AL-255 from source evidence, reassesses AL-256, binds the exact AL-257 approval to request/report/target digests, requires deployment-provided trusted time, signature+revocation verification, target identity attestation and an independently attested isolation backend. It consumes the permit exactly once by appending `AUTHORIZATION_RECORDED` through AL-182 CAS before launch; `RUN_STARTED` is appended only after positive backend process-creation evidence. Unknown launch/outcome/finalization states are AMBIGUOUS and never trigger automatic retry. No SQL migration, self-issued approval, default sandbox or exactly-once completion claim is introduced. Production trust/isolation/artifact providers are interfaces only and are not yet supplied. See [AL-258](../docs/architecture/AL-AR04-258/00AR-04_AL-AR04-258_CONTROLLED_REPLAY_EXECUTOR.md) and `tests/al258_controlled_replay_executor.php` (13 preflight assertions, NOT RUN).


AL-259 `IndependentReplayExecutionVerifier` is a read-only verifier for detached AL-258 execution evidence. It validates the exported AL-182 chain, requires an independently published head checkpoint, binds the unique AL-257 approval / AL-258 permit consumption / RUN_STARTED / terminal event sequence, and delegates target, isolation and immutable artifact verification to independent deployment providers. A verified execution record does not establish scientific reproduction or promote knowledge. Production evidence providers are interfaces only. The focused harness contains 16 authored preflight assertions and remains NOT RUN; EXP-135's 40 scenarios remain NOT_STARTED. See [AL-259 architecture](../docs/architecture/AL-AR04-259/00AR-04_AL-AR04-259_INDEPENDENT_REPLAY_EXECUTION_VERIFIER.md) and [EXP-135](../docs/experiments/135_AL259_INDEPENDENT_REPLAY_EXECUTION_VERIFIER_VALIDATION_PLAN.md).


## AL-AR04-260 — Independent Scientific Reproduction Comparator

`IndependentScientificReproductionComparator` invokes the AL-259 independent execution verifier directly from raw execution evidence, cross-binds its event head/count and terminal event to the AL-186 reproducibility bundle, then delegates the scientific comparison to the existing `ReproducibilityEvidenceVerifier`. It deliberately reuses `ReplayPlanValidator`, `ReproductionComparator`, `AcceptanceCriteriaEvaluator` and `EnvironmentIndependenceAssessor`; no duplicate comparator, tolerance engine, event ledger or authorization system is introduced.

Verdicts are bounded to one original run, one replay run, one sealed ReplayPlan and its declared criteria: REPRODUCED, PARTIAL, NOT_REPRODUCED, INCONCLUSIVE or INVALID_EVIDENCE. Reproduction never establishes scientific validity, hypothesis truth or universal reproducibility and never promotes knowledge.

The focused harness contains 20 authored preflight assertions and remains NOT RUN. EXP-136's 40 scenarios remain NOT_STARTED. No PHP lint, full suite or CI was run. See [AL-260 architecture](../docs/architecture/AL-AR04-260/00AR-04_AL-AR04-260_INDEPENDENT_SCIENTIFIC_REPRODUCTION_COMPARATOR.md) and [EXP-136](../docs/experiments/136_AL260_INDEPENDENT_SCIENTIFIC_REPRODUCTION_VALIDATION_PLAN.md).


## AL-AR04-261 — Independent Scientific Claim Assessment

`IndependentScientificClaimAssessment` is an orchestration/evidence gate, not a new statistical or causal inference engine. It requires a versioned claim, operational definitions, predictions, falsifiers, a versioned evidence bundle, independently attested AL-260 report, and (for confirmatory mode) an independently witnessed preregistration plan.

Ten dimensions are delegated to versioned adapters for the existing AL-123, AL-037, AL-053, AL-054, AL-070, AL-231 and AL-239 algorithms: operationalization; provenance/protocol fidelity; measurement/uncertainty; sampling/selection; statistical robustness; causal identification; competing explanations/falsifiers; cross-study independence; replication scope; applicability/transportability.

PASS requires exact evidence ID/version references and VERIFIED evidence. A p-value alone cannot establish a claim. Computational reproduction is not independent replication. Verdicts are SUPPORTED_WITHIN_DECLARED_SCOPE, SUPPORTED_WITH_LIMITATIONS, INSUFFICIENT_SUPPORT, INCONCLUSIVE or INVALID_EVIDENCE; none asserts absolute truth or promotes knowledge.

The focused harness contains 31 authored preflight assertions and remains NOT RUN. EXP-137's 40 scenarios remain NOT_STARTED. PHP lint, full suite and CI were not run. No SQL migration or experiment execution was introduced. See [AL-261 architecture](../docs/architecture/AL-AR04-261/00AR-04_AL-AR04-261_INDEPENDENT_SCIENTIFIC_CLAIM_ASSESSMENT.md) and [EXP-137](../docs/experiments/137_AL261_INDEPENDENT_SCIENTIFIC_CLAIM_ASSESSMENT_VALIDATION_PLAN.md).


## AL-AR04-262 — Scientific Assessment Adapter Registry

Added:
- `ScientificAssessmentAlgorithmAdapter` — versioned boundary for an existing algorithm.
- `ScientificAssessmentAdapterRegistry` — explicit dimension binding, manifest and missing-dimension reporting.
- `AlgorithmBackedScientificClaimAssessmentProvider` — fail-closed implementation of AL-261's provider interface.

The provider returns INDETERMINATE for unbound dimensions, missing required context, exceptions, malformed results, unsupported statuses or conflicting adapter identity. It preserves delegated negative outcomes and evidence references. No generic fallback or scientific score is introduced.

This is adapter infrastructure only. No concrete AL-030/181/231/EvidenceGroundedInferenceEngine adapter is claimed as complete. AL-031/037/053/054/070/123/239 remain specification-level where no executable validated API was established. AL-123 is specifically active experiment selection under uncertainty, not generic claim operationalization.

Focused harness: 24 assertions authored, NOT RUN. EXP-138: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN. No SQL migration, experiment execution or knowledge promotion.
See [AL-262 architecture](../docs/architecture/AL-AR04-262/00AR-04_AL-AR04-262_SCIENTIFIC_ASSESSMENT_ADAPTER_REGISTRY.md) and [EXP-138](../docs/experiments/138_AL262_SCIENTIFIC_ASSESSMENT_ADAPTER_REGISTRY_VALIDATION_PLAN.md).


## AL-AR04-263 — AL-231 Competing Hypothesis Assessment Adapter

Added `Analysis/AL231CompetingHypothesisAssessmentAdapter`, which delegates to the existing `Analysis/CompetingHypothesisMatrixAnalyzer` and registers through the AL-262 `ScientificAssessmentAdapterRegistry`.

The adapter pins evidence references as exact `evidence_id@version` values from AL-261's canonical evidence bundle. Review status, provenance reference and source-independence group are taken from that bundle, not from caller-provided duplicate fields. The focal hypothesis must exactly match the AL-261 claim ID, version, statement, scope, predictions and falsifiers.

The adapter returns only `CONCERN` for a complete coded matrix or `INDETERMINATE` when matrix cells, coder assignments or operationalization are unresolved. It never returns PASS, ranks hypotheses, generates probabilities, selects a winner, interprets source content, executes experiments or promotes knowledge.

Focused harness: 19 assertions authored, NOT RUN. EXP-139: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN.

See [AL-263 architecture](../docs/architecture/AL-AR04-263/00AR-04_AL-AR04-263_AL231_COMPETING_HYPOTHESIS_ASSESSMENT_ADAPTER.md) and [EXP-139](../docs/experiments/139_AL263_AL231_COMPETING_HYPOTHESIS_ADAPTER_VALIDATION_PLAN.md).


## AL-AR04-264 — Append-Only AL-231 Matrix Memory and Pairwise Review Bridge

Added `Memory/AL231MatrixMemoryBridge` and `Memory/AL231MatrixTemporalReviewBridge`.

The first bridge persists the complete AL-231 report and all matrix cells through the existing `HypothesisMemoryRepository`. It verifies exact historical hypothesis versions, exact `evidence_id@version` references against the AL-261 canonical evidence bundle and existing memory records, report SHA-256, cell content, idempotent retries and immutable identity collisions. It does not create missing evidence or hypothesis records.

The second bridge projects an N-hypothesis matrix into all unordered pairs and delegates immutable pairwise snapshots and append-only reviewer decisions to the existing `TemporalHypothesisComparisonSqliteRepository` and `TemporalHypothesisReviewWorkflow`. Decisions remain pairwise, separate and non-aggregated. Reviewer references are not authenticated by this workflow.

No new SQL migration or parallel evidence/review ledger is introduced. Existing schema 007 and the existing temporal comparison schema are reused. The temporal schema must be installed only where an operator has approved it.

Focused harness: 44 assertions authored, NOT RUN. EXP-140: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN.

See [AL-264 architecture](../docs/architecture/AL-AR04-264/00AR-04_AL-AR04-264_APPEND_ONLY_MATRIX_MEMORY_AND_PAIRWISE_REVIEW_BRIDGE.md) and [EXP-140](../docs/experiments/140_AL264_APPEND_ONLY_MATRIX_MEMORY_AND_PAIRWISE_REVIEW_VALIDATION_PLAN.md).

## AL-AR04-265 — Disagreement Decomposition and AL-123 Research Intake

`AL231DisagreementResearchIntakeCompiler` reads only verified AL-264 matrix snapshots and complete append-only pairwise review histories. It surfaces relation-coding disagreement, diagnosticity disagreement, missing/unknown cells, incomplete evidence verification, incomplete hypothesis operationalization, reviewer requests and divergent pairwise positions. It preserves all evidence metadata, coder relations, reviewer events, rationales and source-independence groups.

The compiler produces a deterministic AL-123 intake packet and lists the ten required AL-123 inputs. It does not interpret rationale semantics, compute votes/consensus, rank hypotheses, select experiments, invoke AL-123, authorize execution or promote knowledge. A ready packet means only READY_FOR_AL123_REVIEW; AL-123 remains NOT_INVOKED.

The current PHP AL-131 hypothesis synthesis implementation is not used by AL-265 because its existing evaluation path is a placeholder heuristic and is not an adequate scientific verdict engine.

Focused harness: 44 assertions authored (36 direct checks + 4 rejection scenarios), NOT RUN. EXP-141: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN.

See [AL-265 architecture](../docs/architecture/AL-AR04-265/00AR-04_AL-AR04-265_DISAGREEMENT_DECOMPOSITION_AND_AL123_RESEARCH_INTAKE.md) and [EXP-141](../docs/experiments/141_AL265_DISAGREEMENT_DECOMPOSITION_AND_AL123_RESEARCH_INTAKE_VALIDATION_PLAN.md).

## AL-AR04-266 — Pairwise Prediction Mapping

`Analysis\AL123PairwisePredictionMapper` accepts the immutable AL-265 intake packet and separately supplied typed prediction records. It compares records only when variable ID, outcome ID, exact conditions, unit and time window match. EQ and INTERVAL records receive explicit interval comparison; additive uncertainty offsets expand those declared intervals without being treated as probability distributions. Categorical and directional inequality operators remain INSUFFICIENT pending dedicated comparators. No unit conversion, condition relaxation, natural-language extraction or missing-value inference is performed.

The mapper enumerates every cross-product prediction pair for every unordered hypothesis pair, preserves hypothesis versions, reports missing operationalizations and measurement context, and emits a deterministic SHA-256 digest. Even a fully comparable map is explicitly NOT a scientific verdict and does not select an experiment or invoke AL-123-03.

Focused harness: 31 assertions authored (26 direct checks + 5 rejection scenarios), NOT RUN. EXP-142: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN.

See [AL-266 architecture](../docs/architecture/AL-AR04-266/00AR-04_AL-AR04-266_PAIRWISE_PREDICTION_MAPPING.md) and [EXP-142](../docs/experiments/142_AL266_PAIRWISE_PREDICTION_MAPPING_VALIDATION_PLAN.md).

## AL-AR04-267 — Experiment Candidate Space

`Analysis\AL123ExperimentCandidateSpaceCompiler` implements the candidate-space compilation step AL-123-03. It consumes the verified AL-265 intake packet, the AL-266 typed pairwise prediction map, explicit candidate proposals and an explicit search-coverage declaration. It independently recomputes both parent SHA-256 digests and requires exact map-to-intake provenance.

Candidate families distinguish repeated observations, independent measurement channels, hidden-variable measurements, temporal changes, natural/quasi experiments, controlled interventions, simulations and independent replications. Candidate declarations preserve goal, operation, conditions, measured outputs, possible outcomes, resource requirements, permissions, availability, unavailability reasons, safety state, reversibility and provenance references. Unavailable candidates remain in the output; UNKNOWN does not become AVAILABLE or safe. Search completeness is bounded to declared search coverage and never claims global exhaustiveness.

The compiler does not autonomously invent physical actions, assess actual safety or feasibility, assess discriminability, compute diagnostic utility, rank/select experiments, authorize actions, lock protocols, execute experiments or promote knowledge. A complete declaration is not scientific validity or permission to act.

Focused harness: 29 assertions authored (20 direct checks + 9 rejection scenarios), NOT RUN. EXP-143: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN.

See [AL-267 architecture](../docs/architecture/AL-AR04-267/00AR-04_AL-AR04-267_EXPERIMENT_CANDIDATE_SPACE.md) and [EXP-143](../docs/experiments/143_AL267_EXPERIMENT_CANDIDATE_SPACE_VALIDATION_PLAN.md).

## AL-AR04-268 — Conditional Discriminability Assessment

Analysis\AL123DiscriminabilityAssessor implements a narrow AL-123-04 check. It verifies AL-267 candidate-space and AL-266 prediction-map canonical digests and their exact provenance link. For each candidate, it requires an explicit candidate-specific measurement contract with exact variable, outcome, unit, time window, conditions, instrument resolution, measurement-error offsets, selection status and causal-path status.

Only AL-266 EQ and INTERVAL predictions are currently compared. Matching is exact; no unit conversion or condition relaxation is attempted. Prediction uncertainty and candidate measurement-error offsets expand declared intervals. Overlapping intervals are non-discriminating; disjoint intervals are separable only when their gap is strictly greater than the declared instrument resolution. A gap equal to resolution is indeterminate. Unknown/possibly blocking selection or causal-path states block a separability claim.

This is conditional interval arithmetic, not instrument calibration, statistical power, sampling-bias analysis, causal identification, hypothesis truth, candidate ranking, experiment selection, authorization or execution. Contract references are preserved but not independently verified.

Focused harness: 32 assertions authored (24 direct checks + 8 rejection scenarios), NOT RUN. EXP-144: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN.

See [AL-268 architecture](../docs/architecture/AL-AR04-268/00AR-04_AL-AR04-268_DISCRIMINABILITY_ASSESSMENT.md) and [EXP-144](../docs/experiments/144_AL268_DISCRIMINABILITY_ASSESSMENT_VALIDATION_PLAN.md).

## AL-AR04-269 — Deterministic Diagnostic Utility Profile

Analysis\AL123DiagnosticUtilityProfiler consumes AL-267 candidate space, AL-268 assessment and the exact AL-266 versioned pair map. It verifies all canonical parent digests and provenance links. A decision contract must assign one finite positive, explicitly sourced decision-relevance weight to every exact hypothesis pair; unknown or missing pair weights are rejected.

The component computes the weighted share of pair relevance whose AL-268 status is SEPARABLE_WITHIN_DECLARED_MEASUREMENT_MODEL. Overlapping, indeterminate and not-assessed pair weights are accounted separately. Pair identifiers pin both hypothesis IDs and versions. Weights are not probabilities, priors, likelihoods or frequencies.

This is a deterministic diagnostic-coverage profile, not expected information gain. Entropy, posterior probabilities, cost-effectiveness and scalar net utility are explicitly NOT_COMPUTED because the parent contracts do not establish the necessary likelihood, probability and cost models. Resource, availability, permission, safety and reversibility declarations are preserved as separate operational constraints. No ranking, selection, authorization, execution or knowledge promotion occurs.

Focused harness: 44 assertions authored (35 direct checks + 9 rejection scenarios), NOT RUN. EXP-145: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN.

See [AL-269 architecture](../docs/architecture/AL-AR04-269/00AR-04_AL-AR04-269_DIAGNOSTIC_UTILITY_PROFILE.md) and [EXP-145](../docs/experiments/145_AL269_DIAGNOSTIC_UTILITY_PROFILE_VALIDATION_PLAN.md).

## AL-AR04-270 — Typed Model Adequacy and Open-World Coverage Audit

`Analysis\AL123ModelAdequacyAssessor` consumes the exact AL-269 parent profile and explicit versioned model prediction envelopes plus observation records. It compares only exact candidate, variable, outcome, unit, time-window and typed-condition matches. It requires finite ordered intervals and exact model-set identity/version pinning. Every observation must carry evidence references and explicit comparability, measurement, selection and scenario gate states.

The algorithm distinguishes interval compatibility from confirmation. An observation disjoint from every matched in-scope prediction is reported as a coverage gap in the declared model set, not as proof that all hypotheses are false. Predictions outside their applicability domain are not counted as model failures; unknown scope remains unresolved. The model universe is explicitly OPEN_WORLD.

AL-270 is deliberately a narrow typed integration stage, not a duplicate of AL-041. Full scientific model-adequacy interpretation remains with AL-041; AL-86 owns causal prediction-error decomposition; AL-122 owns latent-cause/measurement/selection differentiation; AL-129 owns gated model-change validation. AL-270 does not fit parameters, compute statistical goodness-of-fit, attribute causes, falsify theories, rank candidates, authorize or execute experiments, mutate active models or promote knowledge.

Focused harness: 54 assertions authored (44 direct checks + 10 rejection scenarios), NOT RUN. EXP-146: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN.

See [AL-270 architecture](../docs/architecture/AL-AR04-270/00AR-04_AL-AR04-270_MODEL_ADEQUACY_ASSESSMENT.md) and [EXP-146](../docs/experiments/146_AL270_MODEL_ADEQUACY_ASSESSMENT_VALIDATION_PLAN.md).

## AL-AR04-271 — Evidence-Gated Latent-Factor Research Intake

`Analysis\AL123LatentFactorResearchIntakeCompiler` verifies the canonical AL-270 assessment digest and recomputes the original observation/prediction input manifests. It requires exact one-to-one lineage from parent assessment rows to original observations, validates every parent status against the AL-270 status vocabulary, verifies unique original prediction IDs, and selects only `UNEXPLAINED_BY_ALL_DECLARED_IN_SCOPE_MODELS` records.

It groups such records deterministically by exact candidate ID, time window and typed conditions. Grouping is not statistical clustering: co-occurrence is not covariance, dependence or causation. The output preserves each distinct variable/outcome/unit dimension and all evidence references.

Before a case can be routed for AL-122-07/08 review, the compiler requires explicit AL-122/AL-130 alternative audits for measurement artifacts, selection bias, source dependence, regime mixture/shift, known functional form/interactions, parameter mismatch, and stochastic variation/multiple search. Every assessed status requires evidence and review references. UNKNOWN and NOT_ASSESSED remain blocking. A verified predeclared residual baseline and a frozen, unused holdout are also required.

A ready case means `READY_FOR_AL122_REVIEW_ONLY`; it is not a latent-factor discovery. AL-271 does not generate hypotheses, create latent entities or causal edges, estimate correlations/covariances, call AL-131's legacy placeholder/key-intersection heuristics, select or authorize experiments, mutate active models or promote knowledge. Candidate generation and comparison belong to AL-122-07/08; AL-130, AL-131 and AL-041 retain specialist diagnosis, governance and scientific review roles. AL-164 performs dynamic-state estimation only after a candidate and model contract exist; AL-210 evaluates measurement-construct validity where relevant.

Focused harness: 54 assertions authored (34 direct checks + 20 rejection scenarios), NOT RUN. EXP-147: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN.

See [AL-271 architecture](../docs/architecture/AL-AR04-271/00AR-04_AL-AR04-271_LATENT_FACTOR_RESEARCH_INTAKE.md) and [EXP-147](../docs/experiments/147_AL271_LATENT_FACTOR_RESEARCH_INTAKE_VALIDATION_PLAN.md).

## AL-AR04-272-68 — Atomic Derived Insight Dossier Persistence

`MemoryRepository::storeRecordWithRelations()` is the first narrow persistence primitive for candidate Derived Insight Dossiers. It resolves exact Memory Core input revisions and SHA-256 hashes, requires an explicitly provisioned namespace, and commits the dossier version, revision-scoped `derived_insight_input` projections and one audit event in one transaction. Changed revisions require `expected_current_version`; stale and concurrent writes fail closed. Commit ambiguity and post-commit read-back failure have distinct recovery statuses. Identical retries are idempotent; relation-envelope conflicts and reused relation IDs are rejected. Candidate status is enforced and persistence does not claim scientific validation or canonical promotion.

Focused harness: `tests/al272_68_atomic_did_persistence.php` (28 authored assertions; 10 explicit rejection cases; NOT RUN). The test script uses the existing `database/schema/001_memory_core.sql` in an isolated in-memory SQLite database. PHP lint, local runtime and PDO SQLite availability are NOT VERIFIED. EXP-192's 73 scenarios remain NOT_STARTED. No new migration was created and GitHub Actions/CI were not invoked.


## AL-AR04-272-69 — Derived Insight Dossier Validation

`Analysis\DerivedInsightDossierValidator::validate()` is a pure structural gate for versioned DID envelopes. It checks the supported schema, exact ObjectRef shape, input/node identity binding, epistemic type preservation, edge endpoints and vocabulary, derivation premises/outputs, assumption references, specialist routing, derivation dependency cycles, explicit incomplete obligations and bounded resource budgets. It returns a deterministic report and canonical SHA-256 only after hard structural checks pass.

It does not resolve external references, verify source authenticity or stored hashes, execute formal/statistical/causal reasoning, approve owner reviews, persist dossiers or promote canonical knowledge. Report boundaries remain `scientific_validation=NOT_PERFORMED`, `canonical_promotion=NOT_PROMOTED`, `execution_authorization=NOT_AUTHORIZED`.

Focused harness: `tests/al272_69_derived_insight_dossier_validator.php` (67 authored assertions; NOT RUN). EXP-193: 75 scenarios, NOT_STARTED. PHP lint, local runtime and test outcomes are NOT VERIFIED. No migration or parallel knowledge store was added; CI was not invoked.


## AL-AR04-272-70 — Derived Insight Dossier Assembly Service

Analysis\DerivedInsightDossierAssemblyService::assembleAndPersist() coordinates the existing AL-272-69 structural validator and AL-272-68 atomic Memory Core repository. It validates the exact supplied dossier, checks the candidate-only payload lifecycle, verifies canonical hash agreement, preflights dossier ID/revision against the actual Memory Core record, partitions owner references, requires exactly one persisted graph node per Memory Core input, and derives deterministic revision-scoped relation IDs.

The first slice supports only owner_id=memory_core. External-owner or mixed-owner inputs return OWNER_ADAPTER_REQUIRED and are never shadow-copied or partially persisted. The service delegates the single atomic write to MemoryRepository::storeRecordWithRelations(); it does not introduce a migration or a second knowledge store.

The service preserves scientific_validation=NOT_PERFORMED, canonical_promotion=NOT_PROMOTED and execution_authorization=NOT_AUTHORIZED. Current Memory Core persistence accepts only lifecycle_status=CANDIDATE; other validator-safe lifecycle states are rejected rather than silently rewritten.

Focused harness: tests/al272_70_derived_insight_dossier_assembly.php (53 authored assertions; NOT RUN). EXP-194: 77 scenarios, NOT_STARTED. PHP lint and local tests are NOT RUN; GitHub Actions/CI were not invoked.


## AL-AR04-272-71 — Owner Adapter Contracts

Added a read-only owner resolution boundary:
- src/Ownership/OwnerObjectAdapterInterface.php
- src/Ownership/OwnerAdapterRegistry.php
- src/Ownership/MemoryCoreOwnerObjectAdapter.php
- tests/al272_71_owner_adapter_contracts.php

The first adapter resolves exact Memory Core record revisions through MemoryRepository::getRecord(record_id, revision), recomputes canonical SHA-256 and rejects type/revision/hash mismatches. Registry routing is explicit, owner IDs are unique, unknown owners fail closed, and malformed adapter responses are rejected. No schema migration, cache, shadow record or second knowledge store is introduced.

Focused harness: 33 authored assertions; NOT_RUN. EXP-195: 90 scenarios; NOT_STARTED. PHP lint and tests are NOT_RUN; GitHub Actions/CI are NOT_INVOKED.


## AL-AR04-272-72 — Multi-owner Resolution Batch

Added Ownership\OwnerResolutionBatchService::resolveBatch().

The coordinator validates the entire request before owner calls, routes through the explicit AL-272-71 OwnerAdapterRegistry, canonicalizes and deduplicates exact ObjectRefs, resolves each unique reference once, and preserves every caller request independently. Required and optional failures remain visible. Caller-expected content hashes are checked per request even when multiple requests share one owner object.

The output contains sorted request/object manifests, exact owner revisions, hashes, owner metadata, resource accounting and a deterministic SHA-256 snapshot digest. Its consistency model is explicitly PINNED_REVISIONS_NOT_ATOMIC_CROSS_OWNER. No global simultaneity, currentness, scientific validity, truth, persistence or execution authorization is claimed.

Limits: 256 request entries, 1 MiB canonical request, 256 unique ObjectRefs, and 16 MiB aggregate canonical content. Content is omitted whole when it exceeds the remaining budget; it is never truncated.

Focused harness: tests/al272_72_owner_resolution_batch.php (43 authored assertions; NOT RUN). EXP-196: 114 scenarios, NOT_STARTED. PHP lint and tests are NOT RUN; GitHub Actions/CI are NOT_INVOKED. No migration or second store was added.


## AL-AR04-272-73 — Evidence Snapshot Verification and DID Input Binding

Added Analysis\EvidenceSnapshotIntegrationService::verifyAndBind(). This read-only gate independently recomputes the AL-272-72 snapshot digest, validates the exact request-manifest/request-result/object-result joins, verifies each resolved ObjectRef and rehashes canonical owner content. It then requires a one-to-one mapping between every required batch request, each DID input descriptor and exactly one persisted graph node. Expected hash, actual owner hash, content hash, node hash and epistemic type must agree.

Optional unrelated requests remain visible as unused; unresolved optional requests do not block a DID whose required inputs are complete. Incomplete required batches, unused required requests, ambiguous duplicate mappings, hash/revision substitution and malformed snapshot envelopes fail closed. The receipt contains exact binding references and hashes, pins the complete canonical DID envelope digest, and does not copy source payloads.

AL-272-73 does not invoke AL-272-69/70 or persist its receipt. AL-272-70 continues to reject external owners with OWNER_ADAPTER_REQUIRED; this verifier does not bypass that boundary.

Focused harness: tests/al272_73_evidence_snapshot_integration.php (50 authored assertions; NOT RUN). EXP-197: 146 scenarios, NOT_STARTED. PHP lint and tests are NOT RUN; GitHub Actions/CI are NOT_INVOKED. No migration or second store was added.


## AL-AR04-272-74 — Cross-owner DID Persistence and Provenance Manifest

Architecture and EXP-198 specify a Memory Core-owned provenance manifest record linked to the exact DID revision by an append-only local relation. The manifest stores exact owner-qualified ObjectRefs, revisions, content hashes, batch identity/digest and the accepted AL-272-73 binding receipt. It never stores external source payloads or creates shadow source records.

The current schema's memory_relations endpoints are foreign-key constrained to Memory Core records. Therefore external ObjectRefs must remain inside the provenance manifest; they must never be written as memory_relations.to_record_id. No new table, migration, cache or second store is planned.

The required repository operation must atomically write the DID revision, manifest revision, local Memory Core input projections, DID-to-manifest relation and audit events, with optimistic concurrency on both records and exact post-commit read-back. Historical manifests remain immutable; later owner availability or revocation checks require separate assessment records.

EXP-198 contains 120 scenarios. AL-272-74 implementation is described in the section below; 67 assertions are authored but NOT_RUN. PHP lint/tests remain NOT_RUN and CI is NOT_INVOKED.


## AL-AR04-272-74 — Cross-owner DID Persistence and Provenance Manifest

Implementation:
- Analysis/CrossOwnerDossierPersistenceService.php exposes persist(). It reruns the deterministic AL-272-69 structural validator and accepts the exact DID only when its report is valid and persistable; it then checks an accepted AL-272-73 binding receipt, Memory Core record metadata, local input relation projections and a stable manifest identity.
- MemoryRepository::storeDossierWithProvenanceManifest() persists the DID and manifest through one transaction using the existing memory_records, memory_record_versions, memory_relations and memory_events tables. No migration or new table is added.
- The provenance manifest is a Memory Core-owned record of type derived_insight_provenance_manifest. It stores owner-qualified ObjectRefs, exact revisions, content hashes, the batch snapshot digest and the AL-272-73 binding receipt; it does not store external source payloads.
- memory_relations links the DID to its local manifest record. External owner stable IDs are never used as memory_relations.to_record_id.
- Repository-level validation independently checks the closed receipt and manifest envelopes, canonical receipt digest, exact binding rows, DID hash, stable manifest identity, dual optimistic concurrency and exact read-back.
- The service requires every Memory Core binding to have exactly one local input projection and forbids external refs in that projection list.

Focused test source: tests/al272_74_cross_owner_did_persistence.php (67 authored assertions; NOT RUN). EXP-198: 120 scenarios, NOT_STARTED. PHP lint and tests are NOT RUN; GitHub Actions/CI are NOT_INVOKED.


## AL-AR04-272-75 — Source Provenance Revalidation and Change Assessment

Analysis/ProvenanceRevalidationService.php resolves the exact manifest revision through the existing OwnerAdapterRegistry, verifies the AL-272-73 receipt digest and exact manifest bindings, resolves each exact source ObjectRef, recomputes SHA-256 from the returned canonical content, and compares it with the historical pinned hash. It never substitutes a latest revision.

Per-source outcomes distinguish current, superseded, unknown current head, missing pinned revision, revoked, access-revoked, content mismatch, owner integrity failure, owner unavailable and adapter contract violation. Unknown metadata is not interpreted as approval or currentness. The Memory Core adapter exposes current_revision_id and lifecycle_status as explicit optional metadata.

Each assessment is persisted as a new candidate source_provenance_assessment record using the existing Memory Core storeRecord() transaction. Assessment content pins exact manifest/dossier/batch/receipt hashes and contains no source payload. Duplicate identical assessment creation is read-back verified; reusing an assessment ID for different content is rejected. Historical DID and manifest records are never revised by revalidation.

Focused test source: tests/al272_75_source_provenance_revalidation.php (44 authored assertions; NOT RUN). EXP-199: 145 scenarios, NOT_STARTED. PHP lint/tests NOT_RUN; GitHub Actions/CI NOT_INVOKED.


## AL-AR04-272-76 — Dependency Impact Analysis and Governed Revalidation Routing

Architecture: docs/architecture/00AR-04_AL-AR04-272-76_DEPENDENCY_IMPACT_ANALYSIS_AND_GOVERNED_REVALIDATION_ROUTING.md.

This stage consumes an exact, hash-verified AL-272-75 assessment and the corresponding AL-272-74 provenance manifest. It defines exact-revision dependency discovery across historical manifest versions, source-to-node-to-derivation-output reachability inside each DID, and bounded transitive traversal when one DID is an exact input to another. It preserves independent impact paths, reports incomplete closure, and derives review-route proposals from declared canonical owners (AL-272-38/40/42, AL-050 and AL-131). It does not rewrite DIDs, invalidate claims, dispatch reviews, promote knowledge or authorize execution.

EXP-200: 120 individually specified scenarios, NOT_STARTED. Architecture and experiment plan only; service, repository version-enumeration query, fixtures and tests are NOT_IMPLEMENTED / NOT_STARTED. PHP lint/tests are NOT_RUN; GitHub Actions/CI are NOT_INVOKED. No SQL table or parallel registry is introduced.


### AL-272-76 implementation progress

Implemented repository foundation: MemoryRepository::listRecordVersionsByType() performs bounded, deterministic, read-only enumeration of all exact historical versions for a record type within a namespace. It returns revision metadata only; callers must load and independently rehash each exact revision. Added AGI_php/tests/al272_76_memory_version_enumeration.php (8 assertions authored; NOT_RUN). The end-to-end persisted manifest scan, impact-assessment persistence/read-back and full EXP-200 execution remain NOT_IMPLEMENTED; bounded graph traversal and read-only assessment orchestration are implemented as described below. PHP lint/tests NOT_RUN; CI NOT_INVOKED.


Exact dependency index progress: added `Analysis/ExactDependencyIndex.php`. It rehashes each supplied manifest content, rejects duplicate exact manifest revisions, indexes input bindings by canonical full four-field ObjectRef identity, sorts results deterministically, and excludes hash-mismatched/incomplete manifests with explicit diagnostics. Added `tests/al272_76_exact_dependency_index.php` (11 assertions authored; NOT_RUN).

Derivation impact progress: added `Analysis/DerivationImpactAnalyzer.php`. The analyzer performs bounded, origin-aware propagation from affected input nodes through premise-to-output derivation steps, preserves alternate affected premises and independent origins, reports exact cyclic strongly connected components using iterative traversal, and returns incomplete status when a visit budget is exceeded. Added `tests/al272_76_derivation_impact_analyzer.php` (9 assertions authored; NOT_RUN).

Inter-DID impact traversal progress: added `Analysis/InterDossierImpactTraversal.php`. It traverses exact owner-qualified DID revision references through the verified manifest dependency index, records distinct dependency edges, preserves alternate simple paths by separating graph discovery from path enumeration, detects exact cyclic DID revision components, and enforces independent depth/node/edge/path ceilings. Claimed dependent-DID hashes are format-checked and conflicts are surfaced; exact DID body read-back and canonical hash verification are performed by the separate exact-revision resolver. Added `tests/al272_76_inter_dossier_impact_traversal.php` (11 assertions authored; NOT_RUN).

Exact DID verification and impact orchestration progress: added `Analysis/ExactObjectRevisionReader.php`, `MemoryCoreExactObjectRevisionReader.php`, and `ExactDependentDossierResolver.php`. The resolver checks the exact owner-qualified DID reference, record type, stable ID, immutable revision, owner-stored hash, recomputed canonical body hash, and manifest-pinned hash. Missing exact revisions and hash conflicts remain unresolved; there is no latest-revision fallback. Added read-only `Analysis/DependencyImpactAssessmentService.php`, which composes traversal and exact verification and reports COMPLETE only when graph closure and every discovered exact dossier revision are verified. It strips dossier bodies from the aggregate result and does not persist, route reviews, change truth or promote knowledge. Focused tests authored: resolver (11 assertions) and assessment service (6 assertions); NOT_RUN.

AL-272-76 assessment orchestration test: `tests/al272_76_dependency_impact_assessment_service.php` contains 6 authored assertions (NOT_RUN). EXP-200 has been extended with exact dependent-DID resolution and aggregate completeness cases EXP200-121 through EXP200-128; the full 128-scenario plan remains NOT_STARTED.

## AL-272-77 — Governed impact review routing

Added deterministic, proposal-only routing components:
- `Analysis/CanonicalOwnerResolver.php` resolves explicitly declared owners against an active owner directory.
- `Analysis/CompetencyRequirementResolver.php` resolves declared competency IDs against a versioned taxonomy.
- `Analysis/ReviewObligationBuilder.php` creates deterministic obligations pinned to exact DID references, content hashes and assessment digest.
- `Analysis/ReviewRouteConflictAnalyzer.php` reports duplicate or conflicting owner/competency assignments without choosing a winner.
- `Analysis/ImpactReviewRoutePlanner.php` composes the routing pipeline and returns complete/incomplete proposals.
- `Analysis/HumanReviewDecisionVerifier.php` defines the separate signed-decision verifier contract.
- `Analysis/HumanApprovalBoundary.php` fails closed and can authorize only exact review dispatch, never experiment execution or canonical promotion.

The exact dossier resolver extracts the versioned `review_routing` declaration only after exact DID identity and canonical hash verification. The aggregate assessment carries only the bounded declaration projection, not the dossier body.

Focused tests authored: `tests/al272_77_impact_review_route_planner.php` (21 assertions; NOT_RUN), `tests/al272_77_human_approval_boundary.php` (6 assertions; NOT_RUN). The resolver test now includes two routing-declaration assertions (11 total; NOT_RUN).

EXP-201 defines 72 scenarios and is NOT_STARTED. The human-approval test uses a fake verifier and does not establish cryptographic signature validation. No real review-dispatch adapter or signed review-decision implementation exists yet. AL-272-78 adds immutable review-plan persistence through the existing Memory Core record/version API, including complete owner and competency registry snapshots, deterministic identity, idempotent retry, and exact-revision hash-verified read-back. `tests/al272_78_review_plan_persistence.php` contains 14 authored assertions (NOT_RUN). EXP-202 contains 14 scenarios (NOT_STARTED). PHP lint/tests NOT_RUN; GitHub Actions/CI NOT_INVOKED.


## AL-272-79 — Historical governed review-plan catalog

Added read-only `Analysis/ReviewPlanCatalogService.php`. It enumerates bounded exact-version metadata from the existing Memory Core, fetches every exact revision, independently verifies canonical body hashes and delegates full plan-envelope verification to `ReviewPlanPersistenceService::readExact`. It groups record histories, detects unexpected later revisions against the immutable version-one contract, and reports truncation explicitly. It also enforces a canonical payload byte budget (64 MiB default; 512 MiB maximum). It does not choose a canonical head, mutate records, request approval, dispatch review, or change scientific truth.

Focused test authored: `tests/al272_79_review_plan_catalog.php` (20 assertions; NOT_RUN). EXP-203 contains 20 scenarios (NOT_STARTED). PHP lint/tests NOT_RUN; GitHub Actions/CI NOT_INVOKED.


## AL-272-80 — Temporal review-plan reconciliation

Added read-only `Analysis/ReviewPlanTemporalReconciliationService.php`. It compares each verified exact historical route-plan revision with a newly prepared AL-272-77 route plan. It separates assessment-digest changes, owner-directory and competency-registry changes, obligation additions/removals/modifications, target content changes, owner/competency assignment changes, dependency-path changes, unroutable dossier changes and route readiness changes. Matching uses the stable target ObjectRef key plus requirement ID, not generated obligation IDs.

The catalog now exposes verified exact route-plan snapshots, exact ObjectRefs and Memory Core version provenance (creation time, actor and change reason). Reconciliation enforces comparison-count and canonical-byte budgets, and refuses completeness when the catalog is truncated or historical entries cannot be verified. Differences are observations, not causal proof. No history mutation, scientific truth change, approval, dispatch or canonical promotion occurs.

Focused test authored: `tests/al272_80_review_plan_temporal_reconciliation.php` (29 assertions; NOT_RUN). EXP-204 contains 27 scenarios (NOT_STARTED). PHP lint/tests NOT_RUN; GitHub Actions/CI NOT_INVOKED.


## AL-272-81 — Immutable scientific assessment snapshot

Added `Analysis/ScientificAssessmentSnapshotPersistenceService.php`. It persists the full dependency-impact assessment graph and diagnostics together with exact DID ObjectRefs and hashes, exact dependency-manifest revisions referenced by graph edges, an explicit algorithm artifact manifest, execution parameters and initiating actor. The snapshot uses deterministic identity, idempotent retry, exact-revision hash-verified read-back and bounded payload sizes. Graph node classifications, edge references, path continuity, count consistency, assessment completeness and dependency-manifest provenance are validated before persistence.

The service stores DID references and hashes rather than duplicating external dossier payloads. It uses existing Memory Core APIs only; no new SQL tables, migrations or parallel registries. A verified snapshot is not scientific validation, proof of source publisher authenticity or authorization to execute a review.

Focused test authored: `tests/al272_81_scientific_assessment_snapshot.php` (34 assertions; NOT_RUN). EXP-205 contains 28 scenarios (NOT_STARTED). PHP lint/tests NOT_RUN; GitHub Actions/CI NOT_INVOKED.


## AL-272-82 — Scientific assessment snapshot catalog

Added Analysis/ScientificAssessmentSnapshotCatalogService.php. It enumerates exact Memory Core versions for scientific_assessment_snapshot records, checks enumeration metadata and canonical content hashes, and delegates exact envelope verification to ScientificAssessmentSnapshotPersistenceService::readExact. Verified entries expose compact navigation indexes for exact DID revisions, dependency-manifest revisions and algorithm artifact declarations. The catalog preserves explicitly incomplete assessments, distinguishes failed from unprocessed revisions, detects unexpected appended revision history, and applies bounded revision/byte budgets.

This is a read-only projection over existing Memory Core records. It creates no tables, migrations or parallel knowledge registry; it does not resolve external DID owners to latest, select a canonical assessment, change claim truth, approve, dispatch or authorize execution.

Focused test authored: tests/al272_82_scientific_assessment_snapshot_catalog.php (36 assertions; NOT_RUN). EXP-206 contains 36 scenarios (NOT_STARTED). PHP lint/tests NOT_RUN; GitHub Actions/CI NOT_INVOKED.


## AL-272-83 — Exact external reference resolution audit

Added Analysis/ExactExternalReferenceResolutionAuditService.php. It requires an AL-272-81 exact verified snapshot and derives the complete expected reference set from verified/unresolved DID entries plus exact dependency-manifest references. Owner-adapter observations are matched to four-field ObjectRefs; missing observations are materialized as NOT_ATTEMPTED. Availability, exact identity, expected-vs-observed content hash, and owner-origin evidence are separate dimensions. HTTP outcomes are checked against status semantics. An owner assertion is never counted as cryptographically confirmed.

The service persists a deterministic immutable audit entity in existing Memory Core. It does not perform network requests, redirects, retries, latest-version substitution, scientific validation, truth mutation, approval, dispatch, or execution authorization. No SQL tables or migrations were added.

Focused test authored: tests/al272_83_exact_external_reference_resolution_audit.php (36 assertions; NOT_RUN). EXP-207 contains 36 scenarios (NOT_STARTED). PHP lint/tests NOT_RUN; GitHub Actions/CI NOT_INVOKED.


## AL-272-84 — Owner Resolution Adapter Contract

Added `Analysis/OwnerResolutionAdapterRegistry.php`, implementing the existing `ExactObjectRevisionReader` interface. Owner-specific adapters are injected through trusted configuration and selected only by an exact allow-listed owner ID. The registry accepts only a four-field exact ObjectRef; it rejects URL, endpoint and redirect locators; validates the exact returned ID/type/revision; canonicalizes returned content; recomputes SHA-256; and applies an 8 MiB post-return canonical content limit. Failure status strings are allow-listed and exception messages are not exposed.

The existing `ExactDependentDossierResolver` can consume the registry as an exact reader. No new SQL table, migration or parallel knowledge registry is introduced.

Important boundary: this is not an HTTP/DNS client. Network-backed adapters must independently implement strict endpoint allow-lists, DNS/IP validation and connection pinning, TLS hostname verification, redirect denial, bounded connect/handshake/first-byte/total timeouts, streaming byte limits, read-only operations and credential isolation. The PHP registry cannot pre-empt synchronous adapter code; its byte limit applies after adapter return.

Focused harness: `tests/al272_84_owner_resolution_adapter_registry.php` (24 assertions; NOT_RUN). EXP-208 has 24 scenarios (NOT_STARTED). PHP lint/tests NOT_RUN; GitHub Actions/CI NOT_INVOKED.


## AL-272-85 — Bounded Resolution Attempt Controller

Added `Analysis/BoundedResolutionAttemptController.php`. It performs at most one exact read per invocation and returns a due timestamp instead of sleeping. Retryable diagnostic codes are an explicit allow-list: `OWNER_UNREACHABLE`, `TIMEOUT`, `TEMPORARILY_UNAVAILABLE`. Access denial, not-found/gone, unsupported resolver, malformed response, exact identity mismatch, hash mismatch and unknown failures are terminal.

Each attempt is represented by two immutable Memory Core records in the existing `analysis/owner_resolution_attempts` namespace: an `owner_resolution_attempt_intent` (`ORAI-`) persisted before the adapter call and an `owner_resolution_attempt_outcome` (`ORAO-`) persisted after it. The campaign key binds exact ObjectRef, expected SHA-256, explicit resolution run ID and normalized policy. Backoff uses bounded exponential caps and deterministic hash-derived jitter. The total deadline is anchored to the first intent; late attempts are refused. An intent without an outcome is ambiguous and requires human review; it is never automatically replayed.

No scheduler, sleep, HTTP client, background worker, Retry-After header parsing, SQL table or migration was added. The scheduler/authorized operator must call the controller again when `next_attempt_not_before` is due. The adapter must reapply network policy on each actual read.

Focused harness: `tests/al272_85_bounded_resolution_attempt_controller.php` (42 assertions; NOT_RUN). EXP-209 has 42 scenarios (NOT_STARTED). PHP lint/tests NOT_RUN; GitHub Actions/CI NOT_INVOKED.

Production must supply trusted UTC time to the controller; timestamp syntax validation is not proof of clock authenticity or monotonicity.


## AL-272-86 — Owner Circuit Breaker and Recovery Isolation

Added Analysis/OwnerCircuitBreakerStateService.php. It maintains independent CLOSED / OPEN / HALF_OPEN state per exact owner ID using owner-partitioned namespaces in the existing Memory Core. Each state event is immutable, sequence-addressed and SHA-256 verified. The event chain detects gaps and conflicting writes; a competing writer must re-inspect rather than create a divergent branch.

The service rejects requests while OPEN, enters HALF_OPEN only after the cooldown, and persists bounded unique probe claims before a recovery call. A claimed probe without a recorded outcome is never automatically replayed; it requires human review. A circuit closes only after the configured number of successful probes. Transient availability failures use an explicit allow-list; permanent access/integrity errors do not masquerade as transient outages. Cooldown increases exponentially and is capped. Policy is pinned for the owner's history. Human manual close records actor, reason and health_verified=false.

No network transport, scheduler, retries, automatic owner reassignment, latest-version fallback, SQL table or migration was added. This is an operational availability mechanism only; it does not validate scientific claims or promote knowledge.

Focused harness: tests/al272_86_owner_circuit_breaker_state_service.php (42 assertions; NOT_RUN). EXP-210 has 42 scenarios (NOT_STARTED). PHP lint/runtime tests NOT_RUN; GitHub Actions/CI NOT_INVOKED.


## AL-272-87 — Owner Resolution Admission and Retry Budget Coordinator

Added:
- Analysis/OwnerResolutionAdmissionCoordinator.php
- Analysis/OwnerResolutionAdmissionBudgetService.php
- read-only BoundedResolutionAttemptController::inspectNext() and explicit attempt_executed result field
- tests/al272_87_owner_resolution_admission_coordinator.php
- architecture document 00AR-04_AL-AR04-272-87_OWNER_RESOLUTION_ADMISSION_AND_RETRY_BUDGET_COORDINATOR.md
- EXP-211 with 25 scenarios (NOT_STARTED)

The coordinator preflights the exact campaign, rejects already-completed/waiting/ambiguous attempts without consuming a circuit probe, reserves a shared owner-wide budget, asks AL-272-86 for circuit permission, and only then invokes AL-272-85. AL-272-85 remains the sole retry owner. Only a newly executed exact read is counted as a circuit outcome; recovered results are not counted twice.

The budget ledger uses immutable records in the existing Memory Core and separate UTC-minute quotas for INITIAL (60/min default), RETRY (6/min default), and RECOVERY_PROBE (2/min default). These are initial conservative configuration values, not measured capacity claims. Reservations are not refunded if a later admission step blocks; stale reservations fail closed. No new SQL table or migration was added.

Focused harness: 25 assertions (NOT_RUN). EXP-211: 25 scenarios (NOT_STARTED). PHP lint/runtime tests NOT_RUN; GitHub Actions/CI NOT_INVOKED. The coordinator does not provide a CLOSED-state concurrency semaphore; production caller must enforce an in-flight limit.


## AL-272-88 — Owner In-Flight Gate and Admission Reconciliation

Added:
- Analysis/OwnerInFlightConcurrencyGateService.php
- Analysis/OwnerResolutionAdmissionReconciliationService.php
- Analysis/OwnerResolutionAdmissionCoordinator.php integration
- Memory/MemoryRepository::compareAndSwapRecord() for atomic expected-version appends
- BoundedResolutionAttemptController lifecycle observer checkpoints
- Circuit-breaker CLOSED-state persisted authorization permits
- tests/al272_88_owner_inflight_gate_and_reconciliation.php (26 assertions, NOT_RUN)
- architecture 00AR-04_AL-AR04-272-88_OWNER_INFLIGHT_GATE_AND_ADMISSION_RECONCILIATION.md
- EXP-212 (26 scenarios, NOT_STARTED)

The owner gate permits one in-flight resolution per owner among workers sharing the same SQLite Memory Core database. Every state transition is a CAS revision with a verified event hash chain and monotonically increasing local fencing generation. No automatic TTL takeover is allowed. A verified immutable outcome can reconcile circuit bookkeeping and release the gate without network access; an intent without outcome quarantines the owner. Pre-dispatch release requires explicit supervisor attestation. CLOSED-state circuit outcomes now require a persisted admission permit.

Important boundary: separate SQLite files on different hosts are not coordinated, and the external owner does not yet enforce the local fencing token. No new SQL table or schema migration was added. PHP lint/runtime tests NOT_RUN; multi-process race tests NOT_RUN; CI NOT_INVOKED.
## AL-AR04-272 — Typed Latent-Candidate and Model-Comparison Preflight

`Analysis\\AL123LatentCandidateComparisonPreflightCompiler` implements a deterministic contract preflight for AL-122-07/08. It verifies the sealed AL-271 case, reproducible residual evidence and digest, exact source observation/variable/unit/time lineage, explicit residual-pattern and common-dependence assessments, cleared measurement/selection audits, typed candidate proposals, domain basis, assumptions, influence paths and falsifiable observable implications.

It requires a no-latent baseline and candidate models evaluated on the same target, observed-variable set, model class, preprocessing, loss and residual-set digest. MDL requires explicit encoding and complexity-penalty references; Bayesian score requires prior and likelihood references; predictive methods require metric and split-strategy references. Candidate generation must not use holdout; the holdout is frozen before generation and sealed until final evaluation.

The compiler does NOT calculate correlation/covariance, fit models, compute MDL/likelihood/posterior scores, rank models, infer causal structure, declare a latent entity, select/authorize experiments, mutate models or promote knowledge. Output status is `READY_FOR_GOVERNED_AL122_07_08_REVIEW`, `NOT_EXECUTED`, `NOT_COMPUTED`, `PROPOSAL_ONLY`.

Focused harness: 81 assertions authored (39 check assertions + 42 rejection scenarios), NOT RUN. EXP-148: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN.

See [AL-272 architecture](../docs/architecture/AL-AR04-272/00AR-04_AL-AR04-272_LATENT_CANDIDATE_COMPARISON_PREFLIGHT.md) and [EXP-148](../docs/experiments/148_AL272_LATENT_CANDIDATE_COMPARISON_PREFLIGHT_VALIDATION_PLAN.md).

## AL-AR04-272 — Evidence-Linked Latent Common-Cause Candidate Registry

`Analysis\\AL122LatentCommonCauseCandidateRegistryCompiler` implements a narrow executable boundary of AL-122-07. It accepts only a digest-verified AL-271 intake and only cases marked `READY_FOR_AL122_REVIEW_ONLY`. Candidate proposals must be externally supplied from a declared domain mechanism record, independent source or expert review; the compiler never invents a hidden factor from AL-270 coverage gaps or AL-271 co-occurrence.

Every proposal requires at least two exact observed dimensions, a hypothesized influence path for each target, a declared temporal position, falsifiable implications, and resolvable domain evidence references. Every path must cite one of the proposal's evidence refs. Evidence provenance and independence groups are counted as declarations, not treated as truth or statistical independence.

Candidates are kept unranked. AL-122-08 comparison is NOT PERFORMED. No causal edge, latent entity, experiment authorization, World Model mutation or knowledge promotion occurs. AL-131 governance and AL-130/AL-041 specialist reviews remain required; AL-164 and AL-210 retain their conditional downstream roles.

Focused harness: 50 assertions authored (30 direct checks + 20 rejection scenarios), NOT RUN. EXP-148: 40 scenarios, NOT_STARTED. PHP lint, full suite and CI NOT RUN.

See [AL-272 architecture](../docs/architecture/AL-AR04-272/00AR-04_AL-AR04-272_LATENT_COMMON_CAUSE_CANDIDATE_REGISTRY.md) and [EXP-148](../docs/experiments/148_AL272_LATENT_COMMON_CAUSE_CANDIDATE_REGISTRY_VALIDATION_PLAN.md).
