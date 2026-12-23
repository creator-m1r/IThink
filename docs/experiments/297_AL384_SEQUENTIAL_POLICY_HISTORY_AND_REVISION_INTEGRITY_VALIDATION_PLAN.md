# EXP-297 — AL-AR04-384 Sequential Policy History & Revision Integrity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-384  
**Scenario count:** 84 (T297-001–T297-084)  
**Execution:** not performed. Fixtures not created. Tests/benchmarks not run. Independent validation not started. GitHub Actions/CI must not be run without explicit owner approval.

## Purpose and limits

This document defines manual/project test scenarios for the read-only integrity audit. Scenarios do not implement a policy learner, optimizer, causal estimator, event store, replay engine, controller, authorizer or executor. A scenario passing would establish only that the specified audit check behaves as expected against its fixture; it would not prove causal validity, policy effectiveness, safety or deployment readiness.

## Scenario format

Each scenario specifies a controlled history fixture, the condition to inspect, expected audit classification and the principal invariant family. All records must use immutable IDs and explicit source/version references. Unknown evidence remains unknown; fixtures must not manufacture proof.

## T297-001–T297-084

### A. Policy identity, versions and lifecycle
- **T297-001:** Same policy ID/version/digest across planner, decision and evaluator → PASS identity continuity.
- **T297-002:** Same label but different digest → POLICY_VERSION_UNRESOLVED / mismatch.
- **T297-003:** Alias resolves to one immutable canonical version with lineage → PASS with alias trace.
- **T297-004:** Two forks share a parent and both claim canonical successor → CONFLICTED; no automatic winner.
- **T297-005:** Missing parent/supersedes edge → PARTIAL or BLOCKED_BY_MISSING_RECEIPT.
- **T297-006:** Cyclic policy lineage → FAIL lineage integrity.
- **T297-007:** Policy definition mutated after approval without new version → FAIL immutability.
- **T297-008:** New candidate correctly references parent and digest → PASS candidate lineage.
- **T297-009:** Candidate mistaken for approved policy → FAIL lifecycle-state mismatch.
- **T297-010:** Approved but not yet effective policy selected for decision → FAIL policy-at-decision resolution.

### B. Decision cutoffs and as-of information
- **T297-011:** All source items provably available before cutoff → PASS availability.
- **T297-012:** Measurement predates cutoff but ingestion follows cutoff → late-arrival exclusion from as-of set.
- **T297-013:** Event time predates cutoff but availability channel unknown → UNKNOWN, not PASS.
- **T297-014:** Post-cutoff outcome label appears in feature lineage → FUTURE_INFORMATION_LEAKAGE_CONFIRMED.
- **T297-015:** Feature uses a rolling window extending beyond cutoff → leakage finding.
- **T297-016:** Retrospective normalization uses full-trajectory statistics → leakage finding.
- **T297-017:** Source backfill overwrites old value → FAIL if original as-of version is not preserved.
- **T297-018:** Late event is appended and historical manifest remains unchanged → PASS.
- **T297-019:** Conflicting sources existed before cutoff and decision saw conflict state → PASS if exact resolver state recorded.
- **T297-020:** Conflict resolved only after cutoff but later value substituted in old manifest → FAIL.
- **T297-021:** Missing observation explicitly marked unavailable → PASS if policy branch reflects it.
- **T297-022:** Missing observation silently defaulted to zero → FAIL.
- **T297-023:** Derived feature omits one dependency's timestamp → PARTIAL / NOT_ASSESSABLE.
- **T297-024:** Human operator saw a value before system ingestion and supplied it through a documented channel → assess channel evidence; no assumption either way.

### C. Temporal ordering and clock uncertainty
- **T297-025:** All timestamps share verified synchronized clock and valid order → PASS.
- **T297-026:** Clock skew intervals overlap, order cannot be established → CLOCK_ORDER_UNRESOLVED.
- **T297-027:** Ingestion timestamp precedes event timestamp under documented backfill → retain valid partial order; no automatic failure.
- **T297-028:** Decision references an observation available only after cutoff → FAIL.
- **T297-029:** Two events are concurrent/incomparable → preserve partial order.
- **T297-030:** A predecessor reference creates a cycle → FAIL.
- **T297-031:** Decision cadence has a gap with no evidence → PARTIAL, not inferred no-op.
- **T297-032:** Waiting interval is state-dependent but evaluation assumes fixed schedule without justification → flag informative-timing assumption gap.

### D. Sequential history, policy branches and reproducibility
- **T297-033:** Complete predecessor history with explicit episode IDs → PASS completeness.
- **T297-034:** One episode missing between two decisions → PARTIAL; do not interpolate.
- **T297-035:** Policy branch path matches exact input and policy versions → PASS.
- **T297-036:** Output recorded but branch trace absent → NOT_ASSESSABLE.
- **T297-037:** Threshold equality boundary uses correct documented comparison operator → PASS.
- **T297-038:** Changed units cause different threshold interpretation → FAIL input binding.
- **T297-039:** Missing-value behavior is explicitly policy-defined → PASS.
- **T297-040:** Runtime default differs from policy's missing-value contract → FAIL.
- **T297-041:** Same sealed inputs/policy/runtime deterministically reproduce decision → PASS reproducibility envelope.
- **T297-042:** Randomized decision has no seed/assignment receipt → PARTIAL, not deterministic PASS.
- **T297-043:** External dependency version unknown → PARTIAL reproduction.
- **T297-044:** Current policy is used to replay a historical episode → FAIL replay boundary.

