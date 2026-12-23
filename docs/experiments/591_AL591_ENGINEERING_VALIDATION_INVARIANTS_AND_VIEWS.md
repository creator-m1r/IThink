# AL-591 — Invariant register, read-only audit projections and evidence contracts

**Parent:** AL-AR04-591. **Level:** L1 documentary. **Invariant range:** INV-591-001…293. **Read-only views:** 15.

## Normative invariant register

The following invariants are independently addressable constraints. A violation blocks the affected claim or requires an explicit, accountable disposition. They are not interchangeable checklist suggestions.

- **INV-591-001 — Configuration identity:** Each result is bound to an immutable design, model, software, instrument and environment configuration.
- **INV-591-002 — Configuration identity:** A configuration identifier resolves to exact revisions rather than a mutable label such as latest.
- **INV-591-003 — Configuration identity:** Mixed-revision assemblies are explicitly represented as mixed configurations.
- **INV-591-004 — Configuration identity:** Any unrecorded configuration mismatch invalidates the claim of exact reproducibility.
- **INV-591-005 — Configuration identity:** Configuration snapshots include parameter files and solver options that influence outputs.
- **INV-591-006 — Configuration identity:** Baseline changes create a new baseline identity and do not rewrite historical results.
- **INV-591-007 — Configuration identity:** Each test article is uniquely identified and linked to its manufacturing and inspection history.
- **INV-591-008 — Configuration identity:** Instrument identity and calibration state are part of the measurement configuration.
- **INV-591-009 — Configuration identity:** Environmental conditions are recorded at the resolution needed to interpret the result.
- **INV-591-010 — Configuration identity:** Configuration equivalence requires a documented equivalence argument, not matching names.
- **INV-591-011 — Configuration identity:** Software build identity includes source revision and build-affecting dependencies.
- **INV-591-012 — Configuration identity:** CAD geometry identity includes units, coordinate frames and topology revision.
- **INV-591-013 — Configuration identity:** Material and process batches are traceable when batch variation affects the claim.
- **INV-591-014 — Configuration identity:** Virtual and physical configurations are never treated as identical without an explicit mapping.
- **INV-591-015 — Configuration identity:** Superseded baselines remain retrievable for historical interpretation.
- **INV-591-016 — Configuration identity:** Configuration omissions are recorded as unknown, not silently assumed unchanged.
- **INV-591-017 — Configuration identity:** Configuration comparison reports additions, removals and changed parameter values.
- **INV-591-018 — Configuration identity:** Every accepted claim identifies the configuration to which its evidence applies.
- **INV-591-019 — Epistemic and evidence typing:** Requirement verification evidence is distinct from intended-use validation evidence.
- **INV-591-020 — Epistemic and evidence typing:** Code verification is distinct from numerical solution verification.
- **INV-591-021 — Epistemic and evidence typing:** Numerical solution verification is distinct from physical model validation.
- **INV-591-022 — Epistemic and evidence typing:** Model calibration evidence is not relabeled as independent validation evidence.
- **INV-591-023 — Epistemic and evidence typing:** Simulation outputs are typed as predictions, not physical observations.
- **INV-591-024 — Epistemic and evidence typing:** Analytical calculations retain their assumptions and derivation status.
- **INV-591-025 — Epistemic and evidence typing:** Measured data retain instrument, operator, environment and procedure provenance.
- **INV-591-026 — Epistemic and evidence typing:** Expert judgment is labeled as judgment and identifies the responsible reviewer.
- **INV-591-027 — Epistemic and evidence typing:** Standards references are not treated as proof that a particular design complies.
- **INV-591-028 — Epistemic and evidence typing:** A passing test supports only the claims and conditions exercised by that test.
- **INV-591-029 — Epistemic and evidence typing:** A failed test remains evidence even when the tested article is redesigned.
- **INV-591-030 — Epistemic and evidence typing:** An inconclusive result is not converted into pass by absence of failure.
- **INV-591-031 — Epistemic and evidence typing:** Evidence validity and evidence relevance are separately assessed.
- **INV-591-032 — Epistemic and evidence typing:** Derived plots and summary statistics link to immutable raw records.
- **INV-591-033 — Epistemic and evidence typing:** Claims may be supported, challenged, bounded or unresolved by evidence.
- **INV-591-034 — Epistemic and evidence typing:** Evidence status is independent from confidence language in narrative summaries.
- **INV-591-035 — Epistemic and evidence typing:** An evidence artifact records method, configuration, date and accountable source.
- **INV-591-036 — Epistemic and evidence typing:** Contradictory evidence is preserved and escalated rather than averaged away.
- **INV-591-037 — Verification and validation semantics:** Verification asks whether specified requirements are satisfied by the configured artifact.
- **INV-591-038 — Verification and validation semantics:** Validation asks whether the artifact is suitable for the intended purpose and environment.
- **INV-591-039 — Verification and validation semantics:** The same method name may serve different purposes and must state its objective.
- **INV-591-040 — Verification and validation semantics:** Each verification claim traces to an approved requirement baseline.
- **INV-591-041 — Verification and validation semantics:** Each validation claim traces to stakeholder need and intended-use context.
- **INV-591-042 — Verification and validation semantics:** Verification completeness is not inferred from a high aggregate pass percentage.
- **INV-591-043 — Verification and validation semantics:** Validation in a simulated environment states the gap to the intended real environment.
- **INV-591-044 — Verification and validation semantics:** Requirements without measurable or reviewable acceptance logic remain unresolved.
- **INV-591-045 — Verification and validation semantics:** Verification methods are selected according to requirement semantics and observability.
- **INV-591-046 — Verification and validation semantics:** Validation criteria are not retroactively altered to fit observed outcomes.
- **INV-591-047 — Verification and validation semantics:** Inspection evidence identifies the inspected characteristics and inspection method.
- **INV-591-048 — Verification and validation semantics:** Analysis evidence identifies model, assumptions and calculation verification state.
- **INV-591-049 — Verification and validation semantics:** Demonstration evidence records observable behavior and operating conditions.
- **INV-591-050 — Verification and validation semantics:** Test evidence records procedure, instrumentation, calibration and raw data.
- **INV-591-051 — Verification and validation semantics:** Partial verification is explicitly scoped to the verified subset.
- **INV-591-052 — Verification and validation semantics:** Validation of a component does not automatically validate the integrated system.
- **INV-591-053 — Verification and validation semantics:** Passing verification does not imply regulatory approval or certification.
- **INV-591-054 — Verification and validation semantics:** Validation does not waive unmet safety-critical requirements.
- **INV-591-055 — Model credibility and context of use:** Every model has an explicit context of use and decision consequence.
- **INV-591-056 — Model credibility and context of use:** Model credibility is assessed for a declared use, not as a context-free property.
- **INV-591-057 — Model credibility and context of use:** Quantities of interest are defined before selecting credibility metrics.
- **INV-591-058 — Model credibility and context of use:** Model scope states included physics, excluded physics and applicable regimes.
- **INV-591-059 — Model credibility and context of use:** Input pedigree is tracked independently from model implementation quality.
- **INV-591-060 — Model credibility and context of use:** Parameter pedigree identifies measurement, literature, estimation or fitting origin.
- **INV-591-061 — Model credibility and context of use:** Model history includes changes, prior validation and known failure regions.
- **INV-591-062 — Model credibility and context of use:** Model acceptance criteria are defined before critical use where feasible.
- **INV-591-063 — Model credibility and context of use:** Credibility arguments include uncertainty and robustness evidence.
- **INV-591-064 — Model credibility and context of use:** Use outside the validated domain triggers a new applicability assessment.
- **INV-591-065 — Model credibility and context of use:** An accurate result in one regime does not establish accuracy in another regime.
- **INV-591-066 — Model credibility and context of use:** Model complexity is not a proxy for model credibility.
- **INV-591-067 — Model credibility and context of use:** Agreement with one dataset does not establish universal validity.
- **INV-591-068 — Model credibility and context of use:** Model-form uncertainty is distinguished from parameter uncertainty.
- **INV-591-069 — Model credibility and context of use:** Credibility reports disclose missing evidence and unresolved assumptions.
- **INV-591-070 — Model credibility and context of use:** Model outputs are not used beyond their declared decision purpose without review.
- **INV-591-071 — Model credibility and context of use:** Independent review is recorded with reviewer competence and scope.
- **INV-591-072 — Model credibility and context of use:** Credibility changes when inputs, use context or consequence of error changes.
- **INV-591-073 — Code and implementation verification:** Code verification tests implementation against the declared mathematical model.
- **INV-591-074 — Code and implementation verification:** Source review and automated tests do not alone establish numerical accuracy.
- **INV-591-075 — Code and implementation verification:** Manufactured solutions are used only where their assumptions exercise relevant operators.
- **INV-591-076 — Code and implementation verification:** Analytical benchmarks identify equations and boundary conditions actually tested.
- **INV-591-077 — Code and implementation verification:** Independent implementations disclose shared dependencies and common-mode risks.
- **INV-591-078 — Code and implementation verification:** Unit tests cover physical units and sign conventions as well as software syntax.
- **INV-591-079 — Code and implementation verification:** Boundary and limiting cases are tested where mathematically defined.
- **INV-591-080 — Code and implementation verification:** Discontinuous, stiff and singular regimes receive dedicated verification.
- **INV-591-081 — Code and implementation verification:** Floating-point precision and cancellation risk are assessed for sensitive quantities.
- **INV-591-082 — Code and implementation verification:** Solver failure and non-convergence are explicit outcomes.
- **INV-591-083 — Code and implementation verification:** Residual reduction is not treated as proof of solution accuracy.
- **INV-591-084 — Code and implementation verification:** Mesh or time-step refinement studies document the refinement sequence.
- **INV-591-085 — Code and implementation verification:** Observed convergence order is checked against theoretical expectations where applicable.
- **INV-591-086 — Code and implementation verification:** Numerical tolerances are linked to quantities of interest and decision thresholds.
- **INV-591-087 — Code and implementation verification:** Code and solver versions are captured with each result.
- **INV-591-088 — Code and implementation verification:** Parallel and nondeterministic execution differences are characterized when relevant.
- **INV-591-089 — Code and implementation verification:** Regression tests preserve previously established benchmark behavior.
- **INV-591-090 — Code and implementation verification:** Implementation defects trigger impact analysis of dependent evidence.
- **INV-591-091 — Numerical and physical model checks:** Dimensional consistency is checked across equations, inputs and outputs.
- **INV-591-092 — Numerical and physical model checks:** Coordinate transforms preserve declared handedness, origin and unit conventions.
- **INV-591-093 — Numerical and physical model checks:** Conservation checks define the control volume and residual sign convention.
- **INV-591-094 — Numerical and physical model checks:** Balance residuals are scaled and interpreted relative to numerical and physical uncertainty.
- **INV-591-095 — Numerical and physical model checks:** Initial and boundary conditions are part of the model configuration.
- **INV-591-096 — Numerical and physical model checks:** Contact, friction and constraint formulations state their applicability assumptions.
- **INV-591-097 — Numerical and physical model checks:** Material models identify temperature, strain-rate and loading regime limits.
- **INV-591-098 — Numerical and physical model checks:** Thermal models state radiation, convection and conduction assumptions where relevant.
- **INV-591-099 — Numerical and physical model checks:** Fluid models identify compressibility, turbulence and multiphase assumptions where relevant.
- **INV-591-100 — Numerical and physical model checks:** Dynamic models identify damping, excitation and modal truncation assumptions.
- **INV-591-101 — Numerical and physical model checks:** Stability claims specify perturbations, domain and time horizon.
- **INV-591-102 — Numerical and physical model checks:** Geometric simplifications disclose removed features and their possible effects.
- **INV-591-103 — Numerical and physical model checks:** Loads and restraints trace to source evidence or explicitly labeled assumptions.
- **INV-591-104 — Numerical and physical model checks:** Numerical singularities are distinguished from physical singularities.
- **INV-591-105 — Numerical and physical model checks:** Model extrapolation beyond input data range is flagged.
- **INV-591-106 — Numerical and physical model checks:** Physics omitted from the model is assessed against the intended decision.
- **INV-591-107 — Numerical and physical model checks:** Predicted failure modes are distinguished from observed failure modes.
- **INV-591-108 — Numerical and physical model checks:** Physical plausibility checks do not replace formal validation.
- **INV-591-109 — Measurement and metrology:** Every reported measurement identifies the measurand and measurement procedure.
- **INV-591-110 — Measurement and metrology:** Measurement units and reference conditions are explicit.
- **INV-591-111 — Measurement and metrology:** Calibration traceability is documented through an unbroken chain where required.
- **INV-591-112 — Measurement and metrology:** Calibration validity does not establish measurement-system suitability by itself.
- **INV-591-113 — Measurement and metrology:** Instrument range and resolution are adequate for the acceptance threshold.
- **INV-591-114 — Measurement and metrology:** Repeatability and reproducibility are distinguished.
- **INV-591-115 — Measurement and metrology:** Operator and fixture effects are considered where material.
- **INV-591-116 — Measurement and metrology:** Drift, hysteresis, zero shift and environmental sensitivity are assessed where relevant.
- **INV-591-117 — Measurement and metrology:** Measurement uncertainty includes significant influence quantities.
- **INV-591-118 — Measurement and metrology:** Correlations between uncertainty components are not assumed zero without rationale.
- **INV-591-119 — Measurement and metrology:** Uncertainty distributions and coverage factors state their assumptions.
- **INV-591-120 — Measurement and metrology:** Raw measurement records are immutable after acquisition.
- **INV-591-121 — Measurement and metrology:** Corrections retain both original readings and correction provenance.
- **INV-591-122 — Measurement and metrology:** Out-of-range and saturated readings are flagged, not clipped silently.
- **INV-591-123 — Measurement and metrology:** Missing samples and clock synchronization errors are recorded.
- **INV-591-124 — Measurement and metrology:** Measurement system changes trigger impact review.
- **INV-591-125 — Measurement and metrology:** Pre-test and post-test calibration checks are retained when required.
- **INV-591-126 — Measurement and metrology:** Reported precision does not exceed the resolution and uncertainty support.
- **INV-591-127 — Test design and sampling:** Every test has a stated objective and linked claims.
- **INV-591-128 — Test design and sampling:** Test conditions cover the declared operating envelope or state the uncovered regions.
- **INV-591-129 — Test design and sampling:** Sample selection method and population are recorded.
- **INV-591-130 — Test design and sampling:** Sample size rationale identifies variability and decision risk.
- **INV-591-131 — Test design and sampling:** Repeated measurements are not misrepresented as independent specimens.
- **INV-591-132 — Test design and sampling:** Randomization and blocking are used or omitted with rationale.
- **INV-591-133 — Test design and sampling:** Test order effects and conditioning are assessed where relevant.
- **INV-591-134 — Test design and sampling:** Acceptance thresholds are fixed before outcome review where feasible.
- **INV-591-135 — Test design and sampling:** Test fixtures do not impose unmodeled constraints that invalidate the claim.
- **INV-591-136 — Test design and sampling:** Instrumentation bandwidth and sampling rate suit the dynamics being measured.
- **INV-591-137 — Test design and sampling:** Test procedures define start, stop, abort and invalid-run conditions.
- **INV-591-138 — Test design and sampling:** Safety controls are independent of the test hypothesis where required.
- **INV-591-139 — Test design and sampling:** Environmental excursions are retained and evaluated.
- **INV-591-140 — Test design and sampling:** Test operators are qualified for the assigned procedure.
- **INV-591-141 — Test design and sampling:** Test deviations are approved and recorded; they are not silently normalized.
- **INV-591-142 — Test design and sampling:** Retests preserve the first result and explain why retest was required.
- **INV-591-143 — Test design and sampling:** Destructive tests identify specimen history and post-test condition.
- **INV-591-144 — Test design and sampling:** Test coverage gaps remain visible after a successful campaign.
- **INV-591-145 — Uncertainty and statistical interpretation:** Uncertainty is reported with the measured or predicted quantity it qualifies.
- **INV-591-146 — Uncertainty and statistical interpretation:** Measurement uncertainty is not conflated with physical variability.
- **INV-591-147 — Uncertainty and statistical interpretation:** Input, parameter, numerical and model-form uncertainty are separately identifiable.
- **INV-591-148 — Uncertainty and statistical interpretation:** Statistical intervals state the estimand and assumptions.
- **INV-591-149 — Uncertainty and statistical interpretation:** Small samples disclose limitations of distributional inference.
- **INV-591-150 — Uncertainty and statistical interpretation:** Outliers are investigated with predeclared or documented rules.
- **INV-591-151 — Uncertainty and statistical interpretation:** Data exclusion requires a reason and retained original record.
- **INV-591-152 — Uncertainty and statistical interpretation:** Multiple comparisons and selection effects are considered when relevant.
- **INV-591-153 — Uncertainty and statistical interpretation:** Confidence intervals are not described as probability that a fixed parameter lies within them under frequentist interpretation.
- **INV-591-154 — Uncertainty and statistical interpretation:** Prediction intervals and confidence intervals are not interchanged.
- **INV-591-155 — Uncertainty and statistical interpretation:** Sensitivity rankings identify the uncertainty range over which they apply.
- **INV-591-156 — Uncertainty and statistical interpretation:** Uncertainty propagation preserves important dependencies and correlations.
- **INV-591-157 — Uncertainty and statistical interpretation:** Monte Carlo results report sampling error and convergence checks.
- **INV-591-158 — Uncertainty and statistical interpretation:** Interval methods state conservatism and dependency assumptions.
- **INV-591-159 — Uncertainty and statistical interpretation:** Decision thresholds account for uncertainty and consequence of false acceptance.
- **INV-591-160 — Uncertainty and statistical interpretation:** Guard bands are defined by an explicit decision rule.
- **INV-591-161 — Uncertainty and statistical interpretation:** Rounding does not change pass/fail classification without a documented rule.
- **INV-591-162 — Uncertainty and statistical interpretation:** Uncertainty reduction priorities consider value of information and feasibility.
- **INV-591-163 — Validation data integrity:** Validation data are independent of parameter fitting unless a method justifies dependence.
- **INV-591-164 — Validation data integrity:** Training, calibration, validation and test datasets have distinct declared roles.
- **INV-591-165 — Validation data integrity:** Data leakage is assessed across time, specimens, batches and correlated sources.
- **INV-591-166 — Validation data integrity:** Validation data provenance includes collection conditions and processing history.
- **INV-591-167 — Validation data integrity:** Validation data cover the intended use domain to the extent claimed.
- **INV-591-168 — Validation data integrity:** Unrepresented regimes are named as extrapolation gaps.
- **INV-591-169 — Validation data integrity:** Data preprocessing is frozen and versioned for each validation result.
- **INV-591-170 — Validation data integrity:** Validation metrics are selected before result inspection where feasible.
- **INV-591-171 — Validation data integrity:** Metric aggregation does not hide local failures or regime-specific bias.
- **INV-591-172 — Validation data integrity:** Residuals are examined for structure, not only a single average score.
- **INV-591-173 — Validation data integrity:** Validation failures are retained and explained.
- **INV-591-174 — Validation data integrity:** Independent replication is distinguished from repeated analysis of one dataset.
- **INV-591-175 — Validation data integrity:** External benchmark datasets preserve license and provenance constraints.
- **INV-591-176 — Validation data integrity:** Sensor bias is assessed before model discrepancy is attributed to physics.
- **INV-591-177 — Validation data integrity:** Data quality limitations bound the strength of the validation claim.
- **INV-591-178 — Validation data integrity:** Validation is repeated when the model changes materially.
- **INV-591-179 — Validation data integrity:** Validation evidence is tied to exact model and data revisions.
- **INV-591-180 — Validation data integrity:** Validation conclusions state intended uses not supported by the data.
- **INV-591-181 — Virtual prototypes and co-simulation:** Each virtual prototype has a versioned assembly and model composition record.
- **INV-591-182 — Virtual prototypes and co-simulation:** Component models declare fidelity and abstraction boundaries.
- **INV-591-183 — Virtual prototypes and co-simulation:** Interface contracts specify signal meaning, units, coordinate frame and direction.
- **INV-591-184 — Virtual prototypes and co-simulation:** Coupled solvers specify synchronization and data exchange semantics.
- **INV-591-185 — Virtual prototypes and co-simulation:** Time-step incompatibilities are analyzed for stability and delay effects.
- **INV-591-186 — Virtual prototypes and co-simulation:** Initialization transients are distinguished from steady-state behavior.
- **INV-591-187 — Virtual prototypes and co-simulation:** Numerical coupling errors are assessed separately from component model errors.
- **INV-591-188 — Virtual prototypes and co-simulation:** Unmodeled compliance, backlash, friction and clearance are disclosed where relevant.
- **INV-591-189 — Virtual prototypes and co-simulation:** Collision checks state geometry and tolerance assumptions.
- **INV-591-190 — Virtual prototypes and co-simulation:** Human operator models disclose behavioral assumptions and limitations.
- **INV-591-191 — Virtual prototypes and co-simulation:** Virtual commissioning does not prove physical machine safety.
- **INV-591-192 — Virtual prototypes and co-simulation:** Digital twin claims require a defined link to an actual asset and maintained data synchronization.
- **INV-591-193 — Virtual prototypes and co-simulation:** Offline simulation is not called a live digital twin.
- **INV-591-194 — Virtual prototypes and co-simulation:** Model updates preserve the relationship to the physical configuration.
- **INV-591-195 — Virtual prototypes and co-simulation:** Virtual prototype coverage includes failure and degraded modes where required.
- **INV-591-196 — Virtual prototypes and co-simulation:** Co-simulation outputs preserve source model identities.
- **INV-591-197 — Virtual prototypes and co-simulation:** Visualization quality is not evidence of physical accuracy.
- **INV-591-198 — Virtual prototypes and co-simulation:** Virtual prototype results are bounded by model and interface credibility.
- **INV-591-199 — Safety, physical realization and authorization:** An engineering verification plan does not authorize physical execution.
- **INV-591-200 — Safety, physical realization and authorization:** AL-575 remains the sole authorization boundary for external and physical actions.
- **INV-591-201 — Safety, physical realization and authorization:** AL-586 governs execution once authorization exists.
- **INV-591-202 — Safety, physical realization and authorization:** Safety-critical hazards are assessed before recommending a physical test.
- **INV-591-203 — Safety, physical realization and authorization:** Stored energy and unexpected motion are included in test hazard analysis.
- **INV-591-204 — Safety, physical realization and authorization:** Emergency stop and safe-state assumptions are verified for the actual test setup.
- **INV-591-205 — Safety, physical realization and authorization:** Protective equipment and guarding are not inferred from CAD appearance.
- **INV-591-206 — Safety, physical realization and authorization:** Operator competency and supervision requirements are explicit.
- **INV-591-207 — Safety, physical realization and authorization:** Pressure, electrical, thermal, chemical and mechanical hazards are separately considered where applicable.
- **INV-591-208 — Safety, physical realization and authorization:** Test plans identify stop conditions and responsible stop authority.
- **INV-591-209 — Safety, physical realization and authorization:** An unsafe or uncontrolled test is not proposed as a way to resolve uncertainty.
- **INV-591-210 — Safety, physical realization and authorization:** Prototype procurement and fabrication remain external actions subject to authorization.
- **INV-591-211 — Safety, physical realization and authorization:** Physical tests require approved procedures and appropriate facilities.
- **INV-591-212 — Safety, physical realization and authorization:** Test article damage and near misses are recorded.
- **INV-591-213 — Safety, physical realization and authorization:** Residual risk is disclosed to the decision owner.
- **INV-591-214 — Safety, physical realization and authorization:** Safety review scope and competence are documented.
- **INV-591-215 — Safety, physical realization and authorization:** Compliance claims require applicable jurisdiction and standard edition checks.
- **INV-591-216 — Safety, physical realization and authorization:** An AI-generated checklist does not replace legally required competent assessment.
- **INV-591-217 — Change, regression and failure handling:** Every engineering change has a unique immutable change record.
- **INV-591-218 — Change, regression and failure handling:** Change impact traverses dependencies from altered inputs to affected claims.
- **INV-591-219 — Change, regression and failure handling:** Evidence is not reused after a material change without an applicability argument.
- **INV-591-220 — Change, regression and failure handling:** Regression selection is risk-based and records omitted tests.
- **INV-591-221 — Change, regression and failure handling:** Failed and aborted test records remain available.
- **INV-591-222 — Change, regression and failure handling:** Root-cause hypotheses are distinguished from confirmed causes.
- **INV-591-223 — Change, regression and failure handling:** Fault trees and FMEA records preserve assumptions and scope.
- **INV-591-224 — Change, regression and failure handling:** Corrective actions link to the failure mechanism they address.
- **INV-591-225 — Change, regression and failure handling:** Verification after corrective action checks the intended failure pathway.
- **INV-591-226 — Change, regression and failure handling:** Repeated failure patterns trigger system-level review.
- **INV-591-227 — Change, regression and failure handling:** Nonconformance disposition has an accountable authority.
- **INV-591-228 — Change, regression and failure handling:** Conditional acceptance states scope, expiry and compensating controls.
- **INV-591-229 — Change, regression and failure handling:** Rollback plans identify recoverable baselines and dependencies.
- **INV-591-230 — Change, regression and failure handling:** Change approval does not imply technical verification is complete.
- **INV-591-231 — Change, regression and failure handling:** Superseded evidence remains linked to its superseding evidence.
- **INV-591-232 — Change, regression and failure handling:** Unexplained anomalies block unsupported broad claims.
- **INV-591-233 — Change, regression and failure handling:** Data corruption and provenance breaks are treated as evidence integrity defects.
- **INV-591-234 — Change, regression and failure handling:** Lessons learned are submitted to AL-588 as candidates with source evidence.
- **INV-591-235 — Decision and handoff governance:** Acceptance decisions cite the exact evidence and configuration baseline.
- **INV-591-236 — Decision and handoff governance:** Decision rules are defined before results where feasible.
- **INV-591-237 — Decision and handoff governance:** False acceptance and false rejection consequences are considered.
- **INV-591-238 — Decision and handoff governance:** Trade-offs do not override hard safety or legal constraints.
- **INV-591-239 — Decision and handoff governance:** Evidence sufficiency is evaluated against the decision consequence.
- **INV-591-240 — Decision and handoff governance:** Independent review scope and independence limitations are recorded.
- **INV-591-241 — Decision and handoff governance:** Conflicting reviewers' findings are retained.
- **INV-591-242 — Decision and handoff governance:** Unresolved findings remain visible in the handoff package.
- **INV-591-243 — Decision and handoff governance:** Reusable procedures enter AL-588 as candidates, not canonical knowledge.
- **INV-591-244 — Decision and handoff governance:** AL-590 receives design corrections with their supporting evidence.
- **INV-591-245 — Decision and handoff governance:** AL-589 receives new scientific observations without relabeling design assumptions as facts.
- **INV-591-246 — Decision and handoff governance:** Metacognitive confidence does not replace evidence quality.
- **INV-591-247 — Decision and handoff governance:** Human owner review remains required for canonical promotion.
- **INV-591-248 — Decision and handoff governance:** Action authorization is never inferred from an accepted engineering package.
- **INV-591-249 — Decision and handoff governance:** Decision reversibility and reconsideration triggers are documented.
- **INV-591-250 — Decision and handoff governance:** Evidence packages are reproducible from immutable references.
- **INV-591-251 — Decision and handoff governance:** Read-only views do not mutate source records or acceptance state.
- **INV-591-252 — Decision and handoff governance:** An abstention or request for more evidence is a valid final outcome.
- **INV-591-253 — Data security, integrity and reproducibility:** Raw evidence is protected against silent modification.
- **INV-591-254 — Data security, integrity and reproducibility:** Checksums or equivalent integrity controls identify exact data artifacts where feasible.
- **INV-591-255 — Data security, integrity and reproducibility:** Access controls preserve confidentiality without obscuring audit accountability.
- **INV-591-256 — Data security, integrity and reproducibility:** Personal or restricted data are not copied into public research fixtures.
- **INV-591-257 — Data security, integrity and reproducibility:** External data use respects license, privacy and contractual constraints.
- **INV-591-258 — Data security, integrity and reproducibility:** Data transformations are versioned and reproducible.
- **INV-591-259 — Data security, integrity and reproducibility:** Time sources and clock offsets are documented for synchronized systems.
- **INV-591-260 — Data security, integrity and reproducibility:** Missing metadata are represented as missing, not inferred.
- **INV-591-261 — Data security, integrity and reproducibility:** Exported evidence packages include a manifest of included and omitted artifacts.
- **INV-591-262 — Data security, integrity and reproducibility:** Reproduction instructions state software, hardware and environment dependencies.
- **INV-591-263 — Data security, integrity and reproducibility:** Non-deterministic outputs record seeds and nondeterministic sources where possible.
- **INV-591-264 — Data security, integrity and reproducibility:** Third-party solver and instrument dependencies are identified.
- **INV-591-265 — Data security, integrity and reproducibility:** Evidence retention and disposal follow applicable governance requirements.
- **INV-591-266 — Data security, integrity and reproducibility:** Access logs are preserved for controlled evidence repositories.
- **INV-591-267 — Data security, integrity and reproducibility:** Derived knowledge points to source evidence and transformation history.
- **INV-591-268 — Data security, integrity and reproducibility:** Data schema changes are versioned and mapped.
- **INV-591-269 — Data security, integrity and reproducibility:** Corrupt or partial evidence cannot support an unqualified acceptance claim.
- **INV-591-270 — Data security, integrity and reproducibility:** Reproducibility limits are explicitly stated.
- **INV-591-271 — Maturity, competence and lifecycle closure:** Documentary specification maturity is not runtime implementation maturity.
- **INV-591-272 — Maturity, competence and lifecycle closure:** Runtime test completion is not physical validation maturity.
- **INV-591-273 — Maturity, competence and lifecycle closure:** Each review role has a declared competence scope.
- **INV-591-274 — Maturity, competence and lifecycle closure:** Independent review is not claimed when reviewer independence is compromised.
- **INV-591-275 — Maturity, competence and lifecycle closure:** Prototype maturity gates have measurable entry and exit criteria.
- **INV-591-276 — Maturity, competence and lifecycle closure:** Production readiness is distinct from prototype functionality.
- **INV-591-277 — Maturity, competence and lifecycle closure:** Maintainability and inspection access are included where relevant.
- **INV-591-278 — Maturity, competence and lifecycle closure:** Lifecycle degradation and environmental aging are considered for intended service life.
- **INV-591-279 — Maturity, competence and lifecycle closure:** Field feedback is linked to asset configuration and operating history.
- **INV-591-280 — Maturity, competence and lifecycle closure:** Service changes may invalidate earlier verification assumptions.
- **INV-591-281 — Maturity, competence and lifecycle closure:** Retirement and disposal hazards are included when relevant.
- **INV-591-282 — Maturity, competence and lifecycle closure:** Supplier evidence is assessed for scope and traceability.
- **INV-591-283 — Maturity, competence and lifecycle closure:** Certification and conformity assessment remain distinct from internal verification.
- **INV-591-284 — Maturity, competence and lifecycle closure:** Standards editions and jurisdiction are checked before compliance claims.
- **INV-591-285 — Maturity, competence and lifecycle closure:** Open issues have owners, due conditions and closure evidence.
- **INV-591-286 — Maturity, competence and lifecycle closure:** Knowledge transfer preserves failed approaches and boundary conditions.
- **INV-591-287 — Maturity, competence and lifecycle closure:** Review closure requires recorded disposition of every blocking finding.
- **INV-591-288 — Maturity, competence and lifecycle closure:** Status labels never overstate what has actually been tested.
- **INV-591-289 — Global evidence discipline:** Every reported result identifies the decision it is intended to inform.
- **INV-591-290 — Global evidence discipline:** Any conclusion whose validity depends on an unverified assumption is explicitly conditional.
- **INV-591-291 — Global evidence discipline:** Evidence aggregation preserves the contribution and limitation of each source.
- **INV-591-292 — Global evidence discipline:** Verification closure requires objective evidence and an accountable disposition.
- **INV-591-293 — Global evidence discipline:** Unknown or unavailable evidence is never represented as a successful check.

