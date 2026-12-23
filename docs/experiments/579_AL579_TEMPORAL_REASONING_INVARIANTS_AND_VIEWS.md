# AL-579 — Temporal reasoning invariants and read-only views

**Layer:** L1 documentary specification. Every view is read-only; forecast and scenario artifacts cannot mutate actual event history.

## 1. Invariants

### INV-579-001 — Temporal ontology and separation

past record is distinct from current observation.

### INV-579-002 — Temporal ontology and separation

current estimate is time-bounded.

### INV-579-003 — Temporal ontology and separation

future state is hypothetical until observed.

### INV-579-004 — Temporal ontology and separation

event time is distinct from record time.

### INV-579-005 — Temporal ontology and separation

valid time is distinct from transaction time.

### INV-579-006 — Temporal ontology and separation

forecast origin is explicit.

### INV-579-007 — Temporal ontology and separation

forecast horizon is explicit.

### INV-579-008 — Temporal ontology and separation

target time interval is explicit.

### INV-579-009 — Temporal ontology and separation

timezone is explicit or unknown.

### INV-579-010 — Temporal ontology and separation

clock precision is recorded.

### INV-579-011 — Temporal ontology and separation

clock uncertainty is retained.

### INV-579-012 — Temporal ontology and separation

temporal granularity is declared.

### INV-579-013 — Temporal ontology and separation

source timestamp is preserved.

### INV-579-014 — Temporal ontology and separation

derived timestamp is labeled.

### INV-579-015 — Temporal ontology and separation

forecast vintage is immutable.

### INV-579-016 — Temporal ontology and separation

actual outcome is not backdated.

### INV-579-017 — Temporal ontology and separation

unknown temporal interval remains unknown.

### INV-579-018 — Temporal ontology and separation

time ordering uncertainty is represented.

### INV-579-019 — Temporal ontology and separation

causal order is distinct from temporal order.

### INV-579-020 — Temporal ontology and separation

simulation is typed separately.

### INV-579-021 — Temporal ontology and separation

prediction is typed separately.

### INV-579-022 — Temporal ontology and separation

intention is typed separately.

### INV-579-023 — Temporal ontology and separation

plan is typed separately.

### INV-579-024 — Temporal ontology and separation

counterfactual is typed separately.

### INV-579-025 — Temporal ontology and separation

temporal schema is versioned.

### INV-579-026 — Evidence and current state

historical evidence links source records.

### INV-579-027 — Evidence and current state

historical episode is not treated as identical to present.

### INV-579-028 — Evidence and current state

similarity score is not identity proof.

### INV-579-029 — Evidence and current state

source provenance is preserved.

### INV-579-030 — Evidence and current state

source freshness is assessed.

### INV-579-031 — Evidence and current state

observation mode is explicit.

### INV-579-032 — Evidence and current state

measurement units are explicit.

### INV-579-033 — Evidence and current state

conflicting observations remain visible.

### INV-579-034 — Evidence and current state

current state includes observation cutoff.

### INV-579-035 — Evidence and current state

current state uncertainty is explicit.

### INV-579-036 — Evidence and current state

stale observation is labeled.

### INV-579-037 — Evidence and current state

missing observation is not imputed as fact.

### INV-579-038 — Evidence and current state

state estimator version is recorded.

### INV-579-039 — Evidence and current state

assumption is distinguished from observation.

### INV-579-040 — Evidence and current state

source reliability is scoped.

### INV-579-041 — Evidence and current state

evidence selection is reproducible.

### INV-579-042 — Evidence and current state

relevant negative evidence is retained.

### INV-579-043 — Evidence and current state

data transformations are versioned.

### INV-579-044 — Evidence and current state

state estimate has completeness status.

### INV-579-045 — Evidence and current state

unavailable source is disclosed.

### INV-579-046 — Evidence and current state

historical snapshot is pinned.

### INV-579-047 — Evidence and current state

current state cannot overwrite history.

### INV-579-048 — Evidence and current state

forecast input set is frozen.

### INV-579-049 — Evidence and current state

