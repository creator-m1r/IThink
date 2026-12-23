# Research 35 — Meta-Learning, Self-Regulated Learning, Strategy Adaptation & Transfer

**Supports:** AL-AR04-447.  
**Evidence status:** selected research dossier for architectural design; not a systematic review, meta-analysis or independent reproduction.  
**Selection rule:** retain publication metadata, method, supported design implication and limitation. Do not convert findings from bounded educational studies into universal claims about machine cognition.

## 1. Self-regulated learning as a recursive process

### 1.1 Zimmerman, Barry J. (2000). “Attaining Self-Regulation: A Social Cognitive Perspective.” In *Handbook of Self-Regulation*, pp. 13–39.
- DOI: https://doi.org/10.1016/B978-012109890-2/50031-7
- Contribution: influential cyclical account of forethought, performance/self-control and self-reflection.
- Architectural implication: learning regulation must cover planning before practice, monitoring/control during enactment and evidence-based reflection afterward.
- Limitation: conceptual framework, not a universal algorithm or a guarantee of effective self-regulation in every task.

### 1.2 Panadero, Ernesto (2017). “A Review of Self-regulated Learning: Six Models and Four Directions for Research.” *Frontiers in Psychology*, 8, 422.
- DOI: https://doi.org/10.3389/fpsyg.2017.00422
- Contribution: reviews six major SRL models and compares their components and phases.
- Architectural implication: AL-447 uses a recursive process model while preserving the fact that multiple SRL frameworks emphasize different mechanisms; no single diagram is treated as complete.
- Limitation: review scope and model selection bound the synthesis.

### 1.3 Winne, Philip H.; Hadwin, Allyson F. (1998). “Studying as Self-Regulated Learning.” In *Metacognition in Educational Theory and Practice*, pp. 277–304.
- Contribution: COPES framework (conditions, operations, products, evaluations and standards) and a multi-phase account of learning regulation.
- Architectural implication: represent task conditions, operations, produced results, evaluation signals and standards explicitly; monitoring may recursively revise earlier planning.
- Limitation: theoretical account developed in educational study contexts; requires adaptation and validation for computational agents.

### 1.4 Panadero, Ernesto; Alonso-Tapia, Jesús (2014). “How do students self-regulate? Review of Zimmerman’s cyclical model of self-regulated learning.” *Anales de Psicología*, 30(2), 450–462.
- DOI: https://doi.org/10.6018/analesps.30.2.167221
- Contribution: examines the cyclical model and its operational phases.
- Architectural implication: preserve feedback between phases and model adaptation, rather than a one-pass lesson pipeline.
- Limitation: human educational research does not directly validate an artificial cognitive architecture.

## 2. Meta-learning and learning algorithms

### 2.1 Binz, Marcel; Dasgupta, Ishita; Jagadish, Akshay; Botvinick, Matthew; Wang, Jane X.; Schulz, Eric (2023). “Meta-Learned Models of Cognition.” *Behavioral and Brain Sciences* (preprint).
- URL: https://arxiv.org/abs/2304.06729
- Contribution: proposes a research program for using meta-learning to construct models of cognition, including learning algorithms under repeated interaction and resource constraints.
- Architectural implication: the learning system can be studied at a second level: not only what is learned, but how learning algorithms are selected and adapted.
- Limitation: a research program and theoretical synthesis, not proof that meta-learning yields a general artificial mind.

### 2.2 Finn, Chelsea; Abbeel, Pieter; Levine, Sergey (2017). “Model-Agnostic Meta-Learning for Fast Adaptation of Deep Networks.” ICML 2017.
- URL: https://proceedings.mlr.press/v70/finn17a.html
- Contribution: formalizes learning initial parameters that enable fast adaptation across a distribution of tasks.
- Architectural implication: test adaptation across task families and measure performance on held-out tasks; distinguish within-task learning from across-task improvement.
- Limitation: gradient-based optimization in specified task distributions is not equivalent to symbolic, procedural or human-like learning-to-learn.

### 2.3 Hospedales, Timothy; Antoniou, Antreas; Micaelli, Paul; Storkey, Amos (2022). “Meta-Learning in Neural Networks: A Survey.” *IEEE Transactions on Pattern Analysis and Machine Intelligence*, 44(9), 5149–5169.
- DOI: https://doi.org/10.1109/TPAMI.2021.3079209
- Contribution: surveys meta-learning approaches and distinguishes optimization-, metric- and model-based families.
- Architectural implication: maintain explicit method families and compare them by task assumptions, data requirements, adaptation cost and generalization.
- Limitation: neural-network meta-learning survey; AL-447 is not defined as a neural-only mechanism.

## 3. Transfer of metacognitive regulation and strategic mindset

