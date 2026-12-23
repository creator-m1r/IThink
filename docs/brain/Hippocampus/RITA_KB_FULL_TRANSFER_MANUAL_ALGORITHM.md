# MIR Web / Rita — полный перенос базы знаний и исполняемая спецификация (бумага + PHP)

**Дата:** 2026-12-20  
**Источник:** локальная рабочая копия `creator-m1r/mir_web` (ветка `main`, Git HEAD `02bdf01c173a6cbc46290b2a65f820f4ef3d38b3`), перенос выполнен с прямого разрешения владельца проекта.  
**Назначение:** зафиксировать полный перенос исходников знаний и лучших идей Риты в IThink без изменения кода Риты, а также дать пошаговый алгоритм, который можно выполнить вручную на бумаге и программно на PHP.  
**Правило проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`. Ни один шаг, статус, ошибка или ограничение не удаляются и не заменяются общим пересказом.

## 0. Границы и запреты

1. Исходные файлы MIR Web / Rita копируются **побайтно** под `AGI_php/knowledge/source_snapshot/source/`. Их содержимое не редактируется.
2. Перенесённый SQL — это **неизменяемые справочные снимки**, а не миграции IThink. Его запрещено выполнять в SQLite/MySQL IThink Memory Core или любой рабочей БД.
3. Импорт создаёт только **карантинных кандидатов** (`lifecycle_status=candidate`, `execution_status=NOT_EXECUTABLE`, `review_required=true`). Автоматическое повышение до факта, алгоритма, навыка или исполняемого кода запрещено.
4. Не переносились: `Rita/memory/` (личная машинная память), `Rita/var/` (runtime, секреты, рабочие БД), `Rita/tools/telegram/` (сторонний `node_modules`), `Rita/tests/tmp-blind/` (временные данные), `.DS_Store`, `__pycache__`, `.build`.
5. Права на исходники описаны в `AGI_php/knowledge/source_snapshot/RIGHTS.md`. Все записи полного манифеста имеют классификацию `RIGHTS_REVIEW_REQUIRED`; лексикон `source/lex/` происходит из OpenCorpora (CC BY-SA 3.0) и сохраняет свой `README.md`.
6. GitHub Actions не запускались. Все проверки ниже выполнены локально в PHP CLI.

---

## 1. Состав перенесённого снимка

Корень снимка: `AGI_php/knowledge/source_snapshot/source/`.

| Каталог снимка | Источник в `mir_web/Rita` | Назначение |
|---|---|---|
| `source/kb/` | `Rita/kb/` | полная база SQL/JSON/asm/off-знаний, включая `kb/world/` (2 279 SQL-файлов) |
| `source/lex/` | `Rita/lex/` | лексикон OpenCorpora (8 SQL + README с лицензией) |
| `source/brain/` | `Rita/brain/` | полный PHP-мозг Риты, 509 PHP-файлов, **только как неизменяемый источник для портирования** |
| `source/contracts/` | `Rita/contracts/` | контракты слоёв, результатов, решателей |
| `source/docs/` | `Rita/docs/` | проектная документация Риты |
| `source/ai-engineer/` | `Rita/ai-engineer/` | инженерные спецификации и планы |
| `source/machine/` | `Rita/machine/` | алгоритмы как данные |
| `source/kb-code/` | `Rita/kb-code/` | код-знания |
| `source/learn/` | `Rita/learn/` | материалы самообучения |
| `source/bench/`, `source/exam/` | `Rita/bench/`, `Rita/exam/` | контрольные задачи и экзамены |
| `source/js/`, `source/mcp/`, `source/voice/`, `source/mirror/` | `Rita/js/`, `Rita/mcp/`, `Rita/voice/`, `Rita/mirror/` | исходные модули и контракты как справочник |
| `source/tools/` | `Rita/tools/` (без `telegram`) | инструменты, включая переносимые идеи |
| `source/tests/` | `Rita/tests/` (без `tmp-blind`) | исходные тесты как справочные примеры |
| `source/snapshot/` | `Rita/snapshot/` | снимки каталогов знаний |
| `source/README.md` | `Rita/README.md` | исходное описание проекта |

Полный побайтовый манифест: `AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json` (`manifest_format = ithink-source-transfer-manifest/1`). Он содержит для каждого файла:

- `source_path` — путь в `Rita/...`;
- `target_path` — путь в IThink;
- `size`;
- `sha256` — SHA-256 точных байтов файла;
- `git_blob_sha1` — Git blob SHA-1 (`sha1("blob " + длина + NUL + содержимое)`);
- `extension`, `category`, `rights_classification`.

Фактический объём полного снимка на дату переноса: **5 831 файл, 281 каталог, 114 652 985 байт**. Категории: SQL_SNAPSHOT 2360, STRUCTURED_DATA 1605, SOURCE_CODE_REFERENCE 1276, DOCUMENTATION 269, OTHER 227, TEXT_REFERENCE 47, ASSEMBLY_REFERENCE 29, GEOMETRY_DATA 18.

Исторические 9 файлов, ранее лежавших в `source/world/`, сохранены как байт-идентичные копии файлов из `source/kb/world/`; в манифесте для них указан точный исходный путь `Rita/kb/world/...`. Старый `MANIFEST.json` (33 curated SQL + 2 JSON) остаётся действительным для своих путей и не переписывается.

---

## 2. Алгоритм A — инвентаризация и проверка целостности снимка

### 2.1 Вход / выход
- Вход: каталог снимка, необязательный манифест, корень репозитория IThink.
- Выход: список файлов, отсортированный по относительному пути; для каждого — размер, SHA-256, Git blob SHA-1, расширение, категория. При проверке — статус `MANIFEST_VERIFIED` или `MANIFEST_MISMATCH` со списком ошибок.

### 2.2 Ручная процедура (на бумаге)
1. Выпиши все регулярные файлы под корнем снимка; символические ссылки запрещены (ошибка `SNAPSHOT_SYMLINK_NOT_ALLOWED`).
2. Для каждого файла вычисли относительный путь с разделителем `/`. Отсортируй список лексикографически по относительному пути (байтовое сравнение).
3. Прочитай файл целиком в байтах.
4. Запиши:
   - `size = число байт`;
   - `sha256 = SHA-256(байты)`;
   - `git_blob_sha1 = SHA-1(UTF-8("blob " + десятичная длина + байт 0x00) + байты)`;
   - `extension = нижний регистр текста после последней точки в имени файла` (пусто, если точки нет);
   - `category` по таблице расширений:
     - `sql → SQL_SNAPSHOT`;
     - `json`, `jsonl → STRUCTURED_DATA`;
     - `md → DOCUMENTATION`;
     - `txt`, `tsv → TEXT_REFERENCE`;
     - `php`, `js`, `mjs`, `py`, `swift`, `mm`, `h`, `cpp`, `c`, `rb`, `sh → SOURCE_CODE_REFERENCE`;
     - `asm → ASSEMBLY_REFERENCE`;
     - `off → GEOMETRY_DATA`;
     - пустое расширение `→ NO_EXTENSION`;
     - иначе `→ OTHER`.
5. Сформируй запись манифеста: `source_path`, `target_path`, `size`, `sha256`, `git_blob_sha1`, `extension`, `category`, `rights_classification`.
6. Проверка манифеста: для каждой записи проверь, что файл существует, читаем, размер совпадает, SHA-256 совпадает, Git blob SHA-1 совпадает. Если в манифесте задан `source_root_on_target`, дополнительно построй множество всех файлов под этим корнем и сравни с множеством `target_path` из манифеста; каждое отличие даёт `unexpected_file:<path>` или `missing_file_from_tree:<path>`.

### 2.3 Коды ошибок
`missing_file`, `unreadable_file`, `size_mismatch`, `sha256_mismatch`, `git_blob_mismatch`, `entry_duplicate_target_path`, `entry_unsafe_target_path`, `entry_invalid_sha256`, `entry_invalid_git_blob_sha1`, `entry_invalid_size`, `missing_snapshot_root`, `unexpected_file`, `missing_file_from_tree`.

### 2.4 PHP-реализация и запуск
- `AGI_php/src/Brain/Hippocampus/SourceSnapshotScanner.php`
- `AGI_php/src/Brain/Hippocampus/SourceSnapshotCatalog.php`

```bash
php AGI_php/bin/source-snapshot-inventory.php --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json
```

Ожидаемый результат: `status = MANIFEST_VERIFIED`, `errors = []`, `checked_files = expected_files = 5831`.

---

## 3. Алгоритм B — лексическое разбиение SQL-снимка на операторы

### 3.1 Вход / выход
Вход: строка SQL в UTF-8. Выход: список операторов в порядке появления. Каждый оператор содержит:
`ordinal` (с 1), `text` (точный срез исходных байтов), `byte_start`, `byte_end` (исключающий конец), `start_line`, `start_column`, `end_line`, `end_column`, `terminated_by_semicolon`.

### 3.2 Пошаговая машина состояний (для выполнения вручную)
Позиции строк/столбцов начинаются с `line=1`, `column=1`, смещение `offset=0`, начало текущего сегмента `segmentStart=0`, флаг `hasSqlToken=false`. Состояния: `normal`, `line_comment`, `block_comment`, `quoted`.

В состоянии `normal`:
1. Если два следующих символа `--`: перейти в `line_comment`, сдвинуть `offset` на 2 и обновить позицию для каждого символа.
2. Если символ `#`: перейти в `line_comment`, сдвинуть на 1.
3. Если два символа `/*`: запомнить начало блока, перейти в `block_comment`, сдвинуть на 2.
4. Если символ `'`, `"` или `` ` ``: установить `hasSqlToken=true`, запомнить кавычку и её позицию, перейти в `quoted`, сдвинуть на 1.
5. Если символ `;`: `endOffset = offset + 1`; обновить позицию; если `hasSqlToken=true`, добавить оператор `substr(sql, segmentStart, endOffset - segmentStart)` с текущими координатами (конец — позиция после `;`); затем `offset++`, `segmentStart=offset`, `segmentStartLine/Column` = текущие, `hasSqlToken=false`.
6. Если символ не пробельный: `hasSqlToken=true`. Сдвинуть `offset` на 1 и обновить позицию.
7. Обновление позиции: `\r\n` считается одним переводом строки; одиночный `\r` или `\n` увеличивает `line` на 1 и сбрасывает `column=1`; иначе `column++`.

В `line_comment`: идти до `\n` или `\r`, затем вернуться в `normal`.

В `block_comment`: при встрече `*/` вернуться в `normal`, сдвинув на 2; иначе идти дальше.

В `quoted`: удвоенная кавычка (`''`, `""`, `` `` ``) остаётся внутри строки и пропускается парой; одиночная закрывающая кавычка возвращает в `normal`; при поддерживаемом режиме обратного слэша `\` + следующий символ пропускаются парой.

После конца файла:
- состояние `quoted` → ошибка `UNTERMINATED_STRING` с байтом/строкой/столбцом открытия;
- состояние `block_comment` → ошибка `UNTERMINATED_COMMENT`;
- если `hasSqlToken=true` → добавить последний оператор без `;` (`terminated_by_semicolon=false`).
- Невалидный UTF-8 → `INVALID_UTF8`.

### 3.3 PHP
`AGI_php/src/Brain/TemporalLobe/SqlStatementLexer.php`, тест `AGI_php/tests/sql_statement_lexer.php`.

---

## 4. Алгоритм C — классификация оператора и пассивный скан

### 4.1 Классификация по ведущим ключевым словам
Пропуская пробельные символы и комментарии (`--...`, `#...`, `/*...*/`), прочитай не более двух первых слов вида `[A-Za-z_][A-Za-z0-9_]*`, переведи в верхний регистр.
- `[CREATE, TABLE] → CREATE_TABLE`;
- `[CREATE, X] → CREATE_X` (например `CREATE_INDEX`);
- первый `INSERT`, `REPLACE`, `UPDATE` → соответствующий вид;
- иной первый keyword → его имя (`DELETE`, `DROP`, `PRAGMA`, `CREATE_TEMP`, ...);
- пустой список → `UNKNOWN` и issue `EMPTY_OR_NON_KEYWORD_STATEMENT`.

