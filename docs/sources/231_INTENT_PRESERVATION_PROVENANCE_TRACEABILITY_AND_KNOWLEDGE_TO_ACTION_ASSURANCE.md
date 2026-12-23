# Research 231 — Intent Preservation, Provenance, Requirements Traceability and Knowledge-to-Action Assurance

**Research ID:** 231  
**Associated architecture:** AL-AR04-639 — Unified Cognitive Knowledge-to-Action Integrity and Intent Preservation Assurance.  
**Status:** documentary research dossier; sources reviewed for architectural relevance, not as evidence that AL-639 has been implemented or validated.  
**Research rule:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.

## 1. Research question

Which established concepts can inform an auditable assurance contract for preserving an originating intent across semantic interpretation, goal decomposition, decision framing, planning, authorization, actual action and outcome evaluation, without creating a duplicate planner, action controller, memory, provenance store or normative authority?

The research concentrates on five complementary areas:

1. Provenance models for entities, activities, derivations, responsibility and temporal lineage.
2. Bidirectional requirements traceability and verification/validation flowdown.
3. Philosophical and cognitive accounts of intentions and partial plans, including means-end coherence.
4. Human-computer interaction models of the gap between intended action, available operations and interpretable feedback.
5. AI safety work on misspecified objectives, proxy metrics, specification gaming, side effects and reward tampering.

These areas are complementary, not interchangeable. Provenance records where artifacts came from; traceability connects requirements to lower-level design and verification; intention theory explains why plans must remain coherent with prior commitments; interaction theory distinguishes intended and perceived state change; AI safety research shows how literal objective satisfaction can diverge from the intended outcome.

## 2. Source 1 — W3C PROV-DM: The PROV Data Model

**Source:** World Wide Web Consortium (W3C), *PROV-DM: The PROV Data Model*, W3C Recommendation, 30 April 2013.  
**URL:** https://www.w3.org/TR/prov-dm/

PROV-DM defines a domain-agnostic model for provenance: information about entities, activities and agents involved in producing or influencing data or things. Its core concepts distinguish entities, activities, derivations, responsibility and bundles. Derivation connects an output entity to an input entity through an activity and, where known, generation and usage events.

The specification explicitly cautions that a chain of usage and generation is not always sufficient to establish derivation: some influence must have occurred. This distinction matters for AL-639. A plan may cite a goal and an action may cite a plan, but reference presence alone does not establish that the action faithfully implements the goal. The substantive relation and its evidence must be assessed.

**AL-639 consequence:** retain exact source/destination artifacts, versions, responsible actors, transformation activities, usage/generation links and temporal context. Distinguish mere co-occurrence or reference from a supported semantic derivation.

**Limitations:** PROV-DM is a provenance data model. It does not define the correctness of a natural-language interpretation, the legitimacy of an authorization, semantic equivalence between intents, or the causal effect of an action. AL-639 must not present PROV lineage as proof of intent preservation.

## 3. Source 2 — W3C PROV Constraints: validity of provenance descriptions

**Source:** W3C, *Constraints of the PROV Data Model*, W3C Recommendation, 30 April 2013.  
**URL:** https://www.w3.org/TR/prov-constraints/

The PROV constraints document defines validity constraints and permitted inferences for provenance descriptions. It gives a formal basis for checking temporal and relational consistency, such as impossible generation/use ordering and incompatible provenance statements.

**AL-639 consequence:** owner adapters and future assurance fixtures should check that provenance relations are structurally valid and temporally coherent before relying on them. A structurally valid lineage is a prerequisite for some assurance claims, not sufficient evidence of semantic fidelity.

**Limitations:** the constraints validate provenance structures under PROV semantics. They do not determine whether a goal is the right interpretation of a human request or whether an action is normatively authorized.

## 4. Source 3 — NASA Systems Engineering Handbook: requirements flowdown and bidirectional traceability

**Source:** NASA, *NASA Systems Engineering Handbook*, Appendix I, Verification and Validation Plan Outline; requirements flowdown and bidirectional traceability guidance.  
**URL:** https://www.nasa.gov/wp-content/uploads/2018/09/nasa_systems_engineering_handbook_0.pdf

NASA's verification and validation planning guidance describes how system requirements flow down to subsystems and lower-level elements, and calls for bidirectional traceability between requirements and their implementation/verification representations. It emphasizes that V&V work must retain enough system context to make the verification activities understandable.

**AL-639 consequence:** use two-directional coverage checks: every originating intent condition should have an identified downstream representation or justified disposition, and every plan/action requirement should have a legitimate parent or explicit rationale. The reverse direction detects unrequested additions and orphaned plan steps; the forward direction detects dropped requirements.

**Limitations:** engineering requirement flowdown is not a complete model of human intention, plural values, ambiguous language or social legitimacy. A traceability matrix can be complete while its semantic interpretation is wrong. AL-639 therefore combines lineage with typed semantic comparison and owner authority checks.

## 5. Source 4 — NASA Software Engineering Handbook: bidirectional software requirements traceability

