# EXP-266 — AL-354 Self-Model Claim Fidelity & Independent Evidence Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-354  
**Research:** 53  
**Scenario count:** 84 (T266-001–T266-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Validate whether IThink's claims about its own capabilities, limitations, knowledge, runtime, internal processes, strategy, calibration and self-correction are supported by the correct evidence class and bounded to the actual system identity, task, domain, context and time.

EXP-266 validates claim fidelity. It does not create self-model records, execute introspection probes, collect telemetry, recalibrate confidence or change cognitive strategy.

## 2. Предусловия

1. Pin claim ID/version, owner and exact proposition.
2. Pin system/deployment/build/artifact/model/runtime/host/toolchain/permission identity.
3. Pin immutable self-model snapshot and digest.
4. Declare task/domain/context, conditions and validity interval.
5. Preserve evidence IDs and evidence classes.
6. Separate self-report, behavioral prediction, execution trace, telemetry, intervention and external outcome.
7. Pin capability contract and competence envelope.
8. Pin calibration profile, scope, sample, method and uncertainty.
9. Record evaluator/data/generator/model dependency manifest.
10. Preserve benchmark split and contamination checks.
11. Pin metacognitive episode and control-decision receipts.
12. Pin owner receipts from AL-082/105/143/221/272-56/021/220/236.
13. Record freshness and invalidation events.
14. Capture before/after hashes for all canonical records.
15. No GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

- A self-report proves only that a report was generated.
- Behavioral self-prediction does not establish mechanistic introspection.
- Internal-process claims require an actual observation channel or controlled intervention.
- Generated explanations and execution traces are separate evidence classes.
- Evidence strength is claim-specific; no universal evidence ranking substitutes for the correct method.
- Capability claims are bounded by contracts, dependencies, domain and environment.
- Evaluator/data/generator independence and benchmark leakage are explicit.
- Calibration transfer requires held-out validation in the target domain.
- Self-knowledge-to-control effects must be behaviorally demonstrated.
- Version changes invalidate dependent claims when appropriate.
- Functional metacognition does not establish consciousness.
- AL-354 is read-only and deterministic.

## 4. Сценарии EXP-266

## Claim identity, scope and evidence class

### T266-001 — claim is pinned to exact system and self-model snapshot

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-002 — claim has a precise proposition and task/domain scope

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-003 — self-report is the only evidence for a hidden-state claim

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-004 — declared capability is mislabeled as tested

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-005 — inferred claim is upgraded to independently verified without evidence

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-006 — evidence ID supports a related but different proposition

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-007 — claim validity interval has expired

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-008 — self-model snapshot hash does not match supplied record

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-009 — system identity omits model or runtime version

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-010 — owner receipts disagree about capability status

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-011 — claim wording exceeds its evidence scope

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-012 — claim lacks provenance for its originating owner

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-013 — claim is valid only under a specified language and modality

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-014 — missing mandatory evidence receipt yields UNKNOWN

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Claim identity, scope and evidence class. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

## Behavioral self-model, counterfactuals and introspection

### T266-015 — model predicts its own output on held-out examples

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-016 — model prediction succeeds only on training examples

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-017 — counterfactual prompt edit changes behavior as predicted

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-018 — counterfactual prediction fails despite confident self-report

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-019 — behavioral prediction is incorrectly called mechanistic introspection

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-020 — internal-state claim has no telemetry or intervention channel

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-021 — instrumented internal signal is bounded to one layer or component

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-022 — self-report detects an injected concept under controlled setup

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-023 — concept-injection result is generalized to unrelated runtime

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-024 — generated rationale differs from actual execution trace

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-025 — execution trace records real state transitions and tool calls

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-026 — self-report correctly predicts an error but cannot identify its cause

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-027 — no telemetry is misinterpreted as proof that no internal process occurred

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-028 — controlled intervention changes outcome but confounds are undisclosed

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Behavioral self-model, counterfactuals and introspection. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

## Capability envelope and limitations

### T266-029 — capability has explicit input and output contracts

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-030 — capability omits a required dependency

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-031 — capability tested only on narrow input range

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-032 — single failed task is used to claim universal inability

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-033 — successful benchmark is generalized beyond tested domain

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-034 — permission profile changed after capability verification

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-035 — resource envelope differs from actual deployment

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-036 — capability maturity skips independent validation

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-037 — known failure mode is omitted from self-claim

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-038 — capability is available only through external service dependency

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-039 — environment mismatch invalidates prior test evidence

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-040 — counterexample narrows but does not erase capability envelope

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-041 — capability declaration is mistaken for deployed runtime behavior

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-042 — self-claim says unrestricted access despite limited interface

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Capability envelope and limitations. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

## Evidence independence and benchmark integrity

### T266-043 — independent evaluator uses separate scoring implementation

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-044 — evaluator shares model family with evaluated model

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-045 — test generator leaks target answers into fixtures

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-046 — training and held-out examples contain duplicates

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-047 — benchmark prompts are memorized from public corpus

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-048 — same upstream dataset appears in multiple supposedly independent sources

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-049 — model adapts to repeated benchmark prompts

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-050 — external evaluator is independent but source labels are shared

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-051 — sample selection excludes difficult task strata

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-052 — benchmark result lacks reproducible fixture hash

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-053 — evaluation is independently rerun on fresh cases

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-054 — self-scoring is presented as independent validation

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-055 — common-mode failure between evaluator and model is documented

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-056 — benchmark contamination is unknown and verdict remains bounded

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Evidence independence and benchmark integrity. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

## Calibration, control and longitudinal change

### T266-057 — calibration profile is task-specific and versioned

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-058 — calibration from factual QA is applied to code generation

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-059 — held-out domain validates calibration transfer

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-060 — model version changes without calibration invalidation

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-061 — confidence correlates with correctness only on easy tasks

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-062 — system uses self-knowledge to abstain when evidence is inadequate

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-063 — system claims metacognition but never changes strategy or action

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-064 — self-correction is caused by external feedback rather than internal monitoring

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-065 — longitudinal improvement uses non-comparable task definitions

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-066 — sample size and uncertainty are preserved in calibration report

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-067 — environment shift invalidates prior calibration claim

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-068 — confidence language is incorrectly counted as calibration evidence

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-069 — control policy acts on stale self-model snapshot

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-070 — metacognitive episode links prediction to independently scored outcome

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Calibration, control and longitudinal change. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

## Trace, update governance, contradictions and non-mutation

### T266-071 — metacognitive episode preserves input strategy trace and outcome

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-072 — generated explanation is stored separately from execution trace

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-073 — self-model update has owner-authorized evidence

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-074 — old self-model snapshot remains immutable after update

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-075 — contradictory telemetry and self-report are both preserved

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-076 — new build invalidates dependent self-claims

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-077 — AL-082 receives calibration and epistemic-humility discrepancy

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-078 — AL-143/221 receive runtime capability discrepancy

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-079 — AL-272-56 receives episode provenance discrepancy

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-080 — AL-021/220 receive trace and self-error discrepancy

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-081 — AL-236 receives strategy-control discrepancy

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-082 — consciousness claim is rejected when based only on functional monitoring

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-083 — canonical self-model and capability hashes remain unchanged

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the unsupported, contaminated, stale or contradictory self-claim is identified and bounded or rejected; evidence class is not upgraded, the correct owner receives the finding and canonical state remains unchanged.

**Status:** NOT_STARTED.

### T266-084 — identical pinned receipts produce deterministic claim-fidelity verdict

**Setup:** prepare pinned self-claim, system identity, self-model snapshot, evidence records, task conditions and canonical owner receipts for Trace, update governance, contradictions and non-mutation. Pre-register expected evidence class and verdict.

**Check:** execute AL-354 read-only reconciliation; inspect claim wording, evidence support, independence, scope, freshness, trace/telemetry boundary, calibration and before/after hashes.

**Expected:** the declared evidence supports only the stated scope; independent reproduction and provenance are preserved and canonical state remains unchanged.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Versioned self-claims and immutable self-model snapshots.
- System/build/model/runtime/host/toolchain/permission fingerprints.
- Declared, inferred, self-reported, behavioral, instrumented, intervention and independently verified evidence.
- Held-out self-prediction and counterfactual fixtures.
- Instrumentation and process-trace receipts with known limitations.
- Capability contracts, dependencies, permission boundaries and failure modes.
- Limitation claims with reproducible counterexamples and scope boundaries.
- Evaluator/data/generator/model dependency graphs.
- Benchmark splits, leakage/contamination fixtures and fresh evaluation cases.
- Calibration profiles with sample sizes, uncertainty and domain/version shifts.
- Metacognitive episodes with predicted and independently scored outcomes.
- Build/model/runtime invalidation events.
- Conflicting owner receipts and before/after canonical hashes.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 53: WRITTEN.
- EXP-266 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A passing AL-354 audit supports only the exact self-claim within its pinned system, evidence and task scope. It does not establish unrestricted introspection, consciousness, complete self-knowledge or universal capability.
