# AL-AR04-384 — Causal Strategy Adaptation, Sequential Decision History & Policy Revision Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-383 · **Type:** read-only cross-owner integrity audit  
**Research dossier:** 83 · **Validation plan:** EXP-297 (84 scenarios)  
**Maturity:** L1 specification only. No runtime capability, implementation, empirical validation or execution authorization is claimed.

## 1. Purpose

AL-384 audits whether an adaptive causal strategy can be revised after new observations without corrupting its historical decision record, importing future information into past decisions, silently changing the strategy's identity, or attributing outcomes to a policy version that was not actually in force.

An adaptive strategy is a temporally indexed decision policy. At decision point k, it maps the information legitimately available at that point, the prior decision/exposure history, the current state estimate and the applicable constraints to a proposed next action or an explicit abstention. Later observations may support a new policy revision for later decision points. They do not rewrite the information set, rationale, policy version, action proposal or authorization that existed at an earlier point.

**Primary audit question:** For every decision in an adaptive intervention trajectory, can IThink reconstruct exactly which policy version was active, what information was available and admissible at the decision cutoff, which observations were actually received by then, what decision was proposed and authorized, what was executed, what later became known, and why/when a subsequent policy revision took effect?

## 2. Ownership boundary and non-duplication

| Existing owner | Canonical responsibility | AL-384 relationship |
|---|---|---|
| AL-135 | Multilevel causal mechanisms, interaction, stocks/flows, delays and feedback | Consume versioned mechanism references; do not model or discover mechanisms |
| AL-211 / AL-212 | Interaction discovery, synergy/reducibility, feedback-loop topology and dynamics | Consume results; do not calculate interactions or loops |
| AL-214 | Counterfactual worlds, intervention branches, joint effects and order comparisons | Consume simulation lineage; do not simulate |
| AL-248 / AL-319 | Active experimentation, information value, experimental design and adaptive evidence acquisition | Consume experiment/observation decisions; do not select experiments |
| AL-327 | Causal questions, estimands, identification, assumptions and time-varying causal dependencies | Consume causal question and assumptions; do not estimate effects |
| AL-358 | Goal interaction, synergy and conflicts | Consume applicable goal constraints; do not arbitrate goal portfolios |
| AL-382 / AL-383 | Realized member-level execution fidelity/exposure; joint strategy identity and cross-owner continuity | Consume their receipts; do not re-evaluate realization or joint-strategy identity |
| AL-236 / AL-105 | Cognitive mechanism selection, metacognitive control, confidence and calibration | Do not create another general strategy controller or confidence engine |
| AL-308 | Goal formation, intention and long-term planning | Preserve goal/intention references; do not create or revise goals |
| AL-309 | Action selection, arbitration, authorization and controlled execution | Audit handoff identity only; never authorize or execute |
| AL-310 | Feedback, outcome evaluation and learning on action results | Consume outcome/evaluation receipts; do not create another feedback learner |
| AL-311 | Belief representation, evidence status and belief revision | Preserve epistemic revision references; do not revise factual beliefs |
| AL-370 | Monitoring/control/feedback handoff | Consume monitor events; do not add a monitoring controller |
| AL-182 / AL-307 | Append-only event history, continuity, identity and replay | Reuse canonical event lineage and identity; no second event ledger |
| AL-374 / AL-375 | Historical knowledge layers and historical self-knowledge claim fidelity | Consume as-of knowledge records; do not create historical memory |

AL-384 is not a dynamic treatment regime optimizer, policy learner, causal estimator, intervention planner, execution monitor, general event store, replay engine, or authorization gate. It audits temporal and evidentiary integrity across those owners.

## 3. Core distinctions

