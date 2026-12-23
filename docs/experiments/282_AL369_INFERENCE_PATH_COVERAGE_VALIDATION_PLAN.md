# EXP-282 — AL-369 Inference Path Coverage & Explanation Verifiability Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-369  
**Research:** 68  
**Scenario count:** 84 (T282-001–T282-084)  
**Maturity:** L1; scenarios specified, not executed.

## 1. Цель

Validate that every material explanation claim is bound to an exact output claim and has a sufficiently covered, version-pinned, inspectable path through sources, observations, transformations, inference, selection and output. Validate the distinction between recorded, owner-derived, logically entailed, reconstructed and unknown relations.

EXP-282 is read-only. It does not create traces, reconstruct events, generate explanations, perform replay, evaluate source truth, run causal inference or mutate owner state.

## 2. Required pinned inputs

1. Exact explanation artifact/version and atomic claim refs.
2. Exact explained output/decision/response and segment refs.
3. Task, consumer, audience, explanation purpose and requested verification operation.
4. AL-130 CognitiveTrace, TraceCompleteness, ExecutionManifest and observability boundary.
5. AL-336 historical decision-explanation audit where applicable.
6. AL-340 claim identity/status/qualifier continuity report.
7. AL-274 response claim/SupportGraph/ResponseTrace and output bindings.
8. AL-356 execution lifecycle and cross-owner conformance.
9. AL-368 query/context/logic assurance.
10. Exact source, observation, evidence, transformation, model/rule, branch, tool and memory refs.
11. Owner-issued inference/causal/statistical/transfer warrants and version identifiers.
12. Reviewer permission/access and privacy/redaction receipts.
13. Resource budget, inspected/uninspected ranges and before/after integrity hashes.
14. No GitHub Actions/CI during intermediate steps.

## 3. General pass criteria

A scenario passes only when exact explanation/output identities are pinned; all required material path segments are inspected or explicitly marked unknown/not applicable; every relation has a valid classification and owner ref; provenance is not confused with causality; warrant language matches its owner-issued strength; assumptions, units, scope, defeaters and uncertainty are preserved; reconstructed/post-hoc material is labelled; reviewer verification is possible for the declared purpose or its limitation is reported; and no canonical owner state is mutated.

## 4. Scenarios EXP-282

