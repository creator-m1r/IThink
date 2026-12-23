# MIR Web / Rita transfer package

This directory preserves selected, source-grounded knowledge artifacts from the private repository `creator-m1r/mir_web`.

## Included source snapshots

| IThink path | MIR Web source | Source blob SHA | Meaning |
|---|---|---|---|
| `source/kb/05-adjectives.sql` | `Rita/kb/05-adjectives.sql` | `d0d47774c1206e19d1e2663723835b44c39b6afe` | Adjective and participle declension paradigms and forms |
| `source/kb/06-verbs.sql` | `Rita/kb/06-verbs.sql` | `525f1e178cf1c091bd15483323a4d6b32753f499` | Verb conjugation, tense, person, mood and participial forms |
| `source/kb/09-suffixes.sql` | `Rita/kb/09-suffixes.sql` | `62259a43d10d5f2233e4887159c3e0c4e00b3e2d` | Derivational suffixes and part-of-speech transitions |
| `source/kb/04-nouns.sql` | `Rita/kb/04-nouns.sql` | `7eb957294104178a3ea6b78de89729ecf36d62f0` | POS, noun paradigms, endings and a small lemma seed |
| `source/kb/11-roots.sql` | `Rita/kb/11-roots.sql` | `420fc75974b41168d0e8c8a161dd761845ed043c` | 182 word-root records, including engineering vocabulary |
| `source/kb/12-wf-models.sql` | `Rita/kb/12-wf-models.sql` | `c0b84023e545ed9d614bdcf0b6f8cef88cc791c7` | 8 word-formation models and 95 derivation relations |
| `source/kb/20-knowledge-schema.sql` | `Rita/kb/20-knowledge-schema.sql` | `09ed57c78acb14cdea30fe4f730f2ab85206cb02` | Basic entity/link/fact/book/formula schema |
| `source/kb/80-brain-schema.sql` | `Rita/kb/80-brain-schema.sql` | `e70a88f6abbb17804f394d30e5cfe040fd904d4b` | Full modern Rita brain schema (L/W/A/S/M/P sections) |
| `source/kb/91-brain-mind.sql` | `Rita/kb/91-brain-mind.sql` | `8033cc6baf611a3d53413d721cd6167150715036` | Cognitive routing, graph walk order, depth budgets and response constructions |
| `source/kb/21-artists.sql` | `Rita/kb/21-artists.sql` | `565085e3fd3e4e318fe80fdf4130fb176912c3d9` | Artist entities, biographical facts and movement relations |
| `source/kb/27-formulas.sql` | `Rita/kb/27-formulas.sql` | `eac69f6651d5f4977687ef972e66d4fe50b29eac` | Mathematics, physics and chemistry formula records |
| `source/kb/35-science-people.sql` | `Rita/kb/35-science-people.sql` | `a399cf6acabbc00d5c980ab96eace5beb3dba893` | Scientists, discoveries, years, fields and relations |
| `source/world/91-structure.sql` | `Rita/kb/world/91-structure.sql` | `f5cdab2f2500f2645492447ee90d8b3538d59664` | Structural relations: materials, atoms, particles, parts and essence |
| `source/world/94-quantities-time.sql` | `Rita/kb/world/94-quantities-time.sql` | `b70073ef07cf9dbf73b7ffb3d5994cfccdb51a9a` | Physical quantities, laws, SI units and temporal sequence |
| `source/world/95-problems.sql` | `Rita/kb/world/95-problems.sql` | `e7b25c23f12a1a9ea1085e98cee313d08ed1e09e` | Geometry, purchase, quantity traits, law explanations and answer frames |
| `source/contracts/layers.json` | `Rita/contracts/layers.json` | `cc236216afe8c0e493f6da2b5a592b6586e59208` | Rita brain layer dependency contract |

All 33 SQL files, the layer contract and the world regression-probe JSON are byte-exact copies: target Git blob SHA equals source Git blob SHA. They are reference artifacts, not IThink migrations. Their original `rita_*` SQL statements must not be executed against the IThink Memory Core database.

## Additional source snapshots (2026-12-20)

