# SQL-backed Algorithm Operation Graph

**Contract:** ALG-OPGRAPH-001  
**Version:** 1.0.0  
**Status:** Implemented in source; local execution NOT_STARTED.  
**Migration:** `database/schema/005_memory_operation_graph.sql`  
**Implementation:** `AGI_php/src/Memory/AlgorithmOperationGraphRepository.php`

## 1. Purpose and place in the knowledge pipeline

The operation graph is the next representation layer after the reviewed algorithm-passport candidate:

`source document → immutable document version → exact section extraction → human review → passport candidate → operation graph candidate`

The passport answers which aspects of a procedure are described. The operation graph records the procedure as individually addressable nodes, typed transitions, scoped variables and source-backed fragments.

This layer is deliberately a representation and structural-integrity mechanism. It is not a natural-language understanding engine, proof system, safety certification, interpreter or executor.

## 2. Design invariants

1. **SQL contains extensible vocabulary.** Node types, edge types and variable types are stored in SQL registry tables. PHP loads registry rows; adding a new type or label does not require adding a domain-specific PHP branch.
2. **PHP contains generic mechanics.** It validates input shape, resolves registry rows, checks references, verifies source provenance, computes deterministic identities, stores snapshots and performs graph-structure checks.
3. **Source is never replaced by interpretation.** Every node, edge and variable declaration references an accepted extraction and an exact byte range in the immutable source document. The stored excerpt must byte-match the original document.
4. **Review is rechecked transactionally.** The latest extraction review must be `ACCEPTED_FOR_STRUCTURING` both during preflight and again inside the graph write transaction.
5. **Snapshots are append-only.** Graph headers, nodes, edges, variables and type registries cannot be updated or deleted. Changed content produces another graph snapshot/revision.
6. **Unknowns remain explicit.** The `unknown` node and variable types preserve unresolved material. No type coercion or guessed operation is performed.
7. **No promotion or execution.** Every graph remains `CANDIDATE`; `execution_authorized=0`. The database constraint rejects any attempt to store an executable graph status.
8. **Completeness is not correctness.** A structurally valid graph is not thereby semantically correct, scientifically supported, safe, terminating or useful.

## 3. Migration 005 and registry tables

Migration 005 creates:

- `memory_operation_node_types`: node type key, display label, description, entry/terminal flags and required control-output labels;
- `memory_operation_edge_types`: edge type key, display label, edge domain, optional control label and description;
- `memory_operation_variable_types`: variable type key, display label and description;
- `memory_operation_graphs`: immutable graph header, source and graph hashes, revision, structural report and explicit non-execution statuses;
- `memory_operation_graph_nodes`: atomic operation/condition/state/loop/return/error/entry/exit/unknown nodes;
- `memory_operation_graph_edges`: typed control, exception, data and state transitions;
- `memory_operation_graph_variables`: variable declarations, type, scope, mutability, optional initial value and provenance.

The initial SQL vocabulary contains node types `entry`, `operation`, `condition`, `state_update`, `loop`, `return`, `error`, `exit`, `unknown`; edge types `sequential`, `true`, `false`, `loop_body`, `loop_exit`, `branch`, `exception`, `data_dependency`, `state_dependency`; and variable types `boolean`, `integer`, `decimal`, `text`, `sequence`, `record`, `reference`, `unknown`.

The seeded vocabulary is an initial registry version, not a closed language. A future extension must be introduced as a controlled new registry version/migration or an explicit versioned registry design; existing definitions are not edited in place.

## 4. Node model

Every node has:

- stable graph-local `node_key`;
- `node_type_key` resolved from SQL;
- deterministic display order (`ordinal`);
- optional label and description;
- generic `payload` JSON for typed details that are not yet normalized;
- `source_extraction_id`;
- absolute UTF-8 byte offsets `source_start_byte` and exclusive `source_end_byte` into the immutable document;
- exact `source_excerpt` and SHA-256.

