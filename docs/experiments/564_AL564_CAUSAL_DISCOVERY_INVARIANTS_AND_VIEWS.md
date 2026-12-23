# AL-564 — Invariants and read-only views

**Layer:** L1 documentary specification. **Canonical writes:** prohibited. **Rule:** every invariant is individually testable and remains versioned.

## 1. Invariants

### INV-564-001 — Evidence provenance and measurement

Every causal datum retains immutable source provenance and collection timestamp.

### INV-564-002 — Evidence provenance and measurement

Measurement units and calibration state accompany each numeric variable.

### INV-564-003 — Evidence provenance and measurement

A proxy variable is never silently relabeled as the latent construct it approximates.

### INV-564-004 — Evidence provenance and measurement

Missingness mechanism is recorded separately from an observed zero.

### INV-564-005 — Evidence provenance and measurement

Measurement error is represented as uncertainty, not silently discarded.

### INV-564-006 — Evidence provenance and measurement

Sampling frame and inclusion criteria remain attached to each dataset.

### INV-564-007 — Evidence provenance and measurement

Derived variables retain the complete transformation lineage.

### INV-564-008 — Evidence provenance and measurement

Conflicting measurements remain distinct evidence records until reconciled.

### INV-564-009 — Evidence provenance and measurement

Temporal resolution is explicit for event and time-series variables.

### INV-564-010 — Evidence provenance and measurement

A change in instrument or protocol creates a measurement-version boundary.

### INV-564-011 — Evidence provenance and measurement

Selection into the observed sample is represented as a possible causal process.

### INV-564-012 — Evidence provenance and measurement

Data preprocessing cannot erase treatment assignment or exposure timing.

### INV-564-013 — Evidence provenance and measurement

Repeated observations identify their subject, unit and dependence structure.

### INV-564-014 — Evidence provenance and measurement

Censoring and truncation are distinguished from ordinary missing values.

### INV-564-015 — Evidence provenance and measurement

Measurement validity is scoped to the population and operating regime tested.

### INV-564-016 — Evidence provenance and measurement

Expert testimony is labeled as testimony, not direct measurement.

### INV-564-017 — Evidence provenance and measurement

Simulated observations cannot enter the empirical evidence table as real observations.

### INV-564-018 — Evidence provenance and measurement

A dataset license and privacy classification travel with all derived records.

### INV-564-019 — Evidence provenance and measurement

Every exclusion has a reproducible reason and count.

### INV-564-020 — Evidence provenance and measurement

Outcome definitions are versioned independently from model definitions.

### INV-564-021 — Evidence provenance and measurement

Measurement uncertainty is not collapsed into parameter uncertainty.

### INV-564-022 — Evidence provenance and measurement

Calibration drift is tested when data span changing instruments or time.

### INV-564-023 — Evidence provenance and measurement

Data leakage paths are recorded and investigated before model evaluation.

### INV-564-024 — Evidence provenance and measurement

Independent replication datasets retain separate provenance identities.

### INV-564-025 — Evidence provenance and measurement

A causal conclusion cannot exceed the evidential scope of its source records.

### INV-564-026 — Causal questions and estimands

Every causal question names an outcome and candidate intervention or cause.

### INV-564-027 — Causal questions and estimands

The target population is explicit rather than implied by the dataset.

### INV-564-028 — Causal questions and estimands

The time horizon and effect window are part of the question definition.

### INV-564-029 — Causal questions and estimands

The unit of analysis is declared before estimating an effect.

### INV-564-030 — Causal questions and estimands

The estimand is specified before selecting an estimator.

### INV-564-031 — Causal questions and estimands

Potential outcomes are indexed by treatment versions where versions differ materially.

### INV-564-032 — Causal questions and estimands

An average effect is not presented as an individual-level effect.

### INV-564-033 — Causal questions and estimands

A direct effect is distinguished from a total effect.

### INV-564-034 — Causal questions and estimands

A mediated effect states its mediator and identification assumptions.

### INV-564-035 — Causal questions and estimands

A path-specific effect records the graph paths included and excluded.

### INV-564-036 — Causal questions and estimands

Effect scale is explicit when additive and multiplicative effects differ.

### INV-564-037 — Causal questions and estimands

Subgroup effects retain subgroup membership definitions and denominators.

