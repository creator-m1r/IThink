# AL-625 — Runtime Assumption Validity Invariants and Read-only Projections

All invariants are documentary acceptance constraints for a read-only assessment. They are not runtime-enforced safety controls.

## 1. Invariants

### canonical assumption identity

- **INV-625-001:** Every assessment binds to one owner-native assumption ID and exact revision.
- **INV-625-002:** An inferred assumption remains a candidate and cannot silently become canonical.
- **INV-625-003:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-004:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-005:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-006:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-007:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-008:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-009:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-010:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### owner authority

- **INV-625-011:** The authority to define, justify, revise or retire an assumption is explicit.
- **INV-625-012:** A consumer cannot change a canonical assumption.
- **INV-625-013:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-014:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-015:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-016:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-017:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-018:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-019:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-020:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### atomic decomposition

- **INV-625-021:** Compound assumptions preserve all operators, quantifiers, exceptions and mandatory children.
- **INV-625-022:** A parent is not supported when a mandatory child is unknown or violated.
- **INV-625-023:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-024:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-025:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-026:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-027:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-028:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-029:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-030:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### domain classification

- **INV-625-031:** Assumptions may span environment, operation, system, human, process, model, data and lifecycle domains.
- **INV-625-032:** Classification does not prove validity.
- **INV-625-033:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-034:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-035:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-036:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-037:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-038:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-039:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-040:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### claim dependency

- **INV-625-041:** Every assumption is linked to the exact claims and decisions that rely on it.
- **INV-625-042:** No parallel claim graph is created.
- **INV-625-043:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-044:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-045:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-046:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-047:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-048:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-049:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-050:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### predicate semantics

- **INV-625-051:** The meaning of hold, fail and unknown is explicit and source-grounded.
- **INV-625-052:** No threshold or tolerance is invented.
- **INV-625-053:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-054:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-055:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-056:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-057:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-058:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-059:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-060:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### justification versus evidence

- **INV-625-061:** Original rationale and current observations remain distinct evidence classes.
- **INV-625-062:** A justification is not runtime confirmation.
- **INV-625-063:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-064:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-065:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-066:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-067:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-068:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-069:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-070:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### monitorability

- **INV-625-071:** Direct, inferred, periodic, weak and unmonitorable predicates are distinguished.
- **INV-625-072:** Unmonitorable never becomes PASS.
- **INV-625-073:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-074:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-075:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-076:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-077:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-078:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-079:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-080:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### observation binding

- **INV-625-081:** Every observed variable resolves to a canonical source, unit, timebase and transformation path.
- **INV-625-082:** A similarly named field is not sufficient.
- **INV-625-083:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-084:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-085:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-086:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-087:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-088:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-089:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-090:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### measurement fitness

- **INV-625-091:** Calibration, uncertainty, quality, missingness, saturation and provenance constrain interpretation.
- **INV-625-092:** A measurement is never presumed exact or complete.
- **INV-625-093:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-094:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-095:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-096:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-097:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-098:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-099:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-100:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### temporal validity

- **INV-625-101:** Every status has an explicit interval, horizon, expiry and temporal evaluation model.
- **INV-625-102:** Past evidence cannot prove current validity beyond its horizon.
- **INV-625-103:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-104:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-105:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-106:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-107:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-108:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-109:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-110:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### boundary semantics

- **INV-625-111:** Threshold equality, tolerance, persistence and hysteresis follow owner-approved semantics.
- **INV-625-112:** Boundaries are never tuned to force a positive status.
- **INV-625-113:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-114:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-115:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-116:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-117:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-118:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-119:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-120:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### evidence conflict

- **INV-625-121:** Conflicting source observations remain separately visible until resolved.
- **INV-625-122:** Majority vote and recency alone do not prove truth.
- **INV-625-123:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-124:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-125:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-126:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-127:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-128:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-129:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-130:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### validity states

- **INV-625-131:** Supported, at-risk, violated, unknown, stale, out-of-scope, conflicted and unmonitorable are distinct.
- **INV-625-132:** Unknown, stale and out-of-scope never collapse into supported.
- **INV-625-133:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-134:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-135:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-136:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-137:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-138:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-139:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-140:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### composition logic

- **INV-625-141:** Parent status follows explicit logical dependencies among atomic predicates.
- **INV-625-142:** Optimistic OR/AND shortcuts are prohibited.
- **INV-625-143:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-144:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-145:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-146:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-147:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-148:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-149:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-150:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### correlation and common cause

- **INV-625-151:** Shared sensors, clocks, suppliers, models, operators and pipelines remain explicit.
- **INV-625-152:** Correlated records are not counted as independent confirmation.
- **INV-625-153:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-154:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-155:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-156:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-157:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-158:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-159:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-160:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### observation failure separation

- **INV-625-161:** A failed observation channel is distinct from an actual assumption violation.
- **INV-625-162:** Loss of visibility never implies continued validity.
- **INV-625-163:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-164:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-165:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-166:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-167:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-168:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-169:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-170:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### uncertainty preservation

