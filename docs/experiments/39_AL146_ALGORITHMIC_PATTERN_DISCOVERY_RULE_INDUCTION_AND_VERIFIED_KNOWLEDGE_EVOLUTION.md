# AL-146 — Обнаружение алгоритмических закономерностей, индукция правил и проверяемая эволюция знаний

**Идентификатор:** AL-146  
**Статус:** L1 — подробная процедурная спецификация  
**Версия:** 1.0  
**Дата:** 2026-12-15  
**Связи:** AL-130 (диагностика расхождений), AL-131 (синтез и фальсификация гипотез), AL-132 (абстракция понятий и структурный перенос), AL-133 (метаабстракция и индукция алгоритмов), AL-134 (вычислительные принципы и сертифицированные границы), AL-135 (автономное формирование исследовательских вопросов), AL-136 (причинная модель), AL-139 (самомодель и компетенции), AL-140 (память), AL-141 (внимание и бюджет), AL-144 (доказательные цепочки), AL-145 (диагностика и восстановление).  
**Зрелость:** L1 specification. 260 процедурных шагов, 72 инварианта, 52 запланированных эксперимента. Эксперименты не выполнены. Компоненты ниже — проектные контракты, не утверждение об их реализации.

---

## 1. Назначение

AL-146 определяет механизм извлечения повторяющихся структур из наблюдений, алгоритмов, доказательных цепочек, ошибок и успешных процедур; формирования кандидатов обобщённых правил и алгоритмов; проверки этих кандидатов на новых данных, контрпримерах, альтернативных объяснениях и границах применимости; контролируемого включения подтверждённых результатов в библиотеку знаний IThink.

Цель — не накопление каталога готовых ответов, а построение переносимых структур обработки информации. Система должна обнаруживать, какие операции, зависимости, условия, инварианты и управляющие переходы повторяются в разных задачах, и выяснять, существует ли за ними общая вычислительная закономерность.

AL-146 должен:
- находить повторяемые последовательности действий, зависимости данных, графы переходов, инварианты и причинные схемы;
- отличать поверхностное сходство от структурного соответствия;
- формировать несколько конкурирующих абстракций;
- индуцировать кандидаты правил, процедур, программ и математических отношений;
- указывать примеры, из которых кандидат выведен;
- определять переменные, параметры, ограничения и область применимости;
- искать контрпримеры и условия, при которых обобщение перестаёт работать;
- проверять кандидатов формальными, вычислительными, эмпирическими и независимыми методами;
- измерять стоимость вычисления и сложность полученного алгоритма;
- сравнивать новое правило с существующими правилами и обнаруживать дублирование/конфликты;
- сохранять lineage от исходного наблюдения до версии правила;
- разделять гипотезу, кандидат, проверенное правило и допущенное к использованию знание;
- предотвращать catastrophic forgetting и несанкционированное изменение базы знаний;
- обеспечивать воспроизводимость discovery pipeline.

## 2. Главная идея

**Наблюдения → повторяющаяся структура → абстракция → кандидат правила → область применимости → контрпримеры → независимая проверка → ограниченное обобщение → версионированное знание.**

Нельзя переходить от нескольких похожих примеров непосредственно к универсальному алгоритму. Каждый переход требует собственного свидетельства.

Система не должна максимизировать число найденных закономерностей. Её задача — повышать качество объяснения и предсказания при контролируемом риске ложного обобщения.

## 3. Терминологические различия

**Observation** — зарегистрированное наблюдение с provenance.

**Instance** — конкретный пример задачи, входа, состояния или исполнения.

**Pattern** — повторяющаяся структура, найденная в множестве instances; ещё не правило.

**Structural correspondence** — отображение частей одной структуры на части другой с явным описанием сохранённых отношений.

**Abstraction** — представление нескольких instances через общую структуру с параметрами и variation points.

**Candidate rule** — формализованное предположение о закономерности, имеющее scope, assumptions and falsification conditions.

**Algorithm candidate** — исполнимая или псевдоисполняемая процедура, индуцированная из наблюдений/программ/трасс.

**Invariant candidate** — предполагаемое свойство, сохраняющееся при заданном переходе или классе преобразований.

**Empirical regularity** — закономерность, поддержанная ограниченным набором наблюдений.

**Formal theorem** — утверждение, выведенное из формальных аксиом/предпосылок по корректным правилам.

**Machine-checked theorem** — формальное утверждение, проверенное указанным proof assistant/checker в зафиксированной среде.

**Validated rule** — правило, прошедшее заранее определённые проверки в заявленной области.

**Generalization** — перенос правила за пределы исходных примеров.

**Transfer** — применение структурного знания к другому домену с явным mapping.

**Novelty** — отличие кандидата от известных правил в заданном корпусе/реестре; не тождественно истинности.

**Discovery** — процесс генерации и проверки кандидата; не синоним доказанного открытия.

**Knowledge admission** — управляемое включение правила в библиотеку с version, scope and evidence.

## 4. Типы открываемых структур

### 4.1. Последовательности и процедуры
- повторяющиеся шаги;
- циклы и вложенные циклы;
- условия и ветвления;
- пред- и постусловия;
- состояния до/после операции;
- шаблоны обработки ошибок;
- схемы восстановления.

### 4.2. Структуры данных и зависимости
- data-flow;
- control-flow;
- dependency graph;
- partial order;
- producer-consumer relation;
- shared subexpression;
- recurrence relation;
- state transition graph.

