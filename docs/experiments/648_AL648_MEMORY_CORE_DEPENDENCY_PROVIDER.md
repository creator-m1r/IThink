# EXP-648 — Memory Core Dependency Provider

**Status:** implementation and executable fixture committed; PHP execution not performed.  
**Rule:** ITHINK_NO_SIMPLIFICATION=TRUE.

1. Adapter reads the real Memory Core repository.
2. Every immutable version is separately enumerated.
3. Exact version identifiers are preserved.
4. Only explicit typed dependency references become edges.
5. Edge direction is prerequisite version → dependent version.
6. Evidence references are preserved.
7. Local SQLite read-transaction semantics are declared.
8. Cross-store checkpoint binding is coordinator-asserted, not atomic.
9. Outer content hash is independently verified.
10. Inner payload hash is independently verified.
11. Missing dependency metadata blocks complete coverage.
12. Unresolved versions are retained with findings.
13. LIMIT+1 detects truncated enumeration.
14. Total and returned version counts are distinct.
15. Read-only export creates no memory events.
16. Coordinator invokes only registered providers.
17. Missing domains are listed, not filled with fabricated receipts.
18. Five unavailable providers keep overall collection incomplete.
19. Invalid revision is rejected.
20. Excessive enumeration limit is rejected.
21. Provider errors remain observable.
22. No GitHub Actions workflow is invoked.

Local commands (not executed):
- php -l src/Memory/MemoryRepository.php
- php -l src/Memory/DependencyInventoryDomainProvider.php
- php -l src/Memory/MemoryRepositoryDependencyInventoryProvider.php
- php -l src/Memory/DependencyInventoryProviderCoordinator.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al648_memory_core_dependency_provider.php
- php tests/al648_memory_core_dependency_provider.php
