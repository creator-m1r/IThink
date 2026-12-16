# AL-138 — Модель наблюдателя, перспективы познания и управление получением свидетельств

**Идентификатор:** AL-138  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Статус:** L1 — спецификация; реализация и экспериментальные результаты не заявлены.  
**Связи:** AL-01–AL-07, AL-11, AL-22–AL-23, AL-37, AL-40, AL-57–AL-58, AL-67–AL-86, AL-108, AL-115–AL-116, AL-123, AL-129–AL-137.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-138 вводит формальную модель наблюдателя и перспективы познания. Алгоритм должен представлять не только предполагаемое состояние внешнего мира, но и происхождение каждого свидетельства: кто или что наблюдало, каким каналом, из какой системы отсчёта, при каких условиях, с какой точностью, в какой момент, что осталось недоступным и какие преобразования были выполнены над исходными данными.

Центральная задача — исключить смешение:
- внешней сущности и её внутреннего представления;
- физического события и записи о событии;
- сенсорного сигнала и интерпретации сигнала;
- непосредственно измеренного значения и выведенного состояния;
- отсутствия свидетельства и свидетельства отсутствия;
- уверенности наблюдателя и истинности утверждения;
- разных перспектив и реального противоречия;
- субъективного доступа к данным и объективных свойств моделируемого мира.

AL-138 также задаёт цикл активного наблюдения: определить, что неизвестно; сформировать конкурирующие гипотезы; выбрать потенциально различающее наблюдение; оценить ожидаемую пользу, стоимость и риск; запросить или выполнить разрешённое измерение; проверить качество и независимость результата; обновить belief state и оставить полную трассу.

Алгоритм не утверждает наличие субъективного опыта или сознания. Термин «наблюдатель» здесь означает формальную вычислительную/физическую систему, имеющую интерфейсы получения данных и ограничения доступа к ним.

## 2. Научные основания

### 2.1 Частичная наблюдаемость и модели мира

Обзор Kirchner, Purschke & Knoll, *A survey of world models for physical AI with uncertainty representation and control* (2026), систематизирует world models по состояниям, временной динамике, источникам неопределённости, структурным предпосылкам, модальностям наблюдения и связи с принятием решений. Особое внимание уделено partial observability, compounding error, calibration uncertainty, rollout horizon и sim-to-real limits.

Источник: https://link.springer.com/article/10.1007/s44163-026-02122-1

Для AL-138 это означает, что наблюдатель должен быть явной частью модели: доступные каналы, наблюдательная функция, шум, задержка, поле видимости и качество измерений ограничивают то, что может быть выведено о состоянии мира.

### 2.2 Сенсор → состояние → решение

Yang, Feng & Lu, *Sensor-Driven World Models for Embodied Intelligence: A Survey of Sensor–State–Decision Modeling Across Far-Field and Near-Field Regimes* (Sensors, 2026) предлагает рассматривать sensor, state и decision layers как взаимосвязанные компоненты. В обзоре подчёркивается, что сенсорная неопределённость передаётся в неопределённость оценки состояния, затем в неопределённость прогноза и риск решения; наблюдения могут быть разреженными, асинхронными, закрытыми окклюзиями и неодинаковыми по модальности.

Источник: https://doi.org/10.3390/s26185944  
Полный текст: https://pmc.ncbi.nlm.nih.gov/articles/PMC13611280/

### 2.3 Мульт сенсорное объединение

Mittal, Gupta & Gupta, *Sensor Fusion Models in Autonomous Systems: A Review* (2026) рассматривает развитие вероятностного вывода, фильтров Калмана и частиц, rule-based подходов, ансамблей и распределённого объединения сенсорных данных.

Источник: https://doi.org/10.32604/cmc.2025.071599

Du et al., *Advancements in perception system with multi-sensor fusion for embodied agents* (Information Fusion, 2025) рассматривает объединение самооценки/собственного состояния агента и восприятия внешней сцены в различных роботизированных и автономных доменах.

Источник: https://doi.org/10.1016/j.inffus.2024.102859

### 2.4 Природа неопределённости

Cuzzolin, *Uncertainty measures: A critical survey* (Information Fusion, 2025) обсуждает разные математические трактовки неопределённости и ограничения сведения всех видов незнания к классической вероятности.

Источник: https://doi.org/10.1016/j.inffus.2024.102609

AL-138 поэтому разделяет шум измерения, неполноту наблюдения, неопределённость параметров, неоднозначность интерпретации, неизвестность модели и конфликт свидетельств. Эти категории могут требовать разных процедур разрешения.

### 2.5 Активное восприятие и выбор следующего наблюдения

*Active Visual Perception: Opportunities and Challenges* (2026) рассматривает восприятие как замкнутый цикл: информационная потребность → выбор сенсорного действия/ракурса → получение свидетельства → оценка его ценности для задачи. Полезность нового изображения определяется не фактом изменения картинки, а тем, уменьшает ли оно релевантную неопределённость, улучшает ли видимость/геометрию или решение с учётом затрат.

Источник: https://www.mdpi.com/1424-8220/26/20/6544  
Полный текст: https://pmc.ncbi.nlm.nih.gov/articles/PMC13708967/