Неподдерживаемые виды учитываются в счётчиках `statement_kinds`; они **не исполняются** и не считаются фактами.

### 4.2 Лимиты и ошибки
`maxStatements` — превышение бросает `SCAN_STATEMENT_LIMIT_EXCEEDED` без частичного результата.  
`maxCandidates` — превышение при сборе кандидатов бросает `SCAN_CANDIDATE_LIMIT_EXCEEDED` без частичного результата.  
`maxIssues` — собирается не более указанного числа issue; при превышении `issues_truncated=true`, но полный `issue_count` сохраняется.  
Ошибка разбора отдельного оператора (`SCHEMA_PARSE_ERROR`, `INSERT_PARSE_ERROR`, `UPDATE_PARSE_ERROR`) записывается в `issues` с ordinal, координатами и сообщением; сканирование продолжается.

### 4.3 Полный скан корпуса
```bash
php AGI_php/bin/sql-knowledge-scan.php --output=PATH/sql_full_scan.json --sample-issues=20
```
Программа читает все SQL-файлы из манифеста, проверяет Git blob SHA каждого файла, классифицирует операторы, в summary-режиме не хранит все кандидаты в памяти. Вывод содержит `file_count`, `statement_count`, `statement_kinds`, счётчики разобранных схем/строк/операций, `issue_count`, `issue_codes`, явные флаги `issue_codes_complete` и `issue_samples_truncated`, список `files` и `file_errors`.

