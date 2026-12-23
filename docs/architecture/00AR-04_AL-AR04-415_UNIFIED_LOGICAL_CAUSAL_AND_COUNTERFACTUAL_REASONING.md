# AL-AR04-415 — Unified Logical, Causal & Counterfactual Reasoning

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-414 · **Research dossier:** 114 · **Validation plan:** EXP-328 (84 authored scenarios)  
**Maturity:** L1 specification only. No runtime reasoning engine, causal discovery engine, simulator or decision authority is claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-415 specifies a unified, explicit and replayable reasoning layer that transforms source-grounded premises and semantic situation models into bounded conclusions, arguments, causal hypotheses, counterfactual analyses and simulation-based comparisons.

Central question:

> Given a target question, a versioned premise set, explicit rules and available models, what follows logically; what is only defeasible; which causal effects are identifiable; what would differ under a defined intervention; what do simulations suggest; and where must the system abstain?

## 2. Architectural ownership

- **AL-413:** source-grounded knowledge formation, hypothesis evolution and transfer governance.
- **AL-414:** semantic interpretation, contextual meaning and situation models.
- **AL-415:** formal inference, argumentation, problem decomposition, causal reasoning, counterfactual analysis, simulation orchestration, sensitivity and replayable explanations.
- **AL-411/412:** assurance case and asset lifecycle evidence remain authoritative in their domains.
- **AL-386:** risk acceptance and operational decision authority remain outside AL-415.

AL-415 consumes interpretations and evidence; it does not rewrite them. Candidate causal findings and revised knowledge are submitted to AL-413 for evidence-governed evaluation.

## 3. Reasoning classes and epistemic separation

The system MUST distinguish at least:
1. **Deductive:** conclusion follows under declared formal semantics and premises.
2. **Defeasible:** conclusion is supported but can be withdrawn by exceptions or stronger evidence.
3. **Constraint-derived:** assignment or domain reduction follows from declared constraints.
4. **Probabilistic/statistical:** quantity is defined by a model and data with stated assumptions.
5. **Causal observational:** inference from observational data plus causal assumptions.
6. **Interventional:** effect of setting a variable under intervention semantics.
7. **Counterfactual:** outcome in an alternative world for a specified factual case.
8. **Simulated:** output produced by a named executable model and scenario.
9. **Analogical:** candidate transfer from a source domain, not proof.
10. **Unknown / underdetermined / non-identifiable:** no defensible unique conclusion is available.

These categories cannot be collapsed into a single confidence score.

## 4. Reasoning task contract

Every reasoning run starts with:
`ReasoningTask = (task_id, question, target_type, scope, premise_snapshot, context_snapshot, requested_inference_class, constraints, authority_boundary, resource_budget, rule_set_version)`

Every conclusion carries:
`Conclusion = (conclusion_id, proposition, inference_class, premises, rule_refs, assumptions, defeaters, scope, valid_time, model_refs, uncertainty_record, applicability_domain, derivation_id, status)`

A reasoning run records exact input snapshots, selected calculus, algorithms, rule versions, software/runtime version, search bounds, execution seed and output dossier.

## 5. Formal and non-monotonic reasoning

AL-415 supports multiple named calculi rather than silently assuming one universal logic. Classical deduction is appropriate where premises are consistent and classical semantics are intended. Contradictory knowledge may require paraconsistent handling so that a local conflict does not license arbitrary conclusions. Defeasible conclusions remain retractable, with their earlier derivations preserved.

Every proof obligation lists the required premises, inference rule, side conditions and scope. The absence of a proof is not proof of negation; failure to find a counterexample is not proof of universality; search exhaustion is not a completeness result.

## 6. Causal hierarchy

AL-415 explicitly separates:
- **Association:** what variables co-vary in observed data.
- **Intervention:** what the model predicts if a variable is externally set under a defined intervention.
- **Counterfactual:** what would have happened in an alternative world for a specified factual case.

A causal graph is a hypothesis-bearing representation, not a causal truth oracle. It records edge origin, confounders, mediators, colliders, selection mechanisms, latent variables and identification assumptions.

Before estimating a causal effect, the system must determine whether the target quantity is identifiable under the graph, design and assumptions. If it is not identifiable, the system returns a non-identifiability status or justified bounds rather than fabricating a point estimate.