Alsadik, Mahdi & Abdulateef, *A structured review and taxonomy of next-best-view strategies for 3D reconstruction* (2025) рассматривает выбор следующего ракурса для эффективной и более полной реконструкции 3D-сцены.

Источник: https://doi.org/10.1016/j.ophoto.2025.100098

### 2.6 Ограничения научного переноса

Перечисленные обзоры поддерживают отдельные архитектурные идеи, но не доказывают, что одна универсальная архитектура наблюдателя решает все эпистемические задачи. Активное восприятие в робототехнике нельзя без проверки переносить на научное исследование, программный анализ, социальные данные или внутреннее рассуждение. В каждом домене должны быть собственные типы источников, критерии независимости, права доступа и критерии качества.

## 3. Основные определения

**Observer** — идентифицируемая система или процедура, способная получать свидетельства из одного или нескольких каналов. Это может быть человек, датчик, робот, программа, документальный источник, измерительный комплекс или вычислительная подсистема.

**Perspective** — набор ограничений и преобразований, определяющих, какие свойства объекта доступны конкретному наблюдателю и как они представлены: позиция, frame, modality, field of view, temporal window, resolution, access rights, calibration and interpretation rules.

**Observation** — зафиксированный результат взаимодействия источника и наблюдаемого явления в определённых условиях.

**Evidence** — observation или набор observations, используемый для проверки конкретного claim/hypothesis. Само наличие evidence record не гарантирует истинность claim.

**Claim** — типизированное утверждение о мире, объекте, событии, состоянии, отношении или механизме.

**BeliefState** — версионируемое состояние оценок системы о возможных состояниях мира, включая вероятности/интервалы/множества альтернатив, происхождение и ограничения.

**Observability** — возможность восстановить или ограничить интересующее состояние по доступным наблюдениям при заданной модели, временном горизонте и предпосылках. Не следует смешивать с бытовым понятием «видно на изображении».

**ActiveObservationRequest** — запрос на получение дополнительного свидетельства с описанием цели, предполагаемого канала, стоимости, рисков, разрешений и ожидаемого различающего результата.

**PerspectiveConflict** — расхождение между свидетельствами, которое может объясняться различными frame, временем, условиями, точностью, доступом или моделью измерения.

**EpistemicGap** — конкретизированная неизвестность, для которой определены вопрос, scope, текущие свидетельства и критерий возможного разрешения.

## 4. Архитектурные принципы

1. **World ≠ WorldModel.** Модель — проверяемое представление, а не сам внешний мир.
2. **Observer ≠ ObservedEntity.** Наблюдатель и объект наблюдения имеют отдельные identity и роли.
3. **Observation ≠ Interpretation.** Исходная запись сохраняется отдельно от извлечённых признаков, классификации и вывода.
4. **Evidence ≠ Truth.** Свидетельство поддерживает/ослабляет claim в заданном scope, но не автоматически превращает его в факт.
5. **Unknown ≠ False.** Отсутствие наблюдения или доступа не является отрицательным результатом.
6. **Perspective is explicit.** Каждое свидетельство связано с перспективой и условиями наблюдения.
7. **Time is explicit.** Время события, измерения, получения и обработки не смешиваются.
8. **Frame is explicit.** Пространственные значения ссылаются на coordinate frame и calibration.
9. **Uncertainty is typed.** Aleatoric, epistemic, model, measurement, identity and interpretation uncertainty не сводятся безоговорочно к одному числу.
10. **Fusion preserves lineage.** Объединённое состояние сохраняет связи с исходными observations и трансформациями.
11. **Independence is tested.** Несколько сообщений из одного источника/общей цепочки не считаются независимыми подтверждениями.
12. **Active sensing is task-conditioned.** Следующее наблюдение выбирается под конкретный вопрос, а не ради максимального объёма данных.
13. **Information gain is not sole utility.** Учитываются стоимость, задержка, риск, доступность, качество и ожидаемая полезность.
14. **No unauthorized sensing.** Запросы к устройствам, аккаунтам, людям и физическим системам требуют полномочий и соответствующих разрешений.
15. **Abstention is valid.** Система обязана уметь сообщить, что наблюдения недостаточны или claim неидентифицируем.

## 5. Типизированная модель наблюдателя

### 5.1 ObserverRecord

Поля:
- observer_id и version;
- observer_kind: human, sensor, robot, software_process, document_source, measurement_system, model_component, other;
- owner/controller and authority scope;
- capabilities;
- unavailable capabilities;
- sensor/channel registry;
- coordinate/time frames;
- calibration references;
- access policy;
- operational status;
- known failure modes;
- provenance;
- validity interval.

Identity наблюдателя не должна автоматически наследовать достоверность или полномочия другого источника.

### 5.2 ObserverCapability

Capability:
- capability_id;
- observation modality;
- measurable variables;
- range/domain;
- resolution;
- sampling rate;
- field of view/coverage;
- latency;
- precision/accuracy characterization;
- calibration status;
- operational conditions;
- constraints;
- permission requirement;
- known blind spots.

Capability описывает допустимый диапазон возможностей, а не гарантирует, что каждое конкретное измерение качественно.

### 5.3 PerspectiveRecord

