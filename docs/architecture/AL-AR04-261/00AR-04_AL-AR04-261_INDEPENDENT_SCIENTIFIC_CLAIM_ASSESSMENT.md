# AL-AR04-261 — Independent Scientific Claim Assessment

**Identifier:** AL-AR04-261  
**Component:** `IThink\\AgiPhp\\IndependentScientificClaimAssessment`  
**Implementation:** `AGI_php/src/IndependentScientificClaimAssessment.php`  
**Provider contract:** `ScientificClaimAssessmentProvider`  
**Independent AL-260 report trust contract:** `ScientificReproductionReportVerifier`  
**Confirmatory preregistration trust contract:** `ScientificAssessmentPlanVerifier`  
**Version:** AL-AR04-261-PHP-0.1.0  
**Maturity:** L1 orchestration and fail-closed evidence gate; domain adapters, independent attestation infrastructure and end-to-end validation are NOT VERIFIED.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-261 evaluates whether a specific scientific claim is adequately supported by a structured body of evidence under an explicitly declared scope, operational definitions, assumptions, methods and applicability boundaries.

It prevents a successful computational replay from being silently promoted into:
- a valid measurement;
- a valid causal inference;
- a generalizable result;
- a true scientific hypothesis;
- canonical or permanent knowledge.

The core question is not "did the program reproduce the output?" but "does the complete evidence and reasoning chain justify this exact claim, and what limitations remain?"

AL-261 returns a bounded assessment. It does not establish absolute truth, replace peer review or qualified domain expertise, and does not promote knowledge.

## 2. Research basis and design constraints

The design is grounded in the following published guidance:

1. **National Academies (2019), Reproducibility and Replicability in Science.** Computational reproducibility (same data/code/workflow) is distinct from replicability (new data in a separate study). A successful replication does not prove the original result correct; one failed replication does not by itself refute it. The report calls for complete methods, measurement, analytic-decision and uncertainty reporting. https://nap.nationalacademies.org/catalog/25303/reproducibility-and-replicability-in-science
2. **NIST, Measurement Uncertainty.** Uncertainty characterizes dispersion of values attributable to a measurand based on available information and includes systematic effects and other components. https://www.nist.gov/glossary-term/39291
3. **American Statistical Association (2016), Statement on Statistical Significance and P-Values.** A p-value does not measure the probability that a hypothesis is true; conclusions should not rest solely on a threshold; effect magnitude and context matter. https://www.amstat.org/asa/files/pdfs/P-ValueStatement.pdf
4. **Hernán & Robins, Causal Inference: What If.** Causal identification depends on explicit assumptions including exchangeability, positivity and consistency; unmeasured confounding, measurement error and model misspecification can invalidate an estimate. https://www.hsph.harvard.edu/miguel-hernan/wp-content/uploads/sites/1268/2024/01/hernanrobins_WhatIf_2jan24.pdf
5. **National Academies, Scientific Research in Education.** Evidence reasoning should identify and rationally assess plausible competing explanations, rather than considering only the preferred hypothesis. https://www.nationalacademies.org/read/10236/chapter/5

These sources motivate assessment dimensions. They do not prove that the IThink implementation or any particular claim is scientifically valid.

## 3. Non-duplication and existing algorithm ownership

AL-261 is a coordination and gate layer. It MUST reuse existing IThink algorithms and preserve their independent responsibilities.

| Existing component | Responsibility retained |
|---|---|
| AL-123 | Robust selection of discriminating observations/experiments under uncertainty and model misspecification; not a generic claim-operationalization engine |
| AL-031 / AL-037 | Causal reasoning, evidence synthesis, cross-study lineage, heterogeneity and applicability |
| AL-053 | Experimental fidelity, data lineage, measurement validity, uncertainty, sampling, causal inference and replication readiness |
| AL-054 | Contradiction resolution, evidence synthesis, confidence calibration and knowledge-promotion gate |
| AL-070 | Evidence evaluation, causal inference, reproducibility, decision-grade boundaries and residual risk |
| AL-231 | Analysis of competing hypotheses, diagnostic evidence, coding disagreements and counterevidence |
| AL-239 | Independent replication evidence synthesis and claim validation |
| AL-260 | Bounded computational reproduction of one original/replay pair under one frozen ReplayPlan |
| AL-182 | Append-only experiment event history and evidence lineage |
| AL-138 EvidenceRecord | Versioned evidence provenance, role, independence group, uncertainty and alternative interpretations |
| AL-136 CausalWorldModel | Causal graph semantics, observations versus latent/simulated states, mechanisms and scope |

