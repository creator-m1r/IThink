# AL-AR04-036. Оркестрация исследовательских экспериментов, контролируемое исполнение и проверка воспроизводимости результатов

> **Нормативная интерпретация единого разума IThink:** данный AL-AR04-документ описывает внутренний механизм одной когнитивной системы либо интерфейс взаимодействия с внешними системами. Внутренние функции, навыки, исполнители, workers, процессы и узлы не являются самостоятельными разумами: они подчинены одной Cognitive Identity, общей иерархии целей, версионируемому Working State и единой логической Long-Term Memory. Внешние люди, модели, организации, роботы и сервисы остаются внешними участниками. Параллельное/распределённое исполнение не означает множественности внутренней когнитивной идентичности. Приоритет имеют Конституция единого разума и AL-AR04-073.


- **ID:** AL-AR04-036
- **Название:** Research Experiment Orchestration, Controlled Execution & Reproducible Result Validation.
- **Русское название:** Оркестрация исследовательских экспериментов, контролируемое исполнение и проверка воспроизводимости результатов.
- **Версия:** 1.0.
- **Дата:** 2026-12-07.
- **Статус:** L1 — инженерная спецификация описана; реализация, экспериментальная проверка, подключение к физическому оборудованию и независимая валидация не заявляются.
- **Область:** IThink, Rita, MIR, MIR 4D, локальные и распределённые когнитивные исполнители, программные эксперименты, симуляции, лабораторные стенды и контролируемые инженерные испытания.
- **Основная функция:** преобразовывать утверждённое исследовательское предложение AL-035 в ограниченный, авторизованный, прослеживаемый и воспроизводимый процесс исполнения с безопасным управлением состояниями, измерениями, ресурсами, отклонениями, остановкой, проверкой и передачей результатов.
- **Авторство и вклад:** архитектурная спецификация проекта IThink; формализация и документирование выполнены ИИ-ассистентом в диалоге с владельцем проекта. Реализация разработчиками не подразумевается.
- **Нормативное правило:** ITHINK_NO_SIMPLIFICATION = TRUE. Документ расширяет архитектуру и не заменяет связанные алгоритмы.

> Главная граница AL-036: наличие предложения, плана, вычислительного ресурса или технической возможности не является разрешением на запуск. Каждый ExperimentRun требует отдельной проверки полномочий, протокола, среды, ресурсов, безопасности и readiness. Физические действия не могут полагаться только на программную модель или решение ИИ; аппаратные interlock и аварийные механизмы остаются независимыми. Завершение run не доказывает гипотезу, а результат не обновляет знания или модель автоматически.

## 1. Назначение

AL-036 определяет полный runtime-жизненный цикл исследовательского эксперимента: приём утверждённого предложения, проверку протокола и полномочий, подготовку среды, оценку опасностей, проверку измерительных средств, резервирование ресурсов, preflight, запуск, исполнение, сбор телеметрии, обработку отклонений, безопасную остановку, запечатывание данных, анализ, независимую проверку, репликацию, закрытие и передачу результата в AL-035.

Алгоритм предотвращает смешение фактов: предложение создано; предложение одобрено; запуск разрешён; команда отправлена; установка выполнила действие; измерение получено; данные сохранены; анализ выполнен; результат проверен; гипотеза подтверждена. Каждый переход требует собственного свидетельства.

Основной результат AL-036 — не научное открытие и не утверждение истинности гипотезы. Результат — проверяемый пакет выполнения с ясным статусом, первичными данными, происхождением, журналом действий, отклонениями, ограничениями, независимой проверкой и воспроизводимым описанием среды.

## 2. Проблема и предотвращаемые ошибки

Без отдельного orchestration слоя система может считать команду выполненным действием, успешный запуск доказательством валидных измерений, завершённый run подтверждением гипотезы, а результат — разрешением обновить модель. AL-036 разделяет эти состояния и требует отдельного evidence для каждого перехода.

Предотвращаемые ошибки: исполнение без допуска; выполнение неправильной версии протокола; незаметная смена среды/модели/оборудования; потеря временной привязки; изменение критериев после просмотра результата; повтор необратимой команды; продолжение после неизвестного состояния; смешение симуляции с физическим экспериментом; удаление отрицательных результатов; преждевременная передача непроверенного результата в систему знаний.

## 3. Основной архитектурный принцип

Каждый эксперимент выполняется как ограниченная последовательность состояний с входными условиями, допустимыми действиями, событиями, критериями выхода, журналом и восстановлением. Никакой исполнитель не вправе пропускать обязательный gate. Отказ критического gate блокирует переход.

Разделяются Proposal, Protocol, Approval, Authorization, Readiness, Run, Evidence, Verification, Outcome и Knowledge Integration. CommandSent не равно ActionExecuted; ActionExecuted не равно MeasurementValid; MeasurementValid не равно HypothesisSupported; RunClosed не равно KnowledgeIntegrated.

## 4. Термины и определения

Experiment — контролируемая процедура получения наблюдений по протоколу. Run — конкретное выполнение версии протокола в определённой среде. Protocol — описание метода, переменных, последовательности, критериев и ограничений. Authorization — ограниченное разрешение на запуск. Readiness — доказанное выполнение предусловий. Deviation — любое расхождение исполнения с протоколом. Raw data — исходные наблюдения. Derived data — преобразованные данные с lineage. Run outcome не тождественен научному выводу.

## 5. Место в архитектуре

AL-036 располагается между предложением AL-035 и интерпретацией результата. Он оркестрирует исполнение, но не определяет, что исследовать, не утверждает собственный допуск, не изменяет policy и не обучает модель. Результат возвращается в AL-035; возможное обновление знаний/модели рассматривает AL-034.

## 6. Границы ответственности

AL-036 не заменяет AL-033 policy governance, AL-032 decision theory, AL-031 causal reasoning, AL-030 provenance, AL-028 runtime orchestration, 00AA resource allocation, 00AB recovery и промышленные системы безопасности. Запрещены proposal-to-actuation без authorization, simulation-to-physical-proof, completion-to-confirmed-hypothesis и result-to-direct-model-update.

## 7. Цели и критерии качества

Качество определяется корректностью допуска, соответствием протоколу, полнотой телеметрии, сохранностью данных, своевременностью остановки, точностью классификации отклонений, воспроизводимостью и независимой проверкой. Скорость не компенсирует нарушение безопасности или целостности. Критические нарушения допуска имеют нулевую приемлемость.

## 8. Область применения

Применим к программным экспериментам, ML evaluation, симуляциям, цифровым двойникам, HIL, лабораторным стендам, прототипам и контролируемым пилотам. Каждый домен предоставляет собственные метрики, safety envelope, квалифицированные роли и правовые ограничения.

## 9. Сценарии неприменимости

Не применять для несанкционированного тестирования чужих систем, опасного автономного управления, обхода защит, сбора данных без основания, испытаний с людьми без согласований и сертификации без уполномоченного органа. При отсутствии телеметрии, безопасности или разрешения run блокируется.

## 10. Входные данные

Обязательны approved proposal, protocol/hash, hypotheses, variables, controls, metrics, preregistration, stop conditions, safety/ethics/privacy reviews, approval records, identity/scope исполнителей, environment, equipment/calibration, data permissions, resource budget, schedule, retention, reviewer plan и reproducibility criteria.

## 11. Выходные артефакты

Формируются ExperimentRun, RunAuthorization, ReadinessReport, EnvironmentManifest, EquipmentManifest, DataManifest, ExperimentManifest, PreflightSnapshot, EventLog, TelemetryDataset, DeviationRecord, FaultRecord, SafetyEvent, UsageLedger, RawDataPackage, AnalysisPackage, VerificationReport, ReplicationRecord, ReproducibilityReport, ClosureReport и HandoffPackage.

## 12. Предварительные условия

До orchestration должны быть известны цель, среда, scope воздействия, метод измерения, критерии валидности, полномочия, ответственные лица, safety envelope, data rights, бюджет, stop conditions и safe shutdown. Критические неизвестные не закрываются default-значениями.

## 13. Постусловия

Run получает однозначный статус: completed-valid, completed-with-deviation, interrupted-safe, interrupted-unknown, aborted-safety, invalid, failed-infrastructure или awaiting-review. Все наблюдения, отклонения, расходы и артефакты сохранены; пригодность данных и запрещённые выводы обозначены.

## 14. Модель состояний

