# AL-186.32 — Blocking, Randomization and Constrained Run Allocation Engine

**ID:** AL-186.32  
**Version:** 1.0.0  
**Component:** `AGI_php/src/BlockingRandomizationConstrainedRunAllocationEngine.php`  
**Parent:** AL-186.31 Automated Experimental Design Generator  
**Validation:** EXP-118, T18632-01–T18632-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose

AL-186.32 transforms an existing treatment matrix into a constrained execution-allocation proposal. It does not modify the source matrix. It assigns every source run to exactly one explicitly declared block, validates block capacities and run allowlists/prohibitions, optionally randomizes run order independently within each block, and emits descriptive factor-level balance diagnostics.

The component is deliberately conservative. It does not invent blocks from time, equipment, batch, operator, material lot or any other nuisance variable. A block definition must be explicit and auditable. Ambiguous block membership is rejected rather than resolved by arbitrary first-match logic.

## 2. Research basis

### 2.1 Blocking

NIST/SEMATECH describes blocking as grouping experimental units by nuisance factors so that comparisons of the primary treatment factor can be made within blocks. Its practical rule is to block what can be blocked and randomize what cannot. NIST also explains that blocking a factorial design using interaction columns can confound block effects with those interactions. Therefore, a block assignment is part of the statistical design, not just a convenient way to split a spreadsheet.

Sources:
- NIST/SEMATECH, randomized block designs: https://itl.nist.gov/div898/handbook/pri/section3/pri332.htm
- NIST/SEMATECH, blocking full factorial designs and interaction confounding: https://www.itl.nist.gov/div898/handbook/pri/section3/pri3333.htm
- Penn State STAT 503, confounding and blocking in factorial designs: https://online.stat.psu.edu/stat503/Lesson07

### 2.2 Restricted randomization

NIST describes split-plot and nested variation as consequences of restricted randomization. Factors that are difficult to change may be applied to larger experimental units, while other factors are randomized within sub-units. Such designs can have multiple experimental-unit sizes and error terms; analyzing them as if they were completely randomized can produce misleading conclusions.

Sources:
- NIST/SEMATECH, nested variation and restricted randomization: https://www.itl.nist.gov/div898/handbook/pri/section5/pri55.htm
- Penn State STAT 502, split-plot and restricted randomization: https://online.stat.psu.edu/stat502/Lesson08
- JMP, designs with randomization restrictions: https://www.jmp.com/support/help/en/19.2/jmp/designs-with-randomization-restrictions.shtml

### 2.3 Constrained allocation

Restricted randomization should be specified before observing outcomes. The IGR research framework describes inspection of candidate assignments against analyst-specified, domain-informed criteria and locking acceptable assignments before execution:
- Wang, Kizilcec and Baiocchi, *Inspection-Guided Randomization*, 2024: https://arxiv.org/abs/2408.14669

AL-186.32 implements explicit structural eligibility rules; it does not implement IGR's general statistical inspection criteria or optimize an estimand-specific objective.

## 3. API

```php
$engine = new BlockingRandomizationConstrainedRunAllocationEngine();
$report = $engine->allocate($design, $blocks, $options);
```

The `design` input is expected to contain:
- `design_id`: optional source design identifier;
- `matrix_columns`: ordered list of factor IDs;
- `runs`: list of run records, each with a unique `run_id` and associative `factor_levels`.

Each block record contains:
- `block_id`: unique stable identifier;
- `match_factor_levels`: associative map of factor ID to exact level value; optional and empty by default;
- `min_runs`: minimum assigned runs, default 0;
- `max_runs`: maximum assigned runs, default PHP_INT_MAX;
- `allowed_run_ids`: optional allowlist; when supplied, only listed runs can enter the block;
- `prohibited_run_ids`: optional explicit denylist.

Options:
- `randomization_seed`: optional non-empty string.

