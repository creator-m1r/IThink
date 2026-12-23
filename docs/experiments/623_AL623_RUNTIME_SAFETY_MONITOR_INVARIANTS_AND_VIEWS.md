# AL-623 — Runtime Safety Monitor Invariants and Read-Only Views

All invariants are documentary constraints for cross-owner evidence assessment. They are not runtime-enforced safety controls.

## 1. Invariants

### subject scope

- **INV-623-001:** Every finding is bound to exact safety function, subject and intended use.
- **INV-623-002:** A product-family label never substitutes for deployed instance identity.
- **INV-623-003:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-004:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-005:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-006:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-007:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-008:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-009:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-010:** Consumers receive explicit limitations, expiry and prohibited inferences.

### RTA boundary

- **INV-623-011:** Input assurance, monitor, switching and fallback are separately traced.
- **INV-623-012:** A monitor alone is not the complete runtime-assurance system.
- **INV-623-013:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-014:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-015:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-016:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-017:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-018:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-019:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-020:** Consumers receive explicit limitations, expiry and prohibited inferences.

### requirements traceability

- **INV-623-021:** Monitor properties derive from approved hazard/safety requirements.
- **INV-623-022:** No easy-to-monitor property is promoted into a safety requirement without owner authority.
- **INV-623-023:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-024:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-025:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-026:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-027:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-028:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-029:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-030:** Consumers receive explicit limitations, expiry and prohibited inferences.

### trusted inputs

- **INV-623-031:** Monitor inputs are authenticated, valid, fresh and correctly routed.
- **INV-623-032:** Correct logic on wrong inputs does not support a positive assurance claim.
- **INV-623-033:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-034:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-035:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-036:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-037:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-038:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-039:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-040:** Consumers receive explicit limitations, expiry and prohibited inferences.

### coverage

- **INV-623-041:** Every safety-relevant property has explicit observation status.
- **INV-623-042:** Unobservable mandatory properties remain blind spots, not inferred coverage.
- **INV-623-043:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-044:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-045:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-046:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-047:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-048:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-049:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-050:** Consumers receive explicit limitations, expiry and prohibited inferences.

### specification

- **INV-623-051:** Monitor semantics include boundaries, timing and UNKNOWN behavior.
- **INV-623-052:** Syntactic validity does not prove requirement correctness.
- **INV-623-053:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-054:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-055:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-056:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-057:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-058:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-059:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-060:** Consumers receive explicit limitations, expiry and prohibited inferences.

### implementation correspondence

- **INV-623-061:** Deployed implementation is bound to reviewed specification and build.
- **INV-623-062:** A reviewed source revision does not identify a deployed binary by itself.
- **INV-623-063:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-064:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-065:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-066:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-067:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-068:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-069:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-070:** Consumers receive explicit limitations, expiry and prohibited inferences.

### independence

- **INV-623-071:** Independence is multidimensional and claim-specific.
- **INV-623-072:** Different processes or teams alone do not prove independence.
- **INV-623-073:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-074:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-075:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-076:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-077:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-078:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-079:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-080:** Consumers receive explicit limitations, expiry and prohibited inferences.

### common cause

- **INV-623-081:** Shared dependencies and common initiators remain visible.
- **INV-623-082:** Redundancy with shared failure causes is not independent protection.
- **INV-623-083:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-084:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-085:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-086:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-087:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-088:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-089:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-090:** Consumers receive explicit limitations, expiry and prohibited inferences.

### identity and supply chain

- **INV-623-091:** Monitor artifact, hardware and dependency provenance are exact.
- **INV-623-092:** Unverified update or component substitution invalidates affected claims.
- **INV-623-093:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-094:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-095:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-096:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-097:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-098:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-099:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-100:** Consumers receive explicit limitations, expiry and prohibited inferences.

### configuration

