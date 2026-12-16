# 95. Обнаружение и проверка неоднородности причинных эффектов

**Статус:** L1; независимые испытания и runtime-реализация IThink не заявляются.  
**Связи:** 17, 37, 40–46, 54–56, 63, 68, 84, 87, 91–94, 96.  
**Нормативное ограничение:** `ITHINK_NO_SIMPLIFICATION = TRUE`.

## 1. Назначение

Проверить, различается ли причинный эффект воздействия между заранее определёнными людьми, объектами, группами, контекстами или режимами, и не является ли наблюдаемая неоднородность шумом, множественным тестированием, ошибкой измерения, нарушением дизайна или артефактом выбранной шкалы.

Различать: ATE/ATT; conditional average treatment effect (CATE); subgroup average effect; individualized effect prediction; effect modification на заданной шкале; предсказательную неоднородность и причинную неоднородность.

Выход — Heterogeneous Effect Evidence Record. Алгоритм не создаёт «тип личности», не назначает человеку лечение/политику и не превращает прогноз индивидуального эффекта в наблюдённый индивидуальный counterfactual.

## 2. Граница ответственности

- 45 разлагает вклады, mediation и взаимодействия; 95 оценивает надёжность обнаружения effect modification и защищает от ложной subgroup discovery.
- 46 проверяет устойчивость механизма между средами; 95 — неоднородность внутри target domain.
- 87 проверяет идентифицируемость counterfactual estimand; 95 принимает его gate.
- 93/94 проверяют измерительную сопоставимость и тип сдвига до поиска модификаторов.
- 91 выбирает различающий эксперимент; 95 задаёт конкретный estimand и модификаторы.
- 63 калибрует общую уверенность; 95 — доказательность HTE.

## 3. Термины

Estimand — точная величина с population, treatment, comparator, outcome, horizon и summary measure. Effect modifier — переменная, по уровням которой эффект различается на заданной шкале. CATE — conditional average treatment effect. HTE — heterogeneity of treatment effects. Multiplicity — множество проверяемых гипотез. Winner's curse — завышение эффекта у подгруппы, выбранной как наиболее благоприятная. Shrinkage — регуляризованное приближение шумных subgroup estimates к общему/иерархическому распределению.

## 4. Входы и выходы

Входы: estimand contract; treatment/comparator; outcome/time horizon; study design and assignment; confounders/selection; baseline covariates and timing; reports 93/94; identification record 37/87; prespecified modifiers; sample size/events/clusters/missingness; multiplicity family; independent validation plan; utility/harm thresholds.

Выходы: estimand and scale; overall/subgroup estimates with intervals; interaction estimates; prespecified/exploratory distinction; shrinkage and multiplicity correction; model/measurement sensitivity; subgroup stability; replication status; negative/null results; decision-use restrictions and abstention.

## 5. Пошаговая процедура

1. До просмотра подгрупп определить target population, treatment, comparator, outcome, horizon, summary measure и scale (additive, ratio, survival или иная).
2. Обосновать, почему heterogeneity имеет научное/практическое значение.
3. Зафиксировать prespecified effect modifiers и механистическую мотивацию.
4. Разделить confirmatory, exploratory и hypothesis-generating analyses; зарегистрировать multiplicity family.
5. Проверить assignment, exchangeability/randomization, consistency, positivity, censoring, missingness и selection.
6. Проверить время измерения modifier: post-treatment variables не использовать как baseline modifiers без отдельной causal model.
7. Проверить comparability через 93 и shift через 94.
8. Принять identification gate 87; если estimand не идентифицирован, не продолжать как будто причинный эффект известен.
9. Разделить прогноз outcome under treatment от причинного treatment effect.
10. Оценить общий эффект и неопределённость до интерпретации subgroup results.
11. Оценить interaction terms или обоснованную гибкую CATE model; сравнение p-values внутри групп не является тестом различия эффектов.
12. Сохранить функциональную форму, basis, feature selection и tuning decisions.
13. Учитывать clustering, repeated measures, treatment probabilities и sample design.
14. Не смешивать treatment effect heterogeneity с baseline risk/outcome variance.
15. Для nonlinear models отдельно указать scale-dependent interaction interpretation.
16. Учесть все проверенные modifiers, endpoints, cutpoints, models и subgroup definitions.
17. Применить заранее выбранные multiplicity control, hierarchical testing, shrinkage/partial pooling.
18. Не выбирать post hoc cutpoint по максимальному эффекту.
19. Сравнить raw estimates с shrinkage estimates; оценить power/precision взаимодействия.
20. Проверить sensitivity к measurement, model specification, missingness и influential observations.
21. Сохранить null, contradictory и failed analyses.
22. Оценить stability через bootstrap/cross-validation, соблюдая cluster/design structure.
23. Проверить независимый dataset без переобучения subgroup boundaries.
24. Проверить replication across studies/environments; несовместимые estimands не объединять.
25. Разделить confirmatory replication от повторного анализа тех же данных.
26. Присвоить статус CONFIRMED_WITHIN_SCOPE, SUPPORTED_EXPLORATORY, NOT_REPLICATED, INSUFFICIENT_POWER, NOT_IDENTIFIED или NO_EVIDENCE_OF_HETEROGENEITY_WITHIN_PRECISION.
27. Для персонализированного решения отдельно оценить decision utility, harm, fairness и prospective validation.

