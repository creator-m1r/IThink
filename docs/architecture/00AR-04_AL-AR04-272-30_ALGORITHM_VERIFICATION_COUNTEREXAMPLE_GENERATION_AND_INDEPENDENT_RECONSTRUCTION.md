# AL-AR04-272-30 — Algorithm Verification, Counterexample Generation and Independent Reconstruction

**Parent:** AL-AR04-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-272-26 Operation Identity; AL-272-27 Capability Coverage; AL-272-28 Verified Learning Path; AL-272-29 Semantic-Preserving Compilation  
**Related canonical owners:** AL-050 provenance/evidence; AL-071 applicability/guardrails/authority; AL-073 skill registry; AL-107 uncertainty/abstention; AL-113 world model; AL-121 composition contracts; AL-028 runtime orchestration  
**Existing validation lineage:** EXP-98; EXP-153  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 / S2 — architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

AL-272-30 defines a governed verification process for algorithm candidates produced by AL-272-29 or supplied through an equivalent provenance-complete pathway. It attempts to falsify candidate algorithms, validate explicit properties under stated assumptions, generate reproducible counterexamples, reduce counterexamples without destroying their failure condition, compare independent reconstructions and report exactly what has and has not been established.

The verifier must not treat a successful test suite, a solver's SAT/UNSAT result, an independent implementation, or an absence of discovered counterexamples as universal proof by default. Every result is bounded by the algorithm version, formalized properties, assumptions, input domain, state-space bounds, execution semantics, tool soundness and environment.

**Core rule:** a counterexample is evidence against a precisely stated property under a precisely stated model and assumptions. It is not automatically evidence that the source text, the entire algorithm family or every implementation is false.

## 2. Research basis and method boundaries

The specification combines established verification and testing methods:

1. **Hoare logic and weakest preconditions.** Preconditions, commands and postconditions can be expressed as verification obligations. Weakest-precondition reasoning works backwards from a postcondition and depends on a formal semantics for the command language. Loop reasoning requires appropriate invariants; total correctness additionally requires termination reasoning. See Hoare's original paper, *An axiomatic basis for computer programming* (1969), and the program-verification teaching material from TU Eindhoven / F* cited in the project research record.
2. **Model checking.** A model checker evaluates temporal properties over a defined transition system and can return a trace that demonstrates a violation. The trace is meaningful relative to the encoded model and property; abstraction may create spurious counterexamples requiring refinement. See Barbon et al., *Debugging of Behavioural Models using Counterexample Analysis*, IEEE TSE (2021), DOI 10.1109/TSE.2019.2915303.
3. **Counterexample-guided abstraction refinement (CEGAR).** A candidate counterexample must be checked against the concrete semantics. If it is spurious, refine the abstraction and repeat; do not report an abstraction artifact as a concrete algorithm defect. See Clarke et al., *Counterexample-Guided Abstraction Refinement* (2000).
4. **Property-based testing and shrinking.** Generators explore a declared input/state domain; shrinking attempts to reduce a failing case while preserving the failure predicate. A shrunk case is not automatically globally minimal. Generator coverage and shrink quality require their own measurement. See Claessen and Hughes, *QuickCheck: A Lightweight Tool for Random Testing of Haskell Programs* (2000).
5. **Differential and independent reconstruction.** Comparing independently derived results can expose defects, but agreement is not proof if implementations share assumptions, code, libraries, source errors or the same mistaken specification.
6. **Falsification-driven verification.** The harness itself can be defective or over-constrained. A verifier must check for vacuous truth, unreachable antecedents, empty input domains, contradictory assumptions and properties that are too weak to distinguish meaningful behavior.

These methods are complementary. A simulation, bounded exploration, static proof, randomized test and real-world experiment support different claims and must never be merged into one undifferentiated "verified" status.

## 3. Scope and canonical boundaries

### 3.1 Accepted inputs

A verification request must identify:
- exact immutable algorithm candidate and revision;
- candidate graph/IR and its schema/profile versions;
- source and semantic-preservation report from AL-272-29, where applicable;
- algorithm purpose, scope and explicit non-goals;
- preconditions, postconditions, invariants and required properties;
- input/output types, units, domains and constraints;
- state-transition semantics and termination model;
- assumptions, environment model and excluded states;
- test corpus, generators, oracle definitions and fixture versions;
- solver, interpreter, compiler, model checker and dependency versions;
- permitted verification methods and resource limits;
- applicable risk class and human approval requirements.

