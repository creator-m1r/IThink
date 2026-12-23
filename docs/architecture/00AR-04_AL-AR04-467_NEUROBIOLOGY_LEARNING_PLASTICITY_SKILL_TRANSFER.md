# AL-AR04-467 — Neurobiology of Learning, Plasticity, Skill Acquisition and Knowledge Transfer

**Maturity:** L1 — scientific/architectural research specification  
**Status:** Draft for review; no implementation, empirical validation or runtime behavior claimed  
**Branch:** `al-ar04-467-neurobiology-learning-plasticity-transfer`  
**Predecessor:** AL-AR04-466  
**Scope type:** biological neuroscience evidence and competing computational accounts only

## 1. Purpose

AL-467 studies how nervous systems learn from experience, detect mismatches between prediction and observation, assign credit to the causes of outcomes, modify neural representations, consolidate some experiences, preserve context-specific knowledge, acquire skills and transfer learned structure to new situations.

The central question is not simply "how does the brain change?" It is: **how does a distributed organism transform experience into a durable, context-sensitive and appropriately generalizable change in future perception, prediction, understanding and behavior?**

A local synaptic modification is not yet a complete account of learning. Learning must be examined across levels: behavior, computational variables, neural population dynamics, cellular processes, synaptic mechanisms, systems consolidation and later generalization.

## 2. Strict architectural boundary and ownership

AL-467 is a scientific evidence map. It is not a learner implementation.

| Existing owner | Retained responsibility | AL-467 boundary |
|---|---|---|
| AL-073 | Unified identity, working state and cognitive runtime | No new runtime or learner |
| AL-423 | Sole canonical World Model | No second world model or truth store |
| AL-214 | Learning trajectory and learning-process ownership | No replacement learner, training scheduler or update authority |
| AL-074 / AL-023 | Long-term memory and retrieval | No second memory store, consolidation engine or retrieval owner |
| AL-247 | Internal models, prediction error and counterfactual reasoning | No duplicate prediction/error engine |
| AL-441 | Executive control, task maintenance and monitoring | No separate executive or metacognitive controller |
| AL-436 | Semantic integration and unified understanding | No second meaning-integration system |
| AL-437 | Abstraction, hierarchy and generalized-rule formation | No competing abstraction engine |
| AL-466 | Planning and prospective-goal neuroscience | No plan generator or planner |
| AL-427 | Decision selection | No alternative decision authority |
| AL-417 | Real-world action authorization | No action permission or execution |

Any future operational proposal must first map its procedures to these owners and identify whether an existing contract must be extended. A neuroscience review cannot silently grant write access to canonical memory, the World Model, learning trajectory or action state.

## 3. Core research questions

1. What exactly changes when an organism learns: performance, representation, prediction, policy, neural dynamics, synaptic efficacy or several of these?
2. Which prediction was made, what observation was compared with it, and what type of error signal was generated?
3. How is credit assigned to earlier states, actions, stimuli, synapses or internal representations when feedback is delayed?
4. How do plasticity and neuromodulatory signals interact across cell types and circuits?
5. How do rapid acquisition and slower consolidation cooperate?
6. Why are some memories stabilized while others remain labile, context-bound or inaccessible?
7. How do sleep and awake replay contribute to memory and later behavior, and which claims remain contested?
8. How does a learner infer that the environment or task context has changed?
9. How are skills refined, chunked and automatized without losing the ability to adapt?
10. What evidence demonstrates transfer to a genuinely new task rather than repetition or superficial similarity?
11. How does a learner distinguish its own prediction from verified information?
12. How can biological findings inform explicit algorithms without copying metaphors as mechanisms?

## 4. Essential distinctions

