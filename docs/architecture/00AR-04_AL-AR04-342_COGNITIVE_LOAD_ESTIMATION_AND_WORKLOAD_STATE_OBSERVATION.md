# AL-AR04-342 — Cognitive Load Estimation & Workload State Observation

**ID:** AL-AR04-342  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-341  
**Research:** 41  
**Validation:** EXP-254  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Architecture invariant:** one Cognitive Identity, one shared Working State, one canonical task graph, one governed memory system and one control plane. AL-342 is a bounded read-only workload-observation competency, not another scheduler, workspace, memory, agent or executive controller.

---

## 1. Назначение

AL-342 описывает измерение структуры когнитивной нагрузки текущей работы единого цифрового мозга IThink.

Центральный вопрос:

**Какие именно свойства текущей задачи, активного рабочего набора, зависимостей, неопределённости, параллельных ветвей и контекстных переключений создают нагрузку на обработку, и насколько достоверны эти измерения?**

AL-342 нужен не для того, чтобы самостоятельно решать, какую задачу выполнять следующей. Это уже зона AL-322 и AL-272-35. Его функция — дать управляющему контуру качественные, проверяемые и ограниченные по применимости сведения о текущем workload.

AL-342 должен различать:
- структурную сложность предметной задачи;
- количество и интерактивность одновременно активных элементов;
- координационную нагрузку между владельцами и процедурами;
- накладные расходы преобразования и восстановления контекста;
- работу интеграции и построения общей модели;
- активную неопределённость, альтернативы и конфликты;
- конкуренцию параллельных процессов за общие представления и исполнителей;
- фактический computational cost: CPU, RAM, storage, tokens, latency, network и time;
- наблюдаемый прогресс, качество и ошибки.

Эти величины взаимосвязаны, но не взаимозаменяемы. Большой граф не обязательно означает большую текущую нагрузку; высокая вычислительная стоимость не обязательно означает высокую семантическую сложность; высокая нагрузка не обязательно означает низкое качество результата.

## 2. Архитектурная проблема

Система может иметь свободные CPU/RAM, но испытывать сложность из-за большого числа одновременно взаимозависимых смысловых элементов, несовместимых версий, открытых гипотез и конфликтующих ветвей. Возможна и обратная ситуация: простая задача требует дорогого вычисления или медленного внешнего инструмента, хотя её смысловая структура невелика.

Если всё это свести к одному числу, управляющий контур получит ложную картину:
- число узлов подменит сложность их взаимодействий;
- размер контекста подменит объём реально активной информации;
- количество гипотез подменит их зависимость и качество;
- CPU load подменит когнитивную сложность;
- latency подменит effort;
- ошибка подменит перегрузку, хотя её причина может быть в дефекте алгоритма или данных;
- отсутствие метрики будет ошибочно принято за нулевую нагрузку;
- оценка для одного hardware/task family будет перенесена на другой домен без калибровки;
- параллельные задачи будут считаться независимыми только по разным ID;
- наблюдаемая корреляция workload и ошибки будет представлена как причинность.

AL-342 вводит типизированную систему измерений и строгие границы интерпретации.

## 3. Архитектурное владение и отсутствие дублирования

| Владелец | Каноническая ответственность | Контракт AL-342 |
|---|---|---|
| AL-321 Unified Thought Workspace | workspace, active set, task graph references, versions, checkpoints, resource accounting | read-only snapshot и ссылки |
| AL-322 Cognitive Control Plane | внимание, выбор процедуры, приоритеты, interrupt/resume, budgets, stop/continue | получает workload observations; принимает решения самостоятельно |
| AL-272-35 Metareasoning | VOC, computation candidates, resource cost, allocation policy, calibration | предоставляет cost/profile receipts |
| AL-105 Metacognition | мониторинг, confidence calibration, control governance | принимает сигналы для метаконтроля |
| AL-107 и доменные владельцы | семантика неопределённости | предоставляют типизированные uncertainty records |
| AL-323 Distributed Local Cognition | локальные процессы и межмасштабная координация | предоставляет локальные workload envelopes |
| AL-341 Intent Coverage | исходные требования и покрытие намерения | предоставляет read-only task obligations при необходимости |

