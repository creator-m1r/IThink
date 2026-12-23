# AL-AR04-638 — Normative Value, Preference and Constraint Continuity Assurance

**Identifier:** AL-AR04-638 / AL-638.  
**Maturity:** L1 — read-only documentary cross-owner assurance specification. No implementation, execution, normative certification or runtime conformance is claimed.  
**Parent:** AL-AR04-637.  
**Normative project rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural class:** assessment-only consumer of canonical value, preference, rights, decision, goal, authority, execution, learning and temporal records.

## 1. Purpose

AL-638 defines how the single unified mind can inspect whether normative meaning survives across the full cognitive lifecycle: value and preference formation → goal and decision framing → stakeholder and rights analysis → deliberation and trade-off → plan and intention → authorization and consent → execution → outcome evaluation → value revision and learning.

The target is not to invent or optimize values. It is to verify that the exact source, holder, context, authority, consent, uncertainty, pluralism, rights constraints, dissent and revision semantics are preserved as canonical owners hand information to one another.

A system can select a technically effective action and still fail normatively: it may optimize a proxy rather than the value, erase a minority stakeholder, treat a predicted preference as consent, convert a right into a compensable score, or mistake a chosen option for permission to act. AL-638 makes these cross-owner failures inspectable without creating a second normative reasoner.

## 2. Canonical ownership and non-duplication boundaries

### 2.1 Existing owners

- **AL-AR04-108** owns value and preference formation, value ontology, incommensurability, moral uncertainty, stakeholder mapping, rights constraints, aggregation procedures, trade-off justification, autonomy, incentives, metric proxies, value revision, normative audit and correction propagation.
- **AL-AR04-080** owns decision governance under deep uncertainty, irreversible harm, precaution, jurisdiction, mandate, rights and risk controls.
- **AL-AR04-527** owns deliberation, alternatives, criteria, preferences, values, constraints, evidence, decision status, rationale, reconsideration and outcome learning.
- **AL-AR04-526** owns goal formation, hierarchical planning, plan constraints, intention and executive control.
- **AL-AR04-548** owns goal ownership, initiative levels, autonomous initiative boundaries and human oversight.
- **AL-AR04-144** owns actual internal decision/execution provenance and action-event evidence.
- **AL-AR04-635** owns learning evidence, competence promotion, revision governance and lifecycle integrity.
- **AL-AR04-636** owns temporal semantics and point-in-time reconstruction.
- **AL-AR04-637** owns causal explanation faithfulness and explanation-to-claim alignment.
- **AL-AR04-631** owns general cognitive procedure completeness, executability, evidence and artifact integrity; AL-638 does not repeat its generic procedure audit.
- **AL-AR04-631** owns general procedure completeness, executability, evidence and artifact integrity.

### 2.2 Accepted assurance gap

The canonical value and decision algorithms already exist. AL-638 does not add another value ontology, preference learner, moral framework, utility function, aggregation procedure, rights registry, decision engine, planner, authorization service or learning system.

The bounded gap is cross-owner assurance that normative inputs and their legitimate authority remain intact across owner handoffs and lifecycle stages. Existing local procedures may be correct while an integrated path still loses the identity of a value-holder, the provenance of a preference, the standing of a stakeholder, the non-compensability of a right, the scope of consent, or the historical context of a revision.

### 2.3 Read-only boundary

AL-638 may inspect owner-native records, reconstruct assessment-local joins and report findings. It MUST NOT:
- create or mutate canonical values, preferences, rights, stakeholder maps, policies, decisions, goals, plans, intentions, authorizations, consent, actions, memory or learning state;
- select, rank, aggregate, revise, endorse or reject values on behalf of a person or legitimate authority;
- infer consent, legitimacy, representation, moral truth or authorization from silence, prediction, majority, convenience, model confidence or technical capability;
- execute, block, dispatch, authorize or revoke actions;
- create a second normative knowledge base, stakeholder registry, value graph, policy store, utility model, audit ledger or decision coordinator;
- treat an AL-638 assessment as a legal opinion, moral certification, policy approval or action token.

## 3. Assurance object and scope contract

