# AL-AR04-402 — Manufacturing Process Stability, Capability & Performance Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-401 · **Type:** read-only cross-owner manufacturing-statistics assurance audit  
**Research dossier:** 101 · **Validation plan:** EXP-315 (84 scenarios)  
**Maturity:** L1 specification. No SPC engine, control-chart calculator, distribution fitter, capability-index calculator, process controller, product release gate or manufacturing authority is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-402 audits whether a claim about a manufacturing process being stable, predictable, capable or performing acceptably is supported by correctly scoped observations, measurement-system evidence, time/order structure, process-state segmentation, model assumptions, specification identity and a declared assessment method.

Central question:

**Does the available evidence justify this exact statement about this exact process, characteristic, machine/tooling configuration, product family, site, time window and operating regime—or has IThink confused individual product conformity, statistical stability, process capability, machine performance and process improvement?**

AL-402 is read-only. It does not collect production data, create control limits, calculate Cp/Cpk/Pp/Ppk, select a distribution, remove outliers, declare a process capable, adjust a machine, stop production, sort product or release lots.

## 2. Canonical owner boundaries and non-duplication

| Existing owner | Canonical responsibility | AL-402 boundary |
|---|---|---|
| AL-400 | Measurement validity envelope and operating-domain applicability | Requires scoped measurement applicability receipts |
| AL-401 | Measurement-based conformity decision rules, guard bands and decision risk | Consumes requirement/rule/risk context; does not decide individual conformity |
| AL-114 | Sensor transduction, calibration and measurement validity | Consumes measurement-system receipts |
| AL-186.13–.20 | Numerical uncertainty propagation, covariance and dependency representation | Consumes computed uncertainty/dependency reports; no duplicate calculator |
| AL-107 | Uncertainty, ignorance and epistemic-risk semantics | Preserves uncertainty/ignorance labels |
| AL-064 | Drift detection, monitoring, calibration and controlled revalidation in federated knowledge | Does not duplicate its knowledge-system drift authority; AL-402 scopes manufacturing-process observations and claims |
| AL-204 | Dynamical-system bifurcations and mathematical stability boundaries | Mathematical dynamical stability is not equated with statistical process control |
| AL-272.48 | System dynamics, feedback control, stability analysis and self-regulating systems | Consumes control-system context; AL-402 does not operate a controller |
| AL-386 | Evidence-to-decision governance and deployment/risk authority | Consumes authorization receipts; cannot release or stop production |
| AL-340 / AL-343 | Claim lineage and representation/uncertainty continuity | Consumes provenance and continuity receipts |
| AL-380 | Mechanism evidence quality and feature-level confirmation | Consumes mechanism/feature evidence where process explanation is claimed |

**AL-402 owns only:** read-only assurance of manufacturing-process stability/capability/performance claim validity, including data scope, time structure, process segmentation, measurement adequacy, model applicability, specification binding, sampling, exclusions, uncertainty and language of the conclusion.

### 2.1 Distinctions that must remain explicit

1. **Unit conformity:** whether a particular measured item meets a requirement under AL-401's declared decision rule.
2. **Statistical process stability:** whether a process behaves consistently with its declared statistical model over the examined period and conditions.
3. **Process capability:** comparison of the variation of a sufficiently stable process with specification limits under a declared capability method and assumptions.
4. **Process performance:** observed process output over a declared time window; may include between-period effects not represented by within-subgroup variation.
5. **Machine performance:** behavior of a specific production machine/tooling state; not automatically the capability of the complete process.
6. **Measurement-process capability:** capability of the measurement process; not the manufacturing process.
7. **Statistical stability:** distributional/time-series property; not mechanical, Lyapunov, thermodynamic or control-loop stability.
8. **Process control:** action that changes process operation; distinct from statistical monitoring and analysis.
9. **Process improvement:** causal intervention and verified effect; not inferred from a favorable capability index alone.
10. **Conformance rate:** observed or modeled fraction of outputs meeting specifications; not interchangeable with Cp/Cpk or a control-chart signal.

### 2.2 Capability claims are conditional

