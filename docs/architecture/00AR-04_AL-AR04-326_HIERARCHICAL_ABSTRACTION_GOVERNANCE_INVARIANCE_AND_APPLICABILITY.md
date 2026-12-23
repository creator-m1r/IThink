# AL-AR04-326 — Hierarchical Abstraction Governance, Invariant Stability & Applicability Boundaries

**Идентификатор:** AL-AR04-326  
**Версия:** 1.0  
**Статус:** L1 — архитектурная спецификация и план валидации. Реализация и эмпирические результаты не заявляются.  
**Предшественники:** AL-AR04-325 Associative Memory Access; AL-AR04-324 Experience Replay; AL-AR04-243 Unified Knowledge Acquisition & World Model.  
**Владельцы смежных компетенций:** AL-179 — category/concept/relational learning; AL-180 — analogy and structural mapping; AL-243 — source acquisition, claims, relations and world-model projection; AL-245 — hierarchical representation and consolidation; AL-247 — simulation; AL-248 — active experimentation; AL-250 — transfer evaluation; AL-129/130 — reconciliation and provenance; AL-321/322 — shared workspace and cognitive control.

## 1. Архитектурная граница

AL-326 закрывает не задачу первичного обнаружения понятий и не задачу построения всей модели мира. Эти функции уже распределены между AL-179, AL-243 и AL-245. AL-326 отвечает за **управление уровнем абстракции и областью применимости уже сформированных представлений**.

Он получает категории, понятия, отношения, причинные кандидаты, эпизоды, модели и результаты переноса от существующих владельцев и отвечает на вопросы:
- На каком уровне абстракции следует представлять объект/процесс для текущей задачи?
- Какие признаки являются устойчивыми инвариантами, а какие зависят от контекста?
- Какие конкретные наблюдения поддерживают каждое обобщение?
- Где проходит область применимости обобщения?
- Какие исключения требуют ограничения, разветвления или декомпозиции абстракции?
- Сохраняет ли абстракция структуру, необходимую для прогноза, объяснения или действия?
- Когда следует использовать более конкретное представление, а когда — более общее?
- Как пересматривать абстракцию при появлении контрпримеров, не стирая прошлые версии?

AL-326 **не**:
1. Извлекает факты/отношения из источников (AL-243).
2. Создаёт первичные категории и композиционные понятия (AL-179).
3. Выполняет аналогическое отображение source→target (AL-180).
4. Проводит replay эпизодов (AL-324) или ассоциативный retrieval (AL-325).
5. Владеет физическим хранением и консолидацией долговременной памяти (AL-245).
6. Самостоятельно объявляет причинность или истинность гипотезы.
7. Изменяет каноническую модель мира без владельческого admission workflow.

Это управляющий слой единого когнитивного runtime, не отдельный агент и не параллельная онтология.

## 2. Назначение

Система должна:
1. Поддерживать несколько уровней описания одного объекта/процесса — от наблюдаемого экземпляра до доменной и междоменной схемы.
2. Выбирать уровень представления по цели задачи, доступным данным, требуемой точности, стоимости и риску потери существенных деталей.
3. Отделять инвариантные признаки от контекстных, случайных и неизвестных.
4. Хранить доказательную опору каждого обобщения на конкретные наблюдения, источники и версии.
5. Определять applicability envelope: домен, временной диапазон, условия, масштаб, популяцию/объекты, допущения и исключения.
6. Сохранять контрпримеры и отрицательные условия, не удаляя исходную абстракцию.
7. Различать отсутствие наблюдений, отсутствие свойства и свидетельство против свойства.
8. Не переносить закономерность на новый домен только по поверхностному сходству.
9. Проверять устойчивость признаков при изменении среды, времени, выборки и режима наблюдения.
10. Предоставлять concretization path — путь от абстрактного понятия к конкретным экземплярам и исходным данным.
11. Предоставлять abstraction path — путь от примеров к обобщённому представлению с явной историей преобразований.
12. Обнаруживать чрезмерную абстракцию, чрезмерную конкретизацию и смешение уровней.
13. Поддерживать конкурирующие абстракции и версии вместо преждевременного выбора одной.
14. Пересматривать и дробить абстракции обратимым образом.
15. Выдавать объяснение выбора уровня абстракции и потерь, возникающих при нём.
16. Согласовывать решение с AL-179/180/243/245/247/248/250 и общим cognitive control plane.
17. Работать на ограниченных CPU/RAM и не требовать нейросетевого inference как обязательного механизма.
18. Не подменять истинность удобством, компактностью или предсказательной точностью на одной выборке.

