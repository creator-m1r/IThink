# EXP-298 — AL-AR04-385 Comparative Policy Evidence & Generalization Audit Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-385  
**Scenario count:** 84 (T298-001–T298-084)  
**Execution:** not performed. Fixtures not created. Tests/benchmarks not run. Independent validation not started. GitHub Actions/CI must not be run without explicit repository-owner approval.

## Purpose and limits

EXP-298 defines manual/project scenarios for the read-only audit of comparative policy claims. It does not implement causal estimation, off-policy evaluation, counterfactual simulation, transferability scoring, policy optimization or deployment authorization. Passing a scenario validates only the audit check against its fixture; it does not prove policy superiority, causal validity, safety or universal generalization.

## Scenario format

Each scenario requires immutable policy, estimand, evidence and analysis references. Expected results describe audit classifications, not numerical estimates. Unknown evidence remains unknown; no scenario may manufacture a favorable result.

## T298-001–T298-084

### A. Identity, estimand and comparator
- **T298-001:** Candidate and comparator IDs/versions/digests match across receipts → PASS identity.
- **T298-002:** Same display label but different policy digest → POLICY_IDENTITY_UNRESOLVED.
- **T298-003:** Candidate version changed after evaluation → stale receipt / FAIL.
- **T298-004:** Comparator silently substituted after results → FAIL comparator identity.
- **T298-005:** Estimand population differs across receipts → ESTIMAND_MISMATCH.
- **T298-006:** Outcome definition or units differ → FAIL comparability.
- **T298-007:** Follow-up horizons differ without declared change → FAIL horizon alignment.
- **T298-008:** Effect scale differs but comparison claims direct ranking → PARTIAL/FAIL.
- **T298-009:** Candidate and comparator are exact versions and same target contract → PASS contract identity.
- **T298-010:** Broad "better" claim cites only one narrow metric while omitting declared constraints → CLAIM_OVERSTATED.

### B. Evaluation regime and observed outcomes
- **T298-011:** On-policy observed outcomes accurately labeled as observed outcomes → PASS.
- **T298-012:** Behavior-policy outcomes described as target-policy value → FAIL regime interpretation.
- **T298-013:** Simulation-only contrast described as real-world observed improvement → FAIL.
- **T298-014:** Randomized assignment receipt matches exact policy versions and unit → PASS provenance.
- **T298-015:** Quasi-experimental evidence lacks design/assumption receipt → PARTIAL/NOT_ASSESSABLE.
- **T298-016:** Hybrid evidence mixes observed and simulated outcomes without separation → FAIL claim traceability.
- **T298-017:** Evaluation target distribution differs from intended target population → scope mismatch.
- **T298-018:** Historical baseline uses a different eligibility rule → COMPARATOR_INADEQUATE.
- **T298-019:** Target-local baseline is explicitly versioned and aligned → PASS baseline trace.
- **T298-020:** Comparator is a stale or selectively weak baseline → flag comparator inadequacy.

### C. Assignment, off-policy support and sequential effects
- **T298-021:** Behavior policy and assignment probabilities are fully traceable → PASS.
- **T298-022:** Propensity receipt missing → UNKNOWN, not assumed randomized.
- **T298-023:** Target policy chooses actions absent from behavior support → SUPPORT_UNVERIFIED/POSITIVITY_CONCERN.
- **T298-024:** Marginal action overlap exists but full trajectory support fails → FAIL sequential support claim.
- **T298-025:** Effective sample size/weight diagnostics are missing → PARTIAL.
- **T298-026:** Extreme weights and extrapolation warnings omitted from claim → CLAIM_OVERSTATED.
- **T298-027:** Treatment-confounder feedback is ignored in observational sequential evaluation → IDENTIFICATION_LIMIT.
- **T298-028:** Unmeasured confounding sensitivity is material but not reported → PARTIAL/FAIL.
- **T298-029:** Interference contaminates comparator group but estimand assumes no interference → FAIL assumption alignment.
- **T298-030:** Assignment, authorization, execution and realized exposure are conflated → FAIL state distinction.

### D. Outcome maturity, missingness and uncertainty
- **T298-031:** Outcome follow-up is mature under declared cutoff → PASS maturity.
- **T298-032:** Delayed outcomes remain immature → BLOCKED/PARTIAL.
- **T298-033:** Differential dropout across policies is omitted → FAIL missingness audit.
- **T298-034:** Censoring is coded as no event without evidence → FAIL.
- **T298-035:** Conditional confidence interval presented as total uncertainty → CLAIM_OVERSTATED.
- **T298-036:** Structural/model/identification uncertainty is explicitly referenced → PASS reporting completeness.
- **T298-037:** Null result is described as proof of equivalence without margin/design → FAIL.
- **T298-038:** No detected harm is described as proof of safety → FAIL.
- **T298-039:** Practical margin was predeclared and exact version referenced → PASS.
- **T298-040:** Practical threshold selected after outcome inspection → exploratory-only status.