### INV-564-038 — Causal questions and estimands

A null hypothesis is distinguished from an equivalence hypothesis.

### INV-564-039 — Causal questions and estimands

A prediction target is not accepted as a causal estimand by relabeling.

### INV-564-040 — Causal questions and estimands

A policy question identifies the policy contrast and implementation context.

### INV-564-041 — Causal questions and estimands

Interference assumptions are explicit when one unit can affect another.

### INV-564-042 — Causal questions and estimands

Treatment consistency is checked against multiple treatment versions.

### INV-564-043 — Causal questions and estimands

Positivity/overlap limitations are reported for the target population.

### INV-564-044 — Causal questions and estimands

The counterfactual reference condition is explicit.

### INV-564-045 — Causal questions and estimands

A causal question can return underdetermined without fabricated precision.

### INV-564-046 — Causal questions and estimands

The intended use of the causal result is recorded separately from its evidence.

### INV-564-047 — Causal questions and estimands

Outcome timing cannot precede exposure unless reverse or anticipatory effects are modeled.

### INV-564-048 — Causal questions and estimands

Population transport requires explicit source and target populations.

### INV-564-049 — Causal questions and estimands

The target contrast is preserved when a study protocol is revised.

### INV-564-050 — Causal questions and estimands

Every estimand has a defined interpretation in ordinary language.

### INV-564-051 — Graph structure and direction

A graph edge has declared causal semantics, not merely visual adjacency.

### INV-564-052 — Graph structure and direction

Undirected edges remain unoriented when evidence does not identify direction.

### INV-564-053 — Graph structure and direction

Graph type and allowed edge patterns are declared.

### INV-564-054 — Graph structure and direction

DAG acyclicity is checked only when the chosen model requires it.

### INV-564-055 — Graph structure and direction

Feedback is represented with time indexing or an explicitly cyclic formalism.

### INV-564-056 — Graph structure and direction

Latent common causes are permitted where causal sufficiency is not justified.

### INV-564-057 — Graph structure and direction

A collider is not adjusted for automatically without examining the target estimand.

### INV-564-058 — Graph structure and direction

Selection nodes are represented when selection can induce associations.

### INV-564-059 — Graph structure and direction

Temporal precedence is necessary in many designs but never sufficient alone.

### INV-564-060 — Graph structure and direction

Markov-equivalent graphs are preserved as an equivalence class where appropriate.

### INV-564-061 — Graph structure and direction

CPDAG/PAG uncertainty is not converted into a single convenient DAG.

### INV-564-062 — Graph structure and direction

Edge confidence does not replace edge-specific assumptions and evidence.

### INV-564-063 — Graph structure and direction

Each oriented edge records the evidence that supports its direction.

### INV-564-064 — Graph structure and direction

Graph revisions preserve prior versions and reason for each changed edge.

### INV-564-065 — Graph structure and direction

Graph nodes link to operational variable definitions and units.

### INV-564-066 — Graph structure and direction

Graph separation claims use the graph class's valid separation criterion.

### INV-564-067 — Graph structure and direction

A graph cannot contain a causal edge between undefined variables.

### INV-564-068 — Graph structure and direction

A graph omits no known measured common cause without a recorded rationale.

### INV-564-069 — Graph structure and direction

Graph search constraints are recorded and not mistaken for discovered facts.

### INV-564-070 — Graph structure and direction

Graph scores are not interpreted as probabilities of truth unless calibrated.

### INV-564-071 — Graph structure and direction

A latent variable is not inferred solely to rescue a preferred theory.

### INV-564-072 — Graph structure and direction

Alternative graph sets include plausible reverse-causation structures.

### INV-564-073 — Graph structure and direction

Time aggregation cannot silently erase within-interval causal order.

### INV-564-074 — Graph structure and direction

Graph scope includes population, environment and time regime.

### INV-564-075 — Graph structure and direction

A graph is rejected or qualified when its assumptions conflict with known design facts.

### INV-564-076 — Structural equations and mechanisms

Each structural assignment declares its endogenous variable and parent set.

### INV-564-077 — Structural equations and mechanisms

Exogenous disturbances are explicit model elements.

### INV-564-078 — Structural equations and mechanisms

Functional form and parameter domain are versioned.

### INV-564-079 — Structural equations and mechanisms

