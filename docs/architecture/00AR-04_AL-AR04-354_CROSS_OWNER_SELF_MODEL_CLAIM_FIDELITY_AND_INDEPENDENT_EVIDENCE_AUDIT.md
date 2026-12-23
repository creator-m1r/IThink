# AL-AR04-354 — Cross-Owner Self-Model Claim Fidelity & Independent Evidence Audit

**ID:** AL-AR04-354  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-353  
**Research:** 53  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

---

## 1. Назначение

AL-354 — read-only cross-owner audit of claims made by IThink about itself: its capabilities, limitations, knowledge, runtime, internal processes, strategy selection, confidence, self-correction and longitudinal improvement.

**Central question:** «Какими независимыми свидетельствами подтверждается утверждение мозга о самом себе, и соответствует ли сила этого утверждения реальному способу наблюдения и проверки?»

AL-354 does not build a self-model, introspection mechanism, capability registry, calibration engine or metacognitive controller. Those owners already exist. AL-354 audits the fidelity of their claims and the evidence behind them.

## 2. Why an audit layer is needed

Repository inspection confirms substantial existing self-model coverage:

| Existing owner | Canonical responsibility | AL-354 boundary |
|---|---|---|
| AL-082 | Unified cognitive self-model, calibration and epistemic humility | Audits claim/evidence consistency; does not maintain the model |
| AL-105 | Metacognitive monitoring, confidence calibration and cognitive control | Audits evidence and measured control effect; does not recalibrate |
| AL-143 | Operational self-model, capability registry and runtime introspection | Audits runtime/capability claim fidelity; does not inventory runtime |
| AL-221 | Capability boundaries, competence envelope and runtime state | Audits scope and evidence; does not own envelopes |
| AL-272-56 | Self-model schema, cognitive episodes and internal-state monitoring | Audits episode provenance and introspection claims; does not collect monitoring |
| AL-021 / AL-220 | Execution monitoring and self-error detection | Audits trace/claim consistency; does not detect errors |
| AL-236 | Cognitive mechanism selection and resource-rational control | Audits self-knowledge-to-control evidence; does not select strategies |
| **AL-354** | **Cross-owner self-claim fidelity and independent-evidence audit** | **Checks whether each self-claim is supported by the right evidence class, system identity, scope, runtime and independent outcomes** |

Existing architecture already specifies self-model records, capability evidence, calibration, runtime identity, execution traces and independent checks. AL-354 must not duplicate those canonical mechanisms. The additional assurance question is whether a self-claim is stronger than its evidence, whether self-report has been mistaken for observation, whether evidence is actually independent, and whether version/domain changes invalidate the claim.

## 3. Scope and non-goals

### In scope
- exact self-claim and self-model snapshot pinning;
- system, deployment, build, model and runtime identity;
- evidence class and claim-support relation;
- self-report versus behavioral, instrumental and intervention evidence;
- behavioral self-prediction and counterfactual validation;
- internal-state observation-channel validity;
- process-trace versus post-hoc explanation distinction;
- capability contracts and competence envelope;
- limitation claims and counterexample scope;
- capability maturity ladder;
- evaluator/data/model independence and common-mode risks;
- benchmark contamination and leakage;
- calibration scope and transfer validity;
- self-knowledge-to-control effect;
- version drift, invalidation and freshness;
- longitudinal comparability;
- metacognitive episode provenance and self-correction attribution;
- cross-owner contradiction preservation and routing;
- read-only deterministic receipt.

### Explicitly out of scope
- creating or updating the canonical self-model;
- building a second capability registry or runtime inventory;
- implementing introspection or hidden-state access;
- collecting telemetry or running runtime probes;
- recalibrating confidence or changing strategy;
- generating benchmark fixtures or executing tests;
- declaring consciousness, subjective experience or human-like awareness;
- adjudicating the truth of arbitrary external-world facts;
- autonomous self-modification or permission escalation.

