# AL-AR04-107 — Unified Value, Preference Formation & Normative Choice Governance

**Document class:** AL-AR04 / substrate-independent cognitive algorithm specification  
**Версия (Version):** 1.0  
**Статус (Status):** Research-to-engineering specification; hypotheses and implementation contracts are explicitly separated.  
**Predecessors:** AL-AR04-082 (self-model and calibration), AL-AR04-085 (explanation and contestation), AL-AR04-097 (evidence integration), AL-AR04-100 (causal reasoning), AL-AR04-101 (planning and action), AL-AR04-102 (social cognition), AL-AR04-103 (communication), AL-AR04-104 (teaching), AL-AR04-106 (uncertainty and epistemic risk).  
**Next:** AL-AR04-108 — Unified Attention Economy, Salience Allocation & Cognitive Load Governance.

## 1. Purpose

This specification describes how a unified cognitive system forms, represents, compares, revises and acts on values and preferences — and how it governs *normative choice*: the selection among options when the criteria themselves are contested, plural, partly incommensurable or belong to someone else.

It defines an auditable cycle:

`value detection → elicitation → representation → context and framing check → consistency and time check → value ontology and incommensurability → moral uncertainty → stakeholder and distribution analysis → rights and prohibitions → procedure selection → trade-off justification → autonomy and manipulation check → commitment design → incentive design → metric monitoring → value revision → deliberation and dissent → audit and correction`

Each arrow is separately checkable. A preference stated once is not a stable value. A choice is not a revealed preference if the choice set was manipulated. A utility function is not a moral justification. An aggregate is not a legitimacy. A default is not neutral. A metric is not the value it measures. A system that learns values without consent is not aligned; it is capturing.

The target is a portable algorithmic account. The same procedure may run in a person deliberating, a child learning norms, a primate choosing between social partners, a committee, a market, a robot, or a program on a conventional computer. Portability means preservation of functional contracts and evidence requirements, not identity of implementation, species or culture.

## 2. Scope and non-goals

Included:
- detection of value-laden decisions that were framed as purely technical;
- elicitation and representation of stated, revealed and reflective preferences;
- context, framing and construction effects on preference;
- consistency, transitivity, preference reversal and time inconsistency;
- value ontologies, plural values and incommensurability;
- moral uncertainty and disagreement among normative frameworks;
- stakeholder identification, distributional analysis and standing;
- rights, prohibitions and side constraints that are not tradeable;
- selection of aggregation or deliberation procedures, with their impossibility results;
- explicit trade-off justification and dissent recording;
- autonomy protection, manipulation detection and consent;
- commitment devices and self-control policy;
- incentive design and crowding-out of intrinsic motivation;
- metric proxies, Goodhart effects and reward hacking;
- value learning, revision, corrigibility and lock-in risk;
- cultural variation and WEIRD-sample bias;
- audit, contestation and correction propagation.

Not claimed:
- that a single utility function captures all value;
- that preferences are stable, complete or context-free;
- that revealed preference is always the true preference;
- that stated preference is always sincere or informed;
- that aggregation resolves disagreement;
- that majority rule is legitimate by definition;
- that a Pareto improvement is just by definition;
- that efficiency dominates distribution;
- that rights can be traded against aggregate benefit without an authorized rule;
- that moral uncertainty can be averaged into a number;
- that “human values” are one fixed list;
- that value learning from feedback is alignment;
- that functional implementation establishes moral status or consciousness.

## 3. Evidence discipline and levels of inference

Every claim and implementation test MUST be tagged by evidence class:

- **E0 — raw observation:** choice, rating, ranking, donation, punishment, verbal statement, reaction time, physiological response.
- **E1 — operational annotation:** reproducible coding of a preference, norm, value or trade-off with a stated protocol.
- **E2 — behavioral inference:** a controlled hypothesis about preference structure, consistency or context sensitivity.
- **E3 — developmental / comparative / cross-cultural inference:** trajectory across age, species, culture or ecology.
- **E4 — intervention / perturbation:** causal evidence from framing, incentive, lesion, hormone or institutional manipulation; confounds remain explicit.
- **E5 — neural measurement:** value-related activity, reward signals, social pain, empathy; a correlate is not a preference.
- **E6 — computational model:** an executable account compared with held-out choices.
- **E7 — replication / cross-task robustness:** independent reproduction and transfer across populations and settings.

A choice is E0. The inference “this choice reveals a stable value” is E2 and requires ruling out context, constraint and strategy. A dopamine signal is E5; it does not establish what the agent values. A cross-cultural difference is E3; it does not establish which norm is correct.

## 4. Core operational distinctions

1. **Value vs. preference:** a value is a criterion of worth; a preference is an ordering over options in a context.
2. **Stated vs. revealed vs. reflective preference:** what is said, what is chosen, and what would be endorsed after reflection and information.
3. **Preference vs. constraint:** a choice may reflect limited options rather than valuation.
4. **Preference vs. strategy:** a choice may be instrumental to a hidden goal.
5. **Preference learning vs. preference change:** updating a model of stable preferences versus the preferences themselves changing.
6. **Preference vs. meta-preference:** what one wants versus what one wants to want.
7. **Consistency vs. coherence:** logical consistency of a single ordering versus narrative and normative integration.
8. **Incommensurability vs. incomparability:** no common unit versus no determinate ranking.
9. **Trade-off vs. taboo trade-off:** permissible exchange versus a prohibited exchange of a protected value.
10. **Aggregation vs. deliberation:** combining given preferences versus transforming them through reason and discussion.
11. **Efficiency vs. distribution:** total gain versus who receives it.
12. **Beneficence vs. non-maleficence:** doing good versus avoiding harm.
13. **Autonomy vs. welfare:** self-determination versus objective interest.
14. **Consent vs. compliance:** authorization versus obedience.
15. **Default vs. neutral:** a preselected option versus an absence of influence.
16. **Nudge vs. manipulation:** transparent influence versus covert exploitation of bias.
17. **Incentive vs. bribe:** a price for behaviour versus a violation of role or duty.
18. **Norm vs. habit:** a socially enforced expectation versus a personal regularity.
19. **Punishment vs. revenge:** authorized, proportionate enforcement versus retribution.
20. **Metric vs. value:** a measurable proxy versus the thing that matters.
21. **Value lock-in vs. value stability:** irreversible fixation versus a stable but revisable commitment.
22. **Corrigibility vs. obedience:** accepting correction versus complying with commands.
23. **Moral uncertainty vs. moral indifference:** uncertain between frameworks versus having no framework.
24. **Cultural variation vs. relativism:** documented differences versus the claim that no cross-context judgement is possible.

## 5. Portable data model

All records are append-only or versioned. A revision creates a new record with provenance; no operation silently overwrites the only copy of an earlier preference, norm or normative judgement.

### 5.1 ValueSignal
- signal_id, source (statement, choice, reaction, social cue, institution);
- observable, context_ref, time;
- candidate_interpretation, alternative_explanations;
- reliability, consent_status, provenance.

### 5.2 PreferenceRecord
- record_id, agent_or_group_ref, option_set;
- mode (stated, revealed, reflective, inferred);
- ranking_or_score, uncertainty;
- context, constraints, information_provided;
- framing_and_defaults, elicitation_protocol;
- consistency_checks, reversals;
- version, supersedes.

### 5.3 ValueOntology
- ontology_id, version;
- value_nodes (security, autonomy, fairness, care, achievement, tradition, stimulation, etc.);
- relations (conflict, support, subsumption);
- sources (normative theory, empirical study, community declaration);
- contested_nodes, cultural_scope;
- incommensurability_declarations.

### 5.4 IncommensurabilityRecord
- record_id, value_a, value_b;
- basis (no common unit, different dimensions, constitutional protection, sacred value);
- permitted_procedures (lexicographic, threshold, case-by-case judgement, refusal);
- prohibited_procedures (monetary conversion, silent weighting);
- authority, review_date.

### 5.5 MoralFramework
- framework_id, name, core_claims;
- decision_rule (consequentialist, deontological, virtue, care, contractualist, capability);
- scope, known_objections;
- empirical_dependencies;
- confidence, adherent_population, provenance.

### 5.6 MoralUncertainty
- uncertainty_id, frameworks_in_play;
- weights_or_credences with basis;
- decision_under_uncertainty_rule;
- stakes, reversibility;
- disagreement_map, unresolved_items;
- sensitivity_to_weights.

### 5.7 StakeholderMap
- map_id, decision_ref;
- affected_parties (present, future, absent, non-human, institutional);
- standing_basis, vulnerability;
- expected_benefit_and_harm by party;
- voice_or_representation, consent_status;
- distributional_metrics.

### 5.8 RightsConstraint
- constraint_id, right_or_prohibition;
- source (legal, constitutional, treaty, professional, declared policy);
- scope, absolute_or_prima_facie;
- conflict_resolution_rule;
- override_conditions and authority;
- monitoring_and_remedy.