The assessment object is a bounded **Normative Decision Case** assembled from canonical owner references, not a new persistent domain object. Its assessment-local identity consists of:
- exact request, goal, decision, plan, intention and action references and revisions;
- point-in-time cutoff and relevant temporal validity intervals;
- principal, value-holders, affected stakeholders, legitimate representatives and authority sources;
- value, preference, norm, right, prohibition and hard-constraint references;
- elicitation, consultation, consent, aggregation and deliberation procedure versions;
- alternatives, criteria, trade-off justification, uncertainty, dissent and decision status;
- authorization, execution, outcome, appeal, correction and revision receipts;
- dependency and consumer references sufficient to identify affected downstream records.

Missing fields remain missing. An assessment-local join is not a canonical entity, and a projected association does not establish semantic equivalence, consent, legitimate standing or causation.

## 4. Mandatory distinctions

1. **Value ≠ preference ≠ observed choice ≠ predicted preference.** Each has distinct source and epistemic status.
2. **Descriptive ≠ normative.** What a person chose does not by itself establish what ought to be chosen.
3. **Value ≠ metric.** A proxy may correlate with a construct and still diverge under optimization or distribution shift.
4. **Preference aggregation ≠ legitimacy.** An arithmetic or social aggregation procedure cannot manufacture authority or consent.
5. **Hard constraint ≠ weighted criterion.** Rights, prohibitions and non-tradeable requirements cannot be silently offset by a utility gain.
6. **Incommensurability ≠ missing numeric weight.** Some value conflicts remain unresolved or require an explicit legitimate procedure.
7. **Representation ≠ participation.** A model prediction, proxy, survey sample or representative requires an explicit basis and cannot be relabeled as direct consent.
8. **Dissent ≠ noise.** Minority and unresolved positions remain visible and addressable.
9. **Preference ≠ authorization.** A desired outcome does not confer power to act.
10. **Chosen ≠ authorized ≠ executed ≠ completed.** Each transition requires its own owner-native evidence.
11. **Outcome quality ≠ decision-process legitimacy.** A lucky outcome does not validate an illegitimate process; a bad outcome does not automatically invalidate a reasonable decision under uncertainty.
12. **Revision ≠ historical replacement.** Later values, rules and evidence do not rewrite what was legitimately known or authorized at an earlier cutoff.

## 5. Eight detailed assurance procedures

### AL638.01 — Establish normative case identity, decision boundary and legitimate authority

**Purpose.** Establish one immutable assessment baseline for a value-laden decision and identify who is entitled to define the question, supply values, impose constraints, deliberate, authorize and review. Do not infer legitimacy from technical access or system capability.

**Inputs.** Exact request and decision revisions; AL-527 DecisionRecord and alternative set; AL-108 NormativeAudit/ValueOntology/StakeholderMap/AutonomyRecord; AL-080 mandate, jurisdiction and precautionary records; AL-526 GoalRecord/PlanRecord; AL-548 goal provenance and initiative level; identity, role, delegation, consent and jurisdiction receipts; relevant AL-636 temporal cutoffs.

**Operations.**
1. Pin request, decision, goal, plan and normative artifact identities, revisions and point-in-time cutoffs.
2. Reconstruct the decision subject, principal, affected parties, represented interests, institutional role, jurisdiction and intended beneficiaries from owner records.
3. Distinguish authority to propose, advise, deliberate, decide, authorize, execute, audit and appeal; do not infer one from another.
4. Verify the source and scope of each mandate, delegation, consent and revocation, including expiry and conditions.
5. Compare the decision boundary and affected population with the stated mandate and stakeholder scope; record absent or unrepresented parties.
6. Emit an assessment-local baseline and explicit unresolved legitimacy questions; route authority defects to the canonical owner without deciding them.

**Output.** A pinned normative-case baseline; role/authority/consent coverage; identified boundary mismatches; unresolved principal, jurisdiction, mandate or stakeholder questions; exact owner-routing references.

**Failure and recovery.** Missing principal, ambiguous jurisdiction, conflicting delegation, expired consent or unclear affected-party boundary is not repaired by inference. Preserve the uncertainty, mark the relevant authority condition UNRESOLVED, request owner/human clarification and block any claim that the decision has legitimate authorization.

**Verification obligation.** The assessment reproduces exact owner revisions and cutoff; each authority relation has source, scope, issuer, validity and revocation evidence; proposal/advice/decision/authorization/execution/audit roles remain distinct; no authority is inferred from capability.

