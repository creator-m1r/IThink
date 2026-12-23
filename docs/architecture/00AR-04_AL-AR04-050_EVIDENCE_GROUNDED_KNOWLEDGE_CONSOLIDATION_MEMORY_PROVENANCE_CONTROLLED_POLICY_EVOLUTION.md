# AL-AR04-050. Доказательное объединение знаний, происхождение памяти и управляемая эволюция политик

> **Нормативная интерпретация единого разума IThink:** данный AL-AR04-документ описывает внутренний механизм одной когнитивной системы либо интерфейс взаимодействия с внешними системами. Внутренние функции, навыки, исполнители, workers, процессы и узлы не являются самостоятельными разумами: они подчинены одной Cognitive Identity, общей иерархии целей, версионируемому Working State и единой логической Long-Term Memory. Внешние люди, модели, организации, роботы и сервисы остаются внешними участниками. Параллельное/распределённое исполнение не означает множественности внутренней когнитивной идентичности. Приоритет имеют Конституция единого разума и AL-AR04-073.


- **ID:** AL-AR04-050
- **Название:** Evidence-Grounded Knowledge Consolidation, Memory Provenance & Controlled Policy Evolution
- **Версия:** 1.0; **дата:** 2026-12-07
- **Статус:** L1 — инженерная спецификация. Реализация и исполнение тестов не заявляются.
- **Предыдущий этап:** AL-AR04-049 — Cross-Workflow Consistency Verification, Recovery Evidence & Post-Incident Learning Governance.
- **Нормативные правила:** `ITHINK_NO_SIMPLIFICATION = TRUE`; `AGENTS.md`; `docs/architecture/02_ALGORITHM_SPECIFICATION.md`.
- **Связанные алгоритмы:** AL-021, AL-024, AL-026, AL-027, AL-029, AL-030, AL-032, AL-038, AL-046–AL-049.

## Архитектурное резюме

AL-049 проверяет evidence и lessons learned в границах конкретного инцидента. AL-050 отвечает на вопрос: **как безопасно объединять подтверждённые знания из множества кейсов и агентов в долговременную память, не теряя происхождение, контекст, противоречия и возможность отката?**

Цепочка: `source → candidate → provenance graph → normalized claim → evidence assessment → contradiction handling → applicability contract → validated knowledge item → lifecycle governance → policy proposal → simulation → approval → canary → promotion/rollback`.

Память — не корзина текстов, а версионируемая система утверждений с provenance, scope, uncertainty, lifecycle и контролируемыми правами использования. Повторяемость не равна истинности; консолидация не равна подтверждению; подтверждение знания не даёт права менять policy.

## 1. Назначение и границы

Охват: долговременная консолидация, дедупликация с сохранением lineage, противоречия, зависимые evidence, переносимость знаний, lifecycle, retrieval eligibility и управляемое изменение operational policy.

Не входит: сбор первичных данных; incident verification AL-049; recovery orchestration AL-048; runtime dispatch; автоматическое изменение весов модели; неограниченное самоизменение; удаление первичных источников; решение правовых/этических конфликтов без уполномоченного человека.

## 2. Разделение типов памяти

| Класс | Содержание | Разрешённое использование |
|---|---|---|
| EPISODIC_RECORD | Конкретное событие, диалог, эксперимент, решение | Восстановление контекста и хронологии |
| SEMANTIC_KNOWLEDGE | Проверяемые утверждения о предметной области | Reasoning в пределах scope |
| PROCEDURE | Действия с предусловиями и postconditions | Выполнение только при execution authority |
| POLICY | Нормативные ограничения и правила выбора | Поведение в пределах утверждённой версии |
| HYPOTHESIS | Неподтверждённое объяснение или прогноз | Генерация экспериментов, не авторитетные ответы |
| RAW_EVIDENCE | Первичные данные, логи, измерения, документы | Проверка claims согласно ACL и retention |

Один объект может иметь связи с несколькими классами, но не смешивает их семантику. Инцидент остаётся episodic record; выведенный claim — отдельный semantic candidate; мера — procedure candidate; обязательное правило — policy proposal.

## 3. Модель данных

Сущности: `KnowledgeCase`, `SourceArtifact`, `Claim`, `EvidenceLink`, `Transformation`, `ProvenanceNode`, `ApplicabilityContract`, `UncertaintyRecord`, `ContradictionGroup`, `KnowledgeItem`, `LifecycleEvent`, `PolicyProposal`, `ApprovalRecord`, `RolloutRecord`, `RollbackReceipt`.

