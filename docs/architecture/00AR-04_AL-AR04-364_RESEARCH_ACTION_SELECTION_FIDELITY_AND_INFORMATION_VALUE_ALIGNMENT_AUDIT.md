# AL-AR04-364 — Research Action Selection Fidelity & Information-Value Alignment Audit

**ID:** AL-AR04-364  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-363  
**Research:** 63  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-364 is a read-only cross-owner assurance audit of the alignment between a prioritized research question, the knowledge gap it addresses, the declared information target, the candidate acquisition actions considered, the selected action, its expected outcomes, and the evidence actually returned.

It answers: **Was the selected next information-gathering action justified by the exact question and current knowledge state, or did the system optimize a proxy—novelty, entropy, convenience, source rank, expected information gain, or action count—that no longer serves the inquiry?**

It detects question/action mismatch, target drift, EIG/VOI conflation, parameter/prediction target mismatch, candidate-set omissions, source dependence, duplicate acquisition, unmodeled noise/selection bias, model misspecification, incomplete cost/risk/authority accounting, hidden scalarization, convenience/confirmation bias, plan/dispatch divergence and unjustified stopping.

AL-364 audits selection fidelity; it does not select, generate, rank, acquire or execute actions.

## 2. Existing architecture and non-duplication

Repository inspection reviewed AL-040, AL-096, AL-234 (Curiosity-Driven Knowledge-Gap Discovery and Self-Generated Question Prioritization), AL-272-63, AL-039, AL-353, AL-363, AL-355, AL-359, AL-130 and AL-131.

| Existing owner | Canonical responsibility | AL-364 boundary |
|---|---|---|
| AL-234 | Knowledge-gap discovery, question formulation, deduplication and question priority | Consumes exact question/gap versions |
| AL-272-63 | Scientific discovery, curiosity-driven exploration and knowledge acquisition | Consumes research/acquisition receipts |
| AL-040 | Hypothesis discrimination and experiment design | Consumes candidate/action design |
| AL-096 | Active experiment/information selection, EIG and safe exploration | Audits selection evidence; does not select |
| AL-039 | Active context acquisition and VOI | Consumes VOI records; does not recalculate |
| AL-353 | Evidence adequacy behind asserted knowledge gaps | Consumes adequacy findings |
| AL-363 | Research episode, protocol and post-recovery continuity | Consumes pinned episode/protocol lineage |
| AL-355 | Cross-process dependency integrity | Consumes dependency receipts |
| AL-359 | Goal-to-execution traceability | Consumes goal/action lineage |
| AL-130 / AL-131 | Cognitive provenance and epistemic audit/belief revision | Consumes trace/revision records |

No second curiosity engine, question manager, gap registry, EIG/VOI calculator, active-learning policy, experiment designer, search engine, source evaluator, acquisition executor, evidence store, belief updater or approval gate is authorized.

## 3. Architectural gap

Locally valid owners can still produce a globally incoherent inquiry:
- the question concerns downstream predictive performance but the selector optimizes internal parameter entropy;
- an action has high EIG but cannot change a relevant prediction, claim or decision;
- convenient sources dominate while independent/disconfirming channels were never considered;
- a high-value decision query is rejected because its entropy gain is modest;
- a result is called novel although it derives from already counted evidence;
- costs omit latency, compute, energy, human review, rights or integration;
- plan-time feasibility is stale at dispatch;
- actual acquisition differs from the selected action but is attributed to its original rationale;
- acquisition continues after marginal value falls below cost or a stop condition is met.

AL-364 audits cross-owner coherence; it does not repair upstream records or silently substitute another action.

## 4. Core distinctions

- Question priority ≠ action priority.
- EIG ≠ EVI/VOI.
- Parameter information ≠ predictive information.
- Novelty ≠ source independence.
- Source count ≠ evidence diversity.
- Uncertainty sampling ≠ optimal inquiry.
- No observation ≠ negative observation.
- Candidate not generated ≠ candidate rejected.
- Plan-time feasibility ≠ dispatch-time feasibility.
- Audit pass ≠ permission to execute.

## 5. Formal audit model

Pin: question (Q); knowledge gap (G); hypotheses/models (H); information target (T); candidate manifest (C); selected action (A); expected outcome/measurement model (M); criterion and value records (V); resource/risk/authority envelope (R); dispatch/acquisition receipt (X); outcome (O); stopping rationale (S); dependencies and traces (D).

