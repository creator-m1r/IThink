# AL-581 — Perception and reality-grounding invariants and views

**Layer:** L1 documentary specification. Invariants define required properties; they do not claim runtime compliance.

## 1. Invariants

### INV-581-001 — Observation integrity and acquisition

every observation has stable identifier.

### INV-581-002 — Observation integrity and acquisition

raw source reference is retained.

### INV-581-003 — Observation integrity and acquisition

source payload integrity is verifiable where possible.

### INV-581-004 — Observation integrity and acquisition

observation modality is explicit.

### INV-581-005 — Observation integrity and acquisition

sensor identity is explicit or unknown.

### INV-581-006 — Observation integrity and acquisition

acquisition time is preserved.

### INV-581-007 — Observation integrity and acquisition

record time is distinct from acquisition time.

### INV-581-008 — Observation integrity and acquisition

timestamp uncertainty is retained.

### INV-581-009 — Observation integrity and acquisition

observation context is explicit.

### INV-581-010 — Observation integrity and acquisition

acquisition parameters are versioned.

### INV-581-011 — Observation integrity and acquisition

missing payload is not fabricated.

### INV-581-012 — Observation integrity and acquisition

partial observation is labeled.

### INV-581-013 — Observation integrity and acquisition

truncated observation is labeled.

### INV-581-014 — Observation integrity and acquisition

sensor dropout is explicit.

### INV-581-015 — Observation integrity and acquisition

observation source is attributed.

### INV-581-016 — Observation integrity and acquisition

derived data links to raw observation.

### INV-581-017 — Observation integrity and acquisition

duplicate observation is detectable.

### INV-581-018 — Observation integrity and acquisition

duplicate does not imply independent evidence.

### INV-581-019 — Observation integrity and acquisition

observation immutability is preserved.

### INV-581-020 — Observation integrity and acquisition

retention policy is explicit.

### INV-581-021 — Observation integrity and acquisition

source deletion is audited.

### INV-581-022 — Observation integrity and acquisition

access is authorized.

### INV-581-023 — Observation integrity and acquisition

purpose limitation is enforced.

### INV-581-024 — Observation integrity and acquisition

replay references exact source version.

### INV-581-025 — Observation integrity and acquisition

observation status is auditable.

### INV-581-026 — Sensor calibration and measurement

sensor has registered identity.

### INV-581-027 — Sensor calibration and measurement

sensor capability is declared.

### INV-581-028 — Sensor calibration and measurement

sensor coordinate frame is declared.

### INV-581-029 — Sensor calibration and measurement

sensor clock model is declared.

### INV-581-030 — Sensor calibration and measurement

calibration version is pinned.

### INV-581-031 — Sensor calibration and measurement

calibration validity interval is explicit.

### INV-581-032 — Sensor calibration and measurement

calibration drift is monitored.

### INV-581-033 — Sensor calibration and measurement

measurement units are explicit.

### INV-581-034 — Sensor calibration and measurement

measurement range is explicit.

### INV-581-035 — Sensor calibration and measurement

saturation is represented.

### INV-581-036 — Sensor calibration and measurement

noise model is declared or unknown.

### INV-581-037 — Sensor calibration and measurement

resolution is declared.

### INV-581-038 — Sensor calibration and measurement

precision is not overstated.

### INV-581-039 — Sensor calibration and measurement

accuracy is distinct from precision.

### INV-581-040 — Sensor calibration and measurement

environmental conditions are recorded.

### INV-581-041 — Sensor calibration and measurement

measurement method is versioned.

### INV-581-042 — Sensor calibration and measurement

transform chain is preserved.

### INV-581-043 — Sensor calibration and measurement

transform uncertainty is propagated.

### INV-581-044 — Sensor calibration and measurement

clock synchronization quality is measured.

### INV-581-045 — Sensor calibration and measurement

sensor fault is distinct from scene change.

### INV-581-046 — Sensor calibration and measurement

invalid calibration blocks canonical grounding.

### INV-581-047 — Sensor calibration and measurement

sensor replacement creates new identity or version.

### INV-581-048 — Sensor calibration and measurement