Units on both sides of an equation are dimensionally compatible.

### INV-564-080 — Structural equations and mechanisms

A structural equation is not treated as an observed physical law by default.

### INV-564-081 — Structural equations and mechanisms

Mechanism components have identities and role descriptions.

### INV-564-082 — Structural equations and mechanisms

Mechanism activities have ordering or concurrency semantics.

### INV-564-083 — Structural equations and mechanisms

Intermediate states are represented when they are needed to explain the outcome.

### INV-564-084 — Structural equations and mechanisms

Mechanism boundary conditions are explicit.

### INV-564-085 — Structural equations and mechanisms

Inputs and outputs are defined at the selected system boundary.

### INV-564-086 — Structural equations and mechanisms

Material, energy and information flows use domain-appropriate units.

### INV-564-087 — Structural equations and mechanisms

A missing mechanism link remains an explicit unknown segment.

### INV-564-088 — Structural equations and mechanisms

A mechanism explanation identifies its operating regime.

### INV-564-089 — Structural equations and mechanisms

Failure modes and breakdown conditions are retained with the mechanism.

### INV-564-090 — Structural equations and mechanisms

A mechanism's components are not assumed universal across implementations.

### INV-564-091 — Structural equations and mechanisms

An equation's residual structure is inspected for omitted mechanisms.

### INV-564-092 — Structural equations and mechanisms

Parameter estimates are distinguished from structural assumptions.

### INV-564-093 — Structural equations and mechanisms

A mechanistic analogy preserves source and target mapping separately.

### INV-564-094 — Structural equations and mechanisms

A component-level explanation is not inferred from aggregate correlation alone.

### INV-564-095 — Structural equations and mechanisms

Mechanism validation includes at least one discriminating consequence.

### INV-564-096 — Structural equations and mechanisms

A mechanism can be partially supported without being marked fully validated.

### INV-564-097 — Structural equations and mechanisms

Alternative mechanisms remain available when evidence underdetermines internal structure.

### INV-564-098 — Structural equations and mechanisms

A mechanism's temporal delays are represented when materially relevant.

### INV-564-099 — Structural equations and mechanisms

Feedback loops specify stability or equilibrium assumptions where used.

### INV-564-100 — Structural equations and mechanisms

A mechanism description links every empirical claim to evidence or marks it conjectural.

### INV-564-101 — Confounding and identification

Potential confounders are considered before adjustment selection.

### INV-564-102 — Confounding and identification

A common cause is not declared absent merely because it is unmeasured.

### INV-564-103 — Confounding and identification

Adjustment sets are evaluated against the stated graph and estimand.

### INV-564-104 — Confounding and identification

Backdoor criteria are applied only under their formal assumptions.

### INV-564-105 — Confounding and identification

Frontdoor identification records mediator and confounding conditions.

### INV-564-106 — Confounding and identification

Instrumental-variable claims state relevance, exclusion and independence assumptions.

### INV-564-107 — Confounding and identification

Natural experiments document the assignment mechanism and possible violations.

### INV-564-108 — Confounding and identification

Regression adjustment alone is not claimed to eliminate unmeasured confounding.

### INV-564-109 — Confounding and identification

Collider conditioning risks are checked for every proposed adjustment set.

### INV-564-110 — Confounding and identification

Selection bias is analyzed independently of confounding.

### INV-564-111 — Confounding and identification

Positivity violations are reported rather than extrapolated invisibly.

### INV-564-112 — Confounding and identification

Consistency and treatment-version assumptions are checked.

### INV-564-113 — Confounding and identification

Identifiability is evaluated before numerical estimation.

### INV-564-114 — Confounding and identification

NOT_IDENTIFIABLE is a valid terminal result.

### INV-564-115 — Confounding and identification

Partial identification bounds are distinguished from point identification.

### INV-564-116 — Confounding and identification

Sensitivity analysis quantifies dependence on unmeasured confounding assumptions.

### INV-564-117 — Confounding and identification

Negative controls are selected with explicit causal rationale.

### INV-564-118 — Confounding and identification

Placebo outcomes and exposures are not chosen post hoc without disclosure.

### INV-564-119 — Confounding and identification

An estimator cannot repair a structurally unidentified estimand.

### INV-564-120 — Confounding and identification

