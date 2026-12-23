# Research 164 — Episodic learning, skill acquisition and evidence-governed transfer

Curated references for AL-AR04-576. Topics: episodic encoding, experience interpretation, causal learning from episodes, continual learning, catastrophic forgetting, error-based learning, deliberate practice, transfer, retrieval practice, complementary learning systems, and causal inference.

1. SAKABE, E. Y., Camargo, E., Simões, A., Colombini, E., Costa, P., & Gudwin, R. (2025). An episode encoding mechanism for cognitive architectures. Cognitive Systems Research, 94, 101397. https://doi.org/10.1016/j.cogsys.2025.101397

2. Mian, O., Mameche, S., & Vreeken, J. (2024). Learning Causal Networks from Episodic Data. KDD 2024. https://doi.org/10.1145/3637528.3671999

3. Seng, J., Busch, F. P., & Kersting, K. (2025). Causality in Flux: Continual Adaptation of Causal Knowledge via Evidence Matching. PMLR 268. https://proceedings.mlr.press/v268/seng25a.html

4. Lampinen, A. K., Engelcke, M., Li, Y., Chaudhry, A., & McClelland, J. L. (2025). Latent learning: episodic memory complements parametric learning by enabling flexible reuse of experiences. arXiv:2509.16189. https://arxiv.org/abs/2509.16189

5. Wu, Y., Wang, H., Zhao, P., Zheng, Y., Wei, Y., & Huang, L.-K. (2024). Mitigating Catastrophic Forgetting in Online Continual Learning by Modeling Previous Task Interrelations via Pareto Optimization. ICML 2024. https://proceedings.mlr.press/v235/wu24ab.html

6. Nguyen, T., et al. (2024). Class-incremental learning with causal relational replay. Expert Systems with Applications, 250, 123901. https://doi.org/10.1016/j.eswa.2024.123901

7. Gao, R., & Liu, W. (2025). Defying catastrophic forgetting via influence function. Artificial Intelligence, 339, 104261. https://doi.org/10.1016/j.artint.2024.104261

8. Lee, S., Jeon, H., Son, J., & Kim, G. (2024). Learning to Continually Learn with the Bayesian Principle. ICML 2024. https://proceedings.mlr.press/v235/lee24j.html

9. Alemdag, E., Eichelmann, A., & Narciss, S. (2025). A Framework for Learning From Erroneous Examples and Meta-Analysis of Empirical Research. Review of Educational Research. https://doi.org/10.3102/00346543251390901

10. Yap, J. B. K., & Wong, S. S. H. (2024). Deliberately making and correcting errors in mathematical problem-solving practice improves procedural transfer to more complex problems. Journal of Educational Psychology, 116(7), 1112–1128. https://doi.org/10.1037/edu0000850

11. Learning from errors: deliberate errors enhance learning. (2025). Contemporary Educational Psychology, 82, 102379. https://doi.org/10.1016/j.cedpsych.2025.102379

12. Baddeley, A. (2000). The episodic buffer: a new component of working memory? Trends in Cognitive Sciences, 4(11), 417–423. https://doi.org/10.1016/S1364-6613(00)01538-2

13. Tulving, E. (2002). Episodic memory: from mind to brain. Annual Review of Psychology, 53, 1–25. https://doi.org/10.1146/annurev.psych.53.100901.135114

14. Conway, M. A. (2009). Episodic memories. Neuropsychologia, 47(11), 2305–2313. https://doi.org/10.1016/j.neuropsychologia.2009.02.003

15. Schacter, D. L., Addis, D. R., & Buckner, R. L. (2007). Remembering the past to imagine the future: the prospective brain. Nature Reviews Neuroscience, 8, 657–661. https://doi.org/10.1038/nrn2213

16. McClelland, J. L., McNaughton, B. L., & O'Reilly, R. C. (1995). Why there are complementary learning systems in the hippocampus and neocortex. Psychological Review, 102(3), 419–457. https://doi.org/10.1037/0033-295X.102.3.419

17. Kumaran, D., Hassabis, D., & McClelland, J. L. (2016). What Learning Systems do Intelligent Agents Need? Complementary Learning Systems Theory Updated. Trends in Cognitive Sciences, 20(7), 512–534. https://doi.org/10.1016/j.tics.2016.05.004

18. Botvinick, M., Ritter, S., Wang, J. X., Kurth-Nelson, Z., Blundell, C., & Hassabis, D. (2019). Reinforcement Learning, Fast and Slow. Trends in Cognitive Sciences, 23(5), 408–422. https://doi.org/10.1016/j.tics.2019.02.006

19. Schön, D. A. (1983). The Reflective Practitioner: How Professionals Think in Action. Basic Books.

20. Kolb, D. A. (1984). Experiential Learning: Experience as the Source of Learning and Development. Prentice-Hall.

21. Ericsson, K. A., Krampe, R. T., & Tesch-Römer, C. (1993). The role of deliberate practice in the acquisition of expert performance. Psychological Review, 100(3), 363–406. https://doi.org/10.1037/0033-295X.100.3.363

22. Bransford, J. D., & Schwartz, D. L. (1999). Rethinking transfer: A simple proposal with multiple implications. Review of Research in Education, 24, 61–100. https://doi.org/10.3102/0091732X024001061

23. Barnett, S. M., & Ceci, S. J. (2002). When and where do we apply what we learn? A taxonomy for far transfer. Psychological Bulletin, 128(4), 612–637. https://doi.org/10.1037/0033-2909.128.4.612

24. Roediger, H. L., & Karpicke, J. D. (2006). Test-enhanced learning: taking memory tests improves long-term retention. Psychological Science, 17(3), 249–255. https://doi.org/10.1111/j.1467-9280.2006.01693.x

25. Dunlosky, J., & Rawson, K. A. (2015). Practice tests, spaced practice, and successive relearning. In The Cambridge Handbook of Cognition and Education.

26. Popper, K. R. (1959). The Logic of Scientific Discovery. Hutchinson.

27. Pearl, J. (2009). Causality: Models, Reasoning, and Inference (2nd ed.). Cambridge University Press.

28. ISO/IEC/IEEE. (2022). ISO/IEC/IEEE 29148: Requirements engineering. https://www.iso.org/standard/72089.html

## Research synthesis and limitations

Structured episodes provide a bridge between raw observations and reusable knowledge, but the episode representation itself is an interpretation and must retain provenance and uncertainty. Sequential observations can be biased by context selection and regime changes; evidence matching and causal modeling are useful conceptual tools, not automatic guarantees of causal identification. Continual learning faces interference and forgetting, so new learning must be tested against previously validated skills and prior contexts.

Transfer is conditional: similarities between tasks do not establish that causal mechanisms, units, constraints or operating envelopes match. Error-based practice can support learning under specific instructional conditions, but one experiment or educational result does not imply universal benefit. Deliberate practice must target explicit subskills and include feedback; repeated activity alone does not establish expertise.

The references inform architectural requirements but do not validate this implementation. Standards and empirical findings must be interpreted within their stated populations, assumptions and contexts.