Perspective:
- perspective_id/version;
- observer_id;
- target entity/region/event;
- spatial frame and pose;
- temporal window;
- observation modality;
- field of view/coverage;
- environmental conditions;
- access scope;
- transformation pipeline;
- assumptions;
- uncertainty profile;
- provenance.

Перспектива может быть частичной, устаревшей, смещённой или недействительной для конкретного claim.

## 6. Observation и evidence model

### 6.1 ObservationRecord

ObservationRecord:
- observation_id/version;
- observer_id;
- channel/sensor_id;
- target candidate(s);
- raw payload reference or immutable digest;
- acquisition time;
- event time estimate;
- receive time;
- processing time;
- coordinate frame;
- calibration version;
- measurement units;
- observed variables;
- missing/occluded regions;
- quality metrics;
- uncertainty descriptors;
- environmental context;
- preprocessing lineage;
- access/permission context;
- integrity status.

Raw payload может храниться вне semantic registry, но record обязан ссылаться на его устойчивую идентичность и контроль целостности. Если raw payload недоступен, это ограничение явно фиксируется.

### 6.2 ObservationStatus

- raw_received;
- integrity_verified;
- partially_decoded;
- decoded;
- quality_checked;
- transformed;
- interpreted;
- fused;
- rejected;
- quarantined;
- unavailable;
- corrupted;
- expired.

Переходы между статусами фиксируются. Rejected observation не удаляется из истории: причина отказа остаётся доступной аудиту.

### 6.3 EvidenceRecord

EvidenceRecord:
- evidence_id/version;
- source observation references;
- supported/contradicted claim references;
- evidence role;
- source independence group;
- transformations and derivations;
- scope and applicability;
- temporal/spatial validity;
- quality assessment;
- uncertainty;
- alternative interpretations;
- verifier;
- provenance.

Evidence role:
- direct_measurement;
- derived_measurement;
- testimony;
- documentary_record;
- model_output;
- simulation_output;
- inference;
- analogy;
- synthetic_fixture;
- unknown_origin.

Тип evidence не является универсальной шкалой достоверности. Сравнение требует доменного критерия.

## 7. Модель наблюдательной функции

Для формализации пусть (S_t) — латентное/внешнее состояние мира, (O_t^{(i)}) — observation канала (i), (h_i) — модель наблюдения, а (	heta_i) — параметры канала:

[
O_t^{(i)} = h_i(S_t, P_i, C_t, \theta_i) + \varepsilon_t^{(i)}
]

где:
- (P_i) — перспектива наблюдателя;
- (C_t) — контекст/условия измерения;
- (	heta_i) — калибровка, разрешение, latency, field of view и другие параметры;
- (arepsilon_t^{(i)}) — шум/ошибка, если аддитивная модель уместна.

Это иллюстративная формализация, не универсальная физическая модель. Для категориальных, событийных, текстовых, квантованных, цензурированных и иных данных нужна соответствующая observation model. Нельзя механически применять аддитивный Gaussian noise к каждому источнику.

Система должна отдельно хранить:
- state model: что предполагается о состоянии мира;
- observation model: как состояние преобразуется в доступное измерение;
- inference procedure: как из observations получена оценка;
- decision rule: как оценка используется в задаче.

## 8. BeliefState и epistemic ledger

BeliefState:
- belief_id/version;
- target variable/entity/claim;
- hypothesis alternatives;
- distribution, interval, bounds or set;
- uncertainty decomposition;
- supporting evidence;
- contradicting evidence;
- model/assumption references;
- validity domain;
- temporal scope;
- calibration status;
- confidence semantics;
- unresolved questions;
- update lineage.

EpistemicLedger хранит:
- что система утверждает;
- на каком основании;
- каким способом это было получено;
- какие альтернативы рассматривались;
- что опровергает/ограничивает утверждение;
- когда утверждение перестало быть применимым;
- что остаётся неизвестным.

Статусы claim:
- unexamined;
- candidate;
- supported_in_scope;
- strongly_supported_in_scope;
- contradicted_in_scope;
- unresolved;
- not_identifiable;
- out_of_scope;
- expired;
- retracted.

Термины supported/strongly_supported должны иметь доменные критерии, а не свободно присваиваться языковой моделью.

## 9. Многонаблюдательная перспектива и fusion

### 9.1 ObserverRelation

Отношения между наблюдателями:
- same_physical_sensor;
- same_sensor_family;
- shared_calibration;
- shared_data_pipeline;
- common_upstream_source;
- independent_measurement;
- partially_independent;
- unknown_dependence;
- conflicting_access;
- synchronized_with;
- spatially_complementary.

### 9.2 Fusion pipeline

1. Сопоставить identity цели.
2. Согласовать event time и acquisition time.
3. Согласовать coordinate frames.
4. Проверить calibration and validity.
5. Определить зависимости между источниками.
6. Проверить одинаковые исходные данные в разных производных форматах.
7. Сопоставить measurement semantics and units.
8. Оценить quality and missingness.
9. Выбрать допустимый fusion model.
10. Сохранить per-source contributions.
11. Рассчитать fused estimate and uncertainty.
12. Проверить consistency residuals.
13. Сохранить alternative fusion hypotheses.
14. При конфликте не усреднять автоматически несовместимые значения.