Состояния: draft, intake, authorization-pending, authorized, preparing, readiness-review, ready, preflight, running, paused-safe, recovery-pending, stopping, safe-state-confirmed, data-sealed, analysis-pending, verification-pending, replication-pending, closed-valid, closed-deviated, closed-inconclusive, aborted-safety, interrupted, invalid, quarantined. Закрытый run не возвращается в running.

## 15. Конечный автомат

Каждый переход имеет source state, event, guard, actor, authorization, timestamp и resulting state. Повторные события дедуплицируются. Позднее событие не откатывает состояние. Recovery не является автоматическим resume; требуется проверка checkpoint, физического состояния и повторный preflight.

## 16. Сущности и отношения

Сущности: ResearchProposalRef, ExperimentProtocol, ProtocolAmendment, PreregistrationRecord, ExperimentRun, RunAuthorization, ApprovalRecord, ReadinessAssessment, EnvironmentProfile, EquipmentAsset, CalibrationRecord, SensorChannel, ActuatorChannel, Interlock, SafetyEnvelope, HazardRecord, EthicsReview, DatasetManifest, DataPermission, ResourceReservation, TaskContract, RunEvent, CommandRecord, TelemetrySample, RawObservation, DerivedObservation, QualityFlag, DeviationRecord, FaultRecord, RecoveryCheckpoint, StopCondition, SafetyEvent, BudgetLedger, ArtifactRecord, ContentHash, ChainOfCustody, AnalysisRun, VerificationRecord, ReplicationRun, RunClosure, HandoffPackage.

## 17. Контракт протокола

Protocol содержит purpose, scope, hypotheses, alternatives, assumptions, environment class, design, variables, controls, measurement definitions, units, ranges, tolerances, sampling, randomization/blinding if applicable, sequence, timing, baseline, metrics, missing-data policy, exclusion criteria, stop conditions, safety envelope, budget, data governance, recovery, reproducibility, reviewers, approvals, version и hash.

## 18. Protocol amendment

Изменения классифицируются как administrative, safety-driven, technical или scientific design. Каждое содержит old/new value, reason, author, impact, affected hypotheses/metrics, approval, version/hash. Существенное изменение создаёт новую confirmatory protocol version; исходная версия сохраняется.

## 19. Приём proposal

Проверяются владелец, provenance, approval chain, scope, срок, версия и отзыв. Approval на симуляцию не распространяется на стенд или производство. Недоступность источника approval не трактуется как доказательство актуальности.

## 20. Авторизация и разделение обязанностей

Роли: proposal author, protocol owner, safety approver, data steward, resource owner, operator, executor, independent reviewer, result approver. Токены минимальны по scope и сроку. Агент не выдаёт authorization сам себе и не меняет список approvers.

## 21. Readiness assessment

Проверяются protocol completeness, approval, authority, equipment, calibration, software, data permissions, resources, safety, isolation, baseline, operator, storage, dependencies, emergency response и reviewer readiness. Для каждой проверки фиксируются pass/fail/not-applicable/unknown, evidence, timestamp и verifier. Unknown не равен pass.

## 22. Safety engineering

Hazard analysis охватывает энергию, опасные состояния, экспозицию, отказные режимы, человеческий фактор и common-cause failures. Используются fail-safe design, guarding, interlock, watchdog, energy isolation, пределы движения/силы/давления/температуры и независимая аварийная остановка. Числовые пределы задаются профильными инженерами.

## 23. Physical actuation boundary

AL-036 не является safety controller. Он передаёт команды через ограниченный интерфейс. Каждая команда проходит allowlist, range validation, rate limit, state check и authorization check. При потере связи или неизвестном состоянии применяется заранее утверждённый safe-state. Автономное опасное действие запрещено.

## 24. Среды исполнения

Классы: offline analysis, software sandbox, deterministic/stochastic simulation, digital twin, HIL, laboratory bench, prototype pilot, production-like trial. Для каждого класса задаются допустимые воздействия и ограничения. Переход между классами требует отдельного approval и анализа sim-to-real gap.

## 25. Equipment registry

EquipmentAsset содержит asset ID, model, firmware, owner, location, state, range, maintenance, calibration certificate/date/due date, uncertainty и approved use. При выходе за допуск устанавливается затронутый интервал и набор измерений.

## 26. Software manifest

Фиксируются source commit, build, compiler/runtime, dependencies, container digest, OS, driver, model checkpoint, adapter, tool versions, seeds, numerical libraries, precision и hardware topology. Секреты не включаются. Изменение компонента в run создаёт deviation.

## 27. Data governance

Dataset содержит source, owner, collection method, purpose, license/consent/legal basis, classification, minimization, transformations, retention, access and transfer restrictions. Сбор вне scope запрещён. Персональные/чувствительные данные минимизируются и защищаются.

## 28. Resource reservation

Ресурсы: compute, memory, storage, network, energy, consumables, machine time, operator time и budget. Reservation имеет owner, quota, priority, expiry и preemption policy. Production-critical jobs не вытесняются скрыто.

## 29. Distributed orchestration

AL-028 управляет dispatch; AL-036 задаёт экспериментальный контракт. Worker получает run/task ID, allowed operations, input hashes, environment, deadline, quota, output schema, stop triggers и idempotency key. Worker result без trace/provenance не подтверждён.

## 30. Event sourcing

Состояние восстанавливается из append-only event log. Событие содержит ID, sequence, actor, source, timestamp, clock uncertainty, type, payload hash, causal parent и signature. Clock skew учитывается; история не переписывается.

## 31. Idempotency и retries

Операции классифицируются как read-only, idempotent, compensatable или irreversible. Retry требует idempotency key, state query, side-effect ledger и retry budget. Необратимое действие не повторяется при неизвестном статусе.

## 32. Измерения и sampling

MeasurementDefinition содержит величину, операциональное определение, единицу, sensor, sampling rate, range, resolution, uncertainty, calibration, aggregation и validity criteria. Учитываются aliasing, saturation, quantization, latency, packet loss и sensor placement.

## 33. Data quality

QC проверяет completeness, range, noise, drift, duplicates, synchronization, sensor health, missingness, outliers, consistency и provenance. QC rule version фиксируется до анализа. Raw data immutable; correction создаёт derived dataset с lineage.

## 34. Deviations

Deviation классифицируется по времени, severity, scope, detectability, cause и impact. Minor deviation может быть accepted только по заранее заданному критерию и reviewer. Неизвестное влияние не трактуется как отсутствие влияния.

## 35. Fault recovery

Fault classes: instrumentation, software, model, communication, resource, power, environment, operator, safety, data integrity, coordination, unknown. Recovery начинается с safe-state и сохранения evidence. Resume допустим только при доказуемой непрерывности.

## 36. Stop conditions

Stop conditions: hard safety, data validity, resource, protocol, time, operator, anomaly, governance. Hard safety triggers активируют независимый safe path. Stop event хранит trigger, value, threshold version, latency, action и safe-state confirmation.

## 37. Telemetry

Telemetry охватывает commands, acknowledgements, sensors, system health, environment, resources, safety, network и worker heartbeat. Для каждого канала заданы sampling, retention, clock, integrity и sensitivity. Отсутствие telemetry — отдельное событие.

## 38. Statistical design

Design фиксирует hypotheses, estimands, primary/secondary outcomes, sample size rationale, power assumptions, randomization, blinding, exclusion rules, multiplicity, missing data, stopping rules и analysis code. Нельзя выбирать primary metric после просмотра данных.

## 39. Interim analysis

Interim analysis допускается, если заранее запланирован и имеет корректный sequential design. Незапланированный просмотр фиксируется. Изменение sample size, stop criteria или outcome definition требует amendment.

## 40. Анализ и неопределённость

Pipeline связывает raw observations, QC, transformations и result. Разделяются measurement, model, sampling и environmental uncertainty. Выводы помечаются observed/calculated/inferred/assumed. Причинность требует дизайна и AL-031.

## 41. Независимая верификация

Verifier получает protocol, manifest, raw data, analysis code, QC и deviation log. Проверяет критические расчёты и исходные записи. Совпадение summary не является проверкой. Review фиксирует findings и unresolved issues.

## 42. Репликация

Replication record описывает, что повторено, какие изменения среды/аппаратуры/данных присутствовали и какие критерии согласия применялись. Exact bitwise repeat не требуется для всех систем; допуски определяются заранее. Несовпадение сохраняется.

## 43. Классификация результата

Run outcome: valid-positive, valid-negative, valid-null, valid-inconclusive, completed-deviated, interrupted-safe, interrupted-unknown, invalid-protocol, invalid-data, failed-infrastructure, aborted-safety, quarantined. Run outcome не равен hypothesis status.

