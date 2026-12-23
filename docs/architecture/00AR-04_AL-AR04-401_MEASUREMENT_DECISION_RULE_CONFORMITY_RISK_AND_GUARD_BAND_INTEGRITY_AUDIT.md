# AL-AR04-401 — Measurement Decision-Rule, Conformity-Risk & Guard-Band Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-400 · **Type:** read-only cross-owner decision-rule assurance audit  
**Research dossier:** 100 · **Validation plan:** EXP-314 (84 scenarios)  
**Maturity:** L1 specification. No decision-rule selector, conformity calculator, acceptance authority, risk-acceptance mechanism, calibration engine or live quality gate is implemented or claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-401 audits whether a conformity or threshold decision based on a measurement is traceably derived from:
- the exact requirement/specification and its tolerance limits;
- the exact measurement result and its uncertainty statement;
- the measurement-domain applicability evidence from AL-400;
- an explicitly declared decision rule and acceptance limits;
- the intended allocation of decision risks;
- the authorized decision owner and the decision's scope.

The core question:

**Is this accept/reject, conforming/nonconforming, pass/fail or threshold classification justified by the exact measurement uncertainty and a predeclared, applicable, authorized decision rule—or is the system silently treating a measured value as if it were the true value?**

AL-401 is a read-only audit. It does not choose acceptance limits, calculate probabilities of false decisions, set guard bands, decide risk appetite, accept residual risk, release a product or authorize deployment.

## 2. Scope and canonical owners

| Owner | Canonical responsibility | AL-401 boundary |
|---|---|---|
| AL-114 | Sensor profile, calibration, signal quality, measurement result/uncertainty | Consumes owner-issued result and uncertainty; never recomputes |
| AL-400 | Measurement validity envelope and actual operating-domain applicability | Requires AL-400 scoped applicability; does not repeat physical-domain checks |
| AL-107 | Uncertainty, ignorance, epistemic risk and communication governance | Consumes uncertainty types and ignorance; does not redefine them |
| AL-080 | Cognitive decision-making under uncertainty, risk-sensitive decision rules, irreversible-harm governance | Consumes owner-declared policy and decision authority; AL-401 does not select policy |
| AL-386 | Evidence-to-decision governance, risk acceptance and deployment transition | Consumes authorization/decision records; does not approve |
| AL-186.13/.18/.19/.20 | First-order covariance propagation, unit normalization, multi-output covariance and sparse dependency representation | Consumes exact calculation/uncertainty artifacts; no duplicate calculator |
| AL-343 | Cross-level representation continuity, including preservation of uncertainty and epistemic status | Consumes transition audit receipts; no duplicate representation audit |
| AL-340 | Claim/evidence lineage and epistemic status continuity | Consumes exact claim and source lineage |
| AL-054 / AL-239 | Evidence synthesis, study/replication assessment and confidence calibration | Retain synthesis/statistical independence authority |
| AL-326 | Knowledge applicability and invariant governance | Retains applicability/abstraction decision authority |

**AL-401 owns only:** read-only assurance that a declared measurement-based conformity decision rule is internally explicit, bound to the exact measurement and requirement, uncertainty-aware, risk-interpretable, temporally valid, and authorized for its declared scope.

### 2.1 Explicit scope restriction

JCGM 106:2012 describes conformity assessment for an item characterized by a sufficiently specified scalar measurand, one or two tolerance limits, and a measurement result consistent with GUM principles. AL-401 treats this as the reference scope for its metrology-specific audit.

Multivariate, composite, sequential, process-capability, categorical, safety-integrity, legal, medical or regulatory decision contexts require their own owner-supplied contracts and validation. AL-401 must not silently generalize scalar conformity rules to them.

### 2.2 Explicit non-duplication

- AL-400 answers whether the measurement is applicable under actual conditions. AL-401 starts only after receiving that scoped result.
- AL-186 engines calculate specific uncertainty quantities from supplied models. AL-401 checks that the decision consumes the exact applicable report; it does not calculate uncertainty.
- AL-080 chooses among decision principles according to goals and risk governance. AL-401 checks a declared rule; it does not choose it.
- AL-386 verifies authority and risk acceptance for consequential transitions. AL-401 reports whether a decision-rule package is fit for owner review; it cannot authorize release.
- AL-343 checks uncertainty continuity through representation transitions. AL-401 checks the final conformity decision boundary and the consequences of the declared rule.
- AL-054 and AL-239 retain authority for statistical evidence synthesis, replication and independence assessment. AL-401 does not derive risk probabilities from duplicated or dependent studies.

