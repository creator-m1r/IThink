# AL-AR04-345 — Cross-Model Degradation Attribution & Shared-Cause Diagnosis

**ID:** AL-AR04-345  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-344  
**Research:** 44  
**Validation:** EXP-257  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

---

## 1. Назначение

AL-345 диагностирует совместную деградацию нескольких моделей/предикторов/оценивателей и строит evidence-grounded гипотезы о возможных общих причинах.

Центральный вопрос:

**Если несколько моделей одновременно стали хуже объяснять наблюдения или давать ненадёжные результаты, что именно изменилось: мир, наблюдательная система, источник данных, общая предпосылка, оценочный контур или отдельные модели?**

AL-345 не пересматривает модели. Он формирует диагностический пакет, который позволяет владельцам существующих механизмов принять дальнейшие решения.

## 2. Проблема

Одинаковый симптом — рост ошибок нескольких моделей — может иметь разные причины:
- изменился физический или социальный процесс;
- датчик сместился, деградировал или замер;
- изменился источник, формат, единицы или временная разметка;
- общий preprocessing начал искажать входы;
- изменились определения labels или evaluation pipeline;
- нарушилась общая предпосылка нескольких моделей;
- изменился состав популяции/объектов/условий;
- изменился причинный механизм;
- одновременно деградировали несколько независимых моделей;
- сигнал возник из-за временной зависимости, пропусков или ошибки сопоставления;
- данных недостаточно для различения причин.

Если система объединяет все симптомы в общий score, она теряет локализацию. Если голосует большинством моделей, несколько моделей с общей ошибочной зависимостью могут подтвердить одну и ту же ошибку. Если сразу обновляет модели, то может закрепить неверное объяснение.

## 3. Архитектурная граница и владельцы

AL-345 владеет только **cross-model diagnostic attribution**: синхронизацией диагностических сигналов, зависимостно-осведомлённым анализом совместной деградации, построением гипотез общих причин и подготовкой handoff.

| Владелец | Каноническая ответственность | Контракт AL-345 |
|---|---|---|
| AL-095 | prediction-error decomposition, surprise/anomaly and revision signals | потребляет его типизированные error traces |
| AL-147 | partially observable world model and belief-state management | потребляет belief/observation uncertainty refs |
| AL-176 | Bayesian online change-point detection and run-length posterior | потребляет change-point candidates; не реализует BOCPD |
| AL-217 | causal mechanism change and nonstationary causal model evolution | передаёт causal-change candidates |
| AL-329 | forecast reliability surveillance and degradation governance | потребляет forecast degradation incidents |
| AL-330 | change request, revision lifecycle, impact closure, candidate validation, approvals and post-change verification | передаёт diagnostic evidence package; AL-330 решает, открывать ли ChangeCase |
| AL-065 | canonical knowledge dependency graph and impact propagation | читает dependency graph snapshot |
| AL-340 | claim/source provenance and lineage | читает provenance/dependency refs |
| AL-344 | task-scoped model portfolio coverage and typed model relations | читает portfolio map и model scope |
| AL-345 | cross-model degradation attribution | владеет только этой диагностической проекцией |

AL-345 не:
- реализует новые change-point detectors;
- повторяет алгоритмы drift detection;
- выполняет causal discovery или причинную идентификацию;
- решает истинность гипотез или обновляет belief state;
- изменяет confidence/epistemic status canonical claims;
- выполняет data reconciliation с перезаписью наблюдений;
- выбирает/обучает/переобучает модель;
- создаёт candidate revision;
- инициирует commit, rollback, retirement или unlearning;
- заменяет dependency graph AL-065;
- создаёт второй registry моделей или второй event ledger.

## 4. Исследовательские основания и пределы переноса

Research 44 объединяет работы о group concept drift across multiple streams, multi-signal drift detection with delayed labels, analytical redundancy, multi-model sensor fault detection, correlated condition-monitoring streams и triangulation data/target/concept drift.

