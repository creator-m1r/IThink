# AL-AR04-421 — Metacognition, Self-Monitoring & Reasoning Quality Assessment

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-420 · **Research dossier:** 120 · **Validation plan:** EXP-334 (84 authored scenarios)  
**Maturity:** L1 specification only. No runtime evaluator, calibration dataset, SQL migration or empirical performance claim is asserted.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-421 specifies an explicit metacognitive control and assessment subsystem. It monitors the quality of task interpretation, evidence, inference, provenance, completeness, uncertainty, calibration, robustness, explanation and final readiness. It detects defects, recommends targeted corrective reasoning and reassesses affected results.

The subsystem does not assume that introspection is inherently reliable. A system cannot certify its own correctness merely by explaining, criticizing or repeating its reasoning. Metacognitive outputs are assessments with evidence, scope, limitations and evaluator identity—not privileged truth statements.

## 2. Architectural ownership

- **AL-414:** semantic understanding and contextual meaning.
- **AL-415:** logical, causal and counterfactual reasoning.
- **AL-416:** planning and CAN/MAY/SHOULD action checks.
- **AL-417:** perception/action feedback and execution supervision.
- **AL-418:** episodic memory and temporal world model.
- **AL-419:** working memory and attention allocation.
- **AL-420:** executive coordination and cognitive workflow orchestration.
- **AL-421:** metacognitive quality assessment, self-monitoring, calibration, defect diagnosis, correction recommendations and readiness assessment.
- **AL-413:** durable knowledge and policy governance.
- **AL-386:** designated risk acceptance and operational authority.

AL-421 assesses records and outputs through explicit interfaces. It must not silently rewrite specialist reasoning traces, take ownership of their state, self-authorize actions or promote its own policy changes.

## 3. What metacognition means in IThink

For this architecture, metacognition is an inspectable computational process that:
1. represents what the system is attempting to establish;
2. observes the declared state and trace of its own task-specific cognitive operations;
3. evaluates evidence and method against explicit criteria;
4. estimates uncertainty and known limitations;
5. detects defects and likely failure sources;
6. selects corrective checks or asks for independent review;
7. reassesses the result after correction;
8. communicates what is established, provisional, contradicted or unknown.

This is an engineering definition. It does not imply subjective awareness, consciousness, introspective access to every internal process or biological equivalence with human metacognition.

## 4. Quality is multidimensional

A single score hides important distinctions. The assessment record keeps separate dimensions:
- task-understanding adequacy;
- scope and constraint compliance;
- evidence support and source quality;
- inference validity;
- provenance integrity;
- temporal/contextual applicability;
- completeness against the task contract;
- contradiction coverage;
- uncertainty representation;
- confidence calibration;
- independent verification;
- robustness and sensitivity;
- explanation fidelity;
- safety, privacy and authority compliance;
- resource and process efficiency.

A task-specific decision policy may define gates and thresholds, but it cannot trade away a mandatory safety or evidence condition by averaging it with unrelated high scores.

## 5. Assessment object and claim-level records

Conceptual assessment record:

`MetacognitiveAssessment = (assessment_id, run_id, task_contract_ref, target_artifact_refs, evaluator_id, evaluator_version, criteria_version, evidence_snapshot_ref, dimension_results, defect_refs, calibration_profile_ref, verification_refs, readiness_verdict, limitations, created_at, supersedes_ref, trace_ref)`

Conceptual claim assessment:

`ClaimQuality = (claim_id, claim_version, scope, epistemic_type, evidence_refs, inference_ref, provenance_state, temporal_state, contradiction_state, uncertainty_vector, confidence_source, calibration_scope, verification_state, defect_refs, verdict)`

These are conceptual records, not approved SQL tables or runtime API declarations. Every result points to the exact version assessed; later corrections create new assessment versions.

## 6. Confidence, evidence and uncertainty are different

The system must distinguish:
- **Evidence strength:** properties of available supporting material.
- **Confidence report:** an estimate made by a module or evaluator.
- **Empirical calibration:** agreement between confidence and observed outcomes over a defined evaluation population.
- **Uncertainty:** unresolved variability or lack of knowledge about a specific dimension.
- **Risk:** consequences associated with error in the intended use.
- **Truth status:** what the evidence and valid reasoning support under declared scope.

A numeric confidence value is not a probability unless its interpretation and calibration are established. Calibration is conditional on domain, task type, model/module version, population, time window and sampling method. No calibration claim is made without suitable labeled outcomes and sufficient data.

## 7. Evidence and inference audit

