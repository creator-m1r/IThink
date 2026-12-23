# AL-AR04-465 — Neurobiology of Causal Cognition, Physical Understanding & Mechanistic Reasoning

**Architecture family:** AL-AR04 Unified Cognitive Architecture  
**Status:** Specification L1 — draft for review; no implementation or empirical validation claimed  
**Branch:** `al-ar04-465-neurobiology-causal-physical-reasoning`  
**Dependency:** AL-464 / PR #229 → AL-463 / PR #227 → AL-462 / PR #226  
**Owner:** AL-073 unified cognitive identity, through a bounded neuroscience knowledge capability

## 1. Purpose

Describe biological and cognitive evidence concerning causal learning, causal attribution, counterfactual reasoning, intuitive physical inference, object dynamics, action-effect prediction, tool interaction and mechanistic explanation. The aim is to understand how nervous systems form expectations about what will happen, why it will happen, and how an intervention could change the outcome.

AL-465 describes scientific evidence and competing explanatory accounts. It does not implement a digital causal reasoner, physical simulator, engineering solver or second World Model.

## 2. Architectural ownership

- AL-073: one unified cognitive identity.
- AL-423: sole canonical World Model and canonical entities/relations.
- AL-103: language grounding; AL-436: semantic integration; AL-445: extraction from texts.
- AL-427: decision selection; AL-429: scientific inquiry and experiment design.
- AL-417: authorization for real-world actions.
- AL-439/440/441: attention, working memory and executive control.
- AL-460/461/462/463: biological neural substrates, memory/learning, attention/metacognition and language/semantic cognition.
- AL-464: mathematical, logical and abstract reasoning neuroscience.
- AL-179/180/437: categorization, structural analogy and digital abstraction.

AL-465 does not own persistent world entities, causal graph storage, physical state storage, simulation runtime, action selection or tool execution. Read-only projections are task-scoped.

## 3. Core distinctions

1. Association, prediction, causal identification, intervention and mechanistic explanation are different epistemic achievements.
2. Temporal precedence is not sufficient for causation.
3. Counterfactual difference-making is conditional on a baseline, background conditions and a specified alternative.
4. Necessity, sufficiency, contribution, prevention and omission are distinct causal concepts.
5. A causal graph is a hypothesis about structure, not a neutral transcription of correlation.
6. Physical state estimation is distinct from visual recognition.
7. Position, velocity, acceleration and force are different quantities.
8. Intuitive physical inference is not identical to explicit scientific physics.
9. Mental simulation, heuristic feature use and learned action concepts are competing or complementary accounts, not settled universal modules.
10. Physical simulation is not the same as visual rendering or vivid mental imagery.
11. Neural activation, decoding, lesion and stimulation evidence have different inferential limits.
12. A successful prediction does not prove that the underlying internal model is causally correct.

## 4. Scientific landscape

### 4.1 Causal cognition
People reason about causes by combining observed regularities, prior structural expectations, interventions and counterfactual alternatives. A causal judgment asks what would have happened under a relevant change, not only what covaries with the outcome. Gerstenberg's 2024 review develops counterfactual simulation as an account of physical and social causal judgments. The framework requires a generative model, an intervention on that model and simulation of consequences; it is an explanatory proposal, not a settled complete account.

### 4.2 Causal learning and development
Infant and child causal learning research compares explanation-based learning and Bayesian approaches. These accounts overlap but differ in their assumptions and explanatory scope. Developmental findings must preserve age, experience, task, language and learning context.

### 4.3 Intuitive physical inference
People rapidly infer object contact, support, collision, stability and motion. Neuroimaging work identifies frontal and parietal regions engaged by physical inference, with overlap with action planning and multiple-demand systems. This is not evidence for a single isolated anatomical physics module.

A 2024 iScience study reports a common mental resource supporting multiple intuitive-physics scenarios, separable from some spatial cognition measures. A 2025 preregistered study reports abstract representation of contact and predicted future contact/collision information in a parietal-frontal physics network. These results strengthen the case for structured physical representations while leaving the exact computational mechanism open.

