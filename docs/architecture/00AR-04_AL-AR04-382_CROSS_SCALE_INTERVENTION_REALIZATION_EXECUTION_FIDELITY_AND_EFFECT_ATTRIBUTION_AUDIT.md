# AL-AR04-382 — Cross-Scale Intervention Realization, Execution Fidelity & Effect Attribution Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-381 · **Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Type:** read-only cross-owner assurance audit · **Research:** 81 · **Validation:** EXP-295 (84 scenarios)  
**Maturity:** L1 specification only; implementation and runtime validation are not claimed.

## 1. Purpose

AL-382 audits the transition from an already defined and authorized intervention to its actual lower-level realization, execution, exposure, measurement and outcome attribution.

**Question:** Given a versioned cross-scale intervention correspondence supplied by AL-216, can IThink establish what exact lower-level operation was authorized, dispatched, delivered, received and executed; how faithfully it matched the declared realization; what deviations, treatment versions, collateral changes and off-target effects occurred; what each target actually experienced; and whether downstream causal claims are bounded by those facts?

Lifecycle under audit:

`CausalQuery → AL-216 Correspondence → Authorized Realization → Preconditions → Dispatch → Delivery → Execution → Actual Exposure → Outcome Observation → Causal Attribution → Governed Handoff`

AL-382 is not another intervention mapper, causal model, experiment designer, action planner, safety controller, actuator, simulation engine, treatment-fidelity engine or effect estimator. It consumes owner-issued records and checks identity, continuity, fidelity, scope and evidential sufficiency. It does not choose, authorize, dispatch, execute, cancel, compensate or roll back an intervention.

## 2. Canonical ownership and non-duplication

| Existing owner | Canonical responsibility | AL-382 boundary |
|---|---|---|
| AL-216 | Causal emergence, scale definitions, coarse-graining and macro/micro intervention correspondence and realizability | Consume exact mapping version; do not remap or reclassify realizability |
| AL-214 | Parameterized-world counterfactual simulation and intervention validation | Consume simulated branches; never treat simulation as physical execution |
| AL-272-38 / AL-155 | Causal query, SCM, intervention semantics, identification and assumptions | Consume query/estimand identity; do not infer effects |
| AL-028 | Orchestration and execution routing | Consume dispatch/execution receipts |
| AL-071 / AL-089 | Authority, safety, permission and safe-stop governance | Consume authorization/stop receipts; never grant permission |
| AL-356 | Execution lifecycle conformance | Consume canonical execution-state transitions; do not replace lifecycle control |
| AL-130; AL-050/074 | Trace, provenance, persistence and event lineage | Consume immutable records and hashes |
| AL-367 | Downstream exposure and correction obligations after knowledge revision | Hand off historical exposure and correction references |
| AL-370 | Metacognitive handoff and feedback integrity | Consume control/feedback receipts without taking control authority |
| AL-378 | Cross-formalism query and counterfactual semantic equivalence | Consume exact equivalence verdicts |
| AL-381 | Emergent-property attribution and composition evidence integrity | Consume composition/claim attribution receipts |
| **AL-382** | **Cross-scale realization-to-execution fidelity and effect-attribution integrity** | **Audit whether intended intervention, authorized realization, actual execution, exposure and attributed outcome remain the same bounded causal episode across owners** |

AL-216 already owns correspondence, mapping ambiguity and macro/micro realizability. AL-382 must not duplicate it. AL-382 begins only after consuming that result and checks the downstream operational chain.

## 3. Explicit exclusions

AL-382 does not compute/approve mappings; choose among realizations; infer missing execution from command logs or outcomes; assign safety classifications; issue human approval; dispatch hardware/software operations; estimate treatment effects, mediation or compliance-adjusted effects; decide deviations are harmless; create a global intervention registry, exposure database, causal graph, execution state machine or fidelity score; mutate canonical records.

If owner review identifies a more specific canonical owner for any field or transition, AL-382 defers to it and records the interface rather than creating a competing source of truth.

## 4. Foundational distinctions

The following are distinct events and epistemic states:

