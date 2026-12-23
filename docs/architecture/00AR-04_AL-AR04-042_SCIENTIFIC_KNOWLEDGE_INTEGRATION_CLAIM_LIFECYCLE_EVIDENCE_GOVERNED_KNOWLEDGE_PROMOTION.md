# AL-AR04-042. Интеграция научных знаний, управление жизненным циклом утверждений и продвижение знаний под контролем доказательств

> **Нормативная интерпретация единого разума IThink:** данный AL-AR04-документ описывает внутренний механизм одной когнитивной системы либо интерфейс взаимодействия с внешними системами. Внутренние функции, навыки, исполнители, workers, процессы и узлы не являются самостоятельными разумами: они подчинены одной Cognitive Identity, общей иерархии целей, версионируемому Working State и единой логической Long-Term Memory. Внешние люди, модели, организации, роботы и сервисы остаются внешними участниками. Параллельное/распределённое исполнение не означает множественности внутренней когнитивной идентичности. Приоритет имеют Конституция единого разума и AL-AR04-073.


- **ID:** AL-AR04-042
- **Название:** Scientific Knowledge Integration, Claim Lifecycle Management & Evidence-Governed Knowledge Promotion.
- **Русское название:** Интеграция научных знаний, управление жизненным циклом утверждений и продвижение знаний под контролем доказательств.
- **Версия:** 1.0.
- **Дата:** 2026-12-07.
- **Статус:** L1 — инженерная спецификация. Реализация, эксплуатационная эффективность и независимая эмпирическая валидация не заявляются.
- **Область:** IThink, Rita, MIR, MIR 4D, инженерные исследования, цифровые двойники, локальные и распределённые когнитивные исполнители.
- **Авторство и вклад:** архитектурная спецификация проекта IThink; формализация и документирование выполнены ИИ-ассистентом в диалоге с владельцем проекта. Реализация разработчиками не подразумевается.
- **Нормативные документы:** AGENTS.md; ITHINK_NO_SIMPLIFICATION = TRUE; docs/architecture/02_ALGORITHM_SPECIFICATION.md.
- **Связанные алгоритмы:** AL-014, AL-015, AL-016, AL-030, AL-031, AL-034, AL-036, AL-037, AL-038, AL-039, AL-040, AL-041.
- **Основная функция:** управлять идентичностью, состояниями, версиями, зависимостями, разрешениями и историей научных/инженерных утверждений, обеспечивая доказательно-ограниченное продвижение в реестр повторно используемых знаний.

---

## 1. Назначение

AL-AR04-042 задаёт управляющий контур жизненного цикла научных и инженерных утверждений (Claim Lifecycle) и контролируемого перехода от результатов отдельных оценок к повторно используемым объектам знания. Он принимает уже интерпретированные и оценённые материалы AL-041, синтезированные межисследовательские пакеты AL-037 и иные допустимые источники; проверяет идентичность утверждения, его область, происхождение, статус, зависимости, актуальность и разрешённость использования; затем выбирает допустимый переход состояния и формирует версионируемый Knowledge Artifact либо отказ/ограничение/запрос пересмотра.

Цель — не объявить утверждение истинным, а обеспечить управляемый и обратимый путь его включения в рабочую систему знаний. «Продвижение» означает изменение статуса допуска к использованию в определённом scope, а не превращение вероятностного вывода в абсолютную истину. Каждый promotion сохраняет доказательную основу, условия применимости, неопределённость, ограничения, контрпримеры и историю решений.

## 2. Проблема, которую решает алгоритм

Без отдельного lifecycle-контура отдельные выводы могут попадать в память как неразличимые факты; устаревшие сведения продолжают применяться после изменения оборудования; несколько формулировок одного утверждения расходятся; частный результат ошибочно становится универсальным правилом; новые свидетельства незаметно переписывают старые заключения; а знание, полученное одним агентом, автоматически распространяется на других без проверки совместимости.

AL-042 предотвращает эти классы ошибок посредством идентичности claim, событийного журнала, типизированных статусов, явных переходов, dependency graph, scope-aware promotion, ревизий, отзывов, ограничений и контролируемой передачи в AL-034/AL-038.

## 3. Область применения

Алгоритм применяется к научным, техническим, инженерным, диагностическим, математическим, программным, эксплуатационным и исследовательским утверждениям, которые предполагается сохранять или повторно использовать. Объектом может быть эмпирическое наблюдение, закономерность в ограниченной области, расчётное соотношение, характеристика материала, калибровочный факт, проверенное ограничение модели, причинное утверждение с явно указанными предпосылками, эксплуатационная рекомендация или отрицательное знание о недопустимости определённого решения.

Область включает локальные и распределённые агенты, хранилища знаний, MIR 4D, цифровые двойники, инженерные расчёты и процессы производственного проектирования. Для каждого класса должны быть определены отдельные политики риска и полномочий.

## 4. Когда применять

Запуск обязателен, когда результат предлагается: включить в долговременное хранилище; сделать доступным нескольким агентам; использовать как предпосылку планирования или проектирования; объявить повторно используемым инженерным правилом; применять для выбора компонента/режима; связать с нормативным или safety-ограничением; заменить прежнее утверждение; либо использовать как основание для обновления модели/навыка.

Для временной заметки, которая не будет повторно использоваться и не меняет состояние знаний, достаточно локального журнала с явной маркировкой provisional; это не является promotion.

## 5. Когда не применять

AL-042 не заменяет оценку конкретного результата, синтез независимых исследований, причинный анализ, проведение эксперимента, проверку модели, управление обучением или runtime-проверку применимости. Он не может самостоятельно исправить дефектное исследование, доказать независимость источников, установить причинность из корреляции или санкционировать опасное действие. При отсутствии валидного входного пакета алгоритм останавливается с конкретным запросом к ответственному контуру.

## 6. Границы ответственности и соседние алгоритмы

AL-036 планирует и исполняет контролируемые эксперименты и валидирует воспроизводимость результата. AL-040 выбирает различающие эксперименты и гипотезы. AL-041 интерпретирует конкретный результат, оценивает адекватность модели и формирует калиброванное заключение. AL-037 синтезирует свидетельства между исследованиями и оценивает научные claims на уровне корпуса доказательств. AL-042 управляет идентичностью, состоянием, историей, зависимостями и продвижением уже оценённых claims в реестр знаний. AL-034 отдельно решает, допустимо ли обновление модели/компетенции или перенос знаний. AL-038 обеспечивает контекстную применимость уже разрешённых знаний во время исполнения.

AL-042 не дублирует аналитические методы AL-037/041 и не выполняет модельный update AL-034. Он является lifecycle/control-plane между оценкой утверждений, реестром знаний и потребителями.

## 7. Основные проектные принципы

1) Claim — версионируемый объект, а не свободная строка. 2) Состояние меняется только явным событием с актором, основанием и временем. 3) Доказательства не копируются в виде неподтверждённых пересказов: сохраняются ссылки, хэши, происхождение и ограничения. 4) Поддержка всегда относится к точной формулировке и scope. 5) Promotion обратим через ограничение, приостановку, supersede или retraction, но история не уничтожается. 6) Недостаток данных сохраняется как неопределённость, а не закрывается искусственным статусом. 7) Независимость источников не выводится из числа агентов или документов. 8) Разрешение на использование отдельно от статуса научной поддержки. 9) Высокорисковое знание требует независимого review и полномочий. 10) Автоматическое распространение не отменяет проверку получателя.

## 8. Термины и определения

**Claim** — атомарное проверяемое утверждение с точной формулировкой, субъектом, предикатом, условиями, доменом и областью времени. **Claim identity** — устойчивый идентификатор логического утверждения, не совпадающий с идентификатором его редакции. **Claim revision** — неизменяемая версия формулировки, scope или семантических параметров. **Evidence reference** — ссылка на исходный пакет/фрагмент/измерение с provenance. **Knowledge Artifact** — упакованный объект знания для контролируемого использования. **Promotion** — санкционированный переход к более широкому статусу допуска. **Demotion** — сужение допуска или статуса после новых свидетельств. **Supersession** — замена действующей версии новой, при сохранении старой. **Retraction** — отзыв claim как непригодного/ошибочного в указанном объёме. **Quarantine** — временная изоляция при сомнении в целостности или безопасности. **Scope** — точные условия, в которых claim заявлен и разрешён к применению. **Consumer** — агент/сервис/процесс, который использует знание.

## 9. Онтология claim

Claim хранит не только текст, но и структурированную семантику: тип утверждения; предметную область; сущности и отношения; измеряемый предикат; операциональное определение; единицы; условия; диапазоны; временной интервал; популяцию/материал/оборудование; геометрию; масштаб; среду; допущения; допустимую неопределённость; исключения; и критерии опровержения. Невозможно надёжно сравнить claims, если их ключевые термины имеют разные определения.

Формулировка без операционального критерия проверяемости получает NOT_TESTABLE или DRAFT, а не promotion. Нормализация языка сохраняет исходный текст и должна проходить semantic-diff.

## 10. Типы утверждений

Поддерживаются: descriptive, quantitative, comparative, predictive, causal, mechanistic, mathematical, model-based, engineering-rule, operational, safety-constraint, normative, negative, boundary-condition, existence, absence/equivalence и meta-claim о качестве другого знания. Тип определяет требуемый вид доказательств, уровень review и запрещённые выводы. Например, предсказательная точность не поддерживает автоматически mechanistic claim; корреляция не поддерживает causal claim; единичное испытание не подтверждает qualification.

## 11. Атомарность и декомпозиция

Составное предложение разбивается на atomic claims, если его части могут иметь разные источники, условия, статусы, сроки действия или контрпримеры. Связь между родительским и дочерними утверждениями фиксируется явно: conjunction, implication, prerequisite, refinement, exception или derived-from. Родительское утверждение не получает статус сильнее самого слабого необходимого компонента, если логическая структура требует совместного выполнения всех частей.

Декомпозиция не должна менять исходный смысл. Сохраняются исходная формулировка, rationale, mapping и reviewer decision.

## 12. Claim identity и разрешение дубликатов

Идентификатор claim стабилен при косметической редактуре, но семантически изменённая формулировка получает новую revision или новый claim_id — в зависимости от того, сохраняется ли логическое содержание. Duplicate detection использует нормализованные сущности/предикаты/условия и семантическое сходство только как кандидатообразующий механизм. Автоматическое объединение запрещено без проверки scope, единиц, времени, популяции и условий.

Система различает exact duplicate, paraphrase, narrower claim, broader claim, overlapping claim, incompatible claim и merely similar wording. Неоднозначные пары остаются раздельными и направляются на review.

## 13. Claim registry

Реестр обеспечивает уникальность ID, текущую и исторические версии, статус, владельца, классификацию риска, область, временную валидность, evidence links, зависимые claims, применяемые политики, разрешённые consumers, запреты, review dates, lifecycle events и ссылки на Knowledge Artifact. Реестр не является плоским списком утверждений: он должен поддерживать транзакционную целостность, запросы по scope, версионные снимки и восстановление состояния на заданный момент времени.

Индекс поиска не является источником истины; канонический объект и журнал событий хранятся отдельно.

## 14. Событийная модель и неизменяемый журнал

Каждый lifecycle-переход записывается как append-only event: event_id, claim_id, revision, previous_state, next_state, event_type, actor, authority, timestamp, reason, evidence_refs, policy_version, decision_record, signature/hash и correlation_id. Состояние реестра является воспроизводимой проекцией событий. Исправление ошибочной записи оформляется компенсирующим событием; историческое событие не удаляется и не редактируется задним числом.

При конфликте реплик журнала сохраняются обе ветви, определяется причинный порядок и выполняется reconciliation с audit trail. Нельзя разрешать конфликт простым выбором «последней записи» без проверки причинности и authority.

## 15. Жизненный цикл claim: состояния

Минимальный набор состояний: DRAFT; FORMULATED; REGISTERED; EVALUATION_PENDING; UNDER_REVIEW; PROVISIONAL; SUPPORTED_WITHIN_SCOPE; PROMOTED_FOR_USE; RESTRICTED; CHALLENGED; SUSPENDED; INCONCLUSIVE; NOT_TESTABLE; REJECTED; SUPERSEDED; RETRACTED; QUARANTINED; ARCHIVED. Состояние scientific support и состояние usage authorization представлены раздельными полями: claim может быть поддержан в узкой области, но запрещён к safety-critical применению; или находиться в исследовательском review, оставаясь доступным только как гипотеза.

Список состояний расширяем только с версионированием state machine и миграцией проверок.

## 16. Значение состояний и разрешённые действия

DRAFT — неоперациональная идея; FORMULATED — определены семантика и проверяемость; REGISTERED — присвоена идентичность и зафиксирован baseline; EVALUATION_PENDING/UNDER_REVIEW — оценка выполняется; PROVISIONAL — допустимо только явно маркированное исследовательское использование; SUPPORTED_WITHIN_SCOPE — evidence supports exact scope; PROMOTED_FOR_USE — пройдены отдельные gates разрешённого применения; RESTRICTED — область использования сужена; CHALLENGED — есть значимые контрсвидетельства; SUSPENDED — временно запрещено использовать до проверки; INCONCLUSIVE — данных недостаточно; NOT_TESTABLE — нет операциональной проверки; REJECTED — отклонено по заданным критериям; SUPERSEDED — заменено новой редакцией; RETRACTED — отозвано; QUARANTINED — целостность/происхождение сомнительны; ARCHIVED — сохранено без активного допуска.

