# AL-570 — Executive-control invariants and read-only audit views

**Layer:** L1. All views are read-only and cannot mutate canonical knowledge, policies, authorizations or source events.

## 1. Invariants

### INV-570-001 — Goal integrity

original request preserved verbatim

### INV-570-002 — Goal integrity

goal source and authority recorded

### INV-570-003 — Goal integrity

inferred intent labeled as inference

### INV-570-004 — Goal integrity

goal revisions append history

### INV-570-005 — Goal integrity

goal deletion requires explicit policy

### INV-570-006 — Goal integrity

goal scope explicit

### INV-570-007 — Goal integrity

non-goals explicit

### INV-570-008 — Goal integrity

completion predicates testable

### INV-570-009 — Goal integrity

subgoal links typed

### INV-570-010 — Goal integrity

AND decomposition complete

### INV-570-011 — Goal integrity

OR alternatives preserved

### INV-570-012 — Goal integrity

conflicting goals not silently merged

### INV-570-013 — Goal integrity

priority source recorded

### INV-570-014 — Goal integrity

deadline timezone explicit

### INV-570-015 — Goal integrity

hard constraints non-negotiable

### INV-570-016 — Goal integrity

safety constraints dominate utility

### INV-570-017 — Goal integrity

goal ownership explicit

### INV-570-018 — Goal integrity

user correction supersedes inference

### INV-570-019 — Goal integrity

goal identity stable across turns

### INV-570-020 — Goal integrity

project goal separate from session goal

### INV-570-021 — Goal integrity

task goal separate from long-term objective

### INV-570-022 — Goal integrity

goal expiry and review triggers explicit

### INV-570-023 — Goal integrity

ambiguous goal remains ambiguous

### INV-570-024 — Goal integrity

goal completion not inferred from activity

### INV-570-025 — Goal integrity

goal change impact propagated

### INV-570-026 — Orchestration correctness

capability selected by declared contract

### INV-570-027 — Orchestration correctness

capability version pinned

### INV-570-028 — Orchestration correctness

input schema validated

### INV-570-029 — Orchestration correctness

output schema validated

### INV-570-030 — Orchestration correctness

required context present

### INV-570-031 — Orchestration correctness

capability permissions checked

### INV-570-032 — Orchestration correctness

process invocation event recorded

### INV-570-033 — Orchestration correctness

process failure explicit

### INV-570-034 — Orchestration correctness

timeouts not success

### INV-570-035 — Orchestration correctness

retry policy bounded

### INV-570-036 — Orchestration correctness

idempotency considered

### INV-570-037 — Orchestration correctness

parallel tasks declare dependencies

### INV-570-038 — Orchestration correctness

parallel result conflicts preserved

### INV-570-039 — Orchestration correctness

process order justified

### INV-570-040 — Orchestration correctness

unavailable capability reported

### INV-570-041 — Orchestration correctness

fallback path declared

### INV-570-042 — Orchestration correctness

fallback limitations retained

### INV-570-043 — Orchestration correctness

no hidden process substitution

### INV-570-044 — Orchestration correctness

process output not canonical by default

### INV-570-045 — Orchestration correctness

integration preserves source artifact

### INV-570-046 — Orchestration correctness

process boundary provenance complete

### INV-570-047 — Orchestration correctness

tool result distinguished from intention

### INV-570-048 — Orchestration correctness

executor identity recorded

### INV-570-049 — Orchestration correctness

orchestration plan replayable

### INV-570-051 — Attention and working context

active goal visible to scheduler

### INV-570-052 — Attention and working context

attention priority rationale stored

### INV-570-053 — Attention and working context

uncertainty affects allocation

### INV-570-054 — Attention and working context

consequence affects allocation

### INV-570-055 — Attention and working context

deadline affects allocation

### INV-570-056 — Attention and working context

dependency criticality considered

### INV-570-057 — Attention and working context

distraction deferred not erased

### INV-570-058 — Attention and working context

interrupt value assessed

### INV-570-059 — Attention and working context

switch cost assessed

### INV-570-060 — Attention and working context

active context bounded explicitly

### INV-570-061 — Attention and working context

working memory not canonical memory

### INV-570-062 — Attention and working context

eviction reason recorded

### INV-570-063 — Attention and working context

reinstatement restores provenance

### INV-570-064 — Attention and working context

context summary links full records

### INV-570-065 — Attention and working context

summary uncertainty preserved

### INV-570-066 — Attention and working context

omitted details addressable

### INV-570-067 — Attention and working context

stale context detected

