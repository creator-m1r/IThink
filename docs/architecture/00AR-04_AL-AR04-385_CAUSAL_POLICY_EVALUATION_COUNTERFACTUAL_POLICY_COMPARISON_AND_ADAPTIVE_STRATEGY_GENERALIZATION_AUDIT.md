# AL-AR04-385 — Causal Policy Evaluation, Counterfactual Policy Comparison & Adaptive Strategy Generalization Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-384 · **Type:** read-only cross-owner evidence-integrity audit  
**Research dossier:** 84 · **Validation plan:** EXP-298 (84 scenarios)  
**Maturity:** L1 specification only. No estimator, simulator, policy optimizer, execution capability, empirical validation or deployment readiness is claimed.

## 1. Purpose

AL-385 audits whether a claim that one causal/adaptive policy is better than another is supported by a valid, comparable, sufficiently independent and appropriately scoped body of evidence. It checks whether counterfactual comparisons, off-policy evaluations, direct evaluations, subgroup analyses and external validations refer to the same decision question and whether the conclusion stays within the evidence's target population, environment, horizon and assumptions.

The central distinction is between:
1. a policy's observed outcome in the trajectories where it was used;
2. an estimate of that policy's value under a defined target distribution;
3. a causal contrast between policies under explicit assumptions;
4. a prediction that the contrast generalizes to a new setting;
5. a governance decision to permit deployment.

These are not interchangeable. AL-385 audits provenance and claim validity; it does not calculate the estimates or choose the policy.

**Primary audit question:** Does every comparative claim preserve the exact identities of candidate and comparator policies, target estimand, target population, outcome, horizon, evaluation regime, evidence cutoff, assignment/behavior policy, overlap/support conditions, analysis version, independence boundary and scope of generalization—and is the strength of the conclusion no greater than the evidence warrants?

## 2. Ownership boundary and non-duplication

| Existing owner | Canonical responsibility | AL-385 relationship |
|---|---|---|
| AL-214 | Counterfactual worlds, simulation runs, trajectory comparison and counterfactual evidence | Consume run/dossier receipts; do not simulate or compare trajectories |
| AL-213 / AL-249 | Causal transportability and mechanism transfer governance | Consume transfer scope and certificates; do not map or estimate transport |
| AL-250 | Transferability estimator meta-evaluation, calibration, ranking, generalization and negative-transfer evaluation | Consume estimator/evaluation receipts; do not score, calibrate or meta-evaluate transfer estimators |
| AL-251 / AL-252 | Existing memory integration and deterministic transfer-evaluation replay | Consume canonical references/replay receipts; do not create storage or replay |
| AL-327 | Causal questions, estimands, identification, assumptions and causal effect evaluation | Consume causal query/identification records; do not identify or estimate causal effects |
| AL-350 | Cross-owner transfer-claim integrity and evidence reconciliation | Consume transfer-claim audit; do not duplicate certificate/transfer claim reconciliation |
| AL-378 | Cross-formalism counterfactual semantics and equivalence | Consume semantic-compatibility findings; do not translate formalisms |
| AL-379 | Diagnosticity, independent replication and mechanism confirmation | Consume independence/replication evidence; do not create a second replication audit |
| AL-376 / AL-377 | Discovery-coverage warrant and independent-validation integrity | Consume relevant coverage/validation findings; do not create another general validation or ignorance audit |
| AL-383 / AL-384 | Joint-policy identity/estimand continuity and sequential policy-history/revision integrity | Consume immutable policy/version/history receipts; do not re-audit their canonical responsibilities |
| AL-248 / AL-319 | Experiment design and active experimentation | Consume protocol and assignment receipts; do not design or execute experiments |
| AL-310 / AL-329 | Outcome evaluation/feedback and reliability monitoring | Consume mature outcome and monitoring receipts; do not become an outcome learner or monitor |
| AL-243 / AL-326 | World-model admission and applicability envelopes | Consume governed admission/scope receipts; do not admit knowledge or issue applicability envelopes |

