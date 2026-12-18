# AL-AR04 — Deterministic Trust-Key Lifecycle Event Validation and Replay Specification

**Идентификатор:** AL-AR04-IDV-TR04  
**Версия:** 1.0.0  
**Дата:** 2026-12-18  
**Статус:** PARTIALLY IMPLEMENTED — LC-01–LC-06 IMPLEMENTED; FULL WORKFLOW VERIFIED ON COMMIT `2d896cf23529143db30bceb3063847916ba7cb68`; LATEST DOCUMENTATION-ONLY VALIDATION PENDING  
**Prerequisites:** TR-01 snapshot codec, TR-02 root signature verifier, TR-03 authenticated snapshot-chain validator  
**Нормативное правило:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Purpose

TR-04 defines deterministic validation and replay of the append-only lifecycle events associated with checkpoint-signing public keys.

TR-01 validates event record shape and digest inclusion. TR-02 authenticates each snapshot. TR-03 proves that the supplied snapshots form one ordered, root-authenticated, append-only chain. None of those components proves that a sequence of lifecycle events describes a legal key-state history.

TR-04 adds that missing semantic layer. It MUST:
- consume a complete chain accepted by TR-03, or independently re-run TR-03;
- preserve the complete event history;
- validate every event against the prior state of the referenced key;
- reject impossible or contradictory transitions;
- calculate operational key-state intervals;
- calculate compromise evidence as a separate security overlay;
- retain distinctions between event publication time, claimed effective time, and compromise-boundary evidence;
- return deterministic per-key histories and diagnostics;
- never mutate snapshots or automatically repair an event sequence.

A lifecycle replay result is not a trusted timestamp and does not by itself determine whether a particular checkpoint signature is historically acceptable. That decision belongs to TR-05.

## 2. Scope and non-goals

### 2.1 In scope

- Event schema extensions for event-specific evidence.
- Registration and activation semantics.
- Suspension and reactivation semantics.
- Revocation, expiry, and replacement semantics.
- Compromise declaration and clearance semantics.
- Supersession references.
- Append-order and timestamp consistency.
- Per-key operational state timeline.
- Per-key compromise timeline.
- Deterministic state reduction.
- Error diagnostics and replay provenance.
- Historical state queries by claimed time and registry sequence.

### 2.2 Explicit non-goals

TR-04 does not:
- authenticate snapshot signatures itself when a TR-03 report is supplied;
- establish trust-anchor bootstrap correctness;
- establish trusted wall-clock time;
- prove that operator evidence references are true;
- access private keys;
- sign or create registry snapshots;
- change or repair event records;
- decide historical checkpoint-signature acceptance;
- decide the retroactive effect of a compromise without the explicit policy fields;
- synchronize with a network service;
- create a consensus or voting protocol.

## 3. Input contract and provenance

The primary input is a successful TR-03 chain-validation report plus the exact signed snapshots that produced it.

The replay component MUST NOT accept an arbitrary boolean such as `chain_verified=true` as proof. It must either:
1. receive the original chain and independently execute TR-03; or
2. receive an immutable, content-bound TR-03 report whose head digest, genesis digest, snapshot count, and per-snapshot digests match the supplied snapshots, with the report itself retained as evidence.

The initial implementation SHOULD choose option 1 to avoid trusting caller-created status booleans.

The replay MUST retain:
- registry ID;
- policy ID;
- genesis digest;
- head digest;
- head sequence;
- snapshot count;
- event count;
- event IDs in replay order;
- exact source snapshot sequence for each event;
- per-event validation outcome;
- resulting state timeline per key.

## 4. Event log ordering and temporal model

Three time concepts MUST remain distinct:

1. `recorded_at`: publisher claim about when the event was entered into the append-only registry;
2. `effective_at`: publisher claim about when the operational state transition takes effect;
3. event-specific compromise boundary: evidence claim about when a private key may have become compromised.

These timestamps are not trusted time assertions. They are authenticated claims once included in a root-signed snapshot.

### 4.1 Append order

The event array order across the authenticated snapshot chain is authoritative registry publication order.

The reducer MUST NOT sort events by timestamps. Sorting could silently rewrite the signed append-only history and change the interpretation of supersession references.

### 4.2 Recorded-time monotonicity

For the initial policy version, `recorded_at` MUST be nondecreasing across the complete event log when parsed as an instant and normalized to UTC.

