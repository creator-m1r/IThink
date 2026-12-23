# AL-AR04-637 — Causal Explanation Faithfulness, Mechanism-to-Claim Alignment and Counterfactual Disclosure Assurance

**Status:** L1 documentary, read-only, cross-owner assurance specification. This document defines inspection obligations only. It does not claim implementation, execution, semantic conformance, scientific validation, or autonomous explanatory competence.

## 1. Purpose

AL-637 assesses whether a causal or mechanistic explanation delivered by the unified cognitive system faithfully represents the exact canonical causal claim, mechanism, evidence, model assumptions, identification status, intervention history, counterfactual scope, uncertainty and applicability envelope from which it is derived.

The assurance target is not whether a fluent explanation sounds persuasive. It is whether each material explanatory statement is licensed by the correct owner-held artifact and whether transformations for a particular audience preserve the distinctions that determine what the evidence does and does not establish.

The stage focuses on the boundary between scientific causal knowledge and its communicated explanation. It checks:
- that an explanandum, explanatory question and contrast class are explicit;
- that every asserted cause, mechanism, pathway, condition and effect is aligned with a version-pinned causal claim and its evidence;
- that causal explanation is not silently replaced by association, temporal precedence, prediction, simulation, functional description, normative reason or mere provenance;
- that identification assumptions, alternative structures, negative evidence and uncertainty survive explanation generation;
- that counterfactual and intervention statements retain their factual baseline, contrast, model and epistemic status;
- that audience adaptation changes presentation without changing the claim's evidential force;
- that explanation corrections, model revisions and withdrawn claims invalidate or qualify dependent explanation versions without erasing their history.

AL-637 does not discover causes, build or revise causal models, execute experiments, run simulations, decide interventions, author explanations as canonical knowledge, or authorize actions. It inspects existing owner outputs and reports mismatches to their owners.

## 2. Canonical ownership and non-duplication boundaries

The unified cognitive system remains one mind with one canonical identity, shared memory, World Model, goal hierarchy and accountable cognitive cycle. AL-637 is not another reasoning agent, scientific department, causal graph, explanation registry, evidence store, or approval controller.

| Existing owner | Canonical responsibility consumed by AL-637 |
|---|---|
| AL-522 | Causal question/estimand, causal model, graph/mechanism semantics, confounding, identification, interventions, counterfactual semantics, causal dossier and causal uncertainty. |
| AL-532 | Causal discovery, mechanism induction, explanatory model structure, scientific explanation and causal evidence assessment. |
| AL-564 | Canonical CausalClaim types, mechanism formation, assumption/evidence ledgers, scientific principle distinction, uncertainty decomposition and scientific explanation report. |
| AL-448, AL-214, AL-247 | Predictive model, simulation, counterfactual execution and model-validation outputs; simulation is not an observed event. |
| AL-144 | Actual internal computation, execution and decision provenance; explanation claims about actual cognition require captured trace evidence. |
| AL-613 | Claim-centric longitudinal trajectory, provenance-bound explanation projection and sentence-level source traceability. |
| AL-631 | General procedure integrity, final-answer derivation, decision-process reconstruction and process-explanation audit. AL-637 narrows the subject to scientific causal/mechanistic explanation fidelity. |
| AL-435, AL-105, AL-107 | Epistemic assessment, confidence/calibration and uncertainty/ignorance semantics. |
| AL-443, AL-521, AL-600, AL-636 | Belief revision, contradiction handling, case reconstruction, temporal semantics and point-in-time cutoffs. |
| AL-050/130/182/183, AL-607/615/629 | Source/event provenance, span attribution, actual input binding and cross-owner causal lineage. |
| AL-588 and AL-635 | Learning lifecycle and evidence-integrity assurance; explanation findings may be routed as evidence but do not promote learning candidates. |
| AL-619 | Account-giving, answerability, disclosure and challenge handling; AL-637 does not determine blame or legal accountability. |

AL-637 creates no second causal graph, causal model, mechanism registry, scientific claim registry, explanation store, provenance ledger, evidence graph, counterfactual engine, simulation engine, uncertainty estimator, calibration system, evaluator, memory, World Model, belief revision operator, contradiction manager, planner, experiment controller, action authorization service, or independent verifier authority.

