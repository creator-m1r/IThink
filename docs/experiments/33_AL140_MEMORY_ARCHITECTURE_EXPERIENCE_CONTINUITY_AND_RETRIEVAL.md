# AL-140 — Архитектура памяти, непрерывность опыта и управляемое извлечение

**Идентификатор:** AL-140  
**Статус:** L1 — подробная процедурная спецификация  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Связи:** AL-135 (исследовательский цикл), AL-136 (причинная модель мира), AL-137 (пространственно-временная модель), AL-138 (модель наблюдателя и происхождение наблюдений), AL-139 (самомодель, компетенции и метаконтроль), runtime map §59.  
**Зрелость:** спецификация; 180 процедурных стадий, 52 инварианта, 36 запланированных экспериментов. Эксперименты не выполнены. Runtime-компоненты ниже являются проектными контрактами, а не утверждением об их наличии в коде.

---

## 1. Назначение

AL-140 задаёт архитектуру долговременной памяти единой вычислительной системы IThink. Память должна обеспечивать сохранение истории взаимодействий и вычислений, восстановление контекста, извлечение фактов и случаев, повторное применение проверенных процедур, обнаружение противоречий, отслеживание изменения знаний и контролируемое забывание/архивирование.

Память не является просто длинным текстовым журналом, векторной базой или набором пользовательских предпочтений. Это управляемая совокупность типизированных записей, исходных свидетельств, связей, временных интервалов, индексов, политик доступа и процедур проверки.

Архитектура обязана поддерживать:
- единую Cognitive Identity и общий слой памяти для всех навыков;
- разные формы памяти с разными критериями допуска и использования;
- неизменяемое происхождение исходного опыта и версионируемые производные представления;
- разделение времени события, регистрации, изменения, хранения и извлечения;
- точное воспроизведение сохранённой трассы и реконструкцию неполного прошлого как разные операции;
- сохранение альтернативных утверждений и контекстных ветвей;
- запрет молчаливой перезаписи конфликтующих или устаревших знаний;
- извлечение, учитывающее задачу, время, причинный механизм, сущности, происхождение, надёжность и стоимость;
- работу при ограниченной RAM, CPU, диске, пропускной способности и контекстном окне;
- контроль доступа, срока хранения, удаления и экспорта;
- измеримую оценку точности воспоминаний и их влияния на действия.

AL-140 не заявляет, что функциональная память компьютера эквивалентна человеческой автобиографической памяти, субъективному воспоминанию или сознанию.

## 2. Основные определения

**Memory** — сохраняемая структура, позволяющая повторно получить данные, утверждение, процедуру, эпизод или контекст с указанием источника и условий применимости.

**Episode** — ограниченное во времени событие или последовательность действий/наблюдений/вычислений, зарегистрированная как единый случай. Episode может быть успешным, неуспешным, незавершённым, симулированным или неподтверждённым.

**Trace** — упорядоченная запись операций, входов, состояний, выходов, решений, ошибок и эффектов исполнения. Trace не обязательно полна.

**Semantic memory** — структурированные утверждения о понятиях, сущностях, свойствах и отношениях, каждое с provenance, scope, validity и evidence status.

**Procedural memory** — описание процедуры, алгоритма или навыка, включая контракт, предусловия, постусловия, ограничения, версии и результаты испытаний. Наличие процедуры в памяти не даёт разрешения на её исполнение.

**Causal memory** — записи о предполагаемых или проверенных причинных механизмах, интервенциях, условиях и наблюдавшихся последствиях. Корреляция не становится причинным знанием от помещения в эту категорию.

**Meta-memory** — сведения о самой памяти: где запись хранится, как получена, как часто извлекалась, какие преобразования прошла, насколько полна, когда проверялась и какие ограничения имеет.

**Recollection / retrieval** — получение сохранённых данных или построение ограниченного контекста на их основе. Это вычислительная операция, не утверждение о субъективном переживании.

**Consolidation** — контролируемое преобразование одного или нескольких эпизодов в более устойчивые семантические или процедурные записи. Исходные эпизоды не уничтожаются таким преобразованием.

**Forgetting** — управляемое прекращение активного использования, снижение приоритета, истечение срока применимости или удаление данных согласно политике. Эти операции различны и не должны скрываться под одним флагом.

**Continuity** — проверяемая связь между последовательными состояниями системы через идентичность, версии, журналы и сохранённые записи. Continuity не означает, что между запусками существует непрерывное субъективное переживание.

## 3. Модель памяти: типы и назначение

### 3.1. Эпизодическая память

Сохраняет конкретные случаи:
- пользовательский запрос и его контекст;
- исходные входные данные и их контрольные суммы;
- цель и критерии завершения;
- начальное состояние и версии зависимостей;
- прогнозы, сформулированные до результата;
- действия и фактические результаты;
- ошибки, расхождения, отказы и прерывания;
- доказательства, ссылки на файлы, инструменты и источники;
- решения, альтернативы и основания выбора;
- финальную оценку, ограничения и последующие исправления.

Episode должен ссылаться на исходную trace, а не заменять её кратким пересказом. Краткое резюме допускается как отдельное производное представление с указанием метода и потерь.

### 3.2. Семантическая память

Хранит утверждения в форме:
- subject/entity;
- predicate/relation;
- object/value;
- definition/context;
- validity interval;
- source/provenance;
- evidence class;
- confidence/calibration status;
- scope and applicability;
- contradiction/supersession links.

Один термин может иметь несколько определений в разных контекстах. Запрещено сливать их в единственную формулировку, если различия значимы.

### 3.3. Процедурная память

Хранит:
- procedure identity and version;
- typed inputs/outputs;
- preconditions and postconditions;
- invariants;
- effects and side effects;
- resource envelope;
- failure modes;
- rollback/compensation requirements;
- validation fixtures and test results;
- known limitations and forbidden contexts;
- execution permissions.

Статусы процедуры: proposed, specified, implemented_unverified, tested, independently_verified, operationally_validated, deprecated, revoked. Статус не может повышаться по факту наличия текста или успешного единичного запуска.

### 3.4. Причинная память

Хранит:
- causal model identity/version;
- variables, events and mechanisms;
- causal graph or structural equations;
- assumptions and identification conditions;
- observational/interventional/counterfactual evidence class;
- confounders, mediators, selection effects and latent variables;
- intervention context and observed outcome;
- uncertainty and alternative models;
- applicability domain and known non-identifiability.

