# AL-186.33 — Split-Plot and Multi-Stage Experimental Design Engine

**ID:** AL-186.33  
**Version:** 1.0.0  
**Component:** `AGI_php/src/SplitPlotMultiStageExperimentalDesignEngine.php`  
**Parent:** AL-186.32 Blocking, Randomization and Constrained Run Allocation  
**Validation:** EXP-118, T18633-01–T18633-40  
**Maturity:** L1 — PHP lint and runtime tests not run.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose and statistical boundary

AL-186.33 constructs an explicit hierarchy of experimental units for split-plot-like and multi-stage experiments. Factors are assigned to the experimental-unit level at which their settings are applied. The engine enumerates declared factor-level combinations at each level, creates nested units beneath their parents, records cumulative factor settings and produces terminal experimental runs.

The engine represents the randomization structure; it does not fit an ANOVA or mixed-effects model. A unit level is a candidate variance/error stratum, not a statistically validated error term. It does not estimate variance components, degrees of freedom, covariance, standard errors, power or treatment effects.

NIST explains that split-plot designs arise from restricted randomization, batch processing and hard-to-change factors; different experimental-unit sizes produce different error terms. A single-error-term analysis can lead to invalid conclusions. The structure must therefore be represented before analysis:
- NIST/SEMATECH, nested variation and restricted randomization: https://itl.nist.gov/div898/handbook/pri/section5/pri55.htm
- Penn State STAT 503, nested and split-plot designs: https://online.stat.psu.edu/stat503/Lesson14
- Penn State STAT 502, split-plot and restricted randomization: https://online.stat.psu.edu/stat502/Lesson08
- Bingham, Schoen and Sitter (2004), fractional factorial split-plot designs: https://doi.org/10.1111/j.1467-9876.2003.05029.x

## 2. Core distinctions

The data model must not conflate:
1. **Treatment factor:** a controlled variable and its declared levels.
2. **Experimental unit:** the physical or process unit receiving a treatment at a particular stage.
3. **Randomization unit:** the unit among which a factor's settings can be randomized.
4. **Observation unit:** the unit on which an outcome is measured.
5. **Sampling unit:** the unit selected for measurement or inclusion.
6. **Parent/child relationship:** physical or process nesting, such as batch → item → measurement site.

AL-186.33 currently models treatment application levels and nested experimental units. It does not yet model observation and sampling units as separate independently configurable hierarchies. They must not be inferred from terminal run IDs.

## 3. API

```php
$engine = new SplitPlotMultiStageExperimentalDesignEngine();
$report = $engine->generate($unitLevels, $factors, $options);
```

### 3.1 Unit levels

Each ordered unit-level record contains:
- `unit_level_id`: unique stable identifier;
- `parent_unit_level_id`: null for the root; otherwise an identifier of an earlier level;
- `unit_type`: WHOLE_PLOT, SUBPLOT, SUB_SUBPLOT, BATCH, LOT, SAMPLE or CUSTOM;
- `replicates_per_parent`: positive integer, default 1.

Levels must be ordered from root to leaf. Each child references an existing earlier parent level. Self-parent and forward-parent references are rejected. This enforces an acyclic ordered hierarchy.

### 3.2 Factors

Each factor contains:
- `factor_id`: unique stable identifier;
- `unit_level_id`: exact unit level at which the factor is applied;
- `levels`: non-empty ordered list of JSON-serializable level values.

Factor IDs must be unique; unit-level references must exist; duplicate level values are rejected using canonical JSON identity. Factor levels are not automatically copied to other stages as newly applied treatments: cumulative settings are carried forward as inherited context.

### 3.3 Options

- `randomization_seed`: optional non-empty string.
- `max_unit_count`: positive bound on total materialized experimental units; default 10,000.
- `max_run_count`: positive bound on generated descendants/runs at each stage; default 10,000.

The generator calculates the Cartesian combination count and checks projected stage size before materializing the stage matrix. Exceeding a bound returns RESOURCE_LIMIT_EXCEEDED and no partial successful design.

## 4. Hierarchical construction algorithm

For every unit level, in declared root-to-leaf order:

1. Retrieve the current parent contexts. Root starts with one virtual parent.
2. Select factors explicitly assigned to this unit level.
3. Enumerate the Cartesian product of their declared levels. A level with no local factors has one empty treatment combination.
4. For every parent and every local combination, create the declared number of replicates.
5. If a seed is supplied, deterministically order sibling candidate units using SHA-256 over seed, unit-level ID, parent ID and canonical candidate JSON. Otherwise preserve canonical factor-combination and replicate order.
6. Create a unique stable unit ID and record its parent, ancestor path, local treatment settings, cumulative treatment settings and within-parent stage order.
7. Make each created unit the parent context for the next stage.
8. At the final level, map terminal units to run records.

The generated design includes all unit records and terminal runs. Every terminal run retains its complete path through the hierarchy and all inherited factor settings.

