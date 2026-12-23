# AL-571 — Distributed workspace invariants and read-only audit views

**Layer:** L1. All views are read-only. Invariants apply to local domains, exchange envelopes, global workspace and governance.

## 1. Invariants

### INV-571-001 — Domain autonomy and contracts

domain purpose and scope are explicit

### INV-571-002 — Domain autonomy and contracts

domain identity is stable and versioned

### INV-571-003 — Domain autonomy and contracts

local capability list is declared

### INV-571-004 — Domain autonomy and contracts

local input schema is versioned

### INV-571-005 — Domain autonomy and contracts

local output schema is versioned

### INV-571-006 — Domain autonomy and contracts

domain authority is explicit

### INV-571-007 — Domain autonomy and contracts

domain cannot expand own permissions

### INV-571-008 — Domain autonomy and contracts

domain resource limits are enforced

### INV-571-009 — Domain autonomy and contracts

local workspace is task-scoped

### INV-571-010 — Domain autonomy and contracts

local state version is monotonic

### INV-571-011 — Domain autonomy and contracts

local context is bounded

### INV-571-012 — Domain autonomy and contracts

local failures are explicit

### INV-571-013 — Domain autonomy and contracts

domain cannot claim unavailable capability

### INV-571-014 — Domain autonomy and contracts

domain output includes processing version

### INV-571-015 — Domain autonomy and contracts

domain contract changes are reviewed

### INV-571-016 — Domain autonomy and contracts

domain dependency graph is typed

### INV-571-017 — Domain autonomy and contracts

domain isolation policy is enforced

### INV-571-018 — Domain autonomy and contracts

local state cannot overwrite global source

### INV-571-019 — Domain autonomy and contracts

local checkpoint is integrity-checked

### INV-571-020 — Domain autonomy and contracts

local processing is replayable where declared

### INV-571-021 — Domain autonomy and contracts

domain-specific quality criteria are declared

### INV-571-022 — Domain autonomy and contracts

local inference assumptions are retained

### INV-571-023 — Domain autonomy and contracts

local candidate is not canonical by default

### INV-571-024 — Domain autonomy and contracts

domain can abstain on out-of-scope input

### INV-571-025 — Domain autonomy and contracts

domain lifecycle changes are audited

### INV-571-026 — Local information integrity

source values are preserved

### INV-571-027 — Local information integrity

units are never silently changed

### INV-571-028 — Local information integrity

normalization is reversible or documented

### INV-571-029 — Local information integrity

missing data is explicit

### INV-571-030 — Local information integrity

uncertainty components remain separate

### INV-571-031 — Local information integrity

observation and inference are distinguished

### INV-571-032 — Local information integrity

prediction and observation are distinguished

### INV-571-033 — Local information integrity

simulation and observation are distinguished

### INV-571-034 — Local information integrity

local contradiction is retained

### INV-571-035 — Local information integrity

anomaly is not auto-corrected

### INV-571-036 — Local information integrity

out-of-distribution input is flagged

### INV-571-037 — Local information integrity

local evidence scope is explicit

### INV-571-038 — Local information integrity

temporal validity is checked

### INV-571-039 — Local information integrity

spatial reference is explicit where relevant

### INV-571-040 — Local information integrity

entity resolution retains ambiguity

### INV-571-041 — Local information integrity

derivation lineage is complete

### INV-571-042 — Local information integrity

transformations are versioned

### INV-571-043 — Local information integrity

rejected inputs retain reasons

### INV-571-044 — Local information integrity

candidate claims link to evidence

### INV-571-045 — Local information integrity

local summary links full records

### INV-571-046 — Local information integrity

lossy transformation is declared

### INV-571-047 — Local information integrity

precision and rounding are recorded

### INV-571-048 — Local information integrity

measurement limits are preserved

### INV-571-049 — Local information integrity

local quality gate is reproducible

### INV-571-051 — Exchange and routing

message sender and recipient are authenticated

### INV-571-052 — Exchange and routing

