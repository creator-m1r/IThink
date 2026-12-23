# AL-622 — Decision-to-Effect Continuity Invariants and Read-Only Views

All invariants are normative documentary constraints, not runtime-enforced controls. IDs are unique within this stage.

## 1. Invariants

### decision binding

- **INV-622-001:** Every assessment pins exact decision identity and revision.
- **INV-622-002:** No proposed effect may exceed selected decision's declared scope.
- **INV-622-003:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-004:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-005:** No owner-native record is copied into a competing canonical store.
- **INV-622-006:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-007:** Any material revision change triggers declared revalidation rule.
- **INV-622-008:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-009:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-010:** Consumer handoff includes expiry, residual risk and prohibited inference.

### target identity

- **INV-622-011:** Target identity includes owner and namespace, not only display name.
- **INV-622-012:** A target alias change requires re-resolution before effect.
- **INV-622-013:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-014:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-015:** No owner-native record is copied into a competing canonical store.
- **INV-622-016:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-017:** Any material revision change triggers declared revalidation rule.
- **INV-622-018:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-019:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-020:** Consumer handoff includes expiry, residual risk and prohibited inference.

### precondition ownership

- **INV-622-021:** Each mandatory precondition has canonical owner and evidence contract.
- **INV-622-022:** Unknown owner semantics remain UNKNOWN, never inferred.
- **INV-622-023:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-024:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-025:** No owner-native record is copied into a competing canonical store.
- **INV-622-026:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-027:** Any material revision change triggers declared revalidation rule.
- **INV-622-028:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-029:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-030:** Consumer handoff includes expiry, residual risk and prohibited inference.

### version validators

- **INV-622-031:** A validator is scoped to its issuing owner and resource.
- **INV-622-032:** Opaque revisions are not numerically compared across owners.
- **INV-622-033:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-034:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-035:** No owner-native record is copied into a competing canonical store.
- **INV-622-036:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-037:** Any material revision change triggers declared revalidation rule.
- **INV-622-038:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-039:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-040:** Consumer handoff includes expiry, residual risk and prohibited inference.

### dependency vector

- **INV-622-041:** Every decision-critical mutable premise is represented or explicitly excluded.
- **INV-622-042:** Optional dependencies cannot silently become mandatory after approval.
- **INV-622-043:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-044:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-045:** No owner-native record is copied into a competing canonical store.
- **INV-622-046:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-047:** Any material revision change triggers declared revalidation rule.
- **INV-622-048:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-049:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-050:** Consumer handoff includes expiry, residual risk and prohibited inference.

### freshness

- **INV-622-051:** Freshness follows owner-declared temporal semantics.
- **INV-622-052:** Wall-clock proximity alone does not prove causal freshness.
- **INV-622-053:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-054:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-055:** No owner-native record is copied into a competing canonical store.
- **INV-622-056:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-057:** Any material revision change triggers declared revalidation rule.
- **INV-622-058:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-059:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-060:** Consumer handoff includes expiry, residual risk and prohibited inference.

### authorization

- **INV-622-061:** Authority is bound to principal, purpose, target, action and policy revision.
- **INV-622-062:** Revocation ordering must be preserved where owner supports it.
- **INV-622-063:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-064:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-065:** No owner-native record is copied into a competing canonical store.
- **INV-622-066:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-067:** Any material revision change triggers declared revalidation rule.
- **INV-622-068:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-069:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-070:** Consumer handoff includes expiry, residual risk and prohibited inference.

### consent

- **INV-622-071:** Consent scope and version are pinned independently from technical authorization.
- **INV-622-072:** Changed purpose or recipient cannot inherit old consent by similarity.
- **INV-622-073:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-074:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-075:** No owner-native record is copied into a competing canonical store.
- **INV-622-076:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-077:** Any material revision change triggers declared revalidation rule.
- **INV-622-078:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-079:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-080:** Consumer handoff includes expiry, residual risk and prohibited inference.

### plan conformance

- **INV-622-081:** Action parameters match selected plan/effect envelope.
- **INV-622-082:** Material plan drift requires redecision.
- **INV-622-083:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-084:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-085:** No owner-native record is copied into a competing canonical store.
- **INV-622-086:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-087:** Any material revision change triggers declared revalidation rule.
- **INV-622-088:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-089:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-090:** Consumer handoff includes expiry, residual risk and prohibited inference.

### executor identity

- **INV-622-091:** Runtime and skill identity match approved action contract.
- **INV-622-092:** Unknown executor version blocks protected effects.
- **INV-622-093:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-094:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-095:** No owner-native record is copied into a competing canonical store.
- **INV-622-096:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-097:** Any material revision change triggers declared revalidation rule.
- **INV-622-098:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-099:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-100:** Consumer handoff includes expiry, residual risk and prohibited inference.