Node payload is preserved as data. The current layer does not interpret arbitrary payload keys as executable instructions.

### 4.1 Node categories

- `entry`: exactly one expected graph entry point;
- `operation`: an atomic action; its concrete semantics must be stated in the source-backed payload;
- `condition`: decision point requiring explicit `true` and `false` control alternatives for structural completeness;
- `state_update`: declared change to state; the current layer does not prove that the update is valid;
- `loop`: cycle boundary requiring `loop_body` and `loop_exit` alternatives;
- `return`, `error`, `exit`: terminal outcomes;
- `unknown`: retained unresolved operation; never guessed into a known type.

The node type registry stores entry/terminal flags and required outgoing control labels. The PHP validator reads those fields; it does not hardcode a list of operation categories.

## 5. Edge model

Every edge has a unique graph-local key, source and destination node keys, an SQL-defined edge type, optional condition and payload JSON, and its own exact reviewed source span.

Edge domains are distinct:

- `CONTROL`: sequential and branching control flow;
- `EXCEPTION`: exceptional control transfer;
- `DATA`: data dependency only;
- `STATE`: state dependency only.

Only CONTROL and EXCEPTION edges participate in control-flow reachability. A data dependency must never be treated as a control-flow transition.

A `condition_json` field preserves the condition representation but is not evaluated. Expression AST, symbol resolution, dimensional analysis and typed expression checking are future layers.

## 6. Variable model

A variable declaration includes a stable key, SQL-defined type key, scope, mutability (`CONSTANT`, `MUTABLE`, `UNKNOWN`), optional initial value, description and exact source provenance.

The type `unknown` is valid and means unresolved. The current graph layer does not infer a type from a variable name, check assignment compatibility, prove initialization on every path or resolve all references in node payloads.

## 7. Source provenance contract

For every node, edge and variable:

1. extraction ID must belong to the same document ID/version as the parent passport candidate;
2. extraction source hash must equal the candidate/document source hash;
3. latest append-only human review must be `ACCEPTED_FOR_STRUCTURING`;
4. the element's byte range must lie within the reviewed extraction's byte range;
5. the excerpt must equal `substr(immutable_document_text, start_byte, end_byte - start_byte)` byte-for-byte;
6. excerpt SHA-256 is calculated by the repository, not trusted from caller input.

The write transaction rechecks all latest review decisions to prevent persistence against a stale acceptance.

## 8. Structural validation

The current validator performs only graph-topology checks:

- exactly one entry node;
- at least one terminal node;
- every edge references existing nodes and a registered edge type;
- every node type exists in the SQL registry;
- every required control output from a node type is represented (e.g. true/false for condition, loop_body/loop_exit for loop);
- every node is reachable from the entry through CONTROL or EXCEPTION edges.

Missing structural requirements produce `INCOMPLETE` with explicit issue records. A graph with no reported structural issues receives `STRUCTURALLY_VALID`.

Malformed references, unknown registry keys, invalid source ranges, unaccepted reviews and excerpt mismatches are rejected before persistence.

Structural validation does **not** currently check:

- natural-language semantic correctness or fidelity of a decomposition;
- expression syntax or expression type correctness;
- variable declaration/reference resolution;
- assignment compatibility, aliasing or state invariants;
- branch-condition mutual exclusivity or exhaustiveness beyond required labels;
- loop progress, termination or boundedness;
- exception coverage or recovery correctness;
- data dependency cycles or scheduling;
- evidence quality, scientific truth, operational safety or suitability;
- reproducibility of a future execution.

Cycles are allowed in the graph because loops are legitimate. Their correctness and termination are not inferred.

## 9. Persistence API and current input boundary

The current public API is:

`new AlgorithmOperationGraphRepository(PDO $pdo, MemoryRepository $memory)`

`storeGraph(array $graph): array`

`getGraph(string $graphId): ?array`

An explicit JSON transport command is also available:

