# AL-AR04-195-A41 — Derivation-Lineage-Aware Cross-Domain Assessment of Compositional Law Candidates

**Identifier:** AL-195-A41  
**Версия:** 1.0  
**Статус спецификации:** L1 — подробная архитектурная спецификация; полная реализация, исполнение экспериментов и независимая валидация не заявляются.
**Реализация:** частичный runtime-срез L2 описан в [отчёте реализации](../experiments/76_AL195_A41_IMPLEMENTATION_PROGRESS_AND_RUNTIME_TEST_REPORT.md); полная реализация AL-195-A41 не заявляется.  
**Владелец:** AL-195 — междоменная сходимость, синтез общих принципов и независимая проверка.  
**Интеграции:** AL-201-A45, AL-201-A44, AL-201-A41–A43, AL-133, AL-140, AL-163, AL-200, AL-218, AL-130, Evidence Ledger.  
**Архитектурная константа:** одна Cognitive Identity; AL-195 является исследовательским контуром единого разума, а не отдельным агентом.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Причина расширения и граница ответственности

AL-195 уже содержит процедуры междоменного синтеза, структурных сигнатур, отображений, группирования независимых свидетельств, обнаружения общих зависимостей, построения матриц предсказаний, контрпримерного анализа и определения допустимой ширины общего утверждения. AL-201-A45 отдельно формирует составные кандидаты закономерностей из типизированных единиц знания и сохраняет их происхождение в derivation DAG.

Аудит выявил не отсутствие общего алгоритма междоменного синтеза, а более узкий интерфейсный пробел: нет полного протокола приёма **составного закона-кандидата вместе с графом вывода**, проверки его междоменной переносимости и различения следующих независимых вопросов:

1. корректно ли применены локальные правила композиции;
2. следует ли итог из исходных посылок формально;
3. корректны ли типы, семантические роли и размерности;
4. существует ли структурное соответствие между доменами;
5. независимы ли данные и измерения;
6. независимы ли модели, калибровки, программные реализации и исходные теории;
7. подтверждается ли общий причинный механизм;
8. насколько широко допустимо итоговое утверждение.

Без этого одна исходная посылка может войти в несколько композиционных ветвей, породить несколько формул, вычислительных маршрутов или публикаций и ошибочно выглядеть как несколько независимых подтверждений. Разные идентификаторы и разные пути вывода не доказывают независимость.

**AL-195-A41 не выполняет композицию закономерностей.** Это владелец AL-201-A45 и соответствующие предметные алгоритмы. A41 принимает неизменяемые версии их результатов и проверяет междоменную состоятельность, lineage, независимость и границы обобщения.

### 1.1. Разделение владельцев

- **AL-201-A45:** формирует составные кандидаты закономерностей, применяет типизированные правила композиции, сохраняет промежуточные узлы, предпосылки, контрпримеры и зависимости в derivation DAG.
- **AL-195-A41:** строит lineage-aware evidence view, проверяет междоменные соответствия, общие зависимости, независимость тестов, альтернативные объяснения и допустимый уровень обобщения.
- **AL-195-A13/A14:** предоставляют общие механизмы группирования независимых свидетельств и обнаружения общих зависимостей; A41 специализирует их на составных законах и наследуемых графах вывода, не заменяя их.
- **AL-201-A44:** владеет evidence-calibrated validity envelope. A41 передаёт ему ограничения и не выпускает сертификаты применимости самостоятельно.
- **AL-133:** владеет абстракцией и многоуровневым обобщением.
- **AL-163:** владеет структурным/причинным отображением и управляемым переносом.
- **AL-140:** владеет физической интерпретацией, размерностями, физическими моделями и предметными законами.
- **AL-200:** выбирает различающие эксперименты; A41 передаёт ему зафиксированные конкурирующие предсказания.
- **AL-218:** управляет памятью, replay и консолидацией; A41 не меняет память автоматически.
- **AL-130 / Evidence Ledger:** сохраняют provenance, версии и неизменяемую историю свидетельств.

### 1.2. Научные основания и ограничения переноса