AL-385 is not an off-policy evaluation estimator, causal estimator, meta-analysis engine, counterfactual simulator, transferability estimator, replication manager, policy learner, optimizer, benchmark runner, evidence store, deployment gate or authorization authority. It is a read-only audit of comparative-policy evidence and the claims built from it.

## 3. Core distinctions

1. **Observed outcome vs policy value:** outcomes under a policy are conditional on who/what received it, when, and in which context. They are not automatically the value of the policy in a target population.
2. **Policy effect vs policy ranking:** a causal contrast and an ordering of expected utility are different claims; the utility function, constraints and target distribution must be explicit.
3. **Counterfactual comparison vs paired observation:** two simulated branches are not two observed realities; model-based contrasts inherit model and identification assumptions.
4. **On-policy vs off-policy evaluation:** evidence collected under a behavior policy may not support evaluation of a target policy when action/state support is inadequate or confounding is uncontrolled.
5. **Estimator uncertainty vs identification uncertainty:** a narrow interval conditional on a model does not resolve uncertainty about confounding, model structure, interference or target-population mismatch.
6. **Internal validation vs external validation:** resampling or splitting within one source does not establish performance in a new site, time, population, task or environment.
7. **Generalization vs transportability:** predictive performance transfer, causal effect transport and mechanism transfer are different target claims and remain with their respective owners.
8. **Statistical superiority vs operational admissibility:** a favorable average outcome does not establish safety, fairness, legality, feasibility, resource acceptability or authorization.
9. **One winning run vs robust evidence:** selecting the best of many policies, seeds, outcomes or subgroups after seeing results creates selection optimism unless the selection process is accounted for.
10. **Failure to detect harm vs evidence of no harm:** absence of a statistically detectable adverse result is not proof of equivalence or non-inferiority.

## 4. Comparative Evaluation Contract

Every comparison must reference a versioned contract containing:
- comparison ID/version and immutable candidate/comparator policy IDs, versions and digests;
- canonical policy lineage and AL-383/384 continuity receipts;
- target question, target population/system, eligibility, environment/domain and decision regime;
- explicit target estimand, outcome schema, direction, utility/constraint definition and time horizon;
- comparator definition (incumbent, baseline, no-action, alternative policy or target-local baseline);
- evaluation regime: direct/on-policy, randomized, quasi-experimental, off-policy, model-based counterfactual, simulation-only or mixed;
- behavior/assignment policy and assignment probabilities where applicable;
- data/source manifest, evidence cutoff, cohort/trajectory/entity split manifests and overlap checks;
- analysis plan/version, primary outcome, secondary/exploratory outcomes, subgroup plan, multiplicity handling and stopping rule;
- estimator/model references and uncertainty/assumption receipts from their owners;
- overlap/support, positivity, confounding, censoring, interference and missingness diagnostics from responsible owners;
- predeclared minimum practically important difference, non-inferiority/equivalence margins where relevant, and decision thresholds;
- evaluation and external-validation receipts, limitations, reviewer and status.

Missing fields remain unresolved. AL-385 cannot invent a comparator, estimand, threshold, target population or evaluation method.

## 5. Comparative claim lifecycle

`CLAIM_DRAFT → CONTRACT_SEALED → EVIDENCE_MANIFEST_SEALED → EVALUATION_RECEIPTS_COLLECTED → COMPARABILITY_AUDIT → INDEPENDENCE_AND_SUPPORT_AUDIT → GENERALIZATION_SCOPE_AUDIT → CLAIM_CLASSIFIED → OWNER_REVIEW_PENDING`.

The audit result is not a deployment approval. Any later evidence, revised analysis, new cohort or changed policy creates a new append-only evaluation/claim version. Existing claim versions remain preserved.

## 6. Required audit records

