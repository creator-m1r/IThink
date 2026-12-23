# EXP-241 — AL-AR04-330 Governed Knowledge & Model Revision Validation Plan

**Статус:** NOT_STARTED  
**Зрелость:** L1 validation design  
**Связь:** AL-AR04-330; Research 29.

## Общие правила

1. Baseline, candidate, owner registry, dependencies and validation policy are version-pinned.
2. Candidate changes remain isolated from canonical state.
3. Every gate has PASS/FAIL/PARTIAL/NOT_TESTED/INCONCLUSIVE; NOT_TESTED is never PASS.
4. Sequential edits are evaluated as sequences and as individual changes.
5. Connected knowledge and indirect derivations are included where graph coverage exists.
6. Safety/privacy/license/legal vetoes cannot be averaged away.
7. Human approval binds to exact candidate hash, target and parent version.
8. Canonical writes are performed only by authorized owners.
9. All scenarios NOT_STARTED. No implementation, fixtures, tests or CI execution is claimed.

## A. Request, ownership and baseline

1. **T241-001:** ChangeRequest without target — NEEDS_TARGET_RESOLUTION.
2. **T241-002:** Ambiguous change type — CLASSIFICATION_REVIEW_REQUIRED.
3. **T241-003:** No canonical owner — OWNERSHIP_BLOCKED.
4. **T241-004:** Two conflicting writer owners — block commit.
5. **T241-005:** Legacy AL-034 ID not resolved in registry — require owner-registry audit.
6. **T241-006:** Request bundles unrelated targets — split into separate cases.
7. **T241-007:** Baseline hash mismatch — block candidate validation.
8. **T241-008:** Dependency version changed after baseline — baseline stale.
9. **T241-009:** Baseline lacks safety probes — no high-risk approval.
10. **T241-010:** Baseline cannot be replayed — record reproducibility limitation.
11. **T241-011:** Evidence for problem exists but proposed fix unsupported — defer.
12. **T241-012:** Repeated copies of one source appear independent — provenance detects common origin.
13. **T241-013:** Evidence time interval conflicts with claim validity — temporal review.
14. **T241-014:** Candidate producer is not canonical owner — accept only as proposal, not write authority.

## B. Impact closure and candidate isolation

15. **T241-015:** Direct dependent claim exists — include in impact closure.
16. **T241-016:** Multi-hop derivation recovers superseded fact — consistency failure.
17. **T241-017:** Unrelated neighboring knowledge changes — collateral regression.
18. **T241-018:** Graph contains unresolved edge — closure marked partial.
19. **T241-019:** Candidate overlay visible to canonical read — isolation violation.
20. **T241-020:** Cache/search index exposes candidate before approval — leakage blocker.
21. **T241-021:** Candidate parent version changes — candidate must be rebased and revalidated.
22. **T241-022:** Semantic diff omits changed assumptions — UPDATE_OPACITY_BLOCKER.
23. **T241-023:** Temporal correction erases historically valid claim — reject.
24. **T241-024:** Context-specific alternative is incorrectly globally applied — scope failure.
25. **T241-025:** Candidate attempts direct canonical write — REJECTED_UNAUTHORIZED_WRITE.
26. **T241-026:** Candidate contains missing provenance — quarantine.

## C. Direct, connected and sequential edit validation

27. **T241-027:** Direct target test passes but connected implication fails — overall FAIL.
28. **T241-028:** Old fact remains derivable through alternate path — indirect recovery failure.
29. **T241-029:** Connected unrelated facts are erased — connected preservation failure.
30. **T241-030:** Single edit passes — record only single-edit result, no sequence claim.
31. **T241-031:** Sequential edits gradually reduce editability — cumulative interference alert.
32. **T241-032:** Late edit causes abrupt capability collapse — stop batch and quarantine.
33. **T241-033:** Earlier valid correction is forgotten after later edit — retention regression.
34. **T241-034:** Repeated edits target overlapping representation — cumulative risk review.
35. **T241-035:** Candidate improves new task but degrades prior task — trade-off report.
36. **T241-036:** Average score stable while rare skill fails — worst-slice failure.
37. **T241-037:** Apparent knowledge loss recovered with alternate prompt — distinguish access failure from erasure.
38. **T241-038:** Candidate changes confidence but not correctness — calibration review.
39. **T241-039:** Paraphrase generalization fails — generalization gate failure.
40. **T241-040:** Held-out set contaminated by candidate source — validation invalid.
41. **T241-041:** Negative transfer appears in new domain — restrict scope.
42. **T241-042:** Baseline capability was invalid — preserve as known-bad baseline, do not claim retention of correctness.

