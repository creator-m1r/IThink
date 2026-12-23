# AL-AR04-387 — Experience-to-Knowledge Admission & Consequence Learning Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-386 · **Type:** read-only cross-owner epistemic admission audit  
**Research dossier:** 86 · **Validation plan:** EXP-300 (84 scenarios)  
**Maturity:** L1 specification. No learner, causal estimator, belief updater, memory store, world-model writer or policy optimizer is implemented or claimed.

## 1. Purpose

AL-387 audits whether observations of consequences following an agent's actions are transformed into appropriately qualified learning candidates and handed to the correct canonical knowledge owners without losing episode identity, temporal structure, uncertainty, alternative explanations, exposure fidelity, or the distinction between association, prediction and causation.

The key question is not simply "Did the action work?" It is:

**What was observed after which action, under which context and competing influences; what can be inferred from this episode; what remains unknown; what generalization is warranted; and which canonical owner may evaluate or admit the resulting candidate?**

AL-387 is a read-only integrity audit. It does not learn, estimate causal effects, assign rewards, revise beliefs, consolidate memories, update the World Model, or change a policy.

## 2. Canonical owner boundary

| Owner | Canonical responsibility | AL-387 relationship |
|---|---|---|
| AL-370 | Metacognitive monitoring/control handoff and feedback integrity | Consumes completed handoff and outcome-feedback receipts; does not re-audit the full control loop |
| AL-382 | Intervention realization, execution fidelity and effect-attribution evidence | Consumes actual exposure, deviations, co-interventions and attribution receipts |
| AL-383/384/385 | Joint intervention identity/history, adaptive policy history, comparative causal policy evidence | Consumes strategy, policy, comparator and evaluation lineage |
| AL-327 / AL-214 | Causal estimands/identification and counterfactual simulation | Consumes causal query, identification and counterfactual receipts; never estimates |
| AL-131 | Epistemic self-audit and governed belief revision | Routes qualified learning candidates and contradiction packets; never revises |
| AL-243 | Extraction, candidate formation, knowledge admission and World Model projection | Routes candidate package to canonical admission; never admits |
| AL-245 | Hierarchical memory, selective consolidation and provenance-preserving reconstruction | Consumes episode/summary provenance constraints; never stores or consolidates |
| AL-330 | Governed knowledge/model revision lifecycle | Routes approved change cases and post-change checks; never commits |
| AL-374 / AL-375 | Historical as-of knowledge state and historical self-knowledge claims | Consumes temporal/epistemic reconstruction receipts |
| AL-367 | Downstream exposure and correction obligation after knowledge revision | Consumes downstream correction obligations; does not generate corrections |
| AL-130 / AL-182 | Trace/provenance/replay and append-only event ledger | Canonical event identities and immutable receipts |
| AL-105 / AL-221 / AL-272-56 | Metacognition, self-model, cognitive episode and capability ownership | Canonical self-state and episode metadata |

### AL-387 owns only

Cross-owner integrity of the boundary:

`observed episode → consequence record → candidate learning claim → evidence/uncertainty qualification → owner-routed admission request`

It checks whether the package preserves distinctions and provenance. It does not decide whether a hypothesis is true or whether a candidate should be admitted.

### Explicit exclusions

No new reward learner, reinforcement learner, credit-assignment algorithm, causal discovery engine, counterfactual simulator, outcome monitor, event store, episodic memory, belief revision engine, concept learner, abstraction engine, World Model, knowledge admission gate, policy updater, autonomous self-modifier or deployment authority.

## 3. Foundational distinctions

1. **Temporal succession is not causation.** An outcome occurring after an action is not, by itself, evidence that the action caused it.
2. **Association is not intervention effect.** Predictive association, intervention evidence and identified causal effect are different claim types.
3. **Action intention is not action execution.** A plan, authorization, dispatch, delivery, execution, exposure and uptake are distinct events.
4. **Outcome observation is not outcome maturity.** Delayed, censored, partial, noisy and selectively observed outcomes must retain those properties.
5. **Episode credit is not global law.** An outcome may inform an episode-local hypothesis without licensing broad generalization.
6. **Reward/value is not truth.** Utility feedback can inform a decision criterion; it cannot establish a descriptive fact or causal mechanism.
7. **Prediction error is not explanation.** A mismatch may signal model inadequacy but does not identify its cause.
8. **Replay is not new independent evidence.** Reprocessing one episode does not multiply the number of independent observations.
9. **Memory consolidation is not epistemic validation.** Retaining a trace or summary does not promote its claims to knowledge.
10. **Successful action is not proof of correct reasoning.** A favorable outcome may be lucky, confounded, caused by another actor or offset by hidden harm.
11. **Failure is not proof of a false theory.** Preconditions may have failed, the intervention may not have been realized, or the outcome may not yet be observable.
12. **No record is not proof of no event.** Missingness, inaccessible telemetry and explicit negative evidence remain distinct.