## 3. Architectural gap

A measurement result can be correctly measured, valid within its operating domain and accompanied by an uncertainty statement—and still be used in an invalid conformity decision.

Examples:
1. A measured value is compared directly with a tolerance limit as though it were the unknown true value.
2. A decision is made without naming the decision rule.
3. The acceptance limit is silently assumed equal to the tolerance limit.
4. A guard band is described but its width, sign, units or governing agreement are missing.
5. A guard band is chosen after seeing the measurement result.
6. The uncertainty value belongs to another sensor, configuration, measurand, range or condition.
7. Expanded uncertainty is used without its coverage factor or distributional basis.
8. Coverage probability is inferred from a coverage factor without supporting assumptions.
9. A rule reduces consumer risk while silently increasing producer risk.
10. The decision owner and affected party have not agreed how incorrect-decision risks are allocated.
11. A simple acceptance rule is presented as zero-risk acceptance.
12. A guarded acceptance rule is presented as eliminating all false acceptance.
13. A result near a limit is reported as unequivocal despite substantial probability mass on both sides.
14. A result is declared nonconforming merely because the uncertainty interval crosses a limit, even though the declared rule does not prescribe that conclusion.
15. A one-sided rule is used for a two-sided tolerance.
16. A symmetric guard band is imposed on asymmetric tolerances without justification.
17. The specification limit and internal process-control threshold are conflated.
18. A contractual tolerance is replaced by a machine alarm threshold.
19. A measured property is outside the measurement validity domain but still triggers automatic acceptance/rejection.
20. A missing uncertainty report is interpreted as zero uncertainty.
21. An uncertainty interval is treated as a confidence interval, prediction interval or deterministic bound without basis.
22. A k=2 expanded uncertainty is assumed to imply a fixed coverage probability for every distribution and effective degrees of freedom.
23. Correlated input quantities are treated as independent upstream, yielding a mis-scoped decision uncertainty.
24. A multivariate or multi-output covariance is collapsed to marginal intervals even though the decision depends on joint conditions.
25. A conformity rule is transferred to a new product family, process, material, instrument or jurisdiction without authorization.
26. A rule revision is applied retroactively to historical decisions.
27. A decision is evaluated using rounded display values instead of the exact retained result.
28. Unit conversion or rounding changes a boundary comparison.
29. A decision rule uses a stale tolerance specification.
30. An item-level decision is confused with a statement about the whole production process.
31. A process distribution is used without adequate representativeness or temporal stability evidence.
32. Consumer/producer risk is reported without specifying which population, item, process or prior distribution it refers to.
33. A risk estimate is presented as objective when it depends on an agreed loss function or prior distribution.
34. The system hides an indeterminate zone by forcing binary output.
35. An operator override is not separately recorded from the calculated/derived conformity outcome.
36. A model-generated explanation claims the product is compliant although only the measurement result met the acceptance interval.

## 4. Core distinctions

1. **Specification/tolerance limit:** requirement boundary defining the property values considered conforming.
2. **Acceptance limit:** boundary applied to the measured result under a particular decision rule.
3. **Acceptance interval:** range of measured values accepted by that rule.
4. **Guard band:** separation between a tolerance limit and an acceptance limit; direction and width must be explicit.
5. **Decision rule:** documented rule describing how measurement result and uncertainty are used to make a conformity statement.
6. **Simple acceptance:** a rule in which the acceptance limit coincides with the tolerance limit; it does not imply zero decision risk.
7. **Guarded acceptance:** an acceptance limit placed inside the tolerance interval to reduce a selected risk, generally at the expense of another risk.
8. **False acceptance / consumer's risk:** accepting a nonconforming item under the specified risk model.
9. **False rejection / producer's risk:** rejecting a conforming item under the specified risk model.
10. **Specific risk:** risk associated with the particular measured item and result, conditional on the adopted model/knowledge.
11. **Global risk:** risk associated with a process/population and the decision procedure, conditional on the process and measurement models.
12. **Coverage interval:** interval associated with a stated coverage probability and uncertainty model; not automatically a deterministic range of possible true values.
13. **Measurement uncertainty:** uncertainty attached to the measurement result; not a product tolerance and not a decision rule.
14. **Process variation:** distribution of item properties in a production process; not the same as measurement uncertainty.
15. **Indeterminate outcome:** a rule-defined result that cannot be classified as accepted/rejected from current evidence without further procedure.
16. **Operator override:** an independent human/authority action, not a rewrite of the measurement result or rule output.
17. **Decision authority:** named owner allowed to issue a decision in the declared context; technical evidence alone does not grant authority.

