# AL-144 — Причинное объяснение, проверка рассуждений и доказательные цепочки

**Идентификатор:** AL-144  
**Статус:** L1 — подробная процедурная спецификация  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Связи:** AL-131 (синтез и фальсификация гипотез), AL-135 (исследовательский цикл), AL-136 (причинная модель мира), AL-138 (модель наблюдателя и эпистемическое состояние), AL-139 (самомодель и метакогнитивный мониторинг), AL-140 (память и происхождение записей), AL-142 (цели и планы), AL-143 (выбор и decision record).  
**Зрелость:** L1 specification. 240 процедурных шагов, 64 инварианта, 48 запланированных экспериментов. Эксперименты не выполнены. Компоненты ниже — проектные контракты, не утверждение об их реализации.

---

## 1. Назначение

AL-144 создаёт проверяемое представление того, почему система приняла конкретное решение, сформировала вывод, предпочла гипотезу, выбрала план или изменила прежнее убеждение.

Система должна уметь:
- восстановить фактическую последовательность доступных ей вычислительных и информационных событий;
- связать выводы с исходными свидетельствами и преобразованиями;
- различать причинную зависимость, логическое следование, статистическую ассоциацию и временную последовательность;
- проверять корректность каждого перехода;
- выявлять скрытые предпосылки, пропущенные звенья, противоречия и невалидные обобщения;
- строить альтернативные объяснения;
- формировать контрпримеры и условия опровержения;
- показывать границы доказательства;
- выдавать объяснение, соответствующее реальной трассе, а не реконструированное задним числом;
- объяснять человеку как результат, так и неопределённость и ограничения.

AL-144 не является просто генератором естественно-языкового текста. Первичный объект — формальная, типизированная, версионируемая структура доказательных оснований. Естественно-языковое объяснение строится из неё.

## 2. Основная проблема: объяснение не равно доказательству

Необходимо различать пять объектов:

1. **Execution trace:** какие вычислительные и информационные операции фактически были выполнены.
2. **Reasoning trace:** какие представления, правила, данные и промежуточные выводы участвовали в переходах.
3. **Causal model:** какие причинные связи предполагаются или подтверждены в модели мира.
4. **Justification graph:** какие premises поддерживают конкретное заключение и по каким правилам.
5. **Human-readable explanation:** представление выбранных частей трассы человеку.

Эти объекты связаны, но не взаимозаменяемы.

Убедительное текстовое объяснение не доказывает, что именно описанная цепочка вызвала выбор. Логическое доказательство корректности вывода не доказывает истинность его premises. Причинная модель не доказывает идентифицируемость эффекта без соответствующих предположений. Временная последовательность событий не доказывает причинность.

## 3. Архитектурные принципы

### 3.1. Provenance-first

Каждый claim, premise, inference, transformation, rule application and conclusion должен иметь происхождение. Запись без происхождения может быть гипотезой или неизвестным, но не подтверждённым основанием.

### 3.2. Trace before narrative

Система сначала строит и проверяет структурированную трассу, затем формирует текст. Нельзя позволять языковому генератору придумывать отсутствующие операции или источники.

### 3.3. Фактический след отдельно от нормативного обоснования

Execution trace описывает, что произошло. Justification graph описывает, почему вывод логически поддерживается заданными premises. Causal explanation описывает, почему событие произошло в причинной модели. Нельзя смешивать эти три вида.

### 3.4. Локальная проверяемость

Каждый переход имеет тип, входы, правило, предпосылки, результат, scope и проверяемый контракт. Если переход не проверяем, его статус unknown/unverified.

### 3.5. Неизвестное сохраняется

Отсутствие данных не означает ложность утверждения. Неполная трасса не доказывает, что событие не происходило. Отсутствие контрпримера в ограниченном поиске не доказывает универсальность гипотезы.

### 3.6. Несколько объяснений

Один результат может иметь несколько совместимых объяснений. AL-144 сохраняет альтернативные причинные и логические модели, а не выбирает одну только за простоту или удобство.

### 3.7. Раздельные критерии качества

Объяснение оценивается по:
- faithfulness to trace;
- logical validity;
- evidential support;
- causal validity/identifiability;
- completeness within scope;
- robustness;
- uncertainty calibration;
- understandability for recipient.

Эти критерии не сводятся автоматически к одному баллу.

### 3.8. Никакой ретроспективной подмены

Новые данные могут улучшить объяснение, но не должны изменять историческую запись того, что система знала и использовала в момент решения.

## 4. Термины

**Claim** — формализованное утверждение с субъектом, предикатом, объектом, scope и временной привязкой.

**Premise** — исходное утверждение, используемое правилом вывода.

**Inference** — переход от premises к conclusion по заданному правилу.

**Derivation** — упорядоченная цепочка inference steps.

**Justification** — структура оснований, поддерживающих claim в заданной логической системе.

**Execution trace** — запись фактически выполненных операций и событий.

**Reasoning trace** — запись вычислительных переходов, повлиявших на состояние представлений и выводов.

**Causal explanation** — объяснение события через причинный механизм, intervention или counterfactual в явно заданной модели.

**Contrastive explanation** — ответ на вопрос «почему результат Y, а не Y'?» с явным comparator.

