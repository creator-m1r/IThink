# AL-580 — World-model invariants and read-only views

**Layer:** L1 documentary specification. Invariants define required properties; they do not assert that a runtime implementation already satisfies them.

## 1. Invariants

### INV-580-001 — Identity and entity lifecycle

every entity has stable internal identifier.

### INV-580-002 — Identity and entity lifecycle

identifier is not a display label.

### INV-580-003 — Identity and entity lifecycle

aliases do not create identity.

### INV-580-004 — Identity and entity lifecycle

records are not assumed to be real-world entities.

### INV-580-005 — Identity and entity lifecycle

identity assertion has evidence.

### INV-580-006 — Identity and entity lifecycle

identity assertion has temporal scope.

### INV-580-007 — Identity and entity lifecycle

identity assertion has context.

### INV-580-008 — Identity and entity lifecycle

identity confidence is scoped.

### INV-580-009 — Identity and entity lifecycle

unknown identity remains unresolved.

### INV-580-010 — Identity and entity lifecycle

candidate identity alternatives are retained.

### INV-580-011 — Identity and entity lifecycle

merge requires explicit evidence.

### INV-580-012 — Identity and entity lifecycle

split requires explicit evidence.

### INV-580-013 — Identity and entity lifecycle

merge and split are reversible events.

### INV-580-014 — Identity and entity lifecycle

entity lifecycle is event-sourced.

### INV-580-015 — Identity and entity lifecycle

creation time is not inferred without evidence.

### INV-580-016 — Identity and entity lifecycle

existence status has epistemic state.

### INV-580-017 — Identity and entity lifecycle

temporary manifestation is distinct from persistent entity.

### INV-580-018 — Identity and entity lifecycle

role is distinct from type.

### INV-580-019 — Identity and entity lifecycle

same entity may have multiple context-bound roles.

### INV-580-020 — Identity and entity lifecycle

entity type has ontology version.

### INV-580-021 — Identity and entity lifecycle

multiple typing is explicit.

### INV-580-022 — Identity and entity lifecycle

type conflict is preserved.

### INV-580-023 — Identity and entity lifecycle

deprecation does not erase identity.

### INV-580-024 — Identity and entity lifecycle

deleted source does not imply entity ceased to exist.

### INV-580-025 — Identity and entity lifecycle

entity history is auditable.

### INV-580-026 — Types, properties and relation semantics

class has stable identifier.

### INV-580-027 — Types, properties and relation semantics

class definition is versioned.

### INV-580-028 — Types, properties and relation semantics

subclass relation is typed.

### INV-580-029 — Types, properties and relation semantics

multiple inheritance is explicit.

### INV-580-030 — Types, properties and relation semantics

type inference records rule.

### INV-580-031 — Types, properties and relation semantics

property has declared value type.

### INV-580-032 — Types, properties and relation semantics

property has unit where applicable.

### INV-580-033 — Types, properties and relation semantics

property has validity interval.

### INV-580-034 — Types, properties and relation semantics

property records measurement method.

### INV-580-035 — Types, properties and relation semantics

property records provenance.

### INV-580-036 — Types, properties and relation semantics

property uncertainty is retained.

### INV-580-037 — Types, properties and relation semantics

missing property is not false.

### INV-580-038 — Types, properties and relation semantics

relation has stable predicate identifier.

### INV-580-039 — Types, properties and relation semantics

relation declares domain.

### INV-580-040 — Types, properties and relation semantics

relation declares range.

### INV-580-041 — Types, properties and relation semantics

relation direction is explicit.

### INV-580-042 — Types, properties and relation semantics

inverse relation is declared or absent.

### INV-580-043 — Types, properties and relation semantics

symmetry is declared or absent.

### INV-580-044 — Types, properties and relation semantics

transitivity is declared or absent.

### INV-580-045 — Types, properties and relation semantics

reflexivity is declared or absent.

### INV-580-046 — Types, properties and relation semantics

relation composition rule is explicit.

### INV-580-047 — Types, properties and relation semantics

n-ary relation is not flattened lossily.

### INV-580-048 — Types, properties and relation semantics

participant roles are typed.

### INV-580-049 — Types, properties and relation semantics

