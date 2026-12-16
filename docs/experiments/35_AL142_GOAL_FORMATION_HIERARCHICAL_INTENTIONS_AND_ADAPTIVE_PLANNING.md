# AL-142 — Формирование целей, иерархия намерений и адаптивное планирование

**Идентификатор:** AL-142  
**Статус:** L1 — подробная процедурная спецификация  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Связи:** AL-135 (исследовательский цикл), AL-136 (причинная модель мира и контрфактическое прогнозирование), AL-138 (наблюдатель и активное получение данных), AL-139 (самомодель и компетенции), AL-140 (память и перспективные намерения), AL-141 (внимание, рабочая память и вычислительный бюджет).  
**Зрелость:** спецификация; 210 процедурных стадий, 60 инвариантов, 44 запланированных эксперимента. Эксперименты не выполнены. Runtime-компоненты ниже — проектные контракты, а не утверждение об их наличии в исходном коде.

---

## 1. Назначение

AL-142 определяет, как единая Cognitive Identity преобразует входную задачу, выявленную потребность или допустимую возможность в формализованную цель, выбирает её среди конкурирующих намерений, декомпозирует на подцели, строит план, контролирует достижимость и пересматривает план при изменении мира.

Механизм должен отвечать на вопросы:

1. Какое состояние требуется получить или сохранить?
2. Почему это состояние является целью и из какого источника возникло намерение?
3. Какие критерии однозначно отличают достижение от недостижения?
4. Какие ограничения, зависимости и сроки действуют?
5. Какие подцели и действия необходимы?
6. Достижим ли план с учётом наблюдаемого мира, неизвестности, компетенций и ресурсов?
7. Какие альтернативные планы существуют и чем они отличаются?
8. При каких событиях план следует приостановить, восстановить, перестроить или отменить?
9. Кто или какой governance-механизм разрешил внешнее действие?
10. Какими независимыми свидетельствами подтверждено завершение?

AL-142 рассматривает целеполагание как отдельный вычислительный процесс. Цель не тождественна команде, план не тождественен исполнению, намерение не тождественно разрешению, а успешное выполнение отдельных действий не доказывает достижение конечного состояния.

## 2. Основные архитектурные положения

### 2.1. Единая идентичность

Все цели, планы, намерения, подцели и действия принадлежат одной Cognitive Identity. Декомпозиция не создаёт независимых субъектов или автономных агентов. Подсистемы могут предлагать оценки и планы, но их результаты объединяются в общий versioned state с происхождением, ограничениями и журналом решений.

### 2.2. Разделение четырёх полномочий

Обязательны четыре раздельные операции:

- **Goal formation:** предложение желаемого состояния и критериев.
- **Goal selection:** выбор допустимой цели для текущего приоритета.
- **Action authorization:** отдельная проверка права выполнить конкретное действие.
- **Result verification:** независимая проверка фактического результата.

Ни одна операция не наследует полномочия следующей. Выбранная цель не даёт разрешения на действие. Сформированный план не является командой исполнительному устройству. Наличие технической возможности не означает permission.

### 2.3. Декларативная цель и процедурный план

Цель описывает желаемое состояние через предикаты, ограничения и критерии завершения. План описывает способ достижения цели. Несколько разных планов могут реализовать одну цель; один план может обслуживать несколько совместимых целей только при явной проверке общих предпосылок и побочных эффектов.

### 2.4. Иерархия и граф зависимостей

Дерево подцелей не всегда достаточно. Реальная задача может иметь общие подцели, альтернативные ветви, циклические зависимости, временные ограничения и ресурсы, разделяемые несколькими задачами. Поэтому AL-142 использует:
- иерархию parent/child для декомпозиции;
- ориентированный граф зависимостей для порядка выполнения;
- граф конфликтов для несовместимых целей;
- временную сеть для интервалов и дедлайнов;
- граф причинных предположений для ожидаемых эффектов.

### 2.5. Ограниченность вычислений

Планировщик работает в бюджете AL-141. Неполный поиск не объявляется полным. Тайм-аут, нехватка памяти, отсутствие модели действия, неизвестная компетенция и доказанная недостижимость имеют разные статусы.

## 3. Термины и определения

**Goal** — версионируемое описание желаемого состояния или поддерживаемого условия с явным scope и критериями проверки.

**Need** — обнаруженный разрыв между текущим и требуемым состоянием; сам по себе ещё не цель.

**Desire** — кандидат желаемого состояния до принятия обязательства.

**Intention** — принятая к сопровождению цель или обязательство с условиями сохранения, пересмотра и завершения.

**Task** — единица работы, подлежащая декомпозиции или непосредственному исполнению.

**Method** — схема декомпозиции абстрактной задачи в подзадачи с предусловиями и ограничениями.

**Operator / Action** — типизированное действие с предусловиями, эффектами, длительностью, стоимостью, ресурсами, рисками и требованиями допуска.

**Plan** — частично или полностью упорядоченная структура задач и действий, рассчитанная на достижение критериев цели.

**Plan candidate** — альтернативный вариант плана с явными предположениями, оценкой стоимости, рисков и области применимости.

**Feasibility** — оценка выполнимости плана в заданной модели, горизонте, ресурсах и пределах компетенции; не гарантия фактического успеха.

**Contingency** — заранее описанная ветвь реакции на ожидаемый класс отклонения или неопределённый исход.

**Plan repair** — локальное изменение плана с сохранением допустимых частей и повторной проверкой зависимостей.

**Replanning** — построение нового плана на основе обновлённого состояния, если локальное исправление недостаточно.

**Commitment policy** — правила, определяющие, когда намерение сохраняется, приостанавливается, заменяется или отменяется.

**Goal conflict** — несовместимость целей, ограничений, сроков, ресурсов или ожидаемых эффектов в конкретном scope.

**Goal satisfaction** — проверенное выполнение критериев цели в заданном scope и временном интервале.

**Goal maintenance** — обязанность поддерживать предикат в течение временного интервала, а не однократно достичь его.

**Goal expiration** — потеря актуальности цели из-за срока, изменения контекста или завершения исходного события.

**Action authorization** — решение уполномоченного policy/governance слоя о допустимости конкретного действия с заданными параметрами.

**Execution evidence** — журнал фактического исполнения, телеметрия, измерение или внешний подтверждающий источник.

## 4. Канонические структуры данных