**Counterexample** — пример, опровергающий универсальное или ограниченное утверждение в заданном scope.

**Assumption** — условие, принятое для вывода и не доказанное самим выводом.

**Warrant** — правило или принцип, связывающий premise с conclusion.

**Defeater** — свидетельство или аргумент, подрывающий premise, warrant или вывод.

**Undercutter** — аргумент против применимости правила перехода.

**Rebuttal** — аргумент в пользу несовместимого заключения.

**Evidence bundle** — набор свидетельств с provenance, scope и оценками качества.

**Proof object** — формальная структура, проверяемая независимым verifier в конкретной логике.

**Certificate** — проверяемое свидетельство того, что заданное свойство выполнено при перечисленных предположениях.

**Explanation fidelity** — соответствие объяснения фактическому процессу и исходному объекту объяснения.

**Explanation completeness** — покрытие всех существенных звеньев в заявленном scope.

**Causal identification** — возможность определить causal quantity из данных и предположений.

**Epistemic status** — известный статус claim: observed, derived, supported, disputed, hypothetical, refuted, unknown, etc.

## 5. Канонические структуры данных

### 5.1. ClaimRecord

- claim_id, version;
- subject, predicate, object;
- formal_expression;
- semantic_type;
- quantifier_scope;
- domain_scope;
- temporal_scope;
- modal_status;
- epistemic_status;
- source_refs[];
- contradiction_refs[];
- confidence_representation;
- owner;
- provenance;
- validity_conditions;
- supersedes_ref.

### 5.2. PremiseRecord

- premise_id;
- claim_ref;
- source_type: observation, measurement, definition, axiom, assumption, prior_result, derived_claim;
- source_ref;
- collection_method;
- timestamp;
- scope;
- reliability limitations;
- independence_group;
- verification_status;
- admissibility_conditions;
- provenance chain.

### 5.3. InferenceStep

- inference_id;
- input_claim_refs[];
- rule_id and rule_version;
- substitution/environment;
- side_conditions[];
- output_claim_refs[];
- derivation_trace;
- verifier_ref;
- validity_status;
- scope;
- assumptions[];
- resource_cost;
- timestamp;
- provenance.

### 5.4. RuleRecord

- rule_id, version;
- formal_definition;
- logic/system;
- premises schema;
- conclusion schema;
- side conditions;
- soundness status;
- completeness status where applicable;
- domain and type restrictions;
- termination properties;
- implementation ref;
- independent verifier;
- proof/source;
- known limitations.

### 5.5. ReasoningTrace

- trace_id, version;
- decision_or_task_ref;
- runtime identity/build;
- ordered events;
- input snapshots;
- operation IDs;
- intermediate state refs;
- rule applications;
- tool calls/results;
- branch decisions;
- discarded branches;
- errors/retries;
- timestamps/clock basis;
- missing segments;
- integrity checks;
- trace completeness status.

### 5.6. JustificationGraph

- graph_id;
- target_claim_ref;
- nodes: claims, premises, rules, assumptions, defeaters;
- typed edges: supports, derives, depends_on, contradicts, defeats, undercuts, qualifies;
- graph scope;
- unresolved nodes;
- cycles and fixed-point policy;
- completeness status;
- provenance;
- version.

### 5.7. CausalExplanationRecord

- explanation_id;
- explanandum event/outcome;
- causal model ref and version;
- structural assumptions;
- candidate causes;
- causal paths;
- intervention query;
- counterfactual query;
- identification status;
- confounder assumptions;
- mediator/collider handling;
- alternative models;
- uncertainty;
- scope and time horizon;
- falsification tests;
- provenance.

### 5.8. ExplanationRecord

- explanation_id, version;
- explanandum_ref;
- recipient profile;
- explanation type;
- trace_ref;
- justification_graph_ref;
- evidence_bundle_ref;
- causal_explanation_ref;
- selected premises;
- omitted premises with reason;
- conclusion;
- assumptions;
- uncertainty;
- counterarguments;
- limitations;
- fidelity assessment;
- completeness assessment;
- readability assessment;
- verifier results;
- audit ref.

### 5.9. Proof and verification records

- **ProofObject:** formal system, statement, premises, proof steps, proof checker, checker version, result.
- **ProofCertificate:** claim, certificate format, checker, assumptions, scope, result.
- **CounterexampleRecord:** target claim, witness, validity checks, scope, source.
- **DefeaterRecord:** target premise/rule/conclusion, defeater type, evidence, status.
- **ExplanationAudit:** claim coverage, trace alignment, logical validation, causal validity, omissions, unresolved objections.
- **ArgumentationFramework:** arguments, attack/support relations, semantics, extensions, grounded/preferred/stable status where applicable.
- **ExplanationComparison:** alternative explanations, criteria, incomparable dimensions, sensitivity and selected presentation.
- **TraceIntegrityRecord:** hash/chaining/signature where available, missing segments, tamper evidence and limits.

## 6. Типы рассуждения, которые нельзя смешивать

### 6.1. Deduction

При истинных premises и sound inference rules conclusion следует логически. Дедукция не подтверждает истинность исходных premises.

### 6.2. Induction

Обобщение по конечным наблюдениям. Результат ограничен выборкой, distribution, measurement process and scope. Конечный набор примеров не доказывает универсальное утверждение без дополнительных оснований.