Each material claim must be traceable to evidence and a declared inference path. The evaluator checks:
- relevance and authority of source;
- freshness and temporal validity;
- source independence and shared dependencies;
- scope, population and configuration match;
- transformations and epistemic-type changes;
- whether the conclusion follows from premises;
- whether premises themselves are supported;
- whether contrary evidence or counterexamples exist.

Valid deduction from a false premise does not establish a true conclusion. Missing evidence does not prove a claim false. A chain of summaries derived from one source is not independent corroboration.

## 8. Calibration and uncertainty

Calibration profiles are separate by task/domain and module version. Possible measurements include reliability diagrams, calibration error, Brier score or log loss when the task and probability semantics justify them. Metrics must document binning, sample count, label quality, class imbalance, selection effects and uncertainty intervals. No one metric is sufficient in isolation.

Calibration must be evaluated separately for confidence estimation tasks, pairwise comparisons, abstention and other distinct metacognitive behaviors. Improvement on one does not prove transfer to another.

Where labeled outcomes are unavailable, the evaluator reports that calibration is not assessable. It may still report evidence coverage, known limitations and qualitative uncertainty without fabricating a calibrated probability.

## 9. Independent verification and self-critique

A second pass by the same reasoning process is not automatically independent. Independence is assessed through:
- distinct source material;
- distinct method or formal verifier;
- distinct implementation where relevant;
- separate evaluator identity;
- reduced shared assumptions and failure modes;
- known common data, model or tool dependencies.

Self-critique is useful for generating possible defects, but the critique itself is a hypothesis until checked. Agreement among modules that share the same source, model or assumptions is correlated evidence, not independent confirmation.

## 10. Robustness, sensitivity and adversarial review

The evaluator may test changes in wording, representation, boundary conditions, source versions and assumptions. Every robustness claim names the tested perturbations and untested regions. Sensitivity analysis records which premises or parameters change the result or readiness verdict.

Adversarial review targets omitted constraints, confirmation bias, circular justification, hidden assumptions, counterexamples, stale knowledge and plausible but unsupported causal explanations. A failure to find a counterexample within a bounded search is not proof of universal validity.

## 11. Defect diagnosis and correction cycle

A defect record contains identity, severity, affected claim/artifact, evidence, likely origin, owner, recommended remediation, dependencies, status and recurrence references.

Correction types include clarify task, retrieve evidence, validate source, re-derive, recompute, narrow scope, test alternative, obtain independent verification, revise explanation or escalate. After correction, AL-421 reassesses all dependent claims and artifacts. Unrelated defects remain open.

## 12. Readiness and abstention

Readiness is task- and risk-specific. Possible outcomes:
- `PASS`: declared acceptance criteria satisfied with required verification.
- `QUALIFIED_ONLY`: useful result with explicit limitations.
- `ABSTAIN`: evidence or capability insufficient for a responsible answer.
- `HUMAN_REVIEW_REQUIRED`: designated authority or domain judgment required.
- `BLOCKED`: access, safety, dependency or policy condition prevents assessment.
- `INCOMPLETE`: deliverable or verification obligations remain.
- `NOT_ASSESSABLE`: evaluator lacks the evidence or labels needed to assess a dimension.
- `UNKNOWN`: state is genuinely unresolved.

A high average quality score cannot override a failed mandatory gate. Resource exhaustion cannot be a pass. Assessment completion does not mean the underlying task is complete.

## 13. Evaluator governance

The metacognitive evaluator is itself fallible. It requires independent labeled cases, adversarial tests, coverage analysis, inter-rater comparison, calibration evaluation and versioned thresholds. Disagreement between evaluators remains visible.

AL-421 may propose improved criteria, metrics, thresholds, tests or algorithms. AL-413 governs durable knowledge and policy changes. Active evaluator policies cannot be silently rewritten by the evaluator that they govern.

## 14. Algorithms AL421.01–AL421.36

### AL421.01 — Define metacognitive assessment contract
Create a task-scoped assessment contract defining which reasoning products, process properties, risks and quality dimensions must be evaluated.

### AL421.02 — Capture reasoning provenance
Collect versioned run, module, source, transformation, assumption, branch and verification references without altering specialist-owned records.

### AL421.03 — Decompose quality dimensions
Represent quality as separate dimensions: factual support, logical validity, task fit, completeness, calibration, robustness, provenance, temporal validity, safety and communication.

### AL421.04 — Evaluate task-understanding adequacy
Compare the interpreted task contract with the original request, constraints, context and acceptance criteria; surface unresolved ambiguity.