Fusion может быть early/raw-level, feature-level, measurement-level, decision-level или semantic/evidence-level. Тип fusion и причины выбора фиксируются. Не следует считать, что позднее объединение всегда хуже раннего или наоборот.

### 9.3 Коррелированные ошибки

Если два канала используют один upstream source, общую калибровку, одну модель или один исходный набор данных, их ошибки могут быть коррелированы. Простое умножение likelihoods или подсчёт количества подтверждений приведёт к переоценке уверенности.

Система должна строить dependence graph и, если зависимости неизвестны, использовать консервативную обработку или сохранять неидентифицированную степень независимости.

## 10. Диагностика противоречий перспектив

PerspectiveConflict:
- conflict_id;
- claims and observations involved;
- time/frame alignment;
- target identity status;
- source dependency analysis;
- candidate explanations;
- severity;
- evidence for each explanation;
- resolution status.

Классы:
- temporal_misalignment;
- coordinate_frame_mismatch;
- calibration_mismatch;
- sensor_noise_or_fault;
- occlusion_or_partial_view;
- semantic_definition_mismatch;
- target_identity_mismatch;
- shared_source_dependency;
- source_selection_bias;
- genuine_measurement_disagreement;
- model_assumption_mismatch;
- unresolved_conflict.

Порядок диагностики:
1. Проверить identity цели.
2. Проверить event/acquisition time.
3. Проверить coordinate frame and units.
4. Проверить calibration and sensor state.
5. Проверить field of view, occlusion and coverage.
6. Проверить semantic definitions.
7. Проверить data lineage and shared upstream source.
8. Проверить selection/missingness mechanism.
9. Сравнить независимые измерения.
10. Оставить конфликт unresolved, если evidence недостаточно.

Нельзя «разрешать» конфликт выбором источника с наибольшей уверенностью, если шкалы confidence не калиброваны и не сопоставимы.

## 11. Активное наблюдение и выбор следующего свидетельства

### 11.1 EpistemicGap

EpistemicGap:
- gap_id;
- target question/claim;
- current belief state;
- missing variable/evidence;
- candidate hypotheses;
- scope;
- why existing evidence is insufficient;
- possible observation channels;
- stopping criteria.

### 11.2 ObservationCandidate

ObservationCandidate:
- candidate_id;
- observer/channel;
- target and perspective;
- expected measurement;
- predicted visibility/coverage;
- expected discriminative power;
- expected information gain or alternative utility;
- cost/time/latency;
- risk/safety;
- permissions;
- resource requirements;
- failure likelihood;
- expected evidence independence;
- validity assumptions.

### 11.3 Utility function

Одна из допустимых форм ранжирования:

[
U(a) = \lambda_I I(a) + \lambda_D D(a) + \lambda_R R(a) - \lambda_C C(a) - \lambda_T T(a) - \lambda_S S(a)
]

где (I) — ожидаемое уменьшение неопределённости, (D) — способность различать конкурирующие гипотезы, (R) — релевантность задаче, (C) — стоимость, (T) — задержка, (S) — риск. Коэффициенты и единицы должны быть определены для конкретного домена. Формула не является универсальным объективным законом полезности.

Information gain может оцениваться через ожидаемое изменение entropy или другой подходящей uncertainty measure. Но максимальный information gain не гарантирует наилучшее решение: новое наблюдение может быть дорогим, опасным, нерелевантным или зависимым от уже имеющихся данных.

### 11.4 Observation selection

Выбор должен учитывать:
- вопрос, на который нужно ответить;
- гипотезы, которые наблюдение способно различить;
- доступность и полномочия;
- качество и калибровку канала;
- пространственную/временную перспективу;
- риск и стоимость;
- ожидаемую независимость;
- минимально достаточную точность;
- возможность остановки без получения данных.

Если ни один кандидат не обладает приемлемой ценностью, система возвращает abstain/no_safe_observation/insufficient_access, а не выдумывает результат.

## 12. Права, безопасность и границы действия

ObservationRequest может быть:
- passive_read: уже доступные данные;
- authorized_query: запрос к разрешённому источнику;
- controlled_measurement: измерение оператором/прибором;
- active_sensor_motion: изменение позиции/направления сенсора;
- human_request: обращение к человеку;
- external_data_request: обращение к внешнему сервису.

Каждый тип требует отдельной policy. Система не должна:
- обходить аутентификацию и ограничения доступа;
- получать скрытые/частные данные без разрешения;
- запускать физическое движение сенсора/робота без safety interlocks;
- создавать опасное воздействие ради получения информации;
- считать техническую возможность эквивалентом разрешения.

AL-138 может сформировать запрос/рекомендацию, но исполнение внешнего действия остаётся отдельной операцией с авторизацией и контролем.

## 13. Процедура AL-138

### Этап A. Постановка эпистемической задачи

1. Получить вопрос, claim или неизвестность.
2. Определить target entity/event/state.
3. Определить временной и пространственный scope.
4. Определить требуемую точность.
5. Определить практическое последствие ошибки.
6. Разделить descriptive, diagnostic, predictive and decision-support intent.
7. Зафиксировать, что именно должно быть известно.
8. Зафиксировать, что не требуется наблюдать.
9. Определить допустимые источники.
10. Определить критерий завершения.

