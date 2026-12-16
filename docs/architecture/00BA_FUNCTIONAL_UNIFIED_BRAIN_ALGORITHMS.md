# Функциональные алгоритмы единого мозга

**Версия:** 0.3  
**Статус:** исследовательская спецификация  
**Дата обновления:** 2026-12-15 (разделы 9–23: функциональные алгоритмы 61–105)  
**Связь:** практические рецепты `docs/human-thought-algorithms/11`–`16`, `27`–`105` · runtime-карта `00BB` · `00T-14` (A291–A310)  
**Предыдущая шапка (сохранена для истории):** версия 0.2, дата 2026-12-10, связь «11–16, 61–64». Она не отражала фактический охват и заменена по результатам аудита v2.0 (N-05).

---

## 1. Главный принцип

Не копируем нейроны и биохимию.  
Описываем **функциональные алгоритмы** по внешним и системным признакам → исполняем на бумаге → переносим контракт на ЭВМ.

**Формула:** признаки познания → алгоритм → бумага → проверка → ЭВМ / AGI-runtime.

---

## 2. Три уровня (не смешивать)

| Уровень | Роль |
|---------|------|
| Биологический | источник гипотез |
| Функциональный | объект спецификации |
| Операционный (IThink) | исполнимые шаги и логи |

---

## 3. Научные опоры (зёрна)

1. **Predictive processing** → Predict / Error / Update  
2. **Global workspace** → Select / Broadcast / Inhibit  
3. **Cognitive architectures** → модули, цикл, память  
4. **BG-inspired selection** → Go/NoGo, RPE-функционал, explore–exploit  
5. **Complementary Learning Systems** → episodic fast / structured slow  
6. **Attention as selection** → усиление / подавление / switch  
7. **Comparative cognition** → лимиты WM/attention substrate-independent  
8. **Active inference (функционально)** → действие как проверка и приближение предпочтительного

Детали якорей: `docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md`

---

## 4. Ядро алгоритмов → рецепты

| Алгоритм | Рецепт |
|----------|--------|
| Predictive Loop | `11_PREDICTIVE_LOOP.md` |
| Workspace Broadcast | `12_WORKSPACE_BROADCAST.md` |
| Modular routing + action selection | `13_MODULAR_ROUTING_AND_ACTION_SELECTION.md` |
| Complementary memory + learning | `14_COMPLEMENTARY_MEMORY_AND_LEARNING.md` |
| **Unified cognitive cycle (такт)** | `15_UNIFIED_COGNITIVE_CYCLE.md` |
| Attention as selection | `16_ATTENTION_AS_SELECTION.md` |
| Alternatives / counterexamples | `07_...` |
| WM load | `09_...` |
| Primitives | `10_...` |

### 4a. Полная карта «раздел → рецепты» (расширение 2026-12-15, N-07)

Таблица §4 перечисляет 9 рецептов ядра и не отражает дополнения 9–23. Ниже — фактическое соответствие; исходная таблица сохранена.

| Раздел | Рецепты | Тема |
|---|---|---|
| §4 (таблица выше) | 07, 09, 10, 11, 12, 13, 14, 15, 16 | базовое ядро |
| §9 | 61–64 | сознательный доступ, агентность, метакогниция, переносимость |
| §10 | 65–68 | интегрированное состояние, генеративная модель, вопросы, эксперимент |
| §11 | 69–72 | идентичность, внутренний диалог, абстракция, открытие алгоритмов |
| §12 | 73–76 | функциональные пробелы, контракты, происхождение, ремонт |
| §13 | 77–80 | продвижение, циклы, ресурсы, завершение |
| §14 | 81–84 | эпизоды ошибок, уроки, границы обобщения |
| §15 | 85–88 | прогноз, диагностика ошибки, контрфактика, ревизия модели |
| §16 | 89–92 | скрытые факторы, эквивалентность, различение, остановка |
| §17 | 93–96 | сопоставимость, сдвиг, неоднородность, перенос |
| §18 | 97–100 | компромиссы, устойчивость, обратимость, делегирование |
| §19 | 101 | незапланированные последствия |
| §20 | 102 | локальные и системные цели |
| §21 | 103 | противоречия и эпистемический источник |
| §22 | 104 | ненаблюдение и обоснованное отсутствие |
| §23 | 105 | информационная достижимость |

**17–26.** Эти рецепты описаны в runtime-карте `00BB` §3 (группы Core loop / Inference / Value / Social / Memory & meta), но отдельными разделами `00BA` не выделены. Это не объявленное исключение; пробел фиксируется вместе с 27–60.

