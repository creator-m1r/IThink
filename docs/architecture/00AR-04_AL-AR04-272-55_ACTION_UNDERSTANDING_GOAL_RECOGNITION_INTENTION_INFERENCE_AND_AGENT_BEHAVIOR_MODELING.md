# AL-AR04-272-55 — Action Understanding, Goal Recognition, Intention Inference and Agent Behavior Modeling

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification  
**Implementation:** NOT_IMPLEMENTED  
**Fixtures:** NOT_STARTED  
**Tests:** NOT RUN  
**CI:** NOT INVOKED

## 1. Purpose

Define a governed capability for constructing, comparing, revising and explaining hypotheses about an observed agent's actions, goals, plans, beliefs, preferences, commitments and intentions.

The capability reasons from source-grounded behavior and environmental context. It does not directly observe private mental states. Every inferred state remains a model-bound hypothesis with explicit evidence, assumptions, alternatives, uncertainty, temporal scope and applicability.

The system must distinguish:
- what an agent physically or digitally did;
- what action was recognized from observations;
- what action the agent may have selected;
- what immediate outcome the action may have targeted;
- what longer-horizon goal may explain the action sequence;
- what plan or policy may connect actions to the goal;
- what the agent may believe about the world;
- what information may or may not have been available to the agent;
- what preference or constraint may have influenced choice;
- what commitment or intention may persist across time;
- what the observer knows versus what the observed agent may know.

The capability supports humans, animals, robots, software processes, machines and collectives without assuming that all agents possess the same cognitive architecture or human-like mental states.

## 2. Research basis and limits

### 2.1 Goal recognition and plan recognition
Amado et al. (2024), *A Survey on Model-Free Goal Recognition*, defines goal recognition as inferring an agent's pursued goal from observations and reviews approaches that reduce dependence on expert-authored domain models. It also distinguishes goal recognition from broader plan recognition.
- IJCAI 2024: https://ijcai.org/proceedings/2024/877
- DOI: https://doi.org/10.24963/ijcai.2024/877

Design implication: support both explicit-model and model-light candidate generation, but record what domain knowledge each method requires. Model-free does not mean assumption-free or evidence-free.

### 2.2 Activity, plan and goal recognition
The review *Activity, Plan, and Goal Recognition: A Review* distinguishes activity recognition (what action is occurring), goal recognition (what final objective may be pursued) and plan recognition (the action structure connecting observed and anticipated actions).
- https://pmc.ncbi.nlm.nih.gov/articles/PMC8141730/
- https://doi.org/10.3389/frobt.2021.643010

Design implication: action labels, plan hypotheses and goal hypotheses are separate typed objects. A classifier output for an action cannot be silently promoted to a goal claim.

### 2.3 Bayesian inverse planning
Baker, Saxe and Tenenbaum (2009), *Action understanding as inverse planning*, models action understanding by inverting a planning model: infer possible goals and beliefs from observed actions, environmental context and a prior over candidate mental states.
- https://doi.org/10.1016/j.cognition.2009.07.005

Design implication: inverse planning is one candidate method, not the sole architecture. Its assumptions about rationality, available actions, costs, beliefs and goal priors must be explicit and stress-tested.

### 2.4 Human–robot collaboration
The Annual Review article *Inferring Human Intent and Predicting Human Action in Human–Robot Collaboration* surveys Bayesian posterior estimation, Markov decision processes and supervised prediction. It reports that current systems commonly operate in restricted domains and short horizons, and that human intention complexity and adaptation remain difficult.
- https://www.annualreviews.org/content/journals/10.1146/annurev-control-071223-105834

Design implication: no claim of general human-intention reading. Long-horizon, changing-goal and adaptive-agent cases require separate evaluation.

### 2.5 Inverse reinforcement learning and theory-of-mind models
Ruiz-Serra and Harré (2023), *Inverse Reinforcement Learning as the Algorithmic Basis for Theory of Mind: Current Methods and Open Problems*, reviews how reward/preference models can be inferred from behavior and discusses open methodological problems.
- https://doi.org/10.3390/algorithms16020068

Design implication: inferred reward or preference parameters are model-dependent latent constructs. They are not direct observations of an agent's true values or stable personality.

### 2.6 Animal cognition
Munro and Call (2024), *Animal Cognition*, describes animal cognition as acquisition, processing and use of information for adaptive responses, and emphasizes systematic behavioral evidence rather than anecdotal attribution.
- https://doi.org/10.21428/e2759450.ac4dab11

Design implication: use species- and task-specific behavioral evidence. Do not project human language, beliefs, motives or social concepts onto animal behavior without evidence.

### 2.7 Research boundary
The literature supports computational methods for limited goal and plan recognition. It does not establish that an algorithm can directly read private mental states, that a software system possesses human-like theory of mind, or that a single rational-agent model applies to all humans, animals and machines.