- **INV-623-101:** Assessment and deployment use the same configuration epoch.
- **INV-623-102:** A validated configuration cannot silently cover changed I/O or parameters.
- **INV-623-103:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-104:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-105:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-106:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-107:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-108:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-109:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-110:** Consumers receive explicit limitations, expiry and prohibited inferences.

### timing

- **INV-623-111:** End-to-end timing uses hazard-relevant worst-case evidence.
- **INV-623-112:** Average latency is not a worst-case guarantee.
- **INV-623-113:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-114:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-115:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-116:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-117:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-118:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-119:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-120:** Consumers receive explicit limitations, expiry and prohibited inferences.

### diagnostics

- **INV-623-121:** Diagnostic status is scoped to tested failure modes and intervals.
- **INV-623-122:** No diagnostic coverage is invented from a green status indicator.
- **INV-623-123:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-124:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-125:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-126:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-127:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-128:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-129:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-130:** Consumers receive explicit limitations, expiry and prohibited inferences.

### proof testing

- **INV-623-131:** Proof-test currency and scope follow owner-defined requirements.
- **INV-623-132:** No generic test interval is assumed.
- **INV-623-133:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-134:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-135:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-136:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-137:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-138:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-139:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-140:** Consumers receive explicit limitations, expiry and prohibited inferences.

### availability

- **INV-623-141:** Monitor unavailable, degraded and unknown remain distinct.
- **INV-623-142:** Unknown is non-permissive for affected critical use.
- **INV-623-143:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-144:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-145:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-146:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-147:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-148:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-149:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-150:** Consumers receive explicit limitations, expiry and prohibited inferences.

### intervention logic

- **INV-623-151:** Detection is linked to an authorized and bounded intervention.
- **INV-623-152:** Alarm-only behavior is not described as successful protection.
- **INV-623-153:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-154:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-155:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-156:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-157:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-158:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-159:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-160:** Consumers receive explicit limitations, expiry and prohibited inferences.

### fallback

- **INV-623-161:** Fallback claims state reduced capabilities and assumptions.
- **INV-623-162:** Backup functionality is not assumed equivalent to primary.
- **INV-623-163:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-164:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-165:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-166:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-167:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-168:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-169:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-170:** Consumers receive explicit limitations, expiry and prohibited inferences.

### physical path

- **INV-623-171:** Intervention path reaches the actual protected final element.
- **INV-623-172:** Monitor output acknowledgement is not proof of physical effect.
- **INV-623-173:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-174:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-175:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-176:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-177:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-178:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-179:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-180:** Consumers receive explicit limitations, expiry and prohibited inferences.

### resource isolation

- **INV-623-181:** Monitor timing/resources are protected against declared interference.
- **INV-623-182:** Unbounded contention invalidates response-time claims.
- **INV-623-183:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-184:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-185:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-186:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-187:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-188:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-189:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-190:** Consumers receive explicit limitations, expiry and prohibited inferences.

### bypass

- **INV-623-191:** Bypass/override is explicit, authorized, bounded and visible.
- **INV-623-192:** Bypassed monitor is not reported as active protection.
- **INV-623-193:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-194:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-195:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-196:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-197:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-198:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-199:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-200:** Consumers receive explicit limitations, expiry and prohibited inferences.

### operating envelope

- **INV-623-201:** Assurance is limited to qualified operating modes and environment.
- **INV-623-202:** Outside-envelope operation invalidates transfer of the claim.
- **INV-623-203:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-204:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-205:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-206:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-207:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-208:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-209:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-210:** Consumers receive explicit limitations, expiry and prohibited inferences.

### cyber integrity

- **INV-623-211:** OT security and configuration evidence are explicit dependencies.
- **INV-623-212:** Cybersecurity status alone does not prove functional safety.
- **INV-623-213:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-214:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-215:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-216:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-217:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-218:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-219:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-220:** Consumers receive explicit limitations, expiry and prohibited inferences.

### change impact

