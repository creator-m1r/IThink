# AL-AR04-512 — Инварианты соответствия и read-only представления

**Версия:** 1.0 · **Дата:** 2026-12-23 · **Статус:** спецификация; реализация и проверки не заявляются.  
**Нормативное правило:** ITHINK_NO_SIMPLIFICATION = TRUE.

## 1. Назначение

Документ фиксирует обязательные инварианты контрактов AL-512 и read-only projections. Инварианты являются нормативными ограничениями будущей реализации и не считаются автоматически проверенными программой.

## 2. 109 уникальных инвариантов

1. **INV512-001** — Тип claim фиксируется до выбора evidence route.
2. **INV512-002** — Класс утверждения не выводится только из лексических маркеров.
3. **INV512-003** — Смешанное утверждение декомпозируется с сохранением parent lineage.
4. **INV512-004** — Каждый атомарный claim имеет неизменяемую версию.
5. **INV512-005** — Target type хранится отдельно от claim class.
6. **INV512-006** — Неизвестный target не заменяется наиболее вероятным без статуса candidate.
7. **INV512-007** — Concept не тождественен instance.
8. **INV512-008** — Expression не тождественно interpretation.
9. **INV512-009** — Interpretation не тождественна claim.
10. **INV512-010** — Claim не тождественен evidence.
11. **INV512-011** — Evidence reference не гарантирует истинность evidence.
12. **INV512-012** — Correspondence relation всегда типизировано.
13. **INV512-013** — DENOTES не означает REFERS_TO_INSTANCE.
14. **INV512-014** — REFERS_TO_INSTANCE не означает INSTANTIATES.
15. **INV512-015** — OBSERVED_AS не означает MEASURED_AS.
16. **INV512-016** — MEASURED_AS требует measurand и единицы.
17. **INV512-017** — REPORTED_BY не означает OBSERVED_AS.
18. **INV512-018** — PROVED_WITHIN ограничено формальной системой.
19. **INV512-019** — COMPUTED_BY требует execution receipt.
20. **INV512-020** — MODELS не означает идентичность модели и target.
21. **INV512-021** — PREDICTS требует временного горизонта.
22. **INV512-022** — SIMULATES не означает OBSERVED_AS.
23. **INV512-023** — CAUSALLY_SUPPORTS требует причинного owner receipt.
24. **INV512-024** — AUTHORIZES требует компетентного authority.
25. **INV512-025** — FICTIONAL scope не переносится в физический мир.
26. **INV512-026** — Counterfactual не записывается как historical event.
27. **INV512-027** — Prediction сохраняется до outcome.
28. **INV512-028** — Claim class и evidence route совместимы.
29. **INV512-029** — Один evidence route не универсален для всех доменов.
30. **INV512-030** — Measurement содержит калибровку и диапазон.
31. **INV512-031** — Калибровка привязана к прибору и версии.
32. **INV512-032** — Неопределённость измерения не скрывается.
33. **INV512-033** — Вне калиброванного диапазона не делается обычный measured claim.
34. **INV512-034** — Физическое наблюдение содержит observer perspective.
35. **INV512-035** — Необнаружение не доказывает отсутствие.
36. **INV512-036** — Синтетический replay не маркируется live observation.
37. **INV512-037** — Источник имеет provenance chain.
38. **INV512-038** — Производная копия не считается независимым источником.
39. **INV512-039** — Общая калибровка учитывается при оценке независимости.
40. **INV512-040** — Общий датасет учитывается при оценке независимости.
41. **INV512-041** — Общие предпосылки учитываются при оценке независимости.
42. **INV512-042** — Формальное доказательство фиксирует аксиомы.
43. **INV512-043** — Формальное доказательство фиксирует правила вывода.
44. **INV512-044** — Формальное доказательство фиксирует версию checker.
45. **INV512-045** — Математический вывод не автоматически подтверждает физическую применимость.
46. **INV512-046** — Вычислительный результат фиксирует входы и конфигурацию.
47. **INV512-047** — Исходный код не доказывает факт исполнения.
48. **INV512-048** — Execution receipt включает среду и зависимости.
49. **INV512-049** — Недетерминированность явно регистрируется.
50. **INV512-050** — Модельное соответствие имеет declared scope.
51. **INV512-051** — Model fit не доказывает полноту структуры.
52. **INV512-052** — Экстраполяция помечается отдельно.
53. **INV512-053** — Причинная корреляция не заменяет causal identification.
54. **INV512-054** — Временной порядок не доказывает причинность.
55. **INV512-055** — Механистическое утверждение передаётся causal owner.
56. **INV512-056** — Историческая реконструкция не является прямым наблюдением.
57. **INV512-057** — Исторический источник имеет дату и происхождение.
58. **INV512-058** — Цитирование одного первоисточника не создаёт независимость.
59. **INV512-059** — Социально-правовой claim ограничен юрисдикцией.
60. **INV512-060** — Юридическая сила требует authority и effective date.
61. **INV512-061** — Наличие документа не доказывает его действительность.
62. **INV512-062** — Нормативное утверждение отделено от описательного.
63. **INV512-063** — Предпочтение не выдаётся за универсальную норму.
64. **INV512-064** — Функциональная способность проверяется отдельно от понимания команды.
65. **INV512-065** — Понимание команды не даёт разрешения на действие.
66. **INV512-066** — Разрешение не доказывает физическую возможность.
67. **INV512-067** — Физическое действие требует отдельного authorization.
68. **INV512-068** — Симуляционный успех не даёт прямой physical capability claim.
69. **INV512-069** — Виртуальная сущность имеет scope виртуального мира.
70. **INV512-070** — Вымышленный канон версионируется.
71. **INV512-071** — Сюжетное утверждение не переносится в физическую онтологию.
72. **INV512-072** — Counterfactual сохраняет изменённые предпосылки.
73. **INV512-073** — Контрфактическая модель указывает причинные допущения.
74. **INV512-074** — Прогноз фиксируется до наблюдения исхода.
75. **INV512-075** — Ретроспективное редактирование прогноза запрещено.
76. **INV512-076** — Каждый claim имеет temporal scope.
77. **INV512-077** — Каждый claim имеет domain scope.
78. **INV512-078** — Каждый claim имеет intended use.
79. **INV512-079** — Каждый claim имеет допустимые и запрещённые выводы.
80. **INV512-080** — Неопределённость не сводится к одному универсальному score.
81. **INV512-081** — Альтернативные target mappings сохраняются.
82. **INV512-082** — Неразрешённый конфликт сохраняется явно.
83. **INV512-083** — Отрицательный тест ограничен его обнаруживающей способностью.
84. **INV512-084** — Тест должен быть релевантен классу ошибки.
85. **INV512-085** — Успешный тест не доказывает универсальную истинность.
86. **INV512-086** — Согласие зависимых моделей не считается независимым подтверждением.
87. **INV512-087** — Число модальностей не является мерой истинности.
88. **INV512-088** — Мультимодальное согласие не устраняет общий источник ошибки.
89. **INV512-089** — Различие перспектив наблюдателя сохраняется.
90. **INV512-090** — Смена контекста инициирует пересмотр применимости.
91. **INV512-091** — Смена target identity инициирует impact analysis.
92. **INV512-092** — Изменение ontology version инициирует проверку зависимостей.
93. **INV512-093** — Изменение calibration инициирует проверку измерительных claims.
94. **INV512-094** — Изменение model version инициирует проверку model claims.
95. **INV512-095** — Изменение law/policy version инициирует review нормативных claims.
96. **INV512-096** — Изменение fictional canon инициирует review fictional claims.
97. **INV512-097** — STALE не переинтерпретируется как REJECTED.
98. **INV512-098** — NOT_ASSESSED не интерпретируется как FAILED.
99. **INV512-099** — BLOCKED не интерпретируется как отсутствие объекта.
100. **INV512-100** — UNKNOWN не интерпретируется как отрицательный факт.
101. **INV512-101** — Owner unavailable не восполняется догадкой.
102. **INV512-102** — AL-512 не создаёт canonical evidence store.
103. **INV512-103** — AL-512 не создаёт второй world model.
104. **INV512-104** — AL-512 не повторяет grounding resolution.
105. **INV512-105** — AL-512 не повторяет sensor fusion.
106. **INV512-106** — AL-512 не исполняет физические действия.
107. **INV512-107** — AL-512 не принимает residual risk.
108. **INV512-108** — Каноническая ревизия проходит governance владельца.
109. **INV512-109** — Исходная история claims и receipts неизменяема.

