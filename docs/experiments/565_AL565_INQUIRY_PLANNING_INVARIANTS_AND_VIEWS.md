# AL-565 — Invariants and read-only views

**Layer:** L1 documentary specification. **Canonical writes:** prohibited. **Validation:** all future scenarios must preserve the evidence/design/authorization distinctions.

## 1. Invariants

### INV-565-001 — Inquiry identity and provenance

Every inquiry has an immutable identity and revision lineage.

### INV-565-002 — Inquiry identity and provenance

The initiating question is preserved verbatim alongside normalized forms.

### INV-565-003 — Inquiry identity and provenance

Every target claim resolves to a versioned source claim.

### INV-565-004 — Inquiry identity and provenance

The owner of an inquiry is explicit.

### INV-565-005 — Inquiry identity and provenance

The intended use of evidence is recorded separately from the scientific question.

### INV-565-006 — Inquiry identity and provenance

Every evidence gap has a typed classification.

### INV-565-007 — Inquiry identity and provenance

A gap classification retains its supporting rationale.

### INV-565-008 — Inquiry identity and provenance

Unknown fields are never silently populated by inference.

### INV-565-009 — Inquiry identity and provenance

The inquiry context includes domain and relevant jurisdiction.

### INV-565-010 — Inquiry identity and provenance

Population and unit of analysis are explicit when applicable.

### INV-565-011 — Inquiry identity and provenance

The time horizon is explicit when applicable.

### INV-565-012 — Inquiry identity and provenance

Every derived inquiry variable retains its source lineage.

### INV-565-013 — Inquiry identity and provenance

Raw evidence references remain immutable.

### INV-565-014 — Inquiry identity and provenance

Evidence timestamps distinguish event time from recording time.

### INV-565-015 — Inquiry identity and provenance

Every inquiry records its creation and modification times.

### INV-565-016 — Inquiry identity and provenance

The source of a request is retained without treating authority as truth.

### INV-565-017 — Inquiry identity and provenance

Conflicting source claims remain separately addressable.

### INV-565-018 — Inquiry identity and provenance

A revised question creates a new revision rather than overwriting history.

### INV-565-019 — Inquiry identity and provenance

Inquiry closure preserves unresolved subquestions.

### INV-565-020 — Inquiry identity and provenance

A claim's scope is not expanded by a new inquiry without review.

### INV-565-021 — Inquiry identity and provenance

Data licensing and privacy constraints attach to the inquiry.

### INV-565-022 — Inquiry identity and provenance

Every imported dataset has a provenance manifest.

### INV-565-023 — Inquiry identity and provenance

The inquiry can represent multiple simultaneous gap types.

### INV-565-024 — Inquiry identity and provenance

An inquiry can be deferred without being marked resolved.

### INV-565-025 — Inquiry identity and provenance

Audit records preserve accepted and rejected plan alternatives.

### INV-565-026 — Objective and hypothesis discipline

Every inquiry declares its primary objective class.

### INV-565-027 — Objective and hypothesis discipline

Information acquisition and decision improvement are distinct objectives.

### INV-565-028 — Objective and hypothesis discipline

A hypothesis set preserves a null or baseline alternative when meaningful.

### INV-565-029 — Objective and hypothesis discipline

The hypothesis set records whether it is believed exhaustive.

### INV-565-030 — Objective and hypothesis discipline

Each hypothesis has a precise scope and operational implications.

### INV-565-031 — Objective and hypothesis discipline

Competing hypotheses are not merged merely because their names are similar.

### INV-565-032 — Objective and hypothesis discipline

Every testable hypothesis exposes at least one potential discriminating prediction.

### INV-565-033 — Objective and hypothesis discipline

Predictions shared by all candidates are not treated as discriminating evidence.

### INV-565-034 — Objective and hypothesis discipline

A hypothesis may remain untestable with current permitted actions.

### INV-565-035 — Objective and hypothesis discipline

A model-misspecification alternative is considered where relevant.

### INV-565-036 — Objective and hypothesis discipline

Nuisance parameters are distinguished from target parameters.

### INV-565-037 — Objective and hypothesis discipline

A confirmatory hypothesis is distinguished from an exploratory idea.

### INV-565-038 — Objective and hypothesis discipline

The target estimand is fixed before estimator selection.

### INV-565-039 — Objective and hypothesis discipline

A decision objective names its loss or utility function.