An event whose `recorded_at` precedes the prior appended event's `recorded_at` MUST be rejected unless a future explicitly versioned correction protocol is introduced.

### 4.3 Effective-time monotonicity

For ordinary operational transitions on a single key, `effective_at` MUST NOT precede that key's prior ordinary operational transition.

Compromise evidence is an overlay and may identify a suspected boundary earlier than the declaration event's `effective_at`. That earlier boundary MUST be represented in event-specific evidence fields and MUST NOT be substituted for the declaration's publication/effective timestamp.

### 4.4 Time parsing

Timestamps MUST use explicit timezone notation and valid calendar dates. Comparisons MUST use parsed instants normalized to UTC, not lexicographic comparison of original strings.

The original timestamp strings MUST be preserved in the report. Normalization is for comparison only and MUST NOT rewrite source evidence.

## 5. Key identity and registration

Each key ID identifies one immutable tuple:
- algorithm;
- exact public-key bytes;
- public-key fingerprint;
- purpose.

TR-01 validates the tuple's encoding and fingerprint. TR-03 ensures that the tuple cannot be changed or removed in later snapshots.

Exactly one `KEY_REGISTERED` event MUST exist for every key record. The registration event MUST:
- reference that exact key ID;
- be the first event for that key;
- have `introduced_in_sequence` equal to the key record's `introduced_in_sequence`;
- not supersede another event.

A key MUST NOT be used in any other lifecycle event before its registration event appears in append order.

A key record without a registration event is invalid. A registration event without a corresponding key record is invalid.

Initial operational state after valid registration is `REGISTERED`, not `ACTIVE`.

## 6. Operational state machine

Operational state is independent from compromise state. A key may be operationally ACTIVE while a compromise declaration exists; TR-05 decides whether a signature can be accepted in that situation.

States:
- `UNREGISTERED`
- `REGISTERED`
- `ACTIVE`
- `SUSPENDED`
- `REVOKED`
- `EXPIRED`
- `REPLACED`

Terminal operational states:
- `REVOKED`
- `EXPIRED`
- `REPLACED`

### 6.1 Allowed operational transitions

| Event | Required prior state | Resulting state |
|---|---|---|
| `KEY_REGISTERED` | UNREGISTERED | REGISTERED |
| `KEY_ACTIVATED` | REGISTERED | ACTIVE |
| `KEY_SUSPENDED` | ACTIVE | SUSPENDED |
| `KEY_REACTIVATED` | SUSPENDED | ACTIVE |
| `KEY_REVOKED` | REGISTERED, ACTIVE, or SUSPENDED | REVOKED |
| `KEY_EXPIRED` | ACTIVE or SUSPENDED | EXPIRED |
| `KEY_REPLACED` | ACTIVE or SUSPENDED | REPLACED |

No operational transition is permitted out of REVOKED, EXPIRED, or REPLACED.

A key MUST NOT be activated merely because it was registered. An explicit activation event is required.

### 6.2 Suspension and reactivation

A `KEY_REACTIVATED` event MUST:
- occur only when current operational state is SUSPENDED;
- set `supersedes_event_id` to the most recent unresolved `KEY_SUSPENDED` event for that key;
- have an `effective_at` later than the referenced suspension event;
- retain the original suspension event unchanged.

Reactivation closes the suspension interval. It does not erase it.

### 6.3 Revocation

A `KEY_REVOKED` event is terminal for operational use.

The event MUST NOT delete or overwrite prior activation/suspension intervals. A later correction to an erroneous revocation requires a separately specified governance protocol; the initial TR-04 implementation MUST NOT permit reactivation after revocation.

### 6.4 Expiry

A `KEY_EXPIRED` event is terminal.

Expiry is not synonymous with compromise. It does not by itself imply that signatures produced during a previously valid activation interval were forged or invalid.

### 6.5 Replacement

A `KEY_REPLACED` event MUST contain an `event_data` object with:
- `replacement_key_id`: exact different key ID;
- `replacement_reason`: non-empty allowlisted reason code.

The replacement key MUST already have a valid `KEY_REGISTERED` event earlier in append order.

The replacement key record SHOULD contain `replaces_key_id` matching the old key ID. If this field is present and does not match, replay MUST reject the transition.

Replacement does not transfer the old key's history, activation intervals, compromise declarations, or signatures to the new key.

## 7. Compromise security overlay