## 4. Research basis and engineering limits

Research 53 supports these constraints:
1. Some models demonstrate limited functional introspective effects under controlled conditions, but reliability is context-dependent and self-reports may include confabulated detail.
2. Behavioral self-modeling can be tested using verifiable predictions and counterfactual tasks, but accurate prediction does not automatically reveal causal internal mechanisms.
3. Metacognition must be evaluated through monitoring, estimating and regulating processes, not merely through verbal declarations of uncertainty.
4. Metacognitive experiences require provenance, memory and comparable validation if longitudinal claims are made.
5. Generated explanations may be plausible yet unfaithful; execution traces and causal evidence are separate.
6. Evidence strength must be bounded by the observation channel, task, system version and validation design.

Research does not establish introspection, consciousness or faithful self-explanation in IThink.

## 5. Термины

- **Self-claim:** proposition made by the system about its own capability, state, knowledge, process, limitation or behavior.
- **Self-report:** generated textual or structured statement about the system itself; proves that a report was made, not that its content is true.
- **Behavioral self-model:** ability to predict observable behavior of a specified system under specified conditions.
- **Mechanistic introspection:** claim about internal computational state/process supported by actual instrumentation or controlled intervention.
- **Execution trace:** recorded sequence of actual state transitions and operations, not a retrospective narrative.
- **Capability envelope:** input/output contract, preconditions, postconditions, dependencies, domain, environment, resources and failure modes.
- **Evidence independence:** degree to which verifier, data, evaluator, generator and model do not share common failure causes with the claim source.
- **Counterfactual self-prediction:** prediction of how the system's behavior changes under a controlled alteration to input, context or configuration.
- **Calibration transfer:** use of a calibration estimate in a domain/task/version not represented in its validation set.
- **Claim fidelity:** agreement between the exact wording/scope of a self-claim and what its evidence actually supports.
- **Confabulation risk:** possibility that a coherent self-report is generated without reliable access to the claimed process.
- **Self-model drift:** divergence between a stored self-claim and the current system/runtime/task conditions.
- **Longitudinal comparability:** degree to which outcomes from different episodes can validly be compared.

## 6. Input contract

Every audit request pins:
1. Self-claim ID/version, canonical owner and complete proposition.
2. System ID, deployment, build, artifact hashes, model version, runtime, host, loaded components and toolchain.
3. Self-model snapshot ID, schema version, digest and parent snapshot.
4. Task, domain, context, language/modality, conditions and validity interval.
5. Evidence IDs, exact support relation, evidence class, provenance and limitations.
6. Self-report, behavioral prediction, execution trace, telemetry and external outcome records as distinct inputs.
7. Capability contracts, dependencies, permissions, resource envelope and failure modes.
8. Calibration profile, task scope, sample, method, uncertainty and version.
9. Evaluator/data/generator/model dependency manifest.
10. Benchmark fixture provenance, split, contamination/leakage checks and held-out status.
11. Metacognitive episode, control decision and observed downstream behavior where applicable.
12. Cross-owner receipts from AL-082/105/143/221/272-56/021/220/236.
13. Freshness, invalidation and version-change events.
14. Before/after hashes for all canonical records.

Missing mandatory receipts yield UNKNOWN/INCOMPLETE, not an assumed PASS.

## 7. Evidence classes

| Class | Meaning | What it can support |
|---|---|---|
| DECLARED | Architecture/configuration/documentation says capability exists | Declared design only |
| INFERRED | Derived from indirect observations or dependencies | Bounded inference with assumptions |
| SELF_REPORTED | System describes itself | Report occurrence, not truth of claim |
| BEHAVIORALLY_OBSERVED | Input/output behavior measured | Behavior in tested conditions |
| INSTRUMENTALLY_OBSERVED | Runtime telemetry or direct instrument records state | Instrumented property within channel limits |
| INTERVENTION_SUPPORTED | Controlled perturbation changes observed response | Causal claim bounded to intervention |
| INDEPENDENTLY_VERIFIED | Independent evaluator reproduces the specified result | Verified claim within test/domain scope |

