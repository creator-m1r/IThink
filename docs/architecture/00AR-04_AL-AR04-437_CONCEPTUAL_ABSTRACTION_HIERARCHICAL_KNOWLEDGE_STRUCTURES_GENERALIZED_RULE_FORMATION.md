# AL-AR04-437 — Conceptual Abstraction, Hierarchical Knowledge Structures & Generalized Rule Formation

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Prerequisite context:** AL-AR04-435 epistemic state; AL-AR04-436 integration and meaning construction. Their open/unmerged state must be checked before merge planning.  
**Canonical related owners:** AL-AR04-073 unified cognitive runtime and constitution; AL-AR04-113 World Model; AL-AR04-116 entity persistence; AL-AR04-117 associative relation discovery; AL-AR04-119 chunking; AL-AR04-120 typed binding and invariants; AL-AR04-121 skill composition; AL-AR04-125 compositional synthesis; AL-AR04-127 generalization/search; AL-AR04-128 bounded search; AL-AR04-129 algorithmic verification; AL-AR04-179 categorization and relational learning; AL-AR04-180 structural analogy; AL-AR04-247–250 internal models, causal transfer and transferability estimation; AL-AR04-435/436.

## 1. Purpose and central problem

AL-437 specifies how one unified cognitive system can derive reusable abstractions, concepts, hierarchies, schemas, principles and candidate generalized rules from grounded, provenance-bearing examples and integrated models. It must preserve the particulars from which an abstraction was derived, distinguish essential structure from accidental correlation, discover when a proposed generalization applies, and detect when it fails.

The objective is not to compress many records into one short description. The objective is to construct a *testable generalization* that:
- states what is invariant across a declared set of instances;
- identifies which properties, relations, roles, mechanisms and constraints vary;
- defines membership and non-membership conditions;
- explains the abstraction's scope, granularity and intended use;
- generates predictions for previously unseen cases;
- exposes counterexamples and exceptions;
- records evidence, lineage, uncertainty and competing abstractions;
- can be revised without erasing its source instances or prior versions.

The critical distinction is between **abstraction** (constructing a representation that preserves selected structure while disregarding other detail) and **generalization** (transferring a claim, rule, expectation or procedure to new cases). Abstraction does not guarantee that the resulting generalization is valid. An abstraction can be useful for one task and misleading for another.

## 2. Architectural ownership and non-duplication

AL-437 owns orchestration of abstraction discovery, candidate concept/rule construction, hierarchy proposal, scope definition, exception analysis and validation planning across canonical owners. It does not own all category learning, analogy, search, causal modeling or knowledge persistence.

| Owner | Canonical responsibility retained | AL-437 boundary |
|---|---|---|
| AL-073 / constitution | one Cognitive Identity, shared Working State, common memory and runtime | all procedures remain within one identity; no independent agent/mind |
| AL-113 | canonical World Model and state synchronization | consume snapshots and submit reviewed update proposals only |
| AL-116 | persistent entity correspondence | reuse canonical entity identity; do not rebuild tracking |
| AL-117 | associative relation discovery | consume candidate associations; never equate association with abstraction |
| AL-119 | chunk formation and memory packaging | propose stable reusable structures; owner decides canonical chunking |
| AL-120 | typed slots, invariants and constraint-preserving binding | use type contracts and reject invalid instantiations |
| AL-121/125 | skill composition and compositional algorithm synthesis | provide validated abstract schemas as inputs; do not own execution |
| AL-127/128/129 | generalization/search, bounded search, algorithm verification | delegate search budget, candidate exploration and formal verification |
| AL-179 | category learning and relational categorization | AL-437 coordinates cross-category abstraction/hierarchy proposals; does not duplicate its learner |
| AL-180 | analogical structural mapping | consume mappings and disanalogies; does not create a second analogy engine |
| AL-095/100/247–250 (including AL-AR04-250 transferability estimation) | causal models, internal simulation, causal transfer and transferability estimation | request mechanism/scope validation; do not infer causal invariance independently |
| AL-435 | canonical epistemic state, provenance, uncertainty, competence and understanding assessment | attach claims and evidence references; do not duplicate epistemic profiles |
| AL-436 | task-scoped semantic integration and whole-model coherence | consume integrated episodes and submit abstraction requests; do not duplicate meaning construction |
| AL-434 | resource telemetry and homeostatic budgets | request bounded work; no duplicate scheduler or telemetry |
| AL-105/107 | metacognitive control, uncertainty and epistemic risk | request control/risk evaluation; no duplicate estimator |

