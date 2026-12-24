# AL-AR04-443 — Belief Revision Invariants and Read-only Projections

Companion to [AL-AR04-443](../architecture/00AR-04_AL-AR04-443_BELIEF_REVISION_CONTRADICTION_RESOLUTION_KNOWLEDGE_STATE_COHERENCE.md). Documentary constraints; not evidence of runtime enforcement.

## 171 invariants (63 existing + 108 DLCA)

1. Revision belongs to the single shared Cognitive Identity.
2. Every revision event has immutable identity and provenance.
3. Every revision operates on a versioned baseline snapshot.
4. Canonical stores remain owned by their designated components.
5. A new input does not automatically overwrite prior information.
6. Expansion, contraction, revision and consolidation are distinct operations.
7. Every operation uses a named, versioned revision policy.
8. Policy declares logic semantics and scope.
9. Policy declares base-versus-closed-set assumptions.
10. Policy declares priority/entrenchment handling.
11. Incomparable priorities remain incomparable absent explicit tie policy.
12. No hidden scalar confidence substitutes for revision policy.
13. Historical belief states are retained subject to governance.
14. Epistemic revision does not rewrite physical event history.
15. Proposition identity is resolved before conflict diagnosis.
16. String disagreement alone does not establish logical contradiction.
17. Temporal scopes are compared explicitly.
18. Context and jurisdiction scopes are compared explicitly.
19. Semantic and definition mismatches remain distinguishable.
20. Entity identity conflicts remain distinguishable from predicate conflicts.
21. Measurement units and methods are checked.
22. Source correction preserves original source lineage.
23. Conflict types may coexist for one conflict record.
24. A contradiction is not an automatic deletion command.
25. Inconsistent evidence may be retained in a paraconsistent state.
26. Unresolved conflict cannot silently support an unqualified conclusion.
27. Minimal inconsistent subsets are checked under declared semantics.
28. Bounded diagnosis reports incomplete coverage.
29. Multiple admissible successor states may be retained.
30. Minimal-change criteria are explicit and multidimensional.
31. Epistemic entrenchment is not truth or moral worth.
32. Dependency closure includes transitive descendants.
33. Independent support is distinguished from shared/correlated support.
34. Loss of one support path does not automatically retract a conclusion with valid independent support.
35. Derived conclusions are revalidated or invalidated after relevant changes.
36. Invalidated proof does not itself prove proposition falsity.
37. Prior proof and argument certificates remain historical.
38. Restoration is a new revision event.
39. Restoration requires current support and policy checks.
40. Consolidation may reconsider prior withdrawals but cannot erase history.
41. Context branches retain assumptions and shared evidence references.
42. Branches cannot be merged without explicit merge policy.
43. Temporal revision preserves valid-time and epistemic-time distinction.
44. Rule/schema/ontology changes trigger owner-based revalidation.
45. Scientific theory/evidence adjudication remains AL-429-governed.
46. Semantic reinterpretation remains AL-103/436-governed.
47. Inference recomputation remains AL-442-governed.
48. Durable canonical promotion remains AL-413-governed.
49. World Model mutation remains AL-113/423-governed.
50. Executive sequencing remains AL-441-owned.
51. Attention allocation remains AL-439-owned.
52. Working-state storage remains AL-440-owned.
53. Strategic value/choice remains AL-427-owned.
54. Revision transaction checks concurrent baseline versions.
55. Partial commit cannot masquerade as atomic completion.
56. Authorization is explicit and scoped.
57. Propagation completion requires owner acknowledgements where required.
58. Resource exhaustion yields PARTIAL/INCOMPLETE, not full coherence.
59. Revision explanations cite actual events, policies and dependencies.
60. Coherence reports declare scope, version and coverage.
61. Revision debt preserves distinct unresolved dimensions.
62. Prior states are reconstructable within retention/governance limits.
63. Belief revision does not establish consciousness or human-equivalent understanding.

## 28 read-only projections (10 existing + 18 DLCA)