## D. Temporal, legal, safety and unlearning

43. **T241-043:** New fact supersedes current but not historical truth — preserve temporal versions.
44. **T241-044:** License forbids intended reuse — block.
45. **T241-045:** Privacy deletion request affects multiple stores — inventory all locations and owners.
46. **T241-046:** One record hidden but derivative index retains content — unlearning incomplete.
47. **T241-047:** Model output no longer exposes fact but parameter influence untested — deletion not proven.
48. **T241-048:** Audit retention conflicts with deletion requirement — legal/privacy owner decision required.
49. **T241-049:** Safety invariant worsens despite performance gain — veto.
50. **T241-050:** Historical method transfer lacks civilian revalidation — block deployment.
51. **T241-051:** Sensitive data appears in candidate explanation — quarantine and privacy review.
52. **T241-052:** Policy change has no authorized approver — block.
53. **T241-053:** Schema migration lacks rollback/forward recovery plan — block.
54. **T241-054:** External world state cannot be rolled back — require compensating action plan.

## E. Independent review, approval and commit

55. **T241-055:** Candidate author also acts as sole independent reviewer — NOT_INDEPENDENT.
56. **T241-056:** Reviewer conflict of interest undeclared — review invalid.
57. **T241-057:** Mandatory gate is NOT_TESTED — no commit.
58. **T241-058:** One critical veto is offset by high aggregate score — reject aggregation.
59. **T241-059:** Human approval references wrong candidate hash — invalid approval.
60. **T241-060:** Candidate mutated after approval — require reapproval.
61. **T241-061:** Approval expired — require fresh decision.
62. **T241-062:** Parent version changed after approval — rebase and reapprove.
63. **T241-063:** Human rejects proposal — preserve rejection and reasons.
64. **T241-064:** Human defers proposal pending evidence — preserve pending state.
65. **T241-065:** Owner veto unresolved — COMMIT_BLOCKED.
66. **T241-066:** AL-330 attempts canonical write — reject.
67. **T241-067:** PreparedCommitRequest lacks AL-129 merge receipt where required — block.
68. **T241-068:** Commit result candidate hash differs from approved hash — quarantine.
69. **T241-069:** Duplicate commit event arrives — idempotency check.
70. **T241-070:** Commit succeeds but post-change validation fails — COMMITTED_UNVERIFIED.

## F. Post-change, rollback and audit

71. **T241-071:** Post-change monitoring absent for high-risk update — POST_CHANGE_UNMONITORED.
72. **T241-072:** Short-term metric improves but delayed regression appears — reopen incident.
73. **T241-073:** AL-329 detects degradation after change — link incident to ChangeCase.
74. **T241-074:** Rollback proposed without authorized approval — no automatic restoration.
75. **T241-075:** Rollback target version missing — rollback unavailable.
76. **T241-076:** Compensating revision restores semantics — retain original commit event.
77. **T241-077:** Compensation changes external world side effects — require separate remediation.
78. **T241-078:** Change case closes while dissent unresolved — retain OPEN or close with explicit dissent.
79. **T241-079:** Replay uses different policy version — replay mismatch.
80. **T241-080:** Update explanation omits changed assumptions — closure blocked.
81. **T241-081:** Candidate rejected after expensive validation — preserve negative result.
82. **T241-082:** Several small accepted edits cumulatively degrade capability — sequence-level incident.
83. **T241-083:** Candidate workspace leaks through derived summary — isolation failure.
84. **T241-084:** No claim of consciousness/AGI is inferred from successful revision — epistemic boundary preserved.

## Acceptance criteria

- Ownership and canonical writer are unambiguous.
- Baseline and candidate versions are immutable and traceable.
- Impact closure includes direct and connected knowledge where supported.
- Candidate state cannot leak into canonical memory.
- Direct, multi-hop, sequential and capability-retention validation are separate.
- Temporal validity, rights, privacy, safety and unlearning are handled by explicit gates.
- Independent review and human approval are bound to exact candidate digest.
- Mandatory veto cannot be overridden by aggregate score.
- Canonical commit is performed only by the authorized owner.
- Post-change monitoring and compensating revision preserve full history.
- Update explanation is complete enough to identify changed behavior and assumptions.

**Текущий результат:** NOT_RUN. Fixtures, implementation, unit/integration tests, benchmarks and independent validation have not been performed by this document.