### 4.3. Математические закономерности
- арифметические и логические отношения;
- симметрии;
- инварианты;
- рекуррентные соотношения;
- оценки верхних/нижних границ;
- монотонность;
- коммутативность/ассоциативность при выполнении условий;
- композиционные свойства;
- дискретные и непрерывные преобразования.

### 4.4. Причинные и динамические структуры
- cause-effect sequence;
- feedback loop;
- delayed dependency;
- threshold behavior;
- regime transition;
- intervention-response pattern;
- state-dependent mechanism.

### 4.5. Структуры рассуждения
- типы вывода;
- композиции предпосылок;
- повторяющиеся proof obligations;
- контрпримерные схемы;
- defeater propagation;
- decomposition of claims.

### 4.6. Междоменный перенос
- функциональная роль;
- сохранённые отношения;
- различающиеся физические/семантические значения;
- условия корректного mapping;
- negative transfer indicators.

## 5. Входные источники и provenance

AL-146 получает данные из:
- проверенных и непроверенных алгоритмов;
- source code, AST, CFG, IR;
- execution and reasoning traces;
- формальных доказательств и сертификатов;
- наблюдений и измерений;
- экспериментальных результатов;
- причинных моделей;
- диагностических случаев AL-145;
- истории успешных/неуспешных решений;
- текстовых и структурированных знаний;
- данных внешних исследований с лицензией и библиографической записью.

Для каждого источника фиксируются:
- origin URI or internal ID;
- author/producer;
- acquisition method;
- timestamp and version;
- license/usage rights where relevant;
- integrity hash;
- transformations and preprocessing;
- inclusion/exclusion rationale;
- known bias and missingness;
- independence group;
- whether synthetic, simulated, observational, experimental or formal.

Повторная публикация одного исходного набора в нескольких источниках не считается независимым подтверждением.

## 6. Канонические структуры данных

### 6.1. DiscoveryCorpus
- corpus_id/version;
- source records;
- inclusion criteria;
- exclusions;
- domain and task distribution;
- sampling method;
- provenance completeness;
- licensing status;
- known bias;
- train/discovery/validation/holdout partitions;
- deduplication report.

### 6.2. PatternInstance
- instance_id;
- source ref;
- typed structure;
- variables and constants;
- context;
- observed relations;
- transformation history;
- confidence/measurement limits;
- expected vs actual;
- labels and provenance.

### 6.3. PatternRecord
- pattern_id/version;
- canonical graph/sequence/formula;
- matching instances;
- non-matching near misses;
- structural signature;
- abstraction method;
- discovered variations;
- domain scope;
- open questions;
- status.

### 6.4. StructuralMapping
- source structure;
- target structure;
- node/edge mapping;
- preserved relations;
- non-preserved relations;
- type conversions;
- semantic assumptions;
- mapping ambiguity;
- validation evidence.

### 6.5. AbstractionCandidate
- abstraction_id/version;
- parent instances/patterns;
- abstract variables;
- constants;
- variation points;
- constraints;
- omitted details;
- retained invariants;
- alternative abstractions;
- complexity;
- scope.

### 6.6. RuleCandidate
- candidate_id/version;
- rule statement;
- formal representation;
- operational interpretation;
- premises and assumptions;
- scope;
- positive/negative examples;
- counterexamples;
- predictions;
- falsification conditions;
- evidence types;
- derivation trace;
- confidence/calibration representation;
- status.

### 6.7. AlgorithmCandidate
- algorithm_id/version;
- typed inputs/outputs;
- preconditions/postconditions;
- control-flow/data-flow;
- state/effects;
- termination argument/status;
- resource complexity;
- proof obligations;
- reference implementation if any;
- test corpus;
- oracle provenance;
- known limitations.

### 6.8. GeneralizationRecord
- original scope;
- proposed expanded scope;
- transfer mapping;
- new assumptions;
- new predictions;
- domain-shift indicators;
- positive and negative transfer tests;
- evidence and limitations.

### 6.9. DiscoveryExperiment
- experiment ID;
- hypothesis;
- preregistered prediction;
- protocol;
- dataset and splits;
- controls;
- metrics;
- stopping criteria;
- resource budget;
- result;
- deviations;
- raw data refs;
- reproducibility package.

### 6.10. KnowledgeAdmissionRecord
- candidate ref/version;
- review result;
- accepted scope;
- evidence threshold;
- unresolved objections;
- checker/verifier versions;
- approval;
- effective date;
- supersedes/conflicts-with relations;
- rollback/deprecation policy.

## 7. Многоступенчатая индукция

### 7.1. Instance induction
Система выделяет структуру одного примера: объекты, операции, переходы, условия, зависимости, наблюдаемые эффекты.

### 7.2. Pairwise alignment
Два примера выравниваются по типам и отношениям. Система фиксирует совпадающие структуры, различия, необъяснённые узлы и неоднозначность mapping.

### 7.3. Multi-instance abstraction
Из нескольких выровненных примеров строится абстракция. Общие элементы становятся invariant candidates, различия — parameters/variation points, а не удаляются молча.

### 7.4. Candidate rule synthesis
Абстракция преобразуется в одно или несколько формальных правил. Каждое правило имеет explicit preconditions, scope, predictions and falsification criteria.

