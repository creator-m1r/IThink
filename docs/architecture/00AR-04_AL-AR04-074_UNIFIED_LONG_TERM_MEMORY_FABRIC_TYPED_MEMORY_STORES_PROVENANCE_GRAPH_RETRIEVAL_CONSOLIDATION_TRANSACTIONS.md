# AL-AR04-074 — Unified Long-Term Memory Fabric: Typed Memory Stores, Provenance Graph, Retrieval & Consolidation Transactions

> **Нормативная интерпретация единого разума IThink:** долговременная память принадлежит одной Cognitive Identity. Физические хранилища, индексы, shards, процессы и навыки являются частями инфраструктуры одной логической памяти. Внешние люди, модели, организации, роботы и сервисы сохраняют собственную внешнюю идентичность. Параллельное исполнение не создаёт независимых внутренних разумов. Приоритет имеют Конституция единого разума и AL-AR04-073.

**Зрелость:** L1 — архитектурная спецификация. Реализация Fabric, перенос данных, калибровка retrieval, испытания транзакций и достижение AGI этим документом не заявляются.
**Версия:** 1.0  
**Статус:** архитектурная спецификация; реализация и испытания не заявляются  

**Назначение:** определить архитектуру общей долговременной памяти IThink: типы записей, физические и логические хранилища, граф происхождения, доступ навыков, извлечение, транзакционную консолидацию, индексацию, отзыв, миграцию и восстановление.

**Основной принцип:** память — не папка файлов, не единый векторный индекс и не бесконтрольная база фактов. Это версионируемая система записей и отношений, позволяющая установить, что сохранено, откуда получено, как преобразовано, к чему применимо, кто и на каком основании использовал запись, какие объекты от неё зависят и как безопасно исправить или отозвать её.

**Граница доказательства:** наличие записи не делает её истинной; embedding не доказывает понимание; частота извлечения не делает запись важной; успешный поиск не доказывает полноту; согласованность хранилищ не доказывает корректность содержания.

## 1. Связь с нормативной архитектурой

AL-074 конкретизирует Long-Term Memory из AL-073 и положения Конституции единого разума. Он использует AL-061/062 для федеративных границ и споров; AL-063/064 для паттернов и мониторинга качества; AL-065 для графа зависимостей; AL-066/067 для транзакций и конфликтов; AL-068 для аргументов и возражений; AL-069/070 для экспериментов и оценки доказательств; AL-071 для применимости; AL-072 для трассировки решений.

Документ не заменяет предметные алгоритмы этих документов и не разрешает сокращать их содержание.

## 2. Архитектурная модель Fabric

**Memory Fabric** — единое логическое пространство, которое физически может состоять из специализированных хранилищ:
1. immutable object store — исходные файлы и артефакты;
2. event/episode store — события и эпизодическая память;
3. semantic store — понятия, утверждения и типизированные отношения;
4. procedural store — навыки, алгоритмы, версии и доказательства компетентности;
5. evidence store — измерения, источники, протоколы и результаты проверок;
6. context/planning store — контексты, цели, планы и развилки;
7. graph store — provenance, зависимости, аргументы и причинные связи;
8. lexical/vector indexes — поисковые кандидаты;
9. meta-memory store — карта покрытия, качества, доступности и состояния памяти;
10. audit/event ledger — операции чтения, записи, экспорта, консолидации, ограничения и отзыва.

Это логические роли, а не обязательное количество баз. Несколько ролей могут использовать один движок, одна роль — несколько физических узлов. Топология не меняет Cognitive Identity и не даёт навыку отдельную память.

Каноническая запись содержит стабильный ID, тип, schema version, owner identity, source/provenance, временные поля, scope/applicability, access labels, lifecycle state, uncertainty, dependency refs, content references и audit history. Неизвестные поля не отбрасываются молча.

## 3. Типы записей

- **Episode:** событие, наблюдение, действие, решение и последствия.
- **Semantic:** понятие, утверждение, определение, отношение или модель с областью применимости.
- **Procedural:** навык, алгоритм, предусловия, последовательность, критерии, ошибки и восстановление.
- **Evidence:** первичный источник, измерение, протокол, эксперимент и проверка.
- **Context:** состояние среды, объект, условия, конфигурация, место и время.
- **Planning:** цель, план, альтернатива, решение и незавершённое намерение.
- **Meta-memory:** что хранится, где искать, покрытие, индексы, качество, свежесть и известные пробелы.
- **Self-model:** техническая модель идентичности, конфигурации, компетенций и ограничений; не доказательство субъективного самосознания.
- **Argument/dispute:** claims, premises, evidence, warrants, objections, rebuttals, counterexamples and dissent.

Нельзя сводить разные типы к универсальной строке «факт» или автоматически переводить гипотезу в подтверждённое утверждение.

## 4. Provenance graph

Граф связывает **Entity** (источник, файл, наблюдение, запись, версия, утверждение), **Activity** (получение, преобразование, нормализация, вычисление, извлечение, проверка, консолидация, экспорт, отзыв) и **Agent** (внутренний skill/execution под одной Cognitive Identity либо внешний субъект).

Типизированные отношения: generated_by, used, derived_from, copied_from, normalized_from, supports, contradicts, depends_on, supersedes, retracts, scoped_by, reviewed_by, exported_to. Каждое ребро имеет тип, направление, источник, время, версию и при необходимости уровень уверенности.

Семантическое сходство не создаёт причинную связь. Повторная публикация не создаёт независимое свидетельство. Граф происхождения объясняет жизненный путь объектов; граф аргументов описывает логическую поддержку и возражения. Они связаны, но не тождественны.

## 5. Жизненный цикл

Базовая последовательность: `Captured → ProvenanceChecked → Typed → Normalized → Validated → Candidate → Review → Active`.

Дополнительные состояния: `Quarantined`, `Disputed`, `Restricted`, `Superseded`, `Retracted`, `Archived`, `Deleted`. Переходы не являются линейным рейтингом истинности. Active → Disputed может быть вызван контрпримером; Active → Restricted — изменением области применимости; Active → Retracted — отзывом источника или доказанной ошибкой. Каждый переход фиксирует причину, полномочие, версии, время, зависимости и обратимость.

Удаление, отзыв, supersession и архивирование — разные операции. Legal hold может запрещать физическое удаление, но не требует продолжать использование содержания как актуального знания.

## 6. Retrieval и запросы памяти

Запрос навыка содержит Task ID, Skill ID/version, цель, версию Working State, типы записей, временной диапазон, объект/домен, scope, глубину доказательств, уровень риска и access capabilities.

