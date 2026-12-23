# Research 28 — Forecast Reliability Monitoring, Concept Drift & Online Calibration Under Shift

**Связь:** AL-AR04-329.  
**Статус:** обзор источников и осторожных инженерных переносов. Научные результаты не следует трактовать как универсальные гарантии для любого потока.

## R28-001 — Online Detection of Forecast Model Inadequacies Using Forecast Errors

**Grundy, T., Killick, R., & Svetunkov, I. (2025).** *Online Detection of Forecast Model Inadequacies Using Forecast Errors*. Journal of Time Series Analysis, 47(3), 715–726. First published 11 June 2025.  
DOI: https://doi.org/10.1111/jtsa.12843  
Publisher: https://onlinelibrary.wiley.com/doi/10.1111/jtsa.12843

**Результат:** framework применяет sequential changepoint techniques к forecast errors для онлайн-обнаружения потенциальных изменений процесса. Авторы показывают, что некоторые изменения могут проявляться в ошибках прогнозов и быть обнаружены через последовательный мониторинг; представлены simulation studies and applied examples.

**Поддерживает:** отдельный error-monitoring channel и последовательное наблюдение за ошибками.

**Не доказывает:** что каждый error shift означает structural change, что отсутствие shift доказывает надёжность модели или что detector может без дополнительных данных определить причину.

**Инженерный перенос:** AL-329 принимает типизированные detector outputs от AL-272-37 и управляет их агрегацией, локализацией, uncertainty and owner routing. Не копирует detector.

## R28-002 — Conformal Inference for Online Prediction with Arbitrary Distribution Shifts

**Gibbs, I., & Candès, E. J. (2024).** *Conformal Inference for Online Prediction with Arbitrary Distribution Shifts*. Journal of Machine Learning Research, 25(162), 1–36.  
Open access: https://www.jmlr.org/papers/v25/22-1218.html

**Результат:** авторы рассматривают online prediction sets, когда distribution может меняться во времени. Adaptive procedure корректирует update step size; заявляется малый regret на локальных временных интервалах при условиях работы метода.

**Поддерживает:** monitoring and calibration должны учитывать changing distributions and temporal adaptation.

**Не доказывает:** универсальную conditional coverage для произвольных зависимых данных или любую гарантию без предположений алгоритма.

**Инженерный перенос:** AL-329 хранит метод, assumptions, time window and scope calibration; не объявляет online calibration автоматически валидной для любого потока.

## R28-003 — Doubly robust calibration of prediction sets under covariate shift

**Yang, Y., Kuchibhotla, A. K., & Tchetgen Tchetgen, E. (2024).** *Doubly robust calibration of prediction sets under covariate shift*. Journal of the Royal Statistical Society: Series B, 86(4), 943–965.  
DOI: https://doi.org/10.1093/jrsssb/qkae009  
Open access: https://academic.oup.com/jrsssb/article/86/4/943/7618755

**Результат:** framework для well-calibrated prediction regions при covariate shift с использованием doubly robust/semi-parametric techniques и явно заданных assumptions.

**Поддерживает:** calibration monitoring должна учитывать тип distribution shift и assumptions о механизме перехода между source и target distributions.

**Не доказывает:** что calibration сохраняется при произвольном concept shift или что marginal coverage автоматически даёт conditional coverage для каждого subgroup.

**Инженерный перенос:** reliability status привязывается к population, horizon, subgroup and shift assumptions; перенос coverage без проверки условий блокируется.

## R28-004 — One or two things we know about concept drift — Part A: detecting concept drift

**Hinder, F., Vaquet, V., Brinkrolf, J., et al. (2024).** *One or two things we know about concept drift—a survey on monitoring in evolving environments. Part A: detecting concept drift*. Frontiers in Artificial Intelligence, 7, 1330257.  
DOI: https://doi.org/10.3389/frai.2024.1330257  
Open access: https://www.frontiersin.org/journals/artificial-intelligence/articles/10.3389/frai.2024.1330257/full

**Результат:** обзор formalizes concept drift in evolving environments and surveys detection setups and approaches. Authors discuss detector behavior under different drift types, locality, dimensionality and evaluation design; controlled benchmarks have limits of generalization.

**Поддерживает:** drift is a family of distinct monitoring problems, not one universal binary event.

**Не доказывает:** один detector or split strategy is best for every domain, dimension and drift pattern.

**Инженерный перенос:** AL-329 keeps detector type, locality, data window, dimensions, assumptions and evidence coverage explicit; alert thresholds remain domain-specific.

## R28-005 — One or two things we know about concept drift — Part B: locating and explaining concept drift

