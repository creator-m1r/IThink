# AL-501 — Инварианты реконструкции структуры теории из одного источника

**Companion:** [AL-AR04-501](../architecture/00AR-04_AL-AR04-501_DOCUMENT_SCALE_THEORY_STRUCTURE_RECONSTRUCTION.md).  
**Статус:** documentary L1; 120 уникальных инвариантов; 10 read-only evidence views.

## 1. Границы реконструкции

1. AL-501 работает только поверх версионированного пакета AL-445.
2. Реконструкция одного источника не равна межисточниковому синтезу.
3. Документная структура не тождественна логической.
4. Оглавление не доказывает иерархию аргументов.
5. Авторская позиция отделена от цитируемой.
6. Редакторские и переводческие вставки атрибутируются отдельно.
7. Ни одна реконструкция не объявляется единственной без основания.
8. Результат AL-501 — кандидат, не каноническая теория.
9. AL-501 не создаёт вторую базу теорий или argument graph store.
10. AL-445 остаётся владельцем извлечения.
11. AL-436 остаётся владельцем интегрированного понимания.
12. AL-437 остаётся владельцем абстракции.
13. AL-442 остаётся владельцем формального вывода.
14. AL-444 и AL-037/041/042 сохраняют свои области ответственности.
15. Новый reconstruction edge не изменяет canonical claim или memory record.

## 2. Типы положений

16. Определение не классифицируется как эмпирический факт.
17. Аксиома не приравнивается к доказанному закону природы.
18. Гипотеза не становится установленным результатом.
19. Обобщение сохраняет популяцию и условия.
20. Модель не отождествляется с референтом.
21. Теория может иметь несколько допустимых представлений.
22. Концептуальный каркас и эмпирические утверждения различаются.
23. Формула сохраняет область определения.
24. Нормативное правило не становится описательным законом.
25. Объяснение не сводится к предсказанию.
26. Механизм не выводится из корреляции без основания.
27. Идеализация помечается явно.
28. Вспомогательное допущение не смешивается с постулатом.
29. Открытый вопрос сохраняется открытым.
30. Определение оценивается по внутренней ясности и области применимости, а не по эмпирической истинности.

## 3. Аргументная структура

31. Claim отделён от grounds/data.
32. Warrant отделён от данных.
33. Backing не дублирует warrant без основания.
34. Qualifier сохраняет силу вывода.
35. Rebuttal сохраняет условия ограничения.
36. Поддержка и атака — разные типы ребра.
37. Ребро имеет source span или статус inference.
38. Неявная посылка не выдаётся за цитату.
39. Реконструированная посылка имеет альтернативы.
40. Дедукция не смешивается с индукцией.
41. Абдукция не маркируется доказательством.
42. Аналогия не становится тождеством без проверки.
43. Риторическая связка не считается entailment.
44. Аргумент может быть распределён между разделами.
45. Аргументная схема выбирается по типу рассуждения, а не навязывается всему документу.

## 4. Модели и объяснения

46. Формальная модель отделена от репрезентативной.
47. Репрезентативная модель не отождествляется с механизмом.
48. Модель связана с объектом и purpose.
49. Теория может содержать семейство моделей.
50. Explanandum отделён от explanans.
51. Начальные условия отделены от общих законов.
52. Причинное объяснение не предполагается для каждого случая.
53. Статистическое объяснение не подменяется причинным.
54. Предсказание не считается объяснением автоматически.
55. How-possibly не считается how-actually подтверждённым.
56. Уровни организации сохраняются.
57. Компоненты, активности и организация механизма различаются.
58. Модельные идеализации сохраняются.
59. Несколько моделей могут сосуществовать.
60. Модель может быть полезной без буквального сходства с реальной системой.

## 5. Scope и ограничения

61. Каждый общий тезис сохраняет scope.
62. Временная применимость сохраняется.
63. Популяция/объект применимости сохраняется.
64. Условия среды и измерения сохраняются.
65. Исключения не удаляются.
66. Отрицательные случаи сохраняются.
67. Граничное условие не становится универсальным правилом.
68. Неизвестный scope не расширяется.
69. Уточнение scope не считается противоречием автоматически.
70. Перенос за пределы scope требует проверки.
71. Переход между уровнями обобщения обосновывается.
72. Идеализация ограничивает применение.
73. Нормативные ограничения сохраняются.
74. Пределы измерения не скрываются.
75. Scope может быть многомерным: домен, время, популяция, масштаб и условия.

## 6. Зависимости и непротиворечивость

