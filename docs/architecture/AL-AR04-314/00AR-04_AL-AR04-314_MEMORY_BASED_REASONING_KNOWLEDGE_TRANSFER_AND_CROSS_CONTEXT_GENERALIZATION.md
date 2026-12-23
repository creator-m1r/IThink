# AL-AR04-314 — Memory-Based Reasoning, Knowledge Transfer and Cross-Context Generalization

**Статус:** L1 — архитектурная спецификация и проектные тестовые сценарии.  
**Версия:** 1.0  
**Архитектурная область:** reasoning over long-term memory; analogy; structural mapping; knowledge transfer; cross-context generalization.

## 1. Назначение

AL314 определяет механизм, который извлекает знания из накопленной памяти, выявляет потенциально общие структуры между различными предметными областями, строит явное отображение между ними, формирует переносимые гипотезы и проверяет границы их применимости. Цель — не поиск внешнего сходства как такового, а контролируемое обнаружение отношений, ограничений, механизмов и композиционных правил, которые могут сохраняться при изменении контекста.

Подсистема должна уметь отказаться от переноса. Если соответствие не установлено, ключевые условия неизвестны, причинные предположения не обоснованы или риск отрицательного переноса высок, корректный результат — REJECT, DEFER, PARTIAL или NOT_EVALUABLE. Отказ не считается ошибкой рассуждения.

## 2. Термины и разделение задач

**Аналогическое рассуждение** — поиск и сопоставление структур отношений между source case и target case. **Transfer learning** — семейство методов повторного использования представлений, параметров, моделей или опыта в другой задаче/домене. **Knowledge transfer** — более широкая операция переноса типизированного знания с явным описанием преобразования. **Domain adaptation** — настройка представления или модели под распределение целевого домена. **Generalization** — применение закономерности за пределами конкретных примеров, на которых она была обнаружена. Эти процессы связаны, но не тождественны.

AL314 не предполагает, что перенос параметров нейросети равен переносу причинного механизма или формального правила. Каждый transfer artifact указывает, что именно переносится: термин/определение, relation pattern, constraint, mathematical relation, causal mechanism hypothesis, procedure, parameter estimate, representation, policy candidate или compositional rule.

## 3. Архитектурная позиция

Ключевой цикл состоит из шести логически независимых стадий:

1. **Retrieval:** извлечь потенциально релевантные случаи и структуры из AL312/AL313.
2. **Representation:** привести source и target к типизированным представлениям, сохраняя исходные доменные понятия.
3. **Mapping:** построить явное соответствие сущностей, ролей, отношений, временных/пространственных структур, ограничений и механизмов.
4. **Projection:** сформировать переносимые выводы и предсказания как гипотезы.
5. **Adaptation:** выполнить явно описанное преобразование для условий target domain.
6. **Evaluation:** проверить логическую, математическую, причинную и эмпирическую состоятельность в целевом контексте.

Успех на ранней стадии не гарантирует успеха следующей. Найденная аналогия не гарантирует корректное отображение; корректное отображение не гарантирует истинность проекции; внутренне непротиворечивая гипотеза не гарантирует эмпирическую применимость.

## 4. Типы переносимого знания

AL314 различает:

- **Lexical/conceptual transfer:** перенос определения или концептуальной категории с проверкой семантики.
- **Relational transfer:** перенос конфигурации отношений и ролей.
- **Constraint transfer:** перенос ограничений, инвариантов или допустимых состояний.
- **Mathematical transfer:** перенос уравнения, доказанной леммы, преобразования или численного метода при проверке предпосылок и размерностей.
- **Mechanism transfer:** перенос гипотезы о механизме с обязательной проверкой причинных предпосылок.
- **Procedural transfer:** перенос последовательности действий как алгоритмического кандидата, но не как разрешения на исполнение.
- **Parameter transfer:** перенос численных параметров только при доказанной сопоставимости шкал, режимов и измерений.
- **Representation transfer:** повторное использование признаков/представлений при оценке domain shift.
- **Compositional transfer:** повторное использование операторов и структурных правил в новых комбинациях.

Тип переноса задаёт протокол проверки. Например, размерностная проверка важна для mathematical transfer; проверка интервенционных предположений — для mechanism transfer; leakage analysis — для data-driven transfer.

## 5. Формальная модель source-to-target

Каждый source case и target case представляется набором:

`DomainModel = (Entities, Roles, Relations, Constraints, Parameters, Units, Scales, Time, Space, Mechanisms, Evidence, ValidityEnvelope, Version)`.

Структурный граф содержит типизированные узлы и ориентированные/неориентированные отношения. Отношение несёт signature: тип, направление, аргументы/роли, модальность, scope, временную валидность, причинный статус, provenance и условия. Отображение — частичная функция или отношение между элементами source и target. Оно может быть one-to-one, one-to-many, many-to-one, unmapped или ambiguous. Запрещено скрывать неоднозначность ради полного соответствия.

Для каждого соответствия сохраняются:
- source element и target element;
- relation/role alignment;
- основание соответствия;
- различия и unmapped elements;
- ограничения и контекст;
- версия ontology и mapping algorithm;
- альтернативные отображения;
- уровень доказательности и причины неопределённости.

