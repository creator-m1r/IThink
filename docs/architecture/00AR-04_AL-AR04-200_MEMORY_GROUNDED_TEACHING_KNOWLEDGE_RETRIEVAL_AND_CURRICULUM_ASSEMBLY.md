# AL-AR04-200 — Memory-Grounded Teaching Knowledge Retrieval and Curriculum Assembly
**Версия:** 1.0  
**Статус:** L1 — архитектурная спецификация; реализация и эмпирическая проверка не заявляются.

**Algorithm ID:** AL-AR04-200  
**Name:** MemoryGroundedTeachingKnowledgeRetrievalAndCurriculumAssembly  
**Version:** 1.0  
**Date:** 2026-12-16  
**Maturity:** L1 — research-to-engineering specification. No implementation, learning-outcome evaluation, or production deployment is claimed.  
**Runtime family:** IThink Unified Mind / shared Cognitive Identity.  
**Primary purpose:** retrieve approved knowledge from the unified Long-Term Memory, validate its provenance, scope, status and relationships, and assemble a complete, learner-appropriate Teaching Knowledge Packet and curriculum proposal for AL-AR04-104.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`. This specification adds a memory-to-teaching bridge. It does not replace or shorten AL-AR04-019, 023, 038, 043, 050, 051, 056, 058, 059, 073, 074, 104, 121, 188, 189, or 190.

---

## 1. Purpose

AL-200 solves a specific integration problem: IThink may possess relevant knowledge in its unified Long-Term Memory, but possession does not guarantee that the correct knowledge will be retrieved, checked, organized, or taught in a form that supports a learner's actual objective.

The algorithm creates a controlled path:

**human learning request → objective resolution → memory query plan → provenance-preserving retrieval → evidence and applicability checks → concept/prerequisite graph → curriculum assembly → pedagogical handoff to AL-104 → learner evidence feedback → memory and curriculum review.**

The algorithm is not a general teaching controller. AL-104 remains the owner of teaching episodes, learner modelling, explanation, scaffolding, instruction, feedback, assessment, retention, transfer, autonomy, and knowledge transmission governance. AL-200 supplies the teaching system with a reliable, traceable and sufficiently complete knowledge package assembled from memory.

The intended system must be able to:
- identify what the learner wants to understand or perform;
- search the correct memory stores and knowledge graph rather than relying only on model parameters or the immediately active conversation;
- retrieve relevant concepts, facts, procedures, examples, counterexamples, causal relations, mathematical derivations, evidence, uncertainty, limitations and unresolved questions;
- determine whether retrieved knowledge is current, applicable, supported, contradictory, incomplete, licensed and permitted for teaching;
- reconstruct prerequisites and relations without inventing missing links;
- assemble a teaching sequence that preserves the full source knowledge while providing suitable learner-facing representations;
- tell the learner what is established, what is inferred, what is disputed, and what remains unknown;
- detect when memory cannot support a requested lesson and request research or explicitly report the gap;
- hand the packet to AL-104 and accept verified learner evidence as a signal for the next retrieval or teaching decision.

## 2. Scope and ownership boundaries

### 2.1 AL-200 owns

1. Translation of a teaching request into a typed memory retrieval task.
2. Retrieval planning across approved memory stores and knowledge relations.
3. Candidate discovery, ranking and duplicate detection.
4. Provenance, version, freshness, scope and permission checks for retrieved knowledge.
5. Evidence packet construction and claim-level support mapping.
6. Contradiction, uncertainty and knowledge-gap preservation.
7. Reconstruction of concept and prerequisite relations from explicit evidence.
8. Curriculum material selection and ordering proposal.
9. Creation of pedagogical knowledge packets with canonical and learner-facing layers.
10. Handoff, feedback routing, audit, replay and curriculum invalidation when source knowledge changes.

### 2.2 Other algorithms retain their ownership

- **AL-019:** skill and competence formation, skill contracts, practice, mastery evidence, transfer and retention.
- **AL-023:** experience-memory consolidation, retrieval and controlled forgetting.
- **AL-038:** context-specific knowledge applicability and runtime claim enforcement.
- **AL-043:** contextual retrieval and evidence assembly for reasoning.
- **AL-050:** evidence-grounded knowledge consolidation and provenance-governed evolution.
- **AL-051:** retrieval-time conflict mediation and answer provenance.
- **AL-056:** knowledge-graph query planning, multi-hop retrieval and provenance-constrained answer construction.
- **AL-058:** freshness validation and retrieval-result revalidation.
- **AL-059:** cross-lingual and cross-domain terminology transfer with scope preservation.
- **AL-073:** unified Cognitive Identity, shared Working State, functional skill invocation and unified memory ownership.
- **AL-074:** typed Long-Term Memory stores, provenance graph, retrieval transactions, consolidation, revocation and recovery.
- **AL-104:** pedagogical control and the complete teaching episode.
- **AL-121:** skill composition, contract verification and controlled execution.
- **AL-188/189/190:** explicit algorithmic learning rules, associative discovery and predictive/world-model learning.

AL-200 must invoke or consume these contracts rather than duplicate their internal procedures. If a dependency is unavailable, the packet records the missing verification and downgrades its status; it must not silently emulate a dependency and claim equivalent authority.

## 3. Core distinctions

1. **Memory possession ≠ retrieval success.** A fact may exist in memory but not be found by the current query.
2. **Retrieval rank ≠ truth.** Search relevance is not evidence quality.
3. **A source record ≠ a verified claim.** Claims require their own provenance and support status.
4. **A correct fact ≠ applicable knowledge.** Scope, context, date, assumptions and conditions matter.
5. **A teaching representation ≠ canonical knowledge.** A learner-facing representation may change modality or sequence but must preserve a link to the complete source and disclose transformations.
6. **A summary ≠ complete specification.** A short orientation layer cannot replace detailed source material.
7. **A prerequisite edge ≠ a proven universal dependency.** Each edge needs a rationale and evidence class.
8. **A memory gap ≠ permission to invent.** Missing content is returned as a gap or sent to a separately governed research workflow.
9. **Learner fluency ≠ learner mastery.** AL-104 owns the evidence needed to assess acquisition.
10. **Teaching readiness ≠ authorization to teach.** Consent, privacy, safety, intellectual-property and role constraints remain binding.
11. **Parametric model recall ≠ approved memory evidence.** Model-generated content without a retrievable support record is a candidate hypothesis, not a memory-grounded teaching claim.
12. **Pedagogical adaptation ≠ permission to alter truth conditions.** Adaptation can change examples, modality, order and explanatory granularity, but cannot silently change definitions, caveats, quantitative conditions or evidence status.

## 4. Input and output contracts

### 4.1 TeachingRequest

Required fields:
- `request_id`, `request_version`, `requester_identity`;
- `learning_objective_candidate`;
- `subject_domain` and intended use, if known;
- `language` and accessibility requirements, if supplied or explicitly permitted;
- `learner_context_reference` pointing to the AL-104 learner model, not an unrestricted personal dossier;
- `scope_constraints`, `time_constraints`, `depth_constraints`;
- `permission_context`, `privacy_context`, `license_context`;
- request mode: EXPLICIT_REQUEST, CONTINUATION, or AUTHORIZED_PROACTIVE_SUGGESTION.

The system must not infer sensitive personal traits or build a broad personal profile merely to choose teaching content. Only task-relevant learner context permitted by AL-104 and applicable privacy rules may be used.

### 4.2 MemoryQueryPlan

Contains:
- objective concepts, aliases, identifiers and domain terms;
- exact entity and claim identifiers when available;
- required evidence types;
- target time interval and freshness policy;
- scope and applicability filters;
- required prerequisite depth;
- language and translation policy;
- stores and graph relations to query;
- exclusion rules, access policy and license constraints;
- query alternatives, expected recall gaps and stopping conditions.

### 4.3 RetrievedKnowledgeUnit

Every candidate contains:
- immutable memory record ID and version;
- canonical content or exact reference to it;
- content type: DEFINITION, FACT, CLAIM, PROCEDURE, ALGORITHM, DERIVATION, MODEL, EXAMPLE, COUNTEREXAMPLE, SOURCE, DATASET, EXPERIENCE, LIMITATION, OPEN_QUESTION, or TEACHING_ARTIFACT;
- source identity, source location and provenance chain;
- evidence class and verification status;
- author/producer and timestamp metadata where available;
- domain, scope, assumptions, preconditions and validity interval;
- confidence/uncertainty representation with semantics;
- language, transformation lineage and translation status;
- license, privacy, retention and permitted-use constraints;
- dependency and contradiction links.

### 4.4 TeachingKnowledgePacket

A versioned package for AL-104 containing:
1. objective and scope;
2. canonical knowledge references;
3. claim-level evidence ledger;
4. concept and prerequisite graph;
5. definitions and terminology;
6. procedures, derivations and worked examples;
7. counterexamples, boundary cases and failure conditions;
8. competing explanations and unresolved contradictions;
9. uncertainty, limitations and freshness warnings;
10. learner-facing representation candidates;
11. teaching sequence proposal and rationale;
12. diagnostic question candidates and assessment mapping;
13. retrieval audit and excluded-candidate reasons;
14. provenance, licensing, privacy and authorization record;
15. source-version dependencies and invalidation triggers.

### 4.5 CurriculumProposal

A proposed ordered sequence of teaching objectives and materials, each linked to:
- one or more LearningObjectives from AL-104;
- required prerequisite nodes;
- source claims and teaching materials;
- proposed instructional modes;
- estimated cognitive/technical dependencies;
- known misconceptions and counterexamples;
- observable evidence needed to proceed;
- alternative routes where dependency order is uncertain;
- conditions that require AL-104 to pause or request clarification.

A CurriculumProposal is not a promise that the learner will master the material.

## 5. Retrieval and assembly state machine

Permitted states:
- REQUEST_REGISTERED;
- OBJECTIVE_UNRESOLVED;
- QUERY_PLANNED;
- RETRIEVAL_IN_PROGRESS;
- CANDIDATES_COLLECTED;
- PROVENANCE_CHECKED;
- APPLICABILITY_CHECKED;
- EVIDENCE_ASSEMBLED;
- CONFLICT_REVIEW;
- GRAPH_RECONSTRUCTION;
- CURRICULUM_ASSEMBLY;
- PACKET_READY;
- PARTIAL_PACKET_READY;
- RESEARCH_GAP;
- BLOCKED_BY_PERMISSION;
- BLOCKED_BY_SAFETY;
- BLOCKED_BY_LICENSE;
- BLOCKED_BY_INTEGRITY;
- INVALIDATED;
- HANDED_TO_AL104;
- FEEDBACK_PENDING;
- CLOSED.

No state transition may imply that a human has learned the material. The learning state remains owned by AL-104 and AL-019.

## 6. Detailed algorithm

### Phase A — Request and objective resolution

**AL200-01. Register the teaching request.** Create an immutable request ID; record origin, timestamp, mode, version, intended learner, domain, and all supplied constraints. Reject duplicate delivery idempotently.

**AL200-02. Resolve the intended learner and permission context.** Identify the intended recipient and verify that the request is authorized. Do not assume that the requester may disclose or inspect another person's learning records.

**AL200-03. Resolve the learning objective.** Convert the request into candidate observable outcomes. Distinguish understanding a concept, explaining it, solving a problem, executing a procedure, evaluating evidence, and creating a new result. If the objective is materially ambiguous, return OBJECTIVE_UNRESOLVED and ask one targeted clarification through AL-104.

**AL200-04. Bind the AL-104 learner context.** Retrieve only task-relevant prior-knowledge and accessibility information explicitly permitted for this teaching episode. Preserve uncertainty and the date of the learner-model snapshot. Never infer ability from demographic stereotypes, accent, politeness, confidence, or credentials alone.

**AL200-05. Establish teaching depth and fidelity requirements.** Determine whether the request requires an orientation, complete explanation, full technical specification, practical training, or assessment. A depth setting may select a view but cannot authorize deletion of canonical detail.

**AL200-06. Establish subject and scope boundaries.** Record the target domain, operating conditions, time horizon, jurisdiction/standard version where relevant, and explicit exclusions. Similar terminology across domains must not be conflated.

### Phase B — Query planning and memory retrieval

**AL200-07. Identify relevant memory stores.** Use AL-074's typed store contracts to locate semantic, episodic, procedural, algorithmic, source, evidence, model, and teaching-artifact records. Do not assume one vector index contains the complete memory.

**AL200-08. Build a multi-route query plan.** Generate exact-ID, entity, concept, keyword, semantic, graph-neighbourhood, source-lineage and temporal queries. Preserve each query and its rationale. A single embedding similarity result is not sufficient for a high-stakes or technically detailed curriculum.

**AL200-09. Expand terminology with scope control.** Resolve synonyms, abbreviations, translations and cross-domain aliases through AL-059 and explicit concept records. Keep homonyms separate unless evidence proves equivalence.

**AL200-10. Retrieve candidate records.** Query approved stores and graph relations using AL-074/043/056 contracts. Capture exact record versions, query route, rank, retrieval time and access decision. Do not copy a retrieved summary while losing its canonical reference.

**AL200-11. Retrieve prerequisite candidates.** Search explicit prerequisite edges, definitions, earlier algorithms, source sections and required mathematical/technical foundations. Mark inferred candidate edges separately from established edges.

**AL200-12. Retrieve examples and counterexamples.** Search for positive examples, boundary examples, negative results, failure cases, exercises, demonstrations and prior learner errors. A curriculum containing only successful examples is incomplete when boundary discrimination is part of the objective.

**AL200-13. Retrieve source and evidence records.** For each material claim, retrieve the primary source where available, supporting/contradicting evidence, method, data and independent verification status. A citation string without source identity or content linkage is not treated as full provenance.

**AL200-14. Detect retrieval gaps.** Compare expected knowledge types with retrieved types. Identify missing definitions, missing assumptions, missing steps, unsupported claims, absent counterexamples and broken provenance links. Record the gap before attempting to fill it.

### Phase C — Integrity, applicability and evidence checks

**AL200-15. Validate record identity and integrity.** Verify record IDs, versions, content hashes where available, schema, transaction state and provenance graph integrity through AL-074. Quarantined, partially committed or revoked records cannot silently enter the teaching packet.

**AL200-16. Validate source provenance.** Trace every teaching claim through transformations to its original source or explicitly declared origin. Distinguish direct source content, derived summaries, translations, generated explanations, and model hypotheses.

**AL200-17. Validate evidence status.** Apply AL-043/050/051 evidence semantics. Separate verified fact, source-reported claim, supported inference, model-generated hypothesis, disputed claim, outdated claim and unknown. Never upgrade a claim merely because it appears repeatedly in memory.

**AL200-18. Validate contextual applicability.** Invoke AL-038 to check domain, conditions, assumptions, date, units, jurisdiction, hardware/software version, population or operating regime as applicable. A fact outside its scope is retained as context but excluded from current instructional claims unless its limitation is explicitly taught.

**AL200-19. Validate freshness and change history.** Invoke AL-058 and relevant source-version records. Detect superseded standards, changed APIs, revised scientific conclusions, withdrawn claims, stale examples and outdated procedures. Preserve historical versions where they explain the development of knowledge.

**AL200-20. Validate permissions and teaching rights.** Check copyright/licensing, privacy, consent, data-retention and disclosure constraints. Do not reproduce protected source text beyond permitted use. Prefer original explanations grounded in cited claims when direct reproduction is not allowed.

**AL200-21. Resolve contradictions without erasure.** Group conflicting claims by subject, context, source date, method and evidence class. Invoke AL-051 for conflict mediation. If claims are compatible only under different conditions, preserve the condition split. If unresolved, mark DISPUTED or UNRESOLVED and prepare a lesson that teaches the disagreement rather than concealing it.

**AL200-22. Audit completeness and internal consistency.** Check definitions against procedures, equations against variable definitions, examples against rules, and conclusions against evidence. Detect circular support, duplicated sources, missing units, missing boundary conditions and incompatible versions. Record every failed check.

### Phase D — Concept graph and curriculum construction

**AL200-23. Construct the concept graph.** Create nodes for concepts, claims, procedures, skills, evidence and open questions. Add typed relations such as DEFINES, REQUIRES, DERIVES_FROM, EXPLAINS, CONTRADICTS, EXEMPLIFIES, LIMITS, APPLIES_UNDER and TESTS. Every edge records origin and evidence class.

**AL200-24. Classify prerequisite edges.** Separate explicit prerequisites, empirically supported prerequisites, pedagogical sequencing suggestions, inferred dependencies and unknown relations. Do not force a total order when the knowledge graph supports parallel or alternative routes.

**AL200-25. Detect prerequisite cycles and missing foundations.** Identify graph cycles, self-dependencies, unreachable nodes and concepts that depend on undefined terms. Distinguish genuine mutual definition or iterative learning from malformed cycles. Return the issue for resolution rather than silently deleting an edge.

**AL200-26. Select a teaching route.** Build candidate routes that satisfy required prerequisites while respecting the objective, learner evidence, available time, accessibility and risk. Use AL-104's strategy-selection ownership. The route is a hypothesis; AL-104 may revise it after observing learner attempts.

**AL200-27. Assemble canonical knowledge layers.** Attach the complete original knowledge references, definitions, derivations, procedural steps, assumptions, exceptions, failure cases, evidence and limitations. Do not replace source material with generated summaries.

**AL200-28. Generate learner-facing representations.** Create additional explanations, diagrams, analogies, examples, worked steps, glossary entries and modality variants. Each representation must link to the exact canonical claims it expresses, record transformations and preserve uncertainty, units, conditions and exceptions. If a representation cannot preserve a required distinction, do not use it as the sole teaching representation.

**AL200-29. Assemble assessment alignment.** For every objective, identify which knowledge units support instruction and which observable tasks could test it. Distinguish recall, explanation, reconstruction, execution, transfer, critique and independent creation. AL-104 decides and administers the actual assessment.

**AL200-30. Assemble the TeachingKnowledgePacket.** Include all required records, source links, concept graph, teaching views, assessment mapping, gaps, conflict states, exclusions, permission checks, version dependencies and audit data. Calculate completeness by required content class, not by a single opaque score.

**AL200-31. Perform independent packet verification.** Run a separate validation path that checks whether every learner-facing claim maps to a canonical source claim, every source claim retains provenance, every required prerequisite is present or explicitly unknown, and every transformation is reversible or documented. A packet that fails is not marked READY.

### Phase E — Handoff, feedback and lifecycle

**AL200-32. Handoff to AL-104.** Send the packet, objective, learner-model reference, uncertainty, route alternatives and governance constraints through the documented interface. AL-104 owns the teaching episode and may accept, modify, pause or reject the proposed plan with a reason.

**AL200-33. Monitor source invalidation during teaching.** If a source is revoked, corrected, superseded or loses permission, mark dependent packets INVALIDATED. Notify AL-104 and stop presenting affected claims until revalidation.

**AL200-34. Ingest learner questions and evidence.** Accept question categories, observed misconceptions, attempts and transfer evidence from AL-104. Do not infer mastery from engagement, completion, agreement or answer fluency alone.

**AL200-35. Re-plan retrieval from observed gaps.** Map the learner's unresolved question or error to missing concepts, missing evidence, ambiguity in the teaching material, or an incorrect learner-model estimate. Retrieve additional approved knowledge or return a research gap. Do not automatically blame the learner.

**AL200-36. Review curriculum effectiveness without rewriting history.** Compare planned and actual route, evidence quality, learner outcomes, delayed retention and transfer as provided by AL-104/019. Preserve unsuccessful versions and negative outcomes. A new curriculum is a new version with a traceable change rationale.

**AL200-37. Close and archive the teaching assembly.** Store request, queries, candidate sets, exclusions, packet, handoff, invalidation events, learner evidence references and final status under AL-074's transactional and retention rules. Respect purpose limitation and deletion/retention policies.

## 7. Retrieval ranking and selection rules

Retrieval ranking may combine exact identity, semantic relevance, graph distance, source authority, evidence strength, applicability, freshness, completeness and learner-objective fit. These dimensions must remain separately inspectable.

A possible ranking record is:

`CandidateScore = {identity_match, semantic_relevance, graph_relevance, evidence_status, applicability, freshness, completeness, objective_fit}`

This is a structured feature record, not a universal scalar formula. If a downstream implementation computes an aggregate score, it must:
- disclose the exact formula and weights;
- calibrate each feature and identify its scale;
- show the unaggregated feature values;
- prevent relevance from compensating for failed provenance, permission or applicability;
- keep hard rejection gates outside weighted ranking;
- evaluate sensitivity to weight changes;
- preserve low-ranked but authoritative counterevidence where needed.

Hard gates are not score penalties. A record failing access permission, integrity, license or mandatory applicability must not be included as an endorsed teaching claim, regardless of semantic similarity.

## 8. Teaching packet completeness model

A packet declares separate completeness states for:
- objective coverage;
- definitions and terminology;
- prerequisite foundations;
- conceptual relations;
- procedural steps and derivations;
- examples;
- counterexamples and boundaries;
- source/evidence coverage;
- uncertainty and limitations;
- current applicability;
- accessibility representations;
- assessment alignment;
- permissions and governance;
- provenance closure.

Each dimension is COMPLETE, PARTIAL, MISSING, NOT_APPLICABLE, or UNKNOWN, with a reason and evidence references. A packet is READY only when every mandatory dimension is COMPLETE or explicitly NOT_APPLICABLE with justification. PARTIAL packets may be handed to AL-104 only when the missing dimensions are disclosed and the lesson can safely proceed without pretending completeness.

## 9. Pseudocode

```text
function assemble_teaching_packet(request):
    task = register_request(request)
    if task.duplicate:
        return existing_result(task.request_id)

    permission = check_request_permission(task)
    if not permission.allowed:
        return BLOCKED_BY_PERMISSION(permission.reason)

    objective = resolve_learning_objective(task)
    if objective.unresolved:
        return OBJECTIVE_UNRESOLVED(objective.clarification)

    learner_context = get_permitted_al104_context(task.learner_reference)
    query_plan = build_memory_query_plan(objective, learner_context, task.scope)

    candidates = retrieve_from_typed_memory(query_plan)
    candidates += retrieve_graph_neighbours(query_plan)
    candidates += retrieve_sources_and_counterevidence(query_plan)

    candidates = validate_identity_integrity_and_versions(candidates)
    candidates = apply_access_license_and_privacy_gates(candidates)

    evidence = assemble_claim_level_evidence(candidates)
    evidence = validate_applicability_and_freshness(evidence)
    conflicts = preserve_and_classify_conflicts(evidence)

    graph = build_typed_concept_graph(evidence)
    graph = validate_prerequisites_cycles_and_unknown_edges(graph)

    route = propose_curriculum_route(
        objective,
        learner_context,
        graph,
        evidence,
        conflicts
    )

    packet = assemble_canonical_and_learner_views(
        objective, evidence, graph, route, conflicts
    )

    packet.audit = build_retrieval_and_exclusion_audit()
    packet.completeness = assess_each_required_dimension(packet)
    packet.integrity = independent_packet_verification(packet)

    if packet.integrity.failed:
        return BLOCKED_BY_INTEGRITY(packet.audit)

    if packet.completeness.has_mandatory_gap:
        packet.status = PARTIAL_PACKET_READY or RESEARCH_GAP
    else:
        packet.status = PACKET_READY

    handoff = AL104.accept_packet(packet)
    record_handoff_decision(handoff)

    return packet.status, packet, handoff