A conventional capability index is not a universal property of a machine or product. It is conditional on:
- characteristic/measurand definition and specification revision;
- process boundary, route, machine, tooling, program, material and operator/shift context;
- time window and process-state segmentation;
- data collection and subgroup design;
- measurement system and AL-400 applicability;
- stability/predictability evidence or a declared method for time-dependent/non-stable processes;
- distributional or other model assumptions;
- sample size, dependence, censoring, missingness and exclusions;
- index definition, estimator, confidence interval and reporting convention.

NIST's handbook explains conventional capability comparisons in terms of an in-control process and specification limits; it also notes assumptions and limitations of common indices. ISO 22514 includes separate treatment of general principles, time-dependent process models, multivariate characteristics, attribute characteristics, measurement processes and machine performance. These scopes must not be collapsed into one generic Cpk statement.

## 3. Architectural gap

A dataset can be numerically correct and a Cp/Cpk computation can be arithmetically correct, while the conclusion remains invalid.

Failure patterns include:
1. Computing capability before establishing process stability/predictability.
2. Calling a process stable because no product was out of tolerance.
3. Calling a process capable because one lot passed inspection.
4. Using control limits as specification limits or vice versa.
5. Using a control chart with subgrouping that hides within-shift or between-machine structure.
6. Pooling distinct machines, cavities, tools, recipes, materials, shifts, operators or product families into one distribution.
7. Treating autocorrelated observations as independent.
8. Ignoring warm-up, changeover, maintenance, tool wear, batch, environmental or supplier transitions.
9. Removing special-cause observations without a documented assignable-cause investigation and predeclared handling.
10. Excluding inconvenient observations after seeing their effect on Cpk.
11. Treating a non-normal or multimodal distribution as normal without evidence or a justified alternative method.
12. Reporting Cpk without identifying the estimator, data window and assumptions.
13. Comparing indices from different subgroup designs, sample sizes, distribution models or confidence conventions as if directly comparable.
14. Confusing short-term within-subgroup variation with long-term overall variation.
15. Treating Ppk as interchangeable with Cpk.
16. Reporting a point estimate without uncertainty/confidence interval when the decision requires it.
17. Treating small sample estimates as precise population properties.
18. Using process capability indices when the process is unstable and no suitable time-dependent method is declared.
19. Treating a control-chart signal as proof of a specific physical cause.
20. Treating absence of a signal as proof of stability or absence of change.
21. Failing to document control-chart type, subgrouping, control-limit estimation and signal rules.
22. Changing control limits after a signal without preserving the old regime and justification.
23. Using rational subgroups that do not reflect the intended process variation.
24. Using a process window that omits known shifts, downtime, tool changes or ramp-up.
25. Ignoring product sorting/rework, which changes observed output distribution and hides process behavior.
26. Combining accepted-only inspection data with rejected/reworked data as if sampling were unbiased.
27. Ignoring measurement error relative to process variation.
28. Failing to bind observations to AL-400 validity and measurement-system evidence.
29. Treating measurement-system variation as process variation or subtracting it without a validated model.
30. Ignoring uncertainty in specification limits, measurement values or estimated capability.
31. Applying capability indices to attribute data or geometric specifications without the appropriate method.
32. Using a univariate index where product acceptance depends on correlated multivariate characteristics.
33. Treating a machine-only study as a full production-process capability study.
34. Treating capability as permanent after maintenance, tool replacement, recipe change or supplier/material change.
35. Failing to detect drift, regime changes, seasonality or gradual wear.
36. Calling an observed correlation a root cause or process mechanism.
37. Inferring causal improvement from before/after averages without controlling confounding changes.
38. Treating a favorable index as permission to relax inspection, bypass safeguards or increase production rate.
39. Using capability language to imply regulatory certification or customer approval.
40. Reusing an old index after process, specification, measurement or product identity changes.
41. Reporting only the best machine/cavity and hiding worse strata.
42. Ignoring selection bias and survivorship in retained datasets.
43. Failing to preserve raw chronological data and data transformation lineage.
44. Conflating statistical control with closed-loop control system stability.
45. Assuming a single stationary model for a time-dependent or multi-state process.
46. Treating process distribution as known when estimated from a finite and potentially nonrepresentative sample.

## 4. Formal audit inputs

**Process identity**
`P = (process_id, operation_id, site_id, route_id, product_family, characteristic_id, machine_id, tool_id, program_id, material_lot, recipe_version, shift/operator_scope, process_epoch)`

