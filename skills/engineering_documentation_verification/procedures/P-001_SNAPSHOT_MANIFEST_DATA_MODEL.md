# P-001 — формальная модель данных Snapshot Manifest

**Artifact ID:** P001-DATA-MODEL-001  
**Версия:** 0.1.0-draft | **Дата:** 2026-12-17  
**Связь:** P-001 v0.1.0-draft; P001-TEST-SUITE-001  
**Статус:** DRAFT — логическая модель и предложение формата; runtime-формат не утверждён, реализация не подтверждена.  
**Домен:** ENGDOC — PROPOSED, NOT RESERVED | **CMP/SK ID:** UNASSIGNED  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

> Документ определяет модель данных для воспроизводимой регистрации входного комплекта. Он не утверждает, что формат уже используется IThink, что filesystem API обеспечивает описанную атомарность или что манифест имеет юридическую силу.

## 1. Назначение и границы

Модель задаёт сущности, обязательность атрибутов, идентичности, семантику неизвестных значений, построение digest, проверку целостности и эволюцию схемы. Две независимые реализации, получив одинаковые наблюдения и одинаковую версию правил, должны получить семантически эквивалентное представление snapshot.

Модель касается только регистрации файловой структуры и байтового состояния. Она не устанавливает подлинность автора, юридическую значимость подписи, нормативную применимость КД, корректность чертежей или отсутствие вредоносного содержимого.

### 1.1. Идентичности, которые нельзя смешивать

1. **Path identity** — идентичность записи в snapshot по scope, точному относительному пути, представлению пути и типу объекта.
2. **Content identity** — идентичность последовательности фактически прочитанных байтов, выраженная алгоритмом, digest и длиной.
3. **Filesystem object identity** — наблюдаемая идентичность объекта FS (device/inode/file-id), если среда предоставляет её надёжно; не переносима между FS и не заменяет первые два вида.
4. **Snapshot identity** — идентичность регистрации, включая scope, правила обхода, записи и статус.
5. **Manifest byte identity** — идентичность точных байтов опубликованного манифеста.
6. **Evidence identity** — идентичность доказательного артефакта/события и его происхождения.

Одинаковый digest не означает один и тот же документ; одинаковый путь в разных snapshot не означает один и тот же объект; одинаковый inode не доказывает неизменность содержимого.

## 2. Семантика значений

- **Absent** — поле не предоставлено.
- **Null** — поле присутствует со значением null, если schema это разрешает.
- **Unknown** — значение существует, но не установлено надёжно.
- **Not applicable** — свойство неприменимо к типу записи.
- **Unavailable** — значение невозможно получить из-за доступа или среды.

Эти состояния не взаимозаменяемы. Unknown запрещено кодировать пустой строкой, нулём, false, пустым массивом или default. Отсутствие поля не означает null. Пустой массив доказывает отсутствие элементов только при полном завершённом обходе.

## 3. Верхнеуровневая структура

SnapshotManifest состоит из:
- ManifestHeader;
- ScopeDescriptor[];
- EnumerationPolicy;
- ManifestEntry[];
- Observation[] — ошибки и наблюдения;
- Exclusion[] — явно исключённые объекты/области;
- DuplicateGroup[] — обнаруженные дубликаты/коллизии;
- ResourceLedger;
- CompletionSummary;
- IntegrityBlock;
- ProvenanceBlock.

### 3.1. ManifestHeader

Обязательные поля:
- `record_type = SNAPSHOT_MANIFEST`;
- `schema_id = P001-SNAPSHOT-MANIFEST`;
- `schema_version`;
- `serialization_profile`;
- `procedure_id = P-001`;
- `procedure_version`;
- `snapshot_id`;
- `created_at` — UTC timestamp либо Unknown с причиной;
- `producer` — реализация и версия либо Unknown;
- `request_ref`;
- `status`;
- `classification` — режим конфиденциальности/доступа.

Нельзя создавать фиктивные timestamps, producer version, request identity или COMPLETE при неизвестных данных.

### 3.2. ScopeDescriptor

