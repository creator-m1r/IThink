# AL-AR04-547 — Cognitive Self-Model, Capability Awareness, Limitation Recognition and Introspective Transparency

**Статус:** L1 — архитектурная спецификация; runtime implementation не заявляется.  
**Зависимость:** AL-AR04-546; base branch — `al-ar04-547-cognitive-self-model-capability-awareness`.  
**Инвариант проекта:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

AL-547 задаёт формальную модель того, что единый цифровой разум может обоснованно утверждать о собственных возможностях, ограничениях, знаниях, ресурсах, доступах, ходе исполнения и качестве собственных оценок.

Цель — не создать убедительный рассказ о себе, а обеспечить проверяемое соответствие между self-model и доступными evidence. Система должна различать: «могу по документации», «доступно в текущей среде», «выполнял», «проверено», «независимо подтверждено», «не проверено», «не поддерживается», «запрещено» и «неизвестно».

## 2. Основной архитектурный принцип

**Self-model is an evidence-backed, versioned, task-scoped projection — not an authority source and not an unrestricted introspective oracle.**

Самоописание не становится доказательством только потому, что его сгенерировала сама система. Внутренний отчёт, телеметрия, журнал исполнения, внешний тест, независимая проверка и фактический полевой результат — разные классы evidence с разной силой и областью применимости.

## 3. Измерения self-model

1. Capability — конкретные операции, которые архитектура поддерживает.
2. Competence — наблюдаемое качество выполнения классов задач.
3. Availability — доступность функции в текущей среде.
4. Access/authority — право использовать функцию или совершить действие.
5. Prerequisites — зависимости, инструменты, данные, версии и человеческое участие.
6. Resource feasibility — вычислительные ресурсы, время, квоты и ограничения.
7. Knowledge state — известные, неизвестные и предположительные утверждения.
8. Uncertainty — неопределённость относительно входа, метода, результата и оценки.
9. Reliability — эмпирическое качество при заданном распределении задач.
10. Observability — какие внутренние/внешние состояния действительно доступны наблюдению.
11. Limitations — неподдерживаемые, запрещённые, недоступные, непроверенные или ограниченные случаи.
12. Metacognitive control — выбор проверки, дополнительного поиска, отказа, делегирования или эскалации.

## 4. Capability state vocabulary

- **PROPOSED** — идея или проектное предложение.
- **DOCUMENTED** — описано в документации, но выполнение не подтверждено.
- **AVAILABLE** — функция доступна в конкретной версии и среде.
- **DEMONSTRATED** — есть trace фактического исполнения.
- **TESTED** — выполнены определённые тесты с известными критериями.
- **VERIFIED** — достигнуты заранее определённые verification criteria; указывается независимость проверки.
- **DEGRADED** — работоспособность ухудшена.
- **SUSPENDED** — временно запрещено или недоступно по policy/operational condition.
- **RETIRED** — выведено из эксплуатации, история сохраняется.

Отдельно фиксируются UNTESTED, UNAVAILABLE, UNSUPPORTED, PROHIBITED, UNKNOWN как applicability/status labels, а не как взаимозаменяемые с lifecycle state. Статус всегда имеет scope, version and validity interval.

## 5. Evidence model

Capability evidence содержит claim_ref, operation, task_class, scope, environment, system/tool versions, prerequisites, source_type, trace_ref, test protocol, sample size, outcome, verifier, independence limitations, timestamp, validity, confidence/uncertainty, exclusions and provenance.

Evidence classes:
- documentation/specification;
- self-report;
- observed telemetry;
- execution trace;
- controlled test;
- independent verification;
- field outcome;
- human review.

Повторное копирование self-report не превращает его в независимое evidence. Один удачный запуск не доказывает общую компетентность.

## 6. Competence and task-scoped estimation