Compromise events do not directly rewrite operational state. They create a separate security timeline that TR-05 uses when evaluating checkpoint signatures.

### 7.1 KEY_COMPROMISE_DECLARED event data

A `KEY_COMPROMISE_DECLARED` event MUST contain `event_data` with:

- `compromise_classification`: one of `CONFIRMED`, `SUSPECTED`, `POTENTIAL`;
- `boundary_status`: one of `KNOWN`, `BOUNDED`, `UNKNOWN`;
- `earliest_known_compromise_at`: required timestamp for KNOWN and BOUNDED;
- `latest_known_compromise_at`: null for KNOWN, required timestamp for BOUNDED, null for UNKNOWN;
- `retroactivity_policy`: one of `REJECT_FROM_EARLIEST_BOUNDARY`, `INDETERMINATE_WITHIN_BOUND`, `INDETERMINATE_ALL_UNPROVEN_HISTORY`, `REJECT_ALL_HISTORY`;
- `evidence_status`: one of `VERIFIED`, `UNVERIFIED`, `CONFLICTING`;
- `reviewer_id`: non-empty reviewer reference.

Boundary consistency:
- KNOWN: earliest boundary required; latest boundary null.
- BOUNDED: both boundaries required; earliest MUST NOT be later than latest.
- UNKNOWN: both boundary fields null; policy MUST be INDETERMINATE_ALL_UNPROVEN_HISTORY or REJECT_ALL_HISTORY.

A compromise declaration MUST include at least one evidence reference. An event with CONFLICTING evidence MUST NOT be silently treated as VERIFIED.

### 7.2 Multiple compromise declarations

At most one unresolved compromise declaration may exist for a key at a time.

A second declaration MUST either:
- explicitly supersede the prior unresolved declaration with a new event and rationale; or
- be rejected as a duplicate unresolved compromise state.

The prior declaration remains part of history.

### 7.3 KEY_COMPROMISE_CLEARED event

A `KEY_COMPROMISE_CLEARED` event MUST:
- reference the exact unresolved compromise declaration in `supersedes_event_id`;
- include `event_data.clearance_basis`;
- include at least one evidence reference;
- not delete or rewrite the declaration.

Clearing a compromise declaration closes its current administrative uncertainty interval. It MUST NOT automatically reactivate the operational key, erase historical compromise boundaries, or prove that prior signatures were safe.

A key in SUSPENDED state remains SUSPENDED after compromise clearance until an explicit valid `KEY_REACTIVATED` event occurs.

### 7.4 Unknown compromise boundary

When boundary status is UNKNOWN, the reducer MUST preserve that fact. It MUST NOT infer a compromise time from:
- event `effective_at`;
- event `recorded_at`;
- snapshot `created_at`;
- current wall-clock time;
- the first observed invalid signature.

TR-05 applies the declared policy and may return an indeterminate historical result.

## 8. Supersession semantics

`supersedes_event_id` is a typed causal link, not a generic "latest event wins" mechanism.

Allowed use in TR-04:
- KEY_REACTIVATED supersedes the exact unresolved suspension event it closes;
- KEY_COMPROMISE_CLEARED supersedes the exact unresolved compromise declaration it closes;
- a compromise declaration may supersede an earlier unresolved declaration only when a policy-approved correction path is explicitly defined.

The referenced event MUST:
- exist earlier in append order;
- belong to the same key;
- have an event type compatible with the new event;
- not already be superseded by another accepted event, unless the event-specific rule explicitly permits a correction chain.

Forward references, cross-key references, self references, and dangling references MUST be rejected.

## 9. Deterministic replay output

For each key, the reducer MUST return:

- immutable key identity fields;
- registration event ID and sequence;
- final operational state;
- ordered operational transition list;
- active intervals;
- suspended intervals;
- terminal transition, if any;
- compromise declaration history;
- unresolved compromise declaration, if any;
- compromise-boundary classification;
- evidence references;
- replay diagnostics;
- exact source event IDs and snapshot sequences.

A global report MUST include:
- registry ID and policy ID;
- genesis and head digests;
- chain head sequence;
- number of keys;
- number of events;
- number of accepted operational transitions;
- number of compromise declarations;
- number of unresolved compromise states;
- status for every key;
- overall replay status.

Suggested statuses:
- `IDENTITY_TRUST_LIFECYCLE_REPLAY_VERIFIED`
- `IDENTITY_TRUST_LIFECYCLE_REPLAY_REJECTED`
- `IDENTITY_TRUST_LIFECYCLE_REPLAY_INDETERMINATE`