### 7.5. Counterexample-guided refinement
Кандидат проверяется на независимых данных и контрпримерах. Ошибка может привести к:
- сужению scope;
- добавлению предпосылки;
- разделению одного правила на несколько;
- изменению структурного mapping;
- отказу от кандидата.

Нельзя бесконечно добавлять исключения ради сохранения первоначальной гипотезы. Complexity and exception burden учитываются как признаки переобучения.

### 7.6. Independent verification
Формальный кандидат проверяется checker-ом; исполнимый — тестами и независимым oracle; эмпирический — holdout/replication; causal — при наличии идентифицирующих предпосылок и допустимых интервенций.

### 7.7. Knowledge admission
Только после проверки кандидат может получить статус, ограниченный evidence and scope. Admission не означает универсальной истины.

## 8. Защита от ложных закономерностей

AL-146 должен активно искать следующие ошибки:

1. coincidence — случайное совпадение;
2. sampling bias — смещение выборки;
3. survivorship bias — сохранение только успешных случаев;
4. leakage — использование holdout при построении кандидата;
5. duplicate evidence — псевдонезависимые копии данных;
6. confounding — скрытая общая причина;
7. selection effect — отбор по зависимой переменной;
8. overfitting — чрезмерная подгонка к примерам;
9. underfitting — чрезмерно грубая абстракция;
10. scope drift — незаметное расширение области;
11. semantic drift — изменение значения понятия;
12. analogy overreach — перенос по внешнему сходству;
13. post-hoc rule invention — объяснение после просмотра результата без preregistration;
14. multiple testing — выбор лучшего паттерна из большого множества без поправок;
15. confirmation bias — поиск только подтверждений;
16. survivorship of hypotheses — удаление отвергнутых гипотез из истории;
17. hidden exception growth — накопление исключений;
18. benchmark contamination — загрязнение benchmark;
19. non-stationarity — изменение процесса/распределения;
20. spurious invariance — инвариант, сохраняющийся только в ограниченном наборе режимов.

## 9. Оценка кандидата

Один score не должен смешивать разные свойства. Оценка проводится по независимым осям:

- structural fit;
- predictive performance;
- formal validity;
- empirical replication;
- causal identification;
- scope coverage;
- counterexample resistance;
- complexity/description length;
- resource cost;
- interpretability;
- novelty relative to registry;
- robustness under perturbation;
- transfer performance;
- negative transfer risk;
- provenance completeness.

Неизвестные значения остаются unknown. Весовая свёртка допускается только при явной модели предпочтений и sensitivity analysis. Hard constraints нельзя компенсировать высоким predictive score.

## 10. Алгоритмическая сложность и вычислительный бюджет

Для каждого AlgorithmCandidate фиксируются:
- time complexity, если она доказана;
- empirical runtime, если измерен;
- memory complexity, если оценена;
- input size and distribution;
- hardware/software environment;
- worst/average/amortized case distinctions;
- termination status;
- recursion depth;
- number of state transitions;
- data movement and I/O;
- energy estimate only if measured;
- upper/lower bounds with explicit model assumptions.

Система не должна приписывать Big-O оценку на основании нескольких замеров. Эмпирическая скорость и асимптотическая сложность — разные утверждения.

AL-141 управляет бюджетом discovery. При исчерпании бюджета возвращается incomplete, а не отрицательный результат. На слабом CPU допускаются bounded search, streaming processing, compact graph representation, incremental hashing and resumable checkpoints. Сокращение вычислительного бюджета не должно незаметно менять критерии истинности.

## 11. Сравнение с существующей библиотекой знаний

До admission кандидат сравнивается с:
- существующими правилами;
- синонимичными формулировками;
- эквивалентными алгоритмами;
- более общими/частными правилами;
- конфликтующими правилами;
- отвергнутыми кандидатами;
- версиями с изменённым scope.

Отношения:
- equivalent_under_scope;
- specializes;
- generalizes;
- overlaps;
- conflicts;
- subsumes;
- refines;
- empirically_similar;
- structurally_similar_only;
- incomparable.

Структурное сходство не доказывает семантическую эквивалентность. Equivalent claim требует соответствующего proof/test scope.

## 12. Знание как версионируемая структура, а не перезаписываемый ответ

Knowledge item имеет:
- stable identity;
- immutable versions;
- provenance;
- scope;
- assumptions;
- evidence;
- counterexamples;
- status;
- relations to other items;
- revision reason;
- deprecation/supersession links.

Новые данные могут:
- подтвердить часть scope;
- сузить scope;
- расширить scope после новых проверок;
- разделить правило на несколько;
- опровергнуть правило;
- оставить конфликт нерешённым.

Старое утверждение не удаляется. Оно получает status superseded/retracted/limited, а новая версия сохраняет lineage.

## 13. Continual discovery without catastrophic forgetting

AL-146 не переобучает всю библиотеку на каждом новом потоке. Вместо этого:
- новые instances добавляются с provenance;
- кандидаты формируются отдельно от admitted knowledge;
- существующие правила получают regression suites;
- изменения распределения вызывают drift assessment;
- новые результаты проверяются против исторических domains;
- conflicts сохраняются;
- retention policy управляет storage, но не стирает доказательную историю;
- knowledge compression допускается только как дополнительное представление с обратимой ссылкой на оригиналы.

Continual learning research подчёркивает trade-off между адаптацией к новым данным и сохранением прежних навыков; поэтому AL-146 отделяет candidate workspace от проверенной библиотеки и требует replay старых тестов.

