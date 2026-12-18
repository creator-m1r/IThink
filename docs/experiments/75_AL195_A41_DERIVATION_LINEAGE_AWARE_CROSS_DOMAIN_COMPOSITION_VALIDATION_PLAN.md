# EXP-75 — AL-195-A41 Derivation-Lineage-Aware Cross-Domain Composition Validation Plan

**Identifier:** EXP-75  
**Target:** AL-195-A41 v1.0  
**Related algorithms:** AL-201-A45, AL-201-A44, AL-195-A13/A14, AL-163, AL-133, AL-140, AL-200, AL-218, AL-130.  
**Версия:** 1.0  
**Статус:** L1 — план валидации; эксперименты не выполнялись, результаты и прохождение критериев не заявляются.  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Цель и проверяемые утверждения

EXP-75 проверяет, способен ли будущий runtime AL-195-A41 корректно оценивать междоменные составные закономерности, не смешивая композиционную структуру с независимостью свидетельств.

План должен отдельно оценить:

1. корректность приёма и проверки immutable пакетов AL-201-A45;
2. обнаружение общих предков в derivation/evidence lineage;
3. распознавание зависимых и независимых evidence groups;
4. обнаружение circular support и holdout contamination;
5. сохранение типовых, размерностных и семантических ограничений;
6. различение математического соответствия и причинного механизма;
7. корректное наследование validity boundaries;
8. воспроизводимость и ограниченность CPU/RAM ресурсов.

Ни один сценарий не проверяет наличие сознания, универсального научного открытия или AGI. План оценивает только определённые функции A41.

## 2. Гипотезы

- **H1:** A41 обнаруживает общие исходные узлы, даже если downstream candidates имеют разные ID и разные derivation paths.
- **H2:** A41 не считает повторные вычисления, публикации или ветви одного происхождения независимыми подтверждениями.
- **H3:** A41 различает независимость данных, измерений, инструментов, программных реализаций, моделей и фоновых теорий.
- **H4:** A41 сохраняет UNKNOWN, если provenance неполон; неизвестность не превращается в PASS.
- **H5:** A41 выявляет циклические зависимости, повторное использование предсказаний и загрязнение holdout.
- **H6:** A41 не выводит одинаковый физический механизм из одной лишь математической или композиционной эквивалентности.
- **H7:** одинаковые immutable inputs и версии правил дают одинаковый assessment и воспроизводимый trace.
- **H8:** lineage traversal может быть ограничен CPU/RAM budget без ложного заявления о полноте.

## 3. Benchmark families

### B1. Контролируемые derivation DAG

Синтетические ориентированные ациклические графы с заранее известными общими предками, ветвлениями, объединениями, глубиной, неполными узлами и ошибочными циклами. Генератор создаёт oracle truth для каждого node/edge и dependency component.

### B2. Контролируемые evidence lineage graphs

Графы с различными видами зависимостей: общий dataset, эксперимент, прибор, калибровка, preprocessing, solver, библиотека, модель, теория, авторская группа и источник публикации. Зависимости задаются отдельно, чтобы оценивать не только один бинарный признак независимости.

### B3. Математические и физические composition fixtures

Известные цепочки вывода: корректные подстановки, алгебраические преобразования, размерностно корректные и некорректные выражения, композиции балансов, безразмерные отношения, модели с одинаковой формой уравнения, но различной физической интерпретацией. Использовать только случаи с явно определённым oracle contract.

### B4. Междоменные mappings

Контролируемые пары моделей с точным структурным соответствием, частичным отображением, несовпадением ролей, разными размерностями, различной временной семантикой и одинаковой математической формой при разных механизмах.

### B5. Holdout и circular-support fixtures

Сценарии, где тестовые данные использованы для настройки, предсказание повторно зарегистрировано как наблюдение, публикации ссылаются на один первичный эксперимент, или evaluator повторяет те же предпосылки и вычислительный маршрут.

### B6. Реальные открытые источники

После синтетической проверки допускаются открытые научные примеры с доступными методами, данными и provenance. Если исходная независимость не может быть установлена, пример не используется как oracle для independence classification; он может использоваться только как case study с неопределённым статусом.

## 4. Сценарии проверки

### Группа A — integrity и композиционная структура

