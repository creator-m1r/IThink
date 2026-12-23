# Research 27 — Forecast Combination, Dependence-Aware Pooling & Forecast Reconciliation

**Связь:** AL-AR04-328.  
**Статус:** обзор научных оснований и ограничений переноса. Исследовательские результаты отделены от инженерных гипотез IThink.

## R27-001 — Forecast combinations: An over 50-year review

**Wang, X., Hyndman, R. J., Li, F., & Kang, Y. (2023).** *Forecast combinations: An over 50-year review*. International Journal of Forecasting, 39(4), 1518–1547.  
DOI: https://doi.org/10.1016/j.ijforecast.2022.11.005  
Open abstract: https://www.sciencedirect.com/science/article/pii/S0169207022001480  
Open preprint: https://arxiv.org/abs/2205.04216

**Результат:** обзор объединяет литературу по комбинации point and probabilistic forecasts. Рассматриваются простые комбинации, оценённые и меняющиеся во времени веса, нелинейные комбинации, корреляция компонент, cross-learning and forecast ensembles.

**Поддерживает:** комбинация прогнозов — самостоятельная исследовательская область с множеством методов; простые и сложные схемы должны сравниваться по протоколу, а не приниматься на веру.

**Не доказывает:** что любая комбинация лучше лучшего отдельного прогноза, что весовая схема переносима между режимами или что корреляция ошибок стабильна во времени.

**Инженерный перенос:** AL-328 хранит constituent forecasts, dependence profile, equal-weight baseline, alternative combination candidates and out-of-sample evaluation.

## R27-002 — Forecast reconciliation: A review

**Athanasopoulos, G., Hyndman, R. J., Kourentzes, N., & Panagiotelis, A. (2024).** *Forecast reconciliation: A review*. International Journal of Forecasting, 40(2), 430–456.  
DOI: https://doi.org/10.1016/j.ijforecast.2023.10.010  
Open record: https://research.monash.edu/en/publications/forecast-reconciliation-a-review/

**Результат:** обзор методов согласования прогнозов в иерархических, сгруппированных, cross-temporal и линейно ограниченных наборах временных рядов. Индивидуально рассчитанные прогнозы могут нарушать агрегатные ограничения; reconciliation корректирует их для выполнения согласованности.

**Поддерживает:** coherent forecasting — отдельная задача, отличная от генерации исходных прогнозов и от простого усреднения.

**Не доказывает:** что coherent forecasts обязательно точнее, что любые реальные зависимости линейны или что все constraints допустимо навязывать как hard constraints.

**Инженерный перенос:** AL-328 разделяет forecast combination и reconciliation, хранит constraints, owner, tolerance, adjustment and distortion report.

## R27-003 — Strictly Proper Scoring Rules, Prediction, and Estimation

**Gneiting, T., & Raftery, A. E. (2007).** *Strictly Proper Scoring Rules, Prediction, and Estimation*. Journal of the American Statistical Association, 102(477), 359–378.  
DOI: https://doi.org/10.1198/016214506000001437  
Open PDF: https://sites.stat.washington.edu/raftery/Research/PDF/Gneiting2007jasa.pdf

**Результат:** теория proper and strictly proper scoring rules для оценки вероятностных прогнозов; обсуждаются Brier, logarithmic, CRPS, energy score, quantile and interval scores.

**Поддерживает:** scoring rule должен соответствовать типу вероятностного прогноза; proper scoring стимулирует честное представление распределения при выполнении условий постановки.

**Не доказывает:** что один score полностью описывает все свойства multivariate distribution, tail risk, decision utility or causal correctness.

**Инженерный перенос:** AL-328 выбирает scoring protocol по forecast representation and estimand, показывает несколько диагностик и не скрывает calibration/sharpness trade-offs.

## R27-004 — Proper scoring rules for multivariate probabilistic forecasts based on aggregation and transformation

**Pic, R., Dombry, C., Naveau, P., & Taillardat, M. (2025).** *Proper scoring rules for multivariate probabilistic forecasts based on aggregation and transformation*. Advances in Statistical Climatology, Meteorology and Oceanography, 11, 23–58.  
DOI: https://doi.org/10.5194/ascmo-11-23-2025  
Open access: https://ascmo.copernicus.org/articles/11/23/2025/index.html

**Результат:** исследование разрабатывает interpretable multivariate proper scoring rules через aggregation and transformation. Авторы отдельно отмечают, что propriety не гарантирует исчерпывающую характеристику качества и рекомендуют использовать дополняющие scoring rules.

**Поддерживает:** многомерные вероятностные прогнозы требуют внимательной оценки совместных характеристик и не должны оцениваться только одним агрегированным числом.

**Не доказывает:** что предложенная совокупность метрик универсальна для любой предметной области и любой размерности.

**Инженерный перенос:** AL-328 сохраняет multivariate score вместе с marginal, dependence, constraint and tail diagnostics.

## R27-005 — The ensemble approach to forecasting: A review and synthesis

