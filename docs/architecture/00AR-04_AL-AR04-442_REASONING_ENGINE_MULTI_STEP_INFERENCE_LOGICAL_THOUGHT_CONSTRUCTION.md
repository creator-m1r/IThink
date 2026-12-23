# AL-AR04-442 — Reasoning Engine, Multi-Step Inference & Logical Thought Construction

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-441 Executive Cognitive Control, Goal Maintenance & Coordinated Reasoning.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Purpose and scope

AL-442 specifies the mechanisms by which the unified IThink Cognitive Identity constructs explicit arguments, performs multi-step inference, derives consequences from premises, generates and compares explanations, generalizes from observations, transfers relational structure by analogy, handles defeasible rules and conflicting arguments, and revises conclusions when evidence or assumptions change.

Its central object is not a free-standing answer but a **traceable inference episode**: a bounded transformation from identified inputs to a conclusion or unresolved question, with explicit inference mode, rule applications, substitutions, intermediate propositions, dependencies, counterarguments, uncertainty, validity conditions and verification status.

AL-442 answers:
- What exactly is the conclusion being considered?
- Which premises and background assumptions support it?
- Which inference mode is being used, and why is that mode appropriate?
- Which rule licenses each transition?
- Are the transitions deductively valid, defeasible, probabilistic, explanatory, inductive or analogical?
- Which variables, quantifiers, types, time intervals and contexts are involved?
- Can the inference be independently reconstructed?
- Which counterexample, defeater or contradictory argument would invalidate or weaken it?
- What changes if a premise, rule, source or context is revised?
- What is known, what follows, what is merely supported, what is hypothesized, and what remains unknown?

AL-442 does **not** own the canonical World Model, general semantic understanding, scientific research lifecycle, executive operation scheduling, strategic choice, or durable knowledge governance. It operates over typed, provenance-bearing representations supplied by their canonical owners and emits structured inference results for those owners to evaluate or store.

## 2. Architectural ownership and boundaries

| Owner | Canonical responsibility | AL-442 contract |
|---|---|---|
| AL-073 | one unified Cognitive Identity/runtime | all inference is performed within one shared mind and identity |
| AL-103 | language representation and grounding | supplies grounded linguistic propositions and source spans |
| AL-113 / AL-423 | canonical cognitive state and World Model | supply versioned facts, entities, relations and world constraints |
| AL-105/107 and provenance services | source/provenance foundations | provide source identities, trust/evidence records and derivation ancestry |
| AL-118 | retrieval | retrieves premises, rules, arguments and prior episodes |
| AL-120 | typed bindings and constraints | validates proposition types, variables, bindings and constraints |
| AL-127–129 | conceptual/relational representation and associated knowledge structures | supply canonical representations and relation schemas where applicable |
| AL-179 | categorization | owns category membership and categorization operations |
| AL-180 | structural analogy | owns canonical structural analogy and relation-mapping capability; AL-442 consumes validated mappings or requests them |
| AL-247–250 / AL-095/100 | causal/internal models and experimentation/transfer | own causal-model construction, intervention and empirical transfer mechanisms; AL-442 may reason over their outputs |
| AL-413 | durable knowledge governance | approves durable promotion, rule updates and canonical belief revisions |
| AL-418 | episodic/temporal memory | supplies episodes and temporal provenance |
| AL-420 | workflow orchestration | schedules multi-step workflows and external service coordination |
| AL-427 | value evaluation and strategic choice | evaluates importance and selects among outcomes, not logical validity |
| AL-429 | scientific discovery, hypothesis testing and evidence synthesis | owns scientific question lifecycle, study design, empirical evidence appraisal and scientific conclusions |
| AL-435 | epistemic self-state/metacognition | owns system-level knowledge/uncertainty self-assessment; AL-442 emits inference-local epistemic diagnostics |
| AL-436 | cognitive integration, meaning construction and unified understanding | owns semantic integration and meaning construction; AL-442 consumes semantically grounded propositions |
| AL-437 | conceptual abstraction and hierarchical generalization | owns abstraction/category hierarchy/generalized concept formation; AL-442 consumes typed abstractions and may generate candidate rules for owner review |
| AL-438 | curiosity, anomaly and opportunity discovery | supplies candidate questions/opportunities; AL-442 can reason about them without claiming ownership of discovery |
| AL-439 | attention | allocates attentional access to premises, conflicts and inference targets |
| AL-440 | working memory and context continuity | stores active premises, intermediate results, open variables and inference context |
| AL-441 | executive cognitive control | selects and sequences reasoning operations, monitors goal progress and recovery |
| AL-442 | explicit inference and argument construction | owns inference-step semantics, proof/argument graphs, derivation and counterargument analysis |