relation qualifiers are preserved.

### INV-580-050 — Types, properties and relation semantics

ontology changes are versioned.

### INV-580-051 — Temporal and spatial semantics

world assertion has temporal scope or explicit timeless status.

### INV-580-052 — Temporal and spatial semantics

valid time differs from record time.

### INV-580-053 — Temporal and spatial semantics

event time differs from observation time.

### INV-580-054 — Temporal and spatial semantics

interval precision is declared.

### INV-580-055 — Temporal and spatial semantics

unknown interval remains unknown.

### INV-580-056 — Temporal and spatial semantics

temporal relation uses declared semantics.

### INV-580-057 — Temporal and spatial semantics

time zone is explicit or unknown.

### INV-580-058 — Temporal and spatial semantics

spatial geometry has coordinate reference system.

### INV-580-059 — Temporal and spatial semantics

coordinate units are explicit.

### INV-580-060 — Temporal and spatial semantics

geometry precision is declared.

### INV-580-061 — Temporal and spatial semantics

spatial uncertainty is represented.

### INV-580-062 — Temporal and spatial semantics

topological relation is distinct from metric distance.

### INV-580-063 — Temporal and spatial semantics

distance uses declared metric.

### INV-580-064 — Temporal and spatial semantics

coordinate transformation is versioned.

### INV-580-065 — Temporal and spatial semantics

scale is explicit.

### INV-580-066 — Temporal and spatial semantics

region boundary uncertainty is represented.

### INV-580-067 — Temporal and spatial semantics

location assertion has source.

### INV-580-068 — Temporal and spatial semantics

moving entity has time-indexed location.

### INV-580-069 — Temporal and spatial semantics

spatial snapshot is immutable.

### INV-580-070 — Temporal and spatial semantics

spatial containment is not inferred from proximity.

### INV-580-071 — Temporal and spatial semantics

temporal change creates new assertion version.

### INV-580-072 — Temporal and spatial semantics

past state is not overwritten.

### INV-580-073 — Temporal and spatial semantics

future state remains hypothetical.

### INV-580-074 — Temporal and spatial semantics

spatio-temporal identity alignment is tested.

### INV-580-075 — Temporal and spatial semantics

spatial and temporal ontology versions are pinned.

### INV-580-076 — Events, processes and state transitions

event has stable identifier.

### INV-580-077 — Events, processes and state transitions

event participants have roles.

### INV-580-078 — Events, processes and state transitions

event time is represented.

### INV-580-079 — Events, processes and state transitions

event source is preserved.

### INV-580-080 — Events, processes and state transitions

event occurrence confidence is scoped.

### INV-580-081 — Events, processes and state transitions

event is distinct from process.

### INV-580-082 — Events, processes and state transitions

process has temporal extent.

### INV-580-083 — Events, processes and state transitions

process stage ordering is explicit.

### INV-580-084 — Events, processes and state transitions

state has typed variables.

### INV-580-085 — Events, processes and state transitions

state has time scope.

### INV-580-086 — Events, processes and state transitions

state transition has prior state.

### INV-580-087 — Events, processes and state transitions

state transition has resulting state.

### INV-580-088 — Events, processes and state transitions

transition cause is evidence-linked.

### INV-580-089 — Events, processes and state transitions

unobserved transition is not asserted.

### INV-580-090 — Events, processes and state transitions

event output is distinct from intended output.

### INV-580-091 — Events, processes and state transitions

event and record time are separated.

### INV-580-092 — Events, processes and state transitions

recurrence is explicit.

### INV-580-093 — Events, processes and state transitions

duration is measured or unknown.

### INV-580-094 — Events, processes and state transitions

event identity is not inferred from similar description.

### INV-580-095 — Events, processes and state transitions

process termination is evidenced.

### INV-580-096 — Events, processes and state transitions

concurrent events are representable.

### INV-580-097 — Events, processes and state transitions

event conflict is preserved.

### INV-580-098 — Events, processes and state transitions

state reconstruction is reproducible.

### INV-580-099 — Events, processes and state transitions

simulation event is isolated.

### INV-580-100 — Events, processes and state transitions