## 5. Formal audit inputs

**Requirement specification**
`R = (requirement_id, item_scope, measurand_id, definition, units, lower_tolerance, upper_tolerance, inclusivity, reference_conditions, specification_version, issuer, effective_interval)`

**Measurement result**
`M = (measurement_id, item_id, measurand_ref, value, units, uncertainty_ref, coverage_statement, calibration_ref, AL400_applicability_ref, exact_precision, rounding_history, timestamp, source_epoch)`

**Decision-rule contract**
`D = (rule_id, rule_version, rule_type, requirement_ref, acceptance_lower, acceptance_upper, guard_band_lower, guard_band_upper, uncertainty_usage, coverage_basis, decision_logic, indeterminate_policy, exceptions, effective_interval, agreed_parties, approval_refs)`

**Risk allocation declaration**
`Q = (risk_model_id, risk_scope, consumer_risk_definition, producer_risk_definition, prior_or_process_model, loss_assumptions, target_risk_constraints, tradeoff_statement, owner, approval_refs, validity_interval)`

**Decision record**
`J = (decision_id, item_id, measurement_ref, requirement_ref, rule_ref, risk_model_ref, evaluated_inputs, output, reason_codes, authority_ref, override_ref, timestamp, lineage)`

These are audit input shapes, not replacement canonical schemas. The owners retain their schemas, records, decision rights and persistence authority.

## 6. End-to-end decision-rule audit

1. Pin exact item, measurand, requirement version, measurement record, uncertainty report, AL-400 applicability receipt and decision rule.
2. Verify that the measurement's physical and calibration domain is applicable to the item and decision context.
3. Verify units, quantity definition, reference conditions, tolerance inclusivity and exact precision.
4. Identify whether the requirement is scalar and within the declared applicability of the rule; otherwise require an owner-specific contract.
5. Retrieve decision-rule version, type, effective interval, issuer, approvals and agreed parties.
6. Separate tolerance limits from acceptance limits and guard-band boundaries.
7. Check direction, sign, width, symmetry/asymmetry, units and exact relationship of every guard band to the tolerance interval.
8. Verify that the rule existed before the measured result was known, or that a justified prospective change process is documented.
9. Bind uncertainty to exact measurement, measurand, instrument/configuration, calibration, operating conditions, model and time.
10. Verify the uncertainty representation: standard/expanded uncertainty, interval/distribution/set, coverage factor, coverage probability, degrees of freedom and assumptions as applicable.
11. Check whether the declared rule requires uncertainty directly, a coverage interval, a distribution, a bound or a risk model.
12. Check whether the uncertainty method is appropriate for the model and domain; consume AL-186/AL-400 owner reports without recalculation.
13. Check for dependence/covariance and shared uncertainty components; do not assume independence or zero covariance.
14. Reconstruct the exact declared decision logic from pinned values and version; do not substitute a generic rule.
15. Verify boundary inclusivity, rounding, numeric representation, comparison precision and handling of exact equality.
16. Check whether simple acceptance, guarded acceptance, guarded rejection, conditional acceptance or an indeterminate zone is explicitly defined.
17. Check consumer/producer risk terminology and allocation; ensure reducing one is not described as reducing both automatically.
18. If risk probabilities are supplied, pin the item/process prior, measurement model, population, assumptions and evaluation method.
19. Distinguish item-specific risk from process/global risk.
20. Check whether process stability and representativeness are required for any process-level statement.
21. Compare decision output with the rule's own expected outcome, preserving the original measured result and uncertainty.
22. Detect operator overrides, manual retests, waivers, deviations and exceptions as separate authority events.
23. Check whether the decision is within the rule's item class, product family, jurisdiction, contract and temporal scope.
24. Verify that downstream wording does not upgrade "measured result accepted" into "true value known" or "zero risk".
25. Emit read-only audit findings and route policy, metrology, risk and authority gaps to their canonical owners.

## 7. Algorithms AL401.01–AL401.36

### AL401.01 — Pin conformity decision case
Bind exact item, measurand, requirement, measurement, uncertainty, AL-400 receipt, rule, risk model and decision record.