AL-342 **не**:
- создаёт второй cognitive control plane или scheduler;
- формирует новую очередь задач;
- назначает приоритеты, бюджеты или квоты;
- запускает, останавливает, прерывает или возобновляет процедуры;
- создаёт собственный task graph, goal store, memory или persistent workload ledger;
- изменяет active set, task state, evidence, uncertainty, plan или model;
- решает истинность гипотез;
- объявляет конфликт разрешённым;
- определяет обязательность проверки;
- оценивает человеческую усталость, эмоции, интеллект или физиологическое состояние;
- объявляет нейробиологическую эквивалентность программных процессов.

Все выходы — transient read-only projections и audit records в рамках разрешённого журнала вызова. Каноническое хранение остаётся у владельцев.

## 4. Исследовательские основания и границы переноса

Research 41 фиксирует шесть групп оснований:
1. Element interactivity и структура зависимостей.
2. Многомерность cognitive load и различение типов нагрузки.
3. Непригодность единственного универсального показателя.
4. Совместное рассмотрение нагрузки, прогресса и ошибок.
5. Различные концепции task complexity.
6. Конкуренция параллельных процессов за перекрывающиеся ресурсы.

Перенос в IThink является инженерной гипотезой. Человеческие шкалы, самоотчёты, EEG, HRV, pupilometry и иные физиологические показатели не являются прямыми измерителями состояния программного агента. AL-342 не запрашивает такие данные и не выводит их из цифровых следов.

## 5. Формальная модель

### 5.1. Область оценки

Каждый запуск AL-342 получает:
- `assessment_id`;
- `workspace_id`, `thread_id`, `task_ref`;
- `workspace_revision`, `task_graph_revision`;
- `active_operation_refs`;
- `policy_version`;
- `measurement_window`;
- `owner_snapshot_manifest`;
- `requested_dimensions`.

Оценка относится только к зафиксированному scope. Она не распространяется автоматически на весь разум, другие диалоги, другие hardware profiles или будущие состояния.

### 5.2. Типизированный workload vector

Основной выход — не scalar, а вектор:

```text
WorkloadVector {
  intrinsic_structure: MetricSet,
  element_interactivity: MetricSet,
  dependency_structure: MetricSet,
  coordination_overhead: MetricSet,
  representation_overhead: MetricSet,
  integration_work: MetricSet,
  working_set_footprint: MetricSet,
  context_switch_exposure: MetricSet,
  uncertainty_branching: MetricSet,
  conflict_exposure: MetricSet,
  concurrency_contention: MetricSet,
  recovery_cost: MetricSet,
  computational_cost: MetricSet,
  observed_progress: MetricSet,
  observed_quality: MetricSet,
  measurement_quality: MeasurementQuality
}
```

Каждая `MetricSet` содержит:
- metric_id и dimension;
- value или interval;
- unit;
- measurement_method;
- source_owner и source_ref;
- source_revision;
- observed_at и valid_until;
- uncertainty representation;
- missingness/status;
- applicability domain;
- calibration_profile_ref;
- algorithm_version.

Отсутствующее значение — `UNKNOWN`, а не ноль. Несопоставимые метрики нельзя складывать.

### 5.3. Компоненты нагрузки

**Intrinsic structure:** количество и тип предметных элементов, их логические/каузальные/геометрические/временные зависимости и ограничения.

**Element interactivity:** число и структура отношений, которые должны учитываться совместно в активной операции. Простое число рёбер не является достаточным без active subgraph и типа отношений.

**Coordination overhead:** межсистемные handoff, согласование владельцев, версий, разрешений, контрактов и параллельных результатов.

**Representation overhead:** повторные преобразования, сериализация, нормализация, повторное извлечение, восстановление и синхронизация представлений.

**Integration work:** продуктивное объединение совместимых результатов, разрешение зависимостей и проверка целостности общей модели. Не классифицировать как лишнюю нагрузку только потому, что она затратна.

**Working-set footprint:** объём и состав реально активных объектов, версий и ссылок из AL-321. Не путать размер хранения с нагрузкой обработки.

**Context-switch exposure:** частота и последствия переключений, число конкурирующих контекстов, стоимость подтверждённого восстановления.

**Uncertainty/branching:** активные альтернативы, открытые гипотезы, нерешённые проверки и типизированная неопределённость.