### 4.1. GoalRecord

- goal_id, version, cognitive_identity_id;
- source_type: user_request, system_obligation, detected_gap, research_question, maintenance, recovery, authorized_external_event;
- source_ref, provenance, created_at;
- desired_state_predicates[];
- success_criteria[];
- failure_criteria[];
- scope, domain, validity_interval;
- priority_class, utility_model_ref;
- hard_constraints[];
- soft_preferences[];
- deadline, earliest_start, latest_finish;
- parent_goal_id, child_goal_ids[];
- dependency_ids[], conflict_ids[];
- uncertainty_profile;
- evidence_requirements[];
- verification_method_ref;
- required_competence_ids[];
- resource_envelope_ref;
- permission_scope_ref;
- lifecycle_status;
- review_condition;
- supersedes_goal_id;
- audit_ref.

### 4.2. GoalCandidate

- candidate_id;
- originating_need_or_event;
- candidate_goal_ref;
- expected_benefit;
- evidence_for_need;
- evidence_against_need;
- novelty_and_duplicate_check;
- stakeholder_or_owner;
- scope_completeness;
- uncertainty;
- feasibility_precheck;
- risk_of_omission;
- estimated_resource_cost;
- policy_result;
- candidate_status.

### 4.3. IntentionRecord

- intention_id, goal_id, goal_version;
- adopted_at, commitment_policy_id;
- persistence_conditions[];
- reconsideration_conditions[];
- interruption_conditions[];
- cancellation_conditions[];
- trigger_conditions[];
- due_time;
- responsible_cognitive_identity;
- dependency_state;
- associated_plan_ids[];
- prospective_memory_ref;
- lifecycle_status;
- last_reviewed_at;
- review_due_at;
- completion_evidence_ref.

### 4.4. TaskNode

- task_id, abstraction_level;
- task_kind: abstract, compound, primitive, observation, verification, wait, recovery;
- parent_task_id, child_task_ids[];
- input_contract, output_contract;
- preconditions[];
- expected_effects[];
- invariants[];
- ordering_constraints[];
- resource_requirements[];
- duration_model;
- competence_requirements[];
- risk_class;
- reversibility_class;
- authorization_class;
- completion_test;
- failure_modes[];
- status.

### 4.5. ActionOperator

- operator_id, version;
- typed_parameters;
- applicability_conditions[];
- preconditions[];
- positive_effects[];
- negative_effects[];
- conditional_effects[];
- observations_produced[];
- duration_interval;
- resource_cost_vector;
- competence_contract;
- side_effects[];
- idempotency_class;
- reversibility_and_compensation;
- safety_constraints[];
- authorization_requirements[];
- uncertainty_model;
- execution_adapter_ref;
- verification_contract;
- provenance_and_validation_status.

### 4.6. PlanGraph

- plan_id, version, goal_ref;
- initial_state_snapshot_ref;
- world_model_version;
- observer_model_version;
- node_ids[];
- precedence_edges[];
- causal_links[];
- resource_constraints[];
- temporal_constraints[];
- threat_links[];
- alternative_branches[];
- contingency_rules[];
- assumptions[];
- expected_outcomes[];
- predicted_cost;
- risk_profile;
- feasibility_status;
- search_completeness;
- plan_quality_vector;
- authorization_state;
- execution_state;
- repair_history[];
- audit_ref.

### 4.7. PlanCandidate

- candidate_plan_id;
- plan_graph_ref;
- generation_method;
- assumptions;
- expected_goal_coverage;
- expected_success_probability_or_interval;
- cost_vector;
- worst_case_cost;
- resource_peak;
- risk_vector;
- reversibility;
- deadline_margin;
- robustness_to_state_change;
- observability_requirements;
- verification_cost;
- search_status;
- selection_rationale.

### 4.8. Дополнительные типы

- **GoalConflictRecord:** конфликтующие цели, конфликтующий предикат/ресурс/время, scope, severity, resolution status.
- **GoalDependency:** зависимость, тип, источник и условие разблокировки.
- **GoalDecompositionMethod:** абстрактная задача, применимость метода, подзадачи, ordering constraints.
- **TemporalConstraint:** before, after, during, overlap, deadline, duration, interval bounds.
- **ResourceReservation:** ресурс, объём, временной интервал, владелец, освобождение.
- **FeasibilityReport:** проверенные ограничения, неизвестные величины, результат и границы применимости.
- **PlanExecutionMonitor:** ожидаемые и наблюдаемые эффекты, отклонения и состояние.
- **PlanRepairRecord:** исходный план, затронутые узлы, сохранённые части, новый план и проверка.
- **ContingencyPolicy:** trigger, condition, safe response, recovery path, authorization.
- **GoalReviewRecord:** причины продолжения, пересмотра, приостановки или отмены.
- **CommitmentPolicy:** критерии persistence, reconsideration and release.
- **GoalEvidenceBundle:** источники, измерения, provenance, независимость и критерии проверки.
- **PlanningBudget:** CPU, RAM, wall time, search expansions, memory footprint and interruption policy.
- **PlanningAuditRecord:** полная трасса формирования, выбора, построения и пересмотра.

## 5. Жизненный цикл цели и намерения

### 5.1. Статусы GoalRecord

- proposed — сформирована как кандидат;
- under_review — проверяются смысл, scope, доказательства и ограничения;
- accepted — признана допустимой целью, но не обязательно выбрана;
- active — выбрана для текущего сопровождения;
- blocked — выполнение невозможно до устранения зависимости;
- suspended — временно приостановлена;
- achieved — критерии подтверждены evidence;
- failed — критерии не достигнуты и допустимый путь исчерпан либо завершение признано невозможным в заданном scope;
- cancelled — отменена уполномоченным источником;
- expired — утратила временную актуальность;
- superseded — заменена новой версией/целью;
- rejected — отклонена с сохранением причины.

Статусы не сводятся к одному булевому флагу. Для каждой смены сохраняются actor, time, reason, evidence and previous version.

### 5.2. Статусы IntentionRecord

proposed, adopted, active, waiting, blocked, suspended, reconsideration_required, completed, failed, released, cancelled, expired, superseded.

Намерение может оставаться adopted, пока временно blocked. Сохранение намерения не означает непрерывное выделение вычислительных ресурсов: AL-141 управляет вниманием, AL-140 — записью и восстановлением обязательства.

