# AL-AR04-260 — Independent Scientific Reproduction Comparator

**Identifier:** AL-AR04-260  
**Component:** `IThink\\AgiPhp\\IndependentScientificReproductionComparator`  
**Implementation:** `AGI_php/src/IndependentScientificReproductionComparator.php`  
**Maturity:** L1 composition/orchestration implementation; positive end-to-end integration and deployment trust are NOT VERIFIED.  
**Version:** AL-AR04-260-PHP-0.1.0  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-260 determines whether one exact replay execution satisfies one exact, sealed AL-186 ReplayPlan when compared with one exact original execution record. It composes existing verification and comparison components; it is not a second implementation of their responsibilities.

The comparison pipeline is:
1. AL-259 independently verifies the replay execution evidence and its trust providers.
2. AL-260 binds the AL-259 verified event history to the AL-186 reproducibility evidence bundle.
3. Existing AL-186 `ReproducibilityEvidenceVerifier` validates original/replay records, EnvironmentManifests, workflow, sealed ReplayPlan, artifact bytes, AL-182 history, event references, chronology and environment assessment.
4. Existing AL-186 `ReplayPlanValidator` verifies preregistered plan structure and digest.
5. Existing AL-186 `ReproductionComparator` executes only the comparator profile pinned in the plan.
6. Existing AL-186 `AcceptanceCriteriaEvaluator` evaluates preregistered acceptance criteria.
7. AL-260 maps the resulting evidence to a bounded scientific reproduction verdict and preserves the complete underlying evidence.

## 2. Non-duplication rule

AL-260 MUST reuse, not replace or fork:
- AL-182 `ExperimentEventLedger` for event history;
- AL-257 human approval and AL-258 controlled execution;
- AL-259 `IndependentReplayExecutionVerifier` for external checkpoint, approval signature/revocation, target, isolation and execution artifact evidence;
- AL-186 `ReplayPlanValidator`;
- AL-186 `ReproductionComparator`;
- AL-186 `AcceptanceCriteriaEvaluator`;
- AL-186 `EnvironmentIndependenceAssessor`;
- AL-186 `ReproducibilityEvidenceVerifier`;
- AL-186 `ReproducibilityReportBuilder` for its existing report-rendering responsibility.

No new SQL schema, event ledger, authorization mechanism, tolerance engine, comparator profile registry or artifact store is introduced.

## 3. Input contract

AL-260 accepts exactly two top-level objects:

### 3.1 `execution_evidence`

The raw input package required by AL-259, including the complete AL-182 event export, expected head and execution ID, exact AL-255 request digest, AL-256 admission digest, EnvironmentManifest digest, workflow binding, approval record, target attestation, isolation attestation and artifact manifest.

AL-260 invokes the injected `IndependentReplayExecutionVerifier` itself. A caller-supplied `al259_verified=true`, a copied AL-259 report, or a self-asserted execution status is never accepted as a substitute.

### 3.2 `reproducibility_bundle`

The existing AL-186 `ReproducibilityEvidenceVerifier::verify()` bundle:
- original ExecutionRecord;
- replay ExecutionRecord;
- original EnvironmentManifest;
- replay EnvironmentManifest;
- exact WorkflowDefinition;
- sealed AL-186 ReplayPlan v1.1.0;
- AL-182 event list and expected head hash;
- map of artifact IDs to actual artifact bytes.

The AL-186 bundle is not reconstructed from incomplete executor summaries. Required source objects and bytes must be supplied from their immutable evidence references.

## 4. Cross-layer binding

Before invoking AL-186, AL-260 requires:
- AL-259 status exactly `AL259_EXECUTION_EVIDENCE_VERIFIED`;
- all required AL-259 positive claims to be true, and scientific reproduction / knowledge promotion claims to remain false;
- original record, replay record and ReplayPlan to share the AL-259 experiment ID;
- AL-182 event count in the AL-186 bundle to equal the AL-259 verified event count;
- AL-182 head hash in the AL-186 bundle to equal the AL-259 verified head hash;
- exactly one event in the bundle to carry the AL-259 terminal event hash;
- that terminal event to be referenced exactly once by the replay ExecutionRecord;
- terminal event decision ID to equal the AL-259 execution ID;
- terminal event type to be `RUN_COMPLETED` and backend outcome to be `SUCCEEDED` before a positive scientific assessment can be attempted.

A verified AL-258 `RUN_ABORTED` package is a valid execution-history result, but it is not a successful replay. AL-260 returns `NOT_REPRODUCED` for that run and does not reinterpret an aborted process as a scientific comparison.