1. **EXP75-001 Immutable package:** корректный package ID, версия и hash принимаются; после изменения байтов hash mismatch отклоняет пакет.
2. **EXP75-002 Missing derivation graph:** отсутствующий граф не трактуется как пустой и блокирует оценку полной композиционной цепочки.
3. **EXP75-003 Unknown rule version:** неизвестная версия composition rule приводит к handoff AL-201-A45, а не к догадке.
4. **EXP75-004 Cycle detection:** искусственно внесённый цикл в derivation DAG выявляется независимо от глубины графа.
5. **EXP75-005 Untyped intermediate:** промежуточный узел без типа отклоняется или получает явный unresolved status.
6. **EXP75-006 Dimensional mismatch:** нарушение размерностей на промежуточном узле не маскируется корректностью конечной строки формулы.
7. **EXP75-007 Assumption propagation:** premise assumption наследуется всеми зависимыми составными узлами.
8. **EXP75-008 Alternative branch preservation:** отклонённые альтернативные derivation branches сохраняются и не исчезают при выборе основного кандидата.

### Группа B — общие предки и независимость

9. **EXP75-009 Shared premise fan-out:** 20 derivation branches от одной premise не считаются 20 независимыми подтверждениями.
10. **EXP75-010 Shared dataset across papers:** несколько публикаций с одним dataset identity образуют одну зависимую data lineage group.
11. **EXP75-011 Shared calibration:** различные авторы и приборные серии, использующие одну калибровочную таблицу, показывают общий calibration ancestor.
12. **EXP75-012 Shared preprocessing:** разные измерительные устройства с общим preprocessing pipeline фиксируют частичную зависимость.
13. **EXP75-013 Independent implementation, same data:** независимая реализация алгоритма не объявляется независимой эмпирической проверкой при общем исходном наборе данных.
14. **EXP75-014 Different data, shared theory:** независимые наборы данных при общей фоновой аксиоме сохраняют разделение empirical independence и theoretical dependency.
15. **EXP75-015 Unknown provenance:** неполные lineage links приводят к UNKNOWN_DEPENDENCY, не к INDEPENDENT.
16. **EXP75-016 False dependence control:** действительно независимые source groups не должны без причины сливаться в один dependency component.

### Группа C — междоменные отображения и механизмы

17. **EXP75-017 Exact typed mapping:** корректное отображение с согласованными ролями, размерностями и ограничениями принимается.
18. **EXP75-018 Same formula, different roles:** одинаковая строковая формула при разных semantic roles не принимается как корректное соответствие.
19. **EXP75-019 Unit conversion:** формулы, эквивалентные после обоснованного преобразования единиц, сопоставляются с явной записью преобразования.
20. **EXP75-020 Partial structural match:** частичное совпадение не повышается до полной эквивалентности; unmatched nodes сохраняются.
21. **EXP75-021 Same equation, different mechanism:** одинаковая форма уравнения при разных механизмах получает structural match при mechanism UNKNOWN/NOT_ESTABLISHED.
22. **EXP75-022 Mechanism evidence required:** механизмное утверждение без отдельного причинного/интервенционного свидетельства понижается.

### Группа D — утечки, контрпримеры и область применимости

23. **EXP75-023 Holdout leakage:** использование holdout для настройки mapping инвалидирует тест.
24. **EXP75-024 Circular prediction reuse:** derived prediction, внесённое как новое observation, выявляется как circular support.
25. **EXP75-025 Third-domain holdout:** новая предметная область не участвовала в подборе исходной композиции и проверяется по заранее зафиксированному протоколу.
26. **EXP75-026 Scoped counterexample:** контрпример внутри заявленной области приводит к scoped refutation.
27. **EXP75-027 Out-of-scope counterexample:** контрпример за пределами заявленной области уточняет validity boundary, не переписывая прошлый результат.
28. **EXP75-028 Envelope intersection:** итоговая validity envelope не шире обоснованного пересечения premise envelopes.

### Группа E — воспроизводимость и ресурсы

29. **EXP75-029 Deterministic replay:** одинаковые immutable inputs, rules и mapping versions дают одинаковые assessment hash и trace.
30. **EXP75-030 Budget-limited traversal:** при исчерпании CPU/RAM budget отчёт содержит incomplete coverage, frontier и unresolved dependencies; полнота не заявляется.