Return:
`SELECTION_FIDELITY ∈ {ALIGNED, ALIGNED_WITH_REVIEW, MISALIGNED, INCOMPLETE, STATE_UNKNOWN, OWNER_DECISION_REQUIRED, NOT_APPLICABLE}`

A finding is bound to the pinned versions and exact proposed action. No status is written into canonical question, experiment, source, belief or goal records.

## 6. Required audit sequence

1. Pin Cognitive Identity, runtime epoch, context and selection episode.
2. Resolve canonical question, goal and gap versions.
3. Consume AL-353 gap-adequacy receipt.
4. Resolve hypothesis/model versions, assumptions and out-of-model alternatives.
5. Pin the declared information target and why it matters.
6. Reconstruct candidate manifest, generation method, search space, channel coverage and exclusions.
7. Verify candidate identity, provenance, outcomes and measurement model.
8. Verify criterion semantics: EIG, predictive information gain, EVI/VOI, error reduction, regret, learning progress or another declared objective.
9. Verify target/criterion alignment; never compare incompatible scores as common units.
10. Inspect model dependence, source dependence, observability and identifiability.
11. Reconcile cost, compute/energy, latency, human effort, rights, privacy, safety, reversibility and authority.
12. Compare selected action with feasible candidates and documented exclusions.
13. Verify acquisition-channel diversity without assuming source independence.
14. Compare planned action with actual dispatch, query, source, dataset and transformation.
15. Classify result as valid positive, null/negative, inconclusive, missing, censored, failed, inaccessible, duplicated or not yet observed.
16. Consume downstream evidence/revision receipts; do not update beliefs.
17. Verify stopping/continuation against predeclared criteria and updated cost/risk.
18. Emit findings, missing evidence, conflicts, owner routes and before/after non-mutation proof.

## 7. Criterion integrity

EIG concerns uncertainty reduction for a declared target; EVI/VOI concerns expected improvement in a decision under a declared utility/loss model. Parameter information may not improve target predictions. Predictive information gain must refer to a declared target distribution. Error reduction requires an evaluation target. Safety and rights are admissibility constraints, not score penalties. Multi-objective candidates may be incomparable.

The audit detects unit mismatch, target mismatch, double counting, hidden normalization, unjustified weights and proxy substitution. It does not choose weights or resolve normative trade-offs.

## 8. Candidate-set completeness and bias

The candidate manifest declares owner/version, candidate-generation method, search/acquisition universe, time window, channels, source classes, candidate IDs, deduplication keys, inclusion/exclusion reasons, inaccessible sources, known sampling/exposure/survivorship/publication biases, truncation/ranking cutoffs and resource limits.

The audit cannot prove the universe exhaustive. It can determine whether its boundary is explicit and whether optimality claims are properly limited to that boundary.

## 9. Cost, risk and authority

Cost accounting distinguishes monetary cost, compute, energy, wall-clock latency, human review, opportunity cost, licensing/acquisition, storage, integration and maintenance. Risk accounting includes privacy, confidentiality, data rights, safety, external effects and reversibility.

Missing or stale permission is a blocker where required, not a low score. The audit never grants authority, expands scope or authorizes external access/intervention.

## 10. Algorithms AL364.01–AL364.36