---

## 5. Алгоритм D — ссылка на схему `CREATE TABLE`

Для каждого оператора `CREATE_TABLE`:
1. Пассивно разобрать `CREATE [IF NOT EXISTS] имя_таблицы (определения...) [хвостовые_опции]`.
2. Определения разделяются запятыми верхнего уровня; вложенные скобки учитываются счётчиком глубины.
3. Для каждого столбца сохранить: `ordinal`, `name`, `type_name`, `type_arguments` (точный текст в скобках, если есть), `not_null`, `inline_primary_key`, `inline_unique`, `auto_increment_declared`, `remaining_definition` (сырой текст после типа), `raw_definition`, `attributes_status=RAW_PRESERVED`.
4. Ограничения сохранить как `constraint_kind` (`PRIMARY_KEY`, `UNIQUE`, `FOREIGN_KEY`, `CHECK`, `OPAQUE_TABLE_CONSTRAINT`), `columns` (список имён внутри первых скобок), `raw_definition`, `parse_status`.
5. Хвостовые опции после `)` до `;` сохранить в `table_options_raw`; если их нет — пустая строка, статус `NONE`; если есть — `OPAQUE_NOT_INTERPRETED`. Точка с запятой в опции не входит.
6. Повторяющееся имя столбца (без учёта регистра) → `DUPLICATE_COLUMN`; отсутствие закрывающей `)` → `UNTERMINATED_TABLE_DEFINITION`; нет столбцов → `NO_COLUMNS`.
7. Результат имеет `parse_status=PARSED_SCHEMA_REFERENCE`, `admission_status=SCHEMA_REFERENCE_ONLY`, `execution_status=NOT_EXECUTABLE`, `review_required=true`.