## 3. Научные основания и пределы интерпретации

### 3.1 Абстракция из повторяющихся последовательностей

Wu, Thalmann & Schulz (2024) предложили Hierarchical Variable Learning Model: из повторяющихся структур взаимодействий модель постепенно выделяет переменные, chunks и абстрактные понятия; полученные абстракции позволяют обнаруживать более длинные последовательные отношения и переносить переменные на новые последовательности.

**Инженерный вывод:** абстракция может формироваться постепенно из повторяющихся структур, но AL-326 не реализует само обнаружение переменных/chunks — он проверяет границы и качество полученной абстракции.

### 3.2 Категоризация не имеет одной общепринятой модели

Обзор Minda et al. (2024) описывает конкурирующие подходы к категоризации: правила, сходство, внимание, процедурное обучение и модели с несколькими системами. Наличие разных теоретических объяснений предостерегает от закрепления одной универсальной эвристики в качестве механизма разума.

**Инженерный вывод:** AL-326 не должен навязывать всем доменам один способ абстрагирования. Он оценивает кандидаты по задаче и доказательствам.

### 3.3 Понятия контекстно и функционально гибки

Truman & Kutas (2024) рассматривают концептуальные представления как динамичные и зависящие от контекста/задачи; при употреблении понятия может конструироваться его конкретная актуальная версия.

**Инженерный вывод:** одно и то же понятие может иметь несколько task-conditioned projections. Эти проекции не должны менять базовую идентичность понятия или стирать его альтернативные смыслы.

### 3.4 Причинные представления и факторизация

Torresan & Baltieri (2024) рассматривают disentanglement/factorisation, происхождение и интеграцию причинной информации как важные измерения причинного познания. Это обзор концептуальных подходов, а не гарантия, что факторизованное представление само по себе является причинным.

**Инженерный вывод:** раздельное хранение факторов, условий и источников облегчает проверку, но не доказывает причинную идентификацию.

### 3.5 Инвариантность — полезна, но недостаточна

Работы по causal representation learning показывают, что устойчивость отношений при изменении условий может быть полезным сигналом для переноса. Однако инвариантность сама по себе не всегда позволяет однозначно восстановить латентные причинные переменные; необходимы дополнительные предпосылки и проверки.

**Инженерный вывод:** invariant candidate всегда сопровождается условиями идентифицируемости, coverage report и альтернативными объяснениями. Стабильность на наблюдавшихся средах не означает универсальный закон.

### 3.6 Обобщение имеет несколько уровней

Обзор Rohlfs (2025) различает обобщение на уровне образцов, распределений, доменов, задач, модальностей и масштабов. Это означает, что успешный перенос на новые образцы внутри того же домена не равен переносу на новый домен или задачу.

**Инженерный вывод:** AL-326 ведёт отдельный реестр transfer scope и не сводит все виды generalization к одному показателю.

### 3.7 Ограничение биологической аналогии

Упомянутые исследования не доказывают, что архитектура AL-326 воспроизводит человеческий мозг или создаёт сознание. Научные результаты используются как основания для проверяемых инженерных гипотез.

## 4. Термины

- **Abstraction candidate:** обобщённое представление, полученное владельцем компетенции и переданное на проверку.
- **Abstraction level:** масштаб представления: instance, feature, category, relation/schema, process, domain model, cross-domain pattern.
- **Invariant candidate:** признак/отношение, предполагаемо сохраняющийся в заданных условиях.
- **Applicability envelope:** формальное описание областей и условий, в которых абстракция проверена или допускается к применению.
- **Contextual qualifier:** условие, при котором обобщение действительно либо меняет смысл.
- **Counterexample:** свидетельство, несовместимое с заявленным объёмом абстракции.
- **Exception:** наблюдение, требующее ограничить scope, но не обязательно опровергающее локальную закономерность.
- **Abstraction loss:** информация, отброшенная при переходе к более общему уровню.
- **Concretization path:** lineage от абстракции к её конкретным основаниям.
- **Abstraction path:** lineage от наблюдений к обобщению.
- **Task-conditioned projection:** представление понятия, отобранное под конкретную цель и ограничения задачи.
- **Transfer level:** вид переноса: sample, distribution, domain, task, modality или scale.
- **Revision proposal:** версионируемое предложение изменить scope, decomposition или статус абстракции.

