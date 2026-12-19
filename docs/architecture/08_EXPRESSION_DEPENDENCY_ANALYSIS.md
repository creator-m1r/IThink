# ALG-EXPR-DEP-001 — Explicit Expression Dependency Analysis

**Version:** 1.0.0  
**Status:** Source implementation published; local validation NOT_STARTED.  
**Implementation:** `AGI_php/src/Analysis/ExpressionDependencyAnalyzer.php`  
**Input:** immutable hydrated result of `AlgorithmExpressionRepository::getExpressionSet()`  
**Execution policy:** analysis only; no expression or algorithm execution.

## 1. Purpose and position in the cognitive pipeline

This layer derives a variable-dependency model from an already persisted Typed Expression AST. It makes relationships between expressions inspectable without evaluating their operators or assuming that expression list order represents program order.

Pipeline:

`immutable source → reviewed extraction → algorithm passport → operation graph → expression AST → dependency analysis`

The analyzer is deliberately downstream from AST validation. It does not replace source provenance checks, graph validation, or static type checks.

## 2. Analytical question

For each expression explicitly bound to a graph variable, which other declared graph variables does that expression explicitly reference?

If expression E writes target variable T and contains a variable-reference node to variable S, the analyzer records a directed dependency S → T, labelled with E.

This relation means only “the AST explicitly references S in an expression bound to T.” It does not mean that S is initialized, available at runtime, causally sufficient, or read before T is written.

## 3. Input contract

The input must be a hydrated expression-set array containing:

- `expression_set_id`;
- `graph_id`;
- `expressions[]`, each with `expression_key`, `target_kind`, `target_key`, `target_scope_key`, and `nodes[]`;
- each node with `expression_node_id` and `node_type_key`;
- each `variable_reference` node with `variable_key` and `variable_scope_key`.

The intended producer is `AlgorithmExpressionRepository::getExpressionSet()`. The analyzer validates its own minimum input shape but does not independently reload or revalidate SQL provenance. Callers must supply the stored immutable snapshot, not arbitrary untrusted AST data.

## 4. Variable identity

A variable is identified by the exact pair:

`(scope_key, variable_key)`

No case folding, trimming, aliasing, or scope fallback is performed. The serialized `variable_id` is length-prefixed for the scope to avoid ambiguous concatenation.

## 5. Derived structures

### 5.1 Variable registry

The union of variables referenced by AST nodes and variables targeted by expressions. This is a local analysis registry, not a replacement for the parent graph's authoritative variable registry.

### 5.2 Dependency edges

For every variable-target expression, each unique variable reference creates one edge:

`referenced variable → target variable`

Each edge preserves `expression_key`. Duplicate reads of the same variable within one expression do not multiply the dependency edge.

### 5.3 Readers and writers

Readers identify expressions containing a variable reference. Writers identify expressions explicitly targeting a variable. The analyzer reports:

- `NO_WRITER_IN_THIS_EXPRESSION_SET` when a referenced variable has no writer among this snapshot's expressions;
- `WRITE_CONFLICT_REQUIRES_REVIEW` when more than one expression targets the same variable.

Neither condition is automatically an error. A variable may be initialized externally, and multiple writers may be mutually exclusive branches. Resolving those cases requires a later control-flow/path analysis.

### 5.4 Cycles

Tarjan strongly connected components identify structural cycles in the dependency relation. A one-vertex component is a cycle only when it has a self-edge.

A cycle is reported as `CYCLE_DETECTED_NOT_EXECUTION_ORDER`. It is not proof of an infinite loop, deadlock, invalid algorithm, or impossible execution.

## 6. Output contract

The report includes:

- contract and analysis version;
- source expression-set and graph identifiers;
- deterministic status;
- variable registry;
- sorted dependency edges and adjacency map;
- strongly connected dependency components;
- multiple-writer findings;
- unresolved reads;
- unbound expressions;
- unknown AST nodes;
- explicit counts and limitations.

The report always sets `execution_authorized=false` and `semantic_correctness_proven=false`.

Statuses:

- `DEPENDENCIES_EXTRACTED`: explicit dependency relations extracted, no cycle or multiple-writer finding;
- `REVIEW_REQUIRED`: a cycle or multiple-writer finding exists;
- `PARTIALLY_UNRESOLVED`: unknown AST nodes remain. This status takes precedence while the detailed findings remain present.

An unresolved read alone is reported as a limitation/finding and does not change the aggregate status, because absence of a writer in one expression snapshot does not prove a missing initialization in the full algorithm.

## 7. Determinism and complexity

All variable IDs, adjacency targets, edges, SCC members, and SCC collections are sorted before returning. Given the same hydrated snapshot, the output is byte-for-byte stable after canonical JSON serialization.

Let V be the number of distinct variables and E the number of distinct dependency edges. Tarjan SCC runs in O(V + E) time and O(V + E) auxiliary space. AST node scanning is O(N), where N is the number of nodes. Sorting adds O(V log V + E log E) worst-case work.

The recursive Tarjan implementation is suitable for bounded expression snapshots. A future iterative implementation is required if repository limits permit adversarially deep dependency graphs.

## 8. Non-goals and prohibited inference

This layer does not:

1. evaluate literals or operators;
2. infer assignment order from expression ordinals;
3. prove definite assignment or variable initialization;
4. distinguish branch-exclusive writers;
5. infer function side effects;
6. infer data dependencies not explicitly represented by variable-reference AST nodes;
7. prove causal relations, semantic equivalence, or source fidelity;
8. decide whether a cycle is operationally valid;
9. promote a candidate algorithm or skill;
10. authorize execution.

Unknown and absent information remain explicit. No heuristic repair, silent coercion, or automatic graph rewrite is permitted.

## 9. Integration example

```php
use IThink\\AgiPhp\\Analysis\\ExpressionDependencyAnalyzer;
use IThink\\AgiPhp\\Memory\\AlgorithmExpressionRepository;

$repository = new AlgorithmExpressionRepository($pdo, $memory);
$expressionSet = $repository->getExpressionSet($expressionSetId);
if ($expressionSet === null) {
    throw new RuntimeException('Expression set not found');
}

$report = (new ExpressionDependencyAnalyzer())->analyze($expressionSet);
echo json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
```

This is an in-process analysis call. No database rows are mutated.

## 10. Manual validation plan

EXP-98 covers deterministic output, exact scoped identity, direct and transitive dependencies, self-cycles, multi-variable cycles, disconnected variables, duplicate reads, multiple writers, unresolved reads, unknown nodes, malformed input, and proof that input snapshots remain unchanged.

**Current validation status:** NOT_STARTED. Publishing this source is not evidence that PHP lint or runtime scenarios passed. GitHub Actions (CL) must not be used without explicit owner approval.