Каждый объект содержит immutable ID, schema version, created_at, valid_time, recorded_at, owner, access classification, content hash (где применимо), source links и lifecycle state. Различаются valid time — период применимости утверждения — и transaction time — когда система узнала или записала его. История не переписывается при появлении новой версии.

## 4. Provenance graph и дедупликация

Граф различает происхождение, поддержку, опровержение, преобразование, обобщение, supersession и контекстную зависимость. Сходство текста только находит кандидатов на дедупликацию. Слияние требует эквивалентности субъектов, предикатов, модальности, scope, единиц, времени и условий.

Merge создаёт новую агрегирующую запись и сохраняет исходные IDs. При сомнении используется `POSSIBLE_DUPLICATE`, а не уничтожение различий. Граф выявляет циклы, dangling references и self-supporting loops.

## 5. Evidence, противоречия и уверенность

Evidence оценивается по authenticity, integrity, relevance, freshness, coverage, independence и admissibility. Несколько документов могут происходить из одного источника; зависимость фиксируется графом. Claims классифицируются как OBSERVED, DERIVED, HYPOTHESIS, DISPUTED или UNKNOWN. Majority vote не заменяет проверку независимости и полномочий.

Confidence — локальная характеристика claim в конкретном scope. Числовая оценка допустима только при калибровочной методике. Иначе используется качественная шкала с rationale. Неопределённость, пропуски, альтернативы и границы применимости сохраняются явно.

## 6. Applicability и перенос знаний

Каждый promoted item содержит Applicability Contract: domain, environment, versions, units, operating range, prerequisites, exclusions, actor class, temporal validity и invalidation triggers. Перенос в другую среду — самостоятельная гипотеза, требующая transfer evidence. Совпадение терминов не означает совпадения механизма.

## 7. Lifecycle памяти

Основной переход: `CANDIDATE → VALIDATING → VALIDATED → ACTIVE`, только после необходимых gates. Дополнительные состояния: `DISPUTED`, `QUARANTINED`, `SUPERSEDED`, `RETIRED`, `ARCHIVED`. Переходы append-only фиксируются в LifecycleEvent. Retired и superseded items исключаются из authoritative retrieval, но остаются доступны для аудита в рамках retention policy.

Retrieval учитывает scope, validity, lifecycle, confidence, contradiction status, privacy classification и authority. Система сообщает, если ответ основан на гипотезе, устаревшем знании или нерешённом конфликте.

## 8. Управляемая эволюция policy

Validated knowledge может породить PolicyProposal, но не меняет policy напрямую. Proposal включает diff, rationale, expected benefit, affected workflows, invariants, privacy/safety review, counterexamples, simulation plan, rollout guardrails и rollback plan.

Стадии: draft → impact analysis → simulation/regression → independent review → approval → canary → observation window → promote или rollback. Автор не может единолично одобрить собственное изменение. Hard constraints не обходятся approval. Simulation PASS не заменяет наблюдение в реальной среде.

## 9. Защита от деградации памяти

Learning debt включает неподтверждённые claims, просроченные reviews, неполные lineage, unresolved contradictions, transfer gaps и policy proposals без решения. Объём памяти, число embeddings и число совпадений не являются метриками качества. Метрики: provenance completeness, independent evidence coverage, contradiction visibility, stale retrieval rate, scope violation rate, rollback readiness и correction latency.

## 10. Модель полномочий и безопасности

Knowledge steward отвечает за lifecycle; domain owner — за смысл и applicability; evidence reviewer — за независимую проверку; policy owner — за предложение; approver — за разрешение; runtime operator — за rollout/rollback. Совмещение ролей допустимо только при явном разрешении policy и раскрытии риска.

Персональные данные, секреты и коммерчески чувствительные сведения наследуют классификацию источника. В общую память попадает минимально необходимое содержание. ACL проверяется при чтении, слиянии, экспорте и retrieval.

## 11. Процедура консолидации

### Шаг 01. Открыть кейс консолидации

- **Действие:** Открыть кейс консолидации
- **Вопрос:** Определить цель, домен, период и потребителей.
- **Запись:** Case ID, scope, owner, initiator, deadline, access class, idempotency key.
- **Критерий перехода:** Цель, владелец, полномочия и scope утверждены.
- **Возможная ошибка:** Неограниченный сбор без цели.
- **Восстановление:** Остановить promotion; вернуть запрос на уточнение.

