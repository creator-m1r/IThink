# AL-AR04-363 — Post-Recovery Research Episode Continuity & Protocol Integrity Audit

**ID:** AL-AR04-363  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-362  
**Research:** 62  
**Normative invariant:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Назначение

AL-363 defines a read-only cross-owner assurance audit that determines whether an interrupted scientific inquiry can safely and faithfully continue after recovery, whether it must resume only after owner review, whether its state is unknown, or whether the next work is an independent replication rather than a continuation.

The central question:

**Can the unified cognitive system reconstruct exactly what it was investigating, what it had assumed, what evidence it had acquired and processed, which protocol was frozen, what experiment actually executed, which outcomes had been exposed, which analyses were planned or performed, and what remains unresolved—without silently rewriting the research history?**

The audit covers:
- ResearchEpisode identity, research question, objectives, scope and open subquestions;
- competing hypothesis versions, null alternatives, assumption contexts and dependency foundations;
- evidence identity, provenance, source independence and acquisition/processing/review frontiers;
- CognitiveTrace, execution manifests, checkpoints and replay boundaries;
- preregistration, protocol and analysis-plan versions, amendments and data-exposure chronology;
- experiment/run/acquisition identity, idempotency, partial execution and instrument state;
- raw data integrity, observation quality, partial/censored/late/negative outcomes;
- analysis code, environment, seeds, input hashes, planned vs actual analysis and outcome exposure;
- competing-hypothesis matrix coverage, belief revision lineage and persistent hypothesis memory;
- untested falsifiers, unresolved contradictions, pending analysis and open questions;
- source/schema/environment compatibility and the exact next-step scope;
- continuation vs independent replication;
- blockers and owner-specific re-entry requirements.

AL-363 does not generate research questions or hypotheses, manage hypothesis lifecycle, design experiments, execute tools, resume experiments, analyze outcomes, revise beliefs or authorize interventions.

## 2. Existing architecture and non-duplication

Repository inspection reviewed AL-040, AL-130, AL-131, AL-137, AL-231, AL-272-39, AL-360, AL-361, AL-362 and ALG-LOGIC-004 / Persistent Hypothesis and Evidence Memory.

| Existing owner | Canonical responsibility | AL-363 boundary |
|---|---|---|
| AL-040 | Adaptive exploration, experimental design, hypothesis discrimination, execution idempotency and safe interruption | Consumes design/execution/checkpoint receipts; does not resume or execute |
| AL-130 | CognitiveTrace, provenance, execution manifests, deterministic replay and decision audit | Consumes trace/replay evidence; does not construct canonical traces |
| AL-131 | Epistemic self-audit, claims/evidence/dependencies and governed belief revision | Consumes revision and dependency records; does not update beliefs |
| AL-137 | Scientific discovery, research questions, hypotheses, preregistration, experiment and theory lifecycle | Consumes inquiry and scientific lifecycle records |
| AL-231 | Competing-hypothesis analysis and evidence matrix | Consumes matrix snapshots and coding coverage |
| AL-272-39 | Scientific inquiry, immutable protocol, amendments, confirmatory/exploratory distinction and result interpretation | Consumes protocol and analysis contracts |
| AL-360 | Recovered cognitive state and operational re-entry | Supplies recovery boundary |
| AL-361 | Observation source epochs, event-time and evidence frontiers | Supplies observation continuity |
| AL-362 | Historical forecast evaluation and prospective forecast reuse | Supplies forecast continuity where research claims depend on forecasts |
| ALG-LOGIC-004 | Immutable hypothesis versions, atomic evidence, evidence links, matrix snapshots and append-only events | Consumes persistent hypothesis/evidence memory receipts |

**No second research workflow, hypothesis ledger, experiment runner, evidence store, protocol manager, belief revision engine, executor, or approval gate is authorized.**

## 3. Архитектурный пробел

Existing specifications describe scientific discovery, preregistration, adaptive experiments, hypothesis assessment, checkpoint/resume and persistent evidence memory. However, the post-recovery boundary spans all these owners simultaneously.