### 3.1 “Far Transfer of Metacognitive Regulation: From Cognitive Learning Strategy Use to Mental Effort Regulation” (2024). *Educational Psychology Review*.
- DOI: https://doi.org/10.1007/s10648-024-09983-x
- Contribution: field study with randomized groups; reports evidence of far transfer of metacognitive regulation to mental-effort regulation in the studied student population, with small effect sizes.
- Architectural implication: transfer of learning-regulation strategies is testable but must be measured independently and reported with effect-size/sample limitations.
- Limitation: school-age participants, specific interventions and tasks; does not establish universal far transfer.

### 3.2 “A strategic mindset predicts and promotes effective learning and academic performance” (2025). *npj Science of Learning*.
- URL: https://www.nature.com/articles/s41539-025-00367-6
- Contribution: investigates strategic mindset and how reflection, use and adaptation of learning methods relate to effective learning and performance.
- Architectural implication: represent a policy for selecting, trying, evaluating and changing learning methods, not only a fixed curriculum.
- Limitation: findings are bounded by the reported studies and educational settings.

### 3.3 “The Relationship Between Self-Regulated Learning and Executive Functions—a Systematic Review” (2024). *Educational Psychology Review*.
- DOI: https://doi.org/10.1007/s10648-024-09932-8
- Contribution: systematic review of relationships between SRL and executive functions, highlighting conceptual overlap and the need for careful distinctions.
- Architectural implication: explicit owner boundaries are necessary between AL-447 learning regulation, AL-435 metacognition and AL-441 executive control.
- Limitation: relationship evidence does not imply the constructs are identical or reducible to one mechanism.

### 3.4 “Investigating the relationship between self-regulated learning, metacognition, and executive functions by focusing on academic transition phases: a systematic review” (2023). *Current Psychology*.
- DOI: https://doi.org/10.1007/s12144-023-05551-8
- Contribution: reviews links among self-regulated learning, metacognition and executive functions, including planning, monitoring and regulation.
- Architectural implication: learning regulation requires coordination across cognition, resources and metacognitive evaluation while preserving separate functions.
- Limitation: educational transition focus; not a universal cognitive taxonomy.

## 4. Smart learning environments and strategy monitoring

### 4.1 “Leveraging opportunities for self-regulated learning in smart learning environments” (2024). *Smart Learning Environments*.
- DOI: https://doi.org/10.1186/s40561-024-00359-w
- Contribution: examines how smart learning environments can support planning, strategy enactment, monitoring and regulation.
- Architectural implication: learning systems should make task context, available resources, feedback and strategy use observable enough to support informed adaptation.
- Limitation: educational technology design does not by itself prove improved general intelligence.

### 4.2 “Effects of short- and long-term prompting in learning journals on strategy use, self-efficacy, and learning outcomes” (2024). *Instructional Science*.
- DOI: https://doi.org/10.1007/s11251-024-09671-x
- Contribution: examines prompting and learning-journal support for strategy use and learning outcomes.
- Architectural implication: reflection prompts and explicit episode records can be treated as interventions whose effects require evaluation, not assumed benefits.
- Limitation: study population, learning tasks and prompting design constrain generalization.

### 4.3 “Relations between undergraduates’ self-regulated learning skill mastery during digital training and biology performance” (2023). *Metacognition and Learning*.
- DOI: https://doi.org/10.1007/s11409-023-09356-9
- Contribution: studies digital training of self-regulated learning strategies and relationships with biology performance.
- Architectural implication: learning-to-learn skills and domain performance should be measured separately and then related empirically.
- Limitation: specific intervention, learner group and academic domain.

## 5. Synthesis for AL-447

The selected literature motivates the following design commitments:
1. Represent learning as a recursive cycle of task analysis, goal definition, strategy planning, enactment, monitoring, evaluation and adaptation.
2. Model task conditions and standards explicitly; progress is interpreted relative to declared outcomes.
3. Distinguish domain learning from improvement in strategy selection and regulation.
4. Treat strategy effectiveness as conditional on task, prior knowledge, implementation fidelity, context and evidence quality.
5. Evaluate near and far transfer separately; transfer is not presumed.
6. Preserve strategy alternatives, negative results, uncertainty and confounds.
7. Coordinate but do not collapse metacognition, executive control, attention and resource regulation.
8. Test meta-learning policies on held-out tasks rather than only on the episodes used to tune them.
9. Govern durable strategy changes; do not permit silent self-modification of canonical knowledge or production policy.

## 6. Evidence limits

This dossier is a curated design input, not a systematic search, formal evidence grading, meta-analysis or independent reproduction. Educational studies support only the studied populations, interventions and task contexts. Neural meta-learning methods support adaptation within their specified task distributions, not universal human-like cognition. AL-447 is a proposed architecture and has not been implemented or empirically validated.
