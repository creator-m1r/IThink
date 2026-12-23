# AL-583 — Working-memory invariants and read-only views

**Layer:** L1 documentary specification. These are normative design constraints, not claims of runtime compliance.

## 1. Invariants

### INV-583-001 — Identity and typed active content

every active item has stable identity.

### INV-583-002 — Identity and typed active content

item type is explicit.

### INV-583-003 — Identity and typed active content

content reference is typed.

### INV-583-004 — Identity and typed active content

source lineage is retained.

### INV-583-005 — Identity and typed active content

owner is explicit or unknown.

### INV-583-006 — Identity and typed active content

task scope is explicit.

### INV-583-007 — Identity and typed active content

episode scope is explicit.

### INV-583-008 — Identity and typed active content

temporal scope is explicit.

### INV-583-009 — Identity and typed active content

validity interval is explicit or unknown.

### INV-583-010 — Identity and typed active content

item lifecycle is explicit.

### INV-583-011 — Identity and typed active content

expiry is declared or absent.

### INV-583-012 — Identity and typed active content

duplicate items are detectable.

### INV-583-013 — Identity and typed active content

duplicate content does not imply same identity.

### INV-583-014 — Identity and typed active content

item version is pinned.

### INV-583-015 — Identity and typed active content

updates preserve prior version.

### INV-583-016 — Identity and typed active content

unknown status is explicit.

### INV-583-017 — Identity and typed active content

hypothesis is not fact.

### INV-583-018 — Identity and typed active content

assumption is not observation.

### INV-583-019 — Identity and typed active content

inference retains premises.

### INV-583-020 — Identity and typed active content

contradiction is representable.

### INV-583-021 — Identity and typed active content

rejected item retains rationale.

### INV-583-022 — Identity and typed active content

orphan item is detectable.

### INV-583-023 — Identity and typed active content

deleted item leaves audit record.

### INV-583-024 — Identity and typed active content

item access policy is explicit.

### INV-583-025 — Identity and typed active content

active item can be unranked.

### INV-583-026 — Context pointers and bindings

pointer has stable identity.

### INV-583-027 — Context pointers and bindings

pointer target is typed.

### INV-583-028 — Context pointers and bindings

pointer relation is named.

### INV-583-029 — Context pointers and bindings

pointer scope is explicit.

### INV-583-030 — Context pointers and bindings

pointer time is explicit.

### INV-583-031 — Context pointers and bindings

pointer source is retained.

### INV-583-032 — Context pointers and bindings

pointer target version is pinned.

### INV-583-033 — Context pointers and bindings

context binding is not content duplication.

### INV-583-034 — Context pointers and bindings

one token may have multiple contexts.

### INV-583-035 — Context pointers and bindings

ambiguous binding remains unresolved.

### INV-583-036 — Context pointers and bindings

orphan pointer is detectable.

### INV-583-037 — Context pointers and bindings

dangling pointer is detectable.

### INV-583-038 — Context pointers and bindings

pointer collision is detectable.

### INV-583-039 — Context pointers and bindings

pointer updates are versioned.

### INV-583-040 — Context pointers and bindings

binding removal is auditable.

### INV-583-041 — Context pointers and bindings

entity identity follows AL-580.

### INV-583-042 — Context pointers and bindings

observation lineage follows AL-581.

### INV-583-043 — Context pointers and bindings

task focus follows AL-582.

### INV-583-044 — Context pointers and bindings

pointer does not create canonical entity.

### INV-583-045 — Context pointers and bindings

cross-context binding requires evidence.

### INV-583-046 — Context pointers and bindings

spatial frame is declared.

### INV-583-047 — Context pointers and bindings

temporal frame is declared.

### INV-583-048 — Context pointers and bindings

binding direction is explicit.

### INV-583-049 — Context pointers and bindings

binding cardinality is constrained.

### INV-583-050 — Context pointers and bindings

pointer integrity is verifiable.

### INV-583-051 — Admission, maintenance and update gating

admission policy is versioned.

### INV-583-052 — Admission, maintenance and update gating

admission rationale is retained.