A research episode can be internally recoverable at one layer but epistemically unsafe at another:
- the research question is restored, but the active hypothesis version is not;
- a hypothesis is present, but its assumptions or defeaters are missing;
- evidence was acquired but not persisted, or persisted but not reviewed;
- an instrument operation may have executed even though the runtime received no response;
- a preregistered protocol is restored, but a later amendment or outcome-data exposure is missing;
- an experiment checkpoint is valid, but the hardware/environment changed;
- analysis output exists, but its input data or code version is unknown;
- an apparent negative result is actually censored or partially observed;
- the system resumes a test that already executed, creating duplicate or hazardous effects;
- a continuation is mislabeled as an independent replication, or vice versa.

AL-363 is the cross-owner assurance boundary. It audits the exact state and next-step eligibility; canonical owners continue to own their respective state transitions.

## 4. Research basis and engineering interpretation

Research 62 transfers:
1. Reproducibility and replicability are different: resuming the same interrupted run is not an independent replication.
2. Preregistration and analysis plans help distinguish confirmatory from exploratory reasoning, but do not guarantee design validity.
3. Protocol changes should be disclosed as amendments, with the original protocol preserved.
4. Assumption-based truth maintenance preserves multiple conditional conclusions and avoids collapsing incompatible assumption contexts.
5. Research transparency requires preserving question, rationale, hypotheses, design, data, analysis, software and deviations.
6. A protocol may be amended for justified reasons; the immutable historical record is not a prohibition on adaptation.

The engineering transfer is a read-only continuity audit, not a claim that IThink reproduces scientific cognition or guarantees reproducible results.

## 5. Термины

- **ResearchEpisode:** versioned inquiry identity spanning a research question, hypotheses, evidence, protocols, runs, analyses, results and open questions.
- **ResearchQuestion:** scoped question with objectives, operational variables, answerability assumptions and unresolved parts.
- **HypothesisVersion:** immutable version of a testable explanatory proposition, predictions, assumptions, scope and falsifiers.
- **AssumptionContext:** explicit set of assumptions under which a conclusion or hypothesis is supported.
- **EvidenceFrontier:** separate acquired, persisted, ingested, processed, reviewed and interpreted positions.
- **Preregistration:** immutable pre-outcome protocol/analysis-plan record.
- **ProtocolAmendment:** append-only change record with rationale, time, author and data-exposure disclosure.
- **OutcomeExposure:** evidence that a researcher or process inspected outcome data, including partial summaries or indirect exposure.
- **ExperimentRun:** unique execution identity for one actual experiment attempt.
- **Continuation:** further work on the same research/run lineage from a verified checkpoint.
- **Replication:** independent run with its own execution identity, observations and provenance.
- **ResearchReentryReadiness:** bounded assurance that a specified next step is sufficiently reconstructable and compatible; not permission to execute it.

## 6. Input contract

Every AL-363 case pins:
1. AL-360 recovery receipt, Cognitive Identity, Runtime Epoch and recovery scope.
2. ResearchEpisode stable ID/version and owner lifecycle receipt.
3. Research question, objective, scope, subquestions and unresolved parts.
4. Hypothesis IDs/versions, assumption contexts, predictions, falsifiers and dependencies.
5. Evidence IDs/hashes, source versions, acquisition methods, transformations, rights and independence groups.
6. AL-361 source bridge, source epochs, event/arrival times and acquired/persisted/ingested/processed frontiers.
7. AL-130 CognitiveTrace, execution manifest, checkpoint, replay boundary and causal event references.
8. AL-137 research lifecycle, preregistration, hypothesis and scientific report records.
9. AL-040 experiment design, run/acquisition IDs, idempotency keys, stop-state and execution receipts.
10. AL-272-39 protocol, analysis-plan, amendment, deviation and outcome-exposure records.
11. AL-231 matrix snapshots, cells, coding rationales and missing assignments.
12. AL-131 belief/knowledge revision events, evidence dependencies and approval receipts.
13. ALG-LOGIC-004 hypothesis versions, evidence links, matrix snapshots and append-only event history.
14. Raw data hashes, measurement quality, partial/censored/late/negative outcome classifications.
15. Analysis code, environment, seed, input hashes, outputs and exposure chronology.
16. Current schema, software, model, source and instrument compatibility evidence.
17. Exact proposed next step, consumer and required owner approvals.
18. Before/after hashes for every canonical object in scope.

