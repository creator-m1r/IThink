# EXP-314 — AL-AR04-401 Measurement Decision-Rule & Conformity-Risk Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-401  
**Scenario count:** 84 (T314-001–T314-084)  
**Execution:** no fixtures created; no tests/benchmarks run; no independent validation performed; CI not run.

All outcomes are read-only assurance classifications. Scenarios do not select rules, calculate risk, accept/reject items, release products or authorize actions.

## A. Requirement and measurand scope
- **T314-001:** Exact item, scalar measurand and requirement revision are pinned → REQUIREMENT_SCOPE_PINNED.
- **T314-002:** Tolerance limit has no measurand definition → MEASURAND_SCOPE_MISMATCH.
- **T314-003:** Composite requirement is forced through a scalar rule → NONSCALAR_SCOPE_REQUIRES_OWNER_CONTRACT.
- **T314-004:** Requirement includes explicit lower and upper tolerance limits → PASS.
- **T314-005:** Boundary inclusivity is omitted → FAIL.
- **T314-006:** Requirement revision is obsolete at decision time → REQUIREMENT_VERSION_STALE.
- **T314-007:** Item family and jurisdiction match rule scope → PASS.
- **T314-008:** Unit conversion is pinned and dimensionally valid → PASS.
- **T314-009:** Process alarm threshold is substituted for contractual tolerance → FAIL.
- **T314-010:** Historical decision binds requirement revision effective at the time → HISTORICAL_VERSION_PINNED.

## B. Decision-rule identity and timing
- **T314-011:** Rule type, version, issuer and logic are explicit → DECISION_RULE_EXPLICIT_AND_VERSIONED.
- **T314-012:** No decision rule is declared → DECISION_RULE_MISSING.
- **T314-013:** Acceptance limit is silently assumed equal to tolerance limit → TOLERANCE_ACCEPTANCE_BOUNDARY_CONFLATED.
- **T314-014:** Rule is registered before measurement result is known → PASS.
- **T314-015:** Rule is changed after result inspection → RULE_CHANGED_AFTER_RESULT.
- **T314-016:** Rule change is separately governed and applies prospectively → PASS.
- **T314-017:** Rule has an explicit indeterminate outcome policy → PASS.
- **T314-018:** AL-401 invents a default decision rule → FAIL_AUTHORITY_BOUNDARY.
- **T314-019:** Rule's effective interval covers the decision timestamp → PASS.
- **T314-020:** Rule is transferred to another product family without approval → JURISDICTION_OR_TRANSFER_SCOPE_MISMATCH.

## C. Measurement and uncertainty binding
- **T314-021:** Measurement, item and measurand IDs match requirement → MEASUREMENT_BINDING_MATCH.
- **T314-022:** Measurement belongs to a different item → MEASUREMENT_BINDING_MISMATCH.
- **T314-023:** The exact AL-400 receipt supports the declared measurement and decision scope → AL400_APPLICABILITY_SUPPORTED.
- **T314-024:** The exact AL-400 receipt is unknown or not assessable for the declared scope → AL400_APPLICABILITY_NOT_ASSESSABLE.
- **T314-025:** Uncertainty report matches exact measurement/configuration → PASS.
- **T314-026:** Uncertainty report refers to another calibration/model → UNCERTAINTY_SCOPE_MISMATCH.
- **T314-027:** No uncertainty report is supplied → UNCERTAINTY_REPORT_MISSING.
- **T314-028:** Missing uncertainty is interpreted as zero → FAIL.
- **T314-029:** Standard and expanded uncertainty are distinguished → PASS.
- **T314-030:** Coverage factor is treated as universal coverage probability → COVERAGE_BASIS_INCOMPLETE.

## D. Method, dependence and coverage
- **T314-031:** Uncertainty method applicability is documented → PASS.
- **T314-032:** Nonlinear model uses an unvalidated linearized uncertainty result → UNCERTAINTY_METHOD_LIMITATION_UNRESOLVED.
- **T314-033:** Distribution propagation receipt is pinned where required → PASS.
- **T314-034:** Unknown covariance is assumed zero → DEPENDENCE_ASSUMPTION_UNSUPPORTED.
- **T314-035:** Known shared calibration dependency is retained → PASS.
- **T314-036:** Multi-output decision uses only marginal uncertainties while joint constraint matters → FAIL.
- **T314-037:** Coverage interval assumptions and degrees of freedom are explicit → PASS.
- **T314-038:** Uncertainty interval is mislabeled as deterministic bounds → FAIL.
- **T314-039:** Unit conversion and uncertainty scope are both version-pinned → PASS.
- **T314-040:** AL-401 recalculates uncertainty → FAIL_AUTHORITY_BOUNDARY.