Из них следуют инженерные ограничения:
1. Совместные слабые сигналы могут быть информативнее изолированных, но не становятся автоматическим доказательством общей причины.
2. Несколько типов сигналов нужно сохранять отдельно.
3. Ошибка модели может быть следствием сенсора, источника, preprocessing, environment или самой модели.
4. Residual — диагностический симптом, а не идентификатор отказа.
5. Корреляция, временная синхронность и причинная связь — разные отношения.
6. Задержка меток и отсутствие обратной связи должны быть представлены явно.
7. Коррелированные потоки нарушают IID-предпосылки многих тестов.
8. Диагностика должна возвращать INDETERMINATE, если причины неразличимы.

Научные публикации не доказывают, что данный архитектурный механизм обладает человеческим мышлением или универсальной причинной диагностикой.

## 5. Терминология

- **Model monitoring signal:** наблюдаемая метрика/событие, связанное с поведением конкретной модели.
- **Residual:** разница между наблюдаемым и ожидаемым значением по declared model contract.
- **Group degradation:** временно согласованное ухудшение сигналов нескольких моделей.
- **Common-cause candidate:** гипотеза общего источника/условия/зависимости, способного объяснить часть наблюдаемого group degradation.
- **Shared dependency:** общий upstream источник, sensor, transformation, dataset, label, assumption, code component или environment.
- **Measurement fault:** сбой наблюдательной цепочки: bias, drift, freeze, dropout, saturation, unit/time/calibration error.
- **Environment shift:** изменение реальных условий/популяции/режима системы.
- **Data drift:** изменение распределения входных данных.
- **Target shift:** изменение распределения целевой переменной/prevalence.
- **Concept/conditional drift:** изменение условной связи между inputs и outcomes.
- **Analytical redundancy:** использование declared отношений между измерениями/модельными выходами для диагностики несогласованности.
- **Diagnostic identifiability:** возможность различить альтернативные причины по доступным данным и ограничениям.
- **Discriminating observation:** наблюдение/тест, результаты которого различаются для конкурирующих причин.
- **INDETERMINATE:** причины пока неразличимы; это корректный результат, не ошибка системы.

## 6. Формальная модель

Пусть (M={m_1,ldots,m_n}) — declared portfolio models, а (S_i(t)) — диагностический вектор модели (m_i) в момент/окне (t):

[
S_i(t)={r_i(t),q_i(t),u_i(t),d_i(t),y_i(t),n_i(t),p_i(t)}
]

где:
- (r_i) — residual/error traces;
- (q_i) — calibration/quality signals;
- (u_i) — uncertainty;
- (d_i) — input/data shift signals;
- (y_i) — outcome/label evidence;
- (n_i) — sample and missingness metadata;
- (p_i) — provenance/dependency refs.

Для каждой модели сохраняется собственный сигнал. Никакой обязательной свёртки в один scalar нет.

Shared dependency graph (G_D=(V,E)) содержит модели и upstream dependencies. Общая зависимость — это путь от одного upstream node к двум или более моделям в конкретной версии graph snapshot. Наличие общего пути создаёт candidate explanation, но не доказывает причинность.

Для каждой cause hypothesis (h_j) формируется:

[
H_j=langle affected, expected_pattern, dependency_path,
support, counterevidence, discriminators, uncertaintyangle
]

Переход к verdict возможен только при проверяемой связи между наблюдаемым pattern и гипотезой. При observational equivalence нескольких гипотез verdict остаётся INDETERMINATE.

## 7. Диагностические классы причин

1. SHARED_SOURCE_FAULT — общий источник данных ошибочен/изменился.
2. MEASUREMENT_FAULT — sensor, measurement device, clock, calibration or acquisition path.
3. PREPROCESSING_FAULT — общая трансформация, парсер, unit conversion, feature extraction.
4. ENVIRONMENT_SHIFT — реальные внешние условия/популяция/режим изменились.
5. SHARED_ASSUMPTION_FAILURE — общая предпосылка моделей больше не выполняется.
6. LABEL_PIPELINE_SHIFT — изменились label definitions, annotation, reference truth or evaluation pipeline.
7. MODEL_SPECIFIC_FAILURE — проблема локальна для одной модели/семейства.
8. MULTIPLE_CAUSES — одновременно действуют несколько причин.
9. DEPENDENCY_UNKNOWN — graph неполон, общая зависимость не установлена.
10. UNKNOWN — нет достаточного объяснения.