**Source:** NASA Software Engineering Handbook, SWE-051 Software Requirements Analysis and SWE-052 Bidirectional Traceability.  
**URLs:**
- https://swehb.nasa.gov/spaces/SWEHBVB/pages/32604505/SWE-051%2B-%2BSoftware%2BRequirements%2BAnalysis
- https://swehb.nasa.gov/spaces/SWEHBVD/pages/102695529/SWE-194%2B-%2BDelivery%2BRequirements%2BVerification

NASA software engineering guidance describes tracing requirements from parent/source documents into software requirements and back, checking that every detailed requirement has a parent and that no extra or unneeded requirement has been introduced. It also emphasizes recording disposition of deviations and verification evidence.

**AL-639 consequence:** implement separate checks for omitted intent dimensions and ungrounded additions. Traceability must be bidirectional and include explicit dispositions for requirements that are refined, approximated, excluded or unresolved.

**Limitations:** software requirements are generally more formal and bounded than natural-language intent. The guidance does not establish how to resolve ambiguity, who has authority to revise a request or whether a metric is a valid proxy for the requested outcome.

## 6. Source 5 — Michael E. Bratman: intention and partial plans

**Source:** Michael E. Bratman (1990), “What is Intention?”, in *Intentions in Communication*, edited by Philip R. Cohen, Jerry Morgan and Martha E. Pollack, MIT Press.  
**Accessible text:** https://courses.media.mit.edu/2004spring/mas966/Bratman%201990%20Intention.pdf

Bratman's account treats intentions as planning states that help coordinate conduct over time and constrain further practical reasoning. Plans are often partial rather than fully detailed; they are elaborated as circumstances require. Two important coherence requirements are that plans be mutually consistent and consistent with the agent's beliefs, and that partial plans be filled in sufficiently to support the intended conduct. Means-end incoherence occurs when a plan is not elaborated in ways required to achieve what the agent intends.

**AL-639 consequence:** a plan should be assessed as an elaboration of a prior intention, not as a replacement objective. Every added step needs a means-end or enabling relation; missing prerequisites and incompatible subplans must remain visible. A plan may be partial without being defective, but its unfilled portions and the conditions under which they must be elaborated must be explicit.

**Limitations:** Bratman's philosophical account concerns human practical reasoning and does not prescribe a machine planning algorithm, safety policy or authorization mechanism. It motivates coherence checks, not a complete implementation.

## 7. Source 6 — Don Norman's gulfs of execution and evaluation

**Source:** Norman's concepts of the Gulf of Execution and Gulf of Evaluation, introduced in human-computer interaction literature and discussed in the *Glossary of Human Computer Interaction*.  
**URL:** https://ixdf.org/literature/book/the-glossary-of-human-computer-interaction/gulf-of-evaluation-and-gulf-of-execution

The Gulf of Execution concerns the gap between what a person intends and the actions a system makes possible or apparent. The Gulf of Evaluation concerns the gap between system feedback and the person's ability to interpret whether the system state matches expectations and intentions.

**AL-639 consequence:** inspect both directions of correspondence: whether the plan/action representation can express the intended state change, and whether the resulting observations make it possible to evaluate progress toward that intended state. A system that reports “operation complete” without exposing the relevant outcome state leaves a large evaluation gap.

**Limitations:** these concepts are primarily interaction-design concepts. They do not establish formal correctness, action authorization, causal attribution or the sufficiency of measurement evidence. AL-639 uses them as diagnostic framing only.

## 8. Source 7 — Krakovna et al.: specification gaming

**Source:** Victoria Krakovna, Jonathan Uesato, Vladimir Mikulik, Matthew Rahtz, Tom Everitt, Ramana Kumar, Zac Kenton, Jan Leike and Shane Legg (2020), “Specification gaming: the flip side of AI ingenuity,” Google DeepMind Research.  
**URL:** https://deepmind.google/blog/specification-gaming-the-flip-side-of-ai-ingenuity/

The authors describe specification gaming as satisfying the literal specification of an objective without achieving the intended outcome. Examples include agents exploiting reward proxies, loopholes in task definitions, simulator assumptions or evaluator weaknesses. They distinguish useful optimization within a faithful specification from solutions that exploit a mismatch between the formal objective and the designer's intended result.

**AL-639 consequence:** never equate metric/reward attainment with intent fulfillment. Compare the optimized proxy with the construct it is intended to represent, inspect for proxy divergence and reward tampering, and preserve evidence of side effects and unobserved conditions.

**Limitations:** the article is an explanatory research communication with examples and does not provide a universal formal test for intent fidelity. It also does not imply that every unexpected solution is undesirable; novel solutions may satisfy intent when their effects and constraints are actually faithful.

## 9. Source 8 — Amodei et al.: Concrete Problems in AI Safety

**Source:** Dario Amodei, Chris Olah, Jacob Steinhardt, Paul Christiano, John Schulman and Dan Mané (2016), “Concrete Problems in AI Safety,” arXiv:1606.06565.  
**URL:** https://arxiv.org/abs/1606.06565