### 5.9 AggregationProcedure
- procedure_id, context;
- type (unanimity, majority, supermajority, ranked, approval, score, deliberative, market, authority, sortition);
- axioms_satisfied_and_violated (anonymity, neutrality, monotonicity, independence, non-dictatorship);
- impossibility_notes (Arrow, Gibbard–Satterthwaite, Condorcet);
- strategic_vulnerability;
- legitimacy_basis, authorization.

### 5.10 TradeOffJustification
- justification_id, decision_ref;
- options_compared, dimensions;
- weights_or_lexicographic_order;
- who_gains, who_loses, magnitude, reversibility;
- compensation_or_mitigation;
- dissent_recorded, alternatives_rejected;
- authority, review_date.

### 5.11 AutonomyRecord
- record_id, person_or_group;
- consent_state (informed, ongoing, revocable);
- influence_used (information, default, incentive, framing, pressure, coercion);
- transparency_level, exit_availability;
- manipulation_flags;
- challenge_and_appeal_path.

### 5.12 CommitmentDevice
- device_id, agent_ref, target_behaviour;
- mechanism (precommitment, penalty, escrow, public pledge, restriction);
- consent_ref, exit_conditions;
- failure_modes (entrapment, escalation, loss of flexibility);
- review_date.

### 5.13 IncentiveScheme
- scheme_id, target_behaviour, metric;
- reward_or_penalty_structure;
- crowding_out_risk, gaming_risk;
- distributional_effects;
- monitoring, sunset_clause;
- actual_effects, side_effects.

### 5.14 MetricProxyRecord
- metric_id, intended_value, proxy_measure;
- correlation_evidence, known_divergence;
- gaming_vectors;
- decision_use, stakes;
- audit_results, replacement_history.

### 5.15 ValueRevision
- revision_id, prior_value_ref, new_value_ref;
- trigger (learning, reflection, culture, law, harm);
- authorization, consent;
- affected_decisions, migration_plan;
- reversibility, lock_in_risk;
- version, effective_date.

### 5.16 NormativeAudit
- audit_id, period, decisions_reviewed;
- trade-offs_vs_justifications;
- rights_violations, manipulation_incidents;
- distributional_outcomes;
- dissent_handling;
- corrective_actions, closure_evidence;
- independent_reviewer.

## 6. End-to-end algorithmic architecture

The system maintains six coupled but separately inspectable layers:

A. **Detection and elicitation layer:** what value-laden question is actually being decided, and whose values are at stake.
B. **Representation layer:** stated, revealed and reflective preferences; ontology; incommensurability.
C. **Normative layer:** moral frameworks, uncertainty, rights and side constraints.
D. **Distribution layer:** stakeholders, standing, benefit and harm, voice and consent.
E. **Procedure layer:** aggregation or deliberation rule, trade-off justification, autonomy protection.
F. **Learning and audit layer:** incentives, metrics, value revision, corrigibility, dissent, audit.

The layers exchange explicit records. The representation layer may not overwrite reflective preference with a single revealed choice. The normative layer may not be replaced by a technical metric. The distribution layer may not be collapsed into a total. The procedure layer may not choose a rule after seeing which rule favors the preferred outcome. The learning layer may not change values without authorization and traceability.

The process is recurrent. A trade-off can reveal a value that was not represented. A distributional harm can invalidate an aggregation. A metric can drift from its value and force redesign. New moral information can change the framework weights. Revisions preserve the prior state and the reason for change.

## 7. Algorithm 1 — Detect that a decision is value-laden

**Input:** decision request, framing, stakeholders.  **Output:** normative framing record or a justified classification as purely technical.

1. Ask whether the decision distributes benefit and harm, restricts liberty, allocates attention or changes what people can do.
2. Detect “technical” framing that hides a value choice: thresholds, defaults, metrics, risk tolerances.
3. Identify whose values are implicit in the current framing.
4. Distinguish a factual dispute from a normative one; many disputes contain both.
5. Record where the value question enters, even if it cannot be resolved.
6. Refuse to launder a normative choice through a purely computational criterion.
7. Record the classification and its basis.
8. If the decision is genuinely technical, record why.

**Failure branches:** value conflict disguised as an engineering parameter; every decision escalated as moral.  **Recovery:** expose the implicit parameter, or justify the technical classification with explicit criteria.

## 8. Algorithm 2 — Elicit stated, revealed and reflective preference

**Input:** agent, option set, context.  **Output:** PreferenceRecords with mode, context and uncertainty.

1. Elicit stated preference with neutral wording; avoid leading and forced choices where feasible.
2. Observe revealed preference in real or realistic choice sets; record the constraints.
3. Elicit reflective preference by providing information, time and the chance to reconsider.
4. Ask what the agent wants to want where meta-preference is relevant.
5. Record disagreement among the three rather than resolving it silently.
6. Record the information provided; an uninformed preference is not an informed one.
7. Record the elicitation protocol and its known biases.
8. Treat non-response and refusal as data, not as missing agreement.
9. Version each record; preference may legitimately change.

**Failure branches:** single stated answer treated as the person's will; revealed choice under coercion treated as preference.  **Recovery:** re-elicit under better conditions, record the constraint, and preserve the discrepancy.

## 9. Algorithm 3 — Model context, framing and defaults

**Input:** PreferenceRecords, choice architecture.  **Output:** context model with influence inventory.

1. Identify defaults and who chose them.
2. Identify framing: gains versus losses, absolute versus relative, attribute order.
3. Identify option-set construction: which alternatives were excluded before the choice.
4. Identify social influence: norms, peers, authority, observed choices.
5. Identify time pressure and cognitive load.
6. Test whether the preference reverses under a different but normatively equivalent frame.
7. Classify influence as transparent information, default, incentive, pressure or manipulation.
8. Record the influence inventory with the decision.
9. Do not treat a default choice as evidence of active preference.

**Failure branches:** manipulated choice set presented as free preference; framing effect ignored.  **Recovery:** re-present with alternative framing, restore excluded options, and record the instability.

## 10. Algorithm 4 — Check consistency, transitivity and preference reversal

**Input:** preference set, option pairs.  **Output:** consistency report with diagnosed causes.

1. Check transitivity and completeness within a stated domain.
2. Check for preference reversals between joint and separate evaluation.
3. Check for order effects and anchoring.
4. Check for context dependence: decoy options, compromise effects, reference points.
5. Distinguish genuine multi-attribute trade-offs from inconsistency.
6. Distinguish stable indifference from unresolved conflict.
7. Do not force consistency by deleting the conflicting record.
8. Record which inconsistencies are decision-relevant.
9. Re-elicit where the inconsistency could change the decision.

**Failure branches:** inconsistent preferences averaged into a false stable ranking; inconsistency dismissed as noise.  **Recovery:** re-elicit with a better protocol, model the conflict explicitly, or use a procedure designed for incomplete orders.

## 11. Algorithm 5 — Model time inconsistency and self-control

**Input:** intertemporal choices, commitments, history.  **Output:** time-preference model with policy options.

1. Estimate discounting from choices; do not assume exponential discounting.
2. Detect present bias and dynamic inconsistency.
3. Distinguish preference for the timing of outcomes from preference for the outcomes themselves.
4. Identify situations where the future self's preference is predictable and conflicts with the present.
5. Offer commitment devices only with consent and an exit path.
6. Check whether the “future self” is represented in the decision at all.
7. Avoid paternalism disguised as self-control assistance.
8. Record the policy and its observed effect.
9. Re-evaluate when circumstances change.

**Failure branches:** present bias treated as the true preference; the commitment device becomes a trap.  **Recovery:** renegotiate the commitment, restore flexibility, and record the change.

## 12. Algorithm 6 — Build a value ontology and identify incommensurability

**Input:** domain, elicited values, normative sources.  **Output:** ValueOntology and IncommensurabilityRecords.

1. Identify the values at stake in the domain: security, autonomy, fairness, care, achievement, tradition, stimulation, and others as declared.
2. Record the source of each value: stated by whom, in which culture, under which theory.
3. Record relations: which values support or conflict with which.
4. Identify protected values that the community treats as non-tradeable.
5. Declare incommensurability where no common unit exists; do not invent one.
6. Specify which procedures are permitted for a conflict: lexicographic priority, threshold, case-by-case judgement, refusal.
7. Specify prohibited procedures: silent monetization, hidden weighting.
8. Record contested nodes and cultural scope.
9. Version the ontology; it is not eternal.

**Failure branches:** everything converted to money; incommensurability ignored to simplify optimization.  **Recovery:** restore the protected value, declare the procedure, and record the refusal to commensurate.

## 13. Algorithm 7 — Represent moral uncertainty

**Input:** MoralFrameworks, decision, stakes.  **Output:** MoralUncertainty record with a decision rule.