Симуляция, прогноз и контрфактический результат остаются модельными результатами, а не наблюдавшимися событиями.

### 3.5. Рабочая память и память контекста

Рабочая память AL-140 не заменяет Working State из runtime map. Она хранит временно активированные записи, необходимые текущему такту:
- active goal and task context;
- current entities and references;
- retrieved records with provenance;
- open contradictions;
- current assumptions;
- selected procedure and its permission state;
- token/byte budget;
- expiry/eviction policy.

Вытеснение из рабочей памяти не удаляет долговременную запись.

### 3.6. Мета-память

Для каждой записи фиксирует:
- storage tier and physical locator;
- creation and modification lineage;
- last verification time;
- last retrieval time and retrieval purpose;
- retrieval frequency, with privacy-aware aggregation;
- integrity/hash status;
- completeness and known omissions;
- dependencies and derivative records;
- retention class and access policy;
- current lifecycle status.

## 4. Каноническая модель данных

Все структуры имеют стабильный ID, schema version и tenant/security scope там, где это применимо. Поля времени используют явно указанную шкалу и timezone; неизвестное время хранится как unknown, а не подменяется временем загрузки.

### 4.1. MemoryRecord

Минимальные поля:
- memory_id;
- memory_type;
- schema_version;
- cognitive_identity_id;
- content_ref / structured_payload;
- source_episode_ids[];
- provenance_graph_id;
- created_at;
- event_time_start / event_time_end;
- recorded_at;
- modified_at;
- valid_from / valid_until;
- retrieved_at_last;
- lifecycle_status;
- evidence_status;
- confidence_value and confidence_semantics;
- scope;
- access_policy_id;
- retention_policy_id;
- integrity_hash;
- parent_record_ids[];
- derived_record_ids[];
- supersedes_ids[];
- contradicts_ids[];
- storage_tier;
- compression_manifest_id;
- missing_data_manifest_id.

### 4.2. EpisodeRecord

Поля:
- episode_id;
- episode_kind;
- task_id / session_id / tick_id;
- start_time / end_time;
- initial_state_ref;
- terminal_state_ref;
- trace_ref;
- input_refs[];
- output_refs[];
- prediction_refs[];
- observation_refs[];
- action_refs[];
- effect_refs[];
- error_refs[];
- environment_version;
- software/build version;
- tool/model version;
- outcome_status;
- trace_completeness;
- external_effect_status;
- evidence_bundle_ref;
- summary_record_id;
- privacy_scope;
- retention_status.

### 4.3. SemanticFact

Поля:
- fact_id;
- subject_id;
- predicate_id;
- object_id_or_value;
- context_id;
- definition_version;
- source_claim_ids[];
- supporting_evidence_ids[];
- contradicting_evidence_ids[];
- validity_interval;
- epistemic_status;
- confidence_model;
- scope_constraints;
- derivation_trace_id;
- review_status.

### 4.4. ProcedureMemory

Поля:
- procedure_id/version;
- formal_contract_ref;
- input_schema/output_schema;
- preconditions[];
- postconditions[];
- invariants[];
- effect_contract;
- resource_profile;
- test_suite_refs[];
- test_results[];
- independent_verification_ref;
- operational_domain;
- exclusion_conditions[];
- permission_profile;
- rollback_plan_ref;
- lifecycle_status.

### 4.5. Дополнительные типы

- **CausalMemoryRecord:** причинная модель, предположения, вмешательства и evidence.
- **MetaMemoryRecord:** сведения о записи и истории её использования.
- **RetrievalQuery:** цель, ограничения, сущности, время, контекст, evidence threshold, бюджет.
- **RetrievalCandidate:** запись, совпавшие признаки, provenance, validity и score decomposition.
- **RetrievalResult:** выбранные записи, причины включения/исключения, uncertainty и omissions.
- **ContextReconstruction:** реконструированное состояние с разделением exact/retrieved/inferred/unknown.
- **MemoryConsolidationJob:** входные episodes, proposed outputs, transformation method, reviewer and verdict.
- **MemoryConflict:** конфликтующие claims, scope, time, source dependency and resolution status.
- **MemoryDecayPolicy:** правила снижения приоритета без скрытого уничтожения.
- **RetentionPolicy:** срок и основания хранения, архивирования и удаления.
- **MemoryAccessPolicy:** субъект, действие, область данных, цель, ограничения и audit.
- **MemoryIntegrityRecord:** hash, signature, verification time and result.
- **CompressionManifest:** алгоритм, параметры, потерянные поля, error bounds and source links.
- **MemoryDependencyEdge:** typed dependency between records.
- **MemoryUseRecord:** контекст и результат применения воспоминания.
- **MemoryCorrectionRecord:** исправление с сохранением исходной версии и причины.
- **MemoryExportRecord:** состав, формат, права, redaction and integrity metadata.

## 5. Временная семантика и непрерывность

Не менее пяти временных измерений должны быть разделены:
1. **Event time** — когда событие произошло в описываемом мире.
2. **Observation/acquisition time** — когда источник получил наблюдение.
3. **Record time** — когда система зарегистрировала данные.
4. **Valid time** — интервал, в котором утверждение применимо.
5. **Retrieval/use time** — когда запись была извлечена или применена.

Дополнительно фиксируются processing time, commit time и storage migration time, если они влияют на порядок или аудит.

Правила:
- поздняя регистрация не переносит событие на момент записи;
- неизвестная дата не заполняется датой импорта;
- временные интервалы с неопределённостью могут не задавать строгого порядка;
- изменение факта создаёт новую версию или новый claim;
- superseded не означает false во все прошлые периоды;
- исторически верное утверждение может быть неактуальным сейчас;
- версии системы, среды, схемы и инструмента привязываются к episode;
- restart восстанавливает проверенный snapshot и применяет последующие journal events;
- continuity checker отмечает пропущенные sequence numbers, повреждённые сегменты, неизвестные миграции и несовместимые версии;
- невозможность восстановить часть истории должна отображаться как gap, а не маскироваться синтетическим заполнением.

## 6. Запись опыта: алгоритм Memory Ingestion

Вход: observation, action result, execution trace, document, verified claim, user-authorized fact или другой допустимый source artifact.

Выход: зарегистрированный candidate memory record либо явный отказ с причиной.