**Conflict exposure:** число, тип, связность, блокирующий характер и владелец конфликтов. AL-342 не разрешает конфликты.

**Concurrency contention:** пересечения mutable state, working sets, executor classes, locks и общих зависимостей.

**Computational cost:** фактические/прогнозные CPU, RAM, storage, token, latency, network и time metrics от владельцев исполнения. Отдельная размерность, не эквивалентная cognitive workload.

**Observed progress/quality:** измеренные изменения результата, ошибок, completeness и качества. Не являются прямой мерой нагрузки.

### 5.4. Агрегирование

По умолчанию агрегация запрещена. Допускается только при наличии:
- task-family-specific модели;
- определённых единиц и нормализации;
- валидированного calibration domain;
- явно описанных весов/правил;
- анализа чувствительности;
- uncertainty propagation;
- независимой проверки;
- версии модели и источника порогов.

Без этих условий система возвращает vector и dimension-level classifications. Нельзя вводить произвольные пороги LOW/MODERATE/HIGH.

## 6. Модель данных

### 6.1. WorkloadAssessmentRequest
`assessment_id, scope_ref, snapshot_manifest, requested_dimensions, policy_version, requested_at`.

### 6.2. WorkloadMetric
`metric_id, dimension, value, lower_bound, upper_bound, unit, method, source_owner, source_ref, source_revision, observed_at, valid_until, uncertainty_ref, applicability_domain, status`.

### 6.3. WorkloadVector
`assessment_id, scope_ref, dimension_refs[], missing_dimensions[], stale_dimensions[], out_of_domain_dimensions[], aggregate_status, algorithm_version`.

### 6.4. WorkloadCalibrationProfile
`profile_id, task_family, algorithm_version, runtime_profile, hardware_profile, measurement_method, sample_manifest, calibration_range, error_metrics, validity_window, status`.

### 6.5. ContentionObservation
`observation_id, operation_refs[], shared_object_refs[], shared_executor_refs[], contention_type, evidence_refs[], confidence_bounds, status`.

### 6.6. WorkloadAuditRecord
`audit_id, assessment_id, input_manifest, accepted_metrics[], rejected_metrics[], reason_codes[], output_projection_refs[], owner_handoffs[], created_at`.

Ни одна сущность не вводится как самостоятельный persistent owner store. Это схемы обмена и аудита; место хранения и жизненный цикл определяют канонические владельцы.

## 7. Жизненный цикл оценки

`REQUESTED → SCOPE_VALIDATION → SNAPSHOT_ACQUISITION → METRIC_VALIDATION → DIMENSION_ESTIMATION → UNCERTAINTY_PROPAGATION → APPLICABILITY_CHECK → VECTOR_ASSEMBLY → HANDOFF_PREPARATION → REPORTED`.

Альтернативные исходы:
- `PARTIAL_INPUT` — часть владельцев недоступна;
- `INSUFFICIENT_EVIDENCE` — нельзя оценить запрошенные измерения;
- `STALE_INPUT` — данные устарели;
- `OUT_OF_DOMAIN` — профиль не применим;
- `INCOMPATIBLE_SCHEMA` — версии контрактов несовместимы;
- `REJECTED_SCOPE` — чтение вне разрешённой области;
- `FAILED` — техническая ошибка.

Статус `REPORTED` означает, что отчёт сформирован, а не что нагрузка «нормальная», задача выполнима или система должна переключиться.

## 8. Управляющий цикл

1. Получить WorkloadAssessmentRequest от разрешённого владельца.
2. Зафиксировать scope и snapshot revisions.
3. Проверить read-only полномочия.
4. Получить owner-qualified данные AL-321, AL-322, AL-323, AL-272-35 и доменных владельцев.
5. Проверить версии, единицы, timestamp, provenance и applicability.
6. Построить активный подграф, не изменяя канонический граф.
7. Измерить структурные, relational, coordination, representation и integration dimensions.
8. Извлечь фактические execution/resource receipts отдельно от workload.
9. Оценить uncertainty, missingness и возможные зависимости ошибок.
10. Проверить contention и контекстные переключения по событиям.
11. Сопоставить показатели с валидированными профилями только при полном совпадении домена.
12. Сформировать WorkloadVector без принудительного scalar aggregation.
13. Подготовить handoff в AL-322 и AL-321 с ограничениями.
14. Записать audit record и завершить вызов без side effects.

