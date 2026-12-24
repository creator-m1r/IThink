# AL-AR04-662 — Dependency Inventory Temporal Consistency Auditor

**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.  
**Component:** `DependencyInventoryTemporalConsistencyAuditor`.

## Research-grounded problem statement

The dependency inventory coordinator passes one checkpoint revision number to six independent providers. That parameter is a coordination assertion, not a distributed transaction. Existing provider contracts explicitly describe different observation boundaries: Memory Core may use a SQLite read transaction; external-effect ledger enumeration is a bounded read across Memory Core queries and is not atomic; GoalStack and procedure registry are in-process projections; causal and knowledge stores have their own provider boundaries. The consistency auditor AL-654 already reports `cross_domain_atomicity=NOT_ESTABLISHED`.

A shared revision label cannot be interpreted as a common wall-clock observation, a global MVCC snapshot, or proof that no source changed while other domains were being enumerated.

## Inputs and bindings

The auditor consumes:
- the exact `working-state-dependency-provider-collection/1` coordinator output;
- the corresponding `dependency-inventory-consistency-audit/1` AL-654 report;
- the expected checkpoint revision number.

It recomputes the AL-654 audit fingerprint and checks its `source_collection_sha256` against the exact canonical collection bytes. It then validates every required domain receipt, revision number, snapshot identifier, evidence reference and receipt digest suffix.

## Temporal interval contract

Providers may optionally report:
- `observation_started_at_utc`;
- `observation_completed_at_utc`.

Both must be present together and use canonical UTC RFC3339-like timestamps with `Z`, seconds and at most six fractional digits. Invalid dates, offsets, incomplete pairs, and start-after-end are rejected. No time is synthesized when fields are absent.

Across all six required domains the auditor computes the intersection of declared observation intervals:
- `ALL_DECLARED_INTERVALS_OVERLAP`: a non-empty intersection exists;
- `DECLARED_INTERVALS_DISJOINT`: no common time lies in all declared intervals;
- `NOT_COMPUTABLE`: one or more domains did not provide a valid interval.

Interval overlap is necessary for a common instant under the declared timestamps, but is not sufficient to prove one shared database snapshot. Clock skew, timestamp accuracy, timestamp provenance, and source mutation semantics remain outside this auditor's proof boundary.

## Output semantics

The report keeps separate:
- declared checkpoint revision alignment;
- per-domain snapshot consistency declaration;
- observation interval relation;
- cross-domain snapshot coherence;
- cross-domain atomicity.

Timestamp provenance is always `PROVIDER_ASSERTED_NOT_INDEPENDENTLY_AUTHENTICATED`. Cross-domain snapshot coherence remains `NOT_PROVEN`; atomicity remains `NOT_ESTABLISHED`. Disjoint intervals are explicitly surfaced as `DOMAIN_OBSERVATIONS_TEMPORALLY_DISJOINT`. An overlapping interval does not change the no-proof status.

No source domain is read by this auditor. No data is mutated. It does not select a recovery point, establish historical completeness, grant restore/execution authority, or permit automatic replay.

## Validation

Twenty-one standalone assertions cover revision alignment without a common snapshot, absent times, overlapping and disjoint intervals, invalid calendar timestamps, partial intervals, upstream report fingerprint tampering, collection binding mismatch, and authority boundaries.

PHP lint/runtime tests and GitHub Actions have not been executed.
