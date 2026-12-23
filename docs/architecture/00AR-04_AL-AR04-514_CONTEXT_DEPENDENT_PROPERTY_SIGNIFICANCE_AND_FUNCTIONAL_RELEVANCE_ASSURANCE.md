# AL-AR04-514 — Context-Dependent Property Significance and Functional Relevance Assurance

**Идентификатор:** AL-AR04-514  
**Название:** Context-Dependent Property Significance and Functional Relevance Assurance  
**Версия:** 1.0  
**Дата:** 2026-12-23  
**Статус:** L1 — исследовательско-инженерная архитектурная спецификация. Реализация и эмпирическая проверка не заявляются.  
**Нормативный принцип:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Зависимости:** AL-AR04-032, 041, 055, 095, 100, 103, 113, 116, 131, 171, 173, 199, 237, 419, 420, 435, 436, 510, 512, 513; соответствующие предметные, функциональные, причинные, нормативные и safety owners.  
**Development branch:** `al-ar04-514-contextual-property-significance`, based on AL-AR04-513 branch.

## 1. Назначение

AL-514 задаёт контракт, по которому единый цифровой мозг определяет **какие свойства объекта, компонента, процесса, отношения или системы имеют значение для конкретной задачи, в конкретном контексте, на определённом временном и системном горизонте; почему они значимы; какие последствия возникают при их игнорировании или изменении; и где заканчивается доказанная область применимости этого вывода**.

AL-514 не утверждает, что свойства можно навсегда разделить на «важные» и «неважные». Значимость является отношением между:
- идентифицированным носителем свойства;
- точным определением свойства и его единицами;
- задачей, целью и допустимыми решениями;
- контекстом, режимом и временным интервалом;
- механизмом или ограничением, связывающим свойство с результатом;
- последствиями ошибки, пропуска или изменения;
- доказательствами, неопределённостью и полномочиями владельцев.

Свойство, несущественное для одного вопроса, может стать критическим для другого. Неизвестное свойство нельзя объявлять несущественным лишь потому, что данных о нём нет.

## 2. Архитектурный тезис

**Значимость свойства — не внутренний скалярный атрибут объекта, а контекстно- и задаче-зависимое, доказательно обоснованное отношение.**

AL-514 выпускает не глобальный рейтинг свойств, а version-pinned assessment dossier. Он показывает:
1. какая задача и какое решение оцениваются;
2. какой объект, версия, конфигурация и состояние рассматриваются;
3. какие свойства были рассмотрены и откуда они получены;
4. какие условия изменяют значение или роль свойства;
5. каким путём свойство влияет на функцию, ограничение, результат или риск;
6. какие альтернативы, взаимодействия и пороговые эффекты существуют;
7. какие данные, модели и owner decisions подтверждают вывод;
8. что остаётся неизвестным, спорным или вне области применения.

Значимость не повышает истинность факта. Истинность/поддержка, relevance, confidence, uncertainty, safety severity and decision priority остаются разными измерениями.

## 3. Архитектурные границы и владельцы