### 6.1 PolicyComparisonContract
Immutable candidate/comparator refs and digests; target estimand; target population/system; outcome; horizon; utility/constraints; comparator semantics; evaluation regime; evidence cutoff; predeclared thresholds; analysis-plan digest; owner receipt references; scope and limitations.

### 6.2 EvaluationEvidenceManifest
Exact datasets, cohorts, episodes, entities, sites, time periods and trajectories; source versions; inclusion/exclusion rules; assignment/behavior policy; availability cutoff; data processing/feature pipeline versions; partition membership; overlap evidence; label/reference-standard lineage; access/independence declarations; digest.

### 6.3 ComparativeEvaluationReceipt
Evaluation run ID; contract digest; policy digests; estimator/model versions; evaluation regime; target distribution; assumptions; diagnostics; point estimate and uncertainty receipt references (not recomputed by AL-385); primary and secondary outcomes; metric definitions; subgroup receipts; deviations; run reproducibility/provenance; reviewer.

### 6.4 GeneralizationEvidenceReceipt
Target setting, site, population, device, task, time period or environment; source-target differences; predeclared target scope; independent data provenance; target-local comparator; frozen policy/analysis versions; subgroup and calibration/performance findings; applicability/transfer owner receipts; failure and abstention findings.

### 6.5 ComparativeClaimReceipt
Exact natural-language/formal claim; claim type (observed, predictive, causal, counterfactual, policy-value, non-inferiority, equivalence, generalization); comparison contract; supporting and contradicting receipts; evidence cutoff; scope; assumptions; uncertainty; unresolved alternatives; permissible wording; reviewer and status.

## 7. Algorithms AL385.01–AL385.36

Every algorithm is read-only. It inspects existing owner-issued artifacts, records discrepancies and routes unresolved matters to canonical owners. It never recalculates effects, chooses a policy or promotes a claim.

### AL385.01 — Comparison identity resolution
Resolve candidate/comparator policy IDs, immutable versions and digests across AL-383, AL-384, AL-214, AL-327 and evaluation receipts. Distinguish aliases, forks, copied labels and semantically changed policies. Detect mismatch, stale version, missing lineage and comparator substitution. Output identity map or POLICY_IDENTITY_UNRESOLVED.

### AL385.02 — Comparison question and claim-type classification
Classify the exact claim as observed-outcome, predictive, causal-effect, counterfactual, expected-policy-value, ranking, non-inferiority, equivalence, external-validity or deployment claim. Detect wording stronger than the referenced estimand/evidence. Do not reinterpret vague claims into a more favorable category.

### AL385.03 — Estimand and target-contract alignment
Compare target population, intervention/policy, comparator, outcome, contrast, horizon, summary measure and effect scale across all receipts. Reuse AL-327's canonical estimand and assumptions. Any changed component is an estimand change, not a harmless metadata difference.

### AL385.04 — Comparator identity and baseline adequacy audit
Verify whether comparator is incumbent, no-action, historical baseline, randomized control, alternative policy or target-local baseline; inspect version, time period, eligibility and operating conditions. Detect weak, stale, cherry-picked or incomparable baselines. Do not select a replacement comparator.

### AL385.05 — Evaluation-regime classification
Verify whether evidence is direct/on-policy, randomized, quasi-experimental, off-policy, model-based counterfactual, simulation-only or hybrid. Check that the claim uses the correct interpretation for that regime. A simulation-only result cannot be labeled observed real-world improvement.

### AL385.06 — Target distribution and cohort alignment
Compare the intended target distribution with the actual evaluation cohort and its sampling/selection mechanism. Preserve inclusion/exclusion criteria, weights and target-population scope. Detect silent cohort changes and unsupported population-wide language.

### AL385.07 — Outcome, utility and constraint alignment
Verify outcome definitions, units, direction, aggregation, reward/utility function, horizon and constraint handling. Distinguish a single metric improvement from multi-objective performance. Check whether cost, safety or resource dimensions were omitted from a broad "better" claim.

