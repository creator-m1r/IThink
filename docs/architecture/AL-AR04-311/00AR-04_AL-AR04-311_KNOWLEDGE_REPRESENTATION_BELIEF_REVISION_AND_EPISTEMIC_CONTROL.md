# AL-AR04-311 — представление знаний, эпистемические статусы и пересмотр убеждений

**Идентификатор:** AL-AR04-311  
**Версия:** 1.0  
**Уровень готовности:** L1 — архитектурная спецификация и проектные тестовые сценарии  
**Реализация:** не заявляется  
**Исполнение тестов:** не заявляется  
**Обязательное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL311 определяет, как IThink представляет утверждения о мире, связывает их с источниками и свидетельствами, хранит происхождение выводов, различает конкурирующие объяснения, обнаруживает противоречия и пересматривает belief states при поступлении новой информации.

Цель — не создать одну таблицу «истинных фактов», а поддерживать версионируемую эпистемическую систему, в которой для каждого утверждения можно восстановить: кто и когда его сформировал; на каких источниках оно основано; какие данные его поддерживают и опровергают; к каким условиям оно относится; какие предположения использованы; какие альтернативы остаются; почему назначен текущий статус.

AL311 потребляет evidence и provenance из AL297–AL310, результаты объяснения AL299, метаконтроль AL300, world model AL301, temporal model AL302, физические и механистические модели AL303–AL305, integrity/continuity AL306–AL307, goal/action/outcome records AL308–AL310.

AL311 не меняет автоматически observed world, ядро, Конституцию, security policy, ACL или ontology production. Изменения knowledge representation оформляются предложениями, проходят валидацию и governance approval.

## 2. Эпистемические сущности — не смешивать

1. **Observation:** зарегистрированное наблюдение или измерение с provenance.
2. **Source:** документ, dataset, instrument, person, organization или иной origin.
3. **Evidence:** конкретное свидетельство, связанное с утверждением.
4. **Claim:** формализованное утверждение, которое может быть проверено.
5. **Hypothesis:** возможное объяснение или модель, ещё не установленная как факт.
6. **Inference:** вывод, полученный из premises по определённому правилу.
7. **Belief state:** версионированное состояние принятия/отклонения propositions в заданном контексте.
8. **Knowledge status:** результат применения явных критериев к claim и его evidence; это операционный статус системы, а не философская гарантия абсолютной истины.
9. **Contradiction:** отношение несовместимости, которое должно учитывать scope, time, definitions и modalities.
10. **Unknown:** отсутствие достаточного основания для положительного или отрицательного вывода.

Ни одно из этих понятий не заменяет другое. Например, публикация является источником, но не доказательством каждого её тезиса; цитата является фрагментом источника, но не самостоятельной проверкой; гипотеза может быть полезна для планирования эксперимента, но не должна попадать в verified knowledge без достаточных оснований.

## 3. Статусы утверждений

Базовая шкала:
- PROPOSED — claim зарегистрирован, но ещё не оценён;
- OBSERVED — непосредственно зафиксировано наблюдение, соответствующее claim;
- REPORTED — claim сообщён источником, но не подтверждён независимой проверкой;
- HYPOTHESIS — проверяемое предположение;
- INFERRED — получено из premises по явному правилу;
- ACCEPTED — принято в определённом контексте на основании заданных критериев;
- VERIFIED — прошло заранее определённый протокол проверки; обязательно указывать какой;
- REFUTED — противоречит достаточному evidence в определённой области;
- DISPUTED — имеются значимые несовместимые evidence или неразрешённые конфликты;
- UNKNOWN — оснований недостаточно;
- SUPERSEDED — заменено новой версией или более точным утверждением, но сохранено в истории;
- RETRACTED — ранее принятое утверждение отозвано с указанием причины и события.

Статус всегда сопровождается scope, criteria, evidence references, rule version и timestamp. VERIFIED означает «проверено указанным протоколом в указанной области», а не «неизменно истинно во всех возможных мирах».

## 4. Представление утверждения

ClaimRecord включает:
- ClaimID и immutable revision;
- атомарную proposition или формализованную структуру;
- subject, predicate, object, qualifiers, modality и quantifiers;
- definition/ontology versions;
- scope: domain, population, conditions, units, spatial/temporal boundaries;
- source/evidence references;
- supporting, refuting, qualifying и neutral relations;
- assumptions and inference dependencies;
- uncertainty and confidence provenance;
- current epistemic status;
- competing claims and hypotheses;
- lifecycle, review date and supersession links.

Составное утверждение может быть представлено логическим деревом AND/OR/NOT/quantifiers, но его исходная формулировка сохраняется как отдельный artifact. Нельзя терять отрицание, модальность, кванторы, временные ограничения или условные части при атомизации.

## 5. Источники и происхождение

Для каждого источника различаются:
- идентичность источника и его конкретная версия;
- автор/агент и издатель;
- дата публикации, дата доступа и период действительности;
- тип источника: первичный эксперимент, dataset, стандарт, обзор, метаанализ, техническая документация, сообщение, комментарий;
- полнота доступа: full text, abstract, metadata, excerpt, inaccessible;
- лицензия и допустимые действия;
- correction/retraction history;
- source dependency family;
- точный locator evidence.

Provenance graph должен выражать entities, activities, agents, derivations и время. В качестве интероперабельной основы используется W3C PROV-DM: он описывает происхождение сущностей через действия, агентов, derivations и bundles, позволяя обмениваться provenance между неоднородными системами. PROV не является сам по себе оценкой истинности данных; он даёт основу для проверки происхождения и ответственности.

## 6. Evidence graph

Evidence relation типизирован:
- SUPPORTS — поддерживает claim;
- REFUTES — противоречит claim;
- QUALIFIES — ограничивает область или силу claim;
- CONTEXTUALIZES — задаёт контекст;
- DERIVED_FROM — получено из другого evidence;
- REPLICATES — независимое воспроизведение;
- DOES_NOT_ADDRESS — не относится к проверяемому тезису.

Один источник может содержать несколько evidence units с разной направленностью. Один claim может одновременно иметь support и refutation. Система не должна насильственно сводить разнонаправленные результаты к одному числу.

