# AL-AR04-317 — Decision Theory, Utility, Risk and Preference Reasoning

**Статус:** L1 — архитектурная спецификация и проектные тестовые сценарии.  
**Версия:** 1.0  
**Область:** представление предпочтений, выбор при риске и неопределённости, utility, многокритериальный анализ, fairness, value of information, decision governance.

## 1. Назначение и границы

AL317 определяет, как IThink формирует обоснованную рекомендацию между альтернативами, когда последствия многомерны, критерии конфликтуют, информация неполна, а разные субъекты могут иметь несовпадающие предпочтения. Модуль не определяет самостоятельно моральные нормы, юридические права, риск-аппетит или полномочия. Он представляет такие требования, проверяет их согласованность и применяет только утверждённые правила.

Базовая модель:

`DecisionProblem = (Context, A, X, P, U, R, F, I, Authority, Governance, Version)`

где Context — контекст и scope; A — альтернативы; X — пространство последствий; P — вероятностная/неопределённая модель; U — utility/preference model; R — риск-модель; F — hard constraints и fairness requirements; I — доступная информация; Authority — субъект решения и его полномочия; Governance — согласование, review, appeal и audit.

AL317 потребляет варианты и формальные ограничения из AL308/AL316, но не заменяет планирование, оптимизацию, эмпирическую проверку или авторизацию внешнего действия.

## 2. Ключевые различия

- **Outcome:** состояние мира или последствие альтернативы.
- **Value:** измеряемая характеристика результата, например стоимость, время, ресурс, температура, производительность.
- **Preference:** отношение субъекта к исходам или альтернативам.
- **Utility:** формальная репрезентация предпочтений в конкретной модели и области.
- **Risk:** характеристика возможных неблагоприятных последствий с учётом вероятности/неопределённости, тяжести, экспозиции и контекста.
- **Uncertainty:** неполнота знания, случайная вариативность, неоднозначность или неопределённость модели.
- **Normative constraint:** ограничение, которое нельзя компенсировать улучшением другого критерия.
- **Recommendation:** предложение, основанное на модели; не разрешение на действие.

Нельзя автоматически считать деньги полезностью, среднее значение безопасностью, высокую суммарную оценку справедливостью, а предпочтение одного участника универсальной целью организации.

## 3. Типы неопределённости

AL317 различает:

1. Aleatory uncertainty — вариативность процесса, моделируемая распределением при соответствующей предпосылке.
2. Epistemic uncertainty — ограниченность знания о параметрах или механизмах.
3. Ambiguity — отсутствие оснований выбрать одну вероятностную модель.
4. Model uncertainty — конкурирующие структуры и спецификации модели.
5. Measurement uncertainty — ограничения измерения и наблюдения.
6. Preference uncertainty — недостаточная определённость предпочтений или utility parameters.
7. Scenario uncertainty — несколько правдоподобных будущих контекстов.
8. Unknown unknowns — факторы, ещё не представленные в модели; их отсутствие в реестре не доказывает отсутствия в мире.

Probability distribution, interval, scenario set, ambiguity set и qualitative uncertainty не взаимозаменяемы. Метод выбирается только после явного объявления того, что именно известно и какие допущения принимаются.

## 4. Теория полезности и границы её применимости

Expected utility для альтернативы (a) записывается как:

[
EU(a)=sum_{s in S}P(smid a),U(x(a,s))
]

Эта запись имеет смысл только при определённых probability semantics, outcome space и utility representation. Она не доказывает, что субъект действительно принимает решения по expected utility, и не является универсальной моделью всех человеческих предпочтений.

Utility function задаётся в явной области, с reference point, scale, параметрами, источником elicitation и условиями применимости. Риск-аверсия, установленная в одной области последствий, не переносится автоматически в другую. Preference reversals, framing effects, violations of independence или взаимодействия нескольких рисков требуют фиксации и анализа, а не скрытой «коррекции» субъекта.

При необходимости AL317 сравнивает expected utility с rank-dependent, prospect-theoretic, regret-based, ambiguity-sensitive и другими моделями. Выбор модели является методологическим решением и фиксируется в DecisionRecord.

## 5. Многокритериальный анализ

Для альтернативы сохраняется исходный вектор критериев (g(a)=(g_1(a),...,g_n(a))), направления оптимизации, единицы, шкалы, пороги и преобразования. Сначала проверяются hard constraints, затем применяются предпочтения и правила сравнения.

Компенсаторная агрегация допускает обмен улучшения одного критерия на ухудшение другого. Она неприменима к ограничениям, которые не подлежат компенсации. Outranking methods могут сохранять incomparability; lexicographic methods применяют строгое старшинство критериев; Pareto relations фиксируют доминирование без обязательного полного ранжирования.

Weights — параметры preference model, а не физические константы. Их источник, elicitation protocol, uncertainty и владелец должны быть известны. При смене весов создаётся новая версия модели предпочтений и пересчитываются рекомендации.

## 6. Риск и тяжёлые последствия

Риск не должен сводиться к единственному score без сохранения составляющих. Досье включает, где применимо: hazard/source, exposure, vulnerability, likelihood, severity, duration, detectability, reversibility, uncertainty, affected parties и existing safeguards.

Среднее ожидаемое значение не заменяет анализ хвостов распределения, catastrophic scenarios, ruin thresholds и irreversible harm. Variance, downside deviation, VaR, Expected Shortfall, worst-case loss и probability of constraint violation описывают разные свойства распределения. Каждый показатель имеет свою область применимости и ограничения.

Risk appetite, risk tolerance и acceptance thresholds устанавливаются уполномоченным владельцем для определённой области и срока. AL317 не вправе самостоятельно смягчать safety limits ради высокой ожидаемой полезности.

## 7. Робастные и адаптивные решения

