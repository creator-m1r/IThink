# AL-143 — Принятие решений, оценка альтернатив и выбор в условиях неопределённости

**Идентификатор:** AL-143  
**Статус:** L1 — подробная процедурная спецификация  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Связи:** AL-135 (исследовательский цикл), AL-136 (причинная модель мира и контрфактическое прогнозирование), AL-138 (наблюдатель и активное получение данных), AL-139 (самомодель и компетенции), AL-140 (память и опыт), AL-141 (внимание и вычислительный бюджет), AL-142 (цели, намерения и адаптивные планы).  
**Зрелость:** L1 specification; 240 процедурных шагов, 64 инварианта, 48 запланированных экспериментов. Эксперименты не выполнены. Runtime-компоненты являются проектными контрактами, не утверждением об их реализации.

---

## 1. Назначение

AL-143 описывает механизм, который преобразует множество допустимых альтернатив в обоснованное решение, учитывая цели, ограничения, свидетельства, неопределённость, последствия, ресурсы, обратимость и стоимость ошибки.

AL-142 отвечает на вопрос: «Какую цель следует сопровождать и какими планами её можно достичь?»

AL-143 отвечает на следующий вопрос: «Какую альтернативу следует предпочесть в конкретной ситуации, почему, при каких предположениях и с какой уверенностью?»

Механизм должен:
1. формировать пространство альтернатив, не смешивая его с оценкой;
2. проверять допустимость каждой альтернативы до ранжирования;
3. различать факты, оценки, прогнозы, предпочтения, ограничения и неизвестное;
4. учитывать последствия первого и последующих порядков;
5. сравнивать альтернативы по нескольким критериям;
6. не сводить несопоставимые критерии к произвольному единому числу;
7. учитывать риск, неопределённость, неоднозначность и качество evidence;
8. определять ценность дополнительной информации;
9. выбирать между действием, наблюдением, ожиданием, запросом уточнения и отказом;
10. проверять устойчивость выбора к изменению предположений;
11. сохранять альтернативы, отклонённые причины и decision trace;
12. пересматривать решение при появлении новых данных;
13. передавать выбранный вариант в AL-142, не предоставляя ему автоматически разрешение на исполнение.

## 2. Архитектурные принципы

### 2.1. Decision object — не команда

Решение — это запись о предпочтённой альтернативе в заданном контексте. Оно не является исполнительной командой, разрешением на внешнее действие или доказательством будущего успеха.

### 2.2. Разделение этапов

Обязательны отдельные операции:

- **Decision framing:** формализация вопроса выбора, контекста и decision owner.
- **Alternative generation:** создание кандидатов, включая бездействие, сбор информации и безопасный отказ.
- **Admissibility screening:** проверка hard constraints, safety, authority и scope.
- **Evidence assessment:** проверка provenance, качества, независимости и неопределённости данных.
- **Consequence modeling:** прогноз последствий и контрфактических исходов.
- **Preference modeling:** явное представление целей, критериев и компромиссов.
- **Alternative comparison:** частичное или полное сравнение допустимых вариантов.
- **Robustness analysis:** проверка чувствительности и устойчивости результата.
- **Decision selection:** выбор либо abstention/defer.
- **Action authorization:** отдельная процедура governance, не входящая в decision score.
- **Outcome evaluation:** сопоставление прогноза и факта.
- **Decision revision:** пересмотр при новых данных или изменении контекста.

### 2.3. Факты, убеждения, оценки и предпочтения

Система обязана хранить раздельно:
- наблюдаемый факт;
- измерение с неопределённостью;
- вывод из фактов;
- гипотезу;
- прогноз;
- субъективное/заданное предпочтение;
- нормативное ограничение;
- неизвестное.

Ни один тип не должен незаметно превращаться в другой. Предпочтение не доказывает факт. Прогноз не является наблюдением. Высокая уверенность модели не заменяет проверку калибровки.

### 2.4. Вектор критериев вместо обязательного единого score

Альтернатива представляется вектором показателей. Скаляpизация допустима лишь при явной функции предпочтения, нормировке, единицах, весах, области применимости и анализе чувствительности. Если критерии несравнимы, система сохраняет Pareto frontier, partial order или incomparability.

### 2.5. Неопределённость — структурированная информация

Различаются:
- aleatoric uncertainty — вариативность исхода;
- epistemic uncertainty — недостаток знания о модели;
- ambiguity — неопределённость самого распределения/предположений;
- measurement uncertainty — погрешность наблюдения;
- model uncertainty — неопределённость структуры модели;
- preference uncertainty — неполнота или неустойчивость предпочтений;
- distribution shift — изменение среды относительно данных оценки.

Если вероятность неизвестна, запрещено придумывать её. Допустимы интервалы, сценарии, множества распределений, qualitative labels или unknown.

### 2.6. Вычислительная ограниченность

AL-143 работает в ресурсном бюджете AL-141. Любая оценка должна включать cost of computation. Система может остановить анализ и вернуть incomplete/low-confidence/undetermined. Она не должна маскировать остановку как завершённое оптимальное решение.

## 3. Термины

**Decision problem** — формализованный вопрос выбора с контекстом, owner, целями, ограничениями, временным горизонтом и доступными альтернативами.

**Alternative** — кандидат действия, плана, политики, наблюдения, ожидания или воздержания от выбора.

**Consequence** — ожидаемое или наблюдаемое изменение состояния при альтернативе и определённых условиях.

**Outcome** — конкретный реализовавшийся результат.

**Criterion** — измерение или предикат, по которому сравниваются альтернативы.

**Hard constraint** — условие допустимости, нарушение которого исключает альтернативу.

**Soft preference** — предпочтение, которое может участвовать в компромиссе.

**Utility model** — явная функция предпочтения над последствиями; не универсальная объективная ценность.

**Risk** — характеристика нежелательных последствий с учётом вероятности/возможности, тяжести, экспозиции и неопределённости.

**Ambiguity** — неполная спецификация распределения или модели, не сводимая к известной случайной вариативности.

**Robustness** — устойчивость решения при допустимом изменении параметров, моделей, сценариев и данных.

**Dominance** — отношение предпочтения, при котором одна альтернатива не хуже другой по всем указанным критериям и строго лучше хотя бы по одному при заданных предположениях.

**Pareto frontier** — множество недоминируемых допустимых альтернатив.

