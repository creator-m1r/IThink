# AL-AR04-272-42 — Scientific Knowledge Reasoning, Rule-Based Inference and Formal Consistency Checking

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-050, AL-071, AL-073, AL-107, AL-113, AL-121, AL-122, AL-130, AL-131, AL-272-29–41  
**Canonical owners:** AL-050 provenance; AL-071 applicability/authority; AL-073 competency registry; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-122 alternative explanations; AL-130 discrepancy diagnosis; AL-131 hypothesis lifecycle; AL-210 construct validity; AL-272-30 verification; AL-272-38 causal reasoning; AL-272-39 scientific inquiry; AL-272-40 evidence synthesis; AL-272-41 knowledge graph  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a deterministic, bounded, provenance-preserving reasoning subsystem that evaluates explicit rules over governed knowledge and produces inspectable derivations, consistency findings, counterexamples and unresolved questions.

The subsystem must:
- distinguish source assertions, observations, accepted canonical facts, assumptions, hypotheses, rules and derived conclusions;
- apply rules only under declared semantics and applicability conditions;
- expose every premise, rule version, substitution, transformation and inference step;
- distinguish entailment from non-entailment, refutation, contradiction and lack of information;
- detect logical and constraint conflicts without allowing one contradiction to contaminate unrelated conclusions;
- identify missing premises and counterexamples;
- test rule scope, exceptions, units, time, context and domain;
- preserve uncertainty and provenance through multi-step derivations;
- stop safely under resource limits and report incomplete reasoning;
- submit proposed knowledge changes to canonical owners rather than silently promoting conclusions.

This is an inference and explanation architecture, not a claim that all scientific reasoning can be reduced to deduction. Induction, abduction, analogy, causal inference, statistical estimation and scientific interpretation remain distinct procedures with their own assumptions and validation requirements.

## 2. Research basis

1. W3C, OWL 2 Direct Semantics: defines model-theoretic ontology semantics and inference problems including consistency and entailment. https://www.w3.org/TR/owl2-direct-semantics/
2. W3C, OWL 2 Conformance: defines checker outcomes and conformance expectations for entailment and consistency tools. https://www.w3.org/TR/owl2-conformance/
3. W3C, SHACL: validation of data graphs against shapes graphs with explicit validation reports. Constraint validation is distinct from general theorem proving. https://www.w3.org/TR/shacl/
4. W3C, SHACL 1.2 Inference Rules: describes rule execution prior to validation and an evaluation graph that does not mutate the original base graph. This is a Working Draft, not a final Recommendation. https://www.w3.org/TR/shacl-inference-rules/
5. Stanford Encyclopedia of Philosophy, Paraconsistent Logic (revised 2026): explains non-explosive consequence relations, which allow controlled reasoning in the presence of contradictions. https://plato.stanford.edu/entries/logic-paraconsistent/
6. Nentidis et al. (2025), Dealing with Inconsistency for Reasoning over Knowledge Graphs: A Survey. Reviews inconsistency detection, repair and inconsistency-tolerant reasoning. https://arxiv.org/abs/2502.19023
7. Jahn (2021), Reasoning in Knowledge Graphs: Methods and Techniques. Reviews logic/rule-based reasoning, rule induction and practical limitations on large, incomplete knowledge graphs. https://repositum.tuwien.at/handle/20.500.12708/17187
8. W3C, SPARQL 1.2 Entailment Regimes Working Draft: illustrates that query answers depend on an explicitly selected entailment regime. https://www.w3.org/TR/sparql12-entailment/

These sources do not prescribe one universal reasoning logic. IThink must select explicit, versioned semantic profiles per task. OWL entailment, SHACL validation, Datalog execution and scientific causal/statistical reasoning are not interchangeable.

## 3. Scope and non-goals

### In scope
- typed formal rule representation;
- rule preconditions, conclusions, variables, constraints and exceptions;
- explicit semantic profiles;
- forward chaining, backward chaining and goal-directed query;
- bounded fixed-point evaluation;
- rule dependency and stratification analysis;
- proof/dependency graph construction;
- provenance-aware derivation;
- consistency, satisfiability and constraint checking;
- local contradiction detection and paraconsistent handling;
- counterexample and missing-premise analysis;
- explanation and replay;
- rule versioning, applicability and deprecation;
- resource-bounded reasoning and abstention;
- validation fixtures and quality metrics.