## 5. Verdicts

| Verdict | Exact meaning |
|---|---|
| `REPRODUCED` | AL-259 execution verification passed and all mandatory AL-186 structural, environment, required-match and acceptance criteria passed for this declared run pair and sealed plan. |
| `PARTIAL` | Evidence is structurally usable and some preregistered required-match or acceptance criteria passed while other determinate criteria failed. The complete criterion matrix is preserved. |
| `NOT_REPRODUCED` | A completed, verified replay determinately failed required reproduction criteria, or the controlled replay terminated without successful completion. |
| `INCONCLUSIVE` | Required evidence is missing, a comparison is indeterminate, uncertainty overlaps a threshold, or a required assessment cannot be completed. |
| `INVALID_EVIDENCE` | Evidence is malformed, contradictory, incorrectly bound, tampered, or rejected by AL-259 / AL-186 validation. |

A mismatch is not automatically malformed evidence. AL-186 currently places determinate required-match failures in its `issues` list; AL-260 may classify those as `PARTIAL` or `NOT_REPRODUCED` only if all other structural checks pass and every comparison result is a clean `MATCH` or `MISMATCH`. Any path error, invalid comparator, missing artifact or structural failure remains invalid/inconclusive.

## 6. Scientific and epistemic boundaries

Even `REPRODUCED` means only: the observed replay satisfied the frozen comparison contract within its declared scope.

It does NOT establish:
- that the original hypothesis is true;
- that the experiment design identifies causality;
- that the measurement instruments are valid or calibrated;
- that all confounders were controlled;
- that the model or workflow is scientifically appropriate;
- that results generalize beyond the tested domain;
- universal or permanent reproducibility;
- independent physical-host identity beyond AL-259's declared trust evidence;
- permission to update, publish, or promote knowledge.

The output permanently sets `scientific_validity_verified=false`, `hypothesis_truth_established=false`, `universal_reproducibility_proven=false`, `knowledge_promoted=false`, `authorization_granted=false` and `execution_performed_by_comparator=false`.

Knowledge promotion remains a separate governed process with its own evidence synthesis, contradiction handling, review and approval.

## 7. Forty procedures

1. **AL260.01 Input envelope:** require raw execution evidence and the AL-186 reproducibility bundle.
2. **AL260.02 Input shape:** reject non-object packages and malformed event/artifact collections.
3. **AL260.03 AL-259 invocation:** call the injected AL-259 verifier directly.
4. **AL260.04 AL-259 status gate:** require the exact verified status.
5. **AL260.05 Trust-claim gate:** require external checkpoint, approval, target, isolation and artifact verification claims.
6. **AL260.06 Negative-claim preservation:** require AL-259 scientific reproduction and knowledge-promotion claims to remain false.
7. **AL260.07 Original record resolution:** obtain the original ExecutionRecord from the AL-186 bundle.
8. **AL260.08 Replay record resolution:** obtain the replay ExecutionRecord from the AL-186 bundle.
9. **AL260.09 Frozen plan resolution:** obtain the sealed ReplayPlan without editing or resealing it.
10. **AL260.10 Experiment binding:** require original, replay, plan and AL-259 experiment IDs to match.
11. **AL260.11 Event-count binding:** compare AL-259 verified event count with the AL-186 event export.
12. **AL260.12 Event-head binding:** compare the exact AL-259 and AL-186 event head hashes.
13. **AL260.13 Terminal event lookup:** locate the AL-259 terminal event by exact hash.
14. **AL260.14 Terminal uniqueness:** reject zero or multiple terminal-event matches.
15. **AL260.15 Replay record terminal binding:** require exactly one replay-record event reference to the terminal event hash.
16. **AL260.16 Decision binding:** require terminal AL-258 decision ID to equal the AL-259 execution ID.
17. **AL260.17 Successful completion gate:** distinguish RUN_COMPLETED/SUCCEEDED from abort/failure.
18. **AL260.18 Abort preservation:** retain verified aborted attempts as NOT_REPRODUCED; never retry them automatically.
19. **AL260.19 AL-186 invocation:** pass the complete unchanged evidence bundle to ReproducibilityEvidenceVerifier.
20. **AL260.20 Plan validation reuse:** rely on the existing ReplayPlanValidator and its schema/digest checks.
21. **AL260.21 Plan preregistration check:** preserve AL-186 event chronology and plan-before-replay assessment.
22. **AL260.22 Original record validation:** preserve exact record identity and integrity findings.
23. **AL260.23 Replay record validation:** preserve exact replay record identity and integrity findings.
24. **AL260.24 Environment validation:** preserve original and replay manifest validation.
25. **AL260.25 Workflow validation:** preserve exact workflow definition digest and revision checks.
26. **AL260.26 Artifact byte verification:** rely on AL-186 actual-byte digest and length verification in addition to AL-259 artifact provider evidence.
27. **AL260.27 Environment independence:** preserve each dimension, evidence source, unknown and allowed-unknown decision.
28. **AL260.28 Required-match comparison:** reuse pinned AL-186 comparator profiles without changing thresholds.
29. **AL260.29 Acceptance criteria:** reuse AL-186 AcceptanceCriteriaEvaluator and preregistered measurement bindings.
30. **AL260.30 Uncertainty preservation:** keep MATCH, MISMATCH and INDETERMINATE distinct; never round indeterminate to pass.
31. **AL260.31 Determinate mismatch mapping:** distinguish a scientific mismatch from malformed evidence only when all other structural checks pass.
32. **AL260.32 Partial-result mapping:** report mixed preregistered pass/fail criteria as PARTIAL.
33. **AL260.33 Complete-result mapping:** report REPRODUCED only when all required positive checks pass.
34. **AL260.34 Negative-result mapping:** report NOT_REPRODUCED for determinate failure or unsuccessful execution.
35. **AL260.35 Incomplete-result mapping:** report INCONCLUSIVE for missing, unknown or indeterminate evidence.
36. **AL260.36 Invalid-result mapping:** report INVALID_EVIDENCE for tampering, malformed objects or contradictory bindings.
37. **AL260.37 Evidence preservation:** embed the full AL-259 and AL-186 reports, criterion matrix, issues, warnings and limitations.
38. **AL260.38 Report digest:** compute SHA-256 over the canonical report before adding the digest field.
39. **AL260.39 Epistemic boundary:** force scientific validity, hypothesis truth and universal reproducibility claims to false.
40. **AL260.40 No side effects:** do not execute, authorize, mutate AL-182, modify the ReplayPlan or promote knowledge.

