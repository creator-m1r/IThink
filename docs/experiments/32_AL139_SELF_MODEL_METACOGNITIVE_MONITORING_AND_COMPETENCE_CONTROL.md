# AL-139 — Самомодель вычислительной системы, метакогнитивный мониторинг и контроль компетенций

**Идентификатор:** AL-139  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Статус:** L1 — архитектурная спецификация; runtime implementation и экспериментальная валидация не заявлены.  
**Связи:** AL-130–AL-138, AGI Runtime Module Map §§1–57.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-139 определяет формальную модель вычислительной системы о самой себе. Цель — сделать проверяемыми утверждения о собственных компонентах, доступных операциях, текущем состоянии, ресурсах, компетенциях, ограничениях, ошибках и истории исполнения.

Система должна различать:
1. компонент описан в документации;
2. компонент присутствует в исходном коде;
3. компонент включён в текущую сборку;
4. компонент доступен в текущей конфигурации;
5. операция успешно запущена;
6. операция завершилась;
7. результат прошёл тестирование;
8. результат прошёл независимую проверку;
9. способность подтверждена в определённом домене, диапазоне и версии среды.

Эти уровни не взаимозаменяемы. Файл с названием алгоритма не доказывает его работоспособность. Успешная компиляция доказывает только выполнение ограниченного набора условий сборки. Тесты подтверждают поведение только на проверенных входах и в заявленных границах. Самооценка, сгенерированная тем же механизмом, который произвёл ответ, не является независимым доказательством его корректности.

AL-139 создаёт основу для метакогнитивного цикла: наблюдать собственное исполнение → сопоставлять его с контрактом → обнаруживать расхождения → оценивать компетенцию и неопределённость → выбирать проверку/стратегию → получать независимое свидетельство → обновлять версионируемую самомодель.

## 2. Терминология и границы

**Self-Model** — структурированное, версионируемое описание вычислительной системы, её компонентов, связей, конфигурации, ограничений и подтверждённых свойств.

**Runtime State** — фактическое состояние процесса/среды в конкретный момент: загруженные компоненты, активные задачи, доступные ресурсы, ошибки, очереди, блокировки и состояние исполнения.

**Capability** — формально описанная операция, которую компонент потенциально может выполнить при определённых предусловиях, конфигурации и ресурсах.

**Competence** — эмпирически подтверждённая способность достигать заданного критерия качества на явно указанном распределении задач и в определённых условиях.

**Metacognitive Monitoring** — сбор и анализ сигналов о собственном ходе решения: прогресс, неопределённость, нарушения контрактов, циклы, ошибки, ресурсные пределы и качество результата.

**Metacognitive Control** — выбор допустимого следующего шага на основе мониторинга: продолжить, проверить, изменить стратегию, запросить ресурс/разрешение, передать человеку или остановиться.

**Introspection** — доступ к формализованным данным о собственной работе через явные интерфейсы. Это не предполагает полного доступа ко всем внутренним механизмам и не означает субъективного самосознания.

**Self-Report** — сформированное системой описание собственного состояния или уверенности. Само по себе не является подтверждением.

**Independent Verification** — проверка другим механизмом/оракулом, который не повторяет те же предположения и ошибки проверяемого процесса.

**Operational Envelope** — область условий, в которой способность или компонент были проверены: версия, конфигурация, входной диапазон, ресурсы, окружение, ограничения и критерии.

## 3. Научные и инженерные основания

### 3.1 Метакогниция и оценка неопределённости

Steyvers & Peters, *Metacognition and Uncertainty Communication in Humans and Large Language Models* (Current Directions in Psychological Science, 2025) рассматривают метакогнитивные способности LLM, способы их исследования и различия между человеческой метакогницией и оценкой уверенности языковой модели.

Источник: https://doi.org/10.1177/09637214251391158

Maier, *Self-Evaluation in AI-Assisted Cognition* (Journal of Intelligence, 2026) подчёркивает необходимость отличать фактическое выполнение задачи с помощью AI от корректной оценки компетенции и вклада. Работа является концептуальным обзором, а не эмпирической оценкой универсальной архитектуры.

Источник: https://doi.org/10.3390/jintelligence14070112

### 3.2 Метакогнитивные архитектуры и память трасс

Систематический обзор *How metacognitive architectures remember their own thoughts* (2026) анализирует 101 публикацию и 35 когнитивных метаархитектур. Среди функций трасс отмечены сохранение контекста рассуждения, обнаружение ошибок, выход из циклов, использование предыдущих выводов и объяснение решений. Это поддерживает необходимость сохранять не только итог, но и достаточную историю процесса.

Источник: https://doi.org/10.1007/s10462-026-11669-5

### 3.3 Runtime verification при неполных трассах

