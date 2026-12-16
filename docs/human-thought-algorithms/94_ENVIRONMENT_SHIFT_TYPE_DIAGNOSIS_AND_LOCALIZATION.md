# 94. Диагностика типа сдвига среды и локализация изменившегося механизма

**Статус:** L1; испытания и runtime-реализация IThink не заявляются.  
**Связи:** 41, 43, 46–48, 54–58, 73–76, 86, 89–93.  
**Нормативное ограничение:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

Определить, какой именно тип различия возник между исходной и новой средой, и локализовать уровень, на котором изменилась система. Алгоритм не сводит любое ухудшение прогноза к одному общему «concept drift».

Проверяемые классы: covariate/input distribution shift; label/prior shift; conditional/concept shift; measurement shift; selection/sampling shift; policy/action-assignment shift; causal mechanism shift; temporal/dynamic regime shift; mixed shift; insufficient evidence.

Выход — Shift Diagnosis Record с конкурирующими локализациями, тестами, неопределённостью, идентифицируемостью и scope. Shift labels зависят от факторизации и предпосылок, поэтому не являются взаимоисключающими природными классами.

## 2. Разграничение

- 48 обнаруживает временные события и переключения режимов; 94 сравнивает source/target среды и локализует различия в распределениях, измерениях, отборе, policy и механизмах.
- 46 оценивает инвариантность и переносимость причинных механизмов; 94 диагностирует тип сдвига и подготавливает evidence.
- 93 проверяет measurement comparability; 94 определяет, объясняет ли measurement shift наблюдаемое расхождение.
- 41 задаёт validity envelope; 94 выясняет, почему target вышел за его пределы.
- 86 разбирает ошибку отдельного прогноза; 94 — систематический межсредовой сдвиг.
- 89 ищет latent candidates; 94 не объявляет residual скрытой причиной.

## 3. Термины

Source/target environment — исходная/целевая среда. Shift signature — различия по распределениям, measurement, selection, policy, времени и структурным связям. Covariate shift — изменение P(X) при заданной устойчивости P(Y|X). Label/prior shift — изменение P(Y) при заданной устойчивости P(X|Y). Conditional shift — изменение условного механизма в выбранной факторизации. Measurement shift — изменение отображения состояния в наблюдаемый показатель. Selection shift — изменение включения/наблюдаемости. Policy shift — изменение назначения действий. Mechanism shift — изменение структурного уравнения, требующее отдельной причинной идентификации.

## 4. Входы и выходы

Входы: source/target datasets; версии моделей и preprocessing; определения task/outcome; временные окна; measurement report 93; sampling/selection/missingness; policy/action logs; timestamps/lags; заранее заданные metrics/thresholds; assumption set.

Выходы: Shift Diagnosis Record; shift signature matrix; support/overlap diagnostics; конкурирующие hypotheses; decomposition performance change (если идентифицируем); sensitivity к factorization; unresolved interactions; варианты адаптации только для последующего review.

## 5. Пошаговая процедура

1. Зафиксировать source, target, time window, target task, metric, prediction target и decision context.
2. Проверить совпадение определений outcome, units, labels и observation windows.
3. Запросить 93: measurement comparability. Различия measurement не списывать на causal mechanism.
4. Сопоставить preprocessing, missingness, sampling, inclusion rules, label delay и ground-truth adjudication.
5. Сравнить univariate и multivariate distributions, support, ranges, frequencies и time dependence.
6. Оценить source-target overlap и effective sample size, если планируется reweighting.
7. Для covariate shift проверить изменение P(X), затем отдельно проверить доступность target labels для анализа P(Y|X).
8. Для label/prior shift проверить P(Y) и гипотезу устойчивости P(X|Y); не принимать её по умолчанию.
9. Для conditional shift сравнить P(Y|X) на сопоставимом support с учётом uncertainty.
10. Для measurement shift проверить calibration, sensor/software, coding, translation и алгоритм 93.
11. Для selection shift проверить inclusion, censoring, missingness и observation policy; учитывать collider bias.
12. Для policy shift проверить action assignment, thresholds, operator decisions и feedback from deployed model.
13. Для temporal shift проверить autocorrelation, delays, seasonality, change points и dynamic regimes с учётом 47–48.
14. Только после предыдущих проверок сформировать mechanism-shift hypothesis и передать её в 37/46/87.
15. Проверить latent common causes и alternative factor hypotheses через 43/89.
16. Не считать domain classifier доказательством причинной локализации: он лишь различает выборки.
17. Если возможно, разложить изменение целевой метрики на компоненты; записать формулу, reference distribution, assumptions и порядок замены компонентов.
18. При order dependence рассчитать альтернативные порядки; attribution convention не выдавать за causal truth.
19. Сохранить interaction/remainder term, если он не объяснён.
20. Отдельно оценить calibration, discrimination, decision utility и subgroup performance.
21. Для каждой hypothesis записать различающий тест и ожидаемый результат при конкурирующих версиях.
22. Передать выбор теста в 91; не запускать вмешательство самостоятельно.
23. Присвоить SUPPORTED_WITHIN_SCOPE, REFUTED_WITHIN_SCOPE, PROVISIONAL, NOT_IDENTIFIED или NOT_TESTED.
24. Выдать applicability delta для 41/46 и корректирующие варианты: recalibration, reweighting, measurement repair, new data, model revision, abstention или no deployment.
25. Любая адаптация проходит независимую проверку и authority/safety gate.

