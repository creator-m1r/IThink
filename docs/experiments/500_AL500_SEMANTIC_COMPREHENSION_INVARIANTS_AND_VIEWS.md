# AL-500 — Инварианты композиционного понимания и интерпретации

**Companion:** [AL-AR04-500](../architecture/00AR-04_AL-AR04-500_NEUROCOGNITIVE_SEMANTIC_COMPREHENSION_COMPOSITION_INFERENCE.md).

## 120 уникальных инвариантов

### 1. Понимание и доказательства

1. Понимание не выводится из беглости ответа.
2. Распознавание формы не тождественно пониманию содержания.
3. Лексическое значение не исчерпывает значение высказывания.
4. Смысл зависит от контекста, но контекст не меняет истинность факта.
5. Интерпретация ограничена задачей и доменом.
6. Один и тот же сигнал может иметь несколько допустимых интерпретаций.
7. Неоднозначность сохраняется до появления различающих данных.
8. Уверенность не заменяет доказательство.
9. Неполное понимание обозначается как неполное.
10. Неизвестное не заменяется правдоподобной догадкой.
11. Наблюдение отделено от вывода.
12. Прагматический вывод отделен от буквального содержания.
13. Пресуппозиция отделена от утверждения.
14. Понимание проверяется независимыми тестами.
15. Различие между семантической ошибкой и ошибкой извлечения/доступа фиксируется отдельно.

### 2. Композиция и структура

16. Каждый композиционный оператор имеет типы входа и выхода.
17. Арность оператора объявлена.
18. Структура аргументов предиката сохраняется.
19. Роли агента и пациента не смешиваются.
20. Инструмент не становится агентом без основания.
21. Порядок слов не единственный источник ролей.
22. Залог активный/пассивный сохраняет пропозиционное ядро при эквивалентном контексте.
23. Отрицание сохраняет полярность.
24. Область действия отрицания хранится явно.
25. Модальность не превращается в факт.
26. Кванторная область действия сохраняется.
27. Время речи и время события различаются.
28. Аспект и длительность не схлопываются.
29. Условие не утверждает consequent.
30. Синтаксически допустимая структура не гарантирует семантическую приемлемость.

### 3. Лексика и контекст

31. Полисемия допускает несколько sense candidates.
32. Омонимия не разрешается одной частотностью.
33. Технический термин интерпретируется в домене.
34. Регистр и диалект не считаются ошибкой по умолчанию.
35. Морфология может менять смысл и роль.
36. Лексические ожидания вероятностны.
37. Предсказание не является обязательным commitment.
38. Bottom-up свидетельство может отменить ожидание.
39. Top-down контекст не имеет абсолютного приоритета.
40. Идиома не обязана иметь буквальный композиционный смысл.
41. Метафора сохраняет mapping и ограничения.
42. Перевод не предполагает полной эквивалентности понятий.
43. Парафраз проверяется по структурным инвариантам.
44. Редкое значение не исключается только из-за низкой частоты.
45. Оператор композиции не применяется при несовместимых типах без явного coercion rule.

### 4. Дискурс и прагматика

46. Межфразовая когерентность отличается от локальной грамматичности.
47. Дискурсивная связка задаёт тип отношения.
48. Причинная связка не равна временной последовательности.
49. Контраст не равен отрицанию.
50. Импликатура отменяема при изменении контекста.
51. Намерение говорящего является гипотезой.
52. Общая информация участников может быть асимметричной.
53. Косвенная просьба не является буквальным вопросом автоматически.
54. Ирония не выводится из одного семантического несоответствия.
55. Метафора не всегда требует ToM inference.
56. Прагматическая интерпретация учитывает альтернативы.
57. Ошибочное убеждение собеседника не принимается за факт мира.
58. Смена темы/контекста инициирует пересмотр.
59. Situation model остается у AL-499/AL-113.
60. Общая тема дискурса не доказывает тождество референта.

### 5. Эпистемика и логика