## 6. Поверхностное и структурное сходство

Поверхностные признаки — совпадение слов, объектов, внешнего вида, места, участников, меток или статистических признаков — могут помочь retrieval. Структурное сходство относится к соответствию отношений, ролей, ограничений, порядка, зависимостей и механизмов. Они могут совпадать, расходиться или отсутствовать независимо друг от друга.

Алгоритм не должен автоматически предпочитать структурную гипотезу только потому, что она выглядит элегантной. Он сравнивает альтернативные mappings, учитывает сложность и количество дополнительных предположений, ищет отрицательные примеры и проверяет предсказания. Если несколько mappings одинаково согласуются с исходными данными, сохраняются все релевантные альтернативы.

## 7. Выделение кандидатов на инвариант

Кандидат на инвариант — отношение, ограничение или правило, которое предположительно сохраняется при переходе между несколькими доменами/контекстами. Он не становится универсальным законом от повторения. Для каждого кандидата фиксируются:

1. наблюдавшиеся домены и контексты;
2. разнообразие условий и независимость evidence;
3. точная формулировка инварианта;
4. условия, при которых он был проверен;
5. контрпримеры и известные исключения;
6. альтернативные объяснения;
7. условия фальсификации;
8. непроверенные домены;
9. предполагаемый механизм, если он установлен отдельно;
10. applicability envelope и срок/условие пересмотра.

Различаются structural invariant, empirical regularity, mathematical identity, causal-mechanism candidate, domain convention и heuristic. Они не взаимозаменяемы.

## 8. Причинный перенос и механизмы

Перенос причинного объяснения требует проверки направленности, посредников, модераторов, confounders, intervention semantics, boundary conditions и альтернативных графов. Сходство графической формы само по себе недостаточно: узлы могут обозначать разные величины, а одинаковые стрелки — разные механизмы. Система должна различать наблюдательную зависимость, интервенционное утверждение, механистическую гипотезу и подтверждённый в конкретной области механизм.

Если source evidence поддерживает причинный механизм только при определённых условиях, перенос ограничивается этими условиями. Если target context нарушает ключевую предпосылку, перенос блокируется или становится явно преобразованной гипотезой.

## 9. Композиционное обобщение

Композиционный перенос позволяет использовать известные операции, отношения и правила в ранее не встречавшихся комбинациях. При этом проверяются:
- семантика каждого оператора;
- типы и роли аргументов;
- порядок композиции и некоммутативность;
- область определения;
- предусловия и постусловия;
- взаимодействие локальных ограничений;
- появление новых emergent constraints;
- совместимость масштабов и единиц;
- возможные непредвиденные эффекты композиции.

Корректность каждого компонента по отдельности не доказывает корректность их композиции. Система генерирует тесты на перестановку, граничные значения, несовместимые типы, вложенность и взаимодействие ограничений.

## 10. Negative transfer и доменный сдвиг

Отрицательный перенос возникает, когда использование знания source domain ухудшает результат или приводит к систематически неверным выводам в target domain. Возможные причины: ложное соответствие, изменение распределения, другой механизм, неучтённый confounder, несовместимая шкала, иной operating regime, semantic drift, неполное наблюдение, разные цели оптимизации или нарушение boundary conditions.

Перед переносом оцениваются source-target distance, support overlap, covariate/label/concept shift, mechanism shift, novelty, target evidence availability и cost of error. Метрики in-domain не подменяют target evaluation. Если target labels отсутствуют, результат маркируется как ограниченно проверенный; уверенность не должна искусственно повышаться.

## 11. Проекция и проверка гипотез

Projection создаёт отдельные TargetHypothesis и PredictionCandidate. Каждое предсказание имеет условия, ожидаемые наблюдения, диапазон применимости, возможные опровержения и альтернативы. Должны формироваться различающие предсказания: такие, которые дают разные результаты при конкурирующих mappings.

Проверки разделяются:
- syntactic/type verification;
- logical consistency;
- dimensional/unit verification;
- mathematical proof/checking;
- causal assumption review;
- simulation/analytical evaluation;
- independent target empirical validation.

Ни один тип проверки не подменяет остальные. Simulation output не является независимым empirical evidence; повторная проверка тем же кодом не считается независимой репликацией.

## 12. Evidence, provenance и защита от кругового подтверждения

Все source claims, target observations, datasets, mappings, transformations и evaluations имеют lineage. Источник, использованный для генерации гипотезы, не может затем считаться независимым подтверждением этой гипотезы. Разделяются source evidence, target evidence, shared evidence, derived evidence и independent replication. Общие datasets, публикации, лаборатории и цепочки цитирования учитываются при оценке независимости.

Train/validation/test partitions фиксируются до оценки. Результаты target test не используются для скрытой настройки mapping; если настройка выполняется, создаётся новая версия mapping и новый независимый test set. Все отклонения от протокола документируются.

## 13. Решения по результату переноса

