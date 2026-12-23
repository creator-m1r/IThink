# AL-186.52 — Minimal Evidence Sets and Counterfactual Reasoning

**Status:** implementation draft; static review only.  
**Parent:** AL-186.51 / PR #42.  
**Component:** `AGI_php/src/MinimalEvidenceCounterfactualEngine.php`.  
**EXP-118:** T18652-01–T18652-40, global scenario numbers 1855–1894.

## 1. Purpose

Add two graph operations:
1. extract inclusion-minimal root-node sets from bounded paths leading to a target;
2. simulate removal of explicitly selected nodes or edges and compare upstream reachability before and after the intervention.

The engine operates on declared graph structure. It does not infer real-world causality or prove logical sufficiency.

## 2. Minimal path-root sets

`findMinimalPathRootSets(nodes, edges, targetId, maxPaths)` enumerates reverse paths from a target through incoming edges. Each path that reaches a root contributes its first node as a singleton candidate root set. Duplicate sets are removed. A candidate is discarded when it is a strict or equal superset of an already accepted smaller set.

This is deliberately named **minimal path-root sets**. It is not a minimal sufficient evidence set in a formal logic sense: the graph does not yet encode AND/OR inference semantics, rule premises, quantifiers or proof terms. The result is inclusion-minimal among the root sets observed in enumerated paths, not a proof of global logical minimality. If path enumeration is truncated, status is INCOMPLETE.

## 3. Counterfactual graph intervention

`analyzeCounterfactual(nodes, edges, targetId, removeNodeIds, removeEdgeIds)`:
- computes baseline upstream reachability;
- creates a temporary graph view excluding selected nodes and edges;
- removes incident edges when a node is excluded;
- recomputes upstream reachability;
- reports lost and gained upstream nodes and whether the target remains present/reachable.

The caller's arrays are not modified. The intervention is a graph ablation, not a physical intervention and not evidence that changing a real-world variable would cause the same outcome.

## 4. Determinism and preservation

Node and edge order in input is not rewritten. Set outputs are sorted by identifier. The analyzer retains no mutable global state. It does not delete or overwrite source records, hypotheses or conclusions. Removed items are excluded only from the temporary counterfactual view.

## 5. Interpretation boundaries

- A path-root set is not a conjunctive proof.
- A smaller set is not necessarily more credible.
- A source node is not necessarily an independent source.
- Reachability is not entailment.
- A changed graph is not a demonstrated real-world causal effect.
- No confidence score, winner selection or hypothesis deletion is performed.

## 6. Complexity and limits

Graph indexing and reachability are O(V+E). Path enumeration is output-sensitive and bounded by maxPaths. Minimality filtering among candidate sets is quadratic in the number of unique candidates, with set inclusion work proportional to candidate size. The current implementation produces singleton root sets from paths; it does not combine multiple roots into AND-premise sets. Counterfactual analysis rebuilds the temporary indexes for each requested intervention.

## 7. EXP-118 scenarios T18652-01–T18652-40

01. Empty graph returns target-not-found. 02. Unknown target returns TARGET_NOT_FOUND. 03. Invalid path budget is rejected. 04. One root path produces one singleton root set. 05. Duplicate paths to same root deduplicate. 06. Two alternative roots remain two alternatives. 07. Superset candidates are removed. 08. Equal candidate sets deduplicate. 09. Cyclic path does not become a root path. 10. Path budget truncation returns INCOMPLETE. 11. Untruncated search returns ANALYZED. 12. Candidate count is reported. 13. Enumerated path count is reported. 14. Interpretation label disclaims logical sufficiency. 15. Global minimum claim is false when truncated. 16. Empty intervention preserves upstream set. 17. Removing an upstream node removes it from the view. 18. Removing a target reports target-not-found after intervention. 19. Removing an edge changes reachability when it disconnects the only path. 20. Removing one of two alternative edges preserves the other path. 21. Removing a redundant edge leaves reachability unchanged. 22. Incident edges of removed nodes are excluded. 23. Lost upstream nodes are reported. 24. Gained upstream nodes are reported if the altered graph yields them. 25. Target reachability change is explicit. 26. No reachability change is reported explicitly. 27. Multiple node removals are handled. 28. Multiple edge removals are handled. 29. Duplicate malformed node IDs are reported. 30. Dangling edge endpoints are reported. 31. Duplicate edge IDs are reported. 32. Original node array remains unchanged. 33. Original edge array remains unchanged. 34. No real-world causal effect is claimed. 35. No logical validity is claimed. 36. No source independence is claimed. 37. No credibility ranking is generated. 38. No hypothesis is deleted from original input. 39. Repeated identical calls return equivalent reports. 40. Human review remains required.

All scenarios remain NOT_STARTED until manually executed.

## 8. Maturity

AL-186.52 is L1 implementation draft. Static source/documentation review only. PHP lint, runtime tests, manual EXP-118 scenarios, GitHub Actions and CI have not run.
