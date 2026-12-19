# EXP-91 — проверка HistoricalKnowledgeAnchor

**Статус:** NOT_STARTED. Код добавлен; PHP lint и сценарии не исполнялись.  
**Компонент:** `HistoricalKnowledgeAnchor`.  
**Уровень:** L1 validation plan.  
**Запрет CL:** GitHub Actions не запускать без отдельного прямого разрешения владельца.

## Предусловия испытаний

Зафиксировать PHP version, PDO drivers, SQLite version, ОС и файловую систему. Использовать отдельную временную SQLite БД. Ни один сценарий не должен изменять рабочую базу пользователя. Все тесты выполняются локально вручную. Отсутствие `pdo_sqlite` означает SKIPPED/BLOCKED, а не PASS.

## Сценарии

| ID | Проверка | Ожидаемый результат |
|---|---|---|
| EXP-91-01 | Экспорт из пустого репозитория | Envelope создан; event_count=0; head_sequence=null; snapshot_hash=null |
| EXP-91-02 | Экспорт после одного события | Указаны фактические event_count, head_sequence, head hash и snapshot hash |
| EXP-91-03 | Экспорт после нескольких событий | Зафиксирована последняя последовательность и голова цепочки |
| EXP-91-04 | Повреждённая строка записи | Экспорт прекращён; envelope не возвращён |
| EXP-91-05 | Повреждённая цепочка событий | Экспорт прекращён; integrity errors не игнорируются |
| EXP-91-06 | Пустой repository_id | Исключение до создания envelope |
| EXP-91-07 | Пустой exported_by | Исключение до создания envelope |
| EXP-91-08 | Пустой created_at | Исключение до создания envelope |
| EXP-91-09 | Повторный экспорт с одинаковыми метаданными и состоянием | Payload и payload_hash совпадают |
| EXP-91-10 | Повторный экспорт с разным created_at | Digest отличается, chain head остаётся тем же |
| EXP-91-11 | Перестановка ключей payload | Канонический digest не меняется |
| EXP-91-12 | Перестановка элементов списка | Канонический digest меняется |
| EXP-91-13 | Изменение payload без обновления digest | verifyUnsignedEnvelope возвращает INVALID |
| EXP-91-14 | Изменение payload и пересчёт digest | Envelope структурно валиден; тест подтверждает, что digest не доказывает авторство |
| EXP-91-15 | Добавление вымышленной подписи | Нарушен unsigned contract; результат INVALID |
| EXP-91-16 | Удаление signature_status | Результат INVALID |
| EXP-91-17 | Неизвестная версия формата | Результат INVALID |
| EXP-91-18 | Неизвестный chain_format | Результат INVALID |
| EXP-91-19 | Отрицательный event_count | Результат INVALID |
| EXP-91-20 | Неположительный head_sequence | Результат INVALID |
| EXP-91-21 | Неверный формат head_event_hash | Результат INVALID |
| EXP-91-22 | Пустой журнал с ненулевой последовательностью | Результат INVALID |
| EXP-91-23 | Непустой журнал без head_sequence | Результат INVALID |
| EXP-91-24 | Неверный snapshot_hash | Результат INVALID |
| EXP-91-25 | Попытка трактовать UNSIGNED_ENVELOPE_VALID как подпись | signature_status остаётся NOT_VERIFIED_NO_SIGNATURE |
| EXP-91-26 | Создание anchor | SQLite до/после имеет одинаковые количества событий и записей |
| EXP-91-27 | Экспорт envelope во внешний файл | Проверяется вручную отдельно; класс не утверждает факт хранения |
| EXP-91-28 | Сравнение с ранее сохранённой независимой точкой после переписывания локальной БД | Должно выявляться несовпадение head hash; внешний механизм сравнения пока не реализован |
| EXP-91-29 | Проверка ключа из того же envelope | Запрещена; доверенный открытый ключ должен поступать из независимого источника |
| EXP-91-30 | Проверка Ed25519 в целевой среде | NOT_IMPLEMENTED до выбора и проверки криптографического адаптера |

## Протокол результата

Для каждого сценария фиксируются ID, commit, PHP version, расширения, SQLite version, команда, входные данные, ожидаемый и фактический вывод, статус PASS/FAIL/SKIPPED и диагностические сообщения. Незапущенный сценарий остаётся NOT_STARTED.

## Критерии приёмки

- Все обязательные сценарии исполнены локально и воспроизводимы.
- Ни один сценарий не считается пройденным по факту наличия тестового кода.
- Повреждённый репозиторий не получает anchor.
- Envelope не содержит фиктивной подписи.
- Чётко различаются digest verification, signature verification, trusted timestamp и external custody.
- GitHub Actions не запускались без прямого разрешения владельца.

**Текущее состояние:** все 30 сценариев NOT_STARTED. Подписание и внешний trust anchor не реализованы.


## Дополнительные сценарии verifier (EXP-91-31…EXP-91-47)

| ID | Проверка | Ожидаемый результат |
|---|---|---|
| EXP-91-31 | Сопоставление anchor с неизменённой базой | ANCHOR_MATCH |
| EXP-91-32 | Сопоставление anchor с базой после нового события | ANCHOR_IS_ANCESTOR |
| EXP-91-33 | Anchor другого repository_id | ANCHOR_REPOSITORY_ID_MISMATCH |
| EXP-91-34 | Anchor с изменённым payload и старым digest | ANCHOR_INVALID |
| EXP-91-35 | Локальная база повреждена после создания anchor | REPOSITORY_INTEGRITY_FAILURE |
| EXP-91-36 | Локальная база отстаёт от anchor | ANCHOR_MISMATCH / repository_is_behind_anchor |
| EXP-91-37 | Удалена историческая точка anchor | ANCHOR_MISMATCH |
| EXP-91-38 | Совпадает chain head, но отличается snapshot hash | ANCHOR_MISMATCH |
| EXP-91-39 | Совпадает snapshot hash, но отличается event hash | ANCHOR_MISMATCH |
| EXP-91-40 | Anchor на genesis, локальная база пуста | ANCHOR_MATCH |
| EXP-91-41 | Anchor на genesis, локальная база содержит события | ANCHOR_IS_ANCESTOR |
| EXP-91-42 | Пустой expectedRepositoryId | ANCHOR_INVALID |
| EXP-91-43 | Непустой anchor с отсутствующей последовательностью | ANCHOR_INVALID на envelope validation |
| EXP-91-44 | Проверка unsigned anchor с совпавшей базой | trust status остаётся UNCONFIRMED |
| EXP-91-45 | Проверка не изменяет SQLite | event/record/relation counts до и после совпадают |

Все новые сценарии остаются NOT_STARTED до локального исполнения. Наличие assertions не является свидетельством PASS.

| EXP-91-46 | Anchor на genesis при пустом журнале | ANCHOR_MATCH |
| EXP-91-47 | Anchor на genesis после последующего роста журнала | ANCHOR_IS_ANCESTOR |
