# AL-AR04-272-50 — Memory Systems: Episodic, Semantic, Procedural Memory and Governed Consolidation

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT_IMPLEMENTED  
**Execution:** NOT_RUN

## 1. Purpose

Define a governed memory architecture for IThink that preserves event history, constructs semantic knowledge through traceable derivation, represents verified procedures, manages task-local working context, and supports retrieval, consolidation, revision, temporal validity and controlled forgetting.

The architecture is inspired by established cognitive and neuroscience distinctions, but it does not claim that a software system reproduces human consciousness, subjective recollection or the full biological brain.

The core rule is:

**A stored event, an accepted knowledge claim, an executable procedure and a reconstructed account are different object types with different authority.**

The system must never silently convert:
- a hypothesis into a fact;
- an inference into a direct observation;
- a reconstructed episode into a source event;
- a repeated claim into independent corroboration;
- a successful run into a universally valid procedure;
- a compressed summary into a complete historical record;
- retrieval fluency into confidence or truth.

## 2. Research basis and biological analogies

### 2.1 Distinct memory systems
The classical distinction between declarative memory (episodic and semantic) and nondeclarative memory (including procedural learning) is useful as a functional decomposition, but boundaries are not absolute and systems interact.

- Spens & Burgess (2024), *A generative model of memory construction and consolidation*, Nature Human Behaviour. https://doi.org/10.1038/s41562-023-01799-z
- Mathematical modeling of human memory (2023), Frontiers in Psychology. https://doi.org/10.3389/fpsyg.2023.1298235
- Della-Maggiore (2024), *The human hippocampus beyond episodic memory*, Nature Reviews Neuroscience. https://doi.org/10.1038/s41583-024-00798-x

### 2.2 Complementary learning systems
Complementary learning systems (CLS) models distinguish rapid, sparse encoding of individual episodes from gradual integration of overlapping regularities. This is a useful architectural analogy: preserve specific experiences while separately constructing general semantic structure, avoiding catastrophic overwrite of individual records.

- O'Reilly et al. (2014), *Complementary learning systems*, Cognitive Science. https://doi.org/10.1111/j.1551-6709.2011.01214.x
- *Organizing memories for generalization in complementary learning systems* (2023), Nature Neuroscience. https://doi.org/10.1038/s41593-023-01382-9

### 2.3 Reconstruction and reconsolidation
Recall is not a guaranteed verbatim read. Retrieval can influence later recall and new encoding; schemas can enrich and distort reconstructed episodes. The architecture therefore separates original immutable traces from recall products and post-retrieval updates.

- Roediger & Abel (2022), *The double-edged sword of memory retrieval*, Nature Reviews Psychology. https://doi.org/10.1038/s44159-022-00115-2
- Fivush & Grysman (2023), *Accuracy and reconstruction in autobiographical memory*. https://doi.org/10.1002/wcs.1620
- Schacter & Thakral (2024), *Constructive Memory and Conscious Experience*. https://doi.org/10.1162/jocn_a_02201
- *From remembering to reconstruction* (2022), Progress in Neurobiology. https://doi.org/10.1016/j.pneurobio.2022.102351

### 2.4 Encoding, consolidation, retrieval and forgetting
Memory formation includes acquisition/encoding, consolidation and retrieval; reactivation may enable updating, while forgetting and persistence are active research topics.

- Guskjolen & Cembrowski (2023), *Engram neurons: Encoding, consolidation, retrieval, and forgetting of memory*, Molecular Psychiatry. https://doi.org/10.1038/s41380-023-02137-5
- *Sleep's contribution to memory formation* (2024), Physiological Reviews. https://doi.org/10.1152/physrev.00054.2024
- *Memory persistence: from fundamental mechanisms to translational opportunities* (2024), Translational Psychiatry. https://doi.org/10.1038/s41398-024-02808-z

Biological findings motivate hypotheses about replay, complementary learning, consolidation and retrieval interference. They do not prove that the same mechanisms or schedules are optimal for IThink.

## 3. Scope and non-goals

### In scope
- episodic/event memory as immutable, provenance-bound records;
- semantic memory as governed projections over canonical knowledge;
- procedural memory as versioned algorithm/skill records with explicit verification and applicability;
- working memory as bounded task context, coordinated with AL-272-36;
- autobiographical/system-history views over auditable event records;
- encoding, indexing, consolidation proposals, retrieval and reconstruction;
- temporal validity, supersession, retraction and contradiction;
- retrieval source-monitoring and confidence calibration;
- memory freshness, relevance, interference and retention;
- summarization/compression with reversible links to source records;
- privacy, retention and deletion governance;
- memory quality and validation.

### Out of scope
- a second canonical knowledge graph, entity registry, uncertainty store, provenance store or skill registry;
- replacing AL-050, AL-073, AL-107, AL-113, AL-131 or AL-272-36;
- automatic promotion of extracted claims into canonical facts;
- autonomous modification of approved algorithms or skill permissions;
- treating neural metaphors as implementation evidence;
- claims of human-like consciousness, subjective experience or biological equivalence;
- destructive forgetting of records that must be retained for audit, legal or safety reasons;
- unbounded storage or unrestricted personal-data retention.

## 4. Canonical ownership and memory architecture

AL-272-50 defines memory-system coordination and lifecycle contracts. It does not own competing canonical data stores.