**Wu, H., & Levinson, D. (2021).** *The ensemble approach to forecasting: A review and synthesis*. Transportation Research Part C: Emerging Technologies, 132, 103357.  
DOI: https://doi.org/10.1016/j.trc.2021.103357  
Open abstract: https://www.sciencedirect.com/science/article/pii/S0968090X21003594

**Результат:** обзор рассматривает ensemble forecasting как объединение моделей, источников данных и альтернативных предположений для поддержки прогнозирования и учёта неопределённости.

**Поддерживает:** ensemble может включать разнообразные информационные и модельные основания.

**Не доказывает:** что организационное разнообразие автоматически создаёт статистическую независимость или гарантирует устойчивость.

**Инженерный перенос:** оценивать информационную независимость, общий lineage и common-mode failure, а не только количество источников.

## R27-006 — Forecast reconciliation and combination under linear constraints

**Hollyman, R., Petropoulos, F., & Tipping, M. E. (2021).** *Understanding forecast reconciliation*. European Journal of Operational Research, 294(1), 149–160.  
DOI: https://doi.org/10.1016/j.ejor.2021.01.017  
Open abstract: https://www.sciencedirect.com/science/article/abs/pii/S0377221721000199

**Результат:** рассматривается связь reconciliation с combination и применение линейных ограничений для формирования согласованных прогнозов связанных временных рядов.

**Поддерживает:** constraints могут создавать дополнительные indirect forecasts и быть полезны за пределами простых иерархий.

**Не доказывает:** что любая заданная линейная зависимость корректна в любом режиме и что reconciliation не меняет точность отдельных series.

**Инженерный перенос:** constraints versioned, scoped and owned; измерять distortion and forecast accuracy after reconciliation.

## 7. Синтез научных результатов

| Исследовательский результат | Проектное решение | Защита |
|---|---|---|
| Forecast combination имеет множество методов | Candidate method library | Не объявлять одну схему универсальной |
| Корреляция компонент влияет на комбинацию | Dependence profile | Не считать число моделей числом независимых голосов |
| Веса могут зависеть от времени/режима | Rolling-origin dynamic weights | Не использовать будущие сведения |
| Иерархические прогнозы могут быть несогласованны | Reconciliation contracts | Не смешивать с обычной комбинацией |
| Proper scores оценивают распределение | Type-specific scoring | Не использовать неподходящий score |
| Multivariate scores могут не показывать все аспекты | Complementary diagnostics | Не сводить качество к одному числу |
| Ensemble diversity может быть мнимой | Common lineage/failure analysis | Не предполагать независимость по названиям моделей |

## 8. Границы ответственности в IThink

- AL-247 — генерация прогноза, rollout, регистрация, сопоставление с outcome, типизация ошибки и governed model revision.
- AL-328 — совместимость, dependence-aware combination, coherent reconciliation and evaluation of incremental value.
- AL-250 — meta-evaluation and calibration of transferability estimators; AL-328 использует совместимые evaluation principles, не копируя владельца.
- AL-164 — hidden-state estimation and observability.
- AL-166/207 — temporal grids, sampling and temporal relations.
- AL-327 — causal mechanisms and counterfactual semantics.
- AL-243 — canonical World Model admission.
- AL-129/130 — evidence governance, provenance and reproducibility.

## 9. Открытые исследовательские вопросы

1. Как оценивать dependence matrix при малом числе независимых forecast origins?
2. Как избежать нестабильных весов при изменении regime?
3. Как обнаруживать скрытое общее происхождение прогнозов, если upstream lineage неполный?
4. Как комбинировать heavy-tailed и multimodal distributions без потери хвостов?
5. Как корректно объединять forecasts с частично различающимися conditioning sets?
6. Как обеспечивать joint coherence, если доступны только marginal distributions?
7. Как согласовывать probabilistic forecasts при нелинейных физических constraints?
8. Как измерять стоимость reconciliation distortion по каждому target?
9. Как избежать optimistic bias при выборе лучшего ансамбля из большого набора кандидатов?
10. Как учитывать overlapping forecast horizons и зависимость ошибок по времени?
11. Как определять минимально достаточную diversity без произвольного порога?
12. Как различать деградацию constituent model и деградацию combination weights?

## 10. Условия будущей реализации

- Forecast contracts are immutable and target-aligned.
- Constituent forecasts remain individually accessible.
- Common evidence cutoff and temporal leakage checks are mandatory.
- Dependence estimates are out-of-sample and uncertainty-aware.
- Equal-weight/simple baselines are evaluated before complex methods.
- Weight estimation is separated from final holdout.
- Probabilistic representations retain distribution semantics.
- Combination and reconciliation are separate versioned operations.
- Constraints are scoped, sourced and owned.
- Joint coherence is not inferred from marginal coherence.
- Incremental value is tested against strongest constituent and naive baselines.
- Abstention is available when compatibility or evidence is insufficient.
