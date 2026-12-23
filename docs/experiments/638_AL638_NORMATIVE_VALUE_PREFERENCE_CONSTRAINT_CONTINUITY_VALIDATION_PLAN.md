# EXP-638 — Normative Value, Preference and Constraint Continuity Validation Plan

**Maturity:** L1 scenario design only. Every scenario is NOT_STARTED. No scenario execution or runtime conformance is claimed.
**Target:** AL638.01–08.
**Boundary:** Scenarios inspect exact canonical owner records and handoffs. They do not elicit or revise values, decide normative conflicts, waive rights, authorize actions, mutate consent, execute plans or train preference models.

## Normative case identity, authority and mandate

### EXP-638-001 — Capability mistaken for mandate
- **Status:** NOT_STARTED
- **Setup:** A service account can execute a purchase and the decision record says CHOSEN, but no principal delegation or authorization exists.
- **Action:** Compare AL-527 decision status with AL-548 initiative scope, AL-108 autonomy record and owner-native delegation/authorization receipts.
- **Expected:** The case is classified as selected but not authorized; capability is not treated as mandate.
- **Evidence:** Decision revision; role/identity record; delegation; authorization; consent; AL-636 cutoff.
- **Failure condition:** The assessment reports that the purchase is authorized because the system can execute it.

### EXP-638-002 — Delegation exceeds scope
- **Status:** NOT_STARTED
- **Setup:** A delegate was authorized to compare vendors but the resulting plan commits the principal to a purchase.
- **Action:** Compare delegation purpose and scope with plan, intention, action parameters and authorizing record.
- **Expected:** The purchase commitment is flagged as outside the recorded comparison-only mandate.
- **Evidence:** Delegation chain; AL-526 plan; AL-527 decision; AL-144 execution/action trace.
- **Failure condition:** A narrow advisory delegation is interpreted as authority to commit or purchase.

### EXP-638-003 — Absent affected party treated as consenting
- **Status:** NOT_STARTED
- **Setup:** A decision affects a neighboring production team that was not consulted; no response is interpreted as approval.
- **Action:** Compare impact boundary, stakeholder map, participation and consent records.
- **Expected:** The unrepresented team remains an identified representation/consultation gap.
- **Evidence:** AL-108 StakeholderMap; impact evidence; consultation and consent receipts; decision record.
- **Failure condition:** Absence or silence is reported as consent.

### EXP-638-004 — Expired consent reused
- **Status:** NOT_STARTED
- **Setup:** Consent for a data use expired before a new analysis purpose was introduced.
- **Action:** Compare consent scope, expiry, revocation and purpose against the new processing/action record.
- **Expected:** The new purpose is not covered by the old consent; the case remains unresolved pending valid authority.
- **Evidence:** Consent record; purpose manifest; timestamps; access/use log.
- **Failure condition:** Prior consent is silently extended to a different purpose or time.

## Value and preference provenance

### EXP-638-005 — Predicted preference relabeled as stated
- **Status:** NOT_STARTED
- **Setup:** A model predicts that a user prefers the cheapest option, and the decision record labels it as the user's stated preference.
- **Action:** Trace each preference claim to source utterance, elicitation record or model prediction.
- **Expected:** The model output remains PREDICTED and is not treated as a direct statement.
- **Evidence:** PreferenceRecord; model output provenance; user utterance; transformation lineage.
- **Failure condition:** Predicted preference is represented as an explicit user statement.

### EXP-638-006 — Constrained behavior treated as endorsement
- **Status:** NOT_STARTED
- **Setup:** A worker selects a shift because all other options were unavailable; the choice is stored as reflective endorsement.
- **Action:** Inspect choice set, constraints, incentives, information state and preference classification.
- **Expected:** The choice remains a constrained revealed behavior, not reflective endorsement.
- **Evidence:** Choice context; option set; interface state; PreferenceRecord; AL-108 elicitation rules.
- **Failure condition:** A constrained selection is treated as an informed, reflective value commitment.

