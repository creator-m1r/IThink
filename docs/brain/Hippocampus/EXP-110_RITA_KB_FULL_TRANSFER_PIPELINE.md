# EXP-110 — Полный перенос KB Риты и бумажно-исполняемый SQL pipeline

**Дата:** 2026-12-20  
**Спецификация:** [RITA_KB_FULL_TRANSFER_MANUAL_ALGORITHM.md](RITA_KB_FULL_TRANSFER_MANUAL_ALGORITHM.md)  
**Реализация:**
- `AGI_php/src/Brain/Hippocampus/SourceSnapshotScanner.php`
- `AGI_php/src/Brain/Hippocampus/SourceSnapshotCatalog.php`
- `AGI_php/src/Brain/Cerebellum/SqlKnowledgeScanner.php`
- `AGI_php/src/Brain/Hippocampus/SqlCandidateMemoryImporter.php`
- `AGI_php/bin/source-snapshot-inventory.php`
- `AGI_php/bin/sql-knowledge-scan.php`
- `AGI_php/bin/sql-knowledge-import.php`

**Статус:** локально выполнено 2026-12-20 на PHP 8.5.10 (CLI, macOS). GitHub Actions не использовались. Это локальный PASS, а не результат CI.

## 1. Подготовка исходного снимка

Локальная рабочая копия `creator-m1r/mir_web` (Git HEAD `02bdf01c173a6cbc46290b2a65f820f4ef3d38b3`) скопирована без изменения кода Риты в `AGI_php/knowledge/source_snapshot/source/` (каталоги перечислены в разделе 1 спецификации). Исключены `Rita/memory`, `Rita/var`, `Rita/tools/telegram`, `Rita/tests/tmp-blind`, `.DS_Store`, `__pycache__`, `.build`.

Сгенерирован `AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json`:

```bash
php AGI_php/bin/source-snapshot-inventory.php \
  --write-manifest=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json \
  --source-commit=02bdf01c173a6cbc46290b2a65f820f4ef3d38b3 \
  --source-branch=main \
  --included=ai-engineer,bench,brain,contracts,docs,exam,fable-vsemogushchiy,js,kb,kb-code,learn,lex,machine,mcp,mirror,snapshot,tests,tools,voice \
  --excluded=Rita/memory,Rita/var,Rita/tools/telegram,Rita/tests/tmp-blind
```

Фактический результат: `MANIFEST_WRITTEN`, `file_count=5831`, `directory_count=281`, `total_bytes=114652985`, `verification_status=MANIFEST_VERIFIED`, `verification_errors=0`. Из них: SQL_SNAPSHOT 2360 (в `source/kb` — 2279 SQL-файлов), STRUCTURED_DATA 1605, SOURCE_CODE_REFERENCE 1276 (в `source/brain` — 509 PHP-файлов), DOCUMENTATION 269, OTHER 227, TEXT_REFERENCE 47, ASSEMBLY_REFERENCE 29, GEOMETRY_DATA 18.

## 2. Проверка целостности

```bash
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

Результат:
```json
{
  "status": "MANIFEST_VERIFIED",
  "checked_files": 5831,
  "expected_files": 5831,
  "errors": []
}
```

Негативная проверка (в тесте): изменение одного `sha256` в манифесте даёт `MANIFEST_MISMATCH` с `sha256_mismatch:<path>`. Изменение содержимого целевого файла в `SourceSnapshotCatalog` даёт `TRANSFER_TARGET_CONTENT_DIFFERS_FROM_MANIFEST`.

## 3. Пассивный скан всего SQL-корпуса

```bash
php AGI_php/bin/sql-knowledge-scan.php \
  --output=/private/var/folders/ws/yttryqdx3slbqtvrkjjq3pc40000gn/T/opencode/rita_full_scan.json \
  --sample-issues=20
```

Фактический результат (10.9 с локально):
- `selected_file_count = scanned_file_count = 2360`, `file_error_count = 0`;
- `statement_count = 19921`;
- `statement_kinds`: CREATE_TABLE 1132, CREATE_INDEX 88, CREATE_TEMP 1, CREATE_TEMPORARY 1, DELETE 6426, DROP 17, INSERT 3132, PRAGMA 1, REPLACE 8986, UPDATE 137;
- `parsed_schema_count = 1132`;
- `parsed_row_statement_count = 9135`, `parsed_row_count = 911237`;
- `parsed_operation_count = 118`;
- `issue_count = 3002`, `issue_codes`: INSERT_PARSE_ERROR 1106, UPDATE_PARSE_ERROR 19;
- `issue_codes_complete = false` (в одном или нескольких файлах превышен предел 1000 сохраняемых issue; полный `issue_count` сохранён);
- `issue_samples_truncated = true` (примеры ограничены `--sample-issues=20`, полный отчёт по файлам записан в `--output`);
- `execution_status = NOT_EXECUTABLE`, `sql_executed = false`.

Неподдерживаемые виды операторов (`DELETE`, `UPDATE` со сложным выражением, `CREATE INDEX` и т.п.) не исполняются и не теряются: они учитываются в счётчиках, а ошибки узкой грамматики попадают в `issues` или считаются неподдерживаемыми видами.

## 4. Точечный разбор и импорт

```bash
php AGI_php/bin/sql-knowledge-import.php \
  AGI_php/knowledge/source_snapshot/source/kb/20-knowledge-schema.sql --dry-run
