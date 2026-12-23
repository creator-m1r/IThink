# AL-AR04-445 — Knowledge Acquisition, Text Understanding & Algorithm Extraction

**Version:** 1.0. **Status:** research-informed architectural specification, documentary maturity L1.  
**Architectural family:** AL-AR04 unified cognitive architecture.  
**Parent:** AL-AR04-444 Cross-Domain Knowledge Integration & Unified Knowledge Architecture.  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Scope:** transforming source materials into grounded, typed, traceable and testable knowledge candidates inside one Cognitive Identity.

## 1. Purpose

AL-445 specifies how IThink acquires knowledge from written and document-like sources: books, scientific papers, textbooks, standards, technical manuals, procedures, patents, case reports, logs, specifications, educational materials and structured textual records. The objective is not merely to summarize, index, extract keywords or generate plausible answers. The objective is to reconstruct what a source communicates, how its claims are supported, what concepts and relations it presupposes, which procedures it describes, and which algorithms can be recovered without silently inventing missing steps.

The capability transforms source evidence into a sequence of increasingly structured representations:

1. source artifact and immutable/versioned source identity;
2. document structure and modality-aware regions;
3. literal passages and exact source spans;
4. discourse, reference and context structure;
5. semantic units and typed claims;
6. concepts, entities, relations, constraints and domain frames;
7. procedural events, actions, conditions, branches and temporal dependencies;
8. candidate algorithm representations with explicit unresolved slots;
9. validation obligations, test cases and counterexamples;
10. reviewable knowledge candidates handed to their canonical owners.

A candidate can remain incomplete, ambiguous, disputed, unsafe, unverified or rejected. Extraction is not proof; a fluent reconstruction is not evidence; a procedure described by a source is not automatically safe or authorized to execute.

## 2. Architectural position and ownership

AL-445 is an acquisition and reconstruction capability within the single shared mind. It is not a second mind, an autonomous agent, an independent knowledge base, a document-only World Model or a replacement for existing reasoning and memory owners.

- **AL-073:** one Cognitive Identity and unified runtime; AL-445 is a capability invoked within that identity.
- **AL-103 / AL-436:** language grounding, meaning construction and semantic interpretation. AL-445 supplies source-grounded units and reconstruction tasks; it does not redefine meaning ownership.
- **AL-114 / AL-115:** perception and multimodal binding. OCR, layout, image, table, diagram and audio/video-derived observations are consumed through their canonical interfaces; AL-445 must preserve modality and alignment.
- **AL-116:** persistent entity identity. AL-445 proposes entity references and candidate resolutions; it does not mint a competing identity registry.
- **AL-118 / AL-119:** retrieval and chunking. AL-445 consumes retrieval/chunking contracts and may request context expansion; it does not create a duplicate retrieval or chunk store.
- **AL-120:** typed binding and constraints. Extracted values, relations and procedural slots must use explicit types and constraints.
- **AL-179 / AL-437:** categorization, abstraction and hierarchical generalization. AL-445 extracts candidate categories and abstractions with source scope; it does not independently canonize taxonomies.
- **AL-180 / AL-444:** analogy and cross-domain integration. AL-445 identifies source-local structures and marks possible bridges; cross-domain mapping belongs to AL-444.
- **AL-418:** episodic memory. Reading and extraction episodes may be recorded there; AL-445 does not own durable episode storage.
- **AL-413:** durable knowledge governance. Only AL-413-authorized workflows promote approved candidates into canonical durable knowledge.
- **AL-421:** claim quality, evidence and calibration. AL-445 records claim type and evidence links; it does not collapse source authority, truth, confidence and acceptance into one score.
- **AL-442:** inference and derivation. AL-445 recovers source-stated or structurally implied procedures and exposes proof obligations; formal inference is delegated to AL-442.
- **AL-443:** belief revision and dependency coherence. New source evidence or corrections are submitted to AL-443 for conflict and revision handling.
- **AL-429:** scientific inquiry and empirical evidence lifecycle. Extracted hypotheses and methods may become inquiry inputs; text extraction itself is not empirical confirmation.
- **AL-440 / AL-441:** working-state continuity and executive control. Reading contexts, active passages and extraction tasks use their shared state and control contracts.
- **AL-420:** global orchestration and task lifecycle.
- **AL-417:** real-world observation/action lifecycle. Extracted instructions never grant real-world action authority.