1. Intervention definition: formal causal operation in a pinned model/query.
2. Cross-scale correspondence: AL-216 mapping from macro operation to lower-level realization(s).
3. Authorization: permission for an exact operation, target, context, time window and scope.
4. Assignment/offer: unit allocation or offer in a study/procedure.
5. Dispatch: command/instruction issued.
6. Delivery: intended recipient/actuator received the operation/payload.
7. Execution: operation actually performed.
8. Receipt/exposure: target was exposed; this may differ from successful delivery.
9. Uptake/adherence/enactment: distinct recipient-level constructs, only where domain-defined.
10. Fidelity: multidimensional comparison of realized content, dose, duration, frequency, timing, coverage, delivery quality and context with the declared protocol.
11. Outcome observation: measured variable at specified unit, time, context and measurement procedure.
12. Causal attribution: inference governed by exact estimand, model, assignment/exposure semantics and assumptions.

A successful command is not execution evidence. Execution is not necessarily receipt by the intended target. Receipt is not necessarily adherence. Fidelity is not a universal scalar. An outcome following an operation is not, by temporal order alone, proof that the operation caused it.

## 5. Typed episode model

Define a read-only episode view:

`E=(Q,C,R,A,P,D,L,X,H,V,O,Y,W)`

- `Q`: causal query, estimand, outcome and target population;
- `C`: AL-216 correspondence ID/version and exact mapping branch;
- `R`: selected lower-level realization identity/version;
- `A`: authorization and authority envelope;
- `P`: precondition/readiness receipts;
- `D`: dispatch and delivery records;
- `L`: canonical execution lifecycle transitions;
- `X`: actual exposure and fidelity evidence;
- `H`: deviations, collateral changes, co-interventions and off-target effects;
- `V`: measurement/telemetry validity;
- `O`: outcome observations;
- `Y`: causal attribution and uncertainty receipts;
- `W`: owner handoff, provenance, versions and downstream claim payloads.

### 5.1 Required identity fields

Preserve intervention/query/estimand ID and version; AL-216 correspondence and mapping path; macro operation and selected micro operation(s); system/composition/component/target-unit IDs and versions; authorization ID, authority, scope, conditions and expiry; protocol/procedure/software/firmware/tool/equipment version; dispatch/delivery/execution/exposure/observation event IDs; event time, recording time, clock source and time uncertainty; operator/agent/actuator identity and qualification receipt where relevant; dose, intensity, frequency, duration, timing, sequence, coverage and measured exposure; telemetry source/calibration/sampling/missingness/transformation; deviations, co-interventions, collateral changes and compensation; outcome identity, units, measurement method, context and horizon; evidence class, uncertainty, source lineage, dependence and owner status.

Unknown fields remain unknown. They are never filled from neighboring events, defaults, expected protocol values or downstream outcomes.

### 5.2 Fidelity is a vector, not an invented score

`F=(f_c,f_d,f_t,f_r,f_q,f_g,f_k,f_x)`

- `f_c`: content fidelity;
- `f_d`: dose/intensity/duration/frequency fidelity;
- `f_t`: temporal and sequence fidelity;
- `f_r`: reach and coverage;
- `f_q`: delivery quality/competence;
- `f_g`: recipient receipt, uptake/adherence/enactment where applicable;
- `f_k`: context and implementation adaptation;
- `f_x`: measurement/exposure ascertainment quality.

Each dimension is a structured owner-grounded status with evidence, uncertainty, scope and missingness. AL-382 must not collapse these into a universal numeric score or use one dimension to impute another. Any domain-specific aggregate requires a separate owner and validation.

## 6. Realization-to-attribution procedure