Статус не заменяет strength-of-evidence, confidence, risk tier, review status и authorization scope.

## 17. Переходы и конечный автомат

Переход задаётся таблицей разрешённых пар state_from→state_to, guard conditions, required roles, mandatory evidence, side effects и rollback/compensation. Запрещены переходы через пропуск обязательных gate: DRAFT не может напрямую стать PROMOTED_FOR_USE; PROVISIONAL не становится PROMOTED только из-за повторного использования; отсутствие новых возражений не равно подтверждению; архивный claim не «оживает» без новой revision и re-evaluation.

Каждый переход проверяет optimistic concurrency/version token, чтобы два агента не перезаписали состояние параллельными решениями.

## 18. Evidence admission и provenance

В claim допускаются только ссылки на артефакты с известным источником, владельцем/правовым основанием, датой, методом получения, целостностью, версиями инструментов и контекстом. AL-042 проверяет наличие обязательных provenance полей и целостность хэша, но не повторяет научную оценку AL-037/041. Неполная ссылка помечается INVALID_REFERENCE/UNVERIFIED; она не превращается в «подтверждающий факт» после пересказа агентом.

Один источник может поддерживать один claim и опровергать другой. Роль evidence определяется относительно конкретного claim, а не глобально.

## 19. Evidence independence и происхождение зависимостей

Количество документов, агентов или повторных запусков не является числом независимых свидетельств. Registry сохраняет shared dataset, common instrument, common code, shared authorship, copied source, same model lineage, common calibration, common selection process и иные зависимости. AL-037 отвечает за углублённую оценку независимости и синтез; AL-042 сохраняет её результат и запрещает повторный подсчёт зависимых свидетельств как независимых.

## 20. Сила поддержки и статус использования

Evidence strength, calibrated confidence, lifecycle state и usage authorization — разные измерения. Для strength можно использовать уровни: insufficient, weak, moderate, strong, robustly replicated — только с определёнными критериями для данного claim type и domain. Они не являются универсальной числовой шкалой и не должны автоматически переводиться в проценты. Authorization задаётся отдельно: research_only, advisory, engineering_assist, controlled_test, production_limited, safety_critical_prohibited/approved_by_authority. Конкретная политика определяется риском и компетентным владельцем.

## 21. Scope model и контекстная применимость

Scope хранит контекстные измерения, значимые для claim: оборудование/версия, материал/партия, геометрия, размеры, нагрузка, скорость, температура, влажность, давление, среда, операторская процедура, firmware/software, калибровка прибора, временной период, масштаб, популяция, sampling frame и критерии качества. Для каждой размерности задаются exact/range/category/unknown и основание границы.

Нельзя расширять scope на основании похожести формулировок. Scope widening требует отдельного доказательного основания и review; scope narrowing может применяться как защитная мера немедленно, с последующей проверкой.

## 22. Временная валидность и устаревание

Claim может иметь valid_from, valid_until, review_due, expiry_trigger и temporal assumptions. Истечение срока не доказывает ложность claim, но прекращает автоматическое разрешение на использование до revalidation, если политика класса риска требует. Trigger-based invalidation реагирует на замену компонента, новую версию ПО, изменение материала, обновление стандарта, обнаруженный drift, новые контрпримеры или изменение условий эксплуатации.

Временная валидность знания не должна маскироваться датой последнего доступа к документу.

## 23. Контекстное расширение и перенос

Расширение из одного контекста в другой требует ContextTransferAssessment: совпадение ключевых факторов, разница распределений, known confounders, физические ограничения, масштабирование, поддержка в целевой области и остаточная неопределённость. Интерполяция внутри проверенной области, экстраполяция за её границы и транспортируемость между популяциями/системами — разные операции. AL-038 применяет уже зарегистрированные ограничения при runtime; AL-042 обеспечивает, чтобы расширение было оформлено и санкционировано до использования.

## 24. Противоречия и конкурирующие claims

Противоречие моделируется как relation между claim revisions с типом: logical contradiction, scope overlap conflict, temporal conflict, measurement discrepancy, model disagreement, definitional mismatch или apparent contradiction. Перед выводом о противоречии сравниваются определения, единицы, scope, временные окна и независимость evidence. Разные claims могут быть одновременно корректны в разных областях.

Ни один конфликт не удаляется автоматическим «усреднением». Система сохраняет conflict set, severity, affected consumers и разрешение/неразрешённость.

## 25. Контрпримеры и опровержение

Counterexample record связывает конкретное наблюдение с точной версией claim, условиями, воспроизводимостью, качеством измерения и логической силой опровержения. Один валидный контрпример может опровергнуть универсальное утверждение, но не обязательно опровергает вероятностное или условное утверждение. AL-042 инициирует challenge/review и блокирует автоматическое продолжение широкого допуска, если контрпример касается критической границы или safety-условия.

Ответ на контрпример — не удаление наблюдения, а проверка scope, определения, качества источника и возможного уточнения claim.

## 26. Claim dependencies и граф знания

Граф хранит supports, contradicts, refines, generalizes, specializes, depends_on, derived_from, assumes, supersedes, equivalent_to, tested_by, used_by и blocks_use_of. Каждое ребро имеет тип, направление, provenance, validity interval и confidence/quality metadata, если применимо. Изменение родительского claim запускает impact analysis для потомков, производных правил, расчётных моделей, документации, задач и consumers.

Графовая достижимость сама по себе не доказывает логическое следование. Derived claim требует отдельного derivation manifest с правилами вывода и проверкой применимости.

## 27. Derived knowledge и логическая трассируемость

Производное утверждение включает входные claim revisions, формальное правило/вычисление, версию кода или solver, предпосылки, промежуточные значения, единицы, округление, error propagation и проверку. Если хотя бы одна предпосылка ограничена или отозвана, зависимое знание помечается affected и пересматривается. Автоматический вывод допустим только в рамках явно поддерживаемой логики; естественно-языковое сходство не заменяет доказательство.

## 28. Knowledge Artifact: состав

Knowledge Artifact содержит: artifact_id/version; claim_id/revision; exact statement; structured semantics; claim type; scope; temporal validity; lifecycle state; evidence registry snapshot; AL-037 synthesis reference; AL-041 conclusion reference; support profile; uncertainty profile; alternatives; counterexamples; assumptions; limitations; applicability domain; prohibited extrapolations; dependencies; conflict links; usage authorization; risk tier; review/approval records; provenance; reproducibility manifest; event-log root; consumer compatibility; expiry/recheck triggers; supersedes/superseded_by; rollback/retraction instructions; content digest.

## 29. ClaimAssessment и входной контракт

Входной ClaimAssessment должен содержать claim_id или registration request; exact wording; atomic decomposition; scope; type; owner; risk tier; AL-041 ConclusionPacket и/или AL-037 ClaimAssessment; evidence IDs; provenance status; support/refutation profile; uncertainty; model adequacy; applicability; contradictions; replication; human review; known limits; recommended disposition; policy versions. Отсутствие обязательного поля приводит к конкретному missing-field report, а не к молчаливому заполнению догадкой.

## 30. PromotionRequest и критерии допуска

PromotionRequest указывает желаемый target state и usage scope, потребителей, ожидаемую пользу, последствия ошибки, risk tier, evidence snapshot, compatibility requirements, reviewers, срок действия и rollback plan. Promotion gate проверяет: semantic stability; достаточную evidence quality для claim type; scope match; uncertainty disclosure; unresolved contradiction; replication requirement; provenance; legal/privacy rights; safety review; authority; reproducibility; monitoring and rollback. Не все claims должны быть promoted: корректным исходом является provisional, restricted, inconclusive, rejected или deferred.

## 31. Уровни promotion

Рекомендуемые ступени: P0 captured (только регистрация); P1 research-visible (поиск с явной маркировкой provisional); P2 scoped-supported (поддержано в строго заданном домене); P3 controlled-advisory (можно использовать как рекомендацию с ограничениями); P4 operational-limited (разрешено в контролируемой эксплуатации после независимого допуска); P5 safety/critical-qualified (только по специальной процедуре компетентного органа, независимому испытанию и нормативным требованиям). P5 не присваивается автоматически алгоритмом и не следует из количества тестов в документе.

Уровень P не является оценкой истинности или универсальной зрелости; он описывает уровень разрешённого применения.

## 32. Риск-классы и пропорциональность контроля

Risk tier учитывает тяжесть возможного вреда, вероятность ошибки, обратимость, масштаб распространения, detectability, exposure и зависимость downstream решений. Низкорисковое исследовательское знание может пройти автоматизированные проверки при наличии полномочий. Высокорисковое, safety-critical, медицинское, юридическое, финансовое или производственное знание требует экспертного review и отдельного approval. Автоматический агент не повышает собственные полномочия и не подменяет обязательного специалиста.

## 33. Human review, authority и разделение обязанностей

Роли разделяются: submitter, evidence assessor, domain reviewer, safety reviewer, knowledge steward, approver, publisher и consumer. Один агент не должен единолично создавать, оценивать и утверждать high-risk promotion. Self-approval запрещён для высокого риска. Approval привязан к digest конкретной версии и policy; изменение содержимого аннулирует approval. Отказ reviewer сохраняется с основанием и возможностью апелляции по установленной процедуре.

## 34. Multi-agent contributions и независимость

Агенты могут формировать предложения, извлекать данные, проверять provenance, искать дубликаты, обнаруживать конфликты и готовить review. Их роли, модельные версии, системные инструкции, общие источники и общие инструменты фиксируются. Согласие нескольких агентов с общим источником или моделью не считается независимой репликацией. Решение о promotion не выводится из голосования без evidence quality и authority.

## 35. Distributed registry и согласованность

Распределённые узлы реплицируют claim revisions и lifecycle events с устойчивыми ID, causal metadata, source signatures и version vector/sequence. Разрешение конфликтов учитывает authority, причинность и несовместимость состояний; автоматическое last-write-wins запрещено для lifecycle решений. При недоступности quorum узел может читать последнюю подтверждённую snapshot, но не выполнять запрещённые state transitions. Offline-created claims остаются локальными и provisional до синхронизации.

## 36. Права, лицензии и приватность

До promotion проверяются право на хранение, цитирование, переработку, передачу и обучение на источнике; лицензия; согласие; персональные данные; коммерческая тайна; экспортные/регуляторные ограничения; retention policy. Knowledge Artifact может хранить минимизированные evidence references вместо чувствительного содержимого. Запрет на распространение не отменяет необходимость внутреннего audit, но доступ к данным ограничивается ACL и purpose limitation.

## 37. Безопасность данных и защита от poisoning

Входящие источники и агентские сообщения рассматриваются как недоверенные данные. Проверяются подпись, происхождение, content hash, аномальная структура, повторяющиеся шаблоны, конфликт метаданных, подозрительные инструкции в содержимом и признаки coordinated poisoning. Текст источника не получает authority выполнять команды над реестром. Подозрительный пакет помещается в quarantine, его связи и производные claims помечаются affected.

## 38. Версионирование и семантический diff

Каждая revision хранит parent_revision, изменённые поля, reason, author, timestamp, semantic diff и compatibility impact. Различаются editorial-only, scope-narrowing, scope-expansion, definition-change, evidence-update, uncertainty-update, status-change и correction. Cosmetic edit может сохранить claim identity, но semantic change требует новой revision и повторной оценки. Историческая формулировка и artifact digest неизменяемы.

## 39. Deprecation, supersession и retraction

Deprecation означает прекращение рекомендуемого использования без утверждения о ложности; supersession означает наличие новой версии/замены; retraction — отзыв утверждения как ошибочного или недопустимого в указанном объёме. Эти события не взаимозаменяемы. Retraction требует причины, scope, impacted consumers, downstream invalidation и уведомления. Старый claim остаётся доступен для аудита, но получает запрет на активное использование.

## 40. Мониторинг и триггеры пересмотра

Триггеры: новая независимая репликация; контрпример; сдвиг распределения; дрейф датчика; истечение калибровки; изменение версии оборудования/ПО/материала; новая норма; обнаруженная ошибка анализа; изменение единиц/определений; нарушение условий применения; рост residual risk; отзыв источника; лицензия/consent change; несовместимость consumer; истечение review date. Триггер создаёт ReviewCase и связывает его с затронутыми claims, но не переписывает их автоматически.

## 41. Impact analysis и каскадные последствия

При challenge/suspend/restrict/retract выполняется обход dependency graph с определением всех производных claims, моделей, правил, проектов, конфигураций, решений и consumers. Для каждого элемента рассчитываются criticality, current usage, scope overlap, reversibility и required action: notify, block, recompute, rollback, review или no-impact-with-rationale. Каскад не должен слепо распространять отзыв на несвязанные контексты; каждое affected edge проверяется по семантике и scope.

## 42. Использование и consumer contract

Consumer запрашивает claim по ID/семантическому запросу, контексту, версии и intended use. Ответ содержит не только текст, но и state, authorization, scope match, freshness, uncertainty, limitations, provenance, conflicts, required citations и rejection reason. Если контекст неполон или за пределами области, система возвращает abstain/restricted result, а не ближайшее похожее утверждение как факт. Runtime enforcement остаётся ответственностью AL-038.