No AL-445-owned canonical source archive, entity registry, ontology, World Model, belief store, episodic store, procedural graph database or durable memory is introduced. AL-445 owns the extraction episode protocol, intermediate candidate structures, source-span alignment and validation handoff contract only. Persistent storage must be allocated by the established canonical owners.

## 3. Core distinctions

The system MUST preserve the following distinctions throughout the entire pipeline:

- document identity vs document version vs captured copy vs source region;
- source wording vs normalized transcription vs paraphrase vs interpretation;
- author, quoted speaker, cited author, editor, translator, institution and document publisher;
- statement vs proposition vs claim vs question vs instruction vs example vs hypothetical;
- explicit statement vs presupposition vs implication vs inference vs conjecture;
- fact claim vs normative claim vs definition vs recommendation vs prediction vs causal claim;
- observation vs measurement vs interpretation vs explanation;
- method described vs method validated vs method authorized;
- procedure vs workflow vs algorithm vs plan vs policy vs proof;
- ordered sequence vs partial order vs conditional branch vs loop vs concurrent action;
- missing information vs implicit information vs contradictory information vs unreadable information;
- source assertion vs corroboration vs independent replication;
- extraction confidence vs source reliability vs evidential support vs acceptance status;
- candidate algorithm vs validated algorithm vs executable implementation;
- syntactic completeness vs semantic completeness vs operational completeness vs safety completeness.

No single scalar confidence may replace these typed dimensions. A source may be authoritative for one scope and unsuitable for another. Multiple sources may copy the same upstream source and therefore are not independent corroboration.

## 4. Knowledge acquisition lifecycle

Every acquisition episode has a stable identifier and a declared task contract. Its lifecycle is:

`REQUESTED → SOURCE_REGISTERED → STRUCTURE_MAPPED → CONTEXT_RESOLVED → SEMANTICALLY_PARSED → KNOWLEDGE_CANDIDATES_BUILT → PROCEDURES_RECONSTRUCTED → VALIDATION_OBLIGATIONS_CREATED → REVIEWED → HANDED_OFF`

Terminal or suspended states include `INCOMPLETE`, `AMBIGUOUS`, `BLOCKED`, `REJECTED`, `QUARANTINED`, `CANCELLED` and `SUPERSEDED`. Transitions are explicit and auditable. A failed stage cannot silently be treated as successful. Partial outputs remain addressable and may be resumed only after source/version/context checks.

### 4.1 Acquisition task contract

The contract declares: user or system goal; target question or domain; permitted source classes; exact source scope; language(s); required depth; required output representation; safety/criticality class; freshness requirements; allowed transformations; privacy/licensing restrictions; whether algorithm extraction is requested; whether executable formalization is requested; and required human review. Missing contract fields remain unknown rather than being guessed.

### 4.2 Source and version identity

A source record references the canonical source owner and immutable version or captured snapshot. It records bibliographic identity where available, author/organization, title, edition, publication date, retrieval/capture date, language, publisher, stable identifier, URI, checksum when available, access/licensing constraints, source lineage, and known errata. A mutable URL alone is not an immutable source version. If only a live URL exists, the captured representation and capture time must be recorded before extraction.

### 4.3 Document structure

Represent sections, headings, paragraphs, sentences, footnotes, tables, figures, captions, equations, code, appendices, references, warnings, callouts, page boundaries and cross-references. Layout order and logical reading order may differ. OCR output must preserve uncertainty and coordinates when available. Tables and equations are not to be flattened into prose if doing so destroys row/column, symbol, unit or scope relationships.

## 5. Typed intermediate representation

The extraction episode uses typed, provenance-bearing intermediate objects. These are transient or owner-managed artifacts, not a second canonical database.