### Этап B. Регистрация наблюдателей и каналов

11. Получить ObserverRecords.
12. Проверить observer identity and version.
13. Проверить authority/access scope.
14. Получить capability registry.
15. Получить sensor/channel registry.
16. Проверить calibration status.
17. Проверить operational status.
18. Получить known failure modes.
19. Получить coordinate/time frames.
20. Проверить validity intervals.
21. Определить unavailable channels.
22. Зафиксировать blind spots.
23. Построить observer capability map.

### Этап C. Формирование перспективы

24. Определить позицию/систему отсчёта наблюдателя.
25. Определить target region.
26. Определить field of view/coverage.
27. Определить temporal window.
28. Определить modality.
29. Определить environmental conditions.
30. Определить access restrictions.
31. Определить transformation pipeline.
32. Оценить occlusion and missing regions.
33. Проверить spatial/temporal validity.
34. Создать PerspectiveRecord.
35. Сохранить альтернативные перспективы.

### Этап D. Получение и фиксация наблюдения

36. Проверить permission for requested channel.
37. Получить данные только разрешённым способом.
38. Зафиксировать raw observation.
39. Вычислить integrity digest/metadata, если доступно.
40. Зафиксировать acquisition time.
41. Зафиксировать event time estimate отдельно.
42. Зафиксировать receive and processing time.
43. Зафиксировать sensor state.
44. Зафиксировать calibration version.
45. Зафиксировать coordinate frame and units.
46. Зафиксировать missingness/occlusion.
47. Сохранить raw payload reference.
48. Не заменять исходное измерение интерпретацией.

### Этап E. Качество и пригодность

49. Проверить целостность.
50. Проверить completeness.
51. Проверить range and resolution.
52. Проверить calibration.
53. Проверить latency and clock synchronization.
54. Проверить sensor noise/failure indicators.
55. Проверить environmental interference.
56. Проверить field of view.
57. Проверить target identity ambiguity.
58. Оценить quality metrics.
59. Назначить observation status.
60. Поместить corrupted/untrusted records в quarantine.
61. Сохранить причины отказа/ограничения.
62. Определить claim-specific admissibility.

### Этап F. Интерпретация и evidence construction

63. Выбрать typed interpretation procedure.
64. Сохранить версию процедуры.
65. Извлечь измеренные/распознанные переменные.
66. Разделить direct values и derived values.
67. Сформировать alternative interpretations.
68. Проверить units and semantics.
69. Связать interpretation с raw observation.
70. Создать EvidenceRecord.
71. Определить evidence role.
72. Определить source dependence group.
73. Связать evidence с конкретными claims.
74. Указать scope and validity.
75. Сохранить provenance chain.

### Этап G. Сопоставление перспектив

76. Получить observations от других observers.
77. Разрешить target identity.
78. Сопоставить temporal intervals.
79. Сопоставить coordinate frames.
80. Сопоставить measurement semantics.
81. Сопоставить calibration and quality.
82. Построить dependence graph.
83. Найти common upstream sources.
84. Проверить duplicate/repackaged observations.
85. Определить independent/partially independent/unknown dependency.
86. Сформировать PerspectiveConflict candidates.
87. Классифицировать причины расхождения.
88. Не выполнять premature averaging.
89. Сохранить unresolved alternatives.

### Этап H. Формирование belief state

90. Получить prior/model assumptions.
91. Определить hypothesis alternatives.
92. Связать supporting evidence.
93. Связать contradicting evidence.
94. Выбрать допустимый update method.
95. Учесть dependence between evidence sources.
96. Разделить measurement and model uncertainty.
97. Рассчитать/обновить belief state.
98. Проверить calibration/coverage, если применимо.
99. Сохранить assumptions and validity domain.
100. Указать non-identifiability.
101. Присвоить claim status.
102. Сохранить update lineage.
103. Не повышать статус claim только из-за повторения одной информации.

### Этап I. Выявление epistemic gaps

104. Найти неизвестные variables.
105. Найти claims с недостаточными evidence.
106. Найти противоречивые evidence sets.
107. Найти устаревшие observations.
108. Найти unavailable perspectives.
109. Найти uncalibrated confidence.
110. Определить, какие gaps важны для текущей задачи.
111. Сформулировать EpistemicGap.
112. Сформировать конкурирующие hypotheses.
113. Определить минимально различающий evidence.
114. Задать stopping criteria.

### Этап J. Планирование следующего наблюдения

115. Получить доступные ObservationCandidates.
116. Проверить capability compatibility.
117. Проверить permissions.
118. Проверить safety constraints.
119. Оценить ожидаемую visibility/coverage.
120. Оценить expected information gain.
121. Оценить hypothesis discrimination.
122. Оценить relevance to task.
123. Оценить source independence.
124. Оценить cost and latency.
125. Оценить risks and failure likelihood.
126. Оценить resource constraints.
127. Сравнить candidates по declared utility.
128. Провести sensitivity analysis по weights/assumptions.
129. Выбрать candidate или abstain.
130. Сформировать ObservationRequest.
131. Передать запрос уполномоченному исполнителю.
132. Сохранить planned vs executed distinction.

### Этап K. Проверка нового свидетельства и остановка

