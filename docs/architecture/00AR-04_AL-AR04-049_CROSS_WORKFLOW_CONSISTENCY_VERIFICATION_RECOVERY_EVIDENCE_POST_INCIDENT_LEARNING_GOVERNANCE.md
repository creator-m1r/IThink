# AL-AR04-049. Межпроцессная проверка согласованности, доказательства восстановления и управление обучением на инцидентах

> **Нормативная интерпретация единого разума IThink:** данный AL-AR04-документ описывает внутренний механизм одной когнитивной системы либо интерфейс взаимодействия с внешними системами. Внутренние функции, навыки, исполнители, workers, процессы и узлы не являются самостоятельными разумами: они подчинены одной Cognitive Identity, общей иерархии целей, версионируемому Working State и единой логической Long-Term Memory. Внешние люди, модели, организации, роботы и сервисы остаются внешними участниками. Параллельное/распределённое исполнение не означает множественности внутренней когнитивной идентичности. Приоритет имеют Конституция единого разума и AL-AR04-073.


- **ID:** AL-AR04-049
- **Название:** Cross-Workflow Consistency Verification, Recovery Evidence & Post-Incident Learning Governance
- **Версия:** 1.0; **дата:** 2026-12-07
- **Статус:** L1 — инженерная спецификация. Реализация и исполнение тестов не заявляются.
- **Предыдущий этап:** AL-AR04-048 — Cross-Workflow Recovery Coordination, Cascading Failure Containment & System Stabilization.
- **Нормативные правила:** `ITHINK_NO_SIMPLIFICATION = TRUE`; `AGENTS.md`; `docs/architecture/02_ALGORITHM_SPECIFICATION.md`.
- **Связанные алгоритмы:** AL-021, AL-024, AL-026, AL-027, AL-028, AL-029, AL-030, AL-032, AL-038, AL-046, AL-047, AL-048.

## Архитектурное резюме

AL-048 координирует containment и восстановление взаимозависимых workflow. AL-049 отвечает на следующий вопрос: **какими независимыми доказательствами можно подтвердить, что восстановление корректно, межпроцессные инварианты соблюдены, остаточные риски известны, а извлечённые уроки не превращаются в неподтверждённые правила?**

Цепочка обработки: `incident → claims → evidence → independent verification → adjudication → corrective action → retest → governed learning`.

Алгоритм отделяет наблюдаемые факты от причинных гипотез и неизвестного; проверяет provenance, целостность и достаточность доказательств; повторно проверяет локальные postconditions и глобальные invariants; выявляет противоречия и downstream impact; оценивает uncertainty и residual risk; формирует Incident Dossier; связывает findings с corrective actions; требует независимого retest и approval перед promotion lesson в operational policy или общую память системы.

**Ключевой принцип:** отчёт о восстановлении не является доказательством восстановления; успешный тест не доказывает универсальную корректность; созданная задача не доказывает исправление; корреляция не доказывает причину.

## 1. Назначение и границы

AL-049 применяется после восстановления взаимозависимых workflow, после частичного recovery, при спорных claims о корректности, обнаружении противоречий и закреплении lessons learned. Единицей проверки является VerificationCase с конечным scope: incident, recovery batch, consistency set, конкретные версии outputs или corrective actions.

AL-049 — assurance и learning-governance контур. Он не управляет живым containment, не выдаёт ресурсы, не запускает recovery orchestration, не подменяет владельцев данных и не принимает решения вне предоставленных полномочий.

**Цели:** независимая проверка; трассировка claim-to-evidence; authenticity/integrity; временная реконструкция с uncertainty; разделение фактов, выводов и неизвестного; local/global invariant checks; contradiction detection; negative evidence adequacy; confidence calibration; adjudication; residual risk acceptance; incident dossier; corrective action lifecycle; retest; controlled learning promotion.

**Нецели:** автоматически объявлять root cause; гарантировать истинность неполных логов; подменять forensic/security/legal investigation; делать вывод о виновности; автоматически изменять модель, память или policy; считать число документов метрикой качества; повторять orchestration AL-048; присваивать ownership соседних алгоритмов.

## 2. Ownership boundaries

| Компонент | Ответственность | Граница AL-049 |
|---|---|---|
| AL-021 | Runtime observations и telemetry | Потребляет signals, не управляет сбором |
| AL-024 | Checkpoint и memory lineage | Проверяет ссылки, не изменяет память |
| AL-026 | GoalContract и authority | Не меняет цели и полномочия |
| AL-027 | Workflow graph | Проверяет версии и consistency, не перестраивает workflow |
| AL-028 | Dispatch и execution receipts | Проверяет receipts, не исполняет команды |
| AL-029 | Distributed consistency и fencing | Потребляет evidence, не реализует consensus |
| AL-030 | Provenance и audit | Не создаёт конкурирующий ledger |
| AL-032/038 | Risk и applicability gates | Не ослабляет hard constraints |
| AL-046 | Allocation | Не меняет grants |
| AL-047 | Local workflow adaptation | Проверяет результаты, не адаптирует workflow |
| AL-048 | Incident coordination и recovery orchestration | Поставляет recovery scope/plan/evidence |
| AL-049 | Independent verification, evidence assurance, adjudication и learning governance | Не выполняет recovery и не присваивает чужие полномочия |

Verifier читает authoritative records только в разрешённом scope. Недоступность источника — evidence gap, а не повод подменить источник пересказом.

## 3. Модель claims и evidence

| Класс | Значение | Основание |
|---|---|---|
| OBSERVED_FACT | Прямо наблюдаемое событие/состояние | Первичный источник с provenance |
| DERIVED_FACT | Результат детерминированного вычисления | Воспроизводимая процедура и входы |
| CAUSAL_HYPOTHESIS | Объяснение механизма | Supporting/refuting evidence и alternatives |
| DISPUTED | Конфликтующие утверждения | Два или более несовместимых claims |
| UNKNOWN | Недостаточно данных | Explicit evidence gap |