If the candidate has no executable semantics, only static structural/formal review is allowed. The verifier must not invent an interpreter or silently translate ambiguous pseudocode into executable behavior.

### 3.2 Outputs

- verification plan and obligation inventory;
- formalized property set with source and reviewer lineage;
- assumption and environment register;
- proof/solver obligation records;
- generated test cases and execution traces;
- counterexample records and reduced variants;
- vacuity and harness-quality report;
- independent reconstruction comparison;
- coverage and resource-bound report;
- verification claim with explicit scope and limitations;
- abstention, inconclusive or failure report.

### 3.3 Canonical owners remain unchanged

- AL-050 owns evidence and provenance lifecycle.
- AL-107 owns uncertainty, ignorance and abstention semantics.
- AL-071 owns applicability, safety constraints and authority.
- AL-073 owns canonical competency/skill registration and promotion.
- AL-028 owns runtime execution and orchestration.
- AL-121 owns composition contracts.
- AL-113 owns world-model state representations.
- AL-272-27 owns capability coverage evaluation.
- AL-272-28 owns acquisition planning.
- AL-272-29 owns source-to-algorithm semantic compilation.

AL-272-30 creates no second evidence ledger, skill registry, runtime executor, world model, test runner or proof authority.

## 4. Verification claim model

A verification claim is a structured tuple, not a boolean:

**Claim = (candidate revision, property set, assumptions, domain, semantics, method, bounds, tools, evidence, result, limitations, reviewer/authority).**

The report must state:
1. what exact candidate revision was checked;
2. which properties were checked and their origin;
3. what assumptions were imposed;
4. what inputs/states were included and excluded;
5. whether exploration was bounded or exhaustive over a finite model;
6. whether termination was considered;
7. what tool and semantic model were used;
8. what evidence artifact supports the result;
9. whether a counterexample was found or search completed;
10. what remains unknown.

A statement such as "algorithm is correct" is invalid without a property, domain, semantics and assumptions.

## 5. Property and contract preparation

### 5.1 Property classes

- FUNCTIONAL: output satisfies a specified relation to input.
- SAFETY: a prohibited state/event is never reached within the modeled scope.
- LIVENESS: a required event/state is eventually reached under stated fairness/environment assumptions.
- TERMINATION: execution reaches a defined terminal condition.
- INVARIANT: predicate remains true over all relevant reachable states.
- RESOURCE: time, memory, storage, energy or operation count remains within a bound.
- ROBUSTNESS: specified perturbations do not violate a declared tolerance/contract.
- MONOTONICITY: a declared ordering relation is preserved under specified input changes.
- IDEMPOTENCE: repeating an operation has the specified no-additional-effect behavior.
- DETERMINISM: same pinned inputs/state/configuration produce the same defined output.
- SECURITY/SAFETY POLICY: forbidden transitions and effects remain unreachable under the formal model.
- DOMAIN-SPECIFIC: properties supplied by the owning engineering/scientific domain.

Property classes are labels for organizing obligations; they do not supply a property automatically.

### 5.2 Property provenance

Each property must be labeled:
- SOURCE_EXPLICIT;
- CONTRACT_DERIVED;
- DOMAIN_STANDARD_DERIVED;
- HUMAN_AUTHORED;
- VERIFIER_DERIVED;
- TEST_ORACLE_DERIVED;
- UNKNOWN_ORIGIN.

A verifier-derived property is a proposal, not a new requirement. It requires review before it can be used as an acceptance gate.

### 5.3 Assumption ledger

Every assumption records:
- exact predicate or constraint;
- rationale and source;
- owner/reviewer;
- scope and validity interval;
- whether it restricts inputs, environment, state, concurrency or failures;
- whether independently validated;
- impact if false;
- satisfiability and reachability check;
- approval status.

Contradictory assumptions, impossible preconditions, empty domains and unreachable states must be detected. If the precondition is never satisfiable, a conditional correctness claim can be vacuously true and must not be presented as useful verification.

## 6. Verification method portfolio

The verifier selects one or more methods according to the property and model. It must state why a method is applicable and what it cannot establish.

### 6.1 Static structural analysis
Checks graph connectivity, type compatibility, data dependencies, uninitialized values, unreachable nodes, unsupported operations, exception paths and declared contracts without executing the algorithm. It does not prove semantic correctness unless the analysis itself is sound and complete for the property.

