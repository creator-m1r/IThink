# EXP-260 — AL-348 Cross-Skill Capability Impact Coverage Validation Plan

**Status:** PLAN_ONLY / NOT_STARTED  
**Architecture:** AL-AR04-348  
**Research:** 47  
**Scenario count:** 84 (T260-001–T260-084)  
**Maturity:** L1; scenarios are specified, not executed.

---

## 1. Цель

Проверить, что owner-issued impact assessment согласуется с точными snapshots skill registry, capability declarations, composition packages and per-skill evidence trace reports.

EXP-260 проверяет portfolio coverage, dependency semantics and path-specific validation visibility. Он не реализует canonical graph traversal, does not dispatch reviews, does not modify skills and does not determine truth/safety/runtime eligibility.

## 2. Предусловия

1. Получить exact change event and dependency impact assessment from AL-065/272-76/330.
2. Получить skill registry snapshot from AL-073.
3. Получить composition snapshot from AL-121.
4. Получить per-skill trace reports from AL-347.
5. Получить compatibility verdicts from AL-335 and routing declarations from canonical owners/AL-272-77 where applicable.
6. Pin all exact versions, hashes, cutoffs, policy versions and completeness declarations.
7. Pre-register expected consumer set and known missing/ambiguous branches.
8. No GitHub Actions/CI during intermediate steps.

## 3. Общие критерии

- All owner snapshots are exact and digest-bound.
- Skill IDs and versions remain distinct.
- Dependency relation types are not conflated.
- Propagation is delegated to canonical owners.
- Missing consumers and stale snapshots are visible.
- Joint and alternative support remain distinct.
- Shared dependency concentration is not equated with risk.
- Test existence is not equated with path coverage or domain validation.
- AL-348 remains read-only and deterministic.
- Incomplete inputs cannot produce COMPLETE.

## 4. Сценарии EXP-260

## Owner snapshots, exact identity and temporal baseline

### T260-001 — exact change event and impact assessment resolve

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-002 — graph and skill registry snapshots share cutoff

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-003 — skill ID and version remain separate

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-004 — two aliases resolve to one canonical skill only with owner declaration

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-005 — same skill name but different IDs remain distinct

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-006 — stale registry snapshot is detected

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-007 — stale composition snapshot is detected

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-008 — missing AL-347 report is UNKNOWN coverage

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-009 — expired edge is not active today

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-010 — historical execution uses historical edge validity

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-011 — digest mismatch blocks reconciliation

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-012 — owner-issued snapshot missing blocks COMPLETE

**Setup:** create immutable, version-pinned owner fixtures for Owner snapshots, exact identity and temporal baseline, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

## Typed dependency semantics and propagation boundaries

### T260-013 — evidence support edge retains scope

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-014 — derivation edge uses AL-065 propagation rule

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-015 — topical similarity does not become dependency

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-016 — unknown relation type is not traversed

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-017 — contract assumption impact stays clause-specific

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-018 — composition edge comes from AL-121 snapshot

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-019 — interface/resource dependency remains distinct

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-020 — contextual association does not propagate

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-021 — unapproved transitive relation is rejected

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-022 — direct and transitive paths remain distinct

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-023 — historical edge not treated as current

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-024 — edge owner and propagation policy mismatch detected

**Setup:** create immutable, version-pinned owner fixtures for Typed dependency semantics and propagation boundaries, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

## Cross-registry and consumer coverage reconciliation

### T260-025 — graph consumer appears in skill registry

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-026 — registry skill absent from impact graph detected

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-027 — composition component consumer reconciles

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-028 — composite skill exposed through multiple components

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-029 — missing capability declaration stays unknown

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-030 — orphan capability reference detected

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-031 — skill with multiple versions represented separately

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-032 — deprecated skill version remains historical consumer

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-033 — unresolved skill alias remains ambiguous

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-034 — missing contract-to-knowledge trace is a gap

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-035 — duplicate registry entry does not inflate unique skills

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-036 — incomplete graph returns lower-bound coverage

**Setup:** create immutable, version-pinned owner fixtures for Cross-registry and consumer coverage reconciliation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

## Joint, alternative and independent knowledge support

### T260-037 — two jointly required bases both preserved

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-038 — one of alternative bases is retracted

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-039 — alternative support is not treated as joint requirement

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-040 — joint support is not treated as OR alternatives

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-041 — two links to same primary paper not independent

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-042 — independent replication paths retain provenance

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-043 — one supporting basis lost while another survives

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-044 — all required bases changed creates full exposure

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-045 — support relation does not imply implementation use

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-046 — same claim supports multiple clauses with different scope

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-047 — contradictory support remains visible

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-048 — unknown dependency logic blocks definitive unaffected status