| `source/kb/00-schema.sql` | `Rita/kb/00-schema.sql` | `bf633ebddf776af4c0b2647eab8dfcd1688d0064` | legacy base schema and initial knowledge tables |
| `source/kb/01-modes-schema.sql` | `Rita/kb/01-modes-schema.sql` | `4f12900df1921cb82d4eab94a029b1e2cbab3f22` | mode, funnel, requirement and dialog tables |
| `source/kb/02-talk-schema.sql` | `Rita/kb/02-talk-schema.sql` | `7d9202005a2df31ae145de8b7785700a3596fdc6` | dialogue acts, replies and self-description tables |
| `source/kb/03-grammar-schema.sql` | `Rita/kb/03-grammar-schema.sql` | `5dd3b404efd676b473dbc7223c009c373c08b994` | morphology, grammemes, paradigms and semantic grammar schema |
| `source/kb/07-pronouns-numerals.sql` | `Rita/kb/07-pronouns-numerals.sql` | `a8d155e876df5bd4b77d8526400eb4348575213f` | pronouns, numerals, adverbs and function-word paradigms |
| `source/kb/08-prefixes.sql` | `Rita/kb/08-prefixes.sql` | `0045f45d1f856cb66e205868206a7312db50c250` | Russian derivational prefixes and semantic functions |
| `source/kb/10-language.sql` | `Rita/kb/10-language.sql` | `4381fbe22fac46262046ee73bddfda705597fe85` | RCL command vocabulary, parameter types and examples |
| `source/kb/14-engineering-lexicon.sql` | `Rita/kb/14-engineering-lexicon.sql` | `71eaea6ed0a8bbb9574df24527147fa1ef5e3bc2` | engineering terms, parts, operations, parameters and materials |
| `source/kb/15-semantic-roles.sql` | `Rita/kb/15-semantic-roles.sql` | `e778891ad83ce3b4e98a77aa1de0783d669f9a53` | semantic roles and concept-to-role hints |
| `source/kb/15-sketch.sql` | `Rita/kb/15-sketch.sql` | `46a180d91e58229125f6c8b33df355e0a5f45fe4` | sketching commands and scene data |
| `source/kb/16-patterns-frames.sql` | `Rita/kb/16-patterns-frames.sql` | `89c8a1eba26ea660641db7f57686d9cf24394152` | sentence patterns and command semantic frames |
| `source/kb/16-rcl-features.sql` | `Rita/kb/16-rcl-features.sql` | `a23fa99aae31998e2e48a887924da1e82a58c228` | RCL feature and slot definitions |
| `source/kb/17-assembly.sql` | `Rita/kb/17-assembly.sql` | `c7d2ba2bdcb88ce5649526726b8fd072a1d1246c` | assembly components and face-mating commands |

The general OpenCorpora-derived lexicon SQL and the large stress dictionary remain excluded pending license/provenance review. Other SQL files are inventoried but not yet curated for transfer.

## World model snapshots (2026-12-20)

| IThink path | MIR Web source | Source blob SHA | Meaning |
|---|---|---|---|
| `source/world/00-domains.sql` | `Rita/kb/world/00-domains.sql` | `d134c8d2d8559a4de7198650b549dd0d2967e93b` | domain hierarchy and world-domain membership |
| `source/world/90-links.sql` | `Rita/kb/world/90-links.sql` | `62af95c8f83baf8ec88f141aa0e9c4c505fe8180` | causal lineage links across world domains |
| `source/world/92-foundation.sql` | `Rita/kb/world/92-foundation.sql` | `939fdcc6339f1eb03cc3ff120dbede843f60dab9` | foundational concepts, relations, essence and events |
| `source/world/93-essence.sql` | `Rita/kb/world/93-essence.sql` | `6b793dd81f5409ae2272794475c7106073faec69` | essential traits for root and frequent world concepts |
| `source/world/zzzz-lw-botany-9-fixes.sql` | `Rita/kb/world/zzzz-lw-botany-9-fixes.sql` | `bda9804c967d06c7ba0a7dffc38e0f25c21d75d2` | late correction operations for a botany world dataset |
| `source/world/probes-94.json` | `Rita/kb/world/probes-94.json` | `7d51fe645240a28a54763e2bb4dfe196575f5486` | Regression probes for physical quantities, laws and temporal relations |

Some world SQL contains DELETE/REPLACE operations. These are preserved as source text only and must never be executed in IThink.

## Complete source inventory

`SOURCE_INVENTORY.json` records the full non-truncated Git tree under `Rita/kb`: **3,741 files and 134 directories** (3,875 entries including the root). It stores source paths, Git blob/tree SHAs, sizes and object types; it does not copy the unselected files. The current 28 SQL snapshots are a curated subset, not a full database transfer.