1. Xia, M. & Zhang, W. (2026), “Data-driven progressive discovery of physical laws”, *Physical Review Research*, 8, 043120, DOI: [10.1103/f2kp-pp4q](https://doi.org/10.1103/f2kp-pp4q). CoSR представляет поиск закона как цепочку интерпретируемых единиц знания, постепенно объединяемых по явной логике; продемонстрирован на выбранных задачах физики и инженерного масштабирования. Это основание для проверки композиционных цепочек, но не доказательство универсальности метода.
2. Cory-Wright, R. et al. (2024), “Evolving scientific discovery by unifying data and background knowledge with AI Hilbert”, *Nature Communications*, 15, 5922, DOI: [10.1038/s41467-024-50074-w](https://doi.org/10.1038/s41467-024-50074-w). Работа показывает формальное сочетание экспериментальных данных и выражаемых в полиномиальной форме фоновых знаний с сертификатами в заявленном математическом классе. Сертификат условен относительно корректности исходных аксиом и не подтверждает автоматически физическую интерпретацию.
3. Cornelio, C. et al. (2026), “The Need for Verification in AI-Driven Scientific Discovery”, *Philosophical Transactions of the Royal Society A*, DOI: [10.1098/rsta.2024.0591](https://doi.org/10.1098/rsta.2024.0591). Авторы подчёркивают, что генерация гипотез может опережать возможности проверки и что прозрачная проверка должна быть центральной частью AI-assisted discovery.
4. Makke, N. & Chawla, S. (2024), “Interpretable scientific discovery with symbolic regression: a review”, *Artificial Intelligence Review*, 57, 2, DOI: [10.1007/s10462-023-10622-0](https://doi.org/10.1007/s10462-023-10622-0). Обзор символьной регрессии и интерпретируемых математических выражений; компактность и интерпретируемость сами по себе не доказывают истинность или междоменную переносимость.
5. Ruan, K. et al. (2025), “Discovering physical laws with parallel symbolic enumeration”, *Nature Computational Science*, DOI: [10.1038/s43588-025-00904-8](https://doi.org/10.1038/s43588-025-00904-8). Показывает масштабируемый поиск символьных выражений на наборе синтетических и экспериментальных задач; качество поиска на benchmark не заменяет проверку независимости данных и корректности междоменного вывода.

**Ограничение:** источники мотивируют конкретные процедуры композиции и верификации, но не подтверждают, что одна композиционная схема подходит всем наукам, что одинаковая формула означает одинаковый механизм или что IThink уже способен открывать новые физические законы.

## 2. Эпистемические различия

Каждая оценка хранит раздельные поля:

- `composition_validity` — корректно ли применены правила вывода в пределах типизированных контрактов;
- `formal_derivability` — следует ли заключение из посылок по указанным формальным правилам;
- `dimensional_validity` — согласованы ли типы физических величин, единицы и размерности;
- `cross_domain_structural_match` — существует ли проверенное отображение структур;
- `empirical_support` — согласуются ли предсказания с независимыми наблюдениями;
- `evidence_independence` — насколько независимы данные, измерения, инструменты, модели и проверки;
- `mechanism_correspondence` — подтверждена ли одинаковость причинного механизма отдельными механизмными тестами;
- `validity_envelope` — где и при каких условиях утверждение допустимо;
- `generality_level` — насколько широка формулировка, поддерживаемая проверками.

Нельзя сводить перечисленные характеристики к одному confidence score. Высокая композиционная корректность не доказывает эмпирическую истинность посылок. Формальная выводимость не делает исходные аксиомы истинными. Эмпирическое согласие не доказывает единственность модели. Структурный изоморфизм не доказывает общий физический механизм.

### 2.1. Статусы результата

- `FORMAL_WITHIN_PREMISES` — заключение формально следует из указанных предпосылок и правил.
- `COMPOSITIONALLY_VALID_CANDIDATE` — локальная цепочка прошла проверку типов и правил, но внешняя истинность не установлена.
- `CROSS_DOMAIN_STRUCTURAL_MATCH` — существует явно заданное и проверенное структурное соответствие.
- `INDEPENDENTLY_TESTED_LIMITED` — кандидат прошёл заранее заданные независимые тесты в указанной области.
- `MECHANISMALLY_SUPPORTED_LIMITED` — есть отдельные свидетельства механистического соответствия в ограниченной области.
- `GENERALITY_UNRESOLVED` — более широкое обобщение не установлено.
- `REFUTED_IN_DECLARED_SCOPE` — найден воспроизводимый контрпример в заявленной области.
- `INSUFFICIENT_EVIDENCE` — независимости или объёма данных недостаточно.

Эти значения не образуют обязательную линейную лестницу. Формальная теорема и эмпирически поддержанный физический закон — разные типы результата, а не просто разные баллы одной шкалы.

## 3. Контракты данных

### 3.1. CompositeLawEvidencePackage

Неизменяемый входной пакет из AL-201-A45:

- `package_id`, `package_version`;
- `composite_candidate_id`, `candidate_version`;
- `derivation_graph_ref`, `derivation_graph_hash`;
- `composition_rule_versions[]`;
- `knowledge_unit_refs[]` и их версии;
- `premise_refs[]`;
- `assumption_refs[]`;
- `intermediate_node_refs[]`;
- `prediction_refs[]`;
- `counterexample_refs[]`;
- `validity_scope_ref`;
- `source_data_refs[]`;
- `source_model_refs[]`;
- `source_experiment_refs[]`;
- `evidence_refs[]`;
- `uncertainty_contract_ref`;
- `producer_algorithm_id`, `producer_version`;
- `created_at`, `content_hash`.

Пакет должен включать полный транзитивный список зависимостей либо ссылку на воспроизводимый immutable snapshot. Неполная цепочка происхождения не трактуется как пустая цепочка.

### 3.2. DerivationLineageGraph

Производное представление происхождения:

- `lineage_graph_id`, `version`;
- `nodes[]`: premise, observation, dataset, instrument, calibration, preprocessing, model, rule, intermediate_result, final_candidate, prediction, test, publication;
- `edges[]`: derived_from, measured_by, calibrated_by, transformed_by, composed_with, constrained_by, evaluated_on, reported_in, independently_reimplemented_by;
- `node_versions[]`;
- `edge_provenance[]`;
- `common_ancestor_sets[]`;
- `uncertain_links[]`;
- `missing_lineage_regions[]`;
- `graph_hash`.

Рёбра имеют направление и семантику. Нельзя считать два узла независимыми только из-за разных идентификаторов. Неизвестная связь остаётся UNKNOWN, а не считается отсутствующей.

### 3.3. EvidenceIndependenceAssessment

- `assessment_id`;
- `evidence_item_refs[]`;
- `data_overlap_status`;
- `shared_instrument_status`;
- `shared_calibration_status`;
- `shared_preprocessing_status`;
- `shared_model_status`;
- `shared_theory_status`;
- `shared_author_or_institution_status`;
- `shared_software_status`;
- `common_ancestor_paths[]`;
- `independent_dimensions[]`;
- `dependent_dimensions[]`;
- `unknown_dimensions[]`;
- `rationale_refs[]`;
- `review_status`.

Независимость — векторная характеристика. Два исследования могут использовать разные наборы данных, но общий прибор или одну модель; это не абсолютная независимость. Совпадение авторов само по себе не доказывает зависимость, а разные авторы не доказывают независимость.

### 3.4. CrossDomainCompositionAssessment

- `assessment_id`, `assessment_version`;
- `composite_candidate_ref`;
- `source_package_hash`;
- `domain_model_refs[]`;
- `mapping_refs[]`;
- `lineage_graph_ref`;
- `independence_assessment_refs[]`;
- `prediction_matrix_ref`;
- `holdout_protocol_ref`;
- `counterexample_set_ref`;
- `validity_envelope_ref`;
- `composition_validity`;
- `formal_derivability`;
- `dimensional_validity`;
- `cross_domain_structural_match`;
- `empirical_support`;
- `evidence_independence`;
- `mechanism_correspondence`;
- `generality_level`;
- `unresolved_questions[]`;
- `limitations[]`;
- `review_decision`;
- `reviewer_refs[]`;
- `reproducibility_manifest_ref`;
- `created_at`.

### 3.5. LineagePartition

- `partition_id`;
- `evidence_item_refs[]`;
- `dependency_components[]`;
- `independence_claims[]`;
- `unknown_dependency_edges[]`;
- `partition_method`;
- `partition_method_version`;
- `manual_review_required`;
- `limitations[]`.

Partition не является доказательством статистической независимости. Это явная модель известных и предполагаемых зависимостей, используемая для планирования и интерпретации тестов.

## 4. Алгоритм AL-195-A41 — Derivation-Lineage-Aware Cross-Domain Assessment

**Цель:** оценить, сохраняет ли составной закон-кандидат доказательную состоятельность при переносе между доменами, и не создаёт ли композиционный граф ложное впечатление множественной независимой поддержки.

**Вход:** CompositeLawEvidencePackage, целевые DomainModelRecord, versioned DomainMapping, независимые данные и протоколы проверки.

**Выход:** CrossDomainCompositionAssessment, LineagePartition, PredictionMatrix, список ограничений и переданные запросы на независимую проверку.

### AL-195-A41-01. Приём и фиксация неизменяемого пакета

1. Проверить идентификатор, версию, producer algorithm и hash пакета.
2. Проверить доступность derivation graph по указанной версии.
3. Сверить graph hash с пакетом.
4. Получить транзитивные зависимости всех конечных узлов.
5. Проверить наличие версий правил композиции, knowledge units, assumptions и premises.
6. Сохранить ссылку на исходный пакет без модификации.
7. Если часть графа недоступна, зарегистрировать MISSING_LINEAGE_REGION и прекратить выводы о полной независимости.
8. Не пересобирать и не исправлять пакет на стороне AL-195; ошибки возвращаются владельцу AL-201-A45.

### AL-195-A41-02. Проверка внутренней композиционной состоятельности

1. Проверить, что каждый внутренний узел ссылается на известные входные узлы и версию правила.
2. Проверить отсутствие циклов в derivation DAG.
3. Проверить типы входов и выходов каждого правила по исходному контракту.
4. Проверить размерности там, где они применимы.
5. Проверить, что все assumptions явно представлены и связаны с зависимыми выводами.
6. Проверить сохранение intermediate results, альтернативных ветвей и rejected candidates.
7. Сравнить производный итог с результатом AL-201-A45 по hash и версии.
8. Если проверка не пройдена, сохранить INVALID_COMPOSITION_INPUT и не использовать пакет для междоменного утверждения.

### AL-195-A41-03. Построение транзитивной карты происхождения

1. Развернуть каждый premise, observation, dataset, experiment, instrument, calibration, preprocessing pipeline, model, rule и evaluation record.
2. Построить ориентированный граф происхождения.
3. Объединить ссылки на один источник по устойчивому identity/version, а не по текстовому сходству.
4. Выделить общих предков для всех конечных составных ветвей.
5. Различать прямую общую зависимость и опосредованную зависимость через теорию, программную реализацию, калибровку или датасет.
6. Отметить неизвестные участки и конфликтующие provenance.
7. Вычислить lineage fingerprint как детерминированную сводку ссылок, версий и зависимостей.
8. Не использовать fingerprint как замену графу и не считать похожие fingerprint автоматическим доказательством зависимости.

### AL-195-A41-04. Разделение композиционной множественности и независимости свидетельств

1. Сгруппировать конечные кандидаты по общим исходным посылкам и данным.
2. Построить dependency components по установленным связям.
3. Отдельно учесть общие приборы, калибровки, предобработку, симуляторы, обучающие наборы, фоновые теории и программные библиотеки.
4. Отделить повторное вычисление одной посылки от нового наблюдения.
5. Отделить независимую реализацию метода от независимого измерения.
6. Отделить новый домен от независимого домена: разные названия дисциплин не гарантируют независимости физической основы или данных.
7. Для неизвестных связей использовать UNKNOWN_DEPENDENCY.
8. Не складывать число ветвей derivation DAG как количество подтверждений.

### AL-195-A41-05. Сопоставление составных законов между доменами

1. Получить versioned DomainMapping от AL-163 или соответствующего владельца.
2. Проверить semantic role, variable type, units, dimensional signature, boundary conditions и temporal interpretation.
3. Сравнивать математическую структуру после явного отображения, а не после произвольного переименования символов.
4. Проверить, какие компоненты композиционной цепи имеют соответствие, а какие остаются domain-specific.
5. Сохранить unmatched nodes, unmatched relations и mapping residuals.
6. Сравнить не только конечную формулу, но и структуру derivation, если заявляется соответствие пути вывода.
7. Не требовать идентичности derivation histories, если утверждается только равенство математического результата.
8. Не объявлять общий механизм на основании совпадения формы или композиционной схемы.

### AL-195-A41-06. Построение lineage-aware матрицы предсказаний

1. Получить предсказания составного кандидата и конкурирующих моделей.
2. Для каждого домена зафиксировать входные условия, область параметров, единицы, uncertainty и ожидаемые различия.
3. Указать, какие предсказания являются следствием общих premises, а какие требуют новых независимых данных.
4. Разделить fit-to-source, retrospective reconstruction, cross-validation, locked holdout и external replication.
5. Зафиксировать версию матрицы и протокола до получения holdout результатов.
6. Не допускать повторного использования holdout для настройки mapping или выбора формулы без создания нового holdout.
7. Если независимый holdout отсутствует, ограничить статус результата.

### AL-195-A41-07. Выявление circular support и evidence laundering

1. Проверить, не использовались ли результаты, которые кандидат должен предсказывать, при построении исходных premises.
2. Проверить, не были ли доменные mappings подобраны после просмотра holdout.
3. Проверить, не включены ли derived predictions обратно в исходную библиотеку как новые observations.
4. Проверить, не считается ли одна публикация, пересказанная в нескольких источниках, несколькими evidence items.
5. Проверить, не повторяет ли независимый evaluator тот же код, данные или допущения без отдельной проверки.
6. Проверить, не используется ли формальная теорема как независимое эмпирическое подтверждение её собственных предпосылок.
7. При обнаружении цикла аннулировать зависимую оценку и сохранить trace.
8. Возвращать исправление в соответствующий владеющий контур; не переписывать исходную историю.

### AL-195-A41-08. Проверка альтернативных объяснений и механистической неоднозначности

1. Сформировать альтернативы: общий математический принцип, разные механизмы с одной формой уравнения, общий источник данных, общая модельная предпосылка, случайное соответствие, артефакт нормализации, композиционная переобученность.
2. Для каждой альтернативы сформулировать различающее предсказание.
3. Отдельно оценить, может ли одна формула быть получена из разных физических механизмов.
4. Проверить необходимость каждого промежуточного узла композиционной цепи.
5. Найти случаи, где альтернативные derivation chains дают одинаковый конечный результат, но разные domain implications.
6. Сохранить неидентифицируемые альтернативы; не выбирать победителя по простоте без обоснованного критерия.
7. Передать причинные различения в AL-163/168/193 и физические — в AL-140.

### AL-195-A41-09. Проверка независимых доменов и контрпримеров

1. Выбрать домены, не использованные для настройки исходной композиции и mapping.
2. Проверить независимость источников, измерений и модельных предпосылок.
3. Проверить положительные, отрицательные и нейтральные аналогии.
4. Искать контрпримеры на границах режимов и при изменении масштаба.
5. Минимизировать контрпример, сохраняя исходные данные и условия.
6. Разделить отказ математического отображения, отказ эмпирического предсказания и отказ механистической гипотезы.
7. Если независимых доменов нет, результат не получает cross-domain validation status.
8. Передавать различающие эксперименты в AL-200.

### AL-195-A41-10. Передача validity envelope и неопределённости

1. Сформировать перечень подтверждённых условий и исключений.
2. Сохранить отдельные границы для каждой компоненты композиционной цепи.
3. Проверить, не является ли итоговая область действия шире пересечения областей действия premises.
4. При композиции ограничений вычислять консервативную область только при корректной семантике условий; иначе оставлять область UNKNOWN.
5. Передать доказательства и контрпримеры в AL-201-A44 для построения или обновления evidence-calibrated validity envelope.
6. Не расширять envelope по аналогии, числу доменов или количеству derivation paths.
7. Сохранять неопределённость mapping, параметров, измерений, модели и provenance раздельно.

### AL-195-A41-11. Классификация и review

1. Заполнить CrossDomainCompositionAssessment всеми независимыми статусами.
2. Назначить формулировку утверждения по наиболее слабому критическому звену, а не по самому сильному локальному результату.
3. Если composition validity не установлена, не делать междоменный вывод.
4. Если composition valid, но independent evidence неизвестна, использовать INSUFFICIENT_EVIDENCE.
5. Если математическая структура совпадает, но механизмы не проверены, указать STRUCTURAL_MATCH_WITH_MECHANISM_UNKNOWN.
6. Если holdout провален, сохранить REFUTED_IN_DECLARED_SCOPE или PARTIAL_FAILURE с точной областью.
7. Передать assessment на человеческое review перед добавлением в общую библиотеку общих принципов.
8. Сохранить несогласия reviewers и основания решения.

### AL-195-A41-12. Регистрация, воспроизводимость и пересмотр

1. Зарегистрировать assessment, исходные hashes, lineage graph, mapping versions и test protocol.
2. Создать воспроизводимый manifest для каждого расчёта и сравнения.
3. Сохранить исходные и derived artifacts раздельно.
4. При изменении premise, rule, mapping, source dataset или validity envelope пометить зависимые оценки STALE.
5. Пересчитать только зависимые узлы, сохраняя прежние версии.
6. Не обновлять автоматически production knowledge, доверенное ядро, цели, safety policy или физическое управление.
7. Объяснить, что было составлено, какие источники общие, какие тесты независимы, что осталось неизвестным и почему.
8. Отправить результаты в общий реестр AL-195 только после human review.

## 5. Инварианты AL-195-A41

1. Derivation graph и evidence graph — разные графы с разной семантикой.
2. Количество derivation branches не равно количеству независимых подтверждений.
3. Одинаковая формула не доказывает одинаковый механизм.
4. Одинаковый механизм не выводится только из одинаковых переменных или символов.
5. Формальная выводимость условна относительно посылок и правил.
6. Источники с общим предком не считаются независимыми без отдельного обоснования.
7. Неизвестная зависимость не трактуется как независимость.
8. Независимость по данным не означает независимость по прибору, калибровке, модели или теории.
9. Повторный запуск того же алгоритма на тех же данных не является независимой репликацией.
10. Отдельная реализация кода не гарантирует независимость исходных данных и предпосылок.
11. Holdout фиксируется до настройки mapping и формулы.
12. Результат с неполным provenance не получает статус полной независимой проверки.
13. Ограничения каждой premise наследуются составным кандидатом.
14. Пересечение validity envelopes не может быть расширено без новых свидетельств.
15. Контрпример не удаляется после пересмотра гипотезы.
16. Любая оценка ссылается на точные версии всех входов.
17. Human review обязателен для допуска общего принципа в библиотеку.
18. A41 не выполняет автоматическое изменение постоянных знаний и производственного поведения.

## 6. Ошибки и обработка

- `A41_MISSING_DERIVATION_GRAPH` — граф композиции отсутствует; остановить оценку.
- `A41_DERIVATION_HASH_MISMATCH` — hash не совпадает; отклонить пакет.
- `A41_UNKNOWN_RULE_VERSION` — правило композиции не разрешено; вернуть владельцу AL-201-A45.
- `A41_CYCLIC_DERIVATION` — цикл в derivation graph; отклонить композиционную состоятельность.
- `A41_UNTYPED_INTERMEDIATE_NODE` — промежуточный узел не имеет проверяемого типа.
- `A41_INCOMPLETE_PREMISE_LINEAGE` — происхождение посылки неполно; независимость остаётся UNKNOWN.
- `A41_SHARED_SOURCE_MISCOUNTED` — общая исходная посылка учтена как независимое подтверждение.
- `A41_HOLDOUT_CONTAMINATION` — holdout участвовал в подборе формулы или mapping; тест недействителен.
- `A41_DOMAIN_MAPPING_UNSUPPORTED` — междоменное отображение не имеет контракта или подтверждения.
- `A41_DIMENSIONAL_OR_ROLE_MISMATCH` — несогласованы размерность или семантическая роль.
- `A41_MECHANISM_OVERCLAIM` — структурное соответствие выдано за причинную эквивалентность.
- `A41_VALIDITY_SCOPE_EXPANSION` — итоговая область шире поддерживаемых premises.
- `A41_CIRCULAR_EVIDENCE` — прогноз или вывод повторно использован как независимое наблюдение.
- `A41_REVIEW_REQUIRED` — техническая оценка завершена, но human review не пройден.

Для каждой ошибки сохраняются input refs, этап, обнаружившее правило, severity, зависимые результаты и восстановительное действие. Автоматическое исправление исходного научного содержания запрещено.

## 7. Сценарии приёмки

1. Два composite candidates имеют разные ID, но общий premise и dataset: они попадают в одну зависимую evidence component.
2. Два кандидата используют один premise, но разные независимые измерения: premise dependency и measurement independence отображаются раздельно.
3. Один датасет опубликован в трёх статьях: публикации не превращаются в три независимые dataset groups.
4. Независимые авторы используют одну калибровочную таблицу: общий calibration ancestor фиксируется.
5. Разные приборы измеряют один объект, но используют общий preprocessing: зависимость preprocessing не теряется.
6. Две независимые реализации кода используют одни исходные данные: независимость implementation не объявляется независимостью empirical evidence.
7. Композиционная цепочка имеет корректные локальные типы, но одна premise имеет статус DISPUTED: итог не получает безусловный статус.
8. В derivation graph отсутствует версия одного правила: пакет отклоняется как incomplete.
9. В derivation graph найден цикл: composition validity получает failure.
10. В промежуточном узле потеряна размерность: цепочка не проходит dimensional validation.
11. Две формулы имеют одинаковую строковую запись, но разные semantic roles: mapping отклоняется.
12. Формулы различаются записью, но становятся эквивалентными после обоснованного преобразования единиц: структурное соответствие допускается с сохранением преобразования.
13. Два домена имеют одинаковую математическую форму, но разные механизмы: structural match сохраняется, mechanism status остаётся UNKNOWN/NOT_ESTABLISHED.
14. Общий механизм заявлен без интервенционного/механистического теста: формулировка понижается.
15. Holdout использовался при выборе параметров mapping: результат помечается contaminated.
16. После фиксации протокола holdout используется один раз: test lineage сохраняется.
17. Один результат симуляции повторно внесён как экспериментальное наблюдение: circular evidence обнаруживается.
18. Разные статьи пересказывают один первичный эксперимент: source identity объединяется.
19. Появляется новая независимая третья область: создаётся новая версия assessment, старый assessment не переписывается.
20. В третьем домене совпадает только часть композиционной цепочки: сохраняется частичное соответствие и unmatched components.
21. Контрпример действует только вне исходной области: validity boundary уточняется, а не объявляется глобальное опровержение.
22. Контрпример находится внутри заявленной области: candidate получает scoped refutation.
23. Независимость происхождения неизвестна: статус остаётся UNKNOWN, не PASS.
24. Derivation DAG содержит десять ветвей из одной посылки: количество ветвей не увеличивает evidence count.
25. Две ветви имеют отдельные данные, но общую теоретическую аксиому: разделяются эмпирическая и теоретическая зависимость.
26. После обновления mapping прежняя оценка становится STALE.
27. После обновления одной premise пересчитываются только зависимые lineage descendants.
28. Human reviewer отклоняет расширение generality: ограниченный результат сохраняется.
29. CPU budget исчерпан до полного обхода lineage graph: отчёт указывает incomplete coverage.
30. Повторное выполнение на тех же immutable inputs даёт тот же assessment hash и тот же trace.

## 8. Метрики и условия оценки

Метрики не агрегируются в единый универсальный рейтинг:

- **Lineage completeness:** доля зависимостей, для которых найдены точные версии и происхождение.
- **Shared-ancestor detection recall:** доля известных общих предков, корректно выявленных системой.
- **False independence rate:** доля зависимых evidence pairs, ошибочно классифицированных как независимые.
- **False dependence rate:** доля независимых маршрутов, ошибочно объединённых в зависимую группу.
- **Holdout contamination rate:** доля оценок, в которых holdout влиял на выбор кандидата.
- **Composition validation precision:** доля локально корректных/некорректных цепочек, правильно классифицированных относительно oracle fixtures.
- **Mapping validity:** точность типизированных междоменных соответствий.
- **Counterexample localization:** способность указать узел/условие, где нарушается композиция или перенос.
- **Reproducibility:** совпадение результатов при одинаковых immutable inputs и версиях правил.
- **Scope calibration:** соответствие ширины итогового утверждения фактически проверенной области.

Минимальные acceptance thresholds должны быть preregistered для каждого benchmark family. Нельзя подбирать пороги после просмотра test set. При отсутствии ground truth система обязана сообщать, что метрика не оценена.

## 9. CPU-first реализация

A41 не требует GPU. Минимальный детерминированный runtime может состоять из:

1. immutable reference resolver;
2. typed DAG loader and cycle detector;
3. provenance graph builder;
4. common-ancestor index;
5. evidence dependency classifier;
6. semantic/dimensional contract validator;
7. holdout protocol registry;
8. lineage-aware prediction matrix builder;
9. reproducibility manifest writer;
10. human-review queue.

Порядок внедрения:

- **M0:** читать неизменяемый пакет AL-201-A45 и проверять hash;
- **M1:** загружать DAG и проверять типы/циклы;
- **M2:** строить provenance graph из source refs;
- **M3:** выделять общих предков и unknown links;
- **M4:** группировать evidence items по dependency components;
- **M5:** связывать mappings и domain models;
- **M6:** строить locked prediction matrix;
- **M7:** проверять holdout leakage и circular support;
- **M8:** формировать scoped assessment и handoff в AL-201-A44/AL-200;
- **M9:** добавить deterministic replay и immutable review record.

При дефиците памяти хранить граф в SQL/реляционных таблицах с индексами по `node_id`, `source_identity`, `version`, `edge_type`; транзитивные обходы выполнять ограниченными итеративными очередями. Не загружать весь граф в RAM без оценки размера. Для больших графов разрешены chunked traversal и persistent frontier; неполный обход должен быть явно обозначен.

## 10. Ограничения и открытые вопросы

- Как количественно оценивать частичную независимость разных измерительных маршрутов, если часть предпосылок общая?
- Когда общий теоретический фундамент является полезным prior, а когда создаёт скрытую зависимость доказательств?
- Как учитывать неопределённость в самой provenance graph?
- Как сравнивать две цепочки вывода, если промежуточные понятия различаются, но конечные предсказания совпадают?
- Как обнаруживать скрытый reuse данных, если публикации не раскрывают полный provenance?
- Как выбирать число независимых доменов, достаточное для конкретного класса утверждений?
- Как отделять независимую репликацию от повторного воспроизведения одной вычислительной модели на другой платформе?

Эти вопросы остаются открытыми. A41 не должен маскировать их произвольными численными коэффициентами.

## 11. Итоговый контракт

AL-195-A41 принимает compositionally generated candidate, сохраняет derivation lineage, строит отдельный граф происхождения свидетельств, обнаруживает общие зависимости, проверяет междоменные mappings, формирует locked prediction matrix, выявляет circular support, оценивает независимость тестов и передаёт границы применимости владельцу AL-201-A44. Он не создаёт составные законы, не подтверждает физические механизмы по формуле, не превращает повторные derivation paths в независимые доказательства и не меняет постоянную память автоматически.

**Статус результата:** L1 — архитектурная спецификация готова к review; частичный runtime-срез L2 реализован и описан в отчёте. Полная реализация, benchmark и эксперименты не выполнены; никакие эмпирические результаты A41 не заявляются.


## 12. Runtime projection boundary and AL-030 interoperability

AL-030 remains the canonical owner of the full provenance/evidence lifecycle: SourceRecord, EvidenceRecord, Claim, ClaimVersion, ProvenanceBundle, ProvenanceGap, signatures, authorization, trust profiles, access/retention policies, review and retraction. AL-195-A41 must not create a competing Evidence Registry or redefine these entities.

The AL-195-A41 runtime graph is a **purpose-limited projection** of the canonical provenance graph. Its responsibility is to calculate recorded derivation/dependency ancestry and identify common dependencies among candidate evidence paths. It is not the authoritative store for all evidence metadata and does not replace AL-030 validation.

### 12.1. Node vocabulary projection

The PHP LineageNodeKind accepts AL-030-style node names including SourceRecord, EvidenceRecord, Claim, ClaimVersion, Observation, Measurement, Artifact, Transformation, Interpretation, Inference, Attestation, SignatureEnvelope, VerificationRun, VerificationMethod, CitationRecord, ProvenanceGap, ModelExecutionRecord, ToolExecutionRecord, SensorCalibrationRecord, AuditEvent, HumanArbitration, IndependenceGroup and DependencyCluster.

The mapping is syntactic normalization only. It does not authenticate, validate or elevate a record's status.

### 12.2. Relation semantics: provenance dependency versus evidence association

AL-030 defines both lineage/provenance relations and evidentiary associations. These must not be collapsed into one ancestry relation.

**Provenance/dependency relations** include derived_from, extracted_from, observed_by, measured_by, transformed_by, copied_from, calibrated_by, composed_with, constrained_by, evaluated_on, uses_model, uses_theory, and explicit input/output transformation edges. They participate in causal/dependency ancestry and in the ancestry fingerprint.

**Evidence associations** include supports, contradicts, qualifies, verified_by, cites, supersedes, reported_in and used_in_decision. They remain preserved in the full graph snapshot but do not become derivation ancestors by default. A symmetric shares_data_with relation is a separate dependency association: it directly groups related datasets/evidence for dependence analysis, but it is not directed ancestry and does not participate in DAG cycle detection.

This distinction has three consequences:

1. Cyclic citations or mutual support references do not constitute a cycle in the provenance-dependency DAG.
2. A supports edge does not imply that the claim was derived from the evidence item, nor does it by itself establish evidence independence.
3. A dependency fingerprint covers the causal/dependency projection; the full graph hash covers all recorded edges, including associations.

Unknown relation types are never silently coerced. The direct LineageGraph constructor rejects unregistered relation types; the AL-030 projection adapter preserves an unrecognized external relation as UNRESOLVED_RELATION, marks the affected endpoints incomplete and returns PROJECTED_PARTIAL. Unknown or absent dependency edges are not converted into independence.


### 12.3. Runtime maturity

The current PHP implementation is a partial L2 runtime slice. It includes typed node/relation vocabulary projection, causal-dependency edge classification, common-ancestor analysis, cycle checks on dependency edges, canonical graph snapshots and topology-sensitive ancestry fingerprints. It does not yet implement parsing of the canonical AL-030 ProvenanceBundle, identity/signature validation, trust evaluation, access control, retention, SQL persistence, or full AL-195-A41 assessment.

The 47 deterministic regression fixtures are software tests only. They are not the EXP-75 benchmark and are not empirical evidence for cross-domain independence.


### 12.4. Normalized projection envelope v1

The PHP adapter consumes a normalized projection DTO, not an unparsed raw AL-030 ProvenanceEnvelope. Its required fields are:

- projection_schema_version = 1;
- envelope_id and producer_node_id;
- nodes[] with id, kind, optional version and explicit lineage_complete;
- edges[] with from, to and relation.

The normalized direction convention is upstream/dependency → downstream/derived result for provenance edges. The AL-030 owning subsystem is responsible for normalizing source-native edge direction before this adapter is called.

Unknown node kinds are preserved as opaque_external nodes and force partial projection. Unknown relations are retained as UNRESOLVED_RELATION edges, mark both endpoints incomplete and create explicit gaps. Missing endpoints become opaque incomplete placeholders. Unsupported schema versions, malformed records, duplicate IDs and cycles in provenance/dependency edges are rejected.

The adapter returns PROJECTED_COMPLETE or PROJECTED_PARTIAL, but acceptanceStatus is always NOT_ASSESSED. This output is a graph projection only; it is not a trusted ProvenanceBundle, does not verify signatures or producer authorization, does not evaluate trust/access/retention policy, and cannot publish or promote knowledge.

### 12.5. AL-030 envelope projection DTO v2

The v2 DTO is a strict, versioned interoperability contract between the AL-030 canonical envelope parser and the AL-195-A41 graph projection. It is not the serialized AL-030 ProvenanceEnvelope schema and must not be used to bypass AL-030 parsing, identity, authorization, integrity, signature, trust, access or retention validation.

Required top-level fields:

- `projection_schema_version` = 2, `envelope_id`, `schema_version`, `producer_node_id`, `producer_incarnation` and `producer_role`;
- `claim_refs[]`, `evidence_refs[]`, `source_refs[]`, `transformation_refs[]` and `lineage_edges[]`;
- `input_digests[]`, `output_digests[]`, `causal_context`, `created_at`, `valid_time`;
- `signature_ref`, `authorization_scope`, `privacy_labels[]`, `retention_class`, `trust_snapshot_ref` and `completeness_manifest`.

Reference records have a stable external `id`, optional immutable `version` and mandatory boolean `lineage_complete`. A `claim_refs` record additionally declares `kind` as `Claim` or `ClaimVersion`. Evidence, source and transformation reference groups have fixed kinds `EvidenceRecord`, `SourceRecord` and `Transformation` respectively. Internal graph IDs are namespaced by typed kind and include the encoded external ID and version; two versions of one source therefore remain distinct nodes.

Each lineage edge has `from` and `to` typed reference objects plus the original AL-030 relation name. Direction is preserved exactly as provided by the AL-030 canonical parser/normalizer; this DTO layer does not infer or reverse edge direction. Endpoints absent from the reference groups are retained as opaque incomplete nodes and produce explicit gaps.

The completeness manifest has exactly `lineage_complete: bool` and `gaps: list`. Each gap contains a non-empty `code` and optional `details`. A manifest that says complete while also containing gaps is rejected. An incomplete manifest without an explicit gap is retained as an undeclared-completeness gap. Unknown top-level or record fields are rejected, requiring a new DTO version instead of silent field loss.

The normalizer preserves digest records, causal context, timestamps, signature reference, authorization scope, privacy labels, retention class, trust snapshot reference and completeness manifest as opaque metadata. It does not interpret them as verified facts. The projection's `acceptanceStatus` remains `NOT_ASSESSED`; no trust decision or knowledge promotion is possible.

### 12.4. Normalized projection envelope v1

The PHP adapter consumes a normalized projection DTO, not an unparsed raw AL-030 ProvenanceEnvelope. Its required fields are:

- projection_schema_version = 1;
- envelope_id and producer_node_id;
- nodes[] with id, kind, optional version and explicit lineage_complete;
- edges[] with from, to and relation.

The normalized direction convention is upstream/dependency → downstream/derived result for provenance edges. The AL-030 owning subsystem is responsible for normalizing source-native edge direction before this adapter is called.

Unknown node kinds are preserved as opaque_external nodes and force partial projection. Unknown relations are retained as UNRESOLVED_RELATION edges, mark both endpoints incomplete and create explicit gaps. Missing endpoints become opaque incomplete placeholders. Unsupported schema versions, malformed records, duplicate IDs and cycles in provenance/dependency edges are rejected.

The adapter returns PROJECTED_COMPLETE or PROJECTED_PARTIAL, but acceptanceStatus is always NOT_ASSESSED. This output is a graph projection only; it is not a trusted ProvenanceBundle, does not verify signatures or producer authorization, does not evaluate trust/access/retention policy, and cannot publish or promote knowledge.