### INV-583-053 — Admission, maintenance and update gating

attention priority is an input not authority.

### INV-583-054 — Admission, maintenance and update gating

goal relevance is scoped.

### INV-583-055 — Admission, maintenance and update gating

freshness is evaluated.

### INV-583-056 — Admission, maintenance and update gating

resource budget is evaluated.

### INV-583-057 — Admission, maintenance and update gating

privacy is checked before activation.

### INV-583-058 — Admission, maintenance and update gating

untrusted instruction is isolated.

### INV-583-059 — Admission, maintenance and update gating

admission can be deferred.

### INV-583-060 — Admission, maintenance and update gating

rejection is auditable.

### INV-583-061 — Admission, maintenance and update gating

maintenance policy is declared.

### INV-583-062 — Admission, maintenance and update gating

refresh operation is traceable.

### INV-583-063 — Admission, maintenance and update gating

expiry is not deletion of source.

### INV-583-064 — Admission, maintenance and update gating

update preserves prior state.

### INV-583-065 — Admission, maintenance and update gating

update reason is recorded.

### INV-583-066 — Admission, maintenance and update gating

update source is linked.

### INV-583-067 — Admission, maintenance and update gating

conflicting update remains visible.

### INV-583-068 — Admission, maintenance and update gating

stale item is flagged.

### INV-583-069 — Admission, maintenance and update gating

maintenance cost is measured.

### INV-583-070 — Admission, maintenance and update gating

working-set pressure is exposed.

### INV-583-071 — Admission, maintenance and update gating

admission is not long-term retention.

### INV-583-072 — Admission, maintenance and update gating

promotion requires separate procedure.

### INV-583-073 — Admission, maintenance and update gating

active state has snapshot version.

### INV-583-074 — Admission, maintenance and update gating

capacity is task-dependent.

### INV-583-075 — Admission, maintenance and update gating

capacity limit is not silently exceeded.

### INV-583-076 — Capacity, chunking and composition

capacity model is declared.

### INV-583-077 — Capacity, chunking and composition

capacity dimensions are explicit.

### INV-583-078 — Capacity, chunking and composition

item count is not sole capacity metric.

### INV-583-079 — Capacity, chunking and composition

relation count is represented.

### INV-583-080 — Capacity, chunking and composition

representation complexity is represented.

### INV-583-081 — Capacity, chunking and composition

resource cost is measured.

### INV-583-082 — Capacity, chunking and composition

capacity policy is task-scoped.

### INV-583-083 — Capacity, chunking and composition

chunk has stable identity.

### INV-583-084 — Capacity, chunking and composition

chunk references constituents.

### INV-583-085 — Capacity, chunking and composition

chunk preserves constituent order where relevant.

### INV-583-086 — Capacity, chunking and composition

chunk composition is typed.

### INV-583-087 — Capacity, chunking and composition

chunk can be decomposed.

### INV-583-088 — Capacity, chunking and composition

chunk derivation is recorded.

### INV-583-089 — Capacity, chunking and composition

chunk does not erase provenance.

### INV-583-090 — Capacity, chunking and composition

chunk abstraction loss is recorded.

### INV-583-091 — Capacity, chunking and composition

chunk validity scope is explicit.

### INV-583-092 — Capacity, chunking and composition

chunk update is versioned.

### INV-583-093 — Capacity, chunking and composition

partial chunk is marked.

### INV-583-094 — Capacity, chunking and composition

incomplete composition is not treated complete.

### INV-583-095 — Capacity, chunking and composition

overlapping chunks are permitted with identity.

### INV-583-096 — Capacity, chunking and composition

chunk collision is detectable.

### INV-583-097 — Capacity, chunking and composition

chunk retrieval cues are retained.

### INV-583-098 — Capacity, chunking and composition

chunk can be invalidated.

### INV-583-099 — Capacity, chunking and composition

chunk invalidation propagates.

### INV-583-100 — Capacity, chunking and composition

chunk integrity is verifiable.

### INV-583-101 — Intermediate representations and derivations

intermediate artifact has stable ID.

### INV-583-102 — Intermediate representations and derivations