## 5. Example: batch temperature and per-sample mixture

Consider a manufacturing investigation:
- root level: WHOLE_PLOT / production batch;
- factor TEMPERATURE applied at batch level, levels 180 and 200 °C;
- child level: SUBPLOT / individual sample;
- factor MIXTURE applied at sample level, levels A and B;
- two batch replicates and three sample replicates per parent/treatment combination.

The batch temperature is set once for its batch experimental unit. Sample mixture settings are assigned only within each batch. The output preserves batch → sample parent links. It does not pretend that six samples from the same batch are six independent replications of batch temperature.

The hierarchy has two experimental-unit sizes. NIST's guidance explains why those sizes can correspond to different error strata. AL-186.33 labels candidate strata by unit level but does not calculate the appropriate mixed model.

## 6. Randomization and reproducibility

When a seed is supplied, sibling candidates are ordered independently within each parent at each unit level. The ordering key includes:
- seed;
- current unit-level identifier;
- parent unit identifier (or ROOT);
- canonical JSON representation of candidate factor settings and replicate number.

The same inputs, seed and engine version reproduce the same order. No randomization is claimed to be cryptographically random or statistically uniform. This deterministic hash ordering is a reproducibility mechanism, not a substitute for a validated randomization protocol where a domain requires one.

When no seed is supplied, factor combination order and replicate order are stable and canonical. The report states whether randomization was applied and the exact scope.

## 7. Candidate error strata and analysis handoff

For each unit level, the output emits a candidate stratum identifier `UNIT_LEVEL:<id>`. It also explicitly sets `statistical_error_term_confirmed = false`.

The analysis handoff must receive:
- unit hierarchy and parent IDs;
- factor-to-unit-level mapping;
- treatment values at each level;
- replication and randomization structure;
- terminal observation/run identifiers;
- any later deviations from planned execution.

A future analysis component must use this hierarchy to construct an appropriate mixed-effects or split-plot model and determine fixed/random effects, covariance structure, error strata and degrees of freedom. It must not infer the model solely from labels such as WHOLE_PLOT or SUBPLOT.

## 8. Scope not implemented

AL-186.33 does not implement:
- statistical ANOVA or mixed-effects fitting;
- variance-component estimation or covariance estimation;
- power, sample-size adequacy or precision optimization;
- estimability, aliasing or confounding analysis for the multi-stage design;
- split-block / strip-plot crossed randomization;
- automatic whole-plot/subplot classification from equipment metadata;
- physical safety, process feasibility or resource scheduling;
- observation-unit and sampling-unit hierarchies separate from treatment units;
- carry-over, washout, time-series or repeated-measures models;
- arbitrary constrained assignment search.

These are explicit future work items, not implicit capabilities.

## 9. Error handling

The engine rejects:
- missing or malformed unit-level list;
- duplicate or missing unit-level IDs;
- root with a parent;
- child whose parent does not precede it;
- invalid unit type;
- non-positive replication;
- malformed factor list;
- duplicate or missing factor IDs;
- factor assigned to unknown unit level;
- empty, non-list or duplicate factor levels;
- invalid seed and resource limits;
- non-JSON-serializable input;
- projected stage matrix exceeding configured bounds.

Errors are structured by code and path. A failure returns no partial successful design.

## 10. Integration with AL-186.31 and AL-186.32

1. AL-186.31 generates treatment combinations.
2. Researcher classifies factors by the physical/process level at which settings can be changed.
3. AL-186.33 constructs whole-plot, subplot and deeper nested experimental units.
4. AL-186.33 emits stage-specific sibling randomization and parent paths.
5. AL-186.32 can allocate compatible runs to explicitly defined blocks, subject to a future hierarchy-aware adapter; it must not flatten away parent restrictions.
6. AL-186.30 ranks candidate plans after resource and hypothesis-prediction metadata are supplied.
7. Human reviewer approves the protocol.
8. AL-186.26 archives source factorial design, unit hierarchy, randomization seed, allocation, review and deviations before execution.
9. Actual results, including null, failed and inconclusive outcomes, are appended to the immutable experiment archive.

## 11. Procedures AL18633.01–AL18633.40

01. Validate unit-level list. 02. Validate unique unit-level IDs. 03. Require null parent for root. 04. Require parent level to precede child. 05. Reject self-parent and forward-parent. 06. Validate unit type. 07. Validate positive replication. 08. Validate factor list. 09. Validate unique factor IDs. 10. Validate factor unit-level references. 11. Require non-empty level lists. 12. Reject duplicate factor levels. 13. Validate seed. 14. Validate unit bound. 15. Validate run bound. 16. Group factors by application level. 17. Start root from virtual parent context. 18. Enumerate local Cartesian combinations. 19. Treat factorless level as one empty combination. 20. Replicate each combination per parent. 21. Preflight projected stage size. 22. Reject excessive stage before materialization. 23. Randomize siblings deterministically when seeded. 24. Preserve canonical order when unseeded. 25. Create stable experimental-unit IDs. 26. Record parent unit ID. 27. Record ancestor path. 28. Record local treatment assignments. 29. Preserve cumulative inherited settings. 30. Record within-parent order. 31. Propagate child contexts. 32. Generate terminal run IDs. 33. Preserve complete terminal hierarchy path. 34. Emit per-level unit counts. 35. Emit candidate error strata. 36. Mark statistical strata unvalidated. 37. Mark variance components unestimated. 38. Mark statistical model unfitted. 39. Keep execution authorization false. 40. Emit deterministic design identity and structured report.

