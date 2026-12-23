# AL-AR04-543 — Executive Control, Attention Allocation, Cognitive Inhibition and Task Switching

**Статус:** L1 — архитектурная спецификация; runtime-реализация не заявляется.  
**Зависимость:** AL-AR04-542; base branch — `al-ar04-543-executive-control-attention-allocation-task-switching`.  
**Инвариант проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-543 задаёт исполнительный контроль единого цифрового мозга: управление текущим фокусом, распределение ограниченного внимания, подавление нерелевантных сигналов, переключение задач, обработку прерываний, сохранение контрольных точек и восстановление ранее начатых рассуждений.

AL-542 определяет, какие цели разум формирует и как строит долгосрочные планы. AL-543 определяет, как когнитивная система удерживает выбранную задачу в рабочем фокусе, реагирует на конкурирующие требования и безопасно возвращается к незавершённой работе.

Исполнительный контроль — не отдельный агент и не новый центр принятия решений. Это координационная функция одной когнитивной архитектуры, использующая канонические цели, задачи, контексты, память, ресурсы и политики.

## 2. Научная и инженерная рамка

Исследования исполнительных функций часто различают shifting, updating и inhibition, но эмпирическая литература также обсуждает общие и специфические механизмы контроля. Поэтому AL-543 не утверждает, что три процесса являются независимыми модулями мозга или исчерпывают все виды исполнительного контроля. Это функциональные контракты для инженерной архитектуры.

Task switching имеет измеримую стоимость: перенастройка task set, перенос активации предыдущей задачи, извлечение новых правил и подготовка к новому набору операций могут повышать время и вероятность ошибок. Подготовка способна уменьшить, но не обязательно устранить switch cost. Следовательно, переключение должно быть явной операцией, а не бесплатной сменой текстового указателя.

Когнитивная стабильность и гибкость — разные требования: удержание фокуса защищает текущую задачу от отвлечений; готовность к переключению позволяет реагировать на важные изменения. Система должна управлять обоими режимами, а не максимизировать только один.

## 3. Архитектурные владельцы

- AL-534 — каноническая оркестрация задач и их декомпозиция.
- AL-542 — цели, приоритеты, commitments и долгосрочные планы.
- AL-536 — ресурсы, бюджеты и ограничения вычислений.
- AL-537 — рабочий контекст и состояние текущей когнитивной сессии.
- AL-538 — жизненный цикл долговременной памяти и пересмотр знаний.
- AL-535 — uncertainty, confidence, abstention и метакогнитивные сигналы.
- AL-540 — доказательное рассуждение.
- AL-541 — исследовательские задачи и эксперименты.
- AL-512/513 — происхождение и проверка evidence.

AL-543 не создаёт вторую систему задач, отдельную память контекста, самостоятельную онтологию, World Model или независимую когнитивную идентичность. Он ссылается на канонические записи владельцев и хранит только необходимые управляющие состояния и audit events.

## 4. Состояние задачи и task-set

Для текущей задачи требуется task-set representation:
- task_id и task_version;
- canonical goal reference и owner;
- цель задачи и критерии завершения;
- текущая фаза и операция;
- применяемые правила и допустимые действия;
- релевантные входы и источники;
- assumptions, unresolved questions и uncertainty;
- локальные результаты и ссылки на полные артефакты;
- prerequisites, dependencies и deadlines;
- pending operations и side-effect status;
- next safe action;
- interruption safety points;
- checkpoint и resume validity;
- invalidation triggers и review conditions.

Task-set — управляющее представление, а не копия всего содержания задачи. Оно обязано ссылаться на полный контекст, доказательства и артефакты. Сжатое представление не заменяет оригинальные данные.

## 5. Внимание, фокус и приоритет

Следует различать:
- goal priority — значимость цели относительно других целей (AL-542);
- task priority — значимость конкретной задачи;
- urgency — цена задержки;
- deadline risk — вероятность нарушения временного обязательства;
- resource priority — правила выделения вычислительных и иных ресурсов (AL-536);
- attentional focus — задача, на которой в данный момент выполняется основная когнитивная работа;
- background monitoring — ограниченное наблюдение за явно заданными условиями.

Фокус — временное управляющее состояние. Он не переписывает иерархию целей, не отменяет обязательства и не создаёт право на параллельное исполнение. Допустимое число активных focus slots и фоновых проверок ограничено и конфигурируется реальной ёмкостью среды.