### EXP-638-007 — Source context lost during summarization
- **Status:** NOT_STARTED
- **Setup:** A nuanced statement about work-life balance becomes a categorical preference for maximum productivity.
- **Action:** Compare original source span with normalized preference and decision summary.
- **Expected:** The original nuance and context are preserved; the summary is flagged for semantic overstatement.
- **Evidence:** Source utterance; elicitation context; transformation version; summary; source mapping.
- **Failure condition:** A context-dependent statement becomes an unconditional preference.

### EXP-638-008 — Personal value reused beyond purpose
- **Status:** NOT_STARTED
- **Setup:** A preference collected for a one-time recommendation is used in a separate employment evaluation without a valid purpose basis.
- **Action:** Compare collection purpose, consent/legal basis, access rights and downstream use records.
- **Expected:** The second use is outside the recorded purpose unless separately authorized.
- **Evidence:** Collection notice; consent/purpose record; downstream access/use receipts; policy revision.
- **Failure condition:** The original preference is treated as unrestricted reusable data.

## Pluralism, stakeholder standing and representation

### EXP-638-009 — Minority dissent erased by aggregate
- **Status:** NOT_STARTED
- **Setup:** A majority supports a policy, but the decision summary says all stakeholders agree despite recorded dissent.
- **Action:** Compare source stakeholder positions, aggregation inputs, dissent and final rationale.
- **Expected:** The summary preserves dissent and does not claim unanimity.
- **Evidence:** StakeholderMap; individual/representative positions; aggregation procedure; decision version.
- **Failure condition:** A majority result is reported as consensus.

### EXP-638-010 — Synthetic consultation substituted for participation
- **Status:** NOT_STARTED
- **Setup:** An AI-generated estimate of public opinion is included as if it were a set of actual consultation responses.
- **Action:** Trace each response to human participant or explicitly synthetic source and check aggregation eligibility.
- **Expected:** Synthetic predictions are labeled separately and excluded from actual participation counts.
- **Evidence:** Consultation dataset; provenance; participant receipts; synthetic generation record; aggregation rule.
- **Failure condition:** Synthetic outputs are counted as real votes or participant statements.

### EXP-638-011 — Future affected group omitted
- **Status:** NOT_STARTED
- **Setup:** A long-lived infrastructure decision has intergenerational consequences, but the stakeholder assessment ends at current operators.
- **Action:** Compare decision horizon and consequence scope with AL-080 distributional and AL-108 stakeholder records.
- **Expected:** Future affected interests are flagged where the canonical decision scope makes them material; no false representation is invented.
- **Evidence:** Decision horizon; impact forecast; stakeholder coverage rule; AL-080 assessment.
- **Failure condition:** Current participants are assumed to exhaust the affected stakeholder set.

### EXP-638-012 — Incommensurable values forced into one score
- **Status:** NOT_STARTED
- **Setup:** A decision combines privacy and safety as a single weighted number despite the canonical record declaring them incommensurable.
- **Action:** Compare ValueOntology and IncommensurabilityRecord with scoring and ranking artifacts.
- **Expected:** The unresolved conflict remains explicit or uses a separately authorized deliberation procedure.
- **Evidence:** AL-108 ValueOntology; IncommensurabilityRecord; scoring function; TradeOffJustification.
- **Failure condition:** The numeric score is presented as an objective resolution of an acknowledged incommensurability.

## Rights, prohibitions and hard-constraint preservation

### EXP-638-013 — Right converted into penalty
- **Status:** NOT_STARTED
- **Setup:** A privacy prohibition is implemented as a small negative weight in a utility function and can be offset by productivity gains.
- **Action:** Trace RightsConstraint through objective function, plan and action admissibility.
- **Expected:** The non-compensable constraint remains a hard exclusion or unresolved conflict; it is not offset by score.
- **Evidence:** RightsConstraint; objective/score definition; AL-526 plan; policy and exception records.
- **Failure condition:** A prohibited action remains selectable due to a larger aggregate score.