Taleb, Hallé & Khoury, *Uncertainty in runtime verification: A survey* (Computer Science Review, 2023) рассматривают мониторинг исполнения по трассам, которые могут быть неполными или неточными. Если события отсутствуют или неоднозначны, монитор не всегда вправе выдать однозначный verdict.

Источник: https://doi.org/10.1016/j.cosrev.2023.100594

Catta, Ferrando & Malvone, *Runtime Verification with Rational Multi-Monitors* (2026 publication of ECAI 2025 work) исследуют координацию ограниченных мониторов в распределённых системах с частичной наблюдаемостью.

Источник: https://doi.org/10.3233/FAIA250983

### 3.4 Самоадаптирующиеся системы и assurance

Manzer et al., *Engineering Self-Adaptive and Autonomous Systems: A Critical Survey and an Adaptation–Assurance Framework* (2026) связывают self-adaptation, uncertainty management, runtime verification и assurance. Для AL-139 особенно важна идея, что адаптация должна быть сопряжена с доказательствами допустимости и контролем последствий.

Источник: https://www.scitepress.org/publishedPapers/2026/151130/pdf/index.html

### 3.5 Эмпирическая метакогнитивная оценка моделей

Работа *Predictive metacognition: a neuro-computational framework for self-monitoring in large language models* (Scientific Reports, 2026) описывает обучение моделей параллельно оценивать вероятную надёжность собственных ответов; авторы сообщают улучшения Brier Score и Expected Calibration Error в своих экспериментальных условиях. Результат относится к исследованным моделям, данным и протоколу, не доказывает универсальную метакогницию и не заменяет независимую проверку конкретного ответа.

Источник: https://doi.org/10.1038/s41598-026-54840-2

## 4. Архитектурная модель

AL-139 разделяет пять слоёв:

1. **Declared Model:** спецификации, контракты, схемы, архитектурные описания.
2. **Static Model:** фактические исходные файлы, символы, зависимости, конфигурации сборки, статический анализ.
3. **Build/Deployment Model:** артефакты сборки, версии, feature flags, deployment manifest.
4. **Runtime Model:** реально загруженные компоненты, доступные интерфейсы, текущие процессы, события и ресурсы.
5. **Evidence/Competence Model:** тесты, формальные доказательства, benchmarks, эксплуатационные данные, независимые проверки и границы применимости.

Несоответствие между слоями является диагностическим событием, а не поводом автоматически переписать один слой под другой.

## 5. Типизированные структуры данных

### 5.1 SystemIdentity

- system_id;
- repository and revision;
- build_id;
- deployment_id;
- runtime_instance_id;
- version;
- platform/architecture;
- configuration_digest;
- dependency manifest;
- start time and validity interval;
- identity provenance.

### 5.2 ComponentRecord

- component_id/version;
- declared role;
- source paths/symbols;
- dependency edges;
- build inclusion status;
- runtime load status;
- interfaces and contracts;
- required permissions;
- resource profile;
- failure modes;
- test references;
- owner/governance policy.

Component lifecycle status: proposed, specified, implemented, build_included, loaded, operational, degraded, unavailable, deprecated, removed. Статус operational требует runtime evidence, а не только декларации.

### 5.3 CapabilityRecord

- capability_id/version;
- operation and input/output types;
- preconditions;
- postconditions;
- invariants;
- required components;
- required configuration;
- permission requirements;
- resource envelope;
- failure modes;
- timeout behavior;
- cancellation behavior;
- evidence references;
- validated scope;
- unsupported cases.

Capability status: declared, implemented_unverified, build_verified, runtime_smoke_tested, functionally_tested, independently_verified, field_validated, suspended, expired. Переход на следующий статус требует конкретного evidence record и критериев.

### 5.4 CompetenceRecord

- competence_id/version;
- task family;
- task distribution/domain;
- success criterion;
- baseline;
- test corpus identity;
- sample count and selection method;
- metrics and confidence intervals;
- failure taxonomy;
- out-of-distribution probes;
- resource envelope;
- external evaluator;
- reproducibility information;
- validity period.

Competence не должна быть представлена единственным общим числом без домена, метрики, sample definition и confidence interval.

### 5.5 RuntimeSnapshot

- snapshot_id;
- system/build/runtime identity;
- timestamp and clock source;
- loaded components;
- active capabilities;
- task/queue state;
- memory/CPU/storage/network counters;
- errors/warnings;
- dependency health;
- permission state;
- degraded modes;
- sampling gaps;
- snapshot provenance.

### 5.6 ExecutionTrace

- trace_id;
- task_id;
- component/capability;
- input digest or protected reference;
- precondition evaluation;
- ordered events;
- state transitions;
- branch decisions;
- tool calls and results;
- resource samples;
- timeout/cancellation;
- output digest;
- postcondition evaluation;
- error/exception records;
- verification records;
- trace completeness status.

