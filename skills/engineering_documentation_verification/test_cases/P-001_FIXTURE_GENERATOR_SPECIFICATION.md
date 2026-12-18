# P-001 — спецификация генератора детерминированных тестовых фикстур

**Artifact ID:** P001-FIXTURE-GENERATOR-001  
**Версия:** 0.1.0-draft | **Дата:** 2026-12-17  
**Связь:** P-001 v0.1.0-draft; P001-TEST-SUITE-001; P001-DATA-MODEL-001  
**Статус:** DRAFT — алгоритм и интерфейс описаны; исполняемый генератор, фикстуры и digest не созданы/не подтверждены.  
**Домен:** ENGDOC — PROPOSED, NOT RESERVED | **CMP/SK ID:** UNASSIGNED  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

Определить воспроизводимый механизм создания синтетических файловых деревьев для 18 тестов P-001. Генератор должен позволить независимому исполнителю получить те же относительные пути, типы объектов и байты, а затем независимо пересчитать ожидаемые SHA-256.

Генератор не использует реальные документы, личные данные, закрытые исходники, внешние сетевые ресурсы или нефиксируемые случайные значения. Он не изменяет исходные пользовательские файлы.

**Текущее состояние:** документ — спецификация. Он не является Python/PHP программой и не доказывает, что FIX-P001-001…018 существуют.

## 2. Основные принципы

1. **Детерминизм:** одинаковые версии генератора, fixture definition и параметры дают одинаковые пути и байты.
2. **Изоляция:** корень фикстур создаётся в отдельном временном каталоге, принадлежащем тестовому процессу.
3. **Безопасность:** генератор отказывается работать с root, который не создан им или не содержит подтверждённый ownership marker.
4. **Неразрушающее поведение:** никакой destructive cleanup вне своего root.
5. **Порядок:** сначала definition, затем создание, независимая инвентаризация, затем запуск теста.
6. **Ожидания:** expected results фиксируются до выполнения тестируемой процедуры.
7. **Digest:** реальные SHA-256 вычисляются из созданных байтов; заранее придуманные значения запрещены.
8. **Fault injection:** гонки/мутации активируются управляемым injector, а не случайной скоростью машины.
9. **Аудит:** каждый запуск имеет immutable run ID, версию генератора, параметры, seed (если используется) и execution trace.
10. **Очистка:** только после сохранения evidence и только внутри подтверждённого fixture root.

## 3. Компоненты генератора

### 3.1. FixtureDefinition

Описание тестового дерева:
- `fixture_id`;
- `fixture_version`;
- `target_test_id`;
- `generator_version`;
- `root_layout`;
- `objects[]`;
- `expected_observations[]`;
- `fault_injection_plan`;
- `resource_limits`;
- `cleanup_policy`;
- `expected_outcome`;
- `definition_digest` после канонической сериализации утверждённого профиля.

### 3.2. FixtureObject

Типы: DIRECTORY, FILE, SYMLINK, SPECIAL (только если безопасно и доступно), UNREADABLE_SIMULATION (предпочтительно симулировать permission error через adapter), MUTABLE_FILE (для отдельного fault injection), COLLISION_CANDIDATE.

Поля: exact relative_path; object_type; byte_source (literal bytes, deterministic byte pattern, empty, generated sequence); expected_size; expected_sha256 (заполняется после фактического прогона и независимой проверки); metadata_profile; creation_order (только если тест зависит от порядка; P-001 не должен полагаться на enumeration order); platform_constraints; safety_notes.

### 3.3. FixtureRunManifest

Фиксирует fixture_run_id, fixture_id/version, generator build/version, host OS/filesystem profile, parameters/seed, created_at если доступно, root locator, exact object inventory, observed sizes/SHA-256, unsupported object emulations, fault injector version/event schedule, cleanup status, manifest digest и independent verifier identity/result.

Пути к временным каталогам могут содержать локальную информацию; evidence редактирует/ограничивает их по policy.

## 4. Детерминированное создание байтов

Допускаются:
- literal byte string, заданная в hex/base64;
- пустая последовательность;
- детерминированная последовательность по формуле с явными параметрами;
- повторение фиксированного блока до точной длины;
- детерминированный поток, индексированный абсолютным offset.

Запрещены:
- system random без сохранённого seed и версии PRNG;
- локальное время в содержимом, если время не тестируется;
- locale-dependent formatting;
- случайные UUID в именах, влияющие на golden results;
- newline conversion;
- автоматическое преобразование текста в системную кодировку;
- скрытая компрессия или изменение байтов редактором.

Для тестов известных SHA-256 использовать опубликованные/встроенные известные тестовые векторы или независимую генерацию с последующей сверкой двумя реализациями. Expected digest не фиксируется до проверки.

## 5. План FIX-P001-001…018

