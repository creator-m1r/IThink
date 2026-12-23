# Research 144 — Unified Reasoning Across Knowledge, Models and Reality

## Scope
Formal and hybrid reasoning, cognitive models, deductive/inductive/abductive inference, probabilistic logic, causal hierarchy, counterfactual inference, model-based reasoning, physical and spatial constraints, uncertainty and bounded computation.

## Sources
1. Marra, G. et al. (2024). From statistical relational to neurosymbolic artificial intelligence: A survey. *Artificial Intelligence*, 328, 104062. https://doi.org/10.1016/j.artint.2023.104062 — integration of logic, probabilistic models and learning; distinctions between proof/model-based reasoning.
2. Ibeling, D. & Icard, T. (2020). Probabilistic Reasoning Across the Causal Hierarchy. AAAI-20. https://ojs.aaai.org/index.php/AAAI/article/view/6577 — formal separation of association, intervention and counterfactual reasoning.
3. Pearl, J. (1999). Reasoning with Cause and Effect. IJCAI. https://ijcai.org/proceedings/1999/203 — structural causal models and counterfactual semantics.
4. Khemlani, S. S., Barbey, A. K. & Johnson-Laird, P. N. (2014). Causal reasoning with mental models. *Frontiers in Human Neuroscience*, 8:849. https://doi.org/10.3389/fnhum.2014.00849 — model-based causal reasoning, deduction, induction and abduction.
5. Tavares, Z. (2020). *Imaginative reasoning in probabilistic programs*. MIT PhD thesis. https://hdl.handle.net/1721.1/138517 — computational representations for counterfactual and causal reasoning.
6. Han, Y., Chen, Y. & Darwiche, A. (2022). On the Complexity of Counterfactual Reasoning. https://openreview.net/forum?id=a858333a4dd145f16e995fd1eaab0d60f6a73c3d — complexity of counterfactual inference.
7. Besold, T. R. & Kühnberger, K.-U. (2023). Symbolic and Hybrid Models of Cognition. Cambridge Handbook of Computational Cognitive Sciences. https://doi.org/10.1017/9781108755722.005 — symbolic and hybrid cognitive architectures.
8. Johnson-Laird, P. N. & Byrne, R. M. J. (2018). Facts and Possibilities: A Model-Based Theory of Sentential Reasoning. *Cognitive Science*. https://doi.org/10.1111/cogs.12634 — mental models and reasoning over possibilities.
9. Sloman, S. A. (2013). Counterfactuals and Causal Models: Introduction to the Special Issue. *Cognitive Science*. https://doi.org/10.1111/cogs.12064 — counterfactuals and causal models.
10. Rottman, B. M. & Hastie, R. (2014). Reasoning about causal relationships: Inferences on causal networks. *Psychological Bulletin*, 140(1), 109–139. https://doi.org/10.1037/a0031903 — causal network reasoning.
11. Pearl, J. (2009). *Causality: Models, Reasoning, and Inference*, 2nd ed. Cambridge University Press. https://doi.org/10.1017/CBO9780511803161 — causal graphs, interventions and counterfactuals.
12. Darwiche, A. (2009). *Modeling and Reasoning with Bayesian Networks*. Cambridge University Press. https://doi.org/10.1017/CBO9780511811357 — probabilistic graphical inference.
13. Russell, S. & Norvig, P. (2021). *Artificial Intelligence: A Modern Approach*, 4th ed. Pearson. https://aima.cs.berkeley.edu/ — logical, probabilistic, planning and decision reasoning.
14. van Harmelen, F., Lifschitz, V. & Porter, B. (eds.) (2008). *Handbook of Knowledge Representation*. Elsevier. https://www.sciencedirect.com/book/9780444522115/handbook-of-knowledge-representation — formal knowledge representation and inference.
15. Ghallab, M., Nau, D. & Traverso, P. (2016). *Automated Planning and Acting*. Cambridge University Press. https://doi.org/10.1017/CBO9781139583923 — planning, state transition and action models.
16. Dijkstra, E. W. (1975). Guarded commands, nondeterminacy and formal derivation of programs. *Communications of the ACM*, 18(8), 453–457. https://doi.org/10.1145/360933.360975 — formal program reasoning and weakest preconditions.
17. Cousot, P. & Cousot, R. (1977). Abstract interpretation: A unified lattice model for static analysis of programs. POPL. https://doi.org/10.1145/512950.512973 — sound approximation and static reasoning.
18. IEEE (2019). IEEE Standard for Floating-Point Arithmetic (IEEE 754-2019). https://doi.org/10.1109/IEEESTD.2019.8766229 — numerical semantics and floating-point limits.
19. Johnson-Laird, P. N. (2006). *How We Reason*. Oxford University Press. https://doi.org/10.1093/acprof:oso/9780198569762.001.0001 — human reasoning processes and mental models.
20. Lake, B. M. et al. (2017). Building machines that learn and think like people. *Behavioral and Brain Sciences*, 40, e253. https://doi.org/10.1017/S0140525X16001837 — compositional, causal and model-based learning and reasoning.
21. Maasch, J. et al. (2025). CausalARC: Abstract Reasoning with Causal World Models. https://arxiv.org/abs/2509.03636 — causal world-model testbed for generalization and counterfactual reasoning.
22. Gendron, G. et al. (2025). Causal Cartographer: From Mapping to Reasoning Over Counterfactual Worlds. https://arxiv.org/abs/2505.14396 — extracting causal relations and structured counterfactual reasoning.
23. Casini, G., Meyer, T. & Varzinczak, I. (2023). Situated conditional reasoning. *Artificial Intelligence*, 319, 103917. https://doi.org/10.1016/j.artint.2023.103917 — context-dependent conditional semantics.
24. Khemlani, S. S. & Johnson-Laird, P. N. (2017). Illusions in reasoning. *Minds and Machines*, 27, 11–35. https://doi.org/10.1007/s11023-016-9418-3 — systematic reasoning errors and model-based accounts.

## Synthesis
- Reasoning architectures must preserve the semantic differences among proof-based, probabilistic, causal and model-based inference.
- The causal hierarchy separates observational association, intervention and counterfactual questions; the stronger query requires richer assumptions and semantics.
- Mental-model accounts support explicit construction and manipulation of possibilities, but do not imply that every mental or computational model is accurate.
- Symbolic and statistical approaches can be complementary; their interfaces, semantics and uncertainty must be explicit.
- Formal verification, empirical testing, simulation and observation provide different kinds of support.
- Bounded computation requires honest partial/unknown outcomes rather than interpreting resource exhaustion as falsity.

## Limits
No cited work establishes a complete general-purpose reasoning engine or a universally valid cognitive architecture. Formal validity does not guarantee true premises or accurate world models. Causal and counterfactual conclusions remain conditional on model assumptions and identifiability. The sources motivate architectural distinctions; they do not prove AL-556's implementation or performance.