**Hinder, F., Vaquet, V., Brinkrolf, J., et al. (2024).** *One or two things we know about concept drift—a survey on monitoring in evolving environments. Part B: locating and explaining concept drift*. Frontiers in Artificial Intelligence, 7, 1330258.  
DOI: https://doi.org/10.3389/frai.2024.1330258  
Open access: https://www.frontiersin.org/journals/artificial-intelligence/articles/10.3389/frai.2024.1330258/full

**Результат:** complementary survey focuses on localization and explanation of drift, including where a change occurs and how explanations should be evaluated.

**Поддерживает:** detection, localization and explanation are separate stages and should not be collapsed into one alert.

**Не доказывает:** detector localization automatically identifies causal mechanism or root cause.

**Инженерный перенос:** AL-329 creates scope/locality maps and routes causal diagnosis to AL-86/130; it does not invent causal explanations from synchronized alarms.

## R28-006 — A review of predictive uncertainty estimation with machine learning

**Tyralis, H., & Papacharalampous, G. (2024).** *A review of predictive uncertainty estimation with machine learning*. Artificial Intelligence Review, 57, 94.  
DOI: https://doi.org/10.1007/s10462-023-10698-8  
Open access: https://link.springer.com/article/10.1007/s10462-023-10698-8

**Результат:** review organizes predictive uncertainty estimation and associated metrics, including probabilistic forecasts, consistent scoring functions and proper scoring rules.

**Поддерживает:** reliability telemetry should retain forecast representation and uncertainty-specific metrics.

**Не доказывает:** one metric captures all decision-relevant uncertainty or that probabilistic calibration alone guarantees useful decisions.

**Инженерный перенос:** AL-329 stores point loss, calibration, coverage, sharpness and distributional scores separately.

## 7. Синтез научных результатов

| Научный результат | Архитектурный перенос | Защита от ложного вывода |
|---|---|---|
| Forecast errors can reveal process changes | Sequential error telemetry | Error shift is not causal diagnosis |
| Distribution can change over time | Time-aware reliability monitoring | No universal coverage guarantee |
| Calibration under covariate shift needs assumptions | Scope-bound calibration status | No automatic extension to concept shift |
| Drift detectors have different locality and behavior | Typed detector envelopes | No universal detector |
| Detection, localization and explanation differ | Separate alert, locality and diagnosis stages | Synchronized signals do not prove root cause |
| Uncertainty has multiple representations and metrics | Multi-channel reliability slices | Do not reduce quality to one scalar |

## 8. Non-duplication map

- AL-247 owns forecast creation, immutable registration and forecast-outcome lifecycle.
- AL-328 owns combination, dependence-aware ensemble evaluation and reconciliation.
- AL-272-37 owns prediction-error learning, calibration and individual change-point/regime-shift candidate procedures.
- AL-270 owns typed model-envelope adequacy and open-world coverage gaps.
- AL-86/AL-130 own discrepancy cause decomposition and diagnostic alternatives.
- AL-129 owns gated model change proposals and validation.
- AL-250 owns transferability estimator meta-evaluation and calibration.
- AL-329 owns cross-model reliability surveillance, alert aggregation, coverage, incident lifecycle and governance routing.

## 9. Open research questions

1. How to estimate false-alarm budgets under dependent and overlapping monitoring windows?
2. How to control multiplicity across thousands of target × horizon × subgroup slices without hiding rare but important degradation?
3. How to combine detector evidence when their dependence structure is only partially known?
4. How to distinguish covariate shift from conditional/concept shift when outcomes are delayed?
5. How to monitor calibration when labels are selectively observed or censored?
6. How to define minimum effective sample size for tail and subgroup monitoring?
7. How to detect monitoring blind spots caused by missing telemetry rather than healthy behavior?
8. How to measure detection delay against actual operational impact?
9. How to decide whether synchronized model degradation shares a pipeline cause?
10. How to validate recovery when the operating regime itself has changed?
11. How to maintain coverage under strict CPU/RAM budgets without silently skipping high-risk scopes?
12. How to preserve alert explainability while avoiding arbitrary scalar confidence aggregation?

## 10. Conditions for future implementation

- Every operational monitoring task has a versioned scope and owner.
- Forecasts and outcomes are immutable and vintage-aware.
- Delayed, missing and censored outcomes are separate states.
- Existing detector implementations are reused through typed contracts.
- Data drift, error drift, calibration drift and predictive degradation are separate evidence channels.
- Detector dependence and multiplicity are explicit.
- Aggregate reliability never hides subgroup/horizon/tail failures.
- Monitoring coverage gaps are visible.
- Alerts are recommendations until authorized owners act.
- Model updates, ensemble changes and canonical memory writes remain outside AL-329 authority.
