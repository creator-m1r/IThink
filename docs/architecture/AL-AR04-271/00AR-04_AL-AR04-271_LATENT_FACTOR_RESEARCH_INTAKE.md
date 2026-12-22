# AL-AR04-271 — Evidence-Gated Latent-Factor Research Intake and Residual-Coverage Cohort Compiler

**Identifier:** AL-AR04-271  
**Pipeline position:** AL-123-07, after AL-270 model-adequacy coverage audit and before AL-122-07/08 candidate generation and model comparison.  
**Implementation:** `AGI_php/src/Analysis/AL123LatentFactorResearchIntakeCompiler.php`.  
**Status:** implementation authored; focused harness NOT RUN; EXP-147 NOT_STARTED.  
**Parents:** AL-270 assessment, original observation/prediction sets, explicit AL-122/AL-130 alternative-explanation audit, frozen holdout and residual-baseline protocol.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 0. Central architectural decision

The repository's AL-241 retrospective audit explicitly corrects an earlier mistaken AL-089 reference: AL-089 owns emergency authority and safe stop, not latent-factor discovery. The actual candidate-generation and model-comparison procedures are AL-122-07/08. AL-164 owns observability-aware dynamic-state reconstruction after candidates and model contracts are supplied; AL-210 owns multi-method construct measurement validity. AL-122 distinguishes latent common causes from measurement artifacts and selection bias, AL-130 for structured discrepancy diagnosis, AL-86 for causal prediction-error decomposition, AL-131 for hypothesis governance, and AL-241 for concept/latent-variable representation.

AL-271 MUST NOT create a second latent-factor discovery algorithm. It implements a missing integration boundary: it validates the AL-270 report against the exact original input sets, compiles co-occurring coverage-gap observations into deterministic research-intake cases, and checks whether the mandatory alternative-explanation and holdout prerequisites are sufficiently documented before routing a case to AL-122-07/08.

AL-271 does not discover a hidden factor. It does not generate a latent-factor hypothesis. It does not calculate covariance, correlation, residual autocorrelation, conditional independence, causal scores, likelihoods or posterior probabilities. It does not assert that co-occurring gaps share a cause.

A case marked `READY_FOR_AL122_REVIEW_ONLY` means only that the intake prerequisites are documented. It is not a scientific finding, candidate approval, experiment authorization or evidence of a latent entity.

## 1. Why the integration stage is necessary

AL-270 identifies an observation whose measured interval is disjoint from every supplied, exact-context, in-scope model prediction interval. That is a finite model-set coverage gap.

A coverage gap is not itself:
- a residual time series;
- a repeated residual pattern;
- a covariance matrix;
- a conditional dependence;
- a latent common cause;
- a physical, biological, social or organizational entity;
- a causal edge;
- a proof that the declared model set is complete or that all declared hypotheses are false.

AL-122-07/08 require richer evidence than an interval coverage report: reproducible observed dependencies, typed variables and provenance, measurement/selection mechanism analysis, candidate domain evidence, competing graph structures, explicit assumptions, model-comparison criteria and independent validation. AL-270 alone does not provide these objects.

AL-271 therefore creates a traceable intake packet without pretending that missing evidence exists.

## 2. Existing algorithm ownership and non-duplication