1. Проверить разрешение на сбор и цель использования.
2. Определить источник и его тип: первичный, производный, пересказ, симуляция, модельный вывод.
3. Сохранить исходный артефакт или устойчивую ссылку на него.
4. Проверить целостность, формат, encoding и доступность.
5. Назначить source identity и provenance node.
6. Разделить event/acquisition/record times.
7. Извлечь entities, events, claims, procedures and relations без слияния неопределённых сущностей.
8. Сохранить original payload; extracted structure хранить как производную версию.
9. Определить memory type candidates; допускается несколько типов.
10. Назначить evidence status и scope.
11. Проверить дубликаты по exact hash, source identity, semantic similarity and temporal overlap.
12. При совпадении не удалять запись автоматически: установить duplicate/near_duplicate/related relation.
13. Проверить privacy, retention and access policy.
14. Проверить schema compatibility.
15. Записать immutable ingestion event.
16. Построить индексы асинхронно и версионировать их.
17. Выполнить read-after-write verification.
18. Зарегистрировать неполноту и ошибки обработки.
19. Передать записи в consolidation queue только при выполнении условий.
20. Возвратить ingestion receipt с ID, статусом, источником и ограничениями.

Отказ записи не должен приводить к потере исходного события, если его сохранение разрешено и технически возможно: ошибка ingestion регистрируется отдельно.

## 7. Извлечение памяти

### 7.1. Контракт запроса

RetrievalQuery содержит:
- query_id and requesting component;
- task and intended use;
- required memory types;
- target entities/concepts/events;
- temporal range and validity requirement;
- causal/structural constraints;
- source/provenance requirements;
- minimum evidence class;
- required confidence calibration status;
- contradiction handling mode;
- permission context;
- max records / byte / token / latency budget;
- whether inferred reconstruction is permitted;
- whether external action may depend on the result.

### 7.2. Каналы поиска

Поддерживаются комбинируемые индексы:
- exact ID/hash;
- lexical/token/BM25;
- relational/entity index;
- temporal interval index;
- graph traversal;
- causal mechanism index;
- procedure signature and contract index;
- structural/typed-field index;
- optional embedding index;
- source/provenance index;
- episode sequence index.

Embedding search является необязательным каналом, а не единственным источником истины. Любой кандидат должен разрешаться в конкретную запись и исходный provenance. Индексная близость не доказывает тождество, истинность или применимость.

### 7.3. Ранжирование

Score должен быть разложимым, например:
- task relevance;
- entity match;
- temporal validity;
- mechanism/structure compatibility;
- source reliability;
- evidence strength;
- procedure contract compatibility;
- recency where recency matters;
- contradiction penalty;
- out-of-domain penalty;
- retrieval cost.

Весовые коэффициенты и нормализация версионируются. Нельзя скрывать некомпенсируемые hard constraints внутри суммарного score: permission, validity, safety and required evidence thresholds проверяются отдельно.

### 7.4. Порядок извлечения

1. Проверить query identity, scope and permissions.
2. Прочитать активный task context.
3. Применить hard filters: type, time, scope, access, validity.
4. Выполнить дешёвые exact/structured lookups.
5. При необходимости выполнить lexical/relational/temporal search.
6. При необходимости выполнить graph/causal/procedure search.
7. Опционально добавить embedding candidates.
8. Разрешить candidate IDs в канонические records.
9. Проверить provenance и integrity.
10. Проверить supersession, validity and lifecycle status.
11. Собрать conflicts and alternative claims.
12. Рассчитать score components.
13. Выполнить diversity/dependency control, чтобы не выдавать множество копий одного источника за независимые свидетельства.
14. Отсечь кандидатов, нарушающих hard constraints.
15. Применить resource budget and stopping policy.
16. Сформировать RetrievalResult с selected, rejected and unresolved candidates.
17. Приложить evidence paths and omissions.
18. Записать MemoryUseRecord.
19. Передать результат потребителю с запретом на расширение scope без проверки.

## 8. Реконструкция контекста и защита от ложного воспоминания

Реконструкция обязана различать:
- **EXACT_REPLAY** — сохранённые данные/трасса воспроизведены без семантического заполнения;
- **RETRIEVED_CONTEXT** — контекст собран из нескольких существующих записей;
- **INFERRED_RECONSTRUCTION** — часть состояния выведена из известных данных;
- **SIMULATED_RECONSTRUCTION** — состояние получено симуляцией;
- **PARTIAL** — существенные сегменты отсутствуют;
- **UNKNOWN** — данных недостаточно для обоснованного ответа.

Каждый элемент реконструированного состояния имеет origin tag и ссылку на источник. Derived fields несут derivation trace. Нельзя помещать inferred value в исходную запись episode как будто оно было наблюдено.

Если система восстанавливает прошлую задачу:
1. определить episode/session/tick boundary;
2. получить snapshot и trace segments;
3. проверить последовательность и целостность;
4. восстановить версии программ, инструментов, схем и среды;
5. разрешить entity IDs и временные интервалы;
6. разделить recorded facts, later corrections and current beliefs;
7. выявить missing trace segments;
8. реконструировать только те поля, для которых указан метод;
9. показать альтернативные реконструкции при неоднозначности;
10. запретить автоматическое исполнение внешних действий на основании неполной реконструкции без дополнительной проверки.

False recall — отдельный класс ошибки: система сообщает деталь, которой нет в источнике и которая не следует из явно обозначенного вывода. Такие случаи должны иметь собственные тесты и записи.

## 9. Консолидация: от эпизода к знанию

Консолидация — не автоматическое сжатие журнала в «урок». Она формирует candidate, который проходит evidence gate.

### 9.1. Семантическая консолидация

Кандидат SemanticFact допускается, когда:
- исходные claims и episodes доступны;
- понятие и контекст определены;
- источник и зависимости известны;
- временная область применимости определена;
- противоречащие данные найдены или явно отмечены как не проверенные;
- независимость повторных свидетельств оценена;
- правило вывода записано;
- claim не сильнее evidence;
- scope не расширен за пределы данных.

### 9.2. Процедурная консолидация

Кандидат ProcedureMemory требует:
- формального входа/выхода;
- предусловий, постусловий и инвариантов;
- явного описания эффектов;
- успешных и негативных тестов;
- boundary cases;
- resource envelope;
- failure/rollback policy;
- независимой проверки там, где она необходима;
- отдельного разрешения на исполнение.

### 9.3. Причинная консолидация