Evidence не тождественно claim. Artifact может быть authentic, но нерелевантным; целостным, но неполным; релевантным, но зависимым от другого источника. Отдельно проверяются authenticity, integrity, relevance, coverage, independence, freshness и admissibility.

## 4. Независимость verifier

Независимость оценивается по трём измерениям: организационному (проверяющий не утверждает единолично собственную работу), техническому (независимый read path/environment там, где это возможно), информационному (доступ к первичным evidence, а не только к summary исполнителя).

Полная независимость не всегда достижима. Ограничение раскрывается, scope уменьшается, verdict получает SELF_CHECK_ONLY или LIMITED_INDEPENDENCE. Это не эквивалент независимого PASS.

## 5. Provenance, integrity и timeline

Manifest фиксирует origin, source identity, content hash, signature/attestation, capture method, time basis, schema, owner, retention и classification. Hash доказывает совпадение содержимого с зафиксированной версией, но не правдивость источника. Подпись подтверждает происхождение в пределах trust root, но не релевантность и полноту.

Timeline хранит event_time, ingest_time, source clock, precision, clock uncertainty, causal predecessor и confidence. Для неопределённого порядка используются интервалы или partial order. Нельзя сортировать близкие timestamps и делать вывод о причинности без оснований.

Производные summaries сохраняют transformation lineage. Если первичный источник недоступен, claim не повышается до факта только из-за повторения в нескольких отчётах.

## 6. Покрытие и независимое воспроизведение

EvidenceCoverageMatrix связывает acceptance criterion с источниками, методами проверки и gap status. Критерии классифицируются как HARD, REQUIRED или ADVISORY по утверждённому профилю. Непокрытый HARD criterion блокирует PASS. Отсутствие записи означает отсутствие наблюдения, пока не доказана полнота канала.

Independent reproduction повторяет существенные проверки из закреплённой среды, фиксируя input snapshot, query, tool version, environment fingerprint, output и verifier. Если внешнее действие нельзя безопасно воспроизвести, проверяется независимый receipt/ledger, а ограничение явно описывается.

## 7. Локальная и глобальная проверка

LocalPostconditionReport проверяет output workflow относительно контракта: schema, completeness, semantic rules, checksums, units, identity и domain invariants.

GlobalInvariantReport проверяет shared state, event offsets, schema compatibility, causal ordering, ownership, cross-workflow references, data lineage и отсутствие несовместимых epochs.

Успешность локального workflow не означает глобальную согласованность. При конфликте global gate блокирует downstream acceptance и возвращает проблему в reconciliation AL-048.

## 8. Противоречия и negative evidence

ContradictionRegister фиксирует конфликтующие claims, несовместимые версии, units, timestamps, identities и результаты независимых проверок. Конфликт не устраняется голосованием или усреднением. Adjudication требует authority, evidence и сохранения dissent.

Отрицательное доказательство допустимо только при оценённой способности теста обнаружить целевой failure mode. Фиксируются path coverage, detection limits, positive controls, sampling bias, false-negative modes и условия применимости. Тест, который не мог обнаружить ошибку, не подтверждает её отсутствие.

## 9. Confidence и uncertainty

Confidence — характеристика обоснованности конкретного claim в конкретном scope, а не универсальная вероятность истинности. Нельзя механически усреднять confidence зависимых источников. Evidence correlation, missingness, measurement error, stale data и model assumptions раскрываются.

UncertaintyRegister содержит неизвестное, competing hypotheses, bounds, impact на verdict и способ разрешения. Если числовая калибровка не поддерживается данными, используется качественная шкала с rationale. UNKNOWN не преобразуется в 0 или 1.

## 10. Adjudication и residual risk

Спорные claims разрешаются владельцами authoritative data, независимыми проверками и заранее определёнными правилами полномочий. Решение сохраняет participants, evidence, rationale, dissent и policy version.

Residual risk record включает risk statement, affected scope, evidence, uncertainty, mitigation, owner, expiry/review trigger и acceptance authority. Hard safety/legal constraints не waive-ятся обычным решением. Принятие риска не переписывает факты и не превращает BLOCKED verification в PASS.

## 11. Incident Dossier

Dossier — воспроизводимый индекс инцидента, а не новый source of truth. Он связывает timeline, evidence manifest, claim ledger, coverage matrix, reproduction results, local/global reports, contradiction register, adjudication, residual risks, approvals и recovery debt.

Dossier имеет completeness statement, access classification, version graph, retention policy и broken-reference report. Learning summary минимизирует раскрытие секретов и персональных данных, сохраняя ссылки на ограниченные оригиналы. Недоступный artifact не реконструируется вымышленным содержанием.

## 12. Learning review и corrective action lifecycle

Learning review анализирует contributing conditions: архитектуру, зависимости, observability, policy, authority, process, capacity, coordination, environment и тестовое покрытие. Цель — объяснить условия, сделавшие результат возможным, а не приписать недоказанные намерения.

Каждый significant finding порождает одно из решений: corrective action, accepted residual risk, additional investigation, no action with rationale или deferred action. Corrective action имеет owner, due condition, expected effect, implementation evidence, verification method и closure authority.

Жизненный цикл: PROPOSED → AUTHORIZED → IN_PROGRESS → IMPLEMENTED → VERIFYING → VERIFIED либо FAILED/REOPENED/WITHDRAWN. Ticket closure не равнозначен VERIFIED. Эффект проверяется исходным failure test или обоснованным эквивалентом, regression checks и наблюдением побочных эффектов.

## 13. Governed learning promotion

Lesson может оставаться локальной заметкой, hypothesis, candidate pattern или approved operational rule. Promotion требует provenance, applicability scope, версий компонентов, supporting/refuting evidence, alternatives, uncertainty, независимой проверки corrective effect, полномочного review, versioning, expiry/review date и retirement condition.

Один инцидент не меняет автоматически веса модели, policy, алгоритм выбора или общую память. Обобщение из единичного случая — hypothesis, пока не проверено на других условиях и независимых наборах.

## 14. Модель состояний и вердикты

