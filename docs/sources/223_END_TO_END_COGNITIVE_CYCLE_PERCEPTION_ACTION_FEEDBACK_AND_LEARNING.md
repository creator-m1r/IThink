# Research 223 — End-to-End Cognitive Cycle: Perception, Action, Feedback and Learning

**Scope:** scientific and engineering sources on perception–action coupling, active perception, cognitive robotics, distributed sensorimotor control, model-based planning/learning, predictive processing, model-to-reality discrepancy and cumulative adaptation.

**Architectural use:** AL-AR04-631 procedures AL631.68–75. This research supports assurance of one continuous cognitive identity across existing canonical owners. It does not prescribe a new monolithic cognitive controller, a second world model, a separate event ledger, a new memory, or autonomous self-modification.

## 1. Perception–Action Cycle: Models, Architectures, and Hardware

**Source:** Vassilis Cutsuridis, Amir Hussain and John G. Taylor (eds.) (2011), *Perception-Action Cycle: Models, Architectures, and Hardware*, Springer. DOI: https://doi.org/10.1007/978-1-4419-1452-1

The volume frames the perception–action cycle as a circular exchange between an organism/agent and its environment: actions change the environment; sensory consequences are processed through perceptual hierarchies; those observations influence subsequent executive processing and actions. Its scope includes perception, attention, cognitive control, decision, monitoring, knowledge representation, reasoning, learning, memory, planning and action.

**AL-631 consequence:** a complete cycle must include both outward action and the inward evidence of its consequences. The assurance boundary cannot stop at a selected plan or successful command dispatch. It must trace the post-action observations and canonical state update that feed the next cycle.

**Limitations:** this is an edited research volume spanning different models and disciplines, not one agreed universal architecture or a single experimentally validated implementation.

## 2. Active Perception

**Source:** Ruzena Bajcsy (1988), “Active Perception,” *Proceedings of the IEEE*, 76(8), 966–1005. DOI: https://doi.org/10.1109/5.5968

Bajcsy's foundational treatment argues that perception is not merely passive reception: an agent may control sensing conditions or movement to obtain information relevant to a task. The choice of what and how to sense is coupled to the purpose and the uncertainty of the perceptual problem.

**AL-631 consequence:** perception quality must be assessed in relation to task context, sensor configuration and the actions that made observations possible. A missing observation may be due to sensing coverage or a sensing decision, not simply absent world information. The audit should preserve which observation was sought, what was actually acquired and what remained unknown.

**Limitations:** the 1988 paper predates modern multimodal foundation models and current robotics stacks; its conceptual contribution does not specify contemporary sensor-fusion, safety or identity-management contracts.

## 3. A Computational Model of Perception and Action for Cognitive Robotics

**Source:** Pascal Haazebroek, Saskia van Dantzig and Bernhard Hommel (2011), *Cognitive Processing*, 12, 355–365. DOI: https://doi.org/10.1007/s10339-011-0408-x

The HiTEC model treats perception and action planning as interacting processes rather than strictly separate sequential stages. It examines shared representations, task-context effects, attention, ideomotor learning and interactions between perception and action planning.

**AL-631 consequence:** cycle assurance should not assume that perception ends completely before planning begins, or that planning cannot influence what the system attends to and senses. It must preserve time-ordered interactions and task-context influence without confusing them with proof that one particular architecture is universally correct.

**Limitations:** HiTEC is a specific connectionist cognitive model and simulation framework; it is not a general-purpose architecture specification or evidence that all cognitive processing can be reduced to its units and activations.

## 4. Lessons for Robotics From the Control Architecture of the Octopus

**Source:** Dominic M. Sivitilli, Joshua R. Smith and David H. Gire (2022), *Frontiers in Robotics and AI*, 9, article 862391. DOI: https://doi.org/10.3389/frobt.2022.862391

The authors discuss the octopus peripheral nervous system and propose that distributed neural circuits in the arms support local sensorimotor processing while interacting with central brain-level behavioral decisions. The paper explores how this organization may inspire soft robotics with many degrees of freedom.

**AL-631 consequence:** local competence and central coordination need not be mutually exclusive. In IThink, specialized owners may process local evidence and execute bounded competencies while preserving one canonical cognitive identity, shared provenance and central accountability. The cycle audit checks the interface and lineage; it does not introduce independent sub-minds or delegate global identity to local modules.

**Limitations:** this is a hypothesis/theory paper drawing design lessons from a biological organism. It does not establish that an octopus has a human-like cognition architecture, nor that its control arrangement can be copied directly into software.

## 5. Dyna: An Integrated Architecture for Learning, Planning, and Reacting

**Source:** Richard S. Sutton (1991), “Dyna, an Integrated Architecture for Learning, Planning, and Reacting,” *SIGART Bulletin*, 2(4), 160–163. DOI: https://doi.org/10.1145/122344.122377. Related technical paper: “Integrated Architectures for Learning, Planning, and Reacting Based on Approximating Dynamic Programming” (1990), https://doi.org/10.1016/B978-1-55860-141-3.50030-4.

Dyna integrates trial-and-error learning, learned world models, planning and reacting in a repeated process that alternates between interaction with the environment and computation using a learned model. The architecture demonstrates how experience can update a model that subsequently informs planning.

