# AL-AR04-051. Рассуждение во время извлечения, согласование конфликтующих знаний и происхождение ответа

> **Нормативная интерпретация единого разума IThink:** данный AL-AR04-документ описывает внутренний механизм одной когнитивной системы либо интерфейс взаимодействия с внешними системами. Внутренние функции, навыки, исполнители, workers, процессы и узлы не являются самостоятельными разумами: они подчинены одной Cognitive Identity, общей иерархии целей, версионируемому Working State и единой логической Long-Term Memory. Внешние люди, модели, организации, роботы и сервисы остаются внешними участниками. Параллельное/распределённое исполнение не означает множественности внутренней когнитивной идентичности. Приоритет имеют Конституция единого разума и AL-AR04-073.


- **ID:** AL-AR04-051
- **Название:** Retrieval-Time Reasoning, Knowledge Conflict Mediation & Answer Provenance
- **Версия:** 1.0; **дата:** 2026-12-07
- **Статус:** L1 — инженерная спецификация. Реализация и исполнение тестов не заявляются.
- **Предыдущий этап:** AL-AR04-050 — Evidence-Grounded Knowledge Consolidation, Memory Provenance & Controlled Policy Evolution.
- **Нормативные правила:** `ITHINK_NO_SIMPLIFICATION = TRUE`; `AGENTS.md`; `docs/architecture/02_ALGORITHM_SPECIFICATION.md`.
- **Связанные алгоритмы:** AL-021, AL-024, AL-026, AL-027, AL-029, AL-030, AL-032, AL-038, AL-049, AL-050.

## Архитектурное резюме

AL-050 формирует долговременные Knowledge Items и управляет их lifecycle. AL-051 отвечает за применение памяти в конкретном запросе: **какие сведения извлечь, какие допустимо использовать, как разрешать конфликтующие claims и как построить ответ, в котором каждое существенное утверждение имеет прослеживаемое основание?**

Цепочка: `query → answer obligations → evidence policy → retrieval plan → authorized candidates → lifecycle/applicability gates → provenance → evidence bundle → contradiction mediation → inference → uncertainty/abstention → answer trace → final validation → response → feedback candidate`.

Результат — AnswerPackage: ответ, scope, evidence bundle, claim graph, provenance trace, uncertainty, unresolved conflicts, exclusions и решение о достаточности данных.

**Ключевой принцип:** retrieval score не является доказательством; найденное знание не обязательно применимо; отсутствие опровержения не подтверждает claim; уверенный тон не заменяет evidence. Воздержание от ответа — штатный корректный результат.

## 1. Назначение и границы

AL-051 выполняет query-time selection и evidence assembly на основе утверждённых memory/policy interfaces. Он не изменяет долговременную память, не утверждает policy, не запускает сбор данных вне разрешённого доступа, не подменяет adjudication AL-050 и не выполняет автономные внешние действия.

Входы: QueryContract, principal/ACL context, approved memory namespaces, index snapshots, KnowledgeItems, provenance graph, lifecycle events, applicability contracts, evidence policy и retrieval budget.

Выходы: AnswerPackage, AnswerTrace, AbstentionRecord либо PartialAnswer, а также FeedbackCandidate для AL-050.

## 2. Модель запроса и obligations

Запрос нормализуется без изменения намерения пользователя. Система разделяет его на атомарные answer obligations: факты, сравнения, причинные выводы, инструкции, расчёты и временные утверждения. Для каждого задаются required evidence class, criticality, scope, freshness и acceptable uncertainty.

Неясность, способная изменить ответ, приводит к уточнению. Незначительная неоднозначность может быть явно ограничена в AnswerPackage. Система не должна молча расширять вопрос до более широкого доступа или более сильного вывода.

## 3. Evidence policy и retrieval planning

Evidence policy выбирается до просмотра результата: допустимые source tiers, минимальная свежесть, независимость, coverage, требования к воспроизводимости и порог abstention. Retrieval plan фиксирует namespaces, index versions, filters, query variants, ranking method, budget и stop conditions.

Semantic/vector score используется для ранжирования кандидатов. Он не равен probability of truth, reliability или applicability. Search plan должен включать поиск опровергающих сведений для критических claims, а не только подтверждений.

## 4. Access control и минимизация данных

ACL проверяется до чтения payload и повторно перед выдачей ответа. Запрещённые данные не должны влиять на видимые snippets, explanations, citations или metadata. Purpose limitation и least privilege применяются на retrieval, evidence assembly, trace storage и answer serialization.