Эти классы — диагностические hypotheses, не mutually exclusive facts. Система может удерживать несколько гипотез и их совместные варианты.

## 8. Сигналы, которые нельзя смешивать

| Сигнал | Что наблюдается | Чего он сам по себе не доказывает |
|---|---|---|
| Input/data shift | входные признаки изменились | что изменилась условная связь или физический механизм |
| Target shift | изменилась частота/распределение outcomes | что модельная структура неверна |
| Conditional/concept change | изменена связь input→outcome | какая причина вызвала изменение |
| Residual increase | prediction error вырос | идентичность неисправного компонента |
| Calibration drift | confidence перестал соответствовать частоте outcomes | источник нарушения |
| Sensor/source fault | measurement chain подозрительна | что реальный объект не изменился одновременно |
| Shared model degradation | несколько моделей деградировали | общий cause |
| Model disagreement | модели дают разные выводы | какая модель правильная |

## 9. Алгоритмы AL345.01–AL345.36

### AL345.01 — Приём портфельного диагностического запроса

Получить audit window, phenomenon, model refs, monitoring contracts, context, expected outputs, known dependencies и time alignment; отсутствующие данные не заполнять догадками.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.02 — Разрешение владельцев моделей

Получить canonical owner, immutable model version и разрешённый read-only monitoring endpoint; отсутствующий или конфликтующий owner маркирует OWNER_UNAVAILABLE.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.03 — Фиксация диагностического baseline

Зафиксировать baseline versions, residual definitions, monitoring policies, source snapshots, units, sampling cadence и cutoff.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.04 — Нормализация временных окон

Сопоставить timestamps, event time, ingestion time, label arrival time, timezone, clock skew и допустимое окно задержки.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.05 — Сбор индивидуальных диагностических сигналов

Получить residuals, prediction errors, calibration, uncertainty, feature/input shift, outcome metrics и quality indicators отдельно для каждой модели.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.06 — Типизация сигналов

Разделить observed residual, inferred anomaly, distribution shift, label/outcome degradation, calibration drift, sensor/source alert и missing feedback.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.07 — Проверка сопоставимости метрик

Учитывать единицы, scales, loss functions, prediction horizons, populations и target definitions; не нормализовать несопоставимые показатели одним произвольным коэффициентом.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.08 — Построение временной панели сигналов

Сформировать panel с per-model values, uncertainty, sample counts, temporal dependence, missingness и timestamps.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.09 — Получение dependency subgraph

Запросить у AL-065/AL-340/owners read-only связи моделей с общими источниками, сенсорами, preprocessing, features, labels, datasets, assumptions, code и environment.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.10 — Классификация общих upstream зависимостей

Разделить shared observation, shared source, shared transformation, shared label/evaluation, shared model component, shared assumption и shared environment dependencies.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.11 — Выявление групп одновременной деградации

Обнаружить временно согласованные изменения сигналов нескольких моделей, сохраняя исходные серии и условия обнаружения.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.12 — Проверка базовой частоты совпадений

Сравнить наблюдаемую синхронность с baseline co-occurrence, seasonal patterns, sampling cadence и expected correlation.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.13 — Корреляционная структура ошибок

Оценить совместную динамику residuals/error events с учетом temporal autocorrelation, sample overlap и common evaluation data; correlation не считать причинностью.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.14 — Разделение индивидуальных и групповых сигналов

Определить модели с уникальной деградацией, общей деградацией кластера, смешанным сигналом и недостаточными наблюдениями.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.15 — Проверка входного distribution shift

Сопоставить входные распределения и feature availability по моделям и источникам; отдельно фиксировать covariate shift и unsupported regions.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.16 — Проверка target/outcome shift

При доступных метках оценить prevalence/base-rate changes и target distribution shift; label delay/missingness явно учитываются.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.17 — Проверка conditional/concept change

