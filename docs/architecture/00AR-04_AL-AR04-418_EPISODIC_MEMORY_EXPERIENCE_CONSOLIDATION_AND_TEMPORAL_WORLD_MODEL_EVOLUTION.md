# AL-AR04-418 — Episodic Memory, Experience Consolidation & Temporal World-Model Evolution

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-417 · **Research dossier:** 117 · **Validation plan:** EXP-331 (84 authored scenarios)  
**Maturity:** L1 specification only. No memory runtime, SQL schema migration, embedding index or autonomous learning implementation is claimed.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

AL-418 defines how IThink converts observations and interactions into durable, traceable episodic memories; segments continuous streams into candidate episodes; preserves event-level detail; consolidates repeated experiences into derived abstractions; retrieves relevant episodes; checks applicability before experience transfer; and evolves a temporal world model without rewriting history.

The system must remember both **what was recorded** and **how it came to be recorded**. It must distinguish an occurrence from a report about an occurrence, a direct observation from an inference, and an original trace from a later reconstruction.

## 2. Architectural ownership

- **AL-414** interprets language and contextual meaning.
- **AL-415** reasons about causal relations, counterfactuals and competing explanations.
- **AL-416** constructs goals and plans, checking capability, authorization and constraints.
- **AL-417** supervises observations, execution evidence, discrepancies and feedback.
- **AL-418** owns episodic trace formation, event segmentation, consolidation candidates, memory retrieval, applicability checks and temporal world-model projections.
- **AL-413** governs evidence-based knowledge revision and promotion of candidates.
- **AL-386** retains risk acceptance and operational authority.

AL-418 does not decide that a repeated pattern is a universal truth. It creates evidence-linked candidates for review by AL-413. It does not claim human-like consciousness, subjective recollection or biological equivalence.

## 3. Memory systems and their boundaries

### 3.1 Working memory
Temporary, task-bound active references, current context, retrieval candidates and intermediate reasoning state. It is resource-bounded and may expire. Expiration does not erase durable episodic records.

### 3.2 Episodic memory
A record of a particular occurrence situated in time and, where available, space and context. It binds event atoms, participants, entities, goals, actions, observations, outcomes and provenance. Distinct occurrences remain distinct even if they look alike.

### 3.3 Semantic memory
Generalized concepts, facts, entity properties and relations. AL-418 may propose candidates extracted from episodes; AL-413 governs their acceptance and revision.

### 3.4 Procedural memory
Candidate methods, action sequences, preconditions, decision points and failure boundaries extracted from repeated experience. A procedure is not safe to reuse merely because it worked before.

### 3.5 Temporal world model
A versioned set of time-indexed assertions and state projections. It supports queries such as "what was recorded then?", "what is currently believed about that period?" and "what evidence supports this reconstruction?" These are different queries and must not be conflated.

## 4. Core data model

An episode record is conceptually:

`Episode = (episode_id, domain, status, segmentation_version, start_interval, end_interval, event_refs, entity_refs, participant_refs, spatial_context, goals, expectations, outcomes, source_refs, perspective_refs, uncertainty, access_scope, created_at, recorded_at, supersedes, derived_artifacts)`

An event atom is independently addressable:

`EventAtom = (event_id, event_type, subject, predicate, object, event_time_interval, observation_time, source_ref, raw_payload_ref, normalized_form, epistemic_type, confidence_dimensions, configuration_ref, provenance_ref)`

A memory-derived artifact additionally records its input episodes, transformation procedure, algorithm version, creator/agent, creation time, applicability domain and review status.

## 5. Event segmentation

A continuous stream is not automatically one episode, and a text paragraph is not an episode boundary. Boundary candidates may be triggered by:
- a meaningful state transition;
- change of goal, task or interaction context;
- temporal discontinuity;
- prediction error or unexpected event;
- change in participants, location or active process;
- narrative/semantic transition;
- domain-specific event markers.

Segmentation is task- and context-dependent. Store competing boundary hypotheses where evidence is ambiguous. Episodes may be open, nested, overlapping, concurrent or revisable. A later segmentation correction creates a new version; it does not erase the earlier segmentation.

## 6. Episodic trace and epistemic typing

Every element is typed as one of:
- DIRECT_OBSERVATION;
- SOURCE_REPORTED;
- TOOL_REPORTED;
- HUMAN_CORRECTED;
- NORMALIZED;
- INFERRED;
- HYPOTHESIS;
- GENERATED_SUMMARY;
- RECONSTRUCTED;
- COUNTERFACTUAL;
- UNKNOWN.