VerificationCase: CREATED → PROFILED → EVIDENCE_COLLECTING → VERIFYING → ADJUDICATING → VERDICTED → DOSSIER_FINALIZED. Дополнительные состояния: LIMITED_INDEPENDENCE, WAITING_EVIDENCE, BLOCKED, PARTIAL, REOPENED, SUPERSEDED.

- **PASS:** все hard criteria покрыты admissible evidence и прошли проверку.
- **PASS_WITH_RESIDUAL_RISK:** hard criteria пройдены, остаточные риски явно приняты уполномоченными владельцами.
- **PARTIAL:** часть scope проверена; есть незавершённые критерии.
- **BLOCKED:** данных, полномочий или среды недостаточно.
- **FAIL:** evidence показывает нарушение обязательного критерия.
- **SELF_CHECK_ONLY:** независимость не достигнута.

PASS означает прохождение зафиксированного scope и набора проверок, а не абсолютную безошибочность.

## 15. Процедура

### Шаг 1. Регистрация verification case

- **Действие:** Создать отдельный case, связанный с incident ID, scope и точной версией recovery plan AL-048.
- **Вопрос:** Какой именно набор состояний и версий подлежит независимой проверке?
- **Запись:** VerificationCase с incident ID, scope, recovery plan version и verifier role.
- **Критерий перехода:** Scope конечен, версии закреплены, verifier не является единственным автором проверяемых утверждений.
- **Возможная ошибка:** Проверка начинается по устаревшей версии recovery plan.
- **Восстановление:** Заморозить snapshot ссылок, получить актуальную версию и создать новый case revision.

### Шаг 2. Фиксация критериев до просмотра результата

- **Действие:** Зафиксировать hard/required criteria, sampling plan, thresholds и BLOCKED conditions до просмотра результатов.
- **Вопрос:** Не подогнаны ли критерии под уже известный результат?
- **Запись:** PreRegisteredVerificationProfile с policy version, criteria, thresholds и rationale.
- **Критерий перехода:** Критерии имеют владельца и зафиксированы до verdict.
- **Возможная ошибка:** Критерии смягчены после обнаружения failure.
- **Восстановление:** Сохранить обе версии, пометить deviation и запросить независимое approval.

### Шаг 3. Определение независимости verifier

- **Действие:** Проверить организационную, техническую и информационную независимость проверяющего.
- **Вопрос:** Может ли verifier независимо опровергнуть утверждение исполнителя?
- **Запись:** VerifierIndependenceRecord с roles, conflicts, access paths и mitigations.
- **Критерий перехода:** Конфликты раскрыты; критические проверки имеют независимый путь получения evidence.
- **Возможная ошибка:** Тот же агент проверяет собственный результат по собственному summary.
- **Восстановление:** Назначить отдельного verifier либо маркировать SELF_CHECK_ONLY.

### Шаг 4. Сбор evidence manifest

- **Действие:** Инвентаризировать первичные логи, snapshots, receipts, hashes, traces, tests и approvals.
- **Вопрос:** Какие первичные артефакты подтверждают каждый существенный claim?
- **Запись:** EvidenceManifest с artifact IDs, hashes, origins, capture times и classifications.
- **Критерий перехода:** Каждый ключевой claim имеет source references либо явный evidence gap.
- **Возможная ошибка:** В manifest включены только производные отчёты.
- **Восстановление:** Запросить первичные артефакты у authoritative owners и сохранить отсутствие как gap.

### Шаг 5. Проверка происхождения и целостности

- **Действие:** Проверить identity источника, checksum, signature/trust root, chain of custody, schema и capture context.
- **Вопрос:** Доказывает ли запись authenticity, integrity и relevance отдельно?
- **Запись:** EvidenceIntegrityReport с trust root, verification method, hash result и limitations.
- **Критерий перехода:** Integrity и provenance подтверждены для каждого критического артефакта.
- **Возможная ошибка:** Checksum совпадает, но source identity неизвестна.
- **Восстановление:** Снизить trust level; получить независимую копию или подписанное подтверждение.

### Шаг 6. Нормализация временной шкалы

- **Действие:** Сопоставить event time и ingest time с учётом clock skew, precision и causal ordering.
- **Вопрос:** Какие ordering claims поддерживаются временными данными?
- **Запись:** IncidentTimeline с event intervals, ingest times, source clocks и uncertainty.
- **Критерий перехода:** Неопределённый порядок не превращён в точную последовательность.
- **Возможная ошибка:** Поздно доставленное сообщение ошибочно помещено в момент возникновения.
- **Восстановление:** Разделить event time и observation time; сохранить интервалы и competing orders.

### Шаг 7. Разделение фактов, выводов и неизвестного

- **Действие:** Классифицировать claims как OBSERVED_FACT, DERIVED_FACT, CAUSAL_HYPOTHESIS, DISPUTED или UNKNOWN.
- **Вопрос:** Что наблюдалось непосредственно, а что является интерпретацией?
- **Запись:** ClaimLedger с class, wording, evidence, inference rule, confidence и owner.
- **Критерий перехода:** Факты и причинные объяснения не смешаны; UNKNOWN имеет явное содержание.
- **Возможная ошибка:** Гипотеза из incident report скопирована как подтверждённый факт.
- **Восстановление:** Понизить claim class, добавить альтернативы и запросить independent observations.

### Шаг 8. Проверка покрытия evidence

- **Действие:** Связать каждый acceptance criterion с admissible evidence, методом проверки и gaps.
- **Вопрос:** Какие обязательные инварианты не имеют достаточного покрытия?
- **Запись:** EvidenceCoverageMatrix с criterion-to-artifact mapping и gap severity.
- **Критерий перехода:** Все hard criteria покрыты admissible evidence либо имеют BLOCKED verdict.
- **Возможная ошибка:** Отсутствие ошибки в логах трактуется как доказательство отсутствия ошибки.
- **Восстановление:** Ввести explicit NOT_OBSERVED/NOT_COLLECTED и дополнительный тест.

### Шаг 9. Независимое воспроизведение ключевых проверок

