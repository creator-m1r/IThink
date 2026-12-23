# AL-186.51 — Proof Graph and Causal Reasoning Engine

**Status:** implementation draft; static review only.  
**Parent:** AL-186.50 / PR #41.  
**Component:** `AGI_php/src/ProofGraphCausalReasoningEngine.php`.  
**EXP-118:** T18651-01–T18651-40, global scenario numbers 1815–1854.

## 1. Purpose

Represent evidence and reasoning as a directed typed graph. Nodes represent sources, facts, inference operations, conclusions, counterexamples and hypotheses. Edges represent support, derivation, contradiction and dependency relationships.

The graph is a navigable representation of declared relationships. It is not itself proof that a source is reliable, that two sources are independent, or that a real-world causal relationship exists.

## 2. Input contract

Node:
- `node_id`: non-empty stable identifier;
- `node_type`: SOURCE, FACT, INFERENCE, CONCLUSION, COUNTEREXAMPLE or HYPOTHESIS;
- optional caller-supplied payload and provenance fields.

Edge:
- `edge_id`: non-empty stable identifier;
- `from`, `to`: existing node identifiers;
- `relation`: SUPPORTS, DERIVED_FROM, CONTRADICTS or DEPENDS_ON;
- optional caller-supplied provenance fields.

The analyzer rejects malformed entries into an issues list, reports duplicate IDs and dangling endpoints, and does not silently manufacture missing nodes.

## 3. Analysis

`analyzeGraph(nodes, edges, targetIds, maxPaths)`:
1. validates and indexes nodes and edges;
2. constructs incoming/outgoing adjacency indexes;
3. finds dependency cycles over DERIVED_FROM and DEPENDS_ON edges;
4. walks backwards from each requested target to enumerate upstream nodes;
5. enumerates bounded upstream paths to graph roots;
6. reports conclusions with no incoming edge;
7. returns explicit graph-level limitations and claims.

Path enumeration is bounded globally by maxPaths. Truncation is reported; absence of a listed path after truncation must not be interpreted as absence of a path.

## 4. Relationship semantics

- SUPPORTS: caller asserts that the source node supports the destination node.
- DERIVED_FROM: caller asserts a derivation/provenance dependency.
- CONTRADICTS: caller asserts a conflict relation.
- DEPENDS_ON: caller asserts a dependency relation.

Direction is explicit and must not be inferred from node type. The current analyzer traverses all edge kinds for upstream paths. Cycle detection is limited to DERIVED_FROM and DEPENDS_ON.

## 5. Output and interpretation

The result contains normalized node/edge collections, per-target upstream node identifiers, bounded root paths, cycle reports, conclusions without incoming edges, validation issues and assurance claims.

An upstream path is not a proof tree. It only reports declared graph connectivity. A path through SUPPORTS does not establish logical entailment. CONTRADICTS is not resolved automatically. No majority vote, credibility score, hypothesis deletion or automatic winner selection is performed.

## 6. Preservation and provenance

The analyzer returns caller-provided node and edge records without deleting hypotheses or source records. Provenance fields are retained as opaque caller data. The current stage does not cryptographically authenticate provenance, fetch source documents, infer relationships from text, or establish source independence.

## 7. Complexity and limits

Indexing is O(V+E). Ancestor traversal is O(V+E) per target. Cycle detection is O(V+E) for the selected dependency subgraph. Path enumeration is output-sensitive and bounded by maxPaths; highly branching graphs may be truncated. Recursive DFS depth is bounded only by runtime stack capacity in this first implementation.

Minimal sufficient support sets, counterfactual graph recomputation, edge confidence semantics, temporal graph versions, signed graph packages, graph persistence and integration with AL-186.50 traces are deferred.

## 8. EXP-118 scenarios T18651-01–T18651-40

01. Empty graph. 02. Non-array node rejected. 03. Missing node ID. 04. Duplicate node ID. 05. Unsupported node type. 06. Missing edge ID. 07. Duplicate edge ID. 08. Unsupported relation. 09. Missing source endpoint. 10. Missing destination endpoint. 11. Valid source-to-fact support edge. 12. Valid fact-to-inference derivation edge. 13. Valid contradiction edge. 14. Valid dependency edge. 15. Missing target reported. 16. Target with one upstream root. 17. Target with multiple upstream roots. 18. Shared ancestor is returned once. 19. Multiple paths to same target are retained. 20. Path enumeration limit is honored. 21. Truncation flag is set when paths exceed budget. 22. Root path termination is explicit. 23. Cyclic path termination is explicit. 24. DERIVED_FROM cycle is detected. 25. DEPENDS_ON cycle is detected. 26. SUPPORTS-only cycle is excluded from dependency-cycle classification. 27. Self-dependency is detected as a cycle. 28. Multiple distinct cycles are reported. 29. Cycle reports are deterministic. 30. Conclusion without incoming edges is reported. 31. Conclusion with incoming edge is not reported unsupported. 32. Original payload and provenance fields are preserved. 33. Input arrays are not mutated. 34. No source independence is claimed. 35. No causal truth is claimed. 36. No logical validity is claimed. 37. No hypothesis is deleted. 38. No winner is selected. 39. Invalid entries are reported without fabricating replacements. 40. Human review remains required for interpretation.

All scenarios remain NOT_STARTED until manually executed.

## 9. Maturity

AL-186.51 is L1 implementation draft. Static source/documentation review only. PHP lint, runtime tests, manual EXP-118 scenarios, GitHub Actions and CI have not run. The graph reports declared structure, not scientific proof or causal truth.