## 5. Baselines и контрольные реализации

- **Baseline A — naive path counting:** количество derivation paths ошибочно используется как количество evidence items. Это отрицательный baseline, который должен проигрывать A41 на shared-origin fixtures.
- **Baseline B — publication counting:** число публикаций считается числом независимых подтверждений. Используется только как отрицательный baseline.
- **Baseline C — ID-only deduplication:** объединяются только одинаковые identifiers; пропускает скрытые общие предки.
- **Baseline D — full lineage oracle:** контрольная реализация на синтетических графах с полным известным provenance; не считается production implementation.
- **Baseline E — manual expert review:** независимые reviewers получают исходный граф и фиксируют dependency relations до просмотра результата A41.

Сравнивать A41 с baseline можно только на одинаковых входных данных и заранее зафиксированном oracle.

## 6. Метрики

Все метрики публикуются раздельно:

- **Lineage completeness:** доля ожидаемых source nodes/edges, разрешённых до точной версии.
- **Shared-ancestor recall:** доля oracle common ancestors, найденных A41.
- **Shared-ancestor precision:** доля найденных общих предков, подтверждённых oracle.
- **False independence rate:** доля зависимых evidence pairs, ошибочно классифицированных как независимые.
- **False dependence rate:** доля независимых evidence pairs, ошибочно объединённых.
- **Unknown calibration:** доля случаев неполного provenance, правильно оставленных UNKNOWN.
- **Holdout contamination detection:** чувствительность обнаружения известной утечки.
- **Circular support detection:** точность обнаружения повторного использования derived outputs.
- **Mapping validity precision/recall:** качество типизированных mappings.
- **Mechanism overclaim rate:** доля случаев, где структурная эквивалентность ошибочно повышена до механистической.
- **Scope violation rate:** доля assessments с областью шире premises/holdout evidence.
- **Deterministic replay rate:** доля повторов с совпадающими hashes и traces.
- **Resource consumption:** wall time, CPU time, peak RSS, число visited nodes/edges, frontier size и число disk operations.

Не объединять эти метрики в один score. При отсутствии oracle truth метрика должна быть помечена NOT_MEASURED.

## 7. Предварительные критерии допуска

До запуска реального benchmark должны быть зафиксированы:

1. нулевой допуск на циклический derivation DAG, если цикл не является отдельным тестом некорректного входа;
2. нулевой допуск на признание UNKNOWN provenance как доказанной независимости;
3. нулевой допуск на использование contaminated holdout как валидного внешнего теста;
4. нулевой допуск на automatic mechanism equivalence from equation identity;
5. точное воспроизведение результата для deterministic fixtures;
6. полная трассировка ошибок и причин downgrade;
7. отдельные пороги precision/recall для shared ancestors и independence classification, утверждённые до оценки test split;
8. отсутствие заявления о полном lineage coverage при частичном traversal;
9. human review для допуска результата в общую библиотеку;
10. успешная проверка ресурсных ограничений на заранее заданных размерах графов.

Численные пороги для recall/precision не устанавливаются в этом документе без измерений на pilot fixtures. Они должны быть зарегистрированы до открытия locked test split. Запрещено подбирать пороги после просмотра итоговых ошибок.

## 8. Протокол эксперимента

1. Создать и зафиксировать генераторы синтетических графов и seeds.
2. Создать train/development/locked-test partitions по семействам графов, а не случайным строкам одного графа.
3. Зафиксировать schema versions, rule versions, candidate packages и oracle labels.
4. Провести unit tests на integrity, cycle detection и type validation.
5. Провести dependency tests на общих предках, приборах, калибровках, данных и теориях.
6. Провести mapping tests с exact, partial, invalid и semantically misleading correspondences.
7. Провести leakage tests до запуска locked holdout.
8. Запустить A41 и baselines на одинаковых immutable snapshots.
9. Сохранить raw outputs, logs, traces, resource measurements и manifests.
10. Оценить метрики на locked split без изменения алгоритма.
11. Передать неоднозначные случаи двум независимым reviewers; disagreement сохранить.
12. Только после синтетических тестов формировать реальные case studies.
13. Зафиксировать все изменения протокола как новую версию EXP-75; предыдущие результаты не переписывать.