### 4.4 Competing computational accounts
Mental simulation accounts propose approximate generative models whose states can be updated under imagined interventions. Feature/heuristic accounts explain some judgments through learned cues and mappings. Embodied and action-oriented accounts emphasize interaction histories and forward models. The accounts may apply under different task conditions; AL-465 preserves competing predictions rather than declaring one universal winner.

### 4.5 Mechanisms in neuroscience
The word mechanism has multiple meanings in neuroscience. Ross and Bassett (2024) argue for clarity about causal and mechanistic claims. A neural correlation, a predictive dependency, an intervention effect and an organized mechanism are not interchangeable.

## 5. Evidence record contract

Every evidence record preserves: population/species, age, development, education, expertise and experience; task instructions, stimuli, response mode and temporal structure; causal question and target estimand; observed variables, candidate confounders, latent variables and selection process; intervention definition and assumptions; counterfactual baseline; physical state variables, units, coordinate frames and boundary conditions; neural method, anatomical definition, temporal resolution and causal status; behavioral accuracy, latency, confidence and error class; competing explanations, predictions, limitations, replication, provenance and uncertainty.

## 6. Algorithms

### AL465.01 — Define the causal explanandum and distinguish explanation, prediction, diagnosis, intervention and attribution

**Procedure:** Define the causal explanandum and distinguish explanation, prediction, diagnosis, intervention and attribution. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.02 — Represent candidate causes, effects, background conditions, temporal order and outcome boundaries without assuming causal direction from correlation

**Procedure:** Represent candidate causes, effects, background conditions, temporal order and outcome boundaries without assuming causal direction from correlation. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.03 — Separate causal association, predictive information, intervention evidence and mechanistic explanation as different evidence classes

**Procedure:** Separate causal association, predictive information, intervention evidence and mechanistic explanation as different evidence classes. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.04 — Construct candidate causal graphs with explicit nodes, directed edges, latent variables, confounders and selection effects

**Procedure:** Construct candidate causal graphs with explicit nodes, directed edges, latent variables, confounders and selection effects. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.05 — Evaluate whether observed association is compatible with common-cause, direct-cause, mediated, reciprocal or coincidental structures

**Procedure:** Evaluate whether observed association is compatible with common-cause, direct-cause, mediated, reciprocal or coincidental structures. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.06 — Represent interventions as changes to a specified variable under stated assumptions

**Procedure:** Represent interventions as changes to a specified variable under stated assumptions; distinguish intervention from observation. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.07 — Compare actual outcomes with counterfactual outcomes under a minimally specified alternative condition

**Procedure:** Compare actual outcomes with counterfactual outcomes under a minimally specified alternative condition. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.08 — Analyze necessity, sufficiency, contribution and difference-making separately

**Procedure:** Analyze necessity, sufficiency, contribution and difference-making separately; state the reference class and background conditions. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.09 — Represent multiple sufficient causes, conjunctive causes, overdetermination and causal pre-emption without forcing a single-cause answer

**Procedure:** Represent multiple sufficient causes, conjunctive causes, overdetermination and causal pre-emption without forcing a single-cause answer. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.10 — Analyze omissions and preventions by specifying expected event, absent condition and counterfactual baseline

**Procedure:** Analyze omissions and preventions by specifying expected event, absent condition and counterfactual baseline. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.11 — Separate temporal precedence from causation and identify reverse-causality alternatives

**Procedure:** Separate temporal precedence from causation and identify reverse-causality alternatives. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.12 — Represent causal mechanisms as organized entities, activities, dependencies and boundary conditions, not just labels

**Procedure:** Represent causal mechanisms as organized entities, activities, dependencies and boundary conditions, not just labels. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.13 — Compare mechanistic, interventionist, counterfactual, regularity and Bayesian causal accounts by predictions and limits

**Procedure:** Compare mechanistic, interventionist, counterfactual, regularity and Bayesian causal accounts by predictions and limits. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.14 — Represent uncertainty over competing causal structures and preserve posterior uncertainty rather than choosing prematurely

**Procedure:** Represent uncertainty over competing causal structures and preserve posterior uncertainty rather than choosing prematurely. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.15 — Analyze causal learning from observation, contingency, temporal patterns and controlled interventions