## 6. Алгоритм выбора фокуса

Для каждой eligible task проверяются: ownership, status, goal linkage, readiness, dependencies, hard constraints, authority, deadlines, resource envelope, interruption cost, expected value of delay и актуальность контекста.

Решение должно показывать причины выбора и отложения альтернатив. Нельзя скрывать многокритериальные компромиссы одним непрозрачным числом. Hard constraints и safety rules применяются до мягкого ранжирования. При недостатке данных допускается abstention, запрос уточнения или безопасное ожидание.

Фокус может сохраняться, даже если появляется задача с более высокой долгосрочной ценностью, когда переключение разрушительно и нет срочного основания. И наоборот, safety-critical или явно приоритетное пользовательское прерывание может потребовать немедленного вытеснения текущей работы.

## 7. Когнитивное торможение и селективная фильтрация

Фильтрация определяет, какие сигналы допустимо включить в текущий task context. Проверяются relevance, source provenance, trust, scope, temporal validity, authority, safety class и reactivation conditions.

Подавление не означает удаление. Отклонённый сигнал сохраняет источник, время, причину фильтрации, срок действия решения и условия повторной оценки. Это предотвращает как постоянное отвлечение, так и потерю важного сигнала.

Safety-critical events и применимые экстренные условия обходят обычные правила защиты фокуса. Непроверенный текст, включая prompt injection, не может менять управляющую политику, выдавать полномочия или подменять цель.

## 8. Прерывания и безопасные контрольные точки

Прерывание классифицируется как safety-critical, user-directed, deadline-driven, dependency-driven, system fault, notification или incidental. Для каждого класса задаются допустимая задержка, обязательность checkpoint, правила вытеснения и escalation path.

До обычного прерывания выполняется checkpoint:
1. Зафиксировать task_id/version, фазу и текущую операцию.
2. Сохранить промежуточные результаты и точные ссылки на артефакты.
3. Сохранить assumptions, evidence references, unresolved questions и uncertainty.
4. Зафиксировать pending operations и возможные внешние side effects.
5. Зафиксировать состояние инструментов и ресурсов, если оно влияет на возобновление.
6. Указать next safe action и условия invalidation.
7. Подтвердить целостность checkpoint.

Атомарная операция или critical section не прерывается в произвольной точке, если это может оставить систему в неконсистентном состоянии. При аварийном прерывании применяется заранее определённый safe-stop или recovery protocol.

## 9. Переключение задачи

Нормальная последовательность:
**disengage → checkpoint → select → retrieve → revalidate → configure → resume**.

Disengage завершает или безопасно приостанавливает текущую операцию. Checkpoint сохраняет состояние. Select выбирает следующую допустимую задачу. Retrieve загружает её полный контекст. Revalidate проверяет свежесть источников, зависимостей, политик, разрешений и побочных эффектов. Configure активирует task-set. Resume продолжает с подтверждённой точки.

Оценка switch cost включает стоимость восстановления контекста, повторного извлечения данных, проверки предпосылок, повторной настройки инструментов, warm-up и риск ошибок. Она может быть неизвестной; система не должна выдумывать точность.

## 10. Возобновление и stale context

Checkpoint может стать устаревшим из-за изменений исходных данных, policy, canonical memory, кода, ветки Git, артефактов, внешней среды, ресурсов или authorization. Перед resume проверяются version identifiers, timestamps, hashes/refs там, где они доступны, и условия invalidation.

Если состояние внешнего действия неизвестно, повторное выполнение запрещено до выяснения статуса или применения безопасной idempotency strategy. Состояние «неизвестно» не равно «не выполнено».

Контекстная капсула — индексированный указатель на полный набор данных, а не усечённая замена памяти. Она помогает восстановить фокус, но не разрешает терять доказательства, ограничения, детали и историю.

## 11. Рабочий набор и когнитивная нагрузка

Рабочий набор включает активные task sets, открытые вопросы, pending intentions, зависимости, промежуточные результаты и ссылки на релевантную память. Его стоимость оценивается по объёму, числу конфликтов, dependency fan-out, частоте переключений, стоимости review и доступной ёмкости среды.

При overload система должна снижать concurrency, откладывать задачи с низким приоритетом, освобождать неиспользуемые резервации, просить уточнение/помощь либо останавливаться безопасно. Запрещено скрывать перегрузку за обещанием бесконечной фоновой обработки.

