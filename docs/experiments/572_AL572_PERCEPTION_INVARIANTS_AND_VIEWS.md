# AL-572 — Perception invariants and read-only audit views

**Layer:** L1. All views are read-only. Invariants apply to observation ingestion, modality processing, association, world-state estimation, active perception and governance.

## 1. Invariants

### INV-572-001 — Observation identity and provenance

every observation has stable ID

### INV-572-002 — Observation identity and provenance

source identity is explicit

### INV-572-003 — Observation identity and provenance

native payload is retained or its absence declared

### INV-572-004 — Observation identity and provenance

payload integrity is checked

### INV-572-005 — Observation identity and provenance

acquisition method is recorded

### INV-572-006 — Observation identity and provenance

capture time is distinct from arrival time

### INV-572-007 — Observation identity and provenance

sequence identity is preserved

### INV-572-008 — Observation identity and provenance

source clock uncertainty is recorded

### INV-572-009 — Observation identity and provenance

decoder version is recorded

### INV-572-010 — Observation identity and provenance

calibration version is recorded

### INV-572-011 — Observation identity and provenance

rights and access labels propagate

### INV-572-012 — Observation identity and provenance

raw evidence is immutable

### INV-572-013 — Observation identity and provenance

derived artifacts link to source spans

### INV-572-014 — Observation identity and provenance

transformation lineage is complete

### INV-572-015 — Observation identity and provenance

source truncation is explicit

### INV-572-016 — Observation identity and provenance

compression loss is recorded

### INV-572-017 — Observation identity and provenance

synthetic input is labeled

### INV-572-018 — Observation identity and provenance

tool output is not mislabeled as sensor observation

### INV-572-019 — Observation identity and provenance

human annotation has attributed author

### INV-572-020 — Observation identity and provenance

replay references exact source version

### INV-572-021 — Observation identity and provenance

duplicate observation is detectable

### INV-572-022 — Observation identity and provenance

observation scope is explicit

### INV-572-023 — Observation identity and provenance

observation lifecycle is auditable

### INV-572-024 — Observation identity and provenance

source deletion does not fabricate replacement

### INV-572-025 — Observation identity and provenance

unavailable source payload is declared

### INV-572-026 — Modality and signal quality

modality type is explicit

### INV-572-027 — Modality and signal quality

native units are preserved

### INV-572-028 — Modality and signal quality

sampling rate is recorded

### INV-572-029 — Modality and signal quality

resolution is recorded

### INV-572-030 — Modality and signal quality

sensor health is independent of scene confidence

### INV-572-031 — Modality and signal quality

clipping is detectable

### INV-572-032 — Modality and signal quality

occlusion is represented

### INV-572-033 — Modality and signal quality

saturation is represented

### INV-572-034 — Modality and signal quality

noise model is explicit

### INV-572-035 — Modality and signal quality

missing segment is explicit

### INV-572-036 — Modality and signal quality

compression artifacts are considered

### INV-572-037 — Modality and signal quality

decoder failure is not a negative observation

### INV-572-038 — Modality and signal quality

modality adapter is versioned

### INV-572-039 — Modality and signal quality

feature extraction is versioned

### INV-572-040 — Modality and signal quality

feature links source region

### INV-572-041 — Modality and signal quality

text offsets preserve source coordinates

### INV-572-042 — Modality and signal quality

audio segment timestamps are retained

### INV-572-043 — Modality and signal quality

video frame index is retained

### INV-572-044 — Modality and signal quality

point-cloud frame and units are retained

### INV-572-045 — Modality and signal quality

image orientation is preserved

### INV-572-046 — Modality and signal quality

color space is declared where relevant

### INV-572-047 — Modality and signal quality

signal preprocessing is traceable

### INV-572-048 — Modality and signal quality

quality score components are separate

### INV-572-049 — Modality and signal quality

low quality does not silently disappear

### INV-572-050 — Modality and signal quality

quality gate is reproducible

### INV-572-051 — Time, space and calibration

capture time differs from processing time

### INV-572-052 — Time, space and calibration

arrival time differs from event time

### INV-572-053 — Time, space and calibration

clock offset is estimated not assumed

### INV-572-054 — Time, space and calibration

clock drift is monitored

### INV-572-055 — Time, space and calibration

timestamp precision is not overstated

### INV-572-056 — Time, space and calibration

sequence order is preserved

### INV-572-057 — Time, space and calibration

out-of-order data is handled