calibration residuals are retained.

### INV-581-049 — Sensor calibration and measurement

measurement correction is traceable.

### INV-581-050 — Sensor calibration and measurement

uncalibrated status remains visible.

### INV-581-051 — Detection and feature evidence

detection links to source observation.

### INV-581-052 — Detection and feature evidence

detection model version is pinned.

### INV-581-053 — Detection and feature evidence

class label is ontology-linked.

### INV-581-054 — Detection and feature evidence

class uncertainty is retained.

### INV-581-055 — Detection and feature evidence

bounding geometry has coordinate frame.

### INV-581-056 — Detection and feature evidence

segmentation mask links to source.

### INV-581-057 — Detection and feature evidence

feature extraction method is versioned.

### INV-581-058 — Detection and feature evidence

feature vector is not canonical identity.

### INV-581-059 — Detection and feature evidence

confidence semantics are documented.

### INV-581-060 — Detection and feature evidence

predictive uncertainty is distinct from confidence.

### INV-581-061 — Detection and feature evidence

false positive possibility is retained.

### INV-581-062 — Detection and feature evidence

false negative possibility is retained.

### INV-581-063 — Detection and feature evidence

detection threshold is recorded.

### INV-581-064 — Detection and feature evidence

low-quality detection is not silently discarded.

### INV-581-065 — Detection and feature evidence

multiple detections may refer to one object.

### INV-581-066 — Detection and feature evidence

one detection may contain multiple objects.

### INV-581-067 — Detection and feature evidence

occluded extent is marked unknown.

### INV-581-068 — Detection and feature evidence

unobserved attributes remain unknown.

### INV-581-069 — Detection and feature evidence

text extraction retains source span.

### INV-581-070 — Detection and feature evidence

audio event retains time interval.

### INV-581-071 — Detection and feature evidence

sensor anomaly is not a scene entity by default.

### INV-581-072 — Detection and feature evidence

extraction transformation is traceable.

### INV-581-073 — Detection and feature evidence

model applicability is evaluated.

### INV-581-074 — Detection and feature evidence

out-of-distribution status is exposed.

### INV-581-075 — Detection and feature evidence

detection output remains evidence not fact.

### INV-581-076 — Identity grounding and tracking

track identifier is distinct from entity identifier.

### INV-581-077 — Identity grounding and tracking

track starts with candidate status.

### INV-581-078 — Identity grounding and tracking

track-to-entity link has evidence.

### INV-581-079 — Identity grounding and tracking

association score semantics are declared.

### INV-581-080 — Identity grounding and tracking

association uncertainty is retained.

### INV-581-081 — Identity grounding and tracking

competing assignments are retained.

### INV-581-082 — Identity grounding and tracking

canonical entity merge requires AL-580 governance.

### INV-581-083 — Identity grounding and tracking

track continuity does not prove identity.

### INV-581-084 — Identity grounding and tracking

re-identification uses multiple cues where available.

### INV-581-085 — Identity grounding and tracking

appearance change does not force new identity.

### INV-581-086 — Identity grounding and tracking

temporary occlusion does not imply disappearance.

### INV-581-087 — Identity grounding and tracking

field-of-view exit is distinct from destruction.

### INV-581-088 — Identity grounding and tracking

missed detection is distinct from absence.

### INV-581-089 — Identity grounding and tracking

track termination reason is typed.

### INV-581-090 — Identity grounding and tracking

track resurrection is versioned.

### INV-581-091 — Identity grounding and tracking

identity switch is measurable.

### INV-581-092 — Identity grounding and tracking

track fragmentation is measurable.

### INV-581-093 — Identity grounding and tracking

track history is reconstructable.

### INV-581-094 — Identity grounding and tracking

multi-camera association records camera geometry.

### INV-581-095 — Identity grounding and tracking

cross-session association requires context compatibility.

### INV-581-096 — Identity grounding and tracking

identity evidence has time scope.

### INV-581-097 — Identity grounding and tracking

similar appearance is not identity proof.

### INV-581-098 — Identity grounding and tracking

human correction is attributed.