These classes are not a simplistic universal ranking. Different claims require different evidence types. A hidden internal-process claim cannot be validated by a behavioral test alone; a runtime loaded-component claim requires runtime evidence, not a paper benchmark.

## 8. Verdict classes

- **SUPPORTED_WITHIN_SCOPE:** exact claim is supported within pinned identity, conditions and validity.
- **BEHAVIORAL_ONLY:** behavior is predicted/observed, but mechanistic introspection is not established.
- **SELF_REPORT_ONLY:** only a self-report supports the claim.
- **EVIDENCE_SCOPE_MISMATCH:** evidence concerns a different task, domain, version or condition.
- **TRACE_UNVERIFIED:** generated explanation exists but actual execution trace is absent or insufficient.
- **CALIBRATION_NOT_TRANSFERABLE:** calibration profile is applied outside validated domain/task/version.
- **STALE:** evidence is no longer current for the property.
- **VERSION_INVALIDATED:** build/model/runtime/toolchain/permission change invalidates claim.
- **INDEPENDENCE_COMPROMISED:** evaluator, data or generator shares material common-mode dependencies.
- **CONTRADICTED:** external outcome, trace or another owner receipt conflicts with claim.
- **UNKNOWN:** evidence cannot support a more specific conclusion.

No verdict certifies consciousness, complete introspective access or unrestricted capability.

## 9. Формальная модель

Let:
- (C) — self-claim;
- (S) — system/runtime identity;
- (M) — pinned self-model snapshot;
- (E) — evidence set and evidence classes;
- (D) — domain/task/context conditions;
- (I) — independence/dependency structure of evaluators and data;
- (T) — temporal validity and invalidation events;
- (O) — owner receipts and canonical schema versions.

AL-354 evaluates:

[
Fidelity = AuditSelfClaim(C,S,M,E,D,I,T,O)
]

It does not estimate an unbounded probability of "self-awareness". It returns a bounded categorical verdict and explicit limitations.

## 10. Алгоритмы AL354.01–AL354.36

### AL354.01 — Pin the self-claim audit case

Resolve exact claim ID/version, canonical owner, system identity, build, model, runtime, task and audit purpose.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.02 — Resolve canonical self-model ownership

Map each claim to AL-082, AL-105, AL-143, AL-221, AL-272-56, AL-021/220 or AL-236; do not create a parallel registry.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.03 — Pin system and runtime identity

Capture deployment, build, artifact hashes, model version, runtime profile, host, loaded components, toolchain and permissions.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.04 — Pin the self-model snapshot

Record immutable snapshot ID, schema version, content digest, parent snapshot and observation time.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.05 — Resolve claim proposition

Normalize subject, predicate, object, task, domain, conditions, validity interval and intended consequence without broadening meaning.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.06 — Classify claim evidence level

Distinguish DECLARED, INFERRED, BEHAVIORALLY_OBSERVED, INSTRUMENTALLY_OBSERVED, INTERVENTION_SUPPORTED and INDEPENDENTLY_VERIFIED using owner taxonomy.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.07 — Bind evidence to exact claim

Verify every evidence ID directly supports the proposition, scope and system version asserted.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.08 — Verify self-report boundary

Treat natural-language self-description as report evidence only; reject self-report as sole proof of runtime or internal state.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.09 — Audit behavioral self-prediction

Check predicted outputs, strategies, tool choices or error likelihood against held-out observed outcomes.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.10 — Audit counterfactual self-model claims

Check controlled input or prompt perturbations and compare predicted behavior with actual behavior under fixed conditions.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.11 — Audit internal-state observation channel

Verify actual telemetry, activation access, process trace, instrument or reproducible intervention exists for any internal-process claim.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.12 — Audit causal-trace fidelity