A structurally and semantically valid event history may still be epistemically indeterminate because a compromise boundary is unknown or evidence is conflicting. This MUST NOT be collapsed into ordinary success.

## 10. Historical query interface for TR-05

TR-04 SHOULD expose a pure query operation over its immutable replay result:

`stateAt(key_id, claimed_time, registry_sequence)`

It MUST return:
- operational state at the claimed instant under the selected registry sequence;
- whether a compromise declaration was known by that registry sequence;
- the compromise boundary classification;
- the applicable retroactivity policy;
- unresolved uncertainty;
- source event IDs supporting the result.

The query MUST distinguish:
- what the registry contained at the selected sequence;
- what the event claims was effective at the selected time.

It MUST NOT represent a publisher timestamp as trusted time.

## 11. Diagnostics

The initial implementation SHOULD reserve:

- `IDV-LC-001`: malformed lifecycle input or missing field;
- `IDV-LC-002`: event references unknown key;
- `IDV-LC-003`: key has no registration event;
- `IDV-LC-004`: duplicate or non-first registration;
- `IDV-LC-005`: invalid operational state transition;
- `IDV-LC-006`: event recorded_at order regresses;
- `IDV-LC-007`: ordinary effective_at order regresses;
- `IDV-LC-008`: invalid or dangling supersession reference;
- `IDV-LC-009`: supersession references another key or incompatible event;
- `IDV-LC-010`: terminal key state receives later operational transition;
- `IDV-LC-011`: malformed replacement event data;
- `IDV-LC-012`: replacement key is not registered earlier;
- `IDV-LC-013`: malformed compromise declaration;
- `IDV-LC-014`: invalid compromise boundary or retroactivity policy;
- `IDV-LC-015`: duplicate unresolved compromise declaration;
- `IDV-LC-016`: compromise clearance does not reference unresolved declaration;
- `IDV-LC-017`: malformed timestamp or impossible calendar date;
- `IDV-LC-018`: unsupported lifecycle policy version;
- `IDV-LC-019`: source chain is not authenticated by TR-03;
- `IDV-LC-020`: conflicting evidence or unresolved semantic ambiguity.

Diagnostics MUST include severity, stable code, event ID, key ID, source snapshot sequence, and explanation where available. They MUST NOT expose private key material.

## 12. Required tests

The implementation MUST include tests for:

1. registration-only key remains REGISTERED;
2. activation without registration rejected;
3. duplicate registration rejected;
4. valid registration and activation;
5. suspension from ACTIVE;
6. suspension from REGISTERED rejected;
7. reactivation with exact suspension supersession;
8. reactivation without supersession rejected;
9. reactivation referencing another key rejected;
10. reactivation after terminal revocation rejected;
11. revocation from REGISTERED;
12. revocation from ACTIVE;
13. expiry from ACTIVE;
14. expiry from REGISTERED rejected;
15. no transition after REVOKED;
16. no transition after EXPIRED;
17. replacement requires a separately registered replacement key;
18. replacement cannot reuse the same key ID;
19. replacement does not transfer history;
20. recorded_at regression rejected;
21. ordinary effective_at regression rejected;
22. valid explicit timezone offsets compared as instants;
23. impossible calendar dates rejected;
24. known compromise boundary accepted structurally;
25. bounded compromise boundary accepted only with ordered bounds;
26. unknown compromise boundary preserves indeterminate status;
27. unknown boundary cannot invent a timestamp;
28. duplicate unresolved compromise declaration rejected;
29. compromise clearance references exact unresolved declaration;
30. compromise clearance does not reactivate suspended key;
31. compromise event does not rewrite operational state;
32. conflicting evidence remains explicitly conflicting;
33. forward supersession reference rejected;
34. cross-key supersession reference rejected;
35. dangling supersession reference rejected;
36. repeated replay yields byte-identical canonical report;
37. replay does not mutate snapshots;
38. replay output preserves source event order and sequence provenance;
39. historical query distinguishes registry sequence from claimed effective time;
40. unknown policy version rejected.

Tests MUST use ephemeral public-key fixtures and MUST NOT persist private key material.

## 13. Implementation increments

