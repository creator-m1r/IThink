# AL-AR04-423 — World Model Construction, Knowledge Integration & Semantic-Causal Understanding

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-422 · **Research dossier:** 122 · **Validation plan:** EXP-336 (84 authored scenarios)  
**Maturity:** L1 specification only. No runtime world-model engine, canonical SQL schema, ontology registry or empirical validation is asserted.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-423 specifies how IThink constructs, integrates, validates, versions and explains an internal model of the world. The model represents entities, identity, properties, relations, states, events, processes, rules, time, space, causal hypotheses and evidence. It supports query-specific views and controlled inference while preserving uncertainty, contradictions, alternative models and provenance.

The world model is not a flat list of facts and not an unconstrained graph. It is a typed, temporal, provenance-bearing, multi-perspective structure whose claims have declared epistemic status and applicability conditions.

## 2. Architectural ownership

- **AL-414:** semantic understanding and contextual meaning.
- **AL-415:** logical, causal and counterfactual reasoning.
- **AL-416:** planning and CAN/MAY/SHOULD action checks.
- **AL-417:** observation/action feedback and execution supervision.
- **AL-418:** episodic memory and temporal world-model evidence from experience.
- **AL-419:** working memory and attention.
- **AL-420:** executive orchestration.
- **AL-421:** metacognitive quality assessment and uncertainty monitoring.
- **AL-422:** source-to-skill learning and governed competency acquisition.
- **AL-423:** world-model structure, semantic integration, typed relations, temporal/spatial representation, causal-model candidates and model lineage.
- **AL-413:** durable knowledge and policy governance.
- **AL-386:** operational risk acceptance and authority.

AL-423 does not replace AL-418's episodic record. Episodes may provide evidence to the world model, but the model's generalized assertions remain separate from the event record. AL-415 performs specialist reasoning; AL-423 supplies typed model structures and their provenance. AL-413 governs durable promotion.

## 3. Epistemic and representational layers

The architecture separates at least these layers:

1. **Source record:** immutable source or observation artifact.
2. **Assertion:** a typed claim extracted from a source, with scope and epistemic status.
3. **Entity and concept registry:** identities, aliases, classes and concept definitions.
4. **Relation and property model:** typed semantic links, quantities and attributes.
5. **State/event/process model:** what exists, what happened and what unfolds.
6. **Temporal/spatial context:** when and where a claim applies.
7. **Rule and constraint model:** definitions, laws, conditions and exceptions.
8. **Causal model candidate:** proposed mechanisms and dependencies with assumptions.
9. **Inference record:** derived claim with complete premise/rule lineage.
10. **World-model version:** selected, scoped, reviewable composition of the above.

An assertion is not automatically a world fact. A source may be mistaken; an observation may be noisy; a hypothesis may later be rejected; an inference may be valid only under assumptions. All remain distinguishable.

## 4. Canonical assertion envelope

Conceptual model:

`WorldAssertion = (assertion_id, subject_ref, predicate_ref, object_or_value, epistemic_type, polarity, source_ref, source_span, observed_at, recorded_at, valid_time, spatial_scope, domain_context, measurement_context, uncertainty_ref, assumptions, derivation_ref, status, supersedes_ref)`

This is a conceptual representation, not an approved SQL schema. Missing values are explicitly unknown/not supplied; they are not silently filled. Assertions are append-only or versioned. Retraction changes their current admissibility/status but does not erase historical provenance.

## 5. Entity identity and continuity

Entity resolution is a hypothesis supported by identifiers, attributes, relationships, time, spatial context and source quality. Exact string equality is insufficient. The system may retain several candidate identities and their evidence.

Identity continuity must represent:
- persistent entities whose properties change;
- renamed or re-identified entities;
- physical objects assembled from components;
- entities that split into successors;
- entities that merge into a new entity;
- abstract concepts whose definitions evolve;
- mistaken identity links later retracted.

A split or merge is a lifecycle event, not a destructive overwrite of entity history.

## 6. Typed relations, properties and constraints

Every relation declares domain/range, direction, cardinality, symmetry, transitivity, inverse relation, temporal behavior, allowed value type and inference permissions. No logical property is assumed from its natural-language label.

Quantities preserve units, dimensionality, precision, measurement method, uncertainty and coordinate/reference systems. A value of 10 without its unit and context is not a complete engineering measurement.

Rules and constraints are separate from instance assertions. A general rule declares domain, assumptions, exceptions, validity interval, modal status and conditions under which it can be challenged.

## 7. States, events and processes

