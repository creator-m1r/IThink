# AL-AR04-545 — Unified Workspace Validation Plan

**Статус:** design validation plan. Все сценарии NOT_STARTED; фактическое исполнение не заявляется.

Scenarios use controlled fixtures and mock consumers. They do not execute external actions or mutate canonical memory.

### EXP-545-001

- **Status:** NOT_STARTED
- **Purpose:** Publish a well-formed typed event with complete provenance.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-002

- **Status:** NOT_STARTED
- **Purpose:** Reject an event with an unknown schema version without silent parsing.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-003

- **Status:** NOT_STARTED
- **Purpose:** Preserve native domain representation through envelope normalization.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-004

- **Status:** NOT_STARTED
- **Purpose:** Preserve distinction between fact, hypothesis and inference.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-005

- **Status:** NOT_STARTED
- **Purpose:** Represent a partial result without marking it complete.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-006

- **Status:** NOT_STARTED
- **Purpose:** Represent unknown owner without assigning a guessed canonical owner.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-007

- **Status:** NOT_STARTED
- **Purpose:** Resolve two references to one canonical entity without creating a duplicate.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-008

- **Status:** NOT_STARTED
- **Purpose:** Keep two distinct entities separate despite similar labels.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-009

- **Status:** NOT_STARTED
- **Purpose:** Select globally relevant information using an explicit rationale.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-010

- **Status:** NOT_STARTED
- **Purpose:** Reject global broadcast of content outside recipient permissions.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-011

- **Status:** NOT_STARTED
- **Purpose:** Route sensitive information only to least-privilege consumers.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-012

- **Status:** NOT_STARTED
- **Purpose:** Verify that broadcast does not grant tool or external-action authority.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-013

- **Status:** NOT_STARTED
- **Purpose:** Distinguish delivered from acknowledged.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-014

- **Status:** NOT_STARTED
- **Purpose:** Distinguish acknowledged from processed.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-015

- **Status:** NOT_STARTED
- **Purpose:** Distinguish processed from accepted.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-016

- **Status:** NOT_STARTED
- **Purpose:** Record consumer rejection with reason and version.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-017

- **Status:** NOT_STARTED
- **Purpose:** Represent timeout without assuming producer failure.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-018

- **Status:** NOT_STARTED
- **Purpose:** Expire a broadcast after its validity window.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-019

- **Status:** NOT_STARTED
- **Purpose:** Invalidate a broadcast after canonical source version changes.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-020

- **Status:** NOT_STARTED
- **Purpose:** Revoke a downstream working view after access revocation.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-021

- **Status:** NOT_STARTED
- **Purpose:** Preserve source provenance after multi-stage transformation.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-022

- **Status:** NOT_STARTED
- **Purpose:** Keep untrusted input marked untrusted after aggregation.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-023

- **Status:** NOT_STARTED
- **Purpose:** Prevent speculative claim from acquiring verified status by broadcast.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-024

- **Status:** NOT_STARTED
- **Purpose:** Build task context from canonical references without copying whole registries.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-025

- **Status:** NOT_STARTED
- **Purpose:** Preserve user and task scope boundaries in a shared workspace.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-026

- **Status:** NOT_STARTED
- **Purpose:** Prevent cross-session context contamination.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-027

- **Status:** NOT_STARTED
- **Purpose:** Integrate local outputs from three specialized functions with distinct owners.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-028

- **Status:** NOT_STARTED
- **Purpose:** Keep parallel contributions separate until reconciliation completes.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-029

- **Status:** NOT_STARTED
- **Purpose:** Represent one contribution as blocked on a missing prerequisite.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-030

- **Status:** NOT_STARTED
- **Purpose:** Represent stale input as stale rather than silently current.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-031

- **Status:** NOT_STARTED
- **Purpose:** Detect conflict between two functional outputs and route to AL-544.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-032

- **Status:** NOT_STARTED
- **Purpose:** Preserve both conflicting outputs in the conflict view.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-033

- **Status:** NOT_STARTED
- **Purpose:** Keep evidence conflict distinct from schema conflict.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-034

- **Status:** NOT_STARTED
- **Purpose:** Reconcile event time and processing time when events arrive out of order.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-035

- **Status:** NOT_STARTED
- **Purpose:** Preserve causal ordering independent of arrival ordering.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-036

- **Status:** NOT_STARTED
- **Purpose:** Deduplicate replayed event while retaining audit trace.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-037

- **Status:** NOT_STARTED
- **Purpose:** Ensure idempotent reprocessing does not duplicate logical side effects.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-038

- **Status:** NOT_STARTED
- **Purpose:** Apply bounded queue policy during a burst of noncritical events.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-039

- **Status:** NOT_STARTED
- **Purpose:** Preserve configured delivery precedence for safety-critical event.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-040

- **Status:** NOT_STARTED
- **Purpose:** Apply backpressure without unbounded memory growth.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-041

- **Status:** NOT_STARTED
- **Purpose:** Defer low-priority event with expiry and audit metadata.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-042

- **Status:** NOT_STARTED
- **Purpose:** Detect consumer outage and declare degraded context completeness.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-043

- **Status:** NOT_STARTED
- **Purpose:** Prevent unavailable consumer output from being fabricated.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-044

- **Status:** NOT_STARTED
- **Purpose:** Recover a consumer and revalidate versions before resuming.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-045

- **Status:** NOT_STARTED
- **Purpose:** Create a snapshot with explicit consistency level and pending updates.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-046

- **Status:** NOT_STARTED
- **Purpose:** Reconstruct a snapshot from source events with matching lineage.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-047