| Existing competence | Owned responsibility | AL-271 relationship |
|---|---|---|
| AL-041 | Full scientific interpretation, model adequacy and uncertainty | Required parallel reviewer; AL-271 does not replace it |
| AL-086 / `PredictionErrorDiagnosis` | Causal decomposition of prediction error, cause equivalence and diagnostic routing | Receives discrepancy context; AL-271 does not reproduce causal diagnosis |
| AL-089 | Emergency authority and safe stop | Not a latent-factor owner; no AL-271 route |
| AL-090 | Decommissioning, sunset and legacy management | Not a causal-identifiability or latent-factor owner |
| AL-091 | Discriminating observation/intervention planning | Downstream only; AL-271 does not choose or authorize a test |
| AL-122 | Latent common-cause candidate generation (AL-122-07) and model comparison (AL-122-08), plus measurement/selection differentiation | Primary candidate and comparison owner after intake |
| AL-130 / `DiscrepancyDiagnosis` | Measurement/action/regime/model discrepancy families, residual features, equivalence and test planning | Supplies structured diagnosis and alternative-audit evidence |
| AL-131 / `DiscrepancyHypothesisSynthesis` | Hypothesis lifecycle and governance | Governance owner; legacy generation/evaluation heuristics are not invoked |
| AL-241 | Historical concept/latent-variable audit | Not an active independent runtime owner; its retrospective audit corrects AL-089 routing |
| AL-270 | Typed interval model-set coverage audit | Parent input; its coverage gaps are the only cases considered |

### 2.1 Explicit legacy hazard

The current PHP `DiscrepancyHypothesisSynthesis::generateCandidate()` creates a generic placeholder statement (`residual_pattern_X_implies_phenomenon_Y`) with empty variables, relations, predictions and falsification conditions. Its `evaluateCandidate()` uses a simple key-intersection heuristic to set support/falsification statuses. AL-271 MUST NOT invoke either method as a source of scientific hypotheses or evidence.

The legacy implementation remains unchanged by this PR. A later AL-131 remediation must be separately designed, reviewed and tested; AL-271 does not silently patch it or route around governance.

### 2.2 AL-130 equivalence caution

The existing PHP `DiscrepancyDiagnosis::checkIdentifiability()` compares exact equality of affected components and predicted observations. That simple comparison is not a general causal-graph equivalence test. AL-271 does not treat its output as a proof of causal identifiability. The AL-122/AL-090 methods and their declared assumptions remain the proper owners of structural equivalence and partial identification.

## 3. Scientific basis and limits

### 3.1 Latent-variable causal discovery

Ng et al. (2024), *Score-Based Causal Discovery of Latent Variable Causal Models*, PMLR 235, 37531–37552, develop score-based methods and identifiability results under specified structural assumptions. The paper emphasizes that latent causal discovery is difficult and that different assumptions imply different identifiable structures. AL-271 therefore records model assumptions and does not infer a latent causal graph from a coverage gap.

Source: https://proceedings.mlr.press/v235/ng24a.html

### 3.2 Score-based causal discovery with hidden variables

Montagna et al. (2025), *Score matching through the roof: linear, nonlinear, and latent variables causal discovery*, PMLR 275, 552–605, establish conditions for causal inference from score functions in the presence of hidden variables, including conditions for identifying direct causes and equivalence classes. These results are method- and assumption-specific; they do not justify generic score computation on arbitrary IThink records.

Source: https://proceedings.mlr.press/v275/montagna25a.html

### 3.3 Selection bias and latent causal discovery

Dai et al. (2025), *Latent Variable Causal Discovery under Selection Bias*, PMLR 267, 12161–12178, study rank constraints in linear Gaussian models under selection and characterize which information can remain in biased covariance structures. The result supports treating selection as a first-class competing explanation, not a routine preprocessing detail.

Source: https://proceedings.mlr.press/v267/dai25k.html

### 3.4 Review of latent-variable causal inference

Zhu et al. (2024), *Causal Inference with Latent Variables: Recent Advances and Future Prospectives*, survey latent confounders, mediators, exogenous variables and consequences for causal effect estimation, mediation, counterfactual reasoning and causal discovery.

Source: https://arxiv.org/abs/2406.13966

### 3.5 Evidence interpretation boundary

The cited work supports the importance of explicit structural assumptions, identifiability conditions, measurement/selection treatment and equivalence classes. It does not validate AL-271 or IThink as a scientific system. No paper proves that co-occurring AL-270 interval gaps indicate a shared latent factor. All such cases remain research questions.

## 4. Input contract