### 6.3. Abduction

Вывод к возможному лучшему объяснению. Это генерация/сравнение объясняющих гипотез, а не дедуктивное доказательство. Несколько гипотез могут объяснять одно наблюдение.

### 6.4. Analogy

Перенос структуры между доменами. Аналогия создаёт candidate mapping; она не подтверждает истинность перенесённого причинного закона без проверки.

### 6.5. Causal inference

Требует causal model, identification assumptions and suitable evidence. Association alone is insufficient.

### 6.6. Probabilistic inference

Зависит от probability model, priors, likelihood and calibration. Posterior probability не равна логической доказанности.

### 6.7. Program execution

Факт выполнения команды подтверждается runtime trace, но не доказывает, что её спецификация корректна или что внешний эффект произошёл.

Каждый inference step обязан указывать тип рассуждения. Смешанный вывод разбивается на отдельные переходы.

## 7. Архитектура доказательной цепочки

Цепочка имеет вид:

**Source/Observation → Typed Claim → Premise Qualification → Rule/Warrant → Inference Step → Intermediate Claim → Defeater/Counterexample Search → Independent Verification → Scoped Conclusion → Explanation Rendering**

Для причинного объяснения отдельный путь:

**Explanandum → Candidate Causal Model → Assumptions/Identification → Causal Query → Interventional/Counterfactual Analysis → Alternative Model Check → Robustness/Negative Controls → Scoped Causal Claim**

Цепочки могут пересекаться, но не должны сливаться в одну неразличимую последовательность.

## 8. Проверка причинного объяснения

AL-144 использует причинную модель AL-136 и обязана проверять:
- определение explanandum;
- временной порядок;
- causal graph/structural equations;
- confounders;
- mediators;
- colliders;
- selection bias;
- feedback loops;
- measurement model;
- interventions;
- counterfactual semantics;
- identification assumptions;
- positivity/overlap where relevant;
- invariance across environments;
- alternative causal models;
- sensitivity to unmeasured confounding.

Возможные статусы:
- causal_claim_identified_under_assumptions;
- interventional_evidence_supported;
- observational_association_only;
- model_dependent_counterfactual;
- not_identifiable;
- conflicting_models;
- insufficient_evidence;
- falsified_in_scope.

Причинное объяснение должно содержать явное указание того, что именно подтверждено и какие предположения необходимы.

## 9. Формальная проверка логики

Каждый rule application проходит:
1. проверку типов;
2. проверку числа и структуры premises;
3. проверку substitutions;
4. проверку side conditions;
5. проверку scope;
6. проверку применимости rule version;
7. проверку вывода независимым verifier, если существует;
8. фиксацию результата и ограничений.

Поддерживаются отдельные logical profiles:
- propositional logic;
- first-order logic;
- typed lambda/calculus fragments;
- arithmetic theories;
- temporal logic;
- modal/epistemic fragments;
- probabilistic logic;
- defeasible/non-monotonic logic;
- domain-specific rule systems.

Нельзя применять правила из одной логики к формулам другой без явного translation contract. Soundness checker зависит от формальной системы и не распространяется автоматически на неформализованные premises.

## 10. Аргументация и противоречия

Для каждого важного заключения создаётся аргументационный граф:
- support;
- attack;
- rebuttal;
- undercut;
- qualification;
- dependency.

Система должна различать:
- конфликт фактов;
- несовместимые определения;
- разный temporal scope;
- разные assumptions;
- несовместимые causal models;
- разные normative preferences;
- логическую ошибку;
- недействительное правило;
- недопустимое обобщение.

Противоречие не устраняется удалением неудобной записи. Оно хранится с provenance и статусом разрешения.

Если используется non-monotonic reasoning, система сохраняет defeasible rules и условия отмены заключения. Ранее поддержанное заключение может быть отозвано при появлении defeater, но историческая запись остаётся неизменной.

## 11. Контрпримеры и фальсификация

Для каждого claim определяется:
- quantifier;
- scope;
- assumptions;
- observable consequences;
- possible counterexample class;
- search method;
- search completeness;
- independent oracle.

Поиск контрпримеров ограничивается бюджетом. Отсутствие контрпримера при неполном поиске означает «не найден в проверенной области», а не «невозможен».

Counterexample должен пройти независимую проверку: корректность данных, соблюдение предпосылок, вычисление результата и принадлежность заявленному scope.

AL-131 предоставляет синтез и фальсификацию гипотез; AL-144 добавляет связь найденного контрпримера с конкретными звеньями объяснения и выводами, которые он опровергает.

## 12. Faithfulness и проверка self-explanation

Самоотчёт модели не принимается как достаточная запись её внутренних причин. Для каждого объяснения определяется target:
- source-code execution;
- deterministic runtime trace;
- symbolic derivation;
- decision record;
- learned model behavior;
- human-authored reasoning;
- hybrid workflow.

Проверка faithfulness зависит от target. Если внутренние состояния недоступны, система сообщает это ограничение. Она может объяснить наблюдаемую decision trace, но не заявлять доступ к скрытым внутренним механизмам.

Обязательные тесты:
- explanation deletion/insertion;
- premise ablation;
- rule substitution;
- trace replay;
- counterfactual input perturbation;
- decision outcome consistency;
- branch coverage;
- explanation invariance where expected;
- explanation sensitivity where required.