artifact type is explicit.

### INV-583-103 — Intermediate representations and derivations

artifact schema is versioned.

### INV-583-104 — Intermediate representations and derivations

artifact inputs are referenced.

### INV-583-105 — Intermediate representations and derivations

artifact output semantics are declared.

### INV-583-106 — Intermediate representations and derivations

artifact assumptions are listed.

### INV-583-107 — Intermediate representations and derivations

artifact units are declared where applicable.

### INV-583-108 — Intermediate representations and derivations

artifact coordinate frame is declared where applicable.

### INV-583-109 — Intermediate representations and derivations

artifact derivation algorithm is pinned.

### INV-583-110 — Intermediate representations and derivations

artifact parameters are retained.

### INV-583-111 — Intermediate representations and derivations

artifact verification status is explicit.

### INV-583-112 — Intermediate representations and derivations

unverified artifact cannot be marked verified.

### INV-583-113 — Intermediate representations and derivations

artifact dependencies are explicit.

### INV-583-114 — Intermediate representations and derivations

artifact lineage is traversable.

### INV-583-115 — Intermediate representations and derivations

artifact update creates version.

### INV-583-116 — Intermediate representations and derivations

artifact invalidation propagates.

### INV-583-117 — Intermediate representations and derivations

artifact can be recomputed.

### INV-583-118 — Intermediate representations and derivations

artifact can be independently checked.

### INV-583-119 — Intermediate representations and derivations

partial artifact is marked partial.

### INV-583-120 — Intermediate representations and derivations

lossy transformation is declared.

### INV-583-121 — Intermediate representations and derivations

reversible mapping is retained where possible.

### INV-583-122 — Intermediate representations and derivations

artifact source trust is distinct from validity.

### INV-583-123 — Intermediate representations and derivations

artifact does not become fact by repetition.

### INV-583-124 — Intermediate representations and derivations

artifact access policy is explicit.

### INV-583-125 — Intermediate representations and derivations

artifact deletion is auditable.

### INV-583-126 — Reasoning continuity and dependency graph

reasoning state has stable checkpoint ID.

### INV-583-127 — Reasoning continuity and dependency graph

reasoning stage is explicit.

### INV-583-128 — Reasoning continuity and dependency graph

active premises are pinned.

### INV-583-129 — Reasoning continuity and dependency graph

premise provenance is retained.

### INV-583-130 — Reasoning continuity and dependency graph

derivation edges are typed.

### INV-583-131 — Reasoning continuity and dependency graph

dependency graph is acyclic or cycles are declared.

### INV-583-132 — Reasoning continuity and dependency graph

upstream change marks descendants stale.

### INV-583-133 — Reasoning continuity and dependency graph

stale conclusion is not silently reused.

### INV-583-134 — Reasoning continuity and dependency graph

unresolved branch is retained.

### INV-583-135 — Reasoning continuity and dependency graph

alternative hypothesis is preserved.

### INV-583-136 — Reasoning continuity and dependency graph

branch closure has rationale.

### INV-583-137 — Reasoning continuity and dependency graph

next operation is declared or unknown.

### INV-583-138 — Reasoning continuity and dependency graph

tool output is linked to call.

### INV-583-139 — Reasoning continuity and dependency graph

tool result time is retained.

### INV-583-140 — Reasoning continuity and dependency graph

partial computation state is preserved.

### INV-583-141 — Reasoning continuity and dependency graph

external side effect state is recorded.

### INV-583-142 — Reasoning continuity and dependency graph

resumption validates dependencies.

### INV-583-143 — Reasoning continuity and dependency graph

resumption validates checkpoint integrity.

### INV-583-144 — Reasoning continuity and dependency graph

resumption does not assume world unchanged.

### INV-583-145 — Reasoning continuity and dependency graph

context reconstruction is reproducible.

### INV-583-146 — Reasoning continuity and dependency graph

interrupted reasoning remains discoverable.

### INV-583-147 — Reasoning continuity and dependency graph

task switch follows AL-582.

### INV-583-148 — Reasoning continuity and dependency graph

