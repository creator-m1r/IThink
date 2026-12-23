# Research 99 — Эпистемические границы, неизвестные неизвестные и оценка покрытия моделей

**Назначение:** научные основания AL-511. Исследования поддерживают отдельные методологические различия; они не доказывают, что предложенный протокол обнаружит все неизвестные неизвестные или обеспечит универсальную полноту знаний.

## 1. Библиография

1. **Lakkaraju, Kamar, Caruana & Horvitz (2017). Identifying Unknown Unknowns in the Open World: Representations and Policies for Guided Exploration. AAAI.** https://doi.org/10.1609/aaai.v31i1.10821  
   Релевантность: высокоуверенные ошибки и неизвестные неизвестные при несовпадении данных разработки с открытым миром; метод требует внешней oracle feedback и не гарантирует универсальное обнаружение.

2. **Wiśniewski, Potoniec, Ławrynowicz & Keet (2019). Analysis of Ontology Competency Questions and their formalizations in SPARQL-OWL. Journal of Web Semantics, 59, 100534.** https://doi.org/10.1016/j.websem.2019.100534  
   Релевантность: competency questions как операциональные требования к тому, какие вопросы онтология должна поддерживать; формализация и покрытие вопросов не равны истинности ответа.

3. **National Academies of Sciences, Engineering, and Medicine (2022). Ontologies in the Behavioral Sciences: Accelerating Research and the Spread of Knowledge. Chapter 7 — Evaluation.** https://doi.org/10.17226/26464  
   Релевантность: различие verification, validation, completeness, accuracy, consistency и usefulness; качество зависит от intended use.

4. **Lazer et al. (2014). The Parable of Google Flu: Traps in Big Data Analysis. Science, 343(6176), 1203–1205.** https://doi.org/10.1126/science.1248506  
   Релевантность: высокое качество подгонки/доступность больших данных не исключают смещения, деградацию внешней валидности и систематические ошибки.

5. **Testing for ontological errors in probabilistic forecasting models of natural systems (2014).** https://doi.org/10.1073/pnas.1410183111  
   Релевантность: проверка вероятностных моделей может выявлять ошибки онтологических предпосылок и неполноту представления неопределённости; тест зависит от выбранных наблюдений и модели.

6. **Gelman, Meng & Stern (1996). Posterior Predictive Assessment of Model Fitness via Realized Discrepancies. Statistica Sinica, 6, 733–760.** https://www3.stat.sinica.edu.tw/statistica/j6n4/j6n41/j6n41.htm  
   Релевантность: модельная критика через discrepancy measures; выбор статистики проверки ограничивает то, какие несоответствия могут быть обнаружены.

7. **Calibrated Model Criticism Using Split Predictive Checks (2026).** https://doi.org/10.1080/01621459.2026.2649585  
   Релевантность: современные ограничения posterior predictive checks, включая повторное использование данных и разрыв между self-consistency и generalization.

8. **Ernala et al. (2019). Methodological Gaps in Predicting Mental Health States from Social Media: Triangulating Diagnostic Signals. CHI.** https://doi.org/10.1145/3290605.3300364  
   Релевантность: proxy signals и внутренняя валидность могут не переноситься на целевую популяцию из-за sampling bias и construct validity.

9. **Monfardini, Salamon & Barcellos (2023). Use of Competency Questions in Ontology Engineering: a Survey.** https://doi.org/10.1007/978-3-031-47262-6_3  
   Релевантность: competency questions помогают определять scope и оценивать концептуализацию, но практика их формулирования и управления сама создаёт методологические трудности.

10. **Wilson et al. (2023). A conceptual model for ontology quality assessment: A systematic review. Semantic Web.** https://doi.org/10.3233/SW-233393  
    Релевантность: functional completeness относительно контекста использования и требований; completeness не является абсолютным свойством онтологии вне intended use.

## 2. Синтез

### S99-01 — Unknown unknowns зависят от границ наблюдения
Работа Lakkaraju et al. показывает конкретный класс unknown unknowns, возникающих из систематического несовпадения данных обучения и реальных случаев. Подход использует oracle feedback; его нельзя трактовать как общий алгоритм обнаружения всего неизвестного. Для IThink это основание явно фиксировать мониторинговую область, внешние проверки и остаточные слепые зоны.

### S99-02 — Coverage требует operational questions
Competency questions делают требования к представлению проверяемыми: какие вопросы система должна уметь поддерживать. Однако полный ответ на конечный список вопросов не доказывает, что список достаточен, ответы истинны или модель пригодна для других задач. AL-511 поэтому привязывает покрытие к ECC и intended use.

### S99-03 — Verification и validation различаются
Проверка того, что представление построено по спецификации, не равна подтверждению, что оно корректно моделирует внешний объект. Практическая полезность также отдельна. AL-511 разделяет структурное соответствие, evidence, независимую валидацию и operational fitness.

### S99-04 — Model criticism зависит от выбранных discrepancies
Predictive checks могут выявлять несоответствия по выбранным характеристикам, но self-consistency на данных, использованных при построении модели, не гарантирует внешнее обобщение. Поэтому требуются held-out, independent и domain-specific challenges, а также явные ограничения обнаружительной способности.

### S99-05 — Proxy validity и population shift
Модель может показывать внутреннюю валидность, но проваливаться на целевой популяции. Покрытие нельзя переносить между популяциями, временными периодами, измерительными системами или конструкциями без соответствующих свидетельств.

### S99-06 — Completeness всегда функциональна
Оценка полноты осмысленна только относительно определённого набора задач и вопросов. Для открытого мира остаётся остаточная неизвестность; корректный результат — ограниченное boundary statement, а не универсальная декларация полноты.

## 3. Ограничения

1. Unknown-unknown discovery paper исследует ограниченную постановку, а не универсальную когнитивную способность.
2. Competency questions проверяют покрытие заявленных функций, но не полноту множества требований.
3. Posterior predictive checks не доказывают корректность генеративной онтологии и не гарантируют внешнюю валидность.
4. Большая выборка и высокий predictive score не устраняют construct validity, selection bias и distribution shift.
5. Внешняя проверка может быть недоступна, дорога, неэтична или запрещена; отсутствие такой проверки остаётся ограничением, а не поводом обходить полномочия.
6. AL-511 — архитектурная гипотеза; нужны отдельные испытания на реальных задачах и независимая оценка.

## 4. Архитектурное применение

- AL-234: формирует вопросы и реестр пробелов; AL-511 использует его выход, не создавая второй реестр.
- AL-107: владеет IgnoranceMap и epistemic risk; AL-511 использует её coverage limitations.
- AL-035: владеет self-monitoring и capability diagnostics.
- AL-041: владеет model adequacy evaluation.
- AL-087: владеет assurance case и review/acceptance governance.
- AL-123/052: владеют различающими проверками и acquisition planning.
- AL-237: владеет budget and stopping.
- AL-511: формирует bounded coverage contract, собирает owner receipts и выпускает scoped boundary statement.