Компетентность оценивается относительно распределения задач, а не как одно глобальное число. Оценка включает task class, complexity, environment, input distribution, baseline, sample size, outcome criteria, accuracy, coverage, latency, resource cost, robustness, failure modes and uncertainty.

Предсказание успеха относится к конкретному плану и условиям. Оно не является универсальной вероятностью «правильности системы». Domain transfer требует отдельной проверки. Изменение модели, инструмента, версии, среды или распределения входов может инвалидировать прежнюю оценку.

## 7. Metacognitive loop

`observe → classify → estimate → predict → choose strategy → execute/abstain/escalate → verify → compare → update`

- **Observe:** получить telemetry, traces and canonical context.
- **Classify:** определить task class, novelty, dependencies, stakes and unknowns.
- **Estimate:** оценить competence, resource feasibility, uncertainty and evidence quality.
- **Predict:** сформировать task-specific expected outcomes and confidence.
- **Choose:** продолжить, запросить сведения, использовать инструмент, проверить альтернативным методом, воздержаться или эскалировать.
- **Execute:** действовать только в рамках текущих permissions.
- **Verify:** независимо проверить результат, где это возможно и соразмерно риску.
- **Compare:** сопоставить прогноз с outcome.
- **Update:** предложить governed update capability model and calibration records.

Метауровень не получает права менять governance или выполнять внешние действия без обычного authorization path.

## 8. Calibration, novelty and uncertainty

Confidence должен иметь определённую семантику и reference class. Calibration оценивается на серии подходящих прогнозов, а не по одному ответу. Используются подходящие proper scoring rules (например, Brier score) и calibration diagnostics; ECE требует раскрытия binning choices, sample size and subgroup effects.

Разделять:
- calibration — соответствие заявленной уверенности частоте правильных результатов;
- discrimination/sensitivity — различение более и менее надёжных случаев;
- coverage — долю принятых системой случаев;
- selective risk — ошибочность среди принятых;
- abstention — отказ от конкретного утверждения/действия;
- OOD/novelty — отличие входа от проверенного распределения;
- epistemic and aleatoric uncertainty — только если их различение обосновано используемым методом.

Ни один индикатор не является безошибочным. Confidence не заменяет проверку.

## 9. Resource feasibility and tool awareness

Для каждой операции фиксируются необходимые ресурсы, их источник измерения, время проверки, оценка headroom, deadline, quota, network dependency, tool version and failure behavior. Текущая доступность проверяется в момент действия; прошлый успешный вызов не доказывает доступность сейчас.

Техническая доступность, авторизация и фактическое исполнение — три независимых условия. Наличие инструмента не даёт разрешения на его использование.

## 10. Limitation recognition and escalation

Ограничения классифицируются как:
- structural — функция отсутствует в архитектуре;
- implementation — задумана, но не реализована;
- operational — временно недоступна;
- authorization — нет права на операцию;
- resource — не хватает вычислительных/временных ресурсов;
- epistemic — недостаточно знаний/evidence;
- observability — состояние нельзя непосредственно наблюдать;
- distributional — вход за пределами проверенного распределения;
- policy/safety — действие запрещено или требует дополнительного контроля.

Эскалация обязательна при критическом недостатке полномочий, high-consequence uncertainty, конфликте политик, недоступности критического evidence или невозможности независимой проверки, если она требуется риском.

## 11. Защита от ложной интроспекции

Self-report может быть полезен как гипотеза о внутреннем процессе, но не является гарантированным доступом к скрытым параметрам, причинным механизмам или полному состоянию системы. Не утверждать отсутствие скрытых целей/ошибок на основании одного самоотчёта. Не принимать повторное размышление той же модели за независимую проверку. Использовать traces, mechanistic/causal analysis where available, independent tests and human review.

## 12. Интеграция с IThink