Identification conclusions retain the graph and assumptions used.

### INV-564-121 — Confounding and identification

Multiple plausible graphs receive separate identification analyses.

### INV-564-122 — Confounding and identification

Transportability requires analysis of effect modifiers and population differences.

### INV-564-123 — Confounding and identification

Missing data assumptions are integrated into identification reasoning.

### INV-564-124 — Confounding and identification

A causal effect estimate includes design and identification uncertainty.

### INV-564-125 — Confounding and identification

The report states which additional measurement or intervention could resolve non-identifiability.

### INV-564-126 — Interventions and experiments

An intervention specifies target, level, timing and duration.

### INV-564-127 — Interventions and experiments

Hard and soft interventions have distinct formal semantics.

### INV-564-128 — Interventions and experiments

Random assignment procedure is recorded and auditable.

### INV-564-129 — Interventions and experiments

Treatment adherence and treatment receipt are distinct variables.

### INV-564-130 — Interventions and experiments

Co-interventions and contamination are measured or acknowledged.

### INV-564-131 — Interventions and experiments

Ethical and legal authorization precedes real-world intervention.

### INV-564-132 — Interventions and experiments

Simulation output never authorizes a physical intervention.

### INV-564-133 — Interventions and experiments

An intervention plan contains stop conditions and monitoring.

### INV-564-134 — Interventions and experiments

Intervention feasibility is assessed independently of expected information gain.

### INV-564-135 — Interventions and experiments

A natural experiment documents why assignment is plausibly exogenous.

### INV-564-136 — Interventions and experiments

A quasi-experiment lists design-specific identifying assumptions.

### INV-564-137 — Interventions and experiments

Intervention versions are recorded when implementation differs.

### INV-564-138 — Interventions and experiments

The control condition is operationally defined.

### INV-564-139 — Interventions and experiments

Blinding and allocation concealment are documented where applicable.

### INV-564-140 — Interventions and experiments

Sample size and precision planning precede interpretation of null effects.

### INV-564-141 — Interventions and experiments

Safety exclusions and adverse events remain in the evidence record.

### INV-564-142 — Interventions and experiments

An intervention on a downstream variable is not assumed to isolate upstream causes.

### INV-564-143 — Interventions and experiments

Soft intervention may preserve ordinary parent influences and must model them.

### INV-564-144 — Interventions and experiments

Multiple simultaneous interventions state interaction and interference assumptions.

### INV-564-145 — Interventions and experiments

An intervention's external validity is not presumed from internal validity.

### INV-564-146 — Interventions and experiments

Experiment proposals include expected discriminating outcomes across rival models.

### INV-564-147 — Interventions and experiments

An unauthorized or unsafe intervention is BLOCKED_PENDING_AUTHORIZATION.

### INV-564-148 — Interventions and experiments

Reversibility and recovery procedures are specified where feasible.

### INV-564-149 — Interventions and experiments

Researcher degrees of freedom are documented before analysis.

### INV-564-150 — Interventions and experiments

A failed intervention is not automatically evidence that the causal hypothesis is false.

### INV-564-151 — Counterfactuals and temporal dynamics

A counterfactual query identifies the factual context and hypothetical change.

### INV-564-152 — Counterfactuals and temporal dynamics

Counterfactual assumptions are attached to the causal model revision.

### INV-564-153 — Counterfactuals and temporal dynamics

Individual counterfactuals are not inferred from population averages without assumptions.

### INV-564-154 — Counterfactuals and temporal dynamics

Counterfactual outcomes are distinguished from observed outcomes.

### INV-564-155 — Counterfactuals and temporal dynamics

Temporal ordering and lag structure are explicit in dynamic models.

### INV-564-156 — Counterfactuals and temporal dynamics

Anticipatory behavior is considered when agents know future treatment.

### INV-564-157 — Counterfactuals and temporal dynamics

Time-varying confounders are handled with design-appropriate methods.

### INV-564-158 — Counterfactuals and temporal dynamics

Feedback is not represented as an instantaneous acyclic cycle.

### INV-564-159 — Counterfactuals and temporal dynamics

A dynamic model declares time step and update semantics.

### INV-564-160 — Counterfactuals and temporal dynamics

Nonstationarity is tested before pooling across regimes.

### INV-564-161 — Counterfactuals and temporal dynamics

