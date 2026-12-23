# Research 112 — Active Perception, Attention and Information Acquisition

**Date:** 2026-12-23 · **Purpose:** methodological basis for AL-AR04-524. These sources motivate architectural distinctions; they do not validate IThink's future attention policy.

## Source register

1. **Parr, T., Friston, K. & Zeidman, P. (2024). Active Data Selection and Information Seeking. _Algorithms_, 17(3), 118.** Active data sampling, expected information gain, experimental design and resource-aware selection. https://doi.org/10.3390/a17030118
2. **Di Fiore, F., Nardelli, M. & Mainini, L. (2024). Active Learning and Bayesian Optimization: A Unified Perspective to Learn with a Goal. _Archives of Computational Methods in Engineering_, 31, 2985–3013.** Informativeness, representativeness, diversity, goal-conditioned acquisition and multiple imperfect oracles with different costs/reliability. https://doi.org/10.1007/s11831-024-10064-z
3. **Attaallah, B., Petitet, P. & Husain, M. (2025). Active information sampling in health and disease. _Neuroscience & Biobehavioral Reviews_, 175, 106197.** Information gathering under uncertainty and cost-benefit evaluation; clinical observations are not generalized as diagnoses of IThink or users. https://doi.org/10.1016/j.neubiorev.2025.106197
4. **Doyle, A. et al. (2025). Information-driven attentional capture. _Attention, Perception, & Psychophysics_, 87, 721–727.** Experience-dependent attentional capture and distinction between physical salience, goals and learned relevance. https://doi.org/10.3758/s13414-024-03008-z
5. **Cacciarelli, D. & Kulahci, M. (2024). Active learning for data streams: a survey. _Machine Learning_, 113, 185–239.** Sequential information selection in streaming settings under annotation and acquisition costs. https://doi.org/10.1007/s10994-023-06454-2
6. **Sloman, S. J., Bharti, A., Martinelli, J. & Kaski, S. (2024). Bayesian Active Learning in the Presence of Nuisance Parameters. _Proceedings of UAI 2024_, PMLR 244, 3245–3263.** Nuisance uncertainty and negative interference in active learning; acquisition budgets may need to balance target and nuisance variables. https://proceedings.mlr.press/v244/sloman24a.html
7. **Huan, X., Jagalur, J. & Marzouk, Y. (2024). Optimal Experimental Design: Formulations and Computations.** Survey of Bayesian/decision-theoretic design, information criteria, computation and sequential non-myopic design. https://arxiv.org/abs/2407.16212
8. **Bickford Smith, F., Foster, A. & Rainforth, T. (2024). Making Better Use of Unlabelled Data in Bayesian Active Learning. _Proceedings of AISTATS 2024_, PMLR 238.** Unlabelled data can affect both model learning and the decision about which information to acquire. https://proceedings.mlr.press/v238/bickford-smith24a.html
9. **Gottlieb, J. (2023). Emerging Principles of Attention and Information Demand. _Current Directions in Psychological Science_, 32(2).** Attention and information demand, expected information gain and the role of stimulus diagnosticity. https://doi.org/10.1177/09637214221142778
10. **Stanković, M. (2025). Systematic review of the value-driven attentional capture paradigm in visual attention studies: Evidence from 52 experiments. _Acta Psychologica_, 258, 105060.** Review of reward/value effects on attentional capture. https://doi.org/10.1016/j.actpsy.2025.105060
11. **Yang, H., Chen, C. & Wu, J.-L. (2025). Active learning of model discrepancy with Bayesian experimental design. _Computer Methods in Applied Mechanics and Engineering_, 118198.** Acquisition under model discrepancy and limitations of assuming a perfectly specified surrogate. https://doi.org/10.1016/j.cma.2025.118198
12. **A Helping Hand: A Survey About AI-Driven Experimental Design for Accelerating Scientific Research (2025). _Applied Sciences_, 15(9), 5208.** AI-supported experimental design, active learning and human/scientist decision support. https://doi.org/10.3390/app15095208

## Methodological interpretation

- Sources 1, 2 and 7 support goal-conditioned information acquisition and explicit expected information gain, while making clear that utility criteria depend on the target and task.
- Sources 2, 5 and 8 motivate sequential acquisition, multiple imperfect sources, streaming constraints and the importance of considering information already present in unlabelled or existing data.
- Sources 3, 4, 9 and 10 motivate treating attention as selective and influenced by both goals and learned/value-driven salience; salience is not equivalent to truth or task relevance.
- Sources 6 and 11 motivate representing nuisance variables and model discrepancy rather than assuming acquisition-value models are perfectly specified.
- Sources 7 and 12 motivate explicit design objectives, resource constraints, sequential decisions and human oversight in consequential experiments.

Expected information gain is not a universal objective: it may reward learning about variables irrelevant to the task. Decision value, risk, source reliability, dependence, fairness, latency and cost must remain explicit. An acquisition method may be useful but unauthorized; permission and safety are hard constraints. Scientific experiment design remains under AL-519 and domain authorization.

## Open research questions

1. How can one shared attention controller arbitrate thousands of heterogeneous tasks without starvation or excessive context switching?
2. How should the system estimate decision value when user utility and downstream consequences are uncertain?
3. How can source dependence be estimated when upstream provenance is incomplete?
4. How should attention policy balance rare high-impact hazards against frequent low-impact signals?
5. How can attention be resistant to adversarial salience and prompt injection without suppressing genuine novelty?
6. How should active acquisition operate under partial observability, delayed outcomes and nonstationary environments?
7. How can acquisition-policy calibration be evaluated independently from the quality of the underlying knowledge model?
8. Which decisions should trigger user clarification rather than inference, and how should interruption cost be estimated?