### Шаг 02. Зафиксировать baseline

- **Действие:** Зафиксировать baseline
- **Вопрос:** Снять состояние памяти, индексов и policy до изменений.
- **Запись:** Snapshot IDs, versions, hashes, timestamps, backup reference.
- **Критерий перехода:** Baseline целостен и воспроизводим.
- **Возможная ошибка:** Смешение сред или неполный snapshot.
- **Восстановление:** Пометить INCOMPLETE и восстановить baseline.

### Шаг 03. Классифицировать входы

- **Действие:** Классифицировать входы
- **Вопрос:** Разделить эпизоды, факты, гипотезы, процедуры, policy и raw evidence.
- **Запись:** Primary class, secondary relations, classifier version, rationale.
- **Критерий перехода:** Каждая запись имеет однозначный primary class.
- **Возможная ошибка:** Инцидентный рассказ принят за общее правило.
- **Восстановление:** Вернуть в исходный класс и переклассифицировать.

### Шаг 04. Собрать источники

- **Действие:** Собрать источники
- **Вопрос:** Связать кандидаты с первичными источниками и родительскими записями.
- **Запись:** Source IDs, hashes, origin, capture method, owner, timestamps, ACL.
- **Критерий перехода:** Для каждого кандидата известен lineage или явно указан source gap.
- **Возможная ошибка:** Summary ошибочно объявлен первичным источником.
- **Восстановление:** Понизить статус и запросить первичный artifact.

### Шаг 05. Нормализовать данные

- **Действие:** Нормализовать данные
- **Вопрос:** Привести формат, единицы и идентификаторы к canonical schema без потери оригинала.
- **Запись:** Original reference, canonical value, mapping, units, schema/tool version.
- **Критерий перехода:** Оригинал сохранён; преобразование версионировано и обратимо либо loss declared.
- **Возможная ошибка:** Нормализация скрыла семантическое различие.
- **Восстановление:** Отменить преобразование и восстановить оригинал.

### Шаг 06. Построить provenance graph

- **Действие:** Построить provenance graph
- **Вопрос:** Связать source, claim, transformation, validation и decision.
- **Запись:** Typed nodes/edges, root IDs, temporal edges, graph version.
- **Критерий перехода:** Нет циклов самоподтверждения и dangling references.
- **Возможная ошибка:** Циклическая цепочка или потерянный источник.
- **Восстановление:** Изолировать компонент и пересобрать от trusted roots.

### Шаг 07. Найти дубликаты

- **Действие:** Найти дубликаты
- **Вопрос:** Сравнить exact keys и semantic similarity без автоматического схлопывания неоднозначных записей.
- **Запись:** Duplicate candidates, keys, similarity, scope/time/unit comparisons.
- **Критерий перехода:** Merge только при доказанной эквивалентности; иначе POSSIBLE_DUPLICATE.
- **Возможная ошибка:** Похожий текст принят за один и тот же факт.
- **Восстановление:** Разделить записи, сохранить relation и lineage.

### Шаг 08. Сохранить контекст

- **Действие:** Сохранить контекст
- **Вопрос:** Зафиксировать среду, версии, время, диапазоны, исключения и предпосылки.
- **Запись:** Applicability dimensions, valid-time, exclusions, prerequisites.
- **Критерий перехода:** Различия контекста не потеряны.
- **Возможная ошибка:** Локальный вывод обобщён глобально.
- **Восстановление:** Сузить scope и восстановить условия.

### Шаг 09. Атомизировать claims

- **Действие:** Атомизировать claims
- **Вопрос:** Выделить проверяемые утверждения из документов и эпизодов.
- **Запись:** Claim ID, subject, predicate, object, modality, scope, class, source links.
- **Критерий перехода:** Каждый claim проверяем и отделён от интерпретации.
- **Возможная ошибка:** Несколько тезисов объединены в один claim.
- **Восстановление:** Разбить и проверить каждый отдельно.

### Шаг 10. Найти противоречия

- **Действие:** Найти противоречия
- **Вопрос:** Проверить claims на несовместимость в пересекающихся scope и временных интервалах.
- **Запись:** Contradiction groups, overlap, evidence roots, severity, state.
- **Критерий перехода:** Каждый конфликт видим и зарегистрирован.
- **Возможная ошибка:** Конфликт скрыт усреднением или majority vote.
- **Восстановление:** Восстановить competing claims и передать adjudication.