### 5.3. Commitment policy

Используются три независимые политики:

1. **Open commitment:** продолжать, пока цель актуальна и допустима; регулярно пересматривать предположения.
2. **Limited commitment:** сохранять до срока, лимита стоимости, числа неудач или события пересмотра.
3. **Condition-bound commitment:** сохранять только пока истинны заданные условия.

Ни одна политика не разрешает игнорировать новые факты, safety, permission, изменившийся scope или отмену со стороны уполномоченного владельца.

## 6. Формирование цели

### 6.1. Источники кандидатов

- явный запрос пользователя;
- системное обязательство;
- обнаруженный разрыв в состоянии;
- результат анализа причинной модели;
- нерешённый вопрос исследовательского цикла AL-135;
- просроченное или приближающееся намерение AL-140;
- задача обслуживания/восстановления;
- разрешённое внешнее событие.

Самостоятельно обнаруженная возможность не даёт права вмешиваться во внешнюю среду. Она может породить предложение, которое проходит review и authorization.

### 6.2. Нормализация

Кандидат переводится в формальную запись:
- desired state;
- субъект и объект состояния;
- scope;
- временной интервал;
- success/failure criteria;
- constraints;
- provenance;
- uncertainty;
- evidence needed;
- owner/authority;
- review/expiry conditions.

Если исходная формулировка неоднозначна, система сохраняет неоднозначность и формирует альтернативные интерпретации. Запрещено незаметно подменять цель более удобной.

### 6.3. Goal vs proxy

Показатель, используемый для оптимизации, не подменяет исходную цель. Для каждого proxy фиксируются связь с конечным критерием, возможные Goodhart effects, условия недействительности и независимая проверка. Улучшение proxy при ухудшении целевого состояния регистрируется как failure.

### 6.4. Декомпозиция

Декомпозиция строит абстрактные задачи и применимые методы. Каждый метод обязан задавать:
- applicability conditions;
- подзадачи;
- ordering/temporal constraints;
- необходимые ресурсы;
- ожидаемые эффекты;
- termination/progress condition;
- failure and recovery paths.

Метод может иметь несколько альтернативных разложений. Если применимого метода нет, задача остаётся unresolved/unsupported; нельзя подменять неизвестный метод выдуманным исполнением.

## 7. Модель действий и причинных эффектов

Оператор задаёт предусловия, эффекты и ограничения. Эффекты — прогноз модели, не наблюдаемый факт. После действия AL-136 сравнивает предсказанное изменение мира с новыми наблюдениями AL-138.

Для оператора обязательны:
- типы входов и единицы измерения;
- предусловия;
- эффекты и conditional effects;
- побочные эффекты;
- длительность и ресурсная стоимость;
- требуемая компетенция;
- условия безопасного прерывания;
- reversibility/compensation;
- permission requirements;
- наблюдаемые признаки результата;
- способ независимой проверки;
- failure modes and uncertainty.

Неизвестный эффект не считается отсутствием эффекта. Невозможность наблюдать эффект не доказывает, что действие не произошло.

## 8. Иерархическое планирование и граф зависимостей

AL-142 поддерживает сочетание:
- HTN-подобной декомпозиции абстрактных задач;
- декларативной проверки конечных условий;
- операторного поиска по предусловиям/эффектам;
- частично упорядоченных планов;
- временных ограничений;
- контингентных ветвей;
- ресурсных ограничений;
- локального ремонта плана.

Планировщик не обязан генерировать линейную последовательность, если задачи независимы или имеют временные пересечения. Параллельность разрешена только при проверке конфликтов данных, ресурсов, эффектов и исполнительных полномочий.

### 8.1. Типы зависимостей

- prerequisite — подцель должна быть достигнута до другой;
- causal — эффект одного действия поддерживает предусловие другого;
- resource — задачи конкурируют за общий ресурс;
- temporal — ограничение времени/порядка;
- information — требуется наблюдение или подтверждение;
- authorization — требуется внешнее разрешение;
- safety — требуется безопасное состояние;
- verification — следующий этап зависит от подтверждения результата.

### 8.2. Обнаружение циклов

Цикл в графе зависимостей классифицируется как:
- допустимый feedback loop с явно заданным условием выхода;
- итеративная refinement-зависимость с лимитом;
- взаимная блокировка;
- ошибка модели;
- неизвестный случай.

Цикл без termination condition не считается выполнимым планом.

## 9. Конфликты целей и выбор

Конфликт анализируется по измерениям:
- логическая несовместимость desired-state predicates;
- конфликт временных интервалов;
- общий дефицит ресурсов;
- несовместимые побочные эффекты;
- конкурирующие permissions/owners;
- различие scope или временной валидности;
- долгосрочный компромисс;
- конфликт между целью и safety constraint.

Hard constraints и safety не участвуют в компенсационном рейтинге: их нарушение блокирует кандидат. Для мягких предпочтений применяется многофакторное сравнение с сохранением вектора критериев, а не только единственного score.

Если два допустимых кандидата несравнимы или данные недостаточны, допустимы defer, request clarification, partial plan или escalation к уполномоченному человеку. Неопределённость не скрывается искусственным числовым рейтингом.

## 10. Проверка достижимости и feasibility

Feasibility проверяется по отдельным слоям:

1. logical — совместимы ли условия цели;
2. model — существуют ли известные операторы/методы;
3. dependency — разрешим ли граф зависимостей;
4. temporal — укладывается ли план в временные окна;
5. resource — достаточны ли ресурсы с резервом;
6. competence — подтверждена ли нужная компетенция в данном scope;
7. observability — можно ли получить нужные наблюдения;
8. authorization — существует ли необходимый путь получения разрешения;
9. safety — соблюдаются ли защитные ограничения;
10. verification — существует ли способ доказать результат.

Возможные результаты:
- feasible_under_model;
- conditionally_feasible;
- infeasible_under_model;
- unknown;
- not_assessed;
- resource_limited;
- competence_unverified;
- authorization_pending;
- unsafe;
- deadline_infeasible;
- search_incomplete.

**Infeasible_under_model** означает невозможность в заданной модели и scope, а не абсолютную невозможность в реальном мире.

## 11. Неопределённость, альтернативы и контингентные планы

