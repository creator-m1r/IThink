# AL-AR04-318 — Causal Decision Evaluation, Intervention Planning and Counterfactual Policy Analysis

**Статус:** L1 — архитектурная спецификация и проектные тестовые сценарии.  
**Версия:** 1.0  
**Область:** причинные вопросы, estimands, causal graphs, structural causal models, potential outcomes, идентификация, оценка вмешательств, контрфактические ветви, policy evaluation, transportability, feedback и governance.

## 1. Назначение

AL318 определяет воспроизводимый процесс оценки причинных последствий решений и вмешательств. Его задача — не просто предсказать outcome, а формализовать вопрос о том, как outcome изменился бы при заданном вмешательстве относительно чётко определённого comparator, для указанной популяции/системы и горизонта времени.

AL318 не утверждает, что всякое воздействие идентифицируемо по наблюдательным данным. Модуль обязан уметь вернуть NOT_IDENTIFIABLE, NOT_EVALUABLE, PARTIALLY_IDENTIFIED или MODEL_DEPENDENT. Отсутствие идентификации — содержательный результат, а не повод незаметно заменить причинный анализ корреляционным прогнозом.

## 2. Формальная модель причинного вопроса

Базовый объект:

`CQ=(P,U,A,a_0,a_1,Y,T,mathcal{M},mathcal{I},mathcal{E})`

где P — target population/system; U — единица анализа; A — вмешательство или стратегия; a0/a1 — comparator/intervention; Y — outcome; T — временной горизонт; M — causal model family; I — идентификационные предпосылки; E — evidence and provenance.

Пример среднего причинного эффекта:

[
ATE=E[Y(1)-Y(0)]
]

Формула определена только при заданных treatment versions, target population, outcome, horizon и semantics potential outcomes. Для динамических режимов, распределённых эффектов, time-to-event, interference и policy interventions требуются соответствующие estimands; ATE не является универсальным ответом на любой причинный вопрос.

## 3. Наблюдение, условие и вмешательство

Следует различать:

- (P(Ymid X=x)) — распределение outcome среди наблюдений с X=x;
- (P(Ymid do(X=x))) — распределение при структурном вмешательстве, задающем X=x;
- (Y(a)) — potential outcome при назначенной стратегии a;
- (Y_{u}(a)) — потенциальный исход конкретной единицы u при соответствующей модели;
- (Y(a')-Y(a)) — контрфактический контраст при двух стратегиях, который не обязательно наблюдаем для одной и той же единицы.

Переход от наблюдаемой ассоциации к причинному эффекту требует identification assumptions. Рандомизация, backdoor/frontdoor criteria, instrumental variables, g-formula, weighting, matching и другие методы имеют различные предпосылки. Их нельзя подменять одной универсальной процедурой.

## 4. Causal DAG и structural causal model

Каждый узел DAG имеет определение, временной смысл, единицу измерения, наблюдаемость, population scope и provenance. Каждое ребро имеет причинную интерпретацию, временное обоснование, источник гипотезы и confidence/uncertainty description. Граф — формализация допущений, а не автоматически обнаруженная истинная структура.

Structural causal model хранит эндогенные переменные, структурные уравнения, экзогенные переменные, распределения disturbances, background conditions и допустимые вмешательства. Неопределённые рёбра и конкурирующие графы сохраняются параллельно.

## 5. Идентификация и оценивание

Перед расчётом система должна установить, идентифицируется ли выбранный estimand из доступного распределения наблюдений при заявленных предпосылках. Если нет — вернуть статус NOT_IDENTIFIABLE или PARTIALLY_IDENTIFIED, показать недостающие данные/предпосылки и не выдавать estimator output за causal effect.

Диагностика включает confounding, collider bias, selection bias, positivity/overlap, exchangeability, consistency, treatment versions, missingness, censoring, measurement error, immortal time, time-zero alignment и unmeasured confounding sensitivity.

Target trial emulation требует заранее описать eligibility, treatment strategies, assignment, time zero, follow-up, outcome, causal contrast и analysis plan. Одного статистического корректирования после сбора данных недостаточно, если дизайн изначально не соответствует целевому причинному вопросу.

## 6. Временные и динамические вмешательства

Для time-varying treatments необходимо моделировать порядок лечения, промежуточные состояния, confounders, затронутые предыдущим treatment, adherence и censoring. Наивная регрессия может корректировать переменные, являющиеся следствием предыдущего вмешательства, и тем самым смещать оценку. В зависимости от структуры рассматриваются g-formula, inverse probability weighting, marginal structural models и другие g-methods с явными предпосылками.

Dynamic treatment regime описывает условную стратегию действий на последовательности наблюдаемых состояний. Он не эквивалентен одному статическому назначению.

## 7. Механизмы, посредники и взаимодействия

AL318 различает confounding, mediation, moderation/effect modification, statistical interaction, mechanistic interaction и interference. Эти понятия не взаимозаменяемы.

Для mediation должны быть определены mediator, temporal ordering, direct/indirect estimands, mediator-outcome confounding, treatment-induced confounders и cross-world assumptions. Для network/cluster systems задаются units, exposure mapping, interference structure и spillover estimands. Если предпосылка no-interference неправдоподобна, независимое рассмотрение единиц не допускается без специальной модели.

## 8. Контрфактические миры

Контрфактическая ветвь создаётся из неизменяемого parent snapshot. В ней изменяется только явно объявленное intervention variable/strategy; остальные переменные обновляются согласно выбранной causal model. Любое дополнительное ручное изменение должно быть зарегистрировано как отдельное вмешательство.

Контрфактическая ветвь не меняет observed world и не становится фактическим эпизодом. Сравнение требует одинакового outcome definition, target population/unit, horizon, estimand и compatible model assumptions. Для individual counterfactual выводы могут быть существенно слабее, чем population-level causal effects.

## 9. Неожиданные, побочные и системные последствия

Оценка не ограничивается primary outcome. Проверяются secondary outcomes, delayed effects, cumulative exposure, carryover, substitution, displacement, rebound, bottleneck, feedback, spillovers, competing risks и изменение поведения субъектов вследствие самой политики.

Policy intervention может изменить будущие данные, доступность treatment, incentives, compliance и распределение наблюдений. Это policy-induced distribution shift; пост-интервенционный прогноз нельзя считать валидным, если механизм обратной связи не учтён.

## 10. Чувствительность, репликация и переносимость

Наблюдательные причинные выводы зависят от предпосылок, которые не всегда проверяемы по тем же данным. Поэтому нужны sensitivity parameters, bias functions, robustness values/bounds и альтернативные causal graphs. Negative controls и placebo tests требуют содержательной причинной аргументации.

Replication оценивается по независимости источников, cohorts, instruments, measurement processes, analytic choices и causal assumptions. Несколько публикаций на одном наборе данных не становятся независимыми репликациями.

Transportability требует указать source/target population, effect modifiers, selection mechanisms, invariant causal mechanisms и target support. Внутренняя валидность исследования сама по себе не доказывает переносимость в другой завод, регион, организацию, устройство или физическую среду.

## 11. Процедуры AL318.01–AL318.50

### AL318.01 — Register causal decision question

**Назначение:** Define target population/system, unit, treatment or intervention, comparator, outcome, time zero, follow-up, causal contrast, decision context and intended use before examining effect estimates.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Define target population/system, unit, treatment or intervention, comparator, outcome, time zero, follow-up, causal contrast, decision context and intended use before examining effect estimates.

### AL318.02 — Define causal estimand

**Назначение:** Specify the exact quantity of interest: ATE, ATT, ATC, CATE, risk difference, risk ratio, controlled/direct/indirect effect, policy value, dynamic regime value or another formally defined estimand.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Specify the exact quantity of interest: ATE, ATT, ATC, CATE, risk difference, risk ratio, controlled/direct/indirect effect, policy value, dynamic regime value or another formally defined estimand.

### AL318.03 — Define intervention semantics

**Назначение:** Describe intervention as a manipulable operation with target variable, version, intensity, timing, duration, delivery conditions, compliance and feasible alternatives; distinguish assignment from receipt.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Describe intervention as a manipulable operation with target variable, version, intensity, timing, duration, delivery conditions, compliance and feasible alternatives; distinguish assignment from receipt.

### AL318.04 — Construct causal graph

**Назначение:** Build a directed acyclic graph or an explicitly justified alternative causal structure with node definitions, temporal order, edge rationale, provenance and competing graph variants.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Build a directed acyclic graph or an explicitly justified alternative causal structure with node definitions, temporal order, edge rationale, provenance and competing graph variants.

### AL318.05 — Register structural causal model

**Назначение:** Represent endogenous variables, exogenous disturbances, structural assignments, functional forms, background conditions and model scope; preserve model version and assumptions.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Represent endogenous variables, exogenous disturbances, structural assignments, functional forms, background conditions and model scope; preserve model version and assumptions.

### AL318.06 — Register potential outcomes

**Назначение:** Define potential outcomes for each relevant intervention regime, consistency conditions, treatment versions and target population; prevent cross-world assumptions from being implicit.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Define potential outcomes for each relevant intervention regime, consistency conditions, treatment versions and target population; prevent cross-world assumptions from being implicit.

### AL318.07 — Separate observation and intervention

**Назначение:** Distinguish observational conditioning P(Y|X=x) from intervention distribution P(Y|do(X=x)); prohibit substituting one for another without identification justification.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Distinguish observational conditioning P(Y|X=x) from intervention distribution P(Y|do(X=x)); prohibit substituting one for another without identification justification.

### AL318.08 — Identify confounders

**Назначение:** Classify pre-intervention common causes, proxies, mediators, colliders, instruments and selection variables; justify adjustment set from causal structure rather than predictive association alone.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Classify pre-intervention common causes, proxies, mediators, colliders, instruments and selection variables; justify adjustment set from causal structure rather than predictive association alone.

### AL318.09 — Detect collider and selection bias

**Назначение:** Inspect conditioning, inclusion, attrition and missingness mechanisms for collider paths and selection-induced associations; preserve alternate causal graphs where selection mechanism is uncertain.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Inspect conditioning, inclusion, attrition and missingness mechanisms for collider paths and selection-induced associations; preserve alternate causal graphs where selection mechanism is uncertain.

### AL318.10 — Assess identifiability

**Назначение:** Determine whether the estimand is identified from observed data under the declared graph, assumptions and available measurements; return NOT_IDENTIFIABLE when not.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Determine whether the estimand is identified from observed data under the declared graph, assumptions and available measurements; return NOT_IDENTIFIABLE when not.

### AL318.11 — Select adjustment strategy

**Назначение:** Choose backdoor adjustment, frontdoor identification, instrumental-variable strategy, g-formula, weighting, matching or another estimator only when its identification conditions are stated.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Choose backdoor adjustment, frontdoor identification, instrumental-variable strategy, g-formula, weighting, matching or another estimator only when its identification conditions are stated.

### AL318.12 — Design target trial emulation

**Назначение:** Specify eligibility, treatment strategies, assignment, time zero, follow-up, outcome, causal contrast and analysis plan; map each protocol element to available observational data and deviations.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Specify eligibility, treatment strategies, assignment, time zero, follow-up, outcome, causal contrast and analysis plan; map each protocol element to available observational data and deviations.

### AL318.13 — Control time-zero and immortal-time bias

**Назначение:** Align eligibility, treatment assignment and follow-up start; detect immortal-time, prevalent-user, immortal person-time and time-window misalignment.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Align eligibility, treatment assignment and follow-up start; detect immortal-time, prevalent-user, immortal person-time and time-window misalignment.

### AL318.14 — Model time-varying treatment

**Назначение:** Represent longitudinal treatment, time-varying confounders affected by prior treatment, adherence, censoring and dynamic treatment regimes; select g-methods where required.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Represent longitudinal treatment, time-varying confounders affected by prior treatment, adherence, censoring and dynamic treatment regimes; select g-methods where required.

### AL318.15 — Estimate causal effect

**Назначение:** Run estimator with explicit target estimand, identification assumptions, model specification, sample, weights, uncertainty method and reproducible analysis record.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Run estimator with explicit target estimand, identification assumptions, model specification, sample, weights, uncertainty method and reproducible analysis record.

### AL318.16 — Check positivity and overlap

**Назначение:** Evaluate support for each treatment strategy across covariate strata; detect structural and practical positivity violations; avoid unsupported extrapolation.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Evaluate support for each treatment strategy across covariate strata; detect structural and practical positivity violations; avoid unsupported extrapolation.

### AL318.17 — Assess consistency and treatment versions

**Назначение:** Check whether observed treatment versions correspond to the defined intervention and whether potential-outcome consistency is plausible in target scope.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Check whether observed treatment versions correspond to the defined intervention and whether potential-outcome consistency is plausible in target scope.

### AL318.18 — Assess exchangeability

**Назначение:** State conditional or randomization-based exchangeability assumptions; distinguish design-supported exchangeability from untestable residual-confounding assumptions.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** State conditional or randomization-based exchangeability assumptions; distinguish design-supported exchangeability from untestable residual-confounding assumptions.

### AL318.19 — Evaluate instrumental variables

**Назначение:** Check relevance, independence, exclusion restriction, monotonicity where invoked, treatment effect estimand and sensitivity to violations; do not treat association with outcome as proof of instrument validity.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Check relevance, independence, exclusion restriction, monotonicity where invoked, treatment effect estimand and sensitivity to violations; do not treat association with outcome as proof of instrument validity.

### AL318.20 — Estimate heterogeneous effects

**Назначение:** Define effect modifiers before subgroup analysis where possible; distinguish CATE estimation from post-hoc subgroup discovery and control multiplicity.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Define effect modifiers before subgroup analysis where possible; distinguish CATE estimation from post-hoc subgroup discovery and control multiplicity.

### AL318.21 — Analyze mediation

**Назначение:** Define mediator, temporal ordering, direct and indirect effects, mediator-outcome confounding, treatment-induced confounding and cross-world assumptions; use interventional effects when appropriate.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Define mediator, temporal ordering, direct and indirect effects, mediator-outcome confounding, treatment-induced confounding and cross-world assumptions; use interventional effects when appropriate.

### AL318.22 — Analyze interaction

**Назначение:** Specify additive or multiplicative scale, effect modification target and interaction estimand; distinguish statistical interaction from mechanistic interaction.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Specify additive or multiplicative scale, effect modification target and interaction estimand; distinguish statistical interaction from mechanistic interaction.

### AL318.23 — Model spillovers and interference

**Назначение:** Define units, exposure mapping, network/cluster interference assumptions, direct/indirect/total effects and partial-interference structure; detect contamination across units.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Define units, exposure mapping, network/cluster interference assumptions, direct/indirect/total effects and partial-interference structure; detect contamination across units.

### AL318.24 — Evaluate policy intervention

**Назначение:** Compare implementable policies or dynamic regimes rather than abstract variable assignments; account for eligibility, reach, uptake, adherence, resource limits and implementation fidelity.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Compare implementable policies or dynamic regimes rather than abstract variable assignments; account for eligibility, reach, uptake, adherence, resource limits and implementation fidelity.

### AL318.25 — Construct counterfactual query

**Назначение:** Define factual evidence, target unit/population, observed context, hypothetical intervention, outcome horizon and counterfactual semantics; distinguish individual counterfactual from population effect.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Define factual evidence, target unit/population, observed context, hypothetical intervention, outcome horizon and counterfactual semantics; distinguish individual counterfactual from population effect.

### AL318.26 — Generate counterfactual worlds

**Назначение:** Clone a common parent state into immutable branches, alter only the declared intervention and propagate through the selected causal model; record all changed and held-fixed variables.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Clone a common parent state into immutable branches, alter only the declared intervention and propagate through the selected causal model; record all changed and held-fixed variables.

### AL318.27 — Compare factual and counterfactual outcomes

**Назначение:** Compute contrast under a common estimand, horizon, unit and outcome scale; preserve uncertainty and model dependence; never claim an unobserved counterfactual was directly observed.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Compute contrast under a common estimand, horizon, unit and outcome scale; preserve uncertainty and model dependence; never claim an unobserved counterfactual was directly observed.

### AL318.28 — Evaluate mediation pathways

**Назначение:** Trace direct, mediated and alternative pathways; quantify path-specific effects only when their identification conditions hold and avoid causal interpretation of descriptive path decomposition.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Trace direct, mediated and alternative pathways; quantify path-specific effects only when their identification conditions hold and avoid causal interpretation of descriptive path decomposition.

### AL318.29 — Analyze unintended consequences

**Назначение:** Search for downstream effects, feedback, displacement, rebound, substitution, bottlenecks and adverse outcomes across system boundaries and affected populations.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Search for downstream effects, feedback, displacement, rebound, substitution, bottlenecks and adverse outcomes across system boundaries and affected populations.

### AL318.30 — Model delayed and cumulative effects

**Назначение:** Represent lag structures, carryover, latency, cumulative exposure, adaptation, decay and competing event timing; avoid collapsing time-dependent effects into one static coefficient.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Represent lag structures, carryover, latency, cumulative exposure, adaptation, decay and competing event timing; avoid collapsing time-dependent effects into one static coefficient.

### AL318.31 — Perform sensitivity analysis for unmeasured confounding

**Назначение:** Vary sensitivity parameters or bias functions, calculate robustness values/bounds where applicable and state how strong hidden confounding would need to be to alter conclusions.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Vary sensitivity parameters or bias functions, calculate robustness values/bounds where applicable and state how strong hidden confounding would need to be to alter conclusions.

### AL318.32 — Evaluate measurement error and misclassification

**Назначение:** Model treatment, confounder and outcome measurement processes; distinguish random and differential error; assess whether measurement error changes identification or estimator validity.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Model treatment, confounder and outcome measurement processes; distinguish random and differential error; assess whether measurement error changes identification or estimator validity.

### AL318.33 — Handle missing data and censoring

**Назначение:** Describe missingness and censoring mechanisms, estimand implications, positivity and sensitivity; do not assume missing-at-random without justification.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Describe missingness and censoring mechanisms, estimand implications, positivity and sensitivity; do not assume missing-at-random without justification.

### AL318.34 — Control model selection and researcher degrees of freedom

**Назначение:** Pre-register or version hypotheses, DAGs, estimands, subgroup definitions, adjustment sets and analysis branches; expose exploratory versus confirmatory outputs.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Pre-register or version hypotheses, DAGs, estimands, subgroup definitions, adjustment sets and analysis branches; expose exploratory versus confirmatory outputs.

### AL318.35 — Check negative controls and falsification tests

**Назначение:** Select negative-control exposures/outcomes and placebo windows with explicit causal rationale; interpret failed controls as diagnostics, not automatic proof of bias-free inference.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Select negative-control exposures/outcomes and placebo windows with explicit causal rationale; interpret failed controls as diagnostics, not automatic proof of bias-free inference.

### AL318.36 — Evaluate replication and triangulation

**Назначение:** Compare independent designs, datasets, measurement systems and identification strategies; account for shared confounding, shared source data and common model assumptions.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Compare independent designs, datasets, measurement systems and identification strategies; account for shared confounding, shared source data and common model assumptions.

### AL318.37 — Assess transportability

**Назначение:** Define source and target populations, effect modifiers, selection mechanisms, invariant causal mechanisms and transport assumptions; report unsupported target regions.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Define source and target populations, effect modifiers, selection mechanisms, invariant causal mechanisms and transport assumptions; report unsupported target regions.

### AL318.38 — Assess external and construct validity

**Назначение:** Verify that variables, intervention versions, outcome measures, institutional conditions and system boundaries represent the target construct and deployment context.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Verify that variables, intervention versions, outcome measures, institutional conditions and system boundaries represent the target construct and deployment context.

### AL318.39 — Compare causal model families

**Назначение:** Run competing DAG/SCM/potential-outcome specifications; report which conclusions are invariant and which depend on a particular model or untestable assumption.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Run competing DAG/SCM/potential-outcome specifications; report which conclusions are invariant and which depend on a particular model or untestable assumption.

### AL318.40 — Plan safe intervention evaluation

**Назначение:** Specify staged rollout, sandbox, simulation, shadow evaluation, pilot, monitoring, stop conditions, rollback and independent safety review; distinguish research protocol from execution permission.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Specify staged rollout, sandbox, simulation, shadow evaluation, pilot, monitoring, stop conditions, rollback and independent safety review; distinguish research protocol from execution permission.

### AL318.41 — Monitor intervention fidelity

**Назначение:** Measure assigned intervention, delivered intervention, uptake, adherence, timing, dose/intensity, deviations and contamination separately.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Measure assigned intervention, delivered intervention, uptake, adherence, timing, dose/intensity, deviations and contamination separately.

### AL318.42 — Monitor post-intervention causal signals

**Назначение:** Compare pre-specified outcomes and comparison groups over the declared horizon; monitor delayed, adverse and spillover outcomes without treating temporal sequence alone as causality.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Compare pre-specified outcomes and comparison groups over the declared horizon; monitor delayed, adverse and spillover outcomes without treating temporal sequence alone as causality.

### AL318.43 — Detect feedback and policy adaptation

**Назначение:** Model how intervention changes future observations, incentives, behavior, system state and subsequent treatment assignment; identify policy-induced distribution shift.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Model how intervention changes future observations, incentives, behavior, system state and subsequent treatment assignment; identify policy-induced distribution shift.

### AL318.44 — Evaluate intervention stopping rules

**Назначение:** Define harm, futility, benefit, data quality and operational stop criteria with authorized owners; stop/continue decisions must respect safety governance.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Define harm, futility, benefit, data quality and operational stop criteria with authorized owners; stop/continue decisions must respect safety governance.

### AL318.45 — Create causal evidence dossier

**Назначение:** Store question, estimand, graph, model, assumptions, data lineage, estimator, diagnostics, sensitivity, counterfactual branches, limitations and reviewer decisions.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Store question, estimand, graph, model, assumptions, data lineage, estimator, diagnostics, sensitivity, counterfactual branches, limitations and reviewer decisions.

### AL318.46 — Generate causal explanation

**Назначение:** Explain the proposed mechanism, alternative mechanisms, evidence strength, identification assumptions, effect scale, target scope and unresolved uncertainty in human-readable form.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Explain the proposed mechanism, alternative mechanisms, evidence strength, identification assumptions, effect scale, target scope and unresolved uncertainty in human-readable form.

### AL318.47 — Link causal findings to decision analysis

**Назначение:** Pass scoped effect estimates, uncertainty, consequences and intervention feasibility to AL317 without converting estimates into preferences or risk appetite.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Pass scoped effect estimates, uncertainty, consequences and intervention feasibility to AL317 without converting estimates into preferences or risk appetite.

### AL318.48 — Link causal findings to planning and optimization

**Назначение:** Provide validated causal constraints and outcome models to AL308/AL316; preserve causal model version and prevent optimization from extrapolating beyond identified support.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Provide validated causal constraints and outcome models to AL308/AL316; preserve causal model version and prevent optimization from extrapolating beyond identified support.

### AL318.49 — Govern intervention authorization and learning

**Назначение:** Require separate authorization, safety review, monitoring and rollback for real-world actions; update causal models only through versioned evidence review and independent validation.  
**Вход:** versioned causal question, evidence snapshot, causal graph/model candidates, target population/system, intervention definitions and authorized research scope.  
**Алгоритм:** (1) validate target, unit, intervention, comparator, outcome and horizon; (2) define estimand and counterfactual semantics; (3) construct causal graph/model alternatives with provenance; (4) identify confounders, mediators, colliders, selection and time-dependent structure; (5) assess identification assumptions and support; (6) select design and estimator only after identification review; (7) run diagnostics, sensitivity and model comparison; (8) construct isolated counterfactual branches or policy evaluation; (9) report scope, uncertainty, limitations and non-identifiability; (10) persist a reproducible causal dossier.  
**Результат:** typed causal estimate, identification status, counterfactual comparison, intervention protocol or explicit abstention, all linked to immutable evidence and model versions.  
**Ошибки:** UNDEFINED_ESTIMAND, INVALID_INTERVENTION, DAG_CONFLICT, NON_IDENTIFIABLE, POSITIVITY_FAILURE, TIME_ZERO_MISMATCH, UNMEASURED_CONFOUNDING_RISK, MODEL_DEPENDENT, OUT_OF_SUPPORT, SAFETY_REVIEW_REQUIRED.  
**Критерий завершения:** causal claim is scoped to the target, estimand, model and assumptions; otherwise the module returns an explicit limited/unknown status.

**Специфические условия:** Require separate authorization, safety review, monitoring and rollback for real-world actions; update causal models only through versioned evidence review and independent validation.

### AL318.50 — Evaluate causal policy under capacity and resource constraints

**Назначение:** определить, сохраняется ли причинная эффективность и безопасность вмешательства при ограниченных ресурсах, очередях, пропускной способности, доступности персонала, оборудования и инфраструктуры.  
**Вход:** policy regime, causal model, capacity constraints, resource availability, target population, implementation fidelity assumptions and operational risk limits.  
**Алгоритм:** (1) отделить causal effect of treatment assignment от effect of delivered policy under real capacity; (2) описать bottlenecks, queueing, rationing, eligibility and spillovers; (3) определить, как ограничение ресурса меняет treatment allocation and adherence; (4) построить сценарии resource availability и policy response; (5) оценить direct, indirect and distributional effects; (6) проверить, не меняет ли resource allocation саму причинную структуру и target population; (7) сравнить policy regimes при одинаковых estimands и горизонтах; (8) сохранить capacity assumptions, unsupported regimes and sensitivity results.  
**Результат:** resource-aware causal policy evaluation with explicit capacity, distributional and implementation assumptions.  
**Ошибки:** CAPACITY_MODEL_MISSING, RESOURCE_INTERFERENCE, POLICY_SUPPORT_FAILURE, QUEUEING_EFFECT_UNMODELED, ALLOCATION_BIAS, IMPLEMENTATION_SCOPE_MISMATCH.  
**Критерий завершения:** вывод ограничен проверенными capacity regimes; extrapolation за пределы поддерживаемых режимов запрещена без явной маркировки.  

## 12. Архитектурные инварианты INV318-01–INV318-56

- **INV318-01:** Every causal question specifies target population or system, intervention, comparator, outcome and time horizon.
- **INV318-02:** Every causal effect claim names its estimand and scale.
- **INV318-03:** Intervention semantics distinguish assignment, delivery, uptake and adherence.
- **INV318-04:** Observational conditioning is not silently interpreted as intervention.
- **INV318-05:** Causal graphs record assumptions, temporal ordering and provenance.
- **INV318-06:** Competing causal graphs remain available when structure is uncertain.
- **INV318-07:** Structural equations and exogenous variables are versioned and scoped.
- **INV318-08:** Potential outcomes specify treatment versions and consistency conditions.
- **INV318-09:** Counterfactual claims identify the model and assumptions used to construct them.
- **INV318-10:** Confounder adjustment is derived from causal structure, not predictive feature importance.
- **INV318-11:** Colliders are not adjusted for merely because they predict outcome.
- **INV318-12:** Selection and missingness mechanisms are represented explicitly.
- **INV318-13:** Non-identifiability is a valid result and cannot be hidden by estimator output.
- **INV318-14:** Estimator choice follows the estimand and identification strategy.
- **INV318-15:** Target trial emulation specifies all protocol elements before outcome analysis.
- **INV318-16:** Time zero is aligned across eligibility, assignment and follow-up.
- **INV318-17:** Time-varying confounding affected by prior treatment is not handled by naive static adjustment.
- **INV318-18:** Positivity violations are reported and unsupported extrapolation is prohibited.
- **INV318-19:** Exchangeability assumptions are explicit and their untestable nature disclosed.
- **INV318-20:** Instrument validity requires all invoked assumptions, not relevance alone.
- **INV318-21:** Subgroup effects distinguish pre-specified modifiers from exploratory discovery.
- **INV318-22:** Mediation claims state mediator timing and identification assumptions.
- **INV318-23:** Statistical interaction is not equated with mechanistic interaction.
- **INV318-24:** Interference and spillover assumptions are explicit.
- **INV318-25:** Policy value concerns implementable regimes, not only abstract interventions.
- **INV318-26:** Counterfactual branches share an immutable parent snapshot.
- **INV318-27:** Only declared intervention variables are directly changed in a counterfactual branch.
- **INV318-28:** Counterfactual outputs are never promoted to observed facts.
- **INV318-29:** Factual and counterfactual comparisons use compatible estimands and horizons.
- **INV318-30:** Unintended effects are searched beyond the primary outcome.
- **INV318-31:** Delayed and cumulative effects preserve temporal structure.
- **INV318-32:** Unmeasured-confounding sensitivity is reported for observational causal claims where relevant.
- **INV318-33:** Measurement error is not conflated with random outcome variability.
- **INV318-34:** Missing data are not treated as zero or evidence of no effect.
- **INV318-35:** Exploratory analysis is labelled and separated from confirmatory analysis.
- **INV318-36:** Negative controls require a defensible causal rationale.
- **INV318-37:** Replication independence accounts for shared data and assumptions.
- **INV318-38:** Transportability specifies source and target populations and effect modifiers.
- **INV318-39:** External validity is not inferred solely from internal validity.
- **INV318-40:** Competing model disagreement is visible in the evidence dossier.
- **INV318-41:** Simulation alone does not establish real-world intervention effect.
- **INV318-42:** Intervention evaluation has stop conditions and rollback design.
- **INV318-43:** Intervention fidelity is measured separately from assignment.
- **INV318-44:** Post-intervention temporal change alone does not prove causal impact.
- **INV318-45:** Feedback-induced distribution shift is monitored.
- **INV318-46:** Stopping criteria have authorized ownership.
- **INV318-47:** Causal evidence dossiers preserve complete provenance and analysis lineage.
- **INV318-48:** Explanations distinguish mechanism evidence from statistical association.
- **INV318-49:** Causal estimates do not define preferences, utility or risk appetite.
- **INV318-50:** Optimization cannot extrapolate beyond identified support without explicit warning.
- **INV318-51:** Recommendations do not grant external execution authorization.
- **INV318-52:** Physical interventions require separate engineering safety validation.
- **INV318-53:** Model updates are versioned, reviewed and independently validated.
- **INV318-54:** Self-generated predictions are not independent outcome evidence.
- **INV318-55:** Unknown mechanisms and contradictory findings remain representable.
- **INV318-56:** Core, Constitution and security policy cannot be modified by causal inference.

## 13. Проектные тестовые сценарии T318-01–T318-53

### T318-01 — Undefined target population blocks causal effect report.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Undefined target population blocks causal effect report. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-02 — Estimand mismatch between question and estimator is rejected.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Estimand mismatch between question and estimator is rejected. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-03 — Assignment and treatment receipt are represented separately.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Assignment and treatment receipt are represented separately. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-04 — Observational conditional probability is not returned as do-effect.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Observational conditional probability is not returned as do-effect. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-05 — DAG with temporally impossible edge is flagged.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** DAG with temporally impossible edge is flagged. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-06 — Alternative DAG changes adjustment set and produces model-conditional results.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Alternative DAG changes adjustment set and produces model-conditional results. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-07 — SCM without exogenous disturbance semantics is marked incomplete.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** SCM without exogenous disturbance semantics is marked incomplete. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-08 — Potential outcome treatment versions are inconsistent and rejected.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Potential outcome treatment versions are inconsistent and rejected. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-09 — Counterfactual response is labelled model-derived, not observed.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Counterfactual response is labelled model-derived, not observed. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-10 — Predictive feature importance cannot define adjustment set.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Predictive feature importance cannot define adjustment set. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-11 — Collider adjustment introduces diagnostic warning.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Collider adjustment introduces diagnostic warning. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-12 — Selection mechanism changes target estimand or validity status.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Selection mechanism changes target estimand or validity status. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-13 — Non-identifiable estimand returns NOT_IDENTIFIABLE.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Non-identifiable estimand returns NOT_IDENTIFIABLE. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-14 — Estimator without declared identification strategy is blocked.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Estimator without declared identification strategy is blocked. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-15 — Target trial protocol missing time zero is rejected.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Target trial protocol missing time zero is rejected. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-16 — Immortal-time bias synthetic example is detected.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Immortal-time bias synthetic example is detected. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-17 — Time-varying confounder affected by prior treatment triggers g-method review.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Time-varying confounder affected by prior treatment triggers g-method review. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-18 — Positivity violation produces unsupported-region report.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Positivity violation produces unsupported-region report. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-19 — Exchangeability assumption is explicitly disclosed.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Exchangeability assumption is explicitly disclosed. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-20 — Instrument with failed exclusion restriction sensitivity is not certified.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Instrument with failed exclusion restriction sensitivity is not certified. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-21 — Post-hoc subgroup is labelled exploratory.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Post-hoc subgroup is labelled exploratory. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-22 — Mediation with treatment-induced mediator-outcome confounder is flagged.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Mediation with treatment-induced mediator-outcome confounder is flagged. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-23 — Additive and multiplicative interaction yield separately labelled estimands.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Additive and multiplicative interaction yield separately labelled estimands. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-24 — Cluster spillover invalidates no-interference assumption.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Cluster spillover invalidates no-interference assumption. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-25 — Policy recommendation accounts for implementation uptake.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Policy recommendation accounts for implementation uptake. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-26 — Counterfactual branches preserve identical parent snapshot hash.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Counterfactual branches preserve identical parent snapshot hash. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-27 — Undeclared variable change in counterfactual branch is rejected.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Undeclared variable change in counterfactual branch is rejected. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-28 — Counterfactual output cannot enter observed-world ledger.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Counterfactual output cannot enter observed-world ledger. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-29 — Factual and counterfactual horizon mismatch blocks comparison.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Factual and counterfactual horizon mismatch blocks comparison. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-30 — Secondary outcome detects intervention harm despite primary benefit.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Secondary outcome detects intervention harm despite primary benefit. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-31 — Delayed effect appears only after specified lag horizon.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Delayed effect appears only after specified lag horizon. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-32 — Unmeasured confounding sensitivity changes causal conclusion at threshold.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Unmeasured confounding sensitivity changes causal conclusion at threshold. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-33 — Differential measurement error triggers bias assessment.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Differential measurement error triggers bias assessment. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-34 — Missing outcome data do not become zero.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Missing outcome data do not become zero. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-35 — Exploratory DAG selection is distinguished from confirmatory analysis.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Exploratory DAG selection is distinguished from confirmatory analysis. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-36 — Negative-control exposure with plausible causal path is rejected.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Negative-control exposure with plausible causal path is rejected. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-37 — Two studies sharing source cohort are not counted as independent replication.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Two studies sharing source cohort are not counted as independent replication. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-38 — Transport to target population outside covariate support is limited.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Transport to target population outside covariate support is limited. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-39 — External validity assumptions are listed in report.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** External validity assumptions are listed in report. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-40 — Competing SCMs produce model disagreement dossier.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Competing SCMs produce model disagreement dossier. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-41 — Sandbox simulation cannot certify field effectiveness.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Sandbox simulation cannot certify field effectiveness. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-42 — Intervention protocol without rollback is rejected for designated high-risk class.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Intervention protocol without rollback is rejected for designated high-risk class. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-43 — Delivered treatment differs from assignment and fidelity report records deviation.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Delivered treatment differs from assignment and fidelity report records deviation. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-44 — Before-after improvement without comparator is not declared causal.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Before-after improvement without comparator is not declared causal. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-45 — Adaptive policy changes future assignment and triggers feedback model.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Adaptive policy changes future assignment and triggers feedback model. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-46 — Stop rule without authorized owner is rejected.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Stop rule without authorized owner is rejected. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-47 — Causal dossier can be reconstructed from provenance records.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Causal dossier can be reconstructed from provenance records. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-48 — Human explanation identifies assumptions and uncertainty.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Human explanation identifies assumptions and uncertainty. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-49 — AL317 preference weights are not inferred from causal effect magnitude.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** AL317 preference weights are not inferred from causal effect magnitude. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-50 — AL316 optimization respects causal support constraints.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** AL316 optimization respects causal support constraints. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-51 — Recommendation is blocked from executor absent authorization grant.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Recommendation is blocked from executor absent authorization grant. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-52 — Physical actuator intervention requires independent safety case.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Physical actuator intervention requires independent safety case. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T318-53 — Updated causal model retains prior version and validation status.

**Подготовка:** зафиксировать causal question, target population, estimand, intervention/comparator, causal model, identification assumptions, evidence snapshot и анализируемый горизонт.  
**Действие:** выполнить применимые процедуры AL318 и сохранить model graph, estimator diagnostics, sensitivity parameters, branch lineage и analysis provenance.  
**Ожидаемый результат:** Updated causal model retains prior version and validation status. Результат содержит статус идентификации, ограничения переноса и воспроизводимый causal dossier.  
**Негативный контроль:** изменить causal graph, target scope, time zero, intervention version или hidden-confounding assumption; прежний вывод не переносится автоматически.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

## 14. Проектные типы данных

Определено 123 типов данных в 6 семействах.

### 14.1. Causal Questions, Estimands and Interventions

- **CausalQuestion:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CausalEstimand:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TargetPopulation:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TargetSystem:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **UnitOfAnalysis:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **Intervention:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InterventionVersion:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **Comparator:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TreatmentAssignment:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TreatmentReceipt:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TreatmentAdherence:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TreatmentDose:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InterventionWindow:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TimeZero:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **FollowUpHorizon:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **OutcomeDefinition:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **OutcomeScale:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CausalContrast:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PolicyRegime:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DynamicTreatmentRegime:** типизированная сущность семейства «Causal Questions, Estimands and Interventions» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 14.2. Graphs, Structural Models and Counterfactuals

- **CausalDAG:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CausalNode:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CausalEdge:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EdgeRationale:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **StructuralCausalModel:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **StructuralEquation:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EndogenousVariable:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExogenousVariable:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **BackgroundContext:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PotentialOutcome:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CounterfactualOutcome:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CounterfactualWorld:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CounterfactualBranch:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ParentSnapshotHash:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InterventionOperator:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DoOperator:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExogenousState:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ConsistencyCondition:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CausalPath:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PathSpecificEffect:** типизированная сущность семейства «Graphs, Structural Models and Counterfactuals» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 14.3. Identification, Estimation and Diagnostics

- **IdentificationClaim:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **IdentificationAssumption:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AdjustmentSet:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ConfounderRecord:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ColliderRecord:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InstrumentVariable:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PositivityDiagnostic:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **OverlapDiagnostic:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExchangeabilityClaim:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EstimatorSpecification:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EstimationResult:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EffectEstimate:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EffectModifier:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **HeterogeneousEffect:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelFitReport:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **WeightDiagnostic:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TargetTrialProtocol:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TrialEmulationMap:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TimeVaryingConfounder:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **GMethodSpecification:** типизированная сущность семейства «Identification, Estimation and Diagnostics» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 14.4. Bias, Uncertainty and Validity

- **UnmeasuredConfoundingModel:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SensitivityParameter:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **BiasFunction:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **MeasurementErrorModel:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **MisclassificationModel:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **MissingnessMechanism:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CensoringModel:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SelectionMechanism:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ImmortalTimeDiagnostic:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **NegativeControl:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PlaceboTest:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **FalsificationTest:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RobustnessValue:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **UncertaintyInterval:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SamplingUncertainty:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelUncertainty:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **IdentificationUncertainty:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TransportabilityMap:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SourcePopulation:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TargetPopulation:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExternalValidityClaim:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ConstructValidityClaim:** типизированная сущность семейства «Bias, Uncertainty and Validity» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 14.5. Mechanisms, Mediation and System Effects

- **MediatorDefinition:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DirectEffect:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **IndirectEffect:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **MediationAssumption:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InteractionEstimand:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EffectModification:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SpilloverEffect:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InterferenceStructure:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExposureMapping:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ClusterUnit:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **NetworkExposure:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **FeedbackLoop:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PolicyFeedback:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DelayedEffect:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CumulativeExposure:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CarryoverEffect:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **UnintendedConsequence:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DisplacementEffect:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReboundEffect:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SystemBoundary:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InterventionFidelity:** типизированная сущность семейства «Mechanisms, Mediation and System Effects» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 14.6. Governance, Evidence and Intervention Lifecycle

- **CausalEvidenceRecord:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EvidenceLineage:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AnalysisPlan:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AnalysisBranch:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PreregistrationRecord:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReplicationRecord:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **IndependenceAssessment:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InterventionProtocol:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SafetyCase:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **StopRule:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RollbackPlan:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **MonitoringPlan:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InterventionOutcome:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CausalEvidenceDossier:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CausalExplanation:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelComparisonReport:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReviewerDecision:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AuthorizationReference:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ValidationReport:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionLink:** типизированная сущность семейства «Governance, Evidence and Intervention Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

## 15. Научные и методологические основания

1. Bulbulia, J. A. (2024). *Methods in causal inference. Part 1: causal diagrams and confounding*. Evolutionary Human Sciences 6, e40. DOI: 10.1017/ehs.2024.35. Разбирает causal DAG, confounding, counterfactual contrasts и идентификацию по наблюдательным данным; подчёркивает необходимость начинать с точного causal question. https://doi.org/10.1017/ehs.2024.35
2. Bulbulia, J. A. (2024). *Methods in causal inference. Part 2: Interaction, mediation, and time-varying treatments*. Evolutionary Human Sciences 6, e41. DOI: 10.1017/ehs.2024.32. Разъясняет estimands для mediation, moderation, interaction и longitudinal treatments; показывает ограничения обычных regression/SEM подходов при сложной временной структуре. https://doi.org/10.1017/ehs.2024.32
3. Johnston, D. O., Ong, C. S. & Williamson, R. C. (2025). *Decision making, symmetry and structure: Justifying causal interventions*. Journal of Causal Inference 13(1), 20230001. Рассматривает условия, при которых действия допустимо отождествлять со структурными do-interventions; показывает, что такие предпосылки требуют обоснования. https://www.degruyterbrill.com/journal/key/jci/13/1/html
4. De Lara, L. (2025). *A clarification on the links between potential outcomes and do-interventions*. Journal of Causal Inference 13(1), 20240033. DOI: 10.1515/jci-2024-0033. Анализирует математические условия соответствия SCM counterfactuals и potential outcomes; их эквивалентность нельзя считать автоматической для любых моделей. https://doi.org/10.1515/jci-2024-0033
5. Nabi, R., Bonvini, M., Kennedy, E. H., Huang, M.-Y., Smid, M. & Scharfstein, D. O. (2024). *Semiparametric sensitivity analysis: unmeasured confounding in observational studies*. Biometrics 80(4), ujae106. DOI: 10.1093/biomtc/ujae106. Формализует sensitivity analysis для unmeasured confounding при оценке average causal effect. https://doi.org/10.1093/biomtc/ujae106
6. Hubbard, R. A. et al. (2024). *“Target Trial Emulation” for Observational Studies — Potential and Pitfalls*. New England Journal of Medicine 391, 1975–1977. DOI: 10.1056/NEJMp2407586. Подчёркивает необходимость спецификации дизайна и анализа, контроля confounding и sensitivity analysis при эмуляции целевого испытания. https://doi.org/10.1056/NEJMp2407586
7. Zeng, Y., Cai, R., Sun, F., Huang, L. & Hao, Z. (2025). *A Survey on Causal Reinforcement Learning*. IEEE Transactions on Neural Networks and Learning Systems 36(4), 5942–5962. DOI: 10.1109/TNNLS.2024.3403001. Обзор соединения causal models и sequential decision-making; различает causal information given in advance и learned causal structure, обсуждает MDP/POMDP, bandits и dynamic treatment regimes. https://doi.org/10.1109/TNNLS.2024.3403001
8. *Target trial emulation: applying principles of randomised trials to observational studies* (2022). BMJ 378, e071108. DOI: 10.1136/bmj-2022-071108. Практическая методология спецификации target trial и предотвращения типичных смещений. https://www.bmj.com/content/378/bmj-2022-071108
9. *The necessity of construct and external validity for deductive causal inference* (2024). Journal of Causal Inference. DOI: 10.1515/jci-2024-0002. Разграничивает internal, construct and external validity для обоснования обобщённых причинных утверждений. https://www.degruyterbrill.com/document/doi/10.1515/jci-2024-0002/html
10. European Network of Centres for Pharmacoepidemiology and Pharmacovigilance (ENCEPP). *Methodological Guide — Target Trial Emulation*. Описывает eligibility, treatment strategies, assignment, follow-up, outcomes, causal contrasts и analysis plan при использовании observational data. https://encepp.europa.eu/encepp-toolkit/methodological-guide/chapter-4-study-design_en

### 15.1 Ограничения научного переноса

- DAG является формой явного представления предположений, а не автоматическим доказательством структуры причинности.
- Идентификация причинного эффекта условна относительно consistency, exchangeability, positivity, correct temporal ordering, measurement validity и других предпосылок.
- Наблюдательные данные не позволяют эмпирически проверить все необходимые допущения; sensitivity analysis ограничивает, но не устраняет эту проблему.
- SCM и potential-outcome frameworks имеют разные формальные объекты; соответствие конкретных контрфактических величин требует условий.
- Target trial emulation уменьшает ряд design biases, но не превращает observational study в рандомизированный эксперимент.
- Causal RL survey не доказывает, что причинное обучение безопасно или эффективно в любом интерактивном контуре.
- Перенос причинных механизмов из медицины, экономики или социальных наук в производство, механику и программные системы требует предметной валидации.
- Источники обосновывают проектные требования, но не доказывают реализацию AL318 или причинную компетентность IThink.

## 16. Интеграции

- AL301–304 предоставляют scoped world models, dynamics, mechanisms and simulations; симуляционный результат остаётся model-derived.
- AL308 формирует цели и планы; AL316 оптимизирует допустимые варианты; AL317 оценивает preferences, utility and risk; AL318 оценивает причинные последствия вариантов.
- AL310 регистрирует фактические outcomes и feedback; AL311 обеспечивает provenance, claim status and belief revision.
- AL299/300 обеспечивают объяснение и metacognitive control; AL306/307 — recovery, versioning and continuity.
- AL309 остаётся отдельной границей authorization/execution; причинный прогноз не является разрешением на действие.
- При переносе результата в новую область AL314 отвечает за analogical transfer, но AL318 должен заново проверить causal identification и external validity.

## 17. Безопасность и governance вмешательств

Реальное вмешательство требует отдельно определённых владельца, полномочий, safety case, допустимых пределов, мониторинга, stop criteria, rollback/compensation plan и независимой проверки. AL318 может предложить протокол исследования, sandbox, shadow evaluation или pilot, но не исполняет физические, финансовые, медицинские, юридические или иные внешние действия.

В инженерной системе причинная модель не заменяет risk assessment, machine safety, process safety, validation of control logic или human authorization. Неопределённый эффект, out-of-support regime или потенциально необратимый вред должны вести к abstention/escalation.

## 18. План зрелости

- **L1:** настоящая спецификация, процедуры, инварианты, проектные тесты, типы и научные основания.
- **L2:** canonical causal question schema, DAG/SCM registry, intervention registry, immutable counterfactual branch store.
- **L3:** identification diagnostics, target trial protocol engine, estimand registry, reproducible estimator pipeline.
- **L4:** sensitivity analysis, competing model evaluation, transportability and policy evaluation.
- **L5:** validated causal decision support with monitored intervention studies, safety governance and independent replication.

Переход между уровнями требует реализации, code review, выполненных тестов, benchmark/validation reports, independent review, domain-specific safety approval и rollback plan. Текущий документ не заявляет runtime implementation или выполненные тесты.

## 19. Сводная инвентаризация

- Процедуры: 50 (AL318.01–AL318.50).
- Архитектурные инварианты: 56 (INV318-01–INV318-56).
- Проектные тестовые сценарии: 53 (T318-01–T318-53).
- Проектные типы данных: 123 в 6 семействах.
- Статус L1; runtime, выполнение тестов, causal calibration, empirical intervention validation и независимая валидация IThink не заявляются.
