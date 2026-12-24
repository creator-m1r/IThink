# EXP-652 — Causal and Execution Trace Inventory

**Status:** source snapshot, provider, gateway integration, test and documentation committed after GitHub source review. PHP runtime not executed.  
**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.

1. Ten CausalWorldModel collections projected independently.
2. Record serialization delegated to each record's toArray contract.
3. Insertion order retained; no temporal ordering inferred from it.
4. ExecutionTraceRecorder fields preserved without lossy flattening.
5. Shared total limit enforced in deterministic collection order.
6. Available and enumerated counts reported separately.
7. Event status and causal attribution status are distinct.
8. Causal evidence class retained.
9. Mechanism reference retained.
10. Confounder, mediator and effect-modifier sets retained separately.
11. Identification assumptions and validity domain retained.
12. Uncertainty and competing graph alternatives retained.
13. Ordered trace events and state transitions retained.
14. Branch decisions and tool results retained.
15. Trace completeness status retained.
16. COMPLETE trace status is not interpreted as proof of external-world success.
17. Forecasts and counterfactuals remain model-derived records.
18. No causal graph nodes or edges fabricated.
19. In-process enumeration never claims durable domain coverage.
20. Empty injection is not treated as proof of globally empty store.
21. Provider does not mutate model or trace objects.
22. Gateway injection remains optional and backward-compatible.
23. Coordinator still reports missing external effect ledger.
24. 28 standalone assertions authored.
25. No GitHub Actions workflow invoked.

Local commands (not executed):
- php -l src/CausalWorldModel.php
- php -l src/Memory/CausalTraceInventoryProvider.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al652_causal_trace_inventory_provider.php
- php tests/al652_causal_trace_inventory_provider.php