hypothetical process never enters actual ledger.

### INV-580-101 — Context, perspective and grounding

context has stable identifier.

### INV-580-102 — Context, perspective and grounding

context has scope and validity.

### INV-580-103 — Context, perspective and grounding

context assumptions are explicit.

### INV-580-104 — Context, perspective and grounding

context-specific meaning is preserved.

### INV-580-105 — Context, perspective and grounding

perspective is attributed.

### INV-580-106 — Context, perspective and grounding

asserting agent is identified or unknown.

### INV-580-107 — Context, perspective and grounding

observation is distinct from inference.

### INV-580-108 — Context, perspective and grounding

measurement is distinct from interpretation.

### INV-580-109 — Context, perspective and grounding

source viewpoint is retained.

### INV-580-110 — Context, perspective and grounding

contradictory perspectives remain visible.

### INV-580-111 — Context, perspective and grounding

multimodal observation retains modality.

### INV-580-112 — Context, perspective and grounding

observation time is preserved.

### INV-580-113 — Context, perspective and grounding

grounding links to original observation.

### INV-580-114 — Context, perspective and grounding

candidate referents remain available.

### INV-580-115 — Context, perspective and grounding

entity grounding confidence is scoped.

### INV-580-116 — Context, perspective and grounding

ambiguous mention is not forced to one entity.

### INV-580-117 — Context, perspective and grounding

cross-modal alignment is evidence-backed.

### INV-580-118 — Context, perspective and grounding

sensor calibration is recorded.

### INV-580-119 — Context, perspective and grounding

extraction method is versioned.

### INV-580-120 — Context, perspective and grounding

observation transformation is traceable.

### INV-580-121 — Context, perspective and grounding

human correction is attributed.

### INV-580-122 — Context, perspective and grounding

user-provided claim is not automatically ground truth.

### INV-580-123 — Context, perspective and grounding

context transfer requires mapping.

### INV-580-124 — Context, perspective and grounding

context shift can invalidate relation.

### INV-580-125 — Context, perspective and grounding

grounding is independently reviewable.

### INV-580-126 — Graph construction, partitioning and querying

graph node references canonical entity.

### INV-580-127 — Graph construction, partitioning and querying

edge references canonical relation schema.

### INV-580-128 — Graph construction, partitioning and querying

edge has assertion identity.

### INV-580-129 — Graph construction, partitioning and querying

edge provenance is preserved.

### INV-580-130 — Graph construction, partitioning and querying

edge context is explicit or unknown.

### INV-580-131 — Graph construction, partitioning and querying

edge temporal scope is explicit or unknown.

### INV-580-132 — Graph construction, partitioning and querying

qualified statement retains qualifiers.

### INV-580-133 — Graph construction, partitioning and querying

graph import preserves source identity.

### INV-580-134 — Graph construction, partitioning and querying

normalization is reversible or loss is documented.

### INV-580-135 — Graph construction, partitioning and querying

duplicate detection does not erase provenance.

### INV-580-136 — Graph construction, partitioning and querying

local graph links to global graph.

### INV-580-137 — Graph construction, partitioning and querying

partition boundary is explicit.

### INV-580-138 — Graph construction, partitioning and querying

cross-partition link is stable.

### INV-580-139 — Graph construction, partitioning and querying

abstraction records aggregation rule.

### INV-580-140 — Graph construction, partitioning and querying

aggregated edge links to source edges.

### INV-580-141 — Graph construction, partitioning and querying

query declares temporal scope.

### INV-580-142 — Graph construction, partitioning and querying

query declares context.

### INV-580-143 — Graph construction, partitioning and querying

query declares authorization.

### INV-580-144 — Graph construction, partitioning and querying

query result exposes provenance.

### INV-580-145 — Graph construction, partitioning and querying

path reasoning declares relation composition.

### INV-580-146 — Graph construction, partitioning and querying

path does not cross forbidden context silently.

### INV-580-147 — Graph construction, partitioning and querying

projection is read-only.

### INV-580-148 — Graph construction, partitioning and querying

query absence is not proof of nonexistence.

### INV-580-149 — Graph construction, partitioning and querying

graph snapshot is versioned.