## 14. Предлагаемые runtime-компоненты

Все компоненты — проектные предложения, не реализованные модули:

1. DiscoveryCorpusRegistry
2. SourceProvenanceCollector
3. LicenseAndUsageChecker
4. CorpusDeduplicator
5. DatasetPartitionManager
6. IndependenceGroupResolver
7. InstanceStructureExtractor
8. TypedPatternParser
9. PatternSignatureBuilder
10. SequencePatternMiner
11. GraphPatternMiner
12. DataFlowPatternMiner
13. ControlFlowPatternMiner
14. StateTransitionPatternMiner
15. MathematicalRelationMiner
16. InvariantCandidateMiner
17. CausalMotifMiner
18. ProofStructureMiner
19. PairwiseStructureAligner
20. MultiInstanceAligner
21. StructuralMappingRegistry
22. MappingAmbiguityAnalyzer
23. NearMissDetector
24. PatternFrequencyAnalyzer
25. PatternStabilityAnalyzer
26. PatternContextAnalyzer
27. AbstractionCandidateBuilder
28. VariationPointExtractor
29. HiddenAssumptionDetector
30. SemanticScopeResolver
31. CandidateRuleSynthesizer
32. AlgorithmCandidateSynthesizer
33. TypedRuleCompiler
34. PreconditionsPostconditionsBuilder
35. TerminationObligationGenerator
36. ComplexityAnalyzer
37. ResourceCostProfiler
38. CandidateNoveltyChecker
39. ExistingKnowledgeMatcher
40. EquivalenceScopeChecker
41. ConflictDetector
42. SpecializationGeneralizationAnalyzer
43. OverfittingDetector
44. LeakageAuditor
45. SamplingBiasAuditor
46. ConfoundingRiskAnalyzer
47. MultipleTestingAuditor
48. AnalogyTransferGuard
49. CounterexampleSearchPlanner
50. CounterexampleValidator
51. CEGISRefinementController
52. ScopeRefinementEngine
53. ExceptionGrowthAuditor
54. HoldoutEvaluationRunner
55. ReplicationPlanner
56. IndependentOracleRouter
57. FormalProofVerifierAdapter
58. PropertyTestGenerator
59. MetamorphicTestGenerator
60. DifferentialTestRunner
61. CausalIdentificationAuditor
62. TransferEvaluationEngine
63. NegativeTransferDetector
64. DriftDetectionAdapter
65. HistoricalRegressionRunner
66. KnowledgeVersionManager
67. KnowledgeLineageGraph
68. CandidateStatusManager
69. KnowledgeAdmissionGate
70. KnowledgeDeprecationManager
71. DiscoveryExperimentRegistry
72. PreregistrationRecorder
73. ResultIntegrityVerifier
74. FailedHypothesisArchive
75. DiscoveryResourceBudgetController
76. IncrementalPatternIndex
77. ResumableDiscoveryCheckpoint
78. DiscoveryAuditReporter
79. KnowledgeCompressionAuditor
80. DiscoveryGovernanceGate

## 15. Процедурный алгоритм

### A. Постановка задачи и подготовка корпуса

1. Получить discovery question from AL-135 or authorized task.
2. Определить ожидаемый тип закономерности.
3. Определить domain and operational context.
4. Уточнить, ищется ли sequence, graph, rule, invariant, algorithm or causal motif.
5. Зафиксировать discovery objective.
6. Установить scope and non-goals.
7. Определить доступные источники.
8. Проверить права использования каждого источника.
9. Получить source provenance.
10. Зафиксировать версии источников.
11. Проверить integrity hashes.
12. Выделить source independence groups.
13. Обнаружить duplicate datasets.
14. Удалить только подтверждённые технические дубликаты из аналитической выборки, сохранив ссылки.
15. Зафиксировать exclusions.
16. Определить inclusion criteria.
17. Проверить sampling method.
18. Описать known biases.
19. Разделить discovery, validation and holdout sets.
20. Зафиксировать holdout access policy.
21. Проверить leakage risks.
22. Зафиксировать baseline.
23. Определить evaluation metrics.
24. Определить resource budget.
25. Создать immutable DiscoveryCorpus version.

### B. Извлечение экземпляров

26. Выделить отдельные instances.
27. Присвоить каждому stable ID.
28. Сохранить source pointer.
29. Извлечь typed entities.
30. Извлечь operations and transitions.
31. Извлечь conditions and branches.
32. Извлечь data dependencies.
33. Извлечь state changes.
34. Извлечь temporal order.
35. Извлечь invariants explicitly present in source.
36. Разделить observed and inferred relations.
37. Сохранить constants.
38. Сохранить variables.
39. Сохранить units and types.
40. Сохранить effects and side effects.
41. Сохранить exceptions and error paths.
42. Сохранить termination conditions.
43. Зафиксировать missing/unknown fields.
44. Построить typed instance graph.
45. Проверить graph integrity.
46. Сохранить extraction trace.
47. Создать PatternInstance records.
48. Выбрать representative instances.
49. Сохранить rare and edge instances.
50. Не удалять negative cases.

### C. Поиск повторяющихся структур

