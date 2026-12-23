# Research 58 — Goal–Plan–Action Execution Traceability & Goal Coverage

**Research ID:** 58  
**Related architecture:** AL-AR04-359 — Portfolio-to-Execution Traceability & Goal Coverage Audit  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Research question

How can a cognitive system preserve and verify the semantic link from each adopted goal through intentions, plan nodes, selected decisions, authorized actions, execution events and independently evidenced outcomes? How can it detect both goal under-coverage (an adopted goal has no justified path or disposition) and action overreach (an executed action has no valid goal/plan/decision authority)?

Research 58 informs a read-only audit across existing IThink owners. It does not create a goal manager, planner, decision engine, authorization gate, executor, event ledger or outcome evaluator.

## 2. Source 1 — BDI Agent Architectures: A Survey

**Bordini, Hübner & Wooldridge (2020).** *BDI Agent Architectures: A Survey.* Proceedings of IJCAI 2020, pp. 4912–4919.  
Proceedings: https://ijcai.org/proceedings/2020/684

The survey describes BDI agent programs in which beliefs and goals are combined with plan rules. Plans contain sequences of steps, including belief updates, actions and subgoals. At runtime, an interpreter updates events and beliefs, selects applicable plans and executes steps within intentions. It distinguishes procedural achievement goals from declarative achievement goals and notes that multiple goals need not be jointly consistent or achieved simultaneously. It also describes how plan failure, belief changes and intention selection affect execution.

**Engineering transfer:** preserve identity and provenance links across goal, intention, plan, subgoal, action and execution step. A plan step is not itself proof that the originating goal was achieved. The audit must retain the distinction between adopted goal, selected plan, current intention and executed action.

**Limit:** the survey describes a family of BDI architectures and languages, not a universal schema or a proof that a particular agent's trace is complete.

## 3. Source 2 — Operational Semantics for the Goal Life-Cycle in BDI Agents

**Harland, Morley, Thangarajah & Yorke-Smith (2014).** *An Operational Semantics for the Goal Life-Cycle in BDI Agents.* Autonomous Agents and Multi-Agent Systems, 28, 682–719.  
SRI publication page: https://www.sri.com/publication/artificial-intelligence-pubs/an-operational-semantics-for-the-goal-life-cycle-in-bdi-agents/

The work formalizes goal states and operations including dropping, aborting, suspending and resuming. It covers achievement and maintenance goals, as well as plan execution and subgoaling. It provides operational semantics as a foundation for correctness verification of agent behavior.

**Engineering transfer:** a traceability audit must not treat a goal's temporary absence from the active execution queue as proof that the goal has been achieved, abandoned or removed. Each lifecycle transition needs a canonical owner receipt and reason. Maintenance goals require a continuing obligation model, not only a one-time completion edge.

**Limit:** the operational semantics is defined for the described abstract agent language and goal types; IThink must map it to its own canonical state model.

## 4. Source 3 — On the Life-Cycle of BDI Agent Goals

**Thangarajah, Harland, Morley & Yorke-Smith (2010).** *On the Life-Cycle of BDI Agent Goals.* ECAI 2010, pp. 1031–1032.  
SRI publication page: https://www.sri.com/publication/on-the-life-cycle-of-bdi-agent-goals/

The authors describe goal deliberation in dynamic environments, including subgoaling, plan selection, conflict resolution, cooperation opportunities, checking goal properties against specification, failure recovery, and dropping, aborting, suspending and resuming goals. They emphasize that goal behavior evolves through a lifecycle even when the goal specification itself is static.

**Engineering transfer:** traceability must represent lifecycle changes and corrective actions, not merely a static goal-to-plan mapping. A suspended or resumed intention needs continuity to the same canonical goal identity and a versioned reason for the transition.

**Limit:** this is a short conference contribution and does not specify a general portfolio-wide trace schema.

## 5. Source 4 — Goal-based Debugging for BDI Agents

**Goal-based debugging for belief-desire-intention agents.** Dissertation, Clausthal University of Technology.  
Repository document: https://dokumente.ub.tu-clausthal.de/servlets/MCRFileNodeServlet/clausthal_derivate_00002225/Db%20115754.pdf

The work discusses intention selection and goal lifecycle, including adopted goals, plan selection, execution, suspension, resumption, abortion, success and failure. It highlights the need to avoid conflicting parallel intentions and explains that a goal's completion is tied to the semantics of its plan and lifecycle rather than merely the existence of a plan.