### INV-570-068 — Attention and working context

task identity checked on resume

### INV-570-069 — Attention and working context

unrelated memory excluded

### INV-570-070 — Attention and working context

attention does not imply truth

### INV-570-071 — Attention and working context

relevance does not imply support

### INV-570-072 — Attention and working context

attention changes traceable

### INV-570-073 — Attention and working context

resource reserve for verification

### INV-570-074 — Attention and working context

focus policy has review trigger

### INV-570-076 — Scheduling and resources

resource budget explicit

### INV-570-077 — Scheduling and resources

resource units typed

### INV-570-078 — Scheduling and resources

time estimate labeled estimate

### INV-570-079 — Scheduling and resources

compute estimate labeled estimate

### INV-570-080 — Scheduling and resources

tool-call budget tracked

### INV-570-081 — Scheduling and resources

verification budget reserved

### INV-570-082 — Scheduling and resources

budget exhaustion explicit

### INV-570-083 — Scheduling and resources

scheduler respects hard deadline

### INV-570-084 — Scheduling and resources

scheduler does not hide blocked task

### INV-570-085 — Scheduling and resources

subgoal readiness checked

### INV-570-086 — Scheduling and resources

critical path identified

### INV-570-087 — Scheduling and resources

starvation monitored

### INV-570-088 — Scheduling and resources

priority inversion detected

### INV-570-089 — Scheduling and resources

fairness policy declared

### INV-570-090 — Scheduling and resources

long-horizon goals not silently dropped

### INV-570-091 — Scheduling and resources

low-priority tasks checkpointed

### INV-570-092 — Scheduling and resources

resource release verified

### INV-570-093 — Scheduling and resources

concurrency limit respected

### INV-570-094 — Scheduling and resources

cancellation propagated

### INV-570-095 — Scheduling and resources

partial results labeled

### INV-570-096 — Scheduling and resources

retry budget bounded

### INV-570-097 — Scheduling and resources

cost actuals distinguished from estimates

### INV-570-098 — Scheduling and resources

resource policy versioned

### INV-570-099 — Scheduling and resources

resource usage auditable

### INV-570-101 — Monitoring and metacognition

progress measured against predicates

### INV-570-102 — Monitoring and metacognition

partial distinct from complete

### INV-570-103 — Monitoring and metacognition

blocked distinct from failed

### INV-570-104 — Monitoring and metacognition

failure distinct from deferred

### INV-570-105 — Monitoring and metacognition

confidence source identified

### INV-570-106 — Monitoring and metacognition

confidence calibration monitored

### INV-570-107 — Monitoring and metacognition

uncertainty components retained

### INV-570-108 — Monitoring and metacognition

retrieval coverage monitored

### INV-570-109 — Monitoring and metacognition

contradiction load monitored

### INV-570-110 — Monitoring and metacognition

strategy mismatch detectable

### INV-570-111 — Monitoring and metacognition

repeated loop detectable

### INV-570-112 — Monitoring and metacognition

monitoring evidence retained

### INV-570-113 — Monitoring and metacognition

self-assessment not external verification

### INV-570-114 — Monitoring and metacognition

model agreement not validation

### INV-570-115 — Monitoring and metacognition

monitoring cadence declared

### INV-570-116 — Monitoring and metacognition

monitoring overhead measured

### INV-570-117 — Monitoring and metacognition

false alarm and missed alarm tracked

### INV-570-118 — Monitoring and metacognition

monitoring cannot rewrite source facts

### INV-570-119 — Monitoring and metacognition

monitoring policy versioned

### INV-570-120 — Monitoring and metacognition

anomaly threshold declared

### INV-570-121 — Monitoring and metacognition

strategy switch rationale stored

### INV-570-122 — Monitoring and metacognition

metacognitive state not objective truth

### INV-570-123 — Monitoring and metacognition

unobserved process state remains unknown

### INV-570-124 — Monitoring and metacognition

review escalation criteria explicit

### INV-570-126 — Switching and flexibility

switch preserves checkpoint

### INV-570-127 — Switching and flexibility

resume validates checkpoint version

### INV-570-128 — Switching and flexibility

pending obligations preserved

### INV-570-129 — Switching and flexibility

interruption source recorded

### INV-570-130 — Switching and flexibility

urgent interruption precedence explicit

### INV-570-131 — Switching and flexibility

switch decision reversible

### INV-570-132 — Switching and flexibility

switch cost estimated

### INV-570-133 — Switching and flexibility

focus stability policy declared

### INV-570-134 — Switching and flexibility