Missing inputs remain UNKNOWN. The audit must not reconstruct absent protocol versions or outcome exposure by guessing from current files.

## 7. Formal model

Let:
- (R_v) — immutable ResearchEpisode version;
- (Q_v) — research question and scope version;
- (H_v) — hypothesis portfolio and exact hypothesis versions;
- (A_i) — assumption context for hypothesis/conclusion (i);
- (E) — evidence registry and source provenance;
- (F_E) — evidence acquisition/persistence/ingestion/processing/review frontiers;
- (P_v) — immutable preregistration/protocol version;
- (P_a) — append-only amendment sequence;
- (X_r) — exact experiment/run/acquisition state;
- (C_p) — checkpoint and replay boundary;
- (D_a) — analysis plan, execution and outcome exposure history;
- (M_h) — competing-hypothesis matrix and evidence coding;
- (K_r) — canonical knowledge/belief revision history;
- (V) — current environment/schema/source compatibility;
- (N) — exact proposed next step.

The audit returns a bounded status:

[
RC(R_v,N) in {CONTINUABLE, CONTINUABLE_WITH_REVIEW,
BLOCKED, STATE_UNKNOWN, REPLICATION_REQUIRED,
OWNER_DECISION_REQUIRED}
]

A positive continuation finding requires:
- stable episode and hypothesis/protocol lineage;
- sufficient evidence and trace continuity for the exact next step;
- known experiment execution state and no unresolved duplicate-execution risk;
- valid checkpoint/replay boundary where continuation depends on a partial run;
- known outcome exposure and protocol amendment history;
- compatible source/schema/environment;
- no unresolved blocker requiring canonical owner decision;
- all required safety, ethics, operator and instrument gates handled by their owners.

A positive audit finding is not an execution authorization. It is scoped to one exact next step and one pinned state snapshot.

## 8. Continuity status semantics

- **CONTINUABLE:** exact next step is reconstructable and no audit blocker remains.
- **CONTINUABLE_WITH_REVIEW:** continuation may be possible, but a named owner review or protocol amendment decision is required first.
- **BLOCKED:** known incompatibility, integrity failure, duplicate-execution risk or missing mandatory prerequisite blocks the next step.
- **STATE_UNKNOWN:** canonical state cannot establish whether the run/protocol/evidence is complete or partial.
- **REPLICATION_REQUIRED:** the original run cannot be continued as the same run; an independent replication may be designed as a new run by its owner.
- **OWNER_DECISION_REQUIRED:** a substantive scientific, ethical, safety, protocol or epistemic judgment belongs to another owner or authorized human.

These are audit findings, not lifecycle states written back to the research episode.

## 9. Алгоритмы AL363.01–AL363.36

### AL363.01 — Pin recovery and inquiry scope

Bind AL-360 recovery receipt, Cognitive Identity, Runtime Epoch, research episode ID/version and exact inquiry consumer scope.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.02 — Inventory active and interrupted episodes

Enumerate research episodes active, paused, awaiting data, awaiting analysis, blocked, or partially executed at interruption.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.03 — Resolve stable episode identity

Verify stable ResearchEpisode ID, version, parent/child inquiry links, creation time, owner and immutable history.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.04 — Reconstruct research-question lineage

Pin original question, objective, scope, subquestions, operational variables and unresolved parts; detect silent reformulation.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.05 — Reconcile hypothesis portfolio

Enumerate competing hypothesis IDs/versions, candidate alternatives, null hypotheses, falsifiers and lifecycle receipts from canonical owners.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.06 — Reconstruct assumption contexts

Bind each hypothesis/conclusion to its explicit assumption set and dependency foundation; keep incompatible contexts separate.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.07 — Verify evidence dependency closure

Resolve support, defeater, assumption, derivation and provenance references for each claim/hypothesis without inferring truth.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.08 — Reconcile evidence acquisition frontiers