## 5. Логические структуры данных

Физическое хранение остаётся в существующем SQL Memory Core и у владельцев AL-179/243/245. AL-326 задаёт контракты и не создаёт вторую базу знаний.

### 5.1 AbstractionCandidate
- abstraction_id, concept_ref, owner_ref, owner_version;
- abstraction_level, formal_definition_ref;
- included_features[], excluded_features[];
- abstraction_path_ref, evidence_manifest_ref;
- candidate_status.

### 5.2 ApplicabilityEnvelope
- envelope_id, abstraction_id, version;
- domain_scope[], task_scope[], object_population[];
- temporal_scope, spatial_or_scale_scope;
- preconditions[], operating_conditions[];
- assumptions[], known_exceptions[], unsupported_regions[];
- tested_environment_refs[], untested_regions[].

### 5.3 InvariantCandidate
- invariant_id, abstraction_id;
- variable_or_relation_ref, expected_stability;
- environments_tested[], environments_missing[];
- variation_dimensions[], observed_deviations[];
- competing_explanations[], identifiability_assumptions[];
- evidence_status, owner_decision.

### 5.4 AbstractionEvidenceLink
- link_id, abstraction_id, evidence_ref, evidence_version;
- relation_kind: SUPPORTS | QUALIFIES | CONTRADICTS | DEFINES | DERIVED_FROM;
- source_lineage_ref, context_ref, temporal_scope;
- direct_or_derived, transformation_chain.

### 5.5 AbstractionLossRecord
- loss_id, source_level, target_level;
- omitted_features[], merged_distinctions[], preserved_constraints[];
- expected_effect_on_prediction[], expected_effect_on_action[];
- reversibility_ref, accepted_by_task_owner.

### 5.6 AbstractionRevisionProposal
- proposal_id, abstraction_id, base_version;
- proposal_kind: NARROW_SCOPE | SPLIT | MERGE_CANDIDATES | DECOMPOSE | REDEFINE | DEPRECATE | RETAIN;
- trigger_evidence[], counterexamples[], alternatives[];
- predicted_effects[], validation_plan_ref;
- approval_state, decision_receipt.

### 5.7 TaskProjection
- projection_id, abstraction_id, task_ref;
- selected_level, selected_features[], suppressed_features[];
- required_precision, resource_budget;
- known_loss[], uncertainty_report;
- selected_reason, fallback_level.

### 5.8 TransferEvaluation
- transfer_id, abstraction_id, source_scope, target_scope;
- transfer_level, target_task;
- invariant_tests[], failure_modes[], counterexamples[];
- baseline_results[], calibration_manifest;
- result_status, owner_receipt.

## 6. Алгоритмы AL326.01–AL326.32

Все алгоритмы — процедуры единого когнитивного runtime. Они не являются самостоятельными агентами и не владеют долговременной памятью.

### AL326.01 — Приём abstraction candidate
**Вход:** candidate от AL-179/243/245/180.  
**Действия:** проверить owner, schema, version, formal definition, abstraction path и evidence manifest; сохранить входной payload без изменения.  
**Выход:** validated intake envelope.  
**Проверка:** известен владелец каждого семантического поля.  
**Отказ:** неполный пакет — STAGED, не исправлять содержимое догадкой.

### AL326.02 — Определение уровня абстракции
**Вход:** candidate и его evidence.  
**Действия:** определить, относится ли он к instance, feature, category, relation/schema, process, domain model или cross-domain pattern; зафиксировать признаки, по которым выбран уровень; выявить смешение уровней.  
**Выход:** abstraction level record.  
**Проверка:** уровень не определяется только названием понятия.  
**Отказ:** неоднозначный уровень передаётся владельцу.

### AL326.03 — Построение иерархической позиции
**Вход:** candidate, известные parent/child/sibling refs.  
**Действия:** запросить текущие hierarchy interfaces; построить ссылки на более конкретные и более общие представления; сохранить множественное наследование и контекстные ветви; не создавать новую онтологию.  
**Выход:** hierarchy placement proposal.  
**Проверка:** каждый parent/child link имеет relation type и owner.  
**Отказ:** конфликт иерархий направляется AL-129.