### Шаг 11. Оценить evidence

- **Действие:** Оценить evidence
- **Вопрос:** Проверить authenticity, integrity, relevance, freshness, coverage и admissibility.
- **Запись:** Evidence assessment, verifier, limitations, gaps, controls.
- **Критерий перехода:** Качество источника отделено от истинности claim.
- **Возможная ошибка:** Hash/подпись трактуются как доказательство истины.
- **Восстановление:** Понизить grade; запросить независимую проверку.

### Шаг 12. Оценить зависимость источников

- **Действие:** Оценить зависимость источников
- **Вопрос:** Найти общие первоисточники, модели, измерения и цепочки копирования.
- **Запись:** Dependency graph, common roots, correlation notes, independent groups.
- **Критерий перехода:** Зависимые копии не учитываются как независимые подтверждения.
- **Возможная ошибка:** Повторы одного сообщения создают ложный консенсус.
- **Восстановление:** Пересчитать evidence по независимым корням.

### Шаг 13. Определить применимость

- **Действие:** Определить применимость
- **Вопрос:** Задать домен, версии, окружение, диапазоны, роли и срок действия.
- **Запись:** Applicability Contract, exclusions, transfer requirements, invalidation triggers.
- **Критерий перехода:** Scope достаточен для безопасного retrieval.
- **Возможная ошибка:** Использование вне исходных условий.
- **Восстановление:** Ограничить retrieval и создать transfer candidate.

### Шаг 14. Оценить confidence

- **Действие:** Оценить confidence
- **Вопрос:** Зафиксировать силу evidence, неопределённость, альтернативы и пропуски.
- **Запись:** Confidence rationale, calibration class, uncertainty bounds, alternatives.
- **Критерий перехода:** Числовая оценка имеет калибровочное основание; UNKNOWN сохраняется.
- **Возможная ошибка:** Ложная точность и усреднение зависимых данных.
- **Восстановление:** Вернуться к качественной оценке и раскрыть assumptions.

### Шаг 15. Проверить независимо

- **Действие:** Проверить независимо
- **Вопрос:** Повторить критические проверки другим reviewer или независимым способом.
- **Запись:** Protocol, environment fingerprint, controls, outputs, deviations, reviewer.
- **Критерий перехода:** Критические claims имеют независимую проверку либо ограниченный статус.
- **Возможная ошибка:** Самопроверка названа независимой.
- **Восстановление:** Установить LIMITED_VALIDATION и запретить promotion.

### Шаг 16. Провести adjudication

- **Действие:** Провести adjudication
- **Вопрос:** Разрешить спор только уполномоченным владельцем, сохранив dissent.
- **Запись:** Authority, evidence, rationale, participants, dissent, appeal path.
- **Критерий перехода:** Решение компетентно, мотивировано и версионировано.
- **Возможная ошибка:** Неуполномоченный majority vote.
- **Восстановление:** Отменить adjudication и вернуть DISPUTED.

### Шаг 17. Создать Knowledge Item

- **Действие:** Создать Knowledge Item
- **Вопрос:** Сформировать каноническую запись с источниками, scope и uncertainty.
- **Запись:** Immutable ID, version, class, lineage, scope, confidence, constraints.
- **Критерий перехода:** Item самодостаточен для интерпретации и аудита.
- **Возможная ошибка:** Сводка утратила контекст или ограничения.
- **Восстановление:** Не публиковать; дополнить schema и lineage.

### Шаг 18. Назначить lifecycle

- **Действие:** Назначить lifecycle
- **Вопрос:** Установить state, owner, review date, expiry и retrieval eligibility.
- **Запись:** Lifecycle state, transition event, owner, expiry, triggers, supersession links.
- **Критерий перехода:** Все переходы разрешены и append-only.
- **Возможная ошибка:** Нет владельца или срока пересмотра.
- **Восстановление:** Quarantine до назначения steward и review trigger.

### Шаг 19. Подготовить policy proposal

- **Действие:** Подготовить policy proposal
- **Вопрос:** Если знание требует правила, создать отдельное предложение, не меняя runtime policy.
- **Запись:** Policy diff, rationale, invariants, affected workflows, expected effects, rollback plan.
- **Критерий перехода:** Proposal отделён от active policy.
- **Возможная ошибка:** Candidate автоматически меняет поведение.
- **Восстановление:** Отклонить прямую запись и вернуть proposal-only.