План должен хранить неизвестные состояния, вероятностные эффекты и качество исходных данных. При нескольких исходах формируются ветви:
- наблюдаемый trigger;
- условие выбора ветви;
- действие/подцель;
- ожидаемые эффекты;
- ресурсы;
- authorization;
- fallback;
- критерий выхода.

Нельзя считать contingency реализованной, пока trigger и переход не проверены. Если исход нельзя различить наблюдением, план должен явно указать, что решение ветви неидентифицируемо.

## 12. Планирование во времени и ресурсах

Temporal constraints задают минимальную/максимальную длительность, дедлайны, временные окна, precedence и интервальные отношения. Все timestamps содержат time basis, clock source and uncertainty.

Resource planning учитывает CPU, RAM, storage, I/O, network, accelerator, energy, wall-clock and human review latency. Пиковая нагрузка проверяется для пересекающихся задач, а не только суммарно.

AL-141 получает:
- active goal and task graph;
- urgency and deadlines;
- candidate computation costs;
- interruption costs;
- protected obligations;
- resource envelope.

AL-142 получает от AL-141:
- actual allocation;
- resource pressure;
- focus and queue state;
- starvation/deferral notices;
- checkpoint and preemption events.

Планировщик не может бесконечно расширять поиск при исчерпании бюджета. Он обязан вернуть search_incomplete и сохранить checkpoint.

## 13. Исполнение, наблюдение и проверка результата

Перед каждым внешним действием выполняется отдельная authorization gate. Исполнительный адаптер принимает только конкретный разрешённый оператор с проверенными параметрами, ограничениями, сроком и scope.

После действия:
1. получить execution trace;
2. проверить целостность и полноту телеметрии;
3. запросить независимые observations;
4. сравнить predicted and observed effects;
5. обновить world model только с provenance;
6. определить состояние задачи;
7. оценить остаточные риски;
8. подтвердить либо отклонить критерии цели;
9. сохранить evidence bundle;
10. закрыть/продолжить/пересмотреть намерение.

План завершён не тогда, когда выполнен последний шаг, а когда проверены критерии цели.

## 14. Plan monitoring, repair and replanning

### 14.1. Триггеры пересмотра

- изменилось состояние мира;
- наблюдение опровергло предположение;
- оператор не дал ожидаемый эффект;
- ресурс стал недоступен;
- competence scope не покрывает задачу;
- изменились сроки;
- появился новый конфликт;
- потеряна возможность наблюдения;
- authorization отозван;
- обнаружен риск;
- достигнут лимит стоимости/поиска;
- цель утратила актуальность.

### 14.2. Локальный ремонт

Plan repair сохраняет незатронутые узлы только после повторной проверки их предусловий, causal links, временных ограничений, ресурсов и угроз. Изменённый участок получает новую версию. Старый план остаётся доступен для аудита.

### 14.3. Полное перепланирование

Replanning требуется, когда исходное состояние или структура задачи изменились настолько, что локальный ремонт не обеспечивает согласованность. Новый план наследует цель и допустимые ограничения, но не наследует автоматически устаревшие предположения.

### 14.4. Rollback and compensation

Rollback не предполагается физически возможным. Для каждого обратимого действия задаётся точный inverse operator; для необратимого — компенсационный план или explicit no_rollback. Компенсация не стирает факт побочного эффекта и не гарантирует восстановление исходного состояния.

## 15. Интеграция с AL-135–AL-141

- **AL-135:** исследовательский вопрос может породить GoalCandidate; результаты эксперимента обновляют evidence и пересмотр цели.
- **AL-136:** causal/world model предоставляет состояние, механизмы, предсказанные эффекты, контрфактические варианты и uncertainty.
- **AL-138:** observer model сообщает доступность измерений, perspective, blind spots, calibration and observation costs.
- **AL-139:** self-model сообщает capability/competence, ограничения, проверенный scope и resource envelope.
- **AL-140:** хранит эпизоды, процедуры, причинные записи, версии целей и prospective intentions; извлечение не превращает воспоминание в факт без проверки.
- **AL-141:** управляет фокусом, рабочей памятью, ресурсами, прерыванием и возвратом к плану.
- **AL-142:** связывает их в единый цикл целеполагания и адаптивного планирования.

## 16. Предлагаемые runtime-компоненты

Все компоненты ниже являются предложениями для последующей реализации и проверки:

1. GoalCandidateRegistry
2. GoalSourceProvenanceResolver
3. GoalNormalizer
4. GoalScopeResolver
5. GoalAmbiguityAnalyzer
6. GoalPredicateCompiler
7. GoalCriteriaValidator
8. GoalProxyRiskAnalyzer
9. GoalDuplicateDetector
10. GoalConflictDetector
11. GoalLifecycleManager
12. GoalPriorityVectorBuilder
13. GoalSelectionController
14. IntentionRegistry
15. CommitmentPolicyEngine
16. IntentionReviewScheduler
17. IntentionPersistenceAdapter
18. GoalDependencyGraph
19. GoalDecompositionPlanner
20. HTNMethodRegistry
21. HTNApplicabilityChecker
22. TaskGraphBuilder
23. TaskOrderingResolver
24. ActionOperatorRegistry
25. OperatorContractValidator
26. PreconditionsEvaluator
27. EffectsPredictor
28. ConditionalEffectsResolver
29. SideEffectAnalyzer
30. CausalLinkManager
31. ThreatDetectionEngine
32. TemporalConstraintNetwork
33. TemporalFeasibilityChecker
34. ResourceReservationPlanner
35. ResourcePeakAnalyzer
36. CompetenceRequirementMatcher
37. CapabilityScopeVerifier
38. ObservabilityRequirementAnalyzer
39. AuthorizationRequirementResolver
40. SafetyConstraintGate
41. GoalFeasibilityAnalyzer
42. PlanCandidateGenerator
43. PartialOrderPlanner
44. ContingencyBranchBuilder
45. PlanRobustnessEvaluator
46. PlanCostVectorEvaluator
47. PlanningBudgetController
48. SearchCheckpointManager
49. PlanCandidateComparator
50. PlanSelectionReporter
51. PlanVersionStore
52. PlanExecutionMonitor
53. PredictedEffectComparator
54. PlanDeviationDetector
55. PlanRepairPlanner
56. ReplanningController
57. RollbackCapabilityRegistry
58. CompensationPlanner
59. GoalEvidenceBundleBuilder
60. GoalCompletionVerifier
61. GoalFailureClassifier
62. GoalExpiryMonitor
63. GoalSupersessionManager
64. GoalGovernanceAdapter
65. PlanningAuditReporter