## 8. Forty invariants

- **INV260-01** AL-260 is an assessment component, never an executor.
- **INV260-02** AL-259 is invoked directly; caller booleans cannot replace it.
- **INV260-03** AL-259 must return the exact verified status.
- **INV260-04** Missing or unavailable trust evidence never becomes PASS.
- **INV260-05** The same experiment ID binds both execution and reproduction packages.
- **INV260-06** Original and replay records remain distinct immutable records.
- **INV260-07** The ReplayPlan is sealed and unchanged.
- **INV260-08** Plan criteria are fixed before the replay result is observed.
- **INV260-09** AL-259 and AL-186 event counts must match.
- **INV260-10** AL-259 and AL-186 event head hashes must match.
- **INV260-11** Terminal event hash must resolve exactly once.
- **INV260-12** Terminal event must be referenced by the replay record.
- **INV260-13** Decision ID must match across terminal event and AL-259 report.
- **INV260-14** An aborted or failed process cannot be REPRODUCED.
- **INV260-15** AL-186 ReproducibilityEvidenceVerifier remains the evidence-validation owner.
- **INV260-16** AL-186 ReplayPlanValidator remains the plan-validation owner.
- **INV260-17** AL-186 ReproductionComparator remains the comparator owner.
- **INV260-18** AL-186 AcceptanceCriteriaEvaluator remains the acceptance owner.
- **INV260-19** AL-186 EnvironmentIndependenceAssessor remains the environment-assessment owner.
- **INV260-20** AL-182 remains the only experiment event ledger.
- **INV260-21** No new authorization system is introduced.
- **INV260-22** No new tolerance registry is introduced.
- **INV260-23** No artifact bytes are inferred from filenames or manifests.
- **INV260-24** Artifact bytes are checked by the existing AL-186 evidence verifier.
- **INV260-25** External artifact evidence from AL-259 remains a separate trust layer.
- **INV260-26** Unknown is never equivalent to false, zero or not-applicable.
- **INV260-27** Indeterminate comparisons never count as passes.
- **INV260-28** Determinate mismatch is not mislabeled as malformed evidence when structure is valid.
- **INV260-29** Partial success never becomes complete reproduction.
- **INV260-30** Complete reproduction is bounded to one declared run pair and plan.
- **INV260-31** Scientific validity is never inferred from reproduction.
- **INV260-32** Hypothesis truth is never inferred from reproduction.
- **INV260-33** Causal identification is outside this comparator's proof boundary.
- **INV260-34** Universal reproducibility is never claimed.
- **INV260-35** Knowledge is never promoted by AL-260.
- **INV260-36** AL-260 never grants execution authorization.
- **INV260-37** AL-260 never starts or retries a process.
- **INV260-38** Evidence and negative findings remain attached to the report.
- **INV260-39** Report digest covers the canonical report payload.
- **INV260-40** Any binding ambiguity fails closed.