All input is checked for JSON serializability before a fingerprint is produced. Associative keys are recursively sorted; list order and scalar types are preserved; floating-point integral values retain the JSON decimal marker.

## 4. Block membership rules

A run is eligible for a block only if all of the following hold:
1. Every declared `match_factor_levels` value exactly matches the run's factor value, including scalar type.
2. If an allowlist exists, the run ID appears in it.
3. The run ID does not appear in the block's prohibited list.

Every source run must match exactly one block:
- zero matching blocks → `RUN_HAS_NO_ELIGIBLE_BLOCK`;
- more than one matching block → `RUN_BLOCK_MATCH_AMBIGUOUS`;
- exactly one matching block → provisional assignment.

The engine never silently picks the first matching block. Overlapping block rules must be corrected by the researcher.

After membership assignment, each block is checked against its minimum and maximum run count. An allocation that violates a capacity, minimum, allowlist or denylist is returned as `INFEASIBLE` without a partial successful allocation.

Empty match maps are permitted only when other explicit constraints (such as run allowlists) uniquely identify the block. If two unconstrained blocks overlap, ambiguity is correctly reported.

## 5. Exact coverage and source immutability

The engine validates unique source run IDs and assigns each source run exactly once. It does not duplicate, drop, edit, renumber or regenerate treatment factor values.

The output includes:
- source design identifier;
- SHA-256 fingerprint of the complete source design;
- `source_design_mutated = false`;
- source run ID inside every allocated record;
- complete original source run payload.

The allocation fingerprint includes the source design ID, normalized block rules, seed and final ordered run records. The immutable archive should retain both the original AL-186.31 design and the AL-186.32 allocation report.

## 6. Randomization scope and reproducibility

If a seed is supplied, the engine independently sorts runs within each declared block by SHA-256 of:
- the seed;
- the block ID;
- canonical JSON of the source run.

This produces a deterministic within-block permutation for identical input and version. Block order itself remains the caller-declared order. No run is moved between blocks during randomization.

If no seed is supplied, runs are ordered by stable run ID within each block and randomization is marked as not applied.

The report explicitly states:
- randomization scope is `WITHIN_BLOCK_ONLY`;
- between-block order is not randomized;
- the algorithm is deterministic and not cryptographically random.

This is a reproducible ordering mechanism, not a claim that the resulting sequence satisfies every statistical randomization protocol. Where a regulated or domain-specific protocol requires a validated random-number generator, that protocol must be supplied and independently reviewed.

## 7. Balance diagnostics

For every factor column, the engine counts each observed level within each block and reports:
- level counts by block;
- maximum count range across blocks for each level;
- a descriptive `is_balanced` indicator.

The diagnostic is deliberately descriptive. It does not:
- rebalance or reassign runs;
- claim orthogonality;
- calculate correlations or variance inflation;
- prove treatment/block independence;
- prove absence of aliasing or confounding;
- establish statistical optimality.

Unequal counts may be appropriate for a particular design. Equal counts do not prove that the design is statistically valid. The researcher must interpret these diagnostics in the context of the intended model and estimand.

## 8. Blocking versus split-plot

AL-186.32 supports explicit block membership and within-block run ordering. It does not yet implement split-plot allocation.

A split-plot design requires explicit whole-plot and subplot experimental units, hard-to-change factors, separate randomization stages, unit identifiers, and an analysis model that respects the multiple experimental-unit sizes and error terms. A simple block ID is not a substitute for this structure.

The output must not be interpreted as a split-plot plan unless a future split-plot-specific component has constructed and validated that design.

## 9. Confounding and aliasing boundary

The engine does not infer that blocking is free of confounding. NIST's factorial blocking examples show that assigning blocks through interaction columns can confound block effects with selected interactions.

AL-186.32 reports:
- `statistical_block_effect_model_fitted = false`;
- `confounding_proven_absent = false`.