### INV-581-099 — Identity grounding and tracking

ambiguous identity remains unresolved.

### INV-581-100 — Identity grounding and tracking

track-to-entity reconciliation is auditable.

### INV-581-101 — Temporal and spatial alignment

sensor streams preserve original timestamps.

### INV-581-102 — Temporal and spatial alignment

clock offsets are modeled.

### INV-581-103 — Temporal and spatial alignment

clock drift is modeled.

### INV-581-104 — Temporal and spatial alignment

time alignment uncertainty is retained.

### INV-581-105 — Temporal and spatial alignment

event time is distinct from record time.

### INV-581-106 — Temporal and spatial alignment

frame rate is recorded.

### INV-581-107 — Temporal and spatial alignment

asynchronous streams are not falsely synchronized.

### INV-581-108 — Temporal and spatial alignment

spatial frame is explicit.

### INV-581-109 — Temporal and spatial alignment

coordinate transform is versioned.

### INV-581-110 — Temporal and spatial alignment

transform direction is explicit.

### INV-581-111 — Temporal and spatial alignment

units are compatible.

### INV-581-112 — Temporal and spatial alignment

extrinsic calibration is retained.

### INV-581-113 — Temporal and spatial alignment

intrinsic calibration is retained.

### INV-581-114 — Temporal and spatial alignment

registration residual is measured.

### INV-581-115 — Temporal and spatial alignment

spatial uncertainty propagates.

### INV-581-116 — Temporal and spatial alignment

moving sensor pose is time-indexed.

### INV-581-117 — Temporal and spatial alignment

rolling shutter or scan timing is represented where relevant.

### INV-581-118 — Temporal and spatial alignment

interpolation is labeled as derived.

### INV-581-119 — Temporal and spatial alignment

extrapolation is labeled as prediction.

### INV-581-120 — Temporal and spatial alignment

unobserved interval remains a gap.

### INV-581-121 — Temporal and spatial alignment

scene reconstruction pins time basis.

### INV-581-122 — Temporal and spatial alignment

spatial alignment is independently testable.

### INV-581-123 — Temporal and spatial alignment

temporal alignment is independently testable.

### INV-581-124 — Temporal and spatial alignment

time zone or clock basis is explicit.

### INV-581-125 — Temporal and spatial alignment

alignment failure blocks unsupported fusion.

### INV-581-126 — Multimodal fusion and scene grounding

each modality retains source provenance.

### INV-581-127 — Multimodal fusion and scene grounding

fusion method is versioned.

### INV-581-128 — Multimodal fusion and scene grounding

fusion input dependencies are recorded.

### INV-581-129 — Multimodal fusion and scene grounding

correlated evidence is not double-counted as independent.

### INV-581-130 — Multimodal fusion and scene grounding

cross-modal alignment has confidence.

### INV-581-131 — Multimodal fusion and scene grounding

conflicting modalities remain visible.

### INV-581-132 — Multimodal fusion and scene grounding

fusion preserves raw observations.

### INV-581-133 — Multimodal fusion and scene grounding

fusion output is derived not raw.

### INV-581-134 — Multimodal fusion and scene grounding

scene graph nodes map to candidate entities.

### INV-581-135 — Multimodal fusion and scene grounding

scene graph relations map to AL-580 predicates.

### INV-581-136 — Multimodal fusion and scene grounding

spatial relations preserve geometry source.

### INV-581-137 — Multimodal fusion and scene grounding

semantic relations preserve class uncertainty.

### INV-581-138 — Multimodal fusion and scene grounding

audio-visual association has time scope.

### INV-581-139 — Multimodal fusion and scene grounding

text-to-scene grounding retains phrase span.

### INV-581-140 — Multimodal fusion and scene grounding

tactile evidence retains contact context.

### INV-581-141 — Multimodal fusion and scene grounding

sensor modalities have declared coverage.

### INV-581-142 — Multimodal fusion and scene grounding

missing modality is not negative evidence.

### INV-581-143 — Multimodal fusion and scene grounding

fusion assumptions are explicit.

### INV-581-144 — Multimodal fusion and scene grounding