### Boundary rules

1. AL-442 does not create a second canonical knowledge graph. It references World Model entities and proposition identities.
2. AL-442 does not decide the meaning of ambiguous language; it requires grounded semantic representations from AL-103/436 or marks the input unresolved.
3. AL-442 does not own generalization/category formation; it may derive a candidate general rule from cases, but AL-437/179 govern abstraction and category promotion.
4. AL-442 does not own scientific inquiry. When an inference becomes a scientific hypothesis or requires empirical adjudication, hand off to AL-429.
5. AL-442 does not own causal discovery or intervention. It may use a versioned causal model from its owner; correlation or explanatory fit alone is not causal proof.
6. AL-442 does not assign strategic value or choose a life/work goal; AL-427 and AL-441 retain those responsibilities.
7. AL-442 may calculate inference-local support/conflict measures, but global epistemic self-state and confidence calibration remain AL-435-owned.
8. AL-442 may produce candidate knowledge and candidate rules, but durable canonical promotion requires AL-413 governance.
9. AL-442 does not equate plausibility, probability, argument acceptance, deductive validity and truth. These are separate properties.
10. Parallel proof branches are computations within one cognitive identity, not independent agents.

## 3. Operational definitions

- **Proposition:** a typed, context-bound claim with explicit semantic content, polarity, quantification, temporal scope and provenance.
- **Premise:** a proposition admitted as an input to a particular inference under a declared status and scope.
- **Assumption:** an explicitly introduced proposition not established by the current evidence, whose dependency is retained.
- **Background theory:** a versioned set of definitions, strict rules, defeasible rules, constraints and domain axioms.
- **Inference rule:** a declared transformation schema specifying premises, substitutions, side conditions and conclusion.
- **Inference step:** one application of a rule to identified premise instances with a recorded substitution and result.
- **Derivation:** an ordered or partially ordered graph of inference steps and intermediate propositions.
- **Argument:** a structured support relation from a premise set/assumptions through rules to a conclusion.
- **Proof:** a derivation meeting the soundness/completeness conditions of a specified formal system and semantics; a plausible explanation is not automatically a proof.
- **Deduction:** inference in which the conclusion follows necessarily from premises under a declared logic and interpretation.
- **Induction:** projection/generalization from observed cases to a broader pattern or prediction; support is ampliative and defeasible, not deductive entailment.
- **Abduction:** generation of one or more hypotheses that, with background knowledge, could explain an observation; explanatory fit does not establish truth or causation.
- **Analogy:** transfer of a candidate relation or inference from a source structure to a target structure after explicit structural mapping and evaluation; transferred claims remain hypotheses until independently supported.
- **Defeasible inference:** a normally acceptable inference that may be defeated by additional information or exceptions.
- **Probabilistic inference:** inference whose result is a probability distribution or probability statement under an explicit model, assumptions and conditioning evidence.
- **Causal inference:** inference about causal structure/effects under causal assumptions and identification conditions; canonical causal model ownership remains external.
- **Argumentation framework:** a structured set of arguments and attack/defeat relations, with a declared semantics for acceptable sets or conclusions.
- **Strict rule:** a rule whose application is non-defeasible within its declared formal theory.
- **Defeasible rule:** a rule whose conclusion may be withdrawn when a valid exception/defeater is introduced.
- **Rebutting defeater:** an argument supporting a contrary conclusion.
- **Undercutting defeater:** an argument challenging the applicability or support link of another inference without necessarily proving its conclusion false.
- **Undermining defeater:** an argument challenging a premise or its admissibility.
- **Counterexample:** a case satisfying the stated scope/conditions while contradicting a proposed universal claim or rule.
- **Contradiction:** an explicitly represented incompatibility between propositions under the same relevant context, time, meaning and interpretation.
- **Inconsistency:** a set of propositions/rules that cannot all be satisfied under a declared logic/semantics.
- **Paraconsistent handling:** controlled reasoning in the presence of inconsistency without allowing arbitrary conclusions to follow merely because a contradiction exists.
- **Open-world assumption:** absence of a known proposition is not treated as proof of its negation.
- **Closed-world assumption:** absence may count as false only within a declared, complete and bounded database/domain policy.
- **Entailment:** conclusion relation licensed by the declared formal semantics.
- **Support:** evidence/argument relation that raises justification without guaranteeing entailment or truth.
- **Confidence:** calibrated estimate with scope, method and uncertainty; not a substitute for proof status.
- **Inference provenance:** complete lineage of source propositions, rule versions, substitutions, context, assumptions and transformations.
- **Inference certificate:** machine-checkable or independently inspectable record of a derivation and its verification conditions.
- **Proof obligation:** a specific condition that must be discharged before a result can receive a designated proof/validity status.
- **Defeater set:** known arguments or facts that challenge premises, rules, applicability or conclusion.
- **Minimal explanation:** an explanation whose assumptions cannot be reduced under a declared minimality criterion without losing explanatory adequacy; minimality does not guarantee truth.
- **Alternative derivation:** an independent or structurally different path supporting the same conclusion.
- **Inference revision:** recomputation or invalidation after a premise, rule, source, type, context or owner revision.
- **Conclusion status:** typed status such as PROVED_IN_SYSTEM, DERIVED_DEFEASIBLY, SUPPORTED_INDUCTIVELY, ABDUCTIVE_CANDIDATE, ANALOGICAL_CANDIDATE, PROBABILISTIC_RESULT, REFUTED, CONFLICTED, UNKNOWN or INVALID.
- **Inference-local uncertainty:** uncertainty attributable to missing premises, ambiguous rules, noisy evidence, model assumptions or unresolved defeaters within this inference episode.
- **Truth status:** a status of a proposition under a declared evidence/knowledge policy; it is not identical to confidence or argument acceptance.