Текстовая правдоподобность, согласие человека и уверенность генератора не заменяют fidelity tests.

## 13. Объяснение человеку

Рендерер строит разные уровни:
1. краткий ответ;
2. цепочка ключевых оснований;
3. полная доказательная трасса;
4. технические premises/rules/proof objects;
5. неопределённости, противоречия и альтернативы;
6. способы проверить или опровергнуть вывод.

Сокращение представления допустимо только как presentation layer: исходный доказательный объект остаётся полным и доступным. Удалённые из краткого объяснения звенья не удаляются из underlying graph.

Для каждого omitted item фиксируется причина: нерелевантность к вопросу, повторение, уровень детализации или ограничение доступа. Существенные ограничения и противоречия нельзя скрывать ради понятности.

## 14. Связь с памятью и самомоделью

AL-140 хранит:
- первоначальные premises;
- версии rules;
- reasoning/execution traces;
- decisions;
- explanations;
- defeaters;
- outcomes;
- revisions;
- provenance lineage.

AL-139 хранит границы того, что система действительно способна наблюдать и проверять. Объяснение должно указывать:
- какой инструмент выполнил проверку;
- какая версия verifier использовалась;
- какие данные были доступны;
- какие звенья не наблюдались;
- какие способности только описаны, но не подтверждены.

Самомодель не может сертифицировать собственную корректность без независимого verifier или внешнего oracle.

## 15. Предлагаемые runtime-компоненты

Все компоненты ниже — проектные предложения:

1. ClaimRegistry
2. ClaimTypeChecker
3. ClaimScopeResolver
4. PremiseRegistry
5. PremiseProvenanceResolver
6. EvidenceToClaimMapper
7. InferenceRuleRegistry
8. RuleApplicabilityChecker
9. RuleSoundnessCatalog
10. InferenceStepExecutor
11. InferenceStepVerifier
12. DerivationGraphBuilder
13. ReasoningTraceRecorder
14. ExecutionTraceAdapter
15. TraceCompletenessAuditor
16. TraceIntegrityVerifier
17. JustificationGraphBuilder
18. JustificationCoverageChecker
19. AssumptionExtractor
20. HiddenPremiseDetector
21. WarrantRegistry
22. DefeaterDetector
23. RebuttalGenerator
24. UndercutterAnalyzer
25. ArgumentationGraphBuilder
26. ArgumentationSemanticsEvaluator
27. ContradictionClassifier
28. ContradictionRegistry
29. CausalExplanationBuilder
30. CausalIdentificationAuditor
31. CounterfactualQueryValidator
32. CausalModelComparator
33. ConfoundingAssumptionAuditor
34. CausalSensitivityAnalyzer
35. TemporalOrderValidator
36. LogicalScopeValidator
37. QuantifierScopeChecker
38. TypePreservingTranslator
39. ProofObjectBuilder
40. ProofCertificateChecker
41. IndependentVerifierRouter
42. CounterexampleGenerator
43. CounterexampleValidator
44. FalsificationCoverageAuditor
45. ExplanationFaithfulnessAuditor
46. ExplanationCompletenessAuditor
47. ExplanationRobustnessTester
48. ExplanationRenderer
49. RecipientModelAdapter
50. ExplanationOmissionAuditor
51. ExplanationComparisonEngine
52. AlternativeExplanationRegistry
53. ReasoningErrorClassifier
54. DerivationReplayEngine
55. ClaimRevisionManager
56. DefeaterPropagationEngine
57. ExplanationVersionManager
58. EvidenceLineageAuditor
59. DecisionTraceLinker
60. MemoryProvenanceAdapter
61. MetacognitiveBoundaryChecker
62. ExplanationAuditReporter
63. ProofResourceBudgetController
64. ReasoningTraceRetentionManager
65. ExplanationGovernanceGate

## 16. Процедурный алгоритм

### A. Постановка задачи объяснения

1. Получить explanandum: decision, claim, prediction, action or event.
2. Создать explanation request ID.
3. Зафиксировать инициатора запроса.
4. Определить recipient and required detail.
5. Определить target system/process.
6. Определить, требуется causal, logical, procedural, evidential or contrastive explanation.
7. Зафиксировать scope.
8. Зафиксировать temporal horizon.
9. Определить decision/task reference.
10. Получить immutable source snapshot.
11. Получить runtime identity/build if applicable.
12. Получить trace availability status.
13. Зафиксировать inaccessible internals.
14. Определить required evidence.
15. Определить proof/verification budget.
16. Определить privacy and access constraints.
17. Создать ExplanationRequest.
18. Запретить генерацию narrative до trace acquisition.
19. Сохранить исходную формулировку вопроса.
20. Проверить, что explanandum не подменён соседним утверждением.

### B. Сбор и фиксация трассы

