# Research 129 — Cognitive Inquiry, Active Learning, Experimental Design and Information Gain

## Назначение
Научная опора для проектирования information-value selection, Bayesian experimental design, active learning, causal experimentation, reproducibility and scientific inquiry. Источники задают требования, но не доказывают универсальность одной стратегии.

## Источники
1. Lindley, D. V. (1956). On a Measure of the Information Provided by an Experiment. *The Annals of Mathematical Statistics*, 27(4), 986–1005. https://doi.org/10.1214/aoms/1177728069 — основа ожидаемой информации эксперимента.
2. Chaloner, K. & Verdinelli, I. (1995). Bayesian Experimental Design: A Review. *Statistical Science*, 10(3), 273–304. https://doi.org/10.1214/ss/1177009939 — Bayesian design, utility, priors and criteria.
3. Ryan, E. G. et al. (2016). A Review of Modern Computational Algorithms for Bayesian Optimal Design. *International Statistical Review*, 84(1), 128–154. https://doi.org/10.1111/insr.12107 — computational Bayesian optimal design.
4. Settles, B. (2009). *Active Learning Literature Survey*. University of Wisconsin–Madison, Technical Report 1648. https://minds.wisconsin.edu/handle/1793/60660 — uncertainty, committee disagreement, expected change, diversity and density sampling.
5. Lewis, D. D. & Gale, W. A. (1994). A Sequential Algorithm for Training Text Classifiers. https://doi.org/10.1007/978-1-4471-2099-5_1 — sequential query selection.
6. Cohn, D., Atlas, L. & Ladner, R. (1994). Improving Generalization with Active Learning. *Machine Learning*, 15, 201–221. https://doi.org/10.1007/BF00993277 — sample selection and generalization.
7. MacKay, D. J. C. (1992). Information-Based Objective Functions for Active Data Selection. *Neural Computation*, 4(4), 590–604. https://doi.org/10.1162/neco.1992.4.4.590 — information-based acquisition objectives and hypothesis-space assumptions.
8. Bickford Smith, F. et al. (2023). Prediction-Oriented Bayesian Active Learning. *AISTATS*, PMLR 206. https://proceedings.mlr.press/v206/bickfordsmith23a.html — EPIG: predictive information can differ from parameter information.
9. Chen, Y., Hassani, S. H. & Krause, A. (2017). Near-optimal Bayesian active learning with correlated and noisy tests. *Electronic Journal of Statistics*, 11, 4969–5017. https://doi.org/10.1214/17-EJS1336SI — dependence and noise between tests.
10. National Academies of Sciences, Engineering, and Medicine (2019). *Reproducibility and Replicability in Science*. https://doi.org/10.17226/25303 — protocols, reproducibility and transparency.
11. Hernán, M. A. & Robins, J. M. (2020). *Causal Inference: What If*. https://www.hsph.harvard.edu/miguel-hernan/causal-inference-book/ — target trials and causal design assumptions.
12. Pearl, J. (2009). *Causality: Models, Reasoning, and Inference* (2nd ed.). https://doi.org/10.1017/CBO9780511803161 — interventions and counterfactuals.
13. Fedorov, V. V. (1972). *Theory of Optimal Experiments*. Academic Press — optimal experimental design.
14. NIST/SEMATECH. *e-Handbook of Statistical Methods: Process Improvement and Designed Experiments*. https://www.itl.nist.gov/div898/handbook/ — experimental design, measurement and statistical practice.
15. Bürkner, P.-C. et al. (2024). Active Data Selection and Information Seeking. *Algorithms*, 17(3), 118. https://doi.org/10.3390/a17030118 — active sampling, information gain, biological exploration and resource-aware selection.

## Архитектурный синтез
- Information value определяется относительно конкретной гипотезы, параметра или решения; entropy reduction и decision value отвечают на разные вопросы.
- Bayesian design требует prior, likelihood, utility/criterion и observation model. Численный EIG без них создаёт ложную точность.
- Parameter information не всегда улучшает prediction; predictive information gain может быть более целевым критерием.
- Active-learning methods имеют разные предпосылки; uncertainty sampling не универсально оптимален.
- Отбор активной стратегией создаёт selection bias; evaluation требует отдельного независимого протокола.
- Качество эксперимента зависит от controls, sampling, measurement, stopping rules и воспроизводимости.
- Surprise инициирует проверку, но не доказывает новую гипотезу.
- Информационная ценность ограничена безопасностью, полномочиями, стоимостью, обратимостью и intended use.

## Ограничения
Оптимальный эксперимент зависит от модели и задачи. Активное обучение зависит от распределения, label quality, выборочной стратегии и целевой метрики. Источники не оправдывают автоматические физические действия, неограниченный сбор данных или самопереписывание. AL-541 является документальной спецификацией.