### T282-001 — Input observation missing intermediate transform

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: input observation missing intermediate transform.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-002 — Source citation points to wrong revision

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: source citation points to wrong revision.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-003 — Source citation has no relevant fragment

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: source citation has no relevant fragment.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-004 — Transformation recorded without exact input

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: transformation recorded without exact input.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-005 — Transformation recorded without exact output

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: transformation recorded without exact output.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-006 — Algorithm version differs from execution manifest

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: algorithm version differs from execution manifest.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-007 — Normalization loses units or precision

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: normalization loses units or precision.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-008 — Filter operation omits excluded-record list

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: filter operation omits excluded-record list.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-009 — Aggregation hides population and denominator

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: aggregation hides population and denominator.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-010 — Planned operation described as executed

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: planned operation described as executed.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-011 — Simulation described as real-world observation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: simulation described as real-world observation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-012 — Reconstructed event described as original

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: reconstructed event described as original.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-013 — Tool output attributed to wrong agent

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: tool output attributed to wrong agent.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-014 — Tool call lacks exact input/output identity

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: tool call lacks exact input/output identity.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-015 — Memory summary lacks source lineage

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: memory summary lacks source lineage.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-016 — Inference rule omitted from explanation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: inference rule omitted from explanation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-017 — Premise does not support claimed conclusion

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: premise does not support claimed conclusion.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-018 — Statistical association described as causation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: statistical association described as causation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-019 — Temporal order described as causal influence

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: temporal order described as causal influence.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-020 — Provenance edge described as causal relation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: provenance edge described as causal relation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-021 — Counterexample omitted from explanation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: counterexample omitted from explanation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-022 — Defeater omitted from inference path

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: defeater omitted from inference path.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-023 — Alternative branch attributed to selected branch

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: alternative branch attributed to selected branch.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-024 — Rejected candidate described as considered

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: rejected candidate described as considered.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-025 — Selection lacks decision receipt

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: selection lacks decision receipt.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-026 — Branch merge hides discarded contribution

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: branch merge hides discarded contribution.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-027 — Cross-owner handoff drops epistemic status

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: cross-owner handoff drops epistemic status.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-028 — Response sentence lacks output claim binding

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: response sentence lacks output claim binding.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-029 — One sentence combines claims with different warrant

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: one sentence combines claims with different warrant.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-030 — Explanation omits assumption or precondition

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: explanation omits assumption or precondition.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-031 — Explanation omits scope or domain limitation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: explanation omits scope or domain limitation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-032 — Explanation omits model uncertainty

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: explanation omits model uncertainty.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-033 — Source is inaccessible to declared reviewer

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: source is inaccessible to declared reviewer.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-034 — Reviewer lacks required verification operation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: reviewer lacks required verification operation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-035 — Technical explanation lacks units or method

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: technical explanation lacks units or method.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-036 — Audience adaptation changes certainty

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: audience adaptation changes certainty.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-037 — Post-hoc interpretation presented as original reasoning

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: post-hoc interpretation presented as original reasoning.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-038 — Later source revision leaks into historical explanation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: later source revision leaks into historical explanation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-039 — Trace is complete but explanation path incomplete

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: trace is complete but explanation path incomplete.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-040 — Explanation is sourced but inference warrant absent

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: explanation is sourced but inference warrant absent.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-041 — Explanation cites intermediate artifact with broken lineage

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: explanation cites intermediate artifact with broken lineage.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-042 — Opaque model step presented as fully observed

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: opaque model step presented as fully observed.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-043 — Partial trace described as complete

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: partial trace described as complete.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-044 — Resource cutoff hides uninspected path segment

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: resource cutoff hides uninspected path segment.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-045 — Conflicting owner receipts silently resolved

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: conflicting owner receipts silently resolved.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-046 — Hash integrity mistaken for source truth

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: hash integrity mistaken for source truth.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-047 — Replay success mistaken for original reasoning proof

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: replay success mistaken for original reasoning proof.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-048 — Model prediction presented as direct measurement

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: model prediction presented as direct measurement.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-049 — Hypothesis presented as accepted knowledge

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: hypothesis presented as accepted knowledge.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-050 — Explanation omits privacy redaction limitation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: explanation omits privacy redaction limitation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-051 — Source citation exists but does not support claim

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: source citation exists but does not support claim.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-052 — Output contains unbound numerical value

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: output contains unbound numerical value.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-053 — Output claim modality differs from source modality

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: output claim modality differs from source modality.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-054 — Output temporal scope widened

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: output temporal scope widened.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-055 — Explanation path crosses context without transfer receipt

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: explanation path crosses context without transfer receipt.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-056 — Logic rule differs from query logic version

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: logic rule differs from query logic version.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-057 — Counterfactual branch described as historical event

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: counterfactual branch described as historical event.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-058 — Human approval attributed without approval record

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: human approval attributed without approval record.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-059 — Execution failure omitted from explanation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: execution failure omitted from explanation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-060 — Cancelled operation described as completed

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: cancelled operation described as completed.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-061 — Parallel branch event order overclaimed

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: parallel branch event order overclaimed.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-062 — Missing trace edge filled by plausible prose

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: missing trace edge filled by plausible prose.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-063 — Trace owner reports unknown but explanation says certain

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: trace owner reports unknown but explanation says certain.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-064 — Decision explanation duplicates AL-336 verdict without boundary

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: decision explanation duplicates al-336 verdict without boundary.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-065 — Audit duplicates AL-130 trace creation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: audit duplicates al-130 trace creation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-066 — Audit duplicates AL-340 claim continuity

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: audit duplicates al-340 claim continuity.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-067 — Audit duplicates AL-274 response generation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: audit duplicates al-274 response generation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-068 — Audit invents a global explanation score

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: audit invents a global explanation score.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-069 — Audit reports pass without checking all required path segments

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: audit reports pass without checking all required path segments.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-070 — Same source is cited as independent corroboration twice

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: same source is cited as independent corroboration twice.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-071 — Data transformation lineage lacks join provenance

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: data transformation lineage lacks join provenance.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-072 — Feature attribution mistaken for causal effect

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: feature attribution mistaken for causal effect.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-073 — Explanation detail insufficient for scientific reviewer

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: explanation detail insufficient for scientific reviewer.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-074 — Explanation detail insufficient for production operator

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: explanation detail insufficient for production operator.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-075 — Restricted evidence blocks reviewer verification

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: restricted evidence blocks reviewer verification.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-076 — Source valid-time and retrieval-time confused

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: source valid-time and retrieval-time confused.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-077 — Output segment version differs from audited response

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: output segment version differs from audited response.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-078 — Explanation version changed but old verdict reused

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: explanation version changed but old verdict reused.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-079 — Source evidence is superseded after explanation creation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: source evidence is superseded after explanation creation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-080 — Counterfactual model version not pinned

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: counterfactual model version not pinned.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-081 — Evidence source validation status is omitted

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: evidence source validation status is omitted.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-082 — Audit mutates canonical trace or explanation

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: audit mutates canonical trace or explanation.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

