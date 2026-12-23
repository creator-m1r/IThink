# Research 30 — Formal Inference, Induction, Abduction, Analogy and Argumentation

**Supports:** AL-AR04-442. Research-grounded design synthesis for explicit and auditable reasoning. It is not a systematic review, meta-analysis or evidence that IThink implements human reasoning.

## 1. Deductive and defeasible reasoning are not interchangeable

**Source:** Prakken, H. (2023). *When is argumentation deductive?* Journal of Applied Non-Classical Logics, 33(3–4), 212–223. https://doi.org/10.1080/11663081.2023.2246862

The paper compares accounts of deductive and defeasible argumentation and argues that the two are semantically different categories in important formalizations. A purely syntactic characterization is not enough to distinguish them.

**AL-442 consequence:** every inference step needs a declared semantics and mode. A default rule cannot be silently treated as a strict implication merely because both can be written as rule-like syntax.

**Limitations:** the paper examines particular philosophical and formal frameworks; it does not prescribe one universal reasoning calculus.

## 2. Defeasible inference and defeat relations

**Source:** *Defeasible Reasoning*. Stanford Encyclopedia of Philosophy, substantive revision 25 June 2021; archived Fall 2024 edition. https://plato.stanford.edu/archives/fall2024/entries/reasoning-defeasible/

Defeasible reasoning supports conclusions that are rationally compelling without being deductively valid and may be defeated by additional information. The entry distinguishes rebutting defeaters (support for a contrary conclusion) from undercutting defeaters (challenges to the inferential connection). It also describes argument-based approaches and the role of formal argumentation semantics.

**AL-442 consequence:** retain defeasible rules, assumptions, rebuttals and undercutters as typed objects. Additional information must be able to retract a default conclusion without erasing the original derivation.

**Limitations:** the entry narrows its focus to exception-permitting generalizations and explicitly distinguishes other non-deductive forms such as abduction and analogy.

## 3. Formal argumentation with potentially conflicting information

**Source:** Arieli, O., Borg, A., & Straßer, C. (2023). *A postulate-driven study of logical argumentation*. Artificial Intelligence, 322, 103966. https://doi.org/10.1016/j.artint.2023.103966

The study analyzes formal argumentation frameworks and their inference relations in the presence of strict and defeasible assumptions, using rationality postulates to characterize which properties different frameworks satisfy.

**AL-442 consequence:** argumentation semantics must be explicit, versioned and selected according to desired properties. A graph of conflicting arguments alone does not determine which conclusions are justified.

**Limitations:** the work is formal and framework-dependent; no single semantics is appropriate for every use case.

## 4. Induction: sampling assumptions and uncertain generalization

**Source:** Hayes, B. K., & Heit, E. (2018). *Inductive reasoning 2.0*. Wiley Interdisciplinary Reviews: Cognitive Science, 9(3), e1459. https://doi.org/10.1002/wcs.1459

This review examines inductive phenomena and theories, emphasizing structured statistical approaches, sampling assumptions in Bayesian models, category uncertainty and the relationship between induction and memory.

**AL-442 consequence:** inductive conclusions must retain the observed sample, sampling assumptions, category uncertainty, scope and uncertainty. A finite set of positive examples does not deductively establish a universal rule.

**Limitations:** the review surveys cognitive theories and phenomena; it does not define a complete software inference engine.

## 5. Abduction and logical argumentation

**Source:** Arieli, O., Borg, A., & Straßer, C. (2023). *A postulate-driven study of logical argumentation*. Artificial Intelligence, 322, 103966. https://doi.org/10.1016/j.artint.2023.103966.  
**Supplementary:** Rodrigues, M. V., & Gonzalez, M. E. Q. (2024). *Automating discovery: what can we learn from the study of abductive reasoning?* Cognitio, 25(1). https://doi.org/10.23925/2316-5278.2024v25i1:e68263

Abductive inference is described as generation of explanatory hypotheses that guide subsequent inquiry. The 2024 article examines automation of abduction and inference to the best explanation, including explanatory potential as a selection concern.

**AL-442 consequence:** separate candidate generation, explanatory comparison and empirical confirmation. A currently best explanation is still a candidate, not an established fact or proven cause.

**Limitations:** explanatory criteria are contestable and domain-sensitive; explanatory elegance alone cannot validate a hypothesis.