- **State:** a condition or configuration holding for an entity over an interval.
- **Event:** a bounded occurrence with participants, time, place and evidence.
- **Process:** a temporally extended structure of phases, operations and state transitions.
- **Transition:** a change from one state to another, with guards, trigger, effects and invariants.

A process may contain sequential, concurrent, optional or conditional phases. Flattening it into a list of unrelated facts loses the causal and temporal structure required for reasoning.

## 8. Time and space

The model distinguishes valid time (when the claim applies in the modeled world) from record/transaction time (when IThink learned or stored it). Event time, observation time, publication time and ingestion time may differ and should not be collapsed.

Intervals may be exact, bounded, approximate or unknown. Temporal order is inferred only when interval semantics and granularity support it. Spatial records retain coordinate reference system, units, geometry type, measurement source and uncertainty. Symbolic containment is not silently equated with precise physical location.

## 9. Causality and counterfactuals

A causal model candidate records variables, candidate directed dependencies, mechanisms or structural assumptions, confounders, mediators, selection effects and the intended intervention semantics.

The architecture distinguishes:
- observed association;
- predictive dependency;
- mechanistic explanation;
- causal hypothesis;
- intervention-supported causal claim;
- counterfactual conclusion.

An edge in a graph does not by itself prove causation. Counterfactual reasoning requires a sufficiently specified causal model and identification assumptions. If the causal effect is not identifiable from available assumptions/evidence, the system must say so. Real interventions require authorization through AL-416 and the appropriate authority; a model query is not permission to experiment.

## 10. Knowledge integration and contradiction handling

Integration does not mean collapsing all sources into one asserted truth. The system first compares identity, semantics, units, time, spatial scope, context and source provenance. Two statements that differ may not contradict if they refer to different entities, times, locations, populations, definitions or measurement conditions.

When claims genuinely conflict, both remain recorded. Resolution may select one claim for a scoped query, maintain alternative world models, or mark the question unresolved. The resolution rationale and evidence must be explicit.

## 11. Inference and open-world semantics

Derived assertions are stored separately from source assertions and include all premises, rule versions, assumptions and derivation paths. Rule execution is bounded by resource limits, cycle detection and termination conditions.

The model uses open-world semantics by default: absence of a statement is not proof of its negation. A closed-world assumption may be used for a specifically declared dataset or query boundary only. Failed retrieval is not evidence of nonexistence.

## 12. Uncertainty, completeness and model fitness

Uncertainty is decomposed into source reliability, extraction ambiguity, measurement error, temporal uncertainty, identity uncertainty, model-structure uncertainty and inference uncertainty. These components are not silently compressed into a single confidence score.

Coverage and completeness are relative to a declared question, domain and time/spatial scope. Ontology consistency does not prove empirical truth. A graph may be internally consistent and still misrepresent reality. A model's limitations and blind spots must accompany its conclusions.

## 13. Algorithms AL423.01–AL423.36

### AL423.01 — Define world-model boundary and purpose
Create a versioned model context declaring domain, entities, temporal/spatial scope, intended questions, excluded phenomena and fitness criteria.

### AL423.02 — Ingest typed knowledge assertions
Accept facts, observations, hypotheses, rules, measurements and reports as distinct typed assertions with source and epistemic status.

### AL423.03 — Resolve entity identity
Determine whether references denote the same real, conceptual or abstract entity using identifiers, attributes, context and evidence; preserve unresolved identity candidates.

### AL423.04 — Represent entity lifecycle and identity continuity
Track creation, persistence, transformation, splitting, merging and termination without assuming that a name or identifier guarantees unchanged identity.

### AL423.05 — Construct typed relation vocabulary
Define relation types with domain, range, direction, cardinality, symmetry, transitivity, temporal behavior and permitted inference rules.

### AL423.06 — Represent properties, quantities and units
Store values with datatypes, units, measurement methods, uncertainty, precision, reference frames and validity conditions.

### AL423.07 — Model states and state transitions
Represent entity states, transition conditions, triggers, guards, effects, invariants and transition provenance.

### AL423.08 — Represent events and processes
Model events as bounded occurrences and processes as temporally extended structures with participants, phases, inputs, outputs and causal roles.

### AL423.09 — Represent time and temporal validity
Support valid time, transaction/record time, event time, intervals, ordering, duration, granularity and uncertain temporal bounds.

### AL423.10 — Represent spatial and coordinate context
Represent locations, geometry, containment, adjacency, movement and coordinate reference systems without conflating symbolic and measured position.