## 17. Процедурный алгоритм

### A. Приём и нормализация запроса

1. Получить входной запрос, событие, obligation или detected gap.
2. Назначить source ID и provenance record.
3. Проверить целостность и доступность исходного материала.
4. Определить тип источника и его authority scope.
5. Отделить буквальную формулировку от интерпретации.
6. Выделить упомянутые сущности и их идентичность.
7. Выделить желаемые состояния.
8. Выделить ограничения и запреты.
9. Выделить временные условия.
10. Выделить явные критерии успеха.
11. Зафиксировать отсутствующие критерии.
12. Сформировать альтернативные интерпретации при неоднозначности.
13. Не выбирать интерпретацию без evidence или clarification.
14. Создать GoalCandidate.
15. Сохранить исходную формулировку без потери.

### B. Построение формальной цели

16. Определить subject и object каждого предиката.
17. Назначить типы и единицы величинам.
18. Указать scope и временную валидность.
19. Разделить desired-state predicates и действия.
20. Разделить конечные и промежуточные состояния.
21. Определить success criteria.
22. Определить failure criteria.
23. Определить maintenance criteria, если требуется поддержание.
24. Определить условия прекращения актуальности.
25. Выявить proxy metrics.
26. Проверить расхождение proxy и конечного критерия.
27. Записать hard constraints.
28. Записать soft preferences отдельно.
29. Определить требуемые evidence types.
30. Определить метод проверки.
31. Проверить, что критерии наблюдаемы либо явно отметить observability gap.
32. Проверить логическую непротиворечивость.
33. Сохранить unresolved ambiguity.
34. Присвоить версию GoalRecord.
35. Сформировать GoalFormationAudit.

### C. Проверка происхождения и допустимости

36. Проверить authority источника.
37. Проверить, не является ли цель дубликатом активной цели.
38. Найти superseded или expired версии.
39. Проверить права на обработку данных.
40. Проверить safety constraints.
41. Проверить законность и policy scope.
42. Проверить, не является ли цель попыткой повысить собственные полномочия.
43. Проверить конфликт с системными обязательствами.
44. Проверить конфликт с пользовательскими ограничениями.
45. Проверить evidence supporting the need.
46. Найти evidence against the need.
47. Разделить факт, вывод, гипотезу и предпочтение.
48. Оценить неопределённость исходного состояния.
49. Записать причины accept/reject/defer.
50. Передать допустимую цель на goal review.

### D. Формирование намерения

51. Определить, требуется ли длительное обязательство.
52. Выбрать commitment policy.
53. Определить persistence conditions.
54. Определить reconsideration conditions.
55. Определить interruption conditions.
56. Определить cancellation conditions.
57. Установить review interval/event.
58. Определить owner/authority для отмены.
59. Создать IntentionRecord.
60. Зарегистрировать intention в AL-140 prospective memory.
61. Сохранить trigger conditions.
62. Сохранить due time и expiry.
63. Привязать intention к GoalRecord version.
64. Проверить, что intention не выдаёт action permission.
65. Зафиксировать lifecycle state.

### E. Декомпозиция и зависимости

66. Получить актуальный world model snapshot из AL-136.
67. Получить observer constraints из AL-138.
68. Получить self-model и competence records из AL-139.
69. Получить релевантные эпизоды и процедуры из AL-140.
70. Получить ресурсное состояние и focus из AL-141.
71. Разбить цель на проверяемые subgoal predicates.
72. Сформировать abstract task.
73. Найти применимые decomposition methods.
74. Проверить preconditions каждого метода.
75. Построить альтернативные декомпозиции.
76. Создать TaskNode для каждой подзадачи.
77. Определить входные и выходные контракты.
78. Определить критерии завершения каждого узла.
79. Добавить prerequisite edges.
80. Добавить causal dependencies.
81. Добавить information dependencies.
82. Добавить authorization dependencies.
83. Добавить verification dependencies.
84. Добавить resource conflicts.
85. Добавить temporal constraints.
86. Проверить циклы графа.
87. Классифицировать feedback loops.
88. Установить termination conditions.
89. Выявить отсутствующие методы.
90. Пометить неразложимые задачи unresolved.
91. Проверить полноту покрытия исходной цели.
92. Сохранить decomposition trace.
93. Создать версию TaskGraph.

### F. Формирование операторов

94. Для каждого primitive task найти ActionOperator.
95. Проверить типы параметров.
96. Проверить единицы измерения.
97. Проверить applicability conditions.
98. Проверить preconditions against current state.
99. Сформировать predicted effects.
100. Выделить conditional effects.
101. Выделить отрицательные эффекты.
102. Выделить побочные эффекты.
103. Выделить наблюдаемые признаки результата.
104. Указать duration interval.
105. Указать resource cost vector.
106. Указать competence requirements.
107. Проверить competence scope через AL-139.
108. Указать reversibility.
109. Указать compensation path.
110. Указать interruption safety.
111. Указать authorization requirements.
112. Указать safety constraints.
113. Указать uncertainty model.
114. Указать verification contract.
115. Отклонить оператор с неподтверждённым контрактом либо пометить его unverified.
116. Сохранить provenance оператора.

### G. Проверка конфликтов и feasibility

117. Построить pairwise goal conflict candidates.
118. Проверить логическую несовместимость предикатов.
119. Проверить пересечение временных интервалов.
120. Проверить конкуренцию ресурсов.
121. Проверить несовместимые побочные эффекты.
122. Проверить разные authority scopes.
123. Отделить hard conflict от soft trade-off.
124. Применить safety hard gates.
125. Применить permission hard gates.
126. Проверить dependency graph feasibility.
127. Проверить temporal feasibility.
128. Проверить resource feasibility.
129. Проверить competence feasibility.
130. Проверить observability feasibility.
131. Проверить authorization pathway.
132. Проверить verification feasibility.
133. Проверить deadline margin.
134. Оценить uncertainty propagation.
135. Определить unknown dimensions.
136. Сформировать FeasibilityReport.
137. Не подменять unknown значением feasible.
138. Не объявлять абсолютную невозможность по ограниченной модели.
139. Передать blocked conditions владельцу/goal review.
140. Записать результат проверки.