### concurrency

- **INV-622-101:** Intervening changes are explicitly reconciled.
- **INV-622-102:** Timestamps alone do not prove absence of concurrent writes.
- **INV-622-103:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-104:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-105:** No owner-native record is copied into a competing canonical store.
- **INV-622-106:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-107:** Any material revision change triggers declared revalidation rule.
- **INV-622-108:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-109:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-110:** Consumer handoff includes expiry, residual risk and prohibited inference.

### conditional enforcement

- **INV-622-111:** Mandatory conditions are enforced by target at mutation boundary.
- **INV-622-112:** A client-side pre-check is never called atomic.
- **INV-622-113:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-114:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-115:** No owner-native record is copied into a competing canonical store.
- **INV-622-116:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-117:** Any material revision change triggers declared revalidation rule.
- **INV-622-118:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-119:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-120:** Consumer handoff includes expiry, residual risk and prohibited inference.

### authorization freshness

- **INV-622-121:** Authorization freshness is assessed through owner consistency semantics.
- **INV-622-122:** An old permission receipt is not presumed current.
- **INV-622-123:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-124:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-125:** No owner-native record is copied into a competing canonical store.
- **INV-622-126:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-127:** Any material revision change triggers declared revalidation rule.
- **INV-622-128:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-129:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-130:** Consumer handoff includes expiry, residual risk and prohibited inference.

### request binding

- **INV-622-131:** Every mandatory condition is represented in receiver contract.
- **INV-622-132:** Ignored or stripped conditions invalidate admissibility.
- **INV-622-133:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-134:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-135:** No owner-native record is copied into a competing canonical store.
- **INV-622-136:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-137:** Any material revision change triggers declared revalidation rule.
- **INV-622-138:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-139:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-140:** Consumer handoff includes expiry, residual risk and prohibited inference.

### atomicity

- **INV-622-141:** Atomicity is limited to documented transaction boundary.
- **INV-622-142:** Cross-owner operations are not assumed globally atomic.
- **INV-622-143:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-144:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-145:** No owner-native record is copied into a competing canonical store.
- **INV-622-146:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-147:** Any material revision change triggers declared revalidation rule.
- **INV-622-148:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-149:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-150:** Consumer handoff includes expiry, residual risk and prohibited inference.

### fencing

- **INV-622-151:** Fencing evidence is useful only when target enforces generations.
- **INV-622-152:** A lease without receiver-side stale-token rejection is insufficient.
- **INV-622-153:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-154:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-155:** No owner-native record is copied into a competing canonical store.
- **INV-622-156:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-157:** Any material revision change triggers declared revalidation rule.
- **INV-622-158:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-159:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-160:** Consumer handoff includes expiry, residual risk and prohibited inference.

### rollback

- **INV-622-161:** Authentic old artifacts are not automatically current.
- **INV-622-162:** Generation reset or rollback ambiguity blocks effect.
- **INV-622-163:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-164:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-165:** No owner-native record is copied into a competing canonical store.
- **INV-622-166:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-167:** Any material revision change triggers declared revalidation rule.
- **INV-622-168:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-169:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-170:** Consumer handoff includes expiry, residual risk and prohibited inference.

### physical safety

- **INV-622-171:** Physical interlocks remain authoritative.
- **INV-622-172:** Software approval cannot override emergency stop.
- **INV-622-173:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-174:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-175:** No owner-native record is copied into a competing canonical store.
- **INV-622-176:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-177:** Any material revision change triggers declared revalidation rule.
- **INV-622-178:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-179:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-180:** Consumer handoff includes expiry, residual risk and prohibited inference.

### environment

- **INV-622-181:** Environmental predicates use calibrated, scoped observations.
- **INV-622-182:** Simulation is never substituted for live safety observation.
- **INV-622-183:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-184:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-185:** No owner-native record is copied into a competing canonical store.
- **INV-622-186:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-187:** Any material revision change triggers declared revalidation rule.
- **INV-622-188:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-189:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-190:** Consumer handoff includes expiry, residual risk and prohibited inference.

### invalidation

- **INV-622-191:** Material premise changes invalidate or restrict prior decisions.
- **INV-622-192:** Unknown impact of critical drift triggers revalidation.
- **INV-622-193:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-194:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-195:** No owner-native record is copied into a competing canonical store.
- **INV-622-196:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-197:** Any material revision change triggers declared revalidation rule.
- **INV-622-198:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-199:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-200:** Consumer handoff includes expiry, residual risk and prohibited inference.

### CEAA