### AL423.11 — Represent rules, laws and constraints
Store general rules separately from instance facts, including scope, exceptions, assumptions, modal force and falsification conditions.

### AL423.12 — Construct causal model candidates
Represent candidate causal variables, directed dependencies, structural mechanisms, confounders, mediators, interventions and assumptions.

### AL423.13 — Distinguish correlation, mechanism and causation
Classify observed association, predictive relation, mechanistic hypothesis and intervention-supported causal claim as distinct relation semantics.

### AL423.14 — Represent actions and affordances
Model possible actions, agents, preconditions, effects, resource requirements and authorization references without granting execution authority.

### AL423.15 — Align concepts across domains and vocabularies
Map concepts across ontologies and specialist domains with explicit equivalence, narrower/broader, related or uncertain alignment semantics.

### AL423.16 — Integrate multi-source assertions
Combine compatible assertions while retaining source-specific statements, timestamps, context, confidence and provenance.

### AL423.17 — Detect contradictions and incompatible scopes
Find logical, temporal, spatial, unit, identity and definitional conflicts; determine whether claims truly overlap in scope before flagging inconsistency.

### AL423.18 — Resolve or preserve competing models
Compare alternatives using evidence, scope, explanatory coverage and assumptions; retain unresolved models rather than forcing premature unification.

### AL423.19 — Generate bounded semantic inferences
Apply explicit typed rules and ontology constraints to derive candidate assertions with complete premise and rule lineage.

### AL423.20 — Generate temporal and event inferences
Derive ordering, overlap, persistence, change and event relations only when temporal premises and interval semantics support them.

### AL423.21 — Generate causal and counterfactual queries
Evaluate interventions and counterfactuals only against an explicit causal model and its identification assumptions; otherwise report non-identifiability.

### AL423.22 — Track uncertainty and epistemic status
Represent source uncertainty, measurement uncertainty, model uncertainty, ambiguity, ignorance and disagreement separately.

### AL423.23 — Represent absence, negation and open-world unknowns
Distinguish explicit negation, missing assertion, failed search, closed-world query scope and genuinely unknown state.

### AL423.24 — Detect model incompleteness and blind spots
Identify missing entity classes, relations, time ranges, spatial coverage, mechanisms, evidence and unresolved dependencies relevant to a query.

### AL423.25 — Validate ontology and graph constraints
Check type constraints, cardinality, disjointness, domain/range, relation signatures, temporal rules and cross-record integrity.

### AL423.26 — Assess model coverage and explanatory adequacy
Evaluate whether the model contains sufficient relevant entities, relations, mechanisms and evidence for a declared query, without claiming total world coverage.

### AL423.27 — Compare model versions and revisions
Compute additions, retractions, changed scopes, changed identity links, rule changes and downstream impact between immutable model versions.

### AL423.28 — Propagate evidence changes and retractions
Identify derived assertions depending on revised, expired or retracted premises and mark them for recomputation or withdrawal.

### AL423.29 — Construct query-specific world views
Build read-only, scope-limited projections from the canonical assertion and model records for a particular reasoning task.

### AL423.30 — Generate explanations from model lineage
Explain an answer by tracing entities, relations, premises, rules, temporal scopes, source spans, assumptions and unresolved uncertainty.

### AL423.31 — Synchronize specialist models without ownership loss
Exchange typed model fragments with specialist modules while preserving domain ownership, provenance, authority and conflict boundaries.

### AL423.32 — Monitor world-model drift and change
Detect shifts in entities, relations, rules, distributions, standards, environment and source freshness; trigger review rather than silently rewriting truth.

### AL423.33 — Plan observations and information acquisition
Identify observations or measurements that could discriminate between competing models, subject to AL-416 authorization and resource constraints.

### AL423.34 — Evaluate model robustness and sensitivity
Test conclusions under plausible changes to assumptions, measurements, temporal windows, identity resolution and alternative model structures.

### AL423.35 — Publish governed model revisions
Submit model candidates, diffs, evidence, validation and impact analysis to AL-413; do not silently promote durable world-model changes.

### AL423.36 — Replay and audit world-model construction
Reconstruct ingestion, identity decisions, integration, inference, conflict handling, revisions and explanations from exact source and rule versions.

## 14. Invariants INV423-01–INV423-54

