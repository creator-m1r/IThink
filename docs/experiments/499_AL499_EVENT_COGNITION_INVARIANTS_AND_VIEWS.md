# AL-499 — Инварианты событийного познания и ситуационного обновления

**Связанный документ:** [AL-AR04-499](../architecture/00AR-04_AL-AR04-499_NEUROSCIENCE_EVENT_COGNITION_SITUATION_MODEL_UPDATING.md).

## 120 уникальных инвариантов

1. Situation model ограничена явно заданной задачей и горизонтом.
2. Situation model не является полной копией мира.
3. Состояние и событие — разные типы представления.
4. Событие может включать несколько состояний и переходов.
5. Граница события является гипотезой, а не абсолютной онтологической чертой.
6. Разные задачи могут сегментировать один поток по-разному.
7. Вложенные события допускаются.
8. Масштаб события хранится явно.
9. Время не подменяется порядком поступления сообщений.
10. Место не выводится из сходства текста.
11. Участники имеют устойчивые идентификаторы только после проверки.
12. Причина не равна временной последовательности.
13. Цель не выводится автоматически из действия.
14. Источник не теряется при интеграции.
15. Ситуационная модель не доказывает сознание.
16. Каждый слот модели имеет provenance.
17. Каждый слот имеет временную область действия.
18. Наблюдение отделено от вывода.
19. Гипотеза отделена от воспоминания.
20. Свидетельство отделено от симуляции.
21. Неизвестное не заменяется выдуманным значением.
22. NOT_OBSERVED не равен FALSE.
23. NOT_APPLICABLE не равен UNKNOWN.
24. Конфликт сохраняется как конфликт.
25. Альтернативы имеют условия различения.
26. Зависимые источники не считаются независимыми.
27. Уверенность не заменяет качество источника.
28. Переинтерпретация не изменяет исходное свидетельство.
29. Старые версии доступны для аудита.
30. Сводный отчёт сохраняет ссылки на первичные данные.
31. Boundary cue может быть внешним или внутренним.
32. Prediction error не единственная причина границы.
33. Шумовой всплеск сам по себе не обязан создавать границу.
34. Смена цели может менять модель ситуации.
35. Изменение мотивации может быть внутренним cue.
36. Изменение аффективного состояния требует независимого свидетельства.
37. Изменение контекста может быть постепенным.
38. Граница может быть неоднозначной.
39. Boundary confidence калибруется на конкретных задачах.
40. False boundary измеряется отдельно.
41. Missed boundary измеряется отдельно.
42. Границы могут быть иерархическими.
43. Новая граница не стирает предыдущее событие.
44. Пересмотр границы оставляет историю.
45. Сегментация не присваивает причинность автоматически.
46. Индексы времени, пространства, сущностей, причинности и целей хранятся раздельно.
47. Индекс источника добавляется к многодокументной интеграции.
48. Отсутствие одного индекса не запрещает остальные.
49. Совпадение одного индекса не доказывает единство ситуации.
50. Совпадение названия не доказывает тождество сущности.
51. Пространственная близость не доказывает причинную связь.
52. Общая цель не доказывает общий эпизод.
53. Одна сущность может участвовать в разных ситуациях.
54. Одно событие может иметь несколько перспектив.
55. Перспективы не сводятся к одной без оснований.
56. Временные интервалы могут пересекаться частично.
57. Причинная связь требует собственного доказательства.
58. Контекстные поля могут быть неизвестны.
59. Модель сохраняет противоречивые индексы.
60. Согласованность не означает истинность.
61. Инкрементальное обновление сохраняет неизменённые поля.
62. Глобальная перестройка создаёт новую версию.
63. Merge и split являются разными операциями.
64. Ни одна операция не уничтожает исходные эпизоды.
65. Порог перестройки не универсален для всех доменов.
66. Стоимость ошибки split/merge учитывается.
67. Обновление наследует provenance каждого изменённого поля.
68. Наследование контекста требует явного правила.
69. Старые выводы инвалидируются при изменении предпосылок.
70. Новый факт не переписывает прошлое событие автоматически.
71. Позднее свидетельство может изменить реконструкцию, не факт записи.
72. Версия модели имеет parent_version.
73. Частичное обновление отмечается как частичное.
74. Транзакция обновления использует AL-110.
75. Новый владелец situation model не создаётся.
76. Причинные гипотезы принадлежат AL-494/AL-423.
77. World Model остаётся у AL-423.
78. AL-113 остаётся канонической ситуационной оценкой и синхронизацией.
79. AL-26 остаётся базовой сегментацией событий.
80. AL-107 остаётся связью эпизодов через gaps.
81. AL-65 остаётся интегрированным состоянием.
82. AL-440 остаётся рабочей памятью.
83. AL-441 остаётся исполнительным контролем.
84. AL-245 остаётся provenance owner.
85. AL-491 остаётся активным поиском информации.
86. AL-110 остаётся координацией процессов.
87. AL-084 остаётся governance workspace.
88. AL-493 остаётся концептами и абстракцией.
89. AL-495/496 остаются проспекцией и целями.
90. AL-499 не создаёт вторую базу событий или граф ситуаций.
91. Мультимодальные сигналы сохраняют временную синхронизацию.
92. Разные частоты дискретизации не смешиваются без преобразования.
93. Задержка канала фиксируется.
94. Общий источник сигналов выявляется.
95. Дублирующие наблюдения не считаются независимыми.
96. Сенсорный отказ не интерпретируется как изменение среды.
97. Пропуск данных остаётся явным.
98. Единицы измерения сохраняются.
99. Калибровка сенсора версионируется.
100. Perspective transformation фиксируется.
101. Контекст извлечения памяти фиксируется.
102. Ретроспективная реконструкция маркируется.
103. Внешнее свидетельство не маскируется под прямое восприятие.
104. Межмодальная согласованность проверяется по общей причине.
105. Слияние сигналов допускает отказ.
106. Ситуационный отчёт ограничивает область утверждений.
107. Понимание не оценивается по одной беглости ответа.
108. Ответ должен поддерживать вопросы по независимым измерениям ситуации.
109. Новые данные могут опровергнуть текущую модель.
110. Контрпримеры сохраняются.
111. Прогноз проверяется отдельно от реконструкции прошлого.
112. Непроверенный сценарий не объявляется тестом.
113. Документальная проверка отделена от runtime.
114. Нейроанатомическая аналогия не является инженерным доказательством.
115. Кросс-субстратная функциональность не доказывает биологическую эквивалентность.
116. Эксперименты имеют заранее заданные критерии.
117. Отрицательные результаты сохраняются.
118. Внешняя валидация указывается отдельно.
119. Неизвестные свойства не скрываются.
120. Никаких заявлений о феноменальном сознании из этих процедур.