**Пробел 27–60.** Рецепты 27–60 в этом документе не описаны разделами. Это не объявленное исключение: причина отсутствия не зафиксирована. Пробел внесён в `00BB` §7a и в `22_EXTENSION_CLOSURE_LOG.md` как открытый.

**Правило карты.** При добавлении раздела карта 4a дополняется строкой; таблица §4 не переписывается, но и не считается полной.

---

## 5. Центральная формула такта

```text
Goal → Sense → Workspace → Route → Predict → Process → Act → Error → Broadcast → Learn → Meta
```

См. полный разбор в `15_UNIFIED_COGNITIVE_CYCLE.md`.

---

## 6. Правила переноса на ЭВМ

1. Операционный контракт (входы/выходы/инварианты) первичен.  
2. Бумага — первый исполнитель.  
3. Код реализует тот же контракт, без молчаливых решений.  
4. Трассируемость такта (episode log).  
5. Субстрат не священен.

---

## 7. AGI-направление

IThink не заявляет «уже AGI».  
IThink задаёт метод: **общий интеллект из проверяемых переносимых алгоритмов агентности**.

Следующие инженерные шаги: реализация runtime по `15`, испытания тактов на золотых примерах, накопление structured rules из эпизодов.

---

## 8. Осторожность

Научные теории — опоры, не догма.  
Полезность процедуры поднимать испытаниями (B/A).  
«Мозг = flowchart» держать на уровне ориентира (D/C).


---

## 9. Дополнение: функциональные алгоритмы сознательного доступа и непрерывности контроля

Рецепты 61–64 расширяют функциональную модель, не вводя утверждения о доказанном феноменальном сознании:

- 61 — условия допуска информации в общее когнитивное состояние, устойчивость представления и глобальная маршрутизация;
- 62 — сопоставление намеренного действия, зарегистрированной команды, фактического исполнения и наблюдаемого эффекта;
- 63 — метакогнитивная оценка качества собственных выводов, калибровка и управление отказом/дополнительной проверкой;
- 64 — сохранение контракта алгоритма, Cognitive Identity и проверяемого состояния при смене вычислительного устройства.

Эти рецепты являются функциональными и инженерными гипотезами IThink. Они не доказывают субъективный опыт. Научные основания и ограничения переноса приведены в `docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md`, разделы 36–39.

Переносимость исполнения раскрывается в 00AA и 00BB; рецепт 64 задаёт процедуру проверки сохранения семантики между backend-ами и устройствами. Нехватка ресурсов не разрешает упрощать алгоритм или скрывать невыполненные операции.


---

## 10. Интегрированное состояние, воображение и автономное исследование

Рецепты 65–68 связывают существующие когнитивные процессы в более полный цикл:

- 65 — единая версионируемая ситуационная модель и интеграция локальных результатов, памяти, внимания, самомодели и неопределённости;
- 66 — генеративная модель мира и изолированные контрфактические ветви;
- 67 — формирование вопросов из пробелов, конфликтов, ошибок и learning progress;
- 68 — пререгистрированная проверка гипотез, эксперимент, независимое воспроизведение и контролируемая ревизия знаний.

Связь с 15: такт получает Integrated State, выбирает процессор, выполняет локальную операцию и возвращает проверенный результат в следующую версию состояния. Симуляции отделены от реальных эпизодов. Изменение кода, полномочий и ограничений не является автоматическим следствием обучения.

Научные основания и ограничения переноса: `docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md`, разделы 40–43. Все EXP-65–68 остаются планами до фактического запуска.


---

## 11. Непрерывность, диалог, абстракция и открытие алгоритмов

Рецепты 69–72 расширяют архитектуру, не меняя принцип единой Cognitive Identity:

- **69 — Temporal Continuity:** проверяемая преемственность идентификатора, snapshot, эпизодов, целей и обязательств; миграция и восстановление с явными Gap Records. Не является утверждением о феноменальном опыте.
- **70 — Internal Dialogue:** несколько временных когнитивных позиций внутри одной системы; аргументы и предпосылки сопоставляются, но не создаются независимые внутренние субъекты.
- **71 — Hierarchical Abstraction:** построение уровней представления, типизация отношений, сохранение конкретных свидетельств и проверка границ понятий.
- **72 — Algorithm Discovery:** поиск пробела в каталоге, синтез кандидатов по трассам, формализация контрактов, контрпримеры, holdout и управляемый допуск.