## 12. Отложенные намерения (prospective memory)

Отложенное намерение содержит owner, provenance, canonical goal/task reference, trigger condition, time zone (для временных триггеров), expiry/review policy, completion evidence и authorization class.

Нужно различать напоминание, проверку условия и выполнение действия. Запись о намерении не означает, что напоминание действительно запланировано, а наступление триггера не предоставляет разрешения на внешнее действие. При возобновлении и смене фокуса проверяются pending intentions, чтобы не потерять обязательство.

## 13. Справедливость планирования и экстренное вытеснение

Планировщик предотвращает starvation через bounded aging, периодический review и явные deadlines. Aging не может отменять safety constraints и полномочия. Batch processing допускается только для совместимых задач с сохранением provenance, isolation и сроков.

Экстренное вытеснение записывает, какую задачу оно прервало, почему, в какой точке, что сохранено и при каких условиях возможно возвращение. Возврат не автоматический: задача повторно проверяется на актуальность, зависимости и полномочия.

## 14. Жизненный цикл управляющего состояния

Управляющие события включают focus_assigned, focus_released, signal_suppressed, signal_reactivated, interruption_received, checkpoint_created, task_suspended, task_selected, context_restored, context_revalidated, task_resumed, task_deferred, overload_detected, emergency_override и safe_stop.

Каждое событие содержит timestamp, task/version references, trigger, policy version, rationale, actor/owner, resource snapshot и outcome. Audit log не должен выдавать запланированное событие за фактически произошедшее.

## 15. Безопасность и полномочия

Фокус, готовность, task activation, checkpoint и resume не являются authorization. Внешние действия, изменение файлов, публикация кода, сетевой доступ, deployment и физическая активация требуют своих разрешений и проверок. Само переключение внимания не может выдать себе право на действие.

## 16. Процедуры AL-543

**AL543.01 — Maintain executive task registry.** Хранить активные, приостановленные, ожидающие и завершённые task contexts с canonical references и владельцами.

**AL543.02 — Compute attention eligibility.** Проверять goal relevance, urgency, dependencies, deadlines, resource availability, authority and safety before scheduling attention.

**AL543.03 — Allocate focus.** Назначать primary focus и ограниченный набор background-monitoring obligations без предположения о неограниченном параллельном мышлении.

**AL543.04 — Preserve task-set representation.** Фиксировать цель задачи, критерии, текущую фазу, правила обработки, ожидаемые входы и допустимые выходы.

**AL543.05 — Separate focus from priority.** Различать текущий фокус, общую важность, срочность, deadline и resource priority.

**AL543.06 — Detect interruption.** Регистрировать источник, момент, причину, затронутую задачу и критичность прерывания.

**AL543.07 — Classify interruption.** Разделять safety-critical, user-directed, deadline, dependency, system fault, notification and incidental interruptions.

**AL543.08 — Evaluate interruption cost.** Оценивать незавершённую операцию, cognitive reload cost, context loss risk и последствия задержки.

**AL543.09 — Protect critical sections.** Не прерывать атомарные логические операции или последовательности фиксации состояния без безопасной точки.

**AL543.10 — Capture execution checkpoint.** Сохранять точную фазу, локальные результаты, промежуточные выводы, assumptions, pending operations и next action.

**AL543.11 — Suspend task safely.** Переводить задачу в suspended только после фиксации состояния и проверки незавершённых побочных эффектов.

**AL543.12 — Build resumable context capsule.** Создавать компактный индексированный указатель на полный контекст; не заменять им исходные данные и доказательства.

**AL543.13 — Restore task context.** Проверять версию задачи, исходные данные, зависимости, memory references, tool state и актуальность assumptions перед продолжением.

**AL543.14 — Detect stale context.** Выявлять изменения данных, политик, файлов, веток, ресурсов и внешней среды после checkpoint.

**AL543.15 — Revalidate before resume.** Повторно проверять предусловия и invalidation triggers; не возобновлять по устаревшему предположению.

**AL543.16 — Manage task switching.** Выполнять последовательность disengage, checkpoint, select, retrieve, revalidate, configure and resume.

**AL543.17 — Estimate switch cost.** Учитывать время восстановления, interference, warm-up, state reconstruction и риск ошибок.

**AL543.18 — Batch compatible tasks.** Группировать задачи с совместимыми контекстами только при отсутствии нарушения deadlines, isolation и fairness.