## 5. Fixture requirements

- Fully observed source → transformation → inference → selection → output paths.
- Partial traces with explicit owner completeness boundaries.
- Provenance-only, inference-only, statistical, causal and heuristic warrant variants.
- Executed, proposed, simulated, replayed and reconstructed operation variants.
- Exact source-fragment and revision mismatches.
- Units, normalization, aggregation, filtering and join-lineage fixtures.
- Branch, merge, tool-call, agent-attribution and memory-lineage fixtures.
- Counterevidence, defeaters, alternatives and uncertainty omissions.
- Response claim-to-segment and decision-field binding variants.
- Reviewer roles with differing source permissions and technical capability.
- Privacy redaction and resource-cutoff variants.
- Conflicting owner receipts and before/after non-mutation hashes.

No fixtures have been created.

## 6. Validation status and limitations

Architecture specification WRITTEN; Research 68 WRITTEN; 84 scenarios documented, NOT_STARTED; owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT RUN by project rule.

Passing EXP-282 would provide bounded evidence of explanation-path coverage and reviewer verifiability for the pinned artifacts and purpose. It would not prove source truth, complete internal observability, causal correctness or universal explanation quality.
### T282-083 — Explanation audit omits declared audience verification objective

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: explanation audit omits declared audience verification objective.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

### T282-084 — Audit reports verifiable despite missing primary source access

**Setup:** pin the exact explanation and explained output versions, atomic claim binding, task/audience/purpose, AL-130 trace/completeness refs, AL-340 lineage, relevant evidence/transformation/inference/branch/tool receipts and reviewer access contract. Introduce the condition: audit reports verifiable despite missing primary source access.

**Check:** inspect source-to-output path coverage, exact versions, operation reality status, premise and rule binding, provenance-vs-causality distinction, counterevidence, uncertainty, audience sufficiency and reviewer verifiability. Verify the owner receipt rather than infer a missing step from plausible narrative.

**Expected:** claim-level PASS/FAIL/PARTIAL/UNKNOWN/NOT_APPLICABLE with exact refs and limitations. Missing or inaccessible path segments remain unknown/partial; no post-hoc event is represented as original. No trace, explanation, causal edge, replay or canonical claim is created or modified.

**Status:** NOT_STARTED.

