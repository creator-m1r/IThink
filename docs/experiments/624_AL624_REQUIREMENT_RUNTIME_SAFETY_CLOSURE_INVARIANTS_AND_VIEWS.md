# AL-624 — Requirement-to-Runtime Safety Evidence Closure Invariants and Views

All invariants are documentary acceptance constraints for a read-only cross-owner assessment. They are not runtime-enforced safety controls.

## 1. Invariants

### subject scope

- **INV-624-001:** Every closure assessment is bound to one exact assurance case, system, intended use and deployment epoch.
- **INV-624-002:** No finding is transferred to a different system or environment by product-family similarity.
- **INV-624-003:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-004:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-005:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-006:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-007:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-008:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-009:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-010:** Any invalidation trigger is propagated to affected closure findings and consumers.

### canonical requirements

- **INV-624-011:** Requirement identity, text, revision and authority come from the canonical safety owner.
- **INV-624-012:** A generated matrix cannot create a normative requirement.
- **INV-624-013:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-014:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-015:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-016:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-017:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-018:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-019:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-020:** Any invalidation trigger is propagated to affected closure findings and consumers.

### atomic decomposition

- **INV-624-021:** Every mandatory conjunct, mode and path becomes an explicit atomic obligation.
- **INV-624-022:** A parent is never closed by one successful child when other children are mandatory.
- **INV-624-023:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-024:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-025:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-026:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-027:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-028:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-029:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-030:** Any invalidation trigger is propagated to affected closure findings and consumers.

### hazard and goal lineage

- **INV-624-031:** Each obligation retains its approved hazard and safety-goal ancestry.
- **INV-624-032:** No requirement is detached from its hazard basis.
- **INV-624-033:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-034:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-035:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-036:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-037:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-038:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-039:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-040:** Any invalidation trigger is propagated to affected closure findings and consumers.

### predicate semantics

- **INV-624-041:** Thresholds, units, timing, boundary and unknown semantics remain explicit.
- **INV-624-042:** Implementation convenience cannot silently rewrite requirement meaning.
- **INV-624-043:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-044:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-045:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-046:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-047:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-048:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-049:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-050:** Any invalidation trigger is propagated to affected closure findings and consumers.

### architecture allocation

- **INV-624-051:** Every obligation maps to a responsible architecture element and owner.
- **INV-624-052:** A generic component diagram is not deployment-specific allocation evidence.
- **INV-624-053:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-054:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-055:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-056:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-057:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-058:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-059:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-060:** Any invalidation trigger is propagated to affected closure findings and consumers.

### deployed configuration

- **INV-624-061:** Allocation is compared with the exact deployed configuration epoch.
- **INV-624-062:** A design allocation cannot be presumed deployed.
- **INV-624-063:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-064:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-065:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-066:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-067:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-068:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-069:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-070:** Any invalidation trigger is propagated to affected closure findings and consumers.

### runtime observability

- **INV-624-071:** Every required runtime property has explicit observation evidence or a declared blind spot.
- **INV-624-072:** A model variable is not an observation unless supported by a valid measurement path.
- **INV-624-073:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-074:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-075:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-076:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-077:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-078:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-079:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-080:** Any invalidation trigger is propagated to affected closure findings and consumers.

### monitor binding

- **INV-624-081:** Each observed predicate maps to the exact AL-623-assessed monitor instance.
- **INV-624-082:** Monitor assurance alone does not close the requirement chain.
- **INV-624-083:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-084:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-085:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-086:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-087:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-088:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-089:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-090:** Any invalidation trigger is propagated to affected closure findings and consumers.

### verdict semantics

- **INV-624-091:** Monitor verdict states preserve the approved predicate semantics.
- **INV-624-092:** UNKNOWN, STALE or FAULT cannot be coerced to compliant.
- **INV-624-093:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-094:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-095:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-096:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-097:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-098:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-099:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-100:** Any invalidation trigger is propagated to affected closure findings and consumers.

### supervisory action