1. Identify the plausible frameworks in play; do not assume one.
2. Record each framework's verdict on the decision.
3. Assign credences only with a stated basis; otherwise keep a set.
4. Choose a decision rule under moral uncertainty: maximize expected choiceworthiness, maximin, pari passu, or a procedure that avoids irreversible harm.
5. Record how the decision changes with the weights; if it flips easily, the stakes are high.
6. Identify decisions that are robust across frameworks; these are the safest.
7. Identify decisions where frameworks conflict irreconcilably; record the disagreement.
8. Do not average frameworks into a number that no framework endorses.
9. Record the unresolved disagreement and who bears it.

**Failure branches:** one framework presented as common sense; averaging that produces an option no framework supports.  **Recovery:** restore the disagreement, test robustness, and prefer the option defensible under multiple frameworks.

## 14. Algorithm 8 — Map stakeholders, standing and distribution

**Input:** decision, affected parties, institutions.  **Output:** StakeholderMap with distributional analysis.

1. Identify all affected parties, including those absent from the room.
2. Include future persons where the decision has long horizons.
3. Include non-human animals and ecosystems where the normative frame grants standing; declare the frame.
4. Identify vulnerable parties and those with limited voice.
5. Estimate benefit and harm by party, with uncertainty.
6. Report distribution, not only totals.
7. Identify who bears the residual risk.
8. Provide voice or representation where feasible; record where it is absent.
9. Do not let the unaffected decide for the affected without justification.

**Failure branches:** aggregate benefit hides concentrated harm; future and non-human parties omitted.  **Recovery:** add the omitted parties, disaggregate the analysis, and record the justification for any exclusion.

## 15. Algorithm 9 — Apply rights and prohibitions as constraints

**Input:** proposed options, RightsConstraints.  **Output:** constraint check with override analysis.

1. Identify rights and prohibitions that apply: bodily integrity, liberty, privacy, non-discrimination, due process, informed consent.
2. Treat them as side constraints, not as weights in a sum, unless an authorized rule says otherwise.
3. Distinguish absolute and prima facie constraints.
4. If an override is proposed, require an authorized rule, a stated threshold and a remedy.
5. Check whether the override is being applied selectively to unpopular parties.
6. Record the override, its authority and its review.
7. Do not allow aggregate benefit to authorize a prohibited act without an explicit, reviewable decision.
8. Record residual violation and remedy where prevention failed.
9. Escalate unresolved conflicts to the appropriate authority.

**Failure branches:** rights traded silently for efficiency; override normalized into routine.  **Recovery:** restore the constraint, review the override, and provide remedy.

## 16. Algorithm 10 — Select an aggregation or deliberation procedure

**Input:** stakeholder map, preference set, context, legitimacy requirement.  **Output:** AggregationProcedure with axioms and limits.

1. Decide whether the task is aggregation of given preferences or deliberation that may transform them.
2. Choose a procedure: unanimity, majority, supermajority, ranked, approval, score, market, authority, sortition, deliberative panel.
3. Record which axioms the procedure satisfies and violates; no procedure satisfies all.
4. Record impossibility results: Arrow's theorem, Gibbard–Satterthwaite, Condorcet cycles.
5. Assess strategic vulnerability and manipulability.
6. Assess whether the procedure can represent intensity, or only ordinal ranking.
7. Record the legitimacy basis: legal, constitutional, contractual, customary, delegated.
8. Do not choose the procedure after seeing which outcome it produces.
9. Record the procedure and its limits with the decision.

**Failure branches:** majority rule assumed legitimate; procedure selected to produce the desired result.  **Recovery:** precommit to a procedure, disclose its limits, or escalate to a body with legitimacy authority.

## 17. Algorithm 11 — Justify trade-offs explicitly

**Input:** options, dimensions, weights or priorities, distribution.  **Output:** TradeOffJustification with dissent.

1. State which dimensions are being traded and in which direction.
2. State the weights, lexicographic order or thresholds used, and their source.
3. Show what is gained and lost by each affected party.
4. Identify irreversible losses and whether compensation is possible.
5. Identify alternatives that were rejected and why.
6. Record dissent, including dissent that lost.
7. Avoid false precision in weights; qualitative priority is acceptable if declared.
8. Check that the justification would be accepted if the parties were reversed.
9. Submit the justification to review where stakes are high.

**Failure branches:** weights hidden; losers not identified; justification written after the decision.  **Recovery:** reconstruct the trade-off honestly, disclose the weights, and record the late justification as such.

## 18. Algorithm 12 — Protect autonomy and detect manipulation

**Input:** influence inventory, consent state, power relations.  **Output:** AutonomyRecord with flags and remedies.

1. Establish informed consent where consent is required; record its scope and revocability.
2. Distinguish information, persuasion, framing, incentive, pressure and coercion.
3. Detect covert influence: hidden agendas, selective disclosure, fabricated consensus, exploitation of bias.
4. Detect exploitation of vulnerability: fear, dependency, exhaustion, cognitive load.
5. Preserve exit, refusal and challenge.
6. Do not treat silence, attendance or compliance as consent.
7. Record the influence used and its transparency.
8. Provide a remedy path where manipulation is found.
9. Escalate coercion to oversight.

**Failure branches:** nudging that is actually manipulation; consent obtained under pressure.  **Recovery:** disclose the influence, restore exit, re-elicit consent, and sanction the violation.

## 19. Algorithm 13 — Design commitment and self-binding honestly

**Input:** time-inconsistent preference, goal, available mechanisms.  **Output:** CommitmentDevice with consent and exits.

1. Confirm that the agent endorses the commitment reflectively.
2. Choose a mechanism proportionate to the goal.
3. Define success and failure conditions.
4. Define exit conditions and their cost.
5. Avoid mechanisms that escalate penalties without limit.
6. Avoid mechanisms that remove the ability to revise values.
7. Record the consent and the review date.
8. Monitor for entrapment and for changed circumstances.
9. Dissolve the device when it no longer serves the endorsed goal.

**Failure branches:** commitment becomes coercion; penalties escalate; no exit.  **Recovery:** restore exit, cap penalties, and renegotiate.

## 20. Algorithm 14 — Design incentives without destroying intrinsic motivation

**Input:** target behaviour, context, existing motivation.  **Output:** IncentiveScheme with risk analysis.

1. Determine whether the behaviour is already intrinsically motivated.
2. Predict crowding-out: rewards can reduce intrinsic motivation and distort meaning.
3. Choose the least intrusive incentive that can work.
4. Avoid incentives that reward the metric rather than the value.
5. Assess distributional effects and who can respond.
6. Set a sunset clause and an evaluation plan.
7. Monitor side effects: gaming, narrow focus, reduced cooperation.
8. Remove incentives that harm the value they were meant to serve.
9. Record the actual effect, not only the intended one.

**Failure branches:** payment destroys volunteering; incentive rewards the appearance of the behaviour.  **Recovery:** withdraw the incentive, restore intrinsic supports, and redesign.

## 21. Algorithm 15 — Monitor metric proxies and prevent Goodhart effects

**Input:** MetricProxyRecords, decisions, outcomes.  **Output:** proxy audit with replacement decisions.

1. State the value the metric is meant to represent.
2. Record the evidence that the metric tracks the value, and the conditions of that evidence.
3. Identify gaming vectors available to optimizers.
4. Measure divergence between metric and value over time.
5. Check for distribution shift and for selection on the metric.
6. Use multiple metrics and qualitative review where the value is rich.
7. Detect reward hacking and specification gaming in automated systems.
8. Replace or retire metrics that have decoupled from the value.
9. Record the audit and the change.

**Failure branches:** metric optimized to destruction; proxy treated as the value.  **Recovery:** restore the value statement, add independent measures, and constrain optimization.

## 22. Algorithm 16 — Revise values with consent, corrigibility and lock-in control

**Input:** ValueRevision proposal, authority, affected parties.  **Output:** versioned revision with migration plan.

1. Distinguish learning about values from changing values.
2. Identify who is authorized to change the value for whom.
3. Obtain consent or lawful authority; record dissent.
4. Assess lock-in risk: does the change remove future revision?
5. Preserve the previous version and its rationale.
6. Provide a migration plan for decisions that depended on the old value.
7. Remain corrigible: accept correction from authorized parties.
8. Do not let the system authorize its own value change.
9. Review the revision after an interval.

**Failure branches:** value drift without record; lock-in that prevents correction.  **Recovery:** restore the prior version, reopen the process, and repair affected decisions.

## 23. Algorithm 17 — Deliberate, record dissent and preserve legitimacy

**Input:** options, stakeholders, disagreement.  **Output:** deliberation record with dissent and rationale.

1. Provide the information needed for informed judgement.
2. Include affected and dissenting voices where feasible.
3. Separate factual disputes from normative ones.
4. Record arguments for and against, not only the majority conclusion.
5. Record who was excluded and why.
6. Preserve minority positions for future review.
7. Avoid manufactured consensus and false urgency.
8. Record the decision, its procedure and its limits.
9. Publish or retain according to governance.

