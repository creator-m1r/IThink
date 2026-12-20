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

All 15 SQL files and the layer contract are byte-exact copies: target Git blob SHA equals source Git blob SHA. They are reference artifacts, not IThink migrations. Their original `rita_*` SQL statements must not be executed against the IThink Memory Core database.

## Adapted PHP components

- `src/Integration/MirWeb/MirWebCandidateAdmissionPolicy.php` validates the Rita transfer envelope and forces imported records to remain `candidate`.
- `src/Integration/MirWeb/MirWebCandidateImporter.php` imports one reviewable candidate into IThink's existing SQL Memory Core, records source provenance and is idempotent by deterministic content identity.

Example:

```php
use IThink\AgiPhp\Integration\MirWeb\MirWebCandidateImporter;
use IThink\AgiPhp\Memory\MemoryRepository;

// $pdo is the initialized IThink SQLite PDO connection.
$memory = new MemoryRepository($pdo);
$importer = new MirWebCandidateImporter($pdo, $memory);
$result = $importer->importPackage($ritaCandidateTransferPackage);
```

The package format is `rita-candidate-transfer/1`, exported by RitaCandidateStore. Imported candidates are stored in namespace `mir_web_rita`, record type `mir_web_candidate`, lifecycle `candidate`, with `NOT_EXECUTABLE` and `review_required=true` preserved in the payload. This does not create active world-model entities or authorize algorithms.

## Not included

- Complete `Rita/kb/*.sql` package: 15 selected files are present; `81…84-brain-*.sql` and remaining SQL/world files have not yet been inventoried or transferred.
- The 167k-lemma OpenCorpora-based `Rita/lex` dataset. Its README identifies CC BY-SA; license notices and ShareAlike obligations must be carried before copying the dataset.
- `Rita/memory/<machine>/`, conversations, `Rita/var/`, user data, secrets, server credentials, API keys or runtime databases.
- The full Rita PHP brain. Its modules are coupled to RitaMemory, RitaWord, RitaSentence, RitaTrace, Rita ports and Rita-specific SQL tables; they require deliberate porting rather than blind inclusion.

See [the transfer audit](../../../docs/integration/MIR_WEB_TO_ITHINK_KNOWLEDGE_TRANSFER.md) for the architecture map, compatibility findings and remaining work. Read [RIGHTS.md](RIGHTS.md) before publishing or relicensing any imported source or adapted module.

## Validation

Manual local test (not yet run):

```bash
php AGI_php/tests/mir_web_candidate_importer.php
```

GitHub Actions must not be used.


## Ported algorithm: entity essence classification

`AGI_php/src/Integration/MirWeb/EntityEssenceClassifier.php` adapts Rita's essential / typical / accidental trait model. It returns `MATCH`, `REJECT` or `INDETERMINATE`, preserves unknown observations, and never merges entity identities. Local test: `php AGI_php/tests/mir_web_essence_classifier.php` (NOT_STARTED). Contract: `docs/experiments/107_MIR_WEB_ESSENCE_CLASSIFIER.md`.


## Additional algorithm ports

- `src/Integration/MirWeb/EntityEssenceClassifier.php`: essential / typical / accidental trait evaluation; unknown observations remain unknown. Test: `php AGI_php/tests/mir_web_essence_classifier.php`.
- `src/Integration/MirWeb/LearningCorpusPartitioner.php`: deterministic source/chapter/paragraph partitioning with every-Nth holdout, stable manifest and no confirmation eligibility without holdout. Test: `php AGI_php/tests/mir_web_corpus_partitioner.php`.

These are adapted PHP components; tests are authored but not executed locally.

- `src/Integration/MirWeb/KnowledgeGraphRingTraversal.php`: bounded deterministic bidirectional ring traversal, directional `out()`, nearest-path and analogy candidate lookup. Test: `php AGI_php/tests/mir_web_graph_ring_traversal.php`.
