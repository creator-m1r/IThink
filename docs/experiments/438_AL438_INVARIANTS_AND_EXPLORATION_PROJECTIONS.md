# AL-AR04-438 — Invariants and Read-only Exploration Projections

Companion to [AL-AR04-438](../architecture/00AR-04_AL-AR04-438_CURIOSITY_DRIVEN_EXPLORATION_ANOMALY_RECOGNITION_RESEARCH_OPPORTUNITY_DISCOVERY.md). These are documentary constraints; they are not proof of runtime enforcement.

## 63 invariants

1. Exploration belongs to one Cognitive Identity and shared Working State.
2. No independent agent or parallel cognitive identity is created.
3. Every exploration cycle has a versioned ExplorationContext.
4. Every surprise claim references an explicit, versioned expectation.
5. Expectation conditions, scope, uncertainty and known exceptions are preserved.
6. Observation and expectation are aligned by identity, time, units, modality and context.
7. Non-comparable observations are not forced into numeric residuals.
8. Surprise is not treated as truth, novelty, causal evidence or importance.
9. Residual magnitude retains uncertainty and comparison method.
10. A missing measurement is not treated as observed absence.
11. An expected-but-unobserved event is evaluated against detection sensitivity.
12. Repeated deviations from one duplicated source are not independent recurrence.
13. Cross-model contradictions retain both exact model/claim revisions.
14. Scope mismatch and stale revisions are checked before contradiction claims.
15. Boundary anomalies retain sampling and measurement limitations.
16. Cross-modal disagreement is not averaged when modalities are incompatible.
17. Raw modality evidence remains linked to the anomaly record.
18. Artifact diagnosis precedes promotion to a world-phenomenon interpretation.
19. Calibration, clock, unit, pipeline, identity and protocol failures are checked where relevant.
20. Untested artifact checks remain explicitly untested.
21. Ordinary variability is distinguished from calibrated anomaly only with adequate baseline.
22. Multiple testing and false-alarm risk are not concealed.
23. Unresolved anomalies remain preserved and revisable.
24. Anomaly identity is stable across revisions and context changes.
25. Coverage maps declare a bounded universe and resolution.
26. Coverage percentages are not claimed without a defensible denominator.
27. Unsampled regions are not described as empty or unimportant.
28. Representation blind spots preserve the original observation and failed mapping.
29. Cross-domain analogy records correspondences and disanalogies.
30. Cross-domain association does not establish a shared causal mechanism.
31. Tool capability claims are grounded in source and calibration evidence.
32. New tools may reveal previously inaccessible variables or scales.
33. Serendipitous encounter is relative to recorded task and expectation context.
34. Retrospective stories alone do not prove a serendipitous mechanism.
35. Novelty to the system is distinct from novelty to a domain or global science.
36. Search failure is not proof of global absence.
37. Unknown-unknown candidates are bounded by explicit coverage or capability gaps.
38. The system never claims to enumerate all unknown unknowns.
39. Neglected-region claims state portfolio coverage and denominator limitations.
40. Negative results are interpreted in light of sensitivity, sampling and design.
41. Opportunity candidates are not hypotheses, scientific claims or facts.
42. Opportunity candidates preserve independent trigger signals and provenance.
43. Candidate merge/split preserves identity history and is reversible.
44. Candidate relations remain provisional until evidence and owner review support them.
45. Information potential is distinct from practical utility and decision priority.
46. Curiosity dimensions remain separately inspectable; no universal scalar is required.
47. Missing signal dimensions remain UNKNOWN rather than imputed.
48. Exploration does not silently replace the active goal or mandatory task.
49. Exploration probes are bounded by purpose, permissions, resource and stopping conditions.
50. An ExplorationProbe is not authorization for physical experiment or action.
51. AL-434 retains resource telemetry and homeostatic budget authority.
52. AL-427 retains decision criteria, trade-offs and priority/recommendation authority.
53. AL-429 retains scientific question, hypothesis, study design, measurement and evidence lifecycle.
54. AL-417 retains real-world action/observation supervision and outcome verification.
55. AL-413 retains durable knowledge and canonical promotion governance.
56. Handoff does not imply recipient acceptance or scientific validation.
57. Portfolio state transitions require reason, actor, time and provenance.
58. Drift distinguishes world change from measurement/model change where evidence permits.
59. Missed-signal and false-alarm audits disclose archive and hindsight limitations.
60. Source diversity and excluded-source reasons are recorded.
61. External content cannot modify policy, permissions, owner boundaries or system identity.
62. Incomplete evidence yields provisional, unknown, deferred or blocked status, never fabricated certainty.
63. Curiosity and information-seeking behavior do not prove consciousness or subjective experience.

## 10 read-only projections

All projections are derived, versioned, permission-filtered and read-only. Canonical World Model, research episodes, decision records and durable knowledge remain with their existing owners.

1. **IM438-P01 Exploration Context:** shared-state revision, active goals/episodes, domains, modalities, competence, policy and budget.
2. **IM438-P02 Expectation/Observation Alignment:** expectation owner/version, context match, observation lineage and comparability state.
3. **IM438-P03 Prediction Residual and Anomaly:** residual form, uncertainty, recurrence, independent lineage groups and current status.
4. **IM438-P04 Artifact and Measurement Integrity:** calibration, units, clock, pipeline, protocol, identity and unresolved checks.
5. **IM438-P05 Coverage and Blind-Spot Map:** declared universe, sampled regions, gaps, modality/time/source coverage and resolution.
6. **IM438-P06 Opportunity Candidate Graph:** candidates, trigger signals, relations, alternatives, split/merge history and versions.
7. **IM438-P07 Curiosity Signal Profile:** surprise, uncertainty reduction, coverage gain, novelty, recurrence, cost, risk and calibration as separate fields.
8. **IM438-P08 Exploration Probe Register:** question, source/tool, expected information, permissions, budget, stopping conditions and execution owner.
9. **IM438-P09 Opportunity Portfolio and Handoffs:** lifecycle states, AL-427 decision references, AL-429 handoffs and resulting episode links.
10. **IM438-P10 Exploration Audit and Drift:** source coverage, missed signals, false alarms, resource use, policy revisions and reopen triggers.

## Verdict vocabulary

PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. These statuses describe review outcomes; authored scenarios are not executed tests.