## 4. Experience-to-knowledge contract

Every candidate package must preserve:

- immutable episode ID, event/trace references, episode boundaries and source identities;
- action proposal, decision, authorization, dispatch, delivery, execution, actual exposure and deviations as separate typed events;
- action/policy/model/configuration versions and target/environment identity;
- pre-action state snapshot, relevant context, declared goal and predicted consequences as recorded at decision time;
- temporal ordering, clock domains, uncertainty intervals, delayed effects, carryover and concurrent actions;
- outcome definition/version, measurement method, units, baseline, observation window, maturity, missingness and censoring;
- direct observations vs derived measures vs human reports vs simulations vs inferred variables;
- observed consequence vector, including intended, unintended, collateral, delayed and adverse outcomes;
- competing causes, external events, confounders, co-interventions and plausible alternative explanations;
- predicted vs observed outcomes and the exact forecast snapshot used for comparison;
- causal estimand/identification receipt if a causal claim is made;
- uncertainty components, confidence provenance, sample/dependence structure and known blind spots;
- claim type, population/domain/scope, temporal validity and prohibited generalizations;
- negative, null, contradictory and inconclusive evidence;
- replay lineage and independence group so replays are not counted as new samples;
- candidate owner, destination subsystem, admission request ID and owner response receipt.

Unknown fields remain explicitly unknown with reason codes. AL-387 never imputes a missing causal explanation.

## 5. Candidate epistemic levels

The audit must distinguish these non-interchangeable levels:

- `OBSERVATION`: a sourced measurement/report/event.
- `EPISODE_ASSOCIATION`: a co-occurrence or temporal association in a bounded episode.
- `PREDICTIVE_REGULARITY`: a pattern with out-of-sample predictive support.
- `MECHANISM_HYPOTHESIS`: an explanatory candidate with explicit entities, relations and assumptions.
- `INTERVENTION_SUPPORTED_CLAIM`: an intervention-linked claim with the relevant design and identification limits.
- `CAUSAL_EFFECT_CLAIM`: a claim tied to a defined estimand, target and identification warrant.
- `GENERALIZED_KNOWLEDGE_CANDIDATE`: a scope-bounded candidate supported across declared contexts.
- `ADMITTED_KNOWLEDGE`: a status that only the canonical AL-243/131/330 owners can issue through their governed procedures.

AL-387 never promotes a claim between levels. It checks that the package does not claim a higher level than the receipts support.

## 6. Algorithms AL387.01–AL387.36

### AL387.01 — Episode identity pinning
Resolve immutable episode, trace, task, action and target identifiers. Detect reused IDs, merged episodes, missing boundaries and cross-episode joins.

### AL387.02 — Action lifecycle reconstruction
Separate intention, plan, decision, authorization, dispatch, delivery, execution, exposure and uptake using canonical owner receipts. Missing stages remain unknown.

### AL387.03 — Candidate provenance closure
Bind every candidate statement to source observations, derived transformations, episode IDs, timestamps, model versions and owner receipts.

### AL387.04 — Pre-action baseline binding
Resolve the exact pre-action world/context snapshot and its provenance. Detect hindsight substitution and post-outcome reconstruction presented as a contemporaneous baseline.

### AL387.05 — Prediction-before-outcome integrity
Bind forecasts and expected consequences to the exact time they were produced. Prevent revised predictions from replacing the original prediction in retrospective evaluation.

### AL387.06 — Outcome definition and measurement semantics
Check construct, operational definition, unit, instrument, calibration, measurement procedure and version compatibility.

### AL387.07 — Outcome maturity and observation-window audit
Check whether the declared follow-up horizon elapsed and whether delayed, censored, partial or immature outcomes are represented correctly.

