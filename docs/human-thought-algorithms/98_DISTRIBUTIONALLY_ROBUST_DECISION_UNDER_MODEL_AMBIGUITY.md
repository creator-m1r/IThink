# 98. Устойчивый выбор при неопределённости распределения и модели

**Статус:** L1; эксперименты и runtime-реализация не выполнены.  
**Связи:** 40, 41, 46, 54–58, 63, 66, 84–86, 90–94, 97, 99, 100.  
**Ограничение:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

Оценить решения, когда неизвестно не только будущее значение параметра, но и само вероятностное распределение, модель генерации данных или причинная структура. Алгоритм строит явное множество допустимых моделей/распределений и проверяет последствия решения по этому множеству.

Distributionally robust optimization (DRO) — один из возможных инструментов, но не универсальный ответ. Выбор worst-case критерия может быть чрезмерно консервативным, если ambiguity set слишком широк или не обоснован. Алгоритм обязан показывать, как результат зависит от построения этого множества.

## 2. Граница ответственности

- 63 оценивает калибровку уверенности; 98 анализирует решения при неопределённости вероятностной модели.
- 41 задаёт applicability envelope; 98 оценивает последствия выхода за envelope для выбора.
- 90 сохраняет эквивалентные причинные структуры; 98 не выбирает произвольный DAG, а оценивает решение по допустимым моделям.
- 40 выбирает действие для получения информации; 98 сравнивает текущие действия при ambiguity и может передать информационный вопрос в 40.
- 97 раскрывает tradeoffs; 98 исследует устойчивость выбранного варианта к неопределённости модели.
- 51/52 остаются обязательными gates для applicability, безопасности и выполнимости.

## 3. Термины

**Ambiguity set** — множество распределений или моделей, совместимых с доступными данными и допущениями. **Distributional robustness** — оценка решения по семейству распределений. **Worst-case expected loss** — максимальная ожидаемая потеря по ambiguity set. **Regret** — разница между потерей выбранного решения и лучшего решения при конкретной модели. **Model uncertainty** — неопределённость структуры/формы модели. **Parameter uncertainty** — неопределённость параметров при заданной структуре. **Distribution shift** — изменение распределения данных. Эти виды не взаимозаменяемы.

## 4. Входы и выходы

Вход: Decision Contract 97; alternatives; outcome/loss definitions; evidence and provenance; set of plausible models; parameter intervals/distributions; source-target shift reports 93–94; causal structure candidates 90; sample size/dependence; ambiguity-set construction; robustness radius/constraints; risk tolerance and authority.

Выход: Ambiguity Set Record; model-family registry; worst-case/expected/best-case outcomes; regret table; robustness frontier; stress-test scenarios; sensitivity to ambiguity-set design; conditions for model discrimination; abstention/deferral recommendation; no-action boundary.

## 5. Пошаговая процедура

1. Зафиксировать целевое решение, alternatives, outcome, horizon и loss/utility function из 97.
2. Разделить parameter uncertainty, measurement uncertainty, sampling uncertainty, structural uncertainty и distribution shift.
3. Зафиксировать, какие модели подтверждены, какие только допустимы, а какие включены как стресс-сценарии.
4. Для каждой модели сохранить assumptions, source, version, support и known limitations.
5. Сформировать ambiguity set только на основании данных, структурных ограничений, экспертных допущений с provenance или явно маркированных stress bounds.
6. Не расширять и не сужать ambiguity set ради желаемого победителя.
7. Проверить, что множество не пусто и содержит исходные модели, совместимые с наблюдениями.
8. Если ambiguity set построен на тех же предпосылках, которые требуется проверить, включить альтернативный model-misspecification scenario.
9. Разделить aleatoric variability внутри модели и epistemic uncertainty между моделями.
10. Рассчитать ожидаемые исходы для каждого действия в каждой модели, если распределения обоснованы.
11. Рассчитать best-case, nominal-case и worst-case loss, сохраняя различие между ними.
12. Рассчитать worst-case expected loss только при явной функции потерь и корректном множестве распределений.
13. Рассчитать minimax regret, если сравнение сожаления содержательно оправдано.
14. Не смешивать minimax loss, minimax regret, Bayesian expected utility и satisficing: это разные правила выбора.
15. Проверить, не определяется ли worst-case результат одним крайне маловероятным или искусственно добавленным сценарием.
16. Провести sensitivity к радиусу/форме ambiguity set, divergence metric, support constraints и доверительным ограничениям.
17. Сравнить робастный выбор с номинальным и Bayesian choices; записать цену консерватизма.
18. Проверить tail risk и распределение потерь, а не только математическое ожидание.
19. Проверить, не приводит ли worst-case criterion к бездействию с большим фактическим риском.
20. Для каждого выбора указать, какие модели/сценарии делают его предпочтительным или неприемлемым.
21. Если один вариант устойчив в пределах всего допустимого множества, пометить ROBUST_WITHIN_SET, не объявляя его универсально оптимальным.
22. Если выбор меняется между правдоподобными моделями, выдать CONDITIONAL_CHOICE и различающие предпосылки.
23. Если ambiguity set слишком широк для полезного вывода, вернуть UNDECIDABLE_WITH_CURRENT_MODEL_SET.
24. Сформировать список наблюдений/экспериментов, которые могут сузить множество моделей; передать их алгоритму 40/91.
25. Если доступна лишь частичная идентификация, сохранить интервалы и bounds.
26. Присвоить статус ROBUST_WITHIN_SET, MODEL_SENSITIVE, CONDITIONAL, PARTIALLY_IDENTIFIED, UNDECIDABLE или NOT_TESTED.
27. Никакой robustness certificate не отменяет safety, legality, authority и plan feasibility gates.