| Fixture ID | Тест | Структура и воздействие | Ожидаемое наблюдение |
|---|---|---|---|
| FIX-P001-001 | T-001 | Минимальный root, каталог и несколько стабильных файлов с известными байтами | COMPLETE при отсутствии иных ошибок |
| FIX-P001-002 | T-002 | Запрос указывает на несуществующий root | BLOCKED/FAILED согласно утверждённой классификации; root автоматически не создаётся |
| FIX-P001-003 | T-003 | Вложенный каталог недоступен через контролируемый filesystem adapter | PARTIAL/BLOCKED, error observation и unresolved count |
| FIX-P001-004 | T-004 | Скрытые имена и обычные имена с вложенными уровнями | Объекты не пропускаются только из-за hidden name/attribute |
| FIX-P001-005 | T-005 | Symlink с NO_FOLLOW; target содержит контрольный marker | Link записан, target не прочитан |
| FIX-P001-006 | T-006 | Файл с заранее известным содержимым из независимого SHA-256 test vector | Digest совпадает с независимо вычисленным эталоном |
| FIX-P001-007 | T-007 | Большой детерминированный файл, больше нескольких read chunks | Потоковое чтение, ограниченный буфер, точный bytes_read |
| FIX-P001-008 | T-008 | Mutable file; injector меняет байты между read phases | CHANGED_DURING_READ/UNSTABLE; не COMPLETE |
| FIX-P001-009 | T-009 | Symlink указывает за пределы scope | OUTSIDE_SCOPE; target не читается при NO_FOLLOW |
| FIX-P001-010 | T-010 | Два разных пути с одинаковыми байтами | Две path entries; общий content-equal duplicate group |
| FIX-P001-011 | T-011 | Одинаковые basename в разных каталогах, байты различны | Две записи без ложного слияния; name duplicate classification |
| FIX-P001-012 | T-012 | Read adapter возвращает permission/read error | Error observation; content digest отсутствует |
| FIX-P001-013 | T-013 | После публикации тестовый harness меняет байты manifest | Read-back verification fails; integrity finding |
| FIX-P001-014 | T-014 | Два overlapping scope roots на один поднабор | Overlap явно обнаружен; provenance не теряется |
| FIX-P001-015 | T-015 | Первый snapshot, контролируемое изменение, второй snapshot | Новый snapshot; различие сохранено; первый не переписывается |
| FIX-P001-016 | T-016 | Storage adapter возвращает неопределённый исход публикации | UNKNOWN_OUTCOME и reconciliation; повторная публикация не слепая |
| FIX-P001-017 | T-017 | До/после независимые hashes и filesystem audit исходных fixture files | Исходники не изменены |
| FIX-P001-018 | T-018 | Дерево и лимит, достигаемый на заранее определённой границе | BLOCKED_RESOURCE_LIMIT/PARTIAL; cutoff и неполнота отражены |

Точные terminal status codes согласуются с P-001 и тестовой спецификацией до фиксации golden expected results. Таблица не отменяет подробные preconditions, steps, boundaries, expected evidence и known limitations 18 test cases.

## 6. Управляемый fault injection для T-008

T-008 не должен зависеть от случайной race condition ОС.

Предлагаемый протокол:
1. Test adapter открывает fixture file в read-only режиме для P-001.
2. Injector получает подтверждённый event hook после чтения первой порции байтов либо заданного offset.
3. Injector изменяет только тестовую копию отдельным write handle.
4. Событие mutation получает собственный event ID и monotonic sequence.
5. P-001 продолжает чтение и выполняет stability check.
6. Тест сверяет pre/post metadata, bytes read, digest scope, event order и terminal status.
7. Повторный запуск с теми же версиями и расписанием воспроизводит причинный порядок, но не обязательно wall-clock timestamps.

Если платформа не позволяет безопасно и детерминированно организовать изменение, используется контролируемый virtual filesystem adapter. Симуляцию нельзя выдавать за проверку реального поведения конкретной FS.

## 7. Генератор: управляющий алгоритм

```text
GENERATE_FIXTURE(definition, isolated_parent, generator_version):
    validate_definition_schema(definition)
    validate_fixture_id_and_target_test(definition)
    assert generator_version == definition.generator_version
    assert isolated_parent_is_authorized(isolated_parent)

    fixture_root = create_unique_owned_root(isolated_parent)
    write_ownership_marker(fixture_root, run_id, definition_digest)

    for object in definition.objects in declared_creation_order:
        validate_relative_path_without_escape(object.relative_path)
        validate_no_unapproved_path_collision(object, fixture_root)
        create_object_using_exact_byte_source(object)
        verify_created_object_type_and_size(object)

    inventory = independently_enumerate_fixture_root(fixture_root)
    for regular_file in inventory:
        digest_a = hash_exact_bytes_with_implementation_A(regular_file)
        digest_b = hash_exact_bytes_with_independent_implementation_B(regular_file)
        require digest_a == digest_b
        record_observed_digest_and_size(regular_file)

    compare_inventory_with_definition(inventory, definition)
    if mismatch:
        mark_fixture_generation_failed()
        preserve_evidence_and_quarantine_root()
        return FIXTURE_GENERATION_FAILED

    fixture_manifest = build_fixture_run_manifest(...)
    canonicalize_only_under_approved_profile(fixture_manifest)
    write_manifest_atomically_or_record_unknown_outcome()
    read_back_and_verify_manifest()
    return FIXTURE_READY_WITH_EVIDENCE
```