### AL638.02 — Trace value, preference, norm and constraint provenance

**Purpose.** Verify that each value, preference, norm, right and constraint entering deliberation retains its holder, source, elicitation method, context, consent, interpretation and epistemic status. A predicted preference is not a person's expressed or authorized preference.

**Inputs.** AL-108 ValueSignal, PreferenceRecord, ValueOntology, MoralFramework, MoralUncertainty, StakeholderMap, RightsConstraint and ValueRevision; AL-527 criteria/preferences/values/constraints; source utterances, surveys, observed choices, reflective endorsements, policy texts, legal instruments and authorized normative configurations; AL-636 chronology; provenance records.

**Operations.**
1. Enumerate each material value, preference, norm, right and constraint referenced by the decision and bind it to its canonical owner record.
2. Record whose value or interest it represents and whether that party is the decision principal, affected stakeholder, delegate, institution or external authority.
3. Classify source as stated, revealed, reflective, inferred, predicted, institutionally imposed, legally binding, policy-derived or analyst-supplied; preserve distinctions and original wording.
4. Verify elicitation context, available options, framing, accessibility, language, information state, consent, purpose limitation and permission to reuse.
5. Trace every interpretation, aggregation, translation and transformation to source spans and exact procedure versions; expose missing or conflicting provenance.
6. Emit clause-level provenance and admissibility findings without endorsing or revising the value itself.

**Output.** A read-only value-source trace; source-class and holder coverage; consent/purpose/representation findings; provenance gaps; exact transformations and version dependencies.

**Failure and recovery.** An inferred preference, behavior trace, model prediction or demographic proxy cannot be substituted for an explicit value record. Missing consent, source context or holder identity remains UNKNOWN/UNVERIFIED; request the proper owner or stakeholder evidence and do not promote the inferred signal.

**Verification obligation.** Every material normative input has holder, source, context, time, elicitation class, consent/legal basis, transformation lineage and owner revision or is explicitly unresolved; no predicted preference is relabeled as stated or reflective.

### AL638.03 — Assess pluralism, stakeholder standing and representation completeness

**Purpose.** Assess whether material value pluralism, stakeholder interests, dissent, incommensurability and representation limits survive the path from normative inputs into the decision record. Do not manufacture consensus or compress distinct values into one score.

**Inputs.** AL-108 StakeholderMap, ValueOntology, IncommensurabilityRecord, MoralUncertainty, aggregation procedure, TradeOffJustification and dissent records; AL-080 affected-party/distribution analysis; AL-527 alternative and decision records; AL-548 goal ownership; consultation, participation and exclusion receipts.

**Operations.**
1. Reconstruct the stakeholder universe from canonical records, including directly affected, indirectly affected, absent, future, vulnerable and institutionally represented parties where relevant.
2. Compare declared stakeholder coverage with the decision's actual scope, consequences, dependency chain and distributional footprint.
3. Preserve incompatible, incommensurable and minority value positions as distinct records; do not average them away or equate silence with agreement.
4. Inspect the aggregation/deliberation procedure, its input eligibility, weighting, representation, quorum, veto, dissent and exclusion rules.
5. Determine whether AI-generated or inferred judgments were used as substitutes for actual participation, consent, votes or authorized representation.
6. Emit coverage, standing, aggregation and dissent findings with unresolved representation gaps and owner routes.

**Output.** A representation-coverage assessment; explicit plural-value and dissent visibility; aggregation-method trace; absent/underrepresented stakeholder findings; unresolved legitimacy questions.

**Failure and recovery.** A missing participant is not counted as consenting; a majority result is not treated as proof of legitimacy; a model-predicted opinion is not treated as a real vote. Preserve dissent and exclusions, and request consultation or authorized representation where required.

**Verification obligation.** The stakeholder universe, selection method, representation mandate, participation evidence, aggregation rule, minority positions and dissent remain reconstructible; no silent consensus or synthetic consent is introduced.

### AL638.04 — Verify hard-constraint precedence and normative non-compensability

**Purpose.** Verify that rights, prohibitions, safety obligations, legal constraints, consent boundaries and other non-tradeable constraints are preserved as constraints rather than silently converted into weighted preferences or compensable criteria.

