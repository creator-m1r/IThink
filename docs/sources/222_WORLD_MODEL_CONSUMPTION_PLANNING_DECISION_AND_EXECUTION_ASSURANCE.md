# Research 222 — World-Model Consumption, Planning, Decision and Execution Assurance

**Scope:** research on the integrity of the interface between a represented world and the goals, plans, decision evaluations, action authorizations and runtime executions that consume it.

**Architectural use:** AL-AR04-631 procedures AL631.60–67. This research supports a read-only assessment layer over existing IThink owners. It does not create a planner, utility engine, action controller, authorization service, causal model, runtime monitor or second decision ledger.

## 1. Deliberative Acting, Planning and Learning with Hierarchical Operational Models

**Source:** Sunandita Patra, James Mason, Malik Ghallab, Dana Nau and Paolo Traverso (2021), *Artificial Intelligence*, 299, article 103523. DOI: https://doi.org/10.1016/j.artint.2021.103523

The paper distinguishes descriptive action models used for planning from operational models used to execute actions in nondeterministic contexts. It identifies consistency and smooth interleaving between planning and acting as a challenge, and proposes an integrated approach using common operational models.

**AL-631 consequence:** plan-model consistency must be assessed across both the abstract planning representation and the operational execution representation. A plan premise or predicted effect that does not correspond to the runtime action contract is a handoff defect. AL-631 checks the correspondence but does not replace AL-027/079 planning or AL-028 execution.

**Limitations:** the paper presents a particular integrated architecture and experimental results in its studied domains; it does not prove that one representation is universally sufficient or that all real-world execution effects are predictable.

## 2. Combining Task and Motion Planning: Challenges and Guidelines

**Source:** Masoumeh Mansouri, Federico Pecora and Peter Schüller (2021), *Frontiers in Robotics and AI*, 8, article 637888. https://pmc.ncbi.nlm.nih.gov/articles/PMC8170405/

The survey identifies abstraction mismatch between discrete task planning and continuous motion planning/control, and discusses uncertainty, occlusion and infeasible plans that appear valid in an abstract search space.

**AL-631 consequence:** abstract plan feasibility cannot be assumed to imply geometric, physical or control-level executability. Cross-level mappings, units, geometry, continuous constraints and current observations must remain traceable across planning boundaries.

**Limitations:** the paper surveys task-and-motion planning in robotics; its design trade-offs depend on the target domain and system requirements.

## 3. Data-Driven Predictive Control for Autonomous Systems

**Source:** Ugo Rosolia, Xiaojing Zhang and Francesco Borrelli (2018), *Annual Review of Control, Robotics, and Autonomous Systems*, 1, 259–286. DOI: https://doi.org/10.1146/annurev-control-060117-105215

The review describes model predictive control as repeated forecast-based optimization over a moving horizon under operating constraints. It discusses uncertainty in forecasts and the need to evaluate predictions before using them for control decisions.

**AL-631 consequence:** model-informed decisions should be assessed against the exact forecast, model, constraint and observation revisions used at each decision boundary. An open-loop plan cannot be treated as permanently valid when the state or assumptions change.

**Limitations:** MPC is a family of control approaches with assumptions and guarantees that depend on model structure, optimization formulation, constraints and implementation; the review does not certify any particular IThink controller.

## 4. Model-Based AI Planning and Execution Platforms for Robotics

**Source:** Or Wertheim and Ronen I. Brafman (2025), *AI Magazine*, 46(3), e70034. DOI: https://doi.org/10.1002/aaai.70034

The article reviews model-based planning and execution platforms, including runtime state representation, replanning, integration with robot skills and the problems that arise when a planner's model is inaccurate. It notes that plans often need to be updated after observations reveal unexpected state changes.

**AL-631 consequence:** the decision pipeline must preserve a trace from model revision through planning and runtime state update. A discrepancy should reach the canonical replanning or execution owner; the assessment layer must not initiate replanning itself.

**Limitations:** platform capabilities and design choices vary; the survey is not a universal safety or correctness guarantee for autonomous robots.

## 5. World Models for Robotic Manipulation: A Survey

**Source:** Fangyuan Wang et al. (2026), *SmartBot*, 2(4), e70053. DOI: https://doi.org/10.1002/smb2.70053

The survey distinguishes explicit predictive planners, which expose a predicted target or trajectory to another controller, from model-based evaluators that rank candidate actions. It identifies a handoff problem: a predicted future may be desirable but unreachable, and a controller may fail even when the prediction is correct. It also discusses replanning and uncertainty as ways to control model error.

**AL-631 consequence:** predicted desirability, plan feasibility, controller executability and actual outcome are separate claims. A decision audit must inspect the interfaces between them instead of treating a favorable rollout as proof that an action is executable.