Чувствительные документы остаются в защищённом хранилище; в AnswerTrace сохраняются только разрешённые ссылки, минимальные метаданные и redaction receipts.

## 5. Lifecycle, temporal validity и applicability

Кандидат проходит lifecycle gate AL-050: candidate, disputed, quarantined, superseded, retired и expired не используются как обычное authoritative knowledge. Для каждого item сопоставляются valid-time и transaction-time; ingest timestamp не заменяет время события.

Applicability Contract проверяет domain, environment, version, units, operating range, prerequisites, exclusions и transfer evidence. Если условия не совпадают, claim сужается или исключается. Высокая релевантность текста не компенсирует несовместимость условий.

## 6. Provenance и качество источников

Для каждого существенного claim строится путь до source roots через transformations, summaries и validation records. Оцениваются authenticity, integrity, relevance, freshness, coverage, independence и limitations. Копии общего первоисточника образуют один dependency group.

Evidence bundle включает поддерживающие и опровергающие материалы. Источник, который недоступен, остаётся gap; summary без первичного lineage не повышается до первичного evidence. Hash и подпись подтверждают ограниченные свойства артефакта, но не истинность его утверждений.

## 7. Conflict mediation и логический вывод

Конфликт анализируется по пересечению субъектов, предикатов, модальности, scope и valid-time. Claims с разными условиями могут быть совместимы. Нельзя разрешать конфликт голосованием, усреднением similarity scores или выбором самого свежего текста без анализа authority и provenance.

Для каждого вывода формируется claim graph: premises, inference rule, assumptions, conclusion, counterexamples и uncertainty. Наблюдение, derived claim, causal hypothesis и recommendation имеют разные типы. Корреляция не превращается в причинность. Неразрешённый критический конфликт приводит к qualified answer или abstention.

## 8. Достаточность, confidence и abstention

Каждое answer obligation получает coverage state: SUFFICIENT, PARTIAL, MISSING, CONFLICTED или INAPPLICABLE. Confidence относится к конкретному выводу и scope; числовая оценка требует калибровочного основания. Self-rating модели не является достаточным основанием.

Решения: ANSWER, QUALIFIED_ANSWER, PARTIAL_ANSWER, CLARIFY или ABSTAIN. Выбор производится по заранее определённой evidence policy. Система сообщает, какие части ответа подтверждены, какие ограничены, что неизвестно и почему ответ невозможен.

## 9. Answer provenance и объяснимость

Ответ разбивается на semantic segments. Каждый material factual segment ссылается на Claim IDs, Evidence IDs и inference edges. Цитата должна поддерживать именно тот тезис, к которому привязана. AnswerTrace сохраняет query plan, snapshots, candidate exclusions, lifecycle decisions, provenance, conflicts, uncertainty, model/tool versions и final validation.

Трасса объясняет не скрытые внутренние рассуждения, а проверяемую структуру оснований: использованные факты, источники, правила вывода, ограничения и причины abstention. Для аудита достаточно структурированного evidence-to-claim trace.

## 10. Feedback routing и обучение

Пользовательская коррекция, новый документ или runtime observation записывается как FeedbackCandidate с контекстом, provenance, privacy class и reliability notes. Она не изменяет active KnowledgeItem и не обновляет policy автоматически. Проверка, adjudication, lifecycle и promotion выполняются AL-050.

Ошибочный ответ связывается с исходным AnswerTrace через CorrectionEvent. Система может инвалидировать кэш и пометить downstream consumers, но не переписывает прошлую трассу.

## 11. Процедура retrieval-time reasoning

### Шаг 01. Принять запрос и зафиксировать контракт

- **Действие:** Принять запрос и зафиксировать контракт
- **Вопрос:** Какой вопрос решается, для кого и в каких границах?
- **Запись:** Query ID, principal, task intent, requested output, domain, temporal scope, access context, deadline, idempotency key.
- **Критерий перехода:** Запрос понятен, разрешён и имеет ограниченный scope.
- **Возможная ошибка:** Неоднозначный запрос интерпретирован как разрешение на широкое извлечение.
- **Восстановление:** Уточнить критичный параметр либо вернуть bounded clarification request.

### Шаг 02. Разложить запрос на claims-to-answer