**Procedure:** Analyze causal learning from observation, contingency, temporal patterns and controlled interventions. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.16 — Compare infant/child causal learning accounts, including explanation-based and Bayesian approaches, without claiming one settled theory

**Procedure:** Compare infant/child causal learning accounts, including explanation-based and Bayesian approaches, without claiming one settled theory. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.17 — Represent physical objects by persistent identity, location, shape, mass-related cues, motion and contact relations

**Procedure:** Represent physical objects by persistent identity, location, shape, mass-related cues, motion and contact relations. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.18 — Predict object trajectories while distinguishing position, velocity, acceleration, force and observed motion

**Procedure:** Predict object trajectories while distinguishing position, velocity, acceleration, force and observed motion. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.19 — Analyze collisions through pre-contact states, contact relations, momentum transfer hypotheses and post-contact outcomes

**Procedure:** Analyze collisions through pre-contact states, contact relations, momentum transfer hypotheses and post-contact outcomes. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.20 — Analyze support and stability through contact geometry, center-of-mass assumptions, friction and boundary conditions

**Procedure:** Analyze support and stability through contact geometry, center-of-mass assumptions, friction and boundary conditions. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.21 — Analyze falling, rolling, sliding, bouncing, fluid flow and deformation as distinct physical regimes

**Procedure:** Analyze falling, rolling, sliding, bouncing, fluid flow and deformation as distinct physical regimes. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.22 — Represent force as an interaction with direction, magnitude, point of application and temporal profile

**Procedure:** Represent force as an interaction with direction, magnitude, point of application and temporal profile. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.23 — Distinguish intuitive physical expectations from explicit scientific laws, equations and calibrated measurements

**Procedure:** Distinguish intuitive physical expectations from explicit scientific laws, equations and calibrated measurements. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.24 — Analyze physical prediction errors by separating perception, state estimation, model assumptions, simulation and response selection

**Procedure:** Analyze physical prediction errors by separating perception, state estimation, model assumptions, simulation and response selection. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.25 — Compare mental simulation accounts with feature/heuristic accounts using discriminating task predictions

**Procedure:** Compare mental simulation accounts with feature/heuristic accounts using discriminating task predictions. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.26 — Separate physical simulation from visual rendering and imagery

**Procedure:** Separate physical simulation from visual rendering and imagery; preserve the possibility of accurate reasoning without vivid imagery. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.27 — Analyze action concepts and embodied experience as possible contributors to physical concepts, not universal prerequisites

**Procedure:** Analyze action concepts and embodied experience as possible contributors to physical concepts, not universal prerequisites. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.28 — Represent tool use as coupled agent-object-environment dynamics with affordances and constraints

**Procedure:** Represent tool use as coupled agent-object-environment dynamics with affordances and constraints. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.29 — Analyze intervention planning by predicting the effect of candidate actions and comparing counterfactual outcomes

**Procedure:** Analyze intervention planning by predicting the effect of candidate actions and comparing counterfactual outcomes. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.30 — Represent multi-step mechanisms as causal chains, branching pathways, feedback loops and delays

**Procedure:** Represent multi-step mechanisms as causal chains, branching pathways, feedback loops and delays. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.31 — Analyze feedback and control while distinguishing correlation, closed-loop dependence, stability and causal influence

**Procedure:** Analyze feedback and control while distinguishing correlation, closed-loop dependence, stability and causal influence. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.32 — Compare intuitive physical reasoning with language and domain-general reasoning while preserving overlapping and dissociable systems

**Procedure:** Compare intuitive physical reasoning with language and domain-general reasoning while preserving overlapping and dissociable systems. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.33 — Analyze causal explanations extracted from language without taking linguistic form as proof of the described mechanism

**Procedure:** Analyze causal explanations extracted from language without taking linguistic form as proof of the described mechanism. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.34 — Design falsifiable predictions and counterfactual tests that discriminate competing physical or causal models

**Procedure:** Design falsifiable predictions and counterfactual tests that discriminate competing physical or causal models. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.35 — Evaluate causal claims with method-specific limits: observational, behavioral, neuroimaging, lesion, stimulation and intervention evidence