### AL385.08 — Time-horizon and follow-up comparability
Compare start/index time, exposure window, follow-up, censoring, delayed effects, washout and outcome maturity. Detect unequal follow-up or immortal-time opportunities. Do not adjust or impute outcomes.

### AL385.09 — Policy execution and realized-exposure linkage
Join evaluation episodes to AL-382/383 realization/exposure receipts. Distinguish policy assignment, recommendation, authorization, dispatch, execution and realized exposure. Flag comparisons based on intended but unverified treatment.

### AL385.10 — Assignment and behavior-policy provenance audit
For randomized or off-policy evidence, verify assignment/behavior policy version, action probabilities, randomization unit, deviations and logged propensities. Missing or estimated propensities remain explicitly classified. Do not calculate propensity scores.

### AL385.11 — Off-policy support and positivity receipt audit
Inspect owner-issued action/state support, overlap, effective sample size, extreme weights, unsupported target actions and extrapolation warnings. Confirm diagnostics correspond to exact candidate policy and target population. Do not estimate weights or declare positivity from marginal summaries alone.

### AL385.12 — Sequential trajectory distribution-shift audit
For sequential policies, verify that candidate and behavior policies induce potentially different future-state distributions and that evaluation receipts account for trajectory-level support. A one-step action overlap statement is not sufficient evidence for full-horizon policy evaluation.

### AL385.13 — Confounding and identification warrant audit
Verify AL-327 identification status, assumptions, time-varying confounding, treatment-confounder feedback, unmeasured confounding sensitivity and design limitations. Distinguish randomized assignment from observational policy choice. Do not infer identification from sample size or predictive fit.

### AL385.14 — Interference and spillover scope audit
Check whether units/trajectories may affect one another, whether the estimand is individual, cluster, network or system-level, and whether comparator groups are contaminated. Reuse AL-383 joint strategy and AL-327 interference receipts; do not estimate spillovers.

### AL385.15 — Missingness, censoring and outcome maturity audit
Verify missing outcome reasons, censoring, dropout, delayed labels, competing events and maturity cutoff. Check whether missingness differs by policy or subgroup. Incomplete follow-up cannot be represented as completed outcome evidence.

### AL385.16 — Model-based counterfactual provenance audit
For simulated policy comparisons, verify AL-214 query, baseline world, branch identity, model versions, factual calibration, uncertainty, structural alternatives and model-disagreement receipts. Preserve the distinction between simulated conditional contrast and observed causal effect.

### AL385.17 — Counterfactual semantic compatibility audit
Check that candidate and comparator runs use compatible formalism, intervention semantics, background facts, outcome mapping and contrast. Consume AL-378 equivalence findings. Non-equivalent formalisms must not be pooled as if they were the same counterfactual quantity.

### AL385.18 — Estimator and analysis-version lineage audit
Resolve estimator/model version, code/config digest, preprocessing, feature definitions, random seed, hyperparameters and analysis plan. Distinguish estimator version changes from policy version changes. Do not run or select estimators.

### AL385.19 — Uncertainty decomposition and interpretation audit
Check that uncertainty reporting distinguishes sampling/estimation uncertainty from model, identification, measurement, structural and transport uncertainty where receipts support such distinctions. Detect claims that treat a conditional confidence interval as total uncertainty.

### AL385.20 — Practical significance and decision-threshold audit
Verify predeclared minimum practically important difference, non-inferiority/equivalence margins, cost/utility thresholds and direction. Distinguish statistical significance from practical importance. A post-hoc threshold is labeled exploratory.

### AL385.21 — Multiple outcomes and multiplicity audit
Inspect primary/secondary outcomes, subgroup comparisons, policy variants, seeds, horizons and analysis multiplicity; verify the declared error-control or estimation strategy. Detect cherry-picked endpoints and unreported outcome switching. Do not recompute p-values.