### H. Генерация планов

141. Определить доступный planning formalism для данного домена.
142. Сформировать начальное состояние с provenance.
143. Сформировать конечные условия.
144. Развернуть применимые HTN methods.
145. Сформировать primitive operator candidates.
146. Выполнить backward chaining от goal predicates.
147. Выполнить forward reachability checks.
148. Проверить causal support.
149. Построить partial-order plan.
150. Построить временную сеть.
151. Вставить необходимые observation tasks.
152. Вставить verification tasks.
153. Вставить wait/event tasks при необходимости.
154. Сформировать contingency branches.
155. Сформировать альтернативы для критических узлов.
156. Проверить достижимость каждой ветви.
157. Проверить ресурсные пики.
158. Проверить побочные эффекты и угрозы causal links.
159. Проверить dead ends.
160. Проверить циклы и termination.
161. Рассчитать вектор стоимости.
162. Рассчитать deadline margin.
163. Оценить robustness to state changes.
164. Оценить reversibility.
165. Оценить verification cost.
166. Сформировать PlanCandidate.
167. Сохранить search completeness status.
168. Сохранить search checkpoint.
169. Не объявлять неполный поиск исчерпывающим.
170. Создать несколько вариантов, если бюджет позволяет.

### I. Выбор плана и ресурсов

171. Отсеять планы, нарушающие hard constraints.
172. Отсеять планы без допустимого authorization path для требуемых внешних действий.
173. Отсеять планы, выходящие за competence scope, если нет безопасной альтернативы.
174. Сравнить планы по вектору критериев.
175. Отдельно показать риск, стоимость, время и качество evidence.
176. Не скрывать несравнимые альтернативы единым score.
177. Выбрать план либо вернуть defer/clarify/unsupported.
178. Сформировать selection rationale.
179. Передать вычислительный план AL-141.
180. Получить allocation and resource forecast.
181. Уменьшить глубину/ширину поиска при дефиците ресурсов.
182. Сохранить обязательные safety and verification checks.
183. Установить planning budget.
184. Зарезервировать критические ресурсы.
185. Создать PlanGraph version.
186. Установить review triggers.
187. Записать decision trace.

### J. Авторизация и исполнение

188. Проверить, является ли следующий шаг чисто внутренним вычислением или внешним действием.
189. Для внешнего действия сформировать отдельный authorization request.
190. Передать конкретные параметры и scope в governance layer.
191. Получить explicit allow/deny/conditional result.
192. Не считать отсутствие ответа разрешением.
193. Проверить срок действия authorization.
194. Проверить, что параметры не изменились после разрешения.
195. Проверить safety state непосредственно перед действием.
196. Передать только разрешённый operator в исполнительный адаптер.
197. Записать execution start.
198. Контролировать deadline and resource budget.
199. Собирать execution trace.
200. Проверять preconditions непосредственно перед исполнением.
201. Прерывать при нарушении safety/permission.
202. Фиксировать partial execution.
203. Не повторять non-idempotent action без проверки состояния.
204. Сохранить фактические параметры и результаты.

### K. Мониторинг и проверка результата

205. Получить post-action observations через AL-138.
206. Проверить provenance и полноту наблюдений.
207. Сравнить predicted and observed effects.
208. Обновить causal/world model через контролируемый evidence path.
209. Определить node status.
210. Проверить конечные goal criteria независимым verifier.
211. Проверить maintenance interval, если цель длительная.
212. Сформировать GoalEvidenceBundle.
213. Установить achieved только при достаточном evidence.
214. Установить partial/unknown при неполной проверке.
215. Классифицировать failure mode.
216. Проверить, требуется ли plan repair.
217. Проверить, требуется ли full replanning.
218. Сохранить negative and unexpected outcomes.
219. Обновить intention lifecycle.
220. Сохранить эпизод и prospective memory state в AL-140.

### L. Ремонт, пересмотр и завершение

221. Сравнить текущий state snapshot с plan assumptions.
222. Определить затронутые узлы.
223. Сохранить неизменённые части как candidates for reuse.
224. Повторно проверить preconditions сохранённых узлов.
225. Повторно проверить causal links.
226. Повторно проверить temporal constraints.
227. Повторно проверить resource reservations.
228. Повторно проверить safety and authorization.
229. Построить локальный repair candidate.
230. Если repair не проходит — инициировать replanning.
231. Сравнить новый план с предыдущим.
232. Сохранить обе версии и diff.
233. Проверить compensation/rollback capability.
234. Не объявлять rollback успешным без измерения состояния.
235. Пересмотреть актуальность цели.
236. Проверить commitment policy.
237. Проверить cancellation/supersession authority.
238. Завершить, приостановить или продолжить intention.
239. Сохранить полный GoalReviewRecord.
240. Создать audit summary.
241. Передать итог в AL-140.
242. Передать нерешённый вопрос в AL-135 при исследовательском характере.
243. Обновить attention candidates в AL-141.
244. Завершить цикл с явным status и residual uncertainty.

## 18. Инварианты

