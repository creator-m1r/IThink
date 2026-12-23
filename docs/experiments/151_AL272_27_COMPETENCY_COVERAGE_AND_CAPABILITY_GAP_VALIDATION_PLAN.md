# EXP-151 — AL-272-27 Competency Coverage and Capability Gap Validation Plan

**Status:** NOT_STARTED  
**Execution:** NOT RUN  
**Implementation:** NOT IMPLEMENTED  
**CI/GitHub Actions:** NOT INVOKED

## 1. Objective

Validate multidimensional capability coverage and gap classification for a pinned goal/context snapshot. The test plan explicitly separates specification, registry, implementation, verification, test execution, evidence, applicability, authorization and runtime availability.

## 2. Required fixtures

- A goal with mandatory, optional and conditional requirements.
- An underspecified goal and an unknown conditional predicate.
- A pinned operation/skill identity and registry snapshot.
- A skill documented but not registered.
- A registered skill with no implementation.
- An implementation with no test specification.
- A test specification with no execution record.
- A failed test and a stale test result.
- A passing test whose scope does not include the requested context.
- A composition with incompatible component contracts.
- Missing/conflicting ownership examples.
- Conflicting evidence and unpinned fixtures.
- Authorization absent, pending and explicitly denied.
- Runtime present, unavailable, stale and resource-insufficient cases.
- AL-271 routing regression mapping.

## 3. Validation scenarios

1. A vague goal returns GOAL_UNDERSPECIFIED.
2. Original goal wording and provenance are preserved.
3. Mandatory requirements remain distinguishable from optional requirements.
4. Conditional requirements use explicit predicates.
5. Unknown activation predicate remains unresolved.
6. Requirement with no operation identity yields OPERATION_IDENTITY_MISSING.
7. Similar title cannot establish operation identity.
8. Missing positive scope yields OPERATION_SCOPE_INCOMPLETE.
9. Missing negative scope is reported as incomplete where required.
10. Missing owner yields OWNER_MISSING.
11. Conflicting primary owners yield OWNER_CONFLICT.
12. Context-ambiguous ownership yields OWNER_CONTEXT_AMBIGUOUS.
13. Reviewer is not counted as primary owner.
14. Executor is not counted as primary owner by default.
15. Incompatible interface yields CONTRACT_INCOMPATIBLE.
16. Missing dependency yields DEPENDENCY_MISSING.
17. Dependency cycle is detected.
18. Documented skill with no registry entry is not registered.
19. README mention does not establish registration.
20. Registry entry with no implementation is not implemented.
21. Planned class name does not establish implementation.
22. Implementation version mismatch yields IMPLEMENTATION_VERSION_MISMATCH.
23. Missing test spec yields TEST_SPEC_MISSING.
24. Authored test without execution yields TEST_NOT_EXECUTED.
25. Failed test yields TEST_FAILED.
26. Test result without pinned fixture yields TEST_FIXTURE_UNPINNED.
27. CI configuration does not establish CI execution.
28. Passing test for an older implementation is stale.
29. Passing narrow-scope test does not prove broader applicability.
30. Evidence with missing provenance is insufficient.
31. Conflicting evidence yields EVIDENCE_CONFLICTING.
32. Expired evidence yields EVIDENCE_STALE.
33. Applicability outside verified envelope yields OUT_OF_SCOPE.
34. Unproven applicability yields APPLICABILITY_UNPROVEN.
35. Missing authorization yields AUTHORIZATION_MISSING.
36. Pending human approval yields HUMAN_APPROVAL_PENDING.
37. Explicit denial is preserved and blocks the applicable action.
38. Registered skill with unavailable executor yields RUNTIME_UNAVAILABLE.
39. Insufficient memory/compute/resource yields RESOURCE_INSUFFICIENT.
40. Component skills covered but composition unverified yields COMPOSITION_UNVERIFIED.
41. Only one unverified implementation creates SINGLE_POINT_OF_FAILURE.
42. Duplicate overlapping claims produce COVERAGE_OVERLAP_CONFLICT.
43. Unavailable canonical source yields SOURCE_UNAVAILABLE.
44. Incomplete source snapshot yields SNAPSHOT_INCOMPLETE.
45. Unknown status is never treated as CONFIRMED.
46. NOT_EVALUATED is never treated as CONFIRMED.
47. PARTIAL is never treated as full coverage.
48. NOT_REQUIRED requires a policy reference and reason.
49. MANDATORY uncovered requirement prevents GOAL_COVERAGE_CONFIRMED.
50. OPTIONAL gap does not block only when goal owner explicitly marked it optional.
51. Conditional requirement is included only when predicate is confirmed true.
52. Conditional requirement with unknown predicate prevents false assurance.
53. Goal-level result is BLOCKED when critical source or authority is unavailable.
54. Goal-level result is OUT_OF_SCOPE when context violates a confirmed boundary.
55. No scalar percentage is emitted by default.
56. Any optional score exposes numerator, denominator, weighting and exclusions.
57. Component-level coverage does not prove composite coverage.
58. Evidence is bound to exact source and implementation versions.
59. Material implementation change invalidates affected test evidence.
60. Material policy change triggers relevant re-evaluation.
61. Runtime availability is tied to timestamp and environment.
62. Historical reports remain accessible after recalculation.
63. Same pinned snapshot and evaluator produce identical normalized output.
64. Nondeterministic external probes are separated from deterministic audit output.
65. Remediation suggestions do not execute automatically.
66. Gap report does not mutate AL-073.
67. Gap report does not change AL-071 permissions.
68. Gap report does not dispatch runtime work through AL-028.
69. AL-121 remains owner of composition contract verification.
70. AL-050 remains owner of evidence lifecycle.
71. AL-271 candidate generation routes to AL-122-07/08.
72. AL-164 retains dynamic latent-state reconstruction.
73. AL-210 retains multi-method construct-validity scope.
74. AL-089 remains emergency authority/safe-stop.
75. AL-090 remains decommissioning/legacy lifecycle.
76. A documented algorithm is not automatically implemented or available.
77. A passed test does not automatically establish operational authorization.
78. An authorized action is not automatically technically correct.
79. A skill registered in one context is not automatically applicable in another.
80. Missing fields remain UNKNOWN or MISSING; no inferred defaults are inserted.

## 4. Acceptance criteria

- All 80 scenarios have expected outcomes specified before implementation.
- Every status transition has an admissible evidence rule.
- Coverage is reported as a per-requirement/per-dimension matrix.
- No default capability percentage is calculated.
- Mandatory, optional and conditional semantics are preserved.
- All gaps are typed and traceable.
- Source snapshots, versions and timestamps are pinned.
- The evaluator does not create skills, mutate registries, authorize actions or dispatch runtime work.
- No PASS status is assigned before execution against an identified implementation and fixture.
- PHP lint/tests and integration checks are recorded independently.
- GitHub Actions remain uninvoked unless explicitly authorized.

## 5. Execution record

| Activity | Status |
|---|---|
| Scenarios authored | 80 specified |
| Fixture creation | NOT_STARTED |
| Implementation | NOT_STARTED |
| PHP lint | NOT RUN |
| Focused tests | NOT RUN |
| Integration review | NOT_STARTED |
| GitHub Actions / CI | NOT INVOKED |
| Runtime activation | NOT AUTHORIZED |