## 4. Inference-mode separation

| Mode | Input pattern | Output meaning | Forbidden overclaim |
|---|---|---|---|
| Deduction | premises + strict rules + formal semantics | necessary consequence within the system | “the premises are true in reality” unless independently grounded |
| Induction | observations/cases + sampling assumptions | supported generalization/prediction | universal certainty from finite examples |
| Abduction | observation + background theory | candidate explanation(s) | explanation equals established cause |
| Analogy | source structure + target mapping | candidate transfer/inference | structural similarity proves target fact |
| Defeasible | premises + exception-permitting rule | provisional conclusion absent undefeated defeater | treating defaults as exceptionless laws |
| Probability | evidence + probabilistic model | conditional probability/distribution | treating model output as logical entailment |
| Causal | observations/interventions + causal assumptions | causal claim under identification conditions | deriving causation from correlation alone |
| Argumentation | arguments + attack relations + semantics | accepted/defended/undefeated arguments | argument acceptance equals objective truth |

The engine must label the mode of every material inference step. Hybrid arguments are permitted only when each component and transition is separately typed.

## 5. Normative principles

1. Every proposition has stable identity, typed content, context and provenance.
2. Proposition identity is not conflated with wording or embedding similarity.
3. Every premise has a declared admission status: observed, sourced, derived, assumed, hypothetical, disputed or unknown.
4. Assumptions are never silently converted into facts.
5. Every inference step identifies its rule, version, mode and exact input propositions.
6. Every substitution, variable binding and side condition is recorded.
7. Every conclusion preserves its dependency set.
8. Deductive validity is evaluated relative to a declared logic and interpretation.
9. A valid derivation from false or ungrounded premises does not establish a true real-world conclusion.
10. Inductive conclusions remain ampliative and defeasible.
11. Induction records sample coverage, selection assumptions, counterexamples and scope.
12. Abductive inference generates candidates; it does not certify causal truth.
13. Explanatory quality and empirical confirmation remain separate.
14. Analogical transfer requires explicit source-target mapping and structural evaluation.
15. Analogical conclusions remain candidates until target-domain evidence or proof is supplied.
16. Defeasible rules carry exception conditions and defeat semantics.
17. Rebutting, undercutting and undermining attacks remain distinguishable.
18. Argumentation semantics are named and versioned; acceptance is not implicit.
19. Contradictions are retained and represented, not silently overwritten.
20. Inconsistent premises must not trigger unrestricted explosion unless the declared formal logic explicitly entails it and the consequences are understood.
21. Missing information is not false under open-world policy.
22. Closed-world assumptions require explicit domain completeness and scope.
23. Probability, confidence, support, entailment and truth status remain separate fields.
24. A probability value requires a declared model, event, conditioning evidence and calibration scope.
25. Causal conclusions require an authorized causal model and assumptions; AL-442 cannot infer causality from correlation alone.
26. Type, unit, time, identity and context constraints are checked before rule application.
27. Quantifier scope and variable binding are explicit.
28. Negation, modality, counterfactual and temporal operators retain their semantics.
29. A conclusion cannot be broader than its premises/rules justify without a separately marked ampliative step.
30. A universal rule is challenged by a valid in-scope counterexample.
31. Counterexample search records the search domain and coverage; failure to find one is not proof of absence.
32. Independent derivations are preserved separately until their dependency overlap is known.
33. Circular support is detected; a proposition cannot justify itself solely through a cycle.
34. A premise derived from the conclusion cannot be counted as independent evidence for that conclusion.
35. Duplicate evidence is not double-counted as independent support.
36. Conflicting sources retain their separate provenance and interpretation.
37. Rule conflicts require an explicit priority/semantics policy; arbitrary insertion order is forbidden.
38. Inference results are reproducible from immutable input and rule versions.
39. A changed premise or rule invalidates or revalidates all dependent conclusions.
40. Revisions preserve the previous derivation and explain what changed.
41. Proof certificates are checked by an independent checker where a formal proof status is claimed.
42. A natural-language explanation must correspond to the formal derivation and may not add unsupported steps.
43. Unresolved ambiguity blocks conclusions that depend materially on it or yields explicit branches.
44. Multiple possible interpretations may be evaluated in parallel without prematurely selecting one.
45. The engine must expose missing premises and unbound variables as open obligations.
46. A reasoning result can be UNKNOWN without being a failure.
47. A failed proof attempt is not evidence that the proposition is false.
48. Refutation requires a valid contrary derivation, counterexample or contradiction under declared semantics.
49. Inference mode cannot be relabeled after the fact to inflate certainty.
50. Multi-step reasoning retains intermediate propositions and exact dependency paths.
51. Search/pruning policies cannot silently remove a materially relevant alternative without recording the criterion.
52. Resource limits yield INCOMPLETE/BOUNDED_SEARCH, not INVALID or REFUTED.
53. The engine does not promote candidate general rules to canonical knowledge without AL-437/413 governance.
54. Scientific claims requiring empirical adjudication hand off to AL-429.
55. Semantic ambiguity and meaning construction hand off to AL-103/436.
56. Analogy mapping ownership remains AL-180; inference over accepted mapping remains AL-442.
57. Causal model construction and intervention ownership remain with causal-model owners.
58. Executive sequencing remains AL-441-owned.
59. Working-state storage remains AL-440-owned.
60. Attention allocation remains AL-439-owned.
61. Strategic value/choice remains AL-427-owned.
62. Durable knowledge revision remains AL-413-governed.
63. Explicit inference and proof do not establish consciousness or human-equivalent understanding.