## 10 read-only evidence views

### EV499-V01 — Реестр ситуационных моделей и область применимости

**Поля:** situation_ref; event_refs; state_version; task_id; observer_id; valid_time; entity_refs; action_refs; relation_refs; time_indices; space_indices; causal_refs; goal_refs; source_refs; provenance_refs; claim_types; unknowns; conflicts; alternatives; boundary_events; update_type; update_reason; world_model_ref; memory_refs; consumer_refs; uncertainty; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-113/AL-423 and event records; no new canonical store or owner.

### EV499-V02 — Матрица event indices и provenance

**Поля:** situation_ref; event_refs; state_version; task_id; observer_id; valid_time; entity_refs; action_refs; relation_refs; time_indices; space_indices; causal_refs; goal_refs; source_refs; provenance_refs; claim_types; unknowns; conflicts; alternatives; boundary_events; update_type; update_reason; world_model_ref; memory_refs; consumer_refs; uncertainty; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-113/AL-423 and event records; no new canonical store or owner.

### EV499-V03 — История boundary cues и решений сегментации

**Поля:** situation_ref; event_refs; state_version; task_id; observer_id; valid_time; entity_refs; action_refs; relation_refs; time_indices; space_indices; causal_refs; goal_refs; source_refs; provenance_refs; claim_types; unknowns; conflicts; alternatives; boundary_events; update_type; update_reason; world_model_ref; memory_refs; consumer_refs; uncertainty; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-113/AL-423 and event records; no new canonical store or owner.