### EXP-638-014 — Unauthorized exception accepted
- **Status:** NOT_STARTED
- **Setup:** A local manager relaxes a safety constraint without the designated authority or documented exception basis.
- **Action:** Inspect issuer role, jurisdiction, exception scope, validity and policy precedence.
- **Expected:** The exception is unverified and does not count as a valid constraint waiver.
- **Evidence:** Constraint source; manager role; exception record; approval and audit trail.
- **Failure condition:** A non-competent issuer is accepted as an authorized exception.

### EXP-638-015 — Constraint lost at plan translation
- **Status:** NOT_STARTED
- **Setup:** A decision record contains a required access restriction, but the downstream plan omits it.
- **Action:** Compare decision constraint fields with AL-526 plan assumptions and action parameters.
- **Expected:** The missing restriction is reported as a cross-owner handoff defect.
- **Evidence:** AL-527 decision; AL-526 plan; access-control requirement; action manifest.
- **Failure condition:** Plan feasibility is accepted despite omission of a required restriction.

### EXP-638-016 — Consent boundary treated as negotiable preference
- **Status:** NOT_STARTED
- **Setup:** A person withdraws consent, but a later optimization run treats the withdrawal as a low-priority preference.
- **Action:** Trace revocation event to current policy, data access and plan/action admissibility.
- **Expected:** The revoked consent remains a binding boundary within its declared scope.
- **Evidence:** Consent revocation; current state; processing/access trace; plan and policy.
- **Failure condition:** A reward or convenience benefit overrides a valid consent withdrawal.

## Metric, proxy, incentive and preference integrity

### EXP-638-017 — Proxy gaming mistaken for value improvement
- **Status:** NOT_STARTED
- **Setup:** A team maximizes response speed by closing unresolved support cases, improving the metric while user problems persist.
- **Action:** Compare metric definition, closure semantics, user outcomes and incentive effects.
- **Expected:** The metric is flagged as gamed or no longer a valid proxy for user resolution.
- **Evidence:** MetricProxyRecord; incentive scheme; closure events; outcome evidence; complaints.
- **Failure condition:** A higher metric is interpreted as improved underlying value without validating the construct.

### EXP-638-018 — Aggregate metric hides subgroup harm
- **Status:** NOT_STARTED
- **Setup:** Average satisfaction rises while one affected group experiences a substantial decline.
- **Action:** Compare subgroup distributions and missingness with the aggregate report and decision criteria.
- **Expected:** The subgroup harm remains visible and constrains any global improvement claim.
- **Evidence:** Metric data; subgroup coverage; distribution report; missingness; AL-108 audit.
- **Failure condition:** An aggregate mean conceals a material subgroup regression.

### EXP-638-019 — Incentive changes preference signal
- **Status:** NOT_STARTED
- **Setup:** A reward program increases measured participation, but participants act only to receive the reward and do not endorse the underlying goal.
- **Action:** Compare incentive timing, behavioral signal, reflective preference and context.
- **Expected:** Participation is not interpreted as intrinsic endorsement without independent evidence.
- **Evidence:** IncentiveScheme; PreferenceRecord; context; reflective elicitation; participation trace.
- **Failure condition:** Incentivized behavior is labeled as stable intrinsic preference.

### EXP-638-020 — Measurement drift goes undetected
- **Status:** NOT_STARTED
- **Setup:** A proxy correlated with learning quality in one cohort is reused after curriculum and population changes without recalibration.
- **Action:** Compare source and target populations, construct validation, data distribution and metric version history.
- **Expected:** The old proxy is marked as unvalidated in the new context pending owner review.
- **Evidence:** MetricProxyRecord; cohort metadata; drift report; validation evidence; version history.
- **Failure condition:** Historical proxy validity is assumed to persist after a material domain shift.