21. Получить execution trace.
22. Получить reasoning trace.
23. Получить AL-143 DecisionRecord, если объясняется решение.
24. Получить AL-142 plan trace, если объясняется план.
25. Получить AL-131 hypothesis derivation, если объясняется гипотеза.
26. Получить AL-136 causal model version.
27. Получить AL-138 observer/measurement context.
28. Получить AL-139 competence and runtime self-model.
29. Получить AL-140 memory provenance.
30. Проверить trace identity.
31. Проверить timestamps and clock basis.
32. Проверить ordering guarantees.
33. Проверить missing segments.
34. Проверить retries and failed branches.
35. Проверить intermediate state references.
36. Проверить tool results and external evidence.
37. Проверить immutable input snapshots.
38. Проверить integrity metadata.
39. Выделить unobserved/internal unavailable operations.
40. Установить trace completeness status.

### C. Нормализация claims and premises

41. Извлечь claims из исходных records.
42. Сохранить exact source span/reference.
43. Присвоить claim ID.
44. Определить subject.
45. Определить predicate.
46. Определить object.
47. Определить semantic type.
48. Определить quantifier.
49. Определить temporal scope.
50. Определить domain scope.
51. Определить modality.
52. Определить epistemic status.
53. Выделить premises.
54. Различить observation, measurement, definition, assumption and derived claim.
55. Привязать premise к source.
56. Проверить provenance chain.
57. Проверить independence group.
58. Проверить measurement method.
59. Зафиксировать uncertainty.
60. Выделить unsupported claims.
61. Сохранить ambiguous terms.
62. Проверить consistency of identifiers.
63. Не исправлять исходное свидетельство при нормализации.
64. Сохранить mapping normalized claim ↔ source.

### D. Реконструкция переходов рассуждения

65. Упорядочить trace events.
66. Выделить state transitions.
67. Выделить rule applications.
68. Выделить computational transformations.
69. Выделить branch conditions.
70. Выделить rejected branches.
71. Выделить intermediate conclusions.
72. Связать inputs and outputs.
73. Определить inference type.
74. Разделить deduction and induction.
75. Разделить abduction and analogy.
76. Разделить causal inference and association.
77. Разделить probabilistic update and logical entailment.
78. Связать rule version.
79. Зафиксировать substitutions.
80. Зафиксировать side conditions.
81. Выделить implicit assumptions.
82. Выделить missing premises.
83. Выделить unexplained jumps.
84. Создать InferenceStep records.
85. Построить preliminary DerivationGraph.

### E. Проверка логических правил

86. Проверить type compatibility.
87. Проверить premise arity.
88. Проверить variable bindings.
89. Проверить substitution validity.
90. Проверить quantifier scope.
91. Проверить temporal scope.
92. Проверить domain scope.
93. Проверить rule side conditions.
94. Проверить rule version.
95. Проверить formal logic profile.
96. Проверить translation contracts.
97. Проверить whether premises entail conclusion.
98. Запустить independent proof checker, если доступен.
99. Проверить proof object integrity.
100. Зафиксировать checker version.
101. Отделить proof validity от premise truth.
102. Отделить soundness theorem от implementation correctness.
103. Проверить arithmetic/units where relevant.
104. Проверить termination and resource limits.
105. Сохранить failed proof attempts.
106. Пометить непроверяемые переходы unknown.
107. Не подменять отсутствие verifier положительным результатом.
108. Сформировать logical verification report.

### F. Причинный анализ

109. Определить explanandum event.
110. Определить causal query.
111. Получить structural causal model.
112. Проверить variable definitions.
113. Проверить graph acyclicity where required by model.
114. Выявить possible confounders.
115. Выявить mediators.
116. Выявить colliders.
117. Проверить selection bias.
118. Проверить measurement model.
119. Проверить temporal ordering.
120. Проверить feedback representation.
121. Зафиксировать identification assumptions.
122. Проверить positivity/overlap assumptions where applicable.
123. Различить observational query and intervention query.
124. Различить intervention and counterfactual.
125. Проверить counterfactual semantics.
126. Построить alternative causal models.
127. Проверить observational equivalence.
128. Проверить invariance across environments.
129. Выполнить negative control/placebo tests where applicable.
130. Выполнить sensitivity to unmeasured confounding.
131. Проверить model scope.
132. Проверить whether effect is identifiable.
133. Присвоить causal claim status.
134. Сохранить unsupported causal assumptions.
135. Сформировать CausalExplanationRecord.

### G. Аргументация и противоречия

136. Построить support edges.
137. Построить attack edges.
138. Выделить rebuttals.
139. Выделить undercutters.
140. Выделить defeaters.
141. Проверить semantic contradiction.
142. Проверить temporal contradiction.
143. Проверить scope mismatch.
144. Проверить definition mismatch.
145. Проверить evidence dependency.
146. Проверить incompatible assumptions.
147. Проверить conflicting causal models.
148. Проверить normative conflict.
149. Не смешивать factual and preference conflict.
150. Применить declared argumentation semantics.
151. Зафиксировать grounded/preferred/stable extension status where used.
152. Сохранить unresolved attacks.
153. Не удалять unsupported side только из-за низкого score.
154. Выделить assumptions vulnerable to defeaters.
155. Сформировать ArgumentationGraph.
156. Сформировать ContradictionReport.

### H. Контрпримеры и фальсификация