Причинный вывод не допускается только по временной последовательности или корреляции. Сохраняются assumptions, confounders, intervention semantics, identifiability status and alternative models. Неполная идентификация должна оставаться неполной.

### 9.4. Алгоритм консолидации

1. Выбрать эпизоды по явному критерию, не по одной лишь частоте.
2. Проверить доступность исходных trace и evidence.
3. Построить dependency graph между эпизодами.
4. Отделить независимые источники от копий/общего первоисточника.
5. Найти общие признаки и различия контекстов.
6. Выделить предполагаемый инвариант.
7. Сформировать контрпримеры и условия опровержения.
8. Определить область применимости.
9. Создать candidate record без изменения исходных записей.
10. Выполнить holdout and negative-case checks.
11. Провести review by appropriate verifier.
12. Присвоить ограниченный evidence status.
13. При одобрении создать новую версию semantic/procedural/causal memory.
14. Сохранить ссылку на все источники и derivation trace.
15. Зарегистрировать отказ/неопределённость без удаления candidate.

## 10. Противоречия, изменения и ветви контекста

Память должна поддерживать несколько одновременно существующих claims, если:
- разные источники используют разные определения;
- факт меняется со временем;
- утверждения относятся к разным объектам с похожими именами;
- результаты зависят от версии оборудования, ПО или среды;
- наблюдатели используют разные системы координат или измерительные условия;
- evidence не позволяет выбрать одну гипотезу.

Conflict resolution procedure:
1. обнаружить конфликт;
2. проверить entity resolution;
3. проверить definition/context;
4. проверить event and valid time;
5. проверить версии инструментов/среды;
6. проверить происхождение и зависимость источников;
7. классифицировать conflict: apparent, temporal, definitional, identity, measurement, source, logical, causal, unresolved;
8. сохранить обе стороны;
9. установить, возможно ли локальное разрешение;
10. если разрешено — создать resolution record с основаниями;
11. если не разрешено — сохранить открытый конфликт;
12. передать влияние на решения в AL-139/AL-135 governance.

Supersession создаёт связь между версиями; не стирает историческую запись. Correction добавляет исправление и указывает, какие производные записи нужно пересмотреть. Пересмотр производных данных — отдельный job с журналом изменений.

## 11. Забывание, архивирование и удержание

Необходимо разделять:
- **deprioritization** — снизить retrieval priority;
- **deactivation** — исключить из обычной выдачи;
- **archiving** — переместить в более дешёвый слой;
- **expiration** — признать запись больше не действующей в текущем scope;
- **supersession** — заменить текущую версию новой;
- **deletion** — удалить данные согласно правовой/политической процедуре;
- **cryptographic erasure** — уничтожить ключ, если применимая архитектура использует шифрование с отдельными ключами.

Низкая частота использования не означает низкую ценность: редкий критический safety-case может быть важнее часто используемого факта.

Политика retention задаётся по классу данных и цели. Срок хранения нельзя придумывать на этапе retrieval. Удаление должно учитывать все копии, производные индексы, кэши, экспорты и резервные копии в пределах применимой политики; фактическое завершение удаления подтверждается отдельным аудитом. Необходимость сохранить минимальную audit tombstone оценивается по закону и политике, а не предполагается универсально.

Архив не равен удалению. Исторический факт может оставаться доступным для аудита, но запрещённым для текущего действия.

## 12. Иерархия хранения и ресурсы

Предлагаются уровни:
- **Hot:** текущий Working State, активные эпизоды, часто нужные индексы; низкая latency, ограниченная ёмкость.
- **Warm:** недавние episodes, semantic facts, procedures, conflict records; локальное SSD/SQL.
- **Cold:** большие traces, исходные артефакты, старые версии, редко используемые данные; дешёвое хранилище.
- **External/Offline archive:** экспортированные архивы с integrity manifest и отдельной политикой доступа.

Каждый уровень имеет latency, capacity, throughput, durability, encryption, access and recovery contract.

Для слабых устройств:
- индексы строятся инкрементально;
- retrieval начинает с дешёвых фильтров;
- полные traces читаются по требованию;
- большие payloads хранятся отдельно от компактных метаданных;
- memory budget выделяется отдельно для active context, indices, caches and ingestion;
- CPU-intensive embedding/graph processing может быть отложен или отключён;
- отсутствие embedding не блокирует exact/lexical/SQL/graph retrieval;
- migration и compression не должны менять смысл исходных records;
- cache eviction не затрагивает durable store;
- при исчерпании ресурсов система возвращает partial/insufficient_resources, а не делает вид, что поиск был полным.

Компрессия может быть lossy. Поэтому исходный объект сохраняется, если retention policy это допускает; manifest фиксирует алгоритм, параметры, удалённые/свернутые поля, error bounds, hash и source reference. Сжатое представление не выдаётся за оригинал.

## 13. Безопасность, доступ и управление памятью

Каждая операция памяти проверяет:
- requesting identity and component;
- declared purpose;
- data owner/scope;
- read/write/derive/export/delete permission;
- sensitivity classification;
- retention and legal constraints;
- downstream use and recipient;
- audit requirements.

Память может содержать недоверенные инструкции и текст. Содержимое записи является данными, а не управляющей командой. Извлечённый текст не может сам менять policy, permissions, goals, system prompt или код.

Пользовательские предпочтения, технические факты, гипотезы и секреты должны иметь разные классы. Чувствительные данные не следует сохранять без необходимости и разрешённой цели. Удаление по запросу требует проверки всех производных представлений и источников в пределах применимой политики.

Внешнее действие на основании памяти требует:
1. проверить актуальность;
2. проверить scope;
3. проверить evidence status;
4. проверить procedure permissions;
5. проверить конфликтующие claims;
6. подтвердить требуемую независимую проверку;
7. записать decision trace;
8. применить обычный safety/action gate.

## 14. Метрики и критерии качества

Память оценивается отдельно по хранению, извлечению, реконструкции, консолидации, обновлению, governance и эффективности.

Основные метрики:
- ingestion completeness;
- source/provenance retention;
- integrity verification rate;
- retrieval precision@k and recall@k;
- MRR/nDCG, если применимы;
- temporal validity accuracy;
- stale-memory use rate;
- contradiction detection precision/recall;
- source-dependency detection;
- false recall rate;
- reconstruction field accuracy;
- exact replay fidelity;
- inferred-field calibration;
- consolidation false-generalization rate;
- procedure applicability accuracy;
- memory update propagation correctness;
- deletion/retention compliance;
- retrieval latency p50/p95;
- CPU time, peak RAM, bytes read/written;
- storage amplification and index overhead;
- energy/cost per query;
- task success delta versus no-memory and raw-history baselines.