## 3. Read-only views

### EV512-V01 — Claim Correspondence Register
Read-only projection over canonical owner records. Displays claims, claim class, target, typed relation, status, scope and owner refs. It cannot mutate source records or decide truth.

### EV512-V02 — Evidence Route Compliance
Read-only projection over canonical owner records. Displays required route fields, evidence refs, provenance completeness and missing receipts. It cannot mutate source records or decide truth.

### EV512-V03 — Reality Mode Separation
Read-only projection over canonical owner records. Displays observed, reconstructed, predicted, simulated, counterfactual, fictional and unknown records. It cannot mutate source records or decide truth.

### EV512-V04 — Category Substitution Audit
Read-only projection over canonical owner records. Displays prohibited substitutions, detected type errors, affected downstream claims. It cannot mutate source records or decide truth.

### EV512-V05 — Source Independence Map
Read-only projection over canonical owner records. Displays shared datasets, methods, calibration, authorship and citation dependencies. It cannot mutate source records or decide truth.

### EV512-V06 — Scope and Validity Monitor
Read-only projection over canonical owner records. Displays intended use, time horizon, domain, conditions, stale dependencies and extrapolation flags. It cannot mutate source records or decide truth.

### EV512-V07 — Owner Handoff Queue
Read-only projection over canonical owner records. Displays owner, requested receipt, status, blocker, deadline if supplied and regression obligation. It cannot mutate source records or decide truth.

### EV512-V08 — Decision Receipt History
Read-only projection over canonical owner records. Displays immutable contract revisions, reviewers, owner receipts, limitations and admissible conclusions. It cannot mutate source records or decide truth.

## 4. Ограничения представлений

1. View строится по точным owner IDs и версиям.
2. Отсутствующая запись не означает отсутствия объекта в мире.
3. View не меняет claim, evidence, entity, world state, ontology, policy или validation result.
4. Derived status содержит provenance вычисления и версии источников.
5. Несовместимые источники отображаются параллельно.
6. Фильтрация для intended use не удаляет исходные записи.
7. Экспорт сохраняет scope, uncertainty, limitations и owner.
8. Доступ и раскрытие данных следуют политикам владельцев.

## 5. Условия структурной проверки

- INV512-001…INV512-109 должны присутствовать по одному разу;
- формулировки должны быть уникальны;
- EV512-V01…V08 должны присутствовать по одному разу;
- каждая view должна быть явно read-only;
- ни одна view не должна становиться canonical source.