### Out of scope
- treating all knowledge as classical true/false propositions;
- silently choosing closed-world semantics for incomplete scientific data;
- treating absence of a graph edge as negation;
- treating failure to prove a claim as proof of its negation;
- using a single confidence score as a substitute for proof validity;
- equating logical entailment with empirical truth;
- deriving causal conclusions from association rules;
- using ontology constraints as empirical observations;
- automatically editing canonical knowledge, hypotheses, skills, rules or permissions;
- executing physical operations, external actions or arbitrary code embedded in rules;
- claiming completeness for a bounded or incomplete rule engine;
- replacing AL-272-38 causal inference, AL-272-40 evidence synthesis or AL-272-41 graph construction.

## 4. Canonical ownership and boundaries

AL-272-42 owns:
- formal rule contracts and semantic-profile selection;
- deterministic inference orchestration;
- derivation and proof records;
- consistency-check reports;
- counterexample/missing-premise reports;
- resource-bound and abstention reports;
- explanation and replay interfaces.

Canonical owners remain:
- AL-272-41: graph entities, concepts, typed relations, context and graph revisions.
- AL-113: accepted world-model facts and canonical world-state changes.
- AL-050: evidence and provenance lifecycle.
- AL-107: uncertainty representation.
- AL-071: applicability, authority and guardrails.
- AL-131: hypothesis lifecycle and adjudication.
- AL-122: competing explanations and latent common causes.
- AL-130: discrepancy diagnosis.
- AL-272-30: algorithm verification and counterexample validation.
- AL-272-32/33: transfer and compositional algorithm schema.
- AL-272-38: causal semantics and intervention analysis.
- AL-272-39: scientific experiment design and governed testing.
- AL-272-40: evidence synthesis across studies.
- AL-073: competency identity and registry.

A derived proposition is stored as a derivation artifact linked to its premises. It is not automatically inserted as an accepted canonical fact.

## 5. Formal reasoning model

A reasoning request is:

R = (K, Rules, S, Q, A, B, P)

Where:
- K — immutable knowledge snapshot and graph revision;
- Rules — selected immutable rule-set revision;
- S — semantic profile and logic configuration;
- Q — target query or consistency objective;
- A — applicability/context constraints;
- B — resource budget and termination policy;
- P — provenance and permission context.

A derivation step is:

dᵢ = (rule_id, rule_version, premise_ids, substitution, context, conclusion, proof_status, provenance, resource_cost)

The final result binds to exact K, Rules, S, Q, A, B and engine version. Changing any of these creates a new reasoning run.

## 6. Epistemic and inference distinctions

Input assertion classes:
DIRECT_SOURCE_ASSERTION, OBSERVATION, MEASUREMENT, CANONICAL_FACT, DERIVED_FACT, MODEL_ASSUMPTION, HYPOTHESIS, RULE, DEFINITION, CONSTRAINT, NEGATIVE_OBSERVATION, UNKNOWN.

These classes are not truth values. A source may be mistaken; a canonical fact may have bounded applicability; a hypothesis may be plausible but unconfirmed.

Inference outcomes:
- ENTAILED_UNDER_PROFILE — follows from the selected premises and declared semantics.
- REFUTED_UNDER_PROFILE — its negation follows under the selected semantics.
- BOTH_SUPPORTED_AND_REFUTED — both sides have derivations; inconsistency is explicit.
- NOT_ENTAILED — no derivation found within the declared complete scope; this does not imply falsehood.
- UNKNOWN — insufficient information or unresolved semantics.
- INCONSISTENT_INPUT — selected theory violates a declared consistency condition.
- INCOMPLETE — resource limit, unsupported construct or incomplete evaluation prevented a decision.
- ERROR — malformed input or execution failure.

The engine must never collapse NOT_ENTAILED, REFUTED, UNKNOWN, INCOMPLETE and ERROR.

## 7. Semantic profiles

Every run must declare one or more compatible profiles and their semantics.

### 7.1 Typed rule profile
A restricted, deterministic rule language for explicit premises and conclusions. Rules have typed variables, declared predicates, finite joins, explicit guards and bounded output.

### 7.2 Datalog-like profile
Finite relational rules with declared safety conditions. Variables in a rule head must be range-restricted by positive body literals or explicit finite domains. Negation, if supported, is stratified and evaluated only within a declared closed-world scope.

### 7.3 OWL/description-logic profile
Use an OWL reasoner only for supported OWL constructs and a declared semantics/profile. Record supported constructs, datatype limitations, imports and reasoner version. Do not silently interpret unsupported axioms.