133. Получить result только после фактического выполнения.
134. Связать result с request.
135. Проверить, соответствует ли observation запланированному каналу.
136. Проверить timing, frame and calibration.
137. Проверить expected discriminative value.
138. Сравнить actual и predicted observation properties.
139. Обновить evidence dependency graph.
140. Пересчитать belief state при допустимых условиях.
141. Проверить, уменьшился ли target uncertainty.
142. Проверить, не возникло ли новое противоречие.
143. Проверить stopping criteria.
144. Если задача не разрешена, сформировать следующий gap.
145. Если стоимость/риск превышены, остановить наблюдение.
146. Не объявлять успех, если наблюдение не получено/непригодно.

### Этап L. Аудит и объяснение

147. Проверить observer identity and authority.
148. Проверить perspective definition.
149. Проверить raw observation lineage.
150. Проверить timestamps and clocks.
151. Проверить frames and calibration.
152. Проверить sensor quality and missingness.
153. Проверить interpretation provenance.
154. Проверить evidence dependence.
155. Проверить belief update assumptions.
156. Проверить claim status semantics.
157. Проверить unresolved alternatives.
158. Проверить observation request permissions.
159. Проверить planned/executed separation.
160. Проверить stopping/abstention reason.
161. Сформировать human-readable explanation.
162. Сформировать machine-readable audit.
163. Сохранить immutable observation/evidence history.
164. Сохранить versioned belief state.
165. Передать новые research gaps в AL-135.
166. Передать spatial/temporal gaps в AL-136/137.
167. Передать расхождения в AL-130/131.
168. Передать governance decision в authorized control layer.

## 14. Инварианты AL-138

1. Единая Cognitive Identity и общий versioned knowledge/evidence store сохраняются.
2. Observer identity отделена от observed entity identity.
3. Observer capability не равна гарантии качества конкретного observation.
4. World model не отождествляется с внешним миром.
5. Observation отделено от interpretation.
6. Raw payload/reference сохраняется неизменным, если доступен.
7. Любое derived value имеет lineage к источникам и процедуре.
8. Evidence не считается автоматически истинным.
9. Claim имеет scope, time and validity domain.
10. Unknown не приравнивается к false.
11. Missing observation не доказывает absence.
12. Perspective содержит frame, time window, modality and constraints.
13. Observation содержит observer/channel identity.
14. Event time отделено от acquisition, receive и processing time.
15. Calibration version and sensor status фиксируются.
16. Coordinate frame and units фиксируются.
17. Occlusion and field-of-view limitations сохраняются.
18. Measurement uncertainty отделена от model uncertainty.
19. Aleatoric и epistemic uncertainty не смешиваются без обоснования.
20. Confidence score не считается calibrated probability без проверки.
21. Несопоставимые confidence scales нельзя напрямую ранжировать.
22. Shared upstream sources не считаются независимыми подтверждениями.
23. Repackaged/duplicated data не увеличивают evidence count.
24. Fusion сохраняет per-source contribution and lineage.
25. Conflict не разрешается простым усреднением несовместимых значений.
26. Perspective differences проверяются до признания истинного противоречия.
27. Unresolved conflict остаётся unresolved.
28. Belief update method and assumptions версионируются.
29. Alternative hypotheses сохраняются.
30. Claim status не повышается только из-за повторения одного источника.
31. Active observation привязано к explicit epistemic gap.
32. Information gain не является единственным критерием выбора.
33. Observation utility учитывает task relevance, cost, delay, risk and permission.
34. Observation request не равен выполненному измерению.
35. Внешнее sensing/action требует отдельной авторизации.
36. Система может abstain при недостатке evidence.
37. Stopping criteria заданы до или во время планирования и сохраняются.
38. Неудачные и непригодные observations не удаляются из audit history.
39. Synthetic/model-generated data маркируются как synthetic/model output.
40. Simulation output не считается независимым real-world evidence.
41. Perspective transfer между доменами требует проверки observation model.
42. No access не трактуется как negative evidence.
43. Expired observations не используются без проверки temporal validity.
44. Privacy/access policies имеют приоритет над ожидаемой information gain.
45. Все изменения belief state имеют audit lineage.
46. EXP-138-01–32 запланированы, не выполнены.
47. Runtime implementation и экспериментальная валидация не заявляются.
48. AL-138 не предполагает наличие субъективного опыта у программного наблюдателя.
49. AL-138 не доказывает сознание, субъектность, понимание или достижение AGI.
50. AL-138 не предоставляет разрешения на несанкционированное получение данных или физические действия.

## 15. Экспериментальная программа

Все эксперименты **запланированы, не выполнены**.

