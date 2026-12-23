# AL-568 — Retrieval invariants and read-only audit views

**Layer:** L1. **Purpose:** make contextual recall, evidence admission and answer construction inspectable and testable.

## 1. Invariants

### INV-568-001 — Query integrity

raw request immutable

### INV-568-002 — Query integrity

normalization derivative only

### INV-568-003 — Query integrity

task classification multi-label

### INV-568-004 — Query integrity

uncertain intent explicit

### INV-568-005 — Query integrity

obligations have stable IDs

### INV-568-006 — Query integrity

obligations retain query spans

### INV-568-007 — Query integrity

mentions are not identifiers

### INV-568-008 — Query integrity

pronouns require resolution

### INV-568-009 — Query integrity

ambiguous time is not guessed

### INV-568-010 — Query integrity

units are not invented

### INV-568-011 — Query integrity

jurisdiction explicit when material

### INV-568-012 — Query integrity

population explicit when material

### INV-568-013 — Query integrity

output format retained

### INV-568-014 — Query integrity

user statements typed separately

### INV-568-015 — Query integrity

context retrieval authorized

### INV-568-016 — Query integrity

current instruction takes precedence

### INV-568-017 — Query integrity

clarification for material ambiguity

### INV-568-018 — Query integrity

assumptions recorded

### INV-568-019 — Query integrity

alternatives remain addressable

### INV-568-020 — Query integrity

mixed tasks retain sub-obligations

### INV-568-021 — Query integrity

negative constraints preserved

### INV-568-022 — Query integrity

expansion cannot remove exclusions

### INV-568-023 — Query integrity

language conversion preserves terms

### INV-568-024 — Query integrity

modality retained

### INV-568-025 — Query integrity

time reference captured when material

### INV-568-026 — Memory routing and identity

tier is not epistemic status

### INV-568-027 — Memory routing and identity

candidate differs from canonical

### INV-568-028 — Memory routing and identity

access checked before return

### INV-568-029 — Memory routing and identity

privacy and license enforced

### INV-568-030 — Memory routing and identity

object has stable ID and revision

### INV-568-031 — Memory routing and identity

entity resolution may be ambiguous

### INV-568-032 — Memory routing and identity

unresolved identity allowed

### INV-568-033 — Memory routing and identity

aliases retain context

### INV-568-034 — Memory routing and identity

homonyms not merged lexically

### INV-568-035 — Memory routing and identity

concept mappings expose type

### INV-568-036 — Memory routing and identity

relation type preserved

### INV-568-037 — Memory routing and identity

relation direction not guessed

### INV-568-038 — Memory routing and identity

units and datatypes preserved

### INV-568-039 — Memory routing and identity

historical queries use temporal fields

### INV-568-040 — Memory routing and identity

current facts not historical answers

### INV-568-041 — Memory routing and identity

episodes retain source distinction

### INV-568-042 — Memory routing and identity

procedures include preconditions

### INV-568-043 — Memory routing and identity

procedures include validation status

### INV-568-044 — Memory routing and identity

archive status exposed

### INV-568-045 — Memory routing and identity

external pointer availability exposed

### INV-568-046 — Memory routing and identity

indexes are derived

### INV-568-047 — Memory routing and identity

index revision recorded

### INV-568-048 — Memory routing and identity

stale index detectable

### INV-568-049 — Memory routing and identity

retrieval miss not nonexistence

### INV-568-050 — Memory routing and identity

top-k not exhaustive

### INV-568-051 — Retrieval ranking

lexical differs from semantic

### INV-568-052 — Retrieval ranking

similarity does not prove support

### INV-568-053 — Retrieval ranking

identifier match requires identity

### INV-568-054 — Retrieval ranking

expansion method versioned

### INV-568-055 — Retrieval ranking

original query retained

### INV-568-056 — Retrieval ranking

graph edges typed

### INV-568-057 — Retrieval ranking

path length not evidence strength

### INV-568-058 — Retrieval ranking

each path edge validated

### INV-568-059 — Retrieval ranking

score semantics documented

### INV-568-060 — Retrieval ranking

uncalibrated scores not compared

