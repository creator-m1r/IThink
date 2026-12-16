# AL-195-A41 — Implementation Progress and Runtime Regression Test Report

**Identifier:** IMPL-AL-195-A41  
**Target specification:** AL-195-A41 v1.0  
**Related validation plan:** EXP-75 v1.0  
**Версия:** 1.0  
**Статус:** L2 — частичная runtime-реализация lineage ядра; междоменная проверка в полном объёме не реализована.  
**Правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение отчёта

Этот документ фиксирует границу между архитектурной спецификацией AL-195-A41, реально добавленным кодом и выполненными автоматическими проверками.

Реализован только первый исполнимый вертикальный срез: построение ориентированного графа происхождения, обход всех родителей составного артефакта, выявление общих предков, разделение известных зависимостей и сохранение неизвестной зависимости как неизвестной.

Это **не** означает завершение AL-195-A41 и не является исполнением полного EXP-75.

## 2. Изменённые файлы

### 2.1. `AGI_php/src/LineageGraph.php`

Новый детерминированный компонент:

- принимает узлы из явного `LineageNodeKind` и направленные рёбра из `LineageEdgeType` (upstream → downstream);
- поддерживает проекцию базовых node/relation names из AL-030 (`SourceRecord`, `EvidenceRecord`, `Claim`, `derived_from`, `supports`, `cites` и др.);
- проверяет наличие ID и типа каждого узла;
- отклоняет повторные ID узлов, повторные рёбра, self-loop и неизвестные endpoints;
- выполняет топологическую проверку и отклоняет циклы только в provenance/dependency-рёбрах;
- хранит ассоциативные evidence-рёбра (`supports`, `contradicts`, `qualifies`, `verified_by`, `cites`, `supersedes`, `used_in_decision`) отдельно от причинной ancestry-проекции; циклические ссылки и взаимные цитирования не объявляются циклами происхождения;
- вычисляет полное множество предков цели, а не только одну ветвь;
- возвращает корневые узлы и статус полноты lineage;
- находит общих предков двух целей;
- различает `SHARED_DEPENDENCY_FOUND`, `UNKNOWN_LINEAGE` и `NO_SHARED_RECORDED_ANCESTOR_NOT_PROOF_OF_INDEPENDENCE`;
- строит dependency components по установленным общим предкам;
- отдельно сохраняет пары с неизвестной lineage;
- формирует детерминированный SHA-256 fingerprint с учётом полного набора узлов и рёбер ancestral subgraph, включая topology; одинаковый набор предков при разных derivation paths даёт разные fingerprints;
- канонизирует вложенные metadata maps, сохраняя порядок списков, и делает graph hash независимым от порядка добавления узлов/рёбер;
- при сравнении target с самим собой возвращает отдельный `IDENTICAL_TARGET`, а не ложный статус отсутствия общей зависимости;
- сериализует полный граф в канонический порядок узлов и рёбер и возвращает schema version + SHA-256 graph hash.

Критическое ограничение: отсутствие общего предка в зарегистрированном графе не считается доказательством независимости. Компонент сообщает только об отсутствии общей зарегистрированной зависимости в пределах предоставленного графа.

### 2.2. `AGI_php/src/Al030ProvenanceProjection.php`

Добавлен нормализованный адаптер AL-030 → AL-195-A41:

- принимает projection envelope версии 1 с envelope ID, producer ID, typed nodes и relation edges;
- преобразует AL-030 CamelCase node types и relation names в внутренние типы;
- неизвестные типы узлов сохраняет как `opaque_external` с неполной lineage;
- неизвестные отношения сохраняет как `UNRESOLVED_RELATION`, помечает оба endpoint как неполные и формирует provenance gap;
- отсутствующие endpoints не отбрасываются: создаются opaque incomplete placeholders;
- циклическая provenance projection и неподдерживаемая версия схемы отклоняются;
- результат имеет только `PROJECTED_COMPLETE` или `PROJECTED_PARTIAL`, а `acceptanceStatus` всегда `NOT_ASSESSED`;
- явно сообщает, что подписи, полномочия, доверие, access/retention policy и admission в постоянную память не проверяются.

Это адаптер нормализованного представления, а не реализация полного AL-030 ProvenanceBundle parser/validator.

### 2.3. `AGI_php/src/Provenance.php`

Расширен существующий AL-75 `ProvenanceLedger`:

- `lineage()` теперь обходит **все** входы каждой трансформации, а не только `inputs[0]`;
- результат включает полный список `rootSources[]`; прежнее поле `rootSource` сохранено как compatibility field;
- цепочка содержит каждую уникальную трансформацию, участвующую в происхождении результата;
- повторный `transformId` отклоняется с ошибкой `G75-E11`, поскольку текущий индекс producer mapping использует transform ID как устойчивый ключ;
- `toLineageGraph()` экспортирует артефакты и трансформации в AL-195-A41 `LineageGraph`;
- в `Artifact` добавлено необязательное `sourceIdentity`: явный устойчивый идентификатор первичного источника;
- source identity включается в checksum и сериализованный `toArray()`;
- при отсутствии source identity сохраняется прежний checksum-формат AL-75 для совместимости;
- пустой или состоящий из пробелов source identity отклоняется с `G75-E12`;
- свободное текстовое описание источника не считается устойчивым identity; для этого используется отдельное явное поле;
- одинаковая явная source identity связывает разные записи артефактов через общий узел `source_identity`;
- обычное текстовое поле `source` не трактуется как гарантированно уникальный dataset ID и не используется для автоматического объединения источников;
- отсутствующий source identity или пустая provenance link не повышаются до подтверждённой полноты.

### 2.4. `AGI_php/tests/run.php`

Добавлены 35 регрессионных проверок:

1. неполные provenance links дают `LINEAGE_INCOMPLETE`;
2. multi-parent composition сохраняет все корневые источники;
3. lineage включает все производящие трансформации;
4. общий artifact ancestor обнаруживается между двумя ветвями;
5. одинаковая source identity обнаруживается между разными artifact IDs;
6. отсутствие общего предка не выдаётся за независимость;
7. известные dependency components группируются;
8. fingerprint детерминирован;
9. циклический lineage graph отклоняется;
10. неизвестный endpoint отклоняется;
11. повторный transformation identity отклоняется;
12. неизвестный тип узла lineage graph отклоняется;
13. неизвестный тип ребра lineage graph отклоняется;
14. явная source identity сохраняет полноту root lineage даже без свободного текстового поля source;
15. канонический snapshot графа сохраняет hash после round-trip;
16. graph snapshot содержит корректно сформированный SHA-256 hash;
17. legacy checksum без source identity сохраняет прежний формат;
18. явная source identity участвует в checksum;
19. пустая source identity отклоняется с `G75-E12`;
20. сравнение одного target с самим собой возвращает `IDENTICAL_TARGET`;
21. fingerprint различает графы с одинаковыми множествами предков, но разной топологией вывода;
22. канонический graph hash не зависит от порядка добавления узлов и рёбер;
23. CamelCase-типы AL-030 преобразуются в канонические node kinds;
24. relation names AL-030 отображаются в типизированные рёбра без смешения supports и provenance;
25. циклические цитаты сохраняются как ассоциации, не создавая provenance cycle;
26. supports-связи сохраняются, но не становятся derivation ancestors;
27. measured_by учитывается как provenance dependency для происхождения измерения;
28. shares_data_with типизируется как dependency association, но не как направленное ancestry-ребро;
29. общая связь данных группирует зависимые наборы данных без создания provenance-цикла;
30. complete normalized AL-030 envelope проецируется, но acceptance остаётся NOT_ASSESSED;
31. неизвестное отношение сохраняется как gap и распространяет incomplete lineage;
32. отсутствующий endpoint сохраняется как opaque incomplete node;
33. неподдерживаемая версия projection schema отклоняется;
34. неизвестный внешний node kind сохраняется как opaque incomplete node;
35. циклическая AL-030 provenance projection отклоняется.

## 3. Изменения CI

В `.github/workflows/validate.yml` добавлены:

- настройка PHP 8.3 через `shivammathur/setup-php@v2`;
- обязательный шаг `php AGI_php/tests/run.php`.

Таким образом, PHP regression suite теперь запускается в основном GitHub Actions workflow вместе с Python structural validation, C++ build и C++ integration fixture.

## 4. Зафиксированные изменения

- `LineageGraph.php`: commit `d3dedb4d3e45efd7d5bf40a90df62484f14a3d45`, с последующим исправлением алгоритма поиска корня в `83f1182885dadb5ec96ff5d709b1cb342440cdc4`.
- Multi-parent provenance traversal: `2f9f9f2c6bb35333ea3539a104f745b85921f633`.
- Regression tests: `e3437a93d257ebe6a6f73b4baee4d90e3f035826`, с исправлением import/fixture в последующих коммитах.
- PHP CI integration: `c199ab27cccc6fdc08cecd54fb328cf412da113d`.
- AL-131 constructor argument alignment fix, обнаруженный при первом запуске полного PHP suite: `a7b6c3cb1422c91a2d0718411e2c164eded69fe1`.
- Explicit source identity support: `81593066de6986d0d2e334c8835993b1e563d601`.
- Typed node/edge vocabularies: `0fae660488680400fb432de11e91f4db184daa33`.
- Canonical graph serialization and hash: `eacf091c0003aee7208ce7ddeac34eafa87bfff6`.
- Snapshot round-trip and hash fixtures: `fe24aecb73081d2a865a7e78cc791e084858de03`.
- Legacy checksum compatibility: `a5428a355a35f7de2ce7744a68f6d45f83f29984`.
- Source identity checksum fixtures: `a25bf36def718f9c915f82ca723fe1d507d884ae`.
- Blank source identity validation: `31bd2ae6c672f0f2a96d257a13540648a45b9eba` and namespace correction `3830171736e042989a54d186ec762ccc7698c5a9`.
- Blank identity regression fixture: `b89558562369f8d7952bf9b178888bb3169431b8`.
- Explicit source-identity completeness correction: `76570acf3a53a36eec4af3bc51c3c0d160658a56`.
- Typed-kind, typed-edge and identity-only-root regression fixtures: `0ce6c5ad6b9213c73ade7da29666936f6a8ec3a6`.
- Latest source-identity regression fixture: `d18b2be9ca0c64b86414f96bd59126a2028de1e0`.
- README update: `e96ec81d18dffb72ca09ed17881e5d9400e2123c`.