**Engineering transfer:** debugging and auditing should support backward tracing from an observed action/result to the plan and goal that justified it, as well as forward tracing from every adopted goal to its currently valid execution path or explicit disposition.

**Limit:** the thesis analyzes specific BDI platforms and does not establish a universal requirement that all goal/action links be represented identically.

## 6. Synthesis for IThink

The research yields these constraints:

1. Goal, intention, plan, subgoal, action and execution attempt are distinct entities; a single identifier must not silently stand for all of them.
2. Every trace edge binds exact canonical identities and revisions, not only display labels or mutable names.
3. A plan's existence is not evidence that it was selected, authorized, dispatched or executed.
4. An execution event is not evidence that the intended effect occurred.
5. An action's success is not automatically proof that its parent goal is achieved.
6. Goal achievement requires evaluation against the canonical goal's success contract and adequate evidence.
7. Maintenance goals require ongoing monitoring and preservation of the condition, not one terminal success event.
8. Suspended, resumed, aborted, dropped, failed and deferred states require explicit canonical lifecycle evidence.
9. A subgoal's completion must link to the parent plan and the exact parent dependency it satisfies.
10. A goal with no currently executable plan must have an explicit blocked, deferred, awaiting-information, abstained or other canonical disposition; it must not disappear.
11. Every authorized/dispatchable action must trace to a current plan node, decision record, goal/commitment scope and authority receipt.
12. An action may support multiple goals, but each support edge must be explicit and independently justified.
13. An action with no valid goal support is an orphan action; an adopted goal with no disposition or execution path is an orphan goal.
14. A plan revision must not silently inherit old action authorizations or goal coverage claims.
15. A goal revision may invalidate downstream plan, decision, action or acceptance evidence.
16. A portfolio revision requires re-evaluation of affected trace edges and interaction findings.
17. Partial execution must preserve completed, pending, failed and unknown effects separately.
18. A timeout or missing acknowledgement is not proof of non-execution.
19. Compensation is a new action with its own goal/decision/authority links; it does not erase the original effect.
20. The audit must be bidirectional: goal-to-outcome coverage and action-to-goal justification.
21. Coverage must be measured against an explicit denominator and inclusion policy; omitted goals cannot be hidden by shrinking the denominator.
22. Evidence from the same unverified executor is not automatically independent outcome verification.
23. Unknown links and unavailable owner receipts remain UNKNOWN, not implicitly valid.
24. The audit is read-only and cannot create missing plans, assign goals, authorize actions or mark goals achieved.

## 7. Research-to-specification mapping

| Research concept | AL-359 audit concern |
|---|---|
| BDI goal/plan/action distinctions | Typed trace nodes and exact revision bindings |
| Intention stacks and subgoaling | Parent-child goal/plan/action trace continuity |
| Dynamic goal lifecycle | Explicit disposition and lifecycle receipts |
| Goal specification checking | Goal-to-outcome evidence and acceptance contract |
| Intention execution and failure | Bidirectional trace from goals to attempts and outcomes |
| BDI debugging | Forward and backward orphan detection |

## 8. Existing IThink owner reuse

AL-359 consumes, but does not replace:
- AL-078 — goal formation, intention and commitment lifecycle;
- AL-079 — canonical plan generation, plan versioning and scheduling;
- AL-080 — decision selection, action authorization, action contract, execution commitment and outcome evaluation;
- AL-027 — goal-to-plan transformation and hierarchical planning;
- AL-028 — plan execution orchestration, dispatch, runtime tasks and result acceptance;
- AL-029 — distributed workflow synchronization and recovery;
- AL-101 — causal planning, action selection and consequence control;
- AL-222 — unified goals, intentions, planning and execution control;
- AL-257 — human approval record and decision/execution separation;
- AL-356 — end-to-end execution lifecycle and cross-owner conformance;
- AL-357 — temporal intention persistence, reconsideration and return-to-pursuit;
- AL-358 — portfolio membership, joint goal coherence and interaction coverage;
- AL-072/130 — provenance, trace and deterministic replay;
- AL-044 — evidence-constrained inference and answer verification;
- AL-272-62 — closed-loop control and goal maintenance.

The AL-359 role is a read-only audit of **semantic trace coverage and justification** across these owners. It does not define a second trace store or execution state machine.

## 9. Evidence boundary

Sources 1–4 describe BDI architecture, goal lifecycle semantics and debugging. They support distinctions and audit hypotheses, not a claim that IThink's existing schemas already provide all required identifiers or evidence. No IThink runtime tests, benchmarks, implementation or independent validation were performed for this research synthesis.