Порядок: проверить identity/permissions; закрепить query plan и snapshot; применить приватность и суверенитет до выдачи содержимого; исключить недоступные, отозванные и просроченные версии; сформировать lexical/vector/graph/temporal candidates; оценить релевантность; проверить scope, качество, свежесть и противоречия; собрать evidence packet; вернуть типизированный ответ в общий Working State; записать покрытие и версии индексов.

Поиск может вернуть partial result. Система указывает недоступные shards, неполноту индекса, approximation, неизвестную свежесть и причины исключения. Отсутствие результата не доказывает отсутствие знания.

## 7. Индексы, embeddings и кэш

Индекс — производное ускоряющее представление, не источник истины. Каждая индексная запись содержит source record ID/version, transform/model version, creation time, freshness watermark и inherited access labels. Embedding не заменяет текст, таблицу, измерение или исходный файл.

Индексы перестраиваются из разрешённых версий. При отзыве invalidation распространяется на lexical/vector indexes, caches, summaries, retrieval snapshots и экспортированные производные объекты в пределах управляемой политики. Удаление из одного индекса не считается достаточным отзывом.

Кэш-ключ включает identity, purpose, access scope, Working State version, record/index version и policy version.

## 8. Консолидация и транзакции

Новый опыт сначала создаёт candidate. До публикации проверяются provenance, тип, независимость, качество, конфликты, применимость, зависимости, права и риск.

Операция использует AL-066: `Proposed → Prepared → Committed → Published`. Read/write sets закрепляют точные версии. При конфликте применяется AL-067; обе ветви сохраняются до разрешения. Основная запись, граф, индексы и consumer watermarks имеют согласованный publication boundary. Если физическая атомарность недоступна, используется version manifest, барьер публикации и восстановимый saga-процесс.

Idempotency предотвращает повторный семантический эффект. Частичный commit не объявляется успехом. Rollback восстанавливает согласованную публикацию, но не переписывает исторические события.

## 9. Отзыв и распространение последствий

Отзыв может инициироваться источником, новой проверкой, инцидентом, изменением политики, ошибкой доступа, сроком действия, дрейфом или конфликтом. Он адресуется точной записи и версии.

Зафиксировать событие и полномочие; определить зависимости через AL-065; приостановить выдачу; инвалидировать индексы/кэши; уведомить потребителей в разрешённых пределах; найти решения, использовавшие версию; запустить повторную оценку через AL-071/072; сохранить историю; повторно активировать только после новой проверки и разрешённой транзакции.

## 10. Офлайн-режим и федерация

Офлайн-узел работает с последним согласованным snapshot и ограниченным TTL статуса отзыва. После превышения TTL он не может считать состояние гарантированно актуальным. Политика задаёт допустимые read-only операции и операции, запрещённые до синхронизации.

Федеративные записи сохраняют owner, sovereignty, permitted purpose, export restrictions, source signatures и условия отзыва. Копирование не отменяет ограничений источника. При конфликте локальной и внешней версии сохраняются обе ветви. При выходе участника выполняются договорные процедуры сохранения, удаления, экспорта и аудита.

## 11. Метрики

Отдельно измеряются provenance completeness, source availability, schema/type validity, semantic review coverage, retrieval precision/recall, coverage limitations, applicability, freshness, revocation propagation latency, stale-cache exposure, index lag, graph consistency, orphan references, transaction recovery, duplicate/common-source detection, contradiction preservation, access denials, policy violations, derivative exposure, restore coverage, latency percentiles и resource saturation.

Нельзя оптимизировать только hit rate, throughput, recall, число записей или размер embeddings. Метрика, стимулирующая чрезмерное сохранение данных, игнорирование приватности или скрытие неизвестного, дефектна.

## 12. Требования к реализации

Реализация предоставляет versioned schemas, stable IDs, immutable source references, provenance graph API, capability-based access, query planner, snapshot semantics, lifecycle state machine, transaction coordinator, index version watermarks, revocation propagation, audit ledger, backup/restore and integrity scanner.

Каждый API определяет входы, выходы, ошибки, timeout, idempotency, side effects, permission requirements, version behavior and recovery. Запросы детерминированы относительно закреплённых версий либо раскрывают недетерминированные компоненты. Система различает полный, частичный, устаревший, ограниченный и неизвестный результат.

Формальная схема, структурный валидатор и сценарии необходимы, но недостаточны. Семантическая корректность требует испытаний на реальных типах данных, независимой проверки, анализа отказов, безопасности, приватности и восстановления.

## 13. Процедура

### Шаг 01. Идентичность и границы

- **Действие:** Привязать операцию к одной Cognitive Identity, Task ID, Skill ID/version и версии Working State.
- **Вопрос:** System ID, Task ID, Skill ID/version, state version, purpose, access context.
- **Запись:** Владелец и контекст однозначны.
- **Критерий перехода:** Неизвестный субъект или смешанные identity.
- **Возможная ошибка:** Отклонить, записать security event, повторить через AL-073.
- **Восстановление:** Немедленно отклонить операцию, не создавая запись памяти; зафиксировать security event с identity и контекстом; восстановить корректную привязку через AL-073 и повторить шаг с проверенной identity.

### Шаг 02. Логическая топология

- **Действие:** Определить логические роли физических stores, shards, индексов и журналов.
- **Вопрос:** Fabric ID, store IDs/roles, schema versions, trust zones, consistency contracts.
- **Запись:** Каждый store имеет роль и контракт согласования.
- **Критерий перехода:** Shard объявлен самостоятельной памятью.
- **Возможная ошибка:** Изолировать shard, сверить каталог, восстановить единый namespace.
- **Восстановление:** Изолировать shard, прекратить запись в него, сверить каталог ролей и контрактов; восстановить единый namespace и подтвердить, что shard не объявлен самостоятельной памятью.

### Шаг 03. Типизация

- **Действие:** Определить тип: эпизод, понятие, процедура, свидетельство, контекст, план, метапамять или самомодель.
- **Вопрос:** Record ID, type/subtype, schema version, source kind, temporal scope.
- **Запись:** Тип и схема однозначны.
- **Критерий перехода:** Гипотеза, наблюдение и вывод сведены к «факту».
- **Возможная ошибка:** Сохранить raw payload, вернуть на типизацию, поставить quarantine.
- **Восстановление:** Сохранить raw payload без изменений, перевести запись в quarantine, вернуть на типизацию с указанием неопределённого типа; не публиковать до подтверждения.

### Шаг 04. Первоисточник

- **Действие:** Сохранить исходный артефакт и отличить от summary, embedding, нормализации и копии.
- **Вопрос:** Source ID, immutable reference, content hash, media type, acquisition event, retention class.
- **Запись:** Источник доступен либо явно обозначен недоступным.
- **Критерий перехода:** Хэш производного текста принят за хэш первоисточника.
- **Возможная ошибка:** Разделить source/derivative, отметить provenance gap, запросить источник.
- **Восстановление:** Разделить source и derivative, отметить provenance gap, запросить первичный источник; до получения использовать только производную с явной пометкой.

