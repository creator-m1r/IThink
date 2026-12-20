# EXP-97 — SQL-backed Typed Expression AST

**Status:** NOT_STARTED. No local PHP lint, SQLite migration execution or test execution is claimed.  
**Execution policy:** manual/local only. GitHub Actions (CL) prohibited without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-97-01 | Install migrations 001–006 on a fresh SQLite database | All memory and AST tables exist | NOT_STARTED |
| EXP-97-02 | Install migration set twice | Idempotent schema and registry seeds | NOT_STARTED |
| EXP-97-03 | Existing database with migrations 001–005 | Migration 006 adds AST layer without rewriting old rows | NOT_STARTED |
| EXP-97-04 | Missing migration 006 | Initialization fails explicitly | NOT_STARTED |
| EXP-97-05 | Read expression node type registry | Node vocabulary comes from SQL | NOT_STARTED |
| EXP-97-06 | Read value type registry | JSON primitive kinds come from SQL | NOT_STARTED |
| EXP-97-07 | Read operator registry | Arity and type contracts come from SQL | NOT_STARTED |
| EXP-97-08 | Unknown AST node type | Input rejected | NOT_STARTED |
| EXP-97-09 | Unknown literal type | Input rejected | NOT_STARTED |
| EXP-97-10 | Unknown operator key | Input rejected | NOT_STARTED |
| EXP-97-11 | Literal boolean with boolean JSON | Accepted | NOT_STARTED |
| EXP-97-12 | Literal boolean with string JSON | Input rejected | NOT_STARTED |
| EXP-97-13 | Literal integer with fractional JSON | Input rejected | NOT_STARTED |
| EXP-97-14 | Decimal literal with integer JSON | Accepted by declared JSON kind | NOT_STARTED |
| EXP-97-15 | Literal with array/object/null value | Input rejected by current primitive registry | NOT_STARTED |
| EXP-97-16 | Variable reference to existing graph variable | Type resolved from graph declaration | NOT_STARTED |
| EXP-97-17 | Variable reference to missing variable | Input rejected | NOT_STARTED |
| EXP-97-18 | Variable reference with wrong scope | Input rejected | NOT_STARTED |
| EXP-97-19 | Variable declared as unknown | Type status TYPE_UNRESOLVED | NOT_STARTED |
| EXP-97-20 | Operator with exact allowed operand types | Type status TYPE_CHECKED | NOT_STARTED |
| EXP-97-21 | Operator with incompatible known operand type | Type status TYPE_INVALID | NOT_STARTED |
| EXP-97-22 | Operator with unknown operand type | Type status TYPE_UNRESOLVED | NOT_STARTED |
| EXP-97-23 | Operator with too few children | Type status TYPE_INVALID | NOT_STARTED |
| EXP-97-24 | Operator with too many children | Type status TYPE_INVALID | NOT_STARTED |
| EXP-97-25 | Operator result type | Derived from SQL registry | NOT_STARTED |
| EXP-97-26 | Unknown AST node | Preserved with TYPE_UNRESOLVED | NOT_STARTED |
| EXP-97-27 | Missing expression root | Input rejected | NOT_STARTED |
| EXP-97-28 | Root node does not exist | Input rejected | NOT_STARTED |
| EXP-97-29 | Declared root has a parent | Structural status INCOMPLETE | NOT_STARTED |
| EXP-97-30 | More than one root | Structural status INCOMPLETE | NOT_STARTED |
| EXP-97-31 | Disconnected AST node | Structural status INCOMPLETE | NOT_STARTED |
| EXP-97-32 | AST cycle | Structural status INCOMPLETE | NOT_STARTED |
| EXP-97-33 | Literal node with child | Structural status INCOMPLETE | NOT_STARTED |
| EXP-97-34 | Variable-reference node with child | Structural status INCOMPLETE | NOT_STARTED |
| EXP-97-35 | Child has two parents | Input rejected | NOT_STARTED |
| EXP-97-36 | Duplicate child ordinal | Input rejected | NOT_STARTED |
| EXP-97-37 | Edge references absent parent | Input rejected | NOT_STARTED |
| EXP-97-38 | Edge references absent child | Input rejected | NOT_STARTED |
| EXP-97-39 | Edge self-reference | Input rejected | NOT_STARTED |
| EXP-97-40 | Duplicate expression key | Input rejected | NOT_STARTED |
| EXP-97-41 | Duplicate node key | Input rejected | NOT_STARTED |
| EXP-97-42 | Target graph node exists | Binding accepted | NOT_STARTED |
| EXP-97-43 | Target graph node missing | Input rejected | NOT_STARTED |
| EXP-97-44 | Target graph edge exists | Binding accepted | NOT_STARTED |
| EXP-97-45 | Target graph variable exists | Binding accepted | NOT_STARTED |
| EXP-97-46 | Unbound expression with non-empty target key | Input rejected | NOT_STARTED |
| EXP-97-47 | Source extraction belongs to another document | Input rejected | NOT_STARTED |
| EXP-97-48 | Source extraction belongs to another version | Input rejected | NOT_STARTED |
| EXP-97-49 | Source extraction kind is not algorithm_section_candidate | Input rejected | NOT_STARTED |
| EXP-97-50 | Latest source review is UNREVIEWED | Input rejected | NOT_STARTED |
| EXP-97-51 | Earlier acceptance superseded by NEEDS_REVISION | Input rejected | NOT_STARTED |
| EXP-97-52 | Review changes before write transaction | Transactional recheck rejects persistence | NOT_STARTED |
| EXP-97-53 | Source excerpt differs from immutable bytes | Input rejected | NOT_STARTED |
| EXP-97-54 | Source range lies outside accepted extraction | Input rejected | NOT_STARTED |
| EXP-97-55 | Source excerpt hash | Repository computes SHA-256 | NOT_STARTED |
| EXP-97-56 | Same AST input imported twice | Second import UNCHANGED | NOT_STARTED |
| EXP-97-57 | Changed AST content | New immutable expression-set revision | NOT_STARTED |
| EXP-97-58 | Changed AST with same node keys | Child node IDs unique to new snapshot | NOT_STARTED |
| EXP-97-59 | UPDATE or DELETE expression set/node/edge | Append-only SQL trigger rejects mutation | NOT_STARTED |
| EXP-97-60 | Expression-set creation | Append-only memory event is recorded | NOT_STARTED |

## Acceptance conditions

1. SQL registries own node, value and operator vocabularies.
2. Every AST node has exact accepted-source provenance.
3. Variable references resolve only against the exact declared graph scope.
4. AST structure, static typing and semantic truth remain separate statuses.
5. Unknown values remain unknown; no implicit coercion or evaluation occurs.
6. Expression snapshots and child records are append-only and idempotent.
7. Execution authorization remains false.
8. All 60 scenarios remain NOT_STARTED until actually run and recorded.
