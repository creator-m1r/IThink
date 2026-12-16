# IThink — аудит архитектуры алгоритмов обработки информации и выявление следующего вычислительного пробела

**Дата аудита:** 2026-12-16  
**Область:** docs/architecture, docs/experiments, docs/sources, C++ reference experiments, AGENTS.md и runtime module map.  
**Метод:** проверка именованных документов по GitHub, чтение смежных спецификаций, сопоставление ответственности, поиск дублирующих функций, проверка научных оснований и определение отдельного реализуемого пробела.  
**Правило проекта:** ITHINK_NO_SIMPLIFICATION = TRUE. Этот аудит — дополнительный слой навигации и не заменяет полные алгоритмические спецификации.

## 1. Результат проверки структуры

В docs/architecture на дату аудита обнаружено 236 файлов. Крайняя последовательность специализированных алгоритмов в серии AL-AR04 включает AL-163–175. Runtime map содержал 94 тематических раздела до внесения AL-176. В C++ проекте уже были отдельные CMake/CTest reference targets для AL-129.

Наличие спецификаций не означает реализацию. Для каждого алгоритма далее отдельно различаются:
- архитектурно описан;
- имеет reference implementation;
- проходит автоматические тесты;
- прошёл независимое воспроизведение;
- прошёл прикладную/физическую проверку;
- интегрирован в production runtime.

Эти уровни нельзя сливать в один статус.

## 2. Нормативные ограничения аудита

AGENTS.md подтверждает обязательную константу ITHINK_NO_SIMPLIFICATION = TRUE. Значимое изменение должно быть дополнением, сохраняющим шаги, альтернативы, ограничения, источники, историю, ошибки и трассируемость. Неизвестные сведения отмечаются как неизвестные.

Единая когнитивная архитектура IThink — одна Cognitive Identity, единая иерархия целей, общий Working State и Long-Term Memory. Внутренние навыки, процедуры, workers и вычислительные узлы не становятся самостоятельными разумами.

## 3. Сопоставление существующих контуров

### 3.1. Provenance, зависимость свидетельств и belief revision

| Алгоритм | Уже описанная функция | Решение аудита |
|---|---|---|
| AL-030 | ProvenanceGraph, source lineage, common-source dependency, evidence independence, trust раздельно от claim confidence | Не создавать повторный dependency/provenance алгоритм |
| AL-037 | Научный evidence synthesis, cross-experiment integration | Сохранить владельцем синтеза научных свидетельств |
| AL-042 | Claim lifecycle и governed knowledge promotion | Сохранить владельцем статуса научного знания |
| AL-053/054 | Валидация результатов, противоречия и калибровка | Сохранить владельцами проверки и разрешения конфликтов |
| AL-068 | Argument graphs и revisable consensus | Сохранить владельцем управляемого разногласия |
| AL-097 | Evidence accumulation, source-dependency graph, duplicate avoidance, support/contradiction и belief revision | Не создавать повторный алгоритм накопления свидетельств |
| AL-146 | Evidence dependency groups, uncertainty vector, calibration и drift monitoring | Использовать для неопределённости и calibration, не дублировать |

Вывод: evidence lineage и protection from double counting уже присутствуют в AL-030/097/146. Это не является следующим незакрытым модулем.

### 3.2. Решения и активное получение информации

| Алгоритм | Уже описанная функция | Решение аудита |
|---|---|---|
| AL-032 | Decision utility, consequences, risk-sensitive choice | Владелец полезности и риск-чувствительного решения |
| AL-039 | Cost-aware acquisition, diagnostic query planning, NetVOI | Владелец стоимости получения свидетельства |
| AL-040 | Adaptive exploration and active experimental design | Владелец активного экспериментального выбора |
| AL-096 | Safe exploration, EIG, cost/risk, authorization and stopping | Владелец общего безопасного цикла исследования |
| AL-123 | Robust experimental selection, model adequacy and misspecification | Владелец robust model-selection governance |
| AL-129 EXP-129-HD-04/05/06 | Синтетические EIG/EVSI, prior/noise sensitivity и affine REIG reference fixture | Сохранить как ограниченный вычислительный эксперимент, не переписывать общую архитектуру AL-096/123 |