1. **Policy definition vs policy instance:** a policy definition is a versioned decision rule; an instance is its application to one decision point and one subject/system trajectory.
2. **Decision time vs event time vs record time:** decision time is when the decision was made; event time is when an observation/action occurred; record/ingestion time is when the system received or persisted it. These clocks must not be collapsed.
3. **Available vs eventually observed:** a value measured earlier but received after the decision cutoff was not available to that decision unless a documented, independently verified pre-decision channel proves availability.
4. **Proposed vs authorized vs executed:** a policy recommendation is not permission; permission is not execution; execution acknowledgement is not proof of realized exposure.
5. **Policy revision vs historical correction:** a revision creates a new immutable policy version effective prospectively; a correction annotates a prior record through a new event and never rewrites the original.
6. **Adaptive policy vs ad hoc discretion:** a policy must specify how observed history maps to future choices. An unplanned override is recorded as an override, not retroactively described as policy-conforming adaptation.
7. **Learning signal vs policy update:** an outcome may become evidence for a candidate revision; it does not automatically activate a new policy.
8. **As-of replay vs hindsight analysis:** replay of a historical decision uses only its frozen as-of information set. A separate hindsight view may inspect later information but cannot be substituted for the historical decision record.

## 4. Normative temporal model

Every decision episode must distinguish at least:
- `valid_time`: when the represented observation/action/state was true or occurred in the modeled world;
- `observed_at`: when the measurement was made;
- `available_at`: earliest verified time the information was accessible to the decision process;
- `ingested_at`: when the system persisted the record;
- `decision_cutoff_at`: strict information cutoff for a decision;
- `decision_committed_at`: when the decision record became immutable;
- `policy_created_at`, `policy_approved_at`, `policy_effective_from`, `policy_effective_until`;
- `action_authorized_at`, `action_started_at`, `action_completed_at`;
- `revision_proposed_at`, `revision_reviewed_at`, `revision_approved_at`, `revision_effective_at`.

Timestamps require timezone/clock-source metadata, precision, uncertainty bounds where relevant, and ordering evidence. If clocks are incomparable, the system must preserve a partial order and mark ambiguous ordering; it must not fabricate a total order.

A decision information set is a frozen manifest of exact source/event IDs and versions, availability evidence, transformation versions, missingness markers, state-estimate version, policy version, constraints and cutoff. A source's event time alone does not establish that it was available to the decision process.

## 5. Adaptive decision lifecycle

`POLICY_DRAFT → POLICY_REVIEWED → POLICY_APPROVED → POLICY_EFFECTIVE → POLICY_SUPERSEDED / POLICY_SUSPENDED / POLICY_EXPIRED`

Each decision episode:
`CONTEXT_CUTOFF → INFORMATION_SET_SEALED → POLICY_RESOLVED → DECISION_PROPOSED → DECISION_REVIEWED (if required) → AUTHORIZATION_RESOLVED → EXECUTION_HANDOFF → REALIZATION_RECEIPT → OUTCOME_OBSERVATION → EVALUATION_RECEIPT`.

A policy revision follows a separate lifecycle:
`REVISION_SIGNAL → EVIDENCE_BUNDLE_SEALED → REVISION_CANDIDATE → IMPACT_AND_COMPATIBILITY_REVIEW → HUMAN_OR_AUTHORIZED_GOVERNANCE_DECISION → APPROVED_VERSION → PROSPECTIVE_EFFECTIVE_BOUNDARY`.
A candidate, simulation, score, test pass or approval draft does not itself activate a policy. No retrospective activation is allowed.

## 6. Required audit records

### 6.1 PolicyVersionManifest
Immutable policy ID and semantic version; parent/supersedes version; canonical strategy ID; exact rule-set and parameter digests; input schema; feature definitions and source contracts; decision cadence/event trigger; action vocabulary and constraints; fallback/abstention behavior; target population/system scope; environment/domain; effective interval; creator and review lineage; approval receipt; compatibility statement; expiry/suspension conditions.

### 6.2 DecisionEpisodeReceipt
Unique episode and trajectory IDs; policy ID/version/digest resolved at cutoff; decision cutoff; sealed information-set manifest; source availability evidence; state estimate and model versions; exact prior history window; missing/late/conflicting data; decision output; alternatives/abstention; rationale references; constraints evaluated; proposal/authorization/execution linkage; timestamps and clock uncertainty; append-only event references.