**Observation**
`O = (observation_id, item_id, characteristic_id, value, units, timestamp, sequence_id, subgroup_id, machine/tool/configuration_refs, material_lot, route, rework/sort_status, measurement_ref, AL400_applicability_ref, source_epoch, provenance)`

**Study contract**
`S = (study_id, process_scope, target_population, objective, time_window, sampling_plan, subgroup_design, sample_size, inclusion_exclusion_rules, process_state_segments, method_ref, model_assumptions, effective_spec_ref, owner, approval_refs)`

**Stability evidence**
`T = (chart_type, statistic, subgroup_definition, baseline_window, limit_method, limit_version, signal_rules, signals, investigation_refs, regime_changes, stability_claim, assessment_method, uncertainty, source_lineage)`

**Capability/performance report**
`C = (index_family, estimator, distribution_model, within_or_overall_variation, parameter_estimates, point_estimates, confidence_intervals, sample_size, effective_sample_size, dependence_model, specification_ref, process_scope, time_window, exclusions, method_version, calculation_provenance, limitations)`

**Process-change record**
`H = (change_id, change_type, affected_scope, before_epoch, after_epoch, reason, authorization, effective_time, validation_study_ref, rollback_ref)`

These are audit input shapes, not replacement canonical schemas. The owners retain canonical schemas and write authority.

## 5. End-to-end audit

1. Pin process, operation, product family, characteristic, machine/tool/program, material/recipe, site, shift and process epoch.
2. Pin the exact specification and its version; keep specification limits separate from statistical control limits.
3. Pin target population, sampling objective, time window, observation ordering, inclusion/exclusion rules and subgroup design.
4. Check each observation's item identity, timestamp, units, route, process state, provenance and measurement binding.
5. Require AL-400 applicability for measurements used in the claim; preserve unknown/out-of-domain states.
6. Inspect measurement-system adequacy and uncertainty relative to the process variation and decision objective; consume owner reports only.
7. Check missingness, censoring, inspection selection, sorting, rework, scrap and acceptance-only sampling.
8. Check chronological coverage and representativeness across shifts, lots, machines, tools, changeovers, warm-up, maintenance and environment.
9. Determine whether pooled observations combine materially distinct process strata or epochs.
10. Check whether subgroup design reflects rational within-subgroup sampling for the stated objective.
11. Check dependence, autocorrelation, periodicity, time trend, seasonality and unequal sampling intervals.
12. Pin control-chart type, statistic, subgrouping, baseline and limit-estimation method.
13. Verify control limits are derived from process behavior, not copied from specification limits.
14. Inspect signal rules, false-alarm implications, investigation records and post-signal treatment.
15. Check whether special-cause exclusions are traceable, justified, predeclared or independently approved; retain original data.
16. Check stability claim scope and window; absence of a signal is not proof of no change.
17. If stability/predictability is not supported, prevent an ordinary stable-process capability claim unless a specific time-dependent/non-stable method is declared and applicable.
18. Pin index family and distinguish Cp/Cpk/Cpm, Pp/Ppk, attribute, multivariate, geometric, measurement-process and machine-performance methods.
19. Verify distribution assumptions, transformations, non-normal alternatives, multimodality and model fit evidence.
20. Check sample size, effective sample size, subgroup structure and estimator adequacy; no universal sample-size threshold is invented.
21. Verify within-subgroup and overall variation are not silently interchanged.
22. Check index confidence interval/uncertainty and intended decision thresholds.
23. Bind capability/performance estimates to exact specification, process scope, epoch, sample window and calculation provenance.
24. Check whether process sorting/rework, feedback adjustments or selection altered the observed output distribution.
25. Verify multivariate dependencies when product acceptance depends on several characteristics jointly.
26. Check machine-only study vs end-to-end process scope.
27. Check process changes after study: tool, machine, recipe, material, software, environment, personnel, route and measurement method.
28. Verify that a post-change study supports any claim that the earlier capability remains applicable.
29. Separate statistical evidence from causal explanations and improvement claims.
30. Verify before/after improvement claims account for confounding, regression to the mean, seasonality and concurrent changes.
31. Check claim wording: stable, predictable, capable, performing, conforming, improved and controlled are not synonyms.
32. Verify that no capability report is used as automatic release, safety, regulatory or customer-approval authority.
33. Emit bounded findings with exact strata, window, assumptions, missing evidence and owner routes.

