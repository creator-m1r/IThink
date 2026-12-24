# EXP-083-SW-COMPOSITION-IMPACT — Validation plan

**Profile:** AL083-SW-COMPOSITION-IMPACT-001  
**Purpose:** software-change impact routing to canonical AL-630 composition assurance  
**Scenario count:** 96  
**Execution status:** all NOT_STARTED  
**Runtime implementation:** NOT_IMPLEMENTED

## Separation from AL-630 validation

AL-630's own validation plan contains 104 prospective scenarios for composition semantics: identity, assumptions, guarantees, interfaces, assumption satisfaction, entailment, sequential/parallel/feedback composition, refinement, drift, failure/degradation, time/resources, uncertainty, safety/security, causal visibility, verification semantics, assumption ownership, environment closure, circularity, algebra, nonfunctional properties, proof obligations, top-level derivation, change impact and consumer admission.

This AL083 plan does not duplicate those composition tests. It checks whether an AL083 software-change package correctly detects which AL-630 candidates and obligations may be affected, binds exact before/after revisions, routes the change to AL-630 and preserves the AL-630 disposition. Any test of actual composition algebra, proof correctness or solver behavior belongs to AL-630's owner-approved validation program.

## Scenario matrix

| Scenario | Domain | Injected change or defect | Expected package-level behavior | Status |
|---|---|---|---|---|
| CCIA-001 | trigger-and-inventory | owner contract revision changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-002 | trigger-and-inventory | interface schema revision changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-003 | trigger-and-inventory | implementation changes but contract does not | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-004 | trigger-and-inventory | configuration changes only | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-005 | trigger-and-inventory | documentation-only edit has no semantic delta | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-006 | trigger-and-inventory | shared type changes with multiple consumers | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-007 | trigger-and-inventory | new participant is added to a composition | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-008 | trigger-and-inventory | participant is removed from topology | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-009 | trigger-and-inventory | transitive consumer dependency is omitted | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-010 | trigger-and-inventory | dependency inventory is incomplete | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-011 | trigger-and-inventory | change affects only unrelated component | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-012 | trigger-and-inventory | composition candidate identity is ambiguous | Expected disposition is exact, owner-routed and non-strengthening; unresolved dependency remains UNKNOWN/BLOCKED. | NOT_STARTED |
| CCIA-013 | predicate-delta | assumption is weakened | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-014 | predicate-delta | assumption scope is broadened | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-015 | predicate-delta | assumption validity expires | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-016 | predicate-delta | assumption owner changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-017 | predicate-delta | guarantee is weakened | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-018 | predicate-delta | guarantee is strengthened without evidence | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-019 | predicate-delta | quantifier changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-020 | predicate-delta | negation or exception changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-021 | predicate-delta | units or coordinate frame change | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-022 | predicate-delta | probabilistic guarantee becomes deterministic | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-023 | predicate-delta | conditional guarantee loses precondition | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-024 | predicate-delta | predicate text changes but semantics are equivalent only by owner proof | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-025 | interfaces-and-transformations | producer output type changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-026 | interfaces-and-transformations | consumer input cardinality changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-027 | interfaces-and-transformations | producer-consumer direction reverses | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-028 | interfaces-and-transformations | nullability changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-029 | interfaces-and-transformations | error semantics change | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-030 | interfaces-and-transformations | implicit coercion is introduced | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-031 | interfaces-and-transformations | adapter implementation changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-032 | interfaces-and-transformations | transformation chain loses provenance | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-033 | interfaces-and-transformations | loss budget changes downstream guarantee | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-034 | interfaces-and-transformations | interface exception lacks owner approval | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-035 | interfaces-and-transformations | schema validates but semantic type differs | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-036 | interfaces-and-transformations | OIC receipt is stale | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-037 | assumptions-and-guarantees | assumption support evidence is revoked | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-038 | assumptions-and-guarantees | assumption support exceeds scope | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-039 | assumptions-and-guarantees | assumption is circularly discharged | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-040 | assumptions-and-guarantees | environment actor is newly introduced | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-041 | assumptions-and-guarantees | guarantee premise is removed | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-042 | assumptions-and-guarantees | top-level derivation references old premise | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-043 | assumptions-and-guarantees | one proof premise becomes unknown | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-044 | assumptions-and-guarantees | a restricted guarantee is treated as unconditional | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-045 | assumptions-and-guarantees | owner-native guarantee is changed without digest update | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-046 | assumptions-and-guarantees | validity interval is narrowed | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-047 | assumptions-and-guarantees | epistemic class changes at a boundary | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-048 | assumptions-and-guarantees | top-level property changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-049 | topology-and-operators | sequential edge is reordered | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-050 | topology-and-operators | parallel shared resource is added | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-051 | topology-and-operators | feedback cycle is introduced | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-052 | topology-and-operators | feedback cycle loses its base case | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-053 | topology-and-operators | hierarchical child contract is replaced | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-054 | topology-and-operators | operator tree is reassociated | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-055 | topology-and-operators | shared resource capacity is reduced | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-056 | topology-and-operators | fairness assumption is removed | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-057 | topology-and-operators | failure fallback path changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-058 | topology-and-operators | external actor is excluded from environment | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-059 | topology-and-operators | resource budget becomes incompatible | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-060 | topology-and-operators | parallel interference proof becomes stale | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-061 | proof-and-evidence | proof checker version changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-062 | proof-and-evidence | proof model axioms change | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-063 | proof-and-evidence | proof evidence is bound to wrong candidate | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-064 | proof-and-evidence | producer report is treated as independent review | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-065 | proof-and-evidence | counterexample search bounds change | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-066 | proof-and-evidence | subproof dependency closure is complete | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-067 | proof-and-evidence | unaffected subproof is reused without closure | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-068 | proof-and-evidence | proof receipt expires | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-069 | proof-and-evidence | verification method labels differ | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-070 | proof-and-evidence | evidence source is revoked | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-071 | proof-and-evidence | unknown obligation is marked discharged | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-072 | proof-and-evidence | independent reviewer changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-073 | recomposition-and-drift | AL630 says reuse unaffected obligations | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-074 | recomposition-and-drift | AL630 requires recheck | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-075 | recomposition-and-drift | AL630 requires full recomposition | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-076 | recomposition-and-drift | AL630 restricts property scope | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-077 | recomposition-and-drift | AL630 defers due missing evidence | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-078 | recomposition-and-drift | AL630 rejects candidate | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-079 | recomposition-and-drift | composition validity expires | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-080 | recomposition-and-drift | participant digest drifts after assessment | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-081 | recomposition-and-drift | consumer purpose changes | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-082 | recomposition-and-drift | old admission receipt is reused for new candidate | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-083 | recomposition-and-drift | one participant contract changes after composition | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-084 | recomposition-and-drift | recomposition receipt is absent | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-085 | governance-and-integration | owner approval is missing | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-086 | governance-and-integration | owner approval scope is too broad | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-087 | governance-and-integration | human approval binds wrong candidate | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-088 | governance-and-integration | policy exception is expired | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-089 | governance-and-integration | OIC and AL630 outcomes disagree | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-090 | governance-and-integration | TCA is mistaken for composition proof | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-091 | governance-and-integration | CSCIA is mistaken for composition proof | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-092 | governance-and-integration | reasoning receipt is self-approved | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-093 | governance-and-integration | two owners issue conflicting dispositions | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-094 | governance-and-integration | privacy restriction is weakened in aggregation | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-095 | governance-and-integration | safety evidence is stale | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |
| CCIA-096 | governance-and-integration | no CI execution is represented as successful verification | Affected AL-630 obligations are invalidated or reused only by exact canonical dependency closure and owner disposition. | NOT_STARTED |