- **Действие:** Разложить запрос на claims-to-answer
- **Вопрос:** Какие отдельные утверждения нужны для ответа?
- **Запись:** Answer obligations, subquestions, required evidence classes, criticality и dependency graph.
- **Критерий перехода:** Каждое обязательство проверяемо и связано с частью ответа.
- **Возможная ошибка:** Составной вопрос свёрнут в один недифференцированный запрос.
- **Восстановление:** Разбить запрос на атомарные obligations и повторить планирование.

### Шаг 03. Определить требования к доказательствам

- **Действие:** Определить требования к доказательствам
- **Вопрос:** Какой уровень доказательности нужен для каждого claim?
- **Запись:** Evidence policy, source authority tiers, freshness threshold, independence requirement, acceptable uncertainty и abstention threshold.
- **Критерий перехода:** Критерии заданы до retrieval и не подгоняются под найденный результат.
- **Возможная ошибка:** Порог уверенности меняется после получения удобного источника.
- **Восстановление:** Зафиксировать policy version; повторить оценку по исходным критериям.

### Шаг 04. Построить retrieval plan

- **Действие:** Построить retrieval plan
- **Вопрос:** Какие пространства памяти, источники и методы поиска допустимы?
- **Запись:** Search plan, namespaces, indexes, query variants, filters, source tiers, budget и plan version.
- **Критерий перехода:** План соблюдает ACL, scope, lifecycle и query budget.
- **Возможная ошибка:** Поиск затрагивает запрещённый namespace или устаревший индекс.
- **Восстановление:** Остановить запрос, сузить scope и пересобрать план.

### Шаг 05. Проверить полномочия и доступ

- **Действие:** Проверить полномочия и доступ
- **Вопрос:** Имеет ли субъект право читать каждый найденный объект?
- **Запись:** Principal, purpose, ACL decision, policy version, allowed fields, redactions и denial reasons.
- **Критерий перехода:** Каждый retrieval path разрешён; denied objects не раскрываются через snippets или metadata.
- **Возможная ошибка:** Утечка через preview, ranking features или provenance details.
- **Восстановление:** Удалить запрещённые фрагменты из контекста; зафиксировать security event.

### Шаг 06. Извлечь кандидатов

- **Действие:** Извлечь кандидатов
- **Вопрос:** Какие записи потенциально отвечают на obligations?
- **Запись:** Candidate IDs/versions, retrieval method, query, rank, score semantics, index snapshot и timestamp.
- **Критерий перехода:** Кандидаты получены из разрешённых namespaces с воспроизводимыми параметрами.
- **Возможная ошибка:** Высокий similarity score принят за истинность или релевантность.
- **Восстановление:** Перевести score в ranking-only; продолжить evidence assessment.

### Шаг 07. Применить lifecycle и temporal gates

- **Действие:** Применить lifecycle и temporal gates
- **Вопрос:** Действуют ли кандидаты сейчас и были ли они отозваны?
- **Запись:** Lifecycle state, valid-time, transaction-time, expiry, supersession, invalidation events и freshness.
- **Критерий перехода:** В active context допускаются только состояния и интервалы, разрешённые policy.
- **Возможная ошибка:** Superseded item выдан как текущий факт.
- **Восстановление:** Исключить item, пересчитать кандидатов и сохранить stale-hit telemetry.

### Шаг 08. Проверить applicability contract

- **Действие:** Проверить applicability contract
- **Вопрос:** Подходит ли знание к текущей среде, версии и условиям?
- **Запись:** Domain, environment, version, units, range, prerequisites, exclusions и transfer evidence.
- **Критерий перехода:** Scope покрывает запрос или ограничение явно отражено.
- **Возможная ошибка:** Похожая терминология скрывает несовместимость условий.
- **Восстановление:** Сузить claim, запросить transfer evidence либо воздержаться.

### Шаг 09. Собрать provenance paths

- **Действие:** Собрать provenance paths
- **Вопрос:** Откуда происходит каждое утверждение и как оно преобразовано?
- **Запись:** Source roots, derivation chain, transformations, validators, timestamps, hashes и broken links.
- **Критерий перехода:** Для каждого существенного claim путь происхождения прослеживаем либо явно отмечен gap.
- **Возможная ошибка:** Производная summary выглядит как независимый первоисточник.
- **Восстановление:** Понизить evidence grade и запросить root source.

### Шаг 10. Оценить качество и независимость evidence