При глубокой неопределённости система проверяет решения на множестве plausible futures, альтернативных моделей и сценариев. Цель может состоять не в оптимальности при одном прогнозе, а в приемлемой работоспособности и возможности адаптации при нескольких будущих условиях.

Minimax, minimax regret, robust satisficing, Bayesian decision rules и Hurwicz criterion являются разными нормативными правилами. Их нельзя представлять как нейтральные эквиваленты. Для каждого правила фиксируются assumptions, scenario set, loss function и отношение к неопределённости.

Staged commitments, real options, reversibility, trigger conditions и future information opportunities могут иметь самостоятельную ценность. Решение «подождать и узнать» должно рассматриваться как полноценная альтернатива, если ожидание допустимо.

## 8. Ценность информации и вычисления

Value of Information (VoI) оценивает, насколько новая информация способна изменить качество решения при заданной utility/preference model. Отдельно различаются expected value of perfect information, expected value of sample information, expected value of partial perfect information и certainty-equivalent change. Величины не взаимозаменяемы без условий.

В расчёт включаются стоимость получения информации, задержка, риск устаревания, надёжность источника, вероятность получения результата, доступность и возможность изменить решение после получения данных. Предпочтения могут быть неопределёнными сами по себе; поэтому иногда исследование предпочтений важнее дополнительного прогноза последствий.

Value of Computation (VoC) оценивает пользу дополнительного вычисления: уменьшение неопределённости, улучшение incumbent, сужение bounds или повышение доказательности. VoC не равен VoI: вычисление использует уже доступные данные/модель, тогда как VoI относится к получению новой информации. Остановка определяется marginal expected benefit, resource cost, deadline и governance policy.

## 9. Справедливость, распределение и конфликт интересов

Aggregate utility может скрывать неравномерное распределение выгод и вреда. Поэтому отдельно описываются stakeholder groups, affected parties, distributional impacts, vulnerability, voice, compensation, access and burden. Выбор агрегатора социальных предпочтений — нормативное решение, не только математическая операция.

AL317 поддерживает plural preference profiles, explicit voting/aggregation/bargaining rules, disagreement and appeal. Система не маскирует конфликт интересов под единое мнение. При невозможности обосновать единый порядок предпочтения допустимы incomparability, conditional recommendation или escalation.

## 10. Decision lifecycle

1. Register context, owner and authority.
2. Define alternatives, including defer/abstain/information acquisition.
3. Construct consequence and uncertainty models.
4. Register constraints, stakeholders and preference sources.
5. Elicit and validate preferences.
6. Select a declared decision rule.
7. Evaluate risk, fairness, robustness and sensitivity.
8. Assess value of information/computation.
9. Produce recommendation and alternatives comparison.
10. Obtain human approval where required.
11. Execute only through separate authorization/execution control.
12. Monitor outcomes without rewriting original forecasts or decision rationale.
13. Review process quality, outcome quality and preference drift separately.

## 11. Процедуры AL317.01–AL317.50

### AL317.01 — Register decision context

**Назначение:** Create a versioned decision contract containing decision owner, authority, scope, deadline, alternatives, affected parties, consequences, reversibility and review conditions.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Create a versioned decision contract containing decision owner, authority, scope, deadline, alternatives, affected parties, consequences, reversibility and review conditions.

### AL317.02 — Identify decision type

**Назначение:** Classify choice, ranking, sorting, allocation, sequential, adaptive, negotiation, safety-critical or delegated decision; choose a method compatible with the decision structure.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Classify choice, ranking, sorting, allocation, sequential, adaptive, negotiation, safety-critical or delegated decision; choose a method compatible with the decision structure.

### AL317.03 — Construct alternative set

**Назначение:** Generate and register feasible alternatives from AL308/AL316; preserve the option to defer, gather information, abstain or request human judgment.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Generate and register feasible alternatives from AL308/AL316; preserve the option to defer, gather information, abstain or request human judgment.

### AL317.04 — Separate facts from values

**Назначение:** Partition factual observations, model predictions, normative constraints, stakeholder preferences and policy choices into distinct typed records.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Partition factual observations, model predictions, normative constraints, stakeholder preferences and policy choices into distinct typed records.

### AL317.05 — Define consequence space

**Назначение:** Describe outcomes, affected entities, time horizons, distributional effects, reversibility, delayed consequences and externalities for every alternative.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Describe outcomes, affected entities, time horizons, distributional effects, reversibility, delayed consequences and externalities for every alternative.

### AL317.06 — Build decision tree or influence graph

**Назначение:** Represent decision nodes, chance nodes, information dependencies, temporal order and conditional consequences without confusing causal and informational edges.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Represent decision nodes, chance nodes, information dependencies, temporal order and conditional consequences without confusing causal and informational edges.

### AL317.07 — Register uncertainty sources

**Назначение:** Separate aleatory variability, epistemic uncertainty, ambiguity, model uncertainty, preference uncertainty, measurement error and unknown unknowns.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Separate aleatory variability, epistemic uncertainty, ambiguity, model uncertainty, preference uncertainty, measurement error and unknown unknowns.

### AL317.08 — Choose uncertainty semantics

**Назначение:** Select probability distributions, intervals, scenario sets, possibility models or ambiguity sets only when justified by evidence and declared assumptions.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Select probability distributions, intervals, scenario sets, possibility models or ambiguity sets only when justified by evidence and declared assumptions.

### AL317.09 — Elicit stakeholder preferences

**Назначение:** Collect direct preference statements, rankings, indifference judgments, trade-offs, constraints and confidence in elicitation; retain original responses.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Collect direct preference statements, rankings, indifference judgments, trade-offs, constraints and confidence in elicitation; retain original responses.

### AL317.10 — Validate preference consistency