### 4.1 AL-270 parent assessment

Required:
- `format = ithink.al123-model-adequacy-assessment/1`;
- `algorithm_id = AL-AR04-270`;
- valid 64-character lowercase hexadecimal `assessment_sha256`;
- `assessment_contract.world_assumption = OPEN_WORLD`;
- `input_manifest.observation_count`;
- `input_manifest.model_prediction_count`;
- `input_manifest.observation_set_sha256`;
- `input_manifest.model_prediction_set_sha256`;
- complete `observation_results[]`.

AL-271 recomputes the parent report digest after removing `assessment_sha256`. It independently recomputes both input manifest digests from the exact observation and prediction arrays supplied to AL-271, sorting records by stable IDs before canonical JSON hashing. Counts and hashes must match the AL-270 manifest.

This verifies byte/structure-level continuity of the supplied records. It does not independently verify the scientific authenticity of source instruments, measurements, external providers or the correctness of AL-270's prior execution. A matching SHA-256 digest is an integrity check, not a digital signature or trusted execution attestation. Before production use, an independently authorized AL-270 report verifier must authenticate the report origin and execution record; AL-271 does not claim that responsibility.

### 4.2 Original observation set

Every observation must preserve:
- `observation_id`;
- `candidate_id`;
- `variable_id`, `outcome_id`;
- `unit`, `time_window`;
- non-empty typed `conditions`;
- AL-270 observed interval;
- comparability, measurement, selection and scenario statuses;
- non-empty evidence references.

The exact original array is required to reconstruct grouping context. The AL-270 result alone intentionally does not carry every grouping field.

### 4.3 Original prediction set

The exact original prediction array is required to verify AL-270's model-prediction input digest. AL-271 does not re-interpret or re-fit prediction envelopes.

### 4.4 Alternative-explanation audit

Required audit envelope:
- `audit_id`;
- `audit_version`;
- exactly one record for each mandatory alternative class:
  1. `measurement_artifact`;
  2. `selection_bias`;
  3. `source_dependence`;
  4. `regime_mixture_or_shift`;
  5. `known_functional_form_or_interaction`;
  6. `parameter_mismatch`;
  7. `stochastic_variation_or_multiple_search`.

Each record requires:
- exact `alternative_class`;
- `status`: `ASSESSED_ABSENT`, `ASSESSED_PRESENT`, `UNKNOWN` or `NOT_ASSESSED`;
- `evidence_refs[]`;
- `review_ref` for every `ASSESSED_ABSENT` or `ASSESSED_PRESENT` result.

The references are provenance pointers. AL-271 does not dereference or independently verify the evidence. An authorized AL-122/AL-130 evidence provider or human reviewer must validate the underlying evidence before issuing an assessed status.

A present alternative explanation blocks latent-factor routing pending resolution. An unknown or unassessed alternative blocks readiness. Only when every mandatory alternative is explicitly assessed absent, with evidence and review references, can this gate pass.

### 4.5 Frozen holdout and residual baseline protocol

Required:
- `protocol_id`, `protocol_version`;
- `residual_baseline_status`: `VERIFIED_PREDECLARED`, `NOT_ESTABLISHED` or `UNKNOWN`;
- `holdout_frozen_before_candidate_generation` boolean;
- `candidate_generation_used_holdout` boolean;
- non-empty `holdout_refs[]`.

The AL-122-07/08 candidate-generation and model-comparison stages must not use holdout observations for candidate generation, model selection or threshold tuning. AL-271 checks the declared protocol flags; it cannot prove that the external data pipeline obeyed them. Independent provenance/audit remains necessary.

## 5. Deterministic grouping semantics

Only AL-270 rows with exact status `UNEXPLAINED_BY_ALL_DECLARED_IN_SCOPE_MODELS` enter grouping. Compatible, blocked, outside-applicability, indeterminate and unassessed observations do not become latent-factor intake cases.