## 7. Structural causal and counterfactual models

When supported by evidence and task scope, a structural causal model may be represented as:
`M = (U, V, F, P(U))`
where U are exogenous variables, V endogenous variables, F structural functions and P(U) an exogenous distribution when defensible.

A counterfactual request must identify:
- factual case and observed evidence;
- variable(s) proposed to change;
- intervention semantics;
- target outcome and time;
- structural model and version;
- assumptions connecting factual evidence to the alternative world;
- point identification, bounds or non-identification status.

Counterfactual outputs are never written into observed history as events that actually occurred.

## 8. Simulation is not evidence by itself

Each simulation execution records simulator identity/version, model structure, initial state, parameters, boundary conditions, units, solver configuration, stochastic seed, environment, run status and output artifacts.

Comparison with observations requires aligned asset/configuration, time, regime, units and measurement definitions. A close fit does not establish that the model's causal structure is correct. Failed runs, unstable regions and model discrepancies must remain visible.

Sensitivity analysis includes parameter uncertainty, measurement uncertainty, model-form uncertainty, boundary-condition variation and alternative causal structures where relevant. The system reports which conclusions remain stable and which depend on assumptions.

## 9. Decision support and authority

AL-415 may structure and compare alternatives against explicit objectives, criteria, constraints and uncertainty. It may identify information that would discriminate alternatives. It cannot authorize an experiment, maintenance intervention, medical treatment, engineering change, financial commitment or physical operation. The decision authority is named separately from the analysis author and recommendation.

Analysis rigor is proportional to consequence, uncertainty, reversibility and the possibility that additional information changes the decision. Abstention and no-action options remain explicit alternatives.

## 10. Algorithms AL415.01–AL415.36

### AL415.01 — Normalize reasoning task
Convert a question or goal into explicit premises, target conclusion, scope, context, constraints and requested inference class.

### AL415.02 — Build premise ledger
Collect source-linked propositions with attribution, temporal scope, modality, epistemic status and admissibility constraints.

### AL415.03 — Type logical objects
Distinguish entities, predicates, relations, events, states, sets, functions, quantities, propositions and actions.

### AL415.04 — Select inference calculus
Choose an explicit logic and rule set appropriate to the task, including classical, temporal, modal, probabilistic, causal or defeasible reasoning.

### AL415.05 — Construct proof obligations
Translate a proposed conclusion into required premises, inference steps, side conditions and proof obligations.

### AL415.06 — Apply deductive inference
Derive conclusions that follow under the selected formal semantics and record each rule application.

### AL415.07 — Apply defeasible inference
Generate context-sensitive conclusions that may be withdrawn when exceptions, new facts or stronger arguments appear.

### AL415.08 — Manage assumptions and dependency sets
Track temporary assumptions, dependencies, discharge conditions and conclusions that collapse when assumptions are removed.

### AL415.09 — Detect logical contradiction
Find incompatible propositions after aligning scope, time, modality, attribution, identity and context.

### AL415.10 — Resolve paraconsistent knowledge conflicts
Continue bounded reasoning in the presence of contradictions without allowing arbitrary conclusions; preserve both conflicting records.

### AL415.11 — Decompose complex problems
Split a target into subgoals, dependencies, constraints and intermediate propositions while preserving the original objective.

### AL415.12 — Select reasoning strategy
Choose forward chaining, backward chaining, constraint propagation, case analysis, analogy proposal or bounded search based on task structure.

### AL415.13 — Perform constraint propagation
Propagate explicit constraints through variables and relations, recording domains, assumptions and conflict sets.

### AL415.14 — Construct argument graph
Represent claims, premises, inference rules, supports, attacks, rebuttals, undercuts and unresolved objections.

### AL415.15 — Compare competing explanations
Evaluate hypotheses against explanatory coverage, consistency, evidence quality, scope, simplicity constraints and discriminating predictions without arbitrary scoring.

### AL415.16 — Construct causal graph candidates
Represent candidate directed causal relations with variables, temporal order, confounders, mediators, colliders and latent-variable caveats.

### AL415.17 — Separate observation and intervention
Distinguish observed conditional association from an intervention on a variable and record intervention semantics.

### AL415.18 — Assess causal identification
Determine whether the requested causal quantity is identifiable from the graph, assumptions and available observational/experimental design.

