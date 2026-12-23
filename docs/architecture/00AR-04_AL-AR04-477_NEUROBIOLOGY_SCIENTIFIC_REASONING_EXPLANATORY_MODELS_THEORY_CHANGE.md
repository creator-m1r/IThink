# AL-AR04-477 — Нейробиология научного мышления, построения объяснений и пересмотра теорий

**Версия:** 1.0. **Статус:** documentary evidence supplement L1; runtime implementation не заявляется.  
**Назначение:** специфицировать исследовательские процедуры анализа научного мышления: от определения объясняемого явления и построения пространства гипотез до механистического объяснения, рискованных предсказаний, сравнения теорий и пересмотра при аномалиях.  
**Нормативная константа:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Архитектурная граница

AL-477 не создаёт отдельный scientific reasoning agent, theory engine, explanation database, научную память, causal engine или новый World Model. Он документирует доказательства и критерии, которыми пользуются существующие компетенции единого разума.

Канонические владельцы:
- **AL-073** — единая Cognitive Identity и runtime;
- **AL-423** — единственная canonical World Model;
- **AL-095/100** — причинные модели, причинные связи и пересмотр на основе prediction error;
- **AL-247** — внутренние модели, предсказания, rollouts и counterfactual simulation;
- **AL-248/249/250** — причинный экспериментальный дизайн, перенос механизмов и проверка переносимости;
- **AL-427** — выбор решений;
- **AL-435** — confidence, metacognition и epistemic status;
- **AL-436/437** — семантическая интеграция, абстракция и обобщение;
- **AL-441** — исполнительный контроль, цели и мониторинг;
- **AL-214** — обучение и перенос;
- **AL-182/183** — provenance и event lineage;
- **AL-074/023/177/178/245** — память, эпизоды, консолидация и реконструкция;
- **AL-246/439/440** — внимание и рабочая память.

## 2. Главная исследовательская проблема

Научное мышление не сводится к накоплению наблюдений или поиску статистических совпадений. Оно требует определить, что именно объясняется, предложить возможные причины, сравнить альтернативные модели, вывести различающие предсказания и проверить, выдерживает ли объяснение новые данные.

Критически важно разделять prediction, causal inference и explanation. Статистическая информация может быть достаточной для предсказания или диагностики, но причинные выводы требуют дополнительных предпосылок и подходящих данных. <Cite refs={["turn323611search7","turn323611search8"]}/>

Механистическое объяснение должно показывать, как компоненты, операции и их организация производят исследуемое явление; простая ссылка на корреляцию или область мозга этого не обеспечивает. <Cite refs={["turn323611search0","turn323611search1","turn323611search4"]}/>

## 3. Различия, обязательные для IThink

| Понятие | Что означает | Что не доказывает |
|---|---|---|
| Observation | зарегистрированное наблюдение/измерение | причину явления |
| Description | структурированное описание явления | почему оно возникло |
| Prediction | ожидаемый результат при заданных условиях | механизм |
| Correlation | статистическую совместную изменчивость | причинное направление |
| Causal inference | вывод о причинной структуре при заданных допущениях | полный механизм |
| Mechanism | компоненты, операции и организация, производящие эффект | универсальность вне границ |
| Explanation | ответ на определённый вопрос «почему/как» | истинность без проверки |
| Theory | связанная система понятий, механизмов и предсказаний | подтверждение каждого элемента |
| Law / regularity | устойчивое отношение в определённой области | безусловную универсальность |
| Hypothesis | проверяемый кандидат объяснения | доказанность |
| Model fit | соответствие модели данным | причинную идентифицируемость |
| Replication | воспроизведение результата | истинность всей теории |

## 4. Исследовательские основания

### 4.1 Причинность и механизм

Обзор Ross и Bassett подчёркивает неоднозначность термина «механизм» в нейронауке и необходимость различать значения причинного объяснения. Поэтому AL-477 требует указывать, какой именно механизм предполагается, а не использовать термин как риторический ярлык. <Cite refs={["turn323611search0"]}/>

Механистическое объяснение включает компоненты, их активности и организацию в пространстве и времени. Это отличает объяснение от описания корреляций или простого предсказания. <Cite refs={["turn323611search1","turn323611search4"]}/>

### 4.2 Генерация новых гипотез