## Evidence required for each scenario

- Exact AL083 ChangeRecord, repository, base/candidate commit/tree and diff digest.
- Changed-artifact manifest with trigger classification and non-impact rationale where applicable.
- Exact AL-630 profile, invariant/view and validation-plan revisions.
- CCCA identity, CPM digest and participant owner/contract/interface/schema/implementation/configuration revisions.
- Before/after typed assumptions, guarantees, interface edges and operator tree.
- Canonical dependency paths to affected ASO/GEO/CPOS/PEB/TLGD and consumer admissions.
- Evidence applicability, validity, revocation and proof model/checker identity.
- AL-630 CDIA/RDR and exact owner disposition/recomposition references.
- Cross-profile OIC/TCA/CSCIA/RA receipts where triggered.
- Candidate-specific verification and immutable superseding assessment.

## Adversarial requirements

The scenarios must challenge false non-impact conclusions, transitive consumer omission, stale subproof reuse, changed proof checker with unchanged component contracts, guarantee weakening hidden by labels, circular owner evidence, restricted verdict strengthening, candidate substitution by branch name, stale consumer admission, cross-profile circular certification, owner silence interpreted as approval and runtime implementation inferred from documentary specifications.

## Execution prohibition

This plan does not authorize AL-630 tests, solvers, checkers, runtime experiments, owner API calls, CI, GitHub Actions, builds, database changes, migrations, releases, deployments, recomposition execution or consumer admission. Separate explicit authorization is required.
