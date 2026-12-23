# Research 56 — Intention Stability, Goal Persistence, Episodic Return & Rational Reconsideration

**Research ID:** 56  
**Related architecture:** AL-AR04-357 — Cross-Temporal Intention Persistence, Reconsideration & Return-to-Pursuit Fidelity Audit  
**Status:** SOURCE_SYNTHESIS / ENGINEERING_TRANSFER_ONLY  
**Rule:** ITHINK_NO_SIMPLIFICATION = TRUE

---

## 1. Research question

How should a temporally extended cognitive system preserve adopted intentions across pauses and interruptions without turning persistence into irrevocability? How can it distinguish legitimate goal reconsideration from accidental abandonment, attentional displacement, context-loss, unjustified reactivation and sunk-cost persistence?

The research informs a read-only audit across existing goal, attention, working-memory and episodic-memory owners. It does not introduce a new goal manager, reminder engine, memory store or attention scheduler.

## 2. Source 1 — Bratman: intention, plans and practical reasoning

**Michael E. Bratman (1990).** *What Is Intention?* In: Intentions, Plans, and Practical Reason. Harvard University Press.  
Accessible copy: https://courses.media.mit.edu/2004spring/mas966/Bratman%201990%20Intention.pdf

Bratman discusses the role of future-directed intentions in practical reasoning. The text rejects both extremes: an intention should not be irrevocable, because circumstances and beliefs can change; but if every future action were reconsidered from scratch, prior planning would lose much of its coordinating role. Prior intentions structure subsequent reasoning about means and action.

**Engineering transfer:** adopted intentions should have a persistence default under unchanged relevant conditions, while retaining explicit reconsideration paths when material conditions change. A system must not silently erase commitments merely because another task temporarily receives attention.

**Limit:** philosophical analysis of human intention is not a validated implementation model for an artificial cognitive architecture.

## 3. Source 2 — Georgeff & Rao: formal intention maintenance

**Michael P. Georgeff & Anand S. Rao (1995).** *The Semantics of Intention Maintenance for Rational Agents.* Proceedings of IJCAI-95, pp. 704–709.  
https://ijcai.org/proceedings/1995/92

The paper studies agents whose state includes beliefs, desires and intentions. It emphasizes that the dynamics of these attitudes over time require formal treatment, particularly when beliefs and desires change. It examines intention maintenance through a possible-worlds perspective.

**Engineering transfer:** intention persistence cannot be inferred from a static record alone. It depends on time-varying beliefs, conditions, goal status and explicit maintenance semantics. The audit must inspect how changes in the belief/world context affect the continued validity of a commitment.

**Limit:** the paper's formal agent model is not a complete account of human cognition or of IThink's actual data model.

## 4. Source 3 — Bratman: rational planning agency and diachronic stability

**Michael E. Bratman (2017).** *Rational Planning Agency.* Royal Institute of Philosophy Supplements, 80, 25–48.  
https://doi.org/10.1017/S1358246117000042

The paper describes prior partial plans as settling practical questions, filtering means and guiding action over time. It discusses plan consistency, means-end coherence and stability as norms supporting self-governance across time.

**Engineering transfer:** long-horizon goal pursuit needs continuity checks across versions and contexts: the system should be able to explain why an intention remains active, what would justify reopening it, and how its subplans remain coherent with the adopted end.

**Limit:** this is a normative philosophical account, not a quantitative persistence metric.

## 5. Source 4 — Holton, Niv & O'Reilly: adaptive value of persistent goals

**Eleanor Holton, Yael Niv & Jill X. O'Reilly (2026).** *The adaptive value of stubborn goals.* Trends in Cognitive Sciences, 30(4), 379–390. Published April 2026.  
DOI: https://doi.org/10.1016/j.tics.2025.10.003  
Publisher: https://www.sciencedirect.com/science/article/pii/S1364661325002785  
Princeton research record: https://collaborate.princeton.edu/en/publications/the-adaptive-value-of-stubborn-goals/

The review discusses three possible adaptive functions of goal commitment: efficient cognitive resource allocation, shielding decisions from interference, and scaffolding motivation when immediate reward signals are unavailable. It highlights separate processes for goal selection and implementation and the need to monitor ongoing goals against alternative reward sources.

**Engineering transfer:** persistence should not be equated with constant foreground attention or immediate reward. The system can retain a valid intention while allocating attention elsewhere, but must keep evidence that the intention is still valid and eligible for future pursuit.

**Limit:** the review concerns human goal persistence; it does not prescribe a universal algorithm or establish that a specific persistence mechanism is beneficial in every task.

## 6. Source 5 — Moshontz & Hoyle: episodic goal persistence

