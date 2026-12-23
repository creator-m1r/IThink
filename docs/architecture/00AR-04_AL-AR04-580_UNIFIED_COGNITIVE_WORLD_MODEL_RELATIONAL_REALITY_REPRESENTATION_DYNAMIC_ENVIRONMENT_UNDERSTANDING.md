# AL-AR04-580 — Unified Cognitive World Model, Relational Reality Representation and Dynamic Environment Understanding

**Status:** L1 documentary specification. **Dependency:** AL-579 → AL-578 → AL-577 → AL-576 → AL-575. **Architecture:** one unified cognitive system with explicit, versioned and evidence-grounded world representations.

## 1. Purpose

AL-580 defines the system's operational world model: a structured, continuously revisable representation of entities, properties, relations, events, processes, states, contexts, spatial structure, temporal evolution and causal mechanisms. It connects perception, memory, reasoning, planning and learning through a shared semantic model without collapsing their separate authority or evidence boundaries.

The world model is not a claim that the system possesses complete or direct access to reality. It is a bounded model constructed from observations, source assertions, measurements, rules and inferences. Every assertion has an epistemic status, provenance, scope and version. Unknown regions remain explicit.

## 2. Research basis and design choices

Knowledge graphs represent entities and relations in explicit structures, while ontology engineering supplies definitions, constraints and shared conceptual semantics [1–5,12–15]. RDF provides graph data semantics; OWL supports ontology axioms; SHACL provides validation constraints; PROV-O captures derivation and provenance; SKOS supports concept schemes and mappings [6–10]. These standards are complementary rather than interchangeable: a serialization format does not itself guarantee truth, and a valid graph does not necessarily describe the world correctly.

Research on knowledge-graph reasoning distinguishes relational completion, causal inference, temporal inference and commonsense reasoning; it also warns that opaque representation learning can encourage shortcuts rather than transparent reasoning [16]. Dynamic knowledge graphs require separating relatively stable entity attributes from changing relations and contextual states [17–19]. Spatio-temporal graph research highlights the need to represent entity, relation, time and space together, while noting that unified reusable semantics remain challenging [20–22]. Graph world model research motivates decomposing environments into entities and interaction edges with spatial, physical and logical structure [23]. These results inform a graph-centered, explicit, multiscale representation; they do not justify treating any learned embedding or graph completion as a verified fact.

AL-580 therefore adopts an explicit neuro-symbolic architecture: canonical identifiers, typed assertions, ontologies, rules, temporal and spatial scopes, provenance and reviewable inference traces form the authoritative representation. Statistical or learned representations may assist candidate discovery, entity alignment or retrieval, but cannot silently replace canonical symbolic records.

## 3. Core world-model ontology

### 3.1 Entity

An entity is a referable object, agent, organization, place, substance, artifact, concept, event, process or other modeled individual. Identity is distinct from names, mentions, records, observations and roles. Entity identity may be uncertain and may have multiple candidates.

### 3.2 Assertion

An assertion is a versioned proposition about an entity or relation. It contains subject, predicate, object or typed value, context, temporal scope, epistemic status, provenance, confidence/uncertainty, source authority, access label and lifecycle status. A canonical assertion is not merely a raw graph edge.

### 3.3 Relation

Relations are typed semantic structures with signatures, direction, arity, participant roles, qualifiers, inverse/composition semantics and temporal behavior. N-ary relations are preserved without lossy binary flattening.

### 3.4 Event, process and state

Events occur; processes unfold; states hold over bounded intervals. Their participants, stages, inputs, outputs, transitions, duration, conditions and evidence are explicit. A simulated event is never an actual historical event.

### 3.5 Context and perspective

A context scopes meaning and applicability: task, domain, environment, assumptions, agents, roles, time, goals and constraints. Perspectives identify who observes, asserts, measures, infers or disputes a proposition.

### 3.6 Spatial and temporal structure

