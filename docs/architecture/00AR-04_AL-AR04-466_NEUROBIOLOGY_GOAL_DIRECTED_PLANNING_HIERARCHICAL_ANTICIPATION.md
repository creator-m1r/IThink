# AL-AR04-466 — Neurobiology of Goal-Directed Behavior, Prospective Planning & Hierarchical Anticipation

**Maturity:** L1 — scientific/architectural research specification  
**Status:** Draft for review; no implementation, empirical validation or runtime behavior claimed  
**Branch:** `al-ar04-466-neurobiology-goal-directed-planning`  
**Predecessor:** AL-AR04-465  
**Scope type:** biological neuroscience evidence and competing computational accounts only

## 1. Purpose and strict boundary

AL-466 studies how biological nervous systems represent goals and intentions, anticipate events over multiple timescales, maintain delayed intentions, organize behavior hierarchically, evaluate possible futures and allocate planning effort.

The scope is deliberately narrower than "build a planner." IThink already has owners for executive control, causal planning, internal models, memory, decisions and action execution. AL-466 does not create, replace or duplicate any of them. It describes scientific findings and the limits of inference so existing owners can use a traceable biological evidence map.

**Non-goals:** no second planner; no new goal manager; no goal hierarchy database; no action scheduler; no replay runtime; no simulator; no policy optimizer; no new memory store; no action execution; no self-modifying agent.

## 2. Existing ownership map — mandatory

| Existing owner | Retained responsibility | AL-466 boundary |
|---|---|---|
| AL-073 | Unified identity, working state, cognitive runtime | No new runtime or state owner |
| AL-423 | Sole canonical World Model | No second world or cognitive map store |
| AL-441 | Executive cognitive control, goal maintenance, task switching, monitoring | Neuroscience evidence only |
| AL-295 | Causal planning, intervention selection, system-dynamics control | No competing plan generation or intervention algorithm |
| AL-028 | Execution, dispatch, retry, cancel and orchestration | No execution or scheduler |
| AL-023 / AL-074 | Memory retrieval and long-term memory | No memory subsystem or persistence owner |
| AL-247 | Internal models, prediction error, counterfactual reasoning | No second simulator or counterfactual engine |
| AL-214 | Learning trajectory | No learner-trajectory owner |
| AL-427 | Decision selection | No alternative decision authority |
| AL-417 | Real-world action authorization | No action permission |
| AL-460–465 | Existing neuroscience research scopes | AL-466 adds planning/goal-directed behavior evidence, without rewriting predecessors |

AL-295, AL-441, AL-073 and the memory/action owners must be consulted before any later proposal converts this evidence into operational procedures. AL-466 cannot claim those procedures.

## 3. Scientific questions

1. How are goals represented and maintained across seconds, minutes, days and longer horizons?
2. How do prefrontal systems interact with hippocampal memory and replay during prospective behavior?
3. How does prospective memory retain an intention and retrieve it when a cue or time condition occurs?
4. How are temporal sequences represented at multiple scales and in context?
5. How do neural systems represent latent subgoals, action chunks and sequential structure?
6. When does planning use explicit imagined rollouts, replay, relational cognitive maps, parallel inference or learned policies?
7. How is planning time allocated relative to expected benefit, uncertainty and opportunity cost?
8. How do habitual and goal-directed control interact?
9. How do age, expertise, task familiarity and species alter the evidence?
10. Which claims are correlational, predictive, causal or mechanistic?

## 4. Key scientific distinctions

- Goal vs intention vs instruction vs task rule.
- Goal maintenance vs goal selection vs plan generation vs plan selection vs execution.
- Intention content vs prospective retrieval cue.
- Prospective memory vs active working-memory maintenance.
- Temporal anticipation vs explicit symbolic plan representation.
- Hierarchical sequence structure vs an explicitly represented tree of subgoals.
- Subgoal detection vs subgoal valuation.
- Replay for immediate choice vs offline learning.
- Mental rollout vs hippocampal replay vs sequential search vs parallel inference.
- Model-based evaluation vs model-free cached contribution.
- Goal-directed vs habitual control.
- Planning time vs planning quality vs execution success.
- Neural representation vs causal use of that representation.

## 5. Research synthesis and evidence status

### 5.1 Prefrontal cortex and interacting timescales
Miller & Constantinidis (2024) review evidence that lateral prefrontal activity supporting immediate goal-directed behavior and working memory is shaped by long-term knowledge and learning. The textbook separation between short- and long-timescale memory-guided behavior is too simple. This is a network and timescale account, not evidence that one region owns every goal function.