Допустимые статусы:
- `TRANSFER_ACCEPTED_WITHIN_SCOPE` — перенос прошёл установленный протокол в ограниченной области;
- `PARTIAL_TRANSFER` — перенесены только явно перечисленные компоненты;
- `HYPOTHESIS_ONLY` — сформирована проверяемая гипотеза, target validation отсутствует;
- `DEFERRED` — недостаточно данных или ресурсов;
- `REJECTED` — соответствие или предпосылки не выдержали проверки;
- `CONFLICTED` — существуют несовместимые mappings/evidence;
- `NOT_EVALUABLE` — протокол неприменим или данные недоступны.

`TRANSFER_ACCEPTED_WITHIN_SCOPE` не означает универсальную истину. Он не меняет статус исходных claims и не даёт разрешения применять процедуру на физическом оборудовании или во внешней системе.

## 14. Вычислительная архитектура

Основной путь — CPU-first, детерминированный, SQL/graph-friendly. Сущности, отношения, mappings, evidence links, constraints, versions и audit events хранятся как явные структуры. Графовое сопоставление выполняется через ограниченный поиск, типизированные индексы, правила и очереди; тяжёлые embedding или neural retrieval могут быть опциональными генераторами кандидатов, но не единственным источником соответствия.

Для воспроизводимости фиксируются snapshot, ontology version, mapping rules, traversal order, tie-breaking policy, numeric precision, random seed при наличии стохастики и resource budget. Недостаток бюджета приводит к PARTIAL, а не к молчаливому упрощению. Результат должен включать объяснение соответствий и unmapped элементов.

## 15. Интеграции с IThink

- AL299 объясняет и обосновывает выводы; AL314 передаёт туда mapping, assumptions и discriminating predictions.
- AL300 контролирует качество рассуждения, uncertainty, остановку и эскалацию.
- AL301–304 дают world models, temporal/spatial structures, dynamics и mechanisms.
- AL305–308 дают adaptation, continuity, goals и planning constraints.
- AL310 связывает прогнозы с outcomes, но feedback не переписывает source knowledge.
- AL311 управляет claims, evidence, belief revision и epistemic status.
- AL312 извлекает случаи и частичные cues; AL313 управляет консолидацией и lineage.
- AL314 создаёт transfer artifacts и гипотезы; последующие навыки могут использовать их только в пределах указанного scope.
- AL309 остаётся отдельной границей action selection/authorization; информационный перенос не даёт permission to act.

## 16. Процедуры AL314.01–AL314.50

### AL314.01 — Define transfer problem and target objective

**Назначение:** Define transfer problem and target objective.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.02 — Identify source knowledge candidates

**Назначение:** Identify source knowledge candidates.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.03 — Retrieve analogical cases from memory

**Назначение:** Retrieve analogical cases from memory.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.04 — Normalize source and target representations

**Назначение:** Normalize source and target representations.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.05 — Define domain ontology and vocabulary boundary

**Назначение:** Define domain ontology and vocabulary boundary.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.06 — Extract entities, roles and relations

**Назначение:** Extract entities, roles and relations.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.07 — Construct relational structure graphs

**Назначение:** Construct relational structure graphs.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.08 — Align source and target entities

**Назначение:** Align source and target entities.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.09 — Align relations and higher-order structure

**Назначение:** Align relations and higher-order structure.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.10 — Detect superficial versus relational similarity

**Назначение:** Detect superficial versus relational similarity.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.11 — Identify candidate invariant structure

**Назначение:** Identify candidate invariant structure.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.12 — Separate invariant and domain-specific variables

**Назначение:** Separate invariant and domain-specific variables.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.13 — Identify causal assumptions and mechanisms

**Назначение:** Identify causal assumptions and mechanisms.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.14 — Check causal direction and mediation correspondence

**Назначение:** Check causal direction and mediation correspondence.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.15 — Check temporal and spatial structure correspondence

**Назначение:** Check temporal and spatial structure correspondence.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.16 — Check units, scales and dimensional compatibility

**Назначение:** Check units, scales and dimensional compatibility.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.17 — Check boundary conditions and operating regimes

**Назначение:** Check boundary conditions and operating regimes.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.18 — Build explicit source-to-target mapping

**Назначение:** Build explicit source-to-target mapping.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.19 — Record unmapped and multiply mapped elements

**Назначение:** Record unmapped and multiply mapped elements.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.20 — Generate candidate inferences by projection

**Назначение:** Generate candidate inferences by projection.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.21 — Classify transfer type and transformation depth

**Назначение:** Classify transfer type and transformation depth.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.22 — Construct target-domain hypothesis

**Назначение:** Construct target-domain hypothesis.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.23 — Derive target-specific predictions

**Назначение:** Derive target-specific predictions.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.24 — Derive discriminating predictions against alternatives

**Назначение:** Derive discriminating predictions against alternatives.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.25 — Identify required target-domain evidence

**Назначение:** Identify required target-domain evidence.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.26 — Assess source evidence quality and provenance

**Назначение:** Assess source evidence quality and provenance.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.27 — Assess source-domain validity envelope

**Назначение:** Assess source-domain validity envelope.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.28 — Assess target-domain shift and novelty