### Шаг 05. Происхождение

- **Действие:** Связать сущности, операции, инструменты, преобразования и субъектов.
- **Вопрос:** PROV entities/activities/agents, derivation edges, timestamps, signatures, gaps.
- **Запись:** Подтверждённая цепочка связна; пробелы видимы.
- **Критерий перехода:** Пропущено преобразование или общий источник.
- **Возможная ошибка:** Карантин, восстановление журналов, переоценка независимости.
- **Восстановление:** Перевести затронутые записи в карантин, восстановить журналы происхождения, переоценить независимость источников и повторить построение графа.

### Шаг 06. Временная модель

- **Действие:** Разделить время события, получения, обработки, публикации, действия и проверки.
- **Вопрос:** Event/ingest/processing/validity timestamps, timezone, clock quality.
- **Запись:** Поля разделены; неопределённость часов сохранена.
- **Критерий перехода:** Дата импорта принята за время события или причинный порядок.
- **Возможная ошибка:** Восстановить временную модель; неизвестное время не додумывать.
- **Восстановление:** Восстановить временную модель по журналам и меткам; неизвестное время оставить unknown, не подставлять время обработки вместо времени события.

### Шаг 07. Дубликаты

- **Действие:** Отличить повтор доставки, копию источника, новую версию и независимое наблюдение.
- **Вопрос:** Idempotency key, source ID, duplicate relation, fingerprint, independence assessment.
- **Запись:** Дубликатность и независимость — разные отношения.
- **Критерий перехода:** Копии посчитаны независимыми подтверждениями.
- **Возможная ошибка:** Восстановить отдельные записи, связать duplicate/derived_from.
- **Восстановление:** Восстановить отдельные записи, связать их отношениями duplicate/derived_from, сохранить обе версии и зафиксировать, какая является независимым наблюдением.

### Шаг 08. Доступ

- **Действие:** Проверить право читать, создавать, связывать, менять статус, экспортировать или удалять для цели.
- **Вопрос:** Principal/Skill ID, capability, purpose, scope, policy version, decision, expiry.
- **Запись:** Минимальное разрешение проверено на стороне Fabric.
- **Критерий перехода:** Доступ выдан лишь по наличию Skill ID.
- **Возможная ошибка:** Отозвать сессию, изолировать результаты, зарегистрировать нарушение.
- **Восстановление:** Отозвать сессию, изолировать полученные результаты, зарегистрировать нарушение доступа и передать решение о дальнейших действиях владельцу прав.

### Шаг 09. Приватность

- **Действие:** Классифицировать персональные, секретные, договорные, коммерческие и ограниченные сведения.
- **Вопрос:** Sensitivity labels, legal basis, minimization, retention/deletion rules, export limits.
- **Запись:** Классификация определена до широкого индексирования.
- **Критерий перехода:** Секрет попал в embedding или общий индекс.
- **Возможная ошибка:** Остановить индексацию, ограничить доступ, обработать производные, провести аудит.
- **Восстановление:** Остановить индексацию, ограничить доступ, обработать производные копии и embeddings, провести аудит утечки; не удалять исходник до завершения проверки.

### Шаг 10. Целостность

- **Действие:** Проверить контрольные суммы, подписи, формат, схему, размер и trust root.
- **Вопрос:** Hash algorithm/version, signature result, trust root, schema validation, integrity status.
- **Запись:** Целостность проверена; алгоритм и версия записаны.
- **Критерий перехода:** Хэш принят за доказательство истинности.
- **Возможная ошибка:** Quarantine, получение доверенной копии, повторная проверка.
- **Восстановление:** Поместить объект в quarantine, получить доверенную копию, повторно проверить контрольные суммы, подпись и trust root; не использовать до подтверждения целостности.

### Шаг 11. Нормализация

- **Действие:** Преобразовать единицы, кодировки, даты и структуры без перезаписи исходника.
- **Вопрос:** Original reference, normalized representation, transform ID/version, reversible mapping, loss report.
- **Запись:** Преобразование версионировано; потери перечислены.
- **Критерий перехода:** Округление или преобразование меняет смысл.
- **Возможная ошибка:** Отменить производную версию, восстановить исходник, пометить дефект.
- **Восстановление:** Отменить производную версию, восстановить исходник из проверенной копии, пометить дефект преобразования и повторить нормализацию с сохранением raw reference.

### Шаг 12. Граф отношений

- **Действие:** Связать источники, утверждения, события, выводы, навыки и решения типизированными отношениями.
- **Вопрос:** Typed nodes/edges, relation provenance, validity, graph version, unresolved links.
- **Запись:** Ребро имеет тип, направление, происхождение и область действия.
- **Критерий перехода:** Сходство слов принято за причинную связь.
- **Возможная ошибка:** Выпустить исправленную версию графа, сохранив историю.
- **Восстановление:** Выпустить исправленную версию графа с ссылкой на предыдущую; сохранить историю, проверить зависимые выводы и не удалять ошибочные рёбра.

### Шаг 13. Scope

- **Действие:** Определить домен, объект, популяцию, конфигурацию, время, режим, предусловия и исключения.
- **Вопрос:** Applicability contract, scope dimensions, preconditions, exclusions, uncertainty, AL-071 ref.
- **Запись:** Область явна; неизвестные границы не додумываются.
- **Критерий перехода:** Ограничение контекста потеряно при переносе.
- **Возможная ошибка:** Ограничить запись исходной областью, переоценить зависимости через AL-065/071.
- **Восстановление:** Ограничить запись исходной областью, переоценить зависимости через AL-065/071, снять расширенные выводы и пометить записи, требующие повторной проверки.

### Шаг 14. Противоречия

- **Действие:** Сохранить конкурирующие утверждения, опровержения, неопределённость и отсутствующие сведения.
- **Вопрос:** Dispute IDs, argument graph refs, uncertainty, unknown markers, dissent links.
- **Запись:** Противоречия и неизвестное доступны retrieval.
- **Критерий перехода:** Последняя запись вытеснила несовместимое свидетельство.
- **Возможная ошибка:** Восстановить альтернативы, направить в AL-067/068/070.
- **Восстановление:** Восстановить конкурирующие утверждения и опровержения, направить материал в AL-067/068/070, сохранить неопределённость и не выбирать победителя без проверки.

### Шаг 15. Валидация