## 3. Scope and non-goals

### In scope
- action observation and action-instance interpretation;
- action affordance and feasibility context;
- candidate goal generation and goal recognition;
- plan hypothesis construction and recognition;
- intention/commitment hypothesis tracking;
- belief-state and information-availability modeling;
- preference, cost and constraint hypotheses;
- bounded-rationality and non-optimal action models;
- multi-goal, hierarchical and conflicting goal models;
- goal change, abandonment, suspension and completion;
- agent capability and resource constraints;
- interaction and coordination among multiple agents;
- self-model versus other-agent model separation;
- uncertainty, alternative explanations and abstention;
- discriminating prediction generation;
- explanation of why a hypothesis fits observed behavior;
- temporal update and event-linked behavior history.

### Out of scope
- direct access to private thoughts, emotions or subjective experience;
- diagnosis or personality classification of real people;
- inferring sensitive personal attributes from behavior;
- treating inferred intention as consent, authorization or instruction;
- replacing AL-272-34 planning or AL-272-38 causal reasoning;
- replacing AL-113 world model, AL-050 provenance or AL-107 uncertainty;
- replacing AL-272-54 event understanding;
- autonomous execution of inferred plans;
- autonomous intervention in human, animal, robot or machine behavior;
- universal assumptions of rationality, utility maximization or stable preferences;
- assigning moral, legal or contractual responsibility from goal hypotheses.

## 4. Canonical ownership and integration

| Concern | Canonical owner |
|---|---|
| World state and entities | AL-113 |
| Evidence and provenance | AL-050 |
| Uncertainty | AL-107 |
| Hypothesis lifecycle | AL-131 |
| Causal inference | AL-272-38 |
| Planning and goal decomposition | AL-272-34 |
| Prediction | AL-272-37 |
| Attention and working context | AL-272-36 |
| Event segmentation and situation models | AL-272-54 |
| Object identity and tracking | AL-272-53 |
| Sensorimotor observations | AL-272-52 |
| Spatial context | AL-272-51 |
| Episodic/semantic/procedural memory | AL-272-50 |
| Knowledge graph projection | AL-272-41 |
| Information acquisition | AL-272-49 |
| Resource allocation / metareasoning | AL-272-35 |
| Runtime orchestration | AL-028 |
| Safe-stop/emergency authority | AL-089 |

AL-272-55 owns the specialized inference contracts for action interpretation, goal/plan hypotheses and agent behavior models. It does not own canonical world facts, the universal goal registry, execution authority or an autonomous actor controller.

## 5. Typed conceptual model

### 5.1 Agent
An entity modeled as capable of producing actions in a declared environment. Agent class is explicit: HUMAN, ANIMAL, ROBOT, SOFTWARE, MACHINE, COLLECTIVE, SIMULATED or UNKNOWN. These are engineering categories, not claims about consciousness.

### 5.2 Action observation
A source-bound record describing observed movement, command, communication, state transition or system operation. It may be incomplete or misclassified.

### 5.3 Action hypothesis
A candidate interpretation of observed behavior as a typed action with actor, target, parameters, preconditions, effects and temporal scope.

### 5.4 Goal
A desired or targeted state condition represented as a typed predicate or constraint over a world-state projection. Goals may be terminal, maintenance, avoidance, information-seeking, social/coordination, resource or instrumental goals.

### 5.5 Plan hypothesis
A candidate partially ordered structure of actions and subgoals that may achieve a goal under declared beliefs, capabilities, resources and environmental conditions.

### 5.6 Intention hypothesis
A time-bounded hypothesis that an agent is committed or disposed to pursue a goal or plan. It is not identical to an observed action, a goal preference or an explicit statement.

### 5.7 Belief hypothesis
A model of what the agent may consider true, false, possible or unknown. Beliefs are agent-relative and distinct from the observer's world model.

### 5.8 Preference hypothesis
A model-bound representation of relative desirability or cost trade-offs. It must not be interpreted as a stable personal value unless separately supported.

### 5.9 Commitment
A declared or behaviorally supported persistence relation between an agent and a goal/plan over a bounded interval. A single action does not establish enduring commitment.

### 5.10 Behavior model
A versioned, domain-scoped model of action selection, constraints, capabilities, habits, adaptation and possible goals for a particular agent or agent class.

### 5.11 Observer model
The recognizer's own knowledge, assumptions, access to evidence and uncertainty. It must not be merged with the modeled agent's belief state.

## 6. Action interpretation pipeline