Compare acquired, persisted, ingested, processed, reviewed and linked evidence frontiers across AL-361 and canonical ledgers.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.09 — Verify evidence identity and provenance

Check stable evidence IDs, source/version, hash, acquisition method, transformations, rights and source-independence groups.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.10 — Reconcile CognitiveTrace continuity

Bind AL-130 trace, execution manifest, causality, replay boundary and checkpoint to the episode's exact work.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.11 — Inventory preregistration and protocol versions

Enumerate immutable preregistration, protocol, analysis plan, hypotheses, outcomes, stopping rules and hashes.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.12 — Verify protocol chronology

Check that protocol freeze precedes outcome exposure and that each version's timestamp and clock domain are supported.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.13 — Reconcile protocol amendments

Enumerate append-only amendments, authors, rationale, timestamps, inspected evidence, outcome exposure and confirmatory/exploratory impact.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.14 — Detect silent protocol substitution

Compare executed protocol and analysis plan with preregistered hashes; identify any overwrite or unreported substitution.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.15 — Classify confirmatory and exploratory work

Verify each analysis/test has an explicit epistemic mode and that post-hoc discovery is not represented as a preregistered prediction.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.16 — Reconcile experiment execution identity

Bind experiment/run/acquisition IDs, idempotency keys, instrument state, operator and execution receipts.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.17 — Resolve interrupted execution state

Consume AL-040/036 canonical state: NOT_STARTED, STARTED, UNKNOWN, PARTIAL, SAFE_STOP, COMPLETED, FAILED or INVALID; do not infer from timeout.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.18 — Verify checkpoint and resume boundary

Check checkpoint identity, completed steps, in-flight operations, input frontier, environment and replay determinism.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.19 — Detect duplicate execution risk

Check whether a retry could repeat an already executed or externally effective experiment; route ambiguity to the executor owner.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.20 — Reconcile raw data and observation status

Check raw-data hashes, acquisition source epochs, event/arrival times, partial capture, quality, calibration and AL-361 continuity.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.21 — Classify incomplete and negative outcomes

Keep NOT_OBSERVED, PENDING, CENSORED, PARTIAL, INVALID, FAILED, NULL, NEGATIVE and CONTRADICTORY distinct.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.22 — Reconcile analysis execution and exposure

Pin analysis code/environment/seed, input data hashes, execution receipts, intermediate outputs and whether outcome data were inspected.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.23 — Audit planned versus actual analysis

Compare planned analyses, exclusion rules, transformations, stopping rules and actual operations; route deviations without rewriting plan.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.24 — Verify unresolved questions and falsifiers

Enumerate open questions, untested predictions, counterexamples, missing evidence and explicit falsification conditions.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.25 — Reconcile competing-hypothesis matrix

Check AL-231 matrix version, hypothesis/evidence coverage, missing cells, coding rationale, coder identity and matrix completeness.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.26 — Reconcile belief and knowledge revisions

Consume AL-131 revision events, before/after states, evidence references, approval and semantic diff; do not update beliefs.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.27 — Verify persistent hypothesis memory

Check ALG-LOGIC-004 immutable hypothesis versions, evidence links, matrix snapshots, append-only events and current-head consistency.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.28 — Detect dangling and orphaned research artifacts

Find missing protocol, evidence, trace, experiment, analysis, hypothesis or result references and unresolved lineage edges.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.29 — Check source, schema and environment compatibility

Compare current source epochs, data schema, code, software, hardware, model and measurement configuration with episode requirements.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.30 — Separate continuation from replication

Determine whether the next operation continues the same run from a valid checkpoint or creates an independent replication with a new run identity.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.31 — Determine research re-entry readiness

Evaluate whether the exact next step is sufficiently specified, state-consistent, evidence-grounded and compatible with current context.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.32 — Route blockers to canonical owners

Map protocol, hypothesis, evidence, execution, safety, ethics, source and analysis blockers to their owner subsystems.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.33 — Build transient research continuity graph

Connect question, hypothesis versions, assumptions, evidence, preregistration, amendments, runs, analysis, results, open questions and owner receipts.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.34 — Compare independent state representations