message purpose is declared

### INV-571-053 — Exchange and routing

schema version is declared

### INV-571-054 — Exchange and routing

access label accompanies payload

### INV-571-055 — Exchange and routing

payload expiry is enforced

### INV-571-056 — Exchange and routing

recipient capability is checked

### INV-571-057 — Exchange and routing

routing decision is traceable

### INV-571-058 — Exchange and routing

minimum necessary data is exchanged

### INV-571-059 — Exchange and routing

transport success differs from receipt

### INV-571-060 — Exchange and routing

receipt differs from validation

### INV-571-061 — Exchange and routing

validation differs from acceptance

### INV-571-062 — Exchange and routing

retry is bounded

### INV-571-063 — Exchange and routing

idempotency key is used where needed

### INV-571-064 — Exchange and routing

duplicate delivery is detected

### INV-571-065 — Exchange and routing

out-of-order event is handled

### INV-571-066 — Exchange and routing

message integrity is checked

### INV-571-067 — Exchange and routing

sender authority is checked

### INV-571-068 — Exchange and routing

recipient cannot infer broader access

### INV-571-069 — Exchange and routing

subscription scope is explicit

### INV-571-070 — Exchange and routing

subscription changes are audited

### INV-571-071 — Exchange and routing

rejected delivery reason is retained

### INV-571-072 — Exchange and routing

expired payload is not silently revived

### INV-571-073 — Exchange and routing

broadcast fan-out is bounded

### INV-571-074 — Exchange and routing

communication cost is recorded

### INV-571-076 — Semantic and identity alignment

ontology mapping is versioned

### INV-571-077 — Semantic and identity alignment

mapping provenance is retained

### INV-571-078 — Semantic and identity alignment

mapping confidence is explicit

### INV-571-079 — Semantic and identity alignment

one-to-many mappings remain possible

### INV-571-080 — Semantic and identity alignment

many-to-one mapping requires justification

### INV-571-081 — Semantic and identity alignment

lexical similarity is not identity

### INV-571-082 — Semantic and identity alignment

entity merge requires evidence

### INV-571-083 — Semantic and identity alignment

entity split preserves lineage

### INV-571-084 — Semantic and identity alignment

relation direction is preserved

### INV-571-085 — Semantic and identity alignment

relation type is preserved

### INV-571-086 — Semantic and identity alignment

units are dimensionally compatible

### INV-571-087 — Semantic and identity alignment

coordinate frames are explicit

### INV-571-088 — Semantic and identity alignment

temporal granularity is aligned

### INV-571-089 — Semantic and identity alignment

valid time differs from transaction time

### INV-571-090 — Semantic and identity alignment

context mismatch is surfaced

### INV-571-091 — Semantic and identity alignment

unmapped concept remains unresolved

### INV-571-092 — Semantic and identity alignment

incompatible taxonomies are not forced together

### INV-571-093 — Semantic and identity alignment

translation preserves modality

### INV-571-094 — Semantic and identity alignment

negation is preserved

### INV-571-095 — Semantic and identity alignment

quantifier scope is preserved

### INV-571-096 — Semantic and identity alignment

causal relation is not inferred from correlation

### INV-571-097 — Semantic and identity alignment

analogy mapping is labeled hypothesis

### INV-571-098 — Semantic and identity alignment

mapping version changes are audited

### INV-571-099 — Semantic and identity alignment

semantic alignment is independently reviewable

### INV-571-101 — Cross-domain evidence integrity

shared source dependencies are detected

### INV-571-102 — Cross-domain evidence integrity

derived artifacts retain parent lineage

### INV-571-103 — Cross-domain evidence integrity

same dataset is not counted twice

### INV-571-104 — Cross-domain evidence integrity

shared cohort is identified

### INV-571-105 — Cross-domain evidence integrity

shared instrument is identified

### INV-571-106 — Cross-domain evidence integrity

shared pipeline is identified

### INV-571-107 — Cross-domain evidence integrity

