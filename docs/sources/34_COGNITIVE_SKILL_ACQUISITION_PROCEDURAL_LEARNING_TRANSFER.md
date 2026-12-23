# Research 34 — Cognitive Skill Acquisition, Procedural Learning, Demonstrations & Transfer

**Supports:** AL-AR04-446.  
**Evidence status:** selected research dossier for architectural design; not a systematic review, meta-analysis or independent reproduction.  
**Selection rule:** retain publication metadata, method, supported design implication and limitation. Do not treat a research result as proof that IThink implements or reproduces the reported capability.

## 1. Cognitive models of skill acquisition

### 1.1 Ohlsson, Stellan (2023). “Computational Models of Skill Acquisition.” In *Cambridge Handbook of Computational Cognitive Sciences*. Cambridge University Press.
- URL: https://www.cambridge.org/core/books/abs/cambridge-handbook-of-computational-cognitive-sciences/computational-models-of-skill-acquisition/A5AE779CD372F1607C87EEB77C107AF2
- Published online: 21 April 2023.
- Contribution: reviews computational accounts of how practice begins, improves performance and changes after extended practice; identifies multiple distinct learning mechanisms.
- Architectural implication: skill acquisition should be decomposed into mechanisms and phases rather than one undifferentiated “training” operation.
- Limitation: a chapter-level synthesis does not prescribe one universally correct architecture or certify an implementation.

### 1.2 Ruge, Hannes et al. (2024). “Characterising the declarative-procedural transformation in instruction-based learning.” *Quarterly Journal of Experimental Psychology*.
- DOI: https://doi.org/10.1177/17470218241238164
- First published online: 29 February 2024.
- Contribution: experimentally investigates how instruction-based declarative representations transform into procedural implementation and whether transformation is response-modality bound.
- Architectural implication: AL-446 separates knowing/explaining a rule from executing it, and does not assume competence transfers automatically between response modalities.
- Limitation: the studied tasks and modalities do not establish a universal model for all procedural skills.

### 1.3 Waldeyer, Julia; Endres, Tino; Roelle, Julian; Baars, Martine; Renkl, Alexander et al. (2024). “How to Optimize Self-Assessment Accuracy in Cognitive Skill Acquisition When Learning from Worked Examples.” *Educational Psychology Review*, 36, 103.
- DOI: https://doi.org/10.1007/s10648-024-09944-4
- Published: 7 September 2024.
- Contribution: reports experiments on self-assessment after worked examples; performance-based cues improved self-assessment accuracy in the studied conditions, while explanation-based cues required additional support.
- Architectural implication: competence estimates must use independent performance evidence; explanation quality and subjective confidence remain separate measurements.
- Limitation: findings are bounded to the studied learning tasks and conditions; do not convert into a universal rule that explanations are unhelpful.

### 1.4 “Computational Models of Skill Acquisition” and the Fitts/Posner tradition
- Reference context: Fitts, P. M. (1964), “Perceptual-motor skill learning”; Fitts & Posner (1967), *Human Performance*.
- Contribution: distinguishes changing demands across early, intermediate and later practice, commonly described as cognitive, associative and autonomous phases.
- Architectural implication: use phases as a diagnostic lens, not as rigid universal stages; require observable gates and permit regression after context changes.
- Limitation: the classic taxonomy is not a complete account of all cognitive, social, scientific or safety-critical skills.

## 2. Hierarchical procedures and action-model learning

### 2.1 Correa, Carlos G.; Sanborn, Sophia; Ho, Mark K.; Callaway, Frederick; Daw, Nathaniel D.; Griffiths, Thomas L. (2025). “Exploring the hierarchical structure of human plans via program generation.” *Cognition*, 255, 105990.
- DOI: https://doi.org/10.1016/j.cognition.2024.105990
- Published: February 2025.
- Contribution: uses process-tracing and program generation to study hierarchical plans; reports reuse preferences not fully explained by action count or simple compression.
- Architectural implication: infer reusable subskills and hierarchical plans from trace structure, while testing interface conditions and task fit.
- Limitation: experimental task environment is constrained; reuse preferences do not imply that every repeated sequence should become a skill.