### E. Counterfactual model and analysis lineage
- **T298-041:** Counterfactual claim links AL-214 baseline, branch and run receipts → PASS provenance.
- **T298-042:** Baseline world differs between candidate and comparator without justification → FAIL.
- **T298-043:** Candidate and comparator use incompatible counterfactual semantics → AL-378 incompatibility.
- **T298-044:** Model disagreement is omitted from summary → CLAIM_OVERSTATED.
- **T298-045:** Analysis code/config digest is missing → PARTIAL reproducibility.
- **T298-046:** Estimator version changed after evaluation without new receipt → FAIL lineage.
- **T298-047:** Preprocessing uses future or target outcome data → leakage finding.
- **T298-048:** Outcome definition and analysis version are frozen before evaluation → PASS.
- **T298-049:** Simulation accuracy is treated as validation of causal assumptions → FAIL inference.
- **T298-050:** Independent model/structural alternatives disagree materially → preserve CONFLICTED status.

### F. Adaptive selection, multiplicity and sequential peeking
- **T298-051:** One candidate predeclared before independent evaluation → PASS selection trace.
- **T298-052:** Best of many policies selected on same holdout without correction → ADAPTIVE_SELECTION_BIAS_RISK.
- **T298-053:** Multiple outcomes tested, only favorable endpoint reported → MULTIPLICITY_UNRESOLVED.
- **T298-054:** Subgroup and horizon searches omitted from multiplicity accounting → FAIL disclosure.
- **T298-055:** Interim results repeatedly inspected without declared stopping rule → FAIL sequential peeking.
- **T298-056:** Early stop follows predeclared boundary with immutable receipts → PASS protocol.
- **T298-057:** Candidate revision uses validation outcomes and same set is later called independent → HOLDOUT_CONTAMINATED.
- **T298-058:** Hyperparameter/threshold tuning uses final test outcomes → FAIL.
- **T298-059:** Failed candidate runs are retained in evidence manifest → PASS completeness.
- **T298-060:** Only winning seed or run is retained → NEGATIVE_EVIDENCE_OMITTED.

### G. Independence and validation regime
- **T298-061:** Random split within one dataset labeled external validation → FAIL classification.
- **T298-062:** Entity/trajectory overlap across train and test → HOLDOUT_CONTAMINATED.
- **T298-063:** Site split uses independent site and frozen pipeline → PASS independence evidence.
- **T298-064:** Temporal holdout uses later period but post-hoc tuning occurred → FAIL.
- **T298-065:** Shared preprocessing fit on all cohorts → flag leakage/independence concern.
- **T298-066:** Near-duplicate records cross partitions → FAIL independence.
- **T298-067:** External investigator/source independence is documented → PASS source provenance.
- **T298-068:** External validation cohort is convenience sample outside target scope → GENERALIZATION_SCOPE_EXCEEDED.
- **T298-069:** One external validation is claimed to prove universal performance → FAIL overgeneralization.
- **T298-070:** Internal-external cross-validation is correctly labeled and scoped → PASS classification.

### H. Generalization, transfer and subgroup evidence
- **T298-071:** Claim names tested site/time/task dimensions only → PASS bounded scope.
- **T298-072:** Source-domain winner is assumed to win in target domain without target evidence → FAIL.
- **T298-073:** AL-250 transfer estimator receipt is reused without recomputation → PASS owner boundary.
- **T298-074:** AL-249 mechanism transfer certificate is absent but causal transport is claimed → BLOCKED_BY_MISSING_RECEIPT.
- **T298-075:** Target-local baseline differs from source baseline and is disclosed → PASS comparison scope.
- **T298-076:** Distribution shift type differs from tested shift → GENERALIZATION_SCOPE_EXCEEDED.
- **T298-077:** Subgroup claim was prespecified with adequate support and owner receipts → PASS bounded claim.
- **T298-078:** Exploratory subgroup result is described as confirmatory → CLAIM_OVERSTATED.
- **T298-079:** Average gain hides a documented critical subgroup regression → FAIL broad superiority claim.
- **T298-080:** Policy-induced observation/missingness shift is ignored → PARTIAL/FAIL generalization.

### I. Negative evidence, wording and final dossier
- **T298-081:** Null/adverse/failed replication evidence is retained → PASS completeness.
- **T298-082:** Transfer failure or negative transfer is omitted → NEGATIVE_EVIDENCE_OMITTED.
- **T298-083:** Final wording is bounded by identification, evaluation regime and tested scope → PASS claim calibration.
- **T298-084:** Final dossier preserves owner receipts, contradictions and UNKNOWN/PARTIAL statuses; does not rank or authorize policies → PASS dossier integrity.

## Execution record template

For each future execution record: fixture ID/digest; exact software/runtime version; command/operator; start/end time and clock source; expected classification; observed classification; assertion/evidence references; deviations; independent reviewer; status. Until actually run, every scenario remains NOT_STARTED.

## Coverage mapping

- T298-001–010: INV385-01–12.
- T298-011–020: INV385-07–14.
- T298-021–030: INV385-15–21, 42–44.
- T298-031–040: INV385-12–13, 22, 26–27, 38, 41.
- T298-041–050: INV385-23–26, 41–44.
- T298-051–060: INV385-28–32, 40–44.
- T298-061–070: INV385-31–35, 42–44.
- T298-071–080: INV385-34–39, 41–44.
- T298-081–084: INV385-40–44.

## Validation status

All 84 scenarios are authored plans, not executed tests. Fixtures: NOT_CREATED. Runtime API/schema inspection: NOT_STARTED. Automated tests: NOT_CREATED / NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