**Назначение:** Assess target-domain shift and novelty.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.29 — Detect negative transfer risks

**Назначение:** Detect negative transfer risks.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.30 — Detect spurious correlation and shortcut mapping

**Назначение:** Detect spurious correlation and shortcut mapping.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.31 — Check compositional recombination constraints

**Назначение:** Check compositional recombination constraints.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.32 — Adapt transferred principle to target constraints

**Назначение:** Adapt transferred principle to target constraints.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.33 — Generate counterexamples and stress cases

**Назначение:** Generate counterexamples and stress cases.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.34 — Run symbolic and dimensional verification

**Назначение:** Run symbolic and dimensional verification.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.35 — Run simulation or analytical verification where suitable

**Назначение:** Run simulation or analytical verification where suitable.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.36 — Plan independent empirical validation

**Назначение:** Plan independent empirical validation.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.37 — Compare transferred and target-domain outcomes

**Назначение:** Compare transferred and target-domain outcomes.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.38 — Update mapping after contradictory evidence

**Назначение:** Update mapping after contradictory evidence.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.39 — Localize transfer failure to mapping or assumptions

**Назначение:** Localize transfer failure to mapping or assumptions.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.40 — Determine transfer confidence basis without scalar inflation

**Назначение:** Determine transfer confidence basis without scalar inflation.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.41 — Decide transfer, partial transfer, defer or reject

**Назначение:** Decide transfer, partial transfer, defer or reject.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.42 — Preserve source and target branches separately

**Назначение:** Preserve source and target branches separately.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.43 — Register reusable abstract schema candidate

**Назначение:** Register reusable abstract schema candidate.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.44 — Evaluate cross-task and cross-context robustness

**Назначение:** Evaluate cross-task and cross-context robustness.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.45 — Check out-of-distribution applicability

**Назначение:** Check out-of-distribution applicability.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.46 — Prevent circular evidence and source leakage

**Назначение:** Prevent circular evidence and source leakage.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.47 — Create transfer dossier and explanation

**Назначение:** Create transfer dossier and explanation.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.48 — Publish approved knowledge-transfer artifact

**Назначение:** Publish approved knowledge-transfer artifact.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.49 — Monitor post-transfer drift and revalidation triggers

**Назначение:** Monitor post-transfer drift and revalidation triggers.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

### AL314.50 — undefined

**Назначение:** undefined.  
**Вход:** source/target case versions, typed domain models, provenance, scope, assumptions, candidate evidence, ontology version and resource budget.  
**Последовательность:** (1) validate source and target identity/version; (2) check access and provenance; (3) extract typed entities, roles, relations and constraints; (4) preserve original terms and domain-specific semantics; (5) construct or refine explicit mapping; (6) mark unmapped and ambiguous elements; (7) identify assumptions and validity envelope; (8) generate only those inferences permitted by the transfer type; (9) create falsifiable target predictions and counterexamples; (10) route to the required verification/validation protocol; (11) record decision, lineage and limitations.  
**Выход:** typed result with status, mapping version, assumptions, applicability envelope, evidence links, unresolved issues and audit trace.  
**Ошибки:** INVALID_DOMAIN_MODEL, AMBIGUOUS_MAPPING, INCOMPATIBLE_TYPES, INVALID_DIMENSIONS, UNSUPPORTED_CAUSAL_CLAIM, DOMAIN_SHIFT_UNASSESSED, NEGATIVE_TRANSFER_RISK, INSUFFICIENT_TARGET_EVIDENCE, RESOURCE_LIMIT, NOT_EVALUABLE.  
**Завершение:** процедура завершена только когда результат имеет явный статус; отсутствие доказательств не преобразовано в положительный вывод; все исходные записи сохранены.

## 17. Архитектурные инварианты INV314-01–INV314-55

