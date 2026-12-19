# EXP-98 — Expression Dependency Analysis

**Status:** NOT_STARTED. No local PHP lint or runtime execution is claimed.  
**Contract:** ALG-EXPR-DEP-001  
**Execution policy:** manual/local only. GitHub Actions (CL) prohibited without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-98-01 | Empty expressions collection | Empty deterministic report | NOT_STARTED |
| EXP-98-02 | One variable-target expression with one variable reference | One directed dependency edge | NOT_STARTED |
| EXP-98-03 | Expression references the same variable twice | One deduplicated edge for that expression | NOT_STARTED |
| EXP-98-04 | Two expressions target different variables and form a chain | Two edges and stable adjacency | NOT_STARTED |
| EXP-98-05 | Two-variable dependency cycle | One SCC containing both variables | NOT_STARTED |
| EXP-98-06 | Self-reference in a variable-target expression | One SELF_CYCLE finding | NOT_STARTED |
| EXP-98-07 | Acyclic chain | No cycle finding | NOT_STARTED |
| EXP-98-08 | Two expressions target the same scoped variable | Multiple-writer review finding | NOT_STARTED |
| EXP-98-09 | Same variable key in different scopes | Two distinct variable identities | NOT_STARTED |
| EXP-98-10 | Variable reference has no writer in this expression set | Unresolved-read finding, no automatic rejection | NOT_STARTED |
| EXP-98-11 | Unbound expression contains variable references | Readers retained; no target dependency edge | NOT_STARTED |
| EXP-98-12 | Unknown AST node | Explicit unresolved-node finding | NOT_STARTED |
| EXP-98-13 | Malformed expression row | InvalidArgumentException | NOT_STARTED |
| EXP-98-14 | Missing expression-set identifier | InvalidArgumentException | NOT_STARTED |
| EXP-98-15 | Duplicate expression_key | InvalidArgumentException | NOT_STARTED |
| EXP-98-16 | Duplicate expression_node_id in one expression | InvalidArgumentException | NOT_STARTED |
| EXP-98-17 | Reordered input expressions | Identical canonical report | NOT_STARTED |
| EXP-98-18 | Reordered AST nodes | Identical dependency report | NOT_STARTED |
| EXP-98-19 | Repeated analysis of the same snapshot | Identical report | NOT_STARTED |
| EXP-98-20 | Snapshot contains a cycle | execution_authorized remains false | NOT_STARTED |
| EXP-98-21 | Snapshot contains multiple writers | semantic_correctness_proven remains false | NOT_STARTED |
| EXP-98-22 | Analyzer called on hydrated repository snapshot | Correctly reads persisted node field names | NOT_STARTED |
| EXP-98-23 | Analyzer called on an incomplete arbitrary array | Explicit rejection, no guessed defaults | NOT_STARTED |
| EXP-98-24 | Input array before and after analysis | Input remains unchanged | NOT_STARTED |
| EXP-98-25 | Unknown variable type metadata on a node | No type inference or coercion is attempted | NOT_STARTED |
| EXP-98-26 | Large sparse dependency graph | Completes within documented local resource limit | NOT_STARTED |
| EXP-98-27 | Deep dependency graph | Recursion limit documented; no silent truncation | NOT_STARTED |
| EXP-98-28 | Expression set with no variable-target expressions | No false dependency edges | NOT_STARTED |
| EXP-98-29 | Multiple disconnected SCCs | Every cyclic component reported deterministically | NOT_STARTED |
| EXP-98-30 | Same dependency represented by different expressions | Both expression-attributed edges retained | NOT_STARTED |

## Acceptance conditions

1. Only explicit variable-reference AST nodes create read relations.
2. Only explicit variable-target expressions create write targets.
3. Scope is part of variable identity.
4. Every dependency edge retains its originating expression key.
5. SCC detection is deterministic and does not imply execution order.
6. Multiple writers and unresolved reads are findings, not automatic semantic verdicts.
7. No input snapshot is mutated.
8. No expression is evaluated and no execution permission is produced.
9. All 30 scenarios are manually executed and recorded before changing status from NOT_STARTED.
