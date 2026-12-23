# AL-511 — Инварианты и read-only представления

**Область:** EBAD/ECC; все статусы и представления производны от owner-owned records. Документ не вводит собственный canonical knowledge registry.

## 1. Инварианты

## Scope and identity
1. **INV511-001 — Scope and identity.** Every coverage assertion is pinned to one immutable contract revision and one intended use.
2. **INV511-002 — Scope and identity.** The audited domain, target population, operating environment and time horizon are explicit.
3. **INV511-003 — Scope and identity.** An unbounded request is labelled an open-scope review and cannot receive a completeness claim.
4. **INV511-004 — Scope and identity.** Every requirement retains its original wording and its normalized interpretation.
5. **INV511-005 — Scope and identity.** Every exclusion has a rationale, decision owner, date and review trigger.
6. **INV511-006 — Scope and identity.** Entity identity and terminology mappings are versioned and reversible.
7. **INV511-007 — Scope and identity.** Granularity changes create a new contract revision rather than silently changing the denominator.
8. **INV511-008 — Scope and identity.** Temporal, spatial, population and operating-condition scopes are not inferred from a title.
9. **INV511-009 — Scope and identity.** An absent requirement is not presumed irrelevant merely because no owner supplied it.
10. **INV511-010 — Scope and identity.** Coverage statements never generalize beyond the declared contract scope.

## Status and missingness
11. **INV511-011 — Status and missingness.** NOT_EVALUATED is never converted to NOT_REPRESENTED.
12. **INV511-012 — Status and missingness.** EVIDENCE_UNAVAILABLE is not equivalent to evidence nonexistence.
13. **INV511-013 — Status and missingness.** REPRESENTED_NO_EVIDENCE is not promoted to COVERED_VERIFIED.
14. **INV511-014 — Status and missingness.** PARTIALLY_COVERED names the covered and uncovered conditions separately.
15. **INV511-015 — Status and missingness.** CONFLICTED remains unresolved until the conflict owner returns an authorized decision.
16. **INV511-016 — Status and missingness.** STALE evidence may remain historical but cannot silently support a current claim.
17. **INV511-017 — Status and missingness.** OUT_OF_SCOPE requires an explicit exclusion record and accountable owner.
18. **INV511-018 — Status and missingness.** UNKNOWN_COVERAGE is retained whenever source inventory completeness is unknown.
19. **INV511-019 — Status and missingness.** BLOCKED_BY_AUTHORITY cannot be bypassed by substituting an unapproved source or action.
20. **INV511-020 — Status and missingness.** Unsupported inference is reported even when a plausible natural-language answer exists.

## Evidence lineage
21. **INV511-021 — Evidence lineage.** Every evidence link retains immutable source identity and version.
22. **INV511-022 — Evidence lineage.** Evidence role distinguishes support, challenge, context and method description.
23. **INV511-023 — Evidence lineage.** Independence groups are explicit; duplicated publications do not count as independent replications.
24. **INV511-024 — Evidence lineage.** Population, conditions, time window and measurement method accompany evidence.
25. **INV511-025 — Evidence lineage.** Negative evidence records detection sensitivity and opportunity to observe.
26. **INV511-026 — Evidence lineage.** Evidence freshness is evaluated against the requirement's validity interval.
27. **INV511-027 — Evidence lineage.** Source credibility does not replace claim-specific evidence adequacy.
28. **INV511-028 — Evidence lineage.** Missing evidence is never fabricated from a model's own generated explanation.
29. **INV511-029 — Evidence lineage.** Conflicting evidence is retained with provenance on both sides.
30. **INV511-030 — Evidence lineage.** Evidence aggregation preserves exclusions, missing records and dependence assumptions.

## Procedural and operational coverage
31. **INV511-031 — Procedural and operational coverage.** A procedure description is not proof of implementation.
32. **INV511-032 — Procedural and operational coverage.** An implementation record is not proof of successful execution.
33. **INV511-033 — Procedural and operational coverage.** A successful execution is not proof of independent validation.
34. **INV511-034 — Procedural and operational coverage.** Every capability claim is scoped to the task, version and conditions tested.
35. **INV511-035 — Procedural and operational coverage.** Tool availability and tool authorization are recorded separately.
36. **INV511-036 — Procedural and operational coverage.** Unavailable sensors are not treated as sensors reporting absence.
37. **INV511-037 — Procedural and operational coverage.** Resource constraints are distinct from epistemic impossibility.
38. **INV511-038 — Procedural and operational coverage.** External actions require the relevant authority and safety approvals.
39. **INV511-039 — Procedural and operational coverage.** CPU/GPU or network assumptions are recorded as operational constraints.
40. **INV511-040 — Procedural and operational coverage.** A fallback path is explicit wherever a required procedure is unavailable.