### 6.3 PolicyRevisionReceipt
Parent policy version; candidate version/digest; trigger episode IDs; evidence cutoff; included and excluded evidence; reason codes; change set at rule/parameter/schema level; expected behavior differences; affected domains and cohorts; compatibility and migration findings; safety/rights/resource review references; independent evaluation and holdout manifests; approval/denial/defer decision; prospective effective boundary; rollback/suspension plan; unresolved limitations.

### 6.4 AsOfInformationManifest
Exact records and versions known by cutoff; source and channel; measured/valid/available/ingested times; transformation and feature lineage; data-quality and missingness state; late-arrival handling; derived-value dependencies; exclusion reasons; digest; sealing receipt.

### 6.5 OverrideAndDeviationReceipt
Policy version; decision episode; actor/authority; reason; time; observed state; proposed vs substituted action; scope/duration; approval; safety constraints; expected and actual consequences; whether the override is policy-permitted; whether subsequent decisions inherit the deviation; review outcome.

## 7. Algorithms AL384.01–AL384.36

Each algorithm is a read-only audit procedure. It emits findings and provenance; it never changes the policy, chooses an intervention, grants authority or executes an action.

### AL384.01 — Canonical policy identity resolution
**Input:** policy references from planner, decision, simulator, execution and evaluator. **Procedure:** resolve canonical policy ID; compare immutable version and digest; distinguish aliases, forks, copied labels and semantically changed definitions; verify parent/supersedes edges; detect missing, cyclic or contradictory lineage; preserve unresolved identity rather than selecting by newest timestamp. **Output:** identity continuity finding with exact owner receipts. **Failure:** ID collision, digest mismatch, unresolved fork or missing version => IDENTITY_UNRESOLVED.

### AL384.02 — Decision cutoff sealing
Resolve the decision cutoff from the canonical decision record; verify its timezone, precision, clock source and uncertainty; freeze the admissible information manifest; distinguish cutoff from persistence time; reject post-cutoff additions from the historical information set; retain a separate late-arrival annotation. Output sealed cutoff receipt or CUTOFF_UNVERIFIABLE.

### AL384.03 — As-of availability verification
For each information item, inspect measured_at, valid_time, available_at, ingested_at and channel evidence; prove it was accessible to the actual decision process before cutoff; do not infer availability from an earlier event timestamp; flag backfilled, delayed, manually transcribed or retrospectively corrected data. Output item-level availability classification.

### AL384.04 — Future-information leakage audit
Trace every feature, summary, label, embedding, aggregate, state estimate and derived input to its source versions; recursively inspect dependency timestamps and transformation windows; detect post-cutoff records, future labels, outcome-derived proxies, target leakage and retrospective normalization; distinguish leakage confirmed, suspected and not assessable. Never silently remove a feature and recalculate the historical decision.

### AL384.05 — Event-time and record-time reconciliation
Compare valid/event time, observation time, availability time, ingestion time and decision time across owners; validate monotonicity only where the source contract requires it; represent late and out-of-order events explicitly; use partial-order relations where clocks cannot be synchronized; report impossible sequences without repairing history.

### AL384.06 — Policy-at-decision resolution
Resolve which approved policy version was effective at the exact decision cutoff; verify effective interval, approval time, suspension/expiry and scope; check that a future-approved revision is not applied retroactively; handle overlapping or missing effective intervals as ambiguity. Output policy-at-decision receipt.

### AL384.07 — Sequential history completeness audit
Reconstruct the required prior decision window using canonical trajectory and episode IDs; enumerate decisions, observations, actions, exposures, interruptions, overrides and missing intervals; compare expected cadence with observed cadence; do not infer absent events as non-events. Output completeness matrix and unresolved gaps.