**H. Moshontz & R. H. Hoyle (2021).** *Resisting, recognizing, and returning: A three-component model and review of persistence in episodic goals.* Social and Personality Psychology Compass, 15, e12576.  
DOI: https://doi.org/10.1111/spc3.12576  
https://compass.onlinelibrary.wiley.com/doi/10.1111/spc3.12576

The review argues that everyday goal pursuit can be episodic rather than continuously active. People may pause and resume pursuit. Persistence involves resisting disengagement, recognizing opportunities for pursuit and returning to the goal. Failure to pursue a goal can arise from failure to act, not only from an explicit decision to abandon it.

**Engineering transfer:** audit outcomes must distinguish explicit abandonment, valid suspension, blocked progress, attention displacement, missed opportunity and failed return-to-pursuit. A dormant goal should not be labelled abandoned solely because no action occurred during an interval.

**Limit:** this is a conceptual review of human goal pursuit and does not establish a specific software state machine.

## 7. Source 6 — Bratman: intention stability and temptation

**Michael E. Bratman (1998; online publication 2009).** *Toxin, Temptation, and the Stability of Intention.* In: Rational Commitment and Social Justice. Cambridge University Press, pp. 59–83.  
https://doi.org/10.1017/CBO9780511527364.006

The chapter explains how prior partial plans support organization over time and coordination, while the stability of intention is not the same as irrevocability. Reconsideration has costs, and constant reconsideration can undermine coordination.

**Engineering transfer:** an audit should detect both unjustified volatility (reopening a goal without a material trigger) and unjustified rigidity (retaining a goal after its enabling assumptions or authority have failed).

**Limit:** philosophical argument supplies a distinction and rationale, not empirical thresholds for software reconsideration.

## 8. Synthesis for IThink

The research yields these constraints:

1. **Persistence is not foreground attention.** A valid intention can remain active while another task owns the current focus.
2. **Pause is not abandonment.** Interruption, suspension, blocked progress, deferred opportunity, explicit withdrawal and completion are distinct.
3. **Return is a separate event.** Reinstating a context is not proof that the system resumed the correct goal, plan revision or evidence requirements.
4. **Reconsideration needs a trigger.** Material changes in beliefs, world state, authority, values, constraints, feasibility, risk or success criteria can justify review; mere passage of time or reward absence is not automatically sufficient.
5. **Stability is defeasible.** Persistence is a default only while relevant assumptions and commitments remain valid.
6. **No sunk-cost persistence.** Past resource expenditure is not by itself a reason to continue an invalid or harmful goal.
7. **No accidental abandonment.** Loss of working-set visibility, retrieval failure, task switching or interruption must not silently terminate an intention.
8. **No unjustified resurrection.** Archived, superseded, withdrawn, expired or completed intentions cannot be reactivated from a stale reminder or context cue without current validity and authority checks.
9. **Return-to-pursuit is context-bound.** The returning process must restore the correct goal revision, constraints, progress evidence, unresolved dependencies and next eligible action.
10. **Opportunity recognition is not authorization.** A cue that makes pursuit possible does not itself authorize a new action.
11. **Temporal continuity is evidence-based.** Each gap between active episodes has a declared status and known uncertainty.
12. **Human commitments remain distinct.** An internal intention does not create, revise or discharge an external obligation without the required authority and communication.

## 9. Research-to-specification mapping

| Research concept | AL-357 audit concern |
|---|---|
| Future-directed intention stability | Persistence across time and context |
| Formal intention maintenance | Validity under changing beliefs and desires |
| Diachronic plan coherence | Consistency of goal and plan revisions |
| Adaptive goal commitment | Persistence without constant attention/reward |
| Episodic goal pursuit | Pause, opportunity recognition and return |
| Intention reconsideration | Trigger legitimacy, anti-volatility and anti-rigidity |

## 10. Existing IThink owner reuse

AL-357 consumes, but does not replace:
- AL-078 — goal formation, intention lifecycle, commitment and revision;
- AL-077 — attention, interruptions, context preservation and restoration;
- AL-272-57 — working-set maintenance, prospective cues and context reinstatement;
- AL-023 — episodic memory, retrieval, archival, controlled forgetting and restoration;
- AL-178 — memory replay and reconstruction control;
- AL-219 — salience, active cognition and deferred attention;
- AL-222 — goal-to-plan-to-execution continuity;
- AL-081 — outcome integration and causal learning;
- AL-335 — version/context compatibility;
- AL-356 — execution lifecycle and cross-owner conformance.

The AL-357 role is a cross-temporal read-only audit of intention continuity and return-to-pursuit fidelity across those canonical owners.

## 11. Evidence boundary

Sources 1–3 and 6 are philosophical/formal accounts of planning and intention; Sources 4–5 are reviews of human goal persistence. Their concepts are transferred as distinctions and audit hypotheses, not as direct evidence that an artificial system has human-like motivation or agency. No IThink runtime tests, benchmarks, implementation or independent validation were performed for this research synthesis.
