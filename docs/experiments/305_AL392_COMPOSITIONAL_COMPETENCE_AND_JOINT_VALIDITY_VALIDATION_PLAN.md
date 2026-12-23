# EXP-305 — AL-AR04-392 Compositional Competence & Joint Validity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-392  
**Scenario count:** 84 (T305-001–T305-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All outcomes are read-only audit verdicts. No scenario authorizes composition construction, contract verification, interaction estimation, experiment, execution, learning, admission, capability update or deployment.

## A. Identity, versions and evidence class
- **T305-001:** Exact composition ID/version, topology and evidence cutoff pinned → PASS.
- **T305-002:** Component list exists but graph/topology is missing → NOT_ASSESSABLE.
- **T305-003:** Component version differs from tested snapshot → EVIDENCE_SCOPE_MISMATCH.
- **T305-004:** Runtime graph differs from approved composition manifest → EVIDENCE_SCOPE_MISMATCH.
- **T305-005:** Only isolated component tests support joint capability claim → COMPONENT_EVIDENCE_ONLY.
- **T305-006:** Joint system test is pinned to exact task/environment/configuration → PASS.
- **T305-007:** Formal proof is presented as field validation → FAIL.
- **T305-008:** Simulation evidence retains model-fidelity and abstraction limits → PASS.
- **T305-009:** Evidence independence is established through provenance → PASS.
- **T305-010:** Several reports reuse the same underlying dataset but are called independent → EVIDENCE_DEPENDENCE.

## B. Interfaces, semantics and dependencies
- **T305-011:** Port types match but semantic meanings differ → SEMANTIC_INTERFACE_MISMATCH.
- **T305-012:** Units and coordinate frames are explicitly mapped → PASS.
- **T305-013:** Null and UNKNOWN semantics differ across connected components → SEMANTIC_INTERFACE_MISMATCH.
- **T305-014:** Shared dependency version is missing → NOT_ASSESSABLE.
- **T305-015:** Hidden service dependency creates common failure mode → SHARED_FAILURE_MODE.
- **T305-016:** Dependency closure and runtime versions are pinned → PASS.
- **T305-017:** Interface timing and freshness contracts conflict → TIMING_OR_SYNCHRONIZATION_FAILURE.
- **T305-018:** Shared mutable state has two incompatible owners → STATE_OWNERSHIP_CONFLICT.
- **T305-019:** Event ordering is unspecified but material → NOT_ASSESSABLE.
- **T305-020:** Interface compatibility receipt comes from AL-121 with exact version → PASS.

## C. Order, concurrency and state
- **T305-021:** Tested order matches claimed sequence → PASS.
- **T305-022:** Components are reordered without evidence → ORDER_DEPENDENCY_FAILURE.
- **T305-023:** Parallel execution introduces untested shared-state race → JOINT_EVIDENCE_INSUFFICIENT.
- **T305-024:** Retry is non-idempotent and duplicates side effects → RECOVERY_CONFLICT.
- **T305-025:** Cancellation leaves partial state but reports success → PARTIAL_SUCCESS_MISREPORT.
- **T305-026:** Feedback delay causes oscillation in joint configuration → FEEDBACK_INSTABILITY.
- **T305-027:** Circular dependency causes deadlock → DEADLOCK_OR_LIVELOCK.
- **T305-028:** Runtime trace lacks evidence to distinguish completion from timeout → OBSERVABILITY_GAP.
- **T305-029:** State ownership and transactional boundaries are explicit → PASS.
- **T305-030:** A local recovery action violates a downstream component's hold condition → RECOVERY_CONFLICT.

## D. Resources, safety and failure propagation
- **T305-031:** Each component fits budget but joint peak memory exceeds capacity → RESOURCE_CONTENTION.
- **T305-032:** CPU/thermal throttling changes timing assumptions → TIMING_OR_SYNCHRONIZATION_FAILURE.
- **T305-033:** Shared power/network dependency defeats redundant components → COMMON_CAUSE_FAILURE.
- **T305-034:** Local failure is contained and joint evidence confirms containment → PASS.
- **T305-035:** Error propagates through an unobserved interface → ERROR_PROPAGATION.
- **T305-036:** Composite action envelope expands permissions without explicit approval → AUTHORITY_ESCALATION.
- **T305-037:** Component failure is compensated but remains unresolved → COMPENSATION_MASKING.
- **T305-038:** Degraded output is explicitly marked and bounded → PASS.
- **T305-039:** Safety recovery path is only documented, not jointly tested → JOINT_EVIDENCE_INSUFFICIENT.
- **T305-040:** Shared resource exhaustion causes cascading failures → RESOURCE_CONTENTION.

## E. Pairwise, higher-order and non-additive interactions
- **T305-041:** Pairwise interaction analysis is owner-issued and scope-pinned → PASS.
- **T305-042:** Pairwise results are used to claim no three-way interaction → HIGHER_ORDER_INTERACTION_UNRESOLVED.
- **T305-043:** Aggregate performance gain is labeled synergy without estimand → FAIL.
- **T305-044:** Synergy claim has explicit baseline and AL-211 receipt → PASS.
- **T305-045:** Negative interference is hidden by global average → NEGATIVE_INTERFERENCE.
- **T305-046:** Apparent redundancy shares a common model/data dependency → COMMON_CAUSE_FAILURE.
- **T305-047:** One skill masks another's defective output → COMPENSATION_MASKING.
- **T305-048:** Interaction is reported absent outside tested order/environment → OUT_OF_SCOPE.
- **T305-049:** Higher-order interaction is unknown and preserved → PASS.
- **T305-050:** Interaction estimate is recomputed by AL-392 instead of canonical owner → FAIL_AUTHORITY_BOUNDARY.

## F. Composition-level validation and proof scope
- **T305-051:** Composite contract proof retains assumptions and abstraction → PASS.
- **T305-052:** Unverified model paths are omitted from downstream claim → FAIL.
- **T305-053:** Component proofs are presented as a proof of whole composition without refinement obligations → FAIL.
- **T305-054:** Integration test covers actual connected interfaces → PASS.
- **T305-055:** System validation covers exact end-to-end task → PASS.
- **T305-056:** Field evidence uses a different hardware/runtime configuration → EVIDENCE_SCOPE_MISMATCH.
- **T305-057:** Joint simulation omits material feedback loop → MODEL_ABSTRACTION_GAP.
- **T305-058:** Counterexample remains attached after a later passing run → PASS.
- **T305-059:** Formal proof and empirical validation are kept distinct → PASS.
- **T305-060:** Validation is independent and reproduces exact scope → PASS.

## G. Generalization and temporal validity
- **T305-061:** Fixed composition passes only its declared configuration → SUPPORTED_FOR_EXACT_COMPOSITION.
- **T305-062:** Unseen component combination is claimed from fixed graph result → COMPOSITIONAL_GENERALIZATION_FAILURE.
- **T305-063:** Novel ordering is held out and independently tested → PASS.
- **T305-064:** Dynamic reconfiguration invalidates prior joint evidence → REVALIDATION_REQUIRED.
- **T305-065:** Component update changes port semantics → EVIDENCE_SCOPE_MISMATCH.
- **T305-066:** New environment changes resource envelope → OUT_OF_SCOPE.
- **T305-067:** Generalization claim preserves unseen composition boundaries → PASS.
- **T305-068:** Evidence is stale after dependency/runtime drift → REVALIDATION_REQUIRED.
- **T305-069:** Composite is used in new domain without AL-391 receipt → ABSTAIN_REQUIRED.
- **T305-070:** A claimed emergent property lacks AL-381 attribution → OWNER_RECEIPT_MISSING.

## H. Uncertainty, evidence and capability boundaries
- **T305-071:** Component, interface and interaction uncertainty remain separate → PASS.
- **T305-072:** Uncertainty is collapsed into unsupported scalar confidence → FAIL.
- **T305-073:** Unknown path is marked as PASS → FAIL.
- **T305-074:** Negative and adverse outcomes remain immutable → PASS.
- **T305-075:** Baseline uses different resource budget → NOT_ASSESSABLE.
- **T305-076:** Evidence selection excludes known difficult states → EVIDENCE_COVERAGE_GAP.
- **T305-077:** Composite claim is narrower than evidence scope → PASS.
- **T305-078:** Composite claim exceeds AL-221 competence envelope → CLAIM_SCOPE_OVERREACH.
- **T305-079:** Composition is mistaken for operational authorization → FAIL_AUTHORITY_BOUNDARY.
- **T305-080:** Missing joint evidence leads to abstention → PASS.

## I. Owner routing and adversarial integrity
- **T305-081:** Goal portfolio conflict is routed to AL-358 → PASS.
- **T305-082:** Causal/emergence attribution is routed to AL-381/135/212 → PASS.
- **T305-083:** AL-392 attempts to construct, verify or execute composition → FAIL_AUTHORITY_BOUNDARY.
- **T305-084:** Final dossier preserves exact topology, joint evidence, adverse outcomes, uncertainty and owner routes → PASS.

## Coverage mapping

- T305-001–010: INV392-01–05, 23, 40–44.
- T305-011–020: INV392-06–10, 33, 38.
- T305-021–030: INV392-09–11, 14–15, 21–22.
- T305-031–040: INV392-12–15, 27, 38–39, 43.
- T305-041–050: INV392-16–21, 27, 35, 40.
- T305-051–060: INV392-04, 23–25, 34–38, 43.
- T305-061–070: INV392-28–32, 41–44.
- T305-071–080: INV392-25–27, 33, 37–43.
- T305-081–084: INV392-30–36, 40–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