Grouping key is exactly:
- `candidate_id`;
- `time_window`;
- canonical typed `conditions`.

Within a group, AL-271 preserves each unique observed dimension:
- `variable_id`;
- `outcome_id`;
- `unit`.

The algorithm does not perform distance-based clustering, correlation, covariance estimation, time-series segmentation, approximate condition matching, unit conversion or cross-window alignment.

Two or more dimensions yield `CO_OCCURRING_MULTI_DIMENSIONAL_COVERAGE_GAP`; one dimension yields `SINGLE_DIMENSION_COVERAGE_GAP`. This is a deterministic record grouping label only. Co-occurrence does not establish covariance, conditional dependence, common cause or a latent variable.

The intake case ID is a deterministic SHA-256-derived identifier over candidate ID, exact time window, exact conditions and sorted observation IDs.

## 6. Readiness state machine

For every group, AL-271 assigns exactly one status:

- `BLOCKED_ALTERNATIVE_EXPLANATION_PRESENT`: at least one mandatory alternative class is assessed present.
- `BLOCKED_INCOMPLETE_ALTERNATIVE_AUDIT`: one or more alternative classes are UNKNOWN or NOT_ASSESSED.
- `BLOCKED_RESIDUAL_BASELINE_NOT_ESTABLISHED`: all alternatives are assessed absent but no verified predeclared residual baseline exists.
- `BLOCKED_HOLDOUT_PROTOCOL_INVALID`: the holdout was not frozen before candidate generation or candidate generation used holdout.
- `READY_FOR_AL122_REVIEW_ONLY`: all mandatory alternative classes are assessed absent with evidence/review references, residual baseline is verified/predeclared, and holdout is frozen and unused.

Readiness is an intake completeness result, not a probability, truth verdict or authorization. If no AL-270 coverage-gap observations exist, output contains zero intake cases; the compiler does not fabricate a case.

## 7. Output contract

The output includes:
- exact parent AL-270 report digest and input manifest digests;
- normalized alternative-audit records and holdout protocol;
- number of unexplained observations and number of intake cases;
- deterministic intake case IDs;
- exact candidate/time-window/conditions grouping keys;
- sorted observation IDs;
- unique observed dimensions with unit and outcome identity;
- all source evidence references;
- alternative audit states and review references;
- readiness/blocking status and reason;
- mandatory AL-122-07/08 next-stage route and AL-130/AL-131/AL-041 parallel review; AL-164 and AL-210 conditional downstream roles;
- explicit epistemic boundaries;
- deterministic output `intake_sha256`.

No input is mutated. No original observation or prediction is rewritten.

## 8. Required downstream AL-122/AL-131/AL-164/AL-210 work

A case marked `READY_FOR_AL122_REVIEW_ONLY` is eligible only for a governed review of the existing AL-122-07/08 procedures. It does not imply that these procedures have run or that their L1 specification is an implemented runtime capability.

### 8.1 AL-122-07 — candidate generation

The responsible process must:
1. reproduce the original observed dependency from source observations;
2. validate measurement provenance and common-source dependencies;
3. reconstruct selection and missingness mechanisms;
4. create competing causal graphs, including no-latent, direct/mediated, latent-common-cause, measurement-artifact, selection and mixed-mechanism alternatives;
5. identify groups of variables with shared unexplained dependence only after defining the dependence measure, data type, sampling unit, temporal alignment and uncertainty treatment;
6. obtain candidate explanations from domain mechanisms, source records and independent evidence rather than inventing semantic labels from residual coincidence;
7. define each candidate's type, temporal position, hypothesized paths, assumptions, evidence and falsifiable observable implications;
8. retain unranked, equivalent and unresolved candidates.

### 8.2 AL-122-08 — comparison