flexibility policy declared

### INV-570-135 — Switching and flexibility

task context not cross-contaminated

### INV-570-136 — Switching and flexibility

abandoned branch retained

### INV-570-137 — Switching and flexibility

resume does not duplicate side effect

### INV-570-138 — Switching and flexibility

stale checkpoint detected

### INV-570-139 — Switching and flexibility

goal drift detected

### INV-570-140 — Switching and flexibility

context drift detected

### INV-570-141 — Switching and flexibility

switch loop detected

### INV-570-142 — Switching and flexibility

switch threshold configurable

### INV-570-143 — Switching and flexibility

switch policy evaluated

### INV-570-144 — Switching and flexibility

user interruption respected

### INV-570-145 — Switching and flexibility

cancellation overrides continuation

### INV-570-146 — Switching and flexibility

deferred work visible

### INV-570-147 — Switching and flexibility

parallel task merge audited

### INV-570-148 — Switching and flexibility

task ownership retained

### INV-570-149 — Switching and flexibility

switch does not imply goal completion

### INV-570-151 — Integration and evidence

artifact source lineage retained

### INV-570-152 — Integration and evidence

artifact scope retained

### INV-570-153 — Integration and evidence

temporal validity checked

### INV-570-154 — Integration and evidence

units checked

### INV-570-155 — Integration and evidence

uncertainty preserved

### INV-570-156 — Integration and evidence

contradiction not erased

### INV-570-157 — Integration and evidence

candidate status retained

### INV-570-158 — Integration and evidence

retrieval candidate not admitted automatically

### INV-570-159 — Integration and evidence

simulation distinguished from observation

### INV-570-160 — Integration and evidence

prediction distinguished from result

### INV-570-161 — Integration and evidence

reasoning trace linked

### INV-570-162 — Integration and evidence

evidence certificate scope retained

### INV-570-163 — Integration and evidence

causal assumptions retained

### INV-570-164 — Integration and evidence

memory revision linked

### INV-570-165 — Integration and evidence

source access policy enforced

### INV-570-166 — Integration and evidence

duplicate evidence detected

### INV-570-167 — Integration and evidence

missing artifact reported

### INV-570-168 — Integration and evidence

integration failure isolated

### INV-570-169 — Integration and evidence

integration order recorded

### INV-570-170 — Integration and evidence

artifact schema migration explicit

### INV-570-171 — Integration and evidence

cross-process semantic mismatch flagged

### INV-570-172 — Integration and evidence

no unsupported synthesis

### INV-570-173 — Integration and evidence

claim attribution preserved

### INV-570-174 — Integration and evidence

integration replayable

### INV-570-176 — Decision and authorization

decision options distinct from selected option

### INV-570-177 — Decision and authorization

epistemic status separate from utility

### INV-570-178 — Decision and authorization

utility dimensions declared

### INV-570-179 — Decision and authorization

risk owner identified

### INV-570-180 — Decision and authorization

reversibility assessed

### INV-570-181 — Decision and authorization

irreversibility escalates review

### INV-570-182 — Decision and authorization

external action requires authorization

### INV-570-183 — Decision and authorization

authorization scope exact

### INV-570-184 — Decision and authorization

authorization expiry checked

### INV-570-185 — Decision and authorization

authorization revocation checked

### INV-570-186 — Decision and authorization

confirmation requirement respected

### INV-570-187 — Decision and authorization

tool permission not user consent

### INV-570-188 — Decision and authorization

plan not execution

### INV-570-189 — Decision and authorization

execution request not execution result

### INV-570-190 — Decision and authorization

executor output verified

### INV-570-191 — Decision and authorization

side effect logged

### INV-570-192 — Decision and authorization

failure and rollback logged

### INV-570-193 — Decision and authorization

no silent retry of non-idempotent action

### INV-570-194 — Decision and authorization

sensitive data minimized

### INV-570-195 — Decision and authorization

legal and license limits applied

### INV-570-196 — Decision and authorization

human review recorded

### INV-570-197 — Decision and authorization

action outcome not retroactively fabricated

### INV-570-198 — Decision and authorization

decision rationale traceable

### INV-570-199 — Decision and authorization

no authority inferred from confidence

### INV-570-201 — Completion and communication

all obligations dispositioned

### INV-570-202 — Completion and communication

completion predicate actually checked

### INV-570-203 — Completion and communication

independent check used when feasible

### INV-570-204 — Completion and communication

partial completion explicit

### INV-570-205 — Completion and communication

blocked items explicit

### INV-570-206 — Completion and communication

