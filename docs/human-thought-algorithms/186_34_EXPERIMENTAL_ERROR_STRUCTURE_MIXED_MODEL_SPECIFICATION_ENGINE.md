# AL-186.34 — Experimental Error Structure and Mixed Model Specification Engine

**ID:** AL-186.34  
**Version:** 1.0.0  
**Component:** `AGI_php/src/ExperimentalErrorStructureMixedModelSpecificationEngine.php`  
**Parent:** AL-186.33 Split-Plot and Multi-Stage Experimental Design Engine  
**Validation:** EXP-118, T18634-01–T18634-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.34 translates the explicit experimental-unit hierarchy produced by AL-186.33 into an auditable *candidate symbolic statistical model specification*. It records which decisions came from the research design, which were explicitly supplied by a researcher/statistician, which remain unresolved, and which model components are only candidates.

The component is a specification engine, not a statistical fitting engine. It does not estimate parameters, covariance matrices, variance components, degrees of freedom, standard errors, confidence intervals, p-values, treatment effects, power or estimability.

## 2. Research basis

NIST explains that split-plot designs contain multiple experimental-unit sizes and therefore multiple error terms; treating the experiment as if it had only one error term can produce misleading conclusions. The unit hierarchy and restricted randomization must be retained in the analysis representation:
- NIST/SEMATECH, nested variation and restricted randomization: https://www.itl.nist.gov/div898/handbook/pri/section5/pri55.htm
- Penn State STAT 502, random effects and mixed models: https://online.stat.psu.edu/stat502/Lesson06
- Penn State STAT 502, split-plot designs and expected mean squares: https://online.stat.psu.edu/stat502/Lesson08
- SAS/STAT, split-plot mixed-model example: https://support.sas.com/documentation/cdl/en/statug/68162/HTML/default/statug_mixed_examples01.htm
- Idaho AgStats, split-plot mixed-model guide: https://idahoagstats.github.io/mixed-models-in-R/chapters/split-plot-design.html

The methodological distinction is essential:
- A fixed treatment factor represents deliberately selected levels where inference is limited to those levels.
- A random factor represents levels regarded as sampled from a larger population, with an inference target extending beyond the observed levels.
- Nested experimental-unit structure is a property of the design. It does not, by itself, determine whether a treatment factor is fixed or random.
- A random unit effect and a random treatment factor are different model concepts and must not be conflated.

## 3. API

```php
$engine = new ExperimentalErrorStructureMixedModelSpecificationEngine();
$report = $engine->specify(
    $generatedDesign,
    $response,
    $factorRoles,
    $randomTerms,
    $assumptions,
    $interactions
);
```

The first argument is the complete AL-186.33 report with `status = GENERATED` and a `result` containing `unit_levels`, `all_units`, and `terminal_runs`. The source design is read-only input.

## 4. Response declaration

The response descriptor contains:
- `response_id`: stable response identifier;
- `response_name`: symbolic response variable name; defaults to response_id;
- `measurement_unit_level_id`: unit level at which the response is observed.

The response measurement level is not assumed to be the same as the treatment-application level, nor is it automatically treated as an independent sampling unit. The engine validates that the declared measurement level exists in the design. It does not infer a measurement distribution or likelihood family.

## 5. Factor role declarations

Every factor present in the AL-186.33 design must have exactly one role record:
- `factor_id`;
- `role`: FIXED, RANDOM or UNRESOLVED;
- `inference_scope`: explicit natural-language target population or scope;
- `rationale`: explanation of the decision;
- `decision_source`: researcher/statistician or a controlled external decision record.

The engine never derives FIXED or RANDOM from the unit level, factor name, number of levels or nesting depth. Missing declarations are errors. UNRESOLVED is preserved and produces an incomplete candidate rather than being silently converted into either role.

A factor marked RANDOM is not automatically inserted as a random intercept. Its status is retained and a warning requests an explicit random-effect term, because random treatment-factor effects and random unit effects have different meanings.

## 6. Explicit random unit effects

Each random term must explicitly declare:
- `effect_id`;
- `unit_level_id`;
- `structure`: NESTED or CROSSED;
- `distribution_assumption`;
- `rationale`;
- `declared_by`.

The unit-level reference is validated. The term is rendered symbolically; a nested unit level is annotated with its parent unit-level identifier. The engine does not infer a probability distribution from a unit type or decide whether a random intercept, random slope or covariance term is statistically identifiable.

The `structure` field is preserved as the declared model structure. A future validator must check whether the declared crossed/nested relationship is consistent with the complete design hierarchy and sampling process.

## 7. Interaction declarations

An interaction record contains:
- `interaction_id`;
- `factor_ids`: at least two known factors;
- `model_role`: FIXED, RANDOM or UNRESOLVED;
- `rationale`.

FIXED interactions enter the fixed symbolic expression. RANDOM interactions are retained as explicit random interaction candidates. UNRESOLVED interactions remain outside the resolved formula and cause an incomplete status. This engine does not automatically generate every possible interaction or assume that a main-effect role determines an interaction role.

## 8. Residual covariance assumptions

