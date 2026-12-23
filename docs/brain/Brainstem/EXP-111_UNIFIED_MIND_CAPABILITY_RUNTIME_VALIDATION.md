# EXP-111 — Единый мозг: интеграция возможностей и capability runtime

**Дата:** 2026-12-20.  
**Спецификация:** [00_UNIFIED_BRAIN_CAPABILITY_RUNTIME.md](UNIFIED_BRAIN_CAPABILITY_RUNTIME.md).  
**Статус:** локально выполнено на PHP 8.5.10 (macOS, SQLite PDO). GitHub Actions не использовались. Это локальный PASS, не результат CI.

## 1. Выполненные изменения

1. Единый runtime и структуры распределены по отделам `AGI_php/src/Brain/`: `Brainstem` (`UnifiedMindRuntime`, `UnifiedWorkingState`, `InternalProcedure`, `InternalInvocation`, `InternalResult`, `UnifiedCanonical`), `Thalamus` (`ProcedureRegistry`, `CallbackProcedure`, `InternalProcedureCatalog`), `Hippocampus` (`UnifiedMemoryGateway` и возможности памяти), `FrontalLobe`, `ParietalLobe`, `TemporalLobe`, `OccipitalLobe`, `Cerebellum`, `LimbicSystem`.
2. Возможности перенесены из старого интеграционного пути в capability-структуру отделов мозга без проектных упоминаний в коде.
3. Исходный архив перенесён в `AGI_php/knowledge/source_snapshot`; манифест обновлён на формат `ithink-source-transfer-manifest/1`, target paths перенаправлены; байты исходных файлов не изменялись.
4. CLI переименованы: `source-snapshot-inventory.php`, `sql-knowledge-scan.php`, `sql-knowledge-import.php`; добавлен `unified-cycle.php`.
5. Тесты переименованы в capability-терминах; добавлены `AGI_php/tests/unified_mind_runtime.php` и `AGI_php/tests/extended_brain_capabilities.php`.
6. Дополнительно перенесены четыре возможности: планирование вопросов по пробелам знания, адаптивный бюджет глубины, классификация записей по полкам памяти, вычисление ценностных правил. Они зарегистрированы как процедуры `planning.knowledge_gap_questions`, `executive.depth_budget`, `memory.shelf_classify`, `values.evaluate_rules`.
7. Спецификации и отчёты разложены по `docs/brain/<Отдел>/`; все markdown-ссылки вне неизменяемого архива источников переведены в относительные и проверены на разрешимость.
8. В исполняемом коде IThink удалены упоминания исходных проектных имён/сокращений (проверка ниже); происхождение сохранено в данных манифеста/источников/evidence и в документации.

## 2. Локальные команды и результаты

### 2.1. Проверка отсутствия проектных упоминаний в коде

```bash
grep -RIE "Rita|Рита|mir_web|MirWeb|mirweb|mir-web|rita_|rita-|\bkb\b|\bKB\b|\bKb\b|MIR Web" \
  AGI_php/src AGI_php/bin AGI_php/tests database cpp tools --include='*.php' | wc -l
```

Результат: `0`.

### 2.2. Синтаксис PHP

```bash
for f in AGI_php/src/Brain/*/*.php AGI_php/bin/*.php AGI_php/tests/*.php; do php -l "$f"; done
```

Результат: все файлы `No syntax errors detected`.

### 2.3. Тест единого runtime

```bash
php AGI_php/tests/unified_mind_runtime.php
```

Результат: `PASS: unified mind runtime integration fixtures.`

Проверено:
- каталог содержит 59 встроенных процедур;
- один цикл с 9 вызовами: 7 успешных/частичных, 1 `FAILED`, 1 `NOT_REGISTERED`;
- единая identity `unified-test-system`, единый namespace `unified_memory`, 3 кандидата + 1 checkpoint в общей SQL-памяти;
- все lifecycle-статусы ∈ `{candidate, checkpoint}`;
- source links = 3, SQL provenance evidence = 2;
- повторный цикл: 3 `unchanged`, 1 новый кандидат, checkpoint version 2, связь `previous_state_sha256`;
- конфликтный proposal с тем же `record_id` даёт `CONFLICTED`, существующая запись не перезаписана;
- после перезапуска runtime восстанавливает цикл 3 из общей памяти, следующий цикл 4, checkpoint version 4, связь хешей сохранена;
- `automatic_fact_promotion=false`, `external_action_authorized=false`, `decision.action=NO_EXTERNAL_ACTION`.

### 2.4. Все capability и unified тесты

Локально PASS (EXIT 0):

```text
PASS candidate_package_importer.php
PASS corpus_partitioner.php
PASS essence_classifier.php
PASS git_blob_sha_verifier.php
PASS graph_ring_traversal.php
PASS source_snapshot_pipeline.php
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
PASS unified_mind_runtime.php
PASS extended_brain_capabilities.php
```

Дополнительно `php AGI_php/tests/extended_brain_capabilities.php` проверяет четыре новые возможности, их детерминизм, отказ на некорректных входах и исполнение через единый runtime. Всего capability/unified тестов: 23.

### 2.5. Общий набор тестов

```bash
php AGI_php/tests/run.php
```

Результат: `=== Results: 402 passed, 0 failed ===`.

### 2.6. CLI единого цикла

```bash
php AGI_php/bin/unified-cycle.php
```

Результат: цикл 1, 3 процедуры (`knowledge.essence_classify`, `knowledge.graph_rings`, `learning.corpus_partition`) со статусом `COMPLETED`, `checkpoint.status=CREATED` version 1, `episode.status=RECORDED`, `decision.action=NO_EXTERNAL_ACTION`.

### 2.7. Проверка архива и импорта

```bash
php AGI_php/bin/source-snapshot-inventory.php \
  --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

Результат: `MANIFEST_VERIFIED`, `checked_files=5831`, `expected_files=5831`, `errors=[]`.

```bash
php AGI_php/bin/sql-knowledge-import.php \
  AGI_php/knowledge/source_snapshot/source/kb/27-formulas.sql \
  --database=:memory: --max-candidates=200
```

Результат: 4 оператора, 52 строки, 0 issues; `IMPORT_COMPLETED`, `imported_count=52`, `execution_status=NOT_EXECUTABLE`, `automatic_promotion=false`.

## 3. Границы

- Проверка локальная; GitHub Actions не запускались.
- Runtime не выполняет внешних действий и не повышает кандидатов до проверенных знаний.
- Восстановление Working State проверено на SQLite в памяти и на перезапуске экземпляра runtime с той же памятью.
- Исходный перенесённый архив (`knowledge/source_snapshot/source/`) не изменялся; его внутренние упоминания являются частью сохранённого источника, а не исполняемого кода IThink.