## 6. Canonical inference structures

These are logical contracts, not a mandate to create duplicate databases. Reuse canonical entity, proposition, source and rule stores where they already exist.

### 6.1 Proposition
proposition_id; canonical_semantic_ref; predicate_or_operator; typed_arguments; polarity; quantifier_scope; temporal_scope; modality; context_ref; interpretation_ref; status; provenance_ref; version.

### 6.2 PremiseAdmission
admission_id; proposition_ref; inference_episode_ref; admission_status; source_ref; trust/evidence_ref; scope; assumptions; admission_reason; validity_interval; version.

### 6.3 InferenceRule
rule_id; rule_name; inference_mode; formal_schema; premise_patterns; conclusion_pattern; variable_constraints; side_conditions; exception_conditions; logic_semantics_ref; owner; version; status.

### 6.4 InferenceStep
step_id; inference_episode_ref; rule_ref; input_proposition_refs; substitution_map; side_condition_results; output_proposition_ref; dependency_refs; mode; local_status; checker_ref; version.

### 6.5 Argument
argument_id; conclusion_ref; premise_refs; assumption_refs; inference_step_refs; support_kind; strength_dimensions; context_ref; provenance_ref; status; version.

### 6.6 AttackRelation
attack_id; attacker_argument_ref; target_argument_ref; attack_kind; evidence_refs; semantics_ref; scope; status; version.

