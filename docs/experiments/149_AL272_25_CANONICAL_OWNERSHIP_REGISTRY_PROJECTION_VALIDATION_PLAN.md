# EXP-149 — AL-272-25 Canonical Ownership Registry Projection Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-272-25 L1/S2 → implementation design review  
**Execution:** NOT RUN  
**CI/GitHub Actions:** NOT INVOKED

## 1. Objective

Validate that a future AL-272-25 projection reads the existing AL-073 Skill Registry without duplicating or mutating canonical registry authority.

## 2. Fixture prerequisites

- Pinned AL-073 registry snapshot, if the interface supports it.
- Exact SkillDefinition records and versions.
- Canonical skill source documents and hashes.
- Ownership assertions with positive and negative scope.
- Role-separated primary, supporting, reviewer and advisor examples.
- AL-121 composition records.
- Implementation, test and experiment references with independent status fields.
- AL-271 / AL-241 corrected and historical fixtures.
- At least one incomplete registry snapshot and one source hash mismatch.

If the actual AL-073 registry interface cannot supply a stable snapshot, the test must verify an INCOMPLETE outcome rather than simulate a production capability.

## 3. Validation scenarios

1. Exact SkillDefinition identity and version are preserved.
2. No second skill ID namespace is created.
3. Duplicate skill IDs with conflicting versions are flagged.
4. Missing canonical skill source remains unresolved.
5. A registry record is not inferred from README text.
6. Domain label alone cannot establish operation ownership.
7. Exact positive scope can support an ownership match.
8. Missing positive scope returns REVIEW_REQUIRED or INCOMPLETE.
9. Negative scope blocks a route.
10. Supporting executor is not promoted to primary owner.
11. Reviewer is not promoted to primary owner.
12. Advisor is not promoted to executor.
13. Duplicate primary owners are flagged.
14. Conflicting canonical assertions are preserved and blocked.
15. Ownership assertion binds exact skill version.
16. Contract hash mismatch is detected.
17. Missing contract hash remains UNKNOWN.
18. Registry lifecycle is used only if canonical source exposes it.
19. Missing lifecycle is not converted to ACTIVE.
20. Maturity is not interpreted as runtime activation.
21. Test authoring is not interpreted as test execution.
22. Implementation status is not inferred from a specification.
23. AL-121 composition records are not treated as canonical skill registry records.
24. A changed registry snapshot invalidates the projection.
25. A changed source hash invalidates dependent projection records.
26. A stale historical ownership assertion is not dispatched.
27. AL-271 resolves latent-factor candidate generation to AL-122-07/08.
28. AL-089 and AL-090 are rejected as out-of-scope for latent-factor candidate generation.
29. AL-164 retains dynamic latent-state reconstruction scope.
30. AL-210 retains bounded multi-method construct-validity scope.
31. Projection cannot mutate the AL-073 registry.
32. Projection cannot invoke a runtime skill.
33. Projection cannot grant authorization.
34. Incomplete registry snapshot returns INCOMPLETE.
35. Unknown fields remain explicit and are not filled by heuristic inference.
36. Route certification remains distinct from runtime invocation and AL-071 authorization.

## 4. Acceptance criteria

- All 36 scenarios have expected outcomes specified before execution.
- No scenario is marked PASS until executed against an identified implementation and pinned fixture.
- Canonical AL-073 identities and versions remain unchanged.
- Every projection field is traceable to a source or explicitly UNKNOWN.
- No schema, table or runtime endpoint is added without AL-073 owner approval.
- The AL-271 regression is correctly resolved.
- PHP lint and local test outcomes are recorded separately.
- GitHub Actions remain uninvoked unless explicitly authorized.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 36 specified |
| Fixture creation | NOT_STARTED |
| Implementation | NOT_STARTED |
| PHP lint | NOT RUN |
| Focused tests | NOT RUN |
| Integration review | NOT_STARTED |
| CI/GitHub Actions | NOT INVOKED |
| Runtime activation | NOT AUTHORIZED |