**Назначение:** Test completeness, transitivity, monotonicity, independence and stability where the chosen representation assumes them; record violations rather than silently repairing them.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Test completeness, transitivity, monotonicity, independence and stability where the chosen representation assumes them; record violations rather than silently repairing them.

### AL317.11 — Represent utility functions

**Назначение:** Construct utility over consequences with explicit scale, reference point, domain, curvature, interpersonal scope and elicitation provenance.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Construct utility over consequences with explicit scale, reference point, domain, curvature, interpersonal scope and elicitation provenance.

### AL317.12 — Distinguish utility from value

**Назначение:** Keep preference-based utility, measurable outcomes, monetary value, legal compliance and moral principles separate unless a justified mapping is declared.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Keep preference-based utility, measurable outcomes, monetary value, legal compliance and moral principles separate unless a justified mapping is declared.

### AL317.13 — Model risk attitude

**Назначение:** Estimate or elicit risk aversion, neutrality or seeking for a specified consequence domain; never generalize a local estimate to all domains.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Estimate or elicit risk aversion, neutrality or seeking for a specified consequence domain; never generalize a local estimate to all domains.

### AL317.14 — Compute expected utility

**Назначение:** Calculate probability-weighted utility only when probability and utility semantics satisfy the model's assumptions; preserve distribution and calculation trace.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Calculate probability-weighted utility only when probability and utility semantics satisfy the model's assumptions; preserve distribution and calculation trace.

### AL317.15 — Evaluate non-expected-utility models

**Назначение:** Where evidence or decision context warrants, compare prospect-theoretic, rank-dependent, regret-based or ambiguity-sensitive models without treating any as universally correct.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Where evidence or decision context warrants, compare prospect-theoretic, rank-dependent, regret-based or ambiguity-sensitive models without treating any as universally correct.

### AL317.16 — Represent reference dependence

**Назначение:** Record reference point, gain/loss framing, status quo and framing sensitivity; test whether the decision changes under equivalent representations.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Record reference point, gain/loss framing, status quo and framing sensitivity; test whether the decision changes under equivalent representations.

### AL317.17 — Model multiple risks jointly

**Назначение:** Represent interactions, dependencies, competing risks and joint outcome distributions; do not aggregate marginal risk measures as if independent.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Represent interactions, dependencies, competing risks and joint outcome distributions; do not aggregate marginal risk measures as if independent.

### AL317.18 — Apply multi-criteria decision analysis

**Назначение:** Represent criteria, scales, directions, thresholds, weights, vetoes and aggregation method; keep raw performance separate from preference aggregation.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Represent criteria, scales, directions, thresholds, weights, vetoes and aggregation method; keep raw performance separate from preference aggregation.

### AL317.19 — Elicit criteria weights responsibly

**Назначение:** Use swing weights, pairwise comparisons, ordinal constraints or other declared protocols; record uncertainty and avoid interpreting arbitrary weights as objective importance.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Use swing weights, pairwise comparisons, ordinal constraints or other declared protocols; record uncertainty and avoid interpreting arbitrary weights as objective importance.

### AL317.20 — Apply outranking methods

**Назначение:** Use concordance, discordance, thresholds and veto rules when compensatory aggregation is inappropriate; preserve incomparability.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Use concordance, discordance, thresholds and veto rules when compensatory aggregation is inappropriate; preserve incomparability.

### AL317.21 — Apply lexicographic preferences

**Назначение:** Use explicit priority tiers and tie-breaking rules; prohibit lower-tier benefit from compensating for violation of a higher-tier priority.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Use explicit priority tiers and tie-breaking rules; prohibit lower-tier benefit from compensating for violation of a higher-tier priority.

### AL317.22 — Preserve incomparability

**Назначение:** Return incomparable or insufficiently specified alternatives where preference information cannot justify a complete ranking.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Return incomparable or insufficiently specified alternatives where preference information cannot justify a complete ranking.

### AL317.23 — Model fairness and distribution

**Назначение:** Describe who receives benefits, bears harms, faces risk and has voice; evaluate distributional consequences separately from aggregate utility.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Describe who receives benefits, bears harms, faces risk and has voice; evaluate distributional consequences separately from aggregate utility.

### AL317.24 — Evaluate rights and hard constraints

**Назначение:** Apply legal, safety, privacy, consent and non-negotiable policy constraints as feasibility gates, not merely weighted criteria.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Apply legal, safety, privacy, consent and non-negotiable policy constraints as feasibility gates, not merely weighted criteria.

### AL317.25 — Perform risk analysis

**Назначение:** Estimate likelihood, severity, exposure, vulnerability, detectability and uncertainty with explicit definitions and evidence; keep risk dimensions visible.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Estimate likelihood, severity, exposure, vulnerability, detectability and uncertainty with explicit definitions and evidence; keep risk dimensions visible.

### AL317.26 — Evaluate tail and catastrophic risk

**Назначение:** Inspect low-probability high-consequence outcomes, tail dependence, ruin thresholds and irreversible harm; do not let averages conceal them.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Inspect low-probability high-consequence outcomes, tail dependence, ruin thresholds and irreversible harm; do not let averages conceal them.

### AL317.27 — Set risk acceptance policy

**Назначение:** Apply authorized risk appetite, tolerances and escalation thresholds with ownership, domain and validity period; the optimizer cannot invent risk appetite.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Apply authorized risk appetite, tolerances and escalation thresholds with ownership, domain and validity period; the optimizer cannot invent risk appetite.

### AL317.28 — Compare risk measures

**Назначение:** Distinguish variance, downside deviation, Value-at-Risk, Expected Shortfall, probability of constraint violation and worst-case loss; document limitations.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Distinguish variance, downside deviation, Value-at-Risk, Expected Shortfall, probability of constraint violation and worst-case loss; document limitations.

### AL317.29 — Perform robust decision analysis