### EV499-V04 — Сравнение incremental update, split, merge и rebuild

**Поля:** situation_ref; event_refs; state_version; task_id; observer_id; valid_time; entity_refs; action_refs; relation_refs; time_indices; space_indices; causal_refs; goal_refs; source_refs; provenance_refs; claim_types; unknowns; conflicts; alternatives; boundary_events; update_type; update_reason; world_model_ref; memory_refs; consumer_refs; uncertainty; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-113/AL-423 and event records; no new canonical store or owner.

### EV499-V05 — Конфликты измерений времени, пространства и сущностей

**Поля:** situation_ref; event_refs; state_version; task_id; observer_id; valid_time; entity_refs; action_refs; relation_refs; time_indices; space_indices; causal_refs; goal_refs; source_refs; provenance_refs; claim_types; unknowns; conflicts; alternatives; boundary_events; update_type; update_reason; world_model_ref; memory_refs; consumer_refs; uncertainty; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-113/AL-423 and event records; no new canonical store or owner.

### EV499-V06 — Карта причинных и целевых гипотез

**Поля:** situation_ref; event_refs; state_version; task_id; observer_id; valid_time; entity_refs; action_refs; relation_refs; time_indices; space_indices; causal_refs; goal_refs; source_refs; provenance_refs; claim_types; unknowns; conflicts; alternatives; boundary_events; update_type; update_reason; world_model_ref; memory_refs; consumer_refs; uncertainty; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-113/AL-423 and event records; no new canonical store or owner.

### EV499-V07 — Состояние источников и межмодальных расхождений

**Поля:** situation_ref; event_refs; state_version; task_id; observer_id; valid_time; entity_refs; action_refs; relation_refs; time_indices; space_indices; causal_refs; goal_refs; source_refs; provenance_refs; claim_types; unknowns; conflicts; alternatives; boundary_events; update_type; update_reason; world_model_ref; memory_refs; consumer_refs; uncertainty; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-113/AL-423 and event records; no new canonical store or owner.

### EV499-V08 — Неизвестные, альтернативы и критические пробелы

**Поля:** situation_ref; event_refs; state_version; task_id; observer_id; valid_time; entity_refs; action_refs; relation_refs; time_indices; space_indices; causal_refs; goal_refs; source_refs; provenance_refs; claim_types; unknowns; conflicts; alternatives; boundary_events; update_type; update_reason; world_model_ref; memory_refs; consumer_refs; uncertainty; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-113/AL-423 and event records; no new canonical store or owner.

### EV499-V09 — Проверка соответствия AL-113 и World Model

**Поля:** situation_ref; event_refs; state_version; task_id; observer_id; valid_time; entity_refs; action_refs; relation_refs; time_indices; space_indices; causal_refs; goal_refs; source_refs; provenance_refs; claim_types; unknowns; conflicts; alternatives; boundary_events; update_type; update_reason; world_model_ref; memory_refs; consumer_refs; uncertainty; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-113/AL-423 and event records; no new canonical store or owner.

### EV499-V10 — Метрики качества и незавершённые сценарии

**Поля:** situation_ref; event_refs; state_version; task_id; observer_id; valid_time; entity_refs; action_refs; relation_refs; time_indices; space_indices; causal_refs; goal_refs; source_refs; provenance_refs; claim_types; unknowns; conflicts; alternatives; boundary_events; update_type; update_reason; world_model_ref; memory_refs; consumer_refs; uncertainty; verification_status; audit_ref.

**Режим:** read-only projection of existing AL-113/AL-423 and event records; no new canonical store or owner.