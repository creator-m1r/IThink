# AL-AR04-518 — Understanding Transfer, Generalization and Counterfactual Reasoning Assurance

**Identifier:** AL-AR04-518  
**Title:** Understanding Transfer, Generalization and Counterfactual Reasoning Assurance  
**Version:** 1.0  
**Date:** 2026-12-23  
**Maturity:** L1 — research-informed architectural specification; no implementation or empirical validation is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Dependency:** AL-AR04-517 (PR #283, draft and unmerged), based on AL-AR04-516 (PR #282, draft and unmerged).  
**Primary owners consumed:** AL-436 (unified understanding), AL-437 (abstraction and generalized structures), AL-435/041/477 (epistemic and scientific validity), AL-512–514 (claim/evidence, correspondence and contextual property relevance), AL-113 (world/context), AL-144 (decision provenance), AL-209 (representation switching), AL-517 (understanding evidence and adaptive explanation).

## 1. Purpose

AL-518 specifies how IThink determines whether an understood relation, mechanism, procedure, constraint or model can be recognized and applied in a different situation; how it distinguishes legitimate generalization from overgeneralization; and how it constructs and evaluates counterfactual questions such as "what would change if this condition were different while the other declared conditions remained fixed?"

The goal is not to maximize the number of contexts to which a rule is applied. The goal is **valid transfer under explicit structural correspondences, boundary conditions, causal assumptions, evidence and uncertainty**.

A system that repeats a rule in a new setting has not necessarily transferred understanding. A system that generates a plausible counterfactual has not necessarily established that the counterfactual is physically possible, causally identified or empirically supported.

## 2. Governing distinctions

The following must remain separate:

1. **Recall:** retrieving a previously stored fact, example or procedure.
2. **Reproduction:** repeating a known solution in a familiar format.
3. **Near transfer:** applying a learned relation to a changed case with substantial relevant structural similarity.
4. **Far transfer:** applying a relation across more distant surface or domain contexts, where valid structural correspondence must be explicitly established.
5. **Generalization:** formulating a rule or model that covers a declared class of cases, with evidence and boundaries.
6. **Analogy:** mapping entities and relations between source and target situations; analogy proposes candidate correspondences, not proof of equivalence.
7. **Causal transfer:** transferring a causal mechanism only when the relevant mechanism, intervention semantics, background conditions and invariance assumptions are justified.
8. **Counterfactual reasoning:** evaluating a possible alternative under an explicitly specified change and a declared model of what is held fixed.
9. **Prediction:** estimating what will happen in a specified actual or prospective situation.
10. **Retrodiction:** reasoning from an observed result toward possible preceding conditions or mechanisms.
11. **Simulation:** computing consequences from a model; simulation output is conditional on model assumptions and implementation.
12. **Empirical validation:** comparing predictions or model claims with observations under a valid measurement process.

Success in one category MUST NOT be silently promoted to another.

## 3. Architectural ownership and non-duplication

| Existing owner | Owns | AL-518 relationship |
|---|---|---|
| AL-436 | Unified meaning construction and operational understanding | Consumes its target-scoped understanding state; returns transfer/counterfactual evidence for assessment; no second mind model |
| AL-437 | Abstraction hierarchy, generalization and structural knowledge | Requests and evaluates candidate abstractions through its owner interface; does not create a competing abstraction engine |
| AL-517 | Evidence-driven explanation adaptation and diagnosis | Uses AL-517 evidence conditions and outcomes; does not duplicate its refinement loop |
| AL-514 | Context-dependent significance of properties | Uses context-scoped relevant properties and conditions |
| AL-513 | Correspondence between representations | Uses validated entity/property/relation mappings; candidate analogy is not treated as an accepted correspondence |
| AL-512 | Claim/evidence qualification | Requires evidence and inference provenance for transfer claims |
| AL-041 / AL-435 / AL-477 | Scientific significance, epistemic status, model adequacy and applicability | Retain authority over model validity, uncertainty and domain applicability |
| AL-113 | Context and world state | Supplies context snapshots, state variables and temporal scope |
| AL-144 | Actual computation, decision provenance and replay | Records executed reasoning and model runs; proposed traces are not runtime evidence |
| AL-209 | Representation switching and semantic preservation | Supplies approved representations and fidelity receipts |
| AL-516 | Dependency ordering and progressive disclosure | Supplies valid explanation/task ordering |
| Domain and assessment owners | Valid task models, rubrics, physical constraints, safety limits and reference outcomes | Approve domain-specific probes, interventions and acceptance criteria |
| AL-419/420/237 and resource owners | Attention, arbitration and resource allocation | AL-518 emits scoped requests only; does not own resource policy |

If an owner interface or validation receipt is absent, AL-518 MUST preserve UNKNOWN, CANDIDATE, NOT_ASSESSED or BLOCKED. It MUST NOT fill the gap with a guessed mapping or self-issued certification.

## 4. Definitions

1. **Source situation:** the original case, task, process or model from which a relation was learned.
2. **Target situation:** a new case to which a source relation may be applied.
3. **Transfer target:** the exact capability, prediction, relation, procedure or model use whose transfer is being assessed.
4. **Surface feature:** a contextual or descriptive feature that may change without changing the relevant underlying structure.
5. **Structural feature:** an entity, relation, constraint, mechanism, dependency or invariant that participates in the target reasoning.
6. **Relational structure:** the organized set of entities and relations relevant to a task.
7. **Structural correspondence:** a validated mapping between source and target entities, properties, relations, roles and conditions.
8. **Candidate correspondence:** a proposed mapping not yet accepted by the owning correspondence/evidence process.
9. **Mapping receipt:** a versioned owner-issued record describing accepted correspondences, rejected correspondences, unmatched elements and limitations.
10. **Invariant:** a relation or property asserted to remain stable across a declared class of contexts.
11. **Context variable:** a variable whose value or state describes the situation in which a rule or model is applied.
12. **Contextual boundary:** a condition beyond which a rule or model is not known to remain valid.
13. **Validity domain:** the declared set of situations, values, mechanisms and assumptions within which a model or rule is applicable.
14. **Transfer distance:** a descriptive account of differences between source and target; it is not assumed to be a universal scalar.
15. **Near-transfer case:** a target with high relevant structural overlap and limited change in required reasoning.
16. **Far-transfer case:** a target with substantial contextual or representational change requiring explicit structural alignment.
17. **Negative transfer:** application of prior knowledge that degrades performance or produces an incorrect conclusion in the target.
18. **Overgeneralization:** extension of a rule beyond its evidence-supported validity domain.
19. **Undergeneralization:** failure to recognize a supported common structure across cases.
20. **Counterexample:** a valid case that contradicts a proposed universal or overly broad claim.
21. **Boundary case:** a case at, near or outside a declared applicability boundary.
22. **Counterfactual antecedent:** the explicitly proposed condition or intervention that differs from the factual case.
23. **Factual baseline:** the observed or specified actual situation used as a comparison point.
24. **Held-fixed condition:** a variable or background condition stipulated to remain unchanged in a counterfactual comparison.
25. **Changed variable:** the condition explicitly modified in the counterfactual.
26. **Intervention semantics:** the declared meaning of setting or changing a variable, including whether the change is physically realizable and what mechanisms it affects.
27. **Structural causal model (SCM):** a model specifying variables, structural assignments and exogenous conditions; it supports conditional causal queries only to the extent its assumptions are justified.
28. **Counterfactual world:** a model-relative representation of a hypothetical situation under a specified antecedent and background assumptions.
29. **Possible world:** a scenario satisfying the declared logical, physical, domain and model constraints; merely describable does not mean possible.
30. **Model-consistent counterfactual:** a counterfactual that satisfies the selected model's equations and declared constraints.
31. **Physically feasible counterfactual:** a counterfactual that also satisfies relevant physical, material, geometric, operational and safety constraints.
32. **Causal identifiability:** whether a causal quantity or effect can be determined from the model and available assumptions/evidence.
33. **Intervention:** a specified manipulation of a variable or process, distinguished from passive observation or conditioning.
34. **Confounder:** a variable or process that can distort an observed association or causal estimate.
35. **Mechanism invariance:** the justified persistence of a mechanism or structural relation across specified contexts.
36. **Mechanism change:** a change in governing mechanism, coupling, phase, regime or constraints that invalidates direct transfer.
37. **Regime boundary:** a condition at which governing behavior changes qualitatively or the model must change.
38. **Sensitivity analysis:** evaluation of how outputs or conclusions respond to changes in inputs, parameters or assumptions.
39. **Robustness:** persistence of a conclusion across a declared range of perturbations and admissible models.
40. **Transfer evidence:** observations or validated derivations showing performance or prediction in a target situation.
41. **Counterfactual evidence:** evidence supporting the assumptions or model used to evaluate a counterfactual; it is not direct observation of an unrealized world.
42. **Transfer failure:** failure to demonstrate the target capability in a valid target task; it is not a global learner deficit.
43. **Abstraction candidate:** a proposed common schema or rule derived from multiple cases and awaiting owner review.
44. **Generalization receipt:** a versioned owner-approved rule with supporting cases, counterexamples, validity domain and uncertainty.
45. **Transfer dossier:** the traceable package of source, target, mapping, assumptions, tests, outcomes and limitations.
46. **Counterfactual dossier:** the package of factual baseline, antecedent, held-fixed conditions, model, intervention semantics, constraints and result.
47. **Causal explanation:** an account specifying how changes propagate through a mechanism under declared conditions.
48. **Correlational regularity:** a statistical association that does not alone establish causal direction or intervention effects.
49. **Scenario branch:** an explicitly separate hypothetical branch that must not overwrite the factual world state.
50. **Epistemic status:** the qualified status of a claim, including established, supported, provisional, disputed, unknown or contradicted.

## 5. Data contracts

### 5.1 Transfer Case Record (TCR)

`tcr_id, transfer_target_ref, source_situation_ref, target_situation_ref, source_revision, target_context_snapshot_ref, task_envelope_ref, target_capability_ref, surface_differences[], structural_differences[], source_validity_domain_ref, status`.

### 5.2 Structural Mapping Record (SMR)

`smr_id, source_entities[], target_entities[], relation_pairs[], property_pairs[], role_pairs[], unmatched_source_elements[], unmatched_target_elements[], mapping_owner_ref, mapping_revision, evidence_refs[], rejected_correspondences[], scope, status`.

A candidate mapping MUST remain distinct from an accepted mapping receipt.

### 5.3 Transfer Validity Record (TVR)

`tvr_id, transfer_case_ref, invariant_refs[], preconditions[], contextual_conditions[], mechanism_invariance_claim_ref, boundary_conditions[], domain_evidence_refs[], negative_transfer_risks[], model_revision, owner_receipts[], status`.

### 5.4 Generalization Candidate Record (GCR)

`gcr_id, source_case_refs[], candidate_rule, quantified_scope, proposed_invariants[], counterexamples[], boundary_cases[], supporting_evidence[], contradicting_evidence[], alternative_rules[], abstraction_owner_ref, status`.

### 5.5 Counterfactual Query Record (CQR)

`cqr_id, factual_baseline_ref, antecedent_variable_ref, antecedent_value_or_operation, held_fixed_variables[], allowed_to_change_variables[], intervention_semantics_ref, causal_model_ref, model_revision, background_assumptions[], feasibility_constraints[], query_target, status`.

The contract MUST make explicit what is held fixed, what may change through causal propagation, and what is deliberately intervened upon. "All other variables fixed" is not a valid default for a causal system when downstream variables should respond to the intervention.

### 5.6 Counterfactual Evaluation Record (CER)

`cer_id, counterfactual_query_ref, model_consistency_result, logical_consistency_result, physical_feasibility_result, causal_identifiability_status, predicted_effects[], sensitivity_results[], alternative_model_results[], evidence_refs[], uncertainty, limitations[], reviewer_ref, status`.

### 5.7 Transfer Evidence Record (TER)

`ter_id, transfer_case_ref, task_ref, rubric_ref, observed_response_ref, support_level, target_capability, result, assessor_ref, condition_snapshot_ref, source_revision, validity_status`.

### 5.8 Transfer Dossier (TD)

`td_id, source_refs[], target_refs[], mapping_receipt_ref, validity_record_ref, probe_refs[], evidence_refs[], negative_transfer_checks[], counterfactual_dossier_refs[], generalization_receipt_refs[], unresolved_questions[], conclusion, limitations, revision`.

## 6. Transfer taxonomy and test design

Transfer must be classified along more than one axis:

- **Contextual distance:** near, intermediate, far, unknown.
- **Representation distance:** same representation, translated representation, structurally different representation.
- **Domain distance:** same domain, adjacent domain, distant domain.
- **Mechanism status:** preserved, modified, unknown, contradicted.
- **Task demand:** recognition, prediction, explanation, diagnosis, design, operation, proof or investigation.
- **Support:** independent, prompted, scaffolded, tool-assisted, externally completed.
- **Evidence status:** demonstrated, partial, contradicted, inconclusive, not assessed.

These labels are descriptive dimensions, not a universal numeric transfer score. A task may be near on one axis and far on another.

A transfer test SHOULD vary irrelevant surface features while preserving relevant structure, then vary relevant structure deliberately to test boundary recognition. It SHOULD include:
- a source-like case to confirm baseline competence;
- a target case with changed surface features;
- a case with changed representation;
- a case near an applicability boundary;
- a counterexample or negative-transfer lure;
- a target in which a key mechanism differs;
- a case where information is insufficient and the correct action is to request more evidence.

The assessment owner defines which cases are valid and what constitutes success. A failure on an invalid, ambiguous, inaccessible or out-of-domain target MUST NOT be scored as transfer failure.

## 7. Generalization and abstraction assurance

Generalization MUST be treated as a claim about a set of cases, not as a linguistic act of removing details from one example.

A proposed generalization requires:
1. at least two independently characterized cases where comparison is meaningful;
2. explicit mapping of entities, roles and relations;
3. a statement of the proposed common structure;
4. quantifier and scope declarations ("all", "some", "typically", "under conditions");
5. a validity domain and known preconditions;
6. boundary cases and counterexamples;
7. alternative candidate rules;
8. evidence provenance and uncertainty;
9. review by AL-437 and relevant domain/evidence owners;
10. a versioned generalization receipt before it is treated as an accepted reusable rule.

The number of examples alone does not establish universal validity. Two examples can suggest a hypothesis; they cannot prove an unrestricted universal rule. A counterexample may narrow, split or refute a generalization; it MUST NOT be discarded merely because it conflicts with a preferred rule.

The system MUST distinguish:
- invariant relation from coincidental feature overlap;
- necessary condition from sufficient condition;
- necessary-and-sufficient condition from one-way implication;
- universal rule from statistical tendency;
- deterministic relation from probabilistic relation;
- causal mechanism from correlation;
- idealized model from measured system;
- continuous parameter change from regime transition.

## 8. Counterfactual reasoning contract

Every counterfactual query MUST answer the following before evaluation:

1. What is the factual baseline?
2. Which variable, event, property or operation is changed?
3. Is the change an intervention, an observation, a hypothetical assumption or a parameter perturbation?
4. Which variables are explicitly held fixed?
5. Which variables are allowed or expected to change through the model's structural relations?
6. Which background conditions and exogenous factors are assumed?
7. Which model and revision are used?
8. Is the query logically consistent?
9. Is it physically and operationally feasible?
10. Is the causal effect identifiable from available assumptions and evidence?
11. Which uncertainty and alternative models materially affect the result?

The system MUST NOT silently conflate:
- `P(Y | X=x)` (conditioning/observation) with `P(Y | do(X=x))` (intervention);
- changing a model parameter with intervening on a physical variable;
- a model-consistent hypothetical with a physically feasible operation;
- a deterministic simulation output with an empirically verified outcome;
- a counterfactual explanation of an observed event with a prospective prediction.

When a causal model is absent or not validated, AL-518 may formulate a qualitative conditional scenario but MUST label it as model-dependent or speculative. It MUST NOT report an identified causal effect.

## 9. Counterfactual evaluation modes

- **Logical mode:** tests contradiction and consistency with declared premises.
- **Structural mode:** evaluates consequences within an approved structural/causal model.
- **Physical mode:** checks geometry, material, energy, conservation, kinematic, thermal, electrical and other relevant domain constraints.
- **Operational mode:** checks process, resource, timing, maintenance and safety constraints.
- **Statistical mode:** evaluates uncertainty and distributions under declared assumptions.
- **Empirical mode:** compares model predictions with observations from valid interventions or natural experiments.
- **Comparative mode:** compares multiple admissible models and assumptions.

Passing one mode MUST NOT imply passing all modes. If the physical or operational feasibility owner is absent, the result remains UNKNOWN or BLOCKED.

## 10. Procedures

1. **AL518.01 Register transfer/counterfactual request.** Capture target, purpose, domain, risk and task envelope.
2. **AL518.02 Pin source understanding.** Retrieve AL-436/517 target-scoped evidence and exact source revisions.
3. **AL518.03 Characterize source situation.** Record entities, relations, properties, mechanisms, assumptions and conditions.
4. **AL518.04 Characterize target situation.** Obtain a versioned target context and distinguish known from missing facts.
5. **AL518.05 Decompose contextual differences.** Separate surface, structural, representational, domain and mechanism differences.
6. **AL518.06 Request structural mapping.** Obtain candidate correspondences from AL-513 and relevant domain owners.
7. **AL518.07 Validate mapping receipt.** Check mapping provenance, unmatched elements, rejected correspondences and scope.
8. **AL518.08 Identify candidate invariants.** Request invariants from AL-437 and domain models; do not infer acceptance from similarity.
9. **AL518.09 Identify boundary conditions.** Retrieve AL-514 contextual property significance and model validity limits.
10. **AL518.10 Classify transfer distance.** Record multidimensional qualitative differences without collapsing them into an unsupported scalar.
11. **AL518.11 Select transfer probes.** Build near, changed-representation, boundary, counterexample and mechanism-change cases as appropriate.
12. **AL518.12 Validate transfer instruments.** Require domain rubric, accessibility, task validity and risk review.
13. **AL518.13 Evaluate source baseline.** Verify that the source capability was demonstrated under declared support conditions.
14. **AL518.14 Evaluate target performance.** Record exact responses, evidence and conditions.
15. **AL518.15 Detect negative transfer.** Test whether source knowledge produces a systematic wrong target inference.
16. **AL518.16 Distinguish transfer failure causes.** Route semantic, prerequisite, mapping, mechanism, retrieval and execution gaps to AL-517/436.
17. **AL518.17 Form generalization candidate.** Create a scoped rule hypothesis from multiple mapped cases.
18. **AL518.18 Generate counterexamples and boundaries.** Search known cases, model constraints and domain evidence for refuting or limiting cases.
19. **AL518.19 Compare alternative rules.** Retain competing generalizations and identify observations that distinguish them.
20. **AL518.20 Request abstraction-owner review.** Submit candidate to AL-437; do not mark accepted before receipt.
21. **AL518.21 Register factual baseline.** Pin observed or stipulated facts for a counterfactual query.
22. **AL518.22 Specify antecedent.** Declare exactly what changes and whether the operation is an intervention, assumption or parameter perturbation.
23. **AL518.23 Specify held-fixed and propagated variables.** Distinguish exogenous background, controlled variables and downstream variables.
24. **AL518.24 Select causal/physical model.** Pin model revision, assumptions, equations, parameters and validity domain.
25. **AL518.25 Check logical consistency.** Reject contradictory premises and impossible combinations within declared constraints.
26. **AL518.26 Check causal identifiability.** Request evidence/model-owner assessment; preserve NOT_IDENTIFIABLE when appropriate.
27. **AL518.27 Check physical feasibility.** Request domain checks for conservation, geometry, material, energy and regime constraints.
28. **AL518.28 Check operational and safety feasibility.** Require process and safety owner receipts for real-world action implications.
29. **AL518.29 Evaluate model-relative counterfactual.** Compute or reason through consequences only within approved model semantics.
30. **AL518.30 Perform sensitivity and alternative-model analysis.** Identify assumptions that change the conclusion.
31. **AL518.31 Compare counterfactual with factual baseline.** Explain differences without treating the hypothetical as observed fact.
32. **AL518.32 Preserve scenario branch.** Keep hypothetical state separate from canonical factual world state.
33. **AL518.33 Produce transfer/counterfactual dossier.** Include mappings, evidence, assumptions, results and unresolved questions.
34. **AL518.34 Update understanding evidence.** Return scoped transfer evidence to AL-436/517 for assessment.
35. **AL518.35 Escalate unresolved or high-risk claims.** Request domain expert or human review.
36. **AL518.36 Invalidate stale conclusions.** Reassess after source, target, mapping, model, context, boundary or evidence revision.

## 11. Result and assurance states

- **TRANSFER_DEMONSTRATED:** valid target performance demonstrates the specified capability under recorded conditions.
- **NEAR_TRANSFER_ONLY:** capability demonstrated only in structurally close target cases.
- **FAR_TRANSFER_DEMONSTRATED:** capability demonstrated in a distant context with validated mapping and domain criteria.
- **PARTIAL_TRANSFER:** some target relations or operations transferred, others did not.
- **NEGATIVE_TRANSFER_OBSERVED:** prior knowledge caused a documented target error under valid assessment.
- **TRANSFER_NOT_DEMONSTRATED:** valid assessment did not demonstrate target capability.
- **INCONCLUSIVE:** assessment cannot distinguish relevant hypotheses or is not comparable.
- **NOT_ASSESSED:** no valid target assessment occurred.
- **GENERALIZATION_CANDIDATE:** proposed rule awaiting owner validation.
- **GENERALIZATION_ACCEPTED:** versioned AL-437/domain-owner receipt exists for declared scope.
- **GENERALIZATION_RESTRICTED:** rule retained only under narrowed conditions.
- **GENERALIZATION_REFUTED:** evidence or counterexample contradicts the declared rule.
- **COUNTERFACTUAL_MODEL_CONSISTENT:** query is consistent with the selected model only.
- **COUNTERFACTUAL_PHYSICALLY_FEASIBLE:** model consistency plus required physical feasibility receipts.
- **COUNTERFACTUAL_CAUSALLY_IDENTIFIED:** causal quantity identified under approved assumptions/evidence.
- **COUNTERFACTUAL_SPECULATIVE:** plausible scenario without sufficient causal or empirical grounding.
- **COUNTERFACTUAL_NOT_IDENTIFIABLE:** causal effect cannot be identified from available model/evidence.
- **BLOCKED / UNKNOWN / STALE:** required information, owner authority or current revisions are missing.

These states are not interchangeable. In particular, model consistency does not imply physical feasibility, physical feasibility does not imply causal identification, and causal identification does not mean the counterfactual outcome was observed.

## 12. Worked engineering example: bearing and spindle

Source case: a bearing operating in a characterized spindle regime, with known geometry, load, speed, lubricant, temperature, mounting, cooling and measurement conditions.

Target case: a different bearing type or spindle duty cycle. Surface similarity (both are called bearings) is insufficient. AL-518 requests mapping of load paths, contact geometry, lubrication regime, speed range, preload, stiffness, thermal path, contamination and mounting constraints.

Transfer question: can a relation about temperature or life from the source be used in the target? The answer depends on accepted mapping, validity domains and mechanism invariance. A change from one lubrication regime to another may invalidate direct transfer even when nominal speed and load are similar.

Counterfactual question: "What would happen if rotational speed increased while the external load and cooling boundary were held at the declared values?" The model must state which downstream quantities—frictional power, lubricant behavior, internal temperature and thermal expansion—are allowed to change. Freezing all downstream variables would suppress the very causal effects under investigation.

The result must identify model assumptions, parameter ranges, uncertainty, regime boundaries and physical feasibility. A simulation result is a model-conditional prediction, not a measured bearing outcome. A physical test or validated data source is required for empirical confirmation.

## 13. Safety and governance

- Never turn hypothetical scenarios into factual world-state records.
- Never recommend a real intervention from a speculative counterfactual.
- High-risk engineering, medical, aviation, energy, transport and industrial safety domains require authorized domain and safety review.
- Counterfactual tests must not prescribe dangerous real-world experiments; use simulation or expert-approved procedures where needed.
- Do not infer a person's general intelligence or ability from transfer performance.
- Preserve uncertainty, counterexamples, rejected mappings and model revisions.
- Do not use similarity alone to transfer legal, medical or safety-critical conclusions.
- Keep personal learning evidence purpose-limited and governed by AL-517.
- Any external action must remain under the existing authorization and human approval architecture.

## 14. Acceptance criteria

A transfer dossier is acceptable only if:
- source and target are independently characterized;
- target task and capability are explicit;
- mapping is owner-validated and scope-bounded;
- surface and structural differences are distinguished;
- invariants and validity conditions are explicit;
- assessment instrument and rubric are valid;
- support level and conditions are recorded;
- negative transfer and boundary cases are considered;
- conclusion is limited to tested scope.

A counterfactual dossier is acceptable only if:
- factual baseline is pinned;
- antecedent and intervention semantics are explicit;
- held-fixed variables and propagated variables are distinguished;
- model revision, assumptions and validity domain are recorded;
- logical, physical and operational feasibility are separately qualified;
- causal identifiability is assessed;
- sensitivity and alternative models are considered where material;
- hypothetical branch is kept separate from factual state;
- output labels model-relative versus empirically established claims correctly.

A generalization is reusable only after a versioned owner receipt states its quantifier, scope, validity domain, evidence, counterexamples and limitations.

## 15. Explicit non-goals

AL-518 does not create a new general understanding engine, autonomous scientific truth engine, universal transfer score, universal causal discovery system, replacement for physical experiments, domain-free analogy engine, automatic certification of professional competence, unrestricted rule induction, autonomous high-risk experiment planner, or self-modifying knowledge authority. It does not own the canonical world model, abstraction hierarchy, assessment rubrics, causal model registry or safety authorization.

## 16. Maturity and verification boundary

This is an L1 documentary architecture specification. The 100 invariants and 72 scenarios are proposed assurance obligations, not evidence of runtime correctness. No implementation, learner study, physical experiment, validated causal model, SQL execution, runtime integration, CI or GitHub Actions validation is claimed or introduced.


## AL-519 interface — transfer and counterfactual test integration

AL-518 remains owner of transfer, generalization assurance and counterfactual semantics. AL-519 may request transfer, boundary and counterfactual tests to discriminate hypotheses; it must consume AL-518 validity receipts and keep hypothetical branches separate from factual state. A counterfactual or simulation output is not an empirical observation.