- Learning vs performance; acquisition vs retention; retention vs transfer.
- Behavioral improvement vs neural change; synaptic plasticity vs systems learning.
- Sensory prediction error vs state prediction error vs reward prediction error vs performance error vs surprise.
- Error detection vs credit assignment vs corrective update vs verification.
- Teaching signal vs neuromodulator vs reward vs feedback.
- Eligibility trace vs behavioral-timescale plasticity vs prospective configuration.
- Local plasticity vs distributed network reorganization.
- Rapid episodic encoding vs slow distributed integration.
- Awake replay vs sleep-associated replay; replay vs conscious recollection.
- Consolidation vs transfer; stabilization vs abstraction.
- Context inference vs retrieval failure vs forgetting.
- Proactive interference vs retroactive interference vs catastrophic interference.
- Motor adaptation vs motor sequence learning vs reinforcement-based skill acquisition.
- Skill fluency vs conceptual understanding vs transfer.
- Near transfer vs far transfer; generalization vs overgeneralization.
- Novelty response vs curiosity vs information gain.
- Confidence vs accuracy vs retained knowledge.
- Biological mechanism vs computational analogy vs software implementation.

## 5. Research synthesis and evidence status

### 5.1 Prediction accuracy and unsupervised experience
A 2024 Trends in Cognitive Sciences review argues that unsupervised experience does not automatically improve learning. Learners can self-reinforce predictions, but the result depends on the accuracy of internal representations and their alignment with the task. This is a key warning against self-confirming systems.

### 5.2 Credit assignment and prospective configuration
The prospective-configuration account proposes that a network may infer a desired activity pattern before synaptic changes consolidate it. It is a computational/neuroscientific proposal, not proof that biological cortex literally implements machine-learning backpropagation. Delayed feedback and assignment of credit across time remain central open problems.

### 5.3 Synaptic plasticity is not the whole of learning
Lisberger (2024) emphasizes that synaptic plasticity is local, whereas behavioral learning is a systems-level phenomenon involving instructive signals, multiple plasticity sites and circuit dynamics. A change at one synapse is not sufficient evidence for a complete learned skill or knowledge representation.

### 5.4 Sensory cortex and prediction
A 2025 review describes learning-related changes across sensory neocortex, including interactions between expectation, incoming sensory signals and reinforcement. This challenges the assumption that learning is confined to frontal, motor or reward-related areas.

### 5.5 Systems consolidation and selectivity
Research on recall-gated consolidation and synaptic dynamics shows candidate mechanisms by which transient learning changes can become stable across interacting systems. Selectivity matters: indiscriminate transfer may preserve noise or damage generalization.

### 5.6 Hippocampal replay
A 2025 review highlights competing interpretations of awake replay, including future-oriented value updating and memory tagging. Awake replay must not be collapsed into sleep replay or assigned one universal function.

### 5.7 Context and continual learning
Contextual continual-learning research identifies the need to maintain multiple memories and infer changing contexts. Direct evidence for all proposed mechanisms remains incomplete. Context changes can resemble forgetting or model error if the task is not properly characterized.

### 5.8 Skill learning and development
Fandakova & Wenger (2024) review skill learning across development and the interaction of control and representation systems. Practice, maturation, domain and task type influence the course of acquisition; fixed universal stages should not be assumed.

## 6. Algorithms AL467.01–AL467.37

### AL467.01 — Learning as multilevel change

**Purpose:** Distinguish behavioral improvement, computational parameter change, neural population dynamics, cellular plasticity and synaptic modification; explain why none alone exhausts learning.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.02 — Prediction-error taxonomy

**Purpose:** Separate sensory prediction error, state prediction error, reward prediction error, performance error, teaching signal and surprise; record what was predicted, by whom/what, and at which level.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.03 — Prediction accuracy and learning opportunity

**Purpose:** Analyze how prior representations determine prediction quality and why self-reinforcing inaccurate predictions can impair unsupervised learning.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.04 — Credit assignment across time

**Purpose:** Compare candidate mechanisms for assigning delayed outcomes to earlier states, actions, synapses or representations; preserve temporal and structural uncertainty.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.05 — Eligibility traces and delayed instruction

**Purpose:** Describe activity-dependent traces that can bridge the delay between synaptic activity and later instructive/modulatory signals; distinguish model proposals from established universals.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.06 — Prospective configuration and target activity

**Purpose:** Analyze accounts in which networks infer desired future activity patterns before consolidating synaptic changes; compare with backpropagation analogies without asserting equivalence.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.07 — Synaptic plasticity rule families

**Purpose:** Compare LTP, LTD, spike-timing-dependent plasticity, behavioral-timescale plasticity and structural plasticity; preserve cell, synapse, region and protocol specificity.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.08 — Neuromodulatory teaching and uncertainty signals