| Memory function | Canonical owner / representation |
|---|---|
| Event/source provenance and immutable evidence history | AL-050 |
| Semantic world model and canonical facts/relations | AL-113, AL-272-41 |
| Uncertainty and confidence semantics | AL-107 |
| Hypothesis lifecycle | AL-131 |
| Approved skills and competency registry | AL-073 |
| Algorithm composition and contracts | AL-121 |
| Working memory and attention | AL-272-36 |
| Prediction and discrepancy learning | AL-272-37, AL-130 |
| Retrieval relevance and information acquisition | AL-272-49 |
| Evidence synthesis | AL-272-40 |
| Memory lifecycle orchestration and typed cross-system views | AL-272-50 |

A memory class is a functional view and lifecycle contract, not necessarily a separate physical table or database. Existing SQL schema must be inspected before any migration or duplication.

## 5. Memory object taxonomy

### 5.1 EPISODIC_TRACE
A record of a particular event, interaction, observation, experiment, decision, computation or system action.

Required fields:
- stable event identity;
- event type;
- event time and recording time, separately;
- actors/agents/systems, with identity resolution references;
- context and task identifiers;
- observed inputs and outputs;
- direct source/evidence references;
- environment and system revision;
- result and outcome status;
- uncertainty and missing fields;
- integrity/hash metadata where available;
- privacy/retention classification.

An episodic trace records what the system can substantiate about an event. It does not assert that every field is objectively complete.

### 5.2 SEMANTIC_CLAIM
A contextualized claim about an entity, concept, property, relation, rule or regularity.

Required fields:
- claim identity and revision;
- normalized proposition;
- context and scope;
- temporal validity interval;
- epistemic status;
- evidence/provenance references;
- supporting and contradicting claims;
- derivation path;
- confidence/uncertainty reference;
- owner in canonical knowledge architecture;
- review and supersession state.

Semantic claims are proposals until promoted through the canonical owner's governance.

### 5.3 PROCEDURAL_RECORD
A versioned method, algorithm, skill or executable capability reference.

Required fields:
- algorithm/skill identity and revision;
- inputs, outputs and types;
- preconditions, postconditions and invariants;
- applicability envelope;
- failure modes and recovery behavior;
- dependencies and authority;
- implementation reference;
- verification/test evidence;
- execution history references;
- approval and lifecycle status.

A successful episode may suggest a procedure but cannot establish general applicability by itself.

### 5.4 WORKING_CONTEXT
A temporary, bounded, task-specific set of active records and references. AL-272-36 owns attention and working-memory control; AL-272-50 defines typed memory references and safe persistence boundaries.

### 5.5 RECONSTRUCTION
A derived account assembled from one or more episodic traces, semantic claims and contextual assumptions.

Must include:
- reconstruction identity/revision;
- target question;
- included/excluded source records;
- timeline and ordering confidence;
- gaps and contradictions;
- inferred links;
- assumptions and alternative reconstructions;
- confidence by component;
- explicit status RECONSTRUCTED, NOT_DIRECTLY_OBSERVED.

A reconstruction is never written back as an original event.

### 5.6 CONSOLIDATION_CANDIDATE
A proposed transformation or relation among memory objects, including:
- repeated-event regularity;
- semantic abstraction;
- concept/relationship candidate;
- procedural pattern candidate;
- schema candidate;
- temporal association;
- redundancy or conflict group;
- summary/index candidate.

Each candidate retains all source event and evidence links.

## 6. Memory system layers

### 6.1 Episodic memory
Preserves specific event identity and event context. Supports exact replay, chronology, source inspection and outcome comparison. Records are append-only under normal operation; corrections are linked amendments, not silent rewrites.

### 6.2 Semantic memory
Represents context-independent or context-qualified knowledge abstracted from multiple sources. Semantic storage remains under AL-113/AL-272-41 and related canonical owners. AL-272-50 defines how episodic evidence can propose semantic updates and how retrieval traces back to evidence.

### 6.3 Procedural memory
Represents how to perform an operation. It is not a text snippet that happens to look like instructions. It must bind to AL-073 skill identity and algorithm contracts, applicability, verification, authority and lifecycle state.

### 6.4 Working memory
Holds the currently active subset of records needed for a task. It is bounded, context-scoped, freshness-aware and interruption-safe. Eviction from working memory does not delete canonical knowledge or episodic traces.

### 6.5 System-history / autobiographical view
A queryable timeline of the system's own recorded inputs, proposals, decisions, tool actions, results, errors and approvals. This is an auditable event-history view, not a claim of subjective self-awareness.

### 6.6 Perceptual and interaction traces
Where available and permitted, preserve structured references to input modalities and extracted features (text, image, audio, sensor data). Raw payload retention follows privacy, storage and provenance policy. A derived description is not equivalent to the original sensory input.

## 7. Encoding pipeline

1. Receive an event, observation, source, task result or user-provided record.
2. Assign immutable intake identity and capture time.
3. Preserve original payload or permitted content reference.
4. Record event time separately from intake time.
5. Bind actor, task, environment and system revision.
6. Validate source and access authority.
7. Classify event type and candidate memory roles.
8. Extract entities, relations, time, conditions and outcome claims as candidates.
9. Preserve exact source spans and modality.
10. Separate direct observation from interpretation.
11. Record uncertainty, missingness and contradictions.
12. Link to existing canonical objects without silently merging identity.
13. Persist the episodic trace and provenance record.
14. Generate semantic/procedural consolidation candidates only as separate derived objects.
15. Route candidates to their canonical owner and approval workflow.