```
Результат: 7 `CREATE_TABLE`, 7 schema candidates, 0 issues, `would_import_candidates=7`, `DRY_RUN_NOT_PERSISTED`.

```bash
php AGI_php/bin/sql-knowledge-import.php \
  AGI_php/knowledge/source_snapshot/source/kb/27-formulas.sql --database=:memory: --max-candidates=200
```
Результат: 4 `REPLACE`, 52 rows, 52 row candidates, 0 issues; импорт `IMPORT_COMPLETED`, `imported_count=52`, `unchanged_count=0`, `execution_status=NOT_EXECUTABLE`, `automatic_promotion=false`.

## 5. Локальные тесты

Все 30 файлов `AGI_php/capability and unified tests` выполнены по одному, каждый вывел `PASS`, код возврата 0:

```text
PASS candidate_package_importer.php
PASS corpus_partitioner.php
PASS essence_classifier.php
PASS git_blob_sha_verifier.php
PASS graph_ring_traversal.php
PASS sql_create_table_parser.php
PASS sql_insert_parser.php
PASS sql_operation_candidate_factory.php
PASS sql_row_candidate_factory.php
PASS sql_schema_dependency_registry.php
PASS sql_statement_lexer.php
PASS sql_update_parser.php
PASS temporal_event_envelope_factory.php
PASS temporal_gap_conflict_analyzer.php
PASS temporal_hypothesis_comparison_engine.php
PASS temporal_hypothesis_comparison_history.php
PASS temporal_hypothesis_comparison_workflow.php
PASS temporal_hypothesis_review_workflow.php
PASS temporal_ordering_resolver.php
PASS temporal_state_hypothesis_engine.php
PASS source_snapshot_pipeline.php
PASS unified_mind_runtime.php
PASS extended_brain_capabilities.php
PASS structural_and_prototype_capabilities.php
PASS calibration_and_decision_capabilities.php
PASS analogy_weakness_review_bind_capabilities.php
PASS planning_motive_consistency_revision_capabilities.php
PASS perception_fraction_transform_capabilities.php
PASS council_quality_impasse_intuition_capabilities.php
PASS contract_consent_shapecore_chain_capabilities.php
```

Новый сводный тест `source_snapshot_pipeline.php` проверяет:
- проверку полного манифеста и обнаружение подмены SHA-256;
- привязку `target_path → source_path/source_blob_sha` через `SourceSnapshotCatalog`;
- пассивный скан фикстуры из 5 операторов (CREATE TABLE, 2 INSERT, UPDATE, DELETE, ошибочный INSERT с `NOW()`): 1 schema, 2 row, 1 operation, 1 issue `INSERT_PARSE_ERROR`;
- детерминированность ID кандидатов при повторном скане;
- отказ при неверном Git blob SHA (`SOURCE_HASH_MISMATCH`);
- отказ при превышении лимита кандидатов без частичного результата (`SCAN_CANDIDATE_LIMIT_EXCEEDED`);
- импорт в in-memory SQLite Memory Core: namespace `unified_memory`, `lifecycle_status=candidate`, `execution_status=NOT_EXECUTABLE`, `review_required=true`, сохранение полного конверта кандидата, `origin`-связь источника, evidence;
- идемпотентность повторного импорта (`unchanged`);
- отказ на executable-кандидате и на коллизии детерминированного `record_id`;
- реальный файл `27-formulas.sql`: 4 оператора, 52 строки, 0 issues, импорт 52 кандидатов, повторный импорт 52 `unchanged`.

Дополнительно после исправления локальных дефектов тестовых фикстур и приведения `MemoryRepository::encodeCanonical()` к поддержке скалярных/null JSON-значений общий набор `php AGI_php/tests/run.php` также выполнен локально: **402 passed, 0 failed** (EXIT 0). Это локальный результат PHP CLI, не CI.

## 6. Границы

- Исходный код Риты в `source/brain/` не изменялся и не исполнялся.
- SQL Риты не выполнялся; перенос в SQL Memory Core идёт только как карантинные кандидаты.
- Полный массовый импорт 911 237 строк в постоянную БД не выполнялся; команда импорта работает по файлу с явным лимитом.
- GitHub Actions не запускались.