Сравнить условные связи input→outcome только при достаточных и валидных outcome labels; не выводить concept drift из input shift одного.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.18 — Проверка measurement/source fault candidates

Проверить sensor/source bias, drift, freeze, dropout, saturation, unit change, timestamp error, calibration fault и preprocessing corruption.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.19 — Проверка аналитической избыточности

Использовать declared physical/statistical constraints и альтернативные измерительные пути; проверять observability и distinguishability prerequisites.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.20 — Проверка общей модели-предпосылки

Найти shared assumptions, ontology, boundary conditions, constants, reference tables и upstream abstractions, от которых зависят деградирующие модели.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.21 — Проверка evaluation/label pipeline

Проверить изменения label definitions, annotator policy, evaluation code, reference truth, sampling and delayed feedback.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.22 — Проверка внешнего regime change

Сопоставить события среды, operating conditions, population/context changes и causal regime indicators, не объявляя их причиной без подтверждения.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.23 — Формирование конкурирующих cause hypotheses

Создать типизированные диагностические гипотезы: SHARED_SOURCE_FAULT, MEASUREMENT_FAULT, PREPROCESSING_FAULT, ENVIRONMENT_SHIFT, SHARED_ASSUMPTION_FAILURE, LABEL_PIPELINE_SHIFT, MODEL_SPECIFIC_FAILURE, MULTIPLE_CAUSES, UNKNOWN.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.24 — Проверка предсказаний гипотез

Для каждой cause hypothesis определить expected affected models, unaffected controls, residual pattern, timing, counterevidence и discriminating observations.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.25 — Проверка независимости диагностических свидетельств

Установить общие datasets, source lineage, transformations, labels, evaluation pipelines и copied model outputs; предотвращать double counting.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.26 — Учет задержек и неполной обратной связи

Разделить preliminary signals от confirmed outcomes; не интерпретировать отсутствие labels как отсутствие ошибок.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.27 — Учет временной зависимости

Проверить autocorrelation, repeated measures, overlapping windows, shared subjects/events и clustering; применять только допустимые процедуры сравнения.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.28 — Проверка альтернативных объяснений

Проверить seasonality, workload change, population mix, missingness, sampling change, clock skew, interventions and feedback loops.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.29 — Оценка идентифицируемости причины

Определить, различимы ли cause hypotheses на текущих данных; при observational equivalence вернуть INDETERMINATE.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.30 — Определение локализации отказа

Сформировать candidate failure domain и минимальный upstream cut set, объясняющий наблюдаемый cluster; unknown dependency blocks definitive localization.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.31 — Формирование диагностического evidence package

Собрать per-model traces, dependency paths, signal quality, temporal alignment, hypotheses, counterevidence, uncertainty and provenance.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.32 — Проверка границ владельцев

Не запускать change request или model update; определить точного downstream owner по типу сигнала и необходимости пересмотра.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.33 — Передача detector/change signals владельцам

Направить residual decomposition в AL-095, partial observability в AL-147, change-point posterior в AL-176, causal mechanism changes в AL-217, forecast degradation в AL-329.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.34 — Передача revision proposal evidence в AL-330

Если требуется изменение модели, подготовить typed diagnostic handoff с target refs, exact versions, cause hypotheses, dependencies, risks and unknowns; AL-330 самостоятельно открывает ChangeCase.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.35 — Формирование cross-model diagnosis report

Выдать SHARED_CAUSE_SUPPORTED, SHARED_CAUSE_CANDIDATE, MODEL_SPECIFIC_DEGRADATION, MULTIPLE_CAUSES, NO_GROUP_DEGRADATION, INDETERMINATE или INSUFFICIENT_DATA с обоснованием.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.

### AL345.36 — Детерминированное завершение и replay

Зафиксировать snapshots, time alignment, signal definitions, dependency graph version, algorithms, outputs, unknowns and hashes; повторный аудит тех же inputs воспроизводим.

**Выход:** типизированная read-only диагностическая запись с exact refs, versions, timestamps, provenance, uncertainty и reason codes. Никаких canonical writes.