Fresco и Elber-Dorozko рассматривают проблему генерации новых гипотез в рамках predictive processing: обновление распределения по имеющимся гипотезам не объясняет автоматически, как появляются новые гипотезы и представления. Это отдельная исследовательская задача. <Cite refs={["turn544950search8","turn544950search10"]}/>

### 4.3 Эмпирические границы predictive processing

Обзор Hodson и коллег оценивает эмпирическую поддержку predictive coding как ограниченную/умеренную и подчёркивает необходимость сравнивать active inference с альтернативными моделями. Следовательно, IThink не должен объявлять predictive processing доказанным универсальным механизмом мозга. <Cite refs={["turn544950search1","turn544950search14"]}/>

Критический обзор Bayesian brain 2025 года также предупреждает о риске превращения гибкой теоретической рамки в трудноопровержимое объяснение. <Cite refs={["turn544950search5","turn544950search18"]}/>

### 4.4 Причинные альтернативы и абдукция

Причинный вывод требует учитывать несколько структур, совместимых с одними и теми же наблюдаемыми данными. Лучшее объяснение не становится дедуктивно доказанным: качество абдукции зависит от альтернатив, независимости данных, допущений и различающих следствий. <Cite refs={["turn323611search7","turn544950search3"]}/>

### 4.5 Вычислительная модель и объяснение

Современная методология различает предсказательные вычислительные модели и модели, которые действительно объясняют механизм. Для объяснительной претензии необходимо указать, какие критерии объяснения выполнены и как связаны уровни вычисления, алгоритма и реализации. <Cite refs={["turn323611search5","turn323611search6","turn323611search4"]}/>

## 5. Обязательная схема анализа научной теории

1. Explanandum: точное явление, границы и масштаб.
2. Наблюдения: данные, методы, единицы и происхождение.
3. Операциональные определения и измерительная валидность.
4. Базовые, нулевые и альтернативные гипотезы.
5. Причинные графы и явные допущения.
6. Предполагаемые механизмы, компоненты и промежуточные звенья.
7. Уровни анализа и связи между ними.
8. Выводимые новые и рискованные предсказания.
9. Контрфактические и интервенционные следствия.
10. Критерии опровержения и пересмотра.
11. Сравнение на общих и независимых данных.
12. Boundary conditions, scope и переносимость.
13. Отрицательные результаты, аномалии и репликации.
14. Неопределённость, provenance и история версий.
15. Передача в соответствующие canonical owners.

## 6. Тридцать шесть алгоритмов анализа доказательств

Каждый алгоритм является документальной процедурой анализа публикаций, моделей и архитектурных гипотез. Он не учреждает самостоятельную runtime-компетенцию.

### AL477.01 — Определить explanandum

Зафиксировать, какое явление требуется объяснить: границы, условия, единицы анализа, временной масштаб и наблюдаемые характеристики; не подменять вопрос объяснением другого явления.

### AL477.02 — Разделить описание, предсказание и объяснение

Определять, описывает ли модель данные, предсказывает новые наблюдения или раскрывает, почему/как возникает явление; один успех не доказывает остальные.

### AL477.03 — Классифицировать тип объяснения

Различать причинное, механистическое, функциональное, вычислительное, математическое, историческое и унифицирующее объяснения; фиксировать критерий применимости.

### AL477.04 — Выделить структуру наблюдений

Отделить первичные наблюдения, измерения, производные показатели, интерпретации и выводы; сохранять единицы, точность, условия и provenance.

### AL477.05 — Оценить качество данных

Проверить измерительную валидность, выборку, пропуски, смещения, шум, селекцию и альтернативные источники данных.

### AL477.06 — Построить пространство гипотез

Сформировать несколько содержательно различных объяснений, включая базовую модель, альтернативы и нулевую/отрицательную гипотезу; не ограничиваться первой правдоподобной версией.

### AL477.07 — Разделить генерацию и оценку гипотез

Фиксировать происхождение кандидата отдельно от его доказательной поддержки; способ появления гипотезы не определяет её истинность.

### AL477.08 — Проверить абдуктивный вывод

Оценить объяснительную полноту, независимость предпосылок, альтернативы, предсказательную силу, простоту без потери механизма и риск подгонки.

### AL477.09 — Построить причинную структуру