## 6. Инварианты и ошибки

- Shift label всегда связан с факторизацией и assumption set.
- Маргинальное различие не доказывает covariate shift.
- Изменение P(Y|X) не доказывает causal mechanism change.
- Measurement, selection и policy проверяются отдельно.
- Source-target overlap, ESS и extreme weights обязательны для weighting.
- Decomposition сохраняет remainder, interactions и порядок.
- Наблюдательные данные не маркируются как интервенционные.
- Mixed/unknown/not identified — допустимые исходы.
- Рекомендация адаптации не является разрешением на deployment.

Ошибки: TARGET_TASK_MISMATCH, MEASUREMENT_SHIFT_UNRESOLVED, SELECTION_SHIFT_UNRESOLVED, POLICY_CHANGE_UNOBSERVED, LABEL_DELAY_DRIFT, SUPPORT_VIOLATION, EXTREME_WEIGHT_INSTABILITY, CONDITIONAL_MECHANISM_NOT_IDENTIFIED, TEMPORAL_DEPENDENCE_IGNORED, MIXED_SHIFT_UNRESOLVED, DECOMPOSITION_ORDER_SENSITIVE.

Метрики: shift-type confusion matrix; localization precision/recall; overlap/ESS; calibration/performance delta; decomposition residual; false causal-mechanism-shift rate; detection delay; abstention quality; reproducibility.

## 7. План EXP

- EXP-94-01: чистый covariate shift при неизменном conditional mechanism.
- EXP-94-02: prior/label shift с известным генератором.
- EXP-94-03: conditional shift без measurement change.
- EXP-94-04: только measurement drift.
- EXP-94-05: selection/missingness change при неизменном процессе.
- EXP-94-06: policy shift с feedback.
- EXP-94-07: temporal regime switch с известным change point.
- EXP-94-08: mixed covariate + measurement shift.
- EXP-94-09: смешанный неидентифицируемый shift → UNKNOWN/MIXED.
- EXP-94-10: отсутствие overlap → отказ от уверенного weighting.
- EXP-94-11: зависимость decomposition от порядка.
- EXP-94-12: end-to-end source-target diagnosis с полной provenance.

## 8. Критерий завершения

Определены source/target и task; проверены measurement и selection; конкурирующие типы проверены на допустимом support; assumptions и remainder явны; вывод ограничен scope. MIXED/NOT_IDENTIFIED является корректным завершением при неразличимости.

## 9. Научные основания и ограничения

- Subbaswamy, A. & Saria, S. (2020). *From development to deployment: dataset shift, causality, and shift-stable models in health AI*. Biostatistics 21(2), 345–352. https://doi.org/10.1093/biostatistics/kxz041.
- Bulbulia, J. A. (2024). *Methods in causal inference. Part 3: measurement error and external validity threats*. https://doi.org/10.1017/ehs.2024.34.
- Dharmakeerthi, K., Hur, Y. & Liang, T. (2026). *Learning When the Concept Shifts: Confounding, Invariance, and Dimension Reduction*. JASA 121(554), 1000–1012. https://doi.org/10.1080/01621459.2026.2656457. Результаты зависят от линейной структурной модели авторов.
- Manke-Reimers et al. (2025). *When, why and how are estimated effects transported between populations?* European Journal of Epidemiology 40, 255–273. https://doi.org/10.1007/s10654-025-01217-w.

Таксономии shift и decomposition зависят от факторизации и данных. EXP-94-01–12 не выполнялись; статус L1.

## 10. История изменений

- 1.0 — 2026-12-15: межсредовая диагностика отделена от временного regime detection и общей causal transportability.