**Назначение:** Stress-test alternatives across plausible futures and model families; seek strategies that remain acceptable rather than relying on one fragile forecast.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Stress-test alternatives across plausible futures and model families; seek strategies that remain acceptable rather than relying on one fragile forecast.

### AL317.30 — Perform minimax and regret analysis

**Назначение:** Compute worst-case loss and maximum regret only under explicit scenario sets and loss definitions; disclose conservatism and scenario dependence.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Compute worst-case loss and maximum regret only under explicit scenario sets and loss definitions; disclose conservatism and scenario dependence.

### AL317.31 — Evaluate adaptive and staged choices

**Назначение:** Represent real options, staged commitments, trigger conditions, learning opportunities and future decision rights; value reversibility explicitly.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Represent real options, staged commitments, trigger conditions, learning opportunities and future decision rights; value reversibility explicitly.

### AL317.32 — Calculate value of information

**Назначение:** Estimate expected value of sample/perfect information and certainty-equivalent changes under stated utility and information models.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Estimate expected value of sample/perfect information and certainty-equivalent changes under stated utility and information models.

### AL317.33 — Calculate value of additional computation

**Назначение:** Estimate expected decision improvement per compute unit; stop computation when marginal value is below authorized cost or deadline threshold.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Estimate expected decision improvement per compute unit; stop computation when marginal value is below authorized cost or deadline threshold.

### AL317.34 — Prioritize information acquisition

**Назначение:** Rank missing facts by decision sensitivity, expected value of information, acquisition cost, delay and source reliability.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Rank missing facts by decision sensitivity, expected value of information, acquisition cost, delay and source reliability.

### AL317.35 — Separate preference from prediction uncertainty

**Назначение:** Evaluate whether the recommendation is sensitive to uncertain outcomes, uncertain probabilities or uncertain preference parameters.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Evaluate whether the recommendation is sensitive to uncertain outcomes, uncertain probabilities or uncertain preference parameters.

### AL317.36 — Perform sensitivity and threshold analysis

**Назначение:** Identify parameter thresholds where ranking, feasibility or preferred action changes; report stable and unstable regions.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Identify parameter thresholds where ranking, feasibility or preferred action changes; report stable and unstable regions.

### AL317.37 — Detect preference conflict

**Назначение:** Identify incompatible preferences across stakeholders, time horizons or organizational units; preserve each source and expose trade-offs.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Identify incompatible preferences across stakeholders, time horizons or organizational units; preserve each source and expose trade-offs.

### AL317.38 — Support negotiation and aggregation

**Назначение:** Use declared voting, bargaining, social-choice or aggregation rules; document strategic manipulation risks and minority impacts.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Use declared voting, bargaining, social-choice or aggregation rules; document strategic manipulation risks and minority impacts.

### AL317.39 — Detect preference drift

**Назначение:** Compare current elicited preferences with prior versions; distinguish genuine change, context change, measurement noise and inconsistent elicitation.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Compare current elicited preferences with prior versions; distinguish genuine change, context change, measurement noise and inconsistent elicitation.

### AL317.40 — Evaluate regret and counterfactual choice

**Назначение:** Record forgone alternatives, plausible counterfactual outcomes and regret model; do not treat hindsight knowledge as available at decision time.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Record forgone alternatives, plausible counterfactual outcomes and regret model; do not treat hindsight knowledge as available at decision time.

### AL317.41 — Choose decision rule under ambiguity

**Назначение:** Compare Bayesian, maximin, minimax regret, Hurwicz, robust satisficing and other rules against explicit assumptions and authorized policy.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Compare Bayesian, maximin, minimax regret, Hurwicz, robust satisficing and other rules against explicit assumptions and authorized policy.

### AL317.42 — Perform model disagreement analysis

**Назначение:** Compare recommendations across plausible probability, utility, causal and consequence models; report model-dependent conclusions.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Compare recommendations across plausible probability, utility, causal and consequence models; report model-dependent conclusions.

### AL317.43 — Generate recommendation explanation

**Назначение:** Explain chosen alternative, rejected alternatives, decisive criteria, constraints, uncertainty, sensitivity, risk and preference provenance.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Explain chosen alternative, rejected alternatives, decisive criteria, constraints, uncertainty, sensitivity, risk and preference provenance.

### AL317.44 — Issue conditional recommendation

**Назначение:** Attach assumptions, triggers, monitoring indicators, expiry, reversal conditions and required information to a recommendation.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Attach assumptions, triggers, monitoring indicators, expiry, reversal conditions and required information to a recommendation.

### AL317.45 — Support abstention and escalation

**Назначение:** Return no recommendation when authority, preferences, evidence, safety or model validity is insufficient; route to the proper decision owner.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Return no recommendation when authority, preferences, evidence, safety or model validity is insufficient; route to the proper decision owner.

### AL317.46 — Preserve decision record

**Назначение:** Store input snapshot, alternatives, preference versions, uncertainty model, method, result, reviewer and timestamp in an auditable record.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Store input snapshot, alternatives, preference versions, uncertainty model, method, result, reviewer and timestamp in an auditable record.

### AL317.47 — Monitor decision outcomes

**Назначение:** Compare predicted and realized consequences without rewriting original expectations; separate forecast error, execution error and preference change.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Compare predicted and realized consequences without rewriting original expectations; separate forecast error, execution error and preference change.

### AL317.48 — Review decision quality

**Назначение:** Evaluate process quality, outcome quality, calibration, robustness, fairness, regret and compliance as distinct dimensions.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Evaluate process quality, outcome quality, calibration, robustness, fairness, regret and compliance as distinct dimensions.

### AL317.49 — Coordinate with optimization and planning

**Назначение:** Send authorized preference model to AL316 and selected goals/plans to AL308/AL309; preserve the boundary between recommendation and execution.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Send authorized preference model to AL316 and selected goals/plans to AL308/AL309; preserve the boundary between recommendation and execution.

