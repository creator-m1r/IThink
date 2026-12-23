# Research 225 — Executive Control, Task Switching, Metacognitive Monitoring and Calibration

**Scope:** scientific foundations for assessing goal-directed cognitive control, focus stability/flexibility, interruption and task switching, metacognitive confidence, error monitoring and resource-sensitive allocation of control.

**Architectural use:** AL-AR04-633 procedures AL633.01–08. This dossier complements, but does not replace, Research 17 (attention and priority selection) and Research 22 (epistemic state and metacognitive evaluation). Research 225 concentrates on executive regulation, task-set switching, the distinction between monitoring/specification/regulation, and modern metacognitive integration.

**Evidence rule:** distinguish empirical observations, review-level synthesis, computational theory, engineering analogy and measured IThink behavior. None of the cited neuroscience establishes that IThink implements the same biological mechanism.

## 1. Cognitive Control

**Source:** David Badre (2025), “Cognitive Control,” *Annual Review of Psychology*, 76(1), 167–195. DOI: https://doi.org/10.1146/annurev-psych-022024-103901. Open author manuscript: https://pmc.ncbi.nlm.nih.gov/articles/PMC12203801/

Badre reviews cognitive control as the set of functions supporting organization and execution of thought and behavior in line with goals. The review emphasizes two broad features: selecting behavior in context and monitoring ongoing behavior to adjust it. It also discusses how the content and structure of task representations affect control and behavioral flexibility.

**AL-633 consequence:** focus, task representation, selection, monitoring and adjustment should be assessed as related but distinguishable events. A system may have a correct task objective but an obsolete task representation, or a suitable control selection but incomplete monitoring evidence.

**Limitations:** a review of human and primate cognitive control does not provide a complete software controller or a direct map from neural structures to IThink modules.

## 2. Principles of Cognitive Control over Task Focus and Task Switching

**Source:** Tobias Egner (2023), “Principles of cognitive control over task focus and task switching,” *Nature Reviews Psychology*, 2, 702–714. DOI: https://doi.org/10.1038/s44159-023-00234-4. Open full text: https://pmc.ncbi.nlm.nih.gov/articles/PMC11409542/

Egner reviews cognitive stability (maintaining focus and protecting a task from distraction) and cognitive flexibility (switching tasks when circumstances change). The article argues that focus and switch readiness may involve distinguishable mechanisms, while strategic regulation is shaped by recent task demands and retrieval of contextually relevant past episodes.

**AL-633 consequence:** task persistence and readiness to switch must not be reduced to one simple scalar. The assessment should distinguish current focus, switch trigger, context change, task-set history, switch cost and episode-based reinstatement.

**Limitations:** the proposed architecture is a theoretical synthesis. It does not establish one universally optimal stability/flexibility setting or authorize a particular implementation in IThink.

## 3. The Expected Value of Control: An Integrative Theory of Anterior Cingulate Cortex Function

**Source:** Amitai Shenhav, Matthew M. Botvinick and Jonathan D. Cohen (2013), *Neuron*, 79(2), 217–240. DOI: https://doi.org/10.1016/j.neuron.2013.07.007. Open full text: https://pmc.ncbi.nlm.nih.gov/articles/PMC3767969/

The Expected Value of Control (EVC) framework models control allocation in terms of anticipated outcomes and the intrinsic costs of exerting control. The paper explicitly distinguishes monitoring, specification of a control signal and regulation/implementation of that signal.

**AL-633 consequence:** an assurance review must distinguish the evidence used to assess a situation, the owner decision that specifies a control disposition, and the runtime mechanism that implements it. A read-only assessor cannot silently combine these responsibilities or claim to have enacted a control choice.

**Limitations:** EVC is a theoretical computational account of cognitive control, not a universal objective function for every task. Its constructs must not be copied as an unvalidated global priority score or used to trade away hard safety, consent or authority constraints.

## 4. Metacognition and Confidence: A Review and Synthesis

**Source:** Stephen M. Fleming (2024), “Metacognition and Confidence: A Review and Synthesis,” *Annual Review of Psychology*, 75, 241–268. DOI: https://doi.org/10.1146/annurev-psych-022423-032425. PubMed: https://pubmed.ncbi.nlm.nih.gov/37722748/

Fleming reviews confidence and uncertainty across cognitive and neural levels, distinguishing uncertainty signals in task-specific systems from higher-level judgments about one's own decisions or actions. Metacognitive judgments are inferential and depend on models of both the world and the cognitive system; they can diverge from actual task performance.

**AL-633 consequence:** confidence reports must be bound to exact propositions and task contexts and evaluated against outcomes. A confidence score is not a transparent readout of internal truth or a substitute for correctness evidence.

**Limitations:** metacognitive judgments are fallible; the review does not imply complete introspective access or a single confidence mechanism that applies identically to every domain.