### Шаг 20. Оценить влияние и симулировать

- **Действие:** Оценить влияние и симулировать
- **Вопрос:** Проверить зависимости, контрпримеры, регрессии, безопасность и privacy.
- **Запись:** Dependency closure, scenario matrix, simulation version, regression, risk report.
- **Критерий перехода:** Critical paths покрыты; adverse cases и rollback проверены.
- **Возможная ошибка:** Проверен только позитивный сценарий.
- **Восстановление:** Расширить тесты; оставить proposal DRAFT.

### Шаг 21. Одобрить и запустить canary

- **Действие:** Одобрить и запустить canary
- **Вопрос:** Проверить separation of duties и ограниченно включить новую версию.
- **Запись:** Approvals, signatures, cohort, flags, observation window, stop thresholds.
- **Критерий перехода:** Автор не единственный approver; rollout ограничен и обратим.
- **Возможная ошибка:** Simulation PASS принят за production approval.
- **Восстановление:** Остановить rollout и вернуть прежнюю версию.

### Шаг 22. Наблюдать и закрепить/откатить

- **Действие:** Наблюдать и закрепить/откатить
- **Вопрос:** Сопоставить реальные результаты с guardrails; выполнить rollback при нарушении.
- **Запись:** Metrics, incidents, guardrail outcomes, decision, rollout/rollback receipt.
- **Критерий перехода:** Promotion только после observation window и guardrail PASS.
- **Возможная ошибка:** Отсутствие жалоб принято за безопасность.
- **Восстановление:** Откатить или продлить canary; оставить policy неактивной.

### Шаг 23. Закрыть кейс

- **Действие:** Закрыть кейс
- **Вопрос:** Сверить изменения, unresolved debt, audit lineage и сроки пересмотра.
- **Запись:** Closure report, promoted/quarantined IDs, open disputes, owners, review triggers.
- **Критерий перехода:** Все изменения воспроизводимы; незакрытые вопросы видимы.
- **Возможная ошибка:** Закрытие по наличию документа, не по полноте данных.
- **Восстановление:** Переоткрыть case и назначить владельцев gaps.

## 12. Инварианты

1. Candidate не становится общей памятью только из-за частоты повторения.
2. Первичный источник и производная запись имеют разные IDs.
3. Каждый promoted item сохраняет lineage до первичных источников либо явный source gap.
4. Hash подтверждает совпадение с digest, но не истинность содержания.
5. Подпись подтверждает происхождение в пределах trust root, но не полноту.
6. Exact duplicate и semantic similarity — разные категории.
7. Автоматическое слияние не удаляет исходные записи.
8. Merge сохраняет все source IDs и transformations.
9. Различающиеся scope не объединяются без явной модели scope.
10. Временная применимость является частью смысла claim.
11. Claims отделены от evidence, opinions и recommendations.
12. Причинная гипотеза не повышается до факта без причинных evidence.
13. Один инцидент не создаёт универсальное правило.
14. Копии одного источника не являются независимыми подтверждениями.
15. Зависимые evidence не агрегируются как независимые.
16. UNKNOWN не кодируется нулём или единицей.
17. Отсутствие записи не означает отсутствие события.
18. Недоступность источника остаётся evidence gap.
19. Confidence относится к конкретному claim и scope.
20. Числовая confidence требует калибровочного основания.
21. Неразрешённые противоречия остаются видимыми при retrieval.
22. Adjudication требует установленной authority.
23. Dissent сохраняется вместе с решением.
24. Отклонённая гипотеза остаётся в audit lineage.
25. Applicability scope обязателен для promoted knowledge.
26. Перенос между средами требует transfer evidence.
27. Смена версии среды может инвалидировать применимость.
28. Нормализация сохраняет original payload.
29. Lossy transformation объявляется явно.
30. Любое преобразование имеет версию и lineage.
31. Provenance graph не подтверждает сам себя циклически.
32. Dangling provenance edges блокируют promotion.
33. Каждый Knowledge Item имеет immutable identity.
34. Новая редакция создаёт новую версию, не переписывает прошлую.
35. Lifecycle transition проверяется по разрешённому графу.
36. Candidate не доступен как authoritative knowledge.
37. Validated не означает policy-approved.
38. Policy proposal не меняет действующую policy.
39. Policy promotion требует separation of duties.
40. Автор изменения не является единственным approver.
41. Hard safety/legal constraints нельзя обходить обычным approval.
42. Simulation PASS не заменяет staged runtime observation.
43. Canary имеет заранее заданные stop thresholds.
44. Rollback указывает точную предыдущую policy version.
45. Rollback receipt сохраняется в audit trail.
46. Устаревшее знание не возвращается без expiry review.
47. Superseded item сохраняет ссылку на замену.
48. Retired item не удаляется из audit history.
49. Retention следует privacy и legal policy.
50. Retrieval учитывает scope, validity и lifecycle.
51. Конфликтующие items возвращаются как конфликт, не скрытое среднее.
52. Критический claim требует независимого review.
53. Самопроверка маркируется как self-check.
54. Неудачная проверка не превращается в PASS форматированием.
55. Тестовые данные и production evidence маркируются раздельно.
56. Симуляция не выдаётся за реальное наблюдение.
57. Feedback пользователя не становится фактом без corroboration.
58. Model-generated summary не является независимым источником.
59. Смена модели или prompt фиксируется как transformation version.
60. Privacy classification наследуется и проверяется при консолидации.
61. Секреты и персональные данные не копируются без основания.
62. Доступ к provenance ограничен least privilege.
63. Audit logs append-only в пределах retention policy.
64. Повторный запуск case идемпотентен по ID и snapshot.
65. Частичное завершение явно маркируется и возобновляется безопасно.
66. Невозможность rollback переводит rollout в повышенный risk gate.
67. Learning debt фиксирует unresolved items и владельцев.
68. Закрытие case не закрывает автоматически связанные риски.
69. Каждый promoted item имеет review owner и trigger.
70. Объём памяти не является метрикой качества знаний.

