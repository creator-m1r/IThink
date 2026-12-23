# Research 149 — Metacognitive Monitoring, Recursive Reasoning, Belief Revision and Self-Correction

## Scope

Metacognitive monitoring and control; meta-reasoning and effort allocation; confidence calibration; error/conflict monitoring; belief revision and truth-maintenance; scientific falsification and replication; counterexample-driven debugging; causal diagnosis; value of information and principled stopping; provenance and lifecycle governance.

## Evidence interpretation

These sources support distinct components, not a single proven theory of a digital mind. Neuroscience findings about human error monitoring do not establish that software has subjective awareness. Normative belief-revision theories specify formal properties under assumptions; they do not prove a practical implementation will satisfy them. Metacognitive confidence is fallible and must be calibrated against outcomes. Scientific reproducibility and preregistration motivate explicit protocols and retained negative results. AL-561 adopts these as engineering constraints and testable hypotheses, not as claims of biological equivalence or consciousness.

## Sources

1. Rhodes, M. G. (2019). Metacognition. *Teaching of Psychology*, 46(2). https://doi.org/10.1177/0098628319834381
2. Ackerman, R. & Thompson, V. A. (2017). Meta-Reasoning: Monitoring and Control of Thinking and Reasoning. *Trends in Cognitive Sciences*, 21(8), 607–617. https://doi.org/10.1016/j.tics.2017.05.004
3. Fleming, S. M. (2026). Towards an integrative neuroscience of metacognition. *Nature Reviews Neuroscience*, 27, 789–806. https://doi.org/10.1038/s41583-026-01081-x
4. Fleming, S. M. & Daw, N. D. (2017). Self-evaluation of decision-making: A general Bayesian framework for metacognitive computation. *Psychological Review*, 124(1), 91–114. https://doi.org/10.1037/rev0000045
5. Yeung, N., Botvinick, M. M. & Cohen, J. D. (2004). The Neural Basis of Error Detection: Conflict Monitoring and the Error-Related Negativity. *Psychological Review*, 111(4), 931–959. https://doi.org/10.1037/0033-295X.111.4.931
6. Botvinick, M. M., Cohen, J. D. & Carter, C. S. (2004). Conflict monitoring and anterior cingulate cortex: an update. *Trends in Cognitive Sciences*, 8(12), 539–546. https://doi.org/10.1016/j.tics.2004.10.003
7. Shenhav, A., Botvinick, M. M. & Cohen, J. D. (2013). The Expected Value of Control. *Neuron*, 79(2), 217–240. https://doi.org/10.1016/j.neuron.2013.07.007
8. Nelson, T. O. & Narens, L. (1990). Metamemory: A Theoretical Framework and New Findings. *Psychology of Learning and Motivation*, 26, 125–173. https://doi.org/10.1016/S0079-7421(08)60053-5
9. Koriat, A. (1997). Monitoring one's own knowledge during study: A cue-utilization approach. *Journal of Experimental Psychology: General*, 126(4), 349–370. https://doi.org/10.1037/0096-3445.126.4.349
10. Alchourrón, C. E., Gärdenfors, P. & Makinson, D. (1985). On the Logic of Theory Change. *Journal of Symbolic Logic*, 50(2), 510–530. https://doi.org/10.2307/2274239
11. Darwiche, A. & Pearl, J. (1997). On the Logic of Iterated Belief Revision. *Artificial Intelligence*, 89(1–2), 1–29. https://doi.org/10.1016/S0004-3702(96)00038-0
12. Doyle, J. (1979). A Truth Maintenance System. *Artificial Intelligence*, 12(3), 231–272. https://doi.org/10.1016/0004-3702(79)90008-0
13. de Kleer, J. (1986). An assumption-based TMS. *Artificial Intelligence*, 28(2), 127–162. https://doi.org/10.1016/0004-3702(86)90080-9
14. Peppas, P. (2008). Belief Revision. In *Foundations of Artificial Intelligence*, 3, 317–359. https://doi.org/10.1016/S1574-6526(07)03008-8
15. Pearl, J. (2009). *Causality: Models, Reasoning, and Inference* (2nd ed.). Cambridge University Press. https://doi.org/10.1017/CBO9780511803161
16. Popper, K. R. (1959). *The Logic of Scientific Discovery*. Hutchinson.
17. National Academies of Sciences, Engineering, and Medicine (2019). *Reproducibility and Replicability in Science*. National Academies Press. https://doi.org/10.17226/25303
18. Nosek, B. A. et al. (2018). The preregistration revolution. *PNAS*, 115(11), 2600–2606. https://doi.org/10.1073/pnas.1708274114
19. Lakens, D. (2022). Sample Size Justification. *Collabra: Psychology*, 8(1), 33267. https://doi.org/10.1525/collabra.33267
20. Amrhein, V., Greenland, S. & McShane, B. (2019). Retire statistical significance. *Nature*, 567, 305–307. https://doi.org/10.1038/d41586-019-00857-9
21. Wilson, G. et al. (2014). Best Practices for Scientific Computing. *PLoS Biology*, 12(1), e1001745. https://doi.org/10.1371/journal.pbio.1001745
22. Zeller, A. (2009). *Why Programs Fail: A Guide to Systematic Debugging* (2nd ed.). Morgan Kaufmann. https://doi.org/10.1016/B978-0-12-374515-6.X0001-5
23. W3C (2013). PROV-DM: The PROV Data Model. https://www.w3.org/TR/prov-dm/
24. ISO/IEC/IEEE 15288:2023. Systems and software engineering — System life cycle processes. https://www.iso.org/standard/81702.html

## Synthesis and architectural derivation

- Metacognition is modeled as monitoring plus control, not an introspective oracle. AL-561 separates detection, localization, diagnosis, candidate validity and calibration.
- Meta-reasoning motivates explicit allocation of additional effort. AL-561 requires a declared reason to continue and treats stop/defer/escalate as legitimate outcomes.
- Error/conflict monitoring motivates registering mismatch signals. A signal is not assumed to reveal its own cause; diagnosis remains an evidence-bearing hypothesis.
- Belief revision and truth-maintenance motivate dependency-aware revision, preservation of unaffected claims, explicit assumptions and retraction/invalidation of dependent conclusions.
- Scientific falsification, preregistration and reproducibility motivate predeclared criteria, counterexamples, negative-result retention and separation of exploratory from confirmatory checks.
- Debugging literature motivates reproducible failure cases, localization, causal diagnosis and regression checks.
- Causal inference motivates distinguishing association, mechanism and intervention; alternative causal explanations remain live until discriminating evidence exists.
- PROV and lifecycle standards motivate immutable lineage, versioned artifacts, explicit handoffs and auditable closure.

## Limitations and unresolved questions

1. Confidence reports may be miscalibrated, especially under distribution shift and sparse feedback.
2. Independence between verifiers is difficult to establish when models, data, assumptions or training corpora overlap.
3. Minimal belief revision is not always uniquely defined; preserving few assumptions can retain a harmful or false structural commitment.
4. Error taxonomies overlap; diagnosis may remain underdetermined after extensive testing.
5. Value-of-information estimates depend on uncertain priors, cost models and consequences.
6. A process can become trapped in self-confirming critique loops; bounded recursion and external evidence are mandatory.
7. Human metacognitive neuroscience is not a direct implementation recipe for software and does not imply machine consciousness.

## Confidence boundary

Research 149 is a curated starting set of 24 sources. Individual claims should be checked against full texts and domain-specific evidence before implementation. This bibliography does not imply that every source has been independently replicated or that the architecture is experimentally validated.
