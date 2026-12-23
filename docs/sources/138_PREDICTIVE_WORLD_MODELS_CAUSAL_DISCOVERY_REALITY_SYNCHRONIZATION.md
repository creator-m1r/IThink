# Research 138 — Predictive World Models, Causal Discovery and Reality Synchronization

## Назначение
Научно-инженерная основа AL-550: world models, state estimation, data assimilation, causal discovery, nonstationary time series, predictive calibration, causal identifiability, temporal synchronization and evaluation. Эти публикации обосновывают проектные различения, но не подтверждают реализацию IThink.

## Источники
1. Ding, J. et al. (2024). Understanding World or Predicting Future? A Comprehensive Survey of World Models. arXiv:2411.14499. https://arxiv.org/abs/2411.14499 — обзор моделей мира как представлений состояния и динамики.
2. Wang, L. et al. (2024). A survey of causal discovery based on functional causal model. *Engineering Applications of Artificial Intelligence*, 133, 108258. https://doi.org/10.1016/j.engappai.2024.108258 — функциональные причинные модели, предположения и нерешённые вопросы.
3. Sadeghi, A., Gopal, A. & Fesanghary, M. (2025). Causal discovery from nonstationary time series. *International Journal of Data Science and Analytics*, 19, 33–59. https://doi.org/10.1007/s41060-024-00679-7 — причинное открытие в нестационарных временных рядах.
4. Brouillard, P. et al. (2024). The Landscape of Causal Discovery Data: Grounding Causal Discovery in Real-World Applications. arXiv:2412.01953. https://arxiv.org/abs/2412.01953 — ограничения synthetic-only benchmarks и реальные доменные данные.
5. Petri, F., Asprino, L. & Gangemi, A. (2025). Learning Local Causal World Models with State Space Models and Attention. arXiv:2505.02074. https://arxiv.org/abs/2505.02074 — локальные причинные модели динамики.
6. Stein, G., Shadaydeh, M. & Denzler, J. (2024). Embracing the black box: Heading towards foundation models for causal discovery from time series data. arXiv:2402.09305. https://arxiv.org/abs/2402.09305 — causal pretraining и ограничения переноса между динамиками.
7. Wikle, C. K. & Berliner, L. M. (2007). A Bayesian tutorial for data assimilation. *Physica D*, 230(1–2), 1–16. https://doi.org/10.1016/j.physd.2006.09.017 — байесовское объединение наблюдений и научной информации.
8. Schölkopf, B., Lei, A. & Posner, I. (2025). Causal Discovery for Modular World Models. OpenReview. https://openreview.net/pdf/bd34ce79f46582bb1e55d7a699596b087dba3985.pdf — модульные причинные динамические модели и перенос механизмов.
9. Balsells-Rodas, C. et al. (2025). Causal Discovery from Conditionally Stationary Time Series. *Proceedings of Machine Learning Research*, 267. https://raw.githubusercontent.com/mlresearch/v267/main/assets/balsells-rodas25a/balsells-rodas25a.pdf — state-dependent causal inference для условно стационарных рядов.
10. Pearl, J. (2009). *Causality: Models, Reasoning, and Inference* (2nd ed.). Cambridge University Press. https://doi.org/10.1017/CBO9780511803161 — структурные причинные модели, вмешательства и контрфактические выводы.
11. Peters, J., Janzing, D. & Schölkopf, B. (2017). *Elements of Causal Inference*. MIT Press. https://mitpress.mit.edu/9780262037310/elements-of-causal-inference/ — causal discovery, invariance and causal learning.
12. Kalman, R. E. (1960). A New Approach to Linear Filtering and Prediction Problems. *Journal of Basic Engineering*, 82(1), 35–45. https://doi.org/10.1115/1.3662552 — оценивание состояния и фильтрация динамических систем.
13. Durbin, J. & Koopman, S. J. (2012). *Time Series Analysis by State Space Methods* (2nd ed.). Oxford University Press. https://global.oup.com/academic/product/time-series-analysis-by-state-space-methods-9780199641178 — state-space models, filtering and smoothing.
14. Gama, J. et al. (2014). A survey on concept drift adaptation. *ACM Computing Surveys*, 46(4), Article 44. https://doi.org/10.1145/2523813 — обнаружение и адаптация к concept drift.
15. Overlöper, P. J., Coelho, C. & Niggemann, O. (2026). Unsupervised state-learning for multivariate time series data: a survey and practical guidelines. *Artificial Intelligence Review*, 59, 224. https://doi.org/10.1007/s10462-026-11704-5 — скрытые состояния, режимы и представления временных рядов.

## Дополнительные материалы, требующие отдельной оценки зрелости
- Ng, W. C. et al. (2026). Predicting representations, modeling worlds, recovering causes: A critical review of JEPA, world models, and causal representation learning. https://www.sciencedirect.com/science/article/pii/S0925231226026779 — полезная критика смешения prediction, control и intervention sufficiency; публикация проверяется по окончательной библиографической версии.
- WorldPrediction (ICML 2025 Workshop). Benchmark for High-level World Modeling and Long-horizon Procedural Planning. https://openreview.net/pdf?id=3GuGN0bacr — benchmark для переходов состояний и высокоуровневого планирования.

## Синтез
- World model must be evaluated for state representation, prediction, control and intervention separately.
- Data assimilation combines observations with model knowledge but must preserve source provenance and observation time.
- Causal discovery relies on assumptions; nonstationarity, latent confounding, selection and measurement error can invalidate conclusions.
- Real-world causal discovery requires realistic domain data and explicit evaluation beyond synthetic toy datasets.
- State-space filtering and smoothing provide useful temporal machinery, but smoothing must not conceal genuine abrupt changes.
- Drift detection is a diagnostic signal, not automatic permission to replace a model.
- Prediction vintages and outcomes must be retained separately to measure calibration and model error honestly.

## Ограничения
Различные источники используют разные определения world model, causal sufficiency and identifiability. Успех на synthetic benchmarks не доказывает переносимость в реальность. Predictive accuracy does not establish causal understanding. AL-550 требует доменной валидации, интервенционных данных там, где они этически и практически допустимы, и независимой проверки.
