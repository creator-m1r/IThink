# Матрица трассируемости миграции legacy-навыка проверки КД

**Версия:** 0.1.0-draft  
**Дата:** 2026-12-17  
**Статус:** рабочая карта миграции; не является доказательством завершённого переноса  
**Формальный домен/ID:** UNASSIGNED — ENGDOC остаётся PROPOSED, NOT RESERVED  
**Правило:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Назначение

Документ связывает существующие legacy-материалы проверки инженерной документации с кандидатными областями компетенции, архитектурными контрактами ядра, будущими алгоритмами и проверками. Он нужен, чтобы последующие изменения дополняли исходные документы, а не заменяли их краткими пересказами.

Карта отражает инвентаризацию дерева репозитория и выборочное чтение указанных файлов. Она не заявляет, что все вложенные материалы 01–28 полностью перепроверены по официальным стандартам, что все тесты исполнены или что все процедуры реализованы.

## 2. Инвентаризация текущих артефактов

| Путь | Наблюдаемое содержимое | Интерпретация |
|---|---|---|
| skills/engineering_documentation_verification/SKILL.md | Полный рабочий процесс A–H, входы, нормативная база, чертежи, схемы, спецификации, связи, статусы и формат замечания | Legacy specification; не переписывать и не сокращать |
| skills/engineering_documentation_verification/README.md | Навигация по legacy-навыку и ссылкам на аудит/шаблоны | Навигационный файл |
| standards/README.md | Индекс нормативных материалов | Требует проверки пофайловой актуальности |
| standards/FILES_STATUS.md | Утверждает, что полные тексты стандартов не загружены; фиксирует приоритеты и дату инвентаризации 2026-12-14 | Датированный статус; перепроверять |
| standards/summaries/01–28 | 28 TXT-карт, включая классификацию, чертежи, спецификации, схемы, автоматизацию, нормоконтроль, применимость, evidence, декомпозицию и тестовые сценарии | Методические материалы; не эквивалент официальным текстам |
| standards/summaries/TXT_INDEX.txt | Индекс TXT-карт | Навигация |
| procedures/README.md | P-001 имеет draft-спецификацию; P-002–P-009 остаются планом | Спецификация P-001 существует; реализация и прохождение тестов не подтверждены |
| checklists/README.md | Перечень планируемых контрольных листов | Нельзя считать выполненными |
| test_cases/README.md | Перечень планируемых тестовых наборов | Нельзя считать наборами исполненных тестов |
| MIGRATION_AUDIT_ENGDOC_2026-12-17.md | Предыдущий аудит миграции и ограничения | Сохраняется как история |
| skills/REGISTRY.md | ENGDOC=PROPOSED; legacy запись; CMP/SK ID отсутствуют | Источник истины по ID |

## 3. Трассировка по кандидатным функциям

| Кандидатная функция | Legacy-раздел/материалы | Будущий артефакт | Тестовые направления | Неразрешённые пробелы |
|---|---|---|---|---|
| Манифест и целостность | SKILL.md этап A; summaries/01, 19, 20 | Атомарный алгоритм манифеста + схема evidence | повреждение, дубликат, hash mismatch, неполный файл | точная поддержка форматов и инструменты не проверены |
| Нормативная применимость | SKILL.md раздел 3; summaries/11, 14, 21; FILES_STATUS.md | Алгоритм ApplicabilityDecision и реестр источников | будущая дата, отмена, поправка, конфликт юрисдикции | актуальность всех записей не перепроверена |
| Классификация и комплектность | SKILL.md этап B; summaries/01, 22, 23 | Алгоритм классификации + матрица комплектности | отсутствующий/лишний документ, внешний документ, дерево состава | нет завершённой таблицы правил для всех типов изделий |
| Идентификаторы и реквизиты | SKILL.md этап C; summaries/02, 24, 27, 28 | Алгоритм проверки ID и title block | дубликат ID, несовпадение исполнения/наименования, неполные реквизиты | тесты 26/28 требуют независимого прогона |
| Чертежи | SKILL.md этап D; summaries/03, 04, 15, 25, 26 | Профиль чертежа и атомарные проверки | геометрия листа, масштаб, виды, размеры, допуски, читаемость | нормативный FAIL требует точного официального пункта |
| Схемы | SKILL.md этап E; summaries/06–09, 17 | Профили типов схем и граф соединений | связи, ответвления, УГО, позиционные метки, контакты | правила нельзя переносить между типами схем |
| Спецификации и ведомости | SKILL.md этап F; summaries/05, 16 | Алгоритм структуры спецификации и сопоставления позиций | пропуск, дубль, количество, вложенные сборки | уточнить источники и форматы таблиц |
| Междокументные отношения | SKILL.md этап G; summaries/18, 22 | Алгоритм построения/проверки графа документов | осиротевшие ссылки, циклы, конфликт версии/количества | определить устойчивые ID сущностей и relation semantics |
| Заключение и повторная проверка | SKILL.md этап H; summaries/19, 20, 26, 28 | Report builder + retest lifecycle | неверный статус, отсутствующий evidence, регрессия | независимые исполнители и эталонные наборы не подтверждены |