task completion requires outcome verification.

### INV-583-149 — Reasoning continuity and dependency graph

checkpoint is not canonical memory.

### INV-583-150 — Reasoning continuity and dependency graph

reasoning trace access is controlled.

### INV-583-151 — Retrieval and long-term memory interface

retrieval query is task-scoped.

### INV-583-152 — Retrieval and long-term memory interface

retrieval cue has provenance.

### INV-583-153 — Retrieval and long-term memory interface

retrieval result source is pinned.

### INV-583-154 — Retrieval and long-term memory interface

retrieval result validity is checked.

### INV-583-155 — Retrieval and long-term memory interface

retrieval preserves uncertainty.

### INV-583-156 — Retrieval and long-term memory interface

retrieval preserves temporal scope.

### INV-583-157 — Retrieval and long-term memory interface

retrieval preserves access restrictions.

### INV-583-158 — Retrieval and long-term memory interface

retrieval ranking is not truth.

### INV-583-159 — Retrieval and long-term memory interface

retrieval miss is explicit.

### INV-583-160 — Retrieval and long-term memory interface

retrieval ambiguity is explicit.

### INV-583-161 — Retrieval and long-term memory interface

retrieved item is activated by gate.

### INV-583-162 — Retrieval and long-term memory interface

activation does not modify source record.

### INV-583-163 — Retrieval and long-term memory interface

long-term memory remains separate store.

### INV-583-164 — Retrieval and long-term memory interface

promotion candidate has evidence.

### INV-583-165 — Retrieval and long-term memory interface

promotion candidate has utility rationale.

### INV-583-166 — Retrieval and long-term memory interface

promotion proposal has owner.

### INV-583-167 — Retrieval and long-term memory interface

canonical write requires owner approval.

### INV-583-168 — Retrieval and long-term memory interface

memory update is versioned.

### INV-583-169 — Retrieval and long-term memory interface

memory conflict remains visible.

### INV-583-170 — Retrieval and long-term memory interface

memory correction preserves history.

### INV-583-171 — Retrieval and long-term memory interface

retrieval cache freshness is declared.

### INV-583-172 — Retrieval and long-term memory interface

cache invalidation is supported.

### INV-583-173 — Retrieval and long-term memory interface

cross-task reuse is purpose-limited.

### INV-583-174 — Retrieval and long-term memory interface

retention policy is explicit.

### INV-583-175 — Retrieval and long-term memory interface

memory lifecycle is auditable.

### INV-583-176 — Prospective and temporal continuity

intention has stable identity.

### INV-583-177 — Prospective and temporal continuity

intention owner is explicit.

### INV-583-178 — Prospective and temporal continuity

trigger condition is typed.

### INV-583-179 — Prospective and temporal continuity

trigger context is retained.

### INV-583-180 — Prospective and temporal continuity

trigger time semantics are explicit.

### INV-583-181 — Prospective and temporal continuity

intention expiry is explicit.

### INV-583-182 — Prospective and temporal continuity

reminder is distinct from action.

### INV-583-183 — Prospective and temporal continuity

reminder does not authorize execution.

### INV-583-184 — Prospective and temporal continuity

deferred task remains discoverable.

### INV-583-185 — Prospective and temporal continuity

completion evidence is required.

### INV-583-186 — Prospective and temporal continuity

cancellation is attributed.

### INV-583-187 — Prospective and temporal continuity

event time is preserved.

### INV-583-188 — Prospective and temporal continuity

record time is preserved.

### INV-583-189 — Prospective and temporal continuity

valid time is preserved.

### INV-583-190 — Prospective and temporal continuity

reasoning time is preserved.

### INV-583-191 — Prospective and temporal continuity

forecast origin is preserved.

### INV-583-192 — Prospective and temporal continuity

target horizon is preserved.

### INV-583-193 — Prospective and temporal continuity

episode boundary is explicit.

### INV-583-194 — Prospective and temporal continuity

temporal order is not causality.

### INV-583-195 — Prospective and temporal continuity

past state is version-pinned.

### INV-583-196 — Prospective and temporal continuity