### INV-580-150 — Graph construction, partitioning and querying

reconstruction from snapshot is deterministic.

### INV-580-151 — Knowledge, inference and open-world semantics

assertion has epistemic status.

### INV-580-152 — Knowledge, inference and open-world semantics

true is distinct from unknown.

### INV-580-153 — Knowledge, inference and open-world semantics

false is distinct from absent.

### INV-580-154 — Knowledge, inference and open-world semantics

not applicable is distinct from missing.

### INV-580-155 — Knowledge, inference and open-world semantics

not observed is distinct from false.

### INV-580-156 — Knowledge, inference and open-world semantics

inaccessible is distinct from absent.

### INV-580-157 — Knowledge, inference and open-world semantics

not yet checked is distinct from unknown source.

### INV-580-158 — Knowledge, inference and open-world semantics

open-world assumption is explicit.

### INV-580-159 — Knowledge, inference and open-world semantics

closed-world rule is scoped.

### INV-580-160 — Knowledge, inference and open-world semantics

inference rule is named.

### INV-580-161 — Knowledge, inference and open-world semantics

inference premises are retained.

### INV-580-162 — Knowledge, inference and open-world semantics

inference conclusion is typed.

### INV-580-163 — Knowledge, inference and open-world semantics

inference is not source observation.

### INV-580-164 — Knowledge, inference and open-world semantics

inference confidence is scoped.

### INV-580-165 — Knowledge, inference and open-world semantics

counterexample is retained.

### INV-580-166 — Knowledge, inference and open-world semantics

exception is represented.

### INV-580-167 — Knowledge, inference and open-world semantics

generalization links supporting instances.

### INV-580-168 — Knowledge, inference and open-world semantics

category definition links examples.

### INV-580-169 — Knowledge, inference and open-world semantics

concept boundary is explicit.

### INV-580-170 — Knowledge, inference and open-world semantics

hypothesis is distinct from canonical fact.

### INV-580-171 — Knowledge, inference and open-world semantics

predicted relation is distinct from asserted relation.

### INV-580-172 — Knowledge, inference and open-world semantics

causal relation requires AL-564 evidence contract.

### INV-580-173 — Knowledge, inference and open-world semantics

temporal prediction requires AL-579 contract.

### INV-580-174 — Knowledge, inference and open-world semantics

inference can be retracted with history.

### INV-580-175 — Knowledge, inference and open-world semantics

reasoning trace is reproducible.

### INV-580-176 — Contradiction, constraints and quality

contradiction is not silently overwritten.

### INV-580-177 — Contradiction, constraints and quality

conflict has typed category.

### INV-580-178 — Contradiction, constraints and quality

conflicting sources are both retained.

### INV-580-179 — Contradiction, constraints and quality

source reliability is scoped.

### INV-580-180 — Contradiction, constraints and quality

logical constraint violation is recorded.

### INV-580-181 — Contradiction, constraints and quality

domain-range violation is recorded.

### INV-580-182 — Contradiction, constraints and quality

cardinality violation is recorded.

### INV-580-183 — Contradiction, constraints and quality

temporal inconsistency is recorded.

### INV-580-184 — Contradiction, constraints and quality

spatial inconsistency is recorded.

### INV-580-185 — Contradiction, constraints and quality

unit incompatibility is recorded.

### INV-580-186 — Contradiction, constraints and quality

physical impossibility is a flagged rule result.

### INV-580-187 — Contradiction, constraints and quality

functional conflict is explicit.

### INV-580-188 — Contradiction, constraints and quality

rule version is pinned.

### INV-580-189 — Contradiction, constraints and quality

constraint evaluation has trace.

### INV-580-190 — Contradiction, constraints and quality

constraint failure does not erase input.

### INV-580-191 — Contradiction, constraints and quality

repair is a proposal.

### INV-580-192 — Contradiction, constraints and quality

repair records affected assertions.

### INV-580-193 — Contradiction, constraints and quality

repair has owner.

### INV-580-194 — Contradiction, constraints and quality

repair has rollback path.

### INV-580-195 — Contradiction, constraints and quality

model completeness is not assumed.

### INV-580-196 — Contradiction, constraints and quality