### 6.7 InferenceEpisode
episode_id; target_question_or_conclusion; context_ref; inference_mode_plan; premise_admissions; background_theory_revision; rule_set_revision; derivation_graph_ref; alternatives; open_obligations; resource_limits; result_status; audit_ref; version.

### 6.8 DerivationCertificate
certificate_id; conclusion_ref; inference_episode_ref; formal_system_ref; proof_steps; substitutions; side_conditions; assumptions; checker_identity; checker_version; verification_result; reproducibility_digest.

### 6.9 DefeaterRecord
defeater_id; target_step_or_argument; defeater_kind; challenger_refs; scope; activation_conditions; effect; resolution_status; provenance.

### 6.10 InferenceUncertainty
uncertainty_id; source_of_uncertainty; affected_step_or_conclusion; uncertainty_kind; estimate_or_interval; calibration_ref; missing_information; sensitivity; owner; status.

### 6.11 Counterexample
counterexample_id; target_rule_or_claim; case_representation; scope_match; contradiction_witness; source_or_simulation_ref; validation_status; limitations.

### 6.12 InferenceRevision
revision_id; affected_episode; changed_premise_rule_source_or_context; prior_result; new_result; invalidated_descendants; recomputed_descendants; explanation; version.

### 6.13 InferenceCertificate
certificate_id; input_manifest; rule_manifest; derivation_manifest; proof_or_support_status; unresolved_defeaters; verification_report; independent_reproduction_status.

## 7. Thirty-six algorithms

**AL442.01 — Establish an inference episode.** Receive a question, target proposition or requested consequence from AL-441/owner. Resolve context, scope, intended inference mode, resource bounds and output contract. Create an immutable episode identity. Reject a request whose target or context cannot be represented without recording ambiguity. Verify that every episode has a target and provenance.

**AL442.02 — Normalize and type propositions.** Consume grounded propositions from AL-103/436 and canonical references from AL-113/423. Validate predicate, arguments, types, units, polarity, quantifiers, time, modality and context. Preserve source wording separately from canonical semantic identity. Mark unresolved ambiguity instead of guessing. Verify type consistency and stable identity.

**AL442.03 — Admit premises and assumptions.** For each candidate input, record whether it is observed, sourced, derived, assumed, hypothetical, disputed or unknown; preserve source and validity scope. Separate assumptions from evidence. Reject silent promotion. Verify each premise admission has an explicit status and provenance.

**AL442.04 — Retrieve applicable rules and background theory.** Query AL-118 and canonical rule owners for definitions, strict/defeasible rules, constraints and formal semantics. Check version, domain, scope, exceptions and validity. Do not treat retrieved text as executable rule until formalized and authorized. Verify each rule has owner and schema.

**AL442.05 — Select and declare inference mode.** Classify the requested transition as deductive, inductive, abductive, analogical, defeasible, probabilistic, causal or mixed. Explain the input/output contract and forbidden overclaims. If mode is ambiguous, branch or request clarification. Verify every material step has a declared mode.

**AL442.06 — Construct the inference graph.** Build a directed dependency graph from admitted premises, rules, intermediate propositions and target. Record AND/OR premise structure, substitutions and side conditions. Detect cycles and orphan nodes. Preserve alternative derivations. Verify the graph is connected to its declared inputs and target or records unresolved gaps.