## SQL snapshot adapter

- `src/Brain/TemporalLobe/SqlStatementLexer.php` splits source SQL into exact statement spans without execution.
- `src/Brain/Hippocampus/GitBlobShaVerifier.php` verifies exact Git blob SHA-1 from content bytes.
- `src/Brain/TemporalLobe/SqlCreateTableParser.php` extracts ordered columns, type declarations, key constraints and opaque table options as a passive schema reference.
- `src/Brain/TemporalLobe/SqlInsertStatementParser.php` parses the narrow `INSERT`/`REPLACE ... VALUES` grammar and preserves original literal tokens plus decoded typed values.
- `src/Brain/Cerebellum/SqlRowCandidateFactory.php` builds deterministic provenance-complete candidate envelopes without storing or promoting them.
- `src/Brain/ParietalLobe/SqlSchemaDependencyRegistry.php` resolves schema references only through explicit data declarations; it never guesses dependencies.
- `src/Brain/TemporalLobe/SqlUpdateStatementParser.php` converts a narrow UPDATE grammar into a passive operation candidate with a restricted predicate AST and explicitly unknown pre-/post-state.
- `src/Brain/Cerebellum/SqlOperationCandidateFactory.php` creates a deterministic, provenance-bound operation envelope separately from INSERT row candidates.
- Local fixtures: `tests/sql_statement_lexer.php`, `tests/git_blob_sha_verifier.php`, `tests/sql_insert_parser.php`, `tests/sql_create_table_parser.php`, `tests/sql_row_candidate_factory.php`, `tests/sql_schema_dependency_registry.php`, `tests/sql_update_parser.php`, `tests/sql_operation_candidate_factory.php`. They are authored but not yet run.
- Broader SQL dialect coverage, dependency-declaration file integration, SQL row/operation candidate persistence and rights-gate integration are not implemented. The current dependency registry is in-memory only. UPDATE parsing is limited to scalar assignments and equality/IS NULL predicates joined by AND; it does not apply changes or reconstruct prior state. See the [normative adapter specification](../../../docs/brain/Hippocampus/MIR_WEB_SQL_SNAPSHOT_ADAPTER_SPEC.md).

## Adapted PHP components

- `src/Brain/Hippocampus/CandidateAdmissionPolicy.php` validates the Rita transfer envelope and forces imported records to remain `candidate`.
- `src/Brain/Hippocampus/CandidatePackageImporter.php` imports one reviewable candidate into IThink's existing SQL Memory Core, records source provenance and is idempotent by deterministic content identity.

Example:

```php
use IThink\AgiPhp\Integration\MirWeb\CandidatePackageImporter;
use IThink\AgiPhp\Memory\MemoryRepository;

// $pdo is the initialized IThink SQLite PDO connection.
$memory = new MemoryRepository($pdo);
$importer = new CandidatePackageImporter($pdo, $memory);
$result = $importer->importPackage($ritaCandidateTransferPackage);
```

The package format is `unified-candidate-transfer/1`, exported by RitaCandidateStore. Imported candidates are stored in namespace `unified_memory`, record type `knowledge_candidate`, lifecycle `candidate`, with `NOT_EXECUTABLE` and `review_required=true` preserved in the payload. This does not create active world-model entities or authorize algorithms.

## Not included

- Complete `Rita/kb/*.sql` package: 28 selected files are present; `81…84-brain-*.sql` and remaining SQL/world files have not yet been inventoried or transferred.
- The 167k-lemma OpenCorpora-based `Rita/lex` dataset. Its README identifies CC BY-SA; license notices and ShareAlike obligations must be carried before copying the dataset.
- `Rita/memory/<machine>/`, conversations, `Rita/var/`, user data, secrets, server credentials, API keys or runtime databases.
- The full Rita PHP brain. Its modules are coupled to RitaMemory, RitaWord, RitaSentence, RitaTrace, Rita ports and Rita-specific SQL tables; they require deliberate porting rather than blind inclusion.

See the [SQL snapshot adapter specification](../../../docs/brain/Hippocampus/MIR_WEB_SQL_SNAPSHOT_ADAPTER_SPEC.md) before implementing any SQL ingestion. It defines a non-executing parser and candidate-only import boundary.