failed checks explicit

### INV-570-207 — Completion and communication

deferred items explicit

### INV-570-208 — Completion and communication

response status matches trace

### INV-570-209 — Completion and communication

format requirements checked

### INV-570-210 — Completion and communication

material caveats retained

### INV-570-211 — Completion and communication

uncertainty not strengthened

### INV-570-212 — Completion and communication

source citations claim-linked

### INV-570-213 — Completion and communication

no unsupported completion claim

### INV-570-214 — Completion and communication

user-facing result distinguishes done and proposed

### INV-570-215 — Completion and communication

next step has owner

### INV-570-216 — Completion and communication

deliverable version identified

### INV-570-217 — Completion and communication

artifact link verified

### INV-570-218 — Completion and communication

response does not expose restricted data

### INV-570-219 — Completion and communication

omitted content does not change meaning

### INV-570-220 — Completion and communication

summary preserves key constraints

### INV-570-221 — Completion and communication

language and units consistent

### INV-570-222 — Completion and communication

completion event immutable

### INV-570-223 — Completion and communication

cycle closure requires resource disposition

### INV-570-224 — Completion and communication

user correction can reopen task

### INV-570-226 — Continuity and event history

events append-only

### INV-570-227 — Continuity and event history

event order monotonic per task

### INV-570-228 — Continuity and event history

event time and observed time distinct

### INV-570-229 — Continuity and event history

state version explicit

### INV-570-230 — Continuity and event history

checkpoint integrity verified

### INV-570-231 — Continuity and event history

resume provenance preserved

### INV-570-232 — Continuity and event history

cross-session identity validated

### INV-570-233 — Continuity and event history

identity collision handled

### INV-570-234 — Continuity and event history

conflicting histories reconciled explicitly

### INV-570-235 — Continuity and event history

memory access scoped

### INV-570-236 — Continuity and event history

retention policy applied

### INV-570-237 — Continuity and event history

deleted source not resurrected

### INV-570-238 — Continuity and event history

trace export access-controlled

### INV-570-239 — Continuity and event history

replay inputs versioned

### INV-570-240 — Continuity and event history

replay outputs not substituted for originals

### INV-570-241 — Continuity and event history

replay nondeterminism reported

### INV-570-242 — Continuity and event history

task fork lineage preserved

### INV-570-243 — Continuity and event history

merge event records rationale

### INV-570-244 — Continuity and event history

project handoff complete

### INV-570-245 — Continuity and event history

session boundary explicit

### INV-570-246 — Continuity and event history

long-term goal owner explicit

### INV-570-247 — Continuity and event history

historical plan not assumed current

### INV-570-248 — Continuity and event history

stale authorization rejected

### INV-570-249 — Continuity and event history

audit history tamper-evident

### INV-570-251 — Learning and adaptation

outcome feedback source recorded

### INV-570-252 — Learning and adaptation

candidate improvement separate from policy

### INV-570-253 — Learning and adaptation

evidence supports proposed change

### INV-570-254 — Learning and adaptation

counterexamples searched

### INV-570-255 — Learning and adaptation

regression cases retained

### INV-570-256 — Learning and adaptation

policy owner identified

### INV-570-257 — Learning and adaptation

approval required before activation

### INV-570-258 — Learning and adaptation

rollback plan required

### INV-570-259 — Learning and adaptation

old policy version preserved

### INV-570-260 — Learning and adaptation

strategy evaluation dataset versioned

### INV-570-261 — Learning and adaptation

train and test separation declared

### INV-570-262 — Learning and adaptation

feedback bias considered

### INV-570-263 — Learning and adaptation

success metric not single scalar

### INV-570-264 — Learning and adaptation

resource efficiency not sole objective

### INV-570-265 — Learning and adaptation

safety regressions block activation

### INV-570-266 — Learning and adaptation

capability changes reviewed

### INV-570-267 — Learning and adaptation

no self-modification by default

### INV-570-268 — Learning and adaptation

memory updates owner-gated

### INV-570-269 — Learning and adaptation

hypothesis about improvement labeled

### INV-570-270 — Learning and adaptation

causal attribution not assumed

### INV-570-271 — Learning and adaptation

human override preserved

### INV-570-272 — Learning and adaptation

adaptation scope bounded

### INV-570-273 — Learning and adaptation

change expiry or review date

### INV-570-274 — Learning and adaptation

audit can reconstruct change


privacy checks precede routing


license checked before reuse


least privilege enforced


tool scope minimized


sensitive context compartmentalized


high-impact escalation required