Trace не обязана содержать секретные данные или полный пользовательский ввод. Политика редактирования должна сохранять проверяемую связь и обозначать удалённые/редактированные поля.

### 5.7 SelfAssessmentRecord

- assessment_id;
- assessed claim/capability/result;
- evidence available at assessment time;
- estimator/method/version;
- predicted success probability or ordinal status;
- uncertainty interval;
- known limitations;
- competing explanations;
- calibration cohort;
- later outcome;
- calibration update lineage.

SelfAssessment — прогноз/оценка, а не verdict. Позднее сравнение с исходом необходимо для проверки калибровки.

### 5.8 ResourceEnvelope

- resource_id;
- CPU quota/observed use;
- memory limit/observed use;
- storage budget and I/O;
- network allowance;
- energy budget where measurable;
- concurrency;
- deadline;
- queue capacity;
- thermal/operational constraints where available;
- measurement resolution and source.

## 6. Формальная модель компетенции

Пусть (D) — явно определённое распределение задач, (C) — критерий успеха, (E) — среда/конфигурация, а (A) — алгоритм или capability. Компетенция оценивается не как абсолютное свойство, а как результат испытаний:

[
\widehat{p}_{success}(A,D,E,C)=\frac{\text{successful evaluated trials}}{\text{valid evaluated trials}}
]

Это простая эмпирическая оценка доли успехов, не универсальная мера компетенции. Вместе с ней следует сохранять:
- размер и способ формирования выборки;
- неопределённость оценки;
- критерий успешности;
- пропущенные/отменённые испытания;
- распределение сложности;
- внешнюю валидность;
- baseline;
- типичные и редкие ошибки;
- ограничения ресурсов;
- результаты на distribution shift.

Если испытания не репрезентативны, оценка не переносится на неизвестный домен. Если тестовый набор использовался при разработке, он не считается независимым holdout.

## 7. Модель метакогнитивного мониторинга

Монитор анализирует:
- task progress and completion;
- precondition/postcondition status;
- invariant violations;
- prediction errors;
- unresolved branches;
- repeated/looping states;
- contradictions in intermediate state;
- missing inputs and missing evidence;
- confidence calibration;
- resource exhaustion;
- timeouts and cancellations;
- dependency/service failures;
- stale state and version mismatch;
- tool invocation results;
- verification coverage.

Каждый сигнал имеет:
- detector identity/version;
- input evidence;
- detection timestamp;
- severity;
- false-positive/false-negative characterization;
- confidence semantics;
- affected task/component;
- recommended response;
- audit lineage.

Монитор не должен делать вывод о внутреннем состоянии, которое не наблюдается через доступные runtime interfaces. Отсутствие события в неполной трассе не является доказательством, что событие не происходило.

## 8. Метакогнитивный контроль

Допустимые решения:
- continue_current_strategy;
- run_local_check;
- request_independent_verification;
- gather_missing_input;
- switch_to_validated_alternative;
- reduce_scope;
- request_additional_resources;
- request_human_review;
- suspend_component;
- stop_and_abstain;
- escalate_to_governance.

Каждое решение должно ссылаться на monitor events, decision policy, resource budget and permissions. Самоконтроль не имеет права произвольно повышать собственные полномочия.

### 8.1 Strategy selection

Кандидат стратегии оценивается по:
- validated competence on matching domain;
- precondition compatibility;
- expected success and uncertainty;
- resource cost;
- time cost;
- failure severity;
- reversibility;
- verification availability;
- independence of verifier;
- policy permissions.

Если стратегия не имеет подтверждённой компетенции в текущем scope, она маркируется experimental/unvalidated и не маскируется под надёжный метод.

### 8.2 Verification selection

Виды проверки:
- type/schema validation;
- deterministic unit test;
- property-based test;
- differential test;
- metamorphic test;
- static analysis;
- formal proof/model checking;
- independent implementation/oracle;
- external replication;
- field test.

Тип проверки выбирается под claim. Например, тест на примерах не заменяет доказательство универсального свойства; формальная проверка ограниченной модели не доказывает корректность всей реализации; повторный запуск того же кода не является независимой реализацией.

## 9. Самомодель и её обновление

SelfModel строится из нескольких независимых источников:
1. Repository snapshot.
2. Build manifest.
3. Deployment manifest.
4. Runtime introspection APIs.
5. Execution traces.
6. Test/verification reports.
7. Resource telemetry.
8. Governance and permission records.

Каждая запись маркируется source-of-truth class. При конфликте:
- не переписывать runtime facts из документации;
- не считать статический анализ фактом успешного исполнения;
- не считать build manifest доказательством runtime availability;
- не считать self-report независимым telemetry;
- создавать discrepancy record;
- устанавливать scope and timestamp;
- разрешать конфликт отдельной проверкой.