funding and authorship dependencies are recorded where relevant

### INV-571-108 — Cross-domain evidence integrity

independence claim has evidence

### INV-571-109 — Cross-domain evidence integrity

evidence scope is compared

### INV-571-110 — Cross-domain evidence integrity

population mismatch is explicit

### INV-571-111 — Cross-domain evidence integrity

time horizon mismatch is explicit

### INV-571-112 — Cross-domain evidence integrity

outcome mismatch is explicit

### INV-571-113 — Cross-domain evidence integrity

estimand mismatch is explicit

### INV-571-114 — Cross-domain evidence integrity

contradiction is not averaged away

### INV-571-115 — Cross-domain evidence integrity

non-comparable results remain separate

### INV-571-116 — Cross-domain evidence integrity

missing evidence is not treated as negative evidence

### INV-571-117 — Cross-domain evidence integrity

source retraction propagates status

### INV-571-118 — Cross-domain evidence integrity

source correction propagates status

### INV-571-119 — Cross-domain evidence integrity

evidence certificates retain scope

### INV-571-120 — Cross-domain evidence integrity

uncertainty is not reduced by duplicate votes

### INV-571-121 — Cross-domain evidence integrity

consensus is not truth

### INV-571-122 — Cross-domain evidence integrity

domain authority does not imply factual correctness

### INV-571-123 — Cross-domain evidence integrity

evidence admission is reproducible

### INV-571-124 — Cross-domain evidence integrity

cross-domain claim has traceable support

### INV-571-126 — Global workspace integrity

workspace capacity is bounded

### INV-571-127 — Global workspace integrity

admission criteria are explicit

### INV-571-128 — Global workspace integrity

admission decision is traceable

### INV-571-129 — Global workspace integrity

candidate status is retained

### INV-571-130 — Global workspace integrity

workspace item has source pointer

### INV-571-131 — Global workspace integrity

workspace version is explicit

### INV-571-132 — Global workspace integrity

workspace update is atomic or recoverable

### INV-571-133 — Global workspace integrity

concurrent update conflict is detected

### INV-571-134 — Global workspace integrity

stale item is flagged

### INV-571-135 — Global workspace integrity

expiry is enforced

### INV-571-136 — Global workspace integrity

workspace is not canonical memory

### INV-571-137 — Global workspace integrity

broadcast requires admission

### INV-571-138 — Global workspace integrity

broadcast audience is scoped

### INV-571-139 — Global workspace integrity

broadcast version is explicit

### INV-571-140 — Global workspace integrity

recipient can reject update

### INV-571-141 — Global workspace integrity

global state does not erase local state

### INV-571-142 — Global workspace integrity

local state can diverge explicitly

### INV-571-143 — Global workspace integrity

global synthesis preserves dissent

### INV-571-144 — Global workspace integrity

workspace selection rationale is stored

### INV-571-145 — Global workspace integrity

workspace eviction is reversible or audited

### INV-571-146 — Global workspace integrity

high-impact item is not dropped silently

### INV-571-147 — Global workspace integrity

workspace overload is explicit

### INV-571-148 — Global workspace integrity

global item uncertainty is retained

### INV-571-149 — Global workspace integrity

global item has owner

### INV-571-150 — Global workspace integrity

workspace closure requires disposition

### INV-571-151 — Attention and integration quality

goal relevance informs priority

### INV-571-152 — Attention and integration quality

uncertainty reduction informs priority

### INV-571-153 — Attention and integration quality

consequence informs priority

### INV-571-154 — Attention and integration quality

novelty is distinguished from relevance

### INV-571-155 — Attention and integration quality

diversity is preserved

### INV-571-156 — Attention and integration quality

starvation is monitored

### INV-571-157 — Attention and integration quality

attention budget is explicit

### INV-571-158 — Attention and integration quality

local urgent signal has escalation path

### INV-571-159 — Attention and integration quality

global attention does not suppress safety alert

### INV-571-160 — Attention and integration quality

parallel result integration is deterministic where promised