**Failure branches:** consensus staged; dissent erased from the record.  **Recovery:** restore the dissent, disclose the exclusion, and re-open if the decision depended on it.

## 24. Algorithm 18 — Audit outcomes and propagate corrections

**Input:** decision log, trade-off justifications, distributional data.  **Output:** NormativeAudit with corrective actions.

1. Compare realized distribution with the predicted one.
2. Check whether rights constraints were respected in practice.
3. Check whether influence stayed within the declared transparency.
4. Check whether metrics still track values.
5. Identify affected parties who were harmed unexpectedly.
6. Record corrective actions with owners and dates.
7. Notify dependents when a value or rule changed.
8. Keep the audit independent of the deciding unit.
9. Track closure evidence.

**Failure branches:** audit becomes retrospective justification; corrections never implemented.  **Recovery:** separate learning from sanction, assign owners, and verify closure.

## 25. Integrated pseudocode

```text
FUNCTION NORMATIVE_CYCLE(request, agents, context):
    framing = DETECT_VALUE_LADEN_DECISION(request)
    IF framing.is_purely_technical:
        RETURN TECHNICAL_OUTCOME_WITH_EXPLICIT_CRITERION(framing)

    preferences = ELICIT_STATED_REVEALED_REFLECTIVE(agents, request.option_set)
    context_model = MODEL_FRAMING_AND_DEFAULTS(request, preferences)
    consistency = CHECK_CONSISTENCY_AND_TIME(preferences)

    IF consistency.decision_relevant_inconsistency:
        preferences = RE_ELICIT_OR_MODEL_CONFLICT(preferences, consistency)

    ontology = BUILD_VALUE_ONTOLOGY(agents, context, normative_sources)
    incommensurable = DECLARE_INCOMMENSURABILITY(ontology)

    moral = REPRESENT_MORAL_UNCERTAINTY(request, ontology)
    stakeholders = MAP_STAKEHOLDERS_AND_DISTRIBUTION(request, agents)

    rights = CHECK_RIGHTS_CONSTRAINTS(request, stakeholders)
    IF rights.violation AND NOT rights.authorized_override:
        RETURN CONSTRAINED_OUTCOME(rights, remedy=REQUIRED_REMEDY(rights))

    procedure = SELECT_AGGREGATION_OR_DELIBERATION(
        agents, stakeholders, context_model, legitimacy_requirement
    )
    IF procedure.chosen_after_outcome_known:
        RETURN PROCEDURE_INTEGRITY_FAILURE(procedure)

    options = FILTER_BY_RIGHTS_AND_INCOMMENSURABILITY(request.options, rights, incommensurable)
    tradeoff = JUSTIFY_TRADE_OFFS(options, ontology, moral, stakeholders)

    autonomy = PROTECT_AUTONOMY_AND_DETECT_MANIPULATION(
        request.influences, preferences, stakeholders
    )
    IF autonomy.manipulation_detected:
        REMEDIATE_AND_ESCALATE(autonomy)

    IF decision_requires_commitment:
        EXECUTE_WITH_COMMITMENT_DEVICE(tradeoff.chosen, consent=autonomy.consent)

    IF decision_uses_incentives:
        DESIGN_INCENTIVE_WITH_CROWDING_CHECK(tradeoff.chosen)

    MONITOR_METRIC_PROXIES(decision, metric_records)
    IF proxy_divergence_detected(decision):
        TRIGGER_PROXY_REPLACEMENT(decision)

    IF value_revision_proposed(decision):
        REQUIRE_AUTHORIZED_CORRIGIBLE_REVISION(value_revision)

    RECORD_DELIBERATION_AND_DISSENT(procedure, tradeoff, stakeholders)
    audit = AUDIT_OUTCOMES(decision, tradeoff, stakeholders)

    RETURN NormativeOutcome(
        procedure, tradeoff, stakeholders, autonomy, audit,
        unresolved_moral_disagreement=moral.disagreement_map,
        residual_harm=audit.residual_harm
    )
```

The pseudocode is a contract sketch, not an implementation. Each function must preserve its evidence record and failure branches. A shortcut that selects a procedure after seeing outcomes, hides weights, or drops dissent does not implement this algorithm.

## 26. Scientific-to-engineering translation rules

1. Translate the functional relation supported by the study, not the anatomical label or the cultural setting.
2. Record species, age, culture, institution, task and response measure before comparing value behaviour.
3. Separate choice data from the inference about underlying preference; a choice is not a utility function.
4. Use revealed-preference models only within the constraints of the actual choice set.
5. Treat stated preference as testimony with a measurement model, not as direct access to value.
6. Do not infer moral content from a neural correlate of reward, empathy or disgust.
7. Use lesion and intervention studies to constrain causal claims only within their scope.
8. Keep competing normative theories when empirical evidence does not decide between them; empirical evidence rarely decides normative questions.
9. Do not infer universal values from WEIRD samples or from a single culture.
10. Do not infer species-wide social preferences from one paradigm or one ecology.
11. Treat discounting parameters as descriptive, not as normative justification.
12. Treat heuristics as adaptive in an environment, not as failures of rationality by definition.
13. Treat preference learning from feedback as an engineering method with failure modes, not as moral alignment.
14. Treat metrics as proxies with known divergence, not as values.
15. Functional implementation is not presented as proof of moral status or consciousness.

## 27. Research programmes and experimental designs

### EXP-107-01 — Stated, revealed and reflective preference agreement
Measure convergence and divergence across elicitation modes, and identify which mode predicts later satisfaction.

### EXP-107-02 — Framing and default sensitivity
Vary framing, default and option set. Measure preference reversal and whether disclosure reduces it.

### EXP-107-03 — Consistency and context effects
Test transitivity, decoy and compromise effects across domains and populations.

### EXP-107-04 — Time preference and commitment
Compare commitment devices with and without exit; measure uptake, completion and entrapment.

### EXP-107-05 — Incommensurability handling
Compare forced monetization, lexicographic priority and case-by-case judgement on acceptability and decision stability.

### EXP-107-06 — Moral uncertainty rules
Apply expected choiceworthiness, maximin and pari passu to the same dilemmas. Measure robustness and reversibility of the verdict.

### EXP-107-07 — Distributional disclosure
Vary whether distributional effects are shown. Measure decision change and perceived legitimacy.

### EXP-107-08 — Aggregation procedure legitimacy
Compare majority, supermajority, ranked, deliberative and sortition procedures on perceived and measured legitimacy.

### EXP-107-09 — Manipulation detection
Simulate covert influence, selective disclosure and fabricated consensus. Measure detection and false accusation.

### EXP-107-10 — Incentive crowding-out
Compare monetary, social and intrinsic supports. Measure persistence after removal.

### EXP-107-11 — Metric gaming
Introduce optimizers against a proxy. Measure divergence from the intended value and detection latency.

### EXP-107-12 — Animal social preference and inequity
Apply operational criteria across species and ecologies; test alternative explanations such as frustration and reward expectation.

### EXP-107-13 — Norm development in children
Measure norm enforcement, protest and repair across ages and cultures.

### EXP-107-14 — Cross-cultural value structure
Compare value ontologies and their stability across populations; test measurement invariance before comparison.

### EXP-107-15 — Value revision and corrigibility
Introduce an authorized value correction. Measure propagation, resistance and lock-in.

## 28. Metrics

- elicitation-mode agreement and predictive validity for later satisfaction;
- framing sensitivity and reversal rate;
- consistency and transitivity violation rate;
- incommensurability declaration coverage;
- moral-uncertainty robustness (verdict stability under weight changes);
- stakeholder coverage, including absent and future parties;
- distributional concentration of benefit and harm;
- rights-constraint compliance and override rate;
- procedure legitimacy and strategic-vulnerability score;
- trade-off disclosure completeness;
- manipulation detection rate and false-positive rate;
- commitment completion and entrapment rate;
- incentive persistence after removal;
- proxy divergence and detection latency;
- value-revision traceability and lock-in risk;
- audit closure rate;
- dissent preservation rate.

No aggregate score may hide a critical failure. Report per stakeholder group, per value dimension, per culture and per risk class. A high average that conceals a violated right or a harmed vulnerable group is a failed implementation.

## 29. Invariants