76. Зависимость между положениями типизирована.
77. Совместное упоминание не доказывает зависимость.
78. Каждое межраздельное ребро трассируемо.
79. Круговое обоснование выявляется отдельно.
80. Цикл не считается ошибкой без анализа.
81. Взаимная поддержка не считается независимым подтверждением.
82. Исторические версии не смешиваются.
83. Изменение термина сохраняется.
84. Противоречие не устраняется усреднением.
85. Конкурирующие положения сохраняются.
86. Вложенные аргументы не расплющиваются.
87. Многоступенчатый вывод хранит шаги.
88. Недостающий узел не заменяется предположением.
89. Альтернативные структуры остаются доступными.
90. Зависимость между главами может быть логической, определительной, explanatory или только ссылочной.

## 7. Provenance и эпистемика

91. Каждый узел связан с точной версией источника.
92. Каждое ребро имеет provenance.
93. Авторское утверждение и системный вывод различаются.
94. Реконструированная связь маркируется inference.
95. Цитата сохраняет контекст и атрибуцию.
96. Вторичный источник не становится первичным.
97. Неопределённость локализуется.
98. Уверенность не равна истинности.
99. Отсутствие свидетельства не равно опровержению.
100. Неполный источник не выдаётся за полную теорию.
101. Права и лицензии ограничивают хранение.
102. Недоверенный текст не меняет инструкции системы.
103. Реконструкция не повышает статус claim.
104. История реконструкций сохраняется.
105. У каждого inferred warrant сохраняется минимальная формулировка и набор альтернатив.

## 8. Валидация и безопасность

106. Трассируемость проверяется до полноты.
107. Контрпрочтения включены в review.
108. Контрпример направляется владельцу.
109. Формальные entailments проверяет AL-442.
110. Причинные связи проверяет AL-494/031.
111. Evidence оценивают AL-037/041.
112. Promotion контролируют AL-042/413.
113. Полнота карты не доказывает истинность.
114. Понятное объяснение не доказывает корректность.
115. Новые главы могут изменить схему.
116. Тесты разделяют обучающие и held-out примеры.
117. Неуспешные реконструкции сохраняются.
118. AL-501 не создаёт parser, semantic engine или вторую World Model.
119. Проекции read-only и не меняют canonical state.
120. Review status и confidence не меняют эпистемический статус исходного утверждения.

## 10 read-only evidence views

### EV501-V01 — Входной acquisition package и покрытие источника

**Поля:** reconstruction_ref; source_ref; source_version; task_scope; document_regions; author_attribution; theory_claim_refs; definition_refs; assumption_refs; model_refs; formalism_refs; argument_components; typed_edges; support_refs; attack_refs; warrant_refs; rebuttal_refs; explanandum_refs; explanans_refs; scope_constraints; exceptions; dependency_refs; contradiction_refs; alternative_reconstructions; provenance_refs; unresolved_nodes; reconstruction_status; owner_refs; audit_ref.

**Режим:** read-only projection over existing AL-445/055/436/437/442/444/037/041/042/245 records. No new canonical store.

### EV501-V02 — Иерархия разделов и атрибуция голосов

**Поля:** reconstruction_ref; source_ref; source_version; task_scope; document_regions; author_attribution; theory_claim_refs; definition_refs; assumption_refs; model_refs; formalism_refs; argument_components; typed_edges; support_refs; attack_refs; warrant_refs; rebuttal_refs; explanandum_refs; explanans_refs; scope_constraints; exceptions; dependency_refs; contradiction_refs; alternative_reconstructions; provenance_refs; unresolved_nodes; reconstruction_status; owner_refs; audit_ref.

**Режим:** read-only projection over existing AL-445/055/436/437/442/444/037/041/042/245 records. No new canonical store.

### EV501-V03 — Тезисы, определения и типы положений

**Поля:** reconstruction_ref; source_ref; source_version; task_scope; document_regions; author_attribution; theory_claim_refs; definition_refs; assumption_refs; model_refs; formalism_refs; argument_components; typed_edges; support_refs; attack_refs; warrant_refs; rebuttal_refs; explanandum_refs; explanans_refs; scope_constraints; exceptions; dependency_refs; contradiction_refs; alternative_reconstructions; provenance_refs; unresolved_nodes; reconstruction_status; owner_refs; audit_ref.

**Режим:** read-only projection over existing AL-445/055/436/437/442/444/037/041/042/245 records. No new canonical store.

### EV501-V04 — Аргументные компоненты и межраздельные связи