fusion can be decomposed to inputs.

### INV-581-145 — Multimodal fusion and scene grounding

fusion result is reproducible.

### INV-581-146 — Multimodal fusion and scene grounding

contradiction is routed for reconciliation.

### INV-581-147 — Multimodal fusion and scene grounding

fusion does not overwrite source claims.

### INV-581-148 — Multimodal fusion and scene grounding

scene context is versioned.

### INV-581-149 — Multimodal fusion and scene grounding

multi-sensor calibration compatibility is checked.

### INV-581-150 — Multimodal fusion and scene grounding

fusion failure is explicitly represented.

### INV-581-151 — Change, novelty and active observation

change baseline is versioned.

### INV-581-152 — Change, novelty and active observation

change claim has before and after evidence.

### INV-581-153 — Change, novelty and active observation

change time is bounded.

### INV-581-154 — Change, novelty and active observation

change detector version is pinned.

### INV-581-155 — Change, novelty and active observation

novelty is not automatically a new entity.

### INV-581-156 — Change, novelty and active observation

appearance change is distinct from identity change.

### INV-581-157 — Change, novelty and active observation

movement is distinct from creation.

### INV-581-158 — Change, novelty and active observation

disappearance is distinct from destruction.

### INV-581-159 — Change, novelty and active observation

occlusion is modeled as visibility state.

### INV-581-160 — Change, novelty and active observation

sensor dropout is distinct from object absence.

### INV-581-161 — Change, novelty and active observation

negative evidence includes coverage.

### INV-581-162 — Change, novelty and active observation

search region is recorded.

### INV-581-163 — Change, novelty and active observation

detection sensitivity is declared.

### INV-581-164 — Change, novelty and active observation

non-detection has time scope.

### INV-581-165 — Change, novelty and active observation

active observation request has purpose.

### INV-581-166 — Change, novelty and active observation

information gain estimate is labeled estimate.

### INV-581-167 — Change, novelty and active observation

observation cost is recorded.

### INV-581-168 — Change, novelty and active observation

observation risk is assessed.

### INV-581-169 — Change, novelty and active observation

request requires applicable authorization.

### INV-581-170 — Change, novelty and active observation

perception action does not authorize manipulation.

### INV-581-171 — Change, novelty and active observation

re-observation independence is evaluated.

### INV-581-172 — Change, novelty and active observation

repeated evidence dependence is recorded.

### INV-581-173 — Change, novelty and active observation

unresolved uncertainty remains explicit.

### INV-581-174 — Change, novelty and active observation

novelty proposal is reviewable.

### INV-581-175 — Change, novelty and active observation

baseline update is versioned.

### INV-581-176 — Uncertainty, quality and failure handling

uncertainty dimensions remain distinct.

### INV-581-177 — Uncertainty, quality and failure handling

confidence is calibrated by context.

### INV-581-178 — Uncertainty, quality and failure handling

calibration dataset is identified.

### INV-581-179 — Uncertainty, quality and failure handling

calibration time is recorded.

### INV-581-180 — Uncertainty, quality and failure handling

coverage and selective risk are reported.

### INV-581-181 — Uncertainty, quality and failure handling

out-of-distribution detection is exposed.

### INV-581-182 — Uncertainty, quality and failure handling

model domain is declared.

### INV-581-183 — Uncertainty, quality and failure handling

sensor fault has diagnostic evidence.

### INV-581-184 — Uncertainty, quality and failure handling

data corruption is quarantined.

### INV-581-185 — Uncertainty, quality and failure handling

uncertain track is not silently promoted.

### INV-581-186 — Uncertainty, quality and failure handling

uncertainty propagation is traceable.

### INV-581-187 — Uncertainty, quality and failure handling

quality metric has defined denominator.

### INV-581-188 — Uncertainty, quality and failure handling

identity switch rate is measurable.

### INV-581-189 — Uncertainty, quality and failure handling

track fragmentation is measurable.

### INV-581-190 — Uncertainty, quality and failure handling

false positive and false negative are measured.

### INV-581-191 — Uncertainty, quality and failure handling

latency is measured.

