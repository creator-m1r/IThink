# AL-513 — Invariants, read-only views and correspondence status semantics

## Purpose

This document defines 100 unique invariants and 8 read-only projections for AL-AR04-513. It does not create a new canonical database, identity registry, representation catalog or validation engine. Views consume owner-controlled records and version-pinned receipts.

## 1. Identity dimensions

1. **INV513-001** — Физический referent, цифровой артефакт, версия артефакта и view имеют разные identity domains.
2. **INV513-002** — Совпадение имени, label, пути файла или внешнего alias не доказывает тождество referent.
3. **INV513-003** — Один referent может иметь несколько представлений без слияния этих представлений в один артефакт.
4. **INV513-004** — Один тип изделия может иметь множество физических экземпляров; type identity не доказывает individual identity.
5. **INV513-005** — Одинаковая геометрия двух деталей не доказывает, что это один физический экземпляр.
6. **INV513-006** — Одна физическая сущность может сохранять идентичность при изменении части свойств, но критерий непрерывности принадлежит owner AL-116/113.
7. **INV513-007** — Идентичность представления не переносится автоматически на его производные артефакты.
8. **INV513-008** — Версия представления является отдельной ревизией с неизменяемой историей, а не перезаписью прошлого.
9. **INV513-009** — View сохраняет только выбранную проекцию и не является полной копией исходного объекта.
10. **INV513-010** — Сходство embeddings, изображений или meshes не является доказательством identity.

## 2. Relations and scope

11. **INV513-011** — Каждая correspondence relation имеет точную семантику и не подменяется универсальным same_as.
12. **INV513-012** — Derivation relation не доказывает эквивалентность производного и исходного представления.
13. **INV513-013** — Depicts, represents, view_of, derived_from и version_of — разные отношения.
14. **INV513-014** — Эквивалентность всегда ограничена явным scope и набором свойств.
15. **INV513-015** — Отношение эквивалентности по одному свойству не распространяется на остальные свойства.
16. **INV513-016** — Частичное соответствие не повышается до полного без новых свидетельств.
17. **INV513-017** — Неизвестное соответствие сохраняется как unresolved, а не заполняется ближайшим кандидатом.
18. **INV513-018** — Противоречащие mappings остаются доступными для сравнения и последующего пересмотра.
19. **INV513-019** — Направление mapping сохраняется там, где преобразование асимметрично или lossy.
20. **INV513-020** — Эквивалентность по определению отделяется от эмпирически установленной эквивалентности.

## 3. Provenance and version

21. **INV513-021** — Каждое представление привязано к точной версии и owner reference.
22. **INV513-022** — Каждое производное представление имеет доступную transformation lineage либо явно отмеченное отсутствие lineage.
23. **INV513-023** — Преобразование указывает использованные входы, activity, параметры, программную версию и агента/ответственного, если известны.
24. **INV513-024** — Хэш подтверждает целостность конкретного payload, но не истинность его содержания и не физическую идентичность.
25. **INV513-025** — Один исходный артефакт и множество его производных не считаются независимыми свидетельствами.
26. **INV513-026** — Скриншот, экспорт и отчёт из одной модели наследуют зависимость от общего исходного источника.
27. **INV513-027** — Неизвестное происхождение понижает статус вывода, но не превращается автоматически в доказательство ложности.
28. **INV513-028** — Изменение source revision аннулирует автоматический перенос старого correspondence decision на новую версию.
29. **INV513-029** — Каждый decision receipt фиксирует версии owner receipts, на которых он основан.
30. **INV513-030** — История superseded/retracted mappings сохраняется и не удаляется из аудита.

## 4. Time and change

31. **INV513-031** — Время создания артефакта не равно времени состояния описываемого физического объекта.
32. **INV513-032** — Valid time, observation time, creation time, revision time и retrieval time не смешиваются.
33. **INV513-033** — Представления одного объекта в разные моменты сравниваются с учётом временной валидности.
34. **INV513-034** — Различия между версиями могут отражать изменение объекта, изменение модели или изменение метода измерения.
35. **INV513-035** — Изменение представления не доказывает изменение физического объекта.
36. **INV513-036** — Изменение физического объекта не обязано сопровождаться обновлением всех его цифровых представлений.
37. **INV513-037** — Ремонт, замена компонента и конфигурационное изменение сохраняют свою отдельную историю.
38. **INV513-038** — Разделение/объединение физических объектов не моделируется как обычное редактирование файла.
39. **INV513-039** — Старое представление не объявляется ошибочным только потому, что новое описывает более позднее состояние.
40. **INV513-040** — Сравнение разных временных состояний не маркируется противоречием без проверки temporal scope.

## 5. Spatial scale and units