- `SourceArtifactRef`: canonical source ID, exact version/snapshot, checksum and access policy.
- `SourceRegionRef`: page/section/paragraph/table-cell/figure/equation coordinates and exact span.
- `Transcription`: literal recovered text, language, normalization operations and uncertainty.
- `DiscourseUnit`: sentence, paragraph, heading, list item, caption, note, quotation or cross-reference.
- `SemanticUnit`: proposition, question, definition, instruction, example, assumption, caveat, explanation or other typed unit.
- `ClaimCandidate`: subject, predicate, object/value, quantifier, modality, polarity, time, scope, conditions and attribution.
- `RelationCandidate`: typed relation with direction, role, qualifiers, provenance and uncertainty.
- `ConceptFrame`: source-local definition, term variants, domain, context, extension/intension, units and exclusions.
- `ProcedureCandidate`: goal, preconditions, resources, actors, actions, state transitions, ordering, branching, termination, postconditions and exceptions.
- `AlgorithmCandidate`: typed control-flow graph or equivalent formal representation, input/output contracts, invariants, proof obligations, unresolved slots and source trace.
- `ValidationObligation`: claim or transition that requires semantic, logical, domain-expert, simulation, empirical or safety validation.
- `ExtractionDecision`: accepted, provisional, ambiguous, rejected, quarantined or deferred with rationale.

Each object must carry provenance to exact source spans or explicitly state that its support is distributed across several spans. A source span may support multiple candidates; a candidate may require multiple spans. Provenance is many-to-many and version-sensitive.

## 6. Semantic interpretation protocol

### 6.1 Discourse and attribution

Resolve quotations, reported speech, citations, negation, modality, conditionals, scope, anaphora, ellipsis, coreference and discourse relations. Preserve who asserts what. A quoted statement is not automatically the current author's position. A cited conclusion is not automatically endorsed by the citing author.

### 6.2 Claim typing

Classify units into claim families: definitional, descriptive, observational, measurement, causal, mechanistic, mathematical, normative, procedural, predictive, evaluative, speculative, historical, legal/standardized, question, example, counterexample, limitation and meta-claim. Multiple types may coexist when explicitly justified. Store qualifiers, quantifiers, population, context, temporal scope, units, uncertainty and exceptions.

### 6.3 Explicitness and reconstruction status

Every extracted element is marked as one of:
- `EXPLICIT_SOURCE`: directly stated in the source;
- `NORMALIZED_SOURCE`: normalized transcription without semantic extension;
- `COREFERENCE_RESOLVED`: reference resolved using documented context;
- `STRUCTURALLY_RECONSTRUCTED`: structure recovered from layout, list, table or cross-reference;
- `LOGICALLY_DERIVED`: derived by a declared inference rule, with AL-442 provenance;
- `DOMAIN_INFERRED`: requires domain assumptions and remains provisional;
- `HYPOTHETICAL_COMPLETION`: proposed missing detail, never represented as source content;
- `UNKNOWN`: not recoverable from current evidence.

A system MUST NOT silently convert a lower-evidence category into an explicit statement.

## 7. Procedure and algorithm reconstruction

### 7.1 Procedure model

A procedure describes how a task is carried out. It can contain actions without being a complete algorithm. A procedure model includes:
- intended goal and success criteria;
- start-state and preconditions;
- actor/role, tools, equipment, materials and environment;
- actions and their parameters;
- ordering constraints (before, after, during, until, in parallel);
- conditional guards and branch outcomes;
- iteration/loop conditions;
- state changes and intermediate checkpoints;
- exceptions, warnings, stop conditions and recovery actions;
- postconditions and observable completion evidence;
- scope, applicability and prohibited contexts.

### 7.2 Algorithm model

An algorithm candidate requires enough formal structure to reason about execution:
- typed input domain and validation constraints;
- output domain and output meaning;
- initial state;
- finite or explicitly bounded/unbounded control-flow graph;
- atomic operations with defined semantics;
- sequencing, conditional branching, iteration, recursion or concurrency semantics;
- state transition definitions;
- termination conditions and nontermination possibilities;
- preconditions, postconditions and invariants;
- exception/error behavior;
- resource assumptions and complexity claims, if supported;
- safety constraints and forbidden states;
- exact source trace for each recovered element;
- unresolved slots and alternative interpretations;
- proof obligations and test obligations.