### AL421.05 — Audit claim-to-evidence support
For each material claim, inspect whether supporting evidence exists, is relevant, authoritative, current, independent where required and correctly scoped.

### AL421.06 — Audit inference validity
Check whether conclusions follow from premises under the declared inference method; route domain-specific proof obligations to specialist verifiers.

### AL421.07 — Audit provenance integrity
Verify source identity, transformations, epistemic type, ownership and lineage; flag unsupported transitions from hypothesis to fact.

### AL421.08 — Audit temporal and contextual validity
Check whether evidence and knowledge apply to the relevant time, domain, configuration, population and conditions.

### AL421.09 — Assess completeness against contract
Compare outputs to every requested deliverable, required subquestion, constraint, evidence obligation and acceptance criterion.

### AL421.10 — Assess contradiction coverage
Find conflicts within the conclusion, between evidence and claims, between branches and between current results and prior verified knowledge.

### AL421.11 — Estimate uncertainty by dimension
Record uncertainty separately for facts, interpretation, causal structure, measurement, prediction, scope and completeness; avoid a single opaque confidence score.

### AL421.12 — Calibrate confidence against outcomes
Compare confidence estimates with observed correctness on task- and domain-matched evaluation records; compute calibration only when sample and label conditions permit.

### AL421.13 — Separate confidence from evidence strength
Keep subjective/model-reported confidence, evidence quality, empirical reliability and decision risk as distinct fields.

### AL421.14 — Detect overconfidence and underconfidence
Identify confidence/evidence mismatch, repeated unjustified certainty, excessive hedging and domain-specific calibration drift.

### AL421.15 — Assess answerability and abstention
Determine whether available evidence and capability satisfy the task's minimum answerability conditions; abstain or qualify when they do not.

### AL421.16 — Select independent verification
Request verification from a genuinely independent method, source or module where correlated failure is plausible; record dependence limitations.

### AL421.17 — Generate adversarial self-critique
Construct targeted checks for hidden assumptions, counterexamples, alternative interpretations, omitted constraints and plausible failure modes.

### AL421.18 — Check self-review independence
Determine whether a critique merely restates the original reasoning or uses meaningfully distinct evidence, method, data or verifier.

### AL421.19 — Detect circular justification
Inspect whether a claim is supported only by descendants of itself, repeated summaries or mutually dependent modules without independent grounding.

### AL421.20 — Assess robustness under perturbation
Evaluate whether conclusions remain valid under relevant changes to wording, assumptions, source versions, boundary conditions and input representation.

### AL421.21 — Assess sensitivity and decision boundaries
Identify which assumptions or evidence changes would alter the conclusion, its confidence, or the recommended next step.

### AL421.22 — Evaluate process efficiency
Measure repeated work, unproductive loops, resource use, unnecessary retrieval and verification cost without treating speed as correctness.

### AL421.23 — Diagnose failure causes
Classify detected defects by likely origin: misunderstood task, missing knowledge, invalid inference, stale evidence, tool error, coordination defect, scope leak or evaluation weakness.

### AL421.24 — Construct a quality defect ledger
Create traceable defect records with severity, affected claims, evidence, owner, remediation, status and recurrence links.

### AL421.25 — Recommend corrective reasoning steps
Select targeted repair operations such as clarify, retrieve, recompute, re-derive, verify, narrow scope, compare alternatives or escalate.

### AL421.26 — Reassess after correction
Re-evaluate affected claims and dependent outputs after a correction; do not assume one repair fixes unrelated defects.

### AL421.27 — Detect self-review bias
Compare original and revised outputs against independent criteria to detect self-preference, anchoring, confirmation bias and confidence inflation.

### AL421.28 — Track calibration drift
Monitor calibration and error distributions across versions, domains, time windows and task types; trigger review when evidence supports drift.

### AL421.29 — Evaluate explanation fidelity
Check whether the explanation accurately reflects the actual evidence, process trace, assumptions and limitations rather than a plausible post-hoc story.

### AL421.30 — Generate audience-appropriate quality report
Produce a role-appropriate report distinguishing verified findings, supported claims, hypotheses, unknowns, limitations and required actions.

### AL421.31 — Decide release readiness
Apply task-specific acceptance gates and risk thresholds; separate ready, qualified, blocked, abstain and human-review outcomes.

### AL421.32 — Escalate high-impact uncertainty
Route consequential uncertainty, unresolved disagreement, insufficient independence or failed safety checks to designated human/domain authority.