Spatial claims carry coordinate frames, geometry, units, scale, precision and uncertainty. Temporal claims follow AL-579 semantics, including event time, valid time, record time and snapshot versions. Dynamic relations and properties are time-indexed rather than silently overwritten.

## 4. Epistemic status and open-world semantics

The system distinguishes at least: observed, measured, source-asserted, inferred, hypothesized, predicted, simulated, counterfactual, disputed, retracted, unknown, not observed, not checked, inaccessible, not applicable and explicitly false. The absence of a graph edge does not imply that a relation is false. Closed-world assumptions may be used only inside a declared, bounded dataset or validation task.

Confidence is scoped to the claim, source, method, context and target. Trust in a source is not truth of a claim. A high-confidence extraction may still extract a false source statement. A graph constraint violation is evidence of inconsistency, not an automatic instruction to delete the violating assertion.

## 5. Canonical assertion record

Every canonical assertion carries:
- stable assertion identifier;
- subject/entity identifier and typed predicate;
- object/entity identifier or typed literal;
- relation qualifiers and participant roles where applicable;
- ontology and schema versions;
- context and perspective;
- valid-time interval, event/observation/record times as applicable;
- epistemic status and uncertainty representation;
- source artifact, source span/record, author or observing agent;
- transformation, extraction and inference rule versions;
- provenance links to premises and source artifacts;
- trust and privacy labels;
- owner, review status and lifecycle history.

## 6. Unified world-model processing cycle

1. Receive observations and source assertions from AL-572 and external authorized sources.
2. Preserve raw evidence, modality, source location, timestamp, calibration and transformations.
3. Identify candidate entities, concepts, events, states and relation mentions.
4. Ground observations to canonical entities without forcing ambiguous identity.
5. Normalize properties, units, coordinate frames, temporal scopes and relation semantics.
6. Validate ontology signatures, context applicability and constraint rules.
7. Attach provenance, epistemic status, uncertainty, privacy and owner metadata.
8. Add new claims as versioned assertions; retain conflicts and historical versions.
9. Construct local, domain, subsystem and global graph projections.
10. Run explicit relation-path, spatial, temporal, causal and constraint reasoning.
11. Emit missing-link and concept proposals with evidence and alternatives.
12. Compare graph snapshots, detect drift and evaluate model quality.
13. Publish read-only projections to reasoning, planning and memory modules.
14. Route canonical changes through the designated owners and approval processes.

## 7. Forty procedures AL580.01–AL580.40

### AL580.01 — World-model scope and boundary

Define the modeled domain, intended questions, spatial and temporal extent, resolution, source coverage, excluded phenomena, and explicit unknown regions.

### AL580.02 — Entity identity and individuation

Represent persistent identity separately from names, labels, descriptions, database records, observations, roles and temporary manifestations.

### AL580.03 — Entity lifecycle and existence

Represent creation, emergence, activation, persistence, transformation, suspension, destruction and uncertain existence as evidence-bearing lifecycle events.

### AL580.04 — Entity type and ontological classification

Assign types through versioned ontological definitions, multiple inheritance rules, contextual typing and explicit type uncertainty.

### AL580.05 — Attribute and property semantics

Represent properties with value type, unit, validity interval, measurement method, provenance, uncertainty, cardinality and mutability semantics.

### AL580.06 — Relation ontology and signatures

Define relations with domain, range, directionality, arity, symmetry, transitivity, reflexivity, inverse, temporal behavior and composition constraints.

### AL580.07 — N-ary relation and reification

Represent relations involving more than two participants, qualifiers, roles, time, place, modality and provenance without lossy binary flattening.

### AL580.08 — Event and process representation

Model events and continuing processes with participants, stages, inputs, outputs, preconditions, effects, duration and temporal boundaries.

### AL580.09 — State and state-transition modeling

Represent entity and environment states as typed, time-scoped configurations with explicit transition causes and evidence.