1. Receive source-grounded action observations from AL-272-52, AL-272-54 or authorized digital event sources.
2. Preserve raw evidence, source identity, timestamp, coordinate frame, confidence and missingness.
3. Identify candidate actor and target using AL-113/AL-272-53.
4. Generate candidate action labels and parameterizations.
5. Check action semantics, affordances, preconditions and environmental feasibility.
6. Separate observed movement from inferred action purpose.
7. Generate alternative action interpretations where ambiguous.
8. Link the action to event/process instances under AL-272-54.
9. Record predicted effects separately from observed effects.
10. Submit action hypotheses to governed evaluation; do not mutate canonical world facts.

Action recognition output is not goal recognition output.

## 7. Goal representation

A goal candidate contains:
- immutable candidate ID and version;
- goal predicate or typed state constraint;
- goal class and temporal horizon;
- agent identity hypothesis and scope;
- target entities/relations;
- preconditions and environmental assumptions;
- required capabilities/resources;
- candidate plan links;
- supporting and contradicting observations;
- expected discriminating future observations;
- prior source and prior model;
- uncertainty representation;
- temporal validity interval;
- status and lifecycle history;
- method/version and applicability profile.

Goal classes include:
- ACHIEVEMENT;
- MAINTENANCE;
- AVOIDANCE;
- INFORMATION_SEEKING;
- EXPLORATION;
- RESOURCE_ACQUISITION;
- RESOURCE_CONSERVATION;
- COORDINATION;
- COMMUNICATION;
- SOCIAL_INTERACTION;
- TASK_COMPLETION;
- SAFETY;
- REPAIR;
- LEARNING;
- UNKNOWN_GOAL;
- COMPOUND_GOAL.

A goal may be nested, shared, conflicting, abandoned, blocked or temporarily inactive. Do not force one exclusive goal.

## 8. Plan recognition

### 8.1 Plan structure
A plan hypothesis includes actions, subgoals, ordering constraints, causal links, resource constraints, preconditions, expected effects, failure branches and termination conditions.

### 8.2 Partial observability
Observed action sequences may omit steps. Missing observations must not be treated as proof that an action did not occur.

### 8.3 Alternative plans
Different plans may achieve the same goal. One observed action may be compatible with several plans and goals.

### 8.4 Hierarchical plans
Support abstract tasks, primitive actions and subgoal decomposition. Reuse AL-272-34 task semantics rather than defining a competing planner.

### 8.5 Plan deviation
Deviation may indicate adaptation, changed information, resource constraints, error, interruption, a different goal or an incorrect plan hypothesis. Do not automatically classify deviation as irrationality or failure.

### 8.6 Plan recognition versus plan generation
Recognition explains observed behavior; generation proposes a plan for a goal. Their outputs and authority are separate.

## 9. Intention, commitment and goal persistence

- An intention hypothesis must cite action/event evidence or an explicit attributable statement.
- An explicit statement is evidence that a statement was made, not infallible proof of private intention.
- Repeated actions can strengthen a hypothesis only when observations are sufficiently independent and alternatives are considered.
- Goal persistence is evaluated over a time interval with interruption and context changes.
- A goal may remain active while the agent performs instrumental subgoals.
- A goal may change without an obvious action boundary.
- A completed action does not prove goal completion.
- A goal can be blocked, suspended, abandoned, superseded or unknown.
- Commitment strength is not inferred from a single scalar confidence alone; evidence dimensions and assumptions remain visible.
- Inferred intention never constitutes consent, authorization, delegation or permission.

## 10. Agent-relative belief and information state

### 10.1 Separate epistemic perspectives
Maintain distinct:
- observer-known facts;
- agent-observed evidence;
- agent-belief hypotheses;
- agent-unknown variables;
- agent-misbelief hypotheses;
- information inaccessible to the agent;
- information available but not necessarily noticed.

### 10.2 Belief update
A belief hypothesis changes only when the agent could plausibly have received the relevant information, under a declared observation/access model.

### 10.3 False belief
A model may represent an agent acting on a false belief, but must distinguish this from actual world state.

### 10.4 Knowledge attribution
Do not attribute knowledge merely because the system or observer possesses the information.

### 10.5 Information asymmetry
Multiple agents may have different information sets. Shared environment does not imply shared knowledge.

### 10.6 Communication
A message sent, delivered, received, understood and accepted are separate states. A communication event does not prove belief update or agreement.

## 11. Rationality, bounded rationality and alternative action models

Candidate behavior models may include:
- goal-directed cost-sensitive planning;
- bounded planning depth;
- satisficing;
- habitual or cached policy;
- reactive stimulus-response;
- exploration and information seeking;
- imitation or social learning;
- resource-limited behavior;
- stochastic choice;
- rule-following;
- mixed policies;
- unknown/unmodeled behavior.

No one model is assumed universal.

If a Bayesian inverse-planning model is used, explicitly declare:
- candidate goals and prior;
- action set and transition model;
- agent-relative belief state;
- utility/cost representation;
- planning horizon;
- rationality/noise parameter;
- observation likelihood;
- model mismatch and unmodeled-action probability;
- parameter uncertainty and sensitivity.