## 6. Algorithms AL402.01–AL402.36

### AL402.01 — Pin manufacturing process study
Bind exact process, operation, product family, characteristic, machine/tool/program, material/recipe, site, shift, process epoch and study objective.

### AL402.02 — Pin product characteristic and specification
Resolve characteristic definition, units, geometry/attribute type, tolerance limits, reference conditions and specification revision; keep control limits separate.

### AL402.03 — Verify study target population
Check whether the intended claim concerns one machine, one operation, one line, one site, one product family, one shift, a process route or a wider population.

### AL402.04 — Verify observation identity and provenance
Check item IDs, sequence, timestamps, units, process state, measurement reference, source epoch and immutable raw-data lineage.

### AL402.05 — Verify measurement applicability
Require AL-400 applicability for every measurement included in the stability/capability claim; do not repair or reinterpret invalid measurements.

### AL402.06 — Verify measurement-system adequacy
Consume AL-114/186 measurement-process evidence; check that measurement uncertainty and resolution are fit for the intended process analysis without recomputation.

### AL402.07 — Verify sampling-plan integrity
Check sample selection, cadence, sample size, time coverage, missingness, censoring, acceptance-only sampling, sorting and rework selection.

### AL402.08 — Verify rational subgroup design
Check within-subgroup and between-subgroup meaning, collection timing, machine/cavity/tool grouping and intended source of variation.

### AL402.09 — Verify process-state segmentation
Identify warm-up, steady-state, changeover, downtime recovery, maintenance, setup, tool wear, recipe and material transitions; prohibit unsupported pooling.

### AL402.10 — Verify stratum comparability
Check machine, cavity, shift, operator, supplier, material, route and configuration homogeneity before aggregation.

### AL402.11 — Verify temporal ordering and coverage
Check chronological completeness, irregular intervals, duplicated timestamps, gaps, sequence resets and source-clock integrity.

### AL402.12 — Verify dependence and autocorrelation
Consume time-series/dependence evidence; flag independent-sample assumptions when observations are correlated or periodic.

### AL402.13 — Verify control-chart contract
Pin chart family, statistic, subgroup definition, baseline, limit-estimation method, version and intended signal interpretation.

### AL402.14 — Verify control/specification limit separation
Check that statistical control limits are not substituted for engineering specification/tolerance limits, and vice versa.

### AL402.15 — Verify control-limit provenance
Check data window, estimator, exclusions, model, version and process epoch used to establish control limits.

### AL402.16 — Verify signal-rule declaration
Check exact run/trend/zone rules, multiple-rule interactions, false-alarm implications and the approved interpretation.

### AL402.17 — Verify signal investigation and disposition
Require traceable investigation records and preserve pre/post-signal observations; no physical cause is inferred from a signal alone.

### AL402.18 — Verify special-cause exclusion governance
Check assignable-cause evidence, exclusion rationale, approval, timing and sensitivity with/without excluded observations.

### AL402.19 — Verify stability-claim scope
Bind stability conclusion to exact statistic, chart, baseline, time window, process stratum and operating conditions.

### AL402.20 — Verify capability precondition or alternate method
Check evidence of statistical stability/predictability for conventional capability methods; if absent, require a declared applicable time-dependent/non-stable method.

### AL402.21 — Verify index-family applicability
Distinguish within-process capability, overall performance, attribute, multivariate, geometric, measurement-process and machine-performance methods.

### AL402.22 — Verify distribution-model applicability
Check normality or alternative distribution assumptions, transformations, multimodality, tails, truncation and goodness-of-fit evidence.

### AL402.23 — Verify sample/effective sample adequacy
Check sample size, independence, subgroup count, degrees of freedom and method-specific adequacy; do not impose a universal cutoff.

### AL402.24 — Verify within/overall variation semantics
Ensure within-subgroup variation and total/overall variation are not interchanged or reported under ambiguous labels.

### AL402.25 — Verify capability estimator and uncertainty
Pin index formula/estimator, parameter estimation, confidence interval, effective sample size and limitations; no index calculation occurs in AL-402.

### AL402.26 — Verify specification binding
Check capability report uses the exact characteristic, specification revision, limits, units and reference conditions.