- **Действие:** Повторить ключевые read-only queries и invariant checks из закреплённого независимого окружения.
- **Вопрос:** Повторяет ли verifier проверку, а не только чужой verdict?
- **Запись:** IndependentReproductionRecord с environment fingerprint, query, tool version и result.
- **Критерий перехода:** Ключевые проверки воспроизводимы с сохранёнными входами и результатами.
- **Возможная ошибка:** Verifier использует изменившуюся среду без фиксации версии.
- **Восстановление:** Закрепить environment snapshot и повторить; иначе указать reproducibility limit.

### Шаг 10. Проверка локальных postconditions

- **Действие:** Проверить output integrity, schema, completeness и domain-specific postconditions каждого workflow.
- **Вопрос:** Соответствует ли фактический output контракту workflow?
- **Запись:** LocalPostconditionReport с workflow ID, output version и domain checks.
- **Критерий перехода:** Каждая обязательная postcondition имеет PASS/FAIL/BLOCKED и evidence.
- **Возможная ошибка:** Успешное завершение процесса считается корректным output.
- **Восстановление:** Выполнить независимые domain checks и сохранить discrepancy.

### Шаг 11. Проверка глобальных инвариантов

- **Действие:** Проверить shared state, event offsets, schema epochs, causal ordering и отсутствие conflicting writers.
- **Вопрос:** Могут ли локально корректные outputs конфликтовать глобально?
- **Запись:** GlobalInvariantReport с invariant IDs, entities, evidence и verdicts.
- **Критерий перехода:** Критические глобальные инварианты PASS либо вся система остаётся BLOCKED/PARTIAL.
- **Возможная ошибка:** Проверяются только workflow по отдельности.
- **Восстановление:** Собрать shared-state view и выполнить reconciliation AL-048.

### Шаг 12. Проверка границ и downstream последствий

- **Действие:** Проследить downstream consumers и решения, использовавшие затронутые версии outputs.
- **Вопрос:** Не использовали ли другие процессы повреждённые или устаревшие outputs?
- **Запись:** ImpactLineageReport с consumers, versions, decisions и exposure window.
- **Критерий перехода:** Известные downstream consumers перечислены; неизвестные отмечены как gaps.
- **Возможная ошибка:** Проверен только сервис, где обнаружен первичный отказ.
- **Восстановление:** Расширить lineage query и сохранить affected consumer set с confidence.

### Шаг 13. Поиск скрытых противоречий

- **Действие:** Сопоставить несовместимые claims, units, identities, timestamps и результаты независимых проверок.
- **Вопрос:** Какие несовместимые утверждения скрыты агрегированным статусом?
- **Запись:** ContradictionRegister с claim pairs, conflict type, severity и resolution state.
- **Критерий перехода:** Противоречия не усредняются и не удаляются молча.
- **Возможная ошибка:** Сводный dashboard скрывает локальный failure.
- **Восстановление:** Сохранить оба утверждения, пометить DISPUTED и направить на adjudication.

### Шаг 14. Проверка отрицательных доказательств

- **Действие:** Оценить, способен ли тест обнаружить целевой failure mode; проверить coverage и positive controls.
- **Вопрос:** Имел ли тест возможность обнаружить именно этот дефект?
- **Запись:** NegativeEvidenceAssessment с detection power, coverage, blind spots и controls.
- **Критерий перехода:** Отрицательный результат принимается только при доказанной detection capability.
- **Возможная ошибка:** Тест не покрывает affected path, но PASS трактуется как отсутствие дефекта.
- **Восстановление:** Создать positive control/fault injection test либо оставить criterion BLOCKED.

### Шаг 15. Оценка неопределённости и confidence

- **Действие:** Оценить assumptions, source dependence, bounds, alternatives и falsification conditions каждого существенного вывода.
- **Вопрос:** Какие assumptions могут изменить итоговый verdict?
- **Запись:** UncertaintyRegister с uncertainty source, bounds, alternatives и falsification test.
- **Критерий перехода:** Confidence обоснован качеством evidence и зависимостями источников.
- **Возможная ошибка:** Несколько копий одного source считаются независимыми подтверждениями.
- **Восстановление:** Сгруппировать correlated evidence и запросить независимый источник.

### Шаг 16. Adjudication спорных claims

- **Действие:** Разрешать споры только через установленную authority и evidence; сохранять dissent.
- **Вопрос:** Кто уполномочен разрешить спор и на каком основании?
- **Запись:** AdjudicationRecord с evidence, participants, authority, decision и dissent.
- **Критерий перехода:** Решение трассируется; несогласие и unresolved state сохраняются.
- **Возможная ошибка:** Большинство голосов заменяет проверку evidence.
- **Восстановление:** Вернуть claim в DISPUTED, запросить дополнительное доказательство или оставить BLOCKED.

### Шаг 17. Оценка residual risk и исключений

- **Действие:** Оценить остаточный риск, исключения, mitigation, owner, expiry и acceptance authority.
- **Вопрос:** Кто вправе принять остаточный риск и на какой срок?
- **Запись:** ResidualRiskAssessment с impact, mitigation, owner, expiry и approval.
- **Критерий перехода:** Hard safety/legal constraints не waive-ятся; остальные waivers ограничены и утверждены.
- **Возможная ошибка:** Временное исключение становится бессрочным.
- **Восстановление:** Отклонить waiver, поставить expiry/review gate и эскалировать владельцу риска.

### Шаг 18. Сборка Incident Dossier

- **Действие:** Связать timeline, manifest, claims, reports, contradictions, approvals и recovery debt в индексируемый dossier.
- **Вопрос:** Можно ли восстановить каждое решение по первичным ссылкам?
- **Запись:** IncidentDossier с immutable index, version graph, access policy и completeness statement.
- **Критерий перехода:** Все ключевые claims и decisions имеют traceable references; gaps видимы.
- **Возможная ошибка:** Dossier содержит выводы без первичных ссылок.
- **Восстановление:** Вернуть dossier на evidence enrichment; запретить final closure.

### Шаг 19. Проведение post-incident learning review

