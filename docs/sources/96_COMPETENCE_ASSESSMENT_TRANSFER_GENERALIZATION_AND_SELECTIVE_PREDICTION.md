# Research 96 — Компетентность, перенос, обобщение и selective prediction

**Назначение:** научные основания AL-508. Источники не доказывают, что архитектура IThink реализует человеческое понимание или эквивалентные когнитивные механизмы. Перенос результатов между популяциями и задачами ограничен методами исходных исследований.

## 1. Библиография

1. **Hacker & Bol (2019) — Calibration and Self-Regulated Learning.** https://doi.org/10.1017/9781108235631.026
   - Релевантность: Связь калибровки с мониторингом, контролем и рефлексией в обучении.

2. **Dunlosky & Rawson (2022) — Metacognition and Self-Regulated Learning.** https://doi.org/10.1017/9781108888295.007
   - Релевантность: Метакогнитивный мониторинг и регуляция учебной деятельности.

3. **Zhou et al. (2023) — Domain Generalization: A Survey.** https://doi.org/10.1109/TPAMI.2022.3195549
   - Релевантность: Границы обобщения при domain shift; различение generalization и adaptation.

4. **Silva Filho et al. (2023) — Classifier Calibration: A survey.** https://doi.org/10.1007/s10994-023-06336-7
   - Релевантность: Калибровка вероятностных прогнозов, proper scoring rules и ограничения.

5. **Mimori (2023) — Uncertainty Quantification of Predictions in Machine Learning.** https://doi.org/10.11318/mii.40.75
   - Релевантность: Различение predictive uncertainty и reliability.

6. **Wang et al. (2021) — Generalizing to Unseen Domains: A Survey on Domain Generalization.** https://doi.org/10.24963/ijcai.2021/628
   - Релевантность: Систематизация переноса на невиданные домены.

7. **Wang (2023) — Calibration in Deep Learning: A Survey of the State-of-the-Art.** https://arxiv.org/abs/2308.01222
   - Релевантность: Разделение predictive accuracy и calibration.

8. **Abdar et al. (2021) — A review of uncertainty quantification in deep learning.** https://doi.org/10.1016/j.inffus.2021.05.008
   - Релевантность: Таксономия неопределённости и методов оценки.

9. **Kuleshov et al. (2018) — Accurate Uncertainties for Deep Learning Using Calibrated Regression.** https://proceedings.mlr.press/v80/kuleshov18a.html
   - Релевантность: Калибровка регрессионных интервалов.

10. **Guo et al. (2017) — On Calibration of Modern Neural Networks.** https://proceedings.mlr.press/v70/guo17a.html
   - Релевантность: Эмпирическая проблема overconfidence и post-hoc calibration.

11. **Ovadia et al. (2019) — Can You Trust Your Model's Uncertainty?.** https://proceedings.neurips.cc/paper/2019/hash/8558cb408c1d76621371888657d2eb1d-Abstract.html
   - Релевантность: Поведение uncertainty methods при distributional shift.

12. **Hendrycks & Gimpel (2017) — A Baseline for Detecting Misclassified and Out-of-Distribution Examples.** https://arxiv.org/abs/1610.02136
   - Релевантность: Ранние базовые методы OOD detection и ограничения confidence proxies.

13. **Geifman & El-Yaniv (2017) — Selective Classification for Deep Neural Networks.** https://arxiv.org/abs/1705.08500
   - Релевантность: Risk-coverage trade-off и abstention.

14. **Raghu et al. (2019) — Transfusion: Understanding Transfer Learning for Medical Imaging.** https://arxiv.org/abs/1902.07208
   - Релевантность: Анализ transfer representations и различий между доменами.

15. **Pan & Yang (2010) — A Survey on Transfer Learning.** https://doi.org/10.1109/TKDE.2009.191
   - Релевантность: Формализация source/target domains, tasks и transfer learning.

16. **Barnett & Ceci (2002) — When and Where Do We Apply What We Learn?.** https://doi.org/10.1037/0033-2909.128.4.612
   - Релевантность: Таксономия near/far transfer и факторов переноса.

## 2. Синтезы

### S96-01 — Калибровка не равна компетентности
Калибровка оценивает соответствие определённого прогноза исходам в определённой популяции; она не устанавливает, умеет ли система выполнять все задачи класса. Требуются task-bound target, evaluator, cohort, horizon и uncertainty. Confidence calibration должна быть отдельной осью от correctness, transfer и retention.

### S96-02 — Компетентность контекстна и многомерна
Performance зависит от задачи, среды, подсказок, инструмента, модели, ресурса и критерия. Поэтому capability statement должен содержать performance envelope и support level. Общий scalar score скрывает различия между корректностью, полнотой, объяснением, устойчивостью и безопасным отказом.

### S96-03 — Перенос требует проверки различий source/target
Near/far transfer и domain generalization зависят от структуры задачи и распределительного сдвига. Поверхностное сходство не гарантирует совпадения причинных механизмов, единиц, ограничений или предпосылок. Аналогия формирует гипотезу; target-domain probe даёт evidence.

### S96-04 — Воздержание является частью надёжной компетентности
Selective prediction исследует trade-off между coverage и risk. Корректное воздержание при недостаточном evidence может быть лучше уверенного ответа. Но abstention policy также требует отдельной оценки: слишком частый отказ снижает полезность, слишком редкий — увеличивает риск.

## 3. Методологические ограничения

1. Метрики калибровки зависят от population, bins, sample size и distribution shift.
2. Evidence с зависимыми задачами не эквивалентно независимой репликации.
3. Domain generalization не гарантирует перенос на произвольный unseen domain.
4. Transfer taxonomy — аналитическая рамка, не автоматический алгоритм доказательства.
5. Human learning findings нельзя напрямую переносить на software agents без отдельной валидации.
6. Benchmark performance не доказывает operational readiness и не заменяет risk-specific validation.
7. OOD detection, uncertainty estimation и abstention — разные задачи с различными ошибками.
8. Нельзя выводить causal explanation из простой корреляции между source и target performance.

## 4. Связь с архитектурой

- AL-435: интегрированная эпистемическая self-model и knowledge/competence boundaries.
- AL-105: confidence calibration and metacognitive control.
- AL-034: model/skill update governance and regression control.
- AL-214: learner trajectory and mastery progression.
- AL-507: forecast/outcome evidence and attribution.
- AL-508: scoped competence dossiers, applicability envelopes and transfer-readiness contracts.
