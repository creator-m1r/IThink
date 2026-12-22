# AL-AR04-272 — Typed Latent-Candidate and Fair Model-Comparison Preflight

**Identifier:** AL-AR04-272  
**Pipeline position:** AL-123-08, after AL-271 evidence-gated intake and before execution/review of AL-122-07/08.  
**Implementation:** `AGI_php/src/Analysis/AL123LatentCandidateComparisonPreflightCompiler.php`.  
**Status:** implementation authored; focused harness NOT RUN; EXP-148 NOT_STARTED.  
**Parent:** AL-271 `ithink.al123-latent-factor-research-intake/1`.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 0. Purpose and ownership

AL-122 already owns the scientific procedures:
- AL-122-07: generate candidate hidden common factors using unexplained dependence, domain context, candidate type, proposed influence paths, temporal position and falsifiable implications.
- AL-122-08: compare a no-latent baseline with one or more latent-factor models under a common target, model class, assumptions, scoring criteria, validation design and independent holdout.

AL-272 does not duplicate those scientific procedures. It implements a deterministic, typed preflight boundary that checks whether an AL-122-07 candidate registry and AL-122-08 comparison protocol are sufficiently specified, traceable and internally comparable to be reviewed and then independently executed.

It is not a factor-analysis algorithm, causal discovery algorithm, statistical test, model fitter, score calculator or candidate ranker. It does not infer a latent variable from correlation, co-occurrence or a residual plot. It does not call AL-131's legacy placeholder/key-intersection heuristic.

### 0.1 Correct architecture map

The AL-241 retrospective audit explicitly corrected the mistaken use of AL-089/090 as latent-factor owners:
- **AL-089:** emergency authority and safe stop; not latent-factor discovery.
- **AL-090:** decommissioning, sunset and legacy management; not causal equivalence.
- **AL-122-07/08:** hidden common-cause candidate generation and model comparison.
- **AL-130:** structured discrepancy diagnosis and residual-feature evidence.
- **AL-131:** hypothesis provenance, contradiction, lifecycle and governed revision.
- **AL-164:** observability-aware latent dynamic-state reconstruction after a candidate and observation/transition model contract exist.
- **AL-210:** multi-method construct validity, method effects and measurement invariance.
- **AL-041:** broad scientific interpretation and model adequacy.
- **AL-091/AL-129:** governed planning and lifecycle of discriminating observations/interventions.

AL-272's readiness is only `READY_FOR_GOVERNED_AL122_07_08_REVIEW`. It does not mean the AL-122 procedures have run or that their L1 specification is an implemented runtime capability.

## 1. Research basis and engineering consequences

### 1.1 Identifiability is conditional, not automatic

Barin-Pacela et al. (2024), *On the Identifiability of Quantized Factors*, state that independent latent factors are not generally identifiable from an unsupervised i.i.d. observed distribution under a general nonlinear map. They show a more limited recovery result under additional density-discontinuity assumptions. Consequence: AL-272 never assumes that arbitrary observed correlations uniquely determine hidden factors; model assumptions and ambiguity classes must be explicit.

Source: https://proceedings.mlr.press/v236/barin-pacela24a.html

### 1.2 Nonparametric noisy factor models still require conditions

Zheng et al. (2025), *Nonparametric Factor Analysis and Beyond*, develop identifiability results for noisy nonlinear latent-variable models under suitable structural or distributional variability conditions. Consequence: a candidate packet must preserve the assumed noise structure and variability conditions; a generic statement that a factor model fits better is not enough.

Source: https://proceedings.mlr.press/v258/zheng25a.html

### 1.3 Dynamic latent representations have ambiguity classes

Chang and Kim (2026), *Conditionally Identifiable Latent Representation for Multivariate Time Series with Structural Dynamics*, present partial identifiability under explicit auxiliary-context and dynamic-structure assumptions, with factors identifiable only up to a stated ambiguity class (including permutation and component-wise affine transformations). Consequence: factor labels, scale and orientation cannot be treated as uniquely identified unless the model's conditions establish them.

Source: https://proceedings.mlr.press/v327/chang26a.html

### 1.4 Selection bias changes what can be inferred

Dai et al. (2025), *Latent Variable Causal Discovery under Selection Bias*, study rank constraints in linear Gaussian models under selection and show that selection can substantially complicate the observed joint distribution. Consequence: the AL-271 measurement/selection gates and AL-272 residual audit statuses are mandatory; they are not optional metadata.

Source: https://proceedings.mlr.press/v267/dai25k.html

### 1.5 What these papers do not prove