- **Status:** NOT_STARTED
- **Purpose:** Detect reconstruction gaps caused by missing source events.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-048

- **Status:** NOT_STARTED
- **Purpose:** Ensure revoked content is not resurrected by snapshot rebuild.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-049

- **Status:** NOT_STARTED
- **Purpose:** Ensure canonical memory lifecycle remains owned by AL-538.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-050

- **Status:** NOT_STARTED
- **Purpose:** Ensure evidence provenance remains owned by AL-512/513.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-051

- **Status:** NOT_STARTED
- **Purpose:** Ensure reasoning artifacts remain owned by AL-540.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-052

- **Status:** NOT_STARTED
- **Purpose:** Ensure inquiry and experiment artifacts remain owned by AL-541.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-053

- **Status:** NOT_STARTED
- **Purpose:** Ensure goals remain owned by AL-542.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-054

- **Status:** NOT_STARTED
- **Purpose:** Ensure executive focus and handoff remain owned by AL-543.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-055

- **Status:** NOT_STARTED
- **Purpose:** Ensure error findings remain owned by AL-544.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-056

- **Status:** NOT_STARTED
- **Purpose:** Ensure learning governance remains owned by AL-528.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-057

- **Status:** NOT_STARTED
- **Purpose:** Preserve uncertainty representation owned by AL-535.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-058

- **Status:** NOT_STARTED
- **Purpose:** Perform interruption-safe handoff using AL-543 checkpoint references.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-059

- **Status:** NOT_STARTED
- **Purpose:** Revalidate checkpoint after a dependency version changes.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-060

- **Status:** NOT_STARTED
- **Purpose:** Detect an interface version incompatibility before consumer processing.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-061

- **Status:** NOT_STARTED
- **Purpose:** Apply a documented compatibility mapping without semantic loss.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-062

- **Status:** NOT_STARTED
- **Purpose:** Block an interface breaking change while required consumers remain active.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-063

- **Status:** NOT_STARTED
- **Purpose:** Detect a missing acknowledgement from a required consumer.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-064

- **Status:** NOT_STARTED
- **Purpose:** Measure end-to-end delivery and integration latency separately.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-065

- **Status:** NOT_STARTED
- **Purpose:** Measure provenance completeness across transformed events.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-066

- **Status:** NOT_STARTED
- **Purpose:** Detect a context-loss defect in an aggregation fixture.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-067

- **Status:** NOT_STARTED
- **Purpose:** Detect a false broadcast to an irrelevant consumer.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-068

- **Status:** NOT_STARTED
- **Purpose:** Detect a missed critical event in a controlled route fixture.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-069

- **Status:** NOT_STARTED
- **Purpose:** Verify that workspace eviction does not delete canonical memory.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-070

- **Status:** NOT_STARTED
- **Purpose:** Verify that workspace capacity is bounded under overload.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-071

- **Status:** NOT_STARTED
- **Purpose:** Verify that derived view does not become an alternative source of truth.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-072

- **Status:** NOT_STARTED
- **Purpose:** Verify that disagreement is not erased by global synthesis.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-073

- **Status:** NOT_STARTED
- **Purpose:** Verify that one consumer cannot appoint itself global arbiter.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-074

- **Status:** NOT_STARTED
- **Purpose:** Verify that global availability is not labeled consciousness.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-075

- **Status:** NOT_STARTED
- **Purpose:** Verify that neuroscience analogy is not asserted as implementation proof.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-076

- **Status:** NOT_STARTED
- **Purpose:** Verify that a local specialized function can process without full broadcast.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-077

- **Status:** NOT_STARTED
- **Purpose:** Verify that not all information is copied to all consumers.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-078

- **Status:** NOT_STARTED
- **Purpose:** Verify that one consumer's acknowledgement does not imply other consumers processed.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-079

- **Status:** NOT_STARTED
- **Purpose:** Verify that policy change invalidates affected routes.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-080

- **Status:** NOT_STARTED
- **Purpose:** Verify that access denial is audited without leaking protected content.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-081

- **Status:** NOT_STARTED
- **Purpose:** Verify that a workspace snapshot respects retention and deletion rules.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-082

- **Status:** NOT_STARTED
- **Purpose:** Verify end-to-end publish-select-route-consume-integrate-invalidate lineage.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

### EXP-545-083

- **Status:** NOT_STARTED
- **Purpose:** Verify all 84 scenarios remain NOT_STARTED.
- **Evidence:** event fixture, schema/version, provenance, routing decision, consumer trace and workspace snapshot.
- **Failure condition:** lost ownership, context leakage, hidden conflict, stale data use, unauthorized broadcast, fabricated consumer result or unreproducible lineage.

## Exit criteria

- One logical workspace contract with canonical ownership preserved.
- Selective broadcast, bounded capacity and access controls are explicit.
- Event identity, provenance, version, time and lifecycle are traceable.
- Workspace state is reconstructible as a derived view.
- No consciousness or runtime implementation claim is made.
- All scenarios remain NOT_STARTED until actually executed.

### EXP-545-084

- **Status:** NOT_STARTED
- **Purpose:** Verify that all workspace functions use one logical coordination contract while canonical ownership, local processing autonomy, provenance and policy boundaries remain intact across a multi-task integration fixture.
- **Evidence:** end-to-end event fixture, canonical owner references, task scopes, consumer traces, versioned snapshots, access decisions and audit lineage.
- **Failure condition:** creation of parallel ontology/memory/agent, cross-task contamination, hidden context loss, authority escalation or irreproducible reconstruction.
