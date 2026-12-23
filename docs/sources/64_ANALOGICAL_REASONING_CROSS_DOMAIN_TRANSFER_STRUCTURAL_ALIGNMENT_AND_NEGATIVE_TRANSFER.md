# Research 64 — Analogical Reasoning, Cross-Domain Transfer, Structural Alignment and Negative Transfer

**Research ID:** 64  
**Related architecture:** AL-AR04-365  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Normative rule:** ITHINK_NO_SIMPLIFICATION = TRUE

## 1. Research question

How can a system use knowledge from one domain to reason in another while distinguishing structural correspondence from superficial similarity, candidate inference from verified target knowledge, and positive transfer from negative transfer?

This research supports an audit architecture. It does not prove that one computational theory fully explains human cognition or that every domain transfer can be reduced to analogy.

## 2. Gentner — Structure-Mapping Theory

Dedre Gentner (1983), *Structure-Mapping: A Theoretical Framework for Analogy*, Cognitive Science, 7(2), 155–170.  
https://doi.org/10.1207/s15516709cog0702_3

Structure-mapping theory treats analogy as alignment between relational structures. Correspondence is not simply a match between object attributes: relations, argument roles and connected higher-order structure matter. Analogical mapping can generate candidate inferences, but these require evaluation in the target.

**Transfer to IThink:** preserve entity and relation correspondences separately; test role consistency, direction, relational connectivity, unmapped elements and target contradictions.

**Limit:** a structurally coherent mapping is not proof that projected claims are true in the target.

## 3. Klenk & Forbus (2009) — Domain Transfer via Cross-Domain Analogy

Matthew Klenk and Kenneth D. Forbus. *Domain transfer via cross-domain analogy*. Cognitive Systems Research, 10(3), 240–250 (2009). DOI: 10.1016/j.cogsys.2008.09.005.  
https://doi.org/10.1016/j.cogsys.2008.09.005

The Domain Transfer via Analogy method uses analogies between worked problems to construct a mapping from a known domain to a new one, then uses mappings between domain theories to propose additional conjectures. Demonstrations include transfer between translational and rotational kinematics.

**Transfer to IThink:** retain source/target mapping lineage and distinguish theory initialization and conjecture generation from independent target validation.

**Limit:** successful demonstrations in selected formal domains do not establish unrestricted transfer across arbitrary domains.

## 4. Klenk & Forbus (2013) — Persistent Mappings and Incremental Domain Learning

Matthew Klenk and Kenneth D. Forbus. *The role of analogy in transfer learning*. Artificial Intelligence, 195, 398–417 (2013).  
https://doi.org/10.1016/j.artint.2012.10.005

The work evaluates domain transfer by analogy across linear mechanics, rotational mechanics, electrical and thermal systems. Persistent mappings support incremental accumulation of cross-domain correspondences.

**Transfer to IThink:** mappings need stable versioned provenance, and accumulated correspondences must remain revisable when counterexamples or context changes appear.

**Limit:** persistence is not infallibility; inherited mappings may preserve earlier mistakes unless re-evaluated.

## 5. Wu et al. (2022) — A Survey on Negative Transfer

Dongrui Wu, et al. *A Survey on Negative Transfer*. IEEE/CAA Journal of Automatica Sinica (2022). DOI: 10.1109/JAS.2022.106004.  
https://doi.org/10.1109/JAS.2022.106004

Negative transfer occurs when using source-domain knowledge harms performance in a target domain. The survey groups methods around domain-similarity estimation, safe transfer and negative-transfer mitigation.

**Transfer to IThink:** target-specific baselines and performance comparisons are required; source relevance must be checked rather than assumed. Degradation should trigger diagnosis, not automatic deletion of source knowledge.

**Limit:** performance degradation alone does not identify its cause; it may reflect mapping error, distribution shift, insufficient adaptation or measurement artifacts.

## 6. Nokes (2009) — Mechanisms of Knowledge Transfer

Timothy J. Nokes. *Mechanisms of knowledge transfer*. Thinking & Reasoning, 15(1), 1–36 (2009).  
https://doi.org/10.1080/13546780802490186

The review discusses multiple mechanisms of transfer, including analogy, knowledge compilation and constraint violation. The mechanisms activated depend on the type and representation of knowledge and on task demands.

**Transfer to IThink:** do not assume all transfer is analogy. Procedures, compiled skills, constraints, definitions, causal models and mathematical principles need different transfer checks.