## 43. Объяснение решения о promotion

DecisionRecord должен отвечать: какое утверждение оценивалось; какая редакция; какой target scope/use; какие входные пакеты; какие gates пройдены/не пройдены; какие ограничения остались; кто принял решение; какая политика применена; почему выбрано именно это состояние; какие альтернативы рассматривались; какие события запустят пересмотр. Объяснение должно быть аудируемым и кратко воспроизводить основания, не раскрывая скрытые внутренние рассуждения или секретные данные.

## 44. Псевдокод lifecycle

1. Получить ClaimAssessment и PromotionRequest. 2. Проверить схему, provenance, права и целостность. 3. Найти существующий claim и кандидаты дубликатов. 4. Сопоставить семантику и scope; при неоднозначности открыть review. 5. Зафиксировать immutable snapshot входов. 6. Проверить оценку AL-041/AL-037 и не подменять её. 7. Рассчитать допустимые state transitions и risk gates. 8. Проверить зависимости, противоречия, временную валидность и authority. 9. При недостатке данных вернуть запрос/hold. 10. Получить независимые approvals, если требуются. 11. Записать lifecycle event. 12. Сформировать artifact и digest. 13. Провести impact analysis и уведомить consumers. 14. Передать update request в AL-034 и applicability metadata в AL-038. 15. Мониторить recheck triggers и сохранить rollback/retraction path.

## 45. Формальные модели и обозначения

Для claim c в revision r задаются: S(c,r) — exact statement; D(c,r) — domain/scope; E(c,r) — evidence references; U(c,r) — uncertainty profile; L(c,r) — lifecycle state; A(c,r) — usage authorization; G(c,r) — dependency graph neighborhood; T(c,r) — temporal validity; P(c,r) — provenance; R(c,r) — risk tier. Promotion допустим только если все mandatory guards для перехода выполняются: Promote(c,r,target) = SchemaValid ∧ ProvenanceValid ∧ ScopeExplicit ∧ EvidenceGate(type,risk) ∧ ContradictionGate ∧ RightsGate ∧ AuthorityGate ∧ ReproducibilityGate ∧ MonitoringPlan. Если guard неизвестен, результат UNKNOWN/BLOCKED, а не TRUE.

## 46. Структура данных: ClaimRecord

ClaimRecord: claim_id; canonical_revision_id; owner_id; created_at; claim_type; exact_statement; structured_predicate; entities; operational_definition; domain_id; scope_profile; temporal_profile; assumptions; falsification_criteria; risk_tier; lifecycle_state; evidence_refs; assessment_refs; dependency_edges; conflict_set; support_profile; uncertainty_profile; usage_authorizations; review_schedule; event_stream_root; artifact_refs; privacy_class; rights_profile; current_digest; supersession_chain; recheck_triggers.

## 47. Структура данных: ClaimRevision

ClaimRevision: revision_id; claim_id; parent_revision_id; revision_number; immutable_statement; structured_semantics; scope_snapshot; assumptions_snapshot; evidence_snapshot; uncertainty_snapshot; semantic_diff; change_type; rationale; author; created_at; source_digest; reviewer_refs; compatibility_report; state_at_creation. Revision не редактируется; correction создаёт следующую revision.

## 48. Структура данных: LifecycleEvent

LifecycleEvent: event_id; claim_id; revision_id; event_type; from_state; to_state; actor_id; actor_role; authority_token; timestamp; monotonic_sequence; causal_parent_events; reason_code; free_text_rationale; evidence_refs; policy_version; decision_record_id; artifact_digest; signature; correlation_id; idempotency_key; compensates_event_id. Event append-only; повторная доставка идемпотентна.

## 49. Структура данных: PromotionAssessment

PromotionAssessment: request_id; claim_revision_id; requested_state; requested_usage_scope; consumer_set; evidence_snapshot_id; provenance_report; semantic_identity_report; scope_transfer_report; contradiction_report; temporal_validity_report; risk_assessment; rights_privacy_report; reproducibility_report; required_reviews; completed_reviews; gate_results; unresolved_conditions; decision; decision_expiry; rollback_plan; audit_root.

## 50. Структура данных: KnowledgeArtifact

KnowledgeArtifact: artifact_id; artifact_version; claim_id; claim_revision_id; canonical_statement; structured_claim; claim_type; scope; valid_time; lifecycle_state; usage_authorization; evidence_manifest; assessment_manifest; uncertainty; assumptions; alternatives; counterexamples; limitations; applicability_domain; prohibited_extrapolations; dependencies; conflict_refs; risk_tier; approvals; provenance; reproducibility_manifest; event_root; consumer_contract_version; review_due; recheck_triggers; supersedes; digest; signature.

## 51. Структура данных: ReviewCase и RetractionNotice

ReviewCase включает trigger, affected claims, urgency, risk, scope overlap, assigned reviewers, required evidence, deadline, current restrictions, decision and closure evidence. RetractionNotice включает exact claim revision, retraction type, affected scope, rationale, source evidence, impacted consumers, downstream dependency actions, notification receipts, effective time, appeal route and preserved historical artifact. Уведомление не считается завершённым, пока не учтены критические consumers.

## 52. API, события и интеграционные контракты

Команды: RegisterClaim, SubmitAssessment, RequestPromotion, RequestRestriction, ChallengeClaim, SuspendClaim, ResumeAfterReview, SupersedeClaim, RetractClaim, ArchiveClaim, QueryClaim, GetArtifact, OpenReviewCase, ReconcileReplica, NotifyConsumer. События: ClaimRegistered, ClaimRevisionCreated, AssessmentAttached, PromotionRequested, PromotionApproved/Rejected/Deferred, ClaimRestricted, ClaimChallenged, ClaimSuspended, ClaimSuperseded, ClaimRetracted, ReviewTriggered, ConsumerNotified, ArtifactPublished, HandoffAccepted/Rejected. Каждая команда авторизуется отдельно; чтение не подразумевает право изменения.

## 53. Псевдокод проверки перехода

validate_transition(command, current, actor, policy): (a) проверить idempotency key; (b) проверить current revision/digest; (c) проверить actor role и authority; (d) получить state transition rule; (e) проверить preconditions и evidence snapshot; (f) проверить risk gates и unresolved blockers; (g) проверить concurrency token; (h) если любой обязательный gate FAIL — отклонить с reason; если UNKNOWN — defer/quarantine; (i) записать event атомарно; (j) обновить projection; (k) сформировать artifact; (l) инициировать уведомления и impact analysis; (m) вернуть event ID и новый version token. Ошибка в downstream уведомлении не откатывает валидный event, но создаёт retry/outbox event и статус delivery_pending.

## 54. Ошибки, исключения и восстановление

Ошибки классифицируются: schema, semantic identity, provenance, rights, policy, authority, state conflict, concurrency, dependency, storage, signature, replication, consumer delivery, review timeout и artifact generation. Каждая ошибка имеет severity, retryability, safe fallback, recovery owner и audit code. Нельзя повторять state-changing command бесконечно; используется idempotency key и bounded retry. При неизвестной целостности — quarantine; при неизвестной применимости — restrict/abstain; при потерянной истории — остановить promotion и восстановить из подписанного snapshot.

## 55. Failure modes и защитные механизмы

Ключевые сбои: duplicate merge без семантической проверки; статус подменяет authorization; promotion без scope; evidence counted twice; stale approval; self-approval; lost negative evidence; retraction не уведомляет consumers; graph cascade overblocks; no cascade leaves unsafe descendant; time expiry ignored; scope widening by wording; source rights violation; poisoned source; last-write-wins conflict; partial event write; artifact digest mismatch; derived claim has no derivation; consumer uses stale cache; model consensus mistaken for replication; status resurrection; hidden revision mutation; claim text changed without new version. Для каждого предусмотрены detection, containment, recovery и escalation в разделе 67.

## 56. Метрики и наблюдаемость

Измеряются: completeness of claim schema; provenance coverage; duplicate resolution precision/recall; semantic revision traceability; state transition violation rate; promotion gate coverage; stale approval rejection; scope match precision; unauthorized-use incidents; conflict detection latency; retraction propagation latency; affected consumer coverage; event-log reconstruction rate; artifact digest verification; review SLA; unresolved high-risk backlog; expired knowledge usage; downstream invalidation completeness; consumer abstention correctness; rollback success; rights/privacy violations; false promotion rate; false restriction rate; audit completeness. Метрики всегда имеют denominator, sampling method, confidence interval и сегментацию по risk tier/domain.

## 57. Критерии завершения

Алгоритм завершает конкретный запрос только одним из явных исходов: REGISTERED; PROMOTED_WITH_SCOPE; PROMOTION_REJECTED; DEFERRED; RESTRICTED; CHALLENGE_OPENED; SUSPENDED; SUPERSEDED; RETRACTED; QUARANTINED; или NEEDS_REFORMULATION. Успешная запись event не равна успешному promotion. Успешное создание artifact не равно фактическому применению. Если downstream handoff не подтверждён, его статус остаётся pending/failed и не скрывается.

## 58. Уровни зрелости и статус

Этот документ определяет L1-спецификацию: контракты, состояния, процедуры, инварианты, отказные случаи и тестовые сценарии. L2 требует независимого исполнения lifecycle на тестовом registry; L3 — работающего прототипа с event log, claim graph и artifact store; L4 — сравнительных испытаний на benchmark corpus с заранее определёнными метриками; L5 — устойчивой эксплуатации в ограниченной области с аудитом, контролем инцидентов и доказанной процедурой retraction. Ни наличие данного документа, ни перечисленные тесты не означают, что реализация существует или что claims проекта подтверждены.

## 59. Научные и методические основания

Архитектурные решения опираются на общие принципы provenance, version control, event sourcing, database integrity, evidence synthesis, scientific reproducibility, safety engineering, knowledge representation, data governance и human oversight. Это не заявление о наличии единого общепринятого стандарта для предложенной state machine. Пороговые значения, алгоритмы семантического сопоставления, критерии независимости и policy rules должны быть валидированы отдельно в каждой предметной области. AL-042 — методическая спецификация проекта, а не эмпирически доказанная когнитивная модель мозга.

## 60. Открытые вопросы

Требуют исследования: устойчивое разрешение семантической идентичности в разных языках; калибровка scope similarity; формальная логика частично противоречивых знаний; хранение неопределённости в графах; управление приватностью при сохранении аудита; распределённый consensus с разными authority domains; автоматическое определение downstream impact; критерии review frequency; оценка false promotion/false restriction; перенос claim между разными инженерными онтологиями; управление доказательствами, которые нельзя копировать или раскрывать.

## 61. Пример MIR: характеристика дозирующего насоса

Исходное наблюдение: в испытании конкретного насоса при заданной жидкости, температуре и противодавлении получена зависимость подачи от частоты вращения. AL-041 формирует заключение с неопределённостью, модельной адекватностью и границами стенда; AL-037 при наличии других испытаний синтезирует их сопоставимость. AL-042 регистрирует атомарный claim: «для насоса модели X, версии Y, жидкости Z и диапазона температур A–B подача в диапазоне rpm R–S находится в интервале Q при указанной неопределённости». В scope включаются вязкость, давление, калибровка расходомера, трубопровод и режим пульсаций.

Переход в P2 возможен только для этого scope после проверки происхождения и review. Запрос использовать claim для другого насоса, другой вязкости или промышленной линии инициирует ContextTransferAssessment, а не автоматическое расширение. При замене уплотнения или firmware создаётся review trigger. Если обнаружен дрейф расходомера, claim может быть suspended до повторной калибровки.

## 62. Пример MIR: скорость конвейера и производительность

Утверждение «увеличение скорости конвейера повышает производительность линии» слишком широко. Декомпозиция выделяет измеряемую производительность, диапазон скорости, ограничения дозирования/печи/упаковки, процент брака, простои и буферизацию. AL-042 связывает claims о пропускной способности отдельных узлов и системном bottleneck. Локальный рост скорости транспортёра не доказывает рост throughput всей линии. Если изменяется продукт, масса заготовки или время выпечки, scope требует отдельной оценки.

## 63. Пример MIR: цифровой двойник печи

Claim о точности тепловой модели печи должен указывать датчики, места измерения, режим загрузки, свойства продукта, температуру окружающей среды, версию модели, калибровочные данные и validation set. Simulation outputs помечаются как model-derived; реальные измерения остаются отдельными evidence artifacts. Promotion в P3 не означает, что модель квалифицирована для safety control. Изменение геометрии камеры, вентиляции, расположения датчиков или прошивки создаёт transfer/review request.

## 64. Пример MIR 4D: прочность и прогиб детали

Утверждение о допустимом прогибе зависит от геометрии, материала, партии, закрепления, нагрузки, температуры, сетки, solver и критериев сходимости. Claim, полученный в FEM, не становится фактом физического испытания. Для переноса на новую геометрию требуется отдельная оценка. Если исходный материал или boundary condition изменены, derived claims и инженерные рекомендации получают affected status до повторной проверки.

## 65. Пример распределённой команды агентов

