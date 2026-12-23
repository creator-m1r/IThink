# AL-186.55 — Incremental Knowledge Dependency Invalidation and Selective Recalculation

**Status:** implementation draft; static review only.  
**Parent:** AL-186.54 / PR #45.  
**Component:** `AGI_php/src/IncrementalKnowledgeRecalculation.php`.  
**EXP-118:** T18655-01–T18655-40, global scenario numbers 1975–2014.

## 1. Goal

Recompute only propositions whose support may be affected by a change in active base facts. Preserve statuses outside the dependency closure, while retaining a safe full-recalculation fallback and an optional full-result audit.

## 2. Model contract

Both previous and current models use:
- `known_proposition_ids`;
- `active_fact_ids`;
- `rules` with `rule_id`, `conclusion_id`, `premises[]`;
- `contradiction_pairs` with `left`, `right`.

The incremental path requires unchanged known propositions, rules and contradiction declarations. The symmetric difference between previous/current active facts must exactly equal the caller-declared changed fact IDs. Missing snapshots, malformed models, undeclared model changes, or a mismatch force full TMS recalculation.

## 3. Dependency index

Build reverse edges from each rule premise to its conclusion. Explicit contradiction pairs are also linked bidirectionally because changing support on one side may change the epistemic status of the other.

Starting from changed fact IDs, breadth-first traversal computes the affected closure. This is a conservative closure: all downstream conclusions and contradiction partners are included.

## 4. Selective fixed-point evaluation

- Preserve prior support for unaffected propositions whose previous status is SUPPORTED or CONFLICTED.
- Seed changed-region evaluation with currently active base facts.
- Evaluate rules whose conclusions are in the affected closure until no new support is added.
- Recalculate statuses for affected propositions; reuse prior statuses for the rest.
- Emit status-change events for the resulting revision.

A CONFLICTED proposition is treated as supported underneath the conflict overlay; otherwise downstream rules would incorrectly lose its support.

## 5. Full recalculation as an oracle

The optional `verifyAgainstFull` mode invokes AL-186.54 on the same current model and compares the complete status maps. If they differ, the engine returns the full result and marks `MISMATCH_FALLBACK_TO_FULL`. This audit is expensive and intended for validation, not every production update.

Fallback is mandatory when model structure changes or the changed-fact declaration is incomplete. The selective result alone is not a proof of implementation correctness; differential scenarios must be executed.

## 6. Complexity

Let V be propositions, R rules, P premise occurrences, and A the affected closure. Index construction is O(V+R+P); closure traversal is O(V_A+E_A) over reachable dependency edges; selective fixed-point evaluation is O(V_A(R+P)) in this straightforward baseline because it scans rules per round. Full audit is O(V(R+P)). A future queue-based rule-counter implementation can reduce repeated scans.

## 7. Boundaries

Positive finite rules only, matching AL-186.54. No negation-as-failure, default reasoning, probabilities, confidence, automatic conflict resolution or persistence. Rule/contradiction declaration changes trigger full fallback. The component emits event records but does not commit them to an immutable event store. No speedup is claimed until measured on representative workloads.

## 8. EXP-118 scenarios T18655-01–T18655-40

01. One changed base fact enters the affected closure. 02. Unrelated branch remains preserved. 03. Single dependent conclusion is recalculated. 04. Multi-hop dependency closure is complete. 05. Multiple dependents are all included. 06. Alternative support keeps conclusion SUPPORTED. 07. Removing last support changes conclusion to UNSUPPORTED. 08. Re-adding support reactivates conclusion. 09. Contradiction partner enters affected closure. 10. Conflict clears when one side loses support. 11. Conflict appears when both sides become supported. 12. CONFLICTED remains support-bearing for downstream rules. 13. Unsupported cycles do not bootstrap. 14. Grounded alternative survives cyclic branch. 15. Changed-fact set mismatch forces full fallback. 16. Rule change forces full fallback. 17. Known proposition change forces full fallback. 18. Contradiction declaration change forces full fallback. 19. Missing previous snapshot forces full fallback. 20. Invalid previous status forces full fallback. 21. Invalid current model forces full fallback. 22. Invalid revision is rejected. 23. Empty change set is accepted only when active facts are unchanged. 24. Multiple changed facts produce union closure. 25. Duplicate changed IDs are idempotent. 26. Changed fact with no dependents affects only itself. 27. Deterministic sorted status output. 28. Status transition events preserve revision. 29. Unaffected statuses are reused. 30. Selective result matches full oracle on linear chain. 31. Selective result matches full oracle on diamond graph. 32. Selective result matches full oracle with alternative rules. 33. Selective result matches full oracle with contradiction pair. 34. Full audit reports MATCH for equivalent results. 35. Full audit mismatch returns full result. 36. Fallback reason is explicit. 37. Caller input arrays are not mutated. 38. Repeated identical reconciliation is deterministic. 39. No persistent history write is claimed. 40. No performance gain is claimed without measurement.

All scenarios remain NOT_STARTED until manually executed.

## 9. Maturity

AL-186.55 is L1 implementation draft. Static source/documentation review only. PHP lint, runtime tests, manual EXP-118 scenarios, GitHub Actions and CI have not run.