### INV-568-061 — Retrieval ranking

ranking includes obligation coverage

### INV-568-062 — Retrieval ranking

ranking includes context fit

### INV-568-063 — Retrieval ranking

ranking includes source role

### INV-568-064 — Retrieval ranking

ranking includes temporal fit

### INV-568-065 — Retrieval ranking

evidence quality separate from relevance

### INV-568-066 — Retrieval ranking

contrary evidence not hidden

### INV-568-067 — Retrieval ranking

source diversity considered

### INV-568-068 — Retrieval ranking

shared-source derivatives not independent

### INV-568-069 — Retrieval ranking

exclusions have reason codes

### INV-568-070 — Retrieval ranking

access denial no side channel

### INV-568-071 — Retrieval ranking

retrieval budget recorded

### INV-568-072 — Retrieval ranking

truncation disclosed

### INV-568-073 — Retrieval ranking

top-k not complete universe

### INV-568-074 — Retrieval ranking

hard scope mismatch overrides rank

### INV-568-075 — Retrieval ranking

reranking cannot edit source

### INV-568-076 — Evidence provenance

support resolves to evidence or inference

### INV-568-077 — Evidence provenance

exact source revision recorded

### INV-568-078 — Evidence provenance

source span locator retained

### INV-568-079 — Evidence provenance

primary and secondary distinct

### INV-568-080 — Evidence provenance

derived summary retains lineage

### INV-568-081 — Evidence provenance

generated text not independent source

### INV-568-082 — Evidence provenance

simulation labeled simulation

### INV-568-083 — Evidence provenance

user content retains source role

### INV-568-084 — Evidence provenance

expert judgment typed

### INV-568-085 — Evidence provenance

publication time distinct from acquisition

### INV-568-086 — Evidence provenance

evidence cutoff retained

### INV-568-087 — Evidence provenance

source dependencies checked

### INV-568-088 — Evidence provenance

citation not entailment by itself

### INV-568-089 — Evidence provenance

source may support only qualifier

### INV-568-090 — Evidence provenance

polarity preserved

### INV-568-091 — Evidence provenance

negation not dropped

### INV-568-092 — Evidence provenance

quantities retain units and denominator

### INV-568-093 — Evidence provenance

population and setting attached

### INV-568-094 — Evidence provenance

missing source reported unavailable

### INV-568-095 — Evidence provenance

restored passage matches revision

### INV-568-096 — Evidence provenance

transformations versioned

### INV-568-097 — Evidence provenance

provenance gaps explicit

### INV-568-098 — Evidence provenance

unverified extraction not canonical support

### INV-568-099 — Evidence provenance

retraction surfaced

### INV-568-100 — Evidence provenance

admissibility policy versioned

### INV-568-101 — Temporal and context

valid time distinct from transaction time

### INV-568-102 — Temporal and context

observation distinct from publication

### INV-568-103 — Temporal and context

acquisition distinct from event time

### INV-568-104 — Temporal and context

historical query uses historical snapshot

### INV-568-105 — Temporal and context

present not substituted for past

### INV-568-106 — Temporal and context

projection labeled projection

### INV-568-107 — Temporal and context

temporal uncertainty represented

### INV-568-108 — Temporal and context

timezone explicit when material

### INV-568-109 — Temporal and context

jurisdiction matched

### INV-568-110 — Temporal and context

population mismatch surfaced

### INV-568-111 — Temporal and context

geography mismatch surfaced

### INV-568-112 — Temporal and context

operating conditions retained

### INV-568-113 — Temporal and context

model applicability preserved

### INV-568-114 — Temporal and context

standard effective dates checked

### INV-568-115 — Temporal and context

superseded claim historically discoverable

### INV-568-116 — Temporal and context

retraction changes current admissibility

### INV-568-117 — Temporal and context

temporal joins declare interval semantics

### INV-568-118 — Temporal and context

conflicting intervals visible

### INV-568-119 — Temporal and context

stale pointers detected

### INV-568-120 — Temporal and context

freshness domain-specific

### INV-568-121 — Temporal and context

newer source not automatically superior

### INV-568-122 — Temporal and context

