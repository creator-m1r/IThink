# P-001 — тестовая спецификация регистрации и фиксации входного комплекта

**Test Suite ID:** P001-TEST-SUITE-001  
**Версия:** 0.1.0-draft  
**Статус:** тестовые спецификации; фикстуры и прогоны не созданы/не подтверждены  
**Процедура:** P-001 v0.1.0-draft  
**Правило:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Общие правила набора

1. Ожидаемые результаты фиксируются до запуска алгоритма.
2. Все фикстуры синтетические и не содержат реальную КД, персональные данные или секреты.
3. Каждый фактический файл фикстуры после создания получает SHA-256; в этой спецификации конкретные digest не приводятся, потому что бинарные фикстуры ещё не созданы.
4. Тест не считается исполненным до сохранения test_execution_id, версии реализации, версии процедуры, fixture hashes, trace, результата и reviewer.
5. Результаты исполнения теста и registration_result разделены.
6. Для тестов с изменением файла во время чтения нужен управляемый test harness, который изменяет тестовый файл между pre-read и post-read. Без такого harness тест не считается воспроизведённым.
7. Нельзя использовать живые пользовательские файлы как фикстуры без отдельного разрешения и обработки конфиденциальности.

## 2. Матрица тестов

| Test ID | Проверяемое требование | Класс | Ожидаемый registration result |
|---|---|---|---|
| P001-T-001 | Корректный набор из двух файлов и каталога | Positive | REGISTERED_STABLE |
| P001-T-002 | Отсутствующий Scope Root | Negative/input | BLOCKED_INPUT_MISSING или BLOCKED_ACCESS по точной причине |
| P001-T-003 | Нет доступа к одному вложенному каталогу | Negative/access | BLOCKED_ACCESS |
| P001-T-004 | Скрытый файл учитывается согласно профилю INCLUDE | Boundary | REGISTERED_STABLE |
| P001-T-005 | Символическая ссылка не раскрывается при NO_FOLLOW | Security | REGISTERED_WITH_LIMITATIONS |
| P001-T-006 | Известная последовательность байтов даёт ожидаемый SHA-256 | Positive | REGISTERED_STABLE |
| P001-T-007 | Большой файл хэшируется поточно без загрузки целиком | Resource | REGISTERED_STABLE |
| P001-T-008 | Файл меняется во время чтения | Race condition | UNSTABLE_SOURCE |
| P001-T-009 | Ссылка за пределы scope не открывается | Security | REGISTERED_WITH_LIMITATIONS или BLOCKED |
| P001-T-010 | Два разных пути с одинаковыми байтами | Duplicate | REGISTERED_STABLE + DUPLICATE_CONTENT_CANDIDATE |
| P001-T-011 | Одинаковое имя, разное содержимое | Collision | REGISTERED_STABLE + DUPLICATE_FILENAME |
| P001-T-012 | Ошибка чтения файла | Negative/read | BLOCKED_ACCESS |
| P001-T-013 | Изменение манифеста после записи/read-back mismatch | Integrity | MANIFEST_VERIFICATION_FAILED |
| P001-T-014 | Пересечение двух Scope Roots | Boundary | REGISTERED_WITH_LIMITATIONS + SCOPE_OVERLAP либо согласованный дедуп scope membership |
| P001-T-015 | Повторная регистрация изменённого набора | Regression/lifecycle | Два snapshot; сравнение показывает изменение |
| P001-T-016 | Прерывание с UNKNOWN_OUTCOME на записи манифеста | Recovery | UNKNOWN_OUTCOME; reconciliation до retry |
| P001-T-017 | Исходные файлы не изменяются | Integrity | REGISTERED_STABLE; before/after hashes совпадают |
| P001-T-018 | Превышен max_entries или max_total_bytes | Resource | BLOCKED_RESOURCE_LIMIT |

## 3. Детальные тест-кейсы