AL-261 MUST NOT create:
- a second evidence ledger or hypothesis repository;
- a second causal estimator or DAG learner;
- a second statistical package or p-value interpreter;
- a second measurement uncertainty engine;
- a second competing-hypothesis matrix;
- a second cross-study synthesis or meta-analysis engine;
- a second knowledge-promotion workflow;
- a second artifact store or AL-182 event log.

The injected `ScientificClaimAssessmentProvider` is an adapter/orchestrator that delegates each requested dimension to the relevant existing algorithm and returns its structured result. A generic model-generated assertion is not a substitute for these algorithmic assessments.

## 4. Claim model

Every assessed claim requires:

- immutable `claim_id` and `version`;
- exact human-readable `statement`;
- `claim_type`: DESCRIPTIVE, ASSOCIATIONAL, PREDICTIVE, CAUSAL, MECHANISTIC or GENERALIZING;
- non-empty `scope`, including relevant system/population, conditions, time and spatial boundaries;
- non-empty `operational_definitions` for the constructs and outcomes;
- explicit `predictions`;
- explicit `falsifiers`.

A claim is not adequately operationalized merely because it contains measurable words. Each definition must identify the construct, operational proxy, unit, measurement method, valid range, resolution, timing and transformation path where applicable. AL-123 owns the detailed causal-query and estimand compilation.

The claim version being assessed must not be silently edited after the result is observed. A changed statement, outcome, scope or estimand is a new claim version with a new assessment lineage.

## 5. Evidence package

The input `evidence_bundle.evidence_items` is a non-empty list. Each item must include:
- `evidence_id`;
- `version`;
- `evidence_kind`;
- `provenance_ref`;
- `source_independence_group`;
- `evidence_status`: VERIFIED, UNVERIFIED, DISPUTED, REJECTED or UNKNOWN.

Evidence references returned by providers use the exact compound key `evidence_id@version`. A provider may not cite a missing or unknown evidence version. A PASS result must cite at least one evidence item whose status is VERIFIED. If a PASS references any item not marked VERIFIED, the dimension is downgraded to INDETERMINATE.

A source-independence group is a lineage identifier, not a proof of independence. Common authors, laboratories, participants, datasets, instruments, funding, code, models, analysis pipelines, data transformations and publication dependencies must be examined by AL-037/AL-239. Missing knowledge of dependence is not evidence of independence.

The AL-260 report is retained as computational-reproduction context, not as a new independent study or independent dataset. A replay of the same inputs/code cannot be counted as an independently sampled replication.

## 6. AL-260 report trust and bounded interpretation

AL-261 requires:
1. an AL-260 report with the exact known schema and comparator version;
2. a valid canonical SHA-256 digest over the report payload;
3. all AL-260 epistemic boundary claims to remain false;
4. an `al260_attestation` object;
5. successful verification of that attestation by an injected `ScientificReproductionReportVerifier`;
6. for CONFIRMATORY mode, a canonical assessment-plan digest, explicit preregistered and result-review timestamps in correct order, an external `assessment_plan_attestation`, and successful verification by `ScientificAssessmentPlanVerifier`.

A local `frozen_before_result_review=true` flag is not accepted as proof of preregistration. The plan verifier must bind its external witness to the exact plan digest.

The external verifier must independently bind the attestation to the exact AL-260 report digest and verify the applicable witness/signature/trust policy. The local self-reported digest alone is not authentication: an attacker could rewrite a report and recompute its digest. The verifier's positive response is still only evidence that the AL-260 report envelope is authentic under that trust policy; it does not prove the experiment scientifically valid.

If the attestation verifier is unavailable or indeterminate, AL-261 returns INCONCLUSIVE. If the attestation is rejected, mismatched or malformed, AL-261 returns INVALID_EVIDENCE.