51. Сравнить пары instances.
52. Сопоставить node types.
53. Сопоставить edge types.
54. Найти common substructures.
55. Найти repeated sequences.
56. Найти recurring branch structures.
57. Найти repeated state transitions.
58. Найти repeated data-flow paths.
59. Найти repeated control-flow motifs.
60. Найти recurring mathematical relations.
61. Найти candidate invariants.
62. Найти recurring causal motifs.
63. Найти proof structure motifs.
64. Сохранить near misses.
65. Проверить matching sensitivity to representation.
66. Проверить graph isomorphism assumptions.
67. Сохранить ambiguous alignments.
68. Не приравнивать token similarity to structural identity.
69. Не приравнивать graph similarity to semantic equivalence.
70. Построить PatternRecord.
71. Определить frequency with denominator.
72. Определить context distribution.
73. Проверить stability across partitions.
74. Сравнить with random/null baseline.
75. Сохранить candidate pattern set.

### D. Абстракция и structural mapping

76. Выбрать candidate pattern.
77. Определить common core.
78. Определить variable positions.
79. Определить constants.
80. Определить variation points.
81. Сохранить omitted details.
82. Определить preserved relations.
83. Определить non-preserved relations.
84. Проверить type compatibility.
85. Проверить unit compatibility.
86. Проверить semantic role correspondence.
87. Построить StructuralMapping.
88. Оценить mapping ambiguity.
89. Построить alternative mappings.
90. Определить abstraction granularity.
91. Построить multiple abstraction candidates.
92. Проверить abstraction against all discovery instances.
93. Проверить near misses.
94. Найти instances, которые не укладываются.
95. Разделить legitimate variants and contradictions.
96. Построить AbstractionCandidate.
97. Определить scope.
98. Определить hidden assumptions.
99. Оценить description complexity.
100. Сохранить abstraction derivation trace.

### E. Индукция кандидатов правил и алгоритмов

101. Преобразовать abstraction into candidate rule.
102. Сформулировать declarative version.
103. Сформулировать operational version.
104. Указать variables and parameters.
105. Указать preconditions.
106. Указать postconditions.
107. Указать invariants.
108. Указать exceptions.
109. Указать termination conditions.
110. Указать side effects.
111. Указать type constraints.
112. Указать domain constraints.
113. Указать temporal constraints.
114. Указать resource constraints.
115. Построить algorithm candidate if executable structure exists.
116. Разделить algorithm skeleton and implementation.
117. Сгенерировать альтернативные formulations.
118. Сравнить candidates by scope and complexity.
119. Построить formal representation.
120. Сформировать predictions.
121. Сформировать falsification conditions.
122. Сформировать proof obligations.
123. Сформировать empirical test obligations.
124. Сохранить candidate status as unverified.
125. Связать candidate with source instances.

### F. Проверка ложных обобщений

126. Проверить accidental coincidence.
127. Проверить sampling bias.
128. Проверить survivorship bias.
129. Проверить duplicate evidence.
130. Проверить source independence.
131. Проверить train/holdout leakage.
132. Проверить multiple-testing effects.
133. Проверить confounding.
134. Проверить selection bias.
135. Проверить hidden common cause.
136. Проверить overfitting.
137. Проверить underfitting.
138. Проверить exception growth.
139. Проверить semantic drift.
140. Проверить scope drift.
141. Проверить analogy overreach.
142. Проверить benchmark contamination.
143. Проверить non-stationarity.
144. Проверить spurious invariance.
145. Сформировать bias audit.
146. Если критический риск не разрешён, ограничить candidate status.
147. Сохранить negative findings.

### G. Контрпримеры и refinement

148. Построить counterexample search space.
149. Определить boundary conditions.
150. Определить adversarial conditions.
151. Определить out-of-distribution cases.
152. Определить rare combinations.
153. Сгенерировать candidate counterexamples.
154. Проверить validity of generated examples.
155. Разделить genuine and spurious counterexamples.
156. Использовать independent checker where possible.
157. Проверить candidate against counterexample.
158. Если candidate fails, зарегистрировать falsification.
159. Определить whether scope can be narrowed without ad hoc patching.
160. Определить whether missing precondition explains failure.
161. Определить whether candidate must split.
162. Определить whether mapping is invalid.
163. Определить whether candidate should be rejected.
164. Запустить counterexample-guided refinement.
165. Ограничить number of refinement cycles.
166. Измерить growth of exceptions.
167. Проверить regressions on prior examples.
168. Сохранить every candidate version.
169. Сохранить rejected hypotheses.
170. Повторить search only within declared budget.
171. Если budget exhausted, status incomplete.
172. Не объявлять отсутствие counterexample proof of universality.
173. Сформировать refined candidate.

### H. Формальная, эмпирическая и причинная проверка

174. Определить evidence type required.
175. Проверить syntax and typing.
176. Проверить pre/postconditions.
177. Проверить invariant preservation.
178. Проверить termination proof obligation.
179. Запустить formal checker if available.
180. Сохранить checker version and configuration.
181. Разделить proof and premise validity.
182. Для empirical rule зафиксировать holdout protocol.
183. Зафиксировать predictions before evaluation.
184. Запустить holdout evaluation.
185. Измерить predictive metrics.
186. Оценить uncertainty.
187. Запустить independent replication.
188. Сравнить different environments.
189. Проверить robustness to perturbation.
190. Для causal claim проверить identification assumptions.
191. Отделить observational evidence from intervention evidence.
192. Не заявлять causal law from correlation alone.
193. Для algorithm candidate запустить property tests.
194. Запустить differential tests where oracle exists.
195. Запустить metamorphic tests.
196. Проверить resource envelope.
197. Проверить termination empirically only as empirical observation, not proof.
198. Сохранить failures and deviations.
199. Сформировать VerificationRecord.
200. Присвоить status per evidence dimension.

