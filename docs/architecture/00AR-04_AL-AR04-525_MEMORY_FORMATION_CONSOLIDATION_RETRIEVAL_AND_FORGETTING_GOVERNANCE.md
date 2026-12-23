# AL-AR04-525 — Memory Formation, Consolidation, Retrieval and Forgetting Governance

**Identifier:** AL-AR04-525 · **Version:** 1.0 · **Date:** 2026-12-23  
**Maturity:** L1 — research-informed documentary architecture; no implementation or empirical validation is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Dependency:** AL-AR04-524 (PR #290, Draft, unmerged); upstream AL-523, AL-522, AL-521.  
**Architectural placement:** memory functions of the single unified mind, integrated with canonical world knowledge, temporal history, evidence provenance, skills and epistemic state.

## 1. Purpose

AL-525 defines how the unified mind encodes experiences and information, preserves episodic traces, consolidates reusable semantic and procedural knowledge, retrieves memories in response to cues and goals, reconstructs context, evaluates memory quality, updates representations after retrieval, and governs archival, decay and forgetting.

It must answer:
- What happened, what was observed, what was said, what was inferred, what was imagined, and what was learned?
- Which parts of an experience are worth encoding, at what granularity, and why?
- How can a memory retain its original context, temporal order, participants, objects, goals, actions and outcomes?
- How do repeated episodes support a general concept, rule, relation, skill or causal hypothesis without erasing their differences?
- How can the mind retrieve a useful memory from partial semantic, temporal, spatial, perceptual, causal or task cues?
- How does it distinguish faithful retrieval from reconstruction, completion, inference and confabulation?
- How can retrieval update a memory without silently rewriting the original record?
- Which information should remain immediately accessible, be consolidated, be archived, expire or be forgotten under explicit governance?
- How can the mind detect stale, contradicted, source-deficient, distorted or misattributed memories?
- How can a memory support future reasoning while preserving uncertainty and the exact boundary of what was known at the time?

**Central principle:** memory is a governed, provenance-preserving process of encoding, retaining, linking, consolidating, retrieving, reconstructing, updating and selectively making information less accessible. It is not a transcript dump, vector database, second world model, or unquestionable record of truth.

## 2. Scope and ownership

AL-525 owns memory lifecycle semantics: encoding eligibility, memory trace structure, episodic context binding, consolidation proposals, abstraction lineage, retrieval orchestration, reconstruction labels, retrieval competition, reconsolidation/versioning, access/retention/forgetting governance, and memory-quality evaluation.

It does not own truth qualification, canonical world facts, event time semantics, scientific hypothesis lifecycle, causal identification, skill execution, or user consent policy.

| Owner | Authority retained | AL-525 interface |
|---|---|---|
| AL-113 | Canonical world state and entities | Memory representations link to canonical entities/facts; no duplicate factual universe |
| AL-512 | Reality correspondence and claim qualification | Qualifies remembered assertions and observations |
| AL-520 | Evidence synthesis and source dependence | Retains evidential support, lineage and independence |
| AL-521 | Contradiction episodes and contextual reconciliation | Receives conflicting memory claims and versions |
| AL-522 | Causal models and intervention semantics | Supplies causal structures used to organize experience; memories do not establish causality alone |
| AL-523 | Dynamic state, event and temporal semantics | Supplies temporal event/state references; AL-525 preserves time distinctions |
| AL-524 | Attention and information acquisition | Selects what to attend to and acquire; AL-525 governs what is encoded and retained |
| AL-519 | Hypothesis lifecycle and scientific tests | Receives candidate regularities and research questions; consolidation does not prove a hypothesis |
| AL-041 / AL-435 | Interpretation and epistemic state | Receives memory quality, uncertainty, source and retrieval-confidence signals |
| AL-477 | Scientific/mechanistic validity | Reviews abstractions that purport to describe mechanisms |
| AL-436 / AL-209 | Semantic and representational correspondence | Supports stable concept, symbol, unit and entity mapping |
| AL-437 | Abstraction and generalization | Reviews generalization boundaries and transfer limitations |
| AL-514 | Contextual significance | Supplies task-dependent importance and context |
| AL-518 | Transfer and counterfactual assessment | Receives memories used for transfer or counterfactual reasoning |
| AL-144 | Execution provenance | Records authorized external actions; remembered intention is not execution proof |
| AL-524 / domain owners / user | Acquisition permissions, privacy and consent | Enforce allowed memory capture, retention and deletion scope |

The unified mind has one shared memory fabric linked to the world model, not separate private truth stores per skill. Specialized memory views may exist for episodic, semantic, procedural and prospective functions, but they must share identity, provenance, access policy, temporal context and lifecycle governance.

## 3. Memory taxonomy and representational distinctions

The following are functional distinctions, not claims that a software architecture reproduces biological neural structures.

1. **Sensory/input trace:** short-lived representation of incoming signals and their source, modality, sampling and quality. It may be discarded after processing unless task, policy or event significance requires retention.
2. **Working context:** currently active information maintained for ongoing reasoning, including temporary bindings, goals, constraints and partial results. It is not long-term memory and must not be confused with durable knowledge.
3. **Episodic memory:** a particular bounded experience or event sequence with temporal, situational and participant context. It records what was experienced/observed/reported and the source of each component.
4. **Semantic memory:** concepts, definitions, facts, relations, categories and generalizations that are reusable across episodes. Each claim retains support, scope, revision and provenance; semantic memory links into the shared world model.
5. **Procedural memory:** reusable know-how, action sequences, algorithms, policies and skills. A stored procedure is not proof that it is safe, executable or currently valid.
6. **Prospective memory:** retained intentions, future commitments, reminders, conditions and trigger rules. An intention is not evidence that an action was performed.
7. **Spatial/relational memory:** representations of places, layouts, routes, object relations and topology linked to canonical entities and coordinate frames.
8. **Affective/value-tagged memory:** optional task-relevant valence, preference or consequence metadata when lawfully supplied and necessary. It must not infer sensitive traits or convert emotional salience into truth.
9. **Autobiographical/self-history memory:** revisioned records about the system's own prior interactions, decisions, capabilities, limitations and actions, with exact execution provenance and time scope.

These categories can overlap. One episode can support multiple semantic claims, a procedural skill and a prospective reminder. Each derived representation must link back to its source episodes and supporting evidence.

## 4. Core memory objects

### 4.1 Memory Trace Record (MTR)

An immutable-origin record of a retained experience/information item:
- stable memory identity and version;
- memory class and content type;
- source identity and source modality;
- event time, observation time, ingestion time, recording time and time uncertainty;
- context: task, goal, location/coordinate frame, participants, objects, process and surrounding events;
- content payload or protected content reference;
- encoding method and transformation lineage;
- direct observation / user report / external claim / inference / simulation / imagination / generated output label;
- confidence in capture fidelity, distinct from confidence in the proposition's truth;
- access, sensitivity, consent and retention policy;
- links to canonical entities, evidence, episodes, claims and related memories;
- version, integrity hash where applicable, and audit history.

An MTR preserves the original representation or a verifiable reference to it. Later abstractions and reconstructions never replace the original trace.

### 4.2 Episode Record (ER)

A bounded event representation:
- episode identity and segmentation rationale;
- start/end time or interval, time zone and uncertainty;
- participants, objects, places, processes and state transitions;
- goal, expectation, action, observation and outcome components;
- causal interpretation explicitly marked as interpretation, not raw event;
- temporal order and partial-order relations;
- source coverage and missing segments;
- episode boundary confidence;
- links to original traces and external evidence.

Episode segmentation is revisable only through versioned proposals. Adjacent events may be linked without falsely merging them into one event.

### 4.3 Semantic Memory Claim (SMC)

A reusable knowledge representation:
- proposition/concept/relation;
- definition, scope, units, context and validity interval;
- supporting and contradicting episodes/evidence;
- derivation and abstraction method;
- confidence and uncertainty dimensions;
- known exceptions, counterexamples and open questions;
- source and revision lineage;
- canonical world-model identity;
- status: candidate, qualified, contested, superseded, archived.

A semantic claim is not made true by repetition, retrieval frequency or consolidation.

### 4.4 Procedural Memory Record (PMR)

A reusable skill or algorithm:
- intended outcome and preconditions;
- inputs, outputs, state transitions and control flow;
- steps, branches, invariants, failure handling and termination;
- demonstrated contexts and limitations;
- provenance and evidence of performance;
- safety constraints, permissions and required supervision;
- version, validation status and rollback;
- relationship to skills/repositories and implementation.

Procedural recall may suggest a method; execution must pass current validation and authorization.

### 4.5 Retrieval and reconstruction records

**Memory Retrieval Record (MRR):** query/cue, active goal, context, candidate memories, ranking explanation, access checks, source quality, conflicts, retrieved components, rejected candidates and result.

**Memory Reconstruction Record (MRcR):** which components were directly retrieved, which were inferred from semantic knowledge, which were supplied by schema/default expectation, which were newly generated, and which remain unknown. Reconstruction is never silently labeled as exact recall.

### 4.6 Consolidation and update records

**Consolidation Proposal Record (CPR):** candidate abstraction, contributing episodes, commonalities, differences, scope, confidence, counterexamples, dependence, proposed semantic/procedural target, review status and rollback link.

**Memory Update / Reconsolidation Record (MUR):** cue/retrieval context, original version, prediction error or new evidence, proposed correction, added/removed/changed components, source, reviewer, new version and preserved prior state.

**Retention/Disposition Record (RDR):** reason, authority, scope, time, retention rule, archive tier, deletion/forgetting method, tombstone/reference status, affected derived representations and audit.

## 5. Encoding: deciding what becomes memory

Encoding is selective and context-sensitive. Candidate inputs arrive from perception, active acquisition, conversation, tool execution, reasoning, simulation and approved external systems.

The encoding controller evaluates:
- relevance to current and future goals;
- novelty relative to existing memories;
- consequence and future cost of forgetting;
- recurrence and cross-context support;
- causal or temporal significance, without assuming causality;
- user/domain instruction and consent;
- provenance and capture fidelity;
- uncertainty, ambiguity and contradiction;
- storage, indexing and retrieval cost;
- privacy, security, legal and retention limits.

Encoding priority does not alter truth status. A low-confidence claim may be retained precisely because it is important to investigate, but its uncertainty must remain explicit.

### 5.1 Preserve distinctions at capture

Every encoded component MUST be labeled as one of:
- directly observed by a specified sensor/system;
- explicitly reported by a person or source;
- quoted or extracted from a document;
- inferred by a named reasoning procedure;
- hypothesized;
- simulated;
- imagined or generated;
- reconstructed during retrieval.

Mixed-origin episodes must label components individually. A user statement is remembered as a statement made by the user, not automatically as a verified fact about the world. A model-generated answer is remembered as a generated answer, not as external evidence.

### 5.2 Event segmentation and context binding

The system proposes episode boundaries using changes in goals, actors, location, process state, causal/temporal structure and task phases. Boundaries carry confidence and can remain uncertain. The system MUST preserve chronology and context, including intervals and partial ordering where exact order is unknown.

A memory detached from its context may be misleading. Context is not optional decoration; it is part of the representation and retrieval key.

## 6. Consolidation: from episodes to reusable knowledge

Consolidation creates more stable, compact and reusable representations from one or more traces. It can:
- link repeated episodes;
- identify recurring entities, relations, sequences and patterns;
- propose concepts, categories and schemas;
- extract candidate rules and procedural sequences;
- identify exceptions, context dependence and regime changes;
- update retrieval indexes and semantic links;
- propose new skills or questions for review.

Consolidation MUST NOT:
- replace source episodes with a summary;
- turn correlation or temporal co-occurrence into causation;
- treat repeated dependent sources as independent confirmation;
- erase contradictory examples;
- generalize beyond demonstrated scope;
- convert a simulation into a real experience;
- make a candidate rule canonical without existing qualification;
- rewrite what the system knew at a historical time.

### 6.1 Preserve instance and abstraction

For every abstraction, preserve:
- contributing episodes and source traces;
- inclusion/exclusion criteria;
- common and differing features;
- context and population/domain scope;
- exceptions, counterexamples and contradictory evidence;
- confidence in abstraction and evidence quality;
- transformations and model/policy version;
- review and rollback history.

A summary is a navigational representation, not a replacement for the underlying episodes. A semantic rule may be useful while still provisional.

### 6.2 Consolidation scheduling

Consolidation can be triggered by task completion, repeated experience, idle/budgeted maintenance, contradiction, retrieval failure, model prediction error or explicit user request. It must be bounded by resource budgets and must not block urgent reasoning. Rehearsal/repetition alone is not a universal strategy; repeated retrieval can also strengthen errors or create interference.

## 7. Retrieval: cue-driven, goal-directed and explainable

Retrieval may be triggered by:
- semantic cue or concept;
- partial phrase, symbol, code or document;
- entity, person, object or place;
- time, event order or interval;
- sensory/perceptual feature;
- task, goal, intended action or expected outcome;
- causal/mechanistic relation;
- spatial/topological relation;
- similarity to a current problem;
- explicit request to recall a previous decision or artifact.

A retrieval process:
1. establish query intent and active context;
2. resolve canonical identities and terms;
3. check access and retention permissions;
4. generate candidate cues and memory associations;
5. retrieve candidate traces and linked abstractions;
6. score candidates using relevance, context, time, source, fidelity, scope and conflict;
7. inspect competing and contradictory memories;
8. separate direct trace content from semantic completion and inference;
9. construct an answer or episode reconstruction with uncertainty labels;
10. expose provenance and links for verification;
11. record retrieval success/failure and possible interference;
12. return useful information to the shared reasoning context.

Similarity is a candidate-generation signal, not proof of identity. Semantic closeness must not merge two different people, events, versions, devices or projects. Temporal and contextual mismatch can outweigh lexical similarity.

### 7.1 Retrieval competition and interference

The system must identify competing memories with overlapping cues. It must not silently select the most recent, most repeated, most fluent or highest-similarity candidate. It should compare source quality, context match, task relevance, time and provenance. If ambiguity remains material, present alternatives or ask one clarification.

### 7.2 Recollection versus familiarity

Where supported by evidence, distinguish:
- recollection of contextual details and source trace;
- familiarity or semantic match without episode detail;
- inference based on general knowledge;
- reconstruction using a schema;
- uncertainty or retrieval failure.

The system must not invent a subjective feeling of remembering. It reports operational evidence about which trace and context were retrieved.

## 8. Reconstruction and false-memory containment

Episodic recall is often reconstructive, not a byte-for-byte replay. A system may combine trace fragments with semantic knowledge, schemas, expectations and current task context. This is useful for scenario understanding but creates risk of false details.

Each reconstruction MUST label:
- directly retrieved trace components;
- semantic knowledge used to fill gaps;
- inferred links or sequence;
- assumed defaults;
- conflicting candidate details;
- missing/unknown components;
- confidence by component, not only one global score.

The reconstruction process MUST NOT write generated components back into the original episode. If a new source later clarifies the episode, create a versioned update with provenance and retain the prior version. Never convert "not found" into "did not happen."

### 8.1 Historical as-of knowledge

The system must answer "what was known then?" using the evidence cutoff and memory revisions that existed at that time. A later discovery may correct present knowledge but cannot retroactively be attributed to an earlier state of knowledge. AL-523 temporal semantics and AL-512 provenance govern these queries.

## 9. Retrieval-induced updating and reconsolidation

Retrieval may reveal mismatch, missing context or new evidence. It can propose an update, but must not silently overwrite the original trace.

The update cycle:
1. identify exact memory version retrieved;
2. record retrieval cue and reconstruction;
3. detect mismatch, prediction error, contradiction or new evidence;
4. identify the source of the new information;
5. qualify the new evidence through existing owners;
6. propose component-level correction or enrichment;
7. compare prior and proposed versions;
8. preserve the prior trace and derivation;
9. approve under the relevant authority and sensitivity policy;
10. publish a new revision and update links/indexes;
11. evaluate downstream abstractions potentially affected;
12. retain rollback and historical as-of views.

Retrieval-induced change is not proof that a memory is inaccurate. Nor does a new report automatically supersede an earlier observation. Conflicts route to AL-521; qualification routes to AL-512; evidence synthesis to AL-520.

## 10. Forgetting, decay, archival and deletion governance

Forgetting is not one operation. The architecture distinguishes:
- **retrieval decay:** reduced priority/accessibility due to context or policy, not deletion;
- **index pruning:** removal of redundant retrieval pointers while preserving source records;
- **archival:** movement to lower-cost storage with explicit retrieval conditions;
- **supersession:** a newer qualified representation becomes preferred while prior versions remain traceable;
- **deactivation:** a procedure or memory is no longer recommended for current use;
- **retention expiry:** a policy-defined end of retention;
- **deletion:** authorized removal of content and applicable derived copies under policy;
- **epistemic rejection:** a claim is refuted or unsupported, but its historical record may remain relevant.

A confidence score MUST NOT automatically decay merely because a memory is old or rarely retrieved. Temporal validity and source reliability are evaluated by their own owners. A procedural skill may become stale due to version changes; an old historical fact does not become false merely due to age.

### 10.1 Forgetting decision

Disposition decisions consider:
- legal/contractual retention and deletion obligations;
- explicit user/domain request and consent;
- sensitivity and purpose limitation;
- future task value and cost of accidental loss;
- source quality and evidential/historical value;
- duplication and recoverability;
- dependency of derived memories and skills;
- storage cost and retrieval burden;
- safety-critical and audit requirements.

Hard legal/privacy/deletion constraints override convenience or estimated future value. Where full deletion is required, remove applicable content and derived copies according to the governing policy; retain only a lawful minimal tombstone if permitted. Do not retain prohibited personal content merely to preserve provenance.

### 10.2 Forgetting must be reversible only when permitted

Archival and deactivation may be reversible. Deletion may be irreversible. The system must not promise restoration after deletion. The retention policy identifies which dispositions can be reversed and by whom.

## 11. Memory quality, confidence and uncertainty

Memory quality is multi-dimensional:
- capture fidelity;
- source reliability;
- context completeness;
- temporal precision;
- semantic resolution;
- provenance completeness;
- evidence support;
- reconstruction dependence;
- contradiction status;
- scope and applicability;
- freshness where validity changes over time;
- retrieval accessibility.

These dimensions MUST NOT be collapsed into one universal "memory confidence." A well-preserved record can faithfully capture a false statement. A true proposition can have poor provenance. A useful reconstruction can contain uncertain details.

Memory retrieval scores rank candidate relevance; they do not measure truth. Frequency and fluency are not evidence. Memory quality updates require traceable evidence and owner review.

## 12. Worked example: learning a CNC fault diagnosis

During several machine-service episodes, IThink observes that a spindle vibration pattern sometimes appears after tool changes. Each episode preserves machine identity, tool, load, sampling rate, calibration, operator report, timestamps, raw sensor reference and diagnostic result. The system does not immediately store "tool change causes vibration."

Consolidation finds a recurring association, but preserves episodes where vibration occurred without tool change and tool changes occurred without vibration. It creates a candidate semantic pattern with scope and uncertainty and routes causal investigation to AL-519/522. Later, an approved test identifies a loose fixture as a confounder in some episodes. The new evidence updates the candidate abstraction, not the original observations. Retrieval for a similar fault returns the closest episodes, displays differences in machine, tool, load and calibration, and distinguishes direct observations from inferred explanation. An obsolete diagnostic procedure is deactivated after a reviewed version update; its history remains available for audit. If a data-retention rule requires deletion of raw operator-identifying content, the system applies the policy to relevant derived records as well.

## 13. Acceptance criteria

A memory trace is admissible only when its origin, time semantics, content class, context, access policy and provenance are explicit.

An episode is admissible only when boundaries, participants, events, missing segments and temporal uncertainty are represented.

A semantic abstraction is admissible only when its contributing instances, scope, differences, counterexamples and derivation are traceable.

A procedural memory is admissible only when preconditions, steps, outputs, limitations, validation and safety constraints are recorded.

A retrieval result is admissible only when candidate selection, context match, competing memories and provenance are inspectable.

A reconstruction is admissible only when retrieved, inferred, schema-filled and unknown components are distinguished.

A memory update is admissible only when prior versions remain preserved unless deletion policy requires removal, new evidence is qualified, and changes are versioned.

A forgetting/disposition operation is admissible only when its authority, scope, rationale, reversibility, affected derivatives and audit are recorded.

## 14. Explicit non-goals

AL-525 is not a duplicate world model, unrestricted transcript archive, vector-search-only memory, universal confidence score, automatic truth adjudicator, biological hippocampus simulation claim, unrestricted user profiler, autonomous self-modifying skill engine, or guarantee that retrieval is accurate. It does not own canonical facts, scientific proof, causal inference, experiment execution, external action authorization or privacy law interpretation.

## 15. Operational procedures

**AL525.01 — Register candidate memory.** Capture candidate content, origin, modality, goal/context, time semantics, sensitivity and retention constraints.

**AL525.02 — Classify memory function.** Assign sensory, working, episodic, semantic, procedural, prospective, spatial/relational or autobiographical roles without assuming exclusivity.

**AL525.03 — Resolve source and capture provenance.** Record sensor/source/person/document/tool, acquisition method, transformation chain and capture fidelity.

**AL525.04 — Separate observation from assertion.** Label direct observation, user report, quotation, inference, hypothesis, simulation, imagination and generated content.

**AL525.05 — Bind temporal context.** Record event, observation, ingestion, recording and revision times with uncertainty and partial ordering.

**AL525.06 — Bind episode context.** Link goals, tasks, participants, entities, place/frame, process, state, actions, outcomes and neighboring events.

**AL525.07 — Propose episode boundaries.** Segment event stream using goal, actor, process, location and temporal transitions; retain boundary uncertainty.

**AL525.08 — Evaluate encoding eligibility.** Assess relevance, novelty, consequence, recurrence, future forgetting cost, provenance, consent and resource budget.

**AL525.09 — Apply sensitivity and retention policy.** Enforce purpose limitation, access scope, consent, expiry and lawful retention before durable encoding.

**AL525.10 — Create immutable-origin trace.** Preserve original content or verifiable reference, identity, version, provenance, integrity and access metadata.

**AL525.11 — Link trace to canonical world model.** Reference canonical entities, facts and events without creating duplicate authoritative records.

**AL525.12 — Detect duplicate and overlapping memories.** Identify same-source duplicates and partial overlap while preserving genuinely distinct episodes.

**AL525.13 — Register working-context state.** Maintain temporary reasoning context with bounded lifetime and explicit promotion/expiration policy.

**AL525.14 — Construct episodic representation.** Build a contextual event trace with temporal order, participants, objects, actions, observations and outcomes.

**AL525.15 — Propose semantic abstraction.** Derive candidate concepts, categories, facts, relations or rules from linked episodes and qualified evidence.

**AL525.16 — Compare episode commonalities and differences.** Identify invariant, variable, exceptional and context-dependent features before generalization.

**AL525.17 — Preserve counterexamples and scope.** Attach exceptions, contradictory cases, population/domain limits and known unknowns to every abstraction.

**AL525.18 — Propose procedural memory.** Extract candidate algorithm/skill with preconditions, inputs, outputs, steps, branches, invariants, failures and safety limits.

**AL525.19 — Review prospective intention.** Record future commitment, trigger, deadline, owner, completion condition and cancellation semantics.

**AL525.20 — Schedule consolidation.** Trigger bounded consolidation by task completion, repeated experience, idle maintenance, contradiction or explicit request.

**AL525.21 — Generate consolidation lineage.** Record contributing traces, transformations, abstraction model, policy version, reviewers and rollback.

**AL525.22 — Qualify consolidated claims.** Route factual claims through AL-512, evidence through AL-520 and contradictions through AL-521 before canonical promotion.

**AL525.23 — Generate retrieval cues.** Derive semantic, temporal, entity, spatial, perceptual, task, causal and procedural candidate cues.

**AL525.24 — Resolve retrieval query context.** Determine user intent, active task, time scope, canonical entities, access and relevant constraints.

**AL525.25 — Generate candidate memories.** Retrieve trace and abstraction candidates through multiple indexes without treating similarity as identity.

**AL525.26 — Rank retrieval candidates.** Compare task relevance, context match, time, source quality, capture fidelity, scope and contradiction.

**AL525.27 — Resolve retrieval competition.** Expose overlapping candidates and prevent recency, frequency, fluency or similarity from deciding alone.

**AL525.28 — Construct memory response.** Return direct trace content with source, time, confidence dimensions, gaps and competing candidates.

**AL525.29 — Label reconstructed components.** Separate directly retrieved, semantically completed, inferred, assumed, generated and unknown components.

**AL525.30 — Preserve historical as-of state.** Reconstruct what was known at a past cutoff using then-existing versions and evidence, not later knowledge.

**AL525.31 — Detect retrieval mismatch.** Compare recalled content with new qualified evidence, current context, expected relations and other memory versions.

**AL525.32 — Propose reconsolidation revision.** Create component-level change proposal with source, old/new versions, reviewer, affected derivatives and rollback.

**AL525.33 — Evaluate memory quality.** Assess fidelity, provenance, context, time, semantic resolution, support, reconstruction dependence and applicability.

**AL525.34 — Apply archive/deactivation policy.** Move eligible records to archive or deactivate obsolete skills with explicit retrieval and rollback rules.

**AL525.35 — Apply forgetting/deletion policy.** Distinguish accessibility decay, index pruning, archival, supersession, expiry and authorized deletion of derivatives.

**AL525.36 — Audit memory lifecycle.** Report encoding, consolidation, retrieval, reconstruction, updates, disposition, access and unresolved uncertainty.

## 16. Maturity and verification boundary

AL-525 is an L1 documentary architecture specification. Invariants and scenarios are proposed assurance obligations, not runtime evidence. No memory engine, vector database, SQL schema/migration, embedding pipeline, automated consolidation, deletion service, runtime integration, autonomous skill mutation, CI or GitHub Actions validation is claimed or introduced.


## AL-526 interface — goals, plans and prospective memory

AL-526 owns current goal formation, qualification, prioritization, hierarchical decomposition, plan selection and executive monitoring. AL-525 retains memory lifecycle and prospective-intention records. Goal/plan revisions, interruption checkpoints, execution episodes and verified lessons are sent to AL-525 with provenance. Remembered intention is not authorization or execution evidence; retrieved prior plans must be revalidated against current state, constraints and permissions.


## AL-526 interface — goals, plans and prospective memory

AL-526 owns current goal formation, qualification, prioritization, hierarchical decomposition, plan selection and executive monitoring. AL-525 retains memory lifecycle and prospective-intention records. Goal/plan revisions, interruption checkpoints, execution episodes and verified lessons are sent to AL-525 with provenance. Remembered intention is not authorization or execution evidence; retrieved prior plans must be revalidated against current state, constraints and permissions.


## AL-527 interface — decision memory and preference history

AL-527 sends decision episodes, rationale, outcomes and validated lessons to AL-525 with provenance. Preference updates remain versioned and context-bound; current preferences do not rewrite historical preferences. Memory retrieval is not evidence that a past decision remains valid now.


## AL-528 interface — experience memory and consolidation

AL-528 submits traceable episodes and validated lessons to AL-525 shared memory. AL-525 retains memory lifecycle and forgetting governance; AL-528 retains error analysis and validation disposition. Consolidation adds abstractions without deleting original episodes, exceptions or provenance, subject to lawful deletion.


## AL-529 interface — shared memory for skills

AL-529 stores skill definitions, episodes, validated procedures and competence evidence as governed records in the shared logical memory fabric. AL-525 retains memory lifecycle and forgetting governance. Domain-specific physical partitions are allowed as scoped projections, not separate private cognitive memories.


## AL-530 interface — memory of symbols and semantic transformations

AL-530 semantic receipts, grammar versions, examples and mappings are records in the shared logical memory governed by AL-525. AL-525 retains memory lifecycle and forgetting policy. AL-530 does not create a private lexicon or override retention/deletion rules.
