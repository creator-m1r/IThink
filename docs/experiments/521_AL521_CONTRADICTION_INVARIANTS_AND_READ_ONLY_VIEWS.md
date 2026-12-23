# AL-521 — Invariants and Read-Only Views

**Version:** 1.0 · **Date:** 2026-12-23 · **Status:** normative specification; implementation not assessed.

## Normative invariant catalogue

- **INV-521-001 — Original assertions are immutable.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-002 — Source-native wording is preserved.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-003 — Assertion identity is stable.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-004 — Subject identity is explicit.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-005 — Predicate definition is explicit.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-006 — Polarity is explicit.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-007 — Quantifier is explicit.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-008 — Modality is explicit.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-009 — Semantic version is recorded.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-010 — Scope is represented.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-011 — Context dimensions are typed.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-012 — Unknown context is not assumed equal.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-013 — Not-applicable context is explicit.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-014 — Unbounded context is explicit.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-015 — Incompatible context is explicit.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-016 — Valid time is distinct from record time.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-017 — Event time is retained.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-018 — Publication time is retained.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-019 — Revision time is retained.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-020 — Temporal overlap is computed explicitly.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-021 — Entity configuration is compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-022 — System boundary is compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-023 — Population is compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-024 — Spatial region is compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-025 — Operating conditions are compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-026 — State/phase is compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-027 — Granularity is compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-028 — Aggregation level is compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-029 — Measurement method is compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-030 — Instrument identity is compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-031 — Units and dimensions are checked.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-032 — Calibration is considered.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-033 — Measurement uncertainty is retained.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-034 — Sampling frame is compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-035 — Ontology versions are compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-036 — Operational definitions are compared.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-037 — Causal role is explicit.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-038 — Normative and descriptive claims are separated.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-039 — Actual and hypothetical claims are separated.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-040 — Observation and prediction are separated.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-041 — Candidate conflict is not confirmed prematurely.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-042 — Formal contradiction has declared rule.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-043 — Contextual mismatch is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-044 — Temporal change is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-045 — Semantic mismatch is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-046 — Unit mismatch is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-047 — Granularity mismatch is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-048 — Quantifier mismatch is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-049 — Modality mismatch is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-050 — Measurement conflict is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-051 — Source conflict is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-052 — Model assumption conflict is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-053 — Causal/associational confusion is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-054 — Representation conflict is distinct.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-055 — Genuine unresolved conflict is retained.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-056 — Underdetermined comparison is retained.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-057 — Multiple conflict classes may coexist.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-058 — Conflict episode is versioned.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-059 — Candidate explanations are hypotheses.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-060 — Convenient context is never invented.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-061 — Four-valued state is scope-bound.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-062 — Supported state is qualified.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-063 — Refuted state is qualified.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-064 — Both state requires both sides qualified.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-065 — Neither means unknown not false.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-066 — Both is not metaphysical truth.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-067 — No explosion from contradiction.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-068 — Classical inference declares consistency precondition.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-069 — Affected inference paths are identified.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-070 — Unaffected branches remain usable.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-071 — Context mapping has evidence.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-072 — Semantic mapping has owner receipt.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-073 — Unit conversion is versioned.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-074 — Temporal separation uses valid time.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-075 — Measurement reconciliation uses uncertainty.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-076 — Scope refinement preserves original claim.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-077 — Source qualification stays with AL-512.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-078 — Model review stays with AL-477.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-079 — Epistemic update stays with AL-041/435.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-080 — Generalization review stays with AL-437.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-081 — AL-520 supplies evidence dependence.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-082 — AL-519 owns discriminating hypotheses.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-083 — AL-436 owns semantic understanding.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-084 — AL-209 owns representation correspondence.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-085 — AL-113 owns canonical world state.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-086 — AL-144 owns execution provenance.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-087 — Domain owners retain safety authority.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-088 — Missing owner receipt remains unresolved.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-089 — Resolution is scope-specific.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-090 — Resolution has revision history.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-091 — Prior states are preserved.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-092 — Supersession has rationale.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-093 — Recency alone does not determine truth.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-094 — Revision minimizes unjustified information loss.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-095 — New evidence is appended before adjudication.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-096 — Dissent is retained.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-097 — Reopening triggers are explicit.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-098 — Query snapshot is recorded.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-099 — High-impact output exposes conflict.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-100 — No automatic claim deletion.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-101 — Read-only views do not mutate stores.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-102 — Conflict counts are not truth scores.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-103 — No global consistency is assumed.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-104 — No global ontology is forced.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-105 — No fraud inference from disagreement.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-106 — No source authenticity oracle is claimed.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-107 — No empirical validation is claimed.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-108 — No runtime status is fabricated.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-109 — Unresolved conflicts remain queryable.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.
- **INV-521-110 — Every resolution is reconstructible.** The implementation and every conflict dossier MUST preserve this property; violation invalidates the affected scope.

## Read-only views

### V521.01 — Assertion and context comparison
Original assertions, normalized envelopes, definitions, quantifiers, modalities, scope and context dimensions.
**Access:** read-only projection. It MUST NOT alter assertions, canonical claims, epistemic state or factual world state.

### V521.02 — Temporal and version alignment
Valid-time, event-time, transaction-time, publication-time and revision intervals with overlap analysis.
**Access:** read-only projection. It MUST NOT alter assertions, canonical claims, epistemic state or factual world state.

### V521.03 — Candidate conflict classification
Candidate pairs, comparable intersection, mismatch dimensions, taxonomy and confidence in classification.
**Access:** read-only projection. It MUST NOT alter assertions, canonical claims, epistemic state or factual world state.

### V521.04 — Four-valued information state
Supported, refuted, both and neither states, scoped evidence and non-explosive inference constraints.
**Access:** read-only projection. It MUST NOT alter assertions, canonical claims, epistemic state or factual world state.

### V521.05 — Evidence and provenance lineage
AL-520 dependency graph, source records, study identities, support/refutation evidence and source qualifications.
**Access:** read-only projection. It MUST NOT alter assertions, canonical claims, epistemic state or factual world state.

### V521.06 — Affected inference containment
Dependent conclusions, query paths, isolated branches, conditional answers and high-impact warnings.
**Access:** read-only projection. It MUST NOT alter assertions, canonical claims, epistemic state or factual world state.

### V521.07 — Reconciliation and owner decisions
Candidate mappings, hypotheses, test requests, owner receipts, dissent and resolution state.
**Access:** read-only projection. It MUST NOT alter assertions, canonical claims, epistemic state or factual world state.

### V521.08 — Revision history and reopening
Prior states, supersession, changed context, new evidence, correction/retraction triggers and audit trail.
**Access:** read-only projection. It MUST NOT alter assertions, canonical claims, epistemic state or factual world state.

## View governance

All views MUST be revision-pinned, preserve source-native assertions, expose unknown context and unresolved mappings, and display the exact comparison scope. Four-valued states MUST never be aggregated into a global truth or confidence score. A resolved view MUST retain the conflict episode and its prior revisions.