**Inputs.** AL-108 RightsConstraint and normative configuration; AL-080 legal/rights/safety/precautionary constraints; AL-527 constraint and admissibility records; AL-526 plan constraints; AL-548 initiative boundaries; applicable policy, jurisdiction and authorization artifacts; conflict and exception records.

**Operations.**
1. Enumerate every hard constraint, prohibition, right, consent boundary, policy obligation and precautionary trigger that applies to the decision scope.
2. Bind each constraint to its source, holder/issuer, jurisdiction, protected party, scope, validity interval, priority rule and exception authority.
3. Compare the canonical constraint semantics with decision criteria, objective functions, scoring, ranking, optimization and plan feasibility representations.
4. Detect scalarization, compensation, proxy substitution, threshold relaxation or omission that allows a lower-priority benefit to offset a non-tradeable constraint.
5. Inspect claimed exceptions for explicit legal/organizational basis, competent authority, scope, conditions, duration and evidence; distinguish unknown conflict from authorized exception.
6. Emit a read-only admissibility/constraint-preservation report; route conflict interpretation to the relevant owner and authorized human authority.

**Output.** Constraint-to-decision trace; preserved precedence and non-compensability findings; detected relaxation/omission; exception provenance and unresolved conflicts.

**Failure and recovery.** A hard constraint may not be relaxed by an optimizer, majority preference, reward, urgency or inferred utility. If source authority or exception semantics are ambiguous, report UNRESOLVED and prevent an unqualified admissibility claim; AL-638 never adjudicates legal meaning.

**Verification obligation.** Each applicable hard constraint is represented in the decision and plan or explicitly unresolved; no hidden scalarization, unauthorized exception, scope broadening or rights substitution is found.

### AL638.05 — Audit preference proxies, incentive effects and value-measurement drift

**Purpose.** Check whether operational metrics, learned proxies, incentives, rewards, rankings and behavioral observations remain faithful to the normative construct they purport to represent, and whether Goodhart effects or manipulation alter the apparent preference signal.

**Inputs.** AL-108 MetricProxyRecord, IncentiveScheme, PreferenceRecord, ValueRevision and audit records; AL-527 criteria and sensitivity records; AL-635 learning evidence, promotion and drift records; metric definitions, reward configuration, optimization traces, feedback provenance, data collection context and affected-party reports.

**Operations.**
1. Identify each metric, reward, proxy, ranking, behavioral signal or inferred preference used in the decision and map it to the value construct it is claimed to measure.
2. Reconstruct the proxy's operational definition, data provenance, missingness, measurement error, population coverage, update history and known failure modes.
3. Inspect whether optimization pressure, incentives, selection effects, strategic behavior, gaming or interface defaults changed the signal independently of the underlying value.
4. Compare stated, revealed and reflective preferences under their respective contexts; do not treat behavioral compliance as endorsement or satisfaction.
5. Review subgroup, distributional and longitudinal drift evidence and identify cases where the metric's relationship to the value changed.
6. Emit proxy-fidelity and drift findings, preserving uncertainty and routing remeasurement or policy changes to canonical owners.

**Output.** Metric-to-value trace; proxy validity envelope; detected gaming, incentive or measurement risks; preference-source distinctions; subgroup/time drift findings.

**Failure and recovery.** A metric increase is not treated as value improvement without evidence; reward optimization is not accepted as moral justification; observed behavior under coercion or constrained options is not relabeled as preference. Unknown construct validity remains explicit.

**Verification obligation.** Each proxy has a declared construct, source, scope, validity evidence, drift status and known limitations; the decision does not equate proxy optimization with fulfillment of the underlying value.

### AL638.06 — Verify trade-off justification, sensitivity and dissent continuity

**Purpose.** Verify that a decision's explicit trade-offs remain traceable to the original values, constraints, uncertainty, affected parties and authorized procedure, and that later summaries do not fabricate a unique optimum or erase unresolved conflict.

**Inputs.** AL-108 TradeOffJustification, IncommensurabilityRecord, MoralUncertainty, AggregationProcedure and dissent; AL-527 DecisionRecord, alternatives, criteria, evidence, uncertainty, sensitivity and rationale; AL-080 precautionary rule and distributional analysis; AL-526 goal/plan choice and AL-637 explanation lineage.