## 10. Инварианты INV345-01–INV345-44

- **INV345-01:** Каждый аудит ограничен declared model portfolio, phenomenon, context и time window.
- **INV345-02:** Все модели разрешаются через canonical refs и authoritative owners.
- **INV345-03:** Каждый model snapshot/version фиксируется до анализа.
- **INV345-04:** AL-345 использует read-only interfaces и не меняет canonical model state.
- **INV345-05:** AL-345 не владеет prediction-error decomposition.
- **INV345-06:** AL-095 сохраняет ownership decomposition and interpretation of prediction errors.
- **INV345-07:** AL-147 сохраняет ownership belief-state filtering and partial observability.
- **INV345-08:** AL-176 сохраняет ownership Bayesian online change-point detection.
- **INV345-09:** AL-217 сохраняет ownership causal mechanism change diagnosis.
- **INV345-10:** AL-329 сохраняет ownership forecast reliability surveillance.
- **INV345-11:** AL-330 сохраняет ownership change request, revision lifecycle, impact closure, approvals and post-change verification.
- **INV345-12:** AL-065 сохраняет ownership canonical dependency graph and impact propagation.
- **INV345-13:** AL-340 сохраняет ownership provenance and claim/source lineage.
- **INV345-14:** AL-344 сохраняет ownership model portfolio coverage and typed model relations.
- **INV345-15:** Одновременная деградация не доказывает общую причину.
- **INV345-16:** Корреляция residuals не доказывает причинную связь.
- **INV345-17:** Отсутствие корреляции не исключает редкую общую причину.
- **INV345-18:** Индивидуальные residual series сохраняются после групповой агрегации.
- **INV345-19:** Метрики с разными units/loss/horizon не сравниваются без declared mapping.
- **INV345-20:** Input shift не тождественен concept drift.
- **INV345-21:** Target prevalence shift отделён от conditional relationship change.
- **INV345-22:** Concept drift не утверждается без достаточных outcome/label evidence.
- **INV345-23:** Delayed labels и missing outcomes имеют явные статусы.
- **INV345-24:** Missing label не трактуется как correct prediction.
- **INV345-25:** Sensor/source fault отделён от external world change.
- **INV345-26:** Preprocessing and evaluation pipeline changes рассматриваются как самостоятельные cause candidates.
- **INV345-27:** Shared assumptions и shared data dependencies фиксируются отдельно.
- **INV345-28:** Model independence не доказывает independence of diagnostic evidence.
- **INV345-29:** Общие datasets и copied outputs не считаются независимыми подтверждениями.
- **INV345-30:** Analytical redundancy применяется только при declared model and observability assumptions.
- **INV345-31:** Residual является symptom, а не fault identity.
- **INV345-32:** Temporal autocorrelation и repeated measures учитываются.
- **INV345-33:** Нарушение IID предпосылок блокирует некорректные significance claims.
- **INV345-34:** Каждая cause hypothesis имеет expected pattern and discriminating observation.
- **INV345-35:** Counterevidence сохраняется для каждой cause hypothesis.
- **INV345-36:** Observationally indistinguishable causes дают INDETERMINATE.
- **INV345-37:** Неизвестные dependency edges запрещают definitive common-cause localization.
- **INV345-38:** Несколько одновременно действующих причин допускаются.
- **INV345-39:** Отсутствие group degradation не доказывает отсутствие individual degradation.
- **INV345-40:** Cross-model diagnosis не меняет confidence или epistemic status исходных моделей.
- **INV345-41:** Diagnostic report не инициирует automatic retraining, update, rollback или canonical write.
- **INV345-42:** Revision need передаётся в AL-330 как evidence handoff, не как commit authorization.
- **INV345-43:** Raw observations не перезаписываются reconciled/estimated values.
- **INV345-44:** Каждый verdict ограничен snapshots, monitoring contracts, context and cutoff.
- **INV345-45:** Повтор одинакового аудита при одинаковых inputs/rules даёт идентичный report.

## 11. Временные read-only проекции

