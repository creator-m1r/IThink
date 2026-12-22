# AL-186.31 — Automated Experimental Design Generator

**ID:** AL-186.31  
**Version:** 1.0.0  
**Component:** `AGI_php/src/AutomatedExperimentalDesignGenerator.php`  
**Parent:** AL-186.30 Experimental Design and Active Investigation Planner  
**Validation:** EXP-118, T18631-01–T18631-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.31 generates explicit candidate treatment matrices from a declared factor model. It provides two bounded design families:

1. Full factorial designs for factors with two or more explicitly listed levels.
2. Regular two-level fractional factorial designs constructed from caller-supplied factor generators.

It supports replicated treatment combinations and an optional deterministic run-order permutation. It calculates the defining relation, design resolution and signed alias classes for main effects and two-factor interactions.

The component is a design-matrix generator, not an autonomous laboratory operator. It does not execute experiments, authorize equipment, infer safe operating limits, fit response models, estimate statistical power, or assert that a generated design is adequate for every scientific objective.

## 2. Research basis

The NIST/SEMATECH Engineering Statistics Handbook describes full factorial designs, fractional factorial designs, defining relations, aliasing/confounding, design resolution, replication, randomization and foldover augmentation.

Key methodological facts incorporated:
- A fractional factorial design economizes on runs by selecting a fraction of the full treatment combinations, but introduces aliasing.
- The defining relation determines the alias structure.
- Resolution describes the shortest word in the defining relation and helps characterize which effects are confounded.
- Resolution III designs are commonly used for screening; higher resolutions are needed when the objective includes clearer estimation of interactions.
- Randomization concerns run order and is distinct from the treatment matrix itself.
- Replication means repeating a treatment combination and can support estimation of experimental error.
- Foldover designs can break selected alias patterns or improve resolution, but require additional runs and a separate augmentation procedure.

Sources:
- NIST/SEMATECH, fractional factorial designs: https://itl.nist.gov/div898/handbook/pri/section3/pri3325.htm
- NIST/SEMATECH, confounding and aliasing: https://www.itl.nist.gov/div898/handbook/pri/section3/pri3343.htm
- NIST/SEMATECH, fractional design specification and resolution: https://www.itl.nist.gov/div898/handbook/pri/section3/pri3344.htm
- NIST/SEMATECH, use of fractional designs: https://www.itl.nist.gov/div898/handbook/pri/section3/pri3345.htm
- NIST/SEMATECH, randomization, replication and resolution glossary: https://itl.nist.gov/div898/handbook/pri/section7/pri7.htm
- NIST/SEMATECH, improving resolution by foldover: https://itl.nist.gov/div898/handbook/pri/section3/pri338.htm

These sources establish design principles, not universal suitability thresholds. The generator exposes the structure and limitations so that a researcher can judge suitability for the actual question.

## 3. API

```php
$generator = new AutomatedExperimentalDesignGenerator();
$report = $generator->generate($factors, $options);
```

The report is deterministic for identical canonical inputs. It uses canonical JSON with recursively sorted associative keys, preserved list order, Unicode/slash preservation and `JSON_PRESERVE_ZERO_FRACTION`.

## 4. Factor model

Each factor is an associative record:
- `factor_id`: stable, unique, non-empty identifier;
- `levels`: ordered list containing at least two scalar levels.

Level order is semantically meaningful and is preserved in the generated matrix. For regular two-level fractional designs, the first declared level is coded as -1 and the second as +1. The original caller values, not the coded values, are emitted in the run matrix.

The first version rejects booleans, null, compound values, non-finite floating-point levels and empty strings. Physical units, calibration, tolerance, factor role, controllability and safety bounds must be recorded in the upstream research model; this component does not infer them.

## 5. Supported design types

### 5.1 FULL_FACTORIAL

Generates the Cartesian product of all declared factor levels.

For factors with level counts (L_1, L_2, ldots, L_k), the base run count is:

[
N = prod_{i=1}^{k} L_i
]

The generator checks the configured `max_runs` limit before materializing the full matrix and checks again after replication.