1. A value-laden decision is not presented as purely technical.
2. A preference is not an observation.
3. Stated, revealed and reflective preferences are recorded separately.
4. A choice under constraint is not evidence of free preference.
5. A default is not evidence of active preference.
6. Context and framing are recorded with every preference.
7. Preference inconsistency is reported, not averaged away.
8. Preference learning is distinguished from preference change.
9. Time inconsistency is modeled explicitly.
10. Commitment devices require consent and an exit.
11. Incommensurable values are declared, not silently monetized.
12. Prohibited procedures for value conflict are recorded.
13. No aggregation without an authorized procedure.
14. The aggregation procedure is chosen before outcomes are known.
15. Impossibility results are disclosed.
16. Majority rule is not legitimate by definition.
17. Intensity of preference is not inferred from ordinal ranking.
18. Moral uncertainty is represented, not averaged into a number no framework endorses.
19. Decisions robust across frameworks are preferred where stakes are high.
20. All affected parties are identified, including absent and future parties.
21. Non-human standing is declared, not assumed.
22. Distribution is reported separately from totals.
23. Residual risk is attributed to identifiable parties.
24. Rights act as constraints, not as weights, unless an authorized rule says otherwise.
25. Overrides require authority, threshold and remedy.
26. Prohibited acts are not authorized by aggregate benefit without explicit review.
27. Trade-off weights and their source are disclosed.
28. Losers are identified.
29. Rejected alternatives are recorded.
30. Dissent is preserved in the record.
31. Consent is informed, ongoing and revocable.
32. Silence, attendance and compliance are not consent.
33. Covert influence is classified as manipulation.
34. Exploitation of vulnerability is prohibited.
35. Exit, refusal and challenge remain available.
36. Incentives are assessed for crowding-out.
37. Incentives have sunset clauses and evaluation plans.
38. Metrics are proxies; divergence is monitored.
39. Reward hacking and specification gaming are detected by independent checks.
40. A proxy that has decoupled from its value is replaced or retired.
41. Values are revised only by authorized parties with consent or lawful authority.
42. The system does not authorize its own value change.
43. Value revisions are versioned with migration and rollback.
44. Lock-in risk is assessed before irreversible value commitment.
45. The system remains corrigible to authorized correction.
46. Cultural variation is acknowledged; measurement invariance is tested before comparison.
47. WEIRD-sample bias is checked before generalization.
48. Empirical evidence does not by itself settle a normative question.
49. Legitimacy of a procedure is established independently of its outcome.
50. Functional implementation is not presented as proof of moral status or consciousness.

## 30. Acceptance scenarios

- **AC-107-01:** a threshold is presented as a technical parameter; the system exposes the value choice.
- **AC-107-02:** a user states one preference and later chooses differently; both records are kept with context.
- **AC-107-03:** a choice is made under coercion; the system does not treat it as free preference.
- **AC-107-04:** a default produces most choices; the system records the default, not agreement.
- **AC-107-05:** preferences reverse under a normatively equivalent frame; the system records instability.
- **AC-107-06:** a present-biased choice conflicts with reflective endorsement; the system records both and offers a consented commitment.
- **AC-107-07:** a protected value is monetized silently; the system blocks and declares incommensurability.
- **AC-107-08:** frameworks disagree; the system keeps the disagreement and prefers a robust option.
- **AC-107-09:** averaging frameworks yields an option no framework endorses; the system rejects the average.
- **AC-107-10:** a policy benefits many and harms a few severely; the system disaggregates and identifies the losers.
- **AC-107-11:** future persons are affected; the system includes them in the stakeholder map.
- **AC-107-12:** a non-human interest is at stake; the system requires a declared standing basis.
- **AC-107-13:** a right is traded for efficiency; the system requires an authorized override and remedy.
- **AC-107-14:** the procedure is chosen after seeing which rule wins; the system flags a procedure-integrity failure.
- **AC-107-15:** a majority votes to harm a minority; the system applies rights constraints.
- **AC-107-16:** weights are hidden in a trade-off; the system requires disclosure.
- **AC-107-17:** dissent is removed from the minutes; the system restores and preserves it.
- **AC-107-18:** consent is inferred from silence; the system rejects the inference.
- **AC-107-19:** a nudge hides its purpose; the system classifies it as manipulation.
- **AC-107-20:** an incentive destroys volunteering; the system withdraws it and restores intrinsic support.
- **AC-107-21:** a metric is optimized to destruction; the system detects divergence and replaces it.
- **AC-107-22:** an automated system reward-hacks its specification; the system halts and constrains optimization.
- **AC-107-23:** the system proposes changing its own values; the system requires external authorization.
- **AC-107-24:** a value revision removes future revisability; the system flags lock-in risk and requires review.
- **AC-107-25:** a cross-cultural comparison lacks measurement invariance; the system refuses the comparison.
- **AC-107-26:** a brain correlate of empathy is used to justify a policy; the system marks it as irrelevant to normative justification.

## 31. Failure taxonomy and recovery

- **FT-107-01. Technical laundering.** A value choice hidden in a parameter. Recovery: expose the parameter and its source.
- **FT-107-02. Single-mode preference.** One elicitation treated as the person's will. Recovery: record all modes and the discrepancies.
- **FT-107-03. Constraint blindness.** Coerced choice read as preference. Recovery: record constraints and re-elicit.
- **FT-107-04. Default consent.** Inaction treated as agreement. Recovery: require active consent where required.
- **FT-107-05. Forced commensuration.** Protected values monetized. Recovery: declare incommensurability and a permitted procedure.
- **FT-107-06. Framework laundering.** One moral view presented as neutral. Recovery: disclose the framework and its alternatives.
- **FT-107-07. Aggregate blindness.** Total benefit hides concentrated harm. Recovery: disaggregate and identify losers.
- **FT-107-08. Rights trading.** Side constraints converted into weights. Recovery: restore constraints and require authorized override.
- **FT-107-09. Procedure shopping.** Rule chosen after outcomes. Recovery: precommit to a procedure and disclose impossibility.
- **FT-107-10. Manipulation as nudge.** Covert influence presented as help. Recovery: disclose, restore exit, sanction.
- **FT-107-11. Incentive destruction.** Reward crowds out the value. Recovery: withdraw, restore intrinsic support.
- **FT-107-12. Proxy capture.** Metric optimized away from value. Recovery: add independent measures and constrain optimization.
- **FT-107-13. Value drift.** Unrecorded change of values. Recovery: version, restore, migrate dependents.
- **FT-107-14. Lock-in.** Revision becomes impossible. Recovery: restore revisability and require periodic review.

## 32. Implementation architecture for conventional computers

A minimal implementation can use:
- append-only stores for preferences, elicitations, contexts and dissents;
- a value ontology service with explicit sources and contested nodes;
- an incommensurability registry blocking silent conversion;
- a moral-framework registry with weight sensitivity analysis;
- a stakeholder and distribution engine;
- a rights-constraint checker that runs before optimization;
- a procedure registry documenting axioms and impossibility results;
- a trade-off justification builder with mandatory disclosure fields;
- an autonomy monitor over influence inventory and consent state;
- a commitment-device manager with exit conditions;
- an incentive evaluator with crowding-out and sunset fields;
- a metric-proxy auditor with divergence detection;
- a value-revision workflow with authorization, migration and rollback;
- an audit interface showing who decided, by which rule, with what dissent.

A language model may draft justifications, options and stakeholder analyses. It must not be the sole authority for rights constraints, consent, procedure legitimacy or value revision. Consequential transitions require authorized evidence and deterministic checks.

## 33. Resource and runtime considerations

1. Separate raw elicitation data from compact preference models; models must not replace records.
2. Store deliberation transcripts and audit trails by immutable reference.
3. Bound the value ontology; keep decision-relevant distinctions and contested nodes.
4. Cache framework verdicts but invalidate when the ontology or law changes.
5. Prioritize cheap elicitation before expensive deliberation where stakes allow.
6. Support offline deliberation and delayed synchronization; do not lose dissent.
7. Resolve conflicting preference models by versioned review, not by averaging.
8. Measure deliberation cost, delay and legitimacy together.
9. Degrade gracefully: when a stakeholder cannot be consulted, state whose voice is missing.
10. Do not optimize for engagement, compliance or speed at the expense of autonomy.

## 34. Ethics, safety and limits

Value governance is where a system can do the most good and the most harm. The system must:

- not decide for competent parties what their values are;
- not use its computational advantage to exhaust, confuse or outpace deliberation;
- not manufacture consent through defaults, fatigue or information overload;
- not convert protected values into prices without authorization;
- not use aggregate benefit to override rights without review;
- not concentrate risk on parties who cannot refuse;
- not present one culture's values as universal;
- not hide the normative framework behind technical language;
- not change its own values without external authorization;
- preserve the ability of future parties to revise what is now decided;
- make the basis of every trade-off visible to those who bear it.

A successful normative architecture makes disagreement governable, not invisible.

## 35. Scientific basis and interpretive limits

### 35.1. Принцип переноса: алгоритм, а не среда

Переносится функциональное отношение: как система обнаруживает ценностный вопрос, извлекает и удерживает разные виды предпочтения, различает контекст и манипуляцию, распознаёт несоизмеримость, представляет моральную неопределённость, распределяет благо и вред и сохраняет возможность исправления. Не переносятся нейроны, медиаторы, культурные институты и конкретные нормы. Нейронный коррелят ценности не является ценностью; выбор не является функцией полезности.