1. Pin exact causal question, estimand, population/unit, outcome, horizon, intended intervention and downstream claim.
2. Read AL-216's exact correspondence version, branch, constraints, physical scope, ambiguity and realizability status; do not recompute it.
3. Resolve the exact selected realization. If only ABSTRACT_ONLY, UNKNOWN or UNREALIZABLE is supplied, do not claim physical realization.
4. Verify owner-issued authorization for exact target, operation, version, scope, environment and time window. Missing/expired/out-of-scope authorization blocks assertion that execution was permitted.
5. Verify readiness, target state, resource envelope, interlocks and environmental conditions from canonical owners.
6. Link dispatch to recipient acknowledgement and delivery receipt; preserve failure, timeout, retries and duplicate delivery.
7. Consume AL-356/AL-028 execution lifecycle receipts. Do not infer completion from an issued command, planned schedule or success-shaped response.
8. Bind target-specific telemetry/observations to exact operation, dose, timing, content and duration. Separate exposure from assignment and receipt.
9. Compare actual evidence against the declared protocol; retain per-dimension deviations, uncertainty and applicability.
10. Resolve treatment versions, co-interventions, operator adaptations, off-target effects, spillovers, compensation and concurrent state changes.
11. Check sensor calibration, sampling, clocks, missingness, transformations, data provenance and observation coverage.
12. Bind outcome to exact target/variable/time horizon and verify temporal ordering without converting temporal order into causality.
13. Check whether causal analysis refers to assignment, offer, dispatch, delivery, actual exposure, adherence or a version-specific operation. Preserve estimand identity and post-treatment assumptions.
14. Set an evidence-bounded claim ceiling: assignment/offer effect; delivered-intervention description; received-exposure description; fidelity-qualified effect; or model-based/hypothetical effect. AL-382 estimates no effect.
15. Verify handoff payloads, versions, provenance and before/after hashes; return deterministic receipt.

## 7. Status vocabulary

Statuses describe evidence, not commands or authorization.

**Realization/execution:** `CORRESPONDENCE_PINNED`, `ABSTRACT_ONLY`, `REALIZATION_SELECTED`, `AUTHORIZATION_VERIFIED`, `PRECONDITIONS_VERIFIED`, `DISPATCH_RECORDED`, `DELIVERY_CONFIRMED`, `EXECUTION_CONFIRMED`, `PARTIALLY_EXECUTED`, `EXECUTION_FAILED`, `EXECUTION_INTERRUPTED`, `EXECUTION_UNKNOWN`, `EXPOSURE_CONFIRMED`, `EXPOSURE_PARTIAL`, `EXPOSURE_UNKNOWN`.

**Fidelity:** `FIDELITY_SUPPORTED_WITHIN_SCOPE`, `CONTENT_DEVIATION`, `DOSE_DEVIATION`, `TIMING_DEVIATION`, `COVERAGE_GAP`, `DELIVERY_QUALITY_UNRESOLVED`, `RECEIPT_OR_ADHERENCE_UNRESOLVED`, `CONTEXT_ADAPTATION_RECORDED`, `MEASUREMENT_VALIDITY_UNRESOLVED`, `TREATMENT_VERSION_MISMATCH`, `COLLATERAL_CHANGE_PRESENT`, `OFF_TARGET_EFFECT_RECORDED`, `INTERFERENCE_RISK_UNRESOLVED`.

**Attribution:** `ASSIGNMENT_EFFECT_ONLY`, `OFFER_EFFECT_ONLY`, `DELIVERY_DESCRIPTION_ONLY`, `RECEIPT_DESCRIPTION_ONLY`, `EXPOSURE_DESCRIPTION_ONLY`, `FIDELITY_QUALIFIED_ATTRIBUTION`, `MODEL_BASED_HYPOTHETICAL_EFFECT`, `CAUSAL_ATTRIBUTION_UNRESOLVED`, `ESTIMAND_MISMATCH`, `POST_TREATMENT_BIAS_RISK`, `CROSS_SCALE_EFFECT_MAPPING_UNVERIFIED`, `UNKNOWN_OR_INCOMPLETE`.

No status implies permission to act. Contradictory owner records remain visible.

## 8. Algorithms AL382.01–AL382.36