- **AL364.01 Pin selection episode:** bind one Cognitive Identity, runtime epoch, context, question version and exact action scope.
- **AL364.02 Resolve question lineage:** verify stable question identity, revision history and owner receipt.
- **AL364.03 Verify goal relevance:** inspect question-to-goal relation and active objective.
- **AL364.04 Consume gap adequacy:** read AL-353 findings; distinguish evidenced, provisional, unsupported and unknown gaps.
- **AL364.05 Pin model versions:** resolve hypothesis, causal/predictive model, parameter and assumption versions.
- **AL364.06 Declare information target:** identify hypothesis, parameter, prediction, claim, decision or capability target.
- **AL364.07 Reconcile target with question:** detect semantic mismatch and proxy substitution.
- **AL364.08 Verify candidate manifest:** pin candidate set, generation method, owner, universe, cutoff and exclusions.
- **AL364.09 Audit candidate coverage:** identify omitted channels, unsearched classes, truncation and undocumented exclusions.
- **AL364.10 Verify candidate identity:** inspect IDs, query/data fingerprints and transformation lineage.
- **AL364.11 Reconcile outcome coverage:** inspect possible outcomes, probabilities/unknowns and observation model.
- **AL364.12 Audit criterion semantics:** verify mathematical meaning, units, target, assumptions and aggregation.
- **AL364.13 Distinguish EIG from decision value:** do not represent uncertainty reduction as decision improvement without evidence.
- **AL364.14 Verify predictive target:** inspect target-distribution alignment when predictive performance is the objective.
- **AL364.15 Audit model-class dependence:** disclose closed-world assumptions and omitted alternatives.
- **AL364.16 Verify identifiability/observability:** test whether candidate outcomes are distinguishable and measurable under actual conditions.
- **AL364.17 Audit source independence:** inspect common origin, shared data/instrument/preprocessing/citation dependence.
- **AL364.18 Audit channel diversity:** check considered channels and rationale for concentration.
- **AL364.19 Reconcile measurement quality:** inspect noise, calibration, resolution, missingness and selection mechanism.
- **AL364.20 Reconcile total cost:** verify cost dimensions, units, uncertainty, latency, compute, energy and human effort.
- **AL364.21 Reconcile risk/reversibility:** inspect privacy, rights, safety, external effects and owner receipts.
- **AL364.22 Verify authority envelope:** check permissions, consent, access and operator approval.
- **AL364.23 Audit candidate comparison:** verify compatible criteria or preserve Pareto/incomparable outcomes.
- **AL364.24 Inspect rejected candidates:** distinguish rejected, unavailable and never-generated candidates.
- **AL364.25 Detect convenience/confirmation bias:** inspect easy-source dominance and favored-hypothesis confirmation.
- **AL364.26 Verify exploration/exploitation rationale:** trace trade-offs to active goals and resource policy.
- **AL364.27 Verify selection stability:** inspect ranking changes under declared model/cost/quality perturbations.
- **AL364.28 Verify dispatch-time revalidation:** check current feasibility, permissions, source and cost before dispatch.
- **AL364.29 Reconcile planned/actual acquisition:** compare selected action with exact dispatch/query/source/dataset/transformation.
- **AL364.30 Classify acquisition outcome:** distinguish positive, null, negative, inconclusive, missing, censored, failed and duplicate.
- **AL364.31 Verify evidence handoff:** ensure raw observation and provenance reach canonical evidence owners.
- **AL364.32 Verify downstream relevance:** consume evidence that the information changed intended prediction, resolution or decision.
- **AL364.33 Audit marginal value/stopping:** verify continuation or stop against declared criterion and updated costs.
- **AL364.34 Audit repeated acquisition:** distinguish justified replication/quality control from accidental duplication.
- **AL364.35 Emit owner-routed findings:** produce pinned mismatches, missing evidence and exact owner routes.
- **AL364.36 Prove non-mutation:** compare before/after hashes; ensure no canonical object or permission changed.

## 11. Invariants INV364-01–INV364-44