The AL-260 verdict is passed to the domain assessment adapters as computational reproduction context. It is never treated as proof of hypothesis truth, measurement validity, independent replication or causality.

## 7. Ten mandatory assessment dimensions

Each dimension is delegated separately to `ScientificClaimAssessmentProvider::assessDimension()`.

1. **claim_operationalization** — exact meaning, constructs, definitions, predictions, falsifiers, estimand, target population and scope.
2. **provenance_and_protocol_fidelity** — source authenticity, data lineage, protocol deviations, exclusions, transformations, timing, preregistration and analysis-decision chronology.
3. **measurement_validity_and_uncertainty** — measurand, instrument suitability, calibration evidence, traceability, resolution, systematic/random uncertainty, construct validity and measurement comparability.
4. **sampling_and_selection** — target population, sampling frame, inclusion/exclusion, missingness, attrition, selection bias, representativeness and sample-size rationale.
5. **statistical_inference_and_robustness** — estimand/model alignment, assumptions, effect size, uncertainty interval, multiplicity, model diagnostics, sensitivity analyses, statistical power and complete reporting. A p-value threshold alone can never produce PASS.
6. **causal_identification** — intervention, comparator, temporal ordering, causal graph assumptions, exchangeability, positivity, consistency, confounding, selection/collider bias, interference, mediation and sensitivity to unmeasured causes. This dimension may be NOT_APPLICABLE only for a non-CAUSAL claim and only with `not_applicable_reason=CLAIM_TYPE_NOT_CAUSAL`. A CAUSAL claim cannot opt out.
7. **competing_explanations_and_falsifiers** — alternative mechanisms, rival hypotheses, negative controls, counterexamples, falsification conditions, auxiliary assumptions and evidence diagnosticity.
8. **cross_study_evidence_and_independence** — study-level synthesis, shared datasets/teams/instruments, duplicate cohorts, publication overlap, dependence, heterogeneity, negative studies and contradiction preservation.
9. **replication_and_reproducibility_scope** — computational reproduction versus independent replication, new-data replication, preregistration, deviations, uncertainty and consistency across independent studies.
10. **applicability_and_transportability** — validated conditions, target context, population shift, mechanism invariance, domain boundaries, external validity, untested conditions and monitoring requirements.

Every dimension remains in the output. A missing, invalid, unavailable or ungrounded dimension cannot disappear from the report.

## 8. Provider result contract

Each provider result contains:
- `provider_id` and `provider_version`;
- `status`: PASS, CONCERN, FAIL, INDETERMINATE or NOT_APPLICABLE;
- `findings`;
- exact `evidence_refs` using `evidence_id@version`;
- `assumptions`;
- `limitations`;
- `not_applicable_reason` when needed.

A malformed provider result becomes INDETERMINATE. Provider exceptions become INDETERMINATE. A provider cannot make a missing evidence reference valid. PASS without verified evidence is downgraded to INDETERMINATE. NOT_APPLICABLE is accepted only for causal_identification on a non-causal claim with the exact reason above; all other N/A responses become INDETERMINATE.

Provider adapters must preserve the detailed reports and source references from the algorithms they delegate to. They must not collapse all dimensions into a single opaque score or discard negative evidence.

For the AL-231 competing-hypothesis adapter, the normalized dimension result preserves the complete report under `algorithm_artifacts.al231_matrix_report` only when the adapter identity, report version, hypothesis/evidence/matrix envelope and no-winner/no-authorization boundary are valid. An invalid artifact downgrades that dimension to `INDETERMINATE` and is not retained. This explicit artifact handoff allows AL-264 to persist the exact report without re-running or reconstructing the matrix.

## 9. Verdict model

| Verdict | Meaning |
|---|---|
| `SUPPORTED_WITHIN_DECLARED_SCOPE` | All applicable dimensions PASS with evidence references grounded in VERIFIED evidence records. |
| `SUPPORTED_WITH_LIMITATIONS` | No dimension FAIL/INDETERMINATE, but one or more dimensions report CONCERN and limitations are retained. |
| `INSUFFICIENT_SUPPORT` | At least one dimension reports FAIL. This is not equivalent to proving the claim false. |
| `INCONCLUSIVE` | At least one required dimension is unavailable, malformed, uncertain, ungrounded or INDETERMINATE; or AL-260 attestation cannot be verified. |
| `INVALID_EVIDENCE` | Claim, report, evidence package, digest, attestation or bindings are malformed, contradictory or rejected. |

