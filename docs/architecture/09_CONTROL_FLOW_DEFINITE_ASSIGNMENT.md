# ALG-CFG-DA-001 — Control-Flow Definite Assignment Analysis

**Version:** 1.0.0  
**Status:** Source implementation published; local validation NOT_STARTED.  
**Implementation:** `AGI_php/src/Analysis/ControlFlowDefiniteAssignmentAnalyzer.php`  
**Input:** hydrated operation graph plus explicit reviewed node-effect map.  
**Execution:** prohibited; this contract is static analysis only.

## 1. Purpose

Determine whether each explicitly declared variable read is definitely assigned at the operation node on every reachable incoming control-flow path represented by the supplied graph.

This is the next layer after ALG-OPGRAPH-001 and ALG-EXPR-DEP-001. It connects control-flow structure with explicit data effects without inventing those effects from prose.

## 2. Trust boundary

The analyzer requires three inputs:

1. A graph returned by `AlgorithmOperationGraphRepository::getGraph()`.
2. A node-effect map keyed by graph-local node key. Each effect contains exact scoped variable IDs in `reads` and `writes`.
3. An explicit list of edge type keys whose SQL registry domain has been reviewed as CONTROL or EXCEPTION.

The analyzer does not infer node effects from `payload`, descriptions, labels, or edge conditions. The mapping must be created by a separate source-grounded review/translation step. The analyzer rejects unknown node keys and unknown variable IDs.

Variable identity is the exact length-prefixed pair `scope_key, variable_key`, matching ALG-EXPR-DEP-001.

## 3. Control-flow graph

Only edge types explicitly passed in `controlEdgeTypeKeys` participate. DATA and STATE edges must not be passed. Every selected edge must reference existing graph nodes.

Exactly one `entry` node is required. Reachability is computed from that entry using selected control edges. Unreachable nodes are reported separately and do not influence definite-assignment facts.

The caller must source the selected edge-type list from the SQL edge registry's `edge_domain` column. The analyzer deliberately does not hardcode a registry vocabulary.

## 4. Definite-assignment lattice

Let V be the finite set of graph-declared variables. Each node n has:

- `IN[n]`: variables definitely assigned before n;
- `OUT[n]`: variables definitely assigned after n;
- `READ[n]`: explicitly reviewed reads at n;
- `WRITE[n]`: explicitly reviewed writes at n.

The lattice is the powerset of V ordered by set inclusion. The transfer function is:

`OUT[n] = IN[n] ∪ WRITE[n]`

The entry boundary is the set of variables conservatively recognized as initialized by a non-null initial value. At other nodes:

`IN[n] = intersection(OUT[p] for each reachable predecessor p)`

The fixed-point iteration starts non-entry nodes at the universe V (the top element for a must-analysis), and monotonically removes facts until convergence. The entry boundary remains fixed. This is a forward must-analysis.

A read is definitely assigned only if its variable identity belongs to `IN[n]`.

## 5. Initial-value limitation

The current graph repository decodes SQL `initial_value_json` and exposes only `initial_value`. SQL defaults this field to JSON null, so the hydrated representation cannot distinguish “no initial value” from “explicitly initialized to null.” To avoid inventing initialization, this analyzer treats only non-null values as definitely initialized. A future graph repository revision should expose an explicit `has_initial_value` bit or preserve the raw JSON envelope.

## 6. Output

The report includes the contract/version, graph identity, selected control edge types, entry node, reachable nodes, per-node IN/OUT sets, read-before-definite-assignment findings, control-edge snapshot, counts, and limitations.

Statuses:

- `NO_UNASSIGNED_READS_DETECTED`: no supplied read was absent from its node's IN set;
- `UNASSIGNED_READS_DETECTED`: at least one read was not definitely assigned on every represented incoming path.

This is not proof that the graph's effects are semantically complete. A missing read/write mapping can cause false reassurance. The report therefore retains this limitation prominently and never claims semantic correctness.

## 7. Branch semantics

The algorithm distinguishes paths structurally through predecessor relations, but it does not evaluate conditions. At a join, facts are intersected across all reachable predecessors. Therefore a variable assigned on only one branch is not considered definitely assigned after the join.

This is not full symbolic path sensitivity. Mutually exclusive conditions, path predicates, predicate implication, infeasible paths, and path-specific value ranges require a later symbolic path-analysis contract. Edge condition JSON is preserved, not executed.

## 8. Determinism and termination

Node and variable identities are explicit. Read/write lists, predecessor/successor lists and report entries are sorted. Fixed-point iteration has a conservative finite guard; if exceeded, the analyzer throws and withholds a partial report.

The theoretical finite lattice has at most `2^|V|` states per node. Each transfer is monotone. The current implementation is a straightforward round-robin worklist precursor; a later optimized worklist may improve performance without changing semantics.

## 9. Non-goals

No expression evaluation, source-code execution, automatic node-effect inference, alias analysis, side-effect inference, assignment type checking, path-condition solving, loop termination proof, graph mutation, candidate promotion, or execution authorization.

## 10. Integration example

```php
$graph = $graphRepository->getGraph($graphId);
if ($graph === null) {
    throw new RuntimeException('Graph not found');
}
$effects = [
    // Keys are graph-local node keys. Variable IDs use the exact scope/key encoding.
    'read-temperature' => ['reads' => ['5:plant:temp'], 'writes' => []],
    'set-target' => ['reads' => [], 'writes' => ['5:plant:target']],
];
$controlTypes = ['sequential', 'true', 'false', 'loop_body', 'loop_exit', 'branch', 'exception'];
$report = (new ControlFlowDefiniteAssignmentAnalyzer())->analyze($graph, $effects, $controlTypes);
```

The example edge-type list is valid only after the caller confirms those keys have CONTROL/EXCEPTION domains in the active SQL registry.

## 11. Validation

EXP-99 defines manual scenarios for branch joins, loop fixed points, unreachable nodes, unknown references, deterministic results, conservative initial values, and fail-closed behavior. Status remains NOT_STARTED until local manual execution is recorded.