## 6. Analogy as structural mapping and transfer

**Source:** *Analogy and Analogical Reasoning*. Stanford Encyclopedia of Philosophy, archived Spring 2024 edition. https://plato.stanford.edu/archives/spr2024/entries/reasoning-analogy/  
**Supplementary:** *Transfer Learning and Analogical Inference: A Critical Comparison of Algorithms, Methods, and Applications*. Algorithms, 16(3), 146 (2023). https://doi.org/10.3390/a16030146

The sources describe analogy as involving retrieval of a source, structural mapping to a target, evaluation of correspondence and transfer. They emphasize that surface similarity is not enough; relational structure and constraints matter, and analogical transfer does not itself guarantee factual validity.

**AL-442 consequence:** analogy requires an explicit mapping and target-domain evaluation. The system must mark transferred claims as candidates until independently grounded or proven in the target domain. Canonical mapping capability remains with AL-180.

**Limitations:** analogy models differ in representation and process; a successful mapping is not proof of a target claim.

## 7. Neuro-symbolic reasoning: compositionality and grounding

**Source:** *Neuro-Symbolic Reasoning: A Roadmap of Unsolved Core Questions*. OpenReview preprint (2025/2026 version available at https://openreview.net/pdf/86e0f53afd3175195d73aa42d45412ca965333c5.pdf).

The roadmap organizes open questions around symbolic constraints, compositional generalization, semantics/explainability and grounding. It emphasizes that progress is fragmented across different architecture families.

**AL-442 consequence:** keep symbolic semantics and proof obligations inspectable; do not assume embeddings or neural scores guarantee correct grounding or logical inference. Any learned candidate must be checked against explicit constraints and provenance.

**Limitations:** a roadmap/preprint is a research agenda, not a settled consensus or benchmark result.

## 8. Research-to-specification trace

| Source | Contribution | AL-442 design consequence | Evidence boundary |
|---|---|---|---|
| R30-01 | semantic distinction between deduction and defeasible argumentation | typed inference modes | formal analysis |
| R30-02 | defeaters and exception-permitting inference | retractable conclusions and attack types | conceptual/formal review |
| R30-03 | argumentation postulates and semantics | named/versioned acceptance semantics | formal framework study |
| R30-04 | induction and sampling assumptions | explicit sample/scope uncertainty | cognitive science review |
| R30-05 | abductive hypothesis generation | explanation is not confirmation | conceptual/research analysis |
| R30-06 | structure mapping in analogy | explicit mapping and target validation | review and computational methods |
| R30-07 | neuro-symbolic grounding and compositionality challenges | symbolic checking and provenance | research roadmap |

## 9. Falsifiable design hypotheses

1. Typed inference modes will reduce cases where defeasible, inductive or abductive results are misreported as deductive proof.
2. Explicit premise/rule provenance will improve reproducibility and diagnosis of invalid conclusions.
3. Distinct rebutting, undercutting and undermining relations will improve localization of argument failures.
4. Explicit sample and scope records will improve detection of unsupported generalizations.
5. Alternative abductive candidates plus counterevidence tracking will reduce premature acceptance of a single explanation.
6. Explicit source-target mapping and target constraints will reduce invalid analogical transfer.
7. Dependency-aware revision will prevent stale conclusions from surviving changes to premises or rules.

These hypotheses require controlled fixtures, baselines, independent proof checking, adversarial counterexamples, noisy/incomplete/conflicting evidence, domain shifts, resource bounds and independent replication. No experiment was performed for this dossier.

## 10. Open research questions

- How should a unified system choose among logics while retaining formal semantic boundaries?
- How can it represent uncertainty without flattening every kind into one score?
- How can proof search be made efficient while preserving guarantees for selected fragments?
- How should it manage inconsistent but locally useful knowledge?
- How can it distinguish independent support from correlated derivations?
- How should it handle distribution shift in inductive generalization?
- How can abductive search avoid confirmation bias and hypothesis explosion?
- How can analogical transfer account for mechanisms and boundary conditions?
- How can natural-language explanations be mechanically checked against formal derivations?

**Research status:** source-grounded design synthesis. No systematic meta-analysis, new experiment, implementation, local runtime validation or independent reproduction was performed.