### Конверт `unified-sql-schema-reference/1`
- `descriptorHash = SHA-256(JSON(schemaDescriptor))` с флагами `JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR`.
- `fingerprint = SHA-256(lengthPrefixed([origin_repository, origin_commit, source_path, lower(source_blob_sha), statement_ordinal, descriptorHash, parser_version]))`, где `lengthPrefixed(parts)` обновляет SHA-256 последовательностью `pack('N', strlen(utf8(part))) . utf8(part)`.
- `schema_id = "unified-sql-schema-" + первые 40 hex fingerprint`.

PHP: `SqlCreateTableParser.php`, `SqlKnowledgeScanner::buildSchemaCandidate()`.

---

## 6. Алгоритм E — строковый кандидат `INSERT` / `REPLACE`

### 6.1 Грамматика
```
INSERT|REPLACE INTO [schema.]table (col1, col2, ...) VALUES
    (scalar, scalar, ...)[, (...)]... [;]
```
- Идентификатор: слово `[A-Za-z_][A-Za-z0-9_$]*` или quoted `` `...` `` / `"..."` с удвоением кавычки; допускается квалификация через `.`.
- Строка: `'...'` с удвоением `'' → '`; пустая строка `''` допустима; `NULL` — отдельный тип, не пустая строка.
- Число: `[+-]?(?:[0-9]+(?:\.[0-9]*)?|\.[0-9]+)(?:[eE][+-]?[0-9]+)?`; целое, если вся запись совпадает с `^[+-]?[0-9]+$`, иначе `decimal`. Исходная десятичная запись (`12.340`) сохраняется как текст, не преобразуется в float.
- Функции и выражения (`NOW()`, `a+b`) запрещены → `UNSUPPORTED_EXPRESSION` / `UNSUPPORTED_TOKEN`.
- Число значений должно совпадать с числом столбцов → иначе `COLUMN_VALUE_COUNT_MISMATCH`.
- Лишние токены после строк → `UNSUPPORTED_TRAILING_SYNTAX`; повтор столбцов → `DUPLICATE_COLUMN`; пустой VALUES → `EMPTY_VALUES`.

### 6.2 Значение после разбора
Каждый скаляр хранится как `{type: string|integer|decimal|null, value: <строка или null>, raw: <точный исходный фрагмент>}`.

### 6.3 `canonical_row_hash`
```
canonicalJson = json_encode(
    { "columns": [имена столбцов в исходном порядке],
      "values":  [массив объектов {type, value, raw} в порядке столбцов] },
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
)
canonical_row_hash = hex(sha256(canonicalJson))
```
Внимание: порядок ключей в JSON — как указано (`columns`, затем `values`; внутри скаляра `type`, `value`, `raw`), без сортировки.