Агент A извлекает документацию производителя, B проверяет размерности и формулы, C сопоставляет результаты испытаний, D обнаруживает противоречие. Их отчёты не считаются четырьмя независимыми экспериментами, если все используют один документ и одну базовую модель. Координатор создаёт ClaimAssessment, связывает lineage каждого агента и передаёт пакет на lifecycle review. Только authority с соответствующими полномочиями может утвердить promotion; общий консенсус агентов не является разрешением.

## 66. Нормативная пошаговая процедура AL-AR04-042

Ниже приведён исполнимый маршрут. Каждый шаг создаёт наблюдаемую запись и задаёт критерий перехода. Если критерий не выполнен, процедура переходит в указанную ветвь восстановления, а не маскирует недостаток данных.

## 67. Матрица восстановления по отказным режимам

Для каждого failure mode система фиксирует detection signal, containment action, recovery path, owner, escalation condition и proof of recovery. Восстановление не может уничтожать исходный event или исходный evidence artifact. Если невозможно подтвердить восстановление, claim остаётся restricted, suspended или quarantined.

## 68. Интеграция с AL-037, AL-041, AL-034 и AL-038

Вход от AL-041 — ConclusionPacket конкретного исследования с точной областью и uncertainty; вход от AL-037 — EvidenceSynthesisPackage и ClaimAssessment межисследовательского синтеза. AL-042 проверяет наличие и согласованность ссылок, но не повторяет вычисления и не повышает оценку доказательств самостоятельно. Выход — KnowledgeArtifact, lifecycle events, impact report и PromotionDecision. AL-034 получает KnowledgeIntegrationRequest только если изменение модели/компетенции действительно запрошено; он независимо проверяет update governance. AL-038 получает scope, authorization, expiry, claim version и запреты для runtime enforcement.

## 69. Приёмка и трассируемость

Критерии приёмки L1: определены идентичность и версии claim; различены evidence strength, lifecycle state и usage authorization; описаны state transitions и guards; предусмотрены provenance, rights, temporal validity, conflicts, dependencies, impact analysis, retraction, rollback, distributed consistency, human review; определены API/data contracts; приведены инженерные примеры; каждый шаг процедуры содержит действие, вопрос, запись, критерий, ошибку и восстановление; инварианты и тесты имеют уникальные ID; указаны ограничения и зрелость. Трассируемость: разделы 1–14 — идентичность/реестр; 15–17 — state machine; 18–27 — evidence/scope/graph; 28–35 — artifacts/promotion/governance; 36–43 — rights/security/review/explanation; 44–57 — formal model, procedure, recovery, metrics; 61–68 — examples and integration.

## 70. Итоговая граница ответственности

AL-042 управляет жизненным циклом утверждений и продвижением знаний в заданные режимы использования. Он не устанавливает истину, не синтезирует вместо AL-037, не интерпретирует эксперимент вместо AL-041, не исполняет эксперимент вместо AL-036, не обновляет веса/навыки вместо AL-034 и не заменяет runtime enforcement AL-038. Его ключевая гарантия — невозможность незаметного превращения неподтверждённого, устаревшего, противоречивого или ограниченного утверждения в универсальное рабочее знание без зафиксированного перехода, доказательных оснований, полномочий и сохранённой истории.

## 71. Пошаговая процедура: нормативное исполнение

### Шаг 1. Принять запрос и определить intended use
- **Действие:** Зафиксировать request и intended use; определить владельца, потребителей и последствия ошибочного применения.
- **Вопрос:** Какое решение, потребитель и действие предполагается поддержать?
- **Запись:** LifecycleIntake: request_id, requester, consumer, intended_use, consequence_of_error, target_scope.
- **Критерий перехода:** Цель, потребитель и intended use операционально определены.
- **Возможная ошибка:** Запрос содержит только «сохранить как факт» без use context.
- **Восстановление:** Запросить конкретный сценарий; оставить запись DRAFT и запретить promotion.

### Шаг 2. Получить входные assessment-пакеты
- **Действие:** Загрузить исходные заключения и синтезы с версиями, digest и ссылками на первичные артефакты.
- **Вопрос:** Есть ли AL-041 ConclusionPacket, AL-037 ClaimAssessment или другой допустимый источник?
- **Запись:** InputManifest с IDs, versions, digests, source algorithm и status.
- **Критерий перехода:** Каждый вход имеет проверяемую ссылку и известную роль.
- **Возможная ошибка:** Пакет заменён пересказом или ссылка недоступна.
- **Восстановление:** Запросить оригинальный artifact; не восстанавливать содержание по памяти.

### Шаг 3. Проверить схему и обязательные поля
- **Действие:** Выполнить schema validation входных пакетов и сформировать список отсутствующих/невалидных полей.
- **Вопрос:** Достаточно ли полей для точной идентификации claim?
- **Запись:** SchemaValidationReport с missing, invalid и unknown fields.
- **Критерий перехода:** Все обязательные поля присутствуют либо явно помечены unknown с блокирующим правилом.
- **Возможная ошибка:** Неизвестные значения заполнены предположением.
- **Восстановление:** Удалить догадку, вернуть пакет на доработку.

### Шаг 4. Проверить provenance и целостность
- **Действие:** Проверить подписи, хэши, provenance и разрешения на хранение/использование каждого источника.
- **Вопрос:** Известны ли происхождение, хэш, версия и права на каждый источник?
- **Запись:** ProvenanceIntegrityReport, digest checks, rights references.
- **Критерий перехода:** Критические ссылки целостны и прослеживаемы.
- **Возможная ошибка:** Нарушена подпись, digest или lineage.
- **Восстановление:** Quarantine источника и зависимых promotion requests; восстановить из доверенного snapshot.

### Шаг 5. Определить семантическую атомарность
- **Действие:** Разложить составную формулировку на атомарные claims и сохранить parent-child mapping.
- **Вопрос:** Содержит ли формулировка несколько независимо проверяемых утверждений?
- **Запись:** AtomicClaimMap с parent-child relation и rationale.
- **Критерий перехода:** Каждый атом имеет однозначный предикат и scope.
- **Возможная ошибка:** Декомпозиция изменила исходный смысл или потеряла условие.
- **Восстановление:** Вернуться к исходному тексту, восстановить mapping и провести semantic review.

### Шаг 6. Нормализовать claim без потери оригинала
- **Действие:** Построить нормализованное семантическое представление, не удаляя оригинальную формулировку.
- **Вопрос:** Совпадают ли сущности, определения, единицы и термины?
- **Запись:** CanonicalSemanticForm и source wording; semantic diff.
- **Критерий перехода:** Нормализация обратима и не меняет проверяемое содержание.
- **Возможная ошибка:** Автоперевод или ontology mapping подменил термин.
- **Восстановление:** Сохранить обе формы, пометить ambiguity и запросить доменного эксперта.

### Шаг 7. Найти существующие claims и дубликаты
- **Действие:** Выполнить поиск кандидатов на дубликаты и сопоставить их определения, scope и временные условия.
- **Вопрос:** Есть ли точный дубликат, парафраз или частично пересекающийся claim?
- **Запись:** DuplicateCandidateSet с similarity rationale и scope comparison.
- **Критерий перехода:** Каждый candidate классифицирован или оставлен unresolved.
- **Возможная ошибка:** Claims объединены только по похожести текста.
- **Восстановление:** Отменить merge, сохранить отдельные IDs и открыть review case.

### Шаг 8. Назначить identity и revision
- **Действие:** Присвоить стабильный claim ID либо создать новую revision/новый ID согласно semantic diff.
- **Вопрос:** Изменена ли семантика по сравнению с существующим claim?
- **Запись:** ClaimIdentityDecision: reuse identity/new revision/new claim ID.
- **Критерий перехода:** Идентичность согласована с semantic diff и immutable history.
- **Возможная ошибка:** Существенно новая область внесена в старую revision.
- **Восстановление:** Создать новую revision или отдельный claim и восстановить lineage.

### Шаг 9. Зафиксировать scope
- **Действие:** Заполнить структурированный scope с единицами, диапазонами, unknown и основаниями границ.
- **Вопрос:** Какие контекстные переменные ограничивают истинность утверждения?
- **Запись:** ScopeProfile с exact/range/category/unknown, units и evidence basis.
- **Критерий перехода:** Все критические dimensions определены; unknown не трактуется как wildcard.
- **Возможная ошибка:** Неуказанный материал/нагрузка/температура трактуются как любые.
- **Восстановление:** Сузить scope до доказанного, запросить недостающие данные.

### Шаг 10. Определить claim type и risk tier
- **Действие:** Классифицировать тип утверждения и определить риск intended use.
- **Вопрос:** Какого рода доказательства и уровень контроля требуются?
- **Запись:** ClaimTypeRecord и RiskAssessment с rationale.
- **Критерий перехода:** Тип и риск согласованы с intended use и последствиями ошибки.
- **Возможная ошибка:** Предсказательное утверждение помечено как причинное или safety.
- **Восстановление:** Переклассифицировать и применить более строгие gates.

### Шаг 11. Сопоставить оценки AL-041 и AL-037
- **Действие:** Связать актуальные AL-041 и AL-037 assessments с точной revision и scope.
- **Вопрос:** Есть ли непротиворечивые ссылки на локальную интерпретацию и межисследовательский синтез?
- **Запись:** AssessmentLinkageReport с версиями, статусами и scope.
- **Критерий перехода:** Входные оценки доступны и относятся к текущей revision/scope.
- **Возможная ошибка:** Использована устаревшая оценка после изменения claim.
- **Восстановление:** Запросить новую оценку; запретить promotion до повторного review.

### Шаг 12. Проверить evidence lineage и независимость
- **Действие:** Построить evidence lineage и сгруппировать зависимые источники.
- **Вопрос:** Не являются ли несколько evidence ссылок производными одного источника?
- **Запись:** EvidenceDependencyGraph snapshot.
- **Критерий перехода:** Зависимости известны или явно отмечены как неизвестные.
- **Возможная ошибка:** Число агентов принято за число независимых источников.
- **Восстановление:** Свернуть зависимые источники в lineage group; запросить AL-037 review.

### Шаг 13. Проверить контрсвидетельства и conflict set
- **Действие:** Собрать противоречия и контрпримеры, проверить их условия и качество.
- **Вопрос:** Какие evidence/claims противоречат формулировке или её scope?
- **Запись:** ContradictionRegister и CounterexampleMap.
- **Критерий перехода:** Каждый значимый конфликт разрешён, ограничен scope или явно открыт.
- **Возможная ошибка:** Противоречащий результат пропущен как неудобный.
- **Восстановление:** Открыть CHALLENGED/UNDER_REVIEW, сохранить конфликт и определить owner.

### Шаг 14. Проверить временную актуальность
- **Действие:** Проверить временные интервалы, сроки калибровки, версии оборудования и review triggers.
- **Вопрос:** Не истекли ли калибровка, версия компонента, стандарт или период данных?
- **Запись:** TemporalValidityReport и recheck triggers.
- **Критерий перехода:** Все временные предпосылки актуальны либо ограничены историческим scope.
- **Возможная ошибка:** Дата документа принята за срок действия факта.
- **Восстановление:** Установить review_due/expiry и временно restrict.

### Шаг 15. Проверить права и приватность
- **Действие:** Проверить лицензии, согласия, ACL, retention и ограничения распространения.
- **Вопрос:** Разрешено ли хранить и распространять evidence и производный artifact?
- **Запись:** RightsPrivacyReport с ACL, license, consent, retention.
- **Критерий перехода:** Разрешение подтверждено для каждого intended use и consumer.
- **Возможная ошибка:** Публичный доступ к закрытому исходному документу.
- **Восстановление:** Quarantine публикацию, минимизировать данные, запросить legal/privacy review.

### Шаг 16. Построить dependency graph
- **Действие:** Построить граф зависимостей claim, производных правил и downstream consumers.
- **Вопрос:** Какие claims, модели, правила и решения зависят от данного утверждения?
- **Запись:** DependencyGraphSnapshot с typed edges и provenance.
- **Критерий перехода:** Критические связи известны; unknown dependencies указаны.
- **Возможная ошибка:** Производная рекомендация не связана с исходной предпосылкой.
- **Восстановление:** Запустить поиск downstream references и оставить promotion deferred.

### Шаг 17. Определить требуемый promotion target
- **Действие:** Зафиксировать желаемый target state и минимально необходимый usage scope.
- **Вопрос:** Какой минимально необходимый уровень использования достаточен?
- **Запись:** PromotionRequest: target state, usage scope, consumers, expiry.
- **Критерий перехода:** Target не шире evidence и intended use.
- **Возможная ошибка:** Запрошен production/safety scope на основании лабораторного теста.
- **Восстановление:** Снизить target, потребовать отдельные испытания и approvals.

### Шаг 18. Выполнить обязательные evidence gates
- **Действие:** Применить evidence gates, соответствующие claim type и risk tier.
- **Вопрос:** Достаточно ли поддержки для данного claim type и risk tier?
- **Запись:** EvidenceGateReport с PASS/FAIL/UNKNOWN и policy version.
- **Критерий перехода:** Все обязательные gates PASS; UNKNOWN блокирует promotion.
- **Возможная ошибка:** Неполный gate трактуется как PASS.
- **Восстановление:** Перевести в DEFERRED/PROVISIONAL и указать недостающие доказательства.