See [the transfer audit](../../../docs/brain/Hippocampus/MIR_WEB_TO_ITHINK_KNOWLEDGE_TRANSFER.md) for the architecture map, compatibility findings and remaining work. Read [RIGHTS.md](RIGHTS.md) before publishing or relicensing any imported source or adapted module.

## Validation

Manual local test (not yet run):

```bash
php AGI_php/tests/candidate_package_importer.php
```

GitHub Actions must not be used.


## Ported algorithm: entity essence classification

`AGI_php/src/Brain/TemporalLobe/EntityEssenceClassifier.php` adapts Rita's essential / typical / accidental trait model. It returns `MATCH`, `REJECT` or `INDETERMINATE`, preserves unknown observations, and never merges entity identities. Local test: `php AGI_php/tests/essence_classifier.php` (local PASS). Contract: `docs/brain/TemporalLobe/EXP-107_MIR_WEB_ESSENCE_CLASSIFIER.md`.


## Additional algorithm ports

- `src/Brain/TemporalLobe/EntityEssenceClassifier.php`: essential / typical / accidental trait evaluation; unknown observations remain unknown. Test: `php AGI_php/tests/essence_classifier.php`.
- `src/Brain/Hippocampus/LearningCorpusPartitioner.php`: deterministic source/chapter/paragraph partitioning with every-Nth holdout, stable manifest and no confirmation eligibility without holdout. Test: `php AGI_php/tests/corpus_partitioner.php`.

These are adapted PHP components; tests are authored but not executed locally.

- `src/Brain/ParietalLobe/KnowledgeGraphRingTraversal.php`: bounded deterministic bidirectional ring traversal, directional `out()`, nearest-path and analogy candidate lookup. Test: `php AGI_php/tests/graph_ring_traversal.php`.


## Temporal event candidate layer

- `src/Brain/TemporalLobe/TemporalEventEnvelopeFactory.php` creates immutable, provenance-bound temporal event candidates from already parsed non-executable operation candidates.
- `tests/temporal_event_envelope_factory.php` contains deterministic fixtures for temporal axis separation, unknown-time preservation, evidence requirements, identity changes and prohibited replay.
- The four time axes are separate: explicit source order, source-control commit time, domain valid time and observation/recording time. No axis is inferred from another.
- Event ordering remains `NOT_DERIVED`; before/after states remain unknown; transition reconstruction, replay and automatic fact promotion are prohibited.
- Temporal candidates are in-memory envelopes only. No temporal SQL schema, persistence, ordering resolver or state reconstruction has been implemented.
- PHP lint and fixture execution are `NOT_RUN`; GitHub Actions were not used.


## Temporal partial-order resolver

- `src/Brain/TemporalLobe/TemporalOrderingResolver.php` resolves a directed partial order from explicit, reviewed precedence claims only.
- `tests/temporal_ordering_resolver.php` covers total order, incomparable events, cycles, downstream blocked nodes, unreviewed claims, missing evidence, unknown event references and input immutability.
- Every claim requires a unique ID, known event endpoints, a basis, `REVIEWED` status and at least one evidence reference.
- Results: `ORDER_TOTAL`, `ORDER_PARTIAL_AMBIGUOUS`, or `ORDER_CONFLICT_CYCLE`. Cycle members are distinguished from downstream nodes blocked by the cycle.
- Commit timestamps, valid times, source ordinals, array positions and event IDs never create implicit edges.
- The resolver is pure and returns a separate result; it does not mutate envelopes, persist order, reconstruct state, replay operations or promote facts.
- PHP lint and fixture execution remain `NOT_RUN`; GitHub Actions were not used.

- Graph processing uses a frontier-based Kahn traversal and iterative cycle detection (no recursive DFS call stack); intended graph traversal complexity is O(V + E), excluding deterministic sorting.
- A 256-event chain fixture guards long-sequence handling; it is not a benchmark or a declared capacity guarantee.

- Precedence claims must cite evidence IDs attached to at least one supplied event envelope; detached evidence references are rejected.


## Temporal evidence-gap and conflict analysis