### 6.4 Fingerprint и identity строкового кандидата
```
parts = [
  origin_repository,
  origin_commit,
  source_path,
  lower(source_blob_sha),
  decimal(statement_ordinal),
  decimal(row_ordinal),
  lower(canonical_row_hash),
  parser_version
]
fingerprint = hex(sha256(concat over parts of pack('N', strlen(part)) . part))
candidate_id = "unified-sql-row-" + первые 40 hex fingerprint
```
Если изменить source blob или версию парсера, fingerprint меняется. Конверт `unified-sql-row-candidate/1` содержит все поля происхождения, `source_span`, `statement_kind`, `source_table`, `source_columns`, `source_values`, `decoded_values`, `canonical_row_hash`, `parser_version`, `rights_classification`, `admission_status=CANDIDATE`, `execution_status=NOT_EXECUTABLE`, `review_required=true`.

PHP: `SqlInsertStatementParser.php`, `SqlRowCandidateFactory.php`, `SqlKnowledgeScanner`.

---

## 7. Алгоритм F — кандидат операции `UPDATE`

Грамматика: `UPDATE [schema.]table SET col = scalar [, col = scalar]... WHERE <term> [AND <term>]... [;]`
- `scalar` — только строка/число/NULL из раздела 6.1.
- `term` — только `col = scalar` или `col IS [NOT] NULL`.
- `OR`, функции, выражения, отсутствие `WHERE`, дублирование присваиваний запрещены.
- Результат: `parse_status=PARSED_OPERATION_CANDIDATE`, `statement_kind=UPDATE`, `operation_kind=ROW_UPDATE`, `assignments` с `assignment_ordinal`, `predicate` AST, `pre_update_state={state_status:UNKNOWN_NOT_RECONSTRUCTED, rows:null}`, `post_update_state={state_status:NOT_COMPUTED, rows:null}`, `admission_status=OPERATION_CANDIDATE`, `execution_status=NOT_EXECUTABLE`.

Identity операции:
```
operationHash = hex(sha256(json_encode([
  "table" => source_table,
  "assignments" => assignments,
  "predicate" => predicate,
  "statement_sha256" => original_statement_sha256
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)))
parts = [origin_repository, origin_commit, source_path, lower(source_blob_sha),
         decimal(statement_ordinal), operationHash, parser_version]
fingerprint = lengthPrefixedSha256(parts)
candidate_id = "unified-sql-operation-" + первые 40 hex fingerprint
```
PHP: `SqlUpdateStatementParser.php`, `SqlOperationCandidateFactory.php`.

---

## 8. Алгоритм G — импорт кандидатов в SQL Memory Core IThink

### 8.1 Вход / выход
Вход: результат `SqlKnowledgeScanner::scan()` (JSON-совместимый массив). Выход: статус импорта, количество импортированных/неизменных записей по видам. Каждый кандидат записывается в namespace `unified_memory` с `lifecycle_status=candidate`.

### 8.2 Детерминированные идентификаторы (ручная формула)
Для источника:
```
sourceIdentityParts = [origin_repository, origin_commit, source_path, lower(source_blob_sha)]
sourceHash = lengthPrefixedSha256(sourceIdentityParts)
source_id = "unified-sql-source-" + первые 40 hex sourceHash
```
Для записи:
```
record_id =
  "unified-sql-schema-candidate-"    + первые 40 hex fingerprint  (kind=schema)
  "unified-sql-row-candidate-"       + первые 40 hex fingerprint  (kind=row)
  "unified-sql-operation-candidate-" + первые 40 hex fingerprint  (kind=operation)
```
`logical_key = fingerprint`. `record_type = sql_{schema|row|operation}_candidate`.

### 8.3 Содержимое записи (не терять ни одного поля)
```json
{
  "origin_repository": "...",
  "origin_component": "Rita/kb SQL snapshot",
  "transfer_format": "<format кандидата>",
  "transfer_fingerprint": "<64 hex>",
  "source_candidate_id": "<candidate_id или schema_id>",
  "candidate_kind": "schema|row|operation",
  "admission_status": "<исходный admission_status>",
  "execution_status": "NOT_EXECUTABLE",
  "review_required": true,
  "source_path": "Rita/kb/...",
  "source_blob_sha": "<40 hex>",
  "origin_commit": "<sha>",
  "rights_classification": "RIGHTS_REVIEW_REQUIRED|INTERNAL_USE_AUTHORIZED|LICENSED_REDISTRIBUTION",
  "candidate": { "<полный исходный конверт кандидата без изменений>" }
}
```
IThink `MemoryRepository::storeRecord()` канонизирует JSON (сортировка ключей), сохраняет версию 1 в `memory_record_versions`, пишет событие `MEMORY_RECORD_CREATED`. Предыдущие версии не перезаписываются.