information cutoff prevents leakage.

### INV-579-050 — Evidence and current state

state reconstruction is auditable.

### INV-579-051 — Forecast question and modes

forecast question is explicit.

### INV-579-052 — Forecast question and modes

target variable is measurable or defined qualitatively.

### INV-579-053 — Forecast question and modes

outcome space is declared.

### INV-579-054 — Forecast question and modes

target horizon is declared.

### INV-579-055 — Forecast question and modes

conditioning information is recorded.

### INV-579-056 — Forecast question and modes

scoring rule is chosen before outcome where feasible.

### INV-579-057 — Forecast question and modes

simulation is not prediction.

### INV-579-058 — Forecast question and modes

prediction is not intention.

### INV-579-059 — Forecast question and modes

intention is not authorization.

### INV-579-060 — Forecast question and modes

plan is not forecast.

### INV-579-061 — Forecast question and modes

scenario is not outcome.

### INV-579-062 — Forecast question and modes

counterfactual is not factual forecast.

### INV-579-063 — Forecast question and modes

episodic simulation cites source elements.

### INV-579-064 — Forecast question and modes

semantic model assumptions are explicit.

### INV-579-065 — Forecast question and modes

forecast mode can be mixed only with labels.

### INV-579-066 — Forecast question and modes

probability requires defined outcome space.

### INV-579-067 — Forecast question and modes

qualitative likelihood has defined vocabulary.

### INV-579-068 — Forecast question and modes

confidence is distinct from event probability.

### INV-579-069 — Forecast question and modes

forecast scope is bounded.

### INV-579-070 — Forecast question and modes

forecast owner is recorded.

### INV-579-071 — Forecast question and modes

forecast version is immutable.

### INV-579-072 — Forecast question and modes

forecast expiry is explicit.

### INV-579-073 — Forecast question and modes

forecast can be withdrawn with reason.

### INV-579-074 — Forecast question and modes

ambiguous target blocks quantitative scoring.

### INV-579-075 — Forecast question and modes

forecast generation trace is retained.

### INV-579-076 — Scenario and causal structure

scenario has stable identifier.

### INV-579-077 — Scenario and causal structure

scenario assumptions are explicit.

### INV-579-078 — Scenario and causal structure

scenario start state is pinned.

### INV-579-079 — Scenario and causal structure

scenario horizon is explicit.

### INV-579-080 — Scenario and causal structure

scenario branches are labeled.

### INV-579-081 — Scenario and causal structure

branch trigger is observable or declared hypothetical.

### INV-579-082 — Scenario and causal structure

causal mechanism is explicit where claimed.

### INV-579-083 — Scenario and causal structure

correlation is not causal proof.

### INV-579-084 — Scenario and causal structure

alternative causal model is retained.

### INV-579-085 — Scenario and causal structure

intervention is distinct from observation.

### INV-579-086 — Scenario and causal structure

counterfactual branch is isolated.

### INV-579-087 — Scenario and causal structure

intervention variables are declared.

### INV-579-088 — Scenario and causal structure

unmodeled factor is acknowledged.

### INV-579-089 — Scenario and causal structure

confounders are considered.

### INV-579-090 — Scenario and causal structure

causal direction is supported.

### INV-579-091 — Scenario and causal structure

temporal dependency is acyclic or justified.

### INV-579-092 — Scenario and causal structure

scenario constraints are checked.

### INV-579-093 — Scenario and causal structure

scenario probability is evidence-based.

### INV-579-094 — Scenario and causal structure

mutually exclusive outcomes are normalized where applicable.

### INV-579-095 — Scenario and causal structure

scenario coverage limitations are disclosed.

### INV-579-096 — Scenario and causal structure

scenario comparison uses shared criteria.

### INV-579-097 — Scenario and causal structure

scenario is reproducible from model version.

### INV-579-098 — Scenario and causal structure

scenario does not mutate actual state.

### INV-579-099 — Scenario and causal structure

scenario result is not canonical memory.

### INV-579-100 — Scenario and causal structure