### AL385.22 — Adaptive policy-selection optimism audit
Trace how candidate policies were generated, screened, tuned and selected using prior evaluation outcomes. Check whether the final evidence is independent of the selection process or accounts for adaptive reuse. A winner selected from many candidates is not automatically an unbiased winner.

### AL385.23 — Sequential peeking and stopping-rule audit
Verify preregistered monitoring schedule, interim looks, stopping boundaries and data-access history. Detect repeated unplanned outcome inspection, early stopping after favorable results and post-hoc extension. Do not impose a new stopping rule retrospectively.

### AL385.24 — Data independence and overlap audit
Check overlap of entities, episodes, sites, instruments, time windows, near-duplicates and shared preprocessing across development, selection, evaluation and validation sets. Reuse AL-379/376 independence receipts; do not create another general replication test.

### AL385.25 — Holdout integrity and contamination audit
Verify holdout was sealed, not used for feature selection, threshold tuning, estimator choice, policy revision, early stopping or repeated claim refinement. Detect leakage through shared labels, derived aggregates, human access or iterative feedback.

### AL385.26 — Internal validation scope audit
Classify random split, cross-validation, bootstrap, temporal split, site split, leave-one-group-out and internal-external validation correctly. Prevent internal resampling from being described as independent external generalization.

### AL385.27 — External validation independence audit
Verify target data source, investigator/organization independence, source lineage, policy freeze, analysis freeze, protocol similarity and absence of post-hoc tuning. One successful external cohort does not establish universal transportability.

### AL385.28 — Domain/task/time generalization claim audit
Compare claimed generalization dimensions with tested dimensions: site, geography, population, device, task family, operating regime, calendar period, scale and resource context. Do not replace AL-249/250 transfer analysis; verify that claims match their certified scope.

### AL385.29 — Target-local baseline and comparator transport audit
Verify whether a transferred policy is compared with a relevant local incumbent/baseline under the target environment. Distinguish source-domain superiority from target-domain superiority. Consume AL-249/250/350 receipts without recomputing transfer scores.

### AL385.30 — Subgroup and heterogeneity claim audit
Check prespecified subgroup definitions, sample support, interaction/heterogeneity estimands, multiplicity and uncertainty. Distinguish subgroup discovery from confirmatory evidence. Do not create a new causal heterogeneity estimator.

### AL385.31 — Distribution shift and environment-change audit
Inspect AL-329/250/249 monitoring and transfer receipts for covariate, label, concept, mechanism, measurement, policy-induced and environment shift. Verify the tested shift matches the deployment claim; do not run drift detectors.

### AL385.32 — Robustness and sensitivity receipt audit
Verify sensitivity analyses, alternative model structures, plausible confounding bounds, outcome definitions, missingness assumptions and stress tests. Preserve contradictory results and failed robustness checks. Do not perform new simulations or sensitivity calculations.

### AL385.33 — Negative results and failure preservation audit
Check that failed replications, adverse outcomes, null effects, negative transfer, subgroup regressions, abstentions and incomplete runs are retained in the evidence manifest. Detect selective omission or status laundering.

### AL385.34 — Claim wording and evidence-strength calibration
Compare the natural-language claim with evidence status, identification, evaluation regime, uncertainty, independence and tested scope. Replace unsupported universal or causal language with bounded wording as an audit recommendation; never edit the canonical claim automatically.

### AL385.35 — Cross-owner comparative evidence reconciliation
Join policy, estimand, simulation, assignment, execution, exposure, outcome, estimator, transfer, validation, replication and revision receipts by immutable IDs and digests. Detect stale/missing/mismatched owner artifacts. Preserve owner-specific status and unresolved conflicts.

### AL385.36 — Final comparative policy evidence dossier
Produce a read-only dossier containing contract, identity map, target/cohort alignment, evaluation regime, comparator, assumptions, support, uncertainty, independence, generalization scope, negative findings, owner receipts and permitted claim strength. Do not rank policies, authorize deployment or declare a universal winner.