The responsible process must:
1. freeze a common target, data universe and admissible model class;
2. preserve a no-latent baseline;
3. compare alternatives with one or more latent candidates only under explicitly stated assumptions;
4. declare the exact score or criterion, encoding, complexity penalty, prior/regularization and intended interpretation;
5. separate training, model-selection and independent holdout data;
6. evaluate predictive consequences and sensitivity to model class, encoding, priors and regularization;
7. preserve observationally equivalent models and return `UNRESOLVED` where the evidence does not distinguish them;
8. return `MODEL_INADEQUATE` if no candidate meets predeclared adequacy criteria.

No score is automatically a probability that a latent factor exists. No best-fitting model is automatically the true mechanism.

### 8.3 Specialist downstream boundaries

- **AL-130** performs structured discrepancy diagnosis and residual-feature review; it does not by itself establish a latent cause.
- **AL-131** owns hypothesis provenance, contradiction, lifecycle and governed revision. Its legacy placeholder/key-intersection heuristic is not an evidence evaluator.
- **AL-164** may reconstruct a latent dynamic trajectory only after a candidate and explicit observation/transition model contract have been supplied; observability, identifiability and uncertainty remain explicit.
- **AL-210** evaluates whether indicators justify a shared measurement construct, including method effects, construct validity and measurement invariance. It does not infer a physical entity from factor fit.
- **AL-041** retains broad scientific interpretation and model-adequacy responsibility.
- **AL-091/AL-129** own governed planning of discriminating measurements/interventions and experiment lifecycle; AL-271 does not select or authorize them.

AL-271 does not claim that any downstream procedure has executed, passed validation or promoted knowledge.

## 9. Forty implementation procedures

1. Validate AL-270 report format.
2. Validate AL-270 algorithm identity.
3. Validate parent digest syntax.
4. Recompute parent assessment digest.
5. Require OPEN_WORLD parent assumption.
6. Validate observation manifest structure.
7. Validate prediction manifest structure.
8. Validate observation count against supplied records.
9. Validate prediction count against supplied records.
10. Sort observations by stable observation ID.
11. Recompute canonical observation-set digest.
12. Sort predictions by stable prediction ID.
13. Recompute canonical prediction-set digest.
14. Reject any manifest mismatch.
15. Validate alternative-audit envelope identity/version.
16. Validate alternative-audit collection shape.
17. Reject unknown alternative classes.
18. Reject duplicate alternative classes.
19. Validate each alternative status.
20. Require evidence refs for assessed-present/assessed-absent alternatives.
21. Require reviewer reference for assessed alternatives.
22. Require exactly one record for every mandatory alternative class.
23. Normalize alternative audit records deterministically.
24. Validate holdout protocol identity/version.
25. Validate residual baseline status.
26. Validate holdout freeze and non-use flags as booleans.
27. Require holdout provenance references.
28. Index original observations by unique observation ID.
29. Validate parent AL-270 observation result collection.
30. Reject unknown or duplicate parent observation results.
31. Require exact one-to-one coverage between parent results and original observations.
32. Require candidate identity consistency between parent result and original observation.
33. Select only exact unexplained-by-all-in-scope-models statuses.
34. Validate grouping dimensions and non-empty typed conditions.
35. Group by exact candidate ID, time window and canonical conditions.
36. Preserve unique variable/outcome/unit dimensions and all evidence references.
37. Evaluate alternative, baseline and holdout readiness gates.
38. Derive deterministic intake case IDs and sort all collections.
39. Emit mandatory downstream routes and explicit epistemic boundaries.
40. Canonicalize output and compute deterministic SHA-256 digest.

## 10. Forty invariants