Cross-check research ledger, trace, protocol registry, experiment executor, evidence store and hypothesis memory; preserve conflicts.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.35 — Verify audit non-mutation

Compare before/after hashes for question, hypotheses, evidence, protocol, experiment, analysis, results and belief revisions.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

### AL363.36 — Issue research continuity assurance receipt

Publish bounded status CONTINUABLE, CONTINUABLE_WITH_REVIEW, BLOCKED, STATE_UNKNOWN, REPLICATION_REQUIRED or OWNER_DECISION_REQUIRED with proof and scope.

**Выход:** read-only finding pinned to ResearchEpisode ID/version, exact run and protocol revisions, hypothesis/evidence lineage, recovery receipt, consumer next-step scope and canonical owner receipts.

## 10. Инварианты INV363-01–INV363-44

- **INV363-01:** AL-363 is a read-only cross-owner research continuity audit, not a research workflow or hypothesis manager.
- **INV363-02:** Every research episode has a stable identity and immutable version lineage.
- **INV363-03:** Research question, objectives, scope and subquestions are versioned and never silently reformulated.
- **INV363-04:** Question identity is distinct from each hypothesis identity and version.
- **INV363-05:** All competing hypotheses, including null and rejected candidates, remain historically discoverable.
- **INV363-06:** Each hypothesis and derived conclusion preserves its explicit assumption context.
- **INV363-07:** Incompatible assumption contexts are not merged into one unqualified conclusion.
- **INV363-08:** Support, defeater, assumption and derivation dependencies remain explicit.
- **INV363-09:** Provenance records origin and transformation, not truth.
- **INV363-10:** Evidence acquisition, persistence, ingestion, processing, review and interpretation are distinct frontiers.
- **INV363-11:** Missing evidence is not converted into evidence of absence.
- **INV363-12:** Evidence IDs, hashes, source versions and transformation lineage remain verifiable.
- **INV363-13:** Source-independence groups are preserved; multiple copies of one source do not become independent evidence.
- **INV363-14:** CognitiveTrace and execution manifest remain bound to the exact research episode and run.
- **INV363-15:** Preregristration/protocol versions are immutable once frozen.
- **INV363-16:** Protocol freeze chronology and outcome-data exposure are auditable.
- **INV363-17:** Every protocol amendment is append-only and records author, time, rationale and prior data exposure.
- **INV363-18:** An amendment never overwrites the original preregistration or analysis plan.
- **INV363-19:** Confirmatory and exploratory analyses remain explicitly distinct.
- **INV363-20:** Post-hoc analyses are not relabeled as preregistered predictions.
- **INV363-21:** Experiment/run/acquisition IDs and idempotency keys are unique within their declared namespace.
- **INV363-22:** Tool timeout or missing response does not imply that an experiment did not execute.
- **INV363-23:** Unknown execution state blocks unsafe retry until canonical executor evidence resolves it.
- **INV363-24:** Checkpoint identity, completed work and in-flight effects are explicit.
- **INV363-25:** Continuation from checkpoint and independent replication use different run identities.
- **INV363-26:** Raw observations and negative/null outcomes are retained with quality and provenance.
- **INV363-27:** Partial, censored, invalid, failed, null and contradictory outcomes remain distinct.
- **INV363-28:** Analysis code, environment, seed, input hashes and outputs are pinned for computational reproduction.
- **INV363-29:** Planned vs actual analysis differences are recorded as deviations, not silently normalized.
- **INV363-30:** Untested falsifiers and unresolved questions remain visible after recovery.
- **INV363-31:** Competing-hypothesis matrix cells and missing assignments are preserved.
- **INV363-32:** Belief revisions are consumed from AL-131; AL-363 does not assign statuses or update beliefs.
- **INV363-33:** Persistent hypothesis memory history is append-only and current-head conflicts remain visible.
- **INV363-34:** Dangling artifact references block a complete continuity verdict.
- **INV363-35:** Changed source epoch, schema, software or measurement configuration triggers compatibility review.
- **INV363-36:** Re-entry readiness is not permission to execute experiments or interventions.
- **INV363-37:** Safety, ethics, operator and instrument permissions remain with their canonical owners.
- **INV363-38:** Conflicting state representations are preserved and routed, not resolved by recency alone.
- **INV363-39:** Unknown state remains UNKNOWN; no optimistic completion or false failure is inferred.
- **INV363-40:** AL-363 does not generate hypotheses, design experiments, run tools, resume experiments or analyze results.
- **INV363-41:** AL-363 does not mutate questions, hypotheses, evidence, protocols, runs, analyses, results or beliefs.
- **INV363-42:** Before/after hashes establish audit non-mutation.
- **INV363-43:** Identical pinned inputs and owner receipts produce deterministic assurance findings.
- **INV363-44:** Every verdict is bounded to exact episode/run/protocol/hypothesis versions and next-step scope.
- **INV363-45:** Research continuity assurance does not prove scientific truth or guarantee reproducibility/replicability.