1. **IM443-P01 Belief-State Version Ledger:** snapshots, parent versions, context scopes, policy versions and canonical owner version vectors.
2. **IM443-P02 Revision Event and Operation Ledger:** expansion, contraction, revision, consolidation, restoration, source correction and trigger history.
3. **IM443-P03 Conflict Taxonomy and Diagnosis:** conflict witnesses, semantic/temporal/source/rule classifications, inconsistent subsets and completeness.
4. **IM443-P04 Policy and Entrenchment Registry:** revision policies, priority partial orders, protected commitments, tie policies and authorization.
5. **IM443-P05 Dependency Closure and Impact Graph:** changed nodes, transitive descendants, impact classes, owner acknowledgements and recomputation.
6. **IM443-P06 Candidate Successor-State Comparison:** retained/withdrawn/suspended items, alternatives, minimal-change dimensions and unresolved ties.
7. **IM443-P07 Historical State, Retraction and Restoration:** previous statuses, defeat conditions, restoration eligibility and immutable history.
8. **IM443-P08 Context Branch and Merge Register:** branch assumptions, shared evidence, divergence, merge candidates and conflict preservation.
9. **IM443-P09 Revision Transaction and Certificate Audit:** snapshots, concurrency, approvals, atomic commit/abort and certificate integrity.
10. **IM443-P10 Coherence, Revision Debt and Owner Handoff:** scoped coherence findings, stale dependencies, pending approvals, incomplete work and owner actions.

## Verdict vocabulary

PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. Planned scenarios are not executed tests.


## Supplementary diagnostic localization and correction assurance

The AL443-DLCA-001 profile adds **108 normative invariants** across nine groups and **18 read-only projections**. They are assessment-local compositions of canonical AL-435, AL-443, AL-640, AL-144, AL-130, AL-615, AL-600, AL631-CRCA and AL-641 records; no second diagnosis or correction store is created.

- **IM443-DLCA-P11: DiagnosticTargetManifest.**
- **IM443-DLCA-P12: ObservedSymptomAndExpectedInvariantMatrix.**
- **IM443-DLCA-P13: DetectionOpportunityAndObservabilityVector.**
- **IM443-DLCA-P14: CanonicalIdentityAndFirstDivergenceMap.**
- **IM443-DLCA-P15: OwnerNativeDependencyAndCausalSlice.**
- **IM443-DLCA-P16: CompetingFaultDiagnosisSet.**
- **IM443-DLCA-P17: MinimalConflictAndDiagnosisCoverage.**
- **IM443-DLCA-P18: DiagnosticIdentifiabilityAndAlternativeMatrix.**
- **IM443-DLCA-P19: LocalizationLevelAndConclusionCeiling.**
- **IM443-DLCA-P20: AffectedKnowledgeAndBehaviorFootprint.**
- **IM443-DLCA-P21: MinimumCorrectionCandidateComparison.**
- **IM443-DLCA-P22: CollateralImpactAndReversibilityMatrix.**
- **IM443-DLCA-P23: PostCorrectionVerificationObligations.**
- **IM443-DLCA-P24: RegressionAndHeldOutCoverageMap.**
- **IM443-DLCA-P25: OwnerRoutedDiagnosticFrontier.**
- **IM443-DLCA-P26: HistoricalDiagnosticAndRevisionTimeline.**
- **IM443-DLCA-P27: UnresolvedEvidenceAndResourceBoundary.**
- **IM443-DLCA-P28: DiagnosticLocalizationCorrectionAssuranceDossier.**

The 108 invariants are specified in `docs/architecture/00AR-04_AL-AR04-443_DIAGNOSTIC_LOCALIZATION_AND_CORRECTION_ASSURANCE.md`; the 64 prospective scenarios DLCA-001…DLCA-064 are in `docs/experiments/443_AL443_DIAGNOSTIC_LOCALIZATION_VALIDATION_PLAN.md`, all NOT_STARTED.