1. AL-270 parent format is exact.
2. AL-270 algorithm identity is exact.
3. Parent assessment digest is recomputed.
4. Parent OPEN_WORLD assumption is mandatory.
5. Original observations are supplied unchanged.
6. Original predictions are supplied unchanged.
7. Observation manifest count must match.
8. Prediction manifest count must match.
9. Observation manifest digest must match.
10. Prediction manifest digest must match.
11. Parent observation results have unique IDs.
12. Every parent result maps to one original observation.
13. No original observation is silently dropped.
14. Candidate identity is consistent across parent and original observation.
15. Only AL-270 unexplained statuses enter latent-factor intake.
16. Compatible observations do not become unexplained cases.
17. Blocked observations do not become unexplained cases.
18. Outside-applicability observations do not become unexplained cases.
19. Indeterminate observations do not become unexplained cases.
20. Grouping uses exact candidate identity.
21. Grouping uses exact time-window identity.
22. Grouping uses canonical typed conditions.
23. No fuzzy grouping occurs.
24. No statistical clustering occurs.
25. Co-occurrence is not interpreted as covariance.
26. Co-occurrence is not interpreted as causal dependence.
27. All seven alternative explanation families are mandatory.
28. Assessed alternatives require evidence references.
29. Assessed alternatives require review references.
30. UNKNOWN is never converted to absent.
31. NOT_ASSESSED is never converted to absent.
32. A present alternative blocks latent-factor readiness.
33. A verified predeclared residual baseline is required for readiness.
34. Holdout must be frozen before candidate generation.
35. Holdout must not be used for candidate generation.
36. Readiness does not mean latent-factor discovery.
37. No latent variable entity or causal edge is created.
38. No experiment is selected or authorized.
39. No active model is mutated and no knowledge is promoted.
40. Identical canonical inputs produce identical intake digest.

## 11. Forty validation scenarios

1. Accept valid AL-270 parent assessment.
2. Reject invalid parent format.
3. Reject invalid parent algorithm identity.
4. Reject tampered parent assessment digest.
5. Reject closed-world parent assumption.
6. Accept exact observation manifest digest.
7. Reject tampered observation manifest digest.
8. Accept exact prediction manifest digest.
9. Reject tampered prediction manifest digest.
10. Reject observation count mismatch.
11. Reject prediction count mismatch.
12. Reject malformed alternative audit envelope.
13. Reject missing alternative audit class.
14. Reject unknown alternative audit class.
15. Reject duplicate alternative audit class.
16. Reject invalid alternative status.
17. Reject assessed alternative without evidence refs.
18. Reject assessed alternative without review ref.
19. Preserve UNKNOWN alternative as blocking.
20. Preserve NOT_ASSESSED alternative as blocking.
21. Block when measurement artifact is assessed present.
22. Block when selection bias is assessed present.
23. Block when source dependence is assessed present.
24. Block when regime shift is assessed present.
25. Block when known functional-form/interactions remain present.
26. Block when parameter mismatch remains present.
27. Block when stochastic/multiple-search alternative remains present.
28. Reject malformed holdout protocol.
29. Reject missing residual baseline status.
30. Block readiness when residual baseline is not established.
31. Reject missing holdout references.
32. Block when holdout was not frozen before candidate generation.
33. Block when holdout was used for candidate generation.
34. Reject duplicate original observation IDs.
35. Reject duplicate/unknown parent result IDs or incomplete result coverage.
36. Reject parent/original candidate identity mismatch.
37. Include only unexplained-by-all-in-scope-model observations.
38. Group exact context and preserve all observed dimensions and evidence refs.
39. Keep different contexts/time windows in separate intake cases.
40. Verify deterministic digest and all no-discovery/no-causal/no-authorization/no-promotion boundaries.

## 12. Validation status

- Focused harness: `AGI_php/tests/al271_latent_factor_research_intake_compiler.php`.
- 51 assertions authored (31 direct checks + 20 rejection scenarios); NOT RUN.
- PHP lint: NOT RUN.
- EXP-147: NOT_STARTED.
- GitHub Actions/CI: NOT INVOKED.
- No physical, simulated or external experiment was executed.
- AL-122 candidate generation/model comparison, AL-130 diagnosis, AL-164 state estimation and AL-210 measurement validation were not executed by this compiler.