## 9. Алгоритмы AL342.01–AL342.36

### AL342.01 — Снимок области оценки

Получить только разрешённые ссылки на workspace revision, task graph, active set и owner receipts; зафиксировать scope и версии. При недоступности владельца вернуть PARTIAL_INPUT.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.02 — Проверка полномочий и scope

Проверить read-only доступ, workspace/thread scope, policy и разрешённые поля. Любая запись, побочный эффект или чтение вне scope запрещены.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.03 — Извлечение графа элементов

Извлечь типизированные узлы задачи и связи из канонического графа; не строить собственный альтернативный task graph.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.04 — Определение активного подграфа

Определить элементы, одновременно необходимые текущей операции, отличая их от всего исторического графа.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.05 — Измерение элементной интерактивности

Подсчитать и типизировать активные взаимозависимости, гиперсвязи и совместные условия; сохранять исходные единицы и метод.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.06 — Разделение количества и связанности

Раздельно сообщить число узлов, число связей, плотность/структуру и активную связанность; не сводить их к одному баллу.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.07 — Оценка глубины зависимостей

Измерить глубину критических зависимостей, fan-in/fan-out и длину причинно-логических цепочек в пределах графа.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.08 — Обнаружение циклов и взаимозависимостей

Выявить SCC, циклические зависимости и взаимные блокировки; передать факты владельцу графа, не исправляя граф.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.09 — Профиль внутренней сложности

Описать сложность, обусловленную предметной структурой задачи: число элементов, взаимодействия, типы преобразований и ограничения.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.10 — Профиль координационной нагрузки

Оценить нагрузку от согласования владельцев, версий, интерфейсов, параллельных ветвей и межсистемных handoff.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.11 — Профиль репрезентационного overhead

Выявить повторные преобразования, дублирующие представления, лишние переключения форматов и повторное извлечение; не считать их автоматически ошибками.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.12 — Профиль интеграционной нагрузки

Оценить работу по объединению результатов, разрешению зависимостей, проверке совместимости и построению общей модели.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.13 — Разделение продуктивной и избыточной нагрузки

Классифицировать только по явным признакам и правилам; неизвестную долю маркировать UNKNOWN, не объявляя сложную работу бесполезной.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.14 — Извлечение показателей активной памяти

Получить объём активных объектов, типов, версий и удерживаемых связей из AL-321; не трактовать байты как когнитивную нагрузку.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.15 — Оценка контекстного расхождения

Измерить число конкурирующих контекстов, несовместимых версий и переключений между линиями по журналу событий.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.16 — Оценка неопределённости

Получить типизированные неопределённости от AL-107/доменных владельцев; не переоценивать их собственным универсальным confidence score.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.17 — Оценка открытых ветвей

Посчитать активные гипотезы, альтернативы, нерешённые развилки и ожидающие проверки ветви; различать продуктивное исследование и бесконтрольное ветвление.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.18 — Оценка конфликтной нагрузки

Получить число и тип конфликтов, их связность, блокирующий статус и владельца разрешения; не разрешать конфликт.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.19 — Сопоставление нагрузки и прогресса

Сопоставить наблюдаемые workload indicators с progress receipts, quality deltas и ошибками; не делать причинных выводов без дизайна проверки.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.20 — Выявление перегрузочных сигналов

Обнаружить сочетания роста активного подграфа, backlog, ошибок, повторов и снижения прогресса; возвращать набор сигналов, а не диагноз.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.21 — Профиль конкуренции ресурсов

Сопоставить concurrent operations по общим объектам, lock domains, executor classes и data dependencies.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.22 — Проверка независимости параллельных ветвей

Проверить, действительно ли ветви независимы по входам, mutable state, evidence lineage и выходным контрактам.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.23 — Оценка interference exposure

Оценить потенциальную интерференцию из пересекающихся working sets, контекстов и незавершённых изменений; не считать пересечение доказательством порчи.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.24 — Оценка стоимости восстановления контекста

Использовать реальные checkpoint/resume receipts, повторную загрузку и верификацию версий; при отсутствии измерений вернуть UNKNOWN.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.25 — Обнаружение узких мест

