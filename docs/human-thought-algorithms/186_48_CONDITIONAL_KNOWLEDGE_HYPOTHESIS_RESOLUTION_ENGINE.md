# AL-186.48 — Conditional Knowledge and Hypothesis Resolution Engine

**Status:** implementation draft; static review only.  
**Parent:** AL-186.47 / PR #38.  
**Component:** \`AGI_php/src/ConditionalKnowledgeResolutionEngine.php\`.  
**EXP-118:** T18648-01–T18648-40, global scenario numbers 1695–1734.

## 1. Purpose

AL-186.48 adds a typed conditional-claim model and a context-specific evaluation view. A claim is not treated as universally true merely because it exists in the knowledge base. Its conditions are explicit, inspectable data.

The engine separates:
- claim identity and proposition;
- applicability conditions;
- condition satisfiability between claims;
- evaluation against a supplied context;
- scientific truth and final human/policy resolution.

The engine never deletes hypotheses or chooses a globally winning statement.

## 2. Conditional claim schema

Required fields:
- \`claim_id\`: stable unique identifier;
- \`entity_id\`: subject entity;
- \`predicate\`: normalized relation/property;
- \`polarity\`: \`positive\` or \`negative\`;
- \`conditions[]\`: conjunction of typed condition atoms.

Optional fields include human-readable statement and evidence IDs.

Condition atom:
- \`variable\`: context variable identifier;
- \`operator\`: \`eq\`, \`neq\`, \`gt\`, \`gte\`, \`lt\`, \`lte\`, \`in\`, \`not_in\`, \`exists\`;
- \`value\`: required except for \`exists\`.

No PHP expression, SQL fragment, executable predicate, callback, or user-supplied code is accepted. Conditions are data interpreted by a closed operator set.

## 3. Condition semantics

All conditions in one claim are conjunctive. The context evaluator returns:
- \`SATISFIED\`: every condition evaluated true;
- \`NOT_SATISFIED\`: at least one known condition evaluated false;
- \`UNKNOWN\`: no known condition failed, but at least one required variable is missing.

Missing context is never silently treated as false. Evaluation produces a read-only view; original claims and evidence references remain unchanged.

## 4. Pairwise condition relation

For claims concerning the same entity and predicate, a conservative satisfiability comparison reports:
- \`DISJOINT\`: a supported condition combination proves the scopes cannot overlap;
- \`OVERLAP\`: no contradiction is found within the supported subset;
- \`UNKNOWN\`: the limited solver cannot establish the relation.

Supported disjointness checks include unequal equalities, equality versus inequality, incompatible finite membership sets, equality outside a membership set, and contradictory numeric lower/upper bounds.

The solver is intentionally incomplete. In particular, arbitrary combinations involving negation, open-world values, complex types, temporal logic, units, functions, quantified statements, and domain constraints may remain UNKNOWN. \`OVERLAP\` means only that this limited checker found no contradiction; it is not a formal satisfiability proof.

## 5. Pair classifications

- \`MUTUALLY_EXCLUSIVE_CONDITIONS\`: scopes are proven disjoint by supported rules.
- \`CONTRADICTORY_POLARITY_IN_OVERLAPPING_SCOPE\`: opposite polarity and no detected condition conflict; candidate requiring review, not a proof of semantic contradiction.
- \`COMPATIBLE_SAME_POLARITY\`: same polarity and no detected condition conflict.
- \`CONDITION_RELATION_UNKNOWN\`: insufficient condition semantics to classify.

No classification is a truth verdict.

## 6. Context-specific resolution view

\`evaluateContext(claims, context)\` creates a read-only view with:
- applicable claims (\`SATISFIED\`);
- excluded claims (\`NOT_SATISFIED\`);
- claims whose applicability is unknown;
- opposite-polarity pairs simultaneously applicable in the supplied context.

An active opposite-polarity pair is a contextual conflict requiring investigation. The engine does not choose between it. Claims with unknown applicability remain visible and are never silently excluded.

## 7. Safety and preservation invariants

1. Claim IDs are unique within an analysis input.
2. Invalid claims are reported and not silently normalized into valid ones.
3. Condition operators are allow-listed.
4. Conditions are declarative data, never executable code.
5. Missing context produces UNKNOWN.
6. A failed known condition produces NOT_SATISFIED.
7. Every accepted claim remains in the claim registry.
8. No original knowledge is mutated.
9. No claim is deleted.
10. No global winner is selected.
11. No majority vote or truth score is computed.
12. Pairwise overlap is not represented as a formal theorem.
13. Unknown condition relations remain explicit.
14. Human review remains mandatory.

## 8. Complexity and limitations

Pairwise analysis is O(n²) over valid claims and currently filters pairs after enumeration. Context evaluation is O(c·k), where c is the number of valid claims and k the average condition count. No incremental index, interval algebra, temporal reasoning, unit normalization, ontology inference, SAT/SMT solver, theorem prover, causal reasoning, or automatic resolution policy is included.

## 9. EXP-118 scenarios T18648-01–T18648-40

01. Empty claim set returns empty model. 02. Non-object claim is rejected with issue. 03. Missing claim ID is reported. 04. Duplicate claim ID is rejected. 05. Empty entity ID is rejected. 06. Empty predicate is rejected. 07. Invalid polarity is rejected. 08. Non-array conditions are rejected. 09. Invalid condition atom is reported. 10. Unknown operator is rejected. 11. Missing condition value is rejected. 12. Numeric comparison with nonnumeric value is rejected. 13. Membership operator with non-array value is rejected. 14. Equality conditions with unequal values are disjoint. 15. Equality and matching inequality are disjoint. 16. Disjoint finite membership sets are disjoint. 17. Equality outside a finite membership set is disjoint. 18. Contradictory numeric lower/upper bounds are disjoint. 19. Compatible conditions are not marked disjoint. 20. Unsupported combinations remain UNKNOWN. 21. Opposite polarity with overlapping candidate scope is flagged for review. 22. Same polarity is not marked contradiction. 23. Different entities are not paired. 24. Different predicates are not paired. 25. Context with all conditions true yields SATISFIED. 26. Known false condition yields NOT_SATISFIED. 27. Missing context variable yields UNKNOWN. 28. Missing context is not silently false. 29. Context evaluation returns applicable claims. 30. Context evaluation returns excluded claims. 31. Context evaluation returns unknown claims. 32. Active opposite-polarity claims are detected. 33. Claims with unknown applicability remain visible. 34. Context evaluation does not mutate original claims. 35. Every accepted claim remains preserved. 36. No global winner is selected. 37. No hypothesis is deleted. 38. No truth score or majority vote is computed. 39. Scientific truth remains unproven. 40. Human review remains required.

All scenarios remain NOT_STARTED until manually executed.

## 10. Maturity

AL-186.48 is L1 implementation draft. Static source/documentation review only. PHP lint, runtime tests, manual EXP-118 scenarios, GitHub Actions and CI have not run. The limited condition satisfiability checker is deliberately conservative and incomplete; production use requires independent review and a richer formally specified semantics.