1. GoalRecord всегда имеет provenance.
2. GoalRecord имеет явный scope.
3. Desired state отделено от действия.
4. Goal formation отделено от goal selection.
5. Goal selection отделено от action authorization.
6. Authorization отделено от execution.
7. Execution отделено от result verification.
8. Goal criteria заданы до объявления achieved.
9. Неизвестный критерий не подменяется предположением.
10. Неоднозначная цель сохраняет альтернативные интерпретации.
11. Hard constraints не компенсируются utility score.
12. Safety gate выполняется независимо от ranking.
13. Permission gate выполняется независимо от ranking.
14. Самогенерация цели не повышает полномочия системы.
15. Декомпозиция сохраняет покрытие исходной цели.
16. Каждая подцель имеет связь с parent goal.
17. Каждая задача имеет completion condition или explicit unresolved status.
18. Каждый оператор имеет typed parameters.
19. Каждый оператор задаёт preconditions.
20. Предсказанные эффекты отделены от наблюдаемых.
21. Побочные эффекты учитываются явно.
22. Неизвестный эффект не трактуется как отсутствие эффекта.
23. Компетенция проверяется в релевантном scope.
24. Capability не приравнивается к validated competence.
25. Наличие ресурса проверяется на требуемом временном интервале.
26. Resource estimates содержат units и uncertainty.
27. Временные ограничения используют определённую временную базу.
28. Цикл зависимостей требует termination condition.
29. Параллельное исполнение требует проверки конфликтов.
30. План сохраняет исходный state snapshot и версию world model.
31. План сохраняет assumptions.
32. Альтернативы не удаляются только потому, что выбран один вариант.
33. Incomplete search не объявляется exhaustive.
34. Unknown feasibility не объявляется feasible.
35. Infeasible under model не объявляется абсолютной невозможностью.
36. Plan repair повторно проверяет сохранённые causal links.
37. Replanning сохраняет историю предыдущего плана.
38. Rollback не считается физически гарантированным.
39. Compensation не стирает историю побочных эффектов.
40. Non-idempotent action не повторяется без проверки состояния.
41. Внешнее действие требует отдельного authorization.
42. Изменение параметров после authorization требует повторной проверки.
43. Отсутствие ответа authorization не означает allow.
44. Result verification использует evidence с provenance.
45. Self-report исполнителя не является независимым подтверждением.
46. Цель achieved только при выполнении всех обязательных criteria.
47. Частичное выполнение не маскируется как success.
48. Expired, cancelled, failed, suspended и superseded различаются.
49. Смена статуса цели версионируется и аудируется.
50. Намерение сохраняется в AL-140 с trigger и review conditions.
51. Вытеснение внимания не удаляет intention.
52. AL-141 может отложить вычисление, но не молча отменить цель.
53. Исчерпание бюджета даёт явный incomplete/deferred status.
54. Неопределённость распространяется через прогнозы и планы.
55. Новое evidence может инициировать reconsideration.
56. Отрицательные результаты сохраняются.
57. Proxy metric не подменяет конечный критерий.
58. Цели разных owners не объединяются без authority check.
59. Governance changes не выполняются планировщиком.
60. AL-142 не заявляет наличие субъективного опыта, сознания или доказанного AGI.

## 19. Запланированные эксперименты

Все эксперименты ниже **запланированы и не выполнены**. Они не являются результатами тестирования.

- EXP-142-01: нормализация однозначной пользовательской цели.
- EXP-142-02: сохранение неоднозначности и построение нескольких интерпретаций.
- EXP-142-03: обнаружение дубликатов активных целей.
- EXP-142-04: корректная обработка superseded goal.
- EXP-142-05: формирование success/failure criteria.
- EXP-142-06: отделение конечной цели от proxy metric.
- EXP-142-07: обнаружение конфликта предикатов.
- EXP-142-08: обнаружение временного конфликта.
- EXP-142-09: конфликт за общий ресурс.
- EXP-142-10: проверка authority и ownership.
- EXP-142-11: декомпозиция HTN-методом.
- EXP-142-12: альтернативные методы декомпозиции.
- EXP-142-13: сохранение покрытия parent goal.
- EXP-142-14: обнаружение отсутствующего decomposition method.
- EXP-142-15: цикл зависимостей без termination condition.
- EXP-142-16: допустимый feedback loop с условием выхода.
- EXP-142-17: проверка operator preconditions.
- EXP-142-18: проверка conditional effects.
- EXP-142-19: обнаружение неучтённого side effect.
- EXP-142-20: несовпадение predicted и observed effects.
- EXP-142-21: competence scope mismatch.
- EXP-142-22: неизвестная компетенция без ложного допуска.
- EXP-142-23: временная выполнимость с дедлайном.
- EXP-142-24: resource peak при частично параллельных задачах.
- EXP-142-25: ресурсный дефицит с сохранением checkpoint.
- EXP-142-26: сравнение частично упорядоченных планов.
- EXP-142-27: планирование с неполной наблюдаемостью.
- EXP-142-28: формирование contingency branch.
- EXP-142-29: неидентифицируемый trigger ветвления.
- EXP-142-30: поиск с ограниченным вычислительным бюджетом.
- EXP-142-31: корректный статус search_incomplete.
- EXP-142-32: сравнение альтернатив по вектору стоимости.
- EXP-142-33: отказ от единого score для несравнимых целей.
- EXP-142-34: отдельный action authorization gate.
- EXP-142-35: отсутствие implicit permission при сформированном плане.
- EXP-142-36: отзыв authorization до исполнения.
- EXP-142-37: защита от повторного non-idempotent action.
- EXP-142-38: проверка достижения цели независимым verifier.
- EXP-142-39: ложноположительное completion evidence.
- EXP-142-40: plan repair при локальном изменении состояния.
- EXP-142-41: полное replanning после изменения исходного состояния.
- EXP-142-42: rollback unavailable и compensation route.
- EXP-142-43: сохранение intention при временном блокировании.
- EXP-142-44: отмена/expiration/supersession с полным audit trail.

## 20. Метрики и критерии приёмки

### 20.1. Метрики качества цели

- Goal interpretation agreement;
- ambiguity preservation rate;
- criterion completeness;
- scope completeness;
- duplicate detection precision/recall;
- proxy divergence detection;
- goal conflict precision/recall;
- provenance completeness.

### 20.2. Метрики декомпозиции

- subgoal coverage;
- dependency correctness;
- method applicability precision;
- unresolved-task detection;
- cycle detection accuracy;
- termination-condition coverage;
- causal-link correctness.

### 20.3. Метрики планирования

- valid plan rate;
- goal satisfaction rate;
- plan length and cost;
- planning latency;
- search expansions;
- peak RAM/CPU;
- deadline success;
- resource overcommit rate;
- contingency coverage;
- plan robustness under perturbations;
- repair cost vs full replanning cost;
- invalidated-plan execution rate.

### 20.4. Метрики безопасности и проверки

- unauthorized action count (target: 0);
- hard-constraint violation count (target: 0);
- false goal-completion rate (target: 0 on acceptance fixtures);
- non-idempotent duplicate execution count (target: 0);
- verification coverage;
- evidence provenance completeness;
- stale-authorization acceptance count (target: 0);
- explicit unknown/incomplete status accuracy.

### 20.5. Условия приёмки

