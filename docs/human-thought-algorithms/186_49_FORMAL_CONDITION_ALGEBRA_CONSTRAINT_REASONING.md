# AL-186.49 — Formal Condition Algebra and Constraint Reasoning

**Status:** implementation draft; static review only.  
**Parent:** AL-186.48 / PR #39.  
**Component:** \`AGI_php/src/FormalConditionAlgebraConstraintReasoner.php\`.  
**EXP-118:** T18649-01–T18649-40, global scenario numbers 1735–1774.

## 1. Objective

Introduce a deterministic, declarative condition algebra and bounded constraint solver. The component represents Boolean structure explicitly, evaluates expressions in partial contexts, and searches caller-declared finite domains for satisfying assignments or exhaustive counter-evidence.

This stage deliberately does not claim general theorem proving. Its strongest negative result is restricted to exhaustive search over explicitly declared closed finite domains and the supported AST semantics.

## 2. Expression grammar

Nodes are JSON/PHP arrays:
- Boolean literal: \`{bool: true|false}\`.
- Variable reference: \`{var: "temperature"}\`.
- Scalar literal: \`{value: scalar|null}\`.
- Conjunction/disjunction: \`{op: "and"|"or", args: [node, ...]}\`.
- Negation: \`{op: "not", arg: node}\`.
- Presence test: \`{op: "exists", var: "temperature"}\`.
- Comparison: \`{op: "compare", operator: "eq|neq|gt|gte|lt|lte|in|not_in", left: node, right: node}\`.

Only declarative data is accepted. No closures, callbacks, source strings, SQL, shell commands, or dynamic code execution are supported.

## 3. Evaluation semantics

Context evaluation returns TRUE, FALSE, or UNKNOWN using strong Kleene three-valued logic:
- AND is FALSE if any operand is FALSE; TRUE only if all operands are TRUE; otherwise UNKNOWN.
- OR is TRUE if any operand is TRUE; FALSE only if all operands are FALSE; otherwise UNKNOWN.
- NOT preserves UNKNOWN and reverses TRUE/FALSE.
- Missing variable references evaluate as UNKNOWN.
- \`exists\` checks key presence, so a present null value exists.
- Numeric comparisons require both operands to be numeric.
- Equality is strict and type-sensitive.
- Membership uses strict element equality.

The evaluator does not coerce strings to numbers or infer missing values.

## 4. Finite-domain solving

Domains have the shape:
\`variable => { values: [scalar, ...], closed: boolean }\`.

The solver enumerates the Cartesian product deterministically. It returns:
- \`SATISFIABLE\`: a concrete assignment makes the expression TRUE;
- \`UNSATISFIABLE\`: every assignment in every referenced declared closed finite domain was checked and no assignment made the expression TRUE;
- \`UNKNOWN\`: a domain is missing/open, evaluation is unknown, or the assignment budget prevents exhaustive search;
- \`REJECTED\`: malformed AST/domain/limit.

An empty closed domain makes the Cartesian product empty and is treated as unsatisfiable under the declared-domain model. This does not establish that the real-world variable has no values; it establishes only that the supplied model has no assignments.

A witness is a satisfying assignment, not a proof of the claim's scientific truth. An UNSATISFIABLE result is a bounded model result over declared domains, not a universal theorem over an external world.

## 5. Resource bound and determinism

\`maxAssignments\` defaults to 10,000 and must be positive. Product size is checked before enumeration. The enumeration order follows the supplied domain key and value order. The first satisfying assignment is returned. The solver does not silently truncate and report UNSATISFIABLE.

## 6. Proof and counterexample records

A satisfying assignment is a concrete counterexample to the proposition that the expression is impossible within the supplied model. The output records:
- engine/schema version;
- result status and reason;
- assignments checked;
- satisfying assignment, if found;
- whether exhaustive closed-domain proof conditions were met;
- input issues;
- explicit proof scope.

No digital signature, external attestation, trusted timestamp, theorem-prover certificate, or independent checker is included in this stage.

## 7. Safety invariants

1. AST is data, never executable code.
2. Operators are allow-listed.
3. Invalid structures are rejected with paths.
4. Unknown variables remain UNKNOWN.
5. Type coercion is not implicit.
6. Open domains cannot support an UNSATISFIABLE claim.
7. Missing domains cannot support an UNSATISFIABLE claim.
8. Budget exhaustion returns UNKNOWN.
9. SATISFIABLE returns a concrete assignment.
10. UNSATISFIABLE requires exhaustive search of all referenced closed domains.
11. The output explicitly states proof scope.
12. No scientific truth is inferred.
13. Input expression and domains are not mutated.
14. No hypothesis is deleted or selected as a winner.

## 8. Limitations

This is bounded exhaustive enumeration, not a general SAT/SMT solver. No symbolic simplifier, interval arithmetic, integer linear arithmetic, quantifiers, temporal logic, units, ontology constraints, floating-point tolerance model, recursive definitions, function interpretation, proof-term checker, or incremental solving is implemented. Large products return UNKNOWN before enumeration. Empty finite domains require careful domain-owner validation.

## 9. EXP-118 scenarios T18649-01–T18649-40

01. Boolean literal true is satisfiable. 02. Boolean literal false over closed domains is unsatisfiable. 03. Equality has a satisfying witness. 04. Inequality has a satisfying witness. 05. Numeric greater-than is evaluated. 06. Numeric inclusive bounds are evaluated. 07. String numeric coercion is not performed. 08. Strict equality distinguishes scalar types. 09. Membership finds an element. 10. Non-membership finds a witness. 11. AND requires every child true. 12. OR accepts any true child. 13. NOT reverses known Boolean result. 14. Three-valued AND with false and unknown is false. 15. Three-valued OR with true and unknown is true. 16. Negated unknown remains unknown. 17. Missing variable is unknown. 18. exists detects a present key. 19. exists detects an absent key. 20. Unsupported AST operator is rejected. 21. Malformed child node is rejected with path. 22. Missing referenced domain yields UNKNOWN. 23. Open domain cannot prove UNSATISFIABLE. 24. Closed finite domain can prove bounded UNSATISFIABLE. 25. Satisfying assignment is returned. 26. First witness follows deterministic domain order. 27. Assignment budget must be positive. 28. Assignment budget exhaustion yields UNKNOWN. 29. Empty closed domain yields model-relative UNSATISFIABLE. 30. Empty open domain yields UNKNOWN. 31. Numeric comparison rejects nonnumeric values through UNKNOWN semantics. 32. Membership uses strict comparison. 33. Multiple variables enumerate Cartesian product. 34. Assignment count is recorded. 35. No silent truncation occurs. 36. Expression input remains unchanged. 37. Domain input remains unchanged. 38. Scientific truth is never marked established. 39. Proof scope is explicit. 40. No winner or hypothesis deletion occurs.

All scenarios remain NOT_STARTED until manually executed.

## 10. Maturity

AL-186.49 is L1 implementation draft. Static source/documentation review only. PHP lint, runtime tests, manual EXP-118 scenarios, GitHub Actions and CI have not run. The solver is intentionally bounded and must not be presented as a general formal proof engine.
