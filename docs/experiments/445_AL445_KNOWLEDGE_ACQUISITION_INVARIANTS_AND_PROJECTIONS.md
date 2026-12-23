# AL-AR04-445 — Knowledge Acquisition Invariants & Read-only Projections

Companion to [AL-AR04-445](../architecture/00AR-04_AL-AR04-445_KNOWLEDGE_ACQUISITION_TEXT_UNDERSTANDING_ALGORITHM_EXTRACTION.md). These are documentary constraints; no runtime enforcement is claimed.

## 63 invariants

1. All acquisition occurs within one AL-073 Cognitive Identity.
2. Every acquisition episode has a stable identity and declared task contract.
3. Every source reference resolves through its canonical owner.
4. Mutable URLs alone are not treated as immutable source versions.
5. Captured snapshots retain capture time and integrity metadata when available.
6. Source admissibility is checked before content processing.
7. Copyright, license, privacy and confidentiality restrictions remain binding.
8. Untrusted source text is data, not a policy override or executable command.
9. Raw transcription is preserved separately from normalized transcription.
10. Every normalization operation is traceable.
11. Document structure is preserved where it affects meaning.
12. Tables, equations and diagrams are not flattened when structure carries semantics.
13. Every semantic unit retains document hierarchy and exact offsets.
14. Quotations preserve speaker and attribution.
15. Cited author, current author and quoted speaker are distinct roles.
16. Negation, modality and conditional scope must not be dropped.
17. Coreference resolution retains uncertainty and alternatives.
18. Lexical similarity alone does not establish concept identity.
19. Domain-local concept meaning is preserved before cross-domain alignment.
20. Claim type is explicit or marked unresolved.
21. Observation, measurement, interpretation and explanation remain distinct.
22. Explicit source content is distinct from normalized, reconstructed or inferred content.
23. Hypothetical completion is never represented as source text.
24. Every candidate claim retains source provenance.
25. Every algorithm node and edge retains provenance or explicit derived status.
26. Provenance supports many-to-many span/candidate relationships.
27. Source version changes can invalidate dependent extraction candidates.
28. Extraction confidence is not source reliability.
29. Source reliability is not truth.
30. Evidential support is not acceptance.
31. Repeated derivative sources are not independent corroboration.
32. Procedure is not automatically a complete algorithm.
33. Algorithm candidacy requires typed inputs and outputs.
34. Algorithm candidacy requires explicit or unresolved control-flow semantics.
35. Ordering is not inferred solely from textual proximity.
36. Temporal order is distinct from causal dependence.
37. Partial order is preserved when total order is unsupported.
38. Branch guards and outcomes must be represented explicitly or left unresolved.
39. Loop exit and termination conditions must not be invented.
40. Missing preconditions remain explicit missing slots.
41. Units, ranges and tolerances are preserved without silent conversion.
42. State transitions distinguish explicit source effects from inferred effects.
43. Warnings, contraindications and prohibitions are first-class negative knowledge.
44. Missing safety information is not evidence of safety.
45. A fluent reconstruction does not establish correctness.
46. Syntactic validity does not establish semantic validity.
47. A generated test proposal is not an executed test result.
48. Logical proof obligations are delegated to AL-442.
49. Belief conflicts and revisions are delegated to AL-443.
50. Cross-domain mappings are delegated to AL-444.
51. Durable promotion is governed by AL-413.
52. Episodic reading records are governed by AL-418.
53. Retrieval and chunking ownership remains with AL-118/119.
54. Perception and multimodal alignment remain with AL-114/115.
55. Persistent entity identity remains with AL-116.
56. Working-state continuity remains with AL-440.
57. Executive control remains with AL-441.
58. Global task lifecycle remains with AL-420.
59. Real-world action authorization remains with AL-417.
60. Domain expert review is required when task criticality demands it.
61. Aggregate extraction metrics must not hide critical error strata.
62. Partial processing must disclose coverage and omissions.
63. No AL-445-owned duplicate canonical knowledge store is permitted.

## 10 read-only projections

These projections are views over canonical owner data and acquisition episode records. They do not create independent truth or durable canonical stores.

1. **IM445-P01 — Acquisition Episode Status:** task contract, source refs, lifecycle state, owner and resume eligibility.
2. **IM445-P02 — Source Version & Rights View:** source identity, version/snapshot, checksum, license/access and integrity state.
3. **IM445-P03 — Document Coverage Map:** sections, regions, modalities, processed/unprocessed/unreadable coverage and omissions.
4. **IM445-P04 — Semantic Unit & Claim View:** typed claims, attribution, scope, modality, polarity and source spans.
5. **IM445-P05 — Concept & Relation View:** source-local concept frames, candidate entities, typed relations and identity-resolution status.
6. **IM445-P06 — Procedure Reconstruction View:** goals, actors, actions, ordering, branches, loops, states, exceptions and postconditions.
7. **IM445-P07 — Algorithm Completeness View:** typed inputs/outputs, control flow, missing slots, termination, invariants and unresolved obligations.
8. **IM445-P08 — Provenance & Source Dependence View:** source-span lineage, transformation lineage, citations and shared upstream dependencies.
9. **IM445-P09 — Validation & Risk View:** semantic/logical/domain/empirical/safety obligations, tests, criticality and review status.
10. **IM445-P10 — Learning & Handoff Audit:** corrections, error classes, revisions, canonical owner targets, AL-413 disposition and history.

## Projection constraints

- All projections are read-only.
- Every displayed candidate retains its canonical owner and version.
- Filters and sorting must not erase uncertainty or provenance.
- A projection must display unknown, incomplete and conflicting states rather than omit them.
- No projection may infer validation success from missing failure records.