### INV-565-040 — Objective and hypothesis discipline

A scientific question is not replaced by an easier proxy objective without disclosure.

### INV-565-041 — Objective and hypothesis discipline

An absence of evidence is not encoded as evidence of absence.

### INV-565-042 — Objective and hypothesis discipline

A negative hypothesis is not assumed to be the default truth.

### INV-565-043 — Objective and hypothesis discipline

Hypothesis generation provenance is retained.

### INV-565-044 — Objective and hypothesis discipline

The system can return insufficiently specified question.

### INV-565-045 — Objective and hypothesis discipline

The system can return no feasible discriminating experiment.

### INV-565-046 — Objective and hypothesis discipline

A hypothesis revision records the evidence and reasoning that motivated it.

### INV-565-047 — Objective and hypothesis discipline

Prior beliefs are not represented as observed data.

### INV-565-048 — Objective and hypothesis discipline

Alternative model families remain available under model uncertainty.

### INV-565-049 — Objective and hypothesis discipline

The value of an inquiry is scoped to its stated use.

### INV-565-050 — Objective and hypothesis discipline

The inquiry can terminate with unresolved uncertainty.

### INV-565-051 — Design space and feasibility

Every candidate design has an explicit design-space representation.

### INV-565-052 — Design space and feasibility

Design factors and levels have units and valid ranges.

### INV-565-053 — Design space and feasibility

Experimental units and allocation units are distinguished.

### INV-565-054 — Design space and feasibility

The unit of analysis is declared.

### INV-565-055 — Design space and feasibility

Randomization unit is explicit when randomization is used.

### INV-565-056 — Design space and feasibility

Sampling frame and inclusion criteria are specified.

### INV-565-057 — Design space and feasibility

Candidate actions are typed as observation, measurement, simulation or intervention.

### INV-565-058 — Design space and feasibility

Simulation is not treated as physical data acquisition.

### INV-565-059 — Design space and feasibility

Hard legal constraints are evaluated before ranking.

### INV-565-060 — Design space and feasibility

Ethical and consent constraints are evaluated before ranking.

### INV-565-061 — Design space and feasibility

Safety constraints are non-compensable by utility scores.

### INV-565-062 — Design space and feasibility

Equipment availability is checked for a proposed physical protocol.

### INV-565-063 — Design space and feasibility

Personnel competency requirements are explicit.

### INV-565-064 — Design space and feasibility

Environmental constraints are explicit when relevant.

### INV-565-065 — Design space and feasibility

A candidate with unknown authorization is not READY_FOR_APPROVAL.

### INV-565-066 — Design space and feasibility

A candidate outside resource limits is marked infeasible or deferred.

### INV-565-067 — Design space and feasibility

Design feasibility assumptions are recorded.

### INV-565-068 — Design space and feasibility

The design includes a protocol version.

### INV-565-069 — Design space and feasibility

Changes to design factors create a new design revision.

### INV-565-070 — Design space and feasibility

Candidate designs retain reasons for rejection.

### INV-565-071 — Design space and feasibility

A design space may be partially enumerated and marked incomplete.

### INV-565-072 — Design space and feasibility

A design is not declared optimal over an incomplete space without qualification.

### INV-565-073 — Design space and feasibility

The system distinguishes a proposed design from an approved protocol.

### INV-565-074 — Design space and feasibility

The system distinguishes approved protocol from executed experiment.

### INV-565-075 — Design space and feasibility

All candidate actions retain their originating inquiry ID.

### INV-565-076 — Information value and decision theory

Expected information gain states the target random variable or hypothesis.

### INV-565-077 — Information value and decision theory

The prior or initial uncertainty model is recorded when used.

### INV-565-078 — Information value and decision theory

The predictive distribution is recorded when used.

### INV-565-079 — Information value and decision theory

The likelihood or data-generating model is versioned.

### INV-565-080 — Information value and decision theory

The utility functional is explicitly defined.

### INV-565-081 — Information value and decision theory

The numerical approximation method is documented.

### INV-565-082 — Information value and decision theory

Monte Carlo sample count and random seed are recorded when applicable.

### INV-565-083 — Information value and decision theory

Numerical error or approximation uncertainty is reported.

### INV-565-084 — Information value and decision theory

Information gain is not equated with truth probability.

### INV-565-085 — Information value and decision theory

Information gain is not equated with decision value.