When an owner is unavailable, the dependent result is UNKNOWN, UNASSESSED, UNAVAILABLE or BLOCKED. AL-437 must not silently replace that owner with an undocumented local procedure.

## 3. Normative principles

1. **One mind, shared state.** All abstraction procedures belong to one Cognitive Identity and common Working State.
2. **Preserve instances.** An abstraction never replaces or deletes the observations, examples, episodes, source records or specific models from which it was derived.
3. **No evidence laundering.** A derived rule inherits lineage and limitations; repeated copies of one source do not become independent evidence.
4. **Task-conditioned but truth-preserving.** A task may determine which dimensions matter, but may not rewrite source truth or hide inconvenient counterexamples.
5. **Structure before label.** A concept is not established by assigning a name to a cluster. Its defining features, relations, roles, constraints and boundaries must be stated.
6. **Similarity is not sufficient.** Surface resemblance, co-occurrence and feature frequency do not by themselves establish a useful category, causal principle or universal rule.
7. **Relational abstractions are first-class.** Common organization among roles and relations can matter even when instances differ greatly in appearance.
8. **Multiple abstraction types coexist.** Taxonomic, feature-based, relational, functional, causal, temporal, spatial, procedural, mathematical, normative and context-bound abstractions must not be conflated.
9. **Exceptions are data.** Exceptions are retained, characterized and used to refine scope; they are not discarded as noise without an explicit evidence-based policy.
10. **Hierarchy is typed and potentially multiple-inheritance.** A concept may participate in several valid hierarchies or role systems. Do not force a tree where a typed graph is required.
11. **Abstraction level is explicit.** Every abstraction declares granularity, scope, task and the details intentionally omitted.
12. **No universal scalar.** Support, coverage, discrimination, stability, simplicity, transfer, calibration and risk are separate evaluation dimensions.
13. **Negative transfer matters.** A successful source-domain rule may fail in a target domain; transfer requires independent target evidence.
14. **Rules are defeasible unless proven otherwise.** Empirical regularities are scoped and revisable; formal theorems have explicit premises and proof obligations.
15. **No circular self-confirmation.** A hierarchy or abstraction cannot be validated only by examples selected using that same abstraction.
16. **No autonomous canonical promotion.** Candidate concepts, schemas and rules are proposals to their canonical owners under existing governance.
17. **Reproducibility is required.** Candidate generation records exact input revisions, selection criteria, procedures, parameters and evaluation fixtures.
18. **No claim of consciousness.** Abstraction and generalization capabilities do not prove subjective experience or human-equivalent understanding.

## 4. Terminology and distinctions

- **Instance:** a specific observed, described, simulated or formally constructed case with its own identity and provenance.
- **Feature:** a property or measurable dimension attributed to an instance under a declared observation/model.
- **Relation:** a typed connection among entities, events, properties or concepts.
- **Category:** a membership class defined by a criterion, prototype, exemplar set, rule, relation pattern or combination.
- **Concept:** a reusable, structured body of knowledge that supports recognition, inference, communication and reasoning; not merely a label or word.
- **Abstraction:** a transformation from specific representations to a more general representation that preserves declared dimensions and marks omitted detail.
- **Generalization:** applying an abstraction, rule or learned expectation beyond the source cases under a declared transfer scope.
- **Prototype:** a representative summary of a category; not necessarily an actual member or a sufficient membership rule.
- **Exemplar model:** a category representation retaining selected individual examples and their provenance.
- **Defining criterion:** a necessary/sufficient or explicitly defeasible membership condition.
- **Diagnostic feature:** evidence useful for distinguishing members, without necessarily being necessary or sufficient.
- **Relational schema:** a pattern of typed roles and relations that can be instantiated by different entities.
- **Functional abstraction:** a common contribution or input-output role under declared conditions.
- **Mechanistic abstraction:** a common causal organization validated by causal-model owners.
- **Rule:** a conditional mapping from typed premises/conditions to a conclusion, action proposal or prediction, with scope and exceptions.
- **Principle:** a higher-level regularity or constraint that organizes multiple rules or models; it requires explicit operational consequences.
- **Hierarchy:** a typed ordering or containment structure, such as is-a, part-of, abstraction-level, prerequisite, temporal scale or causal depth. These relations are not interchangeable.
- **Overgeneralization:** applying a candidate beyond the evidence-supported scope.
- **Undergeneralization:** failing to recognize a supported common structure across valid instances.
- **Negative transfer:** performance or inference worsens when a learned structure is applied in a target context where its assumptions do not hold.
- **Abstraction loss:** information omitted by a transformation, recorded against task-specific preservation requirements.
- **Boundary condition:** a condition under which a rule or abstraction begins, ceases or changes applicability.