## 4. Трассировка к AL-AR04-073

Проверенная спецификация: docs/architecture/00AR-04_AL-AR04-073_UNIFIED_COGNITIVE_RUNTIME_FUNCTIONAL_SKILL_INVOCATION_SHARED_STATE_LONG_TERM_MEMORY.md, версия 1.0, зрелость L1.

### 4.1. SkillDefinition
AL-073 задаёт поля: skill_id, skill_version, domain, purpose, input_schema, output_schema, preconditions, contraindications, memory_permissions, dependencies, resource_limits, procedure_ref, tests_ref, maturity.

Для доменного навыка проверки КД необходимо заполнить эти поля в соответствии с утверждённой схемой. Этот документ не создаёт новую схему SkillDefinition.

### 4.2. SkillExecution
AL-073 задаёт: execution_id, task_id, skill_id, skill_version, contract_hash, input_refs, state, resource_usage, output_ref, validation_ref, error_ref.

Проверка должна сохранять ссылки на исходный комплект и результаты, а не копировать всю долговременную память в навык.

### 4.3. Вызов
Существующий логический порядок:
1. согласованное Working State;
2. resolve совместимой версии навыка;
3. проверка identity, активной задачи и контракта;
4. сбор типизированных входов;
5. NEEDS_INPUT для недостающих обязательных входов;
6. memory access policy;
7. проверка предусловий и BLOCKED;
8. изолированное исполнение с ограниченными ресурсами;
9. проверка результата по output_schema и acceptance criteria;
10. REJECTED_WITH_EVIDENCE при неуспехе;
11. версионированный кандидат в общем состоянии и commit только при согласованности.

Это логический контракт AL-073, не доказательство работающего runtime.

## 5. Трассировка к AL-AR04-121

Проверенная спецификация: docs/architecture/00AR-04_AL-AR04-121_COMPOSITIONAL_SKILL_EXECUTION_CONTRACT_VERIFICATION_GOVERNANCE.md.

Для композиции кандидатных функций необходимо применять:
- ComponentSkill с точной версией и provenance;
- типизированные input/output, единицы, nullability, временную семантику и provenance;
- preconditions, hold-conditions, postconditions, termination conditions;
- failure modes, recovery contract, side effects, resource profile, authority requirements;
- InterfaceBinding с явными путями producer output → consumer input;
- CompositionEdge с guard, ordering constraint, failure transition и evidence;
- CompositeContract с assumptions, guarantees, unresolved obligations и verification scope;
- ExecutionTrace с состояниями, наблюдениями, разрешениями, действиями, побочными эффектами и terminal status;
- CompositionProofRecord с проверенными/непроверенными путями, контрпримерами, абстракцией модели, версией инструмента и рецензентом.

AL-121 различает CompositionStatus, ExecutionStatus и EvidenceStatus. Их нельзя сводить к одному PASS/FAIL.

### 5.1. Важные запреты AL-121
- не считать одинаковые имена полей одинаковой семантикой;
- не делать неявные преобразования типов и единиц;
- не превращать UNKNOWN в обычное значение;
- не ослаблять предусловия ради непротиворечивой модели;
- не повторять неидемпотентную операцию без сверки фактического состояния;
- UNKNOWN_OUTCOME блокирует зависимые действия до reconciliation;
- композиционный пакет не является разрешением на исполнение;
- AL-121 не выдаёт authorization, это отдельная обязанность AL-071; runtime orchestration принадлежит AL-028;
- изменение компонента/контракта/модели инвалидирует затронутые проверки и требует новой версии композиции.

## 6. Отсутствующие связи, которые нельзя домысливать

1. Реальные исполняемые схемы/классы SkillDefinition и SkillExecution в коде runtime.
2. Реальные версии и API AL-028, AL-050, AL-071, AL-097, AL-107, AL-113, если процедура будет на них опираться.
3. Фактические парсеры PDF/CAD/таблиц/схем и их форматы.
4. Доступные нормативные тексты и лицензионные основания для каждого проекта.
5. Фактические ID и координатор домена ENGDOC.
6. Реальные результаты тестовых прогонов и независимых рецензий.
7. Полная пофайловая инвентаризация вложенных материалов, кроме дерева путей, уже перечисленного здесь.