missing date not timelessness

### INV-568-123 — Temporal and context

equivalence criteria explicit

### INV-568-124 — Temporal and context

analogy retains domains

### INV-568-125 — Temporal and context

scope widening needs evidence

### INV-568-126 — Inference validity

retrieved fact differs from conclusion

### INV-568-127 — Inference validity

inference premises explicit

### INV-568-128 — Inference validity

inference kind typed

### INV-568-129 — Inference validity

rule version recorded

### INV-568-130 — Inference validity

model version recorded

### INV-568-131 — Inference validity

scope checked against premises

### INV-568-132 — Inference validity

conclusion cannot unjustifiably widen scope

### INV-568-133 — Inference validity

causal claims require causal support

### INV-568-134 — Inference validity

correlation not causation

### INV-568-135 — Inference validity

graph connectivity not mechanism proof

### INV-568-136 — Inference validity

counterfactual retains assumptions

### INV-568-137 — Inference validity

simulation distinct from observation

### INV-568-138 — Inference validity

contradictory premises not averaged

### INV-568-139 — Inference validity

missing premise triggers caveat

### INV-568-140 — Inference validity

lineage transitive

### INV-568-141 — Inference validity

circular support detected

### INV-568-142 — Inference validity

derived summary cannot self-support

### INV-568-143 — Inference validity

independence assumptions explicit

### INV-568-144 — Inference validity

uncertainty propagated

### INV-568-145 — Inference validity

uncertainty components distinct

### INV-568-146 — Inference validity

analogy not proof

### INV-568-147 — Inference validity

default rule scoped

### INV-568-148 — Inference validity

exceptions checked

### INV-568-149 — Inference validity

failed inference trace retained

### INV-568-150 — Inference validity

inference reproducible from snapshot

### INV-568-151 — Answerability

assessed per obligation

### INV-568-152 — Answerability

partial answer valid

### INV-568-153 — Answerability

insufficient evidence valid

### INV-568-154 — Answerability

unanswerable differs from false

### INV-568-155 — Answerability

unavailable differs from nonexistent

### INV-568-156 — Answerability

conflict may require qualification

### INV-568-157 — Answerability

clarify decisive missing parameter

### INV-568-158 — Answerability

abstention permitted

### INV-568-159 — Answerability

risk thresholds explicit

### INV-568-160 — Answerability

relevance cannot replace evidence

### INV-568-161 — Answerability

plausibility not support

### INV-568-162 — Answerability

answer scope cannot exceed evidence

### INV-568-163 — Answerability

confidence language calibrated

### INV-568-164 — Answerability

no universal truth score

### INV-568-165 — Answerability

material uncertainty stated

### INV-568-166 — Answerability

caveats survive brevity

### INV-568-167 — Answerability

format cannot force unsupported claims

### INV-568-168 — Answerability

decision logged

### INV-568-169 — Answerability

policy versioned

### INV-568-170 — Answerability

opinion distinguished from fact

### INV-568-171 — Answerability

recommendation assumptions disclosed

### INV-568-172 — Answerability

forecast labeled forecast

### INV-568-173 — Answerability

estimate includes method

### INV-568-174 — Answerability

unknown not guessed

### INV-568-175 — Answerability

one most useful clarification

### INV-568-176 — Claim and citation

verifiable claim has support or label

### INV-568-177 — Claim and citation

claim IDs stable

### INV-568-178 — Claim and citation

citations assigned claim-level

### INV-568-179 — Claim and citation

citations exact revision

### INV-568-180 — Claim and citation

citation entails claim

### INV-568-181 — Claim and citation

citation cannot support absent detail

### INV-568-182 — Claim and citation

citation scope includes qualifiers

### INV-568-183 — Claim and citation

joint sources grouped

### INV-568-184 — Claim and citation

contrary source linked when material

### INV-568-185 — Claim and citation

ordering reflects support

### INV-568-186 — Claim and citation

generated citation verified

### INV-568-187 — Claim and citation

URLs not fabricated

### INV-568-188 — Claim and citation

memory and web citations distinct

### INV-568-189 — Claim and citation

derived claims retain inference path