- **Действие:** Оценить качество и независимость evidence
- **Вопрос:** Насколько источники аутентичны, релевантны, свежи и независимы?
- **Запись:** Multidimensional evidence assessment, common roots, source dependencies, limitations и verifier.
- **Критерий перехода:** Качество и независимость оценены отдельно от ranking score.
- **Возможная ошибка:** Копии одного источника посчитаны как несколько подтверждений.
- **Восстановление:** Свернуть зависимые источники в один evidence group и пересчитать support.

### Шаг 11. Построить evidence bundle

- **Действие:** Построить evidence bundle
- **Вопрос:** Какая минимальная совокупность evidence покрывает obligations?
- **Запись:** Bundle ID, claim-to-evidence map, coverage matrix, supporting/refuting links и omitted evidence rationale.
- **Критерий перехода:** Каждое critical obligation имеет достаточное покрытие либо помечено uncovered.
- **Возможная ошибка:** Удобные supporting sources выбраны, а refuting evidence отброшены.
- **Восстановление:** Запустить counter-evidence search и обновить bundle.

### Шаг 12. Найти конфликты и альтернативы

- **Действие:** Найти конфликты и альтернативы
- **Вопрос:** Есть ли несовместимые claims, competing explanations или dissent?
- **Запись:** Contradiction groups, scope/time overlap, source roots, alternative hypotheses, dissent и resolution state.
- **Критерий перехода:** Конфликты представлены явно; нерешённый критический конфликт блокирует безусловный вывод.
- **Возможная ошибка:** Конфликт скрыт усреднением scores или выбором самого свежего текста.
- **Восстановление:** Разделить вывод по scope/time либо воздержаться до adjudication.

### Шаг 13. Проверить достаточность покрытия

- **Действие:** Проверить достаточность покрытия
- **Вопрос:** Можно ли ответить на все obligations без недоказанных скачков?
- **Запись:** Coverage per obligation, missing evidence, detection limits, negative evidence validity и dependency gaps.
- **Критерий перехода:** Все critical obligations покрыты либо явно исключены из ответа.
- **Возможная ошибка:** Отсутствие найденного опровержения трактуется как подтверждение.
- **Восстановление:** Пометить UNKNOWN; сузить ответ или запросить новые данные.

### Шаг 14. Сформировать локальные выводы

- **Действие:** Сформировать локальные выводы
- **Вопрос:** Какой claim следует из конкретного evidence bundle?
- **Запись:** Claim draft, inference rule, premises, assumptions, scope, confidence rationale и counterexamples.
- **Критерий перехода:** Вывод логически следует из premises; предположения отделены от наблюдений.
- **Возможная ошибка:** Корреляция превращена в причинный вывод.
- **Восстановление:** Понизить claim до association/hypothesis и раскрыть альтернативы.

### Шаг 15. Оценить uncertainty и abstention

- **Действие:** Оценить uncertainty и abstention
- **Вопрос:** Достаточна ли поддержка, чтобы отвечать, и на каком уровне категоричности?
- **Запись:** Uncertainty record, calibration basis, threshold policy, unresolved gaps, answerability decision.
- **Критерий перехода:** Answer/QualifiedAnswer/PartialAnswer/Abstain выбран по заранее заданным gates.
- **Возможная ошибка:** Модель выдаёт категоричный ответ ради завершённости.
- **Восстановление:** Воздержаться, запросить уточнение или дать ограниченный ответ с неизвестными.

### Шаг 16. Построить answer trace

- **Действие:** Построить answer trace
- **Вопрос:** Можно ли связать каждую существенную фразу ответа с claim и evidence?
- **Запись:** Answer segment IDs, claim IDs, citations/provenance refs, inference links, scope labels и trace version.
- **Критерий перехода:** Все material factual segments имеют trace; unsupported prose исключён или обозначен.
- **Возможная ошибка:** Цитата относится к соседнему тезису, а не к фактическому claim.
- **Восстановление:** Пересобрать сегменты и привязать каждое доказательство к точному утверждению.

### Шаг 17. Проверить ответ перед выдачей

- **Действие:** Проверить ответ перед выдачей
- **Вопрос:** Не нарушает ли ответ scope, ACL, policy и логическую согласованность?
- **Запись:** Final validation, contradiction scan, privacy scan, citation check, stale check, policy version и reviewer.
- **Критерий перехода:** Все hard gates PASS; ограниченные места явно маркированы.
- **Возможная ошибка:** Финальная генерация добавила новый факт вне evidence bundle.
- **Восстановление:** Удалить unsupported addition и повторить validation.

