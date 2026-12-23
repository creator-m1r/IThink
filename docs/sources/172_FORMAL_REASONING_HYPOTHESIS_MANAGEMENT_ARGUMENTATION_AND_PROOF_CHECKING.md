# Research 172 — Formal reasoning, hypothesis management, argumentation and proof-grounded conclusions

Curated references for AL-AR04-584. The collection covers deduction, induction, abduction, scientific explanation, defeasible argumentation, causal and probabilistic inference, belief revision, theorem proving, SAT/SMT and proof checking, formal provenance and software-quality governance.

1. Peirce, C. S. (1878). Deduction, Induction, and Hypothesis. Popular Science Monthly, 13, 470–482.

2. Popper, K. R. (1959). The Logic of Scientific Discovery. Hutchinson.

3. Johnson-Laird, P. N. (2006). How We Reason. Oxford University Press.

4. Dellsén, F. (2024). Abductive Reasoning in Science. Cambridge University Press. https://doi.org/10.1017/9781009417366

5. Stanford Encyclopedia of Philosophy (2025). Defeasible Reasoning. https://plato.stanford.edu/entries/reasoning-defeasible/

6. Dung, P. M. (1995). On the acceptability of arguments and its fundamental role in nonmonotonic reasoning, logic programming and n-person games. Artificial Intelligence, 77(2), 321–357. https://doi.org/10.1016/0004-3702(94)00041-X

7. Toulmin, S. E. (1958). The Uses of Argument. Cambridge University Press.

8. Pearl, J. (2009). Causality: Models, Reasoning, and Inference (2nd ed.). Cambridge University Press.

9. Pearl, J., & Mackenzie, D. (2018). The Book of Why. Basic Books.

10. Halpern, J. Y. (2016). Actual Causality. MIT Press.

11. Spirtes, P., Glymour, C. N., & Scheines, R. (2000). Causation, Prediction, and Search (2nd ed.). MIT Press.

12. Jaynes, E. T. (2003). Probability Theory: The Logic of Science. Cambridge University Press.

13. Howson, C., & Urbach, P. (2006). Scientific Reasoning: The Bayesian Approach (3rd ed.). Open Court.

14. Rescher, N. (2006). Presumption and the Practices of Tentative Cognition. Cambridge University Press.

15. Gardenfors, P. (1988). Knowledge in Flux: Modeling the Dynamics of Epistemic States. MIT Press.

16. Lehmann, D., & Magidor, M. (1992). What does a conditional knowledge base entail? Artificial Intelligence, 55(1), 1–60. https://doi.org/10.1016/0004-3702(92)90041-U

17. Robinson, J. A. (1965). A Machine-Oriented Logic Based on the Resolution Principle. Journal of the ACM, 12(1), 23–41. https://doi.org/10.1145/321250.321253

18. Barendregt, H., & Barendsen, E. (2002). Introduction to Lambda Calculus. revised edition.

19. Avigad, J., de Moura, L., & Kong, S. (2021). Theorem Proving in Lean 4. https://leanprover.github.io/theorem_proving_in_lean4/

20. Paulson, L. C. (1994). Isabelle: A Generic Theorem Prover. Springer. https://doi.org/10.1007/3-540-58244-4

21. Barbosa, H., et al. (2022). cvc5: A Versatile and Industrial-Strength SMT Solver. In TACAS 2022. https://doi.org/10.1007/978-3-030-99524-9_24

22. Schreiber, D., Rigi-Luperti, N., & Sanders, P. (2026). Mallob: Scalable Automated Reasoning On Demand. CAV 2026.

23. Schreiber, D. (2024). Trusted Scalable SAT Solving with On-The-Fly LRAT Checking. SAT 2024. https://doi.org/10.4230/LIPIcs.SAT.2024.25

24. Blaauwbroek, L., et al. (2024). Learning Guided Automated Reasoning: A Brief Survey. arXiv:2403.04017.

25. Cohen, J. M., & Johnson-Freyd, P. (2024). A Formalization of Core Why3 in Coq. POPL 2024. https://doi.org/10.1145/3632902

26. ISO/IEC 25010:2023. Systems and software engineering — Systems and software Quality Requirements and Evaluation (SQuaRE) — Product quality model.

27. W3C (2013). PROV-DM: The PROV Data Model. W3C Recommendation. https://www.w3.org/TR/prov-dm/

28. ISO 15489-1:2016. Information and documentation — Records management — Part 1: Concepts and principles.

## Research synthesis

No single reasoning mode is sufficient for all tasks. Deduction offers rule-governed entailment under explicit assumptions; induction generalizes from bounded observations; abduction proposes explanations; analogy transfers relational structure under stated mappings; causal inference requires assumptions beyond correlation; probabilistic inference requires a model and dependence structure; defeasible argumentation represents support that can be defeated.

Formal solvers can produce models or proof artifacts for encoded problems. Independent checking strengthens trust in those artifacts, but the guarantee is limited to the encoding, formal theory, checker and premises. Consequently, the architecture separates claim status, empirical support, explanatory adequacy, probability and formal validity. It preserves unknown, timeout, unsupported, inconsistent and incomplete outcomes as first-class states.

The research basis informs design constraints; it does not demonstrate that the proposed integrated engine is implemented or that it reproduces human cognition.