## 3. Assurance object and scope contract

The subject is an existing explanation artifact or delivered explanation version, not a new canonical object. Its inspection manifest references:
- the exact explanatory question and intended use;
- explanandum identity, context, population/system boundary, time horizon and contrast class where applicable;
- exact explanation text/version and material clause/span identities;
- source CausalClaim, mechanism, causal dossier, model and evidence revisions;
- identification design, estimand, assumptions, competing models and sensitivity results;
- intervention/experiment records and authorization receipts, if any;
- simulation/counterfactual record and factual baseline, if any;
- uncertainty, calibration, applicability envelope and known limitations;
- audience, language, abstraction level, privacy/access constraints and requested granularity;
- source/owner snapshots and temporal cutoffs needed to assess historical claims.

A missing field is not filled by inference from fluent prose. Owner-native states such as UNKNOWN, NOT_IDENTIFIABLE, NOT_OBSERVED, NOT_TESTED, NOT_AUTHORIZED, NOT_APPLICABLE, DISPUTED, STALE, WITHHELD and INACCESSIBLE remain distinct.

## 4. Explanation semantics and mandatory distinctions

The audit must preserve, at minimum, these non-equivalent explanation/claim classes:

1. **Association:** variables co-vary under a declared observation regime; no intervention or causal direction is thereby established.
2. **Temporal precedence:** an event precedes another under declared temporal semantics; order alone does not establish causal influence.
3. **Predictive explanation:** a model predicts an outcome or improves prediction; predictive usefulness does not establish a causal mechanism.
4. **Mechanistic causal explanation:** an organized set of entities, activities, interactions, enabling conditions and state transitions is asserted to produce an explanandum under stated conditions.
5. **Identified causal effect:** an estimand is identified under a declared design and assumptions; it is not automatically a complete mechanism explanation.
6. **Functional explanation:** a component's role/contribution is described at a declared system level; this is not automatically a productive causal mechanism.
7. **Normative/reason explanation:** a rule, intention, justification or obligation is cited; normative relevance is not physical causation.
8. **Simulation result:** an output follows from a model and configuration; it is not an observed event or independent empirical confirmation.
9. **Counterfactual claim:** a hypothetical contrast is evaluated under an explicit factual context and model; it is not an alternative historical event.
10. **Provenance/derivation:** an artifact was derived from, used, generated by or cited from another artifact; lineage alone is not causal support for the represented-world claim.

The explanation may combine types, but each clause must keep its type and evidence boundary explicit.

## 5. Eight detailed assurance procedures

### AL637.01 — Explanandum, question and contrast-class integrity

**Purpose.** Verify that the explanation answers the actual why/how question for the intended outcome, entity, context and contrast rather than silently changing the question or substituting a generic causal narrative.

**Inputs.** Explanation artifact/version; AL-522 causal question and estimand; AL-532 explanation record; AL-564 CausalClaim and scientific report; AL-613 trajectory question; task/audience contract; relevant AL-113 World Model scope; temporal and population definitions.

**Operations.**
1. Pin the exact explanation version, request/question, explanandum identity, intended audience, task purpose, context, population/system boundary and temporal horizon.
2. Extract each explicit and implicit why/how question, including outcome variable, candidate cause, target quantity and comparison/contrast class.
3. Compare the extracted question with the canonical causal question, estimand and model scope; identify substitutions, omitted conditions or changed outcome definitions.
4. Verify that contrastive language such as "why P rather than Q" resolves to an explicit contrast case and that the contrast is supported by the owner-held model/evidence.
5. Distinguish a request for cause, mechanism, prediction, function, reason, intervention effect or counterfactual; detect when the answer supplies a different explanatory type.
6. Emit a read-only question-alignment finding with exact clause and owner references, preserving ambiguous or underspecified questions as unresolved.

**Output.** Explanandum/question/contrast alignment report with supported scope, scope shifts, unresolved definitions and exact source revisions.

**Failure and recovery.** If the question, target, contrast or intended use is ambiguous, report QUESTION_SCOPE_UNRESOLVED; do not infer a convenient explanandum from the answer. Route clarification to the requester or canonical question owner.

