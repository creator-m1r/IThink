# EXP-656 — Recovery Dependency Closure Verification

**Status:** implementation and standalone test published; PHP runtime validation not executed.  
**Invariant:** `ITHINK_NO_SIMPLIFICATION=TRUE`.

- Computes incoming-edge transitive closure from explicit root IDs.
- Validates node descriptors, edge endpoints, duplicate identities and contradictory descriptors.
- Detects cycles using Kahn's algorithm; does not emit a false topological order for cyclic closures.
- Checks exact source creation revision and content digest bindings when present.
- Current upstream builder strips those optional edge bindings; this is explicitly reported as incomplete rather than inferred.
- Does not fetch payload bytes or independently prove their availability/integrity.
- Reports no recovery readiness, restore authority, execution authority or replay permission.
- 23 standalone assertions authored.
- GitHub Actions intentionally not invoked.

Runtime commands not executed:
- `php -l src/Memory/RecoveryDependencyClosureVerifier.php`
- `php -l tests/al656_recovery_dependency_closure_verifier.php`
- `php tests/al656_recovery_dependency_closure_verifier.php`
- `php tests/run.php`