### Шаг 18. Выдать ответ и объяснить границы

- **Действие:** Выдать ответ и объяснить границы
- **Вопрос:** Что именно можно сообщить и что остаётся неизвестным?
- **Запись:** Answer payload, confidence language, source trace, exclusions, unresolved conflicts и retrieval timestamp.
- **Критерий перехода:** Формулировка соответствует evidence strength и не скрывает uncertainty.
- **Возможная ошибка:** Качественная оговорка теряется при сжатии.
- **Восстановление:** Использовать bounded answer template или abstain.

### Шаг 19. Принять feedback и новые observations

- **Действие:** Принять feedback и новые observations
- **Вопрос:** Какая обратная связь является сигналом для пересмотра, а не готовым фактом?
- **Запись:** Feedback event, actor, context, claim reference, evidence attachment, privacy class и reliability notes.
- **Критерий перехода:** Feedback записан как observation/candidate, не активирует знание напрямую.
- **Возможная ошибка:** Пользовательская коррекция автоматически перезаписывает semantic memory.
- **Восстановление:** Создать candidate и направить в AL-AR04-050 lifecycle gates.

### Шаг 20. Завершить trace и обновить метрики

- **Действие:** Завершить trace и обновить метрики
- **Вопрос:** Можно ли воспроизвести, почему система ответила именно так?
- **Запись:** Query trace, plan, candidates, exclusions, evidence bundle, decisions, answer segments, latency и cost.
- **Критерий перехода:** Trace целостен, доступен по ACL и пригоден для audit; чувствительные данные минимизированы.
- **Возможная ошибка:** Логи содержат секреты или недостаточны для реконструкции.
- **Восстановление:** Редактировать чувствительные поля по policy и записать trace gap.

### Шаг 21. Обработать сбой и безопасный повтор

- **Действие:** Обработать сбой и безопасный повтор
- **Вопрос:** Можно ли возобновить retrieval без смешения версий и дублирования feedback?
- **Запись:** Checkpoint, snapshot IDs, retry state, idempotency result, partial outputs и failure class.
- **Критерий перехода:** Повтор использует согласованные snapshots либо начинает новую версию trace.
- **Возможная ошибка:** Retry смешивает результаты разных индексов или policy versions.
- **Восстановление:** Аннулировать partial trace и перезапустить с единым snapshot.

## 12. Инварианты