### AL421.33 — Preserve metacognitive history
Record assessment versions, metrics, evidence, defects, corrections, overrides and outcome feedback without erasing prior evaluations.

### AL421.34 — Propose governed improvement candidates
Derive reviewable candidates for algorithms, policies, calibration data and tests; AL-413 governs durable knowledge/policy promotion.

### AL421.35 — Evaluate assessment-system quality
Validate the metacognitive evaluator itself using independent labeled cases, inter-rater comparisons, calibration, coverage and adversarial tests.

### AL421.36 — Replay and audit quality decisions
Reconstruct why a quality verdict was assigned using the exact task contract, evidence, evaluator versions, thresholds and known nondeterminism.

## 15. Invariants INV421-01–INV421-51

1. **INV421-01:** Every metacognitive assessment is bound to a specific task, run and versioned assessment contract.
2. **INV421-02:** Quality dimensions remain separately represented and are not collapsed into one unexplained scalar.
3. **INV421-03:** Every material claim has an explicit evidence-support state.
4. **INV421-04:** Evidence absence is not silently interpreted as evidence of falsity.
5. **INV421-05:** Claim confidence is not equivalent to evidence strength or truth.
6. **INV421-06:** Module self-reported confidence is not accepted as calibrated probability without validation.
7. **INV421-07:** Calibration is computed only against suitable labeled outcomes and disclosed sampling conditions.
8. **INV421-08:** Calibration results are scoped to domain, task type, population, version and evaluation period.
9. **INV421-09:** Small or biased samples cannot justify broad calibration claims.
10. **INV421-10:** Uncertainty in facts, interpretation, causality, prediction and scope remains distinguishable.
11. **INV421-11:** Task-understanding adequacy is checked against the original request and constraints.
12. **INV421-12:** Completeness is measured against the task contract, not answer length or rhetorical fluency.
13. **INV421-13:** Logical validity and factual premise truth are assessed separately.
14. **INV421-14:** Provenance is preserved through every assessment and corrective transformation.
15. **INV421-15:** An inferred claim cannot silently become a direct observation or source-reported fact.
16. **INV421-16:** Temporal validity is checked where evidence can change over time.
17. **INV421-17:** Independent verification must disclose known dependence and shared failure modes.
18. **INV421-18:** Repeated model sampling or agreement is not automatically independent evidence.
19. **INV421-19:** Self-critique cannot certify itself as independent verification.
20. **INV421-20:** Counterexamples and unresolved contradictions remain visible in the quality report.
21. **INV421-21:** Robustness claims are limited to tested perturbations and boundary conditions.
22. **INV421-22:** Sensitivity analysis identifies assumptions capable of changing the conclusion.
23. **INV421-23:** Explanation fidelity is checked against actual traces and evidence.
24. **INV421-24:** A plausible post-hoc explanation is not accepted as a faithful process account.
25. **INV421-25:** Defect records identify affected claims, severity, evidence and remediation state.
26. **INV421-26:** Corrections trigger reassessment of dependent claims and artifacts.
27. **INV421-27:** One successful correction does not imply all defects are resolved.
28. **INV421-28:** Self-review bias and confidence inflation are monitored explicitly.
29. **INV421-29:** Quality thresholds are declared before assessment where feasible and changes are versioned.
30. **INV421-30:** Readiness thresholds are task- and risk-specific, not universal constants.
31. **INV421-31:** High-impact uncertainty can require human review even when average quality metrics are high.
32. **INV421-32:** Abstention and qualified answers are valid outcomes, not system failures by default.
33. **INV421-33:** Efficiency metrics cannot compensate for invalid reasoning or unsupported claims.
34. **INV421-34:** Resource exhaustion is reported as an assessment limitation, not a pass.
35. **INV421-35:** Metacognitive assessment cannot modify specialist-owned reasoning records silently.
36. **INV421-36:** Durable knowledge and policy changes remain under AL-413 governance.
37. **INV421-37:** Assessment history is append-only or versioned with detectable corrections.
38. **INV421-38:** Overrides record actor, reason, scope, time and affected verdicts.
39. **INV421-39:** Sensitive evidence remains subject to access control and privacy constraints.
40. **INV421-40:** Evaluator versions, thresholds and input sets are recorded for reproducibility.
41. **INV421-41:** Non-deterministic evaluation inputs are disclosed during replay.
42. **INV421-42:** Evaluator performance is itself assessed using independent labeled cases.
43. **INV421-43:** Inter-rater disagreement is preserved and analyzed, not hidden by forced averaging.
44. **INV421-44:** Metrics are not optimized in isolation when they create harmful trade-offs.
45. **INV421-45:** Verdicts distinguish verified, supported, provisional, contradicted, incomplete and unknown states.
46. **INV421-46:** An assessment result never grants authority to execute an external action.
47. **INV421-47:** AL-420 retains orchestration ownership; AL-421 assesses quality and recommends corrective paths.
48. **INV421-48:** AL-415 retains specialist logical/causal/counterfactual reasoning ownership.
49. **INV421-49:** AL-418 retains episodic and temporal memory ownership; AL-419 retains working-memory ownership.
50. **INV421-50:** Quality improvement candidates cannot silently self-activate or rewrite the evaluator.
51. **INV421-51:** Every final quality verdict links to its evidence, criteria, limitations and unresolved defects.
52. **INV421-52:** Assessment completion is distinct from task completion and from truth certification.