### INV-571-161 — Attention and integration quality

nondeterminism is reported

### INV-571-162 — Attention and integration quality

integration order is recorded

### INV-571-163 — Attention and integration quality

partial coverage is visible

### INV-571-164 — Attention and integration quality

unavailable domain is visible

### INV-571-165 — Attention and integration quality

global coherence is multidimensional

### INV-571-166 — Attention and integration quality

no universal truth score is used

### INV-571-167 — Attention and integration quality

contradiction class is explicit

### INV-571-168 — Attention and integration quality

incomparable scope is retained

### INV-571-169 — Attention and integration quality

synthesis claims link component artifacts

### INV-571-170 — Attention and integration quality

synthesis does not strengthen modality

### INV-571-171 — Attention and integration quality

summary preserves disagreement

### INV-571-172 — Attention and integration quality

global conclusion is reversible

### INV-571-173 — Attention and integration quality

integration quality is evaluated

### INV-571-174 — Attention and integration quality

attention policy is versioned

### INV-571-175 — Attention and integration quality

attention decision is auditable

### INV-571-176 — Distributed state and recovery

event IDs are unique

### INV-571-177 — Distributed state and recovery

event order is explicit per stream

### INV-571-178 — Distributed state and recovery

causal dependencies are represented

### INV-571-179 — Distributed state and recovery

clock uncertainty is handled

### INV-571-180 — Distributed state and recovery

local checkpoint contains event offset

### INV-571-181 — Distributed state and recovery

checkpoint schema is versioned

### INV-571-182 — Distributed state and recovery

replay inputs are preserved

### INV-571-183 — Distributed state and recovery

replay does not fabricate unavailable events

### INV-571-184 — Distributed state and recovery

duplicate events are idempotently handled

### INV-571-185 — Distributed state and recovery

missing event gap is detected

### INV-571-186 — Distributed state and recovery

concurrent versions are detected

### INV-571-187 — Distributed state and recovery

merge requires compatible semantics

### INV-571-188 — Distributed state and recovery

unmergeable branches remain separate

### INV-571-189 — Distributed state and recovery

recovery is tested under interruption

### INV-571-190 — Distributed state and recovery

failed domain is isolated

### INV-571-191 — Distributed state and recovery

partial network is not complete network

### INV-571-192 — Distributed state and recovery

degraded mode is labeled

### INV-571-193 — Distributed state and recovery

recovery preserves provenance

### INV-571-194 — Distributed state and recovery

rollback does not erase audit

### INV-571-195 — Distributed state and recovery

state divergence is surfaced

### INV-571-196 — Distributed state and recovery

reconciliation rationale is stored

### INV-571-197 — Distributed state and recovery

stale authorization is rejected after recovery

### INV-571-198 — Distributed state and recovery

checkpoint retention follows policy

### INV-571-199 — Distributed state and recovery

replay access is controlled

### INV-571-200 — Distributed state and recovery

global state has reconstruction path

### INV-571-201 — Resource and scheduling

local budget is explicit

### INV-571-202 — Resource and scheduling

global budget is explicit

### INV-571-203 — Resource and scheduling

communication budget is explicit

### INV-571-204 — Resource and scheduling

workspace memory budget is enforced

### INV-571-205 — Resource and scheduling

fan-out is bounded

### INV-571-206 — Resource and scheduling

concurrency limit is enforced

### INV-571-207 — Resource and scheduling

priority inversion is monitored

### INV-571-208 — Resource and scheduling

local task starvation is monitored

### INV-571-209 — Resource and scheduling

global integration queue is bounded

### INV-571-210 — Resource and scheduling

backpressure is explicit

### INV-571-211 — Resource and scheduling

resource estimate differs from actual

### INV-571-212 — Resource and scheduling

resource exhaustion is explicit

### INV-571-213 — Resource and scheduling

partial result is labeled

### INV-571-214 — Resource and scheduling

cancellation propagates

### INV-571-215 — Resource and scheduling

retry budget is bounded