## 5. Runtime verification status

Run 1303 completed successfully for the previous 22-fixture suite. Run 1308 exposed a test-harness issue: the new AL-030 enum checks were missing explicit imports in tests/run.php. Fully qualified enum names were applied in commit 711140ad507deaaffdae22fbbb3b37ce4bac5b54. Run 1316 then exposed a graph validation defect: Kahn's cycle detector initialized indegree from all incoming edges even though traversal excluded non-provenance associations; a reciprocal citation pair was therefore incorrectly rejected as a provenance cycle. The indegree calculation was corrected to count only provenance/dependency edges in commit 500002c8b3c22b7a66d36234c697822c2fc26d98. Run **1321** completed the PHP test step successfully for the 29-fixture suite after the provenance-cycle correction. The six new normalized projection tests are pending the current workflow run triggered by the adapter commits.

The earlier full-suite attempt exposed an existing AL-131 constructor argument mismatch. The call in `DiscrepancyHypothesisSynthesis::generateCandidate()` supplied a string where `counterexample_set` requires an array. The missing empty array argument was added, after which the PHP suite passed in run 1275. The corrected test and source-identity changes were subsequently exercised by run 1277.

The 22 new checks are synthetic deterministic regression fixtures. The previous 19-check subset completed with exit code 0 in run 1298. The three additional checks are pending the latest workflow run; this is runtime regression evidence, not execution of EXP-75. They are **not** the 30 scenarios of EXP-75 and do not constitute scientific or empirical validation.

## 6. Explicitly not implemented

The following AL-195-A41 capabilities remain specification-only:

- full AL-030 SourceRecord/EvidenceRecord/Claim lifecycle, signatures, authorization, trust profiles, access/retention policies and canonical ProvenanceBundle acceptance; a normalized projection adapter exists, but it does not parse/authenticate the complete canonical envelope;
- classification of independence across data, instruments, calibration, preprocessing, software, models, theory and publication ancestry beyond explicit stable source identity;
- probabilistic or statistical dependence estimation;
- source identity resolution from external registries or scientific publication metadata;
- typed cross-domain mapping validation;
- locked prediction matrices and independent holdout governance;
- circular-support and evidence-laundering detection across external records;
- mechanism correspondence assessment;
- validity-envelope handoff to AL-201-A44;
- AL-200 discriminating experiment request integration;
- SQL persistence, incremental graph indexing and large-graph stress tests;
- full EXP-75 benchmark execution and reviewer protocol.

No automatic admission into persistent knowledge, no automatic self-modification, and no physical actuation are implemented by this component.

## 7. Next implementation sequence

1. Introduce typed provenance reference categories rather than treating free-text links as equivalent identities.
2. Add explicit evidence nodes for datasets, experiments, instruments, calibration records, preprocessing pipelines, models, theories and publications.
3. Add source-version and dataset-overlap contracts.
4. Add lineage completeness reports with unresolved edge reasons.
5. Add incremental SQL-backed graph storage and bounded traversal.
6. Build oracle-backed synthetic benchmark families from EXP-75.
7. Implement locked holdout and circular-support checks.
8. Add cross-domain mapping handoff and scoped assessment.
9. Execute EXP-75 only after its test protocol and locked split are fixed.

## 8. Conclusion

A real, testable lineage foundation now exists in PHP: multi-parent traversal, explicit stable source identity, common-ancestor detection, dependency components, cycle rejection, topology-sensitive deterministic fingerprints, canonical graph snapshots and conservative unknown handling.

The work remains a partial implementation of AL-195-A41. It does not yet decide whether evidence is statistically independent, whether two domains share a causal mechanism, or whether a composed law is empirically valid. Those questions remain separate obligations for subsequent modules and experiments.