### INV-565-086 — Information value and decision theory

Expected utility is reported separately from expected information gain.

### INV-565-087 — Information value and decision theory

Expected regret reduction is separately identified.

### INV-565-088 — Information value and decision theory

Value of information states the decision it may change.

### INV-565-089 — Information value and decision theory

The objective weights are visible and versioned.

### INV-565-090 — Information value and decision theory

Hard constraints are not represented as soft penalties alone.

### INV-565-091 — Information value and decision theory

Pareto-inferior candidates are identified only under declared criteria.

### INV-565-092 — Information value and decision theory

Trade-offs remain visible in a multi-objective ranking.

### INV-565-093 — Information value and decision theory

Ranking sensitivity to weights is evaluated.

### INV-565-094 — Information value and decision theory

Model uncertainty is considered in robust design analysis.

### INV-565-095 — Information value and decision theory

A design is not ranked using an uncalibrated confidence score alone.

### INV-565-096 — Information value and decision theory

The utility function's units and interpretation are documented.

### INV-565-097 — Information value and decision theory

The expected outcome distribution is conditional on model assumptions.

### INV-565-098 — Information value and decision theory

The method handles zero-probability or unsupported outcomes explicitly.

### INV-565-099 — Information value and decision theory

A design can be selected for robustness rather than nominal optimality.

### INV-565-100 — Information value and decision theory

The final recommendation exposes its assumptions and limitations.

### INV-565-101 — Sampling, randomization and controls

Sample-size rationale is linked to target precision or power.

### INV-565-102 — Sampling, randomization and controls

Minimum relevant effect is stated when power-based design is used.

### INV-565-103 — Sampling, randomization and controls

Multiplicity is considered for multiple primary tests.

### INV-565-104 — Sampling, randomization and controls

Attrition and missing outcomes are included in planning.

### INV-565-105 — Sampling, randomization and controls

Randomization procedure is reproducible and auditable.

### INV-565-106 — Sampling, randomization and controls

Allocation concealment is specified where relevant.

### INV-565-107 — Sampling, randomization and controls

Blocking factors are chosen before outcome inspection.

### INV-565-108 — Sampling, randomization and controls

Stratification variables and strata are defined.

### INV-565-109 — Sampling, randomization and controls

Control groups have a stated inferential purpose.

### INV-565-110 — Sampling, randomization and controls

Negative controls are tied to a specific bias or artifact threat.

### INV-565-111 — Sampling, randomization and controls

Positive controls test a declared system capability.

### INV-565-112 — Sampling, randomization and controls

Placebo or sham controls have a justified role.

### INV-565-113 — Sampling, randomization and controls

Active controls define the comparison treatment.

### INV-565-114 — Sampling, randomization and controls

Baseline measurements have timing and protocol definitions.

### INV-565-115 — Sampling, randomization and controls

Repeated measures account for within-unit dependence.

### INV-565-116 — Sampling, randomization and controls

Cluster assignment and cluster analysis are distinguished.

### INV-565-117 — Sampling, randomization and controls

Interference assumptions are explicit.

### INV-565-118 — Sampling, randomization and controls

Carryover and washout are considered in crossover designs.

### INV-565-119 — Sampling, randomization and controls

Factorial aliasing is evaluated in fractional designs.

### INV-565-120 — Sampling, randomization and controls

Adaptive allocation rules are prespecified.

### INV-565-121 — Sampling, randomization and controls

Optional stopping implications are addressed.

### INV-565-122 — Sampling, randomization and controls

Sampling windows are justified by the target process.

### INV-565-123 — Sampling, randomization and controls

Selection probabilities are retained when sampling is adaptive.

### INV-565-124 — Sampling, randomization and controls

Control absence is documented as a limitation.

### INV-565-125 — Sampling, randomization and controls

The analysis plan matches the randomization and sampling design.

### INV-565-126 — Measurement and data integrity

Every instrument has identity and version.

### INV-565-127 — Measurement and data integrity

Calibration status is recorded at measurement time.

### INV-565-128 — Measurement and data integrity

Measurement resolution and detection limits are explicit.

### INV-565-129 — Measurement and data integrity

Measurement range is checked against expected values.

### INV-565-130 — Measurement and data integrity

Measurement units are dimensionally compatible with analysis variables.

### INV-565-131 — Measurement and data integrity

Sampling frequency and timing are specified.