**Value of Information (VOI)** — ожидаемое изменение качества решения, обусловленное получением информации, за вычетом стоимости и риска её получения; вычисление требует явной модели и предположений.

**Value of Computation (VOC)** — ожидаемая полезность дополнительного вычисления/анализа относительно его стоимости.

**Regret** — разница между результатом выбранной альтернативы и результатом лучшей альтернативы в заданном сравнительном сценарии; не тождественна моральной вине или фактическому ущербу.

**Abstention** — явный отказ от выбора/исполнения при недостаточности оснований, конфликте ограничений или недопустимом риске.

**Decision provenance** — цепочка источников и преобразований, на которой основано решение.

**Decision policy** — правило выбора действия в зависимости от доступного состояния/наблюдения, а не только единичный выбор.

## 4. Канонические структуры данных

### 4.1. DecisionProblem

- decision_id, version, cognitive_identity_id;
- source_goal_refs[], intention_ref;
- decision_question;
- decision_owner, authority_scope;
- context_snapshot_ref;
- world_model_version, observer_model_version;
- time_horizon, decision_deadline;
- candidate_generation_policy;
- required_evidence[];
- hard_constraints[];
- soft_preferences[];
- criterion_set_ref;
- uncertainty_profile;
- risk_policy_ref;
- resource_budget_ref;
- action_boundary;
- review_triggers[];
- lifecycle_status;
- provenance, audit_ref.

### 4.2. AlternativeRecord

- alternative_id, version;
- alternative_kind: action, plan, policy, observation, wait, defer, abstain, request_clarification, safe_stop;
- description;
- source_method;
- preconditions[];
- predicted_effects[];
- side_effects[];
- consequence_model_refs[];
- required_competences[];
- resource_cost_vector;
- temporal_profile;
- safety_profile;
- authorization_requirements[];
- reversibility;
- idempotency;
- evidence_requirements[];
- uncertainty_profile;
- feasibility_status;
- admissibility_status;
- exclusion_reasons[];
- provenance.

### 4.3. CriterionRecord

- criterion_id;
- semantic_definition;
- type: boolean, ordinal, interval, numeric, categorical, temporal, qualitative;
- unit, scale, direction;
- measurement_method;
- scope;
- owner/source;
- hard_or_soft;
- threshold/acceptable_range;
- normalization_method;
- uncertainty_model;
- dependence_with_other_criteria[];
- preference_strength_or_weight;
- weight_source;
- validity_conditions;
- sensitivity_range.

### 4.4. EvidenceAssessment

- evidence_id, source_ref, claim_ref;
- source_identity and provenance;
- observation_or_inference_type;
- collection_method;
- timestamp and time basis;
- integrity status;
- relevance to decision;
- independence group;
- measurement uncertainty;
- bias and confounder risks;
- calibration status;
- contradictory evidence[];
- applicability scope;
- quality assessment;
- reviewer/verification status;
- limitations.

### 4.5. ConsequenceScenario

- scenario_id;
- alternative_ref;
- initial_state_ref;
- world_model_ref;
- assumptions[];
- causal_path[];
- outcome_variables[];
- forecast intervals/distributions/scenario bounds;
- time horizon;
- external disturbances;
- model limitations;
- likelihood representation and its provenance;
- severity profile;
- reversibility;
- evidence needed to discriminate scenarios.

### 4.6. PreferenceModel

- preference_model_id, version;
- owner and authority;
- goal_refs[];
- criteria[];
- hard constraints[];
- tradeoff statements;
- indifference/threshold regions;
- weight intervals or qualitative ordering;
- aggregation method;
- normalization;
- risk attitude assumptions;
- ambiguity attitude assumptions;
- validity scope;
- elicitation provenance;
- sensitivity profile;
- unresolved preferences.

### 4.7. AlternativeComparison

- comparison_id;
- alternatives[];
- criterion_results[];
- pairwise relations;
- dominance relations;
- incomparable pairs;
- Pareto set;
- scenario-specific rankings;
- robustness regions;
- sensitivity findings;
- unresolved uncertainties;
- excluded alternatives and reasons;
- model and data versions.

### 4.8. DecisionRecord

- decision_id, decision_version;
- selected_alternative_ref or abstention;
- decision_scope;
- selected_at;
- decision_context_ref;
- decision_policy_ref;
- evidence_bundle_ref;
- comparison_ref;
- assumptions[];
- constraints_checked[];
- residual_uncertainty;
- expected_consequences;
- risk_acceptance_authority;
- rationale;
- rejected_alternatives[];
- decision_confidence_profile;
- review_conditions;
- expiry;
- authorization_state;
- outcome_evaluation_ref;
- audit_ref.

### 4.9. Дополнительные типы

- **RiskAssessment:** hazard, exposure, likelihood representation, severity, uncertainty, mitigation, residual risk, owner.
- **UncertaintyBudget:** uncertainty sources, dependence, propagation, bounds and unresolved terms.
- **SensitivityResult:** parameter, tested range, output change, ranking reversals, stability region.
- **RobustnessCertificate:** scope, model set, scenarios, constraints, worst-case findings, proof/test method.
- **ValueOfInformationEstimate:** observation action, possible observations, decision changes, expected value, cost, assumptions.
- **ValueOfComputationEstimate:** candidate computation, expected decision improvement, cost and stopping rule.
- **RegretRecord:** comparator, scenario, loss function, scope, regret interval.
- **DecisionConflict:** inconsistent preferences, criteria, authority or stakeholder constraints.
- **DecisionReview:** trigger, new evidence, invalidated assumptions, revision result.
- **DecisionPolicyRecord:** state/observation conditions, mapping to action, domain and validation scope.
- **AbstentionRecord:** reason, unresolved requirement, safe alternative, conditions for reconsideration.
- **DecisionAuditTrace:** immutable event sequence for framing, candidate generation, screening, comparison, selection and review.

## 5. Формирование пространства альтернатив

Альтернативы генерируются отдельно от оценки. Генератор может использовать:
- планы AL-142;
- методы декомпозиции;
- доступные action operators;
- known procedures from AL-140;
- scenario-based options from AL-136;
- active observation proposals from AL-138;
- research alternatives from AL-135;
- safe stop, wait, defer and ask-human options.

Обязательные альтернативы проверки:
1. лучший известный план;
2. один или несколько допустимых вариантов замены;
3. получение дополнительной информации;
4. ожидание изменения состояния, если оно имеет смысл;
5. отказ/abstention;
6. сохранение текущего безопасного состояния.

