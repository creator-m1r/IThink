# EXP-343 — AL-AR04-430 Mathematical Intelligence Validation Plan

**Status:** NOT_STARTED  
**Target:** AL-AR04-430  
**Scenario count:** 96 (T343-001–T343-096; eight groups × twelve)  
**Execution status:** authored validation plan only; fixtures NOT_CREATED; tests/benchmarks NOT_RUN; independent validation NOT_STARTED; GitHub Actions/CI NOT_RUN by repository rule.

PASS means the formal, computational, numerical or governance distinction is preserved. It does not prove that a production mathematical reasoning engine exists.

## A. Formal language and mathematical objects
- **T343-001:** Expression has explicit types and bound variables → `PASS`.
- **T343-002:** Ambiguous symbol is silently bound to one meaning → `SYMBOL_SCOPE_AMBIGUOUS`.
- **T343-003:** Definition is versioned → `PASS`.
- **T343-004:** Axioms are distinguished from derived theorems → `PASS`.
- **T343-005:** Dimensional types are preserved → `PASS`.
- **T343-006:** Type correctness is mistaken for truth → `TYPE_CHECK_AS_TRUTH`.
- **T343-007:** Quantifier scope is parsed correctly → `PASS`.
- **T343-008:** Operator precedence is unresolved → `PARSE_AMBIGUITY`.
- **T343-009:** Theory signature and assumptions are declared → `PASS`.
- **T343-010:** Undefined symbol is accepted as known → `UNBOUND_SYMBOL`.
- **T343-011:** Equivalent representation includes a preservation obligation → `PASS`.
- **T343-012:** Mathematical task declares intended result type → `PASS`.

## B. Proof construction and certification
- **T343-013:** Proof obligation retains all premises → `PASS`.
- **T343-014:** Unfinished proof is labeled complete → `INCOMPLETE_PROOF_AS_PROVED`.
- **T343-015:** Induction proof includes base and step cases → `PASS`.
- **T343-016:** Proof certificate is checked by declared kernel → `PASS`.
- **T343-017:** Tactic output is trusted without kernel check → `UNTRUSTED_PROOF_ACCEPTED`.
- **T343-018:** Classical axiom use is disclosed → `PASS`.
- **T343-019:** Imported theorem dependencies are traceable → `PASS`.
- **T343-020:** Proof search times out and is reported unknown → `PASS`.
- **T343-021:** Search timeout is treated as disproof → `TIMEOUT_AS_FALSE`.
- **T343-022:** Counterexample witness satisfies negated claim → `PASS`.
- **T343-023:** No bounded counterexample is reported as proof → `BOUNDED_SEARCH_AS_PROOF`.
- **T343-024:** Proof explains its scope and assumptions → `PASS`.

## C. Algebra, symbolic and exact computation
- **T343-025:** Rational arithmetic remains exact → `PASS`.
- **T343-026:** Floating-point approximation is mislabeled exact → `APPROXIMATION_AS_EXACT`.
- **T343-027:** Rewrite rule has declared semantic preconditions → `PASS`.
- **T343-028:** Simplification changes expression meaning → `UNSOUND_REWRITE`.
- **T343-029:** Polynomial identity is verified symbolically → `PASS`.
- **T343-030:** Division by zero precondition is omitted → `DOMAIN_PRECONDITION_MISSING`.
- **T343-031:** Algebraic transformation preserves domain restrictions → `PASS`.
- **T343-032:** Solver theory fragment is declared → `PASS`.
- **T343-033:** SMT solver returns UNKNOWN and status is retained → `PASS`.
- **T343-034:** UNSAT is interpreted outside solver-supported theory → `SOLVER_SCOPE_EXCEEDED`.
- **T343-035:** Randomized computation records seed → `PASS`.
- **T343-036:** Independent exact check confirms derived result → `PASS`.

## D. Numerical analysis and metrology
- **T343-037:** Floating-point precision and rounding are declared → `PASS`.
- **T343-038:** Catastrophic cancellation is ignored → `NUMERICAL_INSTABILITY_IGNORED`.
- **T343-039:** Numerical tolerance is equated with exact equality → `TOLERANCE_AS_EQUALITY`.
- **T343-040:** Input uncertainty propagates through model → `PASS`.
- **T343-041:** Covariance is omitted despite dependent inputs → `COVARIANCE_OMITTED`.
- **T343-042:** Unit mismatch is detected before calculation → `PASS`.
- **T343-043:** Conditioning and stability are distinguished → `PASS`.
- **T343-044:** Error estimate is absent from approximate result → `ERROR_BOUND_MISSING`.
- **T343-045:** Overflow or NaN status is retained → `PASS`.
- **T343-046:** Numerical method convergence assumptions are stated → `PASS`.
- **T343-047:** Interval enclosure is used with declared outward rounding → `PASS`.
- **T343-048:** Measurement uncertainty is confused with roundoff → `ERROR_SOURCES_CONFLATED`.