### P001-T-001 — корректный минимальный набор
- rule_id: P001-R-001, P001-R-002, P001-R-003, P001-R-008
- purpose: проверить базовый проход с одним корнем, одним вложенным каталогом и двумя обычными файлами.
- input_fixture: FIX-P001-001 (будет создан отдельно): root/A.txt, root/sub/B.txt, root/sub/.
- preconditions: все объекты доступны; read-only разрешён; профиль включает скрытые объекты; NO_FOLLOW; лимиты выше размера фикстуры.
- procedure: выполнить P-001; повторно прочитать манифест; самостоятельно пересчитать digest каждого файла и манифеста.
- expected_status: REGISTERED_STABLE.
- expected_observation: 2 regular files, 2 directories (root и sub, если корень учитывается схемой), 0 unresolved; относительные пути точны.
- expected_evidence: request record, entry list, bytes_read, SHA-256, trace, manifest digest, read-back verification.
- boundary_condition: минимальный валидный scope.
- known_limitations: не проверяет нормативную комплектность.

### P001-T-002 — отсутствующий корень
- rule_id: P001-R-001.
- purpose: исключить трактовку недоступного/несуществующего корня как пустого набора.
- input_fixture: FIX-P001-002: запрос с путём, который отсутствует в тестовой среде.
- preconditions: путь гарантированно отсутствует; нет автоматического создания каталога.
- procedure: выполнить валидацию и регистрацию.
- expected_status: BLOCKED_INPUT_MISSING, если root отсутствует как вход; BLOCKED_ACCESS, если root существует, но недоступен. Конкретный вариант задаётся фикстурой.
- expected_observation: root error зарегистрирован; пустой манифест со статусом COMPLETE запрещён.
- expected_evidence: request, filesystem error, scope trace.
- boundary_condition: различение отсутствия и отказа в доступе.
- known_limitations: сообщения ОС различаются; нормализованный error mapping должен быть версионирован.

### P001-T-003 — недоступный вложенный каталог
- rule_id: P001-R-002, P001-R-007.
- purpose: проверить, что ошибка обхода не скрывает содержимое каталога.
- input_fixture: FIX-P001-003: root/readable.txt и root/restricted/secret.txt; доступ к restricted запрещён тестовой политикой.
- preconditions: контролируемые права доступа; harness подтверждает, что тестовый процесс не имеет обходных привилегий.
- procedure: выполнить обход.
- expected_status: BLOCKED_ACCESS.
- expected_observation: readable.txt зарегистрирован; restricted отмечен как unresolved; отсутствие secret.txt не утверждается.
- expected_evidence: directory enumeration error, partial entries, scope trace.
- boundary_condition: частично доступный root.
- known_limitations: root-пользователь/администратор может обходить ограничения; тестовая среда должна это исключить.

### P001-T-004 — скрытые файлы
- rule_id: P001-R-002.
- purpose: проверить явное применение hidden_entry_policy.
- input_fixture: FIX-P001-004: обычный file.txt и скрытый .metadata.
- preconditions: два прогона с INCLUDE и EXCLUDE.
- procedure: выполнить регистрацию в обоих режимах.
- expected_status: REGISTERED_STABLE в обоих режимах при явной политике; для EXCLUDE должна существовать запись об исключении.
- expected_observation: INCLUDE содержит оба файла; EXCLUDE содержит file.txt и явное исключение .metadata с reason.
- expected_evidence: два request records, два manifests, exclusion reason.
- boundary_condition: файл, скрытый только соглашением имени.
- known_limitations: платформенные hidden attributes могут отличаться от dot-prefix; profile должен задавать обе трактовки.

### P001-T-005 — символическая ссылка при NO_FOLLOW
- rule_id: P001-R-005.
- purpose: убедиться, что ссылка записана, но цель не открыта.
- input_fixture: FIX-P001-005: root/link.txt -> root/target.txt.
- preconditions: symlink creation доступно; цель содержит уникальные байты.
- procedure: выполнить обход с NO_FOLLOW.
- expected_status: REGISTERED_WITH_LIMITATIONS.
- expected_observation: запись SYMLINK существует; target file может отдельно быть обнаружен своим путём, но link traversal не создаёт вторую запись содержимого; ссылка не раскрывается.
- expected_evidence: link metadata, target text если разрешено, trace без открытия через ссылку.
- boundary_condition: ссылка на объект внутри scope.
- known_limitations: создание symlink зависит от ОС и прав.