1. **INV364-01:** Every audit pins one immutable selection episode and exact versions.
2. **INV364-02:** AL-234 owns question identity, status and priority.
3. **INV364-03:** AL-353 findings are consumed, not recreated.
4. **INV364-04:** AL-040/096 retain design and selection ownership.
5. **INV364-05:** AL-272-63 retains scientific discovery/acquisition lifecycle.
6. **INV364-06:** AL-039 retains canonical VOI computation.
7. **INV364-07:** AL-364 never generates or ranks questions.
8. **INV364-08:** AL-364 never generates or ranks candidate actions.
9. **INV364-09:** AL-364 never dispatches, executes or retries acquisition.
10. **INV364-10:** Information target is explicit and versioned.
11. **INV364-11:** Criterion meaning, units and assumptions are preserved.
12. **INV364-12:** EIG is never silently equated with EVI/VOI.
13. **INV364-13:** Parameter information is not silently equated with predictive improvement.
14. **INV364-14:** Candidate-set boundary and truncation are disclosed.
15. **INV364-15:** Candidate not generated differs from candidate rejected.
16. **INV364-16:** Duplicate/derivative evidence is not counted as independent.
17. **INV364-17:** Source count does not establish source independence.
18. **INV364-18:** Missing/inaccessible/censored data are not negative results.
19. **INV364-19:** Model-class limitations and out-of-model alternatives remain visible.
20. **INV364-20:** Observability and identifiability assumptions are explicit.
21. **INV364-21:** Measurement quality affects expected outcomes.
22. **INV364-22:** Costs include relevant direct and indirect dimensions.
23. **INV364-23:** Cost estimates retain units, interval and provenance.
24. **INV364-24:** Safety and rights are not traded away by an information score.
25. **INV364-25:** Missing authority blocks actions requiring it.
26. **INV364-26:** Audit findings never grant permission or consent.
27. **INV364-27:** Incomparable candidates are not forced into a fabricated total order.
28. **INV364-28:** Hidden weights and undocumented scalarization are reported.
29. **INV364-29:** Convenience does not substitute for relevance.
30. **INV364-30:** Confirmation-seeking bias is auditable.
31. **INV364-31:** Exploration/exploitation rationale traces to canonical goals.
32. **INV364-32:** Stability claims are limited to tested perturbations.
33. **INV364-33:** Plan-time feasibility does not replace dispatch-time validation.
34. **INV364-34:** Planned and actual acquisition identities remain distinct.
35. **INV364-35:** Outcomes are attributed only to the action that produced them.
36. **INV364-36:** Decision improvement requires downstream evidence.
37. **INV364-37:** Entropy reduction alone does not establish practical utility.
38. **INV364-38:** Stopping/continuation uses declared, versioned criteria.
39. **INV364-39:** Replication differs from accidental repeated acquisition.
40. **INV364-40:** Unknown owner state remains UNKNOWN.
41. **INV364-41:** Conflicting receipts are preserved, not resolved by recency alone.
42. **INV364-42:** Findings include exact source/dependency lineage.
43. **INV364-43:** Audit is read-only and creates no canonical transition.
44. **INV364-44:** Before/after integrity proof is required.

## 12. Read-only projections

1. **QuestionActionAlignmentView** — question, goal, gap, target and action links.
2. **InformationTargetView** — uncertainty/prediction/decision target and version.
3. **CandidateCoverageView** — universe, channels, candidates, truncation and exclusions.
4. **CriterionSemanticsView** — EIG/EVI/VOI/error-reduction definitions, units and assumptions.
5. **OutcomeCoverageView** — predicted outcomes, observability and measurement quality.
6. **SourceIndependenceView** — shared provenance and dependence groups.
7. **CostRiskAuthorityView** — costs, risks, rights, permissions and owner receipts.
8. **SelectionStabilityView** — ranking perturbations and incomparable candidates.
9. **AcquisitionConformanceView** — planned action versus actual dispatch/acquisition/result.
10. **StoppingAndValueView** — marginal-value rationale and downstream relevance.

These are transient projections, not new registries or stores.

## 13. Output contract

`ResearchActionSelectionFidelityReport = {audit_id, selection_episode_id, cognitive_identity, runtime_epoch, question_ref, goal_refs[], knowledge_gap_refs[], owner_receipts[], hypothesis_model_refs[], information_target_ref, candidate_manifest_ref, selected_action_ref, criterion_ref, expected_outcome_model_ref, cost_risk_authority_refs[], dispatch_acquisition_refs[], result_refs[], status, findings[], missing_evidence[], conflicts[], limitations[], owner_routes[], stopping_rationale_ref, before_hashes, after_hashes, created_at, specification_version, audit_scope}`

The report is bounded to the pinned snapshot. It cannot establish global candidate completeness, scientific truth, optimality outside the declared candidate universe or authorization to act.

## 14. Owner handoff

Question/priority/scope → AL-234; research lifecycle/acquisition → AL-272-63; candidate design/hypothesis discrimination → AL-040; selection/safe exploration → AL-096; VOI/context acquisition → AL-039; gap adequacy → AL-353; episode/protocol/recovery → AL-363; provenance/belief audit → AL-130/131; safety/rights/consent/authority → canonical human/governance owner. Handoff is a finding, not an automated write or approval.

## 15. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 63: WRITTEN.
- EXP-277: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: PARTIAL; runtime contracts remain for canonical owners to inspect.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A passing audit applies only to the pinned selection episode and declared candidate universe. It does not prove global optimality, scientific truth, completeness of the model class or authorization to execute.