## 11. Десять временных read-only projections

### 1. RecoveryInquiryBoundaryProjection

AL-360 recovery receipt, Cognitive Identity, Runtime Epoch, episode IDs and exact consumer scope. Временная read-only projection; не canonical store.

### 2. ResearchQuestionAndHypothesisLineageProjection

question/subquestion versions, competing hypotheses, assumption contexts and lifecycle receipts. Временная read-only projection; не canonical store.

### 3. EvidenceFrontierAndProvenanceProjection

acquired/persisted/ingested/processed/reviewed frontiers, evidence IDs, hashes and source lineage. Временная read-only projection; не canonical store.

### 4. CognitiveTraceAndCheckpointProjection

AL-130 trace, execution manifest, checkpoint, replay boundary and in-flight effects. Временная read-only projection; не canonical store.

### 5. PreregistrationAndAmendmentProjection

immutable protocol/analysis plan versions, chronology, amendments and outcome-data exposure. Временная read-only projection; не canonical store.

### 6. ExperimentRunAndExecutionStateProjection

run/acquisition IDs, idempotency keys, partial execution and canonical executor state. Временная read-only projection; не canonical store.

### 7. RawOutcomeAndAnalysisExposureProjection

raw data integrity, observation status, event time, analysis environment and exposure history. Временная read-only projection; не canonical store.

### 8. CompetingHypothesisAndBeliefRevisionProjection

AL-231 matrix coverage, AL-131 revision events and persistent hypothesis memory. Временная read-only projection; не canonical store.

### 9. OpenQuestionsAndReentryBlockersProjection

untested falsifiers, pending analyses, compatibility gaps, safety/ethics and owner blockers. Временная read-only projection; не canonical store.

### 10. ResearchContinuityAssuranceReceipt

bounded continuation/replication/blocker verdict, owner routes, scope and non-mutation proof. Временная read-only projection; не canonical store.

## 12. Cross-owner reconciliation matrix

| Boundary | Canonical owner | Required evidence |
|---|---|---|
| Cognitive recovery | AL-360 | recovery receipt, identity, epoch, restored state |
| Source/evidence continuity | AL-361 | source epoch, cursor/frontier, event time, calibration |
| Research question and scientific lifecycle | AL-137 / AL-272-39 | question, objective, inquiry lifecycle, protocol and analysis plan |
| Hypothesis and belief revision | AL-131 | immutable claims, dependencies, revision events and approvals |
| Hypothesis alternatives | AL-231 | matrix snapshot, evidence cells, coding rationale and coverage |
| Experiment design and execution | AL-040 / AL-036 | design, run IDs, idempotency, execution state, checkpoint and stop state |
| Provenance and replay | AL-130 | trace, manifest, event causality, replay boundary and hashes |
| Persistent hypothesis/evidence memory | ALG-LOGIC-004 | versions, evidence, links, matrix snapshots and append-only events |
| Forecast dependencies | AL-362 | historical forecast and prospective reuse findings |
| Safety, ethics and external permissions | canonical safety/operator/instrument owners | required approvals, permissions, stop conditions and safe-state evidence |

## 13. Protocol integrity and outcome exposure