### 5.2 Hippocampal replay and planning
Jensen, Hennequin & Mattar (2024) present a recurrent-network account in which prefrontal dynamics control when planning is useful and imagined policy rollouts resemble aspects of rodent hippocampal replay. The model provides a candidate mechanism; resemblance does not prove that biological replay and artificial rollouts are identical.

### 5.3 Hierarchical anticipation across time
Tarder-Stoll, Baldassano & Aly (2024) report hippocampal and higher-order visual representations of past and future sequence structure at multiple temporal distances, with context-specific and hierarchical organization. The result supports multiscale anticipation, not necessarily explicit verbal or symbolic plans.

### 5.4 Subgoals and hierarchical behavior
A 2026 Neuron study reports human representations and valuation of latent sequential subgoals during model-based hierarchical behavior, including differentiated contributions of insula/vmPFC and cingulate/frontal regions. These are task-specific results; inferred subgoal variables are not directly observed mental objects in every context.

### 5.5 Planning as more than search
Mattar & Daw (2026) argue that planning encompasses simulation-supported learning that may occur before a choice is required. They discuss replay, temporally abstract representations and meta-learning as complementary mechanisms; forward search is one special case, not a universal definition.

### 5.6 Prospective memory and intention
Prospective memory combines remembering the intended action with detecting the appropriate future cue and realizing the intention at the right time. A 2025 lesion study examines vmPFC damage in intention representation and cue monitoring; its small lesion sample requires cautious interpretation. If-then planning research (Gollwitzer & Sheeran, 2025) concerns behavioral strategy and does not by itself establish a specific neural implementation.

### 5.7 Spatial and abstract planning
A 2025 meta-analysis compares active goal-directed navigation with visuospatial planning, reporting shared frontal components alongside task-specific hippocampal/parahippocampal and posterior parietal/dorsolateral prefrontal contributions. Shared activation does not mean the tasks are identical.

## 6. Algorithms AL466.01–AL466.36

### AL466.01 — Goal representation across timescales

**Purpose:** Distinguish a desired outcome, active goal representation, current task rule, intention and externally imposed instruction; record temporal horizon, context, owner and evidence of maintenance.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.02 — Goal maintenance and updating

**Purpose:** Describe prefrontal goal maintenance as context-sensitive and vulnerable to interference; separate maintenance, refresh, replacement and suspension.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.03 — Prefrontal–hippocampal interaction

**Purpose:** Compare accounts in which prefrontal control selects or shapes hippocampal retrieval/replay and hippocampal sequence structure informs prospective evaluation.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.04 — Prospective representation

**Purpose:** Distinguish remembering that an action must occur from remembering when or under which cue it should occur; represent intention content and retrieval conditions separately.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.05 — Multiscale temporal anticipation

**Purpose:** Describe how past and future event sequences may be represented over multiple temporal distances, preserving context and temporal granularity.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.06 — Hierarchical action sequences

**Purpose:** Analyze how extended behavior is segmented into ordered episodes, action chunks and temporally extended subgoals.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.07 — Subgoal representation and valuation

**Purpose:** Separate subgoal state identification, completion detection and value contribution; distinguish observed results from model-derived latent subgoals.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.08 — Planning as internal simulation

**Purpose:** Compare imagined action rollouts with other forms of prospective representation; record whether simulation is sequential, parallel, replay-based or inferred.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.09 — Planning computation allocation

**Purpose:** Analyze when additional planning time is beneficial by comparing expected improvement in choice quality against cognitive and temporal cost.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.10 — Replay and offline learning

**Purpose:** Distinguish prospective replay used to evaluate a current choice from offline replay that may train representations or policies without immediate choice.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.11 — Cognitive maps and relational structure

**Purpose:** Describe relational representations of states, actions and transitions; distinguish map-like knowledge from a literal spatial map.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.12 — Temporal abstraction

**Purpose:** Analyze temporally extended representations and options-like behavior without assuming every plan is decomposed into explicit primitive steps.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.13 — Goal conflict and prioritization

**Purpose:** Characterize neural and behavioral evidence for competing goals, urgency, value, context and control; leave actual priority selection to the executive owner.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.14 — Plan monitoring and progress

**Purpose:** Distinguish expected milestone, observed progress, subgoal completion, delay and failure; describe monitoring signals rather than owning runtime state.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.15 — Plan interruption and resumption

**Purpose:** Analyze how interrupted intentions may be retained, cued, resumed, superseded or lost; distinguish prospective memory from active working memory.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.16 — Plan revision after prediction error

**Purpose:** Describe how mismatches between expected and observed outcomes can update future representations; distinguish error detection from authorized replanning.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.17 — Outcome valuation and future consequences