- **INV-622-201:** CEAA is a scoped evidence assessment, not an execution token.
- **INV-622-202:** CEAA cannot grant authority or guarantee target behavior.
- **INV-622-203:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-204:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-205:** No owner-native record is copied into a competing canonical store.
- **INV-622-206:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-207:** Any material revision change triggers declared revalidation rule.
- **INV-622-208:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-209:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-210:** Consumer handoff includes expiry, residual risk and prohibited inference.

### pre-effect check

- **INV-622-211:** Final revalidation is as close to effect as owner architecture permits.
- **INV-622-212:** Residual race windows are explicitly stated.
- **INV-622-213:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-214:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-215:** No owner-native record is copied into a competing canonical store.
- **INV-622-216:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-217:** Any material revision change triggers declared revalidation rule.
- **INV-622-218:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-219:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-220:** Consumer handoff includes expiry, residual risk and prohibited inference.

### rejection

- **INV-622-221:** Conditional rejection is preserved with exact owner semantics.
- **INV-622-222:** Failed predicates are never silently weakened.
- **INV-622-223:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-224:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-225:** No owner-native record is copied into a competing canonical store.
- **INV-622-226:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-227:** Any material revision change triggers declared revalidation rule.
- **INV-622-228:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-229:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-230:** Consumer handoff includes expiry, residual risk and prohibited inference.

### dispatch conformance

- **INV-622-231:** Dispatched semantics match approved effect envelope.
- **INV-622-232:** Syntactic similarity does not establish semantic identity.
- **INV-622-233:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-234:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-235:** No owner-native record is copied into a competing canonical store.
- **INV-622-236:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-237:** Any material revision change triggers declared revalidation rule.
- **INV-622-238:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-239:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-240:** Consumer handoff includes expiry, residual risk and prohibited inference.

### human review

- **INV-622-241:** High-consequence unresolved race exposure requires review or refusal.
- **INV-622-242:** Human review cannot override mandatory safety or policy.
- **INV-622-243:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-244:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-245:** No owner-native record is copied into a competing canonical store.
- **INV-622-246:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-247:** Any material revision change triggers declared revalidation rule.
- **INV-622-248:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-249:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-250:** Consumer handoff includes expiry, residual risk and prohibited inference.

### handoff

- **INV-622-251:** Consumers receive exact revisions, expiry and restrictions.
- **INV-622-252:** A stale handoff cannot be used after invalidation triggers.
- **INV-622-253:** Exact source, revision, scope and provenance remain attached to assessment.
- **INV-622-254:** Unknown, stale, incomparable and disputed states remain separate.
- **INV-622-255:** No owner-native record is copied into a competing canonical store.
- **INV-622-256:** A conclusion cannot exceed evidence and enforcement semantics supplied by its owner.
- **INV-622-257:** Any material revision change triggers declared revalidation rule.
- **INV-622-258:** Assessment is read-only and cannot execute, authorize or mutate target.
- **INV-622-259:** Failure preserves prior record and routes clarification to canonical owner.
- **INV-622-260:** Consumer handoff includes expiry, residual risk and prohibited inference.

## 2. Read-only projections

- **VIEW-622-01 — Decision/effect binding:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-02 — Target identity and owner namespace:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-03 — Precondition owner matrix:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-04 — Target validator scope and strength:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-05 — Decision-critical premise vector:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-06 — Observation freshness and expiry:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-07 — Authorization and policy revision continuity:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-08 — Consent and commitment applicability:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-09 — Plan/effect conformance:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-10 — Executor/runtime identity:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-11 — Concurrent/intervening mutation findings:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-12 — Target-side conditional capability:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-13 — Authorization consistency and revocation ordering:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-14 — Conditional request predicate coverage:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-15 — Multi-resource atomicity boundary:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-16 — Lease/reservation/fencing evidence:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-17 — Rollback and replay risk:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-18 — Physical interlock and safety envelope:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-19 — Environmental precondition state:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-20 — Decision invalidation matrix:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-21 — CEAA disposition and evidence ceiling:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-22 — Immediate pre-effect revalidation:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-23 — Conditional rejection and recovery routing:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-24 — Dispatch semantic conformance:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-25 — Human review and residual exposure:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.
- **VIEW-622-26 — Consumer handoff and assessment history:** read-only projection over canonical owner references; includes resource namespace, revision, freshness, provenance, uncertainty, applicable conditions and expiry. No write path, execution or authorization capability.

## 3. Global invariants

- Decision validity at deliberation time does not imply effect-time validity.
- Client-side check/use sequences are not represented as atomic.
- Mandatory preconditions must be enforced at target mutation boundary or residual race exposure explicitly accepted by canonical owner under policy.
- Authorization, consent, plan correctness, executor identity and physical safety remain separate dimensions.
- No global transaction, lock, lease, fencing or exactly-once guarantee is inferred.
- Material drift routes to revalidation, redecision, reauthorization, human review or block.
