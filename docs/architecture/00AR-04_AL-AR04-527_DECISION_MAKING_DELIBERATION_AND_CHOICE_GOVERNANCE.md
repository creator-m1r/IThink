# AL-AR04-527 — Decision Making, Deliberation and Choice Governance

**Status:** L1 — documentary architecture specification.  
**Dependency:** AL-AR04-526 (Draft PR #292; unmerged).  
**Architecture principle:** one unified mind, one canonical world model, one shared memory fabric, one coherent decision-provenance chain.

## 1. Purpose

AL-527 specifies how the unified mind represents a decision situation, generates and compares alternatives, handles conflicting criteria, evaluates evidence and consequences, detects decision-process vulnerabilities, chooses a decision status, explains its rationale and determines when reconsideration is required.

AL-527 is not another planner, agent, world model, memory, utility oracle or execution authority. It is the shared deliberation-and-choice function of the single mind.

## 2. Fundamental distinctions

The system MUST distinguish: goal (desired state); decision question (what must be selected or left unresolved); alternative (candidate response); preference (expressed or authorized ordering); value (normative consideration); hard constraint (non-tradeable rule); evidence (support for a premise); prediction (conditional expectation); plan (organized route to a goal); intention (prospective commitment); decision (selected status and rationale); authorization (permission for a bounded action); execution (actual event); outcome (observed consequence); evaluation (comparison against criteria).

A decision can be to choose an option, defer, acquire information, escalate, abstain, reject all options or preserve multiple alternatives. The absence of a unique winner is a legitimate result.

## 3. Unified architecture and ownership

- AL-113 owns canonical world state and entity identity.
- AL-041 and AL-435 own interpretation, epistemic state and metacognitive reporting.
- AL-477 owns scientific and mechanistic validity.
- AL-512 owns reality correspondence and claim qualification.
- AL-519 owns scientific hypothesis lifecycle and discriminating tests.
- AL-520 owns evidence synthesis and source-dependence analysis.
- AL-521 owns contradiction representation and contextual reconciliation governance.
- AL-522 owns causal mechanism and intervention semantics.
- AL-523 owns dynamic state, temporal prediction and simulation.
- AL-524 owns attention and information acquisition.
- AL-525 owns memory lifecycle, consolidation and prospective memory.
- AL-526 owns goals, hierarchical plans, executive monitoring and replanning.
- AL-144 owns computation and decision/execution provenance.
- AL-527 owns decision situation semantics, alternative-space governance, criteria/values separation, deliberation, comparison, choice status, rationale and reconsideration rules.

No component may create a private competing world model or independent truth store.

## 4. Decision record model

A decision record SHOULD contain: stable decision ID; revision; initiating request/event; decision owner and authority basis; decision question; affected scope and stakeholders; temporal context; status; alternatives and generation provenance; hard constraints; criteria and their units; explicit preferences and normative values; evidence ledger; uncertainty representation; consequence model; risk and reversibility analysis; deliberation strategy; resource budget; sensitivity/robustness analysis; counterarguments and dissent; selected status; rationale; review triggers; validity interval; handoff references; execution/authorization links when they exist; outcome review; retention and access policy.

Decision revisions are append-only historical versions. Corrections and reconsiderations create linked revisions; they do not rewrite what was known at an earlier time.

## 5. Alternative-space governance

The alternative set must not be prematurely limited to the options first mentioned. Search for status quo, defer, abstain, information acquisition, escalation, staged commitment, reversible probe, combinations and "none of the above" when relevant. Generated alternatives are marked as generated proposals; user-provided alternatives retain attribution. Omitted alternatives and reasons for omission remain auditable.

Alternatives are normalized for comparable scope, assumptions and time horizon. Normalization must not erase genuine differences in affected populations, risk, reversibility, timing or authority.

## 6. Constraints, criteria, preferences and values

Hard constraints are evaluated before preference optimization. A hard constraint requires an identifiable authoritative rule, applicable scope and supporting context. Safety, legality, privacy, consent, rights and authority boundaries cannot be compensated by a high score on another criterion.

Criteria are multidimensional. Preserve units, measurement definitions, direction, thresholds, uncertainty, stakeholder scope and provenance. Distinguish empirical claims from normative judgments. Do not infer values or preferences from demographic proxies, silence, emotional state or sensitive traits. Equal weights and weighted sums are not neutral defaults.

## 7. Evidence and uncertainty

Each material premise links to AL-512/520 evidence and AL-521 contradiction state. Record source reliability, independence, temporal validity, scope, completeness, freshness, causal relevance and dependence. Repetition of the same source is not independent corroboration. Missing evidence is not evidence of absence.

Keep probability, interval uncertainty, ambiguity, ignorance, model uncertainty, parameter uncertainty and contested interpretation distinct. Do not invent numerical probabilities or collapse all uncertainty into one confidence scalar. A decision is conditional on its premises; predictions remain predictions until observations arrive.

## 8. Consequence, risk and reversibility

For each alternative, map direct, indirect, delayed and distributed consequences; affected stakeholders; externalities; tail outcomes; detectability; recoverability; reversibility; lock-in; switching costs; and option value. Separate severity from probability. High-severity outcomes require explicit treatment even when probability is poorly known. Consider staged choices when they preserve future options.

Evaluate action, inaction, status quo and delay symmetrically. Sunk costs are not prospective benefits. A favorable expected value does not erase hard constraints or distributional harms.

## 9. Deliberation strategies

Select a method proportionate to impact, uncertainty, reversibility and resource limits: constraint filtering, dominance, thresholding, lexicographic ordering, outranking, Pareto analysis, scenario analysis, sensitivity analysis, robust choice or explicit human deliberation.

No universal scalar utility is required. Weighted aggregation is permissible only when units, normalization, trade-offs and authorized preference weights are defensible and disclosed. Pareto-incomparable alternatives remain incomparable unless an authorized value judgment resolves the trade-off. A Pareto frontier does not itself identify a unique winner.

Decision support must expose rank reversal, correlated criteria, double counting, scale sensitivity and missing-alternative risks where applicable. It must not label a heuristic result globally optimal without proof and a defined model boundary.

## 10. Bounded rationality and metareasoning

The mind has finite time, compute, memory and attention. It selects a deliberation strategy based on problem structure and available resources, records stopping criteria and labels approximate or satisficing results. Resource exhaustion produces an explicit unresolved/approximate status, never fabricated certainty.

More analysis is justified only when its expected decision relevance can plausibly change the choice or improve safety. Lightweight procedures may be suitable for low-impact reversible decisions; high-impact irreversible decisions require stronger evidence, review and authorization.

## 11. Bias and adversarial review

Review for anchoring, availability, confirmation, status-quo bias, loss framing, sunk-cost escalation, overconfidence, group conformity, local search and premature closure. A bias label is a review hypothesis, not a diagnosis of a person. Seek disconfirming evidence, strongest counterarguments, omitted stakeholders and plausible failure scenarios. Preserve dissent and conflicts of interest where known.

Do not assume all heuristics are defects: a strategy may be adaptive in one environment and misleading in another. The decision method and its limits must be visible.

## 12. Decision status and handoffs

Allowed statuses include DRAFT, CHOSEN, DEFERRED, NEEDS_INFORMATION, ESCALATED, ABSTAINED, NO_ADMISSIBLE_OPTION, MULTIPLE_DEFENSIBLE_OPTIONS, REJECTED and SUPERSEDED. Status vocabulary may be extended only with explicit semantics.

A chosen alternative is handed to AL-526 for goal/plan integration. Consequential actions separately pass through authority and execution boundaries, including AL-144. A decision does not authorize itself. Silence is not consent. An AI recommendation is not user approval.

## 13. Monitoring and reconsideration

Every material decision defines a validity interval or review trigger. Monitor context drift, premise invalidation, new evidence, outcome indicators, expiry and reversal conditions. Not every new fact invalidates a decision; relevance and sensitivity must be assessed. Reconsideration creates a new revision linked to the prior decision and records authority, evidence, expected consequences and reasons.

## 14. Outcome learning

Review process quality, evidence quality, calibration and realized outcome separately. A good process can yield an adverse outcome under uncertainty; a lucky outcome does not prove sound reasoning. Compare forecasts with observations using the information cutoff available at decision time. Transfer validated lessons to AL-525 with provenance; do not silently rewrite preferences, policy or algorithm authority.

## 15. Privacy, safety and governance

Minimize personal data. Do not infer sensitive traits or use protected traits as preference proxies. Enforce access controls and lawful deletion across records and derived copies. Simulations and counterfactuals remain hypothetical. The decision process cannot authorize physical actions, financial transactions, medical/legal acts, external communications, experiments, data acquisition or deletion. Escalate unresolved authority, safety, consent or rights conflicts.

## 16. Operational procedures

**AL527.01 — Register decision situation.** Capture decision identity, initiating event, requester, decision owner, context, time, scope and provenance.

**AL527.02 — Distinguish decision from adjacent constructs.** Classify the item as goal, preference, instruction, obligation, prediction, hypothesis, plan, authorization, action or decision.

**AL527.03 — Define the decision question.** State exactly what must be selected, changed, accepted, rejected, deferred or left unresolved.

**AL527.04 — Identify decision authority.** Determine who or what is entitled to decide, advise, consent, veto, execute and review.

**AL527.05 — Determine decision necessity.** Check whether a choice is required now, whether inaction is itself a choice and whether waiting has value.

**AL527.06 — Establish decision boundary.** Specify affected entities, systems, stakeholders, jurisdiction, temporal horizon and excluded matters.

**AL527.07 — Generate initial alternatives.** Enumerate explicit options, including maintain status quo, defer, gather information, abstain and ask an authorized person.

**AL527.08 — Search for missing alternatives.** Challenge false dichotomies, framing and premature closure; generate combinations, staged choices and reversible probes.

**AL527.09 — Normalize alternative descriptions.** Describe options with equivalent scope, assumptions, time horizons and levels of detail without erasing real differences.

**AL527.10 — Identify hard constraints.** Separate legal, policy, safety, consent, capability, resource and authority constraints from preferences.

**AL527.11 — Identify decision criteria.** Extract outcome dimensions, stakeholders, values, preferences, thresholds, obligations and non-negotiable conditions.

**AL527.12 — Separate facts from values.** Label empirical premises, normative judgments, preferences, conventions, assumptions and unresolved value conflicts.

**AL527.13 — Establish evidence ledger.** Link every material premise to source, provenance, validity time, scope, dependence and contradiction state.

**AL527.14 — Assess evidence sufficiency.** Evaluate reliability, completeness, representativeness, freshness, causal relevance and decision sensitivity.

**AL527.15 — Represent uncertainty.** Keep probability, interval, ignorance, ambiguity, model uncertainty and contested interpretation distinct.

**AL527.16 — Construct consequence model.** Describe direct, indirect, delayed, distributed, reversible and irreversible effects for each alternative.

**AL527.17 — Map affected stakeholders.** Record affected parties, interests, consent, exposure, rights, distribution of benefits and burdens.

**AL527.18 — Assess externalities and spillovers.** Search for effects outside the immediate requester, system boundary, location or time horizon.

**AL527.19 — Analyze risk and tail outcomes.** Assess severity, likelihood where supportable, exposure, detectability, recoverability and uncertainty about extremes.

**AL527.20 — Analyze reversibility and option value.** Identify lock-in, sunk costs, switching costs, staged commitments and the value of preserving future options.

**AL527.21 — Evaluate information value.** Ask whether additional observation, consultation, experiment or analysis could change the choice and at what cost.

**AL527.22 — Choose deliberation strategy.** Select a proportionate method: constraint filtering, dominance, thresholding, lexicographic ordering, outranking, Pareto analysis or explicit deliberation.

**AL527.23 — Apply admissibility filtering.** Remove only alternatives that violate a proven hard constraint; preserve the reason and evidence for each exclusion.

**AL527.24 — Identify dominance relations.** Detect alternatives no worse on all comparable dimensions and better on at least one, respecting uncertainty and stakeholder scope.

**AL527.25 — Construct multi-criteria comparison.** Keep criterion values, units, direction, uncertainty, source, normalization and preference basis visible.

**AL527.26 — Preserve Pareto-incomparable options.** Do not force a unique winner where trade-offs remain unresolved or criteria are non-commensurable.

**AL527.27 — Perform sensitivity and robustness analysis.** Vary assumptions, weights, thresholds, scenario distributions and evidence confidence; identify choice reversals.

**AL527.28 — Audit framing and cognitive bias.** Check anchoring, availability, confirmation, status quo, loss framing, sunk-cost escalation, overconfidence and group conformity.

**AL527.29 — Conduct adversarial review.** Generate strongest counterargument, disconfirming evidence, omitted stakeholder and plausible failure scenario.

**AL527.30 — Compare action with inaction.** Evaluate delay, abstention, status quo and non-decision as explicit alternatives with consequences.

**AL527.31 — Select decision status.** Choose, defer, request information, escalate, abstain, reject all, or preserve multiple live alternatives.

**AL527.32 — Record decision rationale.** Store selected status, alternatives, criteria, evidence, uncertainty, trade-offs, dissent, assumptions and review triggers.

**AL527.33 — Issue decision handoff.** Pass chosen option to AL-526 for goal/plan integration and to AL-144 for separate authorization/execution provenance.

**AL527.34 — Monitor decision validity.** Track trigger conditions, new evidence, context drift, outcome indicators, expiry and reversal conditions.

**AL527.35 — Review decision outcome.** Compare observed consequences with expected consequences without confusing outcome quality with process quality.

**AL527.36 — Consolidate decision learning.** Send traceable cases, preference revisions and validated decision procedures to AL-525; never silently rewrite prior rationale.

## 17. Verification boundary

The specification is documentary. It does not claim an implemented decision engine, optimizer, preference learner, bias detector, risk engine, database, runtime integration or autonomous action capability. The 220 invariants and 72 scenarios are proposed assurance obligations; every scenario is NOT_STARTED until a future implementation and validation effort explicitly executes it.

## 18. Dependency and change governance

AL-527 depends on AL-526 and must not be merged ahead of it. It introduces no GitHub Actions/CI workflow and no SQL migration. Changes to owner boundaries require explicit cross-specification review.


## AL-528 interface — decision outcome and choice-process learning

AL-528 analyzes decision outcomes against the evidence and criteria available at decision time. AL-527 retains deliberation, alternatives, values and decision status. Outcome regret alone does not prove a decision process was irrational; lessons must distinguish process quality, evidence quality, calibration and realized outcome.


## AL-529 interface — choosing among skills and methods

AL-529 provides validated candidate skills, applicability, uncertainty and risks to AL-527. AL-527 retains deliberation and choice. A skill cannot select itself as the only option or bypass decision criteria; abstention, deferral and escalation remain admissible.


## AL-530 interface — decision among semantic alternatives

AL-530 provides alternative interpretations, formalizations, uncertainty and loss profiles to AL-527 when the choice affects a consequential conclusion. AL-527 retains deliberation and choice governance. The most convenient representation is not automatically the correct or admissible one.