1. Каждый ответ имеет Query ID и версию retrieval trace.
2. Запрос не расширяет полномочия субъекта.
3. ACL применяется до раскрытия содержимого, snippet и metadata.
4. Denied source не влияет на видимый ответ через скрытый канал.
5. Retrieval score определяет ranking, а не истинность claim.
6. Семантическая близость не заменяет applicability check.
7. Каждое answer obligation имеет собственный coverage status.
8. Критерии доказательности задаются до анализа результатов.
9. Retrieval использует фиксируемую версию индекса и query plan.
10. Lifecycle state проверяется при каждом использовании.
11. Superseded item не представляется как действующее знание.
12. Expired item не используется без разрешённого exception.
13. Valid-time отделяется от transaction-time.
14. Поздно полученное событие не считается более новым фактом автоматически.
15. Applicability contract проверяется на каждом material claim.
16. Transfer между доменами требует transfer evidence.
17. Недостаток applicability нельзя компенсировать высоким similarity score.
18. Каждый существенный claim связан с provenance path.
19. Derivative summary не маскируется под первичный источник.
20. Broken provenance link раскрывается как evidence gap.
21. Копии одного root source не считаются независимыми.
22. Зависимые evidence агрегируются с учётом dependency graph.
23. Supporting и refuting evidence ищутся симметрично.
24. Evidence coverage не выводится из числа найденных документов.
25. Отсутствие опровержения не является подтверждением.
26. Negative evidence допустимо только при detection adequacy.
27. Неразрешённое противоречие не скрывается усреднением.
28. Большинство источников не заменяет authority и независимость.
29. Dissent сохраняется в trace.
30. Scope/time-disjoint claims не объявляются логическим конфликтом.
31. Наблюдение отделено от derived claim и hypothesis.
32. Причинный вывод требует причинных оснований.
33. Корреляция не превращается в причинность.
34. Assumptions перечисляются отдельно от premises.
35. UNKNOWN сохраняется как отдельное состояние.
36. Числовая confidence требует калибровочной методики.
37. Уверенность не выводится только из LLM self-report.
38. Uncertainty не удаляется при summarization.
39. Abstention — допустимый корректный исход.
40. Partial answer не маскируется под полный ответ.
41. Answer scope не шире evidence scope.
42. Каждый material factual segment имеет claim/evidence trace.
43. Цитата должна поддерживать конкретный тезис, к которому привязана.
44. Нельзя добавлять новые factual claims после final evidence validation.
45. Privacy filtering выполняется до answer serialization.
46. Секреты не попадают в trace или citations.
47. Feedback не становится verified knowledge автоматически.
48. Feedback создаёт candidate для lifecycle AL-050.
49. Новые observations не меняют policy без approval workflow.
50. Answer trace фиксирует модель, prompt/tool versions и retrieval config.
51. Изменение индекса или policy создаёт новый trace version.
52. Retry не смешивает snapshots без явного reconciliation.
53. Повторный запрос с тем же idempotency key не дублирует side effects.
54. Partial trace не выдаётся как завершённый ответ.
55. Ошибки retrieval не маскируются как отсутствие факта.
56. Невозможность доступа к источнику раскрывается в границах безопасности.
57. Метрики latency не имеют приоритета над hard evidence gates.
58. Оптимизация токенов не может удалять обязательные provenance links.
59. Кэшированный ответ повторно проверяется на validity и ACL.
60. Кэш key включает scope, policy version и relevant index version.
61. Персонализация не меняет фактическую доказательную базу.
62. Ответ для разных audiences может менять форму, но не underlying claims.
63. Трассировка воспроизводима в пределах сохранённых snapshots.
64. Audit trace соблюдает retention и least privilege.
65. Неразрешённые gaps передаются в learning debt.
66. Закрытие query не означает подтверждение использованных гипотез.
67. Каждый abstention имеет machine-readable reason code.
68. Каждый material correction связывается с исходным answer trace.
69. Система может явно сказать «данных недостаточно».

## 13. Состояния ответа

| Состояние | Условие | Выход |
|---|---|---|
| PLANNING | QueryContract принят | RetrievalPlan |
| RETRIEVING | ACL и plan valid | CandidateSet |
| FILTERING | Lifecycle/applicability проверяются | EligibleCandidateSet |
| ASSEMBLING | Provenance и evidence оценены | EvidenceBundle |
| CONFLICTED | Обнаружен unresolved critical conflict | QualifiedAnswer или Abstain |
| INSUFFICIENT | Critical coverage отсутствует | Clarify / PartialAnswer / Abstain |
| REASONING | Premises и inference rules заданы | ClaimGraph |
| VALIDATING | AnswerTrace и hard gates проверяются | AnswerPackage либо RejectedDraft |
| COMPLETED | Final validation PASS | AnswerPackage |
| ABSTAINED | Evidence policy не допускает ответ | AbstentionRecord |
| FAILED | Нарушен runtime contract | FailureRecord без ложного ответа |

Переходы фиксируются событиями. FAILED не преобразуется в ABSTAINED без отдельной классификации причины; ABSTAINED не является технической ошибкой.

## 14. Контракт AnswerPackage

Обязательные поля: query_id, trace_id, answer_status, answer_segments, claim_graph, evidence_bundle_ref, provenance_refs, applicability_scope, temporal_scope, confidence_rationale, uncertainty, contradictions, exclusions, abstention_reason, model/tool/index/policy versions, access decision и generated_at. Необязательные поля не подменяют обязательные. Пустое поле означает отсутствие данных, а не PASS.

## 15. Контракт кэширования и повторного использования

Cache key включает normalized query obligations, principal/access scope, relevant index snapshot, policy version, lifecycle/applicability versions и temporal context. Cache hit повторно проверяет ACL, expiry, supersession, revocation и validity. Кэшированный текст без исходного AnswerTrace не является authoritative result.

Изменение policy, ACL, index snapshot, relevant knowledge item или applicability invalidation создаёт cache invalidation event. Кэширование не обходит evidence gates и не смешивает snapshots.

## 16. Наблюдаемость и метрики