**Purpose:** Review dopamine, acetylcholine, noradrenaline and other modulators as context-dependent signals; do not map one transmitter to one simple scalar.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.09 — Sensory cortex plasticity

**Purpose:** Analyze how learned expectations, sensory input and reinforcement alter sensory cortical representations and responses.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.10 — Cerebellar contributions to acquisition and adaptation

**Purpose:** Compare cerebellar error-based adaptation, task acquisition, switching and contributions to cortical dynamics without treating cerebellum as a universal learner.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.11 — Basal ganglia and reinforcement learning

**Purpose:** Review action-outcome, reward prediction and policy-related learning signals; distinguish task, circuit, cell-type and species evidence.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.12 — Hippocampal encoding and episodic learning

**Purpose:** Analyze rapid encoding of events and relational structure, including context and sequence, without equating episodic memory with all learning.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.13 — Sleep and offline consolidation

**Purpose:** Compare sleep stages, replay, synaptic processes and systems-level consolidation; separate evidence for memory stabilization from claims of universal overnight learning.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.14 — Awake replay and memory tagging

**Purpose:** Distinguish replay during awake rest from sleep replay; compare online choice, future value updating and memory-tagging hypotheses.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.15 — Selective systems consolidation

**Purpose:** Analyze why some labile traces stabilize or transfer while others do not; include relevance, reliability, prior knowledge and generalization criteria.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.16 — Complementary learning systems

**Purpose:** Compare rapid episodic learning and slower distributed integration; examine when memory transfer aids or harms generalization.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.17 — Context inference and latent-state learning

**Purpose:** Analyze how learners infer that a task/environment context changed, preserve context-specific knowledge and avoid destructive mixing.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.18 — Continual learning and interference

**Purpose:** Classify catastrophic interference, proactive interference, retroactive interference, context confusion and adaptive forgetting as distinct phenomena.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.19 — Skill acquisition stages

**Purpose:** Compare early cognitive/control-intensive learning, refinement, chunking and automatization; do not assume rigid universal stage boundaries.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.20 — Perceptual learning and representation refinement

**Purpose:** Analyze experience-dependent changes in discrimination, feature selectivity, invariance and task-specific sensory coding.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.21 — Motor learning and internal model adaptation

**Purpose:** Separate adaptation, sequence learning, reinforcement-based skill acquisition and use-dependent plasticity.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.22 — Transfer of learning

**Purpose:** Distinguish near transfer, far transfer, structural transfer, analogical transfer and context-dependent transfer; specify what remains invariant.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.23 — Generalization and abstraction

**Purpose:** Analyze how specific episodes contribute to reusable regularities, schemas and concepts; preserve boundary conditions and counterexamples.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.24 — Learning from positive and negative outcomes

**Purpose:** Compare reward, punishment, omission, neutral feedback, error correction and absence of feedback; avoid assuming symmetric learning.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.25 — Exploration and information gain

**Purpose:** Review novelty, uncertainty, curiosity-like behavior and information-seeking; distinguish exploratory behavior from successful learning.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.26 — Learning-rate adaptation and stability

**Purpose:** Analyze adaptive plasticity, stability-plasticity trade-offs, uncertainty and confidence; do not impose one global learning rate.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.27 — Metacognitive monitoring of learning

**Purpose:** Distinguish subjective confidence, predicted future performance, actual retention and calibrated self-assessment.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.28 — Retrieval practice and reconsolidation

**Purpose:** Compare retrieval-induced strengthening, retrieval failure, updating after reactivation and reconsolidation boundary conditions.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.29 — Forgetting and adaptive memory revision

**Purpose:** Distinguish decay, interference, retrieval competition, active suppression and context-dependent inaccessibility.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.30 — Error detection versus correction

**Purpose:** Separate detecting mismatch, identifying cause, selecting corrective update and verifying the correction.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.31 — Causal attribution and credit assignment

**Purpose:** Analyze how learners distinguish action-caused outcomes from coincident events, environmental change and other-agent contributions.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.32 — Developmental plasticity and sensitive periods

**Purpose:** Preserve age, developmental stage, experience and domain-specific sensitive-period constraints.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.33 — Expertise and chunk formation