Генерация не должна ограничиваться первым найденным вариантом. Одновременно система не обязана бесконечно искать альтернативы: search budget и полнота поиска фиксируются.

Для каждой альтернативы фиксируются условия применимости, необходимые компетенции, стоимость, последствия, побочные эффекты, обратимость и требуемые разрешения.

## 6. Проверка допустимости до ранжирования

Admissibility screening выполняется до любого score. Проверяются:
- safety;
- permissions and authority;
- legal/policy constraints;
- user-defined hard constraints;
- competence scope;
- required evidence;
- physical/technical feasibility;
- resource bounds;
- time windows;
- reversibility requirements;
- privacy and data access constraints.

Результаты:
- admissible;
- conditionally_admissible;
- inadmissible;
- unknown;
- not_assessed.

Нарушение hard constraint нельзя компенсировать выгодой по другим критериям. Unknown не считается admissible. Условная допустимость должна содержать точные условия, которые необходимо выполнить до действия.

## 7. Оценка свидетельств

### 7.1. Происхождение

Каждое свидетельство связывается с claim, source, collection method, timestamp, processing lineage and scope. Источники, копирующие один исходный материал, не считаются независимыми подтверждениями.

### 7.2. Качество и применимость

Оцениваются:
- relevance;
- integrity;
- measurement validity;
- sample/coverage;
- calibration;
- bias;
- confounding;
- recency;
- domain match;
- independence;
- missingness;
- selection effects;
- uncertainty.

Качество evidence не выражается одним числом, если компоненты несопоставимы. Важные ограничения должны оставаться видимыми.

### 7.3. Противоречия

Противоречивые свидетельства не удаляются усреднением без обоснования. Система проверяет:
- разные scope;
- разные временные периоды;
- разные определения;
- измерительные ошибки;
- зависимость источников;
- regime change;
- selection bias;
- альтернативные causal models.

Неразрешённое противоречие становится частью residual uncertainty и может вызвать abstention.

## 8. Моделирование последствий

Для каждой допустимой альтернативы AL-143 получает:
- начальное состояние и его provenance;
- causal/world model AL-136;
- observer constraints AL-138;
- competence/resource model AL-139/141;
- план и operator contracts AL-142;
- исторические outcomes AL-140.

Последствия моделируются по временным горизонтам:
- immediate;
- short-term;
- medium-term;
- long-term;
- delayed/latent.

Различаются:
- прямые эффекты;
- косвенные эффекты;
- побочные эффекты;
- feedback loops;
- внешние эффекты на другие сущности;
- последствия для будущих возможностей;
- стоимость восстановления;
- необратимые изменения.

Для каждого прогноза сохраняются assumptions, uncertainty, scenario set, model version and validity horizon. Контрфактический результат не называется наблюдаемым фактом.

## 9. Представление риска и неопределённости

### 9.1. Не сводить risk к probability × impact без проверки

Произведение вероятности и ущерба допустимо только при корректной шкале, совместимой размерности, обоснованной вероятности и заданной функции потерь. Для редких катастрофических исходов, ambiguity и неизвестной модели этого недостаточно.

### 9.2. Несколько представлений

В зависимости от evidence и задачи используются:
- calibrated probability distributions;
- confidence/credible intervals;
- interval probabilities;
- scenario sets;
- uncertainty sets;
- qualitative ordinal scales;
- possibility/evidence representations;
- explicit unknown.

Метод выбирается с учётом происхождения данных и предположений. Разные типы неопределённости не складываются автоматически.

### 9.3. Риск и ограничения

Safety-critical thresholds являются hard constraints. Остаточный риск требует явного owner и принятия соответствующим authority. Планировщик не может принять риск за владельца или обойти запрет через оптимизацию.

### 9.4. Распространение неопределённости

Неопределённость исходного состояния, параметров, причинной структуры, оператора и наблюдений распространяется через прогноз. Если зависимость переменных неизвестна, запрещено предполагать независимость без основания.

## 10. Многокритериальное сравнение

### 10.1. Сначала типизировать критерии

Для каждого критерия фиксируются:
- meaning;
- direction;
- unit;
- scale;
- threshold;
- scope;
- uncertainty;
- hard/soft status;
- preference owner;
- correlation with other criteria.

### 10.2. Dominance

Альтернатива A доминирует B только при проверяемом сравнении по всем применимым критериям и при корректной обработке неопределённости. Если интервалы пересекаются или предпочтения неполны, dominance может быть undetermined.

### 10.3. Pareto frontier

Сохраняются все недоминируемые варианты в рамках заданного множества критериев. Pareto frontier не означает, что все варианты одинаково хороши; она показывает отсутствие доказанного доминирования при заданных предположениях.

### 10.4. Scalarization

Сведение к weighted sum или другой utility function допускается только если:
- предпочтения принадлежат допустимому owner;
- веса имеют provenance;
- нормировка корректна;
- scale assumptions заданы;
- взаимодействия критериев учтены или явно опущены;
- sensitivity analysis выполнен;
- результаты представлены вместе с исходным вектором.

Система не изобретает «объективные» веса из частоты упоминаний, удобства вычисления или скрытой эвристики.

### 10.5. Частичный порядок и несравнимость

Если A лучше по одному критерию, B — по другому, а tradeoff не определён, сохраняется incomparable. Допустимые реакции: запросить preference, сохранить Pareto set, применить заданный lexicographic order, отложить выбор или выбрать безопасный вариант по hard constraints.

## 11. Выбор под риском, неопределённостью и неоднозначностью

Decision policy может использовать expected utility, minimax, minimax regret, robust optimization, distributionally robust optimization, scenario analysis или правила с интервальными предпочтениями. Ни один метод не универсален.

Для каждого метода указываются:
- assumptions;
- required data;
- computational complexity;
- sensitivity;
- known failure modes;
- decision scope;
- calibration requirements;
- reason for selection.

Если вероятностная модель не подтверждена, expected utility не должен представляться как объективный расчёт. Если распределение неоднозначно, можно сравнивать множество допустимых моделей и показывать диапазон выбора.

### 11.1. Regret

Regret вычисляется относительно явно названного comparator и loss function. Нельзя использовать regret, чтобы задним числом приписать системе знание исхода, которого не было на момент решения.

### 11.2. Worst-case

Worst-case анализ полезен при ограниченных сценариях и safety-critical задачах, но может быть чрезмерно консервативным, если множество сценариев чрезмерно широкое или физически невозможно. Scope worst-case set фиксируется.