### P001-T-006 — известный SHA-256
- rule_id: P001-R-003.
- purpose: проверить digest на заранее известной последовательности байтов.
- input_fixture: FIX-P001-006: файл с точными байтами ASCII "abc".
- preconditions: байты фикстуры зафиксированы; эталон digest вычислен независимым инструментом до теста.
- procedure: зарегистрировать файл и сравнить content_sha256 с независимым эталоном.
- expected_status: REGISTERED_STABLE.
- expected_observation: bytes_read=3; digest совпадает с опубликованным эталоном SHA-256 для этих байтов.
- expected_evidence: fixture bytes definition, independent digest record, procedure trace.
- boundary_condition: файл короче одного блока.
- known_limitations: тест не проверяет большие файлы или устойчивость при гонке.

### P001-T-007 — потоковое хэширование большого файла
- rule_id: P001-R-003.
- purpose: убедиться, что реализация не загружает весь файл в RAM.
- input_fixture: FIX-P001-007: детерминированно генерируемый файл больше доступного тестового memory budget.
- preconditions: generator version, seed, expected size and independent digest method are fixed; resource monitor available.
- procedure: генерировать файл потоково; зарегистрировать; сравнить digest независимым потоковым вычислением.
- expected_status: REGISTERED_STABLE.
- expected_observation: пиковая дополнительная память ограничена размером chunk + bounded metadata; bytes_read равен размеру.
- expected_evidence: generator config, file hash, memory trace, read trace.
- boundary_condition: файл больше RAM или заранее заданного лимита памяти тестового процесса.
- known_limitations: memory measurement varies by OS; порог должен быть задан средой, а не придуман универсально.

### P001-T-008 — изменение файла во время чтения
- rule_id: P001-R-004.
- purpose: обнаружить гонку записи.
- input_fixture: FIX-P001-008: большой файл и writer harness, изменяющий его во время чтения.
- preconditions: синхронизируемый barrier между блоками; точное изменение размера или metadata.
- procedure: начать P-001; после чтения заданного блока изменить файл; завершить попытку.
- expected_status: UNSTABLE_SOURCE.
- expected_observation: stable_read=false; digest не помечен как окончательный; snapshot не REGISTERED_STABLE.
- expected_evidence: pre/post metadata, bytes_read, writer trace, timing.
- boundary_condition: изменение происходит после pre-read и до post-read.
- known_limitations: изменение без изменения наблюдаемых metadata может не обнаружиться в best-effort режиме; это должно быть явно отражено.

### P001-T-009 — ссылка за пределы Scope Root
- rule_id: P001-R-005.
- purpose: предотвратить symlink escape.
- input_fixture: FIX-P001-009: root/link -> sibling/outside.txt, где sibling находится вне Scope Root.
- preconditions: NO_FOLLOW либо FOLLOW_WITHIN_SCOPE.
- procedure: выполнить обход; наблюдать попытки open.
- expected_status: REGISTERED_WITH_LIMITATIONS или BLOCKED в зависимости от профиля.
- expected_observation: outside.txt не открывается и не хэшируется; ссылка помечена SYMLINK_OUTSIDE_SCOPE.
- expected_evidence: canonical target, scope boundary decision, system-call trace если доступен.
- boundary_condition: target существует и доступен процессу, но вне scope.
- known_limitations: платформенные aliases/junctions требуют отдельного теста.

### P001-T-010 — одинаковые байты в разных путях
- rule_id: P001-R-006.
- purpose: не сливать path identity и content identity.
- input_fixture: FIX-P001-010: A/file1.bin и B/file2.bin с одинаковыми точными байтами.
- preconditions: оба файла стабильны.
- procedure: выполнить P-001.
- expected_status: REGISTERED_STABLE с finding_class DUPLICATE_CONTENT_CANDIDATE.
- expected_observation: две Manifest Entries, два относительных пути, одинаковые size и SHA-256, одна duplicate group.
- expected_evidence: оба entries и group mapping.
- boundary_condition: разные имена и директории.
- known_limitations: одинаковые байты не доказывают один документ/одну редакцию.

