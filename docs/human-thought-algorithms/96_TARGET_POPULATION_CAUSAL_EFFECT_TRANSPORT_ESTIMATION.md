# 96. Перенос причинной оценки в целевую популяцию

**Статус:** L1; независимые испытания и runtime-реализация IThink не заявляются.  
**Связи:** 37, 41, 43–46, 54–58, 87, 90–95.  
**Нормативное ограничение:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

Формализовать, при каких предпосылках и с какой неопределённостью можно оценить причинный эффект в явно заданной целевой популяции, используя исследование/данные исходной популяции.

Разделять **generalizability** — перенос из выборки на популяцию, из которой она отобрана, и **transportability** — перенос между различающимися source и target populations. Также разделять internal validity исходного эффекта и external validity для target.

Это прикладной алгоритм оценки target-population estimand с selection diagrams, transport formulas, weighting/standardization и doubly robust estimators при выполнении условий. Он не дублирует 46: 46 проверяет устойчивость/переносимость причинного механизма; 96 оценивает конкретный target estimand, overlap и uncertainty. Вычислимая оценка не доказывает инвариантность механизма вне заданных предпосылок.

## 2. Граница ответственности

- 46 проверяет invariant mechanisms и validity envelope; 96 оценивает target-specific effect.
- 87 проверяет идентифицируемость counterfactual estimand; 96 применяет gate к population transport.
- 90 сохраняет множество совместимых DAG; 96 считает результат для допустимых структур либо признаёт NOT_IDENTIFIED.
- 93/94 проверяют измерительную сопоставимость и тип сдвига.
- 95 оценивает heterogeneity и effect modifiers.
- 45 не заменяется: decomposition of causal contribution — иная задача.

## 3. Термины

Source study population — исходная исследовательская популяция. Target population — популяция целевого вывода. Selection indicator S — принадлежность к source/target sample. Effect modifier — переменная, меняющая causal effect. Transport formula — связь source estimate и target covariate distribution при заданных условиях. Positivity/overlap — поддержка source data для target strata. Standardization/g-computation — усреднение conditional outcome model по target covariate distribution. Inverse odds of sampling weights — веса для коррекции source selection. Doubly robust estimator — оценка с определёнными условиями согласованности, не защита от произвольных нарушений assumptions.

## 4. Входы и выходы

Входы: source protocol/data/sampling frame; target population definition и target sample/covariates; treatment/comparator/outcome/horizon; source causal identification record; selection diagram; effect modifiers; reports 93/94; overlap/missingness; estimator and variance specification.

Выходы: Target Transport Record; source/target estimands; selection diagram and assumptions; identification verdict; sufficient adjustment set; overlap diagnostics; target effect estimate or identified set; uncertainty/sensitivity; ESS/weight diagnostics; target restrictions; reproducible computation ledger.

## 5. Пошаговая процедура

1. Определить source study, source population, target population, временной период и единицу анализа.
2. Отличить перенос к более широкой source population от переноса к другой population.
3. Зафиксировать treatment strategies, comparator, outcome, horizon и target estimand (ATE/ATT/risk difference/risk ratio/survival contrast).
4. Проверить internal validity исходной оценки: randomization/assignment, confounding, consistency, censoring, missingness и outcome ascertainment.
5. Если source effect не идентифицирован, transport не исправляет проблему.
6. Построить selection diagram с S и различиями source-target.
7. Разделить variables, влияющие на sampling, outcome, treatment assignment и effect modification.
8. Указать, какие переменные доступны в source и target, измерены по-разному или отсутствуют.
9. Проверить measurement comparability через 93, shift через 94, альтернативные DAG через 90.
10. Вывести sufficient adjustment set только из явно заданного graph/assumption set.
11. Проверить, не включён ли post-treatment variable, collider или mediator без причинного обоснования.
12. Проверить source exchangeability/internal validity.
13. Проверить conditional transportability: после заданных covariates не остаётся неизмеренного effect modification/selection path, меняющего target estimand.
14. Проверить consistency и соответствие versions of treatment.
15. Проверить positivity of treatment assignment и sampling/selection positivity.
16. Оценить source-target overlap по совместному распределению covariates; выявить extrapolation regions.
17. При нарушении критического условия вернуть NOT_IDENTIFIED/PARTIAL_IDENTIFICATION и указать недостающие данные.
18. Выбрать estimator по design, доступным переменным и assumptions, а не по желаемому результату.
19. Standardization/g-computation: оценить conditional outcome model и усреднить по target covariate distribution.
20. Inverse odds of sampling weighting: оценить selection odds, веса, ESS и экстремальные значения.
21. Outcome-model transport: явно записать модель и extrapolation dependence.
22. Doubly robust estimator: зафиксировать обе nuisance models, условия consistency и variance estimator.
23. При необходимости использовать TMLE/другой метод, но не объявлять его robust к unmeasured selection.
24. Рассчитать target effect и uncertainty с учётом source design, target sampling и nuisance estimation.
25. Рассчитать ESS, max weights, distribution и sensitivity к truncation.
26. Проверить balance после weighting, но не считать balance доказательством отсутствия unmeasured confounding.
27. Сравнить альтернативные estimators и reasonable model specifications.
28. Провести sensitivity к unmeasured effect modifiers, selection bias, measurement error, positivity violations и misspecification.
29. При нескольких допустимых DAG представить диапазон/identified set, а не произвольный единый граф.
30. При независимых target outcomes провести external validation без настройки и оценки на одних данных.
31. Зафиксировать code/data hashes и computation lineage.
32. Выдать TRANSPORTED_WITHIN_ASSUMPTIONS, PARTIALLY_IDENTIFIED, NOT_TRANSPORTABLE_WITH_AVAILABLE_DATA, NO_OVERLAP, NOT_IDENTIFIED или NOT_TESTED.
33. Не превращать estimate в deployment policy без utility, harm, fairness и governance review.