157. Определить quantifier of target claim.
158. Определить scope and assumptions.
159. Выделить possible counterexample classes.
160. Получить falsification strategy from AL-131.
161. Определить search space.
162. Определить completeness limits.
163. Зафиксировать search budget.
164. Генерировать counterexample candidates.
165. Проверить premise satisfaction.
166. Проверить witness integrity.
167. Выполнить independent oracle.
168. Проверить conclusion falsification.
169. Различить counterexample and out-of-scope case.
170. Различить failed test and proof of absence.
171. Проверить robustness to small perturbations.
172. Проверить adversarial artifacts.
173. Сохранить failed candidates.
174. Связать valid counterexample с affected derivation nodes.
175. Пересчитать зависимые conclusions.
176. Сохранить original derivation.
177. Сформировать FalsificationReport.

### I. Faithfulness and completeness

178. Определить target of faithfulness.
179. Сравнить explanation steps с actual trace.
180. Проверить, что не добавлены несуществующие operations.
181. Проверить, что все cited premises доступны.
182. Проверить, что omitted branches не меняют meaning.
183. Проверить, что выбранная цепочка действительно участвовала в решении, если заявляется causal role in runtime choice.
184. Если участие не наблюдаемо, обозначить limitation.
185. Выполнить premise ablation test.
186. Выполнить rule substitution test.
187. Выполнить trace replay.
188. Выполнить counterfactual input perturbation.
189. Проверить explanation output validity.
190. Проверить branch coverage.
191. Проверить consistency across repeated runs.
192. Проверить completeness within scope.
193. Проверить whether critical assumptions omitted.
194. Проверить uncertainty visibility.
195. Проверить alternative explanation coverage.
196. Сформировать fidelity assessment.
197. Сформировать completeness assessment.
198. Не выдавать plausible explanation за faithful explanation.

### J. Формирование доказательного объекта

199. Построить JustificationGraph.
200. Привязать target claim.
201. Включить premises.
202. Включить rules.
203. Включить assumptions.
204. Включить defeaters.
205. Включить unresolved nodes.
206. Построить proof object where formal proof exists.
207. Построить certificate where independent checker supports it.
208. Привязать evidence bundle.
209. Привязать trace.
210. Привязать causal explanation separately.
211. Проверить graph connectivity.
212. Проверить missing dependencies.
213. Проверить cyclic reasoning.
214. Проверить circular support.
215. Различить mutually supporting hypotheses from independent evidence.
216. Проверить source independence.
217. Сформировать completeness boundary.
218. Сохранить version and provenance.
219. Передать graph independent verifier.
220. Сформировать ExplanationAudit.

### K. Объяснение человеку

221. Определить audience expertise.
222. Определить required detail.
223. Сформировать short answer from verified target claim.
224. Сформировать key reasoning chain.
225. Сформировать evidence list.
226. Сформировать assumption list.
227. Сформировать causal limitations.
228. Сформировать unresolved contradictions.
229. Сформировать counterexample status.
230. Сформировать alternatives and rebuttals.
231. Сформировать verification method.
232. Сформировать reproducibility references.
233. Сохранить complete technical graph.
234. Не удалять omitted nodes из graph.
235. Указать reason for presentation omissions.
236. Проверить that narrative claims map to graph nodes.
237. Проверить audience comprehension criteria.
238. Не обещать больше, чем проверено.
239. Сформировать ExplanationRecord.
240. Сохранить audit and version.

## 17. Инварианты

1. Explanandum фиксируется до построения explanation.
2. Explanation request имеет scope.
3. Source snapshot сохраняется.
4. Execution trace отделён от reasoning trace.
5. Reasoning trace отделён от causal model.
6. Justification graph отделён от human-readable narrative.
7. Narrative не может добавлять отсутствующие trace events.
8. Каждый claim имеет type and scope.
9. Каждый premise имеет provenance.
10. Observation отделено от inference.
11. Definition отделена от empirical premise.
12. Assumption не объявляется доказанным фактом.
13. Derived claim имеет derivation lineage.
14. Каждый inference step указывает rule.
15. Rule version фиксируется.
16. Side conditions проверяются.
17. Logical validity не доказывает premise truth.
18. Deduction не смешивается с induction.
19. Abduction не называется proof.
20. Analogy не является подтверждением причинного закона.
21. Association не объявляется causation.
22. Temporal order не является causal proof.
23. Causal claim указывает model and assumptions.
24. Identification status указывается явно.
25. Counterfactual имеет определённую модель и semantics.
26. Alternative causal models сохраняются.
27. Confounding assumptions видимы.
28. Measurement model учитывается.
29. Contradictory evidence сохраняется.
30. Defeaters не удаляются без provenance.
31. Incompleteness трассы не трактуется как отсутствие события.
32. Search failure не трактуется как falsification.
33. Finite tests не доказывают universal claim без дополнительных оснований.
34. Counterexample проверяется независимо.
35. Out-of-scope case не является counterexample.
36. Proof object проверяется независимым checker, если заявлен как verified.
37. Checker version фиксируется.
38. Soundness theorem не гарантирует корректность реализации checker.
39. Circular reasoning выявляется.
40. Correlated sources не считаются независимыми.
41. Explanation fidelity оценивается относительно explicit target.
42. Plausibility не равна fidelity.
43. Human approval не доказывает logical validity.
44. Self-report не является достаточным evidence о скрытом процессе.
45. Unavailable internals явно обозначаются.
46. Omitted nodes сохраняются в underlying graph.
47. Presentation compression не меняет proof object.
48. Alternative explanations сохраняются.
49. Uncertainty и unknown видимы.
50. Every conclusion has scope and validity conditions.
51. Historical trace не переписывается новыми данными.
52. Claim revision создаёт новую version.
53. Decision explanation ссылается на AL-143 DecisionRecord.
54. Competence claims сверяются с AL-139.
55. Memory provenance сверяется с AL-140.
56. Compute limits учитываются и отражаются в status.
57. Incomplete verification не выдаётся за success.
58. Governance controls access and publication.
59. Explanation не выдаёт action authorization.
60. AL-144 не является доказательством сознания или AGI.
61. Независимость verifier оценивается по implementation and failure modes.
62. Система сохраняет отрицательные результаты проверки.
63. Любой статус verified ограничен заявленным scope.
64. Каждое изменение graph and explanation версионируется и аудируется.

