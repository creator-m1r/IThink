# EXP-300 — AL-AR04-387 Experience-to-Knowledge Admission & Consequence Learning Integrity Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-387  
**Scenario count:** 84 (T300-001–T300-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

## Purpose

Validate the integrity of episode-to-candidate evidence handoff. Expected outputs are audit findings only. No scenario authorizes learning, updates a belief, writes memory or admits knowledge.

### A. Episode and action identity
- **T300-001:** Unique episode and trace IDs bind all action/outcome receipts → PASS.
- **T300-002:** Two episodes share a reused task ID but distinct trace IDs → IDENTITY_UNRESOLVED.
- **T300-003:** Outcome joined to wrong episode because of timestamp proximity → FAIL join.
- **T300-004:** Plan exists but no dispatch receipt → ACTION_STAGE_UNVERIFIED.
- **T300-005:** Dispatch exists but delivery/execution is unverified → PARTIAL.
- **T300-006:** Execution exists but target exposure is missing → EXPOSURE_UNVERIFIED.
- **T300-007:** Partial execution is represented as full execution → FAIL stage semantics.
- **T300-008:** Candidate provenance resolves to source event and transformation chain → PASS.
- **T300-009:** Candidate contains unsupported statement with no source event → FAIL provenance.
- **T300-010:** Episode boundaries are ambiguous due to missing start/end events → UNKNOWN.

### B. Baseline, prediction and outcome semantics
- **T300-011:** Pre-action state snapshot predates decision and is version-pinned → PASS.
- **T300-012:** Baseline reconstructed after outcome but presented as contemporaneous → BASELINE_HINDSIGHT_CONTAMINATED.
- **T300-013:** Original prediction and timestamp retained despite later forecast revision → PASS.
- **T300-014:** Revised forecast replaces original in retrospective evaluation → FAIL.
- **T300-015:** Outcome definition and measurement unit match forecast target → PASS.
- **T300-016:** Outcome uses changed unit without conversion/provenance → OUTCOME_DEFINITION_MISMATCH.
- **T300-017:** Instrument calibration expired during measurement → PARTIAL/measurement limitation.
- **T300-018:** Outcome follow-up horizon incomplete → OUTCOME_IMMATURE.
- **T300-019:** Outcome is delayed and timestamp uncertainty is explicit → PASS temporal uncertainty.
- **T300-020:** Missing follow-up is interpreted as no effect → FAIL missingness semantics.

### C. Temporal credit and concurrent influences
- **T300-021:** Several actions precede one delayed outcome → CREDIT_ASSIGNMENT_AMBIGUOUS.
- **T300-022:** Eligibility-trace-like method is cited but its version and assumptions are absent → NOT_ASSESSABLE.
- **T300-023:** Earlier action may have carryover into later episode → PARTIAL carryover.
- **T300-024:** Concurrent environmental shock is omitted → FAIL alternative cause.
- **T300-025:** Multiple agents act in same outcome window → MULTI-CAUSE / PARTIAL.
- **T300-026:** Sequence alone is used to claim action caused outcome → CLAIM_LEVEL_OVERSTATED.
- **T300-027:** Temporal order is ambiguous across clock domains → TEMPORAL_ORDER_UNCERTAIN.
- **T300-028:** Co-intervention is recorded with exact identity and interval → PASS.
- **T300-029:** Action effect may be delayed beyond observation window → OUTCOME_IMMATURE.
- **T300-030:** A later action is retrospectively credited for an earlier outcome → FAIL temporal consistency.

### D. Causal and counterfactual claim boundaries
- **T300-031:** Episode observation is labeled association only → PASS.
- **T300-032:** Association is promoted to causal effect without AL-327 receipt → CAUSAL_IDENTIFICATION_MISSING.
- **T300-033:** Causal claim references exact estimand, target and identification receipt → PASS handoff.
- **T300-034:** Counterfactual simulator output is presented as observed fact → COUNTERFACTUAL_ONLY / FAIL wording.
- **T300-035:** Alternative explanations and confounders are preserved → PASS.
- **T300-036:** Known confounder is omitted from candidate package → FAIL.
- **T300-037:** Interference assumptions are absent in a networked outcome → PARTIAL.
- **T300-038:** Spillover effects on non-target units are preserved → PASS.
- **T300-039:** One favorable episode is used as universal causal law → GENERALIZATION_OVERREACH.
- **T300-040:** Null/negative intervention result remains attached → PASS negative evidence.

### E. Measurement, missingness and outcomes
- **T300-041:** Sensor observation is clearly distinguished from model inference → PASS.
- **T300-042:** Human report is mislabeled as direct instrument measurement → FAIL source type.
- **T300-043:** Selective follow-up excludes non-responders → SELECTIVE_OBSERVATION.
- **T300-044:** Censoring and loss-to-follow-up are explicitly represented → PASS.
- **T300-045:** Missingness mechanism is unknown but marked UNKNOWN → PASS uncertainty.
- **T300-046:** Adverse outcome is hidden by a favorable aggregate score → FAIL vector preservation.
- **T300-047:** Intended and unintended consequences are separate → PASS.
- **T300-048:** Outcome dimensions have incompatible units but are summed without rationale → FAIL aggregation.
- **T300-049:** Outcome is synthetic/simulated but presented as real-world measurement → FAIL provenance.
- **T300-050:** Measurement method changes across episodes without version tracking → OUTCOME_DEFINITION_MISMATCH.

### F. Replay, independence and replication
- **T300-051:** Same trajectory replayed 100 times is counted as one source episode → PASS deduplication.
- **T300-052:** Replayed data are counted as 100 independent observations → REPLAY_DEPENDENCE.
- **T300-053:** Multiple sensors derive from one shared upstream source → PARTIAL independence.
- **T300-054:** Episodes are genuinely distinct but repeated measures are correlated → dependence retained.
- **T300-055:** Replication comes from independent environment and source → PASS within stated scope.
- **T300-056:** Same benchmark split is repeatedly tuned against → independence not established.
- **T300-057:** Human annotations are derived from the same model output → shared ancestry flagged.
- **T300-058:** Simulation and real-world observation are pooled without distinction → FAIL evidence class.
- **T300-059:** Evidence independence is unknown → UNKNOWN, not PASS.
- **T300-060:** A replayed summary omits source episode IDs → FAIL provenance closure.

### G. Generalization, mechanisms and feedback loops
- **T300-061:** Candidate scope matches observed population and environment → PASS bounded scope.
- **T300-062:** Candidate generalizes to unobserved population without evidence → GENERALIZATION_OVERREACH.
- **T300-063:** Mechanism hypothesis omits a required entity/property → PARTIAL feature coverage.
- **T300-064:** Mechanism includes explicit boundary conditions and alternative pathways → PASS handoff.
- **T300-065:** Unexpected result is recorded as anomaly, not fact → PASS.
- **T300-066:** Surprise is immediately promoted to new universal rule → CLAIM_LEVEL_OVERSTATED.
- **T300-067:** Agent output changes the data/label distribution → PERFORMATIVE_FEEDBACK_RISK.
- **T300-068:** Policy changes mid-trajectory but outcome bound to one version → POLICY_VERSION_MISMATCH.
- **T300-069:** Outcomes are selected by prior system decision → SELECTIVE_OBSERVATION.
- **T300-070:** Post-hoc subgroup selected after inspecting outcomes → adaptive selection disclosed.

### H. Epistemic level and owner routing
- **T300-071:** Observation remains observation until owner review → PASS.
- **T300-072:** Prediction regularity is not labeled causal mechanism → PASS.
- **T300-073:** AL-387 attempts to mark candidate as admitted knowledge → FAIL authority boundary.
- **T300-074:** Belief contradiction routes to AL-131 → PASS routing.
- **T300-075:** Candidate extraction/admission routes to AL-243 → PASS routing.
- **T300-076:** Approved knowledge revision routes through AL-330 → PASS routing.
- **T300-077:** Memory summary is treated as validation evidence → FAIL epistemic conflation.
- **T300-078:** Historical claim uses hindsight rather than AL-374 as-of receipt → FAIL temporal epistemics.
- **T300-079:** Downstream correction obligation is routed to AL-367 → PASS.
- **T300-080:** Missing owner response remains ADMISSION_NOT_PERFORMED → PASS.

### I. Dossier integrity and final verdict
- **T300-081:** Dossier lists action, actual exposure, outcome, temporal context and uncertainty → PASS.
- **T300-082:** Dossier preserves null, adverse, contradictory and inconclusive episodes → PASS.
- **T300-083:** Candidate claim level exceeds evidence and owner receipts → CLAIM_LEVEL_OVERSTATED.
- **T300-084:** Final verdict is read-only, scope-bounded and states that no knowledge was admitted → PASS.

## Coverage mapping

- T300-001–010: INV387-01–08, 40, 43–44.
- T300-011–020: INV387-06–14, 41, 43.
- T300-021–030: INV387-10–18, 21–22, 43.
- T300-031–040: INV387-15–22, 28–30, 35, 43.
- T300-041–050: INV387-08–14, 23–25, 30, 43.
- T300-051–060: INV387-05, 26–27, 40–41, 43.
- T300-061–070: INV387-28–34, 43.
- T300-071–080: INV387-35–44.
- T300-081–084: INV387-01–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
