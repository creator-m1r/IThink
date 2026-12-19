# EXP-99 — Control-Flow Definite Assignment Analysis

**Contract:** ALG-CFG-DA-001  
**Status:** NOT_STARTED. No local PHP lint or runtime validation is claimed.  
**Automation:** GitHub Actions (CL) prohibited without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-99-01 | One entry and one exit, no variables | Empty successful report | NOT_STARTED |
| EXP-99-02 | Variable initialized with non-null initial value and then read | Read definitely assigned | NOT_STARTED |
| EXP-99-03 | Variable with null initial value is read | Conservative unassigned finding | NOT_STARTED |
| EXP-99-04 | Variable written in predecessor and read in successor | No unassigned finding | NOT_STARTED |
| EXP-99-05 | Variable read before any write | Unassigned finding | NOT_STARTED |
| EXP-99-06 | Both true and false branches assign same variable before join | Variable definitely assigned after join | NOT_STARTED |
| EXP-99-07 | Only true branch assigns variable before join | Variable not definitely assigned after join | NOT_STARTED |
| EXP-99-08 | Two predecessors; one does not assign variable | Intersection removes variable | NOT_STARTED |
| EXP-99-09 | Loop body assigns variable; loop may exit before body | Variable not definitely assigned after loop unless assigned before loop | NOT_STARTED |
| EXP-99-10 | Loop header receives entry and back-edge facts | Fixed point converges conservatively | NOT_STARTED |
| EXP-99-11 | Unreachable node has a read | Node marked UNREACHABLE; excluded from reachable findings | NOT_STARTED |
| EXP-99-12 | DATA edge connects two nodes | DATA edge ignored when not in selected type list | NOT_STARTED |
| EXP-99-13 | STATE edge connects two nodes | STATE edge ignored when not selected | NOT_STARTED |
| EXP-99-14 | Selected edge references missing node | Input rejected | NOT_STARTED |
| EXP-99-15 | Two entry nodes | Input rejected | NOT_STARTED |
| EXP-99-16 | No entry node | Input rejected | NOT_STARTED |
| EXP-99-17 | Effect references unknown node | Input rejected | NOT_STARTED |
| EXP-99-18 | Effect references unknown variable ID | Input rejected | NOT_STARTED |
| EXP-99-19 | Duplicate control edge | Deduplicated predecessor/successor relation | NOT_STARTED |
| EXP-99-20 | Reordered nodes and edges | Equivalent canonical report | NOT_STARTED |
| EXP-99-21 | Same graph/effects analyzed twice | Identical report | NOT_STARTED |
| EXP-99-22 | Effect map omitted for a node | No effects assumed; no inferred writes | NOT_STARTED |
| EXP-99-23 | Empty control edge type list | Input rejected | NOT_STARTED |
| EXP-99-24 | Blank control edge type | Input rejected | NOT_STARTED |
| EXP-99-25 | Non-array reads/writes field | Input rejected | NOT_STARTED |
| EXP-99-26 | Non-null initial value | Included in entry boundary | NOT_STARTED |
| EXP-99-27 | Explicit null initial value ambiguity | Treated as not definitely initialized | NOT_STARTED |
| EXP-99-28 | Graph has cycle with no new writes | Fixed point converges | NOT_STARTED |
| EXP-99-29 | Large graph with sparse writes | Completes within documented local resource limit | NOT_STARTED |
| EXP-99-30 | Iteration guard exceeded | Exception; no partial report returned | NOT_STARTED |
| EXP-99-31 | A read and write occur at same node | Read checked against IN, not same-node OUT | NOT_STARTED |
| EXP-99-32 | Multiple writes in one node | OUT contains variable once | NOT_STARTED |
| EXP-99-33 | Branch conditions are present | Conditions preserved, never evaluated | NOT_STARTED |
| EXP-99-34 | Expression-derived effects omit a true read | Report limitations explicitly prevent correctness claim | NOT_STARTED |
| EXP-99-35 | Input graph array before/after analysis | Input remains unchanged | NOT_STARTED |

## Acceptance

- [ ] Every effect is explicitly supplied and validated.
- [ ] Only selected CONTROL/EXCEPTION edges participate.
- [ ] DATA and STATE edges do not create reachability.
- [ ] Join facts use predecessor intersection.
- [ ] Entry facts are conservative.
- [ ] Unreachable nodes do not contaminate reachable fixed-point facts.
- [ ] Same-node reads are checked before same-node writes.
- [ ] Fixed-point guard fails closed.
- [ ] No graph mutation or execution occurs.
- [ ] All 35 scenarios manually executed and recorded before changing status.