scenario pruning records rationale.

### INV-579-101 — Uncertainty and calibration

epistemic uncertainty is represented.

### INV-579-102 — Uncertainty and calibration

aleatoric uncertainty is represented.

### INV-579-103 — Uncertainty and calibration

unknown model uncertainty is disclosed.

### INV-579-104 — Uncertainty and calibration

uncertainty propagates through dependencies.

### INV-579-105 — Uncertainty and calibration

probability is not fabricated.

### INV-579-106 — Uncertainty and calibration

calibration is evaluated by horizon.

### INV-579-107 — Uncertainty and calibration

calibration dataset is time-indexed.

### INV-579-108 — Uncertainty and calibration

proper scoring rule is declared.

### INV-579-109 — Uncertainty and calibration

score is matched to target type.

### INV-579-110 — Uncertainty and calibration

resolution is distinguished from calibration.

### INV-579-111 — Uncertainty and calibration

sharpness is not accuracy.

### INV-579-112 — Uncertainty and calibration

sample size is reported.

### INV-579-113 — Uncertainty and calibration

confidence interval semantics are explicit.

### INV-579-114 — Uncertainty and calibration

base rate is considered.

### INV-579-115 — Uncertainty and calibration

forecast confidence is not verbal certainty.

### INV-579-116 — Uncertainty and calibration

distribution shift is monitored.

### INV-579-117 — Uncertainty and calibration

rare event limitations are disclosed.

### INV-579-118 — Uncertainty and calibration

forecast aggregation method is explicit.

### INV-579-119 — Uncertainty and calibration

dependent forecasts are not assumed independent.

### INV-579-120 — Uncertainty and calibration

missing outcomes are not scored as misses.

### INV-579-121 — Uncertainty and calibration

censored outcomes are represented.

### INV-579-122 — Uncertainty and calibration

forecast revision retains prior vintage.

### INV-579-123 — Uncertainty and calibration

overconfidence is measured.

### INV-579-124 — Uncertainty and calibration

underconfidence is measured.

### INV-579-125 — Uncertainty and calibration

calibration failure triggers review.

### INV-579-126 — Planning and prospective intentions

plan references explicit goal.

### INV-579-127 — Planning and prospective intentions

goal owner and scope are explicit.

### INV-579-128 — Planning and prospective intentions

goal validity interval is checked.

### INV-579-129 — Planning and prospective intentions

action sequence has dependencies.

### INV-579-130 — Planning and prospective intentions

action duration is estimated or unknown.

### INV-579-131 — Planning and prospective intentions

deadline is explicit.

### INV-579-132 — Planning and prospective intentions

resource constraint is explicit.

### INV-579-133 — Planning and prospective intentions

temporal precedence is checked.

### INV-579-134 — Planning and prospective intentions

parallel actions are represented.

### INV-579-135 — Planning and prospective intentions

schedule uncertainty margin is declared.

### INV-579-136 — Planning and prospective intentions

contingency branch has trigger.

### INV-579-137 — Planning and prospective intentions

fallback plan is explicit.

### INV-579-138 — Planning and prospective intentions

plan forecast is distinct from plan.

### INV-579-139 — Planning and prospective intentions

intention has trigger condition.

### INV-579-140 — Planning and prospective intentions

intention has due interval.

### INV-579-141 — Planning and prospective intentions

intention has owner.

### INV-579-142 — Planning and prospective intentions

intention has expiry.

### INV-579-143 — Planning and prospective intentions

intention completion requires evidence.

### INV-579-144 — Planning and prospective intentions

overdue intention is surfaced.

### INV-579-145 — Planning and prospective intentions

superseded intention is retained.

### INV-579-146 — Planning and prospective intentions

reminder does not authorize action.

### INV-579-147 — Planning and prospective intentions

action still requires AL-575 authorization.

### INV-579-148 — Planning and prospective intentions

irreversible action requires risk review.

### INV-579-149 — Planning and prospective intentions

plan deviation is detected.

### INV-579-150 — Planning and prospective intentions

plan update preserves history.