### I. Transfer and comparison with knowledge base

201. Выбрать target domain.
202. Построить explicit structural mapping.
203. Определить preserved semantics.
204. Определить changed semantics.
205. Определить target assumptions.
206. Сформировать transfer predictions.
207. Проверить positive transfer.
208. Проверить negative transfer.
209. Проверить domain-specific counterexamples.
210. Сравнить with existing knowledge.
211. Проверить exact duplicates.
212. Проверить scoped equivalence.
213. Проверить specialization/generalization.
214. Проверить overlap.
215. Проверить conflicts.
216. Проверить incomparable rules.
217. Сохранить rejected transfer.
218. Не переносить rule только по аналогии названий.
219. Обновить candidate scope.
220. Сформировать GeneralizationRecord.

### J. Оценка сложности и полезности

221. Оценить description length.
222. Оценить structural complexity.
223. Оценить algorithmic time complexity if derivable.
224. Оценить space complexity if derivable.
225. Разделить worst, average and amortized bounds.
226. Зафиксировать machine benchmark conditions.
227. Измерить runtime on reference CPU.
228. Измерить peak memory.
229. Проверить incremental processing.
230. Проверить resumability.
231. Сравнить against baseline algorithm.
232. Оценить data movement and I/O.
233. Проверить resource degradation behavior.
234. Оценить interpretability.
235. Оценить scope coverage.
236. Оценить counterexample resistance.
237. Оценить novelty against registry.
238. Не смешивать novelty with truth.
239. Сохранить multidimensional evaluation.

### K. Admission, versioning and monitoring

240. Проверить completeness of provenance.
241. Проверить license and usage conditions.
242. Проверить unresolved objections.
243. Проверить evidence thresholds.
244. Определить admissible scope.
245. Подготовить KnowledgeAdmissionRecord.
246. Передать на governance review.
247. Не записывать candidate as admitted before approval.
248. Сохранить immutable prior versions.
249. Создать new knowledge version if admitted.
250. Связать it with source lineage.
251. Создать regression suite.
252. Запланировать drift monitoring.
253. Запланировать periodic replication where needed.
254. Определить deprecation conditions.
255. Определить rollback/supersession policy.
256. Обновить AL-140 through versioned event.
257. Передать evidence graph to AL-144.
258. Передать failure modes to AL-145.
259. Сформировать discovery audit report.
260. Закрыть discovery cycle with explicit status and limitations.

## 16. Инварианты

1. Pattern frequency не доказывает истинность правила.
2. Несколько похожих примеров не доказывают универсальность.
3. Source provenance обязательна.
4. Лицензионные ограничения учитываются до использования.
5. Duplicate sources не считаются независимыми подтверждениями.
6. Synthetic, simulated, observational, experimental and formal data различаются.
7. Discovery and holdout partitions разделены.
8. Holdout leakage явно проверяется.
9. Negative examples сохраняются.
10. Near misses сохраняются.
11. Structural similarity не равна semantic equivalence.
12. Graph isomorphism не доказывает functional equivalence.
13. Mapping ambiguity явно хранится.
14. Constants не превращаются в variables без основания.
15. Omitted details фиксируются.
16. Variation points не стираются.
17. Abstraction сохраняет declared invariants.
18. Scope указывается для каждого candidate.
19. Preconditions and assumptions явны.
20. Candidate rule не является admitted knowledge.
21. Algorithm skeleton не является tested implementation.
22. Empirical regularity не является theorem.
23. Formal proof зависит от assumptions and axioms.
24. Machine-checked proof ограничен checker and formalization.
25. Counterexamples проходят validation.
26. Spurious counterexample не используется как опровержение.
27. Отсутствие найденного counterexample не доказывает универсальность.
28. Exception growth учитывается как риск overfitting.
29. Rejected hypotheses сохраняются.
30. Multiple-testing risk учитывается.
31. Confirmation bias actively countered.
32. Novelty не равна truth.
33. Predictive performance не доказывает causal mechanism.
34. Causal claim требует assumptions and identification status.
35. Transfer требует explicit mapping.
36. Positive transfer не отменяет negative transfer tests.
37. Domain shift не игнорируется.
38. Existing conflicts не удаляются.
39. Incomparable rules могут сосуществовать.
40. Rule version immutable.
41. Knowledge revision preserves lineage.
42. Historical regression suite не удаляется.
43. Continual adaptation не должна скрывать catastrophic forgetting.
44. Unknown values не подменяются нулями или оценками без маркировки.
45. Resource exhaustion возвращает incomplete.
46. Big-O claim требует формального обоснования в указанной модели.
47. Empirical runtime не называется asymptotic complexity.
48. Complexity claims include input size and environment.
49. One aggregate score не скрывает критические провалы.
50. Hard constraints нельзя компенсировать utility score.
51. Admission требует evidence threshold and governance.
52. No automatic self-modification or permission escalation.
53. Candidate workspace отделён от stable knowledge base.
54. Compression не уничтожает ссылки на исходные данные.
55. Drift monitoring имеет time window and scope.
56. False discovery and failed experiments сохраняются.
57. Replication independence проверяется.
58. Evaluation protocol фиксируется до holdout test.
59. Results with deviations are labeled.
60. Unverified candidate cannot be presented as confirmed fact.
61. Scope expansion requires new evidence.
62. Rule splitting and narrowing are valid outcomes.
63. Algorithm discovery must preserve side effects and termination semantics.
64. Type and unit mismatches are not silently coerced.
65. Failed transfer is retained as negative knowledge.
66. Every admitted rule has deprecation conditions.
67. Every claim has evidence lineage and status.
68. AL-146 cannot rewrite source code, policy or permissions by itself.
69. Discovery objective cannot override safety/security/privacy constraints.
70. Proposed experiments are not reported as completed.
71. A benchmark result is scoped to its dataset and protocol.
72. Pattern discovery is not evidence of consciousness or AGI.