Regime changes create scoped model versions or change points.

### INV-564-162 — Counterfactuals and temporal dynamics

Hysteresis is considered where system state depends on history.

### INV-564-163 — Counterfactuals and temporal dynamics

Delayed effects are not misclassified as absent effects at short follow-up.

### INV-564-164 — Counterfactuals and temporal dynamics

Counterfactual prediction reports model and parameter uncertainty.

### INV-564-165 — Counterfactuals and temporal dynamics

A counterfactual result can be not identifiable for the observed unit.

### INV-564-166 — Counterfactuals and temporal dynamics

Temporal aggregation preserves uncertainty about within-bin order.

### INV-564-167 — Counterfactuals and temporal dynamics

Concurrent causes are represented when ordering cannot be resolved.

### INV-564-168 — Counterfactuals and temporal dynamics

The model states whether time is discrete, continuous or event-based.

### INV-564-169 — Counterfactuals and temporal dynamics

Interference across time and units is modeled where relevant.

### INV-564-170 — Counterfactuals and temporal dynamics

A counterfactual contrast names the alternative treatment version.

### INV-564-171 — Counterfactuals and temporal dynamics

Potential outcome notation retains treatment assignment and received treatment distinctions.

### INV-564-172 — Counterfactuals and temporal dynamics

Survival and competing-risk outcomes retain event-time semantics.

### INV-564-173 — Counterfactuals and temporal dynamics

A temporal causal claim is scoped to sampling cadence and observation window.

### INV-564-174 — Counterfactuals and temporal dynamics

Dynamic stability claims include tested parameter and initial-condition ranges.

### INV-564-175 — Counterfactuals and temporal dynamics

Unobserved historical state is not fabricated to complete a counterfactual.

### INV-564-176 — Validation, robustness and falsification

Predictive performance and causal validity have separate evaluation records.

### INV-564-177 — Validation, robustness and falsification

Every causal model has at least one explicit falsification opportunity.

### INV-564-178 — Validation, robustness and falsification

Competing hypotheses generate contrasting predictions where possible.

### INV-564-179 — Validation, robustness and falsification

Validation data are separated from discovery data when feasible.

### INV-564-180 — Validation, robustness and falsification

Cross-validation does not substitute for causal identification.

### INV-564-181 — Validation, robustness and falsification

Sensitivity to graph alternatives is reported.

### INV-564-182 — Validation, robustness and falsification

Sensitivity to functional-form choices is reported.

### INV-564-183 — Validation, robustness and falsification

Parameter uncertainty is not confused with structural uncertainty.

### INV-564-184 — Validation, robustness and falsification

Out-of-distribution performance is evaluated before transport claims.

### INV-564-185 — Validation, robustness and falsification

Invariant relations are tested across environments rather than presumed.

### INV-564-186 — Validation, robustness and falsification

A failed invariance test triggers context or mechanism review.

### INV-564-187 — Validation, robustness and falsification

Negative results include power and precision information.

### INV-564-188 — Validation, robustness and falsification

A non-significant result is not proof of no effect.

### INV-564-189 — Validation, robustness and falsification

Equivalence claims use declared equivalence bounds.

### INV-564-190 — Validation, robustness and falsification

Replication status identifies independent versus repeated analysis of same data.

### INV-564-191 — Validation, robustness and falsification

Robustness checks are not selectively reported only when favorable.

### INV-564-192 — Validation, robustness and falsification

Residual diagnostics are retained for structural equations.

### INV-564-193 — Validation, robustness and falsification

Mechanism predictions are checked against observations not used to construct the mechanism.

### INV-564-194 — Validation, robustness and falsification

Counterexamples update scope and alternatives rather than being deleted.

### INV-564-195 — Validation, robustness and falsification

A model is not validated solely by reproducing its training data.

### INV-564-196 — Validation, robustness and falsification

Uncertainty intervals and their interpretation are documented.

### INV-564-197 — Validation, robustness and falsification

Calibration is assessed separately for each causal target where applicable.

### INV-564-198 — Validation, robustness and falsification

Stopping criteria are declared before unbounded analysis.

### INV-564-199 — Validation, robustness and falsification

A causal conclusion is downgraded when its critical assumption is falsified.

### INV-564-200 — Validation, robustness and falsification

