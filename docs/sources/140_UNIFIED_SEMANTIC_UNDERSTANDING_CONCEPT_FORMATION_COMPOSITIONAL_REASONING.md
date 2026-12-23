# Research 140 — Semantic Understanding, Concept Formation and Compositional Reasoning

## Назначение
Научная и инженерная база AL-552: compositionality, formal semantics, conceptual spaces, ontology alignment, analogical reasoning, type systems, knowledge representation, semantic parsing, causal and relational reasoning, systematic generalization and benchmark limitations.

## Источники
1. Fodor, J. A. & Pylyshyn, Z. W. (1988). Connectionism and cognitive architecture: A critical analysis. *Cognition*, 28(1–2), 3–71. https://doi.org/10.1016/0010-0277(88)90031-5 — композиционность и систематичность; критическая теоретическая позиция.
2. Lake, B. M. & Baroni, M. (2018). Generalization without systematicity: On the compositional skills of sequence-to-sequence recurrent networks. *ICML 2018*. https://proceedings.mlr.press/v80/lake18a.html — проверка систематического композиционного переноса.
3. Keysers, D. et al. (2020). Measuring Compositional Generalization: A Comprehensive Method on Realistic Data. *ICLR 2020*. https://openreview.net/forum?id=SygcCnNKwr — дизайн тестов композиционного обобщения.
4. Hupkes, D. et al. (2020). Compositionality Decomposed: How do Neural Networks Generalise? *Journal of Artificial Intelligence Research*, 67, 757–795. https://doi.org/10.1613/jair.1.11674 — декомпозиция форм композиционного обобщения.
5. Montague, R. (1970). Universal Grammar. *Theoria*, 36(3), 373–398. https://doi.org/10.1111/j.1755-2567.1970.tb00434.x — формальная семантика естественного языка.
6. Heim, I. & Kratzer, A. (1998). *Semantics in Generative Grammar*. Blackwell — compositional interpretation, scope and context.
7. Gärdenfors, P. (2000). *Conceptual Spaces: The Geometry of Thought*. MIT Press — геометрические представления понятий и сходства.
8. Gentner, D. (1983). Structure-mapping: A theoretical framework for analogy. *Cognitive Science*, 7(2), 155–170. https://doi.org/10.1207/s15516709cog0702_3 — аналогия по структурным отношениям.
9. Hummel, J. E. & Holyoak, K. J. (1997). Distributed representations of structure: A theory of analogical access and mapping. *Psychological Review*, 104(3), 427–466. https://doi.org/10.1037/0033-295X.104.3.427 — структурное отображение и аналогический вывод.
10. Brachman, R. J. & Levesque, H. J. (2004). *Knowledge Representation and Reasoning*. Morgan Kaufmann — формальные представления, онтологии и вывод.
11. Gruber, T. R. (1993). A translation approach to portable ontology specifications. *Knowledge Acquisition*, 5(2), 199–220. https://doi.org/10.1006/knac.1993.1008 — принципы проектирования онтологий.
12. Euzenat, J. & Shvaiko, P. (2013). *Ontology Matching*, 2nd ed. Springer. https://doi.org/10.1007/978-3-642-38721-0 — сопоставление понятий и схем с конфликтами.
13. Bowman, S. R. et al. (2015). A large annotated corpus for learning natural language inference. *EMNLP 2015*. https://aclanthology.org/D15-1075/ — entailment, contradiction and neutral cases.
14. Wang, A. et al. (2019). GLUE: A Multi-Task Benchmark and Analysis Platform for Natural Language Understanding. *ICLR 2019*. https://openreview.net/forum?id=rJ4km2R5t7 — многозадачная оценка NLU и ограничения агрегированных метрик.
15. Raji, I. D. et al. (2021). AI and the Everything in the Whole Wide World Benchmark. *NeurIPS 2021 Datasets and Benchmarks*. https://arxiv.org/abs/2111.15366 — риски бенчмарков и необходимость соответствия оценки реальным задачам.

## Синтез и проектные выводы
- Compositionality requires tests of novel combinations, not just memorized phrase coverage.
- Meaning depends on context, scope, type and domain; lexical overlap alone is insufficient.
- Analogy should preserve relational structure and explicitly mark unmatched roles.
- Ontology alignment is a hypothesis-resolution process; lexical equivalence does not guarantee conceptual identity.
- Formal inference requires premise tracking, rule provenance and scope preservation.
- Benchmark success is not proof of broad semantic understanding; evaluation must include adversarial counterexamples and out-of-domain cases.

## Ограничения
Compositionality and representation remain debated topics. No single benchmark establishes human-like understanding. Formal semantics is powerful but cannot by itself resolve all pragmatic, embodied and culturally dependent meaning. AL-552 specifies testable contracts and governance boundaries rather than claiming solved general intelligence.