## 9. Forty validation scenarios

1. T260-01 missing execution evidence is INCONCLUSIVE.
2. T260-02 missing reproducibility bundle is INCONCLUSIVE.
3. T260-03 non-array evidence envelope is rejected.
4. T260-04 caller-supplied verified boolean cannot bypass AL-259.
5. T260-05 AL-259 provider exception cannot produce reproduction.
6. T260-06 AL-259 rejection blocks AL-186 comparison.
7. T260-07 AL-259 success with missing required trust claim is rejected.
8. T260-08 scientific-reproduction=true in AL-259 input is not trusted.
9. T260-09 missing original record is INCONCLUSIVE.
10. T260-10 missing replay record is INCONCLUSIVE.
11. T260-11 missing frozen ReplayPlan is INCONCLUSIVE.
12. T260-12 experiment ID mismatch is rejected.
13. T260-13 event count mismatch is rejected.
14. T260-14 event head mismatch is rejected.
15. T260-15 missing terminal event hash is rejected.
16. T260-16 duplicate terminal event hash is rejected.
17. T260-17 terminal hash absent from replay record refs is rejected.
18. T260-18 terminal decision ID mismatch is rejected.
19. T260-19 RUN_ABORTED remains NOT_REPRODUCED.
20. T260-20 non-SUCCEEDED backend outcome cannot be REPRODUCED.
21. T260-21 invalid ReplayPlan digest is preserved as invalid evidence.
22. T260-22 unsealed or superseded plan is not silently accepted.
23. T260-23 original ExecutionRecord tampering is rejected.
24. T260-24 replay ExecutionRecord tampering is rejected.
25. T260-25 EnvironmentManifest digest mismatch is rejected.
26. T260-26 workflow digest mismatch is rejected.
27. T260-27 missing artifact bytes is not a pass.
28. T260-28 altered artifact bytes are rejected.
29. T260-29 external checkpoint unavailable blocks AL-259.
30. T260-30 revoked or unverifiable human certificate blocks AL-259.
31. T260-31 stale target attestation blocks AL-259.
32. T260-32 isolation-policy mismatch blocks AL-259.
33. T260-33 all pinned required-match comparisons pass.
34. T260-34 one required-match mismatch yields NOT_REPRODUCED.
35. T260-35 mixed required-match pass/mismatch yields PARTIAL.
36. T260-36 acceptance criteria all pass under preregistered rules.
37. T260-37 acceptance criteria determinate failures yield PARTIAL or NOT_REPRODUCED.
38. T260-38 uncertainty interval overlaps tolerance and yields INCONCLUSIVE.
39. T260-39 successful reproduction report still sets scientific validity and hypothesis truth false.
40. T260-40 report digest verifies and no execution, authorization, event write or knowledge promotion occurs.

## 10. Implementation and validation status

Implemented in this change:
- AL-259 invocation through an injected verifier instance;
- cross-binding of experiment, event count, event head, terminal event and replay-record reference;
- delegation to the existing AL-186 evidence verifier;
- bounded verdict mapping;
- explicit separation of determinate scientific mismatch from malformed evidence;
- immutable report evidence embedding and canonical SHA-256 digest;
- 21 authored preflight assertions.

Not yet verified:
- positive end-to-end fixture passing AL-259 and AL-186 together;
- complete 40-scenario EXP-136 execution;
- PHP lint and runtime compatibility;
- production checkpoint, approval-revocation, target, isolation and artifact providers;
- scientific suitability of any particular experiment's comparator profile or tolerances.

No SQL migration is introduced. No GitHub Actions or CI is started. The focused harness is NOT RUN; EXP-136 is NOT_STARTED. No real experiment was executed.

## 11. Handoff

AL-261 should be an independent scientific-claim assessment layer, not a second reproduction comparator. It should examine hypothesis operationalization, construct validity, causal identification, confounding, sampling, measurement validity, statistical design, preregistration and external evidence. It must consume the AL-260 report as one bounded evidence item and must not equate reproducibility with truth.