Partial or malformed intake remains preserved with explicit status where retention policy permits. It must not be silently completed by plausible guesses.

## 8. Episodic event model and temporal semantics

Distinguish:
- event occurrence time;
- observation time;
- ingestion time;
- processing time;
- decision time;
- publication time;
- validity interval;
- supersession time.

Support point events, intervals, recurring events, partially ordered events and uncertain temporal ranges.

Do not force a total ordering where timestamps are coarse, clocks differ, or causal order is unknown. Use explicit BEFORE, AFTER, OVERLAPS, CONTAINS, MEETS, UNKNOWN_ORDER and CONFLICTING_TIME relations as appropriate.

Event sequence reconstruction must preserve source clock, timezone, precision, synchronization status and ordering assumptions.

## 9. Semantic abstraction and schema formation

Consolidation may identify candidate invariants across episodes:
- recurring entities and relations;
- repeated conditions and outcomes;
- common causal/mechanistic patterns;
- regularities across contexts;
- exceptions and boundary conditions;
- recurring task structures;
- candidate procedural steps.

Abstraction process:
1. Select a bounded, provenance-defined episode set.
2. Normalize only semantics-preserving differences.
3. Align entities and roles through canonical identity contracts.
4. Compare relations, context and temporal structure.
5. Identify commonalities and counterexamples.
6. Separate invariant candidates from context-specific details.
7. Preserve negative cases and exceptions.
8. Generate a candidate semantic schema or algorithmic pattern.
9. Test against held-out episodes and alternative explanations.
10. Submit to canonical owner for review.

Frequency is not truth. Repetition may derive from copied sources, common bias, selection effects or a shared upstream cause.

## 10. Procedural learning and competence memory

A procedure candidate may arise from:
- successful execution traces;
- expert demonstrations;
- explicit instructions;
- validated scientific/engineering methods;
- repeated problem-solving sequences;
- verified algorithm synthesis.

Before promotion, require:
- stable operation identity;
- typed inputs/outputs;
- preconditions and postconditions;
- invariants and side effects;
- resource and termination behavior;
- error and recovery semantics;
- target applicability;
- independent verification where feasible;
- counterexample/regression tests;
- approval by the canonical skill/algorithm owner.

Separate:
- observed behavior;
- inferred procedure;
- formally specified algorithm;
- implemented algorithm;
- tested implementation;
- approved skill;
- runtime-enabled capability.

No level implies the next.

## 11. Consolidation lifecycle

Candidate states:
- INTAKE;
- INDEXED;
- CONSOLIDATION_CANDIDATE;
- NEEDS_MORE_EVIDENCE;
- CONFLICTED;
- REVIEW_REQUIRED;
- APPROVED_FOR_CANONICAL_OWNER;
- REJECTED;
- SUPERSEDED;
- RETRACTED;
- ARCHIVED;
- RETENTION_BLOCKED.

Consolidation is a controlled transformation, not a background write that mutates canonical knowledge.

A consolidation transaction records:
- source snapshot and exact revisions;
- candidate transformation;
- algorithm/version;
- source set and exclusions;
- semantic diff;
- counterexamples and exceptions;
- uncertainty;
- review result;
- approval identity/scope;
- destination owner;
- resulting canonical revision, if any.

No source trace is deleted after successful consolidation.

## 12. Retrieval architecture

Retrieval is multi-stage and target-specific:

1. Parse retrieval question and intended use.
2. Identify memory classes and canonical owners.
3. Generate candidates using lexical, structured, temporal, relational and semantic indexes.
4. Apply access, privacy and applicability filters.
5. Resolve exact identity only through canonical entity contracts.
6. Rank candidates using declared dimensions.
7. Retrieve original source/evidence links.
8. Detect stale, superseded, retracted and conflicting records.
9. Reconstruct chronology or relations only where needed.
10. Produce answer with source-monitoring labels.
11. State missing evidence and unresolved ambiguity.
12. Record retrieval trace and version.

Similarity is candidate generation, not identity proof. Retrieval ranking is not truth ranking. A fluent reconstruction is not direct recall of an original record.

## 13. Source monitoring and epistemic labels

Every returned memory item must distinguish at least:
- DIRECT_USER_STATEMENT;
- DIRECT_SYSTEM_OBSERVATION;
- EXTERNAL_SOURCE_ASSERTION;
- MEASURED_RESULT;
- VERIFIED_EXECUTION_RESULT;
- CANONICAL_FACT_REFERENCE;
- DERIVED_INFERENCE;
- HYPOTHESIS;
- ASSUMPTION;
- RECONSTRUCTION;
- SUMMARY;
- MODEL_OUTPUT;
- UNKNOWN_ORIGIN.

Labels may be refined by existing evidence contracts, but may not be collapsed into a generic “remembered fact” label.

When the system cannot determine whether a detail came from a direct source, inference or reconstruction, it must report source origin as UNKNOWN rather than fabricate attribution.

## 14. Memory updating, reactivation and reconsolidation analogy

Retrieval may expose:
- new evidence;
- corrected context;
- contradictions;
- changed validity;
- revised interpretation;
- a newly discovered relation.

The system must not overwrite the old memory. It creates a new revision or linked update candidate and preserves the earlier representation and retrieval context.

The biological reconsolidation analogy motivates caution, not a claim that software records undergo identical biological processes.

## 15. Forgetting, decay, retention and deletion