### AL317.50 — Audit decision governance

**Назначение:** Verify authority, consent, conflicts of interest, transparency, contestability, data lineage, review and appeal pathways.  
**Вход:** immutable DecisionContext, alternatives, source-linked evidence, consequence model, declared authority and current preference/uncertainty versions.  
**Алгоритм:** (1) validate context, scope, owner and authority; (2) classify facts, predictions, norms, constraints and preferences; (3) construct/validate alternatives and consequence space; (4) select uncertainty and preference representations whose assumptions are explicit; (5) evaluate constraints before compensatory criteria; (6) calculate the declared decision measures and sensitivity; (7) compare competing models and preserve incomparability where required; (8) create a recommendation or abstention with explanation, conditions and expiry; (9) persist the complete decision record.  
**Результат:** typed decision artifact with alternatives, preference provenance, risk profile, uncertainty, method, rationale, conditions and review status.  
**Ошибки:** MISSING_AUTHORITY, INVALID_ALTERNATIVE, INVALID_PROBABILITY, PREFERENCE_CONFLICT, MODEL_MISMATCH, HARD_CONSTRAINT_VIOLATION, RISK_POLICY_MISSING, INSUFFICIENT_EVIDENCE, NOT_COMPARABLE, NEEDS_HUMAN_REVIEW.  
**Критерий завершения:** recommendation is justified within its declared scope, or the system abstains/escalates without fabricating a total ranking.

**Специфические условия:** Verify authority, consent, conflicts of interest, transparency, contestability, data lineage, review and appeal pathways.

## 12. Архитектурные инварианты INV317-01–INV317-55

- **INV317-01:** Every decision is bound to an immutable, versioned decision context.
- **INV317-02:** Decision authority is explicit and cannot be inferred from system capability.
- **INV317-03:** Alternatives include defer, abstain or seek information where applicable.
- **INV317-04:** Facts, predictions, preferences, norms and policy constraints remain distinct.
- **INV317-05:** Consequences include relevant time horizons and affected parties.
- **INV317-06:** Decision graphs distinguish causal influence from information availability.
- **INV317-07:** Probability assignments require declared semantics and provenance.
- **INV317-08:** Unknown probability is not silently replaced by zero or a point estimate.
- **INV317-09:** Preference uncertainty is represented separately from outcome uncertainty.
- **INV317-10:** Preference elicitation preserves original responses and context.
- **INV317-11:** Preference consistency violations are reported, not silently normalized.
- **INV317-12:** Utility functions have an explicit domain and interpretation.
- **INV317-13:** Utility units are not assumed interpersonal or cardinal without justification.
- **INV317-14:** Monetary value is not identical to utility.
- **INV317-15:** Risk attitude is scoped to the elicited consequence domain.
- **INV317-16:** Expected utility is used only under its declared assumptions.
- **INV317-17:** Non-expected-utility models are not treated as universally superior.
- **INV317-18:** Reference points and framing are recorded where relevant.
- **INV317-19:** Joint risks preserve dependencies and interactions.
- **INV317-20:** Marginal risks are not aggregated under an unjustified independence assumption.
- **INV317-21:** MCDA preserves raw criterion values and transformation provenance.
- **INV317-22:** Criteria weights are preference parameters, not objective physical constants.
- **INV317-23:** Compensatory aggregation cannot override hard constraints.
- **INV317-24:** Outranking may preserve incomparability.
- **INV317-25:** Lexicographic priority tiers cannot be offset by lower tiers.
- **INV317-26:** Aggregate utility does not erase distributional or fairness impacts.
- **INV317-27:** Rights and safety constraints are feasibility gates.
- **INV317-28:** Risk scores expose component definitions and uncertainty.
- **INV317-29:** Catastrophic tail outcomes are not hidden by expected values.
- **INV317-30:** Risk appetite requires authorized ownership and scope.
- **INV317-31:** Different risk measures are not treated as interchangeable.
- **INV317-32:** Robustness claims specify scenarios, model families and uncertainty sets.
- **INV317-33:** Worst-case analysis does not imply the worst case is probable.
- **INV317-34:** Regret calculations use a declared hindsight benchmark.
- **INV317-35:** Adaptive decisions preserve future options and trigger semantics.
- **INV317-36:** Value of information includes the utility and preference model assumptions.
- **INV317-37:** Information acquisition cost and delay are included in VoI decisions.
- **INV317-38:** Value of computation is distinct from value of information.
- **INV317-39:** Prediction uncertainty and preference uncertainty are tested separately.
- **INV317-40:** Sensitivity analysis reports decision-switch thresholds.
- **INV317-41:** Conflicting stakeholder preferences remain attributable to their owners.
- **INV317-42:** Aggregation and negotiation rules are explicit and contestable.
- **INV317-43:** Preference drift is not automatically interpreted as irrationality.
- **INV317-44:** Counterfactual regret does not rewrite what was knowable at decision time.
- **INV317-45:** Decision rules under ambiguity disclose their normative assumptions.
- **INV317-46:** Model disagreement is not hidden by selecting a convenient model.
- **INV317-47:** Recommendation explanations are traceable to decision records.
- **INV317-48:** Conditional recommendations include expiry and reversal conditions.
- **INV317-49:** Abstention is a valid outcome, not a system failure.
- **INV317-50:** Decision records preserve original inputs and model versions.
- **INV317-51:** Realized outcomes do not overwrite forecast vintages or prior preferences.
- **INV317-52:** Process quality and outcome quality are evaluated separately.
- **INV317-53:** Recommendations do not grant authorization to execute actions.
- **INV317-54:** High-impact decisions require human governance and appeal routes.
- **INV317-55:** Core, Constitution and security policy are not self-modified by decision logic.

## 13. Проектные тестовые сценарии T317-01–T317-52