The current L1 reducer deliberately does not produce a binary TRUE/FALSE decision, posterior probability or single confidence percentage. It does not implement Bayesian updating or effect estimation. Those tasks require their own explicit, validated models and domain assumptions.

## 10. Forty procedures

1. **AL261.01 Claim intake:** require exact claim identity, version and statement.
2. **AL261.02 Claim-type validation:** accept only the six declared inference types.
3. **AL261.03 Scope validation:** require a non-empty explicit applicability scope.
4. **AL261.04 Operationalization gate:** require operational definitions before evidence assessment.
5. **AL261.05 Prediction capture:** preserve all preregistered or declared predictions.
6. **AL261.06 Falsifier capture:** preserve explicit observations that would count against the claim.
7. **AL261.07 Claim version pinning:** bind assessment to the exact claim version.
8. **AL261.08 AL-260 schema validation:** accept only the declared comparator schema/version.
9. **AL261.09 AL-260 digest recomputation:** independently recompute the canonical report digest.
10. **AL261.10 AL-260 epistemic-boundary validation:** require truth, validity and promotion claims to remain false.
11. **AL261.11 External attestation resolution:** require an independent report-attestation verifier.
12. **AL261.12 Attestation digest binding:** require verifier output to name the exact report digest.
13. **AL261.13 Attestation failure handling:** unavailable means INCONCLUSIVE; rejected or mismatched means INVALID_EVIDENCE.
14. **AL261.14 Computational-reproduction labeling:** mark AL-260 as same-input computational reproduction, not new-data replication.
15. **AL261.15 Evidence package validation:** require a non-empty list of versioned evidence items.
16. **AL261.16 Evidence identity uniqueness:** reject duplicate evidence_id/version pairs.
17. **AL261.17 Evidence provenance requirement:** require an immutable or resolvable provenance reference.
18. **AL261.18 Independence-group capture:** preserve declared source-dependence groups, including explicit unknowns.
19. **AL261.19 Evidence-status validation:** preserve VERIFIED, UNVERIFIED, DISPUTED, REJECTED and UNKNOWN separately.
20. **AL261.20 Operationalization assessment:** validate the claim envelope in AL-261 and delegate causal framing to AL-031 / synthesis requirements to AL-037 where executable adapters exist. AL-123 is reserved for selecting discriminating next observations/experiments.
21. **AL261.21 Protocol and provenance delegation:** call AL-037/AL-053 provenance and fidelity assessment.
22. **AL261.22 Measurement delegation:** call AL-053/NIST-aligned measurement and uncertainty assessment.
23. **AL261.23 Sampling delegation:** assess population, selection, missingness and attrition.
24. **AL261.24 Statistical delegation:** assess model assumptions, effect magnitude, uncertainty, multiplicity and robustness.
25. **AL261.25 Causal identification delegation:** call AL-031/AL-070 causal assessment when claim type is CAUSAL.
26. **AL261.26 Competing explanation delegation:** call AL-231 and preserve all live alternatives.
27. **AL261.27 Cross-study synthesis delegation:** call AL-037/AL-054/AL-239 without double-counting dependent evidence.
28. **AL261.28 Replication distinction:** separate computational reproduction, repeated measurement and independent replication.
29. **AL261.29 Applicability delegation:** assess transfer boundaries and population/environment changes.
30. **AL261.30 Provider identity validation:** require non-empty provider ID and version for each dimension.
31. **AL261.31 Provider schema validation:** validate status and all list-shaped fields.
32. **AL261.32 Evidence-reference binding:** require every provider evidence reference to resolve to an exact evidence ID/version.
33. **AL261.33 Verified-evidence gate:** PASS requires at least one referenced VERIFIED item and no non-verified cited item.
34. **AL261.34 N/A control:** allow N/A only for non-causal claims in causal_identification with explicit reason.
35. **AL261.35 Provider exception handling:** convert exceptions to INDETERMINATE without hiding the failed dimension.
36. **AL261.36 Contradiction preservation:** retain conflicting evidence and competing explanations in the provider report.
37. **AL261.37 Verdict reduction:** apply the declared status reducer without numeric truth scoring.
38. **AL261.38 Evidence report construction:** retain claim, all dimensions, provider identities, evidence refs, assumptions and limitations.
39. **AL261.39 Canonical report digest:** hash the canonical report payload before adding the digest field.
40. **AL261.40 No-promotion boundary:** never establish absolute truth, authorize actions, execute experiments or promote knowledge.

