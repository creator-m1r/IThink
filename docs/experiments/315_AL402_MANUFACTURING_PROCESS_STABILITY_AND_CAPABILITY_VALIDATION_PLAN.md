# EXP-315 — AL-AR04-402 Manufacturing Process Stability & Capability Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-402  
**Scenario count:** 84 (T315-001–T315-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

Outcomes are read-only assurance classifications. PASS/FAIL below refer to the audit contract, not actual process acceptance, release or control action.

## A. Process, characteristic and specification identity
- **T315-001:** Exact process, operation, product family and characteristic are pinned → PROCESS_SCOPE_PINNED.
- **T315-002:** Machine or process epoch is missing → PROCESS_EPOCH_MISSING.
- **T315-003:** Capability report uses obsolete specification revision → SPECIFICATION_VERSION_STALE.
- **T315-004:** Characteristic definition and units match specification → PASS.
- **T315-005:** Control limits are substituted for specification limits → CONTROL_LIMIT_SPECIFICATION_CONFLATION.
- **T315-006:** Individual unit passes inspection but process stability is unassessed → STABILITY_NOT_ESTABLISHED.
- **T315-007:** Machine-only study is described as complete route capability → MACHINE_PROCESS_SCOPE_CONFLATED.
- **T315-008:** Measurement-process capability is described as manufacturing capability → FAIL.
- **T315-009:** Statistical stability is confused with controller/Lyapunov stability → FAIL.
- **T315-010:** Exact target population and site/shift scope are pinned → PASS.

## B. Observation provenance and sampling
- **T315-011:** Every observation retains item, timestamp, sequence, units and measurement ID → PASS.
- **T315-012:** Raw observations have incomplete provenance → OBSERVATION_PROVENANCE_INCOMPLETE.
- **T315-013:** AL-400 applicability is supported for all used observations → PASS.
- **T315-014:** Invalid/out-of-domain measurements are treated as valid → AL400_APPLICABILITY_UNSUPPORTED.
- **T315-015:** Sampling plan and selection mechanism are documented → PASS.
- **T315-016:** Only accepted products were sampled without disclosure → SELECTION_BIAS_RISK.
- **T315-017:** Rework and sorted items are excluded without lineage → FAIL.
- **T315-018:** Sampling time window omits known shift/changeover regime → TEMPORAL_COVERAGE_INCOMPLETE.
- **T315-019:** Missingness/censoring and gaps are disclosed → PASS.
- **T315-020:** A universal sample-size threshold is imposed without method justification → FAIL.

## C. Subgrouping, process states and stratification
- **T315-021:** Rational subgroup design matches study objective → PASS.
- **T315-022:** Subgroups combine different machines/cavities without evidence → SUBGROUP_DESIGN_UNSUPPORTED.
- **T315-023:** Material/tool/recipe strata are pooled without comparability → PROCESS_STRATA_MIXED.
- **T315-024:** Warm-up/changeover/maintenance states are represented → PASS.
- **T315-025:** Process state transitions are omitted → PROCESS_STATE_UNREPRESENTED.
- **T315-026:** Chronological ordering is preserved → PASS.
- **T315-027:** Duplicated timestamps or sequence resets are not reconciled → FAIL.
- **T315-028:** Autocorrelation is assumed absent without assessment → DEPENDENCE_ASSUMPTION_UNSUPPORTED.
- **T315-029:** Irregular sampling intervals are handled by declared method → PASS.
- **T315-030:** A process epoch is silently pooled with a later configuration → FAIL.

## D. Control-chart and stability evidence
- **T315-031:** Chart type/statistic/subgroup/baseline are pinned → CONTROL_CHART_CONTRACT_PINNED.
- **T315-032:** Control limits lack data-window/estimator provenance → CONTROL_LIMIT_PROVENANCE_INCOMPLETE.
- **T315-033:** Specification limits are used as chart control limits → CONTROL_LIMIT_SPECIFICATION_CONFLATION.
- **T315-034:** Signal rules are explicitly declared → PASS.
- **T315-035:** Signal rules are omitted → SIGNAL_RULES_UNDECLARED.
- **T315-036:** A signal has no investigation record → SIGNAL_INVESTIGATION_MISSING.
- **T315-037:** A chart signal is treated as proof of a physical root cause → FAIL.
- **T315-038:** No chart signal is treated as proof that no change occurred → STABILITY_CLAIM_OVERREACH.
- **T315-039:** Special-cause exclusion has documented evidence and approval → PASS.
- **T315-040:** Observations are deleted after signal without preserved raw data → SPECIAL_CAUSE_EXCLUSION_UNJUSTIFIED.

## E. Capability method and model assumptions
- **T315-041:** Conventional capability follows supported stability/predictability assessment → PASS.
- **T315-042:** Cpk is asserted for unstable process without applicable alternate method → ALTERNATE_TIME_DEPENDENT_METHOD_REQUIRED.
- **T315-043:** Time-dependent method is declared and scoped to its data model → PASS.
- **T315-044:** Cp and Cpk are reported as interchangeable → FAIL.
- **T315-045:** Ppk and Cpk are conflated → FAIL.
- **T315-046:** Within-subgroup and overall variation are separately defined → PASS.
- **T315-047:** Distribution assumption has no supporting evidence → DISTRIBUTION_ASSUMPTION_UNSUPPORTED.
- **T315-048:** Multimodal data are forced into one normal model without justification → NONNORMAL_OR_MULTIMODAL_MODEL_UNRESOLVED.
- **T315-049:** Non-normal alternative method is declared and justified → PASS.
- **T315-050:** Attribute data are processed with continuous-variable indices without method contract → CAPABILITY_METHOD_SCOPE_UNSUPPORTED.

## F. Sample adequacy, uncertainty and specification binding
- **T315-051:** Sample/effective sample adequacy follows the selected method → PASS.
- **T315-052:** Independent sample size is inflated by autocorrelation → SAMPLE_ADEQUACY_UNSUPPORTED.
- **T315-053:** Index estimator and confidence interval are pinned → PASS.
- **T315-054:** Point estimate is reported as exact population truth → CAPABILITY_ESTIMATE_UNCERTAINTY_MISSING.
- **T315-055:** Capability report binds exact specification revision → PASS.
- **T315-056:** Capability report uses wrong characteristic or units → SPECIFICATION_BINDING_MISMATCH.
- **T315-057:** Measurement uncertainty materially exceeds process variation but is ignored → FAIL.
- **T315-058:** Measurement uncertainty is subtracted from process variation without validated model → FAIL.
- **T315-059:** Multivariate acceptance relies on marginal indices alone → MULTIVARIATE_JOINT_SCOPE_UNSUPPORTED.
- **T315-060:** Geometric specification is treated as simple scalar tolerance without applicable method → CAPABILITY_METHOD_SCOPE_UNSUPPORTED.

## G. Change, sorting, causal inference and comparison
- **T315-061:** Tool/recipe/material change creates a new process epoch → PASS.
- **T315-062:** Old capability index is transferred after unassessed process change → PROCESS_CHANGE_REASSESSMENT_REQUIRED.
- **T315-063:** Sorting/rework/feedback effect is disclosed → PASS.
- **T315-064:** Selective retention hides rejected/reworked output → SELECTION_BIAS_RISK.
- **T315-065:** Machine performance is bridged to route capability by a scoped study → PASS.
- **T315-066:** Before/after index improvement is claimed causal without confounder assessment → CAUSAL_IMPROVEMENT_UNSUPPORTED.
- **T315-067:** Two indices are compared with different sampling/index definitions → BENCHMARK_COMPARABILITY_UNSUPPORTED.
- **T315-068:** Process change is documented with authorization and validation reference → PASS.
- **T315-069:** Capability report is reused for a different product family without validation → PROCESS_CHANGE_REASSESSMENT_REQUIRED.
- **T315-070:** A favorable index automatically reduces inspection or changes production rate → DOWNSTREAM_AUTHORITY_OVERREACH.

## H. Claim wording and authority
- **T315-071:** Stability statement includes process stratum, method and time window → PASS.
- **T315-072:** "Stable" is used to mean "all sampled items passed" → STABILITY_CLAIM_OVERREACH.
- **T315-073:** "Capable" is used without specification and model binding → CAPABILITY_METHOD_SCOPE_UNSUPPORTED.
- **T315-074:** Process performance is reported as process capability without method justification → FAIL.
- **T315-075:** Statistical signal is reported as proven root cause → FAIL.
- **T315-076:** Capability statement is treated as customer/regulatory approval → DOWNSTREAM_AUTHORITY_OVERREACH.
- **T315-077:** Exact scope and limitations are included in claim wording → PASS.
- **T315-078:** Process claim is transferred to new site/shift with no evidence → PROCESS_STRATA_MIXED.

## I. Abstention and authority boundaries
- **T315-079:** Missing process identity/specification prevents assessment → PROCESS_CLAIM_NOT_ASSESSABLE.
- **T315-080:** Measurement applicability is unknown for critical observations → ABSTAIN_REQUIRED.
- **T315-081:** Sampling/temporal coverage cannot support the stated population → ABSTAIN_REQUIRED.
- **T315-082:** Stability evidence is insufficient but capability claim is asserted → STABILITY_NOT_ESTABLISHED.
- **T315-083:** AL-402 attempts to stop/adjust/release production → FAIL_AUTHORITY_BOUNDARY.
- **T315-084:** Complete dossier preserves scope, data, sampling, stability, capability, change, limitations and authority → PASS.

## Coverage mapping

- T315-001–010: INV402-01–06, 31, 34, 41–44.
- T315-011–020: INV402-07–11, 15, 28, 32, 43.
- T315-021–030: INV402-12–16, 35–36, 43.
- T315-031–040: INV402-17–23, 40, 43.
- T315-041–050: INV402-24–29, 40, 43.
- T315-051–060: INV402-28–33, 40, 43.
- T315-061–070: INV402-34–39, 41–42.
- T315-071–078: INV402-04, 23–24, 34, 37–39, 42–44.
- T315-079–084: INV402-01, 08, 10, 23–24, 40–44.

## Validation record

All 84 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