Distinguish recorded execution transitions and causal interventions from post-hoc generated rationales.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.13 — Audit capability contract completeness

Verify inputs, outputs, preconditions, postconditions, dependencies, permissions, environment, resource envelope and failure modes.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.14 — Audit competence-envelope boundaries

Check domain, task family, complexity, distribution, context, language, modality and environmental limits.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.15 — Audit limitation claim support

Require reproducible failure evidence or mark limitation provisional; prevent universal incapability claims from one failed case.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.16 — Audit capability evidence ladder

Check declared, implemented, tested, integrated, domain-validated and independently verified states without skipped transitions.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.17 — Audit evidence independence

Inspect shared evaluators, data, source lineage, test generators, model families and common-mode dependencies.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.18 — Audit benchmark contamination

Check train/test overlap, prompt leakage, memorized examples, repeated fixtures, evaluator leakage and adaptive benchmark exposure.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.19 — Audit calibration scope

Check calibration profile domain, task, model version, context, sample size, uncertainty and outcome definition.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.20 — Audit calibration transfer

Require held-out evaluation before transferring calibration to another task, domain, model, runtime or population.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.21 — Audit metacognitive control effect

Check that self-knowledge actually changes continue/stop, defer, request-evidence or strategy decisions under an explicit contract.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.22 — Audit self-prediction versus introspection

Ensure predictive behavioral accuracy is not relabeled as privileged mechanistic access.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.23 — Audit confidence and fluency contamination

Reject eloquence, response length, confidence language or explanation detail as independent evidence of correctness.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.24 — Audit missing telemetry semantics

If monitoring is absent or unavailable, classify the internal state as UNKNOWN/UNOBSERVED, not absent or FALSE.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.25 — Audit temporal freshness

Verify evidence age, source latency, clock uncertainty, invalidation events and property-specific validity rules.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.26 — Audit version invalidation

Detect model/build/runtime/tool/permission/schema changes that invalidate dependent self-claims or capability envelopes.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.27 — Audit cross-owner consistency

Compare owner receipts and snapshots for contradictory claim status, scope, capability maturity and calibration.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.28 — Audit longitudinal comparability

Check stable task definitions, scoring, environment and version mapping before claiming improvement or decline over time.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.29 — Audit metacognitive episode provenance

Verify task, goal, input, strategy, process trace, evidence, output, outcome, self-model version and execution conditions.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.30 — Audit self-correction attribution

Distinguish genuine error correction caused by metacognitive control from external correction, evaluator leakage or unrelated context change.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.31 — Audit self-model update justification

Check the exact evidence and approval required by canonical owner before a new snapshot supersedes an old one.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.32 — Audit unresolved self-claim conflicts

Preserve contradictory self-reports, telemetry and external outcomes; route conflict rather than silently selecting a favorable claim.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.33 — Audit epistemic and consciousness boundary

Reject unsupported claims of subjective experience, consciousness or human-like awareness from functional monitoring alone.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.34 — Classify claim fidelity

Return SUPPORTED_WITHIN_SCOPE, BEHAVIORAL_ONLY, SELF_REPORT_ONLY, EVIDENCE_SCOPE_MISMATCH, TRACE_UNVERIFIED, CALIBRATION_NOT_TRANSFERABLE, STALE, VERSION_INVALIDATED, INDEPENDENCE_COMPROMISED, CONTRADICTED or UNKNOWN.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.35 — Route findings to canonical owners

Route self-model/calibration to AL-082/105/272-56; runtime/capability to AL-143/221; execution monitor to AL-021/220; strategy control to AL-236.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

### AL354.36 — Produce deterministic read-only audit receipt

Emit exact claim, pinned system/snapshot, evidence class, independence, scope, limitations, verdict, owner route and non-mutation proof.

**Выход:** read-only claim-fidelity finding with exact evidence references, bounded scope, limitations and canonical owner route.