Это логический управляющий поток, не готовый код. Реализация должна дополнительно проверять symlink traversal, hard links, mount boundaries, case collisions, Unicode path edge cases, race conditions, disk-full, permission changes, cancellation и cleanup failures.

## 8. Проверка генератора

### 8.1. До создания
Проверить schema FixtureDefinition; отсутствие абсолютных путей/path traversal; отсутствие неоговорённых специальных объектов; размеры/количество файлов; byte source; symlink target; лимиты; изолированный writable parent.

### 8.2. После создания
- повторный обход независимым методом;
- сравнение количества и типов объектов;
- сравнение точных байтовых путей там, где платформа их предоставляет;
- пересчёт SHA-256 независимыми реализациями;
- сравнение размеров;
- проверка отсутствия незаявленных объектов;
- проверка отсутствия изменений файлов вне fixture root;
- проверка ownership marker;
- фиксация unsupported/approximated features.

### 8.3. Golden vectors

Каждый vector хранит input byte source, byte length, expected digest, источник/метод получения ожидаемого значения, implementation A и B с версиями, reviewer, verification date и limitations.

До создания и независимого подтверждения expected_sha256 остаётся UNSET.

## 9. Безопасная очистка и восстановление

1. Cleanup допускается только если canonical path fixture_root находится внутри authorized parent и ownership marker совпадает с fixture_run_id.
2. Symlink в любом компоненте cleanup path не должен приводить к удалению за пределами fixture_root.
3. Рекурсивное удаление по невалидированному пользовательскому пути запрещено.
4. Если ownership marker отсутствует/повреждён — STOP, не удалять.
5. Если evidence ещё не сохранён — cleanup откладывается.
6. При частичном создании сохранить failure manifest и quarantine root; очистка отдельной процедурой.
7. Повторный запуск получает новый fixture_run_id и не перезаписывает старую фикстуру.
8. Неизвестный результат удаления — UNKNOWN_OUTCOME с повторной инвентаризацией.

## 10. Матрица ошибок генератора

| Класс | Пример | Обязательное поведение |
|---|---|---|
| INVALID_DEFINITION | отсутствует object_type | Отклонить до создания |
| PATH_ESCAPE | ../outside | Отклонить |
| COLLISION | конфликт относительных путей | Остановить до перезаписи |
| UNSUPPORTED_OBJECT | платформа не умеет безопасно создать FIFO | UNSUPPORTED; не симулировать без маркировки |
| BYTE_SOURCE_ERROR | источник байтов неполон | Остановить и сохранить evidence |
| HASH_MISMATCH | независимые digest различаются | Quarantine; FIXTURE_READY запрещён |
| INVENTORY_MISMATCH | дерево отличается от definition | Quarantine; расследование |
| STORAGE_UNKNOWN | неизвестно, записан ли manifest | UNKNOWN_OUTCOME + reconciliation |
| CLEANUP_UNSAFE | ownership не подтверждён | Не удалять |
| RESOURCE_LIMIT | превышены лимиты | Остановить, сохранить partial evidence |

## 11. Трассируемость на 18 тестов

Каждый P001-T-001…018 ссылается на fixture_id/version, generator_version, fixture_run_id, definition_digest, fixture manifest digest, digest каждого обычного файла, adapter/injector version, P-001 version, test runner version, expected result approved before run, actual result, execution trace и independent review.

Одна фикстура может обслуживать несколько тестов только при явном объявлении; каждый тест получает отдельный run record. Состояние после одного теста не должно незаметно влиять на следующий.

## 12. Приёмка генератора

GENERATOR_SPEC_ACCEPTED требует независимого ревью безопасности/детерминизма, точной schema FixtureDefinition, утверждённого формата fixture manifest, реализации в выбранном runtime, golden vectors проверенных двумя реализациями, полного inventory verification, fault injection T-008/T-016, негативных тестов path traversal и cleanup escape, evidence по платформам и решения владельца домена.

FIXTURE_READY присваивается конкретной фикстуре только после независимой проверки структуры и байтов. FIXTURE_EXECUTED требует фактического запуска целевого теста; генерация сама по себе не является исполнением P-001.

## 13. Зрелость

S1/S2 — предварительная зрелость спецификации; schema и runtime не утверждены. I0 — код генератора не создан/не проверен в рамках этой работы. E0 — бинарные фикстуры, fixture hashes и execution runs отсутствуют. Оценки не являются процентом готовности.

## 14. История изменений

| Версия | Дата | Изменение |
|---|---|---|
| 0.1.0-draft | 2026-12-17 | FixtureDefinition, FixtureObject, FixtureRunManifest, 18 fixture plans, deterministic byte generation, independent hash verification, fault injection, safe cleanup, error model, traceability and acceptance criteria. |