Вывод: новые модули не должны создавать альтернативный общий decision utility, safety gate или acquisition policy.

### 3.3. Временная структура, drift и режимы

| Алгоритм | Уже описанная функция | Незакрытая граница, выявленная аудитом |
|---|---|---|
| AL-130 | Cognitive trace, provenance, execution dependency and deterministic replay | Не является отдельным online posterior filter over run lengths |
| AL-149 | Временная онтология, интервалы, временная идентичность и обнаружение границ событий | Семантика времени/событий не заменяет статистическую online recursion |
| AL-150 | Predictive event segmentation, построение эпизодов и обновление event models | Оценивает осмысленные событийные границы; не хранит распределение вероятностей длительности текущего статистического сегмента |
| AL-164 | Observability-aware latent-state reconstruction and dynamic estimation | Восстанавливает скрытое состояние при заданной модели, но не является отдельным run-length changepoint filter |
| AL-166 | Sampling-aware temporal causal reconstruction, aliasing, clocks, latency and temporal identifiability | Определяет временную разрешимость и ограничения наблюдений, но не строит BOCPD posterior |
| AL-146 | Uncertainty calibration, drift monitor and information-seeking | Drift monitoring описан как общая процедура; специализированная recursive run-length belief update не выделена |

Вывод: архитектура различает временные данные, семантические события, скрытые состояния, дрейф и модельные расхождения, но в рассмотренных спецификациях не найден отдельный исполняемый контур, который инкрементально вычисляет P(run length | observations) и сохраняет все допустимые длины последнего сегмента.

## 4. Новый вычислительный пробел и решение

Создан AL-176 — Bayesian Online Change-Point Detection, Run-Length Belief и мониторинг смены статистического режима.

Его единственная специализированная ответственность:
- online posterior по run length;
- reset/growth transition;
- hazard function и prior длительности сегмента;
- predictive likelihood каждого run hypothesis;
- current-boundary probability;
- recent-change probability;
- MAP run length, entropy и predictive log evidence.

AL-176 не является:
- семантической сегментацией событий;
- causal discovery;
- механизмной идентификацией;
- sensor calibration;
- общим drift classifier;
- decision utility engine;
- разрешением на внешнее действие.

### 4.1. Почему отдельная спецификация оправдана

BOCPD имеет конкретную математическую рекурсию и собственный state object: posterior по run lengths. Эта структура не тождественна общему drift flag в AL-146 или boundary candidate в AL-150.

Новый модуль передаёт CandidateRegimeChange в:
- AL-130 для диагностики provenance/execution/measurement discrepancies;
- AL-146 для uncertainty/calibration status;
- AL-166 для temporal sampling validity;
- AL-150 для semantic event evaluation;
- AL-149 для temporal identity and interval representation.

Ни один из этих потребителей не переопределяется новым модулем.

## 5. Научные основания, отобранные для AL-176

1. Adams & MacKay (2007): online Bayesian inference over run length; hazard and predictive likelihood recursion. Foundational BOCPD formulation.
2. Pishchagina et al. (2025 online / 2026 journal issue): online multivariate changepoint detection and computational geometry; exact/approximate regimes depend on dimensionality and sparsity.
3. Xu et al. (2025): review of deep-learning CPD and its challenges in generalization and interpretability.
4. Cui et al. (2025): online multiple changepoint detection with FDR control and data fission; detection candidate and controlled multiple declarations are distinct.
5. Tang et al. (2026, arXiv preprint): online robust mean change detection with heavy-tailedness and dynamic Huber contamination; motivation for a later robust likelihood branch, not implemented in AL-176 baseline.
6. Nguyen et al. (2026, eLife): error-driven and uncertainty-driven event boundaries have partially distinct neural dynamics in the studied tasks; this reinforces the separation between statistical CPD and semantic event segmentation, but it does not equate the brain to BOCPD.