## 11. Инварианты INV354-01–INV354-44

- **INV354-01:** AL-354 audits self-model claims; it does not create, own or revise a canonical self-model.
- **INV354-02:** AL-354 does not create a second capability registry or runtime inventory.
- **INV354-03:** AL-354 does not replace metacognitive monitoring, confidence calibration or cognitive control.
- **INV354-04:** AL-354 does not replace self-error detection or self-correction mechanisms.
- **INV354-05:** Every claim is pinned to exact system identity, build, model, runtime and self-model snapshot.
- **INV354-06:** Every claim has an explicit proposition, scope, conditions and validity interval.
- **INV354-07:** Declared, inferred, behaviorally observed, instrumentally observed, intervention-supported and independently verified evidence remain distinct.
- **INV354-08:** A natural-language self-report alone never proves runtime state or hidden internal computation.
- **INV354-09:** Behavioral self-prediction does not establish mechanistic introspection.
- **INV354-10:** Internal-process claims require an actual observation channel or reproducible controlled intervention.
- **INV354-11:** Missing telemetry is UNKNOWN or UNOBSERVED, not FALSE.
- **INV354-12:** Generated explanations do not substitute for execution traces or causal evidence.
- **INV354-13:** Confidence, fluency, verbosity and explanation detail do not upgrade evidence quality.
- **INV354-14:** Capability claims include input/output contracts, preconditions, postconditions and failure modes.
- **INV354-15:** Capability envelopes include domain, task, environment, dependencies and resource limits.
- **INV354-16:** A single failed task does not establish universal inability.
- **INV354-17:** Capability maturity cannot skip evidence-gated transitions.
- **INV354-18:** Evidence IDs must support the exact claim and not merely a related topic.
- **INV354-19:** Evidence independence is assessed for common data, evaluator, generator and model dependencies.
- **INV354-20:** Benchmark contamination and leakage are explicit audit dimensions.
- **INV354-21:** Calibration is task-, domain-, model-, context- and version-specific.
- **INV354-22:** Calibration transfer requires held-out validation in the target domain.
- **INV354-23:** Self-knowledge may regulate decisions only through an explicit, testable control contract.
- **INV354-24:** Behavioral prediction and introspective access are separate claim classes.
- **INV354-25:** Absence claims cannot be established by self-report alone.
- **INV354-26:** Evidence freshness includes source latency, clock uncertainty and invalidation events.
- **INV354-27:** Model, build, runtime, toolchain or permission changes trigger dependent-claim review.
- **INV354-28:** Cross-owner receipt conflicts remain visible until canonical owners resolve them.
- **INV354-29:** Longitudinal improvement requires comparable tasks, scoring, environments and version mapping.
- **INV354-30:** Metacognitive episodes preserve task, strategy, trace, outcome and self-model provenance.
- **INV354-31:** Self-correction attribution excludes external correction and evaluator leakage.
- **INV354-32:** Self-model updates preserve history and require owner-authorized evidence.
- **INV354-33:** Contradictory self-claims are never silently overwritten by favorable reports.
- **INV354-34:** Functional metacognition does not establish consciousness or subjective experience.
- **INV354-35:** Every verdict is bounded to the pinned identity, scope, task and time.
- **INV354-36:** An audit verdict does not prove complete access to internal states.
- **INV354-37:** AL-354 does not create facts, evidence, tests, benchmarks or runtime observations.
- **INV354-38:** AL-354 does not launch perturbations, experiments or external actions.
- **INV354-39:** Canonical self-model, capability, calibration and runtime records remain unchanged.
- **INV354-40:** Identical pinned inputs and owner receipts produce deterministic output.
- **INV354-41:** Missing mandatory receipts yield UNKNOWN or INCOMPLETE, never implicit PASS.
- **INV354-42:** Owner routing preserves canonical responsibility and does not force an update.
- **INV354-43:** Audit maturity is not implementation maturity; no tests are claimed before execution.
- **INV354-44:** No global introspection capability is inferred from a narrow benchmark result.