Рецепты 69 и 70 обслуживают непрерывность и проверку единого состояния; 71 связывает сенсорные/эпизодические данные с понятиями и правилами; 72 превращает исследовательские результаты в новые проверяемые процедуры. Все результаты возвращаются в общий runtime через версии, provenance и статус проверки.

Научные основания и ограничения переноса: `docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md`, разделы 44–47. Все EXP-69–72 остаются планами до фактического запуска.


---

## 12. Композиционная полнота и контроль функциональных пробелов

Рецепты 73–76 вводят сквозную проверку не только наличия функций, но и корректности передачи результатов:

- **73 Functional Gap Detection:** проверка покрытия требований путями в графе; UNKNOWN отделяется от отсутствия функции.
- **74 Typed Operation Contracts:** формальные входы/выходы, предусловия, постусловия, семантика, ошибки и эффекты.
- **75 Information Lineage:** происхождение исходных данных, преобразований, потерь, допущений и производных утверждений.
- **76 Governed Repair:** выбор исправления, тестирование изолированного patch, регрессия, rollback и утверждение.

Сквозной принцип: функция считается соединённой с другой функцией не потому, что между ними проведена стрелка, а только когда контракт выхода удовлетворяет предусловиям следующей операции и сохраняет требуемые сведения, provenance и ограничения.

Функциональный пробел может закрываться документированием уже существующей операции, уточнением контракта, адаптером, дополнительным наблюдением, изменением последовательности или новым алгоритмом. Новый алгоритм не является вариантом по умолчанию.

Статусы L1; экспериментальная валидация не заявляется. См. научные якоря 48 в `docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md`.


---

## 13. Самомониторинг процесса, ресурсный контроль и верификация завершения

Рецепты 77–80 добавляют метаконтроль над самим вычислением, не подменяя предметное мышление подсчётом активности:

- **77 Progress Monitor** сравнивает версии Task State по каждому критерию, evidence, uncertainty и регрессиям. Число токенов/вызовов не считается прогрессом.
- **78 Cycle and Retry Monitor** обнаруживает повторения и циклы, но отличает легитимную итерацию с измеряемым изменением от livelock и бесполезного retry. Внешние побочные эффекты нельзя повторять без проверки идемпотентности.
- **79 Resource Metacontrol** выбирает следующее вычисление по ожидаемому влиянию на допустимое решение, стоимости, риску, opportunity cost и safety reserve. Hard budget и безопасность имеют приоритет над score.
- **80 Completion Verifier** сверяет результат с заранее зафиксированным Completion Contract, evidence, независимой проверкой и residual issues. Самоутверждение «готово», отсутствие активности или исчерпание бюджета не являются доказательством завершения.

Поток:
`Task Contract → Baseline → Operation → State Delta → Cycle/Retry Audit → Resource Decision → Evidence/Independent Check → Completion Status`.

Статусы завершения: COMPLETE / PARTIAL / BLOCKED / UNKNOWN / REJECTED. COMPLETE ограничен версией требований, средой и заявленной областью. Покрытие тестами и успешный конечный trace не доказывают отсутствие всех дефектов.

Рецепты 77–80 имеют L1. EXP-77–80 не выполнялись; реализация и оптимальность метаконтроля не заявляются. Научные якоря: раздел 49 в `docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md`.


---

## 14. Опыт ошибок, извлечение уроков и проверка обобщения

Рецепты 81–84 образуют контур обучения на ошибках, связанный с единой Cognitive Identity и общей версионируемой памятью:

- **81 Error Episode Normalizer:** фиксирует исходное событие, трассу, критерии, качество наблюдения и версии; размечает этапы INPUT → PERCEPTION → REPRESENTATION → RETRIEVAL → INFERENCE → PLANNING → EXECUTION → FEEDBACK/EVALUATION, включая SPECIFICATION, ENVIRONMENT, RESOURCE и UNKNOWN. First observed divergence не считается автоматически первопричиной.
- **82 Verified Lesson Extraction:** сопоставляет несколько ErrorEpisode, проверяет независимость источников, ищет успешные и отрицательные случаи, формирует опровержимый Lesson Candidate. Кандидат не активирует policy.
- **83 Prior Experience Retrieval:** извлекает прошлые эпизоды и уроки по нескольким осям сходства; отделяет совпадение симптомов от механизма и совместимости контекста. Retrieved case — подсказка, а не доказательство текущего диагноза.
- **84 Generalization Boundary Guard:** строит Applicability Envelope, проверяет boundary/out-of-envelope cases, false positive/negative, negative transfer, regression suite и rollback. Только ограниченный и утверждённый кандидат может быть передан в ревизию знаний 42.