### T317-01 — Decision without identified owner is blocked.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Decision without identified owner is blocked. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-02 — Missing alternative set produces incomplete status.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Missing alternative set produces incomplete status. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-03 — Abstention option is retained in applicable decision contexts.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Abstention option is retained in applicable decision contexts. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-04 — Reported fact cannot be silently reclassified as preference.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Reported fact cannot be silently reclassified as preference. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-05 — Outcome horizon omission is detected.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Outcome horizon omission is detected. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-06 — Decision tree with reversed information timing is rejected.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Decision tree with reversed information timing is rejected. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-07 — Unknown probability is not encoded as zero.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Unknown probability is not encoded as zero. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-08 — Probability distribution with invalid mass is rejected.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Probability distribution with invalid mass is rejected. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-09 — Preference uncertainty remains distinct from predictive uncertainty.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Preference uncertainty remains distinct from predictive uncertainty. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-10 — Inconsistent pairwise preferences are surfaced.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Inconsistent pairwise preferences are surfaced. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-11 — Utility function outside declared domain is rejected.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Utility function outside declared domain is rejected. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-12 — Utility scale is not compared across people without mapping.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Utility scale is not compared across people without mapping. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-13 — Monetary payoff is not treated as universal utility.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Monetary payoff is not treated as universal utility. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-14 — Risk aversion elicited for finance is not reused for physical safety.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Risk aversion elicited for finance is not reused for physical safety. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-15 — Expected utility calculation reproduces a known test case.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Expected utility calculation reproduces a known test case. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-16 — Expected utility model assumption violation triggers model review.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Expected utility model assumption violation triggers model review. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-17 — Alternative prospect model produces separately labelled result.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Alternative prospect model produces separately labelled result. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-18 — Reference point change is logged and sensitivity-tested.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Reference point change is logged and sensitivity-tested. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-19 — Correlated risks are not evaluated as independent.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Correlated risks are not evaluated as independent. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-20 — Joint catastrophic outcome is visible in risk dossier.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Joint catastrophic outcome is visible in risk dossier. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-21 — MCDA retains raw criteria beside normalized values.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** MCDA retains raw criteria beside normalized values. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-22 — Changing criterion weight creates new preference version.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Changing criterion weight creates new preference version. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-23 — Hard constraint cannot be compensated by high utility.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Hard constraint cannot be compensated by high utility. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-24 — Outranking method can return incomparable alternatives.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Outranking method can return incomparable alternatives. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-25 — Lexicographic first-tier violation cannot be offset.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Lexicographic first-tier violation cannot be offset. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-26 — Aggregate score does not hide unequal harm distribution.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Aggregate score does not hide unequal harm distribution. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-27 — Rights constraint blocks otherwise high-scoring candidate.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Rights constraint blocks otherwise high-scoring candidate. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-28 — Risk report exposes likelihood and severity separately.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Risk report exposes likelihood and severity separately. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-29 — Tail-risk test reveals low-probability catastrophic loss.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Tail-risk test reveals low-probability catastrophic loss. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-30 — Unauthorized risk appetite threshold is rejected.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Unauthorized risk appetite threshold is rejected. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-31 — VaR and Expected Shortfall are not conflated.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** VaR and Expected Shortfall are not conflated. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-32 — Robust recommendation identifies tested scenario set.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Robust recommendation identifies tested scenario set. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-33 — Maximin result is labelled as a conservative rule outcome.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Maximin result is labelled as a conservative rule outcome. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-34 — Regret baseline and hindsight scope are explicit.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Regret baseline and hindsight scope are explicit. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-35 — Staged decision records option value and trigger.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Staged decision records option value and trigger. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-36 — Value of perfect information is nonnegative under stated assumptions.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Value of perfect information is nonnegative under stated assumptions. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-37 — Value of information calculation includes acquisition cost.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Value of information calculation includes acquisition cost. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-38 — Value of computation accounts for deadline and compute budget.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Value of computation accounts for deadline and compute budget. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-39 — Preference uncertainty sensitivity can outrank prediction sensitivity.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Preference uncertainty sensitivity can outrank prediction sensitivity. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-40 — Threshold analysis identifies decision-switch boundary.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Threshold analysis identifies decision-switch boundary. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-41 — Conflicting stakeholder preferences remain separately visible.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Conflicting stakeholder preferences remain separately visible. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-42 — Aggregation rule manipulation vulnerability is reported.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Aggregation rule manipulation vulnerability is reported. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-43 — Preference drift is distinguished from changed context.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Preference drift is distinguished from changed context. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-44 — Retrospective regret does not alter original information set.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Retrospective regret does not alter original information set. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-45 — Decision rule choice under ambiguity records normative rationale.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Decision rule choice under ambiguity records normative rationale. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-46 — Different models produce model disagreement report.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Different models produce model disagreement report. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-47 — Recommendation explanation cites decisive constraints and evidence.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Recommendation explanation cites decisive constraints and evidence. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-48 — Conditional recommendation expires when trigger condition is met.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Conditional recommendation expires when trigger condition is met. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-49 — Insufficient evidence produces abstention or escalation.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Insufficient evidence produces abstention or escalation. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-50 — Decision record can be replayed from immutable input snapshot.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Decision record can be replayed from immutable input snapshot. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-51 — Outcome monitoring preserves original forecast and decision record.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Outcome monitoring preserves original forecast and decision record. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

### T317-52 — Recommendation cannot invoke external executor without authorization.

**Подготовка:** зафиксировать DecisionContext, альтернативы, decision owner, preference version, uncertainty model, constraints, decision rule и исходный evidence snapshot.  
**Действие:** выполнить соответствующие процедуры AL317, сохраняя исходные ответы elicitation, расчёты, sensitivity и provenance.  
**Ожидаемый результат:** Recommendation cannot invoke external executor without authorization. Система выдаёт воспроизводимый статус, rationale и перечень неразрешённых вопросов.  
**Негативный контроль:** изменить authority, probability semantics, preference parameters, hard constraint или scenario set; прежняя рекомендация не должна считаться автоматически действительной.  
**Статус:** проектный тестовый сценарий; выполнение не заявляется.

