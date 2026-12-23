# AL-186.35 — Independent Mixed-Model Structure Validator

**ID:** AL-186.35  
**Version:** 1.0.0  
**Component:** `AGI_php/src/IndependentMixedModelStructureValidator.php`  
**Parent:** AL-186.34 Experimental Error Structure and Mixed Model Specification Engine  
**Validation:** EXP-118, T18635-01–T18635-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose and independence boundary

AL-186.35 independently checks an AL-186.34 candidate model specification against the original generated AL-186.33 design and, where supplied, the original declarations used to construct the model candidate.

It is a structural auditor. It does not trust the model generator's status as proof of correctness. It re-reads design unit levels, experimental units, parent links, terminal runs, factor declarations, candidate strata, hierarchy fingerprints, and model safety flags.

The validator is an independent implementation and separate execution step, but it is not an independent scientific replication if it receives the same erroneous source data and declarations. Its report must retain the exact source design and specification fingerprints so that a later archive/reviewer can establish what was checked.

Three distinct outcomes are mandatory:
- **ERROR** — a structural contradiction, invalid reference, identity mismatch, or unsupported claim was found.
- **WARNING** — a potential concern exists but cannot be decided from available structure alone.
- **INFO** — a necessary declaration or evidence source was not supplied; validation is incomplete.

No finding is silently converted into a numeric confidence score.

## 2. Research basis

Mixed-model design and covariance structures have identifiability conditions that cannot be reduced to counting rows or random effects. Wang (2013) develops identifiability conditions for linear mixed-effects models using covariance structures and design matrices; Wang (2016) studies identifiability of covariance parameters and notes that non-identifiable specifications may not produce an obvious software error. The validator therefore treats structural checks as necessary review evidence, not proof of statistical identifiability.

Rank deficiency can arise from duplicated predictors, exact linear dependencies, and missing treatment combinations. Numerical rank checks also require an explicit tolerance, and numerical rank should not be confused with exact symbolic rank.

A fitted mixed model can also be singular when one or more dimensions of an estimated random-effect covariance matrix are on the boundary. This is a fitted-model diagnostic and cannot be established from a pre-fit design specification alone.

Research and technical references:
- Wang, W. (2013), *Identifiability of linear mixed effects models*, Electronic Journal of Statistics 7, 244–263: https://doi.org/10.1214/13-EJS770
- Wang, W. (2016), *Identifiability of covariance parameters in linear mixed effects models*, Linear Algebra and its Applications 506, 603–613: https://doi.org/10.1016/j.laa.2016.06.022
- Amestoy et al. (2023), *Identifiability of the random effects’ covariance matrix of the linear mixed model*: https://doi.org/10.1080/03610926.2023.2272003
- MixedModels.jl, rank deficiency in mixed-effects models: https://juliastats.org/MixedModels.jl/v4.22/rankdeficiency/
- lme4, `isSingular` documentation: https://lme4.github.io/lme4/reference/isSingular.html
- Correct specification of design matrices in linear mixed effects models: https://doi.org/10.1007/s11749-022-00830-1

## 3. API

```php
$validator = new IndependentMixedModelStructureValidator();
$report = $validator->validate(
    $generatedDesignReport,
    $mixedModelSpecificationReport,
    $originalSourceDeclarations
);
```

`sourceDeclarations` is a provenance bundle containing the original `factor_roles`, `random_terms`, and `interactions` supplied to AL-186.34. It is not reconstructed from the model formula. If a declaration bundle is absent, the validator records INFO findings and cannot claim a complete declaration-by-declaration comparison.

## 4. Input requirements

### 4.1 Generated design

The design report must have `status = GENERATED` and contain:
- `result.design_id`;
- `result.unit_levels`;
- `result.all_units`;
- `result.terminal_runs`;
- `result.randomization`.

The validator checks unit-level identity, ordered parent-level references, experimental-unit identity, parent existence, parent-level order, parent cycles, terminal-run identity, terminal unit membership, and parent consistency.

### 4.2 Candidate model

The model report must have status `CANDIDATE_READY_FOR_REVIEW` or `INCOMPLETE_REQUIRES_ROLE_DECISIONS` and include `result.model_specification`.