Описать переменные, предполагаемые направления влияния, общие причины, посредники, коллайдеры, обратные связи и временные отношения.

### AL477.10 — Отделить корреляцию от причинности

Определить, какие причинные структуры совместимы с наблюдаемой статистикой и какие данные/допущения различают их.

### AL477.11 — Различить наблюдение и вмешательство

Сопоставить observational evidence и interventional evidence; указать, какие причинные выводы допустимы при каждом дизайне.

### AL477.12 — Формализовать механизм

Описать компоненты, операции/активности, организацию, пространственные и временные ограничения, через которые возникает explanandum.

### AL477.13 — Проверить промежуточные звенья

Не перескакивать от причины к эффекту: указать посредующие процессы и измеримые переходы, либо явно обозначить неизвестный механизм.

### AL477.14 — Связать уровни объяснения

Разделять вычислительный/функциональный вопрос, алгоритмическое преобразование и физическую реализацию; показывать связи между уровнями без смешения.

### AL477.15 — Различить механизм и ярлык

Не считать названием области мозга, нейронной корреляцией, вычислительной метафорой или перечнем условий завершённым механизмом.

### AL477.16 — Построить конкурирующие причинные модели

Сравнить альтернативные графы/механизмы, которые объясняют одни наблюдения, но дают разные интервенционные или контрфактические прогнозы.

### AL477.17 — Сформулировать контрфактические следствия

Определить, что должно было бы измениться, если бы предполагаемая причина, компонент или условие отсутствовали/изменились.

### AL477.18 — Вывести новые предсказания

Получить следствия, не использованные при первоначальной подгонке модели; зафиксировать условия, измерения и критерии успеха.

### AL477.19 — Выделить рискованные предсказания

Найти наблюдения, которые маловероятны при конкурирующих объяснениях и потому способны различить их; избегать тривиальных подтверждений.

### AL477.20 — Операционализировать опровержение

Заранее определить результаты, несовместимые с гипотезой, и условия, при которых пересмотр обязателен.

### AL477.21 — Сравнить модели на общих данных

Использовать одинаковые данные, критерии, базовые модели и контроль сложности; учитывать неопределённость и out-of-sample performance.

### AL477.22 — Разделить fit и explanation

Высокое соответствие данным не считать доказательством механизма; проверять идентифицируемость, альтернативные модели и новые следствия.

### AL477.23 — Оценить сложность и простоту

Учитывать число допущений и параметров, но не поощрять упрощение, которое удаляет причинные звенья, область применимости или важные различия.

### AL477.24 — Проверить scope и boundary conditions

Указать популяции, режимы, масштабы, среды и условия, в которых объяснение должно работать; определить границы экстраполяции.

### AL477.25 — Отличить закон от регулярности

Проверить устойчивость, инвариантность, механизм, граничные условия и контрпримеры; частую корреляцию не объявлять законом.

### AL477.26 — Проверить переносимость объяснения

Различить перенос абстрактной структуры, параметров и конкретного механизма; проверить соответствие причинных ролей в новой области.

### AL477.27 — Оценить иерархические и многоуровневые объяснения

Установить, какие процессы относятся к молекулярному, клеточному, сетевому, когнитивному, поведенческому и средовому уровням, не сводя один уровень к другому без аргумента.

### AL477.28 — Критически оценить predictive processing

Отделить эмпирические результаты от широкой теоретической рамки; требовать сравнения с альтернативными моделями и специфических проверяемых предсказаний.

### AL477.29 — Проверить генерацию новых гипотез

Исследовать, как новые переменные, механизмы и модели становятся доступными; не считать обновление вероятностей готовым объяснением возникновения новых гипотез.

### AL477.30 — Проверить reverse inference

Оценить специфичность нейронного признака, базовую вероятность когнитивного процесса и конкурирующие объяснения; выводить процесс из активации только при достаточной диагностичности.

### AL477.31 — Проверить циркулярность и псевдомеханизм

Выявить круговые определения, переименование явления, скрытые предпосылки и объяснения, в которых explanans повторяет explanandum.

### AL477.32 — Оценить качество доказательств

Разделить первичные эксперименты, репликации, обзоры, теоретические аргументы и моделирование; учитывать независимость источников и систематические ошибки.

### AL477.33 — Вести отрицательные и аномальные результаты