**Purpose:** Compare immediate and delayed outcome representations, reward prediction, anticipated value and context-dependent valuation.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.18 — Effort, uncertainty and opportunity cost

**Purpose:** Represent uncertainty, cognitive effort, time cost and foregone alternatives as factors studied in planning; avoid reducing planning to reward maximization.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.19 — Habitual and goal-directed control

**Purpose:** Compare outcome-sensitive goal-directed behavior with habitual stimulus-response control, including hybrid and context-dependent cases.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.20 — Model-based and model-free contributions

**Purpose:** Distinguish knowledge-based transition evaluation from cached value/policy contributions; do not infer a pure system from one behavioral result.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.21 — Working memory and long-term knowledge

**Purpose:** Analyze interactions between active goal maintenance and long-term learned structure; avoid treating memory timescales as isolated systems.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.22 — Attention and prospective cue detection

**Purpose:** Describe how cues relevant to delayed intentions compete with ongoing-task demands; separate cue detection from action dispatch.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.23 — Development and expertise

**Purpose:** Track how planning, sequence abstraction and future anticipation vary with age, learning history, domain expertise and task familiarity.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.24 — Social and shared goal contexts

**Purpose:** Describe representation of other agents' goals and joint plans while separating inference about another agent from the system's own goal state.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.25 — Spatial navigation and abstract planning

**Purpose:** Compare shared and distinct neural contributions to route planning and non-spatial multistep tasks; preserve task-specific hippocampal and parietal roles.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.26 — Prefrontal sequence representations

**Purpose:** Review evidence for temporally structured neuronal populations and candidate mechanisms such as activity slots and attractor dynamics.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.27 — Parallel inference and sequential search

**Purpose:** Compare candidate accounts in which future trajectories are inferred through network dynamics with accounts using explicit sequential search.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.28 — Meta-control of planning

**Purpose:** Review hypotheses about control over whether, when and how long planning occurs; distinguish metacognitive control from task-level choice.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.29 — Prospective memory failure modes

**Purpose:** Classify missed cue, forgotten intention, premature execution, context mismatch, interference and intention replacement as distinct outcomes.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.30 — Planning under changing environments

**Purpose:** Describe how learned relational structure and goal representations adapt when transition rules, constraints or available actions change.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.31 — Learning from plan outcomes

**Purpose:** Separate outcome feedback, prediction error, credit assignment, policy updating and memory consolidation; retain their distinct owners.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.32 — Neural method and causal interpretation

**Purpose:** Evaluate evidence from behavior, fMRI, electrophysiology, lesion and stimulation by what each method can and cannot establish.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.33 — Cross-species comparison

**Purpose:** Compare rodent, nonhuman primate and human planning findings while preserving differences in tasks, behavior, neural access and inference.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.34 — Planning without explicit verbalization

**Purpose:** Review evidence that planning and sequence anticipation can occur without verbal report; avoid equating linguistic explanation with the planning process.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.35 — Planning without vivid imagery

**Purpose:** Distinguish structured prospective representation from subjective vividness of visual imagery; preserve individual and task variability.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.36 — Integrative neural accounts

**Purpose:** Map interactions among prefrontal, hippocampal, parietal, striatal, insular and cingulate systems as task-dependent networks, not isolated modules.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

### AL466.37 — Scientific uncertainty and falsifiable predictions

**Purpose:** Record unresolved mechanisms, competing predictions, boundary conditions and evidence required to discriminate accounts.

**Input:** a defined planning-related behavioral or neural study, task description, computational account or research claim; complete source provenance; population/species, age, task, method, temporal horizon and relevant outcome variables where available.

**Procedure:** (1) State the precise explanandum and distinguish goal, intention, instruction, plan representation, plan selection and execution. (2) Identify whether the task concerns immediate action, delayed intention, multistep anticipation, offline learning, navigation, abstract sequencing or social goals. (3) Extract the proposed neural populations, regions, networks, temporal patterns and interactions without assigning a unique function from activation alone. (4) Record the computational account and its assumptions, including whether it proposes active maintenance, retrieval, replay, rollout, hierarchical representation, parallel inference, sequential search or value computation. (5) Identify behavioral measures and neural measures separately. (6) Record causal status: observational, decoding, lesion, stimulation, intervention or model-based inference. (7) List alternative mechanisms and discriminating predictions. (8) Preserve task, developmental, species, expertise and context boundaries. (9) Link the finding to the relevant existing IThink owner without transferring ownership. (10) Mark unknowns explicitly and do not infer implementation in IThink from biological evidence.