## 18. Запланированные эксперименты

Все эксперименты **запланированы, не выполнены**.

- EXP-144-01: сохранение исходного explanandum.
- EXP-144-02: раздельное хранение execution and reasoning traces.
- EXP-144-03: trace completeness with missing segments.
- EXP-144-04: claim normalization with source spans.
- EXP-144-05: provenance completeness.
- EXP-144-06: observation vs inference typing.
- EXP-144-07: definition vs empirical premise typing.
- EXP-144-08: explicit assumption extraction.
- EXP-144-09: inference rule version binding.
- EXP-144-10: side-condition validation.
- EXP-144-11: quantifier scope mismatch detection.
- EXP-144-12: temporal scope mismatch detection.
- EXP-144-13: deduction vs induction classification.
- EXP-144-14: abduction not reported as proof.
- EXP-144-15: analogy transfer guard.
- EXP-144-16: association/causation distinction.
- EXP-144-17: independent proof checker.
- EXP-144-18: proof validity vs premise truth.
- EXP-144-19: invalid substitution detection.
- EXP-144-20: circular reasoning detection.
- EXP-144-21: hidden premise detection.
- EXP-144-22: defeater propagation.
- EXP-144-23: rebuttal and undercutter classification.
- EXP-144-24: contradiction scope classification.
- EXP-144-25: causal identification status.
- EXP-144-26: confounding sensitivity.
- EXP-144-27: alternative causal models.
- EXP-144-28: counterfactual semantics validation.
- EXP-144-29: temporal order not treated as causal proof.
- EXP-144-30: negative control/placebo test representation.
- EXP-144-31: counterexample candidate validation.
- EXP-144-32: out-of-scope counterexample rejection.
- EXP-144-33: incomplete search status.
- EXP-144-34: trace-to-explanation faithfulness.
- EXP-144-35: plausible but unfaithful self-explanation detection.
- EXP-144-36: premise ablation.
- EXP-144-37: rule substitution.
- EXP-144-38: trace replay consistency.
- EXP-144-39: explanation robustness under perturbation.
- EXP-144-40: omitted critical premise detection.
- EXP-144-41: explanation graph completeness.
- EXP-144-42: narrative-to-graph claim mapping.
- EXP-144-43: independent verifier disagreement.
- EXP-144-44: proof resource exhaustion with incomplete status.
- EXP-144-45: alternative explanation preservation.
- EXP-144-46: immutable historical reasoning trace.
- EXP-144-47: explanation for different recipient expertise.
- EXP-144-48: end-to-end AL-143 decision explanation replay.

## 19. Метрики и критерии приёмки

### 19.1. Provenance and trace
- premise provenance completeness;
- claim-to-source link accuracy;
- trace completeness detection;
- missing-segment detection;
- trace replay determinism where expected;
- integrity verification success and false-positive rates.

### 19.2. Logical validation
- rule applicability precision/recall;
- type error detection;
- invalid inference detection;
- proof checker agreement with independent oracle;
- circular reasoning detection;
- quantifier/scope error detection;
- assumption coverage.

### 19.3. Causal validity
- identification status accuracy;
- confounding sensitivity coverage;
- causal model disagreement detection;
- counterfactual validity;
- negative control sensitivity;
- causal claim overstatement rate (target: 0).

### 19.4. Explanation fidelity
- trace-to-explanation alignment;
- unsupported statement rate (target: 0);
- critical premise omission rate;
- branch coverage;
- perturbation robustness;
- plausibility/fidelity separation accuracy;
- recipient comprehension, measured separately from validity.

### 19.5. Resource and governance
- CPU/RAM/time consumption;
- proof budget exhaustion detection;
- incomplete-as-success error rate (target: 0);
- unauthorized data access rate (target: 0);
- historical trace mutation rate (target: 0).

### 19.6. Acceptance criteria
1. Все 64 инварианта имеют тестовые fixtures.
2. Каждый displayed claim в explanation связан с graph node.
3. Каждый premise имеет source или явный status assumption/unknown.
4. Все inference steps имеют typed rule and side conditions.
5. Proof validity и premise truth представлены раздельно.
6. Causal claims включают assumptions and identification status.
7. Неполный trace не выдаётся за complete.
8. Self-explanation без trace evidence маркируется as unverified.
9. Контрпримеры проверяются независимым oracle.
10. Все альтернативные explanations и unresolved defeaters сохраняются.
11. Narrative не содержит неподдержанных утверждений.
12. Ограничения verifier и proof budget отображаются.
13. Исторические traces immutable.
14. 48 экспериментов воспроизводимы с фиксированными fixtures и baseline до повышения зрелости.
15. CPU-only reference implementation проходит end-to-end AL-143 replay.
16. Независимая проверка не использует тот же единственный verifier implementation как oracle.