Supported declaration vocabulary:
- UNSPECIFIED;
- INDEPENDENT;
- AR1;
- COMPOUND_SYMMETRY;
- UNSTRUCTURED;
- SPATIAL;
- OTHER_DECLARED.

A non-UNSPECIFIED structure requires a rationale. The declaration is recorded as a researcher-supplied assumption, not validated as correct. The engine does not estimate or compare covariance structures and does not infer repeated-measures correlation from the number of rows.

## 9. Candidate error strata

For every experimental-unit level in the AL-186.33 design, the engine emits:
- stable candidate stratum identifier `UNIT_LEVEL:<id>`;
- unit level and unit type;
- parent unit-level identifier;
- factors applied at that level;
- `candidate_randomization_unit = true`;
- `error_term_status = CANDIDATE_ONLY`;
- `statistical_validity_confirmed = false`.

This preserves the fact that unit sizes and restricted randomization can imply different error structures. It does not assert that every unit level necessarily contributes a separately estimable variance component. Correct error terms depend on the complete design, replication, restrictions, estimand, model and data.

## 10. Symbolic expression

The engine emits a human-readable symbolic expression, for example:

```text
yield ~ temperature + mixture + (temperature:mixture)
       + RANDOM{batch(batch_block) + sample(batch)}
       + RESIDUAL{UNSPECIFIED}
```

The exact names and terms depend on explicit declarations. This string is a review artifact, not executable R, SAS, Python or SQL syntax. A future backend adapter must map the specification into a target language only after validation and approval.

## 11. Validation and statuses

Input validation covers:
- generated design status and required design arrays;
- unique unit-level IDs and valid unit-level records;
- experimental-unit IDs and parent references;
- response ID and known measurement level;
- factor-role completeness, uniqueness and vocabulary;
- rationale, inference scope and decision source;
- random-effect IDs, unit levels, nesting/crossing declaration, distribution assumption and rationale;
- interaction IDs, factor references, arity, role and rationale;
- residual covariance vocabulary and rationale;
- JSON serializability and canonical fingerprinting.

Statuses:
- INVALID_INPUT — malformed design or declarations;
- CANDIDATE_READY_FOR_REVIEW — required role declarations are resolved, but no statistical validation or fitting is implied;
- INCOMPLETE_REQUIRES_ROLE_DECISIONS — one or more factor or interaction roles remain unresolved.

Warnings identify unresolved roles, random treatment factors without explicit random-effect terms, missing random unit effects, unspecified covariance and multi-level designs requiring specialist review.

## 12. Provenance and reproducibility

The output preserves:
- source design identifier;
- full response declaration;
- fixed, random and unresolved factor identifiers;
- explicit random unit terms;
- interaction declarations;
- candidate error strata;
- covariance assumptions and rationale;
- symbolic formula;
- terminal run count;
- fingerprint of the full experimental-unit hierarchy;
- canonical specification fingerprint.

Canonical JSON recursively sorts associative keys, preserves list order, preserves scalar types using `JSON_PRESERVE_ZERO_FRACTION`, and throws on invalid JSON values. SHA-256 fingerprints establish identity of the serialized specification, not authenticity, authorship, scientific truth or model validity.

## 13. Explicit non-capabilities

AL-186.34 does not:
- fit linear, generalized linear or nonlinear mixed models;
- estimate fixed or random effects;
- estimate variance components or residual covariance;
- calculate degrees of freedom or expected mean squares;
- compute standard errors, confidence intervals, p-values or effect sizes;
- test estimability, rank, aliasing or confounding;
- infer fixed/random status from nesting or factor names;
- infer a random-effects distribution;
- decide an appropriate likelihood family or link function;
- infer repeated-measures, temporal, spatial or residual covariance;
- choose a model by AIC, BIC, likelihood ratio or cross-validation;
- prove assumptions such as normality, homoscedasticity or independence;
- infer that candidate error strata are statistically estimable;
- authorize analysis or experiment execution.

## 14. Integration

1. AL-186.31 generates factor combinations.
2. AL-186.32 applies explicit block membership and restricted run ordering.
3. AL-186.33 creates nested experimental units and stage-specific randomization structure.
4. AL-186.34 converts the design hierarchy into candidate error strata and a symbolic model specification.
5. Researcher/statistician declares response, inference scope, fixed/random roles, interactions, random unit effects and covariance assumptions.
6. Independent model validator checks design consistency, rank, replication, estimability and assumptions.
7. Human reviewer approves the final model specification.
8. Only a separate future fitting component may execute an approved model.
9. Model inputs, specification fingerprint, software/version, diagnostics, deviations and outputs are archived by AL-186.26.

## 15. Procedures AL18634.01–AL18634.40