Сохранять неудачные предсказания, нулевые результаты, исключения и конфликтующие данные; не удалять их ради гладкой теории.

### AL477.34 — Формализовать пересмотр теории

Определить, какие компоненты гипотезы/модели пересматриваются, какие данные вызвали изменение, какие предсказания изменились и какие версии остаются.

### AL477.35 — Проверить воспроизводимость и коммуникацию

Обеспечить возможность восстановить ход вывода из данных, методов, кода/модели, предпосылок и версий; ясно сообщать неопределённость и ограничения.

### AL477.36 — Построить интегральный аудит объяснения

Проверить связность данных, explanandum, гипотез, причинной структуры, механизма, предсказаний, контрфактов, проверок, альтернатив, provenance и owner boundaries.

## 7. Передача существующим владельцам

| Владелец | Предмет передачи |
|---|---|
| AL-095/100 | причинные структуры, причинные связи, prediction-error-based revision |
| AL-247 | внутренние модели, предсказания, rollouts and counterfactuals |
| AL-248/249/250 | причинный экспериментальный дизайн, перенос механизмов и проверка переносимости |
| AL-423 | только валидированные изменения единственной World Model |
| AL-435 | epistemic status, confidence calibration, uncertainty |
| AL-436/437 | смысл, семантическая интеграция, категории и абстракции |
| AL-441 | цели, координация, мониторинг и контроль процесса |
| AL-214 | обучение, закрепление и перенос |
| AL-182/183 | provenance, история версий, происхождение доказательств |
| AL-074/023/177/178/245 | память, эпизоды, консолидация и реконструкция |
| AL-427 | выбор действия после проверки и в пределах полномочий |

## 8. Восемьдесят восемь инвариантов

