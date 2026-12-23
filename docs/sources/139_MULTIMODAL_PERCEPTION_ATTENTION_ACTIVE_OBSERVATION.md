# Research 139 — Multimodal Perception, Attention and Active Observation

## Назначение
Источники для AL-551: multimodal learning, multisensory integration, active perception, visual attention, information gain, predictive processing, scene understanding, object permanence and robustness under missing modalities. Ссылки используются как научная основа проектных ограничений, а не как доказательство реализации IThink.

## Источники
1. Baltrušaitis, T., Ahuja, C. & Morency, L.-P. (2019). Multimodal Machine Learning: A Survey and Taxonomy. *IEEE TPAMI*, 41(2), 423–443. https://doi.org/10.1109/TPAMI.2018.2798607 — представления, alignment, fusion and co-learning.
2. Ma, M. et al. (2022). Are Multimodal Transformers Robust to Missing Modality? *Proceedings of ACL 2022*. https://aclanthology.org/2022.acl-long.341/ — устойчивость к отсутствующим каналам.
3. Tsai, Y.-H. H. et al. (2019). Multimodal Transformer for Unaligned Multimodal Language Sequences. *ACL 2019*. https://aclanthology.org/P19-1656/ — alignment асинхронных модальностей.
4. Neverova, N. et al. (2016). ModDrop: adaptive multi-modal gesture recognition. *IEEE TPAMI*, 38(8), 1692–1706. https://doi.org/10.1109/TPAMI.2015.2461544 — обучение и устойчивость при выпадении модальностей.
5. Ognibene, D. & Demiris, Y. (2013). Towards active curiosity-driven learning: a robotics architecture. *International Journal of Social Robotics*, 5, 367–386. https://doi.org/10.1007/s12369-013-0196-8 — активное получение информации и роботизированное внимание.
6. Bajcsy, R. (1988). Active perception. *Proceedings of the IEEE*, 76(8), 996–1005. https://doi.org/10.1109/5.5968 — восприятие как активный процесс выбора наблюдения.
7. Friston, K. (2010). The free-energy principle: a unified brain theory? *Nature Reviews Neuroscience*, 11, 127–138. https://doi.org/10.1038/nrn2787 — предсказание, ошибка и внимание в рамках predictive processing; теоретическая позиция, не универсальный консенсус.
8. Itti, L. & Koch, C. (2001). Computational modelling of visual attention. *Nature Reviews Neuroscience*, 2, 194–203. https://doi.org/10.1038/35058500 — bottom-up salience и computational attention.
9. Corbetta, M. & Shulman, G. L. (2002). Control of goal-directed and stimulus-driven attention in the brain. *Nature Reviews Neuroscience*, 3, 201–215. https://doi.org/10.1038/nrn755 — goal-directed и stimulus-driven внимание.
10. Wolfe, J. M. & Horowitz, T. S. (2017). Five factors that guide attention in visual search. *Nature Human Behaviour*, 1, 0058. https://doi.org/10.1038/s41562-017-0058 — факторы визуального поиска и внимания.
11. Frintrop, S., Rome, E. & Christensen, H. I. (2010). Computational Visual Attention Systems and Their Cognitive Foundations: A Survey. *ACM Transactions on Applied Perception*, 7(1), Article 6. https://doi.org/10.1145/1658349.1658355 — обзор вычислительных моделей внимания.
12. Settles, B. (2012). *Active Learning*. Morgan & Claypool. https://doi.org/10.2200/S00429ED1V01Y201207AIM018 — выбор информативных наблюдений и value of information.
13. MacKay, D. J. C. (1992). Information-based objective functions for active data selection. *Neural Computation*, 4(4), 590–604. https://doi.org/10.1162/neco.1992.4.4.590 — информационная ценность активного выбора данных.
14. Yuille, A. & Kersten, D. (2006). Vision as Bayesian inference: analysis by synthesis? *Trends in Cognitive Sciences*, 10(7), 301–308. https://doi.org/10.1016/j.tics.2006.05.002 — гипотезы восприятия, неопределённость и реконструкция.
15. O'Regan, J. K. & Noë, A. (2001). A sensorimotor account of vision and visual consciousness. *Behavioral and Brain Sciences*, 24(5), 939–973. https://doi.org/10.1017/S0140525X01000115 — активное сенсомоторное взаимодействие; теоретическая позиция.

## Синтез
- Multimodal systems need explicit representation, alignment and fusion; a single embedding does not eliminate modality-specific uncertainty.
- Missing modality robustness is a first-class property, not an edge case.
- Active perception selects actions/observations to improve the next percept; it must be bounded by authorization and cost.
- Goal-directed attention and stimulus-driven salience are distinct influences and may compete.
- Information gain is useful but not equivalent to task utility or permission.
- Perceptual hypotheses should retain alternatives, especially under occlusion, ambiguity and asynchronous acquisition.
- Predictive-processing accounts are useful conceptual frameworks but should not be treated as settled universal explanations of cognition.

## Ограничения
Multimodal benchmarks often underrepresent real sensor faults, temporal drift, privacy constraints and rare events. Cognitive theories of attention disagree in details. AL-551 therefore specifies observable interfaces and evaluation criteria rather than claiming biological equivalence or human-like consciousness.

## Дополненные источники и инженерные ограничения
16. Zhang, Q. et al. (2026). Multimodal fusion on low-quality data: A comprehensive survey. *Information Fusion*, 104437. https://doi.org/10.1016/j.inffus.2026.104437 — шумные, неполные, несбалансированные и динамически меняющиеся модальности. <https://www.sciencedirect.com/science/article/pii/S1566253526003179>
17. Devulapally, A. et al. (2026). A review of event-based vision sensor fusion: architectures, evaluation and robustness challenges. *Neuromorphic Computing and Engineering*, 6, 022003. https://doi.org/10.1088/2634-4386/ae7f47 — timestamping, calibration, dropout stress tests, latency and energy-aware evaluation. <https://iopscience.iop.org/article/10.1088/2634-4386/ae7f47>
18. A Survey of Multimodal Learning Analytics: Data, Methods, Systems, and Responsible Deployment (2026). *Future Internet*, 18(3), 115. https://www.mdpi.com/1999-5903/18/3/115 — cross-modal confounding, evidence trail, missingness, fairness and privacy burden.
19. Active Visual Perception: Opportunities and Challenges (2026). *Sensors*, 26(20), 6544. https://www.mdpi.com/1424-8220/26/20/6544 — связывает semantic relevance с observability, uncertainty, feasibility and evidence verification.
20. From Modality Performance to Graceful Degradation: A PRISMA 2020 Systematic Review of Sensor Architectures for Autonomous Vehicles (2026). *Sensors*, 26(16), 5316. https://www.mdpi.com/1424-8220/26/16/5316 — common-mode degradation, sensor ablation, calibration drift, field-of-view loss and dynamic reliability.

Эти работы усиливают требования AL-551 к common-mode failure, ablation, modality attribution, low-quality streams, latency/energy, synthetic imputation labeling and privacy burden. Публикационные метаданные отдельных материалов 2026 года должны быть перепроверены при последующей библиографической ревизии.
