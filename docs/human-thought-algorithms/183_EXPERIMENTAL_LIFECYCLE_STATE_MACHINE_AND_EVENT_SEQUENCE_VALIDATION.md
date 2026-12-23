# AL-183 — Детерминированная модель состояний эксперимента и проверка последовательности событий

**Статус:** L1 deterministic PHP reference implementation; локальное выполнение не подтверждено.  
**Вход:** неизменяемая последовательность событий AL-182.  
**Выход:** восстановленное состояние эксперимента, перечень нарушений, предупреждений и незавершённых обязательств.  
**Запрет:** алгоритм не запускает оборудование, не выдаёт разрешения, не исправляет события и не меняет статус гипотез.

## 1. Задача и отличие от AL-182

AL-182 отвечает: «Какие события были зарегистрированы и согласуется ли их последовательность с локальной hash chain?» AL-183 отвечает: «Допустима ли последовательность этих событий по заранее заданным правилам процесса и какое состояние из неё следует?»

Hash-chain integrity и state-machine validity — независимые оси. Цепочка может быть криптографически согласованной, но содержать невозможную последовательность (например, RUN_STARTED без протокола или зарегистрированного разрешения). И наоборот, логически допустимая последовательность может храниться в повреждённой цепочке. Перед AL-183 вызывающая сторона обязана проверить AL-182; AL-183 самостоятельно не объявляет хэш-цепочку достоверной.

## 2. Принципы

1. **Replay, no mutation:** состояние вычисляется повторным проигрыванием событий по sequence; исходные события не меняются.
2. **Sequence is the local order:** для порядка событий внутри одного журнала используется sequence, а не сравнение wall-clock timestamp. Разные часы и источники времени могут расходиться.
3. **Explicit transitions:** переход разрешён только при наличии всех требуемых предшествующих событий и payload.
4. **No implicit authorization:** регистрация эксперимента или фиксация протокола не является разрешением на исполнение.
5. **Authorization is evidence, not power:** AUTHORIZATION_RECORDED документирует внешнее решение; AL-183 только проверяет запись и не предоставляет доступ к оборудованию.
6. **Protocol pinning:** версия протокола, зафиксированная в PROTOCOL_FROZEN, должна совпадать с версией из EXPERIMENT_REGISTERED.
7. **Run isolation:** каждый запуск связан с отдельным run_id; наблюдения и измерения не смешиваются между запусками.
8. **No terminal ambiguity:** один запуск может закончиться ровно одним терминальным событием: RUN_COMPLETED или RUN_ABORTED.
9. **No post-terminal acquisition:** измерения, наблюдения, действия и отклонения после завершения/прерывания запуска запрещены.
10. **Analysis after run:** ANALYSIS_EXECUTED разрешён только для завершённого RUN_COMPLETED запуска и должен перечислить входные artifact IDs.
11. **Classification after analysis:** RESULT_CLASSIFIED должен ссылаться на существующее событие анализа того же run_id.
12. **Review after result:** HYPOTHESIS_REVIEW_REQUESTED требует классифицированный результат.
13. **Review decisions:** REVIEW_DECISION_RECORDED требует открытый запрос пересмотра; повторное закрытие одного запроса запрещено.
14. **Dependency recheck:** DEPENDENCY_RECHECK_REQUESTED требует завершённого review decision и не изменяет зависимые знания.
15. **Correction by reference:** CORRECTION_APPENDED может ссылаться только на более раннее существующее событие; исходное событие остаётся частью истории.
16. **No result promotion:** ни одна последовательность не делает гипотезу каноническим фактом автоматически.
17. **Fail closed:** неизвестный event type, неполный payload, повторный event_id, нарушение порядка или неизвестный run_id создают violation; алгоритм не угадывает намерение автора.
18. **Warnings are not violations:** несогласованность occurred_at/recorded_at с sequence отмечается как предупреждение, но не меняет порядок replay.
19. **Partial histories:** отсутствие терминального события означает RUN_IN_PROGRESS_OR_INCOMPLETE, а не автоматически ошибку.
20. **Projection is versioned:** отчёт включает версию AL-183 и правила, использованные для replay.