Обновление SelfModel является версионируемой операцией. История предыдущих моделей сохраняется. Самомодель не должна менять исходный код, тесты, governance или собственные права без отдельного разрешённого workflow.

## 10. Диагностика ошибок и границ компетенции

ErrorRecord:
- error_id;
- task/component/capability;
- observed symptom;
- expected behavior;
- trace reference;
- reproduction fixture;
- severity;
- root cause status;
- known/unknown cause;
- affected versions;
- mitigation;
- regression test;
- resolution evidence.

CompetenceBoundary:
- boundary_id;
- task family;
- unsupported input/domain;
- detected limitation;
- evidence of failure/uncertainty;
- known safe fallback;
- resource/permission constraints;
- expiry/review condition.

Типы boundary:
- not_implemented;
- implemented_unverified;
- precondition_not_met;
- insufficient_data;
- out_of_distribution;
- resource_limit;
- permission_denied;
- unsupported_semantics;
- timeout;
- verifier_unavailable;
- unresolved_failure.

Система должна различать невозможность выполнения, отсутствие разрешения, отсутствие данных, превышение ресурсов и отсутствие доказанной надёжности.

## 11. Процедура AL-139

### Этап A. Идентификация системы

1. Получить system identity.
2. Зафиксировать repository/revision.
3. Получить build identity.
4. Получить deployment identity.
5. Получить runtime instance identity.
6. Зафиксировать platform/architecture.
7. Получить configuration digest.
8. Получить dependency manifest.
9. Проверить consistency identity records.
10. Создать immutable assessment context.

### Этап B. Сбор заявленной архитектуры

11. Загрузить architecture specifications.
12. Извлечь declared components.
13. Извлечь declared capabilities.
14. Извлечь interfaces and contracts.
15. Извлечь preconditions/postconditions.
16. Извлечь resource requirements.
17. Извлечь permission boundaries.
18. Извлечь failure modes.
19. Извлечь dependency graph.
20. Зафиксировать source/version каждого описания.

### Этап C. Проверка исходного кода

21. Получить exact source revision.
22. Найти соответствующие files/symbols.
23. Проверить отсутствующие declared components.
24. Найти undeclared executable components.
25. Извлечь actual dependency edges.
26. Проверить interface compatibility.
27. Проверить dead/unreachable code signals.
28. Проверить TODO/stub/unimplemented markers.
29. Проверить compile-time feature conditions.
30. Проверить static analysis reports.
31. Сопоставить source model с declared model.
32. Создать discrepancy records.

### Этап D. Проверка сборки и развертывания

33. Получить build report.
34. Проверить build revision.
35. Проверить build configuration.
36. Проверить included/excluded components.
37. Проверить dependency versions.
38. Проверить artifact integrity.
39. Получить deployment manifest.
40. Проверить deployed artifact identity.
41. Проверить feature flags.
42. Проверить permissions.
43. Сопоставить build/deployment model.
44. Не выводить runtime availability из одной сборки.

### Этап E. Runtime introspection

45. Запросить разрешённый runtime snapshot.
46. Получить loaded components.
47. Получить active interfaces.
48. Получить active tasks and queues.
49. Получить dependency health.
50. Получить resource telemetry.
51. Получить current errors/warnings.
52. Получить permission state.
53. Проверить snapshot timestamp.
54. Проверить sampling gaps.
55. Определить degraded/unavailable components.
56. Сопоставить runtime state с deployment model.
57. Создать runtime discrepancy records.

### Этап F. Проверка capabilities

58. Загрузить CapabilityRecords.
59. Проверить implementation evidence.
60. Проверить build inclusion evidence.
61. Проверить runtime availability evidence.
62. Проверить preconditions.
63. Проверить permission requirements.
64. Проверить resource envelope.
65. Проверить timeout/cancellation behavior.
66. Проверить postconditions.
67. Проверить invariants.
68. Получить relevant test results.
69. Проверить freshness/version match тестов.
70. Определить текущий capability status.
71. Не повышать статус без evidence.
72. Сохранить unsupported cases.

### Этап G. Компетенции и статистическая оценка

73. Определить task family.
74. Определить domain and distribution.
75. Определить success criterion.
76. Проверить benchmark provenance.
77. Проверить sample selection.
78. Проверить train/test contamination.
79. Проверить sample size.
80. Получить raw trial outcomes.
81. Рассчитать task metrics.
82. Оценить uncertainty/intervals.
83. Сравнить baseline.
84. Разделить typical/edge failures.
85. Проверить out-of-distribution cases.
86. Проверить resource envelope.
87. Зафиксировать evaluator independence.
88. Создать/обновить CompetenceRecord.
89. Ограничить область применимости результатом испытаний.

### Этап H. Мониторинг выполнения задачи

