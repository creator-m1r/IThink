# EXP-100 — Bounded Symbolic Path Exploration

**Contract:** ALG-CFG-SP-001  
**Status:** NOT_STARTED. No local PHP lint/runtime validation is claimed.  
**Automation:** GitHub Actions (CL) prohibited without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-100-01 | Single entry to exit | One terminal path | NOT_STARTED |
| EXP-100-02 | Two branches ending separately | Two paths in deterministic order | NOT_STARTED |
| EXP-100-03 | Same atom true on two edges | Consistent path condition | NOT_STARTED |
| EXP-100-04 | Same atom false on two edges | Consistent path condition | NOT_STARTED |
| EXP-100-05 | Same atom true then false | CONTRADICTORY_PATH | NOT_STARTED |
| EXP-100-06 | Same atom false then true | CONTRADICTORY_PATH | NOT_STARTED |
| EXP-100-07 | Different atom names | No equivalence inferred | NOT_STARTED |
| EXP-100-08 | Edge has no predicate mapping | Condition remains partial/unknown | NOT_STARTED |
| EXP-100-09 | Predicate has no source locator | Retained with null source | NOT_STARTED |
| EXP-100-10 | Mapping references unknown edge | Input rejected | NOT_STARTED |
| EXP-100-11 | Mapping references non-selected edge type | Input rejected | NOT_STARTED |
| EXP-100-12 | Duplicate selected edge key | Input rejected | NOT_STARTED |
| EXP-100-13 | Duplicate node key | Input rejected | NOT_STARTED |
| EXP-100-14 | Missing entry | Input rejected | NOT_STARTED |
| EXP-100-15 | Multiple entries | Input rejected | NOT_STARTED |
| EXP-100-16 | Unknown edge endpoint | Input rejected | NOT_STARTED |
| EXP-100-17 | DATA edge excluded | DATA edge not traversed | NOT_STARTED |
| EXP-100-18 | STATE edge excluded | STATE edge not traversed | NOT_STARTED |
| EXP-100-19 | Repeated node in path | Cycle cut retained | NOT_STARTED |
| EXP-100-20 | Cycle has exit edge | Both cycle cut and exit route retained | NOT_STARTED |
| EXP-100-21 | Path reaches max depth | Depth-limit record retained | NOT_STARTED |
| EXP-100-22 | Path cap reached | Incomplete status set | NOT_STARTED |
| EXP-100-23 | Dead-end nonterminal node | Dead-end status retained | NOT_STARTED |
| EXP-100-24 | Explicit error terminal | Terminal path retained | NOT_STARTED |
| EXP-100-25 | Explicit return terminal | Terminal path retained | NOT_STARTED |
| EXP-100-26 | Edge order permuted | Same canonical path ordering | NOT_STARTED |
| EXP-100-27 | Node order permuted | Same canonical path set | NOT_STARTED |
| EXP-100-28 | Predicate order permuted | Same contradiction result | NOT_STARTED |
| EXP-100-29 | Empty predicate list | No contradiction claimed | NOT_STARTED |
| EXP-100-30 | Non-Boolean polarity | Input rejected | NOT_STARTED |
| EXP-100-31 | Zero or negative bounds | Input rejected | NOT_STARTED |
| EXP-100-32 | Non-contradictory path | Never labelled PROVEN_FEASIBLE | NOT_STARTED |

## Acceptance

- [ ] Every predicate is explicit and provenance-aware.
- [ ] Only reviewed control/exception edges are traversed.
- [ ] Opposite polarity of the same atom is detected.
- [ ] Different atoms are never assumed equivalent.
- [ ] Non-contradiction is never represented as feasibility proof.
- [ ] Cycles, depth bounds, and path bounds remain visible.
- [ ] Deterministic ordering is verified.
- [ ] No execution, mutation, or authorization occurs.
- [ ] All 32 scenarios manually executed before status changes.