The exact block-generating relation and estimability analysis remain the responsibility of the upstream design-generation/analysis components. A future integration may accept explicit block generators and compute block-effect aliases, but must not infer them from run order or descriptive balance counts.

## 10. Output

Successful output has status `ALLOCATED` and includes:
- allocation ID and source design fingerprint;
- block count and total run count;
- each block's membership, capacity and ordered run list;
- global and within-block run numbers;
- per-block factor-level counts;
- cross-block descriptive balance diagnostics;
- randomization algorithm, seed and scope;
- explicit non-claims about confounding, statistical model and execution.

Failure output has status `INVALID_INPUT` or `INFEASIBLE`, structured issue codes and no partial allocation result.

## 11. Error conditions

The engine rejects:
- missing or malformed source run list;
- missing or malformed matrix columns;
- missing block list;
- duplicate or missing run IDs;
- duplicate or missing block IDs;
- missing run factor values;
- unknown block match factors;
- invalid match maps;
- invalid min/max capacities;
- malformed allowlist/denylist;
- references to unknown run IDs;
- invalid seed;
- non-JSON-serializable input;
- runs with no eligible block;
- runs matching multiple blocks;
- minimum or maximum capacity violations;
- allowlist or denylist violations.

## 12. Integration with AL-186.31 and AL-186.30

1. AL-186.31 creates the treatment matrix and design metadata.
2. The researcher defines nuisance/block variables and explicit block rules.
3. AL-186.32 validates unique membership, capacity and constraints.
4. AL-186.32 generates reproducible within-block order when a seed is supplied.
5. The researcher reviews balance diagnostics and the intended statistical model.
6. AL-186.30 evaluates the allocated plan as a candidate; resource/cost/time estimates and hypothesis predictions remain separately sourced.
7. A human reviewer approves the final protocol.
8. AL-186.26 archives the original matrix, block definitions, allocation, seed, review and subsequent deviations before execution.
9. Actual outcomes, including failed, null and inconclusive runs, are appended to the experiment archive.

## 13. Procedures AL18632.01–AL18632.40

01. Validate source run list. 02. Validate ordered factor columns. 03. Validate unique run IDs. 04. Validate run factor maps. 05. Validate block list. 06. Validate unique block IDs. 07. Validate exact match maps. 08. Validate known block factor IDs. 09. Validate minimum block capacity. 10. Validate maximum block capacity. 11. Validate allowlist shape. 12. Validate denylist shape. 13. Validate referenced run IDs. 14. Validate randomization seed. 15. Validate complete JSON serialization. 16. Determine block eligibility from exact factor matches. 17. Apply allowlists during eligibility. 18. Apply denylists during eligibility. 19. Reject runs with no eligible block. 20. Reject ambiguous block membership. 21. Assign each run to exactly one block. 22. Check minimum block size. 23. Check maximum block size. 24. Reject infeasible allocations without partial output. 25. Preserve source run records. 26. Preserve source design fingerprint. 27. Preserve declared block order. 28. Randomize only within blocks when seeded. 29. Use block-specific deterministic ordering keys. 30. Use stable run-ID order when unseeded. 31. Emit global run numbers. 32. Emit within-block run numbers. 33. Count factor levels in each block. 34. Compute descriptive cross-block balance ranges. 35. Label balance as diagnostic only. 36. State that confounding is not disproven. 37. State that split-plot is not implemented. 38. Set execution authorization false. 39. Preserve seed and algorithm metadata. 40. Emit allocation ID and structured report.

## 14. Invariants INV18632-01–INV18632-40