### INV-579-151 — Monitoring and reconciliation

forecast outcome variable is monitored.

### INV-579-152 — Monitoring and reconciliation

observation is matched to forecast target.

### INV-579-153 — Monitoring and reconciliation

observation time is checked against horizon.

### INV-579-154 — Monitoring and reconciliation

actual outcome source is independent where feasible.

### INV-579-155 — Monitoring and reconciliation

forecast vintage is retained.

### INV-579-156 — Monitoring and reconciliation

forecast versus observation comparison is reproducible.

### INV-579-157 — Monitoring and reconciliation

partial outcome is labeled.

### INV-579-158 — Monitoring and reconciliation

not-yet-observed outcome is not scored.

### INV-579-159 — Monitoring and reconciliation

outcome measurement uncertainty is included.

### INV-579-160 — Monitoring and reconciliation

forecast invalidation is recorded.

### INV-579-161 — Monitoring and reconciliation

deviation threshold is declared.

### INV-579-162 — Monitoring and reconciliation

regime shift is detected.

### INV-579-163 — Monitoring and reconciliation

model drift is monitored.

### INV-579-164 — Monitoring and reconciliation

prediction error is classified.

### INV-579-165 — Monitoring and reconciliation

execution deviation is separate from forecast error.

### INV-579-166 — Monitoring and reconciliation

data error is separate from model error.

### INV-579-167 — Monitoring and reconciliation

stochastic variation is considered.

### INV-579-168 — Monitoring and reconciliation

target ambiguity is reported.

### INV-579-169 — Monitoring and reconciliation

post-hoc adjustment is prohibited.

### INV-579-170 — Monitoring and reconciliation

hindsight leakage is prevented.

### INV-579-171 — Monitoring and reconciliation

forecast revision is appended.

### INV-579-172 — Monitoring and reconciliation

error attribution has evidence.

### INV-579-173 — Monitoring and reconciliation

learning proposal is owner-governed.

### INV-579-174 — Monitoring and reconciliation

monitoring stop condition is explicit.

### INV-579-175 — Monitoring and reconciliation

unresolved discrepancy remains open.

### INV-579-176 — Temporal integrity and cross-module boundaries

AL-578 history is source of historical episodes.

### INV-579-177 — Temporal integrity and cross-module boundaries

AL-577 capability claims remain scoped.

### INV-579-178 — Temporal integrity and cross-module boundaries

AL-576 skill status remains canonical.

### INV-579-179 — Temporal integrity and cross-module boundaries

AL-575 execution authorization remains mandatory.

### INV-579-180 — Temporal integrity and cross-module boundaries

AL-574 plan authority remains intact.

### INV-579-181 — Temporal integrity and cross-module boundaries

AL-572 observation provenance is preserved.

### INV-579-182 — Temporal integrity and cross-module boundaries

AL-571 integration uses typed references.

### INV-579-183 — Temporal integrity and cross-module boundaries

AL-570 executive control remains authoritative.

### INV-579-184 — Temporal integrity and cross-module boundaries

AL-569 reasoning trace is linked.

### INV-579-185 — Temporal integrity and cross-module boundaries

AL-567 memory update owner remains canonical.

### INV-579-186 — Temporal integrity and cross-module boundaries

past authorization never persists automatically.

### INV-579-187 — Temporal integrity and cross-module boundaries

past competence never proves current competence.

### INV-579-188 — Temporal integrity and cross-module boundaries

past goal never becomes current goal automatically.

### INV-579-189 — Temporal integrity and cross-module boundaries

future scenario never enters actual event ledger.

### INV-579-190 — Temporal integrity and cross-module boundaries

simulation never dispatches external side effect.

### INV-579-191 — Temporal integrity and cross-module boundaries

forecast cannot grant capability.

### INV-579-192 — Temporal integrity and cross-module boundaries

forecast cannot grant permission.

### INV-579-193 — Temporal integrity and cross-module boundaries

plan cannot grant authorization.

### INV-579-194 — Temporal integrity and cross-module boundaries

human approval receipt is retained.