A high likelihood under a model means compatibility under its assumptions, not proof that the model describes the agent's true internal state.

## 12. Multi-goal and multi-agent reasoning

- An agent may pursue several goals simultaneously.
- Goals may be compatible, nested, competing or mutually exclusive.
- Short-term actions may serve long-term goals instrumentally.
- Different agents may cooperate, compete, coordinate, deceive, misunderstand or act independently.
- Shared action outcomes do not prove shared goals.
- Coordination hypotheses require interaction evidence.
- Collective behavior must not be reduced to one assumed group mind.
- Role, authority and membership are contextual, source-grounded and time-bounded.
- Goal attribution must preserve per-agent hypotheses and collective-level alternatives.

## 13. Goal inference methods

Support method diversity:
1. rule-based goal recognition from explicit domain schemas;
2. inverse planning / Bayesian goal inference;
3. plan-library matching;
4. hierarchical task-network recognition;
5. model-free sequence-based candidate generation;
6. causal/mechanistic goal-effect analysis;
7. affordance and feasibility analysis;
8. information-seeking/exploration recognition;
9. temporal pattern and event-sequence analysis;
10. explicit language/command interpretation with source attribution;
11. multi-agent coordination analysis;
12. counterfactual action comparison;
13. anomaly and failed-plan explanation;
14. analogical candidate generation through AL-272-32/33.

Every method declares inputs, required domain knowledge, assumptions, failure modes, computational budget, calibration and applicable domains. Methods may disagree; disagreement is preserved.

## 14. Candidate evaluation and discrimination

Evaluate separately:
- observation fit;
- plan-prefix compatibility;
- goal reachability;
- action feasibility;
- consistency with agent-relative beliefs;
- temporal consistency;
- resource/capability consistency;
- explanatory coverage;
- predictive discrimination;
- robustness to missing observations;
- sensitivity to priors and model parameters;
- alternative-model performance;
- calibration and out-of-domain risk.

Do not collapse these into one opaque score. If a ranking is needed, expose dimensions, weights, trade-offs and sensitivity. Preserve ties and abstention.

Generate discriminating predictions: what future action, state transition, communication or response would differ between candidate goals? A prediction is not an observation. Route experimental/interventional proposals through AL-272-39/38 and authority controls.

## 15. Goal change and lifecycle

Candidate lifecycle:
- GENERATED;
- UNDER_EVALUATION;
- PLAUSIBLE;
- SUPPORTED_WITHIN_SCOPE;
- AMBIGUOUS;
- CONTRADICTED;
- BLOCKED_BY_MISSING_EVIDENCE;
- SUSPENDED;
- ABANDONED_CANDIDATE;
- COMPLETED_CANDIDATE;
- SUPERSEDED;
- EXPIRED;
- REJECTED;
- UNKNOWN.

Lifecycle is hypothesis management, routed to AL-131. Goal completion requires an explicit goal predicate and evidence. Goal abandonment cannot be inferred merely from inactivity unless domain-specific observation coverage and duration conditions are met.

## 16. Safety, privacy and authority

- Inferred intention is never consent.
- Inferred goal is never authorization.
- Predicted next action is never an instruction.
- Behavior model cannot dispatch action.
- No surveillance or sensitive-trait inference is authorized by this specification.
- No mental-health, criminality, political, religious, sexual or other sensitive personal attribute is inferred from behavior.
- Human-subject research requires separate ethical/legal review and approval.
- Animal research or intervention requires applicable ethical and legal approval.
- Physical robot/machine actions remain under separate runtime and human authorization.
- Safety-critical decisions cannot rely solely on inferred intention.
- Ambiguity must lead to clarification, safe waiting or abstention, not escalation of authority.

## 17. Procedures

### AL272-55-01 — Agent-scope initialization
Create a time-bounded agent model linked to canonical entity identity and source evidence.

### AL272-55-02 — Action-observation intake
Ingest action observations while preserving raw source, clock, uncertainty and missingness.

### AL272-55-03 — Action hypothesis generation
Generate typed candidate action interpretations from observations and domain schemas.

### AL272-55-04 — Action feasibility evaluation
Check candidate action against affordances, capabilities, resources, preconditions and environment.

### AL272-55-05 — Action/event correlation
Link action hypotheses to AL-272-54 event instances without confusing event and intention.

### AL272-55-06 — Goal candidate generation
Generate candidate goal predicates from observed action effects, task context, statements and domain models.

### AL272-55-07 — Goal ontology binding
Bind candidate goals to scoped goal classes and typed world-state predicates.

### AL272-55-08 — Inverse-planning inference
Infer candidate goals under explicit priors, action model, costs, beliefs and planning assumptions.