### INV-565-132 — Measurement and data integrity

Operator identity or role is retained when relevant.

### INV-565-133 — Measurement and data integrity

Measurement protocol is versioned.

### INV-565-134 — Measurement and data integrity

Raw measurements are retained separately from transformed data.

### INV-565-135 — Measurement and data integrity

Data transformations are reproducible and versioned.

### INV-565-136 — Measurement and data integrity

Integrity hashes or equivalent checks protect acquired files where feasible.

### INV-565-137 — Measurement and data integrity

Chain of custody records transfer and access events.

### INV-565-138 — Measurement and data integrity

Data access is restricted according to privacy and authorization.

### INV-565-139 — Measurement and data integrity

Consent scope is linked to collected data.

### INV-565-140 — Measurement and data integrity

Data retention and deletion requirements are explicit.

### INV-565-141 — Measurement and data integrity

Missingness and censoring are represented distinctly.

### INV-565-142 — Measurement and data integrity

Instrument drift is monitored where relevant.

### INV-565-143 — Measurement and data integrity

Reference standards are identified.

### INV-565-144 — Measurement and data integrity

Replicate measurements preserve replicate identity.

### INV-565-145 — Measurement and data integrity

Outlier rules are prespecified or labeled exploratory.

### INV-565-146 — Measurement and data integrity

Data exclusions retain reason and responsible reviewer.

### INV-565-147 — Measurement and data integrity

Data corrections preserve original value and correction history.

### INV-565-148 — Measurement and data integrity

Acquisition failures remain recorded.

### INV-565-149 — Measurement and data integrity

Derived datasets retain links to raw evidence.

### INV-565-150 — Measurement and data integrity

No synthetic datum is mislabeled as empirical observation.

### INV-565-151 — Preregistration, analysis and adaptation

Confirmatory hypotheses are registered before outcome inspection.

### INV-565-152 — Preregistration, analysis and adaptation

Primary outcomes are registered before data collection or access where feasible.

### INV-565-153 — Preregistration, analysis and adaptation

Secondary outcomes are distinguished from primary outcomes.

### INV-565-154 — Preregistration, analysis and adaptation

Sample-size rationale is frozen in the preregistered plan.

### INV-565-155 — Preregistration, analysis and adaptation

Exclusion criteria are declared before unblinded analysis.

### INV-565-156 — Preregistration, analysis and adaptation

Missing-data handling is declared before outcome inspection.

### INV-565-157 — Preregistration, analysis and adaptation

Multiplicity strategy is prespecified.

### INV-565-158 — Preregistration, analysis and adaptation

Analysis code or decision rules are versioned before confirmatory analysis.

### INV-565-159 — Preregistration, analysis and adaptation

Exploratory analyses are labeled exploratory.

### INV-565-160 — Preregistration, analysis and adaptation

Protocol deviations record time, author and rationale.

### INV-565-161 — Preregistration, analysis and adaptation

The record states whether outcomes were already inspected when a deviation occurred.

### INV-565-162 — Preregistration, analysis and adaptation

Adaptive design rules define allowed interim decisions.

### INV-565-163 — Preregistration, analysis and adaptation

Interim analysis timing and thresholds are specified.

### INV-565-164 — Preregistration, analysis and adaptation

Adaptive allocation preserves assignment history.

### INV-565-165 — Preregistration, analysis and adaptation

A protocol amendment creates a new revision.

### INV-565-166 — Preregistration, analysis and adaptation

Post hoc changes cannot overwrite the original preregistration.

### INV-565-167 — Preregistration, analysis and adaptation

Optional stopping is modeled or explicitly constrained.

### INV-565-168 — Preregistration, analysis and adaptation

Blinding status and unblinding events are recorded.

### INV-565-169 — Preregistration, analysis and adaptation

Data leakage between discovery and validation is checked.

### INV-565-170 — Preregistration, analysis and adaptation

Analysis reproduces the declared estimand.

### INV-565-171 — Preregistration, analysis and adaptation

A confirmatory result is not claimed after undisclosed outcome-driven redesign.

### INV-565-172 — Preregistration, analysis and adaptation

The system can report protocol incompleteness.

### INV-565-173 — Preregistration, analysis and adaptation

An analysis may be invalidated by a critical protocol violation.

### INV-565-174 — Preregistration, analysis and adaptation

Independent review decisions are retained.