### INV-572-058 — Time, space and calibration

time synchronization uncertainty is propagated

### INV-572-059 — Time, space and calibration

coordinate frame is named

### INV-572-060 — Time, space and calibration

frame transform is versioned

### INV-572-061 — Time, space and calibration

units are dimensionally compatible

### INV-572-062 — Time, space and calibration

handedness is explicit

### INV-572-063 — Time, space and calibration

origin is explicit

### INV-572-064 — Time, space and calibration

intrinsic calibration is versioned

### INV-572-065 — Time, space and calibration

extrinsic calibration is versioned

### INV-572-066 — Time, space and calibration

calibration uncertainty is propagated

### INV-572-067 — Time, space and calibration

scale ambiguity is explicit

### INV-572-068 — Time, space and calibration

spatial resolution is explicit

### INV-572-069 — Time, space and calibration

transform composition order is explicit

### INV-572-070 — Time, space and calibration

transform inverse validity is checked

### INV-572-071 — Time, space and calibration

reference frame changes are audited

### INV-572-072 — Time, space and calibration

temporal alignment is reversible

### INV-572-073 — Time, space and calibration

spatial alignment preserves raw coordinates

### INV-572-074 — Time, space and calibration

missing calibration blocks metric claims

### INV-572-075 — Time, space and calibration

clock reset is detectable

### INV-572-076 — Association, identity and binding

association is a hypothesis

### INV-572-077 — Association, identity and binding

common cause is not presumed

### INV-572-078 — Association, identity and binding

separate causes remain possible

### INV-572-079 — Association, identity and binding

association uses temporal evidence

### INV-572-080 — Association, identity and binding

association uses spatial evidence

### INV-572-081 — Association, identity and binding

feature-specific match is allowed

### INV-572-082 — Association, identity and binding

identity is not lexical similarity

### INV-572-083 — Association, identity and binding

identity merge requires evidence

### INV-572-084 — Association, identity and binding

identity split preserves history

### INV-572-085 — Association, identity and binding

track continuity uncertainty is explicit

### INV-572-086 — Association, identity and binding

occlusion does not imply disappearance

### INV-572-087 — Association, identity and binding

re-identification has traceable basis

### INV-572-088 — Association, identity and binding

speaker attribution is not inferred from text alone

### INV-572-089 — Association, identity and binding

entity aliases retain context

### INV-572-090 — Association, identity and binding

one observation may support multiple candidates

### INV-572-091 — Association, identity and binding

candidate alternatives are retained

### INV-572-092 — Association, identity and binding

association model version is recorded

### INV-572-093 — Association, identity and binding

association thresholds are calibrated

### INV-572-094 — Association, identity and binding

false match cost is considered

### INV-572-095 — Association, identity and binding

cross-modal mismatch is surfaced

### INV-572-096 — Association, identity and binding

source binding can remain unresolved

### INV-572-097 — Association, identity and binding

causal relation is not identity

### INV-572-098 — Association, identity and binding

identity confidence is not world truth

### INV-572-099 — Association, identity and binding

association decisions are replayable

### INV-572-101 — Fusion and uncertainty

modality reliability is estimated

### INV-572-102 — Fusion and uncertainty

uncertainty components remain separate

### INV-572-103 — Fusion and uncertainty

fusion requires source compatibility

### INV-572-104 — Fusion and uncertainty

fusion requires temporal compatibility

### INV-572-105 — Fusion and uncertainty

fusion requires spatial compatibility

### INV-572-106 — Fusion and uncertainty

fusion requires causal compatibility

### INV-572-107 — Fusion and uncertainty

conflicting modalities are not averaged blindly

### INV-572-108 — Fusion and uncertainty

missing modality is not zero evidence

### INV-572-109 — Fusion and uncertainty

prior influence is declared

### INV-572-110 — Fusion and uncertainty

prior cannot erase observation

### INV-572-111 — Fusion and uncertainty

posterior assumptions are recorded

### INV-572-112 — Fusion and uncertainty

calibration is task-specific

### INV-572-113 — Fusion and uncertainty

confidence is not probability unless defined

### INV-572-114 — Fusion and uncertainty

interval bounds preserve units

### INV-572-115 — Fusion and uncertainty

correlated modalities are not double-counted

### INV-572-116 — Fusion and uncertainty

shared upstream sensor data is detected

### INV-572-117 — Fusion and uncertainty

model uncertainty is distinct from noise

### INV-572-118 — Fusion and uncertainty