### 2.2 Lamanna, Leonardo; Serafini, Luciano; Saetti, Alessandro; Gerevini, Alfonso Emilio; Traverso, Paolo (2025). “Lifted action models learning from partial traces.” *Artificial Intelligence*, 339, 104256.
- DOI: https://doi.org/10.1016/j.artint.2024.104256
- Published: February 2025.
- Contribution: learns symbolic action preconditions/effects from partially observable plan traces; explicitly preserves multiple minimal models where traces underdetermine the model.
- Architectural implication: AL-446 must retain alternative action models, unknown state variables and partial observability rather than force one complete script.
- Limitation: results depend on formal planning assumptions and benchmark domains; they do not establish arbitrary real-world procedure recovery.

### 2.3 Kugele, Sean (2025). “Constructivist procedural learning for grounded cognitive agents.” *Cognitive Systems Research*, 90, 101321.
- DOI: https://doi.org/10.1016/j.cogsys.2025.101321
- Published: April 2025.
- Contribution: develops a constructivist procedural learning approach within LIDA, connecting grounded interaction, procedural memory, hierarchical action plans and exploratory behavior.
- Architectural implication: learning can refine internal action/world models through interaction; predictions and observed outcomes should be linked.
- Limitation: a specific cognitive architecture implementation and research setting; not evidence of general human-level cognition.

### 2.4 Ji, Yang; van Rij, Jacolien; Taatgen, Niels (2025). “Skill Acquisition from a Bottom-Up Perspective.” Proceedings of the 23rd International Conference on Cognitive Modelling, pp. 82–88.
- URL: https://research.rug.nl/en/publications/skill-acquisition-from-a-bottom-up-perspective/
- Contribution: introduces a skill buffer and context/operator associations to connect general operators with task-specific multi-skill procedures in the PRIMs architecture.
- Architectural implication: reusable skill chunks should include expected outcomes and context-sensitive activation, not only sequences of actions.
- Limitation: conference contribution and architecture-specific; further evaluation is required before generalization.

## 3. Demonstration learning and programmatic imitation

### 3.1 Correia, André; Alexandre, Luís A. (2024). “A survey of demonstration learning.” *Robotics and Autonomous Systems*, 182, 104812.
- DOI: https://doi.org/10.1016/j.robot.2024.104812
- Published: December 2024.
- Contribution: surveys learning from demonstrations, method families, applications, benchmarks and research directions.
- Architectural implication: demonstration learning is a pipeline with distinct data, representation, inference and evaluation concerns; demonstrations must be assessed for quality and coverage.
- Limitation: survey conclusions reflect the included robotics literature and do not guarantee transfer to non-robotic cognitive skills.

### 3.2 Xin, Jimmy; Zheng, Linus; Rahmani, Kia; Wei, Jiayi; Holtz, Jarrett; Dillig, Isil; Biswas, Joy. “Plunder: Probabilistic Program Synthesis for Learning from Unlabeled and Noisy Demonstrations.”
- URL: https://amrl.cs.utexas.edu/plunder/
- Contribution: programmatic imitation learning using probabilistic program synthesis and an iterative framework to account for noisy demonstrations.
- Architectural implication: demonstrations may contain noise and actuation errors; candidate policies should represent uncertainty instead of copying every observed action literally.
- Limitation: reported benchmark performance is specific to the study tasks and should not be extrapolated to arbitrary procedures.

### 3.3 Patton, Noah; Rahmani, Kia; Missula, Meghana; Biswas, Joydeep; Dillig, Isil (2024). “Programming-by-Demonstration for Long-Horizon Robot Tasks.” POPL 2024.
- URL: https://popl24.sigplan.org/details/POPL-2024-popl-research-papers/20/Programming-by-Demonstration-for-Long-Horizon-Robot-Tasks
- Contribution: programmatic learning from demonstrations for long-horizon tasks with nested loops and multiple conditionals.
- Architectural implication: a procedure learner must recover control flow and hierarchy, not just memorize a flat action sequence.
- Limitation: task and robotics assumptions bound the evidence.

## 4. Understanding written procedures and knowledge acquisition