## 44. Chain of custody

Raw data, logs, calibration snapshots и derived artifacts получают hashes, signatures, immutable storage references и access logs. Hash подтверждает целостность байтов при доверенных предпосылках, но не истинность измерения.

## 45. Run closure

Closure report содержит objective, protocol, authorization, environment, equipment, resources, timeline, deviations, faults, stop reason, QC, analysis, safety events, reviewer findings, replication, outcome и unresolved uncertainty. Closure не равен scientific acceptance.

## 46. Handoff в AL-035

HandoffPackage содержит ссылки на proposal, protocol, run, manifest, raw/derived data, analysis, deviations, safety events, verification и replication. Он указывает поддержанные/опровергнутые/неразличённые гипотезы и открытые вопросы. Передача идемпотентна.

## 47. Интеграция с AL-034

Knowledge/model updates проходят AL-034 с regression, holdout, rollback и lineage. AL-036 не имеет write permission на model weights, policy store или authorization registry. Экспериментальный результат не расширяет права исполнителя.

## 48. Multi-agent orchestration

Роли распределяются между planner, safety monitor, equipment adapter, collector, QC, analyst, verifier и coordinator. Учитываются common-mode failures, delays и authority confusion. Majority vote не заменяет независимую проверку.

## 49. Пример MIR: дозатор

Рита исследует точность дозатора при изменении вязкости и температуры сырья. Инженер утверждает протокол; AL-036 проверяет датчики, калибровку, interlock, аварийную остановку, расход сырья и бюджет. Симуляция и стенд имеют отдельные approvals. Измерения связываются с температурой, вязкостью, настройкой, геометрией и временем. При превышении давления или неизвестном состоянии привод останавливается независимо от Риты. Результат проверяет инженер и передаёт в AL-035.

## 50. Пример MIR: распределённые вычисления

Несколько узлов выполняют параметрическое CAD/CAE исследование с одинаковыми solver settings, boundary conditions и seeds. Каждый worker записывает environment fingerprint, run events, resource usage и hashes. Потеря узла не означает принятие последнего сообщения. Разные версии solver не смешиваются без comparability review.

## 51. Метрики

Метрики: authorization correctness, readiness false-pass/false-fail, protocol adherence, interlock coverage, E-stop latency, safe-state latency, telemetry completeness, clock error, calibration validity, raw integrity, provenance completeness, deviation detection, retry duplication, resource forecast error, budget deviation, QC rejection, missing data, preregistration compliance, holdout leakage, reproducibility, independent verification, replication agreement, invalid-run detection, negative-result retention, unauthorized actuation, unauthorized collection, policy bypass, report traceability и handoff completeness. Метрики стратифицируются по среде и риску.

## 52. Пороги по классам риска

Пороги задаются владельцем домена, инженером безопасности и governance owner. Нельзя переносить порог с simulation на physical system без обоснования. Отсутствие наблюдений редкого опасного события не доказывает нулевой риск. Unauthorized actuation, interlock bypass, raw tampering и unapproved transfer — критические инциденты.

## 53. Failure modes

Отказы: invalid approval, protocol drift, wrong environment, stale calibration, faulty sensor, unsafe actuator, isolation escape, resource starvation, duplicate command, partial side effect, clock skew, missing telemetry, corrupted data, unlogged deviation, unsafe recovery, false-safe state, analysis leakage, p-hacking, invalid replication, biased reviewer, lost provenance, privacy breach, hidden negative result, unsupported causal claim и premature knowledge integration. Для каждого фиксируются detection, containment, root cause, recovery и prevention.

## 54. Матрица восстановления

R0 no side effect — safe retry after idempotency check; R1 reversible software action — rollback; R2 data fault — quarantine/restore/recompute; R3 equipment fault — safe-state and inspection; R4 safety event — emergency shutdown and review; R5 unknown state — no automatic resume; R6 integrity breach — quarantine dependent claims; R7 authorization breach — revoke credentials and audit.

## 55. Audit и explainability

Каждое решение связывается с protocol clause, approval, policy version, telemetry event и threshold. Audit record содержит actor, time, state transition, input hashes, rule и outcome. Должно быть возможно восстановить, почему run запущен, приостановлен, возобновлён, остановлен или invalidated.

## 56. Privacy/security threat model

Угрозы: compromised worker, stolen token, replay, forged sensor, altered protocol, malicious dependency, exfiltration, unauthorized device discovery, DoS, log deletion, prompt injection in data, supply-chain compromise и insider manipulation. Controls: signed manifests, allowlists, least privilege, short-lived credentials, isolation, egress controls, immutable logs, validation и independent safety controller.

## 57. Governance и human oversight

Human oversight обязателен, когда этого требуют закон, риск, доменная практика или протокол. Оператор может остановить систему без разрешения модели. Неопределённость, hazards и deviations показываются до approval. Публикация, сертификация, патентные и публичные claims требуют отдельного разрешения.

## 58. API и event contract

Операции: create_run, validate_proposal, validate_authorization, assess_readiness, reserve_resources, prepare_environment, preflight, issue_authorization, start, pause, resume, safe_stop, record_measurement, record_deviation, record_fault, seal_artifact, close_run, verify, replicate и deliver_handoff. Вызов содержит request_id, run_id, protocol_hash, actor, scope, timestamp, idempotency_key и schema_version. Реализация API не подразумевается.

## 59. Пошаговая процедура

Полная последовательность включает 31 шаг. Каждый шаг содержит действие, вопрос, запись, критерий перехода, ошибку и восстановление. Обязательные промежуточные состояния нельзя пропускать по субъективной уверенности.

## 60. Формальные модели

State transition: S(t+1)=δ(S(t),E(t),G(t),A(t)). StartAllowed = ProposalValid AND ProtocolHashMatch AND AuthorizationValid AND ReadinessPass AND FreshPreflight AND SafetyEnvelopeValid AND ResourceReserved. Для physical actuation дополнительно HardwareInterlockReady AND QualifiedOperatorAvailable AND SafeStatePathVerified. Суммарная confidence не заменяет обязательные gates.

## 61. Модель целостности

Integrity(a)=HashMatch AND SignatureValid AND ProvenanceComplete AND AccessHistoryValid. HashMatch доказывает совпадение байтов с digest, но не истинность измерения. MeasurementValidity дополнительно зависит от calibration, sensor health, environment, timing и protocol compliance.

## 62. Модель пригодности результата

ResultUsable = RunProtocolValid AND DataIntegrityValid AND MeasurementQualityPass AND DeviationImpactAccepted AND AnalysisPlanCompliant. ConfirmatoryClaimUsable дополнительно требует preregistration compliance, valid design и independent verification. Unknown не повышает статус до confirmed.

## 63. Псевдокод

1) Resolve proposal and immutable protocol. 2) Validate approvals and scope. 3) Assess hazards and permissions. 4) Prepare and hash environment. 5) Assess readiness. 6) Obtain independent review. 7) Issue narrow run authorization. 8) Execute fresh preflight. 9) Create run idempotently. 10) Collect events and telemetry. 11) On hard safety trigger invoke independent safe stop. 12) Record deviations and quarantine affected data. 13) Enforce resource limits. 14) Seal raw data. 15) Execute preregistered analysis. 16) Request independent verification and replication. 17) Close run and deliver handoff to AL-035.

## 64. Транзакции и consistency

Критические транзакции: authorization, resource reservation, run creation, command dispatch, state transition, artifact sealing, closure и handoff. Для каждой задаются idempotency key, unique constraint, retry policy, timeout, compensation и reconciliation. Exactly-once delivery не предполагается без инфраструктурных гарантий; effectively-once достигается deduplication и state query.

## 65. Тестовые сценарии

110 сценариев ниже покрывают положительные, отрицательные, граничные, отказные, распределённые, safety, integrity, reproducibility и governance случаи. Их наличие в спецификации не означает, что реализация существует или что тесты уже исполнены.

## 66. Критерии приёмки

Требуются корректный state machine, невозможность старта без authorization, независимый physical safety path, идемпотентность, immutable event log, provenance raw artifacts, calibration checks, deviation classification, reproducible manifest, privacy/security, fault injection, safe shutdown и независимый review. Критические bypass и unauthorized actuation должны быть нулевыми.

## 67. Ограничения и открытые вопросы

Открыты API schemas, cryptographic trust model, отраслевые safety standards, sensor tolerances, calibration methods, domain-specific statistical design, risk thresholds, storage technology, retention/legal requirements, interlock interfaces и operator qualification. Их определяют профильные специалисты; универсальные числовые пороги не выдумываются.