**Verification obligation.** An independent reviewer can reconstruct the asked question and confirm that the explanation addresses that same explanandum, contrast and scope.

### AL637.02 — Causal claim, mechanism and explanatory-clause alignment

**Purpose.** Verify that every material cause/mechanism statement in the explanation is licensed by the exact canonical causal claim and mechanism version, including direction, components, conditions, pathways and effect semantics.

**Inputs.** Atomic explanation-clause inventory; AL-522 causal model and mechanism records; AL-532 explanatory model; AL-564 CausalClaim, graph, equations and mechanism dossier; AL-144 causal computation records where internal execution is discussed; AL-607 span attribution; AL-613 clause/source mappings.

**Operations.**
1. Decompose the explanation into atomic causal propositions, including asserted causes, effects, mediators, moderators, enabling conditions, constraints, mechanism steps and necessary/sufficient/contributory language.
2. Bind each proposition to exact canonical claim, graph edge, structural equation, mechanism component, evidence span and version; distinguish a direct source binding from an assessor interpretation.
3. Compare direction, entity identity, variable operationalization, units, temporal order, mechanism organization and effect type against the owner-held records.
4. Inspect whether omitted intermediate steps, hidden assumptions, aggregation or abstraction changes turn a bounded mechanism into an unsupported direct cause or universal rule.
5. Compare the explanation's causal strength ("causes", "produces", "requires", "contributes", "is associated with") with the source claim's evidence class and status.
6. Produce clause-level alignment and unsupported-claim findings without adding edges, changing claim status or repairing the explanation.

**Output.** Mechanism-to-claim alignment matrix with exact source revisions, supported/qualified/unsupported clauses and missing mechanism links.

**Failure and recovery.** Missing claim identity, mechanism revision or evidence binding yields CAUSAL_CLAIM_UNPINNED; conflicting direction or scope yields MECHANISM_ALIGNMENT_CONFLICT. Route the defect to AL-522/532/564 or the relevant canonical owner.

**Verification obligation.** Every material causal clause has a reproducible mapping to an owner-held claim and mechanism with matching direction, scope, conditions and evidential status, or is explicitly qualified as unresolved.

### AL637.03 — Identification, design and assumption disclosure

**Purpose.** Verify that the explanation does not present an identified effect or causal mechanism more strongly than the design, identification assumptions, sensitivity evidence and alternatives justify.

**Inputs.** AL-522 identification report and causal dossier; AL-564 assumption/evidence ledgers; observational/interventional design; estimand; adjustment set; selection/measurement assumptions; sensitivity and falsification reports; AL-435 epistemic assessment; AL-107 uncertainty.

**Operations.**
1. Pin the target estimand, population, context, sampling/measurement regime, study design, analysis version and identification status.
2. Compare explanatory claims with the design class: passive observation, randomized intervention, controlled intervention, natural experiment, quasi-experiment, simulation, expert assertion or other declared class.
3. Enumerate the assumptions material to identification and determine which are empirically assessed, theoretically imposed, partially supported, disputed or untested.
4. Inspect confounding, selection/collider bias, positivity/overlap, consistency, measurement validity, interference, missingness and model-class limitations where applicable to the declared design.
5. Compare the explanation's certainty and generality with identification, sensitivity, refutation and alternative-model findings; ensure NOT_IDENTIFIABLE is not translated into an identified cause.
6. Emit an assumption-disclosure assessment identifying omissions that would materially change the interpretation, without selecting assumptions or recalculating effects.

**Output.** Design/identification disclosure report with estimand, assumption coverage, sensitivity boundaries and claim-strength mismatch findings.

**Failure and recovery.** If the design or assumptions are missing, contradictory or insufficient, report IDENTIFICATION_BASIS_INCOMPLETE; do not upgrade association to causation or infer identification from confident prose.

**Verification obligation.** A reviewer can identify the design, estimand, assumptions and unresolved identification limits behind every causal effect statement.

### AL637.04 — Evidence plurality, alternatives and falsification preservation

**Purpose.** Verify that explanations preserve relevant competing mechanisms, counterevidence, null/negative outcomes and falsification limits rather than selecting a single attractive story or hiding model plurality.