### INV-581-192 — Uncertainty, quality and failure handling

resource exhaustion is exposed.

### INV-581-193 — Uncertainty, quality and failure handling

partial degradation is visible.

### INV-581-194 — Uncertainty, quality and failure handling

fallback mode is declared.

### INV-581-195 — Uncertainty, quality and failure handling

fault recovery is auditable.

### INV-581-196 — Uncertainty, quality and failure handling

stale calibration blocks certification.

### INV-581-197 — Uncertainty, quality and failure handling

stale model is flagged.

### INV-581-198 — Uncertainty, quality and failure handling

human escalation threshold is explicit.

### INV-581-199 — Uncertainty, quality and failure handling

validation failure cannot be hidden.

### INV-581-200 — Uncertainty, quality and failure handling

readiness certification has scope.

### INV-581-201 — World-model reconciliation and governance

grounded claim references AL-580 entity.

### INV-581-202 — World-model reconciliation and governance

grounded relation uses AL-580 predicate.

### INV-581-203 — World-model reconciliation and governance

assertion retains epistemic status.

### INV-581-204 — World-model reconciliation and governance

observation is distinct from inference.

### INV-581-205 — World-model reconciliation and governance

hypothesis is distinct from canonical fact.

### INV-581-206 — World-model reconciliation and governance

negative evidence follows coverage contract.

### INV-581-207 — World-model reconciliation and governance

world update is a proposal.

### INV-581-208 — World-model reconciliation and governance

canonical update requires owner approval.

### INV-581-209 — World-model reconciliation and governance

contradiction is preserved.

### INV-581-210 — World-model reconciliation and governance

historical assertion is not overwritten.

### INV-581-211 — World-model reconciliation and governance

temporal semantics follow AL-579.

### INV-581-212 — World-model reconciliation and governance

causal claim follows AL-564.

### INV-581-213 — World-model reconciliation and governance

simulation is isolated from observation.

### INV-581-214 — World-model reconciliation and governance

prediction is isolated from observation.

### INV-581-215 — World-model reconciliation and governance

perception cannot grant capability.

### INV-581-216 — World-model reconciliation and governance

perception cannot grant permission.

### INV-581-217 — World-model reconciliation and governance

AL-575 authorization remains mandatory.

### INV-581-218 — World-model reconciliation and governance

privacy labels propagate to derived data.

### INV-581-219 — World-model reconciliation and governance

provenance includes model and calibration versions.

### INV-581-220 — World-model reconciliation and governance

human correction is attributed.

### INV-581-221 — World-model reconciliation and governance

source lineage survives export.

### INV-581-222 — World-model reconciliation and governance

replay is version-pinned.

### INV-581-223 — World-model reconciliation and governance

cross-session transfer is validated.

### INV-581-224 — World-model reconciliation and governance

read-only projection cannot mutate graph.

### INV-581-225 — World-model reconciliation and governance

quarantine and rollback are supported.

### INV-581-226 — Human review, provenance and reproducibility

reviewer identity is recorded.

### INV-581-227 — Human review, provenance and reproducibility

review decision is timestamped.

### INV-581-228 — Human review, provenance and reproducibility

correction links to prior assertion.

### INV-581-229 — Human review, provenance and reproducibility

rejected hypothesis remains auditable.

### INV-581-230 — Human review, provenance and reproducibility

review rationale is retained.

### INV-581-231 — Human review, provenance and reproducibility

review confidence is scoped.

### INV-581-232 — Human review, provenance and reproducibility

reviewer disagreement is preserved.

### INV-581-233 — Human review, provenance and reproducibility

annotation schema is versioned.

### INV-581-234 — Human review, provenance and reproducibility

label source is attributed.

### INV-581-235 — Human review, provenance and reproducibility

dataset split is documented.

### INV-581-236 — Human review, provenance and reproducibility

test leakage is prevented.

### INV-581-237 — Human review, provenance and reproducibility

benchmark version is pinned.

### INV-581-238 — Human review, provenance and reproducibility

model weights or artifact hash is recorded.

### INV-581-239 — Human review, provenance and reproducibility

software build is identified.