Поля: `scope_id`, `root_label`, `root_locator` (чувствительный путь, подчинённый policy), `root_kind` (FILESYSTEM_DIRECTORY, SINGLE_FILE, ARCHIVE_CONTAINER или явно объявленный тип), `path_base`, `include_rules[]`, `exclude_rules[]`, `symlink_policy` (NO_FOLLOW, RECORD_ONLY, FOLLOW_WITHIN_SCOPE, FOLLOW_EXPLICITLY_AUTHORIZED, UNKNOWN), `overlap_group`, `case_sensitivity` (CASE_SENSITIVE, CASE_INSENSITIVE, PLATFORM_DEFINED, UNKNOWN), `unicode_policy`, `scope_status` (COMPLETE, PARTIAL, BLOCKED, UNKNOWN).

Каждый root регистрируется отдельно. Пересечение roots выявляется явно; один объект не должен незаметно дублироваться или исчезать.

## 4. Типизированная модель ManifestEntry

Общий Envelope:
- `entry_id` — уникален внутри snapshot;
- `scope_id`;
- `entry_type` — FILE, DIRECTORY, SYMLINK, SPECIAL, ERROR, FUTURE_UNKNOWN;
- `path` — относительный путь;
- `path_encoding` — UTF8_VALID, RAW_BYTES_ESCAPED, PLATFORM_OPAQUE, UNKNOWN;
- `path_sort_key` — детерминированный байтовый ключ;
- `path_identity`;
- `observed_metadata`;
- `observation_status` — STABLE, UNSTABLE, PARTIAL, UNREADABLE, UNKNOWN;
- `findings[]`;
- `observed_at` либо Unknown;
- `source_observation_refs[]`.

Поля конкретного типа валидируются ровно по одной ветви schema. Неизвестный тип нельзя молча преобразовать в FILE или SPECIAL.

### 4.1. FileEntry

Поля:
- `entry_type = FILE`;
- `read_status`: READ_COMPLETE, READ_PARTIAL, READ_FAILED, NOT_ATTEMPTED, CHANGED_DURING_READ, UNKNOWN_OUTCOME;
- `bytes_read` — неотрицательное целое только если измерено;
- `size_before`, `size_after`, `mtime_before`, `mtime_after` — наблюдаемые значения либо Unknown;
- `content_digest` — DigestRecord только при полном стабильном чтении;
- `read_chunk_size`, `read_attempts`;
- `stability_check`;
- `content_identity` — производная ссылка на DigestRecord, иначе Unknown.

DigestRecord:
- `algorithm = SHA-256` для базового профиля;
- `digest_encoding = lowercase-hex`;
- `digest_value` — ровно 64 lowercase hex symbols;
- `digest_scope = EXACT_BYTES_READ`;
- `byte_length`;
- `computed_by`;
- `verification_status`: NOT_INDEPENDENTLY_VERIFIED, INDEPENDENTLY_RECOMPUTED_MATCH, MISMATCH, UNKNOWN.

Digest не является content identity при частичном чтении, изменении файла во время чтения или неопределённом источнике байтов. Нулевой файл — существующий файл с digest пустой последовательности, если чтение завершено.

### 4.2. DirectoryEntry

Поля: `entry_type = DIRECTORY`, `enumeration_status` (ENUMERATED_COMPLETE, ENUMERATED_PARTIAL, ENUMERATION_FAILED, NOT_ENUMERATED), `child_entry_ids[]`, `child_count_observed`, `unresolved_child_count`, `directory_identity`.

Каталог не получает content_digest. Хэширование дерева — отдельная сущность TreeDigest с отдельным профилем. Digest списка имён нельзя называть хэшем содержимого каталога.

### 4.3. SymlinkEntry

Поля: `entry_type = SYMLINK`, `link_target_representation` (UTF8_TEXT, RAW_BYTES_ESCAPED, PLATFORM_OPAQUE, UNKNOWN), `link_target` либо Unknown/Unavailable, `resolution_policy`, `resolution_status` (NOT_FOLLOWED, RESOLVED_WITHIN_SCOPE, RESOLVED_OUTSIDE_SCOPE, BROKEN, LOOP_DETECTED, PERMISSION_DENIED, UNKNOWN), `resolved_entry_ref`, `target_content_digest`.

Текст ссылки не разрешает читать цель. NO_FOLLOW MUST NOT вызывать обход цели. Digest цели допускается только после отдельного чтения и регистрации её собственного FileEntry.

### 4.4. SpecialEntry