### 1. `CrossModelDiagnosticRequest`

portfolio refs, phenomenon, context, time window, target outcomes and cutoff. Временная проекция одного audit snapshot, не отдельное хранилище.

### 2. `ModelMonitoringSnapshot`

per-model residuals, metrics, uncertainty, sample counts, source versions and monitoring policy. Временная проекция одного audit snapshot, не отдельное хранилище.

### 3. `TemporalAlignmentProjection`

event/ingestion/label times, clock skew, sampling cadence and lag windows. Временная проекция одного audit snapshot, не отдельное хранилище.

### 4. `DependencyTopologyProjection`

shared sensors, sources, transformations, datasets, labels, assumptions, components and environments. Временная проекция одного audit snapshot, не отдельное хранилище.

### 5. `ResidualCoMovementProjection`

per-model residual series, co-occurrence, correlation, autocorrelation and dependence caveats. Временная проекция одного audit snapshot, не отдельное хранилище.

### 6. `ShiftAndQualitySignalProjection`

input shift, target shift, conditional change, sensor quality, preprocessing and label-pipeline signals. Временная проекция одного audit snapshot, не отдельное хранилище.

### 7. `CauseHypothesisSetProjection`

typed common-cause hypotheses, expected patterns, counterevidence and discriminating observations. Временная проекция одного audit snapshot, не отдельное хранилище.

### 8. `FaultLocalizationProjection`

candidate failure domain, upstream dependency path, cut set, observability and unresolved edges. Временная проекция одного audit snapshot, не отдельное хранилище.

### 9. `OwnerHandoffProjection`

typed diagnostic evidence packages routed to AL-095/147/176/217/329/330 and dependency/provenance owners. Временная проекция одного audit snapshot, не отдельное хранилище.

### 10. `CrossModelDiagnosisReport`

scoped verdict, affected models, hypotheses, evidence, uncertainty, limitations and replay hash. Временная проекция одного audit snapshot, не отдельное хранилище.

## 12. Интеграционные контракты

### 12.1. AL-095
Поставляет decomposed prediction-error traces, anomaly types, context and model version. AL-345 не пересчитывает decomposition.

### 12.2. AL-147
Поставляет observation/belief uncertainty, missingness and partial-observability metadata. AL-345 не обновляет belief state.

### 12.3. AL-176
Поставляет change-point posterior/run-length candidates and detector validity. AL-345 не заменяет statistical detector.

### 12.4. AL-217
Поставляет causal mechanism change candidates, regime hypotheses and invariant failures. AL-345 не adjudicates causal mechanisms.

### 12.5. AL-329
Поставляет forecast degradation and reliability surveillance incidents.

### 12.6. AL-065 / AL-340 / AL-344
Поставляют versioned dependency, provenance and model portfolio projections. Unknown edges remain explicit.

### 12.7. AL-330
Получает diagnostic evidence package as an input to its existing ChangeRequest lifecycle. AL-345 cannot open, approve or commit a change itself.

## 13. Жизненный цикл аудита

`REQUESTED → OWNER_RESOLUTION → SNAPSHOT_CAPTURE → TIME_ALIGNMENT → SIGNAL_COLLECTION → SIGNAL_TYPING → DEPENDENCY_TOPOLOGY → GROUP_PATTERN_ANALYSIS → CAUSE_HYPOTHESIS_FORMATION → DISCRIMINATION_AUDIT → IDENTIFIABILITY_CHECK → DIAGNOSIS_REPORT → OWNER_HANDOFF → REPORTED`.

Допустимые промежуточные состояния:
- PARTIAL_INPUT;
- OWNER_UNAVAILABLE;
- TIME_ALIGNMENT_FAILED;
- DEPENDENCY_GRAPH_INCOMPLETE;
- LABELS_PENDING;
- NON_COMPARABLE_SIGNALS;
- INSUFFICIENT_DATA;
- INDETERMINATE;
- STALE_SNAPSHOT;
- FAILED.

## 14. Ошибки и защитные реакции