Distinguish:
- retrieval demotion;
- working-memory eviction;
- cache expiration;
- index removal;
- semantic supersession;
- source retraction;
- archival;
- retention expiration;
- user-requested deletion;
- legally required deletion;
- cryptographic erasure, where applicable.

These are not interchangeable. Lower retrieval priority never means the source is false or deleted. Semantic supersession never erases historical evidence. Deletion must follow privacy, legal, contractual and audit requirements, with deletion evidence where appropriate.

No arbitrary time-decay function may silently reduce truth confidence. Freshness is a property of a claim's time sensitivity and domain, not a universal property of all knowledge.

## 16. Memory interference and conflict handling

Potential interference:
- similar episodes with different outcomes;
- entity alias collisions;
- temporal overlap;
- contradictory sources;
- schema-driven reconstruction;
- stale summaries;
- near-duplicate instructions;
- version mismatch;
- context contamination across tasks.

Mitigations:
- exact identifiers and provenance;
- temporal/context separation;
- source-monitoring labels;
- alternative retrieval candidates;
- contradiction preservation;
- immutable snapshots;
- retrieval explanations;
- scope isolation;
- no silent overwrite.

Conflicting records remain simultaneously addressable until canonical resolution.

## 17. Compression, summaries and indexes

Summaries are derived navigation aids, not replacements for source records.

Each summary binds:
- source record IDs and revisions;
- coverage scope;
- omitted content categories;
- transformation algorithm/version;
- unresolved uncertainty;
- compression ratio where meaningful;
- verification status;
- last refresh time.

Lossy compression must be labeled. Any claim that a summary is complete requires a defined completeness criterion and a validation method.

## 18. Memory security and privacy

Apply purpose limitation, access control, data minimization, retention rules and sensitive-data boundaries to every memory class.

Do not:
- store secrets or credentials in ordinary memory;
- infer sensitive personal attributes from unrelated records;
- reuse personal data for a new purpose without authority;
- broaden retrieval across users or tenants;
- expose private memory in external outputs without permission;
- retain raw media indefinitely by default.

Separate tenant/user scopes and test for cross-context leakage.

## 19. Retrieval and consolidation metrics

Evaluate separately:
- exact event retrieval precision/recall;
- source attribution accuracy;
- temporal ordering accuracy;
- entity/relation resolution quality;
- semantic claim support;
- contradiction detection;
- reconstruction fidelity;
- false-memory rate;
- procedural applicability precision;
- held-out generalization;
- retrieval latency and resource use;
- summary coverage and omission rate;
- stale/retracted result suppression;
- privacy leakage and access-control violations.

No single aggregate memory-quality score may hide critical failures.

## 20. Integration contracts

- AL-050: immutable source/evidence lineage and correction/retraction.
- AL-073: canonical competency/skill identity and lifecycle.
- AL-107: uncertainty representation and updates.
- AL-113: canonical world-model facts and semantic state.
- AL-121: composition contracts and typed interfaces.
- AL-131: hypothesis lifecycle and promotion.
- AL-272-27/28: competency gaps and acquisition.
- AL-272-29/30/31: knowledge-to-algorithm compilation, verification and regression.
- AL-272-32/33: transfer and schema induction.
- AL-272-34/35: planning and metareasoning.
- AL-272-36: attention and working memory.
- AL-272-37/38/39: prediction, causality and experiment governance.
- AL-272-40/41/42/43: evidence synthesis, knowledge graph, inference and hypothesis generation.
- AL-272-49: information gain and retrieval/acquisition value.

AL-272-50 may orchestrate references and lifecycle transitions but cannot override canonical owner decisions.

## 21. Procedures

### AL272-50-01 — Memory intake classification
Classify incoming record by source, event, claim, procedure, context and media roles.

### AL272-50-02 — Immutable episodic trace creation
Create append-only event record with exact source and context references.

### AL272-50-03 — Event-time and ingestion-time separation
Record occurrence, observation, ingestion and processing times independently.

### AL272-50-04 — Temporal uncertainty representation
Preserve coarse, missing, conflicting and partially ordered time information.

### AL272-50-05 — Actor and task context binding
Bind events to task, actor, system revision and environment without speculative identity resolution.

### AL272-50-06 — Source-monitoring label assignment
Distinguish direct observation, user statement, source assertion, inference, hypothesis and reconstruction.

### AL272-50-07 — Episodic evidence integrity validation
Validate payload references, hashes, source identity and completeness status.

### AL272-50-08 — Multimodal trace reference management
Bind permitted text/image/audio/sensor payloads to extracted representations.

### AL272-50-09 — Event sequence reconstruction
Construct partial-order timelines with uncertainty and conflict preservation.

### AL272-50-10 — Episode similarity candidate retrieval
Retrieve related events without asserting identity or equivalence.

### AL272-50-11 — Semantic candidate extraction
Extract claims, entities, relations, conditions and temporal scope as proposals.

### AL272-50-12 — Semantic candidate provenance binding
Bind each candidate proposition to exact source spans and revisions.

### AL272-50-13 — Episode-set selection for consolidation
Select bounded and justified event sets, preserving inclusion/exclusion rationale.

### AL272-50-14 — Cross-episode structural alignment
Align entities, roles, relations and context with canonical identity safeguards.

### AL272-50-15 — Regularity and exception discovery
Identify repeated patterns and preserve counterexamples and context-specific exceptions.