## Validation and challenge
41. **INV511-041 — Validation and challenge.** Every validation result identifies the exact protocol and dataset or case set.
42. **INV511-042 — Validation and challenge.** Challenge cases are selected independently of the system's preferred explanation.
43. **INV511-043 — Validation and challenge.** Passing known cases does not establish coverage of unenumerated cases.
44. **INV511-044 — Validation and challenge.** Distribution shift is evaluated separately from random sampling variation.
45. **INV511-045 — Validation and challenge.** Subgroup coverage is not inferred from aggregate coverage without evidence.
46. **INV511-046 — Validation and challenge.** Model criticism includes at least one route for rejecting the model without a replacement.
47. **INV511-047 — Validation and challenge.** Test power and observability limit the interpretation of a negative result.
48. **INV511-048 — Validation and challenge.** Post hoc analysis is not represented as preregistered confirmation.
49. **INV511-049 — Validation and challenge.** An unexecuted validation plan remains NOT_STARTED.
50. **INV511-050 — Validation and challenge.** Validation failure reopens the affected requirements and dependent claims.

## Aggregation and reporting
51. **INV511-051 — Aggregation and reporting.** Every aggregate publishes its denominator and inclusion rules.
52. **INV511-052 — Aggregation and reporting.** Every weight has a declared rationale and sensitivity analysis.
53. **INV511-053 — Aggregation and reporting.** Unknown and not-evaluated items are not silently removed from aggregate denominators.
54. **INV511-054 — Aggregation and reporting.** Critical requirements can block release despite a high average score.
55. **INV511-055 — Aggregation and reporting.** Coverage score is not a probability that the system understands the domain.
56. **INV511-056 — Aggregation and reporting.** Coverage confidence is separate from coverage amount.
57. **INV511-057 — Aggregation and reporting.** Representational, evidential, procedural and operational dimensions remain distinct.
58. **INV511-058 — Aggregation and reporting.** Every summary links to requirement-level statuses and owner evidence.
59. **INV511-059 — Aggregation and reporting.** Any lossy summary identifies omitted dimensions and their locations.
60. **INV511-060 — Aggregation and reporting.** No universal completeness percentage is issued for an open-world domain.

## Governance and ownership
61. **INV511-061 — Governance and ownership.** Source records remain owned by their canonical subsystem.
62. **INV511-062 — Governance and ownership.** AL-511 cannot promote claims, beliefs, skills, models or policies.
63. **INV511-063 — Governance and ownership.** Reviewer authority is explicit and limited to the declared review scope.
64. **INV511-064 — Governance and ownership.** Reviewer independence and conflicts of interest are disclosed.
65. **INV511-065 — Governance and ownership.** Owner handoff requests carry version pins and acceptance criteria.
66. **INV511-066 — Governance and ownership.** An empty owner response includes a completeness receipt or is treated as unknown.
67. **INV511-067 — Governance and ownership.** Disagreement is preserved rather than resolved by majority vote in AL-511.
68. **INV511-068 — Governance and ownership.** Human approval is required wherever the canonical owner contract requires it.
69. **INV511-069 — Governance and ownership.** Audit closure cannot override a blocked owner transition.
70. **INV511-070 — Governance and ownership.** Every status change has actor, timestamp, reason and provenance.

## Temporal and change control
71. **INV511-071 — Temporal and change control.** Boundary statements carry a validity interval or review date.
72. **INV511-072 — Temporal and change control.** Changes to source versions trigger impact assessment when they affect requirements.
73. **INV511-073 — Temporal and change control.** World-state updates and belief revisions are distinct input event types.
74. **INV511-074 — Temporal and change control.** Historical snapshots remain reproducible after later revisions.
75. **INV511-075 — Temporal and change control.** Retraction of evidence invalidates dependent support links according to owner policy.
76. **INV511-076 — Temporal and change control.** New operating regimes trigger reassessment of the affected scope.
77. **INV511-077 — Temporal and change control.** Expired evidence is not silently refreshed by a newer publication with similar wording.
78. **INV511-078 — Temporal and change control.** Partial publication does not mark the entire contract as current.
79. **INV511-079 — Temporal and change control.** Rollback restores the prior approved boundary statement without deleting audit history.
80. **INV511-080 — Temporal and change control.** Reopening preserves the previous statement and the reason it is no longer sufficient.

## Unknown unknowns and epistemic limits
81. **INV511-081 — Unknown unknowns and epistemic limits.** Failure to detect a blind spot is not evidence that no blind spot exists.
82. **INV511-082 — Unknown unknowns and epistemic limits.** Every ignorance map states its methods, coverage and known detection limitations.
83. **INV511-083 — Unknown unknowns and epistemic limits.** Adversarial challenge is a bounded probe, not proof of exhaustive search.
84. **INV511-084 — Unknown unknowns and epistemic limits.** Novel observations are routed to their canonical discovery owner.
85. **INV511-085 — Unknown unknowns and epistemic limits.** Unknown unknowns are not assigned false precision or invented probabilities.
86. **INV511-086 — Unknown unknowns and epistemic limits.** Unobserved conditions remain unobserved, not negative observations.
87. **INV511-087 — Unknown unknowns and epistemic limits.** Open-world incompleteness is stated in every applicable boundary statement.
88. **INV511-088 — Unknown unknowns and epistemic limits.** Newly discovered blind spots trigger review of related earlier assurances.
89. **INV511-089 — Unknown unknowns and epistemic limits.** Search saturation is not interpreted as knowledge completeness.
90. **INV511-090 — Unknown unknowns and epistemic limits.** Residual unknowns remain visible after dossier issuance.