### 6.2 Deductive verification
Constructs proof obligations from preconditions, postconditions, invariants and formal operational semantics. For sequential composition, branch and assignment, obligations follow the selected logic. Loop correctness requires invariant initiation, preservation and exit/postcondition reasoning. Total correctness additionally requires a well-founded termination argument or equivalent proof.

### 6.3 Weakest-precondition / strongest-postcondition analysis
Computes or approximates the conditions required for a postcondition to hold, or the consequences of a precondition. Record logic, arithmetic theory, overflow semantics, undefined behavior and solver assumptions. Unsupported constructs must be marked UNKNOWN rather than approximated silently.

### 6.4 Bounded model checking
Explores paths/states up to explicit depth, loop-unrolling, time or resource bounds. A counterexample within the bound can refute the checked property under the encoded semantics. No counterexample within a bound is only a bounded result, not an unbounded proof.

### 6.5 Finite-state model checking
For a finite and fully specified transition system, checks supported temporal properties over the explored state space. Report state/transition coverage, fairness assumptions, abstraction and completeness. State-space exhaustion is meaningful only if the modeled state space faithfully represents the declared scope.

### 6.6 Property-based testing
Generates input/state combinations from a versioned generator and evaluates explicit properties. Preserve seeds, generator version, constraints, distribution, rejected samples and test oracle. Random sampling is not exhaustive proof.

### 6.7 Boundary and partition testing
Tests type boundaries, numeric limits, empty/singleton/maximal inputs, transitions between equivalence classes, invalid inputs, overflow, underflow, precision and unit boundaries. Boundary values must come from contracts/domain evidence, not arbitrary convenient constants.

### 6.8 Metamorphic testing
When a direct oracle is unavailable, test relations between multiple executions (e.g. invariance under a declared transformation). The metamorphic relation itself is a property requiring provenance and validation; it cannot be assumed true because it looks intuitive.

### 6.9 Differential testing
Compare outputs/traces from distinct implementations or methods on the same pinned inputs. Differences trigger investigation; agreement does not prove correctness where implementations share code, libraries, assumptions, compiler or source specification.

### 6.10 Mutation analysis
Apply controlled mutations to candidate logic or properties to assess whether the test suite detects meaningful deviations. Mutants are test artifacts, never silently applied to canonical algorithms. Equivalent mutants and surviving mutants must be reported.

### 6.11 Simulation and scenario exploration
Explore declared models and counterfactual scenarios. Simulation evidence is limited to the model, parameters and fidelity. It is not physical validation or a proof of real-world behavior.

### 6.12 Human/domain review
Obtain review where properties depend on engineering judgment, scientific interpretation, normative standards, safety, tacit knowledge or operational context. Reviewer identity, expertise scope, materials and dissent are recorded. Review does not replace execution evidence.

## 7. Counterexample generation

### 7.1 Failure predicate

Every counterexample search begins with an explicit failure predicate:
- property expected to hold;
- state/input domain;
- transition semantics;
- assumption set;
- observable violation;
- trace acceptance rule.

A counterexample is accepted only when replay or an independently checked semantic evaluation confirms the violation under the same candidate and assumptions.

### 7.2 Counterexample forms

Support typed records for:
- input-only counterexample;
- initial-state counterexample;
- finite execution trace;
- state-transition trace;
- concurrent/interleaving trace;
- temporal-property witness/violation trace;
- resource-bound violation;
- invariant violation;
- contract precondition/postcondition violation;
- metamorphic relation violation;
- differential mismatch;
- source/semantic-preservation contradiction.

Each trace stores ordered events, state snapshots or deltas, branch decisions, input values, environment events, exact property violation point and tool provenance.

### 7.3 Search strategies

Depending on the model:
- exhaustive enumeration for finite bounded domains;
- symbolic constraint solving;
- bounded path exploration;
- directed boundary generation;
- randomized property-based generation;
- mutation-guided search;
- coverage-guided generation;
- adversarial input construction;
- model-based state-transition exploration;
- differential disagreement search.

Search strategy, order, stopping rule, seed and resource budget are versioned.

### 7.4 Counterexample validation

Before accepting a counterexample:
1. validate candidate revision and property version;
2. validate all assumptions and input constraints;
3. replay with pinned semantics/environment where possible;
4. confirm the failure predicate;
5. detect harness defects, oracle errors and unsupported behavior;
6. classify concrete versus spurious abstraction counterexample;
7. preserve original trace before reduction;
8. record whether the trace is deterministic and reproducible.

A failed replay becomes UNCONFIRMED_COUNTEREXAMPLE, not a confirmed algorithm defect.