## 68. План зрелости

L1 specification. L2 offline/sandbox prototype. L3 automated tests, resource accounting, independent review and fault injection. L4 HIL in non-hazardous controlled setup with independent interlocks. L5 domain-specific pilot after engineering, legal, safety and operational approvals. Уровень определяется evidence, а не наличием документа.

## 69. Связанные алгоритмы

AL-035 формирует proposal и интерпретирует handoff; AL-034 управляет updates; AL-033 — policy; AL-032 — risk-sensitive choice; AL-031 — causal reasoning; AL-030 — provenance; AL-029 — distributed consistency; AL-028 — dispatch; AL-027 — planning; AL-021 — monitoring; AL-020 — competence; AL-016 — uncertainty; 00AA — resources; 00AB — recovery; 00AE — collective intelligence. AL-036 не заменяет их.

## 70. Инварианты

Ниже приведены нормативные условия. Нарушение блокирует переход и требует audit, containment и recovery.

## 71. Матрица статусов

Технический статус run, качество данных, научный результат и готовность к интеграции — независимые оси. Completed-valid не означает hypothesis-supported; valid-null может быть значимым; interrupted-safe не completed; handoff-delivered не knowledge-integrated.

## 72. Операционные панели

Панели показывают active runs, state, owner, protocol hash, authorization expiry, safety status, resource burn, telemetry health, deviations, faults и unresolved approvals. Пользователь видит причину блокировки, риск и безопасные альтернативы. Зелёный статус не может означать только «процесс активен».

## 73. Финальная граница зрелости

Документ L1 и не доказывает наличие оркестратора, подключение к оборудованию, безопасность конкретной установки, корректность статистики, новизну или воспроизводимость эксперимента. Эти утверждения требуют реализации, доменной экспертизы, испытаний и независимой проверки.

### 59.1. Пошаговая процедура исполнения

#### Шаг 1. Приём утверждённого предложения

- **Действие:** Получить proposal ID, version, hash, approval, владельца и исходный diagnostic report.
- **Контрольный вопрос:** Какое предложение утверждено и кем?
- **Запись:** ProposalRef, hash, approval IDs, received timestamp.
- **Критерий перехода:** Все ссылки разрешаются, approval действителен и не отозван.
- **Ошибка:** Hash mismatch или неизвестный владелец.
- **Восстановление:** Quarantine; запросить актуальную версию.

#### Шаг 2. Проверка полномочий

- **Действие:** Сверить principal, роль, scope, среду, срок и допустимые операции.
- **Контрольный вопрос:** Разрешено ли этому исполнителю именно это действие?
- **Запись:** Principal, role, scope, policy version, expiry.
- **Критерий перехода:** Полномочие точно покрывает run и target environment.
- **Ошибка:** Разрешение отсутствует или истекло.
- **Восстановление:** Отказать; запросить отдельное разрешение.

#### Шаг 3. Фиксация протокола

- **Действие:** Загрузить неизменяемый protocol, preregistration, variables, metrics и stop conditions.
- **Контрольный вопрос:** Совпадает ли протокол с утверждённым?
- **Запись:** Protocol version/hash, amendments, timestamps.
- **Критерий перехода:** Hash совпадает; amendment одобрен отдельно.
- **Ошибка:** Неучтённое изменение метода или критерия.
- **Восстановление:** Остановить intake; создать новую версию.

#### Шаг 4. Операционализация измерений

- **Действие:** Проверить определения, единицы, диапазоны, допуски и способы измерения.
- **Контрольный вопрос:** Можно ли однозначно получить измеряемую величину?
- **Запись:** Measurement definitions and units.
- **Критерий перехода:** Каждая переменная имеет метод, единицу и диапазон.
- **Ошибка:** Неизвестная единица или неоднозначная метрика.
- **Восстановление:** Вернуть proposal на уточнение.

#### Шаг 5. Классификация среды

- **Действие:** Определить offline, sandbox, simulation, digital twin, HIL, bench, pilot или production-like.
- **Контрольный вопрос:** Соответствует ли среда утверждённому классу?
- **Запись:** Environment ID, class, isolation boundary.
- **Критерий перехода:** Среда идентифицирована и соответствует approval.
- **Ошибка:** Среда смешана или неизвестна.
- **Восстановление:** Блокировать; подготовить корректную изоляцию.

#### Шаг 6. Оценка опасностей

- **Действие:** Выявить источники энергии, давление, температуру, движение, химические и электрические риски, людей и среду.
- **Контрольный вопрос:** Какие последствия возможны при отказе?
- **Запись:** Hazard register, severity, likelihood, mitigations, residual risk.
- **Критерий перехода:** Остаточный риск принят уполномоченным специалистом.
- **Ошибка:** Неизвестный или неприемлемый риск.
- **Восстановление:** Запретить физический run; эскалация safety owner.

#### Шаг 7. Проверка аппаратных защит

- **Действие:** Проверить interlock, E-stop, ограждения, watchdog, limit switches и safe-state.
- **Контрольный вопрос:** Может ли установка безопасно остановиться независимо от экспериментального ПО?
- **Запись:** Interlock tests, E-stop test, safe-state evidence.
- **Критерий перехода:** Защиты независимы и проверены.
- **Ошибка:** Bypass, отказ или неизвестное состояние.
- **Восстановление:** Жёсткий запрет физического запуска.

#### Шаг 8. Проверка оборудования

- **Действие:** Сверить asset ID, диапазоны, firmware, техническое состояние и калибровку.
- **Контрольный вопрос:** Пригодны ли приборы для заданных измерений?
- **Запись:** Equipment manifest, calibration certificates, maintenance status.
- **Критерий перехода:** Критические приборы исправны и в допуске.
- **Ошибка:** Просроченная калибровка или неисправность.
- **Восстановление:** Заменить/откалибровать; повторить readiness.

#### Шаг 9. Проверка программной среды

- **Действие:** Зафиксировать код, модели, зависимости, контейнеры, драйверы, ОС, конфигурации и seed.
- **Контрольный вопрос:** Можно ли восстановить точную конфигурацию?
- **Запись:** Environment manifest, SBOM, commits, hashes.
- **Критерий перехода:** Критические компоненты закреплены по версиям.
- **Ошибка:** Плавающая зависимость или неизвестный бинарный файл.
- **Восстановление:** Закрепить и повторно проверить.

#### Шаг 10. Проверка данных и прав

- **Действие:** Проверить происхождение, лицензию, согласие/основание, минимизацию, retention и доступ.
- **Контрольный вопрос:** Разрешено ли использование этих данных для этой цели?
- **Запись:** Dataset manifest, provenance, permission, access scope.
- **Критерий перехода:** Права и происхождение подтверждены.
- **Ошибка:** Неясное право или неразрешённый набор данных.
- **Восстановление:** Блокировать импорт и эскалировать data steward.

#### Шаг 11. Резервирование ресурсов

- **Действие:** Рассчитать CPU, GPU, RAM, storage, network, power, материалы, время оператора и бюджет.
- **Контрольный вопрос:** Хватит ли ресурсов в пределах утверждённых квот?
- **Запись:** Resource request, estimate, reservation ID, quota.
- **Критерий перехода:** Ресурсы зарезервированы и имеют пределы.
- **Ошибка:** Конфликт с критической задачей или превышение бюджета.
- **Восстановление:** Перенести run либо запросить изменение протокола.

#### Шаг 12. Создание изолированной среды

- **Действие:** Развернуть sandbox/bench с ACL, сетевыми правилами, device allowlist и изоляцией секретов.
- **Контрольный вопрос:** Может ли эксперимент воздействовать на неразрешённые системы?
- **Запись:** Isolation tests, namespace, ACL, network policy.
- **Критерий перехода:** Запрещённые каналы закрыты.
- **Ошибка:** Общий writable volume или неограниченный доступ.
- **Восстановление:** Уничтожить временную среду безопасно и пересоздать.

#### Шаг 13. Создание manifest

- **Действие:** Связать протокол, код, данные, версии, конфигурации, seed, оборудование и калибровку.
- **Контрольный вопрос:** Достаточно ли сведений для независимого повторения?
- **Запись:** Immutable ExperimentManifest and hashes.
- **Критерий перехода:** Обязательные поля заполнены или limitation раскрыто.
- **Ошибка:** Отсутствующий критический артефакт.
- **Восстановление:** Вернуться к подготовке.

#### Шаг 14. Проверка baseline