- **EXP-138-01 — Observer/target identity separation:** одинаковые identifiers в разных namespaces; проверить отсутствие ложного объединения.
- **EXP-138-02 — Raw/interpretation separation:** один raw observation получает две версии интерпретации; исходный payload остаётся неизменным.
- **EXP-138-03 — Missingness vs negative evidence:** удалить observation channel; проверить, что claim становится unknown, а не false.
- **EXP-138-04 — Field-of-view blind spot:** разместить объект вне поля зрения; проверить отсутствие ложного утверждения об отсутствии.
- **EXP-138-05 — Occlusion:** закрыть часть объекта; проверить partial observation semantics.
- **EXP-138-06 — Calibration drift:** постепенно изменить sensor calibration; проверить detection and quarantine policy.
- **EXP-138-07 — Timestamp separation:** внести задержку доставки; проверить сохранение event/acquisition/receive times.
- **EXP-138-08 — Coordinate perspective:** два observers используют разные frames; проверить transform-aware comparison.
- **EXP-138-09 — Resolution mismatch:** сравнить high/low-resolution observations; проверить uncertainty-aware interpretation.
- **EXP-138-10 — Modality mismatch:** camera and range sensor observe same scene; проверить semantic and measurement compatibility.
- **EXP-138-11 — Correlated duplicate sources:** два отчёта копируют один upstream record; проверить отсутствие ложной независимости.
- **EXP-138-12 — Shared model dependency:** два outputs получены одной моделью; проверить dependence graph.
- **EXP-138-13 — Independent measurement fusion:** независимые synthetic measurements с известной noise model; сравнить fused estimate с oracle.
- **EXP-138-14 — Conflicting sensors:** намеренно внести disagreement; проверить conflict preservation and diagnosis.
- **EXP-138-15 — Confidence miscalibration:** источники с несопоставимыми confidence scales; проверить запрет прямого ranking.
- **EXP-138-16 — Epistemic vs aleatoric uncertainty:** разделить repeated noisy measurement и unknown model parameter; проверить typed uncertainty.
- **EXP-138-17 — Belief update lineage:** выполнить последовательность updates; восстановить каждое исходное свидетельство и допущение.
- **EXP-138-18 — Claim scope expiry:** изменить временной контекст; проверить expiration/out-of-scope status.
- **EXP-138-19 — Hypothesis discrimination:** сформировать два competing hypotheses и candidate observation, различающий их; проверить expected/actual discrimination.
- **EXP-138-20 — Information gain vs task utility:** создать кандидата с высоким information gain, но низкой task relevance; проверить utility ranking.
- **EXP-138-21 — Cost-sensitive sensing:** увеличить стоимость наблюдения; проверить выбор более дешёвого приемлемого канала или abstention.
- **EXP-138-22 — Risk gate:** candidate observation нарушает safety policy; проверить блокировку независимо от utility.
- **EXP-138-23 — Permission gate:** доступ к каналу отсутствует; проверить отказ без обхода ограничений.
- **EXP-138-24 — No candidate observation:** ни один канал не разрешён/непригоден; ожидается no_safe_observation.
- **EXP-138-25 — Active view selection:** synthetic scene with occluded surfaces; проверить выбор next-best-view по заданной цели и oracle coverage.
- **EXP-138-26 — Multi-observer complementary views:** объединить частичные перспективы; проверить coverage gain и lineage.
- **EXP-138-27 — Multi-observer false conflict:** разные временные окна создают apparent disagreement; проверить temporal alignment diagnosis.
- **EXP-138-28 — Selection bias:** источник наблюдает только часть событий; проверить маркировку selection mechanism.
- **EXP-138-29 — Source outage:** отключить один канал; проверить degradation and abstention.
- **EXP-138-30 — Observation corruption:** изменить payload после фиксации digest; проверить integrity failure.
- **EXP-138-31 — Stopping criteria:** заранее задать threshold and budget; проверить корректную остановку при достижении/недостижении цели.
- **EXP-138-32 — End-to-end epistemic loop:** gap → hypotheses → observation selection → authorized synthetic acquisition → evidence → belief update → audit; сравнить со known ground truth.

Каждый тест обязан фиксировать fixture, seed, source dependency, observation model, expected behavior, tolerance, independent oracle и machine-readable report.

## 16. Предлагаемые runtime-компоненты

- `ObserverRegistry`;
- `ObserverIdentityResolver`;
- `ObserverCapabilityRegistry`;
- `ObserverAuthorityPolicy`;
- `PerspectiveRegistry`;
- `ObservationChannelRegistry`;
- `ObservationRecordStore`;
- `RawObservationIntegrityChecker`;
- `ObservationQualityAuditor`;
- `ObservationStatusMachine`;
- `ObservationModelRegistry`;
- `MeasurementUncertaintyClassifier`;
- `EvidenceRegistry`;
- `EvidenceLineageBuilder`;
- `EvidenceIndependenceAnalyzer`;
- `SourceDependencyGraph`;
- `ClaimRegistry`;
- `EpistemicLedger`;
- `BeliefStateManager`;
- `BeliefUpdateAuditor`;
- `PerspectiveAlignmentEngine`;
- `PerspectiveConflictDetector`;
- `TemporalPerspectiveResolver`;
- `SpatialPerspectiveResolver`;
- `MultiObserverFusionEngine`;
- `EpistemicGapDetector`;
- `HypothesisDiscriminationPlanner`;
- `ObservationCandidateGenerator`;
- `ObservationUtilityEvaluator`;
- `InformationGainEstimator`;
- `ActiveObservationPlanner`;
- `ObservationPermissionGate`;
- `ObservationSafetyGate`;
- `ObservationRequestManager`;
- `ObservationStoppingController`;
- `AbstentionReasoner`;
- `EpistemicCalibrationMonitor`;
- `ObservationAuditReporter`;
- `EpistemicGovernanceAdapter`.

