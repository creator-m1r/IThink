# EXP-96 — SQL-backed Algorithm Operation Graph

**Status:** NOT_STARTED. No local PHP lint, SQLite migration execution or test execution is claimed.  
**Execution policy:** manual/local only. GitHub Actions (CL) prohibited without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-96-01 | Install migrations 001–005 on a fresh SQLite database | All core, document, extraction, structuring and graph tables exist | NOT_STARTED |
| EXP-96-02 | Install migration set twice | Idempotent schema and registry seed rows | NOT_STARTED |
| EXP-96-03 | Existing database with migrations 001–004 | Migration 005 adds graph layer without rewriting earlier rows | NOT_STARTED |
| EXP-96-04 | Missing migration 005 | Initialization fails explicitly | NOT_STARTED |
| EXP-96-05 | Read node type registry | Node vocabulary comes from SQL | NOT_STARTED |
| EXP-96-06 | Read edge type registry | Edge domains and control labels come from SQL | NOT_STARTED |
| EXP-96-07 | Read variable type registry | Variable type vocabulary comes from SQL | NOT_STARTED |
| EXP-96-08 | Unknown node type key | Graph persistence rejected | NOT_STARTED |
| EXP-96-09 | Unknown edge type key | Graph persistence rejected | NOT_STARTED |
| EXP-96-10 | Unknown variable type key | Graph persistence rejected | NOT_STARTED |
| EXP-96-11 | Duplicate node key | Graph persistence rejected | NOT_STARTED |
| EXP-96-12 | Duplicate edge key | Graph persistence rejected | NOT_STARTED |
| EXP-96-13 | Duplicate variable key in same scope | Graph persistence rejected | NOT_STARTED |
| EXP-96-14 | Edge references missing source node | Graph persistence rejected | NOT_STARTED |
| EXP-96-15 | Edge references missing destination node | Graph persistence rejected | NOT_STARTED |
| EXP-96-16 | Empty node collection | Graph persistence rejected | NOT_STARTED |
| EXP-96-17 | Candidate ID does not exist | Graph persistence rejected | NOT_STARTED |
| EXP-96-18 | Candidate source document version missing | Graph persistence rejected | NOT_STARTED |
| EXP-96-19 | Candidate/document source hash mismatch | Graph persistence rejected | NOT_STARTED |
| EXP-96-20 | Extraction belongs to another document | Graph persistence rejected | NOT_STARTED |
| EXP-96-21 | Extraction belongs to another version | Graph persistence rejected | NOT_STARTED |
| EXP-96-22 | Latest extraction review is UNREVIEWED | Graph persistence rejected | NOT_STARTED |
| EXP-96-23 | Latest extraction review is REJECTED | Graph persistence rejected | NOT_STARTED |
| EXP-96-24 | Earlier acceptance superseded by NEEDS_REVISION | Graph persistence rejected | NOT_STARTED |
| EXP-96-25 | Review changes after preflight but before write transaction | Transactional recheck rejects stale acceptance | NOT_STARTED |
| EXP-96-26 | Source start offset is negative | Graph persistence rejected | NOT_STARTED |
| EXP-96-27 | Source end offset is not after start | Graph persistence rejected | NOT_STARTED |
| EXP-96-28 | Source range lies outside reviewed extraction | Graph persistence rejected | NOT_STARTED |
| EXP-96-29 | Source excerpt differs from immutable bytes | Graph persistence rejected | NOT_STARTED |
| EXP-96-30 | Source excerpt is empty | Graph persistence rejected | NOT_STARTED |
| EXP-96-31 | Source excerpt hash | Repository computes SHA-256 from exact excerpt | NOT_STARTED |
| EXP-96-32 | Exactly one entry and one reachable terminal | Structural status STRUCTURALLY_VALID | NOT_STARTED |
| EXP-96-33 | No entry node | Structural status INCOMPLETE with ENTRY_COUNT issue | NOT_STARTED |
| EXP-96-34 | Multiple entry nodes | Structural status INCOMPLETE with ENTRY_COUNT issue | NOT_STARTED |
| EXP-96-35 | No terminal node | Structural status INCOMPLETE with NO_TERMINAL_NODE issue | NOT_STARTED |
| EXP-96-36 | Unreachable node | Structural status INCOMPLETE with UNREACHABLE_NODE issue | NOT_STARTED |
| EXP-96-37 | Condition missing true edge | Structural status INCOMPLETE | NOT_STARTED |
| EXP-96-38 | Condition missing false edge | Structural status INCOMPLETE | NOT_STARTED |
| EXP-96-39 | Condition has true and false edges | Required control outputs satisfied | NOT_STARTED |
| EXP-96-40 | Loop missing loop_body | Structural status INCOMPLETE | NOT_STARTED |
| EXP-96-41 | Loop missing loop_exit | Structural status INCOMPLETE | NOT_STARTED |
| EXP-96-42 | Loop body returns to loop node | Cycle retained; no termination claim | NOT_STARTED |
| EXP-96-43 | DATA edge between nodes | Does not count as control-flow reachability | NOT_STARTED |
| EXP-96-44 | STATE edge between nodes | Does not count as control-flow reachability | NOT_STARTED |
| EXP-96-45 | EXCEPTION edge | Participates in control reachability and retains its own domain | NOT_STARTED |
| EXP-96-46 | Variable type unknown | Preserved without inferred coercion | NOT_STARTED |
| EXP-96-47 | Variable mutability UNKNOWN | Accepted as unresolved metadata | NOT_STARTED |
| EXP-96-48 | Same graph submitted twice | Same graph ID; second call UNCHANGED | NOT_STARTED |
| EXP-96-49 | Changed graph content for same candidate/parser version | New immutable graph revision | NOT_STARTED |
| EXP-96-50 | UPDATE or DELETE graph/node/edge/variable | Append-only SQL trigger rejects mutation | NOT_STARTED |

| EXP-96-51 | Changed graph snapshot reuses node keys | Child node/edge/variable IDs remain unique to the new graph snapshot | NOT_STARTED |

| EXP-96-52 | Malformed payload/condition metadata | Graph persistence rejects malformed non-array metadata instead of silently discarding it | NOT_STARTED |

| EXP-96-53 | Source extraction kind is not algorithm_section_candidate | Operation graph persistence rejects the source span | NOT_STARTED |

| EXP-96-54 | Explicit JSON graph CLI | Valid reviewed graph JSON is stored in SQL; no startup import or execution occurs | NOT_STARTED |

## Acceptance conditions

1. Registry vocabularies are read from SQL, not embedded in PHP domain branches.
2. Every graph element is grounded in an accepted extraction and exact immutable document byte range.
3. Review decisions are rechecked inside the graph write transaction.
4. Graph snapshots and all child records are append-only and idempotent for identical content.
5. Structural validation is explicitly separate from semantic, scientific, evidence, termination, safety and execution validation.
6. All graphs remain CANDIDATE and non-executable.
7. All 50 scenarios remain NOT_STARTED until actually run and recorded.