### INV-568-190 — Claim and citation

numbers link inputs or calculations

### INV-568-191 — Claim and citation

calculation cites inputs

### INV-568-192 — Claim and citation

quotes exact

### INV-568-193 — Claim and citation

paraphrase not overstate

### INV-568-194 — Claim and citation

coverage measured against claims

### INV-568-195 — Claim and citation

unsupported claims removed

### INV-568-196 — Claim and citation

attribution not decorative

### INV-568-197 — Claim and citation

whole-document cite not universal support

### INV-568-198 — Claim and citation

source versions stable

### INV-568-199 — Claim and citation

missing citation visible

### INV-568-200 — Claim and citation

final answer retains trace

### INV-568-201 — Verification and safety

arithmetic checked

### INV-568-202 — Verification and safety

unit conversion dimensionally valid

### INV-568-203 — Verification and safety

rounding explicit

### INV-568-204 — Verification and safety

denominators retained

### INV-568-205 — Verification and safety

internal contradiction checked

### INV-568-206 — Verification and safety

entity identity consistent

### INV-568-207 — Verification and safety

relation direction consistent

### INV-568-208 — Verification and safety

modality matches evidence

### INV-568-209 — Verification and safety

null findings not overstated

### INV-568-210 — Verification and safety

dissent not suppressed

### INV-568-211 — Verification and safety

safety distinct from fact checking

### INV-568-212 — Verification and safety

privacy applies to outputs

### INV-568-213 — Verification and safety

license applies to derivatives

### INV-568-214 — Verification and safety

knowledge not permission

### INV-568-215 — Verification and safety

description not authorization

### INV-568-216 — Verification and safety

high impact requires stronger review

### INV-568-217 — Verification and safety

sensitive details minimized

### INV-568-218 — Verification and safety

tool output source/time retained

### INV-568-219 — Verification and safety

external actions separately authorized

### INV-568-220 — Verification and safety

failed verification blocks claim

### INV-568-221 — Verification and safety

verification versioned

### INV-568-222 — Verification and safety

verifier cannot edit source

### INV-568-223 — Verification and safety

exceptions auditable

### INV-568-224 — Verification and safety

misuse of procedures considered

### INV-568-225 — Verification and safety

final formatted answer rechecked

### INV-568-226 — Trace and observability

request trace ID

### INV-568-227 — Trace and observability

obligations recorded

### INV-568-228 — Trace and observability

memory snapshot recorded

### INV-568-229 — Trace and observability

index version recorded

### INV-568-230 — Trace and observability

retrieval method recorded

### INV-568-231 — Trace and observability

candidates recorded

### INV-568-232 — Trace and observability

exclusions recorded

### INV-568-233 — Trace and observability

ranker inputs recorded

### INV-568-234 — Trace and observability

evidence paths recorded

### INV-568-235 — Trace and observability

inference steps recorded

### INV-568-236 — Trace and observability

verification outcomes recorded

### INV-568-237 — Trace and observability

abstention decisions recorded

### INV-568-238 — Trace and observability

claims and citations recorded

### INV-568-239 — Trace and observability

trace respects privacy

### INV-568-240 — Trace and observability

retention policy declared

### INV-568-241 — Trace and observability

failure cause classified

### INV-568-242 — Trace and observability

timeout not no knowledge

### INV-568-243 — Trace and observability

partial outage surfaced

### INV-568-244 — Trace and observability

cache preserves provenance

### INV-568-245 — Trace and observability

cache freshness checked

### INV-568-246 — Trace and observability

metrics have denominator

### INV-568-247 — Trace and observability

latency separate from quality

### INV-568-248 — Trace and observability

recall separate from precision

### INV-568-249 — Trace and observability

coverage explicit

### INV-568-250 — Trace and observability

monitoring cannot promote memory

### INV-568-251 — Learning and governance

feedback is candidate signal

### INV-568-252 — Learning and governance

correction creates new trace

### INV-568-253 — Learning and governance

prior answer not rewritten

### INV-568-254 — Learning and governance

repetition not certainty

### INV-568-255 — Learning and governance

retrieval success not truth

### INV-568-256 — Learning and governance