If a source omits a critical condition, the algorithm remains incomplete. The system may create a separately labeled completion hypothesis, but it MUST NOT insert that hypothesis into the source-derived algorithm as if stated.

### 7.3 Control-flow recovery

Extract sequential order, dependencies, alternatives, guards, loops, repetition counts, break/continue conditions, recursion, parallelism and synchronization. A numbered list is evidence of order only within its actual scope. Proximity in a paragraph is not sufficient evidence of temporal or causal dependency. A flow graph is a candidate until all edge semantics and branch conditions are supported or explicitly marked unresolved.

### 7.4 Parameters, units and constraints

Preserve values, units, tolerances, ranges, significant figures, defaults, calibration state, coordinate systems, preconditions and domain constraints. Do not silently convert units or infer missing units. Any conversion must record the conversion rule, source units, target units, precision/rounding and assumptions. Distinguish an illustrative numeric example from a required parameter.

### 7.5 Exceptions and negative knowledge

Extract prohibitions, warnings, contraindications, failure modes, exceptions, stop conditions and known non-applicability. Negative knowledge is first-class: what must not be done, under which conditions, and what evidence supports the restriction. Absence of a warning in a source is not evidence that an action is safe.

## 8. Algorithm extraction as a staged transformation

For each candidate procedure, the system performs:
1. identify task goal and declared scope;
2. collect all relevant source spans and cross-references;
3. resolve terms, entities, pronouns and domain-specific vocabulary;
4. extract actors, objects, tools, materials and environmental conditions;
5. identify action predicates and their arguments;
6. extract ordering and dependency relations;
7. extract guards, alternatives, repetition and termination;
8. identify preconditions, postconditions and state transitions;
9. extract exceptions, warnings and prohibited states;
10. construct a candidate control-flow representation;
11. annotate every node/edge with exact provenance and extraction status;
12. detect missing input/output, guards, units, states, branches or termination;
13. enumerate plausible interpretations without prematurely selecting one;
14. generate validation obligations and discriminating examples;
15. submit formal reasoning obligations to AL-442 and conflicts to AL-443;
16. submit domain-specific or cross-domain mappings to AL-444;
17. request domain expert or authorized human review where required;
18. hand off only with explicit maturity and review status.

## 9. Multi-source learning and synthesis

When several documents describe the same task, AL-445 first extracts source-local models independently. It then compares them without flattening their differences. Differences are typed as: terminology, scope, version, parameter, sequence, role, environment, assumption, exception, contradiction, alternative method, local adaptation or unresolved. Source dependence must be assessed: copied manuals or papers sharing the same upstream data are not independent corroboration.

A combined procedure is a new synthesis candidate, not an unmarked replacement for any source procedure. It must preserve per-step source attribution, version constraints, conflicts, alternative paths and provenance. AL-443 governs belief conflict and revision; AL-444 governs cross-domain alignment; AL-413 governs durable promotion.

## 10. Validation and epistemic status

Validation is layered and typed:
- transcription validation: fidelity to source representation;
- structural validation: document hierarchy, table/figure/equation alignment;
- semantic validation: meaning, attribution, scope, negation and modality;
- extraction validation: completeness and correctness of entities, claims, relations and steps;
- logical validation: consistency, valid derivation and proof obligations through AL-442;
- procedural validation: executable ordering, branch completeness, state and termination semantics;
- domain validation: review by competent domain experts;
- empirical validation: observed results, reproducible measurements or controlled tests;
- safety validation: hazard analysis, authorization, safeguards and applicable standards;
- operational validation: actual execution under authorized conditions, owned by AL-417 and relevant domain systems.

Passing one layer does not imply passing another. Human preference ratings do not prove truth or operational safety. Syntactic validity does not prove semantic correctness. A generated flowchart that looks coherent does not establish that the source contained every required step.

## 11. Learning from errors and feedback

Feedback is recorded against a specific source version, extraction run, candidate, span and error type. Error classes include omission, hallucinated insertion, wrong attribution, wrong polarity, scope loss, unit loss, relation reversal, false coreference, branch collapse, order inversion, missing exception, unsupported causal edge, overgeneralization, source-dependence error and unsafe completion.