### AL415.19 — Represent structural mechanisms
Represent structural equations, exogenous variables, functional dependencies and mechanism provenance when evidence supports them.

### AL415.20 — Analyze confounding and selection
Identify candidate common causes, selection effects, collider bias, measurement processes and unobserved confounding limitations.

### AL415.21 — Estimate causal effects under declared methods
Invoke an explicitly selected estimator or qualitative method only when its assumptions, data, target population and uncertainty are declared.

### AL415.22 — Construct counterfactual queries
Specify factual context, intervention alternative, target variable, unit/case identity, time and counterfactual semantics.

### AL415.23 — Evaluate counterfactual models
Compute or bound counterfactual consequences from an identified structural model and explicit background assumptions.

### AL415.24 — Run scenario simulation
Execute a versioned simulator with initial conditions, parameter sets, boundary conditions, stochastic seed and model version.

### AL415.25 — Compare simulated and observed outcomes
Measure discrepancies under aligned configurations and conditions without treating fit as proof of causal correctness.

### AL415.26 — Perform sensitivity and robustness analysis
Vary uncertain parameters, assumptions, model structures and boundary conditions; report conclusions that remain invariant and those that change.

### AL415.27 — Analyze uncertainty propagation
Propagate input, parameter, model-form and measurement uncertainty while preserving the origin and dependence structure of uncertainties.

### AL415.28 — Detect out-of-domain reasoning
Identify when premises, models, populations, regimes or causal mechanisms fall outside their validated applicability domain.

### AL415.29 — Generate counterexamples and falsification tests
Search for assignments, cases, observations or scenarios that violate a proposed rule or expose hidden assumptions.

### AL415.30 — Manage non-monotonic revision
Retract or qualify defeasible conclusions when new evidence defeats their support while retaining the historical derivation.

### AL415.31 — Explain derivation and causal assumptions
Generate a stepwise proof/argument trace with premises, rules, assumptions, model structure, uncertainty and unresolved objections.

### AL415.32 — Evaluate decision alternatives without taking authority
Compare options against explicit objectives, constraints, consequences and uncertainty; separate analysis output from authorized decision.

### AL415.33 — Choose next information-gathering action
Identify which observation, experiment, measurement or clarification would best discriminate live hypotheses, subject to safety and authority.

### AL415.34 — Check reasoning completeness and stopping conditions
Determine whether proof obligations are met, search is exhausted, resources are bounded or uncertainty requires abstention.

### AL415.35 — Produce integrated reasoning dossier
Emit task definition, premises, proof/argument graph, causal/counterfactual model, simulation record, sensitivity, alternatives and limitations.

### AL415.36 — Preserve replayable reasoning history
Store immutable reasoning runs with input snapshots, rule/model versions, execution environment and derivation dependencies.

## 11. Invariants INV415-01–INV415-50

