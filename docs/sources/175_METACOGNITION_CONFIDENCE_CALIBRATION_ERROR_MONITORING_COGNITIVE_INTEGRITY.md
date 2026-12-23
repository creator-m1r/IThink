# Research 175 — Metacognition, confidence calibration, error monitoring and cognitive integrity

Curated references for AL-AR04-587. The sources cover metacognitive monitoring and control, confidence calibration and resolution, signal detection, error monitoring, proper scoring rules, selective prediction, uncertainty communication in language models, AI risk and evaluation.

1. Nelson, T. O., & Narens, L. (1990). Metamemory: A theoretical framework and new findings. Psychology of Learning and Motivation, 26, 125–173. https://doi.org/10.1016/S0079-7421(08)60053-5

2. Flavell, J. H. (1979). Metacognition and cognitive monitoring. American Psychologist, 34(10), 906–911. https://doi.org/10.1037/0003-066X.34.10.906

3. Fleming, S. M., & Lau, H. (2014). How to measure metacognition. Frontiers in Human Neuroscience, 8, 443. https://doi.org/10.3389/fnhum.2014.00443

4. Koriat, A. (1997). Monitoring one's own knowledge during study: A cue-utilization approach. Journal of Experimental Psychology: General, 126(4), 349–370. https://doi.org/10.1037/0096-3445.126.4.349

5. Maniscalco, B., & Lau, H. (2012). A signal detection theoretic approach for estimating metacognitive sensitivity. Consciousness and Cognition, 21(1), 422–430. https://doi.org/10.1016/j.concog.2011.09.021

6. Yeung, N., & Summerfield, C. (2012). Metacognition in human decision-making: Confidence and error monitoring. Philosophical Transactions B, 367, 1310–1321. https://doi.org/10.1098/rstb.2011.0416

7. Öztel, T., & Balcı, F. (2024). Metric error monitoring as a component of metacognitive processing. European Journal of Neuroscience, 59(5), 807–821. https://doi.org/10.1111/ejn.16182

8. Behrendt, M.-G., et al. (2024). Relation of life sciences students’ metacognitive monitoring to neural activity during biology error detection. npj Science of Learning, 9, 16. https://www.nature.com/articles/s41539-024-00231-z

9. Grabman, J. H., & Dodson, C. S. (2024). Unskilled, underperforming, or unaware? Cognition, 242, 105659. https://doi.org/10.1016/j.cognition.2023.105659

10. Charles, L., et al. (2025). Optimal metacognitive decision strategies in signal detection theory. Psychonomic Bulletin & Review. https://doi.org/10.3758/s13423-024-02510-7

11. Steyvers, M., Belem, C., & Smyth, P. (2025). Improving Metacognition and Uncertainty Communication in Language Models. arXiv:2510.05126. https://arxiv.org/abs/2510.05126

12. Metacognition and Uncertainty Communication in Humans and Large Language Models (2025). Current Directions in Psychological Science. https://journals.sagepub.com/doi/10.1177/09637214251391158

13. Predictive metacognition: a neuro-computational framework for self-monitoring in large language models (2026). Scientific Reports. https://www.nature.com/articles/s41598-026-54840-2

14. Generalization of fine-tuned uncertainty communication and metacognition in large language models (2026). Nature Machine Intelligence. https://www.nature.com/articles/s44488-026-00030-y

15. Guo, C., Pleiss, G., Sun, Y., & Weinberger, K. Q. (2017). On calibration of modern neural networks. ICML. https://proceedings.mlr.press/v70/guo17a.html

16. Naeini, M. P., Cooper, G. F., & Hauskrecht, M. (2015). Obtaining well calibrated probabilities using Bayesian binning. AAAI. https://doi.org/10.1609/aaai.v29i1.9602

17. DeGroot, M. H., & Fienberg, S. E. (1983). The comparison and evaluation of forecasters. The Statistician, 32, 12–22. https://doi.org/10.2307/2987588

18. Gneiting, T., & Raftery, A. E. (2007). Strictly proper scoring rules, prediction, and estimation. JASA, 102(477), 359–378. https://doi.org/10.1198/016214506000001437

19. Brier, G. W. (1950). Verification of forecasts expressed in terms of probability. Monthly Weather Review, 78(1), 1–3. https://doi.org/10.1175/1520-0493(1950)078<0001:VOFEIT>2.0.CO;2

20. Murphy, A. H. (1973). A new vector partition of the probability score. Journal of Applied Meteorology, 12, 595–600. https://doi.org/10.1175/1520-0450(1973)012<0595:ANVPOT>2.0.CO;2

21. Geifman, Y., & El-Yaniv, R. (2017). Selective classification for deep neural networks. NeurIPS. https://arxiv.org/abs/1705.08500

22. Geifman, Y., & El-Yaniv, R. (2019). SelectiveNet: A deep neural network with an integrated reject option. ICML. https://proceedings.mlr.press/v97/geifman19a.html

23. Ribeiro, M. T., Singh, S., & Guestrin, C. (2016). Why should I trust you? KDD. https://doi.org/10.1145/2939672.2939778

24. Amodei, D., et al. (2016). Concrete Problems in AI Safety. arXiv:1606.06565. https://arxiv.org/abs/1606.06565

25. NIST (2023). Artificial Intelligence Risk Management Framework (AI RMF 1.0). https://doi.org/10.6028/NIST.AI.100-1

26. NIST (2024). Artificial Intelligence Risk Management Framework: Generative AI Profile. https://doi.org/10.6028/NIST.AI.600-1

27. ISO/IEC (2023). ISO/IEC 23894:2023 Information technology — Artificial intelligence — Guidance on risk management. https://www.iso.org/standard/77304.html

28. Fleming, S. M. (2024). Metacognition and confidence: A review of current research and perspectives. Current Directions in Psychological Science.

## Research synthesis

Metacognitive monitoring and metacognitive control are related but distinct. Confidence calibration and confidence discrimination/resolution are also distinct and require separate evaluation. Calibration needs outcome data, sufficient sample size, task-specific distributions and transparent metrics; average confidence alone cannot establish reliability. Proper scoring rules evaluate probabilistic forecasts, while selective prediction must report both error risk and coverage. Self-assessment is fallible: independent evidence, formal checking, external measurements and human review may be needed. Recent studies of language models suggest that uncertainty communication can improve, but gains may be task-specific and do not imply universal introspective access or guaranteed correctness.

These references inform architecture and validation design. They do not prove that the proposed IThink implementation exists or is calibrated.