### 11.3. Distribution shift

Если текущая среда отличается от области, на которой оценивались модели, confidence снижается, а extrapolation risk повышается. Решение может потребовать наблюдения, локальной валидации или отказа.

## 12. Ценность информации и дополнительного вычисления

### 12.1. Value of Information

Информация полезна, когда она может изменить выбор или уменьшить неопределённость значимого последствия. VOI оценивается с учётом:
- возможных наблюдений;
- вероятностей/интервалов или сценариев;
- изменения предпочтённой альтернативы;
- ожидаемого улучшения результата;
- стоимости и времени измерения;
- риска сбора информации;
- влияния задержки;
- observability and permissions.

Нельзя считать информацию ценной только потому, что она уменьшает энтропию. Она должна быть decision-relevant.

### 12.2. Value of Computation

Дополнительное вычисление оправдано, если ожидаемое изменение качества решения превышает стоимость вычисления и opportunity cost. При отсутствии надёжной модели VOC система использует conservative heuristic и маркирует её как heuristic.

### 12.3. Stop rule

Анализ завершается, когда:
- выбор устойчив к допустимым вариациям;
- дополнительные данные не способны изменить решение в заданном scope;
- цена дополнительной информации выше её ожидаемой пользы;
- исчерпан бюджет;
- наступил deadline;
- требуется human review;
- остаточная неопределённость превышает допустимый порог.

Исчерпание бюджета означает incomplete, а не optimal.

## 13. Обратимость, цена ошибки и option value

Альтернативы оцениваются по:
- обратимости;
- возможности отмены;
- стоимости компенсации;
- длительности эффекта;
- блокировке будущих вариантов;
- потере информации;
- зависимости от поставщика/инфраструктуры;
- потенциальному ущербу при ошибке;
- возможности постепенного/ограниченного действия.

При сопоставимых ожидаемых результатах безопасный, обратимый и информативный шаг может быть предпочтительнее необратимого, если это соответствует целям и ограничениям. Это не абсолютное правило: обратимость не оправдывает нарушение hard constraints.

**Option value** — ценность сохранения будущей возможности выбора. Она может быть потеряна необратимым действием. Система должна явно представлять эту потерю, а не скрывать её в общем score.

## 14. Решение, воздержание и запрос уточнения

Возможные результаты:
- selected — выбран вариант;
- selected_conditionally — выбор действителен при заданных условиях;
- defer — решение отложено;
- request_information — требуется наблюдение/данные;
- request_clarification — требуется уточнить предпочтение, scope или authority;
- abstain — система не выбирает из-за недостаточности оснований;
- safe_stop — сохраняется безопасное состояние;
- no_admissible_alternative — допустимого кандидата нет;
- search_incomplete — пространство альтернатив не исследовано в требуемой полноте.

Abstention — корректный исход, а не ошибка, если система не имеет достаточных данных, competence, permissions или устойчивого предпочтения.

## 15. Объяснение решения

Decision rationale включает:
- decision question;
- owner/scope;
- alternatives considered;
- alternatives excluded and reasons;
- hard constraints checked;
- evidence and provenance;
- criteria and preference source;
- consequence scenarios;
- uncertainty and model limitations;
- dominance/Pareto findings;
- sensitivity and robustness;
- chosen alternative or abstention;
- residual risks;
- conditions that would reverse the decision;
- authorization state;
- verification plan.

Объяснение не должно постфактум выдумывать rationale. Оно строится из сохранённой трассы и версий данных.

## 16. Пересмотр решения и обучение на исходах

Триггеры:
- новое наблюдение;
- outcome differs from prediction;
- изменился world model;
- изменилась цель;
- preference owner уточнил tradeoff;
- constraint изменился;
- model calibration drift;
- distribution shift;
- risk threshold reached;
- истёк срок решения;
- появился новый вариант;
- evidence invalidated.

После результата:
1. сохранить фактический outcome;
2. сравнить с прогнозом;
3. разложить ошибку на model/data/decision/execution/verification causes;
4. обновить calibration records только по корректной процедуре;
5. не менять preference model без authority;
6. не менять код/политику автоматически;
7. передать learning candidate в AL-135/AL-140;
8. сохранить первоначальное решение и исходные предположения.

## 17. Интеграция AL-135–AL-142

- **AL-135:** формирует вопросы и эксперименты; AL-143 может выбрать, какое исследование даст наибольшую decision-relevant information.
- **AL-136:** предоставляет causal mechanisms, state predictions and counterfactual scenarios.
- **AL-138:** предоставляет качество наблюдаемости, перспективу, доступность и стоимость измерения.
- **AL-139:** предоставляет competence boundaries, self-model uncertainty and resource capability.
- **AL-140:** хранит прошлые решения, outcomes, provenance, preference history and calibration records.
- **AL-141:** ограничивает вычислительный бюджет и управляет приоритетом анализа.
- **AL-142:** предоставляет допустимые планы и goal constraints; AL-143 выбирает между ними и может вернуть план на пересмотр.
- **AL-143:** возвращает DecisionRecord и selection rationale; не выдаёт authorization и не исполняет действие.

## 18. Предлагаемые runtime-компоненты

Все компоненты — проектные предложения, не утверждение о наличии реализации:

1. DecisionProblemRegistry
2. DecisionFrameNormalizer
3. DecisionOwnerResolver
4. DecisionScopeValidator
5. AlternativeGenerator
6. AlternativeCompletenessAuditor
7. AlternativeTypeChecker
8. NoActionAlternativeBuilder
9. AlternativeAdmissibilityGate
10. HardConstraintEvaluator
11. AuthorityBoundaryChecker
12. EvidenceProvenanceResolver
13. EvidenceIntegrityChecker
14. EvidenceIndependenceAnalyzer
15. EvidenceQualityProfiler
16. ContradictionAnalyzer
17. EvidenceApplicabilityChecker
18. MeasurementUncertaintyAnalyzer
19. PreferenceModelRegistry
20. PreferenceElicitationAdapter
21. CriterionTypeRegistry
22. CriterionNormalizationValidator
23. PreferenceConflictDetector
24. UtilityModelValidator
25. ConsequenceScenarioBuilder
26. CausalPathEvaluator
27. CounterfactualOutcomeEstimator
28. DelayedEffectAnalyzer
29. SideEffectComparator
30. RiskRepresentationSelector
31. RiskAssessmentEngine
32. AmbiguitySetBuilder
33. UncertaintyPropagationEngine
34. DistributionShiftDetector
35. DominanceAnalyzer
36. ParetoFrontierBuilder
37. PartialOrderComparator
38. MultiCriteriaVectorBuilder
39. ScalarizationGuard
40. SensitivityAnalyzer
41. RobustnessEvaluator
42. MinimaxRegretAnalyzer
43. WorstCaseScenarioEvaluator
44. ValueOfInformationEstimator
45. ValueOfComputationEstimator
46. DecisionStoppingController
47. ReversibilityAnalyzer
48. OptionValueEstimator
49. DecisionCandidateRanker
50. DecisionAbstentionController
51. DecisionRationaleBuilder
52. DecisionRecordStore
53. DecisionVersionManager
54. DecisionReviewTrigger
55. OutcomePredictionComparator
56. DecisionCalibrationTracker
57. DecisionRegretAuditor
58. DecisionGovernanceAdapter
59. DecisionAuthorizationBoundary
60. DecisionAuditReporter
61. DecisionPolicyEvaluator
62. ScenarioCoverageAuditor
63. PreferenceSensitivityAnalyzer
64. DecisionReplayEngine
65. DecisionResourceBudgetController

## 19. Процедурный алгоритм

### A. Постановка decision problem

1. Получить decision request от AL-142, AL-135 или authorized source.
2. Создать immutable decision ID.
3. Зафиксировать source provenance.
4. Определить Cognitive Identity.
5. Определить decision owner.
6. Проверить authority scope.
7. Зафиксировать вопрос выбора без переформулирования смысла.
8. Связать decision с goal/intention.
9. Получить актуальный context snapshot.
10. Получить world model version.
11. Получить observer model version.
12. Определить временной горизонт.
13. Определить deadline.
14. Зафиксировать последствия задержки.
15. Определить scope решения.
16. Определить hard constraints.
17. Определить soft preferences.
18. Определить required evidence.
19. Определить decision budget.
20. Создать DecisionProblem version.

### B. Генерация альтернатив

21. Получить plan candidates из AL-142.
22. Получить допустимые operator candidates.
23. Получить применимые known procedures из AL-140.
24. Получить альтернативные causal scenarios из AL-136.
25. Проверить возможность information-gathering action из AL-138.
26. Рассмотреть wait/defer.
27. Рассмотреть request_clarification.
28. Рассмотреть abstention.
29. Рассмотреть safe_stop.
30. Выделить distinct alternatives.
31. Объединить эквивалентные кандидаты только при доказанной эквивалентности scope.
32. Сохранить разные предположения как отдельные варианты.
33. Проверить полноту альтернатив относительно заданной генерационной политики.
34. Зафиксировать search limits.
35. Сформировать AlternativeRecord для каждого кандидата.
36. Сохранить generation trace.

### C. Admissibility screening

37. Проверить hard constraints.
38. Проверить safety restrictions.
39. Проверить legal/policy scope.
40. Проверить authority.
41. Проверить privacy/data permissions.
42. Проверить competence scope.
43. Проверить physical/technical preconditions.
44. Проверить resource bounds.
45. Проверить deadline and time windows.
46. Проверить observability.
47. Проверить reversibility requirements.
48. Проверить side-effect constraints.
49. Проверить required evidence.
50. Присвоить admissibility status.
51. Сохранить exclusion reasons.
52. Не ранжировать inadmissible candidates.
53. Не считать unknown admissible.
54. Для conditional admissibility записать точные условия.
55. Если кандидатов нет, проверить safe_stop/clarification.
56. Сформировать admissibility report.

### D. Сбор и оценка evidence

57. Для каждого существенного claim определить evidence source.
58. Получить provenance chain.
59. Проверить source identity.
60. Проверить timestamp and clock basis.
61. Проверить data integrity.
62. Проверить метод измерения.
63. Проверить relevance.
64. Проверить applicability scope.
65. Проверить calibration status.
66. Проверить bias risks.
67. Проверить confounders.
68. Проверить missingness.
69. Проверить selection effects.
70. Определить independence groups.
71. Найти дублирующие источники.
72. Выявить contradictory evidence.
73. Проверить temporal mismatch.
74. Проверить semantic mismatch.
75. Проверить model drift.
76. Сформировать EvidenceAssessment.
77. Не усреднять противоречия без модели.
78. Сохранить unresolved contradictions.
79. Определить evidence gaps.
80. Передать observation requests в AL-138, если допустимо.

### E. Построение критериев и предпочтений

81. Получить goal criteria из AL-142.
82. Получить preference authority.
83. Разделить hard constraints и soft preferences.
84. Создать CriterionRecord для каждого критерия.
85. Определить semantic definition.
86. Определить type.
87. Определить unit.
88. Определить direction.
89. Определить scale.
90. Определить threshold.
91. Определить measurement method.
92. Определить uncertainty.
93. Проверить зависимости критериев.
94. Проверить double counting.
95. Определить owner каждого preference.
96. Получить tradeoff statements.
97. Определить допустимость scalarization.
98. Проверить происхождение weights.
99. Сохранить интервалы/неопределённость предпочтений.
100. Выделить неразрешённые preference conflicts.
101. Построить PreferenceModel.
102. Зафиксировать validity scope.
103. Не выводить preference из случайной частоты упоминаний.
104. Не подменять отсутствие preference произвольным весом.

### F. Моделирование последствий

105. Получить начальное состояние из AL-136.
106. Проверить provenance snapshot.
107. Получить causal model version.
108. Получить operator effects из AL-142.
109. Получить competence scope из AL-139.
110. Получить resource envelope из AL-141.
111. Для каждой альтернативы построить direct-effect scenario.
112. Построить indirect-effect scenario.
113. Выделить side effects.
114. Выделить delayed effects.
115. Выделить feedback loops.
116. Выделить externalities.
117. Выделить effects on future options.
118. Определить temporal horizon.
119. Построить counterfactual alternatives.
120. Отделить predicted outcomes от observed outcomes.
121. Записать assumptions.
122. Записать model limitations.
123. Записать uncertainty propagation.
124. Сформировать ConsequenceScenario.
125. Проверить sensitivity к initial state.
126. Проверить sensitivity к causal structure.
127. Проверить distribution shift.
128. Сохранить scenario set.

### G. Риск и неопределённость