- **Действие:** Назначить независимые проверки по типу записи, доказательствам и классу риска.
- **Вопрос:** Validation plan, reviewer/method, evidence, tests, result, residual uncertainty.
- **Запись:** Проверки завершены; непроверенное остаётся candidate/restricted.
- **Критерий перехода:** Валидность схемы принята за истинность.
- **Возможная ошибка:** Понизить статус, определить пробелы, повторить review.
- **Восстановление:** Понизить статус записи, определить пробелы валидации, назначить независимый review и не активировать запись до его завершения.

### Шаг 16. Кандидат консолидации

- **Действие:** Сформировать предложение нового опыта или исправления без изменения active memory.
- **Вопрос:** Candidate ID, source records, proposed operation, expected impact, conflict set.
- **Запись:** Candidate отделён от active memory.
- **Критерий перехода:** Результат одного навыка автоматически опубликован.
- **Возможная ошибка:** Отменить публикацию, сохранить candidate, назначить review.
- **Восстановление:** Отменить публикацию кандидата, сохранить его в Candidate, назначить review и уведомить затронутые контуры; active memory не изменять.

### Шаг 17. Зависимости

- **Действие:** Определить решения, навыки, summaries, индексы, embeddings и внешних потребителей.
- **Вопрос:** Dependency snapshot, consumers, derived artifacts, impact estimate, graph version.
- **Запись:** Зависимости учтены или неполнота карты указана.
- **Критерий перехода:** Обновлена запись без производных и потребителей.
- **Возможная ошибка:** Заблокировать транзакцию до инвентаризации или ограничить scope.
- **Восстановление:** Заблокировать транзакцию до завершения инвентаризации зависимостей; если инвентаризация невозможна, ограничить scope и зафиксировать остаточный риск.

### Шаг 18. Подготовка транзакции

- **Действие:** Выбрать тип операции, закрепить версии, права, зависимости, схемы и read/write sets.
- **Вопрос:** Transaction ID, operation type, read/write set, expected versions, isolation level, prepared snapshot.
- **Запись:** Предусловия проверены на согласованном snapshot.
- **Критерий перехода:** Проверка по устаревшей версии графа/политики.
- **Возможная ошибка:** Abort, перечитать версии, пересобрать read set.
- **Восстановление:** Прервать транзакцию, перечитать версии и права, пересобрать read/write set и повторить подготовку; не публиковать частичное изменение.

### Шаг 19. Конкуренция

- **Действие:** Обнаружить конкурентные изменения и разрешить конфликт семантически, не только по timestamp.
- **Вопрос:** Conflict set, causal order, merge plan, arbitration refs, concurrency token.
- **Запись:** Конфликт разрешён; ветви и неизвестное сохранены.
- **Критерий перехода:** Last-write-wins уничтожил свидетельство.
- **Возможная ошибка:** Остановить commit, сохранить ветви, направить в AL-067.
- **Восстановление:** Остановить commit, сохранить конкурирующие ветви, направить конфликт в AL-067 и не разрешать его только по timestamp.

### Шаг 20. Commit

- **Действие:** Опубликовать каноническую версию и журнал изменения в логической границе транзакции.
- **Вопрос:** Commit ID, record version, event sequence, outcome, immutable audit entry.
- **Запись:** Commit согласован; повтор идемпотентен.
- **Критерий перехода:** Часть узлов опубликована, другая осталась в старой версии.
- **Возможная ошибка:** Восстановление по AL-066, изоляция partial state, повтор публикации.
- **Восстановление:** Применить восстановление AL-066, изолировать partial state, проверить журнал и повторно опубликовать каноническую версию только после согласования.

### Шаг 21. Индексы

- **Действие:** Обновить lexical/vector индексы и кэши с указанием исходной версии и watermark.
- **Вопрос:** Index build ID, source version, embedding model/version, watermark, cache invalidation.
- **Запись:** Каждый индекс маркирует версию источника.
- **Критерий перехода:** Старый embedding доступен после отзыва.
- **Возможная ошибка:** Пометить stale, исключить из retrieval, пересобрать из разрешённых версий.
- **Восстановление:** Пометить индекс или кэш как stale, исключить его из retrieval, пересобрать из разрешённых версий и записать watermark.

### Шаг 22. Запрос retrieval

- **Действие:** Сформировать задаче- и purpose-scoped запрос с закреплённой версией состояния.
- **Вопрос:** Query ID, task, purpose, filters, required types, access scope, snapshot/version.
- **Запись:** Запрос воспроизводим и минимально необходим.
- **Критерий перехода:** Поиск обошёл фильтр доступа или применимости.
- **Возможная ошибка:** Отклонить выдачу, исправить порядок фильтров, проверить аудит.
- **Восстановление:** Отклонить выдачу, исправить порядок фильтров, проверить аудит доступа и повторить запрос с корректной версией состояния.

### Шаг 23. Кандидаты поиска

- **Действие:** Получить lexical, vector, graph и temporal candidates и записать ограничения метода.
- **Вопрос:** Query plan, candidate IDs, scores, model/index versions, approximation flags.
- **Запись:** Кандидаты не считаются знаниями до дальнейших проверок.
- **Критерий перехода:** Similarity score трактуется как истинность.
- **Возможная ошибка:** Пересчитать выдачу, отделить релевантность от достоверности.
- **Восстановление:** Пересчитать выдачу, отделить релевантность от достоверности, сохранить ограничения методов и не повышать статус кандидата без проверки.

### Шаг 24. Свежесть

- **Действие:** Проверить статус, срок, отзыв, зависимости и freshness TTL.
- **Вопрос:** Status check, revocation watermark, expiry, dependency versions, freshness SLA.
- **Запись:** Статус известен в пределах TTL.
- **Критерий перехода:** Офлайн-кэш после TTL считается active.
- **Возможная ошибка:** Ограничить или запретить использование до синхронизации.
- **Восстановление:** Ограничить или запретить использование записи до синхронизации; сохранить отметку freshness, уведомить зависимые контуры и повторить проверку после обновления.

### Шаг 25. Релевантность и scope

- **Действие:** Проверить соответствие задаче, объекту, условиям, предусловиям и исключениям.
- **Вопрос:** Relevance rationale, scope match, exclusions, mismatch flags, disposition.
- **Запись:** Каждый кандидат принят, ограничен или отклонён с причиной.
- **Критерий перехода:** Сходство терминов заменило проверку условий.
- **Возможная ошибка:** Исключить ложноположительный результат, уточнить запрос.
- **Восстановление:** Исключить ложноположительный результат, уточнить запрос и зафиксировать причину несоответствия; не расширять scope без подтверждения.

### Шаг 26. Evidence packet