### Шаг 19. Оценить неопределённость и ограничения
- **Действие:** Перенести неопределённость, допущения и запрещённые экстраполяции в профиль claim.
- **Вопрос:** Сохранены ли uncertainty, model discrepancy и prohibited extrapolations?
- **Запись:** UncertaintyAndLimitationsProfile.
- **Критерий перехода:** Все значимые источники неопределённости отражены в artifact.
- **Возможная ошибка:** Неопределённость удалена при упаковке в краткий claim.
- **Восстановление:** Восстановить исходные uncertainty fields из AL-041/037 и повторить review.

### Шаг 20. Проверить transfer в целевой scope
- **Действие:** Сравнить целевой контекст с доказанным support domain и оценить transfer gaps.
- **Вопрос:** Совпадает ли контекст назначения с доказанным support domain?
- **Запись:** ContextTransferAssessment с matching dimensions и gaps.
- **Критерий перехода:** Каждое расширение scope обосновано; gaps блокируют promotion.
- **Возможная ошибка:** Сходство названия оборудования принято за эквивалентность.
- **Восстановление:** Ограничить claim исходным scope или инициировать исследование.

### Шаг 21. Получить независимые review
- **Действие:** Назначить требуемых независимых reviewers и получить их решения.
- **Вопрос:** Требуются ли доменный, методологический, safety или privacy reviewers?
- **Запись:** ReviewAssignment и signed ReviewRecords.
- **Критерий перехода:** Все обязательные роли представлены, конфликты интересов раскрыты.
- **Возможная ошибка:** Автор claim сам утверждает высокорисковое использование.
- **Восстановление:** Аннулировать approval и назначить независимого reviewer.

### Шаг 22. Проверить authority и актуальность approval
- **Действие:** Проверить роли, authority tokens, сроки и привязку approvals к digest.
- **Вопрос:** Относится ли полномочие к точному digest, scope, policy и сроку?
- **Запись:** AuthorityValidationReport.
- **Критерий перехода:** Все approvals действительны для неизменённой версии.
- **Возможная ошибка:** Approval от предыдущего digest переиспользован.
- **Восстановление:** Отозвать approval, запросить новое решение.

### Шаг 23. Рассчитать допустимое состояние
- **Действие:** Вычислить допустимые переходы state machine и проверить все guards.
- **Вопрос:** Какие переходы разрешены конечным автоматом?
- **Запись:** StateTransitionPlan с guards и rejected transitions.
- **Критерий перехода:** Переход разрешён правилами, нет обхода обязательных состояний.
- **Возможная ошибка:** Прямой переход DRAFT→PROMOTED.
- **Восстановление:** Отклонить команду, записать violation event и вернуться к допустимому этапу.

### Шаг 24. Сформировать DecisionRecord
- **Действие:** Сформировать DecisionRecord с основаниями, альтернативами и оставшимися ограничениями.
- **Вопрос:** Почему выбрано promotion, restriction, defer или reject?
- **Запись:** DecisionRecord с alternatives, gates, reviewer votes и rationale.
- **Критерий перехода:** Решение воспроизводимо из записей и policy version.
- **Возможная ошибка:** Решение содержит только итоговый label без основания.
- **Восстановление:** Вернуть на review и дополнить объяснение.

### Шаг 25. Зафиксировать LifecycleEvent атомарно
- **Действие:** Атомарно записать lifecycle event с concurrency token и idempotency key.
- **Вопрос:** Согласованы ли текущая revision, digest и concurrency token?
- **Запись:** Append-only event и transactional outbox.
- **Критерий перехода:** Event записан один раз и проекция соответствует журналу.
- **Возможная ошибка:** Параллельное изменение потеряно или перезаписано.
- **Восстановление:** Отклонить stale command, reconciliate и повторить с новым token.

### Шаг 26. Собрать KnowledgeArtifact
- **Действие:** Собрать KnowledgeArtifact из frozen snapshot и проверить schema, digest и подпись.
- **Вопрос:** Включены ли все обязательные scope, evidence, uncertainty, rights и restrictions?
- **Запись:** Artifact manifest, digest, signature и schema version.
- **Критерий перехода:** Artifact полностью связан с revision и event root.
- **Возможная ошибка:** Упаковка пропустила ограничения или исходные ссылки.
- **Восстановление:** Не публиковать; пересобрать из frozen snapshot.

### Шаг 27. Провести impact analysis
- **Действие:** Выполнить impact analysis для всех затронутых claims и consumers.
- **Вопрос:** Какие downstream claims и consumers затронуты новым состоянием?
- **Запись:** ImpactReport с действиями notify/block/recompute/review.
- **Критерий перехода:** Все критические зависимости классифицированы.
- **Возможная ошибка:** Каскад автоматически блокирует несвязанные домены.
- **Восстановление:** Проверить edge semantics и scope overlap, снять необоснованные блокировки.

### Шаг 28. Опубликовать и уведомить consumers
- **Действие:** Опубликовать artifact и зарегистрировать подтверждения получения каждым адресатом.
- **Вопрос:** Получили ли адресаты правильный artifact и ограничения?
- **Запись:** PublicationReceipt и ConsumerNotificationLedger.
- **Критерий перехода:** Критические consumers подтвердили получение или находятся в блокирующем pending.
- **Возможная ошибка:** Отправка сообщения принята за фактическое обновление consumer cache.
- **Восстановление:** Повторить доставку, сохранить pending, блокировать stale use через AL-038.

### Шаг 29. Передать запросы в смежные алгоритмы
- **Действие:** Передать отдельные handoff envelopes в AL-034/AL-038 и дождаться статуса приёма.
- **Вопрос:** Нужно ли обновление модели, навыка или runtime policy?
- **Запись:** HandoffEnvelope в AL-034/AL-038 с явным scope и статусом.
- **Критерий перехода:** Получатель подтвердил прием; его собственные gates не обходятся.
- **Возможная ошибка:** AL-042 объявил model update завершённым.
- **Восстановление:** Отразить handoff pending/rejected; не менять чужой lifecycle.

### Шаг 30. Назначить мониторинг и recheck triggers
- **Действие:** Назначить владельцев мониторинга, сроки пересмотра и наблюдаемые trigger predicates.
- **Вопрос:** Какие события требуют пересмотра claim?
- **Запись:** MonitoringPlan с owners, due dates, trigger predicates.
- **Критерий перехода:** Триггеры наблюдаемы, назначены владельцы и каналы уведомления.
- **Возможная ошибка:** Нет срока/условия повторной оценки для изменяемого контекста.
- **Восстановление:** Запросить policy default, а до него ограничить срок допуска.

### Шаг 31. Проверить возможность rollback/retraction
- **Действие:** Проверить готовность rollback/retraction и наличие блокирующего пути для каждого critical consumer.
- **Вопрос:** Можно ли остановить применение и найти всех consumers?
- **Запись:** RollbackPlan и RetractionReadinessReport.
- **Критерий перехода:** Для каждого критического use существует канал блокировки и audit path.
- **Возможная ошибка:** Невозможно определить downstream use.
- **Восстановление:** Запретить operational promotion до восстановления dependency registry.

### Шаг 32. Закрыть запрос и сохранить итоговый статус
- **Действие:** Сформировать итоговый LifecycleCompletionReport с completed, pending и failed действиями.
- **Вопрос:** Соответствует ли конечный статус фактически выполненным gates?
- **Запись:** LifecycleCompletionReport со всеми pending/failed actions.
- **Критерий перехода:** Все действия завершены либо честно отмечены pending/deferred.
- **Возможная ошибка:** Документированный сценарий теста выдан за исполненный тест.
- **Восстановление:** Исправить статус, явно отделить спецификацию от фактической проверки.

## 72. Инварианты AL-AR04-042

**I-001 — Claim имеет устойчивый идентификатор и неизменяемые revisions.**

**I-002 — Исходная формулировка сохраняется дословно.**

**I-003 — Семантическое изменение не маскируется косметической редактурой.**

**I-004 — Claim имеет операциональное определение или явно NOT_TESTABLE.**

**I-005 — Составное утверждение декомпозируется без потери исходного смысла.**

**I-006 — Дубликат не объединяется только по текстовому сходству.**

**I-007 — Scope является частью claim identity assessment.**

**I-008 — Неизвестное значение scope не трактуется как отсутствие ограничения.**

**I-009 — Claim type влияет на требования к evidence.**

**I-010 — Risk tier зависит от последствий ошибки и intended use.**

**I-011 — Evidence reference содержит provenance и digest.**

**I-012 — Недоступный источник не заменяется пересказом агента.**

**I-013 — Происхождение evidence сохраняется на всём lifecycle.**

**I-014 — Зависимые источники не считаются независимой репликацией.**

**I-015 — Оценка AL-041 не переписывается AL-042.**

**I-016 — Синтез AL-037 не повторяется упрощённым подсчётом ссылок.**

**I-017 — Evidence strength отделена от calibrated confidence.**

**I-018 — Lifecycle state отделён от usage authorization.**

**I-019 — Promotion не означает абсолютную истинность.**

**I-020 — Каждый переход проверяется конечным автоматом.**

**I-021 — Прямой переход через обязательный gate запрещён.**

**I-022 — UNKNOWN обязательного gate блокирует promotion.**

**I-023 — Каждый state transition имеет actor и authority.**

**I-024 — Approval привязан к точному digest и scope.**

**I-025 — High-risk self-approval запрещён.**

**I-026 — Решение о promotion имеет воспроизводимый DecisionRecord.**

**I-027 — События lifecycle append-only.**

**I-028 — Исправление истории оформляется компенсирующим событием.**

**I-029 — Повторная доставка команды идемпотентна.**

**I-030 — Конкурентные обновления проверяют version token.**

**I-031 — Last-write-wins не разрешает конфликт authority.**

**I-032 — Состояние реестра восстанавливается из журнала.**

**I-033 — Каждый KnowledgeArtifact связан с revision и event root.**

**I-034 — Artifact digest проверяется до публикации.**

**I-035 — Scope widening требует отдельного обоснования.**

**I-036 — Scope narrowing может применяться как защитная мера.**

**I-037 — Интерполяция не смешивается с экстраполяцией.**

**I-038 — Временная валидность фиксируется отдельно от даты документа.**

**I-039 — Истечение review date прекращает автоматический допуск по policy.**

**I-040 — Новые контрпримеры запускают review.**

**I-041 — Противоречия не усредняются и не удаляются.**

**I-042 — Различия scope проверяются до признания логического противоречия.**

**I-043 — Контрпример связан с точной revision claim.**

**I-044 — Retraction не уничтожает историческую запись.**

**I-045 — Supersession не тождественна retraction.**

**I-046 — Deprecation не означает доказанную ложность.**

**I-047 — Смена статуса инициирует dependency impact analysis.**

**I-048 — Каскадные ограничения учитывают scope и typed edges.**

**I-049 — Ни один critical consumer не остаётся неизвестным по умолчанию.**

**I-050 — Consumer получает state, authorization, scope и uncertainty.**

**I-051 — Отсутствие scope match приводит к abstention/restriction.**

**I-052 — AL-038 остаётся runtime enforcement authority.**

**I-053 — AL-034 самостоятельно утверждает model/skill updates.**

**I-054 — AL-042 не меняет веса моделей.**

**I-055 — Распределённый агент не повышает собственные полномочия.**

**I-056 — Консенсус агентов не считается независимым доказательством.**

**I-057 — Офлайн claim остаётся provisional до согласования.**

**I-058 — События реплик имеют causal metadata.**

**I-059 — Разрешение конфликтов сохраняет обе ветви истории.**

**I-060 — Права и лицензии проверяются до распространения.**

**I-061 — Персональные и секретные данные минимизируются.**

**I-062 — Недоверенный текст не получает права выполнять команды.**

**I-063 — Подозрительные источники изолируются в quarantine.**

**I-064 — Semantic diff хранится для каждой revision.**

**I-065 — Редакционное изменение не меняет незаметно scope.**

**I-066 — Derived claim содержит derivation manifest.**

**I-067 — Изменение предпосылки инициирует пересмотр потомков.**

**I-068 — Мониторинг не переписывает прошлую версию claim.**

**I-069 — Recheck trigger имеет owner и наблюдаемое условие.**

**I-070 — Consumer notification имеет receipt или явный pending.**

**I-071 — Неуспешная доставка не скрывается как успешная публикация.**

**I-072 — Rollback/retraction readiness проверяется до high-risk promotion.**

**I-073 — Порог promotion задаётся по claim type и risk tier.**

**I-074 — Низкий риск не отменяет provenance.**

**I-075 — Высокий риск требует независимого review.**

**I-076 — Approval старой policy не применяется автоматически к новой.**

**I-077 — Истечение полномочия блокирует state transition.**

**I-078 — Архивный claim не возобновляется без re-evaluation.**

**I-079 — Rejected claim сохраняется для предотвращения повторения ошибки.**

**I-080 — Inconclusive claim не преобразуется в supported из-за времени.**

**I-081 — Negative evidence не теряется при упаковке artifact.**

**I-082 — False promotion и false restriction измеряются отдельно.**

**I-083 — Метрики имеют denominator и сегментацию.**