### AL401.02 — Verify requirement identity and scope
Check exact specification issuer, revision, effective interval, item family, property, units, reference conditions and applicability.

### AL401.03 — Verify scalar measurand contract
Check whether the decision context satisfies the scalar-measurand assumptions of the adopted conformity framework; route multivariate/complex contexts to a dedicated owner contract.

### AL401.04 — Separate tolerance and acceptance boundaries
Resolve tolerance limits and acceptance limits as different typed values, with separate owner and semantics.

### AL401.05 — Verify tolerance semantics
Check lower/upper limits, inclusivity, units, reference conditions, nominal value, asymmetry and version.

### AL401.06 — Verify decision-rule declaration
Require explicit rule type, version, logic, issuer, effective interval and declared use; no inferred default rule.

### AL401.07 — Verify prospective rule registration
Check that the decision rule and acceptance limits were fixed before result inspection or that a separately governed change is documented.

### AL401.08 — Verify measurement-to-rule binding
Match item, measurand, instrument, configuration, calibration, environment, timestamp, source epoch and exact measurement ID.

### AL401.09 — Verify AL-400 applicability receipt
Require an AL-400 result compatible with the intended measurement claim; block unsupported use of out-of-domain or not-assessable measurements.

### AL401.10 — Verify uncertainty artifact binding
Check that the uncertainty report refers to the exact measurement result, model, input data, calibration and operating conditions.

### AL401.11 — Classify uncertainty representation
Distinguish standard uncertainty, expanded uncertainty, coverage interval, probability distribution, bounded set, qualitative uncertainty and unknown.

### AL401.12 — Verify coverage statement
Check coverage factor, coverage probability, degrees of freedom, distributional assumptions and report wording; do not infer probability from a factor alone.

### AL401.13 — Verify uncertainty-method applicability
Consume owner evidence on linearization, Monte Carlo/distribution propagation, nonlinearity and model domain; flag method limitations without recalculation.

### AL401.14 — Verify dependence and covariance assumptions
Check AL-186.20 sparse covariance/dependency evidence and upstream shared components; unknown edges remain unknown, not zero.

### AL401.15 — Verify guard-band geometry
Check direction, sign, width, units, tolerance/acceptance relation and lower/upper side independently.

### AL401.16 — Verify asymmetric tolerance handling
Ensure unequal lower/upper tolerances and asymmetric uncertainty are not silently replaced by symmetric assumptions.

### AL401.17 — Verify acceptance interval construction
Reconstruct the interval from the pinned rule contract and verify inclusivity, boundary ordering and empty/overlapping intervals.

### AL401.18 — Verify simple acceptance semantics
Ensure coincident acceptance/tolerance limits are not described as risk-free and any uncertainty-acceptability condition is explicit.

### AL401.19 — Verify guarded acceptance semantics
Check that guard-band use is correctly described as a risk trade-off, not elimination of decision errors.

### AL401.20 — Verify guarded rejection and indeterminate zones
Check that rejection-side guard bands and indeterminate regions are explicitly specified where used; do not invent a third state.

### AL401.21 — Verify consumer-risk definition
Check that risk of accepting a nonconforming item is defined for the exact decision context and population.

### AL401.22 — Verify producer-risk definition
Check that risk of rejecting a conforming item is defined separately from consumer risk.

### AL401.23 — Verify risk-allocation agreement
Check documented agreement/authority for the trade-off, including affected parties, target risk constraints, exceptions and review interval.

### AL401.24 — Distinguish specific and global risk
Check whether supplied risk statements refer to one item/measurement or to a production process/population; reject scope substitution.

### AL401.25 — Verify process-model assumptions
If process-level risk is claimed, inspect process distribution, representativeness, stability, selection, sample coverage and temporal regime evidence.

### AL401.26 — Verify risk calculation provenance
Pin model, distribution, inputs, software, method, version, assumptions and validation; AL-401 does not calculate risk probabilities.

### AL401.27 — Verify decision logic execution trace
Compare recorded inputs and output with the exact rule version, retaining execution evidence and discrepancies.

### AL401.28 — Verify numeric precision and rounding
Check whether exact stored values or display-rounded values were used; detect unit, floating-point, decimal and equality-boundary effects.

### AL401.29 — Verify repeated measurement and retest policy
Check predeclared retest, averaging, selection, stopping and escalation rules; prevent selective retesting until a pass appears.