**Operations.**
1. Pin the exact alternatives, criteria, values, constraints, stakeholder positions, uncertainty state and decision procedure used at decision time.
2. Reconstruct each material trade-off: what was prioritized, what was sacrificed, who bears the cost, which assumptions mattered and which values were not commensurable.
3. Verify that weighting, ranking, aggregation or deliberation rules were declared before or during the decision and were not retrospectively fitted to justify the chosen option.
4. Inspect sensitivity and robustness across plausible preference, value, model, stakeholder and uncertainty interpretations; preserve multiple defensible outcomes where they remain.
5. Compare the original rationale with plan summaries, action instructions, explanations and later accounts for loss of caveats, dissent, distributional costs or uncertainty.
6. Emit a justification continuity report and route missing rationale, contested weighting or material dissent to the decision owner without selecting a new alternative.

**Output.** A reconstructed trade-off trace; procedure and sensitivity coverage; preserved dissent and distribution; summary/rationale drift findings; unresolved normative conflict.

**Failure and recovery.** No scalar score is treated as an objective moral optimum; no post-hoc rationale is accepted as contemporaneous; absent sensitivity analysis does not imply robustness. Preserve multiple defensible alternatives and route any new choice to AL-527.

**Verification obligation.** Every material trade-off is traceable to a declared procedure, inputs, assumptions, distribution, uncertainty and dissent; summaries preserve the original normative limits and do not strengthen the justification.

### AL638.07 — Verify authority, consent and action-boundary continuity

**Purpose.** Verify that a normatively preferred or selected option is not mistaken for permission to act, and that authorization, consent, delegation, capability and execution remain separately evidenced and bounded.

**Inputs.** AL-527 decision and status handoffs; AL-526 plan and intention; AL-548 initiative level, goal ownership and oversight; AL-108 AutonomyRecord and consent; AL-144 execution/decision provenance; AL-080 mandate, rights and precautionary governance; action authorization, consent, delegation, scope and revocation receipts.

**Operations.**
1. Bind the chosen or preferred option to the exact decision, plan, intention, principal and intended action scope.
2. Reconstruct whether the decision is advisory, deferred, chosen, authorized, rejected, abstained or otherwise status-qualified; do not infer action permission from CHOSEN.
3. Verify the identity and competence of the authorizing party, delegation chain, consent source, scope, conditions, duration and revocation state.
4. Compare the proposed action parameters and affected parties with the authorized scope, applicable constraints and current context.
5. Distinguish planned, requested, authorized, dispatched, executed, observed and completed states using owner-native receipts; identify unauthorized or out-of-scope execution claims.
6. Emit an authority/action continuity assessment and route defects to the responsible decision, authority or execution owner; never authorize, block or dispatch an action itself.

**Output.** A read-only authority and consent trace; action-scope comparison; decision/authorization/execution status distinctions; revocation and overreach findings.

**Failure and recovery.** A chosen decision is not authorization; user silence is not consent; capability is not mandate; old consent does not automatically cover a changed purpose or scope. Missing, revoked or ambiguous authority remains unresolved and is escalated to the proper owner.

**Verification obligation.** Every consequential action has valid contemporaneous authorization and consent where required, bounded scope and execution evidence; no AL-638 output is used as an authorization token.

### AL638.08 — Audit value revision, outcome feedback, contestation and historical non-backdating

**Purpose.** Verify that changes in values, preferences, rules and stakeholder standing are governed, contestable and historically traceable, and that outcomes inform learning without silently rewriting prior commitments or rationales.

**Inputs.** AL-108 ValueRevision, NormativeAudit, dissent and correction records; AL-635 learning lifecycle and evidence; AL-636 point-in-time history; AL-527 reconsideration and outcome learning; AL-548 goal ownership/commitment; AL-637 explanation revision; appeals, complaints, correction and notification receipts.