### AL272-50-16 — Semantic abstraction candidate generation
Generate generalized knowledge candidates without canonical promotion.

### AL272-50-17 — Schema and concept candidate evaluation
Assess abstraction scope, support, conflicts, novelty claims and alternative explanations.

### AL272-50-18 — Semantic owner routing
Route candidate claims to AL-113/AL-272-41 or other canonical owners.

### AL272-50-19 — Procedural trace extraction
Identify candidate operations and dependencies in execution/demonstration traces.

### AL272-50-20 — Procedure formalization
Specify typed inputs/outputs, preconditions, postconditions, invariants and side effects.

### AL272-50-21 — Procedural applicability evaluation
Evaluate domain, version, context, resource and authority boundaries.

### AL272-50-22 — Procedural verification evidence binding
Bind independent reconstruction, counterexamples, tests and regression evidence.

### AL272-50-23 — Skill owner routing
Route procedure candidate to AL-073 and algorithm owners; no direct activation.

### AL272-50-24 — Working-context reference assembly
Build task-local context from canonical references under AL-272-36 constraints.

### AL272-50-25 — Working-context checkpointing
Persist resumable task checkpoints without treating them as canonical knowledge.

### AL272-50-26 — System-history projection
Build audit views over recorded system actions, approvals, outputs and errors.

### AL272-50-27 — Retrieval intent and target parsing
Determine whether retrieval seeks an event, fact, procedure, chronology, source or reconstruction.

### AL272-50-28 — Multi-index candidate retrieval
Combine lexical, temporal, relational, structured and semantic candidate generators.

### AL272-50-29 — Retrieval access and privacy filtering
Apply tenant, user, purpose, source and retention constraints before content exposure.

### AL272-50-30 — Retrieval source and status validation
Suppress or label stale, superseded, retracted, conflicted and unverified records.

### AL272-50-31 — Retrieval ranking and explanation
Rank candidates by explicit relevance dimensions and expose why each was retrieved.

### AL272-50-32 — Source-linked answer reconstruction
Compose answer from source records while preserving source-monitoring labels and uncertainty.

### AL272-50-33 — Contradiction and interference detection
Identify competing memories, similar episodes, alias collisions and context contamination.

### AL272-50-34 — Memory reactivation update proposal
Create linked revision candidates when retrieval exposes new information.

### AL272-50-35 — Consolidation transaction assembly
Create immutable transformation manifest over exact source snapshot and candidate output.

### AL272-50-36 — Consolidation review and approval routing
Route semantic, procedural and world-model candidates to canonical owners.

### AL272-50-37 — Summary and compression generation
Generate lossy or lossless navigation summaries with exact source coverage metadata.

### AL272-50-38 — Summary completeness and omission audit
Measure omissions against declared scope and validation criteria.

### AL272-50-39 — Freshness and temporal validity evaluation
Evaluate claim freshness by domain-specific validity rules rather than universal decay.

### AL272-50-40 — Retention, archive and deletion policy routing
Distinguish retrieval demotion, archival, expiry, legal deletion and user-requested deletion.

### AL272-50-41 — Memory quality and false-recollection evaluation
Measure retrieval attribution, reconstruction distortion and unsupported detail insertion.

### AL272-50-42 — Memory privacy and isolation audit
Test purpose limitation, tenant boundaries, sensitive-data handling and leakage.

### AL272-50-43 — Memory lifecycle and owner integrity audit
Validate canonical owner routing and prohibit duplicate stores.

### AL272-50-44 — Memory resource and storage policy
Bound indexes, caches, payload retention and retrieval budgets without deleting source-of-record data.

### AL272-50-45 — Governed memory synthesis
Produce an auditable memory view and explicit proposals for canonical updates.

## 22. Invariants