**Purpose:** Analyze how practice changes representations, chunk boundaries, retrieval speed and attentional demands; do not equate fluency with understanding.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.34 — Individual differences and learning environments

**Purpose:** Track prior knowledge, strategy, sleep, motivation, stress, sensory access, instruction and task design as moderators, not deterministic labels.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.35 — Learning without immediate external feedback

**Purpose:** Compare self-supervised prediction, observation, internal simulation and delayed outcome feedback; mark what can and cannot be verified.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.36 — Biological-to-computational translation limits

**Purpose:** Evaluate when neural learning findings can inform explicit symbolic algorithms and when the mapping is only an analogy.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

### AL467.37 — Evidence quality and falsifiable learning theories

**Purpose:** Compare behavioral, electrophysiological, imaging, lesion, intervention and computational evidence; record causal strength, replication and alternatives.

**Input:** a traceable behavioral study, neural study, computational account, review or learning claim; preserve source version, species/population, age, task, training history, feedback schedule, retention interval, method and outcome measures whenever reported.

**Procedure:** (1) Define the learning phenomenon and distinguish acquisition, performance, retention, transfer and consolidation. (2) Identify the level of analysis: behavior, computation, population dynamics, cellular mechanism or synaptic mechanism. (3) State the predicted quantity, observed comparator and any error/teaching signal; do not infer a prediction error from a generic mismatch. (4) Identify candidate updating components and the credit-assignment problem, including delays and confounds. (5) Extract relevant neural systems, cell types, synapses, neuromodulators and timescales without assigning a unique function from activation alone. (6) Separate immediate acquisition from later retention, replay, sleep and systems consolidation. (7) Test whether the evidence concerns context-specific learning, interference, skill refinement or transfer to a distinct task. (8) Record competing accounts, causal status, alternative explanations and falsifiable predictions. (9) Map implications to existing IThink owners; do not create or modify their runtime responsibilities. (10) State what the evidence does not establish and leave unresolved claims explicit.

**Intermediate record:** learning type; task/context; training and feedback; predicted variable; error type; candidate teaching signal; neural/cellular level; time course; retention/transfer result; causal status; alternative accounts; population limits; provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and architecture-owner mapping. No autonomous update, memory write, weight change or real-world action.

**Verification:** independent reader can trace every claim to its source; acquisition is not conflated with retention; biological level is explicit; transfer is directly measured rather than assumed; no duplicate owner is introduced.

## 7. Competing accounts — preserve the differences

Maintain distinct evidence records for: reward prediction error; sensory/state prediction error; precision-weighted prediction; eligibility traces; behavioral-timescale synaptic plasticity; prospective configuration; Hebbian and spike-timing-dependent plasticity; neuromodulatory teaching; cerebellar error-based adaptation; basal-ganglia reinforcement learning; cortical representational plasticity; hippocampal rapid encoding; awake replay; sleep-associated replay; systems consolidation; complementary learning systems; recall-gated consolidation; latent-context inference; model-based and model-free learning; retrieval-induced strengthening; reconsolidation; and adaptive forgetting.

For each account record: target task; predicted variable; update target; temporal credit-assignment mechanism; neural/cellular substrate proposed; evidence level; assumptions; boundary conditions; behavioral predictions; causal support; counterevidence; and unresolved questions. Do not combine these into one universal learning algorithm.

## 8. Sixty-three invariants