## 11. Forty invariants

- **INV261-01** A claim is versioned and immutable within one assessment.
- **INV261-02** A claim statement is not inferred from a result label.
- **INV261-03** Scope is explicit and non-empty.
- **INV261-04** Operational definitions are mandatory.
- **INV261-05** Predictions and falsifiers are preserved.
- **INV261-06** Descriptive, associational, predictive, causal, mechanistic and generalizing claims are distinct.
- **INV261-07** A computational replay is not a new independent study.
- **INV261-08** AL-260 reproduction is not a proof of scientific validity.
- **INV261-09** AL-260 report digest is not a signature or proof of authenticity.
- **INV261-10** External attestation is bound to the exact AL-260 digest.
- **INV261-11** Missing attestation never becomes verified.
- **INV261-12** Evidence ID and version uniquely identify an evidence item.
- **INV261-13** Every evidence item has a provenance reference.
- **INV261-14** Unknown source independence is not treated as independence.
- **INV261-15** Shared datasets and derivative publications are not counted as independent replications.
- **INV261-16** Evidence status is not inferred from a provider's preferred conclusion.
- **INV261-17** PASS requires at least one exact VERIFIED evidence reference.
- **INV261-18** Unknown or unverified cited evidence cannot support PASS.
- **INV261-19** Provider identity and version are mandatory.
- **INV261-20** Provider exceptions remain visible as INDETERMINATE.
- **INV261-21** Missing dimensions are not silently omitted.
- **INV261-22** N/A is not a generic escape from a difficult assessment.
- **INV261-23** A causal claim cannot skip causal identification.
- **INV261-24** Association is not causation.
- **INV261-25** Temporal precedence alone is not causal identification.
- **INV261-26** Measurement precision is not construct validity.
- **INV261-27** Calibration evidence does not by itself establish the validity of the operational construct.
- **INV261-28** Measurement uncertainty includes systematic as well as random components.
- **INV261-29** A p-value threshold alone never establishes a claim.
- **INV261-30** Statistical significance is not effect magnitude or practical importance.
- **INV261-31** Absence of statistical significance is not proof of no effect.
- **INV261-32** Confounders, mediators, colliders and effect modifiers remain distinct.
- **INV261-33** Unmeasured confounding and model misspecification remain explicit limitations.
- **INV261-34** Alternative explanations and falsifiers are preserved.
- **INV261-35** Contradictory evidence is not discarded to increase confidence.
- **INV261-36** Heterogeneity is not hidden by a pooled summary.
- **INV261-37** Generalization is bounded to assessed populations and conditions.
- **INV261-38** INSUFFICIENT_SUPPORT does not mean the claim is proven false.
- **INV261-39** No verdict establishes absolute or universal truth.
- **INV261-40** AL-261 never promotes knowledge, grants authorization or executes experiments.

## 12. Forty validation scenarios