### INV-565-175 — Preregistration, analysis and adaptation

Reanalysis preserves the original published or registered result.

### INV-565-176 — Replication and evidence interpretation

Technical repeats are not labeled independent replications.

### INV-565-177 — Replication and evidence interpretation

Independent replication records laboratory, operator or cohort independence.

### INV-565-178 — Replication and evidence interpretation

Replication protocol differences are documented.

### INV-565-179 — Replication and evidence interpretation

A failed replication is retained as evidence.

### INV-565-180 — Replication and evidence interpretation

A successful replication does not prove universal validity.

### INV-565-181 — Replication and evidence interpretation

External validation is distinct from internal validation.

### INV-565-182 — Replication and evidence interpretation

Negative and null results are preserved.

### INV-565-183 — Replication and evidence interpretation

A non-significant result is not interpreted as zero effect without precision analysis.

### INV-565-184 — Replication and evidence interpretation

Equivalence claims require declared equivalence bounds.

### INV-565-185 — Replication and evidence interpretation

Inconclusive results remain inconclusive.

### INV-565-186 — Replication and evidence interpretation

Protocol fidelity is assessed before interpreting a failed result.

### INV-565-187 — Replication and evidence interpretation

Adverse events are recorded and escalated.

### INV-565-188 — Replication and evidence interpretation

Publication status does not determine evidence truth status.

### INV-565-189 — Replication and evidence interpretation

Selective reporting risks are audited.

### INV-565-190 — Replication and evidence interpretation

Evidence update preserves prior state and update rationale.

### INV-565-191 — Replication and evidence interpretation

Bayesian updates record prior and likelihood assumptions.

### INV-565-192 — Replication and evidence interpretation

Frequentist intervals record method and coverage interpretation.

### INV-565-193 — Replication and evidence interpretation

Evidence strength is not measured by citation count alone.

### INV-565-194 — Replication and evidence interpretation

Independent data provenance is checked before calling replication independent.

### INV-565-195 — Replication and evidence interpretation

A result's generalization scope is explicit.

### INV-565-196 — Replication and evidence interpretation

A replication can motivate a new inquiry without rewriting the old one.

### INV-565-197 — Replication and evidence interpretation

Contradictory results route to AL-562.

### INV-565-198 — Replication and evidence interpretation

Evidence candidates are not automatically canonical facts.

### INV-565-199 — Replication and evidence interpretation

Study limitations accompany every accepted result.

### INV-565-200 — Replication and evidence interpretation

Evidence can support, weaken or leave a claim unchanged.

### INV-565-201 — Stopping, safety and governance

Stopping criteria are declared before execution where feasible.

### INV-565-202 — Stopping, safety and governance

Precision-based stopping states the target interval width or error tolerance.

### INV-565-203 — Stopping, safety and governance

Information-based stopping states the target and calculation method.

### INV-565-204 — Stopping, safety and governance

Futility stopping has a declared rule and review path.

### INV-565-205 — Stopping, safety and governance

Safety stopping overrides scientific utility.

### INV-565-206 — Stopping, safety and governance

Resource stopping records exhausted resource and remaining uncertainty.

### INV-565-207 — Stopping, safety and governance

A paused study retains a resumable state and reason.

### INV-565-208 — Stopping, safety and governance

A cancelled study preserves collected evidence and protocol history.

### INV-565-209 — Stopping, safety and governance

Authorization is specific to the study revision and action scope.

### INV-565-210 — Stopping, safety and governance

Approval cannot be inferred from prior unrelated approval.

### INV-565-211 — Stopping, safety and governance

Human consent is not inferred from data availability.

### INV-565-212 — Stopping, safety and governance

High-risk work requires elevated review.

### INV-565-213 — Stopping, safety and governance

Unknown hazard is not treated as no hazard.

### INV-565-214 — Stopping, safety and governance

A real-world intervention cannot start from a model recommendation alone.

### INV-565-215 — Stopping, safety and governance

The system cannot autonomously order materials or operate equipment.

### INV-565-216 — Stopping, safety and governance

A safety incident triggers preservation and escalation.

### INV-565-217 — Stopping, safety and governance

Emergency stop authority is explicit.

### INV-565-218 — Stopping, safety and governance

Residual risk is recorded after mitigation.

### INV-565-219 — Stopping, safety and governance

Changes in risk trigger renewed review.

### INV-565-220 — Stopping, safety and governance