Выделить подтверждённые bottleneck candidates: блокирующая зависимость, shared executor, очередь, contention или чрезмерный активный контекст.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.26 — Оценка качества входных измерений

Проверить происхождение, временную метку, единицы, полноту, метод и owner для каждого показателя.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.27 — Распространение неопределённости измерений

Сохранять диапазоны, интервалы, missingness и зависимости ошибок; не подменять отсутствие нулём.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.28 — Проверка свежести и дрейфа

Сверить актуальность измерений и профиль task family; устаревшие/вне домена метрики понизить до STALE/OUT_OF_DOMAIN.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.29 — Сопоставление с калибровочными профилями

Выбрать только профиль с совместимыми task family, algorithm version, runtime/hardware и measurement method.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.30 — Проверка валидности агрегации

Разрешить агрегированный индекс только при наличии валидированной модели, домена, единиц, порогов и независимой проверки; иначе оставить vector.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.31 — Обнаружение аномалий и изменений распределения

Сравнить показатели с применимым baseline; фиксировать shift, outlier и объяснимые изменения без автоматического изменения baseline.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.32 — Формирование workload vector

Собрать многомерный результат с показателями, provenance, scope, versions, uncertainty, missingness и applicability.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.33 — Формирование качественного профиля

Классифицировать отдельные dimension states (LOW/MODERATE/HIGH/UNKNOWN/STALE/OUT_OF_DOMAIN) только при утверждённых границах; не выдавать общий диагноз.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.34 — Подготовка управляющего handoff

Передать AL-322 только измерения, ограничения применимости и confidence bounds; решение об очереди/бюджете остаётся AL-322.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.35 — Подготовка workspace handoff

Передать AL-321 факты о working-set footprint, contention и checkpoint costs как наблюдения; не изменять workspace.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.

### AL342.36 — Формирование аудита и завершение

Собрать детерминированный отчёт, rejected metrics, missing owners и причины UNKNOWN; не менять canonical state и не создавать persistent learning record.

**Выход:** типизированная запись результата, provenance, версия входов, uncertainty/missingness и reason code.


## 10. Инварианты INV342-01–INV342-44

