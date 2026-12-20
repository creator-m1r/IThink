# SQL-backed Typed Expression AST

**Contract:** ALG-EXPR-001  
**Version:** 1.0.0  
**Status:** Source implementation published; local execution NOT_STARTED.  
**Migration:** `database/schema/006_memory_expression_ast.sql`  
**Implementation:** `AGI_php/src/Memory/AlgorithmExpressionRepository.php`

## 1. Purpose

This layer adds a formal, source-grounded expression representation to an immutable Algorithm Operation Graph. It represents the structure of conditions, values, comparisons and arithmetic without executing them.

Pipeline:

`immutable source → reviewed extraction → algorithm passport → operation graph snapshot → expression AST snapshot`

An expression AST is not a program evaluator, theorem prover, scientific validation engine or execution permission.

## 2. Core invariants

1. **SQL owns the vocabulary.** Expression node types, value types, JSON value kinds, operator arity, result types and allowed operand types are stored in SQL registries.
2. **PHP owns generic mechanics.** It checks AST shape, resolves SQL registry rows, checks variable references, validates source provenance, infers declared static types and stores immutable snapshots.
3. **No silent coercion.** The current type checker accepts exact declared operand types only. It does not silently convert integer to decimal, text to number, unknown to a known type, or false to zero.
4. **Unknown remains unknown.** Unknown AST nodes and variables with unresolved types are retained with `TYPE_UNRESOLVED`; they are not guessed or evaluated.
5. **Every AST node is source-grounded.** Each node references an accepted `algorithm_section_candidate` extraction and an exact byte range. The excerpt must byte-match the immutable source document.
6. **Review is rechecked transactionally.** Latest source review decisions must still be `ACCEPTED_FOR_STRUCTURING` inside the write transaction.
7. **Snapshots are append-only.** Expression sets, expression declarations, AST nodes, AST edges and SQL vocabulary rows cannot be updated or deleted. Changed content produces a new expression-set snapshot and new child IDs.
8. **No execution.** `execution_authorized=0` is enforced by SQL. No evaluator is included.

## 3. SQL schema

Migration 006 creates:

- `memory_expression_node_types`: literal, variable reference, operator and unknown node types;
- `memory_expression_value_types`: declared value types and allowed JSON primitive kinds;
- `memory_expression_operator_types`: operator arity, result type and allowed operand types;
- `memory_operation_expression_sets`: immutable expression-set snapshot, revision, content hash and validation statuses;
- `memory_operation_expressions`: named expressions, purpose, binding target and root-node reference;
- `memory_operation_expression_nodes`: typed AST nodes, literal/reference/operator data and source provenance;
- `memory_operation_expression_edges`: ordered parent-child relationships and argument roles.

Initial value vocabulary: `boolean`, `integer`, `decimal`, `text`, `unknown`.

Initial node vocabulary: `literal`, `variable_reference`, `operator`, `unknown`.

Initial operators include boolean NOT/AND/OR, integer equality/less-than and integer addition/subtraction. These are registry rows, not PHP switch cases. New operators require a controlled SQL registry version/migration; published rows are append-only.

## 4. AST model

Each expression declaration contains:

- `expression_key`, purpose and optional binding target;
- target kind: `node`, `edge`, `variable` or `unbound`;
- target key and target scope;
- exactly one declared root node key;
- a node collection and ordered parent-child edge collection.

Each node contains one of:

- literal: `literal_type_key` and JSON primitive `literal_value`;
- variable reference: exact `variable_key` and `variable_scope_key` resolved against the parent graph's declared variables;
- operator: SQL registry `operator_key`;
- unknown: retained unresolved fragment.

Operator arguments are ordered by `child_ordinal`; `argument_role` preserves an optional source-grounded role. Each AST node has its own extraction ID, absolute byte range and exact source excerpt. Edges connect nodes within the same expression snapshot. A child may have at most one parent, so the current AST is a tree rather than a shared-subexpression DAG.

## 5. Structural validation

The repository checks:

- unique expression keys and node keys;
- known SQL node/operator/value type keys;
- exactly one declared root and no parent on that root;
- no missing or self-referential edge endpoints;
- no child with multiple parents;
- no duplicate child ordinal under one parent;
- all nodes reachable from the root;
- no AST cycles;
- literal and variable-reference nodes have no children;
- variable references resolve to a declared variable in the exact scope;
- target bindings refer to existing graph nodes, edges or variables.

Structural failures are retained in a report with `structural_status=INCOMPLETE` when the supplied representation is safe to preserve. Malformed references and invalid source provenance are rejected before persistence.

## 6. Conservative static type checking

Type inference proceeds from leaf nodes toward the root:

- literal node type comes from its SQL-declared literal type;
- variable reference type comes from the referenced graph variable declaration;
- operator result type comes from the SQL operator registry;
- unknown node or unknown variable type remains `unknown`.

For an operator the checker compares actual child count to registry arity and each known operand type to the registry's allowed operand type set.

Possible aggregate statuses:

- `TYPE_CHECKED`: every expression node has a resolved type and all declared operator contracts match;
- `TYPE_UNRESOLVED`: one or more types or operator inputs remain unknown;
- `TYPE_INVALID`: an operator arity or known operand-type mismatch exists;
- `NOT_PERFORMED`: reserved for snapshots where type checking is deliberately unavailable.

This is a narrow static consistency check. It does not evaluate expressions, prove branch truth, validate variable initialization on every path, establish dimensional correctness, infer physical units, prove overflow safety, or show that an expression faithfully represents its prose source.

No implicit conversions exist in v1. A future conversion must be an explicit, source-grounded AST node and a separately versioned conversion contract.

## 7. Persistence API and CLI

Public API:

`new AlgorithmExpressionRepository(PDO $pdo, MemoryRepository $memory)`

`storeExpressionSet(array $input): array`

`getExpressionSet(string $expressionSetId): ?array`

Explicit JSON transport:

```bash
cd AGI_php
php bin/memory-store-expression-ast.php expression-set-input.json
```

The JSON file is only an import envelope. The durable copy is stored in SQL. Import is explicit and is not performed automatically at Engine startup.

The input contains `graph_id`, `parser_key`, `parser_version` and `expressions`. Each expression has a root, node list, edge list and optional graph target. Each AST node must cite an accepted source extraction and exact source byte range.

## 8. Lifecycle and trust boundaries

| Dimension | Current value |
|---|---|
| expression-set status | immutable candidate snapshot |
| structural status | `INCOMPLETE` or `STRUCTURALLY_VALID` |
| type status | `TYPE_CHECKED`, `TYPE_UNRESOLVED`, `TYPE_INVALID` |
| expression evaluation | `NOT_IMPLEMENTED` |
| semantic fidelity review | `NOT_PERFORMED` |
| dimensional/unit analysis | `NOT_PERFORMED` |
| scientific/evidence validation | `NOT_PERFORMED` |
| safety review | `NOT_PERFORMED` |
| execution authorization | `false` |

An expression set never changes the parent operation graph. A new interpretation creates a new expression-set revision. No expression is executed and no algorithm or skill is promoted automatically.

## 9. Explicit limitations and next layers

Not implemented:

1. decimal exactness and rational arithmetic profile;
2. dimensional units and physical quantity algebra;
3. arrays, records, indexing and field access;
4. function signatures, pure-function registry and function-call AST nodes;
5. explicit conversion nodes;
6. variable read/write sets and definite-assignment analysis;
7. expression-to-source semantic fidelity review;
8. branch condition satisfiability, mutual exclusion and exhaustiveness;
9. symbolic simplification or theorem proving;
10. any evaluator or execution sandbox.

These omissions are intentional. The first goal is a trustworthy, inspectable representation and conservative static checking—not a premature execution engine.

## 10. Validation status

EXP-97 contains 60 manual scenarios and remains `NOT_STARTED`. No local PHP lint, SQLite migration execution or test run is claimed. GitHub Actions (CL) must not be used without explicit owner approval.
