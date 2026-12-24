# EXP-649 — Knowledge Dependency Provider

**Status:** source adapter and standalone validation fixture added; runtime not executed.  
**Invariant:** ITHINK_NO_SIMPLIFICATION=TRUE.

1. Uses existing append-only dependency table and repository.
2. Enumerates all rows or explicitly reports truncation.
3. Preserves source/dependent kinds, IDs and optional versions.
4. Preserves stored edge direction.
5. Preserves typed relation.
6. Emits edges only with explicit evidence reference.
7. Retains missing-evidence declarations as unresolved.
8. Does not fabricate endpoint content metadata.
9. Does not fabricate endpoint graph nodes.
10. Distinguishes row enumeration completeness from graph coverage completeness.
11. Declares local SQLite read transaction semantics.
12. Does not claim cross-store atomic snapshot.
13. Performs no writes to the dependency event ledger.
14. Optional gateway injection preserves old constructor calls.
15. Coordinator registers knowledge_store when adapter is supplied.
16. Five other domains remain explicit gaps.
17. Limit plus one detects truncation.
18. Invalid revision is rejected.
19. Excessive limit is rejected.
20. No GitHub Actions workflow is invoked.

Local commands (not executed):
- php -l src/Memory/KnowledgeDependencyRepository.php
- php -l src/Memory/KnowledgeDependencyRepositoryInventoryProvider.php
- php -l src/Brain/Hippocampus/UnifiedMemoryGateway.php
- php -l tests/al649_knowledge_dependency_provider.php
- php tests/al649_knowledge_dependency_provider.php