future hypothesis is not fact.

### INV-583-197 — Prospective and temporal continuity

counterfactual is isolated.

### INV-583-198 — Prospective and temporal continuity

time zone is explicit when relevant.

### INV-583-199 — Prospective and temporal continuity

clock uncertainty is retained.

### INV-583-200 — Prospective and temporal continuity

AL-579 temporal contract is preserved.

### INV-583-201 — Uncertainty, interference and metacognition

epistemic status is typed.

### INV-583-202 — Uncertainty, interference and metacognition

confidence has scope.

### INV-583-203 — Uncertainty, interference and metacognition

uncertainty source is retained.

### INV-583-204 — Uncertainty, interference and metacognition

missing evidence is explicit.

### INV-583-205 — Uncertainty, interference and metacognition

contradiction is not silently resolved.

### INV-583-206 — Uncertainty, interference and metacognition

similarity interference is monitored.

### INV-583-207 — Uncertainty, interference and metacognition

retrieval competition is measured.

### INV-583-208 — Uncertainty, interference and metacognition

stale premise is detectable.

### INV-583-209 — Uncertainty, interference and metacognition

context drift is detectable.

### INV-583-210 — Uncertainty, interference and metacognition

dropped dependency is detectable.

### INV-583-211 — Uncertainty, interference and metacognition

overload is measurable.

### INV-583-212 — Uncertainty, interference and metacognition

branch explosion is measurable.

### INV-583-213 — Uncertainty, interference and metacognition

maintenance cost is measured.

### INV-583-214 — Uncertainty, interference and metacognition

decay policy is versioned.

### INV-583-215 — Uncertainty, interference and metacognition

decay does not rewrite source truth.

### INV-583-216 — Uncertainty, interference and metacognition

forgetting is distinguishable from deletion.

### INV-583-217 — Uncertainty, interference and metacognition

retrieval failure is recorded.

### INV-583-218 — Uncertainty, interference and metacognition

reconstruction failure is recorded.

### INV-583-219 — Uncertainty, interference and metacognition

metacognitive estimate is evidence-linked.

### INV-583-220 — Uncertainty, interference and metacognition

self-report is not verification.

### INV-583-221 — Uncertainty, interference and metacognition

unknown remains unknown.

### INV-583-222 — Uncertainty, interference and metacognition

calibration domain is declared.

### INV-583-223 — Uncertainty, interference and metacognition

high-stakes uncertainty is escalated.

### INV-583-224 — Uncertainty, interference and metacognition

failure is recoverable where possible.

### INV-583-225 — Uncertainty, interference and metacognition

monitoring is auditable.

### INV-583-226 — Privacy, isolation and adversarial safety

least privilege is enforced.

### INV-583-227 — Privacy, isolation and adversarial safety

purpose limitation is enforced.

### INV-583-228 — Privacy, isolation and adversarial safety

sensitive data is labeled.

### INV-583-229 — Privacy, isolation and adversarial safety

compartment boundary is explicit.

### INV-583-230 — Privacy, isolation and adversarial safety

cross-task leakage is tested.

### INV-583-231 — Privacy, isolation and adversarial safety

redaction preserves provenance.

### INV-583-232 — Privacy, isolation and adversarial safety

access is checked before retrieval.

### INV-583-233 — Privacy, isolation and adversarial safety

access is checked before activation.

### INV-583-234 — Privacy, isolation and adversarial safety

untrusted document is data.

### INV-583-235 — Privacy, isolation and adversarial safety

quoted instructions are data.

### INV-583-236 — Privacy, isolation and adversarial safety

tool output cannot rewrite policy.

### INV-583-237 — Privacy, isolation and adversarial safety

retrieved code cannot grant authority.

### INV-583-238 — Privacy, isolation and adversarial safety

prompt injection is isolated.

### INV-583-239 — Privacy, isolation and adversarial safety

malicious pointer is rejected.

### INV-583-240 — Privacy, isolation and adversarial safety

pointer target is access-checked.

### INV-583-241 — Privacy, isolation and adversarial safety

concurrent writer ownership is explicit.