### AL401.30 — Verify operator override separation
Represent human waiver, concession, exception, retest or override as a distinct authorized event; never rewrite the calculated result.

### AL401.31 — Verify decision authority and approvals
Consume AL-386/owner records; check actor, role, delegation, item scope, expiry and authority evidence without issuing approval.

### AL401.32 — Verify transfer and jurisdiction scope
Check product family, process, site, contract, regulation, jurisdiction, method and effective period; no silent transfer of decision rules.

### AL401.33 — Verify historical rule and measurement versions
Bind historical decision to the exact requirement, measurement, uncertainty, rule and risk-model versions effective at the time.

### AL401.34 — Audit conformity statement wording
Distinguish measured-value acceptance, conformity decision under a rule, uncertainty statement, risk statement and actual knowledge of true value.

### AL401.35 — Assemble decision-rule discrepancy dossier
Aggregate binding failures, rule ambiguities, uncertainty mismatches, guard-band issues, risk-allocation gaps, overrides and authority discrepancies.

### AL401.36 — Emit bounded decision-rule integrity verdict
Return exact decision scope, pinned records, rule semantics, uncertainty applicability, risk interpretation, findings, owner routes and non-claims.

## 8. Invariants INV401-01–INV401-44

- **INV401-01:** Every audit pins exact item, measurand, requirement, measurement, uncertainty, rule, risk model and decision.
- **INV401-02:** Requirement identity, revision and effective interval are explicit.
- **INV401-03:** Tolerance limits and acceptance limits are distinct typed entities.
- **INV401-04:** Tolerance inclusivity, units and reference conditions are explicit.
- **INV401-05:** Scalar conformity rules are not silently generalized to multivariate or composite requirements.
- **INV401-06:** Decision-rule type, version, issuer and logic are explicit.
- **INV401-07:** No default decision rule is inferred from a numeric limit.
- **INV401-08:** Rule changes after result observation require separate prospective governance and immutable history.
- **INV401-09:** Measurement identity and uncertainty report match the exact item and measurand.
- **INV401-10:** Measurement-domain applicability from AL-400 is a prerequisite; invalid/unknown applicability is not silently accepted.
- **INV401-11:** Missing uncertainty is UNKNOWN, never zero.
- **INV401-12:** Standard uncertainty, expanded uncertainty, coverage interval and distribution remain distinct.
- **INV401-13:** Coverage factor alone does not establish a universal coverage probability.
- **INV401-14:** Uncertainty-method limitations remain attached to the decision.
- **INV401-15:** Dependence and covariance are not assumed zero without evidence.
- **INV401-16:** Guard-band sign, direction, width, units and tolerance relation are explicit.
- **INV401-17:** Asymmetric tolerance/uncertainty is not silently symmetrized.
- **INV401-18:** Acceptance interval boundaries and equality behavior are explicit.
- **INV401-19:** Simple acceptance is not described as zero-risk acceptance.
- **INV401-20:** Guarded acceptance is not described as eliminating all false acceptance.
- **INV401-21:** Guard-band changes can trade consumer risk against producer risk; both are separately represented.
- **INV401-22:** Consumer risk and producer risk retain distinct definitions.
- **INV401-23:** Risk allocation requires documented authority/agreement appropriate to context.
- **INV401-24:** Specific item risk and global/process risk are never conflated.
- **INV401-25:** Process-level risk claims require process-model scope and representativeness evidence.
- **INV401-26:** Risk probability claims retain model, assumptions, population, method and validation provenance.
- **INV401-27:** AL-401 does not calculate risk probabilities or select risk targets.
- **INV401-28:** Recorded decision output is compared with the exact declared rule, not a generic replacement.
- **INV401-29:** Exact stored precision and rounding history are preserved.
- **INV401-30:** Retest, averaging, stopping and selection rules are predeclared and auditable.
- **INV401-31:** Operator override is separate from measurement and rule-derived outcome.
- **INV401-32:** Decision authority is verified from owner records, never inferred from technical correctness.
- **INV401-33:** Transfer across products, sites, methods, contracts or jurisdictions requires explicit authority and evidence.
- **INV401-34:** Historical decisions retain the versions effective at their original time.
- **INV401-35:** A conformity statement does not claim direct knowledge of an unknowable true value.
- **INV401-36:** An indeterminate state is retained if the declared rule defines one; AL-401 never invents it.
- **INV401-37:** A decision audit finding does not itself accept, reject, release, quarantine or modify an item.
- **INV401-38:** AL-401 does not choose or revise the decision rule; AL-080 and authorized policy owners retain that authority.
- **INV401-39:** AL-401 does not accept residual risk or issue operational/deployment permission; AL-386 and authorized actors retain authority.
- **INV401-40:** AL-401 consumes AL-114/186 uncertainty records and never recalculates uncertainty.
- **INV401-41:** AL-401 consumes AL-400 domain verdicts and never repeats calibration/domain assessment.
- **INV401-42:** Evidence dependence, synthesis and replication judgments remain with canonical owners.
- **INV401-43:** Missing, conflicting or stale evidence yields bounded findings/abstention, not a guessed binary verdict.
- **INV401-44:** Every verdict is scoped to the exact item, measurand, requirement, rule version, time and intended decision use.