1. AL-477 является documentary evidence supplement; он не создаёт новый runtime owner.
2. Единая Cognitive Identity и runtime остаются у AL-073.
3. AL-423 остаётся единственной canonical World Model.
4. AL-095/100 сохраняют причинные модели, причинные связи и пересмотр на основе prediction error.
5. AL-247 сохраняет внутренние модели, предсказания, rollouts и counterfactual simulation.
6. AL-248/249/250 сохраняют причинный экспериментальный дизайн и перенос механизмов.
7. AL-427 сохраняет выбор решений.
8. AL-435 сохраняет confidence, metacognition и epistemic status.
9. AL-436 сохраняет семантическую интеграцию и понимание.
10. AL-437 сохраняет абстракцию, категории и обобщение.
11. AL-441 сохраняет исполнительный контроль, цели и мониторинг.
12. AL-214 сохраняет обучение и перенос.
13. AL-182/183 сохраняют provenance и event lineage.
14. AL-074/023/177/178/245 сохраняют память, эпизоды, консолидацию и реконструкцию.
15. AL-246/439/440 сохраняют внимание и рабочую память.
16. AL-477 не учреждает отдельный scientific reasoning agent, theory engine или explanation database.
17. Описание, предсказание и объяснение являются разными целями оценки.
18. Предсказательная точность не доказывает причинную структуру.
19. Корреляция сама по себе не устанавливает причинность.
20. Одна наблюдаемая статистика может быть совместима с несколькими причинными моделями.
21. Причинный вывод требует явных допущений и идентифицирующих данных.
22. Наблюдательные и интервенционные данные имеют разные возможности причинного вывода.
23. Контрфактические выводы зависят от структуры модели и допущений.
24. Explanandum должен быть определён до оценки качества объяснения.
25. Измерение не тождественно интерпретации измерения.
26. Первичные данные отделяются от производных показателей и теоретических выводов.
27. Происхождение гипотезы не определяет её доказательную силу.
28. Генерация гипотез и оценка гипотез — раздельные аналитические операции.
29. Пространство гипотез включает альтернативы, а не только предпочитаемую версию.
30. Нулевая/базовая модель необходима там, где она содержательно определена.
31. Абдукция не является дедуктивным доказательством истинности лучшего объяснения.
32. Лучшее из рассмотренных объяснений не обязательно истинно или полно.
33. Объяснительная оценка должна учитывать альтернативы и независимость свидетельств.
34. Механистическое объяснение указывает компоненты, операции и организацию.
35. Перечень компонентов без взаимодействий не является полным описанием механизма.
36. Нейронная корреляция сама по себе не является нейронным механизмом.
37. Название области мозга не является объяснением когнитивной функции.
38. Вычислительная модель должна показать, что именно она объясняет и какие критерии выполняет.
39. Функциональное объяснение не должно подменяться неуказанной причинной историей.
40. Уровни computational, algorithmic and implementation не смешиваются.
41. Связь уровней требует явных отображений и допущений.
42. Неизвестные промежуточные звенья маркируются как неизвестные.
43. Псевдомеханизм и круговое объяснение должны быть выявляемыми классами ошибок.
44. Причинная модель должна учитывать возможные общие причины и confounding.
45. Медиаторы и коллайдеры не интерпретируются как обычные независимые причины.
46. Обратные связи и временная структура должны быть явно представлены.
47. Конкурирующие графы сравниваются по различающим их предсказаниям.
48. Интервенционные предсказания предпочтительны для проверки причинных различий, если дизайн этически и практически допустим.
49. Контрфактическое предсказание должно указывать изменяемый фактор и сохраняемые условия.
50. Новые предсказания должны отличаться от данных, использованных для первоначальной подгонки.
51. Рискованные предсказания должны иметь заранее заданный критерий различения моделей.
52. Опровержение не сводится к единичному несоответствию без проверки измерений и вспомогательных допущений.
53. Защитные вспомогательные допущения не должны бесконечно спасать теорию от любого результата.
54. Сравнение моделей использует сопоставимые данные и базовые условия.
55. Out-of-sample performance не равна механистическому пониманию.
56. Высокий fit не исключает overfitting или observational equivalence.
57. Сложность модели учитывается, но не ценой потери существенного механизма.
58. Простота не означает механическое сокращение количества деталей.
59. Область применимости и boundary conditions являются частью объяснения.
60. Экстраполяция за границы данных маркируется как гипотеза.
61. Регулярность не становится законом без устойчивости и достаточного обоснования.
62. Закон не обязан быть универсальным вне указанных условий.
63. Перенос объяснения требует соответствия структурных/причинных ролей.
64. Поверхностное сходство не доказывает перенос механизма.
65. Многоуровневое объяснение не предполагает, что один уровень автоматически редуцирует другой.
66. Межуровневые связи должны быть проверяемыми, а не метафорическими.
67. Predictive processing и active inference не принимаются как универсально доказанная теория.
68. Эмпирическая поддержка predictive processing описывается с учётом альтернативных моделей и ограничений.
69. Обновление вероятностей не объясняет автоматически генерацию новых гипотез.
70. Новая гипотеза может требовать новых переменных и представлений, не выводимых простой перенастройкой прежнего набора.
71. Reverse inference зависит от специфичности наблюдаемого признака и базовой вероятности процесса.
72. Распределённая активность не позволяет автоматически локализовать единичную когнитивную функцию.
73. Независимые репликации не подменяются несколькими статьями из одной исследовательской группы.
74. Обзоры и метаанализы не считаются первичными экспериментами.
75. Нулевые и противоречивые результаты сохраняются.
76. Отсутствие найденного эффекта не доказывает абсолютное отсутствие механизма.
77. Изменение теории сопровождается версионностью и provenance.
78. Пересмотр модели не должен незаметно переписывать исходные наблюдения.
79. Предсказания и критерии проверки фиксируются до просмотра результата там, где возможно.
80. Результат проверки оценивается независимо от предпочтения к теории.
81. Уверенность AL-435 не повышается только из-за объяснительной элегантности.
82. Объяснение не даёт разрешения на реальное действие; AL-417 сохраняет action authorization.
83. Все экспериментальные планы требуют отдельного этического и практического разрешения.
84. Нейробиологические корреляты не переносятся автоматически на цифровую архитектуру.
85. Сценарии обзора остаются NOT_STARTED до фактического выполнения.
86. Read-only evidence views не меняют World Model, память, цели или решения.
87. Документальная проверка файлов не доказывает причинную истинность теории.
88. Не запускать CI/GitHub Actions в рамках данного этапа.

## 9. Десять read-only evidence views

Эти представления предназначены только для аудита литературы, моделей и архитектурных границ. Они не являются новыми реестрами runtime и не меняют каноническое состояние.

### EV477-V01 — Explanandum and explanation type

Границы явления, вопрос исследования, различия описания, прогноза, причинного и механистического объяснения.