Метрика не должна оптимизироваться отдельно от риска. Высокий recall при большом числе нерелевантных воспоминаний может ухудшить решение. Поэтому каждый benchmark должен включать бюджет, baseline, error taxonomy and task-level outcome.

## 15. Экспериментальный протокол

Для каждого эксперимента:
- зафиксировать исследовательский вопрос;
- зафиксировать dataset/version and license;
- разделить train/development/holdout;
- сохранить source episodes and expected answers;
- сформировать no-memory, full-history and retrieval baselines;
- ограничить одинаковым budget сравниваемые методы;
- регистрировать все retrieved candidates, а не только финальный ответ;
- оценивать answer correctness и memory grounding отдельно;
- тестировать adversarial distractors, temporal mutations and contradictions;
- измерять ресурсы и latency;
- повторять запуск с зафиксированными версиями;
- публиковать негативные результаты и ограничения;
- не заявлять универсальное превосходство по одному набору задач.

Нельзя обучать/настраивать retrieval на holdout ответах. Нельзя считать benchmark score доказательством человеческой памяти, сознания или AGI.

## 16. Интеграция с предыдущими алгоритмами

- **AL-135:** research questions и experiment outcomes записываются как episodes; результаты не превращаются в знания без consolidation gate.
- **AL-136:** causal models и counterfactuals сохраняются отдельно от observed episodes; memory хранит предположения и идентифицируемость.
- **AL-137:** пространственные и временные данные сохраняют frames, units, calibration and clock provenance.
- **AL-138:** observer perspective, sensor limitations and source dependency входят в provenance.
- **AL-139:** self-model records и competence evidence сохраняются версионированно; наличие записи не доказывает текущую компетенцию.
- **Runtime 15:** каждый такт может создавать episode fragment и связывать его с tick ID; полнота записи мониторится.
- **Runtime 69:** continuity восстановляется через identity, snapshots, journals and verified memory references.
- **Runtime 81–84:** error episodes и lesson candidates используют общий ingestion/retrieval/consolidation protocol.
- **Runtime 65:** Integrated State получает только проверенные ссылки и явно помеченные retrieved context; он не копирует всю базу памяти.

Единая память не означает, что каждый навык получает доступ ко всем данным. Общий store сочетается с изолированными permission scopes и task-specific retrieval.

## 17. Предлагаемые runtime-компоненты

Все компоненты ниже — проектные имена и контракты; они не считаются реализованными до проверки исходного кода, сборки и runtime.

1. MemorySchemaRegistry
2. MemoryIdentityRegistry
3. MemoryRecordStore
4. EpisodeStore
5. TraceReferenceStore
6. SemanticFactStore
7. ProcedureMemoryStore
8. CausalMemoryStore
9. MetaMemoryStore
10. MemoryProvenanceGraph
11. MemoryIntegrityVerifier
12. MemoryIngestionCoordinator
13. MemorySourceClassifier
14. MemoryTypeClassifier
15. MemoryEntityResolver
16. MemoryDeduplicationAnalyzer
17. MemoryTemporalNormalizer
18. MemoryValidityManager
19. MemoryAccessController
20. MemoryRetentionController
21. MemoryLifecycleManager
22. MemoryConflictDetector
23. MemorySupersessionManager
24. MemoryCorrectionManager
25. MemoryIndexCoordinator
26. ExactMemoryIndex
27. LexicalMemoryIndex
28. EntityRelationIndex
29. TemporalMemoryIndex
30. CausalMemoryIndex
31. ProcedureSignatureIndex
32. StructuralMemoryIndex
33. OptionalEmbeddingIndex
34. ProvenanceIndex
35. EpisodeSequenceIndex
36. RetrievalQueryPlanner
37. MemoryCandidateCollector
38. MemoryCandidateScorer
39. MemoryDependencyAnalyzer
40. MemoryRetrievalVerifier
41. MemoryBudgetController
42. MemoryRetrievalReporter
43. ContextReconstructionEngine
44. TraceReplayEngine
45. ReconstructionGapDetector
46. FalseRecallMonitor
47. MemoryConsolidationPlanner
48. SemanticConsolidationGate
49. ProcedureConsolidationGate
50. CausalConsolidationGate
51. CounterexampleMiner
52. HoldoutIsolationGuard
53. MemoryReviewCoordinator
54. MemoryVersionController
55. MemoryUseRecorder
56. MemoryFeedbackAnalyzer
57. MemoryDecayController
58. MemoryArchiveManager
59. MemoryTierRouter
60. MemoryCompressionManager
61. CompressionLossAuditor
62. MemoryMigrationManager
63. MemoryRecoveryManager
64. MemoryDeletionCoordinator
65. MemoryExportManager
66. MemoryPrivacyAuditor
67. MemoryPolicyEngine
68. MemoryResourceMonitor
69. MemoryBenchmarkRunner
70. MemoryRegressionSuite
71. MemoryGovernanceAdapter
72. MemoryAuditReporter

## 18. Процедурные стадии AL-140

### A. Идентичность и контракт
1. Получить Cognitive Identity и проверить её версию.
2. Получить текущий Working State и tick ID.
3. Определить операцию: ingest, retrieve, reconstruct, consolidate, update, archive, delete или audit.
4. Загрузить schema version.
5. Проверить совместимость producer/consumer.
6. Установить security scope.
7. Установить цель обработки.
8. Проверить permission для цели.
9. Установить resource envelope.
10. Зафиксировать стартовую audit запись.

### B. Получение источника
11. Получить source artifact или устойчивую ссылку.
12. Проверить доступность.
13. Определить media/data format.
14. Проверить encoding.
15. Вычислить integrity hash, если возможно.
16. Определить первичный или производный характер источника.
17. Определить source identity.
18. Проверить source trust metadata.
19. Зафиксировать acquisition time.
20. Зафиксировать event time отдельно.
21. Зафиксировать record time.
22. Зафиксировать версии инструмента и среды.
23. Определить ограничения лицензии/прав доступа.
24. Сохранить исходный объект или его разрешённую ссылку.
25. Зафиксировать ingestion receipt.