1. AL-467 is a neuroscience evidence specification, not a new learning runtime.
2. AL-073 remains the sole unified cognitive identity and runtime.
3. AL-423 remains the sole canonical World Model.
4. AL-214 retains learning trajectory and learning-process ownership.
5. AL-074 and AL-023 retain long-term memory and retrieval ownership.
6. AL-247 retains internal models, prediction error and counterfactual reasoning ownership.
7. AL-441 retains executive control, task maintenance and monitoring ownership.
8. AL-436 retains semantic integration and unified understanding ownership.
9. AL-437 retains abstraction, hierarchy and generalized-rule formation ownership.
10. AL-466 retains planning and prospective-goal neuroscience scope.
11. AL-467 does not duplicate learning, memory, prediction-error, abstraction or skill runtime algorithms.
12. Behavioral learning is not identical to synaptic plasticity.
13. Synaptic plasticity is not by itself sufficient to explain systems-level behavioral learning.
14. Learning can involve distributed changes across multiple regions, cell types and timescales.
15. Prediction error must identify the predicted quantity and observed comparator.
16. Reward prediction error is not interchangeable with sensory prediction error.
17. State prediction error is not interchangeable with performance error.
18. Surprise is not automatically a teaching signal.
19. Prediction errors may be unsigned, signed, precision-weighted or task-specific; the evidence must specify.
20. An inaccurate internal representation can reinforce an incorrect prediction during unsupervised experience.
21. Credit assignment is distinct from error detection.
22. Credit assignment across time is distinct from selecting a learning rate.
23. Eligibility traces are candidate mechanisms, not universal established facts.
24. Neuromodulators are context-dependent and cannot be reduced to one universal scalar signal.
25. Dopamine is not a synonym for pleasure or all forms of learning.
26. Plasticity rules vary by synapse, cell type, region, history and protocol.
27. LTP and LTD are mechanisms studied in specific preparations, not direct measures of whole-person learning.
28. Structural plasticity and functional synaptic efficacy changes are distinct.
29. Behavioral-timescale plasticity must preserve its specific cellular and task context.
30. Prospective configuration is a proposed learning principle, not proof that cortex implements backpropagation.
31. Cerebellar learning is not a universal account of cognitive learning.
32. Basal ganglia reinforcement signals do not explain all forms of skill or knowledge acquisition.
33. Sensory cortex can exhibit learning-related plasticity; learning is not confined to frontal or motor regions.
34. Hippocampal rapid learning is not identical to long-term systems consolidation.
35. Awake replay and sleep replay must be analyzed separately.
36. Replay does not necessarily mean a literal conscious replay of experience.
37. Offline replay may serve multiple functions; evidence must distinguish them.
38. Consolidation is selective and not every experience becomes durable memory.
39. Systems consolidation does not always mean complete transfer from hippocampus to cortex.
40. Memory transfer can aid generalization or produce overgeneralization and loss of episodic detail.
41. Rapid episodic learning and slow distributed learning can coexist.
42. Context inference is distinct from memory retrieval and from context switching.
43. Continual learning must preserve proactive and retroactive interference as different failure modes.
44. Adaptive forgetting is not necessarily a defect; it may reduce interference or resource demands.
45. Skill acquisition stages are descriptive patterns, not mandatory fixed phases.
46. Automatization does not prove conceptual understanding or transfer.
47. Perceptual learning is task- and stimulus-dependent.
48. Motor adaptation, motor sequence learning and reinforcement-based skill learning are distinct.
49. Near transfer does not establish far transfer.
50. Generalization requires explicit task and context boundaries.
51. An observed correlation between practice and improvement does not identify the learning mechanism.
52. Positive and negative feedback can have asymmetric effects.
53. Absence of feedback is not equivalent to negative feedback.
54. Exploration is not necessarily curiosity and novelty is not necessarily informative.
55. Learning-rate adaptation may vary across components and timescales.
56. Confidence is not equivalent to accuracy or retained knowledge.
57. Retrieval can strengthen, modify or destabilize a memory depending on conditions.
58. Reconsolidation is not an unrestricted opportunity to rewrite any memory.
59. Forgetting, inaccessibility and active suppression are distinct hypotheses.
60. Error detection, causal diagnosis, correction and verification are separate operations.
61. Outcome attribution must consider confounds, context shifts and other agents.
62. Developmental plasticity claims preserve age and domain-specific boundaries.
63. Expertise and speed do not establish understanding or general intelligence.
64. Individual differences are moderators and cannot be used as deterministic predictions without evidence.
65. Self-supervised learning requires a verifiable prediction target or later evidence; self-consistency alone is not truth.
66. Biological mechanisms cannot be copied into symbolic software without an explicit translation argument.
67. Computational model fit does not prove biological implementation.
68. Every claim retains provenance, population, task, method, causal status, limitations and confidence.
69. All research-review scenarios begin NOT_STARTED until actually completed and independently reviewed.

## 9. Ten read-only projections

### IM467-P01 — Prediction and error taxonomy