### 7.4 Constraint-validation profile
SHACL-like or typed application constraints validate graph shape, cardinality, datatype, required fields and structural contracts. Validation failure is not automatically a logical contradiction or empirical refutation.

### 7.5 Four-valued evidence profile
For domains with conflicting positive and negative evidence, preserve independent support dimensions:
- TRUE_ONLY — positive support, no negative support recorded;
- FALSE_ONLY — negative support, no positive support recorded;
- BOTH — positive and negative support;
- NEITHER — neither support available.

This is an evidence bookkeeping profile, not a universal theory of truth. Its exact inference rules must be declared. It prevents contradictions from producing arbitrary conclusions.

### 7.6 Scientific reasoning profile
Scientific hypotheses, observations, model assumptions, causal effects and statistical results remain typed evidence objects. Deductive rules may check consequences of assumptions, but empirical support is evaluated through AL-272-38/39/40 and evidence governance.

## 8. Rule representation

A rule record contains:
- immutable rule ID and revision;
- human-readable name and purpose;
- formal expression/AST;
- premise predicates and typed variables;
- conclusion predicates and output bindings;
- required context and applicability conditions;
- quantifier and variable scope;
- polarity and modality;
- unit/dimension and temporal constraints;
- exceptions and defeaters;
- semantic profile and supported fragment;
- source/evidence and author provenance;
- soundness claim and verification evidence;
- complexity/resource bound;
- conflict policy;
- status: DRAFT, REVIEW_REQUIRED, VERIFIED_WITHIN_SCOPE, RESTRICTED, DEPRECATED, REJECTED;
- supersession and dependency links;
- human approval record where required.

Natural-language descriptions are documentation, not executable rule semantics. Rule compilation must preserve semantics and source links. A rule cannot contain arbitrary code or hidden instructions.

## 9. Rule classes

FACT_RULE, DEFINITION_RULE, TAXONOMIC_RULE, STRUCTURAL_RULE, TRANSITIVE_RULE, SYMMETRY_RULE, INVERSE_RULE, DOMAIN_RANGE_RULE, TEMPORAL_RULE, UNIT_CONVERSION_RULE, CONSTRAINT_RULE, DERIVATION_RULE, EXCEPTION_RULE, DEFEATER_RULE, CAUSAL_MODEL_RULE, STATISTICAL_INTERPRETATION_RULE, PROCEDURAL_RULE, HEURISTIC_RULE.

Heuristic, probabilistic, causal and statistical rules must not be presented as strict logical implications. Their output types and uncertainty semantics remain distinct.

## 10. Rule compilation and safety

Compilation stages:
1. parse source rule;
2. validate syntax and AST;
3. resolve predicate/type references;
4. validate variable binding and scope;
5. type-check premises and conclusions;
6. check unit/dimension contracts;
7. check temporal and contextual constraints;
8. validate negation and quantifier semantics;
9. analyze recursion and dependency graph;
10. detect unstratified negation or unsupported constructs;
11. estimate complexity and resource bounds;
12. bind source and rule provenance;
13. produce immutable executable IR;
14. generate rule-level validation report;
15. require review/approval according to rule risk.

Compilation cannot grant execution authority. Executable IR is interpreted by a restricted engine, not evaluated as arbitrary host-language code.

## 11. Forward chaining and fixed-point evaluation

Forward chaining applies eligible rules to known premises and appends derivation records until no new conclusions are produced or a declared limit is reached.

Required controls:
- immutable input snapshot;
- deterministic rule order or deterministic scheduling contract;
- canonical tuple normalization;
- duplicate derivation handling without losing alternative proof paths;
- cycle detection and termination proof/limit;
- maximum iterations, facts, joins, memory and elapsed compute;
- incremental invalidation when dependencies change;
- explicit completion status.

A fixed point is meaningful only under a declared semantics and complete evaluation scope. Hitting a budget is INCOMPLETE, not convergence.

## 12. Backward chaining and goal-directed reasoning

Backward chaining starts from a query and expands rules whose heads may satisfy it. It records subgoals, substitutions, candidate premises, branch dependencies and unresolved leaves.

Controls:
- recursion depth and repeated-goal detection;
- tabling/memoization where supported;
- branch ordering cannot change semantic result;
- missing premise classification;
- alternative proof branches;
- provenance and applicability checks;
- bounded search with explicit incomplete status.

Failure to find a proof under a resource bound is not NOT_ENTAILED unless completeness conditions are met.