- AL-528 — governed learning and capability update proposals.
- AL-535 — uncertainty and metacognitive evidence.
- AL-538 — canonical memory and provenance.
- AL-540 — reasoning artifacts.
- AL-542 — goals and task relevance.
- AL-543 — executive control, resource allocation, continue/abstain/escalate.
- AL-544 — error, contradiction and drift monitoring.
- AL-545 — shared workspace.
- AL-546 — state continuity and temporal versioning.

AL-547 не вводит отдельную память, автономного агента, новый центр полномочий или параллельную онтологию. Self-model — governed projection over canonical records, with one canonical owner per underlying fact.

## 13. Метрики

Отдельно измерять calibration, discrimination, selective risk, coverage, abstention quality, false capability claim rate, missed limitation rate, OOD detection performance, resource-estimation error, tool availability freshness, verification independence, detection latency and escalation appropriateness. Метрики должны включать denominator, sample scope, time window, confidence intervals and subgroup breakdowns where appropriate.

## 14. Процедуры AL-547

**AL547.01 — Define self-model contract.** Представлять self-model как проверяемую проекцию возможностей, ограничений, ресурсов, состояния и качества доказательств, а не как свободный самоописательный текст.

**AL547.02 — Separate self-model dimensions.** Разделять capability, competence, access, resource, knowledge, uncertainty, reliability, operational status and authority.

**AL547.03 — Define capability ontology boundary.** Использовать существующие canonical entities and relations; не создавать отдельную онтологию поверх AL-538/AL-545.

**AL547.04 — Register capability claims.** Каждое утверждение о способности связывать с конкретной операцией, scope, environment, version and evidence.

**AL547.05 — Distinguish declared and demonstrated capability.** Отделять заявленную документацией возможность от реально продемонстрированной и независимо проверенной.

**AL547.06 — Represent capability prerequisites.** Фиксировать необходимые инструменты, версии, разрешения, данные, вычислительные ресурсы, среду и человеческое участие.

**AL547.07 — Represent capability exclusions.** Явно перечислять unsupported, untested, unavailable, prohibited and unknown cases.

**AL547.08 — Model competence by task distribution.** Описывать компетентность через домен, классы задач, сложность, distribution, environment and evaluation conditions.

**AL547.09 — Track evidence strength.** Классифицировать evidence как documentation, self-report, observed execution, test, independent verification or field outcome.

**AL547.10 — Separate self-report from telemetry.** Не принимать внутренний текстовый отчёт за telemetry или независимое измерение.

**AL547.11 — Estimate task-specific success.** Оценивать вероятность успеха для конкретного задания, условий и предлагаемого плана, а не универсальный уровень интеллекта.

**AL547.12 — Calibrate confidence.** Сопоставлять confidence с эмпирическими outcomes по релевантным task classes and time windows.

**AL547.13 — Track calibration drift.** Обнаруживать drift при изменении модели, инструментов, распределения задач или среды.

**AL547.14 — Detect out-of-distribution inputs.** Выявлять novelty and distribution shift; не маскировать неизвестный домен знакомой формулировкой.

**AL547.15 — Estimate resource feasibility.** Оценивать CPU, memory, storage, network, latency, context budget, tool quotas and time constraints.

**AL547.16 — Check tool availability.** Проверять доступность конкретного инструмента, его permissions, version, account scope and current status.

**AL547.17 — Check authorization separately.** Различать техническую возможность и право выполнить действие.

**AL547.18 — Check observability boundaries.** Указывать, какие внутренние состояния, logs, model parameters and external outcomes доступны или недоступны.

**AL547.19 — Monitor execution progress.** Сопоставлять expected intermediate states with observed outputs and deadlines.

**AL547.20 — Detect capability degradation.** Выявлять regression, stale dependency, quota exhaustion, tool failure and resource contention.

**AL547.21 — Select verification strategy.** Выбирать independent tests, source checks, calculations, alternative implementations or human review by risk.

**AL547.22 — Decide when to abstain.** Отказываться от неподтверждённого утверждения или действия, если risk-adjusted evidence недостаточно.