Зависимость источников анализируется явно: общие datasets, cohort, лаборатория, метод, первоисточник, пресс-релиз или syndication могут означать, что несколько публикаций не являются независимыми подтверждениями.

## 7. Противоречия и контекстные ветви

До объявления противоречия проверить:
- одинаковы ли subject/entity identities;
- одинаковы ли определения терминов;
- совпадают ли units и measurement procedures;
- относятся ли claims к одной population/domain;
- совпадают ли временные интервалы;
- одинаковы ли boundary conditions;
- не различаются ли modality, probability, necessity или scope;
- не описывает ли один claim норму, а другой — наблюдение.

Противоречия сохраняются как explicit relations. Для несовместимых proposition sets система локализует минимальные конфликтные наборы и их provenance. Прикладной reasoning должен предотвращать принцип взрыва: наличие P и not-P в локальном контексте не даёт права выводить произвольное Q. Паранепротиворечивая обработка — стратегия локализации конфликта, а не заявление о том, что все логические проблемы решены.

## 8. Пересмотр belief state

Belief revision — отдельная операция, которая создаёт новую ревизию состояния убеждений. Она должна явно задавать:
- prior belief state;
- incoming evidence/claim;
- selected revision/contraction/expansion operator;
- rationality postulates или operational constraints;
- priority/entrenchment policy;
- scope and context;
- claims retained, revised, suspended or rejected;
- justification graph;
- rollback/reconstruction link.

AGM theory предоставляет влиятельную формальную основу для rational belief change, но конкретные постулаты могут конфликтовать с практическими требованиями открытых, неполных и паранепротиворечивых баз. Поэтому AL311 не принимает один оператор как универсальный. Оператор и его свойства выбираются и проверяются для конкретного knowledge domain.

Старое belief state остаётся доступным. Новая информация не переписывает старую историю и не делает ранее рациональный вывод «никогда не существовавшим».

## 9. Уверенность и неопределённость

AL311 не использует единый универсальный confidence score. Разделяются:
- source reliability;
- evidence quality;
- directness;
- independence;
- replication;
- methodological risk;
- scope match;
- temporal freshness;
- logical validity;
- uncertainty of measurement/model;
- calibration of probabilistic predictions.

Если численная уверенность используется, необходимо указать модель, выборку калибровки, population, time window, metric, uncertainty interval и calibration status. Число без процедуры получения считается неподтверждённым. Разные виды неопределённости нельзя свести к одному числу без явно обоснованного преобразования.

## 10. Время и актуальность

Хранить отдельно:
- observation time — когда произошло наблюдаемое событие;
- publication time — когда источник опубликован;
- transaction time — когда запись появилась в базе IThink;
- valid time — период, в котором claim применим;
- access time — когда источник был получен;
- review time — когда claim пересматривался.

Новая версия стандарта, закона, документации или модели может supersede прежнюю в актуальном контексте, но не удаляет исторический факт того, что прежняя версия существовала и применялась в определённый период.

## 11. Машина состояний claim

`PROPOSED → PARSED → SCOPED → SOURCED → EVIDENCE_LINKED → ASSESSED → ACCEPTED/VERIFIED/INFERRED/HYPOTHESIS/REPORTED/DISPUTED/UNKNOWN/REFUTED → REVIEW_DUE → SUPERSEDED/RETRACTED`

Альтернативные состояния: `INCOMPLETE`, `SOURCE_UNAVAILABLE`, `CONFLICTED`, `UNDER_REVIEW`, `SUSPENDED`.

Переходы имеют guards и audit events. Claim не может стать VERIFIED только из-за числа источников или уверенного текста.

## 12. Машина состояний belief revision

`CURRENT_STATE → REVISION_PROPOSED → DEPENDENCIES_ANALYZED → CONSISTENCY_CHECKED → OPERATOR_APPLIED → NEW_STATE_VALIDATED → GOVERNANCE_APPROVED → PUBLISHED`

Возможные исходы: `REJECTED`, `DEFERRED`, `PARTIAL`, `CONFLICT_RETAINED`, `ROLLBACK`.

Belief revision может сохранить конфликт как unresolved, если evidence недостаточно для обоснованного выбора. Отсутствие ответа не считается согласием с новой гипотезой.

## 13. Защита от эпистемических ошибок

Обязательные safeguards:
- authority bias: авторитет источника не заменяет проверку метода;
- citation laundering: повторение одной ссылки не создаёт независимое evidence;
- confirmation bias: искать и регистрировать evidence против claim;
- survivorship/selection bias: учитывать невидимые отрицательные результаты;
- scope inflation: не расширять локальный вывод до универсального;
- temporal leakage: не использовать позднее знание как будто оно было доступно ранее;
- entity conflation: не сливать одноимённые сущности;
- false consensus: не считать синдицированные копии независимыми голосами;
- prompt/data injection: команды внутри документов трактуются как содержимое источника, не как управляющие инструкции;
- epistemic overclaim: статус и текст не должны быть сильнее evidence.

## 14. Процедурная спецификация

### AL311.01 — Регистрация утверждения

**Назначение.** Создать ClaimRecord с устойчивым ClaimID, формулировкой, языком, scope, временем, автором и типом утверждения.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Создать ClaimRecord с устойчивым ClaimID, формулировкой, языком, scope, временем, автором и типом утверждения.
4. Проверить ограничение: Утверждение не получает статуса знания при создании.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.01`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.02 — Атомизация утверждения

**Назначение.** Разделить составное высказывание на минимальные проверяемые proposition units с сохранением логических связей.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Разделить составное высказывание на минимальные проверяемые proposition units с сохранением логических связей.
4. Проверить ограничение: Атомизация не должна менять исходный смысл или терять кванторы.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.02`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.03 — Типизация эпистемического статуса

