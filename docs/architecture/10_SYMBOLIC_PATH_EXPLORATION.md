# ALG-CFG-SP-001 — Bounded Symbolic Path Exploration

**Version:** 1.0.0  
**Status:** Source implementation published; local validation NOT_STARTED.  
**Implementation:** `AGI_php/src/Analysis/SymbolicPathAnalyzer.php`  
**Execution:** prohibited.

## 1. Purpose

Enumerate bounded control-flow paths and accumulate explicitly normalized Boolean path predicates. Detect only direct contradictions where the same named Boolean atom is required both true and false on one path.

This is an intentionally narrow, deterministic first step toward symbolic path analysis. It is not an SMT solver and does not prove that a path is feasible merely because no contradiction was found.

## 2. Inputs and trust boundary

Inputs:

- hydrated operation graph with `graph_id`, nodes, and edges;
- explicit map `edgePredicates[edge_key][]`;
- reviewed control/exception edge type keys;
- positive maximum path count and maximum edge depth.

Each predicate must contain:
- `atom`: stable, non-empty identifier for a Boolean proposition;
- `polarity`: Boolean truth requirement;
- optional `source`: provenance locator or evidence reference.

Predicate mappings must be derived by a separate reviewed translation from source-grounded edge condition data. This analyzer never parses arbitrary JSON, prose, PHP expressions, or node payloads into predicates. The caller must not invent atoms.

Every supplied mapping must point to a selected control edge. Edges not selected by the caller are ignored. Duplicate selected edge keys are rejected.

## 3. Semantics

A path condition is a partial map from atom identifiers to Boolean values.

For each edge predicate `(a, p)`:
- if atom `a` is absent, record `a = p`;
- if it already has polarity `p`, the constraint is consistent;
- if it already has polarity `not p`, the path is contradictory.

This detects only syntactic Boolean-atom inconsistency. It does not understand that two differently named atoms may be equivalent or contradictory.

A path with no detected contradiction is classified only as enumerated under limited reasoning, never as proven feasible.

## 4. Path enumeration

Exactly one entry node is required. Terminal node types currently recognized are `exit`, `return`, and `error`. Selected outgoing edges are traversed in deterministic edge-key order.

A repeated node on the current path is cut and reported as `CYCLE_CUT_REQUIRES_LOOP_ANALYSIS`. A path reaching the depth bound is retained as `DEPTH_LIMIT_REACHED`. The global path cap prevents unbounded combinatorial growth. If the cap is reached, status becomes `INCOMPLETE_BOUNDED_EXPLORATION`; no claim is made about paths not enumerated.

Dead ends that are not declared terminal nodes are reported explicitly.

## 5. Output and statuses

Each path retains end node, exact traversed edge keys, accumulated Boolean condition, predicate provenance, and terminal/cut/contradiction status.

Aggregate statuses:
- `CONTRADICTIONS_FOUND`: at least one enumerated path contains a direct opposite-polarity atom conflict;
- `PATHS_ENUMERATED_WITH_LIMITED_BOOLEAN_REASONING`: enumeration completed without a direct contradiction;
- `INCOMPLETE_BOUNDED_EXPLORATION`: path/depth bound prevented complete enumeration.

A contradictory path is not automatically removed from the report. It is retained as a counterexample to the supplied path constraints and can be audited.

## 6. Complexity and bounds

In the absence of cycles, enumeration is O(P × D × Q), where P is emitted paths, D maximum path depth, and Q predicates processed per edge, with output memory O(P × D). Branching can grow exponentially with graph depth; therefore both limits are mandatory configurable controls.

The current implementation uses recursive depth-first traversal. The depth limit bounds recursion. Production use should set limits according to local memory and stack constraints.

## 7. Non-goals

No general SAT/SMT, arithmetic interval reasoning, string constraints, equality substitution, predicate implication, alias analysis, loop invariant, termination proof, path feasibility certificate, expression execution, graph mutation, or execution authorization.

## 8. Integration

```php
use IThink\\AgiPhp\\Analysis\\SymbolicPathAnalyzer;

$graph = $graphRepository->getGraph($graphId);
if ($graph === null) {
    throw new RuntimeException('Graph not found');
}

// Each mapping is manually/source-groundedly normalized; never infer atoms from labels.
$edgePredicates = [
    'edge-true' => [['atom' => 'sensor_ready', 'polarity' => true, 'source' => 'source-span:120-145']],
    'edge-false' => [['atom' => 'sensor_ready', 'polarity' => false, 'source' => 'source-span:146-171']],
];
$report = (new SymbolicPathAnalyzer())->analyze(
    $graph,
    $edgePredicates,
    ['sequential', 'true', 'false', 'loop_body', 'loop_exit', 'exception'],
    500,
    128
);
```

The example edge keys and source locators are illustrative only; they must be replaced with actual graph edge keys and verified source spans.

## 9. Validation

EXP-100 defines 32 manual scenarios. All remain NOT_STARTED until locally executed. GitHub Actions (CL) must not be used without explicit owner approval.