human approval recorded


policy conflicts block action


safety uncertainty escalates


data retention bounded


secret material excluded from traces


access denied not bypassed


external communication approval checked


physical action separate from cognitive plan


financial/legal/medical advice constraints preserved


irreversible operation double checked


emergency stop path exists


shutdown safe and resumable


governance owner resolvable


policy version pinned


incident trace preserved


audit view read-only


no automatic canonical write


no unauthorized background execution

### INV-570-050 — Executive control integrity

goal owner and delegated authority remain distinguishable

### INV-570-075 — Executive control integrity

a goal cannot acquire authority from process priority

### INV-570-100 — Executive control integrity

subgoal completion cannot imply parent completion without predicate evaluation

### INV-570-125 — Executive control integrity

a capability contract cannot grant its own invocation permission

### INV-570-150 — Executive control integrity

a task checkpoint cannot restore expired authorization

### INV-570-175 — Executive control integrity

monitoring thresholds are tied to versioned policy

### INV-570-200 — Executive control integrity

an adaptation cannot change hard constraints

### INV-570-225 — Executive control integrity

process outputs cannot alter the original user request

### INV-570-250 — Executive control integrity

cycle closure cannot discard unresolved high-impact obligations

### INV-570-275 — Executive control integrity

governance review can reconstruct the exact policy and state

## 2. Read-only views

### V570-01 — GOAL_HIERARCHY_AND_CONFLICT_REGISTER

Goal tree, constraints, authority, priorities, completion predicates, conflicts and revision lineage. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-02 — COGNITIVE_CAPABILITY_AND_CONTRACT_REGISTRY

Available capabilities, versions, contracts, permissions, limitations and resource profiles. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-03 — ORCHESTRATION_PLAN_AND_DEPENDENCY_GRAPH

Planned process sequence, prerequisite edges, parallelism, fallback paths and execution boundary. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-04 — ACTIVE_TASK_AND_WORKING_CONTEXT

Active task state, working representations, context references, summary fidelity and pending obligations. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-05 — ATTENTION_ALLOCATION_AND_INTERRUPTION

Focus allocation, deferred distractions, interruption classification, switch costs and resumption state. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-06 — RESOURCE_BUDGET_AND_SCHEDULER_AUDIT

Time, compute, memory, tool-call budgets, reservations, actual costs and exhaustion outcomes. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-07 — SUBGOAL_PROGRESS_AND_COMPLETION

Subgoal predicates, progress states, blockers, failures, partial results and verification evidence. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-08 — METACOGNITIVE_MONITORING_AND_ADAPTATION

Confidence, uncertainty, contradiction load, strategy mismatch, monitoring events and adaptation rationale. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-09 — TASK_SWITCH_CHECKPOINT_AND_RESUME

Checkpoints, suspended tasks, pending work, resume validation, identity and duplicate-side-effect guards. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-10 — INTER_PROCESS_ARTIFACT_INTEGRATION

Input/output contracts, provenance, scope, schema validation, semantic mismatches and integration outcomes. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-11 — DECISION_AND_AUTHORIZATION_SEPARATION

Decision options, utility criteria, risk ownership, authorization scope, expiry and execution status. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-12 — EXECUTION_OBSERVATION_AND_SIDE_EFFECTS

Authorized executor records, actual observations, side effects, failures, retries and rollback evidence. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-13 — DELIVERABLE_AND_RESPONSE_VERIFICATION

Acceptance predicates, source-linked claims, caveats, format checks, verified artifacts and user-facing status. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-14 — EVENT_TRACE_CONTINUITY_AND_REPLAY

Append-only events, state versions, checkpoints, forks, merges, replay inputs and retention controls. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

### V570-15 — GOVERNANCE_LEARNING_AND_POLICY_CHANGE

Candidate improvements, evidence, regression cases, approvals, policy versions, rollback and owner handoffs. The view exposes task and state versions, provenance, authority, status, uncertainty, timestamps and decision rationale. It is read-only.

## 3. Cross-view integrity

- Goal and completion views resolve to the original request and its current authorized revision.
- Every process invocation resolves to a capability contract and a permission check.
- Every context summary resolves to immutable source records and a declared compression policy.
- Every task switch resolves to a checkpoint and validated resume event.
- Every resource exhaustion resolves to an explicit unresolved-work state.
- Every external side effect resolves to an authorization record and actual executor observation.
- Every cycle closure resolves to completion verification, obligation disposition, trace persistence and resource disposition.
- Every learning proposal remains inactive until owner approval and regression review.