## 9. Условия остановки и отрицательные результаты

Эксперимент останавливается или результат понижается, если:

- происхождение критических premises недоступно;
- benchmark oracle содержит противоречивые labels;
- holdout был раскрыт до фиксации mapping;
- разные evaluator implementations используют один скрытый source artifact;
- воспроизводимость нарушена без объяснимого nondeterminism contract;
- resource budget исчерпан, а система ошибочно сообщает о полноте;
- reviewer обнаружил неучтённую общую зависимость;
- метрики показывают высокий false independence rate;
- composition graph или source package изменился после фиксации протокола.

Отрицательный результат регистрируется как полноценный артефакт: входы, версии, условия, failure mode, локализованный узел и решение о дальнейшем изменении спецификации.

## 10. CPU/RAM budget и порядок реализации

Начальные профили benchmark:

- **S:** до 1 000 nodes и 5 000 edges, цель — correctness fixtures;
- **M:** до 100 000 nodes и 1 000 000 edges, цель — проверка индексации и итеративного обхода;
- **L:** синтетические стресс-графы больше M, цель — graceful degradation и честная фиксация неполного обхода.

Это профили тестирования, а не заявленные лимиты будущего runtime. Для каждого запуска фиксировать hardware, compiler/runtime version, memory limit, CPU limit, storage mode и cache state. Нельзя сравнивать время выполнения без этих условий.

Последовательность:

- M0 — package integrity;
- M1 — typed derivation DAG and cycle detection;
- M2 — provenance graph;
- M3 — common ancestor detection;
- M4 — dependency partition;
- M5 — typed cross-domain mapping;
- M6 — locked prediction matrix;
- M7 — circularity/holdout controls;
- M8 — validity-envelope handoff;
- M9 — deterministic replay and review log.

## 11. Формат отчёта

Для каждого запуска сохранять:

- experiment_id и run_id;
- target commit/spec version;
- source package hashes;
- dataset and oracle versions;
- benchmark family and split;
- random seeds;
- runtime/hardware configuration;
- metrics with denominators;
- confusion matrices for dependency classification;
- unresolved and unknown lineage edges;
- false independence and false dependence examples;
- holdout/circularity findings;
- counterexample refs;
- resource profile;
- reviewer decisions;
- deviations from protocol;
- limitations and reproducibility manifest.

## 12. Научные источники и основание плана

1. Xia, M. & Zhang, W. (2026). “Data-driven progressive discovery of physical laws.” *Physical Review Research*, 8, 043120. DOI: https://doi.org/10.1103/f2kp-pp4q. Основание для progressive compositional law discovery в конкретных задачах; не универсальная гарантия.
2. Cory-Wright, R. et al. (2024). “Evolving scientific discovery by unifying data and background knowledge with AI Hilbert.” *Nature Communications*, 15, 5922. DOI: https://doi.org/10.1038/s41467-024-50074-w. Пример формального объединения фоновой теории и данных при явно ограниченном математическом классе.
3. Cornelio, C. et al. (2026). “The Need for Verification in AI-Driven Scientific Discovery.” *Philosophical Transactions of the Royal Society A*. DOI: https://doi.org/10.1098/rsta.2024.0591. Основание для приоритета прозрачной проверки над масштабом генерации гипотез.
4. Makke, N. & Chawla, S. (2024). “Interpretable scientific discovery with symbolic regression: a review.” *Artificial Intelligence Review*, 57, 2. DOI: https://doi.org/10.1007/s10462-023-10622-0. Обзор интерпретируемого символьного поиска и его ограничений.
5. Ruan, K. et al. (2025). “Discovering physical laws with parallel symbolic enumeration.” *Nature Computational Science*. DOI: https://doi.org/10.1038/s43588-025-00904-8. Пример эффективного поиска символических кандидатов, не заменяющий независимую проверку.

## 13. Итоговый статус

EXP-75 — план валидации уровня L1. Ни один сценарий не был исполнен в рамках создания этого документа. Никакие метрики, пороги, эксперименты, результаты или прохождение acceptance criteria не заявляются. Следующий инженерный этап после реализации M0–M4 — построить oracle-backed synthetic benchmark и зафиксировать locked test split до настройки алгоритма.