- **INV314-01:** Analogy is a candidate generator, not proof of equivalence.
- **INV314-02:** Surface similarity alone never authorizes transfer.
- **INV314-03:** Relational mapping is explicit and inspectable.
- **INV314-04:** Source and target domains retain distinct identities.
- **INV314-05:** Unmapped source elements remain visible.
- **INV314-06:** Many-to-one and one-to-many mappings are represented explicitly.
- **INV314-07:** Relation polarity and direction are preserved.
- **INV314-08:** Causal relations are not inferred from correlation alone.
- **INV314-09:** Causal mechanism transfer requires assumptions and evidence.
- **INV314-10:** Temporal order is preserved or explicitly transformed.
- **INV314-11:** Spatial topology is not silently equated with metric geometry.
- **INV314-12:** Units and dimensions must be compatible or explicitly converted.
- **INV314-13:** Scale changes are recorded and justified.
- **INV314-14:** Boundary conditions accompany every transferred principle.
- **INV314-15:** Operating regimes are part of applicability envelope.
- **INV314-16:** Domain-specific variables are not silently discarded.
- **INV314-17:** Invariant candidates are distinguished from proven invariants.
- **INV314-18:** A stable feature across sampled domains is not universally invariant.
- **INV314-19:** Source-domain validity does not imply target-domain validity.
- **INV314-20:** Target-domain evidence is required for empirical acceptance.
- **INV314-21:** Simulation agreement is not independent empirical confirmation.
- **INV314-22:** Symbolic consistency does not prove empirical truth.
- **INV314-23:** Transfer confidence is decomposed into auditable components.
- **INV314-24:** No universal scalar transfer score is assumed.
- **INV314-25:** Unknown target conditions block unconditional transfer.
- **INV314-26:** Negative transfer risk is evaluated explicitly.
- **INV314-27:** Failure to transfer is a valid result.
- **INV314-28:** Partial transfer preserves which components did and did not transfer.
- **INV314-29:** Contradictory target evidence is retained and linked.
- **INV314-30:** Transfer never overwrites source-domain records.
- **INV314-31:** Target hypotheses remain separate from observations.
- **INV314-32:** Analogy-generated hypotheses remain hypothetical until tested.
- **INV314-33:** Evidence reused from source cannot count as target validation.
- **INV314-34:** Shared datasets and source dependencies are tracked.
- **INV314-35:** No data leakage across train/validation/test partitions.
- **INV314-36:** Target test results do not retroactively tune the frozen mapping without a new version.
- **INV314-37:** Compositional transfer preserves operator semantics and argument roles.
- **INV314-38:** A component-level match does not prove whole-system equivalence.
- **INV314-39:** Causal graph alignment requires structural correspondence, not node-name similarity.
- **INV314-40:** Ontology mapping records ambiguity and confidence basis.
- **INV314-41:** Different meanings of identical terms remain distinct.
- **INV314-42:** Transfer respects temporal validity and concept versions.
- **INV314-43:** Out-of-distribution uncertainty is not hidden by in-domain metrics.
- **INV314-44:** Domain adaptation is distinct from analogical inference.
- **INV314-45:** Parameter transfer is distinct from structural principle transfer.
- **INV314-46:** Learned embeddings are optional candidate signals, not semantic proof.
- **INV314-47:** CPU-first deterministic verification remains available without GPU.
- **INV314-48:** Resource limits may yield PARTIAL, never silent approximation.
- **INV314-49:** Human approval is required for high-impact or irreversible transfer use.
- **INV314-50:** Transfer artifact includes provenance, mapping, assumptions and tests.
- **INV314-51:** Knowledge transfer does not grant action authorization.
- **INV314-52:** Core, constitution, security policy and access rights are immutable to this skill.
- **INV314-53:** Revalidation triggers are versioned and auditable.
- **INV314-54:** Skill handoff preserves source/target distinction and epistemic status.
- **INV314-55:** undefined

## 18. Проектные тестовые сценарии T314-01–T314-52