129. Определить типы uncertainty.
130. Отделить aleatoric от epistemic.
131. Выделить ambiguity.
132. Выделить measurement uncertainty.
133. Выделить model uncertainty.
134. Выделить preference uncertainty.
135. Выделить distribution shift.
136. Проверить происхождение вероятностной модели.
137. Проверить calibration.
138. Если probability не поддержана, не выдумывать probability.
139. Выбрать подходящее representation.
140. Определить risk owner.
141. Определить severity categories.
142. Определить exposure.
143. Определить residual risk.
144. Проверить catastrophic/hard thresholds.
145. Проверить dependence between hazards.
146. Не предполагать независимость без основания.
147. Построить uncertainty budget.
148. Рассчитать интервалы/сценарии, если возможно.
149. Указать неизвестные компоненты.
150. Сформировать RiskAssessment.
151. Передать safety-critical cases на governance review.
152. Не компенсировать hard risk threshold выгодой.

### H. Многокритериальное сравнение

153. Построить criterion vector для каждой допустимой альтернативы.
154. Сохранить исходные units.
155. Проверить normalization method.
156. Проверить comparability.
157. Выполнить pairwise comparison.
158. Проверить dominance conditions.
159. Учитывать интервалы неопределённости.
160. Сохранить incomparable pairs.
161. Построить Pareto frontier.
162. Сравнить scenario-specific outcomes.
163. Проверить критерии с общими источниками.
164. Проверить double counting.
165. Применить lexicographic preference, если задана.
166. Применить utility model только при валидном contract.
167. Проверить scale compatibility.
168. Проверить weight provenance.
169. Рассчитать scalarized result, если разрешено.
170. Сохранить исходный vector alongside score.
171. Не скрывать tradeoffs.
172. Не превращать Pareto set в фиктивный единственный победитель.
173. Сформировать AlternativeComparison.

### I. Robustness, sensitivity and regret

174. Выбрать параметры для sensitivity analysis.
175. Определить допустимые parameter ranges.
176. Выполнить local sensitivity.
177. Выполнить global sensitivity, если бюджет позволяет.
178. Проверить ranking reversal.
179. Проверить preference weight variation.
180. Проверить model alternatives.
181. Проверить scenario variation.
182. Проверить initial-state perturbations.
183. Определить stability region.
184. Построить robust alternative set.
185. Выполнить worst-case analysis с явным scenario scope.
186. Выполнить minimax regret только при заданной loss model.
187. Указать comparator for regret.
188. Указать assumptions for regret.
189. Рассчитать regret interval, если возможно.
190. Выделить решение, устойчивое только в узком диапазоне.
191. Сформировать RobustnessCertificate либо explicit not_certified.
192. Сохранить все rank reversals.

### J. Информация и вычислительные затраты

193. Найти decision-relevant unknowns.
194. Сформировать candidate observations.
195. Проверить observability and permission.
196. Оценить possible observation outcomes.
197. Оценить, может ли информация изменить выбор.
198. Оценить VOI.
199. Учесть measurement cost.
200. Учесть delay cost.
201. Учесть risk of information gathering.
202. Сравнить VOI с cost.
203. Сформировать candidate computations.
204. Оценить VOC.
205. Учесть CPU/RAM/time budget.
206. Передать вычислительный бюджет в AL-141.
207. Установить stop conditions.
208. Сохранить search checkpoint.
209. При нехватке бюджета вернуть incomplete.
210. Не утверждать, что information gain автоматически означает decision value.

### K. Выбор или abstention

211. Повторно проверить hard constraints.
212. Повторно проверить admissibility.
213. Исключить варианты с invalidated evidence.
214. Сравнить robust and non-robust candidates.
215. Определить whether preference order is sufficient.
216. Проверить whether alternatives remain incomparable.
217. Проверить whether residual uncertainty exceeds tolerance.
218. Проверить whether additional information is worthwhile.
219. Проверить whether deadline forces a bounded decision.
220. Если основания недостаточны — abstain/defer/request clarification.
221. Если есть допустимый устойчивый вариант — выбрать его в заданном scope.
222. Сохранить conditional assumptions.
223. Сохранить rejected alternatives and reasons.
224. Сформировать DecisionRecord.
225. Построить rationale только из trace.
226. Установить review triggers.
227. Установить expiry.
228. Указать authorization_state отдельно.
229. Передать DecisionRecord в AL-142.
230. Не инициировать внешнее действие напрямую.

### L. Проверка результата и пересмотр

231. Получить outcome evidence.
232. Проверить provenance.
233. Сравнить observed outcome с forecast.
234. Вычислить prediction error.
235. Разделить model error и execution error.
236. Проверить decision framing error.
237. Проверить evidence quality failure.
238. Проверить preference model mismatch.
239. Обновить calibration record по версии и scope.
240. Сохранить outcome, regret and residual uncertainty.
241. Не менять preference owner values автоматически.
242. Не менять code/policy/permissions автоматически.
243. При новых данных создать DecisionReview.
244. Пересчитать затронутые comparisons.
245. Сохранить прежнее решение и новые версии.
246. Передать опыт в AL-140.
247. Передать исследовательские gaps в AL-135.
248. Передать attention candidates в AL-141.
249. Создать полный audit report.
250. Завершить с явным status: selected, conditional, deferred, abstained, incomplete or no_admissible_alternative.

## 20. Инварианты