The plan includes recovery or containment where applicable.

### INV-565-221 — Stopping, safety and governance

Ethics and legal constraints remain active during adaptive redesign.

### INV-565-222 — Stopping, safety and governance

A reviewer can reject a plan with recorded rationale.

### INV-565-223 — Stopping, safety and governance

A plan may be safe but scientifically uninformative; these are separate findings.

### INV-565-224 — Stopping, safety and governance

The system can recommend no experiment when all candidates are inadmissible.

### INV-565-225 — Stopping, safety and governance

Final authorization and actual execution are separate events.

### INV-565-226 — Resource portfolio and scheduling

Every resource estimate has a unit and time horizon.

### INV-565-227 — Resource portfolio and scheduling

Monetary, time, compute and energy costs remain distinct.

### INV-565-228 — Resource portfolio and scheduling

Personnel time and specialist skill requirements are explicit.

### INV-565-229 — Resource portfolio and scheduling

Equipment booking and maintenance windows are considered.

### INV-565-230 — Resource portfolio and scheduling

Consumable and material requirements are itemized.

### INV-565-231 — Resource portfolio and scheduling

Compute memory and accelerator requirements are estimated when relevant.

### INV-565-232 — Resource portfolio and scheduling

Resource uncertainty is represented.

### INV-565-233 — Resource portfolio and scheduling

Opportunity cost is recorded for competing studies.

### INV-565-234 — Resource portfolio and scheduling

Dependencies between inquiries are explicit.

### INV-565-235 — Resource portfolio and scheduling

Shared instruments create scheduling conflicts that are surfaced.

### INV-565-236 — Resource portfolio and scheduling

Portfolio priority does not override safety constraints.

### INV-565-237 — Resource portfolio and scheduling

A low-cost design is not preferred if it cannot answer the question.

### INV-565-238 — Resource portfolio and scheduling

Resource constraints can produce a deferred status.

### INV-565-239 — Resource portfolio and scheduling

Resource substitutions create protocol revisions.

### INV-565-240 — Resource portfolio and scheduling

Energy use is considered where meaningful.

### INV-565-241 — Resource portfolio and scheduling

Parallel execution is allowed only when dependencies and interference permit.

### INV-565-242 — Resource portfolio and scheduling

Deadline pressure does not silently weaken evidence standards.

### INV-565-243 — Resource portfolio and scheduling

The system can compare a portfolio of inquiries.

### INV-565-244 — Resource portfolio and scheduling

The portfolio preserves per-inquiry objectives and constraints.

### INV-565-245 — Resource portfolio and scheduling

Resource estimates are updated with actual usage after authorized execution.

### INV-565-246 — Resource portfolio and scheduling

Unexpected resource overrun triggers review.

### INV-565-247 — Resource portfolio and scheduling

A schedule is a proposal until authorized.

### INV-565-248 — Resource portfolio and scheduling

The system records why a higher-ranked inquiry was delayed.

### INV-565-249 — Resource portfolio and scheduling

Research debt and unresolved gaps remain visible.

### INV-565-250 — Resource portfolio and scheduling

Stopping one inquiry does not silently delete dependent inquiries.

### INV-565-251 — Integration, lineage and epistemic boundaries

Every result links to its inquiry and exact protocol revision.

### INV-565-252 — Integration, lineage and epistemic boundaries

Every acquired datum links to acquisition event and provenance.

### INV-565-253 — Integration, lineage and epistemic boundaries

Every analysis output links to software and configuration version.

### INV-565-254 — Integration, lineage and epistemic boundaries

Every evidence package includes deviations and limitations.

### INV-565-255 — Integration, lineage and epistemic boundaries

Every causal update routes to AL-564 for causal review.

### INV-565-256 — Integration, lineage and epistemic boundaries

Every contradiction routes to AL-562 for revision handling.

### INV-565-257 — Integration, lineage and epistemic boundaries

Every scientific method claim retains AL-554 ownership review.

### INV-565-258 — Integration, lineage and epistemic boundaries

Canonical memory writes remain with authorized storage owners.

### INV-565-259 — Integration, lineage and epistemic boundaries

A plan recommendation is not an execution command.

### INV-565-260 — Integration, lineage and epistemic boundaries

An approved plan is not evidence that the experiment occurred.

### INV-565-261 — Integration, lineage and epistemic boundaries