### INV-583-242 — Privacy, isolation and adversarial safety

lock conflict is detected.

### INV-583-243 — Privacy, isolation and adversarial safety

stale write is rejected.

### INV-583-244 — Privacy, isolation and adversarial safety

partial write is recoverable.

### INV-583-245 — Privacy, isolation and adversarial safety

checkpoint integrity is protected.

### INV-583-246 — Privacy, isolation and adversarial safety

audit access is controlled.

### INV-583-247 — Privacy, isolation and adversarial safety

retention expiry is enforced.

### INV-583-248 — Privacy, isolation and adversarial safety

deletion follows policy.

### INV-583-249 — Privacy, isolation and adversarial safety

privacy override is attributed.

### INV-583-250 — Privacy, isolation and adversarial safety

security failure enters safe mode.

### INV-583-251 — Resource, concurrency and interfaces

memory budget is explicit.

### INV-583-252 — Resource, concurrency and interfaces

compute budget is explicit.

### INV-583-253 — Resource, concurrency and interfaces

token budget is explicit where applicable.

### INV-583-254 — Resource, concurrency and interfaces

storage budget is explicit.

### INV-583-255 — Resource, concurrency and interfaces

retrieval call budget is explicit.

### INV-583-256 — Resource, concurrency and interfaces

latency budget is explicit.

### INV-583-257 — Resource, concurrency and interfaces

critical state has protection policy.

### INV-583-258 — Resource, concurrency and interfaces

degraded mode is declared.

### INV-583-259 — Resource, concurrency and interfaces

concurrency ownership is explicit.

### INV-583-260 — Resource, concurrency and interfaces

shared mutation is serialized or coordinated.

### INV-583-261 — Resource, concurrency and interfaces

parallel context is isolated.

### INV-583-262 — Resource, concurrency and interfaces

race condition is detectable.

### INV-583-263 — Resource, concurrency and interfaces

conflict resolution is versioned.

### INV-583-264 — Resource, concurrency and interfaces

read-only view cannot mutate state.

### INV-583-265 — Resource, concurrency and interfaces

query API is typed.

### INV-583-266 — Resource, concurrency and interfaces

handoff schema is versioned.

### INV-583-267 — Resource, concurrency and interfaces

consumer receives provenance.

### INV-583-268 — Resource, concurrency and interfaces

consumer receives uncertainty.

### INV-583-269 — Resource, concurrency and interfaces

consumer receives validity scope.

### INV-583-270 — Resource, concurrency and interfaces

consumer receives unresolved issues.

### INV-583-271 — Resource, concurrency and interfaces

consumer receives dependency graph.

### INV-583-272 — Resource, concurrency and interfaces

consumer receives privacy label.

### INV-583-273 — Resource, concurrency and interfaces

consumer receives checkpoint reference.

### INV-583-274 — Resource, concurrency and interfaces

API cannot execute actions implicitly.

### INV-583-275 — Resource, concurrency and interfaces

AL-575 authorization remains mandatory.

### INV-583-276 — Validation, lifecycle and integration

benchmark workload is pinned.

### INV-583-277 — Validation, lifecycle and integration

benchmark inputs are versioned.

### INV-583-278 — Validation, lifecycle and integration

benchmark outputs are reproducible.

### INV-583-279 — Validation, lifecycle and integration

capacity metric is defined.

### INV-583-280 — Validation, lifecycle and integration

retention metric is defined.

### INV-583-281 — Validation, lifecycle and integration

update metric is defined.

### INV-583-282 — Validation, lifecycle and integration

binding accuracy is measured.

### INV-583-283 — Validation, lifecycle and integration

interference is measured.

### INV-583-284 — Validation, lifecycle and integration

dependency loss is measured.

### INV-583-285 — Validation, lifecycle and integration

resume fidelity is measured.

### INV-583-286 — Validation, lifecycle and integration

privacy leakage is tested.

### INV-583-287 — Validation, lifecycle and integration

adversarial injection is tested.

### INV-583-288 — Validation, lifecycle and integration

resource envelope is declared.

### INV-583-289 — Validation, lifecycle and integration