Сквозной поток:
Observed Failure → Immutable Error Episode → Stage/Provenance Attribution → Multi-Episode Comparison → Lesson Candidate → Prior-Case Retrieval → Boundary/Holdout/Regression Tests → Governed Knowledge Revision.

Границы ответственности:
- 39 диагностирует и предлагает ремонт для конкретной трассы; 81 формирует структурированный эпизод для дальнейшего обучения.
- 14 сохраняет эпизоды и отделяет их от структурной памяти; 82 задаёт явный контракт формирования опровержимого урока.
- 32 извлекает запись по частичному сигналу; 83 оценивает релевантность прошлых ошибок для текущего контекста.
- 42 управляет ревизией модели знаний; 84 проверяет переносимость и риски до предложения ревизии.

Внутренние позиции не являются отдельными субъектами или независимыми источниками. Один и тот же эпизод не превращается в несколько подтверждений из-за копирования в отчёты. Непроверенные уроки остаются кандидатами, а не активными правилами.

Все рецепты 81–84 имеют L1. EXP-81–84 не выполнялись; runtime-реализация, доказанная польза обучения и достижение AGI не заявляются. Научные якоря: раздел 50 в docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md.


---

## 15. Прогноз последствий, диагностика расхождений и ревизия модели мира

Рецепты 85–88 связывают предсказательный, причинный, исполнительный и обучающий контуры, не дублируя их базовые функции:

- **85 Forecast Ledger:** до действия фиксирует состояние, прогнозные цели, вероятностные распределения, временные горизонты, baseline, версию модели и критерии наблюдения. После действия связывает запись с подтверждённым исполнением и фактическими исходами; калибровка допускается только на сопоставимых сериях, не по одному эпизоду.
- **86 Forecast Error Diagnosis:** строит временную ось прогноза/факта/исполнения/внешней среды, находит first divergence с учётом разрешения данных, разделяет отклонение сценария, исполнения, измерения, параметров и структуры модели; сохраняет конкурирующие причины и NOT_IDENTIFIABLE.
- **87 Counterfactual Evaluation Gate:** проверяет конкретный estimand и режим вмешательства, causal graph, consistency, positivity, exchangeability, temporal order, missingness, selection, transportability и sensitivity. Неидентифицируемый исход не подменяется симуляцией как фактом.
- **88 Causal World Model Change Control:** создаёт Model Delta, проверяет provenance и зависимость свидетельств, разделяет train/holdout/regression, выполняет replay/shadow evaluation, проверяет границы применимости, требует отдельного approval и поддерживает rollback.

Сквозной поток:
`Pre-Action Forecast → Confirmed Execution → Factual Outcome → Residual/Calibration → Competing-Cause Diagnosis → Identification/Sensitivity Gate → Model Candidate → Independent Replay/Shadow/Regression → Approval → Versioned Admission or Rollback`.

Интерфейсы с предыдущими алгоритмами:
- 62 подтверждает связь фактического действия и эффекта; 85 добавляет предварительно зарегистрированные цели и горизонты для оценки прогноза.
- 66 генерирует сценарии; 87 указывает, идентифицированы ли контрфактические величины или симуляция остаётся assumption-driven.
- 37 проверяет причинные гипотезы; 86 готовит конкурирующие причины и различающие тесты, но не объявляет причину доказанной.
- 68 управляет экспериментом; 88 принимает только версионированный Evidence Bundle и не заменяет экспериментальную процедуру.
- 42 управляет общей ревизией моделей знаний; 88 является специализированным change-control для causal/world model и передаёт утверждённые предложения в общий механизм ревизии.

Внутренние симуляции не являются реальными воспоминаниями; один фактический эпизод и его копии не образуют независимые свидетельства. Никакой кандидат не меняет активную модель, код, цели или полномочия без отдельного утверждения.

Рецепты 85–88 имеют L1. EXP-85–88 не выполнялись; runtime-реализация, точность контрфактических прогнозов и достижение AGI не заявляются. Научные якоря: раздел 51 в `docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md`.


---

## 16. Необъяснённые факторы, эквивалентные модели и активное различение (89–92)