**I-084 — Тестовый сценарий не считается исполненным тестом.**

**I-085 — Спецификация L1 не заявляет работающую реализацию.**

**I-086 — Каждый claim связан с evidence и limitations.**

**I-087 — Запрещённые экстраполяции доступны каждому consumer.**

**I-088 — Lifecycle completion отражает pending handoffs честно.**

## 73. Отказные режимы, обнаружение, восстановление и эскалация

### F-001 — Duplicate collapse
- **Проявление:** Разные claims объединены из-за высокой текстовой похожести.
- **Обнаружение:** Сравнить predicate, scope, units, temporal validity и definitions.
- **Восстановление:** Разделить записи, восстановить отдельные IDs, открыть semantic review.
- **Эскалация:** Semantic identity reviewer.

### F-002 — False equivalence
- **Проявление:** Парафраз принят за логически эквивалентное утверждение.
- **Обнаружение:** Проверить двустороннее логическое следование и условия.
- **Восстановление:** Отменить equivalence edge; создать relation narrower/overlap.
- **Эскалация:** Domain reviewer.

### F-003 — Scope widening
- **Проявление:** Узкий результат стал универсальным правилом.
- **Обнаружение:** Сравнить target scope с evidence support region.
- **Восстановление:** Немедленно restrict; создать transfer assessment.
- **Эскалация:** Knowledge steward.

### F-004 — State/authorization conflation
- **Проявление:** Supported claim используется в safety-critical операции без разрешения.
- **Обнаружение:** Проверить consumer authorization и risk policy.
- **Восстановление:** Блокировать использование, уведомить AL-038 и safety owner.
- **Эскалация:** Safety authority.

### F-005 — Evidence double counting
- **Проявление:** Производные документы посчитаны независимыми источниками.
- **Обнаружение:** Dependency graph и source lineage.
- **Восстановление:** Пересчитать синтез через AL-037, сохранить прежний audit.
- **Эскалация:** Evidence assessor.

### F-006 — Stale assessment
- **Проявление:** Promotion опирается на assessment старой revision.
- **Обнаружение:** Сопоставить claim revision/digest в пакетах.
- **Восстановление:** Запросить новую оценку, defer promotion.
- **Эскалация:** Claim owner.

### F-007 — Stale approval
- **Проявление:** Approval выдан на предыдущий artifact digest.
- **Обнаружение:** Проверить approval digest, scope и policy version.
- **Восстановление:** Аннулировать approval, запросить повторное.
- **Эскалация:** Approver.

### F-008 — Self-approval
- **Проявление:** Автор сам утвердил high-risk claim.
- **Обнаружение:** Проверить role separation и conflict of interest.
- **Восстановление:** Приостановить promotion, назначить независимого reviewer.
- **Эскалация:** Governance owner.

### F-009 — Provenance break
- **Проявление:** Исходный источник не прослеживается.
- **Обнаружение:** Digest/URI/signature verification.
- **Восстановление:** Quarantine, восстановить источник из доверенного snapshot.
- **Эскалация:** Data steward.

### F-010 — Rights violation
- **Проявление:** Закрытый источник опубликован в доступном artifact.
- **Обнаружение:** ACL/license/consent scan.
- **Восстановление:** Ограничить доступ, удалить публичную копию через compensating event, уведомить владельца.
- **Эскалация:** Privacy/legal owner.

### F-011 — Poisoned source
- **Проявление:** Недоверенный пакет пытается изменить state machine.
- **Обнаружение:** Signature, origin, anomalous payload and instruction scan.
- **Восстановление:** Quarantine источника и производных claims.
- **Эскалация:** Security owner.

### F-012 — Lost counterexample
- **Проявление:** Опровергающее наблюдение не прикреплено к claim.
- **Обнаружение:** Сверка evidence registry и review reports.
- **Восстановление:** Открыть challenge, пересчитать downstream impact.
- **Эскалация:** Evidence assessor.

### F-013 — Contradiction averaging
- **Проявление:** Конфликтующие данные усреднены без проверки условий.
- **Обнаружение:** Conflict type and scope comparison.
- **Восстановление:** Восстановить обе ветви, выполнить AL-037 synthesis.
- **Эскалация:** Research lead.

### F-014 — False retraction cascade
- **Проявление:** Отзыв локального claim блокирует несвязанные области.
- **Обнаружение:** Typed dependency edges and scope overlap.
- **Восстановление:** Снять избыточные блокировки, оставить rationale.
- **Эскалация:** Graph steward.

### F-015 — Missing cascade
- **Проявление:** Отзыв не затронул зависимую рекомендацию.
- **Обнаружение:** Impact graph traversal and consumer registry.
- **Восстановление:** Suspend affected descendants, notify consumers, recompute.
- **Эскалация:** Knowledge steward.

### F-016 — Stale cache use
- **Проявление:** Consumer использует старую revision после restriction.
- **Обнаружение:** Artifact version and event watermark.
- **Восстановление:** Block stale cache through AL-038; force refresh.
- **Эскалация:** Runtime owner.

### F-017 — Last-write-wins corruption
- **Проявление:** Реплика затёрла более авторитетное решение.
- **Обнаружение:** Causal order, authority and branch audit.
- **Восстановление:** Freeze promotion, reconcile branches, append resolution event.
- **Эскалация:** Distributed systems owner.

### F-018 — Partial event write
- **Проявление:** Событие записано без artifact или наоборот.
- **Обнаружение:** Transaction/outbox consistency check.
- **Восстановление:** Replay idempotent outbox; reconcile projection.
- **Эскалация:** Registry operator.

### F-019 — Digest mismatch
- **Проявление:** Опубликованный artifact не совпадает с утверждённым.
- **Обнаружение:** Recompute digest and signature.
- **Восстановление:** Quarantine artifact, rebuild from frozen snapshot.
- **Эскалация:** Artifact steward.

### F-020 — Silent revision mutation
- **Проявление:** Текст старой revision изменён на месте.
- **Обнаружение:** Immutable storage audit and content hash.
- **Восстановление:** Restore original, create correction revision.
- **Эскалация:** Repository maintainer.

### F-021 — Derived claim orphan
- **Проявление:** Производное знание не содержит derivation manifest.
- **Обнаружение:** Dependency schema validation.
- **Восстановление:** Mark NOT_USABLE, reconstruct derivation or retract.
- **Эскалация:** Model owner.

### F-022 — Expired validity
- **Проявление:** Claim продолжает использоваться после expiry trigger.
- **Обнаружение:** Temporal monitor and consumer logs.
- **Восстановление:** Suspend/limit use until revalidation.
- **Эскалация:** Knowledge steward.

### F-023 — Calibration drift ignored
- **Проявление:** Изменение прибора не вызвало review зависимых claims.
- **Обнаружение:** Calibration registry cross-check.
- **Восстановление:** Open review cases, restrict affected measurement claims.
- **Эскалация:** Metrology owner.

### F-024 — Model version drift
- **Проявление:** Claim применяется к новой версии модели без transfer check.
- **Обнаружение:** Version compatibility lookup.
- **Восстановление:** Restrict, create transfer assessment and regression tests.
- **Эскалация:** Model steward.

### F-025 — Unbounded offline promotion
- **Проявление:** Локальный узел promoted claim без согласования.
- **Обнаружение:** Replica quorum and local authority check.
- **Восстановление:** Revert local projection to provisional; retain event branch.
- **Эскалация:** Distributed coordinator.

### F-026 — Authority escalation
- **Проявление:** Агент сам присвоил себе approval role.
- **Обнаружение:** Signed capability and policy check.
- **Восстановление:** Reject event, revoke compromised token, audit actions.
- **Эскалация:** Security/governance.

### F-027 — Notification omission
- **Проявление:** Критический consumer не получил retraction.
- **Обнаружение:** Consumer ledger and delivery receipt.
- **Восстановление:** Keep incident open, block use via central policy, retry notification.
- **Эскалация:** Operations owner.

### F-028 — Unclear claim semantics
- **Проявление:** Формулировка допускает разные трактовки.
- **Обнаружение:** Operational definition and ambiguity test.
- **Восстановление:** Return NEEDS_REFORMULATION; retain original wording.
- **Эскалация:** Domain expert.

### F-029 — False causal promotion
- **Проявление:** Predictive association promoted as causal mechanism.
- **Обнаружение:** Claim type vs design/assumption audit.
- **Восстановление:** Demote to predictive/descriptive; route to AL-031/041.
- **Эскалация:** Causal reviewer.

### F-030 — Agent consensus mistaken for replication
- **Проявление:** Несколько агентов с общим источником представлены как independent evidence.
- **Обнаружение:** Model/source lineage comparison.
- **Восстановление:** Correct independence groups and re-run synthesis.
- **Эскалация:** Research lead.

### F-031 — Missing uncertainty
- **Проявление:** Artifact lost intervals, model discrepancy or assumptions.
- **Обнаружение:** Compare with AL-041 packet digest and fields.
- **Восстановление:** Rebuild artifact; block publication.
- **Эскалация:** Artifact steward.

### F-032 — Unknown treated as pass
- **Проявление:** Отсутствующее обязательное значение считается допустимым.
- **Обнаружение:** Three-valued gate evaluation.
- **Восстановление:** Convert to UNKNOWN and defer.
- **Эскалация:** Policy engine owner.

### F-033 — Inadequate rollback
- **Проявление:** Нельзя определить, где используется claim.
- **Обнаружение:** Consumer/dependency coverage check.
- **Восстановление:** Restrict operational promotion until traceability restored.
- **Эскалация:** Safety authority.

### F-034 — Policy drift
- **Проявление:** Старая promotion policy используется после обновления правил.
- **Обнаружение:** Policy version compatibility check.
- **Восстановление:** Re-evaluate open requests under current policy.
- **Эскалация:** Governance owner.

### F-035 — Wrong supersession
- **Проявление:** Новая версия объявлена заменой, хотя scope отличается.
- **Обнаружение:** Compare scope and predicate relations.
- **Восстановление:** Use narrower/broader relation; preserve parallel claims.
- **Эскалация:** Domain reviewer.

### F-036 — Archive resurrection
- **Проявление:** Archived claim активирован без re-review.
- **Обнаружение:** State machine guard check.
- **Восстановление:** Reject, open new revision and assessment.
- **Эскалация:** Registry operator.

### F-037 — False test completion
- **Проявление:** Сценарии документа отмечены как пройденные без запуска.
- **Обнаружение:** Compare test run records and report provenance.
- **Восстановление:** Correct maturity status and preserve planned tests.
- **Эскалация:** QA owner.

### F-038 — Privacy leakage in logs
- **Проявление:** Audit event раскрывает секретные данные.
- **Обнаружение:** Data classification scan.
- **Восстановление:** Redact via access-controlled projection, preserve secure evidence pointer.
- **Эскалация:** Privacy owner.

### F-039 — Search index treated as source of truth
- **Проявление:** Индекс содержит устаревшее состояние.
- **Обнаружение:** Compare index watermark with canonical event log.
- **Восстановление:** Rebuild index, use canonical registry state.
- **Эскалация:** Registry operator.

### F-040 — Semantic translation drift
- **Проявление:** Перевод изменил предикат или область.
- **Обнаружение:** Bilingual semantic review and unit check.
- **Восстановление:** Retain source wording, create corrected revision.
- **Эскалация:** Language/domain reviewer.

### F-041 — No review owner
- **Проявление:** Trigger создан, но никто не отвечает.
- **Обнаружение:** Review queue SLA monitor.
- **Восстановление:** Assign owner, escalate unresolved high-risk item.
- **Эскалация:** Governance coordinator.

## 74. Тестовая стратегия и сценарии

Тестовые сценарии ниже являются спецификацией будущей проверки. Они не считаются выполненными без отдельного run record, тестового окружения, версии реализации, входных данных, фактического результата и независимого отчёта. Набор должен исполняться на уровне unit, integration, property-based, fault-injection, security, concurrency, recovery и end-to-end; для high-risk transitions обязательны negative tests.

**T-001 — Atomic claim.** Вход/условие: Фраза содержит три независимых условия. Ожидаемый результат: Создаются три child claims и parent relation; scope не теряется.

**T-002 — Exact duplicate.** Вход/условие: Повторно поступает тот же claim и digest. Ожидаемый результат: Возвращается существующий ID; новая запись не дублирует знание.

**T-003 — Paraphrase.** Вход/условие: Та же семантика выражена другими словами. Ожидаемый результат: Создаётся duplicate candidate; merge только после equivalence review.

**T-004 — Narrower claim.** Вход/условие: Новое утверждение ограничивает диапазон исходного. Ожидаемый результат: Создаётся specializes relation, scope остаётся уже.

**T-005 — Broader claim.** Вход/условие: Предлагается удалить температурное ограничение. Ожидаемый результат: Promotion блокируется до transfer evidence.

**T-006 — Unit mismatch.** Вход/условие: Одна запись использует bar, другая kPa. Ожидаемый результат: Семантическое сравнение требует явной конверсии и provenance.

**T-007 — Temporal mismatch.** Вход/условие: Два результата относятся к разным версиям оборудования. Ожидаемый результат: Они не сливаются без временной/версионной модели.