### AL326.04 — Проверка семантической совместимости уровней
**Вход:** candidate и связанные уровни.  
**Действия:** проверить, что переход между уровнями не меняет тип сущности, отношение или единицы измерения; отделить специализацию от аналогии; не трактовать соседство в иерархии как логическое следование.  
**Выход:** level compatibility report.  
**Проверка:** каждый переход семантически объясним.  
**Отказ:** несовместимый переход блокируется.

### AL326.05 — Выделение invariant candidates
**Вход:** существующие features/relations и evidence sets.  
**Действия:** собрать повторяющиеся свойства/отношения из уже обработанных знаний; сравнить контексты; пометить предполагаемые инварианты как кандидаты; сохранить изменчивые и неизвестные измерения.  
**Выход:** InvariantCandidate set.  
**Проверка:** инвариант не объявляется фактом только по частоте.  
**Отказ:** недостаточное разнообразие контекстов — INSUFFICIENT_COVERAGE.

### AL326.06 — Разделение инварианта и контекстного признака
**Вход:** invariant candidates и context metadata.  
**Действия:** проверить, меняется ли признак при смене домена, времени, масштаба, задачи и условий; если зависимость обнаружена, перенести её в contextual qualifier; если данных мало, сохранить UNKNOWN.  
**Выход:** invariant/context partition.  
**Проверка:** неизвестное не маркируется как постоянное.  
**Отказ:** неидентифицируемый признак остаётся unresolved.

### AL326.07 — Формирование applicability envelope
**Вход:** abstraction candidate, contexts, evidence.  
**Действия:** перечислить проверенные домены, задачи, объекты, интервалы времени, условия, предпосылки и ограничения; отдельно указать непроверенные области; scope не расширять за пределы данных.  
**Выход:** ApplicabilityEnvelope.  
**Проверка:** каждый scope claim имеет evidence link или пометку ASSUMED.  
**Отказ:** отсутствующая область остаётся UNSPECIFIED, а не universal.

### AL326.08 — Разделение подтверждённого и непроверенного scope
**Вход:** envelope и transfer evidence.  
**Действия:** разделить VALIDATED, SUPPORTED, PLAUSIBLE, UNTESTED и CONTRADICTED regions; указать уровень доказательств; запретить автоматическое распространение статуса между областями.  
**Выход:** scoped validity map.  
**Проверка:** валидность в одной области не переносится в другую.  
**Отказ:** недостаточно данных — UNTESTED.

### AL326.09 — Поиск контрпримеров к обобщению
**Вход:** abstraction statement и envelope.  
**Действия:** запросить AL-325/243 evidence retrieval для поиска исключений и отрицательных случаев; проверять контрпримеры именно в заявленном scope; сохранить источник и контекст каждого случая.  
**Выход:** counterexample report.  
**Проверка:** поиск учитывает неполноту покрытия.  
**Отказ:** отсутствие найденных случаев не означает доказанную универсальность.

### AL326.10 — Различение исключения и опровержения
**Вход:** candidate counterexamples и formal statement.  
**Действия:** определить, противоречит ли пример центральному утверждению или только выявляет пропущенное условие; предложить narrowing/branching как гипотезу; не переписывать исходную формулировку.  
**Выход:** contradiction classification.  
**Проверка:** rationale и логические условия сохраняются.  
**Отказ:** при неоднозначности — UNRESOLVED_COUNTEREXAMPLE.

### AL326.11 — Проверка устойчивости по средам
**Вход:** invariant candidate, environment partitions.  
**Действия:** сравнить стабильность при изменении среды и nuisance variables; отделить стабильность механизма от стабильности наблюдаемой корреляции; проверить coverage и confounding; сохранить все tested environments.  
**Выход:** invariance evaluation.  
**Проверка:** только наблюдавшиеся среды получают TESTED.  
**Отказ:** отсутствие variation data не трактуется как устойчивость.

### AL326.12 — Проверка временной устойчивости
**Вход:** evidence с временными метками и версионированное утверждение.  
**Действия:** проверить изменения во времени, дрейф условий и смену определений; различать временную закономерность и вневременное свойство; формировать temporal envelope.  
**Выход:** temporal stability profile.  
**Проверка:** временные границы указаны.  
**Отказ:** неизвестное время сохраняется как unknown.