### INV-571-216 — Resource and scheduling

network partition policy is declared

### INV-571-217 — Resource and scheduling

critical path is identified

### INV-571-218 — Resource and scheduling

verification budget is reserved

### INV-571-219 — Resource and scheduling

high-impact integration receives review

### INV-571-220 — Resource and scheduling

resource policy is versioned

### INV-571-221 — Resource and scheduling

resource release is verified

### INV-571-222 — Resource and scheduling

unused result is not retained without purpose

### INV-571-223 — Resource and scheduling

bandwidth limits are respected

### INV-571-224 — Resource and scheduling

resource usage is auditable

### INV-571-225 — Resource and scheduling

scheduler rationale is recorded

### INV-571-226 — Security and governance

least privilege is enforced

### INV-571-227 — Security and governance

purpose limitation is checked

### INV-571-228 — Security and governance

privacy labels propagate

### INV-571-229 — Security and governance

license restrictions propagate

### INV-571-230 — Security and governance

sensitive data is compartmentalized

### INV-571-231 — Security and governance

cross-domain access is authorized

### INV-571-232 — Security and governance

declassification requires owner approval

### INV-571-233 — Security and governance

secret material is excluded from broad broadcast

### INV-571-234 — Security and governance

data minimization is applied

### INV-571-235 — Security and governance

retention and expiry are enforced

### INV-571-236 — Security and governance

access denial is not bypassed by fallback

### INV-571-237 — Security and governance

human approval is recorded

### INV-571-238 — Security and governance

canonical write is owner-gated

### INV-571-239 — Security and governance

policy version is pinned

### INV-571-240 — Security and governance

policy conflict blocks publication

### INV-571-241 — Security and governance

high-impact conflict is escalated

### INV-571-242 — Security and governance

external action is separately authorized

### INV-571-243 — Security and governance

incident history is preserved

### INV-571-244 — Security and governance

audit view is read-only

### INV-571-245 — Security and governance

workspace export is access-controlled

### INV-571-246 — Security and governance

deleted source is not resurrected

### INV-571-247 — Security and governance

governance owner is resolvable

### INV-571-248 — Security and governance

policy rollback preserves history

### INV-571-249 — Security and governance

no autonomous permission escalation

### INV-571-250 — Security and governance

closure records unresolved risks

### INV-571-251 — Learning and lifecycle

local learning proposal cites episodes

### INV-571-252 — Learning and lifecycle

global learning proposal identifies affected domains

### INV-571-253 — Learning and lifecycle

counterexamples are searched

### INV-571-254 — Learning and lifecycle

regression cases are retained

### INV-571-255 — Learning and lifecycle

training and evaluation data are separated

### INV-571-256 — Learning and lifecycle

domain drift is monitored

### INV-571-257 — Learning and lifecycle

mapping drift is monitored

### INV-571-258 — Learning and lifecycle

workspace policy change is reviewed

### INV-571-259 — Learning and lifecycle

local policy cannot self-activate

### INV-571-260 — Learning and lifecycle

global policy cannot self-activate

### INV-571-261 — Learning and lifecycle

canonical memory update is owner-gated

### INV-571-262 — Learning and lifecycle

old versions remain recoverable

### INV-571-263 — Learning and lifecycle

proposal scope is bounded

### INV-571-264 — Learning and lifecycle

proposal expiry is explicit

### INV-571-265 — Learning and lifecycle

impact analysis is required

### INV-571-266 — Learning and lifecycle

rollback plan is required

### INV-571-267 — Learning and lifecycle

local improvement cannot weaken global safety

### INV-571-268 — Learning and lifecycle

global optimization cannot erase local constraints

### INV-571-269 — Learning and lifecycle

evaluation is multidimensional

### INV-571-270 — Learning and lifecycle

feedback bias is considered

### INV-571-271 — Learning and lifecycle

success is not one scalar

### INV-571-272 — Learning and lifecycle

domain retirement preserves provenance

### INV-571-273 — Learning and lifecycle

