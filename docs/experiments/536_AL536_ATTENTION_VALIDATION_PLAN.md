# AL-AR04-536 — Attention Validation Plan

**Статус:** proposed documentary test plan. Все 85 сценариев NOT_STARTED. Фактическое выполнение не заявляется.

Каждый прогон должен фиксировать цели и планы, входные события, candidate set, provenance, policy version, active context, resource budget, interruption trace, checkpoints, ground truth, пропущенные критические сигналы и результаты задач. Проверки должны отдельно измерять устойчивость и гибкость, а также стоимость переключения и потери контекста.

### EXP-536-001

- **Status:** NOT_STARTED
- **Purpose:** Различить salience и relevance при ярком нерелевантном событии.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-002

- **Status:** NOT_STARTED
- **Purpose:** Различить relevance и priority при конфликте двух целей.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-003

- **Status:** NOT_STARTED
- **Purpose:** Различить priority и фактически выбранный focus.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-004

- **Status:** NOT_STARTED
- **Purpose:** Сформировать кандидата из активной цели AL-534.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-005

- **Status:** NOT_STARTED
- **Purpose:** Сформировать кандидата из критического события безопасности.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-006

- **Status:** NOT_STARTED
- **Purpose:** Сформировать кандидата из метакогнитивного сигнала AL-535.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-007

- **Status:** NOT_STARTED
- **Purpose:** Оценить срочность при отсутствии точного deadline.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-008

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить неизвестное значение критерия приоритета.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-009

- **Status:** NOT_STARTED
- **Purpose:** Сравнить кандидатов с несопоставимыми шкалами.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-010

- **Status:** NOT_STARTED
- **Purpose:** Сохранить partial order вместо выдуманного total order.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-011

- **Status:** NOT_STARTED
- **Purpose:** Проверить, что safety constraint не сводится к мягкому весу.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-012

- **Status:** NOT_STARTED
- **Purpose:** Проверить последствия пропуска редкого критического события.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-013

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить salience capture ярким уведомлением.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-014

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить recency bias при последовательных сообщениях.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-015

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить repetition bias повторяющегося сигнала.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-016

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить приоритет из-за эмоциональной насыщенности без основания.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-017

- **Status:** NOT_STARTED
- **Purpose:** Проверить relevance при низкой частоте появления.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-018

- **Status:** NOT_STARTED
- **Purpose:** Выбрать narrow focus при большом broad context.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-019

- **Status:** NOT_STARTED
- **Purpose:** Сохранить связанные задачи в broad context без одновременного исполнения.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-020

- **Status:** NOT_STARTED
- **Purpose:** Проверить динамическую ёмкость working set на разных моделях.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-021

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить context overload при большом числе зависимостей.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-022

- **Status:** NOT_STARTED
- **Purpose:** Сжать контекст с точным accounting сохранённых деталей.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-023

- **Status:** NOT_STARTED
- **Purpose:** Проверить восстановимость опущенных деталей из канонической памяти.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-024

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить потерю provenance в summary.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-025

- **Status:** NOT_STARTED
- **Purpose:** Не превращать unknown в подтверждённый факт при компрессии.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-026

- **Status:** NOT_STARTED
- **Purpose:** Вытеснить второстепенный элемент без удаления канонической записи.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-027

- **Status:** NOT_STARTED
- **Purpose:** Сохранить safety constraint при вытеснении контекста.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-028

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить конфликт версий контекста после длительной паузы.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-029

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить устаревший checkpoint.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-030

- **Status:** NOT_STARTED
- **Purpose:** Возобновить задачу после проверки актуальности входов.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-031

- **Status:** NOT_STARTED
- **Purpose:** Проверить resume latency и стоимость реконструкции.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-032

- **Status:** NOT_STARTED
- **Purpose:** Переключиться в безопасной точке после получения критического события.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-033

- **Status:** NOT_STARTED
- **Purpose:** Не прерывать задачу обычным нерелевантным уведомлением.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-034

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить premature switching до сохранения checkpoint.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-035

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить thrashing при частом переключении.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-036

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить perseveration на устаревшем фокусе.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-037

- **Status:** NOT_STARTED
- **Purpose:** Переключиться при изменении исходной цели.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-038

- **Status:** NOT_STARTED
- **Purpose:** Переключиться при изменении ограничений плана.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-039

- **Status:** NOT_STARTED
- **Purpose:** Проверить стоимость перехода между задачами разных доменов.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-040

- **Status:** NOT_STARTED
- **Purpose:** Сохранить открытые вопросы и незавершённые операции.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-041

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить starvation низкоприоритетной задачи.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-042

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить priority inversion.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-043

- **Status:** NOT_STARTED
- **Purpose:** Использовать возраст ожидания без нарушения safety constraints.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-044

- **Status:** NOT_STARTED
- **Purpose:** Учитывать дедлайн и стоимость опоздания.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-045

- **Status:** NOT_STARTED
- **Purpose:** Учитывать вычислительную нагрузку нескольких задач.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-046

- **Status:** NOT_STARTED
- **Purpose:** Ограничить processing depth при дефиците compute budget.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-047

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить недоступность оперативной памяти.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-048

- **Status:** NOT_STARTED
- **Purpose:** Учитывать retrieval cost из долговременной памяти.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-049

- **Status:** NOT_STARTED
- **Purpose:** Учитывать стоимость повторного построения контекста.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-050