### AL402.27 — Verify process-change boundary
Identify changes to machine, tool, fixture, program, recipe, material, supplier, site, route, operator, environment and measurement method.

### AL402.28 — Verify capability transfer after change
Require evidence supporting transfer across process epochs; old indices do not automatically apply after material or configuration changes.

### AL402.29 — Verify sorting/rework/feedback effects
Check whether inspection, sorting, rework, scrap, process adjustment or selective retention changes the observed output distribution.

### AL402.30 — Verify multivariate and joint-characteristic scope
Check whether correlated dimensions/characteristics require joint methods; marginal univariate indices cannot certify a joint acceptance region.

### AL402.31 — Verify machine vs process scope
Ensure machine short-term performance is not presented as end-to-end production process capability without a bridging study.

### AL402.32 — Verify causal-improvement claim boundary
Separate statistical change from causal attribution; require intervention, confounder and mechanism evidence from the appropriate owners.

### AL402.33 — Verify comparison and benchmarking comparability
Check same index definition, sampling, subgrouping, population, specification, estimator, time window and uncertainty before comparing capability reports.

### AL402.34 — Verify downstream use and authority
Ensure capability/stability statements do not automatically authorize release, reduced inspection, safety claims, control actions or production-rate changes.

### AL402.35 — Assemble process-statistics integrity dossier
Aggregate data-scope, measurement, sampling, segmentation, stability, distribution, index, change and authority findings with owner routes.

### AL402.36 — Emit bounded process-claim verdict
Return exact process/characteristic/stratum/window, method, assumptions, limitations, exclusions, evidence lineage, owner routes and non-claims.

## 7. Invariants INV402-01–INV402-44

- **INV402-01:** Every process claim is bound to an exact process, operation, characteristic, product family and process epoch.
- **INV402-02:** Machine, tool, program, material, recipe, site and shift scope are explicit where relevant.
- **INV402-03:** Specification limits and statistical control limits are distinct.
- **INV402-04:** Individual product conformity, process stability, process capability and process performance are distinct claim types.
- **INV402-05:** Measurement-process capability is not manufacturing-process capability.
- **INV402-06:** Statistical stability is not dynamical/control-system stability.
- **INV402-07:** Every observation retains identity, time, order, units and provenance.
- **INV402-08:** AL-400 measurement applicability is required; unknown/out-of-domain observations are not silently treated as valid.
- **INV402-09:** Measurement-system uncertainty and resolution are not silently equated with process variation.
- **INV402-10:** Sampling plan, target population and selection mechanism are explicit.
- **INV402-11:** Missingness, censoring, sorting, rework and acceptance-only sampling are disclosed.
- **INV402-12:** Rational subgroup design is justified for the study objective.
- **INV402-13:** Distinct machines, tools, shifts, materials or process epochs are not pooled without evidence.
- **INV402-14:** Warm-up, changeover, maintenance, recovery and other process states are represented.
- **INV402-15:** Chronological order and time coverage are preserved.
- **INV402-16:** Dependence/autocorrelation is not silently replaced by independence.
- **INV402-17:** Control-chart family, statistic, subgroup, baseline and limit method are pinned.
- **INV402-18:** Control limits are not derived from product specification limits by semantic substitution.
- **INV402-19:** Control-limit recalculation preserves old baseline and change history.
- **INV402-20:** Signal rules and interpretation are explicit; no signal does not prove absence of change.
- **INV402-21:** A statistical signal does not establish a physical root cause.
- **INV402-22:** Special-cause exclusions require traceable rationale and immutable raw observations.
- **INV402-23:** Stability conclusion is scoped to the examined window, strata and model.
- **INV402-24:** Conventional stable-process capability claims require supported stability/predictability or an explicitly applicable alternate method.
- **INV402-25:** Cp/Cpk/Pp/Ppk and other index families are not interchangeable.
- **INV402-26:** Distribution assumptions and alternative methods are explicit.
- **INV402-27:** Multimodality, non-normality and tails are not hidden by automatic normal assumptions.
- **INV402-28:** Sample adequacy is method-specific; no universal minimum is invented.
- **INV402-29:** Within-subgroup and overall variation remain distinct.
- **INV402-30:** Capability estimates retain estimator, uncertainty/confidence interval and limitations.
- **INV402-31:** Capability report binds exact specification revision and characteristic.
- **INV402-32:** Sorting, feedback, rework and selective retention effects are disclosed.
- **INV402-33:** Multivariate joint acceptance is not inferred from marginal univariate indices.
- **INV402-34:** Machine performance is not generalized to complete process capability without evidence.
- **INV402-35:** Process changes create explicit epoch boundaries and trigger scoped reassessment.
- **INV402-36:** Historical study and index versions remain immutable and reproducible.
- **INV402-37:** Before/after difference is not automatically causal improvement.
- **INV402-38:** Benchmark comparisons require method/population/sampling comparability.
- **INV402-39:** Capability is not permanent and does not transfer by name alone.
- **INV402-40:** AL-402 does not calculate control limits or capability indices.
- **INV402-41:** AL-402 does not control, stop, adjust, sort, release or quarantine production.
- **INV402-42:** AL-402 does not infer regulatory/customer approval from a capability statement.
- **INV402-43:** Missing, conflicting or stale evidence yields bounded findings/abstention, not guessed stability or capability.
- **INV402-44:** Every verdict is scoped to exact process, characteristic, stratum, method, specification, time window and intended use.