### INV-579-195 — Temporal integrity and cross-module boundaries

cross-module mutation is prohibited.

### INV-579-196 — Temporal integrity and cross-module boundaries

temporal reference is stable.

### INV-579-197 — Temporal integrity and cross-module boundaries

module version is pinned.

### INV-579-198 — Temporal integrity and cross-module boundaries

schema migration preserves time semantics.

### INV-579-199 — Temporal integrity and cross-module boundaries

temporal conflict is escalated.

### INV-579-200 — Temporal integrity and cross-module boundaries

audit lineage is complete.

### INV-579-201 — Evaluation, governance and lifecycle

forecast evaluation dataset has cutoff timestamp.

### INV-579-202 — Evaluation, governance and lifecycle

training and evaluation periods are separated.

### INV-579-203 — Evaluation, governance and lifecycle

future information leakage is tested.

### INV-579-204 — Evaluation, governance and lifecycle

forecast scoring rule is versioned.

### INV-579-205 — Evaluation, governance and lifecycle

baseline forecast is retained.

### INV-579-206 — Evaluation, governance and lifecycle

forecast skill is compared with baseline.

### INV-579-207 — Evaluation, governance and lifecycle

calibration subgroup is evaluated.

### INV-579-208 — Evaluation, governance and lifecycle

horizon-specific performance is evaluated.

### INV-579-209 — Evaluation, governance and lifecycle

rare-event performance limitation is stated.

### INV-579-210 — Evaluation, governance and lifecycle

scenario coverage is evaluated.

### INV-579-211 — Evaluation, governance and lifecycle

counterfactual isolation is tested.

### INV-579-212 — Evaluation, governance and lifecycle

temporal paradox detection is tested.

### INV-579-213 — Evaluation, governance and lifecycle

deadline and intention expiry are tested.

### INV-579-214 — Evaluation, governance and lifecycle

resource feasibility is tested.

### INV-579-215 — Evaluation, governance and lifecycle

human clarification trigger is tested.

### INV-579-216 — Evaluation, governance and lifecycle

risk screening is tested.

### INV-579-217 — Evaluation, governance and lifecycle

privacy labels propagate.

### INV-579-218 — Evaluation, governance and lifecycle

forecast access is authorized.

### INV-579-219 — Evaluation, governance and lifecycle

sensitive future inference is minimized.

### INV-579-220 — Evaluation, governance and lifecycle

forecast retention policy is explicit.

### INV-579-221 — Evaluation, governance and lifecycle

human review decision is attributed.

### INV-579-222 — Evaluation, governance and lifecycle

model revision approval is recorded.

### INV-579-223 — Evaluation, governance and lifecycle

reproducibility artifacts are pinned.

### INV-579-224 — Evaluation, governance and lifecycle

closure records outcome or unresolved state.

### INV-579-225 — Evaluation, governance and lifecycle

archive preserves forecast vintage.

### INV-579-226 — Temporal continuity and multi-horizon reasoning

past-present link cites historical evidence.

### INV-579-227 — Temporal continuity and multi-horizon reasoning

present-future link cites current state.

### INV-579-228 — Temporal continuity and multi-horizon reasoning

future outcome is never represented as known.

### INV-579-229 — Temporal continuity and multi-horizon reasoning

short horizon does not silently replace long horizon.

### INV-579-230 — Temporal continuity and multi-horizon reasoning

horizon trade-off is explicit.

### INV-579-231 — Temporal continuity and multi-horizon reasoning

multi-horizon dependencies are represented.

### INV-579-232 — Temporal continuity and multi-horizon reasoning

long-term milestone has intermediate checkpoints.

### INV-579-233 — Temporal continuity and multi-horizon reasoning

forecast checkpoint has due time.

### INV-579-234 — Temporal continuity and multi-horizon reasoning

scenario branch has activation criteria.

### INV-579-235 — Temporal continuity and multi-horizon reasoning

branch activation is logged.

### INV-579-236 — Temporal continuity and multi-horizon reasoning

goal conflict across horizons is surfaced.

