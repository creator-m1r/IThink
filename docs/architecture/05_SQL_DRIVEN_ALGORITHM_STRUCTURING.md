# SQL-driven algorithm passport structuring

**Contract:** ALG-STRUCT-001  
**Version:** 1.0.0  
**Status:** Implemented in source; local execution NOT_STARTED.  
**Scope:** deterministic mapping of reviewed document sections into provisional, versioned algorithm-passport candidates.

## 1. Design objective

The algorithm knowledge model must grow by adding SQL data, not by adding algorithm-specific PHP classes or switch/case branches. PHP provides generic operations; SQL stores profile definitions, field definitions, aliases, candidate content and provenance.

The existing normalized tables \`memory_algorithms\`, \`memory_skills\`, \`memory_records\`, \`memory_evidence\`, \`memory_record_sources\` and \`memory_relations\` remain the future typed knowledge destination. This stage does not create duplicate active-algorithm or skill tables.

## 2. Migration 004

\`database/schema/004_memory_structuring.sql\` creates:

- \`memory_structuring_profiles\`: immutable profile key/version and target record type;
- \`memory_structuring_field_definitions\`: field key, display label, value kind, completeness requirement and ordering;
- \`memory_structuring_heading_aliases\`: normalized source heading → field key mappings;
- \`memory_structured_candidates\`: append-only candidate snapshots, profile/parser versions and completeness report;
- \`memory_structured_candidate_fields\`: ordered field occurrences with exact source extraction IDs and hashes.

The initial SQL-seeded profile is \`algorithm_passport@1.0.0\`. It defines purpose, scope, inputs, preconditions, steps, branches, states, outputs, termination, errors, constraints, assumptions, validation, evidence, counterexamples and dependencies.

The registry is deliberately data-driven. Adding a heading alias or a new profile version does not require changing the parser implementation. Existing profile versions and rows are immutable; changes require a new profile version and new rows.

## 3. Source review gate

Only extraction rows whose latest append-only human review decision is \`ACCEPTED_FOR_STRUCTURING\` can contribute fields. \`REJECTED\`, \`NEEDS_REVISION\` and \`DEFERRED\` do not contribute. A later review decision changes the set of accepted source spans and therefore creates a new candidate identity/revision; old candidates remain intact.

The repository independently rechecks the latest review decision both before validation and again inside the candidate write transaction, preventing a review change between preflight and persistence.

The repository independently rechecks:
- source document ID and version;
- source content SHA-256;
- extraction belongs to that exact document version;
- latest review decision;
- field key and value kind exist in the selected SQL profile;
- field text exactly equals the body derived from the reviewed source span;
- field SHA-256.

## 4. Candidate model and revisions

Candidate ID is deterministic from the exact document/version, profile/version and the sorted fingerprint of every algorithm-section extraction's latest review state (including UNREVIEWED). Candidate revision is a monotonically increasing number per document version and profile version. Thus a new acceptance, rejection, deferral or revision decision produces a new candidate snapshot even when the mapped field set happens to remain unchanged.

The candidate stores:
- parser key/version;
- source content hash;
- candidate status \`CANDIDATE\`;
- field counts and missing required profile fields;
- exact source extraction IDs for every field occurrence;
- heading path, value kind, raw value text and SHA-256.

Repeated structuring of the same accepted source-span set is idempotent. A changed accepted source-span set creates a new immutable candidate revision. Neither candidates nor fields may be updated or deleted.

## 5. Meaning of completeness

\`complete_by_profile_definition\` means only that every field marked required in the SQL profile has at least one mapped source section. It does NOT mean:
- that the content is complete in a scientific or engineering sense;
- that the statements are true;
- that the procedure is logically consistent;
- that steps are executable or safe;
- that the algorithm passed testing;
- that the candidate may be promoted or executed.

Every candidate explicitly carries \`semantic_validation=NOT_PERFORMED\`, \`scientific_verification=NOT_PERFORMED\` and \`execution_authorized=false\`.

## 6. Current parser boundary

\`AlgorithmPassportStructurer\` maps reviewed Markdown section headings to SQL-defined fields and preserves each field body without paraphrasing. It does not yet decompose numbered prose into operation nodes, parse if/else branches, construct a state-transition graph, resolve variables, infer data types, prove termination, or evaluate evidence.

Unknown headings are reported as unmapped, not discarded from the original source. Unreviewed extraction IDs are reported separately. Multiple occurrences of the same field are retained as ordered occurrences.

## 7. Manual command

After document import and section extraction, review eligible sections in SQL through the repository review API. Then run:

\`\`\`bash
cd AGI_php
php bin/memory-structure-algorithm.php <document_id> <document_version>
\`\`\`

Optional arguments select profile key and profile version. The command creates only a provisional candidate. It does not populate \`memory_algorithms\`, activate skills, or authorize execution.

## 8. Next required layers

1. A generic operation-node registry for atomic actions, expressions, conditions, branches, state updates, loops, exits and error transitions.
2. SQL-backed node and edge records with exact source-span provenance.
3. Static structural validation: unresolved targets, unreachable nodes, missing branch alternatives, invalid references, inconsistent variable declarations.
4. Evidence assessment and counterexample registry.
5. Human review and explicit typed-record promotion into the existing \`memory_algorithms\` / \`memory_skills\` projections.
6. Separate execution-safety policy and sandboxed test harness; no candidate is executable by default.

## 9. Execution and validation status

No local SQLite import, parser run, PHP lint or test run is claimed. EXP-95 remains NOT_STARTED. GitHub Actions (CL) must not be used without explicit owner approval.