A simulated outcome is never recorded as empirical observation.

### INV-565-262 — Integration, lineage and epistemic boundaries

A planned experiment is not described as completed research.

### INV-565-263 — Integration, lineage and epistemic boundaries

The system preserves unresolved hypotheses at closure.

### INV-565-264 — Integration, lineage and epistemic boundaries

The final report separates observed, inferred, assumed and simulated content.

### INV-565-265 — Integration, lineage and epistemic boundaries

A knowledge update preserves superseded claim versions.

### INV-565-266 — Integration, lineage and epistemic boundaries

Owner rejection is retained with rationale.

### INV-565-267 — Integration, lineage and epistemic boundaries

A handoff contains unresolved questions and evidence gaps.

### INV-565-268 — Integration, lineage and epistemic boundaries

Privacy and licensing constraints propagate to derived artifacts.

### INV-565-269 — Integration, lineage and epistemic boundaries

No autonomous architecture self-modification follows from an inquiry result.

### INV-565-270 — Integration, lineage and epistemic boundaries

An audit can reconstruct why a candidate design was chosen.

### INV-565-271 — Integration, lineage and epistemic boundaries

An audit can reconstruct why alternative designs were rejected.

### INV-565-272 — Integration, lineage and epistemic boundaries

The system can state that no available experiment resolves the gap.

### INV-565-273 — Integration, lineage and epistemic boundaries

A completed study may still be insufficient for the original claim scope.

### INV-565-274 — Integration, lineage and epistemic boundaries

The final epistemic status is assigned by the authorized owner.

### INV-565-275 — Integration, lineage and epistemic boundaries

All evidence updates remain traceable and reversible through versioned records.

## 2. Read-only views

### V565-01 — INQUIRY_GAP_REGISTER

Typed knowledge gaps, target claims, owners, scope and sufficiency standards. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-02 — HYPOTHESIS_COMPETITION_MATRIX

Rival hypotheses, model alternatives and discriminating predictions. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-03 — CANDIDATE_DESIGN_SPACE

Candidate designs, factors, levels, constraints and feasibility. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-04 — EXPECTED_INFORMATION_VALUE

Expected information gain, priors, predictive assumptions and numerical error. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-05 — DECISION_UTILITY_AND_REGRET

Expected utility, regret reduction, value of information and downstream decision links. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-06 — MULTI_OBJECTIVE_TRADEOFFS

Cost, duration, energy, risk, precision, robustness and Pareto comparisons. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-07 — SAFETY_ETHICS_AUTHORIZATION

Hazards, consent, legal/ethical review, authorization and blocked actions. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-08 — PROTOCOL_PREREGISTRATION_LEDGER

Protocol revisions, preregistration, confirmatory/exploratory distinction and deviations. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-09 — SAMPLING_RANDOMIZATION_CONTROLS

Sampling frames, allocation, blocking, controls, interference and adaptive rules. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-10 — INSTRUMENT_CALIBRATION_AUDIT

Instrument versions, calibration, resolution, measurement error and drift. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-11 — DATA_CHAIN_OF_CUSTODY

Raw data integrity, access, transfer, consent, retention and provenance. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-12 — SEQUENTIAL_INQUIRY_POLICY

Adaptive decisions, interim updates, stopping rules and selection history. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-13 — REPLICATION_AND_NEGATIVE_RESULTS

Technical repeats, independent replications, null results and adverse findings. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-14 — STOPPING_SUFFICIENCY_DECISIONS

Precision, information, futility, safety, resource and escalation outcomes. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

### V565-15 — EVIDENCE_OWNER_HANDOFF_AUDIT

Evidence packages, canonical owner decisions, rejected updates and lineage. The view exposes revision, provenance, scope, status, owner, timestamps, unresolved conditions and source links. It cannot mutate canonical data.

## 3. Cross-view constraints

- Every candidate design resolves to one inquiry, one hypothesis set and one explicit objective.
- Every ranked candidate exposes hard-constraint screening before utility comparison.
- Every expected-information estimate exposes model, prior, predictive distribution, numerical method and approximation error.
- Every proposed physical action resolves to risk and authorization records.
- Every protocol revision resolves to preregistration and deviation history.
- Every result resolves to raw-data provenance, analysis configuration and evidence status.
- Every stopping decision resolves to a criterion and accountable reviewer.
- Every canonical handoff preserves negative results and unresolved questions.