### AL382.01 — Pin exact causal query, estimand, target and intervention claim

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.02 — Consume AL-216 correspondence without recomputing it

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.03 — Resolve exact intervention identity and version

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.04 — Pin selected lower-level realization and protocol version

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.05 — Verify owner-issued authorization scope and expiry

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.06 — Verify preconditions, readiness and resource envelope

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.07 — Bind dispatch command, payload, target and idempotency key

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.08 — Distinguish dispatch from recipient/actuator delivery

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.09 — Require execution evidence rather than command intent

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.10 — Compare delivered dose, intensity, frequency and duration

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.11 — Compare active content and required operation sequence

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.12 — Compare actual timing, order and synchronization

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.13 — Audit target reach and unit-level coverage

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.14 — Consume operator/actuator qualification evidence

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.15 — Distinguish delivery, receipt, uptake, adherence and enactment

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.16 — Detect materially distinct treatment versions

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.17 — Preserve selected operation within set-valued correspondence

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.18 — Record collateral changes and concurrent interventions

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.19 — Audit off-target effects and unintended pathways

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.20 — Audit cross-unit spillovers and interference assumptions

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.21 — Represent partial, interrupted and failed execution

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.22 — Distinguish retries, duplicate commands and repeated exposures

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.23 — Bind rollback and compensation without erasing exposure history

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.24 — Record operator/context adaptation as realized variants

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.25 — Validate sensor, telemetry, clock and sampling provenance

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.26 — Reconstruct target-specific actual exposure with unknown intervals

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.27 — Classify deviations by type, magnitude, timing and evidence

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.28 — Preserve uncertainty about execution and exposure

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.29 — Bind outcome to target, variable, measurement and horizon

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.30 — Audit event-time and outcome temporal ordering

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.31 — Set evidence-bounded ceiling for causal attribution

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.32 — Preserve assignment/offer versus received-treatment estimands

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.33 — Audit post-treatment conditioning and adherence selection

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.34 — Check cross-scale effect claim against AL-216 mapping and execution

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.35 — Preserve owner handoff, versions, provenance and corrections

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

### AL382.36 — Emit deterministic read-only assurance receipt

Consume exact owner records, preserve version/provenance/uncertainty, compare against the pinned query and protocol, and emit only a bounded audit finding. Do not perform the underlying intervention or infer missing facts.

## 9. Invariants INV382-01–INV382-44

1. **INV382-01** — Intervention identity is exact and versioned.
2. **INV382-02** — AL-216 owns cross-scale intervention correspondence.
3. **INV382-03** — AL-382 never recomputes or overrides AL-216 mappings.
4. **INV382-04** — Abstract macro operations are not physical execution.
5. **INV382-05** — Set-valued mappings preserve selected realization and alternatives.
6. **INV382-06** — Assignment is not authorization, dispatch, delivery or execution.
7. **INV382-07** — Authorization is not proof of dispatch or execution.
8. **INV382-08** — Dispatch acknowledgement is not proof of delivery.
9. **INV382-09** — Delivery is not proof of correct execution or exposure.
10. **INV382-10** — Planned exposure is not actual exposure.
11. **INV382-11** — Missing evidence remains UNKNOWN or INCOMPLETE.
12. **INV382-12** — Every execution receipt binds target, operation, version and time.
13. **INV382-13** — Every realization is assessed against its own approved protocol.
14. **INV382-14** — Materially different treatment versions are not merged without evidence.
15. **INV382-15** — Dose, duration, frequency and intensity remain distinct.
16. **INV382-16** — Content fidelity and delivery competence remain distinct.
17. **INV382-17** — Reach and coverage are distinct from receipt and adherence.
18. **INV382-18** — Receipt, uptake, adherence and enactment remain distinct where applicable.
19. **INV382-19** — Partial, interrupted and failed execution is represented explicitly.
20. **INV382-20** — Retries and duplicates are not silently counted as independent exposures.
21. **INV382-21** — Rollback does not erase historical exposure.
22. **INV382-22** — Collateral changes and co-interventions remain visible.
23. **INV382-23** — Off-target effects are not absorbed into intended effects.
24. **INV382-24** — Cross-unit interference is checked or left unresolved.
25. **INV382-25** — Operator adaptation is represented as a realization variant.
26. **INV382-26** — Measurement validity is not inferred from sensor availability.
27. **INV382-27** — Telemetry preserves clock and event-time semantics.
28. **INV382-28** — Unobserved exposure intervals are not made certain by interpolation.
29. **INV382-29** — Deviation magnitude and uncertainty remain explicit.
30. **INV382-30** — Outcome identity, unit, horizon and measurement are pinned.
31. **INV382-31** — Temporal precedence alone does not prove causation.
32. **INV382-32** — Assignment-based and received-treatment estimands are never conflated.
33. **INV382-33** — Post-treatment variables are not baseline confounders without valid argument.
34. **INV382-34** — Attribution cannot exceed realized intervention and supported assumptions.
35. **INV382-35** — Macro effect claims require matching AL-216 mapping and execution evidence.
36. **INV382-36** — Component execution success does not imply system-level success.
37. **INV382-37** — Owner receipts retain versions, provenance and uncertainty.
38. **INV382-38** — Conflicting execution records remain visible.
39. **INV382-39** — Unavailable sources do not become negative factual assertions.
40. **INV382-40** — Historical exposure remains bound to protocol and composition version.
41. **INV382-41** — Corrections do not overwrite original event history.
42. **INV382-42** — Every fidelity statement identifies its supporting evidence and rule.
43. **INV382-43** — Read-only audit cannot authorize, dispatch or execute.
44. **INV382-44** — Identical pinned inputs and rules produce deterministic output.