Для сокетов, устройств, FIFO, reparse points, cloud placeholders и других специальных объектов: `entry_type = SPECIAL`, `special_kind` или UNKNOWN, `platform_type_code`, `read_policy` (NOT_READ, READ_EXPLICITLY_AUTHORIZED, UNSUPPORTED), `handling_status` (RECORDED, EXCLUDED_BY_POLICY, BLOCKED, UNKNOWN). Digest по умолчанию отсутствует. Специальный объект нельзя читать как обычный файл без отдельного безопасного контракта.

### 4.5. ErrorEntry и Observation

Ошибка обхода/чтения — наблюдение, а не отсутствие записи. Поля: `observation_id`, `phase`, `target_path_ref`, `error_class`, `platform_error_code`, `message_redacted`, `retryable` (true/false/Unknown), `retry_count`, `effect_on_completeness`, `timestamp`, `recovery_action`, `terminal_disposition`.

ErrorEntry используется, если объект невозможно классифицировать, но факт проблемы должен остаться видимым. Ошибка самого процесса регистрируется в Observation/Execution Trace.

### 4.6. FUTURE_UNKNOWN

При неизвестном типе объекта реализация сохраняет доступный raw type code, не читает содержимое, не делает непроверенный mapping, отмечает FUTURE_UNKNOWN, ограничивает итог PARTIAL/BLOCKED и сохраняет причину/среду наблюдения.

## 5. Метаданные и время

Метаданные — наблюдения, а не криптографическое доказательство. Размер, права, owner, inode и времена могут быть неточны или иметь разную семантику в разных FS.

Для каждого времени фиксируются семантика (created/modified/observed/ingested), UTC или исходный offset-aware формат, precision, clock source/uncertainty если доступны, причина Unknown. Wall-clock и monotonic clock не смешиваются. Monotonic time допустим для длительности и порядка событий внутри одного процесса, но не как глобальная дата.

## 6. Пути, Unicode и сортировка

1. Путь внутри scope хранится относительно root, если это не теряет идентичность.
2. Абсолютный root locator хранится отдельно и может быть зашифрован/редактирован.
3. Логический разделитель — `/`; преобразование платформенных разделителей фиксируется.
4. Нельзя удалять точки, пробелы, trailing spaces, ведущие нули или символы, меняющие исходное имя.
5. Нельзя применять NFC/NFD/NFKC/NFKD к исходной идентичности без сохранения оригинала и отдельного comparison key.
6. Валидный UTF-8 сохраняется; невалидные последовательности кодируются обратимо (base64/hex с обозначением кодировки); lossy replacement запрещён.
7. Case-folding и сравнение имён зависят от FS; collision detection не подменяет исходный путь.
8. Canonical entries сортируются по байтам `path_sort_key`, затем `entry_type`, затем стабильному tie-breaker. Сортировка по локали запрещена.
9. Коллизии после нормализации/case folding регистрируются отдельно; записи не сливаются.

## 7. Canonical serialization — проект P001-CJSON-0.1

Цель — независимое вычисление manifest digest без зависимости от порядка map keys, локали, pretty-print, line endings или порядка обхода.

Предлагаемый ограниченный JSON-профиль:
- UTF-8 без BOM; один JSON object; без insignificant whitespace;
- ключи объекта сортируются лексикографически по UTF-8 bytes;
- set-like массивы (entries, observations, exclusions, duplicate groups) сортируются по объявленному ключу; sequence/trace сохраняют порядок;
- числа — целые десятичные без ведущих нулей, floating point запрещён;
- timestamps — фиксированный RFC 3339 UTC формат либо explicit Unknown object;
- неизвестные поля запрещены в строгой schema version, если не находятся в extension namespace;
- null допускается только для явно nullable полей; duplicate JSON keys запрещены;
- допустимый UTF-8 сохраняется напрямую, экранируются обязательные JSON control characters, кавычка и обратная косая черта;
- canonical byte stream не содержит завершающего LF; human-readable view может его иметь, но LF не входит в digest.

Это предложение, а не утверждённый стандарт. До реализации выбрать проверенный canonical JSON стандарт/библиотеку либо утвердить собственный полностью тестируемый профиль. Разные профили не могут иметь один serialization_profile.

### 7.1. Canonicalization pipeline