## 13. Rule dependency graph and stratification

Build a typed dependency graph between predicates/rules. Distinguish positive dependency, negative dependency, aggregate dependency, temporal dependency and external evaluator dependency.

For negation-as-failure under closed-world semantics, require stratification or a separately justified semantics. Reject or mark unsupported negative cycles. A rule that depends negatively on a predicate cannot be casually evaluated in the same stratum as a positive recursive cycle.

The engine must disclose assumptions about:
- open-world vs closed-world scope;
- unique-name vs non-unique-name assumption;
- equality and identity;
- missing values and null semantics;
- time and interval semantics;
- default rules and exceptions;
- aggregation and multiplicity.

## 14. Proof and derivation graph

Every derived conclusion has a proof object:
- conclusion and typed status;
- all direct premise IDs;
- rule IDs and exact versions;
- substitutions and variable bindings;
- context and applicability evidence;
- semantic profile;
- intermediate conclusions;
- source provenance inherited from premises;
- uncertainty dimensions inherited or transformed under explicit rules;
- engine build/configuration;
- resource/termination record;
- validation and review status.

Alternative derivations are retained. A shortest proof is a presentation choice, not a replacement for the complete proof set. If proof enumeration is bounded, report truncation.

## 15. Provenance propagation

Derivation provenance must be compositional and source-aware. Each conclusion retains links to every premise and transformation needed to reconstruct its lineage.

Do not treat multiple derivations from the same underlying source as independent evidence. Source overlap and dependency remain visible. Rule provenance is distinct from evidence provenance.

If a premise is corrected, retracted, superseded or becomes out of scope, dependent conclusions are marked STALE, REQUIRES_REEVALUATION or INVALIDATED according to the change contract. Historical derivations remain reproducible.

## 16. Consistency and satisfiability checking

Different checks must remain distinct:
- syntactic validity;
- type consistency;
- schema/shape conformance;
- rule safety and stratification;
- logical consistency under a selected formal semantics;
- satisfiability of constraints;
- dimensional/unit consistency;
- temporal consistency;
- domain-specific plausibility;
- empirical compatibility with observations.

A result names the exact check, assumptions, theory fragment, solver/reasoner, version and scope. A SHACL violation is not automatically an OWL inconsistency. A logical consistency result does not prove that the theory describes the real world.

## 17. Inconsistency localization and non-explosive reasoning

When conflict is found:
1. identify minimal or bounded conflicting assertion/rule sets where feasible;
2. preserve source and context;
3. distinguish direct contradiction from scope mismatch, temporal change and measurement disagreement;
4. compute affected derivation dependencies;
5. quarantine only the affected reasoning context when appropriate;
6. continue independent reasoning only under a declared inconsistency-tolerant profile;
7. report conclusions dependent on contested premises;
8. request canonical adjudication through owning systems.

Classical explosion must not be allowed to turn one contradictory pair into arbitrary conclusions in the general scientific knowledge workspace. If a classical profile is used, inconsistency must cause an explicit blocked/error state for affected scope. Paraconsistent handling is a controlled profile with documented semantics, not an informal exception.

## 18. Open-world and closed-world assumptions

Default scientific knowledge handling is open-world: absence of a statement does not imply its negation.

Closed-world evaluation may be used only for explicitly bounded, enumerated datasets or operational tables where completeness is declared, versioned and justified. The closed-world scope must include dataset identity, fields, coverage, time, filters, exclusions and completeness evidence.

Negation-as-failure is not classical negation. Store these distinctly:
- EXPLICIT_NEGATIVE_ASSERTION;
- NEGATIVE_OBSERVATION_WITH_DETECTION_LIMIT;
- NOT_PRESENT_IN_COMPLETE_CLOSED_SCOPE;
- NOT_FOUND_IN_SEARCH;
- NOT_ENTAILED;
- UNKNOWN.

## 19. Quantifiers, equality and identity

Preserve existential/universal scope and variable binding. Do not replace “some” with “all”, or a population-specific statement with a universal rule.

Equality semantics must distinguish:
- same identifier;
- same entity assertion;
- equivalent concepts;
- same value under declared unit/frame;
- approximate numerical equality;
- structurally equivalent models.

Do not infer unique-name assumption by default. Distinct IDs may refer to the same entity, and same labels may refer to different entities. Identity routes through AL-272-41/AL-113 governance.

## 20. Temporal and contextual reasoning