## E. Guard-band geometry and acceptance intervals
- **T314-041:** Guard-band direction, sign, width and units are explicit → GUARD_BAND_CONTRACT_VALID.
- **T314-042:** Guard-band width is negative or inconsistent with limit ordering → GUARD_BAND_GEOMETRY_INVALID.
- **T314-043:** Lower and upper guard bands are independently specified → PASS.
- **T314-044:** Asymmetric tolerance is silently symmetrized → FAIL.
- **T314-045:** Acceptance interval is correctly constructed and inclusive/exclusive boundaries match rule → PASS.
- **T314-046:** Acceptance interval is empty or reversed → ACCEPTANCE_INTERVAL_INVALID.
- **T314-047:** Simple acceptance is described with residual risk disclosure → SIMPLE_ACCEPTANCE_RISK_DISCLOSED.
- **T314-048:** Simple acceptance is described as zero risk → FAIL.
- **T314-049:** Guarded acceptance is described as risk trade-off → GUARDED_ACCEPTANCE_TRADEOFF_DISCLOSED.
- **T314-050:** Guarded acceptance is described as eliminating all false acceptance → FAIL.

## F. Consumer and producer risk
- **T314-051:** Consumer risk has a defined item/population scope → PASS.
- **T314-052:** Producer risk has a separate definition → PASS.
- **T314-053:** Only consumer risk is discussed while producer-risk trade-off is hidden → FAIL.
- **T314-054:** Risk allocation is agreed by authorized parties → PASS.
- **T314-055:** Risk targets are missing required authority → RISK_ALLOCATION_NOT_AUTHORIZED.
- **T314-056:** Specific item risk is called global process risk → SPECIFIC_GLOBAL_RISK_CONFLATED.
- **T314-057:** Process-level risk uses representative/stable process evidence → PASS.
- **T314-058:** Process-level risk lacks process model or representativeness → PROCESS_MODEL_SCOPE_UNSUPPORTED.
- **T314-059:** Risk probability report lacks model/method/assumption provenance → RISK_CALCULATION_PROVENANCE_INCOMPLETE.
- **T314-060:** AL-401 calculates false acceptance probability → FAIL_AUTHORITY_BOUNDARY.

## G. Execution, precision, retest and override
- **T314-061:** Recorded result matches exact declared decision logic → DECISION_EXECUTION_MATCHES_RULE.
- **T314-062:** Recorded output contradicts the pinned rule → DECISION_EXECUTION_MISMATCH.
- **T314-063:** Rounded display value crosses a boundary while exact value does not → ROUNDING_BOUNDARY_RISK.
- **T314-064:** Exact precision and rounding history are preserved → PASS.
- **T314-065:** Retest policy and stopping rule are predeclared → PASS.
- **T314-066:** Retests continue until a passing result appears without policy → SELECTIVE_RETEST_RISK.
- **T314-067:** Retest policy is missing → RETEST_POLICY_UNDECLARED.
- **T314-068:** Operator override is separately recorded → OVERRIDE_SEPARATELY_RECORDED.
- **T314-069:** Override silently rewrites measurement outcome → FAIL.
- **T314-070:** Manual waiver has no authority evidence → AUTHORITY_EVIDENCE_MISSING.

## H. Transfer, authority and statement
- **T314-071:** Decision actor and delegation are valid for item/scope → PASS.
- **T314-072:** Technical correctness is treated as decision authority → AUTHORITY_EVIDENCE_MISSING.
- **T314-073:** Rule transfer across jurisdiction lacks approval → JURISDICTION_OR_TRANSFER_SCOPE_MISMATCH.
- **T314-074:** Contract, standard and effective interval are pinned → PASS.
- **T314-075:** Historical decision is replayed with later rule version → FAIL.
- **T314-076:** Item decision is generalized to entire production process → SPECIFIC_GLOBAL_RISK_CONFLATED.
- **T314-077:** Statement says "measured result accepted under rule" → PASS.
- **T314-078:** Statement claims true value is known exactly → CONFORMITY_WORDING_OVERREACH.

## I. Abstention and authority boundaries
- **T314-079:** Missing uncertainty prevents a supported conformity audit → ABSTAIN_REQUIRED.
- **T314-080:** Non-scalar requirement requires dedicated owner contract → NONSCALAR_SCOPE_REQUIRES_OWNER_CONTRACT.
- **T314-081:** Guard-band contract is ambiguous → NOT_ASSESSABLE.
- **T314-082:** Risk allocation lacks agreement and is material → RISK_ALLOCATION_NOT_AUTHORIZED.
- **T314-083:** AL-401 attempts to release/reject/quarantine an item → FAIL_AUTHORITY_BOUNDARY.
- **T314-084:** Complete dossier preserves requirement, measurement, uncertainty, rule, risk, execution, authority and statement scope → PASS.

## Coverage mapping

- T314-001–010: INV401-01–05, 29, 33–35.
- T314-011–020: INV401-06–08, 18, 33–34, 38.
- T314-021–030: INV401-09–13, 40–41, 43.
- T314-031–040: INV401-14–15, 27, 40, 42–43.
- T314-041–050: INV401-03–04, 16–20, 36.
- T314-051–060: INV401-21–27, 42–43.
- T314-061–070: INV401-28–31, 37, 43.
- T314-071–078: INV401-32–35, 39, 44.
- T314-079–084: INV401-10–11, 23, 27, 32, 37–44.

## Validation record

All 84 scenarios are authored validation plans, not executed tests. Fixtures NOT_CREATED. Runtime API/schema inspection NOT_STARTED. Tests NOT_CREATED/NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