### AL580.10 — Spatial ontology and coordinate frames

Represent locations, regions, geometry, topology, coordinate reference systems, units, scale, precision and transformations.

### AL580.11 — Physical and functional structure

Represent part-whole, component, assembly, material, function, interface, containment and structural dependency with relation-specific semantics.

### AL580.12 — Causal and mechanism linkage

Link world-model assertions to AL-564 causal mechanisms while separating observed association, hypothesized cause, intervention and confirmed mechanism.

### AL580.13 — Temporal relation integration

Represent interval relations, valid time, event order, persistence, recurrence and change consistently with AL-579.

### AL580.14 — Context and situation modeling

Create bounded contexts describing agents, tasks, conditions, environments, goals, roles, assumptions and context-specific relation meanings.

### AL580.15 — Perspective and source attribution

Represent who or what asserts, observes, measures, infers or disputes a proposition and from which perspective.

### AL580.16 — Observation-to-entity grounding

Map sensory, textual, tabular, spatial and tool observations to candidate entities while preserving ambiguity and alternative referents.

### AL580.17 — Entity resolution and identity reconciliation

Compare candidate identities using discriminative evidence, temporal compatibility, provenance and explicit merge/split decisions.

### AL580.18 — Cross-source entity alignment

Align entities and concepts across datasets and vocabularies with mapping confidence, scope, lossiness and reversible provenance.

### AL580.19 — Ontology and vocabulary governance

Version concepts, definitions, relation schemas, units, aliases, deprecations, mappings and migration policies under canonical ownership.

### AL580.20 — Knowledge graph construction and normalization

Construct explicit subject-predicate-object and qualified statements with identifiers, typed literals, context, provenance and validation metadata.

### AL580.21 — Graph partitioning and multi-scale abstraction

Create local, domain, subsystem and global graph views while preserving cross-level links, aggregation rules and reversible source references.

### AL580.22 — Dynamic world-state updates

Apply new evidence as versioned assertions and state transitions; never silently overwrite historical claims or erase contradictions.

### AL580.23 — Contradiction and inconsistency management

Detect logical, temporal, spatial, ontological, measurement and source conflicts; preserve competing claims and route resolution proposals.

### AL580.24 — Constraint and rule evaluation

Evaluate type, cardinality, domain-range, temporal, spatial, physical, functional and domain rules with explainable violation traces.

### AL580.25 — Relational path reasoning

Traverse typed relation paths under declared composition, context, time, trust and access constraints; return evidence-bearing paths.

### AL580.26 — Missing-link and hypothesis discovery

Propose absent entities, relations or mechanisms as hypotheses with supporting paths, alternatives, confidence limits and validation needs.

### AL580.27 — Spatial reasoning and topology

Evaluate containment, adjacency, connectivity, intersection, distance, direction, reachability and coordinate transformations with uncertainty.

### AL580.28 — Physical interaction and affordance modeling

Represent possible interactions and affordances as context-conditioned capabilities, not as proof that an action is safe, permitted or executable.

### AL580.29 — Multimodal grounding and fusion

Fuse visual, textual, audio, sensor, tabular and spatial observations through explicit alignment, source provenance and disagreement handling.

### AL580.30 — Abstraction, concepts and category formation

Derive generalized concepts from recurring structure while retaining instances, exceptions, counterexamples and definition provenance.

### AL580.31 — Unknowns, open-world and closed-world boundaries

Represent unknown, absent, false, not-applicable, inaccessible, unobserved and not-yet-checked as distinct epistemic states.

### AL580.32 — Uncertainty and assertion confidence

Track uncertainty by source, measurement, identity, relation, context and inference; do not collapse distinct uncertainties into one score.

### AL580.33 — Provenance and evidence lineage

Trace each assertion and derived view to source artifacts, extraction steps, transformations, inference rules, versions and responsible owners.

### AL580.34 — World-model query and projection