1. **INV423-01:** Every world model has a declared domain, purpose, scope, version and excluded areas.
2. **INV423-02:** Assertions preserve epistemic type; observation, fact, hypothesis, rule and inference are not interchangeable.
3. **INV423-03:** Every assertion retains provenance, author/source, acquisition time and applicable context.
4. **INV423-04:** Entity identity resolution is evidence-based and may remain unresolved.
5. **INV423-05:** Name equality does not prove entity identity.
6. **INV423-06:** Entity continuity across change, split or merge is explicitly modeled.
7. **INV423-07:** Relation types have declared semantics, signatures and permitted inference behavior.
8. **INV423-08:** Inverse, symmetric, transitive and functional properties are never assumed without declared semantics.
9. **INV423-09:** Quantities retain units, precision, measurement method and uncertainty.
10. **INV423-10:** Unit conversion is explicit, dimensionally checked and traceable.
11. **INV423-11:** State descriptions are distinct from events and processes.
12. **INV423-12:** Events have occurrence boundaries and source evidence.
13. **INV423-13:** Processes may contain ordered, concurrent or conditional phases.
14. **INV423-14:** State transitions declare guards, effects and invariant checks.
15. **INV423-15:** Valid time is distinct from record/transaction time.
16. **INV423-16:** Unknown temporal bounds are not fabricated.
17. **INV423-17:** Spatial coordinates retain reference systems, units and measurement context.
18. **INV423-18:** Rules and laws declare scope, assumptions, exceptions and falsification conditions.
19. **INV423-19:** Correlation is not promoted to causal relation without causal evidence and assumptions.
20. **INV423-20:** Causal graphs declare direction, variables, mechanisms or assumptions and confounder considerations.
21. **INV423-21:** Counterfactual claims require an explicit causal model and identifiable assumptions.
22. **INV423-22:** Intervention is distinct from passive observation.
23. **INV423-23:** Action affordance does not imply authorization or permission.
24. **INV423-24:** Cross-domain concept alignment retains mapping type and confidence/evidence.
25. **INV423-25:** Source-specific assertions are retained when multi-source claims are integrated.
26. **INV423-26:** Conflicting assertions are not overwritten merely to create a consistent graph.
27. **INV423-27:** Contradictions are evaluated for overlapping identity, time, place, unit and semantic scope.
28. **INV423-28:** Competing world models remain available until evidence justifies selection or merge.
29. **INV423-29:** Every inferred assertion stores premises, rule version and derivation trace.
30. **INV423-30:** Inference is bounded by declared rules, resource limits and termination conditions.
31. **INV423-31:** Temporal inference respects interval semantics and does not infer order from incomparable granularity.
32. **INV423-32:** Uncertainty sources are represented separately and are not collapsed into unsupported precision.
33. **INV423-33:** Missing assertion is not equivalent to explicit negation.
34. **INV423-34:** Failed retrieval is not evidence that an entity or relation does not exist.
35. **INV423-35:** Closed-world assumptions are explicitly scoped to a query or dataset.
36. **INV423-36:** Model completeness is always relative to a declared question and scope.
37. **INV423-37:** Ontology validation does not establish empirical truth.
38. **INV423-38:** Graph consistency does not establish that the model accurately represents reality.
39. **INV423-39:** Explanations identify assumptions, evidence gaps and disputed premises.
40. **INV423-40:** Specialist model synchronization does not transfer module ownership or operational authority.
41. **INV423-41:** Retractions and source corrections propagate to dependent inferences.
42. **INV423-42:** Model revisions preserve history and allow reconstruction of prior states.
43. **INV423-43:** Drift detection triggers review and does not silently rewrite assertions.
44. **INV423-44:** Observation acquisition obeys AL-416 CAN/MAY/SHOULD and AL-386 authority boundaries.
45. **INV423-45:** Simulation and model predictions are not represented as observed reality.
46. **INV423-46:** Robustness checks disclose which assumptions and alternatives were tested.
47. **INV423-47:** Model promotion requires AL-413 governance and complete change impact analysis.
48. **INV423-48:** AL-423 cannot modify its own ontology rules or governance policy without approval.
49. **INV423-49:** Query-specific projections are read-only and preserve links to canonical records.
50. **INV423-50:** Identity, temporal and causal ambiguity remain explicit until resolved.
51. **INV423-51:** Every model artifact is versioned and content-addressable or otherwise uniquely identifiable.
52. **INV423-52:** All derived claims can be traced to source assertions and transformation rules.
53. **INV423-53:** Model resource exhaustion is reported as incomplete coverage, not as absence of facts.
54. **INV423-54:** World-model confidence is not a single scalar substitute for evidence, scope and uncertainty.

## 15. Transient read-only projections

