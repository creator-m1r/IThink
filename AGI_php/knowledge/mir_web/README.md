# MIR Web / Rita transfer package

This directory preserves selected, source-grounded knowledge artifacts from the private repository `creator-m1r/mir_web`.

## Included source snapshots

| IThink path | MIR Web source | Source blob SHA | Meaning |
|---|---|---|---|
| `source/kb/20-knowledge-schema.sql` | `Rita/kb/20-knowledge-schema.sql` | `09ed57c78acb14cdea30fe4f730f2ab85206cb02` | Basic entity/link/fact/book/formula schema |
| `source/kb/04-nouns.sql` | `Rita/kb/04-nouns.sql` | `7eb957294104178a3ea6b78de89729ecf36d62f0` | Russian POS, noun paradigms, endings and a small lemma seed |
| `source/kb/27-formulas.sql` | `Rita/kb/27-formulas.sql` | `eac69f6651d5f4977687ef972e66d4fe50b29eac` | Mathematics, physics and chemistry formula records |
| `source/contracts/layers.json` | `Rita/contracts/layers.json` | `cc236216afe8c0e493f6da2b5a592b6586e59208` | Rita brain layer dependency contract |

These are reference snapshots, not IThink migrations. Their original `rita_*` SQL statements must not be executed against the IThink Memory Core database.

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

- Complete `Rita/kb/*.sql` package: only the three listed source files are present.
- The 167k-lemma OpenCorpora-based `Rita/lex` dataset. Its README identifies CC BY-SA; license notices and ShareAlike obligations must be carried before copying the dataset.
- `Rita/memory/<machine>/`, conversations, `Rita/var/`, user data, secrets, server credentials, API keys or runtime databases.
- The full Rita PHP brain. Its modules are coupled to RitaMemory, RitaWord, RitaSentence, RitaTrace, Rita ports and Rita-specific SQL tables; they require deliberate porting rather than blind inclusion.

See [the transfer audit](../../../docs/integration/MIR_WEB_TO_ITHINK_KNOWLEDGE_TRANSFER.md) for the architecture map, compatibility findings and remaining work.

## Validation

Manual local test (not yet run):

```bash
php AGI_php/tests/mir_web_candidate_importer.php
```

GitHub Actions must not be used.


## Ported algorithm: entity essence classification

`AGI_php/src/Integration/MirWeb/EntityEssenceClassifier.php` adapts Rita's essential / typical / accidental trait model. It returns `MATCH`, `REJECT` or `INDETERMINATE`, preserves unknown observations, and never merges entity identities. Local test: `php AGI_php/tests/mir_web_essence_classifier.php` (NOT_STARTED). Contract: `docs/experiments/107_MIR_WEB_ESSENCE_CLASSIFIER.md`.