- **INV-624-101:** Each relevant monitor verdict maps to an authorized supervisory response.
- **INV-624-102:** Detection without a defined response is not closure.
- **INV-624-103:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-104:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-105:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-106:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-107:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-108:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-109:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-110:** Any invalidation trigger is propagated to affected closure findings and consumers.

### fallback binding

- **INV-624-111:** Supervisory response maps to an owner-approved fallback or justified non-applicability.
- **INV-624-112:** A mode label is not proof of fallback execution.
- **INV-624-113:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-114:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-115:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-116:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-117:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-118:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-119:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-120:** Any invalidation trigger is propagated to affected closure findings and consumers.

### physical effect

- **INV-624-121:** Fallback links to actual physical/external protective effect evidence.
- **INV-624-122:** Acknowledgement is not physical effect.
- **INV-624-123:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-124:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-125:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-126:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-127:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-128:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-129:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-130:** Any invalidation trigger is propagated to affected closure findings and consumers.

### evidence artifact

- **INV-624-131:** Every atomic obligation has reviewable artifact references with required fields.
- **INV-624-132:** Artifact existence alone is not evidence validity.
- **INV-624-133:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-134:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-135:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-136:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-137:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-138:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-139:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-140:** Any invalidation trigger is propagated to affected closure findings and consumers.

### provenance and integrity

- **INV-624-141:** Evidence source, identity, integrity state and transformations are preserved.
- **INV-624-142:** No local cryptographic or provenance verification is invented.
- **INV-624-143:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-144:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-145:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-146:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-147:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-148:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-149:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-150:** Any invalidation trigger is propagated to affected closure findings and consumers.

### temporal order

- **INV-624-151:** All events retain source time, clock quality and ordering uncertainty.
- **INV-624-152:** Late evidence cannot prove a timely intervention.
- **INV-624-153:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-154:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-155:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-156:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-157:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-158:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-159:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-160:** Any invalidation trigger is propagated to affected closure findings and consumers.

### response deadline

- **INV-624-161:** Detection-to-effect timing is compared to approved hazard-derived limits.
- **INV-624-162:** Average timing cannot replace required worst-case evidence.
- **INV-624-163:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-164:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-165:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-166:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-167:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-168:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-169:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-170:** Any invalidation trigger is propagated to affected closure findings and consumers.

### mandatory multiplicity

- **INV-624-171:** All mandatory branches, modes and paths are assessed independently.
- **INV-624-172:** Existential success cannot hide a missing mandatory path.
- **INV-624-173:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-174:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-175:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-176:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-177:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-178:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-179:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-180:** Any invalidation trigger is propagated to affected closure findings and consumers.

### negative evidence

- **INV-624-181:** Failed, negative, partial, null and unknown outcomes remain visible.
- **INV-624-182:** No event log entry is not proof that no event occurred.
- **INV-624-183:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-184:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-185:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-186:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-187:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-188:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-189:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-190:** Any invalidation trigger is propagated to affected closure findings and consumers.

### physical hazard semantics

- **INV-624-191:** Physical violation and unrecovered exposure are separate predicates.
- **INV-624-192:** A safe-mode label cannot erase a physical violation.
- **INV-624-193:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-194:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-195:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-196:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-197:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-198:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-199:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-200:** Any invalidation trigger is propagated to affected closure findings and consumers.

### closure predicate

- **INV-624-201:** Closure requires every mandatory relation and evidence obligation.
- **INV-624-202:** No weighted average can mask a critical open relation.
- **INV-624-203:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-204:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-205:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-206:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-207:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-208:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-209:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-210:** Any invalidation trigger is propagated to affected closure findings and consumers.

### assurance case binding

- **INV-624-211:** Closure findings bind to exact AL-087 claim and case revisions.
- **INV-624-212:** Operational chain closure is not automatic claim acceptance.
- **INV-624-213:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-214:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-215:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-216:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-217:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-218:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-219:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-220:** Any invalidation trigger is propagated to affected closure findings and consumers.

### authority and disposition