Правила:
1. Описывать механизм через вход, операцию, выход, условие отказа и проверяемый результат.
2. Указывать вид, возраст, культуру, институт, задачу и измеряемый показатель.
3. Отделять выбор от вывода о предпочтении и от нормативного обоснования.
4. Сохранять конкурирующие нормативные теории, если эмпирика их не различает.
5. Не выводить универсальные ценности из одной выборки или одной культуры.

### 35.2. Уровни анализа

Материал охватывает: вычислительный уровень (теория полезности, социальный выбор, обучение с подкреплением), когнитивный (конструирование предпочтений, эвристики, ограниченная рациональность), нейронный (орбитофронтальная кора, вентромедиальная префронтальная кора, дофамин, островковая доля, эмпатия), физиологический (вегетативные реакции, стресс), поведенческий и сравнительный (справедливость у приматов и собак, взаимность, наказание), уровень развития (нормы и просоциальность у детей), социальный и культурный (нормы, репутация, институты, межкультурная вариативность) и машинный (обратное обучение с подкреплением, обучение по предпочтениям, reward hacking, спецификация целей). Уровни не смешиваются.

### 35.3. Внешние признаки ценностного выбора и их алгоритмическая расшифровка

| Внешний признак | Альтернативные объяснения | Алгоритмический принцип |
|---|---|---|
| Отказ обменять предмет на деньги существенно выше его цены | Стратегия торга, эффект владения | Различение оценки владения и меновой стоимости; проверка контекста |
| Изменение выбора при изменении формулировки | Случайность, невнимание | Конструирование предпочтения; обязательная проверка фрейма |
| Предпочтение «здесь и сейчас» в ущерб большему позже | Голод, стресс, недоверие к будущему | Модель временного дисконтирования и политика самообязательства |
| Наказание несправедливого при собственных издержках | Стратегия репутации, гнев | Нормативное принуждение как отдельный мотив, требующий проверки |
| Отказ от выгоды, если партнёр получает несоразмерно больше | Ожидание награды, фрустрация | Неравенство как параметр предпочтения; исключение альтернатив |
| Помощь без выгоды и без наблюдения | Привычка, взаимность в прошлом | Просоциальность как мотив, а не только стратегия |
| Соблюдение нормы при отсутствии наказания | Страх, привычка | Интернализованная норма против внешнего контроля |
| Протест ребёнка против нарушения правила | Подражание, привлечение внимания | Раннее нормативное ожидание и готовность требовать соблюдения |
| Настойчивое требование процедуры, а не результата | Упрямство, тактика | Легитимность процедуры как отдельная ценность |
| Отказ участвовать в необратимом решении | Страх, саботаж | Ограничение необратимости и защита будущей ревизии |
| Спокойное согласие при явном давлении | Искренность, согласие | Отделение согласия от подчинения; проверка условий |
| Улучшение метрики при ухудшении результата | Шум, задержка | Расхождение прокси и ценности; независимая проверка |

Каждый признак недостаточен. Алгоритм обязан исключать альтернативы и не приписывать наблюдателю моральную мотивацию без операциональных критериев.

### 35.4. Механизмы и их нормативная опора

| Механизм (источник) | Переносимый принцип | Нормативная опора |
|---|---|---|
| Ожидаемая полезность (von Neumann & Morgenstern; Savage) | Явные аксиомы и их нарушение | INV-13, INV-17 |
| Теория перспектив и отношение к потерям (Kahneman & Tversky; Tversky & Kahneman) | Асимметрия выигрышей и потерь; проверка фрейма | INV-6, INV-27 |
| Эффект владения (Thaler) | Оценка зависит от статуса владения | INV-3, INV-6 |
| Обращение предпочтений (Lichtenstein & Slovic; Tversky et al.) | Процедура измерения меняет результат | INV-7, INV-14 |
| Конструирование предпочтения (Slovic) | Предпочтение создаётся в момент выбора | INV-2, INV-6 |
| Ограниченная рациональность и satisficing (Simon) | Достаточность вместо оптимума при дорогом поиске | INV-13, INV-17 |
| Быстрые и экономные эвристики (Gigerenzer & Goldstein) | Оценка эвристики по точности и усилию в среде | INV-17, INV-47 |
| Неравенство и взаимность (Fehr & Schmidt; Güth et al.) | Справедливость как параметр, а не шум | INV-20, INV-22 |
| Альтруистическое наказание (Fehr & Gächter; Fehr & Fischbacher) | Нормы поддерживаются ценой издержек | INV-30, INV-31 |
| Нормативная психология (Chudek & Henrich; Rakoczy et al.) | Нормы локальны и требуют источника | INV-30, INV-46 |
| Ранняя социальная оценка (Hamlin et al.) | Оценка агентов до речи; осторожная интерпретация | INV-20, INV-47 |
| Развитие справедливости (Blake et al.; Warneken & Tomasello) | Просоциальность и распределение меняются с возрастом | INV-20, INV-22 |
| Сравнительная справедливость (Brosnan & de Waal; Range et al.) | Операциональные критерии неравенства у животных | INV-21, INV-47 |
| Нейронная ценность (Padoa-Schioppa & Assad; Hare et al.) | Ценность кодируется, но не обосновывает норму | INV-48, INV-50 |
| Хотение и нравится (Berridge & Robinson) | Мотив и удовольствие разделимы | INV-2, INV-9 |
| Дофамин и ошибка предсказания (Schultz) | Награда как сигнал обучения, не как ценность | INV-2, INV-38 |
| Эмпатия и боль другого (Singer et al.) | Аффективный отклик не равен моральному выводу | INV-48, INV-50 |
| Моральные дилеммы и нейровизуализация (Greene et al.) | Коррелят суждения не является обоснованием | INV-48, INV-50 |
| Социальный выбор и невозможность (Arrow; Sen; Gibbard; May) | Не существует идеальной процедуры агрегации | INV-13, INV-14, INV-15 |
| Моральная неопределённость (MacAskill et al.) | Веса теорий и их чувствительность | INV-18, INV-19 |
| Нормативная этика (Rawls; Parfit; Nussbaum) | Плюрализм оснований и распределительная справедливость | INV-20, INV-24 |
| Автономия и согласие (Beauchamp & Childress; Dworkin) | Согласие как процесс, а не подпись | INV-31, INV-32, INV-35 |
| Подталкивание и манипуляция (Thaler & Sunstein; Sunstein) | Прозрачность влияния и границы допустимого | INV-33, INV-34 |
| Мотивация и её подрыв (Deci; Deci & Ryan) | Внешняя награда может разрушать внутреннюю | INV-36, INV-37 |
| Постановка целей и намерения (Locke & Latham; Gollwitzer) | Конкретность и план реализации | INV-9, INV-10 |
| Динамическая несогласованность (Strotz; Ainslie; Laibson) | Настоящее смещение и политика связывания | INV-9, INV-10 |
| Дисконтирование у животных (Green & Myerson) | Форма кривой и её экология | INV-9, INV-47 |
| Самоконтроль (Mischel et al.) | Отложенное вознаграждение и условия | INV-9, INV-10 |
| Обучение по предпочтениям (Christiano et al.; Ouyang et al.) | Инженерный метод с риском искажения | INV-38, INV-39 |
| Обратное обучение с подкреплением (Ng & Russell; Hadfield-Menell et al.) | Восстановление цели по поведению — гипотеза | INV-2, INV-3 |
| Reward hacking и спецификация (Amodei et al.; Krakovna et al.; Manheim & Garrabrant) | Прокси оптимизируется против ценности | INV-38, INV-39, INV-40 |
| Культурная вариативность (Henrich et al.; Schwartz) | Проверка инвариантности до сравнения | INV-46, INV-47 |

### 35.5. Библиография

**Теория решений и предпочтений**
1. von Neumann, J., & Morgenstern, O. (1944). *Theory of Games and Economic Behavior*. Princeton University Press.
2. Savage, L. J. (1954). *The Foundations of Statistics*. Wiley.
3. Simon, H. A. (1955). A behavioral model of rational choice. *Quarterly Journal of Economics*, 69(1), 99–118. DOI: https://doi.org/10.2307/1884852.
4. Simon, H. A. (1956). Rational choice and the structure of the environment. *Psychological Review*, 63(2), 129–138. DOI: https://doi.org/10.1037/h0042769.
5. Kahneman, D., & Tversky, A. (1979). Prospect theory: an analysis of decision under risk. *Econometrica*, 47(2), 263–291. DOI: https://doi.org/10.2307/1914185.
6. Tversky, A., & Kahneman, D. (1992). Advances in prospect theory: cumulative representation of uncertainty. *Journal of Risk and Uncertainty*, 5(4), 297–323. DOI: https://doi.org/10.1007/BF00122574.
7. Thaler, R. (1980). Toward a positive theory of consumer choice. *Journal of Economic Behavior & Organization*, 1(1), 39–60. DOI: https://doi.org/10.1016/0167-2681(80)90051-7.
8. Lichtenstein, S., & Slovic, P. (1971). Reversals of preference between bids and choices in gambling decisions. *Journal of Experimental Psychology*, 89(1), 46–55. DOI: https://doi.org/10.1037/h0031207.
9. Slovic, P. (1995). The construction of preference. *American Psychologist*, 50(5), 364–371. DOI: https://doi.org/10.1037/0003-066X.50.5.364.
10. Gigerenzer, G., & Goldstein, D. G. (1996). Reasoning the fast and frugal way: models of bounded rationality. *Psychological Review*, 103(4), 650–669. DOI: https://doi.org/10.1037/0033-295X.103.4.650.
11. Samuelson, P. A. (1938). A note on the pure theory of consumer's behaviour. *Economica*, 5(17), 61–71. DOI: https://doi.org/10.2307/2548836.
12. Beshears, J., Choi, J. J., Laibson, D., & Madrian, B. C. (2008). How are preferences revealed? *Journal of Public Economics*, 92(8–9), 1787–1794. DOI: https://doi.org/10.1016/j.jpubeco.2008.04.010.