association uncertainty is propagated

### INV-572-119 — Fusion and uncertainty

uncertainty grows under unsupported extrapolation

### INV-572-120 — Fusion and uncertainty

fusion can be reversed to component estimates

### INV-572-121 — Fusion and uncertainty

segregation remains a valid result

### INV-572-122 — Fusion and uncertainty

abstention is allowed

### INV-572-123 — Fusion and uncertainty

uncertainty calibration is evaluated

### INV-572-124 — Fusion and uncertainty

fusion rationale is stored

### INV-572-125 — Fusion and uncertainty

integration policy is versioned

### INV-572-126 — Objects, events and scene structure

object proposal links source evidence

### INV-572-127 — Objects, events and scene structure

event proposal links source evidence

### INV-572-128 — Objects, events and scene structure

attributes have temporal validity

### INV-572-129 — Objects, events and scene structure

relations are typed

### INV-572-130 — Objects, events and scene structure

relation direction is preserved

### INV-572-131 — Objects, events and scene structure

spatial relation has frame

### INV-572-132 — Objects, events and scene structure

temporal relation has interval

### INV-572-133 — Objects, events and scene structure

event boundaries have uncertainty

### INV-572-134 — Objects, events and scene structure

scene graph is versioned

### INV-572-135 — Objects, events and scene structure

graph edges have provenance

### INV-572-136 — Objects, events and scene structure

unknown attribute is distinct from false

### INV-572-137 — Objects, events and scene structure

not detected is distinct from absent

### INV-572-138 — Objects, events and scene structure

occluded is distinct from absent

### INV-572-139 — Objects, events and scene structure

negative evidence has observation protocol

### INV-572-140 — Objects, events and scene structure

entity state has valid time

### INV-572-141 — Objects, events and scene structure

state transition has supporting event

### INV-572-142 — Objects, events and scene structure

physical units are preserved

### INV-572-143 — Objects, events and scene structure

geometry resolution is declared

### INV-572-144 — Objects, events and scene structure

topology is distinct from metric geometry

### INV-572-145 — Objects, events and scene structure

reconstruction uncertainty is retained

### INV-572-146 — Objects, events and scene structure

language grounding preserves ambiguity

### INV-572-147 — Objects, events and scene structure

negation is preserved

### INV-572-148 — Objects, events and scene structure

quantifier scope is preserved

### INV-572-149 — Objects, events and scene structure

scene summary links detailed graph

### INV-572-150 — Objects, events and scene structure

graph consistency does not prove reality

### INV-572-151 — World-state and situatedness

world state has revision

### INV-572-152 — World-state and situatedness

state estimate has timestamp

### INV-572-153 — World-state and situatedness

state estimate has scope

### INV-572-154 — World-state and situatedness

state provenance is complete

### INV-572-155 — World-state and situatedness

prediction is not observation

### INV-572-156 — World-state and situatedness

simulation is not observation

### INV-572-157 — World-state and situatedness

counterfactual is not historical fact

### INV-572-158 — World-state and situatedness

self-generated action is attributed

### INV-572-159 — World-state and situatedness

external event is source-attributed

### INV-572-160 — World-state and situatedness

agent pose has explicit source

### INV-572-161 — World-state and situatedness

system identity is not inferred from scene

### INV-572-162 — World-state and situatedness

state transition model is versioned

### INV-572-163 — World-state and situatedness

state decay policy is explicit

### INV-572-164 — World-state and situatedness

stale state is flagged

### INV-572-165 — World-state and situatedness

contradictory state branches can coexist

### INV-572-166 — World-state and situatedness

world state does not overwrite raw evidence

### INV-572-167 — World-state and situatedness

unknown state is represented

### INV-572-168 — World-state and situatedness

unobserved region is represented

### INV-572-169 — World-state and situatedness

not applicable is distinct from unknown

### INV-572-170 — World-state and situatedness

state confidence is calibrated

### INV-572-171 — World-state and situatedness

state update is replayable

### INV-572-172 — World-state and situatedness

world model is task-conditioned

### INV-572-173 — World-state and situatedness

world model is not canonical memory

### INV-572-174 — World-state and situatedness

world revision handoff is traceable

### INV-572-175 — World-state and situatedness

state closure accounts for pending observations

### INV-572-176 — Prediction, action and active perception

prediction carries horizon

### INV-572-177 — Prediction, action and active perception

prediction carries model version

### INV-572-178 — Prediction, action and active perception