quality metrics multidimensional

### INV-568-257 — Learning and governance

policy versioned

### INV-568-258 — Learning and governance

owner approval required

### INV-568-259 — Learning and governance

ambiguity regression cases

### INV-568-260 — Learning and governance

temporal regression cases

### INV-568-261 — Learning and governance

conflict regression cases

### INV-568-262 — Learning and governance

retrieval miss regression cases

### INV-568-263 — Learning and governance

multilingual alias cases

### INV-568-264 — Learning and governance

numerical unit cases

### INV-568-265 — Learning and governance

privacy access cases

### INV-568-266 — Learning and governance

provenance not traded away

### INV-568-267 — Learning and governance

resource budget explicit

### INV-568-268 — Learning and governance

low resource preserves hard constraints

### INV-568-269 — Learning and governance

index rebuild reproducible

### INV-568-270 — Learning and governance

model changes trigger regression

### INV-568-271 — Learning and governance

feedback provenance scoped

### INV-568-272 — Learning and governance

query rule not self-authorizing

### INV-568-273 — Learning and governance

no autonomous canonical policy edit

### INV-568-274 — Learning and governance

research handoff scoped

### INV-568-275 — Learning and governance

limitations reported honestly

## 2. Read-only views

### V568-01 — QUERY_OBLIGATION_REGISTER

Raw request, normalized query, task labels, originating spans, ambiguity, assumptions and output constraints. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-02 — CONTEXT_AND_MEMORY_ROUTING_AUDIT

Authorized context snapshot, queried memory tiers, access decisions and routing policy version. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-03 — ENTITY_AND_CONCEPT_RESOLUTION

Mention candidates, aliases, identity hypotheses, concept mappings and unresolved ambiguity. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-04 — HYBRID_RETRIEVAL_TRACE

Lexical, symbolic, semantic, temporal and graph candidates with method and index versions. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-05 — TYPED_GRAPH_PATH_REGISTER

Multi-hop paths, typed relations, path assumptions, edge provenance and missing links. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-06 — SOURCE_RESTORATION_AND_PROVENANCE

Original source spans, artifact revisions, source roles, derivation chain and restoration status. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-07 — EVIDENCE_ADMISSIBILITY_MATRIX

Scope, time, source role, quality, independence, access and exclusion reasons. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-08 — RELEVANCE_AND_COVERAGE_RANKING

Obligation coverage, context fit, relevance dimensions, score semantics and diversity controls. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-09 — ANSWERABILITY_AND_ABSTENTION_AUDIT

Per-obligation support state, unresolved requirements, conflict state and response decision. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-10 — CONTRADICTION_AND_UNCERTAINTY_VIEW

Conflicting claims, scope differences, uncertainty components and unresolved alternatives. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-11 — INFERENCE_CHAIN_AND_CLAIM_GRAPH

Premises, inference rules, versions, conclusions and transitive evidence paths. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-12 — CLAIM_TO_CITATION_ATTRIBUTION

Answer claims mapped to exact sources, memory revisions, spans and entailment checks. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-13 — ANSWER_VERIFICATION_REPORT

Arithmetic, units, temporal scope, identity, safety, privacy and citation validation. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-14 — RETRIEVAL_FAILURE_AND_RESEARCH_HANDOFF

Missing coverage, index failures, unavailable sources, ambiguity and scoped research requests. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

### V568-15 — RETRIEVAL_POLICY_HEALTH

Recall, precision, coverage, latency, cost, regression outcomes and policy revisions. The view is read-only. It exposes stable IDs, revisions, method/index versions, scope, provenance, access decisions, uncertainty and limitations. It cannot alter canonical memory or retrieval policy.

## 3. Cross-view integrity

- Every final answer claim resolves to a claim record and a support, inference, opinion or abstention classification.
- Every evidence path resolves to exact revisions and typed relations.
- Every retrieved candidate has an admission/exclusion outcome or explicit pending state.
- Every citation has a claim-level support check.
- Every retrieval result discloses index snapshot and retrieval method.
- Every answerability decision is traceable to obligation coverage.
- Every policy change is versioned and owner-approved.