## 13. Матрица состояний и переходов

| Текущее состояние | Событие / gate | Следующее состояние | Обязательная запись |
|---|---|---|---|
| CANDIDATE | Schema + provenance valid | VALIDATING | ValidationStarted |
| VALIDATING | Evidence и scope достаточны | VALIDATED | ValidationReceipt |
| VALIDATING | Недостаточно данных | QUARANTINED | GapRecord |
| VALIDATING | Противоречие | DISPUTED | ContradictionGroup |
| VALIDATED | Retrieval approval | ACTIVE | ActivationReceipt |
| ACTIVE | Контрпример / expiry | DISPUTED или QUARANTINED | InvalidationEvent |
| ACTIVE | Доказанное supersession | SUPERSEDED | SupersessionLink |
| ACTIVE | Вывод из эксплуатации | RETIRED | RetirementRecord |
| RETIRED | Срок хранения истёк | ARCHIVED / tombstone | RetentionReceipt |

Переход без разрешённого события запрещён. Ошибочная транзакция компенсируется новым событием; историческая запись не переписывается.

## 14. Контракт retrieval

Каждый результат возвращает item ID/version; canonical claim; class; applicability; valid-time; lifecycle; provenance summary; confidence rationale; known contradictions; uncertainty; access decision; retrieval timestamp. Если ни один item не проходит scope и lifecycle gates, система возвращает отсутствие подтверждённого знания, а не ближайший неподходящий ответ.

## 15. Контракт policy rollout

Rollout manifest фиксирует target policy version, source proposal, approvals, cohort, flags, observation window, stop thresholds, monitoring queries, rollback target и responsible operator. При срабатывании stop threshold новые активации прекращаются, canary изолируется и выполняется утверждённый rollback. Нельзя расширять cohort только потому, что ошибок пока не наблюдалось.

## 16. Наблюдаемость и метрики

- Provenance completeness — active items с восстановимым lineage.
- Evidence independence coverage — critical claims с независимыми корнями.
- Contradiction visibility — конфликты, доступные retrieval и review.
- Stale retrieval rate — ответы с expired/superseded item.
- Scope violation rate — использование вне applicability contract.
- Promotion reversibility — promotions с проверенным rollback path.
- Learning debt age — возраст незакрытых gaps и disputed claims.
- Policy change failure rate — rollout, остановленные guardrails или rollback.

Метрики не агрегируются в единый score без прозрачных весов, uncertainty и анализа Goodhart effects.

## 17. Ошибки и восстановление

