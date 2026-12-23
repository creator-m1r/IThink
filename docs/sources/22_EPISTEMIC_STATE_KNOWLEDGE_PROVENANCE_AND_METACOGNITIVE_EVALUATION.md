# Research 22 — Epistemic State, Knowledge Provenance and Metacognitive Evaluation

**Supports:** AL-AR04-435. This dossier records foundations and limitations; it does not claim any source supplies a complete cognitive architecture.

## 1. W3C PROV
- PROV-DM: https://www.w3.org/TR/prov-dm/
- PROV Constraints: https://www.w3.org/TR/prov-constraints/
- PROV Primer: https://www.w3.org/TR/prov-primer/

PROV-DM is a domain-agnostic model of entities, activities, agents, derivations, attribution, association, bundles and collections. It supports representing which artifacts were used/generated, by which activities and responsible agents. PROV constraints address temporal and structural validity, including version-aware representation of changing entities. Provenance can support quality and trust assessments but does not establish truth.

**AL-435 use:** reference canonical provenance records; bind claim revisions to exact evidence revisions and source activities; retain provenance of assessments; detect missing, stale or inconsistent lineage. Do not create a parallel provenance graph.

**Limit:** PROV is not an epistemic logic, truth criterion, confidence estimator or competence model. A valid provenance graph may describe a false claim.

## 2. NIST AI Risk Management Framework
- NIST AI 100-1 (2023): https://doi.org/10.6028/NIST.AI.100-1
- NIST AI RMF Resource Center: https://www.nist.gov/itl/ai-risk-management-framework

The framework organizes risk management through GOVERN, MAP, MEASURE and MANAGE, emphasizing context, measurement, documentation, monitoring, validity, reliability and response to emergent risks.

**AL-435 use:** connect epistemic state to task context and impact; document evaluator limitations; maintain drift/revalidation obligations; escalate when the system cannot detect or correct material errors.

**Limit:** voluntary risk-management framework, not a formal definition of knowledge or complete metacognitive algorithm.

## 3. Metacognition, calibration and uncertainty
AL-435 depends on existing AL-105 and AL-107 rather than duplicating their mechanisms. First-order task performance and second-order evaluation differ. Confidence, correctness, calibration, discrimination, error detection and control are related but non-identical. A confidence report is an observation; calibration requires comparison with outcomes in an appropriate reference class. Fluency, latency and familiarity are candidate signals requiring validation and confound analysis.

**AL-435 use:** bind AL-105 outputs to exact propositions and contexts; consume AL-107 uncertainty and ignorance maps; keep evidence, logic, completeness, freshness, applicability and reproducibility distinct.

**Limit:** human/animal findings do not automatically establish identical artificial mechanisms; verbal self-report is not transparent access to all internal processes.

## 4. Evidence independence
Multiple documents may derive from one dataset, report, model or methodological assumption. Citation count is not independent replication count. AL-435 therefore requires lineage-aware dependence groups and explicit unknown-dependence states.

**Use:** group common authors/datasets/instruments/models; identify copied citations; preserve uncertain dependence. **Limit:** hidden common causes and undocumented reuse may remain undetectable.

## 5. Competence and understanding
Competence is relative to task family, conditions, evaluation method, sample coverage and known failures. Narrow benchmark success does not justify global competence or automatic transfer. Understanding assessment may include definition reconstruction, relational explanation, derivation, examples, non-examples, counterexamples, boundaries and transfer tasks.

**Use:** map tested/unassessed regions; distinguish tool-assisted performance; require target-domain validation; preserve item-level understanding tests.

**Limit:** no universal scalar measure of understanding; tests can be gamed or overfit, and evaluator independence needs assessment.

## 6. Explanation fidelity
Generated explanations may communicate useful summaries without faithfully recording the causal process that produced an answer. AL-435 distinguishes trace-backed explanations from narrative reconstructions and aligns each claimed step with a recorded inference step.

**Limit:** traces can be incomplete or instrumented incorrectly; alignment does not guarantee complete introspective access.

## 7. Engineering hypotheses requiring validation
- Claim-level epistemic inventory may improve calibration and safe abstention.
- Explicit competence boundaries may reduce unsupported domain transfer.
- Component-wise understanding tests may detect surface memorization.
- Provenance-aware grouping may reduce double-counting.
- Append-only error records may improve correction quality.
- A unified snapshot may coordinate functions without a second knowledge graph.

Each requires baselines, held-out tasks, negative controls, error analysis and independent replication where feasible.

## 8. Source register

| ID | Source | Contribution | Limitation |
|---|---|---|---|
| R22-01 | W3C PROV-DM, 2013 | Entities, activities, agents, derivations, bundles | Not a truth theory |
| R22-02 | W3C PROV Constraints, 2013 | Structural and temporal validity | Does not ensure source truth |
| R22-03 | W3C PROV Primer, 2013 | Explanatory examples and version-aware provenance | Informative primer |
| R22-04 | NIST AI 100-1, 2023 | Risk context, measurement, monitoring, governance | Voluntary framework |
| R22-05 | NIST AI RMF Resource Center | Implementation resources and updates | Not epistemic architecture |
| R22-06 | AL-105 repository specification | Metacognitive monitoring/calibration ownership | Requires empirical validation |
| R22-07 | AL-107 repository specification | Uncertainty/ignorance/risk ownership | Cannot enumerate all unknown unknowns |
| R22-08 | AL-097 repository specification | Evidence integration and belief revision | Depends on canonical evidence |
| R22-09 | AL-106 repository specification | Open inquiry and theory competition | Inquiry output remains candidate evidence |

## 9. Open research questions
1. Which tests distinguish semantic understanding from surface memorization?
2. How are competence regions measured under continuous drift?
3. Which provenance features detect hidden source dependence?
4. How is evidence quality represented when source reliability is uncertain?
5. What separates epistemic status from decision risk tolerance?
6. How is an evaluator independently validated when capability is indirectly observable?
7. What trace granularity supports faithful explanation without claiming complete introspection?
8. How is structural ignorance represented without claiming exhaustive knowledge of unknown unknowns?

**Research status:** documentary basis assembled; no systematic literature review, new empirical experiment or runtime validation was performed in this PR.