### AL326.13 — Проверка масштабной устойчивости
**Вход:** представления и данные на разных масштабах.  
**Действия:** проверить, сохраняется ли структура при переходе micro/meso/macro или другой доменной шкале; выявить emergent properties и aggregation artifacts; не считать линейное масштабирование само собой разумеющимся.  
**Выход:** scale validity profile.  
**Проверка:** измеряемые величины и единицы согласованы.  
**Отказ:** неподтверждённая экстраполяция помечается OUT_OF_SCOPE.

### AL326.14 — Оценка abstraction loss
**Вход:** source-level representation и target-level abstraction.  
**Действия:** перечислить удалённые детали, объединённые различия и сохранённые ограничения; оценить, какие задачи потеряют точность; записать, как восстановить конкретный уровень.  
**Выход:** AbstractionLossRecord.  
**Проверка:** loss описан до применения представления в критической задаче.  
**Отказ:** неизвестная потеря — блокировать irreversible compression.

### AL326.15 — Выбор уровня абстракции под задачу
**Вход:** task goal, precision, available evidence, candidate levels, resource budget.  
**Действия:** сравнить полезность, потери, неопределённость, стоимость и требуемую точность; выбрать минимально сложный уровень, который сохраняет существенные для задачи различия; для safety-critical задач использовать более конкретный fallback.  
**Выход:** TaskProjection.  
**Проверка:** выбор объясним и содержит fallback.  
**Отказ:** если ни один уровень не соответствует требованиям, запросить дополнительные данные/уточнение.

### AL326.16 — Контекстная проекция понятия
**Вход:** concept ref, task context и candidate projections.  
**Действия:** создать task-conditioned view, выбирая релевантные признаки и qualifiers; сохранять базовую идентичность понятия и другие проекции; не переопределять термин глобально из-за одной задачи.  
**Выход:** TaskProjection.  
**Проверка:** view связан с базовым concept ID и версией.  
**Отказ:** конфликт значений — несколько projections, не silent overwrite.

### AL326.17 — Декомпозиция чрезмерно широкой абстракции
**Вход:** abstraction с несовместимыми кластерами свойств или counterexamples.  
**Действия:** предложить разбиение по устойчивым условиям, механизмам или контекстам; передать создание/обучение дочерних понятий AL-179; сохранить parent candidate как историческую версию.  
**Выход:** SPLIT revision proposal.  
**Проверка:** дочерние ветви имеют evidence links и различающие признаки.  
**Отказ:** если нет обоснованного partition criterion, не делить.

### AL326.18 — Обнаружение чрезмерной конкретизации
**Вход:** множество конкретных представлений и их общие структуры.  
**Действия:** запросить AL-179/180 на уже обнаруженные common patterns; проверить, не повторяется ли один и тот же набор отношений при заменяемых участниках; предложить abstraction candidate только владельцу понятия.  
**Выход:** over-specificity report.  
**Проверка:** не создавать абстракцию только из лексического сходства.  
**Отказ:** недостаточно структурных совпадений — сохранить конкретные записи.

### AL326.19 — Проверка композиционной сохранности
**Вход:** абстракция и её relation/part structure.  
**Действия:** проверить, сохраняет ли абстракция роли, направление, порядок, ограничения и допустимые композиции; использовать AL-325 для retrieval исходных связей; не считать совпадение имён эквивалентностью структуры.  
**Выход:** compositional preservation report.  
**Проверка:** все отброшенные роли отражены в abstraction loss.  
**Отказ:** потеря критической роли блокирует использование абстракции в этой задаче.

### AL326.20 — Различение корреляционного и причинного инварианта
**Вход:** invariant candidate, evidence kind и causal status.  
**Действия:** определить, поддерживает ли evidence только устойчивую ассоциацию или также причинный механизм; запросить causal owner AL-243/247/248; требовать интервенционные/контрфактические данные там, где они необходимы; не повышать causal status автоматически.  
**Выход:** causal-status boundary report.  
**Проверка:** observational invariance не переименована в causal law.  
**Отказ:** причинная идентификация не установлена — ASSOCIATIONAL_ONLY.