workspace archive follows retention policy

### INV-571-274 — Learning and lifecycle

closure requires unresolved item ownership

### INV-571-275 — Learning and lifecycle

audit can reconstruct lifecycle

### INV-571-050 — Distributed workspace integrity

global workspace cannot promote an unvalidated local artifact

### INV-571-075 — Distributed workspace integrity

a broadcast cannot exceed the source artifact access scope

### INV-571-100 — Distributed workspace integrity

global state version must identify its complete input event frontier

### INV-571-125 — Distributed workspace integrity

workspace admission and canonical memory certification remain separate decisions

## 2. Read-only views

### V571-01 — FUNCTIONAL_DOMAIN_REGISTRY

Domain purpose, capabilities, contracts, authority, dependencies, resource limits and versions. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-02 — LOCAL_WORKSPACE_STATE

Task-local context, local state versions, checkpoints, pending work, provenance and quality-gate results. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-03 — LOCAL_CANDIDATE_AND_EVIDENCE_LEDGER

Candidate claims, source lineage, transformations, uncertainty, scope, rejected inputs and local validation. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-04 — INTER_DOMAIN_ROUTING_AND_DELIVERY

Routing requests, subscriptions, envelopes, sender/recipient authority, delivery, acknowledgement, rejection and retries. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-05 — SEMANTIC_MAPPING_AND_ENTITY_RECONCILIATION

Ontology mappings, identity evidence, mapping confidence, unresolved alternatives and version history. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-06 — CROSS_DOMAIN_EVIDENCE_DEPENDENCY_GRAPH

Shared sources, datasets, cohorts, instruments, pipelines, derived artifacts and independence assessments. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-07 — GLOBAL_WORKSPACE_ADMISSION_LEDGER

Candidate admission, criteria, quality, access, capacity, ranking rationale, expiry and eviction. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-08 — GLOBAL_SITUATION_AND_SYNTHESIS

Task-level integrated representation, component claims, missing dimensions, uncertainty and unresolved disagreement. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-09 — BROADCAST_AND_SUBSCRIPTION_AUDIT

Approved workspace updates, audience scopes, payload minimization, versions, delivery and recipient acknowledgement. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-10 — CONTRADICTION_AND_COHERENCE_LEDGER

Agreement, contradiction, partial overlap, incomparable scope, conflict ownership and resolution history. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-11 — DISTRIBUTED_ATTENTION_AND_SCHEDULING

Local/global priorities, concurrency, queue state, starvation, backpressure, dependencies and resource allocation. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-12 — STATE_DIVERGENCE_AND_RECOVERY

Event gaps, concurrent versions, checkpoints, replay, branch reconciliation, degraded mode and recovery evidence. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-13 — RESOURCE_AND_COMMUNICATION_BUDGET

Compute, memory, storage, bandwidth, fan-out, queue limits, estimates, actuals and exhaustion outcomes. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-14 — SECURITY_PRIVACY_AND_GOVERNANCE

Access labels, purpose, permissions, licenses, retention, declassification, owner approvals and policy versions. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

### V571-15 — LIFECYCLE_LEARNING_AND_CLOSURE

Improvement proposals, regression evidence, approvals, archival, expiry, unresolved ownership and closure status. The view exposes domain/task/state versions, authority, provenance, access labels, uncertainty, event lineage, timestamps and decision rationale. It is read-only.

## 3. Cross-view integrity

- Every local candidate resolves to its source inputs and processing version.
- Every exchange resolves to sender and recipient contracts, authority and delivery state.
- Every semantic mapping resolves to ontology versions and evidence for identity/equivalence.
- Every global admission resolves to quality, access, scope and relevance decisions.
- Every synthesis claim resolves to its component artifacts and contradiction status.
- Every broadcast resolves to a scoped audience and payload-minimization decision.
- Every recovery resolves to checkpoint integrity, event gaps and reconciliation decisions.
- Every canonical memory handoff resolves to explicit owner approval.