Рецепты 89–92 образуют следующий слой причинного познания. Они не вводят независимые внутренние разумы: все гипотезы, альтернативные позиции, candidate models и экспериментальные предложения принадлежат одной Cognitive Identity и единому Working State.

- **89 Latent Factor Candidate Discovery:** проверяет residual structure после аудита измерений, режимов, source dependence, selection и спецификации модели. Порождает несколько опровержимых Latent Factor Candidates с Candidate Signatures, proxies и идентификационным статусом. Остаток не считается доказательством скрытой причины.
- **90 Causal Structure Equivalence:** формирует множество структур, совместимых с данными и Assumption Set; различает observational и interventional equivalence; выделяет invariant features, partial orientations, partial-identification bounds и пределы полноты поиска.
- **91 Discriminating Experiment Selection:** выбирает наблюдение/измерение/вмешательство, способное различить Target Hypotheses. Сопоставляет ожидаемую различимость и value of information с cost, risk, reversibility и authority. Hard safety/legal/consent gates имеют veto.
- **92 Sequential Evidence and Stopping Control:** принимает данные последовательных раундов, применяет подходящую sequential inference method, учитывает repeated looks/adaptive assignment, регистрирует amendments и разделяет evidence stop, futility, non-identifiability, safety stop и resource stop.

Сквозной поток:
`Residual/Model Discrepancy → Measurement/Regime/Provenance Audit → Latent Factor Candidates → Candidate Structure Set/Equivalence Class → Targeted Observation or Intervention Design → Preregistered Adaptive Campaign → Sequential Evidence/Stopping → Independent Review → Governed Model Revision`.

Границы взаимодействия:
- 56 передаёт uncertainty/error lineage; 89 проверяет остаточную структуру, не дублируя распространение ошибок.
- 57 передаёт recoverability constraints; 89 не восстанавливает единственное значение при неинъективном преобразовании.
- 37 выполняет проверку конкретного причинного вмешательства; 91 выбирает среди допустимых дизайнов для различения набора гипотез.
- 68 управляет общим экспериментальным циклом; 92 специализирован на статистически корректном последовательном просмотре и остановке.
- 87 проверяет идентифицируемость целевого эффекта; 90 — совместимые причинные структуры и их эквивалентность.
- 88 и 42 управляют версионированной ревизией; результаты 89–92 являются evidence/candidate input, не автоматическим изменением активной модели.

Нельзя считать, что все реальные скрытые переменные восстановимы. Нельзя выбирать один граф, если данные допускают несколько эквивалентных структур. Нельзя исполнять эксперимент без полномочий. Нельзя объявлять sequentially valid вывод на основании неподходящей fixed-sample процедуры. UNKNOWN, NOT_IDENTIFIED и NO_SAFE_DISCRIMINATING_TEST являются допустимыми результатами.

Рецепты 89–92 имеют L1. EXP-89–92 не выполнены; runtime-реализация и эффективность не заявляются. Научные якоря: раздел 52 в `docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md`.


---

## 17. Сопоставимость измерений, диагностика сдвигов и целевой перенос эффекта (93–96)

Рецепты 93–96 добавляют к единой когнитивной архитектуре специализированный межсредовой аналитический контур. Это не отдельные личности или автономные памяти: все статусы, модели, альтернативы и выводы сохраняются в общей Cognitive Identity и общем Working State.

- **93 Measurement Comparability:** до межсредового сравнения проверяет construct definitions, indicators, measurement models, calibration, missingness, partial invariance и допустимые сравнения. Отказ от инвариантности может быть содержательно важным результатом.
- **94 Shift Diagnosis:** различает distribution, conditional, measurement, selection, policy, temporal и candidate mechanism shifts. Различает наблюдаемый сдвиг и причинное объяснение его возникновения; сохраняет mixed/unknown.
- **95 Heterogeneous Effect Validation:** оценивает prespecified effect modifiers и conditional/subgroup effects; учитывает estimand, scale, multiplicity, shrinkage, power, model sensitivity и независимую репликацию.
- **96 Target Effect Transport:** оценивает причинный эффект в заданной target population через selection diagram, sufficient adjustment set, positivity/overlap, standardization/weighting/doubly robust methods и sensitivity.

Поток:
`Source/Target Definition → 93 Measurement Gate → 94 Shift Localization → 46 Mechanism Validity / 87 Identification → 95 Heterogeneity Evidence → 96 Target Estimand → Independent Validation → Governed Decision`.