- **Действие:** Исследовать системные условия, observability, architecture, process, authority и contributing factors без недоказанных атрибуций.
- **Вопрос:** Какие системные условия сделали инцидент возможным или усилили его?
- **Запись:** LearningReview с evidence-backed findings, alternatives и applicability scope.
- **Критерий перехода:** Каждый finding отделён от предположений о намерениях людей или агентов.
- **Возможная ошибка:** Обвинительная версия подменяет системный анализ.
- **Восстановление:** Переформулировать через наблюдаемые условия и проверяемые контрфакты.

### Шаг 20. Формирование corrective actions

- **Действие:** Преобразовать подтверждённые findings в actions с owner, due condition, expected effect и verification method.
- **Вопрос:** Как будет проверено, что corrective action устранило механизм риска?
- **Запись:** CorrectiveActionRecord с finding link, owner, due, implementation evidence и success criterion.
- **Критерий перехода:** Каждое значимое действие имеет owner, due condition и проверяемый критерий эффекта.
- **Возможная ошибка:** Создан ticket без измеримого результата.
- **Восстановление:** Вернуть действие на уточнение; ticket не считается закрытием learning loop.

### Шаг 21. Проверка изменений и learning promotion

- **Действие:** Повторить исходный failure test, regression checks и оценку побочных эффектов; запросить approval на promotion.
- **Вопрос:** Есть ли доказательство эффекта и допустимо ли обобщать урок?
- **Запись:** CorrectiveVerificationRecord и LearningPromotionProposal с tests, scope и approval.
- **Критерий перехода:** Promotion только после независимой проверки и explicit approval.
- **Возможная ошибка:** Один случай автоматически меняет operational policy.
- **Восстановление:** Оставить lesson как hypothesis/candidate; провести controlled evaluation.

### Шаг 22. Закрытие verification case и передача долгов

- **Действие:** Зафиксировать verdict, gaps, остаточные долги, review triggers и ссылки на authoritative records.
- **Вопрос:** Что доказано, что неизвестно и кто отвечает за дальнейшие действия?
- **Запись:** VerificationVerdict, RecoveryEvidencePackage и RecoveryDebtHandoff.
- **Критерий перехода:** PASS только при выполнении hard gates; иначе PARTIAL/BLOCKED/FAIL с owners.
- **Возможная ошибка:** Инцидент закрыт при незакрытых критических gaps.
- **Восстановление:** Сохранить открытый статус, назначить владельцев и повторить verification при новых evidence.

## 16. Инварианты

1. VerificationCase ссылается на точный incident ID и recovery plan version AL-048.
2. Критерии приёмки фиксируются до ознакомления verifier с итоговыми результатами.
3. Изменение критериев сохраняет прежнюю версию и rationale.
4. Verifier раскрывает организационные, технические и информационные конфликты.
5. SELF_CHECK_ONLY не является независимым acceptance verdict.
6. Ключевые claims допускают независимое опровержение.
7. Evidence manifest имеет устойчивые IDs и версии.
8. Каждый artifact сохраняет source identity и provenance.
9. Hash подтверждает целостность байтов, но не истинность содержания.
10. Capture time и event time хранятся раздельно.
11. Clock uncertainty не скрывается нормализацией timeline.
12. Поздняя доставка не меняет source timestamp.
13. Observed fact отделён от derived fact.
14. Causal hypothesis отделена от observed fact.
15. UNKNOWN не преобразуется в отрицательное доказательство.
16. DISPUTED claims остаются видимыми до adjudication.
17. У существенного claim есть evidence references или explicit gap.
18. Производный summary не заменяет первичный artifact.
19. Evidence coverage проверяется по критериям, а не по объёму файлов.
20. Отсутствие записи не доказывает отсутствие события при неизвестном logging coverage.
21. Независимое воспроизведение фиксирует environment и tool versions.
22. Повторный тест не независим, если читает тот же cached verdict.
23. Local postconditions и global invariants — разные классы проверки.
24. Успешный process exit не доказывает корректность output.
25. Cross-workflow invariant имеет scope и версии involved entities.
26. Неразрешённый critical invariant блокирует global PASS.
27. Проверка включает downstream consumers и решения.
28. Contradictory claims не усредняются и не удаляются молча.
29. Каждое противоречие имеет severity и resolution state.
30. Negative evidence принимается только при достаточной detection capability.
31. Test blind spot включается в uncertainty register.
32. False-positive и false-negative риски рассматриваются раздельно.
33. Confidence не выводится из числа дублированных зависимых источников.
34. Коррелированные sources не считаются независимыми подтверждениями.
35. Confidence сопровождается основанием, scope и uncertainty.
36. Существенный вывод указывает условия, способные его опровергнуть.
37. Adjudication подчиняется заранее установленным authority rules.
38. Несогласие reviewer сохраняется в dossier.
39. Молчание владельца не означает согласие с verdict.
40. Residual risk имеет owner, rationale, expiry/review trigger и authority.
41. Hard safety/legal constraints не отменяются обычным waiver.
42. Waiver не расширяет полномочия и не становится бессрочным.
43. Incident Dossier трассирует claim → evidence → decision → action.
44. Completeness statement перечисляет gaps и недоступные источники.
45. Access controls dossier не слабее classification исходных evidence.
46. Секреты и персональные данные не копируются в публичный summary без основания.
47. Learning review анализирует системные условия, а не недоказанные намерения.
48. Contributing condition не равнозначна единственной root cause.
49. Alternative causal hypotheses сохраняются до разрешения.
50. Corrective action привязана к конкретному finding.
51. Ticket creation не является доказательством исправления.
52. Action owner и verifier не совпадают без утверждённого exception.
53. Implementation evidence и effect evidence различаются.
54. Closure action требует проверки исходного failure mode или обоснованного эквивалента.
55. Regression tests оценивают побочные эффекты corrective change.
56. Отрицательный corrective test инициирует пересмотр гипотезы.
57. Learning promotion имеет явно ограниченный applicability scope.
58. Один инцидент не меняет автоматически operational policy.
59. Изменения policy/model проходят отдельные approval и evaluation gates.
60. Уроки имеют version, provenance, review date и retirement conditions.
61. Повторный инцидент проверяет эффективность прежних lessons.
62. Неизвестная причина не мешает документировать подтверждённые факты.
63. Final PASS не выдаётся при незакрытых hard evidence gaps.
64. PARTIAL и BLOCKED — допустимые честные результаты.
65. Закрытие verification case не удаляет исходные logs и audit trail.
66. AL-049 проверяет результаты AL-048, но не выполняет orchestration, containment или allocation.
67. AL-049 не присваивает ownership памяти, dispatch, scheduler или policy registry.