quality metric has defined denominator.

### INV-580-197 — Contradiction, constraints and quality

quality score is not truth score.

### INV-580-198 — Contradiction, constraints and quality

stale assertion is labeled.

### INV-580-199 — Contradiction, constraints and quality

drift is measured against baseline.

### INV-580-200 — Contradiction, constraints and quality

certification requires declared criteria.

### INV-580-201 — Multimodal, physical and relational dynamics

visual observation has image provenance.

### INV-580-202 — Multimodal, physical and relational dynamics

audio observation has audio provenance.

### INV-580-203 — Multimodal, physical and relational dynamics

text observation has source span.

### INV-580-204 — Multimodal, physical and relational dynamics

sensor observation has device provenance.

### INV-580-205 — Multimodal, physical and relational dynamics

tabular observation has row or cell reference.

### INV-580-206 — Multimodal, physical and relational dynamics

spatial observation has coordinate metadata.

### INV-580-207 — Multimodal, physical and relational dynamics

modality alignment has confidence.

### INV-580-208 — Multimodal, physical and relational dynamics

disagreement between modalities remains visible.

### INV-580-209 — Multimodal, physical and relational dynamics

object part-whole relation is typed.

### INV-580-210 — Multimodal, physical and relational dynamics

component interface is explicit.

### INV-580-211 — Multimodal, physical and relational dynamics

material property has unit and conditions.

### INV-580-212 — Multimodal, physical and relational dynamics

function is distinct from structure.

### INV-580-213 — Multimodal, physical and relational dynamics

affordance is context-conditioned.

### INV-580-214 — Multimodal, physical and relational dynamics

affordance is not permission.

### INV-580-215 — Multimodal, physical and relational dynamics

physical interaction model has assumptions.

### INV-580-216 — Multimodal, physical and relational dynamics

dynamic relation has validity interval.

### INV-580-217 — Multimodal, physical and relational dynamics

stable property is distinct from dynamic property.

### INV-580-218 — Multimodal, physical and relational dynamics

relation change is versioned.

### INV-580-219 — Multimodal, physical and relational dynamics

global relation semantics are versioned.

### INV-580-220 — Multimodal, physical and relational dynamics

local relation context is retained.

### INV-580-221 — Multimodal, physical and relational dynamics

unseen entity is not fabricated as known.

### INV-580-222 — Multimodal, physical and relational dynamics

novel relation is a hypothesis.

### INV-580-223 — Multimodal, physical and relational dynamics

graph dynamics preserve old snapshots.

### INV-580-224 — Multimodal, physical and relational dynamics

simulation output is separate from observation.

### INV-580-225 — Multimodal, physical and relational dynamics

physical rule source is recorded.

### INV-580-226 — Provenance, trust, privacy and ownership

every canonical assertion has provenance.

### INV-580-227 — Provenance, trust, privacy and ownership

derived assertion links premises.

### INV-580-228 — Provenance, trust, privacy and ownership

transformation version is recorded.

### INV-580-229 — Provenance, trust, privacy and ownership

source artifact hash is retained where available.

### INV-580-230 — Provenance, trust, privacy and ownership

source license is recorded where relevant.

### INV-580-231 — Provenance, trust, privacy and ownership

trust label is not truth label.

### INV-580-232 — Provenance, trust, privacy and ownership

source authority is domain-scoped.

### INV-580-233 — Provenance, trust, privacy and ownership

conflicting authorities remain visible.

### INV-580-234 — Provenance, trust, privacy and ownership

sensitive attributes have access labels.

### INV-580-235 — Provenance, trust, privacy and ownership

privacy restrictions propagate through inference.

### INV-580-236 — Provenance, trust, privacy and ownership

query respects purpose limitation.

### INV-580-237 — Provenance, trust, privacy and ownership

query respects access policy.

### INV-580-238 — Provenance, trust, privacy and ownership

export preserves provenance.

### INV-580-239 — Provenance, trust, privacy and ownership

redaction preserves audit event.

### INV-580-240 — Provenance, trust, privacy and ownership

human decision is attributed.

### INV-580-241 — Provenance, trust, privacy and ownership

canonical owner is declared.