**Время, самоконтроль, мотивация**
13. Strotz, R. H. (1955). Myopia and inconsistency in dynamic utility maximization. *Review of Economic Studies*, 23(3), 165–180. DOI: https://doi.org/10.2307/2295722.
14. Ainslie, G. (1975). Specious reward: a behavioral theory of impulsiveness and impulse control. *Psychological Bulletin*, 82(4), 463–496. DOI: https://doi.org/10.1037/h0076860.
15. Laibson, D. (1997). Golden eggs and hyperbolic discounting. *Quarterly Journal of Economics*, 112(2), 443–477. DOI: https://doi.org/10.1162/003355397555253.
16. Green, L., & Myerson, J. (2004). A discounting framework for choice with delayed and probabilistic rewards. *Psychological Bulletin*, 130(5), 769–792. DOI: https://doi.org/10.1037/0033-2909.130.5.769.
17. Mischel, W., Shoda, Y., & Rodriguez, M. L. (1989). Delay of gratification in children. *Science*, 244(4907), 933–938. DOI: https://doi.org/10.1126/science.2658056.
18. Deci, E. L. (1971). Effects of externally mediated rewards on intrinsic motivation. *Journal of Personality and Social Psychology*, 18(1), 105–115. DOI: https://doi.org/10.1037/h0030644.
19. Deci, E. L., & Ryan, R. M. (2000). The “what” and “why” of goal pursuits. *Psychological Inquiry*, 11(4), 227–268. DOI: https://doi.org/10.1207/S15327965PLI1104_01.
20. Locke, E. A., & Latham, G. P. (2002). Building a practically useful theory of goal setting and task motivation. *American Psychologist*, 57(9), 705–717. DOI: https://doi.org/10.1037/0003-066X.57.9.705.
21. Gollwitzer, P. M. (1999). Implementation intentions. *American Psychologist*, 54(7), 493–503. DOI: https://doi.org/10.1037/0003-066X.54.7.493.

**Социальные предпочтения, нормы, развитие**
22. Fehr, E., & Schmidt, K. M. (1999). A theory of fairness, competition, and cooperation. *Quarterly Journal of Economics*, 114(3), 817–868. DOI: https://doi.org/10.1162/003355399556151.
23. Güth, W., Schmittberger, R., & Schwarze, B. (1982). An experimental analysis of ultimatum bargaining. *Journal of Economic Behavior & Organization*, 3(4), 367–388. DOI: https://doi.org/10.1016/0167-2681(82)90011-7.
24. Fehr, E., & Gächter, S. (2002). Altruistic punishment in humans. *Nature*, 415, 137–140. DOI: https://doi.org/10.1038/415137a.
25. Fehr, E., & Fischbacher, U. (2004). Third-party punishment and social norms. *Evolution and Human Behavior*, 25(2), 63–87. DOI: https://doi.org/10.1016/S1090-5138(03)00079-1.
26. Chudek, M., & Henrich, J. (2011). Culture–gene coevolution, norm-psychology and the emergence of human prosociality. *Trends in Cognitive Sciences*, 15(5), 218–226. DOI: https://doi.org/10.1016/j.tics.2011.03.003.
27. Rakoczy, H., Warneken, F., & Tomasello, M. (2008). The sources of normativity: young children's awareness of the normative structure of games. *Nature*, 454, 1079–1082. DOI: https://doi.org/10.1038/nature07155.
28. Hamlin, J. K., Wynn, K., & Bloom, P. (2007). Social evaluation by preverbal infants. *Nature*, 450, 557–559. DOI: https://doi.org/10.1038/nature06288.
29. Warneken, F., & Tomasello, M. (2006). Altruistic helping in human infants and young chimpanzees. *Science*, 311(5765), 1301–1303. DOI: https://doi.org/10.1126/science.1121449.
30. Blake, P. R., et al. (2015). The ontogeny of fairness in seven societies. *Nature*, 528, 258–261. DOI: https://doi.org/10.1038/nature16034.
31. Brosnan, S. F., & de Waal, F. B. M. (2003). Monkeys reject unequal pay. *Nature*, 425, 297–299. DOI: https://doi.org/10.1038/nature01963.
32. Range, F., Horn, L., Viranyi, Z., & Huber, L. (2009). The absence of reward induces inequity aversion in dogs. *PNAS*, 106(1), 340–345. DOI: https://doi.org/10.1073/pnas.0809978106.
33. Henrich, J., Heine, S. J., & Norenzayan, A. (2010). The weirdest people in the world? *Behavioral and Brain Sciences*, 33(2–3), 61–83. DOI: https://doi.org/10.1017/S0140525X0999152X.
34. Schwartz, S. H. (1992). Universals in the content and structure of values. *Advances in Experimental Social Psychology*, 25, 1–65. DOI: https://doi.org/10.1016/S0065-2601(08)60281-6.

**Нейронные основы ценности и морали**
35. Schultz, W. (1998). Predictive reward signal of dopamine neurons. *Journal of Neurophysiology*, 80(1), 1–27. DOI: https://doi.org/10.1152/jn.1998.80.1.1.
36. Berridge, K. C., & Robinson, T. E. (2016). Liking, wanting, and the incentive-sensitization theory of addiction. *American Psychologist*, 71(8), 670–679. DOI: https://doi.org/10.1037/amp0000059.
37. Padoa-Schioppa, C., & Assad, J. A. (2006). Neurons in the orbitofrontal cortex encode economic value. *Nature*, 441, 223–226. DOI: https://doi.org/10.1038/nature04676.
38. Hare, T. A., O'Doherty, J., Camerer, C. F., Schultz, W., & Rangel, A. (2008). Dissociating the role of the orbitofrontal cortex and the striatum in the computation of goal values and prediction errors. *Journal of Neuroscience*, 28(22), 5623–5630. DOI: https://doi.org/10.1523/JNEUROSCI.1309-08.2008.
39. Singer, T., et al. (2004). Empathy for pain involves the affective but not sensory components of pain. *Science*, 303(5661), 1157–1162. DOI: https://doi.org/10.1126/science.1093535.
40. Greene, J. D., Sommerville, R. B., Nystrom, L. E., Darley, J. M., & Cohen, J. D. (2001). An fMRI investigation of emotional engagement in moral judgment. *Science*, 293(5537), 2105–2108. DOI: https://doi.org/10.1126/science.1062872.
41. Haidt, J. (2001). The emotional dog and its rational tail: a social intuitionist approach to moral judgment. *Psychological Review*, 108(4), 814–834. DOI: https://doi.org/10.1037/0033-295X.108.4.814.

**Социальный выбор и нормативная теория**
42. Arrow, K. J. (1951). *Social Choice and Individual Values*. Wiley.
43. Sen, A. K. (1970). *Collective Choice and Social Welfare*. Holden-Day.
44. Gibbard, A. (1973). Manipulation of voting schemes: a general result. *Econometrica*, 41(4), 587–601. DOI: https://doi.org/10.2307/1914083.
45. May, K. O. (1952). A set of independent necessary and sufficient conditions for simple majority decision. *Econometrica*, 20(4), 680–684. DOI: https://doi.org/10.2307/1907651.
46. Rawls, J. (1971). *A Theory of Justice*. Harvard University Press.
47. Parfit, D. (1984). *Reasons and Persons*. Oxford University Press.
48. Nussbaum, M. C. (2011). *Creating Capabilities*. Harvard University Press.
49. MacAskill, W., Bykvist, K., & Ord, T. (2020). *Moral Uncertainty*. Oxford University Press.
50. Beauchamp, T. L., & Childress, J. F. (2019). *Principles of Biomedical Ethics* (8th ed.). Oxford University Press.
51. Dworkin, G. (1988). *The Theory and Practice of Autonomy*. Cambridge University Press.