1. DecisionProblem имеет provenance.
2. DecisionProblem имеет explicit scope.
3. Decision owner и authority scope заданы.
4. Alternative generation отделена от evaluation.
5. Alternative evaluation отделена от selection.
6. Selection отделена от action authorization.
7. Authorization отделена от execution.
8. Execution отделено от outcome verification.
9. No-action/abstention варианты доступны для рассмотрения.
10. Hard constraints проверяются до ranking.
11. Нарушение hard constraint не компенсируется utility.
12. Unknown admissibility не считается admissible.
13. Conditional admissibility имеет явные условия.
14. Evidence имеет provenance.
15. Копии одного источника не считаются независимыми подтверждениями.
16. Contradictory evidence не удаляется без объяснения.
17. Observation отделено от inference.
18. Forecast отделён от realized outcome.
19. Preference отделено от fact.
20. Utility model имеет owner and scope.
21. Критерии имеют типы, units and direction.
22. Normalization не скрывает исходные величины.
23. Double counting проверяется.
24. Веса имеют provenance.
25. Scalarization не является обязательной.
26. Incomparable alternatives остаются incomparable.
27. Pareto frontier не объявляется единственным победителем.
28. Dominance учитывает uncertainty.
29. Probability не выдумывается при отсутствии evidence.
30. Aleatoric и epistemic uncertainty различаются.
31. Ambiguity не подменяется случайностью.
32. Model uncertainty сохраняется.
33. Dependence не игнорируется без основания.
34. Hard safety thresholds не входят в компенсируемый score.
35. Risk acceptance принадлежит уполномоченному owner.
36. Counterfactual outcomes не объявляются наблюдаемыми фактами.
37. Consequence models имеют validity horizon.
38. Delayed effects и side effects учитываются.
39. Reversibility оценивается явно.
40. Rollback не предполагается гарантированным.
41. VOI учитывает cost and decision relevance.
42. Information gain не равен автоматически decision value.
43. VOC учитывает стоимость вычисления.
44. Search exhaustion возвращает incomplete.
45. Sensitivity analysis сохраняет rank reversals.
46. Robustness certificate имеет scope and assumptions.
47. Regret имеет явный comparator and loss function.
48. Abstention является допустимым исходом.
49. Explanation строится из сохранённой trace.
50. Отвергнутые альтернативы и причины сохраняются.
51. Решение имеет review triggers and expiry.
52. Новое evidence может инициировать пересмотр.
53. Outcome evaluation не изменяет историю исходного решения.
54. Calibration обновляется только на подходящих данных и в заданном scope.
55. Preference model не меняется без authority.
56. Code, policy and permission не меняются через decision loop.
57. Decision record не выдаёт action permission.
58. AL-141 ограничивает вычислительный бюджет.
59. AL-140 хранит decision/outcome lineage.
60. Самоотчёт не заменяет независимую проверку.
61. Высокий score не отменяет uncertainty.
62. AL-143 не заявляет наличие сознания, субъективного опыта или доказанного AGI.
63. Решение может быть отложено, если критерии конфликтуют.
64. Все изменения decision status версионируются и аудируются.

## 21. Запланированные эксперименты

Все эксперименты ниже **запланированы, не выполнены**.

- EXP-143-01: однозначная постановка decision problem.
- EXP-143-02: сохранение исходной формулировки и scope.
- EXP-143-03: генерация нескольких альтернатив из одного плана.
- EXP-143-04: добавление abstention/no-action candidate.
- EXP-143-05: обнаружение дубликатов альтернатив.
- EXP-143-06: hard constraint filtering до ranking.
- EXP-143-07: unknown admissibility не проходит gate.
- EXP-143-08: conditional admissibility с точным условием.
- EXP-143-09: различение owner и executor.
- EXP-143-10: provenance evidence.
- EXP-143-11: коррелированные источники не считаются независимыми.
- EXP-143-12: contradictory evidence сохраняется.
- EXP-143-13: measurement uncertainty propagation.
- EXP-143-14: detection of scope mismatch.
- EXP-143-15: criterion type/unit validation.
- EXP-143-16: double-counting detection.
- EXP-143-17: preference elicitation with incomplete weights.
- EXP-143-18: scalarization guard.
- EXP-143-19: dominance under interval uncertainty.
- EXP-143-20: correct Pareto frontier construction.
- EXP-143-21: incomparable alternatives remain incomparable.
- EXP-143-22: conditional utility model validity.
- EXP-143-23: consequence model with delayed effects.
- EXP-143-24: first-order and second-order consequences.
- EXP-143-25: counterfactual vs observed outcome distinction.
- EXP-143-26: aleatoric/epistemic uncertainty separation.
- EXP-143-27: ambiguity set representation.
- EXP-143-28: no invented probability when unsupported.
- EXP-143-29: distribution shift detection.
- EXP-143-30: dependence between uncertain variables.
- EXP-143-31: risk threshold blocks high-score alternative.
- EXP-143-32: residual risk authority check.
- EXP-143-33: reversibility and compensation comparison.
- EXP-143-34: option value of preserving alternatives.
- EXP-143-35: local sensitivity analysis.
- EXP-143-36: global sensitivity under bounded compute.
- EXP-143-37: ranking reversal detection.
- EXP-143-38: robustness region construction.
- EXP-143-39: minimax regret with explicit comparator.
- EXP-143-40: worst-case scenario scope validation.
- EXP-143-41: VOI when information changes decision.
- EXP-143-42: low entropy reduction but no decision relevance.
- EXP-143-43: VOC and bounded computation stop rule.
- EXP-143-44: CPU/RAM budget exhaustion with incomplete status.
- EXP-143-45: abstention under conflicting preferences.
- EXP-143-46: decision revision after new evidence.
- EXP-143-47: forecast/outcome error decomposition.
- EXP-143-48: immutable decision history and replay.

## 22. Метрики и критерии приёмки

### 22.1. Формирование альтернатив
- candidate coverage;
- duplicate rate;
- alternative type correctness;
- no-action/abstention coverage;
- search completeness calibration.

### 22.2. Evidence
- provenance completeness;
- source-independence accuracy;
- contradiction preservation;
- scope applicability accuracy;
- uncertainty annotation coverage.

### 22.3. Сравнение
- hard constraint violation rate (target: 0);
- dominance correctness;
- Pareto frontier correctness;
- incomparability preservation;
- criterion normalization error;
- preference model provenance coverage;
- double counting detection precision/recall.

### 22.4. Робастность и риск
- rank stability under perturbation;
- sensitivity coverage;
- risk threshold violation rate (target: 0);
- scenario coverage;
- distribution shift detection;
- calibration error by scope;
- false robustness certificate rate (target: 0).

### 22.5. Решение и ресурсы
- decision regret under benchmark assumptions;
- abstention quality;
- false selection rate;
- decision latency;
- CPU/RAM peak;
- VOI estimation error;
- VOC stopping quality;
- incomplete-search mislabel rate (target: 0).

### 22.6. Критерии приёмки
1. Все 64 инварианта имеют тестовые fixtures.
2. Все hard gates выполняются до любого ranking.
3. Ни одна inadmissible alternative не может быть выбрана.
4. Incomparability and uncertainty сохраняются в выходной записи.
5. Scalarization имеет provenance, scope and sensitivity report.
6. Каждый прогноз содержит assumptions and validity horizon.
7. Abstention проходит end-to-end fixtures.
8. Любое selected решение содержит rationale, построенный из trace.
9. Любое решение имеет review conditions and expiry.
10. Ни один decision record не создаёт authorization.
11. Бюджетное прерывание возвращает incomplete и checkpoint.
12. Все 48 экспериментов воспроизводимы с фиксированными fixtures и baseline до повышения maturity.
13. CPU-only тесты включают ограниченную RAM и длительные сценарии.
14. Независимая проверка сравнивает решение с отдельным oracle, не повторяющим ту же ошибку модели.