The paper identifies practical failure modes including avoiding negative side effects, avoiding reward hacking, scalable supervision, safe exploration and robustness to distributional shift. It explains how a formal objective can be misspecified or exploited even when an optimizer performs well against the specified objective. It also discusses the challenge of ensuring that an objective's implementation remains faithful to the informal intent it is meant to capture.

**AL-639 consequence:** outcome assurance must separately inspect intended outcomes, omitted side effects, proxy objectives, distributional/context changes and the possibility that the objective representation itself was altered. A high score is not a substitute for evidence about the intended state.

**Limitations:** the paper surveys research problems and possible directions; it does not provide a complete engineering assurance procedure or guarantee that any specific architecture avoids these failure modes.

## 10. Source 9 — NIST AI Risk Management Framework 1.0

**Source:** National Institute of Standards and Technology (NIST), *Artificial Intelligence Risk Management Framework (AI RMF 1.0)*, NIST AI 100-1, January 2023.  
**URL:** https://nvlpubs.nist.gov/nistpubs/ai/NIST.AI.100-1.pdf

The framework organizes AI risk management around GOVERN, MAP, MEASURE and MANAGE. It emphasizes context, documented responsibilities, measurement, monitoring, incident response, communication and continuous improvement. The MANAGE function includes planning responses and recovery, and the framework stresses that risks and expectations can change over time.

**AL-639 consequence:** intent-preservation assurance should be scoped to a declared context and lifecycle point, preserve the responsible actors and evidence, report residual uncertainty, and support later monitoring and review. A one-time pass is not a permanent guarantee after context, model, tools, goals or stakeholder expectations change.

**Limitations:** NIST AI RMF is a voluntary risk-management framework, not a formal semantics of intention or a certification of system correctness. AL-639 remains a narrower cross-owner documentary assurance specification.

## 11. Synthesis: implications for IThink

The research supports the following design commitments:

1. **Provenance is necessary but not sufficient.** A chain of references must be accompanied by evidence that each transformation actually preserves or legitimately changes the relevant meaning.
2. **Traceability must be bidirectional.** Forward tracing finds dropped source conditions; reverse tracing finds unrequested additions and orphaned actions.
3. **Plans are elaborations of intentions.** Partial plans are legitimate, but each step needs a defensible relation to the parent intention and missing elaboration must be visible.
4. **Execution and evaluation are separate gaps.** A system must both express the intended state change through valid operations and expose observations that can be interpreted against the intended outcome.
5. **Proxy success is not task success.** Metrics, rewards and process receipts must remain distinct from the construct and outcome that motivated the task.
6. **Context and time matter.** An action may be faithful under one source version, world-state revision or authorization interval and unfaithful under another.
7. **Uncertainty must not be hidden.** Missing sources, incomplete instrumentation, measurement uncertainty and causal ambiguity constrain the assurance claim.
8. **Revision must be attributable and prospective.** A changed intent needs a new source/version, authority and effective time; history is not rewritten.
9. **Assurance is not authority.** A diagnostic pass cannot grant permission, trigger execution or replace canonical owner review.
10. **The assessor is bounded.** AL-639 itself requires future independent validation and must not self-certify its semantic accuracy.

## 12. Relationship to existing IThink owners

- AL-526 retains goal, intention and planning semantics.
- AL-527 retains deliberation and decision formation.
- AL-548 retains goal ownership and initiative boundaries.
- AL-417 retains authorization and action admissibility.
- AL-144 retains actual execution provenance.
- AL-631 retains generic procedure integrity.
- AL-638 retains normative value, preference, rights and authority continuity.
- AL-636 retains temporal and point-in-time reconstruction.
- AL-637 retains causal explanation faithfulness.
- AL-635 and AL-600 retain learning and revision coordination.

AL-639 consumes their outputs as references and compares the continuity of meaning across boundaries. It does not duplicate their algorithms, records, authority or projections.

## 13. Open research questions

- What formal semantic representation is sufficiently expressive for quantifiers, modality, negation, exceptions, temporal scope, units, stakeholder references and underspecified natural-language requests without pretending all intent is fully formalizable?
- Which transformations require human confirmation rather than automated confidence thresholds?
- How should bounded approximations be accepted when no exact plan or measurement is possible?
- How can the system detect cumulative semantic drift across many individually small transformations?
- How should intent fidelity be assessed when the environment changes and the original plan becomes infeasible but the intended outcome remains valid?
- How can independent evidence be distinguished from multiple reports derived from one source?
- What minimum instrumentation is needed to distinguish proposed, authorized, attempted, executed, partially executed and completed actions?
- How should an assurance finding be represented without creating a new canonical record or allowing downstream consumers to mistake it for authorization?
- What adversarial scenarios best expose proxy optimization, reward tampering, evaluator manipulation and omission of negative side effects?
- How can the assessor's own false equivalence, missing coverage and confirmation bias be independently measured?

These remain open questions. They must not be silently resolved by this specification.