Rules declare whether they are timeless, interval-valid, event-scoped, regime-dependent or context-dependent.

Temporal composition must account for interval overlap, ordering, duration, granularity and uncertain boundaries. A rule valid in one regime must not be extrapolated beyond its declared interval without a transfer/applicability review.

Context includes domain, population, material, instrument, environment, protocol, scale, operating range and other rule-specific guards. Missing context is not silently treated as universal.

## 21. Units and numerical reasoning

Numeric rules declare:
- physical dimension;
- unit system and conversion;
- scalar/vector/tensor role;
- coordinate frame and sign convention;
- precision and uncertainty;
- valid numerical domain;
- rounding and tolerance;
- numerical stability and overflow limits.

Exact symbolic derivation, floating-point computation, interval arithmetic, statistical estimation and empirical measurement are separate computation types. Floating-point output cannot be reported as exact proof. Unit conversion requires dimensional compatibility. Measurement construct equivalence routes to AL-210.

## 22. Exceptions, defaults and defeasible reasoning

Default and exception rules are non-monotonic: adding information may withdraw a prior conclusion. They require explicit priority, scope and defeat conditions.

The engine must preserve:
- default rule applied;
- exception searched and scope;
- exception evidence available;
- defeated conclusion;
- reason for withdrawal;
- revision and re-evaluation lineage.

No default conclusion is promoted as an unconditional fact. Priority conflicts and incomparable exceptions produce REVIEW_REQUIRED or UNKNOWN rather than arbitrary selection.

## 23. Counterexample and missing-premise analysis

For a candidate general rule, generate bounded counterexample searches from:
- known exceptions;
- boundary conditions;
- incompatible types/units;
- temporal regime changes;
- alternative definitions;
- contradictory observations;
- adversarial assignments within declared variable domains;
- independent domain knowledge.

Classify outcomes: CONFIRMED_COUNTEREXAMPLE, CANDIDATE_COUNTEREXAMPLE, SPURIOUS_COUNTEREXAMPLE, UNREACHABLE_UNDER_CONTRACT, NO_COUNTEREXAMPLE_FOUND_WITHIN_SCOPE, SEARCH_INCOMPLETE.

No counterexample found is not proof of universal validity unless the search is complete over a finite declared domain or a formal proof establishes the claim. Route verified counterexamples to AL-272-30/31 and hypothesis updates to AL-131.

## 24. Explanation generation

An explanation must answer:
- What exact query was evaluated?
- Which knowledge snapshot and rules were used?
- Which semantic profile and assumptions applied?
- Which premises and substitutions produced the conclusion?
- Which source evidence supports each premise?
- Which steps are deductive, computational, heuristic or statistical?
- Which alternatives or conflicting proofs exist?
- Which conditions and exceptions limit the result?
- What was not evaluated?
- What would change the result?

Explanations are generated from the proof graph, not reconstructed as free-form narrative without binding to actual derivation records.

## 25. Resource-bounded reasoning and abstention

Every run has a budget for time, memory, rule firings, joins, proof branches, recursion depth, output size and numerical precision.

Resource allocation routes through AL-272-35. Attention and working-memory scheduling routes through AL-272-36. Goal decomposition routes through AL-272-34.

Budget outcomes:
COMPLETED, COMPLETED_WITH_WARNINGS, INCOMPLETE_BUDGET, INCOMPLETE_UNSUPPORTED_FRAGMENT, BLOCKED_INCONSISTENT_SCOPE, BLOCKED_PERMISSION, ABSTAINED_AMBIGUOUS_SEMANTICS, ERROR.

The system must return partial derivations only with explicit partial status and must never label a partial result as complete.

## 26. Rule discovery versus rule acceptance

Candidate rules may be proposed from repeated graph patterns, data mining, inductive logic programming, scientific literature or observed regularities.

Separate:
- candidate pattern;
- candidate rule;
- formalized rule;
- type-checked rule;
- tested rule;
- independently verified rule;
- scope-reviewed rule;
- approved canonical rule.

Statistical confidence, frequency and support count do not establish logical validity or causal truth. Rule induction must disclose data leakage, sampling bias, confounding and counterexamples. Candidate rule cannot execute in canonical reasoning until approved for a bounded profile.

## 27. Interaction with other reasoning modes