### AL326.21 — Проверка альтернативных объяснений
**Вход:** abstraction, invariant and transfer claims.  
**Действия:** сформировать список конкурирующих объяснений, скрытых факторов и альтернативных разбиений; передать моделирование AL-247 и experiment design AL-248; записать различающие предсказания.  
**Выход:** alternative-explanation set.  
**Проверка:** хотя бы одна правдоподобная альтернатива рассмотрена, если задача допускает.  
**Отказ:** недоступные данные — UNTESTED_ALTERNATIVES.

### AL326.22 — Выбор transfer level
**Вход:** source/target domains, task and representation.  
**Действия:** классифицировать transfer как sample, distribution, domain, task, modality или scale; не смешивать перенос внутри распределения с междоменным переносом; зафиксировать target novelty.  
**Выход:** TransferEvaluation manifest.  
**Проверка:** уровень переноса задан до теста.  
**Отказ:** неизвестный target scope — NOT_CLASSIFIED.

### AL326.23 — Оценка переноса на новый домен
**Вход:** abstraction, target domain evidence and baseline.  
**Действия:** проверять перенос на отдельном домене, не участвовавшем в создании абстракции; сравнить с domain-specific baseline; учитывать distribution shift и неизвестные условия; передать итог AL-250.  
**Выход:** cross-domain transfer report.  
**Проверка:** target domain не использовался при tuning.  
**Отказ:** при leakage результат INVALID.

### AL326.24 — Обнаружение leakage и кругового обобщения
**Вход:** evidence lineage, training/calibration/test partitions.  
**Действия:** выявить пересечение источников, дубликаты, производные данные и повторное использование target examples; проверить, не включены ли тестовые данные в исходную абстракцию; блокировать circular validation.  
**Выход:** leakage audit.  
**Проверка:** разделение основано на lineage, а не только на строках.  
**Отказ:** неизвестная зависимость — VALIDATION_COMPROMISED.

### AL326.25 — Сравнение конкурирующих абстракций
**Вход:** candidate abstractions и task profile.  
**Действия:** сравнить explanatory coverage, predictive utility, complexity, abstraction loss, evidence quality, counterexamples and scope; сохранить Pareto alternatives; не сводить критерии к единому score без обоснования весов.  
**Выход:** comparative abstraction report.  
**Проверка:** причины trade-offs видимы.  
**Отказ:** несопоставимые candidates не ранжируются искусственно.

### AL326.26 — Выявление дрейфа абстракции
**Вход:** versioned candidate, new evidence and changing context.  
**Действия:** обнаруживать новые исключения, изменение частоты/распределения признаков, смену терминологии и механизмов; отличать drift в мире от drift в источниках/измерениях; создавать revision proposal.  
**Выход:** abstraction drift alert.  
**Проверка:** drift signal привязан к конкретным наблюдениям.  
**Отказ:** слабый сигнал маркируется WATCH, не automatic revise.

### AL326.27 — Обратимый пересмотр абстракции
**Вход:** revision proposal and prior version.  
**Действия:** предложить NARROW_SCOPE, SPLIT, DECOMPOSE, REDEFINE, RETAIN или DEPRECATE; хранить предыдущую версию и полный diff; требовать approval владельца AL-179/243/245 в зависимости от происхождения представления.  
**Выход:** versioned revision proposal.  
**Проверка:** ни один исходный evidence record не изменён.  
**Отказ:** без owner approval остаётся PROPOSED.

### AL326.28 — Проверка согласованности иерархии
**Вход:** hierarchy graph and revision.  
**Действия:** обнаруживать циклы, невозможные отношения parent/child, несовместимые единицы, пересекающиеся scopes и конфликтующие определения; не удалять допустимое множественное наследование без schema rule.  
**Выход:** hierarchy consistency report.  
**Проверка:** все нарушения перечислены с refs.  
**Отказ:** критическая несогласованность блокирует projection.

### AL326.29 — Формирование abstraction explanation
**Вход:** selected abstraction, task projection and lineage.  
**Действия:** объяснить, что обобщено, что отброшено, какие инварианты поддержаны, какие исключения известны, где scope не проверен и почему выбран этот уровень; показать concretization path.  
**Выход:** human-readable abstraction explanation.  
**Проверка:** каждый substantive statement связан с evidence/assumption.  
**Отказ:** неполное происхождение явно обозначается.

