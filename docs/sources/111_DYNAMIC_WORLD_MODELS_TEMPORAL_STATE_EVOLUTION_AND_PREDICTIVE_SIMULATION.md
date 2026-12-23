# Research 111 — Dynamic World Models, Temporal State Evolution and Predictive Simulation

**Date:** 2026-12-23 · **Purpose:** methodological basis for AL-AR04-523. Sources motivate architectural requirements; they do not validate IThink or establish the accuracy of any forecast or simulation.

## Source register

1. **Overlöper, P. J., Coelho, C. & Niggemann, O. (2026). Unsupervised state-learning for multivariate time series data: a survey and practical guidelines. _Artificial Intelligence Review_, 59, 224.** State representations, observable/latent states, discrete/continuous/hybrid modes, irregular sampling, missingness, uncertainty and leakage-free temporal evaluation. https://doi.org/10.1007/s10462-026-11704-5
2. **Pillonetto, G., Chen, T. & Ljung, L. (2026). A unified view of system identification in the learning era. _Nature Reviews Electrical Engineering_.** Dynamic model identification, finite/noisy data, model complexity, uncertainty propagation, long-horizon prediction and transferable dynamics. https://doi.org/10.1038/s44287-026-00345-z
3. **Data-driven prediction in dynamical systems: recent developments (2022). _Philosophical Transactions of the Royal Society A_.** Data-driven and data-assisted model discovery and prediction in complex dynamical systems. https://pmc.ncbi.nlm.nih.gov/articles/PMC9207538/
4. **Landgraf, D. et al. (2023). Probabilistic prediction methods for nonlinear systems with application to stochastic model predictive control. _Annual Reviews in Control_, 56, 100905.** Probabilistic uncertainty prediction for nonlinear systems and implications for predictive control. https://doi.org/10.1016/j.arcontrol.2023.100905
5. **An Overview of Systems-Theoretic Guarantees in Data-Driven Model Predictive Control (2024). _Annual Review of Control, Robotics, and Autonomous Systems_.** Stability, robustness and constraint satisfaction for data-driven predictive control; distinction between prediction and safe closed-loop guarantees. https://doi.org/10.1146/annurev-control-030323-024328
6. **A Survey of World Models for Physical AI with Uncertainty Representation and Control (2026). _Discover Artificial Intelligence_.** Taxonomy of explicit/latent and object-centric state, deterministic/stochastic dynamics, uncertainty sources and structural priors. https://doi.org/10.1007/s44163-026-02122-1
7. **Overview of knowledge reasoning for knowledge graph (2024). _Neurocomputing_, 585, 127571.** Temporal, causal and commonsense reasoning as distinct but related forms of knowledge-graph inference. https://doi.org/10.1016/j.neucom.2024.127571
8. **Modeling Events and Interactions through Temporal Processes: A Survey (2025). _Neurocomputing_, 653, 131191.** Continuous-time event sequences, point processes, event modeling, inference and estimation. https://doi.org/10.1016/j.neucom.2025.131191
9. **Modeling Events and Interactions through Temporal Processes — preprint (2023).** Foundations and taxonomy of simple, marked and spatio-temporal point processes. https://arxiv.org/abs/2303.06067
10. **Temporal Knowledge Graph Reasoning: A Survey of Representation Learning, Rule-based Learning, and Neural-Symbolic Hybrid Methods (2025; indexed 2026). IEEE DSC.** Temporal facts, interpolation and extrapolation, rule-based transparency and neural-symbolic tradeoffs. https://doi.org/10.1109/DSC67331.2025.00019
11. **Kalman, R. E. (1960). A New Approach to Linear Filtering and Prediction Problems. _Journal of Basic Engineering_, 82(1), 35–45.** State-space representation, filtering and prediction under linear-Gaussian assumptions. https://doi.org/10.1115/1.3662552
12. **Hamilton, J. D. (1989). A New Approach to the Economic Analysis of Nonstationary Time Series and the Business Cycle. _Econometrica_, 57(2), 357–384.** Regime-switching dynamic processes and nonstationary temporal behavior. https://doi.org/10.2307/1912559

## Methodological interpretation

- Sources 1–3 motivate explicit state semantics, uncertainty, model identification and temporal validation; latent summaries are not automatically interpretable physical state.
- Sources 4–6 motivate uncertainty-aware trajectories and the distinction between predictive performance and guarantees for real-world control or constraint satisfaction.
- Sources 7 and 10 motivate explicit temporal reasoning in shared knowledge representations while preserving causal and symbolic semantics.
- Sources 8–9 motivate event-time processes for continuous-time and irregular event sequences rather than forcing all observations into fixed time steps.
- Sources 11–12 provide classical foundations for state estimation, filtering, prediction and regime switching under declared assumptions.

The selected methods are not universally interchangeable. A Kalman filter's assumptions do not automatically hold for nonlinear, non-Gaussian or partially observed systems. Latent-state learning may be useful for predictive compression but requires semantic grounding before its variables are treated as world properties. Long-horizon forecasts require horizon-specific uncertainty and temporal validation. Predictive accuracy does not certify safe control.

## Open research questions

1. How can symbolic object/event state, continuous physical state, latent belief state and causal mechanism share one versioned representation without erasing their distinct semantics?
2. How should the system represent uncertain time, partial ordering, late evidence and unsynchronized clocks at scale?
3. How can state representations remain interpretable and identity-preserving when learned latent features are used for prediction?
4. How should continuous-time events and discrete state transitions coexist with multi-rate sensor streams?
5. How can uncertainty propagate across coupled causal models, dynamic state estimates and multi-step predictions without double-counting evidence?
6. How should forecast evaluation adapt to regime changes, nonstationarity, missing observations and changing event definitions?
7. How can scenario simulations expose model assumptions, numerical error and domain validity to human reviewers?
8. What evidence is necessary before a prediction model may support, but never independently authorize, a real-world control decision?