1. **INV415-01:** Every conclusion is linked to an explicit target question, task scope and premise snapshot.
2. **INV415-02:** Every premise retains source provenance, attribution, time, modality and epistemic status.
3. **INV415-03:** Deductive, defeasible, probabilistic, causal and counterfactual conclusions are distinct classes.
4. **INV415-04:** Every inference step names the rule, calculus version and exact antecedent premises.
5. **INV415-05:** An unstated assumption cannot silently enter a proof as an observed fact.
6. **INV415-06:** Temporary assumptions are scoped and discharged only by a valid rule.
7. **INV415-07:** Contradictions are checked after identity, scope, time, modality and attribution alignment.
8. **INV415-08:** Contradictory records are preserved; conflict resolution never silently deletes a premise.
9. **INV415-09:** Paraconsistent reasoning prevents contradiction from licensing arbitrary unrelated conclusions.
10. **INV415-10:** Problem decomposition preserves the original objective and all material constraints.
11. **INV415-11:** Subgoal dependencies are explicit and cycle detection is performed before recursive expansion.
12. **INV415-12:** Constraint propagation records the source and rule for every domain reduction.
13. **INV415-13:** Argument support, rebuttal, undercut and attack relations are separately represented.
14. **INV415-14:** Competing explanations are not ranked by an undocumented or untraceable score.
15. **INV415-15:** Temporal precedence alone is not sufficient evidence of causation.
16. **INV415-16:** Observational association is not represented as an intervention effect.
17. **INV415-17:** Intervention semantics explicitly distinguish setting a variable from conditioning on its observed value.
18. **INV415-18:** Causal graphs record whether edges are observed, hypothesized, expert-supplied or experimentally supported.
19. **INV415-19:** Confounders, mediators, colliders and selection mechanisms are not conflated.
20. **INV415-20:** Unobserved confounding and latent-variable limitations remain explicit.
21. **INV415-21:** Causal identification is assessed before effect estimation or point-valued causal claims.
22. **INV415-22:** Non-identifiable causal queries return NOT_IDENTIFIABLE or bounded conclusions, not fabricated point estimates.
23. **INV415-23:** Structural equations and mechanisms retain model version, units, domain and provenance.
24. **INV415-24:** Counterfactual queries identify the factual case and the proposed alternative intervention.
25. **INV415-25:** Counterfactual outcomes are labelled hypothetical and never inserted into observed event history.
26. **INV415-26:** Counterfactual inference states the structural assumptions needed to connect observed data to the individual case.
27. **INV415-27:** Simulation results are tied to exact simulator, code, parameter, initial-state and random-seed versions.
28. **INV415-28:** Simulation is not presented as physical observation or independent confirmation of its own model.
29. **INV415-29:** Model fit does not by itself establish causal structure or mechanism truth.
30. **INV415-30:** Sensitivity analysis varies assumptions and model forms, not only numerical parameters.
31. **INV415-31:** Uncertainty sources and dependencies are preserved during propagation.
32. **INV415-32:** Probability values are emitted only when a defined model and defensible data support them.
33. **INV415-33:** Out-of-domain reasoning triggers qualification, abstention or request for additional evidence.
34. **INV415-34:** Counterexamples are retained even when they invalidate a favored hypothesis.
35. **INV415-35:** Defeasible conclusions are retractable without erasing their prior derivations.
36. **INV415-36:** Every conclusion can be replayed from immutable premises, rules, model versions and execution settings.
37. **INV415-37:** Decision analysis records objectives, criteria, alternatives, constraints and uncertainty.
38. **INV415-38:** Decision recommendation and decision authority remain separate.
39. **INV415-39:** Information-gathering actions respect safety, permissions and domain authority.
40. **INV415-40:** Stopping conditions are explicit and do not equate resource exhaustion with proof.
41. **INV415-41:** Reasoning explanations expose missing premises, unresolved objections and failed branches.
42. **INV415-42:** Generated reasoning traces are not treated as independent evidence for their own correctness.
43. **INV415-43:** Read-only reasoning projections do not mutate source records or authoritative knowledge.
44. **INV415-44:** High-consequence conclusions require domain-specific review and cannot self-authorize action.
45. **INV415-45:** Unknown, inconsistent, underdetermined, non-identifiable and not-assessable states remain distinct.
46. **INV415-46:** Reasoning search is bounded by declared resource limits and records any truncation.
47. **INV415-47:** Randomized simulation records seed and stochastic assumptions for reproducibility.
48. **INV415-48:** Parallel reasoning branches preserve branch identity and merge only through explicit reconciliation.
49. **INV415-49:** Model and rule revisions create new versions while retaining historical replayability.
50. **INV415-50:** AL-415 makes no claim of subjective consciousness or universal correctness.

## 12. Transient read-only projections

- **`ReasoningTaskAndPremiseProjection`** — Target question, scope, premise snapshot, source provenance and epistemic typing.
- **`ProofObligationAndDerivationProjection`** — Subgoals, proof obligations, selected calculus, rule applications and derivation trace.
- **`AssumptionAndDependencyProjection`** — Temporary assumptions, dependency graph, discharge status and dependent conclusions.
- **`ContradictionAndArgumentGraphProjection`** — Conflicts, support, attack, rebuttal, undercut and unresolved objections.
- **`CausalStructureAndIdentificationProjection`** — Causal graph, edge provenance, confounders, identification status and assumptions.
- **`InterventionAndEffectAnalysisProjection`** — Intervention definition, target estimand, design, method, assumptions and uncertainty.
- **`CounterfactualCaseProjection`** — Factual case, alternative intervention, structural model and counterfactual result/bounds.
- **`SimulationAndSensitivityProjection`** — Simulator/model version, initial conditions, seeds, scenarios, output comparison and sensitivity.
- **`AlternativeAndInformationValueProjection`** — Competing explanations/options, discriminating evidence and next-information requests.
- **`IntegratedReasoningDossierProjection`** — Replayable reasoning record with conclusions, caveats, authority boundary and unresolved items.