## Communication and safe use
91. **INV511-091 — Communication and safe use.** User-facing answers inherit the boundary statement's scope and limitations.
92. **INV511-092 — Communication and safe use.** Unsupported conclusions are qualified, withheld or routed for evidence.
93. **INV511-093 — Communication and safe use.** High-consequence decisions require stricter evidence and authority gates.
94. **INV511-094 — Communication and safe use.** Permitted inferences and prohibited inferences are both explicit.
95. **INV511-095 — Communication and safe use.** Safe fallback and abstention behavior are specified for each critical gap.
96. **INV511-096 — Communication and safe use.** Coverage labels are not used as marketing claims or capability inflation.
97. **INV511-097 — Communication and safe use.** An assurance dossier is not itself an assurance of scientific truth.
98. **INV511-098 — Communication and safe use.** Operational monitoring limitations are communicated to downstream consumers.
99. **INV511-099 — Communication and safe use.** Consumers acknowledge applicable boundary versions where required.
100. **INV511-100 — Communication and safe use.** An issued dossier never authorizes actions outside the declared intended use.

## 2. Read-only views

### EV511-V01 — Contract and scope register
ECC versions, intended uses, populations, time horizons, exclusions, owners and review triggers.

**Read-only запрет:** представление не меняет ECC, claims, ignorance maps, competency records, model state, evidence, skills, approvals, runtime policy или owner lifecycle. Оно показывает исходные версии, provenance, missingness, uncertainty и дату вычисления.

### EV511-V02 — Requirement-to-representation map
Each requirement and its exact representation refs, version pins, mapping quality and unmapped elements.

**Read-only запрет:** представление не меняет ECC, claims, ignorance maps, competency records, model state, evidence, skills, approvals, runtime policy или owner lifecycle. Оно показывает исходные версии, provenance, missingness, uncertainty и дату вычисления.

### EV511-V03 — Evidence coverage and lineage
Supporting/challenging evidence, provenance, independence groups, time windows, quality and unavailable sources.

**Read-only запрет:** представление не меняет ECC, claims, ignorance maps, competency records, model state, evidence, skills, approvals, runtime policy или owner lifecycle. Оно показывает исходные версии, provenance, missingness, uncertainty и дату вычисления.

### EV511-V04 — Procedure and capability coverage
Specification/implementation/execution/validation maturity, tool availability, authorization and capability envelope.

**Read-only запрет:** представление не меняет ECC, claims, ignorance maps, competency records, model state, evidence, skills, approvals, runtime policy или owner lifecycle. Оно показывает исходные версии, provenance, missingness, uncertainty и дату вычисления.

### EV511-V05 — Multidimensional status matrix
Requirement-level R/E/P/O/V/G/T statuses, missingness type, severity and decision relevance.

**Read-only запрет:** представление не меняет ECC, claims, ignorance maps, competency records, model state, evidence, skills, approvals, runtime policy или owner lifecycle. Оно показывает исходные версии, provenance, missingness, uncertainty и дату вычисления.

### EV511-V06 — Challenge and validation register
Challenge cases, protocols, test power, subgroup coverage, failures and NOT_STARTED obligations.

**Read-only запрет:** представление не меняет ECC, claims, ignorance maps, competency records, model state, evidence, skills, approvals, runtime policy или owner lifecycle. Оно показывает исходные версии, provenance, missingness, uncertainty и дату вычисления.

### EV511-V07 — Boundary statements and residual unknowns
Permitted/prohibited inferences, exclusions, untested scope, blind spots, fallback and validity interval.

**Read-only запрет:** представление не меняет ECC, claims, ignorance maps, competency records, model state, evidence, skills, approvals, runtime policy или owner lifecycle. Оно показывает исходные версии, provenance, missingness, uncertainty и дату вычисления.

### EV511-V08 — Reopen and owner-obligation queue
Stale inputs, new blind spots, unresolved conflicts, owner receipts, review triggers and overdue obligations.

**Read-only запрет:** представление не меняет ECC, claims, ignorance maps, competency records, model state, evidence, skills, approvals, runtime policy или owner lifecycle. Оно показывает исходные версии, provenance, missingness, uncertainty и дату вычисления.

## 3. Правила вычисления

1. Все строки строятся из version-pinned owner records; локальные кэши не являются источником истины.
2. Empty result, unavailable source, denied access, stale source и confirmed absence различаются.
3. Все derived mappings сохраняют алгоритм, входные версии, exclusions, reviewer и дату.
4. Coverage aggregates доступны только при воспроизводимом denominator и явных весах.
5. Вьюха не закрывает requirement и не выпускает boundary statement.
6. Частичный ответ владельца остаётся частичным и не трактуется как полный inventory.
7. Views могут быть восстановлены из immutable inputs и версии алгоритма.