prediction carries assumptions

### INV-572-179 — Prediction, action and active perception

counterfactual carries intervention definition

### INV-572-180 — Prediction, action and active perception

forecast uncertainty grows with horizon where justified

### INV-572-181 — Prediction, action and active perception

predicted event is not asserted as occurred

### INV-572-182 — Prediction, action and active perception

active sensing has stated objective

### INV-572-183 — Prediction, action and active perception

information gain estimate has basis

### INV-572-184 — Prediction, action and active perception

sensing cost is recorded

### INV-572-185 — Prediction, action and active perception

sensing risk is assessed

### INV-572-186 — Prediction, action and active perception

action permission is separate

### INV-572-187 — Prediction, action and active perception

observation request is authorized

### INV-572-188 — Prediction, action and active perception

sensor actuation is separately authorized

### INV-572-189 — Prediction, action and active perception

failed sensing attempt is retained

### INV-572-190 — Prediction, action and active perception

re-observation targets named uncertainty

### INV-572-191 — Prediction, action and active perception

sampling policy is versioned

### INV-572-192 — Prediction, action and active perception

adaptive resolution has budget

### INV-572-193 — Prediction, action and active perception

safety reserve is maintained

### INV-572-194 — Prediction, action and active perception

prediction error is measured

### INV-572-195 — Prediction, action and active perception

model update is not self-authorized

### INV-572-196 — Prediction, action and active perception

policy update is reviewed

### INV-572-197 — Prediction, action and active perception

sensing feedback preserves actual observation

### INV-572-198 — Prediction, action and active perception

action outcome is observed separately

### INV-572-199 — Prediction, action and active perception

active perception is auditable

### INV-572-200 — Prediction, action and active perception

cancelled sensing does not imply no event

### INV-572-201 — Causality, anomaly and novelty

correlation is not causation

### INV-572-202 — Causality, anomaly and novelty

co-occurrence is not mechanism

### INV-572-203 — Causality, anomaly and novelty

temporal order alone is insufficient causal proof

### INV-572-204 — Causality, anomaly and novelty

intervention evidence is distinguished

### INV-572-205 — Causality, anomaly and novelty

mechanism hypothesis is labeled

### INV-572-206 — Causality, anomaly and novelty

anomaly is not auto-corrected

### INV-572-207 — Causality, anomaly and novelty

sensor fault is distinguished from world anomaly

### INV-572-208 — Causality, anomaly and novelty

novelty is not error by default

### INV-572-209 — Causality, anomaly and novelty

domain shift is explicit

### INV-572-210 — Causality, anomaly and novelty

out-of-distribution state is flagged

### INV-572-211 — Causality, anomaly and novelty

causal graph edge has evidence

### INV-572-212 — Causality, anomaly and novelty

causal confidence is calibrated

### INV-572-213 — Causality, anomaly and novelty

alternative causes are retained

### INV-572-214 — Causality, anomaly and novelty

contradiction is preserved

### INV-572-215 — Causality, anomaly and novelty

impossible transition is flagged not silently fixed

### INV-572-216 — Causality, anomaly and novelty

residual definition is versioned

### INV-572-217 — Causality, anomaly and novelty

threshold is calibrated

### INV-572-218 — Causality, anomaly and novelty

environment change is considered

### INV-572-219 — Causality, anomaly and novelty

material change is considered

### INV-572-220 — Causality, anomaly and novelty

viewpoint change is considered

### INV-572-221 — Causality, anomaly and novelty

lighting change is considered

### INV-572-222 — Causality, anomaly and novelty

language/domain shift is considered

### INV-572-223 — Causality, anomaly and novelty

novelty review is traceable

### INV-572-224 — Causality, anomaly and novelty

causal hypothesis enters AL-564 governance

### INV-572-225 — Causality, anomaly and novelty

unresolved anomaly has owner

### INV-572-226 — Memory, privacy and governance

perceptual episode is a candidate

### INV-572-227 — Memory, privacy and governance

canonical memory update is owner-gated

### INV-572-228 — Memory, privacy and governance

source links survive consolidation

### INV-572-229 — Memory, privacy and governance

memory abstraction retains evidence pointers

### INV-572-230 — Memory, privacy and governance

sensitive data is minimized

### INV-572-231 — Memory, privacy and governance

purpose limitation is checked

### INV-572-232 — Memory, privacy and governance

biometric inference restrictions are enforced

### INV-572-233 — Memory, privacy and governance