## 8. Ten transient read-only projections

1. **ProcessIdentityAndEpochProjection:** process route, operation, machine/tool/program, material/recipe, site, shift and change epoch.
2. **CharacteristicAndSpecificationProjection:** measurand/attribute, geometry, units, tolerance limits and specification revision.
3. **ObservationLineageAndSamplingProjection:** item observations, chronology, subgrouping, sampling plan, missingness, selection and exclusions.
4. **MeasurementSystemApplicabilityProjection:** AL-400 receipts, calibration/measurement-system evidence, uncertainty and resolution.
5. **ProcessStateAndStratificationProjection:** warm-up, changeover, machine/cavity/shift/material strata, maintenance and regime transitions.
6. **TemporalDependenceProjection:** order, gaps, autocorrelation, seasonality, time trend and effective sample structure.
7. **ControlChartIntegrityProjection:** chart family, statistic, baseline, limits, signal rules, investigations and revisions.
8. **StabilityAndModelApplicabilityProjection:** stability claim, time window, distribution, assumptions and alternate time-dependent model.
9. **CapabilityPerformanceAndChangeProjection:** index family, estimator, within/overall variation, confidence, specification binding and process epoch.
10. **ProcessClaimIntegrityDossierProjection:** bounded verdicts, limitations, exclusions, authority boundaries and owner routes.

All projections are transient/read-only. They do not create a second manufacturing execution system, SPC database, metrology store, capability calculator or release ledger.

## 9. Verdict vocabulary

**Scope and observations**
- `PROCESS_SCOPE_PINNED`
- `PROCESS_EPOCH_MISSING`
- `CHARACTERISTIC_SPECIFICATION_MISMATCH`
- `SPECIFICATION_VERSION_STALE`
- `OBSERVATION_PROVENANCE_INCOMPLETE`
- `OBSERVATION_MEASUREMENT_BINDING_MISMATCH`
- `AL400_APPLICABILITY_UNSUPPORTED`
- `SAMPLING_PLAN_INCOMPLETE`
- `SELECTION_BIAS_RISK`
- `SUBGROUP_DESIGN_UNSUPPORTED`
- `PROCESS_STRATA_MIXED`
- `PROCESS_STATE_UNREPRESENTED`
- `TEMPORAL_COVERAGE_INCOMPLETE`
- `DEPENDENCE_ASSUMPTION_UNSUPPORTED`

**Stability and charts**
- `CONTROL_CHART_CONTRACT_PINNED`
- `CONTROL_LIMIT_SPECIFICATION_CONFLATION`
- `CONTROL_LIMIT_PROVENANCE_INCOMPLETE`
- `SIGNAL_RULES_UNDECLARED`
- `SIGNAL_INVESTIGATION_MISSING`
- `SPECIAL_CAUSE_EXCLUSION_UNJUSTIFIED`
- `STABILITY_SCOPE_SUPPORTED`
- `STABILITY_NOT_ESTABLISHED`
- `STABILITY_CLAIM_OVERREACH`
- `ALTERNATE_TIME_DEPENDENT_METHOD_REQUIRED`