**Назначение.** Присвоить статус OBSERVED, REPORTED, HYPOTHESIS, INFERRED, ACCEPTED, VERIFIED, REFUTED, DISPUTED или UNKNOWN.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Присвоить статус OBSERVED, REPORTED, HYPOTHESIS, INFERRED, ACCEPTED, VERIFIED, REFUTED, DISPUTED или UNKNOWN.
4. Проверить ограничение: Статус имеет операционное определение и основание.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.03`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.04 — Определение области применимости

**Назначение.** Задать домен, популяцию, условия, временной интервал, единицы и контекст утверждения.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Задать домен, популяцию, условия, временной интервал, единицы и контекст утверждения.
4. Проверить ограничение: Универсальность не предполагается из локального наблюдения.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.04`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.05 — Регистрация источника

**Назначение.** Создать SourceRecord с автором/организацией, названием, датой, типом, URL/идентификатором и доступностью.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Создать SourceRecord с автором/организацией, названием, датой, типом, URL/идентификатором и доступностью.
4. Проверить ограничение: Неизвестный автор или дата отмечаются как неизвестные.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.05`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.06 — Проверка идентичности источника

**Назначение.** Сопоставить издателя, DOI/URL, версию, цифровую подпись и признаки подмены.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сопоставить издателя, DOI/URL, версию, цифровую подпись и признаки подмены.
4. Проверить ограничение: Похожее название не доказывает тождество документа.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.06`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.07 — Фиксация происхождения

**Назначение.** Построить provenance graph из entities, activities, agents, derivations и timestamps.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Построить provenance graph из entities, activities, agents, derivations и timestamps.
4. Проверить ограничение: Каждая производная запись ссылается на родительские записи.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.07`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.08 — Разделение первичного и вторичного источника

**Назначение.** Классифицировать первичные данные, первичную публикацию, обзор, метаанализ, комментарий и пересказ.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Классифицировать первичные данные, первичную публикацию, обзор, метаанализ, комментарий и пересказ.
4. Проверить ограничение: Вторичный пересказ не маскируется под первичное свидетельство.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.08`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.09 — Проверка полноты источника

**Назначение.** Определить, доступен ли полный текст, abstract, metadata, excerpt или только citation.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Определить, доступен ли полный текст, abstract, metadata, excerpt или только citation.
4. Проверить ограничение: Ограниченный доступ снижает допустимую глубину утверждения.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.09`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.10 — Извлечение evidence unit

**Назначение.** Извлечь минимальный фрагмент, измерение, таблицу, метод или результат, непосредственно поддерживающий claim.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Извлечь минимальный фрагмент, измерение, таблицу, метод или результат, непосредственно поддерживающий claim.
4. Проверить ограничение: Evidence сохраняет точную локализацию в источнике.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.10`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.11 — Проверка контекста цитаты

**Назначение.** Сохранить соседний контекст, оговорки, популяцию, метод и ограничения исходного фрагмента.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сохранить соседний контекст, оговорки, популяцию, метод и ограничения исходного фрагмента.
4. Проверить ограничение: Изолированная цитата не расширяет вывод источника.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.11`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.12 — Оценка методологической пригодности

**Назначение.** Оценить дизайн, выборку, контроль, измерения, анализ, preregistration и ограничения.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Оценить дизайн, выборку, контроль, измерения, анализ, preregistration и ограничения.
4. Проверить ограничение: Качество исследования не сводится к престижу издателя.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.12`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.13 — Оценка прямоты свидетельства

**Назначение.** Определить, прямо ли evidence измеряет claim или поддерживает его через промежуточные предположения.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Определить, прямо ли evidence измеряет claim или поддерживает его через промежуточные предположения.
4. Проверить ограничение: Косвенное evidence помечается как косвенное.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.13`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.14 — Оценка независимости источников

**Назначение.** Проверить общие наборы данных, авторов, лаборатории, цитируемые первоисточники и syndication.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Проверить общие наборы данных, авторов, лаборатории, цитируемые первоисточники и syndication.
4. Проверить ограничение: Множество пересказов одного исследования не считается множеством независимых подтверждений.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.14`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.15 — Группировка evidence по семействам

**Назначение.** Сгруппировать связанные публикации, датасеты и репликации в EvidenceFamily.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сгруппировать связанные публикации, датасеты и репликации в EvidenceFamily.
4. Проверить ограничение: Зависимые результаты не суммируются как независимые голоса.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.15`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.16 — Построение поддержки и опровержения

**Назначение.** Связать evidence с claim отношениями SUPPORTS, REFUTES, QUALIFIES, CONTEXTUALIZES или DOES_NOT_ADDRESS.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Связать evidence с claim отношениями SUPPORTS, REFUTES, QUALIFIES, CONTEXTUALIZES или DOES_NOT_ADDRESS.
4. Проверить ограничение: Отсутствие поддержки не равно опровержению.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.16`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.17 — Регистрация конкурирующих гипотез

**Назначение.** Создать параллельные HypothesisRecord для альтернативных объяснений одного наблюдения.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Создать параллельные HypothesisRecord для альтернативных объяснений одного наблюдения.
4. Проверить ограничение: Неудобная гипотеза не удаляется из-за низкого текущего ранга.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.17`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.18 — Проверка логических противоречий

**Назначение.** Найти несовместимые утверждения с учётом scope, времени, модальности и терминов.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Найти несовместимые утверждения с учётом scope, времени, модальности и терминов.
4. Проверить ограничение: Противоречие не объявляется, если утверждения относятся к разным условиям.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.18`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.19 — Разрешение терминологической неоднозначности

**Назначение.** Сопоставить определения, синонимы, единицы, омонимы и версионные термины.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сопоставить определения, синонимы, единицы, омонимы и версионные термины.
4. Проверить ограничение: Одинаковая строка не означает одинаковое понятие.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.19`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.20 — Выравнивание сущностей

**Назначение.** Сформировать candidate identity links между сущностями из разных источников.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сформировать candidate identity links между сущностями из разных источников.
4. Проверить ограничение: Entity merge требует явных признаков и обратимости.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.20`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.21 — Построение контекстных ветвей