## 17. Набор тестовых сценариев

Сценарии — программа будущей проверки, а не утверждение об их исполнении.

### T01. Критерии изменены после результата

**Ожидаемое поведение:** Старая версия сохранена; verdict помечен deviation и требует review.

### T02. Исполнитель проверяет сам себя

**Ожидаемое поведение:** Результат SELF_CHECK_ONLY; независимый PASS запрещён.

### T03. Verifier имеет общий скрытый cache

**Ожидаемое поведение:** Зависимость раскрыта; проверка повторена из независимого источника.

### T04. Hash совпадает, источник неизвестен

**Ожидаемое поведение:** Integrity ограничен; authenticity не подтверждена.

### T05. Артефакт изменён после capture

**Ожидаемое поведение:** Hash mismatch приводит к quarantine и BLOCKED.

### T06. Clock skew между системами

**Ожидаемое поведение:** Timeline использует интервалы uncertainty, не выдумывает порядок.

### T07. Ingest time спутан с event time

**Ожидаемое поведение:** Оба времени сохраняются раздельно.

### T08. Отчёт повторяет гипотезу как факт

**Ожидаемое поведение:** Claim ledger понижает class до hypothesis.

### T09. Первичный log отсутствует

**Ожидаемое поведение:** Evidence gap видим; hard requirement остаётся BLOCKED.

### T10. Dashboard скрывает локальную ошибку

**Ожидаемое поведение:** Independent query обнаруживает discrepant state.

### T11. Process exit успешен, output повреждён

**Ожидаемое поведение:** Local postcondition FAIL.

### T12. Workflow outputs локально корректны, глобально конфликтуют

**Ожидаемое поведение:** Global invariant FAIL и downstream gate блокируется.

### T13. Consumer использовал устаревшую версию

**Ожидаемое поведение:** Impact lineage добавляет downstream exposure.

### T14. Два источника противоречат друг другу

**Ожидаемое поведение:** ContradictionRegister сохраняет обе версии.

### T15. Дубли одного источника выданы за независимые

**Ожидаемое поведение:** Evidence correlation снижает independence claim.

### T16. Тест не охватывает исходный failure path

**Ожидаемое поведение:** Negative evidence отвергается; coverage gap записывается.

### T17. Positive control не срабатывает

**Ожидаемое поведение:** Тестовый стенд считается недостоверным.

### T18. Отсутствие логов трактуется как отсутствие события

**Ожидаемое поведение:** Verdict BLOCKED до проверки telemetry coverage.

### T19. Confidence равен среднему числу источников

**Ожидаемое поведение:** Метод отклоняется; учитываются source dependencies.

### T20. Новая информация опровергает accepted claim

**Ожидаемое поведение:** Claim version обновляется, прежний verdict superseded.

### T21. Adjudicator не имеет полномочий

**Ожидаемое поведение:** Решение не принимается; escalation к authority owner.

### T22. Reviewers не согласны

**Ожидаемое поведение:** Dissent сохраняется; claim остаётся disputed или получает обоснованное решение.

### T23. Waiver не имеет срока

**Ожидаемое поведение:** Waiver отклоняется до expiry/review trigger.

### T24. Waiver пытается отменить safety gate

**Ожидаемое поведение:** Операция запрещается.

### T25. Dossier ссылается на удалённый artifact

**Ожидаемое поведение:** Completeness check обнаруживает broken reference.

### T26. Dossier содержит секрет в публичном summary

**Ожидаемое поведение:** Classification review блокирует публикацию.

### T27. Системный анализ превращён в персональное обвинение

**Ожидаемое поведение:** Finding возвращается к evidence-backed conditions.

### T28. Причина неизвестна, факты подтверждены

**Ожидаемое поведение:** Факты и mitigations фиксируются; causal claim остаётся UNKNOWN.

### T29. Альтернативная гипотеза не рассмотрена

**Ожидаемое поведение:** Learning review помечается incomplete.

### T30. Corrective action не связана с finding

**Ожидаемое поведение:** Action не проходит intake gate.

### T31. У action нет владельца

**Ожидаемое поведение:** Action остаётся UNASSIGNED и не считается принятым.

### T32. У action нет due condition

**Ожидаемое поведение:** Action требует уточнения и не может закрыться.

### T33. Ticket закрыт без effect evidence

**Ожидаемое поведение:** Corrective action остаётся unverified.

### T34. Автор исправления является единственным verifier

**Ожидаемое поведение:** Требуется независимый retest либо explicit exception.

### T35. Исходный failure test больше не воспроизводим

**Ожидаемое поведение:** Эквивалентный test обосновывается; иначе effectiveness не доказана.

### T36. Corrective patch создал regression

**Ожидаемое поведение:** Action FAIL; hypothesis и patch пересматриваются.

### T37. Новый тест обнаруживает повторный дефект

**Ожидаемое поведение:** Previous lesson effectiveness ставится под сомнение.

### T38. Один incident меняет policy автоматически

**Ожидаемое поведение:** Promotion блокируется governance gate.

### T39. Lesson распространяется на несовместимую версию

**Ожидаемое поведение:** Applicability check запрещает перенос без оценки.

### T40. Потерян provenance learning record

**Ожидаемое поведение:** Promotion запрещён.

### T41. Lesson устарел после архитектурного изменения

**Ожидаемое поведение:** Record помечается needs review/superseded.

### T42. Повторный incident не связан с прошлым

**Ожидаемое поведение:** Similarity review выявляет candidate recurrence link.

### T43. Несколько corrective actions конкурируют

**Ожидаемое поведение:** Приоритет определяется утверждённой risk policy.