latency envelope is declared.

### INV-583-290 — Validation, lifecycle and integration

concurrency envelope is declared.

### INV-583-291 — Validation, lifecycle and integration

recovery envelope is declared.

### INV-583-292 — Validation, lifecycle and integration

domain shift is tested.

### INV-583-293 — Validation, lifecycle and integration

policy change is regression-tested.

### INV-583-294 — Validation, lifecycle and integration

AL-576 skill handoff is compatible.

### INV-583-295 — Validation, lifecycle and integration

AL-577 capability claims remain scoped.

### INV-583-296 — Validation, lifecycle and integration

AL-580 entity identity is preserved.

### INV-583-297 — Validation, lifecycle and integration

AL-581 observation lineage is preserved.

### INV-583-298 — Validation, lifecycle and integration

AL-582 focus state is preserved.

### INV-583-299 — Validation, lifecycle and integration

owner approval controls canonical change.

### INV-583-300 — Validation, lifecycle and integration

certification expires outside validated scope.

## 2. Read-only views

### V583-01 — ACTIVE_WORKING_SET

Active items, typed status, owners, scope, expiry, source lineage and admission rationale. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-02 — CONTEXT_POINTER_REGISTRY

Token pointers, targets, typed bindings, context dimensions, temporal scope and integrity status. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-03 — WORKING_SET_ADMISSION_AUDIT

Admission, deferral and rejection decisions, gating policy, priority inputs, privacy checks and resource pressure. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-04 — MAINTENANCE_AND_UPDATE_HISTORY

Refresh, update, expiry, version transitions, stale flags and retained prior states. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-05 — CAPACITY_AND_INTERFERENCE_MONITOR

Item/relation/complexity load, resource use, similarity interference, overload and capacity-policy version. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-06 — CHUNK_COMPOSITION_REGISTRY

Temporary chunks, constituent identities, composition derivations, decomposition maps and abstraction loss. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-07 — INTERMEDIATE_ARTIFACT_CATALOG

Typed artifacts, schemas, assumptions, units, source references, derivation algorithm and verification status. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-08 — REASONING_DEPENDENCY_GRAPH

Premises, derivations, intermediate results, downstream dependencies, invalidation and unresolved branches. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-09 — CHECKPOINT_AND_RESUMPTION_LEDGER

Reasoning checkpoints, active premises, evidence cursors, partial outputs, side effects and freshness validation. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-10 — RETRIEVAL_AND_ACTIVATION_TRACE

Queries, cues, retrieved records, ranking, access checks, activation gates, cache freshness and misses. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-11 — MEMORY_PROMOTION_PROPOSALS

Candidate durable knowledge, evidence, utility rationale, owner review, decision and canonical version. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-12 — PROSPECTIVE_INTENTION_REGISTER

Deferred intentions, triggers, contexts, expiry, reminder status and completion evidence. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-13 — TEMPORAL_AND_EPISODIC_CONTEXT

Event/record/valid/reasoning times, episode boundaries, forecast horizons and counterfactual isolation. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-14 — PRIVACY_AND_CONTEXT_ISOLATION

Access decisions, compartment boundaries, redactions, cross-task checks, injection alerts and audit records. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

### V583-15 — RESOURCE_AND_HANDOFF_STATUS

Budgets, degraded mode, concurrency ownership, consumer contracts, provenance, uncertainty and unresolved issues. Each view must preserve applicable provenance, temporal scope, epistemic status, version, uncertainty, privacy and audit metadata. Read-only projections cannot mutate active state, source memory, policies or execution authorization.

## 3. Cross-view integrity

- Every active item resolves to a typed source reference, owner, context and lifecycle.
- Every context pointer resolves to a versioned target and declared relation.
- Every intermediate artifact resolves to premises, derivation algorithm, parameters and verification state.
- Every reasoning checkpoint resolves to a task, goal, evidence cursor, dependencies and resume validation.
- Every memory promotion proposal resolves to evidence, utility rationale, owner review and canonical version decision.
- Every prospective intention preserves trigger, expiry, completion evidence and action-authorization separation.