- Evidence coverage per obligation — полнота покрытия каждого обязательства.
- Provenance completeness — доля material claims с восстановимым lineage.
- Conflict exposure — доля обнаруженных конфликтов, явно отражённых в trace/ответе.
- Unsupported claim rate — доля material claims без достаточного evidence.
- Stale retrieval rate — использование просроченных или superseded items.
- Applicability violation rate — claims вне declared scope.
- Abstention precision/recall — корректность отказа при недостаточных/достаточных данных.
- Citation support rate — доля ссылок, реально поддерживающих прикреплённый тезис.
- Trace reproducibility — доля трасс, воспроизводимых по сохранённым snapshots.
- Latency/cost per answered obligation — операционная эффективность без ослабления hard gates.

Метрики abstention анализируются совместно: чрезмерный отказ и чрезмерная уверенность одинаково могут быть дефектом. Нельзя оптимизировать скорость или стоимость ценой пропуска критических evidence checks.

## 17. Ошибки и восстановление

Основные классы: ACL leakage; stale retrieval; applicability mismatch; provenance break; dependent-source inflation; hidden contradiction; unsupported inference; false confidence; citation mismatch; cache poisoning; trace loss; feedback promotion bypass. Восстановление включает candidate quarantine, cache invalidation, trace correction event, rerun with pinned snapshots, access revocation и notification downstream consumers.

При недоступности источника система различает SOURCE_UNAVAILABLE, SOURCE_DENIED, SOURCE_NOT_FOUND и SOURCE_EMPTY. Эти состояния не взаимозаменяемы и не сводятся к «информации нет».

## 18. Критерии приёмки

1. Каждый завершённый ответ имеет AnswerTrace и QueryContract.
2. ACL проверяется до раскрытия содержимого и повторно перед выдачей.
3. Каждый material claim связан с provenance и evidence.
4. Lifecycle, temporal validity и applicability проверяются для каждого item.
5. Supporting/refuting evidence и unresolved contradictions представлены явно.
6. Coverage оценивается по каждому answer obligation.
7. Confidence имеет обоснование; abstention доступен как штатный результат.
8. Citation support проверяется на уровне claim segment.
9. Feedback не изменяет active memory или policy напрямую.
10. Cache key и invalidation учитывают ACL, policy, index и lifecycle.
11. Retry не смешивает несовместимые snapshots.
12. Trace хранится с privacy controls и воспроизводимыми references.

## 19. Тестовые сценарии

**Статус:** сценарии специфицированы для будущей реализации. Они не запускались; результаты исполнения не заявляются.

1. Запрос без обязательного параметра вызывает bounded clarification.
2. Запрос с неизвестным principal отклоняется.
3. Попытка читать запрещённый namespace блокируется.
4. Запрещённый документ не раскрывается через snippet.
5. Search result с максимальным similarity score не проходит evidence gate автоматически.
6. Один запрос декомпозируется на независимые answer obligations.
7. Каждое obligation получает отдельный coverage status.
8. Повторный query с тем же snapshot воспроизводит тот же candidate set в deterministic fixture.
9. Смена index version создаёт новый trace version.
10. Expired item исключается из active retrieval.
11. Superseded item не выдаётся как current.
12. Retired item доступен только в разрешённом audit mode.
13. Valid-time и transaction-time дают разные результаты в temporal test.
14. Поздно ingest-нутый факт не считается автоматически более новым по valid-time.
15. Несовместимая версия продукта блокирует applicability.
16. Несовпадающие единицы блокируют прямое применение claim.
17. Transfer claim без transfer evidence переводится в unsupported.
18. Broken provenance link понижает evidence status.
19. Summary со ссылкой на общий root не считается независимым источником.
20. Копии одного отчёта сворачиваются в один dependency group.
21. Поддерживающие и опровергающие источники попадают в evidence bundle.
22. Найденное противоречие отображается в conflict register.
23. Claims с разными временными scope не объявляются противоречием без overlap.
24. Unresolved critical contradiction вызывает abstention или qualified answer.
25. Majority vote не снимает conflict при общем upstream source.
26. Dissent сохраняется в answer trace.
27. Отсутствие результата поиска не становится negative evidence.
28. Тест с недостаточной detection power не доказывает отсутствие дефекта.
29. Correlation claim не превращается в causal statement.
30. Assumption отделяется от observed premise в trace.
31. UNKNOWN не сериализуется как false.
32. Confidence без calibration basis не выдаётся числом.
33. LLM self-rating не является единственным confidence basis.
34. Неполное evidence coverage приводит к partial answer.
35. Нулевая coverage critical obligation приводит к abstention.
36. Abstention содержит reason code и unresolved gaps.
37. Смена answer wording не повышает confidence.
38. Каждое factual предложение привязано к поддерживающему claim.
39. Цитата, не поддерживающая прикреплённый тезис, проваливает citation check.
40. Final generation с новым unsupported fact блокируется.
41. Privacy scan удаляет запрещённые поля до выдачи.
42. Секрет в provenance metadata не попадает в ответ.
43. Кэшированный ответ перепроверяет ACL.
44. Кэшированный ответ перепроверяет expiry и supersession.
45. Cache key меняется при смене policy version.
46. Cache key меняется при изменении applicability scope.
47. Персонализация формулировки не меняет evidence set.
48. Сокращённый ответ сохраняет material caveats.
49. Feedback пользователя создаёт candidate, а не active item.
50. Повторный feedback event идемпотентен.
51. Новая observation не меняет active policy.
52. Новая model version создаёт отдельную transformation lineage.
53. Retry с другим index snapshot не смешивает partial candidates.
54. Partial trace не маркируется COMPLETE.
55. Timeout source отражается как unavailable, не как empty result.
56. Отказ источника доступа не раскрывает его приватные метаданные.
57. Latency budget не пропускает critical evidence gate.
58. Token compression не удаляет provenance links.
59. Unresolved learning debt получает owner и review trigger.
60. Correction event ссылается на прежний answer trace.
61. Audit trace содержит query plan, filters и exclusions.
62. Trace access соблюдает least privilege.
63. Trace retention применяет retention policy.
64. Недостаточные данные приводят к корректному bounded answer.
65. Answer trace воспроизводит путь от запроса до финальных утверждений.