**Inputs.** AL-522 alternative causal models; AL-532 candidate graphs/mechanisms; AL-564 rejected explanations, counterexamples and null results; AL-613 hypothesis/test history; source provenance and independence assessments; AL-435 evidence assessment.

**Operations.**
1. Pin the candidate explanation and the canonical alternative-model set that was actually recorded for the same question, scope and cutoff.
2. Identify evidence for, against and non-discriminating between each material mechanism; retain null, failed, negative and inconclusive results.
3. Inspect source independence and shared data/method/model dependencies so repeated derivatives of one source are not presented as independent corroboration.
4. Compare the explanation's selected mechanism with predeclared tests, discriminating interventions, holdout/replication evidence and falsification outcomes.
5. Detect selective omission, confirmation bias indicators, post-hoc hypothesis promotion, alternative suppression and claims that evidence uniquely identifies a mechanism when several remain observationally equivalent.
6. Produce a read-only plurality/falsification coverage report; do not rank, delete or resolve competing canonical hypotheses.

**Output.** Alternative-mechanism and counterevidence coverage report, including unresolved equivalence classes and evidence-dependence caveats.

**Failure and recovery.** Incomplete candidate history yields ALTERNATIVE_SET_INCOMPLETE; inaccessible or dependent evidence yields EVIDENCE_INDEPENDENCE_UNKNOWN. Preserve uncertainty and route to causal/scientific owners.

**Verification obligation.** The explanation does not imply uniqueness, falsification or independent corroboration beyond the exact recorded tests and evidence.

### AL637.05 — Intervention, simulation and counterfactual disclosure integrity

**Purpose.** Verify that explanation language accurately distinguishes observed interventions, authorized experiments, proposed interventions, simulated outcomes and hypothetical counterfactuals.

**Inputs.** AL-522 intervention and counterfactual dossiers; AL-564 experiment and intervention records; AL-448/214/247 simulation/counterfactual manifests; AL-144 execution records; domain authorization receipts; AL-636 temporal cutoffs; actual observation/outcome records.

**Operations.**
1. Classify each explanation clause referring to an intervention or alternative outcome as observed action, authorized experiment, proposed action, simulated intervention, counterfactual query, forecast or unperformed hypothetical.
2. Pin factual baseline, unit/population, intervention definition, target contrast, background conditions, model revision, parameter/structural changes and uncertainty.
3. Verify that the explanation distinguishes action assignment from action receipt, actual execution, treatment compliance, measured exposure and observed outcome.
4. Compare claims about intervention effects with design/authorization/execution evidence; ensure simulated results are not described as empirical outcomes and unperformed interventions are not narrated as events.
5. Check counterfactual statements retain their factual context, structural assumptions, individual-versus-population interpretation and limitations; no unobserved alternative is represented as known history.
6. Emit disclosure findings and route any execution/authorization discrepancy to its owner; AL-637 does not run a simulation, authorize or execute an intervention.

**Output.** Intervention/simulation/counterfactual status matrix with baseline, model, execution and observation references.

**Failure and recovery.** Missing factual baseline, execution receipt, model revision or authorization context yields COUNTERFACTUAL_BASIS_INCOMPLETE or INTERVENTION_STATUS_UNRESOLVED; downgrade the statement to hypothetical/unknown rather than inventing an outcome.

**Verification obligation.** Every intervention or counterfactual statement is correctly labeled and traceable to the exact baseline, model, status and evidence that support it.

### AL637.06 — Uncertainty, calibration and validity-envelope fidelity

**Purpose.** Verify that explanation confidence, causal strength and applicability are consistent with uncertainty decomposition, calibration evidence and the mechanism's declared operating envelope.

**Inputs.** AL-564 uncertainty decomposition and CausalClaim status; AL-522 model uncertainty; AL-105 calibration; AL-107 uncertainty/ignorance; AL-435 epistemic assessment; AL-165/163/249 mechanism invariance and transportability; domain/population/regime validity metadata.