### AL272-55-09 — Model-free goal candidate inference
Generate candidates from observed action sequences while declaring training/domain dependence and uncertainty.

### AL272-55-10 — Plan hypothesis reconstruction
Construct partial-order and hierarchical plan candidates explaining observed actions.

### AL272-55-11 — Missing-action accommodation
Represent unobserved steps and distinguish missing evidence from evidence of absence.

### AL272-55-12 — Alternative-goal preservation
Maintain multiple goals compatible with the same observed behavior.

### AL272-55-13 — Goal reachability analysis
Evaluate whether each goal is reachable under agent capabilities, resources, beliefs and environmental constraints.

### AL272-55-14 — Agent-relative belief reconstruction
Construct belief hypotheses from information plausibly accessible to the agent.

### AL272-55-15 — Observer/agent knowledge separation
Prevent observer knowledge from leaking into the modeled agent's belief state.

### AL272-55-16 — False-belief hypothesis handling
Represent potentially mistaken beliefs separately from canonical world facts.

### AL272-55-17 — Preference/cost hypothesis estimation
Estimate model-specific action cost or preference parameters with uncertainty and sensitivity.

### AL272-55-18 — Bounded-rationality model comparison
Compare rational, bounded, habitual, reactive, exploratory and stochastic behavior models.

### AL272-55-19 — Multi-goal decomposition
Represent simultaneous, hierarchical, instrumental and competing goals.

### AL272-55-20 — Intention hypothesis construction
Create time-bounded intention candidates linked to goals, plans and evidence.

### AL272-55-21 — Commitment persistence evaluation
Evaluate persistence and interruption of a goal/plan without treating inactivity as abandonment.

### AL272-55-22 — Goal lifecycle update
Route supported, ambiguous, contradicted, suspended, completed and superseded candidates through AL-131.

### AL272-55-23 — Goal-change detection
Detect evidence of goal transition while preserving alternative explanations.

### AL272-55-24 — Multi-agent goal separation
Maintain per-agent goal hypotheses and distinguish cooperation, competition and coincidence.

### AL272-55-25 — Coordination hypothesis evaluation
Evaluate shared-plan and coordination hypotheses using interaction and communication evidence.

### AL272-55-26 — Discriminating prediction generation
Generate future-observation predictions that distinguish competing goal/plan hypotheses.

### AL272-55-27 — Counterfactual action comparison
Compare plausible alternative actions under declared agent beliefs and constraints without claiming actual intent.

### AL272-55-28 — Goal explanation construction
Produce source-linked explanations of why a candidate goal is compatible with observed behavior.

### AL272-55-29 — Alternative-model and sensitivity evaluation
Test candidate ranking against priors, rationality parameters, missing observations and model alternatives.

### AL272-55-30 — Out-of-domain and abstention control
Detect insufficient model coverage and return unknown/abstain rather than forced attribution.

### AL272-55-31 — Behavior-model versioning
Version agent/domain behavior models, parameters, training provenance and applicability envelopes.

### AL272-55-32 — Governance and ownership audit
Verify provenance, uncertainty, hypothesis lifecycle, privacy, authority and canonical owner routing.

## 18. Invariants

### Ontology and epistemic separation
1. Agent identity is distinct from agent model.
2. Agent model is versioned.
3. Agent class is explicit.
4. Agent class does not imply consciousness.
5. Action observation is distinct from action hypothesis.
6. Action hypothesis is distinct from action execution.
7. Action label is distinct from action purpose.
8. Goal is distinct from action.
9. Goal is distinct from plan.
10. Plan is distinct from intention.
11. Intention is distinct from commitment.
12. Preference is distinct from goal.
13. Belief is distinct from world fact.
14. Observer knowledge is distinct from agent knowledge.
15. Inference is distinct from observation.
16. Prediction is distinct from observation.
17. Explicit statement is evidence of statement occurrence.
18. Statement is not infallible proof of private state.
19. Narrative is not source evidence.
20. Model output is not canonical fact.
21. Unknown is distinct from false.
22. Missing evidence is distinct from negative evidence.
23. Ambiguous goal remains ambiguous.
24. Multiple goals may coexist.
25. Multiple plans may serve one goal.
26. One action may fit multiple goals.
27. One goal may support multiple actions.
28. Action recognition cannot silently create goal certainty.
29. Goal recognition cannot silently create intention certainty.
30. Intention inference cannot create authorization.