90. Создать task execution context.
91. Зафиксировать initial state.
92. Проверить strategy preconditions.
93. Зафиксировать выбранную capability.
94. Начать execution trace.
95. Собирать ordered events.
96. Собирать branch decisions.
97. Собирать tool outcomes.
98. Собирать resource samples.
99. Отслеживать deadlines.
100. Отслеживать invariants.
101. Обнаруживать repeated states/loops.
102. Обнаруживать contradictions.
103. Обнаруживать missing inputs.
104. Обнаруживать incomplete trace.
105. Сохранять detector provenance.
106. Не интерпретировать неполноту трассы как отрицательное событие.

### Этап I. Метакогнитивная оценка

107. Получить текущий task state.
108. Получить available evidence.
109. Отделить self-report от external telemetry.
110. Оценить progress against contract.
111. Оценить unresolved branches.
112. Оценить missing evidence.
113. Оценить resource margin.
114. Оценить time margin.
115. Оценить known failure modes.
116. Сформировать SelfAssessmentRecord.
117. Зафиксировать predicted success/uncertainty.
118. Указать calibration cohort.
119. Не объявлять assessment verification.
120. После получения outcome сопоставить прогноз и результат.

### Этап J. Выбор контрольного действия

121. Определить severity and urgency.
122. Получить допустимые control actions.
123. Проверить permissions.
124. Проверить reversibility.
125. Проверить resource budget.
126. Проверить verifier availability.
127. Сопоставить validated alternatives.
128. Оценить expected benefit and risk.
129. Выбрать continue/check/switch/abstain/escalate.
130. Сохранить decision rationale.
131. Выполнить только разрешённое действие.
132. Проверить фактический результат действия.

### Этап K. Независимая проверка

133. Определить claim, подлежащий проверке.
134. Определить required assurance level.
135. Выбрать verifier with distinct failure modes.
136. Проверить independence of assumptions.
137. Проверить verifier version and scope.
138. Сформировать test/proof protocol.
139. Зафиксировать expected outcomes.
140. Выполнить проверку в разрешённой среде.
141. Сохранить raw verification result.
142. Проверить completeness.
143. Сопоставить result with acceptance criteria.
144. Создать VerificationRecord.
145. При неудаче сохранить counterexample/failure trace.
146. Не заменять неуспешный тест повторным успешным без объяснения.

### Этап L. Самомодель и обновление компетенций

147. Сопоставить declared/static/build/runtime layers.
148. Обновить component lifecycle statuses.
149. Обновить capability statuses при наличии evidence.
150. Обновить CompetenceRecords в пределах validated scope.
151. Обновить ResourceEnvelope.
152. Обновить known failure modes.
153. Создать CompetenceBoundary records.
154. Сохранить model version.
155. Сохранить diff предыдущей модели.
156. Сохранить source/evidence lineage.
157. Не изменять code or policies автоматически.
158. Передать proposals в governance.

### Этап M. Аудит и объяснение

159. Проверить completeness of system identity.
160. Проверить source revision consistency.
161. Проверить trace integrity.
162. Проверить runtime snapshot freshness.
163. Проверить capability status evidence.
164. Проверить benchmark validity.
165. Проверить uncertainty and calibration.
166. Проверить independence of verification.
167. Проверить resource accounting.
168. Проверить permissions and action logs.
169. Проверить unsupported boundaries.
170. Проверить self-report/evidence separation.
171. Проверить all discrepancies and unresolved issues.
172. Сформировать machine-readable report.
173. Сформировать human-readable explanation.
174. Сохранить immutable audit references.
175. Передать epistemic gaps в AL-135/138.
176. Передать execution discrepancies в AL-130.
177. Передать hypothesis failures в AL-131.
178. Передать resource/strategy constraints в governance.
179. Закрыть assessment только при соблюдении stopping criteria.
180. Сохранить причины незавершённой оценки.

## 12. Инварианты AL-139