| Owner | Каноническая ответственность | Контракт AL-514 |
|---|---|---|
| AL-032 | Decision-making, alternatives and authorized choice | Передаёт decision contract и принимает decision-support; AL-514 не выбирает действие |
| AL-041 | Scientific interpretation, engineering significance, model adequacy, decision relevance, applicability domain | Передаёт оценку эффекта, значимости, диапазонов и модельных ограничений; AL-514 не создаёт второй evaluator |
| AL-055/171 | Canonical concepts, property semantics, symbols and referents | Передают typed property concepts and grounding; AL-514 не создаёт ontology/property registry |
| AL-095/100 and causal owners | Prediction error, causal mechanisms, counterfactual and intervention analysis | Передают causal/sensitivity receipts; AL-514 не строит второй causal engine |
| AL-113 | Context, situation, state, time, system boundary and World Model | Передаёт versioned context/state snapshots; AL-514 не создаёт context model или World Model |
| AL-116 | Persistent physical entity identity | Передаёт identity receipt; AL-514 не распознаёт и не сливает объекты |
| AL-173 | Calibration, measurement and sensorimotor qualification | Передаёт measurement validity; AL-514 не измеряет и не калибрует |
| AL-199/513 | Representation, transformation, correspondence and property mapping | Передают exact property correspondence and representation limits |
| AL-237 | Research/resource allocation and stopping | Получает bounded evidence-gap request; AL-514 не распределяет ресурсы |
| AL-419/420 | Attention, arbitration and work/resource scheduling | Получают typed request only; AL-514 не создаёт salience/scheduler engine |
| AL-435 | Epistemic state, provenance, competence and uncertainty | Передаёт epistemic status and owner competence |
| AL-436 | Task-conditioned meaning integration, ContextFrame, semantic roles, contextual relevance and understanding | Передаёт task/context/integration contract; AL-514 не повторяет whole-situation integration |
| AL-510/512 | Canonical change reconciliation and claim–target–evidence qualification | Принимают typed changes and relevance receipts; AL-514 не изменяет World Model or claim ontology |

Если owner недоступен, статус становится UNKNOWN, UNAVAILABLE, BLOCKED или NOT_ASSESSED по соответствующему контракту. Нельзя молча синтезировать заменяющий алгоритм.

## 4. Строгие различения

- **Characteristic:** непосредственно задаваемая/изменяемая характеристика конструкции, например геометрия, материал, структура или поверхность.
- **Property:** характеристика поведения или результата изделия/системы, например ресурс, жёсткость, надёжность, шум, ремонтопригодность.
- **State variable:** изменяющееся состояние системы или среды; не обязательно свойство самого объекта.
- **Context parameter:** параметр среды/режима, от которого зависит значение или применимость свойства.
- **Function:** то, что элемент или система делает/обеспечивает в организованном процессе.
- **Outcome:** наблюдаемый или вычисленный результат работы системы.
- **Requirement/constraint:** желаемое состояние или обязательная граница; не тождественна фактическому свойству.
- **Measurement:** результат определённой процедуры измерения с методом, условиями и неопределённостью.
- **Relevance:** отношение свойства к конкретному вопросу/решению.
- **Significance:** объяснённая роль свойства в достижении цели, выполнении ограничения или изменении последствий.
- **Criticality:** следствие отказа/нарушения в определённой системе риска; не универсальная важность и не средний балл.
- **Priority:** порядок распределения внимания/ресурсов; принадлежит соответствующим control owners.
- **Truth/support:** насколько утверждение о свойстве подтверждено; не зависит автоматически от его значимости.
- **Unknown:** значение/роль не установлены; не означает zero, false или irrelevant.

## 5. Типы роли свойства в задаче

Один property может иметь несколько ролей при разных задачах и условиях:
- DIRECT_REQUIREMENT — прямо задано условием задачи или критерием;
- HARD_CONSTRAINT — нарушение запрещает/делает недопустимым вариант;
- ENABLING — обеспечивает возможность функции или действия;
- LIMITING — ограничивает достижимое поведение/режим;
- SAFETY_RELATED — влияет на hazard, exposure or safety boundary;
- DIAGNOSTIC — помогает различить состояния, причины или отказные режимы;
- EXPLANATORY — нужно для объяснения механизма или результата;
- MONITORING — полезно для наблюдения изменения и раннего обнаружения;
- INTERACTION_DEPENDENT — значимость возникает через совместное действие свойств;
- LIFECYCLE_SPECIFIC — существенно только на отдельных стадиях жизненного цикла;
- STAKEHOLDER_CONSTRAINT — отражает подтверждённое нормативное/договорное/пользовательское условие;
- OPTIONAL_PREFERENCE — предпочтение, не являющееся обязательным требованием;
- BACKGROUND — контекстуально полезно, но не влияет на рассматриваемый вывод;
- NOT_RELEVANT_IN_SCOPE — доказательно не влияет в заявленном scope;
- UNRESOLVED — роль не установлена;
- NOT_ASSESSED — оценка не проводилась.