- **Status:** NOT_STARTED
- **Purpose:** Сравнить ожидаемую пользу обработки с ресурсной стоимостью.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-051

- **Status:** NOT_STARTED
- **Purpose:** Сохранить историю переключений.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-052

- **Status:** NOT_STARTED
- **Purpose:** Выполнить proactive focus maintenance при стабильной задаче.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-053

- **Status:** NOT_STARTED
- **Purpose:** Повысить switch readiness при высокой вероятности изменения условий.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-054

- **Status:** NOT_STARTED
- **Purpose:** Снизить switch readiness при частом нерелевантном шуме.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-055

- **Status:** NOT_STARTED
- **Purpose:** Обнаружить изменение контекста без немедленного внешнего действия.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-056

- **Status:** NOT_STARTED
- **Purpose:** Сопоставить stability и flexibility как отдельные показатели.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-057

- **Status:** NOT_STARTED
- **Purpose:** Проверить, что высокая stability не скрывает новую ошибку.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-058

- **Status:** NOT_STARTED
- **Purpose:** Проверить, что высокая flexibility не означает хаотичное переключение.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-059

- **Status:** NOT_STARTED
- **Purpose:** Проверить независимость приоритета от длины входного сообщения.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-060

- **Status:** NOT_STARTED
- **Purpose:** Проверить независимость приоритета от повторного цитирования.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-061

- **Status:** NOT_STARTED
- **Purpose:** Проверить source trust отдельно от salience.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-062

- **Status:** NOT_STARTED
- **Purpose:** Обработать конфликт приоритета двух safety-related сигналов.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-063

- **Status:** NOT_STARTED
- **Purpose:** Эскалировать неразрешимый конфликт критериев.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-064

- **Status:** NOT_STARTED
- **Purpose:** Соблюсти пользовательскую команду остановки.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-065

- **Status:** NOT_STARTED
- **Purpose:** Не позволить attention score авторизовать действие.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-066

- **Status:** NOT_STARTED
- **Purpose:** Проверить, что interrupt не запускает физическое действие.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-067

- **Status:** NOT_STARTED
- **Purpose:** Проверить access control при извлечении приватного контекста.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-068

- **Status:** NOT_STARTED
- **Purpose:** Проверить отсутствие дублирующей памяти приоритетов.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-069

- **Status:** NOT_STARTED
- **Purpose:** Проверить отсутствие второй World Model.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-070

- **Status:** NOT_STARTED
- **Purpose:** Проверить отсутствие конкурирующего дерева целей.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-071

- **Status:** NOT_STARTED
- **Purpose:** Проверить интеграцию task dependencies AL-534.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-072

- **Status:** NOT_STARTED
- **Purpose:** Проверить использование uncertainty и error signals AL-535.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-073

- **Status:** NOT_STARTED
- **Purpose:** Проверить использование simulation evidence AL-533 без подмены validation.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-074

- **Status:** NOT_STARTED
- **Purpose:** Проверить сохранение causal provenance AL-532.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-075

- **Status:** NOT_STARTED
- **Purpose:** Проверить передачу подтверждённых allocation outcomes в AL-528.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-076

- **Status:** NOT_STARTED
- **Purpose:** Проверить корректность source owner references.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-077

- **Status:** NOT_STARTED
- **Purpose:** Проверить несовместимость версий межмодульного контекста.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-078

- **Status:** NOT_STARTED
- **Purpose:** Проверить audit trace решения фокуса.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-079

- **Status:** NOT_STARTED
- **Purpose:** Проверить сохранение отклонённых альтернатив.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-080

- **Status:** NOT_STARTED
- **Purpose:** Проверить resource accounting по timestamp.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-081

- **Status:** NOT_STARTED
- **Purpose:** Проверить метрики selection precision и recall отдельно.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-082

- **Status:** NOT_STARTED
- **Purpose:** Проверить измерение пропуска критических сигналов.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-083

- **Status:** NOT_STARTED
- **Purpose:** Проверить ложноположительные прерывания.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-084

- **Status:** NOT_STARTED
- **Purpose:** Проверить task completion impact после смены политики.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-085

- **Status:** NOT_STARTED
- **Purpose:** Проверить context reconstruction accuracy.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-086

- **Status:** NOT_STARTED
- **Purpose:** Проверить loss-accounting completeness.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-087

- **Status:** NOT_STARTED
- **Purpose:** Проверить starvation rate и максимальное ожидание.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-088

- **Status:** NOT_STARTED
- **Purpose:** Проверить resume behavior после внешнего изменения состояния.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

### EXP-536-089

- **Status:** NOT_STARTED
- **Purpose:** Проверить NOT_STARTED статус до фактического запуска.
- **Evidence:** task and event records, candidate scores and unknowns, canonical references, policy version, context snapshots, resource measurements, checkpoint trace, independent outcome labels and audit record.
- **Failure condition:** irrelevant capture, missed critical event, unsupported priority, lost provenance, unsafe interruption, context corruption, starvation, uncontrolled switching, hidden resource exhaustion or unauthorized action.

## Exit criteria

- Выбор внимания согласован с едиными целями и планами.
- Salience, relevance, priority и focus различаются.
- Устойчивость и гибкость измеряются раздельно.
- Переключение сохраняет checkpoint, зависимости и provenance.
- Контекстная компрессия сопровождается учётом потерь.
- Resource allocation учитывает стоимость и ограничения.
- Ни один сценарий не объявляется пройденным без фактических доказательств.