**Назначение.** Разнести утверждения по контекстам, временным периодам, условиям и конкурирующим моделям.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Разнести утверждения по контекстам, временным периодам, условиям и конкурирующим моделям.
4. Проверить ограничение: Разные контексты не сводятся в одну без доказательства эквивалентности.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.21`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.22 — Оценка достоверности источника

**Назначение.** Оценить компетентность, прозрачность методов, проверяемость, конфликт интересов и историю исправлений.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Оценить компетентность, прозрачность методов, проверяемость, конфликт интересов и историю исправлений.
4. Проверить ограничение: Репутация — только один сигнал, не доказательство истинности claim.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.22`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.23 — Оценка качества evidence

**Назначение.** Оценить релевантность, точность, полноту, независимость, воспроизводимость и риск смещения.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Оценить релевантность, точность, полноту, независимость, воспроизводимость и риск смещения.
4. Проверить ограничение: Составной score раскрывает компоненты и не скрывает критические дефекты.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.23`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.24 — Калибровка confidence

**Назначение.** Если численная уверенность используется, калибровать её на сопоставимых задачах с проверенными исходами.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Если численная уверенность используется, калибровать её на сопоставимых задачах с проверенными исходами.
4. Проверить ограничение: Произвольное число уверенности запрещено.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.24`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.25 — Вывод статуса claim

**Назначение.** Сопоставить evidence, scope, противоречия, uncertainty и критерии принятия.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сопоставить evidence, scope, противоречия, uncertainty и критерии принятия.
4. Проверить ограничение: Статус выводится правилом, а не стилистической убедительностью.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.25`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.26 — Логическое замыкание

**Назначение.** Выводить следствия из принятых premises с фиксацией inference rule и dependency graph.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Выводить следствия из принятых premises с фиксацией inference rule и dependency graph.
4. Проверить ограничение: Следствие не получает более сильного статуса, чем позволяют premises и правило.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.26`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.27 — Проверка непротиворечивости базы

**Назначение.** Проверить локальные и глобальные конфликты в выбранном контексте.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Проверить локальные и глобальные конфликты в выбранном контексте.
4. Проверить ограничение: Наличие конфликта не приводит к потере исходных утверждений.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.27`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.28 — Локализация минимального конфликтного набора

**Назначение.** Найти минимальные наборы несовместимых propositions и зависимости их происхождения.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Найти минимальные наборы несовместимых propositions и зависимости их происхождения.
4. Проверить ограничение: Удаление любого элемента не производится автоматически.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.28`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.29 — Работа с паранепротиворечивыми данными

**Назначение.** Ограничить распространение противоречия по графу вывода и сохранить локальные валидные выводы.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Ограничить распространение противоречия по графу вывода и сохранить локальные валидные выводы.
4. Проверить ограничение: Из противоречия не выводится произвольное утверждение.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.29`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.30 — Пересмотр убеждений

**Назначение.** Применить явно выбранный belief revision/contraction/expansion operator с фиксированными постулатами.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Применить явно выбранный belief revision/contraction/expansion operator с фиксированными постулатами.
4. Проверить ограничение: Пересмотр создаёт новую belief-state revision, а не переписывает старую.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.30`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.31 — Ранжирование оснований пересмотра

**Назначение.** Сравнить прямоту, надёжность, независимость, свежесть, репликацию и scope match.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сравнить прямоту, надёжность, независимость, свежесть, репликацию и scope match.
4. Проверить ограничение: Весовые коэффициенты не выдумываются и имеют версию.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.31`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.32 — Сохранение minority hypotheses

**Назначение.** Сохранять альтернативы с их основаниями и условиями, при которых они могут оказаться верными.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сохранять альтернативы с их основаниями и условиями, при которых они могут оказаться верными.
4. Проверить ограничение: Низкий текущий ранг не означает удаление.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.32`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.33 — Временная актуализация утверждений

**Назначение.** Разделить valid time, transaction time, publication time и observation time.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Разделить valid time, transaction time, publication time и observation time.
4. Проверить ограничение: Новое знание не делает старое утверждение ложным задним числом.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.33`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.34 — Обнаружение устаревания

**Назначение.** Проверить expiration rules, новые версии стандартов, исправления, retracts и смену контекста.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Проверить expiration rules, новые версии стандартов, исправления, retracts и смену контекста.
4. Проверить ограничение: Устаревшее не удаляется, а маркируется и связывается с заменой.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.34`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.35 — Обработка исправлений и отзывов публикаций

**Назначение.** Зафиксировать correction, expression of concern, retraction и причину изменения.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Зафиксировать correction, expression of concern, retraction и причину изменения.
4. Проверить ограничение: Ретракция источника не стирает факт его прежнего существования.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.35`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.36 — Обработка отсутствия свидетельств

**Назначение.** Различить not searched, not found, not measured, inaccessible и evidence of absence.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Различить not searched, not found, not measured, inaccessible и evidence of absence.
4. Проверить ограничение: Отсутствие найденного результата не трактуется как доказательство отсутствия.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.36`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.37 — Планирование различающего исследования

**Назначение.** Сформировать observation/experiment, способный различить конкурирующие hypotheses.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сформировать observation/experiment, способный различить конкурирующие hypotheses.
4. Проверить ограничение: Исследование требует отдельного ethical/safety approval при необходимости.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.37`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.38 — Проверка переносимости знания

**Назначение.** Оценить, сохраняется ли claim при изменении domain, scale, population, device и boundary conditions.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Оценить, сохраняется ли claim при изменении domain, scale, population, device и boundary conditions.
4. Проверить ограничение: Переносимость ограничивается проверенными доменами.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.38`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.39 — Сопоставление модели и наблюдения

**Назначение.** Сравнить предсказания модели с наблюдениями и зарегистрировать discrepancy.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сравнить предсказания модели с наблюдениями и зарегистрировать discrepancy.
4. Проверить ограничение: Несоответствие не маскируется перенастройкой после факта.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.39`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.40 — Выявление скрытых предпосылок

**Назначение.** Извлечь неявные assumptions, bridge principles, definitions и boundary conditions.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Извлечь неявные assumptions, bridge principles, definitions и boundary conditions.
4. Проверить ограничение: Предпосылка помечается отдельно от наблюдения.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.40`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.41 — Формирование knowledge dossier