## 20. Ограничения

- Полная трасса может быть недоступна для сторонних, недетерминированных или black-box систем.
- Наблюдаемая трасса не всегда раскрывает причинную роль внутренних вычислений.
- Формальная логика не охватывает автоматически все неформальные рассуждения.
- Soundness ограничен формальной системой и предпосылками.
- Causal identification зависит от assumptions и доступных данных.
- Несколько causal models могут быть observationally equivalent.
- Абдуктивный выбор лучшего объяснения зависит от критериев и background knowledge.
- Аргументационные semantics могут давать разные extensions.
- Контрпримерный поиск ограничен пространством и бюджетом.
- Natural-language rendering может искажать смысл, даже если graph корректен.
- Human comprehension не гарантирует validity.
- Cryptographic integrity подтверждает неизменность записи после фиксации, но не истинность её содержимого.
- Independent verifier может разделять ошибки основного implementation.
- Explanation completeness всегда относится к объявленному scope.
- L1 specification не доказывает качество runtime реализации.

## 21. Научные основания

Источники используются как основания для отдельных проектных механизмов, а не как доказательство корректности AL-144.

1. Randl et al. **Mind the gap: from plausible to valid self-explanations in large language models.** Machine Learning, 2025. Экспериментально исследуется разрыв между правдоподобием, faithful representation and validity self-explanations; counterfactual explanations требуют отдельной проверки.  
   https://doi.org/10.1007/s10994-025-06838-6

2. Tsukamura, Shimojo & Ueda. **How do people evaluate causal explanations? A review of theoretical frameworks and computational prospects.** Cognitive Studies, 2026, 33(3), 625–644. Рассматриваются inference to the best explanation, Bayesian evaluation and explanatory virtues; подчёркивается различие нормативного и алгоритмического уровней.  
   https://doi.org/10.11225/cs.2026.027

3. Weinberg, Premebida & Faria. **Causality from bottom to top: a survey.** Machine Learning, 2025. Обзор причинного вывода, предпосылок, идентификации и объяснимости в AI.  
   https://doi.org/10.1007/s10994-025-06855-5

4. Bjøru et al. **A framework for causal concept-based model explanations.** Frontiers in Artificial Intelligence, 2026. Предлагает causal concept-based explanations, intervention and counterfactual evaluation; fidelity зависит от согласованности causal context and explanation scope.  
   https://doi.org/10.3389/frai.2025.1759000

5. Jiang, Leofante, Rago & Toni. **Robust Counterfactual Explanations in Machine Learning: A Survey.** IJCAI 2024. Обзор robustness counterfactual explanations и рисков их нестабильности при изменении условий.  
   https://www.ijcai.org/proceedings/2024/0894.pdf

6. Bochman, Cerutti & Rienstra. **Causation and Argumentation.** Journal of Applied Logics, 2025, 12(3), 713–786. Исследует связь causal models, counterfactual reasoning and formal argumentation.  
   https://cris.maastrichtuniversity.nl/en/publications/causation-and-argumentation/

7. Wang et al. **Concept Bottleneck Models for Explainable Decision Making: A Survey of Progress, Taxonomy, and Future Directions.** IJCAI 2026, Survey Track, pp. 8041–8049. Обзор concept acquisition, interpretable decision interfaces, interventions and evaluation including faithfulness and robustness.  
   https://doi.org/10.24963/ijcai.2026/892

8. Rafe & Das. **Causal AI and Computational Epistemology — A Survey.** SSRN working paper, January 2026, preprint. Предлагает audit-oriented treatment of assumptions, identification and evidence; статус preprint учитывается.  
   https://doi.org/10.2139/ssrn.6045495

## 22. Зрелость и границы утверждений

**Уровень:** L1 — проектная спецификация.

**Состав:** 240 процедурных шагов, 64 инварианта, 48 запланированных экспериментов, 65 предлагаемых runtime-компонентов.

Не утверждается:
- что компоненты реализованы;
- что reasoning trace полностью доступна для любой модели;
- что текстовое объяснение раскрывает внутренние процессы black-box модели;
- что causal claim идентифицирован без assumptions;
- что формальная проверка premises доказывает истинность исходных данных;
- что 48 экспериментов выполнены;
- что AL-144 доказывает сознание или AGI.

Переход к L2 требует вертикального среза: Claim/Premise registry → trace capture → typed inference rules → justification graph → independent checker → defeater/counterexample search → explanation rendering → replay audit.

Переход к L3 требует benchmark-оценки faithfulness, proof correctness, causal identification, counterexample validity, explanation robustness, recipient comprehension, compute cost and failure modes.

**Главный принцип AL-144:** объяснение должно быть не рассказом о том, почему система, возможно, поступила определённым образом, а проверяемой картой свидетельств, предпосылок, правил, переходов, альтернатив и ограничений. Если реальный ход вычислений неизвестен, система обязана сказать об этом, а не сочинять внутреннюю историю.