**AL-631 consequence:** learning from action outcomes should be linked to the exact experience, model version, evaluation and later decision behavior. A repeated cycle must not treat a changed model as evidence of improvement by itself; the effects on future decisions and outcomes require separate evaluation.

**Limitations:** Dyna is a family of reinforcement-learning architectures studied under specific task and modeling assumptions. It does not provide general guarantees for safety-critical, partially observable, multi-agent or unrestricted real-world environments.

## 6. Predictive Processing in Cognitive Robotics: A Review

**Source:** Alejandra Ciria, Guido Schillaci, Giovanni Pezzulo, Verena V. Hafner and Bruno Lara (2021), *Neural Computation*, 33(5), 1402–1432. DOI: https://doi.org/10.1162/neco_a_01383

The review examines predictive processing in cognitive robotics and notes that related terms and frameworks—predictive coding, active inference, perceptual inference and the free-energy principle—are sometimes used interchangeably despite conceptual distinctions.

**AL-631 consequence:** predictions can guide attention, perception and action, while prediction errors may inform updates. However, the assurance specification must not collapse distinct theoretical frameworks into one vague “prediction loop.” It checks the exact model, prediction target, error definition, update rule and evidence owner actually used.

**Limitations:** predictive processing is a family of theoretical and computational approaches with active scientific debate; the review does not establish one framework as a complete explanation of cognition or a universal engineering design.

## 7. Safety-Critical Controller Verification via Sim2Real Gap Quantification

**Source:** Prithvi Akella, Wyatt Ubellacker and Aaron D. Ames (2022), “Safety-Critical Controller Verification via Sim2Real Gap Quantification,” arXiv:2209.09337. https://arxiv.org/abs/2209.09337

The work studies quantifying discrepancies between a nominal simulation model and physical system behavior, then incorporating a bounded sim-to-real gap into a model used for controller synthesis and probabilistic verification. The authors demonstrate the method on selected robotic platforms.

**AL-631 consequence:** model predictions and simulated outcomes must be distinguished from measured physical outcomes. A model-to-reality discrepancy requires explicit evidence, uncertainty bounds and applicability conditions. Successful simulation is not proof of real-world behavior.

**Limitations:** the method's guarantees depend on its assumptions, data, discrepancy quantification and studied systems. It does not imply that all model errors can be bounded or that hardware validation is unnecessary in every application.

## 8. Artificial Cognition vs. Artificial Intelligence for Next-Generation Autonomous Robotic Agents

**Source:** Giulio Sandini, Alessandra Sciutti and Paolo Morasso (2024), *Frontiers in Computational Neuroscience*, 18, article 1349408. DOI: https://doi.org/10.3389/fncom.2024.1349408

The article discusses embodied cognition, self-organization, body models, developmental robotics, action simulation and the design of autonomous robotic agents. It argues for considering the interaction of perception, action, development and embodiment rather than treating intelligence as detached symbol manipulation alone.

**AL-631 consequence:** competence claims must be grounded in the actual agent/environment interface and its sensorimotor capabilities. An internal model or explanation is not equivalent to demonstrated ability to perceive, predict and act under the relevant physical conditions.

**Limitations:** this is a perspective/review contribution across a broad field; its conceptual proposals do not constitute a validated implementation blueprint or universal metric for artificial cognition.

## 9. Cognitive Robotics

**Source:** Giulio Sandini, Alessandra Sciutti and David Vernon (2021), “Cognitive Robotics,” in *Encyclopedia of Robotics*, Springer. Author manuscript: https://www.vernon.eu/publications/2021_Sandini_et_al.pdf

The chapter describes cognitive robotics as the integration of core cognitive abilities for adaptive behavior in uncertain, dynamic and under-specified environments. It discusses perception, attention, anticipation, simulation, intention, planning, learning, adaptation, episodic/semantic memory and the coordination of these abilities within a cognitive architecture. It also distinguishes an exploration–prediction cycle from a narrower action–perception loop.

**AL-631 consequence:** the full cognitive cycle must include anticipation and learning, not only a sense–plan–act chain. The architecture must coordinate specialized abilities while preserving their canonical ownership, explicit dynamic relations and evidence lineage.

**Limitations:** an encyclopedia chapter synthesizes a field rather than validating a single architecture. Its conceptual taxonomy should guide coverage questions, not be copied as a fixed implementation decomposition.

## Synthesis for AL-631

The sources support the following bounded requirements:

- Perception and action are coupled through environmental consequences; a cycle is incomplete without post-action observation.
- Sensing can be goal-directed; the system must preserve why information was sought and what was actually observed.
- Task context and action anticipation can influence perception and attention; temporal interaction must remain traceable.
- Distributed local processing can coexist with central coordination, but biological analogy does not justify independent software minds.
- Learning from interaction must link source episodes, model changes and later measurable effects.
- Predictive frameworks must be distinguished rather than collapsed into an unspecified cognitive loop.
- Simulation/model outputs must remain distinct from physical observations, with model-to-reality discrepancies and applicability limits explicit.
- A claim of competence improvement requires comparable evaluation, not merely a new internal representation or more confident explanation.

**Architectural boundary:** AL-AR04-631 remains a read-only assurance layer over the existing IThink owners. It checks cross-owner continuity, provenance, validity and evidence. It does not implement a monolithic sense–think–act controller, duplicate the world model, create a second episodic memory or event stream, generate goals, perform planning, authorize actions, execute control, run experiments or promote learned competencies.
