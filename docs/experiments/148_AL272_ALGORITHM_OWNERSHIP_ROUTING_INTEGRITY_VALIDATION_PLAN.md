# EXP-148 — AL-272 Algorithm Ownership and Routing Integrity Validation Plan

**Experiment ID:** EXP-148  
**Algorithm:** AL-AR04-272  
**Status:** NOT_STARTED  
**Maturity target:** S2 → S3 design gate  
**Execution:** no local test, runtime test, simulation or external experiment has been performed  
**GitHub Actions/CI:** NOT INVOKED

## 1. Objective

Validate the future AL-272 implementation against ownership, lifecycle, contract, provenance and route-graph integrity requirements. This plan is a test specification, not execution evidence.

The regression anchor is AL-271 / AL-241: the historical incorrect AL-089/AL-090 latent-factor route must not be treated as active; the corrected AL-122-07/08 ownership must be selected for latent common-cause candidate generation and model comparison. AL-164 and AL-210 retain their bounded downstream/supporting roles.

## 2. Fixture requirements

A deterministic fixture set must include:
- one complete immutable repository snapshot;
- canonical owner contracts with positive and negative scope;
- caller and target versions;
- route declarations and typed inputs/outputs;
- normative, supplemental and historical source records;
- a supersession chain and a deliberately broken supersession chain;
- a registry snapshot and implementation/test/index references;
- AL-271 / AL-241 regression documents;
- duplicate, ambiguous, missing and conflicting ownership cases;
- route graphs with acyclic, cyclic, dangling and unreachable nodes;
- explicit review-only and authorization-required edges.

Fixture evidence must be synthetic and must not be represented as real production activation or user authorization.

## 3. Validation scenarios

### Snapshot and source integrity
1. Complete snapshot with matching file hashes is accepted for audit.
2. Missing canonical source returns SOURCE_SNAPSHOT_INCOMPLETE.
3. Truncated source returns INCOMPLETE, not an inferred owner.
4. File changes during audit invalidate partial results.
5. A content hash mismatch returns SOURCE_CHANGED_DURING_AUDIT.
6. An index-only owner reference cannot establish canonical ownership.
7. A search excerpt cannot replace full canonical source inspection.
8. A historical source is classified separately from normative source.

### Identity and lifecycle
9. Unique stable owner ID resolves.
10. Duplicate owner ID with incompatible contracts is blocked.
11. Missing lifecycle status becomes UNKNOWN.
12. PROPOSED owner cannot receive runtime dispatch.
13. DEPRECATED owner cannot receive new dispatch.
14. SUPERSEDED owner cannot receive new dispatch.
15. ARCHIVED owner remains auditable but not dispatchable.
16. Explicit active owner with matching version can proceed.
17. Reused ID after archival is rejected.
18. Alias without canonical mapping remains unresolved.

### Scope and ownership
19. Exact operation-to-owner match is accepted.
20. Bounded match with declared constraints is accepted for review.
21. Operation outside positive scope returns SCOPE_MISMATCH.
22. Operation in negative scope is blocked.
23. Two primary owners for one operation return OWNER_AMBIGUOUS.
24. Explicit primary/supporting roles are distinguished.
25. Missing owner returns OWNER_NOT_FOUND.
26. Conflicting canonical ownership sources return OWNERSHIP_CONFLICT.
27. Fuzzy title similarity alone cannot certify a route.
28. Supporting reviewer cannot be promoted to primary owner by inference.

### Contract and version
29. Compatible caller/target contract versions pass.
30. Incompatible versions return VERSION_INCOMPATIBLE.
31. Missing required input field blocks.
32. Wrong input type blocks.
33. Missing provenance blocks when provenance is required.
34. Invalid unit or range blocks when constrained by contract.
35. Output schema mismatch blocks.
36. Output epistemic status stronger than permitted is rejected.
37. Partial output is not treated as complete output.
38. Runtime completion is not treated as independent verification.

### Lifecycle references and stale documentation
39. Valid supersession chain resolves to current owner.
40. Broken supersedes/superseded_by reciprocity is detected.
41. Supersession cycle is detected.
42. Historical reference with explicit warning is preserved and not dispatched.
43. Unmarked historical reference is flagged.
44. Stale README/index route is detected against canonical spec.
45. Stale PHP implementation mapping is detected.
46. Stale test expectation is detected.
47. Experiment plan that names a wrong owner is detected.
48. Corrected canonical spec with one stale dependent document returns CROSS_LAYER_DRIFT.

### Route graph and governance boundaries
49. Valid acyclic route graph is accepted.
50. Dangling target is blocked.
51. Unreachable active owner is reported without assuming it is invalid.
52. Unbounded cycle returns ROUTE_CYCLE.
53. Explicit bounded loop with termination invariant is eligible for review.
54. Route bypassing required review is blocked.
55. Review-only result cannot be dispatched as an execution command.
56. Route requiring human approval without approval reference is blocked.
57. AL-272 attempt to grant permission returns AUTHORITY_BYPASS.
58. AL-272 attempt to edit its own canonical contract is rejected.

### AL-271 / AL-241 regression
59. Unmarked AL-241 §16 claim routing latent factors to AL-089/AL-090 is blocked.
60. Marked historical §16 plus corrected §17 validates AL-271 route to AL-122-07/08, while retaining AL-164 and AL-210 bounded roles.

## 4. Acceptance criteria

- All 60 scenarios have explicit expected results before execution.
- No scenario is marked PASS until the exact fixture and implementation have been run.
- Blocking findings cannot be downgraded by summary generation.
- Every finding includes exact source identity, hash and location.
- Historical text is preserved, but never dispatched as current authority.
- No automated document mutation or runtime permission change occurs.
- AL-272 does not duplicate AL-073 registry or AL-121 contract execution responsibilities.
- AL-271 regression is correctly classified.
- PHP lint and focused harness results are recorded separately from CI.
- GitHub Actions remain prohibited unless the project owner explicitly authorizes a specific run.

## 5. Execution record

| Activity | Status |
|---|---|
| Test scenarios authored | 60 specified |
| Fixture implementation | NOT_STARTED |
| PHP implementation | NOT_STARTED |
| PHP lint | NOT RUN |
| Focused test harness | NOT RUN |
| Integration test | NOT RUN |
| Independent review | NOT_STARTED |
| GitHub Actions/CI | NOT INVOKED |
| Runtime enforcement | NOT AUTHORIZED |