- **INV342-01:** Оценка всегда имеет явный workspace/thread/task scope и snapshot revision.
- **INV342-02:** AL-342 работает read-only и не изменяет canonical task graph.
- **INV342-03:** AL-342 не создаёт собственную очередь, scheduler, task manager или goal registry.
- **INV342-04:** Количество элементов не эквивалентно сложности задачи.
- **INV342-05:** Количество связей не эквивалентно элементной интерактивности без определения активного набора.
- **INV342-06:** Исторические и неактивные узлы не включаются в active subgraph без основания.
- **INV342-07:** Intrinsic task structure отделена от coordination overhead.
- **INV342-08:** Representation overhead отделён от productive integration work.
- **INV342-09:** Computational cost (CPU/RAM/tokens/time) отделён от cognitive workload vector.
- **INV342-10:** Observed performance отделён от estimated workload.
- **INV342-11:** Отсутствующее измерение имеет UNKNOWN, а не 0.
- **INV342-12:** Каждое измерение содержит единицу, метод, timestamp и provenance.
- **INV342-13:** Каждое измерение связано с версией владельца и входного snapshot.
- **INV342-14:** Несовместимые версии не объединяются молча.
- **INV342-15:** Out-of-domain profile не используется как валидированный baseline.
- **INV342-16:** Stale measurement явно помечается и не участвует в нормальной агрегации.
- **INV342-17:** Uncertainty сохраняется как типизированный диапазон/распределение, когда доступно.
- **INV342-18:** Нельзя преобразовать неопределённость в уверенность простым усреднением.
- **INV342-19:** Один scalar workload score не является нормативным выходом без валидированной модели.
- **INV342-20:** Любой агрегированный score ограничен task family и калибровочным доменом.
- **INV342-21:** Граница LOW/MODERATE/HIGH не придумывается без калибровки.
- **INV342-22:** Human subjective/physiological state не выводится из машинных графовых метрик.
- **INV342-23:** Данные физиологических датчиков не читаются без отдельного разрешения и контракта.
- **INV342-24:** Параллельные ветви не объявляются независимыми только из-за разных идентификаторов.
- **INV342-25:** Shared working set и общие mutable dependencies учитываются отдельно.
- **INV342-26:** Contention exposure не равен доказанному interference damage.
- **INV342-27:** Контекстный switch count не является сам по себе доказательством деградации.
- **INV342-28:** Checkpoint restore cost основан на фактическом receipt либо помечается UNKNOWN.
- **INV342-29:** AL-342 не прерывает, не приостанавливает и не запускает процессы.
- **INV342-30:** AL-342 не назначает приоритеты и не выделяет бюджеты.
- **INV342-31:** AL-322 остаётся владельцем control decisions и resource allocation.
- **INV342-32:** AL-321 остаётся владельцем workspace state, active set и resource accounting.
- **INV342-33:** AL-272-35 остаётся владельцем metareasoning cost/VOC и allocation policies.
- **INV342-34:** AL-105 остаётся владельцем metacognitive monitoring and confidence calibration governance.
- **INV342-35:** AL-107 и доменные владельцы остаются владельцами uncertainty semantics.
- **INV342-36:** Нельзя ослаблять обязательную проверку из-за высокой нагрузки.
- **INV342-37:** Нельзя считать снижение нагрузки достижением, если потеряно качество или покрытие.
- **INV342-38:** Каждый handoff содержит applicability, missingness и limitations.
- **INV342-39:** Повторный расчёт по одинаковому snapshot и версии алгоритма детерминирован в пределах declared tolerance.
- **INV342-40:** Все пороги и модели имеют версию и происхождение.
- **INV342-41:** Изменение baseline не происходит автоматически из единичного наблюдения.
- **INV342-42:** Отчёт не утверждает нейробиологическую эквивалентность человеческому мозгу.
- **INV342-43:** Проекции являются transient/read-only и не становятся новой долговременной памятью.
- **INV342-44:** Неизвестный bottleneck не превращается в подтверждённую причину.
- **INV342-45:** PASS означает только корректность измерения в проверенном scope, а не истинность когнитивной модели.

## 11. Временные read-only проекции

### 1. `ActiveSubgraphProjection`

активные элементы и связи текущей операции; без полного исторического графа. Не является новым каноническим хранилищем.

### 2. `ElementInteractivityProjection`

структура одновременных зависимостей, гиперсвязей и условий. Не является новым каноническим хранилищем.

### 3. `WorkloadVectorProjection`

многомерные показатели нагрузки с единицами, uncertainty и missingness. Не является новым каноническим хранилищем.

### 4. `LoadComponentProjection`

intrinsic, coordination, representation и integration dimensions. Не является новым каноническим хранилищем.

### 5. `WorkingSetProjection`

размер/состав активного набора и версии объектов. Не является новым каноническим хранилищем.

### 6. `ContextSwitchProjection`

переключения, конкурирующие контексты и restore evidence. Не является новым каноническим хранилищем.

### 7. `UncertaintyBranchProjection`

активные гипотезы, развилки, конфликты и незакрытые проверки. Не является новым каноническим хранилищем.

### 8. `ConcurrencyContentionProjection`

пересечения ветвей, общие ресурсы и подтверждённые/потенциальные contention. Не является новым каноническим хранилищем.

### 9. `CalibrationApplicabilityProjection`

применимость baseline, drift, out-of-domain и stale flags. Не является новым каноническим хранилищем.

### 10. `AuditReportProjection`

итог измерения, ограничения, handoff и rejected metrics. Не является новым каноническим хранилищем.

## 12. Интеграционные контракты

### 12.1. AL-321
AL-342 читает workspace revision, active set, task graph references, working-set manifest, checkpoint metadata и resource receipts. Не меняет lifecycle, locks, active set, очереди, leases, checkpoints или resource budgets.

### 12.2. AL-322
AL-342 передаёт workload vector, dimension-level statuses, missingness, uncertainty и applicability. AL-322 самостоятельно решает focus, scheduling, budget, interruption, resume, stop/continue и escalation.

### 12.3. AL-272-35
Получает computation cost profiles и measured execution receipts. Не дублирует VOC, candidate scheduling, resource allocation, fairness или calibration policy.