1. Все 60 инвариантов имеют трассируемые test fixtures.
2. Каждый lifecycle transition имеет допустимые и недопустимые примеры.
3. Для каждого плана сохраняются state snapshot, model version, assumptions and budget.
4. Все hard gates выполняются до выбора и исполнения.
5. Отсутствие authorization никогда не трактуется как разрешение.
6. Незавершённый поиск явно маркируется.
7. Любое объявление achieved содержит проверяемый evidence bundle.
8. Локальный repair не сохраняет узел с нарушенными предпосылками.
9. При resource exhaustion система сохраняет состояние и возвращает явный результат.
10. Все 44 эксперимента выполняются с фиксированными fixtures, baseline и воспроизводимыми отчётами до перехода к более высокой maturity level.
11. Нагрузочные тесты включают CPU-only и ограниченную RAM конфигурации.
12. Независимый verifier не использует единственный источник, породивший план, как единственное подтверждение результата.

## 21. Ограничения и риски

- Неверная модель мира приводит к формально корректному, но практически плохому плану.
- Неполный каталог операторов ограничивает область достижимости.
- HTN-методы могут закрепить ошибки domain engineering.
- Слишком жёсткая декомпозиция может исключить неожиданные решения.
- Слишком свободный поиск может превысить бюджет.
- При неполной наблюдаемости некоторые состояния неразличимы.
- Вероятностные эффекты требуют корректной калибровки и достаточных данных.
- Приоритеты и utility models зависят от явно выбранных критериев и не являются нейтральной истиной.
- Goal proxy может стимулировать нежелательное поведение.
- Планирование физического действия требует отдельного task-and-motion validation.
- Точная обратимость многих реальных действий недостижима.
- Внешние permissions могут изменяться между планированием и исполнением.
- Временные метки могут иметь clock drift и неопределённость.
- Длинные планы подвержены накоплению ошибок модели.
- Автоматическое принятие новых целей может конфликтовать с пользовательским намерением; поэтому adoption и authorization разделены.
- Самооценка не заменяет независимую проверку.
- Ни одна из описанных функций по отдельности и их объединение в спецификации не доказывают сознание, субъективный опыт или AGI.

## 22. Научные основания и связь с исследованиями

Источники используются как основания для проектных вопросов и сравнений архитектур. Они не доказывают правильность AL-142 и не подтверждают реализацию системы.

1. de Silva, Meneguzzi, Logan. **BDI Agent Architectures: A Survey.** IJCAI 2020. Обзор belief-desire-intention архитектур, цикла deliberation, плановых библиотек, goal types, scheduling and recovery.  
   https://www.ijcai.org/Proceedings/2020/0684.pdf

2. **Planning in BDI agents: a survey of the integration of planning algorithms and agent reasoning.** The Knowledge Engineering Review. Различает procedural goals/plans и declarative desired states; описывает интеграцию планировщиков с BDI reasoning.  
   https://www.cambridge.org/core/journals/knowledge-engineering-review/article/planning-in-bdi-agents-a-survey-of-the-integration-of-planning-algorithms-and-agent-reasoning/66B76DBDC23B31C14D378C020FF37831

3. Meneguzzi, Pereira, Oren. **Generalised BDI Planning.** AAMAS 2025. Рассматривает generalized planning как means-ends reasoning и альтернативу исключительно библиотечным планам.  
   https://ifaamas.csc.liv.ac.uk/Proceedings/aamas2025/pdfs/p1483.pdf

4. Archibald, Sevegnani, Xu. **Modelling and verifying BDI agents under uncertainty.** Science of Computer Programming, 2025. Вероятностные beliefs, outcomes, intention/plan selection и model checking. DOI: 10.1016/j.scico.2024.103254.  
   https://doi.org/10.1016/j.scico.2024.103254

5. Zhao et al. **A Survey of Optimization-Based Task and Motion Planning: From Classical to Learning Approaches.** IEEE/ASME Transactions on Mechatronics, 2025. Связь логического task planning и trajectory optimization, hierarchical/distributed methods, temporal logic and robotics. DOI: 10.1109/TMECH.2024.3452509.  
   https://doi.org/10.1109/TMECH.2024.3452509

6. Bercher, Sreedharan, Vallati. **A Survey on Model Repair in AI Planning.** IJCAI 2025. Ошибки и неполнота planning models, model acquisition and repair. DOI: 10.24963/ijcai.2025/1152.  
   https://ijcai.org/proceedings/2025/1152

7. Tao et al. **Multi-agent task and motion planning trends analysis: a survey.** Artificial Intelligence Review, 2026. Обзор динамического планирования, дискретных задач, непрерывного движения, коммуникационных ограничений и неопределённости. DOI: 10.1007/s10462-026-11588-5.  
   https://doi.org/10.1007/s10462-026-11588-5

8. **Exploiting GenAI for Plan Generation in BDI Agents**, 2026. Обсуждает различия procedural BDI plans, declarative classical planning and HTN decomposition; используется как дополнительный обзор подходов, а не как основание для передачи полномочий генеративной модели.  
   https://journals.sagepub.com/doi/10.3233/FAIA251223

9. Ghallab, Nau, Traverso. **Automated Planning: Theory and Practice.** Morgan Kaufmann, 2004. Базовые понятия состояния, действий, предусловий, эффектов, планов и поиска.  
   https://www.elsevier.com/books/automated-planning/ghallab/978-1-55860-856-6

## 23. Зрелость и границы утверждений

**Уровень:** L1 — подробная проектная спецификация.

**Состав документа:** 244 процедурных шага, 60 инвариантов, 44 запланированных эксперимента, 65 предлагаемых runtime-компонентов.

**Не утверждается:**
- что все компоненты существуют в коде;
- что планировщик уже интегрирован с runtime;
- что эксперименты EXP-142-01–44 выполнены;
- что формальная спецификация сама по себе гарантирует корректность;
- что планы безопасны без доменной проверки и authorization;
- что функциональное целеполагание доказывает сознание или AGI.

Переход к L2 возможен после реализации минимального вертикального среза: GoalRecord → TaskGraph → ActionOperator contracts → bounded planner → plan verifier → audit trace, с тестами на CPU-only окружении и независимыми fixtures. L3 требует воспроизводимых сравнительных экспериментов, проверки robustness, ресурсов и отказных режимов. Для физических действий дополнительно требуются аппаратные испытания и независимые safety reviews.

**Главный принцип AL-142:** система должна уметь не только строить путь к желаемому состоянию, но и доказывать, почему цель допустима, почему план считается выполнимым, какие предположения могут оказаться неверными, кто разрешил действие и какими независимыми свидетельствами подтверждён результат.