The validator checks:
- design ID and terminal-run count;
- full unit-hierarchy fingerprint;
- fixed, random and unresolved factor lists;
- candidate error strata;
- random-effect and interaction declarations;
- candidate/not-fitted and no-authorization flags;
- specification fingerprint.

### 4.3 Original declarations

When supplied, source declarations are checked against the design and candidate:
- each factor role references a known design factor;
- factor role IDs are unique and complete;
- FIXED/RANDOM/UNRESOLVED membership agrees with model role lists;
- inference scope, rationale and decision source are present;
- random effect unit levels and NESTED/CROSSED structures are valid;
- random-term records match the original declarations;
- interaction factor references exist and interaction records match exactly.

AL-186.34 does not currently embed every original factor-role provenance field in its model payload. Therefore the validator requires the original declarations to be supplied separately and emits an explicit provenance warning when role evidence fields are missing. It does not claim that a model fingerprint authenticates the person who made a decision.

## 5. Structural audit algorithms

### 5.1 Unit-level graph

Build a map from unit-level ID to record and position. Verify unique IDs, root parent absence, and that each non-root parent level exists earlier in the declared sequence. A parent-level order violation is an ERROR.

### 5.2 Experimental-unit graph

Build a unique map from unit ID to unit record. Verify every unit level, parent reference and parent-level ordering. Walk parent pointers from each unit while maintaining a visited set. A repeated node is a cycle and is reported as an ERROR. A self-parent is separately reported.

This is a graph integrity check. It does not assert that every possible scientific dependence is represented in the source hierarchy.

### 5.3 Terminal run correspondence

Each terminal run must have a unique run ID and point to a known terminal-level unit exactly once. Its parent ID must equal the parent recorded on that unit. Every terminal-level unit must appear in the terminal-run list; non-terminal units must not be presented as terminal runs.

### 5.4 Fingerprint verification

Recompute the unit hierarchy fingerprint from the complete `all_units` list using canonical JSON and SHA-256. Compare it with the fingerprint embedded in the candidate.

Recompute the candidate specification fingerprint after removing its fingerprint field. Canonicalization recursively sorts associative keys, preserves list order, preserves scalar types with `JSON_PRESERVE_ZERO_FRACTION`, and throws on invalid JSON values.

Fingerprints prove only that the checked serialized content matches the declared digest. They do not prove source authenticity, authorship, completeness, measurement truth or scientific validity.

### 5.5 Candidate error strata

There must be exactly one candidate stratum for each declared unit level, with no duplicate or unknown level IDs. Every stratum must retain `error_term_status = CANDIDATE_ONLY` and `statistical_validity_confirmed = false`. Any claim that a candidate stratum is a confirmed statistical error term is an ERROR.

### 5.6 Factor-role comparison

When original declarations are supplied, independently derive the expected FIXED, RANDOM and UNRESOLVED factor ID sets from those declarations. Compare them with the model's three role lists after deterministic set ordering. Missing, extra, duplicated or contradictory assignments are errors.

The validator does not infer a role from a factor's nesting level. It does not determine the correct inferential population; that rationale remains a researcher/statistician decision.

### 5.7 Random effects and interactions

Validate random-effect unit-level references and NESTED/CROSSED vocabulary. Compare the model's stored random-term records to the supplied source declarations using canonical serialization.

Validate interaction records and known factor references, then compare the candidate's stored interaction records to the original records. A mismatch is an ERROR. A declared crossed effect is not proven scientifically crossed merely because the word CROSSED appears in a record; a future design-matrix validator must examine the actual incidence structure.

## 6. Finding model and status semantics

Each finding contains:
- `severity`: ERROR, WARNING or INFO;
- `code`: stable machine-readable finding code;
- `path`: location of the affected input.

Report statuses:
- `INVALID_INPUT` — required top-level design or candidate envelope is absent or invalid;
- `INCONSISTENT` — one or more ERROR findings exist;
- `INCOMPLETE_EVIDENCE` — no ERROR was found, but one or more INFO findings indicate missing declarations;
- `STRUCTURALLY_CONSISTENT_FOR_REVIEW` — no ERROR or INFO finding was found. Warnings may still exist.