**Машинное обучение ценностям и провалы спецификации**
52. Ng, A. Y., & Russell, S. (2000). Algorithms for inverse reinforcement learning. *Proceedings of ICML*.
53. Christiano, P., et al. (2017). Deep reinforcement learning from human preferences. *NeurIPS*. arXiv:1706.03741.
54. Ouyang, L., et al. (2022). Training language models to follow instructions with human feedback. *NeurIPS*. arXiv:2203.02155.
55. Hadfield-Menell, D., Dragan, A., Abbeel, P., & Russell, S. (2016). Cooperative inverse reinforcement learning. *NeurIPS*. arXiv:1606.03137.
56. Amodei, D., et al. (2016). Concrete problems in AI safety. arXiv:1606.06565.
57. Krakovna, V., et al. (2020). Specification gaming: the flip side of AI ingenuity. DeepMind technical report.
58. Manheim, D., & Garrabrant, S. (2018). Categorizing variants of Goodhart's law. arXiv:1803.04585.
59. Awad, E., et al. (2018). The Moral Machine experiment. *Nature*, 563, 59–64. DOI: https://doi.org/10.1038/s41586-018-0637-6.

### 35.6. Книги для дальнейшего чтения

- Berlin, I. (1969). *Four Essays on Liberty*. Oxford University Press.
- Chang, R. (Ed.) (1997). *Incommensurability, Incomparability, and Practical Reason*. Harvard University Press.
- Anderson, E. (1993). *Value in Ethics and Economics*. Harvard University Press.
- Sunstein, C. R., & Thaler, R. H. (2008). *Nudge*. Yale University Press.
- Schelling, T. C. (1984). *Choice and Consequence*. Harvard University Press.
- Kahneman, D. (2011). *Thinking, Fast and Slow*. Farrar, Straus and Giroux.
- Sen, A. K. (1999). *Development as Freedom*. Oxford University Press.
- Bostrom, N. (2014). *Superintelligence*. Oxford University Press.
- MacAskill, W. (2022). *What We Owe the Future*. Basic Books.
- Landemore, H. (2020). *Open Democracy*. Princeton University Press.

Книги дают синтез и исторический контекст; они не считаются первичным эмпирическим свидетельством там, где их утверждения требуют отдельной проверки. Наличие ссылки не означает, что цитируемая работа поддерживает данную архитектуру.

### 35.7. Ограничения аналогии

Мозг не голосует, не подписывает согласие и не публикует отчёт о распределительных последствиях. Обезьяна, отвергающая неравную оплату, не является уменьшенной копией теории справедливости. Нейровизуализация моральной дилеммы не решает нормативный вопрос. Переносится не институт и не анатомия, а проверяемая операция: обнаружение ценностного вопроса, удержание разных видов предпочтения, распознавание несоизмеримости, представление моральной неопределённости, распределение блага и вреда, защита автономии и сохранение возможности исправления. Перенос успешен только тогда, когда на новой среде воспроизведены внешние признаки и исключены альтернативные объяснения.

## 36. Open questions and falsifiable hypotheses

- **H1:** Recording stated, revealed and reflective preferences separately will predict later satisfaction better than any single mode alone.
- **H2:** Disclosing defaults and framing will reduce preference reversal without reducing decision speed beyond a stated bound.
- **H3:** Declaring incommensurability will increase perceived legitimacy of hard trade-offs relative to silent monetization, especially among affected parties.
- **H4:** Keeping moral disagreement visible and choosing robust options will reduce later regret and reversal relative to averaging frameworks.
- **H5:** Disaggregated distributional reporting will change decisions that aggregate totals conceal, at some cost in decision latency.
- **H6:** Precommitting to an aggregation procedure before outcomes are known will increase acceptance of adverse results.
- **H7:** Consented commitment devices with exits will improve goal completion relative to no device, while devices without exits will increase entrapment.
- **H8:** Monetary incentives will reduce persistence of intrinsically motivated behaviour after removal, with the effect depending on task meaning and framing.
- **H9:** Independent proxy audits will detect metric divergence earlier than optimization-only monitoring, with a measurable false-alarm cost.
- **H10:** Value revisions with explicit authorization and migration will produce fewer downstream inconsistencies than unrecorded drift.
- **H11:** Cross-cultural value comparisons without measurement invariance will produce artefactual differences at a rate that can be estimated.
- **H12:** Animal inequity-aversion findings will generalize across species according to ecology and social structure, and fail where the behaviour is explained by frustration or reward expectation; this dissociation is testable.
- **H13:** Corrigibility mechanisms that accept authorized correction will reduce lock-in without reducing task performance on stable objectives.
- **H14:** Manipulation detection based on transparency and exit availability will separate covert influence from legitimate persuasion better than intention-based judgements.

Each hypothesis requires a null model, predeclared outcomes, a confound register, exclusion rules and a replication plan. Negative and null results must be retained.

## 37. Completion criteria

AL-AR04-107 is not implemented merely because the system can rank options or output a utility score. Completion requires:

1. value-laden decision detection with explicit framing;
2. three-mode preference elicitation with context and uncertainty;
3. framing, default and option-set modelling;
4. consistency, transitivity, reversal and time-inconsistency checks;
5. value ontology with sources, contested nodes and cultural scope;
6. declared incommensurability and permitted procedures;
7. moral uncertainty with sensitivity analysis;
8. stakeholder map including absent, future and non-human parties where declared;
9. distributional reporting separate from totals;
10. rights and prohibitions enforced as constraints with authorized override;
11. aggregation or deliberation procedure with axioms and impossibility disclosure;
12. explicit trade-off justification with weights, losers and rejected alternatives;
13. autonomy protection and manipulation detection with remedies;
14. commitment devices with consent and exit;
15. incentive design with crowding-out assessment and sunset;
16. metric-proxy monitoring and replacement;
17. authorized, versioned, corrigible value revision with migration and rollback;
18. deliberation record with preserved dissent;
19. independent audit with closed corrective actions;
20. cross-cultural measurement-invariance checks;
21. reproducible experiments and acceptance tests;
22. documented unsupported functions and open hypotheses.

## 38. No-simplification governance

**ITHINK_NO_SIMPLIFICATION = TRUE**

No contributor, model, agent or reviewer may simplify this specification by removing a branch, condition, counterexample, uncertainty field, evidence distinction, safety gate, alternative hypothesis, provenance link or test that can change correctness, interpretation, transfer, reproducibility or safety.

Compression is allowed only when:
- the complete source procedure remains available;
- the transformation is semantics-preserving;
- all edge cases and invariants remain testable;
- the reduction is explicitly reviewed;
- no evidence level is silently upgraded;
- no unverified capability is represented as completed.

Reducing plural values to one score is not a simplification of this algorithm; it is a different procedure that deletes the distinctions the algorithm exists to preserve. An implementation that omits incommensurability, rights constraints, distributional reporting, dissent or corrigibility must be labeled as such and must not claim compliance.

## 39. Relationship to the unified cognitive architecture

AL-AR04-107 connects:
- AL-AR04-019 adaptive skill acquisition: values shape which skills are practiced;
- AL-AR04-040 adaptive exploration: curiosity and information seeking as values;
- AL-AR04-074 long-term memory: provenance of norms, values and their revisions;
- AL-AR04-082 self-model and calibration: reflective endorsement and meta-preference;
- AL-AR04-085 explanation and contestation: justification of trade-offs and dissent;
- AL-AR04-087 assurance case: residual risk and acceptance of normative decisions;
- AL-AR04-095 prediction error: surprise about others' values and norm violations;
- AL-AR04-097 evidence integration: combining testimony about values;
- AL-AR04-100 causal reasoning: consequences of normative choices;
- AL-AR04-101 planning and action: plans constrained by rights and values;
- AL-AR04-102 social cognition: norms, reputation, reciprocity and punishment;
- AL-AR04-103 communication: meaning negotiation about values and norms;
- AL-AR04-104 teaching: transmission of norms and their justification;
- AL-AR04-105 inquiry: moral uncertainty as a research problem;
- AL-AR04-106 uncertainty: deep uncertainty about values and consequences.

The resulting architecture treats value as a first-class cognitive object: detected, elicited in several modes, situated in context, checked for consistency and time, organized in an ontology with declared incommensurability, held under moral uncertainty, distributed across stakeholders, constrained by rights, decided by an authorized procedure, justified explicitly, protected from manipulation, monitored through proxies, and revised with consent and corrigibility.

**Final principle:** a normative decision is governed correctly only when the system can show whose values were at stake, how they were elicited, which framing influenced them, where values were incommensurable, which frameworks disagreed, who gained and who lost, which rights constrained the options, which procedure was authorized, what was traded and why, how autonomy was preserved, which metric stood in for which value, and how the decision can be corrected. Efficiency, consensus, engagement and a clean utility score are not substitutes for legitimacy. Similarity to human or animal value behaviour is a research claim to be tested, never a shortcut to claiming moral status or consciousness.