1. Event traces, semantic claims, procedures and reconstructions are distinct types.
2. Each memory object has stable identity.
3. Each mutable projection has explicit revision.
4. Source records retain immutable identity.
5. Original event payload is preserved where policy permits.
6. Payload absence is explicit.
7. Event time is distinct from ingestion time.
8. Observation time is distinct from event time.
9. Processing time is distinct from observation time.
10. Decision time is distinct from publication time.
11. Temporal precision is recorded.
12. Timezone is recorded where known.
13. Clock source is recorded where relevant.
14. Clock synchronization status is recorded.
15. Partial ordering is supported.
16. Unknown ordering is not fabricated.
17. Conflicting timestamps are preserved.
18. Recurring events are not collapsed without lineage.
19. Actor identity is not inferred from name similarity alone.
20. Task context is explicit.
21. Environment revision is recorded.
22. System revision is recorded.
23. Event type is explicit.
24. Source-monitoring label is mandatory.
25. Direct observation is distinct from inference.
26. User statement is distinct from external source assertion.
27. External source assertion is distinct from verified fact.
28. Measurement result is distinct from interpretation.
29. Model output is distinct from evidence.
30. Reconstruction is never labeled direct observation.
31. Summary is never labeled complete without validation.
32. Unknown origin remains unknown.
33. Missing source is not invented.
34. Source spans are preserved where available.
35. Original media and extracted features are distinct.
36. Derived text is not equivalent to raw media.
37. Hash integrity is checked where supported.
38. Corrupted payload is quarantined or marked.
39. Partial intake remains partial.
40. Plausible completion is not silently inserted.
41. Intake authority is checked.
42. Privacy classification is assigned.
43. Retention policy is assigned.
44. Tenant/user scope is explicit.
45. Cross-tenant retrieval is prohibited.
46. Event records are append-only under ordinary operation.
47. Corrections are linked amendments.
48. Amendments do not erase original record.
49. Retraction is explicit and versioned.
50. Supersession does not imply historical nonexistence.
51. Deletion follows authorized policy.
52. Deletion evidence is preserved where lawful and appropriate.
53. Semantic claim has explicit proposition.
54. Semantic claim has scope.
55. Semantic claim has context.
56. Semantic claim has temporal validity.
57. Semantic claim has epistemic status.
58. Semantic claim has evidence references.
59. Supporting evidence is distinct from contradicting evidence.
60. Derivation path is retained.
61. Uncertainty reference is retained.
62. Canonical owner is explicit.
63. Candidate claim is not canonical fact.
64. Hypothesis remains under AL-131 governance.
65. World-model fact remains under AL-113 governance.
66. Entity identity remains under canonical identity contracts.
67. Similar labels do not prove entity identity.
68. Repeated claims do not prove independent corroboration.
69. Repeated events do not prove universal regularity.
70. Source dependence is assessed.
71. Common upstream provenance is preserved.
72. Selection effects are considered.
73. Counterexamples are preserved.
74. Exceptions are preserved.
75. Context-specific patterns remain context-specific.
76. Semantic abstraction binds source episode set.
77. Inclusion rationale is recorded.
78. Exclusion rationale is recorded.
79. Transformation algorithm is versioned.
80. Normalization preserves semantics or is labeled lossy.
81. Semantic diff is produced.
82. Unresolved terms remain unresolved.
83. Negation is preserved.
84. Modality is preserved.
85. Quantifiers are preserved.
86. Temporal qualifiers are preserved.
87. Causal relation is not inferred from temporal sequence alone.
88. Correlation is not converted into causation.
89. Schema candidates are tested against exceptions.
90. Held-out episodes are used where feasible.
91. Alternative explanations remain available.
92. Frequency is not truth.
93. Familiarity is not truth.
94. Retrieval rank is not truth.
95. Fluency is not evidence.
96. Semantic memory uses canonical owner storage.
97. No duplicate semantic knowledge graph is created.
98. No duplicate entity registry is created.
99. No duplicate provenance store is created.
100. No duplicate uncertainty store is created.
101. Procedure is distinct from observed action sequence.
102. Procedure has stable identity and revision.
103. Procedure declares typed inputs.
104. Procedure declares typed outputs.
105. Preconditions are explicit.
106. Postconditions are explicit.
107. Invariants are explicit.
108. Side effects are explicit.
109. Resource requirements are explicit.
110. Termination behavior is explicit.
111. Failure modes are explicit.
112. Recovery behavior is explicit.
113. Applicability envelope is explicit.
114. Domain assumptions are explicit.
115. Version constraints are explicit.
116. Authority constraints are explicit.
117. Dependencies are explicit.
118. Verification evidence is bound.
119. Counterexamples are bound.
120. Regression tests are bound.
121. Successful execution alone does not prove generality.
122. Repeated success alone does not prove safety.
123. Implementation is distinct from specification.
124. Test execution is distinct from test definition.
125. Verification is distinct from approval.
126. Approval is distinct from runtime activation.
127. Skill registry remains AL-073.
128. Algorithm contract remains AL-121 and algorithm owners.
129. No skill is automatically promoted.
130. No runtime permission is automatically granted.
131. Working context is task-scoped.
132. Working context is bounded.
133. Working context has freshness metadata.
134. Working context preserves source references.
135. Working context eviction is not canonical deletion.
136. Working context checkpoint is not a fact.
137. Working context does not override canonical owner.
138. Attention allocation remains AL-272-36.
139. Interruption state is checkpointed where supported.
140. Resume validates checkpoint revision.
141. Stale checkpoint is not silently reused.
142. System-history view derives from event records.
143. System-history view is auditable.
144. System-history view does not imply subjective consciousness.
145. System actions are distinguished from user actions.
146. Tool requests are distinguished from tool results.
147. Proposed actions are distinguished from executed actions.
148. Approval records are linked to exact action revision.
149. Errors and failures remain in history.
150. Failed actions are not rewritten as successful.
151. Retrieval intent is explicit.
152. Retrieval target type is explicit.
153. Retrieval scope is explicit.
154. Retrieval access check precedes exposure.
155. Privacy filter precedes ranking/output.
156. Tenant boundary is enforced at every retrieval stage.
157. Candidate generation is distinct from identity resolution.
158. Similarity is not proof of identity.
159. Retrieval ranking criteria are declared.
160. Retrieval score is not confidence in truth.
161. Retrieval trace is recorded.
162. Source records are retrievable from derived outputs.
163. Stale records are labeled.
164. Superseded records are labeled.
165. Retracted records are labeled.
166. Conflicted records are labeled.
167. Unverified procedures are not presented as approved instructions.
168. Applicability is checked before procedural reuse.
169. Retrieval may return multiple competing records.
170. Incomparable records remain incomparable.
171. Missing evidence is reported.
172. Reconstruction is only generated when requested or required.
173. Reconstruction binds source set.
174. Reconstruction binds assumptions.
175. Reconstruction binds omitted sources.
176. Reconstruction binds temporal ordering.
177. Reconstruction binds uncertainty by component.
178. Reconstruction preserves gaps.
179. Reconstruction preserves contradictions.
180. Reconstruction preserves alternative timelines.
181. Inferred link is labeled.
182. Reconstructed content is not re-ingested as original evidence.
183. Source-monitoring label survives summarization.
184. Retrieval-induced update creates a new linked revision.
185. Previous recall output remains auditable where retained.
186. Retrieval does not silently rewrite source record.
187. New evidence does not erase prior context.
188. Reconsolidation analogy is not treated as proof of biological equivalence.
189. Memory update authority is explicit.
190. Consolidation candidate has stable identity.
191. Consolidation binds exact source snapshot.
192. Consolidation binds transformation version.
193. Consolidation binds output revision.
194. Consolidation records inclusion/exclusion.
195. Consolidation records exceptions.
196. Consolidation records counterexamples.
197. Consolidation records uncertainty.
198. Consolidation records semantic diff.
199. Consolidation records reviewer.
200. Consolidation records approval scope.
201. Consolidation destination owner is explicit.
202. Consolidation does not delete source events.
203. Consolidation is not an implicit canonical write.
204. Consolidation state is explicit.
205. Conflicted candidate is not silently approved.
206. Insufficient evidence remains NEEDS_MORE_EVIDENCE.
207. Rejected candidate retains rejection rationale.
208. Superseded candidate retains lineage.
209. Retraction propagates to dependent projections.
210. Source correction triggers dependent view review.
211. Candidate promotion requires canonical owner approval.
212. Approval is revision-bound.
213. Approval expires or is invalidated when material assumptions change.
214. No background process bypasses review.
215. Summaries are derived objects.
216. Summary binds source IDs.
217. Summary binds source revisions.
218. Summary scope is explicit.
219. Omitted categories are declared.
220. Summary transformation is versioned.
221. Summary uncertainty is preserved.
222. Summary refresh time is recorded.
223. Lossy compression is labeled.
224. Compression ratio is not quality.
225. Summary completeness has explicit criterion.
226. Summary omissions are tested.
227. Summary cannot replace source record.
228. Index is rebuildable from canonical source where feasible.
229. Cache expiration is distinct from forgetting.
230. Retrieval demotion is distinct from deletion.
231. Working-memory eviction is distinct from archival.
232. Archival is distinct from deletion.
233. Semantic supersession is distinct from source retraction.
234. Source retraction is distinct from legal deletion.
235. Retention expiry is policy-bound.
236. User deletion requests follow applicable controls.
237. Legal retention obligations are checked.
238. No arbitrary decay reduces truth confidence.
239. Freshness is domain-specific.
240. Historical fact remains historically true after becoming outdated.
241. Time-sensitive claim may become stale without becoming false historically.
242. Current validity is distinct from historical validity.
243. Similar episodes are checked for context differences.
244. Entity alias collision is detected.
245. Version mismatch is detected.
246. Schema contamination is considered.
247. Context contamination is prevented.
248. Conflicts are preserved.
249. Conflict resolution is owner-governed.
250. No silent overwrite of competing memories.
251. Privacy purpose is explicit.
252. Data minimization is applied.
253. Sensitive personal data is protected.
254. Credentials and secrets are not stored in ordinary memory.
255. Raw media retention is not indefinite by default.
256. External disclosure requires authority.
257. Tenant isolation is tested.
258. Cross-context leakage is tested.
259. Access logs are retained as policy permits.
260. Memory export respects access scope.
261. Memory metrics are multidimensional.
262. Retrieval precision is measured.
263. Retrieval recall is measured.
264. Source attribution accuracy is measured.
265. Temporal ordering accuracy is measured.
266. Reconstruction fidelity is measured.
267. False-memory rate is measured.
268. Contradiction detection is measured.
269. Procedure applicability precision is measured.
270. Held-out generalization is measured.
271. Stale/retracted suppression is measured.
272. Summary omission rate is measured.
273. Privacy leakage is measured.
274. Resource usage is measured.
275. No aggregate score hides critical failure.
276. Metrics bind dataset and benchmark version.
277. Evaluation data leakage is audited.
278. Human review criteria are explicit where required.
279. No consciousness claim is inferred from memory capability.
280. No human-like autobiographical experience is claimed.
281. Neural analogy is labeled as analogy.
282. Biological memory findings are not assumed universal.
283. Memory architecture remains deterministic/auditable where specified.
284. Non-deterministic extraction is labeled and reproducible where possible.
285. Randomness is seed-bound where feasible.
286. Every derived object retains lineage.
287. Every canonical mutation follows its owner.
288. AL-050 remains provenance owner.
289. AL-107 remains uncertainty owner.
290. AL-113 remains world-model owner.
291. AL-131 remains hypothesis lifecycle owner.
292. AL-073 remains skill registry owner.
293. AL-272-36 remains working-memory/attention owner.
294. AL-272-49 remains information acquisition owner.
295. No duplicate memory registry is created.
296. No parallel canonical knowledge store is created.
297. No autonomous algorithm modification occurs.
298. No autonomous skill activation occurs.
299. No external data access bypasses authority.
300. No production deployment is implied.
301. Implementation status is explicit.
302. Fixture status is explicit.
303. Test status is explicit.
304. CI status is explicit.
305. Unimplemented functionality is not represented as operational.
306. Partial results remain partial.
307. Error states are preserved.
308. Unknown states are preserved.
309. Incomplete history is not described as complete.
310. All memory transformations are auditable.
311. All retrieval outputs preserve source-monitoring labels.
312. All consolidation decisions are reviewable.
313. All deletion actions follow applicable policy.
314. All memory classes declare lifecycle.
315. All cross-owner transitions are typed.
316. All owner-routing decisions are versioned.
317. All approvals bind exact object revisions.
318. All derived summaries preserve source links.
319. All reconstructions remain distinguishable from original traces.
320. All memory state is scoped to the authorized user/tenant.
321. All system-history claims are supported by event records.
322. No action is claimed executed without a result record.
323. No result is claimed verified without verification evidence.
324. No procedure is claimed safe solely from successful replay.
325. No semantic claim is promoted solely from repetition.
326. No source independence is inferred from separate storage.
327. No retrieval score is treated as epistemic certainty.
328. No memory age alone establishes falsity.
329. No memory frequency alone establishes importance.
330. No memory compression silently removes exceptions.
331. No consolidation process silently removes contradictions.
332. No reconstruction silently fills missing events.
333. No new memory system bypasses existing canonical ownership.
334. No user scope expansion is inferred from context.
335. Human approval is required for governed high-impact promotion.
336. Human approval is required for irreversible retention/deletion changes where policy mandates.
337. Resource budgets are explicit.
338. Storage budgets are explicit.
339. Retrieval latency is measured.
340. Memory index rebuild procedure is documented.
341. Disaster recovery and backup policy remain external infrastructure responsibilities.
342. Integrity verification is repeatable.
343. Source availability loss is reported.
344. Missing source payload does not fabricate content.
345. Memory export includes provenance and revisions where authorized.
346. Import validates schema and lineage.
347. Imported memory is not automatically trusted.
348. Imported memory remains quarantined until validation.
349. Reproducibility manifests are versioned.
350. CI is not invoked without explicit user request.