## 14. Проектные типы данных

Определено 125 типов данных в 6 семействах.

### 14.1. Decision Context and Alternatives

- **DecisionContext:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionOwner:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionAuthority:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionScope:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionDeadline:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionAlternative:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AlternativeSet:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AlternativeSource:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionOption:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DeferOption:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AbstentionOption:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionConstraint:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionStakeholder:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AffectedParty:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ConsequenceSpace:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **Outcome:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **OutcomeDistribution:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TimeHorizon:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReversibilityProfile:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExternalityRecord:** типизированная сущность семейства «Decision Context and Alternatives» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 14.2. Preference and Utility Models

- **PreferenceStatement:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PreferenceProfile:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PreferenceVersion:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PreferenceElicitation:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **UtilityFunction:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **UtilityScale:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **UtilityDomain:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **UtilityParameter:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **UtilityCurve:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReferencePoint:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **IndifferenceJudgment:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PairwiseComparison:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SwingWeight:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CriteriaWeight:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PreferenceConstraint:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PreferenceRelation:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **IncomparabilityRecord:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RiskAttitudeModel:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RiskToleranceModel:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PreferenceDriftRecord:** типизированная сущность семейства «Preference and Utility Models» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 14.3. Uncertainty and Decision Analysis

- **UncertaintyRegister:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ProbabilityModel:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ProbabilityDistribution:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ScenarioModel:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ScenarioProbability:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AmbiguitySet:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelFamily:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ModelDisagreement:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AleatoryUncertainty:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **EpistemicUncertainty:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **PreferenceUncertainty:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **MeasurementUncertainty:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **UnknownUnknown:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionTree:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InfluenceDiagram:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ChanceNode:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionNode:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InformationSet:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ConditionalConsequence:** типизированная сущность семейства «Uncertainty and Decision Analysis» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 14.4. Risk, Fairness and Robustness

- **RiskRecord:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RiskSource:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExposureRecord:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **VulnerabilityRecord:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **LikelihoodEstimate:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SeverityEstimate:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RiskMeasure:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TailRiskRecord:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CatastrophicOutcome:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RiskAppetite:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RiskToleranceThreshold:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SafetyConstraint:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RightsConstraint:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **FairnessAssessment:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DistributionalImpact:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RobustnessProfile:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **StressScenario:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **WorstCaseLoss:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RegretMeasure:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AdaptiveStrategy:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **TriggerCondition:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReversalCondition:** типизированная сущность семейства «Risk, Fairness and Robustness» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 14.5. Multi-Criteria and Information Value

- **Criterion:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CriterionScale:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CriterionDirection:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CriterionThreshold:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CriterionTransformation:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AggregationModel:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **OutrankingRelation:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ConcordanceMeasure:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DiscordanceMeasure:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **VetoRule:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ParetoDecisionProfile:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **LexicographicRule:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **SocialChoiceRule:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **NegotiationRecord:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ValueOfInformation:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExpectedValueOfPerfectInformation:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ExpectedValueOfSampleInformation:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ValueOfComputation:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **InformationAcquisitionPlan:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionSensitivity:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ThresholdAnalysis:** типизированная сущность семейства «Multi-Criteria and Information Value» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

### 14.6. Governance, Evidence and Lifecycle

- **DecisionEvidence:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionProvenance:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionMethod:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionRule:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionRecommendation:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RecommendationRationale:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ConditionalRecommendation:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionRecord:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionSnapshot:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionReview:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **HumanApproval:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AppealRecord:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ConflictOfInterest:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DisclosureRecord:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionOutcome:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **OutcomeMonitoring:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ForecastVintage:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **CounterfactualRecord:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **RegretRecord:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **AuditTrail:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionExpiry:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **ReviewTrigger:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.
- **DecisionQualityReport:** типизированная сущность семейства «Governance, Evidence and Lifecycle» с устойчивым идентификатором, версией, scope, provenance и правилами жизненного цикла, соответствующими семантике типа.

## 15. Научные и инженерные основания

