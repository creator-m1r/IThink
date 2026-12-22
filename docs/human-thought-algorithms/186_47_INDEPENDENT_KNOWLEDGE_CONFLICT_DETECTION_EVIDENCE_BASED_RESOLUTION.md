# AL-186.47 — Independent Knowledge Conflict Detection and Evidence-Based Resolution

**Status:** implementation draft; static review only.  
**Parent:** AL-186.46 / PR #37.  
**Component:** \`AGI_php/src/KnowledgeConflictEvidenceAnalyzer.php\`.  
**EXP-118:** T18647-01–T18647-40, global scenario numbers 1655–1694.

## 1. Purpose

AL-186.47 introduces an explicit conflict-analysis layer over preserved knowledge assertions. It identifies candidate disagreements, distinguishes logical polarity conflicts from contextual differences, traces evidence dependencies, detects shared-source correlation, and preserves every hypothesis.

The analyzer does not decide which assertion is true. It does not delete, overwrite, rank, or merge hypotheses. It produces an auditable research queue.

## 2. Assertion model

Each assertion is an immutable logical claim with:
- \`assertion_id\`: stable unique identifier;
- \`entity_id\`: entity the claim concerns;
- \`predicate\`: normalized relation/property identifier;
- \`polarity\`: \`positive\` or \`negative\`;
- \`statement\`: human-readable wording;
- \`value\`: optional typed value;
- \`scope\`: conditions, definition ID, measurement method, unit, interval, context ID;
- \`evidence_ids[]\`: references to source evidence records;
- \`depends_on[]\`: assertion IDs on which this assertion depends.

Scope is part of claim meaning. Assertions are not contradictory merely because their natural-language statements look opposite. Conditions, definitions, measurement procedures, units and time intervals must be compared first.

## 3. Conflict classes

- \`DIRECT_POLARITY_CONTRADICTION\`: same entity, predicate and canonical scope, opposite polarity.
- \`CONTEXT_DEPENDENT_DISAGREEMENT\`: same entity and predicate but different conditions, definitions, measurement methods, units, intervals or contexts.
- \`DEFINITIONAL_MISMATCH\`: terms refer to different definition versions.
- \`MEASUREMENT_MISMATCH\`: values were obtained under different measurement procedures or units.
- \`SCOPE_OR_CONDITION_DIFFERENCE\`: assumptions or validity intervals differ.
- \`SAME_SCOPE_VALUE_DISAGREEMENT\`: same scope and polarity but distinct declared values.

A detected pair is a candidate for investigation, not proof of inconsistency. The model does not yet include a formal type system for predicates, interval algebra, unit conversion, or domain-specific semantic equivalence.

## 4. Evidence provenance and common-source analysis

Evidence records may identify \`source_id\`, \`source_family_id\`, \`method_id\`, observation, status and provenance. Pair reports expose shared evidence IDs, shared source families and missing evidence references. A source-family group used by multiple assertions is marked as a potential dependency.

This is a warning, not a causal proof. Different URLs may reproduce the same upstream source; identical source IDs may refer to independent measurements if provenance is wrong. Source lineage must be curated and externally validated.

## 5. Dependency graph

Assertions may declare \`depends_on\` and callers may provide explicit \`from\`/\`to\` dependency edges. The analyzer checks dangling references and detects directed cycles. Cycles are reported for review; they are not silently repaired. A dependency edge is a declared relation, not proof of causation or logical entailment.

## 6. Resolution protocol

The component returns \`UNRESOLVED_REQUIRES_RESEARCH\`. A later human- or policy-governed resolution record should preserve:
1. original assertions and their immutable IDs;
2. evidence snapshot and provenance;
3. scope/definition normalization decisions;
4. counterexamples and failed replications;
5. reviewer identity and review basis;
6. selected, rejected, conditional, or unresolved disposition;
7. rationale, timestamp provenance and supersession links.

A resolved assertion must not erase the alternatives. Supersession is a new event linked to earlier records. Conditional truth under distinct assumptions is allowed; forced single-winner selection is prohibited.

## 7. Output invariants

- Every valid input hypothesis remains in \`hypothesis_registry\`.
- No hypothesis is deleted or overwritten.
- Every pair has explicit classification and scope differences.
- Evidence dependencies are surfaced.
- Invalid or dangling references are reported.
- Dependency cycles are reported.
- No majority voting or automatic truth score is used.
- Resolution remains unresolved.
- Scientific truth and source authenticity are not claimed.
- Human review remains mandatory.

## 8. Complexity and limits

Pair comparison is O(n²) over valid assertions sharing an entity/predicate candidate bucket. The first implementation currently enumerates all pairs and filters by entity/predicate; large-scale indexing and incremental updates are deferred. Dependency cycle detection is DFS over the declared graph. No semantic NLP, theorem prover, external source retrieval, automatic evidence credibility score, or causal inference is implemented.

## 9. EXP-118 scenarios T18647-01–T18647-40

01. Empty assertion collection returns completed empty analysis. 02. Non-object assertion is reported. 03. Missing required field is reported. 04. Empty assertion ID is rejected. 05. Duplicate assertion ID is rejected. 06. Missing entity ID is rejected. 07. Missing predicate is rejected. 08. Unknown polarity is rejected. 09. Non-object scope is rejected. 10. Different entities are not paired. 11. Different predicates are not paired. 12. Same scope and opposite polarity are classified as direct polarity conflict. 13. Different conditions are classified as contextual disagreement. 14. Different definition IDs are classified as definitional mismatch. 15. Different measurement methods are classified as measurement mismatch. 16. Different units are classified as measurement mismatch. 17. Different intervals are classified as scope difference. 18. Different context IDs are classified as scope difference. 19. Same scope and same polarity with different values is a value disagreement. 20. Equal same-scope values do not create a conflict. 21. Canonical object-key order does not change scope equality. 22. Evidence records are indexed by evidence ID. 23. Missing evidence references are reported. 24. Shared evidence IDs are reported. 25. Shared source families are reported. 26. Shared source family creates a dependency warning. 27. Evidence source reuse across assertions is reported. 28. Evidence source independence is never claimed. 29. Explicit dependency edge is retained. 30. Dangling dependency edge is reported. 31. Missing depends_on target is reported. 32. Dependency cycle is detected. 33. Acyclic dependency graph has no cycle report. 34. Multiple cycles remain visible. 35. Every valid hypothesis remains in output. 36. No hypothesis is marked deleted. 37. No winner is selected. 38. No majority truth score is calculated. 39. Scientific truth remains unproven. 40. Human review is required and analysis authorization is false.

All scenarios remain NOT_STARTED until manually executed.

## 10. Maturity

AL-186.47 is L1 implementation draft. Static review only. PHP lint, runtime tests, manual EXP-118 scenarios, GitHub Actions and CI have not run. Domain-specific semantic equivalence, unit normalization, interval logic, incremental indexing and human resolution workflow require subsequent specifications.
