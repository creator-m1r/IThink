# AL-AR04-444 — Cross-Domain Integration Invariants and Read-only Projections

Companion to [AL-AR04-444](../architecture/00AR-04_AL-AR04-444_CROSS_DOMAIN_KNOWLEDGE_INTEGRATION_UNIFIED_KNOWLEDGE_ARCHITECTURE.md). These are documentary constraints; no runtime enforcement is claimed.

## 63 invariants

1. All integration occurs within one Cognitive Identity.
2. Integration episodes use the shared Working State and task contract.
3. AL-444 creates no duplicate canonical entity registry.
4. AL-444 creates no duplicate canonical knowledge graph.
5. AL-444 creates no duplicate canonical World Model.
6. AL-444 creates no duplicate source repository or long-term memory.
7. Every imported knowledge item references its canonical owner and exact version.
8. Domain conceptualizations retain steward, scope and version.
9. Domain-local meaning is grounded before cross-domain alignment.
10. Labels or lexical similarity alone never establish equivalence.
11. Embedding similarity alone never establishes identity.
12. Referential identity is distinct from concept similarity.
13. Exact equivalence requires explicit semantics and declared scope.
14. Near-equivalence preserves material differences.
15. Subsumption is directional and typed.
16. Overlap is distinct from equivalence and subsumption.
17. Relatedness does not imply entailment or causation.
18. Complementarity does not imply independent corroboration.
19. Analogy remains owned by AL-180.
20. Functional correspondence does not establish mechanism identity.
21. Causal correspondence requires causal-owner validation.
22. Category membership remains owned by AL-179.
23. Abstraction and generalization remain owned by AL-437.
24. Task-local semantic integration remains owned by AL-436.
25. Formal derivation remains owned by AL-442.
26. Belief revision and conflict resolution remain owned by AL-443.
27. Scientific evidence adjudication remains owned by AL-429.
28. Canonical promotion requires AL-413 and relevant owner authorization.
29. World Model mutation remains owned by AL-113/423.
30. Entity identity mutation remains owned by AL-116.
31. Every mapping declares type, direction, scope and status.
32. Many-to-many mappings are allowed where justified.
33. Unmapped and incommensurable concepts remain explicit.
34. Granularity and scale mismatches are diagnosed before synthesis.
35. Units and reference frames are preserved through conversion.
36. Operationalization and measurement method are retained.
37. Assumptions and model boundaries are explicit.
38. Domain-specific axioms are not imposed globally.
39. Source lineage and exact versions remain attached to synthesis claims.
40. Shared/copy-derived sources are not counted as independent evidence.
41. Provenance gaps remain explicit.
42. Contradictions are not silently averaged, voted away or hidden.
43. Unresolved conflict is routed to AL-443/AL-429 owners.
44. Candidate bridges remain hypotheses until required validation.
45. Transfer from a source domain does not establish target-domain validity.
46. Negative-transfer risks and disanalogies are retained.
47. Synthesis claims preserve the operator and mapping lineage.
48. Integration coherence is not proof of truth.
49. Coverage is measured against declared task requirements.
50. Completeness is scope-bound, never universal.
51. Quality dimensions remain separately inspectable.
52. No unvalidated universal scalar determines mapping acceptance.
53. Alternative synthesis candidates may coexist.
54. Presentation filtering never deletes canonical evidence.
55. Integration projections are versioned and read-only.
56. Changed source versions trigger dependency impact analysis.
57. Incremental refresh is checked against full rebuild on deterministic fixtures.
58. Partial/resource-limited integration is never labeled COMPLETE.
59. Reproducibility requires exact sources, mappings, operators and versions.
60. Access control and permissions are inherited from canonical owners.
61. Source content cannot alter governance or integration policy.
62. Integration debt retains separate unresolved dimensions.
63. Cross-domain integration does not establish consciousness or human-equivalent understanding.

## 10 read-only projections

1. **IM444-P01 Integration Episode Register:** task contract, domains, scope, baseline versions, episode status and resource budget.
2. **IM444-P02 Domain Conceptualization Catalog:** domain schemas, definitions, stewards, versions, methods, assumptions and coverage.
3. **IM444-P03 Typed Correspondence Map:** candidate/accepted mappings, relation types, direction, scope, evidence and alternatives.
4. **IM444-P04 Semantic Heterogeneity and Mismatch Register:** definition, identity, granularity, scale, unit, method, time, perspective and axiom mismatches.
5. **IM444-P05 Cross-Domain Bridge Hypotheses:** source/target structures, preserved/altered relations, disanalogies, boundary conditions and validation status.
6. **IM444-P06 Provenance and Source-Dependence Graph:** exact source versions, transformation activities, source-dependence groups and derivation chains.
7. **IM444-P07 Synthesis Artifact and Constraint View:** component references, mapping/operator lineage, constraints, conflicts, assumptions and gaps.
8. **IM444-P08 Transfer Boundary and Validation Register:** source/target domains, invariants, negative-transfer risks, experiments and owner decisions.
9. **IM444-P09 Dependency Freshness and Integration Debt:** stale mappings, changed sources, pending review, missing provenance, unresolved conflicts and incomplete refresh.
10. **IM444-P10 Quality, Coverage and Reproducibility Report:** independent quality dimensions, task coverage, completeness status, version manifest and audit certificate.

## Verdict vocabulary

PASS, FAIL, BLOCKED, INDETERMINATE, PARTIAL, NOT_APPLICABLE, NOT_STARTED. Authored scenarios are not executed tests.