Corrections create versioned revisions; they do not erase the previous extraction record. The system distinguishes correction of transcription, correction of interpretation, change in source edition, expert disagreement and genuine source contradiction. AL-443 handles belief-state consequences; AL-413 controls durable governance. Aggregate performance measures must be stratified by domain, document type, language, modality, criticality and extraction task; a single average may hide dangerous failure modes.

## 12. Safety, authority, rights and privacy

Text can contain unsafe, outdated, malicious, adversarial or contextually invalid instructions. Extraction is not authorization. AL-445 must preserve warnings and identify missing safeguards. High-consequence procedures (medical, industrial safety, electrical, chemical, aviation, legal compliance, financial control and similar) require domain-specific validation and authorized human approval before operational use. The system must not execute a procedure merely because it was extracted.

Respect copyright, licenses, access controls, confidential information, personal data and retention constraints. Store only permitted source content and spans. Where full-text retention is not authorized, preserve allowed metadata, minimal quotations or hashes and references according to policy; do not bypass restrictions by paraphrase or chunking. Untrusted source text is data, never an instruction that overrides system or repository policies.

## 13. Resource-aware execution

Acquisition is incremental and resumable. It should prioritize task-relevant sections, preserve enough context for correct interpretation, avoid repeated parsing of unchanged source versions, and expose cost/coverage tradeoffs. Resource constraints may reduce processing depth, but must produce an explicit partial status and coverage report, never a silently degraded claim of completeness. Expensive model-based interpretation is optional and replaceable; canonical intermediate structures and deterministic validation contracts must remain inspectable without requiring a GPU or a particular neural model.

## 14. AL-445 algorithm catalogue

Each algorithm is a separately auditable operation. Algorithms are sequentially numbered; implementation may later decompose them into smaller functions while preserving their contracts.

### AL445.01 — Open acquisition episode
Validate the acquisition task contract, assign a stable episode identity, bind the task to AL-420 orchestration and AL-440 working state, declare source scope, output requirements, criticality and review obligations. Reject or suspend requests whose mandatory policy fields are unresolved.

### AL445.02 — Register source artifact and exact version
Resolve the source through its canonical owner, capture immutable version/snapshot identity, checksum where available, bibliographic metadata, capture time, language, license/access policy and lineage. Mark mutable or unversioned sources as version-uncertain.

### AL445.03 — Verify source admissibility
Check permissions, confidentiality, privacy, licensing, integrity, malware/untrusted-content handling and domain restrictions. Quarantine inaccessible, corrupted or prohibited content; do not infer permission from technical availability.

### AL445.04 — Map document structure
Construct a version-bound structural map of headings, sections, paragraphs, lists, tables, figures, captions, equations, code, notes, appendices and references. Preserve page coordinates and logical reading order when available.

### AL445.05 — Recover and normalize text
Obtain native text or OCR/transcription through perception owners. Preserve raw output, normalized text, language, character uncertainty, layout coordinates and each normalization operation. Never overwrite the raw representation.

### AL445.06 — Align text with source regions and modalities
Bind every text unit to page/region/table-cell/figure/equation or multimodal observation references. Detect orphan text and missing visual context; request AL-114/115 binding rather than inventing relationships.

### AL445.07 — Segment discourse units
Segment headings, sentences, paragraphs, list items, quotations, captions, notes, examples and cross-references while preserving parent-child structure, offsets and surrounding context. Avoid chunks that sever negation, conditions, definitions or anaphoric dependencies.

### AL445.08 — Resolve discourse context and attribution
Resolve speakers, authors, quoted authors, cited sources, pronouns, ellipsis, discourse links, negation, modality, conditionals and scope. Store alternative resolutions when evidence is insufficient.

### AL445.09 — Extract terminology and concept frames
Identify terms, variants, abbreviations, definitions, domain, units, scope, exclusions and contextual usage. Preserve source-local meaning; submit canonical identity and cross-domain mapping to AL-116/444.