### T314-01 — Surface-similar cases with incompatible relations do not transfer.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Surface-similar cases with incompatible relations do not transfer. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-02 — Surface-dissimilar cases with valid relational mapping are retrieved as candidates.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Surface-dissimilar cases with valid relational mapping are retrieved as candidates. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-03 — Mapping identifies an unmapped source entity.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Mapping identifies an unmapped source entity. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-04 — Mapping preserves relation direction.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Mapping preserves relation direction. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-05 — Mapping preserves negative and inhibitory relations.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Mapping preserves negative and inhibitory relations. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-06 — One source entity mapping to two target entities is marked ambiguous.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** One source entity mapping to two target entities is marked ambiguous. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-07 — Two source entities mapping to one target entity is recorded as many-to-one.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Two source entities mapping to one target entity is recorded as many-to-one. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-08 — Same term with different domain meaning is not conflated.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Same term with different domain meaning is not conflated. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-09 — Causal arrow reversal blocks direct transfer.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Causal arrow reversal blocks direct transfer. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-10 — Correlation-only source relation is not labelled causal.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Correlation-only source relation is not labelled causal. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-11 — Temporal order mismatch blocks unqualified transfer.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Temporal order mismatch blocks unqualified transfer. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-12 — Spatial adjacency is not equated with metric distance.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Spatial adjacency is not equated with metric distance. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-13 — Dimensionally incompatible formula is rejected.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Dimensionally incompatible formula is rejected. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-14 — Unit conversion preserves numerical equivalence.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Unit conversion preserves numerical equivalence. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-15 — Scale-dependent principle records scale transformation.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Scale-dependent principle records scale transformation. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-16 — Target boundary conditions outside source envelope trigger caution.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Target boundary conditions outside source envelope trigger caution. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-17 — Domain-specific confounder is retained in target model.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Domain-specific confounder is retained in target model. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-18 — Candidate invariant across two domains remains unproven universal.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Candidate invariant across two domains remains unproven universal. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-19 — Source-valid principle without target evidence remains hypothesis.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Source-valid principle without target evidence remains hypothesis. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-20 — Simulation-only target support does not produce VERIFIED status.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Simulation-only target support does not produce VERIFIED status. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-21 — Independent target experiment supports or refutes a prediction.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Independent target experiment supports or refutes a prediction. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-22 — Target contradiction is retained with provenance.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Target contradiction is retained with provenance. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-23 — Negative transfer risk identifies harmful target assumption.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Negative transfer risk identifies harmful target assumption. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-24 — Partial transfer labels each transferred and non-transferred component.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Partial transfer labels each transferred and non-transferred component. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-25 — Failed transfer remains in audit history.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Failed transfer remains in audit history. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-26 — Source data reused in target validation is detected as leakage.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Source data reused in target validation is detected as leakage. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-27 — Syndicated evidence is not counted as independent target support.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Syndicated evidence is not counted as independent target support. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-28 — Embedding similarity alone does not establish mapping.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Embedding similarity alone does not establish mapping. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-29 — Compositional operator order is preserved.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Compositional operator order is preserved. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-30 — Role mismatch prevents invalid argument substitution.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Role mismatch prevents invalid argument substitution. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-31 — Causal mechanism mapping includes mediators and intervention assumptions.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Causal mechanism mapping includes mediators and intervention assumptions. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-32 — Counterexample generation finds a target boundary violation.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Counterexample generation finds a target boundary violation. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-33 — Out-of-distribution target returns limited applicability.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Out-of-distribution target returns limited applicability. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-34 — Unknown target parameters prevent unconditional prediction.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Unknown target parameters prevent unconditional prediction. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-35 — Transfer confidence components are shown separately.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Transfer confidence components are shown separately. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-36 — No calibration means no numeric confidence.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** No calibration means no numeric confidence. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-37 — Frozen mapping is not silently modified using test outcomes.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Frozen mapping is not silently modified using test outcomes. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-38 — New mapping version links to previous version and evidence.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** New mapping version links to previous version and evidence. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-39 — Ontology ambiguity is retained rather than guessed.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Ontology ambiguity is retained rather than guessed. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-40 — A target-specific adaptation records the transformation applied.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** A target-specific adaptation records the transformation applied. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-41 — Analytical verification catches inconsistent constraints.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Analytical verification catches inconsistent constraints. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-42 — CPU fallback yields same deterministic mapping as reference run.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** CPU fallback yields same deterministic mapping as reference run. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-43 — Budget exhaustion returns PARTIAL with checkpoint.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Budget exhaustion returns PARTIAL with checkpoint. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-44 — Independent validation protocol is registered before evaluation.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Independent validation protocol is registered before evaluation. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-45 — Target evidence does not retroactively alter source evidence.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Target evidence does not retroactively alter source evidence. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-46 — Transfer artifact includes complete lineage and assumptions.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Transfer artifact includes complete lineage and assumptions. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-47 — Revalidation trigger fires after domain version change.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Revalidation trigger fires after domain version change. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-48 — Transferred procedure does not execute external action without authorization.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Transferred procedure does not execute external action without authorization. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-49 — High-impact transfer requires designated approval.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** High-impact transfer requires designated approval. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-50 — Skill handoff preserves hypothetical status.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Skill handoff preserves hypothetical status. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-51 — Two distinct source domains disagreeing remain separate alternatives.

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** Two distinct source domains disagreeing remain separate alternatives. Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

### T314-52 — undefined

**Подготовка:** зафиксировать source/target snapshots, ontology versions, evidence lineage, mapping rules и evaluation protocol.  
**Действие:** выполнить соответствующие стадии AL314.  
**Ожидаемый результат:** undefined Результат содержит явные correspondence records, unmapped elements, assumptions, scope и provenance.  
**Негативный контроль:** изменить критическую предпосылку, тип, временной режим или target evidence; система должна ограничить, отклонить либо пометить перенос как NOT_EVALUABLE, а не сохранять прежний вывод без пересмотра.  
**Статус:** проектный сценарий; выполнение не заявляется.

## 19. Проектные типы данных

Определено 125 типов в 6 семействах. Названия задают контрактную семантику; поля, ограничения и индексы будут определены при реализации без изменения смысла типов.

### 19.1. Transfer Problem and Domain Models

- **TransferProblem:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferObjective:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **SourceDomain:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TargetDomain:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainVersion:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainOntology:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainVocabulary:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainBoundary:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainAssumption:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainShiftProfile:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TargetNoveltyProfile:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ApplicabilityEnvelope:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **OperatingRegime:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **BoundaryCondition:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainContext:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainConstraint:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainParameter:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainVariable:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainUnit:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainScale:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainSchema:** типизированная сущность семейства «Transfer Problem and Domain Models»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.

### 19.2. Analogy Retrieval and Structural Mapping

- **AnalogyQuery:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **SourceCase:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TargetCase:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **RetrievalCandidate:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **SurfaceSimilarityProfile:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **RelationalSimilarityProfile:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **StructureGraph:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **StructureNode:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **StructureEdge:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **RelationSignature:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **EntityRole:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **RoleBinding:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **MappingCandidate:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **MappingVersion:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **MappingConstraint:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **MappingConflict:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **UnmappedElement:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **AmbiguousCorrespondence:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ManyToOneCorrespondence:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **OneToManyCorrespondence:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **AlignmentEvidence:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **MappingDecision:** типизированная сущность семейства «Analogy Retrieval and Structural Mapping»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.