1. Проверить schema version и все type variants.
2. Проверить обязательность полей и типы.
3. Запретить NaN, Infinity, duplicate keys и невалидные Unicode scalar sequences в обычных строках.
4. Неизвестные поля вынести в extension namespace либо завершить BLOCKED_SCHEMA.
5. Нормализовать только формат представления, не исходные пути.
6. Отсортировать только set-like массивы.
7. Сериализовать объекты с упорядоченными ключами.
8. Сформировать canonical UTF-8 bytes.
9. Повторно распарсить независимым parser и проверить семантическое равенство.
10. Вычислить digest exact canonical bytes.
11. Записать профиль, длину и digest.
12. При read-back повторно вычислить digest и сравнить.

## 8. Производные идентификаторы и digest

### 8.1. Path identity

Логическая форма: `(snapshot_id, scope_id, path_encoding, exact_relative_path_bytes, entry_type)`. Может храниться tuple или digest с domain separation. Hash path identity не является hash содержимого.

### 8.2. Content identity

Логическая форма стабильного полностью прочитанного файла: `(digest_algorithm, digest_value, byte_length)`. SHA-256 вычисляется над точными байтами успешного чтения от начала до EOF. При нестабильном чтении content_identity = UNKNOWN/INVALIDATED; промежуточный digest допустим только как diagnostic partial digest.

### 8.3. Snapshot identity

`snapshot_id` плюс неизменяемая ссылка на canonical manifest digest. ID не выводится только из времени или пути; алгоритм его генерации должен быть выбран runtime-спецификацией.

### 8.4. Manifest digest

`manifest_digest = SHA-256(canonical_manifest_bytes_without_integrity_block)`.

IntegrityBlock исключается во избежание самоссылки и содержит algorithm, serialization_profile, canonical_byte_length, manifest_digest, digest_scope, computed_at, computed_by, read_back_status, signature_status (NOT_SIGNED/SIGNED/UNKNOWN), signature_ref при существующей и проверенной подписи.

SHA-256 digest не равен цифровой подписи и не подтверждает автора/дату. Подписание требует отдельной спецификации signed payload, алгоритма, trust model и управления ключами.

### 8.5. Entry-set digest

Опциональный digest набора записей допустим только с точной сериализацией и domain separator (например `P001-ENTRYSET-v1\\0`). Неоднозначная конкатенация строк запрещена. Порядок, encoding и byte lengths входят в профиль.

## 9. Duplicate groups и коллизии

Различать: одинаковые байты в разных путях; одинаковое имя в разных каталогах; case-folding collision; platform-normalization collision; hard link на один filesystem object; symlink на один target; повторное включение из пересекающихся roots.

Группа содержит `duplicate_group_id`, `duplicate_kind`, `member_entry_ids[]`, `detection_basis`, `confidence`, `unresolved_questions[]`. Content-equal требует проверенных digests; name/path collision — определённого сравнения. Ни одна duplicate group не разрешает удалять или сливать записи.

## 10. CompletionSummary и статусы

Поля: `enumeration_complete`, `all_regular_files_read`, `all_read_files_stable`, `all_objects_classified`, `unresolved_count`, `error_count`, `excluded_count`, `limit_reached`, `manifest_read_back_verified`, `status`, `status_reasons[]`.

- **COMPLETE** — scope перечислен, политика применена, требуемые файлы стабильно прочитаны, нет unresolved/error/limit, read-back verified.
- **PARTIAL** — данные есть, но scope неполон или объект/классификация/проверка не завершены.
- **BLOCKED** — продолжать небезопасно или некорректно.
- **FAILED** — внутренняя ошибка или нарушение инварианта.
- **UNKNOWN_OUTCOME** — нельзя установить, произошло ли завершение/публикация.
- **CANCELLED** — корректно зафиксированная отмена.

COMPLETE запрещён при UNKNOWN, PARTIAL, UNREADABLE, CHANGED_DURING_READ, неучтённых exclusions или неизвестном числе пропущенных объектов.

## 11. ResourceLedger и ProvenanceBlock

ResourceLedger фиксирует измеренные wall/monotonic duration, число каталогов и entries по типам, bytes read, max buffer, attempts/retries, errors, limits/cutoff, peak memory/CPU если измеримы, parallelism и termination reason. Неизмеримое значение — Unknown с причиной, не фиктивное число.

ProvenanceBlock содержит источник запроса, procedure/schema/serialization versions, implementation, platform, execution trace, independent verification, fixture/test run, предыдущий snapshot. Evidence содержит тип, источник, время, digest evidence artifact, доступ, reviewer, метод получения и ограничения. Секреты и содержимое инженерных документов не копируются в общедоступный журнал.