### INV-579-237 — Temporal continuity and multi-horizon reasoning

temporal discounting assumption is explicit.

### INV-579-238 — Temporal continuity and multi-horizon reasoning

irreversibility is evaluated.

### INV-579-239 — Temporal continuity and multi-horizon reasoning

delayed consequence is considered.

### INV-579-240 — Temporal continuity and multi-horizon reasoning

feedback delay is represented.

### INV-579-241 — Temporal continuity and multi-horizon reasoning

resource depletion over time is modeled.

### INV-579-242 — Temporal continuity and multi-horizon reasoning

state transition timing is explicit.

### INV-579-243 — Temporal continuity and multi-horizon reasoning

periodic process is represented.

### INV-579-244 — Temporal continuity and multi-horizon reasoning

deadline collision is detected.

### INV-579-245 — Temporal continuity and multi-horizon reasoning

schedule slack is measured or unknown.

### INV-579-246 — Temporal continuity and multi-horizon reasoning

forecast update cadence is explicit.

### INV-579-247 — Temporal continuity and multi-horizon reasoning

forecast staleness threshold is declared.

### INV-579-248 — Temporal continuity and multi-horizon reasoning

interruption recovery restores temporal context.

### INV-579-249 — Temporal continuity and multi-horizon reasoning

recovery revalidates current state.

### INV-579-250 — Temporal continuity and multi-horizon reasoning

recovery does not assume old future remains valid.

### INV-579-251 — Explanation and user collaboration

forecast explanation names target and horizon.

### INV-579-252 — Explanation and user collaboration

assumptions are listed.

### INV-579-253 — Explanation and user collaboration

evidence is linked.

### INV-579-254 — Explanation and user collaboration

uncertainty is explained.

### INV-579-255 — Explanation and user collaboration

alternatives are not hidden.

### INV-579-256 — Explanation and user collaboration

probability semantics are explained.

### INV-579-257 — Explanation and user collaboration

prediction is distinguished from promise.

### INV-579-258 — Explanation and user collaboration

plan is distinguished from commitment.

### INV-579-259 — Explanation and user collaboration

intention is distinguished from action.

### INV-579-260 — Explanation and user collaboration

user-provided deadline is attributed.

### INV-579-261 — Explanation and user collaboration

ambiguous time asks clarification.

### INV-579-262 — Explanation and user collaboration

local timezone is not guessed silently.

### INV-579-263 — Explanation and user collaboration

unknown date remains unknown.

### INV-579-264 — Explanation and user collaboration

material risk is disclosed.

### INV-579-265 — Explanation and user collaboration

irreversible effect is highlighted.

### INV-579-266 — Explanation and user collaboration

human review requirement is explicit.

### INV-579-267 — Explanation and user collaboration

explanation trace matches forecast artifact.

### INV-579-268 — Explanation and user collaboration

retrospective explanation is labeled.

### INV-579-269 — Explanation and user collaboration

scenario narrative cannot add unsupported detail.

### INV-579-270 — Explanation and user collaboration

user correction is attributed.

### INV-579-271 — Explanation and user collaboration

user feedback is not automatically ground truth.

### INV-579-272 — Explanation and user collaboration

forecast wording avoids certainty inflation.

### INV-579-273 — Explanation and user collaboration

limitations are stated.

### INV-579-274 — Explanation and user collaboration

explanation is reproducible.

### INV-579-275 — Explanation and user collaboration

disclosure does not mutate forecast.

### INV-579-276 — Failure containment and closure

forecast generation failure is visible.

### INV-579-277 — Failure containment and closure

incomplete inputs block unsupported precision.

### INV-579-278 — Failure containment and closure

invalid model version blocks generation.

### INV-579-279 — Failure containment and closure

broken provenance blocks certification.

### INV-579-280 — Failure containment and closure

time parsing ambiguity is surfaced.

### INV-579-281 — Failure containment and closure

clock drift is surfaced.

### INV-579-282 — Failure containment and closure

scenario explosion is bounded.