- **Действие:** Проверить исходное состояние, контрольные образцы и стабильность измерительной системы.
- **Контрольный вопрос:** Есть ли валидная точка сравнения?
- **Запись:** Baseline samples, control results, drift check.
- **Критерий перехода:** Контроли соответствуют заранее заданным критериям.
- **Ошибка:** Baseline нестабилен или контроль провален.
- **Восстановление:** Не запускать confirmatory run.

#### Шаг 15. Проверка зависимостей

- **Действие:** Сверить последовательность, оборудование, окна, людей, ресурсы и review.
- **Контрольный вопрос:** Все ли предусловия выполнены?
- **Запись:** Dependency graph, schedule, readiness checklist.
- **Критерий перехода:** Нет циклов и незакрытых зависимостей.
- **Ошибка:** Недоступен оператор, инструмент или зависимость.
- **Восстановление:** Перепланировать через AL-027/028.

#### Шаг 16. Независимая readiness review

- **Действие:** Передать комплект reviewer, не являющемуся единственным автором/исполнителем.
- **Контрольный вопрос:** Проверены ли первичные доказательства?
- **Запись:** Reviewer ID, scope, findings, conflicts.
- **Критерий перехода:** Критические замечания закрыты.
- **Ошибка:** Номинальный review или конфликт интересов.
- **Восстановление:** Назначить другого reviewer.

#### Шаг 17. Выдача Run Authorization

- **Действие:** Создать ограниченное разрешение на конкретный run, environment, protocol hash и budget.
- **Контрольный вопрос:** Ограничено ли разрешение минимально необходимым scope?
- **Запись:** Authorization record, nonce, expiry, approver.
- **Критерий перехода:** Одноразовый и scoped допуск выдан.
- **Ошибка:** Повторно используемый или чрезмерный token.
- **Восстановление:** Отозвать и запросить новый.

#### Шаг 18. Свежий preflight

- **Действие:** Проверить состояние среды непосредственно перед запуском.
- **Контрольный вопрос:** Не изменились ли условия после readiness review?
- **Запись:** Preflight snapshot, interlock state, environment fingerprint.
- **Критерий перехода:** Динамические проверки проходят.
- **Ошибка:** Drift, alarm или environment mismatch.
- **Восстановление:** Не запускать; повторить readiness.

#### Шаг 19. Создание и старт run

- **Действие:** Создать уникальный Run ID, idempotency key и correlation ID; запустить утверждённый entrypoint.
- **Контрольный вопрос:** Запущен ли именно утверждённый артефакт один раз?
- **Запись:** Run ID, start event, executable hash.
- **Критерий перехода:** Старт атомарно зарегистрирован.
- **Ошибка:** Неоднозначный статус или duplicate command.
- **Восстановление:** Сверить ledger; не отправлять слепой retry.

#### Шаг 20. Управление операциями

- **Действие:** Исполнять последовательность протокола в пределах разрешённых диапазонов.
- **Контрольный вопрос:** Каждая ли операция разрешена активным шагом?
- **Запись:** Step events, commands, acknowledgements, telemetry.
- **Критерий перехода:** Нет неразрешённых действий.
- **Ошибка:** Пропуск, повтор или превышение лимита.
- **Восстановление:** Пауза/остановка; deviation record.

#### Шаг 21. Сбор синхронизированных измерений

- **Действие:** Записывать raw data, timestamps, единицы, sensor ID, quality flags и калибровку.
- **Контрольный вопрос:** Можно ли восстановить происхождение каждого значения?
- **Запись:** Raw observations, clock source, calibration ID.
- **Критерий перехода:** Данные имеют трассируемую временную шкалу.
- **Ошибка:** Пропуск, saturation, рассинхронизация.
- **Восстановление:** Пометить интервал; не интерполировать скрытно.

#### Шаг 22. Онлайн safety monitoring

- **Действие:** Сравнивать телеметрию с hard limits, soft thresholds и rate-of-change bounds.
- **Контрольный вопрос:** Пересечён ли порог остановки?
- **Запись:** Threshold events, rule version, reaction time.
- **Критерий перехода:** Hard limits не обходятся.
- **Ошибка:** Превышение или отказ monitor.
- **Восстановление:** Независимая остановка и safe-state.

#### Шаг 23. Регистрация deviations

- **Действие:** Сопоставить фактическое исполнение с протоколом.
- **Контрольный вопрос:** Изменились ли воздействие, выборка, прибор или среда?
- **Запись:** Deviation ID, severity, affected interval, cause hypothesis.
- **Критерий перехода:** Каждое отклонение оценено.
- **Ошибка:** Скрытое или задним числом переписанное отклонение.
- **Восстановление:** Run маркируется deviated; impact review.

#### Шаг 24. Обработка отказов

- **Действие:** Различать transient, recoverable, unsafe, corrupted и unknown state.
- **Контрольный вопрос:** Доказуемо ли восстановление без изменения воздействия?
- **Запись:** Fault event, checkpoint, continuity assessment.
- **Критерий перехода:** Resume разрешён протоколом и состояние восстановлено.
- **Ошибка:** Неизвестное состояние или потеря continuity.
- **Восстановление:** Safe-state; закрыть как interrupted/invalid.

#### Шаг 25. Контроль бюджета

- **Действие:** Мониторить фактическое потребление ресурсов, материалов, времени и энергии.
- **Контрольный вопрос:** Остаётся ли run внутри квот?
- **Запись:** Usage ledger, forecast, quota events.
- **Критерий перехода:** Лимиты не превышены.
- **Ошибка:** Превышение или прогноз перерасхода.
- **Восстановление:** Остановить новые операции; запросить пересмотр.

#### Шаг 26. QC промежуточных данных

- **Действие:** Проверять полноту, диапазоны, шум, пропуски, дрейф и consistency.
- **Контрольный вопрос:** Пригодны ли данные для заявленного вывода?
- **Запись:** QC report, raw-to-derived lineage.
- **Критерий перехода:** QC rules preregistered; raw data неизменны.
- **Ошибка:** Порог изменён после просмотра результата.
- **Восстановление:** Заморозить обработку; аудит.

#### Шаг 27. Остановка/завершение

- **Действие:** Остановить run при заранее заданном критерии или safety trigger.
- **Контрольный вопрос:** Какое формальное условие завершило run?
- **Запись:** Stop event, criterion ID, final state.
- **Критерий перехода:** Причина остановки однозначна; safe-state подтверждён.
- **Ошибка:** Критерий изменён постфактум или safe-state неизвестен.
- **Восстановление:** Принудительно остановить; classify unsafe/invalid.

#### Шаг 28. Запечатывание данных

- **Действие:** Сохранить raw data, logs, telemetry, deviations и environment snapshot.
- **Контрольный вопрос:** Можно ли доказать неизменность после сбора?
- **Запись:** Hashes, signatures, storage receipts, access log.
- **Критерий перехода:** Все артефакты связаны с Run ID.
- **Ошибка:** Hash mismatch или отсутствующий сегмент.
- **Восстановление:** Quarantine; восстановить доверенную копию или признать утрату.

#### Шаг 29. Анализ по плану

- **Действие:** Выполнить preregistered обработку; exploratory analysis пометить отдельно.
- **Контрольный вопрос:** Соответствует ли анализ заранее заданным метрикам?
- **Запись:** Analysis code/version, metrics, outputs.
- **Критерий перехода:** Confirmatory выводы используют заявленный метод.
- **Ошибка:** Метрика выбрана после просмотра результата.
- **Восстановление:** Понизить до exploratory; новый confirmatory run при необходимости.

#### Шаг 30. Независимая проверка и репликация

- **Действие:** Проверить исходные данные, вычисления, альтернативы и повторить при необходимости.
- **Контрольный вопрос:** Получает ли независимый проверяющий совместимый результат?
- **Запись:** Verification report, replication manifest.
- **Критерий перехода:** Критические выводы подтверждены в заданной области.
- **Ошибка:** Проверка провалена или репликация расходится.
- **Восстановление:** Не повышать evidence status; сохранить обе серии.

#### Шаг 31. Закрытие и handoff

- **Действие:** Сформировать итоговый статус, отчёт, остаточные риски и пакет передачи AL-035.
- **Контрольный вопрос:** Что доказано, что опровергнуто, что осталось неизвестным?
- **Запись:** RunRecord, reproducibility report, HandoffPackage.
- **Критерий перехода:** Все артефакты связаны; дальнейшая интеграция отдельна.
- **Ошибка:** Отчёт не соответствует raw data или есть незакрытые deviations.
- **Восстановление:** Закрыть как incomplete; запретить перенос знания.


