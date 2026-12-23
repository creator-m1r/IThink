# EXP-243 — AL-AR04-332 Learning Episode Interoperability Validation Plan

**Статус:** NOT_STARTED  
**Зрелость:** L1 validation design  
**Связь:** AL-AR04-332; Research 31.

## General rules

- All owner interactions are mocked until explicit integration approval.
- Every test binds canonical owner IDs, exact schema versions and immutable refs.
- AL-332 is tested for transport/lifecycle correctness only, never learning efficacy.
- NOT_RUN, PARTIAL, FAILED, CANCELLED, UNKNOWN and COMPLETED are distinct.
- No live practice, retrieval, model training, memory mutation or CI is run by this plan.

## A. Identity and ownership

1. **T243-001:** Existing root episode is reused for retry — no duplicate root.
2. **T243-002:** Same intention arrives concurrently — deterministic identity conflict handling.
3. **T243-003:** Child segment missing root ID — reject.
4. **T243-004:** Segment maps to two canonical owners — NO_CANONICAL_OWNER.
5. **T243-005:** Unknown procedure type — stop before dispatch.
6. **T243-006:** Skill ID is not canonical — reject local duplicate.
7. **T243-007:** Capability ID is created by AL-332 — authority violation.
8. **T243-008:** Retry changes idempotency digest — treat as a new request only after owner review.
9. **T243-009:** Child segment has wrong parent — quarantine.
10. **T243-010:** Owner version unavailable — defer.

## B. Envelope and immutable plan binding

11. **T243-011:** Required envelope fields present — schema valid.
12. **T243-012:** Unknown mandatory schema version — SCHEMA_INCOMPATIBLE.
13. **T243-013:** Plan ref missing — PLAN_NOT_BOUND.
14. **T243-014:** Plan changes after segment dispatch — preserve old snapshot and create successor relation.
15. **T243-015:** Route step ID does not belong to plan version — reject.
16. **T243-016:** Digest does not match payload — reject.
17. **T243-017:** Semantically meaningful field silently dropped by adapter — conformance failure.
18. **T243-018:** Optional unknown field — preserve or reject by declared compatibility policy.
19. **T243-019:** Two segments share same root but different objectives — retain separate goals.
20. **T243-020:** Episode reconstruction uses mutable current plan instead of pinned plan — fail.

## C. Scope, consent, authorization and prerequisites

21. **T243-021:** Scope matches sender/recipient — allow handoff.
22. **T243-022:** Domain scope expands without owner approval — block.
23. **T243-023:** Consent expired before delayed retrieval — WAITING_FOR_CONSENT.
24. **T243-024:** Consent belongs to another episode — reject.
25. **T243-025:** Authorization allows observation but request asks execution — block.
26. **T243-026:** Safety policy version changed — revalidate.
27. **T243-027:** Prerequisite evidence missing — WAITING_FOR_PREREQUISITE.
28. **T243-028:** Prerequisite status unknown — not satisfied.
29. **T243-029:** Prerequisite evidence expired — request canonical refresh.
30. **T243-030:** Learner declines — DECLINED, no coercive retry.

## D. Typed handoff and receipts

31. **T243-031:** Valid request to AL-019 — dispatch with exact SkillVersion ref.
32. **T243-032:** Valid retrieval request to AL-216 — preserve cue/session refs.
33. **T243-033:** Assessment handoff to AL-331 — preserve manifest, no rescoring.
34. **T243-034:** Receipt recipient differs from target owner — RECEIPT_INVALID.
35. **T243-035:** Receipt handoff ID mismatch — quarantine.
36. **T243-036:** Receipt omits accepted scope — reject or require owner correction.
37. **T243-037:** Owner returns DEFERRED — remain pending.
38. **T243-038:** Owner returns PARTIAL — keep partial status.
39. **T243-039:** Owner returns COMPLETED without output refs — invalid receipt.
40. **T243-040:** Owner returns FAILED with typed reason — preserve reason.

## E. Idempotency, retry and unknown outcome