A full factorial treatment matrix contains every declared combination. This does not imply that the experiment is safe, randomized, replicated sufficiently, or statistically adequate.

### 5.2 FRACTIONAL_FACTORIAL

Supports regular two-level fractional factorial designs only. Every factor must have exactly two declared levels.

The caller supplies `fractional_generators` as a map from generated factor ID to:
- `factors`: non-empty list of already-independent base factor IDs;
- `sign`: +1 or -1.

A generated factor column is formed by multiplying the coded -1/+1 columns of its source factors and applying the declared sign. A generated factor cannot be used as a source for another generator in this version. This deliberately rejects generator chains and cycles instead of silently accepting ambiguous or unreviewed dependencies.

If there are (k) total factors and (p) generated factor columns, the regular fraction has (2^{k-p}) base runs, provided the independent base-factor set and generators are valid.

The generator requires at least one explicit generator for a fractional design. It does not select a fraction or generator assignment automatically.

## 6. Defining relation and signed alias structure

For each supplied generator, the component constructs the corresponding defining word and combines defining words by symmetric difference of factor sets. The sign of each word is multiplied through the closure.

The result includes:
- complete defining relation, including signs;
- design resolution, defined as the minimum number of factors in a non-identity defining word;
- alias classes for each main effect and each two-factor interaction.

Sign is retained because discarding it would lose the distinction between positive and negative alias relationships. Alias classes are structural relationships implied by the chosen regular fraction; they are not empirical findings about effect magnitude.

For a full factorial design, the defining relation contains only identity and resolution is reported as `INFINITY`. For a fractional design, the resolution is an integer.

The alias report is limited to main effects and two-factor interactions in this version. Higher-order effect classes are not silently claimed to have been fully analyzed.

## 7. Replication

`replicates` is a positive integer, default 1. Each treatment combination is emitted once per replicate index. The resulting total run count is:

[
N_{total} = N_{base} 	imes R
]

The run record preserves the treatment combination and replicate index. Replication does not create new factor levels and does not guarantee independent experimental units. The physical meaning of a replicate must be specified in the experiment protocol.

## 8. Deterministic run-order permutation

If `randomization_seed` is supplied, run records are sorted by SHA-256 of the seed concatenated with canonical JSON for the treatment/replicate record. This yields a deterministic, reproducible permutation for identical inputs.

This is a reproducible pseudo-random ordering mechanism, not a cryptographically random generator and not a substitute for a validated randomization protocol where statistical or regulatory requirements prescribe one. The report states the algorithm, seed and `cryptographically_random = false`.

If no seed is supplied, generated run order remains the deterministic construction order and the report marks randomization as not applied.

The seed is part of the output and should be retained in the immutable experiment archive. A later protocol may choose a stronger PRNG, but it must version the algorithm and preserve backward replay.

## 9. Blocking and other unsupported design families

Blocking is explicitly reported as not implemented. A valid block model requires a declared nuisance/blocking factor, rules for allocating treatment combinations, block-size constraints, and checks for estimability/confounding. Arbitrarily chunking the run list would not constitute a scientifically valid block design, so this version refuses to imply that it has created one.

Not implemented in AL-186.31:
- randomized complete block and Latin-square designs;
- split-plot and repeated-measures designs;
- response-surface and central-composite designs;
- Plackett–Burman and other non-regular screening designs;
- mixed-level fractional factorial designs;
- foldover augmentation;
- constrained optimal designs;
- sequential/adaptive designs;
- automatic factor-range selection;
- automatic safety-envelope validation;
- automatic power or sample-size calculation.

These are future components, each requiring an explicit mathematical model and validation plan.

## 10. Run limits and safety boundary

`max_runs` defaults to 10,000 and must be a positive integer. The generator checks the base Cartesian product incrementally and checks the final replicated run count before building the final run schedule.

The generator does not evaluate whether a factor combination is physically safe. The caller must provide only approved factor levels and constraints, and the resulting plan must pass domain-specific review before execution.

Output always states:
- `execution_authorized = false`;
- `human_approval_required = true`;
- `statistical_power_estimated = false`;
- `response_model_fitted = false`.