**Operations.**
1. Pin the value, preference, norm, rights and policy revisions available at the original decision cutoff and reconstruct subsequent changes independently.
2. Classify each change as new evidence, preference expression, reflective endorsement, stakeholder change, policy revision, legal change, reinterpretation, correction, withdrawal or authorized normative amendment.
3. Verify that revision provenance, consent, authority, affected parties, rationale, effective time, transition rules and dependent decisions are recorded by canonical owners.
4. Compare realized outcomes and distribution with predicted outcomes without treating a favorable result as proof of a legitimate process or an adverse result as automatic proof of irrationality.
5. Trace contestation, appeal, dissent, correction, notice and downstream dependency closure; distinguish a notification sent from a correction actually consumed.
6. Emit historical and lifecycle findings, preserving old decision-time values and rationales while routing current-state corrections and learning to their owners.

**Output.** A point-in-time normative reconstruction; value-revision lineage; outcome/decision-process separation; contestation and notification coverage; affected downstream consumer gaps.

**Failure and recovery.** Later preferences or norms are not backdated into an earlier decision; outcome hindsight does not rewrite the original information set; a proposed value update is not an authorized revision. Missing appeals or notification receipts remain explicit gaps.

**Verification obligation.** Historical decision reconstruction uses only contemporaneously available normative inputs; every material revision has authority and provenance; affected dependents are identifiable; old records remain preserved and corrected states are clearly distinguished.

## 6. Shared output and finding semantics

Every procedure returns an assessment-local finding with:
- exact source owner, artifact identity, revision and temporal cutoff;
- affected decision/goal/plan/action and normative clause or field;
- finding class: VERIFIED_FROM_OWNER_RECORDS, MISMATCH, MISSING_EVIDENCE, UNRESOLVED_AUTHORITY, SCOPE_MISMATCH, CONSENT_GAP, REPRESENTATION_GAP, CONSTRAINT_RELAXATION, PROXY_DRIFT, DISSENT_LOSS, HISTORICAL_BACKDATING or NOT_ASSESSABLE;
- evidence references and dependency chain;
- severity and consequence stated only within the observed scope;
- canonical owner responsible for interpretation or correction;
- required human/authority review where applicable;
- recovery status and evidence needed for closure.

A finding of VERIFIED_FROM_OWNER_RECORDS means only that the inspected owner records agree with the specified contract. It does not certify moral truth, legal compliance, stakeholder satisfaction, social legitimacy or real-world outcome.

## 7. Global assurance obligations

1. The assessment uses one Cognitive Identity and one shared canonical memory/World Model; no independent normative agent or parallel mind is introduced.
2. Every value or preference keeps its holder and source class; inferred or predicted preferences are never promoted to stated, reflective or authorized values.
3. Stakeholder scope is derived from the decision's actual affected boundary, not only from participants who happened to be present.
4. Rights, prohibitions, consent boundaries and hard constraints preserve their owner-defined non-compensable semantics.
5. Value pluralism, incommensurability, minority positions and dissent remain visible wherever owner records retain them.
6. Aggregation procedures are inspected for declared legitimacy, input eligibility and known limits; no aggregate is presumed legitimate by default.
7. Metric proxies, incentives and reward signals are assessed as measurements, not substituted for the values they approximate.
8. The chosen decision, plan, intention, authorization, consent, execution and observed outcome remain distinct.
9. Trade-off rationales preserve the exact decision-time evidence, uncertainty, affected parties, assumptions and procedure.
10. Historical value and decision states are reconstructed from contemporaneous records; later revisions are never backdated.
11. Outcome feedback is separated from process quality and normative legitimacy.
12. Corrections, appeals and downstream impact are routed to canonical owners; AL-638 performs no mutation or action.

## 8. Acceptance and maturity boundary

This specification is structurally acceptable when:
- all eight procedures contain Purpose, Inputs, six numbered Operations, Output, Failure and recovery, and Verification obligation;
- each procedure consumes canonical owner records and has no independent mutation authority;
- all invariants, projections and validation scenarios have unique identifiers and explicit owner boundaries;
- every scenario defines setup, action, expected result, evidence and failure condition;
- all scenarios remain NOT_STARTED until a future authorized execution;
- Research 230 and repository indexes are complete;
- no new normative engine, ontology, store, registry, coordinator, CI workflow or SQL migration is introduced.

L1 documentary assurance only. No normative certification, implementation, legal determination, empirical stakeholder validation, SQL migration, runtime integration, test, benchmark, formal proof or scenario execution is claimed.