**Limitations:** the survey focuses on robotic manipulation and rapidly evolving world-model approaches; its examples do not imply maturity or generality across domains.

## 6. Uncertainty Quantification and Optimal Decisions

**Source:** C. L. Farmer (2017), *Proceedings of the Royal Society A*, 473(2200), 20170115. DOI: https://doi.org/10.1098/rspa.2017.0115

The paper reviews the workflow from modelling and forecasting through forecast evaluation, data assimilation and construction of control policies. It emphasizes that decisions should account for uncertainty in forecasts and judgements, and distinguishes open-loop from closed-loop policies that respond to changing observations.

**AL-631 consequence:** a decision cannot be audited solely by its selected action or scalar score. The source model, forecast, uncertainty, evidence assimilation and timing of observations are part of the decision basis and must remain traceable.

**Limitations:** the paper presents mathematical decision/control workflows; it does not define a universal representation for epistemic ignorance or all forms of cognitive uncertainty.

## 7. Stochastic Model Predictive Control with Active Uncertainty Learning: A Survey on Dual Control

**Source:** Ali Mesbah (2018), *Annual Reviews in Control*, 45, 107–117. DOI: https://doi.org/10.1016/j.arcontrol.2017.11.001

The survey discusses stochastic MPC and dual control, where a control input may both influence system dynamics and reveal information about uncertainty. It explains that uncertainty can vary over time and that a controller may need active uncertainty learning rather than relying on passive feedback alone.

**AL-631 consequence:** control or action selection can have both task effects and information effects. These effects must not be conflated, and information value must be tied to a decision frame, costs, risks and the relevant uncertainty. AL-032 retains utility and decision-value ownership; AL-123/069/096 retain experiment and exploration mechanisms.

**Limitations:** dual-control formulations can be computationally difficult and rely on assumptions about stochastic dynamics and available observations.

## 8. PDDL+ Planning with Events and Linear Processes

**Source:** Amanda Coles and Andrew Coles (2014), *Proceedings of the Twenty-Fourth International Conference on Automated Planning and Scheduling*, pp. 74 onward. https://cdn.aaai.org/ojs/13647/13647-40-17165-1-2-20201228.pdf

The paper formalizes actions with start, over-all and end preconditions, temporal/numeric effects and duration constraints. It distinguishes chosen actions from exogenous processes and events that occur when their conditions become true, and discusses the challenges of continuous change and event consistency.

**AL-631 consequence:** a plan's action preconditions are not the only source of state transitions. Exogenous events, continuous processes, duration constraints and invariants can invalidate assumptions during execution. Assessment must distinguish agent-controlled actions from environment-driven transitions and check temporal consistency.

**Limitations:** the paper addresses a particular PDDL+ planning formalism and linear processes; it is not a complete model of all continuous, hybrid or uncertain environments.

## 9. PROC2PDDL: Open-Domain Planning Representations from Texts

**Source:** Tianyi Zhang, Li Zhang, Zhaoyi Hou, Ziyu Wang, Yuling Gu, Peter Clark, Chris Callison-Burch and Niket Tandon (2024), *PROC2PDDL: Open-Domain Planning Representations from Texts*. https://arxiv.org/abs/2403.00092

The paper evaluates conversion of procedural natural-language descriptions into formal planning representations, including action preconditions and effects. It reports substantial semantic and syntactic errors in generated representations on its benchmark.

**AL-631 consequence:** a fluent textual description or apparently valid planning representation does not guarantee correct action semantics. Every material precondition/effect mapping requires traceable evidence and validation; language-model-generated premises remain candidates, not canonical facts.

**Limitations:** benchmark results apply to the tasks and systems studied and should not be generalized into a universal capability estimate.

## Synthesis for AL-631

The sources support the following assessment distinctions:

- World-model availability versus actual consumption by a decision episode.
- Descriptive planning model versus operational execution model.
- Abstract plan feasibility versus geometric/physical/control executability.
- Predicted desirability versus executable action and observed result.
- Model validity versus decision-time applicability and freshness.
- Open-loop plan versus closed-loop response to observations and exogenous events.
- Uncertainty as a decision input versus information gained by probing or acting.
- Agent-selected action versus exogenous event or continuous process.
- Formal representation syntax versus semantic correctness of preconditions and effects.
- Plan selection versus authorization, dispatch, execution start and completed side effect.

No source supports replacing the existing IThink planner, utility, authorization, causal or execution owners with one generic world-model consumer. AL-631 therefore evaluates exact cross-owner handoffs and routes defects to canonical owners while leaving all planning, decision and runtime behavior with AL-027/028/032/071/072/075/076/079/080/081/100/101 and related owners.