**AL442.07 — Perform strict deductive inference.** Match premise patterns to strict rules, compute substitutions, validate all side conditions and produce a conclusion with a formal derivation. Check soundness relative to declared logic/semantics. Never infer real-world truth from validity alone. Verify every output step is checker-addressable.

**AL442.08 — Perform multi-step deduction and chaining.** Apply rule chains over intermediate propositions while preserving exact dependency ancestry. Use bounded agenda/search policies and avoid circular re-derivation. Distinguish derived facts from input facts. Verify each path can be reconstructed from rule applications.

**AL442.09 — Perform unification and variable binding.** Unify typed terms and variables under AL-120 constraints; record substitutions, occurs checks, identity constraints, units and temporal scopes. Reject incompatible bindings. Verify substitution consistency across the entire derivation.

**AL442.10 — Evaluate quantifiers, negation and scope.** Handle universal/existential quantifiers, negation, implication, modality and scope-sensitive expressions under explicit formal semantics. Prevent invalid quantifier movement or negation distribution. Verify transformations are licensed by the selected logic.

**AL442.11 — Generate inductive generalizations.** Derive candidate patterns from observed cases with explicit sample population, sampling assumptions, coverage, exceptions and counterexamples. Distinguish enumerative, analogical-statistical and model-based induction where relevant. Emit supported generalization/prediction with uncertainty, never deductive proof. Hand category/schema promotion to AL-437/179.

**AL442.12 — Generate abductive explanations.** Given observations and background theory, construct alternative hypotheses that could explain the observation. Check consistency, explanatory coverage, assumptions, causal status and missing evidence. Rank dimensions such as coverage, simplicity and compatibility separately; do not collapse into an opaque score. Mark every result ABDUCTIVE_CANDIDATE and route empirical tests to AL-429.

**AL442.13 — Evaluate explanatory alternatives.** Compare abductive candidates against observations, background knowledge, independent evidence, anomalies and possible defeaters. Track explanatory fit separately from probability and causal identification. Preserve alternatives and disconfirming evidence. Verify no candidate is promoted to fact solely because it is the best among current candidates.

**AL442.14 — Consume and evaluate analogical mappings.** Request source-target structural mapping from AL-180 or consume an approved mapping. Check relation preservation, role alignment, systematicity, target constraints and mismatches. Generate only candidate target inferences and label transferred assumptions. Verify analogical transfer cannot receive deductive status without an independent proof.

**AL442.15 — Apply defeasible rules.** Apply exception-permitting rules only when their scope and priority semantics are explicit. Record assumptions and conditions that would defeat the conclusion. Re-evaluate when new exceptions appear. Verify defeasible outputs remain retractable.

**AL442.16 — Construct arguments and attack relations.** Assemble arguments with explicit premises, assumptions, rules and conclusions. Generate rebutting, undercutting and undermining attack relations from conflicting conclusions, rule challenges or premise challenges. Preserve each argument's identity and lineage. Verify attacks target a stated component.

**AL442.17 — Evaluate argumentation semantics.** Apply a declared semantics (e.g. grounded, preferred, stable or another formally specified semantics) to the attack graph. Record extensions, accepted/rejected/undecided arguments and semantics version. Do not equate acceptance with truth. Verify results against semantics-specific conditions.

**AL442.18 — Detect contradictions and inconsistency.** Compare propositions under compatible identity, meaning, time, modality and context. Determine whether conflict is direct, rule-level, source-level or apparent. Preserve both sides. Use declared paraconsistent or other logic to avoid unintended explosion. Verify contradiction witnesses and scope.

**AL442.19 — Search for counterexamples.** For universal/general claims and rules, construct targeted counterexample queries from scope, exception classes, boundary cases and adversarial substitutions. Record search coverage and validated counterexamples. Absence of found counterexamples is not proof. Verify every counterexample satisfies the target claim's stated antecedent/scope.

**AL442.20 — Evaluate probabilistic inference.** Consume explicit probabilistic models and evidence; validate event definitions, conditioning, model assumptions, calibration domain and dependency structure. Produce distributions/intervals and sensitivity rather than unsupported point certainty. Do not translate probability into logical entailment. Verify the model and evidence revision are recorded.