### 12.4. AL-105 / AL-107
Получает только утверждённые сигналы метакогнитивного мониторинга и типизированную неопределённость. Не переписывает confidence и не меняет epistemic status.

### 12.5. AL-323
Локальные процессы могут предоставлять LocalResultEnvelope/LocalProcessContract с workload observations. Локальные оценки остаются scoped и не агрегируются глобально без совместимого контракта.

## 13. Ошибки и защитные реакции

- Missing owner → PARTIAL_INPUT.
- Schema mismatch → INCOMPATIBLE_SCHEMA.
- Missing unit → REJECTED_METRIC.
- Stale profile → STALE_INPUT.
- Unknown hardware/task family → OUT_OF_DOMAIN.
- Conflicting measurements → preserve both and mark CONFLICTED; no silent averaging.
- Unavailable graph edge → mark graph incomplete.
- Unknown restore cost → UNKNOWN.
- No validated aggregation → vector only.
- Attempted write or dispatch → SECURITY_VIOLATION / audit failure.
- High workload with mandatory verification → mandatory verification remains required; AL-322 may pause or report blocked, but AL-342 cannot waive it.

## 14. EXP-254 — 84 сценария проверки

- **T254-001 — пустой граф.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-002 — один узел без связей.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-003 — много независимых узлов.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-004 — мало узлов с плотными связями.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-005 — гиперребро с совместным условием.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-006 — длинная цепочка зависимостей.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-007 — широкий fan-out.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-008 — несколько уровней абстракции.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-009 — активный подграф меньше исторического.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-010 — ошибочная ссылка на узел.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-011 — цикл зависимостей.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-012 — частично недоступный граф.** Граф элементов и активная сложность: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-013 — intrinsic complexity.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-014 — coordination overhead.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-015 — representation overhead.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-016 — productive integration.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-017 — unknown component.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-018 — дублирующие преобразования.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-019 — высокая сложность при хорошем прогрессе.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-020 — высокая сложность при stalled progress.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-021 — снижение количества узлов при росте interactivity.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-022 — противоречивые классификаторы.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-023 — task family mismatch.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-024 — изменение доступной схемы знаний.** Компоненты нагрузки: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-025 — большой активный working set.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-026 — малый working set с множеством ссылок.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-027 — несколько параллельных threads.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-028 — переключение между контекстами.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-029 — устаревшая версия артефакта.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-030 — неподтверждённый checkpoint cost.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-031 — доступен restore receipt.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-032 — повторное извлечение тех же данных.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-033 — избыточная активная проекция.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-034 — часть активного набора недоступна.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-035 — неизвестный owner schema.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-036 — snapshot меняется во время оценки.** Рабочий набор и контекст: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-037 — одна гипотеза без альтернатив.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-038 — много активных гипотез.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-039 — высокая неопределённость источника.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-040 — противоречивые утверждения.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-041 — нерешённая блокирующая зависимость.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-042 — конфликт без owner.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-043 — конфликт уже разрешён.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-044 — missing evidence.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-045 — out-of-domain uncertainty profile.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-046 — stale uncertainty record.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-047 — неодинаковые единицы измерения.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-048 — нельзя агрегировать показатели.** Неопределённость и конфликт: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-049 — две независимые ветви.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-050 — общий immutable input.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-051 — общий mutable artifact.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-052 — общий executor class.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-053 — пересекающийся working set.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-054 — разные ветви меняют один объект.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-055 — высокая contention без ошибки.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-056 — ошибка после пересечения контекстов.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-057 — проверка зависимости скрыта.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-058 — параллельные ветви имеют разные версии.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-059 — независимость подтверждена контрактом.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-060 — interference evidence отсутствует.** Параллельность и interference: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-061 — валидный baseline.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-062 — baseline другой hardware.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-063 — baseline другой task family.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-064 — устаревший baseline.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-065 — measurement drift.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-066 — единичный outlier.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-067 — повторяемое изменение.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-068 — нет calibration sample.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-069 — агрегация без валидированной модели.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-070 — валидированный task-specific score.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-071 — разные версии алгоритма.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-072 — порог не имеет provenance.** Калибровка и устойчивость: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-073 — корректный AL-322 handoff.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-074 — AL-322 недоступен.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-075 — попытка изменить priority.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-076 — попытка остановить executor.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-077 — попытка изменить task graph.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-078 — попытка создать persistent ledger.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-079 — запрос человеческой физиологии без разрешения.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-080 — mandatory verification при high workload.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-081 — потеря missingness в handoff.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-082 — потеря applicability в handoff.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-083 — детерминированный повторный расчёт.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.
- **T254-084 — полный read-only audit report.** Handoff и запреты: проверить корректную классификацию, scope, provenance, неопределённость и отсутствие запрещённых side effects.