## 9. Ten transient read-only projections

1. **RequirementAndToleranceProjection:** exact requirement, measurand, limits, units, inclusivity, version and scope.
2. **MeasurementAndUncertaintyBindingProjection:** measurement ID, AL-400 applicability, uncertainty artifact, model and calibration binding.
3. **DecisionRuleContractProjection:** rule type/version, issuer, decision logic, effective interval and approval refs.
4. **AcceptanceAndGuardBandGeometryProjection:** tolerance vs acceptance limits, lower/upper guard bands, direction, width and boundary semantics.
5. **UncertaintyMethodApplicabilityProjection:** uncertainty form, coverage statement, distribution assumptions, covariance and method limitations.
6. **ConsumerProducerRiskProjection:** risk definitions, specific/global scope, model assumptions and trade-off.
7. **DecisionExecutionTraceProjection:** exact evaluated values, precision, rule execution, output and discrepancies.
8. **RetestOverrideAndExceptionProjection:** repeated measurements, stopping/selection rules, waivers, overrides and separate authority events.
9. **DecisionAuthorityAndTemporalScopeProjection:** actor, delegation, approvals, jurisdiction, effective period and historical version binding.
10. **ConformityDecisionIntegrityDossierProjection:** integrated findings, abstentions, owner routes, risk semantics and non-claims.

All projections are transient/read-only. They do not create a second requirements database, uncertainty engine, risk registry, rule registry or approval ledger.

## 10. Verdict vocabulary

**Requirement and rule**
- `REQUIREMENT_SCOPE_PINNED`
- `REQUIREMENT_VERSION_STALE`
- `MEASURAND_SCOPE_MISMATCH`
- `SCALAR_RULE_SCOPE_SUPPORTED`
- `NONSCALAR_SCOPE_REQUIRES_OWNER_CONTRACT`
- `DECISION_RULE_EXPLICIT_AND_VERSIONED`
- `DECISION_RULE_MISSING`
- `RULE_CHANGED_AFTER_RESULT`
- `TOLERANCE_ACCEPTANCE_BOUNDARY_CONFLATED`

**Measurement and uncertainty**
- `MEASUREMENT_BINDING_MATCH`
- `MEASUREMENT_BINDING_MISMATCH`
- `AL400_APPLICABILITY_SUPPORTED`
- `AL400_APPLICABILITY_NOT_ASSESSABLE`
- `UNCERTAINTY_REPORT_MISSING`
- `UNCERTAINTY_SCOPE_MISMATCH`
- `COVERAGE_BASIS_INCOMPLETE`
- `UNCERTAINTY_METHOD_LIMITATION_UNRESOLVED`
- `DEPENDENCE_ASSUMPTION_UNSUPPORTED`

**Acceptance and risk**
- `GUARD_BAND_CONTRACT_VALID`
- `GUARD_BAND_GEOMETRY_INVALID`
- `ACCEPTANCE_INTERVAL_INVALID`
- `SIMPLE_ACCEPTANCE_RISK_DISCLOSED`
- `GUARDED_ACCEPTANCE_TRADEOFF_DISCLOSED`
- `CONSUMER_RISK_SCOPE_UNDEFINED`
- `PRODUCER_RISK_SCOPE_UNDEFINED`
- `RISK_ALLOCATION_NOT_AUTHORIZED`
- `SPECIFIC_GLOBAL_RISK_CONFLATED`
- `PROCESS_MODEL_SCOPE_UNSUPPORTED`
- `RISK_CALCULATION_PROVENANCE_INCOMPLETE`