## 6. Результат реализации AL-176

Созданы:
- docs/architecture/00AR-04_AL-AR04-176_BAYESIAN_ONLINE_CHANGE_POINT_DETECTION_RUN_LENGTH_POSTERIOR_AND_REGIME_CHANGE_MONITORING.md;
- cpp/experiments/al176_online_changepoint/main.cpp;
- cpp/experiments/al176_online_changepoint/CMakeLists.txt;
- docs/experiments/59_AL176_BAYESIAN_ONLINE_CHANGE_POINT_REFERENCE_EXPERIMENT.md.

C++20 reference implementation uses:
- one-dimensional normal observations;
- known observation variance;
- normal prior for unknown segment mean;
- constant hazard in the fixture;
- full unpruned run-length support for the finite test sequence;
- log-sum-exp normalization;
- ten internal tests.

Local compile with GCC C++20 and strict warnings completed without diagnostics. Runtime result: 10/10 internal checks passed. This is a synthetic reference result, not production readiness or real-world calibration.

## 7. Структурные замечания, не исправляемые автоматически

### 7.1. Повторный идентификатор AL-113

В docs/architecture найдены два самостоятельных файла с AL-AR04-113 в названии и заголовке:
- 00AR-04_AL-AR04-113_UNIFIED_COGNITIVE_STATE_REPRESENTATION_SITUATION_AWARENESS_STATE_ESTIMATION_WORLD_MODEL_SYNCHRONIZATION_GOVERNANCE.md;
- 00AR-04_AL-AR04-113_UNIFIED_COGNITIVE_STATE_REPRESENTATION_SITUATION_AWARENESS_WORLD_MODEL_SYNCHRONIZATION_GOVERNANCE.md.

Документы заметно различаются по размеру, формулировке, предшественникам и структуре; первый также явно упоминает резервирование номера. Аудит фиксирует collision of stable IDs, но не объединяет, не удаляет и не перенумеровывает их без поэлементной проверки происхождения и утверждённого canonical identity. Это отдельная архитектурная задача.

### 7.2. Состояние зрелости

Большая часть AL-AR04 является L1 specification. Наличие подробных процедур, инвариантов и тест-планов не означает, что весь механизм реализован. C++ reference fixture AL-176 подтверждает только выбранную одномерную Gaussian постановку и её локальные проверки.

## 8. Приоритетные следующие рубежи

1. Провести отдельное разрешение collision AL-113 с поэлементной трассировкой обеих спецификаций; не терять содержания.
2. Для AL-176 добавить randomized/seeded synthetic campaigns, detection-delay distribution and false-alarm calibration.
3. Сравнить unpruned BOCPD с pruning/approximation при измерении потерянной posterior mass.
4. Добавить отдельную robust heavy-tailed / contamination observation model; не маскировать её под Gaussian baseline.
5. Добавить count, Bernoulli and multivariate observation models с отдельными predictive likelihood и test suites.
6. Провести независимую cross-language reference implementation и cross-compiler/device conformance.
7. Подключать AL-176 к AL-130/146/150 только через versioned typed records, не изменяя владельцев этих алгоритмов.

## 9. Вывод

Основная архитектура обработки информации уже покрывает provenance, dependency-aware evidence fusion, belief revision, calibration, active inquiry, event segmentation, latent-state estimation и causal/temporal identifiability. Новый AL-176 добавляет отдельный математически определённый слой online statistical change-point inference, которого не следует путать с семантическим обнаружением событий или причинным объяснением смены режима.

Аудит и reference fixture не доказывают AGI или сознание. Они расширяют проверяемую архитектуру процедур обработки информации и сохраняют чёткое различие между гипотезой, статистическим свидетельством, подтверждённым фактом и действием.