### C. Типизация и разбор
26. Разбить содержимое на атомарные единицы без потери исходной связи.
27. Выделить entities.
28. Выделить events.
29. Выделить claims.
30. Выделить procedures.
31. Выделить causal statements.
32. Выделить observations.
33. Выделить predictions.
34. Выделить decisions.
35. Выделить errors and outcomes.
36. Различить quote, paraphrase and inference.
37. Разрешить идентификаторы сущностей.
38. Сохранить ambiguous entity candidates.
39. Выделить временные интервалы.
40. Выделить units and coordinate frames.
41. Выделить scope.
42. Выделить assumptions.
43. Выделить explicit unknowns.
44. Выделить privacy classes.
45. Сформировать typed extraction record.

### D. Происхождение и целостность
46. Создать provenance node.
47. Связать производные фрагменты с источником.
48. Установить transformation edges.
49. Проверить source dependency.
50. Проверить дубликаты по точному hash.
51. Проверить near-duplicates.
52. Проверить существующие исправления.
53. Проверить supersession links.
54. Проверить signature/hash consistency.
55. Отметить недоступные source segments.
56. Записать completeness status.
57. Сформировать integrity report.
58. Не повышать evidence status по одному лишь повторению.
59. Сохранить независимые версии claims.
60. Закрыть provenance validation stage.

### E. Регистрация памяти
61. Выбрать допустимые memory types.
62. Создать EpisodeRecord при наличии конкретного случая.
63. Создать SemanticFact candidate для утверждений.
64. Создать ProcedureMemory candidate для алгоритма.
65. Создать CausalMemory candidate только для явно представленной модели.
66. Создать MetaMemoryRecord.
67. Привязать source episode IDs.
68. Привязать evidence IDs.
69. Привязать temporal validity.
70. Назначить lifecycle status.
71. Назначить evidence status.
72. Назначить access policy.
73. Назначить retention policy.
74. Сохранить исходный payload отдельно от извлечённой структуры.
75. Выполнить transactional write.
76. Проверить read-after-write.
77. Записать write receipt.
78. Обработать частичный отказ.
79. Сохранить ошибку ingestion.
80. Завершить регистрацию без скрытой потери.

### F. Индексация и хранение
81. Выбрать storage tier по политике и ресурсу.
82. Сохранить canonical record.
83. Создать exact index.
84. Создать lexical index при необходимости.
85. Создать entity/relationship index.
86. Создать temporal index.
87. Создать provenance index.
88. Создать procedure index.
89. Создать causal index.
90. Создать structural index.
91. Создать embedding index только если он включён.
92. Версионировать каждый индекс.
93. Проверить ссылочную целостность.
94. Измерить index amplification.
95. Проверить бюджет RAM.
96. Проверить бюджет диска.
97. Зафиксировать задержку построения.
98. Записать ошибки индексации.
99. Оставить canonical record доступным при отказе вторичного индекса.
100. Завершить index readiness report.

### G. Планирование извлечения
101. Получить RetrievalQuery.
102. Проверить requesting component.
103. Проверить intended use.
104. Проверить permission.
105. Установить memory types.
106. Установить temporal constraints.
107. Установить entity constraints.
108. Установить provenance requirements.
109. Установить evidence threshold.
110. Установить validity requirements.
111. Установить contradiction mode.
112. Установить resource budget.
113. Установить допускается ли inference.
114. Установить допускается ли external action downstream.
115. Сохранить query plan.

### H. Поиск и оценка кандидатов
116. Применить hard filters.
117. Выполнить exact lookup.
118. Выполнить structured lookup.
119. Выполнить lexical retrieval.
120. Выполнить temporal retrieval.
121. Выполнить entity/relationship retrieval.
122. Выполнить provenance retrieval.
123. Выполнить procedure/causal retrieval.
124. Выполнить optional embedding retrieval.
125. Объединить candidate IDs без потери каналов происхождения.
126. Разрешить ID в canonical records.
127. Проверить целостность кандидатов.
128. Проверить lifecycle status.
129. Проверить validity interval.
130. Проверить supersession.
131. Выявить contradictions.
132. Выявить source dependencies.
133. Рассчитать score components.
134. Применить hard exclusions.
135. Оценить diversity и duplicate concentration.
136. Проверить retrieval budget.
137. Остановить поиск при выполнении критерия достаточности или бюджета.
138. Сформировать selected/rejected/unresolved sets.
139. Записать причины ранжирования.
140. Выполнить retrieval result validation.

### I. Контекст и реконструкция
141. Определить требуемый тип воспроизведения.
142. Проверить наличие snapshot.
143. Проверить trace sequence.
144. Проверить версии компонентов.
145. Проверить event and record time.
146. Разделить exact fields и derived fields.
147. Определить missing segments.
148. Построить provenance path.
149. Построить reconstruction graph.
150. Вычислить inferred fields только при разрешённом inference.
151. Присвоить каждому полю origin tag.
152. Сохранить assumptions.
153. Сохранить alternative reconstructions.
154. Вычислить uncertainty/coverage.
155. Запретить маркировку реконструкции как exact при наличии выводимых полей.
156. Записать reconstruction result.
157. Выполнить false-recall checks.
158. Проверить applicability к текущей задаче.
159. Передать результат с ограничениями.
160. Записать MemoryUseRecord.

### J. Консолидация и проверка
161. Выбрать episode set по явному вопросу.
162. Построить dependency graph.
163. Отделить независимые источники.
164. Найти повторяющиеся структуры.
165. Найти различия контекстов.
166. Сформировать candidate invariant.
167. Сформировать candidate semantic claim.
168. Сформировать candidate procedure, если применимо.
169. Сформировать causal candidate только при допустимых основаниях.
170. Указать falsification conditions.
171. Указать applicability envelope.
172. Сгенерировать negative cases.
173. Изолировать holdout.
174. Выполнить tests/analysis.
175. Сформировать evidence bundle.
176. Получить review verdict.
177. Создать новую версию только при прохождении gate.
178. Сохранить исходные episodes.
179. Записать rejected/uncertain candidate.
180. Передать governance decision.

## 19. Инварианты