Роль не является ранжированием. Нельзя складывать роли в единый универсальный score.

## 6. Канонические контрактные структуры

### 6.1 PropertySignificanceCase (PSC)
`case_id; revision; task_contract_ref; decision_scope_ref; goal_ref; context_snapshot_ref; target_entity_ref; target_revision_ref; configuration_ref; state_snapshot_ref; lifecycle_phase; time_horizon; system_boundary; requested_property_set_ref; source_manifest_ref; status; supersedes_case_ref.`

### 6.2 PropertySignificanceAssessment (PSA)
`assessment_id; case_ref; property_concept_ref; property_bearer_ref; property_value_ref; property_revision_ref; property_role[]; relevance_scope; condition_bindings[]; function_path_ref; constraint_path_ref; consequence_ref; sensitivity_receipt_ref; interaction_refs[]; evidence_refs[]; epistemic_status_ref; uncertainty_ref; applicability_domain_ref; alternatives[]; conflicts[]; owner_receipts[]; reviewer; status; rationale.`

### 6.3 ContextConditionBinding (CCB)
`binding_id; property_ref; context_parameter_ref; operator; valid_range; unit; observed_or_assumed; source_ref; temporal_scope; uncertainty_ref; boundary_behavior; missingness_status.`

A binding must not replace the canonical context parameter or state record.

### 6.4 PropertyFunctionPath (PFP)
`path_id; property_ref; mechanism_or_function_ref; intermediate_state_refs[]; outcome_ref; requirement_or_decision_criterion_ref; causal_owner_ref; evidence_refs[]; validity_scope; path_status; alternative_paths[]; prohibited_inferences[].`

A path is not a causal proof merely because its nodes are connected. Causal claims require the authorized causal owner.

### 6.5 OmissionConsequenceRecord (OCR)
`record_id; property_ref; omission_or_misvaluation_hypothesis; affected_alternative; predicted_consequence_ref; severity_owner_ref; likelihood_basis_ref; reversibility; detection_window; uncertainty; causal_receipt_ref; status.`

### 6.6 PropertySignificanceReceipt (PSR)
`receipt_id; case_ref/revision; context_revision; target_revision; property_assessment_refs[]; overall_scope_status; unresolved_properties[]; prohibited_conclusions[]; owner_receipt_manifest; reviewer; created_at; valid_until; reopen_triggers[]; supersedes_receipt_ref.`

No structure above becomes a new canonical object/property/context database. It is an assessment projection with exact references to owner-controlled records.

## 7. Context and significance semantics

The assessment must be conditional on an explicit tuple:

`(task, decision, target, property, configuration, context, lifecycle_phase, time_horizon, system_boundary, evidence_cutoff)`.

A property may be:
- relevant in context A and not relevant in context B;
- critical only beyond a threshold;
- important only through interaction with another property;
- required by a standard regardless of observed performance;
- relevant to diagnosis but not to immediate control;
- relevant to a long-term maintenance decision but not to a short transient;
- relevant at assembly level but not inferable from a component in isolation.

If any member of the tuple changes materially, the receipt is not silently reused.

## 8. Evidence and reasoning rules

1. Relevance cannot be inferred from lexical frequency, visual prominence, database density, embedding similarity or ease of measurement.
2. A functional pathway must identify a typed function/mechanism, not merely co-occurrence.
3. A causal pathway must carry the causal owner's exact receipt and assumptions.
4. A property measurement must preserve method, instrument, calibration, units, conditions, sample, range and uncertainty.
5. A model-derived sensitivity is not a physical measurement; applicability and validation remain explicit.
6. Absence of observed effect is not proof of no effect outside the tested domain.
7. A threshold effect must not be averaged away.
8. Non-compensable constraints cannot be offset by unrelated advantages.
9. Conflicting requirements and stakeholder values remain plural and attributed.
10. If significance is unknown, the system must preserve the property and state what evidence would resolve the assessment.