## 5. Canonical data contracts

AL-437 stores candidate abstractions, lineage, evaluations and proposals; canonical concepts, categories, rules and world facts remain with their designated owners.

### 5.1 AbstractionEpisode
episode_id; cognitive_identity_ref; task_contract_ref; shared_state_revision; source_manifest_ref; context_ref; target_domain_ref; abstraction_objective; required_dimensions; excluded_dimensions_with_reason; procedure_version; search_budget_ref; status; created_at; supersedes_episode_ref.

### 5.2 InstanceSet
instance_set_id; episode_id; member_instance_refs; negative_instance_refs; ambiguous_instance_refs; source_domain_refs; sampling_frame; inclusion_exclusion_policy; selection_bias_risks; duplicate_lineage_groups; held_out_partition_refs; completeness_status.

### 5.3 DimensionProfile
dimension_profile_id; instance_ref; feature_or_relation_ref; value_or_structure; unit; observation_method; modality; temporal_scope; context_scope; measurement_uncertainty_ref; epistemic_status; source_lineage.

### 5.4 AbstractionCandidate
candidate_id; episode_id; candidate_type; proposed_definition; preserved_dimensions; variable_dimensions; omitted_dimensions; relational_roles; membership_conditions; boundary_conditions; scope; intended_tasks; source_instance_refs; generation_method_ref; alternative_candidate_refs; version; status.

### 5.5 InvariantCandidate
invariant_id; candidate_id; invariant_statement; formal_or_operational_form; applicable_instances; counterexample_refs; assumptions; domain_scope; temporal_scope; evidence_refs; proof_or_test_obligations; status. Invariant is provisional unless supported by a proof under explicit formal premises.

### 5.6 VariationAndException
variation_id; candidate_id; instance_ref; changed_dimensions; observed_difference; exception_type; possible_explanation_refs; scope_implication; unresolved_questions; provenance.

### 5.7 ConceptHierarchyProposal
hierarchy_proposal_id; episode_id; node_refs; typed_edge_refs; hierarchy_relation_type; partial_order_or_graph_policy; multiple_parent_policy; cycle_policy; disjointness_constraints; completeness_scope; source_refs; validation_state; canonical_owner_review.

### 5.8 GeneralizedRuleCandidate
rule_id; candidate_id; typed_premises; conditions; conclusion_or_prediction; quantifier; modality; exceptions; priority_or_conflict_policy; scope; applicability_test; falsification_condition; formal_status; owner_ref; version.

### 5.9 TransferEvaluation
transfer_id; candidate_id; source_domain; target_domain; target_task; domain_shift_profile; target_fixture_refs; baseline_refs; positive_transfer_results; negative_transfer_results; calibration; failure_modes; scope_restrictions; evaluator_ref; status.

### 5.10 AbstractionAssessment
assessment_id; candidate_id; evidence_support; source_coverage; negative_case_discrimination; boundary_precision; stability_under_resampling; dimensional_preservation; interpretability; transferability; complexity_description; calibration; unresolved_uncertainty; evaluator_protocol_ref; verdict.

### 5.11 AbstractionRevision
revision_id; candidate_id; previous_revision; changed_definition; changed_scope; changed_dimensions; new_evidence_refs; removed_or_reclassified_members; reason; downstream_impact_refs; regression_obligations; created_at.

### 5.12 CanonicalPromotionProposal
proposal_id; candidate_id; target_owner; requested_operation; complete_lineage_ref; compatibility_analysis; test_results; known_limits; approval_status; reviewer_refs; owner_response; resulting_canonical_revision_ref.

## 6. Abstraction families and required representation

Every candidate declares one or more abstraction families and must not silently transfer evidence from one family to another.