41. **INV513-041** — Геометрическое сравнение требует совместимых coordinate frames или подтверждённой owner transform lineage.
42. **INV513-042** — Frame содержит origin, axes, handedness, units и версию; отсутствие любого обязательного поля блокирует соответствующее сравнение.
43. **INV513-043** — Преобразование координат имеет неопределённость и не считается идеальным по умолчанию.
44. **INV513-044** — Числовые значения без единиц не сравниваются как физические величины.
45. **INV513-045** — Масштаб и разрешение являются частью условий соответствия.
46. **INV513-046** — Снижение разрешения может уничтожить признаки, необходимые для конкретной инженерной задачи.
47. **INV513-047** — Увеличение изображения не восстанавливает фактически не измеренную информацию.
48. **INV513-048** — Агрегирование сохраняет только те свойства, для которых доказана допустимость агрегации.
49. **INV513-049** — Геометрическая эквивалентность ограничена заданной метрикой, допуском и областью поверхности/объёма.
50. **INV513-050** — Топологическая эквивалентность не выводится из совпадения габаритов.

## 6. Property correspondence and invariance

51. **INV513-051** — Каждое сопоставляемое свойство имеет typed mapping relation и источник.
52. **INV513-052** — Exact, transformed, aggregated, derived, approximated, omitted, contradicted, unavailable и unknown не взаимозаменяемы.
53. **INV513-053** — Invariant profile привязан к конкретному классу преобразования и intended use.
54. **INV513-054** — Свойство не считается инвариантным только потому, что оно осталось одинаковым в одном примере.
55. **INV513-055** — Функциональная эквивалентность не доказывает геометрическую или физическую идентичность.
56. **INV513-056** — Геометрическая эквивалентность не доказывает равенство материала, прочности или технологичности.
57. **INV513-057** — Визуальная похожесть не доказывает метрологическую эквивалентность.
58. **INV513-058** — Семантическая эквивалентность требует сохранения negation, modality, quantifiers, qualifiers и context.
59. **INV513-059** — Потерянные атрибуты не подставляются из типового изделия без отдельного основания.
60. **INV513-060** — Неизвестное свойство не трактуется как нулевое, отсутствующее или неизменное.

## 7. Loss and reversibility

61. **INV513-061** — Каждое потенциально lossy преобразование имеет loss profile или явно обозначенную неизвестность потерь.
62. **INV513-062** — Округление, упрощение, фильтрация, агрегация и сжатие могут менять свойства, значимые для intended use.
63. **INV513-063** — Необратимое преобразование не объявляется обратимым без доказательства и ограничений.
64. **INV513-064** — Восстановление исходной информации из производного артефакта не объявляется фактом, если исходные данные отсутствуют.
65. **INV513-065** — Потеря деталей не скрывается общим статусом successful conversion.
66. **INV513-066** — Lossless означает отсутствие потерь только в заявленном представлении/формате и не подтверждает точность относительно реальности.
67. **INV513-067** — Незаполненные области, окклюзии и неотсканированные поверхности остаются unknown.
68. **INV513-068** — Точность реконструкции ограничивается исходными данными и методом, а не только разрешением выходного файла.
69. **INV513-069** — Если loss bound неизвестен, решение не получает статус bounded equivalence.
70. **INV513-070** — Любой восстановленный/интерполированный фрагмент помечается как derived, а не directly observed.

## 8. Evidence and independence

71. **INV513-071** — Сравнение использует только evidence, относящееся к declared scope.
72. **INV513-072** — Независимость источников проверяется по provenance, sensor, calibration, software и исходным данным.
73. **INV513-073** — Два представления, созданные из одного скана, не являются независимыми подтверждениями исходной геометрии.
74. **INV513-074** — Согласие нескольких алгоритмов не доказывает корректность, если они используют общий датасет или модель.
75. **INV513-075** — Формальное соответствие стандарту не доказывает as-built состояние физического экземпляра.
76. **INV513-076** — Успешная симуляция не доказывает физическую реализуемость или тождество реальному изделию.
77. **INV513-077** — Измерение подтверждает только измеряемую величину в пределах метода и калибровки.
78. **INV513-078** — Чертёж, CAD и фотография имеют разные evidence capabilities и ограничения.
79. **INV513-079** — Отсутствие противоречий в доступных представлениях не доказывает полноту представлений.
80. **INV513-080** — Любой существенный вывод имеет ссылки на owner receipts и проверяемые основания.

## 9. Governance and lifecycle

81. **INV513-081** — AL-513 не меняет canonical identity, RepresentationRecord, ontology или WorldState.
82. **INV513-082** — Физическая identity decision принадлежит AL-116/113 и не может быть присвоена локальным dossier.
83. **INV513-083** — Coordinate transforms и RealityStatus остаются у AL-199/173.
84. **INV513-084** — Semantic entity mappings остаются у AL-055/171 и соответствующих владельцев.
85. **INV513-085** — Cross-representation change coordination остаётся у AL-510.
86. **INV513-086** — Model adequacy и научная интерпретация остаются у AL-041.
87. **INV513-087** — Все owner receipts имеют точную revision и область применимости.
88. **INV513-088** — Истечение/изменение owner receipt вызывает повторную проверку затронутого dossier.
89. **INV513-089** — Недоступность owner validator не трактуется как успешная проверка.
90. **INV513-090** — Любое каноническое изменение требует owner governance и отдельного approval.