### INV-581-240 — Human review, provenance and reproducibility

processing parameters are recorded.

### INV-581-241 — Human review, provenance and reproducibility

random seed is recorded where applicable.

### INV-581-242 — Human review, provenance and reproducibility

deterministic replay limits are declared.

### INV-581-243 — Human review, provenance and reproducibility

non-determinism is documented.

### INV-581-244 — Human review, provenance and reproducibility

evaluation script is versioned.

### INV-581-245 — Human review, provenance and reproducibility

metric implementation is pinned.

### INV-581-246 — Human review, provenance and reproducibility

source license is recorded.

### INV-581-247 — Human review, provenance and reproducibility

sensitive data is minimized.

### INV-581-248 — Human review, provenance and reproducibility

retention and deletion are auditable.

### INV-581-249 — Human review, provenance and reproducibility

independent audit is possible.

### INV-581-250 — Human review, provenance and reproducibility

certification decision is owner-attributed.

### INV-581-251 — Integration, security and lifecycle

perception module exposes typed contract.

### INV-581-252 — Integration, security and lifecycle

interface schema is versioned.

### INV-581-253 — Integration, security and lifecycle

consumer declares required evidence.

### INV-581-254 — Integration, security and lifecycle

consumer receives uncertainty fields.

### INV-581-255 — Integration, security and lifecycle

consumer receives provenance fields.

### INV-581-256 — Integration, security and lifecycle

consumer cannot mutate raw observation.

### INV-581-257 — Integration, security and lifecycle

consumer cannot bypass privacy policy.

### INV-581-258 — Integration, security and lifecycle

module access is scoped.

### INV-581-259 — Integration, security and lifecycle

sensor command is separately authorized.

### INV-581-260 — Integration, security and lifecycle

active sensing is distinct from actuation.

### INV-581-261 — Integration, security and lifecycle

perception state is not executive state.

### INV-581-262 — Integration, security and lifecycle

planning receives observability limits.

### INV-581-263 — Integration, security and lifecycle

world model receives proposals not silent writes.

### INV-581-264 — Integration, security and lifecycle

AL-572 observation contract is preserved.

### INV-581-265 — Integration, security and lifecycle

AL-580 ontology contract is preserved.

### INV-581-266 — Integration, security and lifecycle

AL-579 temporal contract is preserved.

### INV-581-267 — Integration, security and lifecycle

AL-577 capability boundary is preserved.

### INV-581-268 — Integration, security and lifecycle

AL-576 skill governance is preserved.

### INV-581-269 — Integration, security and lifecycle

AL-575 execution authorization is preserved.

### INV-581-270 — Integration, security and lifecycle

failure isolation is explicit.

### INV-581-271 — Integration, security and lifecycle

quarantine does not erase source evidence.

### INV-581-272 — Integration, security and lifecycle

recovery is versioned.

### INV-581-273 — Integration, security and lifecycle

module retirement preserves audit records.

### INV-581-274 — Integration, security and lifecycle

readiness criteria are declared.

### INV-581-275 — Integration, security and lifecycle

lifecycle closure is reproducible.

### INV-581-276 — Cross-environment generalization and validation

training environment is declared.

### INV-581-277 — Cross-environment generalization and validation

evaluation environment is declared.

### INV-581-278 — Cross-environment generalization and validation

domain shift is measured.

### INV-581-279 — Cross-environment generalization and validation

sensor shift is measured.

### INV-581-280 — Cross-environment generalization and validation

viewpoint shift is measured.

### INV-581-281 — Cross-environment generalization and validation

lighting or acoustic shift is recorded where relevant.

### INV-581-282 — Cross-environment generalization and validation

weather or environmental condition is recorded.

### INV-581-283 — Cross-environment generalization and validation

long-tail categories are represented.

### INV-581-284 — Cross-environment generalization and validation

rare event coverage is reported.

### INV-581-285 — Cross-environment generalization and validation

occlusion severity is stratified.

### INV-581-286 — Cross-environment generalization and validation

crowding or clutter is stratified.

### INV-581-287 — Cross-environment generalization and validation

multi-sensor conflict is tested.