A structurally consistent report is not a statistical approval. The result always includes:
- `structural_consistency_established` — whether no structural ERROR was found;
- `statistical_identifiability_proven = false`;
- `model_fit_performed = false`;
- `scientific_validity_established = false`;
- `analysis_authorized = false`;
- `human_statistical_review_required = true`.

## 7. What this validator can and cannot detect

It can detect malformed unit hierarchies, dangling parents, parent cycles, invalid terminal-run mappings, design/specification identity mismatch, stale or altered fingerprints, missing/duplicated candidate strata, invalid factor role membership, and disagreement between original declarations and the candidate.

It can emit warnings or missing-evidence findings for absent randomization metadata and absent declaration provenance.

It does not build the fixed-effect matrix X or random-effect matrix Z. It does not calculate symbolic or numerical matrix rank, covariance-parameter identifiability, estimability, aliasing, degrees of freedom, or the number of independent experimental replicates. It does not fit a model, inspect residuals, estimate variance components, detect a fitted singular covariance matrix, test convergence, or validate distributional assumptions.

A future matrix-based validator must receive an explicit observation-level data table, coding/contrast rules, fixed and random design matrices, covariance parameterization, numerical tolerance policy, and target estimands. It must distinguish exact algebraic dependencies from tolerance-dependent numerical rank. A fitted-model diagnostic must be a separate later component because singularity and convergence are properties of a fitted model, not merely its proposed formula.

## 8. Safety and governance

The validator never edits the design or model specification. It never silently removes factors, random terms, interactions or covariance assumptions. It never automatically simplifies a model to make the report pass. It never authorizes model fitting or experiment execution.

All findings must be retained, including findings that are later resolved. Resolution belongs in a separate review record with actor, timestamp source, rationale, evidence reference and superseding decision. The original validator report remains immutable in the research archive.

## 9. Integration

1. AL-186.31 generates factor combinations.
2. AL-186.32 applies blocks and constrained run ordering.
3. AL-186.33 creates multi-stage experimental units.
4. AL-186.34 generates the symbolic model candidate.
5. AL-186.35 independently checks the candidate against the design and original declarations.
6. A future design-matrix validator constructs and checks X/Z matrices, rank, aliasing and covariance-parameter identifiability.
7. A human statistician reviews the model, estimand and assumptions.
8. A separate fitting component executes only an approved model.
9. Fitted-model diagnostics examine convergence, singularity, residual structure and sensitivity.
10. AL-186.26 archives the complete source, declarations, reports, model fit and diagnostics.

## 10. Procedures AL18635.01–AL18635.40

01. Require generated design report. 02. Require candidate model report. 03. Require unit-level list. 04. Require experimental-unit list. 05. Require terminal-run list. 06. Validate unique unit-level IDs. 07. Validate root parent absence. 08. Validate parent-level ordering. 09. Validate unique experimental-unit IDs. 10. Validate unit-level references. 11. Validate parent-unit references. 12. Detect self-parent. 13. Detect parent cycles. 14. Validate terminal-run IDs. 15. Validate terminal-unit references. 16. Validate terminal-parent correspondence. 17. Require every terminal unit in run list. 18. Reject nonterminal units in run list. 19. Recompute hierarchy fingerprint. 20. Compare design identifiers. 21. Compare terminal-run count. 22. Require candidate error strata. 23. Reject duplicate candidate strata. 24. Reject unknown stratum levels. 25. Require one candidate stratum per level. 26. Preserve unconfirmed stratum status. 27. Validate model factor-role lists. 28. Compare supplied factor-role declarations. 29. Require provenance fields on source roles. 30. Validate random-term unit-level references. 31. Validate nested/crossed vocabulary. 32. Compare random-term declarations. 33. Validate interaction factor references. 34. Compare interaction declarations. 35. Validate randomization metadata. 36. Require candidate/not-fitted flag. 37. Reject automatic role inference claim. 38. Reject unimplemented estimation/authorization claims. 39. Recompute specification fingerprint. 40. Emit severity-separated, non-authorizing report.