### AL387.08 — Temporal order and delay reconstruction
Reconcile event time, valid time, acquisition, receipt and processing time; preserve uncertain order and plausible delayed effects.

### AL387.09 — Concurrent action and co-intervention inventory
Identify other actions, agents, policy changes, treatments and environmental events in the relevant causal window.

### AL387.10 — Actual exposure binding
Consume AL-382 exposure/fidelity receipts. Verify target, dose/intensity, duration, timing, sequence, coverage and deviations without recomputing fidelity.

### AL387.11 — Outcome-source and measurement provenance
Distinguish sensor observation, instrument result, human report, external record, model inference, simulation and synthetic data.

### AL387.12 — Missingness and selective-observation audit
Check who/what could be observed, which outcomes were not measured, selection into follow-up, censoring, refusal and survivorship effects.

### AL387.13 — Episode association classification
Classify temporal/co-occurrence evidence as episode-local association only unless stronger owner receipts exist.

### AL387.14 — Prediction-error semantic audit
Compare prediction and observation only when target, definition, horizon, unit and information cutoff align. Prediction error does not identify a cause.

### AL387.15 — Delayed consequence credit lineage
Verify which earlier actions are proposed as contributors to delayed outcomes, preserving the candidate attribution method and uncertainty. Do not assign numerical credit.

### AL387.16 — Multi-action credit ambiguity
Detect trajectories with multiple plausible contributors, interacting actions, repeated interventions and unresolved attribution. Preserve multi-cause/indeterminate outcomes.

### AL387.17 — Counterfactual evidence boundary
Verify that counterfactual statements cite AL-214/327 owner receipts and distinguish simulated branches, identified estimands and unobserved potential outcomes.

### AL387.18 — Confounding and alternative-cause inventory
Check that known common causes, external shocks, selection mechanisms, reverse causality and alternative explanations are preserved.

### AL387.19 — Interference and spillover boundary
Verify whether effects on other agents/units, network exposure and interference assumptions are declared and routed to causal owners.

### AL387.20 — Intended vs unintended consequence decomposition
Preserve intended benefits, collateral effects, adverse events, delayed costs, distributional impacts and unanticipated consequences separately.

### AL387.21 — Outcome vector and trade-off preservation
Prevent scalar reward or aggregate score from erasing dimensions, thresholds, subgroup harms, constraints or incomparable units.

### AL387.22 — Utility vs descriptive truth separation
Check that preference/reward/goal satisfaction is not promoted into a factual or causal claim.

### AL387.23 — Episode independence and replay deduplication
Resolve shared source, trajectory, replay, duplicated telemetry and derived-record ancestry. Replayed data do not increase independent sample size.

### AL387.24 — Cross-episode replication boundary
Check whether replication uses genuinely distinct episodes, sources, environments, subjects or time periods; preserve dependence clusters and repeated-measures structure.

### AL387.25 — Context and regime comparability
Compare environment, population, task, policy, measurement and operating regime. Flag unsupported transfer beyond observed contexts.

### AL387.26 — Generalization scope containment
Ensure a candidate's population, domain, temporal window and operating envelope do not exceed supporting evidence.

### AL387.27 — Mechanism candidate feature completeness
Check that proposed mechanisms identify required entities, properties, activities, relations, boundary conditions and missing components; route feature-level review to AL-380 and causal owners.

### AL387.28 — Negative and null evidence preservation
Retain failed predictions, no-effect observations, adverse outcomes, disconfirming cases and inconclusive results in candidate lineage.

### AL387.29 — Surprise and anomaly non-promotion
Treat unexpected outcomes as investigation triggers, not automatically as new facts, mechanisms or causal discoveries.

### AL387.30 — Feedback-loop and self-generated-data audit
Detect cases where the agent's previous outputs/actions altered the data-generating process, observation policy, labels, population or available feedback.

### AL387.31 — Policy-version and adaptive-selection lineage
Bind outcomes to the policy version actually active during each interval; detect switching, adaptive selection, post-hoc subgrouping and evaluation on policy-influenced data.

### AL387.32 — Epistemic-level and claim-strength audit
Compare candidate wording with evidence type, design, uncertainty and owner receipts. Prevent association-to-causation and episode-to-universal-law promotion.