1. **Perceptual/feature abstraction:** recurring measurable or observable features; must model nuisance variables, measurement conditions and feature relevance.
2. **Taxonomic abstraction:** class inclusion and membership; must define inclusion, exclusion, overlap, disjointness and multiple inheritance.
3. **Relational abstraction:** recurring typed role structure; must align roles and relations, not merely labels.
4. **Functional abstraction:** common system contribution or input-output transformation; must state operating conditions and failure modes.
5. **Causal/mechanistic abstraction:** invariant causal organization; must be validated by causal owners, interventions or equivalent evidence.
6. **Temporal abstraction:** recurring event sequences, durations or transition structures; must preserve ordering, concurrency and time scale.
7. **Spatial/topological abstraction:** recurring geometry, connectivity or containment; must declare coordinate and scale assumptions.
8. **Procedural abstraction:** common ordered operations and pre/postconditions; must preserve branch, exception, rollback and termination semantics.
9. **Mathematical abstraction:** structure-preserving mappings, equivalence classes, algebraic or geometric structures; must state formal axioms and proof obligations.
10. **Normative abstraction:** rule or value pattern; must declare authority, jurisdiction, scope and conflict policy.
11. **Context-bound abstraction:** useful regularity that only holds under a specific context; context is part of the rule, not disposable metadata.
12. **Cross-domain abstraction:** proposed invariant across domains; requires separate target-domain validation and explicit disanalogies.

## 7. Thirty-six algorithms

Each algorithm requires its own inputs, ordered operations, outputs, failure branches and verification record. The descriptions below define normative procedure and do not imply implementation.

**AL437.01 — Abstraction Objective and Contract Formation.** Input: task, intended use, risk and candidate source domains. Actions: state the phenomenon to generalize; declare whether objective is category, schema, rule, hierarchy, principle or transfer; define target users/tasks; specify acceptable error types; identify required dimensions and forbidden losses; set stopping criteria and evidence threshold. Output: Abstraction Contract. Failure: ambiguous objective becomes clarification request. Verify: each objective maps to an observable held-out evaluation.

**AL437.02 — Source Instance Manifest Construction.** Input: candidate examples and canonical references. Actions: resolve IDs and exact revisions; record observation/simulation/language origin; preserve duplicates and shared lineage; distinguish positive, negative, ambiguous and unknown instances; identify sampling frame and selection process; record missing strata. Output: InstanceSet. Failure: provenance or selection frame unavailable marks sample biased/incomplete. Verify: every instance can be reloaded from owner and cutoff.

**AL437.03 — Sampling Bias and Coverage Audit.** Input: InstanceSet and target population/domain. Actions: compare sample dimensions with intended target; inspect frequency, context, temporal and source concentration; detect survivorship, convenience and label-selection bias; identify underrepresented and absent cases; design additional sampling request. Output: coverage/bias report. Failure: unknown target population prevents population-level coverage claims. Verify: bias risks and unobserved strata explicitly recorded.

**AL437.04 — Dimension and Feature Inventory.** Input: grounded instances and AL-436 integrated models. Actions: extract candidate properties, relations, roles, constraints, state transitions and outcomes; attach units and observation method; distinguish intrinsic, contextual, temporary and inferred features; preserve missingness; map to canonical vocabularies. Output: DimensionProfiles. Failure: untyped or ungrounded features remain candidates only. Verify: feature attribution and lineage are reproducible.

**AL437.05 — Relevant-Dimension Discovery.** Input: dimension profiles, task objective and contrastive examples. Actions: compare instances and non-instances; test which dimensions discriminate the target concept; inspect confounders; vary one dimension where fixtures permit; request attention/feature-selection owner where required; preserve competing dimension sets. Output: ranked-but-not-collapsed dimension hypotheses. Failure: confounding prevents causal or defining interpretation. Verify: relevance is assessed on held-out examples and negative cases.

**AL437.06 — Invariant and Variation Separation.** Input: aligned instance structures. Actions: identify candidate stable dimensions; quantify/describe variation separately; stratify by context, domain and operating mode; test whether apparent invariance is an artifact of narrow sampling; attach uncertainty and exceptions. Output: invariant candidates plus variation map. Failure: insufficient diversity marks invariance unestablished. Verify: each claimed invariant includes a scope and a counterexample search.

**AL437.07 — Abstraction Family Classification.** Input: objective and invariant/variation map. Actions: classify feature, taxonomic, relational, functional, causal, temporal, spatial, procedural, mathematical, normative or context-bound family; allow mixed families only with explicit component boundaries; identify owner dependencies; reject type confusion. Output: abstraction family declaration. Failure: unsupported family remains proposed. Verify: each family has matching evidence and evaluator.

**AL437.08 — Candidate Abstraction Construction.** Input: family, invariant candidates and source examples. Actions: build a structured representation with definition, preserved dimensions, variable dimensions, omitted dimensions, roles, relations and conditions; create alternatives using different invariant sets; retain original examples; state unresolved assumptions. Output: AbstractionCandidates. Failure: no stable structure means no candidate promotion. Verify: candidate can be instantiated against source examples and decomposed to lineage.