**AL442.21 — Reason with incomplete and open-world information.** Track unknown, absent, unobserved, inaccessible and explicitly false states separately. Apply closed-world assumptions only under an explicit completeness policy. Expose missing premises and unresolved variables. Verify absence is never treated as negation by default.

**AL442.22 — Handle conflicting and inconsistent evidence.** Preserve source-level disagreement, temporal mismatch, definition mismatch, measurement uncertainty and true logical contradiction as separate conflict classes. Avoid arbitrary majority voting. Route source quality and evidence appraisal to canonical owners. Verify no conflicting record is silently overwritten.

**AL442.23 — Track dependency and provenance.** For each conclusion, record complete premise, assumption, source, rule, substitution, model and context lineage. Identify shared evidence between apparently independent arguments. Prevent circular support and double counting. Verify a conclusion can be traced to all ultimate inputs.

**AL442.24 — Evaluate conclusion strength and status.** Assign a typed conclusion status: PROVED_IN_SYSTEM, DERIVED_DEFEASIBLY, SUPPORTED_INDUCTIVELY, ABDUCTIVE_CANDIDATE, ANALOGICAL_CANDIDATE, PROBABILISTIC_RESULT, REFUTED, CONFLICTED, UNKNOWN or INVALID. Keep support dimensions and confidence separate. Verify status follows inference mode and evidence.

**AL442.25 — Build and verify derivation certificates.** Serialize proof steps, rule versions, substitutions, assumptions and side conditions. Run or request an independent checker for formal proof claims. For non-deductive results, generate an auditable support certificate, not a proof certificate. Verify checker identity and reproducibility digest.

**AL442.26 — Explain the reasoning chain.** Generate a human-readable explanation aligned step-for-step with the derivation graph. Show which premises are facts, assumptions or hypotheses; explain inference mode, uncertainty, alternatives and defeaters. Prevent natural-language explanation from adding unsupported reasoning. Verify explanation references actual step IDs.

**AL442.27 — Conduct sensitivity and premise-dependence analysis.** Identify which premises, rules, assumptions, mappings or model parameters are necessary for the conclusion. Remove or perturb selected inputs and recompute bounded alternatives. Record conclusion stability and fragile dependencies. Verify no sensitivity result is misrepresented as proof of robustness.

**AL442.28 — Revise conclusions after new information.** On premise, rule, source, context, model or type revision, identify all dependent inference nodes; invalidate or recompute affected descendants. Preserve prior outputs and revision history. Verify stale conclusions cannot remain current without revalidation.

**AL442.29 — Maintain alternative derivations and branch comparison.** Preserve multiple proof paths, explanations and interpretations. Compare shared premises, independent support, rule diversity and unresolved conflicts. Avoid counting correlated derivations as independent evidence. Verify branch pruning records a reason and retained alternatives.

**AL442.30 — Detect circular reasoning and epistemic leakage.** Search dependency graphs for cycles, conclusion-to-premise leakage, duplicate source use, hidden assumptions and circular rule justification. Block unsupported self-confirming loops. Verify all cycles are either formally justified fixed-point semantics or flagged.

**AL442.31 — Apply temporal, contextual and modal reasoning.** Ensure premises and conclusions are scoped to compatible time intervals, contexts, possible/actual status and modalities. Distinguish change over time from contradiction. Request World Model updates when facts are stale. Verify temporal/modal rules are explicit.

**AL442.32 — Transfer reasoning results across domains under constraints.** Use approved abstraction or analogy interfaces to map relational patterns into a target domain. Validate type compatibility, preserved relations, target-specific constraints and missing mechanisms. Mark transferred claims as candidates until target validation. Do not perform causal or scientific validation outside canonical owners.

**AL442.33 — Coordinate with executive control and working memory.** Receive operation sequencing from AL-441; store active premises, intermediate results, open variables and checkpoints through AL-440; request attention via AL-439. Report blockers, completed substeps and resource bounds. Verify AL-442 does not own scheduling or storage.

**AL442.34 — Audit inference integrity.** Check mode labels, premise status, rule versions, types, substitutions, dependency closure, provenance, counterexamples, defeaters, uncertainty, proof certificates and owner boundaries. Produce reproducible audit findings. Verify each finding links to concrete evidence.