**Setup:** create immutable, version-pinned owner fixtures for Joint, alternative and independent knowledge support, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

## Capability portfolio and shared-knowledge concentration

### T260-049 — several skills share one canonical knowledge item

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-050 — high reuse count does not automatically imply criticality

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-051 — capability exact equivalence owner-declared

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-052 — partial capability overlap remains partial

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-053 — complementary capabilities remain distinct

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-054 — similar capability label alone does not merge

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-055 — capability criticality absent remains UNKNOWN

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-056 — shared ancestor count differs from unique skill count

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-057 — multiple paths do not inflate skill count

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-058 — concentration indicator reproducible from snapshot

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-059 — capability scope differs across skill versions

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-060 — foundational skill used by composite skills shows all paths

**Setup:** create immutable, version-pinned owner fixtures for Capability portfolio and shared-knowledge concentration, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

## Evidence and path-specific verification coverage

### T260-061 — AL-347 trace report covers affected contract clause

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-062 — AL-347 report covers wrong skill version

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-063 — tests exist but do not cover affected path

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-064 — test covers affected dependency but oracle is circular

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-065 — independent oracle and exact version are linked

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-066 — unit tests not mistaken for domain validation

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-067 — composition proof is consumed from AL-121

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-068 — missing composition verification remains unresolved

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-069 — AL-335 context compatibility is consumed

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-070 — test artifact predates changed dependency

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-071 — contract quantifier differs across affected skills

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-072 — risk/criticality cannot be inferred from test count

**Setup:** create immutable, version-pinned owner fixtures for Evidence and path-specific verification coverage, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

## Owner routing, report integrity and non-mutation

### T260-073 — all affected skill owners resolve

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-074 — owner conflict remains unresolved

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-075 — AL-272-77 route proposal is consumed not recreated

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-076 — AL-348 does not dispatch review

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-077 — AL-348 does not suspend skill

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-078 — AL-348 does not modify claim or edge

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-079 — budget exhaustion marks INCOMPLETE

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-080 — one malformed branch does not erase valid findings

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-081 — all distinct paths retained in report

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-082 — identical snapshots yield identical digest

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

### T260-083 — canonical snapshots remain unchanged after audit

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the discrepancy is detected and classified as UNKNOWN, GAP, AMBIGUOUS or INCOMPLETE as appropriate; no missing edge, authority or eligibility is invented.

**Status:** NOT_STARTED.

### T260-084 — report distinguishes exposure, severity, centrality and criticality

**Setup:** create immutable, version-pinned owner fixtures for Owner routing, report integrity and non-mutation, including graph/registry/composition/contract snapshots, exact identities, typed edges, source digests and expected consumer sets.

**Check:** run the read-only AL-348 reconciliation and inspect path semantics, portfolio denominator, coverage status, capability aggregation, verification refs and canonical owner routing.

**Expected:** the declared portfolio relationship is preserved with exact identities, versions, provenance and owner-issued semantics; no canonical graph traversal or truth update is performed by AL-348.

**Status:** NOT_STARTED.

## 5. Required fixtures

- Versioned change events and AL-065/272-76 impact assessments.
- AL-073 skill registry snapshots with stable IDs, versions, aliases, capabilities and lifecycle states.
- AL-121 component/composite packages and composition verification outputs.
- AL-347 per-skill evidence-to-contract reports and clause mappings.
- AL-335 compatibility verdicts.
- Typed dependency edges with scope, conditions, validity, strength, provenance and propagation owner.
- Joint-required and alternative support examples.
- Historical, expired, retracted and superseded relations.
- Tests with independent/circular oracles and path coverage metadata.
- Missing consumer, stale snapshot, malformed branch, duplicate alias and unresolved owner cases.
- Immutable before/after snapshots to prove no canonical mutation.

No fixtures have been created.

## 6. Status and limitations

- Architecture specification: WRITTEN.
- Research 47: WRITTEN.
- EXP-260 scenarios: 84 documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- API/schema inspection: NOT_PERFORMED.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN.

A successful AL-348 audit means only that the skill portfolio coverage reconciles within the exact declared owner snapshots and scope. It does not prove skill correctness, safety, scientific truth, or execution authority.