These types cannot be silently converted into one another. A generated summary is not a witnessed event. A plausible reconstruction is not an original memory. Missing information remains missing unless new evidence supplies it.

## 7. Consolidation without destructive compression

Consolidation produces new artifacts:
1. a readable episode summary;
2. a structured event schema;
3. recurring relation candidates;
4. candidate semantic facts;
5. candidate procedures;
6. temporal regularities and exceptions;
7. retrieval indexes and entity timelines.

Each artifact links to its contributing episodes and transformation rules. The event trace remains available. Consolidation may produce multiple abstractions with different scope or competing interpretations. Counterexamples are retained and can block overgeneralization.

This design is consistent with research emphasizing interaction between episodic, semantic and working memory, dynamic updating, event segmentation, selective encoding/retrieval, temporal contiguity and retrieval competition; the cited research does not prescribe this exact IThink design.

## 8. Retrieval and reconstruction

Retrieval begins by resolving the query's entities, time range, task, domain, context and access scope. Ranking factors are explicit: temporal fit, entity overlap, event structure, goal similarity, outcome similarity, source quality and applicability.

Retrieval must expose:
- selected episodes and why they were selected;
- relevant differences from the current situation;
- competing candidates and ties;
- missing or conflicting fields;
- whether the result is exact trace recall, familiarity, semantic knowledge or generated reconstruction.

A similarity score is a retrieval signal, not proof of identity. Reconstruction must not fill missing details with what usually happens.

## 9. Experience transfer

A past strategy may be presented to AL-415/AL-416 only with its original context, preconditions, constraints, resource assumptions, policy/configuration versions, observed outcomes and known failure boundaries.

Before transfer, compare the current situation against the source episode:
- same or compatible domain;
- entity and system configuration;
- relevant environmental conditions;
- available resources;
- authorization and policy;
- temporal validity;
- known counterexamples and failure modes.

The output is an applicability assessment, not an automatic command. The planner repeats its own authorization and safety checks.

## 10. Temporal world model

Use bitemporal semantics:

- **valid time:** when a fact/relation is believed to hold in the represented world;
- **record time:** when IThink learned, stored or changed its record of that fact.

Late-arriving evidence must not be mistaken for a late-occurring event. Historical reconstruction must declare the event cutoff, record-time cutoff, model version and evidence set.

A correction creates a new assertion or projection version and a supersession/correction relation. It does not erase the original record or the decision context that relied on it. The system can answer both "what did we believe at the time?" and "what is the best current reconstruction of that time?"

## 11. Memory confidence, review and lifecycle

Confidence is multidimensional: source reliability, directness, corroboration, temporal precision, identity certainty, transformation count, contradiction status and domain applicability. Age and retrieval frequency are not truth values.

Time-sensitive memories may have review dates, validity intervals or expiration triggers. Retention and deletion obey purpose limitation, access scope, legal holds and applicable privacy rules. Memory lifecycle state (active, archived, restricted, under review, superseded, deletion pending) is separate from epistemic status (supported, disputed, false, unknown).

## 12. Algorithms AL418.01–AL418.36

### AL418.01 — Define episode identity and scope
Assign a stable episode identifier, inclusion criteria, domain, temporal bounds, participant scope and closure policy without presuming that a narrative paragraph equals one episode.

### AL418.02 — Capture immutable event atoms
Persist source-linked event atoms as the smallest useful observations/actions/changes; preserve raw content, normalized semantics and provenance separately.

### AL418.03 — Resolve participant and entity references
Link people, agents, objects, places, systems and concepts to canonical entities while retaining aliases, ambiguity and identity confidence.

### AL418.04 — Bind temporal and spatial context
Attach event-time intervals, temporal uncertainty, spatial frames, locations and context validity without inventing missing coordinates or timestamps.

### AL418.05 — Represent episode structure
Model ordered, overlapping, nested, concurrent and causally linked event relations rather than flattening every experience into a single linear transcript.

### AL418.06 — Detect candidate event boundaries
Generate boundary candidates from time gaps, state changes, prediction errors, goal/context shifts and semantic transitions; preserve competing segmentation hypotheses.

### AL418.07 — Evaluate episode boundary confidence
Score boundary evidence, granularity and task dependence; allow provisional open episodes and later boundary revision through versioned annotations.

### AL418.08 — Construct episode records
Create a structured record linking event atoms, participants, setting, goals, actions, outcomes, observations and uncertainty.

### AL418.09 — Separate observation from interpretation
Store what was directly observed separately from descriptions, inferred motives, causal explanations, summaries and later recollections.

### AL418.10 — Attach source and perspective
Record who or what supplied each element, observation vantage, access limitations, transformation history and whether the source had direct experience.