access labels propagate to features

### INV-572-234 — Memory, privacy and governance

retention policy is explicit

### INV-572-235 — Memory, privacy and governance

expiry does not erase audit obligations

### INV-572-236 — Memory, privacy and governance

human correction is attributed

### INV-572-237 — Memory, privacy and governance

correction does not overwrite original output

### INV-572-238 — Memory, privacy and governance

review disagreement is preserved

### INV-572-239 — Memory, privacy and governance

license restrictions propagate

### INV-572-240 — Memory, privacy and governance

data export is access-controlled

### INV-572-241 — Memory, privacy and governance

restricted image/audio is not broadly broadcast

### INV-572-242 — Memory, privacy and governance

declassification requires approval

### INV-572-243 — Memory, privacy and governance

memory candidate has scope

### INV-572-244 — Memory, privacy and governance

memory candidate has uncertainty

### INV-572-245 — Memory, privacy and governance

memory candidate has temporal validity

### INV-572-246 — Memory, privacy and governance

learning proposal is separate from policy activation

### INV-572-247 — Memory, privacy and governance

regression evidence is required

### INV-572-248 — Memory, privacy and governance

rollback preserves history

### INV-572-249 — Memory, privacy and governance

audit views are read-only

### INV-572-250 — Memory, privacy and governance

governance owner is resolvable

### INV-572-251 — Memory, privacy and governance

privacy incident is traceable

### INV-572-251 — Evaluation, robustness and resource

evaluation conditions are recorded

### INV-572-252 — Evaluation, robustness and resource

train/evaluation separation is maintained

### INV-572-253 — Evaluation, robustness and resource

benchmark dataset version is recorded

### INV-572-254 — Evaluation, robustness and resource

metric definition is explicit

### INV-572-255 — Evaluation, robustness and resource

detection and localization are separate

### INV-572-256 — Evaluation, robustness and resource

association and classification are separate

### INV-572-257 — Evaluation, robustness and resource

calibration is evaluated

### INV-572-258 — Evaluation, robustness and resource

coverage is evaluated

### INV-572-259 — Evaluation, robustness and resource

false alarms are evaluated

### INV-572-260 — Evaluation, robustness and resource

misses are evaluated

### INV-572-261 — Evaluation, robustness and resource

robustness strata are reported

### INV-572-262 — Evaluation, robustness and resource

domain shift is tested

### INV-572-263 — Evaluation, robustness and resource

resource budget is explicit

### INV-572-264 — Evaluation, robustness and resource

latency is measured

### INV-572-265 — Evaluation, robustness and resource

memory use is measured

### INV-572-266 — Evaluation, robustness and resource

energy use is measured where available

### INV-572-267 — Evaluation, robustness and resource

sampling loss is recorded

### INV-572-268 — Evaluation, robustness and resource

queue overload is explicit

### INV-572-269 — Evaluation, robustness and resource

partial result is labeled

### INV-572-270 — Evaluation, robustness and resource

resource exhaustion is not success

### INV-572-271 — Evaluation, robustness and resource

safety reserve is protected

### INV-572-272 — Evaluation, robustness and resource

quality dimensions are not collapsed

### INV-572-273 — Evaluation, robustness and resource

benchmark limitations are stated

### INV-572-274 — Evaluation, robustness and resource

test fixture is reproducible

### INV-572-275 — Evaluation, robustness and resource

runtime claims require executed tests

### INV-572-276 — Integration, explanation and lifecycle

handoff artifact is typed

### INV-572-277 — Integration, explanation and lifecycle

handoff links AL-571 workspace item

### INV-572-278 — Integration, explanation and lifecycle

handoff scope is explicit

### INV-572-279 — Integration, explanation and lifecycle

handoff freshness is explicit

### INV-572-280 — Integration, explanation and lifecycle

handoff uncertainty is preserved

### INV-572-281 — Integration, explanation and lifecycle

handoff access is checked

### INV-572-282 — Integration, explanation and lifecycle

global synthesis preserves component evidence

### INV-572-283 — Integration, explanation and lifecycle

explanation claim links source regions

### INV-572-284 — Integration, explanation and lifecycle

explanation distinguishes observed and inferred

### INV-572-285 — Integration, explanation and lifecycle

alternative interpretation is disclosed

### INV-572-286 — Integration, explanation and lifecycle

coverage gap is visible

### INV-572-287 — Integration, explanation and lifecycle

cycle closure checks failures