## 10. Decision safety and audit

91. **INV513-091** — Decision формируется по каждому релевантному свойству, а не только одним непрозрачным score.
92. **INV513-092** — Общий статус не скрывает разные результаты identity, geometry, semantics, function и metrology.
93. **INV513-093** — Неразрешённые альтернативы и контрсвидетельства сохраняются.
94. **INV513-094** — Отказ от вывода является корректным результатом при недостаточности данных.
95. **INV513-095** — Challenge set содержит положительные и отрицательные пары.
96. **INV513-096** — Пороговые значения определяются валидацией конкретного домена, а не универсальной константой.
97. **INV513-097** — Сценарии тестирования различают false merge, false split и false equivalence.
98. **INV513-098** — Изменение scope требует нового decision или новой ревизии dossier.
99. **INV513-099** — Заключение содержит запрещённые выводы и reopen triggers.
100. **INV513-100** — Документальная спецификация не является свидетельством runtime-реализации или эксплуатационной надёжности.

## 11. Eight read-only views

### EV513-V01 — Identity Dimension Matrix
Read-only матрица referent/artifact/version/view identity; отображает exact owner refs, competing identity candidates и статусы AL-116/113.

### EV513-V02 — Representation Lineage Projection
Проекция provenance и transformation chain из AL-199/PROV-compatible receipts; показывает derivation, responsible activity, source revisions и lineage gaps.

### EV513-V03 — Property Correspondence Matrix
Матрица source/target properties с relation type, units, context, temporal validity, uncertainty, evidence refs и permitted inference.

### EV513-V04 — Invariant and Loss Profile
Совместное read-only представление ожидаемых инвариантов и фактически известных потерь; разделяет required, conditional, non-invariant и unknown properties.

### EV513-V05 — Time and Configuration Alignment
Сопоставление valid time, revision time, observation time, component configuration и lifecycle events; показывает temporal mismatch без автоисправления.

### EV513-V06 — Scale, Frame and Resolution Compatibility
Показывает coordinate frame, transform revision, unit system, scale, resolution, tolerance и owner validation state; несовместимые пары явно блокируются.

### EV513-V07 — Evidence Independence and Conflict
Граф зависимостей свидетельств, общие исходники/сенсоры/калибровки, конкурирующие mappings, contradictions и незакрытые альтернативы.

### EV513-V08 — Correspondence Decision Audit
История scoped decisions, owner receipts, reviewer, версии, reopen triggers, prohibited inferences и downstream handoffs в AL-510/512/087.

## 12. Decision composition rules

1. Identity and equivalence are separate axes. A case may have `OWNER_CONFIRMED_SAME` referent identity and `NON_EQUIVALENT` geometry because the representation versions describe different states or levels of detail.
2. Two different referents may be `EQUIVALENT_WITHIN_TOLERANCE` for a narrow geometric or functional property.
3. Derivation lineage may be complete while the derived representation is inaccurate.
4. A representation may be lossless as a file conversion but still be an inaccurate representation of the physical referent.
5. The global dossier state is the least permissive combination of required property states; it may not average away a critical failure.
6. If a required owner receipt is missing, stale or conflicted, the dependent decision is BLOCKED, STALE or CONFLICTED.
7. A dossier can be accepted for one intended use and rejected for another. Acceptance never silently expands scope.

## 13. Normative status vocabulary

- `OWNER_CONFIRMED_SAME`
- `OWNER_CONFIRMED_DISTINCT`
- `CANDIDATE_SAME`
- `AMBIGUOUS`
- `NOT_ESTABLISHED`
- `NOT_APPLICABLE`
- `EQUIVALENT_WITHIN_TOLERANCE`
- `EQUIVALENT_BY_DEFINITION`
- `PARTIALLY_EQUIVALENT`
- `APPROXIMATE`
- `NON_EQUIVALENT`
- `NOT_COMPARABLE`
- `LOSSLESS_IN_DECLARED_SCOPE`
- `LOSSY_BUT_BOUNDED`
- `LOSSY_UNBOUNDED`
- `IRREVERSIBLE`
- `LOSS_UNKNOWN`
- `BLOCKED`, `STALE`, `CONFLICTED`, `UNRESOLVED`

## 14. Audit rules

Every view is read-only. Every row must retain source owner, source revision, query time, intended-use scope and provenance. Views may not rewrite owner data, infer missing identity, auto-merge records or convert unknown values into defaults. A stale snapshot must be visibly stale; the UI must not present it as current.