## 8. Counterexample reduction and minimization

Reduction attempts to find a simpler witness while preserving the same failure predicate and required constraints.

Potential reduction operators:
- remove input fields/elements;
- shrink numeric values toward meaningful boundaries;
- shorten sequences and traces;
- remove irrelevant events;
- simplify branch choices;
- reduce graph subpaths;
- reduce state variables;
- simplify expressions while preserving types;
- reduce concurrency interleavings;
- remove environment events;
- minimize a set of assumptions only when the reduced assumption set still describes the same declared verification question.

Rules:
1. Preserve the original counterexample immutably.
2. Every reduction attempt is a child artifact linked to its parent.
3. Re-evaluate the exact failure predicate after every accepted reduction.
4. Preserve required type, unit, domain and precondition constraints.
5. Never alter the property or candidate merely to make a counterexample easier to reproduce.
6. Keep rejected reduction attempts and reasons.
7. Distinguish locally minimal / 1-minimal from globally minimal.
8. If multiple incomparable reduced witnesses exist, retain the Pareto set rather than selecting one by arbitrary scalar score.
9. If reduction changes the failure class, classify it as a new counterexample family.
10. A reduced witness is not a repaired algorithm or proof of root cause.

## 9. Spurious counterexamples and abstraction refinement

An abstraction may admit behavior not possible in the concrete system. The verifier must:
1. identify abstract assumptions/over-approximations responsible for the trace;
2. attempt concrete replay or concretization;
3. determine whether the trace is feasible;
4. if infeasible, label SPURIOUS_ABSTRACTION_COUNTEREXAMPLE;
5. refine only the relevant abstraction boundary with a recorded rationale;
6. rerun affected obligations against a new model revision;
7. preserve previous abstract result and refinement lineage.

Do not discard a spurious trace: it is evidence that the abstraction was insufficiently precise, not necessarily that the candidate algorithm is wrong.

## 10. Independent reconstruction

### 10.1 Objective

Independently reconstruct the algorithm from the same authorized source/contract material or derive an independent implementation/model from the approved specification, then compare semantics and behavior to expose shared blind spots.

### 10.2 Independence dimensions

Record independence separately for:
- author/reviewer;
- implementation language;
- codebase and libraries;
- parser/compiler pipeline;
- algorithm derivation method;
- source corpus and interpretation;
- property/oracle construction;
- solver/model checker;
- runtime and hardware;
- test data/generator;
- organizational review.

A second run of the same code is replication, not independent reconstruction. Two agents using the same prompt, same flawed source interpretation and same library may not be meaningfully independent.

### 10.3 Comparison outcomes

- SEMANTICALLY_EQUIVALENT_WITHIN_DECLARED_SCOPE;
- BEHAVIORAL_EQUIVALENT_ON_TEST_DOMAIN;
- DIFFERENTIAL_MISMATCH;
- CONTRACT_MISMATCH;
- SOURCE_INTERPRETATION_DIVERGENCE;
- ASSUMPTION_DIVERGENCE;
- INDEPENDENCE_INSUFFICIENT;
- COMPARISON_INCONCLUSIVE.

Do not claim full equivalence from sampled test agreement. Formal equivalence requires an explicit equivalence relation, shared input/state domain, semantic model and a sound method sufficient for that relation.

### 10.4 Disagreement resolution

Preserve both reconstructions. Trace divergence to source interpretation, contract, algorithm design, implementation, compiler/runtime, environment or oracle. Do not majority-vote. A canonical resolution requires evidence and the appropriate owner/reviewer.

## 11. Verification harness validation and vacuity checks

The harness is itself a model and must be audited.

Required checks:
- precondition satisfiability;
- non-empty valid input/state domain;
- reachability of relevant states;
- property sensitivity to representative faulty/mutated candidates;
- oracle correctness and independence;
- generator distribution and rejected-sample rate;
- fairness and scheduling assumptions;
- timeout/resource-limit effects;
- hidden environmental assumptions;
- whether all paths are accidentally excluded;
- whether postcondition is trivially true;
- whether test assertions are actually executed;
- whether failures are swallowed or misclassified;
- whether the model omits relevant state variables/events;
- whether the candidate under test is the intended immutable revision.

A vacuous or defective harness invalidates the corresponding verification claim, even when the tool reports success.

## 12. Result states