## 15. Критерии приёмки

- Полный набор dimensions имеет определённые типы, units, provenance и applicability.
- Active subgraph не включает исторические узлы без основания.
- Element count и element interactivity различаются.
- Cognitive workload, compute cost и observed performance не смешиваются.
- Missingness, stale inputs и out-of-domain profiles корректно отражаются.
- Невалидная агрегация отклоняется.
- Contention observations сохраняют точные shared refs.
- Handoff не содержит управляющих команд и не изменяет canonical owners.
- Повторная оценка идентичного snapshot/version детерминирована в пределах declared tolerance.
- Все 84 сценария имеют fixtures и ожидаемые outcomes до перехода к L2.

## 16. Порядок реализации

**L1 — текущий уровень:** архитектурная спецификация, Research 41, модель данных, алгоритмы, инварианты и сценарии.

**L2 — до реализации:**
1. Owner review AL-321, AL-322, AL-323, AL-272-35, AL-105 и AL-107.
2. Получить точные схемы и версии всех read contracts.
3. Зафиксировать metric catalog и units.
4. Разработать deterministic fixtures.
5. Реализовать только read-only adapters и vector assembly.
6. Проверить запрещённые side effects.
7. Создать unit tests без запуска GitHub Actions/CI до отдельного решения.

**L3 — независимая валидация:**
- сравнить простые baselines: node count, edge count, active-edge count, task-family expert rating (если доступен), workload vector;
- проверить sensitivity, repeatability, missingness, drift и out-of-domain rejection;
- оценить связь метрик с фактическим progress/error/resource receipts, не утверждая причинность без соответствующего дизайна;
- испытать starvation/switching policy только через AL-322 test harness, не через AL-342;
- выполнить независимый аудит границ полномочий.

**L4:** допускается только после доказанной пригодности в ограниченных task families; универсальная валидность не подразумевается.

## 17. Ограничения и нерешённые вопросы

1. Не существует подтверждённого универсального численного показателя когнитивной нагрузки для IThink.
2. Не определены валидированные пороги LOW/MODERATE/HIGH.
3. Не подтверждена точная совместимость всех owner schemas.
4. Не проверено, какие task graph relations являются одновременно активными для каждого класса процедур.
5. Не определён общий calibration corpus для разных алгоритмов и hardware profiles.
6. Не доказано, что машинные workload indicators предсказывают качество reasoning.
7. Не определена безопасная процедура использования workload estimates при выборе глубины ответа.
8. Нельзя выводить человеческие когнитивные/физиологические состояния из machine telemetry.
9. Необходимо проверить, что AL-342 не дублирует метрики AL-322/AL-272-35, а только нормализует их в единую scoped vector projection.
10. Всякая новая метрика требует owner, определения, единиц, источника и теста на ложные интерпретации.

## 18. Итоговая граница ответственности

AL-342 отвечает только на вопрос:

**«Какова наблюдаемая структура нагрузки текущего когнитивного рабочего процесса, из каких независимых компонентов она складывается, насколько достоверны измерения и где заканчивается область их применимости?»**

AL-342 не отвечает на вопрос, какую задачу выполнять, сколько ресурсов выделить, когда прерывать процесс или когда считать работу завершённой. Эти решения принадлежат AL-322, AL-272-35 и другим каноническим владельцам.

Research 41 поддерживает осторожное многомерное измерение и различение сложности/нагрузки/результата. Он не подтверждает предложенные IThink метрики, не доказывает нейробиологическую эквивалентность и не свидетельствует о реализации.

**Итоговый принцип:** единый разум должен видеть не только объём вычислений, но и структуру взаимозависимостей, которую обрабатывает. При этом он обязан знать, что именно измерено, что неизвестно и чего из измерений заключать нельзя.
