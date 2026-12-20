# SQL Semantic Knowledge Learning and World Model

**Contract:** SELFLEARN-SQL-001  
**Version:** 1.0.0  
**Status:** specification L1; implementation NOT_CLAIMED.  
**Parent:** AL-AR04-243  
**Predecessors:** SQL Memory Core; migrations 001–006; document ingestion, extraction, algorithm passport, operation graph and expression AST.

## 1. Purpose and boundary

This document specifies the next persistent SQL layer after document capture and structural algorithm candidates. Its purpose is to let the unified IThink runtime store source-grounded semantic learning results as typed, versioned, queryable records.

It does not claim that migrations 001–006 already provide semantic entity, claim, relation, concept, evidence, hypothesis or world-model tables. It does not authorize automatic execution, code mutation, model-weight updates or unreviewed promotion.

## 2. Design rules

1. SQL is the durable source of truth for structured long-term knowledge.
2. PHP contains generic algorithms and transaction mechanics; subject vocabularies and configurable profiles are SQL data.
3. Source documents and document versions remain immutable.
4. Semantic records are append-only. Corrections create revisions and explicit supersession/retraction events.
5. Every extracted record links to one or more exact source spans or declares a non-source origin.
6. Entities are distinct from mentions; claims distinct from evidence; relations distinct from co-occurrence; hypotheses distinct from admitted knowledge.
7. Registry definitions are versioned. Existing registry rows are not silently edited.
8. All related writes and audit events are atomic.
9. Derived search/world-model projections are rebuildable and never replace primary records.
10. Unknown and unresolved states are first-class values.

## 3. Proposed logical tables

The following are logical contracts. Physical names and exact DDL must be checked against the existing schema before migration 007 is authored.

### 3.1 Learning orchestration

- `memory_learning_episodes`: episode ID, trigger, source set, status, runtime context version, started/finished timestamps, idempotency key, final report.
- `memory_learning_stage_runs`: episode, stage key/version, input references, output references, status, warnings, errors, start/end timestamps, checkpoint key.
- `memory_learning_checkpoints`: episode, stage, cursor/offset, immutable input version, partial result hash, resume status.
- `memory_learning_profiles`: profile key/version, language/domain, enabled extractors, validation policy, resource budget and registry versions.
- `memory_learning_feedback`: outcome, correction, user/expert review, observed error, evidence reference and affected episode.

### 3.2 Source-grounded semantic records

- `memory_semantic_extractions`: extractor identity/version, source document/version, extraction ID, exact byte range, excerpt hash, context range, extraction status.
- `memory_entity_types`: versioned type vocabulary, parent type, constraints and description.
- `memory_entities`: stable entity identity, type, canonical label, lifecycle status; no mutable factual description blob.
- `memory_entity_mentions`: mention text, normalized form, source span, candidate entity links, resolution status and context.
- `memory_entity_attributes`: entity, attribute key, typed value/reference, valid-time interval, recorded-time interval, provenance and revision.
- `memory_concepts`: stable concept identity, concept family and lifecycle status.
- `memory_concept_definitions`: definition text, discipline/context, author/source, valid-time interval, version and review state.
- `memory_claims`: atomic proposition, subject/predicate/object or typed proposition payload, polarity, modality, quantifier, temporal/spatial scope, status.
- `memory_claim_sources`: claim-to-source-span links, extraction method and directness classification.
- `memory_relations`: typed directed relation between typed endpoints, polarity, modality, context, valid-time interval and provenance.
- `memory_evidence_items`: evidence type, method, data/artifact reference, independence group, quality metadata and provenance.
- `memory_claim_evidence`: claim/evidence relationship such as supports, contradicts, qualifies, limits or contextualizes.
- `memory_hypotheses`: hypothesis, predicted observations, falsification conditions, competing hypotheses and status.
- `memory_algorithm_candidates`: goal, scope, preconditions, postconditions, candidate status, parser/profile version and provenance.
- `memory_algorithm_candidate_components`: ordered operations, conditions, loops, exceptions, variables, returns, unknown components and exact source spans.
- `memory_algorithm_candidate_edges`: typed control/data/state/exception relationships with source provenance.
- `memory_knowledge_decisions`: append-only admission, quarantine, rejection, supersession and retraction decisions, decision rule/version and rationale.
- `memory_world_model_revisions`: proposed projection revision, parent revision, source record set, deterministic build manifest and hash.
- `memory_world_model_revision_items`: typed records included/excluded, inclusion reason, status and provenance.
- `memory_knowledge_dependencies`: directed dependency between derived records and their inputs, with dependency type and version.
- `memory_knowledge_audit_events`: append-only event chain for all writes and decisions.