### AL418.11 — Encode prediction and expectation context
Preserve what was expected before an event separately from what occurred, including prediction version and evidence that expectation existed at the time.

### AL418.12 — Record outcome and consequence
Link immediate and delayed outcomes, side effects, reversibility, downstream consequences and unresolved follow-up without assuming causal attribution.

### AL418.13 — Create episodic memory trace
Persist a retrievable event-specific trace with temporal, spatial, relational and provenance links; do not reduce it to a summary embedding.

### AL418.14 — Maintain working-memory references
Keep temporary active episode pointers and retrieval context separate from durable episodic storage; expiration of working state does not erase durable records.

### AL418.15 — Consolidate episode representations
Generate derived summaries, structured schemas and cross-episode regularities as new versioned entities while retaining source episodes.

### AL418.16 — Extract candidate semantic knowledge
Identify recurring entities, relations, properties, constraints and patterns across episodes; submit candidates to AL-413 rather than silently promoting them to facts.

### AL418.17 — Extract candidate procedural knowledge
Identify repeated action sequences, preconditions, decision points, failure conditions and outcomes as candidate procedures; require independent validation before reuse.

### AL418.18 — Detect repeated and overlapping episodes
Find exact duplicates, partial overlaps, recurring event structures and near-duplicates while preserving distinct occurrence identities.

### AL418.19 — Build temporal episode graph
Connect episodes through before/after, overlap, containment, recurrence, shared participants, shared objects and explicitly supported causal links.

### AL418.20 — Build entity-centered experience history
Provide chronological, context-aware histories for entities and relations with valid-time intervals and evidence links.

### AL418.21 — Retrieve episodes by contextual query
Resolve requested entities, goals, time windows, context, modality and constraints before searching episodic memory.

### AL418.22 — Rank retrieval candidates transparently
Rank by relevance, temporal fit, entity overlap, structural similarity, outcome similarity, evidence quality and retrieval purpose; expose factors and ties.

### AL418.23 — Reconstruct episode with uncertainty
Assemble a bounded account from stored trace elements and explicitly mark missing, conflicting, inferred and reconstructed details.

### AL418.24 — Distinguish recollection from familiarity
Report exact trace-supported recall separately from similarity/familiarity signals that lack enough detail to reconstruct a unique episode.

### AL418.25 — Compare current situation with prior episodes
Map similarities and differences across state, context, constraints, goals, actors and causal structure; never treat similarity as identity.

### AL418.26 — Transfer experience under applicability checks
Reuse a prior strategy only after checking domain, context, preconditions, resource conditions, policy version and known failure boundaries.

### AL418.27 — Detect memory conflict and revision
Represent contradictory accounts, source updates, changed entity identity and corrected timestamps as competing versioned assertions.

### AL418.28 — Maintain temporal world-model versions
Build time-indexed world-state projections from events with valid time, recorded time, source provenance and model version.

### AL418.29 — Reconstruct historical world state
Answer what was believed/recorded at a past time separately from the best current reconstruction of what actually held then.

### AL418.30 — Propagate corrections without rewriting history
Create correction/supersession links and recompute affected projections while retaining original records, earlier conclusions and correction reasons.

### AL418.31 — Assess memory confidence and decay
Track evidence strength, source reliability, retrieval frequency, age, corroboration and domain-specific staleness without equating infrequent retrieval with falsity.

### AL418.32 — Schedule revalidation of time-sensitive knowledge
Identify memories and derived facts whose validity depends on changing conditions, policy, version, environment or expiration rules.

### AL418.33 — Govern retention, privacy and deletion
Apply purpose limitation, access control, retention schedules, legal holds and authorized deletion while preserving only permitted audit evidence.

### AL418.34 — Detect retrieval-induced contamination
Ensure generated reconstructions, summaries, hypotheses and imagined scenarios cannot be re-ingested as witnessed events without explicit source typing.

### AL418.35 — Generate memory-informed decision context
Supply AL-415/AL-416 with traceable relevant episodes, differences, uncertainty and applicability warnings rather than an unqualified recommendation.

### AL418.36 — Audit consolidation and temporal-model evolution
Track every transformation, merge, split, abstraction, correction, retrieval and projection update with version, actor, inputs and reproducible rule.

## 13. Invariants INV418-01–INV418-50