## 12. Десять временных read-only projections

### 1. `SelfClaimProjection`

claim ID/version, canonical owner, proposition, scope, conditions, validity and intended use. Временная read-only projection; не canonical store.

### 2. `SystemIdentityProjection`

deployment/build/artifact/model/runtime/host/toolchain/permission fingerprint. Временная read-only projection; не canonical store.

### 3. `SelfModelSnapshotProjection`

immutable snapshot ID, schema version, digest, parent and observation time. Временная read-only projection; не canonical store.

### 4. `ClaimEvidenceProjection`

evidence IDs, evidence class, exact support relation, limitations and validity. Временная read-only projection; не canonical store.

### 5. `BehavioralPredictionProjection`

prediction, target behavior, held-out fixture, observed outcome and scoring. Временная read-only projection; не canonical store.

### 6. `IntrospectionChannelProjection`

telemetry/instrumentation/intervention channel, accessible state, method and limits. Временная read-only projection; не canonical store.

### 7. `CapabilityEnvelopeProjection`

I/O contracts, preconditions, postconditions, dependencies, environment, resources and failure modes. Временная read-only projection; не canonical store.

### 8. `CalibrationScopeProjection`

domain/task/version/context, calibration method, sample, uncertainty and transfer boundary. Временная read-only projection; не canonical store.

### 9. `EvidenceIndependenceProjection`

shared source/data/evaluator/generator/model dependencies and common-mode risk. Временная read-only projection; не canonical store.

### 10. `SelfClaimFidelityReceipt`

bounded verdict, contradictions, freshness, invalidation, owner route and non-mutation proof. Временная read-only projection; не canonical store.

## 13. Audit lifecycle

`REQUESTED → CLAIM_AND_OWNER_PINNING → SYSTEM_IDENTITY_PINNING → SELF_MODEL_SNAPSHOT_PINNING → CLAIM_SCOPE_NORMALIZATION → EVIDENCE_CLASSIFICATION → CLAIM_SUPPORT_CHECK → SELF_REPORT_BOUNDARY_AUDIT → BEHAVIORAL_AND_COUNTERFACTUAL_AUDIT → INTROSPECTION_CHANNEL_AUDIT → TRACE_FIDELITY_AUDIT → CAPABILITY_ENVELOPE_AUDIT → INDEPENDENCE_AND_CONTAMINATION_AUDIT → CALIBRATION_SCOPE_AUDIT → VERSION_AND_FRESHNESS_AUDIT → LONGITUDINAL_COMPARABILITY_AUDIT → CROSS_OWNER_RECONCILIATION → VERDICT → OWNER_ROUTING → NON_MUTATION_PROOF → RECEIPT_READY`.

## 14. Downstream handoff

- **AL-082:** self-model claim, calibration and epistemic-humility discrepancies.
- **AL-105:** metacognitive monitoring, confidence calibration and control-effect discrepancies.
- **AL-143 / AL-221:** runtime identity, capability envelope, component and limitation claim discrepancies.
- **AL-272-56:** self-model schema, episode provenance and internal-state-monitoring discrepancies.
- **AL-021 / AL-220:** execution trace and self-error-monitor discrepancies.
- **AL-236:** strategy-selection and resource-control discrepancies.

Owners retain authority to investigate, update, reject or retire their own claims. AL-354 cannot force a change.

## 15. Output contract

Read-only Self-Model Claim Fidelity Receipt:
- audit request and exact claim ID/version;
- canonical owner and proposition;
- system/build/model/runtime identity;
- self-model snapshot ID and digest;
- domain/task/context and validity interval;
- evidence IDs, evidence class and exact support relation;
- self-report, behavioral, instrumented, intervention and independent evidence distinctions;
- capability contract and competence envelope;
- counterfactual/held-out prediction results if already available;
- trace fidelity and observation-channel limitations;
- evaluator/data/generator independence and contamination risk;
- calibration scope and transfer restrictions;
- freshness and version invalidation events;
- cross-owner contradictions;
- bounded verdict and owner routing;
- deterministic input digest and non-mutation proof.