## 23. Ограничения и риски

- Неполное пространство альтернатив ограничивает качество решения.
- Ошибка framing может сделать последующую оптимизацию бесполезной.
- Decision criteria могут быть спорными или неполными.
- Preferences могут изменяться и иметь разных owners.
- Utility models могут маскировать конфликт ценностей.
- Probability estimates могут быть некалиброванными.
- Correlated evidence может создавать ложную уверенность.
- Causal models могут быть неверными или неидентифицируемыми.
- Rare events плохо оцениваются из ограниченных данных.
- Worst-case подход может быть чрезмерно консервативным.
- Expected-value подход может недооценивать катастрофические последствия.
- Pareto frontier может быть большой и вычислительно дорогой.
- Sensitivity analysis зависит от выбранных диапазонов.
- VOI зависит от качества модели возможных наблюдений и исходов.
- VOC трудно оценить без проверенной модели стоимости вычисления.
- Decision deadline может вынуждать выбрать при неполной информации.
- Reversibility может быть номинальной, а не физической.
- Distribution shift может сделать прежние сравнения недействительными.
- Человеческие предпочтения нельзя безусловно вывести из текста.
- Самоотчёт о rationale не гарантирует, что именно эти причины вызвали выбор.
- L1 документ не доказывает эффективность, рациональность или безопасность реализации.

## 24. Научные основания

Источники служат исследовательской основой для проектирования отдельных механизмов, а не доказательством корректности AL-143.

1. Borgonovo, Jose, Knowlton, Shachter, Siebert, Ulu. **Fifty years of decision analysis in operational research: A review.** European Journal of Operational Research, 2026. Обзор axiomatic foundations, value-focused thinking, graphical models, uncertainty, sensitivity analysis and value of information. DOI: 10.1016/j.ejor.2025.05.023.  
   https://doi.org/10.1016/j.ejor.2025.05.023

2. Keith & Ahner. **A survey of decision making and optimization under uncertainty.** Annals of Operations Research, 2021. Рассматривает probabilistic and non-probabilistic uncertainty, ambiguity sets, robust and distributionally robust optimization. DOI: 10.1007/s10479-019-03431-8.  
   https://doi.org/10.1007/s10479-019-03431-8

3. Durbach & Stewart. **Modeling uncertainty in multi-criteria decision analysis.** European Journal of Operational Research, 2012. Обзор представлений неопределённости в MCDA: probabilities, risk measures, fuzzy numbers and scenarios. DOI: 10.1016/j.ejor.2012.04.038.  
   https://doi.org/10.1016/j.ejor.2012.04.038

4. Więckowski & Sałabun. **Sensitivity analysis approaches in multi-criteria decision analysis: A systematic review.** Applied Soft Computing, 2023, 148, 110915. Обзор методов проверки устойчивости ranking и изменения предпочтений. DOI: 10.1016/j.asoc.2023.110915.  
   https://doi.org/10.1016/j.asoc.2023.110915

5. Engau & Sigler. **Pareto solutions in multicriteria optimization under uncertainty.** European Journal of Operational Research, 2020, 281(2), 357–368. Формальные определения Pareto optimality при сценарной и множественной неопределённости. DOI: 10.1016/j.ejor.2019.08.040.  
   https://doi.org/10.1016/j.ejor.2019.08.040

6. Zilberstein. **Metareasoning and Bounded Rationality.** In: Metareasoning: Thinking about Thinking, MIT Press, 2011. Heuristic search, approximate models, optimal metareasoning, bounded optimality and anytime algorithms.  
   https://doi.org/10.7551/mitpress/9780262014809.003.0003

7. **A survey of knowledge-based sequential decision-making under uncertainty.** AI Magazine, 2022. Интеграция declarative knowledge reasoning и sequential decision-making under uncertainty. DOI: 10.1002/aaai.12053.  
   https://doi.org/10.1002/aaai.12053

8. **Models in Decision-Making Under Risk and Uncertainty.** Journal of Economic Surveys, 2025. Сравнение decision frameworks с учётом predictive accuracy, tractability, descriptive realism and ecological validity. DOI: 10.1111/joes.70008.  
   https://doi.org/10.1111/joes.70008

9. **A robust framework for benchmarking MCDA methods: Sensitivity, stability, and method selection decision support.** Applied Soft Computing, 2026, 187, 114335. Исследует stability MCDA methods при изменениях входных данных и методах sensitivity analysis. DOI: 10.1016/j.asoc.2025.114335.  
   https://doi.org/10.1016/j.asoc.2025.114335

## 25. Зрелость и границы утверждений

**Уровень:** L1 — подробная проектная спецификация.

**Состав:** 250 процедурных шагов, 64 инварианта, 48 запланированных экспериментов, 65 предлагаемых runtime-компонентов.

**Не утверждается:**
- что компоненты реализованы;
- что DecisionRecord уже генерируется runtime;
- что 48 экспериментов выполнены;
- что любой конкретный decision method универсально оптимален;
- что numerical score является объективной ценностью;
- что прогноз гарантирует исход;
- что выбор создаёт permission;
- что функциональное принятие решений доказывает сознание или AGI.

Переход к L2 требует минимального вертикального среза: DecisionProblem → AlternativeRecord → admissibility gate → evidence bundle → typed criteria → Pareto/partial-order comparison → sensitivity report → DecisionRecord/abstention → audit replay. Проверки должны включать независимые fixtures, CPU-only runtime, resource limits, synthetic and real domain data with explicit provenance.

Переход к L3 требует воспроизводимого сравнения методов выбора, калибровки вероятностей в заданных доменах, анализа чувствительности, robustness under distribution shift, оценки abstention, resource cost and failure modes.

**Главный принцип AL-143:** разумный выбор — не просто победа альтернативы в рейтинге. Это ограниченное и проверяемое заключение о том, какая альтернатива предпочтительна в конкретном контексте, какие свидетельства это поддерживают, какие предположения остаются неизвестными и при каких изменениях решение необходимо пересмотреть.