Predicted variable, comparator, error type, sign, magnitude, uncertainty, timescale and context.

**Access contract:** task-scoped, read-only evidence view. It cannot update learning trajectory, long-term memory, the canonical World Model, semantic knowledge, executive state or external environment.

### IM467-P02 — Credit assignment and teaching signals

Candidate source of instruction, delayed outcome, eligibility trace, responsible components and uncertainty.

**Access contract:** task-scoped, read-only evidence view. It cannot update learning trajectory, long-term memory, the canonical World Model, semantic knowledge, executive state or external environment.

### IM467-P03 — Synaptic and cellular plasticity

Plasticity mechanism, cell type, synapse, brain region, induction protocol, persistence and evidence.

**Access contract:** task-scoped, read-only evidence view. It cannot update learning trajectory, long-term memory, the canonical World Model, semantic knowledge, executive state or external environment.

### IM467-P04 — Neuromodulation and uncertainty

Modulator, circuit, inferred signal, task context, uncertainty, alternative interpretations and causal evidence.

**Access contract:** task-scoped, read-only evidence view. It cannot update learning trajectory, long-term memory, the canonical World Model, semantic knowledge, executive state or external environment.

### IM467-P05 — Memory encoding and consolidation

Initial encoding, labile/stable state, replay, sleep/wake context, systems interaction and retention.

**Access contract:** task-scoped, read-only evidence view. It cannot update learning trajectory, long-term memory, the canonical World Model, semantic knowledge, executive state or external environment.

### IM467-P06 — Context and continual learning

Latent context, transition evidence, memory coexistence, interference type and context-specific retrieval.

**Access contract:** task-scoped, read-only evidence view. It cannot update learning trajectory, long-term memory, the canonical World Model, semantic knowledge, executive state or external environment.

### IM467-P07 — Skill and automatization

Skill domain, acquisition phase, performance metric, chunking, control demands and transfer.

**Access contract:** task-scoped, read-only evidence view. It cannot update learning trajectory, long-term memory, the canonical World Model, semantic knowledge, executive state or external environment.

### IM467-P08 — Transfer and generalization

Source task, target task, invariant structure, context distance, boundary conditions and counterexamples.

**Access contract:** task-scoped, read-only evidence view. It cannot update learning trajectory, long-term memory, the canonical World Model, semantic knowledge, executive state or external environment.

### IM467-P09 — Metacognition and learning monitoring

Confidence, predicted retention, observed performance, calibration, retrieval conditions and uncertainty.

**Access contract:** task-scoped, read-only evidence view. It cannot update learning trajectory, long-term memory, the canonical World Model, semantic knowledge, executive state or external environment.

### IM467-P10 — Evidence and translation boundary

Species, age, sample, method, causal status, model assumptions, replication, limits and existing IThink owner.

**Access contract:** task-scoped, read-only evidence view. It cannot update learning trajectory, long-term memory, the canonical World Model, semantic knowledge, executive state or external environment.

## 10. Validation plan

EXP-380 defines 96 documentary/research review scenarios in eight groups of twelve. All begin as `NOT_STARTED`. Scenarios are not completed experiments and do not authorize human or animal research. Any study involving people, animals, neural recordings, lesions or stimulation requires qualified institutional oversight, ethical approval and applicable legal authorization.

Structural checks may establish identifier uniqueness, count, sequence, grouping, status labels, source links and architectural boundaries. They cannot establish biological truth, causal necessity, neural localization, model equivalence, retained learning or generalization.

No CI, GitHub Actions, implementation, SQL changes, runtime execution, empirical experiments, neural recordings, lesion/stimulation procedures, clinical assessment, independent reproduction or benchmarks are claimed.

## 11. L1 acceptance criteria

- 37 fully specified evidence-analysis algorithms AL467.01–AL467.37.
- 63 explicit invariants.
- 10 read-only projections IM467-P01–P10.
- 96 unique sequential scenarios T380-001–T380-096; eight groups of twelve; every status NOT_STARTED.
- Research 55 with source provenance and limitations.
- README and source index discoverability.
- Explicit ownership map proving no duplicate learner, memory store, prediction-error engine, World Model, abstraction engine or action system.
- Repository no-CI constraint respected.
