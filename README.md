# IThink — практическое алгоритмическое мышление

> **Обязательное правило для всех участников:** `ITHINK_NO_SIMPLIFICATION = TRUE`. Запрет упрощать содержание, алгоритмы и процедуры закреплён в корневом [AGENTS.md](AGENTS.md). Ознакомление с ним обязательно до начала любой работы с репозиторием.


Исследовательский проект о том, как представить человеческое мышление в виде понятных, воспроизводимых и проверяемых операций.

**Главная задача:** человек берёт книгу или другой источник, разбирает материал на атомарные смысловые единицы (леммы), вручную проходит последовательность мыслительных операций и формирует обоснованный, проверяемый результат или решение.

## Принцип работы

Каждый алгоритм оформляется как простой рецепт:

1. **Вход** — какая информация поступает.
2. **Цель** — зачем выполняется операция.
3. **Действия** — что именно нужно сделать, шаг за шагом.
4. **Выход** — какой промежуточный результат должен получиться.
5. **Проверка** — как обнаружить ошибку или неполноту.
6. **Возврат** — при каких условиях нужно вернуться к предыдущему этапу.

Основной цикл:

**Получить информацию → выделить леммы → понять → связать с памятью → построить представление → сформировать гипотезы → проверить → сравнить варианты → принять решение → объяснить результат → получить обратную связь.**

## Научная позиция

IThink — не утверждение, что мозг работает как последовательный конвейер или что каждая мыслительная функция находится в отдельном участке мозга. Мозговые функции обеспечиваются распределёнными взаимодействующими сетями и протекают параллельно.

В проекте нейроанатомические и когнитивные сведения служат научно ориентированной картой для разработки ручных процедур мышления. Каждое практическое правило должно постепенно получить научное обоснование, критерии проверки и оценку ограничений.



## Интеграция MIR Web / Риты

- [Пакет исходных знаний MIR Web / Rita](AGI_php/knowledge/source_snapshot/README.md) — полный побайтовый снимок 5 831 файла (2 279 SQL `Rita/kb`, 509 PHP `Rita/brain`, `lex`, `docs`, `contracts`, `ai-engineer` и др.), адаптированные алгоритмы и границы совместимости.
- [Манифест полного переноса](AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json) — SHA-256 и Git blob SHA-1 для каждого файла; 5 831 файл, 281 каталог.
- [Полный inventory Rita/kb](AGI_php/knowledge/source_snapshot/SOURCE_INVENTORY.json) — 3 741 файловых объекта и 134 каталога (исторический Git-инвентарь).
- [Аудит переноса MIR Web → IThink](docs/brain/Hippocampus/MIR_WEB_TO_ITHINK_KNOWLEDGE_TRANSFER.md) — происхождение, лицензии, зависимости и план дальнейшей адаптации.
- [Ручная и PHP-спецификация KB pipeline](docs/brain/Hippocampus/RITA_KB_FULL_TRANSFER_MANUAL_ALGORITHM.md) — пошаговые алгоритмы для выполнения на бумаге и команды PHP; [EXP-110](docs/brain/Hippocampus/EXP-110_RITA_KB_FULL_TRANSFER_PIPELINE.md) — локальный отчёт проверки.
- [Единый мозг: интеграция возможностей и capability runtime](docs/brain/Brainstem/UNIFIED_BRAIN_CAPABILITY_RUNTIME.md) — новая параллельная версия: одна Cognitive Identity, один Working State, одна память `unified_memory`, единый реестр внутренних процедур; [EXP-111](docs/brain/Brainstem/EXP-111_UNIFIED_MIND_CAPABILITY_RUNTIME_VALIDATION.md) — локальный отчёт проверки.

- **AL-AR04-655 — Checkpoint-Bound Recovery Evidence Reconciliation:** [спецификация](docs/architecture/00AR-04_AL-AR04-655_CHECKPOINT_BOUND_RECOVERY_EVIDENCE.md), [PHP-компонент](AGI_php/src/Memory/WorkingStateRecoveryEvidenceReconciler.php), [EXP-655](docs/experiments/655_AL655_CHECKPOINT_BOUND_RECOVERY_EVIDENCE.md) — связывает точный хеш Working State checkpoint, отчёт проверки истории, шестидоменный inventory и аудит AL-654; разделяет структурные дефекты и неполноту свидетельств, не выбирает точку восстановления и не разрешает restore/replay.
- **AL-AR04-656 — Recovery Dependency Closure Verification:** [спецификация](docs/architecture/00AR-04_AL-AR04-656_RECOVERY_DEPENDENCY_CLOSURE.md), [PHP-компонент](AGI_php/src/Memory/RecoveryDependencyClosureVerifier.php), [EXP-656](docs/experiments/656_AL656_RECOVERY_DEPENDENCY_CLOSURE.md) — вычисляет транзитивное замыкание от явных корней, выявляет циклы, противоречия и отсутствующие привязки версий; не доказывает доступность байтов и не разрешает восстановление.
- **AL-AR04-657 — Recovery Source Object Availability and Integrity Verification:** [спецификация](docs/architecture/00AR-04_AL-AR04-657_RECOVERY_SOURCE_OBJECT_VERIFICATION.md), [reader contract](AGI_php/src/Memory/RecoverySourceObjectReader.php), [PHP-компонент](AGI_php/src/Memory/RecoverySourceObjectAvailabilityVerifier.php), [EXP-657](docs/experiments/657_AL657_RECOVERY_SOURCE_OBJECT_VERIFICATION.md) — получает точные версии объектов через read-only reader, повторно вычисляет SHA-256 и различает отсутствие, отказ доступа, неверную версию и повреждение; не разрешает восстановление.
- **AL-AR04-658 — Concrete Memory Core Recovery Source Reader:** [спецификация](docs/architecture/00AR-04_AL-AR04-658_MEMORY_CORE_RECOVERY_READER.md), [PHP-адаптер](AGI_php/src/Memory/MemoryRepositoryRecoverySourceObjectReader.php), [EXP-658](docs/experiments/658_AL658_MEMORY_CORE_RECOVERY_READER.md) — первый конкретный read-only адаптер `long_term_memory`: точный `memory-record:<id>@<version>`, проверка хеша полной записи и полезной нагрузки; остальные пять доменов не покрывает.
- **AL-AR04-659 — Deterministic Recovery Source Reader Routing:** [спецификация](docs/architecture/00AR-04_AL-AR04-659_RECOVERY_SOURCE_READER_ROUTING.md), [PHP-маршрутизатор](AGI_php/src/Memory/RecoverySourceObjectReaderRouter.php), [EXP-659](docs/experiments/659_AL659_RECOVERY_SOURCE_READER_ROUTING.md) — явная маршрутизация по префиксу, выбор наиболее специфичного маршрута, отказ без fallback для неподключённых доменов.
- **AL-AR04-660 — Recovery Source Domain Coverage Auditor:** [спецификация](docs/architecture/00AR-04_AL-AR04-660_RECOVERY_SOURCE_DOMAIN_COVERAGE.md), [PHP-аудитор](AGI_php/src/Memory/RecoverySourceDomainCoverageAuditor.php), [EXP-660](docs/experiments/660_AL660_RECOVERY_SOURCE_DOMAIN_COVERAGE.md) — явное domain→reader-prefix покрытие, выявление отсутствующих маршрутов и неразмеченных объектов; не выдаёт маршрутизацию за доступность, целостность или готовность восстановления.
- **AL-AR04-661 — Recovery Evidence Gate Evaluator:** [спецификация](docs/architecture/00AR-04_AL-AR04-661_RECOVERY_EVIDENCE_GATE.md), [PHP-оценщик](AGI_php/src/Memory/RecoveryEvidenceGateEvaluator.php), [EXP-661](docs/experiments/661_AL661_RECOVERY_EVIDENCE_GATE.md) — проверка согласованности AL-656/657/660, общих fingerprints инвентаризации и closure, полноты чтения и SHA-256; положительный результат остаётся review-required и не разрешает восстановление.
- **AL-AR04-662 — Dependency Inventory Temporal Consistency Auditor:** [спецификация](docs/architecture/00AR-04_AL-AR04-662_TEMPORAL_CONSISTENCY.md), [PHP-аудитор](AGI_php/src/Memory/DependencyInventoryTemporalConsistencyAuditor.php), [EXP-662](docs/experiments/662_AL662_TEMPORAL_CONSISTENCY.md) — проверка ревизионной привязки шести доменов, временных интервалов наблюдения и явное разделение пересечения интервалов и доказательства общей атомарной snapshot-границы.
- **AL-AR04-663 — Cross-Domain Snapshot Protocol:** [спецификация](docs/architecture/00AR-04_AL-AR04-663_CROSS_DOMAIN_SNAPSHOT_PROTOCOL.md), [контракт участника](AGI_php/src/Memory/CrossDomainSnapshotParticipant.php), [PHP-протокол](AGI_php/src/Memory/CrossDomainSnapshotProtocol.php), [EXP-663](docs/experiments/663_AL663_CROSS_DOMAIN_SNAPSHOT_PROTOCOL.md) — prepare/read/verify/release для шести доменов; глобальная атомарность заявляется только при едином глобальном snapshot ID и подтверждении каждого участника.
- **AL-AR04-664 — Snapshot Change Journal and Lifecycle Auditor:** [спецификация](docs/architecture/00AR-04_AL-AR04-664_SNAPSHOT_CHANGE_JOURNAL.md), [PHP-журнал](AGI_php/src/Memory/SnapshotChangeJournal.php), [EXP-664](docs/experiments/664_AL664_SNAPSHOT_CHANGE_JOURNAL.md) — канонический SHA-256 hash-chain, привязка operation/revision, проверка последовательности событий и конечных состояний каждого домена; целостность хэша не выдаётся за подлинность источника.
- **AL-AR04-665 — Snapshot Journal Anchor and Retention Verification:** [спецификация](docs/architecture/00AR-04_AL-AR04-665_SNAPSHOT_JOURNAL_ANCHOR.md), [PHP-компонент](AGI_php/src/Memory/SnapshotJournalAnchor.php), [EXP-665](docs/experiments/665_AL665_SNAPSHOT_JOURNAL_ANCHOR.md) — контрольная точка полного журнала, привязка количества событий и terminal SHA-256, обнаружение удаления префикса, усечения хвоста и изменения журнала; независимое внешнее хранение не имитируется.
- **AL-AR04-666 — External Anchor Storage Contract and Trust Verification:** [спецификация](docs/architecture/00AR-04_AL-AR04-666_EXTERNAL_ANCHOR_TRUST.md), [контракт хранилища](AGI_php/src/Memory/SnapshotJournalAnchorStore.php), [PHP-верификатор](AGI_php/src/Memory/SnapshotJournalAnchorTrustVerifier.php), [EXP-666](docs/experiments/666_AL666_EXTERNAL_ANCHOR_TRUST.md) — контракт независимого хранения и Ed25519-проверка подписи, ключа, последовательности и предыдущей контрольной точки; внешнее хранение и юридическая идентичность ключа не считаются доказанными.

## Единый разум IThink

**Архитектурная константа:** IThink — одна когнитивная система с одной идентичностью, единым рабочим состоянием, общей долговременной памятью, моделью мира и контуром целей, решений и обучения. Восприятие, память, внимание, рассуждение, планирование и другие области — функции и навыки одного разума, а не самостоятельные внутренние агенты.

- [Конституция единого разума](docs/architecture/00_UNIFIED_MIND_ARCHITECTURE_CONSTITUTION.md) — нормативная модель всей архитектуры.
- [AL-AR04-073 — Единый когнитивный runtime](docs/architecture/00AR-04_AL-AR04-073_UNIFIED_COGNITIVE_RUNTIME_FUNCTIONAL_SKILL_INVOCATION_SHARED_STATE_LONG_TERM_MEMORY.md) — контракты идентичности, навыков, общего состояния и памяти.
- Параллельные процессы и внешние модели/исполнители — инфраструктура и внешние источники, не самостоятельные внутренние разумы.


## Предметные компетенции и навыки AGI

- [Стандарт спецификации компетенций и навыков](docs/architecture/00_SKILL_AND_COMPETENCY_SPECIFICATION_STANDARD.md) — обязательная структура компетенций, навыков, предметных алгоритмов, контрактов, тестов и уровней зрелости.
- [Границы авторства и передача задач агентам](docs/architecture/00_SKILL_AUTHORING_BOUNDARY_AND_AGENT_HANDOFF.md) — как делегировать предметные области внешним агентам без дублирования алгоритмов единого разума.

## Перенос алгоритмических знаний между предметными областями

- [AL-AR04-272-32 — обобщение алгоритмов, перенос знаний и обнаружение применимости](docs/architecture/00AR-04_AL-AR04-272-32_ALGORITHM_GENERALIZATION_TRANSFER_AND_APPLICABILITY_DISCOVERY.md) — типизированное сопоставление структур, причинных механизмов, математических отношений и процедур; адаптация алгоритмов к новым областям; выявление отрицательного переноса и границ применимости.
- [EXP-156 — проверка междоменного переноса](docs/experiments/156_AL272_32_CROSS_DOMAIN_TRANSFER_VALIDATION_PLAN.md) — 140 сценариев, NOT_STARTED.

- [Аудит покрытия архитектуры AGI на 2026-12-17](docs/experiments/23_AGI_SPECIFICATION_COVERAGE_AUDIT_2026-12-17.md) — предварительная оценка документального покрытия, пробелы и план дальнейшей проверки.


## Исторический опыт и созидательное преобразование знаний

- [Принцип преобразования исторического опыта человечества в проверяемые созидательные знания](docs/principles/HUMANITY_KNOWLEDGE_CONVERSION_PRINCIPLE.md) — обязательный жизненный цикл извлечения, формализации, оценки риска, повторной гражданской постановки, независимой проверки и допуска; включает машинный admission gate в PHP runtime.

- [Спецификация графа происхождения исторических знаний](docs/principles/HISTORICAL_KNOWLEDGE_LINEAGE_GRAPH_SPEC.md) — типизированные записи и связи между источниками, кандидатами методов, научными методами, гражданскими применениями и независимыми проверками.
- [EXP-89 — проверка графа происхождения](docs/experiments/89_HISTORICAL_KNOWLEDGE_LINEAGE_GRAPH_VALIDATION_PLAN.md) — 22 сценария; локальное выполнение не подтверждено.
- Реализация: AGI_php/src/HistoricalKnowledgeLineageValidator.php; тесты: AGI_php/tests/run.php.

## Совместная разработка и обучение

- **[Совместная разработка IThink: обучение через создание реального проекта](docs/development/HUMAN_TEACHER_COLLABORATIVE_DEVELOPMENT.md)** — действующий формат: проектируем и пишем единую систему без деления на учебные уроки; человек самостоятельно набирает и проверяет C++-код, а ИИ объясняет, что, как и почему делать.

## Развитие проекта

- **[Дорожная карта и программа развития](docs/roadmap/README.md)** — фазы, архитектурные улучшения, ближайший план работ и программа исследований.
- **[Источники, доказательства и уровни уверенности](docs/sources/README.md)** — система учёта научных оснований, уровни уверенности, ключевые источники и открытые вопросы.
- [Research 15 — сравнительная нейронаука и когнитивные алгоритмы животных](docs/sources/15_COMPARATIVE_NEUROSCIENCE_AND_CROSS_SPECIES_COGNITIVE_ALGORITHMS.md) — исследования гиппокампальных карт и replay, птичьего паллиума, грибовидных тел насекомых, центрального комплекса и распределённого управления осьминога.
- [Research 16 — иерархическая память и выборочная консолидация](docs/sources/16_HIERARCHICAL_MEMORY_REPRESENTATIONS_AND_SELECTIVE_CONSOLIDATION.md) — генеративная реконструкция, приоритет повторного анализа, происхождение элементов памяти и защита от схемных искажений.
- [Research 17 — внимание, приоритетный отбор и когнитивный контроль](docs/sources/17_ATTENTION_PRIORITY_SELECTION_AND_COGNITIVE_CONTROL.md) — распределённый контроль внимания, priority maps, переориентация, история выбора и локальная обработка.
- [Research 18 — внутренние модели, предсказание и контрфактическое рассуждение](docs/sources/18_INTERNAL_MODELS_PREDICTION_ERROR_AND_COUNTERFACTUAL_REASONING.md) — forward/inverse models, hippocampal replay и planning, prediction error, причинные вмешательства и сценарии будущего.
- [Research 19 — причинное активное экспериментирование и различение гипотез](docs/sources/19_CAUSAL_ACTIVE_EXPERIMENT_DESIGN_AND_HYPOTHESIS_DISCRIMINATION.md) — адаптивный выбор вмешательств, различимость моделей, причинные временные ряды и value of information.
- [Research 23 — hippocampal replay и последовательная реактивация опыта](docs/sources/23_HIPPOCAMPAL_REPLAY_SEQUENTIAL_REACTIVATION_AND_EXPERIENCE_BASED_LEARNING.md) — forward/reverse replay, композиционное связывание, приоритетное офлайн-обучение, temporal credit candidates и защита от ложной причинности.

- **[AL-AR04-464 — нейробиология математического, логического и абстрактного мышления](docs/architecture/00AR-04_AL-AR04-464_NEUROBIOLOGY_MATHEMATICAL_LOGICAL_ABSTRACT_REASONING.md)** — 36 алгоритмов; [INV-464 и 10 проекций](docs/experiments/464_AL464_MATHEMATICAL_LOGICAL_INVARIANTS_AND_PROJECTIONS.md); [EXP-377](docs/experiments/377_AL464_MATHEMATICAL_LOGICAL_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 52](docs/sources/52_NEUROBIOLOGY_MATHEMATICAL_LOGICAL_ABSTRACT_REASONING.md). Документальная спецификация L1; без реализации, эмпирических экспериментов, CI и GitHub Actions. Не создаёт отдельный математический интеллект или второй механизм доказательства.

- **[AL-AR04-465 — нейробиология причинного мышления и физического понимания](docs/architecture/00AR-04_AL-AR04-465_NEUROBIOLOGY_CAUSAL_PHYSICAL_REASONING.md)** — 36 алгоритмов; [INV-465 и 10 проекций](docs/experiments/465_AL465_CAUSAL_PHYSICAL_INVARIANTS_AND_PROJECTIONS.md); [EXP-378](docs/experiments/378_AL465_CAUSAL_PHYSICAL_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 53](docs/sources/53_NEUROBIOLOGY_CAUSAL_PHYSICAL_REASONING.md). Документальная спецификация L1; без реализации, эмпирических экспериментов, CI и GitHub Actions. Не создаёт отдельный причинный интеллект, физический симулятор или второй World Model.

- **[AL-AR04-466 — нейробиология целенаправленного поведения, перспективного планирования и иерархического предвосхищения](docs/architecture/00AR-04_AL-AR04-466_NEUROBIOLOGY_GOAL_DIRECTED_PLANNING_HIERARCHICAL_ANTICIPATION.md)** — 37 алгоритмов анализа научных данных; [INV-466 и 10 read-only проекций](docs/experiments/466_AL466_GOAL_PLANNING_INVARIANTS_AND_PROJECTIONS.md); [EXP-379](docs/experiments/379_AL466_GOAL_DIRECTED_PLANNING_RESEARCH_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 54](docs/sources/54_NEUROBIOLOGY_GOAL_DIRECTED_PLANNING_HIERARCHICAL_ANTICIPATION.md). L1, без реализации, эмпирической проверки, CI и GitHub Actions. Не создаёт отдельный планировщик, менеджер целей, память, World Model или исполнительный контур; сохраняет владельцев AL-073/423/441/295/028/023/074/247/427/417.

- **[AL-AR04-467 — нейробиология обучения, нейропластичности, освоения навыков и переноса знаний](docs/architecture/00AR-04_AL-AR04-467_NEUROBIOLOGY_LEARNING_PLASTICITY_SKILL_TRANSFER.md)** — 37 алгоритмов анализа научных данных и 69 инвариантов; [INV-467 и 10 read-only проекций](docs/experiments/467_AL467_LEARNING_PLASTICITY_INVARIANTS_AND_PROJECTIONS.md); [EXP-380](docs/experiments/380_AL467_LEARNING_PLASTICITY_RESEARCH_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 55](docs/sources/55_NEUROBIOLOGY_LEARNING_PLASTICITY_CONSOLIDATION_TRANSFER.md) — 14 источников. L1, без реализации, эмпирической проверки, CI и GitHub Actions. Не создаёт отдельный learner, память, prediction-error engine или World Model; сохраняет владельцев AL-073/423/214/074/023/247/441/436/437.

- **[AL-AR04-468 — нейробиология информационного поиска, эпистемической ценности и любознательности](docs/architecture/00AR-04_AL-AR04-468_NEUROBIOLOGY_INFORMATION_SEEKING_EPISTEMIC_VALUE_CURIOSITY.md)** — 37 алгоритмов анализа доказательств, 69 инвариантов; [10 read-only проекций](docs/experiments/468_AL468_INFORMATION_SEEKING_INVARIANTS_AND_PROJECTIONS.md); [EXP-381](docs/experiments/381_AL468_INFORMATION_SEEKING_RESEARCH_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 56](docs/sources/56_NEUROBIOLOGY_INFORMATION_SEEKING_EPISTEMIC_CURIOSITY.md) — 11 библиографических источников и 3 тематические синтезирующие записи. L1, без реализации, эмпирической проверки, CI и GitHub Actions. AL-438 сохраняет discovery/opportunity portfolio, AL-429 — научный цикл; AL-468 не создаёт второй curiosity engine, learner, planner, chooser, память или World Model.

- **[AL-AR04-469 — нейробиология внутренней мотивации, устойчивого интереса и саморегулируемого познания](docs/architecture/00AR-04_AL-AR04-469_NEUROBIOLOGY_INTRINSIC_MOTIVATION_SUSTAINED_INTEREST_SELF_REGULATION.md)** — 37 алгоритмов анализа доказательств, 71 инвариант; [10 read-only проекций](docs/experiments/469_AL469_MOTIVATION_INTEREST_INVARIANTS_AND_PROJECTIONS.md); [EXP-382](docs/experiments/382_AL469_MOTIVATION_INTEREST_RESEARCH_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 57](docs/sources/57_NEUROBIOLOGY_INTRINSIC_MOTIVATION_INTEREST_SELF_REGULATION.md) — 11 библиографических источников и 3 тематические синтезирующие записи. L1, без реализации, эмпирической проверки, CI и GitHub Actions. Не создаёт отдельный motivation engine, goal manager, self-control controller или planner; сохраняет владельцев AL-00L/073/214/423/427/434/438/440/441/466/467/468.
- **[AL-AR04-470 — нейробиология метапознания, уверенности и мониторинга ошибок](docs/architecture/00AR-04_AL-AR04-470_NEUROBIOLOGY_METACOGNITION_CONFIDENCE_ERROR_MONITORING.md)** — 36 алгоритмов анализа доказательств, 78 инвариантов; [10 read-only проекций](docs/experiments/470_AL470_METACOGNITION_INVARIANTS_AND_PROJECTIONS.md); [EXP-383](docs/experiments/383_AL470_METACOGNITION_CONFIDENCE_ERROR_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 58](docs/sources/58_NEUROBIOLOGY_METACOGNITION_CONFIDENCE_ERROR_MONITORING.md) — 9 уникальных публикаций/обзоров и 3 синтезирующие записи (10-я запись — явная ссылка на full text источника 6). L1, без реализации, эмпирической проверки, CI и GitHub Actions. Не создаёт второй confidence estimator, metacognitive controller, epistemic self-model или provenance graph; сохраняет владельцев AL-105/107/435/097/095/100/247/441/427/423/073.
- **[AL-AR04-471 — нейробиология чувства авторства действий и мониторинга результатов](docs/architecture/00AR-04_AL-AR04-471_NEUROBIOLOGY_SENSE_OF_AGENCY_ACTION_OUTCOME_MONITORING.md)** — 36 алгоритмов анализа доказательств, 87 инвариантов; [10 read-only проекций](docs/experiments/471_AL471_AGENCY_INVARIANTS_AND_PROJECTIONS.md); [EXP-384](docs/experiments/384_AL471_AGENCY_ACTION_OUTCOME_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 59](docs/sources/59_NEUROBIOLOGY_SENSE_OF_AGENCY_ACTION_OUTCOME_MONITORING.md) — 12 библиографических источников и 3 синтеза. L1, без реализации, эмпирической проверки, CI и GitHub Actions. Не создаёт второй forward model, agency controller, executor, self-model, provenance graph или World Model; сохраняет владельцев AL-247/095/100/441/427/417/028/420/423/435/214/182/183/073.
- **[AL-AR04-472 — нейробиология телесного представления, пространства и сенсомоторной интеграции](docs/architecture/00AR-04_AL-AR04-472_NEUROBIOLOGY_BODY_SPATIAL_SENSORIMOTOR_MODEL.md)** — 36 алгоритмов анализа доказательств, 87 инвариантов; [10 read-only проекций](docs/experiments/472_AL472_BODY_SPATIAL_INVARIANTS_AND_PROJECTIONS.md); [EXP-385](docs/experiments/385_AL472_BODY_SPATIAL_SENSORIMOTOR_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 60](docs/sources/60_NEUROBIOLOGY_BODY_SPATIAL_SENSORIMOTOR_MODEL.md) — 12 библиографических источников и 3 синтеза. L1, без реализации, эмпирической проверки, CI и GitHub Actions. Не создаёт второй World Model, body/spatial model, forward model, sensor fusion engine, planner, motor controller or executor; сохраняет владельцев AL-423/247/441/214/435/417/028/420/182/183/073.
- **[AL-AR04-473 — нейробиология внимания, нейронные механизмы отбора и когнитивная координация](docs/architecture/00AR-04_AL-AR04-473_NEUROBIOLOGY_ATTENTION_NEURAL_SELECTION_COGNITIVE_COORDINATION.md)** — 36 алгоритмов анализа доказательств, 72 инварианта; [10 read-only evidence views](docs/experiments/473_AL473_ATTENTION_NEUROBIOLOGY_INVARIANTS_AND_VIEWS.md); [EXP-386](docs/experiments/386_AL473_ATTENTION_NEUROBIOLOGY_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 61](docs/sources/61_NEUROBIOLOGY_ATTENTION_NEURAL_SELECTION_COGNITIVE_COORDINATION.md) — 14 библиографических источников и 3 синтеза. L1 evidence supplement для AL-246/439/440/441; не создаёт вторую систему внимания, priority ledger, scheduler, рабочую память или исполнительный контроллер.
- **[AL-AR04-474 — нейробиология временной организации событий и эпизодической непрерывности](docs/architecture/00AR-04_AL-AR04-474_NEUROBIOLOGY_TEMPORAL_EVENT_CONTINUITY_EPISODIC_MEMORY.md)** — 36 алгоритмов анализа доказательств, 74 инварианта; [10 read-only evidence views](docs/experiments/474_AL474_TEMPORAL_EVENT_INVARIANTS_AND_VIEWS.md); [EXP-387](docs/experiments/387_AL474_TEMPORAL_EVENT_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 62](docs/sources/62_NEUROBIOLOGY_TEMPORAL_EVENT_CONTINUITY_EPISODIC_MEMORY.md) — 16 библиографических источников и 3 синтеза. L1 evidence supplement для AL-245/177/178/449/247/436/441; не создаёт вторую эпизодическую память, temporal graph, event store или World Model.
- **[AL-AR04-475 — нейробиология ассоциативной памяти, реляционного вывода и творческой рекомбинации](docs/architecture/00AR-04_AL-AR04-475_NEUROBIOLOGY_ASSOCIATIVE_MEMORY_RELATIONAL_INFERENCE_CREATIVE_RECOMBINATION.md)** — 36 алгоритмов анализа доказательств, 86 инвариантов; [10 read-only evidence views](docs/experiments/475_AL475_ASSOCIATIVE_MEMORY_INVARIANTS_AND_VIEWS.md); [EXP-388](docs/experiments/388_AL475_ASSOCIATIVE_MEMORY_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 63](docs/sources/63_NEUROBIOLOGY_ASSOCIATIVE_MEMORY_RELATIONAL_INFERENCE_CREATIVE_RECOMBINATION.md) — 14 библиографических источников и 3 синтеза. L1 evidence supplement для AL-177/178/180/214/245/247/436/437; не создаёт вторую память, граф знаний, inference engine или творческий runtime.
- **[AL-AR04-476 — нейробиология инсайта, перестройки представления проблемы и инкубации](docs/architecture/00AR-04_AL-AR04-476_NEUROBIOLOGY_INSIGHT_PROBLEM_RESTRUCTURING_FIXATION_INCUBATION.md)** — 36 алгоритмов анализа доказательств, 86 инвариантов; [10 read-only evidence views](docs/experiments/476_AL476_INSIGHT_INVARIANTS_AND_VIEWS.md); [EXP-389](docs/experiments/389_AL476_INSIGHT_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 64](docs/sources/64_NEUROBIOLOGY_INSIGHT_PROBLEM_RESTRUCTURING_FIXATION_INCUBATION.md) — 16 библиографических источников и 3 синтеза. L1 evidence supplement для AL-246/439/440/441/247/245/436/438/475/435; не создаёт отдельный insight engine, creativity engine или incubation scheduler.
- **[AL-AR04-477 — нейробиология научного мышления, построения объяснений и пересмотра теорий](docs/architecture/00AR-04_AL-AR04-477_NEUROBIOLOGY_SCIENTIFIC_REASONING_EXPLANATORY_MODELS_THEORY_CHANGE.md)** — 36 алгоритмов анализа доказательств, 88 инвариантов; [10 read-only evidence views](docs/experiments/477_AL477_SCIENTIFIC_REASONING_INVARIANTS_AND_VIEWS.md); [EXP-390](docs/experiments/390_AL477_SCIENTIFIC_REASONING_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 65](docs/sources/65_NEUROBIOLOGY_SCIENTIFIC_REASONING_EXPLANATORY_MODELS_THEORY_CHANGE.md) — 16 библиографических источников и 3 синтеза. L1 evidence supplement для AL-095/100/247/248/249/250/423/427/435/436/437/441/214/182/183; не создаёт отдельный научный агент, движок теорий или базу объяснений.
- **[AL-AR04-478 — нейробиология экспериментального мышления, активного отбора данных и выбора исследований](docs/architecture/00AR-04_AL-AR04-478_NEUROBIOLOGY_EXPERIMENTAL_REASONING_ACTIVE_SCIENCE.md)** — 36 алгоритмов анализа экспериментального мышления, 93 инварианта; [10 read-only evidence views](docs/experiments/478_AL478_EXPERIMENTAL_REASONING_INVARIANTS_AND_VIEWS.md); [EXP-391](docs/experiments/391_AL478_EXPERIMENTAL_REASONING_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 66](docs/sources/66_NEUROBIOLOGY_EXPERIMENTAL_REASONING_ACTIVE_SCIENCE.md) — 16 библиографических источников и 3 синтеза. L1 evidence supplement для AL-248/249/250/468/441/435/247/095/100/423/427/417/420/028/182/183; не создаёт отдельный experimental planner или active-learning engine.
- **[AL-AR04-479 — нейробиология накопления доказательств, оценки их надёжности и пересмотра убеждений](docs/architecture/00AR-04_AL-AR04-479_NEUROSCIENCE_EVIDENCE_ACCUMULATION_RELIABILITY_BELIEF_REVISION.md)** — 36 алгоритмов анализа свидетельств, 105 инвариантов; [10 read-only evidence views](docs/experiments/479_AL479_EVIDENCE_ACCUMULATION_INVARIANTS_AND_VIEWS.md); [EXP-392](docs/experiments/392_AL479_EVIDENCE_ACCUMULATION_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 67](docs/sources/67_NEUROSCIENCE_EVIDENCE_ACCUMULATION_RELIABILITY_BELIEF_REVISION.md) — 16 библиографических источников и 3 синтеза. L1 evidence supplement для AL-435/423/182/183/074/023/177/178/245/436/437/247/095/100/477/478/468/441/214/427/417; не создаёт отдельный evidence engine, belief database или consensus engine.
- **[AL-AR04-480 — нейробиология научной памяти, накопления знаний и формирования устойчивой картины мира](docs/architecture/00AR-04_AL-AR04-480_NEUROSCIENCE_SCIENTIFIC_MEMORY_KNOWLEDGE_INTEGRATION.md)** — 41 алгоритм, 100 инвариантов; [10 read-only evidence views](docs/experiments/480_AL480_SCIENTIFIC_MEMORY_INVARIANTS_AND_VIEWS.md); [EXP-393](docs/experiments/393_AL480_SCIENTIFIC_MEMORY_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 68](docs/sources/68_NEUROSCIENCE_SCIENTIFIC_MEMORY_KNOWLEDGE_INTEGRATION.md) — 16 библиографических источников и 3 синтеза. L1 supplement к AL-423/074/023/177/178/245/436/437/435/214/182/183/247/095/100/441/180/479; без нового владельца памяти, схем или World Model.
- **[AL-AR04-481 — нейробиология непрерывного обучения, пластичности и устойчивости знаний](docs/architecture/00AR-04_AL-AR04-481_NEUROSCIENCE_CONTINUAL_LEARNING_STABILITY_PLASTICITY.md)** — 37 алгоритмов, 100 инвариантов; [10 read-only evidence views](docs/experiments/481_AL481_CONTINUAL_LEARNING_INVARIANTS_AND_VIEWS.md); [EXP-394](docs/experiments/394_AL481_CONTINUAL_LEARNING_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 69](docs/sources/69_NEUROSCIENCE_CONTINUAL_LEARNING_STABILITY_PLASTICITY.md) — 16 библиографических источников и 3 синтеза. L1 supplement к AL-214/074/023/177/178/245/423/436/437/435/182/183/247/095/100/180/441/417/479/480; без второго learner или World Model.
- **[AL-AR04-482 — нейробиология процедурного обучения, формирования навыков и автоматизации действий](docs/architecture/00AR-04_AL-AR04-482_NEUROSCIENCE_PROCEDURAL_SKILL_AUTOMATICITY.md)** — 63 алгоритма, 80 инвариантов; [10 read-only evidence views](docs/experiments/482_AL482_PROCEDURAL_SKILL_INVARIANTS_AND_VIEWS.md); [EXP-395](docs/experiments/395_AL482_PROCEDURAL_SKILL_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 70](docs/sources/70_NEUROSCIENCE_PROCEDURAL_SKILL_AUTOMATICITY.md) — 16 библиографических источников и 3 синтеза. L1 supplement к AL-214/074/023/177/178/245/423/436/437/435/182/183/095/100/180/441/417/028/420/471/472/481; без отдельного skill engine, planner или executor.
- **[AL-AR04-483 — нейробиология обучения на ошибках, предсказательных расхождениях и обратной связи](docs/architecture/00AR-04_AL-AR04-483_NEUROSCIENCE_ERROR_LEARNING_FEEDBACK.md)** — 65 алгоритмов, 88 инвариантов; [10 read-only evidence views](docs/experiments/483_AL483_ERROR_LEARNING_INVARIANTS_AND_VIEWS.md); [EXP-396](docs/experiments/396_AL483_ERROR_LEARNING_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 71](docs/sources/71_NEUROSCIENCE_ERROR_LEARNING_FEEDBACK.md) — 16 источников и 3 синтеза. L1 supplement к существующим владельцам AL-247/095/100/214/423/435/436/437/441/417/028/420/182/183.
- **[AL-AR04-484 — нейробиология внимания к ошибкам и распределения когнитивных ресурсов](docs/architecture/00AR-04_AL-AR04-484_NEUROSCIENCE_ERROR_ATTENTION_RESOURCE_ALLOCATION.md)** — 40 алгоритмов, 113 инвариантов; [10 read-only evidence views](docs/experiments/484_AL484_ATTENTION_ALLOCATION_INVARIANTS_AND_VIEWS.md); [EXP-397](docs/experiments/397_AL484_ATTENTION_ALLOCATION_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 72](docs/sources/72_NEUROSCIENCE_ERROR_ATTENTION_RESOURCE_ALLOCATION.md) — 16 источников и 3 синтеза. L1 supplement к AL-246/439/440/441/483 и другим действующим владельцам.
- **[AL-AR04-485 — нейробиология когнитивного усилия, умственной усталости и восстановления](docs/architecture/00AR-04_AL-AR04-485_NEUROSCIENCE_COGNITIVE_EFFORT_FATIGUE_RECOVERY.md)** — 40 алгоритмов, 120 инвариантов; [10 read-only evidence views](docs/experiments/485_AL485_COGNITIVE_EFFORT_INVARIANTS_AND_VIEWS.md); [EXP-398](docs/experiments/398_AL485_COGNITIVE_EFFORT_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 73](docs/sources/73_NEUROSCIENCE_COGNITIVE_EFFORT_FATIGUE_RECOVERY.md) — 16 источников и 3 синтеза. L1 supplement к AL-00L/434/440/441/469 и существующим владельцам.
- **[AL-AR04-486 — нейробиология сна, консолидации памяти и offline-переработки](docs/architecture/00AR-04_AL-AR04-486_NEUROSCIENCE_SLEEP_MEMORY_CONSOLIDATION.md)** — 40 алгоритмов, 120 инвариантов; [10 read-only evidence views](docs/experiments/486_AL486_SLEEP_MEMORY_INVARIANTS_AND_VIEWS.md); [EXP-399](docs/experiments/399_AL486_SLEEP_MEMORY_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 74](docs/sources/74_NEUROSCIENCE_SLEEP_MEMORY_CONSOLIDATION.md) — 16 источников и 3 синтеза. L1 supplement к существующим владельцам памяти, обучения и единой World Model.
- **[AL-AR04-487 — нейробиология извлечения воспоминаний и реконструкции прошлого](docs/architecture/00AR-04_AL-AR04-487_NEUROSCIENCE_MEMORY_RETRIEVAL_RECONSTRUCTION.md)** — 40 алгоритмов, 120 инвариантов; [10 read-only evidence views](docs/experiments/487_AL487_MEMORY_RETRIEVAL_INVARIANTS_AND_VIEWS.md); [EXP-400](docs/experiments/400_AL487_MEMORY_RETRIEVAL_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 75](docs/sources/75_NEUROSCIENCE_MEMORY_RETRIEVAL_RECONSTRUCTION.md) — 16 источников и 3 синтеза. L1 supplement к существующим владельцам памяти и единой World Model.
- **[AL-AR04-488 — нейробиология проспективной памяти и удержания намерений](docs/architecture/00AR-04_AL-AR04-488_NEUROSCIENCE_PROSPECTIVE_MEMORY_INTENTION.md)** — 40 алгоритмов, 120 инвариантов; [10 read-only evidence views](docs/experiments/488_AL488_PROSPECTIVE_MEMORY_INVARIANTS_AND_VIEWS.md); [EXP-401](docs/experiments/401_AL488_PROSPECTIVE_MEMORY_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 76](docs/sources/76_NEUROSCIENCE_PROSPECTIVE_MEMORY_INTENTION.md) — 16 источников и 3 синтеза. L1 supplement к существующим владельцам памяти, executive control и action authorization.
- **[AL-AR04-489 — нейробиология будущего мышления и конструктивной симуляции](docs/architecture/00AR-04_AL-AR04-489_NEUROSCIENCE_EPISODIC_FUTURE_SIMULATION.md)** — 40 алгоритмов, 120 инвариантов; [10 read-only evidence views](docs/experiments/489_AL489_FUTURE_SIMULATION_INVARIANTS_AND_VIEWS.md); [EXP-402](docs/experiments/402_AL489_FUTURE_SIMULATION_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 77](docs/sources/77_NEUROSCIENCE_EPISODIC_FUTURE_SIMULATION.md) — 16 источников и 3 синтеза. L1 supplement к существующим владельцам памяти, World Model, причинного моделирования и планирования.
- **[AL-AR04-490 — нейробиология предиктивного восприятия и коррекции ожиданий](docs/architecture/00AR-04_AL-AR04-490_NEUROSCIENCE_PREDICTIVE_PERCEPTION_ERROR_CORRECTION.md)** — 40 алгоритмов, 120 инвариантов; [10 read-only evidence views](docs/experiments/490_AL490_PREDICTIVE_PERCEPTION_INVARIANTS_AND_VIEWS.md); [EXP-403](docs/experiments/403_AL490_PREDICTIVE_PERCEPTION_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 78](docs/sources/78_NEUROSCIENCE_PREDICTIVE_PERCEPTION_ERROR_CORRECTION.md) — 16 источников и 3 синтеза. L1 supplement к существующим владельцам восприятия, World Model, внимания и обучения.
- **[AL-AR04-491 — нейробиология активного получения информации и сенсорного исследования](docs/architecture/00AR-04_AL-AR04-491_NEUROSCIENCE_ACTIVE_INFORMATION_SEEKING_SENSING.md)** — 40 алгоритмов, 120 инвариантов; [10 read-only evidence views](docs/experiments/491_AL491_ACTIVE_INFORMATION_INVARIANTS_AND_VIEWS.md); [EXP-404](docs/experiments/404_AL491_ACTIVE_INFORMATION_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 79](docs/sources/79_NEUROSCIENCE_ACTIVE_INFORMATION_SEEKING_SENSING.md) — 16 источников и 3 синтеза. L1 supplement к существующим владельцам внимания, любопытства, решений, памяти и World Model.
- **[AL-AR04-492 — нейробиология социального обучения, свидетельств и передачи знаний](docs/architecture/00AR-04_AL-AR04-492_NEUROSCIENCE_SOCIAL_LEARNING_TESTIMONY.md)** — 40 алгоритмов, 120 инвариантов; [10 read-only evidence views](docs/experiments/492_AL492_SOCIAL_LEARNING_INVARIANTS_AND_VIEWS.md); [EXP-405](docs/experiments/405_AL492_SOCIAL_LEARNING_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 80](docs/sources/80_NEUROSCIENCE_SOCIAL_LEARNING_TESTIMONY_PROVENANCE.md) — 16 источников и 3 синтеза. L1 supplement к существующим владельцам provenance, семантики, памяти, обучения и единой World Model.
- **[AL-AR04-493 — нейробиология формирования понятий, категорий и абстрактных представлений](docs/architecture/00AR-04_AL-AR04-493_NEUROSCIENCE_CONCEPT_FORMATION_ABSTRACTION.md)** — 40 алгоритмов, 120 инвариантов; [10 read-only evidence views](docs/experiments/493_AL493_CONCEPT_FORMATION_INVARIANTS_AND_VIEWS.md); [EXP-406](docs/experiments/406_AL493_CONCEPT_FORMATION_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 81](docs/sources/81_NEUROSCIENCE_CONCEPT_FORMATION_CATEGORIZATION_ABSTRACTION.md) — 16 источников и 3 синтеза. L1 supplement к существующим владельцам семантики, памяти, обучения и единой World Model.
- **[AL-AR04-494 — нейробиология причинного мышления, построения механизмов и внутренних моделей мира](docs/architecture/00AR-04_AL-AR04-494_NEUROSCIENCE_CAUSAL_MECHANISTIC_MODELS.md)** — 40 алгоритмов, 120 инвариантов; [10 read-only evidence views](docs/experiments/494_AL494_CAUSAL_MECHANISTIC_INVARIANTS_AND_VIEWS.md); [EXP-407](docs/experiments/407_AL494_CAUSAL_MECHANISTIC_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 82](docs/sources/82_NEUROSCIENCE_CAUSAL_MECHANISTIC_REASONING.md) — 16 источников и 3 синтеза. L1 supplement к существующим владельцам причинного знания и единой World Model.
- **[AL-AR04-495 — нейробиология проспекции, мысленного моделирования будущего и планирования](docs/architecture/00AR-04_AL-AR04-495_NEUROSCIENCE_PROSPECTION_FUTURE_SIMULATION_PLANNING.md)** — 40 алгоритмов, 120 инвариантов; [10 read-only evidence views](docs/experiments/495_AL495_PROSPECTION_INVARIANTS_AND_VIEWS.md); [EXP-408](docs/experiments/408_AL495_PROSPECTION_REVIEW_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 83](docs/sources/83_NEUROSCIENCE_PROSPECTION_FUTURE_SIMULATION_PLANNING.md) — 16 источников и 3 синтеза. L1 supplement к существующим владельцам причинного мышления, памяти, решений и планирования.
- [Research 20 — распределённая когнитивная архитектура и многомасштабное обучение](docs/sources/20_DISTRIBUTED_COGNITIVE_ARCHITECTURE_AND_MULTISCALE_LEARNING.md) — префронтальный контроль, взаимодействие рабочей и долговременной памяти, глобальная публикация и проверяемые модели предсказания.

## Единая нейрокогнитивная архитектура

- [AL-AR04-321 — Unified Neurocognitive Architecture](docs/architecture/00AR-04_AL-AR04-321_UNIFIED_NEUROCOGNITIVE_ARCHITECTURE_DISTRIBUTED_FUNCTIONAL_COORDINATION.md) — 36 алгоритмов, 40 инвариантов, 8 семейств структур данных; интеграция специализированных функций в единое когнитивное состояние без создания независимых внутренних разумов.
- [EXP-232 — проверка AL-321](docs/experiments/232_AL321_UNIFIED_NEUROCOGNITIVE_ARCHITECTURE_VALIDATION_PLAN.md) — 60 сценариев, NOT_STARTED.

## Документация

- [Практическое руководство: алгоритмы человеческого мышления](docs/human-thought-algorithms/README.md)
- [01. Получение информации и разбор на леммы](docs/human-thought-algorithms/01_INPUT_AND_LEMMAS.md)
- [02. Функциональные системы мозга](docs/human-thought-algorithms/02_BRAIN_SYSTEMS.md)
- [03. Единый цикл обработки информации](docs/human-thought-algorithms/03_REASONING_PIPELINE.md)
- [04. Принятие решения и выдача результата](docs/human-thought-algorithms/04_DECISION_AND_OUTPUT.md)
- [05. Рабочая тетрадь](docs/human-thought-algorithms/05_WORKBOOK.md)
- [06. Глоссарий и научные ограничения](docs/human-thought-algorithms/06_GLOSSARY_AND_LIMITS.md)

## Последовательная архитектура AL-AR04

- **[AL-AR04-436 — интеграция знаний, конструирование смысла и целостное понимание](docs/architecture/00AR-04_AL-AR04-436_COGNITIVE_INTEGRATION_MEANING_CONSTRUCTION_UNIFIED_UNDERSTANDING.md)** — 36 алгоритмов; [INV-436 и 10 проекций](docs/experiments/436_AL436_INVARIANTS_AND_INTEGRATION_PROJECTIONS.md); [EXP-349](docs/experiments/349_AL436_COGNITIVE_INTEGRATION_MEANING_CONSTRUCTION_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 23](docs/sources/23_SEMANTIC_COGNITION_CONCEPTUAL_COMPOSITION_EVENT_MODELS_AND_FORMAL_MEANING.md). Документальная спецификация L1; runtime и CI не запускались. Не создаёт второй World Model или канонический граф знаний.
- **[AL-AR04-437 — абстрагирование понятий, иерархические структуры знаний и формирование обобщённых правил](docs/architecture/00AR-04_AL-AR04-437_CONCEPTUAL_ABSTRACTION_HIERARCHICAL_KNOWLEDGE_STRUCTURES_GENERALIZED_RULE_FORMATION.md)** — 36 алгоритмов; [INV-437 и 10 проекций](docs/experiments/437_AL437_INVARIANTS_AND_ABSTRACTION_PROJECTIONS.md); [EXP-350](docs/experiments/350_AL437_CONCEPTUAL_ABSTRACTION_GENERALIZATION_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 24](docs/sources/24_CONCEPT_ABSTRACTION_CATEGORY_LEARNING_RELATIONAL_SCHEMAS_GENERALIZATION.md). Документальная спецификация L1; runtime и CI не запускались. Не дублирует владельцев AL-179/180/127–129/247–250.
- **[AL-AR04-438 — исследовательское любопытство, распознавание аномалий и обнаружение исследовательских возможностей](docs/architecture/00AR-04_AL-AR04-438_CURIOSITY_DRIVEN_EXPLORATION_ANOMALY_RECOGNITION_RESEARCH_OPPORTUNITY_DISCOVERY.md)** — 36 алгоритмов; [INV-438 и 10 проекций](docs/experiments/438_AL438_INVARIANTS_AND_EXPLORATION_PROJECTIONS.md); [EXP-351](docs/experiments/351_AL438_CURIOSITY_DRIVEN_EXPLORATION_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 26](docs/sources/26_CURIOSITY_DRIVEN_EXPLORATION_ANOMALY_RECOGNITION_SCIENTIFIC_SERENDIPITY.md). Спецификация L1. AL-438 готовит opportunity candidates; AL-427 принимает решения, AL-429 ведёт научный цикл. Не дублирует их владельцев.
- **[AL-AR04-439 — когнитивное внимание, обнаружение значимости сигналов и динамическое распределение ресурсов мышления](docs/architecture/00AR-04_AL-AR04-439_COGNITIVE_ATTENTION_SALIENCE_DYNAMIC_ALLOCATION.md)** — 36 алгоритмов; [INV-439 и 10 проекций](docs/experiments/439_AL439_ATTENTION_INVARIANTS_AND_PROJECTIONS.md); [EXP-352](docs/experiments/352_AL439_COGNITIVE_ATTENTION_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 27](docs/sources/27_ATTENTION_CONTROL_SALIENCE_SELECTION_HISTORY_WORKING_MEMORY.md). Документальная спецификация L1. AL-439 управляет вниманием и доступом к обработке, не подменяя выбор AL-427, оркестрацию AL-420 или аппаратное управление ресурсами AL-434.
- **[AL-AR04-440 — рабочая память, активное ментальное состояние и непрерывность контекста](docs/architecture/00AR-04_AL-AR04-440_COGNITIVE_WORKING_MEMORY_ACTIVE_MENTAL_STATE_CONTEXT_CONTINUITY.md)** — 36 алгоритмов; [INV-440 и 10 проекций](docs/experiments/440_AL440_WORKING_MEMORY_INVARIANTS_AND_PROJECTIONS.md); [EXP-353](docs/experiments/353_AL440_WORKING_MEMORY_CONTEXT_CONTINUITY_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 28](docs/sources/28_WORKING_MEMORY_ACTIVE_MAINTENANCE_GATING_BINDING_CONTEXT_CONTINUITY.md). Документальная спецификация L1. AL-440 управляет временным активным состоянием, временными связями и восстановлением контекста; не дублирует внимание AL-439, долговременную память AL-418 или каноническое состояние AL-113/423.
- **[AL-AR04-441 — исполнительный когнитивный контроль, поддержание целей и координация рассуждений](docs/architecture/00AR-04_AL-AR04-441_EXECUTIVE_COGNITIVE_CONTROL_GOAL_MAINTENANCE.md)** — 36 алгоритмов; [INV-441 и 10 проекций](docs/experiments/441_AL441_EXECUTIVE_CONTROL_INVARIANTS_AND_PROJECTIONS.md); [EXP-354](docs/experiments/354_AL441_EXECUTIVE_COGNITIVE_CONTROL_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 29](docs/sources/29_COGNITIVE_CONTROL_GOAL_MAINTENANCE_TASK_SWITCHING_PERFORMANCE_MONITORING.md). Документальная спецификация L1. AL-441 управляет последовательностью когнитивных операций, поддержанием целей, мониторингом и восстановлением; не подменяет стратегический выбор AL-427, оркестрацию AL-420, внимание AL-439 или рабочую память AL-440.
- **[AL-AR04-442 — механизм рассуждений, многошаговый вывод и построение логических умозаключений](docs/architecture/00AR-04_AL-AR04-442_REASONING_ENGINE_MULTI_STEP_INFERENCE_LOGICAL_THOUGHT_CONSTRUCTION.md)** — 36 алгоритмов; [INV-442 и 10 проекций](docs/experiments/442_AL442_REASONING_INVARIANTS_AND_PROJECTIONS.md); [EXP-355](docs/experiments/355_AL442_REASONING_ENGINE_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 30](docs/sources/30_FORMAL_INFERENCE_INDUCTION_ABDUCTION_ANALOGY_ARGUMENTATION.md). Документальная спецификация L1. AL-442 строит проверяемые цепочки вывода и аргументации; разделяет дедукцию, индукцию, абдукцию, аналогию, вероятностный и опровержимый вывод; не подменяет научный цикл AL-429, семантическую интеграцию AL-436 или исполнительный контроль AL-441.
- **[AL-AR04-443 — пересмотр убеждений, разрешение противоречий и согласованность состояния знаний](docs/architecture/00AR-04_AL-AR04-443_BELIEF_REVISION_CONTRADICTION_RESOLUTION_KNOWLEDGE_STATE_COHERENCE.md)** — 36 алгоритмов; [INV-443 и 10 проекций](docs/experiments/443_AL443_BELIEF_REVISION_INVARIANTS_AND_PROJECTIONS.md); [EXP-356](docs/experiments/356_AL443_BELIEF_REVISION_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 31](docs/sources/31_BELIEF_REVISION_TRUTH_MAINTENANCE_DEPENDENCY_COHERENCE.md). Документальная спецификация L1. AL-443 управляет версиями эпистемического состояния, диагностикой конфликтов, пересмотром и зависимостями; не подменяет каноническое хранение AL-113/423, вывод AL-442 или управление долговременными знаниями AL-413.
- **[AL-AR04-444 — интеграция знаний, междисциплинарный синтез и единая архитектура знаний](docs/architecture/00AR-04_AL-AR04-444_CROSS_DOMAIN_KNOWLEDGE_INTEGRATION_UNIFIED_KNOWLEDGE_ARCHITECTURE.md)** — 36 алгоритмов; [INV-444 и 10 проекций](docs/experiments/444_AL444_CROSS_DOMAIN_INTEGRATION_INVARIANTS_AND_PROJECTIONS.md); [EXP-357](docs/experiments/357_AL444_CROSS_DOMAIN_INTEGRATION_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 32](docs/sources/32_CROSS_DOMAIN_KNOWLEDGE_INTEGRATION_ONTOLOGY_ALIGNMENT_PROVENANCE.md). Документальная спецификация L1; не создаёт дублирующий World Model или канонический граф знаний.
- **[AL-AR04-445 — приобретение знаний, понимание текста и извлечение алгоритмов](docs/architecture/00AR-04_AL-AR04-445_KNOWLEDGE_ACQUISITION_TEXT_UNDERSTANDING_ALGORITHM_EXTRACTION.md)** — 36 алгоритмов; [INV-445 и 10 проекций](docs/experiments/445_AL445_KNOWLEDGE_ACQUISITION_INVARIANTS_AND_PROJECTIONS.md); [EXP-358](docs/experiments/358_AL445_KNOWLEDGE_ACQUISITION_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 33](docs/sources/33_PROCEDURAL_KNOWLEDGE_EXTRACTION_SEMANTIC_PARSING_PROVENANCE.md). Документальная спецификация L1; не создаёт дублирующее каноническое хранилище знаний.
- **[AL-AR04-446 — приобретение процедурных навыков, практика, обратная связь и перенос](docs/architecture/00AR-04_AL-AR04-446_PROCEDURAL_SKILL_ACQUISITION_PRACTICE_FEEDBACK_TRANSFER.md)** — 36 алгоритмов; [INV-446 и 10 проекций](docs/experiments/446_AL446_PROCEDURAL_SKILL_INVARIANTS_AND_PROJECTIONS.md); [EXP-359](docs/experiments/359_AL446_PROCEDURAL_SKILL_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 34](docs/sources/34_COGNITIVE_SKILL_ACQUISITION_PROCEDURAL_LEARNING_TRANSFER.md). Документальная спецификация L1; не создаёт вторую систему навыков и не предоставляет разрешений на внешние действия.
- **[AL-AR04-447 — метаобучение, саморегулируемое обучение и адаптация стратегий](docs/architecture/00AR-04_AL-AR04-447_META_LEARNING_SELF_REGULATED_LEARNING_STRATEGY_ADAPTATION.md)** — 36 алгоритмов; [INV-447 и 10 проекций](docs/experiments/447_AL447_META_LEARNING_INVARIANTS_AND_PROJECTIONS.md); [EXP-360](docs/experiments/360_AL447_META_LEARNING_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 35](docs/sources/35_META_LEARNING_SELF_REGULATED_LEARNING_STRATEGY_ADAPTATION.md). Документальная спецификация L1; регулирует стратегии обучения, не создавая вторую когнитивную систему и не разрешая внешние действия.
- **[AL-AR04-448 — прогнозирование, моделирование, проверка моделей мира и контрфактическое рассуждение](docs/architecture/00AR-04_AL-AR04-448_PREDICTIVE_SIMULATION_MODEL_VALIDATION_COUNTERFACTUAL_REASONING.md)** — 36 алгоритмов; [INV-448 и 10 проекций](docs/experiments/448_AL448_PREDICTIVE_SIMULATION_INVARIANTS_AND_PROJECTIONS.md); [EXP-361](docs/experiments/361_AL448_PREDICTIVE_SIMULATION_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 36](docs/sources/36_PREDICTIVE_PROCESSING_WORLD_MODELS_COUNTERFACTUAL_SIMULATION.md). Документальная спецификация L1; работает с канонической World Model AL-423 и не создаёт второе хранилище мира.
- **[AL-AR04-449 — пространственно-временное мышление, движение и динамические системы](docs/architecture/00AR-04_AL-AR04-449_SPATIOTEMPORAL_REASONING_MOTION_DYNAMIC_SYSTEMS.md)** — 36 алгоритмов; [INV-449 и 10 проекций](docs/experiments/449_AL449_SPATIOTEMPORAL_INVARIANTS_AND_PROJECTIONS.md); [EXP-362](docs/experiments/362_AL449_SPATIOTEMPORAL_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 37](docs/sources/37_SPATIOTEMPORAL_REASONING_EVENT_CALCULI_DYNAMIC_SCENES.md). Документальная спецификация L1; работает поверх канонической World Model AL-423.
- **[AL-AR04-450 — понимание физических взаимодействий, механика и рассуждение о механизмах](docs/architecture/00AR-04_AL-AR04-450_PHYSICAL_INTERACTION_MECHANICAL_REASONING.md)** — 36 алгоритмов; [INV-450 и 10 проекций](docs/experiments/450_AL450_PHYSICAL_INTERACTION_INVARIANTS_AND_PROJECTIONS.md); [EXP-363](docs/experiments/363_AL450_PHYSICAL_REASONING_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 38](docs/sources/38_INTUITIVE_PHYSICS_CONTACT_MECHANICS_UNITS.md). Документальная спецификация L1; физические модели сохраняют допущения, границы применимости и неопределённость.
- **[AL-AR04-451 — понимание вещества, материалов и преобразований физических систем](docs/architecture/00AR-04_AL-AR04-451_MATERIALS_SUBSTANCE_TRANSFORMATION_REASONING.md)** — 36 алгоритмов; [INV-451 и 10 проекций](docs/experiments/451_AL451_MATERIALS_INVARIANTS_AND_PROJECTIONS.md); [EXP-364](docs/experiments/364_AL451_MATERIALS_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 39](docs/sources/39_MATERIALS_STRUCTURE_PROPERTY_TRANSFORMATIONS.md). Документальная спецификация L1; сохраняет различия состава, структуры, фаз, свойств, процессов и измерений.
- **[AL-AR04-452 — понимание энергии, термодинамики и межсистемного переноса](docs/architecture/00AR-04_AL-AR04-452_ENERGY_THERMODYNAMICS_TRANSFER.md)** — 36 алгоритмов; [INV-452 и 10 проекций](docs/experiments/452_AL452_ENERGY_INVARIANTS_AND_PROJECTIONS.md); [EXP-365](docs/experiments/365_AL452_ENERGY_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 40](docs/sources/40_ENERGY_THERMODYNAMICS_HEAT_TRANSFER_EXERGY.md). Документальная спецификация L1; сохраняет границы систем, энергетические балансы, перенос, энтропию, эксергию и неопределённость.
- **[AL-AR04-453 — электромагнитные поля, заряды, токи и взаимодействие с веществом](docs/architecture/00AR-04_AL-AR04-453_ELECTROMAGNETIC_FIELDS_INTERACTION.md)** — 36 алгоритмов; [INV-453 и 10 проекций](docs/experiments/453_AL453_ELECTROMAGNETIC_INVARIANTS_AND_PROJECTIONS.md); [EXP-366](docs/experiments/366_AL453_ELECTROMAGNETIC_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 41](docs/sources/41_ELECTROMAGNETIC_FIELDS_MATERIALS_MEASUREMENT.md). Спецификация L1; сохраняет Maxwell constraints, constitutive laws, induction, waves, Poynting flow, EMC and measurement provenance.
- **[AL-AR04-454 — оптика, фотоны, свет и взаимодействие с веществом](docs/architecture/00AR-04_AL-AR04-454_OPTICS_PHOTONS_LIGHT_MATTER.md)** — 36 алгоритмов; [INV-454 и 10 проекций](docs/experiments/454_AL454_OPTICAL_INVARIANTS_AND_PROJECTIONS.md); [EXP-367](docs/experiments/367_AL454_OPTICAL_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 42](docs/sources/42_OPTICS_PHOTONS_PHOTOMETRY_METROLOGY.md). Спецификация L1; объединяет лучевую, волновую и фотонную модели, поляризацию, когерентность, дифракцию, визуализацию и оптическую метрологию.
- **[AL-AR04-455 — атомная, молекулярная и квантовая структура](docs/architecture/00AR-04_AL-AR04-455_ATOMIC_MOLECULAR_QUANTUM_STRUCTURE.md)** — 36 алгоритмов; [INV-455 и 10 проекций](docs/experiments/455_AL455_QUANTUM_INVARIANTS_AND_PROJECTIONS.md); [EXP-368](docs/experiments/368_AL455_QUANTUM_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 43](docs/sources/43_ATOMIC_MOLECULAR_QUANTUM_REFERENCE_DATA.md). Спецификация L1; объединяет квантовые состояния, атомные конфигурации, молекулярную структуру, переходы, спектры и микромакроскопические связи.
- **[AL-AR04-456 — химические реакции, механизмы и кинетика](docs/architecture/00AR-04_AL-AR04-456_CHEMICAL_REACTION_MECHANISMS_KINETICS.md)** — 36 алгоритмов; [INV-456 и 10 проекций](docs/experiments/456_AL456_REACTION_INVARIANTS_AND_PROJECTIONS.md); [EXP-369](docs/experiments/369_AL456_REACTION_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 44](docs/sources/44_CHEMICAL_REACTION_MECHANISMS_KINETICS.md). Спецификация L1: различает стехиометрию, элементарные стадии, последовательности, механизмы, переходные состояния, кинетику, катализ и экспериментальные доказательства.
- **[AL-AR04-457 — биохимия, ферменты и молекулярные системы жизни](docs/architecture/00AR-04_AL-AR04-457_BIOCHEMISTRY_ENZYMES_MOLECULAR_SYSTEMS.md)** — 36 алгоритмов; [INV-457 и 10 проекций](docs/experiments/457_AL457_BIOCHEMISTRY_INVARIANTS_AND_PROJECTIONS.md); [EXP-370](docs/experiments/370_AL457_BIOCHEMISTRY_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 45](docs/sources/45_BIOCHEMISTRY_ENZYMES_MOLECULAR_SYSTEMS.md). Спецификация L1: биомолекулярная структура, связывание, ферментативный катализ, кинетика, аллостерия и метаболический контекст.
- **[AL-AR04-458 — клеточная биология и динамические живые системы](docs/architecture/00AR-04_AL-AR04-458_CELL_BIOLOGY_CELLULAR_SYSTEMS.md)** — 36 алгоритмов; [INV-458 и 10 проекций](docs/experiments/458_AL458_CELLULAR_INVARIANTS_AND_PROJECTIONS.md); [EXP-371](docs/experiments/371_AL458_CELLULAR_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 46](docs/sources/46_CELL_BIOLOGY_CELLULAR_SYSTEMS.md). Спецификация L1: клеточная идентичность, мембраны, органеллы, транспорт, сигнализация, клеточный цикл, гомеостаз и клеточные взаимодействия.
- **[AL-AR04-459 — многоклеточная организация и интегральная физиология](docs/architecture/00AR-04_AL-AR04-459_MULTICELLULAR_ORGANIZATION_INTEGRATED_PHYSIOLOGY.md)** — 36 алгоритмов; [INV-459 и 10 проекций](docs/experiments/459_AL459_PHYSIOLOGY_INVARIANTS_AND_PROJECTIONS.md); [EXP-372](docs/experiments/372_AL459_PHYSIOLOGY_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 47](docs/sources/47_MULTICELLULAR_ORGANIZATION_INTEGRATED_PHYSIOLOGY.md). Спецификация L1: ткани, органы, физиологические системы, межорганная регуляция, гомеостаз и адаптация.
- **[AL-AR04-460 — нервная система, нейронные сети и нейрофизиология](docs/architecture/00AR-04_AL-AR04-460_NEURAL_SYSTEMS_BRAIN_ORGANIZATION_NEUROPHYSIOLOGY.md)** — 36 алгоритмов; [INV-460 и 10 проекций](docs/experiments/460_AL460_NEURAL_INVARIANTS_AND_PROJECTIONS.md); [EXP-373](docs/experiments/373_AL460_NEURAL_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 48](docs/sources/48_NEURAL_SYSTEMS_BRAIN_ORGANIZATION_NEUROPHYSIOLOGY.md). Спецификация L1: нейроны, глия, синапсы, цепи, сенсорные и моторные пути, пластичность и нейронная динамика.
- **[AL-AR04-461 — нейробиология памяти, обучения и системной консолидации](docs/architecture/00AR-04_AL-AR04-461_NEUROBIOLOGY_MEMORY_LEARNING_CONSOLIDATION.md)** — 36 алгоритмов; [INV-461 и 10 проекций](docs/experiments/461_AL461_MEMORY_INVARIANTS_AND_PROJECTIONS.md); [EXP-374](docs/experiments/374_AL461_MEMORY_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 49](docs/sources/49_NEUROBIOLOGY_MEMORY_LEARNING_CONSOLIDATION.md). Спецификация L1: кодирование, энграммы, консолидация, извлечение, реконсолидaция, забывание и динамика памяти.
- **[AL-AR04-462 — внимание, сознательный доступ и метакогнитивный контроль](docs/architecture/00AR-04_AL-AR04-462_ATTENTION_CONSCIOUS_ACCESS_METACOGNITION.md)** — 36 алгоритмов; [INV-462 и 10 проекций](docs/experiments/462_AL462_ATTENTION_INVARIANTS_AND_PROJECTIONS.md); [EXP-375](docs/experiments/375_AL462_ATTENTION_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 50](docs/sources/50_ATTENTION_CONSCIOUS_ACCESS_METACOGNITION.md). Спецификация L1: нейробиология внимания, сознательный доступ, конкурирующие теории сознания, метакогнитивный мониторинг.
- **[AL-AR04-463 — нейробиология языка, семантического познания и понятийного мышления](docs/architecture/00AR-04_AL-AR04-463_NEUROBIOLOGY_LANGUAGE_SEMANTIC_COGNITION.md)** — 36 алгоритмов; [INV-463 и 10 проекций](docs/experiments/463_AL463_LANGUAGE_INVARIANTS_AND_PROJECTIONS.md); [EXP-376](docs/experiments/376_AL463_LANGUAGE_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 51](docs/sources/51_NEUROBIOLOGY_LANGUAGE_SEMANTIC_COGNITION.md). Спецификация L1: языковая обработка, семантические представления, понятия, прагматика и построение ситуационных моделей.
- **[AL-AR04-464 — нейробиология математического, логического и абстрактного мышления](docs/architecture/00AR-04_AL-AR04-464_NEUROBIOLOGY_MATHEMATICAL_LOGICAL_ABSTRACT_REASONING.md)** — 36 алгоритмов; [INV-464 и 10 проекций](docs/experiments/464_AL464_MATHEMATICAL_INVARIANTS_AND_PROJECTIONS.md); [EXP-377](docs/experiments/377_AL464_MATHEMATICAL_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 52](docs/sources/52_NEUROBIOLOGY_MATHEMATICAL_LOGICAL_ABSTRACT_REASONING.md). Спецификация L1: количество, числа, арифметика, алгебра, отношения, доказательства, геометрия, вероятность и математическое моделирование.

- **AL-AR04-435 — самосознание знания, эпистемическое состояние и метакогнитивный интеллект:** [спецификация](docs/architecture/00AR-04_AL-AR04-435_SELF_AWARENESS_OF_KNOWLEDGE_EPISTEMIC_STATE_METACOGNITIVE_INTELLIGENCE.md) — 36 алгоритмов; [INV-435 и 10 проекций](docs/experiments/435_AL435_INVARIANTS_AND_STATE_PROJECTIONS.md); [EXP-348](docs/experiments/348_AL435_EPISTEMIC_METACOGNITIVE_VALIDATION_PLAN.md) — 96 сценариев (8 × 12), все NOT_STARTED; [Research 22](docs/sources/22_EPISTEMIC_STATE_KNOWLEDGE_PROVENANCE_AND_METACOGNITIVE_EVALUATION.md). Документальная спецификация L1; runtime и CI не запускались. Не дублирует владельцев AL-105/107/097/106 и канонические сервисы provenance.

- [AL-AR04-103 — коммуникация, язык, заземление значений и согласование смысла](docs/architecture/00AR-04_AL-AR04-103_UNIFIED_COMMUNICATION_LANGUAGE_GROUNDING_SHARED_REFERENCE_MEANING_NEGOTIATION_GOVERNANCE.md) — 18 алгоритмов.
- [AL-AR04-104 — обучение, объяснение, следование инструкциям и передача знаний](docs/architecture/00AR-04_AL-AR04-104_UNIFIED_TEACHING_EXPLANATION_INSTRUCTION_FOLLOWING_KNOWLEDGE_TRANSMISSION_GOVERNANCE.md) — 30 алгоритмов, включая сохранённые процедуры приложения.
- [AL-AR04-105 — метапознание, самоконтроль, калибровка уверенности и когнитивное управление](docs/architecture/00AR-04_AL-AR04-105_UNIFIED_METACOGNITION_SELF_MONITORING_CONFIDENCE_CALIBRATION_COGNITIVE_CONTROL_GOVERNANCE.md) — 24 алгоритма.
- [AL-AR04-106 — открытое исследование, конкуренция теорий и открытие знаний](docs/architecture/00AR-04_AL-AR04-106_UNIFIED_OPEN_ENDED_INQUIRY_THEORY_COMPETITION_DISCOVERY_GOVERNANCE.md) — 18 алгоритмов.
- [AL-AR04-107 — неопределённость, незнание и эпистемический риск](docs/architecture/00AR-04_AL-AR04-107_UNIFIED_UNCERTAINTY_IGNORANCE_EPISTEMIC_RISK_GOVERNANCE.md) — 24 алгоритма; версия 1.1 включает исследовательское расширение 2025–2026 годов.
- [Аудит AL-AR04-103–107 и расширение AL-AR04-107](docs/experiments/18_AL-AR04_103_107_STRUCTURAL_AUDIT_AND_2026_UNCERTAINTY_EXTENSION.md) — инвентаризация, границы ответственности, научные основания и обязательные независимые проверки.

- [AL-AR04-108 — ценности, формирование предпочтений и нормативный выбор](docs/architecture/00AR-04_AL-AR04-108_UNIFIED_VALUE_PREFERENCE_FORMATION_NORMATIVE_CHOICE_GOVERNANCE.md) — 18 алгоритмов.
- [AL-AR04-109 — экономика внимания, распределение значимости и управление когнитивной нагрузкой](docs/architecture/00AR-04_AL-AR04-109_UNIFIED_ATTENTION_ECONOMY_SALIENCE_ALLOCATION_COGNITIVE_LOAD_GOVERNANCE.md) — 24 алгоритма; v1.1 включает исследовательское расширение 2025–2026 годов.
- [Аудит AL-AR04-103–109 и расширение AL-AR04-109](docs/experiments/19_AL-AR04_103_109_STRUCTURAL_AUDIT_AND_2026_ATTENTION_EXTENSION.md) — структурная инвентаризация семи документов, границы ответственности, научные основания и план независимой проверки.

- [AL-AR04-110 — сон, консолидация и восстановительные циклы](docs/architecture/00AR-04_AL-AR04-110_UNIFIED_SLEEP_CONSOLIDATION_RESTORATIVE_CYCLE_GOVERNANCE.md) — 18 алгоритмов.
- [AL-AR04-111 — распределение внимания, арбитраж задач и рабочая память](docs/architecture/00AR-04_AL-AR04-111_UNIFIED_ATTENTION_ALLOCATION_TASK_ARBITRATION_WORKING_MEMORY_SCHEDULING_COGNITIVE_RESOURCE_GOVERNANCE.md) — 24 алгоритма.
- [AL-AR04-112 — интероцепция, аллостаз и гомеостатические бюджеты](docs/architecture/00AR-04_AL-AR04-112_UNIFIED_INTEROCEPTION_ALLOSTASIS_HOMEOSTATIC_BUDGET_GOVERNANCE.md) — 18 алгоритмов.
- [AL-AR04-113 — представление когнитивного состояния и синхронизация World Model](docs/architecture/00AR-04_AL-AR04-113_UNIFIED_COGNITIVE_STATE_REPRESENTATION_SITUATION_AWARENESS_STATE_ESTIMATION_WORLD_MODEL_SYNCHRONIZATION_GOVERNANCE.md) — 22 алгоритма. В каталоге обнаружен второй документ с тем же ID; см. аудит.
- [AL-AR04-114 — восприятие, сенсорная трансдукция и распознавание объектов](docs/architecture/00AR-04_AL-AR04-114_UNIFIED_PERCEPTION_SENSORY_TRANSDUCTION_FEATURE_EXTRACTION_OBJECT_RECOGNITION_GOVERNANCE.md) — библиотека AL114-A01–A25.
- [AL-AR04-115 — мультимодальная привязка и разделение источников](docs/architecture/00AR-04_AL-AR04-115_UNIFIED_MULTISENSORY_CAUSAL_BINDING_RELIABILITY_WEIGHTED_INTEGRATION_AND_SOURCE_SEGREGATION_GOVERNANCE.md).
- [AL-AR04-116 — идентичность сущности при пропусках наблюдения](docs/architecture/00AR-04_AL-AR04-116_PERSISTENT_ENTITY_CORRESPONDENCE_ACROSS_PERCEPTUAL_GAPS_OCCLUSION_AND_REAPPEARANCE.md).
- [AL-AR04-117 — ассоциативные связи и временная обусловленность](docs/architecture/00AR-04_AL-AR04-117_EXPERIENCE_BASED_ASSOCIATIVE_LINK_DISCOVERY_AND_TEMPORAL_CONTINGENCY_ESTIMATION.md).
- [AL-AR04-118 — извлечение памяти по частичному сигналу](docs/architecture/00AR-04_AL-AR04-118_PARTIAL_CUE_RETRIEVAL_PATTERN_COMPLETION_AND_MEMORY_CANDIDATE_VERIFICATION.md).
- [AL-AR04-119 — обнаружение повторяющихся последовательностей и chunks](docs/architecture/00AR-04_AL-AR04-119_REPEATED_SEQUENCE_DISCOVERY_BOUNDARY_EVALUATION_AND_HIERARCHICAL_CHUNK_FORMATION.md).
- [AL-AR04-120 — параметризация инвариантов и типизированная привязка](docs/architecture/00AR-04_AL-AR04-120_VALIDATED_INVARIANT_PARAMETERIZATION_TYPED_SLOT_BINDING_AND_CONSTRAINT_PRESERVING_INSTANTIATION.md).
- [AL-AR04-121 — композиция навыков и проверка контрактов](docs/architecture/00AR-04_AL-AR04-121_COMPOSITIONAL_SKILL_EXECUTION_CONTRACT_VERIFICATION_GOVERNANCE.md) — 18 фаз композиции и проверки.
- [AL-AR04-122 — различение скрытой общей причины, измерительного артефакта и селекционного смещения](docs/architecture/00AR-04_AL-AR04-122_LATENT_CAUSE_MEASUREMENT_ARTIFACT_AND_SELECTION_BIAS_DIFFERENTIATION_GOVERNANCE.md) — 12 алгоритмов, 28 инвариантов и 18 проектных экспериментов; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-123 — робастный выбор различающих наблюдений и экспериментов при неопределённости моделей](docs/architecture/00AR-04_AL-AR04-123_ROBUST_ACTIVE_EXPERIMENT_SELECTION_AND_MODEL_MISSPECIFICATION_GOVERNANCE.md) — 12 алгоритмов, 36 инвариантов и 25 проектных сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-124 — обнаружение неизвестных механизмов и формирование кандидатов новых алгоритмов](docs/architecture/00AR-04_AL-AR04-124_UNKNOWN_MECHANISM_DISCOVERY_PATTERN_EXTRACTION_AND_CANDIDATE_ALGORITHM_GOVERNANCE.md) — 13 алгоритмов, 42 инварианта и 32 проектных сценария; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-125 — синтез новых алгоритмов из проверенных операций и композиционное обобщение](docs/architecture/00AR-04_AL-AR04-125_COMPOSITIONAL_ALGORITHM_SYNTHESIS_FROM_VERIFIED_OPERATIONS_TYPED_CONTRACTS_AND_GENERALIZATION_GOVERNANCE.md) — 15 алгоритмов, 42 инварианта и 30 проектных сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-126 — управление пространством поиска, доказуемое отсечение и повторное использование подструктур](docs/architecture/00AR-04_AL-AR04-126_SEARCH_SPACE_CONTROL_SOUND_PRUNING_REUSE_AND_RESOURCE_BOUNDED_SYNTHESIS.md) — 14 алгоритмов, 42 инварианта и 28 проектных сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-127 — адаптивное построение поисковых эвристик, накопление опыта и метаконтроль](docs/architecture/00AR-04_AL-AR04-127_ADAPTIVE_HEURISTIC_CONSTRUCTION_SEARCH_EXPERIENCE_AND_META_CONTROL.md) — 16 алгоритмов, 45 инвариантов и 30 проектных сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-128 — управление вычислительным бюджетом, метарассуждение, распределение внимания и возобновляемое исполнение](docs/architecture/00AR-04_AL-AR04-128_RESOURCE_BOUNDED_METAREASONING_COMPUTE_BUDGET_ATTENTION_AND_RESUMABLE_EXECUTION.md) — 18 алгоритмов, 55 инвариантов и 38 проектных сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-129 — согласование параллельных ветвей, обнаружение конфликтов и детерминированное слияние состояния](docs/architecture/00AR-04_AL-AR04-129_PARALLEL_BRANCH_RECONCILIATION_CONFLICT_DETECTION_AND_DETERMINISTIC_STATE_MERGE.md) — 16 алгоритмов, 60 инвариантов и 40 проектных тестовых сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-130 — трасса рассуждения, происхождение данных, детерминированное воспроизведение и аудит решений](docs/architecture/00AR-04_AL-AR04-130_COGNITIVE_TRACE_PROVENANCE_DETERMINISTIC_REPLAY_AND_DECISION_AUDIT.md) — 20 алгоритмов, 87 инвариантов и 50 проектных тестовых сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-131 — эпистемическая самопроверка, локализация ошибок знания и управляемый пересмотр модели мира](docs/architecture/00AR-04_AL-AR04-131_EPISTEMIC_SELF_AUDIT_KNOWLEDGE_ERROR_LOCALIZATION_AND_GOVERNED_BELIEF_REVISION.md) — 20 алгоритмов, 66 инвариантов и 60 проектных тестовых сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-132 — формирование понятий, обнаружение категорий и расширение понятийной модели мира](docs/architecture/00AR-04_AL-AR04-132_CONCEPT_FORMATION_CATEGORY_DISCOVERY_AND_CONCEPTUAL_MODEL_EXPANSION.md) — 18 алгоритмов, 70 инвариантов и 70 проектных тестовых сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-133 — абстракция, обнаружение инвариантов и многоуровневое обобщение](docs/architecture/00AR-04_AL-AR04-133_ABSTRACTION_INVARIANT_DISCOVERY_AND_MULTILEVEL_GENERALIZATION.md) — 22 алгоритма, 60 инвариантов и 55 проектных тестовых сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-134 — рекурсивное мышление, композиция абстракций и иерархические модели мира](docs/architecture/00AR-04_AL-AR04-134_RECURSIVE_REASONING_COMPOSITION_OF_ABSTRACTIONS_AND_HIERARCHICAL_WORLD_MODELS.md) — 24 алгоритма, 70 инвариантов и 60 проектных тестовых сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-135 — многоуровневое причинное мышление, взаимодействие механизмов и динамика сложных систем](docs/architecture/00AR-04_AL-AR04-135_MULTILEVEL_CAUSAL_REASONING_MECHANISM_INTERACTION_AND_COMPLEX_SYSTEM_DYNAMICS.md) — 24 алгоритма, 78 инвариантов и 50 проектных тестовых сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-136 — междисциплинарное моделирование физических процессов, общие законы и проверка структурных аналогий](docs/architecture/00AR-04_AL-AR04-136_INTERDISCIPLINARY_PHYSICAL_MODELING_UNIVERSAL_LAWS_AND_STRUCTURAL_ANALOGY_VALIDATION.md) — 24 алгоритма, 78 инвариантов и 51 проектный тестовый сценарий; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-137 — научное открытие: постановка вопросов, генерация гипотез, экспериментальная проверка и пересмотр теорий](docs/architecture/00AR-04_AL-AR04-137_SCIENTIFIC_DISCOVERY_HYPOTHESIS_GENERATION_EXPERIMENTAL_TESTING_AND_THEORY_REVISION.md) — 26 алгоритмов, 67 архитектурных инвариантов и 60 проектных тестовых сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-138 — математическое мышление, формальные системы и открытие теорем](docs/architecture/00AR-04_AL-AR04-138_MATHEMATICAL_REASONING_FORMAL_SYSTEMS_AND_THEOREM_DISCOVERY.md) — 26 алгоритмов, 72 архитектурных инварианта и 60 проектных тестовых сценариев; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-139 — пространственное и геометрическое мышление, 3D-представления и реконструкция](docs/architecture/00AR-04_AL-AR04-139_SPATIAL_GEOMETRIC_REASONING_3D_REPRESENTATION_AND_RECONSTRUCTION.md) — 26 алгоритмов, 75 архитектурных инвариантов и 62 проектных тестовых сценария; спецификация L1, реализация и независимая валидация не заявляются.
- [AL-AR04-140 — физическое мышление, динамические системы и предсказание поведения реального мира](docs/architecture/00AR-04_AL-AR04-140_PHYSICAL_REASONING_DYNAMICAL_SYSTEMS_AND_PREDICTION.md) — 26 алгоритмов, 75 архитектурных инвариантов и 62 проектных тестовых сценария; спецификация L1, реализация и независимая валидация не заявляются.
- [Аудит обновлений AL-AR04-110–120 и CI](docs/architecture/00AR-04_ALGORITHM_CATALOG_AUDIT_2026-12-15.md) — инвентаризация, коллизии ID, ограниченный пилот AL-120 и анализ валидатора.

Серия AL-AR04 и документы 00T сохранены как разные документальные семейства. Их соответствие нельзя считать установленным только по сходству названий; перенос и объединение выполняются с проверкой содержания и полной трассируемостью.

## Архитектура и проверка
- [CL — запрет на использование GitHub Actions](docs/governance/CL_GITHUB_ACTIONS_PROHIBITION_AND_LOCAL_VALIDATION.md) — автоматические push/pull_request запуски отключены; Actions запрещены без предварительного разрешения владельца; первичный способ проверки — локальные адресные тесты.
- [Структурный аудит 00T и расширение 00T-14](docs/experiments/17_STRUCTURAL_AUDIT_AND_00T-14_TEMPORAL_CREDIT_ASSIGNMENT.md) — результаты частичного аудита, обнаруженная проблема доступности 00T-13 и проверяемые задачи A291–A310.

- [00T-3 — автономная организация исследований и адаптивное планирование экспериментов](docs/architecture/00T-3_AUTONOMOUS_RESEARCH_ORCHESTRATION_AND_ADAPTIVE_EXPERIMENT_PLANNING.md) — алгоритмы A71–A90.
- [00T-4 — долговременная исследовательская память и накопление опыта](docs/architecture/00T-4_LONG_TERM_RESEARCH_MEMORY_AND_EXPERIENCE_ACCUMULATION.md) — алгоритмы A91–A110.
- [00T-5 — построение модели мира и её непрерывный пересмотр](docs/architecture/00T-5_WORLD_MODEL_CONSTRUCTION_AND_CONTINUOUS_REVISION.md) — алгоритмы A111–A130.
- [00T-6 — восприятие и активное получение информации](docs/architecture/00T-6_PERCEPTION_AND_ACTIVE_INFORMATION_ACQUISITION.md) — алгоритмы A131–A150.
- [00T-7 — внимание, приоритеты и распределение когнитивных ресурсов](docs/architecture/00T-7_ATTENTION_PRIORITY_AND_COGNITIVE_RESOURCE_ALLOCATION.md) — алгоритмы A151–A170.
- [00T-8 — метапознание и мониторинг собственного мышления](docs/architecture/00T-8_METACOGNITION_AND_SELF_MONITORING.md) — алгоритмы A171–A190.
- [00T-9 — образование понятий, абстрагирование и обобщение знаний](docs/architecture/00T-9_CONCEPT_FORMATION_ABSTRACTION_AND_GENERALIZATION.md) — алгоритмы A191–A210.
- [00T-10 — заземление понятий в восприятии, действиях и опыте](docs/architecture/00T-10_GROUNDING_CONCEPTS_IN_PERCEPTION_ACTION_AND_EXPERIENCE.md) — алгоритмы A211–A230.
- [00T-11 — динамическая модель мира и внутреннее представление изменяющейся реальности](docs/architecture/00T-11_DYNAMIC_WORLD_MODEL_AND_INTERNAL_REPRESENTATION_OF_REALITY.md) — алгоритмы A231–A250.
- [00T-12 — модельно-ориентированное действие и обучение на последствиях вмешательств](docs/architecture/00T-12_MODEL_BASED_ACTION_AND_LEARNING_FROM_INTERVENTIONS.md) — алгоритмы A251–A270.
- [00T-13 — формирование навыков, обучение действиям и развитие компетенций](docs/architecture/00T-13_SKILL_FORMATION_LEARNING_AND_COMPETENCE_DEVELOPMENT.md) — алгоритмы A271–A290.
- [00T-14 — временное назначение причинного вклада и обучение по отсроченным последствиям](docs/architecture/00T-14_TEMPORAL_CREDIT_ASSIGNMENT_AND_DELAYED_OUTCOMES.md) — алгоритмы A291–A310.


- [00T — научное исследование, экспериментирование и получение новых знаний](docs/architecture/00T_SCIENTIFIC_RESEARCH_EXPERIMENTATION_AND_KNOWLEDGE_DISCOVERY.md) — базовый исследовательский цикл и расширения A01–A70.
- [00T-1 — самостоятельное обнаружение закономерностей и открытие новых знаний](docs/architecture/00T_DISCOVERY_OF_NOVEL_KNOWLEDGE_PATTERNS_AND_THEORIES.md) — алгоритмы A41–A52.
- [00T-2 — причинные структуры, внешняя независимая проверка и обновление единой модели мира](docs/architecture/00T-2_CAUSAL_STRUCTURES_MULTIAGENT_VALIDATION_AND_WORLD_MODEL_UPDATE.md) — алгоритмы A53–A70.


- [IThink Origami — человекочитаемая модель исполняемого мышления](docs/architecture/00_IThink_ORIGAMI.md) — основополагающий принцип бумажного исполнения и инженерной декомпозиции.
- [Универсальность и человеческое исполнение](docs/architecture/00A_UNIVERSALITY_AND_HUMAN_EXECUTION.md) — междисциплинарность, понятность для неспециалиста, развёрнутый результат, библиотека памяти и запрет чёрных ящиков.
- [Исследовательская программа и нейросимвольный подход](docs/architecture/00B_RESEARCH_PROGRAM_AND_NEUROSYMBOLIC_APPROACH.md) — ручное исследование операций, экспертный вклад, проверка версий и путь к объяснимой алгоритмической системе.
- [00T — Научное исследование, экспериментирование и получение новых знаний](docs/architecture/00T_SCIENTIFIC_RESEARCH_EXPERIMENTATION_AND_KNOWLEDGE_DISCOVERY.md) — исследовательские вопросы, источники, гипотезы, методы, измерения, анализ, репликация и обоснованные выводы.
- [00T-1 — Самостоятельное обнаружение закономерностей и открытие новых знаний](docs/architecture/00T_DISCOVERY_OF_NOVEL_KNOWLEDGE_PATTERNS_AND_THEORIES.md) — алгоритмы A41–A52: обнаружение неизвестного, закономерностей, инвариантов, моделей и механизмов, рискованные предсказания, adversarial-проверки и ограниченная интеграция новых знаний.
- [Функциональные системы и независимость от среды исполнения](docs/architecture/00C_FUNCTIONAL_SYSTEMS_AND_EXECUTION_INDEPENDENCE.md) — выбор функций задачей, переносимость между человеком, компьютером, сервером и роботом, адаптеры и безопасность.
- [Биологические и био-гибридные среды исполнения](docs/architecture/00D_BIOLOGICAL_AND_BIOHYBRID_EXECUTION.md) — биоробототехника, тканевая инженерия, физическое воплощение, биоэтика и критерии проверки биологических носителей.
- [Полный цикл функционального мышления](docs/architecture/00E_END_TO_END_FUNCTIONAL_THINKING_CYCLE.md) — подробная сквозная процедура от входного сигнала до действия, обратной связи, обучения и объяснения.
- [Внимание, рабочая память и долговременная память](docs/architecture/00F_ATTENTION_WORKING_AND_LONG_TERM_MEMORY.md) — отбор сигналов, рабочее поле, извлечение знаний, переключение задач, приоритеты и метаконтроль.
- [Понимание, семантика и модель мира](docs/architecture/00G_UNDERSTANDING_SEMANTICS_AND_WORLD_MODEL.md) — значения, сущности, понятия, свойства, события, отношения, неоднозначность и построение проверяемого представления ситуации.
- [Ассоциации, воображение, моделирование и гипотезы](docs/architecture/00H_ASSOCIATION_IMAGINATION_SIMULATION_AND_HYPOTHESES.md) — поиск связей, создание представлений, сценарии «что если», альтернативные объяснения и проверка новых идей.
- [Логическое и причинное рассуждение, выводы и проверка доказательств](docs/architecture/00I_LOGICAL_AND_CAUSAL_REASONING_EVIDENCE.md) — дедукция, индукция, абдукция, причинные модели, доказательные цепочки, контрпримеры и работа с неопределённостью.
- [Операционные паспорта 00I-A01–00I-A24](docs/architecture/00I_ALGORITHM_PASSPORTS.md) — отдельные исполняемые карточки 24 процедур логического и причинного рассуждения.
- [Структурный аудит 00I-A01–00I-A24](docs/experiments/09_ALGORITHM_AUDIT_00I-A01_A24.md) — покрытие, риски, связи и план независимой проверки.
- [Планирование, постановка целей, управление задачами и последовательностями действий](docs/architecture/00J_PLANNING_GOALS_TASKS_AND_ACTION_SEQUENCES.md) — формулирование целей, декомпозиция, зависимости, ресурсы, риски, исполнение, перепланирование и проверка результата.
- [Операционные паспорта 00J-A01–00J-A28](docs/architecture/00J_ALGORITHM_PASSPORTS.md) — исполняемые карточки 28 процедур планирования.
- [Структурный аудит 00J-A01–00J-A28](docs/experiments/10_ALGORITHM_AUDIT_00J-A01_A28.md) — покрытие, риски, интерфейсы и план независимой проверки.
- [Принятие решений, выбор действий, ценности и управление компромиссами](docs/architecture/00K_DECISION_MAKING_VALUES_AND_TRADEOFFS.md) — возможность, обоснованность и разрешение; сравнение альтернатив, конфликт ценностей, риски, согласие, полномочия и объяснимый выбор.
- [Операционные паспорта 00K-A01–00K-A30](docs/architecture/00K_ALGORITHM_PASSPORTS.md) — 30 процедур выбора, проверки полномочий, оценки последствий и контроля решений.
- [Структурный аудит 00K-A01–00K-A30](docs/experiments/11_ALGORITHM_AUDIT_00K-A01_A30.md) — покрытие, критические инварианты, риски и план независимой проверки.
- [Эмоции, мотивация, потребности и управление внутренними состояниями](docs/architecture/00L_EMOTIONS_MOTIVATION_NEEDS_AND_STATE_REGULATION.md) — интероцепция, значимость событий, мотивационные конфликты, саморегуляция, обучение и функциональные состояния искусственных агентов.
- [Операционные паспорта 00L-A01–00L-A30](docs/architecture/00L_ALGORITHM_PASSPORTS.md) — 30 пошаговых процедур анализа состояния и регуляции.
- [Структурный аудит 00L-A01–00L-A30](docs/experiments/12_ALGORITHM_AUDIT_00L-A01_A30.md) — покрытие, риски, критические инварианты и программа независимой проверки.
- [Социальное познание, понимание других людей, коммуникация и взаимодействие](docs/architecture/00M_SOCIAL_COGNITION_COMMUNICATION_AND_INTERACTION.md) — перспективы участников, распределённое знание, прагматика, эмпатия, доверие, согласие, сотрудничество, конфликты и взаимодействие человека с ИИ.
- [Операционные паспорта 00M-A01–00M-A32](docs/architecture/00M_ALGORITHM_PASSPORTS.md) — 32 пошаговые процедуры социального познания и коммуникации.
- [Структурный аудит 00M-A01–00M-A32](docs/experiments/13_ALGORITHM_AUDIT_00M-A01_A32.md) — риски, инварианты, интерфейсы и план независимой проверки.
- [Самосознание, самопознание, метапознание и модель собственного мышления](docs/architecture/00N_SELF_AWARENESS_METACOGNITION_AND_SELF_MODEL.md) — мониторинг и контроль мышления, уверенность и калибровка, самомодель, компетенции, ошибки, самокоррекция и границы автономии.
- [Обучение, формирование навыков, адаптация и развитие когнитивных способностей](docs/architecture/00O_LEARNING_SKILL_ACQUISITION_ADAPTATION_AND_COGNITIVE_DEVELOPMENT.md) — приобретение знаний, практика, обратная связь, сохранение, перенос, коррекция ошибок и контролируемое изменение стратегий.
- [Восприятие, сенсорная обработка и интеграция информации из разных каналов](docs/architecture/00P_PERCEPTION_SENSORY_PROCESSING_AND_MULTISENSORY_INTEGRATION.md) — регистрация сигналов, качество датчиков, выделение признаков, распознавание, пространственно-временная синхронизация и проверяемое объединение сенсорных каналов.
- [Действие, моторное управление, координация и взаимодействие с физическим миром](docs/architecture/00Q_ACTION_MOTOR_CONTROL_COORDINATION_AND_PHYSICAL_INTERACTION.md) — преобразование намерения в физическое действие, управление движением, контакт, захват, координация приводов, обратная связь, безопасность и независимая проверка результата.
- [Язык, речь, внутренние символы и формирование коммуникационных представлений](docs/architecture/00R_LANGUAGE_SPEECH_SYMBOLS_AND_COMMUNICATIVE_REPRESENTATIONS.md) — понимание и формирование сообщений, семантика, контекст, прагматика, внутренняя речь, диалог, уточнение и перевод между языком и формальными представлениями.
- [Творчество, изобретательство и инновационное решение задач](docs/architecture/00S_CREATIVITY_INVENTION_AND_INNOVATIVE_PROBLEM_SOLVING.md) — постановка творческой задачи, расширение пространства вариантов, преодоление фиксации, развитие идей, прототипирование, проверка новизны и полезности, коллективное творчество и происхождение вкладов.
- [Причинное обучение на опыте, накопление знаний и предотвращение повторения ошибок](docs/architecture/00X_CAUSAL_LEARNING_FROM_EXPERIENCE_KNOWLEDGE_ACCUMULATION_AND_ERROR_PREVENTION.md) — извлечение уроков из опыта, проверка обобщений, перенос знаний, контроль забывания и дрейфа, версионирование и безопасное обновление.
- [Когнитивная гибкость, переключение стратегий и адаптация к новым задачам](docs/architecture/00Y_COGNITIVE_FLEXIBILITY_STRATEGY_SWITCHING_AND_ADAPTATION.md) — обнаружение неэффективности подхода, формирование и сравнение альтернатив, безопасное переключение, возврат, адаптация к новым условиям и проверка переноса.
- [Машинное самообучение AGI, непрерывная адаптация и безопасное обновление моделей](docs/architecture/00AP_MACHINE_SELF_LEARNING_CONTINUAL_ADAPTATION_AND_SAFE_MODEL_UPDATING.md) — 40 алгоритмов вычислительного самообучения: активный выбор данных, самоконтролируемое и подкрепляемое обучение, обучение по демонстрациям и предпочтениям, инструменты, непрерывное обучение, метаобучение, перенос, проверка регрессий, безопасное обновление параметров и откат.
- [00AP-1 — Архивный материал об обучении на опыте, обратной связи, экспериментах и внешних результатах](docs/architecture/00AP_EXPERIENCE_DRIVEN_AND_MULTI_AGENT_LEARNING.md) — проектируемый том: заявлены 30 алгоритмов A41–A70, на 2026-12-06 **не написаны**. Описывает замысел: сквозной формат учебного свидетельства, причинная атрибуция действий, анализ обратной связи, контролируемые эксперименты, внешняя независимая проверка, обучение по внешним результатам и общая память единой системы. Существующий файл — раскрытая архивная копия базового тома, а не реализация A41–A70.
- [00AP-2 — Метаобучение и самостоятельное совершенствование процесса машинного обучения AGI](docs/architecture/00AP_META_LEARNING_AND_SELF_IMPROVING_LEARNING_PROCESS.md) — 35 алгоритмов A71–A105: диагностика учебного процесса, выбор и сравнение методов, создание новых стратегий, метаобучение, причинная атрибуция, ресурсное управление, устойчивость и планирование следующих циклов.
- [Когнитивная интеграция, системное мышление и координация функциональных процессов](docs/architecture/00Z_COGNITIVE_INTEGRATION_SYSTEMS_THINKING_AND_FUNCTIONAL_COORDINATION.md) — согласование специализированных функций, карта зависимостей, объединение совместимых данных, сохранение противоречий, распределение ресурсов, проверка общего результата и восстановление после отказов.
- [Самоорганизация, распределение вычислительных ресурсов и управление сложностью](docs/architecture/00AA_SELF_ORGANIZATION_COMPUTATIONAL_RESOURCE_ALLOCATION_AND_COMPLEXITY_MANAGEMENT.md) — выбор необходимых процессов, оценка стоимости вычислений, бюджеты и резервы, приоритеты, параллельное исполнение, управление памятью, остановка и плавное снижение возможностей.
- [Обработка ошибок исполнения, исключительных ситуаций и восстановление целостности работы](docs/architecture/00AB_EXECUTION_ERROR_HANDLING_EXCEPTION_MANAGEMENT_AND_INTEGRITY_RECOVERY.md) — регистрация отклонений, безопасная остановка, частичное выполнение, повторы, откат, компенсация, проверка целостности и подтверждение восстановления.
- [Безопасность, защита от ошибок, угроз и несанкционированного воздействия](docs/architecture/00AC_SECURITY_PROTECTION_AGAINST_ERRORS_THREATS_AND_UNAUTHORIZED_INTERFERENCE.md) — модель угроз, границы доверия, происхождение данных, минимальные полномочия, защита памяти и инструментов, межагентная безопасность, физическая безопасность, мониторинг и испытания.
- [Этика, ответственность, права человека и управление автономией интеллектуальных систем](docs/architecture/00AD_ETHICS_RESPONSIBILITY_HUMAN_RIGHTS_AND_AI_AUTONOMY_GOVERNANCE.md) — оценка воздействия на права, распределение ответственности, пределы автономии, человеческий надзор, справедливость, обжалование, экологические и общественные последствия.
- [Внешнее социальное взаимодействие, распределённое познание и сотрудничество с людьми и системами](docs/architecture/00AE_COLLECTIVE_INTELLIGENCE_DISTRIBUTED_COGNITION_AND_MULTI_AGENT_INTERACTION.md) — распределение ролей и задач, общая модель ситуации, обмен знаниями, независимость участников, разногласия, коллективные ошибки, проверка совместных решений и применение в командах людей и ИИ.
- [Адаптивное взаимодействие со средой, воплощённое познание и ситуационная осведомлённость](docs/architecture/00AF_ADAPTIVE_ENVIRONMENT_INTERACTION_EMBODIED_COGNITION_AND_SITUATIONAL_AWARENESS.md) — модель ситуации, возможности и ограничения носителя, активное восприятие, прогнозирование, безопасное действие, обратная связь и переносимость между человеком, ИИ и роботами.
- [Причинная модель мира, физические законы, пространственно-временные представления и понимание динамики реальности](docs/architecture/00AG_CAUSAL_WORLD_MODEL_PHYSICAL_LAWS_SPATIOTEMPORAL_REPRESENTATIONS_AND_REALITY_DYNAMICS.md) — пространство и время, материя и взаимодействия, физические и биологические механизмы, причинные модели, сложные системы, прогнозы и проверка области применимости.
- [Абстрактное мышление, математические представления, формальные системы и работа с концепциями](docs/architecture/00AH_ABSTRACT_THINKING_MATHEMATICAL_REPRESENTATIONS_FORMAL_SYSTEMS_AND_CONCEPTUAL_REASONING.md) — образование понятий, абстрагирование, математические модели, формализация, доказательства, аналогии, мысленные эксперименты и проверка границ применимости.
- [Пространственное, топологическое и геометрическое мышление, представление форм и структур](docs/architecture/00AI_SPATIAL_TOPOLOGICAL_AND_GEOMETRIC_REASONING_SHAPE_AND_STRUCTURE_REPRESENTATION.md) — пространственные объекты и отношения, системы координат, форма, геометрия, топология, навигация, 2D/3D-модели, CAD и проверка физических действий.
- [Временное мышление, последовательности событий, длительность, ритмы и моделирование изменений](docs/architecture/00AJ_TEMPORAL_REASONING_EVENT_SEQUENCES_DURATION_RHYTHMS_AND_CHANGE_MODELING.md)

- [AL-AR04-141 — управление, планирование действий и замкнутые контуры обратной связи](docs/architecture/00AR-04_AL-AR04-141_CONTROL_PLANNING_AND_FEEDBACK.md) — 26 алгоритмов, 81 архитектурный инвариант и 62 проектных тестовых сценария; L1, реализация и независимая валидация не заявлены.
- [AL-AR04-142 — обучение через действие, опыт и корректировку модели мира](docs/architecture/00AR-04_AL-AR04-142_EXPERIENTIAL_LEARNING_AND_WORLD_MODEL_REVISION.md) — 26 алгоритмов, 76 архитектурных инвариантов и 63 проектных тестовых сценария; L1, реализация и независимая валидация не заявлены.
- [AL-AR04-143 — операционная модель собственной системы, реестр возможностей и наблюдаемость runtime](docs/architecture/00AR-04_AL-AR04-143_OPERATIONAL_SELF_MODEL_CAPABILITY_REGISTRY_AND_RUNTIME_INTROSPECTION.md) — 24 алгоритма, 72 архитектурных инварианта и 64 проектных тестовых сценария; L1, реализация и независимая валидация не заявлены.
- [AL-AR04-144 — причинная модель собственных вычислений и происхождение решений](docs/architecture/00AR-04_AL-AR04-144_CAUSAL_MODEL_OF_INTERNAL_COMPUTATION_AND_DECISION_PROVENANCE.md) — 24 алгоритма, 76 архитектурных инвариантов и 68 проектных тестовых сценариев; L1, реализация и независимая валидация не заявлены.
- [AL-AR04-145 — причинная диагностика ошибок, распределение вклада и управляемое исправление](docs/architecture/00AR-04_AL-AR04-145_CAUSAL_FAULT_DIAGNOSIS_CONTRIBUTION_AND_GOVERNED_REPAIR.md) — 24 алгоритма, 80 архитектурных инвариантов и 66 проектных тестовых сценариев; L1, реализация и независимая валидация не заявлены.
- [AL-AR04-146 — оценка неопределённости, калибровка уверенности и выбор познавательного действия](docs/architecture/00AR-04_AL-AR04-146_UNCERTAINTY_QUANTIFICATION_CALIBRATION_AND_INFORMATION_SEEKING.md) — 24 алгоритма, 80 архитектурных инвариантов и 66 проектных тестовых сценариев; L1, реализация и независимая валидация не заявлены.
- [AL-AR04-147 — модель мира при неполной наблюдаемости и управление состояниями убеждений](docs/architecture/00AR-04_AL-AR04-147_PARTIALLY_OBSERVABLE_WORLD_MODEL_AND_BELIEF_STATE_MANAGEMENT.md) — 24 алгоритма, 80 архитектурных инвариантов и 65 проектных тестовых сценариев; L1, реализация и независимая валидация не заявлены.
- [AL-AR04-148 — иерархическая модель мира, композиция объектов и согласование представлений реальности](docs/architecture/00AR-04_AL-AR04-148_HIERARCHICAL_WORLD_MODEL_AND_COMPOSITIONAL_REALITY.md) — 24 алгоритма, 80 архитектурных инвариантов и 65 проектных тестовых сценариев; L1, реализация и независимая валидация не заявлены.
- [AL-AR04-149 — временная модель мира, события и непрерывность идентичности сущностей](docs/architecture/00AR-04_AL-AR04-149_TEMPORAL_EVENT_CONTINUITY_AND_IDENTITY.md) — 24 алгоритма, 80 архитектурных инвариантов и 65 проектных тестовых сценариев; L1, реализация и независимая валидация не заявлены.
- [AL-AR04-150 — предиктивная сегментация событий, построение эпизодов и обновление ситуационной модели](docs/architecture/00AR-04_AL-AR04-150_PREDICTIVE_EVENT_SEGMENTATION_EPISODIC_MODEL_UPDATING.md) — 24 алгоритма, 45 инвариантов и 40 проектных тестовых сценариев; L1, реализация и независимая валидация не заявлены.
- [AL-AR04-163 — структурная аналогия, причинное отображение и управляемый междоменный перенос](docs/architecture/00AR-04_AL-AR04-163_STRUCTURAL_ANALOGY_CAUSAL_MAPPING_AND_GOVERNED_CROSS_DOMAIN_TRANSFER.md) — 20 алгоритмов, 52 инварианта и 40 проектных экспериментов; L1, реализация и независимая валидация не заявлены.

*и другие документы архитектуры*

### Реестры, стандарты и экспериментальная проверка

- [Стандарт описания мыслительных алгоритмов](docs/architecture/02_ALGORITHM_SPECIFICATION.md) — обязательный паспорт процедуры, проверка результата, ограничения, пример, источники и уровни зрелости.
- [Единая карта интерфейсов и взаимодействия функциональных систем](docs/architecture/00AR_UNIFIED_INTERFACE_MAP_AND_FUNCTIONAL_SYSTEM_INTERACTION.md) — общие контракты обмена, идентификаторы, версии, состояния операций, зависимости и сквозная трассируемость.
- [Инвентаризация и структурный аудит алгоритмов](docs/experiments/02_ALGORITHM_INVENTORY_AND_STRUCTURAL_AUDIT.md) — исходный подсчёт процедур и приоритеты нормализации.
- [Реестр ID алгоритмов 00F–00M](docs/experiments/03_ALGORITHM_ID_REGISTER_F-H.md) — таблица 188 процедур 00F–00M со стабильными идентификаторами, версиями, статусами и зрелостью. Остальные тома (00N–00AR, 00T, 00AP) в реестр не внесены; это известный пробел, зафиксированный в [отчёте о структурной проверке](docs/experiments/14_AUTOMATED_STRUCTURAL_VALIDATION.md).
- [Структурный аудит 00F-A01](docs/experiments/04_ALGORITHM_AUDIT_00F-A01.md) — подробная сверка первой процедуры с паспортом стандарта 02 и интерфейсной картой 00AR.
- [Структурный аудит 00F-A02](docs/experiments/05_ALGORITHM_AUDIT_00F-A02.md) — проверка рабочего поля, ссылок на источники, сохранения отношений и достаточности контекста.
- [Структурный аудит 00F-A03–A10](docs/experiments/06_ALGORITHM_AUDIT_00F-A03_A10.md) — восемь процедур перегрузки, извлечения памяти, восстановления контекста, переключения задач, конфликтов, неожиданных событий и актуализации знаний.
- [Структурный аудит 00G-A01–A14](docs/experiments/07_ALGORITHM_AUDIT_00G-A01_A14.md) — 14 процедур понимания: от сохранения исходника и определения значений до построения модели ситуации и проверки переноса.
- [Структурный аудит 00H-A01–A20](docs/experiments/08_ALGORITHM_AUDIT_00H-A01_A20.md) — 20 процедур ассоциаций, аналогий, воображения, сценариев, гипотез, прогнозов и проверки идей.
- [Перекрёстный аудит 00F–00H](docs/experiments/09_CROSS_FUNCTIONAL_AUDIT_00F_00G_00H.md) — границы ответственности 44 алгоритмов, связи с моделью данных 01, контракты обмена и интеграционные сценарии.
- [Проектные паспорта семи интерфейсов 00F–00H](docs/experiments/10_PRIORITY_INTERFACE_CONTRACTS_00F_00G_00H.md) — входы, выходы, предварительные условия, отказы, неопределённость, безопасность и проверка передачи данных.
- [Автоматическая структурная проверка документации](docs/experiments/14_AUTOMATED_STRUCTURAL_VALIDATION.md) — машинная сверка корпуса с требованиями `AGENTS.md` и стандарта 02: обязательные разделы паспортов, уникальность ID, целостность ссылок, объявленные и фактические диапазоны алгоритмов. Инструмент: [`tools/validate.py`](tools/README.md), машинная форма модели данных: [`tools/schema/`](tools/schema/ithink_core_data_model.schema.json).
- [Исполняемый сценарий независимой проверки одного алгоритма](docs/experiments/15_EXECUTABLE_RUNBOOK_00I-A01.md) — готовый комплект для первого реального прогона `01_VALIDATION_PROTOCOL.md`: роли, предрегистрация критериев, форма исполнителя, правила сведения результатов и различения ошибки исполнителя от дефекта текста. Прогон ещё не выполнен.
- [Пилот AL-120: типизированная привязка параметров и проверка ограничений](docs/experiments/17_AL120_TYPED_BINDING_CONSTRAINT_VALIDATION_PILOT.md) — воспроизводимый синтетический тест из 12 случаев; reference harness проверяет только binding заранее заданной схемы, не автоматическое обнаружение инвариантов.

- [AL-129: исполняемый вертикальный срез](docs/experiments/20_AL129_EXECUTABLE_VERTICAL_SLICE_2026-12-16.md) — C++20 reference fixture для прогноза динамики, расхождения, оценки параметра, locked holdout и отдельного governance gate; 9 внутренних проверок, синтетический сценарий.
- [AL-129: конкурирующие гипотезы и различающие вмешательства](docs/experiments/21_AL129_COMPETING_HYPOTHESES_AND_DISCRIMINATING_INTERVENTIONS.md) — C++20 fixture для сохранения неоднозначности, выбора различающего воздействия и проверки пяти заранее заданных механизмов; 6 внутренних проверок, синтетический сценарий.


---

**Главный принцип:**  
Сначала сделать мышление видимым и исполняемым на бумаге. Затем — исследовать, проверять и улучшать каждую операцию. Только после этого — автоматизировать то, что уже понятно и проверено.


## Новые архитектурные спецификации

- [AL-AR04-163 — структурная аналогия и управляемый междоменный перенос](docs/architecture/00AR-04_AL-AR04-163_STRUCTURAL_ANALOGY_CAUSAL_MAPPING_AND_GOVERNED_CROSS_DOMAIN_TRANSFER.md) — 20 алгоритмов, 52 инварианта, 40 проектных экспериментов; L1.
- [AL-AR04-164 — восстановление скрытых состояний и оценивание латентной динамики](docs/architecture/00AR-04_AL-AR04-164_OBSERVABILITY_AWARE_LATENT_STATE_RECONSTRUCTION_AND_DYNAMIC_ESTIMATION.md) — 20 алгоритмов, 57 инвариантов, 40 проектных экспериментов; L1.

Все перечисленные спецификации являются архитектурными документами. Реализация и независимая валидация не заявлены.

- [AL-AR04-165 — декомпозиция причинной системы на автономные механизмы и проверка инвариантности](docs/architecture/00AR-04_AL-AR04-165_CAUSAL_MECHANISM_MODULARITY_AUTONOMY_AND_ENVIRONMENTAL_INVARIANCE.md) — 20 алгоритмов, 59 инвариантов, 40 проектных экспериментов; L1.

- [AL-AR04-166 — многошкальное временное причинное восстановление и идентификация с учётом дискретизации](docs/architecture/00AR-04_AL-AR04-166_MULTISCALE_TEMPORAL_CAUSAL_RECONSTRUCTION_AND_SAMPLING_AWARE_IDENTIFICATION.md) — 20 алгоритмов, 55 инвариантов, 40 проектных экспериментов; L1.

- [AL-AR04-167 — многоуровневая причинная эмерджентность и проверка межмасштабных механизмов](docs/architecture/00AR-04_AL-AR04-167_MULTILEVEL_CAUSAL_EMERGENCE_AND_CROSS_SCALE_MECHANISM_VALIDATION.md) — 20 алгоритмов, 62 инварианта, 40 проектных экспериментов; L1.

- [AL-AR04-198 — конструктивное преодоление ограничений и исследование выполнимости](docs/architecture/00AR-04_AL-AR04-198_CONSTRUCTIVE_IMPOSSIBILITY_CHALLENGE_FEASIBILITY_SEARCH_AND_BREAKTHROUGH_ENGINEERING.md) — 40 алгоритмов; L1.
- [AL-AR04-199 — многослойная модель реальности, матрицы миров, перспектива наблюдателя и 4D-представление](docs/architecture/00AR-04_AL-AR04-199_LAYERED_REALITY_MODEL_ALIGNMENT_OBSERVER_PERSPECTIVE_AND_4D_WORLD_REPRESENTATION.md) — 52 алгоритма; 28 разделов; виртуальный параметрический поиск и обратный перенос успешных сценариев в лабораторные условия; L1.
- [AL-AR04-200 — многоуровневая точность симуляций, активный выбор экспериментов и калибровка доказательств](docs/architecture/00AR-04_AL-AR04-200_MULTI_FIDELITY_SIMULATION_ACTIVE_EXPERIMENT_SELECTION_AND_EVIDENCE_CALIBRATION.md) — 40 алгоритмов; 23 раздела; выбор следующих симуляций и лабораторных проверок по информативности, стоимости и неопределённости; L1.
- [AL-AR04-201 — межмировые инварианты, симметрии, перенос закономерностей и границы режимов](docs/architecture/00AR-04_AL-AR04-201_CROSS_WORLD_INVARIANCE_SYMMETRY_REGIME_TRANSFER_AND_VALIDITY_BOUNDARIES.md) — 40 алгоритмов; 19 разделов; проверка устойчивости закономерностей при преобразовании матриц миров, смене масштаба и режимов; L1.
- [AL-AR04-202 — обнаружение управляющих уравнений, символьный синтез моделей и проверка идентифицируемости](docs/architecture/00AR-04_AL-AR04-202_GOVERNING_EQUATION_DISCOVERY_SYMBOLIC_MODEL_SYNTHESIS_AND_IDENTIFIABILITY.md) — 40 алгоритмов; 17 разделов; восстановление алгебраических, ODE/PDE и гибридных моделей с проверкой альтернатив, идентифицируемости и границ применимости; L1.
- [AL-AR04-203 — многомасштабное соединение уравнений, обнаружение замыканий и межуровневая согласованность моделей](docs/architecture/00AR-04_AL-AR04-203_MULTISCALE_EQUATION_COUPLING_CLOSURE_DISCOVERY_AND_CROSS_SCALE_CONSISTENCY.md) — 40 алгоритмов; 15 разделов; coarse-graining, closure discovery, интерфейсные балансы, перенос неопределённости и проверка согласованности моделей; L1.
- [AL-AR04-204 — обнаружение бифуркаций, классификация критических переходов и исследование границ устойчивости](docs/architecture/00AR-04_AL-AR04-204_BIFURCATION_DISCOVERY_CRITICAL_TRANSITION_CLASSIFICATION_AND_STABILITY_BOUNDARIES.md) — 40 алгоритмов; 15 разделов; анализ устойчивости, ранние сигналы, различение бифуркационных, шумовых, rate-induced и ложных переходов; L1.
- [AL-AR04-205 — самоорганизация, эмерджентные структуры, коллективная динамика и обнаружение новых функций](docs/architecture/00AR-04_AL-AR04-205_SELF_ORGANIZATION_EMERGENT_STRUCTURE_COLLECTIVE_DYNAMICS_AND_FUNCTION_DISCOVERY.md) — 40 алгоритмов; 15 разделов; локальные правила, макропеременные, коллективные режимы, функциональная эмерджентность, возмущения и межмасштабная проверка; L1.
- [AL-AR04-206 — динамика информации: хранение, копирование, передача, стирание, избыточность и синергия](docs/architecture/00AR-04_AL-AR04-206_DYNAMIC_INFORMATION_STORAGE_TRANSFER_REDUNDANCY_SYNERGY_AND_ERASURE.md) — 40 алгоритмов; 15 разделов; временная многомерная декомпозиция информационных потоков, распределённое хранение, estimator robustness и межмасштабная проверка; L1.
- [AL-AR04-207 — временное реляционное мышление, интервальные ограничения и иерархическое представление времени](docs/architecture/00AR-04_AL-AR04-207_TEMPORAL_RELATIONAL_REASONING_INTERVAL_CONSTRAINTS_AND_HIERARCHICAL_TIME.md) — 40 алгоритмов; 15 разделов; интервальная алгебра, сети временных ограничений, частичный порядок, длительности и временные иерархии; L1.
- [AL-AR04-208 — вывод скрытых правил задачи, проверка гипотез и перенос абстрактных правил между контекстами](docs/architecture/00AR-04_AL-AR04-208_LATENT_TASK_RULE_INFERENCE_HYPOTHESIS_TESTING_AND_CROSS_CONTEXT_TRANSFER.md) — 40 алгоритмов; 15 разделов; вывод правил из ограниченных примеров, диагностические тесты, контрпримеры, проверка идентифицируемости и абстрактного переноса; L1.
- [AL-AR04-209 — адаптивный выбор представления понятий, переключение форматов и сохранение семантики](docs/architecture/00AR-04_AL-AR04-209_ADAPTIVE_CONCEPT_REPRESENTATION_SELECTION_SWITCHING_AND_SEMANTIC_PRESERVATION.md) — 40 алгоритмов; 16 разделов; портфель представлений, task-conditioned selection, семантически контролируемые преобразования, round-trip проверки и переключение форматов; L1.
- [AL-AR04-210 — многометодное обнаружение латентных конструктов, валидность измерения и инвариантность](docs/architecture/00AR-04_AL-AR04-210_MULTI_METHOD_LATENT_CONSTRUCT_DISCOVERY_MEASUREMENT_VALIDITY_AND_INVARIANCE.md) — 40 алгоритмов; 16 разделов; trait/method separation, идентифицируемость факторов, валидность конструкта, measurement invariance, DIF и переносимость измерения; L1.
- [AL-AR04-211 — обнаружение структуры взаимодействий, проверка аддитивности, синергии и редуцируемости моделей высокого порядка](docs/architecture/00AR-04_AL-AR04-211_INTERACTION_STRUCTURE_DISCOVERY_ADDITIVITY_SYNERGY_AND_HIGHER_ORDER_REDUCIBILITY.md) — 40 алгоритмов; 16 разделов; проверка аддитивных, парных и higher-order моделей, нелинейных альтернатив, синергии и редуцируемости; L1.
- [AL-AR04-212 — специализированная формализация причинных контуров обратной связи](docs/architecture/00AR-04_AL-AR04-212_CAUSAL_FEEDBACK_LOOP_DISCOVERY_TOPOLOGY_POLARITY_DELAY_AND_DYNAMIC_VALIDATION.md) — 40 алгоритмов; 18 разделов; детализация наследуемой функции алгоритма 47 и AL135-10: циклическая топология, полярность, задержки, петлевое усиление, идентифицируемость и смена доминирования; L1.
- [AL-AR04-213 — перенос причинных эффектов между популяциями и средами, selection diagrams и объединение данных](docs/architecture/00AR-04_AL-AR04-213_CAUSAL_EFFECT_TRANSPORTABILITY_SELECTION_DIAGRAMS_TARGET_POPULATION_AND_DATA_FUSION.md) — 40 алгоритмов; 17 разделов; формализация target estimand, selection diagrams, transport formulas, overlap/positivity, data fusion, sensitivity analysis и частичной идентификации; L1.
- [AL-AR04-214 — контрфактическая симуляция параметрических миров и проверка вмешательств](docs/architecture/00AR-04_AL-AR04-214_COUNTERFACTUAL_PARAMETERIZED_WORLD_SIMULATION_AND_INTERVENTION_VALIDATION.md) — 40 алгоритмов, 45 инвариантов и 40 проектных тестовых сценариев; World Matrix, baseline reconstruction, abduction → action → prediction, parameter/structure interventions, uncertainty propagation, fidelity, factual/counterfactual separation and evidence governance; L1.
- [AL-AR04-215 — онтология физических законов, пространство фундаментальных параметров и обнаружение допустимых миров](docs/architecture/00AR-04_AL-AR04-215_PHYSICAL_LAW_ONTOLOGY_FUNDAMENTAL_PARAMETER_SPACE_AND_ADMISSIBLE_WORLDS.md) — 40 алгоритмов, 45 инвариантов и 40 проектных тестовых сценариев; Theory Registry, dimension ontology, Buckingham Π groups, parameter dependency graphs, mathematical/empirical admissible regions, symmetry, conservation, stability, phase regimes and evidence governance; L1.
- [AL-AR04-216 — причинная эмерджентность, межмасштабные вмешательства и проверка макроуровневой причинной организации](docs/architecture/00AR-04_AL-AR04-216_CAUSAL_EMERGENCE_MULTISCALE_INTERVENTION_AND_MACRO_CAUSAL_VALIDATION.md) — 40 алгоритмов, 40 архитектурных инвариантов и 40 проектных тестовых сценариев; coarse-graining, micro/macro intervention correspondence, TPM, марковость, Effective Information, prior sensitivity, multi-scale causal profiles, holdout и независимая репликация; L1.
- [AL-AR04-217 — обнаружение изменений причинных механизмов, диагностика нестационарности и обратимая эволюция модели мира](docs/architecture/00AR-04_AL-AR04-217_CAUSAL_MECHANISM_CHANGE_DETECTION_NONSTATIONARY_WORLD_ADAPTATION_AND_REVERSIBLE_MODEL_EVOLUTION.md) — 40 алгоритмов, 41 архитектурный инвариант и 41 проектный тестовый сценарий; distribution shift taxonomy, mechanism-level change detection, invariant prediction, CD-NOD concepts, abrupt/gradual/recurring regimes, measurement drift, candidate models, shadow validation, approval gates, rollback and immutable model history; L1.
- [AL-AR04-218 — память причинных закономерностей, перенос опыта и консолидация проверенных обобщений](docs/architecture/00AR-04_AL-AR04-218_CAUSAL_MEMORY_EXPERIENCE_TRANSFER_AND_VALIDATED_REGULARITY_CONSOLIDATION.md) — 40 алгоритмов, 41 архитектурный инвариант и 41 проектный тестовый сценарий; типизированная эпизодическая/семантическая/причинная/процедурная память, provenance, source monitoring, структурное извлечение, обнаружение ложных аналогий, отрицательное знание, независимость свидетельств, locked holdout, replay без двойного счёта, версионирование и CPU-first реализация; L1.
- [AL-AR04-219 — механизмы внимания, значимости и активного познания](docs/architecture/00AR-04_AL-AR04-219_ATTENTION_SALIENCE_AND_ACTIVE_COGNITION.md) — 40 алгоритмов, 41 архитектурный инвариант и 41 проектный тестовый сценарий; раздельные оси salience/relevance/novelty/uncertainty/risk, Pareto-выбор, VOI/EIG/VOC, активное обучение и экспериментирование, CPU/RAM/I/O scheduling, гистерезис, anti-starvation, coverage, объяснимая трасса и передача опыта в AL-218; L1.
- [AL-AR04-220 — метапознание, калибровка уверенности и обнаружение собственных ошибок](docs/architecture/00AR-04_AL-AR04-220_METACOGNITION_CONFIDENCE_CALIBRATION_AND_SELF_ERROR_DETECTION.md) — 40 алгоритмов, 41 архитектурный инвариант и 41 проектный тестовый сценарий; атомизация утверждений, provenance-аудит, разложение неопределённости, доменная калибровка, proper scoring rules, selective risk/abstention, независимая верификация, мониторинг ошибок, rollback и единый CPU-first runtime; L1.
- [AL-AR04-221 — самомодель единого разума, карта возможностей и границы компетентности](docs/architecture/00AR-04_AL-AR04-221_SELF_MODEL_CAPABILITY_BOUNDARIES_AND_RUNTIME_STATE.md) — 40 алгоритмов, 42 архитектурных инварианта и 42 проектных тестовых сценариев; реестр компонентов и capability contracts, статусы зрелости, evidence/provenance, runtime/resource awareness, competence envelopes, dependency/permission model, drift detection, безопасная диагностика, versioned snapshots и rollback; L1.
- [AL-AR04-222 — единый контур целей, намерений, планирования и контроля исполнения](docs/architecture/00AR-04_AL-AR04-222_UNIFIED_GOALS_INTENTIONS_PLANNING_AND_EXECUTION_CONTROL.md) — 42 алгоритма, 42 архитектурных инварианта и 43 проектных тестовых сценария; проверяемые цели и устойчивые намерения, HTN/STRIPS/PDDL-подобное планирование, ресурсные и временные ограничения, action contracts, safety/permission gates, execution receipts, read-back, idempotency, recovery, replanning и независимая верификация достижения цели; L1.
- [AL-AR04-223 — сенсомоторный контур, взаимодействие с реальным миром и обучение на последствиях собственных действий](docs/architecture/00AR-04_AL-AR04-223_SENSORIMOTOR_REAL_WORLD_INTERACTION_AND_ACTION_OUTCOME_LEARNING.md) — 40 алгоритмов, 45 архитектурных инвариантов и 50 проектных тестовых сценариев; паспорта и калибровка сенсоров, временная синхронизация, оценивание состояния и наблюдаемость, координатные преобразования, actuator contracts, RealityGate, замкнутая обратная связь, диагностика отказов, проверка физического эффекта, causal attribution, контролируемое уточнение динамических моделей и sim-to-real governance; L1.
- [AL-AR04-224 — многоуровневая аналитическая координация, структурная декомпозиция, триангуляция методов и синтез целостного понимания](docs/architecture/00AR-04_AL-AR04-224_MULTILEVEL_ANALYTICAL_ORCHESTRATION_STRUCTURAL_DECOMPOSITION_METHOD_TRIANGULATION_AND_SYNTHESIS.md) — 30 алгоритмов, 40 архитектурных инвариантов и 40 проектных тестовых сценариев; многоуровневые представления, карта зависимостей, проверка независимости методов, чувствительность к данным/предположениям/методам/структуре, диагностика расхождений, робастность и синтез с сохранением неопределённости; L1.
- План независимой валидации AL-224: [EXP-224-01…EXP-224-22](docs/experiments/77_AL224_MULTILEVEL_ANALYTICAL_ORCHESTRATION_VALIDATION_PLAN.md) — сценарии проверки зависимости методов, чувствительности, расхождений, воспроизводимости и CPU-first исполнения; все испытания пока not_started.

- [AL-AR04-230 — гражданский стратегический аналитический контур и интеграция информационных методов](docs/architecture/00AR-04_AL-AR04-230_CIVILIAN_STRATEGIC_ANALYTICAL_TRADECRAFT_AND_INFORMATION_FUSION.md) — гражданская адаптация структурированной аналитики, ситуационных снимков, оценки источников, альтернативных гипотез, раннего предупреждения, сценариев и конструктивной критики; 26 алгоритмов; L1.
- [AL-AR04-231 — анализ конкурирующих гипотез и матрица свидетельств (ACH)](docs/architecture/00AR-04_AL-AR04-231_ANALYSIS_OF_COMPETING_HYPOTHESES_AND_EVIDENCE_MATRIX.md) — генерация альтернатив, матрица свидетельств, диагностичность, контрдоказательства, зависимость источников и чувствительность кодирования; 25 алгоритмов; L1.
- [AL-AR04-232 — аудит ключевых допущений, достоверности источников и происхождения информации](docs/architecture/00AR-04_AL-AR04-232_KEY_ASSUMPTIONS_SOURCE_CREDIBILITY_AND_INFORMATION_PROVENANCE_AUDIT.md) — граф допущений, аудит первичных источников, цепочки пересказов, зависимость публикаций, трансформации данных и пересмотр зависимых выводов; 25 алгоритмов; L1.
- [AL-AR04-233 — гражданские индикаторы, сигналы изменений и раннее предупреждение](docs/architecture/00AR-04_AL-AR04-233_CIVILIAN_INDICATORS_SIGNPOSTS_AND_EARLY_WARNING.md) — базовые линии, сезонность, дрейф измерений, обнаружение изменений, false alarms, missed events и безопасная маршрутизация предупреждений; 26 алгоритмов; L1.
- [AL-AR04-234 — альтернативные будущие, сценарный анализ и стресс-тестирование гражданских систем](docs/architecture/00AR-04_AL-AR04-234_CIVILIAN_ALTERNATIVE_FUTURES_SCENARIO_ANALYSIS_AND_STRESS_TESTING.md) — движущие силы, критические неопределённости, альтернативные сценарии, последствия второго порядка, стресс-тесты и адаптивные меры; 25 алгоритмов; L1.
- [AL-AR04-235 — конструктивная red-team-проверка, premortem и обеспечение гражданской безопасности](docs/architecture/00AR-04_AL-AR04-235_CONSTRUCTIVE_RED_TEAM_PREMORTEM_AND_CIVILIAN_SAFETY_ASSURANCE.md) — независимый аудит требований, FMEA-подобная декомпозиция, общие причины отказов, человеческий фактор, premortem и безопасная проверка устранения дефектов; 27 алгоритмов; L1.


- [AL-AR04-238 — реконструкция событий, причинно-временных цепочек и процессов по неполной информации](docs/architecture/00AR-04_AL-AR04-238_EVENT_RECONSTRUCTION_CAUSAL_TEMPORAL_CHAINS_AND_INCOMPLETE_EVIDENCE.md) — 42 алгоритма; атомизация свидетельств, разрешение идентичности событий, временные интервалы и частичный порядок, отдельные временной и причинный графы, пропуски и смещение наблюдения, конкурирующие реконструкции, анализ чувствительности, человеческая экспертиза и воспроизводимость; L1.
- [AL-AR04-239 — независимое воспроизведение, синтез свидетельств и проверка научных и технических утверждений](docs/architecture/00AR-04_AL-AR04-239_INDEPENDENT_REPLICATION_EVIDENCE_SYNTHESIS_AND_CLAIM_VALIDATION.md) — 30 алгоритмов; вычислительная воспроизводимость и независимая репликация, проверка протоколов и происхождения артефактов, сравнимость результатов, метрология, риски смещения, синтез и неоднородность, анализ чувствительности и воздержание при недостаточности данных; L1.
- [AL-AR04-240 — междоменный перенос знаний, структурная аналогия и контроль отрицательного переноса](docs/architecture/00AR-04_AL-AR04-240_CROSS_DOMAIN_STRUCTURAL_ANALOGY_TRANSFER_AND_NEGATIVE_TRANSFER_CONTROL.md) — 30 алгоритмов; структурное отображение отношений, абстрактные инварианты, проверка размерностей и граничных условий, межмасштабный и межрежимный перенос, отрицательный перенос, контрпримеры, различающие эксперименты и границы применимости; L1.
- [AL-AR04-242 — гражданское исследование операций и количественная оптимизация ресурсов](docs/architecture/00AR-04_AL-AR04-242_CIVILIAN_OPERATIONS_RESEARCH_AND_RESOURCE_OPTIMIZATION.md) — 40 предметных алгоритмов; транспортные потоки, производственные мощности, очереди, запасы, расписания, надёжность, стохастические и робастные модели; PHP-срез включает min-cost flow, M/M/1, EOQ, прямоугольную задачу назначения венгерским алгоритмом и CPM с явной маршрутизацией Engine; семейство L1 до полной проверки.
- [AL-AR04-241 — аудит формирования понятий, скрытых переменных и абстракций](docs/architecture/00AR-04_AL-AR04-241_CONCEPT_FORMATION_LATENT_VARIABLE_DISCOVERY_AND_ABSTRACTION.md) — исторический аудиторский документ L1, не отдельная активная компетенция по архитектурной рекомендации; все 30 процедур сопоставлены с AL-132/133/134/170/164/131 и штатными владельцами проверки/памяти. Ошибочная ссылка на AL-089/090 исправлена. В skills/REGISTRY.md отдельной регистрации AL-241 нет; фактический runtime-статус UNKNOWN / NOT OBSERVED, runtime-деактивация не подтверждена. См. разделы 16–17.
- [AL-AR04-237 — обнаружение информационных противоречий, зависимостей и системных аномалий](docs/architecture/00AR-04_AL-AR04-237_INFORMATION_CONTRADICTION_DEPENDENCY_AND_SYSTEMIC_ANOMALY_ANALYSIS.md) — 27 алгоритмов; классификация реальных и мнимых противоречий, проверка контекста и метрологии, граф происхождения и независимости источников, обнаружение аномалий, неразрушающее разрешение конфликтов, распространение неопределённости и пересмотр зависимых выводов; L1.
- [AL-AR04-236 — сравнение гражданских вариантов решений и формирование аналитической записки](docs/architecture/00AR-04_AL-AR04-236_CIVILIAN_DECISION_OPTIONS_COMPARISON_AND_DECISION_BRIEF.md) — жёсткие ограничения, многокритериальное сравнение, Pareto-анализ, стоимость жизненного цикла, обратимость, распределение последствий и human decision receipt; 26 алгоритмов; L1.
- План валидации гражданского аналитического семейства: [EXP-230…EXP-ALL](docs/experiments/78_CIVILIAN_STRATEGIC_ANALYTICAL_TRADECRAFT_VALIDATION_PLAN.md) — 40 сценариев испытаний; текущий статус всех сценариев not_started.
- Сквозной план интеграционной валидации симуляции и доказательств: [EXP79-01…EXP79-35](docs/experiments/79_AL226_AL214_SIMULATION_TO_EVIDENCE_INTEGRATION_VALIDATION_PLAN.md) — 35 сценариев для AL-226, AL-214, AL-200, AL-150 и контура проверки/памяти; все not_started.
- Аудит программной реализации PHP и интеграции runtime: [EXP-80](docs/experiments/80_AGI_PHP_RUNTIME_IMPLEMENTATION_AND_INTEGRATION_AUDIT.md) — 131 PHP source file и 15 test scripts инвентаризированы; выявлены границы основного Engine, внутрипроцессной памяти, capability discovery и Batch2Slice placeholder; 25 следующих интеграционных сценариев not_started.
- Исполнительная граница когнитивных операций: [EXP-81](docs/experiments/81_PROCESSOR_HANDLER_REGISTRY_AND_REAL_EXECUTION_BOUNDARY.md) — ProcessorHandler, явный ProcessorRegistry и ProcessorDispatcher подключены к фазе 7 Engine; NOT_REGISTERED/COMPLETED/FAILED различаются, автоматическое принятие результата запрещено.
- Первый встроенный предметный обработчик: [EXP-82](docs/experiments/82_INTERPRET_HANDLER_FIRST_BUILTIN_PROCESSOR_IMPLEMENTATION.md) — Interpret подключён к default registry; сохраняет исходные леммы, проверяет полноту структурированных аннотаций и не выдумывает недостающий смысл.
- CPM: [EXP-84](docs/experiments/84_AL242_CPM_VALIDATION_PLAN.md) — отдельная проверка сетевого планирования, ранних/поздних сроков, резервов и циклов; все сценарии пока not_started.
- Задача назначения AL242-17: [EXP-85](docs/experiments/85_AL242_ASSIGNMENT_VALIDATION_PLAN.md) — 20 сценариев проверки прямоугольного венгерского алгоритма, запрещённых пар, infeasible-состояния, детерминизма и независимого полного перебора; все сценарии not_started.
- Ресурсно-ограниченное расписание AL242-19: [EXP-86](docs/experiments/86_AL242_RCPSP_VALIDATION_PLAN.md) — 27 сценариев проверки предшествований, возобновляемых ресурсов, точного ограниченного поиска и независимого временного oracle; все сценарии not_started.
- Исполняемый гражданский модуль исследования операций: [EXP-83](docs/experiments/83_AL242_CIVILIAN_OPERATIONS_RESEARCH_VALIDATION_PLAN.md) — 41 сценарий транспортного/OR-среза; исполнение не подтверждено, GitHub Actions не запускались.
- [EXP-88 — проверка допуска исторических методов к гражданской валидации](docs/experiments/88_HISTORICAL_KNOWLEDGE_CONVERSION_GATE_VALIDATION_PLAN.md) — 25 сценариев; локальное выполнение не подтверждено; GitHub Actions не запускались.

- [HistoricalKnowledgeRepository](AGI_php/src/HistoricalKnowledgeRepository.php) — PHP/SQLite append-only хранилище: атомарная запись графа, версии, снимки, история, SHA-256 цепочка событий, обнаружение tampering и задачи перепроверки; кодовый статус L2, локальное исполнение не подтверждено.
- [Спецификация HistoricalKnowledgeRepository](docs/principles/HISTORICAL_KNOWLEDGE_REPOSITORY_SPEC.md) — контракт неизменяемого хранения версий, аудита, транзакций, снимков, контрольных сумм и зависимостей исторического графа; спецификация L1, реализация L2.
- [EXP-90 — проверка HistoricalKnowledgeRepository](docs/experiments/90_HISTORICAL_KNOWLEDGE_REPOSITORY_VALIDATION_PLAN.md) — 55 сценариев транзакционности, версионирования, восстановления, целостности, цепочки событий и перепроверки зависимостей; все NOT_STARTED.

- [HistoricalKnowledgeAnchor](AGI_php/src/HistoricalKnowledgeAnchor.php) — формирует переносимый unsigned anchor текущей головы цепочки и snapshot; проверяет канонический SHA-256 envelope; цифровая подпись и независимое внешнее хранение не реализованы.
- [Спецификация HistoricalKnowledgeAnchor](docs/principles/HISTORICAL_KNOWLEDGE_ANCHOR_SPEC.md) — формат контрольной точки, процедура экспорта, границы доказательства, модель угроз и требования к будущему внешнему signer/verifier.
- [EXP-91 — проверка HistoricalKnowledgeAnchor](docs/experiments/91_HISTORICAL_KNOWLEDGE_ANCHOR_VALIDATION_PLAN.md) — 47 сценариев; все NOT_STARTED, локальное исполнение не подтверждено.

- [HistoricalKnowledgeAnchorVerifier](AGI_php/src/HistoricalKnowledgeAnchorVerifier.php) — сопоставляет ранее сохранённую контрольную точку с текущей или исторической последовательностью SQLite; различает точное совпадение, валидный префикс, расхождение и ошибку целостности. Для unsigned anchor доверие остаётся UNCONFIRMED.

- **SQL Memory Core v1:** [архитектура памяти](docs/architecture/03_SQL_MEMORY_ARCHITECTURE.md), [SQL schema](database/schema/001_memory_core.sql), [MemoryRepository](AGI_php/src/Memory/MemoryRepository.php), [инициализация и импорт](AGI_php/bin/memory-init.php), [план проверки EXP-92](docs/experiments/92_SQL_MEMORY_VALIDATION_PLAN.md). Рабочая память CLI подключена к SQLite; JSON seed-файлы используются только для первоначального импорта при пустой базе.


- **SQL document memory v1:** полные версии документов репозитория сохраняются в `memory_documents` и append-only `memory_document_versions`; импортёр [DocumentMemoryImporter.php](AGI_php/src/Memory/DocumentMemoryImporter.php), CLI [memory-import-docs.php](AGI_php/bin/memory-import-docs.php), миграция [002_memory_documents.sql](database/schema/002_memory_documents.sql), контракт [03_SQL_MEMORY_DOCUMENT_INGESTION.md](docs/architecture/03_SQL_MEMORY_DOCUMENT_INGESTION.md), испытания [EXP-93](docs/experiments/93_DOCUMENT_MEMORY_INGESTION_VALIDATION_PLAN.md). На снимке дерева репозитория от 2026-12-19 обнаружено 684 Markdown/TXT документа в `docs/` и `skills/`; это инвентаризация кандидатов, а не утверждение об их импорте.


- **SQL document extraction v1:** [DocumentSectionExtractor](AGI_php/src/Memory/DocumentSectionExtractor.php) и явная команда [memory-extract-sections.php](AGI_php/bin/memory-extract-sections.php) сохраняют Markdown-разделы как кандидаты с точными UTF-8 byte offsets и ссылкой на immutable document version; миграция [003_memory_document_extractions.sql](database/schema/003_memory_document_extractions.sql), контракт [04_SQL_DOCUMENT_EXTRACTION_AND_PROVENANCE.md](docs/architecture/04_SQL_DOCUMENT_EXTRACTION_AND_PROVENANCE.md), ручной план [EXP-94](docs/experiments/94_SQL_DOCUMENT_EXTRACTION_VALIDATION_PLAN.md). Семантическое толкование, создание typed algorithm/skill records и проверка знаний не выполняются автоматически; EXP-94 остаётся NOT_STARTED.


- **SQL-driven algorithm passport structuring:** [AlgorithmPassportStructurer](AGI_php/src/Memory/AlgorithmPassportStructurer.php) reads profile fields and heading aliases from migration [004_memory_structuring.sql](database/schema/004_memory_structuring.sql), then stores append-only provisional candidates with reviewed source provenance. Manual command: `cd AGI_php && php bin/memory-structure-algorithm.php <document_id> <document_version>`. Contract: [ALG-STRUCT-001](docs/architecture/05_SQL_DRIVEN_ALGORITHM_STRUCTURING.md); manual plan: [EXP-95](docs/experiments/95_SQL_DRIVEN_ALGORITHM_STRUCTURING_VALIDATION_PLAN.md). Candidates are not verified or executable.


- **SQL-backed Algorithm Operation Graph:** migration [005_memory_operation_graph.sql](database/schema/005_memory_operation_graph.sql) adds SQL registries for node, edge and variable types plus append-only graph snapshots, nodes, edges and variable declarations. [AlgorithmOperationGraphRepository](AGI_php/src/Memory/AlgorithmOperationGraphRepository.php) stores source-grounded graph candidates and checks entry/terminal structure, required branch outputs and reachability. Contract: [ALG-OPGRAPH-001](docs/architecture/06_SQL_ALGORITHM_OPERATION_GRAPH.md); manual validation: [EXP-96](docs/experiments/96_SQL_ALGORITHM_OPERATION_GRAPH_VALIDATION_PLAN.md), 54 scenarios, all NOT_STARTED. Graphs remain CANDIDATE and non-executable; an explicit JSON import command is available, but no natural-language operation parser or automatic graph builder is included.

- Manual graph input: `cd AGI_php && php bin/memory-store-operation-graph.php <graph-input.json>` validates and stores an explicitly supplied source-grounded graph; it does not infer operations from prose or execute nodes.


- **SQL-backed Typed Expression AST:** migration [006_memory_expression_ast.sql](database/schema/006_memory_expression_ast.sql) adds SQL registries for AST node/value/operator types and append-only expression-set snapshots, AST nodes and ordered child edges. [AlgorithmExpressionRepository](AGI_php/src/Memory/AlgorithmExpressionRepository.php) preserves exact accepted-source provenance, validates tree structure, resolves declared graph variables and performs conservative static operand/arity checks without evaluating expressions. Contract: [ALG-EXPR-001](docs/architecture/07_SQL_TYPED_EXPRESSION_AST.md); manual validation: [EXP-97](docs/experiments/97_SQL_TYPED_EXPRESSION_AST_VALIDATION_PLAN.md), 60 scenarios, all NOT_STARTED. All expression sets remain non-executable.
- Manual expression import: `cd AGI_php && php bin/memory-store-expression-ast.php expression-set-input.json`. This is an explicit JSON transport boundary, not a prose parser or expression evaluator.


- **AL-AR04-244 — сравнительная нейрофункциональная архитектура: распределённые контуры и координация единого разума:** [спецификация](docs/architecture/00AR-04_AL-AR04-244_COMPARATIVE_NEUROFUNCTIONAL_ARCHITECTURE_DISTRIBUTED_CIRCUITS_AND_GLOBAL_COORDINATION.md), [научная карта](docs/sources/15_COMPARATIVE_NEUROFUNCTIONAL_ARCHITECTURE_2026.md), [PHP coordinator](AGI_php/src/ComparativeNeurofunctionalCoordinator.php), [план EXP](docs/experiments/EXP-AR04-244_COMPARATIVE_NEUROFUNCTIONAL_COORDINATION_VALIDATION_PLAN.md) — 22 алгоритма, 26 ручных сценариев NOT_STARTED; L1, runtime/SQL/эксперименты не выполнены.
- **AL-AR04-243 — единое автономное самообучение, извлечение знаний и эволюция модели мира:** [спецификация](docs/architecture/00AR-04_AL-AR04-243_UNIFIED_AUTONOMOUS_SELF_LEARNING_KNOWLEDGE_ACQUISITION_WORLD_MODEL_AND_MEMORY_EVOLUTION.md) — 36 процедур единого контура от захвата источника до обратной связи; сущности, понятия, утверждения, отношения, алгоритмические кандидаты, доказательства, допуск и пересборка модели мира; L1, реализация полного контура не заявляется.
- **AL-AR04-244 — сравнительная нейрофункциональная архитектура и перенос вычислительных принципов между видами:** [спецификация](docs/architecture/00AR-04_AL-AR04-244_COMPARATIVE_NEUROFUNCTIONAL_ARCHITECTURE_AND_CROSS_SPECIES_ALGORITHM_TRANSFER.md) — 24 алгоритма, 24 инварианта и 40 проектных сценариев; pattern separation, параллельные следы памяти, replay, когнитивные карты, векторная навигация, локальная обработка и глобальная координация; L1.
- [EXP-119 — проверка AL-AR04-244](docs/experiments/119_AL244_COMPARATIVE_NEUROSCIENCE_VALIDATION_PLAN.md) — 40 сценариев, все NOT_STARTED; GitHub Actions/CI не запускались.
- **AL-AR04-245 — иерархические представления памяти, выборочная консолидация и реконструкция с сохранением происхождения:** [спецификация](docs/architecture/00AR-04_AL-AR04-245_HIERARCHICAL_MEMORY_SELECTIVE_CONSOLIDATION_AND_PROVENANCE_PRESERVING_RECONSTRUCTION.md) — 24 алгоритма, 32 инварианта и 50 сценариев; параллельное хранение эпизодов и обобщений, provenance каждого элемента реконструкции, выборочная очередь переанализа и контроль схемных искажений; L1.
- [EXP-120 — проверка AL-AR04-245](docs/experiments/120_AL245_HIERARCHICAL_MEMORY_VALIDATION_PLAN.md) — 50 сценариев, все NOT_STARTED; код и CI не запускались.
- **AL-AR04-246 — система внимания, приоритетного отбора и управления когнитивными ресурсами:** [спецификация](docs/architecture/00AR-04_AL-AR04-246_ATTENTION_CONTROL_AND_COGNITIVE_RESOURCE_ALLOCATION.md) — 24 алгоритма, 40 инвариантов и 60 сценариев; единый контур внимания, объяснимые приоритеты, сохранение контекста и координация с scheduler; L1.
- [EXP-121 — проверка AL-AR04-246](docs/experiments/121_AL246_ATTENTION_CONTROL_VALIDATION_PLAN.md) — 60 сценариев, все NOT_STARTED; код и CI не запускались.
- **AL-AR04-247 — внутренняя модель мира, предсказание и контрфактическая симуляция:** [спецификация](docs/architecture/00AR-04_AL-AR04-247_INTERNAL_WORLD_MODEL_PREDICTION_AND_COUNTERFACTUAL_SIMULATION.md) — 24 алгоритма, 40 инвариантов и 60 сценариев; версии world model, прогнозы, rollouts, контрфактические ветви и проверка фактическими исходами; L1.
- [EXP-122 — проверка AL-AR04-247](docs/experiments/122_AL247_WORLD_MODEL_VALIDATION_PLAN.md) — 60 сценариев, все NOT_STARTED; код и CI не запускались.
- **AL-AR04-248 — причинное активное экспериментирование и выбор следующего познавательного действия:** [спецификация](docs/architecture/00AR-04_AL-AR04-248_CAUSAL_ACTIVE_EXPERIMENTATION_AND_INFORMATION_VALUE.md) — 25 алгоритмов, 41 инвариант и 60 сценариев; адаптивный выбор измерений/вмешательств, сравнение гипотез, стоимость, безопасность и остановка; L1.
- [EXP-123 — проверка AL-AR04-248](docs/experiments/123_AL248_ACTIVE_EXPERIMENTATION_VALIDATION_PLAN.md) — 60 сценариев, все NOT_STARTED; код и CI не запускались.
- **AL-AR04-249 — управление переносом причинных механизмов и междоменной проверкой:** [спецификация](docs/architecture/00AR-04_AL-AR04-249_CAUSAL_MECHANISM_TRANSFER_AND_TRANSPORTABILITY_GOVERNANCE.md) — 20 алгоритмов, 41 инвариант и 60 сценариев; сертификаты переноса, классификация сдвигов домена, проверка инвариантности и ограничение области применимости; L1.
- [Research 20 — причинный перенос механизмов между областями](docs/sources/20_CAUSAL_MECHANISM_TRANSFER_AND_CROSS_DOMAIN_VALIDATION.md).
- [EXP-124 — проверка AL-AR04-249](docs/experiments/124_AL249_CROSS_DOMAIN_TRANSFER_VALIDATION_PLAN.md) — 60 сценариев, все NOT_STARTED; код и CI не запускались.
- **AL-AR04-250 — метаоценка и калибровка прогнозов переносимости знаний:** [спецификация](docs/architecture/00AR-04_AL-AR04-250_TRANSFERABILITY_ESTIMATOR_META_EVALUATION_AND_CALIBRATION.md) — 20 алгоритмов, 41 инвариант и 60 сценариев; независимая оценка estimator scores, калибровка, отрицательный перенос, domain/task/time holdout и abstention; L1.
- [Research 21 — оценка переносимости и метакалибровка](docs/sources/21_TRANSFERABILITY_ESTIMATION_META_CALIBRATION_AND_NEGATIVE_TRANSFER.md).
- [EXP-125 — проверка AL-AR04-250](docs/experiments/125_AL250_TRANSFERABILITY_META_EVALUATION_PLAN.md) — 60 сценариев, все NOT_STARTED; код и CI не запускались.
- **AL-AR04-251 — интеграция AL-250 с существующей памятью:** [спецификация](docs/architecture/00AR-04_AL-AR04-251_EXISTING_MEMORY_INTEGRATION_AND_TRANSFER_EVALUATION_TRACEABILITY.md) — 18 алгоритмов, 41 инвариант и 60 сценариев; reuse SQL Memory Core, AL-182 hash-chained event ledger и ForecastLedger semantics без новой миграции.
- [EXP-126 — read-only аудит памяти и журналов](docs/experiments/126_AL251_MEMORY_INTEGRATION_AUDIT_AND_VALIDATION_PLAN.md) — найдено соответствие существующим структурам; runtime integration не выполнена.
- [EXP-127 — испытания интеграции AL-251](docs/experiments/127_AL251_MEMORY_INTEGRATION_VALIDATION_PLAN.md) — 60 сценариев, все NOT_STARTED.
- **AL-AR04-252 — детерминированное воспроизведение оценки переносимости:** [спецификация](docs/architecture/00AR-04_AL-AR04-252_DETERMINISTIC_TRANSFER_EVALUATION_REPLAY.md) — PHP read-only replay поверх AL-182/183.
- [EXP-128 — проверка AL-AR04-252](docs/experiments/128_AL252_DETERMINISTIC_TRANSFER_REPLAY_VALIDATION_PLAN.md) — 63 сценария, все NOT_STARTED.
- **AL-AR04-253 — независимая проверка воспроизводимости:** [аудит и алгоритмы](docs/architecture/00AR-04_AL-AR04-253_INDEPENDENT_REPLAY_REPRODUCIBILITY_AUDIT.md) — 20 алгоритмов, 52 инварианта; 29 тестовых утверждений AL-252/254 в текущем harness.
- [EXP-129 — испытания AL-253](docs/experiments/129_AL253_REPLAY_REPRODUCIBILITY_VALIDATION_PLAN.md) — 68 сценариев, все NOT_STARTED.
- **AL-AR04-254 — интеграция оценки переноса с исследовательским пакетом:** [спецификация](docs/architecture/00AR-04_AL-AR04-254_PORTABLE_EXPERIMENT_REPLAY_PACKAGE.md) — 20 алгоритмов, 59 инвариантов; расширяет AL-185 и использует валидаторы AL-186 без второго упаковщика.
- [EXP-130 — испытания AL-254](docs/experiments/130_AL254_PORTABLE_REPLAY_PACKAGE_VALIDATION_PLAN.md) — 60 сценариев, все NOT_STARTED.
- **AL-AR04-255 — подготовка независимого воспроизведения:** [спецификация](docs/architecture/00AR-04_AL-AR04-255_INDEPENDENT_REPLAY_PREPARATION.md) — 20 алгоритмов, 68 инвариантов; PHP pre-execution gate формирует переносимый replay request без запуска workflow.
- [EXP-131 — испытания AL-255](docs/experiments/131_AL255_INDEPENDENT_REPLAY_PREPARATION_VALIDATION_PLAN.md) — 61 сценарий, все NOT_STARTED.
- **AL-AR04-256 — допуск целевого узла независимого воспроизведения:** [спецификация](docs/architecture/00AR-04_AL-AR04-256_TARGET_NODE_ADMISSION_GATE.md) — 20 алгоритмов, 68 инвариантов; повторная проверка AL-255 request, reuse AL-186 independence assessor, ограниченные runner/resource adapters, только human review без исполнения.
- [EXP-132 — испытания AL-256](docs/experiments/132_AL256_TARGET_NODE_ADMISSION_VALIDATION_PLAN.md) — 70 сценариев, все NOT_STARTED.
- **AL-AR04-257 — криптографическая запись человеческого решения:** [спецификация](docs/architecture/00AR-04_AL-AR04-257_HUMAN_APPROVAL_RECORD.md) — 25 алгоритмов, 105 инвариантов; Ed25519 root-pinned certificate chain, signer role/scope, подпись решения, одноразовый nonce и AL-182 CAS append; APPROVE не авторизует исполнение.
- [EXP-133 — испытания AL-257](docs/experiments/133_AL257_HUMAN_APPROVAL_VALIDATION_PLAN.md) — 90 сценариев, все NOT_STARTED.
- **AL-AR04-258 — Controlled Replay Executor:** [спецификация](docs/architecture/AL-AR04-258/00AR-04_AL-AR04-258_CONTROLLED_REPLAY_EXECUTOR.md) — повторная сборка AL-255, переоценка AL-256, повторная проверка AL-257 с отзывом и доверенным временем, аутентификация узла и изоляции; одноразовое потребление разрешения через AL-182 CAS до запуска; неоднозначный исход запрещает автоматический повтор.
- [EXP-134 — испытания AL-258](docs/experiments/134_AL258_CONTROLLED_REPLAY_EXECUTOR_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 13 preflight assertions в PHP harness, NOT RUN.
- **AL-AR04-259 — Independent Replay Execution Verifier:** [спецификация](docs/architecture/AL-AR04-259/00AR-04_AL-AR04-259_INDEPENDENT_REPLAY_EXECUTION_VERIFIER.md) — read-only независимая проверка цепочки AL-182, внешней контрольной точки, AL-257/AL-258, идентичности узла, изоляции и артефактов. Научное воспроизведение не подтверждает.
- [EXP-135 — испытания AL-259](docs/experiments/135_AL259_INDEPENDENT_REPLAY_EXECUTION_VERIFIER_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 16 preflight assertions, NOT RUN.
- **AL-AR04-260 — Independent Scientific Reproduction Comparator:** [спецификация](docs/architecture/AL-AR04-260/00AR-04_AL-AR04-260_INDEPENDENT_SCIENTIFIC_REPRODUCTION_COMPARATOR.md) — композиция AL-259 с существующим AL-186: замороженный ReplayPlan, артефакты, сравнения, неопределённость и критерии приемки. Не подтверждает истинность гипотезы.
- [EXP-136 — испытания AL-260](docs/experiments/136_AL260_INDEPENDENT_SCIENTIFIC_REPRODUCTION_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 20 preflight assertions, NOT RUN.
- **AL-AR04-261 — Independent Scientific Claim Assessment:** [спецификация](docs/architecture/AL-AR04-261/00AR-04_AL-AR04-261_INDEPENDENT_SCIENTIFIC_CLAIM_ASSESSMENT.md) — десять независимых измерений обоснованности утверждения; использует существующие AL-123/037/053/054/070/231/239, проверяет provenance, измерения, выборку, статистику, причинность и альтернативные объяснения.
- [EXP-137 — испытания AL-261](docs/experiments/137_AL261_INDEPENDENT_SCIENT_CLAIM_ASSESSMENT_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 31 preflight assertions, NOT RUN.
- **AL-AR04-262 — Scientific Assessment Adapter Registry:** [спецификация](docs/architecture/AL-AR04-262/00AR-04_AL-AR04-262_SCIENTIFIC_ASSESSMENT_ADAPTER_REGISTRY.md) — версионированный реестр адаптеров, явная привязка десяти измерений AL-261, fail-closed делегирование существующим алгоритмам.
- [EXP-138 — испытания AL-262](docs/experiments/138_AL262_SCIENTIFIC_ASSESSMENT_ADAPTER_REGISTRY_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 24 preflight assertions, NOT RUN.
- **AL-AR04-263 — AL-231 Competing Hypothesis Assessment Adapter:** [спецификация](docs/architecture/AL-AR04-263/00AR-04_AL-AR04-263_AL231_COMPETING_HYPOTHESIS_ASSESSMENT_ADAPTER.md) — подключает существующую матрицу конкурирующих гипотез к измерению AL-261 с точной привязкой evidence ID/version.
- [EXP-139 — испытания AL-263](docs/experiments/139_AL263_AL231_COMPETING_HYPOTHESIS_ADAPTER_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 19 assertions authored, NOT RUN.
- **AL-AR04-264 — Append-Only Matrix Memory and Pairwise Review Bridge:** [спецификация](docs/architecture/AL-AR04-264/00AR-04_AL-AR04-264_APPEND_ONLY_MATRIX_MEMORY_AND_PAIRWISE_REVIEW_BRIDGE.md) — сохраняет полный снимок AL-231 в существующей памяти и связывает попарные решения исследователей с существующим журналом.
- [EXP-140 — испытания AL-264](docs/experiments/140_AL264_APPEND_ONLY_MATRIX_MEMORY_AND_PAIRWISE_REVIEW_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 44 assertions authored, NOT RUN.
- **AL-AR04-265 — Disagreement Decomposition and AL-123 Research Intake:** [спецификация](docs/architecture/AL-AR04-265/00AR-04_AL-AR04-265_DISAGREEMENT_DECOMPOSITION_AND_AL123_RESEARCH_INTAKE.md) — разбирает расхождения кодировок и попарных экспертных оценок, сохраняя происхождение и формирует входной пакет для AL-123 без голосования и выбора эксперимента.
- [EXP-141 — испытания AL-265](docs/experiments/141_AL265_DISAGREEMENT_DECOMPOSITION_AND_AL123_RESEARCH_INTAKE_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 44 assertions authored, NOT RUN.
- **AL-AR04-266 — Pairwise Prediction Mapping:** [спецификация](docs/architecture/AL-AR04-266/00AR-04_AL-AR04-266_PAIRWISE_PREDICTION_MAPPING.md) — сопоставляет только явно типизированные прогнозы конкурирующих гипотез по переменной, исходу, условиям, единицам и временному окну; не извлекает численные прогнозы из текста и не выбирает эксперимент.
- [EXP-142 — испытания AL-266](docs/experiments/142_AL266_PAIRWISE_PREDICTION_MAPPING_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 31 assertions authored, NOT RUN.
- **AL-AR04-267 — Experiment Candidate Space:** [спецификация](docs/architecture/AL-AR04-267/00AR-04_AL-AR04-267_EXPERIMENT_CANDIDATE_SPACE.md) — компилирует явно описанные варианты наблюдений, измерений, симуляций, репликаций и вмешательств; сохраняет недоступные и неизвестные варианты, не выбирая эксперимент.
- [EXP-143 — испытания AL-267](docs/experiments/143_AL267_EXPERIMENT_CANDIDATE_SPACE_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 29 assertions authored, NOT RUN.
- **AL-AR04-268 — Conditional Discriminability Assessment:** [спецификация](docs/architecture/AL-AR04-268/00AR-04_AL-AR04-268_DISCRIMINABILITY_ASSESSMENT.md) — оценивает разделимость типизированных числовых прогнозов только при явно заданных условиях измерения, погрешности и разрешении прибора; неизвестные механизмы отбора и причинные ограничения блокируют вывод.
- [EXP-144 — испытания AL-268](docs/experiments/144_AL268_DISCRIMINABILITY_ASSESSMENT_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 33 assertions authored, NOT RUN.
- **AL-AR04-269 — Diagnostic Utility Profile:** [спецификация](docs/architecture/AL-AR04-269/00AR-04_AL-AR04-269_DIAGNOSTIC_UTILITY_PROFILE.md) — вычисляет взвешенную долю пар гипотез, различимых по AL-268, на основе явно заданной значимости пар; не подменяет её вероятностями или ожидаемым приростом информации.
- [EXP-145 — испытания AL-269](docs/experiments/145_AL269_DIAGNOSTIC_UTILITY_PROFILE_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 44 assertions authored, NOT RUN.
- **AL-AR04-270 — Model Adequacy Assessment:** [спецификация](docs/architecture/AL-AR04-270/00AR-04_AL-AR04-270_MODEL_ADEQUACY_ASSESSMENT.md) — проверяет совместимость наблюдений с версиями прогнозных моделей, выявляет пробелы покрытия при открытом мире и направляет диагностику в AL-041/AL-86/AL-122/AL-129.
- [EXP-146 — испытания AL-270](docs/experiments/146_AL270_MODEL_ADEQUACY_ASSESSMENT_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 54 assertions authored, NOT RUN.
- **AL-AR04-271 — Latent-Factor Research Intake:** [спецификация](docs/architecture/AL-AR04-271/00AR-04_AL-AR04-271_LATENT_FACTOR_RESEARCH_INTAKE.md) — проверяет происхождение AL-270, группирует необъяснённые наблюдения по точному контексту и передаёт их на AL-122-07/08 после аудита альтернатив и holdout; AL-164 отвечает за динамическую реконструкцию, AL-210 — за валидность измерительного конструкта.
- **AL-AR04-272 — Algorithm Ownership and Routing Integrity:** [спецификация](docs/architecture/00AR-04_AL-AR04-272_ALGORITHM_OWNERSHIP_AND_ROUTING_INTEGRITY.md) — проверка канонических владельцев, области компетенции, версий контрактов, жизненного цикла, исторических/отменённых ссылок, межслойной согласованности и графа маршрутов; 24 процедуры и 40 инвариантов; L1/S2, реализация и enforcement не заявлены.

## AL-AR04-320 — Непрерывное диалоговое мышление и непрерывность смысловых линий

- Спецификация: `docs/architecture/00AR-04_AL-AR04-320_CONTINUOUS_DIALOGIC_THINKING_AND_CONVERSATION_THREAD_CONTINUITY.md`.
- 40 алгоритмов AL320.01–AL320.40; 50 инвариантов INV320-01–INV320-50; 50 проектных сценариев T320-01–T320-50; 6 семейств проектных типов данных.
- Формализованы неизменяемые события, conversation/session identity, смысловые threads, открытые вопросы, обязательства, переключения/перебивания, resume points, межсессионное восстановление, контекстная компрессия, синхронизация с владельцами памяти, приватность и оценка непрерывности.
- EXP-231: `docs/experiments/231_AL320_CONTINUOUS_DIALOGIC_THINKING_VALIDATION_PLAN.md`; NOT_STARTED.
- Научные основания: dialogue state tracking survey; Beyond Goldfish Memory; LoCoMo; Beyond Prompts; LongMemEval; ECDG-DST; Clark & Brennan; incremental semantic update; PM-Bench. Ограничения переноса описаны.
- Статус L1: спецификация и план испытаний; реализация, выполнение тестов и независимая валидация не заявляются.

- **AL-AR04-274 — преобразование информации в живые ответы, доказательная привязка тезисов и проверка языкового дрейфа:** [спецификация](docs/architecture/00AR-04_AL-AR04-274_GROUNDED_LIVE_RESPONSE_CONSTRUCTION_CONVERSATIONAL_REALIZATION_CLAIM_LEVEL_VERIFICATION.md) — 32 алгоритма, 70 инвариантов; AnswerPlan, SupportGraph, ClaimVerificationSet, ResponseTrace, DiscoursePlan, CommonGroundLedger, ResponseSegment, RepairRecord и ChannelRealizationMap; L1, реализация и независимая валидация не заявляются.
- [EXP-230 — проверка построения обоснованных живых ответов](docs/experiments/230_AL274_GROUNDED_LIVE_RESPONSE_CONSTRUCTION_VALIDATION_PLAN.md) — 90 сценариев: контекст, происхождение, семантика, дискурсивная связность, общее основание, потоковая выдача, ремонт, межканальная согласованность, приватность и коррекция; NOT_STARTED.
- [EXP-148 — проверка AL-272](docs/experiments/148_AL272_ALGORITHM_OWNERSHIP_ROUTING_INTEGRITY_VALIDATION_PLAN.md) — 60 сценариев, NOT_STARTED; PHP и CI не запускались.
- **AL-AR04-272-25 — Canonical Competency Ownership Registry Projection:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-25_CANONICAL_COMPETENCY_OWNERSHIP_REGISTRY_PROJECTION.md) — read-only представление владения компетенциями поверх существующего AL-073 Skill Registry; не создаёт второй реестр и не меняет runtime authority.
- [EXP-149 — проверка AL-272-25](docs/experiments/149_AL272_25_CANONICAL_OWNERSHIP_REGISTRY_PROJECTION_VALIDATION_PLAN.md) — 36 сценариев, NOT_STARTED.
- **AL-AR04-272-26 — Competency Scope Decomposition and Operation Identity:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-26_COMPETENCY_SCOPE_DECOMPOSITION_AND_OPERATION_IDENTITY.md) — разделяет операцию, навык, процедуру, задачу и композицию; задаёт устойчивую идентичность операций, декомпозицию и границы владения.
- [EXP-150 — проверка AL-272-26](docs/experiments/150_AL272_26_COMPETENCY_SCOPE_AND_OPERATION_IDENTITY_VALIDATION_PLAN.md) — 56 сценариев, NOT_STARTED.
- **AL-AR04-272-27 — Competency Coverage and Capability Gap Detection:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-27_COMPETENCY_COVERAGE_AND_CAPABILITY_GAP_DETECTION.md) — многомерная проверка покрытия требований навыками и выявление пробелов реализации, тестирования, доказательств, применимости, полномочий и доступности runtime.
- [EXP-151 — проверка AL-272-27](docs/experiments/151_AL272_27_COMPETENCY_COVERAGE_AND_CAPABILITY_GAP_VALIDATION_PLAN.md) — 80 сценариев, NOT_STARTED.
- **AL-AR04-272-28 — Competency Acquisition Planning and Verified Learning Path:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-28_COMPETENCY_ACQUISITION_PLANNING_AND_VERIFIED_LEARNING_PATH.md) — построение проверяемого пути приобретения компетенций из пробелов AL-272-27; разделяет изучение источников, извлечение алгоритмов, формализацию, реализацию, испытания и подтверждение применимости.
- [EXP-152 — проверка AL-272-28](docs/experiments/152_AL272_28_COMPETENCY_ACQUISITION_AND_VERIFIED_LEARNING_VALIDATION_PLAN.md) — 80 сценариев, NOT_STARTED.
- **AL-AR04-272-29 — Knowledge-to-Algorithm Compilation and Semantic Preservation:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-29_KNOWLEDGE_TO_ALGORITHM_COMPILATION_AND_SEMANTIC_PRESERVATION.md) — преобразование source-grounded семантических данных в типизированный алгоритмический IR и candidate graph с проверкой сохранения смысла, происхождения, условий, исключений, неопределённости и структуры управления; использует SELFLEARN-SQL-001 и дополняет EXP-98, не создавая параллельное хранилище.
- [EXP-153 — проверка AL-272-29](docs/experiments/153_AL272_29_KNOWLEDGE_TO_ALGORITHM_COMPILATION_VALIDATION_PLAN.md) — 140 сценариев, NOT_STARTED.
- **AL-AR04-272-30 — Algorithm Verification, Counterexample Generation and Independent Reconstruction:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-30_ALGORITHM_VERIFICATION_COUNTEREXAMPLE_GENERATION_AND_INDEPENDENT_RECONSTRUCTION.md) — проверка свойств и контрактов, поиск и подтверждение контрпримеров, минимизация свидетелей, анализ ложных абстрактных трасс, аудит тестового стенда и независимое восстановление алгоритмов.
- [EXP-154 — проверка AL-272-30](docs/experiments/154_AL272_30_ALGORITHM_VERIFICATION_AND_COUNTEREXAMPLE_VALIDATION_PLAN.md) — 150 сценариев, NOT_STARTED.
- **AL-AR04-272-31 — Counterexample-Driven Algorithm Revision and Regression Memory:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-31_COUNTEREXAMPLE_DRIVEN_REVISION_AND_REGRESSION_MEMORY.md) — управляемая диагностика причин, генерация кандидатов исправления, проверка сохранения контрактов и семантики, регрессионная память, контроль переобучения и запрос на утверждение новой версии.
- [EXP-155 — проверка AL-272-31](docs/experiments/155_AL272_31_COUNTEREXAMPLE_DRIVEN_REVISION_VALIDATION_PLAN.md) — 136 сценариев, NOT_STARTED.
- [EXP-147 — испытания AL-271](docs/experiments/147_AL271_LATENT_FACTOR_RESEARCH_INTAKE_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 54 assertions authored, NOT RUN.
- **AL-AR04-272 — Typed Latent-Candidate and Model-Comparison Preflight:** [спецификация](docs/architecture/AL-AR04-272/00AR-04_AL-AR04-272_LATENT_CANDIDATE_COMPARISON_PREFLIGHT.md) — проверяет воспроизводимые остатки, типизированные кандидаты, фальсифицируемые следствия и сопоставимость baseline/latent-моделей; не вычисляет статистические оценки и не ранжирует модели.
- [EXP-148 — испытания AL-272](docs/experiments/148_AL272_LATENT_CANDIDATE_COMPARISON_PREFLIGHT_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 81 assertions authored, NOT RUN.
- **AL-AR04-272 — Evidence-Linked Latent Common-Cause Candidate Registry:** [спецификация](docs/architecture/AL-AR04-272/00AR-04_AL-AR04-272_LATENT_COMMON_CAUSE_CANDIDATE_REGISTRY.md) — реализует узкую часть AL-122-07: компилирует внешние предметные предложения в проверяемый реестр кандидатов с происхождением, путями влияния, временными ограничениями и фальсифицируемыми следствиями; не ранжирует и не сравнивает модели.
- [EXP-148 — испытания AL-272](docs/experiments/148_AL272_LATENT_COMMON_CAUSE_CANDIDATE_REGISTRY_VALIDATION_PLAN.md) — 40 сценариев, NOT_STARTED; 50 assertions authored, NOT RUN.
- **SQL Semantic Knowledge Learning:** [контракт](docs/architecture/08_SQL_SEMANTIC_KNOWLEDGE_LEARNING_AND_WORLD_MODEL.md) — проектируемые SQL-сущности для Learning Episodes, claims, entities, mentions, concepts, relations, evidence, hypotheses, algorithm candidates и world-model revisions; миграция 007 требует предварительной сверки с текущими migrations 001–006.
- **EXP-98:** [план проверки автономного самообучения](docs/experiments/98_AUTONOMOUS_SELF_LEARNING_VALIDATION_PLAN.md) — 100 ручных сценариев; все NOT_STARTED; GitHub Actions не запускать.


## Единый мозг: перенос возможностей

С разрешения владельца перенесён полный локальный снимок `Rita` в `AGI_php/knowledge/source_snapshot/source/` (5 831 файл; `kb`, `lex`, `brain`, `contracts`, `docs`, `ai-engineer`, `machine`, `kb-code`, `learn`, `tests`, `tools` и др.) и манифест `FULL_TRANSFER_MANIFEST.json` с SHA-256 и Git blob SHA-1 для каждого файла. Исходные байты снимка не изменяются; они остаются справочным архивом происхождения, а не исполняемыми миграциями.

Новая версия integrated runtime не делит возможности по исходным проектам:

- **Отделы мозга:** [`AGI_php/src/Brain/`](AGI_php/src/Brain/README.md) — Brainstem, Thalamus, FrontalLobe, ParietalLobe, TemporalLobe, OccipitalLobe, Hippocampus, Cerebellum, LimbicSystem. Карта отделов и спецификаций: [docs/brain/README.md](docs/brain/README.md).
- **Единый runtime:** `AGI_php/src/Brain/Brainstem/` — `UnifiedMindRuntime`, `UnifiedWorkingState`, `InternalProcedure`, `InternalInvocation`, `InternalResult`, `UnifiedCanonical`.
- **Реестр процедур:** `AGI_php/src/Brain/Thalamus/` — `ProcedureRegistry`, `CallbackProcedure`, `InternalProcedureCatalog` (91 встроенная процедура).
- **Внутренние возможности по отделам:** `FrontalLobe` (вопросы по пробелам, разбор задачи в план, бюджет глубины, цепь механизма, контрфактическое удаление части, готовность прототипа, свёртка и мутация прототипов, эпистемическая калибровка, полномочия и пересмотр решений, слабые места, метарассмотр гипотезы, творческий трансформ, внутренний совет, разрешение тупиков, ранжирование догадки, цепочки алгоритмов, сопоставление назначений по ролям, динамические сцены, абдукция, линии размышления, свободный контур гипотез, контрфактические опыты, самомодель и глобальное рабочее пространство), `ParietalLobe` (графы отношений, зависимости схем, декомпозиция понятия, выравнивание и связывание слотов, структурная аналогия), `TemporalLobe` (семантика, время, SQL-грамматика, сверка утверждений и совместность, вывод знаний и сопоставление с законами, рассуждение по снимку, разрешение неоднозначности упоминаний и символический диалог), `OccipitalLobe` (распознавание силуэта, интерпретация сцены и ядро форм), `Hippocampus` (единая память, архив источников, кандидаты, обучение, полки памяти, политика согласия и самопроверка учителя T1–T10), `Cerebellum` (пассивный SQL-скан, фабрики кандидатов, калибровка надёжности по опыту, точные дроби, сравнение отчётов проверки, проверка контрактов данных, безопасное вычисление формул, планирование опытов, извлечение величин, библиотека инженерных методов, детерминирование формул, инженерные решатели механики: сечения, пружина, подшипник, температурные напряжения, устойчивость, усталость, частота балки, сварной шов, шпонка, виброизоляция, болтовое соединение, зубчатая передача, контакт Герца, профили, концентраторы, балка на основании, плотная матрица, чувствительность, размерные цепи с подбором посадок, размерный анализ выражений, формальная математика: точные рациональные дроби и многочлены, символическая алгебра, логика высказываний, точная линейная алгебра, проверка утверждений с исходами proved/refuted/open, и алгебраические формулы: дерево, запись, пошаговое выражение неизвестного, MathML и многочлены степени ≤ 2), `LimbicSystem` (ценностные правила и мотивы). В исполняемом коде IThink нет проектных упоминаний; происхождение хранится в данных манифеста, источников и evidence.
- **Единая память:** все кандидаты, checkpoint и эпизоды работают в одном namespace `unified_memory` SQL Memory Core; автоматическое повышение знаний и внешние действия запрещены.
- **Спецификации по отделам:** [brain/Brainstem](docs/brain/Brainstem/README.md), [brain/Thalamus](docs/brain/Thalamus/README.md), [brain/FrontalLobe](docs/brain/FrontalLobe/README.md), [brain/ParietalLobe](docs/brain/ParietalLobe/README.md), [brain/TemporalLobe](docs/brain/TemporalLobe/README.md), [brain/OccipitalLobe](docs/brain/OccipitalLobe/README.md), [brain/Hippocampus](docs/brain/Hippocampus/README.md), [brain/Cerebellum](docs/brain/Cerebellum/README.md), [brain/LimbicSystem](docs/brain/LimbicSystem/README.md).
- **Локальные проверки:** `php AGI_php/tests/unified_mind_runtime.php` (PASS), `php AGI_php/tests/extended_brain_capabilities.php` (PASS), все 41 capability/unified и вспомогательный тест PASS, `php AGI_php/tests/run.php` — 402 passed, 0 failed, `php AGI_php/bin/source-snapshot-inventory.php --verify=AGI_php/knowledge/source_snapshot/FULL_TRANSFER_MANIFEST.json` — `MANIFEST_VERIFIED`. Все ссылки в документации относительные. Отчёты: [EXP-110](docs/brain/Hippocampus/EXP-110_RITA_KB_FULL_TRANSFER_PIPELINE.md), [EXP-111](docs/brain/Brainstem/EXP-111_UNIFIED_MIND_CAPABILITY_RUNTIME_VALIDATION.md), [EXP-112](docs/brain/FrontalLobe/EXP-112_STRUCTURAL_AND_PROTOTYPE_VALIDATION.md), [EXP-113](docs/brain/FrontalLobe/EXP-113_CALIBRATION_AND_DECISION_VALIDATION.md), [EXP-114](docs/brain/FrontalLobe/EXP-114_ANALOGY_WEAKNESS_META_BIND_VALIDATION.md), [EXP-115](docs/brain/FrontalLobe/EXP-115_PLANNING_MOTIVE_CONSISTENCY_REVISION_VALIDATION.md), [EXP-116](docs/brain/FrontalLobe/EXP-116_PERCEPTION_FRACTION_TRANSFORM_VALIDATION.md), [EXP-117](docs/brain/FrontalLobe/EXP-117_COUNCIL_QUALITY_IMPASSE_INTUITION_VALIDATION.md), [EXP-118](docs/brain/FrontalLobe/EXP-118_CONTRACT_CONSENT_SHAPECORE_CHAIN_VALIDATION.md), [EXP-119](docs/brain/FrontalLobe/EXP-119_EXPRESSION_PURPOSE_INFERENCE_DYNAMICS_VALIDATION.md), [EXP-120](docs/brain/FrontalLobe/EXP-120_ABDUCTION_REFLECTION_TEACHER_HYPOTHESIS_VALIDATION.md), [EXP-121](docs/brain/FrontalLobe/EXP-121_COUNTERFACTUAL_SELFMODEL_WORKSPACE_DESIGN_VALIDATION.md), [EXP-122](docs/brain/TemporalLobe/EXP-122_SNAPSHOT_REASONING_AMBIGUITY_DIALOGUE_VALIDATION.md), [EXP-123](docs/brain/Cerebellum/EXP-123_QUANTITY_METHOD_DETERMINIZE_VALIDATION.md), [EXP-124](docs/brain/Cerebellum/EXP-124_ENGINEERING_SOLVERS_VALIDATION.md), [EXP-125](docs/brain/Cerebellum/EXP-125_ENGINEERING_CORE_VALIDATION.md), [EXP-126](docs/brain/Cerebellum/EXP-126_TOLERANCE_CHAIN_VALIDATION.md), [EXP-127](docs/brain/Cerebellum/EXP-127_DIMENSIONS_VALIDATION.md), [EXP-128](docs/brain/Cerebellum/EXP-128_FORMAL_MATH_VALIDATION.md), [EXP-129](docs/brain/Cerebellum/EXP-129_FORMULA_ALGEBRA_VALIDATION.md). GitHub Actions не запускались.

Быстрый запуск единого цикла:

```bash
php AGI_php/bin/unified-cycle.php
php AGI_php/bin/unified-cycle.php --json
```

- **Rita graph rings:** [реализация](AGI_php/src/Integration/MirWeb/KnowledgeGraphRingTraversal.php) переносит детерминированный поиск по кольцам, nearest-path и analogy candidates; [тест](AGI_php/tests/mir_web_graph_ring_traversal.php), [EXP-109](docs/experiments/109_MIR_WEB_GRAPH_RING_TRAVERSAL.md), NOT_STARTED.


## Вычислительная среда и независимое воспроизведение

- [AL-186](docs/human-thought-algorithms/186_COMPUTATIONAL_ENVIRONMENT_CAPTURE_AND_INDEPENDENT_REPRODUCTION.md) — фиксация вычислительной среды, provenance workflow, отдельные записи первоначального и повторного запуска, оценка независимости и сравнение результатов с учётом неопределённости.
- [Research 14](docs/sources/14_COMPUTATIONAL_ENVIRONMENT_PROVENANCE_AND_REPRODUCIBILITY.md) — научные и технические основания.
- [EXP-118](docs/experiments/118_AL186_ENVIRONMENT_AND_REPRODUCIBILITY_VALIDATION_PLAN.md) — 1 974 сценария ручной валидации, включая AL-186.11–AL-186.54; все NOT_STARTED;

AL-186: спецификация L1 и начальный PHP-срез (EnvironmentManifestBuilder, EnvironmentManifestValidator, WorkflowDefinitionValidator, ExecutionRecordValidator, ReplayPlanValidator, EnvironmentIndependenceAssessor, ReproductionComparator, ReproducibilityEvidenceVerifier, ReproducibilityReportBuilder, AcceptanceCriteriaEvaluator) опубликованы; девять harness содержат 302 написанных assertions, но не запускались. Acceptance criteria теперь извлекаются из digest-проверенных output artifacts; ReplayPlan schema 1.1.0 требует sealed measurement bindings. Тесты не запускались, независимое воспроизведение не заявляется. GitHub Actions/CI не запускать без отдельного разрешения владельца.


## Индукция обобщённых схем и композиционный синтез алгоритмов

- [AL-AR04-272-33 — Generalized Algorithm Schema Induction and Compositional Synthesis](docs/architecture/00AR-04_AL-AR04-272-33_GENERALIZED_ALGORITHM_SCHEMA_INDUCTION_AND_COMPOSITIONAL_SYNTHESIS.md) — вывод типизированных схем из проверенных экземпляров, заполнение параметризованных слотов, композиция компонентов по контрактам, сквозная верификация и контроль переобучения.
- [EXP-157 — проверка индукции схем и композиционного синтеза](docs/experiments/157_AL272_33_SCHEMA_INDUCTION_AND_COMPOSITIONAL_SYNTHESIS_VALIDATION_PLAN.md) — 150 сценариев, NOT_STARTED.


## Рекурсивная декомпозиция задач и целевое планирование

- [AL-AR04-272-34 — Recursive Problem Decomposition, Hierarchical Planning and Goal-Directed Reasoning](docs/architecture/00AR-04_AL-AR04-272-34_RECURSIVE_PROBLEM_DECOMPOSITION_HIERARCHICAL_PLANNING_AND_GOAL_DIRECTED_REASONING.md) — формализация целей, рекурсивное разложение задач, AND/OR-сети, частичный порядок, проверка зависимостей, обнаружение пробелов компетенций и выборочная перестройка планов.
- [EXP-158 — проверка рекурсивной декомпозиции и целевого планирования](docs/experiments/158_AL272_34_RECURSIVE_DECOMPOSITION_AND_GOAL_PLANNING_VALIDATION_PLAN.md) — 156 сценариев, NOT_STARTED.


## Метарассуждение и распределение вычислительных ресурсов

- [AL-AR04-272-35 — Metareasoning, Cognitive Control and Computational Resource Allocation](docs/architecture/00AR-04_AL-AR04-272-35_METAREASONING_COGNITIVE_CONTROL_AND_COMPUTATIONAL_RESOURCE_ALLOCATION.md) — оценка ценности вычислений, распределение CPU/RAM/GPU/времени/токенов, управление anytime-алгоритмами, остановка, продолжение и переключение методов.
- [EXP-159 — проверка метарассуждения и распределения ресурсов](docs/experiments/159_AL272_35_METAREASONING_AND_RESOURCE_ALLOCATION_VALIDATION_PLAN.md) — 160 сценариев, NOT_STARTED.


## Управление вниманием и динамическая рабочая память

- [AL-AR04-272-36 — Attention Allocation, Salience Detection and Dynamic Working Memory Management](docs/architecture/00AR-04_AL-AR04-272-36_ATTENTION_ALLOCATION_SALIENCE_DETECTION_AND_DYNAMIC_WORKING_MEMORY.md) — раздельная оценка целевой релевантности, стимульной заметности и истории отбора; управление рабочим набором, фокусом, прерываниями и возвращением к задачам.
- [EXP-160 — проверка внимания и рабочей памяти](docs/experiments/160_AL272_36_ATTENTION_AND_WORKING_MEMORY_VALIDATION_PLAN.md) — 146 сценариев, NOT_STARTED.


## Прогнозирование состояния мира и обучение на ошибках предсказания

- [AL-AR04-272-37 — Predictive Processing, World-State Prediction and Prediction Error Learning](docs/architecture/00AR-04_AL-AR04-272-37_PREDICTIVE_PROCESSING_WORLD_STATE_PREDICTION_AND_PREDICTION_ERROR_LEARNING.md) — версионируемые прогнозы по объектам, отношениям и процессам; сопоставление наблюдений; диагностика расхождений; калибровка и управляемые предложения по обновлению модели мира.
- [EXP-161 — проверка прогнозирования состояния мира и обучения на ошибках](docs/experiments/161_AL272_37_WORLD_STATE_PREDICTION_AND_ERROR_LEARNING_VALIDATION_PLAN.md) — 176 сценариев, NOT_STARTED.


## Причинное рассуждение, анализ вмешательств и открытие механизмов

- [AL-AR04-272-38 — Causal Reasoning, Intervention Analysis and Mechanism Discovery](docs/architecture/00AR-04_AL-AR04-272-38_CAUSAL_REASONING_INTERVENTION_ANALYSIS_AND_MECHANISM_DISCOVERY.md) — структурные причинные модели, различение ассоциаций и причинности, анализ смешения и посредничества, идентифицируемость, контрфактические запросы, проверка механизмов и безопасное проектирование экспериментов.
- [EXP-162 — проверка причинного рассуждения и анализа вмешательств](docs/experiments/162_AL272_38_CAUSAL_REASONING_AND_INTERVENTION_VALIDATION_PLAN.md) — 168 сценариев, NOT_STARTED.


## Научный метод и проектирование экспериментов

- [AL-AR04-272-39 — Scientific Method, Experimental Design and Governed Hypothesis Testing](docs/architecture/00AR-04_AL-AR04-272-39_SCIENTIFIC_METHOD_EXPERIMENTAL_DESIGN_AND_GOVERNED_HYPOTHESIS_TESTING.md) — цикл научного исследования от пробела знаний и конкурирующих гипотез до фальсифицируемых предсказаний, проектирования, пререгистрации, анализа, репликации и управляемого предложения обновления знаний.
- [EXP-163 — проверка научного метода и проектирования экспериментов](docs/experiments/163_AL272_39_SCIENTIFIC_METHOD_AND_EXPERIMENTAL_DESIGN_VALIDATION_PLAN.md) — 180 сценариев, NOT_STARTED.


## Научный синтез знаний и метаанализ

- [AL-AR04-272-40 — Scientific Knowledge Synthesis, Meta-Analysis and Evidence Integration](docs/architecture/00AR-04_AL-AR04-272-40_SCIENTIFIC_KNOWLEDGE_SYNTHESIS_META_ANALYSIS_AND_EVIDENCE_INTEGRATION.md) — систематический поиск и сопоставление исследований, разрешение идентичности публикаций/исследований/когорт, проверка зависимости выборок, сравнимости конструктов и оценка риска смещения, неоднородности и достоверности совокупности свидетельств.
- [EXP-164 — проверка синтеза свидетельств и метаанализа](docs/experiments/164_AL272_40_EVIDENCE_SYNTHESIS_AND_META_ANALYSIS_VALIDATION_PLAN.md) — 170 сценариев, NOT_STARTED.
- **AL-AR04-272-67 — Evidence-Grounded Explanatory Integration and Derived Insight Governance:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-67_EVIDENCE_GROUNDED_EXPLANATORY_INTEGRATION_AND_DERIVED_INSIGHT_GOVERNANCE.md) — координирует существующие компетенции AL-272-40/63/64, AL-224, AL-239, причинный и формальный анализ; формирует проверяемые Derived Insight Dossiers с типизированными цепочками вывода, альтернативами, остаточными явлениями, границами применимости, предсказаниями и контролируемой передачей на проверку без параллельного синтеза и автоматического продвижения знаний.
- **AL-AR04-272-68 — Derived Insight Persistence Adapter and First Vertical Slice:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-68_DERIVED_INSIGHT_PERSISTENCE_ADAPTER_AND_FIRST_VERTICAL_SLICE.md) — аудит существующих SQL Memory Core и HistoricalKnowledgeRepository; определяет атомарное сохранение версионируемого Derived Insight Dossier и его exact input-reference projections без новой миграции, отдельного хранилища или автоматического продвижения. Первый примитив `MemoryRepository::storeRecordWithRelations()` и отдельный тестовый сценарий добавлены в `AGI_php/src/Memory/MemoryRepository.php` и `AGI_php/tests/al272_68_atomic_did_persistence.php`; выполнение ещё не подтверждено. AL-272-68 now requires a pre-provisioned namespace and expected-version compare-and-swap for revisions; it distinguishes concurrent conflicts, ambiguous commits and post-commit read-back failures. The architecture records 94 invariants and EXP-192 now defines 73 scenarios. Focused test source contains 28 assertions (NOT RUN).
- [EXP-192 — проверка сохранения Derived Insight Dossier и первого сквозного контура](docs/experiments/192_AL272_68_DERIVED_INSIGHT_PERSISTENCE_AND_VERTICAL_SLICE_VALIDATION_PLAN.md) — 73 индивидуальных сценария; NOT_STARTED.
- [EXP-191 — проверка интеграции объяснений и производных научных выводов](docs/experiments/191_AL272_67_EXPLANATORY_INTEGRATION_AND_DERIVED_INSIGHT_VALIDATION_PLAN.md) — 64 индивидуальных сценария в восьми группах; NOT_STARTED.
- **AL-AR04-272-69 — Derived Insight Dossier Validation:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-69_DERIVED_INSIGHT_DOSSIER_VALIDATION.md) — детерминированная проверка схемы DID, точных ObjectRef, происхождения и эпистемических типов узлов, целостности рёбер, шагов вывода, циклов зависимостей, полноты обязательств и ресурсных бюджетов; не подтверждает истинность и не продвигает знания. Реализация `DerivedInsightDossierValidator` и тестовый источник с 67 утверждениями добавлены; выполнение и PHP lint не подтверждены.
- [EXP-193 — проверка валидатора Derived Insight Dossier](docs/experiments/193_AL272_69_DERIVED_INSIGHT_DOSSIER_VALIDATOR_VALIDATION_PLAN.md) — 75 сценариев в девяти группах; NOT_STARTED.
- **AL-AR04-272-70 — Derived Insight Dossier Assembly Service:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-70_DERIVED_INSIGHT_DOSSIER_ASSEMBLY_SERVICE.md) — координация AL-272-69 и AL-272-68, точная привязка входных ObjectRef к единственным узлам, owner partition, детерминированные relation ID, preflight ревизий и запрет revision drift. Реализация и тестовый источник с 53 утверждениями добавлены; выполнение не подтверждено.
- [EXP-194 — проверка сборщика Derived Insight Dossier](docs/experiments/194_AL272_70_DERIVED_INSIGHT_DOSSIER_ASSEMBLY_VALIDATION_PLAN.md) — 77 индивидуальных сценариев в восьми группах; NOT_STARTED.
- **AL-AR04-272-71 — Owner Adapter Contracts:** [архитектура](docs/architecture/00AR-04_AL-AR04-272-71_OWNER_ADAPTER_CONTRACTS_AND_EXACT_OBJECT_RESOLUTION.md) — единый read-only контракт точного разрешения ObjectRef, реестр владельцев и адаптер Memory Core; [EXP-195](docs/experiments/195_AL272_71_OWNER_ADAPTER_CONTRACTS_VALIDATION_PLAN.md) — 90 сценариев. Код адаптеров и тестовый источник добавлены; исполнение NOT_RUN.
- **AL-AR04-272-72 — Multi-owner Resolution Batch:** [архитектура](docs/architecture/00AR-04_AL-AR04-272-72_MULTI_OWNER_RESOLUTION_BATCH.md) — детерминированная пакетная маршрутизация точных ObjectRef, дедупликация, required/optional полнота, контроль ожидаемых хешей и снимок с явным отказом от гарантии атомарной межсистемной согласованности; [EXP-196](docs/experiments/196_AL272_72_MULTI_OWNER_RESOLUTION_BATCH_VALIDATION_PLAN.md) — 114 сценариев. Реализация и тестовый источник добавлены; 43 утверждения, NOT_RUN.
- **AL-AR04-272-73 — Evidence Snapshot Verification and DID Input Binding:** [архитектура](docs/architecture/00AR-04_AL-AR04-272-73_EVIDENCE_SNAPSHOT_VERIFICATION_AND_DID_INPUT_BINDING.md) — независимая проверка SHA-256 снимка AL-272-72, точное сопоставление ObjectRef/хешей/результатов владельцев и взаимно-однозначная привязка входов DID к узлам графа; [EXP-197](docs/experiments/197_AL272_73_EVIDENCE_SNAPSHOT_INTEGRATION_VALIDATION_PLAN.md) — 146 сценариев. Реализация и тестовый источник добавлены; 50 утверждений, NOT_RUN.
- **AL-AR04-272-74 — Cross-owner DID Persistence and Provenance Manifest:** [архитектура](docs/architecture/00AR-04_AL-AR04-272-74_CROSS_OWNER_DID_PERSISTENCE_AND_PROVENANCE_MANIFEST.md) — атомарное сохранение DID, межсистемного манифеста точных ObjectRef, локальных проекций и аудита в существующем Memory Core без копирования внешних payload; [EXP-198](docs/experiments/198_AL272_74_CROSS_OWNER_DID_PERSISTENCE_VALIDATION_PLAN.md) — 120 сценариев. Реализованы [атомарный репозиторный путь](AGI_php/src/Memory/MemoryRepository.php), [сервис](AGI_php/src/Analysis/CrossOwnerDossierPersistenceService.php) и [тестовый источник](AGI_php/tests/al272_74_cross_owner_did_persistence.php): 67 утверждений, NOT_RUN; EXP-198 — 120 сценариев.
- **AL-AR04-272-75 — Source Provenance Revalidation and Change Assessment:** [архитектура](docs/architecture/00AR-04_AL-AR04-272-75_SOURCE_PROVENANCE_REVALIDATION_AND_CHANGE_ASSESSMENT.md) — повторное разрешение точных ObjectRef, независимый пересчёт хешей, обнаружение superseded/revoked/access-revoked состояний и создание неизменяемой оценки в существующем Memory Core; [EXP-199](docs/experiments/199_AL272_75_SOURCE_PROVENANCE_REVALIDATION_VALIDATION_PLAN.md) — 145 сценариев. Реализация: [сервис](AGI_php/src/Analysis/ProvenanceRevalidationService.php), [метаданные Memory Core адаптера](AGI_php/src/Ownership/MemoryCoreOwnerObjectAdapter.php), [тестовый источник](AGI_php/tests/al272_75_source_provenance_revalidation.php): 44 утверждения, NOT_RUN.


## Построение графа знаний и семантическая интеграция

- [AL-AR04-272-41 — Knowledge Graph Construction, Semantic Integration and Scientific Concept Discovery](docs/architecture/00AR-04_AL-AR04-272-41_KNOWLEDGE_GRAPH_CONSTRUCTION_SEMANTIC_INTEGRATION_AND_SCIENTIFIC_CONCEPT_DISCOVERY.md) — извлечение и разрешение сущностей и понятий, контекстные и n-арные отношения, процессы и состояния, единицы измерения, временная семантика, происхождение, неопределённость, противоречия, онтологическое выравнивание и обнаружение новых научных структур.
- [EXP-165 — проверка графа знаний и семантической интеграции](docs/experiments/165_AL272_41_KNOWLEDGE_GRAPH_AND_SEMANTIC_INTEGRATION_VALIDATION_PLAN.md) — 160 сценариев, NOT_STARTED.


## Формальное рассуждение и проверка согласованности знаний

- [AL-AR04-272-42 — Scientific Knowledge Reasoning, Rule-Based Inference and Formal Consistency Checking](docs/architecture/00AR-04_AL-AR04-272-42_SCIENTIFIC_KNOWLEDGE_REASONING_RULE_BASED_INFERENCE_AND_FORMAL_CONSISTENCY_CHECKING.md) — типизированные правила, явные семантические профили, прямой и обратный вывод, доказательные цепочки, распространение происхождения, локализация противоречий, контрпримеры и ограничение вычислительных ресурсов.
- [EXP-166 — проверка рассуждений и формальной согласованности](docs/experiments/166_AL272_42_KNOWLEDGE_REASONING_AND_FORMAL_CONSISTENCY_VALIDATION_PLAN.md) — 135 сценариев, NOT_STARTED.


## Научное выдвижение гипотез и абдуктивное рассуждение

- [AL-AR04-272-43 — Scientific Hypothesis Generation, Abductive Reasoning and Alternative Explanation Discovery](docs/architecture/00AR-04_AL-AR04-272-43_SCIENTIFIC_HYPOTHESIS_GENERATION_ABDUCTIVE_REASONING_AND_ALTERNATIVE_EXPLANATION_DISCOVERY.md) — обнаружение пробелов в объяснении, генерация альтернативных механизмов, формализация допущений, вывод проверяемых предсказаний, сравнение конкурирующих гипотез и поиск различающих свидетельств.
- [EXP-167 — проверка абдуктивного рассуждения и поиска гипотез](docs/experiments/167_AL272_43_ABDUCTIVE_REASONING_AND_HYPOTHESIS_DISCOVERY_VALIDATION_PLAN.md) — 140 сценариев, NOT_STARTED.


## Научное моделирование, симуляция и рассуждение на основе механизмов

- [AL-AR04-272-44 — Scientific Model Construction, Simulation and Mechanism-Based Reasoning](docs/architecture/00AR-04_AL-AR04-272-44_SCIENTIFIC_MODEL_CONSTRUCTION_SIMULATION_AND_MECHANISM_BASED_REASONING.md) — формализация механизмов, переменных, параметров, уравнений, начальных/граничных условий, моделирование, проверка численных решений, независимая валидация, анализ неопределённости и сравнение конкурирующих моделей.
- [EXP-168 — проверка построения моделей и симуляции](docs/experiments/168_AL272_44_MODEL_CONSTRUCTION_SIMULATION_AND_MECHANISM_VALIDATION_PLAN.md) — 142 сценария, NOT_STARTED.


## Обучение научных моделей и адаптивное уточнение

- [AL-AR04-272-45 — Scientific Model Learning, Parameter Estimation and Adaptive Model Refinement](docs/architecture/00AR-04_AL-AR04-272-45_SCIENTIFIC_MODEL_LEARNING_PARAMETER_ESTIMATION_AND_ADAPTIVE_MODEL_REFINEMENT.md) — идентифицируемость параметров и состояний, оценивание, диагностика остатков, обнаружение структурной неполноты, генерация альтернативных моделей, адаптивный выбор измерений, контролируемое последовательное обучение и проверка пересмотренных моделей.
- [EXP-169 — проверка обучения моделей и адаптивного уточнения](docs/experiments/169_AL272_45_MODEL_LEARNING_AND_ADAPTIVE_REFINEMENT_VALIDATION_PLAN.md) — 166 сценариев, NOT_STARTED.


## Научное открытие уравнений и символьная регрессия

- [AL-AR04-272-46 — Scientific Model Discovery, Symbolic Regression and Equation Structure Induction](docs/architecture/00AR-04_AL-AR04-272-46_SCIENTIFIC_MODEL_DISCOVERY_SYMBOLIC_REGRESSION_AND_EQUATION_STRUCTURE_INDUCTION.md) — поиск математической структуры уравнений, типизированные символьные выражения, размерностный анализ, sparse regression, symbolic regression, обнаружение ODE/PDE, симметрий и инвариантов, проверка эквивалентности, неопределённости и применимости.
- [EXP-170 — проверка символьной регрессии и открытия уравнений](docs/experiments/170_AL272_46_SYMBOLIC_REGRESSION_AND_EQUATION_DISCOVERY_VALIDATION_PLAN.md) — 180 сценариев, NOT_STARTED.


## Многомасштабное моделирование и композиция связанных систем

- [AL-AR04-272-47 — Multiscale Scientific Modeling, Coupled Equations and Hierarchical System Composition](docs/architecture/00AR-04_AL-AR04-272-47_MULTISCALE_SCIENTIFIC_MODELING_COUPLED_EQUATIONS_AND_HIERARCHICAL_SYSTEM_COMPOSITION.md) — композиция иерархических моделей, типизированные порты, графы связей, обратные связи, алгебраические циклы, согласованная инициализация, временные и пространственные масштабы, co-simulation, сохранение балансов, распространение неопределённости и анализ возникающего поведения.
- [EXP-171 — проверка многомасштабной композиции и связанных моделей](docs/experiments/171_AL272_47_MULTISCALE_MODEL_COMPOSITION_AND_COUPLING_VALIDATION_PLAN.md) — 255 сценариев, NOT_STARTED.


## Динамика систем, обратные связи и анализ устойчивости

- [AL-AR04-272-48 — System Dynamics, Feedback Control, Stability Analysis and Self-Regulating Systems](docs/architecture/00AR-04_AL-AR04-272-48_SYSTEM_DYNAMICS_FEEDBACK_CONTROL_STABILITY_ANALYSIS_AND_SELF_REGULATING_SYSTEMS.md) — динамические системы, обратные связи, накопления и задержки, равновесия, устойчивость Ляпунова, линеаризация, робастность, задержанные/гибридные системы, бифуркации, саморегуляция и анализ предложений регуляторов.
- [EXP-172 — проверка динамики, устойчивости и обратных связей](docs/experiments/172_AL272_48_SYSTEM_DYNAMICS_STABILITY_AND_FEEDBACK_VALIDATION_PLAN.md) — 275 сценариев, NOT_STARTED.


## Теория информации и оптимальное получение знаний

- [AL-AR04-272-49 — Information Theory, Entropy, Information Gain and Optimal Information Acquisition](docs/architecture/00AR-04_AL-AR04-272-49_INFORMATION_THEORY_ENTROPY_INFORMATION_GAIN_AND_OPTIMAL_INFORMATION_ACQUISITION.md) — энтропия, условная энтропия, KL-дивергенция, взаимная информация, ожидаемый прирост информации, ценность информации для решений, активное получение данных, избыточность источников, последовательный выбор исследований и критерии остановки.
- [EXP-173 — проверка прироста информации и приобретения знаний](docs/experiments/173_AL272_49_INFORMATION_GAIN_AND_INFORMATION_ACQUISITION_VALIDATION_PLAN.md) — 250 сценариев, NOT_STARTED.


## Системы памяти и консолидация знаний

- [AL-AR04-272-50 — Memory Systems: Episodic, Semantic, Procedural Memory and Governed Consolidation](docs/architecture/00AR-04_AL-AR04-272-50_MEMORY_SYSTEMS_EPISODIC_SEMANTIC_PROCEDURAL_MEMORY_AND_CONSOLIDATION.md) — эпизодические следы, семантические утверждения, процедурные записи, рабочий контекст, история действий системы, реконструкция воспоминаний, консолидация, извлечение, временная валидность и управляемое забывание.
- [EXP-174 — проверка систем памяти и консолидации](docs/experiments/174_AL272_50_MEMORY_SYSTEMS_AND_CONSOLIDATION_VALIDATION_PLAN.md) — 250 сценариев, NOT_STARTED.


## Пространственная память и когнитивные карты

- [AL-AR04-272-51 — Spatial Memory, Cognitive Maps, Topological Reasoning and Spatial World Models](docs/architecture/00AR-04_AL-AR04-272-51_SPATIAL_MEMORY_COGNITIVE_MAPS_TOPOLOGICAL_REASONING_AND_SPATIAL_WORLD_MODELS.md) — топологические, метрические, геометрические, семантические и динамические карты; системы координат и преобразования; локализация, регистрация, навигация, пространственное воображение и временные изменения.
- [EXP-175 — проверка пространственной памяти и когнитивных карт](docs/experiments/175_AL272_51_SPATIAL_MEMORY_AND_COGNITIVE_MAP_VALIDATION_PLAN.md) — 200 сценариев, NOT_STARTED.


## Сенсомоторная интеграция и взаимодействие с окружающим миром

- [AL-AR04-272-52 — Embodied Cognition, Sensorimotor Integration, Perception–Action Loops and Grounded World Interaction](docs/architecture/00AR-04_AL-AR04-272-52_EMBODIED_COGNITION_SENSORIMOTOR_INTEGRATION_PERCEPTION_ACTION_LOOPS_AND_GROUNDED_WORLD_INTERACTION.md) — мультимодальное восприятие, синхронизация датчиков, оценка состояния, модели последствий действий, авторизация, исполнение, проверка результата и управляемое обучение на обратной связи.
- [EXP-176 — проверка сенсомоторной интеграции и взаимодействия](docs/experiments/176_AL272_52_SENSORIMOTOR_INTEGRATION_AND_GROUNDED_INTERACTION_VALIDATION_PLAN.md) — 325 сценариев, NOT_STARTED.


## Постоянство объектов, отслеживание и непрерывность идентичности

- [AL-AR04-272-53 — Object Permanence, Object Tracking, Identity Continuity and Occlusion Reasoning](docs/architecture/00AR-04_AL-AR04-272-53_OBJECT_PERMANENCE_TRACKING_IDENTITY_CONTINUITY_AND_OCCLUSION_REASONING.md) — гипотезы идентичности экземпляров, временные траектории, окклюзия, вложенные контейнеры, скрытые состояния, повторная идентификация, мультикамерное наблюдение и события преобразования объектов.
- [EXP-177 — проверка постоянства объектов и рассуждения об окклюзии](docs/experiments/177_AL272_53_OBJECT_PERMANENCE_AND_OCCLUSION_REASONING_VALIDATION_PLAN.md) — 350 сценариев, NOT_STARTED.


## Сегментация событий и непрерывное моделирование ситуаций

- [AL-AR04-272-54 — Event Segmentation, Temporal Structure, Event Understanding and Continuous Situation Modeling](docs/architecture/00AR-04_AL-AR04-272-54_EVENT_SEGMENTATION_TEMPORAL_STRUCTURE_EVENT_UNDERSTANDING_AND_CONTINUOUS_SITUATION_MODELING.md) — обнаружение границ событий, экземпляры и жизненные циклы событий, временные интервалы и частичный порядок, вложенные и параллельные процессы, модели текущей ситуации и проверка завершения.
- [EXP-178 — проверка сегментации событий и моделей ситуаций](docs/experiments/178_AL272_54_EVENT_SEGMENTATION_AND_SITUATION_MODEL_VALIDATION_PLAN.md) — 360 сценариев, NOT_STARTED.


## Понимание действий, распознавание целей и моделирование поведения агентов

- [AL-AR04-272-55 — Action Understanding, Goal Recognition, Intention Inference and Agent Behavior Modeling](docs/architecture/00AR-04_AL-AR04-272-55_ACTION_UNDERSTANDING_GOAL_RECOGNITION_INTENTION_INFERENCE_AND_AGENT_BEHAVIOR_MODELING.md) — раздельное моделирование наблюдаемых действий, планов, целей, гипотез намерений, агентных убеждений, предпочтений и ограничений; конкурирующие модели поведения и распознавание целей при неполных наблюдениях.
- [EXP-179 — проверка распознавания целей и поведения агентов](docs/experiments/179_AL272_55_GOAL_RECOGNITION_AND_AGENT_BEHAVIOR_VALIDATION_PLAN.md) — 300 сценариев, NOT_STARTED.


## Самомоделирование, метакогниция и мониторинг внутреннего состояния

- [AL-AR04-272-56 — Self-Modeling, Metacognition, Self-Knowledge and Internal State Monitoring](docs/architecture/00AR-04_AL-AR04-272-56_SELF_MODELING_METACOGNITION_SELF_KNOWLEDGE_AND_INTERNAL_STATE_MONITORING.md) — проверяемая модель архитектуры, знаний, алгоритмов, доступности памяти, возможностей, ресурсов, ошибок, калибровки и результатов собственной работы; мониторинг отделён от управления, а самоизменение запрещено.
- [EXP-180 — проверка самомоделирования и метакогнитивного мониторинга](docs/experiments/180_AL272_56_SELF_MODELING_AND_METACOGNITIVE_MONITORING_VALIDATION_PLAN.md) — 300 сценариев, NOT_STARTED.


## Внимание, рабочая память и динамическое интегрирование информации

- [AL-AR04-272-57 — Attention, Working Memory, Cognitive Workspace and Dynamic Information Integration](docs/architecture/00AR-04_AL-AR04-272-57_ATTENTION_WORKING_MEMORY_COGNITIVE_WORKSPACE_AND_DYNAMIC_INFORMATION_INTEGRATION.md) — ограниченное рабочее пространство задачи, селективный допуск информации, приоритеты, типизированные указатели, сохранение связей, защита ограничений, переключение задач, восстановление контекста и проверяемое сжатие.
- [EXP-181 — проверка внимания и рабочей памяти](docs/experiments/181_AL272_57_ATTENTION_AND_WORKING_MEMORY_VALIDATION_PLAN.md) — 328 сценариев, NOT_STARTED.


## Глобальная координация когнитивных компетенций

- [AL-AR04-272-58 — Global Workspace Coordination, Information Broadcasting and Cross-Competency Integration](docs/architecture/00AR-04_AL-AR04-272-58_GLOBAL_WORKSPACE_COORDINATION_INFORMATION_BROADCASTING_AND_CROSS_COMPETENCY_INTEGRATION.md) — типизированный обмен сообщениями, подписки, селективная маршрутизация, сохранение происхождения, согласование противоречий, ограничение циклов и интеграция результатов компетенций единого IThink.
- [EXP-182 — проверка глобальной координации](docs/experiments/182_AL272_58_GLOBAL_WORKSPACE_COORDINATION_VALIDATION_PLAN.md) — 320 сценариев, NOT_STARTED.


## Разрешение когнитивных конфликтов и арбитраж доказательств

- [AL-AR04-272-59 — Cognitive Conflict Resolution, Evidence Arbitration and Coherence Maintenance](docs/architecture/00AR-04_AL-AR04-272-59_COGNITIVE_CONFLICT_RESOLUTION_EVIDENCE_ARBITRATION_AND_COHERENCE_MAINTENANCE.md) — нормализация утверждений, классификация противоречий, анализ происхождения и независимости доказательств, аргументные графы, параконсистентные запросы, минимальный пересмотр производных представлений и управляемое воздержание от решения.
- [EXP-183 — проверка арбитража доказательств](docs/experiments/183_AL272_59_CONFLICT_RESOLUTION_AND_EVIDENCE_ARBITRATION_VALIDATION_PLAN.md) — 320 сценариев, NOT_STARTED.


## Контрфактическое рассуждение и альтернативные миры

- [AL-AR04-272-60 — Counterfactual Reasoning, Alternative Worlds and Scenario Simulation](docs/architecture/00AR-04_AL-AR04-272-60_COUNTERFACTUAL_REASONING_ALTERNATIVE_WORLDS_AND_SCENARIO_SIMULATION.md) — изолированные альтернативные состояния мира, явные вмешательства, причинное распространение последствий, симуляция, неопределённость, сравнение сценариев и проверка достоверности моделей.
- [EXP-184 — проверка контрфактического рассуждения](docs/experiments/184_AL272_60_COUNTERFACTUAL_REASONING_VALIDATION_PLAN.md) — 320 сценариев, NOT_STARTED.


## Причинное планирование и оптимизация достижения целей

- [AL-AR04-272-61 — Causal Planning, Goal-Directed Intervention and Consequence Optimization](docs/architecture/00AR-04_AL-AR04-272-61_CAUSAL_PLANNING_GOAL_DIRECTED_INTERVENTION_AND_CONSEQUENCE_OPTIMIZATION.md) — формализация целей, контракты действий, обратное регрессионное планирование, прямое причинное распространение последствий, временные и ресурсные ограничения, риск, неопределённость, многокритериальное сравнение и управляемая передача плана.
- [EXP-185 — проверка причинного планирования](docs/experiments/185_AL272_61_CAUSAL_PLANNING_VALIDATION_PLAN.md) — 320 сценариев, NOT_STARTED.


## Адаптивное управление и замкнутое поддержание целей

- [AL-AR04-272-62 — Adaptive Control, Feedback Regulation and Closed-Loop Goal Maintenance](docs/architecture/00AR-04_AL-AR04-272-62_ADAPTIVE_CONTROL_FEEDBACK_REGULATION_AND_CLOSED_LOOP_GOAL_MAINTENANCE.md) — наблюдения и оценка состояния, диагностика отклонений, обратная связь, PID/anti-windup, MPC, устойчивость, безопасные ограничения, адаптация под управлением человека и изолированное моделирование.
- [EXP-186 — проверка адаптивного управления](docs/experiments/186_AL272_62_ADAPTIVE_CONTROL_AND_CLOSED_LOOP_VALIDATION_PLAN.md) — 320 сценариев, NOT_STARTED.


## Научное открытие и исследовательское любопытство

- [AL-AR04-272-63 — Autonomous Scientific Discovery, Curiosity-Driven Exploration and Knowledge Acquisition](docs/architecture/00AR-04_AL-AR04-272-63_AUTONOMOUS_SCIENTIFIC_DISCOVERY_CURIOSITY_DRIVEN_EXPLORATION_AND_KNOWLEDGE_ACQUISITION.md) — обнаружение пробелов в знаниях, генерация вопросов и конкурирующих гипотез, активный выбор доказательств, оценка новизны и информационной ценности, фальсификация, репликация и управляемое человеком пополнение знаний.
- [EXP-187 — проверка научного открытия](docs/experiments/187_AL272_63_SCIENTIFIC_DISCOVERY_AND_CURIOSITY_VALIDATION_PLAN.md) — 320 сценариев в десяти группах; NOT_STARTED.


## Формирование научных понятий и построение теорий

- [AL-AR04-272-64 — Scientific Concept Formation, Novel Knowledge Representation and Theory Construction](docs/architecture/00AR-04_AL-AR04-272-64_SCIENTIFIC_CONCEPT_FORMATION_NOVEL_KNOWLEDGE_REPRESENTATION_AND_THEORY_CONSTRUCTION.md) — построение формальных понятий, определений, классификаций, отношений, закономерностей и научных теорий с сохранением доказательств, контекста и истории изменений.
- [EXP-188 — проверка формирования понятий и теорий](docs/experiments/188_AL272_64_CONCEPT_FORMATION_AND_THEORY_CONSTRUCTION_VALIDATION_PLAN.md) — 320 сценариев в десяти группах; NOT_STARTED.
- **AL-AR04-272-65 — Scientific Knowledge Memory Binding and Versioned Concept/Theory Integration:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-65_SCIENTIFIC_KNOWLEDGE_MEMORY_BINDING_AND_VERSIONED_CONCEPT_THEORY_INTEGRATION.md) — связывает версии научных понятий, определений и теорий AL-272-64 с памятью AL-272-50 и каноническими владельцами AL-050/107/113/131/272-41/42; задаёт неизменяемые снимки знаний, точные revision references, происхождение выводов, временной контекст, граф зависимостей и контролируемую маршрутизацию обновлений без создания параллельного хранилища.
- [EXP-189 — проверка связывания научных знаний и памяти](docs/experiments/189_AL272_65_SCIENTIFIC_KNOWLEDGE_MEMORY_BINDING_VALIDATION_PLAN.md) — 64 индивидуальных сценария в восьми группах; NOT_STARTED.
- **AL-AR04-272-66 — Scientific Knowledge Retrieval, Query Planning and Evidence-Aware Recall:** [спецификация](docs/architecture/00AR-04_AL-AR04-272-66_SCIENTIFIC_KNOWLEDGE_RETRIEVAL_QUERY_PLANNING_AND_EVIDENCE_AWARE_RECALL.md) — специализированное научное расширение существующего retrieval AL-272-50: типизированные запросы, декомпозиция, multi-channel retrieval, multi-hop evidence paths, сопоставление доказательств с атомарными утверждениями, оценка достаточности, адаптивное уточнение и обоснованный отказ от ответа.
- [EXP-190 — проверка научного поиска и evidence-aware recall](docs/experiments/190_AL272_66_SCIENTIFIC_KNOWLEDGE_RETRIEVAL_AND_EVIDENCE_AWARE_RECALL_VALIDATION_PLAN.md) — 64 индивидуальных сценария в восьми группах; NOT_STARTED.


## Анализ влияния изменений происхождения научных знаний

- [AL-AR04-272-76 — Dependency Impact Analysis and Governed Revalidation Routing](docs/architecture/00AR-04_AL-AR04-272-76_DEPENDENCY_IMPACT_ANALYSIS_AND_GOVERNED_REVALIDATION_ROUTING.md) — точное обнаружение прямых и транзитивных зависимостей между версиями DID, распространение затронутости по графу выводов, сохранение независимых путей влияния и маршрутизация на проверку владельцам научных компетенций без автоматического изменения знаний.
- [EXP-200 — проверка анализа влияния и маршрутизации повторной оценки](docs/experiments/200_AL272_76_DEPENDENCY_IMPACT_VALIDATION_PLAN.md) — 128 индивидуальных сценариев; NOT_STARTED.


AL-272-76 implementation progress: in addition to bounded historical manifest enumeration, `AGI_php/src/Analysis/ExactDependencyIndex.php` now builds a deterministic exact four-field ObjectRef index from hash-verified manifest revisions. Hash mismatches are excluded with explicit diagnostics; duplicate revision keys and malformed references fail closed. Focused test files are authored but NOT_RUN.

AL-272-76 now also includes a bounded intra-DID derivation impact analyzer. It tracks independent affected input origins through premise/output links, preserves alternate affected premises, detects exact cyclic components, and never changes scientific truth status. Its focused test file is authored but NOT_RUN.

AL-272-76 now includes bounded inter-DID traversal over exact four-field DID ObjectRefs. It preserves alternate dependency paths, distinguishes revisions, detects cycles, and reports incomplete closure when traversal budgets are reached. Exact dependent dossier body read-back/hash verification and impact-assessment orchestration remain pending. The focused traversal test is authored but NOT_RUN.

AL-272-76 now has an owner-reader contract, a Memory Core exact-revision adapter, an exact dependent-DID body/hash resolver, and a read-only DependencyImpactAssessmentService. The aggregate assessment is complete only when the dependency closure is complete and every discovered DID revision is verified against its exact manifest hash. Persistence and automatic manifest enumeration remain pending. Governed review-route proposals and immutable review-plan persistence are partially implemented. Persisted plans retain complete owner-directory and competency-taxonomy snapshots in Memory Core and support deterministic idempotent writes and exact-revision hash-verified read-back. Signed human-decision verification and real review dispatch remain pending. New focused tests are authored but NOT_RUN.

The AL-272-76 EXP-200 validation plan now contains 128 scenarios, including exact owner-revision read-back, hash verification, no-fallback behavior and aggregate assessment completeness. All remain NOT_STARTED; CI was not invoked.

## AL-272-77 — Управляемая маршрутизация научной перепроверки

- [Архитектура AL-AR04-272-77](docs/architecture/00AR-04_AL-AR04-272-77_GOVERNED_IMPACT_REVIEW_ROUTING.md) — канонические владельцы, компетенции, детерминированные обязательства, конфликты маршрутов и отдельная граница человеческого одобрения.
- [EXP-201 — проверка маршрутизации](docs/experiments/201_AL272_77_GOVERNED_REVIEW_ROUTING_VALIDATION_PLAN.md) — 72 сценария; NOT_STARTED.

AL-272-77 partially implements proposal-only review routing from exact, hash-verified DID declarations. Unknown owners and competencies remain unresolved; conflicts are reported rather than silently resolved. No messages or tasks are dispatched. Human approval is a separate fail-closed boundary; the current verifier is an interface contract only. Tests are authored but NOT_RUN.


## AL-272-78 — Неизменяемое сохранение маршрутов научной перепроверки

- [Архитектура AL-AR04-272-78](docs/architecture/00AR-04_AL-AR04-272-78_IMMUTABLE_REVIEW_PLAN_PERSISTENCE.md) — сохранение полного маршрута и точных снимков реестров в существующем Memory Core.
- [EXP-202 — проверка сохранения маршрутов](docs/experiments/202_AL272_78_REVIEW_PLAN_PERSISTENCE_VALIDATION_PLAN.md) — 14 сценариев; NOT_STARTED.
- `AGI_php/tests/al272_78_review_plan_persistence.php` — 14 утверждений теста, NOT_RUN.

Новые SQL-таблицы и миграции не добавлялись. Запись маршрута не запускает проверку, не запрашивает одобрение и не меняет научную истинность.


## AL-272-79 — Исторический каталог маршрутов перепроверки

- [Архитектура AL-AR04-272-79](docs/architecture/00AR-04_AL-AR04-272-79_HISTORICAL_REVIEW_PLAN_CATALOG.md) — ограниченное перечисление всех сохранённых маршрутов, точная проверка каждой ревизии и выявление нарушения неизменяемости.
- [EXP-203 — проверка каталога](docs/experiments/203_AL272_79_REVIEW_PLAN_CATALOG_VALIDATION_PLAN.md) — 20 сценариев; NOT_STARTED.
- `AGI_php/tests/al272_79_review_plan_catalog.php` — 20 утверждений теста, NOT_RUN.

Каталог использует только существующие API Memory Core. Он не выбирает каноническую версию, не исправляет историю автоматически, не запускает перепроверку и не изменяет научную истинность. PHP lint/tests NOT_RUN; CI NOT_INVOKED.


## AL-272-80 — Временное сопоставление маршрутов научной перепроверки

- [Архитектура AL-AR04-272-80](docs/architecture/00AR-04_AL-AR04-272-80_TEMPORAL_REVIEW_PLAN_RECONCILIATION.md) — сравнение точных исторических маршрутов с новым состоянием оценки, политики владельцев/компетенций и обязательств.
- [EXP-204 — проверка временного сопоставления](docs/experiments/204_AL272_80_TEMPORAL_RECONCILIATION_VALIDATION_PLAN.md) — 27 сценариев; NOT_STARTED.
- `AGI_php/tests/al272_80_review_plan_temporal_reconciliation.php` — 29 утверждений теста, NOT_RUN.

Реализация read-only: без миграций, новых таблиц, изменения истории, научной истинности, одобрения или диспетчеризации. Установлены лимиты числа сравнений и канонического объёма данных. PHP lint/tests NOT_RUN; CI NOT_INVOKED.


## AL-272-81 — Неизменяемый снимок научной оценки

- [Архитектура AL-AR04-272-81](docs/architecture/00AR-04_AL-AR04-272-81_IMMUTABLE_SCIENTIFIC_ASSESSMENT_SNAPSHOT.md) — сохранение полного графа оценки, точных DID-ревизий, происхождения dependency manifests, алгоритмических артефактов и параметров выполнения.
- [EXP-205 — проверка снимка научной оценки](docs/experiments/205_AL272_81_SCIENTIFIC_ASSESSMENT_SNAPSHOT_VALIDATION_PLAN.md) — 28 сценариев; NOT_STARTED.
- `AGI_php/tests/al272_81_scientific_assessment_snapshot.php` — 34 авторских утверждения, NOT_RUN.

Реализация использует существующий Memory Core без новых таблиц и миграций. Сохраняются ObjectRef и хеши DID, а не дублируются тела внешних досье. Точная историческая ревизия читается без fallback на latest. Верификация снимка не означает научную валидацию или аутентификацию издателя. PHP lint/tests NOT_RUN; CI NOT_INVOKED.


## AL-272-82 — Каталог снимков научных оценок

- Архитектура: docs/architecture/00AR-04_AL-AR04-272-82_SCIENTIFIC_ASSESSMENT_SNAPSHOT_CATALOG.md
- EXP-206: docs/experiments/206_AL272_82_SCIENTIFIC_ASSESSMENT_SNAPSHOT_CATALOG_VALIDATION_PLAN.md — 36 сценариев, NOT_STARTED.
- Каталог: AGI_php/src/Analysis/ScientificAssessmentSnapshotCatalogService.php
- Проверочный набор: AGI_php/tests/al272_82_scientific_assessment_snapshot_catalog.php — 36 авторских утверждений, NOT_RUN.

Каталог выполняет точное перечисление ревизий Memory Core, независимую проверку хешей и снимков AL-272-81, формирует компактный индекс DID/манифестов/алгоритмических артефактов и явно отмечает нарушения истории неизменяемости. Не выбирает каноническую научную оценку, не разрешает внешние DID на latest и не изменяет научную истину. PHP lint/tests NOT_RUN; CI NOT_INVOKED.


## AL-272-83 — Аудит точных внешних ссылок

- Архитектура: docs/architecture/00AR-04_AL-AR04-272-83_EXACT_EXTERNAL_REFERENCE_RESOLUTION_AUDIT.md
- EXP-207: docs/experiments/207_AL272_83_EXTERNAL_REFERENCE_RESOLUTION_AUDIT_VALIDATION_PLAN.md — 35 сценариев, NOT_STARTED.
- Сервис: AGI_php/src/Analysis/ExactExternalReferenceResolutionAuditService.php
- Проверочный набор: AGI_php/tests/al272_83_exact_external_reference_resolution_audit.php — 36 авторских утверждений, NOT_RUN.

Аудит сверяет точные DID и dependency-manifest ObjectRef из проверенного снимка AL-272-81. Раздельно фиксирует доступность, идентичность ревизии, совпадение хеша и свидетельства происхождения владельца. Отсутствующие наблюдения остаются NOT_ATTEMPTED; latest не подставляется. Сервис потребляет наблюдения owner-specific адаптера и не выполняет сетевые запросы. Не изменяет научную истину, не подтверждает происхождение без отдельной криптографической проверки и не выдаёт полномочий на исполнение. PHP lint/tests NOT_RUN; CI NOT_INVOKED.


## AL-272-84 — Контракт адаптеров владельцев

- Архитектура: docs/architecture/00AR-04_AL-AR04-272-84_OWNER_RESOLUTION_ADAPTER_CONTRACT.md
- EXP-208: docs/experiments/208_AL272_84_OWNER_RESOLUTION_ADAPTER_REGISTRY_VALIDATION_PLAN.md — 24 сценария, NOT_STARTED.
- Контракт: AGI_php/src/Analysis/ExactObjectRevisionReader.php.
- Реестр: AGI_php/src/Analysis/OwnerResolutionAdapterRegistry.php.
- Проверки: AGI_php/tests/al272_84_owner_resolution_adapter_registry.php — 24 авторских утверждения, NOT_RUN.

Добавлен allow-list реестр owner-specific адаптеров, который принимает только точный четырёхпольный ObjectRef, не принимает URL/endpoint/redirect-поля, сверяет ID/тип/ревизию, канонизирует ответ, проверяет SHA-256 и ограничивает размер канонического содержимого 8 МиБ. Существующий ExactDependentDossierResolver может использовать этот реестр без изменения протокола. Сетевой транспорт, SSRF-защита, DNS/IP pinning, TLS, запрет redirect, тайм-ауты и streaming byte limit остаются обязательствами конкретного сетевого адаптера и не объявляются реализованными этим реестром. PHP lint/tests NOT_RUN; CI NOT_INVOKED.


## AL-272-85 — Контроллер ограниченных попыток восстановления ссылок

- Архитектура: docs/architecture/00AR-04_AL-AR04-272-85_BOUNDED_RESOLUTION_ATTEMPT_CONTROLLER.md
- EXP-209: docs/experiments/209_AL272_85_BOUNDED_RESOLUTION_ATTEMPT_CONTROLLER_VALIDATION_PLAN.md — 42 сценария, NOT_STARTED.
- Контроллер: AGI_php/src/Analysis/BoundedResolutionAttemptController.php.
- Проверки: AGI_php/tests/al272_85_bounded_resolution_attempt_controller.php — 42 авторских утверждения, NOT_RUN.

Контроллер выполняет максимум одну попытку чтения за вызов. Для каждой попытки сначала создаёт неизменяемое намерение ORAI-, затем неизменяемый результат ORAO- в существующем Memory Core. Повторяемыми считаются только OWNER_UNREACHABLE, TIMEOUT и TEMPORARILY_UNAVAILABLE. Применяются детерминированный exponential backoff с jitter, лимит попыток и единый срок кампании, отсчитываемый от первого намерения. До наступления срока повторного обращения контроллер не вызывает адаптер. При намерении без результата автоматическое воспроизведение запрещено и требуется человеческая проверка. Никаких sleep, фоновых задач, сетевого клиента или новых SQL-таблиц не добавлено. PHP lint/tests NOT_RUN; CI NOT_INVOKED.


## AL-272-86 — изоляция отказов владельцев знаний

- Архитектура: docs/architecture/00AR-04_AL-AR04-272-86_OWNER_CIRCUIT_BREAKER_AND_RECOVERY_ISOLATION.md
- EXP-210: docs/experiments/210_AL272_86_OWNER_CIRCUIT_BREAKER_VALIDATION_PLAN.md — 42 сценария, NOT_STARTED.
- Реализация: AGI_php/src/Analysis/OwnerCircuitBreakerStateService.php.
- Проверки: AGI_php/tests/al272_86_owner_circuit_breaker_state_service.php — 42 авторских утверждения, NOT_RUN.

Для каждого владельца используется отдельное пространство существующего Memory Core. Реализованы CLOSED / OPEN / HALF_OPEN, экспоненциальное увеличение cooldown, ограниченные уникальные recovery probes, проверка SHA-256 и цепочки событий, фиксация ручного вмешательства. Отказ одного владельца не переключает источник автоматически. Новые SQL-таблицы не добавлялись. PHP lint/tests NOT_RUN; CI NOT_INVOKED.


## AL-272-87 — координация допуска к владельцам знаний

- Архитектура: docs/architecture/00AR-04_AL-AR04-272-87_OWNER_RESOLUTION_ADMISSION_AND_RETRY_BUDGET_COORDINATOR.md
- EXP-211: docs/experiments/211_AL272_87_OWNER_RESOLUTION_ADMISSION_VALIDATION_PLAN.md — 25 сценариев, NOT_STARTED.
- Координатор: AGI_php/src/Analysis/OwnerResolutionAdmissionCoordinator.php.
- Бюджеты: AGI_php/src/Analysis/OwnerResolutionAdmissionBudgetService.php.
- Обновление AL-272-85: read-only inspectNext() и явный признак attempt_executed.
- Проверки: AGI_php/tests/al272_87_owner_resolution_admission_coordinator.php — 25 утверждений, NOT_RUN.

AL-272-87 объединяет preflight AL-272-85, circuit breaker AL-272-86 и общие бюджеты владельца INITIAL / RETRY / RECOVERY_PROBE. Резервы неизменяемо хранятся в существующем Memory Core; новые SQL-таблицы не добавлялись. Только AL-272-85 выполняет повторы; один вызов координатора допускает не более одного точного чтения. PHP lint/runtime NOT_RUN; CI NOT_INVOKED.


## AL-272-88 — Owner In-Flight Gate and Reconciliation

- Architecture: docs/architecture/00AR-04_AL-AR04-272-88_OWNER_INFLIGHT_GATE_AND_ADMISSION_RECONCILIATION.md
- EXP-212: docs/experiments/212_AL272_88_OWNER_INFLIGHT_GATE_VALIDATION_PLAN.md — 26 scenarios, NOT_STARTED.
- Gate: AGI_php/src/Analysis/OwnerInFlightConcurrencyGateService.php.
- Reconciliation: AGI_php/src/Analysis/OwnerResolutionAdmissionReconciliationService.php.
- Coordinator: AGI_php/src/Analysis/OwnerResolutionAdmissionCoordinator.php.
- Memory Core: MemoryRepository::compareAndSwapRecord() adds atomic expected-version append without new tables.
- Attempt lifecycle: AL-272-85 emits durable intent/dispatch/outcome checkpoints.
- Circuit integrity: CLOSED permits are persisted and required before recording outcomes.
- Focused harness: AGI_php/tests/al272_88_owner_inflight_gate_and_reconciliation.php — 26 assertions, NOT_RUN.

AL-272-88 serializes one in-flight resolution per owner for workers sharing the same SQLite Memory Core file. It uses a monotonic local fencing generation and a hash-chained CAS gate journal. There is no automatic TTL takeover: unknown remote outcomes quarantine the owner. Reconciliation may complete local bookkeeping from an exact verified outcome but never repeats network I/O. Pre-dispatch release requires human supervisor evidence. Cross-host coordination across independent SQLite files and remote enforcement of fencing tokens are NOT_IMPLEMENTED. PHP lint/runtime NOT_RUN; CI NOT_INVOKED.


## AL-272-89 — независимая проверка конкурентности Owner Gate

- Архитектура: docs/architecture/00AR-04_AL-AR04-272-89_INDEPENDENT_MULTIPROCESS_GATE_VERIFICATION_AND_WORKER_ATTESTATION.md
- EXP-213: docs/experiments/213_AL272_89_MULTIPROCESS_OWNER_GATE_VERIFICATION_PLAN.md — 56 сценариев, NOT_STARTED.
- Область: многопроцессная проверка AL-272-88 на общем постоянном SQLite-файле; проверка DELETE/WAL, CAS/SQLITE_BUSY, аварийных границ и изоляции владельцев.
- Дополнительно: контракт проверяемого свидетельства завершения worker-процесса и строгая граница между локальным fencing token и удалённым fencing.
- Не добавляет второй lock, новую SQL-таблицу, автоматический TTL takeover или новый retry owner.
- Реализация harness/verifier: NOT_IMPLEMENTED; PHP lint/runtime: NOT_RUN; многопроцессные испытания: NOT_RUN; GitHub Actions/CI: NOT_INVOKED.

AL-272-89 уточняет гарантию AL-272-88: single-flight может быть заявлен только для процессов, использующих один и тот же канонический SQLite-файл на одном поддерживаемом host. WAL не является межхостовой координацией. Pre-dispatch abandonment требует проверяемого доказательства идентичности и завершения процесса, отсутствия дочерних dispatch-capable процессов и отсутствия durable dispatch-start checkpoint. Неизвестный результат после dispatch-start остаётся в карантине.


### AL-272-89 initial implementation update

- Multi-process harness: `AGI_php/tests/al272_89_owner_gate_multiprocess.php`.
- Worker: `AGI_php/tests/al272_89_owner_gate_worker.php`.
- Supervisor evidence verifier: `AGI_php/src/Analysis/SupervisorTerminationEvidenceVerifier.php`.
- Evidence verifier assertions: `AGI_php/tests/al272_89_supervisor_evidence_verifier.php` — 10 authored assertions.
- Current harness scope: persistent SQLite file, DELETE journal mode, independent PHP/PDO workers, synchronized readiness barrier, device/inode identity, one admitted generation, no adapter call.
- Default worker counts: 2, 4, 8; configurable up to 32.
- PHP lint/runtime: NOT_RUN; EXP-213 execution: NOT_STARTED; GitHub Actions / CI: NOT_INVOKED.
- WAL, crash injection, real supervisor integration, production key lifecycle and remote fencing remain NOT_IMPLEMENTED.


### AL-272-89 harness correction and WAL mode

- Corrected worker argv contract: the worker receives 8 argv entries including the script path; database path and all following identities are now unpacked at their actual positions.
- Added explicit worker-side SQLite journal-mode reporting and parent-side verification.
- Harness accepts `php AGI_php/tests/al272_89_owner_gate_multiprocess.php [2,4,8,16,32] [DELETE|WAL]`.
- WAL is marked PASS only if SQLite activates WAL and every worker independently observes WAL; otherwise the harness fails closed.
- Runtime remains NOT_RUN; no assertion that DELETE or WAL concurrency has passed.


### AL-272-89 post-acquisition crash boundary

- Added `AGI_php/tests/al272_89_crash_after_gate_acquire.php`.
- Test starts an independent worker, waits for durable `OWNER_GATE_ACQUIRED`, sends POSIX SIGKILL before normal release, then reopens Memory Core and verifies the gate remains HELD with the same operation ID and fencing generation.
- No external adapter/network call; no automatic release or takeover.
- Test is authored only: PHP lint/runtime NOT_RUN; crash scenario NOT_RUN.


### AL-272-90 — Crash Boundary Matrix and Durable Recovery Evidence

- Added `AGI_php/src/Analysis/AdmissionCrashBoundaryClassifier.php`, a pure fail-closed classifier for verified recovery snapshots. It distinguishes pre-dispatch abandonment, immutable-intent ambiguity, verified-outcome local reconciliation, circuit-ledger conflict and release-precondition states.
- Added `AGI_php/tests/al272_90_crash_boundary_classifier.php` with 16 decision scenarios and 2 malformed-input assertions. Authored, NOT_RUN.
- Added architecture specification `docs/architecture/00AR-04_AL-AR04-272-90_CRASH_BOUNDARY_MATRIX_AND_DURABLE_RECOVERY_EVIDENCE.md` and 40-scenario plan `docs/experiments/214_AL272_90_CRASH_BOUNDARY_RECOVERY_CLASSIFICATION.md`.
- No integration into the mutating reconciliation service yet; no adapter/network calls; no budget refunds; no CI invocation. PHP lint/runtime and EXP-214 remain NOT_RUN/NOT_STARTED.


### AL-272-91 — Read-only recovery evidence assembly

- Added `AGI_php/src/Analysis/AdmissionRecoverySnapshotBuilder.php`: exact gate-pinned immutable intent/outcome reads, content-hash and linkage checks, circuit history inspection, and before/after head comparison to detect concurrent changes during the read window.
- The builder has no adapter capability and performs no mutation. It never accepts caller-supplied supervisor-verification or human-approval booleans; those remain false until typed evidence integrations exist.
- Added `AGI_php/tests/al272_91_recovery_snapshot_builder.php` with 16 authored assertions (NOT_RUN).
- Added architecture specification `docs/architecture/00AR-04_AL-AR04-272-91_TRANSACTIONAL_RECOVERY_EXECUTOR_EVIDENCE_ASSEMBLY.md` and 30-scenario plan `docs/experiments/215_AL272_91_READ_ONLY_RECOVERY_SNAPSHOT_BUILDER.md`.
- Important limitation: Memory Core currently exposes per-record CAS, not an atomic multi-record transaction. The mutating transactional recovery executor and immutable recovery receipt are therefore DEFERRED; no sequential per-record writes are mislabeled as one transaction.
- PHP lint/runtime NOT_RUN; EXP-215 NOT_STARTED; CI NOT_INVOKED; no external calls.


### AL-272-92 — Memory Core atomic multi-record transaction boundary

- Added `MemoryRepository::transaction()` as the root SQLite transaction owner.
- Existing mutators now use nested SAVEPOINT scopes when called inside the root transaction; only the outer transaction commits. Namespace creation in `storeRecord()` is inside its mutation scope.
- Added `MemoryTransactionContext`, a narrow local persistence capability exposing exact reads, record creation, and CAS updates without PDO or transaction controls.
- CAS conflicts through the context throw and therefore abort the complete outer transaction unless deliberately caught by the caller.
- Added `AGI_php/tests/al272_92_memory_core_atomic_transaction.php` with 26 authored assertions (NOT_RUN).
- Added architecture specification `docs/architecture/00AR-04_AL-AR04-272-92_MEMORY_CORE_ATOMIC_MULTI_RECORD_TRANSACTION_BOUNDARY.md` and 38-scenario plan `docs/experiments/216_AL272_92_MEMORY_CORE_ATOMIC_MULTI_RECORD_TRANSACTION.md`.
- Crash/SIGKILL, DELETE/WAL multiprocess contention, and commit-acknowledgement ambiguity remain planned, not tested. PHP lint/runtime NOT_RUN; CI NOT_INVOKED.
- Transaction callbacks are local-only by contract. No network, adapter, filesystem, or process side effect may be performed inside a SQLite transaction.


### AL-272-93 — Memory Core process-crash recovery verification

- Added an independent PHP child worker and parent harness for three SIGKILL checkpoints: after the first staged revision, after both revisions plus receipt are staged, and after COMMIT returns but before acknowledgement.
- The harness runs in DELETE or WAL mode, sets synchronous=FULL, reopens the same database through a fresh connection, runs `PRAGMA integrity_check`, and verifies exact versions, content hashes, receipt presence, and event counts.
- Important scope boundary: the worker uses direct SQL for SQLite engine-level crash verification. It deliberately does not put filesystem/process-control markers inside `MemoryRepository::transaction()` callbacks, whose contract remains local-persistence-only. AL-272-92 covers the repository wrapper in-process; AL-272-93 covers SQLite process-crash recovery against the same schema and record/event shape.
- Added architecture specification `docs/architecture/00AR-04_AL-AR04-272-93_MEMORY_CORE_PROCESS_CRASH_RECOVERY_VERIFICATION.md` and EXP-217 with six planned DELETE/WAL scenario executions.
- Runtime NOT_RUN; PDO SQLite extension unavailable in the inspection environment. DELETE/WAL results are not claimed. CI NOT_INVOKED; no external adapter calls or automatic replay.


### AL-272-94 — Recovery Receipt Reconciliation Engine

- Added `AGI_php/src/Memory/RecoveryReceiptReconciler.php`, a deterministic, read-only classifier for `COMMIT_CONFIRMED`, `COMMIT_NOT_OBSERVED`, `COMMIT_PARTIAL_OR_CORRUPT`, and `COMMIT_UNKNOWN`.
- Requires exact receipt identity/version/hash, every exact participant revision and canonical content hash, and every expected event matched exactly once with a valid payload hash. Rejects unknown schema keys, duplicate identities, ambiguous event matches, malformed evidence, and inconsistent snapshots.
- Every output hard-codes `automatic_replay=FORBIDDEN` and `release_authority=NONE`; no DB writes, retries, repair, adapter calls, or gate mutation.
- Added 28 authored assertions in `AGI_php/tests/al272_94_recovery_receipt_reconciliation.php`, architecture contract, and EXP-218.
- Snapshot acquisition is intentionally not implemented yet: a read-only SQLite provider must supply all evidence from one consistent read transaction. Receipt schema must persist the complete expected participant and event manifest before this can be end-to-end.
- Runtime NOT_RUN; CI NOT_INVOKED. Authored assertions are not claimed as passed.


### AL-272-95 — Recovery Receipt Snapshot Reader

- Added `RecoveryReceiptSnapshotReader::read(PDO $pdo, string $databaseIdentity, array $manifest)` to build the strict AL-272-94 snapshot from one SQLite read transaction.
- Requires a dedicated SQLite PDO connection with no active transaction; enables and verifies `PRAGMA query_only=ON` for the connection and rejects externally managed transactions.
- Reads exact Receipt version, each participant's current head and exact after-version, and every event candidate matching expected event identity. Payload near-matches are preserved for the reconciler rather than filtered away.
- Returns `consistent=true` only after successful read-transaction closure; derives a deterministic SHA-256 snapshot ID from canonical evidence and runtime/schema identity.
- Tightened AL-272-94: COMMIT_NOT_OBSERVED now requires the observed event candidate list to be completely empty, not merely to have zero exact payload matches.
- Added in-memory SQLite integration fixtures and EXP-219. Runtime NOT_RUN; CI NOT_INVOKED. File-backed DELETE/WAL contention, crash, and busy tests remain pending.


### AL-272-96 — Recovery Receipt Manifest Contract

- Added `RecoveryReceiptManifestContract`, a strict versioned 1.0.0 envelope for pre-execution intent: immutable origin record/version/hash, AL-257 human-approval ledger reference, exact receipt identity/hash, participant before/after versions with precommitted expected content hashes, and complete expected event descriptors.
- Contract SHA-256 uses the existing `MemoryRepository::encodeCanonical()`; unknown fields/versions, malformed IDs/hashes/timestamps, overlapping origin/receipt/participant IDs, duplicate participants/events, non-adjacent transitions, unapproved or execution-authorized approval references, and oversized manifests are rejected.
- Added exact AL-272-95 reader-manifest projection, observed-evidence verification independent of participant ordering, and a receipt-binding structure that the future receipt writer must persist before hashing.
- Explicit trust boundary: the contract digest is not a signature. This stage records AL-257 and origin references but does not independently authenticate the AL-182 ledger, verify Ed25519 signatures, or read the origin record. Receipt-writer/reconciler integration remains pending.
- Added `AGI_php/tests/al272_96_recovery_receipt_manifest_contract.php` with 29 authored assertions, architecture contract, and EXP-220. Runtime NOT_RUN; CI NOT_INVOKED.


### AL-272-97 — Recovery Receipt Manifest Provenance Binding

- Added read-only provenance verification for the exact Memory Core origin record/version and exact AL-257 human-approval event in the AL-182 hash-chained ledger, using one SQLite read transaction and a dedicated PDO connection left in query-only mode.
- Added HumanApprovalRecord::verifyRecordedDecision(): rechecks local AL-182 integrity, unique event inclusion, approval-record digest, root-certified Ed25519 certificate signature, human decision signature, signed event-payload bindings, and the decision TTL/certificate validity interval at issuance.
- The verifier compares the exact origin canonical-content hash with both the immutable stored revision hash and AL-272-96 contract; it also compares exact event hash, decision ID, approval status, subject, and approval-record hash.
- Explicit non-claims: AL-255 request / AL-256 admission report source re-execution remains pending; certificate revocation remains UNKNOWN_NOT_CHECKED; trusted time is unauthenticated; local AL-182 hash-chain integrity is not external database authenticity. Execution remains unauthorized, automatic replay FORBIDDEN, release authority NONE.
- Added a synthetic end-to-end fixture harness, architecture specification, and EXP-221 with 18 authored assertions. Runtime NOT_RUN; CI NOT_INVOKED.


### AL-272-98 — Recovery Manifest Immutable Registration

- Added AL-182 event type `RECOVERY_MANIFEST_REGISTERED` and `RecoveryReceiptManifestRegistry`.
- Registration re-verifies AL-272-97 origin and AL-257 approval provenance, then appends the complete sealed AL-272-96 contract plus its explicit provenance limitations to the AL-182 hash-chained event stream before operation execution.
- Contract IDs use deterministic AL-182 event IDs; operation IDs are checked across every AL-182 stream in the SQLite database after verifying each stream's local chain integrity. Conflicting reuse is rejected; exact repeated registration is idempotent.
- Added `assertRegistered()` for exact contract resolution by ledger, contract ID, contract SHA-256, and operation ID. It returns the contract embedded in the immutable registration event, never a reconstructed latest manifest.
- Registration and resolution do not authorize execution, automatic replay, or release. Local database replacement by a privileged administrator, trusted time, certificate revocation, and AL-255/AL-256 source re-execution remain outside the verified boundary.
- Added EXP-222 and 31 authored assertions, including UPDATE/DELETE trigger enforcement and contract-ID collision rejection. Runtime NOT_RUN because local PHP 8.4.24 lacks PDO SQLite; CI NOT_INVOKED.


### AL-272-99 — Acyclic Recovery Receipt Commitment Protocol

- Added `RecoveryReceiptCommitmentProtocol` to prevent a circular hash dependency between final manifest hash, expected Receipt content hash, and AL-182 registration event hash.
- Introduced a pre-Receipt `intent_hash` over the complete operation intent excluding only the not-yet-known Receipt content hash and final contract seal.
- Receipt content is bound before hashing to contract ID, pre-Receipt intent hash, and deterministic AL-182 registration event ID. Final contract hash and registration event hash are intentionally kept out of the Receipt's hashed content.
- Added reconstruction of the pre-Receipt commitment from the final sealed contract and structural verification of the separate registration proof, including exact approval-ledger, contract, operation, and event identities.
- This stage does not execute Memory Core writes: AL-257 currently records `execution_authorized=false`, certificate revocation and trusted-time checks remain unresolved, and AL-255/AL-256 scope re-execution is pending.
- Added EXP-223 and 18 authored assertions. Runtime NOT_RUN; CI NOT_INVOKED.


### AL-273-00 — Unified Recovery Evidence Binding

- Added `UnifiedRecoveryEvidenceBinding` as a read-only orchestration boundary joining exact AL-182 registration, AL-272-99 intent reconstruction, AL-272-95 single-snapshot reading, AL-272-96 contract evidence verification, and AL-272-94 reconciliation.
- The authoritative entry point receives two distinct idle SQLite PDO connections and exact ledger/contract/hash/operation identities. It obtains registration itself through `RecoveryReceiptManifestRegistry::assertRegistered()`; callers cannot inject a claimed registration or snapshot into this path.
- For `COMMIT_CONFIRMED`, the orchestrator additionally verifies exact participant/event evidence and the Receipt's AL-272-99 binding. Other reconciliation outcomes are preserved without being promoted to successful evidence binding.
- The top-level status preserves the underlying reconciler outcome. The separate orchestration status indicates that the unified path completed.
- The pure proof helpers are explicitly non-authoritative when used with caller-supplied structures; only `reconcile()` establishes the AL-182 lookup path.
- No writes, operation execution, retries, repair, replay, or release authority. AL-257 remains non-authorizing; revocation, trusted-time, AL-255/AL-256 re-execution, and external database authenticity remain unresolved.
- Added EXP-224 and 17 authored assertions. Runtime NOT_RUN; CI NOT_INVOKED.


### AL-273-01 — End-to-End Recovery Evidence Integration

- Added an end-to-end SQLite fixture that reuses the AL-272-98 signed provenance/approval setup, registers a second exact contract through the production registry, and reconciles it against a separate Memory Core SQLite database and PDO connection.
- Added a process worker that performs participant CAS plus Receipt creation inside one `MemoryRepository::transaction()`, then blocks at three deterministic crash checkpoints.
- Six SIGKILL-style scenarios cover DELETE and WAL journal modes: after first write, after all writes before COMMIT, and after COMMIT before acknowledgement. A fresh connection checks SQLite integrity and invokes the real AL-273-00 reconciliation path.
- Added fixtures for `COMMIT_PARTIAL_OR_CORRUPT` (participant revision without Receipt) and `COMMIT_UNKNOWN` (snapshot acquisition failure). AL-273-00 now preserves read failures as uncertainty instead of treating them as proof of non-commit.
- The Receipt creation event is deliberately excluded from the pre-Receipt intent event manifest because its payload contains the Receipt content hash; including it would recreate the AL-272-99 hash cycle. Receipt identity, version, canonical content hash, and intent binding are checked separately.
- Added EXP-225. 15 assertion call sites yield 50 AL-273-01 assertion executions across the six crash runs and one-time classifications; the included AL-272-98 prerequisite fixture has 31 additional assertions.
- Runtime NOT_RUN: PHP 8.4.24 has PDO and Sodium but lacks pdo_sqlite. CI NOT_INVOKED. No runtime pass is claimed.


### AL-273-02 — Adversarial Recovery Evidence Verification

- Added an isolated fixture adapter for the established AL-272-98 signed provenance/approval/registration fixture.
- Added adversarial checks for exact registration, contract-hash and operation-ID substitution, a validly resealed but unregistered contract, AL-182 head-checkpoint tampering and restoration, Receipt content mutation, Receipt binding substitution even after attacker-side hash recomputation, registration proof substitution, origin digest substitution, and approval event hash substitution.
- Added rejection checks for duplicate participant identity, duplicate expected-event descriptors, and Receipt/participant identity overlap.
- The AL-182 checkpoint test demonstrates detection of local chain inconsistency only; it does not claim resistance to a privileged administrator replacing all local history and checkpoints.
- Added architecture specification and EXP-226. Runtime NOT_RUN because pdo_sqlite is unavailable; CI NOT_INVOKED. No test pass is claimed.
- Snapshot participant advancement, duplicate physical Memory Core events, WAL reopen cycles, per-query read-failure injection, and complete fixture extraction are explicitly deferred to AL-273-03.


### AL-273-03 — Adversarial Snapshot and Persistence Verification

- Extended RecoveryReceiptReconciler to report an exact historical committed revision separately from a later current record head. A later legitimate revision does not erase the earlier commit evidence, but it is never mislabeled as the committed revision.
- The result now exposes current_version and head_advanced_after_commit for each verified participant and a distinct participant_state when the head has advanced.
- Added a self-contained SQLite/WAL integration test using the production MemoryRepository, RecoveryReceiptSnapshotReader, and RecoveryReceiptReconciler.
- Covered four WAL checkpoint/close/reopen cycles, historical revision 2 with current head 3, duplicate physical event candidates with distinct event IDs, event payload-hash corruption, and missing-event-table snapshot failure.
- Added EXP-227 and the AL-273-03 architecture specification. 28 assertion executions are expected.
- Runtime NOT_RUN because pdo_sqlite is unavailable. CI NOT_INVOKED. No runtime pass is claimed.
- Signed AL-182/AL-257 fixture extraction and per-query read-fault injection remain explicitly deferred to AL-273-04.


### AL-273-04 — Independent Provenance Fixture and Read-Fault Isolation

- Extracted signed AL-182 / AL-257 fixture construction into the independent al27304CreateSignedRecoveryFixture() builder. It creates a fresh Memory Core + ledger, origin record, ephemeral Ed25519 root/signer keys, signed approval event, manifest contract, and provenance verification result. It does not execute another test file and does not register or authorize execution.
- Migrated AL-272-98 to consume the builder; changed the AL-273-02 fixture adapter to consume the same builder and perform its explicit immutable registration step. Removed the old test-to-test require adapter.
- Added RecoverySnapshotReadFaultInjector, a fail-closed seam that can throw before a named read but cannot supply or mutate evidence.
- Instrumented metadata, Receipt, participant head, exact participant revision, each expected-event descriptor query, and final data-version read boundaries.
- Added al273_04_snapshot_read_fault_isolation.php: baseline snapshot plus nine independently injected read failures. Each failure must preserve its exact exception, roll back the transaction, and leave the connection query-only.
- EXP-228 and the AL-AR04-273-04 architecture specification document the scope. 39 assertion executions are expected.
- Runtime NOT_RUN because PHP has no pdo_sqlite in the current environment. CI NOT_INVOKED. No runtime pass is claimed.
- Cross-process WAL contention, checkpoint interruption, multi-event stress, and external signed checkpoints remain deferred to AL-273-05 or later.

### AL-273-05 — Cross-Process WAL Concurrency and Checkpoint Verification

- Added a file-backed SQLite WAL test with an independent reader child process and writer parent process. The reader pins revision 2 while the writer commits revision 3; the reader must continue seeing revision 2 inside its original transaction.
- While the reader holds its snapshot, PRAGMA wal_checkpoint(TRUNCATE) must report a busy reader. After the reader commits, the checkpoint is retried and must complete; SQLite integrity is checked afterward.
- Reopens through the production RecoveryReceiptSnapshotReader with three expected event descriptors. Verifies all three event candidates, exact historical revision 2, separately reported current heads, unchanged content hashes, and exact Receipt hash.
- Added EXP-229 and the AL-AR04-273-05 architecture specification. Requires pdo_sqlite, pcntl, and WAL support. The test fails closed rather than silently degrading to same-process behavior.
- Runtime NOT_RUN; CI NOT_INVOKED. No runtime pass is claimed. This is not a physical checkpoint interruption or power-loss simulation.


## AL-AR04-321 — единое рабочее пространство мышления

- Спецификация: `docs/architecture/00AR-04_AL-AR04-321_UNIFIED_THOUGHT_WORKSPACE.md`.
- 40 алгоритмов AL321.01–AL321.40; 50 инвариантов INV321-01–INV321-50; 50 проектных сценариев T321-01–T321-50 в EXP-232; 100 логических типов данных в 5 семействах.
- Определены workspace/stream/artifact/view/operation/proposal/conflict/checkpoint, scope и ownership, read/write contracts, атомарная публикация, типизированные представления, provenance, reconciliation, deterministic scheduling, resource budgets, checkpoint/recovery/replay и интеграционные контракты AL274/275/307–320.
- Закреплено: публикация не доказывает истинность; несколько потоков не доказывают параллельное исполнение; shared не означает public; конфликт не удаляет исходные свидетельства; неизвестный внешний исход запрещает слепой повтор; workspace не выдаёт разрешения на действия.
- Научные и инженерные основания: transactional blackboards (Ensor & Gabbe, IJCAI 1985), cognitive architectures/working memory (Taatgen & Anderson, 2023; Wyble et al., 2025), W3C PROV-DM и PROV Primer. Ограничения аналогий и переноса включены в спецификацию.
- Статус L1: спецификация и план проверки; EXP-232 имеет статус NOT_STARTED. Реализация, выполнение тестов, benchmark и независимая валидация не заявляются.


## AL-AR04-322 — управляющий контур мышления

- Спецификация: `docs/architecture/00AR-04_AL-AR04-322_COGNITIVE_CONTROL_PLANE.md`.
- 40 алгоритмов AL322.01–AL322.40; 40 инвариантов INV322-01–INV322-40; 50 сценариев T322-01–T322-50 в EXP-233.
- Формализованы сбор управляющего состояния, оценка потребности в контроле, конечный каталог вариантов, фильтрация полномочий, приближённая ценность вычислений и информации, планирование бюджета, справедливость очереди, интенсивность контроля, прерывание/возобновление, stopping rules, human handoff, калибровка и replay.
- Сохранено разделение ответственности с AL105, AL-AR04-272-35, 00AN, AL321, вниманием, планированием, арбитражем и владельцами внешних действий.
- Научные основания: Expected Value of Control (Shenhav et al., 2013), rational metareasoning (Russell & Wefald, 1991), Learned Value of Control (Lieder et al., 2018), anytime/interruptible algorithms (Dean & Boddy, 1988; Russell & Zilberstein, 1991), confidence and information seeking (Desender et al., 2018).
- Статус L1: EXP-233 NOT_STARTED. Код, тесты, benchmark и фактическая производительность не заявляются. CI не запускался.

## AL-AR04-323 — распределённая локальная обработка и межмасштабная координация

- Спецификация: `docs/architecture/00AR-04_AL-AR04-323_DISTRIBUTED_LOCAL_COGNITION_CROSS_SCALE_COORDINATION.md`.
- 36 алгоритмов AL323.01–AL323.36; 42 инварианта INV323-01–INV323-42; 64 сценария T234-001–T234-064 в EXP-234; 6 семейств структур данных.
- Формализованы source/entity/task/domain-local scopes, Local Process Contracts, Local Result Envelope, разделение похожих паттернов, локальная обратная связь, навигационные представления, деградация при потере канала, cross-scale mapping, resource-aware local/central/hybrid execution и передача конфликтов владельцам AL-129/130/321/322.
- Научные основания: распределённое управление конечностями осьминога; локальная сенсомоторная координация; птичья пространственная память и комплементарные каналы навигации; ассоциативное обучение и pattern separation у насекомых; сравнение гиппокампальной и центрально-комплексной навигации.
- Research 22: `docs/sources/22_DISTRIBUTED_LOCAL_PROCESSING_CROSS_SCALE_COORDINATION_AND_NAVIGATION.md`.
- EXP-234: NOT_STARTED. Реализация, fixtures, тесты, benchmark и независимая валидация не заявляются. GitHub Actions/CI не запускались.

## AL-AR04-324 — оркестрация воспроизведения опыта и последовательное извлечение

- Спецификация: `docs/architecture/00AR-04_AL-AR04-324_EXPERIENCE_REPLAY_ORCHESTRATION_SEQUENTIAL_RECALL_AND_TEMPORAL_CREDIT.md`.
- 32 алгоритма AL324.01–AL324.32; 32 инварианта INV324-01–INV324-32; 70 сценариев T235-001–T235-070 в EXP-235; 6 семейств структур данных.
- AL-324 не дублирует память и консолидацию AL-177/178/245: он управляет replay-сеансами, forward/reverse/query-guided/compositional цепочками, continuity/gap detection, prediction-error triggers, temporal credit candidates, lineage-aware evidence accounting, checkpoints и typed handoff.
- Научные основания: hippocampal replay и системная консолидация (Brodt et al., 2023); forward/reverse replay (Gillespie, 2025); осторожная трактовка awake replay как приоритетного офлайн-обучения (Gillespie et al., 2025); генеративная реконструкция (Spens & Burgess, 2024).
- Research 23: `docs/sources/23_HIPPOCAMPAL_REPLAY_SEQUENTIAL_REACTIVATION_AND_EXPERIENCE_BASED_LEARNING.md`.
- EXP-235: NOT_STARTED. Реализация, fixtures, тесты, benchmark и независимая валидация не заявляются. GitHub Actions/CI не запускались.

## AL-AR04-325 — ассоциативный доступ к памяти и реляционное извлечение

- Спецификация: `docs/architecture/00AR-04_AL-AR04-325_ASSOCIATIVE_MEMORY_ACCESS_PATTERN_COMPLETION_SEPARATION_AND_RELATIONAL_RETRIEVAL.md`.
- 32 алгоритма AL325.01–AL325.32; 32 инварианта INV325-01–INV325-32; 70 сценариев T236-001–T236-070 в EXP-236; 6 семейств логических структур данных.
- AL-325 не дублирует AL-179 (категории и реляционное обучение), AL-180 (аналогическое отображение), AL-243 (извлечение сущностей/отношений и допуск знаний), AL-245 (консолидация), AL-324 (replay). Он управляет ассоциативным доступом по частичным cues, pattern completion/separation, ограниченными relation neighborhoods, multi-hop retrieval, collision detection и evidence-preserving handoff.
- Научные основания: Vector-HaSH и scaffolded associative/episodic memory (Chandra et al., Nature, 2025); композиционная память и replay (Bakermans et al., Nature Neuroscience, 2025); человеческое associative recognition (To et al., Nature Communications, 2025); associative memory models (Ravichandran et al., 2024); взаимодействие capacity/sparsity/sequence (Noh et al., 2026); relational luring (Ichien et al., 2023).
- Research 24: `docs/sources/24_ASSOCIATIVE_MEMORY_PATTERN_COMPLETION_SEPARATION_AND_RELATIONAL_ACCESS.md`.
- EXP-236: NOT_STARTED. Реализация, fixtures, тесты, benchmark и независимая валидация не заявляются. GitHub Actions/CI не запускались.

## AL-AR04-326 — управление иерархической абстракцией и границами применимости

- Спецификация: `docs/architecture/00AR-04_AL-AR04-326_HIERARCHICAL_ABSTRACTION_GOVERNANCE_INVARIANCE_AND_APPLICABILITY.md`.
- 32 алгоритма AL326.01–AL326.32; 36 инвариантов INV326-01–INV326-36; 60 сценариев T237-001–T237-060 в EXP-237; 8 семейств логических структур данных.
- AL-326 не создаёт категории и понятия заново (AL-179), не выполняет аналогическое отображение (AL-180), не извлекает утверждения/отношения и не допускает их в модель мира (AL-243), не владеет физической консолидацией памяти (AL-245). Его ответственность — проверка уровня абстракции, инвариантов, applicability envelope, abstraction loss, task-conditioned projections, уровней переноса и предложений обратимого пересмотра.
- Научные основания: hierarchical abstraction from sequences (Wu et al., CogSci 2024); categorization systems review (Minda et al., Nature Reviews Psychology 2024); flexible conceptual representations (Truman & Kutas, Cognitive Science 2024); disentangled representations for causal cognition (Torresan & Baltieri, 2024); generalization levels (Rohlfs, Neurocomputing 2025); limitations of invariance-based causal representation learning (Bing et al., 2023).
- Research 25: `docs/sources/25_ABSTRACTION_HIERARCHICAL_CONCEPTS_INVARIANCE_AND_APPLICABILITY.md`.
- EXP-237: NOT_STARTED. Реализация, fixtures, тесты, benchmark и независимая валидация не заявляются. GitHub Actions/CI не запускались.

## AL-AR04-327 — причинная модель мира и обнаружение механизмов

- Спецификация: `docs/architecture/00AR-04_AL-AR04-327_CAUSAL_WORLD_MODEL_MECHANISM_DISCOVERY_AND_COUNTERFACTUAL_GOVERNANCE.md`.
- 36 алгоритмов AL327.01–AL327.36; 40 инвариантов INV327-01–INV327-40; 60 сценариев T238-001–T238-060 в EXP-238; 10 семейств логических структур данных.
- AL-327 различает наблюдения, ассоциации, предсказания, причинные гипотезы и идентифицированные эффекты; строит конкурирующие causal models; хранит Markov-equivalent alternatives, assumptions, confounding, identification status, intervention fidelity and formalism-specific counterfactuals.
- Граница ответственности: AL-243 владеет admission в World Model; AL-326 — applicability envelopes; AL-247 — simulation; AL-248 — experiment design/execution; AL-250 — transfer evaluation; AL-129/130 — reconciliation/provenance. AL-327 не исполняет реальные вмешательства и не пишет в canonical memory напрямую.
- Научные основания: Huber (2024), causal discovery; Morioka & Hyvärinen (ICML 2024), identifiability of causal representations; Choo et al. (AISTATS 2024), off-target interventions; Elahi et al. (ICML 2024), adaptive experimental design; De Lara (2025), counterfactual semantics; Bulbulia (2024), causal diagrams/confounding; Hernán et al. (JAMA 2024), observational causal inference.
- Research 26: `docs/sources/26_CAUSAL_DISCOVERY_IDENTIFIABILITY_INTERVENTIONS_AND_COUNTERFACTUAL_SEMANTICS.md`.
- EXP-238: NOT_STARTED. Реализация, fixtures, тесты, benchmark и независимая валидация не заявляются. GitHub Actions/CI не запускались.

## AL-AR04-328 — интеграция прогнозов, учёт зависимости и согласование

- Спецификация: `docs/architecture/00AR-04_AL-AR04-328_FORECAST_INTEGRATION_DEPENDENCE_AWARE_COMBINATION_AND_COHERENCE_RECONCILIATION.md`.
- 34 алгоритма AL328.01–AL328.34; 40 инвариантов INV328-01–INV328-40; 72 сценария T239-001–T239-072 в EXP-239; 10 логических структур данных.
- AL-328 интегрирует совместимые прогнозы, проверяет общий target/estimand/origin/horizon/evidence cutoff, оценивает зависимость ошибок и реальное разнообразие источников, сравнивает простые и сложные комбинации, сохраняет мультимодальность и хвостовые риски, отдельно выполняет forecast reconciliation для математически связанных величин.
- Граница ответственности: AL-247 создаёт и ведёт жизненный цикл исходных прогнозов; AL-328 отвечает за их совместимость, комбинацию и reconciliation; AL-164 — оценка скрытого состояния; AL-166/207 — временные сетки и отношения; AL-327 — причинные механизмы; AL-250 — оценка переносимости estimator; AL-243 — admission в canonical World Model; AL-129/130 — provenance/reconciliation.
- Research 27: `docs/sources/27_FORECAST_COMBINATION_DEPENDENCE_AND_RECONCILIATION.md`.
- EXP-239: NOT_STARTED. Реализация, fixtures, тесты, benchmark и независимая валидация не заявляются. GitHub Actions/CI не запускались.

## AL-AR04-329 — мониторинг надёжности прогнозов и управление деградацией

- Спецификация: `docs/architecture/00AR-04_AL-AR04-329_FORECAST_RELIABILITY_SURVEILLANCE_DRIFT_EVIDENCE_AGGREGATION_AND_DEGRADATION_GOVERNANCE.md`.
- 36 алгоритмов AL329.01–AL329.36; 42 инварианта INV329-01–INV329-42; 78 сценариев T240-001–T240-078 в EXP-240; 10 логических структур данных.
- AL-329 агрегирует межмодельные и межгоризонтные reliability telemetry, контролирует зрелость outcomes, калибровку, coverage, зависимость detector signals, множественные проверки, false-alarm budget, мониторинговые пробелы, локальность деградации и жизненный цикл incident.
- Граница ответственности: AL-247 — прогнозы и forecast-outcome lifecycle; AL-328 — combination/reconciliation; AL-272-37 — prediction-error learning, calibration and change-point candidates; AL-270 — model-envelope adequacy; AL-86/130 — диагностика причин discrepancy; AL-129 — governed model changes; AL-250 — transferability estimator calibration. AL-329 не дублирует их алгоритмы.
- Research 28: `docs/sources/28_FORECAST_RELIABILITY_MONITORING_CONCEPT_DRIFT_AND_ONLINE_CALIBRATION.md`.
- EXP-240: NOT_STARTED. Реализация, fixtures, тесты, benchmark и независимая валидация не заявляются. GitHub Actions/CI не запускались.

## AL-AR04-330 — управляемый жизненный цикл пересмотра знаний и моделей

- Спецификация: `docs/architecture/00AR-04_AL-AR04-330_GOVERNED_KNOWLEDGE_MODEL_REVISION_LIFECYCLE_CHANGE_IMPACT_AND_REVERSIBLE_ADAPTATION.md`.
- 36 алгоритмов AL330.01–AL330.36; 44 инварианта INV330-01–INV330-44; 84 сценария T241-001–T241-084 в EXP-241; 10 логических структур данных.
- AL-330 координирует ChangeRequest/ChangeCase, фиксацию baseline, impact closure, изоляцию candidate revisions, multi-hop consistency, sequential edit interference, capability retention, independent validation, approval binding, подготовку commit request, post-change verification и компенсирующую ревизию.
- Граница ответственности: AL-131 — epistemic self-audit and KnowledgeRevision; AL-243 — extraction/candidate/admission/World Model projection; AL-129 — deterministic reconciliation/commit transaction; AL-130 — provenance/replay; AL-329 — forecast reliability and post-change monitoring; Memory Core — canonical persistence. AL-330 не выполняет каноническую запись и не переизобретает перечисленные алгоритмы.
- Research 29: `docs/sources/29_KNOWLEDGE_EDITING_SEQUENTIAL_INTERFERENCE_CONNECTED_PRESERVATION_AND_UPDATE_OPACITY.md`.
- EXP-241: NOT_STARTED. Реализация, fixtures, тесты, benchmark и независимая валидация не заявляются. GitHub Actions/CI не запускались.

## AL-AR04-331 — управление измерительными инструментами и продольная сравнимость оценки способностей

- Спецификация: `docs/architecture/00AR-04_AL-AR04-331_CAPABILITY_ASSESSMENT_INSTRUMENT_GOVERNANCE_LONGITUDINAL_MEASUREMENT_COMPARABILITY_AND_EVALUATION_COVERAGE.md`.
- 34 алгоритма AL331.01–AL331.34; 44 инварианта INV331-01–INV331-44; 88 сценариев T242-001–T242-088 в EXP-242; 10 логических структур данных.
- AL-331 владеет инструментами оценки, construct/task mapping, coverage, sampling, contamination checks, scoring contracts, evaluator calibration, uncertainty, measurement invariance, comparability and longitudinal manifests.
- Важная граница: AL-272-56 уже владеет self-model, capability inventory, capability evidence ladder, learning-outcome assessment and self-claim validation. AL-331 не создаёт параллельный реестр способностей и не меняет capability status; он публикует валидированные evaluation receipts владельцам.
- AL-250 сохраняет ownership transferability estimator meta-evaluation; AL-272-39 — научную валидацию; AL-329 — мониторинг деградации; AL-330 — управляемое изменение знания/модели; Memory Core — каноническое хранение.
- Research 30: `docs/sources/30_CAPABILITY_CENTRIC_EVALUATION_CONTINUAL_LEARNING_RETENTION_AND_MEASUREMENT_COMPARABILITY.md`.
- EXP-242: NOT_STARTED. Реализация, fixtures, тесты, benchmark и независимая валидация не заявляются. GitHub Actions/CI не запускались.

## AL-AR04-332 — межалгоритмическая координация учебных эпизодов и типизированные handoff

- Спецификация: `docs/architecture/00AR-04_AL-AR04-332_LEARNING_EPISODE_INTEROPERABILITY_TYPED_HANDOFFS_AND_LIFECYCLE_CONSISTENCY_GOVERNANCE.md`.
- 36 алгоритмов AL332.01–AL332.36; 44 инварианта INV332-01–INV332-44; 84 сценария T243-001–T243-084 в EXP-243; 10 логических структур данных.
- AL-332 — read-only интеграционный слой: correlation, typed contract conformance, lineage-gap detection and cross-owner reconciliation. Он не владеет собственным TeachingEpisode, session/event ledger, dispatch, retry, cancellation, consent registry, practice record или evidence store.
- Проверенная карта владельцев: AL-104 — TeachingEpisode/consent/pedagogical stop; AL-200 — TeachingKnowledgePacket; AL-201 — learner diagnosis; AL-214 — LearningTrajectoryRecord/route; AL-019 — Skill/PracticeSession/ExecutionTrace/SkillEvidence; AL-216 — human retrieval/self-explanation; AL-023 — internal IThink memory retrieval/spacing; AL-235 — StrategyComposition; AL-230 — learner strategy experiments; AL-331 — evaluation manifests/receipts; AL-028 — dispatch/retry/pause/cancel; AL-073 — CognitiveTask/WorkingState; AL-074 — event/episode persistence and transactions; AL-050 — provenance/evidence lifecycle.
- Важная граница: AL-332 не создаёт доменные IDs, не диспетчеризует действия, не управляет паузой/отменой, не меняет расписание, не сохраняет отдельные события и не интерпретирует компетентность. Недостающие связи остаются unresolved до подтверждения владельцами.
- Research 31: `docs/sources/31_CONTEXT_DEPENDENT_PRACTICE_TEMPORAL_DISTRIBUTION_AND_LEARNING_SEQUENCE_MODERATORS.md`.
- EXP-243: 84 сценария, NOT_STARTED. EXP-244 — документальный аудит контрактов: спецификации прочитаны, ownership corrections внесены; owner/API confirmation PENDING. Runtime/SQL inspection NOT_PERFORMED; fixtures/tests/benchmarks NOT_RUN. GitHub Actions/CI не запускались.

## AL-AR04-333 — семантика событийных утверждений и межсистемная проверка временно-причинных заявлений

- Спецификация: `docs/architecture/00AR-04_AL-AR04-333_COGNITIVE_EVENT_ASSERTION_SEMANTICS_EVIDENCE_TYPING_AND_CROSS_SUBSYSTEM_CLAIM_CONFORMANCE.md`.
- 36 алгоритмов AL333.01–AL333.36; 44 инварианта INV333-01–INV333-44; 72 сценария T245-001–T245-072 в EXP-245; 10 логических структур-проекций.
- AL-333 проверяет, что occurrence, observation, event record, message, intent, plan, authorization, dispatch, delivery, execution, outcome, assessment, inference, hypothesis, forecast, simulation и counterfactual не смешиваются при межсистемной передаче. Разделяет временной порядок, happens-before, provenance dependency, correlation и causal relation.
- Граница ответственности: AL-149 владеет event identity/time/partial order; AL-207 — temporal ontology/interval reasoning; AL-238 — reconstruction; AL-031/100 и причинные владельцы — causal inference; AL-092 — state consistency; AL-130 — trace/replay; AL-050 — provenance/evidence lifecycle; AL-074 — canonical persistence; AL-028 — runtime execution. AL-333 не создаёт события, временной движок, causal graph, event ledger или новые канонические записи.
- Research 32: `docs/sources/32_EVENT_SEMANTICS_PROVENANCE_ORDERING_AND_OBSERVABILITY_CONTRACTS.md`.
- EXP-245: 72 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests, benchmarks and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-334 — аудит полноты контрактов переходов состояния и межсистемных зависимостей инвариантов

- Спецификация: `docs/architecture/00AR-04_AL-AR04-334_CROSS_OWNER_STATE_TRANSITION_CONTRACT_COMPLETENESS_AND_INVARIANT_DEPENDENCY_AUDIT.md`.
- 36 алгоритмов AL334.01–AL334.36; 44 инварианта INV334-01–INV334-44; 72 сценария T246-001–T246-072 в EXP-246; 10 read-only audit projections.
- AL-334 проверяет полноту owner-authored transition declarations: source/target state semantics, trigger, guards, authority dependencies, affected state, invariant refs, cross-owner impact, safety/liveness, commit boundary, recovery/reversibility and provenance. Это аудит деклараций, а не исполнение переходов и не доказательство сохранения инвариантов.
- Граница ответственности: AL-092 — общая согласованность когнитивного состояния; AL-029 — distributed synchronization/recovery; AL-066/067 — knowledge transactions/conflict arbitration; AL-129 — branch merge/invariant execution checks; AL-098/120 — discovery/parameterization/applicability of invariants; AL-074/Memory Core — canonical persistence; AL-147/097/131 — belief revision; AL-221/272-56 — self-model; AL-330 — governed change lifecycle. AL-334 не создаёт собственную state machine, invariant registry, transaction, snapshot, event ledger or rollback engine.
- Research 33: `docs/sources/33_STATE_TRANSITION_FORMAL_SEMANTICS_INVARIANTS_AND_COMPOSITIONALITY.md`.
- EXP-246: 72 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests, benchmarks and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-335 — совместимость версий межсистемного контекста решения и аудит допустимости потребления

- Спецификация: `docs/architecture/00AR-04_AL-AR04-335_CROSS_DOMAIN_DECISION_CONTEXT_VERSION_COMPATIBILITY_AND_CONSUMER_ELIGIBILITY_AUDIT.md`.
- 32 алгоритма AL335.01–AL335.32; 44 инварианта INV335-01–INV335-44; 80 сценариев T247-001–T247-080 в EXP-247; 10 transient read-only projections.
- AL-335 проверяет, можно ли использовать конкретный набор owner-issued versions в одном task/decision context: exact version pins, dependency relations, entity/task/domain/environment/time scope, schema/model/transform versions, units/coordinate frames, provenance, epistemic labels, consistency class, snapshot membership and consumer-specific eligibility.
- Важная граница: AL-058 владеет retrieval freshness/revalidation/invalidation; AL-092 — общей когнитивной согласованностью и транзакционными snapshot; AL-113 — World Model/Situation Model synchronization; AL-074 — memory/index versions and watermarks; AL-050 — provenance/evidence; AL-129 — branch freshness/merge; AL-149/333 — event identity and causal semantics; AL-331 — assessment comparability. AL-335 не вычисляет freshness, не строит snapshot, не инвалидирует кэш, не обновляет World Model и не выдаёт разрешения.
- Research 34: `docs/sources/34_CROSS_DOMAIN_VERSION_COMPATIBILITY_DECISION_CONTEXT_AND_SNAPSHOT_SEMANTICS.md`.
- EXP-247: 80 сценариев, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests, benchmarks and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-336 — доказательная точность объяснений решений и аудит постфактум-рационализации

- Спецификация: `docs/architecture/00AR-04_AL-AR04-336_EVIDENCE_BOUND_DECISION_EXPLANATION_FIDELITY_AND_POST_HOC_RATIONALIZATION_AUDIT.md`.
- 32 алгоритма AL336.01–AL336.32; 44 инварианта INV336-01–INV336-44; 84 сценария T248-001–T248-084 в EXP-248; 10 transient read-only projections.
- AL-336 проверяет, соответствует ли ретроспективное объяснение фактически сохранённым DecisionRecord/Trace/Evidence refs. Строго различает доступность, получение, рассмотрение, влияние, доказательную поддержку, решающую роль, одобрение и исполнение; обнаруживает temporal leakage, backdated alternatives, causal overclaim и смешение исторического пути с контрфактической ветвью.
- Граница ответственности: AL-130 владеет CognitiveTrace/DecisionRecord/replay/trace-based explanation; AL-149 — temporal identity/order; AL-238 — реконструкция событий; AL-050/074 — provenance/evidence и canonical persistence; AL-335 — совместимость версий; AL-261 — независимая научная оценка утверждений; AL-272-38/327 — причинные и контрфактические оценки; AL-274 — построение ответа и claim-to-text verification. AL-336 не создаёт трассы/события, не выполняет replay, реконструкцию, причинный вывод, симуляцию, одобрение или каноническую запись.
- Research 35: `docs/sources/35_DECISION_EXPLANATION_FAITHFULNESS_POST_HOC_RATIONALIZATION_AND_COUNTERFACTUAL_VALIDITY.md`.
- EXP-248: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests, benchmarks and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-337 — Outcome Attribution & Experience-to-Improvement Readiness Governance

- Спецификация: `docs/architecture/00AR-04_AL-AR04-337_OUTCOME_ATTRIBUTION_AND_EXPERIENCE_TO_IMPROVEMENT_READINESS_GOVERNANCE.md`.
- 36 алгоритмов AL337.01–AL337.36; 44 инварианта INV337-01–INV337-44; 84 сценария T249-001–T249-084 в EXP-249; 10 transient read-only projections.
- AL-337 связывает exact goal/decision/plan/dispatch/delivery/execution/prediction/observation/outcome refs и проверяет готовность evidence для обучения на опыте. Разделяет качество решения, точность исполнения, качество измерения, внешние изменения, задержанные исходы, причинный вклад и контрфактические оценки.
- Строгая граница: AL-028 владеет runtime execution; AL-130/131 — discrepancy diagnosis and hypothesis lifecycle; AL-247/AL-272-37 — prediction, counterfactual simulation and prediction-error learning; AL-272-56/AL-331 — self-model and capability assessment; AL-329 — forecast reliability surveillance; AL-330 — governed model/knowledge revision; AL-336 — explanation fidelity. AL-337 не создаёт причинный движок, prediction evaluator, reward function, learning store, SQL table, не меняет модель/политику/память и не утверждает изменения.
- Research 36: `docs/sources/36_TEMPORAL_CREDIT_ASSIGNMENT_OUTCOME_ATTRIBUTION_AND_EXPERIENCE_BASED_LEARNING.md`.
- EXP-249: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests, benchmarks and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-338 — Longitudinal Learning Retention, Interference & Transfer Verification Governance

- Спецификация: `docs/architecture/00AR-04_AL-AR04-338_LONGITUDINAL_RETENTION_INTERFERENCE_AND_TRANSFER_VERIFICATION_GOVERNANCE.md`.
- 36 алгоритмов AL338.01–AL338.36; 44 инварианта INV338-01–INV338-44; 10 transient read-only projections; EXP-250 содержит 84 сценария T250-001–T250-084.
- AL-338 проверяет долговременное сохранение компетенций, различает immediate performance и delayed retention, retrieval failure и canonical loss, proactive/retroactive interference, near/far transfer и многомерные условия переноса. Учитывает exposure, hints, feedback, test-time adaptation, benchmark contamination, subgroup regression and missingness.
- Границы владельцев: AL-023 — memory consolidation/retrieval/spacing/controlled forgetting; AL-019 — skill lifecycle; AL-216 — human learner retrieval; AL-250 — transferability estimator/calibration; AL-331 — assessment instruments and longitudinal comparability; AL-272-56 — capability/self-model interpretation; AL-330 — governed revision. AL-338 не создаёт memory store, skill registry, scheduler, transfer estimator, optimizer или SQL ledger; не изменяет память/модели/capability.
- Research 37: `docs/sources/37_LONGITUDINAL_RETENTION_INTERFERENCE_TRANSFER_AND_CONTINUAL_LEARNING_EVALUATION.md`.
- EXP-250: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests, benchmarks and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-339 — Contextual Knowledge Retrieval, Semantic Disambiguation & Reconstruction Integrity Governance

- Спецификация: `docs/architecture/00AR-04_AL-AR04-339_CONTEXTUAL_KNOWLEDGE_RETRIEVAL_SEMANTIC_DISAMBIGUATION_AND_RECONSTRUCTION_INTEGRITY_GOVERNANCE.md`.
- 36 алгоритмов AL339.01–AL339.36; 44 инварианта INV339-01–INV339-44; 10 transient read-only projections; EXP-251 содержит 84 сценария T251-001–T251-084.
- AL-339 проверяет контекстное извлечение и разрешение неоднозначности: canonical identity vs candidate, aliases, local/global context, concept boundaries, applicability, exact versions, provenance, contradictions and reconstruction dependencies. Поддерживает multiple plausible candidates, abstention and targeted clarification.
- Границы владельцев: AL-023 — canonical memory retrieval; AL-243 — World Model entities/relations/admission; AL-201 — conceptual diagnosis; AL-050/AL-074 — provenance/persistence; AL-207/AL-149 — temporal semantics; AL-330/AL-335 — revision/version compatibility; AL-274 — final response and claim-to-text binding. AL-339 не создаёт search engine, vector store, ontology, entity registry, provenance graph, SQL ledger и не меняет каноническую память.
- Research 38: `docs/sources/38_CONTEXTUAL_KNOWLEDGE_RETRIEVAL_ENTITY_DISAMBIGUATION_AND_PROVENANCE.md`.
- EXP-251: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests, benchmarks and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-340 — Cross-Owner Claim Lineage & Epistemic Status Continuity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-340_CROSS_OWNER_CLAIM_LINEAGE_AND_EPISTEMIC_STATUS_CONTINUITY_AUDIT.md`.
- 36 алгоритмов AL340.01–AL340.36; 44 инварианта INV340-01–INV340-44; 10 transient read-only projections; EXP-252 содержит 84 сценария T252-001–T252-084.
- AL-340 независимо проверяет непрерывность identity/version claims, evidence relations, semantic qualifiers, provenance dependencies and epistemic status при переходах между AL-043/044/053/054/239/261/272-40/272-67/274. Проверяет handoff receipts, split/merge/reformulation, scope/modality/uncertainty drift, dropped counterevidence and ungrounded response additions.
- AL-340 не выполняет retrieval, synthesis, scientific assessment, inference, derived-insight generation или response generation; не создаёт claim/evidence registry, provenance graph, handoff ledger, SQL tables or persistent store. Канонические владельцы сохраняют все доменные полномочия.
- Research 39: `docs/sources/39_CROSS_OWNER_CLAIM_LINEAGE_EPISTEMIC_STATUS_AND_RESEARCH_OBJECT_INTEROPERABILITY.md`.
- EXP-252: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests, benchmarks and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-341 — Intent-to-Answer Completeness & Cognitive Coverage Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-341_INTENT_TO_ANSWER_COMPLETENESS_AND_COGNITIVE_COVERAGE_AUDIT.md`.
- 36 алгоритмов AL341.01–AL341.36; 44 инварианта INV341-01–INV341-44; 10 transient read-only projections; EXP-253 содержит 84 сценария T253-001–T253-084.
- AL-341 проверяет сохранение исходной цели, атомарных требований, ограничений, запретов, предпочтений, deliverables, действий и критериев завершения на всём пути от диалога до AnswerPlan, исполнения и финального ответа.
- AL-341 различает исходную формулировку, интерпретацию, inferred intent, план, фактическое исполнение и ответ; учитывает уточнения, коррекции, отмены, временную актуальность, конфликты, неоднозначность и частичное выполнение.
- AL-341 является read-only аудитором: не создаёт канонический Intent State, не меняет память, не планирует, не исполняет действия и не генерирует ответы. AL-274 остаётся владельцем ответа; AL-339 — контекстного разрешения; AL-340 — непрерывности доказательных связей.
- Research 40: `docs/sources/40_INTENT_PRESERVATION_INSTRUCTION_FOLLOWING_AND_MULTITURN_DIALOGUE_COVERAGE.md`.
- EXP-253: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests, benchmarks and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-342 — Cognitive Load Estimation & Workload State Observation

- Спецификация: `docs/architecture/00AR-04_AL-AR04-342_COGNITIVE_LOAD_ESTIMATION_AND_WORKLOAD_STATE_OBSERVATION.md`.
- 36 алгоритмов AL342.01–AL342.36; 44 инварианта INV342-01–INV342-44; 10 transient read-only projections; EXP-254 содержит 84 сценария T254-001–T254-084.
- AL-342 формирует многомерный workload vector: активная элементная интерактивность, структурная/координационная/репрезентационная/интеграционная нагрузка, working set, context switching, uncertainty, conflicts, concurrency contention, recovery cost, computational cost и наблюдаемый прогресс.
- AL-342 строго разделяет когнитивную структуру нагрузки, CPU/RAM/tokens/time и фактическое качество. Scalar score запрещён без валидированной task-family модели и независимой проверки.
- AL-342 read-only; не планирует, не распределяет бюджеты, не меняет приоритеты, не прерывает процессы и не создаёт вторую память/очередь. AL-322 остаётся владельцем управляющих решений; AL-321 — workspace; AL-272-35 — metareasoning/VOC и allocation policies.
- Research 41: `docs/sources/41_COGNITIVE_LOAD_ELEMENT_INTERACTIVITY_AND_WORKLOAD_MEASUREMENT.md`.
- EXP-254: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, metric calibration, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-343 — Cross-Level Representation Continuity & Grounding Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-343_CROSS_LEVEL_REPRESENTATION_CONTINUITY_AND_GROUNDING_AUDIT.md`.
- 36 алгоритмов AL343.01–AL343.36; 44 инварианта INV343-01–INV343-44; 10 transient read-only projections; EXP-255 содержит 84 сценария T255-001–T255-084.
- AL-343 проверяет межсистемную непрерывность переходов между конкретными, атрибутивными, категориальными, реляционными, механизмными, принципиальными и междоменными представлениями.
- Он не дублирует AL-241 (формирование понятий), AL-133 (инварианты и обобщение), AL-134 (композиция иерархий), AL-326 (abstraction governance), AL-055 (semantic identity) или AL-340 (provenance). AL-343 только аудирует cross-owner mapping contracts.
- Forward mapping и reverse concretization имеют отдельные контракты. Потери, неизвестность, context, uncertainty, epistemic status и provenance не могут исчезать молча. Обратная реконструкция не объявляется точной без доказательства.
- Formal soundness/Galois connection допускается только при явно заданных domains, orders и mapping conditions; эвристические соответствия не получают формальных гарантий.
- Research 42: `docs/sources/42_CROSS_LEVEL_ABSTRACTION_CORRESPONDENCE_AND_SOUND_CONCRETIZATION.md`.
- EXP-255: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-344 — Explanatory Model Portfolio Coverage & Complementarity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-344_EXPLANATORY_MODEL_PORTFOLIO_COVERAGE_AND_COMPLEMENTARITY_AUDIT.md`.
- 36 алгоритмов AL344.01–AL344.36; 44 инварианта INV344-01–INV344-44; 10 transient read-only projections; EXP-256 содержит 84 сценария T256-001–T256-084.
- AL-344 формирует task-scoped карту покрытия явления несколькими моделями и классифицирует complementarity, overlap, specialization, refinement, redundancy candidates, orthogonal relations, incompatibility и competing-model candidates.
- Не дублирует AL-193 (causal model families/adjudication), AL-231 (competing hypotheses), AL-054 (evidence synthesis), AL-272-59 (conflict arbitration), AL-261 (independent claim assessment), AL-340 (provenance), AL-326/343 (applicability and cross-level continuity).
- AL-344 не выбирает лучшую модель, не решает истинность, не объединяет evidence и не создаёт второй canonical model registry. Интеграция требует явных bridge assumptions; completeness требует candidate universe и cutoff.
- Research 43: `docs/sources/43_SCIENTIFIC_MODEL_PLURALISM_AND_EXPLANATORY_COMPLEMENTARITY.md`.
- EXP-256: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-345 — Cross-Model Degradation Attribution & Shared-Cause Diagnosis

- Спецификация: `docs/architecture/00AR-04_AL-AR04-345_CROSS_MODEL_DEGRADATION_ATTRIBUTION_AND_SHARED_CAUSE_DIAGNOSIS.md`.
- 36 алгоритмов AL345.01–AL345.36; 44 инварианта INV345-01–INV345-44; 10 transient read-only projections; EXP-257 содержит 84 сценария T257-001–T257-084.
- AL-345 диагностирует совместную деградацию нескольких моделей и строит evidence-grounded гипотезы общих причин: source/sensor/measurement fault, preprocessing, environment/data/target/concept shift, shared assumption, label/evaluation pipeline, model-specific failure или multiple causes.
- Не дублирует AL-095 (prediction-error decomposition), AL-147 (belief state), AL-176 (change-point detection), AL-217 (causal mechanism change), AL-329 (forecast reliability), AL-330 (governed model revision lifecycle), AL-065 (dependency graph), AL-340 (provenance), AL-344 (model portfolio map).
- Correlation/synchrony не доказывают common cause; residual не является fault identity; input shift не равен concept drift; INDETERMINATE — корректный исход при неидентифицируемости.
- AL-345 не обновляет модели, не запускает retraining, не меняет confidence/epistemic status и не пишет canonical state. Revision evidence передаётся в AL-330.
- Research 44: `docs/sources/44_CROSS_MODEL_DEGRADATION_CORRELATED_FAILURE_AND_FAULT_ATTRIBUTION.md`.
- EXP-257: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-346 — Diagnostic-to-Inquiry Handoff Fidelity & Evidence-Requirement Continuity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-346_DIAGNOSTIC_TO_INQUIRY_HANDOFF_FIDELITY_AND_EVIDENCE_REQUIREMENT_CONTINUITY_AUDIT.md`.
- 36 алгоритмов AL346.01–AL346.36; 44 инварианта INV346-01–INV346-44; 10 transient read-only projections; EXP-258 содержит 84 сценария T258-001–T258-084.
- AL-346 проверяет, сохраняются ли диагностическая цель, canonical hypothesis/model IDs and versions, полный набор альтернатив, open-world status, pairwise predictions, identifiability, uncertainty, nuisance variables, measurement model, applicability scope, safety/authority constraints и provenance при переходе из AL-345 в scientific inquiry.
- Не дублирует AL-096 (active experiment selection/lifecycle), AL-123 (robust discriminating observation selection), AL-228 (causal experimental design), AL-272-39 (scientific inquiry lifecycle), AL-041 (scientific interpretation), AL-332/333/334/335 (generic handoff, semantic, transition and context contracts), AL-330 (governed revision).
- AL-346 не выбирает/не выполняет эксперимент, не adjudicates hypotheses и не меняет canonical state. Он только проверяет fidelity конкретного handoff для конкретного consumer contract.
- Research 45: `docs/sources/45_PRACTICAL_IDENTIFIABILITY_ROBUST_MODEL_DISCRIMINATION_AND_INQUIRY_HANDOFF.md`.
- EXP-258: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-347 — Evidence-to-Skill Contract Traceability & Assurance Argument Completeness Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-347_EVIDENCE_TO_SKILL_CONTRACT_TRACEABILITY_AND_ASSURANCE_ARGUMENT_COMPLETENESS_AUDIT.md`.
- 36 алгоритмов AL347.01–AL347.36; 44 инварианта INV347-01–INV347-44; 10 transient read-only projections; EXP-259 содержит 84 сценария T259-001–T259-084.
- AL-347 проверяет сквозную доказательную трассу `source/evidence → canonical claim → requirement → skill contract clause → implementation → verification/validation`, выявляет semantic strengthening, скрытые assumptions, unsupported guarantees, scope widening, orphan requirements/code/tests and evidence gaps.
- Не дублирует AL-042 (claim lifecycle/promotion), AL-050 (provenance), AL-071 (runtime applicability/guardrails), AL-073 (skill registry/runtime), AL-121 (composition verification), AL-330 (revision/change impact), AL-334/335 (generic transition/context contracts).
- AL-347 read-only: не создаёт claims, requirements, skills, tests or approvals; не выполняет code review/test execution/formal proof; не выдаёт runtime admission или safety certification.
- Research 46: `docs/sources/46_EVIDENCE_TRACEABILITY_ASSURANCE_ARGUMENTS_AND_OPERATIONAL_SKILL_CONTRACTS.md`.
- EXP-259: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-348 — Cross-Skill Capability Impact Coverage & Shared-Knowledge Exposure Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-348_CROSS_SKILL_CAPABILITY_IMPACT_COVERAGE_AND_SHARED_KNOWLEDGE_EXPOSURE_AUDIT.md`.
- 36 алгоритмов AL348.01–AL348.36; 44 инварианта INV348-01–INV348-44; 10 transient read-only projections; EXP-260 содержит 84 сценария T260-001–T260-084.
- AL-348 сверяет owner-issued dependency impact assessments с AL-073 skill registry, AL-121 composition snapshots, AL-347 per-skill evidence trace reports and AL-335 compatibility verdicts. Выявляет missing consumers, stale snapshots, alias/version ambiguity, shared-knowledge concentration and path-specific validation gaps.
- Не дублирует AL-065 (canonical dependency graph and impact propagation), AL-272-76/77 (scientific dossier traversal and review routing), AL-330 (revision lifecycle), AL-073 (skill registry), AL-121 (composition proof), AL-347 (per-skill evidence traceability) or AL-335 (compatibility).
- AL-348 read-only: не строит второй dependency graph, не назначает review, не меняет claims/skills/contracts/tests, не отзывает навыки и не выдаёт runtime admission.
- Research 47: `docs/sources/47_CROSS_SKILL_DEPENDENCY_CONCENTRATION_CHANGE_PROPAGATION_AND_IMPACT_COVERAGE.md`.
- EXP-260: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-349 — Capability Gap Diagnosis Validity & False-Gap Prevention Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-349_CAPABILITY_GAP_DIAGNOSIS_VALIDITY_AND_FALSE_GAP_PREVENTION_AUDIT.md`.
- 36 алгоритмов AL349.01–AL349.36; 44 инварианта INV349-01–INV349-44; 10 transient read-only projections; EXP-261 содержит 84 сценария T261-001–T261-084.
- AL-349 audits the inference warrant behind an existing AL-272-27 gap claim, reconciling AL-331 assessment validity/run receipts, AL-272-56 capability evidence and actual execution traces. It distinguishes missing capability from unobserved operation, NOT_RUN, runner/evaluator failure, access/resource block, context mismatch, insufficient coverage and conflicting evidence.
- Не дублирует AL-272-27 (gap detection), AL-331 (assessment instrument governance), AL-272-56 (self-model/capability evidence), AL-272-28 (acquisition planning), AL-019 (skill acquisition) or AL-214 (learning trajectory).
- AL-349 read-only: не создаёт gap reports/instruments/learning plans, не меняет capability status, не обучает и не отзывает навыки, не выдаёт runtime permission.
- Research 48: `docs/sources/48_CAPABILITY_GAP_DIAGNOSIS_VALIDITY_ASSESSMENT_EVIDENCE_AND_FALSE_GAP_PREVENTION.md`.
- EXP-261: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-350 — Cross-Owner Transfer Claim Integrity & Evidence Reconciliation Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-350_CROSS_OWNER_TRANSFER_CLAIM_INTEGRITY_AND_EVIDENCE_RECONCILIATION_AUDIT.md`.
- 36 алгоритмов AL350.01–AL350.36; 44 инварианта INV350-01–INV350-44; 10 transient read-only projections; EXP-262 содержит 84 сценария T262-001–T262-084.
- AL-350 performs a read-only reconciliation of existing owner-issued transfer claims and evidence across AL-240, AL-249, AL-250, AL-251, AL-252, AL-253, AL-254, AL-201-A44, AL-272-32, AL-335 and AL-338. It checks claim identity/scope, transfer regime, mapping, causal assumptions, frozen estimator prediction, target holdout independence, target-local baseline, validity envelope, consumer context, longitudinal evidence, replay/provenance and certificate lifecycle.
- AL-350 does not duplicate transfer mapping, causal transportability, estimator calibration, memory/event integration, replay, validity certification, algorithm adaptation, consumer eligibility or longitudinal transfer verification. No new transfer registry or certificate issuer is created.
- Read-only only: no skill/model/certificate/policy mutation, training, experiment execution, physical action or runtime authorization.
- Research 49: `docs/sources/49_CROSS_OWNER_TRANSFER_CLAIM_INTEGRITY_EVIDENCE_RECONCILIATION_AND_SAFE_DOMAIN_ADAPTATION.md`.
- EXP-262: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-351 — Feedback Signal Integrity & Learning-Loop Contamination Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-351_FEEDBACK_SIGNAL_INTEGRITY_AND_LEARNING_LOOP_CONTAMINATION_AUDIT.md`.
- 36 алгоритмов AL351.01–AL351.36; 44 инварианта INV351-01–INV351-44; 10 transient read-only projections; EXP-263 содержит 84 сценария T263-001–T263-084.
- AL-351 audits feedback-signal generation and integrity: source provenance, intended-objective/proxy separation, exposure and selection, denominator/missingness, evaluator independence, measurement integrity, system-induced/performativity effects, feedback-cycle dependence, circular evaluation, proxy gaming and post-revision metric comparability.
- Не дублирует AL-337 (outcome attribution/readiness), AL-329 (forecast reliability/drift), AL-330 (revision lifecycle/post-change monitoring), AL-324 (experience replay), AL-050/074 (provenance), AL-333 (event semantics). AL-351 consumes their owner-issued findings and issues only a read-only feedback-integrity receipt.
- No new feedback/event/metric/objective registry. No causal inference, selection-bias correction, forecast recalibration, reward optimization, training, model/policy mutation or runtime authorization.
- Research 50: `docs/sources/50_FEEDBACK_SIGNAL_INTEGRITY_PERFORMATIVE_EFFECTS_PROXY_GAMING_AND_LEARNING_LOOP_CONTAMINATION.md`.
- EXP-263: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-352 — Knowledge Consolidation Fidelity & Epistemic Preservation Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-352_KNOWLEDGE_CONSOLIDATION_FIDELITY_AND_EPISTEMIC_PRESERVATION_AUDIT.md`.
- 36 алгоритмов AL352.01–AL352.36; 44 инварианта INV352-01–INV352-44; 10 transient read-only projections; EXP-264 содержит 84 сценария T264-001–T264-084.
- AL-352 — read-only cross-owner audit of semantic/provenance fidelity across knowledge consolidation, evidence synthesis, concept formation, contradiction handling, graph/world-model admission, scientific memory binding, representation conversion, retrieval reconstruction and revision history.
- Проверяет source/output lineage, joint vs alternative derivations, claim semantics, context/time/units, exceptions/counterexamples, unknowns, evidence roles, conflict coexistence, information-loss disclosure, completeness boundary and owner-receipt compatibility.
- Не дублирует AL-050/054/098/237/243/272-41/272-65/209/339/330 и не создаёт второе хранилище, graph, ontology, conflict engine или memory subsystem. Не adjudicates truth, не merges entities, не performs synthesis/consolidation, не mutates memory or belief state.
- Research 51: `docs/sources/51_KNOWLEDGE_CONSOLIDATION_FIDELITY_PROVENANCE_PRESERVATION_AND_PARACONSISTENT_REPRESENTATION.md`.
- EXP-264: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-353 — Knowledge-Gap Evidence Adequacy & Observability Coverage Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-353_KNOWLEDGE_GAP_EVIDENCE_ADEQUACY_AND_OBSERVABILITY_COVERAGE_AUDIT.md`.
- 36 алгоритмов AL353.01–AL353.36; 44 инварианта INV353-01–INV353-44; 10 transient read-only projections; EXP-265 содержит 84 сценария T265-001–T265-084.
- AL-353 — read-only audit of owner-issued knowledge-gap assertions: exact knowledge snapshot, declared search universe, observation/monitoring channels, search attempts, access and extraction failures, OWA/CWA/LCWA closure semantics, missingness assumptions, selection/detection risks and residual unknowns.
- Не дублирует AL-234/AL-272-63 gap generation, question prioritization and research planning; AL-107 ignorance mapping; AL-243 knowledge acquisition; AL-124 observation-quality discovery; AL-040/096 experiment design; AL-352 consolidation fidelity. Не создаёт вторую карту неизвестного, генератор вопросов или хранилище знаний.
- Research 52: `docs/sources/52_KNOWLEDGE_GAP_EVIDENCE_ADEQUACY_OPEN_WORLD_AND_OBSERVATION_COVERAGE.md`.
- EXP-265: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-354 — Cross-Owner Self-Model Claim Fidelity & Independent Evidence Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-354_CROSS_OWNER_SELF_MODEL_CLAIM_FIDELITY_AND_INDEPENDENT_EVIDENCE_AUDIT.md`.
- 36 алгоритмов AL354.01–AL354.36; 44 инварианта INV354-01–INV354-44; 10 transient read-only projections; EXP-266 содержит 84 сценария T266-001–T266-084.
- AL-354 — read-only cross-owner audit of claims about IThink's own capabilities, limitations, knowledge, runtime, internal processes, strategy, calibration and self-correction. Verifies evidence class, system identity, scope, independence, trace fidelity, benchmark leakage, calibration transfer and version invalidation.
- Не дублирует AL-082/105/143/221/272-56/021/220/236: не создаёт вторую самомодель или реестр возможностей, не собирает телеметрию, не реализует интроспекцию, не перекалибровывает уверенность и не меняет стратегии.
- Research 53: `docs/sources/53_SELF_MODEL_CLAIM_FIDELITY_INTROSPECTION_LIMITS_AND_INDEPENDENT_VALIDATION.md`.
- EXP-266: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-355 — Cross-Process Reasoning Dependency Integrity & Incremental Reassessment Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-355_CROSS_PROCESS_REASONING_DEPENDENCY_INTEGRITY_AND_INCREMENTAL_REASSESSMENT_AUDIT.md`.
- 36 алгоритмов AL355.01–AL355.36; 44 инварианта INV355-01–INV355-44; 10 transient read-only projections; EXP-267 содержит 84 сценария T267-001–T267-084.
- AL-355 — read-only cross-owner audit of typed dependency integrity, exact versioned input reads, declared/observed/inferred edge separation, joint premises vs alternative derivations, recursive dependency contracts, under/over-invalidation, readiness barriers, update-wave deduplication and incremental/full recomputation equivalence.
- Не создаёт второй граф зависимостей, хранилище, scheduler или invalidation engine. Повторно использует владельцев AL-065, AL-272-65/76, AL-130, AL-334, AL-129, AL-330, ALG-LOGIC-005 и ALG-EXPR-DEP-001 и существующие PHP-компоненты.
- Research 54: `docs/sources/54_CROSS_PROCESS_DEPENDENCY_INTEGRITY_INCREMENTAL_REASONING_AND_PROVENANCE.md`.
- EXP-267: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-356 — End-to-End Cognitive Execution Semantics & Cross-Owner Conformance Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-356_END_TO_END_COGNITIVE_EXECUTION_SEMANTICS_AND_CROSS_OWNER_CONFORMANCE_AUDIT.md`.
- 36 алгоритмов AL356.01–AL356.36; 44 инварианта INV356-01–INV356-44; 10 transient read-only projections; EXP-268 содержит 84 сценария T268-001–T268-084.
- AL-356 — read-only audit of end-to-end execution conformance across goal/plan pinning, lifecycle events, guarded transitions, parent/child ownership, join policies, partial results, cancellation, failure/retry/idempotency, causal ordering, state snapshots, checkpoint/replay, runtime monitor coverage, safety/liveness, recovery, result synthesis and human intervention.
- Не создаёт второй runtime, scheduler, orchestrator, state machine, event bus, task registry, trace store, cancellation service или recovery engine. Проверяет композицию владельцев AL-008/028/029/076/129/130/187/322/012/073.
- Research 55: `docs/sources/55_COGNITIVE_EXECUTION_SEMANTICS_STRUCTURED_CONCURRENCY_DETERMINISM_AND_RUNTIME_VERIFICATION.md`.
- EXP-268: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-357 — Cross-Temporal Intention Persistence, Reconsideration & Return-to-Pursuit Fidelity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-357_CROSS_TEMPORAL_INTENTION_PERSISTENCE_RECONSIDERATION_AND_RETURN_TO_PURSUIT_FIDELITY_AUDIT.md`.
- 36 алгоритмов AL357.01–AL357.36; 44 инварианта INV357-01–INV357-44; 10 transient read-only projections; EXP-269 содержит 84 сценария T269-001–T269-084.
- AL-357 — read-only cross-owner audit of goal/intention/commitment identity and validity across pursuit episodes, interruptions, attention displacement, suspension, memory retrieval, context restoration, reconsideration and return-to-pursuit. Проверяет accidental abandonment, stale resurrection, unjustified reconsideration, sunk-cost contamination, absent-reward abandonment, progress/evidence continuity, external commitments and temporal observability.
- Не создаёт второй goal manager, attention scheduler, reminder/prospective-memory service, working-memory store, episodic-memory store, plan executor или lifecycle state machine. Использует канонических владельцев AL-078/077/272-57/023/178/219/222/081/335/356.
- Research 56: `docs/sources/56_INTENTION_STABILITY_GOAL_PERSISTENCE_EPISODIC_RETURN_AND_RATIONAL_RECONSIDERATION.md`.
- EXP-269: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-358 — Cross-Goal Interaction Closure & Portfolio Coherence Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-358_CROSS_GOAL_INTERACTION_CLOSURE_AND_PORTFOLIO_COHERENCE_AUDIT.md`.
- 36 алгоритмов AL358.01–AL358.36; 44 инварианта INV358-01–INV358-44; 10 transient read-only projections; EXP-270 содержит 84 сценария T270-001–T270-084.
- AL-358 — read-only cross-owner audit of whether individually adopted goals, intentions, commitments and candidate plans compose into a coherent joint portfolio. Проверяет goal-level vs plan-level interaction, positive synergy, negative interference, protected conditions, shared prerequisites, shared subplans, resource/temporal compatibility, cumulative higher-order conflicts, objective incomparability and interaction coverage.
- Не создаёт второй goal manager, deliberation engine, plan generator, portfolio optimizer, scheduler, resource allocator, dependency store или causal simulator. Использует канонических владельцев AL-078/079/032/046/047/065/076/084/094/101/242/272-59/60/61/356/357.
- Research 57: `docs/sources/57_CROSS_GOAL_INTERACTION_SYNERGY_RESOURCE_INTERFERENCE_AND_PORTFOLIO_COHERENCE.md`.
- EXP-270: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-359 — Portfolio-to-Execution Traceability & Goal Coverage Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-359_PORTFOLIO_TO_EXECUTION_TRACEABILITY_AND_GOAL_COVERAGE_AUDIT.md`.
- 36 алгоритмов AL359.01–AL359.36; 44 инварианта INV359-01–INV359-44; 10 transient read-only projections; EXP-272 содержит 84 сценария T272-001–T272-084.
- AL-359 — read-only cross-owner audit of bidirectional semantic traceability: goal → intention → plan → decision → action → authorization → dispatch → execution → effect → verified outcome, plus backward justification from each action/outcome to its originating goal. Detects orphan goals/actions/plan nodes/outcomes, broken revision lineage, false completion candidates and maintenance-obligation gaps.
- Не создаёт второй goal manager, planner, decision engine, authorization gate, executor, outcome evaluator, event ledger или trace database. Использует канонических владельцев AL-078/357, AL-027/079, AL-080, AL-257, AL-028/029, AL-072/130, AL-101/222, AL-272-62, AL-044, AL-356 и AL-358.
- Research 58: `docs/sources/58_GOAL_PLAN_ACTION_EXECUTION_TRACEABILITY_AND_GOAL_COVERAGE.md`.
- EXP-272: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-360 — Post-Recovery Cognitive State Reconstitution & Operational Re-entry Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-360_POST_RECOVERY_COGNITIVE_STATE_RECONSTITUTION_AND_OPERATIONAL_REENTRY_AUDIT.md`.
- 36 алгоритмов AL360.01–AL360.36; 44 инварианта INV360-01–INV360-44; 10 transient read-only projections; EXP-273 содержит 84 сценария T273-001–T273-084.
- AL-360 проверяет семантическую согласованность восстановленного когнитивного состояния после crash/restart/snapshot restore/runtime succession: global cut, event replay, projection watermarks, goals/intents, working state, context, memory, world model, skills, policies, authority, external effects and consumer-specific re-entry readiness.
- Не создаёт recovery executor, snapshot writer, replay engine, memory store, state repairer, lease issuer, authorization gate или runtime activation controller. Переиспользует AL-091/092, AL-073/074, AL-024/272-57, AL-093/320, AL-113/147/149, AL-178/245/272-50, AL-334/335, AL-272-90–AL-273-05 и AL-357/359.
- Research 59: `docs/sources/59_DISTRIBUTED_STATE_RECONSTITUTION_AND_COGNITIVE_RECOVERY_READINESS.md`.
- EXP-273: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-361 — Post-Recovery Observation Epoch Bridging & Fresh-Evidence Reconciliation Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-361_POST_RECOVERY_OBSERVATION_EPOCH_BRIDGING_AND_FRESH_EVIDENCE_RECONCILIATION_AUDIT.md`.
- 36 алгоритмов AL361.01–AL361.36; 44 инварианта INV361-01–INV361-44; 10 transient read-only projections; EXP-274 содержит 84 сценария T274-001–T274-084.
- AL-361 проверяет границу между восстановленным когнитивным состоянием и новыми наблюдениями: source identity/epoch, sequence namespaces, acquired/persisted/ingested/processed/model-committed frontiers, buffers/replay/gaps, event/acquisition/ingestion/processing/commit time, clocks, calibration, firmware, units, coordinate frames, watermarks, late/duplicate/out-of-order observations and downstream perception/event/belief/World Model lineage.
- Не создаёт sensor manager, stream processor, watermark service, replay engine, event segmenter, belief engine или World Model. Переиспользует AL-091/092/113/114/147/149/150/172/187/238/333/360.
- Research 60: `docs/sources/60_POST_RECOVERY_STREAM_EPOCH_BRIDGING_EVENT_TIME_WATERMARKS_AND_LATE_OBSERVATION_RECONCILIATION.md`.
- EXP-274: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-362 — Post-Recovery Forecast Validity & Hypothesis Reactivation Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-362_POST_RECOVERY_FORECAST_VALIDITY_AND_HYPOTHESIS_REACTIVATION_AUDIT.md`.
- 36 алгоритмов AL362.01–AL362.36; 44 инварианта INV362-01–INV362-44; 10 transient read-only projections; EXP-275 содержит 84 сценария T275-001–T275-084.
- Разделяет два независимых вопроса: историческая оцениваемость неизменяемого прогноза и возможность его повторного использования после восстановления. Истёкший горизонт без достоверного исхода не считается опровержением; позднее свидетельство оценивается по event time и исходному горизонту; новый прогноз всегда получает новую идентичность.
- Проверяет связь прогноза с issue-time knowledge cut, версией модели мира, условиями, горизонтом, источником наблюдения, качеством измерения, scoring contract, конкурирующими объяснениями и зависимыми гипотезами/намерениями.
- Не создаёт forecast engine, prediction-error engine, change-point detector, causal diagnosis engine, hypothesis manager или World Model. Переиспользует AL-095/107/113/130/131/145/146/176/217/237/272-37/330/357/358/359/360/361.
- Research 61: `docs/sources/61_POST_RECOVERY_FORECAST_VALIDITY_PROPER_SCORING_OBSERVATION_QUALITY_AND_PREDICTION_ERROR_INTERPRETATION.md`.
- EXP-275: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-363 — Post-Recovery Research Episode Continuity & Protocol Integrity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-363_POST_RECOVERY_RESEARCH_EPISODE_CONTINUITY_AND_PROTOCOL_INTEGRITY_AUDIT.md`.
- 36 алгоритмов AL363.01–AL363.36; 44 инварианта INV363-01–INV363-44; 10 transient read-only projections; EXP-276 содержит 84 сценария T276-001–T276-084.
- AL-363 — read-only cross-owner audit of whether an interrupted scientific inquiry can continue after recovery without silently changing its research question, hypothesis/assumption lineage, evidence frontiers, preregistration, protocol amendments, experiment run, outcome exposure, analysis history or open questions. Separates continuation from independent replication and verifies execution idempotency/checkpoint state before any owner considers resumption.
- Не создаёт второй research workflow, hypothesis ledger, experiment runner, evidence store, protocol manager, belief revision engine, executor или approval gate. Переиспользует AL-040/036/130/131/137/231/272-39/360/361/362 и ALG-LOGIC-004.
- Research 62: `docs/sources/62_RESEARCH_EPISODE_CONTINUITY_PREREGISTRATION_AND_BELIEF_MAINTENANCE.md`.
- EXP-276: 84 scenarios, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-364 — Research Action Selection Fidelity & Information-Value Alignment Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-364_RESEARCH_ACTION_SELECTION_FIDELITY_AND_INFORMATION_VALUE_ALIGNMENT_AUDIT.md`.
- 36 алгоритмов AL364.01–AL364.36; 44 инварианта INV364-01–INV364-44; 10 transient read-only projections; EXP-277 содержит 84 сценария T277-001–T277-084.
- AL-364 — read-only cross-owner audit of alignment among canonical research question, knowledge gap, declared information target, candidate manifest, acquisition criterion, expected outcomes, cost/risk/authority envelope, actual acquisition and downstream relevance. Detects target drift, EIG/VOI conflation, parameter-vs-predictive target mismatch, candidate omissions, source dependence, hidden scalarization, convenience/confirmation bias, plan/dispatch divergence and unjustified stopping.
- Не создаёт curiosity engine, question manager, gap registry, EIG/VOI calculator, active-learning policy, experiment designer, search engine, source evaluator, acquisition executor, evidence store, belief updater или approval gate. Переиспользует AL-234/272-63/040/096/039/353/363/355/359/130/131.
- Research 63: `docs/sources/63_ACTIVE_DATA_SELECTION_BAYESIAN_EXPERIMENTAL_DESIGN_AND_DECISION_RELEVANT_INFORMATION.md`.
- EXP-277: 84 scenarios, NOT_STARTED. Owner review, implementation, fixtures, tests and independent validation не выполнены. Runtime API/schema inspection remains partial. GitHub Actions/CI не запускались.

## AL-AR04-365 — Cross-Context Knowledge Transfer Fidelity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-365_CROSS_CONTEXT_KNOWLEDGE_TRANSFER_FIDELITY_AUDIT.md`.
- 36 алгоритмов AL365.01–AL365.36; 44 инварианта INV365-01–INV365-44; 10 transient read-only projections; EXP-278 содержит 84 сценария T278-001–T278-084.
- AL-365 проверяет перенос знаний из source context в target context: семантическое и структурное соответствие, границы применимости, единицы/системы координат, причинные предпосылки, адаптацию процедур, целевые свидетельства и negative transfer.
- Не создаёт второй knowledge graph, registry, analogy retrieval/mapping engine, abstraction learner, transfer-learning trainer, causal engine, evidence store, belief updater, skill executor или approval gate. Только read-only audit; неизвестные схемы направляются владельцам подсистем.
- Research 64: `docs/sources/64_ANALOGICAL_REASONING_CROSS_DOMAIN_TRANSFER_STRUCTURAL_ALIGNMENT_AND_NEGATIVE_TRANSFER.md`.
- EXP-278: 84 scenarios, NOT_STARTED. Owner review, implementation, fixtures, tests and independent validation не выполнены. Runtime API/schema inspection PARTIAL. GitHub Actions/CI не запускались.

## AL-AR04-366 — Invariant Claim Evidence Coverage & Counterexample Disposition Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-366_INVARIANT_CLAIM_EVIDENCE_COVERAGE_AND_COUNTEREXAMPLE_DISPOSITION_AUDIT.md`.
- 36 алгоритмов AL366.01–AL366.36; 44 инварианта INV366-01–INV366-44; 10 transient read-only projections; EXP-279 содержит 84 сценария T279-001–T279-084.
- AL-366 — узкий read-only audit соответствия между invariant/generalization claim, его warrant, evidence coverage, diversity of environments, transformation coverage, counterexample disposition, predeclared scope, validation leakage и downstream use.
- Строго не дублирует AL-133 (обнаружение абстракций/инвариантов/обобщений), AL-326 (иерархическая abstraction governance и applicability), AL-350 (интеграционный transfer-claim audit), AL-272-32/33/38/39/40/41/42/46 и AL-130/131. Не создаёт generator, abstraction learner, counterexample generator, theorem prover, experiment runner, evidence store или belief updater.
- Research 65: `docs/sources/65_INVARIANT_PREDICTION_ABSTRACTION_SOUNDNESS_AND_COUNTEREXAMPLE_GUIDED_REFINEMENT.md`.
- EXP-279: 84 сценария, NOT_STARTED. Owner review, implementation, fixtures, tests and independent validation не выполнены. Runtime API/schema inspection PARTIAL. GitHub Actions/CI не запускались.

## AL-AR04-367 — Knowledge Revision Downstream Exposure & Correction Obligation Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-367_KNOWLEDGE_REVISION_DOWNSTREAM_EXPOSURE_AND_CORRECTION_OBLIGATION_AUDIT.md`.
- 36 алгоритмов AL367.01–AL367.36; 44 инварианта INV367-01–INV367-44; 10 transient read-only projections; EXP-280 содержит 84 сценария T280-001–T280-084.
- AL-367 проверяет исторические outputs, уже externalized/consumed до последующей knowledge revision: exact claim/output/recipient binding, временной порядок, delivery vs display/open/acknowledgement/reliance/action, историческую поддержку, текущую применимость и owner-issued correction/mitigation obligations.
- Не дублирует AL-065/AL-272-76/77/AL-355 (dependency closure and impact routing), AL-131 (belief revision), AL-330 (governed revision lifecycle), AL-335 (consumer compatibility), AL-340 (claim/status handoff continuity), AL-336 (historical decision explanation), AL-274 (response generation/correction), AL-356 (execution semantics), AL-359 (goal/action/outcome trace) и AL-348 (skill impact). AL-367 не строит dependency graph, не меняет claims, не генерирует/не отправляет corrections, не контактирует recipients и не отменяет/не обращает actions.
- Research 66: `docs/sources/66_TRUTH_MAINTENANCE_BELIEF_REVISION_AND_HISTORICAL_EXPOSURE.md`.
- EXP-280: 84 сценария, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-368 — Cross-Context Query Isolation & Non-Explosive Inference Assurance Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-368_CROSS_CONTEXT_QUERY_ISOLATION_AND_NON_EXPLOSIVE_INFERENCE_ASSURANCE_AUDIT.md`.
- 36 алгоритмов AL368.01–AL368.36; 44 инварианта INV368-01–INV368-44; 10 transient read-only projections; EXP-281 содержит 84 сценария T281-001–T281-084.
- AL-368 проверяет runtime handoffs от conflict/arbitration/context owners к retrieval, inference, analogy, response, planning and decision consumers: exact query/context/logic pins, four-valued state preservation, premise/defeater scope, non-explosive inference, context leakage, cache identity, trace completeness and downstream contract conformance.
- Не дублирует AL-237 (conflict/anomaly detection), AL-272-59 (conflict arbitration and paraconsistent query semantics), AL-352 (consolidation-fidelity audit), AL-335 (context compatibility), AL-339 (retrieval), AL-098 (concept/transfer applicability), AL-340 (claim lineage), AL-274 (response construction), AL-129 (branch merge), AL-130 (provenance/replay), AL-131 (belief revision) or AL-356 (execution). AL-368 не создаёт logic engine, conflict registry, context store, belief updater, query broker or action authority.
- Research 67: `docs/sources/67_PARACONSISTENT_REASONING_TRUTH_MAINTENANCE_AND_CONTEXT_BOUNDED_INFERENCE.md`.
- EXP-281: 84 scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-369 — Inference Path Coverage & Explanation Verifiability Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-369_INFERENCE_PATH_COVERAGE_AND_EXPLANATION_VERIFIABILITY_AUDIT.md`.
- 36 алгоритмов AL369.01–AL369.36; 44 инварианта INV369-01–INV369-44; 10 transient read-only projections; EXP-282 содержит 84 сценария T282-001–T282-084.
- AL-369 проверяет claim-level path coverage от источника/наблюдения через преобразования, inference, selection и output; классифицирует прямые записи, owner-derived связи, логическое следование в заданной системе правил, реконструкции и неизвестные участки; проверяет силу warrant, точность claim binding и возможность независимой проверки объяснения конкретным reviewer.
- Не дублирует AL-130 (canonical trace/replay/forensic reconstruction/trace-based explanation), AL-336 (retrospective decision explanation fidelity), AL-340 (claim identity/status/provenance continuity), AL-274 (live response construction and claim binding), AL-356 (execution lifecycle conformance), AL-368 (query/context/logic assurance), AL-050/074 (evidence and provenance), AL-053/054 (evidence validation/synthesis) и causal/transfer owners. AL-369 не создаёт trace, provenance graph, explanation generator, replay, causal engine или global score.
- Research 68: `docs/sources/68_PROVENANCE_EXPLANATION_FAITHFULNESS_AND_HUMAN_VERIFIABILITY.md`.
- EXP-282: 84 scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-370 — Metacognitive Control Handoff & Feedback Integrity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-370_METACOGNITIVE_CONTROL_HANDOFF_AND_FEEDBACK_INTEGRITY_AUDIT.md`.
- 36 алгоритмов AL370.01–AL370.36; 44 инварианта INV370-01–INV370-44; 10 transient read-only projections; EXP-283 содержит 84 сценария T283-001–T283-084.
- AL-370 проверяет целостность межсистемного контура monitoring → control owner → authorized decision → orchestration/execution → outcome → feedback return: идентичность proposition/task/episode, freshness, семантику payload, зависимости и конфликты сигналов, authority/consent/resource envelope, различие решения и фактического исполнения, атрибуцию результата, независимость оценщика, селективность обратной связи и маршрутизацию feedback.
- Не дублирует AL-105 (метапознавательный мониторинг/контроль и оценка исходов), AL-220 (калибровка/проверка/abstention), AL-221 (self-model/capability), AL-272-35 (metareasoning/resource scheduler), AL-272-56 (self-model monitoring/cognitive episodes), AL-107 (uncertainty), AL-071/089 (authority/safe stop), AL-028 (orchestration), AL-130 (trace/provenance), AL-356 (execution conformance). AL-370 — только read-only audit handoff/feedback integrity; не создаёт monitoring engine, scheduler, control policy, execution, outcome label или feedback store.
- Research 69: `docs/sources/69_METACOGNITIVE_MONITORING_CONTROL_INFORMATION_SEEKING_AND_FEEDBACK_INTEGRITY.md`.
- EXP-283: 84 scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-371 — Memory-to-Workspace Admission & Context Restoration Fidelity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-371_MEMORY_TO_WORKSPACE_ADMISSION_AND_CONTEXT_RESTORATION_FIDELITY_AUDIT.md`.
- 36 алгоритмов AL371.01–AL371.36; 44 инварианта INV371-01–INV371-44; 10 transient read-only projections; EXP-284 содержит 84 сценария T284-001–T284-084.
- AL-371 проверяет межсистемный переход canonical memory retrieval → candidate verification → attention/workspace admission → active representation → compression/demotion/eviction → checkpoint → context restoration. Проверяет identity/version, source/epistemic status, temporal/context applicability, access scope, dependencies, contradictions, protected items, deferred/evicted candidates and restored revision.
- Не дублирует AL-023/118/150/218/272-50/325/339 (canonical retrieval, episode construction, source monitoring, reconstruction and memory lifecycle); AL-272-36 (attention/admission/eviction); AL-272-57 (workspace integration/compression/checkpoint/restoration); AL-050/074 (provenance and persistence); AL-058/149/207 (freshness and temporal semantics); AL-335 (version/context compatibility); AL-130 (trace/replay); AL-352 (consolidation fidelity); AL-357 (goal/intent continuity). AL-371 is a read-only audit of the memory-to-workspace handoff, not another memory or workspace engine.
- Research 70: `docs/sources/70_EPISODIC_CONTEXT_SOURCE_MONITORING_AND_WORKING_MEMORY_ADMISSION.md`.
- EXP-284: 84 scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-372 — Memory Availability State & Suppression Reversibility Integrity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-372_MEMORY_AVAILABILITY_STATE_AND_SUPPRESSION_REVERSIBILITY_INTEGRITY_AUDIT.md`.
- 36 алгоритмов AL372.01–AL372.36; 44 инварианта INV372-01–INV372-44; 10 transient read-only projections; EXP-285 содержит 84 сценария T285-001–T285-084.
- AL-372 — read-only cross-owner audit состояний доступности памяти и обратимости локального подавления. Различает NOT_SELECTED, NOT_RETRIEVED, RETRIEVAL_COMPETITION, LOCALLY_SUPPRESSED, WORKSPACE_DEACTIVATED, DEFERRED, ACCESS_DENIED, SOURCE_UNAVAILABLE, SUPERSEDED и DELETED_CONFIRMED; проверяет scope, policy, authority, temporal bounds, selectivity, residual interference, canonical preservation, release и exact-target reactivation.
- Не создаёт memory activation/inhibition/suppression engine, memory registry, retrieval engine или attention scheduler. Не дублирует AL-023/118/325 (retrieval/associative activation); AL-338 (longitudinal interference and retrieval competition); AL-272-36/57 (attention, suppression and workspace lifecycle); AL-109/219/246 (attention governance/selectivity); AL-058 (freshness); AL-050/074 (provenance/persistence); AL-335 (compatibility); AL-130 (trace); AL-352/371 (epistemic and workspace continuity). Проверяет только межсистемную целостность состояния доступности и release/recovery receipts.
- Research 71: `docs/sources/71_SELECTIVE_RETRIEVAL_MEMORY_COMPETITION_AND_ACTIVE_FORGETTING.md`.
- EXP-285: 84 сценария, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-373 — Reactivation-Triggered Update Lineage & Original Memory Integrity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-373_REACTIVATION_TRIGGERED_UPDATE_LINEAGE_AND_ORIGINAL_MEMORY_INTEGRITY_AUDIT.md`.
- 36 алгоритмов AL373.01–AL373.36; 44 инварианта INV373-01–INV373-44; 10 transient read-only projections; EXP-286 содержит 84 сценария T286-001–T286-084.
- AL-373 — read-only cross-owner audit границы reactivation → new information → update candidate → validation → governed revision → canonical persistence. Проверяет exact parent/version, segment-level content origin, temporal/context separation, discrepancy typing, candidate isolation, semantic diff, source dependence/counterevidence, validation/approval/commit binding, historical preservation and consumer reconstruction.
- Не создаёт retrieval, source-monitoring, evidence-verification, belief-revision, memory-update, reconsolidation, approval или persistence engine. Не дублирует AL-272-50 (memory reactivation/update proposal/reconstruction); AL-131 (epistemic diagnosis/KnowledgeRevision); AL-330 (candidate governance/approval/commit/compensation); AL-218 (validated consolidation); AL-050/074 (provenance/persistence); AL-130 (trace/replay); AL-058 (freshness); AL-113/243 (World Model); AL-335 (compatibility); AL-352 (consolidation fidelity); AL-362 (forecast/hypothesis reactivation); AL-372 (availability and exact-target reactivation). Только аудитирует межсистемную целостность происхождения, времени и lineage обновления.
- Research 72: `docs/sources/72_MEMORY_REACTIVATION_UPDATING_DISTORTION_AND_TRACE_PRESERVATION.md`.
- EXP-286: 84 сценария, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-374 — Historical Knowledge-State Reconstruction & As-Of Consistency Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-374_HISTORICAL_KNOWLEDGE_STATE_RECONSTRUCTION_AND_AS_OF_CONSISTENCY_AUDIT.md`.
- 36 алгоритмов AL374.01–AL374.36; 44 инварианта INV374-01–INV374-44; 10 transient read-only projections; EXP-287 содержит 84 сценария T287-001–T287-084.
- AL-374 — read-only cross-owner audit реконструкции исторического состояния знаний на заданный момент. Разделяет world valid-time, source publication/availability, system receipt, persistence, consumer accessibility, retrieval, attention/workspace, representation, belief и hindsight layers; проверяет exact historical versions, snapshot cuts, late-arriving evidence, temporal partial order, clock uncertainty, coverage/absence claims, consumer visibility and hindsight leakage.
- Не создаёт temporal database, event ledger, snapshot writer, replay engine, memory engine, provenance graph или decision explanation engine. Не дублирует AL-149/207 (temporal identity/ontology/intervals); AL-050/074 (provenance/persistence); AL-130 (trace/replay); AL-131 (belief revision); AL-238 (event reconstruction); AL-272-50/371 (memory/workspace); AL-335 (version compatibility); AL-336 (decision explanation); AL-360/361 (recovery/late observations); AL-367 (historical exposure); AL-373 (reactivation/update lineage). AL-374 аудитирует только cross-owner historical knowledge-state as-of reconstruction.
- Research 73: `docs/sources/73_TEMPORAL_CONTEXT_REINSTATEMENT_EPISODIC_RETRIEVAL_AND_RECONSTRUCTIVE_TIME.md`.
- EXP-287: 84 сценария, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-375 — Historical Self-Knowledge & Metamemory Claim Fidelity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-375_HISTORICAL_SELF_KNOWLEDGE_AND_METAMEMORY_CLAIM_FIDELITY_AUDIT.md`.
- 36 алгоритмов AL375.01–AL375.36; 44 инварианта INV375-01–INV375-44; 10 transient read-only projections; EXP-288 содержит 84 сценария T288-001–T288-084.
- AL-375 — read-only cross-owner audit связки исторического self-knowledge claim → точный cognitive episode → AL-374 historical knowledge layer → contemporaneous metacognitive receipt. Различает operational knowledge predicates: received/accessed/retrieved/attended/represented/belief asserted/explicit UNKNOWN/uncertainty/retrieval expectation/limitation recognition/self-performance prediction. Запрещает hindsight substitution, current-state projection, epistemic-layer promotion и необоснованное отождествление отсутствия записи с незнанием.
- Не создаёт self-model/metamemory store, introspection channel, monitoring/confidence/calibration/controller, historical store/replay, memory/retrieval engine или capability registry. Не дублирует AL-354 (general self-claim fidelity/evidence class/identity/scope/independence/calibration/version validity); AL-374 (historical as-of knowledge layers); AL-370 (monitoring-control-feedback handoff); AL-082/105/143/220/221/272-56 (canonical self-model/metacognition/runtime/uncertainty/episode owners); AL-371/372/373 (memory/workspace/availability/update lineage). AL-375 audits only the historical self-knowledge claim binding across these owners.
- Research 74: `docs/sources/74_METAMEMORY_PROSPECTIVE_RETRIEVAL_JUDGMENTS_AND_HISTORICAL_SELF_KNOWLEDGE.md`.
- EXP-288: 84 сценария, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-376 — Blind-Spot Discovery Coverage & Residual Ignorance Assurance Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-376_BLIND_SPOT_DISCOVERY_COVERAGE_AND_RESIDUAL_IGNORANCE_ASSURANCE_AUDIT.md`.
- 36 алгоритмов AL376.01–AL376.36; 44 инварианта INV376-01–INV376-44; 10 transient read-only projections; EXP-289 содержит 84 сценария T289-001–T289-084.
- AL-376 — read-only meta-audit обоснованности утверждений, что поиск слепых зон, карта незнания или покрытие компетенций достаточно полны для конкретной задачи/решения. Проверяет границы поиска и онтологии, статус каналов, разнообразие и независимость challenge-методов, common-cause зависимости, provenance/holdout, false-negative evidence, domain/time/composition shift, stopping rules и residual ignorance.
- AL-376 не создаёт unknown-unknown detector, ignorance map, coverage ledger, capability registry, red-team/challenge generator, counterexample engine, active-learning/VOI, uncertainty/calibration или transferability engine. Не дублирует AL-107 (ignorance map/structural blind spots); AL-272-27 (competency coverage/gap detection); AL-146 (uncertainty/calibration/information seeking); AL-219 (active cognition/coverage ledger); AL-250 (transferability meta-evaluation); AL-272-30 (counterexample/reconstruction); AL-354 (self-claim fidelity/independence); AL-375 (historical self-knowledge). AL-376 audits only the warrant behind bounded discovery-coverage claims.
- Research 75: `docs/sources/75_METACOGNITIVE_MEASUREMENT_UNAWARENESS_OOD_AND_RESIDUAL_IGNORANCE.md`.
- EXP-289: 84 сценария, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-377 — Prediction Error Attribution & World-Model Revision Evidence Integrity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-377_PREDICTION_ERROR_ATTRIBUTION_AND_WORLD_MODEL_REVISION_EVIDENCE_INTEGRITY_AUDIT.md`.
- 36 алгоритмов AL377.01–AL377.36; 44 инварианта INV377-01–INV377-44; 10 transient read-only projections; EXP-290 содержит 84 сценария T290-001–T290-084.
- AL-377 — read-only cross-owner audit доказательной цепочки от preregistered forecast и outcome measurement через residual/discrepancy, competing diagnosis, bounded revision proposal, governance lifecycle и independent validation.
- AL-377 не создаёт forecast/outcome engine, residual calculator, anomaly/drift/change-point detector, causal diagnosis engine, experiment/intervention runner, belief revision, world-model writer, approval/deployment/rollback engine или второе хранилище. Не дублирует AL-142 (prediction/outcome, residual, drift/anomaly, candidate model update); AL-113 (world-model state/proposal/commit); AL-131 (epistemic error localization/KnowledgeRevision); AL-145 (causal fault diagnosis/repair); AL-137 (scientific hypothesis/experiment/revision); AL-135 (multilevel causal mechanisms); AL-144 (internal computation causal provenance); AL-149/207 (temporal semantics); AL-130 and AL-050/054/074 (trace/provenance/evidence).
- Research 76: `docs/sources/76_SEQUENTIAL_CHANGE_DETECTION_PREDICTIVE_MODEL_CRITICISM_AND_REVISION_EVIDENCE.md`.
- EXP-290: 84 сценария, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-378 — Cross-Formalism Causal Query & Counterfactual Semantic Equivalence Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-378_CROSS_FORMALISM_CAUSAL_QUERY_AND_COUNTERFACTUAL_SEMANTIC_EQUIVALENCE_AUDIT.md`.
- 36 алгоритмов AL378.01–AL378.36; 44 инварианта INV378-01–INV378-44; 10 transient read-only projections; EXP-291 содержит 84 сценария T291-001–T291-084.
- AL-378 — read-only cross-owner audit точности причинных запросов, estimands, семантики вмешательств, эквивалентности SCM/potential outcomes/counterfactual simulation и границ безопасного объединения результатов.
- AL-378 не создаёт causal inference engine, identifiability solver, counterfactual simulator, model converter, transportability estimator, causal graph, query registry или equivalence engine. Не дублирует AL-327, AL-272-38/60, AL-214, AL-213, AL-249, AL-216, AL-202, AL-135 и AL-144; проверяет межсистемную семантическую совместимость и силу заявленной эквивалентности.
- Research 77: `docs/sources/77_CROSS_FORMALISM_COUNTERFACTUAL_SEMANTICS_EQUIVALENCE_AND_TRANSPORT.md`.
- EXP-291: 84 сценария, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-379 — Replication Claim Diagnosticity & Independent Evidence Accumulation Integrity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-379_REPLICATION_CLAIM_DIAGNOSTICITY_AND_INDEPENDENT_EVIDENCE_ACCUMULATION_INTEGRITY_AUDIT.md`.
- 36 алгоритмов AL379.01–AL379.36; 44 инварианта INV379-01–INV379-44; 10 transient read-only projections; EXP-292 содержит 84 сценария T292-001–T292-084.
- AL-379 — read-only cross-owner audit того, действительно ли исследования являются диагностичными независимыми проверками точного научного утверждения. Различает computational reproducibility, same-data robustness, new-data replication, generalizability и extension; проверяет происхождение новых данных, overlap участников/когорт, зависимости лабораторий/методов/инструментов/кода, pre-outcome diagnosticity, протокольные отклонения, полноту неблагоприятных результатов и границы перехода от воспроизводимого феномена к подтверждению механизма.
- AL-379 не создаёт experiment runner, preregistration manager, raw-data store, evidence graph, meta-analysis/pooling engine, dependence estimator, causal/mechanism inference engine или belief updater. Не дублирует AL-054 (evidence synthesis/dependence), AL-181/363 (falsifiability/protocol/preregistration), AL-182/050/074 (data provenance), AL-137 (scientific hypothesis/experiment/theory revision), AL-347 (traceability), AL-345 (correlated failure), AL-376 (challenge independence), AL-377 (independent validation) и AL-378 (causal query semantics).
- Research 78: `docs/sources/78_REPLICATION_DIAGNOSTICITY_INDEPENDENT_EVIDENCE_AND_MECHANISM_CONFIRMATION.md`.
- EXP-292: 84 сценария, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-380 — Mechanism Evidence Quality & Feature-Level Confirmation Integrity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-380_MECHANISM_EVIDENCE_QUALITY_AND_FEATURE_LEVEL_CONFIRMATION_INTEGRITY_AUDIT.md`.
- 36 алгоритмов AL380.01–AL380.36; 44 инварианта INV380-01–INV380-44; 10 transient read-only projections; EXP-293 содержит 89 сценариев T293-001–T293-089.
- AL-380 — read-only cross-owner audit доказательной обоснованности конкретного механистического утверждения. Проверяет, поддержаны ли необходимые сущности, свойства, активности, организация, взаимодействия, промежуточные состояния и граничные условия; сопоставляет доказательства с конкретными признаками механизма; разделяет качество метода, качество реализации и стабильность результатов; сохраняет противоречия, неизвестные признаки, симуляционные допущения и противодействующие процессы.
- AL-380 не создаёт mechanism discovery, hypothesis generation, experiment design/execution, causal identification, counterfactual simulation, evidence synthesis, mechanism transfer или belief-update engine. Не дублирует AL-272-43/38/44/39, AL-248, AL-231/263, AL-266, AL-165/135/249, AL-378/379, AL-366/369/377 и AL-050/053/054/074. Его узкая ответственность — аудит feature-level evidence quality и корректности обобщения признаков в общий механизм.
- Research 79: `docs/sources/79_MECHANISM_EVIDENCE_QUALITY_AND_FEATURE_LEVEL_CONFIRMATION.md`.
- EXP-293: 89 сценариев, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-381 — Emergent Property Attribution & Cross-Owner Composition Evidence Integrity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-381_EMERGENT_PROPERTY_ATTRIBUTION_AND_CROSS_OWNER_COMPOSITION_EVIDENCE_INTEGRITY_AUDIT.md`.
- 36 алгоритмов AL381.01–AL381.36; 44 инварианта INV381-01–INV381-44; 10 transient read-only projections; EXP-294 содержит 84 сценария T294-001–T294-084.
- AL-381 — read-only cross-owner assurance audit утверждений об эмерджентных свойствах. Проверяет тип и точную идентичность утверждения; версии компонентов, механизмов, композиций и межмасштабных отображений; сопоставимость изолированных/частичных базовых моделей; причинную атрибуцию взаимодействий; альтернативные объяснения и численные артефакты; семантику макро-/микроинтервенций; зависимость доказательств и сохранение границ утверждения при межсистемной передаче.
- AL-381 не создаёт новый механизм композиции, обнаружения эмерджентности, causal emergence metrics, multiscale modeling, self-organization, causal discovery или simulation. Он использует владельцев AL-135/165/167/168/194/203/205/216/272-43/44/47/60/327/378/380 и AL-050/053/054/074/130/131/330. Его узкая ответственность — аудит корректности атрибуции и межсистемной непрерывности эмерджентного утверждения.
- Research 80: `docs/sources/80_EMERGENT_PROPERTIES_CAUSAL_EMERGENCE_AND_COMPOSITIONAL_ATTRIBUTION.md`.
- EXP-294: 84 сценария, NOT_STARTED. Canonical owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation не выполнены. GitHub Actions/CI не запускались.

## AL-AR04-382 — Cross-Scale Intervention Realization, Execution Fidelity & Effect Attribution Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-382_CROSS_SCALE_INTERVENTION_REALIZATION_EXECUTION_FIDELITY_AND_EFFECT_ATTRIBUTION_AUDIT.md`.
- 36 algorithms AL382.01–AL382.36; 44 invariants INV382-01–INV382-44; 10 transient read-only projections; EXP-295 contains 84 scenarios T295-001–T295-084.
- AL-382 audits the downstream operational chain after AL-216 has already defined cross-scale correspondence: exact selected realization, authorization/preconditions, dispatch, delivery, execution, target-specific exposure, multidimensional fidelity, deviations/treatment versions, telemetry and outcome attribution.
- Non-duplication: AL-216 remains the canonical owner of macro/micro correspondence and realizability; AL-028/AL-356 own orchestration/execution lifecycle; AL-071/089 own authority and safety; AL-214 owns counterfactual simulation; causal owners own estimands and causal inference. AL-382 is read-only and neither authorizes nor executes operations.
- Research 81: `docs/sources/81_INTERVENTION_REALIZATION_IMPLEMENTATION_FIDELITY_AND_CROSS_SCALE_CAUSAL_ATTRIBUTION.md`.
- EXP-295: 84 scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation not performed. GitHub Actions/CI not run.

## AL-AR04-383 — Joint Intervention Strategy Identity, Temporal History & Estimand Continuity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-383_JOINT_INTERVENTION_STRATEGY_IDENTITY_TEMPORAL_HISTORY_AND_ESTIMAND_CONTINUITY_AUDIT.md`.
- 36 algorithms AL383.01–AL383.36; 44 invariants INV383-01–INV383-44; 10 transient read-only projections; EXP-296 contains 84 scenarios T296-001–T296-084.
- Read-only cross-owner audit of versioned joint-strategy identity, member multiplicity, comparator, simultaneous/overlapping/sequential/recurrent/adaptive semantics, time-indexed history, actual member exposure, cumulative-exposure definition, carryover, joint estimand and downstream claim continuity.
- Non-duplication: AL-211 owns interaction discovery; AL-135/212 own mechanism/feedback analysis; AL-214 owns counterfactual simulation and order comparisons; AL-327 owns causal estimands and identification; AL-382 owns member-level execution fidelity. AL-383 only audits identity/history/estimand continuity.
- Research 82: `docs/sources/82_JOINT_INTERVENTION_STRATEGIES_TIME_VARYING_TREATMENTS_INTERACTION_SCALES_AND_INTERFERENCE.md`.
- EXP-296: 84 scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation not performed. GitHub Actions/CI not run.


## AL-AR04-384 — Causal Strategy Adaptation, Sequential Decision History & Policy Revision Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-384_CAUSAL_STRATEGY_ADAPTATION_SEQUENTIAL_DECISION_HISTORY_AND_POLICY_REVISION_INTEGRITY_AUDIT.md`.
- 36 algorithms AL384.01–AL384.36; 44 invariants INV384-01–INV384-44; 10 transient read-only projections; EXP-297 contains 84 scenarios T297-001–T297-084.
- Research 83: `docs/sources/83_ADAPTIVE_POLICIES_SEQUENTIAL_DECISIONS_AS_OF_INFORMATION_AND_REVISION_INTEGRITY.md`.
- EXP-297: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.
- Scope: cross-owner audit of policy version at decision time, as-of information availability, temporal leakage, sequential history, overrides, prospective policy activation, in-flight trajectories, revision evidence cutoffs and evaluation partition integrity. No policy learning, causal estimation, execution, authorization or second event store.


## AL-AR04-385 — Causal Policy Evaluation, Counterfactual Policy Comparison & Adaptive Strategy Generalization Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-385_CAUSAL_POLICY_EVALUATION_COUNTERFACTUAL_POLICY_COMPARISON_AND_ADAPTIVE_STRATEGY_GENERALIZATION_AUDIT.md`.
- 36 algorithms AL385.01–AL385.36; 44 invariants INV385-01–INV385-44; 10 transient read-only projections; EXP-298 contains 84 scenarios T298-001–T298-084.
- Research 84: `docs/sources/84_OFF_POLICY_EVALUATION_COMPARATIVE_POLICY_EVIDENCE_EXTERNAL_VALIDATION_AND_GENERALIZATION_LIMITS.md`.
- Scope: read-only audit of comparative causal/adaptive policy claims, evaluation-regime interpretation, comparator/estimand alignment, off-policy support and identification receipts, uncertainty, adaptive selection/multiplicity, holdout independence, external validation and bounded generalization. No causal/OPE estimator, counterfactual simulator, transferability estimator, policy ranking, optimizer or deployment authority.
- Non-duplication: reuse AL-214, AL-249/250/350, AL-327, AL-378/379/376/377 and AL-383/384 owner receipts; no duplicate engines or stores.
- EXP-298: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-386 — Evidence-to-Decision Governance & Deployment Transition Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-386_EVIDENCE_TO_DECISION_GOVERNANCE_AND_DEPLOYMENT_TRANSITION_INTEGRITY_AUDIT.md`.
- 36 algorithms AL386.01–AL386.36; 44 invariants INV386-01–INV386-44; 10 transient read-only projections; EXP-299 contains 84 scenarios T299-001–T299-084.
- Research 85: `docs/sources/85_EVIDENCE_TO_DECISION_GOVERNANCE_HUMAN_OVERSIGHT_AND_DEPLOYMENT_LIFECYCLE.md`.
- Scope: read-only audit from exact evidence/scope/risk review through decision-rights, human-decision binding, separate operational permit/admission, observed transition, monitoring, stop/rollback and post-deployment review.
- Strict non-duplication: AL-257 remains canonical for signed human decisions; AL-256/258/259 for admission/controlled replay/verification; AL-071/089 for authority and safety; AL-330 for governed knowledge/model revision; AL-028/356 for orchestration/execution; AL-382 for realization; AL-329/370 for monitoring; AL-130/182 for provenance/ledger. AL-386 issues no approval, permit or deployment action.
- EXP-299: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-387 — Experience-to-Knowledge Admission & Consequence Learning Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-387_EXPERIENCE_TO_KNOWLEDGE_ADMISSION_AND_CONSEQUENCE_LEARNING_INTEGRITY_AUDIT.md`.
- 36 algorithms AL387.01–AL387.36; 44 invariants INV387-01–INV387-44; 10 transient read-only projections; EXP-300 contains 84 scenarios T300-001–T300-084.
- Research 86: `docs/sources/86_TEMPORAL_CREDIT_ASSIGNMENT_CAUSAL_EXPERIENCE_LEARNING_AND_PERFORMATIVE_FEEDBACK.md`.
- Scope: read-only audit of episode identity, action/exposure, delayed and unintended outcomes, prediction/outcome alignment, temporal credit ambiguity, causal claim boundaries, evidence independence, generalization limits and routing of experience-derived candidates to canonical knowledge owners.
- Strict non-duplication: AL-370 owns metacognitive control/feedback handoff; AL-382 owns actual intervention realization/fidelity; AL-327/214 own causal identification/counterfactual simulation; AL-131 owns belief revision; AL-243 owns candidate extraction/admission/World Model projection; AL-245 owns memory consolidation; AL-330 owns governed revision; AL-374/375 own historical as-of knowledge/self-knowledge; AL-367 owns downstream correction obligations. AL-387 admits no knowledge and updates no memory, belief, model or policy.
- EXP-300: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-388 — Counterfactual Past Reconstruction, Regret Reasoning & Source-Separation Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-388_COUNTERFACTUAL_PAST_RECONSTRUCTION_REGRET_REASONING_AND_SOURCE_SEPARATION_INTEGRITY_AUDIT.md`.
- 36 algorithms AL388.01–AL388.36; 44 invariants INV388-01–INV388-44; 10 transient read-only projections; EXP-301 contains 84 scenarios T301-001–T301-084.
- Research 87: `docs/sources/87_EPISODIC_COUNTERFACTUAL_THINKING_CONSTRUCTIVE_MEMORY_SOURCE_MONITORING_HINDSIGHT_AND_REGRET.md`.
- Scope: read-only audit of factual episode anchoring, decision-time vs hindsight information, alternative branch identity/mutations, baseline and simulation provenance, observed vs hypothetical outcomes, regret semantics, source monitoring and safe transfer of lessons to future planning.
- Strict non-duplication: AL-214 owns counterfactual world construction/simulation; AL-218 owns counterfactual memory/source monitoring/consolidation; AL-378 owns cross-formalism semantic equivalence; AL-327 owns causal estimands/identification; AL-387 owns consequence and experience-to-knowledge audit; AL-386 owns evidence-to-decision governance. AL-388 does not simulate, calculate regret, rewrite memory, revise beliefs or choose actions.
- EXP-301: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-389 — Episodic Future Simulation, Prospective Self-Continuity & Intention Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-389_EPISODIC_FUTURE_SIMULATION_PROSPECTIVE_SELF_CONTINUITY_AND_INTENTION_INTEGRITY_AUDIT.md`.
- 36 algorithms AL389.01–AL389.36; 44 invariants INV389-01–INV389-44; 10 transient read-only projections; EXP-302 contains 84 scenarios T302-001–T302-084.
- Research 88: `docs/sources/88_EPISODIC_FUTURE_THINKING_PROSPECTION_PROSPECTIVE_MEMORY_AND_SELF_CONTINUITY.md`.
- Scope: read-only audit of prospective episode identity, future-mode separation (simulation/prediction/intention/plan), projected self-state and capability evidence, temporal commitments, prospective triggers, actualization and discrepancy lineage.
- Canonical owners remain AL-222 (goals/intentions/planning/execution), AL-221 (self-model/capabilities), AL-247 (world model/prediction/rollouts), AL-234 (alternative future scenarios), AL-141 (control/action feedback), AL-105/370 (metacognition/handoff), AL-218 (memory/prospective-memory lifecycle), AL-387 (consequence evidence) and AL-388 (counterfactual past). AL-389 consumes receipts; it does not simulate, predict, plan, commit, remember, self-modify or authorize.
- EXP-302: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-390 — Cognitive Architecture Evolution Identity, Component Lineage & Capability Continuity Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-390_COGNITIVE_ARCHITECTURE_EVOLUTION_IDENTITY_COMPONENT_LINEAGE_AND_CAPABILITY_CONTINUITY_INTEGRITY_AUDIT.md`.
- 36 algorithms AL390.01–AL390.36; 44 invariants INV390-01–INV390-44; 10 transient read-only projections; EXP-303 contains 84 scenarios T303-001–T303-084.
- Research 89: `docs/sources/89_EVOLUTIONARY_IDENTITY_SELF_MODELING_SOFTWARE_EVOLUTION_AND_LIFELONG_ADAPTATION.md`.
- Scope: read-only audit of component and capability lineage across exact versioned snapshots, including one-to-one evolution, rename, split, merge, replacement, deprecation, removal, migration semantics, evidence invalidation, regression, rollback lineage and continuity claims.
- Canonical owners remain AL-143 (operational self-model/capability registry/runtime introspection), AL-221 (unified self-model/capability envelope), AL-330 (governed revisions/change impact), AL-217 (causal world-model evolution), AL-129 (branch reconciliation/merge), AL-130/182 (immutable provenance), AL-257/258/259 (approval/execution/verification), AL-354/375 (self-claim and historical self-knowledge), AL-356 (execution conformance), AL-367 (downstream correction). AL-390 consumes receipts and does not mutate canonical state, migrate, deploy, test or rollback.
- EXP-303: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-391 — Cross-Domain Competence Transfer, Generalization & Applicability-Boundary Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-391_CROSS_DOMAIN_COMPETENCE_TRANSFER_GENERALIZATION_AND_APPLICABILITY_BOUNDARY_INTEGRITY_AUDIT.md`.
- 36 algorithms AL391.01–AL391.36; 44 invariants INV391-01–INV391-44; 10 transient read-only projections; EXP-304 contains 84 scenarios T304-001–T304-084.
- Research 90: negative transfer, domain generalization, analogical mapping, heterogeneous transfer and cross-domain competence.
- Scope: read-only audit of a specific source-to-target competence transfer claim, including atomic transfer-object decomposition, source-target mapping, assumption disposition, target evidence independence, baseline comparability, negative/null/inconclusive transfer, adaptation boundaries, safety and exact claim scope.
- Non-duplication: AL-249 owns causal mechanism transportability; AL-250 owns transfer estimator meta-evaluation and calibration; AL-243 owns learning/admission; AL-330 owns governed revisions; AL-143/221 own capability registry and competence envelope; AL-248 owns experiment design; AL-380 owns mechanistic feature evidence. AL-391 consumes their receipts and does not score, learn, adapt, test, experiment, admit, execute or update canonical state.
- EXP-304: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-392 — Compositional Competence, Skill Interaction & Joint Validity Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-392_COMPOSITIONAL_COMPETENCE_SKILL_INTERACTION_AND_JOINT_VALIDITY_INTEGRITY_AUDIT.md`.
- 36 algorithms AL392.01–AL392.36; 44 invariants INV392-01–INV392-44; 10 transient read-only projections; EXP-305 contains 84 scenarios T305-001–T305-084.
- Research 91: compositionality, systematic generalization, structure/content binding, assume-guarantee contracts and joint-system validity.
- Scope: read-only audit that evidence for an exact composite competence is genuinely joint rather than a collection of isolated component results; checks versioned topology, interface semantics, dependencies, ordering/concurrency, state, timing, resources, failure propagation, pairwise/higher-order interactions, composition-level validation, uncertainty and claim scope.
- Non-duplication: AL-121 owns composition construction/contracts/formal verification; AL-125 and AL-272-33 own algorithm synthesis; AL-272-47 owns multiscale model coupling; AL-211/135/212 own interaction analysis; AL-381 owns emergence attribution; AL-358 owns goal/plan portfolio coherence; AL-391 owns cross-domain transfer. AL-392 consumes their receipts and does not construct, verify, estimate, execute, learn, admit or authorize.
- EXP-305: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-393 — Cognitive Overload, Graceful Degradation & Recovery Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-393_COGNITIVE_OVERLOAD_GRACEFUL_DEGRADATION_AND_RECOVERY_INTEGRITY_AUDIT.md`.
- 36 algorithms AL393.01–AL393.36; 44 invariants INV393-01–INV393-44; 10 transient read-only projections; EXP-306 contains 84 scenarios T306-001–T306-084.
- Research 92: cognitive overload, task interruption/resumption, working-memory load, prospective goal encoding, dynamic context reconstruction and feedback-driven overload management.
- Scope: read-only audit of cross-owner resilience under resource pressure: truthful degradation, critical-obligation continuity, deferred work and recovery debt, checkpoint/side-effect evidence, resume/reconstruction/restart distinction, dependency health and bounded recovery claims.
- Canonical owners remain AL-109/111/112/128/219/246/272-35/272-36, runtime orchestration, AL-222/272-34, AL-121, AL-143/221 and provenance owners. AL-393 does not schedule, allocate, interrupt, checkpoint, resume, recover or update capabilities.
- EXP-306: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-394 — Perceptual Evidence-to-World-State Admission Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-394_PERCEPTUAL_EVIDENCE_TO_WORLD_STATE_ADMISSION_INTEGRITY_AUDIT.md`.
- 36 algorithms AL394.01–AL394.36; 44 invariants INV394-01–INV394-44; 10 transient read-only projections; EXP-307 contains 84 scenarios T307-001–T307-084.
- Research 93: multisensory causal inference, common-cause versus independent-source hypotheses, reliability-weighted integration, temporal binding and uncertainty about causal structure.
- Scope: read-only cross-owner audit of the chain from sensory observation and modality binding through percept, belief revision and canonical world-state admission. Checks source independence, clock/frame identity, calibration applicability, observation/inference separation, uncertainty, contradictions, validity and downstream exposure.
- Canonical owners remain AL-114/115/116/173, AL-097/113, AL-149/207, AL-343/352/353/355/369 and evidence/provenance owners. AL-394 does not perceive, fuse, track, calibrate, revise beliefs or update the world model.
- EXP-307: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-395 — Action-Conditioned Sensory Origin & Reafference/Exafference Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-395_ACTION_CONDITIONED_SENSORY_ORIGIN_REAFFERENCE_EXAFFERENCE_AND_AGENCY_EVIDENCE_INTEGRITY_AUDIT.md`.
- 36 algorithms AL395.01–AL395.36; 44 invariants INV395-01–INV395-44; 10 transient read-only projections; EXP-308 contains 84 scenarios T308-001–T308-084.
- Research 94: corollary discharge/efference copy, reafference/exafference, predictive sensing, sensory prediction and theories of agency.
- Scope: read-only audit of action-to-sensation correspondence: actor/action identity, command versus realized movement, preregistered sensory prediction, actual observation, self-generated/external/mixed/passive/other-actor/unknown origin, attenuation lineage and downstream claim exposure.
- Canonical owners remain AL-173/185/181/182/183, AL-141, AL-114/115/116, AL-394, AL-377 and AL-382. AL-395 does not control action, generate forward models, calculate residuals, filter sensory input, update body schema or claim subjective agency.
- EXP-308: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-396 — Sensor Acquisition Scheduling, Temporal Coverage & Sampling Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-396_SENSOR_ACQUISITION_SCHEDULING_TEMPORAL_COVERAGE_AND_SAMPLING_INTEGRITY_AUDIT.md`.
- 36 algorithms AL396.01–AL396.36; 44 invariants INV396-01–INV396-44; 10 transient read-only projections; EXP-309 contains 84 scenarios T309-001–T309-084.
- Research 95: active perception, active SLAM, periodic/event-triggered sampling, asynchronous multi-rate sensing, clock synchronization and sampling/aliasing assumptions.
- Scope: read-only audit from declared sensor acquisition contract through reservation, applied device configuration, realized sampling/event behavior, timestamped acquisition, delivery, consumption and temporal coverage.
- Canonical owners remain AL-172/069/096/364, AL-111/128/272-35, AL-114, AL-149/207, AL-361, AL-394 and AL-395. AL-396 does not choose, schedule, configure, acquire, process, synchronize or fuse sensor data.
- EXP-309: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-397 — Sensor Self-Test, Diagnostic Coverage & Latent-Fault Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-397_SENSOR_SELF_TEST_DIAGNOSTIC_COVERAGE_AND_LATENT_FAULT_INTEGRITY_AUDIT.md`.
- 36 algorithms AL397.01–AL397.36; 44 invariants INV397-01–INV397-44; 10 transient read-only projections; EXP-310 contains 84 scenarios T310-001–T310-084.
- Research 96: IEC 61508 diagnostic coverage concepts, ISO 13849 diagnostic coverage, latent-fault detection, proof testing, BIST limitations, redundancy and common-cause failure.
- Scope: read-only audit of whether sensor self-test and diagnostic coverage claims map to explicit failure modes, test stimulus/observation paths, valid preconditions, execution evidence, test intervals, latent-fault limitations and fault-reaction lineage.
- Canonical owners retain sensor qualification/calibration (AL-114/173), perceptual admission (AL-394), acquisition coverage (AL-396), general fault diagnosis/repair (AL-145), authority and safety decisions. AL-397 does not execute tests, inject faults, calibrate, repair, certify or grant operational permission.
- EXP-310: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-398 — Multi-Sensor Redundancy, Voting Semantics & Disagreement Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-398_MULTISENSOR_REDUNDANCY_VOTING_SEMANTICS_AND_DISAGREEMENT_INTEGRITY_AUDIT.md`.
- 36 algorithms AL398.01–AL398.36; 44 invariants INV398-01–INV398-44; 10 transient read-only projections; EXP-311 contains 84 scenarios T311-001–T311-084.
- Research 97: IEC 61508-6 common-cause modeling, IEC 61508-2 and ISO 13849 diagnostic coverage, redundant sensor dependability, 1oo2/1oo2D/2oo3/M-out-of-N semantics, correlated failures and diverse redundancy.
- Scope: read-only audit of declared multi-sensor redundancy and voter contracts: truth table, input eligibility, stale/invalid/abstaining states, quorum, tie, timing, common-cause assumptions, disagreement preservation and downstream claim scope.
- Non-duplication: AL-115 retains multisensory fusion/source segregation; AL-233 retains general dependency graphs and minimal cut sets; AL-345 retains cross-model shared-cause diagnosis; AL-397 retains sensor diagnostic coverage. AL-398 does not implement a voter, fuse data, diagnose faults, reconfigure channels, authorize action or certify safety.
- EXP-311: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-399 — Sensor Channel Lifecycle, Requalification & Return-to-Service Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-399_SENSOR_CHANNEL_LIFECYCLE_REQUALIFICATION_AND_RETURN_TO_SERVICE_INTEGRITY_AUDIT.md`.
- 36 algorithms AL399.01–AL399.36; 44 invariants INV399-01–INV399-44; 10 transient read-only projections; EXP-312 contains 84 scenarios T312-001–T312-084.
- Research 98: IEC 61511 maintenance/bypass/operation requirements, lifecycle guidance, change management, revalidation after maintenance/replacement, bypass indication and compensating measures.
- Scope: read-only audit of sensor-channel identity and lifecycle from fault suspicion/isolation/bypass through maintenance, repair/replacement, requalification, authority, realized consumer re-entry and first fresh post-event observations.
- Non-duplication: AL-396 owns acquisition/sampling/source substitution; AL-397 owns diagnostic coverage and diagnostic restoration; AL-361 owns source epoch bridging and first fresh evidence; AL-398 owns voter semantics and per-event input eligibility; AL-145 owns diagnosis and repair governance; AL-360 owns cognitive/runtime re-entry.
- AL-399 does not isolate, repair, calibrate, reconfigure, requalify, authorize or return a live channel to service.
- EXP-312: 84 scenarios, all NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-400 — Measurement Validity Envelope, Operating-Domain Applicability & Out-of-Domain Claim Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-400_MEASUREMENT_VALIDITY_ENVELOPE_OPERATING_DOMAIN_APPLICABILITY_AND_OUT_OF_DOMAIN_CLAIM_INTEGRITY_AUDIT.md`.
- 36 algorithms AL400.01–AL400.36; 44 invariants INV400-01–INV400-44; 10 transient read-only projections; EXP-313 contains 84 scenarios T313-001–T313-084.
- Research 99: JCGM GUM measurement models and uncertainty; NIST TN 1297 uncertainty components/covariance/reporting; NIST sensor handbook; sensor dynamic response and environmental influence; Vaisala performance specifications; ASHRAE uncertainty sources.
- Scope: read-only audit that exact observation and claim are within the evidenced physical, performance, calibration, model-validation and task applicability domains under actual operating conditions.
- Non-duplication: AL-114 owns sensor profile, calibration inputs, signal quality and measurement uncertainty; AL-173 owns embodiment mapping/calibration and physical validity envelopes; AL-210 owns construct validity/invariance; AL-331 owns evaluation instrument comparability; AL-396 owns sampling; AL-398 owns voter semantics; AL-399 owns channel lifecycle. AL-400 reconciles applicability without recalculating or updating any owner model.
- Critical distinctions: device survival limit ≠ measurement performance domain ≠ calibration domain ≠ validated model domain ≠ task/claim applicability. Static calibration ≠ dynamic validity. In-range ≠ accurate, linear or sufficiently resolved. Unknown ≠ invalid; not-characterized ≠ valid.
- AL-400 preserves out-of-domain observations, does not silently extrapolate or discard data, and does not calibrate, correct, filter, calculate uncertainty or authorize operation.
- EXP-313: 84 authored scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-401 — Measurement Decision-Rule, Conformity-Risk & Guard-Band Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-401_MEASUREMENT_DECISION_RULE_CONFORMITY_RISK_AND_GUARD_BAND_INTEGRITY_AUDIT.md`.
- 36 algorithms AL401.01–AL401.36; 44 invariants INV401-01–INV401-44; 10 transient read-only projections; EXP-314 contains 84 scenarios T314-001–T314-084.
- Research 100: JCGM 106:2012 conformity assessment and measurement decision risk; JCGM GUM-1:2023; JCGM 101/102 distribution propagation; Eurachem 2021 compliance assessment; ILAC-G8 decision rules.
- Scope: read-only audit that a measurement-based conformity decision is bound to the exact requirement, measurement, uncertainty, AL-400 validity receipt, declared decision rule, risk allocation and authorized decision scope.
- Distinctions: tolerance limits != acceptance limits; simple acceptance != zero risk; guarded acceptance trades consumer and producer risk; specific item risk != global/process risk; coverage factor != universal coverage probability.
- Owners: AL-114/186 measurement uncertainty; AL-400 physical measurement applicability; AL-107 uncertainty governance; AL-080 decision principles; AL-386 authority/risk acceptance; AL-340 provenance; AL-343 representation continuity. AL-401 does not calculate uncertainty/risk, select rules, set guard bands, accept risk or release items.
- EXP-314: 84 authored scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-402 — Manufacturing Process Stability, Capability & Performance Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-402_MANUFACTURING_PROCESS_STABILITY_CAPABILITY_AND_PERFORMANCE_INTEGRITY_AUDIT.md`.
- 36 algorithms AL402.01–AL402.36; 44 invariants INV402-01–INV402-44; 10 transient read-only projections; EXP-315 contains 84 scenarios T315-001–T315-084.
- Research 101: NIST/SEMATECH Engineering Statistics Handbook; ISO 22514-1, ISO 22514-2:2026, ISO 22514-5/-6/-7/-8 and ISO/TR 22514-9.
- Scope: read-only audit of manufacturing-process stability, capability and performance claims; exact process/characteristic/stratum/time-window, sampling, measurement applicability, distribution/model assumptions, process epochs and authority.
- Core distinctions: unit conformity != process stability != process capability != process performance; control limits != specification limits; machine performance != complete process capability; statistical stability != dynamical/control-loop stability.
- Owners: AL-400 measurement applicability; AL-401 conformity decision rules; AL-114/186 measurement-system and uncertainty; AL-064 knowledge drift; AL-204 dynamical stability; AL-272.48 control systems; AL-386 authority. AL-402 does not calculate indices/control limits, change process, stop production or release products.
- EXP-315: 84 authored scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-403 — Manufacturing Nonconformance Genealogy, Containment Scope & Corrective-Action Effectiveness Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-403_MANUFACTURING_NONCONFORMANCE_GENEALOGY_CONTAINMENT_AND_CORRECTIVE_ACTION_EFFECTIVENESS_INTEGRITY_AUDIT.md`.
- 36 algorithms AL403.01–AL403.36; 44 invariants INV403-01–INV403-44; 10 transient read-only projections; EXP-316 contains 84 scenarios T316-001–T316-084.
- Research 102: ISO/IAF Auditing Practices Group nonconformity review/closing guidance; ISO 9001 nonconforming-output and corrective-action themes; GS1 EPCIS/Global Traceability; FDA CAPA inspection guidance.
- Scope: read-only audit of manufacturing nonconformance identity, event-backed product/material genealogy, affected vs potentially affected vs unknown population, containment authorization/execution/verification, disposition/concession, correction verification, corrective-action implementation and effectiveness/recurrence evidence.
- Canonical boundaries: AL-145/327/380 own causal diagnosis and mechanism evidence; AL-382/383/385 own intervention/effect/policy analysis; AL-400/401/402 own measurement/conformity/process-statistics evidence; AL-386 retains decision authority. AL-403 does not operate MES/QMS/ERP, quarantine/release product, classify defects, infer causes, issue recall or close CAPA.
- EXP-316: 84 authored scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-404 — Manufacturing Engineering Configuration Baseline & Release Concordance Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-404_MANUFACTURING_ENGINEERING_CONFIGURATION_BASELINE_AND_RELEASE_CONCORDANCE_INTEGRITY_AUDIT.md`.
- 36 algorithms AL404.01–AL404.36; 44 invariants INV404-01–INV404-44; 10 transient read-only projections; EXP-317 contains 84 scenarios T317-001–T317-084.
- Research 103: ISO 10007:2017 configuration management; ASME Y14.35-2025 engineering product-definition dataset revision practices; ISO 9001 design/development change-control principles.
- Scope: read-only audit of approved configuration baselines, artifact revision/fingerprint/effectivity, engineering/manufacturing/service BOM concordance, CAD/drawing/PMI/specification, routing/work instructions, NC/CAM/robot/PLC/firmware, tooling, inspection plans and as-designed through as-maintained lifecycle configuration.
- Canonical boundaries: AL-330 owns governed change lifecycle; AL-355/065/272-76 own generic dependency impact; AL-066 owns change transactions/consistency; AL-367 owns downstream knowledge exposure; AL-403 owns manufacturing nonconformance lifecycle. AL-404 consumes their receipts and does not approve changes, edit/release artifacts, operate PLM/ERP/MES or authorize production.
- EXP-317: 84 authored scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-405 — Manufacturing Process Plan, Resource Feasibility & Execution Readiness Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-405_MANUFACTURING_PROCESS_PLAN_RESOURCE_FEASIBILITY_AND_EXECUTION_READINESS_INTEGRITY_AUDIT.md`.
- 36 algorithms AL405.01–AL405.36; 44 invariants INV405-01–INV405-44; 10 transient read-only projections; EXP-318 contains 84 scenarios T318-001–T318-084.
- Research 104: ISO 14649-10 general NC process data; ISO/TS 14649-201 machine-tool resource data; ISO 23247 manufacturing digital-twin framework (including 2026 Parts 5 and 6); public DoD producibility guide and NIST Smart Manufacturing Systems Test Bed.
- Scope: read-only audit of a specific process plan's operation graph, workpiece-state continuity, machine/resource envelope compatibility, material/blank, tooling/fixture/setup, NC/CAM/postprocessor/controller, process parameters, personnel, facility/utilities, inspection readiness, quality holds, resource concurrency and snapshot freshness.
- Ownership: AL-027 plans; AL-028 dispatches and coordinates runtime; AL-242 owns operations research/resource optimization; AL-402 owns statistical process capability; AL-403 owns quality holds/nonconformance; AL-404 owns engineering configuration. AL-405 consumes their evidence and cannot plan, optimize, reserve, dispatch, actuate or authorize production.
- EXP-318: 84 authored scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-406 — Manufacturing Physical-Model Applicability, Process Regime & Transformation Evidence Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-406_MANUFACTURING_PHYSICAL_MODEL_APPLICABILITY_AND_TRANSFORMATION_EVIDENCE_INTEGRITY_AUDIT.md`.
- 36 algorithms AL406.01–AL406.36; 44 invariants INV406-01–INV406-44; 10 transient read-only projections; EXP-319 contains 84 scenarios T319-001–T319-084.
- Research 105: NASA-STD-7009B model/simulation credibility; NIST additive-manufacturing model validation; NIST inverse machining shear-stress estimation; ISO 23247 manufacturing digital-twin framework and 2026 composition part.
- Scope: read-only audit of physical-model applicability to an exact manufacturing intended use, product feature, material lot/state, operation, machine/setup, process regime, initial/boundary conditions, model domain, validation evidence, observation operator, metrology uncertainty and physical transformation claims.
- Non-duplication: AL-136/140/215 own physical modeling/laws/constitutive reasoning; AL-200 owns multi-fidelity simulation and experiment calibration; AL-272-44 owns generic model construction and V&V; AL-327 owns causal discovery; AL-380 owns mechanism-feature evidence. AL-406 consumes these owner contracts; it does not implement a physics engine or solver.
- AL-402 remains process capability owner; AL-403 quality holds; AL-404 product baseline; AL-405 process plan/resource readiness; AL-386 authority.
- EXP-319: 84 authored scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-407 — Manufacturing Material-State History & Property-Evidence Continuity Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-407_MANUFACTURING_MATERIAL_STATE_HISTORY_AND_PROPERTY_EVIDENCE_CONTINUITY_INTEGRITY_AUDIT.md`.
- 36 algorithms AL407.01–AL407.36; 44 invariants INV407-01–INV407-44; 10 transient read-only projections; EXP-320 contains 84 scenarios T320-001–T320-084.
- Research 106: NIST structural metrology and AM Bench phase-evolution measurements; ISO 6892-1 tensile method; ISO 6507-1 Vickers hardness method; ASM heat-treatment references.
- Scope: read-only audit of material identity, state snapshots, state-changing event continuity, specimen extraction lineage, property test scope, spatial/temporal representativeness, uncertainty and historical-versus-current property evidence across manufacturing operations.
- Non-duplication: AL-140 owns physical state/material constitutive reasoning; AL-136/215 physical models and laws; AL-200 simulation/experiment evidence; AL-403 material genealogy and nonconformance traceability; AL-406 physical-model applicability. AL-407 consumes these owner records and audits state/property evidence continuity; it does not calculate metallurgy, create genealogy, predict properties or certify material.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-408 — Manufacturing Damage-Indication, Inspection-Capability & Progression-Evidence Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-408_MANUFACTURING_DAMAGE_INDICATION_INSPECTION_CAPABILITY_AND_PROGRESSION_EVIDENCE_INTEGRITY_AUDIT.md`.
- 36 algorithms AL408.01–AL408.36; 44 invariants INV408-01–INV408-44; 10 transient read-only projections; EXP-321 contains 84 scenarios T321-001–T321-084.
- Research 107: ASTM E647-24 fatigue crack-growth testing; ISO 12108:2018 and 2026 draft ISO/DIS 12108; NASA-STD-5019 fracture control; NASA fatigue crack-growth/POD laboratory; UK HSE NDT guidance; NIST stress-corrosion crack research.
- Scope: read-only audit of inspection target/execution identity, NDT capability and POD evidence, realized coverage, raw-data provenance, indication registration/sizing uncertainty, repeat-inspection correspondence, apparent damage progression and intervening load/environment/repair history.
- Non-duplication: AL-145/327 own causal diagnosis and mechanism discovery; AL-380 owns feature-level mechanism evidence; AL-403/407 own genealogy and material-state continuity; AL-114/186/400 own metrology and applicability; AL-386 retains authority. AL-408 does not calculate crack growth, remaining life, fitness-for-service or inspection intervals.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-409 — Manufacturing Structural Integrity, Load-Path & Failure-Resistance Evidence Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-409_MANUFACTURING_STRUCTURAL_INTEGRITY_LOAD_PATH_AND_FAILURE_RESISTANCE_EVIDENCE_INTEGRITY_AUDIT.md`.
- 36 algorithms AL409.01–AL409.36; 46 invariants INV409-01–INV409-46; 10 transient read-only projections; EXP-322 contains 84 scenarios T322-001–T322-084.
- Research 108: NASA-STD-7009B; NASA-HDBK-7009B (2026); NASA-STD-5001B with Change 3; ISO 2394:2015 (confirmed 2026); JRC Eurocode stability worked examples.
- Scope: read-only audit of exact structural configuration, assessment boundary, load-case provenance, load-path continuity, member response, joint/contact evidence, imperfections/residual state, local/global stability, deformation, model credibility and experimental correlation.
- Non-duplication: AL-403/404 own genealogy/configuration; AL-405 manufacturing sequence; AL-406 model applicability; AL-407 material state; AL-408 damage/NDT; AL-200/272 model and V&V; AL-136/140/215 physical models; AL-386 authority. AL-409 does not solve FEA, calculate capacity/safety factors, predict failure or authorize operation.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-410 — Manufacturing Structural Failure Modes, Damage Tolerance & Limit-State Evidence Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-410_MANUFACTURING_STRUCTURAL_FAILURE_MODES_DAMAGE_TOLERANCE_AND_LIMIT_STATE_EVIDENCE_INTEGRITY_AUDIT.md`.
- 36 algorithms AL410.01–AL410.36; 45 invariants INV410-01–INV410-45; 10 transient read-only projections; EXP-323 contains 84 authored scenarios T323-001–T323-084.
- Research 109: NASA-STD-5019A with Change 4 (active record; revalidated 2025); NASA-STD-5009C NDE/POD; ASTM E1820-23 fracture toughness method (verify current edition before project adoption).
- Scope: read-only audit of declared failure-mode coverage, limit-state criteria, fatigue/fracture/degradation evidence, damage-tolerance strategy, assumed flaw basis, inspection/POD linkage, residual resistance, repairs, proof tests, reliability/margin provenance and reassessment triggers.
- Non-duplication: AL-407 owns material state; AL-408 owns NDT/POD and indication progression; AL-409 owns structure/load path/stability/model-test evidence; AL-145/327/345/380 own causal/mechanism reasoning; AL-386 retains authority. AL-410 does not discover modes, calculate fatigue/fracture/crack growth/residual strength/reliability, perform fitness-for-service or authorize operation.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-411 — Engineering Assurance Case & Independent Evidence Review Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-411_ENGINEERING_ASSURANCE_CASE_AND_INDEPENDENT_EVIDENCE_REVIEW_INTEGRITY_AUDIT.md`.
- 36 algorithms AL411.01–AL411.36; 46 invariants INV411-01–INV411-46; 10 transient read-only projections; EXP-324 contains 84 authored scenarios T324-001–T324-084.
- Research 110: ISO/IEC/IEEE 15026-2:2022 (assurance-case structure/terminology; not a content-quality certification); GSN Standard Working Group portal; NASA safety assurance case guidance.
- Scope: read-only audit of claim/argument/evidence/context/assumption/warrant/defeater structure, provenance, applicability, independence, counterevidence, requirement coverage, review findings, lifecycle changes and decision authority.
- Non-duplication: AL-407–410 own domain evidence; AL-411 audits the integrated assurance case; AL-386 retains risk acceptance and operational authority. AL-411 does not prove physical truth, certify compliance, calculate risk or authorize operation.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-412 — Asset Lifecycle, Operational Monitoring & Evidence Feedback Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-412_ASSET_LIFECYCLE_OPERATIONAL_MONITORING_AND_EVIDENCE_FEEDBACK_INTEGRITY_AUDIT.md`.
- 36 algorithms AL412.01–AL412.36; 47 invariants INV412-01–INV412-47; 10 transient read-only projections; EXP-325 contains 84 authored scenarios T325-001–T325-084.
- Research 111: ISO/IEC/IEEE 15288:2023 (tailorable lifecycle process framework); ISO 55000:2024 (asset-management principles); ISO 17359:2018 (condition-monitoring programme guidance); NASA technical-data management guidance.
- Scope: read-only lifecycle event integrity, configuration reconstruction, monitoring data quality, model-observation discrepancy, maintenance/repair genealogy, change impact and evidence feedback.
- Non-duplication: AL-407–410 own domain evidence; AL-411 owns integrated assurance-case integrity; AL-412 owns chronological lifecycle and operational feedback. AL-386 retains risk acceptance and operational authority.
- AL-412 does not diagnose root cause, calculate remaining life, prescribe maintenance, approve repair or authorize return to service.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-413 — Evidence-Grounded Knowledge Evolution, Hypothesis Learning & Transfer Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-413_EVIDENCE_GROUNDED_KNOWLEDGE_EVOLUTION_HYPOTHESIS_LEARNING_AND_TRANSFER_INTEGRITY_AUDIT.md`.
- 36 algorithms AL413.01–AL413.36; 48 invariants INV413-01–INV413-48; 10 transient read-only projections; EXP-326 contains 84 authored scenarios T326-001–T326-084.
- Research 112: W3C PROV-O and PROV Primer; NIST AI RMF 1.0; ISO 30401:2018 and status of ISO/FDIS 30401:2026.
- Scope: source-grounded knowledge acquisition, epistemic typing, concept/rule/procedure formation, hypothesis testing, versioned revision, applicability boundaries, cross-domain transfer and dependency impact.
- Non-duplication: AL-407–410 retain domain evidence; AL-411 assurance-case integrity; AL-412 lifecycle feedback; AL-413 general knowledge evolution and transfer proposals.
- AL-413 does not self-modify production systems, self-certify high-consequence knowledge, establish universal truth or autonomously approve cross-domain transfer.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-414 — Semantic Understanding, Contextual Meaning & Compositional Reasoning

- Architecture: `docs/architecture/00AR-04_AL-AR04-414_SEMANTIC_UNDERSTANDING_CONTEXTUAL_MEANING_AND_COMPOSITIONAL_REASONING.md`.
- 36 algorithms AL414.01–AL414.36; 49 invariants INV414-01–INV414-49; 10 transient read-only projections; EXP-327 contains 84 authored scenarios T327-001–T327-084.
- Research 113: W3C RDF 1.1 Concepts and Primer; Berkeley FrameNet; ISO 24617-2:2020 (confirmed current in 2026).
- Scope: lexical/syntactic composition, frames, reference, context, scope, modality, temporal meaning, discourse, pragmatic function, multimodal grounding, situation models and explainable inference.
- Non-duplication: AL-413 governs knowledge formation/revision; AL-414 constructs source-linked semantic interpretations and submits candidate knowledge to AL-413.
- AL-414 does not claim subjective consciousness, world-truth certification, professional diagnosis or autonomous high-consequence decisions.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-415 — Unified Logical, Causal & Counterfactual Reasoning

- Architecture: `docs/architecture/00AR-04_AL-AR04-415_UNIFIED_LOGICAL_CAUSAL_AND_COUNTERFACTUAL_REASONING.md`.
- 36 algorithms AL415.01–AL415.36; 50 invariants INV415-01–INV415-50; 10 transient read-only projections; EXP-328 contains 84 authored scenarios T328-001–T328-084.
- Research dossier 114: structural causal models, causal identification, counterfactual reasoning, NASA decision analysis and NIST AI RMF.
- Scope: explicit premise and proof management, deductive/defeasible reasoning, argumentation, problem decomposition, causal graphs, intervention and counterfactual analysis, simulation, sensitivity and replayable reasoning.
- Non-duplication: AL-413 governs knowledge evolution; AL-414 semantic understanding; AL-415 derives bounded conclusions and submits candidate knowledge to AL-413.
- No autonomous high-consequence decision authority, no causal truth claims from correlation alone, no simulation-as-observation and no claim of subjective consciousness.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-416 — Goal-Directed Planning, Strategy Formation & Resource-Aware Action Sequencing

- Architecture: `docs/architecture/00AR-04_AL-AR04-416_GOAL_DIRECTED_PLANNING_STRATEGY_AND_RESOURCE_AWARE_ACTION_SEQUENCING.md`.
- 36 algorithms AL416.01–AL416.36; 50 invariants INV416-01–INV416-50; 10 transient read-only projections; EXP-329 contains 84 authored scenarios T329-001–T329-084.
- Research dossier 115: PDDL2.1 temporal/numeric planning, NASA technical planning and decision analysis.
- Scope: goal semantics, current-state snapshots, goal decomposition, action schemas, capability/authorization/justification separation, resource/time feasibility, strategy comparison, plan validation, checkpoints and replanning.
- Non-duplication: AL-414 interprets meaning; AL-415 reasons about consequences; AL-416 constructs and audits plans. AL-413 governs learning from outcomes; AL-386 retains risk acceptance and operational authority.
- No autonomous physical execution, no self-authorization, no silent mutation of knowledge/action schemas and no claim of subjective consciousness.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-417 — Perception-Action Feedback, Execution Supervision & Adaptive Replanning

- Architecture: `docs/architecture/00AR-04_AL-AR04-417_PERCEPTION_ACTION_FEEDBACK_EXECUTION_SUPERVISION_AND_ADAPTIVE_REPLANNING.md`.
- 36 algorithms AL417.01–AL417.36; 51 invariants INV417-01–INV417-51; 10 transient read-only projections; EXP-330 contains 84 authored scenarios T330-001–T330-084.
- Research dossier 116: NIST AI RMF monitoring/measure/manage, NASA verification/validation and technical assessment.
- Scope: observation envelopes, provenance, time semantics, calibration/quality, evidence fusion, observed-state snapshots, prediction residuals, anomaly/drift, execution lifecycle, discrepancy handling and adaptive replanning.
- Non-duplication: AL-414 interprets observation semantics; AL-415 reasons and predicts; AL-416 plans and authorizes; AL-417 supervises evidence and feedback; AL-413 governs learning; AL-386 retains risk acceptance/operational authority.
- No perfect perception, no causal overclaim from anomaly, no dispatch-as-completion, no self-authorization, no autonomous physical control and no silent knowledge mutation.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-418 — Episodic Memory, Experience Consolidation & Temporal World-Model Evolution

- Architecture: `docs/architecture/00AR-04_AL-AR04-418_EPISODIC_MEMORY_EXPERIENCE_CONSOLIDATION_AND_TEMPORAL_WORLD_MODEL_EVOLUTION.md`.
- 36 algorithms AL418.01–AL418.36; 51 invariants INV418-01–INV418-51; 10 transient read-only projections; EXP-331 contains 84 authored scenarios T331-001–T331-084.
- Research dossier 117: episodic/semantic memory distinction, event segmentation, consolidation, memory-augmented language models and W3C PROV-O provenance.
- Scope: episode capture/segmentation, immutable event traces, epistemic typing, consolidation candidates, retrieval, experience transfer, bitemporal world-model projections, correction and lifecycle governance.
- Non-duplication: AL-417 supervises observations/feedback; AL-418 forms episodic memory and temporal projections; AL-413 governs promotion of knowledge; AL-415 reasons over retrieved evidence; AL-416 plans using applicability-checked experience.
- No fabricated recollection, destructive consolidation, similarity-as-identity, unapproved generalization, silent historical rewrite or claim of consciousness.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; SQL schema/runtime NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-419 — Working Memory, Attention Allocation & Cognitive Context Management

- Architecture: `docs/architecture/00AR-04_AL-AR04-419_WORKING_MEMORY_ATTENTION_ALLOCATION_AND_COGNITIVE_CONTEXT_MANAGEMENT.md`.
- 36 algorithms AL419.01–AL419.36; 51 invariants INV419-01–INV419-51; 10 transient read-only projections; EXP-332 contains 84 authored scenarios T332-001–T332-084.
- Research dossier 118: working-memory models, cognitive stability/flexibility, task switching, load management and NIST human-AI context/oversight.
- Scope: task workspaces, focus allocation, context retrieval/compression/restoration, interruption, task switching, isolation, overload and decision-specific readiness.
- Non-duplication: AL-418 owns durable episodic memory; AL-419 manages active context and focus; AL-415 reasons; AL-416 plans and authorizes within its scope; AL-417 supervises observations/actions; AL-413 governs durable knowledge/policy changes.
- No silent truncation, cross-task leakage, self-authorization, action dispatch or unreviewed attention-policy self-modification.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; SQL schema/runtime NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-420 — Executive Control, Cognitive Coordination & Unified Reasoning Orchestration

- Architecture: `docs/architecture/00AR-04_AL-AR04-420_EXECUTIVE_CONTROL_COGNITIVE_COORDINATION_AND_UNIFIED_REASONING_ORCHESTRATION.md`.
- 36 algorithms AL420.01–AL420.36; 51 invariants INV420-01–INV420-51; 10 transient read-only projections; EXP-333 contains 84 authored scenarios T333-001–T333-084.
- Research dossier 119: cognitive architectures and control (SOAR/ACT-R), cognitive control, module coordination and NIST AI RMF.
- Scope: task contracts, capability registry, workflow graph, serial/parallel orchestration, shared reasoning state, impasses, disagreement, verification, branch management and integrated conclusions.
- Non-duplication: specialist modules retain domain reasoning and state ownership; AL-420 coordinates but does not replace AL-415/416/417/418/419, AL-413 or AL-386.
- No module consensus-as-proof, silent conflict resolution, unbounded loops, external action dispatch, self-authorization or ungoverned policy mutation.
- Owner review NOT_STARTED; runtime registry/orchestrator NOT_IMPLEMENTED; SQL schema/runtime NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-421 — Metacognition, Self-Monitoring & Reasoning Quality Assessment

- Architecture: `docs/architecture/00AR-04_AL-AR04-421_METACOGNITION_SELF_MONITORING_AND_REASONING_QUALITY_ASSESSMENT.md`.
- 36 algorithms AL421.01–AL421.36; 52 invariants INV421-01–INV421-52; 10 transient read-only projections; EXP-334 contains 84 authored scenarios T334-001–T334-084.
- Research dossier 120: metacognition and uncertainty communication in LLMs, confidence calibration, self-review bias, NIST AI RMF measurement and explanation guidance.
- Scope: task understanding, claim/evidence audit, inference/provenance, uncertainty and calibration, independent verification, robustness, defect diagnosis, correction and readiness.
- Non-duplication: AL-421 assesses quality; AL-420 orchestrates; specialist modules retain reasoning and memory ownership; AL-413 governs durable policy/knowledge promotion.
- Owner review NOT_STARTED; runtime evaluator NOT_IMPLEMENTED; calibration datasets NOT_CREATED; SQL schema NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-422 — Self-Directed Learning, Error-Driven Skill Acquisition & Governed Cognitive Adaptation

- Architecture: `docs/architecture/00AR-04_AL-AR04-422_SELF_DIRECTED_LEARNING_ERROR_DRIVEN_SKILL_ACQUISITION_AND_GOVERNED_ADAPTATION.md`.
- 36 algorithms AL422.01–AL422.36; 53 invariants INV422-01–INV422-53; 10 transient read-only projections; EXP-335 contains 84 authored scenarios T335-001–T335-084.
- Research dossier 121: self-directed learning, formal and iterative program synthesis, verification-in-the-loop, NIST AI RMF governance and continuous monitoring.
- Scope: competency gap detection, learning objectives, source admissibility, knowledge extraction, candidate skill construction, sandboxed experiments, error-driven repair, transfer, retention and governed promotion.
- Non-duplication: AL-422 learns and proposes; AL-421 assesses quality; AL-420 orchestrates; AL-413 governs durable knowledge/policy promotion; AL-386 retains operational risk authority.
- Owner review NOT_STARTED; runtime learning engine NOT_IMPLEMENTED; skill registry NOT_IMPLEMENTED; sandbox NOT_IMPLEMENTED; SQL schema NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-423 — World Model Construction, Knowledge Integration & Semantic-Causal Understanding

- Architecture: `docs/architecture/00AR-04_AL-AR04-423_WORLD_MODEL_CONSTRUCTION_KNOWLEDGE_INTEGRATION_AND_SEMANTIC_CAUSAL_UNDERSTANDING.md`.
- 36 algorithms AL423.01–AL423.36; 54 invariants INV423-01–INV423-54; 10 transient read-only projections; EXP-336 contains 84 authored scenarios T336-001–T336-084.
- Research dossier 122: knowledge graph reasoning, uncertainty-aware graph construction, temporal and multimodal knowledge models, W3C SHACL, SHACL 1.2 Rules (Working Draft) and PROV-O.
- Scope: typed assertions, entity identity, semantic relations, state/event/process representation, temporal/spatial context, causal model candidates, conflict preservation, bounded inference, uncertainty, explanations and governed world-model revisions.
- Non-duplication: AL-423 owns the structured world model; AL-418 retains episodic records; AL-415 performs specialist causal/logical reasoning; AL-421 evaluates reasoning quality; AL-413 governs durable promotion; AL-386 retains operational risk authority.
- Owner review NOT_STARTED; runtime world-model engine NOT_IMPLEMENTED; canonical SQL schema NOT_IMPLEMENTED; ontology/identity registry NOT_IMPLEMENTED; inference runtime NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-424 — Concept Formation, Abstraction, Generalization & Hierarchical Knowledge Organization

- Architecture: `docs/architecture/00AR-04_AL-AR04-424_CONCEPT_FORMATION_ABSTRACTION_GENERALIZATION_AND_HIERARCHICAL_KNOWLEDGE_ORGANIZATION.md`.
- 36 algorithms AL424.01–AL424.36; 55 invariants INV424-01–INV424-55; 10 transient read-only projections; EXP-337 contains 84 authored scenarios T337-001–T337-084.
- Research dossier 123: flexible conceptual representations, exemplar/prototype categorization, W3C SKOS concept schemes and semantic hierarchy, and human-machine generalization.
- Scope: concept representation families, feature evidence, abstraction and information loss, hierarchy semantics, polyhierarchy, analogy, counterexamples, boundary tests and scoped generalization.
- Non-duplication: AL-423 owns typed world-model instances and relations; AL-424 forms concepts and abstractions over them; AL-415 owns specialist causal reasoning; AL-421 assesses quality; AL-413 governs durable concept promotion.
- Owner review NOT_STARTED; runtime concept-learning engine NOT_IMPLEMENTED; canonical SQL schema NOT_IMPLEMENTED; feature registry NOT_IMPLEMENTED; concept hierarchy service NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-425 — Semantic Memory, Meaning Composition & Contextual Understanding

- Architecture: `docs/architecture/00AR-04_AL-AR04-425_SEMANTIC_MEMORY_MEANING_COMPOSITION_AND_CONTEXTUAL_UNDERSTANDING.md`.
- 36 algorithms AL425.01–AL425.36; 56 invariants INV425-01–INV425-56; 10 transient read-only projections; EXP-338 contains 84 authored scenarios T338-001–T338-084.
- Research dossier 124: compositional behavior in neural models, computational linguistics, distributional semantics, RDF 1.2 semantics and SHACL 1.2 drafts.
- Scope: lexical/syntactic analysis, semantic composition, proposition structure, scope, reference, deixis, anaphora, ellipsis, time, modality, pragmatics, discourse, grounding and governed semantic memory.
- Non-duplication: AL-423 owns world entities and relations; AL-424 owns concept formation; AL-425 interprets communicative artifacts and composes contextual meaning; AL-415 owns specialist logical/causal reasoning; AL-413 governs durable promotion.
- Owner review NOT_STARTED; production semantic parser NOT_IMPLEMENTED; discourse engine NOT_IMPLEMENTED; lexical/construction registry NOT_IMPLEMENTED; semantic memory SQL schema NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-426 — Intent Recognition, Goal Understanding & Communicative Intelligence

- Architecture: `docs/architecture/00AR-04_AL-AR04-426_INTENT_RECOGNITION_GOAL_UNDERSTANDING_AND_COMMUNICATIVE_INTELLIGENCE.md`.
- 36 algorithms AL426.01–AL426.36; 56 invariants INV426-01–INV426-56; 10 transient read-only projections; EXP-339 contains 84 authored scenarios T339-001–T339-084.
- Research dossier 125: model-free goal recognition, ISO 24617-2 dialogue acts and domain adaptation in intent classification.
- Scope: communicative function, explicit and inferred goals, goal hierarchy, constraints, success criteria, stakeholders, clarification, abstention, goal contracts and governed revision.
- Non-duplication: AL-425 owns semantic composition and dialogue-act interpretation; AL-426 infers communicative intention and goal hypotheses; AL-416 owns planning and authorization checks; AL-417 verifies observed progress; AL-413 governs durable preference learning.
- Owner review NOT_STARTED; production intent recognizer NOT_IMPLEMENTED; goal-inference runtime NOT_IMPLEMENTED; dialogue policy engine NOT_IMPLEMENTED; goal graph SQL schema NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-427 — Decision Making, Value Evaluation & Choice Intelligence

- Architecture: `docs/architecture/00AR-04_AL-AR04-427_DECISION_MAKING_VALUE_EVALUATION_AND_CHOICE_INTELLIGENCE.md`.
- 36 algorithms AL427.01–AL427.36; 57 invariants INV427-01–INV427-57; 10 transient read-only projections; EXP-340 contains 96 authored scenarios T340-001–T340-096 (8 groups × 12).
- Research dossier 126: NIST AI RMF, MCDA4AI (2026), Robust Decision Making and multi-criteria uncertainty analysis.
- Scope: decision framing, alternative generation, constraints, criterion hierarchies, stakeholder values, uncertainty, risk, trade-offs, sensitivity, robustness, value of information, conditional recommendations and decision contracts.
- Ownership: AL-426 supplies goals; AL-427 evaluates choices; AL-416 owns planning and CAN/MAY/SHOULD; AL-417 verifies outcomes; AL-421 evaluates evidence quality; AL-413 governs durable model changes; AL-386 retains operational risk authority.
- Owner review NOT_STARTED; production decision engine NOT_IMPLEMENTED; preference-model registry NOT_IMPLEMENTED; outcome simulation runtime NOT_IMPLEMENTED; decision SQL schema NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-428 — Creative Intelligence, Problem Solving & Innovation Synthesis

- Architecture: `docs/architecture/00AR-04_AL-AR04-428_CREATIVE_INTELLIGENCE_PROBLEM_SOLVING_AND_INNOVATION_SYNTHESIS.md`.
- 36 algorithms AL428.01–AL428.36; 57 invariants INV428-01–INV428-57; 10 transient read-only projections; EXP-341 contains 96 authored scenarios T341-001–T341-096 (8 groups × 12).
- Research dossier 127: WIPO TRIZ toolkit, TRIZ/OTSM problem modeling, Design Science Research and FEDS evaluation framework.
- Scope: problem discovery and reframing, system evolution, contradictions, resource inventory, inventive strategies, analogy, concept synthesis, mechanism hypotheses, feasibility, counterexamples, validation and invention lineage.
- Ownership: AL-426 supplies goals; AL-428 generates and validates concepts; AL-427 evaluates choices; AL-416 owns planning and CAN/MAY/SHOULD; AL-417 verifies observations; AL-413 governs durable knowledge; AL-422 governs skill acquisition; AL-386 retains operational risk authority.
- Owner review NOT_STARTED; production creative engine NOT_IMPLEMENTED; contradiction registry NOT_IMPLEMENTED; solution-space runtime NOT_IMPLEMENTED; prior-art integration NOT_IMPLEMENTED; mechanism evaluator NOT_IMPLEMENTED; experiment orchestration NOT_IMPLEMENTED; invention SQL schema NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-429 — Scientific Discovery, Hypothesis Testing & Evidence Synthesis

- Architecture: `docs/architecture/00AR-04_AL-AR04-429_SCIENTIFIC_DISCOVERY_HYPOTHESIS_TESTING_AND_EVIDENCE_SYNTHESIS.md`.
- 36 algorithms AL429.01–AL429.36; 58 invariants INV429-01–INV429-58; 10 transient read-only projections; EXP-342 contains 96 authored scenarios T342-001–T342-096 (8 groups × 12).
- Research dossier 128: NOAA scientific research standards, National Academies reproducibility/replicability report, NIST Research Data Framework, preregistration guidance, NASA verification/validation and scientific integrity principles.
- Scope: epistemic gap detection, question formulation, hypothesis competition, prediction derivation, study design, causal identification, controls, sampling, measurement uncertainty, preregistration, data custody, analysis, falsification, negative results, reproduction, replication and evidence synthesis.
- Ownership: AL-428 frames and generates concepts; AL-429 conducts the scientific inquiry lifecycle; AL-421 assesses claim quality; AL-413 governs durable knowledge; AL-417 verifies real-world observations; AL-416/AL-386 retain operational authorization and risk authority.
- Owner review NOT_STARTED; production research engine NOT_IMPLEMENTED; hypothesis registry NOT_IMPLEMENTED; study-design planner NOT_IMPLEMENTED; measurement uncertainty engine NOT_IMPLEMENTED; preregistration store NOT_IMPLEMENTED; data custody layer NOT_IMPLEMENTED; analysis runtime NOT_IMPLEMENTED; evidence synthesis engine NOT_IMPLEMENTED; reproduction/replication harness NOT_IMPLEMENTED; SQL schema NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-430 — Mathematical Intelligence, Formal Systems & Computational Reasoning

- Architecture: `docs/architecture/00AR-04_AL-AR04-430_MATHEMATICAL_INTELLIGENCE_FORMAL_SYSTEMS_AND_COMPUTATIONAL_REASONING.md`.
- 36 algorithms AL430.01–AL430.36; 59 invariants INV430-01–INV430-59; 10 transient read-only projections; EXP-343 contains 96 authored scenarios T343-001–T343-096 (8 groups × 12).
- Research dossier 129: Lean 4 proof kernel and dependent type theory, formal mathematics, SMT-LIB 2.7, IEEE 754-2019 and NIST measurement uncertainty.
- Scope: mathematical language, typed expressions, definitions and theories, proof obligations, proof certificates, counterexamples, symbolic/exact computation, numerical analysis, units, uncertainty propagation, SAT/SMT, optimization and algorithm verification.
- Ownership: AL-429 owns empirical scientific inquiry; AL-430 owns formal mathematical reasoning and computational proof; AL-421 assesses claim quality; AL-413 governs durable knowledge; AL-416/AL-386 retain operational authority.
- Owner review NOT_STARTED; production typed representation NOT_IMPLEMENTED; proof search/kernel integration NOT_IMPLEMENTED; symbolic and exact arithmetic runtimes NOT_IMPLEMENTED; numerical analysis and unit engines NOT_IMPLEMENTED; SAT/SMT and optimization integrations NOT_IMPLEMENTED; SQL schema NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-431 — Physical Systems Intelligence, Spatial Reasoning & Engineering Simulation

- Architecture: `docs/architecture/00AR-04_AL-AR04-431_PHYSICAL_SYSTEMS_SPATIAL_REASONING_AND_ENGINEERING_SIMULATION.md`.
- 36 algorithms AL431.01–AL431.36; 61 invariants INV431-01–INV431-61; 10 transient read-only projections; EXP-344 contains 96 authored scenarios T344-001–T344-096 (8 groups × 12).
- Research dossier 130: NIST digital-twin frameworks, ISO 23247, ASME VVUQ, NIST IR 8298, ISO 10303 kinematics/assembly resources and risk-informed V&V guidance.
- Scope: physical system boundaries, spatial frames, geometry/topology, assemblies, constraints, kinematics, dynamics, materials, contact, multiphysics, simulation, VVUQ, uncertainty and digital-twin synchronization.
- Ownership: AL-429 owns empirical inquiry; AL-430 owns formal mathematics; AL-431 owns physical-system representation and simulation; AL-421 assesses claims; AL-413 governs durable knowledge; AL-416/AL-386 retain operational authority.
- Owner review NOT_STARTED; production geometry/physics/simulation engines NOT_IMPLEMENTED; VVUQ and digital-twin synchronization NOT_IMPLEMENTED; CAD/STEP validation NOT_IMPLEMENTED; SQL schema NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-432 — Perception Intelligence, Sensor Fusion & Multimodal World Understanding

- Architecture: `docs/architecture/00AR-04_AL-AR04-432_MULTIMODAL_PERCEPTION_SENSOR_FUSION_AND_WORLD_UNDERSTANDING.md`.
- 36 algorithms AL432.01–AL432.36; 61 invariants INV432-01–INV432-61; 10 transient read-only projections; EXP-345 contains 96 authored scenarios T345-001–T345-096 (8 groups × 12).
- Research dossier 131: OGC SensorThings API 2.0, ISO 19156 observations, W3C PROV-O/PROV-DM, W3C Web of Things Thing Description and NIST metrology resources.
- Scope: sensor registry, observation provenance, temporal/spatial synchronization, image/audio/depth perception, tracking, multimodal fusion, uncertainty, open-set recognition, scene graphs, active perception, privacy and evaluation.
- Ownership: AL-431 physical models; AL-432 perception; AL-423 world entities; AL-424 concepts; AL-429 empirical inquiry; AL-421 quality; AL-422 learning; AL-413 durable governance; AL-416/AL-386 operational authority.
- Owner review NOT_STARTED; production sensor/perception/fusion runtimes NOT_IMPLEMENTED; calibration/synchronization NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; SQL schema NOT_IMPLEMENTED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-433 — Embodied Cognition, Sensorimotor Grounding & Self-Model

- Architecture: `docs/architecture/00AR-04_AL-AR04-433_EMBODIED_COGNITION_SENSORIMOTOR_GROUNDING_AND_SELF_MODEL.md`.
- 36 algorithms AL433.01–AL433.36; 61 invariants INV433-01–INV433-61; 10 transient read-only projections; EXP-346 contains 96 authored scenarios T346-001–T346-096 (8 groups × 12).
- Research dossier 132: embodied sensorimotor control review, ROS 2 Control, ISO 10218-2:2025, ISO/TS 15066:2016 and URDF documentation.
- Scope: embodied identity/body topology, body schema, coordinate frames, state estimation, forward/inverse models, action attribution, contact/tool grounding, capability evidence, lifecycle/faults, sim-to-real transfer and risk boundaries.
- Ownership: AL-431 physical models; AL-432 perception; AL-433 embodiment; AL-416 planning/authorization; AL-417 outcome verification; AL-386 operational risk; AL-421 quality; AL-422 learning; AL-413 governance.
- Owner review NOT_STARTED; body/state/sensorimotor runtimes NOT_IMPLEMENTED; hardware and safety integration NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; SQL schema NOT_IMPLEMENTED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-434 — Interoception, Internal State Regulation & Homeostatic Intelligence

- Architecture: `docs/architecture/00AR-04_AL-AR04-434_INTEROCEPTION_INTERNAL_STATE_REGULATION_AND_HOMEOSTATIC_INTELLIGENCE.md`.
- 36 algorithms AL434.01–AL434.36; 63 invariants INV434-01–INV434-63; 10 transient read-only projections; EXP-347 contains 96 authored scenarios T347-001–T347-096 (8 groups × 12).
- Research dossier 133: Linux cgroup v2, Kubernetes resource requests/limits and pressure eviction, ITU-T L.1802 (07/2026), NIST SP 800-234.
- Scope: telemetry, internal state estimation, multidimensional pressure, workload accounting, resource budgets, admission/arbitration, memory/storage tiering, energy/thermal management, heterogeneous compute, graceful degradation, bounded recovery and governed regulation.
- Ownership: AL-419 working memory/attention; AL-420 orchestration; AL-434 resource constraints and regulation; AL-416 planning/authorization; AL-417 outcome verification; AL-386 risk; AL-421 evidence quality; AL-422 learning; AL-413 governance.
- Owner review NOT_STARTED; telemetry/scheduler/regulation runtimes NOT_IMPLEMENTED; SQL schema NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.


## AL-AR04-435 — Metacognitive Intelligence, Epistemic State & Self-Evaluation

- Architecture: `docs/architecture/00AR-04_AL-AR04-435_METACOGNITIVE_INTELLIGENCE_EPISTEMIC_STATE_AND_SELF_EVALUATION.md`.
- 36 algorithms AL435.01–AL435.36; 65 invariants INV435-01–INV435-65; 10 transient read-only projections; EXP-348 contains 96 authored scenarios T348-001–T348-096 (8 groups × 12).
- Research dossier 134: metacognition and confidence (Fleming 2024, 2026), W3C PROV-DM, PROV-O, PROV Constraints and PROV Primer.
- Scope: epistemic claim model, evidence lineage, uncertainty decomposition, confidence calibration, knowledge boundaries, competence scope, understanding coverage, contradiction/defeater search, abstention, self-error review and governed revision.
- Owner review NOT_STARTED; epistemic registry/evidence graph/calibration evaluator NOT_IMPLEMENTED; SQL schema NOT_IMPLEMENTED; evaluation corpus NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.

## Дополнительные архитектурные спецификации единого цифрового мозга

- [AL-AR04-495 — проспекция, мысленное моделирование будущего и планирование](docs/architecture/00AR-04_AL-AR04-495_NEUROSCIENCE_PROSPECTION_FUTURE_SIMULATION_PLANNING.md) — 40 алгоритмов, 120 инвариантов, 10 read-only views, EXP-408 (96 сценариев), Research 83 (16 источников).
- [AL-AR04-496 — формирование целей, мотивация и саморегуляция](docs/architecture/00AR-04_AL-AR04-496_NEUROSCIENCE_GOAL_FORMATION_MOTIVATION_SELF_REGULATION.md) — 40 алгоритмов, 120 инвариантов, 10 read-only views, EXP-409 (96 сценариев), Research 84 (16 источников).
- [AL-AR04-497 — саморепрезентация, метапознание и модель собственного состояния](docs/architecture/00AR-04_AL-AR04-497_SELF_REPRESENTATION_METACOGNITION_SELF_MODEL.md) — 40 алгоритмов, 120 инвариантов, 10 read-only views, EXP-410 (96 сценариев), Research 85 (16 источников).

- [AL-AR04-498 — нейронаука глобальной интеграции информации и когнитивного распространения](docs/architecture/00AR-04_AL-AR04-498_NEUROSCIENCE_GLOBAL_INFORMATION_INTEGRATION_BROADCASTING.md) — 40 процедур, 120 инвариантов, 10 read-only views, EXP-412 (96 сценариев), Research 86 (16 источников).

- [AL-AR04-499 — нейронаука событийного познания и обновления ситуационной модели](docs/architecture/00AR-04_AL-AR04-499_NEUROSCIENCE_EVENT_COGNITION_SITUATION_MODEL_UPDATING.md) — 40 процедур, 120 инвариантов, 10 read-only views, EXP-413 (96 сценариев), Research 87 (16 источников).

- [AL-AR04-500 — нейрокогнитивные механизмы понимания языка, композиции смысла и вывода](docs/architecture/00AR-04_AL-AR04-500_NEUROCOGNITIVE_SEMANTIC_COMPREHENSION_COMPOSITION_INFERENCE.md) — 40 процедур, 120 инвариантов, 10 read-only views, EXP-414 (96 сценариев), Research 88 (16 источников).

- [AL-AR04-501 — реконструкция структуры научной теории на масштабе целого документа](docs/architecture/00AR-04_AL-AR04-501_DOCUMENT_SCALE_THEORY_STRUCTURE_RECONSTRUCTION.md) — 40 процедур, 120 инвариантов, 10 read-only views, EXP-415 (96 сценариев), Research 89 (16 источников).

- [AL-AR04-502 — синтез принципов на основе реконструированных теорий из нескольких источников](docs/architecture/00AR-04_AL-AR04-502_THEORY_GROUNDED_CROSS_SOURCE_PRINCIPLE_SYNTHESIS.md) — 40 процедур, 120 инвариантов, 10 read-only views, EXP-416 (96 сценариев), Research 90 (16 источников).

- [AL-AR04-503 — диагностика объяснительной достаточности теорий и карта необъяснённых обязательств](docs/architecture/00AR-04_AL-AR04-503_EXPLANATORY_ADEQUACY_GAP_DIAGNOSIS.md) — 40 процедур, 120 инвариантов, 10 read-only views, EXP-417 (96 сценариев), Research 91 (16 источников).

- [AL-AR04-504 — контракты интерфейсов научных моделей и аудит композиционной совместимости](docs/architecture/00AR-04_AL-AR04-504_SCIENTIFIC_MODEL_INTERFACE_COMPATIBILITY.md) — 40 процедур, 120 инвариантов, 10 read-only views, EXP-418 (96 сценариев), Research 92 (16 источников).

- [AL-AR04-505 — контракты временной координации когнитивных операций и событийных потоков](docs/architecture/00AR-04_AL-AR04-505_TEMPORAL_COORDINATION_CONTRACTS_COGNITIVE_OPERATIONS_EVENT_STREAMS.md) — 42 алгоритма, 120 инвариантов, 10 read-only views, EXP-419 (96 сценариев), Research 93 (16 источников).

- [AL-AR04-506 — координация эпистемических усилий: межмодульные контракты ценности информации, внимания, метарассуждения и вычислительных ресурсов](docs/architecture/00AR-04_AL-AR04-506_EPISTEMIC_EFFORT_COORDINATION_CROSS_OWNER_CONTRACTS.md) — 37 процедур, 120 инвариантов, 10 read-only views, EXP-420 (96 сценариев), Research 94 (16 источников); интерфейсная спецификация без нового когнитивного движка.


- [AL-AR04-507 — калибровка когнитивных прогнозов и оценка эффективности рассуждения](docs/architecture/00AR-04_AL-AR04-507_COGNITIVE_FORECAST_CALIBRATION_METAREASONING_EFFICIENCY.md) — 40 процедур жизненного цикла прогноза и калибровки; 120 инвариантов; 10 read-only views; EXP-421 (96 сценариев); Research 95 (16 источников); специализированный evidence-контур без второго learner или metareasoner. AL-310 задан как предполагаемый владелец общего learning lifecycle в отдельном PR #1; интеграция в базовую ветвь ещё не подтверждена.
- [AL-AR04-507 — контракты атрибуции исходов, калибровочных свидетельств и управляемой адаптации](docs/architecture/00AR-04_AL-AR04-507_OUTCOME_ATTRIBUTION_CALIBRATION_EVIDENCE_CROSS_OWNER_CONTRACTS.md) — 40 процедур, 120 инвариантов, 10 read-only views, EXP-421 (96 сценариев), Research 95 (16 источников); межмодульный evidence-контракт без второго learner или calibration engine.

- [AL-AR04-508 — карта компетентности, границы применимости и готовность к переносу](docs/architecture/00AR-04_AL-AR04-508_COMPETENCE_ENVELOPE_AND_TRANSFER_READINESS.md) — 40 процедур, 120 инвариантов, 10 read-only views, EXP-422 (96 сценариев), Research 96 (16 источников); competence dossier и transfer contracts без второго self-model, learner или confidence engine.

- [AL-AR04-509 — протокол разрешения когнитивных неудач и маршрутизация корректирующих действий](docs/architecture/00AR-04_AL-AR04-509_COGNITIVE_FAILURE_RESOLUTION_AND_CORRECTION_ROUTING.md) — 32 процедуры, 100 инвариантов, 8 read-only views, EXP-423 (72 сценария), Research 97 (13 источников); координация диагностических evidence и owner handoffs без второго causal-diagnosis engine.

- [AL-AR04-510 — согласование эволюции модели мира от открытия до согласованного изменения](docs/architecture/00AR-04_AL-AR04-510_DISCOVERY_TO_WORLD_MODEL_EVOLUTION_RECONCILIATION.md) — 30 процедур, 100 инвариантов, 8 read-only views, EXP-424 (65 сценариев), Research 98 (8 источников); межпредставительный change dossier без второго knowledge store, world-model engine, dependency graph или transaction manager.

- [AL-AR04-511 — обоснование границ знания и контракты покрытия](docs/architecture/00AR-04_AL-AR04-511_EPISTEMIC_BOUNDARY_ASSURANCE_AND_COVERAGE_CONTRACTS.md) — 24 процедуры, 100 инвариантов, 8 read-only views, EXP-425 (90 сценариев), Research 99 (10 источников); ограниченные по intended use boundary statements без второго реестра неизвестного, вопросов, компетенций или evidence.

- [AL-AR04-512 — контракт соответствия понимания реальности](docs/architecture/00AR-04_AL-AR04-512_REALITY_CORRESPONDENCE_AND_GROUNDED_UNDERSTANDING_CONTRACT.md) — 30 процедур, 109 инвариантов, 8 read-only views, EXP-426 (81 сценарий), Research 100 (10 источников); типизация claim–target–evidence и запрет категориальных подмен без второго grounding engine или World Model.

- [AL-AR04-513 — проверка идентичности и инвариантов между представлениями](docs/architecture/00AR-04_AL-AR04-513_CROSS_REPRESENTATION_IDENTITY_AND_INVARIANCE_ASSURANCE.md) — 30 процедур, 100 инвариантов, 8 read-only views, EXP-513 (72 сценария), Research 101 (10 источников); scoped correspondence и property-level equivalence без второго реестра объектов, representation lineage или geometry engine.



- [AL-AR04-514 — контекстно-зависимая существенность свойств и функциональная релевантность](docs/architecture/00AR-04_AL-AR04-514_CONTEXT_DEPENDENT_PROPERTY_SIGNIFICANCE_AND_FUNCTIONAL_RELEVANCE_ASSURANCE.md) — 30 процедур, 100 уникальных инвариантов, 8 read-only views, EXP-514 (72 сценария), Research 102 (10 источников); task/context-scoped property significance без глобального рейтинга, второго ContextModel, causal engine или scheduler.



- [AL-AR04-515 — достаточность объяснения и реконструируемость](docs/architecture/00AR-04_AL-AR04-515_PURPOSE_BOUNDED_EXPLANATORY_SUFFICIENCY_AND_RECONSTRUCTIBILITY_ASSURANCE.md) — 30 процедур, 100 уникальных инвариантов, 8 read-only views, EXP-515 (72 сценария), Research 103 (12 источников); интеграционный контракт AL-58/80/144/209/437/436/477/512/513/514 без дублирования их алгоритмов.


- [AL-AR04-516 — порядок зависимостей объяснения и прогрессивное раскрытие](docs/architecture/00AR-04_AL-AR04-516_EXPLANATORY_DEPENDENCY_ORDERING_AND_PROGRESSIVE_DISCLOSURE_ASSURANCE.md) — 30 процедур, 100 инвариантов, 8 read-only views, EXP-516 (72 сценария), Research 104 (12 источников); типизированный частичный порядок и многоуровневое представление без смешения причинности, времени, вывода и педагогической последовательности. Документальная спецификация L1; сценарии NOT_STARTED.


- [AL-AR04-517 — контекстная адаптация объяснений и уточнение на основе свидетельств понимания](docs/architecture/00AR-04_AL-AR04-517_CONTEXTUAL_EXPLANATION_ADAPTATION_AND_UNDERSTANDING_DRIVEN_REFINEMENT_ASSURANCE.md) — 36 процедур, 100 инвариантов, 8 read-only views, EXP-517 (72 сценария), Research 105 (12 источников); task-scoped differential diagnosis and evidence-driven refinement без второго UnderstandingModel, learner scoring engine или изменения канонической истины. L1; сценарии NOT_STARTED.

- [AL-AR04-518 — перенос понимания, обобщение и контрфактическое рассуждение](docs/architecture/00AR-04_AL-AR04-518_UNDERSTANDING_TRANSFER_GENERALIZATION_AND_COUNTERFACTUAL_REASONING_ASSURANCE.md) — 36 процедур, 100 инвариантов, 8 read-only views, EXP-518 (72 сценария), Research 106 (12 источников); distinguishes recall, near/far transfer, generalization, analogy, prediction, simulation and counterfactual inference. L1; scenarios NOT_STARTED; depends on unmerged AL-517.

README roadmap registration


## README roadmap registration

- [AL-AR04-520 — накопительный синтез свидетельств и консолидация научных знаний](docs/architecture/00AR-04_AL-AR04-520_CUMULATIVE_EVIDENCE_SYNTHESIS_AND_SCIENTIFIC_KNOWLEDGE_CONSOLIDATION_ASSURANCE.md) — 36 процедур, 100 инвариантов, 8 read-only views, EXP-520 (72 сценария), Research 108 (12 источников); distinguishes artifacts/reports/studies/results, maps dependence and overlap, qualifies heterogeneity/conflicts/missing evidence, and routes versioned consolidation proposals to canonical owners. L1; scenarios NOT_STARTED; depends on unmerged AL-519.


## README roadmap registration

- [AL-AR04-521 — обнаружение противоречий знаний, контекстное согласование и контроль целостности](docs/architecture/00AR-04_AL-AR04-521_KNOWLEDGE_CONTRADICTION_DETECTION_CONTEXTUAL_RECONCILIATION_AND_COHERENCE_ASSURANCE.md) — 36 процедур, 110 инвариантов, 8 read-only views, EXP-521 (72 сценария), Research 109 (12 источников); classifies formal/contextual/temporal/semantic/measurement/modality/model conflicts, uses scoped four-valued information states and non-explosive inference containment, and routes revisions to canonical owners. L1; scenarios NOT_STARTED; depends on unmerged AL-520.


## AL-AR04-522 — Causal Knowledge, Mechanism Discovery and Intervention Reasoning

- Architecture: `docs/architecture/00AR-04_AL-AR04-522_CAUSAL_KNOWLEDGE_MECHANISM_DISCOVERY_AND_INTERVENTION_REASONING.md`.
- Assurance: 36 operational procedures, 120 invariants, 8 read-only views, 72 validation scenarios (all NOT_STARTED), Research 110 (12 sources).
- Scope: causal question and estimand, competing causal models, mechanism traceability, confounding/selection, identification before estimation, refutation and sensitivity, intervention semantics, counterfactual queries, transportability, uncertainty and domain action authorization.
- Dependency: AL-AR04-521 branch `al-ar04-521-knowledge-contradiction-detection-contextual-reconciliation`; this PR remains documentary L1 and depends on the unmerged AL-521 chain.


## AL-AR04-523 — Dynamic World Models, Temporal State Evolution and Predictive Simulation

- Architecture: `docs/architecture/00AR-04_AL-AR04-523_DYNAMIC_WORLD_MODELS_TEMPORAL_STATE_EVOLUTION_AND_PREDICTIVE_SIMULATION.md`.
- Assurance: 36 operational procedures, 160 invariants, 8 read-only views, 72 validation scenarios (all NOT_STARTED), Research 111 (12 sources).
- Scope: unified temporal world model; revisioned state and belief-state records; event/process history; asynchronous state estimation; dynamic transitions; immutable forecasts; isolated scenario branches; forecast verification; prediction-error learning and as-of-time queries.
- Dependency: AL-AR04-522 branch `al-ar04-522-causal-knowledge-mechanism-discovery-intervention-reasoning`; documentary L1; scenarios NOT_STARTED.


## AL-AR04-524 — Active Perception, Attention and Information Acquisition

- [AL-AR04-524 — активное восприятие, внимание и получение информации](docs/architecture/00AR-04_AL-AR04-524_ACTIVE_PERCEPTION_ATTENTION_AND_INFORMATION_ACQUISITION.md) — 36 процедур, 180 инвариантов, 8 read-only views, EXP-524 (72 сценария), Research 112 (12 источников); one global attention controller for the unified mind, information-gap detection, constrained value-of-information, source-dependence analysis, acquisition budgets, bias resistance and auditable stopping. L1; scenarios NOT_STARTED; depends on unmerged AL-523.


## AL-AR04-525 — Memory Formation, Consolidation, Retrieval and Forgetting Governance

- [AL-AR04-525 — формирование, консолидация, извлечение и управление забыванием памяти](docs/architecture/00AR-04_AL-AR04-525_MEMORY_FORMATION_CONSOLIDATION_RETRIEVAL_AND_FORGETTING_GOVERNANCE.md) — 36 процедур, 180 инвариантов, 8 read-only views, EXP-525 (72 сценария), Research 113 (12 источников); one provenance-preserving memory fabric linked to the unified world model, episodic/semantic/procedural/prospective distinctions, reconstructive retrieval labels, versioned reconsolidation and governed archival/deletion. L1; scenarios NOT_STARTED; depends on unmerged AL-524.


## AL-AR04-526 — Goal Formation, Hierarchical Planning and Executive Control

- [AL-AR04-526 — формирование целей, иерархическое планирование и исполнительный контроль](docs/architecture/00AR-04_AL-AR04-526_GOAL_FORMATION_HIERARCHICAL_PLANNING_AND_EXECUTIVE_CONTROL.md) — 36 процедур, 220 инвариантов, 8 read-only views, EXP-526 (72 сценария), Research 114 (12 источников); one unified goal-directed control process, explicit goal/plan/intention/decision/authorization/execution/outcome distinctions, hierarchical dependency graphs, robust plan alternatives, executive focus/switching, interruption/resumption and verified outcome learning. L1; scenarios NOT_STARTED; depends on unmerged AL-525.


## AL-AR04-527 — Decision Making, Deliberation and Choice Governance

- [AL-AR04-527 — принятие решений, обсуждение альтернатив и управление выбором](docs/architecture/00AR-04_AL-AR04-527_DECISION_MAKING_DELIBERATION_AND_CHOICE_GOVERNANCE.md) — 36 процедур, 280 инвариантов, 8 read-only views, EXP-527 (72 сценария), Research 115 (12 источников); one unified decision process, alternative-space governance, separation of facts/values/preferences/constraints, multi-criteria deliberation, bounded rationality, bias review, consequence/risk/reversibility analysis, rationale and reconsideration. L1 documentary specification; all scenarios NOT_STARTED; depends on unmerged AL-526.


## AL-AR04-528 — Learning from Experience, Error Analysis and Adaptive Knowledge Refinement

- [AL-AR04-528 — обучение на опыте, анализ ошибок и управляемое уточнение знаний](docs/architecture/00AR-04_AL-AR04-528_LEARNING_FROM_EXPERIENCE_ERROR_ANALYSIS_AND_ADAPTIVE_KNOWLEDGE_REFINEMENT.md) — 36 процедур, 220 инвариантов, 8 read-only views, EXP-528 (78 сценариев), Research 116 (12 источников); experience capture, discrepancy qualification, cognitive-pipeline error localization, competing root-cause hypotheses, causal attribution boundaries, candidate lessons, regression/transfer validation, stability-plasticity governance, approved knowledge revisions, monitoring and rollback. L1 documentary specification; all scenarios NOT_STARTED; depends on unmerged AL-527.


## AL-AR04-529 — Skill Acquisition, Procedural Competence and Knowledge Transfer

- [AL-AR04-529 — приобретение навыков, процедурная компетентность и перенос знаний](docs/architecture/00AR-04_AL-AR04-529_SKILL_ACQUISITION_PROCEDURAL_COMPETENCE_AND_KNOWLEDGE_TRANSFER.md) — 36 процедур, 250 инвариантов, 8 read-only views, EXP-529 (72 сценария), Research 117 (12 источников); skill ontology, competency contracts, declarative-to-procedural learning, practice curriculum, skill composition, multidimensional competence assessment, near/far/negative transfer, retention, drift and lifecycle governance. L1 documentary specification; all scenarios NOT_STARTED; depends on unmerged AL-528. Existing Rita competence artifacts are referenced as prior work and are not rewritten.


## AL-AR04-530 — Language, Symbolic Representation and Compositional Thought

- [AL-AR04-530 — язык, символические представления и композиционное мышление](docs/architecture/00AR-04_AL-AR04-530_LANGUAGE_SYMBOLIC_REPRESENTATION_AND_COMPOSITIONAL_THOUGHT.md) — 36 процедур, 250 инвариантов, 8 read-only views, EXP-530 (72 сценария), Research 118 (12 источников); интеграционный контракт композиционной совместимости, типизированных структур, семантических преобразований, сохранения scope/roles/units/provenance, systematic recombination and generalization. L1 documentary specification; all scenarios NOT_STARTED; depends on unmerged AL-529. Explicitly does not duplicate AL-055/103/171/209/436/463/500/513 canonical ownership.

## AL-AR04-531 — Conceptual Abstraction, Analogy and Relational Generalization
- [AL-AR04-531 — концептуальная абстракция, аналогия и реляционное обобщение](docs/architecture/00AR-04_AL-AR04-531_CONCEPTUAL_ABSTRACTION_ANALOGY_RELATIONAL_GENERALIZATION.md) — 36 процедур, 250 инвариантов, 8 read-only views, EXP-531 (77 сценариев), Research 119; структурное сопоставление ролей и отношений, построение абстрактных схем, допустимость междоменного переноса, negative transfer, контрпримеры и аудит обобщения. L1 documentary specification; all scenarios NOT_STARTED; depends on unmerged AL-530. Integrates with existing AL-180/249/250/437/442/444/446/447 and does not create a duplicate abstraction or analogy subsystem.

## AL-AR04-532 — Causal Discovery, Mechanism Induction and Explanatory Models
- [AL-AR04-532 — обнаружение причин, индукция механизмов и объяснительные модели](docs/architecture/00AR-04_AL-AR04-532_CAUSAL_DISCOVERY_MECHANISM_INDUCTION_EXPLANATORY_MODELS.md) — 36 процедур, 250 инвариантов, 8 read-only views, EXP-532 (70 сценариев), Research 120 (12 источников). Различение association/intervention/counterfactual, причинная идентификация, конфаундинг, структурные модели, физические механизмы, контрфактуалы и проверяемые объяснения. L1 documentary specification; all scenarios NOT_STARTED. Depends on unmerged AL-531 / Draft PR #297.

## AL-AR04-533 — Model-Based Simulation, Prediction and Scenario Evaluation
- [AL-AR04-533 — моделирование, прогнозирование и анализ сценариев](docs/architecture/00AR-04_AL-AR04-533_MODEL_BASED_SIMULATION_PREDICTION_SCENARIO_EVALUATION.md) — 36 процедур, 250 инвариантов, 11 read-only views, EXP-533 (81 сценарий), Research 121 (12 источников). Включает динамические и гибридные модели, сценарное ветвление, VVUQ, uncertainty propagation, model discrepancy и безопасную изоляцию симуляций. L1 documentary specification; all scenarios NOT_STARTED. Depends on AL-532 / Draft PR #298.

## AL-AR04-534 — Adaptive Planning, Goal Decomposition and Hierarchical Problem Solving
- [AL-AR04-534 — адаптивное планирование и иерархическое решение задач](docs/architecture/00AR-04_AL-AR04-534_ADAPTIVE_PLANNING_GOAL_DECOMPOSITION_HIERARCHICAL_PROBLEM_SOLVING.md) — 36 процедур, 250 инвариантов, 15 read-only views, EXP-534 (82 сценария), Research 122 (14 источников). Включает goal contracts, HTN-inspired decomposition, partial-order plans, feasibility, resource scheduling, contingent planning, multi-criteria evaluation, monitoring and plan repair. L1 documentary specification; all scenarios NOT_STARTED. Depends on AL-533 / Draft PR #299.

## AL-AR04-535 — Metacognition, Self-Monitoring and Cognitive Control
- [AL-AR04-535 — метапознание, самонаблюдение и когнитивный контроль](docs/architecture/00AR-04_AL-AR04-535_METACOGNITION_SELF_MONITORING_COGNITIVE_CONTROL.md) — 36 процедур, 275 инвариантов в 11 группах, 15 read-only views, EXP-535 (85 сценариев, все NOT_STARTED), Research 123 (15 источников). Включает monitoring/control, confidence calibration, metacognitive sensitivity, knowledge boundaries, error detection, verification selection, resource allocation, abstention and governed policy proposals. L1 documentary specification; depends on AL-534.

## AL-AR04-536 — Attention, Cognitive Resource Allocation and Dynamic Focus
- [AL-AR04-536 — внимание, распределение когнитивных ресурсов и динамический фокус](docs/architecture/00AR-04_AL-AR04-536_ATTENTION_COGNITIVE_RESOURCE_ALLOCATION_DYNAMIC_FOCUS.md) — 36 процедур, 275 инвариантов в 11 группах, 15 read-only views, EXP-536 (89 сценариев, все NOT_STARTED), Research 124 (12 источников). Включает selective attention, relevance/priority separation, broad context and narrow focus, stability/flexibility, interruption, checkpoint/resume, context loss accounting and resource allocation. L1 documentary specification; depends on AL-535.

## AL-AR04-537 — Working Memory, Context Integration and Active Representation Management
- [AL-AR04-537 — рабочая память, интеграция контекста и управление активными представлениями](docs/architecture/00AR-04_AL-AR04-537_WORKING_MEMORY_CONTEXT_INTEGRATION_ACTIVE_REPRESENTATIONS.md) — 36 процедур, 250 инвариантов в 10 группах, 15 read-only views, EXP-537 (84 сценария, все NOT_STARTED), Research 125 (12 источников). Временные активные представления и рабочие наборы остаются проекциями канонической общей памяти; определены entity/context/time/provenance bindings, интеграция, реконструкция и передача обучения. L1 documentary specification; depends on AL-536.

## AL-AR04-538 — Memory Consolidation, Retention, Forgetting and Knowledge Revision Governance
- [AL-AR04-538 — консолидация памяти, удержание, забывание и управление пересмотром знаний](docs/architecture/00AR-04_AL-AR04-538_MEMORY_CONSOLIDATION_RETENTION_FORGETTING_KNOWLEDGE_REVISION.md) — 36 процедур, 250 инвариантов в 10 группах, 15 read-only views, EXP-538 (84 сценария, все NOT_STARTED), Research 126 (12 источников). Определяет lifecycle кандидатов и evidence, консолидацию и scope обобщений, revalidation, revision/supersession, de-prioritization, archive, access restriction и авторизованное deletion с legal-hold/backup/derivative checks. L1 documentary specification; depends on AL-537.

## AL-AR04-539 — Knowledge Retrieval, Associative Search and Contextual Recall
- [AL-AR04-539 — поиск знаний, ассоциативный поиск и контекстное воспоминание](docs/architecture/00AR-04_AL-AR04-539_KNOWLEDGE_RETRIEVAL_ASSOCIATIVE_SEARCH_CONTEXTUAL_RECALL.md) — 40 процедур, 250 инвариантов в 10 группах, 15 read-only views, EXP-539 (84 сценария, все NOT_STARTED), Research 127 (12 источников). Определяет многоканальный lexical/semantic/entity/relational/temporal/causal/episodic/procedural/analogical retrieval, ограниченное ассоциативное расширение, контекстную и evidence-проверку. L1 documentary specification; depends on AL-538.

## AL-AR04-540 — Evidence-Grounded Reasoning, Knowledge Synthesis and Inference
- [AL-AR04-540 — доказательное рассуждение, синтез знаний и вывод](docs/architecture/00AR-04_AL-AR04-540_EVIDENCE_GROUNDED_REASONING_KNOWLEDGE_SYNTHESIS_INFERENCE.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-540 (84 сценария, все NOT_STARTED), Research 128 (12 источников). Определяет типизированный argument graph, дедукцию, индукцию, абдукцию, причинный и контрфактический вывод, аналогии, оценку неопределённости, поиск опровержений и версионированный пересмотр. L1 documentary specification; depends on AL-539.

## AL-AR04-541 — Cognitive Inquiry, Active Learning, Experimental Design and Information Gain
- [AL-AR04-541 — исследовательский цикл, активное обучение и ценность информации](docs/architecture/00AR-04_AL-AR04-541_COGNITIVE_INQUIRY_ACTIVE_LEARNING_EXPERIMENTAL_DESIGN_INFORMATION_GAIN.md) — 41 процедура, 250 инвариантов, 15 read-only views, EXP-541 (84 сценария, все NOT_STARTED), Research 129 (15 источников). Определяет обнаружение информационных потребностей, EIG/EVSI, проектирование исследований и экспериментов, active learning, безопасную авторизацию и обучение на ошибках. L1 documentary specification; depends on AL-540.

## AL-AR04-542 — Autonomous Goal Formation, Curiosity, Intrinsic Motivation and Long-Horizon Planning
- [AL-AR04-542 — формирование целей, любопытство и долгосрочное планирование](docs/architecture/00AR-04_AL-AR04-542_AUTONOMOUS_GOAL_FORMATION_CURIOSITY_INTRINSIC_MOTIVATION_LONG_HORIZON_PLANNING.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-542 (84 сценария, все NOT_STARTED), Research 130 (15 источников). Цели формируются из traceable triggers; intrinsic signals разделяются; инициативность отделена от полномочий. L1 documentary specification; depends on AL-541.

## AL-AR04-543 — Executive Control, Attention Allocation, Cognitive Inhibition and Task Switching
- [AL-AR04-543 — исполнительный контроль, внимание и переключение задач](docs/architecture/00AR-04_AL-AR04-543_EXECUTIVE_CONTROL_ATTENTION_ALLOCATION_COGNITIVE_INHIBITION_TASK_SWITCHING.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-543 (84 сценария, все NOT_STARTED), Research 131 (15 источников). Фокус отделён от приоритета; переключение требует checkpoint и revalidation; L1 documentary specification; depends on AL-542.

## AL-AR04-544 — Cognitive Error Monitoring, Conflict Detection, Self-Evaluation and Adaptive Control
- [AL-AR04-544 — мониторинг ошибок, конфликты и адаптивный контроль](docs/architecture/00AR-04_AL-AR04-544_COGNITIVE_ERROR_MONITORING_CONFLICT_DETECTION_SELF_EVALUATION_ADAPTIVE_CONTROL.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-544 (84 сценария, все NOT_STARTED), Research 132 (15 источников). Detection, diagnosis, correction and verification разделены; L1 documentary specification; depends on AL-543.

## AL-AR04-545 — Unified Cognitive Workspace and Global Information Integration
- [AL-AR04-545 — единое когнитивное рабочее пространство](docs/architecture/00AR-04_AL-AR04-545_UNIFIED_COGNITIVE_WORKSPACE_GLOBAL_INFORMATION_INTEGRATION.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-545 (84 сценария, все NOT_STARTED), Research 133 (15 источников). Единый контракт координации с сохранением canonical ownership; L1 documentary specification; depends on AL-544.

## AL-AR04-546 — Cognitive State Continuity and Temporal Self-Consistency
- [AL-AR04-546 — непрерывность состояния и временная согласованность](docs/architecture/00AR-04_AL-AR04-546_COGNITIVE_STATE_CONTINUITY_TEMPORAL_SELF_CONSISTENCY_PERSISTENT_IDENTITY.md) — 40 процедур, 275 инвариантов, 15 read-only views, EXP-546 (84 сценария, все NOT_STARTED), Research 134 (15 источников). Versioned state lineage, temporal semantics, decision-time evidence and recovery; L1 documentary specification; depends on AL-545.

## AL-AR04-547 — Cognitive Self-Model and Metacognitive Capability Awareness
- [AL-AR04-547 — модель собственных возможностей и метакогнитивный контроль](docs/architecture/00AR-04_AL-AR04-547_COGNITIVE_SELF_MODEL_CAPABILITY_AWARENESS_LIMITATION_RECOGNITION.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-547 (84 сценария, все NOT_STARTED), Research 135 (15 источников). Evidence-backed capability awareness, competence calibration, limitation recognition, abstention and transparency; L1 documentary specification; depends on AL-546.

## AL-AR04-548 — Cognitive Agency and Goal Governance
- [AL-AR04-548 — целеполагание, инициативы и управление действиями](docs/architecture/00AR-04_AL-AR04-548_COGNITIVE_AGENCY_GOAL_OWNERSHIP_AUTONOMOUS_INITIATIVE_GOVERNANCE.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-548 (84 сценария, все NOT_STARTED), Research 136 (15 источников). Goal generation, prioritization, bounded internal initiative, action authorization and human oversight; L1 documentary specification; depends on AL-547.

## AL-AR04-549 — Hierarchical Planning and Adaptive Plan Repair
- [AL-AR04-549 — иерархическое планирование, контрфактическая симуляция и адаптивный ремонт планов](docs/architecture/00AR-04_AL-AR04-549_HIERARCHICAL_PLANNING_COUNTERFACTUAL_SIMULATION_ADAPTIVE_PLAN_REPAIR.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-549 (84 сценария, все NOT_STARTED), Research 137 (15 источников). Hierarchical decomposition, counterfactual branches, prediction uncertainty, robustness, execution monitoring and plan repair/replanning; L1 documentary specification; depends on AL-548.

## AL-AR04-550 — Predictive World Modeling and Reality Synchronization
- [AL-AR04-550 — предиктивная модель мира, причинное открытие и синхронизация с реальностью](docs/architecture/00AR-04_AL-AR04-550_PREDICTIVE_WORLD_MODELING_CAUSAL_DISCOVERY_REALITY_SYNCHRONIZATION.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-550 (84 сценария, все NOT_STARTED), Research 138 (15 источников). Evidence provenance, temporal belief states, causal identifiability, predictive dynamics, drift detection and governed reality synchronization; L1 documentary specification; depends on AL-549.

## AL-AR04-551 — Multimodal Perception and Evidence-Guided Attention
- [AL-AR04-551 — мультимодальное восприятие, внимание и активное получение свидетельств](docs/architecture/00AR-04_AL-AR04-551_MULTIMODAL_PERCEPTION_ATTENTION_ACTIVE_OBSERVATION.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-551 (84 сценария, все NOT_STARTED), Research 139 (20 источников). Modality provenance, temporal/spatial alignment, scene hypotheses, attention control, active observation and graceful degradation; L1 documentary specification; depends on AL-550.

## AL-AR04-552 — Unified Semantic Understanding and Compositional Reasoning
- [AL-AR04-552 — формирование понятий, семантические структуры и композиционное рассуждение](docs/architecture/00AR-04_AL-AR04-552_UNIFIED_SEMANTIC_UNDERSTANDING_CONCEPT_FORMATION_COMPOSITIONAL_REASONING.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-552 (84 сценария, все NOT_STARTED), Research 140 (15 источников). L1 documentary specification; depends on AL-551.

## AL-AR04-553 — Algorithmic Reasoning, Mathematical Cognition and Executable Knowledge
- [AL-AR04-553 — алгоритмическое мышление, математическая корректность и исполняемое знание](docs/architecture/00AR-04_AL-AR04-553_ALGORITHMIC_REASONING_MATHEMATICAL_COGNITION_EXECUTABLE_KNOWLEDGE.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-553 (84 сценария, все NOT_STARTED), Research 141 (20 источников). L1 documentary specification; depends on AL-552.

## AL-AR04-554 — Autonomous Scientific Inquiry, Experimental Design and Evidence Discovery
- [AL-AR04-554 — научное исследование, экспериментальный дизайн и обнаружение свидетельств](docs/architecture/00AR-04_AL-AR04-554_AUTONOMOUS_SCIENTIFIC_INQUIRY_EXPERIMENTAL_DESIGN_EVIDENCE_DISCOVERY.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-554 (84 сценария, все NOT_STARTED), Research 142 (24 источника). L1 documentary specification; depends on AL-553.

## AL-AR04-555 — Unified Knowledge Integration, Scientific Theory Formation and Worldview
- [AL-AR04-555 — интеграция знаний, формирование научных теорий и единая картина мира](docs/architecture/00AR-04_AL-AR04-555_UNIFIED_KNOWLEDGE_INTEGRATION_SCIENTIFIC_THEORY_FORMATION_WORLDVIEW.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-555 (84 сценария, все NOT_STARTED), Research 143 (24 источника). L1 documentary specification; depends on AL-554.

## AL-AR04-556 — Unified Reasoning Across Knowledge, Models and Reality
- [AL-AR04-556 — единый механизм рассуждения](docs/architecture/00AR-04_AL-AR04-556_UNIFIED_REASONING_ACROSS_KNOWLEDGE_MODELS_REALITY.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-556 (84 сценария, все NOT_STARTED), Research 144 (24 источника). L1 documentary specification; depends on AL-555.

## AL-AR04-557 — Unified Memory, Experience and Lifelong Learning
- [AL-AR04-557 — память, опыт и непрерывное обучение](docs/architecture/00AR-04_AL-AR04-557_UNIFIED_MEMORY_EXPERIENCE_LIFELONG_LEARNING.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-557 (84 сценария, все NOT_STARTED), Research 145 (24 источника). L1 documentary specification; depends on AL-556.

## AL-AR04-558 — Unified Self-Model, Identity and Autobiographical Continuity
- [AL-AR04-558 — модель себя, идентичность и автобиографическая непрерывность](docs/architecture/00AR-04_AL-AR04-558_UNIFIED_SELF_MODEL_IDENTITY_AUTOBIOGRAPHICAL_CONTINUITY.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-558 (84 сценария, все NOT_STARTED), Research 146 (24 источника). L1 documentary specification; depends on AL-557.

## AL-AR04-559 — Unified Attention, Working Memory and Cognitive Resource Allocation
- [AL-AR04-559 — внимание, рабочая память и распределение вычислительных ресурсов](docs/architecture/00AR-04_AL-AR04-559_UNIFIED_ATTENTION_WORKING_MEMORY_COGNITIVE_RESOURCE_ALLOCATION.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-559 (84 сценария, все NOT_STARTED), Research 147 (24 источника). L1 documentary specification; depends on AL-558.

## AL-AR04-560 — Unified Cognitive Cycles
- [AL-AR04-560 — единые когнитивные циклы](docs/architecture/00AR-04_AL-AR04-560_UNIFIED_COGNITIVE_CYCLES_GLOBAL_INTEGRATION_COHERENT_THOUGHT_EXECUTION.md) — 40 процедур, 250 инвариантов, 15 read-only views, EXP-560 (120 сценариев, NOT_STARTED), Research 148 (24 источника). L1; depends on AL-559.

## Последовательное расширение AL-AR04: цели, планирование, миры и изобретение

Следующие документы добавляют последовательный слой управления целями, планирования, прогнозирования, обнаружения возможностей, композиционного конструирования, автономного исследования и поиска инвариантов. Все документы имеют статус L1: это архитектурные спецификации, а не заявление о завершённой программной реализации.

- [AL-AR04-237 — Иерархия целей, намерений и декомпозиция задач](docs/architecture/00AR-04_AL-AR04-237_GOAL_HIERARCHY_INTENT_DECOMPOSITION_AND_CONFLICT_GOVERNANCE.md) — дерево/граф целей, критерии достижения, зависимости, конфликты, сохранение намерений, приоритетов и истории.
- [AL-AR04-238 — Многоуровневое планирование действий с учётом времени, ресурсов и ограничений](docs/architecture/00AR-04_AL-AR04-238_MULTILEVEL_ACTION_PLANNING_TIME_RESOURCES_AND_CONSTRAINTS.md) — граф действий, временные зависимости, ресурсное расписание, критический путь, альтернативы, мониторинг, перепланирование и восстановление.
- [AL-AR04-239 — Прогнозирование состояний мира и оценка последствий последовательностей действий](docs/architecture/00AR-04_AL-AR04-239_WORLD_STATE_FORECASTING_AND_ACTION_CONSEQUENCE_SIMULATION.md) — снимки мира, модели переходов, многошаговые прогнозы, побочные эффекты, альтернативные матрицы миров, неопределённость и воспроизводимость.
- [AL-AR04-240 — Обнаружение возможностей и генерация новых потенциальных решений](docs/architecture/00AR-04_AL-AR04-240_OPPORTUNITY_DISCOVERY_AND_NOVEL_SOLUTION_GENERATION.md) — поиск функциональных разрывов, неиспользуемых ресурсов, комбинаций, междисциплинарных возможностей, контрпримеров и экспериментов.
- [AL-AR04-241 — Композиционное изобретение новых механизмов из проверенных компонентов и принципов](docs/architecture/00AR-04_AL-AR04-241_COMPOSITIONAL_INVENTION_OF_MECHANISMS_FROM_VERIFIED_COMPONENTS.md) — компонентные контракты, графы механизмов, генерация топологий, эмерджентные функции, анализ отказов и проверка композиций.
- [AL-AR04-242 — Инженерная реализация новых механизмов: от композиционной гипотезы к прототипу, испытаниям и подтверждённым свойствам](docs/architecture/00AR-04_AL-AR04-242_ENGINEERING_REALIZATION_PROTOTYPE_SYNTHESIS_AND_VERIFICATION_VALIDATION.md) — 40 процедур, 40 инвариантов и 40 проектных тестовых сценариев; требования и трассировка, design baseline, цифровые и физические прототипы, verification/validation, испытательные среды, неопределённость, несоответствия, регрессии, воспроизводимость и ограниченная область подтверждения; L1.
- [AL-AR04-243 — Автономное научное исследование: исследовательские программы, конкуренция теорий, экспериментальный выбор и открытие закономерностей](docs/architecture/00AR-04_AL-AR04-243_AUTONOMOUS_SCIENTIFIC_RESEARCH_PROGRAMS_THEORY_COMPETITION_AND_DISCOVERY.md) — 40 процедур, 40 архитектурных инвариантов и 40 проектных тестовых сценариев; исследовательский цикл от пробела в знаниях и конкурирующих гипотез до протокола, данных, анализа, независимой репликации, отрицательных результатов, версионирования теории и передачи проверенного знания в AL-218; L1.
- [AL-AR04-244 — Открытие инвариантов, обнаружение законов и формирование переносимых научных принципов](docs/architecture/00AR-04_AL-AR04-244_INVARIANT_DISCOVERY_LAW_FORMATION_AND_TRANSFERABLE_SCIENTIFIC_PRINCIPLES.md) — 40 процедур, 40 архитектурных инвариантов и 40 проектных тестовых сценариев; типы инвариантности, классы преобразований, симметрии, причинная и масштабная устойчивость, контрпримеры, независимость свидетельств, границы применимости, перенос между доменами, версионирование и передача ограниченного знания в AL-218/AL-215; L1.
- [AL-AR04-245 — Обнаружение скрытых переменных, латентных структур и неизвестных измерений мира](docs/architecture/00AR-04_AL-AR04-245_LATENT_VARIABLES_HIDDEN_STRUCTURES_AND_UNKNOWN_DIMENSIONS.md) — 40 процедур, 40 архитектурных инвариантов и 40 проектных тестовых сценариев; анализ остатков и ошибок измерения, латентные факторы и скрытые состояния, прокси и смешивающие факторы, пропуски MCAR/MAR/MNAR, идентифицируемость, наблюдательная эквивалентность, различающие измерения, неизвестные неизвестные, контрфактические миры и трассируемая передача знания; L1.
- [AL-AR04-246 — Обнаружение причинных механизмов, реконструкция скрытых цепей взаимодействия и проверка причинных моделей](docs/architecture/00AR-04_AL-AR04-246_CAUSAL_MECHANISM_DISCOVERY_HIDDEN_INTERACTION_CHAINS_AND_CAUSAL_MODEL_VALIDATION.md) — 40 процедур, 41 архитектурный инвариант и 41 проектный тестовый сценарий; причинные estimands, конкурирующие DAG/SCM, реконструкция механизмов, медиация, конфаундинг, обратные связи, контрфактические эффекты, идентифицируемость, анализ чувствительности, различающие эксперименты и границы переноса; L1.
- [AL-AR04-247 — Моделирование сложных систем, взаимодействующих причинных сетей, эмерджентных свойств и коллективного поведения](docs/architecture/00AR-04_AL-AR04-247_COMPLEX_SYSTEMS_INTERACTING_CAUSAL_NETWORKS_EMERGENCE_AND_COLLECTIVE_BEHAVIOR.md) — 40 процедур, 40 архитектурных инвариантов и 40 проектных тестовых сценариев; границы систем, микросостояния/макросостояния, сети и обратные связи, нелинейность, режимы, самоорганизация, коллективное поведение, каскады, устойчивость/резильентность, агентные и гибридные модели, калибровка, нулевые модели, робастность и CPU-first исполнение; L1.
- [AL-AR04-248 — Адаптация сложных систем, обучение на системной динамике, коэволюция компонентов и изменение правил взаимодействия](docs/architecture/00AR-04_AL-AR04-248_ADAPTATION_LEARNING_COEVOLUTION_AND_INTERACTION_RULE_CHANGE.md) — 40 процедур, 40 архитектурных инвариантов и 40 проектных тестовых сценариев; адаптивные единицы, пластичность, обучение, память, обновление правил, социальная передача, коэволюция, нишестроительство, отбор и дрейф, компромиссы, генерализация, maladaptation, path dependence, безопасное самоизменение и CPU-first исполнение; L1.

- [AL-AR04-249 — Метаобучение, адаптация механизмов обучения и управление тем, как система учится учиться](docs/architecture/00AR-04_AL-AR04-249_METALEARNING_ADAPTATION_OF_LEARNING_MECHANISMS.md) — 40 процедур, 40 архитектурных инвариантов и 40 проектных тестовых сценариев; раздельные объектный и метауровень, algorithm selection, task meta-features, nested evaluation, защита от leakage и benchmark overfitting, continual learning, forgetting/interference, transfer, meta-exploration, CPU-first и governance с неизменяемым baseline и rollback; L1.

- [AL-AR04-250 — Автоматическое открытие, конструирование и проверка новых алгоритмов обучения](docs/architecture/00AR-04_AL-AR04-250_AUTOMATED_DISCOVERY_AND_SYNTHESIS_OF_NEW_LEARNING_ALGORITHMS.md) — 40 процедур, 40 архитектурных инвариантов и 40 проектных тестовых сценариев; формализация алгоритмических пробелов, поиск в пространстве программ, program synthesis, CEGIS-подобный цикл контрпримеров, эволюционная/LLM-assisted генерация, формальная и эмпирическая проверка, novelty/prior-art, независимая оценка, CPU-first и governance; L1.**Примечание по идентификаторам:** в репозитории уже существует нормативный AL-AR04-236 — «Метакогнитивный выбор когнитивных механизмов, переключение стратегий и ресурсно-рациональное управление». Поэтому этот идентификатор сохранён без изменений. Для обнаружения и анализа ошибок прогнозирования документы используют существующий AL-AR04-220; AL-AR04-236 может выбирать когнитивные операторы для такого анализа. Новые документы не переопределяют существующие номера.
- [AL-AR04-251 — Самоорганизация алгоритмических структур, иерархий и функциональных подсистем единого разума](docs/architecture/00AR-04_AL-AR04-251_SELF_ORGANIZATION_OF_ALGORITHMIC_STRUCTURES.md) — 40 процедур, 40 архитектурных инвариантов, 40 проектных тестовых сценариев и 50 типов данных; граф зависимостей, контрактная композиция, функциональные кластеры, иерархии навыков, синергия, проверка эмерджентных свойств, координация, CPU-first, безопасность, lineage, миграция и rollback; L1.
- [AL-AR04-252 — Динамическая реконфигурация когнитивной архитектуры, адаптивное переключение подсистем и управление структурными изменениями](docs/architecture/00AR-04_AL-AR04-252_DYNAMIC_COGNITIVE_ARCHITECTURE_RECONFIGURATION.md) — 40 процедур, 40 архитектурных инвариантов, 40 проектных тестовых сценариев и 51 тип данных; обнаружение потребности в адаптации, прогноз, sandbox, shadow execution, миграция состояния, runtime assurance, безопасное переключение, стабилизация, rollback, защита от thrashing и CPU-first; L1.
- [AL-AR04-253 — Непрерывное самонаблюдение, обнаружение архитектурного дрейфа и проверка целостности когнитивного состояния](docs/architecture/00AR-04_AL-AR04-253_CONTINUOUS_SELF_OBSERVATION_AND_INTEGRITY.md) — 40 процедур, 40 архитектурных инвариантов, 40 проектных тестовых сценариев и 51 тип данных; runtime-сверка, граф фактического исполнения, целостность памяти, provenance, причинные трассы, архитектурный и поведенческий дрейф, UNKNOWN-вердикты, аудит наблюдателя и CPU-first; L1.
- [AL-AR04-254 — Согласование свидетельств, разрешение противоречий и формирование целостной модели знаний](docs/architecture/00AR-04_AL-AR04-254_EVIDENCE_RECONCILIATION_AND_KNOWLEDGE_COHERENCE.md) — 40 процедур, 40 архитектурных инвариантов, 40 проектных тестовых сценариев и 55 типов данных; provenance, временной и контекстный анализ, независимость источников, конкурирующие гипотезы, локальное reasoning, ревизия знаний и безопасное воздержание; L1.
- [AL-AR04-255 — Построение многоуровневой динамической модели мира на основе согласованных знаний](docs/architecture/00AR-04_AL-AR04-255_MULTISCALE_DYNAMIC_WORLD_MODEL_CONSTRUCTION.md) — 40 процедур, 40 архитектурных инвариантов, 40 проектных тестовых сценариев и 71 тип данных; объектные, процессные, событийные, пространственные, временные, причинные и динамические слои, микро-/мезо-/макромасштабы, матрицы миров и изолированные контрфактические симуляции; L1.
- [AL-AR04-256 — Контрфактическое ветвление, мысленные эксперименты и исследование альтернативных траекторий](docs/architecture/00AR-04_AL-AR04-256_COUNTERFACTUAL_BRANCHING_AND_ALTERNATIVE_TRAJECTORIES.md) — 40 процедур, 40 архитектурных инвариантов, 40 проектных тестовых сценариев и 75 типов данных; abduction–action–prediction, branch point, held-fixed conditions, изоляция виртуальных миров, сценарные деревья, причинные трассы, многомерные исходы, анализ неопределённости и ретроспективная калибровка; L1.


## AL-AR04-257 — Калибровка модели мира по фактическим исходам
- [AL-AR04-257 — калибровка модели мира по фактическим исходам и замкнутый контур обратной связи](docs/architecture/00AR-04_AL-AR04-257_REALITY_GROUNDED_MODEL_CALIBRATION_AND_OUTCOME_FEEDBACK.md) — 40 процедур, 40 инвариантов, 40 проектных тестовых сценариев и 50 проектных типов данных. Статус L1; реализация и выполнение тестов не заявляются.


## AL-AR04-258 — адаптивное управление познавательным циклом
- [AL-AR04-258 — адаптивное управление познавательным циклом и метарассуждение](docs/architecture/00AR-04_AL-AR04-258_ADAPTIVE_COGNITIVE_CYCLE_CONTROL_AND_METAREASONING.md) — 40 процедур, 40 архитектурных инвариантов, 40 проектных тестовых сценариев и 50 проектных типов данных. Статус L1; реализация и выполнение тестов не заявляются.


## AL-AR04-259 — формирование и развитие понятий
- [AL-AR04-259 — формирование, проверка и развитие понятий единого разума](docs/architecture/00AR-04_AL-AR04-259_CONCEPT_FORMATION_AND_CONCEPTUAL_DEVELOPMENT.md) — 40 процедур, 40 инвариантов, 40 проектных тестов и 50 типов данных; статус L1.


## AL-AR04-260 — композиционное мышление
- [AL-AR04-260 — композиционное мышление и конструирование новых понятий](docs/architecture/00AR-04_AL-AR04-260_COMPOSITIONAL_THINKING_AND_CONCEPT_CONSTRUCTION.md) — 40 процедур, 40 инвариантов, 40 проектных тестовых сценариев и 50 типов данных; статус L1.

## AL-AR04-261 — управляемое воображение и альтернативные миры
- [AL-AR04-261 — управляемое воображение и моделирование альтернативных миров](docs/architecture/00AR-04_AL-AR04-261_CONTROLLED_IMAGINATION_AND_ALTERNATIVE_WORLD_SIMULATION.md)
- [AL-AR04-262 — научные мысленные эксперименты и стресс-тестирование гипотез](docs/architecture/00AR-04_AL-AR04-262_SCIENTIFIC_THOUGHT_EXPERIMENTS_AND_HYPOTHESIS_STRESS_TESTING.md)
- [AL-AR04-263 — обнаружение закономерностей, инвариантов и кандидатов научных законов](docs/architecture/00AR-04_AL-AR04-263_LAWFUL_REGULARITY_AND_SCIENTIFIC_LAW_DISCOVERY.md) — 39 процедур, 40 инвариантов, 40 проектных тестов и 65 типов данных; статус L1.

## AL-AR04-264 — формирование научных гипотез и выбор информативной проверки
- [AL-AR04-264 — формирование научных гипотез и выбор наиболее информативной проверки](docs/architecture/00AR-04_AL-AR04-264_SCIENTIFIC_HYPOTHESIS_FORMATION_AND_INFORMATIVE_EXPERIMENT_SELECTION.md) — 40 процедур, 40 инвариантов, 40 проектных тестов и 63 типа данных; статус L1.

## AL-AR04-265 — причинное объяснение и реконструкция механизмов
- [AL-AR04-265 — причинное научное объяснение, реконструкция механизмов и контрфактический анализ](docs/architecture/00AR-04_AL-AR04-265_CAUSAL_EXPLANATION_MECHANISM_RECONSTRUCTION_AND_COUNTERFACTUAL_ANALYSIS.md) — 40 процедур, 40 инвариантов, 40 проектных тестов и 88 типов данных; статус L1.

## AL-AR04-266 — сложные системы, эмерджентность и самоорганизация
- [AL-AR04-266 — моделирование сложных систем, эмерджентность, самоорганизация и межмасштабная динамика](docs/architecture/00AR-04_AL-AR04-266_COMPLEX_SYSTEMS_EMERGENCE_SELF_ORGANIZATION_AND_MULTISCALE_DYNAMICS.md) — 40 процедур, 40 инвариантов, 40 проектных тестов и 103 типа данных; статус L1.

## AL-AR04-267 — непрерывная адаптация и обучение на опыте
- [AL-AR04-267 — непрерывная адаптация, обучение на опыте и формирование устойчивых навыков](docs/architecture/00AR-04_AL-AR04-267_CONTINUAL_ADAPTATION_EXPERIENCE_BASED_LEARNING_AND_STABLE_SKILL_FORMATION.md) — 40 процедур, 40 инвариантов, 40 проектных тестов и 137 типов данных; статус L1.

## AL-AR04-268 — управление целями и разрешение конфликтов
- [AL-AR04-268 — управление целями, мотивационными основаниями, приоритетами и конфликтами](docs/architecture/00AR-04_AL-AR04-268_GOAL_GOVERNANCE_MOTIVATION_PRIORITY_AND_CONFLICT_RESOLUTION.md) — 40 процедур, 40 инвариантов, 40 проектных тестов и 136 типов данных; статус L1. Разделяет управление целями (AL268), их иерархию и декомпозицию (AL237), планирование (AL238).


## AL-AR04-269 — моделирование психических состояний и перспектив других участников
- [AL-AR04-269 — моделирование психических состояний других участников, перспектив и убеждений](docs/architecture/00AR-04_AL-AR04-269_MENTAL_STATE_MODELING_PERSPECTIVE_AND_BELIEF_REASONING.md) — 40 процедур, 40 архитектурных инвариантов, 40 проектных тестовых сценариев и 82 проектных типа данных; эпистемический доступ, убеждения и ложные убеждения, цели и намерения, ограниченная рациональность, рекурсивная ментализация, эгоцентрический аудит, неопределённость, приватность и защита от манипулятивного применения; L1.


## AL-AR04-270 — совместные намерения, коллективные цели и координация действий
- [AL-AR04-270 — моделирование совместных намерений, коллективных целей и координации действий](docs/architecture/00AR-04_AL-AR04-270_JOINT_INTENTIONS_COLLECTIVE_GOALS_AND_COORDINATION.md) — 40 процедур, 40 архитектурных инвариантов, 40 проектных тестовых сценариев и 112 проектных типов данных; совместная цель и индивидуальные цели, добровольные обязательства, представление общей задачи, роли и полномочия, распределённая память, передача задач, синхронизация, совместное руководство, коллективные решения, конфликты, выход участников и командное обучение; L1.


## AL-AR04-271 — моделирование социальных норм, коллективных правил, взаимных обязательств и институциональной памяти

- Добавлена спецификация `docs/architecture/00AR-04_AL-AR04-271_SOCIAL_NORMS_COLLECTIVE_RULES_AND_INSTITUTIONAL_MEMORY.md` (77 876 символов).
- 40 процедур AL271.01–AL271.40; 40 инвариантов INV271-01–INV271-40; 40 проектных тестовых сценариев T271-01–T271-40; 90 проектных типов данных.
- Разделены описательная регулярность и предписание; социальные, правовые, моральные, договорные, организационные и технические нормы; фактическая власть, полномочия и легитимность; действительность, применимость и эффективность.
- Формализованы происхождение норм, принятие и признание, область действия, юрисдикции, коллизии, исключения, взаимные обязательства, апелляции, прецеденты, версии и институциональная память.
- Сохранены UNKNOWN, provenance, право на несогласие, приватность, человеческое подтверждение и запрет автоматического исполнения нормативных требований.
- Научные основания: Gelfand et al. (2024), DOI 10.1146/annurev-psych-033020-013319; van Kleef (2024), DOI 10.1016/j.copsyc.2024.101919; Molho et al. (2024), DOI 10.1016/j.copsyc.2024.101913; Zimmermann (2025), DOI 10.1093/isagsq/ksaf013; Bernstein et al. (2025), DOI 10.1017/9781009560986; Nature Communications (2024), DOI 10.1038/s41467-024-44999-5; Policy Studies Journal (2026), DOI 10.1111/psj.70124.
- Статус L1; реализация, исполнение тестов и независимая валидация не заявляются.


## AL-AR04-272 — моделирование коллективной идентичности, принадлежности, границ групп и межгрупповых отношений

- Добавлена спецификация `docs/architecture/00AR-04_AL-AR04-272_COLLECTIVE_IDENTITY_GROUP_MEMBERSHIP_AND_INTERGROUP_RELATIONS.md` (79 228 символов).
- 40 процедур AL272.01–AL272.40; 40 инвариантов INV272-01–INV272-40; 40 проектных тестовых сценариев T272-01–T272-40; 90 проектных типов данных.
- Разделены группа, категория, агрегат, сеть, организация, самоидентификация и внешняя категоризация; формальное членство и субъективная принадлежность; множественные и контекстные идентичности.
- Описаны динамические границы, подгруппы, представительство, внутренние разногласия, контакт, сотрудничество, конкуренция, конфликт, поляризация и надгрупповая идентичность.
- Закреплены запрет групповых обобщений об индивидах, защита чувствительных данных, UNKNOWN и воздержание от вывода при недостаточных основаниях.
- Научные основания: Kish Bar-On (2026), DOI 10.1080/09515089.2024.2398622; Čehajić-Clancy & Halperin (2024), DOI 10.1038/s44159-024-00330-z; Lu et al. (2025), DOI 10.1016/j.jesp.2024.104681; Roth et al. (2025), DOI 10.1080/15298868.2025.2526465; Geppert et al. (2025), DOI 10.1111/jasp.13090; Nature Reviews Psychology (2026), DOI 10.1038/s44159-025-00523-0; Richards & Nolan (2025), DOI 10.1177/00332941251409158; Political Psychology (2026), DOI 10.1111/pops.70171; Cocco et al. (2024), DOI 10.1177/10888683231203141.
- Статус L1; реализация, исполнение тестов и независимая валидация не заявляются.


## AL-AR04-273 — моделирование культур, традиций, коллективной памяти и межпоколенческой передачи знаний

- Добавлена спецификация `docs/architecture/00AR-04_AL-AR04-273_CULTURE_TRADITIONS_COLLECTIVE_MEMORY_AND_INTERGENERATIONAL_TRANSMISSION.md` (90 756 символов).
- 40 процедур AL273.01–AL273.40; 40 инвариантов INV273-01–INV273-40; 40 проектных тестовых сценариев T273-01–T273-40; 100 проектных типов данных.
- Разделены культурные элементы, знания, навыки, практики, традиции, ритуалы, индивидуальная и коллективная память, архивы и публичные нарративы.
- Описаны вертикальная, горизонтальная, косвенная и институциональная передача; социальное обучение, смещения передачи, точность, вариативность, инновации, кумулятивные изменения, утрата и реконструкция.
- Добавлены аудит репрезентативности, права носителей, культурная чувствительность и цифровое сохранение с контролем целостности и лицензий.
- Научные основания: Nichols et al. (2024), DOI 10.1017/ehs.2024.2; Developmental Review (2024), DOI 10.1016/j.dr.2024.101147; Morgan & Feldman (2025), DOI 10.1038/s41562-024-02035-y; Colagè & d’Errico (2025), DOI 10.1371/journal.pone.0325059; Wang et al. (2025), DOI 10.3390/su17198596; Applied Cognitive Psychology (2024), DOI 10.1002/acp.4213; Missiou (2024), DOI 10.21066/carcl.libri.13.2.2; Ammar et al. (2025), DOI 10.1371/journal.pcbi.1013785; Chimento & Aplin (2024), DOI 10.1086/730110; Hallam (2024), DOI 10.1007/s12124-024-09865-5.
- Статус L1; реализация, исполнение тестов и независимая валидация не заявляются.


## AL-AR04-274 — моделирование языка, семантики, прагматики и контекстного понимания коммуникации

- Добавлена спецификация `docs/architecture/00AR-04_AL-AR04-274_LANGUAGE_SEMANTICS_PRAGMATICS_AND_CONTEXTUAL_UNDERSTANDING.md` (размер проверяется по итоговой версии файла).
- 40 процедур AL274.01–AL274.40; 40 инвариантов INV274-01–INV274-40; 40 проектных тестовых сценариев T274-01–T274-40; 100 проектных типов данных.
- Разделены исходный сигнал, распознавание, грамматический разбор, буквальный смысл, контекстное значение, пресуппозиции, импликатуры, речевые акты и гипотезы намерений.
- Формализованы общее основание коммуникации, перспективы участников, референция, неоднозначность, уточнение, ирония, метафоры, модальность, отрицание, контрфактические высказывания и мультимодальные сигналы.
- Сохранены provenance, альтернативы, UNKNOWN, история исправлений, культурная и языковая вариативность и ограничения выводов о намерениях людей.
- Научные основания: Rubio-Fernandez & Harris (2026), DOI 10.1146/annurev-linguistics-041824-032410; Li et al. (2026), DOI 10.1016/j.cognition.2025.106300; Dietrich et al. (2024), DOI 10.1017/langcog.2024.45; Tang et al. (2025), DOI 10.1016/j.bandl.2025.105582; Stern & Piñango (2026), DOI 10.1016/j.cognition.2025.106336; Główka et al. (2024), DOI 10.1016/j.cogsys.2024.101293; Portelance et al. (2024), DOI 10.1111/cogs.13448; Ifantidou (2025), DOI 10.1016/j.pragma.2025.09.003; Pragmatic communication and Theory of Mind (2025), PMID 40808465.
- Статус L1; реализация, исполнение тестов и независимая валидация не заявляются.


## AL-AR04-275 — моделирование внутреннего языка мышления, символических представлений и преобразования мыслей между различными формами кодирования

- Спецификация: `docs/architecture/00AR-04_AL-AR04-275_INTERNAL_LANGUAGE_OF_THOUGHT_SYMBOLIC_REPRESENTATIONS_AND_CROSS_MODAL_TRANSFORMATIONS.md`.
- 40 процедур AL275.01–AL275.40; 40 архитектурных инвариантов INV275-01–INV275-40; 40 проектных тестовых сценариев T275-01–T275-40; 128 проектных типов данных.
- Определены символические, предикатные, графовые, событийные, пространственные, временные, причинные, количественные, процедурные, языковые, визуальные, моторные и векторные представления.
- Формализованы композиционность, заземление символов, межмодальное и межъязыковое преобразование, semantic diff, потери, добавления, обратимость, перспективы и трассировка.
- Закреплены различия между смыслом и меткой, аналогией и эквивалентностью, векторной близостью и логическим тождеством; сохранены provenance, UNKNOWN, версии и разделение реального мира/модели/симуляции.
- Научные основания: Coco & Keller (2026), DOI 10.1111/cogs.70185; Liang et al. (2026), DOI 10.1016/j.neuron.2026.05.024; Olivier & Bouraoui (2025), PMLR 284; Hagoort & Özyürek (2025), DOI 10.1111/tops.12728; Elmoznino et al. (2024), arXiv:2410.14817; Lande (2024), DOI 10.1002/wcs.1691; Zhou et al. (2024), DOI 10.1016/j.cognition.2023.105711; Furlong et al. (2026), DOI 10.1038/s41467-026-75703-4; Li et al. (2025), DOI 10.1016/j.patcog.2025.111728; van Bergen et al. (2026), DOI 10.1016/j.neunet.2025.108407.
- Статус L1; программная реализация, выполнение тестов и независимая валидация не заявляются.


## AL-AR04-276 — операции внутреннего мышления, логические преобразования, вывод и построение новых мыслительных структур

- Спецификация: `docs/architecture/00AR-04_AL-AR04-276_INTERNAL_THOUGHT_OPERATIONS_LOGICAL_TRANSFORMATIONS_AND_INFERENCE.md`.
- 40 процедур AL276.01–AL276.40; 40 архитектурных инвариантов INV276-01–INV276-40; 40 проектных тестовых сценариев T276-01–T276-40; 141 проектный тип данных.
- Формализованы дедукция, индукция, абдукция, аналогия, контрпримерный поиск, унификация, подстановка, проверка доказательств, работа с противоречиями и неполнотой, прямой/обратный вывод, переписывание выражений, композиция новых структур, систематичность, ресурсный контроль и воспроизведение трасс.
- Разделены корректность операции, истинность предпосылок и соответствие результата реальности; сохранены provenance, UNKNOWN, альтернативы, отрицательные результаты, история конфликтов и границы применимости.
- Научные основания: *The emergence of compositionality in a brain-inspired cognitive architecture* (2024), DOI 10.1016/j.cogsys.2024.101215; Rule et al. (2024), DOI 10.1038/s41467-024-50966-x; Zheng et al. (ICLR 2026); *Cognitive Foundations for Reasoning and Their Manifestation in LLMs* (2025/2026); *Reasoning under limited knowledge and resources* (2026), DOI 10.1016/j.cogsys.2026.101477; *Analogical reasoning from a context-update perspective* (2026), DOI 10.1016/j.cogsys.2026.101479; *The Reasoning Error About Reasoning* (2026); LogiDynamics (2025); Gjerde et al. (2025).
- Статус L1; программная реализация, исполнение тестов и независимая валидация не заявляются.


## AL-AR04-277 — модель собственных когнитивных возможностей, ограничений и калибровка метакогнитивных оценок

- Спецификация: `docs/architecture/00AR-04_AL-AR04-277_COGNITIVE_SELF_MODEL_CAPABILITY_LIMITS_AND_METACOGNITIVE_CALIBRATION.md`.
- 40 процедур AL277.01–AL277.40; 40 архитектурных инвариантов INV277-01–INV277-40; 40 проектных тестовых сценариев T277-01–T277-40; 133 проектных типа данных.
- Формализованы реестр компетенций, различение заявленной и продемонстрированной способности, доменные границы, калибровка и разрешающая способность уверенности, самооценка, перенос, сдвиг распределения, деградация, интерференция, независимая проверка и декларация ограничений.
- Разграничено с существующим AL236: AL236 выбирает когнитивные механизмы и переключает стратегии; AL277 строит проверяемый профиль возможностей и ограничений для использования контроллером.
- Научные основания: Fleming (2024), DOI 10.1146/annurev-psych-022423-032425; Rahnev (2025), DOI 10.1038/s41467-025-56117-0; Grinschgl et al. (2025), DOI 10.1016/j.jrp.2025.104606; Fleming (2026), DOI 10.1038/s41583-026-01081-x; Hennecke & Kulkarni (2024), DOI 10.1016/j.copsyc.2024.101861; Ball & Richardson (2025), DOI 10.3390/jintelligence13010005; Badre (2025), DOI 10.1146/annurev-psych-022024-103901; Russell & Wefald (1991), DOI 10.1016/0004-3702(91)90015-C.
- Статус L1; программная реализация, выполнение тестов и независимая валидация не заявляются.


## AL-AR04-278 — модель внимания, информационной значимости и распределения вычислительных ресурсов

- Спецификация: `docs/architecture/00AR-04_AL-AR04-278_ATTENTION_INFORMATION_PRIORITY_AND_COMPUTE_RESOURCE_ALLOCATION.md`.
- 40 процедур AL278.01–AL278.40; 40 архитектурных инвариантов INV278-01–INV278-40; 40 проектных тестовых сценариев T278-01–T278-40; 170 проектных типов данных.
- Формализованы многокритериальная значимость сигналов, связь с целями, диагностичность, ожидаемый информационный выигрыш, полезность, срочность, риск пропуска, вычислительная стоимость, Парето-приоритеты, очереди, прерывания, сохранение и восстановление рабочего контекста, защита от голодания, перегрузка, активный сбор информации и аудит предвзятости внимания.
- Разграничение: AL236 выбирает когнитивные операторы и переключает стратегии; AL277 оценивает возможности; AL278 управляет вниманием, очередями и выделением вычислительных ресурсов.
- Научные основания: Geng et al. (2026), DOI 10.1146/annurev-vision-102122-112153; Allen et al. (2025), DOI 10.1177/17470218241258102; Wegner-Clemens et al. (2024), DOI 10.1002/wcs.1675; Murray & Amaya (2024), DOI 10.1002/wcs.1693; Doyle et al. (2025), DOI 10.3758/s13414-024-03008-z; Gottlieb (2023), DOI 10.1177/09637214221142778; Unsworth et al. (2024), DOI 10.3758/s13423-024-02516-1.
- Статус L1; программная реализация, выполнение тестов и независимая валидация не заявляются.


## AL-AR04-279 — модель рабочей памяти, временного удержания информации и управления активными когнитивными состояниями

- Спецификация: `docs/architecture/00AR-04_AL-AR04-279_WORKING_MEMORY_TEMPORARY_MAINTENANCE_AND_ACTIVE_COGNITIVE_STATE_MANAGEMENT.md`.
- 40 процедур AL279.01–AL279.40; 40 архитектурных инвариантов INV279-01–INV279-40; 40 проектных тестовых сценариев T279-01–T279-40; 176 проектных типов данных.
- Формализованы активный рабочий набор, классы временного удержания, мультимодальное связывание, ограниченная ёмкость, интерференция, извлечение долговременных знаний, версии, изоляция контекстов, снимки когнитивного состояния, checkpoints, вытеснение, архивирование, восстановление, идемпотентность и передача контекста в AL276.
- Разграничение: AL278 управляет приоритетом и вычислительными квотами; AL279 — состоянием удерживаемой информации; AL276 — операциями мышления над рабочим содержимым.
- Научные основания: Allen, Baddeley & Hitch (2026), DOI 10.1016/j.tics.2026.04.001; Hitch et al. (2024), DOI 10.1177/17470218241290909; Allen et al. (2025), DOI 10.1177/17470218241258102; Cowan & Bao (2024), PMC12143923; Egner (2023), DOI 10.1038/s44159-023-00234-4.
- Статус L1; программная реализация, выполнение тестов и независимая валидация не заявляются.


## AL-AR04-280 — модель долговременной памяти, консолидации знаний и реконструкции прошлого опыта

- Спецификация: `docs/architecture/00AR-04_AL-AR04-280_LONG_TERM_MEMORY_CONSOLIDATION_AND_EXPERIENCE_RECONSTRUCTION.md`.
- 92 750 символов; 40 процедур AL280.01–AL280.40; 40 архитектурных инвариантов INV280-01–INV280-40; 40 проектных тестовых сценариев T280-01–T280-40; 186 проектных типов данных.
- Разделены эпизодическая, семантическая, процедурная, ассоциативная и проспективная память; формализованы селективная консолидация, независимость источников, абстрагирование, схемы и исключения, извлечение и реконструкция прошлого, реконсолидация, забывание/недоступность, дрейф, отрицательный перенос и lineage.
- Разграничение: AL279 управляет рабочей памятью; AL280 — долговременными эпизодами, знаниями и навыками; AL267 — непрерывной адаптацией; AL277 — подтверждёнными возможностями.
- Научные основания: Finley (2025), DOI 10.3389/fcogn.2024.1505549; обзоры консолидации памяти (2024–2025); Tarder-Stoll et al. (2026), DOI 10.1152/physrev.00005.2025; Bailey & Smith (2024), DOI 10.1038/s44159-024-00367-0; Mekbib & McDonough (2025), DOI 10.1002/acn3.52290.
- Статус L1; программная реализация, выполнение тестов и независимая валидация не заявляются.


## AL-AR04-281 — ассоциативный поиск, индексирование и извлечение знаний

- Спецификация: `docs/architecture/00AR-04_AL-AR04-281_ASSOCIATIVE_MEMORY_INDEXING_AND_KNOWLEDGE_RETRIEVAL.md`.
- 62 657 символов; 40 процедур AL281.01–AL281.40; 40 инвариантов INV281-01–INV281-40; 40 проектных тестовых сценариев T281-01–T281-40; 166 проектных типов данных.


## AL-AR04-282 — обнаружение новых знаний через пересечение ассоциаций и объединение ранее раздельных представлений

- Спецификация: `docs/architecture/00AR-04_AL-AR04-282_CROSS_ASSOCIATIVE_KNOWLEDGE_DISCOVERY_AND_NOVELTY_VALIDATION.md`.
- 56 181 символ; 40 процедур AL282.01–AL282.40; 40 инвариантов INV282-01–INV282-40; 40 проектных тестовых сценариев T282-01–T282-40; 287 проектных типов данных.
- Формализованы междисциплинарные мосты, многошаговые и высокопорядковые комбинации, структурные аналогии, поиск неявных отношений, оценка новизны относительно корпуса, проверка контрпримеров, зависимостей источников и различающих предсказаний.
- Новизна, неожиданность, полезность и достоверность оцениваются раздельно; неполный поиск возвращает UNKNOWN. Подтверждённая World Model автоматически не изменяется.
- Научные основания включают literature-based discovery, combinatorial scientific discovery, computational scientific discovery и современные обзоры AI for Science.
- Статус L1; реализация, выполнение тестов и независимая валидация не заявляются.- Формализованы многоканальная индексация, диагностичный выбор подсказок, точный и контекстный поиск, ассоциативное распространение по типизированному графу, pattern completion и pattern separation, аналогический и контрпримерный поиск, раздельные оценки релевантности и достоверности, трассировка и CPU-first каскад.
- Научные основания: Cornell et al. (2024), DOI 10.1177/09567976231215298; Hasselmo (2024), DOI 10.1002/hipo.23676; García-Rueda et al. (2025), DOI 10.3390/neurosci6010013; Wahlheim et al. (2024), DOI 10.1016/j.jml.2024.104554; Chen et al. (2024), DOI 10.1016/j.knosys.2024.111446.
- Статус L1; реализация, выполнение тестов и независимая валидация не заявляются.


## AL-AR04-283 — обнаружение закономерностей в последовательностях событий, повторяющихся структурах и временных зависимостях

- Спецификация: `docs/architecture/00AR-04_AL-AR04-283_TEMPORAL_SEQUENCE_PATTERN_DISCOVERY_AND_EVENT_DYNAMICS.md`.
- 57 771 символ; 40 процедур AL283.01–AL283.40; 40 инвариантов INV283-01–INV283-40; 40 проектных тестовых сценариев T283-01–T283-40; 332 проектных типа данных.
- Формализованы частичный порядок событий, интервальное и неопределённое время, частые и редкие эпизоды, повторяющиеся последовательности, задержки, периоды, сезонность, циклы, смены режимов, дрейф, ветвления процессов и временные инварианты.
- Разделены event time, ingestion time, processing time и observation time; предшествование не считается причинностью; реконструированные события не выдаются за наблюдавшиеся.
- Научные основания: sequential pattern detection, episode mining, temporal duration-based patterns, temporal point processes и rare temporal pattern mining.
- Статус L1; реализация, выполнение тестов и независимая валидация не заявляются.

## AL-AR04-284 — обнаружение пространственных закономерностей, геометрических отношений, траекторий и структур движения

- Спецификация: `docs/architecture/00AR-04_AL-AR04-284_SPATIAL_PATTERN_GEOMETRIC_RELATION_AND_MOTION_DISCOVERY.md`.
- 63 668 символов; 40 процедур AL284.01–AL284.40; 40 инвариантов INV284-01–INV284-40; 40 проектных тестовых сценариев T284-01–T284-40; 366 проектных типов данных.
- Формализованы системы координат и неопределённость, топологические и метрические отношения, геометрические повторы, симметрии, пространственные кластеры, траектории, кинематика, совместное движение, контакты-кандидаты, маршруты, деформации и изменение конфигураций.
- Разделены измеренная, зарегистрированная, реконструированная, семантическая, симуляционная и контрфактическая геометрия; геометрическая ассоциация не считается причинностью.
- Научные основания: trajectory mining, географические последовательные паттерны, качественное пространственное рассуждение, геометрические признаки и пространственно-временные графы знаний.
- Статус L1; реализация, выполнение тестов и независимая валидация не заявляются.

## AL-AR04-285 — обнаружение взаимодействий объектов и потоков вещества, энергии, информации и ограничений

- Спецификация: `docs/architecture/00AR-04_AL-AR04-285_OBJECT_INTERACTION_AND_MATTER_ENERGY_INFORMATION_FLOW_DISCOVERY.md`.
- 67 388 символов; 40 процедур AL285.01–AL285.40; 40 инвариантов INV285-01–INV285-40; 40 проектных тестовых сценариев T285-01–T285-40; 383 проектных типа данных.
- Формализованы типы взаимодействий, мультиплексные сети, потоки вещества/энергии/импульса/информации/управления, балансы, преобразователи, накопители, задержки, потери, узкие места, обратные связи, каскады, синергия, резервирование и деградация.
- Разделены физический сигнал, сообщение и семантическая интерпретация; потоковый путь, наблюдаемая передача и причинный механизм; измеренные и реконструированные взаимодействия. Балансовая невязка и неизмеренные потери не скрываются.
- Научные основания включают обзоры информационной теории сложных систем, устойчивости сетей, state-dependent causality, flow-based resilience, синергетической информации и каскадных переходов.
- Статус L1; реализация, исполнение тестов и независимая валидация не заявляются.

## AL-AR04-286 — обнаружение свойств объектов, состояний и закономерностей перехода между состояниями

- Спецификация: `docs/architecture/00AR-04_AL-AR04-286_OBJECT_STATE_PROPERTY_AND_STATE_TRANSITION_DISCOVERY.md`.
- 47 576 символов; 40 процедур AL286.01–AL286.40; 40 инвариантов INV286-01–INV286-40; 40 проектных тестовых сценариев T286-01–T286-40; 108 проектных типов данных.
- Формализованы идентичность объектов, определения и значения свойств, временная модель, снимки/эпизоды состояний, переходы, ветвления, циклы, скрытые состояния, динамические режимы, точки изменения, причинные гипотезы и проверка переносимости.
- Разделены объект, свойство, значение, состояние, режим динамики и переход; неизвестные/неизмеренные/конфликтующие значения не подменяются нулём или догадкой.
- Связи с AL283–AL285 заданы через контракты; корреляция и временное предшествование не считаются причинностью.
- Научные основания включают обзоры идентификации гибридных систем, системной идентификации, обнаружения изменений в динамических графах, объектно-центричного process mining и скрытых динамических состояний.
- Статус L1; реализация, выполнение тестов и независимая валидация не заявляются.


## AL-AR04-287 — обнаружение функций объектов, функциональных возможностей и закономерностей преобразования входов в выходы

- Спецификация: `docs/architecture/00AR-04_AL-AR04-287_FUNCTIONAL_CAPABILITY_AND_INPUT_OUTPUT_TRANSFORMATION_DISCOVERY.md`.
- 48 952 символа; 40 процедур AL287.01–AL287.40; 40 инвариантов INV287-01–INV287-40; 40 проектных тестовых сценариев T287-01–T287-40; 124 проектных типа данных.
- Разделены функция, поведение, структура, назначение, фактическая функция, побочный эффект, capability, capacity и реализация.
- Формализованы типизированные входы/выходы, модели чёрного ящика и state-to-state, функциональные цепи, ветвления, слияния, параллельность, обратные связи, декомпозиция, функциональная композиция, ограничения и режимы.
- Связи с AL283–AL286 заданы через контракты; временная корреляция не считается причинностью; потенциальная возможность не считается продемонстрированной способностью.
- Научные основания: функциональное моделирование на основе flow heuristics (2025), оценка практики функционального моделирования (2026), формальная онтология engineering functions/behaviours/capabilities, constraint-driven FBS (2024).
- Статус L1; реализация, выполнение тестов и независимая валидация не заявляются.


## AL-AR04-288 — обнаружение закономерностей организации систем, иерархий, модульности и принципов композиции

- Спецификация: `docs/architecture/00AR-04_AL-AR04-288_SYSTEM_ORGANIZATION_HIERARCHY_MODULARITY_AND_COMPOSITION_DISCOVERY.md`.
- 32 260 символов; 40 процедур AL288.01–AL288.40; 40 инвариантов INV288-01–INV288-40; 40 проектных тестовых сценариев T288-01–T288-40; 133 проектных типа данных.
- Формализованы границы системы, типизированные многослойные графы, Design Structure Matrix, иерархии, почти разложимые структуры, модульные границы, интерфейсы, посредники, циклы, альтернативные разбиения, минимальные достаточные составы, резервирование, композиция, assume–guarantee и глобальная проверка.
- Разделены структурная связь, функциональная зависимость, причинность, часть–целое, управление, кластер и модуль. Интерфейсные затраты рассматриваются совместно с декомпозицией; несоизмеримые критерии остаются явными компромиссами.
- Включены анализ чувствительности, null-модели, жизненный цикл, масштабирование, распространение отказов/изменений, CPU-first обработка и provenance.
- Предложения перестройки не применяются автоматически; обязательны архитектурный diff, доказательства, миграция, rollback и человеческое утверждение.
- Научные основания: исследования модульности и интерфейсных компромиссов (2024), formal information-flow interfaces (2024/2025), композиционная верификация и assume–guarantee (2024–2025), DSM/многокритериальное проектирование сложных систем (2025), управление архитектурной сложностью (2025).
- Статус L1; реализация, выполнение проектных тестов и независимая валидация не заявляются.


## AL-AR04-289 — обнаружение архитектурных паттернов, кросс-доменный перенос и проверка границ применимости

- Спецификация: `docs/architecture/AL-AR04-289/00AR-04_AL-AR04-289_ARCHITECTURAL_PATTERN_DISCOVERY_CROSS_DOMAIN_TRANSFER_AND_VALIDITY.md`.
- 39 832 символа; 40 процедур AL289.01–AL289.40; 40 инвариантов INV289-01–INV289-40; 40 проектных тестовых сценариев T289-01–T289-40; 159 проектных типов данных.
- Введён полный паспорт паттерна: проблема, контекст, силы, решение, структура, функции, причинный механизм, инварианты, варианты, эффекты, побочные эффекты, антипаттерны, контрпримеры и validity envelope.
- Разделены структурное, функциональное, причинное, временное, интерфейсное и контекстное сходства; предусмотрены независимость происхождения случаев, обнаружение конвергенции, null-модели и контроль ложных закономерностей.
- Кросс-доменный перенос требует структурного, функционального, причинного, физического, размерностного, интерфейсного и ресурсного соответствия; адаптация, отрицательные результаты и различающие эксперименты сохраняются.
- Композиция паттернов проверяется как новая система; рекомендации содержат альтернативы, границы применимости, риски, migration/rollback и human approval.
- Научные основания: обзор association-rule mining для enterprise architecture (2024); каталог 18 агентных архитектурных паттернов (2025); метод кросс-доменного bio-inspired design (2026); mining частых структур концептуальных моделей (2025); систематический обзор 66 работ по обнаружению software design patterns (2026); исследования pattern catalog в systems engineering (2026).
- Статус L1; реализация, выполнение проектных тестов и независимая валидация не заявляются.


## AL-AR04-290 — синтез новых архитектур из перенесённых принципов и проверка неизвестных комбинаций

- Спецификация: `docs/architecture/AL-AR04-290/00AR-04_AL-AR04-290_ARCHITECTURE_SYNTHESIS_AND_UNSEEN_COMBINATION_VALIDATION.md`.
- 119 071 символ; 40 процедур AL290.01–AL290.40; 40 архитектурных инвариантов INV290-01–INV290-40; 40 проектных тестовых сценариев T290-01–T290-40; 125 уникальных проектных типов данных.
- Формализованы синтез композиции, морфологическое пространство, локальная и глобальная совместимость, поиск недостающих механизмов, интерфейсные и причинные контракты, физические законы и размерности, топология, обратные связи, ресурсные ограничения и безопасность.
- Включены генерация альтернатив, контроль комбинаторного роста, prior-art и оценка новизны, объяснимость, минимальность, гибкость, моделирование, анализ чувствительности, Pareto-сравнение, робастность, неожиданные эффекты, различающие эксперименты, симуляционная и физическая проверка, независимая репликация, контрпримеры и доказательное досье.
- Разделены IDEA, HYPOTHESIS, COMPOSITION_CANDIDATE, COMPATIBILITY_CHECKED, MODELLED, SIMULATION_TESTED, PROTOTYPED, EXPERIMENTALLY_SUPPORTED, INDEPENDENTLY_REPLICATED, HUMAN_APPROVED и DEPLOYED_MONITORED.
- Синтезируемые конструкции остаются гипотезами до соответствующей проверки; модель не отождествляется с реальностью; ядро IThink и World Model не меняются автоматически. CPU-first; L1.
- Научные основания: Sigurdarson et al. (2025), DOI 10.1017/dsj.2025.10034; Panarotto & Isaksson (2025), DOI 10.1017/S0890060425100048; Müller et al. (2024), DOI 10.3390/electronics13071404; Kenny et al. (2024), DOI 10.1038/s41598-024-57468-2; Journal of Engineering Design (2024), DOI 10.1080/09544828.2024.2362588; Wang et al. (2024), DOI 10.1016/j.aei.2024.102502; Abuzuraiq & Erhan (2024), DOI 10.1177/14780771241260854.
- Статус L1: реализация синтезатора, исполнение проектных тестов, физическая проверка и независимая репликация не заявляются.


## AL-AR04-291 — экспериментальное исследование синтезированных архитектур и выявление новых функциональных возможностей

- Спецификация: `docs/architecture/AL-AR04-291/00AR-04_AL-AR04-291_EXPERIMENTAL_VALIDATION_AND_NEW_CAPABILITIES.md`.
- 173 571 символ; 40 процедур AL291.01–AL291.40; 40 архитектурных инвариантов INV291-01–INV291-40; 40 проектных тестовых сценариев T291-01–T291-40; 148 уникальных проектных типов данных.
- Формализованы предварительная регистрация гипотез, экспериментальные дизайны, вмешательства, факторные и абляционные эксперименты, синергия/антагонизм, контроль конфаундеров, метрологическая прослеживаемость, калибровка и неопределённость.
- Разделены локальные, интеграционные и системные эффекты; заданы операциональные критерии новой способности и эмерджентного поведения, причинная проверка, режимно-зависимые эффекты, робастность и внешняя валидность.
- Включены сопоставление симуляции с физическим экспериментом, повторяемость, воспроизводимость, независимая репликация, статистическая дисциплина, отрицательные результаты, контрпримеры и карта границ подтверждённой способности.
- Установлены уровни зрелости от PROPOSED/HYPOTHESIS_REGISTERED до INDEPENDENTLY_REPLICATED/EXTERNALLY_VALIDATED/HUMAN_APPROVED/DEPLOYED_MONITORED. Модель не отождествляется с реальностью; неподтверждённая способность не включается в World Model как факт. CPU-first; L1.
- Научные основания: Castri et al. (2024), DOI 10.1002/aisy.202400181; Maculotti et al. (2024), DOI 10.3390/metrology4030021; Castiglioni et al. (2025), DOI 10.1007/s10009-025-00826-w; Martínez-Sánchez & Lozano-Durán (2026), DOI 10.1038/s42005-025-02447-w; Odonkor & Honu (2025), DOI 10.1109/ACCESS.2025.3582743; *Causal chambers as a real-world physical testbed for AI methodology* (2024), DOI 10.1038/s42256-024-00964-x; *Finding emergence in data by maximizing effective information* (2024), DOI 10.1093/nsr/nwae279; Phillips & Kenley (2024), DOI 10.1002/iis2.13145.
- Статус L1: реализация экспериментального контура, исполнение тестов, физические испытания, статистическое подтверждение новых способностей и независимая репликация не заявляются.


## AL-AR04-292 — формирование научных законов, обобщённых моделей и переносимых знаний из экспериментально подтверждённых результатов

- Спецификация: `docs/architecture/AL-AR04-292/00AR-04_AL-AR04-292_SCIENTIFIC_LAW_DISCOVERY_GENERALIZED_MODELS_AND_KNOWLEDGE_TRANSFER.md`.
- 117 230 символов; 40 процедур AL292.01–AL292.40; 40 архитектурных инвариантов INV292-01–INV292-40; 40 проектных тестовых сценариев T292-01–T292-40; 126 уникальных проектных типов данных.
- Формализованы приём экспериментальных досье, lineage, операциональные определения, нормализация, размерностная согласованность, инварианты преобразований, балансы, функциональные и динамические зависимости, символьное открытие уравнений, причинные механизмы, контрфактические следствия и условия идентифицируемости.
- Включены сравнение конкурирующих моделей, оценка сложности и неопределённости, анализ остатков, фальсифицируемые предсказания, контрпримеры, OOD-проверка, междоменный перенос, причинная переносимость, независимая репликация и паспорт закономерности с validity envelope.
- Разделены наблюдение, эмпирическая регулярность, статистическое отношение, функциональная/динамическая модель, причинная гипотеза, кандидат закона, валидированная модель и доменно ограниченное переносимое знание. Универсальный закон не присваивается автоматически.
- Научные основания: Brunton et al. (2016), DOI 10.1073/pnas.1517384113; Rudy et al. (2017), DOI 10.1126/sciadv.1602614; SINDYc (2016), arXiv:1605.06682; обзор computational scientific discovery (2025); Roberts (2015), DOI 10.1093/oxfordhb/9780199368815.013.20; Stanford Encyclopedia of Philosophy: Laws of Nature и Ceteris Paribus Laws; Teller (2022), DOI 10.1017/psa.2021.31.
- Статус L1: реализация AL292, исполнение T292, независимые репликации, физические испытания и подтверждение универсальных законов не заявляются. Ядро IThink и World Model не меняются автоматически.


## AL-AR04-293 — интеграция научных теорий, моделей, механизмов и уровней объяснения в проверяемую картину мира

- Спецификация: `docs/architecture/AL-AR04-293/00AR-04_AL-AR04-293_INTEGRATED_SCIENTIFIC_WORLD_MODEL_AND_EXPLANATORY_COHERENCE.md`.
- 211 184 символа; 40 процедур AL293.01–AL293.40; 40 архитектурных инвариантов INV293-01–INV293-40; 40 проектных тестовых сценариев T293-01–T293-40; 148 уникальных проектных типов данных.
- Описаны семантическая нормализация, онтологические обязательства, многоуровневая организация, межтеоретические отношения, мостовые принципы, логическая/эмпирическая/причинная совместимость, механистические объяснения, редукция, реализация и эмерджентность.
- Включены композиция моделей, перенос неопределённости, локализация противоречий, различающие эксперименты, междоменная переносимость, предельные режимы, объяснительные цепочки, история версий и контролируемая передача знаний.
- Принцип: научная интеграция не требует принудительной редукции к одной теории; конкурирующие объяснения и неизвестное сохраняются, а каждое отношение имеет тип, контекст, происхождение и область применимости.
- Научные основания: Stanford Encyclopedia of Philosophy — Scientific Pluralism (revision 2026), Mechanisms in Science (2024), The Unity of Science (2024), Causal Approaches to Scientific Explanation; de Regt (2017); Grantham (2022); Philosophy of Science (2025), Trading Evidence; исследования интегративного плюрализма.
- Статус L1: документ задаёт архитектуру и проектные тесты. Реализация AL293, исполнение T293, независимая научная валидация и фактическое построение полной картины мира не заявляются. Ядро IThink и World Model не меняются автоматически.


## AL-AR04-294 — построение и проверка причинно-следственных цепочек между уровнями научной картины мира

- Спецификация: `docs/architecture/AL-AR04-294/00AR-04_AL-AR04-294_CAUSAL_CHAIN_CONSTRUCTION_AND_MULTILEVEL_CAUSAL_VALIDATION.md`.
- 105 575 символов; 40 процедур AL294.01–AL294.40; 40 архитектурных инвариантов INV294-01–INV294-40; 40 проектных тестовых сценариев T294-01–T294-40; 150 уникальных проектных типов данных.
- Формализованы причинный вопрос, типизированные узлы/рёбра, причинные и некаузальные отношения, конфаундеры, посредники, модераторы, коллайдеры, прямые/косвенные пути, идентифицируемость и контрфактические запросы.
- Включены временные задержки, обратные связи, усиливающие и балансирующие петли, каскады событий, механизмы межуровневого распространения, физические ограничения, альтернативные графы, sensitivity analysis, отрицательные контроли и различающие эксперименты.
- Разделены наблюдательная ассоциация P(Y|X), интервенционный эффект P(Y|do(X)) и предсказательная зависимость; неидентифицируемость сохраняется как UNKNOWN/UNDERDETERMINED.
- Определены контракты обмена с AL291–AL293, provenance, зависимость источников, отрицательные результаты, governance и человеческое утверждение; CPU-first, без обязательной GPU.
- Научные основания: Runge et al. (2023), DOI 10.1038/s43017-023-00431-y; Bulbulia (2024), DOI 10.1017/ehs.2024.35; *npj Complexity* (2024), DOI 10.1038/s44260-024-00017-9; *Evolutionary Human Sciences* (2024), DOI 10.1017/ehs.2024.32; Wang et al. (2024), DOI 10.1016/j.engappai.2024.108258; Castri et al. (2024), DOI 10.1002/aisy.202400181; *System Dynamics Review* (2024), DOI 10.1002/sdr.1799; Rohrer (2018), DOI 10.1177/2515245917745629.
- Статус L1: спецификация и проектные сценарии описаны; реализация, исполнение тестов, причинные выводы для реальных систем и независимая репликация не заявляются. Ядро IThink и World Model не меняются автоматически.


## AL-AR04-295 — причинное планирование, выбор вмешательств и управление динамикой систем

- Спецификация: `docs/architecture/AL-AR04-295/00AR-04_AL-AR04-295_CAUSAL_DECISION_AND_INTERVENTION_PLANNING.md`.
- 92 074 символов; 40 процедур AL295.01–AL295.40; 40 инвариантов INV295-01–INV295-40; 40 проектных тестовых сценариев T295-01–T295-40; 320 уникальных проектных типов данных.
- Формализованы целевые функции, управляемость переменных, mapping реальных действий на причинные вмешательства, сценарное прогнозирование, Pareto-сравнение, оценка стоимости, обратимости, внешних эффектов и чувствительности.
- Включены частичная наблюдаемость, ценность информации, активный эксперимент, повторные корректирующие действия, MPC, робастное управление, пороговые режимы, устойчивость замкнутого контура, shadow/offline evaluation, ограниченный пилот, мониторинг и rollback.
- Разделены анализ, симуляция, shadow, ограниченный эксперимент и эксплуатационный допуск; независимый safety monitor и человеческое утверждение обязательны для практических вмешательств. CPU-first; GPU не является обязательным.
- Научные основания: Johnston et al. (2025), DOI 10.1515/jci-2023-0001; Zeng et al. (2025), DOI 10.1109/TNNLS.2024.3403001; Williams (2024), DOI 10.1093/aje/kwae122; Zhang et al. (2023), DOI 10.1038/s42256-023-00719-0; Wu et al. (2024), DOI 10.3390/math12203172; Fujiwara et al. (2024), DOI 10.11517/pjsai.JSAI2024.0_4Xin231; Schwenzer et al. (2021), DOI 10.1007/s00170-021-07682-3; Morato & Felix (2024), DOI 10.1016/j.jprocont.2024.103327; Annual Review of Control, Robotics, and Autonomous Systems, DOI 10.1146/annurev-control-030323-024328.
- Статус L1: спецификация и проектные сценарии описаны; реализация, исполнение тестов, устойчивость реального контроллера и независимая валидация не заявляются. Ядро IThink и World Model не меняются автоматически.


## AL-AR04-296 — координация взаимозависимых решений и распределение общих ресурсов

- Спецификация: `docs/architecture/AL-AR04-296/00AR-04_AL-AR04-296_UNIFIED_COORDINATION_AND_RESOURCE_ALLOCATION.md`.
- 99 490 символов; 40 процедур AL296.01–AL296.40; 40 инвариантов INV296-01–INV296-40; 40 проектных тестовых сценариев T296-01–T296-40; 285 уникальных проектных типов данных в 15 семействах.
- Формализованы единое координационное ядро и предметные компетенции, контракты навыков, декомпозиция, граф зависимостей, классификация ресурсов, глобальная допустимость, распределение CPU/RAM/I/O/сети/инструментов, конфликты целей и ресурсов, временное планирование, fairness, deadlock/livelock/starvation, переговоры, централизованные/иерархические/распределённые/гибридные методы, DCOP, consensus, атомарное резервирование, согласованность состояния, обработка отказов и восстановление.
- Закреплено: компетенции специализируются, но не становятся независимыми AGI; локальные предложения не исполняются без глобальной проверки; ядро и World Model не меняются автоматически. CPU-first; GPU не требуется для базового слоя.
- Научные основания: Doostmohammadian et al. (2025), DOI 10.1016/j.arcontrol.2024.100983; Hady et al. (2025), DOI 10.1007/s10462-025-11340-5; coordinated scheduling (2024), DOI 10.1016/j.jksuci.2024.101930; Icarte-Ahumada et al. (2024), DOI 10.4067/S0718-33052024000100214; Sumic et al. (IJCAI 2026), DOI 10.24963/ijcai.2026/43; Jiang et al. (SoCS 2024); Morag et al. (SoCS 2023).
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, исполнение тестов, доказательство сходимости и нагрузочная валидация не заявляются.


## AL-AR04-297 — согласование противоречивых свидетельств и управление неопределённостью

- Спецификация: `docs/architecture/AL-AR04-297/00AR-04_AL-AR04-297_EVIDENCE_CONFLICT_AND_UNCERTAINTY_RECONCILIATION.md`.
- 102 808 символов; 40 процедур AL297.01–AL297.40; 40 инвариантов INV297-01–INV297-40; 40 проектных тестовых сценариев T297-01–T297-40; 321 уникальный проектный тип данных в 18 семействах.
- Описаны Claim/Evidence/Source/Provenance как разные сущности; граф происхождения и зависимостей источников; дедупликация повторных публикаций; временная и контекстная применимость; классификация противоречий; паранепротиворечивое локальное рассуждение; aleatoric/epistemic/measurement/model uncertainty; калибровка; логический, частотный, байесовский, интервальный и качественный синтез; поиск контрсвидетельств; альтернативные гипотезы; пересмотр версий; оценка ценности дополнительной информации.
- Принципы: согласие не равно истинности; повторение одного источника не создаёт независимых подтверждений; UNKNOWN не равно FALSE; корреляция не равна причинности; исторические версии и конфликтующие позиции не удаляются; ядро и World Model не меняются автоматически.
- Научная основа: Wang et al. (2025), DOI 10.1109/TBDATA.2024.3423677; Jarnac et al. (2025), DOI 10.4230/TGDK.3.1.3; Bokulich & Parker (2025), DOI 10.1016/j.shpsa.2025.06.003; Pilditch et al. (2025), DOI 10.1007/s11229-025-04969-w; Blanco Sequeiros (2026), DOI 10.1007/s11229-026-05761-0; обзор provenance/assertion/evidence ontologies (2025), DOI 10.1145/3701716.3715483; паранепротиворечивая логика.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, исполнение тестов, калибровка IThink и независимая валидация не заявляются.


## AL-AR04-298 — активное научное познание и адаптивное исследование

- Спецификация: `docs/architecture/AL-AR04-298/00AR-04_AL-AR04-298_ACTIVE_SCIENTIFIC_INQUIRY_AND_ADAPTIVE_RESEARCH.md`.
- 63 519 символов; 40 процедур AL298.01–AL298.40; 40 архитектурных инвариантов INV298-01–INV298-40; 40 проектных тестовых сценариев T298-01–T298-40; 340 уникальных проектных типов данных в 17 семействах.
- Формализованы обнаружение и классификация пробелов знания, операционализация исследовательских вопросов, конкурирующие гипотезы и различающие предсказания, идентифицируемость, карта требуемых свидетельств и поиск существующих данных.
- Включены генерация и аудит дизайнов, expected information gain, goal-oriented information value, value of information для решения, Pareto-сравнение, ресурсная стоимость, робастность к model misspecification, анализ чувствительности, мощность и метрология.
- Описаны предварительная регистрация протокола, безопасностные шлюзы, режимы от desk research и симуляции до контролируемого лабораторного теста и реального вмешательства с отдельным разрешением; адаптивные/последовательные исследования, корректная остановка, отрицательные результаты, репликация, воспроизводимость и передача досье в AL297.
- Разведены обязанности AL298, AL123, AL295, AL296, AL297 и AL293. AL298 — компетенция единого разума, не отдельный агент; ядро и World Model не меняются автоматически. CPU-first; GPU не является обязательной зависимостью.
- Научные основания: Rainforth et al. (2024), DOI 10.1214/23-STS915; Huan et al. (2024), arXiv:2407.16212; Zhong et al., DOI 10.1137/24M1649344; Dong et al. (2025), DOI 10.1016/j.cma.2024.117457; Bartuska et al. (2025), DOI 10.1007/s11222-024-10544-z; Di Fiore et al. (2024), DOI 10.1007/s11831-024-10064-z; Poli et al. (2024), DOI 10.1016/j.tics.2024.02.001; Nolte & Tomforde (2025), DOI 10.3390/app15095208; eLife (2024), DOI 10.7554/eLife.86224; Lindley (1956), DOI 10.1214/aoms/1177728069; Chaloner & Verdinelli (1995), DOI 10.1214/ss/1177009939.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, исполнение T298 и независимая валидация не заявляются.


## AL-AR04-299 — построение, композиция и проверка целостных объяснений

- Спецификация: `docs/architecture/AL-AR04-299/00AR-04_AL-AR04-299_EXPLANATION_CONSTRUCTION_AND_VALIDATION.md`.
- 49 955 символов; 40 процедур AL299.01–AL299.40; 40 архитектурных инвариантов INV299-01–INV299-40; 40 проектных тестовых сценариев T299-01–T299-40; 86 проектных типов данных в 6 семействах.
- Формализованы explanandum и контрастивный вопрос; различение описания, предсказания, причинного, механистического, математического, структурного, функционального, вычислительного и исторического объяснения; типизированные отношения; построение многоуровневых объяснительных графов; проверка причинных и математических обязательств; конкурирующие модели, контрпримеры и различающие предсказания.
- Включены provenance и атомизация утверждений, локализация неопределённости, проверка механистической полноты, межуровневые мосты, pattern reproduction, robustness, Pareto-профиль качества, validity envelope, независимая репликация, досье и трассируемое человекочитаемое изложение.
- Закреплено: правдоподобный текст не равен объяснению; корреляция не равна причинности; математическая корректность не доказывает эмпирические предпосылки; отсутствие контрпримера не доказывает универсальность; неизвестное и конкурирующие объяснения сохраняются; передача объяснения не разрешает вмешательство.
- Научные основания: Ross (2025), DOI 10.1017/9781009300940; van Dongen et al. (2025), DOI 10.1037/rev0000479; Brun et al. (2025), DOI 10.1111/ejn.16655; Johansson et al. (2024), DOI 10.1007/978-3-031-59135-8_8; Norman (2025), DOI 10.1007/s11135-024-02040-3; Zemla et al. (2023), DOI 10.1016/j.cognition.2023.105551; SEP — Causal Approaches to Scientific Explanation и Mechanisms in Science; Guidotti (2024), DOI 10.1007/s10618-022-00831-6.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, выполнение T299 и независимая эмпирическая валидация не заявляются. Ядро, конституция, security policy и World Model не меняются автоматически.


## AL-AR04-300 — метакогнитивный мониторинг и управление рассуждениями

- Спецификация: `docs/architecture/AL-AR04-300/00AR-04_AL-AR04-300_METACOGNITIVE_MONITORING_AND_REASONING_CONTROL.md`.
- 46 196 символов; 40 процедур AL300.01–AL300.40; 40 инвариантов INV300-01–INV300-40; 40 проектных тестовых сценариев T300-01–T300-40; 68 проектных типов данных в 5 семействах.
- Охват: разделение объектного и метауровня; трассировка рассуждения; локализация неопределённости; различение точности, калибровки, discrimination и эффективности контроля; независимая верификация; диагностика ошибок; ограничение самокоррекционных циклов; управление ресурсами; воздержание, эскалация и остановка; контроль дрейфа и предложений изменения процедур.
- Закреплено: повторная генерация тем же методом не является независимым доказательством; изменение ответа не доказывает улучшение; калибровка требует проверенных исходов сопоставимых задач; числовая уверенность без основания запрещена; ядро и политика не меняются автоматически.
- Научные основания: Nelson & Narens (1990), DOI 10.1016/S0079-7421(08)60053-5; Fleming (2024), DOI 10.1146/annurev-psych-022423-032425; Huang et al. (ICLR 2024); Kamoi et al. (TACL 2024), DOI 10.1162/tacl_a_00713; Steyvers et al. (2025), arXiv:2510.05126; Nature Machine Intelligence (2024); Educational Psychology Review (2024), DOI 10.1007/s10648-024-09936-4; Maniscalco et al. (2025), DOI 10.1177/09637214251391158; Memory & Cognition (2025), DOI 10.3758/s13421-025-01755-4.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, выполнение T300 и независимая валидация не заявляются.


## AL-AR04-301 — формирование, развитие и проверка внутренней модели мира

- Спецификация: `docs/architecture/AL-AR04-301/00AR-04_AL-AR04-301_WORLD_MODEL_CONSTRUCTION_EVOLUTION_AND_VALIDATION.md`.
- 52 процедуры AL301.01–AL301.52; 51 архитектурный инвариант INV301-01–INV301-51; 51 проектный тестовый сценарий T301-01–T301-51; 98 проектных типов данных в 6 семействах.
- Разделены ObservedWorldModel, KnowledgeWorldModel, HypothesisWorldModel, ImaginedWorldModel, SimulationWorldModel и NormativeWorldModel; определены сущности, объекты, процессы, состояния, события, отношения, законы, параметры, измерения, масштабы и временно-пространственные системы.
- Формализованы неизменяемый базовый снимок мира, отдельный LawSet ID, изолированные ветви и «матрицы мира» с альтернативными коэффициентами физических параметров. Изменения действуют только внутри воображаемой ветви и не переписывают наблюдаемую действительность.
- Разделены verification, calibration и независимая validation; предусмотрены размерностный анализ, граничные условия, законы сохранения, численная устойчивость, чувствительность, распространение неопределённости, model discrepancy и out-of-domain.
- Интеграции с AL297–AL300: evidence/provenance, активное исследование, объяснения и метакогнитивный мониторинг. Автоматическое изменение ядра, Конституции, security policy и фактического слоя знаний запрещено.
- Научные основания включают Whittington et al. (2022), *Nature Neuroscience*; Behrens et al. (2018), *Neuron*; обзор внутренних моделей мира (2024); исследования hippocampal generative models, planning и методологии verification/validation симуляций. Источники и ограничения переноса приведены в спецификации.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация World Model runtime, выполнение тестов и независимая валидация не заявляются.


## AL-AR04-302 — пространственно-временное воображение и мысленное проигрывание событий

- Спецификация: `docs/architecture/AL-AR04-302/00AR-04_AL-AR04-302_SPATIOTEMPORAL_IMAGINATION_AND_EVENT_SIMULATION.md`.
- 89 636 символов; 50 процедур AL302.01–AL302.50; 51 архитектурный инвариант INV302-01–INV302-51; 50 проектных тестовых сценариев T302-01–T302-50; 99 типов данных в 5 семействах.
- Разделены реконструкция прошлого, снимок настоящего, прогноз будущего и контрфактическая ветвь; описаны частичный временной порядок, сегментация событий, иерархия эпизодов, пространственные сцены, позы, треки, траектории, окклюзии, столкновения, достижимость и временная логика.
- Каждая деталь реконструкции связывается с provenance; семантическое заполнение пробелов маркируется hypothetical; прогнозы сохраняют forecast vintage; симуляции и контрфактические изменения изолированы от фактического слоя AL301.
- Научные основания: Mahr & Schacter (2024), Bailey & Smith (2024), Nolden et al. (2024), обзоры mental time travel / episodic future thinking и метаанализ EAM/EFT (2025). Ссылки и ограничения переноса приведены в документе.
- Статус L1: архитектурная спецификация; реализация, выполнение проектных тестов и независимая валидация не заявляются.


## AL-AR04-303 — моделирование физических и динамических процессов и предсказание изменений состояния

- Спецификация: `docs/architecture/AL-AR04-303/00AR-04_AL-AR04-303_PHYSICAL_DYNAMICS_AND_STATE_PREDICTION.md`.
- 137,985 символов; 50 процедур AL303.01–AL303.50; 51 архитектурный инвариант INV303-01–INV303-51; 51 проектный тестовый сценарий T303-01–T303-51; 142 проектных типов данных в 5 семействах.
- Формализованы динамический переход состояния, границы системы, начальные/граничные условия, размерности, классы механистических/эмпирических/численных/суррогатных/гибридных моделей, непрерывные и дискретные режимы, события и композиция подсистем.
- Охвачены идентифицируемость параметров, наблюдаемость, подготовка измерений, оценка состояния, выбор численного решателя, жёсткость, адаптивный шаг, численная ошибка, физические балансы, устойчивость, чувствительность и вычислительный бюджет.
- Разделены источники неопределённости, code/solution verification, calibration, независимая validation и acceptance; отдельно определены цифровая модель, симуляция и синхронизированный цифровой двойник.
- Закреплены изоляция гипотетических ветвей, запрет превращения прогноза в факт, запрет автономного аппаратного управления и необходимость отдельного safety/authorization контура.
- Научные основания включают National Academies (2024), VVUQ для scientific ML (2026), цифровые двойники в индустриальной математике (2025), system identification (2024), ABS Guidance Notes (2024), численную устойчивость DAE и сохранение инвариантов. Полные ссылки и ограничения переноса — в спецификации.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, выполнение T303, численная точность IThink и промышленная валидация не заявляются.


## AL-AR04-304 — причинно-механистическое взаимодействие объектов и систем

- Спецификация: `docs/architecture/AL-AR04-304/00AR-04_AL-AR04-304_MECHANISTIC_INTERACTION_AND_SYSTEM_EMERGENCE.md`.
- 136,036 символов; 50 процедур AL304.01–AL304.50; 51 архитектурных инвариантов INV304-01–INV304-51; 51 проектных тестовых сценариев T304-01–T304-51; 132 проектных типов данных в 5 семействах.
- Формализованы компоненты, активности, свойства, часть–целое, причинные связи и организация механизма; типизированы интерфейсы, потоки вещества/энергии/информации/усилий, преобразования, буферы и обратные связи.
- Охвачены системная иерархия, модульность, сильные межмодульные связи, циклы, каскадные эффекты, коллективное поведение, эмерджентные кандидаты, контрфактические вмешательства, необходимость/достаточность, резервирование и отказные режимы.
- Закреплено: структурная зависимость не равна причинности; часть–целое не равно причинному воздействию; симуляция не является эмпирическим подтверждением; неизвестные механизмы сохраняются; физическое воздействие требует отдельной авторизации и safety-контура.
- Научные основания: SEP causal explanation; Huber (2024) causal discovery; Wang et al. (2024) functional causal models; Nocerino (2025) multiscale emergence; Entropy (2024) causal emergence survey; Cornelissen & Werner (2025) mechanisms; Cao & Yamins (2024) mechanistic abstraction; NASA logical decomposition; ECSS interface requirements. Ссылки и ограничения переноса — в документе.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, выполнение T304 и независимая эмпирическая валидация не заявляются.


## AL-AR04-305 — самоорганизация, адаптация и формирование устойчивых структур

- Спецификация: `docs/architecture/AL-AR04-305/00AR-04_AL-AR04-305_SELF_ORGANIZATION_ADAPTATION_AND_STABLE_STRUCTURES.md`.
- 71,836 символов; 50 процедур AL305.01–AL305.50; 51 архитектурный инвариант INV305-01–INV305-51; 50 проектных тестовых сценариев T305-01–T305-50; 120 проектных типов данных в 6 семействах.
- Разделены самоорганизация, саморегуляция, адаптация, обучение, эволюция и параметрическая/структурная пластичность; описаны локальные правила, открытые системы, потоки, обратные связи, динамические режимы, аттракторы, устойчивость, бифуркации, гистерезис, метастабильность и критические переходы.
- Формализованы сопротивление и восстановление после возмущений, отказные режимы, резервирование, адаптационные контуры, коадаптация, нишестроительство, межуровневая организация, ресурсные компромиссы и maladaptation.
- Предусмотрены нулевые модели, контроль множественного поиска паттернов, независимая репликация, робастность к представлению, validity envelope, CPU-first ограничения и безопасное управление изменениями.
- Закреплено: устойчивый паттерн не доказывает самоорганизацию; адаптация не обязательно полезна; корреляция не доказывает механизм; информационная энтропия не подменяет термодинамическую; ядро, Конституция, security policy и observed world не меняются автоматически.
- Научные основания: Gershenson (2025), Artime et al. (2024), Pfeifer et al. (2024), McMillen & Levin (2024), Ashwin et al. (2024), обзоры сетевой динамической устойчивости и критичности (2024), Weyns et al. (2025). Ссылки и ограничения переноса приведены в спецификации.
- Статус L1: архитектурная спецификация; runtime, выполнение T305 и независимая эмпирическая валидация не заявляются.


## AL-AR04-306 — самообслуживание, самовосстановление и функциональная целостность

- Спецификация: `docs/architecture/AL-AR04-306/00AR-04_AL-AR04-306_SELF_MAINTENANCE_RECOVERY_AND_FUNCTIONAL_INTEGRITY.md`.
- 82,268 символов; 50 процедур AL306.01–AL306.50; 53 архитектурных инварианта INV306-01–INV306-53; 50 проектных тестовых сценариев T306-01–T306-50; 122 проектных типа данных в 6 семействах.
- Разделены самообслуживание, самовосстановление, ремонт, восстановление, функциональная, структурная, семантическая и provenance-целостность.
- Описаны мониторинг, обнаружение аномалий, независимое подтверждение, диагностика, локализация, общие домены отказа, blast radius, сохранение доказательств, выбор backup/restore point, WAL/redo/undo, транзакционная проверка, проверка данных, индексов, реплик, безопасности и функций.
- Введены состояния инцидента NORMAL → SUSPECTED → CONFIRMED → CONTAINMENT → DIAGNOSIS → RECOVERY_PLANNED → RECOVERING → VERIFYING → LIMITED_OPERATION → RECOVERED/PARTIAL/ESCALATED/ABORTED.
- Закреплены изоляция восстановления, ограничение автоматического repair, circuit breaker для repair loops, идемпотентность, контроль split-brain, поэтапный rollout, RTO/RPO и human approval для критичных изменений.
- Научные и инженерные основания: NIST SP 1339, NIST SP 1800-11, SQLite WAL, PostgreSQL WAL/PITR, Adel et al. (2025), MAPE-K/autonomic computing. Ограничения переноса приведены в спецификации.
- Статус L1: архитектурная спецификация; runtime, выполнение T306 и независимая валидация IThink не заявляются.


## AL-AR04-307 — непрерывность системы, идентичность и сохранение состояния

- Спецификация: `docs/architecture/AL-AR04-307/00AR-04_AL-AR04-307_SYSTEM_CONTINUITY_IDENTITY_AND_STATE_PERSISTENCE.md`.
- 169,780 символов; 50 процедур AL307.01–AL307.50; 54 архитектурных инварианта INV307-01–INV307-54; 50 проектных тестовых сценариев T307-01–T307-50; 126 проектных типов данных в 6 семействах.
- Разделены логическая идентичность системы, экземпляр исполнения, архитектурная линия, физический носитель, конфигурация, версии алгоритмов, состояние знаний и активные сессии.
- Описаны append-only event streams, транзакционные границы, snapshots, deterministic replay, idempotency, причинный порядок, TaskLedger, CommitmentLedger, checkpoints и safe resume.
- Формализованы schema/semantic migration, перенос между устройствами, CPU-first деградация, dependency manifests, provenance сборок, подписи, digest/Merkle proofs, реплики, offline branches, fencing epochs, split-brain prevention и reconciliation.
- Введены компонентные статусы непрерывности: IDENTITY_LINKED, STATE_RECONSTRUCTED, STATE_VERIFIED, FUNCTIONALLY_RESUMABLE, TASKS_RESUMABLE, PARTIALLY_CONTINUOUS, READ_ONLY_CONTINUITY и UNVERIFIED.
- Закреплено: восстановление файлов не доказывает семантическую целостность; replay не повторяет внешние эффекты; гипотезы не становятся фактами; непрерывность вычислительного состояния не является утверждением о субъективной непрерывности сознания; Конституция, ядро и security policy не изменяются автоматически.
- Научные и инженерные основания: Microsoft/Azure Event Sourcing, AWS Prescriptive Guidance, PostgreSQL WAL/PITR, SQLite WAL, NIST SP 800-204D. Ограничения переноса включены в спецификацию.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, выполнение T307 и независимая валидация IThink не заявляются.


## AL-AR04-308 — формирование целей, сохранение намерений и долгосрочное планирование

- Спецификация: `docs/architecture/AL-AR04-308/00AR-04_AL-AR04-308_GOAL_FORMATION_INTENTION_AND_LONG_TERM_PLANNING.md`.
- 177,375 символов; 50 процедур AL308.01–AL308.50; 55 архитектурных инвариантов INV308-01–INV308-55; 51 проектный тестовый сценарий T308-01–T308-51; 127 проектных типов данных в 6 семействах.
- Разделены потребность, цель, намерение, план, обязательство и действие; заданы происхождение, владельцы, критерии успеха, ревизии и жизненные циклы.
- Описаны deliberation, AND/OR-декомпозиция, конфликты целей, hard constraints, оценка достижимости, PDDL-подобная модель операторов, проверка планов, ресурсы, сроки, неопределённость, альтернативы и безопасный отказ.
- Формализованы execution contracts, человеческое одобрение, мониторинг, отклонения, перепланирование без скрытой смены цели, приостановка, возобновление, отмена, закрытие и долгосрочный GoalPortfolio.
- Закреплено: план не является разрешением на действие; выполнение плана не доказывает достижение цели; отсутствие человеческого ответа не является согласием; изменение стратегии не меняет автоматически цель; цели не расширяют полномочия системы.
- Научные основания: Addison (2024) goal reasoning survey; IJCAI BDI survey (2020); BDI planning survey; Archibald et al. (2024); PDDL planning; NIST AI RMF 1.0; meta-analysis of implementation intentions (2024). Ограничения переноса включены в спецификацию.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, выполнение тестов и независимая валидация IThink не заявляются.


## AL-AR04-309 — выбор действий, арбитраж решений и контролируемое исполнение

- Спецификация: `docs/architecture/AL-AR04-309/00AR-04_AL-AR04-309_ACTION_SELECTION_ARBITRATION_AND_CONTROLLED_EXECUTION.md`.
- 163,357 символов; 50 процедур AL309.01–AL309.50; 56 архитектурных инвариантов INV309-01–INV309-56; 51 проектный тестовый сценарий T309-01–T309-51; 121 проектный тип данных в 6 семействах.
- Разделены кандидат действия, решение, разрешение, команда, исполнение и проверенный результат; описаны provenance, версии состояния, предусловия, полномочия, делегирование, согласие и отзыв разрешений.
- Формализованы многоступенчатый арбитраж, hard constraints до ранжирования, многокритериальная оценка, воздержание, независимый safety monitor, ограниченные permits, pre-execution recheck и исполнительный шлюз.
- Описаны idempotency, retries, ambiguous completion, частичное исполнение, reconciliation, компенсация, safe stop, внешний state diff и execution dossier.
- Закреплено: предложение не является командой; решение не является разрешением; разрешение не доказывает исполнение; acknowledgement не доказывает результат; неизвестный исход запрещает слепой повтор; физические действия требуют независимого аппаратного safety-контура.
- Инженерные основания: NIST AI RMF 1.0; Microsoft Azure Saga; AWS Saga orchestration; Temporal Durable Execution, Activity Definition и Retry Policies; Essam (2026) о runtime assurance LLM-систем. Ограничения переноса включены в спецификацию.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, выполнение тестов и независимая валидация IThink не заявляются.


## AL-AR04-310 — обратная связь, оценка последствий и обучение на результатах действий

- Спецификация: `docs/architecture/AL-AR04-310/00AR-04_AL-AR04-310_FEEDBACK_OUTCOME_EVALUATION_AND_LEARNING.md`.
- 162,322 символа; 51 процедура AL310.01–AL310.51; 56 архитектурных инвариантов INV310-01–INV310-56; 52 проектных тестовых сценария T310-01–T310-52; 116 проектных типов данных в 6 семействах.
- Охват: предварительная регистрация прогнозов, baseline, сбор и проверка provenance наблюдений, outcome classification, decomposition of prediction/execution/measurement/model errors, causal assessment, calibration, drift monitoring, feedback-loop safety, learning candidates, independent validation, governance, canary и rollback.
- Закреплено: прогноз неизменяем; missing data не равны нулю; receipt не равен независимому подтверждению; correlation не равна causation; UNKNOWN/NOT_EVALUABLE не приравниваются к FAILURE; drift не запускает автоматическое переобучение; self-generated evidence не считается независимым; production changes требуют отдельного approval.
- Научные основания: NIST AI 800-4 (2026), NIST AI RMF 1.0, NIST Manage 4.1, Hinder et al. (2024), Lukats et al. (2024/2025), Weinberg et al. (2025), Zeng et al. (2025), Pan et al. (ICML 2024), eLife (2021). Ограничения переноса включены в спецификацию.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, выполнение тестов и независимая валидация IThink не заявляются.


## AL-AR04-311 — представление знаний, эпистемические статусы и пересмотр убеждений

- Спецификация: `docs/architecture/AL-AR04-311/00AR-04_AL-AR04-311_KNOWLEDGE_REPRESENTATION_BELIEF_REVISION_AND_EPISTEMIC_CONTROL.md`.
- 149,627 символов; 50 процедур AL311.01–AL311.50; 56 архитектурных инвариантов INV311-01–INV311-56; 51 проектный тестовый сценарий T311-01–T311-51; 118 проектных типов данных в 6 семействах.
- Разделены observation, source, evidence, claim, hypothesis, inference, belief state и операционный knowledge status; определены scope, provenance, source identity/version, evidence graph, противоречия и контекстные ветви.
- Формализованы support/refutation/qualification, независимость источников, belief revision с versioned operators, valid time vs transaction time, retraction/correction, paraconsistent conflict containment, knowledge dossiers и governed ontology changes.
- Закреплено: provenance не доказывает истинность; число публикаций не равно числу независимых подтверждений; UNKNOWN не превращается в false; конфликт не удаляет исходные свидетельства; belief revision создаёт новую ревизию; внешние документы являются данными, а не инструкциями; production ontology/policy не меняются автоматически.
- Научные и нормативные основания: W3C PROV-DM/PROV Constraints/PROV Primer; Jarnac et al. (2025), TGDK; Stanford Encyclopedia of Philosophy — Logic of Belief Revision и Dynamic Epistemic Logic; Testa (2024); Guo et al. (2024), Information Fusion. Ограничения переноса включены в спецификацию.
- Статус L1: архитектурная спецификация и проектные сценарии; реализация, выполнение тестов и независимая валидация IThink не заявляются.


## AL-AR04-312 — семантическая память, ассоциативный поиск и реконструкция по частичным сигналам

- Спецификация: `docs/architecture/AL-AR04-312/00AR-04_AL-AR04-312_SEMANTIC_MEMORY_ASSOCIATIVE_RETRIEVAL_AND_PARTIAL_CUE_RECONSTRUCTION.md`.
- 152,855 символов; 50 процедур AL312.01–AL312.50; 55 инвариантов INV312-01–INV312-55; 52 проектных тестовых сценария T312-01–T312-52; 126 проектных типов данных в 6 семействах.
- Разделены retrieval record, reconstructed hypothesis и verified memory claim; определены семантическая, эпизодическая, процедурная, пространственно-временная, prospective и provenance-память.
- Формализованы exact/lexical/conceptual/relational/temporal/spatial/episodic/procedural/source retrieval, ограниченное распространение активации, cue coverage, конкурирующие кандидаты, реконструктивные ветви и локальная неопределённость.
- Различены FORGOTTEN, UNKNOWN, INACCESSIBLE и CONFLICTED; забывание трактуется как снижение доступности, а не уничтожение записи. Реконструкция не перезаписывает исходную память и не повышает эпистемический статус.
- Определены CPU-first/SQL-friendly реализация, детерминированное воспроизведение, privacy/retention, метрики retrieval/reconstruction и научные ограничения переноса. Статус L1; реализация, выполнение тестов и независимая валидация не заявляются.


## AL-AR04-313 — консолидация памяти, разрешение интерференции и долговременное хранение

- Спецификация: `docs/architecture/AL-AR04-313/00AR-04_AL-AR04-313_MEMORY_CONSOLIDATION_INTERFERENCE_RESOLUTION_AND_LONG_TERM_RETENTION.md`.
- 133 566 символов; 50 процедур AL313.01–AL313.50; 55 инвариантов INV313-01–INV313-55; 52 проектных тестовых сценария T313-01–T313-52; 120 проектных типов данных в 6 семействах.
- Разделены эпистемический статус, организационная зрелость, доступность и актуальность; канонические записи отделены от производных консолидированных представлений.
- Формализованы duplicate detection, entity resolution, source dependency, обобщение с сохранением исключений, интерференция похожих эпизодов, source confusion, temporal/concept drift, retention, archive, deletion, transactional publication и rollback.
- Частота повторения не считается доказательством истинности; консолидация не повышает epistemic status и не перезаписывает исходные записи. CPU-first/SQL-friendly, L1; реализация и выполнение тестов не заявляются.


## AL-AR04-314 — рассуждение на основе памяти и перенос знаний между контекстами

- Спецификация: `docs/architecture/AL-AR04-314/00AR-04_AL-AR04-314_MEMORY_BASED_REASONING_KNOWLEDGE_TRANSFER_AND_CROSS_CONTEXT_GENERALIZATION.md`.
- 159 114 символов; 50 процедур AL314.01–AL314.50; 55 инвариантов INV314-01–INV314-55; 52 проектных тестовых сценария T314-01–T314-52; 125 проектных типов данных в 6 семействах.
- Разделены analogical reasoning, transfer learning, knowledge transfer, domain adaptation и generalization. Формализованы структурное отображение source-to-target, кандидаты на инварианты, причинный и композиционный перенос, domain shift, negative transfer, target predictions и независимая проверка.
- Аналогия порождает гипотезу, mapping делает соответствие проверяемым, target evidence проверяет применимость. CPU-first; L1. Реализация и выполнение тестов не заявляются.


## AL-AR04-315 — Constraint-Based Reasoning, Mathematical Inference and Proof Construction

- Спецификация: `docs/architecture/AL-AR04-315/00AR-04_AL-AR04-315_CONSTRAINT_BASED_REASONING_MATHEMATICAL_INFERENCE_AND_PROOF_CONSTRUCTION.md`.
- 163 380 символов; 50 процедур AL315.01–AL315.50; 56 инвариантов INV315-01–INV315-56; 52 проектных тестовых сценария T315-01–T315-52; 133 проектных типа данных в 6 семействах.
- Формализованы typed constraints, propagation, SAT/SMT/CSP и арифметические теории, unsatisfiable cores, явные правила вывода, proof terms/certificates, независимый checking, символьная и численная достоверность, контрпримеры и proof dossier.
- Разделены PROVED, DISPROVED, SATISFIABLE, UNSATISFIABLE, COMPUTED, APPROXIMATE, CONJECTURED, UNKNOWN и PARTIAL. CPU-first; L1. Реализация и выполнение тестов не заявляются.


## AL-AR04-316 — Optimization, Search and Resource-Aware Problem Solving

- Спецификация: `docs/architecture/AL-AR04-316/00AR-04_AL-AR04-316_OPTIMIZATION_SEARCH_AND_RESOURCE_AWARE_PROBLEM_SOLVING.md`.
- 167 018 символов; 51 процедура AL316.01–AL316.51; 55 инвариантов INV316-01–INV316-55; 52 проектных тестовых сценария T316-01–T316-52; 120 проектных типов данных в 6 семействах.
- Разделены FEASIBLE, BEST_KNOWN, LOCALLY_OPTIMAL, GLOBALLY_OPTIMAL, PARETO_NONDOMINATED, PARETO_OPTIMAL, INFEASIBLE, UNBOUNDED, PARTIAL и RESOURCE_EXHAUSTED. Формализованы branch-and-bound, bounds/gap, Pareto archive, robust/scenario optimization, checkpoint/resume, solver portfolios, benchmark integrity и CPU/RAM-aware scheduling.
- Learned heuristics могут направлять поиск, но не обходят проверку feasibility, корректность bounds и proof requirements. CPU-first; L1. Реализация и выполнение тестов не заявляются.


## AL-AR04-317 — Decision Theory, Utility, Risk and Preference Reasoning

- Спецификация: `docs/architecture/AL-AR04-317/00AR-04_AL-AR04-317_DECISION_THEORY_UTILITY_RISK_AND_PREFERENCE_REASONING.md`.
- 174 418 символов; 50 процедур AL317.01–AL317.50; 55 инвариантов INV317-01–INV317-55; 52 проектных тестовых сценария T317-01–T317-52; 125 проектных типов данных в 6 семействах.
- Разделяет outcome, value, preference, utility, risk, uncertainty, normative constraints и recommendation. Описывает expected/non-expected utility, MCDA, outranking, lexicographic preferences, joint risks, tail risk, fairness, robust/adaptive decisions, value of information/computation, sensitivity, abstention и governance.
- Рекомендация не является разрешением на действие; права, safety и hard constraints не компенсируются utility. L1; реализация и выполнение тестов не заявляются.


## AL-AR04-318 — Causal Decision Evaluation, Intervention Planning and Counterfactual Policy Analysis

- Спецификация: `docs/architecture/AL-AR04-318/00AR-04_AL-AR04-318_CAUSAL_DECISION_EVALUATION_INTERVENTION_PLANNING_AND_COUNTERFACTUAL_POLICY_ANALYSIS.md`.
- 184 585 символов; 50 процедур AL318.01–AL318.50; 56 инвариантов INV318-01–INV318-56; 53 проектных тестовых сценария T318-01–T318-53; 123 проектных типа данных в 6 семействах.
- Разделяет наблюдение, условное распределение, do-intervention и potential outcomes; описывает causal DAG/SCM, estimands, confounding/collider/selection bias, identification, target trial emulation, time-varying treatment, mediation, interference, counterfactual branches, sensitivity, transportability, policy feedback и ресурсные ограничения.
- Неидентифицируемость — допустимый результат; counterfactual worlds не становятся фактами; causal estimate не является предпочтением или разрешением на действие. L1; реализация и выполнение тестов не заявляются.


## AL-AR04-319 — Scientific Hypothesis Generation, Experimental Design and Active Evidence Acquisition

- Спецификация: `docs/architecture/AL-AR04-319/00AR-04_AL-AR04-319_SCIENTIFIC_HYPOTHESIS_GENERATION_EXPERIMENTAL_DESIGN_AND_ACTIVE_EVIDENCE_ACQUISITION.md`.
- 193 078 символов; 50 процедур AL319.01–AL319.50; 55 инвариантов INV319-01–INV319-55; 52 проектных тестовых сценария T319-01–T319-52; 128 проектных типов данных в 6 семействах.
- Охват: генерация конкурирующих гипотез, prior-art и knowledge-gap analysis, проверяемые предсказания, preregistration, experiment design, controls/randomization/blinding, sample and measurement planning, Bayesian expected information gain, model discrimination, adaptive/sequential experiments, negative results, replication and active evidence acquisition.
- Hypothesis generation не равна подтверждению; exploratory и confirmatory этапы разделены; prediction ledger неизменяем; проектирование эксперимента не даёт разрешения на его исполнение. L1; runtime и выполнение тестов не заявляются.
### AL-AR04-321 — Транзакционное согласование изменений мысли между несколькими представлениями

- Спецификация: `docs/architecture/00AR-04_AL-AR04-321_CROSS_REPRESENTATION_THOUGHT_REVISION_TRANSACTIONS_AND_CONSISTENCY_BARRIERS.md`.
- 40 процедур AL321.01–AL321.40; 50 инвариантов INV321-01–INV321-50; 50 проектных сценариев T321-01–T321-50 в EXP-232; 6 семейств проектных типов данных.
- Введены Semantic Transaction, Thought Object reference, Representation Dependency Graph, staging, consistency barriers, generation manifest, commit receipt, read-back и read-only reconciliation.
- Отличает локальную валидность представлений от межпредставительной согласованности; сохраняет конфликты и устаревшие проекции; не допускает выдачи staging за опубликованное состояние.
- Границы ответственности: AL275/276 — представления и операции; AL272-57/58 — workspace и координация; AL129 — согласование ветвей; AL272-92 — атомарная граница хранения; AL130 — трассировка. AL275/276 находятся в отдельной незавершённой линии PR #1 и пока не включены в базовую ветку AL321.
- CPU-first / SQL-friendly. Статус L1; EXP-232 NOT_STARTED; реализация, выполнение тестов, benchmark и независимая валидация не заявляются; CI NOT_INVOKED.

## AL-AR04-322 L2 — deterministic control decision engine

- Реализация: `AGI_php/src/CognitiveControlDecisionEngine.php`.
- Адресный тест: `AGI_php/tests/al322_l2_cognitive_control_decision_engine.php`.
- Контракт: `docs/implementation/AL-AR04-322_L2_IMPLEMENTATION_CONTRACT.md`.
- Добавлен чистый детерминированный decision engine: hard-constraint filtering до ранжирования, явные статусы UNKNOWN, раздельные urgency/importance, resource-specific budgets, защищённый резерв, approval/permit checks, независимая проверка critical-risk вариантов, deadline checks, детерминированный digest и маршрутизация внешних эффектов только к AL-309 execution gate.
- Существующие BudgetAllocator (AL-109), ResourceEnvelopeManager (AL-139), ControlledReplayExecutor (AL-258), AL-309 и AL-321 не заменяются и не дублируются.
- Важное ограничение: реализация только выбирает допустимую опцию. Она не исполняет процедуру, не меняет workspace, не пишет долговременный журнал и не выдаёт разрешения. Поле `journal_persisted` всегда false до отдельного persistence adapter.
- L2 source/test artifacts added. Local isolated mirror: PHP 8.4.24 syntax checks passed and 34 targeted assertions passed. The repository checkout itself was not executed; no integrated runtime, SQLite journal, benchmark or CI result is claimed. `pdo_sqlite` was unavailable in the local environment. GitHub Actions remain prohibited without separate explicit approval.
## AL-AR04-341 — Request-to-Outcome Fulfillment Integrity Audit

- Спецификация: `docs/architecture/00AR-04_AL-AR04-341_REQUEST_TO_OUTCOME_FULFILLMENT_INTEGRITY_AUDIT.md`.
- 36 алгоритмов AL341.01–AL341.36; 44 инварианта INV341-01–INV341-44; 10 transient read-only projections; EXP-253 содержит 84 сценария T253-001–T253-084.
- AL-341 проверяет сквозную непрерывность от исходных требований пользователя через ResponseObjective, GoalPredicate, PlanRecord, execution receipts и postconditions до DeliveredResponse. Различает explicit/inferred requirements, constraints/preferences/prohibitions, requested outputs, authorization, dispatch, execution, verification, delivery and user acceptance.
- Владельцы: AL-057 — многоходовой диалог; AL-274 — intent/ResponseObjective/AnswerPlan/response; AL-078 — goal/intention/commitment lifecycle; AL-222 — planning and goal verification; AL-028 — runtime execution. AL-341 не создаёт goal/task/fulfillment registries, не планирует, не исполняет и не изменяет каноническое состояние.
- Research 40: `docs/sources/40_REQUEST_FULFILLMENT_TASK_SUCCESS_AND_DIALOGUE_STATE_EVALUATION.md`.
- EXP-253: 84 сценария, NOT_STARTED. Owner review, API/schema inspection, implementation, fixtures, tests, benchmarks and independent validation не выполнены. GitHub Actions/CI не запускались.

## Понимание смысла и медицинское образование

- [AL-AR04-368 — контекстное построение значения слова и проверяемое понимание](docs/architecture/00AR-04_AL-AR04-368_CONTEXTUAL_WORD_MEANING_AND_DEMONSTRABLE_UNDERSTANDING.md) — 24 алгоритма, контекстная семантика, композиция предложений, проверка понимания и корректировка выводов.
- [Research 67 — нейрокогнитивные механизмы понимания слов](docs/sources/67_NEUROCOGNITIVE_MECHANISMS_OF_WORD_UNDERSTANDING.md) — распределённая семантическая сеть, controlled semantic cognition, контекстная динамика и N400.
- [EXP-279 — проверка AL-368](docs/experiments/279_AL368_CONTEXTUAL_UNDERSTANDING_VALIDATION_PLAN.md) — матрица минимум из 100 сценариев; все NOT_STARTED.
- [CMP-MED-001 — медицинская научная грамотность и системное понимание медицины](skills/medicine/CMP-MED-001_MEDICAL_SCIENTIFIC_LITERACY_AND_SYSTEMATIC_MEDICINE.md) — предметная компетенция и спиральная программа медицинского образования Риты с границами клинической безопасности.
## AL-AR04-384 — Sequential Policy Evaluation Support & Counterfactual Action-Probability Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-384_SEQUENTIAL_POLICY_EVALUATION_SUPPORT_AND_COUNTERFACTUAL_ACTION_PROBABILITY_INTEGRITY_AUDIT.md`.
- 36 algorithms AL384.01–AL384.36; 44 invariants INV384-01–INV384-44; 10 transient read-only projections; EXP-297 contains 84 scenarios T297-001–T297-084.
- Read-only cross-owner audit of target/behavior policy identity, action-probability provenance, decision-time history, sequential support, trajectory censoring/selection, evaluation leakage, estimator assumptions, weight concentration, distribution shift and claim scope.
- Non-duplication: AL-248 owns adaptation and behavior-policy change; AL-249 owns nested learning evaluation and leakage; AL-327 owns causal identification and positivity; AL-329 owns drift surveillance; AL-330 owns governed policy revision; AL-337/351/370 own outcome/feedback integrity; AL-383 owns joint strategy identity. AL-384 only audits sequential policy-evaluation support and evidence continuity.
- Research 83: `docs/sources/83_DYNAMIC_POLICIES_SEQUENTIAL_SUPPORT_PROPENSITY_PROVENANCE_AND_OFF_POLICY_EVALUATION_LIMITS.md`.
- EXP-297: 84 scenarios, NOT_STARTED. Owner review NOT_STARTED; runtime API/schema inspection PARTIAL; implementation, fixtures, tests and independent validation not performed. GitHub Actions/CI not run.
## AL-AR04-409 — Manufacturing Structural Load-Path, Connection-Behavior & Strength-Claim Evidence Integrity Audit

- Architecture: `docs/architecture/00AR-04_AL-AR04-409_MANUFACTURING_STRUCTURAL_LOAD_PATH_CONNECTION_BEHAVIOR_AND_STRENGTH_CLAIM_EVIDENCE_INTEGRITY_AUDIT.md`.
- 36 algorithms AL409.01–AL409.36; 44 invariants INV409-01–INV409-44; 10 transient read-only projections; EXP-322 contains 84 scenarios T322-001–T322-084.
- Research 108: ASME V&V 10-2019 (R2025); NASA-STD-5001B w/Change 3; NASA FEM/load-path lessons; JSC 65829 Rev B; NASA-HDBK-5026; NASA FEM verification example; NIST FEM verification/uncertainty research.
- Scope: read-only audit of structural intended use, released/as-built configuration, load derivation and combinations, physical load-path continuity, joints and boundary conditions, model idealizations, numerical verification/convergence, test/model commensurability and evidence behind strength/stiffness/stability claims.
- Non-duplication: AL-140/136 own physical reasoning and model principles; AL-200/AL-272-44 own simulation and general V&V; AL-406 owns manufacturing model applicability; AL-404/405 own configuration/process plan; AL-407/408 own material and inspection evidence; AL-386 retains authority. AL-409 does not solve FEA, calculate stress/strength/margins, select factors or certify designs.
- Owner review NOT_STARTED; runtime API/schema inspection NOT_STARTED; implementation NOT_IMPLEMENTED; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED. GitHub Actions/CI not run.
AL-186: спецификация L1 и начальный PHP-срез (EnvironmentManifestBuilder, EnvironmentManifestValidator, WorkflowDefinitionValidator, ExecutionRecordValidator, ReplayPlanValidator, EnvironmentIndependenceAssessor, ReproductionComparator, ReproducibilityEvidenceVerifier, ReproducibilityReportBuilder, AcceptanceCriteriaEvaluator, MeasurementProvenanceValidator, CalibrationTraceabilityVerifier, CalibrationUncertaintyPropagationEngine, MeasurementModelSensitivityAnalyzer, DimensionalAnalysisEngine, SIUnitRegistryAndConversionEngine, UnitAwareMeasurementModelNormalizer) опубликованы; девять harness содержат 302 написанных assertions, но не запускались. Acceptance criteria теперь извлекаются из digest-проверенных output artifacts; ReplayPlan schema 1.1.0 требует sealed measurement bindings. Тесты не запускались, независимое воспроизведение не заявляется. GitHub Actions/CI не запускать без отдельного разрешения владельца.


- **AL-186.11 — MeasurementProvenanceValidator:** [спецификация](docs/human-thought-algorithms/186_11_MEASUREMENT_PROVENANCE_VALIDATION.md) и [PHP-компонент](AGI_php/src/MeasurementProvenanceValidator.php) — проверка происхождения измерений: прибор, калибровка, методика, acquisition, raw data, бюджет неопределённости, среда, обработка и provenance chain. 40 новых сценариев добавлены в EXP-118; все NOT_STARTED. Компонент проверяет структуру и доступные digest/length, но не аутентифицирует прибор/issuer и не доказывает метрологическую прослеживаемость или научную истинность.


- **AL-186.12 — CalibrationTraceabilityVerifier:** [спецификация](docs/human-thought-algorithms/186_12_CALIBRATION_TRACEABILITY_GRAPH_VERIFICATION.md) и [PHP-компонент](AGI_php/src/CalibrationTraceabilityVerifier.php) — проверка графа цепочки калибровок, временной применимости каждого калибровочного события, связей эталонов, области измерения, неопределённости и целостности сертификатов. 30 новых сценариев добавлены в EXP-118; все NOT_STARTED. Компонент не аутентифицирует сертификаты/приборы и не доказывает независимую SI-прослеживаемость.


- **AL-186.13 — CalibrationUncertaintyPropagationEngine:** [спецификация](docs/human-thought-algorithms/186_13_CALIBRATION_UNCERTAINTY_PROPAGATION_ENGINE.md) и [PHP-компонент](AGI_php/src/CalibrationUncertaintyPropagationEngine.php) — детерминированное распространение неопределённости первого порядка по матрице ковариации и коэффициентам чувствительности, с полной матрицей вкладов, проверкой симметрии/PSD и явными ограничениями. 30 сценариев добавлены в EXP-118; все NOT_STARTED. Компонент не выводит чувствительности, не конвертирует единицы и не устанавливает вероятность покрытия.


- **AL-186.14 — MeasurementModelSensitivityAnalyzer:** [спецификация](docs/human-thought-algorithms/186_14_MEASUREMENT_MODEL_SENSITIVITY_ANALYZER.md) и [PHP-компонент](AGI_php/src/MeasurementModelSensitivityAnalyzer.php) — вычисление локальных коэффициентов чувствительности из ограниченного AST математической модели, символьное дифференцирование и проверка центральными конечными разностями. 40 сценариев добавлены в EXP-118; все NOT_STARTED. Компонент не исполняет произвольный код, не доказывает глобальную правильность модели и не выполняет размерностный анализ.


- **AL-186.15 — DimensionalAnalysisEngine:** [спецификация](docs/human-thought-algorithms/186_15_DIMENSIONAL_ANALYSIS_ENGINE.md) и [PHP-компонент](AGI_php/src/DimensionalAnalysisEngine.php) — вывод размерностей из ограниченного AST, проверка совместимости операций, размерностей коэффициентов чувствительности, ковариаций и вкладов бюджета неопределённости. 40 сценариев добавлены в EXP-118; все NOT_STARTED. Конверсия единиц не выполняется, физическая корректность модели не заявляется.


- **AL-186.16 — SIUnitRegistryAndConversionEngine:** [спецификация](docs/human-thought-algorithms/186_16_SI_UNIT_REGISTRY_AND_CONVERSION_ENGINE.md) и [PHP-компонент](AGI_php/src/SIUnitRegistryAndConversionEngine.php) — версионированный реестр единиц, ограниченное разрешение SI-префиксов, линейные и аффинные преобразования, отдельная семантика температурных точек и интервалов, provenance-запись с SHA-256 fingerprint. 40 сценариев добавлены в EXP-118; все NOT_STARTED. Реестр является начальной выборкой, а численные преобразования используют floating-point.


- **AL-186.17 — UnitAwareMeasurementModelNormalizer:** [спецификация](docs/human-thought-algorithms/186_17_UNIT_AWARE_MEASUREMENT_MODEL_NORMALIZER.md) и [PHP-компонент](AGI_php/src/UnitAwareMeasurementModelNormalizer.php) — согласованное преобразование значений измерительной модели, ковариации, коэффициентов чувствительности и выходной неопределённости между единицами; affine offsets применяются только к значениям точек, differential scales используются для ковариаций и производных. 40 сценариев добавлены в EXP-118; все NOT_STARTED. L1, tests/CI not run.


- **AL-186.18 — NormalizedUncertaintyPropagationPipeline:** [спецификация](docs/human-thought-algorithms/186_18_NORMALIZED_UNCERTAINTY_PROPAGATION_PIPELINE.md) и [PHP-компонент](AGI_php/src/NormalizedUncertaintyPropagationPipeline.php) — интеграция AL-186.17 и AL-186.13 с расчётом в исходных и нормализованных единицах, проверкой инвариантности дисперсии и сквозной трассировкой. 40 сценариев добавлены в EXP-118; все NOT_STARTED. L1, tests/CI not run.


- **AL-186.19 — MultiOutputMeasurementCovarianceEngine:** [спецификация](docs/human-thought-algorithms/186_19_MULTI_OUTPUT_MEASUREMENT_COVARIANCE_ENGINE.md) и [PHP-компонент](AGI_php/src/MultiOutputMeasurementCovarianceEngine.php) — многовыходное распространение ковариации `Uy = J Ux Jᵀ`, нормализация единиц входов/выходов, матрица корреляций и полный тензор парных вкладов. 40 сценариев добавлены в EXP-118; все NOT_STARTED. L1, tests/CI not run.


- **AL-186.20 — SparseCovarianceDependencyGraphEngine:** [спецификация](docs/human-thought-algorithms/186_20_SPARSE_COVARIANCE_DEPENDENCY_GRAPH_ENGINE.md) и [PHP-компонент](AGI_php/src/SparseCovarianceDependencyGraphEngine.php) — разреженный граф ковариаций с раздельными состояниями KNOWN_VALUE, KNOWN_ZERO, UNKNOWN и UNSPECIFIED, подсчётом неполных пар, компонентами связности и PSD-проверкой только для полной матрицы. 40 сценариев добавлены в EXP-118; все NOT_STARTED. L1, tests/CI not run.


- **AL-186.21 — CovarianceCompletionConsistencyAnalyzer:** [спецификация](docs/human-thought-algorithms/186_21_COVARIANCE_COMPLETION_CONSISTENCY_ANALYZER.md) и [PHP-компонент](AGI_php/src/CovarianceCompletionConsistencyAnalyzer.php) — анализ частично заданных ковариаций, необходимые попарные границы Cauchy–Schwarz, проверка полностью заданных главных подматриц 3×3 и консервативные статусы CONTRADICTION / INDETERMINATE / NO_CONTRADICTION_FOUND. 40 сценариев добавлены в EXP-118; все NOT_STARTED. L1, tests/CI not run.


- **AL-186.22 — ChordalCovarianceCliqueAnalyzer:** [спецификация](docs/human-thought-algorithms/186_22_CHORDAL_COVARIANCE_CLIQUE_ANALYZER.md) и [PHP-компонент](AGI_php/src/ChordalCovarianceCliqueAnalyzer.php) — MCS/PEO-проверка хордальности, максимальные клики, лес пересечений, running-intersection и PSD-completion theorem для хордальных шаблонов. 40 сценариев добавлены в EXP-118; все NOT_STARTED. L1, tests/CI not run.


- **AL-186.23 — SparsePsdCompletionWitnessGenerator:** [спецификация](docs/human-thought-algorithms/186_23_SPARSE_PSD_COMPLETION_WITNESS_GENERATOR.md) и [PHP-компонент](AGI_php/src/SparsePsdCompletionWitnessGenerator.php) — построение гипотетического PSD-свидетеля из явно переданных евклидовых Gram-векторов, проверка всех известных ковариаций и сохранение исходного графа без изменений. 40 сценариев добавлены в EXP-118; все NOT_STARTED. L1, tests/CI not run.


- **AL-186.24 — IndependentPsdWitnessVerifier:** [спецификация](docs/human-thought-algorithms/186_24_INDEPENDENT_PSD_WITNESS_VERIFIER.md) и [PHP-компонент](AGI_php/src/IndependentPsdWitnessVerifier.php) — независимая проверка структуры PSD-свидетеля, симметричности, численной положительной полуопределённости, fingerprint и согласованности с исходным графом. 40 сценариев добавлены в EXP-118; все NOT_STARTED. L1, tests/CI not run.


- **AL-186.25 — PsdWitnessReproducibilityLab:** [спецификация](docs/human-thought-algorithms/186_25_PSD_WITNESS_REPRODUCIBILITY_LAB.md) и [PHP-компонент](AGI_php/src/PsdWitnessReproducibilityLab.php) — повторный запуск кандидата, независимая проверка архивного и повторно построенного PSD-свидетелей, сравнение точной идентичности и численной эквивалентности. 40 сценариев добавлены в EXP-118; все NOT_STARTED. L1, tests/CI not run.


- **AL-186.26 — ImmutableResearchExperimentArchive:** [спецификация](docs/human-thought-algorithms/186_26_IMMUTABLE_RESEARCH_EXPERIMENT_ARCHIVE.md) и [PHP-компонент](AGI_php/src/ImmutableResearchExperimentArchive.php) — архивирование артефактов с SHA-256, история событий с цепочкой хешей, проверка целостности и добавление событий без изменения предыдущего архива. 40 сценариев EXP-118, NOT_STARTED; L1, tests/CI not run.


- **AL-186.27 — ResearchEvidenceClaimProvenanceEngine:** [спецификация](docs/human-thought-algorithms/186_27_RESEARCH_EVIDENCE_CLAIM_PROVENANCE_ENGINE.md) и [PHP-компонент](AGI_php/src/ResearchEvidenceClaimProvenanceEngine.php) — типизированный граф свидетельств и утверждений, явные связи поддержки/опровержения, проверка циклов происхождения и структурная оценка без автоматического вывода истинности. 40 сценариев EXP-118, NOT_STARTED; L1, tests/CI not run.


- **AL-186.28 — EvidenceQualityIndependenceAnalyzer:** [спецификация](docs/human-thought-algorithms/186_28_EVIDENCE_QUALITY_INDEPENDENCE_ANALYZER.md) и [PHP-компонент](AGI_php/src/EvidenceQualityIndependenceAnalyzer.php) — группировка свидетельств по первичному происхождению, анализ общего upstream lineage, обнаружение точных digest-дубликатов, сравнение методик и качественные домены без числового рейтинга. 40 сценариев EXP-118, NOT_STARTED; L1, tests/CI not run.


- **AL-186.29 — EvidenceSynthesisContradictionFramework:** [спецификация](docs/human-thought-algorithms/186_29_EVIDENCE_SYNTHESIS_CONTRADICTION_RESOLUTION_FRAMEWORK.md) и [PHP-компонент](AGI_php/src/EvidenceSynthesisContradictionFramework.php) — проверка сопоставимости результатов, обнаружение кандидатов на конфликт, сохранение конкурирующих объяснений и формирование перечня различающих наблюдений без автоматического выбора победителя. 40 сценариев EXP-118, NOT_STARTED; L1, tests/CI not run.


- **AL-186.30 — ExperimentalDesignActiveInvestigationPlanner:** [спецификация](docs/human-thought-algorithms/186_30_EXPERIMENTAL_DESIGN_ACTIVE_INVESTIGATION_PLANNER.md) и [PHP-компонент](AGI_php/src/ExperimentalDesignActiveInvestigationPlanner.php) — проверка допустимости и детерминированное ранжирование кандидатных планов по различающей способности гипотез и явным ограничениям ресурсов, бюджета, времени и safety review. 40 сценариев EXP-118, NOT_STARTED; L1, tests/CI not run.


- **AL-186.31 — AutomatedExperimentalDesignGenerator:** [спецификация](docs/human-thought-algorithms/186_31_AUTOMATED_EXPERIMENTAL_DESIGN_GENERATOR.md) и [PHP-компонент](AGI_php/src/AutomatedExperimentalDesignGenerator.php) — генерация полных и регулярных дробных двухуровневых факторных матриц, репликация, воспроизводимый порядок запусков, defining relation, разрешение и классы алиасов. 40 сценариев EXP-118 (1015–1054), NOT_STARTED; L1, tests/CI not run.

- **AL-186.32 — BlockingRandomizationConstrainedRunAllocationEngine:** [спецификация](docs/human-thought-algorithms/186_32_BLOCKING_RANDOMIZATION_CONSTRAINED_RUN_ALLOCATION_ENGINE.md) и [PHP-компонент](AGI_php/src/BlockingRandomizationConstrainedRunAllocationEngine.php) — точное распределение запусков по явно заданным блокам, allowlist/denylist, контроль ёмкости, воспроизводимая внутриблочная рандомизация и описательные диагностики баланса. 40 сценариев EXP-118 (1055–1094), NOT_STARTED; L1, tests/CI not run.

- **AL-186.33 — SplitPlotMultiStageExperimentalDesignEngine:** [спецификация](docs/human-thought-algorithms/186_33_SPLIT_PLOT_MULTI_STAGE_EXPERIMENTAL_DESIGN_ENGINE.md) и [PHP-компонент](AGI_php/src/SplitPlotMultiStageExperimentalDesignEngine.php) — иерархия whole-plot/subplot и более глубоких экспериментальных единиц, назначение факторов по стадиям, повторы на родителя, воспроизводимый sibling-order, предрасчёт лимитов матриц и терминальные запуски с полным путём предков. 40 сценариев EXP-118 (1095–1134), NOT_STARTED; L1, tests/CI not run.

- **AL-186.34 — ExperimentalErrorStructureMixedModelSpecificationEngine:** [спецификация](docs/human-thought-algorithms/186_34_EXPERIMENTAL_ERROR_STRUCTURE_MIXED_MODEL_SPECIFICATION_ENGINE.md) и [PHP-компонент](AGI_php/src/ExperimentalErrorStructureMixedModelSpecificationEngine.php) — формирование аудируемого символического кандидата смешанной модели из иерархии экспериментальных единиц; явные роли FIXED/RANDOM/UNRESOLVED, случайные эффекты единиц, роли взаимодействий, кандидатные страты ошибок и предположения о ковариации. 40 сценариев EXP-118 (1135–1174), NOT_STARTED; L1, tests/CI not run.

- **AL-186.35 — IndependentMixedModelStructureValidator:** [спецификация](docs/human-thought-algorithms/186_35_INDEPENDENT_MIXED_MODEL_STRUCTURE_VALIDATOR.md) и [PHP-компонент](AGI_php/src/IndependentMixedModelStructureValidator.php) — независимая проверка иерархии экспериментальных единиц, terminal-run соответствия, fingerprints, кандидатных страт, деклараций FIXED/RANDOM/UNRESOLVED, случайных эффектов и взаимодействий; разделение ERROR/WARNING/INFO; без доказательства статистической идентифицируемости и без разрешения анализа. 40 сценариев EXP-118 (1175–1214), NOT_STARTED; L1, tests/CI not run.

- **AL-186.36 — DesignMatrixRankEstimabilityAnalyzer:** [спецификация](docs/human-thought-algorithms/186_36_DESIGN_MATRIX_RANK_ESTIMABILITY_ANALYZER.md) и [PHP-компонент](AGI_php/src/DesignMatrixRankEstimabilityAnalyzer.php) — построение X/Z по observation-level данным, явное кодирование факторов, взаимодействия, случайные intercept/slopes, численный ранг, свидетельства зависимых столбцов, оценимость контрастов и диагностика отсутствующих категориальных комбинаций. 40 сценариев EXP-118 (1215–1254), NOT_STARTED; L1, tests/CI not run.

- **AL-186.37 — CovarianceParameterIdentifiabilityAnalyzer:** [спецификация](docs/human-thought-algorithms/186_37_COVARIANCE_PARAMETER_IDENTIFIABILITY_ANALYZER.md) и [PHP-компонент](AGI_php/src/CovarianceParameterIdentifiabilityAnalyzer.php) — формирование отображения линейных ковариационных параметров в V, построение ZKZᵀ и residual basis, агрегирование общих параметров, численный ранг и базис ядра как свидетельство неидентифицируемости. 40 сценариев EXP-118 (1255–1294), NOT_STARTED; L1, tests/CI not run.

- **AL-186.38 — CovariancePsdFeasibilityAnalyzer:** [спецификация](docs/human-thought-algorithms/186_38_COVARIANCE_PSD_FEASIBILITY_ANALYZER.md) и [PHP-компонент](AGI_php/src/CovariancePsdFeasibilityAnalyzer.php) — проверка симметричности, спектральная PSD/PD-классификация методом Jacobi, пограничные собственные значения, отрицательные направления-свидетели, оценка явных affine covariance evaluations без ремонта матриц. 40 сценариев EXP-118 (1295–1334), NOT_STARTED; L1, tests/CI not run.

- **AL-186.39 — CovarianceParameterDomainFeasibilityAnalyzer:** [спецификация](docs/human-thought-algorithms/186_39_COVARIANCE_PARAMETER_DOMAIN_FEASIBILITY_ANALYZER.md) и [PHP-компонент](AGI_php/src/CovarianceParameterDomainFeasibilityAnalyzer.php) — глобальная PSD/PD-проверка affine covariance map на полном convex hull генераторов или углах axis-aligned box, проверка линейных ограничений, контрпримеры и доказательство через выпуклость PSD-конуса. 40 сценариев EXP-118 (1335–1374), NOT_STARTED; L1, tests/CI not run.

- **AL-186.40 — PolytopeVertexEnumerationCompletenessCertificate:** [спецификация](docs/human-thought-algorithms/186_40_POLYTOPE_VERTEX_ENUMERATION_COMPLETENESS_CERTIFICATE.md) и [PHP-компонент](AGI_php/src/PolytopeVertexEnumerationCompletenessCertificate.php) — точное H→V перечисление вершин ограниченных многогранников через исчерпывающие активные множества, положительный сертификат ограниченности, рациональную арифметику и fail-closed обработку переполнения. 40 сценариев EXP-118 (1375–1414), NOT_STARTED; L1, tests/CI not run.

- **AL-186.41 — ExactRationalPsdMatrixCertificate:** [спецификация](docs/human-thought-algorithms/186_41_EXACT_RATIONAL_PSD_MATRIX_CERTIFICATE.md) и [PHP-компонент](AGI_php/src/ExactRationalPsdMatrixCertificate.php) — точная проверка симметрии и PSD по всем главным минорам, PD по критерию Сильвестра с точным LDLᵀ, рациональная арифметика и fail-closed overflow. 40 сценариев EXP-118 (1415–1454), NOT_STARTED; L1, tests/CI not run.

- **AL-186.42 — ExactRationalNegativeQuadraticWitnessGenerator + ExactRationalQuadraticWitnessVerifier:** [спецификация](docs/human-thought-algorithms/186_42_EXACT_RATIONAL_NEGATIVE_QUADRATIC_FORM_WITNESS_GENERATOR.md), [генератор](AGI_php/src/ExactRationalNegativeQuadraticWitnessGenerator.php), [независимый верификатор](AGI_php/src/ExactRationalQuadraticWitnessVerifier.php) — точный рациональный вектор (x) с (x^T A x < 0), конгруэнтное исключение, Schur complement, отдельная обработка нулевого диагонального pivot и независимая перепроверка по исходной матрице. 40 сценариев EXP-118 (1455–1494), NOT_STARTED; L1, tests/CI not run.

- **AL-186.43 — ExactRationalWitnessReproducibilityCertificate:** [спецификация](docs/human-thought-algorithms/186_43_EXACT_RATIONAL_WITNESS_REPRODUCIBILITY_CERTIFICATE.md), [компонент](AGI_php/src/ExactRationalWitnessReproducibilityCertificate.php) — связывание исходной матрицы, точного рационального witness, независимой проверки и повторного запуска; отдельные exact-payload и semantic-matrix SHA-256; optional pointer на AL-186.26 archive без заявления о проверке архива. 40 сценариев EXP-118 (1495–1534), NOT_STARTED; L1, tests/CI not run.

- **AL-186.44 — ExactRationalWitnessEvidenceLedger:** [спецификация](docs/human-thought-algorithms/186_44_IMMUTABLE_ARCHIVE_INTEGRATION_WITNESS_EVIDENCE_LEDGER.md), [компонент](AGI_php/src/ExactRationalWitnessEvidenceLedger.php) — связывание AL-186.43 с AL-186.26; отдельные артефакты исходного входа, матрицы, рационального свидетельства, независимого отчёта и сертификата; типизированные DERIVED_FROM/VERIFIED_BY/REPLAYED_FROM; append-only replay events и восстановление истории. 40 сценариев EXP-118 (1535–1574), NOT_STARTED; L1, tests/CI not run.

- **AL-186.45 — PortableEvidenceArchiveIndependentVerifier:** [спецификация](docs/human-thought-algorithms/186_45_INDEPENDENT_PORTABLE_EVIDENCE_ARCHIVE_VERIFIER.md), [PHP-компонент](AGI_php/src/PortableEvidenceArchiveIndependentVerifier.php) — независимая проверка переносимого AL-186.26/AL-186.44 архива, межартефактных связей, сертификата AL-186.43, точного рационального свидетельства и replay; внешний source comparison и отдельный fingerprint отчёта. 40 сценариев EXP-118 (1575–1614), NOT_STARTED; L1, tests/CI not run.

- **AL-186.46 — IndependentVerificationAttestationConsensus:** [спецификация](docs/human-thought-algorithms/186_46_INDEPENDENT_VERIFICATION_ATTESTATION_CROSS_INSTANCE_CONSENSUS.md), [PHP-компонент](AGI_php/src/IndependentVerificationAttestationConsensus.php) — Ed25519-подписанные заключения независимой проверки, внешний trust registry, отзыв ключей и осторожное межэкземплярное сопоставление по digest архива, результатам и fingerprints программного обеспечения; без majority-vote truth claims. 40 сценариев EXP-118 (1615–1654), NOT_STARTED; L1, tests/CI not run.

- **AL-186.47 — KnowledgeConflictEvidenceAnalyzer:** [спецификация](docs/human-thought-algorithms/186_47_INDEPENDENT_KNOWLEDGE_CONFLICT_DETECTION_EVIDENCE_BASED_RESOLUTION.md), [PHP-компонент](AGI_php/src/KnowledgeConflictEvidenceAnalyzer.php) — классификация прямых логических, контекстных, дефиниционных и измерительных расхождений; анализ происхождения доказательств, общих источников и графа зависимостей; сохранение всех гипотез без автоматического выбора победителя. 40 сценариев EXP-118 (1655–1694), NOT_STARTED; L1, tests/CI not run.

- **AL-186.48 — ConditionalKnowledgeResolutionEngine:** [спецификация](docs/human-thought-algorithms/186_48_CONDITIONAL_KNOWLEDGE_HYPOTHESIS_RESOLUTION_ENGINE.md), [PHP-компонент](AGI_php/src/ConditionalKnowledgeResolutionEngine.php) — условные утверждения с типизированными условиями, трёхзначная оценка применимости (SATISFIED / NOT_SATISFIED / UNKNOWN), консервативная проверка пересечения областей и read-only контекстное представление гипотез; без автоматического выбора истины. 40 сценариев EXP-118 (1695–1734), NOT_STARTED; L1, tests/CI not run.

- **AL-186.49 — FormalConditionAlgebraConstraintReasoner:** [спецификация](docs/human-thought-algorithms/186_49_FORMAL_CONDITION_ALGEBRA_CONSTRAINT_REASONING.md), [PHP-компонент](AGI_php/src/FormalConditionAlgebraConstraintReasoner.php) — декларативная AST-алгебра AND/OR/NOT/comparison/exists, трёхзначная логика, детерминированный bounded search по конечным доменам; SATISFIABLE с witness, UNSATISFIABLE только при полном переборе закрытых доменов, иначе UNKNOWN. 40 сценариев EXP-118 (1735–1774), NOT_STARTED; L1, tests/CI not run.

- **AL-186.50 — ConstraintProofTraceEngine:** [спецификация](docs/human-thought-algorithms/186_50_CONSTRAINT_PROOF_TRACE_ENGINE.md), [PHP-компонент](AGI_php/src/ConstraintProofTraceEngine.php) — переносимые трассы вычислений AST и конечного перебора, события узлов и назначений, SHA-256 hash-chain, проверка целостности и replay результатов. Не доказывает личность производителя, доверенное время или научную истинность. 40 сценариев EXP-118 (1775–1814), NOT_STARTED; L1, tests/CI not run.

- **AL-186.51 — ProofGraphCausalReasoningEngine:** [спецификация](docs/human-thought-algorithms/186_51_PROOF_GRAPH_CAUSAL_REASONING_ENGINE.md), [PHP-компонент](AGI_php/src/ProofGraphCausalReasoningEngine.php) — типизированный граф источников, фактов, выводов, заключений, контрпримеров и гипотез; отношения поддержки, происхождения, противоречия и зависимости; обратная навигация, ограниченное перечисление путей и поиск циклов. Не доказывает причинную или научную истинность. 40 сценариев EXP-118 (1815–1854), NOT_STARTED; L1, tests/CI not run.

- **AL-186.52 — MinimalEvidenceCounterfactualEngine:** [спецификация](docs/human-thought-algorithms/186_52_MINIMAL_EVIDENCE_COUNTERFACTUAL_REASONING.md), [PHP-компонент](AGI_php/src/MinimalEvidenceCounterfactualEngine.php) — извлечение inclusion-minimal корневых узлов среди путей и контрфактическое исключение узлов/связей с повторным анализом upstream-достижимости. Не доказывает логическую достаточность наборов или реальные причинные эффекты. 40 сценариев EXP-118 (1855–1894), NOT_STARTED; L1, tests/CI not run.

- **AL-186.53 — InferenceRuleAndOrProofCalculus:** [спецификация](docs/human-thought-algorithms/186_53_INFERENCE_RULE_AND_OR_PROOF_CALCULUS.md), [PHP-компонент](AGI_php/src/InferenceRuleAndOrProofCalculus.php) — формальная семантика AND внутри правила и OR между альтернативными правилами, построение минимальных наборов оснований в ограниченном поиске, контрфактическое удаление базовых фактов. Правильность правил и реальная истинность не доказываются. 40 сценариев EXP-118 (1895–1934), NOT_STARTED; L1, tests/CI not run.

- **AL-186.54 — TruthMaintenanceSystem:** [спецификация](docs/human-thought-algorithms/186_54_TRUTH_MAINTENANCE_SYSTEM.md), [PHP-компонент](AGI_php/src/TruthMaintenanceSystem.php) — пересчёт статусов знаний на основе наименьшей неподвижной точки положительных правил; SUPPORTED/UNSUPPORTED/CONFLICTED/UNKNOWN; события переходов между ревизиями и выявление противоречий без автоматического разрешения. 40 сценариев EXP-118 (1935–1974), NOT_STARTED; L1, tests/CI not run.

- **AL-186.55 — IncrementalKnowledgeRecalculation:** [спецификация](docs/human-thought-algorithms/186_55_INCREMENTAL_KNOWLEDGE_DEPENDENCY_RECALCULATION.md), [PHP-компонент](AGI_php/src/IncrementalKnowledgeRecalculation.php) — обратный индекс зависимостей, вычисление области влияния, выборочный пересчёт затронутых знаний, повторное использование независимых статусов, полный fallback при изменении модели и опциональная дифференциальная сверка с AL-186.54. 40 сценариев EXP-118 (1975–2014), NOT_STARTED; L1, tests/CI not run.

- **AL-186.56 — PersistentKnowledgeDependencyIndex:** [спецификация](docs/human-thought-algorithms/186_56_PERSISTENT_DEPENDENCY_INDEX_FINGERPRINTING.md), [PHP-компонент](AGI_php/src/PersistentKnowledgeDependencyIndex.php) — канонический индекс прямых/обратных зависимостей, SHA-256 fingerprint модели и индекса, проверка и безопасное восстановление снимков, diff перестроенного индекса; предложен SQL-контракт хранения без применения миграции. 40 сценариев EXP-118 (2015–2054), NOT_STARTED; L1, tests/SQL/CI not run.

- **AL-186.57 — TransactionalKnowledgeSnapshotRepository:** [спецификация](docs/human-thought-algorithms/186_57_TRANSACTIONAL_KNOWLEDGE_SNAPSHOT_REPOSITORY.md), [PDO/MySQL-компонент](AGI_php/src/TransactionalKnowledgeSnapshotRepository.php), [предложенная миграция](AGI_php/migrations/057_transactional_knowledge_snapshot_repository.mysql.sql) — атомарная запись TMS snapshot/model/index/edges/events/head, блокировка головы и проверка parent revision, operation journal STARTED/COMMITTED/FAILED, идемпотентность, SHA-256 снимка и индекса, проверяемое восстановление ревизий и диагностика незавершённых операций. Миграция не применялась. 40 сценариев EXP-118 (2055–2094), NOT_STARTED; L1, tests/SQL/CI not run.

- **AL-186.58 — CrashRecoveryCommitReconciliationEngine:** [спецификация](docs/human-thought-algorithms/186_58_CRASH_RECOVERY_COMMIT_RECONCILIATION.md), [PHP-компонент](AGI_php/src/CrashRecoveryCommitReconciliationEngine.php), [предложенная миграция](AGI_php/migrations/058_crash_recovery_reconciliation.mysql.sql) — сверка незавершённых операций со снимками, индексами, рёбрами, событиями и текущей головой; безопасные состояния ABANDONED / RECOVERED_COMMITTED / RECOVERY_REQUIRED; блокировки строк и атомарный журнал восстановления. Старые операции с неизвестным родителем не восстанавливаются автоматически. 40 сценариев EXP-118 (2095–2134), NOT_STARTED; L1, tests/SQL/CI not run.

- **AL-186.59 — IndependentKnowledgeSnapshotVerifier:** [спецификация](docs/human-thought-algorithms/186_59_INDEPENDENT_KNOWLEDGE_SNAPSHOT_VERIFIER.md), [PHP-компонент](AGI_php/src/IndependentKnowledgeSnapshotVerifier.php) — независимая read-only реконструкция forward/reverse dependency index без вызова AL-186.56, сверка snapshot/model/index/SQL edges/events/operation journal/recovery journal/lineage/head, раздельные STORAGE/STRUCTURAL/LOGICAL findings и переносимый отчёт с SHA-256 fingerprint. Требует SQL-пользователя SELECT-only; не доказывает авторство отчёта и не защищает от администратора, переписывающего все данные. 40 сценариев EXP-118 (2135–2174), NOT_STARTED; L1, tests/SQL/CI not run.

- **AL-186.60 — PortableKnowledgeVerificationPackage:** [спецификация](docs/human-thought-algorithms/186_60_PORTABLE_KNOWLEDGE_VERIFICATION_PACKAGE.md), [offline package verifier/builder](AGI_php/src/PortableKnowledgeVerificationPackage.php), [read-only MySQL exporter](AGI_php/src/PortableKnowledgeVerificationPackageExporter.php) — переносимый JSON-пакет raw snapshot/model/index payloads, edges, events, operation/recovery journals, lineage metadata и model head; manifest/package SHA-256, независимое offline восстановление индекса и сверка артефактов. Exporter читает данные в REPEATABLE READ, READ ONLY транзакции. Исторические payloads не включены, hashes не аутентифицируют производителя; import/restore не реализованы. 40 сценариев EXP-118 (2175–2214), NOT_STARTED; L1, tests/SQL/CI not run.

- **AL-186.61 — FullHistoryPortableKnowledgeArchive:** [спецификация](docs/human-thought-algorithms/186_61_FULL_HISTORY_PORTABLE_KNOWLEDGE_ARCHIVE.md), [архив и offline verifier](AGI_php/src/FullHistoryPortableKnowledgeArchive.php), [read-only MySQL exporter](AGI_php/src/FullHistoryPortableKnowledgeArchiveExporter.php) — полный AL-186.60 package для каждой ревизии одной модели; сверка полного lineage, snapshot ID/fingerprint, parent continuity, model head, per-revision verification, archive manifest и hash-chain. Экспорт всех ревизий в одной REPEATABLE READ, READ ONLY транзакции. Линейная история; DAG/branching, restore/import, подписи и внешняя аутентификация не реализованы. 40 сценариев EXP-118 (2215–2254), NOT_STARTED; L1, tests/SQL/CI not run.

- **AL-186.62 — DagAwareKnowledgeHistoryEngine:** [спецификация](docs/human-thought-algorithms/186_62_DAG_AWARE_KNOWLEDGE_HISTORY_ENGINE.md), [DAG engine](AGI_php/src/DagAwareKnowledgeHistoryEngine.php), [migration proposal 059](AGI_php/migrations/059_dag_aware_knowledge_history.mysql.sql) — immutable history nodes, branch pointers, deterministic topological ordering, common-ancestor selection, entity-level merge planning, explicit conflict resolutions, immutable merge-node candidates and compare-and-swap fast-forward branch movement. Чистый in-memory engine; SQL migration не выполнялась. 40 сценариев EXP-118 (2255–2294), NOT_STARTED; L1, tests/SQL/CI not run.

- **AL-186.63 — TransactionalDagKnowledgeRepository:** [спецификация](docs/human-thought-algorithms/186_63_TRANSACTIONAL_DAG_KNOWLEDGE_REPOSITORY.md), [transactional repository](AGI_php/src/TransactionalDagKnowledgeRepository.php), [migration proposal 060](AGI_php/migrations/060_transactional_dag_knowledge_repository.mysql.sql) — atomic DAG node/parent/change persistence, one canonical model root, transactional branch creation, branch compare-and-swap by expected head and pointer version, durable operation journal, branch event history, idempotent commits, complete metadata round trips, graph reconstruction and read-only recovery inspection. Merge stores both parents but advances only target branch. AL-186.66 adds a canonical model-root row lock before branch locks for commitNode/createBranch serialization. Migration not executed. 40 scenarios EXP-118 (2295–2334), NOT_STARTED; L1, tests/SQL/CI not run.

- **AL-186.64 — DagCrashRecoveryReconciliationEngine:** [спецификация](docs/human-thought-algorithms/186_64_DAG_CRASH_RECOVERY_RECONCILIATION_ENGINE.md), [read-only reconciliation engine](AGI_php/src/DagCrashRecoveryReconciliationEngine.php) — reconciles durable operation journal, DAG node/parent/change evidence, branch event, current branch pointer, and canonical model-root lineage in one REPEATABLE READ / READ ONLY snapshot. Recognizes historical events after later fast-forward commits; emits conservative classifications and human-review proposals only. No automatic retry, state transition, repair or branch movement. 40 EXP-118 scenarios (2335–2374), NOT_STARTED; L1, tests/SQL/CI not run.

- **AL-186.65 — DagRecoveryDecisionLedger:** [спецификация](docs/human-thought-algorithms/186_65_DAG_RECOVERY_DECISION_LEDGER.md), [append-only decision ledger](AGI_php/src/DagRecoveryDecisionLedger.php), [migration proposal 061](AGI_php/migrations/061_dag_recovery_decision_ledger.mysql.sql) — durable evidence-fingerprinted recovery proposals, three role-separated attestations (INVESTIGATOR / INDEPENDENT_VERIFIER / APPROVER), REJECT veto, fresh evidence reinspection and append-only evaluation events. Attestation and evaluation writes lock the decision row; evaluation is rejected after APPLIED, serializing the decision event stream against AL-186.66 application. READY_FOR_GUARDED_EXECUTION is advisory only; no operation status or DAG mutation is implemented. Requires trusted identity middleware and append-only DB grants. 40 EXP-118 scenarios (2375–2414), NOT_STARTED; L1, tests/SQL/auth integration/CI not run.

- **AL-186.66 — GuardedDagRecoveryExecutor:** [спецификация](docs/human-thought-algorithms/186_66_GUARDED_DAG_RECOVERY_EXECUTOR.md), [guarded executor](AGI_php/src/GuardedDagRecoveryExecutor.php), [migration proposal 062](AGI_php/migrations/062_guarded_dag_recovery_application.mysql.sql) — транзакционное применение только двух evidence-bound переходов STARTED→FAILED (доказано отсутствие graph effects) и STARTED→COMMITTED (атомарный graph effect уже существует). Повторная проверка AL-186.64 выполняется внутри транзакции под model-wide mutex и блокировками; AL-186.63 commitNode/createBranch сериализуются тем же model-root lock; три роли, уникальность каждой SUPPORT-роли и READY event перепроверяются; receipt, APPLIED event и status update атомарны; после APPLIED новые attestations блокируются; идемпотентный replay. DAG nodes/edges/events/branch pointers не изменяются. 42 EXP-118 сценария (2415–2456), NOT_STARTED; L1, tests/SQL/concurrency/auth/CI not run.

- **AL-186.67 — IndependentRecoveryApplicationVerifier:** [спецификация](docs/human-thought-algorithms/186_67_INDEPENDENT_RECOVERY_APPLICATION_VERIFIER.md), [independent verifier](AGI_php/src/IndependentRecoveryApplicationVerifier.php) — независимая read-only проверка recovery application receipt без вызова AL-186.66: повторный SHA-256 proposal evidence и application fingerprint, сверка трёх role attestations, decision event ledger и APPLIED payload, сопоставление operation status, независимая реконструкция DAG из SQL node/edge/change/branch таблиц, canonical root и branch event timeline. Выдаёт переносимый canonical JSON report и report fingerprint. Миграция не требуется; никаких записей/исправлений/перемещений указателей. 42 EXP-118 сценария (2457–2498), NOT_STARTED; L1, PHP/MySQL/privilege/mutation/concurrency/manual tests and CI not run. Исторический proposal не является полным MVCC snapshot или внешним trust anchor.