A generated matrix is a proposal, not an instruction to operate equipment.

## 11. Output schema

A successful report has status `GENERATED` and includes:
- stable deterministic design ID;
- design type;
- factor order;
- base and total run counts;
- replicate count;
- complete ordered run records;
- matrix column names and row values;
- fractional generators;
- signed defining relation;
- main/two-factor alias classes;
- design resolution;
- randomization metadata;
- explicit blocking status;
- execution and statistical non-claims.

Invalid input returns structured issues with a code and path. A run-limit violation returns `RUN_LIMIT_EXCEEDED` and does not materialize an oversized matrix.

## 12. Integration with AL-186.30

The integration adapter should transform a generated matrix into an AL-186.30 candidate design:
- `design_id` from the generated design;
- `design_type` from the generated design family;
- `run_count` from `total_run_count`;
- factors, levels and controls from the source experiment definition;
- resource and cost/time estimates from separate verified planning sources;
- predictions per hypothesis from an explicit scientific model or researcher input;
- safety review status from a separate human review record.

The generator does not invent the estimates or hypothesis predictions required by AL-186.30. Missing information must remain missing and block eligibility where the planner requires it.

## 13. Reproducibility and immutable archive

Before an experiment is run, the approved design proposal should be archived using AL-186.26. The archive should include:
- exact factor definition and level order;
- generator options and signs;
- complete generated matrix;
- defining relation and alias classes;
- randomization algorithm and seed;
- generator version and source revision;
- reviewer decision and safety assessment;
- later protocol deviations and raw observations.

A regenerated design must be compared with the archived design using exact canonical fingerprints. A change in level order, generator sign, replicate count, randomization seed or algorithm version is a design change, not a cosmetic edit.

## 14. Error handling

Structured validation rejects:
- empty or malformed factor list;
- duplicate or missing factor IDs;
- invalid factor levels;
- unsupported design type;
- invalid replicate count or run limit;
- malformed seed;
- malformed fractional generator map;
- unknown generated/source factor IDs;
- invalid generator sign;
- generated-factor dependency chains/cycles;
- fractional designs with non-two-level factors;
- fractional design without explicit generators;
- oversized base or replicated design.

No partial successful design is returned after validation errors.

## 15. Procedures AL18631.01–AL18631.40

01. Require a non-empty factor list. 02. Validate factor records. 03. Require unique stable factor IDs. 04. Require at least two levels per factor. 05. Validate scalar level types. 06. Reject non-finite numeric levels. 07. Preserve declared level order. 08. Validate supported design family. 09. Validate positive replication count. 10. Validate positive run limit. 11. Validate optional randomization seed. 12. Validate fractional generator map shape. 13. Require generator targets to be declared factors. 14. Require non-empty generator source lists. 15. Validate source factor references. 16. Validate generator signs. 17. Reject generated-factor chains and cycles. 18. Require two levels for every fractional factor. 19. Require explicit generators for a fractional design. 20. Identify independent base factors. 21. Compute full-factorial Cartesian product. 22. Check base run limit incrementally. 23. Generate two-level coded base combinations. 24. Construct generated columns from signed products. 25. Restore caller-declared factor order. 26. Compute defining-relation closure. 27. Preserve signs in defining words. 28. Compute design resolution. 29. Compute main-effect alias classes. 30. Compute two-factor alias classes. 31. Validate replicated run count. 32. Expand treatment combinations by replicate index. 33. Apply seeded deterministic run-order permutation. 34. Emit run identifiers and run numbers. 35. Emit matrix and column metadata. 36. Report blocking as unsupported. 37. Generate canonical deterministic design ID. 38. Set execution authorization false. 39. Preserve randomization seed and algorithm metadata. 40. Return explicit statistical and execution non-claims.

## 16. Invariants INV18631-01–INV18631-40

