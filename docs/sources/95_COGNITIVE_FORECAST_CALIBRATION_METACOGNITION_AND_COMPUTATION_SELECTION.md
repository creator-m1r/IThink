# Research 95 — Калибровка вероятностных прогнозов, метакогниция и обучение выбору вычислений

**Связанный пакет:** AL-AR04-507. **Записей:** 16 источников; 16 уникальных URL; 4 синтеза.  
**Статус:** библиографический и концептуальный синтез для проектирования; не является независимой проверкой IThink.

## Bibliography

1. **Brier, G. W. (1950). Verification of Forecasts Expressed in Terms of Probability. Monthly Weather Review, 78, 1–3.** https://doi.org/10.1175/1520-0493(1950)078%3C0001:VOFETI%3E2.0.CO;2  
   Основание: квадратичная оценка вероятностных прогнозов; ограничения зависят от корректного определения события и выборки.

2. **Murphy, A. H. (1973). A New Vector Partition of the Probability Score. Journal of Applied Meteorology, 12, 595–600.** https://doi.org/10.1175/1520-0450(1973)012%3C0595:ANVPOT%3E2.0.CO;2  
   Основание: разложение вероятностного score на компоненты uncertainty, reliability и resolution.

3. **Dawid, A. P. (1982). The Well-Calibrated Bayesian. Journal of the American Statistical Association, 77(379), 605–610.** https://doi.org/10.1080/01621459.1982.10477856  
   Основание: статистическая калибровка вероятностных прогнозов и conditional calibration.

4. **Gneiting, T. & Raftery, A. E. (2007). Strictly Proper Scoring Rules, Prediction, and Estimation. Journal of the American Statistical Association, 102(477), 359–378.** https://doi.org/10.1198/016214506000001437  
   Основание: proper scoring rules и связь вероятностного прогнозирования с оценкой распределений.

5. **Niculescu-Mizil, A. & Caruana, R. (2005). Predicting Good Probabilities with Supervised Learning. ICML 2005.** https://doi.org/10.1145/1102351.1102430  
   Основание: эмпирические методы улучшения вероятностных оценок; зависимость калибровки от модели и метода обучения.

6. **Guo, C., Pleiss, G., Sun, Y. & Weinberger, K. Q. (2017). On Calibration of Modern Neural Networks. ICML 2017.** https://proceedings.mlr.press/v70/guo17a.html  
   Основание: пост-hoc calibration, temperature scaling и наблюдаемая miscalibration современных нейросетей.

7. **Kuleshov, V., Fenner, N. & Ermon, S. (2018). Accurate Uncertainties for Deep Learning Using Calibrated Regression. ICML 2018.** https://proceedings.mlr.press/v80/kuleshov18a.html  
   Основание: калибровка прогнозных интервалов и регрессионной неопределённости.

8. **Lakshminarayanan, B., Pritzel, A. & Blundell, C. (2017). Simple and Scalable Predictive Uncertainty Estimation Using Deep Ensembles. NeurIPS 2017.** https://papers.nips.cc/paper/2017/hash/9ef2ed4b7fd2c810847ffa5fa85bce38-Abstract.html  
   Основание: ансамбли как практический способ оценки predictive uncertainty; не гарантия калибровки при distribution shift.

9. **Ovadia, Y. et al. (2019). Can You Trust Your Model's Uncertainty? Evaluating Predictive Uncertainty Under Dataset Shift. NeurIPS 2019.** https://papers.nips.cc/paper/2019/hash/8558cb408c1d76621371888657d2eb1d-Abstract.html  
   Основание: uncertainty estimation и калибровка при сдвиге распределения.

10. **Fleming, S. M. & Lau, H. (2014). How to Measure Metacognition. Frontiers in Human Neuroscience, 8:443.** https://doi.org/10.3389/fnhum.2014.00443  
    Основание: различие метакогнитивной чувствительности, bias и accuracy; ограничения метрик.