## 8. Invariants INV385-01–INV385-44

- **INV385-01:** Candidate and comparator policy identities are immutable and version-pinned.
- **INV385-02:** A display name or alias never substitutes for policy ID/version/digest.
- **INV385-03:** Every comparative claim references one explicit comparison contract.
- **INV385-04:** Target estimand is explicit and versioned.
- **INV385-05:** Population, intervention, comparator, outcome, contrast, horizon and effect scale remain aligned.
- **INV385-06:** A changed estimand is a new comparison, not a metadata correction.
- **INV385-07:** Observed outcomes are not automatically policy-value estimates.
- **INV385-08:** Evaluation regime is explicit and constrains claim interpretation.
- **INV385-09:** Simulation-only evidence is never represented as observed real-world improvement.
- **INV385-10:** Comparator identity, period, scope and eligibility are explicit.
- **INV385-11:** Target population and evaluation cohort mismatch is disclosed.
- **INV385-12:** Outcome definitions, units, direction and maturity are version-pinned.
- **INV385-13:** Unequal follow-up and censoring cannot be silently ignored.
- **INV385-14:** Assignment, authorization, execution and realized exposure remain distinct.
- **INV385-15:** Off-policy evidence identifies the behavior/assignment policy.
- **INV385-16:** Missing propensity or assignment evidence remains UNKNOWN/PARTIAL.
- **INV385-17:** Support/positivity claims require target-policy-specific diagnostics.
- **INV385-18:** One-step overlap does not prove full-trajectory support.
- **INV385-19:** Complete policy history does not prove causal identification.
- **INV385-20:** Causal claims inherit AL-327's identification status and assumptions.
- **INV385-21:** Interference and spillover scope are explicit when relevant.
- **INV385-22:** Missingness, censoring and delayed outcomes remain distinguishable.
- **INV385-23:** Counterfactual simulation claims retain model and baseline provenance.
- **INV385-24:** Different counterfactual formalisms are not pooled without AL-378 compatibility evidence.
- **INV385-25:** Estimator, analysis and preprocessing versions are immutable references.
- **INV385-26:** Conditional sampling uncertainty is not presented as total uncertainty.
- **INV385-27:** Practical significance thresholds are predeclared or labeled exploratory.
- **INV385-28:** Multiplicity across outcomes, subgroups, policies and horizons is disclosed.
- **INV385-29:** Adaptive policy selection and repeated evaluation reuse are accounted for.
- **INV385-30:** Sequential peeking and stopping decisions are provenance-backed.
- **INV385-31:** Evaluation and validation independence is established by source/trajectory/entity lineage, not dataset labels.
- **INV385-32:** Holdout data cannot silently influence policy or analysis selection.
- **INV385-33:** Internal validation is not called independent external validation.
- **INV385-34:** One external validation does not establish universal generalization.
- **INV385-35:** Generalization claims name the dimensions and settings actually tested.
- **INV385-36:** Source-domain superiority does not imply target-domain superiority.
- **INV385-37:** Transferability estimation and certification remain owned by AL-249/250/350.
- **INV385-38:** Subgroup claims preserve prespecification, support and multiplicity limits.
- **INV385-39:** Tested distribution shifts are not generalized to untested shifts.
- **INV385-40:** Negative, null, adverse and failed results are retained.
- **INV385-41:** Claim wording cannot exceed the evidence's identification and validation strength.
- **INV385-42:** Cross-owner receipts must match immutable IDs, versions and digests.
- **INV385-43:** AL-385 is read-only and cannot rank, select, revise, authorize or execute policies.
- **INV385-44:** UNKNOWN, PARTIAL, NOT_ASSESSABLE and CONFLICTED cannot be silently promoted to PASS.

## 9. Read-only projections