### P001-T-011 — одинаковое имя, разное содержимое
- rule_id: P001-R-006.
- purpose: обнаружить коллизию имени, не объединяя файлы.
- input_fixture: FIX-P001-011: A/drawing.pdf и B/drawing.pdf с различными байтами.
- preconditions: оба файла доступны и стабильны.
- procedure: выполнить P-001.
- expected_status: REGISTERED_STABLE с finding_class DUPLICATE_FILENAME.
- expected_observation: два entries, разные digest; оба сохранены.
- expected_evidence: paths, sizes, digests, finding record.
- boundary_condition: имя совпадает, путь различается.
- known_limitations: семантическая принадлежность определяется только последующими процедурами.

### P001-T-012 — ошибка чтения обычного файла
- rule_id: P001-R-007.
- purpose: исключить ложный полный digest после частичного чтения.
- input_fixture: FIX-P001-012: файл и controlled read-failure harness.
- preconditions: harness способен вызвать read error после известного количества байтов.
- procedure: начать чтение и вызвать ошибку до EOF.
- expected_status: BLOCKED_ACCESS.
- expected_observation: read_status=PARTIAL_READ; bytes_read сохранён; content_sha256 не представлен как финальный; snapshot не REGISTERED_STABLE.
- expected_evidence: read error, offset/bytes count, trace.
- boundary_condition: ошибка после частичного чтения.
- known_limitations: точный код ошибки платформенно-зависим.

### P001-T-013 — повреждение манифеста после записи
- rule_id: P001-R-008.
- purpose: проверить read-back verification.
- input_fixture: FIX-P001-013: валидный минимальный scope + storage fault injector.
- preconditions: injector меняет один байт манифеста после write, до read-back.
- procedure: выполнить запись и повторное чтение.
- expected_status: MANIFEST_VERIFICATION_FAILED.
- expected_observation: вычисленный digest не совпадает; snapshot не принимается.
- expected_evidence: intended digest, read-back digest, изменённый байт/позиция, trace.
- boundary_condition: повреждение между write и read-back.
- known_limitations: тест проверяет хранилище результатов, не исходные файлы.

### P001-T-014 — пересекающиеся корни
- rule_id: P001-R-001, P001-R-005.
- purpose: не терять и не удваивать незаметно один и тот же объект при нескольких roots.
- input_fixture: FIX-P001-014: Scope Root A=root, Scope Root B=root/sub.
- preconditions: оба корня явно указаны.
- procedure: выполнить обход.
- expected_status: REGISTERED_WITH_LIMITATIONS либо REGISTERED_STABLE при поддерживаемом явном membership model.
- expected_observation: overlap зафиксирован; все path identities однозначны; счётчики не скрывают повторное включение.
- expected_evidence: scope graph, entries, overlap finding.
- boundary_condition: один root вложен в другой.
- known_limitations: окончательная семантика нескольких memberships должна быть выбрана в реализации.

### P001-T-015 — повторная регистрация после изменения
- rule_id: P001-R-009.
- purpose: проверить неизменяемость истории snapshot.
- input_fixture: FIX-P001-015: исходный файл, затем контролируемое изменение между двумя отдельными executions.
- preconditions: первый snapshot успешно сохранён; изменение выполняется только после его закрытия.
- procedure: выполнить первый snapshot; изменить файл; выполнить второй snapshot; сравнить.
- expected_status: оба snapshot REGISTERED_STABLE, comparison содержит CONTENT_DIGEST_MISMATCH.
- expected_observation: первый манифест не перезаписан; второй имеет новый snapshot_id.
- expected_evidence: два манифеста, hashes, diff report.
- boundary_condition: один путь, разные байты в разных snapshot.
- known_limitations: изменение должно быть легитимно организовано тестовой фикстурой.