### INV-579-283 — Failure containment and closure

resource exhaustion yields partial status.

### INV-579-284 — Failure containment and closure

uncertainty overflow is disclosed.

### INV-579-285 — Failure containment and closure

contradictory constraints block feasible plan claim.

### INV-579-286 — Failure containment and closure

unsafe branch is quarantined.

### INV-579-287 — Failure containment and closure

unauthorized action remains blocked.

### INV-579-288 — Failure containment and closure

failed monitoring is not interpreted as no event.

### INV-579-289 — Failure containment and closure

missing outcome remains unresolved.

### INV-579-290 — Failure containment and closure

forecast withdrawal preserves history.

### INV-579-291 — Failure containment and closure

stale forecast is marked stale.

### INV-579-292 — Failure containment and closure

recovery checkpoint is verified.

### INV-579-293 — Failure containment and closure

closure requires outcome status.

### INV-579-294 — Failure containment and closure

unresolved forecast is archived as unresolved.

### INV-579-295 — Failure containment and closure

evaluation failure blocks promotion.

### INV-579-296 — Failure containment and closure

governance failure blocks canonical update.

### INV-579-297 — Failure containment and closure

retention disposition is explicit.

### INV-579-298 — Failure containment and closure

archive integrity is checked.

### INV-579-299 — Failure containment and closure

audit is read-only.

### INV-579-300 — Failure containment and closure

lifecycle status is traceable.

## 2. Read-only views

### V579-01 — TEMPORAL_FRAME

Past, present and future typed references with event/record/valid times, horizon and uncertainty. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-02 — HISTORICAL_EVIDENCE_INPUTS

Selected historical episodes, source provenance, context match and recency. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-03 — CURRENT_STATE_ESTIMATE

Time-bounded current-state estimate, observations, conflicts, freshness and missing evidence. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-04 — FORECAST_QUESTION_REGISTRY

Forecast target, outcome space, horizon, conditioning set, scoring rule and owner. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-05 — FORECAST_VINTAGES

Immutable forecast versions, input cutoffs, model versions and revision lineage. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-06 — SCENARIO_BRANCH_TREE

Alternative trajectories, assumptions, branch triggers, causal models and constraints. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-07 — UNCERTAINTY_AND_CALIBRATION

Uncertainty decomposition, horizon-specific calibration, resolution, sharpness and scores. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-08 — PLAN_FORECAST_ALIGNMENT

Goal states, plans, predicted consequences, causal gaps and feasibility constraints. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-09 — PROSPECTIVE_INTENTION_LEDGER

Future intentions, triggers, due windows, owners, expiry and completion evidence. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-10 — TEMPORAL_SCHEDULE_AND_RESOURCES

Action durations, dependencies, deadlines, resource occupancy, slack and risk. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-11 — COUNTERFACTUAL_SANDBOX

Isolated interventions, altered variables, assumptions and non-factual branch outputs. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-12 — FORECAST_MONITORING

Observed triggers, target measurements, horizon status, deviations and invalidation events. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-13 — PREDICTION_OUTCOME_RECONCILIATION

Matched forecasts and observations, error classes, provenance and unresolved outcomes. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-14 — MULTI_HORIZON_GOAL_TRAJECTORY

Immediate through long-term scenarios, milestones, conflicts and checkpoints. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

### V579-15 — TEMPORAL_GOVERNANCE_AUDIT

Information cutoffs, leakage checks, approvals, safety boundaries, retention and closure. The view exposes time semantics, provenance, model version, uncertainty, horizon, status and owner disposition. It cannot alter source observations, historical events or canonical state.

## 3. Cross-view integrity

- Every forecast resolves to an immutable vintage, information cutoff, model version, target and horizon.
- Every scenario resolves to a pinned initial state and explicit assumptions.
- Every outcome comparison resolves to the forecast vintage and independently sourced observation.
- Every intention exposes owner, trigger, due interval, expiry and completion evidence.
- Every counterfactual remains isolated from actual event history and external side effects.
- Every canonical learning update resolves to the responsible owner's approval.