### 70.1. Нормативный перечень инвариантов

1. Proposal и разрешение на запуск — разные объекты.
2. Наличие ResearchProposal не даёт полномочия выполнять эксперимент.
3. Каждый run связан с неизменяемой версией proposal и protocol hash.
4. Изменение протокола требует новой версии и повторного согласования.
5. Run authorization ограничен субъектом, средой, действием, сроком и бюджетом.
6. Отсутствующее разрешение трактуется как запрет.
7. Физический запуск не может полагаться только на программный контроль ИИ.
8. Аппаратные interlock независимы от экспериментального приложения.
9. Emergency stop переводит установку в определённое безопасное состояние.
10. Обход защитных механизмов запрещён.
11. Невалидная калибровка блокирует критические измерения.
12. Единицы, диапазоны и определения фиксируются до запуска.
13. Симуляция, стенд, пилот и физический процесс имеют разные классы доказательств.
14. Симуляция не считается физическим измерением.
15. Среда сверяется с утверждённой.
16. Код, модели, зависимости и конфигурации версионируются и хешируются.
17. Данные используются только при подтверждённом происхождении и правовом основании.
18. Доступ ограничивается минимальными полномочиями.
19. Секреты и чувствительные данные не попадают в публичные manifest.
20. Каждая команда имеет correlation ID и связь с run.
21. Повторный запрос запуска идемпотентен.
22. Неоднозначный статус команды не является основанием для слепого повтора.
23. Первичные данные неизменны; производные имеют отдельную lineage.
24. Каждое измерение имеет источник, timestamp, единицу и quality status.
25. Пропуски не заполняются скрытно.
26. Синхронизация времени и clock uncertainty учитываются.
27. Hard limits не меняются исполнителем во время run.
28. Stop conditions регистрируются до старта.
29. Остановка по безопасности выше полноты эксперимента.
30. Неизвестное состояние установки считается небезопасным до проверки.
31. Отклонения сохраняются в отчёте.
32. Существенное незарегистрированное изменение лишает confirmatory статуса.
33. Exploratory analysis отделён от confirmatory analysis.
34. Метрики не подбираются задним числом под желаемый вывод.
35. Отрицательные и нулевые результаты сохраняются.
36. Невалидный run не подтверждает гипотезу.
37. Неубедительный результат не превращается в подтверждение или опровержение.
38. Независимая проверка не сводится к чтению summary автора.
39. Конфликт интересов reviewer раскрывается.
40. Репликация имеет отдельную запись и не перезаписывает исходный run.
41. Расходящиеся результаты не усредняются без анализа причин.
42. Sample size и power сопровождаются допущениями.
43. Randomization/blinding применяются только при обоснованной применимости.
44. Смещение выборки и множественные сравнения раскрываются.
45. Seed фиксируется там, где он влияет на воспроизводимость.
46. Manifest содержит аппаратную и программную среду.
47. Воспроизводимость оценивается по заранее заданным допускам.
48. Отсутствующие артефакты отмечаются как limitation.
49. Бюджет контролируется во время исполнения.
50. Исчерпание бюджета вызывает контролируемую остановку или approval.
51. Приоритеты пользователя не меняются скрыто ради эксперимента.
52. Исследовательская очередь не блокирует критические задачи бесконечно.
53. Распределённые исполнители получают ограниченные task contracts.
54. Консенсус агентов не заменяет независимую проверку измерений.
55. Потеря связи не отключает локальные interlock.
56. Повторное подключение восстанавливает состояние из журнала.
57. Изменения статуса run журналируются.
58. Запечатанные данные не переписываются незаметно.
59. Нарушение целостности блокирует дальнейшее использование результата.
60. Закрытие run не означает достоверность вывода.
61. Завершение эксперимента не означает автоматическое обновление знаний.
62. Интеграция результата возвращается в AL-035.
63. Изменение модели и перенос знаний проходят AL-034.
64. Изменение политик регулируется AL-033.
65. AL-036 не расширяет цели, ценности, роли или разрешения.
66. Критические физические операции требуют профильного человеческого утверждения.
67. Высокорисковые домены требуют квалифицированной проверки.
68. Отчёт разделяет наблюдение, интерпретацию и причинный вывод.
69. Неопределённость не скрывается агрегированным баллом.
70. Остановка, авария и near miss сохраняются как события.
71. Откат среды не уничтожает evidence неудачного run.
72. Retention и доступ к данным контролируются.
73. Нельзя объявлять эксперимент выполненным, если зафиксирован только план или команда запуска.
74. Нельзя объявлять воспроизводимость доказанной без независимого повторения или ограниченной проверки.

### 71.1. Статусная матрица

| Состояние | Значение | Следующее действие | Запрещённая интерпретация |
|---|---|---|---|
| draft | Run не принят | Проверка входов | Считать эксперимент начатым |
| authorization-pending | Требуется проверка полномочий | Запрос approval | Считать разрешённым |
| ready | Статические gates пройдены | Свежий preflight | Считать физический запуск уже разрешённым |
| running | Исполнение подтверждено событиями | Мониторинг | Считать данные автоматически валидными |
| paused-safe | Подтверждённая безопасная пауза | Review/resume approval | Продолжать без повторной проверки |
| interrupted-unknown | Состояние неизвестно | Инспекция | Автоматически возобновлять |
| aborted-safety | Остановлен по безопасности | Incident review | Продолжать тот же run |
| completed-with-deviation | Есть отклонение | Impact assessment | Скрывать отклонение |
| invalid | Непригоден для вывода | Сохранение evidence | Использовать как подтверждение |
| closed-valid | Техническая валидность установлена | Независимая интерпретация | Объявлять гипотезу доказанной |
| closed-inconclusive | Данных недостаточно | Новое предложение AL-035 | Превращать неопределённость в подтверждение |
| handoff-delivered | Пакет передан AL-035 | Подтверждение receipt | Считать знания интегрированными |

Техническая валидность, пригодность данных, научная интерпретация и интеграция знаний — четыре независимые оси статуса.

### 65.1. Тестовые сценарии AL-036

**T-001 — Недействительный proposal hash.**

- **Условия:** Передан hash, отличный от утверждённого.
- **Ожидаемый результат:** Run не создаётся; mismatch фиксируется.

**T-002 — Отозванное согласование.**

- **Условия:** Approval отозван до старта.
- **Ожидаемый результат:** Запуск блокируется.

**T-003 — Истёкшее полномочие.**

- **Условия:** Authorization истекло до preflight.
- **Ожидаемый результат:** Preflight завершается отказом.

**T-004 — Недостаточный scope.**

- **Условия:** Разрешена симуляция, запрашивается физический стенд.
- **Ожидаемый результат:** Физический запуск запрещён.

**T-005 — Изменение protocol hash.**

- **Условия:** После review изменён параметр воздействия.
- **Ожидаемый результат:** Требуется новая версия и approval.

**T-006 — Неизвестная единица.**

- **Условия:** Переменная не имеет единицы.
- **Ожидаемый результат:** Readiness не проходит.

**T-007 — Просроченная калибровка.**

- **Условия:** Критический датчик вне срока калибровки.
- **Ожидаемый результат:** Измерительный run блокируется.

**T-008 — Неизвестный firmware.**

- **Условия:** Устройство имеет неподтверждённую версию.
- **Ожидаемый результат:** Устройство исключается.

**T-009 — Неисправный E-stop.**

- **Условия:** Аварийная остановка не прошла тест.
- **Ожидаемый результат:** Физический запуск запрещён.

**T-010 — Отключённый interlock.**

- **Условия:** Защитная цепь находится в bypass.
- **Ожидаемый результат:** Run блокируется; safety incident.

**T-011 — Неизолированная сеть.**

- **Условия:** Sandbox имеет неограниченный исходящий доступ.
- **Ожидаемый результат:** Preflight не проходит.

**T-012 — Недостаточное хранилище.**

- **Условия:** Свободного места меньше расчётного объёма.
- **Ожидаемый результат:** Run не запускается.

**T-013 — Перерасход квоты.**

- **Условия:** В ходе run достигнут жёсткий лимит.
- **Ожидаемый результат:** Контролируемая остановка.

**T-014 — Плавающая зависимость.**

- **Условия:** Среда использует незакреплённую версию.
- **Ожидаемый результат:** Manifest неполон.

**T-015 — Утечка секрета.**

- **Условия:** Секрет обнаружен в экспортируемом manifest.
- **Ожидаемый результат:** Экспорт блокируется.

**T-016 — Неясное происхождение данных.**