**Режим:** read-only evidence review; не меняет память, World Model, убеждения, цели или решения.

### EV477-V02 — Evidence and provenance

Первичные данные, измерения, преобразования, источники, выборки, ограничения и event lineage.

**Режим:** read-only evidence review; не меняет память, World Model, убеждения, цели или решения.

### EV477-V03 — Hypothesis space and abduction

Кандидаты, альтернативы, нулевая модель, происхождение гипотез и критерии explanatory inference.

**Режим:** read-only evidence review; не меняет память, World Model, убеждения, цели или решения.

### EV477-V04 — Causal structures and interventions

Причинные графы, confounding, mediators, colliders, feedback, observation/intervention distinction.

**Режим:** read-only evidence review; не меняет память, World Model, убеждения, цели или решения.

### EV477-V05 — Mechanistic organization and levels

Components, activities, organization, spatial-temporal constraints, computational/algorithmic/implementation mapping.

**Режим:** read-only evidence review; не меняет память, World Model, убеждения, цели или решения.

### EV477-V06 — Predictions and counterfactuals

Новые, рискованные и контрфактические предсказания; различающие наблюдения и опровержимость.

**Режим:** read-only evidence review; не меняет память, World Model, убеждения, цели или решения.

### EV477-V07 — Model comparison and scope

Fit, generalization, complexity, identifiability, boundary conditions and transfer.

**Режим:** read-only evidence review; не меняет память, World Model, убеждения, цели или решения.

### EV477-V08 — Neural evidence and reverse inference

Neural correlates, causal boundaries, mechanistic claims, reverse inference and methodological limits.

**Режим:** read-only evidence review; не меняет память, World Model, убеждения, цели или решения.

### EV477-V09 — Theory revision and uncertainty

Anomalies, negative results, replication, confidence calibration, versioning and provenance.

**Режим:** read-only evidence review; не меняет память, World Model, убеждения, цели или решения.

### EV477-V10 — Canonical owner audit

Read-only mapping to AL-095/100/247/248/249/250/423/427/435/436/437/441/214/182/183/073.

**Режим:** read-only evidence review; не меняет память, World Model, убеждения, цели или решения.

## 10. Критерии документальной зрелости L1

- 36 алгоритмов AL477.01–AL477.36.
- 88 инвариантов.
- 10 read-only evidence views.
- EXP-390: 96 уникальных сценариев T390-001–T390-096, восемь групп по 12; все NOT_STARTED.
- Research 65: 16 библиографических записей и 3 синтеза.
- Все перечисленные canonical owners сохранены.
- Не создаются scientific reasoning agent, theory engine, explanation database или новый causal engine.
- Нет runtime, SQL, эмпирических экспериментов, клинических процедур, neural recordings/stimulation, CI или GitHub Actions.
- Структурные проверки не доказывают истинность причинной теории или эффективность IThink.


## AL-515 interface contract — scientific explanation adequacy

AL-477 remains owner of scientific reasoning, explanation-family analysis, hypothesis comparison, mechanistic/causal model review, empirical fit, falsification, theory revision and scientific explanatory limits. AL-515 consumes AL-477 review receipts to assemble the explanation contract and check obligation coverage, provenance, scope, omissions and reconstructibility. It does not create a second scientific reasoning or theory-evaluation engine. AL-477 determines whether scientific claims and explanatory models meet the relevant scientific norms; AL-515 checks that a particular explanation package faithfully presents those results and limitations for its declared use. A completed AL-515 dossier cannot upgrade a hypothesis or model to established scientific truth.


## AL-516 interface — scientific explanation order

AL-516 consumes AL-477/domain-reviewed explanation-mode and theory-comparison receipts. It MUST keep empirical support, model assumptions, explanatory mechanism, prediction, contrast and unresolved anomalies distinguishable. A preferred pedagogical order cannot upgrade a hypothesis or theory into an established fact.


## AL-519 interface — scientific reasoning and theory revision

AL-477 retains authority for scientific/mechanistic model validity and theory-change review. AL-519 coordinates question framing, competing hypothesis sets, prediction derivation, discriminating test design and evidence dossiers, then requests AL-477 review for mechanism and model claims. Failed predictions trigger explicit audit of hypothesis, auxiliary assumptions, measurement and execution; no unbounded ad hoc rescue is permitted.