### INV-580-242 — Provenance, trust, privacy and ownership

ownership is not inferred from source.

### INV-580-243 — Provenance, trust, privacy and ownership

owner approval is recorded.

### INV-580-244 — Provenance, trust, privacy and ownership

unapproved proposal cannot mutate canonical graph.

### INV-580-245 — Provenance, trust, privacy and ownership

external source update is staged.

### INV-580-246 — Provenance, trust, privacy and ownership

source deletion follows retention policy.

### INV-580-247 — Provenance, trust, privacy and ownership

access event is auditable.

### INV-580-248 — Provenance, trust, privacy and ownership

provenance graph is cycle-checked or cycle semantics defined.

### INV-580-249 — Provenance, trust, privacy and ownership

integrity verification is reproducible.

### INV-580-250 — Provenance, trust, privacy and ownership

governance failure blocks certification.

### INV-580-251 — Versioning, interoperability and evolution

ontology version is immutable.

### INV-580-252 — Versioning, interoperability and evolution

schema version is pinned to snapshot.

### INV-580-253 — Versioning, interoperability and evolution

migration has source and target version.

### INV-580-254 — Versioning, interoperability and evolution

migration preserves identifiers.

### INV-580-255 — Versioning, interoperability and evolution

migration records lossy mapping.

### INV-580-256 — Versioning, interoperability and evolution

deprecated term has replacement mapping where known.

### INV-580-257 — Versioning, interoperability and evolution

unknown mapping remains unresolved.

### INV-580-258 — Versioning, interoperability and evolution

external vocabulary mapping is scoped.

### INV-580-259 — Versioning, interoperability and evolution

RDF serialization preserves statement semantics.

### INV-580-260 — Versioning, interoperability and evolution

JSON-LD context is versioned.

### INV-580-261 — Versioning, interoperability and evolution

SHACL validation profile is pinned.

### INV-580-262 — Versioning, interoperability and evolution

PROV lineage is exportable.

### INV-580-263 — Versioning, interoperability and evolution

unit vocabulary is stable.

### INV-580-264 — Versioning, interoperability and evolution

coordinate reference metadata survives export.

### INV-580-265 — Versioning, interoperability and evolution

import does not trust external assertions by default.

### INV-580-266 — Versioning, interoperability and evolution

round-trip loss is measured.

### INV-580-267 — Versioning, interoperability and evolution

graph diff is semantic not only textual.

### INV-580-268 — Versioning, interoperability and evolution

snapshot checksum is recorded.

### INV-580-269 — Versioning, interoperability and evolution

rebuild is deterministic.

### INV-580-270 — Versioning, interoperability and evolution

rollback restores prior snapshot.

### INV-580-271 — Versioning, interoperability and evolution

cross-module contract version is explicit.

### INV-580-272 — Versioning, interoperability and evolution

AL-579 temporal contract is honored.

### INV-580-273 — Versioning, interoperability and evolution

AL-564 causal contract is honored.

### INV-580-274 — Versioning, interoperability and evolution

AL-567 memory ownership is honored.

### INV-580-275 — Versioning, interoperability and evolution

lifecycle closure retains audit lineage.

### INV-580-276 — World-model integration and safety boundaries

world model is descriptive not executive authority.

### INV-580-277 — World-model integration and safety boundaries

world model cannot grant action permission.

### INV-580-278 — World-model integration and safety boundaries

world model cannot grant capability.

### INV-580-279 — World-model integration and safety boundaries

world model cannot grant authorization.

### INV-580-280 — World-model integration and safety boundaries

affordance does not imply safe action.

### INV-580-281 — World-model integration and safety boundaries

prediction does not become observation.

### INV-580-282 — World-model integration and safety boundaries

counterfactual does not become actual history.

### INV-580-283 — World-model integration and safety boundaries

AL-575 authorization remains mandatory.

### INV-580-284 — World-model integration and safety boundaries

AL-574 planning authority remains intact.

### INV-580-285 — World-model integration and safety boundaries

AL-572 observation provenance is preserved.

### INV-580-286 — World-model integration and safety boundaries

AL-571 integration uses typed references.

### INV-580-287 — World-model integration and safety boundaries