### AL387.33 — Owner routing and admission-contract validation
Route observation/claim packages to AL-243, belief contradictions to AL-131, revisions to AL-330, memory lineage to AL-245 and causal questions to AL-327/214. Do not decide admission.

### AL387.34 — Post-admission change and exposure continuity
Consume canonical owner-issued admission/revision receipts and route downstream exposure/correction obligations to AL-367. Do not commit or issue corrections.

### AL387.35 — Learning candidate audit dossier
Assemble episode identity, action/exposure, outcomes, predictions, temporal structure, uncertainty, alternatives, independence, scope, negative evidence and owner-routing status.

### AL387.36 — Final experience-to-knowledge integrity verdict
Emit a read-only verdict describing what the episode supports, what remains unknown, which claim levels are prohibited, which owner must review the package and whether provenance is complete. Never emit an admitted-knowledge status.

## 7. Invariants INV387-01–INV387-44

- **INV387-01:** Every learning candidate is bound to an immutable episode identity.
- **INV387-02:** Reused identifiers cannot silently merge distinct episodes.
- **INV387-03:** Intention, decision, authorization, dispatch, execution and exposure are distinct.
- **INV387-04:** Actual exposure is taken from AL-382 owner receipts, not inferred from a plan.
- **INV387-05:** Every claim has source and transformation provenance.
- **INV387-06:** Pre-action state is not reconstructed from hindsight without an explicit label.
- **INV387-07:** Original predictions remain immutable and time-bound.
- **INV387-08:** Outcome definition, unit, instrument and version are explicit.
- **INV387-09:** Immature outcomes cannot be presented as final.
- **INV387-10:** Delayed and uncertain temporal order is preserved.
- **INV387-11:** Concurrent actions and external events are not omitted silently.
- **INV387-12:** Measurement provenance distinguishes direct, reported, inferred and simulated data.
- **INV387-13:** Missing outcome is not a negative outcome.
- **INV387-14:** Selective observation and censoring remain visible.
- **INV387-15:** Temporal succession alone never establishes causation.
- **INV387-16:** Prediction error alone never identifies the cause of error.
- **INV387-17:** Delayed credit attribution preserves ambiguity and method provenance.
- **INV387-18:** Multiple plausible contributors may yield INDETERMINATE attribution.
- **INV387-19:** Counterfactual simulation is not an observed factual outcome.
- **INV387-20:** Causal claims require canonical estimand and identification receipts.
- **INV387-21:** Known confounders and alternative explanations remain attached.
- **INV387-22:** Interference and spillovers are not assumed absent.
- **INV387-23:** Intended and unintended consequences remain separate.
- **INV387-24:** Multi-dimensional outcome vectors are not collapsed without preserving components.
- **INV387-25:** Reward or utility is not descriptive truth.
- **INV387-26:** Replay does not create independent evidence.
- **INV387-27:** Shared source/trajectory dependence is represented in replication claims.
- **INV387-28:** Generalization cannot exceed supported context and population.
- **INV387-29:** Mechanism hypotheses retain required features and boundary conditions.
- **INV387-30:** Null, adverse and disconfirming observations are preserved.
- **INV387-31:** Surprise is an investigation trigger, not automatic knowledge.
- **INV387-32:** Agent-generated data and performative feedback loops are disclosed.
- **INV387-33:** Outcomes are bound to the policy version active at the time.
- **INV387-34:** Adaptive selection and post-hoc evaluation are disclosed.
- **INV387-35:** Claim epistemic level cannot be promoted by AL-387.
- **INV387-36:** Admission remains exclusively with canonical AL-243/131/330 procedures.
- **INV387-37:** AL-370 remains owner of metacognitive control/feedback handoff.
- **INV387-38:** AL-382 remains owner of intervention realization/fidelity receipts.
- **INV387-39:** AL-245 remains owner of memory consolidation and reconstruction.
- **INV387-40:** AL-130/182 remain canonical provenance and event-ledger owners.
- **INV387-41:** Historical knowledge claims respect AL-374 as-of reconstruction.
- **INV387-42:** Downstream correction obligations route to AL-367.
- **INV387-43:** UNKNOWN, PARTIAL, CONFLICTED and NOT_ASSESSABLE are never promoted to PASS.
- **INV387-44:** AL-387 is read-only and cannot learn, update, admit or authorize.