Per property:
- PROVED_WITHIN_FORMAL_MODEL — proof obligation discharged by a stated sound method under recorded assumptions.
- EXHAUSTIVELY_CHECKED_FINITE_MODEL — complete finite state space explored under exact model.
- COUNTEREXAMPLE_CONFIRMED — reproducible witness violates property.
- COUNTEREXAMPLE_UNCONFIRMED — generated witness not yet replay-confirmed.
- SPURIOUS_ABSTRACTION_COUNTEREXAMPLE — trace infeasible in concrete semantics.
- TESTED_NO_FAILURE_FOUND — tests completed, no failure found in declared sampled domain.
- BOUNDED_NO_COUNTEREXAMPLE_FOUND — bounded exploration completed without witness.
- INCONCLUSIVE — method/tool could not decide.
- BLOCKED — prerequisite, resource, source or authority unavailable.
- ABSTAINED — property/model not sufficiently specified.
- NOT_APPLICABLE — reasoned exclusion.

Overall candidate status is a vector over properties and methods, not a single scalar. One PROVED property cannot promote unrelated properties. Any confirmed critical counterexample blocks a positive claim for the affected property/revision until a corrected revision is separately checked.

## 13. Correctness dimensions that must remain separate

- semantic fidelity to source (AL-272-29);
- internal logical consistency;
- structural graph validity;
- partial functional correctness;
- total correctness including termination;
- safety properties;
- liveness properties;
- robustness under specified perturbations;
- performance/resource bounds;
- implementation conformance;
- applicability to target domain;
- physical/operational validation;
- authorization to execute or deploy.

Evidence for one dimension does not automatically close another.

## 14. Failure classification and repair boundary

Classify a discovered failure as:
- SOURCE_SPECIFICATION_DEFECT;
- SEMANTIC_COMPILATION_DEFECT;
- ALGORITHM_DESIGN_DEFECT;
- PROPERTY_OR_CONTRACT_DEFECT;
- IMPLEMENTATION_DEFECT;
- COMPILER_OR_TOOL_DEFECT;
- TEST_HARNESS_DEFECT;
- ENVIRONMENT_MODEL_DEFECT;
- ABSTRACTION_ARTIFACT;
- DOMAIN_APPLICABILITY_FAILURE;
- RESOURCE_LIMIT;
- UNRESOLVED_ROOT_CAUSE.

AL-272-30 may recommend a repair hypothesis and generate a new candidate proposal. It must not silently edit the canonical algorithm, rewrite source evidence, mutate production code, change permissions, dispatch runtime execution or close the issue without re-verification.

A repaired candidate receives a new immutable revision. All prior counterexamples remain linked. The same counterexample must be replayed against the repaired revision, and regression tests must be preserved.

## 15. Reproducibility and evidence package

Each verification run records:
- candidate, property, assumption and model hashes;
- source lineage and AL-272-29 semantic report;
- method and configuration versions;
- toolchain/solver/runtime versions;
- hardware/OS/environment where material;
- random seeds and generator configuration;
- bounds, search order and stopping reason;
- resource usage and timeouts;
- raw trace and reduced traces;
- replay result;
- harness audit and coverage report;
- independent reconstruction identity and divergence analysis;
- reviewer decisions and dissent;
- exact claim wording and limitations.

A rerun is a new append-only record. It never overwrites an earlier result.

## 16. Safety and authority

Verification must default to a pure, isolated, non-production environment. It must not execute source-embedded instructions, access restricted data, call external services, provision paid resources, modify physical equipment, deploy code or trigger real-world actions unless a separate authorized workflow explicitly permits the named action, target, limits and validity period.

Resource-intensive exploration must obey a declared budget and checkpoint safely. Exceeding a budget produces BLOCKED/INCONCLUSIVE, not a fabricated pass.

## 17. Invariants