1. **INV418-01:** Every episode has a stable identifier distinct from the identifiers of its constituent events.
2. **INV418-02:** An episode's inclusion criteria, temporal scope and closure status are explicit.
3. **INV418-03:** Original event atoms remain addressable after episode segmentation and consolidation.
4. **INV418-04:** Episode segmentation is represented as a hypothesis or versioned decision, not an unquestionable boundary.
5. **INV418-05:** Open, overlapping, nested and concurrent episodes are representable.
6. **INV418-06:** Temporal uncertainty and interval-valued event times are preserved.
7. **INV418-07:** Spatial context includes coordinate frame or descriptive location basis when applicable.
8. **INV418-08:** Entity identity ambiguity is preserved and is not silently resolved by name similarity.
9. **INV418-09:** Every stored event distinguishes source observation from semantic normalization.
10. **INV418-10:** Direct observation, reported account, inference, hypothesis and generated reconstruction are distinct epistemic types.
11. **INV418-11:** Source identity, perspective and provenance are retained for each episode element.
12. **INV418-12:** Expected outcome and actual outcome are stored separately.
13. **INV418-13:** An episode summary never replaces or destroys its underlying event trace.
14. **INV418-14:** Consolidation creates derived, versioned artifacts with links to all contributing episodes.
15. **INV418-15:** Semantic knowledge extracted from episodes remains a candidate until AL-413 governance approves it.
16. **INV418-16:** Procedural knowledge extracted from repeated episodes remains a candidate until preconditions and failure boundaries are validated.
17. **INV418-17:** Repeated occurrences retain distinct episode identities even when their structures are identical.
18. **INV418-18:** Duplicate detection cannot merge records solely because their summaries or embeddings are similar.
19. **INV418-19:** Episode graph relations distinguish temporal order, overlap, containment, similarity and causality.
20. **INV418-20:** Causal edges require evidence and assumptions; temporal succession alone is insufficient.
21. **INV418-21:** Entity-centered histories preserve the time interval and context in which each relation applied.
22. **INV418-22:** Retrieval records query scope, ranking factors, selected records and rejected/competing candidates where material.
23. **INV418-23:** Similarity scores are not interpreted as proof that two episodes are the same event.
24. **INV418-24:** Reconstruction exposes missing, conflicting, inferred and generated details.
25. **INV418-25:** Familiarity or semantic plausibility is not reported as trace-supported recollection.
26. **INV418-26:** Transfer of a past strategy requires explicit precondition and context applicability checks.
27. **INV418-27:** Historical state reconstruction distinguishes valid time from record/transaction time.
28. **INV418-28:** Current corrections do not overwrite what the system previously stored or concluded.
29. **INV418-29:** Superseded assertions remain traceable with the reason and authority for supersession.
30. **INV418-30:** Memory confidence is multidimensional and does not collapse source quality, corroboration and age into one opaque score.
31. **INV418-31:** Low retrieval frequency alone is not evidence that a memory is false or disposable.
32. **INV418-32:** Time-sensitive memories carry review or expiration conditions when justified.
33. **INV418-33:** Retention and deletion obey purpose, access, legal and privacy constraints.
34. **INV418-34:** Generated summaries and imagined events cannot masquerade as witnessed episodes.
35. **INV418-35:** Memory retrieval is read-only unless a separately authorized write workflow is invoked.
36. **INV418-36:** Memory-informed planning preserves links to the episodes and applicability checks that influenced it.
37. **INV418-37:** Every consolidation, merge, split and abstraction is reproducible from declared inputs and rules.
38. **INV418-38:** Every world-model projection declares its event cutoff, valid-time basis and model version.
39. **INV418-39:** Conflicting source accounts remain accessible rather than being flattened into a single narrative.
40. **INV418-40:** Episode corrections do not erase downstream decisions that were made using earlier versions.
41. **INV418-41:** Temporal ordering uses explicit interval semantics and does not force a total order when events overlap.
42. **INV418-42:** Memory indexing and retrieval preserve access-control boundaries and tenant/user scope.
43. **INV418-43:** Sensitive episode details are minimized in derived summaries and retrieval responses.
44. **INV418-44:** Human correction and contestation of an episode are recorded with provenance.
45. **INV418-45:** Memory storage and retrieval have bounded resource usage and observable failure states.
46. **INV418-46:** Consolidation cannot silently self-modify memory algorithms or schemas.
47. **INV418-47:** World-model changes are versioned and reviewable; no hidden rewrite of historical truth occurs.
48. **INV418-48:** An unavailable memory record is distinguished from a record that never existed.
49. **INV418-49:** Retrieval failure, ambiguity and insufficient evidence produce explicit unknown/abstain states.
50. **INV418-50:** Memory lifecycle status is distinct from epistemic truth status.
51. **INV418-51:** All durable memory artifacts retain provenance sufficient to trace their origin and transformations.

## 14. Transient read-only projections