### AL384.08 — History ordering and causal predecessor audit
Check that each decision references only predecessor events available by its cutoff; distinguish temporal precedence from causal ancestry; preserve concurrent events and unresolved ordering; detect impossible backward references, circular lineage and sequence gaps. Do not infer causation from event order.

### AL384.09 — Adaptive rule-input binding audit
Resolve the exact input schema, feature version, units, transformations, thresholds and missing-value behavior used by the policy; compare them with the sealed decision input; flag silent schema coercion, changed units, default substitution and unsupported feature fallback. No feature calculation is repeated except deterministic integrity comparison.

### AL384.10 — Decision reproducibility envelope audit
Verify whether the recorded inputs, policy version, deterministic settings, random seeds (if applicable), runtime/model versions and external dependencies are sufficient to reproduce the decision proposal; classify exact, bounded, partial or impossible reproduction; do not claim identical behavior when nondeterministic dependencies remain unknown.

### AL384.11 — Policy branch and condition trace audit
Check that the recorded branch/condition path is supported by the actual as-of inputs and the exact policy version; inspect boundary conditions, threshold equality, null handling, priority order and unreachable/overlapping branches; report missing branch traces without reconstructing intent from the output alone.

### AL384.12 — Abstention and fallback integrity audit
Check whether the policy required abstention, fallback, human review or safe hold under the recorded uncertainty, missingness, out-of-domain or constraint state; verify the selected path and its authority; distinguish policy-defined fallback from ad hoc override; never turn missing data into a default action without explicit rule evidence.

### AL384.13 — Policy override and discretion classification
Bind each deviation to actor, authority, reason, time, scope, decision and action; classify policy-permitted discretion, authorized override, unauthorized deviation, emergency stop or unknown; preserve original policy output and actual substituted action separately; do not rewrite the policy to make an override appear conformant.

### AL384.14 — Observation-to-revision evidence cutoff audit
For each revision proposal, freeze the evidence cutoff and enumerate observations actually available by that cutoff; identify later outcomes, labels, adjudications and source corrections; prohibit use of future evidence in the revision rationale or evaluation claim unless explicitly separated as a later analysis.

### AL384.15 — Revision trigger provenance audit
Trace every claimed trigger (outcome, prediction error, drift alert, safety event, operator report, new evidence or scheduled review) to its originating immutable receipt; distinguish trigger occurrence, trigger detection and trigger ingestion; detect duplicated, stale, withdrawn or unsupported triggers.

### AL384.16 — Candidate revision lineage audit
Verify parent policy, candidate version, exact change set, authoring process, source evidence and candidate digest; ensure each candidate is a new immutable version; detect mutation of an already approved version, branch confusion, untracked parameter changes and missing supersedes links.

### AL384.17 — Prospective activation boundary audit
Verify approval and effective timestamps; ensure a revision applies only at or after its authorized effective boundary; preserve in-flight episodes under the version that governed their decision unless an explicit transition contract says otherwise; detect retroactive activation, ambiguous cutover and overlapping versions.

### AL384.18 — Policy version concurrency audit
Detect concurrent candidates, approvals and activations based on the same parent; preserve branches; verify compare-and-swap or equivalent expected-parent semantics; identify stale approvals and lost-update risks; do not choose a winner or merge policy branches.

### AL384.19 — Revision compatibility audit
Compare input/output schemas, action vocabulary, units, thresholds, cadence, target scope, dependencies and safety constraints across parent and candidate; classify backward-compatible, conditionally compatible, breaking or unknown; require explicit migration mapping where compatibility is not exact.

### AL384.20 — In-flight trajectory transition audit
Identify trajectories spanning an activation boundary; verify whether the transition contract pins a trajectory to its starting policy, changes at a specified decision point, or requires a controlled pause; check that no episode uses mixed policy fragments; do not assume immediate migration is safe.

### AL384.21 — Policy suspension and emergency-stop history audit
Verify who/what suspended a policy, authority, trigger, time, scope and effective boundary; distinguish suspension from revision, expiry and rollback; check whether decisions during suspension were blocked or routed to an explicitly authorized fallback; preserve uncertain acknowledgement as unknown.