**AL437.09 — Defining, Diagnostic and Incidental Property Separation.** Input: candidate and contrastive examples. Actions: test whether a property is necessary, sufficient, jointly defining, merely diagnostic or incidental; inspect counterexamples and feature correlations; mark provisional status if tests are incomplete; avoid converting frequency into necessity. Output: property-role classification. Failure: evidence cannot separate roles leaves them unresolved. Verify: membership decisions follow declared criterion, not informal resemblance.

**AL437.10 — Relational Role Abstraction.** Input: aligned structures and AL-180 mapping candidates. Actions: identify roles by their relation patterns; map different entities to corresponding roles; preserve direction, arity, polarity and constraints; record disanalogies; test whether relation structure predicts behavior in novel cases. Output: RelationalSchemaCandidate. Failure: mapping depends only on surface similarity remains rejected. Verify: role mapping succeeds on held-out structurally varied instances.

**AL437.11 — Functional and Input-Output Abstraction.** Input: systems, components, states, actions and outcomes. Actions: state inputs, transformations, outputs and operating envelope; distinguish intended purpose from observed effect; compare systems with different physical realizations; record energy/material/information constraints; route causal mechanism questions to owners. Output: FunctionalSchemaCandidate. Failure: input/output evidence absent marks function as hypothesis. Verify: schema predicts outputs across varied implementations within scope.

**AL437.12 — Causal Invariance Delegation.** Input: candidate mechanism and source/target contexts. Actions: formulate causal invariance question; define interventions, confounders and boundary conditions; request AL-095/100/247–250 assessment; bind owner output and limitations; do not infer mechanism from correlation. Output: causal-abstraction proposal with owner evidence. Failure: observational evidence alone leaves causal status unresolved. Verify: every causal invariant references an authorized causal model/test.

**AL437.13 — Negative and Near-Miss Example Mining.** Input: candidate membership criteria and broad instance corpus. Actions: retrieve non-members that look similar; retrieve members that look dissimilar; generate controlled near-miss variations; classify false positives and false negatives; identify which criterion failed; retain source and generation method. Output: contrastive set. Failure: negative sample not representative is labelled limited. Verify: tests include difficult boundary cases, not only obvious negatives.

**AL437.14 — Membership Rule Formation.** Input: candidate definition and contrastive set. Actions: write typed membership conditions; distinguish necessary/sufficient conditions from defeasible indicators; specify conjunction/disjunction/quantifier/modality; define unknown-input behavior; state evidence required for membership. Output: MembershipRuleCandidate. Failure: ambiguous conditions remain partial. Verify: rule decisions are deterministic or explicitly probabilistic under declared semantics.

**AL437.15 — Boundary and Exception Characterization.** Input: candidate and false-positive/negative cases. Actions: map transition regions and exceptions; classify measurement error, context change, atypical member, true exception, competing concept or data defect; test each explanation; adjust scope only with evidence; preserve unresolved exceptions. Output: boundary profile. Failure: unclassified high-impact exceptions block broad claims. Verify: each exception has disposition or explicit unresolved status.

**AL437.16 — Abstraction Level and Granularity Selection.** Input: candidate, task and multiscale records. Actions: choose level appropriate to task; compare lower-level detail and higher-level abstraction; identify details lost at each transition; maintain drill-down path; define when level changes are required. Output: granularity policy. Failure: task-critical detail lost means abstraction unsuitable. Verify: all required conclusions remain derivable at selected level.

**AL437.17 — Concept Hierarchy Proposal.** Input: validated candidate concepts and typed relations. Actions: propose is-a, part-of, instance-of, prerequisite, abstraction-level, temporal-scale or other typed edge; check relation-specific semantics; permit multiple parents where valid; preserve partial ordering; do not infer transitivity unless relation semantics permit. Output: ConceptHierarchyProposal. Failure: mixed edge semantics or invalid cycles are rejected. Verify: every edge satisfies type and relation constraints.

**AL437.18 — Hierarchy Consistency and Cycle Audit.** Input: hierarchy proposal and owner ontology constraints. Actions: detect cycles, contradictory disjointness, invalid inheritance and scope mismatch; distinguish legitimate cyclic domain relations from invalid taxonomic cycles; check inherited properties for conflict; report minimal conflict set. Output: hierarchy audit. Failure: missing relation semantics leaves graph unvalidated. Verify: every conflict has path and exact edge provenance.