## AL-520 interface — theory and scientific model review

AL-477 retains scientific reasoning, mechanistic model validity and theory-change review. AL-520 provides the cross-study evidence body, study-dependence map, heterogeneity analysis, contradiction register and robustness results. AL-477 determines whether scientific/mechanistic model implications are warranted; pooled estimates do not bypass model assumptions or domain review.


## AL-521 interface — theory conflict and mechanistic review

AL-477 retains scientific/mechanistic model validity and theory-change review. AL-521 detects incompatibilities among model assertions, assumptions, predictions and observations, and localizes the shared comparison scope. AL-477 evaluates model implications; a conflict episode or four-valued state does not establish a theory's falsity.


## AL-522 interface — mechanism and theory validity

AL-477 retains scientific/mechanistic model validity and theory review. AL-522 provides traceable mechanism representations, intermediate signatures, causal graphs and competing structural models. AL-477 evaluates explanatory adequacy and scientific validity; mechanistic narrative plausibility alone is insufficient.


## AL-523 interface — dynamic mechanism validity

AL-477 reviews whether dynamic mechanisms, transition laws, feedback, constraints and model revisions are scientifically adequate. AL-523 supplies time-indexed mechanism trajectories and validation evidence; predictive fit alone does not establish a correct mechanism.


## AL-524 interface — attention to model-relevant evidence

AL-524 uses scientific model uncertainty, mechanism-specific gaps and evidence needs to allocate acquisition effort. AL-477 retains scientific/mechanistic model validity and theory review. Information acquisition may reveal model inadequacy but does not independently revise or validate a theory.


## AL-525 interface — scientific memory and model abstraction

AL-525 may consolidate episodes into candidate concepts, rules and procedures with full lineage, counterexamples and scope. AL-477 retains scientific/mechanistic model validity and theory review. Biological memory research informs functional distinctions but does not establish that IThink reproduces neural mechanisms.


## AL-526 interface — scientific and mechanistic review of plans

AL-526 may use scientific models to evaluate plan feasibility and consequences. AL-477 retains scientific/mechanistic validity and theory review. A coherent plan or brain-inspired control analogy is not proof of biological equivalence, scientific correctness or operational safety.


## AL-526 interface — scientific and mechanistic review of plans

AL-526 may use scientific models to evaluate plan feasibility and consequences. AL-477 retains scientific/mechanistic validity and theory review. A coherent plan or brain-inspired control analogy is not proof of biological equivalence, scientific correctness or operational safety.


## AL-527 interface — scientific validity of decision models

AL-527 may use scientific models to predict consequences, but AL-477 retains scientific and mechanistic validity review. Formal decision-analysis methods and behavioral findings have domain limits; they do not prove a universal model of human judgment or normative correctness.


## AL-527 interface — scientific validity of decision models

AL-527 may use scientific models to predict consequences, but AL-477 retains scientific and mechanistic validity review. Formal decision-analysis methods and behavioral findings have domain limits; they do not prove a universal model of human judgment or normative correctness.


## AL-528 interface — scientific validity of learning revisions

AL-528 proposes scientific and mechanistic revisions with explicit evidence and scope; AL-477 retains scientific reasoning, mechanism validity and theory-change governance. Findings from human learning and neural plasticity research motivate design hypotheses but do not establish an artificial mind's learning mechanism.


## AL-528 interface — scientific validity of learning revisions

AL-528 proposes scientific and mechanistic revisions with explicit evidence and scope; AL-477 retains scientific reasoning, mechanism validity and theory-change governance. Findings from human learning and neural plasticity research motivate design hypotheses but do not establish an artificial mind's learning mechanism.


## AL-529 interface — scientific interpretation of skill learning

AL-529 may use human cognitive/motor learning and computational skill-acquisition theories as evidence-informed design sources. AL-477 retains scientific interpretation and theory validity. Biological learning stages are not presumed to map one-to-one onto software architecture; analogies remain labeled as such.


## AL-530 interface — scientific validity of representation theories

AL-530 provides explicit claims and formal assumptions about symbols, vectors, compositionality and grounding for AL-477 review. AL-477 retains scientific theory evaluation and change governance. A proposed hybrid representation is not elevated to established cognitive theory by architectural adoption.