**Intermediate record:** explanandum; task family; goal/intention status; timescale; neural evidence; computational account; method and causal strength; alternatives; predictions; population boundaries; source provenance; confidence; unresolved questions.

**Output:** evidence-bounded research record and owner mapping. No runtime plan, goal update or external action.

**Verification:** a second reviewer can reconstruct the claim from the cited source; neural and behavioral evidence are not conflated; all assumptions and counterevidence remain visible; no owner duplication is introduced.

## 7. Competing accounts — preserve rather than collapse

Maintain separate evidence records for: prefrontal control of hippocampal replay; recurrent-network policy rollouts; hippocampal cognitive maps; prefrontal sequence slots; temporally abstract state representations; sequential search; parallel attractor-based inference; prospective memory cue-monitoring; hierarchical latent-subgoal representations; model-based planning; model-free cached contributions; habitual control; and mixed/hybrid accounts.

For each account record: target task; assumptions; neural substrate proposed; temporal resolution; representational format; learning requirements; behavioral predictions; causal evidence; counterevidence; failure modes; generalization limits. Do not write a single universal "brain planning algorithm" from these heterogeneous findings.

## 8. Sixty-three invariants

1. AL-466 is a neuroscience evidence specification, not a second planning subsystem.
2. AL-073 remains the sole unified cognitive runtime and identity.
3. AL-423 remains the sole canonical World Model.
4. AL-441 retains executive cognitive control and task/goal maintenance ownership.
5. AL-295 retains causal planning, intervention selection and system-dynamics control ownership.
6. AL-028 retains execution, dispatch, retry, cancellation and action orchestration ownership.
7. AL-023 and AL-074 retain retrieval and long-term memory ownership.
8. AL-247 retains internal models, prediction error and counterfactual reasoning ownership.
9. AL-214 retains learning trajectory ownership.
10. AL-427 retains decision selection ownership.
11. AL-417 retains real-world action authorization.
12. AL-460–465 retain their existing biological research scopes.
13. Neural planning findings do not establish that IThink already implements planning.
14. A goal representation is not identical to an intention or an instruction.
15. Goal maintenance is distinct from goal selection.
16. Goal selection is distinct from goal execution.
17. Intention content is distinct from the cue that retrieves it.
18. Prospective memory is distinct from active working-memory maintenance.
19. Delayed intentions can coexist with ongoing tasks and incur monitoring costs.
20. Multiscale anticipation is not necessarily a serial list of explicit future states.
21. Temporal hierarchy is not automatically equivalent to symbolic subgoal decomposition.
22. Subgoal representation and subgoal valuation are distinct computations.
23. Observed subgoal completion is distinct from inferred latent subgoal structure.
24. Replay may be retrospective, prospective, evaluative or learning-related; its function must be established per task.
25. Hippocampal replay is not automatically a literal internal movie or a complete plan.
26. Prefrontal–hippocampal interaction is a network-level account, not a single-direction universal pathway.
27. Planning may improve learning without directly selecting the immediately next action.
28. Sequential search is one possible planning computation, not a universal definition.
29. Parallel inference and attractor accounts remain mechanistic proposals with stated task boundaries.
30. Planning time can vary adaptively; more deliberation is not always better.
31. Planning effort has opportunity costs and bounded-resource constraints.
32. Cognitive maps can encode relational structure beyond physical space.
33. Spatial navigation and abstract planning share some neural resources and also differ.
34. Model-based and model-free contributions can coexist.
35. Goal-directed and habitual control are distinguishable but may interact.
36. Reward/value signals do not exhaust goals, constraints, norms or obligations.
37. Immediate and delayed outcomes must remain temporally distinguished.
38. Prediction error, performance monitoring and plan revision are distinct stages.
39. Detection of a plan failure does not authorize an external action.
40. An interrupted intention is not necessarily erased from memory.
41. Resumption requires context and cue compatibility to be assessed.
42. Attention to prospective cues can interfere with ongoing task performance.
43. Developmental findings preserve age, experience and task boundaries.
44. Expertise can change planning strategy and representations; it does not imply a universal expert mechanism.
45. Social goal inference is distinct from ownership of another agent's goals.
46. Nonverbal planning is not evidence of absence of language involvement in other tasks.
47. Vivid imagery is not a necessary assumption for every prospective representation.
48. Neural activation is not a unique function label.
49. fMRI correlation does not establish causal necessity.
50. Electrophysiological sequence coding does not alone establish conscious intention.
51. Lesion findings preserve disconnection, compensation and network effects.
52. Stimulation findings preserve site, timing, dose and off-target uncertainty.
53. Cross-species analogy does not establish identical cognitive algorithms.
54. Computational model fit does not prove biological implementation.
55. Evidence for a neural representation does not prove it is causally used in choice.
56. Goal hierarchy can be latent, learned or context-dependent; do not force explicit trees.
57. Subgoal boundaries can depend on task structure and observer model.
58. Plan quality and plan execution success are different outcomes.
59. Learning from outcomes is distinct from storing an episodic record.
60. Every scientific claim retains provenance, population, method, limitations and confidence.
61. Every hypothesis preserves counterevidence and alternative accounts.
62. Documentary validation does not establish biological truth or runtime behavior.
63. All proposed scenarios begin NOT_STARTED until evidence is actually collected and reviewed.