Разграничение:
- 46 проверяет устойчивость/переносимость причинного механизма; 96 оценивает конкретный target-population estimand при явных assumptions.
- 45 разлагает причинные вклады и посредничество; 95 оценивает надёжность неоднородности эффекта.
- 48 анализирует temporal regime transitions; 94 диагностирует source-target shift с учётом времени.
- 43 исследует latent structures; 93 проверяет measurement model для конкретного сравнения.
- 41 задаёт validity envelope; 94 локализует выход за него.
- 87 проверяет counterfactual identification; 96 не обходит его gate.

Нельзя считать одинаковые названия переменных доказательством одинакового конструкта; отсутствие значимости — доказательством measurement equivalence; marginal shift — доказательством mechanism change; subgroup p-values — доказательством различия эффектов; target similarity — доказательством transportability. Нельзя скрывать lack of overlap, extreme weights, unmeasured effect modification или estimator sensitivity.

Допустимые результаты: COMPARABLE_WITHIN_TESTED_SCOPE, PARTIALLY_COMPARABLE, MIXED_SHIFT, NOT_IDENTIFIED, INSUFFICIENT_POWER, NO_OVERLAP, PARTIALLY_IDENTIFIED и NOT_TRANSPORTABLE_WITH_AVAILABLE_DATA.

Рецепты 93–96 имеют L1. EXP-93–96 не выполнены; runtime-реализация и эффективность не заявляются. Научные якоря — раздел 53 в `docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md`.


---

## 18. Контур выбора, устойчивости обязательств и делегирования решений (97–100)

Рецепты 97–100 образуют единый функциональный контур принятия решений внутри одной Cognitive Identity. Это не четыре автономных агента и не новые независимые центры целей.

- **97 Multi-Criteria Decision Model:** раскрывает критерии, hard constraints, preferences, dominance, Pareto frontier, tradeoffs и чувствительность. Не назначает владельцу решения скрытые веса.
- **98 Distributionally Robust Decision:** проверяет последствия решения по явно обоснованному множеству моделей/распределений. Сохраняет различие parameter, structural, measurement и distribution uncertainty.
- **99 Staged Commitment:** определяет, когда сохранять варианты, когда переходить к следующему этапу, как проверять обратимость и как откатываться.
- **100 Human-AI Delegation:** определяет decision rights, competence envelope, selective automation, abstention, handoff и downstream effects на человека.

Последовательность:
`Goal Stack (18) → Preference/Value Records (17) → Candidate Alternatives → 97 Tradeoff Analysis → 98 Model-Robustness → 99 Commitment Gates → 51 Procedure Routing / 52 Plan Verification → 100 Delegation & Authority → Governed Action → 85 Forecast / 86 Outcome Diagnosis → Learning`.

Параллельный информационный цикл: если неопределённость может изменить выбор, 40/91 формируют различающий вопрос/наблюдение/эксперимент. Если модель выходит за applicability envelope, 41/63 требуют пересмотра, проверки или abstention.

Обязательные различия:
- 40 выбирает получение информации; 97 выбирает между альтернативами достижения цели.
- 17 хранит preference structure; 97 применяет её к конкретному decision contract.
- 51 выбирает допустимую процедуру; 100 задаёт режим ответственности и handoff.
- 52 проверяет выполнимость плана; 99 управляет временными обязательствами, не доказывая выполнимость.
- 63 калибрует метакогнитивную оценку; 98 проверяет последствия множества моделей.
- 85 прогнозирует последствия; 99 определяет этапы и обратимость обязательств.

Нельзя скрывать неразрешённые value conflicts, произвольно выбирать веса, считать worst-case единственно рациональным, принимать rollback на веру, считать abstention безопасным по определению или расширять автономию по одному benchmark score.

Ни один контур не может менять цели, предпочтения, полномочия или правила сам по себе. Требуются provenance, explicit approval, versioning, independent tests and rollback. Рецепты 97–100 имеют L1; EXP не выполнены, runtime не заявляется. Научные якоря — раздел 54 `docs/sources/04_BRAIN_SCIENCE_ANCHORS_FOR_ALGORITHMS.md`.


---

## 19. Runtime: обнаружение незапланированных последствий (101)

**UnplannedConsequenceMonitor (101)** является частью единого когнитивного runtime и той же Cognitive Identity. Он не создаёт отдельную цель, независимую память или новые полномочия.