### 8.4 Предварительные проверки импортёра
Для kind:
- `row`: `format=unified-sql-row-candidate/1`, `admission_status=CANDIDATE`, обязательные поля `candidate_id, row_ordinal, source_table, source_columns, source_values, decoded_values, canonical_row_hash, statement_kind`;
- `operation`: `format=unified-sql-operation-candidate/1`, `admission_status=OPERATION_CANDIDATE`, состояния `UNKNOWN_NOT_RECONSTRUCTED` и `NOT_COMPUTED` обязательны;
- `schema`: `format=unified-sql-schema-reference/1`, `admission_status=SCHEMA_REFERENCE_ONLY`, обязательны `schema_id, source_table, schema, statement_kind`.

Для всех: `execution_status=NOT_EXECUTABLE`, `review_required=true`, `fingerprint` — 64 hex, `source_blob_sha` — 40 hex, `rights_classification` из разрешённого списка, `source_span` содержит 7 полей (`statement_ordinal, byte_start, byte_end, start_line, start_column, end_line, end_column`). Нарушение → `InvalidArgumentException` с точным кодом.

### 8.5 Идемпотентность и конфликт
1. Если `memory_sources` не содержит `source_id`, добавить источник (`source_type=sql_source_snapshot`, locator `origin_repository:source_path`, metadata с repo/commit/path/blob_sha/rights, actor `knowledge_import`).
2. Прочитать запись по `record_id`.
3. Если записи нет — `storeRecord`; статус `IMPORTED_AS_CANDIDATE`.
4. Если запись есть — вычислить SHA-256 канонического JSON нового content. Если совпадает с `content_hash` сохранённой версии → `UNCHANGED`; если отличается → `RuntimeException` `Deterministic MIR Web SQL candidate record ID exists with different content` (коллизия/подмена запрещена).
5. Связать запись с источником: `memory_record_sources` (`source_role=origin`, `INSERT OR IGNORE`).
6. Evidence: `evidence_id = "unified-sql-evidence-" + первые 40 hex fingerprint`; если ещё нет в `memory_evidence`, добавить `evidence_type=rita_sql_candidate_provenance`, `assessment_status=unassessed`, `locator="<source_path> bytes <start>-<end> lines <sl>:<sc>-<el>:<ec> statement <ordinal>"`, metadata с kind/candidate_id/format/span/commit/blob_sha.

### 8.6 PHP и CLI
- `AGI_php/src/Brain/Cerebellum/SqlKnowledgeScanner.php`
- `AGI_php/src/Brain/Hippocampus/SqlCandidateMemoryImporter.php`
- `AGI_php/bin/sql-knowledge-import.php`

```bash
# Только разбор, без записи в БД:
php AGI_php/bin/sql-knowledge-import.php AGI_php/knowledge/source_snapshot/source/kb/27-formulas.sql --dry-run

# Импорт 52 кандидатов в изолированную in-memory БД:
php AGI_php/bin/sql-knowledge-import.php AGI_php/knowledge/source_snapshot/source/kb/27-formulas.sql --database=:memory:

# Импорт в рабочую SQLite-память IThink (путь по умолчанию из config/memory.php):
php AGI_php/bin/sql-knowledge-import.php AGI_php/knowledge/source_snapshot/source/kb/20-knowledge-schema.sql
```

---

## 9. Полный бумажный пример (проверяемый до байта)

Исходный оператор (52 байта включая `;`, без завершающего перевода строки):
```
INSERT INTO facts (id, label) VALUES (9, 'example');
```
Для расчёта `source_blob_sha` в примере использован файл с завершающим переводом строки `\n` (53 байта). Параметры источника: `origin_repository=creator-m1r/mir_web`, `origin_commit=02bdf01c173a6cbc46290b2a65f820f4ef3d38b3`, `source_path=Rita/kb/worked-example.sql`, `rights=RIGHTS_REVIEW_REQUIRED`.

1. Git blob SHA-1 содержимого файла с `\n` в конце: `a67c68c49048e63d96e875e7ce5e312f2e52249a`.
2. Лексер: один оператор `ordinal=1`, `byte_start=0`, `byte_end=52`, `start_line=1`, `start_column=1`, `end_line=1`, `end_column=53`, `terminated_by_semicolon=true`.
3. Парсер INSERT:
   - `source_table="facts"`, `source_columns=["id","label"]`;
   - `source_values=["9","'example'"]`;
   - `decoded_values=[{"type":"integer","value":"9","raw":"9"},{"type":"string","value":"example","raw":"'example'"}]`.
4. Каноническая строка для хеша:
```
{"columns":["id","label"],"values":[{"type":"integer","value":"9","raw":"9"},{"type":"string","value":"example","raw":"'example'"}]}
```
   `canonical_row_hash = 18c089150246fc270058381649ebedc097fa9b8892bde8a3293bcf994a4ae938`.