### INV-572-288 — Integration, explanation and lifecycle

pending observation has owner

### INV-572-289 — Integration, explanation and lifecycle

world revision is monotonic or branched

### INV-572-290 — Integration, explanation and lifecycle

lifecycle event is append-only

### INV-572-291 — Integration, explanation and lifecycle

replay records model versions

### INV-572-292 — Integration, explanation and lifecycle

recovery records unavailable inputs

### INV-572-293 — Integration, explanation and lifecycle

archival preserves provenance

### INV-572-294 — Integration, explanation and lifecycle

expiry policy is versioned

### INV-572-295 — Integration, explanation and lifecycle

stale entity identity is revalidated

### INV-572-296 — Integration, explanation and lifecycle

world model is not a complete reality claim

### INV-572-297 — Integration, explanation and lifecycle

situated interpretation is task-scoped

### INV-572-298 — Integration, explanation and lifecycle

human escalation is supported

### INV-572-299 — Integration, explanation and lifecycle

all state transitions are auditable

### INV-572-300 — Integration, explanation and lifecycle

cycle closure is not action authorization

## 2. Read-only views

### V572-01 — OBSERVATION_SOURCE_LEDGER

Immutable observations, source identity, native payload references, acquisition metadata, timestamps, rights and integrity. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-02 — MODALITY_QUALITY_AND_DECODER_STATE

Modality adapters, decoder versions, sensor health, quality dimensions, missing segments and preprocessing lineage. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-03 — TIME_SYNCHRONIZATION_AND_CLOCK_UNCERTAINTY

Capture/arrival/processing times, clock offsets, drift, sequence order, synchronization bounds and unresolved timing. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-04 — SPATIAL_FRAMES_AND_CALIBRATION

Coordinate frames, units, intrinsic/extrinsic calibration, transform versions, uncertainty and calibration drift. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-05 — FEATURE_AND_SEGMENT_PROVENANCE

Features, image regions, audio segments, text spans, point-cloud subsets and extraction methods linked to native sources. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-06 — CANDIDATE_OBJECT_EVENT_AND_IDENTITY

Object/event proposals, identity tracks, alternatives, association hypotheses, confidence components and split/merge history. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-07 — CROSS_MODAL_BINDING_AND_FUSION

Common-cause hypotheses, modality reliability, fusion/segregation decisions, source dependencies and residual conflicts. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-08 — SCENE_GRAPH_AND_GEOMETRIC_MODEL

Entities, attributes, events, relations, metric geometry, topology, coordinate references and graph provenance. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-09 — LANGUAGE_SYMBOL_AND_CONTEXT_GROUNDING

Text spans, symbols, measurements, candidate referents, ambiguity, negation, quantifier scope and contextual priors. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-10 — WORLD_STATE_ESTIMATE_AND_HISTORY

Versioned state estimates, poses, velocities, configurations, valid times, transitions, decay and historical revisions. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-11 — UNCERTAINTY_ANOMALY_AND_NOVELTY

Uncertainty decomposition, calibration, anomalies, sensor faults, domain shifts, unknown regions and escalation owners. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-12 — ACTIVE_PERCEPTION_AND_PREDICTION

Information-seeking objectives, sensing plans, authorizations, predictions, counterfactuals, horizons and outcomes. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-13 — MEMORY_CANDIDATES_AND_GOVERNANCE

Candidate episodes/facts, evidence pointers, privacy labels, human corrections, retention and owner approvals. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-14 — PERCEPTUAL_EVALUATION_AND_RESOURCES

Evaluation protocols, benchmark versions, quality metrics, robustness strata, latency, memory, energy and budget state. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

### V572-15 — SITUATED_SYNTHESIS_AND_AUDIT

Task-conditioned observed/inferred/predicted/unknown account, evidence trace, handoff, cycle closure and unresolved obligations. The view exposes source lineage, model and calibration versions, timestamps, uncertainty semantics, access labels, state revision and decision rationale. It is read-only.

## 3. Cross-view integrity

- Every derived feature resolves to immutable source payload and exact source span.
- Every cross-modal association resolves to its competing source-binding hypotheses and evidence.
- Every world-state estimate resolves to observations, estimator version, calibration and uncertainty components.
- Every prediction is distinguishable from observation and retains its horizon and assumptions.
- Every human correction preserves the original output and attribution.
- Every memory candidate resolves to source evidence and owner-governance status.
- Every situated synthesis exposes unknowns, disputed claims and missing coverage.