### 4.1 Borchardt, Gary; Felshin, Sue; Katz, Boris; Langley, Pat (2025). “Understanding Written Procedures.” Proceedings of the Twelfth Annual Conference on Advances in Cognitive Systems, ACS-2025, pp. 387–406.
- URL: https://people.csail.mit.edu/borch/ACS-paper-2025-23.pdf
- Contribution: defines understanding complex written procedures as acquiring computer-interpretable expertise usable in later performance tasks; discusses the gap between extracting simple facts and mastering procedural content.
- Architectural implication: AL-445's extracted candidate procedure must feed a distinct AL-446 practice and competence lifecycle.
- Limitation: research framing and reported systems do not establish universal document understanding.

### 4.2 Weitekamp, Daniel; MacLellan, Christopher; Harpstead, Erik; Rachatasumrit, Napol; Koedinger, Kenneth R. (2025). “Decomposed Inductive Procedure Learning: Learning Academic Tasks with Human-Like Data Efficiency.”
- URL: https://escholarship.org/uc/item/1jm3s1s3
- Contribution: studies a decomposed, multi-mechanism symbolic rule-induction approach and reports improved data efficiency relative to a reinforcement-learning baseline in the studied tutoring tasks.
- Architectural implication: combine specialized learning mechanisms (rule induction, example comparison, feedback and practice) rather than assuming one monolithic learner.
- Limitation: task family and simulation setting constrain the claim; source page may require browser verification.

## 5. Architectural and methodological background

### 5.1 Anderson, John R. (1982). “Acquisition of cognitive skill.” *Psychological Review*, 89(4), 369–406.
- DOI: https://doi.org/10.1037/0033-295X.89.4.369
- Contribution: influential account of cognitive skill acquisition and transformation of knowledge representations.
- Architectural implication: distinguish initial declarative understanding from proceduralized performance.
- Limitation: historical model, not a complete contemporary account of all learning types.

### 5.2 Ohlsson, Stellan (2023), Cambridge chapter listed above; ACT-R and Soar procedural-learning literature.
- Additional reference: Stearns, Bryan; Laird, John (2018). “Modeling Instruction Fetch in Procedural Learning.”
- URL: https://raw.githubusercontent.com/SoarGroup/website-downloads/main/pubs/stearns_iccm18.pdf
- Contribution: argues that learning how to order task execution is itself part of skill acquisition.
- Architectural implication: AL-446 explicitly learns action order and context-sensitive retrieval rather than assuming the correct sequence is already known.
- Limitation: cognitive-architecture modeling and selected human studies; not a universal biological theory.

### 5.3 Sutton, Richard S.; Barto, Andrew G. (2018). *Reinforcement Learning: An Introduction*, 2nd edition.
- URL: http://incompleteideas.net/book/the-book-2nd.html
- Contribution: formal foundations for learning from interaction, reward, exploration and exploitation.
- Architectural implication: interaction-based improvement may inform practice selection, but reward signals must not replace explicit safety, evidence and semantic constraints.
- Limitation: reinforcement learning alone does not provide complete explanations, causal identification, safety assurance or human-equivalent understanding.

## 6. Synthesis for AL-446

The evidence supports the following design commitments:
1. Treat procedural learning as a sequence of distinct, inspectable transformations rather than a single “training” event.
2. Distinguish explanation, execution, reliability, recovery and transfer.
3. Learn action preconditions/effects from traces while preserving uncertainty and alternative models.
4. Infer reusable hierarchical skills only when their contracts and context conditions are supported.
5. Use worked examples, demonstrations, guided attempts, independent attempts and varied practice as configurable interventions.
6. Diagnose errors at trace level and revise only the supported model components.
7. Calibrate competence against independent performance evidence.
8. Test transfer and negative transfer explicitly.
9. Keep simulator evidence separate from real-world safety and authorization.
10. Preserve all provenance, version, reviewer, limitation and rollback information.

## 7. Evidence limits

This dossier is a curated design input. It is not a systematic literature search, formal evidence grading, meta-analysis, independent reproduction, domain-expert validation or proof of biological plausibility. Each cited work supports only the specific contribution stated above. No source establishes that AL-446 is implemented or that IThink has acquired any skill.