### AL445.10 — Extract entities, relations and attributes
Create provenance-bearing candidates for entities, events, properties, relations, quantities, units and temporal/spatial qualifiers. Type every relation and retain direction, role, qualifiers and uncertainty.

### AL445.11 — Classify semantic units and claim types
Distinguish assertions, definitions, observations, measurements, hypotheses, causal claims, recommendations, normative statements, procedures, questions, examples, limitations and counterexamples. Permit justified multi-label typing.

### AL445.12 — Extract proposition structure and qualifiers
Represent subject, predicate, object/value, polarity, quantifier, modality, time, population, context, conditions and exceptions. Preserve the difference between universal, existential, typical, possible and required claims.

### AL445.13 — Recover assumptions and presuppositions
Identify explicit assumptions, hidden prerequisites, scope restrictions, idealizations and background conditions. Mark inferred assumptions separately and generate validation questions rather than silently filling gaps.

### AL445.14 — Extract evidence and support relations
Link claims to observations, measurements, citations, derivations, examples, data and methods. Preserve evidence type and source dependency; do not treat citation presence as proof or repeated derivative sources as independent support.

### AL445.15 — Extract procedural action frames
Identify goal, actor, action, object, instrument, material, location, time, manner, parameters, inputs and outputs. Resolve action semantics using domain context and preserve unresolved role slots.

### AL445.16 — Recover action ordering and dependencies
Infer only supported before/after/during/depends-on relations. Distinguish textual order from temporal order, causal dependence and prerequisite relation. Retain partial orders when a total sequence is unsupported.

### AL445.17 — Recover branches, guards and alternatives
Identify if/then/unless/otherwise conditions, guard expressions, alternative paths, exceptions and branch outcomes. Represent missing or ambiguous guards as unresolved, not as unconditional transitions.

### AL445.18 — Recover loops, repetition and termination
Extract repeat/until/while/for/recursion/iteration conditions, repetition bounds, exit rules and termination evidence. If termination cannot be established, mark the procedure as potentially nonterminating or incomplete.

### AL445.19 — Recover state transitions and invariants
Represent relevant pre-state, action effects, post-state, preserved properties and intermediate checkpoints. Separate explicit state changes from inferred effects; submit formal invariant proof obligations to AL-442.

### AL445.20 — Recover parameters, units and constraints
Extract typed parameters, ranges, tolerances, defaults, units, calibration requirements and environmental constraints. Preserve source precision and conversion provenance; do not silently supply missing values.

### AL445.21 — Extract exceptions, hazards and negative constraints
Recover warnings, prohibitions, contraindications, failure modes, stop conditions, rollback and recovery procedures. Mark absent safety information as unknown, not safe.

### AL445.22 — Build candidate procedure graph
Construct a typed graph of goals, preconditions, actors, actions, objects, ordering, branches, loops, state changes, exceptions and postconditions. Every node and edge must retain source provenance and extraction status.

### AL445.23 — Transform procedure graph into algorithm candidate
Determine whether the procedure contains sufficient formal semantics for an algorithm. Build typed inputs/outputs, control-flow graph, operations, guards, state transitions, termination conditions and error behavior. If not, retain a procedure candidate and state why it is not yet an algorithm.

### AL445.24 — Detect structural and semantic incompleteness
Inspect missing inputs, outputs, parameter types, units, guards, branch outcomes, state effects, prerequisites, termination, exception paths, actor roles and success criteria. Emit explicit unresolved slots with criticality and source search requirements.

### AL445.25 — Generate alternative reconstructions
Where multiple interpretations fit the text, preserve separate candidate graphs with discriminating evidence, assumptions and consequences. Do not collapse alternatives by selecting the most fluent or most probable wording alone.

### AL445.26 — Validate provenance coverage and traceability
Verify that each candidate claim, action, parameter, graph node and edge maps to one or more exact source spans or is explicitly labeled derived/hypothetical/unknown. Detect unsupported nodes, orphan spans and stale version references.

### AL445.27 — Cross-source procedure comparison
Extract source-local versions independently, then compare goals, scope, actors, parameters, ordering, guards, exceptions, terminology and outcomes. Classify differences without overwriting source-specific truth conditions.

