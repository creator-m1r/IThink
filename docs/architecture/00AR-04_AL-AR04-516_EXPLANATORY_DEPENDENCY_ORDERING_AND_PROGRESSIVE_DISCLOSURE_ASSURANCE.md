# AL-AR04-516 — Explanatory Dependency Ordering and Progressive Disclosure Assurance

**Identifier:** AL-AR04-516  
**Title:** Explanatory Dependency Ordering and Progressive Disclosure Assurance  
**Version:** 1.0  
**Date:** 2026-12-23  
**Maturity:** L1 — research-informed architectural specification; no implementation or empirical validation is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Branch:** `al-ar04-516-explanatory-dependency-ordering-progressive-disclosure`  
**Dependency:** AL-AR04-515 (PR #281; draft, unmerged).  
**Consumes:** AL-436, AL-437, AL-209, AL-144, AL-477, AL-512–515, AL-58, AL-80, AL-041, AL-435 and domain-owned model/evidence interfaces.

## 1. Purpose

AL-516 specifies how the unified mind orders explanatory material and reveals it progressively without distorting the phenomenon, confusing prerequisite relations with causal relations, concealing uncertainty, or destroying access to omitted detail.

AL-515 determines whether an explanation package satisfies obligations for a declared explanandum and intended use. AL-516 consumes that package and determines **which supported element should be presented before another, what prerequisite knowledge or definition is needed, which alternative ordering is valid, and how the reader can move between levels of detail**.

The output is an Explanatory Presentation Plan (EPP), not a new explanation generator, causal model, ontology, learning model, attention allocator, or understanding evaluator.

## 2. Core principle

An explanation is not merely a bag of true statements. The order in which statements are encountered can change whether their relations are understood. Yet a convenient narrative order must never be mistaken for the structure of the world.

Therefore every ordering edge MUST have an explicit relation type and provenance. Examples include:
- semantic prerequisite: term B must be defined before claim A can be interpreted;
- inferential prerequisite: premise P is required to assess conclusion C;
- causal order: event X precedes and contributes causally to event Y under an authorized causal model;
- temporal order: X occurred before Y, without implying causation;
- structural containment: component C belongs to system S;
- procedural order: operation A must precede operation B under a process specification;
- pedagogical introduction: concept A is introduced first for accessibility, not because it causes or logically entails B;
- navigation preference: a user may open section A before B, with no epistemic dependency implied.

These edge types are non-interchangeable. A presentation graph may contain several edge types over the same nodes; they must remain separately typed.

## 3. Architectural boundary and non-duplication

| Owner | Owns | AL-516 consumes / supplies |
|---|---|---|
| AL-515 | ExplanationContract, explanatory obligations, adequacy dossier, reconstructibility | Consumes accepted or explicitly provisional explanation package; supplies ordering plan and presentation trace only |
| AL-436 | Integrated meaning, situation model, operational understanding evaluation | Consumes semantic/contextual prerequisite receipts; does not score understanding |
| AL-437 | Abstraction, hierarchy, generalization and transfer | Consumes abstraction level and concept dependency receipts; does not discover abstractions |
| AL-209 | Representation switching and semantic preservation | Consumes valid representation routes; records presentation transformation and round-trip links |
| AL-144 | Actual internal computation/decision trace and replay | Consumes real trace order when available; never invents runtime chronology |
| AL-477 / AL-100 / domain owners | Scientific explanations, causal models, mechanisms | Consumes authorized causal/mechanistic orderings and uncertainty |
| AL-512 / 513 / 514 | Claim-evidence, representation correspondence, contextual property significance | Consumes claim and property receipts without requalifying them |
| AL-58 | Task-family representation sufficiency and retention tiers | Consumes task envelope; does not optimize or compress the knowledge |
| AL-80 | Completion and acceptance authority | Supplies acceptance obligations; AL-516 does not declare the explanation complete |
| AL-419 / 420 / 237 | Attention, arbitration and resource allocation | No attention allocation; presentation plan is advisory input only |
| AL-435 / AL-041 | Epistemic status, provenance, model adequacy and applicability | Consumes qualified epistemic and domain receipts |

Missing or contradictory owner receipts remain visible as UNKNOWN, BLOCKED, CONFLICTED or NOT_ASSESSED. AL-516 must not create substitute authorities.

## 4. Definitions

1. **Explanatory element:** claim, definition, observation, model component, equation, mechanism step, assumption, counterexample, limitation, evidence item or question.
2. **Presentation node:** stable reference to an explanatory element plus its intended role in a particular EPP.
3. **Dependency edge:** typed relation establishing why one node may need to precede, accompany, or be linked to another.
4. **Prerequisite:** knowledge or evidence required to interpret or evaluate another element.
5. **Ordering constraint:** a typed partial-order requirement, not necessarily a single total sequence.
6. **Valid linearization:** one sequence consistent with all mandatory ordering constraints.
7. **Alternative valid ordering:** another sequence satisfying the same mandatory constraints but optimizing a different declared audience or use.
8. **Progressive disclosure:** staged presentation in which each layer reveals more detail while retaining stable links to prior claims and deeper source layers.
9. **Presentation layer:** declared detail tier, such as orientation, overview, mechanism, evidence, formal derivation, or audit.
10. **Narrative order:** chosen communication sequence; not evidence of temporal or causal order.
11. **Epistemic edge:** a relation governing what must be inspected to warrant a claim.
12. **Causal edge:** a relation supplied by an authorized causal model; it cannot be inferred merely from adjacency or sequence.
13. **Cycle:** a directed path returning to its origin. Cycles may be legitimate in mutual constraints or feedback models, but cannot be silently linearized as a prerequisite DAG.
14. **Unresolved cycle:** a cycle whose semantic type or resolution is not established by its owner.
15. **Disclosure omission:** element not shown at a current layer but retained and reachable in the complete package.
16. **Destructive omission:** loss of source content or provenance; forbidden by this contract.
17. **Audience capability profile:** declared knowledge and access constraints; not a demographic inference.
18. **Comprehension checkpoint:** an optional question or task owned by AL-436/learning owners; AL-516 only links to it.
19. **Presentation debt:** unresolved prerequisite or evidence obligation hidden by the current view.
20. **Re-entry path:** route from a compact statement to its definitions, support, derivation, assumptions, alternatives and limitations.

## 5. Data contracts

### 5.1 Explanatory Presentation Plan (EPP)

`epp_id, revision, explanation_contract_ref, explanation_dossier_ref, target_audience_profile_ref, intended_use, context_snapshot_ref, presentation_goal, layer_manifest[], node_manifest[], edge_manifest[], ordering_constraints[], valid_orderings[], cycle_register[], unresolved_dependency_register[], omission_register[], reentry_routes[], accessibility_constraints[], version_pins[], status`.

### 5.2 PresentationNode

`node_id, source_element_ref, source_revision, element_type, claim_modality, epistemic_status_ref, owner_ref, layer_candidates[], prerequisites[], supports[], qualifies[], contradicts[], audience_prerequisite_ref, disclosure_policy, required_for_obligations[], visibility_status`.

### 5.3 TypedDependencyEdge

`edge_id, from_node, to_node, edge_type, direction_semantics, mandatory_or_preferred, owner_ref, evidence_or_contract_ref, scope, validity_interval, confidence_or_status_ref, reversibility, cycle_policy, notes`.

### 5.4 PresentationLayer

`layer_id, layer_name, purpose, audience_profile_ref, intended_use, entry_nodes[], completion_obligations[], permitted_detail_classes[], mandatory_disclosures[], exit_routes[], acceptance_receipt_ref, status`.

### 5.5 OmissionRegisterEntry

`omission_id, node_ref, current_layer_ref, omission_kind, reason, source_retained_ref, downstream_effects, user_visible_notice, reentry_route_ref, owner_receipt_ref, status`.

### 5.6 OrderingDecisionRecord

`ordering_decision_id, epp_ref, candidate_ordering_ref, constraints_checked[], conflicts[], owner_receipts[], selection_basis, alternatives_retained[], reviewer_ref, status`.

No contract field authorizes overwriting canonical source facts. All references are revision-pinned and all transformations are append-only or versioned under the repository's existing provenance rules.

## 6. Dependency typing and ordering rules

Every edge MUST use exactly one primary type from the controlled vocabulary above. If multiple interpretations apply, create separate edges with separate evidence and owners.

Mandatory dependency edges define a partial order. A valid presentation ordering MUST satisfy every mandatory edge. Preferred edges may be violated only with a recorded reason. A linear sequence is not mandatory where a branching or parallel layout better preserves structure.

A cycle MUST trigger classification:
- genuine feedback/reciprocal dependence: preserve as a cyclic model or strongly connected group, with owner provenance;
- mutually defining concepts: present a co-definition cluster or provide a provisional entry definition;
- circular proof or unsupported explanation: mark INVALID or BLOCKED and expose the defect;
- cycle caused by conflated edge types: separate edge types and recompute;
- unknown cycle: preserve as unresolved; do not break arbitrarily.

The system MUST NOT use a topological sort to erase cycles or infer that a pedagogical sequence is a causal sequence.

## 7. Progressive disclosure contract

Default layer pattern (not a universal fixed order):
- **L0 — Orientation:** target, question, scope, result status and key caveat.
- **L1 — Conceptual map:** entities, principal relations, definitions and boundary.
- **L2 — Functional/mechanistic account:** how relevant components and activities produce or constrain the phenomenon.
- **L3 — Evidence and reasoning:** observations, derivations, inference steps, provenance, uncertainty and alternatives.
- **L4 — Formal and operational detail:** equations, specifications, algorithms, measurement conditions, parameters and reproducibility instructions.
- **L5 — Audit and reconstruction:** complete node/edge inventory, source records, version history, owner receipts, rejected alternatives and unresolved questions.

Layers are task-specific. High-risk, safety-critical, medical, legal, scientific, or engineering decisions may require evidence and limitations in L0/L1 rather than postponing them. A layer cannot hide a critical caveat merely to improve readability.

Each layer MUST:
1. state what question it answers;
2. state its scope and what it does not establish;
3. retain links to all deeper layers;
4. expose unresolved obligations and relevant uncertainty;
5. preserve claim modality, polarity, quantifiers and conditions;
6. identify any element intentionally not shown;
7. provide a re-entry route to the canonical source;
8. avoid presenting a preferred narrative order as the only valid order.

## 8. Presentation policy

Presentation may adapt vocabulary, order, granularity and modality to a declared audience capability profile. It may not:
- strengthen a hypothesis into a fact;
- turn correlation into causation;
- turn temporal succession into causal order;
- remove negative evidence or a material alternative;
- silently change units, quantifiers, boundary conditions or uncertainty;
- imply that a diagram is exhaustive when it is a view;
- imply that an overview is sufficient for a high-risk action when its contract requires deeper verification;
- infer user competence, identity or intent beyond supplied authorized context.

When an element is withheld from a layer, the plan records why and where it remains accessible. The full explanation package remains canonical.

## 9. Procedures

Each procedure is a deterministic contract with explicit inputs, actions, outputs, checks and recovery.

1. **AL516.01 Register presentation request.** Input: AL-515 ExplanationContract/EAD and requested audience/use. Validate identity, revision and permissions; output immutable request record. Reject missing explanandum.
2. **AL516.02 Pin source revisions.** Resolve every referenced claim, model, evidence item and owner receipt to immutable revision identifiers. Missing references remain unresolved.
3. **AL516.03 Enumerate explanatory elements.** Import EAD nodes and mandatory obligations without paraphrasing canonical claims. Preserve exact modality and provenance.
4. **AL516.04 Normalize node references.** Deduplicate only identical revision-pinned references; retain distinct claims that differ in scope, modality or evidence.
5. **AL516.05 Import semantic prerequisites.** Consume AL-436/AL-055-owned term and concept prerequisites. Do not invent ontology entries.
6. **AL516.06 Import inferential prerequisites.** Consume AL-512/AL-515 claim-evidence and premise obligations. Preserve proof direction and defeasibility.
7. **AL516.07 Import causal and mechanistic order.** Consume authorized causal/domain receipts; distinguish cause, mechanism, temporal sequence and functional role.
8. **AL516.08 Import temporal order.** Consume event-time relations with temporal uncertainty and interval semantics; do not infer causation.
9. **AL516.09 Import structural dependencies.** Consume containment, composition, interface and system-boundary relations from domain owners.
10. **AL516.10 Import procedural dependencies.** Consume process/specification order and preconditions; distinguish mandatory operation sequence from explanatory narrative.
11. **AL516.11 Import audience prerequisites.** Consume declared capability profile and learning-owner receipts; never infer profile from protected or unrelated personal attributes.
12. **AL516.12 Type dependency edges.** Assign explicit edge type and owner receipt; ambiguous edges remain UNKNOWN.
13. **AL516.13 Validate edge direction.** Verify source/target semantics, direction and scope. Reverse-edge ambiguity blocks the edge.
14. **AL516.14 Detect dependency cycles.** Identify strongly connected components per edge type and across typed projections; preserve cycle evidence.
15. **AL516.15 Classify cycles.** Request owner classification: feedback, mutual definition, circular proof, type conflation or unresolved.
16. **AL516.16 Build partial-order constraints.** Derive constraints only from mandatory valid edges; retain preferred edges separately.
17. **AL516.17 Generate candidate linearizations.** Produce candidate sequences without deleting branching, parallel or cyclic structures; record algorithm/version.
18. **AL516.18 Validate candidate orderings.** Check all mandatory constraints, layer requirements and source versions; reject invalid orderings.
19. **AL516.19 Build dependency clusters.** Group tightly coupled or mutually dependent nodes only with explicit cluster rationale and internal graph retained.
20. **AL516.20 Assign presentation layers.** Map nodes to one or more task-specific layers; critical caveats and safety constraints cannot be deferred improperly.
21. **AL516.21 Construct progressive disclosure paths.** Define entry, expansion, backtracking and cross-layer navigation routes.
22. **AL516.22 Register omissions.** Record every not-shown element, reason, retained source, consequence and re-entry path.
23. **AL516.23 Check obligation visibility.** Ensure each AL-515 explanatory obligation is satisfied or visibly unresolved at the required layer.
24. **AL516.24 Check epistemic fidelity.** Verify modality, polarity, quantifiers, uncertainty, time, units and scope against source records.
25. **AL516.25 Check contrast and alternatives.** Ensure contrastive questions retain the named alternative and relevant competing explanations.
26. **AL516.26 Check high-risk disclosure.** Enforce domain-required early disclosure of uncertainty, contraindications, assumptions, safety limits and prohibited use.
27. **AL516.27 Generate audience-specific presentation plan.** Select a valid ordering based on declared use and accessibility constraints; retain alternatives and rationale.
28. **AL516.28 Produce re-entry and reconstruction map.** Link every displayed statement to canonical claims, evidence, assumptions, models and owner receipts.
29. **AL516.29 Issue assurance receipt.** Produce pass/conditional/block status with checked constraints, unresolved dependencies and exact scope.
30. **AL516.30 Monitor and invalidate stale plans.** Invalidate or re-evaluate when source revisions, context, task, audience contract, evidence or domain rules change.

## 10. Assurance states

- **PASS:** all mandatory ordering, fidelity, disclosure, traceability and obligation-visibility checks passed for the exact contract.
- **CONDITIONAL:** presentation is usable only with listed restrictions or unresolved non-critical dependencies.
- **BLOCKED:** a mandatory prerequisite, owner receipt, source revision or high-risk disclosure requirement is missing or contradictory.
- **INVALID:** a material semantic, causal, temporal, epistemic or provenance distortion was detected.
- **NOT_ASSESSED:** required checks have not been performed.
- **STALE:** a pinned source or context revision changed after assurance.
- **UNKNOWN:** available records do not determine the relevant relation or status.

No state is inferred from absence of errors in a document-only review.

## 11. Required invariants

The normative invariant catalogue is in `docs/experiments/516_AL516_ORDERING_INVARIANTS_AND_READ_ONLY_VIEWS.md`. All 100 invariants are individually identified. They are specification obligations, not evidence that a runtime implementation satisfies them.

## 12. Failure handling and recovery

- Missing dependency receipt: preserve node; mark edge UNKNOWN; request owner evidence.
- Contradictory edge direction: retain both claims with conflict record; do not choose silently.
- Cycle: preserve SCC and classification status; never drop an edge solely to obtain a DAG.
- Invalid causal inference: mark INVALID and return to causal owner; temporal order is not a fallback.
- Missing source revision: block reconstruction assurance.
- Stale context: invalidate context-dependent layer assignments and re-evaluate.
- Unreachable omitted node: fail reconstructibility assurance.
- Material caveat hidden: invalidate current layer plan.
- Conflicting audience profiles: generate separate plans, not a blended assumed audience.
- Presentation system failure: fall back to canonical EAD with full provenance, not a shortened unsupported summary.

## 13. Integration sequence

1. AL-515 issues EAD and scoped adequacy receipt.
2. AL-516 imports the EAD, obligations and revision-pinned sources.
3. Canonical owners supply typed semantic, inferential, temporal, causal, structural and procedural relations.
4. AL-516 constructs a typed dependency graph and candidate partial orders.
5. Cycles and conflicts are returned to their owners.
6. Valid layer plans and re-entry routes are generated.
7. AL-436/learning owners may evaluate actual operational understanding; AL-516 does not substitute for this evaluation.
8. AL-80 retains completion authority.
9. Any changed source or context invalidates affected receipts.

## 14. Worked engineering example: high-speed spindle bearing

Question: explain why a particular bearing arrangement is or is not suitable for a high-speed spindle under a specified duty cycle.

A valid orientation layer can state the scoped result and the most consequential limitations. It must not present a universal bearing ranking.

The conceptual layer defines bearing arrangement, speed limit, preload, stiffness, thermal state, lubrication regime, dynamic load and precision class, with units and source revisions.

The mechanism layer orders heat generation, heat removal, thermal expansion, preload change, stiffness/accuracy effects and failure pathways only where supported by the applicable model. The ordering is not assumed to be a universal causal chain: separate mechanisms and feedback loops may exist.

The evidence layer exposes manufacturer limits, measurement conditions, model assumptions, duty cycle, uncertainty, competing arrangements and applicability limits. The formal layer exposes calculations and tolerances. The audit layer links every displayed statement to exact data sheets, calculations, model versions and owner receipts.

If the user asks only for a conceptual explanation, deeper details may be collapsed from the current view but remain reachable. If the user asks for an engineering release decision, required calculations, source limits and safety margins cannot be deferred or omitted.

## 15. Acceptance criteria

An EPP is acceptable only if:
- the exact explanandum, task, intended use and audience profile are declared;
- every edge is typed, directed, scoped and provenance-linked;
- mandatory partial-order constraints are satisfied;
- cycles are preserved and classified or visibly unresolved;
- causal, temporal, inferential and pedagogical relations are never conflated;
- each layer retains epistemic modality, uncertainty and material caveats;
- every omitted node is registered and remains reachable;
- every AL-515 obligation is visible at the required layer or explicitly unresolved;
- alternative valid orderings remain available when constraints permit them;
- source and context revisions are pinned;
- the assurance receipt states scope, limitations and status;
- no canonical knowledge is deleted or overwritten.

## 16. Explicit non-goals

AL-516 does not implement natural-language generation, audience profiling from biometrics, user modeling, attention control, automatic teaching, causal discovery, proof search, graph database storage, compression, knowledge deletion, runtime replay, decision-making or resource allocation. These remain with existing owners or future separately authorized work.

## 17. Maturity and verification boundary

This is an L1 documentary architecture specification. The presence of procedures, invariants, views or validation scenarios does not establish that they execute. No runtime, SQL, physical, empirical, benchmark, CI or GitHub Actions validation is claimed. Validation scenarios initially remain NOT_STARTED until a separately authorized execution environment and evidence record exist.


## AL-517 interface — adaptive layer selection

AL-516 owns typed dependencies, valid ordering, progressive disclosure and re-entry. AL-517 may request a different valid layer, entry point or disclosure route in response to a scoped gap hypothesis. It MUST NOT reorder mandatory dependencies, suppress caveats, or treat a chosen pedagogical sequence as causal or inferential proof. Every delivered route is revision-pinned and reconstructible.