Критические ошибки: потеря provenance; ложный semantic merge; зависимые evidence; ошибочная adjudication; scope leakage; stale retrieval; policy drift; unauthorized promotion; privacy leakage; broken rollback. Восстановление использует quarantine, restore from immutable source, recompute, version rollback, retrieval invalidation и audit notification. Существенное исправление создаёт correction event; прошлые ответы не переписываются молча.

## 18. Критерии приёмки

1. Каждый active Knowledge Item имеет immutable identity, lineage, owner, scope и lifecycle metadata.
2. Дедупликация не уничтожает источники и не сливает claims с разным контекстом.
3. Зависимость evidence и unresolved contradictions представлены явно.
4. UNKNOWN и uncertainty сохраняются во всех преобразованиях и retrieval.
5. Lifecycle и retrieval gates детерминированы и проверяемы.
6. Policy proposal изолирован от действующей policy до approval и rollout.
7. Rollout имеет separation of duties, guardrails и проверяемый rollback target.
8. Privacy/ACL/retention проверяются на каждом переходе данных.
9. Повторное выполнение идемпотентно; частичное выполнение безопасно возобновляется.
10. Все решения и исправления образуют append-only audit lineage.

## 19. Тестовые сценарии

**Статус:** сценарии специфицированы для будущей реализации. Они не запускались; результаты исполнения не заявляются.

1. Повторная загрузка источника не создаёт второй semantic item.
2. Одинаковый текст из двух источников сохраняет обе provenance roots.
3. Копии одного сообщения считаются зависимым evidence.
4. Похожие формулировки с разными единицами не сливаются.
5. Одинаковый claim с разными valid-time остаётся раздельным.
6. Claims с разными версиями оборудования не объединяются.
7. Нормализация единиц сохраняет исходное значение и коэффициент.
8. Lossy extraction не проходит automatic promotion.
9. Удалённый первичный источник создаёт source gap.
10. Подмена содержимого при прежнем manifest обнаруживается.
11. Подпись от недоверенного trust root не проходит authenticity gate.
12. Подлинный, но нерелевантный источник не подтверждает claim.
13. Просроченный источник снижает freshness grade.
14. Отсутствие события в неполном логе не считается negative evidence.
15. Negative test без positive control не подтверждает отсутствие дефекта.
16. Два отчёта на одной модели не считаются независимыми.
17. Сводка модели сохраняет ссылки на входные документы.
18. Циклическая provenance chain блокирует promotion.
19. Dangling edge в lineage graph обнаруживается.
20. Duplicate merge сохраняет ссылки на исходные записи.
21. Ambiguous duplicate получает POSSIBLE_DUPLICATE.
22. Один инцидент не переводит claim в universal rule.
23. Один эксперимент не распространяется на непроверенный диапазон.
24. Контрпример переводит claim в DISPUTED или сужает scope.
25. Противоречащие claims одновременно доступны adjudication.
26. Majority vote не закрывает конфликт зависимых источников.
27. Отвергнутая гипотеза остаётся доступна для audit.
28. Adjudication неуполномоченного субъекта отклоняется.
29. Dissent включается в decision record.
30. Confidence без calibration basis не получает число.
31. UNKNOWN не превращается в false при сериализации.
32. Коррелированные evidence не суммируются как независимые.
33. Missingness влияет на coverage report.
34. Applicability mismatch блокирует retrieval в другом домене.
35. Transfer между версиями требует отдельного evidence record.
36. Истёкшее знание переводится в review или quarantine.
37. Supersession сохраняет predecessor и successor links.
38. Retired item исключается из active retrieval, но остаётся в audit.
39. Candidate не отображается как authoritative knowledge.
40. Validated item не меняет policy автоматически.
41. Policy proposal не меняет runtime configuration.
42. Approval автора без второго approver не проходит gate.
43. Hard constraint не отменяется обычным approval.
44. Simulation failure блокирует canary rollout.
45. Отсутствующий rollback plan блокирует rollout.
46. Canary stop threshold останавливает rollout при нарушении.
47. Rollback возвращает точную предыдущую policy version.
48. Повторный rollback request идемпотентен.
49. Rollback receipt сохраняет actor, version и timestamp.
50. Observation window не пропускается сменой статуса.
51. Отсутствие жалоб не считается достаточным evidence.
52. Негативный production signal инициирует rollback review.
53. Policy rollout не расширяется при critical incident.
54. Новая policy version ссылается на proposal и approvals.
55. Изменение prompt/tool version создаёт новую lineage.
56. Изменение schema требует migration plan.
57. Sensitive data блокируется от несанкционированной консолидации.
58. Least-privilege ограничивает чтение исходных evidence.
59. Retention expiry оставляет допустимый audit tombstone.
60. Повторный case ID и snapshot не дублирует promotions.
61. Частично завершённый case безопасно возобновляется.
62. Повреждённый baseline блокирует closeout.
63. Невозможность rollback переводит policy в blocked state.
64. Unresolved learning debt сохраняет owner и due trigger.
65. Case closeout не скрывает нерешённые claims.
66. Retrieval возвращает scope, confidence, provenance и lifecycle.