01. Source design is read-only. 02. Source run IDs are unique. 03. Block IDs are unique. 04. Every source run has a factor map. 05. Block matching uses exact declared values. 06. Unknown factor references are rejected. 07. Allowlist membership is mandatory when supplied. 08. Denylist membership always excludes a run. 09. Each run must match one block. 10. No-match assignment is infeasible. 11. Multi-match assignment is ambiguous. 12. First-match wins is forbidden. 13. Every source run is assigned exactly once. 14. No source run is silently dropped. 15. No source run is duplicated. 16. Block minimum capacity is enforced. 17. Block maximum capacity is enforced. 18. Failed allocation returns no partial plan. 19. Block order follows caller order. 20. Seeded randomization is within-block only. 21. Blocks are not implicitly permuted. 22. Unseeded order is stable by run ID. 23. Same input and seed reproduce order. 24. Randomization is not claimed cryptographically random. 25. Original treatment values are preserved. 26. Original source run payload is preserved. 27. Source design fingerprint is recorded. 28. Allocation ID is deterministic. 29. Balance counts are descriptive only. 30. Equal counts do not prove orthogonality. 31. Unequal counts do not automatically invalidate a plan. 32. Confounding absence is never inferred. 33. No statistical block model is fitted. 34. Split-plot design is not falsely claimed. 35. Nested experimental units are not invented. 36. Human review remains mandatory. 37. Execution authorization remains false. 38. Seed and ordering algorithm are archived. 39. JSON serialization is deterministic. 40. Every output status and issue is explicit.

## 15. Test scenarios T18632-01–T18632-40

01. Missing runs rejected. 02. Missing matrix columns rejected. 03. Empty block list rejected. 04. Duplicate run IDs rejected. 05. Missing run ID rejected. 06. Missing factor map rejected. 07. Duplicate block ID rejected. 08. Missing block ID rejected. 09. Invalid match map rejected. 10. Unknown block factor rejected. 11. Invalid minimum capacity rejected. 12. Invalid maximum capacity rejected. 13. Maximum below minimum rejected. 14. Invalid allowlist rejected. 15. Invalid denylist rejected. 16. Unknown run reference rejected. 17. Invalid seed rejected. 18. Non-serializable input rejected. 19. One exact matching block receives run. 20. Run with no eligible block rejected. 21. Run matching two blocks rejected as ambiguous. 22. Allowlist excludes non-listed run from eligibility. 23. Denylist excludes prohibited run from eligibility. 24. Every run appears exactly once in successful output. 25. Minimum block capacity enforced. 26. Maximum block capacity enforced. 27. Infeasible allocation returns no partial result. 28. Source design fingerprint is emitted. 29. Source design remains unmodified. 30. Same seed reproduces within-block order. 31. Different blocks use block-specific ordering keys. 32. Between-block order remains caller-defined. 33. Unseeded order is stable by run ID. 34. Global run numbers are unique and contiguous. 35. Within-block run numbers are unique and contiguous. 36. Factor-level counts are emitted per block. 37. Cross-block balance range is computed. 38. Balance output is explicitly descriptive. 39. Confounding and split-plot are not claimed. 40. Execution authorization remains false.

## 16. Complexity and bounded behavior

Let (n) be source runs, (b) blocks and (k) factor columns. Membership matching is O(n·b·k). Per-block seeded sorting is O(n log n) in the aggregate worst case, with canonical serialization cost proportional to run payload size. Balance diagnostics are O(n·k + b·k·l), where (l) is the number of distinct observed levels per factor.

The implementation does not search combinatorially over alternative allocations: block membership is uniquely determined by explicit rules. This avoids silently optimizing a design against an undeclared objective. If future versions add constrained assignment search, they must define an objective, deterministic search bounds, optimality status and infeasibility witness.

## 17. Acceptance and maturity

Acceptance requires manual review of exact membership, allowlist/denylist semantics, capacity validation, complete run coverage, deterministic within-block ordering, factor-level diagnostics, source fingerprint and archive integration. PHP lint, tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.32 remains L1.

**Conclusion:** AL-186.32 creates a constrained, auditable run-allocation proposal over an immutable AL-186.31 matrix. It distinguishes explicit blocking from restricted randomization, reports descriptive balance without claiming statistical optimality, and preserves human approval before execution.