**Execution and authority**
- `DECISION_EXECUTION_MATCHES_RULE`
- `DECISION_EXECUTION_MISMATCH`
- `ROUNDING_BOUNDARY_RISK`
- `RETEST_POLICY_UNDECLARED`
- `SELECTIVE_RETEST_RISK`
- `OVERRIDE_SEPARATELY_RECORDED`
- `AUTHORITY_EVIDENCE_MISSING`
- `JURISDICTION_OR_TRANSFER_SCOPE_MISMATCH`
- `HISTORICAL_VERSION_PINNED`
- `CONFORMITY_WORDING_OVERREACH`
- `INDETERMINATE_BY_DECLARED_RULE`
- `NOT_ASSESSABLE`
- `ABSTAIN_REQUIRED`
- `FAIL_AUTHORITY_BOUNDARY`

Verdicts are evidence classifications for one decision scope. They are not actual acceptance/rejection, certification, risk acceptance, release authorization or a legal/regulatory determination.

## 11. Mandatory abstention conditions

Return NOT_ASSESSABLE or ABSTAIN_REQUIRED when:
- requirement or tolerance version cannot be pinned;
- the measurand is ambiguous or outside the declared scalar rule scope;
- measurement is out-of-domain, unknown or not assessable under AL-400;
- uncertainty report is missing, mismatched or unsupported for the exact measurement;
- coverage probability or distributional assumptions are asserted without basis;
- dependence/covariance assumptions materially affect the decision and remain unknown;
- decision rule is missing, retrospective or not authorized;
- acceptance/tolerance boundaries or guard-band geometry are ambiguous;
- risk allocation is required but no authorized agreement is present;
- process-level risk is claimed without process model/representativeness;
- retest/override/exception history is incomplete;
- exact precision, rounding or unit conversion could change the boundary result;
- a downstream action would require authority not provided by the audit.

## 12. Research-derived principles and limits

### 12.1 JCGM 106:2012 — uncertainty in conformity assessment
JCGM 106 provides procedures for conformity assessment against specified requirements. It distinguishes tolerance limits, acceptance limits, simple acceptance, guarded acceptance and risks of incorrect decisions. Guard bands can reduce one class of incorrect decision while increasing another; the selected rule must reflect the intended decision context.

**AL-401 implication:** a pass/fail result is not fully described by a measurement value and tolerance alone. The decision rule and its risk interpretation must be explicit.

### 12.2 JCGM GUM-1:2023 — measurement uncertainty and decision use
GUM-1 identifies comparison with specifications and conformity assessment as common uses of measurement results. It explains that uncertainty propagation depends on a measurement model and its inputs; a coverage factor or interval must be interpreted within the method's assumptions.

**AL-401 implication:** uncertainty is a property of a scoped result and model, not a universal margin that can be pasted into any threshold decision.

### 12.3 Eurachem 2021 — Use of uncertainty information in compliance assessment
The guide addresses regulatory/manufacturing limits, decision rules and measurement uncertainty, including guard bands and interpretation of conformity statements.

**AL-401 implication:** decision rules must be understood by the parties who rely on conformity statements; rule wording and uncertainty use should be declared.

### 12.4 Limits
AL-401 does not:
- choose guard-band widths, acceptance limits, target risks or decision rules;
- compute false-acceptance/false-rejection probabilities;
- infer distributions, process priors or loss functions;
- convert coverage factor to coverage probability without model assumptions;
- determine legal compliance, product safety, medical acceptability or regulatory status;
- accept residual risk, release product, quarantine item or issue deployment permission;
- substitute for contracts, regulations, accredited conformity-assessment procedures or authorized decision makers.

## 13. Acceptance criteria

1. Exact requirement, measurement, uncertainty, AL-400 applicability, decision rule and risk model are pinned.
2. Tolerance and acceptance limits are represented separately.
3. Rule scope, version, effective time and authority are explicit.
4. Uncertainty statement and method are applicable to the exact measurement.
5. Guard-band direction, width, units and boundary semantics are checked.
6. Consumer and producer risk remain distinct and their trade-off is disclosed.
7. Item-specific and process/global risk are not conflated.
8. Decision execution, rounding, retests, overrides and exceptions are traceable.
9. Historical decisions retain original rule and requirement versions.
10. AL-401 remains read-only and preserves canonical decision authority.

## 14. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