Validation reports include failures and unresolved limitations.

### INV-564-201 — Scientific principles and cross-domain transfer

A scientific principle candidate retains derivation lineage.

### INV-564-202 — Scientific principles and cross-domain transfer

A principle's scope and boundary conditions are explicit.

### INV-564-203 — Scientific principles and cross-domain transfer

An empirical regularity is not labeled a universal law without broad evidence.

### INV-564-204 — Scientific principles and cross-domain transfer

A mathematical theorem is distinguished from an empirical law.

### INV-564-205 — Scientific principles and cross-domain transfer

A normative rule is not inferred from a descriptive regularity.

### INV-564-206 — Scientific principles and cross-domain transfer

Exceptions remain linked to the principle candidate.

### INV-564-207 — Scientific principles and cross-domain transfer

Cross-domain analogy is a hypothesis generator, not evidence of target causation.

### INV-564-208 — Scientific principles and cross-domain transfer

Source-to-target mapping records preserved and non-preserved relations.

### INV-564-209 — Scientific principles and cross-domain transfer

A transferred mechanism is tested in the target domain independently.

### INV-564-210 — Scientific principles and cross-domain transfer

A principle's units and dimensional structure are checked.

### INV-564-211 — Scientific principles and cross-domain transfer

A principle candidate identifies observations that could refute it.

### INV-564-212 — Scientific principles and cross-domain transfer

A domain-specific engineering rule is not generalized without scope analysis.

### INV-564-213 — Scientific principles and cross-domain transfer

A mechanism's portability is tested across environments.

### INV-564-214 — Scientific principles and cross-domain transfer

A principle can be superseded without erasing its historical use.

### INV-564-215 — Scientific principles and cross-domain transfer

Independent confirmations retain separate study provenance.

### INV-564-216 — Scientific principles and cross-domain transfer

A principle's evidence quality is not measured by citation count alone.

### INV-564-217 — Scientific principles and cross-domain transfer

A regularity derived from one dataset is marked dataset-limited.

### INV-564-218 — Scientific principles and cross-domain transfer

The system records known failure regimes and counterexamples.

### INV-564-219 — Scientific principles and cross-domain transfer

A scientific claim is not upgraded by repeated internal restatement.

### INV-564-220 — Scientific principles and cross-domain transfer

A principle candidate is reviewed by the canonical knowledge owner.

### INV-564-221 — Scientific principles and cross-domain transfer

The model records whether a relation is causal, constitutive or merely predictive.

### INV-564-222 — Scientific principles and cross-domain transfer

A causal explanation does not automatically imply a manipulable control variable.

### INV-564-223 — Scientific principles and cross-domain transfer

A principle is versioned when scope or formalization changes materially.

### INV-564-224 — Scientific principles and cross-domain transfer

A cross-scale inference states the aggregation assumptions.

### INV-564-225 — Scientific principles and cross-domain transfer

A scientific explanation exposes its limitations in human-readable form.

### INV-564-226 — Uncertainty, governance and resource discipline

Sampling, measurement, parameter and structural uncertainty are separate fields.

### INV-564-227 — Uncertainty, governance and resource discipline

Latent-confounding uncertainty is not hidden in a generic confidence score.

### INV-564-228 — Uncertainty, governance and resource discipline

Model-class uncertainty is recorded when multiple causal formalisms are plausible.

### INV-564-229 — Uncertainty, governance and resource discipline

Transport uncertainty is explicit when target and source environments differ.

### INV-564-230 — Uncertainty, governance and resource discipline

Assumption uncertainty is tracked separately from parameter uncertainty.

### INV-564-231 — Uncertainty, governance and resource discipline

A confidence score cannot override failed identification conditions.

### INV-564-232 — Uncertainty, governance and resource discipline

Every canonical update requires the authorized owner.

### INV-564-233 — Uncertainty, governance and resource discipline

AL-564 publishes candidates and does not directly write canonical knowledge stores.

### INV-564-234 — Uncertainty, governance and resource discipline

Causal claim revisions preserve prior content and supersession reason.

### INV-564-235 — Uncertainty, governance and resource discipline

Privacy and licensing constraints propagate to derived causal artifacts.

### INV-564-236 — Uncertainty, governance and resource discipline

High-risk experiment proposals require elevated review.