**Capability and performance**
- `CAPABILITY_METHOD_SCOPE_SUPPORTED`
- `CAPABILITY_METHOD_SCOPE_UNSUPPORTED`
- `DISTRIBUTION_ASSUMPTION_UNSUPPORTED`
- `NONNORMAL_OR_MULTIMODAL_MODEL_UNRESOLVED`
- `SAMPLE_ADEQUACY_UNSUPPORTED`
- `WITHIN_OVERALL_VARIATION_CONFLATED`
- `CAPABILITY_ESTIMATE_UNCERTAINTY_MISSING`
- `SPECIFICATION_BINDING_MISMATCH`
- `MACHINE_PROCESS_SCOPE_CONFLATED`
- `MULTIVARIATE_JOINT_SCOPE_UNSUPPORTED`
- `PROCESS_CHANGE_REASSESSMENT_REQUIRED`
- `BENCHMARK_COMPARABILITY_UNSUPPORTED`

**Causality and authority**
- `CAUSAL_IMPROVEMENT_UNSUPPORTED`
- `DOWNSTREAM_AUTHORITY_OVERREACH`
- `PROCESS_CLAIM_NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts describe evidence quality for one process claim. They are not actual production status, root-cause findings, product acceptance, customer approval or permission to operate.

## 10. Mandatory abstention conditions

Return PROCESS_CLAIM_NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- process, characteristic, specification, epoch or target population cannot be pinned;
- measurement applicability is unknown or unsupported;
- sample selection, subgrouping or chronological coverage is materially incomplete;
- pooling combines unassessed strata;
- dependence or process-state changes invalidate the selected method;
- control-chart contract or baseline is missing;
- a stability claim is made without sufficient method evidence;
- conventional capability is asserted without stability/predictability or applicable alternate method;
- distribution, sample adequacy or index family is unsupported;
- measurement-system effects are material and unresolved;
- specification or process configuration changed after the study;
- capability report cannot be reproduced from pinned data/method;
- a process claim is used to authorize release/control action without authority.

## 11. Research-grounded principles and limitations

### 11.1 NIST/SEMATECH Engineering Statistics Handbook
NIST describes process capability as comparing an in-control process with specification limits using capability indices. Its handbook explains that common Cp/Cpk approaches rely on assumptions, including distributional assumptions, and that non-normal data require alternative treatment rather than blind application of normal indices.

**AL-402 implication:** a capability index is conditional on a process model and study design. The number alone cannot certify process capability.

### 11.2 NIST process stability guidance
NIST's process characterization material describes stability in terms of process behavior over time and uses graphical tools/control charts to assess it. Stability assessment precedes ordinary capability interpretation in the conventional workflow.

**AL-402 implication:** passing inspection or having no out-of-specification values does not establish statistical stability.

### 11.3 ISO 22514 series
ISO 22514-1 sets general capability/performance principles; ISO 22514-2:2026 addresses time-dependent process models, including cases where a process is not in statistical control; ISO 22514-5 addresses attribute characteristics; ISO 22514-6 multivariate characteristics; ISO 22514-7 measurement-process capability; ISO 22514-8 machine performance; ISO/TR 22514-9 geometrical specifications.

**AL-402 implication:** method selection must follow the actual data/characteristic/process structure. A univariate normal stable-process index is not a universal answer.

### 11.4 Limits
AL-402 does not:
- calculate Cp, Cpk, Pp, Ppk, control limits, yield, defect rates or confidence intervals;
- choose a distribution, transform data or remove outliers;
- infer physical root cause from statistical signals;
- declare process capable, certified or safe;
- adjust machines, alter recipes, stop lines, sort products or release lots;
- substitute for customer-specific, regulatory, sectoral or accredited methods.

## 12. Acceptance criteria

1. Exact process, characteristic, specification, epoch and study population are pinned.
2. Raw observation chronology, provenance, sampling and exclusions are auditable.
3. AL-400 measurement applicability and measurement-system evidence are consumed.
4. Process strata, subgroup design and time dependence are explicitly handled.
5. Control limits and specification limits remain distinct.
6. Stability conclusion is scoped and method-supported.
7. Capability method matches stability, distribution, characteristic and process scope.
8. Within/overall variation and index uncertainty are preserved.
9. Process changes invalidate unsupported transfer of earlier capability claims.
10. Causal improvement and downstream authority are not inferred from index values.

## 13. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