- **INV-625-171:** Condition, measurement, model, time, scope and inference uncertainty remain distinct.
- **INV-625-172:** No false precision or scalar confidence masking.
- **INV-625-173:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-174:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-175:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-176:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-177:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-178:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-179:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-180:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### impact propagation

- **INV-625-181:** Affected claims, requirements, evidence and decisions are traced through canonical dependencies.
- **INV-625-182:** AL-625 does not directly rewrite claim or requirement status.
- **INV-625-183:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-184:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-185:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-186:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-187:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-188:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-189:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-190:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### owner review routing

- **INV-625-191:** Each non-positive status routes to a competent responsible owner.
- **INV-625-192:** No autonomous physical or organizational action is issued.
- **INV-625-193:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-194:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-195:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-196:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-197:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-198:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-199:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-200:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### history and provenance

- **INV-625-201:** Every status transition preserves source, time, version and reason.
- **INV-625-202:** Historical states cannot be rewritten retrospectively.
- **INV-625-203:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-204:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-205:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-206:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-207:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-208:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-209:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-210:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### monitoring coverage

- **INV-625-211:** Sampling, latency and blind spots are evaluated against owner-defined needs.
- **INV-625-212:** Periodic monitoring is never described as continuous.
- **INV-625-213:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-214:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-215:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-216:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-217:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-218:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-219:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-220:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### context reconciliation

- **INV-625-221:** Current operating conditions are assessed against predicate-level declared scope.
- **INV-625-222:** A broad environment label cannot substitute for measured context.
- **INV-625-223:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-224:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-225:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-226:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-227:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-228:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-229:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-230:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### design-operation divergence

- **INV-625-231:** Generic design assumptions and operational evidence are compared with population and exposure limits.
- **INV-625-232:** Observed samples do not automatically replace design models.
- **INV-625-233:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-234:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-235:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-236:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-237:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-238:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-239:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-240:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### blind spots and rare events

- **INV-625-241:** Low detection power and insufficient exposure remain explicit limitations.
- **INV-625-242:** No observed violation is not proof of no violation.
- **INV-625-243:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-244:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-245:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-246:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-247:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-248:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-249:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-250:** Every invalidation trigger is propagated to affected dependent claims and consumers.

### change and revalidation

- **INV-625-251:** Changes, incidents, maintenance and context transitions trigger owner-defined reassessment.
- **INV-625-252:** No previous status survives a material trigger by default.
- **INV-625-253:** Every finding retains exact canonical owner, subject, revision and source anchors.
- **INV-625-254:** Assumption, justification, evidence, observation, inference and owner judgment remain distinct.
- **INV-625-255:** Missing, stale, contradictory, inaccessible and unknown evidence never becomes SUPPORTED_WITHIN_SCOPE.
- **INV-625-256:** Scope, time interval, configuration epoch and intended use are explicit.
- **INV-625-257:** All mandatory atomic predicates and temporal intervals remain individually inspectable.
- **INV-625-258:** Uncertainty, blind spots, dependence groups and provenance are preserved.
- **INV-625-259:** No local component may write canonical owner records or issue system/physical commands.
- **INV-625-260:** Every invalidation trigger is propagated to affected dependent claims and consumers.


## 2. Read-only projections

- **VIEW-625-01 — Canonical assumption source inventory:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-02 — Owner identity and revision anchor:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-03 — Atomic assumption decomposition:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-04 — Assumption domain and lifecycle profile:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-05 — Assumption-to-claim dependency binding:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-06 — Atomic predicate contract:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-07 — Original justification and evidence basis:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-08 — Assumption monitorability assessment:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-09 — Predicate-to-observation binding:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-10 — Observation fitness and uncertainty:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-11 — Temporal validity and evaluation horizon:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-12 — Boundary and persistence semantics:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-13 — Contradictory evidence set:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-14 — Current assumption validity state:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-15 — Compound assumption composition:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-16 — Correlation and common-cause profile:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-17 — Assumption versus observation failure:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-18 — Uncertainty decomposition profile:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-19 — Assumption loss impact map:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-20 — Competent owner review routing:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-21 — Append-only validity history reference:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-22 — Monitoring coverage and cadence:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-23 — Operational context reconciliation:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-24 — Design-to-operation assumption drift:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-25 — Blind-spot and rare-event limitation:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.
- **VIEW-625-26 — Published runtime assumption validity handoff:** canonical source anchors, subject, revisions, predicate status, evidence/observation references, temporal scope, uncertainty, conflict, dependency impact, owner routing, expiry and invalidation triggers. Read-only; no command or owner-record mutation.

## 3. Global invariants

- A canonical assumption is never rewritten by its assessment.
- An implicit assumption is a candidate until a competent owner confirms it.
- A positive status means supported only for the exact declared scope and interval.
- Unmonitorable assumptions remain visible with alternative evidence and explicit residual limitations.
- Observation failure and condition failure are distinct.
- A parent compound assumption is supported only when all mandatory children are supported.
- Evidence provenance, source dependence and time validity are mandatory assessment dimensions.
- A status finding is not a safety certificate, permit, risk acceptance or operational authorization.
- AL-625 does not create a second assumption registry, event ledger, dependency graph, telemetry system, monitor, evidence store or memory.