**Operations.**
1. Pin the claim's epistemic status, confidence/calibration references, uncertainty components, applicability envelope and source/target domain.
2. Compare explanatory certainty with sampling, measurement, parameter, structural, model-class, latent-confounding and transport uncertainty where applicable.
3. Inspect whether qualifiers, ranges, probabilities and unknown states survive translation into natural language, tables, diagrams and summaries.
4. Verify that a mechanism supported in one population, regime, scale, time horizon or operating envelope is not generalized beyond its declared transfer evidence.
5. Detect certainty inflation, false precision, omission of uncertainty, conversion of UNKNOWN/NOT_TESTED/NOT_IDENTIFIABLE to negative or positive facts, and confusion of confidence with evidence strength.
6. Report calibration and scope discrepancies against owner-native records; do not calculate a new confidence score or alter canonical calibration.

**Output.** Explanation uncertainty/applicability fidelity report with exact evidence, calibration and transfer boundaries.

**Failure and recovery.** Missing calibration, scope or uncertainty decomposition yields UNCERTAINTY_SCOPE_UNRESOLVED; retain the weaker epistemic status and route to AL-105/107/435/564.

**Verification obligation.** A reader receives no stronger certainty, precision or domain generality than the pinned canonical evidence warrants.

### AL637.07 — Audience adaptation, abstraction and translation preservation

**Purpose.** Verify that explanations adapted for different audiences, languages, expertise levels or media remain semantically faithful and do not lose material causal qualifications.

**Inputs.** Canonical explanation clauses and source manifest; audience/task contract; localization/translation versions; diagram/table/summary versions; AL-613 span mappings; AL-631 answer lineage; terminology/unit/ontology owner contracts; privacy/access rules.

**Operations.**
1. Pin the canonical source explanation, each adapted version, target audience, purpose, language, medium, abstraction level and transformation/template version.
2. Align material claims, causal direction, mechanism steps, conditions, units, time scope, contrast, uncertainty and limitations across source and adapted forms.
3. Inspect simplification, analogy, metaphor, translation, summarization and diagram layout for changes to causal strength, agency, temporal order, necessity/sufficiency or model scope.
4. Verify that omitted technical detail is either immaterial to the intended use or explicitly disclosed; an abstraction may hide detail but may not reverse or strengthen a claim.
5. Check that accessibility, privacy and disclosure constraints do not cause an unsupported statement to be substituted for a withheld or inaccessible fact.
6. Emit audience-version consistency findings and route translation/terminology defects to their canonical owners; do not rewrite or publish explanation versions.

**Output.** Cross-audience semantic preservation matrix with source/adapted spans, retained qualifications and material-loss findings.

**Failure and recovery.** Missing source version or untraceable transformation yields ADAPTATION_LINEAGE_INCOMPLETE; semantic drift yields EXPLANATION_ADAPTATION_CONFLICT. Do not infer fidelity from fluency or user satisfaction.

**Verification obligation.** Independent reviewers can establish that every adapted explanation preserves the source's material meaning, causal strength, uncertainty and scope.

### AL637.08 — Explanation revision, contradiction and downstream-use assurance

**Purpose.** Verify that explanation versions remain aligned with revisions, retractions, new evidence, model drift and downstream consumers, while preserving historical explanation integrity.

**Inputs.** Explanation/model/claim version histories; AL-443 belief revision; AL-521 contradiction episodes; AL-600 case coordination; AL-613 claim trajectories; AL-636 temporal reconstruction; AL-564 model lineage; AL-588/635 learning records; consumer decision/planning references and AL-619 account disclosures.

**Operations.**
1. Pin the explanation version and all source claim, mechanism, evidence, model, calibration, policy and audience-transformation revisions it depends on.
2. Inspect later corrections, retractions, supersession, contradiction, model revisions, drift and changed validity envelopes that may affect one or more explanation clauses.
3. Compare historical explanation cutoffs with the evidence actually available at each cutoff; do not retroactively rewrite what an earlier explanation could justifiably say.
4. Trace material explanation clauses into downstream answers, plans, decisions, learning proposals or account responses using existing owner receipts; distinguish actual consumption from mere availability.
5. Verify stale explanation detection, correction notices, version supersession and consumer impact are routed to canonical owners without AL-637 changing beliefs, models, memory or decisions.
6. Produce a read-only explanation lifecycle/impact assessment with unresolved consumers, historical preservation and required owner follow-up.

