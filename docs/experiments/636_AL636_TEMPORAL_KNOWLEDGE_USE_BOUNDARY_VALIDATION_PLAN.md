# EXP-636-TUB — Temporal knowledge-use boundary assurance validation plan

**Profile:** AL-636-TUB-001  
**Scenario count:** 64  
**Execution status:** all NOT_STARTED  
**Runtime implementation:** NOT_IMPLEMENTED_BY_THIS_PROFILE

## Scope and separation

These scenarios validate the integration boundary among AL-600 historical reconstruction, AL-614 task-scoped context consistency, AL-615 exact reasoning input binding/use records, AL-130 trace, AL-144 computation lineage, AL-607 attribution, AL-613 claim trajectory and AL-636 temporal semantics.

They do not repeat the 32 core EXP-636 scenarios, AL-614's context-consistency plan, AL-615's operation-binding plan, AL-130's trace/replay plan, or AL-443's belief-revision plan. Each scenario targets the composite question: what was valid, known, available, actually consumed, output-supported and decision-used at the exact historical boundaries?

## Scenario matrix

| Scenario | Domain | Injected condition | Expected outcome | Status |
|---|---|---|---|---|
| TUB-001 | scope-and-identity | Same proposition label resolves to different claim IDs at the two cutoffs | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-002 | scope-and-identity | World-time cutoff is present but system-known cutoff is omitted | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-003 | scope-and-identity | Operation ID is missing while several operations share a task | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-004 | scope-and-identity | Branch-specific cutoff is accidentally reused for a sibling branch | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-005 | scope-and-identity | Current time is silently substituted for an omitted cutoff | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-006 | scope-and-identity | Claim revision family includes two unrelated propositions | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-007 | scope-and-identity | A reconstruction request mixes answer and decision purposes | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-008 | scope-and-identity | An owner alias resolves to a different canonical object after retrieval | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-009 | snapshot-and-availability | AL-614 owner snapshots are locally stable but mutually read-skewed | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-010 | snapshot-and-availability | A required owner watermark is older than the declared cutoff | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-011 | snapshot-and-availability | An index returns an older claim than canonical AL-435 | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-012 | snapshot-and-availability | A source was published before cutoff but ingested after cutoff | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-013 | snapshot-and-availability | A memory item exists but was archived and inaccessible at operation time | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-014 | snapshot-and-availability | An owner receipt is valid but has no matching operation envelope | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-015 | snapshot-and-availability | A snapshot uses a different valid-time query than requested | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-016 | snapshot-and-availability | A deleted source is present only in a stale cache | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-017 | actual-input-use | Source appears in envelope but no inspection/use receipt exists | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-018 | actual-input-use | Item was inspected then rejected, but output lists it as a premise | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-019 | actual-input-use | A constraint was used but marked as ordinary evidence | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-020 | actual-input-use | An item was available only to a sibling operation | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-021 | actual-input-use | Operation consumes two envelopes with incompatible cutoffs | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-022 | actual-input-use | A citation is added after reasoning and falsely claims actual use | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-023 | actual-input-use | Input-use record binds to a mutable alias not exact revision | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-024 | actual-input-use | Trace has read event but no value-version binding | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-025 | temporal-applicability | Consumed fact's valid interval ended before modeled-world cutoff | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-026 | temporal-applicability | Future-effective policy is applied before its start interval | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-027 | temporal-applicability | Expired evidence is retrieved recently and shown as fresh | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-028 | temporal-applicability | Retroactive correction is incorrectly backdated to acquisition time | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-029 | temporal-applicability | Date-only interval is treated as exact instant | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-030 | temporal-applicability | Clock uncertainty overlaps decision time and event time | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-031 | temporal-applicability | Timezone conversion changes interval boundary inclusion | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-032 | temporal-applicability | Unknown valid time is replaced by transaction time | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-033 | epistemic-and-revision | Claim was provisional at operation time but accepted now | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-034 | epistemic-and-revision | A later retraction is projected into the earlier operation state | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-035 | epistemic-and-revision | Contradiction existed but was omitted from the operation context | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-036 | epistemic-and-revision | Belief revision occurred after answer generation but before decision authorization | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-037 | epistemic-and-revision | A revision event is mistaken for world-state change | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-038 | epistemic-and-revision | AL-435 state conflicts with AL-443 historical snapshot | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-039 | epistemic-and-revision | A claim's scope narrows after the operation but output retains broad scope | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-040 | epistemic-and-revision | AL-600 revalidation receipt arrives after the historical cutoff | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-041 | transformation-and-attribution | Translation drops temporal qualifier | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-042 | transformation-and-attribution | Summary combines evidence from different validity intervals | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-043 | transformation-and-attribution | Derived model inherits current validity from one historical input | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-044 | transformation-and-attribution | OCR extraction shifts a date and loses page-span binding | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-045 | transformation-and-attribution | Generated connective implies a temporal relation absent in sources | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-046 | transformation-and-attribution | AL-144 execution time is mistaken for source event time | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-047 | transformation-and-attribution | AL-607 span attribution references wrong source revision | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-048 | transformation-and-attribution | Transformation rule version changes between two cutoffs | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-049 | decision-and-output | Decision uses different snapshot than its explanatory answer | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-050 | decision-and-output | Selection time is mistaken for authorization time | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-051 | decision-and-output | Authorization precedes a later evidence correction but execution follows it | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-052 | decision-and-output | Outcome verification time is backdated to execution time | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-053 | decision-and-output | Output says 'currently' based only on historical premises | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-054 | decision-and-output | A citation supports a claim but was not used by the operation | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-055 | decision-and-output | Later evidence is used to justify an earlier answer | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-056 | decision-and-output | A decision explanation omits unresolved owner coverage | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-057 | replay-and-closure | Two cutoff snapshots have incomparable owner watermarks | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-058 | replay-and-closure | Replay is called exact despite missing index snapshot | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-059 | replay-and-closure | Semantic replay tolerance is chosen after seeing divergence | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-060 | replay-and-closure | Replay imports a live source that was not recorded originally | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-061 | replay-and-closure | Original operation trace is modified by reconstruction | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-062 | replay-and-closure | A partial owner response is reported as complete | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-063 | replay-and-closure | A high coverage percentage hides missing mandatory input-use evidence | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |
| TUB-064 | replay-and-closure | Same pinned inputs produce different projection without a recorded mapping revision | Preserve exact owner identity, temporal role, cutoff, operation-use state and output/decision boundary; expose the precise gap; do not infer a stronger state. | NOT_STARTED |

