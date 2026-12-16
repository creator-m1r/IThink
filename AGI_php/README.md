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
- **ProcessorId** enum: 12 processors (input, interpret, model, alt, predict, verify, workspace, decide, memory, meta, conflict, reachability)
- **Prediction** class: mandatory fields horizon, observable, threshold, alternatives, safeTest, fixationTime, confidence, deferredReason, formulateAt, statement
- **Router** / **RouterPolicy**: ranked processor selection with pair rules (Verify/Alt, Model/Alt), RPE functional
- **ActionSelector**: base candidates A1 (preferred/collect_data/defer/alternative/keep_as_is/change_goal); A3 RPE; A4 explore/exploit; A5 SwitchIn
- **TickCard**: 23 core fields + extension fields (goalStack, optionId, predictionStatus, outcomeType, modelVersion, confidence, conflicts, stopCondition, authority, reversibility)
- **OutcomeType** / **PredictionStatus** / **ConfidenceValue** — see enums above
- **CompareOutcome** enum: Match / Partial / Divergence / Incomparable

## Installation

```bash
cd /Users/sergejstepovoj/Desktop/IThink/AGI_php
composer install  # installs php dependencies (mbstring)
```

Or run without Composer: the minimal PSR-4 autoloader (`src/autoload.php`) maps `IThink\AgiPhp\*` → `src/`.

## CLI Usage

```bash
# Run one tick with lemmas
php bin/ithink.php tick --goal "Почему не рендерится 3D?" \
  --criterion "найдена причина и предложено исправление" \
  --lemmas '[{"id":"L-1","formulation":"OpenGL контекст не создаётся","type":"O","source":"log.txt"}]'

# Run demo (3-tick sequence)
php bin/ithink.php demo

# Help
php bin/ithink.php help

# 00BC §6 vertical slice (synthetic fixture: forecast → error → diagnosis →
# candidate → holdout/regression → governance, active model unchanged without approval)
php bin/ithink.php slice
php bin/ithink.php slice --output text

# Full test suite (81 checks: core tick + AL-74…129 modules + §6.4 failure scenarios)
php tests/run.php
```

## File Layout (AGI_php)

```
AGI_php/
├── composer.json          # PSR-4 manifest, php>=8.1, ext-mbstring
├── composer.lock          # generated by composer install
├── src/
│   ├── autoload.php       # minimal PSR-4 autoloader
│   ├── Primitive.php      # enum Primitive: 15+8
│   ├── Lemma.php          # Lemma + enums LemmaType, LemmaLayer (3 layers)
│   ├── GoalStack.php      # GoalRecord (7 fields) + hierarchical GoalStack
│   ├── Workspace.php      # WsItem (score 0..2) + Workspace: active/deferred/broadcast; cap 5; chunking
│   ├── TickCard.php       # 23-field tick card + extension fields; enums OutcomeType/PredictionStatus/ConfidenceValue
│   ├── PredictiveLoop.php # Prediction + PredictiveLoop P1–P7, observe+compare+error+patch+escalate
│   ├── Router.php         # ProcessorId registry + Router R1–R5 + ActionSelector Go/NoGo/RPE/explore-exploit
│   ├── ConfidenceAssessor.php # 63 Phase A–E (qualitative, no fake probability)
│   ├── ConflictAnalyzer.php # 103 Phases A–G (MCS, source localization, explanations)
│   ├── Contracts.php        # 74 typed operation contracts + G74-E01..E09 checker
│   ├── Provenance.php       # 75 transformation ledger, loss register, lineage (G75-E01..E10)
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
│   └── VerticalSlice.php    # 00BC §6 fixture orchestrating all of the above on one tick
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
| 00BC §6 | `VerticalSlice.php` + `slice` CLI | §6.1 scenario, §6.3 artifacts (unused parts explicit `NOT_REQUIRED`), §6.5 criteria checked |

Specified in the repository, **not yet implemented in PHP** (declared scope boundary;
normative texts remain untouched in `docs/`, per `ITHINK_NO_SIMPLIFICATION = TRUE`):

- Recipes 107 (episode linking), 113–127 (agency attribution, persistent intention,
  scenario branches, novelty, symbol grounding, relation networks, induction, meta-rules,
  representations, thinking operators, estimand compilation, skill lifecycle, world-model
  sufficiency, spatiotemporal representation, affordances) — runtime registrations
  00BB §§23, 29–43. AL-127 affordance is consumed as a blocking input by AL-128.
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
- Recipes 107, 113–127 and AL-130…158 are registered above as specified-not-implemented;
  they are not silently absent — same rule as `NOT_REQUIRED` participants in the slice trace.

## License

MIT (see composer.json).