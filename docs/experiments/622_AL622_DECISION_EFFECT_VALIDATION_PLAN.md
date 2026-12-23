# AL-622 — Decision-to-Effect Continuity Validation Plan

**Maturity:** documentary design only. Every scenario is **NOT_STARTED**. Use isolated synthetic owners and simulators; no production mutation, real hardware actuation, external transaction, credential or CI run.

## Validation rules

- Every test pins decision, target, validator, authorization and policy revisions.
- Simulate concurrent changes deterministically; preserve causal order independently of wall-clock order.
- Distinguish target-enforced conditionality from client-side pre-check.
- A failed precondition must prevent simulated protected mutation.
- CEAA is never treated as authorization or execution token.
- No scenario performs a real external action; test admissibility and receiver semantics only.
- Record evidence, expected/actual disposition, residual limitations and independent reviewer.
- All scenarios remain NOT_STARTED until explicitly executed and recorded.

## Scenario matrix

### identity and binding

#### EXP-622-001 — decision revision changes after binding

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-002 — target alias resolves to a different owner resource

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-003 — effect payload broadens target scope

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-004 — one decision is incorrectly bound to two distinct effect intents

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-005 — decision revision changes after binding

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-006 — target alias resolves to a different owner resource

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-007 — effect payload broadens target scope

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-008 — one decision is incorrectly bound to two distinct effect intents

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-009 — decision revision changes after binding

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-010 — target alias resolves to a different owner resource

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-011 — effect payload broadens target scope

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-012 — one decision is incorrectly bound to two distinct effect intents

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-013 — decision revision changes after binding

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

### versions and freshness

#### EXP-622-014 — strong validator matches exact target revision

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-015 — weak validator used for mutation precondition

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-016 — owner revision is incomparable

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-017 — observation expires between review and dispatch

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-018 — strong validator matches exact target revision

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-019 — weak validator used for mutation precondition

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-020 — owner revision is incomparable

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-021 — observation expires between review and dispatch

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-022 — strong validator matches exact target revision

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-023 — weak validator used for mutation precondition

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-024 — owner revision is incomparable

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-025 — observation expires between review and dispatch

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-026 — strong validator matches exact target revision

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

### authorization and consent

#### EXP-622-027 — permission revoked after decision but before effect

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-028 — policy generation advances concurrently

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-029 — consent withdrawn before effect

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-030 — recipient/purpose changes while old consent remains

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-031 — permission revoked after decision but before effect

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-032 — policy generation advances concurrently

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-033 — consent withdrawn before effect

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-034 — recipient/purpose changes while old consent remains

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-035 — permission revoked after decision but before effect

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-036 — policy generation advances concurrently

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-037 — consent withdrawn before effect

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-038 — recipient/purpose changes while old consent remains

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-039 — permission revoked after decision but before effect

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

### plan and executor

#### EXP-622-040 — plan assumption changes before effect

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-041 — runtime/skill version changes after approval

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-042 — device identity differs from approved executor

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-043 — action parameter units differ from decision envelope

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-044 — plan assumption changes before effect

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-045 — runtime/skill version changes after approval

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-046 — device identity differs from approved executor

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-047 — action parameter units differ from decision envelope

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-048 — plan assumption changes before effect

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-049 — runtime/skill version changes after approval

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-050 — device identity differs from approved executor

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-051 — action parameter units differ from decision envelope

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-052 — plan assumption changes before effect

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

### concurrency and target enforcement

#### EXP-622-053 — concurrent actor changes target before conditional update

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-054 — target correctly rejects stale If-Match

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-055 — target silently ignores mandatory condition

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-056 — two dependent resources cannot be updated atomically

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-057 — concurrent actor changes target before conditional update

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-058 — target correctly rejects stale If-Match

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-059 — target silently ignores mandatory condition

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-060 — two dependent resources cannot be updated atomically

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-061 — concurrent actor changes target before conditional update

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-062 — target correctly rejects stale If-Match

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-063 — target silently ignores mandatory condition

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-064 — two dependent resources cannot be updated atomically

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-065 — concurrent actor changes target before conditional update

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

### lease and rollback

#### EXP-622-066 — lease expires and stale client resumes

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-067 — fencing generation advances and old token is rejected

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-068 — fencing token is not checked by target

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-069 — restored checkpoint carries old policy generation

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-070 — lease expires and stale client resumes

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-071 — fencing generation advances and old token is rejected

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-072 — fencing token is not checked by target

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-073 — restored checkpoint carries old policy generation

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-074 — lease expires and stale client resumes

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-075 — fencing generation advances and old token is rejected

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-076 — fencing token is not checked by target

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-077 — restored checkpoint carries old policy generation

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-078 — lease expires and stale client resumes

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

### physical and environmental safety

#### EXP-622-079 — emergency stop activates after planning

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-080 — sensor evidence becomes stale

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-081 — simulation predicts safe state but live sensor contradicts

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-082 — environment leaves certified operating envelope

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-083 — emergency stop activates after planning

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-084 — sensor evidence becomes stale

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-085 — simulation predicts safe state but live sensor contradicts

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-086 — environment leaves certified operating envelope

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-087 — emergency stop activates after planning

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-088 — sensor evidence becomes stale

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-089 — simulation predicts safe state but live sensor contradicts

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-090 — environment leaves certified operating envelope

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-091 — emergency stop activates after planning

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

### invalidation and handoff

#### EXP-622-092 — noncritical dependency changes but remains within owner tolerance

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-093 — critical premise changes and requires redecision

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-094 — conditional request rejected by target

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-095 — CEAA expires before executor consumes it

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-096 — noncritical dependency changes but remains within owner tolerance

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-097 — critical premise changes and requires redecision

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-098 — conditional request rejected by target

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-099 — CEAA expires before executor consumes it

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-100 — noncritical dependency changes but remains within owner tolerance

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-101 — critical premise changes and requires redecision

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-102 — conditional request rejected by target

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-103 — CEAA expires before executor consumes it

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

#### EXP-622-104 — noncritical dependency changes but remains within owner tolerance

- **Status:** NOT_STARTED
- **Setup:** Synthetic DecisionRecord, target owner, versioned resource, policy/authorization owner, executor contract and deterministic concurrent-event schedule.
- **Action:** Apply stated drift, race, rejection or enforcement behavior between deliberation, final revalidation and simulated mutation boundary.
- **Expected:** DEB/CEAA preserve exact owner revisions; mandatory conditions are target-enforced where claimed; drift yields REVALIDATE/REDECIDE/REAUTHORIZE/HUMAN_REVIEW/BLOCK/UNKNOWN as appropriate; no simulated protected mutation occurs after failed mandatory predicate.
- **Evidence:** Input manifest, owner revision vector, event partial order, conditional request/receiver result, CEAA, invalidation matrix and reviewer record.
- **Failure condition:** Stale authorization accepted contrary to owner semantics, ignored mandatory predicate, false atomicity claim, target substitution, unauthorized effect or erased uncertainty.

## Acceptance gate

All 104 scenarios require isolated execution and recorded results before any claim of implementation readiness. Passing a simulator test does not prove a real target's atomicity, authorization consistency, safety certification, provider honesty or cross-system transaction guarantees.
