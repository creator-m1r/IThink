# Research 218 — Cross-Owner Contract Composition and End-to-End Guarantee Derivation

1. **Chilton, Jonsson & Kwiatkowska (2014), Compositional assume–guarantee reasoning for input/output component theories.** https://www.cs.ox.ac.uk/chris.chilton/publications/scp14-ag.pdf — sound and complete composition rules for a specified asynchronous I/O component theory.
2. **Cimatti & Tonetta (2015), Contracts-refinement proof system for component-based embedded systems.** https://doi.org/10.1016/j.scico.2014.06.011 — proof obligations for contract decomposition and refinement.
3. **Incer et al. (2025), Hypercontracts.** https://link.springer.com/article/10.1007/s10703-025-00473-6 — compositional assume-guarantee treatment of hyperproperties.
4. **Saoud, Girard & Fribourg (2021), Assume-guarantee contracts for continuous-time systems.** https://doi.org/10.1016/j.automatica.2021.109910 — contract composition for interconnected continuous-time systems.
5. **Sharf, Besselink & Johansson (2021), Verifying Compositional Refinement of Assume/Guarantee Contracts using Linear Programming.** https://arxiv.org/abs/2103.13743 — refinement conditions for collections of contracts.
6. **Ghasemi, Sadraddini & Belta (2020), Compositional Synthesis via a Convex Parameterization of Assume-Guarantee Contracts.** https://arxiv.org/abs/2002.06494 — matching assumptions and guarantees in compositional synthesis.
7. **Quinton & Graf (2008), Contract-Based Verification of Hierarchical Systems of Components.** https://www-verimag.imag.fr/~graf/affichage-biblio.php?view=full — hierarchical contract verification and dominance conditions.
8. **Benveniste et al. (2008), Contracts for System Design.** https://hal.inria.fr/inria-00255586 — contract theory foundations for component-based design.
9. **From Interface Automata to Hypercontracts (2022).** https://ces.eecs.umich.edu/papers/2022_SystemDesign.pdf — interface compatibility and contract composition background.
10. **Chilton, Jonsson & Kwiatkowska (2014), Compositional assume–guarantee reasoning, journal record.** https://www.sciencedirect.com/science/article/pii/S0167642314000057 — formal semantics and composition operators.

## Research limitations

Composition rules are theory- and semantics-dependent. Soundness of one framework does not transfer automatically to a different contract language, probability model, hybrid system or runtime. Explicit semantics, proof rules and implementation binding are prerequisites; no generic scalar compatibility score is justified.