## Required evidence

- AL-600 historical reconstruction dossier, exact owner snapshots, query cutoffs and event watermarks.
- AL-636 temporal-role map, clock/interval witnesses and assurance findings.
- AL-614 CCE/CCA/CAS, owner snapshot receipts, consistency class and retrieval-index manifests.
- AL-615 RIB/RIM, Consumer Operation Receipt, Input Use Records and Binding Continuity Receipt.
- AL-130 trace, event, execution manifest, provenance bundle and output artifact identity.
- AL-144 execution episode, value versions, dependency and control-flow evidence where available.
- AL-607 source/output span attribution and derivation closure.
- AL-613 trajectory projection manifest and owner anchors.
- AL-435/443 claim/revision identity, epistemic status and historical transition receipts.
- AL-538 memory lifecycle/access records; AL-568 retrieval and source restoration evidence.
- AL-072 decision/accountability records and AL-071/624/575/586 applicability, safety and authorization receipts where applicable.
- Exact mapping/contract versions, completeness vector, privacy/retention decision and unresolved frontier.

## Adversarial acceptance requirements

The validation set must distinguish world truth from system knowledge, system knowledge from context availability, context availability from actual use, actual use from output support, and output support from decision consumption. It must include late-arriving sources, retroactive corrections, stale indexes, inaccessible memory, sibling operation contamination, rejected evidence, unrecorded use, citations added after reasoning, time-scope loss through transformations, changed epistemic revisions, decision-time context changes, non-atomic snapshots and replay divergence.

## Execution prohibition

All 64 scenarios remain NOT_STARTED. This plan does not authorize runtime instrumentation, owner API calls, database writes, replay execution, proof checking, external service calls, CI, GitHub Actions, builds, migrations, releases, deployments, memory writes, claim promotion, decision authorization or consequential actions. Execution requires separately approved owner-specific validation and exact test fixtures.