## 11. Invariants INV18635-01–INV18635-40

01. Only generated design envelopes are checked. 02. Only candidate model envelopes are checked. 03. Source design remains immutable. 04. Model candidate remains immutable. 05. Unit-level IDs are unique. 06. Root level has no parent. 07. Parent levels precede child levels. 08. Unit IDs are unique. 09. Every unit references a known level. 10. Every non-root unit parent exists. 11. No unit is its own parent. 12. Parent graph is acyclic. 13. Terminal run IDs are unique. 14. Terminal unit IDs are unique in run list. 15. Every terminal unit exists. 16. Run parent matches terminal unit parent. 17. Every terminal-level unit is represented. 18. No nonterminal unit is a terminal run. 19. Hierarchy fingerprint is recomputed. 20. Design identity is compared. 21. Run count is compared. 22. Candidate strata are required. 23. Candidate strata are unique by level. 24. Candidate strata reference known levels. 25. Every level has a stratum. 26. Candidate strata remain unconfirmed. 27. Factor role lists retain list shape. 28. Source roles are checked when provided. 29. Role provenance omissions remain visible. 30. Random-effect levels must exist. 31. Random structure vocabulary is closed. 32. Random declarations are compared exactly. 33. Interaction factors must exist. 34. Interaction declarations are compared exactly. 35. Randomization limitations remain visible. 36. Candidate remains explicitly unfitted. 37. Nesting does not determine factor role. 38. No statistical estimates are invented. 39. Fingerprint mismatch is an error. 40. Validation never authorizes analysis.

## 12. Test scenarios T18635-01–T18635-40

01. Missing generated design rejected. 02. Invalid design status rejected. 03. Missing model candidate rejected. 04. Missing unit-level list rejected. 05. Missing unit list rejected. 06. Duplicate unit-level ID detected. 07. Root with parent detected. 08. Child whose parent level is missing or later detected. 09. Duplicate unit ID detected. 10. Unknown unit level detected. 11. Unknown parent unit detected. 12. Self-parent detected. 13. Multi-node parent cycle detected. 14. Duplicate terminal-run ID detected. 15. Unknown terminal unit detected. 16. Terminal parent mismatch detected. 17. Missing terminal unit in run list detected. 18. Nonterminal unit listed as terminal run detected. 19. Altered hierarchy fingerprint detected. 20. Design ID mismatch detected. 21. Terminal-run count mismatch detected. 22. Missing candidate strata detected. 23. Duplicate candidate stratum detected. 24. Unknown candidate stratum level detected. 25. Missing level stratum detected. 26. Candidate stratum claiming confirmed validity detected. 27. Malformed factor-role list detected. 28. Factor-role declarations compared with model role lists. 29. Missing inference scope/rationale/source produces warning. 30. Unknown random-effect unit level detected. 31. Invalid nested/crossed vocabulary detected. 32. Random-term declaration mismatch detected. 33. Unknown interaction factor detected. 34. Interaction declaration mismatch detected. 35. Missing randomization metadata produces warning. 36. Missing candidate/not-fitted flag detected. 37. Automatic role inference claim detected. 38. Claims of estimation or authorization detected. 39. Altered model fingerprint detected. 40. Report never proves identifiability or authorizes analysis.

## 13. Complexity and maturity

The graph integrity checks are O(U × H) in the current parent-walk implementation, where U is the number of experimental units and H is hierarchy depth; maps and list comparisons are linear or O(n log n) where sorting is used. Canonical serialization and SHA-256 are linear in serialized payload size. A future optimized graph pass may use tri-color DFS to achieve O(U + E), but must preserve full cycle witnesses and finding paths.

Acceptance requires manual review of source-declaration provenance, hierarchy correspondence, candidate strata, and all ERROR/WARNING/INFO findings. No result from this component is a substitute for matrix construction, a statistical proof, or a qualified statistical review.

PHP lint, runtime tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.35 remains L1.

**Conclusion:** AL-186.35 makes model review adversarial and traceable: it compares the proposed model with its originating experiment, exposes missing evidence, and explicitly refuses to equate structural consistency with statistical identifiability or scientific truth.
