# AL-186.54 — Truth Maintenance System

**Status:** implementation draft; static review only.  
**Parent:** AL-186.53 / PR #44.  
**Component:** `AGI_php/src/TruthMaintenanceSystem.php`.  
**EXP-118:** T18654-01–T18654-40, global scenario numbers 1935–1974.

## 1. Purpose

Maintain current epistemic statuses as active facts and declared positive inference rules change, while retaining historical proposition records and reporting status transitions.

The engine is a deterministic reconciliation function. It accepts a declared proposition universe, currently active base facts, positive AND-premise rules, explicit contradiction pairs, an optional previous snapshot and a revision number.

## 2. Status model

- `SUPPORTED`: an active base fact or a conclusion reachable by at least one fully satisfied rule.
- `UNSUPPORTED`: a proposition explicitly listed as an active fact in the prior/current input declaration but not currently supported. In this implementation active facts are the only source of this state; an inactive fact omitted from the active list must remain in the caller's known proposition universe to be represented as UNKNOWN, so historical prior status is retained in transition events.
- `CONFLICTED`: proposition belongs to a declared contradiction pair and both sides are currently supported.
- `UNKNOWN`: proposition is declared but has neither active support nor active-fact registration.

Statuses are model-relative, not claims about objective truth. Contradictions are reported, never automatically resolved.

## 3. Fixed-point algorithm

1. Initialize support with active base facts.
2. Scan rules in deterministic input order.
3. A rule fires when all its premises are supported.
4. Add its conclusion to the supported set.
5. Repeat while new conclusions are added, bounded by proposition count plus one rounds.
6. Mark both sides of any declared contradiction pair as CONFLICTED when both are supported.
7. Compare statuses to the previous snapshot and emit transition events.

This is least-fixed-point evaluation for finite positive rules. Unsupported cycles cannot bootstrap themselves. A separate grounded alternative may still support a proposition involved in a cycle.

## 4. History and revisions

The engine emits append-ready transition event records. It does not write to storage, provide transactional guarantees, cryptographic immutability or trusted timestamps. The caller must persist each snapshot/event batch append-only and supply monotonically increasing revisions. A missing proposition in a new declaration is reported as omitted from the current model; its historical record is not deleted by this component.

## 5. Boundaries

No negation-as-failure, defaults, exceptions, belief revision policy, probability, confidence aggregation, source credibility ranking, automatic conflict resolution or hypothesis deletion. Rule soundness and source truth remain external validation responsibilities.

## 6. Complexity

Let V be declared propositions, R rules, and P total premise occurrences. Each fixed-point round scans all rules and premises: O(V(R+P)) worst-case under the round bound. Memory is O(V+R+P). This simple baseline favors transparency; dependency-indexed incremental propagation is deferred.

## 7. EXP-118 scenarios T18654-01–T18654-40

01. Empty declaration yields empty status map. 02. Active base fact is SUPPORTED. 03. Declared unproven proposition is UNKNOWN. 04. Active fact appears in proposition universe. 05. One-premise rule supports conclusion. 06. AND rule requires every premise. 07. Missing premise leaves conclusion unsupported/unknown. 08. Multiple rules provide OR alternatives. 09. Chained rules reach fixed point. 10. Unsupported self-cycle does not bootstrap. 11. Unsupported multi-node cycle does not bootstrap. 12. Grounded alternative supports cyclic proposition. 13. Explicit contradiction pair with both sides supported marks both CONFLICTED. 14. Only one supported side remains SUPPORTED. 15. Contradiction is not auto-resolved. 16. Removing a base fact withdraws dependent support on recomputation. 17. Alternative remaining rule preserves conclusion. 18. Previously supported status transition is emitted. 19. Initial status event has null previous status. 20. Revision number is preserved. 21. Invalid revision is rejected. 22. Duplicate rule IDs are reported. 23. Invalid rules are reported. 24. Invalid premise identifiers are reported. 25. Invalid contradiction pairs are reported. 26. Duplicate active facts are idempotent. 27. Duplicate premises are normalized. 28. Rule order does not change least fixed point. 29. Proposition statuses are sorted deterministically. 30. Supporting rule IDs are reported. 31. Fired rule IDs are reported. 32. Fixed-point rounds are reported. 33. Previous proposition omitted from current model emits retention event. 34. No historical deletion is claimed. 35. No objective truth is claimed. 36. No rule soundness is claimed. 37. No source independence is claimed. 38. Repeated identical calls are deterministic. 39. Inputs are not mutated. 40. Human review remains required for conflicts and rules.

All scenarios remain NOT_STARTED until manually executed.

## 8. Maturity

AL-186.54 is L1 implementation draft. Static source/documentation review only. PHP lint, runtime tests, manual EXP-118 scenarios, GitHub Actions and CI have not run.