## 16. Transient read-only projections

- **`MetacognitiveAssessmentProjection`** — Assessment identity, task/run references, evaluator version, state, scope and final verdict.
- **`QualityDimensionProjection`** — Separate quality dimensions, measurements, thresholds, uncertainty and evidence coverage.
- **`ClaimEvidenceAuditProjection`** — Material claims linked to supporting, contradicting, missing and stale evidence.
- **`CalibrationProfileProjection`** — Domain/task/version-scoped confidence calibration, sample conditions, drift and limitations.
- **`UncertaintyProfileProjection`** — Fact, interpretation, causality, prediction, measurement and scope uncertainty.
- **`DefectLedgerProjection`** — Defects, severity, affected claims, recurrence, owner, remediation and status.
- **`VerificationIndependenceProjection`** — Verifier identity, method/data overlap, dependence risks and independent-check coverage.
- **`RobustnessSensitivityProjection`** — Tested perturbations, boundary conditions, sensitivity and untested regions.
- **`ReadinessDecisionProjection`** — Acceptance criteria, risk gates, unresolved defects, abstention and escalation state.
- **`MetacognitiveHistoryProjection`** — Versioned assessments, corrections, overrides, outcome feedback and replay references.

Projections are read-only and reproducible from versioned assessment and source records. They do not authorize actions or mutate specialist-owned state.

## 17. Verdict vocabulary

- `PASS`
- `TASK_MISUNDERSTOOD`
- `EVIDENCE_UNSUPPORTED`
- `INFERENCE_INVALID`
- `PROVENANCE_BROKEN`
- `TEMPORALLY_INVALID`
- `INCOMPLETE`
- `CONTRADICTION_UNRESOLVED`
- `UNCERTAINTY_UNDERSTATED`
- `CONFIDENCE_MISCALIBRATED`
- `INSUFFICIENT_SAMPLE`
- `VERIFICATION_NOT_INDEPENDENT`
- `SELF_REVIEW_CIRCULAR`
- `ROBUSTNESS_UNTESTED`
- `SENSITIVITY_HIGH`
- `EXPLANATION_UNFAITHFUL`
- `DEFECT_OPEN`
- `CORRECTION_REQUIRED`
- `HUMAN_REVIEW_REQUIRED`
- `ABSTAIN`
- `QUALIFIED_ONLY`
- `BLOCKED`
- `NOT_ASSESSABLE`
- `NOT_APPLICABLE`
- `UNKNOWN`

## 18. Research dossier 120

See `docs/sources/120_METACOGNITION_SELF_MONITORING_AND_REASONING_QUALITY_ASSESSMENT.md`.

## 19. Acceptance criteria

1. Every assessment is scoped to a task, run, artifact version and criteria version.
2. Quality dimensions are separately represented.
3. Claims link to evidence and inference paths.
4. Evidence, confidence, uncertainty, risk and truth status remain distinct.
5. Calibration is conditional on suitable outcomes and documented samples.
6. Independent verification reports common-source and common-method dependencies.
7. Self-critique is not self-certification.
8. Completeness is measured against task acceptance criteria.
9. Defects have evidence, owners and remediation status.
10. Corrections trigger reassessment of dependent claims.
11. Robustness and sensitivity reports disclose tested and untested regions.
12. Readiness gates are task- and risk-specific.
13. Abstention, qualification and human review are first-class outcomes.
14. The evaluator itself is subject to independent evaluation.
15. AL-413 governs durable promotion; specialist modules retain ownership.

## 20. Status

Owner review NOT_STARTED. Runtime evaluator NOT_IMPLEMENTED. Calibration datasets NOT_CREATED. SQL schema/migration NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
