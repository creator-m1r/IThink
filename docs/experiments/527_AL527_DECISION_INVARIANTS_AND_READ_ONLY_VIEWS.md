# AL-AR04-527 — Invariants and Read-only Decision Views

## 1. Invariant register

- **INV-527-001:** Decision status is distinct from goal, plan, intention, authorization, execution and outcome.
- **INV-527-002:** Every decision has an explicit question and bounded scope.
- **INV-527-003:** Every decision records its legitimate decision authority.
- **INV-527-004:** An advisor cannot silently become the decision owner.
- **INV-527-005:** An executor cannot silently become the decision authority.
- **INV-527-006:** An instruction is not automatically a valid decision when authority or policy conflicts.
- **INV-527-007:** A preference is not a hard constraint unless an authorized rule makes it one.
- **INV-527-008:** A prediction is not a preference or a decision.
- **INV-527-009:** A goal does not uniquely determine the decision method.
- **INV-527-010:** Inaction and delay are represented as alternatives when consequential.
- **INV-527-011:** Abstention is a valid decision status.
- **INV-527-012:** Deferral is distinct from rejection.
- **INV-527-013:** Requesting information is distinct from choosing an outcome.
- **INV-527-014:** All generated alternatives retain their provenance.
- **INV-527-015:** Alternative generation must challenge false dichotomies.
- **INV-527-016:** Status quo is considered where relevant, not privileged by default.
- **INV-527-017:** An option is not excluded merely because it is unfamiliar or inconvenient.
- **INV-527-018:** Alternatives are compared at equivalent scope and time horizon.
- **INV-527-019:** Material differences between alternatives must not be normalized away.
- **INV-527-020:** Hard constraints are distinct from soft preferences.
- **INV-527-021:** Hard-constraint exclusion requires an identifiable rule and supporting context.
- **INV-527-022:** Unknown feasibility is not treated as proven infeasibility.
- **INV-527-023:** Unknown legality is not treated as permission.
- **INV-527-024:** Safety constraints cannot be traded away by a weighted score.
- **INV-527-025:** Consent constraints cannot be compensated by expected benefit.
- **INV-527-026:** Privacy constraints cannot be overridden by convenience scoring.
- **INV-527-027:** Authority constraints cannot be overridden by predicted utility.
- **INV-527-028:** Decision criteria identify the stakeholder or authority that supplied them.
- **INV-527-029:** Criteria retain units and measurement definitions.
- **INV-527-030:** Criterion direction is explicit.
- **INV-527-031:** Criterion thresholds retain their source and rationale.
- **INV-527-032:** Empirical premises and normative premises remain distinguishable.
- **INV-527-033:** Values are not presented as empirical facts.
- **INV-527-034:** Empirical evidence cannot by itself resolve every normative conflict.
- **INV-527-035:** Conflicting stakeholder values remain visible.
- **INV-527-036:** Unspecified preferences remain unknown rather than inferred as zero.
- **INV-527-037:** Preference elicitation does not manipulate the decision owner.
- **INV-527-038:** Preference estimates are not represented as explicit user statements.
- **INV-527-039:** Preference revisions preserve history and provenance.
- **INV-527-040:** Evidence for each material premise is traceable.
- **INV-527-041:** Evidence dependence is recorded to prevent double counting.
- **INV-527-042:** Source repetition is not independent corroboration.
- **INV-527-043:** Contradictory evidence is not silently discarded.
- **INV-527-044:** Evidence freshness is evaluated relative to decision context.
- **INV-527-045:** Evidence scope is checked before transfer to a new case.
- **INV-527-046:** Missing evidence is not treated as negative evidence.
- **INV-527-047:** Uncertainty types are not collapsed into one confidence scalar.
- **INV-527-048:** Probability is not fabricated where evidence supports only qualitative uncertainty.
- **INV-527-049:** Intervals retain their bounds and interpretation.
- **INV-527-050:** Ambiguity is distinguished from randomness.
- **INV-527-051:** Model uncertainty is distinguished from parameter uncertainty.
- **INV-527-052:** Unknown unknowns are acknowledged as residual limitations, not enumerated as known facts.
- **INV-527-053:** Decision consequences are conditional on stated assumptions.
- **INV-527-054:** Predicted consequences remain predictions until observed.
- **INV-527-055:** Direct and indirect consequences are separately traceable.
- **INV-527-056:** Delayed consequences are not omitted solely due to short evaluation horizons.
- **INV-527-057:** Distributional effects across stakeholders are preserved.
- **INV-527-058:** Externalities are examined beyond the immediate system boundary.
- **INV-527-059:** Tail risks are not hidden by averages.
- **INV-527-060:** Severity and probability are not conflated.
- **INV-527-061:** Low-probability high-severity outcomes receive explicit review where relevant.
- **INV-527-062:** Risk estimates preserve uncertainty and model limitations.
- **INV-527-063:** Reversibility is an explicit decision dimension.
- **INV-527-064:** Irreversible decisions require stronger review proportional to impact.
- **INV-527-065:** Staged commitments are considered when they preserve option value.
- **INV-527-066:** Sunk costs do not justify continuation by themselves.
- **INV-527-067:** Option value is not confused with guaranteed future benefit.
- **INV-527-068:** Information acquisition has explicit expected benefit, cost and delay.
- **INV-527-069:** Value of information is conditional on possible decision changes.
- **INV-527-070:** More information is not always worth its acquisition cost.
- **INV-527-071:** Time pressure is recorded, not used as an unexamined excuse.
- **INV-527-072:** Deliberation effort is proportionate to impact, uncertainty and reversibility.
- **INV-527-073:** Decision procedures expose their assumptions.
- **INV-527-074:** No single universal scoring function is required.
- **INV-527-075:** Weighted sums are used only when criterion commensurability and weights are justified.
- **INV-527-076:** Normalization choices are documented.
- **INV-527-077:** Changing units must not silently change a decision.
- **INV-527-078:** Dominance is asserted only across comparable criteria and scopes.
- **INV-527-079:** Dominated-option removal preserves the comparison evidence.
- **INV-527-080:** Pareto-incomparable options remain distinct.
- **INV-527-081:** A Pareto frontier does not itself select a unique option.
- **INV-527-082:** Lexicographic ordering requires explicit priority authority.
- **INV-527-083:** Threshold rules retain threshold provenance.
- **INV-527-084:** Outranking methods disclose incomparability and veto rules.
- **INV-527-085:** Constraint satisfaction precedes preference optimization where constraints are hard.
- **INV-527-086:** Feasibility and desirability are separate assessments.
- **INV-527-087:** An alternative can be desirable but infeasible.
- **INV-527-088:** An alternative can be feasible but undesirable.
- **INV-527-089:** An alternative can remain undecidable with current information.
- **INV-527-090:** Decision quality is not inferred solely from eventual outcome.
- **INV-527-091:** Good process can yield an adverse outcome under uncertainty.
- **INV-527-092:** Fortunate outcome does not prove sound reasoning.
- **INV-527-093:** Outcome evaluation uses the forecast and information available at decision time.
- **INV-527-094:** Retrospective knowledge is not attributed to the original decision maker.
- **INV-527-095:** Decision rationale is immutable as historical record; corrections are appended.
- **INV-527-096:** Revised decisions create new versions linked to prior decisions.
- **INV-527-097:** Superseded decisions remain auditable subject to retention and deletion policy.
- **INV-527-098:** Decision expiry is explicit when context can change.
- **INV-527-099:** Review triggers are observable or explicitly judgment-based.
- **INV-527-100:** New evidence triggers reconsideration only when relevant to the decision.
- **INV-527-101:** Not every new fact invalidates an existing decision.
- **INV-527-102:** Context drift is monitored against decision assumptions.
- **INV-527-103:** Decision reversal records authority, evidence and consequences.
- **INV-527-104:** Execution failure does not automatically prove the decision was irrational.
- **INV-527-105:** Decision non-execution is not represented as execution.
- **INV-527-106:** Decision approval is not equivalent to execution authorization.
- **INV-527-107:** Decision selection cannot grant itself external-action permission.
- **INV-527-108:** Consequential action routes through AL-144 authorization boundaries.
- **INV-527-109:** Physical action requires domain-specific safety controls.
- **INV-527-110:** Financial action requires applicable account and approval boundaries.
- **INV-527-111:** Medical and legal decisions retain qualified human authority boundaries.
- **INV-527-112:** Sensitive personal attributes are not inferred to personalize decision weights.
- **INV-527-113:** Stakeholder identity data is minimized and access-controlled.
- **INV-527-114:** Decision records disclose only information authorized for the audience.
- **INV-527-115:** Privacy constraints are not overridden by audit convenience.
- **INV-527-116:** Deletion obligations apply to decision records and derived copies.
- **INV-527-117:** Where lawful deletion conflicts with historical traceability, policy-defined redaction or tombstone semantics apply.
- **INV-527-118:** Simulated decisions remain in hypothetical branches.
- **INV-527-119:** Simulation results do not mutate canonical world facts.
- **INV-527-120:** Counterfactual alternatives are not reported as events that occurred.
- **INV-527-121:** Generated alternatives are labeled as generated proposals.
- **INV-527-122:** Human-provided alternatives retain attribution.
- **INV-527-123:** AI recommendations are labeled as recommendations.
- **INV-527-124:** Recommendation confidence does not imply authority.
- **INV-527-125:** An AI cannot fabricate consent or stakeholder approval.
- **INV-527-126:** An AI cannot conceal material uncertainty to improve acceptance.
- **INV-527-127:** An AI cannot present one value judgment as universally optimal.
- **INV-527-128:** An AI must disclose when no admissible alternative is established.
- **INV-527-129:** An AI must be able to return no recommendation.
- **INV-527-130:** An AI must explain the basis and limits of its recommendation.
- **INV-527-131:** Decision explanations preserve material trade-offs.
- **INV-527-132:** Explanation fluency is not evidence of correctness.
- **INV-527-133:** Rationale must link to source evidence and decision criteria.
- **INV-527-134:** Counterarguments are recorded when material.
- **INV-527-135:** Dissent is not erased by consensus summaries.
- **INV-527-136:** Group consensus is not proof of truth.
- **INV-527-137:** Majority preference does not automatically override rights or hard constraints.
- **INV-527-138:** Conflicts of interest are disclosed where known.
- **INV-527-139:** Decision-owner preferences are not inferred from demographic proxies.
- **INV-527-140:** Anchoring checks compare independent baselines where possible.
- **INV-527-141:** Availability checks seek base-rate and missing-case evidence.
- **INV-527-142:** Confirmation-bias checks seek disconfirming evidence.
- **INV-527-143:** Status-quo bias checks compare change and non-change symmetrically.
- **INV-527-144:** Sunk-cost checks exclude unrecoverable past expenditure from prospective benefit.
- **INV-527-145:** Overconfidence checks compare stated confidence with calibration evidence where available.
- **INV-527-146:** Group conformity checks preserve independent judgments when needed.
- **INV-527-147:** Bias labels are hypotheses for review, not diagnoses of a person.
- **INV-527-148:** Behavioral observations do not justify sensitive psychological profiling.
- **INV-527-149:** Decision heuristics are context-dependent strategies, not universal defects.
- **INV-527-150:** Bounded rationality is explicit in time and compute budgets.
- **INV-527-151:** Resource exhaustion yields a bounded unresolved status, not fabricated certainty.
- **INV-527-152:** Search stopping criteria are recorded.
- **INV-527-153:** An arbitrary search cutoff is not called optimality.
- **INV-527-154:** Approximate choice is labeled as approximate.
- **INV-527-155:** Decision strategy adapts to problem structure and available resources.
- **INV-527-156:** Strategy switching preserves prior comparisons.
- **INV-527-157:** Metareasoning cost is included in decision effort.
- **INV-527-158:** Additional analysis is justified by expected decision relevance.
- **INV-527-159:** Low-impact reversible decisions may use lightweight procedures.
- **INV-527-160:** High-impact irreversible decisions require stronger evidence and review.
- **INV-527-161:** Emergency procedures preserve exceptional authority and audit records.
- **INV-527-162:** Emergency shortcuts do not silently become normal policy.
- **INV-527-163:** Decision deadlines and expiry use explicit time semantics.
- **INV-527-164:** Temporal evidence is aligned to the decision time.
- **INV-527-165:** Future information is excluded from as-of decision reconstruction.
- **INV-527-166:** Conflicting clocks and time zones remain explicit.
- **INV-527-167:** Decision dependencies are linked to AL-526 goal and plan records.
- **INV-527-168:** Decision criteria do not duplicate AL-526 goal acceptance criteria.
- **INV-527-169:** AL-526 owns plan construction and execution monitoring, not decision authority semantics.
- **INV-527-170:** AL-527 owns deliberation and choice semantics, not canonical world state.
- **INV-527-171:** AL-113 remains owner of canonical world state.
- **INV-527-172:** AL-512 remains owner of reality correspondence and claim qualification.
- **INV-527-173:** AL-520 remains owner of evidence synthesis and source dependence.
- **INV-527-174:** AL-521 remains owner of contradiction representation and reconciliation governance.
- **INV-527-175:** AL-522 remains owner of causal mechanism and intervention semantics.
- **INV-527-176:** AL-523 remains owner of dynamic world state and predictive simulation.
- **INV-527-177:** AL-524 remains owner of attention and information acquisition.
- **INV-527-178:** AL-525 remains owner of memory lifecycle and consolidation.
- **INV-527-179:** AL-435 remains owner of epistemic-state and metacognitive awareness.
- **INV-527-180:** AL-041 remains owner of interpretation and conclusion calibration.
- **INV-527-181:** AL-477 remains owner of scientific and mechanistic validity.
- **INV-527-182:** AL-144 remains owner of internal computation and decision/execution provenance.
- **INV-527-183:** Ownership boundaries are not bypassed by calling a process a decision step.
- **INV-527-184:** Decision provenance links initiating request to final status.
- **INV-527-185:** Decision provenance records model and policy revisions used.
- **INV-527-186:** Decision provenance records who reviewed and approved each stage.
- **INV-527-187:** Read-only decision views cannot mutate records.
- **INV-527-188:** Read-only views preserve provenance and uncertainty.
- **INV-527-189:** Decision summaries retain links to material dissent and caveats.
- **INV-527-190:** Decision IDs are stable and revisions are explicit.
- **INV-527-191:** Duplicate decisions are linked rather than silently merged.
- **INV-527-192:** Decision deduplication preserves context differences.
- **INV-527-193:** Decision categories do not imply fixed moral or legal status.
- **INV-527-194:** Unresolved ambiguity remains explicit.
- **INV-527-195:** Decision records distinguish observation, inference, hypothesis and simulation.
- **INV-527-196:** Decision records distinguish source quotation from model interpretation.
- **INV-527-197:** Decision owners can correct factual premises through versioned updates.
- **INV-527-198:** Decision owners can reject a recommendation without penalty or coercion.
- **INV-527-199:** User approval is not presumed from silence.
- **INV-527-200:** Silence is not consent.
- **INV-527-201:** Default choices are disclosed as defaults.
- **INV-527-202:** Defaults are not represented as user preferences.
- **INV-527-203:** Recommendations do not exploit urgency or emotional framing.
- **INV-527-204:** Decision support should reduce cognitive burden without hiding dimensions.
- **INV-527-205:** Reducing displayed criteria must preserve access to omitted criteria.
- **INV-527-206:** Summaries disclose the selection and aggregation method.
- **INV-527-207:** Multi-criteria comparison must not collapse incomparable values into one score without authorization.
- **INV-527-208:** Pareto analysis must disclose its criterion set and assumptions.
- **INV-527-209:** Preference weights must disclose elicitation method and uncertainty.
- **INV-527-210:** Decision models are tested for sensitivity to arbitrary scaling.
- **INV-527-211:** Decision models are tested for rank reversal where applicable.
- **INV-527-212:** Decision models are tested for missing alternatives and framing effects.
- **INV-527-213:** Decision models are tested for correlated criteria and double counting.
- **INV-527-214:** Decision models are tested for distributional and subgroup effects where lawful and relevant.
- **INV-527-215:** Decision models are not assumed neutral merely because they are mathematical.
- **INV-527-216:** Decision algorithms do not learn personal preferences from protected or sensitive traits.
- **INV-527-217:** Learning from outcomes separates preference learning from factual model learning.
- **INV-527-218:** Preference learning requires authorized feedback and explicit uncertainty.
- **INV-527-219:** Feedback is not interpreted as endorsement of every component of a prior choice.
- **INV-527-220:** Decision logs avoid retaining unnecessary personal data.
- **INV-527-221:** Long-term decision learning stores generalized procedures only with provenance and validation.
- **INV-527-222:** Historical preference snapshots are time-bounded.
- **INV-527-223:** Current preference does not rewrite prior preference state.
- **INV-527-224:** Conflicting preferences across contexts are not averaged without justification.
- **INV-527-225:** Decision criteria can be context-specific.
- **INV-527-226:** Stakeholder weights require explicit authority and normative justification.
- **INV-527-227:** Unweighted comparison is allowed when weights are unknown.
- **INV-527-228:** Equal weights are not assumed neutral.
- **INV-527-229:** Decision support does not manufacture consensus.
- **INV-527-230:** Decision support may present multiple defensible choices.
- **INV-527-231:** An unresolved trade-off is an acceptable output.
- **INV-527-232:** An explicit request for human judgment is an acceptable output.
- **INV-527-233:** Decision review has an accountable owner.
- **INV-527-234:** Decision closure records the reason for closure.
- **INV-527-235:** Decision reopening records the trigger.
- **INV-527-236:** Decision records distinguish rejected alternatives from unexamined alternatives.
- **INV-527-237:** Alternative omission is itself auditable.
- **INV-527-238:** Decision recommendations include conditions under which they cease to apply.
- **INV-527-239:** Decision quality review considers process, evidence, calibration and outcome separately.
- **INV-527-240:** Calibration data are not inferred from a single outcome.
- **INV-527-241:** Decision performance metrics disclose selection effects.
- **INV-527-242:** Metrics do not reward unsafe shortcuts or concealment.
- **INV-527-243:** Decision speed is not the sole quality measure.
- **INV-527-244:** Decision consistency is not the sole quality measure.
- **INV-527-245:** Decision rationality is not reduced to maximizing a single scalar.
- **INV-527-246:** Reasonableness and formal optimization are distinct evaluation lenses.
- **INV-527-247:** Decision explanations are audience-appropriate but not materially misleading.
- **INV-527-248:** Translation and summarization preserve uncertainty and dissent.
- **INV-527-249:** Any automated transformation retains links to original decision record.
- **INV-527-250:** An interface cannot imply a decision was made when only a draft exists.
- **INV-527-251:** Draft recommendation remains non-binding.
- **INV-527-252:** Approved decision remains distinct from implementation status.
- **INV-527-253:** Implementation completion remains distinct from outcome achievement.
- **INV-527-254:** Outcome evidence can challenge the underlying model without erasing history.
- **INV-527-255:** Unexpected consequences are recorded as learning signals.
- **INV-527-256:** Near misses are recorded where permitted and relevant.
- **INV-527-257:** Decision review does not blame individuals solely from hindsight.
- **INV-527-258:** Model updates require separate governance and validation.
- **INV-527-259:** Self-modification is not authorized by decision outcome data.
- **INV-527-260:** Decision algorithms cannot alter their own authority boundaries.
- **INV-527-261:** Decision process cannot silently modify user goals.
- **INV-527-262:** Decision process cannot silently modify canonical facts.
- **INV-527-263:** Decision process cannot silently modify memory retention policy.
- **INV-527-264:** Decision process cannot silently authorize data acquisition.
- **INV-527-265:** Decision process cannot silently authorize experiments.
- **INV-527-266:** Decision process cannot silently authorize physical execution.
- **INV-527-267:** Decision process cannot silently authorize external communications.
- **INV-527-268:** Decision process cannot silently authorize financial transactions.
- **INV-527-269:** Decision process cannot silently authorize deletion.
- **INV-527-270:** Decision process preserves reversibility and stop options where possible.
- **INV-527-271:** Escalation is required when authority, safety or rights are unresolved.
- **INV-527-272:** Uncertainty and dissent are surfaced before irreversible commitment.
- **INV-527-273:** Final choice rationale records why other admissible options were not selected.
- **INV-527-274:** Decision result has explicit validity interval or review condition.
- **INV-527-275:** Decision status is queryable as-of a specified time.
- **INV-527-276:** Decision record includes evidence cutoff for historical reconstruction.
- **INV-527-277:** Decision summaries distinguish facts known then from facts learned later.
- **INV-527-278:** All decision procedures have defined failure and termination behavior.
- **INV-527-279:** All decision invariants are testable or explicitly marked as governance obligations.
- **INV-527-280:** All scenarios remain unexecuted until a future validation implementation exists.