61. Следствие не смешивается с ассоциацией.
62. Ассоциация не доказывает entailment.
63. Дедуктивная необходимость отличается от вероятности.
64. Предпосылки вывода перечисляются.
65. Скрытые предпосылки имеют provenance или помечены как assumptions.
66. Контрпример может опровергнуть обобщение.
67. Область применимости правила ограничивается доменом.
68. Противоречащие источники не усредняются.
69. Устаревшее знание маркируется по времени.
70. Факт текста и факт мира различаются.
71. Цитата не подтверждает истинность содержания сама по себе.
72. Авторская позиция не совпадает автоматически с процитированной позицией.
73. Утверждение о намерении автора требует основания.
74. Новый факт может потребовать пересмотра интерпретации.
75. Прагматическая гипотеза должна иметь условия отмены и контрсвидетельства.

### 6. Архитектурные владельцы

76. AL-436 остается владельцем meaning construction and integration.
77. AL-463 остается научным обзором нейробиологии языка.
78. AL-103 остается владельцем grounding и meaning negotiation.
79. AL-445 остается владельцем text understanding and algorithm extraction.
80. AL-055 остается владельцем semantic representation and versioned meaning.
81. AL-423 остается единственной World Model.
82. AL-499/AL-113 остаются владельцами situation model and state.
83. AL-118 остается retrieval owner.
84. AL-439/440/441 сохраняют attention, working memory and executive control.
85. AL-245 сохраняет provenance.
86. AL-494 сохраняет causal reasoning.
87. AL-493/437 сохраняют concepts and abstraction.
88. AL-427 сохраняет decisions; AL-466 planning.
89. AL-500 не создаёт второй semantic engine, lexicon, graph или comprehension pipeline.
90. Логическое следствие проверяется относительно явно указанной системы предпосылок.

### 7. Научная интерпретация

91. Языковая сеть не считается единственным носителем всего знания.
92. Нейронная корреляция не доказывает причинную необходимость.
93. N400 не является специфическим маркером одного процесса.
94. P600 не имеет одной универсальной интерпретации.
95. ERP компоненты зависят от задачи и дизайна.
96. Сетевые взаимодействия не сводятся к одному центру.
97. Нейронные модели и программные алгоритмы не отождествляются.
98. Композиционность — влиятельная модель, но не исчерпывающая теория всех конструкций.
99. Грамматика и construction-based accounts могут дополнять или конкурировать.
100. Grounded cognition имеет несколько конкурирующих версий.
101. Сенсомоторное grounding не обязательно одинаково для всех понятий.
102. Абстрактные значения могут опираться на язык, социальный контекст и отношения.
103. Развитие, возраст, культура и язык влияют на результаты.
104. Нейроанатомическая аналогия не является доказательством архитектуры IThink.
105. Перенос на новый домен не предполагает одинаковые определения терминов.

### 8. Валидация и исправление

106. Тестовые формулировки отделены от обучающих.
107. Парафразы не должны раскрывать ответ через лексические подсказки.
108. Тесты включают контрфактические варианты.
109. Тесты включают новые домены и сущности.
110. Проверяется перенос между модальностями.
111. Оценка проверяет аргументные роли.
112. Оценка проверяет отрицание и модальность.
113. Оценка проверяет пресуппозиции и импликатуры.
114. Оценка проверяет объяснение собственных выводов.
115. Оценка учитывает false positive и false negative.
116. Отрицательные результаты сохраняются.
117. Калибровка измеряется отдельно от точности.
118. Новая версия сохраняет прежнюю интерпретацию и trace.
119. Документальная проверка не объявляется runtime или биологической валидацией.
120. Проверка понимания сохраняет различие между правильным ответом и правильным обоснованием.

## 10 read-only evidence views

### EV500-V01 — Реестр интерпретаций и их scope

**Поля:** interpretation_ref; source_ref; source_span; source_version; task_id; language; register; domain; lexical_candidates; syntax_candidates; composition_trace; role_bindings; polarity; modality; scope; literal_content; pragmatic_inferences; presuppositions; assumptions; context_refs; concept_refs; entity_refs; relation_refs; alternatives; entailments; counterexamples; provenance_refs; uncertainty; owner_refs; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-103/055/436/445/423/499 records. No new canonical store or owner.

### EV500-V02 — Лексические кандидаты и контекстное разрешение

**Поля:** interpretation_ref; source_ref; source_span; source_version; task_id; language; register; domain; lexical_candidates; syntax_candidates; composition_trace; role_bindings; polarity; modality; scope; literal_content; pragmatic_inferences; presuppositions; assumptions; context_refs; concept_refs; entity_refs; relation_refs; alternatives; entailments; counterexamples; provenance_refs; uncertainty; owner_refs; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-103/055/436/445/423/499 records. No new canonical store or owner.