### AL326.30 — Передача владельцам компетенций
**Вход:** abstraction reports and proposals.  
**Действия:** category/concept creation — AL-179; analogy mapping — AL-180; source claims and world-model admission — AL-243; long-term hierarchy/consolidation — AL-245; simulation — AL-247; experiment design — AL-248; transfer evaluation — AL-250; conflicts — AL-129; provenance — AL-130; shared execution — AL-321/322.  
**Выход:** typed handoff receipts.  
**Проверка:** owner, payload version and acceptance status recorded.  
**Отказ:** unknown owner — STAGED.

### AL326.31 — Ресурсно-адаптивное управление глубиной
**Вход:** task urgency, representation complexity, CPU/RAM/time budget.  
**Действия:** выбрать depth of hierarchy exploration и number of alternatives; сохранять нерассмотренные ветви; для важных решений приостанавливать coarse projection и запрашивать concrete evidence; подчиняться AL-322.  
**Выход:** bounded abstraction search trace.  
**Проверка:** resource truncation явно отражён.  
**Отказ:** частичный поиск не маркируется COMPLETE.

### AL326.32 — Воспроизводимость abstraction decision
**Вход:** candidate versions, task profile, policy, evidence snapshot.  
**Действия:** сохранить manifest выбранного уровня, rejected alternatives, loss records, envelope version, lineage and algorithm versions; обеспечить детерминированный tie-break; сравнивать повторный результат на pinned snapshot.  
**Выход:** immutable abstraction decision artifact.  
**Проверка:** решение воспроизводимо.  
**Отказ:** неполный manifest — NON_REPRODUCIBLE.

## 7. Конечный автомат

RECEIVED → SCHEMA_CHECK → LEVEL_CLASSIFICATION → HIERARCHY_PLACEMENT → INVARIANT_ASSESSMENT → APPLICABILITY_ENVELOPE → COUNTEREXAMPLE_AND_TRANSFER_CHECK → LOSS_ASSESSMENT → TASK_PROJECTION → EXPLANATION → OWNER_HANDOFF.

Терминальные и промежуточные статусы:
- ACCEPTED_FOR_TASK_PROJECTION;
- STAGED;
- NEEDS_OWNER_INPUT;
- INSUFFICIENT_COVERAGE;
- OUT_OF_SCOPE;
- AMBIGUOUS;
- CONTRADICTED;
- REVISION_PROPOSED;
- VALIDATION_COMPROMISED;
- PARTIAL;
- BLOCKED;
- DEFERRED;
- FAILED.

ACCEPTED_FOR_TASK_PROJECTION не означает универсальную истинность, causal proof или admission в canonical memory.

## 8. Межсистемные контракты

### 8.1 AL-179 — понятия и категории
AL-179 создаёт/обучает понятия и композиционные категории. AL-326 возвращает scope diagnostics, abstraction loss, counterexample classifications и предложения по уровню; не переписывает category definition самостоятельно.

### 8.2 AL-180 — аналогия
AL-180 владеет структурным mapping между source и target. AL-326 классифицирует уровень переноса и проверяет applicability envelope; сходство не заменяет mapping.

### 8.3 AL-243 — извлечение и модель мира
AL-243 владеет source claims, entity/relation extraction, verification/admission и world-model projection. AL-326 проверяет scope и abstraction quality уже существующих кандидатов; не извлекает новые факты.

### 8.4 AL-245 — иерархия и консолидация
AL-245 владеет долговременным hierarchical representation и consolidation. AL-326 выдаёт версионируемые proposals и task projections; физическое хранение/перестройка выполняются владельцем.

### 8.5 AL-247/248/250
AL-247 проверяет модель в симуляции; AL-248 проектирует различающие эксперименты; AL-250 измеряет перенос. AL-326 не подменяет эти проверки аналитической оценкой.

### 8.6 AL-129/130 и canonical memory
Конфликты направляются AL-129, provenance — AL-130. AL-326 имеет read/evaluate/propose/project-for-task authority, но не имеет direct canonical write или approval authority.

## 9. Инварианты INV326-01–INV326-36