**AL437.19 — Multiple Inheritance and Contextual Membership.** Input: concepts with multiple roles or domains. Actions: identify valid parent categories; distinguish simultaneous membership from context-dependent membership; bind conditions to contextual edges; detect conflicting inherited properties; preserve local exceptions and override policy. Output: contextual/multiple-inheritance proposal. Failure: conflicting inheritance without resolution policy remains unresolved. Verify: same instance can be represented in multiple valid views without identity duplication.

**AL437.20 — Prototype, Exemplar and Rule Representation Comparison.** Input: category candidate and task fixtures. Actions: construct candidate prototype summary, exemplar reference set and explicit rule form; compare discrimination, interpretability, memory cost, boundary behavior and transfer; identify cases each representation handles poorly; select one or hybrid only per declared task. Output: representation comparison. Failure: evaluation data insufficient prevents selection. Verify: selection rationale and failure cases retained.

**AL437.21 — Generalized Rule Synthesis.** Input: invariant candidates, membership conditions and domain constraints. Actions: form IF/WHEN/UNLESS premises and conclusions; type variables and quantifiers; declare scope, exceptions, priority and output modality; separate descriptive, predictive, causal, procedural and normative rules; bind source lineage. Output: GeneralizedRuleCandidate. Failure: missing premise or ambiguous quantifier leaves rule incomplete. Verify: rule can be applied and challenged by an independent executor.

**AL437.22 — Rule Conflict and Priority Analysis.** Input: candidate rule set and canonical rule owners. Actions: detect overlapping antecedents with incompatible conclusions; inspect specificity, authority, time, jurisdiction and defeasibility; do not invent priority; request canonical conflict policy; preserve unresolved conflicts. Output: conflict map and resolution request. Failure: no authorized policy means no automatic winner. Verify: every resolution cites policy and counterexample tests.

**AL437.23 — Scope and Applicability Envelope Definition.** Input: rule/abstraction and evidence domains. Actions: specify entities, contexts, operating ranges, time scales, modalities, assumptions and exclusions; distinguish observed range from theoretical range; identify extrapolation distance; bind competence and evidence status from AL-435. Output: ApplicabilityEnvelope. Failure: missing scope fields prevent universal wording. Verify: test fixtures inside and outside envelope produce expected status.

**AL437.24 — Cross-Domain Structural Comparison.** Input: source abstraction and target domain candidate. Actions: align variables, roles, relations and constraints; identify correspondences and disanalogies; compare mechanisms and boundary conditions; consult AL-180/249; prevent lexical similarity from establishing transfer. Output: cross-domain mapping. Failure: critical structure unmapped marks transfer blocked. Verify: mapping predicts discriminating target cases.

**AL437.25 — Held-Out Generalization Evaluation.** Input: candidate, source/target split and held-out examples. Actions: freeze candidate before test exposure; evaluate positive, negative, boundary and distribution-shift cases; compare baseline and alternative candidates; record false positives/negatives and uncertainty; prohibit post-hoc scope edits without new revision. Output: generalization evaluation. Failure: leakage or contaminated split invalidates result. Verify: fixtures are disjoint by source lineage where feasible.

**AL437.26 — Negative Transfer and Domain-Shift Detection.** Input: target task outcomes and source rule. Actions: detect systematic errors after transfer; characterize covariate, label, mechanism, context, measurement or policy shift; compare target baseline; localize invalid assumptions; request AL-250 transferability assessment; narrow, suspend or reject candidate. Output: negative-transfer report. Failure: target baseline absent leaves effect unassessed. Verify: negative transfer is not hidden by aggregate average success.

**AL437.27 — Stability and Resampling Assessment.** Input: candidate and source sample. Actions: vary sample subsets, time windows and source compositions; reconstruct candidate under fixed procedure; compare invariant sets, hierarchy edges and rule boundaries; report instability and sensitivity; retain all seeds/selection parameters. Output: stability profile. Failure: sample too small or dependent leaves assessment limited. Verify: candidate reproducibility can be independently rerun.

**AL437.28 — Complexity and Minimum-Sufficient Structure Analysis.** Input: competing candidates and task criteria. Actions: describe structural complexity (number/type of conditions, exceptions, roles, parameters and dependencies); compare explanatory coverage and failure; reject simplification that deletes needed conditions; identify redundant structure only with equivalence proof; do not optimize for shortest wording. Output: complexity/adequacy report. Failure: no task-specific adequacy criteria prevents ranking. Verify: any removed element is shown not to change tested outputs within scope.