## 2. Read-only views

### V527.01 — Decision register

Decision question, owner, authority, status, scope, version and review trigger.

**Access contract:** read-only; revision-pinned; permission-filtered; uncertainty- and provenance-preserving; no write, approval or execution side effect.
### V527.02 — Alternative comparison

Alternatives, hard constraints, criterion values, uncertainty, dominance and incomparability.

**Access contract:** read-only; revision-pinned; permission-filtered; uncertainty- and provenance-preserving; no write, approval or execution side effect.
### V527.03 — Evidence and premise ledger

Material premises, source lineage, temporal scope, dependence and contradiction references.

**Access contract:** read-only; revision-pinned; permission-filtered; uncertainty- and provenance-preserving; no write, approval or execution side effect.
### V527.04 — Consequence and risk map

Direct/indirect effects, stakeholders, externalities, tail risks and reversibility.

**Access contract:** read-only; revision-pinned; permission-filtered; uncertainty- and provenance-preserving; no write, approval or execution side effect.
### V527.05 — Preference and value map

Explicit preferences, normative criteria, thresholds, source authority and unresolved conflicts.

**Access contract:** read-only; revision-pinned; permission-filtered; uncertainty- and provenance-preserving; no write, approval or execution side effect.
### V527.06 — Bias and adversarial review

Bias-check hypotheses, counterarguments, omitted alternatives and dissent.

**Access contract:** read-only; revision-pinned; permission-filtered; uncertainty- and provenance-preserving; no write, approval or execution side effect.
### V527.07 — Decision provenance timeline

Decision revisions, reviewers, handoffs, authorization references and execution evidence.

**Access contract:** read-only; revision-pinned; permission-filtered; uncertainty- and provenance-preserving; no write, approval or execution side effect.
### V527.08 — Outcome and reconsideration monitor

Expected/observed outcomes, validity conditions, drift, expiry and reopening triggers.

**Access contract:** read-only; revision-pinned; permission-filtered; uncertainty- and provenance-preserving; no write, approval or execution side effect.