The papers do not validate AL-272, IThink, any particular candidate, or the existence of a physical entity behind a mathematical factor. Their guarantees are tied to specific assumptions, model families and data-generating conditions. AL-272 stores references to those assumptions; it does not silently inherit the papers' guarantees.

## 2. Input contract

### 2.1 Sealed AL-271 intake

Required:
- exact format `ithink.al123-latent-factor-research-intake/1`;
- `algorithm_id = AL-AR04-271`;
- valid deterministic `intake_sha256`;
- exact `intake_case_id`;
- case status `READY_FOR_AL122_REVIEW_ONLY`;
- latent-factor status `NOT_ESTABLISHED_BY_AL270_COVERAGE_GAP`.

A blocked, missing or differently scoped case is rejected. The compiler recomputes the parent digest; this is integrity checking, not digital signature or execution attestation.

### 2.2 Reproducible residual evidence

Required:
- evidence ID and version;
- exact intake case ID;
- `residual_status = VERIFIED_REPRODUCIBLE`;
- `residual_pattern_status = ASSESSED_PATTERN`;
- `common_dependence_status = ASSESSED_SHARED_DEPENDENCE`;
- `measurement_audit_status = ASSESSED_NO_BLOCKING_ARTIFACT`;
- `selection_audit_status = ASSESSED_NO_BLOCKING_SELECTION`;
- residual formula reference;
- baseline model ID/version;
- noise baseline reference;
- residual-feature report reference;
- common-dependence assessment reference;
- measurement and selection audit references;
- raw forecast, raw observation and domain-context references;
- residual records and a canonical SHA-256 digest over those records sorted by stable residual ID.

Each residual record requires:
- residual ID;
- source observation ID belonging to the exact AL-271 intake case;
- variable ID and exact unit matching the intake dimensions;
- time key and finite numeric time order;
- finite residual value;
- exact residual formula reference;
- non-empty evidence references.

All observed dimensions in the intake case must be represented. The compiler does not calculate residuals, align clocks, convert units, estimate autocorrelation, covariance, correlation or conditional independence. A reference to an assessed report is not independently verified evidence; AL-130/AL-122/human reviewers remain responsible for its substance.

### 2.3 Candidate registry — AL-122-07 contract

Each candidate requires:
- stable candidate ID and version;
- candidate type: PHYSICAL, BIOLOGICAL, SOCIAL, ORGANIZATIONAL, TEMPORAL, MEASUREMENT, COMPUTATIONAL or UNKNOWN;
- representation kind: `MATHEMATICAL_LATENT_VARIABLE` or `REAL_WORLD_ENTITY_HYPOTHESIS`;
- explicit candidate statement;
- at least two target observed variable IDs, each present in the residual set;
- derivation trace reference;
- domain-basis and evidence references;
- temporal relation and temporal evidence reference;
- proposed influence path to every target variable;
- explicit assumptions, each with an ID, statement and evidence references;
- one or more falsifiable implications, each bound to an observable outcome and target variable, with a predeclared falsification condition.

The mathematical factor and a real-world entity hypothesis are separate representation claims. A mathematical factor candidate may be useful without asserting that a named physical/biological/social entity exists.

### 2.4 Comparison protocol — AL-122-08 contract

Required:
- protocol ID/version and common target ID;
- common model-class, preprocessing and loss references;
- preregistration, split-manifest and overlap-audit references;
- exact residual-set digest;
- `preregistered_before_comparison = true`;
- `candidate_generation_used_holdout = false`;
- `holdout_frozen_before_candidate_generation = true`;
- `holdout_sealed_until_final_evaluation = true`;
- explicit no-latent baseline model;
- one or more candidate models, each linked to known candidate IDs;
- exact same target, model class, preprocessing, loss, residual set and observed variable set across all models;
- parameter-constraint and assumption references for every model;
- one or more declared comparison criteria.

Supported criterion labels:
- `MDL`: requires encoding and complexity-penalty references;
- `BAYESIAN_SCORE`: requires prior and likelihood references;
- `PREDICTIVE_LOG_SCORE`: requires metric and split-strategy references;
- `CROSS_VALIDATION`: requires metric and split-strategy references;
- `OTHER_DECLARED_METHOD`: requires a method-parameters reference.

The compiler verifies that these contracts are declared. It does not verify the scientific validity of the scoring method, recompute the score, inspect the contents of referenced artifacts or assert that the split audit is truthful.

## 3. Deterministic processing