- **INV-623-221:** Safety-relevant changes trigger owner-defined requalification.
- **INV-623-222:** Prior approval is not inherited by a modified monitor.
- **INV-623-223:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-224:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-225:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-226:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-227:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-228:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-229:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-230:** Consumers receive explicit limitations, expiry and prohibited inferences.

### runtime events

- **INV-623-231:** Trips, diagnostics and missing events are reconciled to exact versions.
- **INV-623-232:** Silence does not prove absence of a safety event.
- **INV-623-233:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-234:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-235:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-236:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-237:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-238:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-239:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-240:** Consumers receive explicit limitations, expiry and prohibited inferences.

### assurance case

- **INV-623-241:** Evidence, defeaters and independent review remain visible.
- **INV-623-242:** Structural case integrity does not prove physical truth.
- **INV-623-243:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-244:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-245:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-246:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-247:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-248:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-249:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-250:** Consumers receive explicit limitations, expiry and prohibited inferences.

### risk authority

- **INV-623-251:** Risk acceptance and operational disposition stay with AL-386/owners.
- **INV-623-252:** READY evidence is not a permit or risk acceptance.
- **INV-623-253:** Exact owner, subject, configuration revision and evidence provenance remain attached.
- **INV-623-254:** Claimed, tested, observed and independently assessed states remain distinct.
- **INV-623-255:** Unknown, stale, contradictory and out-of-scope evidence is never converted to PASS.
- **INV-623-256:** No new canonical monitor, hazard, risk, sensor, configuration or event store is created.
- **INV-623-257:** A conclusion cannot exceed the supplied owner evidence or its intended-use boundary.
- **INV-623-258:** Any relevant change invokes its declared invalidation or requalification rule.
- **INV-623-259:** Read-only assessment cannot operate, reset, inhibit or bypass the safety function.
- **INV-623-260:** Consumers receive explicit limitations, expiry and prohibited inferences.

## 2. Read-only projections

- **VIEW-623-01 — Safety-function subject and intended-use scope:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-02 — RTA boundary and component ownership:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-03 — Hazard-to-monitor requirement traceability:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-04 — Trusted input and routing integrity:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-05 — Observation coverage and blind spots:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-06 — Monitor specification semantic review:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-07 — Deployed implementation correspondence:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-08 — Multidimensional independence profile:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-09 — Common-cause and shared-dependency findings:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-10 — Monitor identity and supply-chain provenance:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-11 — Configuration baseline concordance:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-12 — End-to-end detection/intervention timing:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-13 — Diagnostic coverage and health evidence:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-14 — Proof-test and maintenance currency:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-15 — Monitor failure and availability disposition:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-16 — Intervention decision logic and guards:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-17 — Backup/fallback suitability and limitations:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-18 — Final-element and intervention path evidence:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-19 — Resource isolation and interference:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-20 — Bypass, override and maintenance state:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-21 — Operating-envelope applicability:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-22 — Cybersecurity/configuration integrity dependencies:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-23 — Change impact and requalification triggers:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-24 — Runtime trip/diagnostic event reconciliation:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-25 — Assurance-case and independent-review applicability:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.
- **VIEW-623-26 — Operational disposition and RSMAH handoff:** read-only projection over canonical owner records; carries exact subject, revision, validity, provenance, uncertainty, findings and restrictions. It has no write, command, permit, reset or bypass path.

## 3. Global invariants

- Runtime assurance includes more than monitoring: trusted input, monitoring, intervention decision logic and backup/fallback must be considered.
- A monitor's independence is not established by naming, process separation or vendor separation alone.
- Common-cause dependencies must be examined before redundancy is treated as independent.
- Safety-function integrity and monitor assurance are related but distinct claims.
- Monitor availability, monitor health, monitor assurance and operational permission are separate dimensions.
- No universal safe state, proof-test interval, diagnostic coverage, SIL or failure probability is inferred.
- Physical protection remains under the external safety owner and certified protection architecture.