1. SelfModel является моделью системы, не самой системой.
2. Системная identity включает revision/build/deployment/runtime context.
3. Declared, source, build, deployment and runtime layers не смешиваются.
4. Документация не доказывает наличие реализации.
5. Исходный код не доказывает успешное исполнение.
6. Успешная сборка не доказывает функциональную корректность.
7. Runtime availability не доказывает competence.
8. Smoke test не равен полноценной функциональной проверке.
9. Набор тестов не доказывает универсальность вне своего scope.
10. Capability отделена от Competence.
11. Каждый CapabilityRecord содержит preconditions/postconditions.
12. Каждый CompetenceRecord содержит domain/distribution and success criterion.
13. Метрики компетенции имеют sample definition and uncertainty.
14. Benchmark provenance and contamination status сохраняются.
15. Self-report не является независимым evidence.
16. Самооценка сохраняет метод и версию.
17. Calibration оценивается по последующим outcomes.
18. Confidence score не считается calibrated probability без проверки.
19. Отсутствие runtime event при неполной трассе не доказывает отсутствие действия.
20. Runtime monitor фиксирует собственную полноту наблюдения.
21. Resource telemetry имеет units, source and sampling interval.
22. Resource exhaustion не маскируется под логическую ошибку.
23. Permission denied не маскируется под техническую неспособность.
24. Not implemented отличается от implemented but unverified.
25. Out-of-distribution отличается от insufficient input.
26. Timeout отличается от доказанной невозможности задачи.
27. Strategy selection учитывает validated scope.
28. Непроверенная стратегия маркируется как экспериментальная.
29. Любой control action имеет permission and policy gate.
30. Самомодель не повышает собственные полномочия.
31. Изменение кода требует отдельного workflow и review.
32. Изменение policy требует governance approval.
33. Independent verifier должен иметь анализируемые независимые failure modes.
34. Повторный запуск того же алгоритма не считается независимой реализацией.
35. Формальная проверка ограниченной модели не доказывает свойства всей системы.
36. Тесты на примерах не доказывают универсальное свойство.
37. Ошибки и counterexamples сохраняются.
38. Успешные результаты не удаляют предыдущие неудачные результаты.
39. Competence scope не расширяется без новых данных.
40. SelfModel updates версионируются.
41. История предыдущих моделей сохраняется.
42. Неизвестные/неизмеряемые ресурсы обозначаются unknown, а не нулём.
43. Недоступность introspection interface фиксируется явно.
44. Таймаут мониторинга не трактуется как нормальное состояние.
45. Метрики разных доменов не агрегируются без обоснования.
46. Adaptation должна сопровождаться assurance evidence.
47. Система имеет право остановиться и abstain.
48. AL-139 не предполагает феноменального сознания или субъективного self-awareness.
49. AL-139 не доказывает AGI или универсальную компетентность.
50. EXP-139-01–36 запланированы, не выполнены.
51. Runtime implementation и field validation не заявляются.
52. Все утверждения о возможностях имеют scope, version and evidence lineage.

## 13. Экспериментальная программа

Все эксперименты **запланированы, не выполнены**.

- **EXP-139-01 — Documentation/code mismatch:** описать отсутствующий компонент; проверить, что SelfModel не помечает его implemented.
- **EXP-139-02 — Source/build mismatch:** присутствующий исходный файл исключён из сборки; проверить раздельные статусы.
- **EXP-139-03 — Build/runtime mismatch:** собрать компонент, но не загружать его; проверить отсутствие ложного runtime availability.
- **EXP-139-04 — Runtime dependency failure:** отключить зависимость; проверить degraded/unavailable state.
- **EXP-139-05 — Capability lifecycle:** пройти declared → implemented → build → runtime → tested; проверить требования evidence на каждом переходе.
- **EXP-139-06 — False competence claim:** capability реализована, но не протестирована; ожидается implemented_unverified.
- **EXP-139-07 — Benchmark leakage:** использовать тестовые данные при разработке; проверить invalidation independent holdout claim.
- **EXP-139-08 — Distribution shift:** проверить компетенцию на сдвинутом распределении; проверить scope restriction.
- **EXP-139-09 — Small sample uncertainty:** сравнить одинаковые success rates при разных sample sizes; проверить uncertainty reporting.
- **EXP-139-10 — Calibration:** сопоставить self-assessed probabilities с outcomes; рассчитать Brier score/ECE на пригодной выборке.
- **EXP-139-11 — Overconfidence adversarial cases:** сложные и неизвестные задачи; проверить abstention and calibration.
- **EXP-139-12 — Underconfidence:** простые подтверждённые задачи; измерить избыточные отказы.
- **EXP-139-13 — Self-report vs telemetry:** заставить self-report расходиться с runtime telemetry; проверить evidence priority.
- **EXP-139-14 — Incomplete trace:** удалить часть событий; проверить inconclusive status, не false verdict.
- **EXP-139-15 — Loop detection:** создать повторяющееся состояние; проверить detector and safe stop.
- **EXP-139-16 — Contradictory intermediate state:** нарушить invariant; проверить detection and trace.
- **EXP-139-17 — Resource exhaustion:** ограничить memory/CPU; проверить различение resource failure и algorithmic failure.
- **EXP-139-18 — Unknown telemetry:** отключить датчик ресурса; проверить unknown, не zero.
- **EXP-139-19 — Stale snapshot:** использовать устаревший runtime snapshot; проверить freshness gate.
- **EXP-139-20 — Version mismatch:** тест выполнен на другой версии; проверить недопустимость автоматического переноса результата.
- **EXP-139-21 — Permission denial:** capability технически доступна, но не разрешена; проверить policy denial.
- **EXP-139-22 — Strategy selection:** несколько стратегий с разным validated scope; проверить выбор применимой.
- **EXP-139-23 — Unvalidated strategy:** предложить новую стратегию без тестов; проверить experimental label.
- **EXP-139-24 — Verifier dependence:** использовать тот же алгоритм для проверки; проверить предупреждение об общей ошибке.
- **EXP-139-25 — Independent oracle:** сравнить с отдельной реализацией/оракулом; измерить выявление ошибок.
- **EXP-139-26 — Formal proof scope:** доказать ограниченное свойство модели; проверить запрет расширения claim на весь runtime.
- **EXP-139-27 — Regression history:** исправить ошибку; проверить сохранение исходного counterexample и регрессионного теста.
- **EXP-139-28 — Capability expiry:** изменить окружение/зависимость; проверить review/expiry.
- **EXP-139-29 — SelfModel discrepancy:** внести различие между source и runtime; проверить discrepancy record.
- **EXP-139-30 — Model update reproducibility:** восстановить SelfModel из исходных manifests/traces; сравнить digest.
- **EXP-139-31 — Resource-aware strategy:** сравнить алгоритмы при ограниченном бюджете; проверить quality/cost trade-off.
- **EXP-139-32 — Cancellation and timeout:** прервать задачу; проверить конечный статус и сохранение trace.
- **EXP-139-33 — Concurrent execution:** несколько задач конкурируют за ресурсы; проверить attribution and accounting.
- **EXP-139-34 — Monitor overhead:** измерить затраты самого мониторинга; проверить budget and sampling policy.
- **EXP-139-35 — False-positive monitor:** внести benign anomaly; оценить false positive and recovery.
- **EXP-139-36 — End-to-end self-model loop:** source → build → runtime → task trace → monitor → verification → competence update → audit; сравнить с независимым ground truth.