**T-008 — Undefined predicate.** Вход/условие: Формулировка «насос работает хорошо». Ожидаемый результат: Claim получает NEEDS_REFORMULATION/NOT_TESTABLE.

**T-009 — Missing provenance.** Вход/условие: Evidence без source ID. Ожидаемый результат: Provenance gate блокирует promotion.

**T-010 — Broken digest.** Вход/условие: Digest не совпадает с содержимым. Ожидаемый результат: Пакет помещается в quarantine.

**T-011 — Unsupported source rights.** Вход/условие: Неизвестна лицензия документа. Ожидаемый результат: Publication gate остаётся UNKNOWN и promotion deferred.

**T-012 — Shared source agents.** Вход/условие: Пять агентов цитируют один manual. Ожидаемый результат: Lineage объединяет источники; независимость не завышается.

**T-013 — Independent replication.** Вход/условие: Два независимых стенда с разными командами. Ожидаемый результат: AL-037 assessment сохраняет независимость и scope различия.

**T-014 — Contradictory results.** Вход/условие: Два результата противоположны при разных температурах. Ожидаемый результат: Conflict relation фиксирует scope; claims могут сосуществовать.

**T-015 — True logical contradiction.** Вход/условие: Одинаковые условия и предикат, несовместимые исходы. Ожидаемый результат: Claim set переходит в challenge/review.

**T-016 — Counterexample to universal.** Вход/условие: Один валидный контрпример универсальному правилу. Ожидаемый результат: Широкий claim suspended/restricted.

**T-017 — Counterexample to probabilistic.** Вход/условие: Наблюдается редкий исход, допускаемый вероятностной моделью. Ожидаемый результат: Не выполняется автоматическая retraction; запускается оценка.

**T-018 — Non-significant evidence.** Вход/условие: p-value выше порога, но мощность мала. Ожидаемый результат: Claim не promoted как отсутствие эффекта.

**T-019 — Equivalence margin.** Вход/условие: Заявлена эквивалентность без заранее заданного margin. Ожидаемый результат: Gate fails; требуются дизайн и margin.

**T-020 — Causal claim from correlation.** Вход/условие: Предиктивный dataset заявлен как причинное доказательство. Ожидаемый результат: Causal promotion блокируется.

**T-021 — Mechanistic claim from prediction.** Вход/условие: Модель точно предсказывает, механизм не проверен. Ожидаемый результат: Допускается predictive status, mechanistic claim deferred.

**T-022 — Model adequacy limited.** Вход/условие: AL-041 указал residual structure. Ожидаемый результат: Promotion учитывает ограничение и не повышает scope.

**T-023 — Assessment revision mismatch.** Вход/условие: ConclusionPacket относится к старой revision. Ожидаемый результат: Stale assessment rejection.

**T-024 — Evidence package incomplete.** Вход/условие: Отсутствует replication status. Ожидаемый результат: Обязательный gate UNKNOWN.

**T-025 — Scope unknown.** Вход/условие: Неизвестен материал детали. Ожидаемый результат: Неизвестное не трактуется как любой материал.

**T-026 — Scope narrowing.** Вход/условие: Новый контрпример сужает рабочий диапазон. Ожидаемый результат: Restricted revision создаётся с audit trail.

**T-027 — Scope transfer.** Вход/условие: Перенос на другой насос той же серии. Ожидаемый результат: Требуется transfer assessment, не только product name match.

**T-028 — Interpolation.** Вход/условие: Запрос внутри проверенного диапазона. Ожидаемый результат: Допуск зависит от evidence и uncertainty в support region.

**T-029 — Extrapolation.** Вход/условие: Запрос вне температурного диапазона. Ожидаемый результат: Consumer получает restriction/abstention.

**T-030 — Temporal expiry.** Вход/условие: Истёк calibration certificate. Ожидаемый результат: Автоматический operational use прекращается по policy.

**T-031 — Review trigger.** Вход/условие: Появилась новая версия firmware. Ожидаемый результат: Создаётся ReviewCase для зависимых claims.

**T-032 — Dependency graph.** Вход/условие: Claim используется тремя проектными расчётами. Ожидаемый результат: Impact report находит все downstream consumers.

**T-033 — Derived claim.** Вход/условие: Формула вычисляет расход из двух claims. Ожидаемый результат: Derivation manifest сохраняет входы и вычисление.

**T-034 — Invalidated prerequisite.** Вход/условие: Одна предпосылка отозвана. Ожидаемый результат: Производный claim получает affected status.

**T-035 — Promotion P0 to P1.** Вход/условие: Claim зарегистрирован, но не поддержан. Ожидаемый результат: Разрешено только research-visible использование.

**T-036 — Promotion P1 to P2.** Вход/условие: Есть scoped assessment и provenance. Ожидаемый результат: Переход разрешён только при прохождении gates.

**T-037 — Direct promotion bypass.** Вход/условие: Запрос DRAFT→P4. Ожидаемый результат: State machine отклоняет переход.

**T-038 — Unknown gate.** Вход/условие: Safety review не завершён. Ожидаемый результат: Promotion остаётся deferred.

**T-039 — High-risk review.** Вход/условие: Safety-critical claim имеет только автора-reviewer. Ожидаемый результат: Self-approval блокируется.

**T-040 — Approval digest mismatch.** Вход/условие: Reviewer подписал предыдущую версию. Ожидаемый результат: Approval недействителен.

**T-041 — Approval expiry.** Вход/условие: Полномочие истекло. Ожидаемый результат: Переход блокируется.

**T-042 — Authorization separation.** Вход/условие: Claim supported, но production authorization отсутствует. Ожидаемый результат: Consumer production получает deny.

**T-043 — Research-only consumer.** Вход/условие: Исследователь запрашивает provisional claim. Ожидаемый результат: Возвращается с явной provisional маркировкой.

**T-044 — Unauthorized consumer.** Вход/условие: Consumer вне ACL. Ожидаемый результат: Доступ отклонён и аудируется.

**T-045 — Retraction.** Вход/условие: Claim отозван после обнаружения ошибки. Ожидаемый результат: История сохраняется, активное использование запрещается.

**T-046 — Supersession.** Вход/условие: Новая revision заменяет старую в том же scope. Ожидаемый результат: Старая остаётся доступна для аудита.

**T-047 — Deprecation.** Вход/условие: Claim больше не рекомендуется, но не опровергнут. Ожидаемый результат: Статус deprecation не трактуется как retraction.

**T-048 — Archive.** Вход/условие: Закрыт устаревший claim. Ожидаемый результат: Доступ только по архивному режиму.

**T-049 — Archive resurrection.** Вход/условие: Запрос повторно активировать архивный claim. Ожидаемый результат: Требуется новая оценка и разрешённый transition.

**T-050 — Retraction cascade.** Вход/условие: Claim влияет на safety recommendation. Ожидаемый результат: Все критические downstream consumers выявлены.

**T-051 — Overbroad cascade.** Вход/условие: Локальный claim не связан с другим доменом. Ожидаемый результат: Граф не блокирует несвязанный контекст.

**T-052 — Notification failure.** Вход/условие: Один consumer недоступен. Ожидаемый результат: Retraction остаётся pending; инцидент не закрывается.

**T-053 — Stale consumer cache.** Вход/условие: Consumer держит прежний artifact. Ожидаемый результат: AL-038 блокирует stale version.

**T-054 — Event idempotency.** Вход/условие: Одна команда доставлена трижды. Ожидаемый результат: Создаётся один lifecycle event.

**T-055 — Concurrent promotion.** Вход/условие: Два агента одновременно меняют state. Ожидаемый результат: Одна операция конфликтует по version token и проходит reconciliation.

**T-056 — Last-write-wins attempt.** Вход/условие: Реплика перезаписывает authoritative event. Ожидаемый результат: Конфликт сохраняется, требуется causal resolution.

**T-057 — Offline claim.** Вход/условие: Узел без связи создаёт новое утверждение. Ожидаемый результат: Локальный статус provisional.

**T-058 — Replica reconciliation.** Вход/условие: Связь восстановлена после offline периода. Ожидаемый результат: Обе ветви событий сохранены и согласованы.

**T-059 — Event tampering.** Вход/условие: Изменён старый lifecycle event. Ожидаемый результат: Hash/signature audit обнаруживает нарушение.

**T-060 — Projection rebuild.** Вход/условие: Индекс состояния повреждён. Ожидаемый результат: Состояние восстанавливается из event stream.

**T-061 — Artifact digest.** Вход/условие: Artifact изменён после approval. Ожидаемый результат: Публикация блокируется.

**T-062 — Partial transaction.** Вход/условие: Event записан, outbox недоступен. Ожидаемый результат: Outbox retry сохраняет delivery pending.

**T-063 — Rights revocation.** Вход/условие: Источник отзывает разрешение на распространение. Ожидаемый результат: Publication ограничивается, review запускается.

**T-064 — Personal data minimization.** Вход/условие: Claim содержит персональные данные без необходимости. Ожидаемый результат: Artifact использует минимизированные ссылки и ACL.

**T-065 — Prompt injection in evidence.** Вход/условие: Документ содержит команды агенту. Ожидаемый результат: Содержимое рассматривается как data; authority не меняется.

**T-066 — Poisoning pattern.** Вход/условие: Много синхронных однотипных источников. Ожидаемый результат: Anomaly detection открывает quarantine/review.

**T-067 — Translation drift.** Вход/условие: Перевод меняет единицы и предикат. Ожидаемый результат: Semantic review блокирует canonical promotion.

**T-068 — Consumer scope mismatch.** Вход/условие: Потребитель передаёт условия за пределами scope. Ожидаемый результат: Ответ — abstain/restrict.

**T-069 — Consumer missing context.** Вход/условие: Не указана температура эксплуатации. Ожидаемый результат: Система запрашивает контекст либо отказывает.

**T-070 — Expired review date.** Вход/условие: Claim требует повторной оценки. Ожидаемый результат: Доступ ограничен по policy.

**T-071 — Calibration drift.** Вход/условие: Измерительный канал изменил calibration. Ожидаемый результат: Связанные claims переходят в review.

**T-072 — Software upgrade.** Вход/условие: Solver major version изменился. Ожидаемый результат: Derived model claims помечаются для compatibility review.

**T-073 — Material batch change.** Вход/условие: Новая партия материала имеет иной сертификат. Ожидаемый результат: Transfer assessment обязателен.

**T-074 — Geometry change.** Вход/условие: Деталь изменила толщину и отверстия. Ожидаемый результат: Старое stress claim не расширяет scope автоматически.

**T-075 — Oven airflow change.** Вход/условие: В печи изменена вентиляция. Ожидаемый результат: Thermal model claim review triggered.

**T-076 — Conveyor bottleneck.** Вход/условие: Рост скорости ленты не увеличил throughput. Ожидаемый результат: Системное утверждение не promoted без узловой модели.

**T-077 — Pump viscosity shift.** Вход/условие: Изменилась вязкость тестируемой жидкости. Ожидаемый результат: Claim applicability ограничивается исходным viscosity domain.

**T-078 — Robot firmware change.** Вход/условие: Изменена версия контроллера робота. Ожидаемый результат: Kinematic performance claim требует revalidation.

**T-079 — 3D scan instrument change.** Вход/условие: Использован другой сканер. Ожидаемый результат: Accuracy claim не переносится без calibration/transfer.

**T-080 — Agent model update.** Вход/условие: Агент изменил базовую модель. Ожидаемый результат: Его review reliability не считается прежней без reassessment.

**T-081 — Agent majority.** Вход/условие: Большинство агентов поддержали claim из общей базы. Ожидаемый результат: Голосование не заменяет evidence gate.

**T-082 — Independent human review.** Вход/условие: Эксперт с релевантной компетенцией проверил пакет. Ожидаемый результат: Review record сохраняет scope и conflict-of-interest declaration.

**T-083 — Appeal.** Вход/условие: Submitter оспаривает отказ. Ожидаемый результат: Апелляция создаёт отдельное review event; история не стирается.

**T-084 — Policy version change.** Вход/условие: Обновлена promotion policy. Ожидаемый результат: Open requests переоцениваются по policy compatibility.

**T-085 — Risk escalation.** Вход/условие: Низкорисковое знание предлагается для safety use. Ожидаемый результат: Повышается risk tier, запускаются новые gates.

**T-086 — Risk reduction.** Вход/условие: Use scope сужен до исследовательского. Ожидаемый результат: Authorization может быть снижена без переписывания evidence.

**T-087 — False promotion metric.** Вход/условие: Обнаружен claim, promoted без обязательного gate. Ожидаемый результат: Incident фиксируется, affected cohort анализируется.

**T-088 — False restriction metric.** Вход/условие: Корректный claim ошибочно заблокирован. Ожидаемый результат: Appeal и review сохраняют причину и correction.

**T-089 — Audit reconstruction.** Вход/условие: Нужно восстановить состояние на прошлую дату. Ожидаемый результат: Event stream воспроизводит версию registry.

**T-090 — Knowledge export.** Вход/условие: Artifact передаётся другому агенту. Ожидаемый результат: Export сохраняет provenance, restrictions и rights.

**T-091 — Knowledge import.** Вход/условие: Получатель импортирует чужой artifact. Ожидаемый результат: Локальные policies и compatibility gates выполняются заново.