Входы:
- immutable Action/Intervention Record;
- Forecast Coverage Set из 85;
- исходный контекст, baseline и версии среды;
- наблюдения после действия с provenance и quality;
- карта наблюдаемости и затронутых сторон;
- safety limits, authority и escalation policy.

Выходы:
- Unplanned Consequence Register (UCR);
- Coverage and Missingness Map;
- Baseline/Follow-up Comparison Ledger;
- Affected-Unit Matrix;
- Candidate Mechanism Graph;
- causal status, assumptions, limits and escalation recommendation.

Порядок:
`Action Snapshot → Forecast Coverage Match → Coverage Map → Open-Ended Signal Search → Measurement Validation → Stakeholder/Distribution Assessment → Competing Causes → Causal Identification Handoff → Authorized Escalation → Evidence Update`.

Runtime contracts:
- forecast и исходные наблюдения immutable;
- отсутствие наблюдения не является доказательством отсутствия эффекта;
- UCC вне forecast coverage не считается автоматически причинным;
- агрегат не скрывает subgroup harm;
- множественный поиск и зависимость источников фиксируются;
- UNKNOWN и NOT_IDENTIFIED являются допустимыми статусами;
- causal status содержит assumptions и scope;
- серьёзный сигнал передаётся по существующему safety workflow;
- 101 не имеет полномочий самостоятельно останавливать, откатывать, менять policy или production code;
- любые действия требуют authority через существующие gates 51/52/99/100;
- один UCR связывает action, evidence, models, affected units, decision and outcome в единой Cognitive Identity.

Алгоритм 101 остаётся L1. EXP-101-01–12 не выполнены; runtime-код и практическая эффективность не заявляются.


---

## 20. Runtime: аудит локально-системной согласованности (102)

**LocalSystemAlignmentAuditor (102)** — функция единого runtime для проверки того, что локальные метрики и решения подсистем сохраняют связь с верхнеуровневыми целями и ограничениями. Это не отдельный агент и не источник самостоятельных целей.

Входы:
- system boundary и её версия;
- Goal Decomposition из 18 и Preferences из 17;
- локальные цели, KPI, стимулы и их validity envelopes;
- граф подсистем и потоков ресурсов/работы/информации/риска;
- системные исходы, constraints и affected stakeholders;
- measurements, uncertainty, provenance, missingness;
- альтернативные модели и контрпримеры.

Выходы:
- Local–System Alignment Audit (LSAA);
- Goal Decomposition Trace;
- Metric Adequacy / Proxy Gap Matrix;
- Interdependency and Flow Map;
- Cost Displacement and Externality Ledger;
- Local–System Conflict Register;
- Warrant Debt / Unresolved Proof Obligations Register;
- handoff с рекомендациями, scope и unresolved evidence.

Порядок:
`Freeze Boundary and Goals → Inventory Local Metrics/Incentives → Reconstruct Flows → Validate Local-to-System Inference → Generate Counterexamples → Test Dynamic Adaptation → Register Warrant Debt → Governed Handoff`.

Runtime contracts:
- единая Cognitive Identity, единые цели и общий Working State;
- локальный KPI не переименовывается в системную цель;
- неизвестные потоки не приравниваются к нулю;
- cost/risk displacement не считается устранением затрат;
- aggregation rules и assumptions хранятся вместе с выводом;
- hard constraints нельзя компенсировать локальными улучшениями;
- причинная атрибуция отделена от корреляции;
- 102 не создаёт нормативные веса, не меняет цели и не запускает корректировки;
- фактические незапланированные последствия связываются с 101;
- все открытые доказательные обязательства остаются видимыми.

Статус: L1; EXP-102-01–12 не выполнены; runtime-код и практическая эффективность не заявляются.


---

## 21. Runtime: диагностика эпистемических противоречий (103)

**ContradictionLocalizer (103)** — диагностическая функция единого runtime. Она не является отдельным агентом и не изменяет активную модель мира.

Порядок:
`Register Claims → Align Context → Formal Conflict Check → Enumerate Minimal Conflict Sets → Localize Source Layer → Compare Explanations → Select Discriminating Test → Governed Handoff`.

Входы: Claim Records, provenance, timestamps, entity identity, definitions, units, validity envelopes, rule/model graph, source-dependence, measurement uncertainty and transformation traces.

Выходы: Contradiction Case, Context Alignment Matrix, Conflict Type Classification, Minimal Conflict Set Registry, Provenance Map, Conflict Localization Graph, Competing Explanation Register, Impact Map, Discriminating Test Request and Governed Handoff.