## 23. Acceptance criteria

- Episodic traces, semantic claims, procedural records and reconstructions are distinct typed objects.
- Every derived object preserves source lineage and revision.
- Event time, ingestion time and temporal uncertainty are distinct.
- Retrieval exposes source-monitoring labels and uncertainty.
- Semantic and procedural consolidation produces proposals, not automatic canonical mutations.
- Contradictions, exceptions, negative evidence and missing data survive abstraction.
- Working-memory eviction never deletes canonical records.
- Summaries remain linked to source records and disclose omissions.
- Retention, archival, supersession, retraction and deletion remain distinct.
- Privacy and tenant isolation are enforced at every retrieval boundary.
- No biological-equivalence or consciousness claim is made.
- No implementation, tests or runtime behavior is claimed before execution.

## 24. Open implementation questions

1. Which existing SQL tables and records already implement AL-050 event/evidence lineage and AL-113 semantic knowledge?
2. Which current structures can represent event time, ingestion time, validity interval and partial ordering without schema duplication?
3. Which records represent approved AL-073 skills and algorithm revisions?
4. Which retrieval indexes already exist, and can they be rebuilt from canonical data?
5. How should working-context references integrate with AL-272-36 checkpoints?
6. Which source-monitoring labels already exist in knowledge ingestion and chat history?
7. How are corrections, retractions and deletion obligations propagated to derived summaries and indexes?
8. What exact privacy/tenant boundary is enforced by current SQL and application layers?
9. Which existing history records can support system-history projection without copying event payloads?
10. Which first vertical slice should be implemented: immutable episodic intake, provenance-aware retrieval, or semantic consolidation candidate review?
11. How should event sequence uncertainty be represented in current schema?
12. How can summary coverage be tested without retaining redundant copies of all source text?
13. Which procedural execution traces are available for building a safe, deterministic test fixture?
14. How will retrieval-source attribution be evaluated against gold-standard annotated cases?
15. What backup, restore and retention guarantees are provided by infrastructure?