1. Recompute the AL-271 intake digest.
2. Locate the exact requested intake case and require AL-122 readiness.
3. Validate residual evidence statuses and references.
4. Validate unique residual IDs and exact source-observation lineage.
5. Check variable/unit identity against the intake dimensions.
6. Require finite values and explicit time ordering; preserve the supplied time key.
7. Sort residual records by residual ID and recompute the residual-set digest.
8. Require all dimensions in the intake case to have residual evidence.
9. Validate each candidate's identity, type, representation kind, domain basis and derivation trace.
10. Require a candidate influence path for every target variable.
11. Require assumptions and falsifiable implications with observable outcome references.
12. Normalize candidate lists by stable IDs without changing semantic content.
13. Validate the no-latent baseline and each candidate model.
14. Enforce common target, variable set, model class, preprocessing, loss and residual digest.
15. Require every candidate to appear in at least one candidate model.
16. Validate criterion-specific assumptions and parameter references.
17. Enforce holdout freeze, non-use during candidate generation and preregistration.
18. Emit a preflight packet with no computed scores, rankings or scientific verdicts.
19. Emit conditional AL-164/AL-210 routes and required AL-130/AL-131/AL-041 reviews.
20. Compute a deterministic output digest.

## 4. Output contract

The result contains:
- sealed AL-271 parent reference and exact case ID;
- residual evidence identity, digest, count, variable coverage and provenance references;
- candidate registry with typed candidate, assumptions, influence paths and falsifiable implications;
- baseline model and candidate model specifications;
- comparison criteria and required method-specific references;
- candidate/model IDs and counts;
- preflight status `READY_FOR_GOVERNED_AL122_07_08_REVIEW`;
- execution status `NOT_EXECUTED`;
- comparison status `NOT_COMPUTED`;
- candidate status `PROPOSAL_ONLY`;
- epistemic boundaries and deterministic `preflight_sha256`.

No model ranking, probability, truth claim, physical entity, causal edge, experiment, authorization or knowledge promotion is created.

## 5. Failure and refusal states

The compiler rejects:
- invalid or tampered AL-271 intake;
- missing or blocked intake case;
- non-reproducible or unassessed residual pattern;
- absent/unknown common dependence assessment;
- uncleared measurement or selection audit;
- incomplete residual dimension coverage;
- residual IDs outside the intake case;
- duplicate residual IDs;
- unit or variable mismatch;
- non-finite residual/time values;
- formula or digest mismatch;
- missing candidate domain basis, assumptions, influence paths or falsifiable implications;
- candidate target outside the residual set;
- candidate model that does not share the common target/data/model contract;
- missing no-latent baseline;
- candidate without a comparison model;
- unregistered comparison, holdout leakage or unfrozen holdout;
- incomplete MDL/Bayesian/predictive scoring specification.

A refusal is not evidence that the candidate is false. It means the preflight contract is incomplete or invalid.

## 6. Forty implementation procedures

1. Validate AL-271 intake format.
2. Validate AL-271 algorithm identity.
3. Validate intake digest syntax.
4. Recompute intake digest.
5. Find the exact intake case ID.
6. Require `READY_FOR_AL122_REVIEW_ONLY`.
7. Require the parent latent-factor epistemic status to remain NOT_ESTABLISHED.
8. Validate residual evidence identity/version.
9. Require exact residual evidence case ID.
10. Require verified reproducible residual status.
11. Require assessed residual pattern status.
12. Require assessed shared-dependence status.
13. Require cleared measurement and selection audits.
14. Validate residual formula and baseline model references.
15. Validate residual feature, common-dependence, measurement and selection report references.
16. Validate raw forecast, observation and domain-context reference lists.
17. Validate residual record list and unique IDs.
18. Validate each residual source observation belongs to intake.
19. Validate each residual variable and unit against intake dimensions.
20. Validate time key/order and finite residual values.
21. Validate formula reference consistency for every residual record.
22. Validate per-record evidence references.
23. Require residual coverage for every intake dimension.
24. Canonicalize residual records and verify residual-set digest.
25. Validate candidate registry and unique candidate IDs.
26. Validate candidate type and representation kind.
27. Validate candidate domain basis, derivation trace and evidence.
28. Validate candidate target variable set.
29. Validate influence-path coverage for every target.
30. Validate candidate assumptions and their evidence.
31. Validate falsifiable implications and observable outcome references.
32. Normalize candidate registry deterministically.
33. Validate common comparison protocol and preregistration.
34. Validate frozen, unused and sealed holdout controls.
35. Validate explicit no-latent baseline model.
36. Validate candidate model identity, candidate bindings and model contracts.
37. Enforce same target, variables, preprocessing, loss, model class and residual set.
38. Validate criterion-specific scoring assumptions and parameters.
39. Emit proposal-only preflight packet and specialist review routes.
40. Canonicalize output and compute deterministic SHA-256 digest.