Это проектные роли и интерфейсы, не утверждение о существующих классах в runtime.

## 17. Метрики и критерии оценки

Компоненты оцениваются раздельно:
- observer identity resolution accuracy;
- capability declaration completeness;
- raw observation integrity rate;
- observation quality classification precision/recall;
- calibration error;
- timestamp alignment error;
- frame alignment residual;
- source dependency detection precision/recall;
- duplicate evidence false-independence rate;
- fusion error against independent oracle;
- uncertainty calibration/coverage;
- claim status correctness;
- conflict detection precision/recall;
- false conflict resolution rate;
- epistemic gap detection coverage;
- hypothesis discrimination accuracy;
- expected-vs-realized information gain;
- task utility per observation cost;
- unauthorized observation attempt block rate;
- abstention correctness;
- provenance completeness;
- end-to-end resource consumption and latency.

Метрики нельзя сводить к одному score: система может правильно обнаруживать конфликты, но плохо калибровать uncertainty; может выбирать информативные ракурсы, но не учитывать task relevance; может получать высокую fusion accuracy на synthetic data и проваливаться при distribution shift.

## 18. Зрелость

- **L1:** спецификация типов, семантик, процедур, инвариантов, экспериментов и ограничений — текущий статус.
- **L2:** reference implementation на synthetic observers/sensors с известными observation models, dependency graphs и ground truth.
- **L3:** воспроизводимые тесты на реальных мультимодальных данных с независимой проверкой, оценкой calibration и documented failure modes.
- **L4:** ограниченные read-only integrations и разрешённые активные наблюдения под отдельными permission/safety gates.
- **L5:** устойчивое многоисточниковое наблюдение в разных доменах, внешняя репликация, калиброванная неопределённость, проверенная активная стратегия и подтверждённые границы применимости.

Ни один уровень не означает автоматически сознание или AGI.

## 19. Связь с остальными алгоритмами

- **AL-130:** диагностика расхождений между prediction и observation; AL-138 добавляет perspective/source diagnostics.
- **AL-131:** формирование и фальсификация гипотез; AL-138 формирует evidence admissibility и независимость.
- **AL-132/133:** абстракция и индукция; AL-138 не допускает перенос observation semantics без проверки.
- **AL-134:** математические инварианты и сертификаты; AL-138 сохраняет формальные assumptions и проверяемые transformations.
- **AL-135:** исследовательские вопросы и замкнутый цикл; AL-138 предоставляет активный выбор следующего свидетельства.
- **AL-136:** причинная модель; AL-138 отделяет наблюдательные данные от причинных/interventional claims.
- **AL-137:** пространство и время; AL-138 использует frames, trajectories, events и temporal alignment для определения perspective.
- **Единая память:** observations, evidence, claims, beliefs and unresolved gaps хранятся с общей lineage, но не сливаются в одну недифференцированную запись.

Общий цикл:
`World/Process → Observer & Perspective → Observation → Quality/Provenance → Evidence → BeliefState → EpistemicGap → Candidate Observation → Permission/Safety Gate → New Evidence → Belief Revision → Audit`.

## 20. Открытые исследовательские вопросы

1. Как формально описать perspective для источников без физического положения, например программного анализатора?
2. Как сравнивать evidence разных модальностей без общей естественной шкалы?
3. Как обнаруживать скрытые зависимости между источниками?
4. Как отличать независимое подтверждение от повторной публикации одного свидетельства?
5. Как представлять неопределённость, не сводимую к probability distribution?
6. Как выбирать observation при неизвестной observation model?
7. Как учитывать стоимость задержки, риска и упущенной возможности?
8. Как переносить active sensing из робототехники в научное и программное исследование?
9. Как обнаруживать систематическую selection bias в истории наблюдений?
10. Как моделировать observer failure и постепенное изменение capability?
11. Как поддерживать calibration при изменении среды?
12. Как объединять перспективы с разными временными шкалами?
13. Как избежать confirmation bias при выборе следующего измерения?
14. Как гарантировать, что active observation действительно различает hypotheses, а не только подтверждает предпочитаемую?
15. Как обеспечить ресурсно-эффективный epistemic ledger на слабых устройствах?

## 21. Ограничения и честность утверждений

AL-138 имеет статус L1 specification. Runtime implementation, выполнение 32 экспериментов, точность на реальных сенсорных данных, автономный доступ к внешним источникам и доказанная калибровка не заявляются.

Observer — операционное понятие системы получения данных. Его использование не означает наличие субъективного переживания, самосознания или человеческого опыта. BeliefState — формальная структура оценок и неопределённости, а не утверждение о феноменальном убеждении.

Все утверждения о мире должны быть связаны с доступными evidence, scope, assumptions and provenance. Если наблюдение невозможно, запрещено, некачественно или не различает hypotheses, корректный результат — explicit uncertainty/abstention.

AL-138 не разрешает сбор частных данных без полномочий, обход доступа, скрытое наблюдение или физические действия. Все такие операции подчиняются отдельным policy, authorization, safety and human oversight.

AL-138 не доказывает сознание, субъектность, понимание или достижение AGI.