## Fifteen read-only audit projections

### VIEW-591-01 — `verification_claim_register`

Atomic claims, claim class, requirement or stakeholder trace, method, acceptance rule and closure status.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-02 — `configuration_baseline_registry`

Immutable CAD, BOM, software, model, parameter, instrument and environmental configuration snapshots.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-03 — `verification_validation_matrix`

Separate requirement verification and intended-use validation coverage, with method and evidence references.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-04 — `model_context_of_use_register`

Decision purpose, quantities of interest, operating domain, consequence of error and credibility requirements.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-05 — `code_verification_evidence`

Implementation reviews, manufactured solutions, analytical benchmarks, unit tests and independent comparisons.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-06 — `solution_verification_results`

Convergence sequences, mesh/time-step refinements, residuals, numerical tolerances and estimated numerical error.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-07 — `measurement_system_register`

Measurands, instruments, calibration, traceability, fixture, operator, repeatability and reproducibility evidence.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-08 — `uncertainty_budget_register`

Type A/Type B components, distributions, correlations, sensitivity coefficients, coverage assumptions and reported uncertainty.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-09 — `test_campaign_registry`

Test objectives, specimens, sampling rationale, conditions, procedure revisions, instrumentation and safety prerequisites.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-10 — `raw_data_provenance_index`