```bash
cd AGI_php
php bin/memory-store-operation-graph.php /absolute/or/relative/path/to/graph-input.json
```

The JSON file is a transfer envelope, not the long-term memory store. After validation, the graph and its child records are persisted in SQLite. The file is not imported automatically at Engine startup. It must contain `candidate_id`, `parser_key`, `parser_version`, `nodes`, `edges` and `variables`; each node, edge and variable carries its own source extraction ID, absolute start/end byte offsets and exact excerpt. Edge endpoints use graph-local node keys.

Example of the required shape (identifiers and offsets are placeholders and must be replaced with actual values from the reviewed SQL extraction):

```json
{
  "candidate_id": "sc-REPLACE_WITH_EXISTING_CANDIDATE",
  "parser_key": "manual_source_grounded_graph",
  "parser_version": "1.0.0",
  "nodes": [
    {
      "node_key": "start",
      "node_type_key": "entry",
      "ordinal": 0,
      "source_extraction_id": "extract-REPLACE",
      "source_start_byte": 120,
      "source_end_byte": 145,
      "source_excerpt": "REPLACE_WITH_EXACT_SOURCE_BYTES"
    },
    {
      "node_key": "finish",
      "node_type_key": "exit",
      "ordinal": 1,
      "source_extraction_id": "extract-REPLACE",
      "source_start_byte": 120,
      "source_end_byte": 145,
      "source_excerpt": "REPLACE_WITH_EXACT_SOURCE_BYTES"
    }
  ],
  "edges": [
    {
      "edge_key": "start-finish",
      "from_node_key": "start",
      "to_node_key": "finish",
      "edge_type_key": "sequential",
      "source_extraction_id": "extract-REPLACE",
      "source_start_byte": 120,
      "source_end_byte": 145,
      "source_excerpt": "REPLACE_WITH_EXACT_SOURCE_BYTES"
    }
  ],
  "variables": []
}
```

The `storeGraph` input contains `candidate_id`, `parser_key`, `parser_version`, and arrays `nodes`, `edges`, `variables`. Each node, edge and variable supplies its own source extraction ID, absolute start/end byte offsets and exact source excerpt. Edges refer to graph-local node keys. The repository derives persistent IDs and the graph content hash.

A repeated identical graph is idempotent and returns `UNCHANGED`. A changed graph creates a new immutable graph revision. It never mutates an earlier graph.

**Important current limitation:** no natural-language operation parser or CLI graph-construction command is implemented in this stage. The graph must be supplied as an explicit structured input by a reviewed/manual process or a future parser. The API does not claim that prose has already been decomposed automatically.

## 10. Lifecycle and trust boundaries

| Dimension | Current value |
|---|---|
| graph status | `CANDIDATE` |
| structural status | `INCOMPLETE` or `STRUCTURALLY_VALID` |
| semantic validation | `NOT_PERFORMED` |
| termination analysis | `NOT_PERFORMED` |
| evidence validation | `NOT_PERFORMED` |
| safety review | `NOT_PERFORMED` |
| execution authorization | `false` |

No method in this class executes graph nodes. No candidate is automatically promoted to `memory_algorithms`, `memory_skills` or another active knowledge projection.

## 11. Next layers (not implemented)

1. A versioned expression/condition AST registry stored in SQL.
2. A generic source-grounded operation parser that preserves ambiguous text and unresolved fragments.
3. Explicit variable reads/writes and state-transition records with source references.
4. Static symbol resolution and type compatibility checks.
5. Branch coverage, exception coverage, loop invariants and termination-analysis contracts.
6. Evidence and counterexample links at operation and transition level.
7. Independent reconstruction comparison and human approval.
8. Separate safety policy, sandbox and execution authorization contract. Execution is not part of this stage.

## 12. Validation status

EXP-96 contains 54 manual scenarios and remains `NOT_STARTED`. No local PHP lint, SQLite migration execution or test run is claimed. GitHub Actions (CL) must not be used without explicit owner approval.