## 17. Запланированные эксперименты

Все эксперименты **запланированы, не выполнены**.

- EXP-146-01: extraction of sequence motifs from deterministic traces.
- EXP-146-02: repeated control-flow motif discovery.
- EXP-146-03: repeated data-flow motif discovery.
- EXP-146-04: graph-pattern extraction with typed nodes.
- EXP-146-05: pattern discovery under reordered independent operations.
- EXP-146-06: distinction between surface and structural similarity.
- EXP-146-07: alignment ambiguity detection.
- EXP-146-08: common-core abstraction across multiple instances.
- EXP-146-09: preservation of variation points.
- EXP-146-10: hidden-premise detection.
- EXP-146-11: invariant candidate generation.
- EXP-146-12: recurrence relation induction.
- EXP-146-13: Boolean rule induction.
- EXP-146-14: typed algorithm skeleton induction.
- EXP-146-15: precondition/postcondition synthesis.
- EXP-146-16: termination-obligation generation.
- EXP-146-17: algorithm candidate synthesis from execution traces.
- EXP-146-18: causal motif extraction with confounders.
- EXP-146-19: proof structure pattern discovery.
- EXP-146-20: pattern stability under sample perturbation.
- EXP-146-21: random/null pattern baseline.
- EXP-146-22: duplicate-source independence audit.
- EXP-146-23: sampling-bias detection.
- EXP-146-24: survivorship-bias detection.
- EXP-146-25: holdout leakage detection.
- EXP-146-26: multiple-testing correction.
- EXP-146-27: exception-growth overfitting detection.
- EXP-146-28: semantic drift detection.
- EXP-146-29: scope drift detection.
- EXP-146-30: counterexample generation and validation.
- EXP-146-31: spurious vs genuine counterexample discrimination.
- EXP-146-32: CEGIS refinement with bounded search.
- EXP-146-33: candidate splitting after counterexample.
- EXP-146-34: scope narrowing vs exception accumulation.
- EXP-146-35: independent formal verification.
- EXP-146-36: machine-checker version sensitivity.
- EXP-146-37: holdout prediction evaluation.
- EXP-146-38: independent replication.
- EXP-146-39: causal identification and intervention gate.
- EXP-146-40: negative transfer detection.
- EXP-146-41: structural mapping across two domains.
- EXP-146-42: equivalence vs specialization classification.
- EXP-146-43: conflict detection against knowledge registry.
- EXP-146-44: knowledge lineage integrity.
- EXP-146-45: historical regression after admission.
- EXP-146-46: concept drift monitoring.
- EXP-146-47: catastrophic forgetting guard.
- EXP-146-48: CPU-only bounded discovery benchmark.
- EXP-146-49: resumable discovery under resource interruption.
- EXP-146-50: incremental discovery vs batch baseline.
- EXP-146-51: multidimensional candidate evaluation vs single score.
- EXP-146-52: end-to-end AL-131/132/133/140/144/145/146 discovery and admission workflow.

## 18. Метрики и критерии приёмки

### 18.1. Pattern discovery
- precision/recall of structural matches;
- near-miss discrimination;
- pattern stability under resampling;
- false discovery rate;
- coverage of rare patterns;
- mapping ambiguity calibration.

### 18.2. Rule/algorithm induction
- candidate validity in declared scope;
- counterexample rate;
- exception growth;
- prediction accuracy on holdout;
- algorithm equivalence under declared observation model;
- termination/property proof status;
- complexity of induced representation.

### 18.3. Verification
- formal proof success within formalization;
- independent verifier agreement;
- replication success;
- holdout integrity;
- counterexample validation accuracy;
- robustness under perturbation;
- causal identification validity.

### 18.4. Transfer
- positive transfer performance;
- negative transfer rate;
- mapping correctness;
- scope violation rate;
- semantic preservation.

### 18.5. Knowledge evolution
- provenance completeness;
- version lineage integrity;
- regression retention;
- catastrophic forgetting indicators;
- conflict detection recall;
- deprecation correctness;
- unauthorized admission/change rate (target: 0).

### 18.6. Resource use
- CPU time;
- peak RAM;
- storage per candidate;
- number of graph nodes/edges processed;
- checkpoint/restart overhead;
- search completeness within budget;
- incomplete-result correctness.