- **LC-01:** lifecycle event schema validation and typed event-data validation.
- **LC-02:** deterministic append-order reducer for registration, activation, suspension, reactivation, revocation, expiry, and replacement.
- **LC-03:** compromise overlay and boundary semantics.
- **LC-04:** supersession graph validation.
- **LC-05:** per-key timelines and historical query.
- **LC-06:** replay report canonicalization, provenance, tests, and CI integration.

Each increment requires a separate contract and executable tests. The parent feature MUST remain marked partially implemented until all required increments and acceptance gates pass.

## 14. Production acceptance gates

TR-04 MUST NOT be described as production-ready until:
- authenticated TR-03 input is enforced;
- all lifecycle transition tests pass;
- compromise-boundary policy is explicitly approved by the system owner;
- reviewer/evidence provenance requirements are operationally defined;
- historical query results are deterministic;
- replay reports are externally retained;
- key rotation is tested end-to-end;
- the complete CI workflow passes;
- no event is silently discarded, normalized, or repaired.

A successful replay proves only that the supplied signed event history is internally consistent under the selected policy version. It does not prove that the underlying human claims or evidence are true.


## 15. LC-05 historical state query implementation record

The LC-05 specification is:
`00AR-04_AL-AR04_IDENTITY_TRUST_KEY_HISTORICAL_STATE_QUERY_SPEC.md`.

Implementation added to `IdentityTrustKeyLifecycleReplay`:
- deterministic `operational_intervals` projection;
- public `stateAt()` method taking the signed snapshot chain, root anchors, key ID, claimed instant, and exact registry sequence;
- full TR-03 chain verification before sequence selection;
- exact sequence lookup, with no nearest-sequence fallback;
- replay of the selected genesis-to-sequence prefix;
- half-open operational interval lookup;
- separation of registry knowledge from publisher-claimed effective time;
- compromise declaration knowledge and boundary assessment;
- exact event ID and snapshot sequence provenance;
- explicit statement that claimed time is not trusted time.

Tests added for state reconstruction across UNREGISTERED, REGISTERED, ACTIVE, SUSPENDED and reactivated states; exact interval boundaries; timezone equivalence; invalid dates; unknown sequence and key; known compromise boundaries; and two signed snapshots where an activation first published at sequence 1 is excluded from a sequence-0 query even when its claimed effective time precedes the query instant.

The implementation does not yet produce canonical signed query reports or independently retained provenance packages. It does not authenticate underlying evidence references or establish trusted time. LC-06 remains open for report canonicalization, provenance packaging, broader policy matrix tests, and final acceptance review.

The parent feature MUST remain PARTIALLY IMPLEMENTED until LC-05 workflow verification and LC-06 acceptance gates complete.


## 16. LC-06 canonical replay/query report integrity implementation

Specification:
`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_REPORT_CANONICALIZATION_AND_PROVENANCE_SPEC.md`.
Implementation contract:
`00AR-04_AL-AR04_IDENTITY_TRUST_LIFECYCLE_REPORT_CANONICALIZER_CONTRACT.md`.

Implementation:
- `AGI_php/src/Identity/IdentityTrustLifecycleReportCanonicalizer.php`;
- `AGI_php/tests/identity_trust_lifecycle_report_canonicalizer.php`;
- CI step `Run canonical identity lifecycle report tests`.

The canonicalizer supports structurally complete accepted/indeterminate lifecycle replay and historical query reports. It adds a format version, report kind, and SHA-256 digest over canonical JSON. Verification detects payload tampering and rejects malformed/incomplete envelopes. It does not rerun TR-03 or TR-04; source-validation flags are producer assertions, and the digest binds their exact values without independently proving them.

The component explicitly reports:
- `signature_status = NOT_SIGNED` at seal time;
- `report_authenticity_verified = false`;
- `trusted_timestamp_verified = false`;
- `independent_retention_verified = false`.

The digest is not a signature, a trusted timestamp, or proof of independent storage. The component never accesses private keys and never performs external storage.

The dedicated LC-06 test stage passed with 26 assertions/cases, including compromise-history tampering, list-order integrity, absence of private-key material, and rejection of forged positive authenticity/source-revalidation claims. The complete workflow passed on commit `2d896cf23529143db30bceb3063847916ba7cb68`, including documentation validation and C++ integration. The parent feature MUST remain PARTIALLY IMPLEMENTED because external retention, signer authenticity, trusted timestamping, evidence authentication, and historical checkpoint signature acceptance remain unimplemented.