**AL543.19 — Inhibit irrelevant input.** Фильтровать сигналы по задаче, scope, provenance, authority, relevance и safety.

**AL543.20 — Preserve suppressed signals.** Не уничтожать подавленную информацию; сохранять её provenance, expiry and reactivation conditions.

**AL543.21 — Resolve attentional capture.** Обнаруживать захват фокуса повторяющимися, яркими или новыми сигналами без доказанной значимости.

**AL543.22 — Manage goal shielding.** Защищать текущую задачу от отвлечений, сохраняя каналы для safety-critical и explicitly authorized interruptions.

**AL543.23 — Update working context.** Обновлять активный контекст только по relevance rules, не смешивая временное внимание с долговременной памятью.

**AL543.24 — Manage working-set pressure.** Оценивать объём активных контекстов, unresolved items, dependency fan-out и стоимость удержания.

**AL543.25 — Detect overload.** Обнаруживать превышение доступных вычислительных, контекстных, временных и review ресурсов.

**AL543.26 — Degrade gracefully.** При перегрузке сокращать concurrency, откладывать низкоприоритетное, запрашивать помощь или останавливаться безопасно.

**AL543.27 — Schedule prospective intentions.** Отслеживать отложенные намерения, триггеры времени/события, expiry, owner и evidence of completion.

**AL543.28 — Prevent intention loss.** Проверять pending intentions при завершении, смене контекста и наступлении trigger conditions.

**AL543.29 — Prevent duplicate execution.** Проверять idempotency keys, completion records и execution status перед возобновлением действия.

**AL543.30 — Coordinate shared dependencies.** Учитывать общие ресурсы, данные и prerequisites без дублирования cognitive ownership.

**AL543.31 — Maintain fairness.** Предотвращать starvation низкочастотных, но обязательных задач через bounded aging and review.

**AL543.32 — Handle urgent override.** Выполнять контролируемое вытеснение текущего фокуса при реальном emergency condition с checkpoint/rollback.

**AL543.33 — Restore previous focus.** Возвращать прежнюю задачу после urgent interruption только после повторной проверки её актуальности.

**AL543.34 — Track inhibition errors.** Фиксировать false suppression, missed critical signal, distraction acceptance and repeated capture.

**AL543.35 — Adapt control policy.** Настраивать стабильность фокуса и готовность к переключению по наблюдаемым результатам, не меняя hard constraints.

**AL543.36 — Explain attention decisions.** Показывать причину выбора фокуса, отложенные задачи, стоимость переключения и условия возврата.

**AL543.37 — Route task state to canonical owners.** Согласовывать статусы с AL-534/542, ресурсы с AL-536, контекст с AL-537 и память с AL-538.

**AL543.38 — Audit executive-control lifecycle.** Сохранять события focus, switch, inhibit, interrupt, checkpoint, resume, defer and cancel.

**AL543.39 — Enforce action boundary.** Не трактовать фокус, готовность или task activation как разрешение на внешнее действие.

**AL543.40 — Validate control stability and flexibility.** Проверять качество удержания задачи, корректность переключения, восстановление контекста и responsiveness.

## 17. Метрики и наблюдаемость

Отдельно измерять: focus stability, justified switch rate, switch cost, context restoration latency, checkpoint completeness, stale-context detection, resume correctness, false suppression, missed critical signal, distraction capture, task starvation, overload detection, safe degradation, duplicate execution prevention, prospective intention completion, interruption recovery quality, resource contention, context contamination и authorization boundary violations.

Нельзя оценивать качество только количеством переключений, скоростью ответа или числом одновременно «активных» задач. Улучшение одного показателя не должно скрывать ухудшение безопасности, точности или завершения исходной цели.

## 18. Ограничения

L1 documentary specification. Не реализует runtime scheduler, attention controller, background process, event listener, operating-system process manager, persistent reminder service, parallel execution engine или external-action controller. Не заявляет биологическую эквивалентность человеческому мозгу, сознание или субъективное внимание. Не создаёт SQL migrations, GitHub Actions/CI workflows, отдельную память или независимого агента.

## 19. Нормативное правило

`ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено терять исходную формулировку задачи, task-set, evidence, assumptions, unresolved questions, pending operations, side effects, resource state, checkpoint, invalidation triggers, approval requirements и audit history. Любое краткое представление обязано ссылаться на полный контекст и его версию.