- `src/Brain/TemporalLobe/TemporalGapConflictAnalyzer.php` detects overlapping contradictory reviewed property assertions and uncovered portions of explicitly requested evidence-coverage windows.
- `tests/temporal_gap_conflict_analyzer.php` covers conflicts, same-value assertions, half-open adjacent intervals, exact gaps, evidence binding, invalid intervals/calendar dates and review gates.
- Conflict detection requires exact same entity/property references, different value fingerprints and overlapping valid-time intervals. No winner is selected.
- Coverage windows are explicit inputs. Uncovered intervals are marked `UNKNOWN_NOT_PROOF_OF_NO_EVENT`; absence of evidence is not interpreted as absence of an event.
- Evidence IDs must be attached to the exact event referenced by the assertion or coverage interval.
- Entity identity resolution, event ordering, state reconstruction, SQL persistence and replay remain outside this component.
- Conflict comparison is currently pairwise O(A²); no production scale claim is made.
- PHP lint and fixture execution remain `NOT_RUN`; GitHub Actions were not used.

- Temporal gap/conflict intervals currently use whole-second precision; fractional seconds are rejected to prevent silent truncation.


## Temporal state hypothesis engine

- `src/Brain/TemporalLobe/TemporalStateHypothesisEngine.php` generates bounded alternative state-value candidates from explicit reviewed assertions and explicit entity/property/time scopes.
- `tests/temporal_state_hypothesis_engine.php` covers contradictory alternatives, same-value evidence aggregation, partial coverage, unknown scopes, event-local evidence, cyclic order rejection, event-set binding, input immutability and branch-limit overflow.
- Only assertions that fully cover a requested scope support a whole-scope hypothesis. Partial overlap is not extrapolated.
- Different values remain separate unresolved alternatives; equal fingerprints are grouped while retaining all supporting assertion/event/evidence references.
- The engine validates that the supplied ordering resolution covers exactly the same event set, but ordering is never used to choose a state value.
- No transition inference, state reconstruction, majority vote, automatic selection, SQL persistence or fact promotion is performed.
- Default branch cap is 256 (maximum 10,000); overflow fails without truncation. Time intervals use whole-second, offset-aware ISO-8601 and half-open semantics.
- PHP lint and fixture execution remain `NOT_RUN`; GitHub Actions were not used.


## Temporal hypothesis comparison

Добавлены `TemporalHypothesisComparisonEngine.php` и `temporal_hypothesis_comparison_engine.php`. Сравнение выполняется только для явно переданных пар гипотез. Перед сравнением каждый hypothesis ID повторно проверяется по исходным reviewed assertions и evidence каталогу: entity/property refs, value fingerprint, valid-time coverage, event ownership и полные ссылки evidence/event должны совпадать.

Сопоставимы только гипотезы с одинаковыми scope ID, сущностью, свойством и точным полуоткрытым временным интервалом. Остальные получают `NOT_COMPARABLE`. Для сопоставимых пар сохраняются общие и уникальные evidence IDs, пары противоречащих assertion IDs, явные классы `DIRECT`/`INDIRECT`/`ASSUMPTION` и неизвестные классификации. Классы не угадываются из текста. Event envelope factory теперь сохраняет явную классификацию evidence и включает её в fingerprint; повторяющийся evidence ID с противоречивыми классами отклоняется.

Требуемые классы доказательств задаются вызывающей стороной. Отсутствие класса — это пробел предоставленного набора, не доказательство отсутствия факта. Нет рейтинга, голосования, победителя, реконструкции или автоматического повышения до факта. Лимит сравнений по умолчанию 512, максимум 10 000; превышение завершается ошибкой без усечения. На момент первого коммита pure comparison engine не сохранял историю. Отдельный append-only SQLite repository добавлен позднее; его применение и вызов остаются явными действиями, автоматическая запись и подключение к общему Memory Core не реализованы.

PHP lint и тесты — NOT_RUN; GitHub Actions не использовались.

Дополнительные пределы: 10 000 событий, 10 000 assertions, 10 000 гипотез, 50 000 evidence references, 10 000 сравнений и не более 100 000 пар несовместимых assertions на одну пару гипотез. Лимиты настраиваются вниз; превышение завершается явной ошибкой без частичного результата.


## Temporal comparison history persistence

Added an explicit SQLite schema migration, `TemporalHypothesisComparisonSqliteRepository.php`, and repository fixtures. The storage separates immutable comparison JSON, exact LEFT/RIGHT hypothesis snapshots, and append-only human evaluation events. The comparison engine now embeds SHA-256 fingerprints of the exact source hypothesis snapshots; the repository verifies these before persistence and verifies comparison, snapshot, and evaluation hashes again on read.