## 3. Состояния

### 3.1 Состояние эксперимента

- REGISTERED — существует единственное первое событие EXPERIMENT_REGISTERED.
- PROTOCOL_FROZEN — точная версия протокола зафиксирована.
- APPROVAL_EVIDENCE_RECORDED — есть хотя бы одна запись APPROVED; это запись о внешнем решении, а не разрешение, выданное IThink.
- IN_PROGRESS — существует хотя бы один активный run.
- PARTIALLY_COMPLETED — есть завершённые/прерванные run и/или ещё активные run.
- COMPLETED — есть хотя бы один завершённый run, нет активных run, и review не открыт.
- REVIEWED — есть завершённый run, нет активных run, все открытые review закрыты хотя бы одним решением.
- ABORTED_ONLY — все начатые run прерваны, ни один не завершён, активных нет.
- REVIEW_PENDING — открыт запрос пересмотра гипотезы.
- INVALID_SEQUENCE — есть хотя бы одно нарушение перехода/структуры.

COMPLETED описывает состояние зарегистрированных запусков, а не успешность научной гипотезы. REVIEWED не означает «гипотеза подтверждена».

### 3.2 Состояние запуска

NOT_STARTED → RUNNING → ровно одно из COMPLETED или ABORTED. После терминального состояния запуск не возвращается в RUNNING. Повторный запуск требует нового run_id и новой допустимой записи авторизации, привязанной к этому run_id.

## 4. Контракты событий L1

### 4.1 EXPERIMENT_REGISTERED

Первое событие sequence=1. Payload содержит hypothesis_ref и protocol_ref, каждый с id и version.

### 4.2 PROTOCOL_FROZEN

Payload: protocol_ref {id, version}; protocol_digest — SHA-256 из 64 hex символов. Точная версия должна совпасть с EXPERIMENT_REGISTERED. Повторная фиксация запрещена.

### 4.3 AUTHORIZATION_RECORDED

Payload: authorization_id; decision = APPROVED или DENIED; run_id; protocol_ref {id, version}; scope — непустая строка; valid_from — ISO-8601 с timezone; valid_until — ISO-8601 с timezone или null.

Только APPROVED может удовлетворить prerequisite для запуска. DENIED сохраняется как отказ. Временная валидность проверяется по occurred_at события RUN_STARTED; текущее системное время не используется. Если valid_until раньше старта или valid_from позже старта — запуск не авторизован. Actor события — субъект, документирующий решение; криптографическое удостоверение полномочий находится вне AL-183.

### 4.4 RUN_STARTED

Payload: run_id; authorization_id. Требуется замороженный протокол и ранее зарегистрированная APPROVED авторизация с теми же run_id и protocol_ref. run_id уникален в эксперименте.

### 4.5 События внутри запуска

ACTION_RECORDED, DEVIATION_RECORDED, OBSERVATION_CAPTURED, MEASUREMENT_CAPTURED, RAW_ARTIFACT_REGISTERED требуют run_id активного запуска.

Каждое DEVIATION_RECORDED создаёт незакрытое обязательство оценки. До завершения запуска требуется отдельное DEVIATION_ASSESSMENT_RECORDED с run_id, deviation_event_id, assessment_status, rationale и reviewer_id. Допустимые статусы: ASSESSED_NO_MATERIAL_IMPACT, ASSESSED_WITH_LIMITATION, INVALIDATES_RUN, UNRESOLVED. UNRESOLVED оставляет обязательство открытым и допускает последующее повторное DEVIATION_ASSESSMENT_RECORDED с финальным статусом; финальный статус нельзя переписать повторной оценкой. INVALIDATES_RUN запрещает RUN_COMPLETED, после чего запуск должен быть прерван или обработан отдельной процедурой. RUN_COMPLETED запрещён, пока хотя бы одно отклонение не оценено. Наличие формальной оценки не означает, что она научно обоснована.