### 3.3 Versioned registries

At minimum:
- entity type registry;
- relation type registry;
- claim/predicate type registry;
- attribute type registry;
- semantic role registry;
- extraction class registry;
- provenance/directness registry;
- epistemic status registry;
- algorithm component and control-edge registries;
- evidence type and evidence relation registries;
- admission decision registry;
- language and domain profile registry.

Registry rows have stable keys, immutable versions, definitions, effective intervals and migration provenance. PHP code must not maintain a second competing hardcoded subject vocabulary.

## 4. Typed value representation

Every typed value must carry a declared type key and a representation that can be validated against it. Values include text, integer, decimal, boolean, date/time, interval, unit-bearing quantity, entity reference, concept reference, structured record and unknown.

A value with unknown type is retained as unknown. Numeric values must not silently lose units, precision, sign, range or uncertainty. Dates must preserve timezone/precision where known. Entity references must resolve to a persistent entity ID or remain explicitly unresolved.

## 5. Bitemporal and contextual semantics

Where facts can change, store both:
- valid time: when the proposition applies in the modeled world;
- transaction/recorded time: when IThink learned or recorded it.

Unknown time is not replaced with the ingestion timestamp. Context includes domain, jurisdiction, measurement conditions, population/system, operating regime, scale and other source-grounded qualifiers. Two claims that appear contradictory may both be valid under different contexts or time intervals.

## 6. Source provenance contract

For each semantic component:
1. source document and immutable version must exist;
2. extraction must belong to that exact document/version;
3. start/end offsets must be within the immutable document;
4. excerpt bytes and SHA-256 must match the source;
5. extraction/parser/profile versions must be stored;
6. origin class must distinguish explicit, implied, reconstructed, synthesized and externally supplied;
7. any derived record must link to all parent records used;
8. source withdrawal or correction creates a review event and dependency traversal, not deletion.

No record may claim direct source support when it was produced only by model inference.

## 7. Entity resolution

Entity resolution creates candidate links before committing identity decisions. A candidate comparison may use canonical name, aliases, type compatibility, attributes, temporal continuity, spatial context, relations and source provenance.

Resolution outcomes:
- `MATCH_CONFIRMED`;
- `MATCH_REJECTED`;
- `POSSIBLE_MATCH`;
- `AMBIGUOUS`;
- `INSUFFICIENT_INFORMATION`;
- `NEW_ENTITY_CANDIDATE`.

A merge is a separately audited identity operation with reversible alias/redirect history and a dependency-impact report. Distinct entities must not be merged because they share a name. Similarity scores are retrieval signals, not proof of identity.

## 8. Relation and claim semantics

A relation record must define source endpoint, target endpoint, relation type, direction, polarity, modality, context, valid time and evidence. Symmetric relations must be explicitly declared symmetric by the registry; PHP must not infer symmetry from a label.

A claim must preserve negation, modality (possible/necessary/required/observed/reported), quantifier, conditions, exception scope and attribution. Quoted claims retain the distinction between the source author and the cited speaker. Claims from dependent sources must not be counted as independent evidence.

## 9. Algorithm candidate representation

Algorithm candidate components reuse the established graph and typed AST contracts where applicable. They additionally require semantic role and extraction status. Each component stores:
- component key and kind;
- order and parent;
- operation/condition semantics;
- input/output variable references;
- branch labels and loop boundaries;
- precondition/postcondition references;
- exception/recovery behavior;
- source extraction and exact span;
- directness class and unresolved fields.