## 7. Правила последующей миграции
1. Сохранить исходные legacy-файлы без сокращения.
2. Для каждого нового документа указать конкретные исходные разделы/карты и тип отношения: перенос, уточнение, декомпозиция, тест, реализация или ссылка.
3. Для переноса текста сохранять исходную формулировку и делать поэлементное сравнение.
4. Не присваивать formal CMP/SK IDs до RESERVED-домена и назначения координатора.
5. Не создавать P-001–P-009 как заглушки; каждая процедура должна быть полной, проверяемой и иметь тесты.
6. Добавлять трассу requirement → rule → procedure → test → evidence → implementation.
7. Различать normative source, project rule, heuristic и hypothesis.
8. Неизвестное оставлять UNKNOWN с планом получения данных.
9. При изменении исходника или стандарта пересматривать зависимые проверки.
10. После каждого коммита повторно извлекать затронутые файлы и проверять содержимое, SHA и ссылки.

## 8. Следующие работы
1. Провести полный рекурсивный аудит всех TXT-карт 01–28, каталогов GOST/ESKD/ISO и файлов README; проверить внутренние ссылки, дубли и статус каждого материала.
2. Проверить тестовые материалы 26 и 28 по каждому случаю, не заявляя исполнение.
3. Инвентаризировать исходный код на предмет фактических парсеров и runtime integration.
4. Провести отдельное техническое ревью P-001 v0.1.0-draft на полноту, противоречия и platform-specific race conditions.
5. Инвентаризировать runtime-код и фактические схемы SkillDefinition/SkillExecution; только после этого сопоставить предметный контракт P-001 с реализованными контрактами AL-073/121.
6. Создать генератор синтетических FIX-P001-001–018, fixture manifest и независимую проверку SHA-256; затем реализовать P-001 и запустить тесты.
7. Провести независимый повторный прогон и сохранить evidence; не повышать S/I/E до подтверждения критериев.
8. Только после решения владельца зарезервировать ENGDOC и назначить координатора.


## 9. Фактическое продвижение P-001 (2026-12-17)

Созданы:
- `procedures/P-001_SNAPSHOT_MANIFEST_AND_SOURCE_INTEGRITY.md` — спецификация P-001 v0.1.0-draft;
- `test_cases/P-001_TEST_SUITE_SPECIFICATION.md` — 18 детальных тестовых спецификаций.

### 9.1. Трасса требований P-001

| Требование | Шаг процедуры | Тесты | Evidence, который должен быть создан реализацией |
|---|---|---|---|
| Явные границы Scope Root | P001-A/B | T-001, T-002, T-014 | request record, scope trace |
| Полная инвентаризация или явная причина пропуска | P001-C/E | T-003, T-004, T-005, T-009 | entry inventory, exclusion/error ledger |
| SHA-256 фактически прочитанных байтов | P001-D | T-006, T-007 | bytes_read, digest, independent recomputation |
| Обнаружение изменения при чтении | P001-D | T-008 | pre/post metadata, read trace |
| Разделение path identity и content identity | P001-F | T-010, T-011 | entry records, duplicate groups |
| Сохранение ошибок и лимитов | P001-C/I | T-003, T-012, T-018 | error ledger, resource ledger |
| Канонический manifest и read-back | P001-H | T-013 | manifest bytes, entries_digest, manifest_digest |
| Неизменяемая история snapshot | P001-J | T-015 | previous/new manifest refs and diff |
| Reconciliation при UNKNOWN_OUTCOME | P001-J | T-016 | storage trace, reconciliation record |
| Отсутствие модификации исходника | P001-A–J | T-017 | before/after hashes and filesystem audit |
 
### 9.2. Ограничения текущего результата

- Созданы спецификации, а не исполняемый код.
- 18 тестов описаны, но бинарные фикстуры, fixture hashes и фактические прогоны не подтверждены.
- Конкретный формат canonical manifest, filesystem snapshot semantics, atomic publication и runtime API остаются открытыми вопросами.
- P-001 не определяет нормативную комплектность и не подменяет P-002/P-003.
- Статус P-001 остаётся DRAFT; S2/I0/E0 предварительно, без повышения до ACCEPTED_SPEC или VERIFIED_SCOPED.


## 10. Продвижение P-001: модель данных, генератор фикстур и runtime alignment (2026-12-17)

Добавлены три draft-артефакта:
- `procedures/P-001_SNAPSHOT_MANIFEST_DATA_MODEL.md` — P001-DATA-MODEL-001 v0.1.0-draft;
- `test_cases/P-001_FIXTURE_GENERATOR_SPECIFICATION.md` — P001-FIXTURE-GENERATOR-001 v0.1.0-draft;
- `procedures/P-001_RUNTIME_CONTRACT_ALIGNMENT_REVIEW.md` — P001-RUNTIME-ALIGNMENT-001 v0.1.0-draft.