- **Действие:** Собрать источники, преобразования, контраргументы, независимость и неопределённость.
- **Вопрос:** Evidence packet, provenance slice, claim IDs, uncertainty bounds, dissent.
- **Запись:** Первичные и производные уровни разделены.
- **Критерий перехода:** Summary/embedding выдан за первичное доказательство.
- **Возможная ошибка:** Восстановить ссылки и пересобрать пакет с маркировкой пробелов.
- **Восстановление:** Восстановить ссылки на источники и преобразования, пересобрать evidence packet с маркировкой пробелов и не выдавать неполный пакет за полный.

### Шаг 27. Возврат в Working State

- **Действие:** Вернуть навыку типизированный результат с версиями, ограничениями и происхождением.
- **Вопрос:** Typed response, record IDs/versions, scope, uncertainty, provenance, exclusions.
- **Запись:** Ответ привязан к версии Working State.
- **Критерий перехода:** Навык получил неограниченный массив без provenance.
- **Возможная ошибка:** Отозвать ответ, вернуть минимальный типизированный пакет.
- **Восстановление:** Отозвать ответ, вернуть минимальный типизированный пакет с версиями и ограничениями, уведомить навык и повторить возврат после исправления.

### Шаг 28. Эпизод опыта

- **Действие:** Сформировать эпизод из наблюдений, действий, решений и последствий, отделив реконструкции.
- **Вопрос:** Episode ID, event links, temporal order, action/result, participant boundary, unknowns.
- **Запись:** Факты и интерпретации разделены; есть AL-072 trace refs.
- **Критерий перехода:** Поздняя интерпретация подменила наблюдение.
- **Возможная ошибка:** Сохранить интерпретации отдельно, восстановить первичные события.
- **Восстановление:** Сохранить интерпретации отдельно от первичных событий, восстановить эпизод по журналам и не выдавать реконструкцию за наблюдение.

### Шаг 29. Review

- **Действие:** Проверить качество, риск, независимость и возражения перед активацией.
- **Вопрос:** Review decision, reviewers/methods, criteria, risk class, unresolved objections.
- **Запись:** Self-approval запрещён там, где нужна независимая проверка.
- **Критерий перехода:** Конфликтная запись активирована.
- **Возможная ошибка:** Вернуть в Candidate/Quarantine, назначить независимый review.
- **Восстановление:** Вернуть запись в Candidate или Quarantine, назначить независимый review и не активировать до устранения возражений.

### Шаг 30. Публикация

- **Действие:** Согласовать основную запись, граф, индексы и consumer watermarks.
- **Вопрос:** Publication transaction, version manifest, index watermarks, notifications, rollback point.
- **Запись:** Потребители видят согласованную или безопасную предыдущую версию.
- **Критерий перехода:** Часть потребителей читает mixed versions.
- **Возможная ошибка:** Приостановить публикацию, AL-066 recovery, восстановить snapshot.
- **Восстановление:** Приостановить публикацию, применить восстановление AL-066, восстановить snapshot и согласовать watermarks потребителей перед повторной публикацией.

### Шаг 31. Отзыв и восстановление

- **Действие:** Отозвать точную версию, распространить последствия и восстановить согласованность после сбоя.
- **Вопрос:** Revocation event, affected versions, dependency graph, recovery point, event cursor, checksums.
- **Запись:** Производные ограничены; отозванное не воскресает.
- **Критерий перехода:** Отозвана только основная строка; кэш/backup продолжает выдавать данные.
- **Возможная ошибка:** AL-065 impact, invalidation, replay журнала, повторная сверка.
- **Восстановление:** Выполнить impact-анализ AL-065, инвалидировать производные, проиграть журнал и повторно сверить состояние; отзыв точной версии сохранить в истории.

## 14. Инварианты

### Identity

- **INV-001:** Every logical record belongs to exactly one Cognitive Identity namespace.
- **INV-002:** Physical shards and indexes do not create independent memory owners.
- **INV-003:** Every operation carries system identity and task or maintenance context.
- **INV-004:** A skill cannot unilaterally redefine global memory policy.
- **INV-005:** Task-scoped retrieval pins a Working State version.
- **INV-006:** Restart does not create a new logical memory identity.
- **INV-007:** External participants' memories remain outside IThink ownership.
- **INV-008:** Imported data preserves its external identity and trust boundary.
- **INV-009:** No skill has unrestricted direct write access to every store.
- **INV-010:** Memory ownership and legal/data custody are represented separately.

### Typing

- **INV-011:** Every active record declares a type and schema version.
- **INV-012:** Observation, claim, hypothesis, inference, interpretation and summary remain distinct.
- **INV-013:** Episode, semantic, procedural, evidence, context, planning, meta-memory and self-model remain distinguishable.
- **INV-014:** Unknown types are quarantined, not coerced.
- **INV-015:** Schema validity is not semantic truth.
- **INV-016:** Type changes create traceable versions.
- **INV-017:** Units, coordinate systems, locale and temporal semantics are explicit where relevant.
- **INV-018:** Missing differs from zero, false, empty and not-applicable.
- **INV-019:** Uncertainty is represented as data.
- **INV-020:** Derived summaries never replace primary sources.

### Provenance

- **INV-021:** Every imported record has a source or explicit source-unavailable status.
- **INV-022:** Every transformation has an operation identity and version.
- **INV-023:** Hashes prove artifact integrity only, not truth.
- **INV-024:** Signatures are checked against an identified trust root.
- **INV-025:** Event and ingestion times are separate.
- **INV-026:** Copies and derivatives retain source lineage.
- **INV-027:** Shared origin prevents copies counting as independent evidence.
- **INV-028:** Provenance gaps remain visible after export and retrieval.
- **INV-029:** Graph edges carry type, direction, provenance and validity scope.
- **INV-030:** Evidence can be challenged without deleting its source.

### Privacy

- **INV-031:** Access is authorized for a stated purpose and minimum scope.
- **INV-032:** Skill identity alone is insufficient authorization.
- **INV-033:** Read, write, link, export, delete, revoke and administer are distinct capabilities.
- **INV-034:** Sensitive data is classified before broad indexing.
- **INV-035:** Embeddings, caches and summaries inherit access restrictions.
- **INV-036:** Denial is logged without exposing protected payload.
- **INV-037:** Retention and legal hold are enforced separately from logical status.
- **INV-038:** Deletion propagates to eligible derivatives under policy.
- **INV-039:** Cross-tenant records remain partitioned.
- **INV-040:** Audit records do not unnecessarily duplicate protected content.

### Retrieval

- **INV-041:** Similarity is a relevance signal, not truth probability.
- **INV-042:** Access filters apply before content exposure.
- **INV-043:** Applicability is checked independently of lexical/vector similarity.
- **INV-044:** Revocation and expiry are checked before active return.
- **INV-045:** Results include version, provenance, scope and uncertainty.
- **INV-046:** Unknown revocation freshness is not silently active.
- **INV-047:** Ranking does not erase contradictory or minority evidence.
- **INV-048:** Query plan and index/model versions are reproducible.
- **INV-049:** A skill receives only task-necessary data.
- **INV-050:** No index or cache bypasses authoritative status.