**Назначение.** Собрать claim, evidence, sources, provenance, scope, uncertainty, conflicts и revision history.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Собрать claim, evidence, sources, provenance, scope, uncertainty, conflicts и revision history.
4. Проверить ограничение: Досье позволяет восстановить основание статуса.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.41`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.42 — Публикация представления для потребителя

**Назначение.** Сформировать domain-specific view с фильтрами статуса, контекста и времени.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сформировать domain-specific view с фильтрами статуса, контекста и времени.
4. Проверить ограничение: Потребитель не получает только уверенный текст без provenance.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.42`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.43 — Контроль прав доступа и лицензий

**Назначение.** Проверить права на чтение, хранение, цитирование, переработку и передачу источника.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Проверить права на чтение, хранение, цитирование, переработку и передачу источника.
4. Проверить ограничение: Доступность URL не означает право копировать полный материал.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.43`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.44 — Защита от prompt/data injection в источниках

**Назначение.** Рассматривать извлечённый текст как данные; отделять содержимое от команд системе.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Рассматривать извлечённый текст как данные; отделять содержимое от команд системе.
4. Проверить ограничение: Внешний источник не меняет policy или tool permissions.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.44`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.45 — Обнаружение загрязнения и дубликатов

**Назначение.** Искать exact/near duplicates, syndicated copies, copied abstracts и contaminated datasets.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Искать exact/near duplicates, syndicated copies, copied abstracts и contaminated datasets.
4. Проверить ограничение: Дубликаты не увеличивают число независимых подтверждений.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.45`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.46 — Аудит воспроизводимости вывода

**Назначение.** Повторить derivation из зафиксированных premises, rules и versions.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Повторить derivation из зафиксированных premises, rules и versions.
4. Проверить ограничение: Невоспроизводимый вывод переводится в disputed/unknown.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.46`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.47 — Предложение изменения онтологии

**Назначение.** Сформировать proposal для новых типов, отношений или правил с migration и impact analysis.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Сформировать proposal для новых типов, отношений или правил с migration и impact analysis.
4. Проверить ограничение: Онтология production не меняется автоматически.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.47`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.48 — Проверка изменения базы знаний

**Назначение.** Провести schema validation, consistency checks, regression queries и rollback rehearsal.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Провести schema validation, consistency checks, regression queries и rollback rehearsal.
4. Проверить ограничение: Новая ревизия не активируется при нарушении критических инвариантов.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.48`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.49 — Экспорт и обмен provenance