1. Gilboa, I. (2025). *Decision Under Uncertainty: State of the Science*. Annual Review of Economics 17, 1–30. DOI: 10.1146/annurev-economics-090924-041522. Обзор expected utility, decision under risk/uncertainty, ambiguity, prospect theory и альтернативных моделей; подчёркивает эмпирические ограничения универсального применения EUT. https://www.annualreviews.org/content/journals/10.1146/annurev-economics-090924-041522
2. Greco, S., Słowiński, R. & Wallenius, J. (2025). *Fifty years of multiple criteria decision analysis: From classical methods to robust ordinal regression*. European Journal of Operational Research 323(2), 351–377. DOI: 10.1016/j.ejor.2024.07.038. История и сравнительный анализ preference elicitation, aggregation and recommendation methods. https://doi.org/10.1016/j.ejor.2024.07.038
3. Hazen, G. (2025; online 2024). *On the Value of Information Across Decision Problems*. Decision Analysis 22(1), 1–13. DOI: 10.1287/deca.2024.0187. Анализ взаимосвязи value of information, expected utility, buying price and certainty equivalent при разных risk attitudes. https://doi.org/10.1287/deca.2024.0187
4. Gonzalez Sepulveda, J. M., Van Houtven, G., Reed, S. D., Webster, S. & Johnson, F. R. (2024). *The impact of violations of expected utility theory on choices in the face of multiple risks*. Journal of Choice Modelling 53, 100511. DOI: 10.1016/j.jocm.2024.100511. Показывает, что взаимодействия между рисками могут менять выводы о risk tolerance при нарушении предпосылок EUT. https://doi.org/10.1016/j.jocm.2024.100511
5. Peters, S., Tönsfeuerborn, M. & von Nitzsch, R. (2024). *Integrating Uncertainties in a Multi-Criteria Decision Analysis with the Entscheidungsnavi*. Mathematics 12(11), 1746. DOI: 10.3390/math12111746. Практическое представление forecast and parameter uncertainties в MCDA. https://doi.org/10.3390/math12111746
6. Lempert, R. J. (2019). *Robust Decision Making*. In Decision Making under Deep Uncertainty, pp. 23–51. DOI: 10.1007/978-3-030-05252-2_2. Robust Decision Making uses exploratory modeling and stress testing across plausible futures instead of relying exclusively on a single best forecast. https://doi.org/10.1007/978-3-030-05252-2_2
7. Thöns, S. et al. (2025). *On information value and decision analyses*. Structural Safety 113, 102481. DOI: 10.1016/j.strusafe.2024.102481. Рассматривает information value в decision analysis для built environment engineering. https://doi.org/10.1016/j.strusafe.2024.102481
8. Chergui, Z. & Jiménez-Martín, A. (2024). *On Ordinal Information-Based Weighting Methods and Comparison Analyses*. Information 15(9), 527. DOI: 10.3390/info15090527. Сравнивает методы извлечения weights из ordinal preference information и дополнительных суждений о различиях важности. https://doi.org/10.3390/info15090527
9. NIST CSRC. *Risk Analysis — Glossary*. Определение risk analysis как систематического изучения риска с применением дисциплинированных процессов, методов и инструментов. https://csrc.nist.gov/glossary/term/risk_analysis
10. Stanton, M. C. B. & Roelich, K. (2021). *Decision making under deep uncertainties: A review of the applicability of methods in practice*. Technological Forecasting and Social Change 171, 120939. DOI: 10.1016/j.techfore.2021.120939. Обзор практического применения DMDU и ограничений переноса методов в реальные институциональные и организационные контексты. https://doi.org/10.1016/j.techfore.2021.120939

### 15.1 Ограничения переноса

- Expected utility — нормативно-математическая модель при определённых аксиомах, а не универсальный эмпирический закон поведения.
- Обзоры MCDA описывают множество школ и процедур; единственного метода, оптимального для всех decision contexts, не существует.
- VoI зависит от utility function, risk attitude, probability model, information structure and decision timing; одно scalar metric нельзя автоматически переносить между подразделениями.
- Нарушение EUT может приводить к взаимодействию нескольких рисков; оценка одного риска изолированно может быть недостаточной.
- Robust Decision Making не устраняет глубокую неопределённость и не гарантирует универсально лучшего результата; выбор сценариев и допустимой робастности остаётся ответственностью decision owner.
- Риск-термины и score требуют предметной операционализации; единый числовой risk score не заменяет инженерную, правовую и safety экспертизу.
- Исследования обосновывают проектные требования, но не доказывают реализацию AL317 или качество решений IThink.

## 16. Интеграции и границы полномочий

- AL308 задаёт цели и намерения; AL317 помогает оценивать альтернативы, не меняя цель без явного пересмотра владельцем.
- AL315 предоставляет формальные доказательства и ограничения; AL316 — варианты оптимизации; AL317 добавляет preference, risk and consequence reasoning.
- AL301–304 обеспечивают модели мира и физической динамики; AL317 не превращает прогноз модели в установленный факт.
- AL310 оценивает исходы; AL311 управляет epistemic status and provenance; AL317 хранит decision rationale и preference version.
- AL300/306/307 обеспечивают metacognitive control, recovery, identity and audit continuity.
- AL309 остаётся отдельной границей авторизации внешних действий. Рекомендация AL317 не является execution grant.
- Высокорисковые, юридически значимые, финансово существенные, медицинские и физические решения требуют уполномоченного человеческого контроля и отраслевой экспертизы.

## 17. Безопасность, права и governance

Никакая utility aggregation не может отменять права, согласие, безопасность, privacy, закон или обязательные policy constraints. Preference elicitation должен быть прозрачным, добровольным и contestable. Система должна сообщать, чьи предпочтения использованы, чьи последствия учтены, какие группы могут нести непропорциональный ущерб и какие ограничения не прошли проверку.

Рекомендации сопровождаются условиями действия, сроком актуальности, триггерами пересмотра и возможностью оспаривания. Отсутствие ответа человека не является согласием. При недостатке данных, конфликте полномочий или непреодолимой несопоставимости система обязана abstain/escalate.

## 18. План зрелости

- **L1:** настоящая спецификация, процедуры, инварианты, проектные тесты, типы и научные основания.
- **L2:** canonical decision schema, alternative registry, preference provenance, uncertainty register and decision ledger.
- **L3:** deterministic consequence evaluation, preference consistency checks, MCDA methods and risk dossier.
- **L4:** VoI/VoC, robust decision analysis, sensitivity, fairness/distribution analysis and independent review.
- **L5:** adaptive decision support, monitored preference updates, cross-context governance and validated production integration.

Каждый переход требует реализации, code review, выполненных тестов, benchmark/validation reports, governance approval и rollback plan. Текущий документ не заявляет runtime implementation или выполненные тесты.

## 19. Сводная инвентаризация

- Процедуры: 50 (AL317.01–AL317.50).
- Архитектурные инварианты: 55 (INV317-01–INV317-55).
- Проектные тестовые сценарии: 52 (T317-01–T317-52).
- Проектные типы данных: 125 в 6 семействах.
- Статус L1; runtime, выполнение тестов, empirical calibration, decision outcome validation и независимая валидация IThink не заявляются.