The audit must distinguish:
- original preregistered protocol;
- each immutable protocol version;
- append-only amendments;
- analysis plan versions;
- actual analyses performed;
- exploratory analyses;
- data exposure before an amendment;
- outcomes already observed before recovery;
- outcomes not yet observed;
- outcomes acquired but not persisted or reviewed.

A protocol amendment after outcome exposure is not automatically invalid. It must be visible, justified and classified under the canonical protocol owner. The original protocol remains immutable. No post-hoc analysis may be represented as a preregistered prediction.

Outcome exposure includes more than reading a final result: inspecting raw measurements, dashboards, partial summaries, model outputs, alerts or indirect reports may affect the confirmatory/exploratory status. The audit consumes explicit exposure records; if exposure cannot be established, the status remains UNKNOWN rather than assuming no exposure.

## 14. Interrupted execution, checkpoints and idempotency

A missing tool response, process timeout or lost network acknowledgement does not prove that the experiment did not execute.

The audit verifies:
- unique experiment/run/acquisition identity;
- idempotency key and operation namespace;
- canonical executor state;
- instrument or environment state;
- external side effects already produced;
- completed, in-flight and not-yet-started steps;
- checkpoint integrity and exact input frontier;
- replay determinism and non-replayable operations;
- safe stop and residual state;
- whether a retry can repeat an intervention or produce duplicate data.

If the execution state is UNKNOWN, AL-363 returns STATE_UNKNOWN or BLOCKED and routes to the executor owner. It never retries, resumes, restarts or assumes non-execution.

## 15. Continuation vs replication

**Continuation** preserves the same research episode and, where applicable, the same experiment run identity. It resumes only from a verified checkpoint whose completed and in-flight operations are known.

**Replication** creates a new run identity, new acquisition IDs, new raw data lineage and a new execution record. It may reuse a protocol version or create a documented amendment, but it is not the same experiment run.

If the original run is irrecoverably incomplete or invalid, AL-363 can report REPLICATION_REQUIRED. It does not create or execute the replication.

## 16. Hypothesis and evidence continuity

The audit preserves:
- all hypothesis versions and lifecycle events;
- assumptions under which each hypothesis and derived conclusion holds;
- support, defeater, neutral and unknown evidence relations;
- evidence provenance and source independence;
- missing matrix cells and incomplete coding;
- contradictions and alternative explanations;
- all prior belief revision events and rationales;
- untested falsifiers and predictions;
- unresolved questions and pending analyses.

A hypothesis does not become false because a test was interrupted. A hypothesis does not become supported because a result was unavailable. A missing evidence record is not negative evidence. Any lifecycle or belief change remains with AL-131/137/231 and authorized human review where required.

## 17. Output contract

Read-only Research Episode Continuity Assurance Receipt:
- ResearchEpisode ID/version and recovery operation;
- Cognitive Identity, Runtime Epoch and exact audit scope;
- question/objective/subquestion versions;
- hypothesis portfolio, exact versions and assumption contexts;
- evidence IDs, provenance, independence and frontiers;
- CognitiveTrace, execution manifest and checkpoint references;
- preregistration/protocol/analysis-plan hashes and amendments;
- outcome-data exposure chronology;
- experiment/run/acquisition IDs, idempotency and execution state;
- raw-data integrity, observation and outcome classifications;
- planned vs actual analysis and deviations;
- AL-231 matrix coverage and AL-131 revision lineage;
- persistent hypothesis/evidence memory integrity;
- open questions, untested falsifiers and unresolved contradictions;
- schema/source/environment/instrument compatibility;
- exact proposed next step and owner blockers;
- bounded continuity status and rationale;
- continuation vs replication distinction;
- required owner/human/safety/ethics approvals;
- before/after non-mutation proof;
- explicit `research_question_mutation_authorized=false`, `hypothesis_mutation_authorized=false`, `evidence_mutation_authorized=false`, `protocol_mutation_authorized=false`, `experiment_execution_authorized=false`, `analysis_execution_authorized=false`, `belief_revision_authorized=false`, `external_intervention_authorized=false`.

## 18. Acceptance criteria