Provide read-only projections tailored to a question, time, context, abstraction level and user authorization without mutating canonical graph state.

### AL580.35 — Model comparison and drift detection

Compare world-model snapshots for structural, semantic, temporal and distributional changes; explain additions, removals and changed meanings.

### AL580.36 — Simulation and prediction boundary

Connect world-model structures to AL-579 prospective scenarios while isolating simulated states, predicted facts and counterfactual branches.

### AL580.37 — Security, privacy and trust boundaries

Enforce entity-level and relation-level access, provenance trust, sensitive attribute restrictions, purpose limits and safe projection.

### AL580.38 — Human correction and collaborative curation

Capture corrections, disputed identities, concept definitions and mapping decisions as attributed proposals requiring owner review.

### AL580.39 — Persistence, storage and interoperability

Specify stable identifiers, normalized relational storage, graph indexes, serialization, schema evolution, import/export and deterministic reconstruction.

### AL580.40 — Audit, validation and lifecycle closure

Validate completeness, consistency, provenance, access, temporal coherence, recoverability and governance before certifying a model snapshot.

## 8. Spatial, physical and functional world representation

Spatial reasoning must distinguish geometry, topology and metric distance. Coordinate reference systems and units are mandatory where coordinates are used. Geometric precision and uncertainty must not exceed source precision. Physical structure represents components, interfaces, materials, containment and assembly; functional structure represents intended or observed roles and functions. Neither structure nor affordance implies permission, safety or execution capability.

## 9. Graph reasoning and inference

Every inferred edge or concept records its premises, rule, ontology version, context, temporal scope, uncertainty and counterexamples. Graph completion, embedding similarity and language-model proposals are candidate-generation mechanisms only. They cannot silently promote a missing edge to canonical fact. Relation-path reasoning uses declared composition semantics and cannot cross incompatible contexts or privacy boundaries unnoticed.

## 10. Dynamic evolution and contradiction handling

The model is append/version-oriented. New evidence creates new assertions or assertion versions; it does not erase old evidence. Contradictions are categorized (identity, logical, temporal, spatial, unit, source, physical, functional or causal) and preserved until an authorized resolution. Snapshot diffs report semantic changes, not merely file or row differences. Ontology migration preserves identifiers and documents lossy mappings.

## 11. Cross-module contracts

- **AL-579:** temporal frames, forecast vintages and future-hypothesis separation.
- **AL-578:** immutable historical event and autobiographical records.
- **AL-577:** scoped self-capability and uncertainty assertions.
- **AL-576:** skill definitions, applicability and activation history.
- **AL-575:** execution authorization, safety and outcome verification.
- **AL-574:** planning and goal-directed action selection.
- **AL-572:** multimodal observation provenance and grounding.
- **AL-571:** typed integration across functional processing.
- **AL-570:** executive control and authority.
- **AL-569:** reasoning traces and hypothesis evaluation.
- **AL-567:** canonical memory consolidation and ownership.
- **AL-564:** causal mechanisms and evidence requirements.
- **AL-563:** concept abstraction and hierarchical world modeling.
- **AL-562:** contradiction and revision governance.

## 12. Acceptance criteria

A conforming implementation demonstrates stable identity handling; typed ontology and relation semantics; n-ary relations; event/process/state modeling; spatio-temporal scopes; context and perspective; multimodal grounding; open-world epistemic distinctions; provenance-complete assertions; reversible entity resolution; contradiction preservation; explainable graph reasoning; multiscale projections; privacy-aware querying; deterministic versioning and migration; temporal and causal contract compliance; and owner-governed canonical updates.

## 13. Implementation boundary

L1 documentary specification only. No executable world-model engine, entity resolver, graph database, ontology reasoner, spatial engine, multimodal grounding pipeline, inference service, SQL migration, benchmark or runtime test is claimed. All 120 validation scenarios remain NOT_STARTED. No GitHub Actions workflow is added.