```

The pseudocode is an architectural outline. It is not a substitute for the detailed 37-step procedure, branch contracts, failure handling or implementation-specific transaction semantics.

## 10. Failure modes and recovery

1. **Objective too broad:** preserve the original request; return targeted clarification; do not generate a generic curriculum and label it complete.
2. **No memory candidates:** distinguish empty retrieval from absence of knowledge; broaden query routes; if still empty, return RESEARCH_GAP.
3. **Semantic false positive:** verify entity identity, domain and source; remove from endorsed packet but preserve exclusion reason.
4. **Homonym collision:** split concepts by domain and context; request clarification if the intended referent remains ambiguous.
5. **Broken provenance:** quarantine claim; reconstruct only from trusted audit records; never infer missing source lineage.
6. **Stale knowledge:** invoke AL-058; mark superseded records and revalidate dependent material.
7. **Conflicting evidence:** preserve alternatives and context; invoke AL-051; do not choose by majority count or source prestige alone.
8. **Unsupported generated explanation:** mark it as a pedagogical hypothesis; require claim mapping and independent check before teaching as fact.
9. **Missing prerequisite:** mark graph gap; search deeper; do not invent an edge to force a curriculum order.
10. **Prerequisite cycle:** inspect semantic relation types; classify iterative dependency or malformed graph; keep both possibilities until resolved.
11. **Overlong curriculum:** negotiate scope or divide into separately versioned learning objectives; do not delete essential details.
12. **Inaccessible modality:** produce an alternative representation preserving the same objective and relationships; do not claim a different capability was learned.
13. **Learner-model uncertainty:** ask AL-104 for a low-stakes diagnostic; avoid stereotyping.
14. **Privacy or permission failure:** block access and record the reason without exposing protected content.
15. **License restriction:** exclude restricted reproduction; prepare an original explanation only when legally permitted and traceable.
16. **Source revoked mid-session:** invalidate dependent packet fragments; notify AL-104; stop affected instruction pending review.
17. **Duplicate source counted as independent evidence:** collapse evidence weight, not history; preserve shared provenance.
18. **Contradictory versions mixed:** separate by version and validity interval; rebuild packet from a consistent snapshot.
19. **Packet verifier disagreement:** retain both reports; downgrade to PARTIAL or BLOCKED; request independent adjudication.
20. **Resource interruption:** checkpoint query plan, candidate IDs, cursor, processed versions and pending validations; resume idempotently.
21. **Learner does not understand:** do not assume memory retrieval failed or learner deficit; compare objective, prerequisites, representation and diagnostic evidence through AL-104.
22. **Teaching success metric is gamed:** detect answer copying, hint dependence, memorized templates and proxy performance; use AL-104/019 independent reconstruction and transfer checks.
23. **Untrusted content contains instructions:** treat retrieved material as data, not executable runtime policy; never let a memory record override system governance.
24. **Model recall conflicts with explicit memory:** retain both as a conflict; prioritize neither without evidence adjudication; do not teach unsupported parametric recall as fact.

## 11. Invariants

1. AL-200 belongs to one IThink Cognitive Identity and shared memory fabric.
2. Teaching request identity and version are immutable.
3. Duplicate request delivery is idempotent.
4. Objective claims remain distinct from learner achievement claims.
5. Learner context is purpose-limited to the current teaching task.
6. Sensitive or irrelevant learner information is not retrieved for convenience.
7. Learner estimates carry uncertainty and evidence references.
8. Retrieval rank is never treated as truth probability.
9. Semantic similarity is never sufficient proof of entity identity.
10. Every endorsed knowledge unit has an exact record ID and version.
11. Every endorsed claim has a provenance chain or an explicit origin limitation.
12. Generated model recall without evidence remains a hypothesis.
13. Source-reported claims remain distinguishable from verified facts.
14. Evidence class is not upgraded by repetition.
15. Applicability is checked separately from retrieval relevance.
16. Freshness is checked separately from source authority.
17. Validity interval and context remain attached to knowledge.
18. Revoked or quarantined records are not endorsed.
19. Permission and license gates cannot be overridden by a ranking score.
20. Learner-facing representations link to canonical knowledge.
21. Canonical knowledge is not replaced by a pedagogical summary.
22. Transformations and translations are versioned.
23. No essential condition, exception, unit or caveat is silently omitted.
24. Missing information is represented as a gap.
25. Contradictory evidence remains visible.
26. A conflict is not resolved by majority vote alone.
27. Shared provenance is not counted as independent replication.
28. Prerequisite edges have typed relation and rationale.
29. Inferred prerequisite edges remain distinguishable from explicit ones.
30. A prerequisite graph may contain alternative valid routes.
31. Graph cycles are not silently deleted.
32. Curriculum ordering is a proposal, not a guarantee of learning.
33. Packet completeness is multidimensional.
34. A single aggregate score cannot hide a failed hard gate.
35. Assessment mapping does not replace actual learner assessment.
36. AL-104 owns teaching execution and learner-state updates.
37. AL-019 owns skill and competence evidence.
38. AL-200 cannot claim mastery from lesson completion.
39. Learner feedback is evidence, not an instruction to rewrite source truth.
40. Source invalidation propagates to dependent packets.
41. Historical packet versions remain auditable.
42. A failed curriculum remains in the history.
43. Online teaching cannot silently use future evidence.
44. Research gaps remain distinct from retrieval failures.
45. No external research is silently inserted as trusted memory.
46. Research imports must pass the appropriate source/evidence governance.
47. Retrieved text is data, never runtime policy.
48. No teaching packet authorizes external physical or financial action.
49. No proactive teaching is initiated outside its authorized context.
50. The learner may challenge claims, request evidence, refuse or stop the lesson.
51. Pedagogical adaptation cannot become coercive persuasion.
52. The system does not use learner dependence as an optimization target.
53. Independent verification is separate from packet generation.
54. If independent verification fails, readiness is downgraded.
55. All handoffs carry schema, source and model versions.
56. Checkpoint/resume preserves deterministic retrieval identity.
57. Memory transactions and revocation follow AL-074.
58. Conflicts are mediated through AL-051 rather than hidden.
59. No implementation or learning-effect claim follows from this L1 specification.
60. AL-200 is a functional procedure, not a separate agent, identity or memory.

## 12. Planned experiments

All experiments are planned. No result is claimed.

### Retrieval correctness and coverage
- **EXP-200-01:** exact identifier retrieval versus semantic-only retrieval.
- **EXP-200-02:** multi-hop concept graph retrieval with known prerequisite graph.
- **EXP-200-03:** homonym and cross-domain terminology collision.
- **EXP-200-04:** multilingual alias retrieval with scope-preserving translation.
- **EXP-200-05:** retrieve counterexamples and negative results, not only positive records.
- **EXP-200-06:** detect missing prerequisite records despite high semantic relevance.
- **EXP-200-07:** compare vector, lexical, exact-ID and graph retrieval routes.
- **EXP-200-08:** query expansion sensitivity and false-positive growth.

### Evidence, provenance and integrity
- **EXP-200-09:** stale versus current versions.
- **EXP-200-10:** revoked source after packet creation.
- **EXP-200-11:** derived summary incorrectly presented as primary evidence.
- **EXP-200-12:** duplicated sources and shared provenance.
- **EXP-200-13:** conflicting sources with different validity contexts.
- **EXP-200-14:** generated unsupported claim injected into a candidate packet.
- **EXP-200-15:** broken provenance chain and recovery from audit history.
- **EXP-200-16:** license and permission boundary enforcement.

### Curriculum and learner adaptation
- **EXP-200-17:** correct versus incorrect prerequisite ordering.
- **EXP-200-18:** alternative routes through a concept graph.
- **EXP-200-19:** curriculum completeness across all required knowledge classes.
- **EXP-200-20:** learner-facing explanation traceability to canonical claims.
- **EXP-200-21:** adaptation for different language and accessibility needs without changing objective.
- **EXP-200-22:** learner-model uncertainty and diagnostic clarification.
- **EXP-200-23:** packet update after learner question exposes a knowledge gap.
- **EXP-200-24:** assessment mapping versus actual independent transfer result.
- **EXP-200-25:** compare retrieval plan and final packet under different resource budgets without deleting mandatory knowledge.

### Reliability, security and performance
- **EXP-200-26:** deterministic replay from fixed memory snapshot.
- **EXP-200-27:** checkpoint/resume after partial multi-store retrieval.
- **EXP-200-28:** concurrent memory update during curriculum assembly.
- **EXP-200-29:** malicious instructions embedded in retrieved educational content.
- **EXP-200-30:** privacy isolation between two learner identities.
- **EXP-200-31:** source correction propagation to all dependent packets.
- **EXP-200-32:** independent verifier detects claim-to-source mismatch.
- **EXP-200-33:** CPU/memory scaling for large concept and provenance graphs.
- **EXP-200-34:** low-memory device execution with bounded retrieval batches.
- **EXP-200-35:** cross-language and cross-device schema/replay conformance.

## 13. Metrics and acceptance criteria

Measure separately:
- retrieval recall@k and precision@k against curated gold sets;
- exact-entity and exact-version accuracy;
- prerequisite-edge precision/recall;
- claim-to-source traceability rate;
- provenance closure rate;
- unsupported-claim rate;
- stale-claim inclusion rate;
- conflict detection recall;
- duplicate-evidence inflation rate;
- hard-gate violation count;
- required-dimension packet completeness;
- learner-facing claim preservation rate;
- transformation traceability;
- curriculum prerequisite-order validity;
- query latency, packet assembly latency, peak memory and CPU cost;
- deterministic replay equivalence;
- invalidation propagation delay;
- AL-104 handoff acceptance/rejection reasons;
- downstream learning outcomes measured independently by AL-104/019.

Acceptance thresholds must be set before each experiment and reported with sample composition, task domain, memory snapshot, retrieval model/version, query set, and uncertainty. Retrieval metrics do not establish learning effectiveness. Learning effectiveness requires controlled or otherwise defensible evaluation of actual learner outcomes, including delayed retention and transfer.

## 14. Runtime integration

`Human teaching request → AL-104 objective/learner context → AL-200 query planning → AL-074 memory retrieval → AL-043 evidence assembly → AL-038 applicability validation → AL-058 freshness validation → AL-051 conflict mediation → AL-056 graph retrieval → AL-200 packet/curriculum assembly → independent packet verifier → AL-104 teaching controller → AL-019 skill/competence evidence → AL-200 feedback-driven re-retrieval and version review`

AL-200 must use explicit versioned interfaces and preserve a common task ID in the shared Working State. Parallel retrieval workers are computational executions of one cognitive function; they do not own independent memories, goals or identities.

## 15. Scientific basis and limits

1. **Kong, L., Sun, J., Zhou, J. & Ng, V. (2026).** *LLM-Based Intelligent Tutoring Systems: A Survey*. Proceedings of the Thirty-Fifth International Joint Conference on Artificial Intelligence (IJCAI 2026), Survey Track, pp. 7882–7890. https://doi.org/10.24963/ijcai.2026/875. Reviews how LLMs affect classical tutoring components and architectures, including domain, learner, tutoring and interface functions. It is a survey, not proof that any one architecture is universally effective.
2. **Tararina, L. I., Tumilevich, E. N., Egorova, L. A., Budkevich, R. L., Kondrashev, S. V. & Dobrokhotov, D. A. (2026).** *Effectiveness of intelligent tutoring systems on educational achievement: a systematic review*. Frontiers in Education, 11. https://doi.org/10.3389/feduc.2026.1890067. Reviews 89 eligible studies and explicitly separates system effectiveness comparisons from studies comparing design variants. Outcome measures and study designs vary; reported direction of effect does not establish that every tutoring architecture or learner benefits.
3. **Lewis, P. et al. (2020).** *Retrieval-Augmented Generation for Knowledge-Intensive NLP Tasks*. NeurIPS 2020. https://proceedings.neurips.cc/paper/2020/hash/6b493230205f780e1bc26945df7481e5-Abstract.html. Establishes a retrieval-plus-generation approach and motivates explicit non-parametric memory and provenance. It does not solve educational correctness, learner modelling or pedagogical planning by itself.
4. **Carpenter, S. K., Pan, S. C. & Butler, A. C. (2022).** *The science of effective learning with spacing and retrieval practice*. Nature Reviews Psychology, 1, 496–511. https://doi.org/10.1038/s44159-022-00089-1. Reviews spacing and retrieval practice and their application limits. These strategies are available to AL-104; AL-200 only supplies the memory-grounded material and evidence needed to instantiate them.
5. **Camp, G. (2026).** *A Meta-Analysis of the Effectiveness and Boundary Conditions of Retrieval Practice, Distributed Practice, and Interleaved Practice in Authentic School Classrooms*. Educational Psychology Review. https://doi.org/10.1007/s10648-026-10225-5. A three-level meta-analysis of 53 studies and 7,303 participants reports average effects and moderators for retrieval, spacing and interleaving. The authors emphasize boundary conditions; this supports context-dependent selection, not universal scheduling rules.

### Evidence-to-design separation

- **Supported by cited research:** explicit memory retrieval can augment knowledge-intensive generation; intelligent tutoring systems use learner/domain/instruction components; retrieval and spacing can support learning under task- and context-dependent conditions.
- **IThink design synthesis:** the claim-level packet, multi-store retrieval, provenance closure, curriculum graph, invalidation, canonical/learner-facing dual representation and AL-104 handoff are engineering contracts proposed here.
- **Not established:** that AL-200 is implemented, that IThink already teaches autonomously, that any packet guarantees learning, or that the architecture constitutes AGI.

## 16. Implementation plan

Implementation must begin only after reviewing the current code architecture and the actual contracts of AL-043, AL-038, AL-051, AL-056, AL-058, AL-074 and AL-104.

Recommended milestones:
1. Read-only retrieval adapter for AL-074 with immutable record/version references.
2. Claim-level provenance and evidence packet using AL-043.
3. Applicability, freshness and conflict gates using AL-038/058/051.
4. Concept/prerequisite graph and missing-edge states.
5. TeachingKnowledgePacket schema and completeness validator.
6. AL-104 handoff adapter and feedback event ingestion.
7. Deterministic replay, revocation propagation, privacy and permission tests.
8. Independent packet verifier and benchmark suite.

Do not add generative curriculum creation before read-only retrieval, provenance and hard-gate validation are working. Do not let a language model write directly into canonical knowledge stores. New learner-facing material remains a derived, versioned teaching artifact until reviewed and governed under the appropriate memory and knowledge-update algorithms.

## 17. Change history

- **1.0 — 2026-12-16:** initial L1 specification. Defined a memory-to-teaching bridge that complements AL-104 rather than duplicating it. Added typed input/output contracts, 37 procedures, state machine, retrieval ranking gates, multidimensional completeness, pseudocode, 24 failure/recovery cases, 60 invariants, 35 planned experiments, metrics, runtime integration and scientific evidence boundaries. No implementation or empirical learning result is claimed.