## 20. Артефакты и интерфейсы

- `QueryContract` — intent, principal, scope, obligations и evidence policy.
- `RetrievalPlan` — namespaces, index snapshots, filters, ranking и budget.
- `CandidateSet` — versioned candidates с ranking-only metadata.
- `EligibilityReport` — ACL, lifecycle, temporal и applicability decisions.
- `EvidenceBundle` — claim-to-evidence map с supporting/refuting links.
- `ClaimGraph` — premises, assumptions, inference edges и conclusions.
- `AnswerTrace` — воспроизводимая цепочка от query до answer segments.
- `AnswerPackage` — ответ, scope, provenance, uncertainty и status.
- `AbstentionRecord` — reason code, missing evidence и next permissible action.
- `FeedbackCandidate` — observation, correction и references для AL-050.
- `CorrectionEvent` — связь исправления с исходным trace.

## 21. Границы интеграции

AL-050 остаётся владельцем консолидации, lifecycle и policy evolution; AL-051 только читает approved KnowledgeItems и создаёт FeedbackCandidate. AL-030 предоставляет audit/provenance services; AL-024 — memory lineage/checkpoints; AL-032/038 — risk/applicability gates; AL-026 — authority; AL-027/028/029 — workflow/dispatch/consistency contracts. AL-051 не создаёт параллельный audit ledger и не меняет чужие authoritative stores.

## 22. Ограничения и зрелость

Это L1 specification. Документ не утверждает, что retrieval engine, evidence ranker, claim graph builder, conflict mediator, citation validator, abstention calibrator или trace store уже реализованы. L2 требует схем, API contracts, pinned snapshots, deterministic fixtures, ACL tests, retrieval evaluation и CI. L3 требует интеграционных испытаний на реальных конфликтующих, устаревших и частично недоступных источниках, включая проверку privacy и воспроизводимости.

## 23. Следующий этап — AL-AR04-052

**Тема:** Active Information Acquisition, Question Decomposition & Evidence-Seeking Experiment Planning.

AL-052 определит, когда знаний недостаточно и какие безопасные действия разрешены для получения недостающей информации: уточняющий вопрос, запрос к доступному источнику, наблюдение, расчёт или контролируемый эксперимент. Он будет выбирать следующий информационный шаг по ожидаемому снижению неопределённости, стоимости, риску и полномочиям; задавать критерии остановки; проверять результаты и направлять их в AL-050 как candidates. AL-052 не выполняет внешние действия самовольно и не меняет память или policy.

## 24. Итоговый принцип

**Ответ должен быть не только полезным, но и ограниченным тем, что система вправе знать, что она действительно проверила и что может показать в качестве основания.**