## 12. Invariants INV18633-01–INV18633-40

01. Unit-level IDs are unique. 02. Factor IDs are unique. 03. Root parent is null. 04. Every child parent precedes it. 05. Hierarchy is acyclic. 06. Unit type belongs to declared vocabulary. 07. Replication is positive. 08. Factor level list is non-empty. 09. Factor values are JSON serializable. 10. Duplicate factor levels are rejected. 11. Factor is assigned to one known level. 12. Factor settings appear at their application level. 13. Ancestor settings are inherited, not reapplied. 14. Each parent receives declared local combinations. 15. Replicate count is honored per parent. 16. Factorless stage creates one combination. 17. Projected stage size is checked before Cartesian materialization. 18. Unit count bound is enforced. 19. Run/descendant bound is enforced. 20. Every child has one parent. 21. Every unit ID is deterministic. 22. Every terminal run has one terminal unit. 23. Every terminal run preserves its unit path. 24. Every terminal run preserves cumulative factors. 25. Seeded order is deterministic. 26. Randomization is scoped to siblings. 27. Parent groups are not mixed. 28. Unseeded order is stable. 29. Source factor definitions are not mutated. 30. Candidate error strata are not called validated error terms. 31. Statistical model is not fitted. 32. Variance components are not estimated. 33. Statistical power is not estimated. 34. Confounding absence is not inferred. 35. Observation units are not inferred. 36. Sampling units are not inferred. 37. Split-block design is not claimed. 38. Execution authorization remains false. 39. Human approval remains required. 40. Failure returns no partial successful design.

## 13. Test scenarios T18633-01–T18633-40

01. Missing unit-level list rejected. 02. Duplicate unit-level ID rejected. 03. Root with parent rejected. 04. Child with missing parent rejected. 05. Child with self-parent rejected. 06. Forward parent reference rejected. 07. Unknown unit type rejected. 08. Zero replication rejected. 09. Negative replication rejected. 10. Missing factor list rejected. 11. Duplicate factor ID rejected. 12. Missing factor ID rejected. 13. Unknown factor unit level rejected. 14. Empty factor levels rejected. 15. Non-list factor levels rejected. 16. Duplicate factor levels rejected. 17. Invalid seed rejected. 18. Invalid unit limit rejected. 19. Invalid run limit rejected. 20. Factorless level emits one empty combination. 21. One factor emits all declared levels. 22. Two factors emit Cartesian product. 23. Factor assignments appear at correct stage. 24. Parent factor settings are inherited by child. 25. Replicates are created per parent. 26. Child units have correct parent IDs. 27. Ancestor paths are complete. 28. Unit IDs are stable for identical inputs. 29. Same seed reproduces sibling order. 30. Different parent groups remain separate. 31. No-seed ordering is canonical. 32. Stage size limit is checked before materialization. 33. Unit-count limit is enforced. 34. Descendant/run limit is enforced. 35. Terminal runs map to terminal units. 36. Terminal runs preserve cumulative factor settings. 37. Candidate error strata are emitted. 38. Statistical error terms are not claimed confirmed. 39. Statistical model and variance components remain uncomputed. 40. Execution authorization remains false.

## 14. Complexity and bounded behavior

Let (p_i) be the number of parent contexts entering level (i), (c_i) the Cartesian product of local factor-level counts and (r_i) the declared replicates per parent. The projected number of units at that stage is (p_i c_i r_i). The engine checks this projection against configured limits before materializing that stage.

The number of generated units is the sum of stage sizes. Seeded sibling ordering costs the sum over parents of (O(mlog m)), where (m) is the candidate count for that parent. Canonical serialization cost is proportional to candidate payload size.

This component enumerates declared combinations; it does not search for an optimal split-plot design or claim minimum aberration, D-optimality, power or precision.

## 15. Acceptance and maturity

Acceptance requires manual review of hierarchy ordering, factor application levels, per-parent replication, Cartesian combination completeness, resource preflight, deterministic sibling ordering, parent paths, terminal run mapping and the statistical non-claims. PHP lint, tests, GitHub Actions and CI are not run. All 40 scenarios remain NOT_STARTED. AL-186.33 remains L1.

**Conclusion:** AL-186.33 adds an explicit multi-stage experimental-unit hierarchy to IThink. It preserves restricted randomization and nested provenance while refusing to disguise candidate unit-level strata as a validated statistical model.