### EV500-V03 — Синтаксические структуры и композиционные traces

**Поля:** interpretation_ref; source_ref; source_span; source_version; task_id; language; register; domain; lexical_candidates; syntax_candidates; composition_trace; role_bindings; polarity; modality; scope; literal_content; pragmatic_inferences; presuppositions; assumptions; context_refs; concept_refs; entity_refs; relation_refs; alternatives; entailments; counterexamples; provenance_refs; uncertainty; owner_refs; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-103/055/436/445/423/499 records. No new canonical store or owner.

### EV500-V04 — Тематические роли, отрицание, модальность и кванторы

**Поля:** interpretation_ref; source_ref; source_span; source_version; task_id; language; register; domain; lexical_candidates; syntax_candidates; composition_trace; role_bindings; polarity; modality; scope; literal_content; pragmatic_inferences; presuppositions; assumptions; context_refs; concept_refs; entity_refs; relation_refs; alternatives; entailments; counterexamples; provenance_refs; uncertainty; owner_refs; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-103/055/436/445/423/499 records. No new canonical store or owner.

### EV500-V05 — Буквальные и прагматические интерпретации

**Поля:** interpretation_ref; source_ref; source_span; source_version; task_id; language; register; domain; lexical_candidates; syntax_candidates; composition_trace; role_bindings; polarity; modality; scope; literal_content; pragmatic_inferences; presuppositions; assumptions; context_refs; concept_refs; entity_refs; relation_refs; alternatives; entailments; counterexamples; provenance_refs; uncertainty; owner_refs; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-103/055/436/445/423/499 records. No new canonical store or owner.

### EV500-V06 — Дискурсивные отношения и когерентность

**Поля:** interpretation_ref; source_ref; source_span; source_version; task_id; language; register; domain; lexical_candidates; syntax_candidates; composition_trace; role_bindings; polarity; modality; scope; literal_content; pragmatic_inferences; presuppositions; assumptions; context_refs; concept_refs; entity_refs; relation_refs; alternatives; entailments; counterexamples; provenance_refs; uncertainty; owner_refs; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-103/055/436/445/423/499 records. No new canonical store or owner.

### EV500-V07 — Скрытые предпосылки, импликатуры и альтернативы

**Поля:** interpretation_ref; source_ref; source_span; source_version; task_id; language; register; domain; lexical_candidates; syntax_candidates; composition_trace; role_bindings; polarity; modality; scope; literal_content; pragmatic_inferences; presuppositions; assumptions; context_refs; concept_refs; entity_refs; relation_refs; alternatives; entailments; counterexamples; provenance_refs; uncertainty; owner_refs; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-103/055/436/445/423/499 records. No new canonical store or owner.

### EV500-V08 — Проверка следствий и контрпримеров

**Поля:** interpretation_ref; source_ref; source_span; source_version; task_id; language; register; domain; lexical_candidates; syntax_candidates; composition_trace; role_bindings; polarity; modality; scope; literal_content; pragmatic_inferences; presuppositions; assumptions; context_refs; concept_refs; entity_refs; relation_refs; alternatives; entailments; counterexamples; provenance_refs; uncertainty; owner_refs; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-103/055/436/445/423/499 records. No new canonical store or owner.

### EV500-V09 — Перенос, парафразы и смысловые инварианты

**Поля:** interpretation_ref; source_ref; source_span; source_version; task_id; language; register; domain; lexical_candidates; syntax_candidates; composition_trace; role_bindings; polarity; modality; scope; literal_content; pragmatic_inferences; presuppositions; assumptions; context_refs; concept_refs; entity_refs; relation_refs; alternatives; entailments; counterexamples; provenance_refs; uncertainty; owner_refs; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-103/055/436/445/423/499 records. No new canonical store or owner.

### EV500-V10 — Калибровка, ошибки и owner handoffs

**Поля:** interpretation_ref; source_ref; source_span; source_version; task_id; language; register; domain; lexical_candidates; syntax_candidates; composition_trace; role_bindings; polarity; modality; scope; literal_content; pragmatic_inferences; presuppositions; assumptions; context_refs; concept_refs; entity_refs; relation_refs; alternatives; entailments; counterexamples; provenance_refs; uncertainty; owner_refs; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-103/055/436/445/423/499 records. No new canonical store or owner.