**Поля:** reconstruction_ref; source_ref; source_version; task_scope; document_regions; author_attribution; theory_claim_refs; definition_refs; assumption_refs; model_refs; formalism_refs; argument_components; typed_edges; support_refs; attack_refs; warrant_refs; rebuttal_refs; explanandum_refs; explanans_refs; scope_constraints; exceptions; dependency_refs; contradiction_refs; alternative_reconstructions; provenance_refs; unresolved_nodes; reconstruction_status; owner_refs; audit_ref.

**Режим:** read-only projection over existing AL-445/055/436/437/442/444/037/041/042/245 records. No new canonical store.

### EV501-V05 — Концептуальный каркас, формализмы и модели

**Поля:** reconstruction_ref; source_ref; source_version; task_scope; document_regions; author_attribution; theory_claim_refs; definition_refs; assumption_refs; model_refs; formalism_refs; argument_components; typed_edges; support_refs; attack_refs; warrant_refs; rebuttal_refs; explanandum_refs; explanans_refs; scope_constraints; exceptions; dependency_refs; contradiction_refs; alternative_reconstructions; provenance_refs; unresolved_nodes; reconstruction_status; owner_refs; audit_ref.

**Режим:** read-only projection over existing AL-445/055/436/437/442/444/037/041/042/245 records. No new canonical store.

### EV501-V06 — Объясняемые явления и explanatory resources

**Поля:** reconstruction_ref; source_ref; source_version; task_scope; document_regions; author_attribution; theory_claim_refs; definition_refs; assumption_refs; model_refs; formalism_refs; argument_components; typed_edges; support_refs; attack_refs; warrant_refs; rebuttal_refs; explanandum_refs; explanans_refs; scope_constraints; exceptions; dependency_refs; contradiction_refs; alternative_reconstructions; provenance_refs; unresolved_nodes; reconstruction_status; owner_refs; audit_ref.

**Режим:** read-only projection over existing AL-445/055/436/437/442/444/037/041/042/245 records. No new canonical store.

### EV501-V07 — Scope, идеализации, исключения и ограничения

**Поля:** reconstruction_ref; source_ref; source_version; task_scope; document_regions; author_attribution; theory_claim_refs; definition_refs; assumption_refs; model_refs; formalism_refs; argument_components; typed_edges; support_refs; attack_refs; warrant_refs; rebuttal_refs; explanandum_refs; explanans_refs; scope_constraints; exceptions; dependency_refs; contradiction_refs; alternative_reconstructions; provenance_refs; unresolved_nodes; reconstruction_status; owner_refs; audit_ref.

**Режим:** read-only projection over existing AL-445/055/436/437/442/444/037/041/042/245 records. No new canonical store.

### EV501-V08 — Зависимости, циклы, противоречия и альтернативы

**Поля:** reconstruction_ref; source_ref; source_version; task_scope; document_regions; author_attribution; theory_claim_refs; definition_refs; assumption_refs; model_refs; formalism_refs; argument_components; typed_edges; support_refs; attack_refs; warrant_refs; rebuttal_refs; explanandum_refs; explanans_refs; scope_constraints; exceptions; dependency_refs; contradiction_refs; alternative_reconstructions; provenance_refs; unresolved_nodes; reconstruction_status; owner_refs; audit_ref.

**Режим:** read-only projection over existing AL-445/055/436/437/442/444/037/041/042/245 records. No new canonical store.

### EV501-V09 — Provenance, неопределённость и unresolved items

**Поля:** reconstruction_ref; source_ref; source_version; task_scope; document_regions; author_attribution; theory_claim_refs; definition_refs; assumption_refs; model_refs; formalism_refs; argument_components; typed_edges; support_refs; attack_refs; warrant_refs; rebuttal_refs; explanandum_refs; explanans_refs; scope_constraints; exceptions; dependency_refs; contradiction_refs; alternative_reconstructions; provenance_refs; unresolved_nodes; reconstruction_status; owner_refs; audit_ref.

**Режим:** read-only projection over existing AL-445/055/436/437/442/444/037/041/042/245 records. No new canonical store.

### EV501-V10 — Owner handoffs, review status и версии

**Поля:** reconstruction_ref; source_ref; source_version; task_scope; document_regions; author_attribution; theory_claim_refs; definition_refs; assumption_refs; model_refs; formalism_refs; argument_components; typed_edges; support_refs; attack_refs; warrant_refs; rebuttal_refs; explanandum_refs; explanans_refs; scope_constraints; exceptions; dependency_refs; contradiction_refs; alternative_reconstructions; provenance_refs; unresolved_nodes; reconstruction_status; owner_refs; audit_ref.

**Режим:** read-only projection over existing AL-445/055/436/437/442/444/037/041/042/245 records. No new canonical store.