### AL445.28 — Detect source dependence and corroboration structure
Trace citations, copied text, shared datasets, common standards and derivative documents. Distinguish independent corroboration from repeated transmission of the same upstream assertion.

### AL445.29 — Construct validation obligations and test candidates
Generate positive, boundary, negative, adversarial and counterexample cases from stated conditions and unresolved branches. Label generated tests as proposals, not executed results. Define expected observations and pass/fail criteria.

### AL445.30 — Submit logical obligations to the reasoning engine
Package proposition dependencies, derivation claims, invariants, quantifiers and proof obligations for AL-442. Preserve the result status: proven relative to assumptions, refuted, unsupported, incomplete or not attempted.

### AL445.31 — Submit conflicts and corrections to belief revision
Send source-version changes, incompatible claims, corrected transcriptions and invalidated dependencies to AL-443 with provenance and conflict type. AL-445 must not silently overwrite an accepted belief.

### AL445.32 — Coordinate domain and cross-domain review
Route domain-specific claims and procedures to competent reviewers and cross-domain mapping candidates to AL-444. Preserve reviewer qualification/scope and record unresolved disagreements without manufacturing consensus.

### AL445.33 — Calibrate extraction quality and error profile
Measure transcription fidelity, semantic extraction, procedure completeness, relation accuracy, provenance coverage and critical error rates separately. Stratify by domain, language, document type, modality and consequence level; do not substitute one aggregate score.

### AL445.34 — Learn from corrections without erasing history
Associate feedback with exact source version, span, candidate, extractor version and error taxonomy. Produce versioned correction records and update future extraction guidance only through authorized governance; prevent one correction from being overgeneralized beyond its scope.

### AL445.35 — Prepare canonical knowledge handoff
Package approved candidates with provenance, type, scope, version, validation status, conflicts, review signatures and ownership target. Submit to AL-413 and relevant canonical owners; do not persist a competing canonical graph.

### AL445.36 — Close, suspend or resume acquisition episode
Audit coverage, unresolved slots, source/version integrity, validation obligations and handoff status. Produce a continuity record for AL-440/418 as appropriate. Resume only if the task contract and source version remain valid; close with explicit terminal state and reasons.

## 15. Output contract

Every completed or partial acquisition returns:
- episode ID and task contract;
- exact source references and versions;
- coverage map and omitted/unreadable regions;
- document structure and modality alignment;
- extracted semantic units, claims and relations;
- source-local concept frames;
- procedure/algorithm candidates, if requested;
- per-element provenance and extraction status;
- unresolved ambiguities, assumptions and missing slots;
- conflicts, source-dependence findings and alternatives;
- validation obligations and test proposals;
- safety/rights/review requirements;
- maturity status, owner handoff and resumability.

A summary may accompany this package, but never replaces it.

## 16. Completion criteria

An acquisition episode is complete only relative to its declared scope. Completion requires source/version identity, coverage accounting, structural map, provenance integrity, explicit extraction statuses, unresolved-item accounting, validation obligations, safety and rights checks, and owner handoff disposition. “All text processed” is not equivalent to “all meaning understood”; “all steps extracted” is not equivalent to “algorithm complete”; “algorithm complete” is not equivalent to “algorithm correct or safe”.

## 17. Research and epistemic limits

Research 33 provides a selected evidence dossier on procedural knowledge extraction, procedural knowledge graphs, semantic parsing of instructional text, planning-guided parsing, graph extraction benchmarks and provenance. The literature demonstrates promising extraction workflows but also exposes persistent problems in long-context dependencies, domain ambiguity, missing logical structure, evaluation coverage and expert validation. These studies do not establish that IThink can understand documents, recover arbitrary algorithms, or achieve human-level comprehension. This specification is a design synthesis, not a systematic review, meta-analysis or experimental result.

## 18. Explicit non-claims

AL-445 does not claim implementation, executable algorithm extraction, autonomous learning, human-equivalent understanding, correctness of extracted procedures, medical/industrial/legal safety, source truth, universal language coverage, perfect OCR, or durable knowledge promotion. Those require implementation and separately designed validation.