## 9. Thirty procedures AL514.01–AL514.30

### AL514.01 — Fix the assessment question and decision boundary
Получить task contract, goal, decision alternatives, requested outcome and error consequences from AL-436/AL-032. Зафиксировать точный вопрос, decision horizon, permitted use and excluded decisions. Не создавать собственную иерархию целей и не выбирать действие.

### AL514.02 — Freeze the context snapshot
Получить версионированный ContextFrame/ContextModel от AL-113/AL-436: environment, operating mode, time, location, participants, constraints, perspective, known unknowns. Разделить observed, inferred, assumed and missing context.

### AL514.03 — Resolve the target and its version
Получить canonical entity, component, event and representation references у AL-055/113/116/513. Зафиксировать target scope, configuration, state and revision; не создавать реестр объектов.

### AL514.04 — Enumerate candidate properties without premature filtering
Запросить свойства и typed relations у canonical owners. Сохранить observed, measured, inferred, specified, derived, relational, functional and unknown properties; не отбрасывать элементы по lexical frequency or apparent relevance.

### AL514.05 — Normalize property identity and semantics
Проверить canonical property concept, unit, datatype, polarity, modality, quantifier, direction, temporal validity and domain through AL-055/171. Не создавать альтернативную онтологию свойств.

### AL514.06 — Separate characteristics, properties and outcomes
Различить design characteristics, product properties, process variables, system outcomes and evaluation measures. Не считать геометрию, материал, массу, производительность, reliability and user outcome взаимозаменяемыми уровнями.

### AL514.07 — Classify property bearer and scope
Определить носителя: entity, component, assembly, process, interface, environment, user, relation or system. Указать local/system-level scope and aggregation rule; запретить перенос свойств части на целое без доказательства.

### AL514.08 — Bind property to operating conditions
Связать context-dependent property с нагрузкой, скоростью, температурой, средой, режимом, временем, конфигурацией, оператором and measurement method. Если параметр неизвестен, оставить зависимость неразрешённой.

### AL514.09 — Identify task-property pathways
Построить трассу property → mechanism/constraint → behavior/outcome → task requirement/decision criterion, используя causal and function owners. Простая корреляция или соседство не создают функциональный путь.

### AL514.10 — Classify relevance role
Назначить одну или несколько ролей: direct requirement, hard constraint, enabling, limiting, safety-related, diagnostic, explanatory, monitoring, optional preference, background, not relevant in current scope, unresolved. Сохранить rationale and owner.

### AL514.11 — Separate relevance from truth and confidence
Хранить relevance status отдельно от epistemic support, probability, measurement quality and source reliability. Релевантное свойство может быть неизвестным; достоверный факт может быть нерелевантен текущему решению.

### AL514.12 — Assess omission consequences
Сформировать явный omission hypothesis: что произойдёт, если свойство не будет учтено, будет неизвестно, ошибочно оценено или выйдет за диапазон. Получить consequences from AL-041/causal owners; не генерировать риск-число самостоятельно.

### AL514.13 — Assess change sensitivity and thresholds
Получить owner-computed sensitivity, response surface, tolerance, threshold or regime boundary. Зафиксировать направление, область, метод, uncertainty and applicability; не создавать второй sensitivity/causal engine.

### AL514.14 — Check interactions and coupled properties
Определить пары/группы свойств, совместное действие которых меняет функцию или ограничение: load×speed, temperature×lubrication, tolerance×assembly, material×fatigue. Передать interaction analysis владельцу механизма.

### AL514.15 — Check compensability and hard constraints
Различить компенсируемые trade-offs и non-compensable requirements. Запретить усреднять провал обязательного safety/physical/legal constraint с преимуществами иных свойств.

### AL514.16 — Assess temporal and lifecycle relevance
Связать property significance с design, manufacturing, assembly, commissioning, operation, maintenance, repair, degradation, disposal and time horizon. Значимость может возникать или исчезать при смене lifecycle phase.

