# AL-AR04-435 — Invariants and Read-only State Projections

Companion to [AL-AR04-435](../architecture/00AR-04_AL-AR04-435_SELF_AWARENESS_OF_KNOWLEDGE_EPISTEMIC_STATE_METACOGNITIVE_INTELLIGENCE.md). Design constraints only; runtime enforcement is not claimed.

## 63 invariants

1. Every claim has a stable ID and explicit revision.
2. Every revision preserves proposition snapshot and scope.
3. Meaning-changing edits create a revision or linked variant.
4. Decomposition preserves original logical form.
5. A source report is not independent verification.
6. Observation, report, derivation, inference, hypothesis, assumption, belief and accepted knowledge remain distinct.
7. Unknown, unassessed, unavailable, stale, disputed, refuted and out-of-scope remain distinct.
8. Not-applicable requires an applicability rationale.
9. Fluency, repetition, familiarity and consensus cannot alone promote knowledge.
10. Accepted status references a versioned policy.
11. Evidence binding references exact evidence revision.
12. Evidence polarity is relative to exact claim revision.
13. Relevance and scope match are recorded.
14. Unknown source dependence is not treated as independence.
15. Copied citations do not count as independent replications.
16. Provenance completeness does not imply truth.
17. Missing provenance is exposed, never fabricated.
18. Superseded, revoked and inaccessible sources retain historical status.
19. Historical and present validity are distinct.
20. Narrow evidence cannot silently support a broader claim.
21. Domain transfer requires evidence or remains a hypothesis.
22. Confidence is bound to proposition, task, time and reference class.
23. No scalar confidence replaces the independent assessment vector.
24. Incompatible protocols are not averaged without validation.
25. Confidence and correctness remain distinct.
26. Evidence support and logical validity remain distinct.
27. Completeness and truth remain distinct.
28. Reproducibility and truth remain distinct.
29. Competence assertions reference tested task-condition regions.
30. Untested competence regions remain unassessed.
31. Tool-assisted performance is distinguished from direct capability.
32. Competence is not automatically inherited across domains.
33. Fluent repetition alone does not establish understanding.
34. Every asserted understanding component references a test.
35. Missing critical prerequisites block COMPLETE understanding.
36. Explanation without matching trace is not a faithful causal trace.
37. Audited inference identifies premises and procedure version.
38. Missing intermediate steps yield indeterminate audit.
39. Independent reproduction requires evidence of independence.
40. Failed reproduction is preserved after later success.
41. Contradiction cases preserve exact revisions.
42. Temporal/scope differences are checked before logical contradiction.
43. Majority vote alone cannot resolve evidence conflict.
44. Minority evidence remains accessible to authorized reviewers.
45. Completeness is measured against explicit task contract.
46. Missing mandatory requirements cannot yield COMPLETE.
47. No detected contradiction does not prove consistency.
48. Bounded search does not prove absence of unknown unknowns.
49. Every gap has detection method or suspected/unassessed status.
50. Gap closure requires evidence or documented inapplicability.
51. Answer disposition is bounded by current epistemic snapshot.
52. Material limitations and conflicts are not omitted from consequential answers.
53. Abstention considers cost/risk of waiting.
54. Repeated computation without new information cannot loop indefinitely.
55. Error correction preserves prior state and downstream dependencies.
56. One anomaly cannot silently rewrite a general rule.
57. General learning claims require held-out/regression evidence.
58. Self-assessment does not certify evaluator quality.
59. Self-model snapshot states cutoff, scope, limitations and source revisions.
60. Partial snapshots are labelled partial.
61. AL-435 creates no second knowledge graph and duplicates no AL-105/107 estimator.
62. AL-435 proposals bypass no planning, authorization, safety or execution owner.
63. No AL-435 record proves consciousness or subjective experience.

## 10 read-only projections

All are derived, versioned, permission-filtered and read-only; none is a separate source of truth.

1. **EP435-P01 Claim State:** claim/revision, proposition, status, scope, validity, assessment and unresolved obligations.
2. **EP435-P02 Evidence Lineage:** bindings, source revisions, derivation path, actors/activities, integrity and provenance gaps.
3. **EP435-P03 Assessment Vector:** evidence, logic, completeness, freshness, applicability, uncertainty, reproducibility, contradiction, understanding, competence, provenance and evaluator quality, each with status/protocol.
4. **EP435-P04 Knowledge Gap Map:** kind, affected claims/tasks, detection coverage, impact rationale, candidate information actions, owner and closure condition.
5. **EP435-P05 Competence Boundary:** tested regions, corpus, performance dimensions, failure modes, transfer status, unassessed regions and expiry.
6. **EP435-P06 Understanding Coverage:** definitions, semantics, relations, derivations, examples, counterexamples, boundaries, paraphrase and transfer tests.
7. **EP435-P07 Contradiction Register:** conflict clusters, revisions, polarity, scope/time, source dependence, alternatives and resolution state.
8. **EP435-P08 Inference Audit Trace:** premises, rule/version, intermediate states, replay recipe, findings and independent reproduction status.
9. **EP435-P09 Epistemic Decision:** task contract, allowed scope, gaps/risks, information request, disposition, rationale and restart trigger.
10. **EP435-P10 Self-model Snapshot:** supported knowledge, assumptions, hypotheses, unknown/unassessed/stale/unavailable/disputed regions, competence boundaries and blind spots at cutoff.

## Verdict vocabulary

PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. Verdicts apply only to a scenario and its evidence. Authoring a scenario is not executing it.
