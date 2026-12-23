# Research 119 — Executive Control, Cognitive Coordination and Unified Reasoning Orchestration

**Prepared:** 2026-12-23  
**Purpose:** research grounding for AL-AR04-420.  
**Status:** literature and standards sources reviewed; applicability and limitations recorded.

## 1. Kotseruba & Tsotsos (2020), 40 years of cognitive architectures: core cognitive abilities and practical applications
- *Artificial Intelligence Review*, 53, 17–94.
- https://www.vernon.eu/ACS/ACS03-02.pdf
- Broad survey of cognitive architectures, their core abilities, modular organization, memory, perception, reasoning and control.
- **AL-420 implication:** specify integration and control explicitly, not merely a catalogue of independent specialist modules.
- **Limit:** architecture survey does not prove a single universally correct unified architecture.

## 2. Johnson (1997), Control in ACT-R and Soar
- https://escholarship.org/uc/item/9z89r0d6
- Compares control theories: ACT-R conflict resolution and Soar's potentially deliberate, knowledge-based control; identifies trade-offs around flexible selection, history, task switching and subgoal dynamics.
- **AL-420 implication:** control policy must be explicit, context-sensitive and auditable; do not assume one selection mechanism is adequate for every task.
- **Limit:** comparative analysis of historical architecture versions, not a direct blueprint for IThink.

## 3. Laird, Newell & Rosenbloom (1987), SOAR: An architecture for general intelligence
- *Artificial Intelligence*, 33(1), 1–64.
- https://doi.org/10.1016/0004-3702(87)90050-6
- Describes a general cognitive architecture organized around problem solving, knowledge application and learning.
- **AL-420 implication:** a shared problem-solving cycle and explicit control structure can coordinate multiple cognitive operations.
- **Limit:** historical architecture and its mechanisms should be critically adapted rather than copied wholesale.

## 4. Taatgen (2014), Between architecture and model: Strategies for cognitive control
- *Biologically Inspired Cognitive Architectures*, 8, 132–139.
- https://doi.org/10.1016/j.bica.2014.03.010
- Discusses where cognitive control strategies belong: fixed architecture versus task-specific learned knowledge, noting the trade-offs of both.
- **AL-420 implication:** separate invariant orchestration mechanisms from task/domain-specific policies and knowledge; learned policy candidates require governance.
- **Limit:** theoretical discussion does not settle how every control strategy should be represented in software.

## 5. Egner et al. (2017), Dynamics of cognitive control: Theoretical bases, paradigms, and a view for the future
- *Psychophysiology*, 55(3), e13016.
- https://doi.org/10.1111/psyp.13016
- Reviews control processes involved in generating/maintaining task goals, suppressing irrelevant goals and shaping attention.
- **AL-420 implication:** preserve goal maintenance, conflict detection and context-dependent selection as distinct inspectable functions.
- **Limit:** human cognitive findings do not establish an artificial agent's software architecture.

## 6. Cognitive control as uncertainty reduction
- https://www.frontiersin.org/journals/human-neuroscience/articles/10.3389/fnhum.2014.00680/full
- Discusses levels of cognitive control, selective attention, conflict resolution and uncertainty reduction.
- **AL-420 implication:** control decisions should target uncertainty relevant to the current task and preserve irreducible unknowns.
- **Limit:** theoretical account, not a universal objective function or validated engineering algorithm.

## 7. Taatgen & Anderson, Constraints in Cognitive Architectures (2023)
- https://www.cambridge.org/core/books/abs/cambridge-handbook-of-computational-cognitive-sciences/constraints-in-cognitive-architectures/5A9E96FE5CB2C176D06299000D47DB95
- Reviews trade-offs among functionality, explanatory/predictive power, working memory, learning and performance across cognitive architectures.
- **AL-420 implication:** document constraints and trade-offs; avoid claiming that a larger list of modules automatically yields unified intelligence.
- **Limit:** conceptual survey rather than an implementation specification.

## 8. NIST AI Risk Management Framework 1.0
- https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.100-1.pdf
- Organizes risk management through GOVERN, MAP, MEASURE and MANAGE, with governance as a cross-cutting function throughout the lifecycle.
- **AL-420 implication:** orchestration needs traceability, lifecycle-wide risk visibility, authority boundaries and documented human oversight.
- **Limit:** AI RMF is a risk-management framework, not a cognitive architecture or reasoning algorithm.

## 9. Architectural conclusions

1. Executive control is a distinct architectural responsibility: it selects and coordinates processes, rather than duplicating their domain reasoning.
2. A capability registry and typed module contracts make orchestration inspectable and testable.
3. Workflow graphs support serial dependencies, parallel branches, joins and bounded iterative loops.
4. Impasses should be explicit and may create scoped diagnostic subgoals.
5. Disagreement requires evidence-level reconciliation; module consensus alone is not proof.
6. Verification must be selected by claim type, risk and intended use.
7. Resource limits, branch budgets and termination conditions must be explicit.
8. Shared reasoning state requires typed artifacts, provenance and ownership.
9. Specialist modules retain their authority and data ownership.
10. Durable policy changes remain subject to governance and human approval where required.

## 10. Non-claims

- No claim that IThink reproduces human subjective executive function or biological cognition.
- No claim that SOAR, ACT-R or any one architecture is a complete blueprint for IThink.
- No claim that consensus among modules guarantees truth.
- No claim that workflow completion proves a conclusion.
- No claim that bounded counterexample search is exhaustive.
- No claim that AL-420 is implemented or empirically validated.