**Procedure:** Evaluate causal claims with method-specific limits: observational, behavioral, neuroimaging, lesion, stimulation and intervention evidence. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

### AL465.36 — Record population, development, experience, culture, task, uncertainty, source provenance and alternative explanations for every mechanism claim

**Procedure:** Record population, development, experience, culture, task, uncertainty, source provenance and alternative explanations for every mechanism claim. Identify the target task and population; state the causal or physical explanandum; list candidate mechanisms and alternatives; specify the evidence that would discriminate them; preserve uncertainty, boundary conditions and source provenance. **Output:** task-bounded evidence record, not a runtime action. **Check:** verify that the conclusion does not exceed the causal strength or resolution of the method.

## 7. Competing accounts and adjudication

Maintain distinct, testable accounts: interventionist causal models; counterfactual simulation; Bayesian causal inference; explanation-based causal learning; mechanism-based explanation; intuitive physics mental simulation; feature/heuristic prediction; embodied/action-oriented forward models; physics-versus-graphics distinctions; distributed frontoparietal and multiple-demand contributions.

For every account record its explanandum, assumptions, predicted dissociations, task conditions, supporting methods, counterevidence, generalization limits and confidence. Do not combine incompatible mechanisms into a vague consensus. A model that predicts observed outcomes may still fail counterfactual or intervention tests.

## 8. Sixty-three invariants

1. Causal association is not causal identification.
2. Prediction accuracy alone does not establish a causal model.
3. Temporal precedence alone does not establish causation.
4. Reverse causality remains a candidate unless excluded.
5. Confounding variables are explicitly represented or acknowledged as unknown.
6. Selection effects and collider bias are considered where relevant.
7. Observation and intervention are distinct evidence conditions.
8. Intervention claims state the variable changed and assumptions required.
9. Counterfactuals require an explicit alternative condition and baseline.
10. Necessity and sufficiency are not interchangeable.
11. Difference-making depends on reference class and background conditions.
12. Multiple causes may jointly contribute to one outcome.
13. Overdetermination and pre-emption are not forced into single-cause narratives.
14. Omissions and preventions require an explicit expected event and baseline.
15. Mechanism descriptions include organization and activities, not labels alone.
16. Mechanistic explanation is distinct from statistical dependence.
17. Bayesian causal inference is a model family, not a universal settled brain implementation.
18. Competing causal graphs remain available when evidence underdetermines structure.
19. Uncertainty over structure is preserved, not hidden by a single graph.
20. Physical object identity is distinguished from temporary visual features.
21. Contact relations are distinguished from mere spatial proximity.
22. Position, velocity and acceleration are distinct state variables.
23. Force is represented with direction and interaction context.
24. Observed motion is not a direct measurement of force.
25. Collision predictions state assumptions about mass, elasticity, friction and contact.
26. Support and stability depend on geometry and boundary conditions.
27. Falling, rolling, sliding, bouncing and fluid flow are different physical regimes.
28. Intuitive physics is not identical to explicit Newtonian knowledge.
29. Successful intuitive predictions do not prove an explicit internal physics engine.
30. Physical reasoning errors are classified by processing stage and model assumption.
31. Mental simulation and feature/heuristic accounts remain competing testable approaches.
32. Physical simulation is not identical to visual rendering or vivid imagery.
33. Action and embodiment can contribute without being assumed necessary for every inference.
34. Tool use is modeled as agent-object-environment interaction.
35. Forward prediction and action planning are related but distinct operations.
36. Feedback loops and delayed effects are represented explicitly.
37. Correlation in time series is not automatically causal feedback.
38. Language descriptions do not establish physical truth.
39. Language-network overlap does not imply physical reasoning is linguistic.
40. Domain-general control contributions do not erase domain-specific representations.
41. Neural activation is not a unique function label.
42. Neural decoding does not by itself establish a complete generative mechanism.
43. Lesion evidence preserves network disconnection, compensation and diaschisis alternatives.
44. Stimulation evidence preserves site, timing, dose and off-target uncertainty.
45. Behavioral evidence does not localize a neural implementation.
46. Animal and infant findings are not automatically equivalent to adult human causal concepts.
47. Developmental learning accounts retain age, experience and task boundaries.
48. Physical concepts are not assumed universal across all cultures and environments.
49. Counterfactual simulation is a testable account, not a complete explanation of every causal judgment.
50. Intuitive physics accounts preserve systematic errors and limits.
51. Visual perception and physical inference can interact without being identical.
52. Predicted future states are distinguished from observed current states.
53. Physical contact can be represented abstractly without pictorial imagery.
54. Engineering models require units, coordinate frames and explicit boundary conditions.
55. Simulation outputs are conditional on model assumptions and parameter uncertainty.
56. Empirical validation is distinct from structural/documentary validation.
57. AL-423 remains the sole canonical World Model.
58. AL-073 remains one unified digital mind.
59. AL-103 and AL-436 retain language grounding and semantic integration ownership.
60. AL-445 retains text/algorithm extraction ownership.
61. AL-460/461/462/463 retain biological substrate, memory, attention and language research ownership.
62. AL-464 retains mathematical, logical and abstract reasoning neuroscience ownership.
63. AL-465 creates no second causal reasoner, physics engine, simulator or World Model.

