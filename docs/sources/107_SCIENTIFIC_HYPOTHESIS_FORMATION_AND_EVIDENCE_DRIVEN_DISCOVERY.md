# Research 107 — Scientific Hypothesis Formation, Discrimination and Evidence-Driven Discovery

**Date:** 2026-12-23 · **Purpose:** research basis for AL-AR04-519. The sources motivate methodological requirements; they do not validate IThink's implementation or any generated hypothesis.

## Source register

1. **National Academies of Sciences, Engineering, and Medicine (2019). _Reproducibility and Replicability in Science_.** Scientific inquiry links hypotheses, evidence, logic, uncertainty, transparent methods and scrutiny; distinguishes exploratory from confirmatory analysis and computational reproducibility from empirical replication. https://doi.org/10.17226/25303
2. **National Academies of Sciences, Engineering, and Medicine (2024). _Understanding and Addressing Misinformation About Science_.** Describes the roles of hypotheses, evidence, reasoning, uncertainty, challenge and revision in scientific inquiry. https://doi.org/10.17226/27894
3. **Huang, K., Jin, Y., Li, R., Li, M. Y., Candès, E., & Leskovec, J. (2025). Automated Hypothesis Validation with Agentic Sequential Falsifications. _Proceedings of ICML 2025_, PMLR 267.** A recent framework for turning abstract hypotheses into measurable implications and sequential falsification tests; its guarantees are method-specific and must not be generalized without checking assumptions. https://proceedings.mlr.press/v267/huang25n.html
4. **Klahr, D., & Dunbar, K. (1988). Dual space search during scientific reasoning. _Cognitive Science, 12_(1), 1–48.** Classic account of coordinated hypothesis-space and experiment-space search in scientific discovery. https://doi.org/10.1207/s15516709cog1201_1
5. **Klayman, J., & Ha, Y.-W. (1987). Confirmation, disconfirmation, and information in hypothesis testing. _Psychological Review, 94_(2), 211–228.** Examines strategies for testing hypotheses and why test selection must be evaluated against the information it can provide. https://doi.org/10.1037/0033-295X.94.2.211
6. **Mayo, D. G. (2018). _Statistical Inference as Severe Testing: How to Get Beyond the Statistics Wars_. Cambridge University Press.** Develops severe testing as a way to assess whether a procedure would probably detect relevant errors if a claim were false. https://doi.org/10.1017/9781107286184
7. **Popper, K. R. (1959/2002). _The Logic of Scientific Discovery_. Routledge.** Foundational treatment of testability and falsifiability; falsifiability alone is not a complete operational evaluation protocol. https://www.routledge.com/The-Logic-of-Scientific-Discovery/Popper/p/book/9780415278447
8. **Stanford Encyclopedia of Philosophy (2023). _Science and Pseudo-Science_, section on Popper's falsificationism.** Clarifies logical falsifiability and the philosophical scope/limitations of demarcation arguments. https://plato.stanford.edu/entries/pseudo-science/
9. **National Research Council (2007). _Taking Science to School: Learning and Teaching Science in Grades K-8_, Chapter 5.** Describes iterative hypothesis formulation, evidence generation, variable control and the need for interpretable experiments. https://doi.org/10.17226/11625
10. **National Research Council (2001). _Eager to Learn: Educating Our Preschoolers_, Appendix: Scientific Evidence.** Discusses empirical theory building, replicability, falsifiability and the role of alternative explanations. https://doi.org/10.17226/9745
11. **National Academies of Sciences, Engineering, and Medicine (2019). _Reproducibility and Replicability in Science_, Chapter 5: Replicability.** Explains exploratory versus confirmatory analysis, data reuse risks and why analysis decisions should precede confirmatory outcome inspection. https://www.nationalacademies.org/read/25303/chapter/8
12. **National Academies of Sciences, Engineering, and Medicine (2019). _Reproducibility and Replicability in Science_, Chapter 7: Confidence in Science.** Explains how independent lines of evidence, research synthesis and uncertainty support confidence when direct replication is not possible. https://www.nationalacademies.org/read/25303/chapter/10

## Evidence interpretation

- Sources 1–2 and 9–12 motivate transparent, iterative inquiry, explicit uncertainty, the distinction between exploratory discovery and confirmatory testing, and the importance of independent evidence.
- Sources 3–6 motivate deriving measurable implications, selecting tests that can discriminate alternatives and resisting confirmation-only test strategies. The 2025 sequential-falsification framework is a specific technical proposal, not proof that agentic hypothesis testing is generally reliable.
- Sources 7–8 provide philosophical context for testability and falsifiability. AL-519 operationalizes these ideas with scope, auxiliary assumptions, measurement validity, alternatives, test design and evidence review; it does not treat falsifiability as a complete scientific method.

## Open research questions

1. How can an autonomous system generate genuinely different mechanisms rather than fluent paraphrases?
2. How can test selection quantify expected discrimination while respecting domain validity, risk and authorization?
3. How can it detect when two hypotheses are observationally equivalent under current instruments?
4. How can it avoid reusing discovery data as confirmation data, including hidden leakage through model selection?
5. How should evidence dependence and shared provenance affect the aggregation of multiple results?
6. How can failed predictions trigger principled revision without ad hoc rescue or premature rejection?
7. How can scientific knowledge be revised while preserving durable provenance and the historical reasons for prior acceptance?
8. How should domain-specific standards for measurement, uncertainty, replication and ethical approval be represented without hardcoding one universal method?

No numerical effectiveness claim, universal falsification guarantee or domain-independent evidence score is made. Domain-specific and empirical validation remains necessary.