### Evidence and provenance
31. Every action observation has source lineage.
32. Every goal candidate has evidence links.
33. Every plan candidate has evidence links.
34. Every intention candidate has evidence links.
35. Every belief candidate has evidence links.
36. Every preference estimate has model lineage.
37. Every inference binds algorithm version.
38. Every inference binds domain schema version.
39. Every inference binds agent-model version.
40. Every inference records temporal scope.
41. Every inference records applicability.
42. Every inference records assumptions.
43. Every inference records alternatives.
44. Every inference records uncertainty.
45. Contradictory evidence remains visible.
46. Negative evidence records observation coverage.
47. Missing observations do not imply missing actions.
48. Repeated dependent observations are not independent evidence.
49. Evidence quality is not inferred from model confidence.
50. Source reliability routes through AL-050.
51. Uncertainty routes through AL-107.
52. Hypothesis lifecycle routes through AL-131.
53. World facts route through AL-113.
54. Event records route through AL-272-54.
55. Object identity routes through AL-272-53.
56. Sensor evidence routes through AL-272-52.
57. Spatial context routes through AL-272-51.
58. Memory routes through AL-272-50.
59. Causal claims route through AL-272-38.
60. No parallel canonical evidence store is created.

### Goal and plan semantics
61. Goal predicate is typed.
62. Goal has temporal horizon.
63. Goal has applicability scope.
64. Goal may be terminal.
65. Goal may be maintenance.
66. Goal may be avoidance.
67. Goal may be information seeking.
68. Goal may be instrumental.
69. Goal may be hierarchical.
70. Goal may be compound.
71. Goal may be conflicting.
72. Goal may be shared only with evidence.
73. Goal may be blocked.
74. Goal may be suspended.
75. Goal may be abandoned.
76. Goal may be superseded.
77. Goal may remain unknown.
78. Goal completion requires declared predicate.
79. Goal completion requires evidence.
80. Inactivity alone does not prove abandonment.
81. One successful subgoal does not prove final goal completion.
82. Goal reachability uses agent capability model.
83. Goal reachability uses agent-relative belief model.
84. Goal reachability uses environmental constraints.
85. Goal reachability uses resource constraints.
86. Plan has explicit action nodes.
87. Plan has explicit ordering constraints.
88. Plan may be partially ordered.
89. Plan may be hierarchical.
90. Plan may contain branches.
91. Plan may contain failure branches.
92. Plan may contain unobserved steps.
93. Plan hypothesis preserves missing steps.
94. Plan recognition is distinct from plan generation.
95. Plan deviation does not automatically imply failure.
96. Plan deviation does not automatically imply irrationality.
97. Alternative plans are retained.
98. Plan model is versioned.
99. Plan preconditions are explicit.
100. Plan expected effects are distinct from observed effects.
101. Plan completion is distinct from goal completion.
102. Goal and plan updates preserve history.
103. Goal schema is domain-scoped.
104. Goal schema owner is explicit.
105. No universal goal ontology is assumed.

### Rationality and method assumptions
106. Rationality is not universal.
107. Bounded rationality is representable.
108. Habitual behavior is representable.
109. Reactive behavior is representable.
110. Exploratory behavior is representable.
111. Stochastic behavior is representable.
112. Rule-following behavior is representable.
113. Unknown behavior model is representable.
114. Inverse planning declares prior.
115. Inverse planning declares action model.
116. Inverse planning declares transition model.
117. Inverse planning declares agent belief assumptions.
118. Inverse planning declares cost/utility semantics.
119. Inverse planning declares planning horizon.
120. Inverse planning declares rationality parameter.
121. Inverse planning declares observation likelihood.
122. Inverse planning declares model mismatch.
123. Inverse planning declares unmodeled-action probability.
124. Parameter uncertainty is preserved.
125. Prior sensitivity is evaluated.
126. Model likelihood is not proof of true intent.
127. Model-free method is not assumption-free.
128. Training-domain dependence is declared.
129. Data leakage is checked.
130. Out-of-domain behavior can trigger abstention.
131. Methods may disagree.
132. Disagreement is retained.
133. Candidate ranking exposes dimensions.
134. Opaque universal score is prohibited.
135. Tie is a valid result.
136. Abstention is a valid result.
137. Calibration is evaluated.
138. Confidence is not treated as truth.
139. Model complexity is bounded.
140. Method computational budget is declared.

### Beliefs, knowledge and communication
141. Agent belief is agent-relative.
142. Observer belief is separate.
143. Canonical world state is separate.
144. Agent may hold false belief.
145. False belief is a hypothesis.
146. Belief update requires plausible information access.
147. Information availability differs from attention.
148. Attention differs from comprehension.
149. Comprehension differs from acceptance.
150. Message sent differs from delivered.
151. Delivered differs from received.
152. Received differs from understood.
153. Understood differs from accepted.
154. Shared environment does not imply shared knowledge.
155. Agents may have asymmetric information.
156. Unobserved information is not attributed as knowledge.
157. Communication content has source attribution.
158. Belief revision preserves prior state history.
159. Belief model includes temporal validity.
160. Belief model includes access assumptions.
161. Belief model may remain unknown.
162. No hidden-state certainty is asserted.
163. A statement may be strategic or mistaken.
164. Statement truth is evaluated separately.
165. No private mental state is directly claimed.
166. Observer information must not leak into agent model.
167. Information-set assumptions are explicit.
168. Knowledge attribution is evidence-bound.
169. Communication intent is a hypothesis.
170. Silence does not prove agreement.