## 7. Forty invariants

1. AL-271 parent format is exact.
2. AL-271 parent algorithm identity is exact.
3. Parent intake digest is recomputed.
4. Only the exact requested intake case is considered.
5. Blocked intake cases cannot enter AL-122 preflight.
6. Parent coverage gap is not promoted to a latent-factor finding.
7. Residual evidence belongs to the exact intake case.
8. Residuals are declared reproducible before candidate preflight.
9. Residual-pattern assessment is explicit.
10. Shared-dependence assessment is explicit.
11. Measurement audit is explicitly cleared.
12. Selection audit is explicitly cleared.
13. Residual formula reference is mandatory.
14. Baseline model ID/version is preserved.
15. Noise baseline reference is mandatory.
16. Raw forecast and observation provenance is mandatory.
17. Residual IDs are unique.
18. Every residual maps to an intake observation.
19. Residual variable identity matches intake.
20. Residual unit matches intake exactly.
21. Residual time ordering is explicit and finite.
22. Residual values are finite.
23. Residual formula is consistent across records.
24. Every intake dimension has residual coverage.
25. Residual digest is recomputed.
26. Candidate IDs are unique.
27. Candidate type and representation kind are explicit.
28. Mathematical factor and real-world entity claims remain distinct.
29. Candidate domain basis and derivation trace are mandatory.
30. Every target variable has an explicit proposed influence path.
31. Every candidate has explicit assumptions.
32. Every candidate has at least one falsifiable observable implication.
33. No candidate is automatically admitted as a fact.
34. No-latent baseline is mandatory.
35. Every candidate model uses the same target and observed-variable set.
36. Model class, preprocessing, loss and residual set are common across compared models.
37. MDL encoding/complexity penalty and Bayesian prior/likelihood are explicit when those methods are selected.
38. Holdout is frozen before candidate generation and not used for generation or tuning.
39. The compiler computes no scores, probabilities, rankings or causal conclusions.
40. Identical canonical inputs produce identical preflight digest.

## 8. Forty validation scenarios

1. Accept valid AL-271 intake.
2. Reject invalid parent intake format.
3. Reject tampered intake digest.
4. Reject missing intake case.
5. Reject blocked intake case.
6. Reject altered latent-factor epistemic status.
7. Accept verified residual evidence.
8. Reject non-reproducible residual status.
9. Reject unknown residual-pattern status.
10. Reject absent shared-dependence assessment.
11. Reject uncleared measurement audit.
12. Reject uncleared selection audit.
13. Reject residual evidence for another case.
14. Reject missing residual formula reference.
15. Reject duplicate residual IDs.
16. Reject residual observation outside intake.
17. Reject residual variable outside intake dimensions.
18. Reject residual unit mismatch.
19. Reject missing time order.
20. Reject non-finite time order.
21. Reject non-finite residual value.
22. Reject formula-reference mismatch.
23. Reject missing per-record evidence reference.
24. Reject missing residual dimension coverage.
25. Reject residual-set digest mismatch.
26. Reject empty candidate registry.
27. Reject duplicate candidate IDs.
28. Reject unsupported candidate type.
29. Reject unsupported representation kind.
30. Reject candidate with fewer than two target variables.
31. Reject candidate target outside residual set.
32. Reject missing domain basis or derivation trace.
33. Reject missing assumptions or assumption evidence.
34. Reject missing influence path coverage.
35. Reject missing falsifiable implication.
36. Reject missing no-latent baseline.
37. Reject candidate model with mismatched target/variables/model class/preprocessing/loss.
38. Reject candidate without a model and model with unknown candidate ID.
39. Reject holdout leakage or missing preregistration.
40. Reject missing MDL encoding/penalty, Bayesian prior/likelihood or predictive metric/split specification.

## 9. Validation status

- Focused harness: `AGI_php/tests/al272_latent_candidate_comparison_preflight_compiler.php`.
- 79 assertions authored (39 check assertions + 40 rejection scenarios); NOT RUN.
- PHP lint: NOT RUN.
- EXP-148: NOT_STARTED.
- GitHub Actions/CI: NOT INVOKED.
- No statistical model was fitted.
- No correlation, covariance, likelihood, posterior or MDL score was computed.
- No physical, simulated or external experiment was executed.
- AL-122-07/08 remain the scientific owners; this compiler validates contracts only.
- AL-164 and AL-210 were not executed.