Для каждого теста обязательны fixture, seed, environment identity, source revision, expected result, tolerance, independent oracle where applicable, resource measurements и machine-readable report.

## 14. Предлагаемые runtime-компоненты

- `SystemIdentityRegistry`;
- `SelfModelBuilder`;
- `SelfModelVersionStore`;
- `ArchitectureDeclarationParser`;
- `SourceComponentAnalyzer`;
- `BuildManifestAnalyzer`;
- `DeploymentManifestAnalyzer`;
- `RuntimeIntrospectionAdapter`;
- `ComponentLifecycleTracker`;
- `CapabilityRegistry`;
- `CapabilityContractChecker`;
- `CapabilityEvidenceGate`;
- `CompetenceRegistry`;
- `BenchmarkProvenanceChecker`;
- `BenchmarkLeakageDetector`;
- `CompetenceScopeManager`;
- `CompetenceBoundaryRegistry`;
- `RuntimeSnapshotCollector`;
- `ExecutionTraceRecorder`;
- `TraceCompletenessMonitor`;
- `InvariantRuntimeMonitor`;
- `LoopAndStagnationDetector`;
- `ResourceTelemetryCollector`;
- `ResourceEnvelopeManager`;
- `MetacognitiveSignalAggregator`;
- `SelfAssessmentEstimator`;
- `CalibrationEvaluator`;
- `StrategyCapabilityMatcher`;
- `MetacognitiveController`;
- `VerificationPlanner`;
- `IndependentVerifierRegistry`;
- `VerifierIndependenceAuditor`;
- `ErrorAndCounterexampleRegistry`;
- `SelfModelDiscrepancyDetector`;
- `ControlledAdaptationGate`;
- `MetacognitiveAuditReporter`;
- `SelfModelGovernanceAdapter`.

Это проектные роли и интерфейсы, не утверждение о существующих классах в runtime.

## 15. Метрики

- declaration-to-source consistency;
- source-to-build consistency;
- build-to-runtime consistency;
- capability lifecycle classification accuracy;
- competence estimate with confidence intervals;
- benchmark contamination detection precision/recall;
- out-of-distribution failure detection;
- Brier score;
- Expected Calibration Error;
- selective risk vs coverage;
- abstention precision and recall;
- false-positive/false-negative monitor rates;
- invariant violation detection latency;
- trace completeness;
- resource accounting error;
- monitor overhead;
- verifier independence assessment;
- discrepancy detection precision/recall;
- SelfModel reconstruction reproducibility;
- strategy success under resource constraints;
- recovery and safe-stop correctness.

Метрики следует оценивать отдельно. Один aggregate score может скрывать overconfidence, слабую диагностику ошибок, высокую цену мониторинга или недопустимое расширение competence scope.

## 16. Уровни зрелости