- **`WorldModelOverviewProjection`** — Declared scope, model version, coverage, exclusions, unresolved questions and drift state.
- **`EntityIdentityProjection`** — Entity records, aliases, candidate identity links, continuity events and unresolved identity decisions.
- **`TypedRelationProjection`** — Relation vocabulary, signatures, cardinality, temporal semantics and declared inference behavior.
- **`StateEventProcessProjection`** — Entity states, event boundaries, process phases, transitions, guards and causal roles.
- **`TemporalSpatialProjection`** — Valid/record time, intervals, spatial geometries, coordinate systems and uncertainty bounds.
- **`CausalModelProjection`** — Variables, candidate causal edges, structural assumptions, confounders, interventions and identification status.
- **`EvidenceProvenanceProjection`** — Source assertions, evidence spans, acquisition context, derivation lineage and retractions.
- **`ConflictAlternativeModelProjection`** — Contradictions, scope overlap, competing hypotheses, alternative world models and resolution status.
- **`InferenceExplanationProjection`** — Derived assertions, rules, premises, query-specific graph paths and human-readable explanations.
- **`ModelGovernanceDriftProjection`** — Model diffs, drift signals, validation outcomes, impact analysis, approvals and rollback references.

## 16. Verdict vocabulary

- `PASS`
- `SCOPE_UNDECLARED`
- `ASSERTION_TYPE_INVALID`
- `PROVENANCE_MISSING`
- `IDENTITY_AMBIGUOUS`
- `IDENTITY_CONFLICT`
- `CONTINUITY_UNRESOLVED`
- `RELATION_UNTYPED`
- `RELATION_SIGNATURE_INVALID`
- `UNIT_MISSING`
- `DIMENSION_MISMATCH`
- `STATE_EVENT_CONFUSION`
- `TRANSITION_UNSUPPORTED`
- `TIME_SCOPE_AMBIGUOUS`
- `TIME_ORDER_UNSUPPORTED`
- `SPATIAL_REFERENCE_MISSING`
- `RULE_SCOPE_MISSING`
- `CAUSALITY_UNSUPPORTED`
- `CAUSAL_MODEL_UNIDENTIFIED`
- `INTERVENTION_UNAUTHORIZED`
- `ALIGNMENT_UNCERTAIN`
- `SOURCE_CONFLICT`
- `SCOPE_NONOVERLAP`
- `CONTRADICTION_CONFIRMED`
- `ALTERNATIVE_MODEL_REQUIRED`
- `INFERENCE_UNSUPPORTED`
- `INFERENCE_LIMIT_REACHED`
- `UNCERTAINTY_UNMODELED`
- `NEGATION_SCOPE_INVALID`
- `COVERAGE_INCOMPLETE`
- `ONTOLOGY_VIOLATION`
- `EMPIRICAL_VALIDITY_UNKNOWN`
- `PROVENANCE_CHAIN_BROKEN`
- `RETRACTION_PROPAGATION_PENDING`
- `MODEL_DRIFT_DETECTED`
- `ROBUSTNESS_INSUFFICIENT`
- `GOVERNANCE_REQUIRED`
- `PROMOTION_BLOCKED`
- `NOT_ASSESSABLE`
- `UNKNOWN`

## 17. Research dossier 122

See `docs/sources/122_WORLD_MODEL_CONSTRUCTION_KNOWLEDGE_INTEGRATION_AND_SEMANTIC_CAUSAL_UNDERSTANDING.md`.

## 18. Acceptance criteria

1. World-model scope, purpose and exclusions are explicit.
2. Assertions retain epistemic type, source and validity context.
3. Entity identity and continuity preserve unresolved alternatives.
4. Relations have typed, versioned semantics.
5. Quantities preserve units, measurement method and uncertainty.
6. States, events, processes and transitions are distinct.
7. Valid time and record time are separately represented.
8. Spatial data preserve coordinate/reference context.
9. Causal claims are separated from association and prediction.
10. Integration retains conflicts and alternative models.
11. Inferences preserve complete derivation lineage and resource bounds.
12. Absence and explicit negation are distinguished.
13. Completeness is relative to declared query scope.
14. Ontology validation is not misrepresented as empirical validation.
15. Retractions, revisions and drift propagate through dependent assertions.
16. Durable promotion remains governed by AL-413.

## 19. Status

Owner review NOT_STARTED. Runtime world-model engine NOT_IMPLEMENTED. Canonical SQL schema NOT_IMPLEMENTED. Ontology/identity registry NOT_IMPLEMENTED. Inference runtime NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
