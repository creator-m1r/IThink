# Research 137 — Hierarchical Planning, Counterfactual Simulation and Adaptive Plan Repair

## Назначение
Научно-инженерная база AL-549: hierarchical task network planning, causal/model-based planning, plan repair, replanning, robust planning, execution monitoring and predictive uncertainty. Источники обосновывают проектные механизмы, но не являются проверкой реализации IThink.

## Источники
1. Georgievski, I. & Aiello, M. (2015). HTN planning: Overview, comparison, and beyond. *Artificial Intelligence*, 222, 124–156. https://doi.org/10.1016/j.artint.2015.02.002 — обзор формализмов HTN, декомпозиции, выразительности и применимости.
2. Bercher, P., Sreedharan, S. & Vallati, M. (2025). A Survey on Model Repair in AI Planning. IJCAI 2025, 10371–10380. https://doi.org/10.24963/ijcai.2025/1152 — survey по исправлению неточных/неполных моделей планирования.
3. Percassi, F., Castellanos-Paez, S., Rombourg, R. & Vallati, M. (2025). An Approach to Quantify Plans Robustness in Real-world Applications. IJCAI 2025, 8600–8607. https://doi.org/10.24963/ijcai.2025/956 — устойчивость плана при шуме и возмущениях.
4. Höller, D., Behnke, G., Bercher, P. & Biundo, S. (2018). HTN Plan Repair Using Unmodified Planning Systems. HPlan 2018. https://www.hierarchical-task.net/publications/hplan/HPlanProceedings-2018.pdf — локальный ремонт и сохранение структурных ограничений HTN.
5. Bercher, P. et al. (2020). The PANDA Framework for Hierarchical Planning. KI — Künstliche Intelligenz. https://doi.org/10.1007/s13218-020-00699-y — архитектура hierarchical planning, decomposition and plan repair.
6. Harris, C. A., Hawes, N. & Dearden, R. (2021). Online plan modification in uncertain resource-constrained environments. *Robotics and Autonomous Systems*. https://doi.org/10.1016/j.robot.2021.103726 — онлайн-адаптация плана при неопределённости ресурсов.
7. Gershman, S. J. (2017). Reinforcement Learning and Causal Models. In *The Oxford Handbook of Causal Reasoning*, 295–306. https://doi.org/10.1093/oxfordhb/9780199399550.013.20 — причинные модели и model-based planning.
8. Ghallab, M., Nau, D. & Traverso, P. (2004). *Automated Planning: Theory and Practice*. Morgan Kaufmann. — формальные основы планирования, действий, ограничений и причинных связей.
9. Nau, D. et al. (2003). SHOP2: An HTN Planning System. *Journal of Artificial Intelligence Research*, 20, 379–404. https://doi.org/10.1613/jair.1145 — практическая реализация hierarchical task network planning.
10. Erol, K., Hendler, J. & Nau, D. S. (1994). HTN Planning: Complexity and Expressivity. AAAI. https://www.aaai.org/Papers/AAAI/1994/AAAI94-036.pdf — формальная выразительность и сложность HTN.
11. Kambhampati, S. (1990). Mapping and Retrieval during Plan Reuse: A Validation Structure Based Approach. AAAI. https://www.aaai.org/Papers/AAAI/1990/AAAI90-112.pdf — проверка и адаптация повторно используемых планов.
12. Fox, M. & Long, D. (2003). PDDL2.1: An Extension to PDDL for Expressing Temporal Planning Domains. *JAIR*, 20, 61–124. https://doi.org/10.1613/jair.1129 — временные и числовые ограничения в планировании.
13. Pearl, J. (2009). *Causality: Models, Reasoning, and Inference* (2nd ed.). Cambridge University Press. https://doi.org/10.1017/CBO9780511803161 — структурные причинные модели и контрфактические рассуждения.
14. Sutton, R. S. & Barto, A. G. (2018). *Reinforcement Learning: An Introduction* (2nd ed.). MIT Press. http://incompleteideas.net/book/the-book-2nd.html — model-based prediction, planning and uncertainty.
15. Russell, S. & Norvig, P. (2021). *Artificial Intelligence: A Modern Approach* (4th ed.). Pearson. https://aima.cs.berkeley.edu/ — search, planning, uncertainty, decision-making and model-based reasoning.

## Синтез для AL-549
- HTN decomposition gives a formal bridge from strategic tasks to primitive operations, but method applicability and hierarchy constraints must remain explicit.
- A plan model is always an approximation; monitoring compares predicted preconditions/effects with observations.
- Repair and replanning are different operations. Repair preserves useful structure and executed history; replanning replaces future structure when assumptions or hierarchy are invalid.
- Robustness is relative to declared perturbations and goal tolerance, not an absolute guarantee.
- Counterfactual reasoning requires a baseline, explicit intervention and causal assumptions; plausible narrative alone is not causal evidence.
- Resource uncertainty and runtime observations motivate online plan modification and bounded contingency handling.
- Prediction calibration, uncertainty and action authorization remain distinct dimensions.

## Ограничения
Публикации исследуют разные домены и формализмы; ни одна не подтверждает универсальную оптимальность или безопасность единого планировщика. Контрфактическая модель может быть неверной; robustness metric зависит от perturbation distribution; HTN method library may be incomplete. AL-549 требует отдельной эмпирической проверки и не заявляет runtime capability.