### AL514.17 — Assess spatial and system-boundary relevance
Определить boundary of system, interface, neighboring components, environment and external actors. Проверить, не находится ли причина/ограничение за границами рассматриваемого объекта.

### AL514.18 — Assess scale and abstraction dependence
Определить, на каком уровне гранулярности свойство значимо: atomic/material, feature, component, assembly, process, plant or organization. Агрегирование не должно скрывать локальные критические свойства.

### AL514.19 — Assess affordance and action relevance
Связать физические/информационные возможности объекта с доступными действиями, задачей агента и environmental conditions. Различить offered, perceived, available, permitted and actually used affordance; не приписывать намерения объекту.

### AL514.20 — Check stakeholder and value constraints
Получить authorized stakeholder requirements, standards, contracts, accessibility, environmental and ethical constraints. Не выводить личные ценности или предпочтения без источника и полномочий.

### AL514.21 — Check evidence and measurement fitness
Проверить provenance, measurement method, calibration, units, uncertainty, sample, range and validity conditions через AL-173/041/513. Свойство без надёжного измерения остаётся значимым, но its value may be unknown.

### AL514.22 — Compare alternatives and counterexamples
Для каждой alternative decision проверить, меняет ли свойство ranking/feasibility or conclusion; включить boundary cases and counterexamples. Не сводить всё к одному weighted score.

### AL514.23 — Test context transfer
Сравнить source and target contexts по параметрам, механизмам, constraints and domain. Отметить which significance claims transfer, require re-evaluation or are invalid outside source domain.

### AL514.24 — Resolve conflicts and preserve plurality
Сохранить конфликтующие stakeholder requirements, measurements, standards, causal hypotheses and context frames. Не разрешать конфликт простым голосованием или усреднением.

### AL514.25 — Determine unknown and unassessed relevance
Различить irrelevant, not assessed, unknown, unavailable, stale, contradicted and blocked. Отсутствие найденного пути не доказывает нерелевантность.

### AL514.26 — Request owner validation and human review
Получить typed receipts у domain/function/causal/safety/measurement owners. Для high-consequence, contested or normative assessments запросить независимую проверку. Недоступность owner не обходить.

### AL514.27 — Produce property significance dossier
Сформировать PropertySignificanceDossier со scope, property roles, condition bindings, pathways, omission consequences, thresholds, alternatives, evidence, uncertainty, conflicts and limitations.

### AL514.28 — Publish scoped decision-support receipt
Выпустить PropertySignificanceReceipt с version-pinned inputs, context validity, assessment status and allowed/prohibited use. Не выбирать действие и не планировать бюджет.

### AL514.29 — Trigger reassessment on context or evidence change
При изменении goal, ContextFrame, configuration, property value, lifecycle phase, standards, model, measurement or evidence invalidation открыть новую revision; старое заключение не переписывать.

### AL514.30 — Archive and expose explanation trace
Сохранить immutable assessment history and read-only explanation: почему свойство значимо/неразрешено, какой путь и evidence поддерживают вывод, что могло бы изменить заключение.

## 10. Decision statuses

**Case:** DRAFT, READY_FOR_ASSESSMENT, PARTIALLY_ASSESSED, COMPLETE_WITH_LIMITATIONS, BLOCKED, STALE, CONFLICTED, SUPERSEDED.

**Property relevance:** DIRECT, CONDITIONAL, INDIRECT, INTERACTION_DEPENDENT, LIFECYCLE_SPECIFIC, BACKGROUND, NOT_RELEVANT_IN_SCOPE, UNKNOWN, NOT_ASSESSED, CONFLICTED, STALE.

**Evidence:** OWNER_CONFIRMED, SUPPORTED_WITH_LIMITATIONS, MODEL_DERIVED, MEASURED_WITH_UNCERTAINTY, SPECIFIED_NORMATIVELY, INFERRED, UNAVAILABLE, INVALID, STALE, CONFLICTED.

