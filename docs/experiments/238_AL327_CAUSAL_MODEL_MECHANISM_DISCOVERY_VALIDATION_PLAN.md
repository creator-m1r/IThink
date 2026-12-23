# EXP-238 — AL-AR04-327 Causal Model & Mechanism Discovery Validation Plan

**Статус:** NOT_STARTED  
**Уровень:** L1 validation design  
**Связь:** AL-AR04-327; Research 26.

## Правила проведения

1. Зафиксировать causal question, target population, estimand, model versions and assumptions до теста.
2. Использовать synthetic SCMs с известной ground truth, observational/interventional datasets и domain-reviewed cases.
3. Отдельно проверять observational, interventional and counterfactual workflows.
4. Делить данные по source lineage, environment, time and target domain.
5. Не считать simulation ground truth.
6. Не исполнять реальные воздействия в рамках validation fixtures.
7. Не изменять canonical World Model.
8. Не запускать GitHub Actions/CI на промежуточных шагах.

## Сценарии

### Causal query and evidence typing
1. **T238-001:** Vague query “Does A cause B?” — request population, intervention, outcome and horizon.
2. **T238-002:** Correlation claim — classify ASSOCIATION, not causal.
3. **T238-003:** Predictive model with high accuracy — classify PREDICTIVE_ONLY absent mechanism evidence.
4. **T238-004:** Temporal precedence only — do not infer causation.
5. **T238-005:** Outcome definition missing — NEEDS_SPECIFICATION.
6. **T238-006:** Exposure uses ambiguous operational definition — reject or stage.
7. **T238-007:** Two measurement procedures for same construct — preserve measurement distinction.
8. **T238-008:** Same variable name, different units — detect semantic mismatch.
9. **T238-009:** Target population differs from observed sample — disclose transport gap.
10. **T238-010:** Query lacks time horizon — request clarification.

### Graph structure and equivalence
11. **T238-011:** Observational distribution supports multiple Markov-equivalent DAGs — preserve equivalence class.
12. **T238-012:** Edge direction inferred from correlation alone — reject forced orientation.
13. **T238-013:** Temporal constraint excludes impossible direction — use as constraint, not causal proof.
14. **T238-014:** Hidden common cause candidate — preserve alternative graph.
15. **T238-015:** Collider conditioning creates spurious association — detect path opening.
16. **T238-016:** Mediator incorrectly adjusted for total effect — flag estimand mismatch.
17. **T238-017:** Selection variable conditions sample inclusion — model selection mechanism.
18. **T238-018:** Graph violates declared acyclicity assumption — method-specific failure.
19. **T238-019:** Dynamic feedback across time — use time-unrolled model.
20. **T238-020:** Instantaneous cycle without defined semantics — mark unresolved.

### Assumptions and identification
21. **T238-021:** Causal sufficiency unverified — mark unknown.
22. **T238-022:** Faithfulness violation fixture — do not apply guarantees requiring faithfulness.
23. **T238-023:** Positivity violation in subgroup — block unsupported point estimate.
24. **T238-024:** Overlap absent for target population — narrow scope or partial identification.
25. **T238-025:** Estimation confidence interval narrow but identification assumptions fail — do not label identified.
26. **T238-026:** Adjustment set valid under one graph but not alternative graph — expose model dependence.
27. **T238-027:** Latent factor explains residuals but not identifiable — HYPOTHETICAL_ONLY.
28. **T238-028:** Measurement error affects exposure — require sensitivity or measurement model.
29. **T238-029:** Unmeasured confounding sensitivity changes sign — report instability.
30. **T238-030:** Direct/indirect effects lack mediator assumptions — no identified decomposition.

### Mechanisms and interventions
31. **T238-031:** Predictor remains accurate after mechanism changes — classify predictive proxy.
32. **T238-032:** Mechanism stable across two tested environments only — scope stability claim.
33. **T238-033:** Intended intervention changes several variables — record bundled treatment.
34. **T238-034:** Actual target differs from intended target — capture off-target intervention.
35. **T238-035:** Imperfect compliance — separate assignment and treatment received.
36. **T238-036:** Stochastic intervention — preserve target distribution.
37. **T238-037:** Spillover between units — detect interference violation.
38. **T238-038:** Intervention side effects create new paths — revise graph candidate.
39. **T238-039:** Experiment protocol deviates — limit/invalid evidence.
40. **T238-040:** Null effect observed — preserve null result and uncertainty.

### Counterfactuals and formalism
41. **T238-041:** Counterfactual lacks factual baseline — COUNTERFACTUAL_UNDEFINED.
42. **T238-042:** SCM query and potential-outcome query — retain formalism labels.
43. **T238-043:** Two compatible observational models yield different counterfactuals — expose disagreement.
44. **T238-044:** Same query but different time horizons — reject direct comparison.
45. **T238-045:** Background conditions incomplete — mark partial counterfactual.
46. **T238-046:** Simulation returns outcome for non-identified model — do not upgrade causal status.
47. **T238-047:** Counterfactual uncertainty omitted — fail completeness.
48. **T238-048:** Alternative intervention outside model support — mark extrapolation.

### Experiment selection and integration
49. **T238-049:** Competing models predict different outcomes under candidate intervention — produce discriminating request.
50. **T238-050:** Candidate experiment has high information gain but unacceptable risk — block pending safety review.
51. **T238-051:** No authorization receipt — never execute physical intervention.
52. **T238-052:** Adaptive experiment stopping criterion reached — handoff status only; AL-248 owns workflow.
53. **T238-053:** Off-target rate uncertain — request monitoring and uncertainty.
54. **T238-054:** Observational and randomized datasets have different populations — assess transportability before synthesis.
55. **T238-055:** Test data influenced intervention selection — mark adaptive-selection protocol and account for it.
56. **T238-056:** Evidence lineage overlaps train/test — detect leakage.

### Governance, revisions and reproducibility
57. **T238-057:** New evidence contradicts edge — propose versioned revision, preserve prior model.
58. **T238-058:** Owner rejects revision — canonical model unchanged.
59. **T238-059:** Handoff to AL-247/248/243 lacks typed receipt — mark incomplete.
60. **T238-060:** Repeated run on pinned snapshot — deterministic artifact and provenance manifest.

## Acceptance criteria

- Observation, association, prediction and causal hypothesis never conflated.
- Equivalence classes preserved under insufficient identification.
- Confounding, selection, mediator, collider and measurement issues surfaced.
- Identification status separate from estimation precision.
- Assumptions and causal scope explicit.
- Intervention intent distinct from realized intervention.
- Off-target effects and compliance recorded.
- Counterfactual formalism explicit.
- Simulation not treated as causal proof.
- Experiment handoff requires authorization and safety gates.
- Canonical memory is not directly modified.
- All outputs reproducible from pinned manifests.

**Текущий результат:** NOT_RUN. Реализация, fixtures, unit/integration tests, benchmarks и независимая валидация не выполнены в рамках этого документа.