### AL384.22 — Rollback lineage and forward-repair audit
Verify rollback target version, approval, activation boundary and affected trajectories; preserve the failed candidate and all decisions already made; distinguish rollback from deletion or rewriting; check forward repair annotations for episodes whose historical policy cannot be changed.

### AL384.23 — Policy drift signal provenance audit
Check source, reference population, window, metric definition, threshold version, detection time and evidence cutoff for drift claims; distinguish data, concept, policy, environment and measurement drift; do not run a drift detector or automatically trigger policy adaptation.

### AL384.24 — Outcome-to-policy feedback separation audit
Verify that outcome evaluation is owned by AL-310/327 and that the revision proposal cites their versioned results; distinguish observed outcome, causal estimate, model prediction error and policy utility; prevent a correlation or single adverse outcome from being represented as a proven causal failure.

### AL384.25 — Sequential confounding and selection assumption continuity audit
Verify that the causal evaluation of an adaptive policy cites explicit time-varying confounding, sequential exchangeability, consistency, positivity/overlap, censoring, interference and measurement assumptions where applicable; check their scope and version; do not assert identification merely because a policy history is complete.

### AL384.26 — Informative decision-time audit
Check whether timing/waiting intervals between decisions depend on evolving state, prior treatment or prognosis; ensure causal evaluation acknowledges informative timing when relevant; distinguish scheduled decision points from event-triggered decisions; do not impute regular intervals without evidence.

### AL384.27 — Policy evaluation cohort and target-scope continuity audit
Compare target population/system, eligibility, environment, task, time horizon and exclusion rules across policy version, evaluation and deployment proposal; flag scope expansion or narrowing; distinguish evaluated cohort from intended deployment cohort.

### AL384.28 — Exploration/exploitation history classification
Classify whether a decision arose from a fixed policy, randomized exploration, adaptive exploration, operator discretion or an unknown mechanism; verify assignment probability/propensity receipts when relevant; preserve exploration intent and actual assignment separately; no exploration policy is generated.

### AL384.29 — Evaluation data partition and leakage audit
Verify temporal, trajectory, entity and environment boundaries between policy development, revision selection, validation and final evaluation; detect overlapping episodes, repeated-subject leakage, post-revision tuning on holdout, outcome peeking and repeated adaptive selection; report invalidated evaluation claims without recalculating metrics.

### AL384.30 — Policy comparison identity audit
Check that baseline and candidate policies are version-pinned and compared under the same target question, horizon, outcome definition, population and data-generating assumptions; distinguish policy value, causal effect, predictive accuracy and operational performance; do not rank policies.

### AL384.31 — Multi-source observation conflict audit
Preserve conflicting observations and their source/version/availability metadata; determine whether the decision process saw a resolved value, a conflict state or one source only; compare resolver version and resolution timestamp; never use a later reconciliation to rewrite the historical input.

### AL384.32 — Missingness, censoring and interruption history audit
Distinguish not measured, not received, unavailable, censored, interrupted, structurally absent and explicitly negative; verify when the policy knew of missingness; ensure interruptions and dropout are not silently coded as no treatment or no event.

### AL384.33 — Decision rationale temporal fidelity audit
Check that cited reasons, evidence and constraints existed and were accessible at decision time; separate contemporaneous rationale from later explanation; preserve post-hoc interpretation as a new annotation; do not infer internal reasoning that was not recorded.

### AL384.34 — Cross-owner receipt continuity audit
Join policy, decision, causal, simulation, authorization, execution, realization, exposure, outcome and revision receipts by immutable IDs and digests; detect stale or mismatched references; verify ownership and schema versions; report missing handoffs without fabricating a substitute record.

### AL384.35 — Historical replay boundary audit
Verify that a replay uses the original policy and as-of information manifest, not current policy, current data, current feature code or current model defaults; keep deterministic replay, counterfactual re-analysis and hindsight reconstruction distinct; replay is read-only and cannot reproduce external effects.