5. `lengthPrefixedSha256` от частей:
   `[creator-m1r/mir_web, 02bdf01c173a6cbc46290b2a65f820f4ef3d38b3, Rita/kb/worked-example.sql, a67c68c49048e63d96e875e7ce5e312f2e52249a, 1, 1, 18c089150246fc270058381649ebedc097fa9b8892bde8a3293bcf994a4ae938, unified-sql-insert-parser/1]`
   даёт `fingerprint = b0bc6ea28137bc7badbe5e33b20de66593a4108e3df3a26a57addac0ab5fc55d`.
6. `candidate_id = unified-sql-row-b0bc6ea28137bc7badbe5e33b20de66593a4108e`.
7. При импорте:
   - `sourceHash = 219c56973e11f26d7f2303f50f60859017e30b0940c44e585335a9207b47647c`;
   - `source_id = unified-sql-source-219c56973e11f26d7f2303f50f60859017e30b09`;
   - `record_id = unified-sql-row-candidate-b0bc6ea28137bc7badbe5e33b20de66593a4108e`;
   - `evidence_id = unified-sql-evidence-b0bc6ea28137bc7badbe5e33b20de66593a4108e`;
   - `lifecycle_status = candidate`, `execution_status = NOT_EXECUTABLE`.

Этот же расчёт проверяется автоматически в `AGI_php/tests/source_snapshot_pipeline.php` (фикстура аналогична; точные значения совпадают с отдельным ручным вызовом `SqlRowCandidateFactory`).

---

## 10. Портированные алгоритмы Риты: ручной и PHP-взгляд

Каждый перенесённый алгоритм имеет отдельную спецификацию; ниже — точка входа для бумажного выполнения и PHP-проверки. Исходные тексты Риты лежат в `source/brain/`, `source/docs/`, `source/kb/` без изменений.

| Алгоритм | Источник Риты | PHP IThink | Бумажный вход → выход | Локальная команда |
|---|---|---|---|---|
| Admission/import кандидатов | `brain/knowledge/RitaCandidateStore.php`, `world/RitaLearned.php` | `CandidateAdmissionPolicy.php`, `CandidatePackageImporter.php` | пакет `unified-candidate-transfer/1` → проверка полей → запись `candidate` в SQL Memory Core, идемпотентность | `php AGI_php/tests/candidate_package_importer.php` |
| Классификация сущности | `docs/06-WORLD-GRAPH.md` | `EntityEssenceClassifier.php` (EXP-107) | concept + traits essential/typical/accidental + observations → MATCH/REJECT/INDETERMINATE, unknown не становится отрицанием | `php AGI_php/tests/essence_classifier.php` |
| Разбиение корпуса обучения | `brain/learning/RitaSelfLearn.php::corpus` | `LearningCorpusPartitioner.php` (EXP-108) | источники/главы/абзацы → learn/check, каждый N-й в holdout, без holdout подтверждение запрещено | `php AGI_php/tests/corpus_partitioner.php` |
| Кольцевой обход графа | `brain/knowledge/world/RitaRings.php` | `KnowledgeGraphRingTraversal.php` (EXP-109) | seed-узлы + порядок типов связей + бюджет → кольца, пути, nearest, analogy-кандидаты | `php AGI_php/tests/graph_ring_traversal.php` |
| SQL schema-reference | `kb/*-schema.sql`, `kb/20-knowledge-schema.sql` | `SqlCreateTableParser.php` | CREATE TABLE → пассивный дескриптор столбцов/ограничений/сырых опций | `php AGI_php/tests/sql_create_table_parser.php` |
| SQL INSERT/REPLACE | `kb/27-formulas.sql`, `kb/*.sql` | `SqlInsertStatementParser.php`, `SqlRowCandidateFactory.php` | строки VALUES → типизированные значения + row hash + конверт кандидата | `php AGI_php/tests/sql_insert_parser.php`, `..._sql_row_candidate_factory.php` |
| SQL UPDATE | `kb/world/*.sql`, `kb/zzzz-*.sql` | `SqlUpdateStatementParser.php`, `SqlOperationCandidateFactory.php` | UPDATE SET/WHERE → пассивный AST и operation candidate, pre-state unknown | `php AGI_php/tests/sql_update_parser.php`, `..._operation_candidate_factory.php` |
| Реестр зависимостей схем | `kb/*` | `SqlSchemaDependencyRegistry.php` | явные декларации data→schema → SCHEMA_RESOLVED / UNRESOLVED / AMBIGUOUS / MISSING / COLUMN_MISMATCH | `php AGI_php/tests/sql_schema_dependency_registry.php` |
| Временные события/порядок | `docs/77-TIME.md`, `kb/world/94-quantities-time.sql` | `TemporalEventEnvelopeFactory.php`, `TemporalOrderingResolver.php` | 4 независимые оси времени → событие-кандидат; reviewed precedence → ORDER_TOTAL/PARTIAL/CYCLE | `php AGI_php/tests/temporal_event_envelope_factory.php`, `..._ordering_resolver.php` |
| Пробелы/конфликты свидетельств | там же | `TemporalGapConflictAnalyzer.php` | reviewed assertions + coverage windows → конфликты и EVIDENCE_COVERAGE_GAP | `php AGI_php/tests/temporal_gap_conflict_analyzer.php` |
| Гипотезы состояния и сравнение | там же | `TemporalStateHypothesisEngine.php`, `TemporalHypothesisComparisonEngine.php`, `TemporalHypothesisComparisonWorkflow.php`, `TemporalHypothesisComparisonSqliteRepository.php`, `TemporalHypothesisReviewWorkflow.php` | assertions → альтернативы → попарное сравнение → append-only история → человеческое решение | `php AGI_php/tests/temporal_state_hypothesis_engine.php`, `..._comparison_engine.php`, `..._comparison_workflow.php`, `..._comparison_history.php`, `..._review_workflow.php` |
| Полный KB snapshot pipeline | `Rita/kb`, `Rita/brain`, ... | `SourceSnapshotScanner.php`, `SourceSnapshotCatalog.php`, `SqlKnowledgeScanner.php`, `SqlCandidateMemoryImporter.php` | инвентаризация → проверка blob SHA → пассивный SQL-скан → кандидаты → SQL Memory Core | `php AGI_php/tests/source_snapshot_pipeline.php` |

