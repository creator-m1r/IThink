# Research 92 — Cognitive Overload, Task Interruption, Resumption & Feedback-Driven Overload Management

**Purpose:** scientific and engineering grounding for AL-AR04-393.  
**Status:** curated research dossier. The sources motivate interruption-aware continuity, bounded working-memory load, explicit overload signaling and feedback-based service management. They do not establish a universal cognitive or computational overload metric.

## 1. Interruption interventions: systematic review and meta-analysis

*Effects of interventions to reduce the negative consequences of interruptions on task performance: A systematic review, meta-analysis, and narrative synthesis of laboratory studies.*
- https://www.sciencedirect.com/science/article/pii/S0003687021001538

The review covered 33 laboratory experiments and 49 interventions. It reported that interventions significantly improved primary-task accuracy and reduced resumption lag overall, while effects varied by intervention type and primary task. This supports preserving context and using interruption-aware procedures, while warning against assuming one intervention works uniformly.

**AL-393 implication:** interruption handling and recovery quality need evidence tied to task class and intervention, not just a generic "checkpoint saved" flag.

## 2. Prospective goal encoding before interruption

Trafton, J. G., Altmann, E. M., Brock, D. P. & Mintz, F. E. (2003). *Preparing to resume an interrupted task: effects of prospective goal encoding and retrospective rehearsal.* International Journal of Human-Computer Studies, 58(5), 583–603.
- https://doi.org/10.1016/S1071-5819(03)00023-5

This study examined preparation during the interval before an interruption and its relationship to later task resumption. It motivates explicit preservation of the next goal and retrieval cues before suspension.

**AL-393 implication:** a continuation record should include not only a memory snapshot but also the active goal, next intended step, preconditions and cues for safe resumption.

## 3. Dynamic task resumption and context reconstruction

Labonté, K. K. & Vachon, F. (2021). *Resuming a Dynamic Task Following Increasingly Long Interruptions: The Role of Working Memory and Reconstruction.* Frontiers in Psychology 12:659451.
- https://doi.org/10.3389/fpsyg.2021.659451
- https://pmc.ncbi.nlm.nih.gov/articles/PMC8247645/

The study found working-memory capacity contributed to post-interruption accuracy across interruption durations, while visual search capacity related to faster resumption after longer interruptions. The authors emphasize reconstruction alongside working memory in dynamic settings.

**AL-393 implication:** resumption cannot blindly trust an old snapshot if the external environment may have changed. Revalidation and context reconstruction are separate from restoring internal state.

## 4. Cognitive load theory and working-memory limits

Sweller, J. (2020). *Cognitive-Load Theory: Methods to Manage Working Memory Load in the Learning of Complex Tasks.* Current Directions in Psychological Science.
- https://doi.org/10.1177/0963721420922183

The review distinguishes intrinsic load associated with task complexity from extraneous load introduced by task/environment design, and discusses how available working-memory resources constrain complex processing.

**AL-393 implication:** an overload audit should distinguish essential task demand from avoidable overhead and preserve the fact that working-memory capacity is task- and context-dependent. Do not assign a universal numerical capacity to a digital architecture from human experiments.

## 5. Feedback-driven overload management in computer systems

Welsh, M. & Culler, D. (2002). *Overload Management as a Fundamental Service Design Primitive.*
- https://www.mdw.la/papers/control-sigops02.pdf

The paper argues that overload should be explicitly signaled to applications and managed using feedback-driven control and adaptive admission, rather than relying only on static capacity planning. It motivates visible pressure episodes and service-degradation contracts.

**AL-393 implication:** the architecture should preserve pressure events and explicit degradation states, but actual admission and control remain with runtime/scheduler owners.

## 6. Resumption cost and task interruption

Altmann, E. M. & Trafton, J. G. (2004). *Task Interruption: Resumption Lag and the Role of Cues.*
- https://www.interruptions.net/literature/Altmann-CogSci04.pdf

The paper studies resumption lag and shows how cues associated with the interrupted task can facilitate resumption. It motivates preserving retrieval cues and task-state context.

Monk, C. A., Trafton, J. G. & Boehm-Davis, D. A. (2008). *The Effect of Interruption Duration and Demand on Resuming Suspended Goals.* Journal of Experimental Psychology: Applied 14(4), 299–313.
- https://doi.org/10.1037/a0014402

The experiments report that interruption duration and demand influence goal resumption time, supporting the need to preserve goal identity and account for interruption burden.

## 7. Cognitive offloading: benefit is conditional

*Mutual interplay between cognitive offloading and secondary task performance* (2023).
- https://doi.org/10.3758/s13423-023-02312-3

Cognitive offloading can externalize information and reduce working-memory demands, but the relation to concurrent task performance is not automatically beneficial in every setting.

**AL-393 implication:** moving state to external memory/storage may relieve active workspace pressure, but the system must not assume this always frees resources without cost, latency, retrieval failure or consistency risk.

## 8. Synthesis: supported principles and unsupported claims

Supported as design motivations:
- interruptions create measurable resumption costs;
- prospective goals and retrieval cues can aid resumption;
- dynamic tasks may require context reconstruction after interruption;
- working-memory load depends on task complexity and avoidable overhead;
- overload should be explicit and feedback-informed;
- externalized state can help but has retrieval and coordination costs.

Not established:
- a universal scalar for cognitive/computational overload;
- a universally optimal interruption policy;
- equivalence between resume and uninterrupted execution;
- sufficiency of internal checkpoint data when external state changes;
- equivalence between resource restoration and service recovery;
- permission to weaken truth, provenance, safety or verification claims under resource pressure;
- consciousness or human-like cognition from implementing interruption/recovery algorithms.

## 9. Open research questions

1. How should overload be detected when multiple resource domains have different units and delayed effects?
2. Which critical obligations must remain invariant across every degradation state?
3. How can a continuation record represent internal reasoning and external side effects without becoming an unbounded snapshot?
4. How should recovery validate a dynamic world whose state changed while execution was suspended?
5. How should recovery debt be measured without collapsing it into ordinary backlog?
6. Which task classes benefit from prospective goal encoding, external cues, reconstruction or restart?
7. How can systems expose epistemic degradation separately from throughput degradation?
8. What evidence is sufficient to claim service recovery after partial or staged restoration?