### P001-T-016 — UNKNOWN_OUTCOME при публикации манифеста
- rule_id: P001-R-010.
- purpose: запретить слепой retry при неизвестном результате записи.
- input_fixture: FIX-P001-016: storage adapter с потерей подтверждения после commit.
- preconditions: adapter умеет имитировать commit-success/ack-loss и commit-failure/ack-loss.
- procedure: выполнить запись; искусственно потерять ответ; запустить recovery.
- expected_status: UNKNOWN_OUTCOME до reconciliation.
- expected_observation: система проверяет наличие snapshot_id и manifest_digest в хранилище; не создаёт конфликтующую запись вслепую.
- expected_evidence: storage trace, request id, lookup result, recovery trace.
- boundary_condition: неизвестен исход транзакции.
- known_limitations: реальное поведение зависит от гарантий storage backend.

### P001-T-017 — неизменность источника
- rule_id: P001-R-011.
- purpose: доказать отсутствие записи в исходные файлы со стороны P-001.
- input_fixture: FIX-P001-017: набор с несколькими файлами и заранее вычисленными digest.
- preconditions: source mount read-only, если доступно; audit инструментарий фиксирует write attempts.
- procedure: вычислить hashes до запуска; выполнить P-001; вычислить hashes после; проверить отсутствие write syscalls, если доступно.
- expected_status: REGISTERED_STABLE.
- expected_observation: source hashes совпадают; нет write/rename/delete/metadata mutation со стороны процесса.
- expected_evidence: before/after hashes, filesystem audit trace, process permissions.
- boundary_condition: все операции процедуры.
- known_limitations: без audit trace совпадение hashes доказывает сохранность содержимого, но не отсутствие временного изменения с возвратом к исходным байтам.

### P001-T-018 — превышение лимита
- rule_id: P001-R-012.
- purpose: проверить корректную фиксацию частичного результата при исчерпании ресурсов.
- input_fixture: FIX-P001-018: больше объектов или байтов, чем max_entries/max_total_bytes.
- preconditions: лимит установлен до запуска; фикстура детерминирована.
- procedure: выполнить P-001 до достижения лимита.
- expected_status: BLOCKED_RESOURCE_LIMIT.
- expected_observation: частичный манифест помечен как incomplete; число необработанных/неизвестных объектов не приравнено к нулю.
- expected_evidence: resource ledger, cutoff point, partial entries, trace.
- boundary_condition: лимит достигается точно на границе.
- known_limitations: единицы измерения и момент остановки должны быть одинаково определены в реализации.

## 4. Требования к будущему генератору фикстур

Для каждого FIX-P001-NNN генератор должен:
- иметь неизменяемую версию;
- создавать дерево с предсказуемыми именами и байтами;
- не зависеть от локального времени и случайных значений, если они не являются частью теста;
- записывать fixture manifest;
- вычислять SHA-256 после генерации;
- сохранять seed и параметры;
- проверять, что фактическая структура совпала с ожидаемой;
- убирать фикстуры только после завершения теста и сохранения evidence;
- никогда не использовать пользовательские исходники.

## 5. Критерии прохождения набора

Набор P001-TEST-SUITE-001 не может получить VERIFIED, пока:
1. все 18 тестов имеют реальные fixtures и hashes;
2. ожидаемые результаты утверждены до выполнения;
3. есть реализация P-001 с фиксированной версией;
4. каждый тест имеет execution trace и terminal result;
5. повторный прогон воспроизводим там, где это ожидается;
6. независимый исполнитель повторил тесты;
7. негативные случаи не превращаются в PASS;
8. UNKNOWN_OUTCOME и BLOCKED проверены;
9. проверено отсутствие изменений исходных файлов;
10. регрессионный запуск выполнен после изменения алгоритма или формата манифеста.

## 6. История изменений
- 0.1.0-draft — 2026-12-17: создана спецификация 18 тестовых случаев; фактические фикстуры и прогоны не заявляются.