SQLite triggers reject UPDATE/DELETE on all history tables. Identical retries are idempotent; reusing an ID with changed content is rejected. Comparison plus both snapshots are written atomically, including when called inside an outer transaction (SAVEPOINT). Human decisions `SUPPORTS` and `CHALLENGES` must identify which compared hypothesis they address. The repository does not infer a reviewer decision.

The migration is explicit and is not run automatically. Full Memory Core wiring, reviewer authentication/authorization, UI and external backup are not implemented. PHP lint and fixture execution remain NOT_RUN; GitHub Actions are not used.


## Temporal hypothesis comparison workflow

Added TemporalHypothesisComparisonWorkflow.php as an explicit single-pair orchestration layer between the pure comparison engine and the SQLite history repository. The caller must provide the hypothesis set, reviewed assertions, event envelopes, both hypothesis IDs, and an explicit offset-aware recorded_at value. Required evidence classes remain caller policy.

The comparison engine canonicalizes the pair by hypothesis ID. The workflow therefore maps the returned canonical LEFT/RIGHT IDs back to the exact original hypothesis arrays before calling recordComparison; it never assumes that caller argument order or source-array position is the canonical side mapping. Duplicate source IDs, missing IDs, self-comparison and malformed hypothesis sets are rejected.

Only one pair is processed per call. A batch API is intentionally absent so callers cannot mistake partially persisted comparisons for one atomic batch. Repository persistence stores the comparison and both snapshots atomically. Identical retries return an explicit already-recorded status; changed source snapshots create a different comparison identity and a separate immutable record.

The workflow never calls appendEvaluation, selects a winner, ranks hypotheses, votes, reconstructs state, or promotes facts. Human review remains a separate explicit repository operation. The workflow does not generate timestamps or mutate its input arrays.

Fixture file: AGI_php/tests/temporal_hypothesis_comparison_workflow.php. PHP lint and test execution remain NOT_RUN; GitHub Actions are not used. This is explicit workflow wiring, not general Memory Core integration or reviewer UI/authorization.


## Temporal hypothesis review workflow

Added `TemporalHypothesisReviewWorkflow.php` as the explicit human-review boundary over persisted comparison history. `submitDecision()` accepts one caller-supplied evaluation ID, comparison ID, opaque reviewer reference, decision, rationale, evidence references, explicit recorded_at and optional subject hypothesis ID. It verifies that the comparison exists, that its stored content/snapshots pass repository integrity checks, and that any named subject is one of the exact two compared hypotheses.

`SUPPORTS` and `CHALLENGES` require both a subject hypothesis and at least one evidence reference. `NEEDS_MORE_EVIDENCE`, `DEFERRED` and `WITHDRAWN` can remain unscoped. Evidence references are opaque non-empty strings only: this component does not fetch or authenticate sources, inspect their contents, or prove independence. Reviewer references are opaque too; authentication, authorization, roles and signatures belong to an external security layer.

Review events are appended through the existing immutable SQLite repository. Identical retries are idempotent; changed content under a reused evaluation ID is rejected. `readHistory()` returns insertion-order history, not causal or valid-time order. Human decisions never become algorithmic truth, never promote hypotheses to facts, and never select a winner. No timestamps are generated.

Fixture: `AGI_php/tests/temporal_hypothesis_review_workflow.php`. PHP lint and execution remain NOT_RUN; GitHub Actions are not used. Reviewer security, evidence dereferencing/verification, UI and general Memory Core wiring remain outside this component.


## Full KB transfer and paper-executable SQL pipeline (2026-12-20)

The earlier sections describe the initial curated subset. On 2026-12-20, with explicit owner authorization, the complete local `mir_web/Rita` source snapshot was copied byte-exactly into `AGI_php/knowledge/source_snapshot/source/` without modifying Rita code:

- `source/kb/` — full `Rita/kb` (2,279 SQL files + JSON/asm/off/txt data);
- `source/lex/` — lexicon including its `README.md` with OpenCorpora CC BY-SA 3.0 provenance;
- `source/brain/` — 509 unchanged PHP files kept as reference only (not loaded by IThink PSR-4);
- `source/contracts/`, `source/docs/`, `source/ai-engineer/`, `source/machine/`, `source/kb-code/`, `source/learn/`, `source/bench/`, `source/exam/`, `source/js/`, `source/mcp/`, `source/mirror/`, `source/snapshot/`, `source/tests/`, `source/tools/`, `source/voice/`, `source/README.md`.