No canonical self-claim, capability, calibration, runtime, memory or metacognitive episode is created or modified.

## 16. Acceptance criteria

- Every self-claim is pinned to exact system identity and self-model snapshot.
- Claim proposition and applicability scope are explicit.
- Self-report is never treated as proof of hidden internal state.
- Behavioral self-prediction is not mislabeled as mechanistic introspection.
- Internal-process claims have actual instrumentation/intervention evidence or remain unverified.
- Generated explanation and actual execution trace are separate.
- Capability envelope and limitations match the tested conditions.
- Evidence independence and common-mode dependencies are disclosed.
- Benchmark contamination/leakage checks are explicit.
- Calibration transfer requires target-domain held-out evidence.
- Self-knowledge-to-control effects are behaviorally demonstrated.
- Version changes invalidate dependent claims when appropriate.
- Longitudinal improvement claims use comparable episodes and stable metrics.
- Contradictions remain visible and route to canonical owners.
- No consciousness or subjective-experience claim is inferred from functional metacognition.
- Canonical state remains unchanged.
- Identical pinned inputs and owner receipts produce deterministic receipts.

## 17. EXP-266 — 84 scenarios

Полный набор T266-001–T266-084 находится в `docs/experiments/266_AL354_SELF_MODEL_CLAIM_FIDELITY_VALIDATION_PLAN.md`.

## 18. Maturity and implementation boundary

**L1 — current:** Research 53, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections and EXP-266 plan.

**L2 — before implementation:**
1. Owner review by AL-082, AL-105, AL-143, AL-221, AL-272-56, AL-021/220 and AL-236.
2. Inspect real self-claim, capability, evidence, telemetry, episode and calibration schemas.
3. Map existing evidence classes to a single compatible contract; do not create a duplicate taxonomy if canonical schemas already provide one.
4. Verify whether independent evaluator and provenance metadata are available.
5. Create fixtures for self-report-only, behaviorally correct but mechanistically unverified, counterfactual failure, trace mismatch, stale version, benchmark leakage and calibration transfer.
6. Implement read-only adapters only after owners approve contracts.
7. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:** claim scope, system identity, evidence class, behavioral prediction, instrumentation, trace fidelity, evaluator independence, benchmark leakage, calibration transfer, version invalidation and non-mutation.

**L4:** domain-specific self-claim use only after independent validation. No universal introspection guarantee is implied.

## 19. Open questions

1. Which canonical table stores self-claims and claim-to-evidence support edges?
2. Which current IThink runtime interfaces expose reliable telemetry rather than generated self-report?
3. Which existing test/evaluator pipelines are independent of the model being evaluated?
4. How are benchmark leakage and common-mode data dependencies represented?
5. What perturbations are safe and reproducible in current runtime?
6. Which capability and calibration records are invalidated by a model/build/runtime change?
7. What minimum independent evidence is required before self-claims influence high-impact decisions?

## 20. Итоговый архитектурный контракт

AL-354 отвечает на вопрос:

**«Когда единый цифровой мозг рассказывает о себе, что именно он действительно знает о собственных возможностях, процессах и ограничениях — и чем это подтверждено?»**

Главный принцип: самоописание не равно доказательству; предсказание собственного поведения не равно доступу к внутреннему механизму; сгенерированное объяснение не равно трассе исполнения; уверенность не равна качеству свидетельства; а проверенная способность действует только в границах испытанных условий.

Самомодель должна быть не красивым рассказом о себе, а проверяемой системой утверждений с происхождением, ограничениями, сроком действия и независимой проверкой.