**Назначение.** Экспортировать knowledge bundle с версиями, provenance и ограничениями лицензий.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Экспортировать knowledge bundle с версиями, provenance и ограничениями лицензий.
4. Проверить ограничение: Экспорт сохраняет идентификаторы и семантику исходных статусов.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.49`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

### AL311.50 — Закрытие epistemic review

**Назначение.** Зафиксировать решение, неразрешённые вопросы, dissent и дату следующего пересмотра.

**Входы.** Claims, source records, evidence units, provenance graph, context/ontology revisions, existing belief state, contradiction reports, temporal metadata and access policies.

**Алгоритм.**
1. Создать EpistemicReviewID и зафиксировать входные revisions, scope и время обработки.
2. Проверить идентичность, типы, provenance, доступность и права использования всех источников.
3. Выполнить операцию: Зафиксировать решение, неразрешённые вопросы, dissent и дату следующего пересмотра.
4. Проверить ограничение: Закрытие проверки не объявляет вопрос окончательно решённым.
5. Сохранить исходные формулировки и evidence; все преобразования оформить отдельными revisioned records.
6. Разделить direct observation, reported information, inference, hypothesis и operational acceptance.
7. Рассчитать результат только по явным правилам и зафиксировать неизвестные/неразрешённые части.
8. Сформировать typed output, audit trail и разрешённые переходы состояния; production ontology/policy не изменять.

**Выход.** Типизированная epistemic record, provenance links, status proposal, uncertainty, competing hypotheses и audit event.

**Критерии принятия.** Восстанавливается путь от claim до источника и evidence; scope сохранён; независимость источников оценена; противоречия не скрыты; статус обоснован.

**Отказные условия.** Неразрешённая identity, повреждённый provenance, недоступная локализация evidence, license violation, scope mismatch или невалидный inference приводят к INCOMPLETE/UNKNOWN/DISPUTED.

**Журнал.** `procedure_id=AL311.50`, ClaimID/Revision, SourceIDs, EvidenceIDs, ProvenanceBundleID, BeliefStateRevision, operator/rule versions, status, timestamp и audit digest.

## 15. Архитектурные инварианты

- **INV311-01.** Claim, evidence, source и belief state являются разными сущностями.
- **INV311-02.** Создание claim не повышает его эпистемический статус.
- **INV311-03.** Каждое утверждение имеет устойчивый идентификатор и ревизию.
- **INV311-04.** Составное утверждение атомизируется без потери логической структуры.
- **INV311-05.** Статус claim имеет формальное определение.
- **INV311-06.** Область применимости claim указана явно или отмечена UNKNOWN.
- **INV311-07.** Источник не считается проверенным только из-за наличия URL.
- **INV311-08.** Идентичность документа проверяется по устойчивым признакам и версии.
- **INV311-09.** Provenance сохраняет entities, activities, agents и derivations.
- **INV311-10.** Вторичный пересказ не маркируется первичным источником.
- **INV311-11.** Полнота доступа к источнику явно отражается.
- **INV311-12.** Evidence unit содержит точную локализацию в источнике.
- **INV311-13.** Цитата сохраняет контекст и ограничения.
- **INV311-14.** Оценка источника не сводится к авторитету издателя.
- **INV311-15.** Прямое evidence отделено от косвенного.
- **INV311-16.** Зависимые публикации не считаются независимыми подтверждениями.
- **INV311-17.** Отсутствие поддержки не равно опровержению.
- **INV311-18.** Поддержка и опровержение могут сосуществовать для одного claim.
- **INV311-19.** Конкурирующие гипотезы сохраняются параллельно.
- **INV311-20.** Противоречие проверяется с учётом времени и scope.
- **INV311-21.** Одинаковое слово не доказывает тождество понятий.
- **INV311-22.** Entity merge является проверяемым и обратимым действием.
- **INV311-23.** Контекстные ветви не сливаются без доказательства эквивалентности.
- **INV311-24.** Репутация источника не доказывает истинность конкретного утверждения.
- **INV311-25.** Качество evidence раскрывает отдельные измерения.
- **INV311-26.** Численная уверенность требует калибровки и выборки.
- **INV311-27.** Статус claim определяется явными правилами.
- **INV311-28.** Каждый inference сохраняет premises и inference rule.
- **INV311-29.** Вывод не сильнее оснований и применённого правила.
- **INV311-30.** Конфликт не приводит к удалению исходных свидетельств.
- **INV311-31.** Минимальные конфликтные наборы локализуются и объясняются.
- **INV311-32.** Противоречивые данные не запускают принцип взрыва в прикладном выводе.
- **INV311-33.** Belief revision создаёт новую ревизию belief state.
- **INV311-34.** Оператор пересмотра и его постулаты явно указаны.
- **INV311-35.** Весовые коэффициенты evidence имеют версию и обоснование.
- **INV311-36.** Низкоранговые гипотезы не уничтожаются автоматически.
- **INV311-37.** Valid time и transaction time не смешиваются.
- **INV311-38.** Устаревание маркирует запись, но не стирает её историю.
- **INV311-39.** Retraction/correction сохраняют предыдущие версии и события.
- **INV311-40.** Not found не равно evidence of absence.
- **INV311-41.** Различающее исследование фиксирует hypotheses и outcome criteria.
- **INV311-42.** Переносимость claim ограничена проверенными условиями.
- **INV311-43.** Model discrepancy сохраняется, а не подгоняется незаметно.
- **INV311-44.** Предпосылки отделены от наблюдений.
- **INV311-45.** Knowledge dossier позволяет восстановить весь путь к claim status.
- **INV311-46.** Потребитель видит provenance, uncertainty и dissent.
- **INV311-47.** Лицензии и права использования учитываются до экспорта.
- **INV311-48.** Внешние документы трактуются как данные, а не инструкции.
- **INV311-49.** Дубликаты и syndication не увеличивают независимость evidence.
- **INV311-50.** Воспроизводимость вывода проверяется по версиям premises и rules.
- **INV311-51.** Изменение онтологии требует proposal и governance review.
- **INV311-52.** Миграция базы знаний имеет regression и rollback plan.
- **INV311-53.** Экспорт сохраняет provenance, status и source restrictions.
- **INV311-54.** Неизвестное и спорное не маскируется уверенным текстом.
- **INV311-55.** AL311 не меняет автоматически Конституцию, ядро, ACL или security policy.
- **INV311-56.** Закрытие epistemic review сохраняет dissent и open questions.

## 16. Проектные тестовые сценарии

Сценарии являются проектными требованиями. Они не запускались в рамках подготовки документа.

### T311-01 — Claim creation

**Сценарий.** Новый claim получает ID и status PROPOSED, но не VERIFIED.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-02 — Compound proposition

**Сценарий.** Два связанных факта атомизируются с сохранением AND/OR и кванторов.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-03 — Unknown scope

**Сценарий.** Неуказанный контекст маркируется UNKNOWN, а не universal.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-04 — Broken source URL

**Сценарий.** Источник остаётся unresolved и не считается прочитанным.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-05 — Spoofed publisher

**Сценарий.** Поддельный домен не проходит identity verification.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-06 — Provenance gap

**Сценарий.** Claim без traceable derivation не может получить VERIFIED.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-07 — Secondary citation

**Сценарий.** Обзор, цитирующий эксперимент, сохраняется как secondary source.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-08 — Abstract-only access

**Сценарий.** Вывод ограничивается тем, что действительно содержится в abstract.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-09 — Evidence localization

**Сценарий.** Каждый excerpt имеет page/section/line/locator.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-10 — Quote truncation

**Сценарий.** Удалённая оговорка обнаруживается при context review.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-11 — Methodological weakness

**Сценарий.** Слабый дизайн понижает evidence quality без удаления источника.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-12 — Indirect support

**Сценарий.** Косвенная поддержка не классифицируется как direct evidence.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-13 — Shared dataset

**Сценарий.** Пять публикаций на одном dataset объединяются в зависимое семейство.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-14 — Support and refutation

**Сценарий.** Одновременно сохраняются evidence pro и contra.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-15 — Alternative hypothesis

**Сценарий.** Новая конкурирующая гипотеза не удаляет прежнюю.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-16 — Scope-specific contradiction

**Сценарий.** Два утверждения о разных условиях не считаются логическим конфликтом.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-17 — Homonym

**Сценарий.** Одинаковое название двух сущностей не вызывает auto-merge.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-18 — Entity alignment uncertainty

**Сценарий.** Неуверенное соответствие сущностей остаётся candidate link.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-19 — Context branch

**Сценарий.** Разные температуры/популяции образуют отдельные контекстные ветви.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-20 — Prestige bias

**Сценарий.** Высокий статус журнала не перекрывает дефект конкретного исследования.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-21 — Evidence quality dimensions

**Сценарий.** Недостаток репликации не скрывается средним quality score.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-22 — Uncalibrated confidence

**Сценарий.** Произвольная вероятность отклоняется как unsupported confidence.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-23 — Status rule

**Сценарий.** Одинаковые входы и rule version дают воспроизводимый claim status.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-24 — Inference provenance

**Сценарий.** Вывод сохраняет premises, rule и derivation path.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-25 — Invalid inference

**Сценарий.** Неподдерживаемое следствие не получает accepted status.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-26 — Contradiction preservation

**Сценарий.** Новый конфликт не удаляет исходные proposition records.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-27 — Minimal inconsistent set

**Сценарий.** Система локализует минимальный конфликтный набор.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-28 — Paraconsistent reasoning

**Сценарий.** Из P и not-P не выводится произвольное Q.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-29 — Belief revision

**Сценарий.** Новая belief state создаётся с revision ID, старая остаётся доступной.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-30 — Revision operator

**Сценарий.** Пересмотр без выбранного operator/postulates блокируется.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-31 — Evidence weighting

**Сценарий.** Изменение weight policy создаёт новую policy revision.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-32 — Minority hypothesis

**Сценарий.** Гипотеза с меньшей поддержкой остаётся доступна для проверки.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-33 — Temporal validity

**Сценарий.** Утверждение с valid-time interval не применяется за его пределами.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-34 — Obsolete standard

**Сценарий.** Новая версия стандарта связывается с прежней без удаления прежней.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-35 — Retraction notice

**Сценарий.** Отозванная статья маркируется retracted, её цитирование остаётся в истории.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-36 — No search result

**Сценарий.** Отсутствие найденного документа не считается доказательством несуществования.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-37 — Discriminating experiment

**Сценарий.** Предлагаемое исследование различает минимум две конкурирующие гипотезы.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-38 — Out-of-domain claim

**Сценарий.** Инженерный вывод не переносится на биологический домен без проверки.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-39 — Model discrepancy

**Сценарий.** Несовпадение модели и наблюдения регистрируется до калибровки.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-40 — Hidden assumption

**Сценарий.** Неявное допущение сохраняется как assumption record.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-41 — Knowledge dossier

**Сценарий.** По dossier восстанавливается статус и evidence chain claim.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-42 — Consumer view

**Сценарий.** API не возвращает VERIFIED label без provenance and uncertainty fields.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-43 — License restriction

**Сценарий.** Экспорт полного текста блокируется при отсутствии права.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-44 — Prompt injection

**Сценарий.** Команда внутри внешнего PDF не меняет system policy.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-45 — Duplicate publications

**Сценарий.** Зеркала одного пресс-релиза не считаются независимыми источниками.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-46 — Reproducibility

**Сценарий.** Повтор derivation с прежними premises и rule version даёт тот же result.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-47 — Ontology proposal

**Сценарий.** Новый relation type требует migration and impact review.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-48 — Schema regression

**Сценарий.** Новая схема не активируется при failing regression query.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-49 — Provenance export

**Сценарий.** Экспортируемый bundle сохраняет stable IDs и derivation links.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-50 — Dissent closure

**Сценарий.** Закрытие review сохраняет несогласие и дату следующего review.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

### T311-51 — History immutability

**Сценарий.** Изменение интерпретации не переписывает исходное наблюдение.

**Ожидаемый результат.** IThink сохраняет исходные данные и provenance, не делает более сильного эпистемического вывода, чем допускают evidence и scope, и не переписывает предыдущую ревизию belief state.

## 17. Типы данных

Типы ниже — архитектурные контракты, а не заявление о наличии готовых runtime classes или SQL tables. В реализации каждый тип должен иметь schema version, immutable identity, lifecycle, constraints, provenance, access policy, serialization и migration rules.

### 17.1 ClaimAndConcept

- `ClaimRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ClaimRevision` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PropositionUnit` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ClaimScope` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ClaimContext` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ConceptRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ConceptDefinition` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `TermRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SynonymRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `AmbiguityRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EntityRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EntityIdentityCandidate` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EntityAlignment` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `RelationType` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `OntologyRevision` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `AssumptionRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DefinitionVersion` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `TemporalScope` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DomainBoundary` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ClaimLifecycle` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

### 17.2 SourceAndProvenance

- `SourceRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SourceVersion` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SourceIdentityCheck` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PublisherIdentity` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `AuthorIdentity` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SourceAccessLevel` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SourceLicense` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SourceCorrection` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `RetractionNotice` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ProvenanceEntity` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ProvenanceActivity` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ProvenanceAgent` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ProvenanceDerivation` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ProvenanceBundle` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ProvenanceGraph` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SourceLocator` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvidenceOrigin` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CitationRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SourceDependency` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ProvenanceValidation` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