- Missing model owner → OWNER_UNAVAILABLE.
- Missing residual definition → SIGNAL_NOT_COMPARABLE.
- Unit mismatch → NORMALIZATION_REQUIRED; no implicit conversion.
- Missing labels → LABELS_PENDING; no concept-drift assertion.
- Common timestamp but no dependency path → SIMULTANEOUS_ONLY, not common cause.
- Shared source with unknown integrity → SHARED_SOURCE_CANDIDATE.
- Strong residual correlation with temporal dependence → dependence caveat and appropriate analysis only.
- Incomplete dependency graph → DEPENDENCY_UNKNOWN.
- Competing observationally equivalent causes → INDETERMINATE.
- Multiple supported causes → MULTIPLE_CAUSES.
- Canonical mutation attempt → SECURITY_VIOLATION.
- Revision request → typed handoff to AL-330, no direct mutation.

## 15. EXP-257 — 84 сценария проверки

Полный набор сценариев находится в `docs/experiments/257_AL345_CROSS_MODEL_DEGRADATION_ATTRIBUTION_VALIDATION_PLAN.md`.

## 16. Критерии приёмки

- Каждый model signal привязан к owner, exact version, context and time.
- Temporal alignment and label latency explicit.
- Shared dependency topology is versioned and read-only.
- Group degradation is separated from individual model failure.
- Data, target, conditional, measurement and evaluation changes are not conflated.
- Correlation/synchrony do not become causal verdicts.
- Shared evidence dependencies are not double-counted.
- Residuals and raw observations are preserved.
- Cause hypotheses include expected pattern, counterevidence and discriminating observations.
- Non-identifiable causes return INDETERMINATE.
- Handoffs route to existing owners.
- AL-345 never opens or commits a revision and never changes canonical state.

## 17. Уровни зрелости

**L1 — текущий:** Research 44, архитектурная спецификация, 36 алгоритмов, 44 инварианта, 10 projections and 84 validation scenarios.

**L2 — до реализации:**
1. Owner review AL-065, AL-095, AL-147, AL-176, AL-217, AL-329, AL-330, AL-340 and AL-344.
2. Inspect real monitoring contracts, residual schemas, dependency APIs and time semantics.
3. Define signal comparability and valid temporal dependence procedures per task family.
4. Create fixtures for shared and independent failure patterns, delayed labels, common-source errors and non-identifiable causes.
5. Implement read-only adapters and cross-model diagnostic engine.
6. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:**
- measure common-cause false-positive and missed-attribution rates;
- test sensor/source/environment/model-specific fault separation;
- evaluate robustness under correlated and delayed observations;
- test dependency graph incompleteness;
- measure calibration of INDETERMINATE decisions;
- verify no canonical writes or raw observation mutation.

**L4:** expand only after domain-specific validation. No universal diagnosis guarantee is assumed.

## 18. Открытые вопросы

1. Which owners expose stable typed residual contracts?
2. Which statistical comparisons remain valid under autocorrelation and overlapping windows?
3. How to handle different model output scales without arbitrary normalization?
4. How to discover shared dependencies when lineage is incomplete?
5. How to distinguish simultaneous environmental and sensor changes?
6. What constitutes a sufficiently discriminating observation for each domain?
7. How to calibrate group-level false alarms when models are not independent?
8. How to preserve privacy and access control while inspecting shared dependency topology?

## 19. Итоговый архитектурный контракт

AL-345 отвечает на вопрос:

**«Какие модели деградировали одновременно; какие у них общие источники, измерения, преобразования, данные, предпосылки и условия; какие причины объясняют наблюдаемые сигналы; какие альтернативы остаются; и можно ли вообще различить эти причины по имеющимся данным?»**

AL-345 не изменяет модели. Он объясняет, где и почему могла возникнуть проблема, и передаёт доказательный пакет владельцу соответствующего механизма.

**Главный принцип:** несколько моделей могут ошибаться одновременно не потому, что все они неверны, а потому, что они могут зависеть от одного и того же неверного наблюдения. Но общая ошибка не должна объявляться общей причиной без независимой диагностической проверки.