### E. Abstention, override and execution distinction
- **T297-045:** Policy requires abstention under missing critical input and decision abstains → PASS.
- **T297-046:** Policy requires abstention but action is proposed without override receipt → FAIL.
- **T297-047:** Authorized override preserves original proposal and actual substituted action → PASS with deviation classification.
- **T297-048:** Unauthorized override lacks actor authority → UNAUTHORIZED_OVERRIDE.
- **T297-049:** Emergency stop is separately recorded from policy revision → PASS classification.
- **T297-050:** Recommendation is represented as execution permission → FAIL state conflation.
- **T297-051:** Authorization exists but execution receipt absent → execution UNKNOWN.
- **T297-052:** Execution acknowledgement exists but realization/exposure evidence absent → do not claim realized treatment.
- **T297-053:** AL-382 realization receipt is reused by reference and version → PASS handoff; do not duplicate fidelity assessment.

### F. Revision evidence, candidate and activation
- **T297-054:** Revision trigger references an immutable source event → PASS provenance.
- **T297-055:** Trigger detection time differs from trigger event time → both preserved.
- **T297-056:** Revision rationale cites only evidence available by evidence cutoff → PASS.
- **T297-057:** Later outcome is cited as if known before candidate creation → FAIL future-evidence leakage.
- **T297-058:** Candidate version has exact parent and rule diff → PASS.
- **T297-059:** Candidate mutates parent digest → FAIL.
- **T297-060:** Approval references stale candidate digest → FAIL stale approval.
- **T297-061:** Approval occurs after claimed effective time → RETROACTIVE_ACTIVATION.
- **T297-062:** Revision becomes effective only at prospective boundary → PASS.
- **T297-063:** Two candidates activate from same parent without conflict resolution → CONFLICTED.
- **T297-064:** Compare-and-swap expected-parent mismatch → stale update blocked.
- **T297-065:** Revision changes input schema without migration contract → FAIL compatibility.
- **T297-066:** Revision changes threshold but preserves schema and records behavior diff → review required, not auto-PASS.
- **T297-067:** Policy suspended and fallback is explicitly authorized → PASS lifecycle separation.
- **T297-068:** Policy expiry treated as rollback → FAIL lifecycle conflation.

### G. In-flight trajectories, rollback and drift
- **T297-069:** Trajectory pinned to starting policy by explicit contract → PASS.
- **T297-070:** Trajectory switches at documented next-stage boundary → PASS if no mixed-version episode.
- **T297-071:** Candidate activates mid-episode without transition contract → FAIL.
- **T297-072:** Rollback preserves candidate and historical decisions → PASS.
- **T297-073:** Rollback deletes old decision history → FAIL append-only history.
- **T297-074:** Drift signal cites exact detector, window and reference population → PASS provenance only.
- **T297-075:** Drift alert automatically activates a new policy → FAIL governance boundary.
- **T297-076:** Drift signal is stale or outside target domain → PARTIAL / scope mismatch.

### H. Causal evaluation, cohort, partitions and estimand continuity
- **T297-077:** Evaluation cites AL-327 estimand, assumptions and exact policy versions → PASS handoff.
- **T297-078:** Complete policy history is claimed to prove causal identification → FAIL claim overreach.
- **T297-079:** Time-varying confounder affected by prior action is ignored → flag assumption/analysis gap.
- **T297-080:** Positivity failure is hidden by extrapolation → FAIL evaluation integrity.
- **T297-081:** Decision timing is informative but omitted from causal evaluation → flag timing assumption gap.
- **T297-082:** Candidate and baseline differ in target cohort or outcome horizon without declared estimand change → FAIL comparison identity.
- **T297-083:** Repeated trajectory appears in both revision-selection and final holdout → EVALUATION_CONTAMINATED.
- **T297-084:** Final dossier preserves PASS/FAIL/PARTIAL/UNKNOWN and all source receipts without promoting uncertainty → PASS dossier integrity.

## Execution record template

For each scenario, an actual future run must record: fixture ID and digest; exact software/runtime version; command/operator; start/end time and clock source; expected result; observed result; assertion/evidence references; deviations; independent reviewer; status. Until such a run exists, status remains NOT_STARTED.

## Coverage mapping

- T297-001–010: INV384-01, 02, 06, 19–26.
- T297-011–024: INV384-03–07, 27–28, 38–40.
- T297-025–032: INV384-08–12, 33.
- T297-033–044: INV384-11–14, 42.
- T297-045–053: INV384-15–18, 41, 43.
- T297-054–068: INV384-19–28, 43.
- T297-069–076: INV384-21–26, 43.
- T297-077–084: INV384-29–44.

## Validation status

All 84 scenarios are authored as project plans, not executed tests. Fixtures: NOT_CREATED. Runtime API/schema inspection: NOT_STARTED. Automated tests: NOT_CREATED / NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