01. Require a GENERATED design report. 02. Require unit-level records. 03. Require experimental-unit records. 04. Require terminal runs. 05. Validate unique unit-level identifiers. 06. Validate unique experimental-unit identifiers. 07. Validate parent references. 08. Validate response identifier. 09. Validate response measurement level. 10. Collect factor identifiers from design stages. 11. Require a role declaration for every factor. 12. Reject duplicate role declarations. 13. Validate FIXED/RANDOM/UNRESOLVED vocabulary. 14. Require inference scope. 15. Require role rationale. 16. Require decision source. 17. Preserve unresolved factor roles. 18. Validate random-effect identifier uniqueness. 19. Validate random-effect unit level. 20. Validate NESTED/CROSSED declaration. 21. Require distribution assumption. 22. Require random-effect rationale and declarant. 23. Validate interaction identifiers. 24. Validate interaction factor references. 25. Require interaction arity of at least two. 26. Validate interaction role. 27. Preserve unresolved interactions. 28. Validate residual covariance vocabulary. 29. Require rationale for declared covariance. 30. Generate candidate stratum per unit level. 31. Mark candidate strata unconfirmed. 32. Render fixed terms from explicit FIXED roles. 33. Render random interactions from explicit RANDOM roles. 34. Render explicit random unit terms. 35. Emit symbolic residual declaration. 36. Preserve hierarchy fingerprint. 37. Generate canonical specification fingerprint. 38. Emit warnings for unresolved model decisions. 39. Keep model fitting and authorization false. 40. Emit auditable report and status.

## 16. Invariants INV18634-01–INV18634-40

01. Only a generated AL-186.33 design is accepted. 02. The source design is not mutated. 03. Unit-level IDs are unique. 04. Unit IDs are unique. 05. Parent references resolve. 06. Response ID is explicit. 07. Response measurement level exists. 08. Every design factor has a role declaration. 09. Role declarations are unique per factor. 10. Role vocabulary is closed. 11. Inference scope is retained. 12. Rationale is retained. 13. Decision source is retained. 14. UNRESOLVED is never promoted automatically. 15. Nesting does not determine fixed/random role. 16. Random treatment factor is not equated with random unit effect. 17. Random unit term is explicit. 18. Random unit level exists. 19. Random structure is declared. 20. Distribution assumption is declared. 21. Interaction factors exist. 22. Interaction has at least two factors. 23. Interaction role is explicit. 24. Unresolved interaction remains unresolved. 25. Residual covariance is explicit or UNSPECIFIED. 26. Covariance rationale is retained. 27. Candidate strata preserve unit levels. 28. Candidate strata are not called confirmed error terms. 29. No variance component is estimated. 30. No degrees of freedom are computed. 31. No estimability claim is made. 32. No p-value or standard error is computed. 33. Symbolic formula is not executable backend code. 34. Hierarchy fingerprint covers the complete unit list. 35. Canonical serialization preserves scalar types. 36. Specification fingerprint is deterministic. 37. Warnings preserve unresolved decisions. 38. Model fitting remains false. 39. Analysis authorization remains false. 40. Human statistical review remains required.

## 17. Test scenarios T18634-01–T18634-40

01. Missing design report rejected. 02. Non-GENERATED design rejected. 03. Missing unit-level list rejected. 04. Missing experimental-unit list rejected. 05. Missing terminal runs rejected. 06. Duplicate unit-level ID rejected. 07. Duplicate experimental-unit ID rejected. 08. Unknown unit level on unit rejected. 09. Unknown parent unit rejected. 10. Self-parent unit rejected. 11. Missing response ID rejected. 12. Unknown measurement level rejected. 13. Missing factor role rejected. 14. Duplicate factor role rejected. 15. Unknown factor role rejected. 16. Missing inference scope rejected. 17. Missing rationale rejected. 18. Missing decision source rejected. 19. UNRESOLVED factor yields incomplete status. 20. Nesting alone does not classify a factor. 21. Random factor without explicit random term emits warning. 22. Duplicate random-effect ID rejected. 23. Unknown random-effect unit level rejected. 24. Invalid NESTED/CROSSED declaration rejected. 25. Missing distribution assumption rejected. 26. Missing random-effect rationale rejected. 27. Duplicate interaction ID rejected. 28. Unknown interaction factor rejected. 29. Interaction with fewer than two factors rejected. 30. Missing interaction model role rejected. 31. UNRESOLVED interaction yields incomplete status. 32. Invalid covariance structure rejected. 33. Declared covariance without rationale rejected. 34. Candidate stratum emitted per unit level. 35. Candidate stratum remains unconfirmed. 36. Fixed formula terms use explicit FIXED declarations only. 37. Random terms use explicit declarations only. 38. Hierarchy fingerprint changes when hierarchy changes. 39. Identical canonical specification reproduces fingerprint. 40. Model fitting and analysis authorization remain false.

## 18. Complexity and maturity

Validation and term construction are linear in the number of unit levels, experimental units, factors, random terms and interactions, excluding canonical serialization and hashing, which are linear in serialized payload size. The complete unit hierarchy is included in the fingerprint input.

Acceptance requires manual review of factor-role provenance, random-unit declarations, interaction roles, covariance assumptions, candidate error strata and the symbolic expression against an independently specified statistical analysis plan.

PHP lint, tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.34 remains L1.

**Conclusion:** AL-186.34 creates an explicit bridge between experimental design and statistical model planning. It preserves what is known, exposes what is assumed, and refuses to turn design structure into unsupported statistical certainty.