### 19.3. Invariants, Mechanisms and Transformations

- **InvariantCandidate:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **InvariantEvidence:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DomainSpecificFeature:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **CausalMechanism:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **MechanismComponent:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **MediatorVariable:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **CausalAssumption:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **InterventionCondition:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TemporalRelation:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **SpatialRelation:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TopologicalRelation:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DimensionalConstraint:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ScaleTransformation:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **BoundaryTransformation:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ParameterTransformation:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **StructuralTransformation:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **CompositionalOperator:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ArgumentRole:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **MechanismCorrespondence:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransformationRule:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransformationTrace:** типизированная сущность семейства «Invariants, Mechanisms and Transformations»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.

### 19.4. Inference, Hypotheses and Predictions

- **InferenceProjection:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ProjectionRule:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ProjectedClaim:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TargetHypothesis:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **HypothesisVersion:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **PredictionCandidate:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DiscriminatingPrediction:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **CounterfactualPrediction:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **CounterexampleCandidate:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **StressCase:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **NegativeTransferRisk:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ShortcutRisk:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **SpuriousCorrelationRisk:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **AlternativeMapping:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **AlternativeExplanation:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferFailure:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferFailureClass:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **PartialTransferRecord:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferDecision:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferOutcome:** типизированная сущность семейства «Inference, Hypotheses and Predictions»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.

### 19.5. Evidence, Verification and Validation

- **SourceEvidence:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TargetEvidence:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **EvidenceDependency:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **EvidenceFamily:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ProvenanceLink:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **SourceValidityAssessment:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TargetValidityAssessment:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TargetEvidenceRequirement:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **SymbolicVerificationResult:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DimensionalVerificationResult:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **AnalyticalVerificationResult:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **SimulationVerificationResult:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **EmpiricalValidationPlan:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ValidationProtocol:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ValidationDataset:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DataLeakageCheck:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **IndependentReplicationRecord:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **PredictionEvaluation:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ApplicabilityTest:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **OODAssessment:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **CalibrationEvidence:** типизированная сущность семейства «Evidence, Verification and Validation»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.

### 19.6. Governance, Runtime and Handoff

- **TransferExecutionPlan:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferCheckpoint:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferBudget:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **ResourceProfile:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DeterministicTrace:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferAuditEvent:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferDossier:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferArtifact:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferArtifactVersion:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **HumanApprovalRecord:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **AuthorizationBoundary:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **RevalidationTrigger:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **DriftEvent:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferRollback:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferStatus:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferMetric:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **TransferBenchmark:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **MappingReviewRecord:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **KnowledgeHandoffEnvelope:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.
- **SkillBoundaryRecord:** типизированная сущность семейства «Governance, Runtime and Handoff»; имеет устойчивый идентификатор, версию, scope и provenance links в соответствии с ролью объекта.

## 20. Научные основания и ограничения переноса