11. **Maniscalco, B. & Lau, H. (2012). A Signal Detection Theoretic Approach for Estimating Metacognitive Sensitivity from Confidence Ratings. Consciousness and Cognition, 21(1), 422–430.** https://doi.org/10.1016/j.concog.2011.09.021  
    Основание: оценка метакогнитивной чувствительности отдельно от объектной точности с помощью meta-d'.

12. **Callaway, F., Gul, S., Krueger, P. M., Griffiths, T. L. & Lieder, F. (2018). Learning to Select Computations. arXiv:1711.06892.** https://arxiv.org/abs/1711.06892  
    Основание: обучаемое приближение к выбору вычислений в bounded rational metareasoning; исследовательский метод, не универсальная runtime-схема.

13. **Lieder, F. & Griffiths, T. L. (2017). Strategy Selection as Rational Metareasoning. Psychological Review, 124(6), 762–794.** https://doi.org/10.1037/rev0000075  
    Основание: выбор стратегий с учётом ожидаемого качества результата и затрат вычислений.

14. **Russell, S. & Wefald, E. (1991). Principles of Metareasoning. Artificial Intelligence, 49, 361–395.** https://doi.org/10.1016/0004-3702(91)90015-C  
    Основание: вычисление как действие, имеющее стоимость и ожидаемое влияние на последующее решение.

15. **Manheim, D. & Garrabrant, S. (2019). Categorizing Variants of Goodhart's Law. arXiv:1803.04585.** https://arxiv.org/abs/1803.04585  
    Основание: типология деградации proxy metrics при оптимизации; концептуальный материал для anti-gaming controls.

16. **Amodei, D. et al. (2016). Concrete Problems in AI Safety. arXiv:1606.06565.** https://arxiv.org/abs/1606.06565  
    Основание: reward hacking, side effects, distribution shift, scalable oversight и другие классы рисков; исследовательская постановка, не исчерпывающий стандарт.

## Synthesis records

### 1. Calibration is conditional, not universal
Вероятностный прогноз может быть калиброван в одной популяции и некалиброван в другой. Любое утверждение о качестве должно содержать cohort, horizon, target definition, model revision, context и uncertainty. Сдвиг распределения не устраняется простым пересчётом средней ошибки.

### 2. Calibration is not discrimination, accuracy or utility
Правильная средняя частота не гарантирует, что система различает лёгкие и трудные случаи; высокий rank correlation не гарантирует правильные вероятности; accuracy на отдельном случае не характеризует calibration. Decision utility зависит от последствий и ограничений, а не только от score.

### 3. Rational metareasoning needs calibrated inputs
Выбор вычисления опирается на прогнозы вероятности улучшения, величины улучшения и стоимости. Ошибка в любом компоненте способна изменить решение продолжать или остановиться. Поэтому AL-507 предоставляет измерительные evidence packages, но не заменяет AL-045.

### 4. Goodhart protection requires independent objectives and governance
Одна метрика может быть улучшена без улучшения реального результата. Нужны заранее определённые primary targets, независимые holdout-наборы, сохранение негативных исходов, многомерные ограничения, проверка leakage и управляемое утверждение через AL-310. Ни score, ни reward не являются определением истины.

## Transfer limitations

- Калибровка классификатора не переносится автоматически на прогнозы времени, стоимости, качества рассуждения или пользы вычисления.
- Метрики confidence в психологии человека не доказывают наличие аналогичного механизма в программной системе.
- Калибровка на benchmark не доказывает реальную применимость вне benchmark.
- Методы uncertainty при distribution shift требуют контекстной проверки и не гарантируют обнаружение всех сдвигов.
- Rational metareasoning papers описывают формальные модели/эксперименты, а не завершённый универсальный контроллер.
- Goodhart и reward-hacking типологии являются основаниями для threat modeling, а не доказательством того, что конкретная реализация защищена.