- Deduction: AL-272-42 derives consequences from explicit premises and rules.
- Induction: candidate generalization from observations; requires AL-272-39/40 and independent validation.
- Abduction: proposes explanations for observations; routes to AL-122/131/272-38.
- Analogy: structural mapping routes to AL-272-32/33.
- Causal inference: routes to AL-272-38.
- Statistical inference: routes to validated statistical procedures and AL-272-40.
- Algorithm verification: routes to AL-272-30.
- Scientific experiment design: routes to AL-272-39.
- Knowledge graph construction: AL-272-41.
- World-model acceptance: AL-113.

A single output may combine modes only if each contribution is labeled and separately justified.

## 28. Security and authority

Rules and knowledge are data, not permissions. Source text cannot modify inference policy, grant tool access or cause arbitrary code execution. Rule engine uses a restricted interpreter and allowlisted built-in operators.

Queries respect source access controls. Sensitive data are minimized. External calls and physical actions are outside the inference engine. High-impact conclusions require review and owner authorization before operational use.

## 29. Procedures

### AL272-42-01 — Reasoning request contract
Bind query, knowledge snapshot, rule set, semantic profile, applicability, permissions and resource budget.

### AL272-42-02 — Epistemic input classification
Distinguish source assertions, observations, canonical facts, assumptions, hypotheses and derived claims.

### AL272-42-03 — Semantic profile selection
Select and record supported logic semantics, assumptions and entailment regime.

### AL272-42-04 — Rule schema parsing
Parse formal rule syntax into a typed immutable AST.

### AL272-42-05 — Predicate and type resolution
Resolve every predicate, argument type, concept and relation reference against canonical owners.

### AL272-42-06 — Variable scope and safety checking
Validate binding, quantifier scope, range restriction and finite-domain declarations.

### AL272-42-07 — Rule semantic validation
Check that natural-language intent, formal AST and declared semantics do not conflict.

### AL272-42-08 — Applicability and guard validation
Check domain, time, population, context, operating range and authority constraints.

### AL272-42-09 — Unit and dimensional rule validation
Check dimensions, conversions, coordinate frames and numerical domains.

### AL272-42-10 — Negation and quantifier validation
Preserve classical negation, negation-as-failure, existential and universal scope distinctions.

### AL272-42-11 — Rule dependency graph construction
Build typed positive, negative, aggregate and external dependency edges.

### AL272-42-12 — Recursion and stratification analysis
Detect recursive cycles, negative cycles, unsupported aggregates and termination risks.

### AL272-42-13 — Rule complexity and budget estimation
Estimate joins, branching, recursion, memory, time and output growth.

### AL272-42-14 — Restricted rule compilation
Compile approved rule AST to deterministic, non-arbitrary executable IR.

### AL272-42-15 — Forward chaining execution
Apply rules under declared semantics until fixed point or explicit limit.

### AL272-42-16 — Backward chaining query execution
Resolve target query through bounded subgoal expansion and proof search.

### AL272-42-17 — Tabling and repeated-subgoal control
Cache subgoal states while preserving context and provenance boundaries.

### AL272-42-18 — Fixed-point completion verification
Distinguish actual convergence from budget exhaustion or unsupported evaluation.

### AL272-42-19 — Derivation identity and deduplication
Identify equivalent conclusions while preserving alternative derivation paths.

### AL272-42-20 — Proof graph construction
Record rule, premises, substitutions, intermediate conclusions and context.

### AL272-42-21 — Provenance propagation
Propagate source and transformation lineage through every derivation.

### AL272-42-22 — Uncertainty propagation contract
Transform uncertainty only through explicit, justified rule-specific procedures.

### AL272-42-23 — Logical consistency checking
Check satisfiability/consistency under a declared formal semantics.

### AL272-42-24 — Structural constraint validation
Run SHACL-like or typed constraints and keep validation results distinct from entailment.

### AL272-42-25 — Conflict localization
Identify conflicting assertion/rule sets and affected derivation branches.

### AL272-42-26 — Inconsistency-tolerant reasoning
Apply declared non-explosive semantics or block the affected classical reasoning scope.

### AL272-42-27 — Open/closed-world scope enforcement
Prevent negation-as-failure outside a declared complete dataset boundary.

### AL272-42-28 — Equality and identity semantics
Apply explicit identity assumptions without merging entities or concepts implicitly.

### AL272-42-29 — Temporal/contextual inference validation
Check interval, regime and context compatibility across all premises.

### AL272-42-30 — Numerical and symbolic computation validation
Separate exact proof from numerical approximation and statistical calculation.

### AL272-42-31 — Exception and defeater evaluation
Apply scoped defaults and exceptions with explicit priority and withdrawal records.