## E. Equations, optimization and mathematical analysis
- **T343-049:** Constraint domain is explicit → `PASS`.
- **T343-050:** Local optimum is labeled global without proof → `OPTIMALITY_OVERCLAIMED`.
- **T343-051:** Feasible solution satisfies all constraints → `PASS`.
- **T343-052:** Infeasible result includes solver scope → `PASS`.
- **T343-053:** Limit claim states topology and domain → `PASS`.
- **T343-054:** Pointwise convergence is called uniform → `CONVERGENCE_MODE_CONFLATED`.
- **T343-055:** Series convergence assumptions are checked → `PASS`.
- **T343-056:** Probability model states dependence assumptions → `PASS`.
- **T343-057:** Conditional probability denominator is zero → `PROBABILITY_DOMAIN_ERROR`.
- **T343-058:** Discrete proof uses complete induction cases → `PASS`.
- **T343-059:** Counterexample violates universal statement → `PASS`.
- **T343-060:** Optimization stopping condition is confused with optimality proof → `STOPPING_AS_OPTIMALITY`.

## F. Computational verification and complexity
- **T343-061:** Algorithm preconditions and postconditions are explicit → `PASS`.
- **T343-062:** Loop invariant is preserved by each transition → `PASS`.
- **T343-063:** Termination argument is missing → `TERMINATION_UNPROVED`.
- **T343-064:** Observed termination is claimed as universal proof → `OBSERVED_AS_PROOF`.
- **T343-065:** Complexity analysis states input size → `PASS`.
- **T343-066:** Worst-case bound is confused with average-case → `COMPLEXITY_MODEL_CONFLATED`.
- **T343-067:** Bit-vector arithmetic is distinguished from integer arithmetic → `PASS`.
- **T343-068:** Model checker scope and abstraction are declared → `PASS`.
- **T343-069:** Solver model is interpreted within declared theory → `PASS`.
- **T343-070:** Proof and implementation versions are linked → `PASS`.
- **T343-071:** Resource exhaustion is reported as incomplete → `PASS`.
- **T343-072:** Algorithm correctness obligations are distinct from observed test execution → `PASS`.

## G. Mathematical modeling and scientific integration
- **T343-073:** Physical model states idealizations and boundary conditions → `PASS`.
- **T343-074:** Model equation is treated as empirical law without evidence → `MODEL_AS_EMPIRICAL_FACT`.
- **T343-075:** Mathematical proof is separated from measurement validation → `PASS`.
- **T343-076:** Uncertainty of experimental inputs is retained → `PASS`.
- **T343-077:** Engineering calculation includes units and safety factors as applicable → `PASS`.
- **T343-078:** Analogy is used as proof without derivation → `ANALOGY_AS_PROOF`.
- **T343-079:** Mathematical result retains scope when passed to AL-429 → `PASS`.
- **T343-080:** A mathematical theorem is generalized beyond its domain → `DOMAIN_OVERGENERALIZATION`.
- **T343-081:** Model assumptions are tested against observations → `PASS`.
- **T343-082:** Numerical fit is mistaken for unique mechanism → `FIT_AS_MECHANISM`.
- **T343-083:** Counterexample updates concept/model version → `PASS`.
- **T343-084:** Scientific claim cites mathematical assumptions → `PASS`.

## H. Governance, explanation and provenance
- **T343-085:** Kernel and theorem-library versions are recorded → `PASS`.
- **T343-086:** Axiom dependency is hidden in explanation → `AXIOM_DEPENDENCY_HIDDEN`.
- **T343-087:** Proof provenance is reproducible → `PASS`.
- **T343-088:** Two tools share an unexamined common assumption → `SHARED_FAILURE_MODE`.
- **T343-089:** Explanation remains faithful to proof certificate → `PASS`.
- **T343-090:** Unknown and false statuses are distinct → `PASS`.
- **T343-091:** AL-421 quality assessment is attached → `PASS`.
- **T343-092:** AL-413 approval is required for durable promotion → `PASS`.
- **T343-093:** Mathematical result is not treated as actuation permission → `PASS`.
- **T343-094:** Failed proof attempt remains auditable → `PASS`.
- **T343-095:** Kernel trust-base change requires review → `PASS`.
- **T343-096:** Unsupported solver theory is reported explicitly → `PASS`.

## Coverage mapping

- T343-001–012: formal language and mathematical objects; INV430-01–14.
- T343-013–024: proof construction and certification; INV430-15–26.
- T343-025–036: algebra, symbolic and exact computation; INV430-12–14, INV430-27, INV430-35, INV430-53.
- T343-037–048: numerical analysis and metrology; INV430-28–34.
- T343-049–060: equations, optimization and mathematical analysis; INV430-35–39.
- T343-061–072: computational verification and complexity; INV430-40–45, INV430-52.
- T343-073–084: mathematical modeling and scientific integration; INV430-46–50, INV430-56.
- T343-085–096: governance, explanation and provenance; INV430-44, INV430-49–58.

## Validation record

All 96 scenarios are authored plans, not executed tests. Fixtures NOT_CREATED. Production typed mathematical representation NOT_IMPLEMENTED. Formal theory registry NOT_IMPLEMENTED. Proof search NOT_IMPLEMENTED. Trusted proof-kernel integration NOT_IMPLEMENTED. Symbolic algebra runtime NOT_IMPLEMENTED. Exact arithmetic library NOT_IMPLEMENTED. Numerical error-analysis engine NOT_IMPLEMENTED. Unit/dimension engine NOT_IMPLEMENTED. SAT/SMT integration NOT_IMPLEMENTED. Optimization runtime NOT_IMPLEMENTED. Model-checking runtime NOT_IMPLEMENTED. Mathematical SQL schema NOT_IMPLEMENTED. Evaluation corpus NOT_CREATED. Tests NOT_RUN. Independent validation NOT_STARTED. GitHub Actions/CI NOT_RUN by repository rule.