## 5. Towards an Integrative Neuroscience of Metacognition

**Source:** Stephen M. Fleming (2026), “Towards an integrative neuroscience of metacognition,” *Nature Reviews Neuroscience*, 27, 789–806. DOI: https://doi.org/10.1038/s41583-026-01081-x. Published 16 September 2026.

The review integrates behavioral, computational and neural evidence on self-evaluation. It discusses confidence as a self-directed estimate of performance, with local uncertainty signals and broader integration supporting more abstract self-beliefs.

**AL-633 consequence:** local confidence about a specific decision and a broader competence/self-belief are different levels of claim. Any generalization from repeated local judgments requires explicit evidence, scope, temporal coverage and calibration; it cannot be inferred from a single confident answer.

**Limitations:** the review concerns biological metacognition. Its hierarchical framing is a research perspective, not evidence that an artificial system has subjective experience, consciousness or a complete self-model.

## 6. Individual Differences in Attention Control: A Meta-Analysis and Re-Analysis of Latent Variable Studies

**Source:** Nash Unsworth, Ashley L. Miller and Deanna L. Strayer (2024), *Psychonomic Bulletin & Review*, 31, 2487–2533. DOI: https://doi.org/10.3758/s13423-024-02516-1

The meta-analysis and re-analysis considered 90 independent samples and more than 23,000 participants. The authors report evidence for a coherent attention-control factor in most included studies, while also examining relationships with working memory, shifting, fluid intelligence, long-term memory, reading comprehension, processing speed, task-unrelated thought and motivation.

**AL-633 consequence:** attention control can be evaluated through multiple observable task measures and relationships rather than relying solely on introspective self-report. Measurements should preserve construct definitions and avoid assuming one metric captures all executive regulation.

**Limitations:** latent-factor results describe covariance in human performance measures; they do not prove a single biological or computational control module, and they do not directly validate an IThink metric.

## 7. Towards a Common Conceptual Space for Metacognition in Perception and Memory

**Source:** Audrey Mazancieux, Michael Pereira, Nathan Faivre, Pascal Mamassian, Chris J. A. Moulin and colleagues (2023), *Nature Reviews Psychology*, 2, 751–766. DOI: https://doi.org/10.1038/s44159-023-00245-1

The review examines metacognitive judgments in perception and memory and discusses whether domain-general resources support these judgments or whether distinct metacognitive processes operate across domains. It highlights the need for comparable objective measures when studying metacognitive ability across tasks.

**AL-633 consequence:** cross-domain competence claims require careful measurement comparability. Similar confidence scales or labels do not establish that perceptual, memory, reasoning and planning confidence are calibrated in the same way.

**Limitations:** common measurement language does not prove a single domain-general metacognitive mechanism. Domain-specific calibration remains necessary.

## 8. Cognitive Control as Cost-Benefit Decision Making

**Source:** Wouter Kool, Amitai Shenhav and Matthew M. Botvinick (2017), “Cognitive Control as Cost-Benefit Decision Making,” in *The Wiley Handbook of Cognitive Control*. DOI: https://doi.org/10.1002/9781118920497.ch10

The chapter reviews models that relate control deployment to the costs and benefits of effortful processing. It discusses monitoring, specification and regulation as distinct functions and examines how control demand, effort and expected payoff relate to task performance.

**AL-633 consequence:** resource-sensitive reasoning should report the cost and expected benefit assumptions and keep decision, implementation and monitoring evidence distinct. The cost of additional reasoning is a decision-relevant factor, but it does not automatically outweigh required safety, evidence or verification obligations.

**Limitations:** cost-benefit models are explanatory frameworks, not a license to optimize every cognitive task with one scalar or to omit mandatory constraints.

## Synthesis for AL-633

The sources motivate the following assurance distinctions:

- Goal/task representation, control selection, implementation and monitoring are connected but non-identical.
- Maintaining focus and readiness to switch should be assessed separately; context change and switch costs matter.
- Monitoring, specification and regulation must remain distinguishable in evidence and ownership.
- Confidence is a fallible, inferential judgment; calibration requires suitable outcomes and reference classes.
- Local task confidence does not automatically justify global competence or self-belief.
- Attention and metacognition require multiple measures and explicit domain boundaries.
- Effort and resource costs are relevant to control allocation, but do not override canonical hard constraints, authority, consent or required verification.
- A successful outcome does not prove that the original decision was justified, and an error does not justify unbounded global overcorrection.

**Architectural boundary:** AL-633 is a read-only assurance layer over the Executive Control, Attention System and Metacognitive Monitor already defined by the Unified Mind Constitution and AL-AR04-073. AL-246 remains the attention/priority mechanism owner; AL-435 remains the epistemic/metacognitive evaluation owner. AL-633 creates no new controller, attention map, priority score, scheduler, task queue, confidence engine, calibration registry, self-model, error-correction mechanism or independent mind.