These dimensions remain separate. A property may be DIRECT and UNKNOWN as to its current value; a value may be MEASURED while its task relevance remains NOT_ASSESSED.

## 11. Failure modes and recovery

- **Global importance fallacy:** replace universal ranking with task/context-scoped assessment.
- **Missing-context collapse:** retain competing context frames and block unsupported conclusions.
- **Correlation-to-function leap:** request function/causal owner evidence.
- **Property/characteristic conflation:** repair typed attribution through AL-055 and domain owner.
- **Part-to-whole leakage:** require aggregation/composition contract.
- **Single-score masking:** expose property-level roles and hard-constraint failures.
- **Unknown-as-irrelevant:** restore omitted property and mark UNKNOWN.
- **Stale applicability:** invalidate receipt after material context/model/configuration change.
- **Stakeholder conflict erasure:** retain source-attributed alternatives and escalate to authorized decision owner.
- **Measurement-condition loss:** mark value not comparable and request qualified measurement.
- **Model transfer overreach:** request AL-041 applicability/transfer assessment.
- **Scheduler duplication:** send request to AL-419/420/237; do not rank resource allocation locally.
- **Safety overclaim:** route to safety owner/AL-087; never declare safe from relevance score.
- **Silent canonical mutation:** reject write; submit a governed change proposal through AL-510/131.

## 12. Pseudocode

```text
ASSESS_PROPERTY_SIGNIFICANCE(task_contract, target_ref, context_ref):
    freeze exact task, target, configuration, context and evidence revisions
    if task or context is unresolved:
        preserve alternatives
        return PARTIALLY_ASSESSED or BLOCKED

    properties = retrieve_all_candidate_properties_from_owners()
    for property in properties:
        resolve canonical property meaning and bearer
        bind conditions, units, lifecycle phase and time horizon
        identify task requirement, function, constraint and outcome paths
        request owner-qualified causal/sensitivity/consequence receipts
        test omission, value change, threshold and interaction cases
        assess evidence fitness, uncertainty and applicability
        classify relevance role without global ranking
        preserve conflicts, unknowns and prohibited inferences

    request domain, safety and human review where required
    create version-pinned PropertySignificanceDossier
    issue scoped receipt; do not choose action or allocate resources
    register reopen triggers for context/evidence/model changes
    return receipt
```

## 13. Maturity and acceptance

Documentary completeness is not implementation. Runtime acceptance requires:
- canonical owner adapters and typed receipts;
- versioned task/context/property fixtures;
- independent domain-reviewed relevance labels;
- counterfactual and interaction test cases;
- negative controls proving that irrelevant properties are not falsely promoted;
- high-consequence controls proving hard constraints are not averaged away;
- context-shift and lifecycle tests;
- evidence provenance and reproducibility;
- independent review and governance approval.

No universal accuracy threshold is specified before domain-specific fixture sets and error costs are approved.

## 14. Governance

AL-514 cannot:
- change goals or authorize actions;
- update canonical World Model, ontology, entity or property records;
- assign attention or compute budgets;
- infer stakeholder values or intentions without authority;
- certify safety, legal compliance or engineering adequacy;
- convert missing evidence into irrelevance;
- remove a property from long-term knowledge because it is currently out of scope.

All canonical changes are proposals to their owners. Every assessment is immutable and superseded, never silently rewritten.

## 15. Research basis

Research 102 summarizes contextual property semantics, engineering property measurement conditions, characteristics-properties modelling, functional requirements, lifecycle features and affordance-based design. These sources motivate the distinctions but do not validate an IThink implementation.

## 16. Next research questions

1. How to represent non-monotonic relevance: a property becomes important after context change, threshold crossing or interaction.
2. How to identify minimum sufficient property sets without confusing parsimony with truth or safety.
3. How to assess property interactions when causal models are incomplete.
4. How to preserve normative requirements when empirical performance appears acceptable.
5. How to transfer property significance across product families, scales and lifecycle phases without unjustified analogy.
6. How to compare expert judgments while preserving dissent and source authority.