1. Every verification claim names an immutable candidate revision.
2. Every checked property has explicit semantics and provenance.
3. Every assumption is recorded and checked for satisfiability where possible.
4. Empty-domain or unreachable-precondition success is flagged as vacuous.
5. Bounded absence of counterexamples is never called an unbounded proof.
6. Random testing is never called exhaustive proof.
7. Partial correctness is not total correctness.
8. Termination is a separate obligation.
9. A counterexample must satisfy the exact failure predicate.
10. Unreplayed counterexamples remain unconfirmed.
11. Spurious abstract traces are not reported as concrete defects.
12. Original counterexamples are immutable.
13. Reduction preserves the same failure predicate and required constraints.
14. 1-minimal is not called globally minimal.
15. Property/oracle defects are investigated separately from candidate defects.
16. A harness success is not accepted without harness-quality checks.
17. Differential agreement is not proof of correctness.
18. Repeated same-code execution is not independent reconstruction.
19. Shared assumptions and dependencies reduce independence claims.
20. Independent reconstructions are not majority-voted.
21. Formal proof is scoped to its model, logic and assumptions.
22. Simulation does not establish physical performance.
23. Test coverage does not establish universal correctness.
24. A result for one property does not imply other properties.
25. Critical counterexamples block positive claims for the affected property/revision.
26. Repair creates a new immutable candidate revision.
27. Previous failures and negative evidence remain preserved.
28. No automatic source, code, runtime or permission mutation is allowed.
29. No skill or competency promotion occurs through verification alone.
30. AL-050 remains canonical for evidence provenance/lifecycle.
31. AL-107 remains canonical for uncertainty/abstention.
32. AL-071 remains canonical for applicability/guardrails/authority.
33. AL-028 remains canonical for runtime execution.
34. AL-073 remains canonical for skill registration.
35. AL-272-29 remains canonical for source-to-algorithm semantic preservation.
36. AL-272-27 remains canonical for competency coverage re-evaluation.
37. Overall status is multi-dimensional, not a hidden scalar score.
38. A verification run is reproducible only to the degree its full environment and dependencies are pinned.

## 18. Acceptance criteria

- Candidate, properties, assumptions and domain are version-pinned.
- Method selection and method limits are explicit.
- Formal obligations are generated where semantics support them.
- Vacuity and harness defects are checked.
- Counterexamples are traceable, replayable and classified.
- Reduction preserves failure predicate and source witness.
- Spurious abstraction traces are distinguished from concrete failures.
- Independent reconstruction includes an explicit independence analysis.
- Differential disagreement is preserved and investigated.
- Bounded/no-failure outcomes are not described as proof.
- Correctness dimensions remain separate.
- Repaired candidates are versioned and re-verified.
- Evidence packages are append-only and reproducible within declared limits.
- No autonomous production execution, deployment, physical experiment or competency promotion occurs.
- EXP-154 scenarios are executed and recorded before implementation is described as validated.

## 19. Open integration questions

1. Which existing typed property/contract schema should AL-272-30 consume?
2. Which canonical algorithm IR semantics and interpreter, if any, are implemented?
3. Which proof/SMT/model-checking tools are approved and available in the local environment?
4. Which existing test harness, fixture and property-generator interfaces can be reused?
5. Which canonical result/evidence record schemas exist in AL-050 / SELFLEARN-SQL-001?
6. How are assumption satisfiability and vacuity checks represented in existing code?
7. What is the approved isolation model for candidate execution and resource limits?
8. Which independent-review roles can approve domain-specific properties and high-risk verification claims?
9. What exact policy governs test data, licenses, privacy and external dependencies?

Resolve these through repository/code inspection before implementation. This specification does not claim that a solver, interpreter, proof checker, model checker, generator or runtime API is currently installed or implemented.

## 20. Research references

- Hoare, C. A. R. (1969). *An axiomatic basis for computer programming*. Communications of the ACM, 12(10), 576–580. DOI: https://doi.org/10.1145/363235.363259
- Clarke, E. M., Grumberg, O., Jha, S., Lu, Y., Veith, H. (2000). *Counterexample-Guided Abstraction Refinement*. CAV 2000. DOI: https://doi.org/10.1007/10722167_15
- Claessen, K., Hughes, J. (2000). *QuickCheck: A Lightweight Tool for Random Testing of Haskell Programs*. ICFP 2000. DOI: https://doi.org/10.1145/351240.351266
- Barbon, G., Leroy, V., Salaün, G. (2021). *Debugging of Behavioural Models using Counterexample Analysis*. IEEE Transactions on Software Engineering, 47(6), 1184–1197. DOI: https://doi.org/10.1109/TSE.2019.2915303
- Beyer, D., Lee, N.-Z., Wendler, P. (2025). *Interpolation and SAT-Based Model Checking Revisited: Adoption to Software Verification*. Journal of Automated Reasoning, 69, article 5. DOI: https://doi.org/10.1007/s10817-024-09702-9
- *Program Verification* — weakest preconditions and automated verification conditions, TU Eindhoven course text: https://pv24.cmath.eu/03-verifier.html
- *Proof-Oriented Programming in F** — weakest preconditions and proof-oriented programming: https://fstar-lang.org/tutorial/book/part4/part4_pure.html