Immutable raw data, checksums, metadata, acquisition clocks, transformations, exclusions and derived artifact lineage.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-11 — `model_validation_dataset_register`

Calibration/validation/test data roles, independence, representativeness, leakage controls and domain gaps.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-12 — `model_discrepancy_and_robustness`

Residual patterns, bias, sensitivity, parameter variation, uncertainty propagation and robustness envelope.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-13 — `virtual_prototype_composition`

Component model versions, fidelity, interface contracts, solver coupling, synchronization and excluded phenomena.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-14 — `anomaly_and_nonconformance_ledger`

Failed, aborted, invalid, deviating and unexplained events with preserved evidence and disposition.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

### VIEW-591-15 — `engineering_acceptance_and_handoff`

Acceptance rationale, open issues, independent review, AL-588 candidate handoffs and AL-575 authorization status.

**Minimum fields:** stable record ID; exact revision; status; claim and requirement links; configuration; provenance; evidence type; uncertainty; owner/reviewer; timestamps; source event IDs; open limitations.

## Projection semantics

All views are derived, read-only projections over canonical artifacts and append-only event history. Each view exposes source versions and generation time. A view cannot change acceptance state, authorize action, delete failed evidence, infer missing metadata or replace a complete source record. Aggregation must preserve links to individual results, configurations and anomalies. Sorting and filtering must be reproducible. A missing value remains unknown and is not interpreted as zero, false or passed.

## Evidence package contract

An AL-591 evidence package contains:
1. claim and requirement manifest;
2. intended-use and context-of-use statement;
3. immutable configuration baseline;
4. model, software, data and instrument identities;
5. verification and validation method selection rationale;
6. code and solution verification results where computational models are used;
7. calibration, measurement procedure and uncertainty budget;
8. test plan, specimens, environmental conditions and safety prerequisites;
9. immutable raw data and transformation lineage;
10. model validation data independence and domain coverage;
11. residuals, discrepancy, sensitivity and robustness analysis;
12. anomalies, failures, deviations and nonconformance dispositions;
13. independent review and acceptance logic;
14. open findings, limitations and unsupported claims;
15. exact AL-575 authorization references if an external or physical activity has separately been authorized;
16. candidate knowledge handoff references to AL-588.

No evidence package or read-only view grants permission to execute a plan.