Inspect repository schema, PHP services and existing memory/knowledge code before proposing migrations. Prefer references and projections over duplicate payload storage. This specification authorizes no autonomous memory promotion, deletion, external access, skill activation or deployment.

## 25. References

- Spens & Burgess (2024), *A generative model of memory construction and consolidation*. https://doi.org/10.1038/s41562-023-01799-z
- O'Reilly et al. (2014), *Complementary learning systems*. https://doi.org/10.1111/j.1551-6709.2011.01214.x
- *Organizing memories for generalization in complementary learning systems* (2023). https://doi.org/10.1038/s41593-023-01382-9
- Della-Maggiore (2024), *The human hippocampus beyond episodic memory*. https://doi.org/10.1038/s41583-024-00798-x
- Roediger & Abel (2022), *The double-edged sword of memory retrieval*. https://doi.org/10.1038/s44159-022-00115-2
- Fivush & Grysman (2023), *Accuracy and reconstruction in autobiographical memory*. https://doi.org/10.1002/wcs.1620
- Schacter & Thakral (2024), *Constructive Memory and Conscious Experience*. https://doi.org/10.1162/jocn_a_02201
- Guskjolen & Cembrowski (2023), *Engram neurons: Encoding, consolidation, retrieval, and forgetting of memory*. https://doi.org/10.1038/s41380-023-02137-5
- *Sleep's contribution to memory formation* (2024). https://doi.org/10.1152/physrev.00054.2024
- *Memory persistence: from fundamental mechanisms to translational opportunities* (2024). https://doi.org/10.1038/s41398-024-02808-z

The cited research motivates a functional architecture; it does not validate this implementation or justify copying biological mechanisms without independent engineering evidence.