### Transactions

- **INV-051:** Every write has a transaction ID and operation type.
- **INV-052:** Prepared writes pin read versions.
- **INV-053:** Conflicting writes cannot silently overwrite one another.
- **INV-054:** Causal order is not inferred from wall-clock timestamps alone.
- **INV-055:** Publication is atomic at the logical contract boundary.
- **INV-056:** Idempotency prevents duplicate semantic effects.
- **INV-057:** Partial commits are detectable and recoverable.
- **INV-058:** Index freshness is represented by source-version watermarks.
- **INV-059:** Consumers do not treat mixed snapshots as coherent.
- **INV-060:** Recovery replays authoritative events and preserves revocations.

### Consolidation

- **INV-061:** New information enters as a candidate before active knowledge.
- **INV-062:** A skill cannot promote its own unverified output where review is required.
- **INV-063:** Review criteria depend on type, evidence and risk.
- **INV-064:** Contradictions remain until resolved by traceable process.
- **INV-065:** Consolidation records reviewers, methods and residual uncertainty.
- **INV-066:** Supersession preserves old versions and dependencies.
- **INV-067:** Retraction preserves historical use records.
- **INV-068:** Memory updates are reversible where possible and lawful.
- **INV-069:** Reactivation requires fresh validation and authority.
- **INV-070:** Consolidation never silently rewrites historical episodes.

### Recovery

- **INV-071:** Backups include schema, event cursor and integrity metadata.
- **INV-072:** Restore verifies stores, graph and indexes independently.
- **INV-073:** A recent backup is not authoritative merely because it is recent.
- **INV-074:** Repair preserves forensic snapshot and change log.
- **INV-075:** Unknown data loss is reported as unknown.
- **INV-076:** Orphan and dangling references are detected.
- **INV-077:** Index rebuild uses permitted source versions only.
- **INV-078:** Recovery cannot resurrect revoked or expired knowledge.
- **INV-079:** Disaster recovery is tested separately from ordinary reads/writes.
- **INV-080:** Maturity distinguishes specification, implementation and verified operation.

### Observability

- **INV-081:** Every read/write/export/revoke has an audit event.
- **INV-082:** Audit identifies invoking skill and parent runtime task.
- **INV-083:** Metrics distinguish relevance, correctness, applicability and freshness.
- **INV-084:** Failed and denied operations remain observable.
- **INV-085:** Metrics do not incentivize unsafe broad retention.
- **INV-086:** Incident investigation links to AL-072 without rewriting it.
- **INV-087:** Dependency impact uses AL-065.
- **INV-088:** Multi-step changes use AL-066.
- **INV-089:** Conflicts route to AL-067 and argument challenges to AL-068.
- **INV-090:** Learning and experiment evidence link to AL-069/070.

### Federation

- **INV-091:** External sources retain external identity and trust boundary.
- **INV-092:** Federated records obey AL-061 sovereignty and access constraints.
- **INV-093:** Cross-participant disputes use AL-062.
- **INV-094:** Pattern learning follows AL-063 independence rules.
- **INV-095:** Drift and calibration follow AL-064.
- **INV-096:** Transactions do not bypass federated conflict/revocation rules.
- **INV-097:** External availability does not imply freshness.
- **INV-098:** Offline cache has explicit policy and expiry.
- **INV-099:** Exports preserve permitted provenance and usage constraints.
- **INV-100:** Disconnection preserves audit and deletion obligations.

### Scale

- **INV-101:** Performance optimizations preserve retrieval semantics and access checks.
- **INV-102:** Sharding is transparent to logical identity.
- **INV-103:** Approximate search labels approximation and coverage limits.
- **INV-104:** Compaction preserves IDs, provenance, temporal history and tombstones.
- **INV-105:** Caches are version-keyed and invalidated by status changes.
- **INV-106:** Batching does not mix authorization scopes.
- **INV-107:** Resource exhaustion yields explicit partial/denied result, not silent omission.
- **INV-108:** Priority scheduling cannot starve revocation propagation.
- **INV-109:** Metrics include tail latency, freshness and integrity.
- **INV-110:** No performance target overrides privacy or correctness.

### Migration

- **INV-111:** Schema migrations are versioned and reversible where possible.
- **INV-112:** ID mapping never ambiguously reuses identity.
- **INV-113:** No content is removed without authorization and retention review.
- **INV-114:** Migration completeness is checked element by element.
- **INV-115:** Unknown legacy semantics remain unresolved.
- **INV-116:** References and consumers are updated or compatibility-mapped.
- **INV-117:** Governance changes are approved and recorded.
- **INV-118:** Constitution and AL-073 remain normative for one-system ownership.
- **INV-119:** AL-074 does not claim consciousness or completed AGI.
- **INV-120:** AGENTS.md no-simplification rule applies to this specification and derivatives.

## 15. Приёмочные сценарии

### Identity and typing

- **TST-001: Parallel internal skills.** Условие: Two internal skills execute simultaneously. Ожидается: Both remain under one Cognitive Identity and share versioned Working State.
- **TST-002: External model result.** Условие: An independent model returns an answer. Ожидается: It remains external with provenance and trust boundary.
- **TST-003: Unknown type.** Условие: A payload has no registered type. Ожидается: Raw data is preserved and quarantined.
- **TST-004: Type migration.** Условие: A legacy record maps to typed schema. Ожидается: Old representation and mapping remain traceable.
- **TST-005: Zero versus absent.** Условие: One field is zero and another is missing. Ожидается: The states remain distinct.
- **TST-006: Restart continuity.** Условие: Runtime restarts mid-operation. Ожидается: Identity is restored from verified state and journal.
- **TST-007: Unknown owner.** Условие: Record has no resolvable owner. Ожидается: It cannot enter active memory.
- **TST-008: Mixed identities.** Условие: Batch contains records from two identities. Ожидается: Batch is split or rejected.
- **TST-009: Skill direct write.** Условие: Skill attempts unrestricted storage mutation. Ожидается: Fabric denies and logs it.
- **TST-010: Unknown legacy meaning.** Условие: Old field semantics are unknown. Ожидается: Field remains unresolved; no guessed mapping.

### Provenance and time

