# EXP-101 — Bounded Propositional Logic Validation

**Contract:** ALG-LOGIC-001  
**Status:** NOT_STARTED. No local PHP lint/runtime validation is claimed.  
**Automation:** GitHub Actions (CL) prohibited without explicit owner approval.

| ID | Scenario | Expected result | Status |
|---|---|---|---|
| EXP-101-01 | Single atom | One atom, two assignments | NOT_STARTED |
| EXP-101-02 | Constant true | Tautology | NOT_STARTED |
| EXP-101-03 | Constant false | Contradiction | NOT_STARTED |
| EXP-101-04 | Atom formula | Satisfiable, non-tautological | NOT_STARTED |
| EXP-101-05 | Negated atom | Satisfiable, non-tautological | NOT_STARTED |
| EXP-101-06 | Double negation | Canonical atom | NOT_STARTED |
| EXP-101-07 | Negated true constant | False constant | NOT_STARTED |
| EXP-101-08 | Conjunction with true | Identity removed | NOT_STARTED |
| EXP-101-09 | Conjunction with false | False constant | NOT_STARTED |
| EXP-101-10 | Disjunction with false | Identity removed | NOT_STARTED |
| EXP-101-11 | Disjunction with true | True constant | NOT_STARTED |
| EXP-101-12 | Nested conjunction | Flattened | NOT_STARTED |
| EXP-101-13 | Nested disjunction | Flattened | NOT_STARTED |
| EXP-101-14 | Repeated operand | Deduplicated | NOT_STARTED |
| EXP-101-15 | Reordered conjunction operands | Same canonical AST | NOT_STARTED |
| EXP-101-16 | Atom and its negation in AND | Contradiction | NOT_STARTED |
| EXP-101-17 | Atom and its negation in OR | Tautology | NOT_STARTED |
| EXP-101-18 | Implication p→q | Correct truth counts | NOT_STARTED |
| EXP-101-19 | Equivalence p↔q | Correct truth counts | NOT_STARTED |
| EXP-101-20 | p AND q implies p | Entailment with no counterexample | NOT_STARTED |
| EXP-101-21 | p implies p OR q | Entailment with no counterexample | NOT_STARTED |
| EXP-101-22 | p implies q | Counterexample p=true,q=false | NOT_STARTED |
| EXP-101-23 | Equivalent formulas | Both implication directions | NOT_STARTED |
| EXP-101-24 | Non-equivalent formulas | At least one counterexample | NOT_STARTED |
| EXP-101-25 | Duplicate formula ID | Input rejected | NOT_STARTED |
| EXP-101-26 | Unknown operator | Input rejected | NOT_STARTED |
| EXP-101-27 | Non-Boolean const | Input rejected | NOT_STARTED |
| EXP-101-28 | Empty atom name | Input rejected | NOT_STARTED |
| EXP-101-29 | Empty AND/OR args | Input rejected | NOT_STARTED |
| EXP-101-30 | Nesting beyond 128 | Input rejected | NOT_STARTED |
| EXP-101-31 | Atom count exceeds limit | INCOMPLETE_ATOM_LIMIT, no conclusions | NOT_STARTED |
| EXP-101-32 | Formula order permuted | Same canonical results and relation ordering | NOT_STARTED |

## Acceptance

- [ ] AST validation rejects unknown or malformed nodes.
- [ ] Normalization preserves semantics and is deterministic.
- [ ] Truth-table results match independently computed expected values.
- [ ] Implication witnesses are valid counterexamples.
- [ ] Equivalence requires both implication directions.
- [ ] Atom-limit overflow withholds all logical conclusions.
- [ ] No source text is executed or interpreted.
- [ ] No graph or memory mutation occurs.
- [ ] All 32 scenarios manually executed before status changes.