## 12. Schema evolution

1. Schema version immutable; изменение семантики поля требует новой версии.
2. PATCH исправляет формулировку/ошибку без изменения сериализуемой семантики.
3. MINOR добавляет необязательные поля/варианты только при определённой обратной совместимости.
4. MAJOR допускает breaking changes; migration mapping обязателен.
5. Reader сообщает unsupported major version, а не угадывает.
6. Unknown enum сохраняется как raw/unknown и снижает статус, если влияет на полноту.
7. Удалённые поля не переиспользуются под новую семантику.
8. Миграция создаёт новый manifest со ссылкой на source manifest и migration procedure; исходник не меняется.
9. Старый digest не пересчитывается под новой сериализацией без сохранения исходных bytes и digest.
10. Compatibility matrix: reader version × schema version × serialization profile × migration version.

## 13. Инварианты

- INV-DM-001: каждый Entry относится ровно к одному Snapshot и одному Scope.
- INV-DM-002: path identity уникален внутри scope snapshot; коллизия не маскируется.
- INV-DM-003: content digest существует только при полном чтении определённых байтов.
- INV-DM-004: нестабильное чтение исключает COMPLETE.
- INV-DM-005: errors/unresolved/exclusions отражены явно.
- INV-DM-006: Unknown не превращается в default.
- INV-DM-007: canonical digest вычисляется только по зафиксированному profile.
- INV-DM-008: manifest digest не включает IntegrityBlock.
- INV-DM-009: исходные файлы не изменяются.
- INV-DM-010: одинаковый content digest не объединяет path entries.
- INV-DM-011: metadata не подменяет content digest.
- INV-DM-012: schema evolution сохраняет проверяемость исходной версии.
- INV-DM-013: read-back выполняется до COMPLETE.
- INV-DM-014: статус выводится из наблюдений и правил.
- INV-DM-015: set-like arrays имеют детерминированный порядок.
- INV-DM-016: чувствительные пути/данные защищены access policy.

## 14. Проверки модели

Нужны schema positive/negative tests каждого Entry variant; required/optional/null/unknown distinctions; canonical serialization golden vectors; duplicate JSON key rejection; Unicode NFC/NFD distinct-path; invalid UTF-8 round-trip; case-sensitive/case-insensitive collisions; SHA-256 empty/known-vector/stream-boundary; partial read/mutation invalidation; self-digest exclusion; read-back tampering; version compatibility; unknown future type; cross-process/platform determinism; redaction/access policy.

Golden vectors не выдумываются: они создаются независимым генератором после утверждения canonical profile, сверяются минимум двумя реализациями и включаются в versioned fixtures.

## 15. Открытые решения — блокируют утверждение

1. Выбор canonical JSON standard/library или собственного профиля.
2. Representation raw non-UTF-8 paths на каждой поддерживаемой платформе.
3. Генерация snapshot_id и collision handling.
4. Минимальный состав метаданных с учётом приватности.
5. Filesystem snapshot semantics для изменяющихся каталогов и hard links.
6. Atomic publication и reconciliation при UNKNOWN_OUTCOME.
7. Подпись, trust model и key custody, если нужна юридическая доказательность.
8. ACL, alternate data streams, resource forks, sparse files, extended attributes, cloud placeholders.
9. Ресурсные лимиты и момент применения.
10. Сопоставление с реальными runtime-контрактами AL-AR04-073 и AL-AR04-121 без объявления нового API.

До решения пункта возможность остаётся UNKNOWN/OUT_OF_SCOPE/BLOCKED. Молчаливый default запрещён.

## 16. Зрелость и выход из DRAFT

S1/S2 — предварительная зрелость спецификации; полнота логической модели не означает утверждение serialization profile. I0 — реализация не подтверждена. E0 — независимые golden vectors и реальные execution evidence отсутствуют.

ACCEPTED_SPEC требует решений по открытым вопросам, независимого ревью, двух независимых parser/validator реализаций, golden vectors, тестов детерминизма, traceability на P-001 и 18 тестов, подтверждения runtime boundaries и решения владельца домена.

## 17. История изменений

| Версия | Дата | Изменение |
|---|---|---|
| 0.1.0-draft | 2026-12-17 | Модель сущностей, идентичности, Entry variants, canonical serialization proposal, digest scope, статусы, provenance, resource ledger, schema evolution, invariants, validation plan and open decisions. |