Контракты:
- исходные утверждения и provenance неизменяемы;
- объект/время/единицы/определения проверяются до признания противоречия;
- противоречие не запускает логическое explosion;
- неизвестные причины остаются UNKNOWN;
- coherence — диагностический сигнал, не критерий истины;
- конфликтующие и surprising evidence не удаляются ради согласованности;
- 103 не выбирает истинную сторону и не допускает изменение модели;
- изменение понятий передаётся 42, causal model change — 88;
- все ветви и результаты остаются в одном Working State единой Cognitive Identity.

Статус: L1; EXP-103-01–12 не выполнены; runtime-код и практическая эффективность не заявляются.


---

## 22. Runtime: аудит ненаблюдения и обоснованного отсутствия (104)

**NonObservationAuditor (104)** оценивает доказательную силу отсутствующего сигнала/записи. Его уникальная функция — проверить, существовала ли реальная возможность наблюдения и мог ли метод обнаружить целевое явление при его наличии.

Порядок:
`Target Proposition → Scope Definition → Observation Opportunity Ledger → Detection Capability Profile → Missingness/Censoring Audit → Negative Evidence Assessment → Absence Warrant → Discriminating Observation`.

Входы: точное отрицательное утверждение; границы популяции/времени/пространства/корпуса; журнал возможностей наблюдения; метод и его чувствительность/специфичность; пределы обнаружения; сырые записи и provenance; фильтры, пропуски, цензурирование, выборка и зависимость каналов.

Выходы: Non-Observation Audit; Observation Coverage Matrix; Missingness/Censoring Classification; Search Completeness Record; Negative Evidence Assessment; Absence Warrant Record; список недостающих возможностей и план различающего наблюдения.

Контракты:
- отсутствие записи не равно отсутствию явления;
- неизмеренное не равно нулю; необнаруженное не равно несуществующему;
- отрицательный результат интерпретируется относительно чувствительности, условий, окна, области и знаменателя возможностей;
- цензурирование, detection limit, MNAR и слепые зоны сохраняются явно;
- несколько каналов не считаются независимыми при общих источниках ошибок;
- глобальный вывод об отсутствии не делается из неполного корпуса/поиска;
- UNKNOWN и невозможность проверки не повышают силу отрицательного свидетельства;
- 104 не открывает скрытые переменные сам и не меняет модель мира;
- все записи остаются в одном Working State единой Cognitive Identity.

Статус: L1; EXP-104-01–12 не выполнены; runtime-код и эмпирическая эффективность не заявляются.


---

## 23. Runtime-функция: карта информационной достижимости (105)

**InformationReachabilityMapper (105)** — внутренняя функция единого runtime, которая строит и обновляет версионируемую карту доступности информации о target quantities. Это не отдельный агент, не самостоятельная Cognitive Identity и не механизм постановки собственных целей.

Порядок:
`Freeze Map Boundary → Define Target Quantities → Inventory Channels → Trace Observation Transformations → Map Spatial/Temporal Coverage → Assess Model Observability → Assess Practical Measurement → Classify Limitations → Build Conditional Reachability → Validate → Version → Handoff`.

Входы: MapBoundaryRecord, TargetQuantityRegistry, ObservationChannelInventory, ObservationTransformationChain, sensor/measurement models, calibration, noise, geometry/topology, timing, unknown inputs, resource/access constraints, provenance and prior map versions.

Выходы: Information Reachability Map (IRM), Coverage and Topology Layer, Temporal Reachability Layer, Model Observability Assessment, Practical Measurement Capability, Limitation Classification Ledger, Conditional Reachability Graph, MultiChannel Complementarity Matrix, Blind Region Register and Versioned Map Handoff.

Контракты:
- карта всегда ограничена target, model, configuration, environment, time and scope;
- geometric coverage не равна valid measurement;
- theoretical observability не равна practical precision;
- detectability не равна full reconstruction or identifiability;
- resource/access limitation не называется fundamental impossibility;
- unknown inputs, dependent channels, uncertainty and blind regions сохраняются явно;
- model-only reachability не выдаётся за empirical validation;
- 105 не выбирает и не запускает измерения; выбор передаётся 40/91, experiment cycle — 68;
- latent-variable hypotheses передаются 43, shift diagnosis — 94, absence warrant — 104;
- все версии и handoff возвращаются в общий Working State с provenance.

Статус: L1; EXP-105-01–12 не выполнены; runtime-реализация и эффективность не заявляются.