1. **T261-01** Missing claim object returns INCONCLUSIVE.
2. **T261-02** Unknown claim type returns INVALID_EVIDENCE.
3. **T261-03** Empty scope returns INVALID_EVIDENCE.
4. **T261-04** Missing operational definitions returns INVALID_EVIDENCE.
5. **T261-05** Missing predictions/falsifiers returns INVALID_EVIDENCE.
6. **T261-06** Wrong AL-260 schema is rejected.
7. **T261-07** Wrong AL-260 comparator version is rejected.
8. **T261-08** Altered AL-260 report digest is rejected.
9. **T261-09** AL-260 report with truth=true is rejected.
10. **T261-10** Missing external attestation returns INCONCLUSIVE.
11. **T261-11** Unavailable attestation provider returns INCONCLUSIVE.
12. **T261-12** Attestation bound to another digest is rejected.
13. **T261-13** Rejected attestation is INVALID_EVIDENCE.
14. **T261-14** Missing evidence list is rejected.
15. **T261-15** Duplicate evidence ID/version is rejected.
16. **T261-16** Missing provenance reference is rejected.
17. **T261-17** Missing independence group is rejected.
18. **T261-18** Unknown evidence status is rejected.
19. **T261-19** Confirmatory assessment without frozen pre-result plan is rejected.
20. **T261-20** Provider cites unknown evidence ID/version and becomes INDETERMINATE.
21. **T261-21** Provider cites UNVERIFIED evidence for PASS and is downgraded.
22. **T261-22** Provider cites DISPUTED evidence for PASS and is downgraded.
23. **T261-23** Provider returns malformed status and becomes INDETERMINATE.
24. **T261-24** Provider throws and dimension remains visible as INDETERMINATE.
25. **T261-25** All applicable dimensions PASS yields SUPPORTED_WITHIN_DECLARED_SCOPE.
26. **T261-26** One CONCERN yields SUPPORTED_WITH_LIMITATIONS.
27. **T261-27** One FAIL yields INSUFFICIENT_SUPPORT.
28. **T261-28** One INDETERMINATE yields INCONCLUSIVE.
29. **T261-29** Non-causal claim can mark causal identification N/A with exact reason.
30. **T261-30** Causal claim marking causal identification N/A becomes INDETERMINATE.
31. **T261-31** Descriptive claim cannot mark measurement validity N/A.
32. **T261-32** p-value-only evidence does not pass statistical inference.
33. **T261-33** Association-only evidence does not pass causal identification.
34. **T261-34** Unmeasured confounder uncertainty is preserved.
35. **T261-35** Unknown measurement calibration produces concern/indeterminate, not pass.
36. **T261-36** Multiple reports sharing one dataset are not counted as independent studies.
37. **T261-37** Contradictory high-quality evidence remains in the synthesis.
38. **T261-38** Heterogeneous effects prevent unqualified universal generalization.
39. **T261-39** A supported claim remains bounded to its declared scope and never asserts truth.
40. **T261-40** Report digest verifies and no event, knowledge, authorization or experiment state is mutated.

## 13. Implementation status and limitations

Implemented in this change:
- claim envelope, type, scope and operationalization preflight;
- AL-260 schema/version/digest and epistemic-boundary checks;
- mandatory independent AL-260 report-attestation adapter;
- independent confirmatory-plan witness adapter with canonical digest and chronology checks;
- versioned evidence item and source-independence-group validation;
- ten mandatory domain assessment dimensions;
- provider result schema and evidence-reference binding;
- VERIFIED evidence gate for PASS;
- fail-closed handling for provider exceptions, malformed results and unsupported N/A;
- bounded verdict reducer and canonical report digest;
- 31 authored preflight assertions.

Not yet verified:
- concrete adapters that call AL-123, AL-037, AL-053, AL-054, AL-070, AL-231 and AL-239;
- external AL-260 attestation implementation and trust-root governance;
- signed or independently witnessed provider outputs;
- complete positive end-to-end assessment with real evidence;
- full EXP-137 execution;
- PHP lint/runtime compatibility and regression suite.

The current class is an orchestration shell. It does not itself read source documents, calibrate instruments, calculate causal effects, run statistical models, assess DAG identification, perform meta-analysis or semantically judge evidence. Those operations must be implemented by the named adapters and independently validated.

No SQL migration is introduced. No GitHub Actions/CI is started. No experiment is executed. No knowledge is promoted.

## 14. Handoff

AL-262 implements the versioned scientific-assessment adapter registry. AL-263 connects the existing AL-231 competing-hypothesis matrix, and AL-264 persists its complete report and pairwise review history through existing append-only repositories. These stages intentionally reuse the existing evidence graph, claim lifecycle, hypothesis memory and temporal review stores rather than creating parallel registries.