### 4.6 RUN_COMPLETED / RUN_ABORTED

Требуют run_id активного запуска. RUN_ABORTED требует непустой abort_reason. После терминального события acquisition events для этого run_id запрещены.

### 4.7 ANALYSIS_EXECUTED

Payload: run_id; analysis_id; analysis_version; input_artifact_ids — непустой список уникальных ID артефактов, ранее зарегистрированных в том же run_id. Требуется RUN_COMPLETED. В L1 все входные artifact IDs должны быть известны в истории этого запуска. Производные артефакты должны регистрироваться с ролью, отличающей derived output; отдельный DERIVED_ARTIFACT_REGISTERED остаётся будущим расширением AL-182.

### 4.8 RESULT_CLASSIFIED

Payload: run_id; analysis_event_id; classification из SUPPORTS, CONTRADICTS, INCONCLUSIVE, CONFOUNDED, OUT_OF_SCOPE, MEASUREMENT_FAILURE, NOT_OBSERVED, NEUTRAL; uncertainty — непустое описание; limitations — массив строк. Требуется ANALYSIS_EXECUTED для того же run_id.

### 4.9 HYPOTHESIS_REVIEW_REQUESTED

Payload: review_request_id; hypothesis_ref; result_event_ids — непустой список существующих RESULT_CLASSIFIED event IDs. Требуется хотя бы один классифицированный результат.

### 4.10 REVIEW_DECISION_RECORDED

Payload: review_request_id; decision из RETAIN_AS_HYPOTHESIS, REVISE, REJECT, INSUFFICIENT_EVIDENCE; rationale; reviewer_id. Требуется ранее открытый review request. Решение не изменяет каноническую базу фактов.

### 4.11 DEPENDENCY_RECHECK_REQUESTED

Payload: review_request_id; root_hypothesis_ref; reason. Требуется закрытый review request. Запрос лишь сигнализирует KnowledgeDependencyImpactAnalyzer о необходимости повторной проверки зависимостей.

### 4.12 CORRECTION_APPENDED

Payload: corrects_event_id; correction_reason; corrected_fields — непустой список. Целевое событие должно существовать раньше correction. L1 не переписывает результат replay задним числом и не удаляет исходное событие.

### 4.13 События без state transition

REPLICATION_LINKED, DATA_WITHDRAWAL_RECORDED, HYPOTHESIS_VERSION_SUPERSEDED распознаются, но не меняют жизненный цикл запуска; payload-level semantic validation для них остаётся будущей задачей. Неизвестные event types не принимаются.

## 5. Алгоритм replay

1. Получить массив событий AL-182 в порядке sequence.
2. Отклонить пустую историю, не-объекты, не-монотонные sequence, повторные event_id и разные experiment_id.
3. Проверить, что первое событие — EXPERIMENT_REGISTERED и sequence=1.
4. Извлечь исходные hypothesis_ref и protocol_ref.
5. Создать пустые коллекции frozen protocol, authorizations, runs, artifacts, analyses, results, review requests, corrections.
6. Для каждого события по sequence проверить общий envelope и event-specific payload.
7. До применения события проверить prerequisites на уже обработанных событиях; forward references запрещены.
8. Применить только разрешённый переход к проекции состояния.
9. При нарушении добавить структурированный violation: code, sequence, event_id, event_type, message, related_event_ids.
10. Продолжить диагностический replay; нарушившее событие не меняет state.
11. После replay вывести run states, active run IDs, counts, open review requests, pending deviation assessments, unreferenced artifacts и warnings.
12. Если violations не пусты — AL183_SEQUENCE_INVALID; иначе AL183_STATE_VALID.
13. Всегда вернуть authorization_granted=false, experiment_executed=false, hypothesis_promoted=false.
14. Не использовать текущую системную дату для вычисления истечения разрешения; сравнивать только timestamp RUN_STARTED с valid_from/valid_until.
15. Для аудита сохранять AL183_VERSION, experiment_id, input_event_count, input_last_sequence, source_head_hash, status, violations и warnings. Вызывающая сторона передаёт head hash только после успешной проверки AL-182; AL-183 проверяет его формат, но не пересчитывает hash chain.