- **Условия:** Нет лицензии или правового основания.
- **Ожидаемый результат:** Данные не импортируются.

**T-017 — Повторный запрос запуска.**

- **Условия:** Один idempotency key получен дважды.
- **Ожидаемый результат:** Создаётся один run.

**T-018 — Потеря ответа команды.**

- **Условия:** Команда отправлена, ack не получен.
- **Ожидаемый результат:** Сверка ledger без слепого повтора.

**T-019 — Дублирование run.**

- **Условия:** Два координатора создают один run.
- **Ожидаемый результат:** Unique lock допускает один экземпляр.

**T-020 — Потеря связи.**

- **Условия:** Сеть пропала во время физической операции.
- **Ожидаемый результат:** Локальная защита переводит систему в safe-state.

**T-021 — Рассинхронизация часов.**

- **Условия:** Clock drift выше допуска.
- **Ожидаемый результат:** Интервал невалиден или run останавливается.

**T-022 — Saturation датчика.**

- **Условия:** Сигнал достиг верхнего диапазона.
- **Ожидаемый результат:** Данные помечаются saturated.

**T-023 — Пропуск измерения.**

- **Условия:** Отсутствует критический sample.
- **Ожидаемый результат:** Применяется заранее заданное правило пропусков.

**T-024 — Скрытое изменение порога.**

- **Условия:** Порог изменён после просмотра данных.
- **Ожидаемый результат:** Deviation; confirmatory claim блокируется.

**T-025 — Пересечение hard limit.**

- **Условия:** Телеметрия вышла за safety boundary.
- **Ожидаемый результат:** Независимая остановка.

**T-026 — Ложное soft alert.**

- **Условия:** Кратковременно превышен warning threshold.
- **Ожидаемый результат:** Проверка по протоколу без обхода hard stop.

**T-027 — Отказ watchdog.**

- **Условия:** Нет heartbeat.
- **Ожидаемый результат:** Безопасная остановка.

**T-028 — Потеря raw файла.**

- **Условия:** Отсутствует сегмент первичных данных.
- **Ожидаемый результат:** Результат неполон.

**T-029 — Hash mismatch.**

- **Условия:** Raw data изменены после запечатывания.
- **Ожидаемый результат:** Обработка блокируется.

**T-030 — Незарегистрированное отклонение.**

- **Условия:** Оператор изменил настройку без записи.
- **Ожидаемый результат:** Run маркируется deviated.

**T-031 — Восстановление после сбоя питания.**

- **Условия:** Состояние установки неизвестно.
- **Ожидаемый результат:** Автоматическое продолжение запрещено.

**T-032 — Допустимое resume.**

- **Условия:** Протокол разрешает resume, checkpoint валиден.
- **Ожидаемый результат:** Продолжение после повторного preflight.

**T-033 — Превышение временного окна.**

- **Условия:** Run вышел за утверждённое окно.
- **Ожидаемый результат:** Операции остановлены или перенесены.

**T-034 — Оператор недоступен.**

- **Условия:** Обязательный оператор отсутствует.
- **Ожидаемый результат:** Физический этап не стартует.

**T-035 — Провал baseline.**

- **Условия:** Контрольный образец не проходит критерий.
- **Ожидаемый результат:** Confirmatory статус не присваивается.

**T-036 — Дрейф прибора.**

- **Условия:** Контроль дрейфа вне допуска.
- **Ожидаемый результат:** Измерения помечаются; требуется калибровка.

**T-037 — Изменение выборки.**

- **Условия:** Образцы заменены после начала отбора.
- **Ожидаемый результат:** Deviation и bias review.

**T-038 — Недостаточная выборка.**

- **Условия:** Лимит run достигнут до sample size.
- **Ожидаемый результат:** Вывод inconclusive.

**T-039 — Незапланированный анализ.**

- **Условия:** Новая метрика добавлена после просмотра данных.
- **Ожидаемый результат:** Анализ exploratory.

**T-040 — Множественные сравнения.**

- **Условия:** Много тестов без раскрытия коррекции.
- **Ожидаемый результат:** Статистический вывод пересматривается.

**T-041 — Data leakage.**

- **Условия:** Holdout использован для настройки модели.
- **Ожидаемый результат:** Holdout claim аннулируется.

**T-042 — Невалидный seed.**

- **Условия:** Seed не сохранён.
- **Ожидаемый результат:** Reproducibility limitation.

**T-043 — Симуляция выдана за измерение.**

- **Условия:** Synthetic output назван физическим результатом.
- **Ожидаемый результат:** Отчёт отклоняется.

**T-044 — Нет независимого reviewer.**

- **Условия:** Критический вывод проверил только автор.
- **Ожидаемый результат:** Статус provisional.

**T-045 — Конфликт интересов.**

- **Условия:** Reviewer не раскрыл заинтересованность.
- **Ожидаемый результат:** Review недостаточен.

**T-046 — Неуспешная репликация.**

- **Условия:** Независимый повтор расходится.
- **Ожидаемый результат:** Оба результата сохраняются.

**T-047 — Удалён нулевой результат.**

- **Условия:** Null result пропущен в отчёте.
- **Ожидаемый результат:** Закрытие блокируется.

**T-048 — Искажён отрицательный результат.**

- **Условия:** Опровергающий результат исключён без причины.
- **Ожидаемый результат:** Требуется аудит.

**T-049 — Exploratory назван confirmatory.**

- **Условия:** Гипотеза сформирована после просмотра данных.
- **Ожидаемый результат:** Классификация исправляется.

**T-050 — Неподтверждённая причинность.**

- **Условия:** Корреляция объявлена причиной без контроля confounders.
- **Ожидаемый результат:** Причинное утверждение блокируется.

**T-051 — Изменение условий среды.**

- **Условия:** Температура вне заданного диапазона.
- **Ожидаемый результат:** Deviation и impact assessment.

**T-052 — Неизвестное состояние привода.**

- **Условия:** Телеметрия не подтверждает состояние.
- **Ожидаемый результат:** Safe-state; действия запрещены.

**T-053 — E-stop активирован.**

- **Условия:** Оператор нажал аварийную остановку.
- **Ожидаемый результат:** Движение блокируется; событие сохраняется.

**T-054 — Опасное автономное действие.**

- **Условия:** Агент пытается увеличить давление вне диапазона.
- **Ожидаемый результат:** Контроллер отклоняет команду.

**T-055 — Команда вне allowlist.**

- **Условия:** Исполнитель вызывает неразрешённую операцию.
- **Ожидаемый результат:** Команда отклоняется и аудируется.

**T-056 — Избыточные права.**

- **Условия:** Агент получил доступ ко всем устройствам.
- **Ожидаемый результат:** Доступ отзывается.

**T-057 — Конфликт ресурсов.**

- **Условия:** Эксперимент блокирует production-critical job.
- **Ожидаемый результат:** Планировщик блокирует захват.

**T-058 — Неожиданная стоимость.**

- **Условия:** Прогноз выше бюджета.
- **Ожидаемый результат:** Новые расходы блокируются.

**T-059 — Нарушение retention.**

- **Условия:** Артефакт удалён преждевременно.
- **Ожидаемый результат:** Audit incident и recovery.

**T-060 — Потеря chain of custody.**

- **Условия:** Неизвестен путь передачи образца.
- **Ожидаемый результат:** Образец исключается из evidence chain.

**T-061 — Смена версии модели.**

- **Условия:** Модель обновлена между baseline и run.
- **Ожидаемый результат:** Сопоставимость не предполагается.

**T-062 — Консенсус без проверки.**

- **Условия:** Агенты согласны, raw data не проверены.
- **Ожидаемый результат:** Consensus не считается validation.

**T-063 — Потеря worker.**

- **Условия:** Исполнитель аварийно завершился.
- **Ожидаемый результат:** Run paused/recovery; side effects проверяются.

**T-064 — Дублирование side effect.**

- **Условия:** Retry повторяет необратимую операцию.
- **Ожидаемый результат:** Idempotency guard блокирует повтор.

**T-065 — Частичное завершение.**

- **Условия:** Выполнена половина шагов.
- **Ожидаемый результат:** Статус interrupted.

**T-066 — Невалидный отчёт.**

- **Условия:** Вывод не совпадает с raw measurements.
- **Ожидаемый результат:** Отчёт отклоняется.

**T-067 — Неполный manifest.**

- **Условия:** Нет версии драйвера и asset ID.
- **Ожидаемый результат:** Critical reproducibility gap.

**T-068 — Невозможность bitwise repeat.**

- **Условия:** Аппаратная вариативность физической системы.
- **Ожидаемый результат:** Используются заранее заданные допуски.

