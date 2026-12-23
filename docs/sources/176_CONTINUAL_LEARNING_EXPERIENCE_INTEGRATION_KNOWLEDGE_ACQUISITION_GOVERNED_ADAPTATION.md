# Research 176 — Continual learning, experience integration, knowledge acquisition and governed adaptation

Curated references for AL-AR04-588. The set covers continual learning, catastrophic forgetting, plasticity, transfer, skill-grounded lifelong-agent evaluation, memory/skill interaction, learning theory, tool use, reflection and AI risk governance.

1. Wang, L., Zhang, X., Su, H., & Zhu, J. (2024). A Comprehensive Survey of Continual Learning: Theory, Method and Application. IEEE TPAMI, 46(8), 5362–5383. https://doi.org/10.1109/TPAMI.2024.3367329

2. Li, S., Su, T., Zhang, X.-Y., & Wang, Z. (2025). Continual Learning With Knowledge Distillation: A Survey. IEEE TNNLS, 36(6), 9798–9818. https://doi.org/10.1109/TNNLS.2024.3476068

3. Knowledge transfer in lifelong machine learning: a systematic literature review (2024). Artificial Intelligence Review. https://doi.org/10.1007/s10462-024-10853-9

4. Continual Learning with Pre-Trained Models: A Survey (2024). IJCAI. https://www.ijcai.org/proceedings/2024/924

5. Loss of plasticity in deep continual learning (2024). Nature. https://doi.org/10.1038/s41586-024-07711-7

6. Advances in continual learning: A comprehensive review (2025). Expert Systems with Applications, 294, 128739. https://doi.org/10.1016/j.eswa.2025.128739

7. Building adaptive knowledge bases for evolving continual learning models (2025). Nature. https://www.nature.com/articles/s44387-025-00028-4

8. Jiang, M., Fan, J., & Li, F. (2025). Advances in continual learning: A comprehensive review. Expert Systems with Applications. https://doi.org/10.1016/j.eswa.2025.128739

9. Zheng, J., et al. (2025). LifelongAgentBench: Evaluating LLM Agents as Lifelong Learners. arXiv:2505.11942. https://arxiv.org/abs/2505.11942

10. Xu, T., & Wang, H. (2026). Lifelong Context Adaptation through Bidirectional Memory-Skill Learning. arXiv:2610.32295. https://arxiv.org/abs/2610.32295

11. Xiong, S., et al. (2026). DIVE: Unlocking Self-Improvement in Frozen Language Models Through Diversity-Driven Skill Evolution. arXiv:2608.12486. https://arxiv.org/abs/2608.12486

12. Learning to remember: advances in memory mechanisms for large language models (2026). https://doi.org/10.1007/s44336-026-00044-1

13. What Counts as Learning? (2026). AACL Tutorial. https://aclanthology.org/2026.aacl-tutorials.4/

14. Terranova, A., Ross, B., & Birch, A. (2025). Evaluating Long-Term Memory for Long-Context Question Answering. OpenReview. https://openreview.net/pdf?id=AQpZxBxBLR

15. McCloskey, M., & Cohen, N. J. (1989). Catastrophic interference in connectionist networks. Psychology of Learning and Motivation, 24, 109–165. https://doi.org/10.1016/S0079-7421(08)60536-8

16. French, R. M. (1999). Catastrophic forgetting in connectionist networks. Trends in Cognitive Sciences, 3(4), 128–135. https://doi.org/10.1016/S1364-6613(99)01294-2

17. Kirkpatrick, J., et al. (2017). Overcoming catastrophic forgetting in neural networks. PNAS, 114(13), 3521–3526. https://doi.org/10.1073/pnas.1611835114

18. Lopez-Paz, D., & Ranzato, M. (2017). Gradient Episodic Memory for Continual Learning. NeurIPS. https://arxiv.org/abs/1706.08840

19. Chaudhry, A., et al. (2019). Efficient Lifelong Learning with A-GEM. ICLR. https://arxiv.org/abs/1812.00420

20. Rebuffi, S.-A., et al. (2017). iCaRL: Incremental Classifier and Representation Learning. CVPR. https://openaccess.thecvf.com/content_cvpr_2017/html/Rebuffi_iCaRL_Incremental_Classifier_CVPR_2017_paper.html

21. Riemer, M., et al. (2019). Learning to Learn without Forgetting by Maximizing Transfer and Minimizing Interference. ICLR. https://openreview.net/forum?id=B1gTShAct7

22. Mitchell, T. M. (1997). Machine Learning. McGraw-Hill. ISBN 978-0070428072.

23. Schick, T., et al. (2023). Toolformer: Language Models Can Teach Themselves to Use Tools. NeurIPS. https://arxiv.org/abs/2302.04761

24. Yao, S., et al. (2023). ReAct: Synergizing Reasoning and Acting in Language Models. ICLR. https://arxiv.org/abs/2210.03629

25. Madaan, A., et al. (2023). Self-Refine: Iterative Refinement with Self-Feedback. NeurIPS. https://arxiv.org/abs/2303.17651

26. Shinn, N., et al. (2024). Reflexion: Language Agents with Verbal Reinforcement Learning. NeurIPS. https://arxiv.org/abs/2303.11366

27. National Institute of Standards and Technology (2023). AI Risk Management Framework 1.0. https://doi.org/10.6028/NIST.AI.100-1

28. ISO/IEC (2023). ISO/IEC 23894:2023 Information technology — Artificial intelligence — Guidance on risk management. https://www.iso.org/standard/77304.html

## Research synthesis

Continual learning must balance acquisition of new information with retention of earlier capabilities. Replay, regularization, distillation and architecture changes are families of techniques, not universal solutions; their effectiveness depends on task sequence, similarity, data access, memory budget and evaluation conditions. Plasticity loss adds a distinct risk: retaining old performance does not guarantee continued ability to learn.

For language-model systems, persistent memory, skill procedures, prompts, tools, structured knowledge and model parameters are different learning substrates. A persistent update is not evidence of improvement. A defensible learning claim requires a declared task family and performance measure, a pinned baseline, retained change, later evaluation and regression analysis. Lifelong-agent benchmarks motivate interdependent task sequences and skill-grounded transfer tests. Memory and skill systems should be evaluated jointly because retrieval and procedure use can affect later experience.

These references inform architecture and validation design. They do not prove that the proposed IThink implementation exists or has learned any capability.