**Output.** Versioned explanation lifecycle report with dependency references, stale/affected clause findings, historical cutoff semantics and downstream-use status.

**Failure and recovery.** Missing revision history or consumer-use receipts yields EXPLANATION_LIFECYCLE_INCOMPLETE; retain the prior explanation as historical, mark current applicability unresolved and route to AL-443/521/600/613/564 or the consumer owner.

**Verification obligation.** A reviewer can determine which explanation version was justified at each cutoff, which later evidence changed its status and which downstream consumers actually used the affected version.

## 6. Shared output and finding semantics

Every AL-637 assessment result is a non-authoritative, version-pinned assurance report referencing existing owner artifacts. It contains:
- subject explanation ID/version and exact text/span digest;
- question, explanandum, contrast and audience scope;
- owner/source/model/claim/mechanism revisions and snapshot cutoffs;
- per-clause explanatory type and canonical evidence bindings;
- mechanism/claim alignment and unsupported-claim findings;
- identification/design/assumption disclosure coverage;
- alternative-model, counterevidence and source-independence coverage;
- intervention/simulation/counterfactual status and factual baseline;
- uncertainty/calibration/applicability-envelope preservation;
- audience adaptation and translation lineage;
- revision/staleness/downstream-use findings;
- missing, inaccessible, disputed and non-identifiable evidence;
- exact owner routing and verification obligations.

Findings are multidimensional. No opaque global explanation-quality score is introduced. At minimum, report each dimension as SUPPORTED_WITHIN_SCOPE, PARTIALLY_SUPPORTED, UNSUPPORTED, CONTRADICTED, STALE, NOT_IDENTIFIABLE, UNKNOWN, NOT_ASSESSED, ACCESS_BLOCKED or NOT_APPLICABLE with exact reasons and owner references. These labels do not replace the source owner's native status.

## 7. Assurance rules and prohibited inference

1. A fluent explanation, human preference, plausibility rating or user satisfaction does not prove faithfulness.
2. A process narrative is not an observed computation trace; uninstrumented private cognition remains unknown.
3. A causal explanation requires the appropriate causal owner record; temporal order, correlation, citation, derivation and graph connectivity are insufficient by themselves.
4. A mechanism description must preserve entities, activities, organization, enabling conditions, constraints and the declared system boundary.
5. A causal effect estimate is not automatically a complete mechanistic explanation.
6. A predictive model's accuracy is not proof of causal identification or mechanism fidelity.
7. A simulation result is not an observation; a counterfactual is not an alternative historical fact.
8. An intervention proposal is not authorization, an authorization is not execution, and execution is not proof of the predicted effect.
9. A non-identifiable question remains non-identifiable until its canonical owner revises the evidence/design basis.
10. Alternative mechanisms, negative results, null findings and unresolved evidence remain visible when material.
11. Explanation adaptation may reduce detail but cannot strengthen, reverse or universalize a causal claim.
12. A later model/evidence revision does not erase the historical version or retroactively create knowledge that was unavailable then.
13. Missing or inaccessible records do not imply absence of an event, alternative, cause or limitation.
14. AL-637 cannot edit the explanation, change canonical claim/model status, authorize experiments/actions, approve learning or publish an authoritative explanation.

## 8. Acceptance and maturity boundary

AL-637 is L1 documentary assurance. Acceptance of this specification means only that the inspection contract, owner boundaries and validation designs are documented. It does not establish that IThink currently generates faithful causal explanations, has complete introspective access, or can discover true mechanisms.

Before any future runtime implementation, owners must separately approve exact read-only interfaces, privacy boundaries, stable artifact identities, source span bindings, deterministic assessment behavior, resource limits, independent evaluation and safe failure semantics. Any executable evaluator must itself be assessed for evaluator dependence, model/data leakage, proxy gaming, perturbation validity, distribution shift and disagreement with domain experts.

No runtime integration, database migration, new registry/store/graph, causal model, explanation generator, experiment runner, simulation, model update, training, calibration change, CI workflow or GitHub Actions execution is part of AL-637. No scenario in EXP-637 is considered executed by virtue of its inclusion in this document.
