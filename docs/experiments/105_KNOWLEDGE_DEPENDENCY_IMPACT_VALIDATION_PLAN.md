# EXP-105 — Knowledge Dependency and Impact Propagation Validation Plan

**Algorithm:** ALG-LOGIC-005  
**Contract:** AL-AR04-005  
**Status:** NOT_STARTED — scenarios are specifications, not executed results.  
**Execution policy:** manual/local only; GitHub Actions (CL) prohibited without explicit owner approval.

## Objective

Validate explicit prerequisite-to-dependent edges, exact version matching, deterministic bounded traversal, cycle handling, provenance paths, immutable persistence and the non-destructive review-needed semantics.

## Fixture graph

Use a synthetic graph with:
- evidence E-1 -> hypothesis H-1@2;
- hypothesis H-1@2 -> conclusion C-1@1;
- conclusion C-1@1 -> algorithm A-1@3;
- algorithm A-1@3 -> skill S-1@1;
- independent evidence E-2 -> conclusion C-2@1;
- optional cycle C-1@1 -> hypothesis H-1@2 for cycle reporting.

Every edge must have a unique dependency ID and explicit provenance. Do not derive the graph from labels or prose.

## Scenarios

| ID | Scenario | Expected result |
|---|---|---|
| EXP-105-001 | One edge | One dependent at depth 1 |
| EXP-105-002 | Four-edge chain | Four dependents at depths 1..4 |
| EXP-105-003 | Branching graph | All reachable dependents emitted |
| EXP-105-004 | Diamond graph | Shared dependent emitted once at minimum depth |
| EXP-105-005 | Cycle returning to root | Cycle reported; traversal terminates |
| EXP-105-006 | Cycle among descendants | Cycle reported; no infinite traversal |
| EXP-105-007 | Same entity, distinct versions | Versions remain distinct nodes |
| EXP-105-008 | Versioned root | Only exact source-version edges traversed |
| EXP-105-009 | Unversioned root | Only unversioned source edges traversed |
| EXP-105-010 | Relation type preserved | Every path step retains its relation type |
| EXP-105-011 | Edge provenance | Stored provenance round-trips exactly |
| EXP-105-012 | Stable ordering | Same input set in different order yields identical report |
| EXP-105-013 | Duplicate edge IDs | SQL primary key rejects duplicate identity |
| EXP-105-014 | Duplicate semantic edges | Distinct edge IDs remain distinct claims |
| EXP-105-015 | Empty graph | Complete report with zero dependents |
| EXP-105-016 | Unknown root | Empty reachable set; no fabricated entity |
| EXP-105-017 | Depth cap | Incomplete status and MAX_DEPTH |
| EXP-105-018 | Node cap | Incomplete status and MAX_NODES |
| EXP-105-019 | Edge cap | Incomplete status and MAX_EDGES |
| EXP-105-020 | Invalid zero depth | Input rejected |
| EXP-105-021 | Invalid negative node cap | Input rejected |
| EXP-105-022 | Invalid non-integer cap | Input rejected |
| EXP-105-023 | Missing edge identity | Input rejected |
| EXP-105-024 | Missing endpoint kind | Input rejected |
| EXP-105-025 | Empty endpoint ID | Input rejected |
| EXP-105-026 | Empty relation type | Input rejected |
| EXP-105-027 | Object-valued provenance | Input rejected |
| EXP-105-028 | Report hash | Stored SHA-256 matches canonical report JSON |
| EXP-105-029 | Report retrieval | Root, limits, items and paths round-trip |
| EXP-105-030 | Report immutability | UPDATE and DELETE rejected by triggers |
| EXP-105-031 | Dependency immutability | UPDATE and DELETE rejected by triggers |
| EXP-105-032 | Event immutability | UPDATE and DELETE rejected by triggers |
| EXP-105-033 | Recheck event per dependent | Every impacted entity has an audit event |
| EXP-105-034 | Root event reference | Triggering event ref persists unchanged |
| EXP-105-035 | Repeated analysis | Separate immutable reports are created |
| EXP-105-036 | Same dependent in two reports | Both report contexts remain available |
| EXP-105-037 | Lifecycle preservation | Impact analysis does not update hypothesis status |
| EXP-105-038 | Falsity boundary | Missing/withdrawn root does not mark dependent false |
| EXP-105-039 | External entity | Algorithm/skill IDs can be represented without FK |
| EXP-105-040 | SQL transaction failure | No partial report/items/events remain |
| EXP-105-041 | Large sparse graph | Bound behavior and runtime remain acceptable |
| EXP-105-042 | Large branching graph | Node/edge caps stop traversal deterministically |
| EXP-105-043 | Reproducibility | Identical graph and limits produce identical result JSON |
| EXP-105-044 | Human review boundary | Analyzer creates review flag only; no approval is inferred |
| EXP-105-045 | Exact hypothesis version | H-1@2 and H-1@3 remain separate provenance targets |
| EXP-105-046 | Unreachable dependent | No report item is created |
| EXP-105-047 | Unknown relation vocabulary | Explicit value is preserved; no semantic inference occurs |
| EXP-105-048 | Invalid root identity | Empty root kind/ID is rejected |

## Execution record

No scenarios have been executed as part of this commit. Record environment, PHP version, SQLite version, command, stdout/stderr, reviewer, date and result for every scenario before changing any status from NOT_STARTED.

Suggested local command after implementation review:

```bash
cd AGI_php
php tests/knowledge_dependency_impact.php
```

Do not use GitHub Actions.