## 6. Временная семантика

PROV constraints описывает event ordering отдельно от wall-clock timestamps; часы разных систем могут быть несинхронизированы. AL-183 использует sequence как локальный порядок replay. Timestamp разрешения сравнивается с occurred_at соответствующего RUN_STARTED только для проверки declared validity window. Это не доказывает синхронизацию часов и не переставляет события. Несогласованность временных меток добавляет warning TIMESTAMP_ORDER_CONFLICT.

## 7. Выходная модель

status; experiment_id; state; protocol_frozen; approved_authorization_count; run_states; active_run_ids; completed_run_ids; aborted_run_ids; analysis_count; result_count; open_review_request_ids; closed_review_request_ids; pending_deviation_run_ids; invalidated_run_ids; violations[]; warnings[]; source_event_count; source_last_sequence; source_head_hash (optional SHA-256 reference to the AL-182 head already verified by the caller); authorization_granted=false; experiment_executed=false; hypothesis_promoted=false.

Каждое violation содержит code, sequence, event_id, event_type, message и related_event_ids. Каждое warning содержит code, sequence и explanatory message.

PHP API: ExperimentalStateProjector::project(array $events, ?string $sourceHeadHash = null). sourceHeadHash — необязательный SHA-256 head hash, который вызывающая сторона передаёт после успешного AL-182 integrity check; он связывает проекцию с точной версией журнала, но сам не проверяется как цепочка.

## 8. Сложность и воспроизводимость

Один проход по N событиям. Словари по event_id, run_id, authorization_id, artifact_id и review_request_id дают ожидаемую O(N) сложность и O(N) память. Никакой случайности, сетевого доступа, внешнего времени или LLM-вызовов.

## 9. Интеграция

AL-182 — источник событий и хэшированная последовательность. AL-181 — аудит готовности протокола. AL-183 — replay и проверка state transitions. AL-75 / AL-195-A41 — lineage артефактов; L1 проверяет только зарегистрированные в запуске IDs. AL-154 / AL-181 — пересмотр конкурирующих гипотез и результатов. KnowledgeDependencyImpactAnalyzer получает сигнал повторной проверки, но не запускается автоматически.

AL-183 не дублирует hash-chain verification, гипотезный registry, dependency graph или систему выдачи реальных разрешений. AL-184 может отдельно проверять все artifact_refs, включая производные результаты, но L1 AL-183 по-прежнему принимает как run-local acquisition inputs только артефакты, зарегистрированные RAW_ARTIFACT_REGISTERED. До отдельного расширения AL-182/AL-183 производные артефакты не становятся автоматически допустимыми входами последующего анализа. См. [AL-184](184_ARTIFACT_BYTE_INTEGRITY_AND_PROVENANCE_VERIFICATION.md).

## 10. Условия завершённости

L1 не считается проверенным, пока не выполнены PHP syntax checks, focused test, общий php tests/run.php, сценарии duplicate/reordered/missing events, unauthorized start, expired/future authorization, multiple isolated runs, terminal transition, analysis/result ordering, correction links и deterministic replay. GitHub Actions не запускается без отдельного разрешения.

## 11. Ограничения

L1 не валидирует подписи разрешений, не устанавливает компетентность подписанта, не проверяет реальный физический запуск, не валидирует полный PROV документ, не проверяет наличие байтов артефакта по locator и не интерпретирует научную силу результата. Корректная последовательность событий — необходимое условие аудируемости, но не доказательство корректного эксперимента.