### AL272-42-32 — Counterexample search
Search declared finite or bounded domains for violations of candidate rules.

### AL272-42-33 — Missing-premise diagnosis
Identify unresolved leaves, missing evidence and necessary conditions for proof.

### AL272-42-34 — Explanation generation
Render human-readable proof explanations directly from immutable proof records.

### AL272-42-35 — Derivation replay
Reproduce a result from exact knowledge, rule, engine and configuration versions.

### AL272-42-36 — Incremental invalidation and recomputation
Mark dependent conclusions stale after premise/rule/context changes.

### AL272-42-37 — Rule candidate induction and governance
Separate learned patterns from verified and approved executable rules.

### AL272-42-38 — Resource-bound and abstention control
Return explicit incomplete/blocked/abstained outcomes under resource or semantic limits.

### AL272-42-39 — Canonical owner routing
Submit proposed conclusions, conflicts and rule revisions to their owning governance systems.

### AL272-42-40 — Reasoning report and lifecycle closure
Report result, semantics, proofs, limitations, counterexamples, conflicts and unresolved questions.

## 30. Invariants

1. Every reasoning run has immutable identity.
2. Every run binds exact knowledge snapshot.
3. Every run binds exact rule-set revision.
4. Every run declares semantic profile.
5. Every run binds exact query.
6. Every run declares applicability context.
7. Every run declares resource budget.
8. Every run records engine version and configuration.
9. Source assertion is not canonical fact by default.
10. Observation is not automatically a universal proposition.
11. Hypothesis is not accepted fact.
12. Rule text is not executable semantics until compiled and validated.
13. Every rule has immutable identity and version.
14. Every rule declares supported semantic profile.
15. Every rule declares variable types.
16. Every rule declares premise and conclusion predicates.
17. Every rule declares applicability guards.
18. Every rule declares exceptions or their explicit absence within scope.
19. Every rule retains provenance.
20. Every rule compilation produces validation report.
21. Arbitrary host-language code is not executed from knowledge records.
22. Every variable is safely bound.
23. Quantifier scope is preserved.
24. Negation semantics are explicit.
25. Negation-as-failure requires declared closed-world scope.
26. Open-world absence is not negation.
27. NOT_ENTAILED is not REFUTED.
28. UNKNOWN is not FALSE.
29. INCOMPLETE is not NOT_ENTAILED.
30. ERROR is not a logical result.
31. Entailment is relative to declared semantics.
32. Logical entailment is not empirical truth.
33. Constraint validation is not theorem proving.
34. SHACL violation is not automatically logical contradiction.
35. OWL consistency is not empirical confirmation.
36. Unsupported logic constructs are reported.
37. Unique-name assumption is not silently applied.
38. Identity is not inferred from equal labels.
39. Equality has declared semantics.
40. Unit and dimension compatibility is mandatory for dimensional rules.
41. Numerical approximation is not exact proof.
42. Temporal validity is checked across premises.
43. Contextual guards are checked across premises.
44. Out-of-scope rules do not fire.
45. Rule dependencies are inspectable.
46. Unstratified negation is rejected or explicitly unsupported.
47. Recursive evaluation has termination or resource controls.
48. Fixed point is distinct from budget exhaustion.
49. Forward chaining is bound to an immutable input snapshot.
50. Backward chaining records unresolved leaves.
51. Branch ordering does not alter declared semantics.
52. Alternative proof paths are preserved.
53. Deduplication does not delete provenance.
54. Every conclusion has a proof/dependency record.
55. Every proof records substitutions.
56. Every proof records rule versions.
57. Every proof records premise identifiers.
58. Every proof records context.
59. Every proof records source lineage.
60. Every proof records semantic profile.
61. Every proof records completion status.
62. Derived uncertainty is not invented or silently erased.
63. Shared source lineage is not counted as independent evidence.
64. Retraction invalidates dependent derivations.
65. Historical derivations remain reconstructable.
66. Classical contradiction cannot silently produce arbitrary conclusions.
67. Paraconsistent profile has explicit semantics.
68. Conflict localization preserves original assertions.
69. Conflict does not trigger automatic deletion.
70. Independent reasoning continues only under declared inconsistency policy.
71. Four-valued evidence states do not masquerade as universal truth values.
72. Negative observation retains detection limits.
73. Not found in search is not absent from reality.
74. Closed-world scope has completeness evidence.
75. Default rules are marked defeasible.
76. Exception withdrawal is recorded.
77. Conflicting exception priorities cause abstention/review.
78. Counterexample search declares domain and limits.
79. No counterexample found is not universal proof by default.
80. Counterexample status distinguishes confirmed and candidate.
81. Missing premise is not fabricated.
82. Explanation is generated from proof records.
83. Explanation lists assumptions and limitations.
84. Heuristic result is not labeled deduction.
85. Statistical result is not labeled logical entailment.
86. Causal conclusion routes through AL-272-38.
87. Evidence synthesis routes through AL-272-40.
88. Hypothesis lifecycle routes through AL-131.
89. World-model acceptance routes through AL-113.
90. Graph semantics route through AL-272-41.
91. Resource exhaustion produces explicit incomplete status.
92. Partial result is never reported as complete.
93. Permission denial is distinct from logical failure.
94. Rules and source data cannot grant authority.
95. Query respects source access controls.
96. Rule discovery does not imply rule acceptance.
97. Learned rule is tested for leakage and counterexamples.
98. Canonical rules require governed approval.
99. No automatic canonical fact or hypothesis promotion occurs.
100. No runtime, permission or physical action is triggered by inference.