**Limit:** a taxonomy of mechanisms does not specify a universal controller or guarantee transfer success.

## 7. Holyoak and colleagues — Component Processes of Analogical Transfer

Spellman, B. A., & Holyoak, K. J. (1992). *If Saddam is Hitler then who is George Bush? Analogical mapping between systems of social roles*. Journal of Personality and Social Psychology, 62(6), 913–933.  
https://doi.org/10.1037/0022-3514.62.6.913

The paper discusses component processes of analogical transfer, including retrieval, mapping, inference and evaluation. It emphasizes that projected inferences depend on correspondences and must be checked against target structure.

**Transfer to IThink:** keep retrieval/mapping/inference/evaluation stages conceptually distinct, even though AL-365 only audits their outputs and lineage.

**Limit:** laboratory analogical tasks do not by themselves validate broad autonomous transfer in open-world systems.

## 8. Transdisciplinary transfer across cases

*Conceptualizing the transfer of knowledge across cases in transdisciplinary research* (2018).  
https://pmc.ncbi.nlm.nih.gov/articles/PMC6086252/

The article frames transfer across cases as an argument by analogy and stresses that relevant similarities must justify an inference. A complete one-to-one mapping between all elements is not generally available.

**Transfer to IThink:** document which similarities support each claim, which differences are material, and why the conclusion is warranted despite incomplete mapping.

**Limit:** methodological argumentation guidance is not a substitute for empirical validation in a target domain.

## 9. Transfer learning versus analogical inference

*Transfer Learning and Analogical Inference: A Critical Comparison of Algorithms, Methods, and Applications* (Algorithms, 2023), 16(3), 146.  
https://doi.org/10.3390/a16030146

The review distinguishes transfer learning methods that often operate over shared feature spaces from analogical inference methods that emphasize relational structure. They are related but not synonymous.

**Transfer to IThink:** do not treat feature-space similarity, parameter reuse, representation alignment and symbolic relational analogy as interchangeable evidence.

**Limit:** algorithmic transfer-learning results are task- and representation-dependent and do not automatically generalize to scientific reasoning.

## 10. Teaching by analogy and representational alignment

*Teaching by Analogy: From Theory to Practice* (2021). Mind, Brain, and Education, 15(3), 250–263.  
https://doi.org/10.1111/mbe.12288

The article highlights explicit correspondence, alignment between semantic and formal representations, and attention to learners' prior knowledge and cognitive resources.

**Transfer to IThink:** require explicit explanation of correspondences and preserve semantic/formal representation links; do not hide an analogy behind a similarity score.

**Limit:** instructional findings inform representation and explanation design, not an automatic truth test for cross-domain claims.

## 11. Synthesis: essential distinctions

1. Structural alignment is stronger than surface resemblance, but still does not establish truth.
2. Analogical inference produces candidates, not verified facts.
3. Source and target domain assumptions must be explicit.
4. Transfer mechanisms differ by knowledge type.
5. A procedure transfer requires adaptation of interfaces, tolerances, hazards and operating constraints.
6. Mathematical transfer requires type, unit, dimension and boundary-condition checks.
7. Causal transfer requires explicit invariance/transport assumptions.
8. Feature-space domain adaptation is not the same as relational analogical inference.
9. Negative transfer is a real possibility and must be measured against target baselines.
10. Performance degradation does not uniquely identify the reason for failure.
11. Persistent mappings need versioning, provenance and counterexample-based review.
12. A domain-general abstraction needs evidence across contexts and explicit scope.
13. Context changes can invalidate an earlier successful transfer.
14. Recursive reuse of transferred information must preserve ancestry and prevent false independence.
15. Safety, rights and deployment authority remain separate from epistemic transfer fidelity.

## 12. Engineering transfer to AL-365

AL-365 audits canonical source and target context identity, semantic correspondence, structural mapping, validity envelopes, representation compatibility, candidate inference classification, adaptation lineage, target validation, negative transfer, recursive provenance and re-audit triggers.

It does not create mappings, retrieve analogies, infer target facts, train domain-adaptation models, change beliefs or execute transferred procedures.

## 13. Evidence boundary

The cited work supports structural mapping, multi-stage analogical transfer, domain transfer via analogy, distinctions between analogical inference and feature-space transfer learning, and the risk of negative transfer. AL-365 is an engineering assurance proposal. It requires owner review, pinned schemas, fixtures, target-domain experiments and independent validation. No runtime tests, target experiments, benchmark runs or independent validation were performed.