Each projection is derived from immutable input snapshots and named rule/model versions. Projections are not authoritative writes.

## 13. Verdict vocabulary

- `PASS`
- `UNDECLARED_PREMISE`
- `ASSUMPTION_SCOPE_LEAK`
- `PROOF_OBLIGATION_UNMET`
- `DEPENDENCY_CYCLE`
- `TYPE_COERCION_UNJUSTIFIED`
- `PARACONSISTENCY_FAILURE`
- `CONSTRAINT_DROPPED`
- `ATTACK_TYPE_COLLAPSE`
- `OPAQUE_EXPLANATION_RANK`
- `COUNTEREXAMPLE_SUPPRESSED`
- `SEARCH_COMPLETENESS_OVERCLAIM`
- `OBSERVATION_INTERVENTION_COLLAPSE`
- `CAUSAL_EDGE_UNGROUNDED`
- `NONIDENTIFIABLE_POINT_ESTIMATE`
- `POPULATION_TRANSPORT_UNJUSTIFIED`
- `CAUSAL_OVERCLAIM`
- `COUNTERFACTUAL_FACTUALIZED`
- `INDIVIDUAL_COUNTERFACTUAL_OVERREACH`
- `INTERVENTION_SCOPE_DRIFT`
- `COUNTERFACTUAL_UNIDENTIFIED`
- `HYPOTHETICAL_HISTORY_COLLAPSE`
- `SIMULATION_OBSERVATION_COLLAPSE`
- `FIT_CAUSALITY_OVERCLAIM`
- `SENSITIVITY_INCOMPLETE`
- `PROBABILITY_UNGROUNDED`
- `FAILED_RUN_SUPPRESSED`
- `HISTORY_ERASURE`
- `FAILED_BRANCH_HIDDEN`
- `UNAUTHORIZED_EXPERIMENT`
- `AUTHORITY_COLLAPSE`
- `BRANCH_PROVENANCE_LOSS`
- `HISTORICAL_RULE_DRIFT`
- `SELF_CORROBORATION`
- `AUTONOMOUS_AUTHORITY_BREACH`
- `RESOURCE_BOUND_BREACH`
- `CONSCIOUSNESS_OVERCLAIM`
- `NOT_ASSESSABLE`
- `NOT_IDENTIFIABLE`
- `UNDERDETERMINED`

Verdicts describe reasoning integrity and epistemic status, not physical truth or authority to act.

## 14. Research dossier 114

See `docs/sources/114_CAUSAL_LOGICAL_AND_COUNTERFACTUAL_REASONING.md`.

Research basis includes structural causal models and the distinction between observational, interventional and counterfactual queries; NASA decision analysis and trade-study documentation; and NIST AI RMF guidance on validity, reliability, uncertainty and human intervention. These sources do not prescribe AL-415's exact algorithms or prove the validity of any IThink conclusion.

## 15. Acceptance criteria

1. Every conclusion is source-linked, scoped, typed and replayable.
2. Inference class, calculus, rules and assumptions are explicit.
3. Contradictions do not cause arbitrary inference or silent premise deletion.
4. Complex tasks decompose into traceable subgoals without losing constraints.
5. Argument graphs preserve supports, attacks and defeaters.
6. Causal association, intervention and counterfactual claims remain distinct.
7. Identification is assessed before causal effect estimation.
8. Counterfactual assumptions and factual case are explicit.
9. Simulation runs are reproducible and never represented as observations.
10. Sensitivity covers relevant parameter, measurement and model-form uncertainty.
11. Non-identifiable and underdetermined queries do not receive fabricated point conclusions.
12. Decision support remains separate from decision authority.
13. Historical derivations remain replayable after rule/model revisions.
14. High-consequence outputs expose limitations and require domain review.

## 16. Status

Owner review NOT_STARTED. Runtime API/schema inspection NOT_STARTED. Implementation NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