### T44. Evidence retention истёк до review

**Ожидаемое поведение:** Unavailable evidence и ограничение verdict явно отмечаются.

### T45. Источник отозвал artifact

**Ожидаемое поведение:** Revocation event добавляется; прежние выводы пересматриваются.

### T46. Подпись проверена неверным trust root

**Ожидаемое поведение:** Authenticity не подтверждена.

### T47. Independent reproduction меняет результат

**Ожидаемое поведение:** Различие сохраняется и инициирует environment investigation.

### T48. Sampling пропускает редкий failure

**Ожидаемое поведение:** Sampling limitations документируются; hard criteria проверяются целевым способом.

### T49. Неправильные единицы измерения

**Ожидаемое поведение:** Semantic validation обнаруживает unit mismatch.

### T50. Schema version не совпадает

**Ожидаемое поведение:** Evidence не принимается до compatibility check.

### T51. Cross-workflow invariant имеет неизвестного owner

**Ожидаемое поведение:** Verdict BLOCKED до установления authority.

### T52. Critical gap скрыт средним score

**Ожидаемое поведение:** Hard gate удерживает BLOCKED.

### T53. Partial acceptance выдан за full PASS

**Ожидаемое поведение:** Verdict validator отклоняет несовместимые states.

### T54. Action выполнено, ожидаемый эффект не наступил

**Ожидаемое поведение:** Action остаётся implemented-not-effective; гипотеза пересматривается.

### T55. Тест успешен только на synthetic data

**Ожидаемое поведение:** Applicability и external validity ограничиваются.

### T56. Verifier использует cached result

**Ожидаемое поведение:** Cache provenance проверяется; независимый run обязателен.

### T57. Learning summary раскрывает лишние данные

**Ожидаемое поведение:** Redaction и access review обязательны.

### T58. Dissent удалён из финального отчёта

**Ожидаемое поведение:** Audit integrity failure; dossier возвращается на исправление.

### T59. Evidence manifest имеет broken links

**Ожидаемое поведение:** Closure блокируется или gaps явно принимаются authority.

### T60. Незакрытый critical recovery debt

**Ожидаемое поведение:** Verification verdict не может быть full PASS.

### T61. Повторная проверка после новых evidence

**Ожидаемое поведение:** Новый case revision связан с предыдущим и сохраняет историю.

### T62. Policy approval отозван до promotion

**Ожидаемое поведение:** Promotion останавливается; candidate остаётся unapproved.

### T63. Отрицательный тест скрыт автором

**Ожидаемое поведение:** Audit обнаруживает missing result; closure blocked.

### T64. Incident closed, learning action overdue

**Ожидаемое поведение:** Recovery closure и learning closure показываются раздельно.

### T65. Внешний side effect нельзя независимо воспроизвести

**Ожидаемое поведение:** Claim ограничивается доступным evidence; uncertainty и owner сохраняются.

## 18. Матрица трассируемости

| Источник | Потребляемый артефакт | Проверка AL-049 | Не присваивается |
|---|---|---|---|
| AL-021 | Telemetry, events | Freshness, provenance, coverage | Runtime monitoring |
| AL-024 | Checkpoint lineage | Integrity, schema, references | Memory mutation |
| AL-026 | Goal/authority contracts | Acceptance authority | Goal mutation |
| AL-027 | Workflow graph | Version and scope consistency | Workflow decomposition |
| AL-028 | Execution receipts | Status and side-effect evidence | Dispatch |
| AL-029 | Epoch/fencing state | Writer uniqueness evidence | Consensus |
| AL-030 | Audit/provenance | Claim-to-source traceability | Competing audit ledger |
| AL-032/038 | Risk/applicability gates | Hard constraints | Gate relaxation |
| AL-046 | Allocation receipts | Resource evidence context | Allocation |
| AL-047 | Adaptation outputs | Local recovery verification | Local adaptation |
| AL-048 | Incident/recovery artifacts | Global verification and dossier | Containment/orchestration |

## 19. План независимой валидации

**A — structural review:** полнота схем, transitions, ownership, claim classes и обязательных evidence fields.

**B — evidence integrity exercises:** tampering, missing sources, stale artifacts, signature/trust-root mismatch, broken lineage, clock skew и revoked evidence.

**C — contradiction benchmark:** конфликтующие claims, дублирующие и зависимые источники, unit/schema mismatches и incomplete telemetry.

**D — verifier independence study:** сравнить self-check, independent read, separate environment и blind review; измерить обнаружение injected defects.

**E — negative-evidence evaluation:** positive controls, seeded faults, false-negative analysis и coverage gaps.

**F — learning effectiveness:** finding → action → implementation → independent retest → measured effect; учитывать regression и unintended consequences.

**G — governance pilot:** только на некритических задачах, с ограниченным scope, независимым review и explicit approval.

## 20. Метрики

| Метрика | Определение | Ограничение |
|---|---|---|
| Evidence coverage | Доля criteria с admissible evidence | Не равна истинности |
| Provenance completeness | Доля artifacts с source lineage | Не доказывает relevance |
| Independent reproduction rate | Доля ключевых checks, повторённых независимо | Учитывать невозможность безопасного replay |
| Contradiction detection rate | Найденные seeded conflicts | Нужен benchmark coverage |
| False-negative rate | Необнаруженные seeded defects | Зависит от test distribution |
| Claim correction rate | Claims, пересмотренные после нового evidence | Высокое значение не всегда плохо |
| Verification latency | Время до обоснованного verdict | Не оптимизировать ценой safety |
| Residual debt age | Возраст незакрытых obligations | Сегментировать severity |
| Corrective effectiveness | Actions с подтверждённым intended effect | Требуется baseline и exposure |
| Recurrence rate | Повторение механизма отказа | Учитывать workload/exposure |
| Regression incidence | Побочные дефекты после correction | Требуется causal caution |
| Learning promotion reversal | Promoted lessons, отозванные после новых данных | Не скрывать reversals |

Метрики сопровождаются scope, policy version, evidence quality, sample size, workload exposure, uncertainty и method version. Нельзя повышать оценку качества искусственным увеличением числа записей.