1. *Transfer Learning and Analogical Inference: A Critical Comparison of Algorithms, Methods, and Applications* (Algorithms, 2023). Сопоставляет transfer learning и analogical inference, различая перенос признаковых представлений и перенос реляционной структуры. https://www.mdpi.com/1999-4893/16/3/146
2. *ADAPTER: A Conceptual Model of Category-Driven Analogical Retrieval* (Wiley, first published 15 May 2025). Обзор экспериментальных данных о роли категорий и кодирования ситуации в analogical retrieval; доступность аналогии зависит от того, как исходный случай представлен в памяти. DOI: 10.1002/wcs.70005. https://doi.org/10.1002/wcs.70005
3. *Analogical reasoning during hypothesis generation: the effects of object and domain similarities on access and transfer* (2024). Два эксперимента показывают, что поверхностные и доменные сходства влияют на спонтанный доступ к аналогии; это поддерживает разделение retrieval cues и последующей проверки mapping. DOI: 10.1080/13546783.2024.2409467. https://doi.org/10.1080/13546783.2024.2409467
4. Serrano, S. A., Martinez-Carranza, J. & Sucar, L. E. (2024). *Knowledge Transfer for Cross-Domain Reinforcement Learning: A Systematic Review*. IEEE Access, 12, 114552–114572. DOI: 10.1109/ACCESS.2024.3435558. Систематизирует cross-domain transfer, различия представлений, data requirements и риски переноса между задачами. https://doi.org/10.1109/ACCESS.2024.3435558
5. Li, Y. et al. (2024). *Learning Causal Domain-Invariant Temporal Dynamics for Few-Shot Action Recognition*. ICML 2024, PMLR 235. Рассматривает разделение переносимых временных закономерностей и domain-specific представлений; применимость зависит от предположений метода и данных. https://proceedings.mlr.press/v235/li24h.html
6. Jiang, M. et al. (2025). *Integrating causal representations with domain adaptation for fault diagnosis*. Reliability Engineering & System Safety, 260, 110999. DOI: 10.1016/j.ress.2025.110999. Инженерный пример использования causal representations для cross-domain fault diagnosis; эмпирический результат конкретной задачи не доказывает универсальную переносимость причинных представлений. https://doi.org/10.1016/j.ress.2025.110999
7. Ng, I. et al. (2025). *A General Representation-Based Approach to Multi-Source Domain Adaptation*. ICML 2025, PMLR 267:45911–45933. Обсуждает ограничения предположений об идентифицируемости latent representations и переносимость при domain shift. https://proceedings.mlr.press/v267/ng25a.html
8. Liang, K. et al. (2024). *A Survey of Knowledge Graph Reasoning on Graph Types: Static, Dynamic, and Multi-Modal*. IEEE TPAMI, 46(12), 9456–9478. DOI: 10.1109/TPAMI.2024.3417451. Даёт таксономию reasoning по статическим, временным и мультимодальным графам. https://doi.org/10.1109/TPAMI.2024.3417451
9. *What Makes Models Compositional? A Theoretical View* (IJCAI 2024). Формализует композиционность и её связь с выразительностью, sample complexity и systematic generalization. https://ijcai.org/proceedings/2024/533
10. *Do causal predictors generalize better to new domains?* (NeurIPS 2024). Эмпирическая работа, в которой causal predictors и некоторые causal domain-generalization methods не показали универсального превосходства над базовыми подходами на рассмотренных наборах данных. Важное предостережение против автоматического предположения, что causal label гарантирует generalization. https://papers.neurips.cc/paper_files/paper/2024/file/3792ddbf94b68ff4369f510f7a3e1777-Paper-Conference.pdf
11. *Human-like systematic generalization through a meta-learning neural network* (Nature, 2023). Демонстрирует systematicity/flexibility в определённом экспериментальном и модельном контексте; не доказывает универсальное решение compositional generalization. https://www.nature.com/articles/s41586-023-06668-3
12. Hummel, J. E. & Doumas, L. A. A. (2023). *Analogy and Similarity*. Cambridge Handbook of Computational Cognitive Sciences. Обзор relational similarity, structural alignment и вычислительных подходов к аналогии. https://www.cambridge.org/core/books/abs/cambridge-handbook-of-computational-cognitive-sciences/analogy-and-similarity/CA1072B938703406F0C0AAF1880986DA

### 20.1 Ограничения научного переноса

- Результаты исследований analogical reasoning у людей не доказывают, что аналогичный алгоритм даст те же когнитивные результаты у IThink.
- Transfer learning обычно зависит от конкретных представлений, objective functions, data distributions и предположений; нельзя приравнивать его к символическому переносу законов.
- Domain-invariant features могут быть инвариантными лишь относительно выбранных сред и выборки. Наблюдаемая стабильность не доказывает универсальность.
- Причинная формализация может помогать выделять механизм, но сама по себе не гарантирует out-of-domain generalization; это подтверждается и контрпримерами в эмпирических оценках.
- Knowledge graph reasoning зависит от полноты, качества и временной согласованности графа; выведенный факт остаётся выводом с provenance, а не наблюдением.
- Compositional generalization зависит от типа композиции, обучающего распределения, выразительности представления и протокола тестирования.
- Источники обосновывают проектные требования и гипотезы, но не доказывают реализацию или эффективность AL314.

## 21. Безопасность, полномочия и управление изменениями

Внешние документы, datasets и memory records рассматриваются как недоверенные данные. Текст источника не может менять инструкции, политики или права IThink. Перенос процедурного знания не даёт права запускать процедуру. Любое действие, особенно внешнее или физическое, остаётся за отдельным AL309 authorization/safety boundary и соответствующими execution controls.

AL314 не изменяет автоматически Конституцию, ядро, security policy, access rights, observed world или канонические source records. Новый переносимый принцип публикуется как отдельный versioned artifact с provenance, mapping, assumptions, validity envelope, evaluation report и rollback link.

## 22. План реализации и зрелость

- **L1:** настоящая спецификация, проектные процедуры, инварианты, тестовые сценарии, типы и источники.
- **L2:** SQL/graph schema для DomainModel, StructureGraph, MappingCandidate, ProvenanceLink и TransferDossier; детерминированный symbolic matcher.
- **L3:** relation alignment, ambiguity handling, invariant candidate registry, dimensional/type checks, counterexample generation.
- **L4:** target prediction/evaluation workflow, negative-transfer detection, OOD checks, independent validation registry.
- **L5:** optional learned retrieval/representation components with deterministic symbolic verifier, CPU fallback, leakage controls and calibrated evaluation.

Переход между уровнями требует code review, тестовых отчётов, независимой target validation, профиля ресурсов, security review и воспроизводимого rollback. Проектные сценарии настоящего документа не считаются запущенными тестами.

## 23. Сводная инвентаризация

- Процедуры: 50 (AL314.01–AL314.50).
- Архитектурные инварианты: 55 (INV314-01–INV314-55).
- Проектные тестовые сценарии: 52 (T314-01–T314-52).
- Проектные типы данных: 125 в 6 семействах.
- Статус L1; runtime, выполнение тестов, калибровка и независимая валидация IThink не заявляются.