## 6. Инварианты и ошибки

- Причинный эффект требует определённого estimand и assumptions.
- Эффект относится к заданной шкале.
- Различие значимости в двух группах не доказывает различие эффектов.
- Baseline risk не равен treatment effect.
- Множественные разрезы и endpoints учитываются.
- Shrinkage не исправляет неверный design.
- Отсутствие значимости не доказывает одинаковый эффект.
- Exploratory discovery не маркируется confirmatory.
- CATE не является доказанным индивидуальным counterfactual.
- Решение требует отдельной utility/safety/fairness/governance проверки.

Ошибки: ESTIMAND_UNSPECIFIED, CAUSAL_IDENTIFICATION_FAILED, POST_TREATMENT_MODIFIER, MEASUREMENT_NONCOMPARABILITY, SUPPORT_OR_POSITIVITY_FAILURE, MULTIPLICITY_UNACCOUNTED, SUBGROUP_OVERFITTING, WINNER_CURSE_RISK, INSUFFICIENT_INTERACTION_POWER, MODEL_SENSITIVE_HETEROGENEITY, NONREPLICATED_SUBGROUP, INDIVIDUAL_EFFECT_OVERCLAIM.

Метрики: interaction bias/coverage; false discovery; shrinkage; CATE calibration; subgroup stability; independent replication; false heterogeneity/homogeneity; prospective utility/harm; subgroup-specific missingness.

## 7. План EXP

- EXP-95-01: homogeneous causal effect; не объявлять heterogeneity.
- EXP-95-02: известная additive heterogeneity с prespecified modifier.
- EXP-95-03: scale-dependent interaction.
- EXP-95-04: различный baseline risk при homogeneous treatment effect.
- EXP-95-05: множество случайных subgroup splits и multiplicity control.
- EXP-95-06: post hoc optimal cutpoint и winner's curse.
- EXP-95-07: недостаточная мощность interaction test.
- EXP-95-08: post-treatment variable как ложный modifier.
- EXP-95-09: measurement noninvariance между группами.
- EXP-95-10: изменение subgroup pattern при model specification.
- EXP-95-11: независимая репликация с тем же estimand.
- EXP-95-12: prospective utility/safety gate перед персонализированным правилом.

## 8. Критерий завершения

Требуются estimand contract, identification gate, заранее заданный анализ, общий эффект, interaction analysis, multiplicity, sensitivity и replication status. Подтверждение всегда scope-limited; отказ/недостаток доказательств — допустимый результат.

## 9. Научные основания и ограничения

- Lipkovich, I., Svensson, D., Ratitch, B. & Dmitrienko, A. (2024). *Modern approaches for evaluating treatment effect heterogeneity from clinical trials and observational data*. Statistics in Medicine 43(22), 4388–4436. https://doi.org/10.1002/sim.10167.
- von Hippel, P. T. & Schuetze, B. A. (2025). *How Not to Fool Ourselves About Heterogeneity of Treatment Effects*. Advances in Methods and Practices in Psychological Science. https://doi.org/10.1177/25152459241304347.
- Spicer, A. B., Cavalcanti, A. B. & Zampieri, F. G. (2024). *Subgroup analyses and heterogeneity of treatment effects in randomized trials: a primer for the clinician*. Current Opinion in Critical Care 30(5), 427–438. https://doi.org/10.1097/MCC.0000000000001186.
- Hernán, M. A. & Robins, J. M. (2020). *Causal Inference: What If*. https://www.hsph.harvard.edu/miguel-hernan/causal-inference-book/.

HTE estimates depend on scale, design, sample and multiplicity. Publications do not establish that individual effects are recoverable from observational data. EXP-95-01–12 не выполнялись; L1.

## 10. История изменений

- 1.0 — 2026-12-15: причинная неоднородность отделена от общей атрибуции вкладов и межсредового переноса.