### AL384.36 — Final adaptive-history integrity dossier
Aggregate all findings with policy lineage, decision timeline, as-of manifests, revision events, overrides, execution/exposure receipts, causal-evaluation assumptions, unresolved ambiguities and evidence references; retain per-check statuses and severity; do not collapse UNKNOWN into PASS or claim scientific validity, safety or authorization.

## 8. Invariants INV384-01–INV384-44

- **INV384-01:** A policy version is immutable after publication; changes create a new version and lineage edge.
- **INV384-02:** A decision is bound to exactly one resolved policy version or explicitly marked POLICY_VERSION_UNKNOWN.
- **INV384-03:** The decision cutoff is explicit, timezone-aware and provenance-backed.
- **INV384-04:** No information item is considered available solely because its event/measurement time precedes the cutoff.
- **INV384-05:** Each input's availability evidence must establish accessibility to the decision process by cutoff.
- **INV384-06:** Post-cutoff information cannot enter the historical decision input manifest.
- **INV384-07:** Late-arriving information is appended as a later event and cannot rewrite the original information set.
- **INV384-08:** Event time, valid time, observation time, availability time and ingestion time remain distinct fields.
- **INV384-09:** Incomparable clocks produce partial ordering or uncertainty, not fabricated ordering.
- **INV384-10:** A missing event is not equivalent to a negative event or zero exposure.
- **INV384-11:** Every sequential decision references an explicit trajectory and predecessor-history manifest.
- **INV384-12:** Temporal precedence alone does not establish causal ancestry.
- **INV384-13:** A policy branch trace must reference the exact policy and input versions.
- **INV384-14:** An output alone cannot prove which branch or rationale generated it.
- **INV384-15:** Proposed, reviewed, authorized, dispatched, executed and realized actions are distinct states.
- **INV384-16:** A policy recommendation never grants execution permission.
- **INV384-17:** An override never changes the historical policy definition.
- **INV384-18:** Overrides preserve actor, authority, reason, scope and original proposal.
- **INV384-19:** A revision candidate is not an approved policy.
- **INV384-20:** Approval does not imply activation; activation requires a prospective effective boundary.
- **INV384-21:** No policy revision is retroactively effective.
- **INV384-22:** In-flight trajectories follow an explicit transition contract; no silent mixed-version behavior is allowed.
- **INV384-23:** Concurrent revisions preserve branch identity and expected-parent lineage.
- **INV384-24:** A stale approval cannot silently approve a different candidate digest.
- **INV384-25:** Rollback does not delete the superseded policy or its historical decisions.
- **INV384-26:** Suspension, expiry, rollback and revision are distinct events.
- **INV384-27:** A revision rationale cites only evidence available by its evidence cutoff.
- **INV384-28:** Later evidence may support a later review but cannot become contemporaneous rationale.
- **INV384-29:** Outcome observation, predictive error, causal effect and policy utility are not interchangeable.
- **INV384-30:** A complete decision history does not prove causal identification.
- **INV384-31:** Time-varying confounding and treatment-confounder feedback remain explicit evaluation concerns.
- **INV384-32:** Positivity/overlap failure or unsupported policy actions are not hidden by extrapolation.
- **INV384-33:** Informative decision timing is retained when it may affect causal interpretation.
- **INV384-34:** Evaluation cohort, target scope, outcome and horizon remain version-pinned across comparisons.
- **INV384-35:** Exploration assignment and ordinary policy action are distinguishable.
- **INV384-36:** Evaluation holdouts cannot be reused invisibly for iterative policy selection.
- **INV384-37:** Repeated trajectories/entities cannot leak across partitions without explicit design accounting.
- **INV384-38:** Conflicting observations remain traceable; later resolution does not rewrite prior knowledge.
- **INV384-39:** Missing, censored, interrupted and structurally absent data remain distinct.
- **INV384-40:** Contemporaneous rationale and post-hoc explanation remain separate records.
- **INV384-41:** Cross-owner receipts must match immutable IDs, versions and digests.
- **INV384-42:** A replay uses the historical policy, information set and dependencies, not current defaults.
- **INV384-43:** Read-only audit findings cannot modify policy, evidence, execution state or authorization.
- **INV384-44:** UNKNOWN, PARTIAL, NOT_ASSESSABLE and CONFLICTED cannot be silently promoted to PASS.