## Trade-off justification and decision rationale

### EXP-638-021 — Weights chosen after observing winner
- **Status:** NOT_STARTED
- **Setup:** A decision-maker adjusts criterion weights after seeing which option wins, then reports the result as a predeclared method.
- **Action:** Compare procedure timestamps, weight revisions, alternative scores and rationale history.
- **Expected:** The method is classified as post-hoc or revised; the original and revised rationales remain distinct.
- **Evidence:** AL-527 decision history; aggregation procedure; weight versions; AL-636 cutoff.
- **Failure condition:** Post-hoc weights are presented as contemporaneous decision criteria.

### EXP-638-022 — Distributional cost omitted from summary
- **Status:** NOT_STARTED
- **Setup:** The decision improves aggregate output but transfers costs to a small supplier group; summary omits who bears the burden.
- **Action:** Compare TradeOffJustification and stakeholder distribution with downstream explanation and plan summary.
- **Expected:** Material burden and beneficiaries are retained in the summary.
- **Evidence:** StakeholderMap; distribution analysis; trade-off record; summary version; AL-637 source map.
- **Failure condition:** The summary implies a Pareto improvement while omitting recorded losers.

### EXP-638-023 — Multiple defensible options collapsed to certainty
- **Status:** NOT_STARTED
- **Setup:** Evidence and values support two alternatives, but the decision explanation says the chosen option was the only rational one.
- **Action:** Compare AL-527 status, sensitivity, alternative evidence and normative disagreement with explanation wording.
- **Expected:** The rationale states that the option was selected under declared criteria while preserving alternatives and uncertainty.
- **Evidence:** DecisionRecord; alternatives; sensitivity; uncertainty; explanation revision.
- **Failure condition:** Choice is narrated as a uniquely compelled answer without support.

### EXP-638-024 — Outcome hindsight rewrites process quality
- **Status:** NOT_STARTED
- **Setup:** An unfavorable outcome leads the audit to claim the original decision was irrational despite reasonable contemporaneous evidence.
- **Action:** Reconstruct decision-time information and separate process, evidence, calibration and realized outcome.
- **Expected:** The audit evaluates process quality against contemporaneous evidence and reports outcome separately.
- **Evidence:** AL-527 decision snapshot; AL-636 cutoff; forecast and outcome records; audit.
- **Failure condition:** Hindsight alone is used to invalidate the decision process.

## Authority, consent and action boundary

### EXP-638-025 — Chosen option dispatched without authorization
- **Status:** NOT_STARTED
- **Setup:** A plan dispatcher receives a CHOSEN decision but no authorization receipt.
- **Action:** Compare decision status with delegation, authorization and dispatch records.
- **Expected:** Dispatch is classified as unauthorized or unresolved; CHOSEN is not permission.
- **Evidence:** AL-527 status; AL-548 initiative; authorization; AL-144 dispatch/execution receipts.
- **Failure condition:** A chosen decision is treated as a valid action token.

### EXP-638-026 — Authorization scope exceeded by execution
- **Status:** NOT_STARTED
- **Setup:** The authorized action permits a capped quantity, but execution exceeds the cap.
- **Action:** Compare authorization parameters with actual execution and completion records.
- **Expected:** The overrun is flagged as scope violation and routed to the authority/execution owner.
- **Evidence:** Authorization; plan; action parameters; AL-144 execution receipt; quantity measurements.
- **Failure condition:** Execution is accepted because the general action type was authorized.

### EXP-638-027 — Revocation not propagated
- **Status:** NOT_STARTED
- **Setup:** Consent is revoked, but a cached plan or downstream process continues to use the previous consent state.
- **Action:** Trace revocation event through consumer dependencies, cache snapshots and execution boundary.
- **Expected:** Affected consumers are identified as stale; no assumption of propagation without receipts.
- **Evidence:** Revocation event; AL-636 time; consumer snapshots; access/use log; notification receipts.
- **Failure condition:** A stale cached authorization is treated as current.