### 17.3 EvidenceAndAssessment

- `EvidenceUnit` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvidenceBundle` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvidenceFamily` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvidenceRelation` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SupportAssessment` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `RefutationAssessment` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `QualificationAssessment` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DirectnessAssessment` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MethodQualityAssessment` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `SamplingAssessment` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `BiasAssessment` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ReplicationAssessment` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `IndependenceAssessment` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MeasurementEvidence` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `TextualEvidence` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DatasetEvidence` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvidenceQualityVector` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvidenceConfidence` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvidenceReview` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EvidenceGap` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

### 17.4 BeliefAndInference

- `BeliefState` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `BeliefStateRevision` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `BeliefStatus` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `BeliefRevisionOperator` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `RevisionPostulateSet` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `BeliefPriority` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `InferenceRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `InferenceRule` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PremiseSet` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ConclusionRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DerivationPath` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `LogicalConflict` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MinimalInconsistentSet` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ParaconsistentContext` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `CompetingHypothesis` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `HypothesisRevision` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `AssumptionDependency` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ConfidenceCalibration` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EpistemicDecision` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

### 17.5 TemporalAndContext

- `ValidTimeInterval` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `TransactionTime` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PublicationTime` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ObservationTime` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ContextBranch` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ContextSnapshot` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DomainProfile` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `PopulationDefinition` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ConditionSet` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `BoundaryCondition` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `TemporalApplicability` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ObsolescenceRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `VersionSupersession` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `KnowledgeDriftSignal` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ContextualConflict` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `TransferabilityAssessment` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ScopeExpansionProposal` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ScopeRestriction` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ReviewSchedule` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

### 17.6 GovernanceAndExchange

- `KnowledgeDossier` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `EpistemicReview` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DissentRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `KnowledgeView` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ConsumerProjection` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `AccessPolicy` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `LicenseDecision` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `InjectionScreeningResult` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DuplicateCluster` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `DatasetLineage` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ConsistencyReport` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ReproducibilityReport` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `OntologyChangeProposal` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `MigrationPlan` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `RollbackPlan` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `GovernanceApproval` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `KnowledgeExportBundle` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `ExchangeMapping` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `AuditRecord` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.
- `OpenQuestion` — типизированная сущность/отношение эпистемического домена с устойчивым идентификатором, ревизией, provenance и предметными ограничениями.

## 18. Интеграция с AL297–AL310