A structurally valid candidate remains non-executable. Execution authorization belongs to a separate policy and sandbox contract. Algorithm admission requires semantic fidelity checks, contract verification, counterexamples and independent reconstruction appropriate to its risk.

## 10. Transaction and idempotency requirements

A semantic write transaction must:
1. verify immutable source/version and extraction references;
2. recheck current review/admission preconditions;
3. validate registry version and typed values;
4. insert primary semantic records;
5. insert source and dependency edges;
6. append audit events;
7. update only rebuildable projections or mark them dirty;
8. commit all or roll back all.

Idempotency key must include source version, extractor key/version, profile version, registry versions and deterministic input identity. A changed extractor or profile creates a new extraction revision. Concurrent writers must use unique constraints and deterministic conflict handling. No partial semantic graph may be visible after transaction failure.

## 11. World model projection

The world model is a deterministic projection over admitted records under a named policy version. It must retain links back to source claims and evidence. It must support context/time-specific queries and return conflicting alternatives where they remain unresolved.

A projection build manifest includes:
- parent projection revision;
- included record IDs and versions;
- admission policy version;
- registry versions;
- deterministic ordering rules;
- content hash;
- exclusions and reasons.

Projection rebuild must not rewrite source records. A retracted claim marks dependent projections for rebuild and dependent conclusions for review.

## 12. Retention, privacy and access control

The learning pipeline must respect source licensing, access restrictions, personal-data handling and deletion/retention obligations. Sensitive source content is not made globally searchable merely because it was ingested. Access policy is enforced at retrieval and projection boundaries. This contract does not grant permission to scrape, retain or redistribute restricted sources.

## 13. Migration strategy

Migration 007 must be designed only after inspecting migrations 001–006 and the current repository tree. It must:
- use additive schema changes;
- declare foreign keys and indexes;
- seed versioned registry rows idempotently;
- prevent update/delete of immutable records through repository contracts and, where feasible, SQL constraints/triggers;
- include rollback/backup instructions without destroying prior data;
- be tested against a fresh database and an existing database;
- avoid modifying historical migrations;
- avoid introducing JSON-only storage for normalized semantic entities/relations.

The migration must not be authored by guessing existing table names or columns. First implementation should be narrow and end-to-end: one source fragment → claim/entity/relation candidates → provenance → review state → SQL persistence → deterministic retrieval.

## 14. API boundaries (proposed)

- `LearningOrchestrator::startEpisode(array $request): array`
- `LearningOrchestrator::runStage(string $episodeId, string $stageKey): array`
- `LearningOrchestrator::resumeEpisode(string $episodeId): array`
- `SemanticExtractionRepository::storeExtraction(array $input): array`
- `EntityRepository::storeMention(array $input): array`
- `EntityRepository::resolveMention(string $mentionId, array $decision): array`
- `KnowledgeRepository::storeClaim(array $input): array`
- `KnowledgeRepository::storeRelation(array $input): array`
- `KnowledgeRepository::storeEvidence(array $input): array`
- `AlgorithmCandidateRepository::storeCandidate(array $input): array`
- `WorldModelRepository::buildRevision(array $manifest): array`
- `LearningAuditRepository::getEpisodeTrace(string $episodeId): array`

These are interface proposals, not claims that classes exist. Every method must validate input, preserve provenance, return explicit status and never promote records implicitly.

## 15. Acceptance requirements

The first executable slice is accepted only when:
- fresh and existing SQLite databases migrate successfully;
- duplicate ingestion is idempotent;
- source spans are byte-exact;
- entities and mentions remain distinct;
- ambiguous identity remains unresolved;
- relations preserve direction and type;
- claims preserve negation and attribution;
- failed writes leave no partial semantic records or missing audit events;
- every record can be traced to source/version/extractor;
- candidates are not silently admitted;
- world model projection is deterministic and rebuildable;
- all test results are produced locally and recorded;
- GitHub Actions are not invoked.

No implementation or test completion is claimed by this document.