## 6. Инварианты и ошибки

- Robustness всегда относительно явно заданного ambiguity set.
- Worst-case не является синонимом правильного.
- Слишком широкий set может сделать решение тривиально консервативным.
- Слишком узкий set создаёт ложное чувство безопасности.
- Нельзя скрывать разницу между параметрической и структурной неопределённостью.
- Robust result не доказывает истинность модели и не гарантирует безопасность вне set.
- Риск бездействия включается в сравнение.

Ошибки: AMBIGUITY_SET_UNGROUNDED, MODEL_FAMILY_INCOMPLETE, BASELINE_MODEL_EXCLUDED, PARAMETER_STRUCTURE_CONFUSED, WORST_CASE_DOMINATED_BY_ARTIFACT, ROBUSTNESS_RADIUS_SENSITIVE, TAIL_RISK_OMITTED, INACTION_RISK_OMITTED, LOSS_FUNCTION_UNJUSTIFIED, ROBUSTNESS_OVERCLAIM.

Метрики: worst-case regret; nominal-to-robust loss gap; sensitivity to ambiguity set; coverage of plausible models; tail-loss coverage; false robustness certificate; decision stability; abstention quality.

## 7. План EXP

- EXP-98-01: одна истинная модель входит в корректный ambiguity set.
- EXP-98-02: истинная модель исключена из set — обнаружить invalid certificate.
- EXP-98-03: широкий ambiguity set вызывает консерватизм.
- EXP-98-04: узкий set создаёт ложную робастность.
- EXP-98-05: nominal optimum отличается от minimax optimum.
- EXP-98-06: minimax regret и worst-case loss дают разные решения.
- EXP-98-07: parameter uncertainty против structural uncertainty.
- EXP-98-08: sensitivity к radius/divergence metric.
- EXP-98-09: хвостовой риск при одинаковом среднем.
- EXP-98-10: риск бездействия выше риска ограниченного действия.
- EXP-98-11: решение зависит от неидентифицируемых причинных структур.
- EXP-98-12: end-to-end robust decision с воспроизводимым ambiguity set.

## 8. Критерий завершения

Ambiguity set имеет происхождение и проверяемые границы; исходные модели не исключены без причины; все варианты оценены по одним loss definitions; sensitivity и tail risk представлены; robustness ограничена set и assumptions.

## 9. Научные основания и ограничения

- Kuhn, D., Shafiee, S. & Wiesemann, W. (2025). *Distributionally robust optimization*. Acta Numerica 34, 579–804. https://doi.org/10.1017/S0962492924000084. Обзор ambiguity sets, worst-case distributions и связей DRO с regularization/robust learning.
- Delage, E. & Ye, Y. (2010). *Distributionally robust optimization under moment uncertainty with application to data-driven problems*. Operations Research 58(3), 595–612. https://doi.org/10.1287/opre.1090.0741.
- Wiesemann, W., Kuhn, D. & Sim, M. (2014). *Distributionally robust convex optimization*. Operations Research 62(6), 1358–1376. https://doi.org/10.1287/opre.2014.1314.

DRO conclusions depend on ambiguity set, loss, data and assumptions. EXP-98-01–12 не выполнялись; L1.

## 10. История изменений

- 1.0 — 2026-12-15: устойчивый выбор при model/distribution ambiguity отделён от confidence calibration 63 и information acquisition 40.