## 9. Ten read-only projections

### IM466-P01 — Goal and intention evidence

Goal, intention, instruction, horizon, active context, maintenance evidence and cue conditions.

**Access contract:** task-scoped, read-only evidence view. It cannot update the unified goal state, memory, canonical World Model, decision state, scheduler or external environment.

### IM466-P02 — Prefrontal control and working memory

Task-set maintenance, interference, gating, updating, control demands and timescale.

**Access contract:** task-scoped, read-only evidence view. It cannot update the unified goal state, memory, canonical World Model, decision state, scheduler or external environment.

### IM466-P03 — Hippocampal sequence and replay

Sequence context, replay direction, temporal scale, prospective/retrospective status and competing function.

**Access contract:** task-scoped, read-only evidence view. It cannot update the unified goal state, memory, canonical World Model, decision state, scheduler or external environment.

### IM466-P04 — Prospective memory

Intention content, cue type, cue detection, ongoing-task cost, retrieval and execution boundary.

**Access contract:** task-scoped, read-only evidence view. It cannot update the unified goal state, memory, canonical World Model, decision state, scheduler or external environment.

### IM466-P05 — Temporal hierarchy and anticipation

Past/future sequence, distance, granularity, context, hierarchical representation and uncertainty.

**Access contract:** task-scoped, read-only evidence view. It cannot update the unified goal state, memory, canonical World Model, decision state, scheduler or external environment.

### IM466-P06 — Subgoal and action chunk representation

Latent subgoals, event boundaries, completion evidence, sequence structure and valuation.

**Access contract:** task-scoped, read-only evidence view. It cannot update the unified goal state, memory, canonical World Model, decision state, scheduler or external environment.

### IM466-P07 — Planning computation accounts

Rollout/search, replay, attractor inference, cognitive maps, model-based/model-free and predictions.

**Access contract:** task-scoped, read-only evidence view. It cannot update the unified goal state, memory, canonical World Model, decision state, scheduler or external environment.

### IM466-P08 — Goal valuation and control interaction

Immediate/delayed value, effort, uncertainty, habit, goal-directed behavior and conflict.

**Access contract:** task-scoped, read-only evidence view. It cannot update the unified goal state, memory, canonical World Model, decision state, scheduler or external environment.

### IM466-P09 — Developmental and comparative evidence

Species, age, expertise, learning history, task, method and generalization limits.

**Access contract:** task-scoped, read-only evidence view. It cannot update the unified goal state, memory, canonical World Model, decision state, scheduler or external environment.

### IM466-P10 — Neural evidence and open questions

Network, recording/intervention method, causal status, alternatives, replication and confidence.

**Access contract:** task-scoped, read-only evidence view. It cannot update the unified goal state, memory, canonical World Model, decision state, scheduler or external environment.

## 10. Validation plan

EXP-379 defines 96 documentary/research review scenarios in eight groups of twelve. All begin as `NOT_STARTED`. Scenarios are not completed experiments and do not authorize human or animal research. Any study involving people, animals, neural recordings, lesions or stimulation requires qualified institutional oversight, ethical approval and applicable legal authorization.

Structural checks may establish identifier uniqueness, count, sequence, grouping, status labels, source links and architectural boundaries. They cannot establish biological truth, causal necessity, neural localization, model equivalence or runtime correctness.

No CI, GitHub Actions, implementation, SQL changes, runtime execution, empirical experiments, neural recordings, lesion/stimulation procedures, clinical assessment, independent reproduction or benchmark is claimed.

## 11. L1 acceptance criteria

- 37 fully specified evidence-analysis algorithms AL466.01–AL466.37.
- 63 explicit invariants.
- 10 read-only projections IM466-P01–P10.
- 96 unique sequential scenarios T379-001–T379-096; eight groups of twelve; every status NOT_STARTED.
- Research 54 with source provenance and limitations.
- README and source index discoverability.
- Explicit ownership map proving no duplicate planner, memory, runtime, world model, decision or execution subsystem.
- No-CI constraint respected.