**AL442.35 — Prepare candidate knowledge for governance.** Package verified derivations, candidate rules, source provenance, limitations, counterexamples and uncertainty for AL-413 and relevant knowledge owners. Route scientific conclusions to AL-429 and abstractions to AL-437/179. Do not directly mutate canonical durable knowledge. Verify promotion requires owner acceptance.

**AL442.36 — Close, suspend or escalate an inference episode.** Close as verified only when its output contract is met and all required checks are complete. Suspend with checkpoint when work is incomplete; escalate when evidence, semantics, expertise or authorization is missing. Return UNKNOWN/INCOMPLETE rather than inventing a conclusion. Verify final status and open obligations.

## 8. End-to-end reasoning lifecycle

1. Receive a question or target proposition and establish a scoped inference episode.
2. Ground and type propositions without changing their meaning.
3. Admit premises with explicit epistemic status, source and validity scope.
4. Retrieve formal rules, background theory and declared semantics.
5. Select and label the inference mode for each transition.
6. Construct a dependency graph and identify missing premises/open variables.
7. Execute bounded inference operations, preserving intermediate steps.
8. Generate alternative derivations, explanations and counterarguments where applicable.
9. Search for contradictions, defeaters, counterexamples and circular support.
10. Evaluate the result using mode-appropriate validity/support criteria.
11. Produce a derivation or support certificate and a faithful natural-language explanation.
12. Recompute affected conclusions when inputs or rules change.
13. Hand off scientific adjudication, abstraction promotion, causal model updates and durable knowledge changes to their owners.
14. Close only with verified result, explicit uncertainty, UNKNOWN, INCOMPLETE, suspension or escalation.

## 9. Maturity, acceptance and limits

Maturity scale: L0 conceptual; L1 specified; L2 structurally audited; L3 locally implemented; L4 independently reproduced; L5 operationally validated. This document proposes L1 only.

Acceptance requires:
- 36 sequential detailed algorithms;
- explicit proposition, premise, rule, inference-step, argument, attack, derivation, uncertainty and revision contracts;
- distinct semantics for deduction, induction, abduction, analogy, defeasible, probabilistic and causal reasoning;
- explicit treatment of quantifiers, variables, type constraints, time, modality, open-world assumptions and inconsistency;
- provenance, counterexample, defeater, dependency and circularity checks;
- typed conclusion statuses and separate validity/support/confidence/truth;
- 63 invariants, 10 read-only projections and 96 unique validation scenarios;
- source dossier and index updates;
- structural read-back;
- no runtime, scientific, biological or empirical claims without evidence.

Known limits:
- No single logic is appropriate for every domain, representation or inference task.
- Deductive proof is relative to formal semantics and does not establish premise truth.
- Induction is sensitive to sampling, distribution shift and selection assumptions.
- Abduction is underdetermined: multiple hypotheses can explain the same observation.
- Analogy can transfer structure incorrectly when relations or constraints do not align.
- Defeasible reasoning depends on explicit exception and priority policies.
- Probability depends on model specification, calibration and evidence quality.
- Causal inference requires assumptions and identification strategies not supplied by correlation alone.
- Argumentation semantics can produce multiple extensions or undecided conclusions.
- Search limits can prevent finding a proof or counterexample; bounded failure is not refutation.
- Natural-language explanation can diverge from formal derivation unless checked.
- This architecture is an engineering proposal, not proof of human-like reasoning, consciousness or general intelligence.

## 10. Research questions

1. How should IThink select among multiple formal logics without hiding semantic incompatibilities?
2. How can the system detect when a natural-language proposition is not sufficiently grounded for formal inference?
3. Which proof search and pruning policies preserve completeness for the selected fragment?
4. How can it distinguish independent evidence from multiple derivations sharing the same source?
5. How should induction adapt to distribution shift and biased sampling?
6. How can abductive search represent competing explanations without premature ranking?
7. Which argumentation semantics are appropriate when evidence is incomplete and inconsistent?
8. How can analogy transfer be constrained by target-domain mechanisms and boundary conditions?
9. How should probability and confidence calibration be represented without a universal scalar?
10. How can derivation certificates remain inspectable across long, revisable reasoning episodes?