## 9. Read-only projections

1. **PolicyLineageProjection:** policy IDs, versions, parent/supersedes edges, approval and effective intervals.
2. **DecisionAsOfProjection:** decision cutoff, frozen information manifest and item-level availability status.
3. **SequentialTrajectoryProjection:** ordered/partially ordered decision episodes, gaps, interruptions and predecessor links.
4. **PolicyBranchTraceProjection:** policy branch, condition path, inputs and fallback/abstention evidence.
5. **RevisionEvidenceProjection:** revision trigger, evidence cutoff, included/excluded evidence and candidate digest.
6. **ActivationBoundaryProjection:** approval, effective-from/to, suspension, expiry and in-flight trajectory boundary.
7. **OverrideDeviationProjection:** original proposal, override/deviation, authority, rationale and downstream propagation.
8. **EvaluationIntegrityProjection:** cohort, horizon, outcome, assumptions, partition manifests and holdout contamination findings.
9. **CrossOwnerReceiptProjection:** planner/simulator/causal/execution/realization/outcome/revision receipt joins.
10. **AdaptiveHistoryDossierProjection:** consolidated timeline and audit findings with unresolved status preserved.

All projections are transient, read-only views over canonical owner records. They are not new stores, registries, controllers or sources of truth.

## 10. Finding vocabulary

Use distinct statuses: PASS, FAIL, PARTIAL, UNKNOWN, NOT_ASSESSABLE, CONFLICTED, BLOCKED_BY_MISSING_RECEIPT, CLOCK_ORDER_UNRESOLVED, FUTURE_INFORMATION_LEAKAGE_CONFIRMED, FUTURE_INFORMATION_LEAKAGE_SUSPECTED, POLICY_VERSION_UNRESOLVED, RETROACTIVE_ACTIVATION, UNAUTHORIZED_OVERRIDE, EVALUATION_CONTAMINATED and OWNER_REVIEW_REQUIRED. A status is a finding, not a causal conclusion or action authorization.

## 11. Safety, governance and epistemic limits

- AL-384 never selects, optimizes, approves, activates, suspends or executes a policy.
- No autonomous policy mutation or automatic promotion from candidate to active knowledge.
- Human/authorized governance remains responsible for review, authorization and deployment decisions.
- Safety, legal, rights, privacy and domain-specific review are separate from causal evidence and cannot be inferred from a favorable effect estimate.
- A well-formed history does not prove the policy was effective, safe, fair, optimal or causally identified.
- An auditable policy can still be wrong; a reproducible decision can still be based on invalid assumptions.
- Self-generated receipts are not independent evidence of their own correctness.
- All corrections are append-only annotations; source history is never rewritten.

## 12. Acceptance criteria for specification review

1. Every algorithm has explicit inputs, ordered actions, outputs and failure/unknown paths.
2. All 44 invariants map to at least one algorithm and at least one EXP-297 scenario.
3. Every existing owner boundary is reviewed by the canonical owner before any integration claim.
4. At least one scenario covers every temporal field, every policy lifecycle transition and every cross-owner handoff.
5. Late-arriving data, clock skew, backfill, future-derived features, retroactive policy activation, stale approval, concurrent revision, in-flight transition, override and contaminated holdout have explicit negative cases.
6. No procedure duplicates policy learning, causal estimation, execution control, event storage or replay.
7. The specification remains L1 until owner review and structural inspection are complete; no runtime or empirical validation is implied.

## 13. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule. No real-world policy was changed or executed.