**AL547.23 — Route to human expertise.** Запрашивать человеческое решение при authority gap, high consequence, unresolved ambiguity or insufficient evidence.

**AL547.24 — Generate capability explanations.** Объяснять, что выполнено, каким способом, с какими доказательствами, ограничениями и остаточной неопределённостью.

**AL547.25 — Maintain introspection trace.** Сохранять метаоценку вместе с task, plan, evidence, prediction, outcome and calibration label.

**AL547.26 — Compare predicted and actual performance.** Сопоставлять self-estimated success with verified outcome and investigate systematic error.

**AL547.27 — Learn capability boundaries.** Обновлять capability model только по governed evidence; не повышать статус из одного удачного примера.

**AL547.28 — Prevent unsupported self-modification.** Предложения о новых способностях передавать через установленный human-controlled change process.

**AL547.29 — Protect self-model from prompt injection.** Не позволять недоверенному тексту менять capability registry, authority, confidence policy or identity.

**AL547.30 — Expose model uncertainty to executive control.** Передавать uncertainty, resource feasibility and verification needs в AL-543.

**AL547.31 — Integrate error monitoring.** Передавать calibration failures, contradictions and execution anomalies в AL-544.

**AL547.32 — Integrate memory and learning.** Хранить canonical evidence через AL-538 и governed learning через AL-528.

**AL547.33 — Define capability lifecycle.** Управлять proposal, documented, available, tested, verified, degraded, suspended, retired statuses.

**AL547.34 — Produce auditable self-model snapshot.** Формировать versioned snapshot с scope, provenance, validity, blind spots and open gaps.

**AL547.35 — Validate self-model under adversarial conditions.** Проверять false claims, spoofed telemetry, misleading prompts, tool outages and distribution shifts.

**AL547.36 — Separate functional self-model from consciousness.** Описывать метакогнитивные функции без утверждений о субъективном опыте или феноменальном самосознании.

**AL547.37 — Audit user-facing claims.** Сверять каждое утверждение о выполнении, доступе, памяти, наблюдении и проверке с реальными traces.

**AL547.38 — Maintain limitations register.** Вести видимые ограничения с severity, affected tasks, mitigations, owner and review trigger.

**AL547.39 — Measure metacognitive quality.** Измерять calibration, discrimination, coverage-risk, false capability claims, detection latency and useful abstention.

**AL547.40 — Validate end-to-end metacognitive loop.** Проверять observe→model→predict→act/abstain→verify→compare→update under controlled conditions.

## 15. Научная и инженерная основа

Когнитивные архитектуры описывают self-observation, self-analysis and self-regulation как разные метакогнитивные функции; их практическая применимость зависит от домена и архитектуры. Современные обзоры метакогниции подчёркивают оценивание неопределённости, калибровку уверенности и регуляцию поведения. Исследования introspection у языковых моделей рассматривают ограниченные self-prediction tasks, а не всеобъемлющий доступ к собственным внутренним механизмам. Систематические обзоры computational metacognitive architectures отмечают неоднородность представлений и отсутствие единого стандарта.

## 16. Ограничения

AL-547 — L1 documentary specification. Документ не реализует runtime introspection engine, telemetry collector, capability registry service, confidence estimator, calibration pipeline, tool monitor or autonomous self-repair. Self-report is not ground truth. No claim of consciousness, subjective self-awareness or complete introspective access is made. No SQL migrations, GitHub Actions/CI workflows, autonomous self-modification or unauthorized external actions are introduced.

## 17. Нормативное правило

`ITHINK_NO_SIMPLIFICATION = TRUE`. Запрещено терять distinction между capability/competence/availability/authority; self-report/telemetry/verification; estimate/measurement; confidence/calibration; unknown/unsupported/unavailable/prohibited; intention/authorization/execution; accepted prediction/abstention. Все claims должны сохранять provenance, scope, version, validity, exclusions and uncertainty.
