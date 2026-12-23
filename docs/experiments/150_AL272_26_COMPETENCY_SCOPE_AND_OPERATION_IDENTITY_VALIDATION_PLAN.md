# EXP-150 — AL-272-26 Competency Scope and Operation Identity Validation Plan

**Status:** NOT_STARTED  
**Execution:** NOT RUN  
**Implementation:** NOT IMPLEMENTED  
**CI/GitHub Actions:** NOT INVOKED

## 1. Objective

Validate operation identity, semantic granularity, scope decomposition and ownership mapping without creating a competing AL-073 registry or altering AL-121 composition authority.

## 2. Fixture requirements

- Exact source statements with provenance and context.
- Existing skill definitions and versions from a pinned AL-073 snapshot.
- Existing operation identifiers, if any, from canonical sources.
- Parent/child operation candidates with typed relations.
- Positive and negative scope examples.
- Examples of atomic operations, composite operations, procedure steps, skill capabilities, task instances and unresolved records.
- AL-271/AL-241 routing regression fixture.
- Ambiguous aliases, duplicate IDs, stale versions and incomplete contracts.

## 3. Validation scenarios

1. Distinguish Task from Operation.
2. Distinguish Operation from Skill.
3. Distinguish Procedure from Operation.
4. Distinguish Composition from a primitive operation.
5. Preserve exact source wording and provenance.
6. Missing action remains an unresolved slot.
7. Missing object remains an unresolved slot.
8. Missing output contract prevents certification.
9. Missing preconditions remain UNKNOWN.
10. Missing postconditions remain UNKNOWN.
11. Lexical similarity cannot merge operation identities.
12. Same name with different contracts yields distinct identities or conflict.
13. Different names with identical governed identity resolve through explicit alias only.
14. Retired ID cannot be reused.
15. Compatible contract revision creates an explicit new version.
16. Material semantic boundary change requires a new identity proposal.
17. Alias cycles are detected.
18. Alias direction and provenance are validated.
19. Compound verbs generate decomposition candidates.
20. Child with independent input/output and completion criteria may qualify as an operation.
21. Child without independent contract remains a procedure step.
22. Workflow with coordinated branches may remain a composition.
23. Over-decomposition is flagged.
24. Under-decomposition across distinct authority boundaries is flagged.
25. Child scope cannot exceed parent scope silently.
26. Parent-child coverage gaps are reported.
27. Parent-child overlap is reported.
28. Typed relation direction is enforced.
29. Untyped relation is rejected or marked unresolved.
30. Relation source and target versions are preserved.
31. Positive scope is required for scope certification.
32. Negative scope blocks an excluded operation.
33. Domain label alone cannot certify ownership.
34. Reviewer is not promoted to primary owner.
35. Supporting executor is not promoted to primary owner.
36. One skill may own multiple operations without ID collision.
37. Multiple primary owners in the same context create OWNER_CONFLICT.
38. Context-partitioned ownership is accepted only with explicit boundaries.
39. Missing owner returns OWNER_MISSING.
40. Unresolved context returns OWNER_CONTEXT_AMBIGUOUS.
41. AL-121 composition edge is not misread as canonical ownership.
42. Maturity is not treated as implementation status.
43. Authored tests are not treated as executed tests.
44. Historical references remain visible but not current.
45. Supersession does not delete prior identity history.
46. AL-271 latent-factor candidate generation maps to AL-122-07/08.
47. AL-164 retains dynamic latent-state reconstruction.
48. AL-210 retains multi-method construct-validity scope.
49. AL-089 remains emergency authority/safe-stop, not latent-factor candidate owner.
50. AL-090 remains decommissioning/legacy lifecycle, not latent-factor candidate owner.
51. Route certification does not grant runtime permission.
52. Proposed decomposition cannot promote itself to canonical.
53. Unknown evidence remains UNKNOWN.
54. Incomplete source snapshot returns INCOMPLETE.
55. Existing AL-073 SkillDefinition remains unchanged.
56. No second canonical skill registry is created.

## 4. Acceptance criteria

- All 56 scenarios have expected outcomes specified before implementation.
- No PASS status is assigned before execution against an identified implementation and pinned fixture.
- All operation identity and relation claims are traceable to exact sources.
- No inference from numeric IDs, filenames or titles can establish ownership.
- Granularity decisions preserve both supporting evidence and unresolved objections.
- No canonical registry mutation, SQL migration or runtime API is introduced without owner approval.
- Local PHP lint and test execution are recorded independently from specification authoring.
- GitHub Actions remain uninvoked unless explicitly authorized.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 56 specified |
| Fixture creation | NOT_STARTED |
| Implementation | NOT_STARTED |
| PHP lint | NOT RUN |
| Focused tests | NOT RUN |
| Integration review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Runtime activation | NOT AUTHORIZED |