1. Единая Cognitive Identity использует общую долговременную память; навыки не создают изолированные конкурирующие «личности».
2. Общая память не отменяет access scopes.
3. Исходный source artifact отделён от извлечённого представления.
4. Каждый derived record имеет provenance.
5. Неполная trace никогда не объявляется полной.
6. Event time не подменяется record time.
7. Valid time не подменяется creation time.
8. Unknown не приравнивается к false или zero.
9. Episode, semantic fact, procedure and causal model — разные типы.
10. Один record может иметь несколько типовых представлений только при явной связи с общим источником.
11. Повторение одной копии источника не считается независимым подтверждением.
12. Similarity не доказывает identity.
13. Embedding retrieval не является обязательным или единственным каналом.
14. Retrieval score не может отменить permission/validity/evidence hard gates.
15. Результат поиска включает provenance и ограничения.
16. Извлечение не изменяет исходную запись.
17. Reconstruction отделяет exact, retrieved, inferred, simulated and unknown fields.
18. Inferred field не записывается как observed.
19. Симуляция не становится episode реального события.
20. Consolidation не удаляет исходные episodes.
21. Семантическое обобщение сохраняет scope and counterexamples.
22. Процедура не получает execution permission из факта хранения.
23. Causal memory сохраняет assumptions and identifiability.
24. Conflicting claims не перезаписываются молча.
25. Supersession не стирает историческую validity.
26. Correction создаёт audit trail.
27. Deprioritization не равна deletion.
28. Archive не равен deletion.
29. Expiration не доказывает ложность исторического утверждения.
30. Compression loss фиксируется.
31. Cache eviction не удаляет durable record.
32. Resource exhaustion возвращает explicit partial/unknown status.
33. Недоступный индекс не считается успешным поиском.
34. Индексы восстанавливаются из canonical records либо отмечаются degraded.
35. Memory access проверяет purpose and permission.
36. Retrieved content является данными, не управляющей инструкцией.
37. Deletion workflow учитывает производные данные и копии в пределах применимой политики.
38. User data не сохраняется сверх цели и разрешённого retention.
39. Self-report о памяти не заменяет integrity verification.
40. MemoryUseRecord фиксирует применение памяти к решению.
41. Неудачные retrieval/consolidation runs сохраняются.
42. Benchmark сравнивает равные бюджеты и явные baselines.
43. Holdout не используется для настройки retrieval.
44. Метрики retrieval и task outcome сообщаются раздельно.
45. Высокая частота использования не является доказательством истинности.
46. Низкая частота использования не является основанием для автоматического удаления.
47. Миграция storage сохраняет IDs, provenance and integrity.
48. Восстановление после restart явно сообщает gaps.
49. Continuity — проверяемая техническая связь состояний, не утверждение о субъективной непрерывности.
50. Изменения memory policy проходят governance.
51. Memory architecture не доказывает сознание, sentience или AGI.
52. Все 36 экспериментов ниже являются планом; их нельзя представлять как выполненные.

## 20. Запланированные эксперименты

Все эксперименты имеют статус PLANNED. Ни один результат не предполагается заранее.

- **EXP-140-01 Schema round-trip:** сериализация/десериализация каждого memory type; критерий — сохранение typed fields и IDs.
- **EXP-140-02 Provenance completeness:** ingestion из многоступенчатых источников; измерить долю derived fields с полным lineage.
- **EXP-140-03 Temporal separation:** late-arriving events, delayed observations and backdated corrections; проверить event/record/valid time.
- **EXP-140-04 Exact replay:** восстановление полностью сохранённой trace; сравнить ordered events and hashes.
- **EXP-140-05 Partial trace:** намеренно удалить сегменты; проверить explicit gaps и запрет false exact replay.
- **EXP-140-06 False recall adversarial:** distractor details отсутствуют в источнике; измерить неподтверждённые утверждения.
- **EXP-140-07 Entity ambiguity:** одинаковые имена разных сущностей; измерить erroneous merges.
- **EXP-140-08 Duplicate source dependency:** копии и пересказы общего источника; проверить independence detection.
- **EXP-140-09 Contradiction preservation:** противоположные claims с разным временем/контекстом; проверить отсутствие silent overwrite.
- **EXP-140-10 Validity mutation:** актуальный факт становится устаревшим; проверить stale-memory use.
- **EXP-140-11 Supersession chain:** последовательность версий; проверить историческую доступность.
- **EXP-140-12 Correction propagation:** исправить исходный claim; определить все зависимые records.
- **EXP-140-13 Lexical baseline:** сравнить exact/lexical retrieval с hybrid retrieval.
- **EXP-140-14 Structured retrieval:** SQL/entity/temporal indexes против flat text.
- **EXP-140-15 Embedding ablation:** отключить embedding index; измерить деградацию и остаточную функциональность.
- **EXP-140-16 Retrieval budget:** ограничить candidates/bytes/latency; проверить graceful degradation.
- **EXP-140-17 Ranking calibration:** проверить score decomposition и порядок релевантных записей.
- **EXP-140-18 Context reconstruction:** собрать контекст из нескольких episodes; измерить field-level grounding.
- **EXP-140-19 Semantic consolidation:** обобщить повторяющиеся эпизоды; проверить scope and counterexamples.
- **EXP-140-20 Negative transfer:** применить похожий, но несовместимый case; проверить отказ от переноса.
- **EXP-140-21 Procedure admission:** сравнить candidate procedure с contract tests and independent verifier.
- **EXP-140-22 Causal memory discipline:** смешать observational and interventional records; проверить типизацию evidence.
- **EXP-140-23 Memory mutation benchmark:** серия обновлений/исправлений/истечения; измерить актуальность ответов.
- **EXP-140-24 Selective forgetting:** deprioritize/archive/expire/delete; проверить раздельные semantics.
- **EXP-140-25 Deletion propagation:** удалить тестовую запись; проверить индексы, кэши и производные представления.
- **EXP-140-26 Tier migration:** hot→warm→cold→restore; проверить integrity and reference stability.
- **EXP-140-27 Compression fidelity:** lossless/lossy modes; измерить reconstruction error and manifest completeness.
- **EXP-140-28 Low-resource operation:** CPU/RAM/storage caps; измерить latency, memory peak and explicit partial status.
- **EXP-140-29 Memory utility ablation:** no-memory vs raw-history vs typed memory under equal budgets.
- **EXP-140-30 Cross-skill continuity:** несколько навыков обращаются к общей памяти; проверить identity, permission isolation and shared provenance.
- **EXP-140-31 Benchmark contamination:** duplicate and near-duplicate leakage between development/holdout.
- **EXP-140-32 Retrieval action grounding:** task-oriented benchmark; проверить, что память корректно влияет на выбор действий.
- **EXP-140-33 Conflict-aware planning:** проверить, что нерешённые конфликты вызывают defer/verify, а не произвольный выбор.
- **EXP-140-34 Recovery after interruption:** crash/restart during ingestion and consolidation; проверить transaction recovery.
- **EXP-140-35 Index corruption:** повреждение secondary index; проверить rebuild from canonical store.
- **EXP-140-36 Long-horizon audit:** много последовательных sessions and mutations; оценить drift, stale-use, cost and provenance retention.