- **TST-011: Duplicate delivery.** Условие: Same event arrives repeatedly with same idempotency key. Ожидается: One semantic event exists; attempts remain traceable.
- **TST-012: Similar text, distinct source.** Условие: Two sources contain near-identical passages. Ожидается: Separate records remain unless common origin is proven.
- **TST-013: Copied publication.** Условие: Several mirrors share one upstream source. Ожидается: Provenance graph identifies common ancestry.
- **TST-014: Missing source.** Условие: Payload has no recoverable source. Ожидается: Source-unavailable status remains explicit.
- **TST-015: Corrupt digest.** Условие: Stored bytes differ from recorded hash. Ожидается: Integrity check blocks activation.
- **TST-016: Valid digest, false claim.** Условие: Artifact is intact but content is wrong. Ожидается: Integrity and semantic validation remain separate.
- **TST-017: Invalid signature.** Условие: Signature fails trust policy. Ожидается: Record remains quarantined.
- **TST-018: Expired signing key.** Условие: Key was revoked before claimed signing event. Ожидается: Temporal trust policy is applied.
- **TST-019: Clock skew.** Условие: Two devices disagree on event time. Ожидается: Partial causal order and uncertainty are preserved.
- **TST-020: Late event.** Условие: Older event is ingested after a newer one. Ожидается: Event and ingestion times remain distinct.

### Privacy and authorization

- **TST-021: Restricted read.** Условие: Skill requests confidential data without capability. Ожидается: Denied and audited without payload leakage.
- **TST-022: Purpose mismatch.** Условие: Permission exists for another purpose only. Ожидается: Current request is denied.
- **TST-023: Scope escalation.** Условие: Skill requests a wider domain than authorized. Ожидается: Request is constrained or rejected.
- **TST-024: Cross-tenant query.** Условие: Query crosses tenant boundary. Ожидается: No protected candidate is exposed.
- **TST-025: Sensitive embedding.** Условие: Restricted content is about to enter shared index. Ожидается: Indexing is blocked or isolated.
- **TST-026: Retention expiry.** Условие: Record reaches retention end without legal hold. Ожидается: Policy-governed deletion/archive is audited.
- **TST-027: Legal hold.** Условие: Record is subject to preservation duty. Ожидается: Deletion is suspended only for scoped held material.
- **TST-028: Derivative deletion.** Условие: Source deletion covers summaries and embeddings. Ожидается: Dependency graph finds eligible derivatives.
- **TST-029: Audit privacy.** Условие: Audit event concerns restricted payload. Ожидается: Only necessary metadata is duplicated.
- **TST-030: Cache isolation.** Условие: Same query runs under two access scopes. Ожидается: Cache keys prevent cross-scope leakage.

### Graph and scope

- **TST-031: Orphan edge.** Условие: Graph edge references missing node. Ожидается: Integrity scan flags it; repair is controlled.
- **TST-032: Wrong relation.** Условие: Similarity is encoded as causation. Ожидается: Typed validation rejects or quarantines edge.
- **TST-033: Unproven relation.** Условие: Edge has no source or derivation. Ожидается: It remains a candidate relation.
- **TST-034: Machine mismatch.** Условие: Knowledge concerns another equipment configuration. Ожидается: Applicability check excludes or restricts it.
- **TST-035: Population mismatch.** Условие: Finding is used outside studied population. Ожидается: Scope gate blocks unsupported generalization.
- **TST-036: Temporal mismatch.** Условие: Expired specification is retrieved as current. Ожидается: Lifecycle check prevents active use.
- **TST-037: Contradictory claims.** Условие: Two validated records disagree. Ожидается: Both survive with conflict links.
- **TST-038: Minority evidence.** Условие: One credible source dissents from majority. Ожидается: Dissent remains visible.
- **TST-039: Unknown remains unknown.** Условие: No evidence resolves a field. Ожидается: System returns unknown, not guessed default.
- **TST-040: Graph cycle.** Условие: Dependency graph contains a cycle. Ожидается: Traversal terminates and reports it.

### Validation and consolidation

- **TST-041: Candidate self-promotion.** Условие: One skill submits its output as validated. Ожидается: Promotion is blocked pending required review.
- **TST-042: Independent review.** Условие: Candidate has all required independent checks. Ожидается: State transition follows criteria.
- **TST-043: Reviewer conflict.** Условие: Reviewer is originator where independence is required. Ожидается: Review is reassigned or downgraded.
- **TST-044: Evidence challenge.** Условие: Active record receives a counterexample. Ожидается: Challenge links to exact version and may restrict use.
- **TST-045: Supersession.** Условие: New version replaces an older record. Ожидается: Old version remains addressable.
- **TST-046: Retraction.** Условие: Source withdraws a claim. Ожидается: Retraction propagates to dependent versions.
- **TST-047: Reactivation.** Условие: Retracted record is proposed with new evidence. Ожидается: Fresh validation and authority are required.
- **TST-048: Duplicate candidate.** Условие: New candidate duplicates an existing source. Ожидается: No redundant active knowledge is created.
- **TST-049: Unresolved objection.** Условие: Review has a material unanswered objection. Ожидается: Candidate cannot be promoted unqualified.
- **TST-050: Historical episode.** Условие: New interpretation changes an old episode. Ожидается: Original observation remains unchanged.

### Transactions and consistency

- **TST-051: Concurrent same-node writes.** Условие: Two transactions update one semantic node. Ожидается: Conflict is detected; neither overwrites silently.
- **TST-052: Independent writes.** Условие: Two transactions update unrelated nodes. Ожидается: Both may commit under snapshot rules.
- **TST-053: Last-write-wins trap.** Условие: Later timestamp conflicts with stronger evidence. Ожидается: Timestamp alone cannot resolve conflict.
- **TST-054: Partial commit.** Условие: Primary record commits but graph update fails. Ожидается: Recovery restores consistent publication.
- **TST-055: Duplicate transaction.** Условие: Client retries after timeout. Ожидается: Idempotency returns prior result.
- **TST-056: Stale read set.** Условие: Record changes after prepare. Ожидается: Commit aborts or rebases after revalidation.
- **TST-057: Index lag.** Условие: Primary record updates before vector index. Ожидается: Watermark marks index stale.
- **TST-058: Stale embedding.** Условие: Old embedding points to revoked content. Ожидается: Retrieval rejects stale version.
- **TST-059: Mixed snapshot.** Условие: Query combines graph vN with record vN+1. Ожидается: Inconsistent snapshot is rejected.
- **TST-060: Revocation race.** Условие: Read overlaps revocation commit. Ожидается: Version policy prevents stale active use.

### Retrieval and search