- **`EpisodeTraceProjection`** — Event atoms, participants, setting, temporal bounds, segmentation versions and source links.
- **`EpisodeBoundaryProjection`** — Boundary candidates, signals, confidence, competing segmentations and closure status.
- **`EpisodeProvenanceProjection`** — Source, perspective, agent, acquisition activity, transformations and integrity references.
- **`EntityExperienceTimelineProjection`** — Time-indexed episode and relation history for a selected entity or entity pair.
- **`EpisodeSimilarityProjection`** — Retrieval candidates, similarity dimensions, ranking factors, differences and tie information.
- **`MemoryConsolidationProjection`** — Derived summaries, schemas, regularities and procedures with contributing episode references.
- **`MemoryConflictAndCorrectionProjection`** — Competing accounts, corrections, supersession links, adjudication and unresolved disputes.
- **`TemporalWorldModelProjection`** — Versioned state at a declared valid time and record-time cutoff with evidence lineage.
- **`MemoryApplicabilityProjection`** — Prior episode strategy, current context match, preconditions, mismatch warnings and transfer limits.
- **`MemoryLifecycleGovernanceProjection`** — Retention, review, access, legal hold, deletion state, retrieval audit and AL-413 governance status.

All projections are read-only and reproducible from durable source records and declared versions. They cannot silently rewrite episodes, promote knowledge or authorize action.

## 15. Verdict vocabulary

- `PASS`
- `CONCURRENCY_COLLAPSED`
- `TEXT_SEGMENTATION_ASSUMED`
- `PREMATURE_CLOSURE`
- `IDENTITY_COLLISION`
- `BOUNDARY_OVERCLAIM`
- `OCCURRENCE_ID_REUSED`
- `GENERATED_AS_WITNESSED`
- `INFERENCE_AS_FACT`
- `ORIGINAL_ACCOUNT_ERASED`
- `HYPOTHETICAL_AS_HISTORY`
- `TRACE_DESTROYED`
- `UNAPPROVED_GENERALIZATION`
- `SINGLE_CASE_UNIVERSALIZED`
- `SIMILARITY_MERGE`
- `FAMILIARITY_AS_RECALL`
- `SIMILARITY_AS_IDENTITY`
- `ACCESS_SCOPE_BREACH`
- `RETRIEVAL_FAILURE_AS_ABSENCE`
- `INGESTION_TIME_AS_EVENT_TIME`
- `DECISION_CONTEXT_ERASED`
- `TEMPORAL_SCOPE_VIOLATION`
- `CURRENT_AS_HISTORICAL`
- `TRANSFER_OUT_OF_DOMAIN`
- `FAILURE_HISTORY_HIDDEN`
- `OUTCOME_CAUSAL_OVERCLAIM`
- `EXPIRED_PRECONDITION`
- `LEGAL_HOLD_BREACH`
- `DELETION_CORRECTION_COLLAPSED`
- `SCHEMA_SELF_MODIFICATION`
- `UNAUTHORIZED_MEMORY_WRITE`
- `NOT_APPLICABLE`
- `NOT_ASSESSABLE`
- `UNKNOWN`
- `BLOCKED`

A verdict is an evidence/status label, not an instruction to mutate memory.

## 16. Research dossier 117

See `docs/sources/117_EPISODIC_MEMORY_EXPERIENCE_CONSOLIDATION_AND_TEMPORAL_WORLD_MODEL.md`.

## 17. Acceptance criteria

1. Event atoms remain independently addressable after segmentation and consolidation.
2. Episode boundaries and competing segmentations are versioned.
3. Event, source, perspective, temporal and spatial context are represented with uncertainty.
4. Observation, report, inference, hypothesis, summary and reconstruction remain distinct.
5. Similar occurrences do not lose their individual identities.
6. Consolidation creates derived artifacts without destroying source traces.
7. Semantic/procedural candidates route through AL-413 governance.
8. Retrieval exposes factors, alternatives, differences and uncertainty.
9. Reconstruction never turns plausible missing details into observed facts.
10. Experience transfer checks preconditions and context applicability.
11. Temporal world model supports valid-time and record-time queries.
12. Corrections preserve original records and historical decision context.
13. Retention, privacy, access and deletion controls are explicit.
14. Memory lifecycle and epistemic truth status are independent.
15. All transformations and projections are traceable and reproducible.

## 18. Status

Owner review NOT_STARTED. Runtime API/schema inspection NOT_STARTED. SQL schema design/migration NOT_IMPLEMENTED. Memory runtime NOT_IMPLEMENTED. Fixtures NOT_CREATED. Tests/benchmarks NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