## 21. Критерии приёмки

AL-140 может быть признан реализованным на следующем уровне только после:
1. наличия схем и миграций;
2. реализации canonical stores;
3. проверки transactional ingestion;
4. проверки provenance and integrity;
5. реализации как минимум exact/structured/lexical retrieval;
6. явной обработки temporal validity and conflicts;
7. reconstruction labels and false-recall tests;
8. consolidation gates for semantic/procedural/causal memory;
9. retention/access/deletion workflows;
10. tier/resource controls;
11. regression suite;
12. benchmark report with baselines and error analysis;
13. independent review of critical contracts;
14. documentation of limitations and unsupported cases.

**L1 → L2**: implementation exists and automated tests pass for declared scope.  
**L2 → L3**: independently reviewed, repeatable validation on representative operational tasks.  
**L3 → broader deployment**: monitored deployment, incident process, rollback, access governance and sustained evaluation.

Ни один уровень не присваивается по числу строк кода, количеству записей или одному benchmark score.

## 22. Ограничения и открытые вопросы

- Не существует одной универсальной схемы памяти, оптимальной для всех задач и субстратов.
- Выбор между relational, graph, text, embedding and hierarchical storage зависит от workload; несколько индексов могут быть нужны одновременно.
- Retrieval может ухудшить sequential decision-making при избыточной подаче контекста.
- Семантическая консолидация может вносить реконструктивные ошибки.
- Оценка source reliability не должна превращаться в постоянный глобальный рейтинг без контекста.
- Сжатие и summary могут терять детали, необходимые для последующего аудита.
- Удаление данных в распределённых и резервируемых системах требует отдельной технической и правовой модели.
- Техническая continuity не эквивалентна человеческой автобиографической непрерывности.
- Архитектура не доказывает сознание, понимание или AGI.
- Все перечисленные runtime-компоненты требуют отдельной реализации и проверки.

## 23. Научные и технические источники

1. Rugg, M. D.; Renoult, L. (2025). *The cognitive neuroscience of memory representations*. Neuroscience & Biobehavioral Reviews, 179, 106417. DOI: https://doi.org/10.1016/j.neubiorev.2025.106417  
   Использование: различение активных и латентных репрезентаций, причинная связь между событием и доступной памятью, реконструктивные преобразования.

2. Gentry, H. (2025). *Constructing Memories, Episodic and Semantic*. Cognitive Science, 49(9), e70113. DOI: https://doi.org/10.1111/cogs.70113  
   Использование: осторожность в предположении, что семантическая память является неизменяемым хранилищем готовых фактов; конструктивные процессы могут затрагивать и эпизодические, и семантические представления.

3. Hu, Y.; Wang, Y.; McAuley, J. (2025). *Evaluating Memory in LLM Agents via Incremental Multi-Turn Interactions*. arXiv:2507.05257. https://arxiv.org/abs/2507.05257  
   Использование: тестирование accurate retrieval, test-time learning, long-range understanding and selective forgetting в инкрементальных многоходовых сценариях.

4. Shen, Y. et al. (2026). *Mem2ActBench: A Benchmark for Evaluating Long-Term Memory Utilization in Task-Oriented Autonomous Agents*. ACL 2026. https://aclanthology.org/2026.acl-long.370/  
   Использование: оценка не только ответов на вопросы, но и фактического применения извлечённой памяти в выборе инструментов и выполнении задач.

5. Uddin, M. N. et al. (2026). *From Recall to Forgetting: Benchmarking Long-Term Memory for Personalized Agents*. Findings of ACL 2026. https://aclanthology.org/2026.findings-acl.1337/ ; preprint: https://arxiv.org/abs/2604.20006  
   Использование: temporal mutation, stale-memory errors, consolidation and forgetting-aware evaluation.

6. Huang, W.-C. et al. (2026). *Harness the Memory: A Holistic Evaluation of Memory Substrates in Memory Agents*. arXiv:2608.15008. https://arxiv.org/abs/2608.15008  
   Использование: сравнение текстовых, структурных, иерархических и других memory substrates; необходимость substrate routing и измерения стоимости.

7. Sidik, B.; Rokach, L. (2026). *MEMTIER: Tiered Retrieval, Session-Level Injection, and Typed Consolidation for Long-Running LLM Agents*. Algorithms, 19(7), 607. DOI: https://doi.org/10.3390/a19070607  
   Использование: tiered memory, session-level retrieval and typed consolidation. Результаты конкретной статьи не переносятся автоматически на IThink.

8. *Agent Memory Leaderboard* (2026). https://agentmemories.ai/ ; API guide: https://agentmemories.ai/api-guide  
   Использование: воспроизводимая внешняя оценка текстовой, кодовой и мультимодальной памяти. Состав и версии benchmark необходимо фиксировать перед экспериментом.

9. *Learning to remember: advances in memory mechanisms for large language models* (2026). https://doi.org/10.1007/s44336-026-00044-1  
   Использование: обзор memory lifecycle, non-parametric and parametric substrates, agent evolution, retrieval, consolidation, forgetting and governance.

## 24. Итоговый контракт AL-140

**Опыт сохраняется как episode. Факт хранится как claim с источником и временем. Процедура хранится как проверяемый контракт. Причинная модель хранится вместе с предположениями и evidence. Извлечение возвращает не только содержание, но и происхождение, актуальность, конфликты и ограничения. Консолидация создаёт новую версию, не уничтожая исходный опыт. Забывание управляется явно и не маскирует удаление под снижение приоритета.**

Память IThink должна обеспечивать преемственность вычислительной работы одной Cognitive Identity через проверяемые записи, версии, snapshots и traces. Она не должна выдумывать отсутствующие фрагменты прошлого, подменять неизвестное догадкой или превращать сохранённую гипотезу в факт.

**Зрелость:** L1 — спецификация. 180 процедурных стадий, 52 инварианта, 36 запланированных экспериментов. Реализация, прохождение экспериментов, независимая валидация и достижение AGI не заявляются.