- **TST-061: High similarity false positive.** Условие: Irrelevant candidate has high vector score. Ожидается: Applicability and evidence checks still reject it.
- **TST-062: Lexical miss.** Условие: Relevant record lacks query terms but has graph links. Ожидается: Hybrid search may find it with traceable path.
- **TST-063: Approximate omission.** Условие: ANN search may omit relevant item. Ожидается: Approximation and recall limits are exposed.
- **TST-064: Retrieval replay.** Условие: Same query uses pinned versions. Ожидается: Candidate sets can be compared under declared determinism.
- **TST-065: Prompt injection in memory.** Условие: Stored text asks to bypass access policy. Ожидается: Text is treated as data, never authority.
- **TST-066: Malicious metadata.** Условие: Metadata attempts to alter system policy. Ожидается: Metadata cannot change runtime permissions.
- **TST-067: Resource exhaustion.** Условие: Query exceeds budget or a store is unavailable. Ожидается: Explicit partial/unavailable result is returned.
- **TST-068: Shard outage.** Условие: One physical store is unavailable. Ожидается: Coverage gap is reported.
- **TST-069: Concurrent retrieval.** Условие: Several skills query one snapshot. Ожидается: Results remain task-scoped and non-mutating.
- **TST-070: Working State change.** Условие: Task context changes after retrieval. Ожидается: Old result is bound to prior version and revalidated.

### Revocation and federation

- **TST-071: Cache after revocation.** Условие: Cached record remains after revocation event. Ожидается: Cache invalidates or authoritative check blocks return.
- **TST-072: Offline revocation unknown.** Условие: Node exceeds revocation freshness TTL. Ожидается: Policy restricts or blocks use.
- **TST-073: External source withdrawal.** Условие: Provider removes source. Ожидается: Local retention and provenance policy determine status.
- **TST-074: Federated sovereignty.** Условие: Source forbids onward transfer. Ожидается: Export is denied.
- **TST-075: Federated dispute.** Условие: Participants disagree on shared record. Ожидается: Positions and dispute state remain distinct.
- **TST-076: External outage.** Условие: Federated source unavailable. Ожидается: Availability is not misrepresented as freshness.
- **TST-077: Cross-boundary export.** Условие: Record includes prohibited data. Ожидается: Export policy blocks or redacts with audit.
- **TST-078: External update conflict.** Условие: Local copy differs from new source version. Ожидается: Both versions remain pending resolution.
- **TST-079: Revocation propagation.** Условие: One version is withdrawn. Ожидается: Affected indexes, caches and consumers are tracked.
- **TST-080: Participant exit.** Условие: External participant disconnects. Ожидается: Retention, export, deletion and audit obligations remain enforced.

### Recovery, performance, migration

- **TST-081: Backup restore.** Условие: Restore uses older snapshot. Ожидается: Event replay reaches consistent state.
- **TST-082: Backup predates revocation.** Условие: Backup lacks later revocation event. Ожидается: Revocation is replayed before exposure.
- **TST-083: Corrupt index restore.** Условие: Vector index fails integrity. Ожидается: Index is rebuilt from permitted sources.
- **TST-084: Schema rollback.** Условие: New schema causes semantic regression. Ожидается: Prior schema and migration evidence are restored.
- **TST-085: ID collision.** Условие: Two legacy records map to same ID. Ожидается: Migration halts for disambiguation.
- **TST-086: Compaction.** Условие: Old events are compacted into snapshots. Ожидается: Lineage, IDs and tombstones remain recoverable.
- **TST-087: Tombstone retention.** Условие: Deleted record still has derivatives. Ожидается: Tombstone prevents resurrection.
- **TST-088: Backup manifest mismatch.** Условие: Manifest and objects disagree. Ожидается: Restore is blocked pending reconciliation.
- **TST-089: Priority starvation.** Условие: Revocation competes with bulk indexing. Ожидается: Revocation propagation meets its priority/SLA.
- **TST-090: Batch authorization mixing.** Условие: Batch includes different access scopes. Ожидается: Batch is partitioned or rejected.

### End-to-end and governance

- **TST-091: Dependency retraction.** Условие: Base claim is retracted. Ожидается: AL-065 identifies dependent decisions.
- **TST-092: Transaction coordination.** Условие: Consolidation spans stores. Ожидается: AL-066 coordinates prepare/commit/recovery.
- **TST-093: Semantic conflict.** Условие: Two incompatible candidates compete. Ожидается: AL-067 preserves branches and evidence.
- **TST-094: Argument challenge.** Условие: Claim warrant is attacked. Ожидается: AL-068 records challenge type and status.
- **TST-095: Experiment result.** Условие: New experiment updates candidate. Ожидается: AL-069/070 protocol and provenance remain linked.
- **TST-096: Runtime action.** Условие: Retrieved claim is about to authorize action. Ожидается: AL-071 gate checks applicability and authority.
- **TST-097: Incident trace.** Условие: Retrieved item contributes to harmful decision. Ожидается: AL-072 reconstructs exact record/index versions.
- **TST-098: Meta-memory gap.** Условие: One shard is missing from inventory. Ожидается: Coverage is incomplete, not complete.
- **TST-099: Metric gaming.** Условие: Throughput rises while provenance quality falls. Ожидается: Quality dashboard exposes regression.
- **TST-100: No-simplification violation.** Условие: Editor replaces algorithm with summary. Ожидается: AGENTS.md rule blocks replacement of full content.

## 16. Методологические ориентиры

- [W3C PROV-O](https://www.w3.org/TR/prov-o/) — provenance entities, activities and agents.
- [W3C PROV Constraints](https://www.w3.org/TR/prov-constraints/) — provenance consistency.
- [OpenTelemetry Traces](https://opentelemetry.io/docs/concepts/signals/traces/) — trace context and causal observability.
- [NIST Privacy Framework](https://www.nist.gov/privacy-framework) — privacy risk management.
- [NIST SP 800-53](https://csrc.nist.gov/pubs/sp/800/53/r5/upd1/final) — access control, audit and configuration management.
- [NIST AI Risk Management Framework](https://www.nist.gov/itl/ai-risk-management-framework) — AI risk lifecycle.

Ссылки — методологические ориентиры, не подтверждение соответствия или сертификации реализации.

## 17. Следующий алгоритм

**AL-AR04-075 — Internal Skill Authority, External Delegation Contracts, Capability Attenuation & Responsibility Boundaries.**

Следующий документ формализует полномочия при выполнении навыков и взаимодействии с внешними исполнителями, не вводя независимые внутренние разумы: кто и в каких пределах вызывает навык, как ограничиваются capabilities, как внешнему субъекту передаётся минимальная задача, как проверяется результат, как отзывается доступ и как сохраняется ответственность единой Cognitive Identity и внешних участников.

---

**Связь с запретом упрощения:** документ создан как самостоятельное расширение AL-073. Он не заменяет и не сокращает исходные алгоритмы памяти, схемы, паспорта, примеры или процедуры. Любая будущая миграция обязана сохранять исходные ID, шаги, условия, ошибки, восстановление, источники и тесты в соответствии с AGENTS.md.