### INV-581-288 — Cross-environment generalization and validation

calibration fault is tested.

### INV-581-289 — Cross-environment generalization and validation

time synchronization fault is tested.

### INV-581-290 — Cross-environment generalization and validation

identity ambiguity is tested.

### INV-581-291 — Cross-environment generalization and validation

negative evidence failure is tested.

### INV-581-292 — Cross-environment generalization and validation

re-identification is tested.

### INV-581-293 — Cross-environment generalization and validation

false association is tested.

### INV-581-294 — Cross-environment generalization and validation

missed detection is tested.

### INV-581-295 — Cross-environment generalization and validation

open-set unknown class is tested.

### INV-581-296 — Cross-environment generalization and validation

privacy boundary is tested.

### INV-581-297 — Cross-environment generalization and validation

resource limit is tested.

### INV-581-298 — Cross-environment generalization and validation

latency limit is tested.

### INV-581-299 — Cross-environment generalization and validation

failure recovery is tested.

### INV-581-300 — Cross-environment generalization and validation

acceptance criteria are predeclared.

## 2. Read-only views

### V581-01 — SENSOR_REGISTRY_AND_CALIBRATION

Sensor identity, modality, capabilities, calibration, clock, coordinate frame, validity and fault status. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-02 — IMMUTABLE_OBSERVATION_CATALOG

Raw observation references, source integrity, acquisition event, timestamps, modality and retention metadata. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-03 — PERCEPTUAL_DETECTION_EVIDENCE

Detections, masks, extracted features, model versions, source alignment and uncertainty. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-04 — CANDIDATE_ENTITY_GROUNDING

Observation-to-entity candidate links, discriminative cues, temporal compatibility and unresolved ambiguity. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-05 — TRACK_AND_REIDENTIFICATION_HISTORY

Tracklets, state estimates, occlusion intervals, re-identification candidates, identity switches and lineage. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-06 — MULTISENSOR_TIME_ALIGNMENT

Clock models, offsets, drift, synchronization uncertainty and alignment diagnostics. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-07 — MULTISENSOR_SPATIAL_REGISTRATION

Coordinate frames, transforms, calibration lineage, residuals and spatial uncertainty. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-08 — MULTIMODAL_EVIDENCE_ALIGNMENT

Cross-modal links, dependencies, conflicts, source spans and fusion method versions. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-09 — SCENE_GRAPH_GROUNDING

Scene objects, spatial and semantic relations, candidate entity mappings and ontology references. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-10 — CHANGE_AND_NOVELTY_REGISTER

Versioned baselines, change hypotheses, novelty candidates, before/after evidence and review status. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-11 — ACTIVE_OBSERVATION_QUEUE

Information requests, purpose, expected uncertainty reduction, cost, risk, authorization and outcomes. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-12 — UNCERTAINTY_AND_CALIBRATION_AUDIT

Confidence calibration, uncertainty components, OOD flags, coverage, selective risk and error rates. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-13 — SENSOR_FAULT_AND_DEGRADATION_REPORT

Fault diagnostics, quarantined sources, degraded modes, recovery history and readiness impact. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-14 — WORLD_MODEL_UPDATE_PROPOSALS

Grounded assertion additions, revisions, contradictions, retractions and owner review decisions. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

### V581-15 — PERCEPTION_PIPELINE_PROVENANCE

Raw-to-derived lineage, model/build/calibration versions, parameters, replay artifacts and certification. Each projection must expose applicable source references, calibration and model versions, time and coordinate frames, uncertainty, privacy labels, epistemic status and audit lineage. It is read-only and cannot mutate raw evidence or canonical world-model assertions.

## 3. Cross-view integrity

- Every detection resolves to immutable source observations.
- Every track resolves to its detections, association decisions and uncertainty.
- Every grounding candidate resolves to AL-580 entity candidates and evidence.
- Every fused result resolves to its complete input dependency set.
- Every world-model proposal resolves to model, calibration, transformation and source lineage.
- Every active observation request has a purpose, cost, risk and authorization boundary.
- Every view is read-only and applies privacy and access policy.