### Intention, preference and commitment
171. Intention is a hypothesis.
172. Intention has temporal scope.
173. Intention links to goal candidate.
174. Intention links to plan candidate where applicable.
175. Intention cites behavior or attributable statement.
176. One action does not prove enduring intention.
177. Repetition is evaluated for dependence.
178. Intention may change.
179. Intention may be suspended.
180. Intention may be abandoned.
181. Intention may be blocked.
182. Intention may remain ambiguous.
183. Commitment differs from preference.
184. Commitment differs from observed compliance.
185. Persistence is evaluated over time.
186. Interruption is considered.
187. Context change is considered.
188. Inactivity alone does not prove abandonment.
189. Preference estimate is model-specific.
190. Preference is not stable personality.
191. Reward parameter is not direct value observation.
192. Cost parameter uncertainty is retained.
193. Multiple preference models may fit behavior.
194. Confounding is considered.
195. Resource limitation may explain action.
196. Capability limitation may explain action.
197. Environmental constraint may explain action.
198. Habit may explain action.
199. Error may explain action.
200. Randomness may explain action.
201. Goal pursuit may be unsuccessful.
202. Failure does not disprove goal.
203. Successful outcome does not prove intended outcome.
204. Action may have side effects.
205. Side effect is not necessarily goal.
206. Goal completion is separately verified.
207. Inferred intention is not consent.
208. Inferred intention is not permission.
209. Inferred intention is not delegation.
210. Inferred intention is not instruction.

### Multi-agent and cross-domain behavior
211. Per-agent hypotheses remain separate.
212. Shared outcome does not prove shared goal.
213. Similar actions do not prove coordination.
214. Coordination requires interaction evidence.
215. Cooperation is a hypothesis.
216. Competition is a hypothesis.
217. Conflict is a hypothesis.
218. Misunderstanding is representable.
219. Deception is not inferred from inconsistency alone.
220. Collective behavior is not one assumed group mind.
221. Role is contextual.
222. Membership is time-bounded.
223. Authority is source-grounded.
224. Human model does not automatically apply to animal.
225. Animal model is species/task scoped.
226. Robot model uses declared controller/interface evidence.
227. Software agent model uses logs and execution semantics.
228. Machine behavior may be deterministic or stochastic.
229. Physical machine state is not mental state.
230. Agent class does not imply human-like goals.
231. Cross-domain transfer routes through AL-272-32.
232. Schema synthesis routes through AL-272-33.
233. Analogical mapping is not identity.
234. Domain mismatch triggers review.
235. Model scope is explicit.

### Prediction, verification and governance
236. Candidate goals produce discriminating predictions.
237. Prediction is not observation.
238. Predicted action is not instruction.
239. Counterfactual comparison declares assumptions.
240. Counterfactual does not establish actual intent.
241. Future observation can revise hypotheses.
242. Prediction error routes through AL-272-37.
243. Causal claims route through AL-272-38.
244. Experiment proposals route through AL-272-39.
245. Information gain routes through AL-272-49.
246. Planning semantics route through AL-272-34.
247. Resource allocation routes through AL-272-35.
248. Attention routes through AL-272-36.
249. Goal hypothesis lifecycle routes through AL-131.
250. Canonical world update routes through AL-113.
251. No automatic goal promotion occurs.
252. No automatic intention promotion occurs.
253. No autonomous plan execution occurs.
254. No autonomous physical intervention occurs.
255. No autonomous sensor activation occurs.
256. No behavior-based authority escalation occurs.
257. Human approval is attributable.
258. Silence is not approval.
259. Approval is scope-bound.
260. Approval cannot prove private intention.
261. Sensitive personal attributes are not inferred.
262. Personality diagnosis is out of scope.
263. Mental-health diagnosis is out of scope.
264. Criminality inference is out of scope.
265. Political/religious/sexual trait inference is out of scope.
266. Human-subject research requires separate review.
267. Animal intervention requires applicable approval.
268. Safety-critical decisions require independent evidence.
269. Ambiguity leads to clarification or abstention.
270. Privacy constraints apply to behavior data.
271. Retention follows canonical policy.
272. Model version is immutable.
273. Training provenance is retained.
274. Evaluation split is agent-disjoint where needed.
275. Temporal leakage is checked.
276. Goal-label leakage is checked.
277. Evaluation includes misleading action sequences.
278. Evaluation includes multiple compatible goals.
279. Evaluation includes goal changes.
280. Evaluation includes missing observations.
281. Evaluation includes false beliefs.
282. Evaluation includes bounded-rational agents.
283. Evaluation includes habitual/reactive agents.
284. Evaluation includes failed plans.
285. Evaluation includes multi-agent ambiguity.
286. Evaluation includes out-of-domain cases.
287. Precision and recall are reported separately.
288. Calibration is reported.
289. Abstention quality is reported.
290. Alternative coverage is evaluated.
291. Explanation trace is source-linked.
292. Explanation exposes assumptions.
293. Explanation exposes counterevidence.
294. Explanation exposes model limitations.
295. Reproducibility binds model and input versions.
296. Resource limits are explicit.
297. Runtime status is distinct from specification status.
298. Fixtures are distinct from tests.
299. Tests are distinct from CI.
300. CI is not invoked without authorization.