## 20. Артефакты и интерфейсы

- `KnowledgeCaseManifest` — scope, baseline, owner, policy и idempotency key.
- `KnowledgeItem` — атомарное утверждение с provenance, applicability и lifecycle.
- `ProvenanceGraph` — immutable source/derivation/validation/decision links.
- `EvidenceAssessment` — multidimensional quality и independence assessment.
- `ContradictionGroup` — competing claims, overlap и adjudication state.
- `ApplicabilityContract` — проверяемые условия использования.
- `LifecycleEvent` — append-only переход состояния.
- `PolicyProposal` — diff, rationale, tests, impact и rollback.
- `ApprovalRecord` — authority, separation-of-duties и signed decision.
- `RolloutRecord` / `RollbackReceipt` — наблюдение и точная версия отката.
- `LearningDebtRegister` — gaps, owner, due date и trigger.

## 21. Границы интеграции

AL-049 поставляет проверенные incident lessons и evidence dossier; AL-050 консолидирует их в долговременные Knowledge Items. AL-030 остаётся authoritative audit/provenance service; AL-024 — memory lineage/checkpoint service; AL-032/038 — risk/applicability gates. AL-050 не подменяет их хранилища и политики. AL-027/028/029 получают только утверждённые workflow/policy references и receipts. Consumer проверяет версию, scope и authority самостоятельно.

## 22. Ограничения и зрелость

Это L1 specification. Документ задаёт модель, gates, роли, состояния, процедуры и тестовые сценарии. Он не подтверждает наличие работающего knowledge graph, memory store, contradiction engine, policy simulator, canary controller или rollback automation. Переход к L2 требует схем, API contracts, reference implementation, migrations, deterministic fixtures и CI tests. L3 требует интеграционных испытаний с реальными источниками и доказательствами rollback.

## 23. Следующий этап — AL-AR04-051

**Тема:** Retrieval-Time Reasoning, Knowledge Conflict Mediation & Answer Provenance.

AL-051 определит, как runtime-агент выбирает из памяти подходящие claims, собирает доказательный контекст, распознаёт конфликтующие и устаревшие знания, строит ответ с provenance и uncertainty, воздерживается при недостаточности данных и передаёт новые observations в candidate queue без самовольной активации памяти или policy.

AL-051 не повторяет консолидацию и lifecycle AL-050: его ownership — query-time selection, evidence assembly, conflict-aware reasoning, abstention, answer trace и feedback routing.

## 24. Итоговый принцип

**Система должна помнить не только вывод, но и почему она вправе его использовать, где он действует, что ему противоречит, кто подтвердил его и как безопасно прекратить его использование.**


## AL-510 interface adoption — memory consolidation handoff

AL-050 remains canonical owner of evidence-grounded memory consolidation, provenance, deduplication, lifecycle and controlled policy-evolution proposal. AL-510 supplies a cross-representation change dossier identifying which already-governed knowledge items may require consolidation, separation, recontextualization or consumer refresh. AL-510 does not merge memory items, change retrieval authority, alter policy or create a second memory registry. AL-050 independently decides whether and how an accepted change is consolidated; policy changes continue through AL-050/AL-033 governance and required approvals.


## AL-510 interface adoption — discovery-to-world-model evolution

AL-050 remains canonical owner of evidence-grounded memory consolidation, provenance, deduplication, lifecycle and controlled policy-evolution proposal. AL-510 supplies a cross-representation change dossier identifying which already-governed knowledge items may require consolidation, separation, recontextualization or consumer refresh. AL-510 does not merge memory items, change retrieval authority, alter policy or create a second memory registry. AL-050 independently decides whether and how an accepted change is consolidated; policy changes continue through AL-050/AL-033 governance and required approvals.