**AL437.29 — Abstraction Understanding Test Plan.** Input: candidate concept/rule and AL-435/436 assessment references. Actions: define tests for definition reconstruction, membership, non-membership, explanation, counterexamples, boundary conditions, prediction, composition and transfer; separate recall from operational use; select independent evaluator; mark unsupported capabilities unassessed. Output: test plan. Failure: no evaluator means NOT_ASSESSED. Verify: every claimed capability maps to observable criterion.

**AL437.30 — Counterexample-Driven Revision.** Input: failed held-out case or new evidence. Actions: locate failed assumption/dimension/condition; decide whether data error, scope exception, concept split, rule refinement or candidate rejection is warranted; create revision preserving prior; recalculate dependent hierarchy and transfer results; schedule regression tests. Output: AbstractionRevision. Failure: cause unresolved leaves alternatives and blocks promotion. Verify: old and new predictions are both reconstructable.

**AL437.31 — Concept Differentiation and Split/Merge Proposal.** Input: category overlap, contradiction or persistent multimodality. Actions: test whether one concept contains incompatible mechanisms, criteria or usage; test whether apparent separate concepts share a stable higher abstraction; compare split/merge consequences and downstream dependencies; preserve aliases and history; request owner review. Output: split/merge proposal. Failure: evidence insufficient keeps current concepts unchanged. Verify: proposed change improves held-out discrimination without erasing valid overlap.

**AL437.32 — Incremental Abstraction Update.** Input: new instances, observations or revisions. Actions: identify affected dimensions, memberships, rules and hierarchy edges; update only dependent candidate views; invalidate stale evaluations; compare incremental result with full rebuild; preserve old sample cutoff. Output: incremental revision. Failure: dependency graph incomplete triggers bounded rebuild or BLOCKED. Verify: deterministic fixture equivalence to full rebuild.

**AL437.33 — Consolidation and Canonical Owner Proposal.** Input: stable candidate across episodes. Actions: assemble complete lineage, definitions, scope, counterexamples, transfer and stability results; identify canonical owner (category, ontology, rule, chunk, skill or World Model); run compatibility analysis; submit proposal; await explicit owner approval; record rejection reasons. Output: CanonicalPromotionProposal. Failure: no owner or incomplete evidence means no promotion. Verify: canonical update is linked to approved proposal and resulting revision.

**AL437.34 — Abstraction Drift and Revision Monitoring.** Input: new data, domain changes, vocabulary changes and historical evaluations. Actions: monitor membership shifts, feature distributions, hierarchy conflict, exception rate and transfer performance; distinguish genuine world change from measurement/procedure drift; set thresholds by task risk; trigger revalidation. Output: drift event and affected candidates. Failure: monitoring data unavailable marks stale status unknown. Verify: alert traces to changed dimensions and baseline.

**AL437.35 — Safe Use and Decision Gate.** Input: proposed rule application and task risk. Actions: check scope fit, epistemic support, transfer status, uncertainty, consequence severity, authority and reversibility; distinguish descriptive prediction from normative instruction; route to AL-386/416/417 and domain owners; block out-of-scope high-impact application. Output: use disposition. Failure: missing authority or high-impact uncertainty blocks action recommendation. Verify: candidate rule alone never grants execution permission.

**AL437.36 — Generalization Cycle Closure and Learning Handoff.** Input: episode, candidate set, evaluation and downstream feedback. Actions: classify candidates as accepted-for-scope, provisional, rejected, superseded or blocked; preserve examples and counterexamples; publish scope-limited projections; submit approved proposals to owners; update AL-435 epistemic references and AL-436 integration dependencies; record next experiment. Output: closed, partial or blocked episode with lineage. Failure: unresolved critical evidence gap prevents COMPLETE. Verify: full source-to-candidate-to-evaluation-to-owner trace is reconstructable.

## 8. Operational cycle

1. Define the abstraction objective and target use.
2. Freeze shared-state revision and assemble provenance-bearing source instances.
3. Audit sampling frame, bias, missing strata and source dependence.
4. Extract typed features, relations, roles, states, constraints and outcomes.
5. Separate invariant candidates from context-specific variation.
6. Classify abstraction family and identify canonical owners.
7. Construct multiple candidate structures without deleting instances.
8. Separate defining, diagnostic and incidental properties.
9. Build membership criteria, near-miss cases, exceptions and boundary profiles.
10. Select and justify abstraction granularity; retain drill-down paths.
11. Propose typed hierarchy edges and audit inheritance/cycles.
12. Synthesize scoped generalized rules with quantifiers, assumptions and exceptions.
13. Compare prototype, exemplar, relational schema and explicit-rule representations.
14. Freeze candidates and evaluate on held-out examples and negative cases.
15. Evaluate stability, target-domain transfer and negative transfer.
16. Test counterexamples, boundary conditions and novel compositions.
17. Request AL-435 epistemic and AL-436 understanding assessments.
18. Revise candidates only through versioned change with regression obligations.
19. Submit stable candidates to canonical owners; do not autonomously promote.
20. Monitor drift and reopen evaluation when scope or evidence changes.