1. **PolicyComparisonIdentityProjection:** candidate/comparator IDs, versions, digests and lineage.
2. **EstimandAlignmentProjection:** target population, intervention, comparator, outcome, horizon, contrast and effect scale.
3. **EvaluationRegimeProjection:** on-policy, randomized, quasi-experimental, off-policy, simulation or hybrid classification.
4. **ComparatorBaselineProjection:** baseline type, version, cohort, period and target-local adequacy findings.
5. **SupportAndIdentificationProjection:** assignment/behavior policy, support, positivity and AL-327 assumption receipts.
6. **UncertaintyAndRobustnessProjection:** estimate uncertainty, model/identification limits and sensitivity receipts.
7. **SelectionAndMultiplicityProjection:** candidate search, outcome multiplicity, sequential peeking and stopping history.
8. **IndependenceAndHoldoutProjection:** entity/trajectory/site/time overlap and holdout contamination.
9. **GeneralizationScopeProjection:** tested target settings, domain/task/time dimensions and transfer-owner scope.
10. **ComparativeEvidenceDossierProjection:** consolidated evidence, contradictions, claim strength and unresolved statuses.

Projections are transient read-only views over canonical owner records. They are not new registries, stores, evaluators or sources of truth.

## 10. Finding vocabulary

PASS, FAIL, PARTIAL, UNKNOWN, NOT_ASSESSABLE, CONFLICTED, BLOCKED_BY_MISSING_RECEIPT, POLICY_IDENTITY_UNRESOLVED, ESTIMAND_MISMATCH, COMPARATOR_INADEQUATE, EVALUATION_REGIME_MISSTATED, SUPPORT_UNVERIFIED, POSITIVITY_CONCERN, IDENTIFICATION_LIMIT, COUNTERFACTUAL_MODEL_DEPENDENT, HOLDOUT_CONTAMINATED, ADAPTIVE_SELECTION_BIAS_RISK, MULTIPLICITY_UNRESOLVED, EXTERNAL_VALIDATION_NOT_INDEPENDENT, GENERALIZATION_SCOPE_EXCEEDED, NEGATIVE_EVIDENCE_OMITTED, CLAIM_OVERSTATED, OWNER_REVIEW_REQUIRED. Findings are not policy rankings or deployment authorizations.

## 11. Safety, governance and epistemic limits

- AL-385 never selects, ranks, optimizes, approves, activates, suspends or executes policies.
- It never computes causal effects, policy values, propensity scores, confidence intervals, transferability scores or counterfactual trajectories.
- A comparison dossier is not a recommendation to deploy.
- Statistical superiority does not establish safety, fairness, legality, feasibility or authorization.
- Lack of detected harm does not establish equivalence or non-inferiority.
- A model-based policy comparison inherits model misspecification and identification limitations.
- External validation is always target-specific; no finite set of settings proves universal generalization.
- An evaluation can be reproducible and still be biased; independent data can still be unrepresentative.
- Corrections and new evidence are append-only; prior claims and failed evaluations remain visible.
- Owner-issued receipts are not independent proof of their own correctness.

## 12. Acceptance criteria for specification review

1. All 36 algorithms have explicit inputs, ordered checks, outputs and failure/unknown paths.
2. All 44 invariants map to algorithms and EXP-298 scenarios.
3. Every claim type is distinguished from observed outcomes and deployment authorization.
4. Every evaluation regime has explicit comparability and interpretation rules.
5. Off-policy support, sequential state-distribution shift, confounding and interference have negative cases.
6. Adaptive selection, multiplicity, sequential peeking and holdout contamination are independently represented.
7. External validation and transfer claims reuse AL-249/250/350/379/376/377 rather than duplicating their engines.
8. All cross-owner integration contracts are reviewed by canonical owners before any integration claim.
9. No algorithm estimates, simulates, ranks or deploys a policy.
10. The specification remains L1 until owner review and structural inspection are complete.

## 13. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule. No real-world policy was evaluated or changed by this specification.