## 10. Transient read-only projections

1. **InterventionIdentityProjection** — exact causal query, estimand, intervention, target and version identity.
2. **CrossScaleCorrespondenceProjection** — AL-216 mapping version, selected realization, ambiguity and constraints.
3. **AuthorizationAndScopeProjection** — authorization, authority, consent, scope, conditions and expiry.
4. **PreconditionAndReadinessProjection** — preconditions, readiness, target state, interlocks and resource envelope.
5. **DispatchAndDeliveryProjection** — dispatch, acknowledgement, delivery, retries and duplicate events.
6. **ExecutionFidelityProjection** — content, dose, timing, reach, quality, uptake and context fidelity dimensions.
7. **ActualExposureProjection** — target-specific realized exposure with known, partial and unknown intervals.
8. **DeviationAndCollateralProjection** — deviations, co-interventions, collateral changes, compensation and off-target pathways.
9. **TelemetryValidityProjection** — sensor/telemetry identity, calibration, clock, sampling, missingness and transformation lineage.
10. **OutcomeAttributionProjection** — outcome binding, estimand semantics, attribution ceiling, uncertainty and owner handoff.

Projections are ephemeral audit views over canonical owner records, not registries, stores, lifecycle controllers or sources of truth.

## 11. Failure and escalation conditions

Report explicit reasons rather than coercing them into Boolean success/failure: correspondence missing/stale/version-conflicted; selected realization outside approved correspondence; authorization absent/expired/revoked/scope-mismatched; precondition evidence absent/stale; dispatch without delivery; delivery without execution; execution without target-specific exposure evidence; duplicate/retried operation with unresolved exposure; actual treatment version differs from declared intervention; fidelity dimensions missing/contradictory/outside tolerance; outcome telemetry invalid or temporally unresolved; assignment-based result described as received-treatment effect; post-treatment selection/adherence conditioning changes estimand without valid identification; interference/co-intervention/collateral changes invalidate intended attribution; macro effect claimed without exact AL-216 mapping and matching lower-level execution; simulation/plan/command/expected response misrepresented as physical execution; resource exhaustion or missing owner response prevents reconstruction.

Return `UNKNOWN_OR_INCOMPLETE` whenever evidence is insufficient. Do not create missing records or resolve scientific disputes.

## 12. Research interpretation limits

Research 81 supports separating intended intervention, implementation, delivery, receipt, adherence, exposure, treatment versions and outcomes. It does not imply a universal fidelity metric or one implementation model for every engineered, biological, social or computational system.

Implementation-fidelity literature often studies complex health/behavioral interventions. Its conceptual distinctions are useful, but measurement instruments and constructs must not be transferred unchanged to physical actuators or software execution. Each domain must define and validate its own observable fidelity dimensions.

## 13. Deliverables and validation status

- 36 algorithms AL382.01–AL382.36.
- 44 invariants INV382-01–INV382-44.
- 10 transient read-only projections.
- Research dossier 81.
- EXP-295: 84 scenarios T295-001–T295-084.
- README and source index entries.

**Status:** architecture specification WRITTEN; Research 81 WRITTEN; EXP-295 documented, NOT_STARTED; canonical owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN.

L1 completion means a detailed reviewable specification only. It does not mean IThink can inspect live actuators, measure fidelity, execute interventions or estimate causal effects.
