# EXP-650 — Procedure Registry Inventory

**Status:** read-only provider and fixture added; PHP runtime not executed.  
**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.

1. Uses actual ProcedureRegistry.descriptors().
2. Preserves sorted descriptor inventory.
3. Preserves procedure ID and version.
4. Hashes canonical descriptor payload.
5. Reconciles descriptor count with registry count.
6. Detects enumeration truncation.
7. Does not execute procedures.
8. Does not mutate registry membership.
9. Does not claim registration means verified capability.
10. Does not fabricate lifecycle metadata or graph nodes.
11. Separates inventory enumeration from dependency graph completeness.
12. Declares in-process enumeration consistency.
13. Integrates as optional gateway injection.
14. Coordinator reports other missing providers.
15. Rejects invalid source revision and excessive limits.
16. No GitHub Actions workflow is invoked.

Local commands (not executed):
- php -l src/Memory/ProcedureRegistryInventoryProvider.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al650_procedure_registry_provider.php
- php tests/al650_procedure_registry_provider.php