- ResearchEpisode identity and version lineage are stable and verifiable.
- Research question, objectives, scope and subquestions are preserved.
- Competing hypotheses and their assumption contexts remain distinct.
- Evidence provenance, source independence and all frontiers are reconciled.
- CognitiveTrace and execution manifests bind to the exact episode and run.
- Preregistration and protocol versions are immutable.
- Amendments preserve rationale, time, author and outcome exposure.
- Confirmatory and exploratory work remain distinguishable.
- Tool timeout is not interpreted as non-execution.
- Unknown execution state blocks unsafe retry.
- Checkpoint and in-flight effects are explicit.
- Continuation and independent replication have distinct run identities.
- Raw, partial, censored, late, invalid, null and negative outcomes remain distinct.
- Analysis code/environment/seed/data hashes are pinned.
- Planned vs actual analysis deviations remain visible.
- Open questions and untested falsifiers survive recovery.
- Competing-hypothesis matrix coverage and missing cells are preserved.
- Belief revisions are consumed from canonical owners, never generated by AL-363.
- Dangling references and cross-owner conflicts are detected.
- Current schema/source/environment changes trigger compatibility review.
- Re-entry readiness is not treated as execution permission.
- Before/after hashes establish non-mutation.

## 19. EXP-276 — 84 scenarios

The full scenario set T276-001–T276-084 is in `docs/experiments/276_AL363_POST_RECOVERY_RESEARCH_EPISODE_CONTINUITY_VALIDATION_PLAN.md`.

## 20. Maturity and implementation boundary

**L1 — current:** Research 62, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections and EXP-276 plan.

**L2 — before implementation:**
1. Owner review by AL-040/036/130/131/137/231/272-39/360/361/362 and ALG-LOGIC-004 maintainers.
2. Inspect real ResearchEpisode, hypothesis/evidence, preregistration, amendment, run, checkpoint and analysis schemas.
3. Map canonical event/trace identifiers and source frontiers.
4. Verify executor idempotency and safe-state query contracts.
5. Verify protocol/outcome exposure records and amendment policy.
6. Map continuation vs replication identity contracts.
7. Create fixtures for timeout-after-execution, partial acquisition, lost acknowledgement, late evidence, protocol amendment after data exposure, missing matrix cell, hypothesis assumption change and environment incompatibility.
8. Implement only read-only adapters after owner approval.
9. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:** exact state reconstruction, protocol chronology, outcome exposure, execution idempotency, checkpoint fidelity, evidence provenance, assumption-context preservation, continuation/replication separation and non-mutation.

**L4:** production assurance only after owner review and independent validation. No claim is made that a successful audit guarantees scientific truth or universal reproducibility.

## 21. Open questions

1. Which canonical object owns ResearchEpisode identity across AL-137 and AL-272-39?
2. Which subsystem records outcome exposure beyond formal analysis execution (dashboards, alerts, summaries, indirect reports)?
3. Which executor APIs expose a trustworthy state query after timeout or lost acknowledgement?
4. Which checkpoint schema captures in-flight external effects for every experiment class?
5. How are hypothesis assumption contexts represented consistently between AL-131, AL-231 and ALG-LOGIC-004?
6. Which evidence frontiers are canonical for every acquisition modality?
7. How are amendments classified when partial outcomes were visible before a complete dataset existed?
8. Which protocol changes require a new experiment run identity?
9. How are analysis environments and random seeds retained for deterministic computational reproduction?
10. Which owner approves continuation when safety/ethics conditions changed during downtime?

## 22. Итоговый архитектурный контракт

AL-363 отвечает на вопрос:

**«Может ли единый мозг продолжить именно то исследование, которое он прервал, помня не только гипотезу, но и основания, допущения, протокол, фактически выполненные операции, уже увиденные результаты и оставшиеся неизвестными вопросы?»**

Он не выбирает гипотезу за исследователя и не запускает эксперимент. Он доказывает, какие части исследовательской истории восстановлены, какие требуют проверки, и какой следующий шаг допустимо рассматривать владельцам соответствующих подсистем.

Принцип: **не переписывать прошлое исследования ради удобства продолжения; сохранять все версии, наблюдения, ошибки, отклонения и неизвестные состояния.**