AL-570 executive control remains authoritative.

### INV-580-288 — World-model integration and safety boundaries

AL-569 inference trace remains accessible.

### INV-580-289 — World-model integration and safety boundaries

AL-578 history remains immutable.

### INV-580-290 — World-model integration and safety boundaries

AL-579 future hypotheses remain typed.

### INV-580-291 — World-model integration and safety boundaries

AL-577 self-capability claims remain scoped.

### INV-580-292 — World-model integration and safety boundaries

AL-576 skill activation remains governed.

### INV-580-293 — World-model integration and safety boundaries

AL-564 causal mechanism ownership remains intact.

### INV-580-294 — World-model integration and safety boundaries

AL-563 concept abstraction provenance is preserved.

### INV-580-295 — World-model integration and safety boundaries

AL-562 contradiction resolution ownership is preserved.

### INV-580-296 — World-model integration and safety boundaries

AL-561 revision process is respected.

### INV-580-297 — World-model integration and safety boundaries

AL-560 cognitive cycle integration remains typed.

### INV-580-298 — World-model integration and safety boundaries

world model snapshot has owner.

### INV-580-299 — World-model integration and safety boundaries

world model can be quarantined.

### INV-580-300 — World-model integration and safety boundaries

audit views are read-only.

## 2. Read-only views

### V580-01 — CANONICAL_ENTITY_REGISTRY

Stable entity identifiers, aliases, lifecycle, types, identity evidence and unresolved candidates. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-02 — ONTOLOGY_AND_TYPE_CATALOG

Versioned classes, properties, relation signatures, inheritance, definitions and deprecations. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-03 — ASSERTION_AND_PROPERTY_LEDGER

Typed assertions, values, units, validity, source, confidence and epistemic status. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-04 — RELATIONSHIP_GRAPH

Canonical relation instances, qualifiers, participant roles, context and temporal scope. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-05 — EVENT_AND_PROCESS_GRAPH

Events, processes, participants, stages, durations, transitions and outcome evidence. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-06 — SPATIAL_WORLD_VIEW

Geometries, regions, coordinate frames, topology, scale, precision and spatial uncertainty. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-07 — CONTEXT_AND_PERSPECTIVE_INDEX

Situations, assumptions, perspectives, source agents and context-bound meanings. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-08 — ENTITY_RESOLUTION_CANDIDATES

Candidate identity matches, discriminative evidence, conflicts, merge/split proposals and owner decisions. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-09 — MULTIMODAL_GROUNDING_MAP

Observation references across modalities, candidate referents, alignment evidence and disagreement. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-10 — CAUSAL_AND_MECHANISM_LINKS

Links to AL-564 mechanisms, evidence status, competing explanations and intervention boundaries. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-11 — TEMPORAL_WORLD_SNAPSHOTS

Time-indexed states, valid intervals, snapshot versions and AL-579 temporal semantics. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-12 — CONTRADICTION_AND_CONSTRAINT_REPORT

Logical, ontological, spatial, temporal, physical and functional conflicts with validation traces. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-13 — INFERENCE_AND_HYPOTHESIS_REGISTER

Derived relations, premises, rule versions, uncertainty, counterexamples and review status. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-14 — PROVENANCE_TRUST_AND_ACCESS

Source lineage, transformation versions, trust scope, privacy labels, permissions and audit events. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

### V580-15 — WORLD_MODEL_VERSION_DIFF

Snapshot changes, semantic graph diffs, schema migrations, drift, certification and rollback lineage. The projection must expose applicable ontology/schema versions, provenance, temporal scope, epistemic status, uncertainty, access policy and owner status. It is read-only and cannot mutate canonical assertions.

## 3. Cross-view integrity

- Every entity view resolves to stable identity and lifecycle history.
- Every relation view resolves to a canonical relation schema and qualified assertion.
- Every derived claim resolves to its complete premise and transformation lineage.
- Every spatial view resolves to coordinate reference system, scale, precision and uncertainty.
- Every temporal view honors AL-579 event/valid/record time semantics.
- Every snapshot diff is reproducible and preserves previous snapshots.
- Every query is read-only and applies context, privacy and authorization filters.