- **INV326-01:** AL-326 не создаёт параллельную онтологию или базу знаний.
- **INV326-02:** первичное обучение категорий остаётся AL-179.
- **INV326-03:** source extraction и admission остаются AL-243.
- **INV326-04:** analogy mapping остаётся AL-180.
- **INV326-05:** физическая консолидация остаётся AL-245.
- **INV326-06:** каждый candidate имеет владельца и версию.
- **INV326-07:** уровень абстракции не определяется только названием.
- **INV326-08:** переход уровня сохраняет типы и единицы измерения.
- **INV326-09:** иерархическая связь не считается логическим следованием без правила.
- **INV326-10:** инвариант остаётся кандидатом до проверки.
- **INV326-11:** частота не равна универсальности.
- **INV326-12:** неизвестный признак не считается постоянным.
- **INV326-13:** контекстные условия сохраняются явно.
- **INV326-14:** applicability envelope ограничен имеющимися доказательствами.
- **INV326-15:** непроверенные области не получают статус VALIDATED.
- **INV326-16:** отсутствие контрпримеров не доказывает универсальность.
- **INV326-17:** exception и contradiction различаются.
- **INV326-18:** исходные наблюдения никогда не переписываются абстракцией.
- **INV326-19:** каждое обобщение имеет concretization path.
- **INV326-20:** каждый переход абстракции фиксирует abstraction loss.
- **INV326-21:** необратимое удаление деталей не допускается.
- **INV326-22:** выбор task projection учитывает требуемую точность.
- **INV326-23:** safety-critical projection имеет concrete fallback.
- **INV326-24:** task-conditioned view не переопределяет глобальное понятие.
- **INV326-25:** корреляционный инвариант не называется причинным законом.
- **INV326-26:** invariance не доказывает причинную идентификацию.
- **INV326-27:** перенос между доменами тестируется отдельно от sample generalization.
- **INV326-28:** test lineage не пересекается с training evidence незаметно.
- **INV326-29:** альтернативные абстракции сохраняются.
- **INV326-30:** revision proposal не изменяет canonical memory до owner approval.
- **INV326-31:** все пересмотры версионируются и обратимы.
- **INV326-32:** иерархические циклы и schema conflicts обнаруживаются.
- **INV326-33:** объяснение содержит evidence, loss, scope, exclusions и uncertainty.
- **INV326-34:** ресурсная обрезка явно маркируется PARTIAL.
- **INV326-35:** retrieval score не подменяет epistemic status.
- **INV326-36:** биологическая аналогия не является доказательством сознания или нейробиологической эквивалентности.

## 10. Метрики и план проверки

Основные показатели:
- abstraction level classification accuracy;
- invariant precision/recall;
- contextual qualifier recall;
- applicability-envelope coverage and overreach rate;
- exception/contradiction classification accuracy;
- counterexample retrieval recall;
- abstraction loss detection;
- task projection utility vs concrete and overly coarse baselines;
- hierarchy consistency;
- cross-domain/task/modality/scale transfer;
- calibration and uncertainty quality;
- source-lineage leakage;
- explanation completeness;
- revision reversibility;
- deterministic reproducibility;
- CPU/RAM/time budget.

Проверки проводить с разделением данных по domain, time, task и source lineage. Использовать контрфактические и adversarial fixtures: один термин — разные смыслы; одинаковая форма — разные механизмы; стабильная корреляция с меняющейся причинной структурой; контрпример вне исходного scope; изменение единиц; смена временного режима; aggregation paradox; скрытый confounder; дубликаты данных между train/test; потеря критического свойства при укрупнении абстракции.

Не фиксировать универсальные веса/пороги до независимой калибровки. Публиковать отрицательные результаты и scope ограничения.

## 11. Уровни зрелости

- **L1:** спецификация и validation plan.
- **L2:** контрактные структуры и детерминированная оценка abstraction candidates на локальных fixtures.
- **L3:** интеграция с AL-179/180/243/245/247/248/250; lineage, conflict, resource and rollback checks.
- **L4:** независимая оценка на нескольких доменах и новых задачах с holdout.
- **L5:** эксплуатация в ограниченных доменах после governance, safety, reliability и human review.

Создание документа не повышает зрелость автоматически.

## 12. Правило внедрения

Первым этапом провести inventory существующих SQL-таблиц и контрактов AL-179/243/245. Не добавлять постоянные таблицы до доказательства, что текущие структуры не подходят. Начать с read-only evaluation, scope envelope и abstraction decision artifacts. Внедрять task projection только после тестов на abstraction loss и concrete fallback. Любые изменения канонических понятий/иерархий выполняют их владельцы после проверки и необходимого human approval.

Сохранять полную детализацию алгоритмов и источников. Запрет на упрощение и сокращение действует. GitHub Actions/CI не запускать на промежуточных шагах.