01. Factors are explicit caller-supplied records. 02. Factor IDs are unique. 03. Level order is preserved. 04. Levels are scalar and finite where numeric. 05. No physical unit is inferred. 06. Full factorial means Cartesian product. 07. Fractional factorial requires two-level factors. 08. Fractional generators are explicit. 09. Generator sources must be independent base factors. 10. Generator signs are explicit. 11. Generated columns use declared signed products. 12. Generator chains are rejected. 13. Defining words are computed from generator relations. 14. Defining relation signs are retained. 15. Resolution is based on shortest non-identity word. 16. Alias classes are explicit. 17. Main-effect aliases are reported. 18. Two-factor aliases are reported. 19. Higher-order alias completeness is not claimed. 20. Run count is bounded. 21. Replication count is positive. 22. Replicate identity is retained. 23. Replication does not imply independent units. 24. Randomization is optional and explicit. 25. Seeded order is reproducible. 26. Seeded ordering is not claimed cryptographically random. 27. Unseeded order is marked non-randomized. 28. Blocking is not falsely represented. 29. Unsupported design families are documented. 30. Factor safety is not inferred. 31. No statistical power is inferred. 32. No response model is fitted. 33. No physical experiment is executed. 34. Human approval remains mandatory. 35. Design ID is deterministic. 36. Canonical serialization preserves scalar types. 37. Invalid inputs return structured issues. 38. Oversized designs are not materialized. 39. Exact design provenance is archiveable. 40. Generated matrix is a proposal, not execution authorization.

## 17. Test scenarios T18631-01–T18631-40

01. Empty factor list rejected. 02. Non-list factor collection rejected. 03. Non-record factor rejected. 04. Missing factor ID rejected. 05. Duplicate factor ID rejected. 06. Missing levels rejected. 07. One-level factor rejected. 08. Boolean level rejected. 09. Compound level rejected. 10. Non-finite level rejected. 11. Unknown design type rejected. 12. Zero replicates rejected. 13. Invalid run limit rejected. 14. Invalid randomization seed rejected. 15. Full factorial two-factor matrix generated. 16. Multi-level full factorial Cartesian product generated. 17. Full factorial run count equals product of level counts. 18. Base run limit checked before materialization. 19. Replication expands total run count. 20. Replicated run limit checked. 21. Fractional design rejects multi-level factor. 22. Fractional design without generators rejected. 23. Unknown generator target rejected. 24. Empty generator source list rejected. 25. Unknown generator source rejected. 26. Invalid generator sign rejected. 27. Generator chain rejected. 28. Duplicate generator source rejected. 29. Fractional generated column matches signed product. 30. Factor order in output follows input order. 31. Defining relation closure contains identity. 32. Signed defining words preserve generator signs. 33. Resolution equals shortest non-identity word length. 34. Main-effect alias classes are emitted. 35. Two-factor alias classes are emitted. 36. Replicate indices are preserved. 37. Same seed and inputs yield same run order. 38. Different seed may yield a different run order without guaranteeing it. 39. Blocking is explicitly marked unsupported. 40. Execution authorization remains false. Statistical power and fitted model remain unclaimed.

## 18. Complexity and bounded behavior

Let (k) be factor count, (L_i) each factor's level count, (N) base run count, (R) replicate count and (G) generator count.

- Full factorial generation is O(N·k).
- Replication and run-record construction are O(N·R·k).
- The defining-relation closure has at most (2^G) words and is O(2^G·G·k) in this straightforward implementation.
- Main and two-factor alias reporting is O(k²·2^G·k).
- Run-order sorting is O(N·R·log(N·R)·k) due to canonical run serialization.

The configured run limit bounds matrix materialization, but it does not independently bound the defining-relation closure for very large generator counts. Production deployment should add a separate maximum generator count before enabling untrusted input. This limitation is documented rather than hidden.

## 19. Acceptance and maturity

Acceptance requires manual review of factor coding, generator signs, defining-relation closure, alias-class output, resolution, replication, run limits, randomization reproducibility and archive integration. PHP lint, tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.31 remains L1.

**Conclusion:** AL-186.31 provides an explicit, bounded generator for full and regular two-level fractional factorial candidate matrices, including signed alias structure and reproducible run ordering. It preserves the distinction between generating a design and authorizing or executing a real experiment.