Все перечисленные локальные тесты выполнены 2026-12-20 на PHP 8.5.10 и завершились `PASS`; общий набор `php AGI_php/tests/run.php` также завершился `402 passed, 0 failed`. Фактический вывод и команды зафиксированы в `docs/brain/Hippocampus/EXP-110_RITA_KB_FULL_TRANSFER_PIPELINE.md`. Это локальная проверка, не CI.

---

## 11. Контрольный список приёмки (проверяется вручную)

1. `FULL_TRANSFER_MANIFEST.json` существует, формат `ithink-source-transfer-manifest/1`, число записей равно `file_count`.
2. `source-snapshot-inventory.php --verify=...` возвращает `MANIFEST_VERIFIED`, `errors=[]`.
3. Все 2 279 SQL-файлов `source/kb` присутствуют; контрольные суммы совпадают с манифестом.
4. `source/brain/` содержит 509 неизменённых PHP-файлов Риты; ни один из них не подключён к автозагрузке IThink (`source/` не входит в PSR-4 `IThink\AgiPhp\*`).
5. `sql-knowledge-import.php ... --dry-run` не создаёт БД и не меняет файлы; `sql_executed=false`.
6. Импорт в `:memory:` создаёт записи только со статусом `candidate`, `execution_status=NOT_EXECUTABLE`, `review_required=true`, с источником и evidence.
7. Повторный импорт даёт `unchanged`, изменение содержимого при том же fingerprint отклоняется.
8. Ни один SQL-оператор из `source/kb` не выполнялся как SQL в IThink.
9. Все 39 capability/unified тестов `AGI_php/capability and unified tests` и общий `AGI_php/tests/run.php` (402 passed, 0 failed) проходят локально.
10. `RIGHTS.md` содержит границу прав и указание CC BY-SA для `lex`.

## 12. Честные границы выполненной работы

- Полный SQL-скан корпуса выполнен в пассивном режиме и разобрал 1 132 `CREATE TABLE`, 9 135 операторов строк (911 237 строк) и 118 `UPDATE`; 3 002 оператора не поддержаны узкой грамматикой и явно перечислены в issue-отчёте (1 106 `INSERT_PARSE_ERROR`, 19 `UPDATE_PARSE_ERROR` в первых 1 000 issue на файл; полный счётчик сохранён).
- Массовый импорт всех 911 237 строк в постоянную SQLite-базу IThink **не выполнялся**: это отдельное явное решение оператора; импортёр поддерживает файл за файлом с явным лимитом кандидатов и без частичного результата при превышении.
- PHP-мозг Риты из `source/brain/` намеренно не исполняется и не подключён к Engine IThink: он сохранён как неизменяемый источник для поэтапного портирования. Портированные алгоритмы работают как внутренние процедуры единого runtime в отделах `AGI_php/src/Brain/`.
- Источник истины по правам — `RIGHTS.md`; до подтверждения правообладателя публичная перелицензия MIT на импортированные исходники не распространяется.