### 10.1. Новая трассировка модели данных

| Требование модели | Компонент | Связь с P-001 | Будущие проверки/evidence |
|---|---|---|---|
| Явная идентичность пути | Path identity tuple | P001-C/F/H | Unicode, path collision, overlapping roots |
| Идентичность байтов | DigestRecord / Content identity | P001-D/F | SHA-256 vectors, byte length, independent recomputation |
| Отдельная идентичность регистрации | Snapshot identity | P001-A/H/J | uniqueness, immutable snapshot lineage |
| Типизированные объекты | File/Directory/Symlink/Special/Error/FutureUnknown | P001-C/E | positive/negative schema validation for every variant |
| Каноническое представление | P001-CJSON-0.1 proposal | P001-H/I | golden vectors, parser equivalence, deterministic bytes |
| Целостность манифеста | IntegrityBlock | P001-H/I | self-reference exclusion, read-back tampering |
| Полнота результата | CompletionSummary | P001-C/I/J | PARTIAL/BLOCKED/UNKNOWN/COMPLETE state matrix |
| Эволюция формата | schema version + migration mapping | P001-H/J | compatibility matrix, old digest preservation |
| Доказательное происхождение | ProvenanceBlock | all steps | execution trace, reviewer, evidence digests |

### 10.2. Трассировка генератора на тесты

| Тесты | План фикстуры | Особая проверка |
|---|---|---|
| T-001–T-004 | FIX-P001-001…004 | минимальный комплект, отсутствующий root, adapter permission, hidden names |
| T-005, T-009 | FIX-P001-005, 009 | NO_FOLLOW, symlink escape |
| T-006–T-007 | FIX-P001-006, 007 | известный SHA-256, streaming/chunk boundaries |
| T-008 | FIX-P001-008 | управляемый mutation injector, не случайная race |
| T-010–T-011 | FIX-P001-010, 011 | одинаковое содержимое и одинаковые basename не сливаются |
| T-012–T-013 | FIX-P001-012, 013 | read failure, manifest tampering/read-back |
| T-014–T-016 | FIX-P001-014…016 | overlapping roots, repeat snapshot, UNKNOWN_OUTCOME |
| T-017–T-018 | FIX-P001-017, 018 | неизменность источника, ресурсный cutoff |

Fixture plan не равен фактической фикстуре. Expected SHA-256 остаётся UNSET до генерации и независимой проверки двумя реализациями. T-008 требует контролируемого event hook/virtual filesystem adapter, если реальные filesystem hooks недетерминированы.

### 10.3. Документальная сверка AL-073 и AL-121

Проверены тексты архитектурных документов:
- AL-073 описывает SkillDefinition, SkillExecution, typed invocation packet, input/output schemas, resource limits/usage, provenance и validation refs.
- AL-121 описывает SkillContract, InterfaceBinding, CompositeContract, preconditions/hold/postconditions, failure/recovery, resource/timing profile, uncertainty policy и composition verification.

Эти поля являются документальной моделью, а не подтверждёнными runtime types. Фактические исходники, SQL schema, serializers, validators, transaction semantics и API не проверены. P-001 не вводит собственный Invocation/Result API, Cognitive Identity или отдельную память; манифест рассматривается как предметный артефакт процедуры.

### 10.4. Текущий статус и следующие действия

- P-001 procedure: DRAFT v0.1.0.
- Snapshot Manifest model: DRAFT v0.1.0; canonical serialization и несколько платформенных решений открыты.
- Fixture generator: DRAFT v0.1.0; код, фикстуры, fixture hashes и execution runs отсутствуют/не подтверждены.
- Runtime alignment: документальная сверка выполнена; реализация не подтверждена.
- P-002–P-009 остаются планом.

Следующий порядок работ:
1. Независимое ревью P-001 и модели данных, особенно canonical serialization, symlink semantics, non-UTF-8 paths, snapshot consistency и atomic publication.
2. Найти и проверить реальные реализации SkillDefinition/SkillExecution, invocation, schema validation, contract hash, provenance и storage в runtime.
3. Зафиксировать решения по schema и canonical profile, не подменяя ими существующие API.
4. Реализовать генератор в выбранном runtime после проверки доступных языков/сборки/тестового контура.
5. Создать FIX-P001-001…018, получить независимые SHA-256, выполнить тесты и сохранить evidence.
6. Только после решения владельца резервировать ENGDOC и назначать CMP/SK IDs.