## 19. Acceptance criteria

- Action recognition, plan recognition, goal recognition and intention inference are separate typed outputs.
- Multiple candidate goals/plans are retained when evidence is ambiguous.
- Inverse planning assumptions and parameters are explicit.
- Agent-relative belief is separate from observer knowledge and canonical world state.
- Bounded, habitual, reactive, exploratory and stochastic behavior models can be compared.
- Goal change, interruption, abandonment and completion are distinct hypotheses.
- Multi-agent goals are not merged without evidence.
- Every inference has provenance, uncertainty, temporal scope and applicability.
- Predictions are not actions or evidence.
- Inferred intention never grants consent, authorization or execution authority.
- Sensitive-trait inference and psychological diagnosis remain out of scope.
- Unknown/abstention is supported and evaluated.
- No autonomous plan execution, canonical promotion or deployment is authorized.

## 20. Open implementation questions

1. Which existing action, task, goal and plan SQL tables are canonical and reusable?
2. Which AL-272-34 goal/task contracts can be referenced without duplication?
3. Which AL-272-54 event-instance representation should supply action sequences?
4. How are agent identity hypotheses bound to AL-113 entities?
5. How are agent-relative belief states represented without creating a second world model?
6. Which deterministic inverse-planning baseline is feasible on CPU-only hardware?
7. How will model-free candidate generation expose training-domain dependence?
8. How should rationality/noise parameters be calibrated and sensitivity-tested?
9. How are multiple concurrent goals represented in SQL?
10. How will the system detect goal changes without overreacting to temporary deviations?
11. Which synthetic scenarios cover habitual and reactive behavior?
12. How can agent-disjoint and temporal holdout splits prevent leakage?
13. Which safe offline engineering dataset can serve as the first vertical slice?
14. How will the explanation layer expose competing hypotheses and missing evidence?
15. How will privacy, retention and access control apply to human behavior traces?

The first implementation slice should be deterministic, offline and synthetic: a small grid-world or production-line simulator with declared agent capabilities, goals, action costs, partial observations, alternative plans and non-optimal behavior. No live human monitoring, animal experiments, robot actuation or production-machine integration is authorized by this specification.

## 21. References

- Amado et al. (2024), *A Survey on Model-Free Goal Recognition*, IJCAI 2024. https://doi.org/10.24963/ijcai.2024/877
- Sukthankar et al. / review, *Activity, Plan, and Goal Recognition: A Review*. https://pmc.ncbi.nlm.nih.gov/articles/PMC8141730/
- Baker, Saxe & Tenenbaum (2009), *Action understanding as inverse planning*. https://doi.org/10.1016/j.cognition.2009.07.005
- *Inferring Human Intent and Predicting Human Action in Human–Robot Collaboration*, Annual Review of Control, Robotics, and Autonomous Systems. https://www.annualreviews.org/content/journals/10.1146/annurev-control-071223-105834
- Ruiz-Serra & Harré (2023), *Inverse Reinforcement Learning as the Algorithmic Basis for Theory of Mind: Current Methods and Open Problems*. https://doi.org/10.3390/algorithms16020068
- Munro & Call (2024), *Animal Cognition*, Open Encyclopedia of Cognitive Science. https://doi.org/10.21428/e2759450.ac4dab11
- *Two ways to make your robot proactive: Reasoning about human intentions or reasoning about possible futures*. https://pmc.ncbi.nlm.nih.gov/articles/PMC9420872/
- *A Bayesian theory of mind approach to modeling cooperation and communication* (2024). https://taogao.comm.ucla.edu/static/pdf/Bayesian%20theory%20of%20mind%20approach_Stacy%20Gong%20Parab%20Zhao%20Jiang%20Gao_2024.pdf

The literature motivates candidate computational methods and testable hypotheses. It does not establish direct access to private mental states, universal rationality or human-like cognition in the resulting software.