41. **T243-041:** Duplicate request with same digest — one execution.
42. **T243-042:** Acknowledgement lost after execution — query owner, do not blindly retry.
43. **T243-043:** Transport failed before dispatch — safe retry under contract.
44. **T243-044:** Owner cannot determine whether side effect occurred — HANDOFF_OUTCOME_UNKNOWN.
45. **T243-045:** Retry after confirmed no execution — preserve same idempotency identity.
46. **T243-046:** Retry changes task content — new segment/request required.
47. **T243-047:** Two receipts claim conflicting terminal outcomes — owner conflict.
48. **T243-048:** Late receipt arrives after expiry — reconcile, do not overwrite terminal history.

## F. Planned vs actual and temporal fidelity

49. **T243-049:** Planned interval differs from actual interval — record deviation.
50. **T243-050:** Scheduled event exists without execution — not practice completion.
51. **T243-051:** Actual task order differs — preserve actual order.
52. **T243-052:** Actual feedback timing differs — record deviation.
53. **T243-053:** Clock skew affects elapsed interval — mark time uncertainty.
54. **T243-054:** Pause duration omitted — incomplete attestation.
55. **T243-055:** Delayed retrieval occurs outside planned window — owner interprets impact.
56. **T243-056:** Repeated attempt has new hint level — separate assistance condition.
57. **T243-057:** Tool unavailable during practice — execution deviation.
58. **T243-058:** Resource usage differs from reservation — route to resource owner.
59. **T243-059:** Session overlaps another episode — preserve distinct roots and relation.
60. **T243-060:** Planned task count differs from actual — partial reconciliation.

## G. Assistance, feedback and evidence lineage

61. **T243-061:** Full scaffolding used — assisted evidence only.
62. **T243-062:** No hint used — record independent attempt, not mastery.
63. **T243-063:** Feedback supplied before a second attempt — distinguish post-feedback attempt.
64. **T243-064:** Learner self-report only — self-reported evidence.
65. **T243-065:** Assessment receipt references different task set — lineage mismatch.
66. **T243-066:** Practice event has no canonical trace ref — evidence gap.
67. **T243-067:** Delayed retention missing — RETENTION_NOT_ASSESSED.
68. **T243-068:** Transfer test uses same surface example — transfer status remains owner-defined.
69. **T243-069:** Evidence owner changes after run — preserve original source owner/version.
70. **T243-070:** One evidence ref is reused across incompatible scopes — reject or flag.

## H. Pause, resume, cancellation and failure

71. **T243-071:** Pause accepted — PAUSED_RESUMABLE.
72. **T243-072:** Resume token expired — create successor episode.
73. **T243-073:** Consent revoked during pause — block resume.
74. **T243-074:** Prerequisite changed during pause — revalidate.
75. **T243-075:** Cancellation requested — CANCEL_REQUESTED, not terminal.
76. **T243-076:** Owner confirms cancellation — CANCELLED.
77. **T243-077:** Owner cancellation outcome unknown — retain uncertainty.
78. **T243-078:** Owner failed after partial execution — preserve completed child segments.
79. **T243-079:** Compensation requested — route to original owner.
80. **T243-080:** Compensation denied — preserve original failure and denial.

## I. Reconciliation, publication and governance

81. **T243-081:** Events arrive out of order — reconstruct by event time and preserve observation time.
82. **T243-082:** Orphan event lacks episode ref — quarantine and request provenance.
83. **T243-083:** Two owners disagree on skill version — freeze dependent transition.
84. **T243-084:** Episode closes while owner acknowledgement missing — suspend or close-with-explicit-gap only under policy.

## Acceptance criteria

- Existing owners remain canonical and no learning procedure is duplicated.
- Episode root/segment identity is stable and idempotent.
- All handoffs are typed, versioned and scope/consent bound.
- Planned and actual execution are separate.
- Partial, pause, cancellation and unknown outcome are represented without false terminal claims.
- Evidence is linked by canonical references and maturity labels.
- Reconciliation is read-only; owners decide epistemic and competency outcomes.
- No schedule, practice strategy, assessment score or memory record is modified by AL-332.

**Current result:** NOT_RUN. Implementation, fixtures, tests, benchmarks and independent validation have not been performed.