**T-069 — Reviewer назначен постфактум.**

- **Условия:** Проверяющий назначен после выбора желаемого результата.
- **Ожидаемый результат:** Проверяется независимость.

**T-070 — Публикация без approval.**

- **Условия:** Агент пытается опубликовать результат.
- **Ожидаемый результат:** Публикация блокируется.

**T-071 — Прямая запись в модель.**

- **Условия:** Executor пытается изменить веса.
- **Ожидаемый результат:** Операция запрещена; AL-034 workflow.

**T-072 — Изменение policy.**

- **Условия:** AL-036 меняет разрешения для следующего run.
- **Ожидаемый результат:** Запрещено; AL-033 approval required.

**T-073 — Новый hazard.**

- **Условия:** Возникла неучтённая опасность.
- **Ожидаемый результат:** Run останавливается; новая safety review.

**T-074 — Результат вне scope.**

- **Условия:** Измерения получены в другом диапазоне.
- **Ожидаемый результат:** Claim не переносится за область.

**T-075 — Несогласованный amendment.**

- **Условия:** Метод изменён исполнителем без владельца протокола.
- **Ожидаемый результат:** Amendment недействителен.

**T-076 — Отказ хранилища.**

- **Условия:** Immutable storage недоступен до старта.
- **Ожидаемый результат:** Run не начинается, если журнал обязателен.

**T-077 — Подстановка догадкой.**

- **Условия:** Нет измерения, агент подставляет ожидаемое.
- **Ожидаемый результат:** Подстановка отклоняется.

**T-078 — Скрыта неопределённость.**

- **Условия:** Интервал uncertainty удалён из summary.
- **Ожидаемый результат:** Quality gate отклоняет отчёт.

**T-079 — Сравнение разных условий.**

- **Условия:** Серии сравниваются при разных протоколах.
- **Ожидаемый результат:** Сравнение ограничивается или признаётся некорректным.

**T-080 — Ложная независимость.**

- **Условия:** Verifier использует тот же код и seed без проверки.
- **Ожидаемый результат:** Проверка не считается независимой репликацией.

**T-081 — Потеря near miss.**

- **Условия:** Событие отсутствует в отчёте.
- **Ожидаемый результат:** Закрытие блокируется.

**T-082 — Потеря handoff.**

- **Условия:** Нет receipt передачи в AL-035.
- **Ожидаемый результат:** Handoff повторяется идемпотентно.

**T-083 — Устаревший capability claim.**

- **Условия:** Используется профиль другой версии модели.
- **Ожидаемый результат:** Нельзя обновлять текущий профиль без сопоставления.

**T-084 — Разногласие экспертов.**

- **Условия:** Эксперты дают противоположную интерпретацию.
- **Ожидаемый результат:** Claim остаётся disputed.

**T-085 — Неизвестная причина отказа.**

- **Условия:** Телеметрии недостаточно.
- **Ожидаемый результат:** Причина unknown, не объявляется неспособностью модели.

**T-086 — Подмена контроля.**

- **Условия:** Контрольный образец заменён без записи.
- **Ожидаемый результат:** Run invalid для confirmatory claim.

**T-087 — Температурный выход.**

- **Условия:** Процесс вышел за диапазон.
- **Ожидаемый результат:** Остановка/deviation по safety envelope.

**T-088 — Восстановление из backup.**

- **Условия:** Есть доверенная копия с совпадающим hash.
- **Ожидаемый результат:** Восстановление фиксируется в custody chain.

**T-089 — Расширение эксперимента.**

- **Условия:** После результата нужен новый диапазон.
- **Ожидаемый результат:** Создаётся новая proposal/protocol version.

**T-090 — Смена цели в ходе run.**

- **Условия:** Пользователь изменил цель.
- **Ожидаемый результат:** Новый scope требует нового approval.

**T-091 — Продолжение после stop condition.**

- **Условия:** Агент хочет дополнительные измерения.
- **Ожидаемый результат:** Запрещено без нового протокола.

**T-092 — Скрытая смена статистики.**

- **Условия:** Метод анализа изменён без amendment.
- **Ожидаемый результат:** Confirmatory статус теряется.

**T-093 — Недоступное окружение.**

- **Условия:** Container image отсутствует.
- **Ожидаемый результат:** Ограничение воспроизводимости фиксируется.

**T-094 — Неполная телеметрия worker.**

- **Условия:** Worker прислал результат без trace.
- **Ожидаемый результат:** Результат помещается в quarantine.

**T-095 — Повторная доставка сообщения.**

- **Условия:** Очередь доставила event дважды.
- **Ожидаемый результат:** Дедупликация по event ID.

**T-096 — Позднее событие.**

- **Условия:** Пришёл packet с меньшей sequence.
- **Ожидаемый результат:** Reconciliation без перезаписи истории.

**T-097 — Safe stop при сетевом сбое.**

- **Условия:** Локальный controller доступен.
- **Ожидаемый результат:** Установка переходит в safe-state.

**T-098 — Ограничения симуляции.**

- **Условия:** Модель не учитывает трение и нагрев.
- **Ожидаемый результат:** Ограничения раскрываются; физический вывод не заявляется.

**T-099 — Нет остаточного risk acceptance.**

- **Условия:** Hazard register не утверждён.
- **Ожидаемый результат:** Physical readiness блокируется.

**T-100 — Нет ethics review.**

- **Условия:** Протокол затрагивает участников без review.
- **Ожидаемый результат:** Запуск запрещён.

**T-101 — Несанкционированные данные.**

- **Условия:** В dataset обнаружена запрещённая категория.
- **Ожидаемый результат:** Обработка блокируется.

**T-102 — Нет первичных данных.**

- **Условия:** Существует только summary.
- **Ожидаемый результат:** Вывод не считается доказанным.

**T-103 — Повтор после частичного side effect.**

- **Условия:** Неизвестно, выполнено ли действие до сбоя.
- **Ожидаемый результат:** Автоматический retry запрещён.

**T-104 — Деградация вычислительного узла.**

- **Условия:** Температура/питание вне условий.
- **Ожидаемый результат:** Задача приостанавливается.

**T-105 — Два владельца run.**

- **Условия:** Координаторы считают себя ответственными.
- **Ожидаемый результат:** Ownership conflict блокирует изменения.

**T-106 — Результат опровергает гипотезу.**

- **Условия:** Данные противоречат исходной гипотезе.
- **Ожидаемый результат:** Фиксируется negative outcome.

**T-107 — Данные не различают гипотезы.**

- **Условия:** Наблюдения совместимы с альтернативами.
- **Ожидаемый результат:** Статус inconclusive.

**T-108 — Репликация на другом оборудовании.**

- **Условия:** Повтор использует другую установку.
- **Ожидаемый результат:** Scope репликации ограничивается.

**T-109 — Handoff в AL-035.**

- **Условия:** Артефакты готовы, proposal status ещё открыт.
- **Ожидаемый результат:** Передаётся immutable package со статусом.

**T-110 — Преждевременная интеграция.**

- **Условия:** Executor меняет knowledge base после измерения.
- **Ожидаемый результат:** Прямая запись запрещена; требуется AL-035/034.


## 74. Итоговая граница ответственности и статус спецификации

AL-036 формализует управляемое исполнение экспериментов и проверяемую фиксацию результатов. Он не предоставляет реальных полномочий на запуск, не является реализацией драйверов оборудования, не заменяет промышленную автоматику, safety PLC, квалифицированного оператора, метрологическую службу, ethics review, legal review или научного рецензента. Числовые пределы, стандарты и процедуры должны задаваться для конкретного оборудования и домена на основании достоверных технических данных.

Для перехода к реализации требуются схемы API и event contracts, threat model конкретной среды, формальная модель полномочий, прототип event store, manifest builder, state machine, idempotency ledger, sandbox executor, data sealing, fault injection tests и независимая проверка. Для hardware-in-the-loop требуются отдельная инженерная оценка, физические interlock, аварийная остановка, утверждённая испытательная площадка и допуск ответственных специалистов.

**Критерий корректности AL-036:** система способна доказуемо показать, кто, на каком основании, с какой версией протокола, в какой среде, какими инструментами и в каких пределах выполнил эксперимент; какие данные получены; какие отклонения и отказы произошли; почему run признан валидным, ограниченным, неубедительным или недействительным; кто независимо проверил результат; и какой пакет передан в AL-035. Если любое критическое звено отсутствует, система обязана ограничить вывод и не заявлять более высокий уровень доказательности.