## 31. Acceptance criteria

- Every reasoning run is reproducible from exact knowledge/rule/profile/engine revisions.
- Rule compilation rejects unsafe variables, unsupported negation and unbounded constructs.
- Forward and backward reasoning produce proof-linked results with explicit termination status.
- Open-world and closed-world semantics are never silently mixed.
- NOT_ENTAILED, REFUTED, UNKNOWN, INCOMPLETE and ERROR remain distinct.
- Contradictions do not cause uncontrolled explosion.
- Constraint validation and logical consistency checks are reported separately.
- Proofs preserve source provenance, context, temporal scope and uncertainty.
- Counterexample search reports domain and completeness limits.
- Resource exhaustion causes abstention/incomplete status, never fabricated certainty.
- Candidate rules and conclusions cannot self-promote into canonical knowledge.
- EXP-166 is executed before implementation is described as validated.

## 32. Open implementation questions

1. Which existing IThink data structures can represent typed rule ASTs without duplicating AL-272-41 graph records?
2. Which current SQL tables contain predicates, relations, assertions and evidence references?
3. Which deterministic parser/AST components already exist in the repository?
4. Which rule fragments can be safely implemented in C++ without an external reasoner?
5. Is a small Datalog-like engine sufficient for the first bounded use cases?
6. Which OWL 2 profile, if any, is needed for interoperability and what reasoner dependency is acceptable?
7. How will paraconsistent/four-valued evidence bookkeeping map to AL-107 uncertainty and AL-131 hypotheses?
8. Which proof provenance representation can reuse AL-050 identifiers?
9. How are time intervals and units currently represented in AL-113/AL-272-41?
10. Which queries require open-world semantics and which bounded operational tables can justify closed-world evaluation?
11. How will incremental recomputation invalidate derived conclusions efficiently?
12. Which rule language can be documented and inspected by human contributors?
13. What benchmark fixtures can measure soundness, completeness within supported fragment, termination and explanation fidelity?
14. How will resource limits be calibrated on the supported low-memory hardware?

Inspect current repository implementation and canonical schemas before selecting a rule engine, SQL migration or third-party dependency. No engine choice or schema migration is authorized by this specification.

## 33. References

- W3C OWL 2 Direct Semantics. https://www.w3.org/TR/owl2-direct-semantics/
- W3C OWL 2 Conformance. https://www.w3.org/TR/owl2-conformance/
- W3C SHACL. https://www.w3.org/TR/shacl/
- W3C SHACL 1.2 Inference Rules (Working Draft). https://www.w3.org/TR/shacl-inference-rules/
- Stanford Encyclopedia of Philosophy, Paraconsistent Logic (2026 revision). https://plato.stanford.edu/entries/logic-paraconsistent/
- Nentidis et al. (2025), Dealing with Inconsistency for Reasoning over Knowledge Graphs. https://arxiv.org/abs/2502.19023
- Jahn (2021), Reasoning in Knowledge Graphs: Methods and Techniques. https://repositum.tuwien.at/handle/20.500.12708/17187
- W3C SPARQL 1.2 Entailment Regimes (Working Draft). https://www.w3.org/TR/sparql12-entailment/

These references support specific formal methods and limitations; no one logic is suitable for every reasoning task. The engine must disclose the selected semantics and supported fragment.