## 8. Ten transient read-only projections

1. **ExperienceEpisodeIdentityProjection:** episode, task, action and trace identity.
2. **ActionExposureTimelineProjection:** planned and actual action lifecycle with AL-382 receipts.
3. **PredictionOutcomeComparisonProjection:** original prediction, observation, outcome definition and maturity.
4. **TemporalConsequenceProjection:** time ordering, delay intervals, carryover and clock uncertainty.
5. **ConcurrentInfluenceProjection:** co-interventions, environmental events and alternative causes.
6. **OutcomeVectorProjection:** intended, unintended, adverse and multidimensional outcomes.
7. **EvidenceIndependenceProjection:** shared ancestry, replay groups, repeated measures and independent episodes.
8. **EpistemicClaimLevelProjection:** observation/association/prediction/mechanism/causal/generalization claim level.
9. **LearningCandidateRoutingProjection:** destination owner, required receipts, missing fields and admission status.
10. **ExperienceToKnowledgeAuditDossierProjection:** consolidated read-only integrity verdict and unresolved limitations.

No projection is a canonical store or mutable learning state.

## 9. Verdict vocabulary

PASS, FAIL, PARTIAL, UNKNOWN, NOT_ASSESSABLE, CONFLICTED, EPISODE_IDENTITY_UNRESOLVED, ACTION_STAGE_UNVERIFIED, EXPOSURE_UNVERIFIED, BASELINE_HINDSIGHT_CONTAMINATED, PREDICTION_TIME_UNRESOLVED, OUTCOME_IMMATURE, OUTCOME_DEFINITION_MISMATCH, TEMPORAL_ORDER_UNCERTAIN, CO_INTERVENTION_UNRESOLVED, SELECTIVE_OBSERVATION, MISSINGNESS_UNRESOLVED, ASSOCIATION_ONLY, CAUSAL_IDENTIFICATION_MISSING, COUNTERFACTUAL_ONLY, CREDIT_ASSIGNMENT_AMBIGUOUS, REPLAY_DEPENDENCE, REPLICATION_NOT_INDEPENDENT, GENERALIZATION_OVERREACH, NEGATIVE_EVIDENCE_OMITTED, PERFORMATIVE_FEEDBACK_RISK, POLICY_VERSION_MISMATCH, CLAIM_LEVEL_OVERSTATED, OWNER_ROUTING_MISSING, ADMISSION_NOT_PERFORMED, OWNER_REVIEW_REQUIRED.

## 10. Research-derived design principles and limitations

- Temporal credit assignment literature demonstrates that delayed outcomes create a distinct attribution problem; eligibility traces and replay are computational approaches, not proof that the correct cause has been identified.
- Human causal-learning research emphasizes temporal dynamics, intervention timing and competing influences; sequence alone is insufficient in systems with carryover and feedback.
- Causal inference requires a well-defined question, target population, assumptions and identification design; outcome correlation does not substitute for these.
- Selective-label research shows that outcomes may only be observed for cases selected by prior decisions; observed experience can be a biased sample of all relevant cases.
- Performative prediction and model-induced distribution shift show that system actions can change the data distribution later used to evaluate or update the system.
- Experience replay may improve data efficiency but repeated use of the same trajectory does not create new independent empirical evidence.
- Neural replay findings provide a plausible biological inspiration for non-local learning, not a direct implementation prescription or proof of a universal brain mechanism.

## 11. Acceptance criteria

1. All 36 algorithms have explicit inputs, checks, outputs and failure/unknown paths.
2. All 44 invariants are covered by EXP-300.
3. AL-370 feedback handoff is consumed, not duplicated.
4. AL-382 actual exposure and attribution receipts are consumed, not recomputed.
5. Temporal succession, prediction, association, intervention evidence and causal effect remain distinct.
6. Delayed outcomes, multiple actions, carryover, confounding and missingness have negative cases.
7. Replay and repeated observations do not inflate evidence independence.
8. Negative outcomes, null findings, surprises and unintended consequences remain preserved.
9. Candidate claim level and generalization scope are bounded.
10. AL-243/131/330 retain exclusive knowledge-admission/revision authority.
11. No implementation, learning, admission, memory mutation or policy change is claimed.

## 12. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