### 18.7. Acceptance criteria
1. Every candidate has traceable source instances.
2. Discovery and holdout sets are isolated.
3. Candidate scope and assumptions are explicit.
4. Counterexamples are validated independently where feasible.
5. Structural similarity is not mislabeled as semantic equivalence.
6. Formal, empirical, causal and heuristic evidence remain distinct.
7. Existing knowledge conflicts are retained.
8. Admission is gated and versioned.
9. Historical regression suite remains available.
10. CPU-only reference path is measured with explicit budgets.
11. Every incomplete search is labeled incomplete.
12. All 52 experiments have reproducible fixtures before maturity promotion.

## 19. Ограничения

- Pattern mining can discover coincidental regularities.
- A finite corpus cannot establish universal truth without additional formal assumptions.
- Abstraction choices are not unique.
- Structural mapping can be ambiguous or semantically invalid.
- Counterexample search is generally incomplete under bounded resources.
- Formal proof proves a statement only relative to formalization and assumptions.
- Empirical replication does not automatically establish causal explanation.
- Causal discovery is constrained by confounding, measurement and identifiability.
- Domain transfer can cause negative transfer.
- Continual learning faces stability-plasticity trade-offs and catastrophic forgetting.
- Concept drift can invalidate a previously useful rule.
- Candidate novelty depends on the coverage of the knowledge registry.
- Resource limits can bias which patterns are discovered.
- L1 specification does not demonstrate actual discovery capability.

## 20. Научные основания

Источники подтверждают отдельные направления, но не доказывают корректность или реализованность AL-146.

1. Kramer et al. **Automated Scientific Discovery: From Equation Discovery to Autonomous Discovery Systems.** Machine Learning, 2026. Обзор перехода от equation discovery и symbolic regression к замкнутым системам автоматизированного научного открытия; обсуждает интерпретируемость, проверку и открытые проблемы.  
   https://doi.org/10.1007/s10994-025-06955-2

2. Pitt et al. **Children use algorithm induction to discover patterns in data.** Nature Communications, 2026. Экспериментальные данные о том, что люди способны индуцировать абстрактные алгоритмические структуры из ограниченных примеров и переносить их на новые стимулы; не доказывает идентичность человеческого механизма алгоритмам IThink.  
   https://doi.org/10.1038/s41467-026-73029-9

3. Yang et al. **Continual learning: A systematic literature review.** Neural Networks, 2026, 195, 108226. Систематический обзор continual learning 2010–2025, включая catastrophic forgetting, стабильность ранее приобретённых знаний и методологию оценки.  
   https://doi.org/10.1016/j.neunet.2025.108226

4. Frankel, Schneider, Steuwer & Polgreen. **Synthesis with Counterexample Guided Observational Equivalence Graphs.** FMCAD 2026. COGS использует наблюдательные классы эквивалентности и контрпримерно-направляемое расширение пространства программ; полнота заявлена только в ограниченном размере программы и заданной формализации.  
   https://doi.org/10.34727/2026/isbn.978-3-85448-093-8

5. Abate et al. **Counterexample Guided Inductive Synthesis Modulo Theories.** CAV. Сочетает counterexample-guided synthesis и theory solver для исследования пространства программ; полезно для архитектуры bounded candidate generation/refinement.  
   https://doi.org/10.17863/CAM.35060

6. Jiang, Fan & Li. **Advances in continual learning: A comprehensive review.** Expert Systems with Applications, 2025, 294, 128739. Систематизирует семейства continual learning, benchmark datasets, evaluation metrics and open problems.  
   https://doi.org/10.1016/j.eswa.2025.128739

7. Yang et al. **A survey of processing methods for different types of concept drift.** Data & Knowledge Engineering, 2026, 102525. Обзор обработки разных типов concept drift в потоковых данных.  
   https://doi.org/10.1016/j.datak.2025.102525

8. Fan, Wei & Yin. **Spurious or Genuine? Evaluating Large Language Models in Validating Counterexamples for Loop Invariant Inference.** Electronics, 2026, 15(6), 1148. Экспериментальная оценка способности LLM различать genuine и spurious counterexamples; результаты показывают, почему counterexample validation нельзя поручать только генератору кандидата.  
   https://doi.org/10.3390/electronics15061148

## 21. Зрелость и границы утверждений

**Уровень:** L1 — проектная спецификация.

**Состав:** 260 процедурных шагов, 72 инварианта, 52 запланированных эксперимента, 80 предлагаемых runtime-компонентов.

Не утверждается:
- что компоненты реализованы;
- что найденные паттерны являются истинными законами;
- что конечный набор примеров доказывает универсальность;
- что структурное сходство означает семантическую эквивалентность;
- что любой кандидат можно формально доказать;
- что все эксперименты выполнены;
- что система самостоятельно изменяет собственный код, политику или права;
- что AL-146 доказывает сознание или AGI.

Переход к L2 требует работающего вертикального среза: provenance corpus → typed instance extraction → pairwise/multi-instance alignment → abstraction candidate → rule/algorithm synthesis → counterexample search → independent verification → versioned knowledge admission.

Переход к L3 требует воспроизводимых benchmark-оценок false discovery, generalization, holdout integrity, counterexample handling, transfer, knowledge retention, regression, CPU/RAM cost and provenance integrity.

**Главный принцип AL-146:** IThink должна не просто замечать повторения, а выяснять, какие отношения действительно сохраняются, почему они сохраняются, при каких условиях перестают работать и какие независимые проверки подтверждают их применимость. Новая закономерность становится знанием не в момент обнаружения, а после проверки, ограничения области и сохранения полной истории её происхождения.