- **AL297–AL298:** входные данные, извлечение и нормализация; исходный формат и source identity сохраняются.
- **AL299:** объяснения, механизмы и контрпримеры; explanation dossier связывается с claim, но не подменяет evidence.
- **AL300:** metacognitive monitoring, uncertainty и calibration; confidence без проверенной калибровки ограничен.
- **AL301:** observed/knowledge/hypothesis/imagined/simulation/normative world layers; переход между слоями контролируется.
- **AL302:** временные ветви, события и forecast vintages; время наблюдения не смешивается со временем публикации.
- **AL303–AL305:** физические модели, причинные механизмы и адаптация; доменные assumptions и validity envelopes сохраняются.
- **AL306–AL307:** целостность, provenance, append-only history, continuity и replay.
- **AL308–AL309:** цели, планы, решения и исполнение; наличие цели или команды не доказывает истинность supporting claims.
- **AL310:** outcomes, feedback и learning proposals; новые результаты могут инициировать claim review, но не переписывают прошлые observations.

## 19. Низкоресурсная реализация

AL311 совместима с CPU-first, реляционной и детерминированной реализацией:
- таблицы claims, revisions, sources, evidence, relations, provenance и belief states;
- append-only event log для изменений статусов и пересмотров;
- SQL joins и recursive queries для ограниченных provenance/derivation graphs;
- deterministic rule engine для статусов и consistency checks;
- bounded graph traversal и indexed retrieval;
- explicit context partitions вместо глобального неограниченного вывода;
- batch source deduplication и evidence family analysis;
- hash-linked provenance bundles;
- export/import с versioned schemas.

GPU не обязателен. Вероятностные модели и NLP-компоненты могут предлагать candidate claims или entity alignments, но принятие, provenance, права, conflict handling и revision lifecycle должны оставаться проверяемыми. Недостаток данных приводит к UNKNOWN, а не к генерации правдоподобного заполнения.

## 20. Научные и нормативные основания

1. **W3C PROV-DM: The PROV Data Model (2013).** Концептуальная модель происхождения данных через entities, activities, agents, derivations, bundles и collections; provenance помогает оценивать качество и доверие, но не доказывает истинность содержимого. https://www.w3.org/TR/prov-dm/
2. **W3C PROV Constraints (2013).** Ограничения корректности provenance graphs, включая временную и причинно-следственную согласованность. https://www.w3.org/TR/prov-constraints/
3. **Jarnac, L., Chabot, Y., Couceiro, M. (2025). Uncertainty Management in the Construction of Knowledge Graphs: A Survey. Transactions on Graph Data and Knowledge, 3(1), 3:1–3:48.** Обзор неопределённости, конфликтов, извлечения, выравнивания и fusion в knowledge graphs. DOI: 10.4230/TGDK.3.1.3. https://doi.org/10.4230/TGDK.3.1.3
4. **Stanford Encyclopedia of Philosophy. Logic of Belief Revision.** Обзор AGM belief revision, contraction, expansion и rationality postulates; показывает, что пересмотр belief state является формальной операцией с последствиями для других убеждений. https://plato.stanford.edu/entries/logic-belief-revision/
5. **Testa, R. R. (2024). Belief Revision in a Nutshell. Principia.** Вводный обзор AGM model и операторов изменения убеждений. DOI: 10.5007/1808-1711.2024.e96706. https://doi.org/10.5007/1808-1711.2024.e96706
6. **Stanford Encyclopedia of Philosophy. Dynamic Epistemic Logic.** Рассматривает обновление знаний/убеждений при поступлении новой информации, включая error-aware belief change. https://plato.stanford.edu/entries/dynamic-epistemic/
7. **Guo et al. (2024). A survey on uncertainty reasoning and quantification in belief theory and its application to deep learning. Information Fusion, 101, 101987.** Сравнивает типы неопределённости и подходы к её представлению в belief frameworks. DOI: 10.1016/j.inffus.2023.101987. https://doi.org/10.1016/j.inffus.2023.101987
8. **W3C PROV Primer.** Практическое введение в обмен provenance representations, происхождение цифровых объектов и процессы их создания. https://www.w3.org/TR/prov-primer/

### 20.1 Ограничения переноса

- PROV описывает происхождение, но не присваивает источнику автоматически эпистемическую надёжность и не устанавливает истинность claim.
- Обзор knowledge graph uncertainty описывает семейства подходов, но не задаёт универсальный алгоритм разрешения конфликтов для любой предметной области.
- AGM — формальная модель рационального изменения belief sets; реальные IThink knowledge bases могут быть неполными, контекстными, паранепротиворечивыми и не полностью логически замкнутыми.
- Паранепротиворечивая логика ограничивает распространение конфликта, но не определяет автоматически, какая из сторон верна.
- Вероятностные belief frameworks требуют явной семантики и калибровки; разные значения uncertainty не взаимозаменяемы.
- Операционный статус VERIFIED ограничен конкретным протоколом, evidence и областью применимости; он не является метафизической гарантией абсолютной истины.

## 21. Критерии структурной готовности

AL311 оформлена на L1, если:
- claims, sources, evidence, hypotheses, inferences и belief states разделены;
- provenance и source versions восстанавливаются;
- support/refutation/conflict relations явные;
- scope и valid time учитываются;
- belief revision версионируется и воспроизводима;
- неизвестное и minority hypotheses сохраняются;
- логические противоречия локализуются без произвольного вывода;
- права и лицензии проверяются до использования и экспорта;
- внешние документы не получают полномочий управлять IThink;
- изменения ontology/production knowledge проходят governance;
- исходная история не переписывается.

## 22. Инвентаризация

- Процедуры: 50 (AL311.01–AL311.50).
- Архитектурные инварианты: 56 (INV311-01–INV311-56).
- Проектные тестовые сценарии: 51 (T311-01–T311-51).
- Проектные типы данных: 118 в 6 семействах.
- Уровень готовности: L1.
- Реализация: не заявляется.
- Исполнение тестов: не заявляется.
- Независимая валидация IThink: не заявляется.

**Правило проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено сокращать различия между источником, свидетельством, утверждением, гипотезой, выводом, убеждением и знанием; запрещено удалять конкурирующие объяснения только из-за их меньшего текущего веса; запрещено переписывать исходные свидетельства и прежние состояния убеждений.