## 9. Ten read-only projections

### IM465-P01 — Causal structure and evidence

Candidate causes/effects, graphs, confounders, temporal order, intervention status and uncertainty.

**Access:** read-only, task-scoped projection; no canonical store is created.

### IM465-P02 — Counterfactual and causal attribution

Actual/alternative outcomes, necessity, sufficiency, contribution, omissions and reference class.

**Access:** read-only, task-scoped projection; no canonical store is created.

### IM465-P03 — Mechanisms and explanation

Entities, activities, organization, dependencies, boundaries, mechanism type and alternatives.

**Access:** read-only, task-scoped projection; no canonical store is created.

### IM465-P04 — Causal learning and development

Observation, contingency, intervention, learning history, age, experience and competing accounts.

**Access:** read-only, task-scoped projection; no canonical store is created.

### IM465-P05 — Physical object and state representation

Object identity, location, shape, contact, position, velocity, acceleration and state uncertainty.

**Access:** read-only, task-scoped projection; no canonical store is created.

### IM465-P06 — Dynamics and interaction prediction

Collisions, support, stability, forces, trajectories, friction and physical regime assumptions.

**Access:** read-only, task-scoped projection; no canonical store is created.

### IM465-P07 — Embodied action and tool interaction

Agent, object, affordance, action, environment, feedback and predicted consequences.

**Access:** read-only, task-scoped projection; no canonical store is created.

### IM465-P08 — Mental simulation and visual imagery

Simulation hypotheses, predicted states, visual rendering, imagery vividness and dissociation.

**Access:** read-only, task-scoped projection; no canonical store is created.

### IM465-P09 — Neural and behavioral evidence

Task, population, neural method, causal status, regions/network, limitations and replication.

**Access:** read-only, task-scoped projection; no canonical store is created.

### IM465-P10 — Engineering transfer and model audit

Units, coordinate frames, parameters, boundary conditions, uncertainty and falsifiable tests.

**Access:** read-only, task-scoped projection; no canonical store is created.

## 10. Validation boundary

EXP-378 defines 96 documentary scenarios in eight groups of twelve. Every scenario begins as `NOT_STARTED`. Scenario descriptions are research/test intentions, not completed tests. Human/animal studies, neural recording, lesioning, stimulation and clinical assessment require qualified oversight, ethics approval and lawful authorization. AL-417 remains the real-world action gate.

Structural checks can verify identifiers, counts, uniqueness, ordering, group membership, status labels, source links and owner boundaries only. They cannot establish biological truth, causal identification, runtime correctness, engineering safety or cognitive equivalence.

No CI, GitHub Actions workflow, implementation, SQL schema, runtime behavior, empirical experiment, independent reproduction or benchmark is claimed.

## 11. L1 completion criteria

36 sequential algorithms AL465.01–AL465.36; 63 invariants; 10 read-only projections IM465-P01–P10; 96 unique sequential scenarios T378-001–T378-096, eight groups of twelve, all NOT_STARTED; Research 53; README/source index discoverability; explicit owner boundaries; no duplicate subsystem; documentary-only validation boundary and no-CI compliance.