## 6. Инварианты и ошибки

- Target population и estimand задаются до расчёта.
- Transport не исправляет source bias.
- Source-target similarity по наблюдаемым признакам не доказывает transportability.
- Effect modifiers не исключаются только из-за отсутствия в source data.
- Positivity проверяется для treatment и sampling.
- ESS/extreme weights обязательны; truncation сопровождается sensitivity.
- Doubly robust не означает robust к обеим ошибочным моделям и скрытым нарушениям.
- Measurement comparability проверяется до объединения.
- Несколько DAG дают набор выводов, не произвольный единый граф.
- Extrapolation beyond support маркируется.
- Confidence interval автоматически не покрывает структурную ошибку.
- Partial identification и отказ — допустимые результаты.

Ошибки: TARGET_POPULATION_UNDEFINED, TARGET_ESTIMAND_MISMATCH, SOURCE_INTERNAL_VALIDITY_FAILED, MEASUREMENT_NONCOMPARABILITY, UNMEASURED_EFFECT_MODIFICATION, SELECTION_EXCHANGEABILITY_UNSUPPORTED, TREATMENT_POSITIVITY_FAILURE, SAMPLING_POSITIVITY_FAILURE, NO_COMMON_SUPPORT, EXTREME_WEIGHT_INSTABILITY, OUTCOME_MODEL_EXTRAPOLATION, DAG_DEPENDENT_IDENTIFICATION, TRANSPORT_ASSUMPTION_SENSITIVITY.

Метрики: bias/coverage in transport simulations; target calibration; overlap/ESS; weight distribution; estimator disagreement; sensitivity to unmeasured modifiers; target subgroup error; transport classification; external validation discrepancy; reproducibility.

## 7. План EXP

- EXP-96-01: randomized source trial, target differs only in measured effect modifier.
- EXP-96-02: source sample nested in target population (generalizability).
- EXP-96-03: disjoint source/target with sufficient adjustment set.
- EXP-96-04: unmeasured effect modifier affects selection/outcome.
- EXP-96-05: no source-target overlap.
- EXP-96-06: extreme sampling weights and ESS/truncation sensitivity.
- EXP-96-07: measurement noninvariance across populations.
- EXP-96-08: internally biased source estimate.
- EXP-96-09: compatible selection diagrams yield different target effects.
- EXP-96-10: compare standardization, inverse odds weighting and doubly robust estimation.
- EXP-96-11: target subgroup effect linked to prespecified HTE in 95.
- EXP-96-12: external target validation with frozen estimator and independent outcomes.

## 8. Критерий завершения

Требуются target estimand, source internal validity review, selection diagram, sufficient adjustment set, measurement comparability, positivity/overlap, estimator specification, uncertainty and sensitivity. При невыполнении условий завершённый результат — явный отказ/partial identification с перечнем недостающих предпосылок.

## 9. Научные основания и ограничения

- Manke-Reimers, F. et al. (2025). *When, why and how are estimated effects transported between populations? A scoping review of studies applying transportability methods*. European Journal of Epidemiology 40, 255–273. https://doi.org/10.1007/s10654-025-01217-w.
- Webster-Clark, M. et al. (2025). *Transporting: What Is It and How Do You Do It?* Current Epidemiology Reports 12, 19. https://doi.org/10.1007/s40471-025-00374-6.
- *Systematic review of applied transportability and generalizability analyses: A landscape analysis* (2025). Annals of Epidemiology 104, 61–70. https://doi.org/10.1016/j.annepidem.2025.03.001.
- Pearl, J. & Bareinboim, E. (2014). *External validity: From do-calculus to transportability across populations*. Statistical Science 29(4), 579–595. https://doi.org/10.1214/14-STS486.

Transportability methods действуют только при явных assumptions. Наблюдаемые ковариаты не гарантируют отсутствия неизмеренного effect modification. Weighting и doubly robust estimation не исправляют произвольную неидентифицируемость. EXP-96-01–12 не выполнялись; L1.

## 10. История изменений

- 1.0 — 2026-12-15: конкретная target-population effect estimation отделена от проверки причинной инвариантности механизмов в 46.