### INV-564-237 — Uncertainty, governance and resource discipline

Human authorization cannot be inferred from prior unrelated approvals.

### INV-564-238 — Uncertainty, governance and resource discipline

Resource limits are recorded without weakening safety constraints.

### INV-564-239 — Uncertainty, governance and resource discipline

Research stopping rules include uncertainty and remaining discriminating value.

### INV-564-240 — Uncertainty, governance and resource discipline

A method's assumptions are matched to actual data regime.

### INV-564-241 — Uncertainty, governance and resource discipline

Algorithmic outputs preserve software version and configuration.

### INV-564-242 — Uncertainty, governance and resource discipline

A causal report is reproducible from archived inputs and procedures.

### INV-564-243 — Uncertainty, governance and resource discipline

Unresolved conflicts are routed to AL-562 rather than silently reconciled.

### INV-564-244 — Uncertainty, governance and resource discipline

An audit records both successful and failed candidate models.

### INV-564-245 — Uncertainty, governance and resource discipline

A scientific claim can be deferred when evidence is insufficient.

### INV-564-246 — Uncertainty, governance and resource discipline

No automatic self-modification follows from causal discovery.

### INV-564-247 — Uncertainty, governance and resource discipline

A simulated policy outcome is not executed policy authorization.

### INV-564-248 — Uncertainty, governance and resource discipline

A model recommendation is distinct from an operational command.

### INV-564-249 — Uncertainty, governance and resource discipline

Owner handoff preserves provenance and unresolved questions.

### INV-564-250 — Uncertainty, governance and resource discipline

The final explanation distinguishes observed, inferred, assumed and simulated statements.

## 2. Read-only views

### V564-01 — CAUSAL_QUESTION_REGISTER

Questions, estimands, populations and time horizons. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-02 — VARIABLE_OPERATIONALIZATION_LEDGER

Variables, units, measurement versions, proxies and missingness. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-03 — EVIDENCE_DESIGN_MATRIX

Evidence records classified by observational/interventional/simulated design. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-04 — CAUSAL_GRAPH_CANDIDATES

Competing graphs, equivalence classes, edge orientation and provenance. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-05 — ASSUMPTION_LEDGER

Versioned assumptions and their verification state. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-06 — CONFOUNDING_AND_SELECTION_AUDIT

Potential common causes, colliders, selection and adjustment risks. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-07 — IDENTIFIABILITY_REPORT

Estimands, graph-specific identification results and unresolved conditions. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-08 — STRUCTURAL_EQUATION_REGISTRY

Structural assignments, units, functions, parameters and domains. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-09 — MECHANISM_COMPONENT_MAP

Components, activities, intermediate states, boundaries and unknown links. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-10 — INTERVENTION_AUTHORIZATION_QUEUE

Proposed interventions, risk, authorization, stop rules and blocked status. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-11 — COUNTERFACTUAL_QUERY_LEDGER

Factual contexts, hypothetical interventions and model assumptions. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-12 — MODEL_ROBUSTNESS_MATRIX

Alternative graphs, sensitivity analyses, negative controls and falsification. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-13 — SCIENTIFIC_PRINCIPLE_CANDIDATES

Regularities, principles, exceptions, scope and evidence lineage. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-14 — UNCERTAINTY_DECOMPOSITION_VIEW

Sampling, measurement, parameter, structural, latent and transport uncertainty. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

### V564-15 — CANONICAL_OWNER_HANDOFF_AUDIT

Candidate publications, approvals, rejections and immutable lineage. The view exposes source references, scope, status, timestamps, uncertainty and unresolved items. It does not mutate canonical records.

## 3. Cross-view constraints

- Every causal graph node resolves to a variable definition or an explicit latent/unknown declaration.
- Every causal edge resolves to an assumption/evidence bundle and retains orientation uncertainty.
- Every effect estimate resolves to an estimand and graph-specific identification report.
- Every mechanism resolves to components, boundaries, activities, unknown links and discriminating predictions.
- Every intervention resolves to authorization state; unauthorized interventions remain blocked.
- Every simulation output is labeled SIMULATED and cannot be queried as an empirical observation.
- Every principle candidate resolves to its evidence lineage, scope, exceptions and owner.
- Every owner handoff preserves immutable source references and rejected alternatives.