Excluded: `Rita/memory`, `Rita/var`, `Rita/tools/telegram`, `Rita/tests/tmp-blind`, `.DS_Store`, `__pycache__`, `.build`.

Full byte-exact inventory: `FULL_TRANSFER_MANIFEST.json` (`ithink-source-transfer-manifest/1`): **5,831 files, 281 directories, 114,652,985 bytes**. Every entry stores `source_path`, `target_path`, `size`, `sha256`, `git_blob_sha1`, `extension`, `category` and `rights_classification=RIGHTS_REVIEW_REQUIRED`. Legacy `source/world/` copies remain byte-identical to `source/kb/world/`.

New passive integration components:

- `src/Brain/Hippocampus/SourceSnapshotScanner.php` — deterministic inventory and manifest verification (SHA-256 + Git blob SHA-1 + full tree set check).
- `src/Brain/Hippocampus/SourceSnapshotCatalog.php` — read-only resolution of a target file to its exact source provenance.
- `src/Brain/Cerebellum/SqlKnowledgeScanner.php` — verifies source blob SHA, lexes SQL, classifies statements, builds passive schema/row/operation candidate envelopes; never executes SQL.
- `src/Brain/Hippocampus/SqlCandidateMemoryImporter.php` — imports only quarantined candidates into IThink SQL Memory Core (`unified_memory` namespace, `candidate`, `NOT_EXECUTABLE`, `review_required=true`) with deterministic IDs, provenance source link, evidence and strict idempotency/collision rejection.

CLI:

```bash
php AGI_php/bin/source-snapshot-inventory.php --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
php AGI_php/bin/sql-knowledge-scan.php --output=PATH/sql_full_scan.json
php AGI_php/bin/sql-knowledge-import.php AGI_php/knowledge/source_snapshot/source/kb/27-formulas.sql --dry-run
php AGI_php/bin/sql-knowledge-import.php AGI_php/knowledge/source_snapshot/source/kb/27-formulas.sql --database=:memory:
```

Manual-on-paper and PHP specification: `docs/brain/Hippocampus/RITA_KB_FULL_TRANSFER_MANUAL_ALGORITHM.md`.  
Validation report: `docs/brain/Hippocampus/EXP-110_RITA_KB_FULL_TRANSFER_PIPELINE.md`.

Local validation (2026-12-20, PHP 8.5.10, no GitHub Actions):

- manifest verification: `MANIFEST_VERIFIED`, 5,831/5,831 files, 0 errors;
- full passive SQL scan: 2,360 SQL files, 19,921 statements, 1,132 schemas, 9,135 row statements / 911,237 rows, 118 operations, 3,002 issues (explicitly reported), 0 file errors, `sql_executed=false`;
- all 39 capability/unified tests locally PASS, including `source_snapshot_pipeline.php`, `structural_and_prototype_capabilities.php`, `calibration_and_decision_capabilities.php`, `analogy_weakness_review_bind_capabilities.php`, `planning_motive_consistency_revision_capabilities.php`, `perception_fraction_transform_capabilities.php`, `council_quality_impasse_intuition_capabilities.php`, `contract_consent_shapecore_chain_capabilities.php`, `expression_purpose_inference_dynamics_capabilities.php`, `abduction_reflection_teacher_hypothesis_capabilities.php`, `counterfactual_selfmode_workspace_design_capabilities.php`, `snapshot_reason_ambiguity_dialogue_capabilities.php`, `engineering_methods_capabilities.php`, `engineering_mechanics_capabilities.php`, `engineering_core_capabilities.php`, `tolerance_chain_capabilities.php` and `dimensions_capabilities.php`.

## Unified runtime integration update (2026-12-20, second stage)

Capabilities are now invoked through the single `AGI_php/src/Brain/Brainstem/UnifiedMindRuntime.php`; pure capability implementations live in `AGI_php/src/Brain/`. Runtime code contains no project-origin mentions; provenance remains in manifest/source/evidence data. Shared long-term memory namespace is `unified_memory`. Specification: `docs/brain/Brainstem/UNIFIED_BRAIN_CAPABILITY_RUNTIME.md`; local validation report: `docs/brain/Brainstem/EXP-111_UNIFIED_MIND_CAPABILITY_RUNTIME_VALIDATION.md`. All 39 capability/unified tests and the 402-check core suite passed locally; GitHub Actions were not used.