- **INV-624-221:** Authority, risk acceptance, permits and closure are separate owner facts.
- **INV-624-222:** Closure does not authorize operation or accept risk.
- **INV-624-223:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-224:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-225:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-226:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-227:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-228:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-229:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-230:** Any invalidation trigger is propagated to affected closure findings and consumers.

### change invalidation

- **INV-624-231:** Material changes invalidate only affected chains under owner rules.
- **INV-624-232:** Old closure cannot silently transfer to a changed configuration.
- **INV-624-233:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-234:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-235:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-236:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-237:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-238:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-239:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-240:** Any invalidation trigger is propagated to affected closure findings and consumers.

### review reconstruction

- **INV-624-241:** Independent review can reconstruct each link from owner-native evidence.
- **INV-624-242:** The projection is not treated as source truth.
- **INV-624-243:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-244:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-245:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-246:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-247:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-248:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-249:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-250:** Any invalidation trigger is propagated to affected closure findings and consumers.

### publication and lifecycle

- **INV-624-251:** Published projections carry scope, expiry, gaps and invalidation triggers.
- **INV-624-252:** Stale projections remain unusable for current assurance.
- **INV-624-253:** Every finding retains exact canonical owner, subject and revision references.
- **INV-624-254:** Claimed, allocated, observed, executed, verified and independently reviewed states remain distinct.
- **INV-624-255:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes PASS.
- **INV-624-256:** All applicable operating modes and mandatory paths remain individually inspectable.
- **INV-624-257:** Evidence scope, temporal validity and configuration epoch are explicit.
- **INV-624-258:** The projection preserves native owner status and does not normalize away uncertainty.
- **INV-624-259:** No local component may write canonical owner records or change a safety requirement.
- **INV-624-260:** Any invalidation trigger is propagated to affected closure findings and consumers.

## 2. Read-only projections

- **VIEW-624-01 — Closure subject and intended-use boundary:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-02 — Canonical requirement anchor set:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-03 — Atomic closure obligation decomposition:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-04 — Hazard-to-safety-goal binding:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-05 — Requirement predicate semantics:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-06 — Requirement-to-architecture allocation:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-07 — Deployed allocation concordance:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-08 — Runtime observation coverage:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-09 — Exact monitor binding:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-10 — Monitor verdict semantic concordance:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-11 — Monitor-to-supervisory action binding:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-12 — Supervisory-to-fallback binding:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-13 — Fallback-to-physical-effect evidence:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-14 — Atomic requirement evidence bindings:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-15 — Evidence validity and provenance assessment:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-16 — Temporal closure trace:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-17 — Response deadline and exposure assessment:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-18 — Mandatory path/mode coverage:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-19 — Negative and inconclusive evidence:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-20 — Physical violation and recovery reconciliation:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-21 — Requirement-level closure disposition:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-22 — AL-087 assurance claim closure handoff:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-23 — Owner authority and operational applicability:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-24 — Closure invalidation and re-closure map:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-25 — Independent closure review dossier:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.
- **VIEW-624-26 — Published RRSECP lifecycle projection:** owner-native read-only projection; exact subject, relation endpoints, revisions, provenance, time, scope, uncertainty, closure state, open gaps and invalidation triggers. No write, command, permit, fallback, reset or authorization path.

## 3. Global closure invariants

- Each atomic closure obligation has one explicit originating requirement revision and owner-approved decomposition rationale.
- Every mandatory relation from hazard through evidence is present and semantically valid before closure.
- A parent requirement is closed only if all mandatory atomic children and required branches are closed.
- A monitor verdict, supervisory mode, fallback command, fallback acknowledgement, physical effect and physical recovery are distinct evidence states.
- A reviewable evidence artifact must identify the exact run/scenario, obligation, revisions, time, monitor state, supervisory response, fallback output and required effect/hazard evidence.
- A physical safety violation is not erased by entry into a degraded or nominal supervisory mode.
- Requirement closure is not assurance-case acceptance, risk acceptance, permit or operational authorization.
- No universal risk score, SIL/ASIL, PFD/PFH or physical safe state is inferred.
- AL-624 has no independent event store, evidence graph, safety-case database, requirement registry or runtime control loop.