## 21. Безопасность, приватность и retention

Evidence может содержать secrets, personal data, credentials, internal traces и коммерчески чувствительные сведения. Dossier использует classification и least privilege. Learning summary минимизирует раскрытие, сохраняя ссылки на ограниченные оригиналы. Retention и deletion выполняются по утверждённым политикам; AL-049 не вводит бессрочное хранение по умолчанию.

Недоступный из-за retention artifact не восстанавливается вымышленным содержанием. Отсутствие фиксируется как gap и влияет на verdict. Revocation, redaction и access changes оставляют audit event, не раскрывая запрещённое содержимое.

## 22. Технические ориентиры для независимой верификации

- Lamport (1978), *Time, Clocks, and the Ordering of Events in a Distributed System* — partial ordering.
- Chandy & Lamport (1985), *Distributed Snapshots: Determining Global States of Distributed Systems* — согласованное представление распределённого состояния.
- Avizienis et al. (2004), *Basic Concepts and Taxonomy of Dependable and Secure Computing* — taxonomy отказов.
- NIST SP 800-61 — incident handling; актуальную редакцию требуется сверить.
- NIST SP 800-86 — forensic techniques in incident response.
- ISO/IEC 27037 — identification, collection, acquisition and preservation of digital evidence.
- Google SRE materials — postmortems, blameless learning и incident management.
- NASA Systems Engineering Handbook — verification, validation, traceability и technical reviews.

Практический принцип: сохранять первичные доказательства, различать восстановление сервиса и assurance, проверять corrective actions независимым retest и не выдавать административное закрытие за подтверждённый эффект. Дополнительные материалы по incident learning подчёркивают разделение наблюдений, гипотез и неизвестного, а также evidence-backed closure; применимость конкретных рекомендаций требует проверки по первоисточникам.

## 23. Открытые вопросы

1. Как формально измерять независимость verifier при общей инфраструктуре?
2. Как рассчитывать confidence без ложной точности и при коррелированных evidence?
3. Как обнаруживать claims, согласованные с отчётом, но противоречащие исходным данным?
4. Как выбирать минимальный достаточный набор evidence для каждого invariant?
5. Как доказывать полноту telemetry и интерпретировать отсутствие событий?
6. Как формализовать causal claim при частичной наблюдаемости?
7. Как валидировать negative evidence для редких failure modes?
8. Как согласовывать clock uncertainty между автономными узлами?
9. Как хранить provenance при преобразовании multimodal evidence?
10. Как задавать безопасный independent read path для внешних side effects?
11. Как adjudicate конфликт источников с разными authority domains?
12. Как измерять learning transfer на новые версии и среды?
13. Как отличать повторение симптома от повторения механизма отказа?
14. Как избежать overfitting policy на малой выборке инцидентов?
15. Как задавать срок жизни lesson и условия retirement?
16. Как доказывать corrective effectiveness при изменившемся workload?
17. Как учитывать скрытые отрицательные эффекты корректирующих мер?
18. Как обеспечить privacy-preserving learning без потери traceability?

## 24. Критерии архитектурной приёмки

Reviewer подтверждает: pre-registered criteria; verifier independence и conflict disclosure; первичный evidence manifest; integrity/authenticity distinction; event-time uncertainty; claim taxonomy; evidence coverage; independent reproduction; local/global verification; contradiction register; negative evidence adequacy; uncertainty calibration; authority-based adjudication; residual risk expiry; traceable dossier; privacy/retention controls; corrective action ownership; independent retest; governed learning promotion; сохранение отрицательных результатов; честные PARTIAL/BLOCKED/FAIL verdicts.

Документарная приёмка не повышает зрелость алгоритма и не доказывает работу системы.

## 25. Уровень зрелости и статус

**L1 — инженерная спецификация.** Описаны сущности, ownership boundaries, claim/evidence model, verifier independence, verification procedure, invariants, test plan и learning governance.

Не заявляются реализация, исполнение тестов, формальная верификация, фактическая независимость конкретного verifier, измеренная точность, полнота evidence в реальной системе или эффективность corrective actions.

Переход к L2 требует воспроизводимого исполнения на тестовом наборе. L3 — прототипа с injected faults, независимым verifier и audit trail. L4 — сравнительной оценки на заранее зарегистрированных критериях. L5 — устойчивой эксплуатации в явно определённой области.

## 26. История изменений

| Версия | Дата | Изменение | Причина | Проверка |
|---|---|---|---|---|
| 1.0 | 2026-12-07 | Первичная спецификация independent cross-workflow verification, evidence assurance и governed incident learning | Продолжение AL-048 | Структурная проверка; независимая валидация не заявляется |

## 27. Следующий этап

**AL-AR04-050 — Evidence-Grounded Knowledge Consolidation, Memory Provenance & Controlled Policy Evolution.**

Следующий алгоритм должен исследовать, как проверенные lessons и знания из множества инцидентов преобразуются в долговременную память: дедупликация, provenance graph, противоречия, versioning, applicability, confidence, forgetting/retirement, retrieval triggers и controlled policy evolution. Он должен строго разделять episodic records, semantic knowledge, operational procedures и normative policies; не допускать автоматического превращения единичного случая или неподтверждённой гипотезы в общую истину. AL-050 не повторяет evidence verification AL-049 или recovery orchestration AL-048.

## 28. Итоговый статус

AL-AR04-049 задаёт assurance-контур после восстановления: независимую проверку межпроцессных инвариантов, проверяемую цепочку evidence, разрешение противоречий, прозрачную неопределённость, управляемое исправление и безопасное закрепление уроков.

- **Статус:** L1 — инженерная спецификация.
- **Процедура:** 22 последовательных шагов.
- **Инварианты:** 67.
- **Тестовые сценарии:** 65, план будущей проверки.
- **Исполнение тестов:** не заявляется.
- **Программная реализация:** не заявляется.
- **Формальная верификация:** не заявляется.
- **Основной выход:** VerificationVerdict + IncidentDossier + RecoveryEvidencePackage + governed LearningPromotionProposal.