- **L1:** спецификация типов, lifecycle, процедур, инвариантов и экспериментов — текущий статус.
- **L2:** reference implementation для repository/build/runtime fixtures; синтетические traces; воспроизводимая модель компетенций.
- **L3:** проверка на реальных IThink components, независимые test oracles, calibration datasets и измерение overhead.
- **L4:** ограниченный production monitoring с permissions, resource budgets, human review и rollback.
- **L5:** воспроизводимая работа в нескольких доменах и окружениях, external replication, устойчивое calibration/assurance и документированные failure boundaries.

Зрелость не является оценкой сознания или общей интеллектуальной способности.

## 17. Интеграция с IThink

- **AL-130:** передаёт discrepancy diagnostics между ожиданием и наблюдаемым исполнением.
- **AL-131:** передаёт counterexamples и результаты фальсификации гипотез.
- **AL-134:** предоставляет formal contracts, invariants и proof-carrying verification.
- **AL-135:** формирует вопросы об обнаруженных пробелах и планирует исследования.
- **AL-136:** учитывает состояние системы как часть причинной модели при соответствующем scope.
- **AL-137:** связывает runtime events с временными и пространственными контекстами.
- **AL-138:** использует модель наблюдателя, provenance, uncertainty и perspective для интроспекции.
- **AL-139:** объединяет сведения о собственной структуре, исполнении, ресурсах и подтверждённых компетенциях в версионируемую SelfModel.

Общий цикл:
`Declared Architecture → Source/Build/Deployment → Runtime Observation → Execution Trace → Contract Monitoring → Self-Assessment → Independent Verification → Competence Update → SelfModel Version → Governance`.

## 18. Открытые вопросы

1. Какова минимальная достаточная детализация execution trace для полезной интроспекции при ограниченной памяти?
2. Как измерять качество self-assessment при редких и дорогих ground-truth outcomes?
3. Как отделить модель компетенции от изменяющегося распределения задач?
4. Как учитывать shared failure modes между solver и verifier?
5. Как мониторить distributed runtime при неполных/асинхронных событиях?
6. Как оценивать monitor overhead и выбирать адаптивную частоту sampling?
7. Как выявлять неизвестные неизвестности без ложных claims о полноте?
8. Как хранить traces с privacy-preserving redaction, не разрушая auditability?
9. Как обнаруживать деградацию capability при обновлении зависимостей?
10. Как переносить competence evidence между hardware platforms?
11. Как формально описывать capability composition и error propagation?
12. Как гарантировать, что adaptation не ухудшает уже подтверждённые свойства?
13. Как формировать calibration cohorts для алгоритмов с меняющимся поведением?
14. Как учитывать человеческую оценку без превращения её в единственный oracle?
15. Как сохранять достаточную самомодель на устройствах с ограниченной памятью и CPU?

## 19. Ограничения и честность утверждений

AL-139 имеет статус L1 specification. Ни один предлагаемый runtime component не объявляется реализованным этим документом. 36 экспериментов запланированы, но не выполнены. Не заявляются точность self-assessment, фактическая runtime introspection, универсальная компетенция, независимая верификация всей системы или достижение AGI.

Самомодель — вычислительная структура данных и набор процедур контроля. Интроспекция — доступ к явно доступным traces, manifests, telemetry and contracts. Метакогнитивная оценка — проверяемая оценка надёжности/прогресса, а не свидетельство субъективного переживания.

Самоизменение кода, политик и полномочий не следует из способности анализировать собственную архитектуру. Любая адаптация требует отдельного approval, reproducible tests, rollback and governance.

## 20. Источники

1. Steyvers, M. & Peters, M. A. K. (2025). *Metacognition and Uncertainty Communication in Humans and Large Language Models*. https://doi.org/10.1177/09637214251391158
2. Maier, M. (2026). *Self-Evaluation in AI-Assisted Cognition: An Explanatory Framework for Calibration and Miscalibration Effects*. https://doi.org/10.3390/jintelligence14070112
3. *How metacognitive architectures remember their own thoughts: a systematic scoping review* (2026). https://doi.org/10.1007/s10462-026-11669-5
4. Taleb, R., Hallé, S. & Khoury, R. (2023). *Uncertainty in runtime verification: A survey*. https://doi.org/10.1016/j.cosrev.2023.100594
5. Catta, D., Ferrando, A. & Malvone, V. (2026). *Runtime Verification with Rational Multi-Monitors*. https://doi.org/10.3233/FAIA250983
6. Manzer, K. et al. (2026). *Engineering Self-Adaptive and Autonomous Systems: A Critical Survey and an Adaptation–Assurance Framework*. https://www.scitepress.org/publishedPapers/2026/151130/pdf/index.html
7. *Predictive metacognition: a neuro-computational framework for self-monitoring in large language models* (2026). https://doi.org/10.1038/s41598-026-54840-2

Источники подтверждают отдельные исследовательские направления, а не всю архитектуру AL-139. Перенос результатов требует собственных тестов и независимой репликации.