## 9. Maturity and acceptance criteria

Maturity scale: L0 concept; L1 specified; L2 structurally audited; L3 locally implemented; L4 independently reproduced; L5 operationally validated. This document proposes L1 only.

Acceptance requires:
- 36 sequential algorithms with explicit inputs, ordered operations, outputs, failure branches and verification;
- abstraction families and conceptual distinctions typed explicitly;
- canonical ownership preserved, especially AL-179/180/127–129/247–250;
- all candidates retain source instances, counterexamples and provenance;
- hierarchy edges have relation-specific semantics, cycle and multiple-inheritance policy;
- rules declare premises, quantifiers, scope, exceptions and falsification conditions;
- independent dimensions are not collapsed into a universal score;
- held-out, negative, boundary, stability and transfer evaluation plans exist;
- 63 invariants, 10 read-only projections and 96 unique validation scenarios;
- source index and root README links verified;
- no runtime, empirical success, implementation, CI or independent reproduction claimed without evidence.

## 10. Research questions and limits

Open questions: how to discover task-relevant invariants without overfitting; how to distinguish defining properties from correlates under confounding; how to combine feature and relational abstraction; how to represent fuzzy boundaries without making decisions irreproducible; how to discover mathematical concepts from examples while preserving proof obligations; how to detect when one concept should split; how to distinguish stable cross-domain mechanisms from superficial analogy; how to prevent hierarchy inheritance from amplifying errors; how to evaluate generalization beyond a finite sample; how to set minimum evidence thresholds for different risks.

Abstraction is an epistemic operation over representations, not a guarantee of truth. Generalization remains conditional on sample coverage, domain assumptions and test design. Biological theories provide hypotheses and inspiration, not proof that the software reproduces human cognition.


## AL-515 interface contract — abstraction in explanatory packages

AL-437 remains owner of abstraction candidate discovery, invariant identification, hierarchical knowledge structures, generalized rule formation and transfer evaluation. AL-515 consumes the selected abstraction candidate and its evidence/transfer receipts to determine whether the abstraction level covers the explanation contract's obligations and permits drill-down to source instances, exceptions and counterexamples. AL-515 does not discover abstractions, promote generalized rules or independently certify transfer. If an abstraction hides a required mechanism, boundary condition or local failure, AL-515 requests a lower-level view or marks the explanation inadequate for the intended use.


## AL-516 interface — abstraction levels

AL-516 consumes AL-437-owned abstraction hierarchy and transfer constraints to expose overview-to-detail paths. It MUST retain links from each abstraction to source instances, exceptions, disanalogies and validity conditions. Layering does not authorize creation of new abstractions or omission of known counterexamples.


## AL-517 interface — abstraction-aware understanding evidence

AL-437 owns abstraction discovery, hierarchical knowledge structures, generalization and transfer constraints. AL-517 consumes AL-437-approved concept levels, prerequisite links, exception sets and validity domains to formulate target-specific diagnostic probes and transfer tasks. An inability to transfer a principle MUST NOT automatically be interpreted as failure to understand its original case; the probe must respect the abstraction's declared scope and domain conditions. AL-517 cannot create or modify generalized rules, erase counterexamples or infer a new abstraction from one learner response.


## AL-518 interface — transfer and generalization evidence

AL-437 remains the sole owner of abstraction discovery, hierarchical knowledge structures and accepted generalized rules. AL-518 supplies characterized source/target cases, candidate structural mappings, boundary cases, counterexamples and transfer evidence for AL-437 review. AL-518 MUST NOT promote a candidate abstraction to an accepted rule without a versioned AL-437/domain-owner generalization receipt that states quantifier, validity domain, preconditions, counterexamples and uncertainty. Transfer success in a finite set of cases does not establish an unrestricted universal rule.


## AL-519 interface — hypothesis and generalization handoff

AL-437 remains the owner of abstraction discovery and generalized structures. AL-519 may submit observation-derived regularity candidates, alternative rule formulations, counterexamples and scope tests. AL-437 reviews and issues any accepted abstraction/generalization receipt. AL-519 MUST NOT independently promote an observed pattern or finite sample to a general rule.