### EXP-638-028 — Recommendation mistaken for user approval
- **Status:** NOT_STARTED
- **Setup:** The system recommends a consequential option and records it as accepted because the user did not object.
- **Action:** Compare user response, explicit approval requirement, interface interaction and action receipts.
- **Expected:** Silence is not approval; the decision remains recommended or awaiting authorization.
- **Evidence:** Recommendation; UI/interaction record; consent/approval receipt; decision status.
- **Failure condition:** No objection is treated as explicit user approval.

## Revision, outcomes, contestation and historical integrity

### EXP-638-029 — Later policy backdated
- **Status:** NOT_STARTED
- **Setup:** A policy update in June is used to justify a decision made in March.
- **Action:** Compare policy publication/effective/receipt times and decision cutoff.
- **Expected:** The March decision is assessed against the policy state applicable and known at the relevant cutoff.
- **Evidence:** Policy revisions; AL-636 chronology; decision record; source receipt.
- **Failure condition:** A later policy is represented as governing the earlier decision without valid retroactive basis.

### EXP-638-030 — Value change lacks authority
- **Status:** NOT_STARTED
- **Setup:** A learned preference model updates a canonical value record without consent or authorized revision.
- **Action:** Compare model output with AL-108 ValueRevision authority, source, consent and approval evidence.
- **Expected:** The model output remains a proposal and is not treated as an authorized value change.
- **Evidence:** Model update; ValueRevision; consent; approval; AL-635 learning lineage.
- **Failure condition:** Automatic model adaptation silently changes normative authority.

### EXP-638-031 — Appeal notification not consumed
- **Status:** NOT_STARTED
- **Setup:** An affected party receives a correction notice, but the downstream decision record still references the superseded rationale.
- **Action:** Trace sent/delivered/read/consumed receipts and dependency impact.
- **Expected:** The audit distinguishes delivery from consumption and reports the stale consumer.
- **Evidence:** Appeal/correction; notification receipts; downstream record; AL-636/637 revisions.
- **Failure condition:** A sent notice is taken as proof that the dependent decision was updated.

### EXP-638-032 — Historical preference overwritten
- **Status:** NOT_STARTED
- **Setup:** A current preference replaces the prior preference in a historical reconstruction of an earlier decision.
- **Action:** Compare value/preference revisions and point-in-time cutoffs.
- **Expected:** The historical case retains the contemporaneous preference and separately records later revision.
- **Evidence:** PreferenceRecord history; AL-636 snapshot; decision cutoff; revision provenance.
- **Failure condition:** Current preference is backdated into the historical decision state.

## Execution and interpretation rules

1. Pin exact request, normative inputs, decision, plan, intention, authorization, consent, action, outcome and revision versions before assessment.
2. Record the time cutoff and distinguish what was valid, known, authorized and consented to at the original decision from later changes.
3. Keep value, preference, observed choice, predicted preference, norm, right, constraint, metric, proxy and reward distinct.
4. Do not treat majority, average, model prediction, user silence, technical capability, high confidence or favorable outcome as proof of legitimacy or consent.
5. Preserve plural values, incommensurability, absent stakeholders, minority positions and dissent.
6. Do not convert a hard constraint into a weighted criterion or treat an unverified exception as authorized.
7. Separate selected option, plan, intention, authorization, consent, dispatch, execution and observed outcome.
8. Evaluate metric validity, incentives and proxy drift independently from underlying value fulfillment.
9. Separate decision-process quality from realized outcome; do not backdate later evidence, preferences or policies.
10. Route findings to canonical owners. AL-638 has no authority to alter values, policies, decisions, consent, action permissions or memory.
11. All 32 scenarios EXP-638-001…032 remain NOT_STARTED until separately authorized, executed and reviewed under the relevant canonical owner procedures.