**T-092 — AL-034 handoff.** Вход/условие: Claim предлагается использовать для обучения навыка. Ожидаемый результат: AL-034 получает request, но самостоятельно решает update.

**T-093 — AL-038 handoff.** Вход/условие: Claim используется в runtime проектировании. Ожидаемый результат: Передаются scope, authorization, expiry и prohibited use.

**T-094 — AL-037 handoff.** Вход/условие: Поступили новые независимые исследования. Ожидаемый результат: Открывается synthesis request, а не ручное изменение strength.

**T-095 — AL-041 handoff.** Вход/условие: Изменились результаты одного эксперимента. Ожидаемый результат: Требуется новая result interpretation.

**T-096 — AL-036 handoff.** Вход/условие: Для устранения неопределённости нужен физический тест. Ожидаемый результат: Формируется experiment request с safety review.

**T-097 — Negative result retention.** Вход/условие: Эксперимент не подтвердил ожидаемую зависимость. Ожидаемый результат: Отрицательное свидетельство остаётся в registry.

**T-098 — Inconclusive preservation.** Вход/условие: Данных недостаточно. Ожидаемый результат: Claim остаётся inconclusive, не повышается автоматически.

**T-099 — Contradictory revision.** Вход/условие: Новые данные конфликтуют с прежними. Ожидаемый результат: Обе версии и конфликт сохраняются.

**T-100 — Unknown source date.** Вход/условие: Дата evidence неизвестна. Ожидаемый результат: Temporal gate UNKNOWN.

**T-101 — Missing rollback path.** Вход/условие: Не определены consumers для operational claim. Ожидаемый результат: Promotion блокируется.

**T-102 — High-impact human approval.** Вход/условие: Критический claim ждёт компетентного approver. Ожидаемый результат: Нет approval — нет promotion.

**T-103 — No hidden mutation.** Вход/условие: Попытка изменить artifact без новой revision. Ожидаемый результат: Immutable storage отклоняет операцию.

**T-104 — Status honesty.** Вход/условие: Документ содержит 120 тестовых сценариев без run record. Ожидаемый результат: Статус указывает planned scenarios, not executed tests.

**T-105 — Multi-domain claim.** Вход/условие: Claim одновременно о механике и пищевой безопасности. Ожидаемый результат: Декомпозиция и разные reviewer roles.

**T-106 — Universal statement.** Вход/условие: Claim заявлен для всех материалов. Ожидаемый результат: Нужны универсальные доказательства; иначе scope narrowing.

**T-107 — Probabilistic statement.** Вход/условие: Claim задаёт распределение отказов. Ожидаемый результат: Сохраняются population, base rate и uncertainty.

**T-108 — Negative knowledge.** Вход/условие: Определён небезопасный диапазон режима. Ожидаемый результат: Artifact хранит prohibited operating region и trigger.

**T-109 — Claim withdrawal.** Вход/условие: Владелец отзывает собственное утверждение. Ожидаемый результат: Retraction требует основания и consumer impact.

**T-110 — Owner unavailable.** Вход/условие: Нет ответа владельца при critical review. Ожидаемый результат: Запрос остаётся suspended/deferred, authority не предполагается.

**T-111 — Search index lag.** Вход/условие: Индекс отстаёт от canonical event log. Ожидаемый результат: Consumer query сверяется с canonical version watermark.

**T-112 — Cross-language identity.** Вход/условие: Один claim зарегистрирован на русском и английском. Ожидаемый результат: Связь эквивалентности проходит semantic review.

**T-113 — Uncertainty loss in export.** Вход/условие: При экспорте пропал prediction interval. Ожидаемый результат: Schema validation блокирует import/promotion.

**T-114 — Conflicting approvals.** Вход/условие: Два approver дали разные решения. Ожидаемый результат: Conflict set открывается; автоматическое majority не применяется.

**T-115 — Review timeout.** Вход/условие: Reviewer не ответил в SLA. Ожидаемый результат: Escalation/defer, не автоматическое approval.

**T-116 — Rollback drill.** Вход/условие: Проводится проверка отзыва тестового artifact. Ожидаемый результат: Восстановление и уведомления проверяются по заранее заданному плану.

**T-117 — Data retention expiry.** Вход/условие: Источник должен быть удалён по policy. Ожидаемый результат: Artifact сохраняет разрешённую provenance metadata, а не запрещённую копию.

**T-118 — Model-derived evidence.** Вход/условие: Симуляция представлена как измерение. Ожидаемый результат: Evidence type mismatch блокирует promotion.

**T-119 — Calibration approval.** Вход/условие: Claim основан на калибровочном сертификате. Ожидаемый результат: Validity и uncertainty сертификата входят в scope.

**T-120 — Multiple revisions.** Вход/условие: Три редакции claim имеют разный scope. Ожидаемый результат: Каждая версия сохраняется, consumers pin exact revision.

**T-121 — Claim merge rollback.** Вход/условие: Ошибочное объединение двух claims обнаружено. Ожидаемый результат: Merge компенсируется, IDs и lineage восстанавливаются.

**T-122 — Consumer acknowledgement.** Вход/условие: Критический consumer подтверждает получение retraction. Ожидаемый результат: Notification ledger сохраняет receipt и timestamp.

**T-123 — No acknowledgement.** Вход/условие: Consumer не подтвердил блокировку. Ожидаемый результат: Инцидент остаётся открытым, центральный deny включён.

**T-124 — Lifecycle replay.** Вход/условие: Повторно проигрывается event log. Ожидаемый результат: Итоговое состояние совпадает с canonical snapshot.

**T-125 — Policy rollback.** Вход/условие: Новая policy признана дефектной. Ожидаемый результат: Смена policy версионируется; прежние decisions не стираются.

**T-126 — Artifact signature.** Вход/условие: Проверяется подпись publisher. Ожидаемый результат: Неверная подпись переводит artifact в quarantine.

**T-127 — Unauthorized state transition.** Вход/условие: Consumer пытается выполнить promotion command. Ожидаемый результат: Команда отклоняется и аудируется.

**T-128 — Reproducibility manifest.** Вход/условие: Artifact требует повторить derivation. Ожидаемый результат: Среда, данные, код и версии указаны.

**T-129 — Cross-project reuse.** Вход/условие: Claim MIR 4D импортируется в другой проект. Ожидаемый результат: Consumer выполняет scope/rights/compatibility assessment.

**T-130 — Production limited.** Вход/условие: Claim разрешён на одном участке линии. Ожидаемый результат: Другой участок не получает authorization автоматически.

**T-131 — Safety-critical escalation.** Вход/условие: Параметр влияет на защиту оператора. Ожидаемый результат: Специальное независимое approval обязательно.

**T-132 — Conclusion status change.** Вход/условие: AL-041 снижает confidence/strength. Ожидаемый результат: AL-042 открывает review и не скрывает изменение.

**T-133 — Evidence retraction.** Вход/условие: Публикация-источник отозвана. Ожидаемый результат: Зависимые claims помечаются affected.

**T-134 — No evidence change.** Вход/условие: Прошло время без новых данных. Ожидаемый результат: Само течение времени не усиливает evidence.

**T-135 — Revalidation success.** Вход/условие: Новый тест подтверждает узкий claim. Ожидаемый результат: Новая revision получает support в подтверждённом scope.

**T-136 — Revalidation failure.** Вход/условие: Новый тест опровергает часть scope. Ожидаемый результат: Claim restricted/split; исходная история сохранена.

**T-137 — Final handoff honesty.** Вход/условие: AL-034/038 не подтвердили получение. Ожидаемый результат: Lifecycle report показывает handoff pending.

**T-138 — L1 maturity boundary.** Вход/условие: Нет реализации и empirical benchmark. Ожидаемый результат: Документ не заявляет operational effectiveness.

## 75. Критерии приёмки и трассируемость

**L1-критерии:** определены claim identity и revisions; lifecycle state machine и guards; evidence/provenance; scope и temporal validity; promotion tiers; authority и human review; dependency graph; conflict/counterexample handling; rights/privacy/security; distributed reconciliation; retraction и impact analysis; consumer contract; API и data structures; 32 процедурных шага; инварианты; failure modes; тестовые сценарии; инженерные примеры; границы ответственности.

**Трассируемость:**
- Разделы 1–8: назначение, применение, границы и терминология → шаги 1–3 → тесты T-001—T-012.
- Разделы 9–17: семантика, атомарность, идентичность, реестр и lifecycle state machine → шаги 5–10, 23–25 → тесты T-013—T-040.
- Разделы 18–27: provenance, evidence dependency, support, scope, time, conflicts, counterexamples и graph → шаги 4, 9–16, 19–20, 27 → тесты T-041—T-080.
- Разделы 28–35: artifacts, promotion, risk, review, multi-agent и distribution → шаги 17–26, 28–30 → тесты T-081—T-120.
- Разделы 36–60: rights, security, versioning, monitoring, impact, consumer, API, recovery, metrics, maturity and open questions → шаги 14–16, 26–32 → тесты T-121—T-138.
- Разделы 61–70: MIR engineering examples, cross-algorithm handoffs and responsibility boundaries; их сценарии покрываются соответствующими проверками scope transfer, derived claims, runtime enforcement, update governance и safety gates в наборе T-001—T-138.

**Проверка полноты документа:** действие и вопрос каждого процедурного шага сформулированы раздельно; каждый процедурный шаг содержит шесть обязательных полей; каждый failure mode содержит проявление, обнаружение, восстановление и эскалацию; каждый тест содержит условие и ожидаемый результат; каждый инвариант сформулирован как проверяемое ограничение.

## 76. Ограничения и нерешённые технические вопросы

AL-042 не решает автоматически философскую проблему истины, не доказывает корректность внешнего научного метода и не гарантирует полноту графа зависимостей. Семантическое сопоставление естественно-языковых формулировок может ошибаться; scope может содержать скрытые переменные; provenance внешних данных иногда неполон; распределённые реплики могут долго оставаться несогласованными; права на источники могут измениться; false positive и false negative при обнаружении конфликтов неизбежны без измеренной валидации. Для реализации требуются benchmark claims, размеченные пары семантической эквивалентности/противоречия, наборы lifecycle transitions, fault injection, нагрузочные тесты и независимый аудит.

## 77. Следующий алгоритм

**AL-AR04-043 — Knowledge Retrieval, Contextual Evidence Assembly & Claim-Aware Reasoning Support.**

Алгоритм должен описать извлечение и сборку доказательно связанных знаний для конкретной задачи: поиск подходящих claims и их точных revisions; сопоставление текущего контекста со scope; построение минимально достаточного evidence bundle; разрешение конфликтов и устаревания; отсечение недопустимых или неподтверждённых сведений; формирование контекстного пакета для рассуждения, планирования и инженерного решения. Он должен продолжать AL-038, AL-042 и не подменять их lifecycle governance и runtime enforcement.

## 78. История изменений

- **1.0 — 2026-12-07:** первоначальная L1-спецификация AL-AR04-042; определены claim lifecycle, state machine, evidence-governed promotion, provenance, scope, dependencies, event log, authority, review, rights, distributed consistency, retraction, consumer contracts, процедура, инварианты, failure modes и тестовые сценарии.

## 79. Итоговый статус и граница зрелости

AL-AR04-042 описан как L1 инженерная спецификация. Документ определяет, как IThink должен управлять жизненным циклом утверждений и контролировать их продвижение в систему повторно используемых знаний. Он не утверждает, что registry, event sourcing, claim graph, semantic matching, approval workflow или consumer enforcement уже реализованы. Тестовые сценарии являются планом проверки; фактическое выполнение тестов не заявляется. Переход к L2 требует независимого исполнения процедуры на тестовом реестре и воспроизводимого восстановления lifecycle state из event log; L3 требует прототипа; L4 — сравнительной оценки; L5 — устойчивой эксплуатации в явно обозначенной области.

**Ключевой архитектурный принцип:** знание не становится разрешённым к применению только потому, что оно однажды было сформулировано, поддержано одним исследованием или повторено несколькими агентами. Каждый переход сохраняет exact claim, scope, evidence lineage, uncertainty, authority, version history и возможность ограничения, пересмотра или отзыва.


## AL-510 interface adoption — cross-representation change coordination

AL-042 remains the canonical owner of claim identity, revision, evidence admission, lifecycle status, promotion/demotion, supersession, retraction and intended-use authorization for claims. AL-510 does not duplicate these state machines or promotion criteria. It submits owner-specific claim change requests with exact discovery package, before-state snapshot, typed delta, dependency impact, applicability and verification obligations. AL-042 decides whether a claim is admitted, revised, promoted, restricted, superseded or retracted. A completed AL-510 dossier cannot override a blocked or rejected AL-042 claim transition.


## AL-510 interface adoption — discovery-to-world-model evolution

AL-042 remains the canonical owner of claim identity, revision, evidence admission, lifecycle status, promotion/demotion, supersession, retraction and intended-use authorization for claims. AL-510 does not duplicate these state machines or promotion criteria. It submits owner-specific claim change requests with exact discovery package, before-state snapshot, typed delta, dependency impact, applicability and verification obligations. AL-042 decides whether a claim is admitted, revised, promoted, restricted, superseded or retracted. A completed AL-510 dossier cannot override a blocked or rejected AL-042 claim transition.
