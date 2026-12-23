# AL-AR04-272-33 — Generalized Algorithm Schema Induction and Compositional Synthesis

**Parent:** AL-AR04-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-272-26–32  
**Canonical owners:** AL-050 evidence/provenance; AL-071 applicability/authority; AL-073 skill registry; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-122 causal/latent explanation comparison; AL-272-29 semantic compilation; AL-272-30 verification; AL-272-31 repair/regression; AL-272-32 cross-domain transfer  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 / S2 — architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

Define a governed method for inducing generalized algorithm schemas from multiple independently evidenced algorithm instances and composing compatible schemas into new candidate algorithms.

The system must distinguish:
- a recurring surface pattern;
- a typed structural pattern;
- a reusable operation schema;
- a domain-bounded algorithm schema;
- a formally justified invariant or transformation;
- a validated reusable component;
- a composed candidate algorithm;
- a canonical skill/algorithm eligible for a separately authorized promotion decision.

These are different epistemic and lifecycle states. Repetition alone does not establish universality, causality, correctness, or applicability.

## 2. Research basis and design implications

1. **Inductive program synthesis** can derive candidate programs from specifications/examples and a constrained target language; examples alone do not prove behavior outside observed cases. Itzhaky et al., *A Simple Inductive Synthesis Methodology and its Applications*: https://people.cs.umass.edu/~immerman/pub/inductiveSynthesis.pdf.
2. **Compositional synthesis** can use decomposed specifications and recursively synthesized components to constrain a larger search. This supports a typed decomposition/composition pipeline, but soundness depends on the specification and grammar assumptions. IJCAI 2015, *Compositional Program Synthesis from Natural Language and Examples*: https://ijcai.org/proceedings/2015/117.
3. **Relational program synthesis** demonstrates that components can be synthesized under relational specifications and composed through structured version spaces; consistency between repeated function occurrences must be restored rather than assumed. OOPSLA 2018: https://web.eecs.umich.edu/~xwangsd/pubs/oopsla18.pdf.
4. **Proof-theoretic synthesis** connects program construction with proof obligations such as partial correctness, termination and well-formedness. Srivastava, Gulwani and Foster, POPL 2010: https://www.cs.tufts.edu/~jfoster/papers/popl10.pdf.
5. **Counterexample-guided invariant synthesis** shows how non-provability/counterexample information can refine candidate invariants rather than treating initial guesses as facts. Neider et al. (2020): https://link.springer.com/article/10.1007/s10817-020-09570-z.
6. **Synthesis overfitting** is a documented failure mode: candidates can satisfy available examples while encoding accidental patterns. Padhi et al., CAV 2019: https://link.springer.com/chapter/10.1007/978-3-030-25540-4_17.
7. **Schematic program verification** can reason about families of concrete programs represented by a schematic program, but such claims depend on the abstract semantics and proof framework. Steinhöfel and Hähnle (2024): https://link.springer.com/article/10.1007/s10817-023-09692-0.

The sources motivate design choices; they do not prove that the proposed IThink architecture is implemented, complete or correct.

## 3. Scope and non-goals

### 3.1 In scope
- discover repeated candidate structures in verified algorithm instances;
- normalize instances without erasing semantics;
- infer typed roles, operations, data/control dependencies and contracts;
- distinguish essential structure from incidental implementation details;
- generate parameterized schema candidates with explicit holes;
- define composition operators and compatibility obligations;
- synthesize a candidate composition under a task specification;
- detect incompatible contracts, cycles, dead ends and resource conflicts;
- derive proof/test obligations for each composition boundary;
- challenge schemas with counterexamples, holdouts and negative instances;
- record schema lineage, applicability and rejected generalizations;
- create reviewable proposals for reusable algorithm components.

### 3.2 Out of scope
- automatic mutation of canonical algorithms or skills;
- promotion based only on frequency, similarity, benchmark score or model confidence;
- treating natural-language similarity as a typed contract;
- treating a successful finite example set as universal proof;
- assuming individually valid components always compose correctly;
- bypassing AL-121 contracts, AL-272-30 verification or AL-071 authority;
- unrestricted code generation/execution, physical operation or production deployment.

## 4. Canonical ownership

AL-272-33 is not a second algorithm registry, evidence database, ontology or verification engine.

- AL-050 owns evidence and provenance.
- AL-071 owns applicability, risk, authority and guardrails.
- AL-073 owns skill/competency registration and promotion.
- AL-107 owns uncertainty and abstention.
- AL-113 owns world-model entity/relation identities.
- AL-121 owns composition contracts.
- AL-272-26 owns operation identity and decomposition.
- AL-272-29 owns semantic-preserving knowledge-to-algorithm compilation.
- AL-272-30 owns verification and counterexample evidence.
- AL-272-31 owns repair and regression-memory workflow.
- AL-272-32 owns cross-domain mapping and transfer applicability.

All record names in this specification are logical roles/projections. Inspect current SQL schemas and APIs before proposing migrations. Do not duplicate canonical storage.

## 5. Fundamental terms

- **Algorithm instance:** immutable, versioned algorithm with operation graph, contracts, evidence and applicability.
- **Schema candidate:** generalized representation inferred from one or more instances; not yet approved as reusable.
- **Schema variable / hole:** typed unresolved slot to be filled during specialization or composition.
- **Role:** semantic function played by an entity/operation in a schema.
- **Schema constraint:** condition that all valid instances/specializations must satisfy.
- **Specialization:** filling schema variables under a target task/domain while preserving constraints.
- **Composition:** connecting two or more operation/schema interfaces using explicit contracts.
- **Composition witness:** concrete mapping of outputs/assumptions of one component to inputs/guarantees of another.
- **Schema family:** versioned set of related schemas with explicit variation dimensions.
- **Generalization boundary:** conditions beyond which a schema is not supported.
- **Composition candidate:** immutable assembled algorithm awaiting independent verification.

## 6. Inputs and evidence eligibility

Each induction case must pin:
1. exact algorithm instance IDs and revisions;
2. source and target domain descriptors where applicable;
3. operation identities and typed operation graphs;
4. preconditions, postconditions, invariants, exceptions and termination claims;
5. semantic source spans and transformation lineage;
6. evidence records and their provenance;
7. verification outcomes and counterexamples;
8. applicability envelopes;
9. implementation/runtime dependencies where known;
10. resource bounds and execution model;
11. independence/dependence relationships among instances;
12. known failures and negative-transfer records.

Evidence eligibility classes:
- VERIFIED_WITHIN_FORMAL_MODEL;
- EXHAUSTIVELY_CHECKED_FINITE_SCOPE;
- INDEPENDENTLY_REPRODUCED_WITHIN_SCOPE;
- EMPIRICALLY_SUPPORTED_WITH_LIMITS;
- EXAMPLE_ONLY;
- UNVERIFIED;
- COUNTEREXAMPLE_PRESENT;
- SUPERSEDED.

Only eligible evidence can support a schema claim, and the exact claim strength is bounded by the evidence class. Example-only instances can generate hypotheses but cannot establish correctness or broad applicability.

## 7. Induction case and candidate lifecycle

States:
- INTAKE;
- INSTANCE_QUALIFICATION_PENDING;
- INSTANCE_SET_QUALIFIED;
- NORMALIZATION_PENDING;
- NORMALIZED_CANDIDATES;
- STRUCTURE_ALIGNMENT_PENDING;
- SCHEMA_CANDIDATE;
- SCHEMA_CONSTRAINTS_PENDING;
- SCHEMA_REVIEW_REQUIRED;
- SCHEMA_HYPOTHESIS_SUPPORTED;
- SCHEMA_COUNTEREXAMPLE_FOUND;
- SCHEMA_RESTRICTED;
- SCHEMA_REJECTED;
- SPECIALIZATION_CANDIDATE;
- COMPOSITION_CANDIDATE;
- COMPOSITION_VERIFICATION_PENDING;
- VERIFIED_WITHIN_SCOPE;
- APPLICABILITY_PROPOSAL;
- PROMOTION_REQUESTED;
- BLOCKED;
- ABSTAINED;
- SUPERSEDED.

No state implies universal validity. Promotion remains a separate AL-073-governed decision.

## 8. Instance qualification and cohort construction

### 8.1 Qualification
For each instance:
- pin immutable identity and revision;
- inspect semantic and structural contracts;
- identify source/domain and applicability envelope;
- inspect evidence quality and counterexamples;
- identify shared code, source, author, data, solver and test dependencies;
- classify known and unknown assumptions;
- reject or isolate instances with unresolved critical contradictions.

### 8.2 Cohort design
An induction cohort must specify why its members are comparable. It must include:
- inclusion criteria;
- exclusion criteria;
- target abstraction level;
- known variation dimensions;
- source and evidence dependencies;
- positive examples;
- negative or boundary examples when available;
- holdout partitioning policy;
- known selection bias.

Ten variants produced by copying one template are not ten independent confirmations. Correlated instances retain dependency links and do not inflate independent evidence counts.

### 8.3 Cohort diversity
Prefer meaningful variation in implementation, data, domains, authorship, derivation and conditions. Diversity does not itself prove generality; it challenges whether the inferred schema captures invariant structure rather than one implementation convention.

## 9. Semantic normalization

Normalize only with a transformation ledger:
- preserve source identity and spans;
- preserve operation semantics and relation direction;
- preserve control/data dependencies;
- preserve preconditions, postconditions and invariants;
- preserve units, dimensions and coordinate frames;
- preserve exceptions, negation, quantifiers and modal force;
- preserve causal claims and uncertainty;
- preserve resource and termination properties;
- preserve applicability boundaries.

Allowed normalization candidates include alpha-renaming, typed role abstraction, syntax-tree normalization and contract-preserving decomposition. Every transformation records pre/post representations and semantic-preservation obligation.

Normalization must not erase distinctions merely to improve structural matching.

## 10. Structural alignment and role inference

### 10.1 Typed role graph
Represent:
- operation nodes;
- input/output ports;
- semantic roles;
- data-flow edges;
- control-flow edges;
- causal/dependency edges;
- contract predicates;
- state transitions;
- resource and authority constraints;
- exception/termination edges.

Use AL-113 identities and AL-272-26 operation identities where applicable.

### 10.2 Role inference
Infer candidate roles by joint constraints:
- input/output type;
- semantic meaning;
- contract position;
- dependency structure;
- causal function;
- state transition;
- resource behavior;
- domain scope.

Role names are labels, not proof. A role mapping must be justified by constraints and evidence.

### 10.3 Alignment alternatives
Retain competing alignments where ambiguity exists. Record unmatched nodes/edges and contradictions. Do not choose a single mapping merely because it has the highest similarity score.

## 11. Schema induction

### 11.1 Candidate construction
A schema candidate contains:
- schema ID and revision;
- source instance set;
- normalized instance references;
- role graph;
- typed holes and variable constraints;
- invariant candidates;
- precondition/postcondition template;
- control/data dependency constraints;
- termination/resource obligations;
- exception model;
- domain/applicability scope;
- counterexamples and negative instances;
- uncertainty dimensions;
- induction procedure/version;
- exact candidate hash.

### 11.2 Essential versus incidental structure
Classify every observed element:
- REQUIRED_IN_SCHEMA;
- OPTIONAL_VARIANT;
- PARAMETERIZED;
- IMPLEMENTATION_ACCIDENT;
- DOMAIN_SPECIFIC;
- UNKNOWN_ROLE;
- CONFLICTING_EVIDENCE.

No element becomes REQUIRED solely because it appears frequently. Conversely, low frequency does not imply irrelevance if it encodes a safety or boundary condition.

### 11.3 Schema variables
Each hole has:
- stable identity;
- expected type and semantic role;
- constraints;
- admissible value/operation set;
- default policy (normally none);
- required evidence;
- unresolved assumptions;
- fill-time validation;
- effect on downstream contracts.

Unfilled critical holes prevent executable readiness.

### 11.4 Generalization discipline
A schema is a hypothesis explaining observed instances. Its generalization boundary is explicit. More abstract schemas are not automatically better: excessive abstraction can erase the conditions that make an algorithm correct.

## 12. Schema contracts and invariants

A schema contract defines:
- required inputs and semantic types;
- preconditions;
- guaranteed outputs;
- postconditions;
- preserved invariants;
- state and side effects;
- exception behavior;
- termination status/conditions;
- resource constraints;
- required authority;
- applicability envelope;
- proof/test obligations.

Contract strength must not be silently weakened to make components compose. If a guarantee cannot be established, represent it as unknown or conditional.

## 13. Composition operator system

Composition operators are typed transformations, not arbitrary textual concatenation.

### 13.1 Operator families
- SEQUENTIAL: output of A feeds input of B under compatibility proof.
- CONDITIONAL: branch selection under explicit guard and coverage obligations.
- PARALLEL_INDEPENDENT: concurrent components with non-interference/resource checks.
- PARALLEL_SYNCHRONIZED: concurrent components with synchronization and ordering contracts.
- ITERATIVE: repeated application with loop invariant and termination/ranking obligations.
- FEEDBACK: output/error/state feeds a prior stage with stability/delay assumptions.
- PIPELINE: staged dataflow with buffering, backpressure and failure propagation.
- MAP_OVER_COLLECTION: per-item application with collection semantics and resource bounds.
- REDUCE: aggregation with associativity/order/identity obligations where claimed.
- RECOVERY: compensation/fallback path with trigger and safe-state obligations.
- HUMAN_REVIEW_GATE: explicit pause and human decision boundary.
- ABSTAIN: terminate or defer when preconditions/evidence/authority are insufficient.

### 13.2 Composition witness
For each edge A→B, record:
- exact A output port and B input port;
- type/semantic mapping;
- unit/dimension conversion, if any;
- A guarantee;
- B assumption/precondition;
- proof or evidence that guarantee entails assumption;
- data freshness and timing;
- error/unknown propagation;
- resource and authority compatibility;
- witness version and hash.

A type match alone does not establish semantic compatibility.

### 13.3 Composition validity
A composition is admissible only when:
- all required ports are bound;
- semantic roles match or an explicit transformation is verified;
- upstream guarantees satisfy downstream assumptions;
- side effects and shared state are controlled;
- concurrency/interference constraints are satisfied;
- termination/liveness obligations are explicit;
- resource budgets are compatible;
- failure/exception paths are covered;
- applicability and authority permit the composition.

## 14. Candidate synthesis and search

### 14.1 Synthesis input
- target task and success specification;
- allowed schema/component set;
- grammar/composition operators;
- target domain and applicability;
- resource budget;
- forbidden operations;
- required proof/test obligations;
- risk/authority limits;
- candidate diversity constraints.

### 14.2 Search process
1. Decompose task using AL-272-26.
2. Retrieve eligible schema/component candidates.
3. Build typed partial composition graph with explicit holes.
4. Propagate type, semantic and contract constraints.
5. Prune only when a sound constraint proves a branch impossible.
6. Generate alternative partial graphs.
7. Prioritize by transparent criteria (constraint coverage, proof burden, resource bounds, novelty); no opaque single score is authoritative.
8. Complete a candidate graph.
9. Construct composition witnesses for all edges.
10. Generate proof, test, termination, resource and applicability obligations.
11. Verify using AL-272-30.
12. If counterexample occurs, route to AL-272-31 and retain candidate history.
13. Compare alternatives without erasing rejected candidates.
14. Present exact candidate and evidence for review.

### 14.3 Search completeness
A search result may claim completeness only relative to a finite, explicitly enumerated grammar/search space, solver semantics and resource bounds. Timeout, pruning heuristics, incomplete theories or unbounded search produce INCOMPLETE/UNKNOWN, not proof that no solution exists.

## 15. Compositional correctness

Individual component correctness does not imply composition correctness.

For each composition:
- verify interface compatibility;
- prove or test guarantee/assumption entailment;
- verify invariant preservation across boundaries;
- verify control-flow coverage;
- verify exception propagation;
- verify state ownership and interference;
- verify concurrency and synchronization;
- verify termination/liveness where required;
- verify resource composition (time, memory, storage, energy, communication);
- verify end-to-end postcondition;
- verify target applicability and authority.

Where formal proof is unavailable, state the weaker evidence class and retain explicit unresolved obligations.

## 16. Counterexample-guided schema refinement

A counterexample may show:
- false inferred invariant;
- missing schema parameter;
- incorrect role alignment;
- omitted branch/exception;
- weakened precondition;
- invalid composition edge;
- resource interaction;
- non-termination;
- negative transfer;
- overgeneralized applicability.

The system must:
1. pin exact schema/candidate revision and failing obligation;
2. replay and confirm the counterexample through AL-272-30;
3. classify whether it refutes schema, mapping, specialization, composition or harness;
4. generate competing refinement hypotheses;
5. propose a minimal scoped refinement;
6. preserve prior schema revision;
7. rerun all linked historical counterexamples via AL-272-31;
8. recheck held-out cases and non-regression obligations;
9. record the changed generalization boundary.

Do not delete or weaken a failing obligation to obtain a pass.

## 17. Overfitting and anti-shortcut controls

Detect:
- memorization of example constants;
- branch conditions matching fixture IDs;
- excessive specialization to observed inputs;
- accidental reliance on data ordering;
- leakage between training and holdout sets;
- shared provenance mistaken for independent validation;
- removal/weakening of assertions;
- environment-specific assumptions;
- test-oracle coupling;
- resource costs hidden outside measured scope;
- schema fragmentation that merely renames each instance;
- abstraction that omits rare safety-critical behavior.

Required defenses:
- pre-registered holdout;
- boundary and adversarial examples;
- negative instances;
- mutation challenges;
- independent reconstruction;
- alternate implementation/data;
- semantic and contract audits;
- counterexample search;
- explicit complexity/description-length reporting as diagnostic only, never as correctness proof.

## 18. Schema families and version evolution

Schema revisions are immutable. Changes create new revisions with:
- parent schema revision;
- transformation reason;
- new/removed/changed roles;
- changed holes and constraints;
- changed contracts and applicability;
- added/removed evidence;
- counterexample disposition;
- regression obligations;
- reviewer/approval record.

A schema family groups related revisions but does not collapse distinct applicability envelopes. Deprecated schemas remain resolvable for historical reproduction.

## 19. Memory and knowledge representation

Logical projections over canonical stores:
- SCHEMA_CANDIDATE;
- SCHEMA_INSTANCE_LINK;
- ROLE_MAPPING;
- SCHEMA_HOLE;
- SCHEMA_CONTRACT;
- COMPOSITION_OPERATOR;
- COMPOSITION_WITNESS;
- COMPOSITION_CANDIDATE;
- COUNTEREXAMPLE_LINK;
- APPLICABILITY_ENVELOPE;
- REVIEW_DECISION;
- SCHEMA_REVISION_EDGE.

Do not implement these as a parallel registry if AL-050, AL-073, AL-113, AL-121 or existing SQL structures already own the information. Inspect actual schema and migrations first.

## 20. Result vector and states

Report dimensions independently:
- cohort quality and independence;
- semantic normalization fidelity;
- role alignment consistency;
- schema coverage and exceptions;
- hole completeness;
- contract strength;
- composition-edge validity;
- proof status;
- test coverage and holdout status;
- counterexample status;
- termination/liveness;
- resource bounds;
- target applicability;
- authority/safety;
- independent review.

States:
- INSTANCE_SET_INSUFFICIENT;
- SCHEMA_HYPOTHESIS;
- SCHEMA_SUPPORTED_WITHIN_SCOPE;
- SCHEMA_RESTRICTED;
- SCHEMA_REFUTED;
- SPECIALIZATION_CANDIDATE;
- COMPOSITION_CANDIDATE;
- COMPOSITION_BLOCKED;
- COMPOSITION_VERIFIED_WITHIN_MODEL;
- FINITE_SPACE_EXHAUSTED;
- SEARCH_INCOMPLETE;
- COUNTEREXAMPLE_CONFIRMED;
- INCONCLUSIVE;
- ABSTAINED;
- REVIEW_REQUIRED;
- APPLICABILITY_PROPOSAL;
- PROMOTION_REQUESTED;
- SUPERSEDED.

No scalar score can override a failed critical contract or authority constraint.

## 21. Human approval and authority

- Candidate synthesis is not authorization to execute.
- Human approval binds to exact schema, component, composition, target, environment and candidate hashes.
- Any relevant artifact change invalidates approval.
- Safety-critical, physical, industrial-control, medical, legal and financial applications require domain-specific review and authority.
- No automatic skill promotion or canonical algorithm mutation.
- No automatic permission changes, external provisioning, deployment or physical actuation.
- When preconditions, evidence or authority are missing, block or abstain.

## 22. Procedures

### AL272-33-01 — Induction task intake
Capture target purpose, schema abstraction level, constraints and acceptance obligations.

### AL272-33-02 — Instance retrieval
Retrieve candidate algorithm instances by operation identity, semantic roles, contracts and applicable transfer records.

### AL272-33-03 — Instance qualification
Check immutable revision, evidence, applicability, counterexamples and provenance dependencies.

### AL272-33-04 — Cohort construction
Create a justified cohort with inclusion/exclusion criteria, variation dimensions and dependency map.

### AL272-33-05 — Holdout reservation
Reserve cases before schema induction; record data lineage and prevent leakage.

### AL272-33-06 — Semantic normalization
Normalize representations with a transformation ledger and semantic-preservation obligations.

### AL272-33-07 — Role graph extraction
Extract typed operations, ports, control/data dependencies, contracts and constraints.

### AL272-33-08 — Structural alignment
Generate alternative role/graph alignments and preserve unmatched elements.

### AL272-33-09 — Essential/incidental classification
Classify required, optional, parameterized, implementation-specific, domain-specific and unknown elements.

### AL272-33-10 — Schema candidate induction
Construct a versioned generalized schema with typed holes and instance lineage.

### AL272-33-11 — Hole constraint inference
Infer admissible types, semantic roles, constraints and fill-time obligations for each hole.

### AL272-33-12 — Schema contract construction
Construct preconditions, guarantees, invariants, exceptions, termination and resource contracts.

### AL272-33-13 — Invariant candidate derivation
Derive candidate invariants from qualified cases and formal structure, retaining falsification conditions.

### AL272-33-14 — Schema counterexample search
Search boundary, adversarial, negative and held-out cases for overgeneralization.

### AL272-33-15 — Schema refinement
Refine or restrict schema through confirmed counterexamples without rewriting history.

### AL272-33-16 — Composition operator selection
Select a typed composition operator and state its semantic/contract obligations.

### AL272-33-17 — Composition graph construction
Construct partial composition graphs with explicit unresolved ports and alternatives.

### AL272-33-18 — Composition witness generation
Build exact output-to-input witnesses and prove/test guarantee-to-assumption compatibility.

### AL272-33-19 — Constraint propagation
Propagate type, semantic, contract, resource and authority constraints through the graph.

### AL272-33-20 — Candidate search and pruning
Explore alternatives and prune only with recorded sound constraints; label heuristic pruning.

### AL272-33-21 — End-to-end obligation generation
Generate proof, test, termination, resource, exception and applicability obligations.

### AL272-33-22 — Compositional verification
Delegate candidate correctness and counterexample generation to AL-272-30.

### AL272-33-23 — Regression replay
Replay linked counterexamples and obligations through AL-272-31.

### AL272-33-24 — Overfitting challenge
Evaluate holdout, mutation, alternate implementation, leakage and fixture-specific shortcuts.

### AL272-33-25 — Schema family versioning
Create immutable revisions and preserve supersession/dependency lineage.

### AL272-33-26 — Applicability envelope derivation
Define supported target domains, task families, assumptions, limits and exclusions.

### AL272-33-27 — Independent reconstruction
Independently reconstruct schema or composition when risk/claim strength warrants.

### AL272-33-28 — Human review package
Present instances, derivation, holes, contracts, proof/test results, counterexamples and scope.

### AL272-33-29 — Promotion request
Prepare proposal for AL-073/algorithm owner; never promote automatically.

### AL272-33-30 — Schema invalidation monitoring
Detect changed source evidence, component contracts, domains, dependencies and counterexamples.

### AL272-33-31 — Generalization audit
Check that claims do not exceed cohort diversity, evidence independence or verification scope.

### AL272-33-32 — Composition explanation
Produce human-readable derivation explaining why each component and edge exists and what remains uncertain.

## 23. Invariants

1. Every instance is pinned to immutable identity and revision.
2. Every cohort has inclusion/exclusion criteria.
3. Evidence dependencies and shared provenance are explicit.
4. Correlated instances do not count as independent confirmations.
5. Example-only cases generate hypotheses, not correctness claims.
6. Holdout is reserved before induction.
7. Normalization preserves semantics or records a justified limitation.
8. All transformations have provenance.
9. Operation identity remains distinct from display labels.
10. Role mappings are typed and justified.
11. Alternative alignments remain visible where ambiguity exists.
12. Unmatched nodes and edges are preserved.
13. Frequency alone never proves essentiality.
14. Rare safety constraints cannot be discarded due to low frequency.
15. Every schema has immutable revision identity.
16. Every schema variable/hole has a type and constraints.
17. Critical unfilled holes block executable readiness.
18. Every schema has explicit preconditions and guarantees or marks them unknown.
19. Contract weakening cannot silently produce compatibility.
20. Every composition edge has a witness.
21. Type compatibility alone is insufficient for semantic compatibility.
22. Every composition operator has defined obligations.
23. Component correctness does not imply composition correctness.
24. Shared state and side effects are analyzed.
25. Concurrency/interference is analyzed when relevant.
26. Termination and liveness claims are separate from partial correctness.
27. Resource composition is checked.
28. Failure and exception paths are covered.
29. Heuristic pruning is not reported as proof of impossibility.
30. Search completeness is bounded by declared grammar, theory and resources.
31. Every candidate has exact component and schema lineage.
32. Every candidate has an end-to-end specification.
33. Counterexamples bind to exact schema/candidate revisions.
34. Confirmed counterexamples are not deleted or hidden.
35. Refinements create new revisions.
36. Historical counterexamples are replayed after relevant changes.
37. Overfitting challenges include holdout and adversarial cases.
38. Holdout leakage is explicitly audited.
39. Mutation testing cannot replace semantic review.
40. Applicability remains bounded by evidence.
41. No finite example set proves universal validity.
42. A schema family does not erase per-revision scope.
43. AL-050 owns evidence/provenance.
44. AL-071 owns applicability/authority.
45. AL-073 owns skill/competency promotion.
46. AL-113 owns world-model identities.
47. AL-121 owns composition contracts.
48. AL-272-30 owns verification.
49. AL-272-31 owns repair/regression.
50. AL-272-32 owns cross-domain transfer.
51. Human approval binds exact artifact hashes and scope.
52. Changed dependencies can invalidate prior approval.
53. No autonomous canonical mutation or runtime deployment occurs.
54. Unknown conditions lead to review, block or abstention.
55. Explanations include derivation, rejected alternatives and uncertainty.
56. No single score overrides critical failures.

## 24. Acceptance criteria

- Qualified cohort and dependency map are explicit.
- Holdout is reserved before induction.
- Semantic normalization is auditable.
- Schema candidates preserve typed roles, holes, constraints and exceptions.
- Essential/incidental classification is evidence-based.
- Composition operators have explicit contracts.
- Every composition edge has a witness.
- End-to-end proof/test/resource/termination obligations are generated.
- Counterexamples refine schemas without history loss.
- Overfitting and leakage are challenged.
- Applicability is bounded and versioned.
- Canonical ownership and human approval are preserved.
- EXP-157 is executed before implementation is described as validated.

## 25. Open implementation questions

1. Which existing IThink AST/IR is canonical for typed operation schemas?
2. Which current SQL tables can represent schema revision and instance lineage without duplication?
3. Which AL-121 contract representation supports compositional assume/guarantee reasoning?
4. Which verifier interfaces can discharge composition obligations, and which remain manual?
5. How are resource bounds composed across sequential, parallel and iterative operators?
6. Which existing fixtures can form independent induction cohorts?
7. How is holdout reservation enforced by current data pipelines?
8. Which evidence classes can be mechanically distinguished from manual claims?
9. How are schema invalidation triggers propagated to dependent compositions?
10. Which authorized role approves promotion into AL-073?

Do not create migrations or claim API compatibility until current implementation/schema inspection has been completed.

## 26. References

- Itzhaky, S., Gulwani, S., Immerman, N., Sagiv, M. *A Simple Inductive Synthesis Methodology and its Applications*. https://people.cs.umass.edu/~immerman/pub/inductiveSynthesis.pdf
- *Compositional Program Synthesis from Natural Language and Examples*. IJCAI 2015. https://ijcai.org/proceedings/2015/117
- *Relational Program Synthesis*. OOPSLA 2018. https://web.eecs.umich.edu/~xwangsd/pubs/oopsla18.pdf
- Srivastava, S., Gulwani, S., Foster, J. *From Program Verification to Program Synthesis*. POPL 2010. https://www.cs.tufts.edu/~jfoster/papers/popl10.pdf
- Neider, D. et al. *A Learning-Based Approach to Synthesizing Invariants for Incomplete Verification Engines*. Journal of Automated Reasoning, 2020. https://link.springer.com/article/10.1007/s10817-020-09570-z
- Padhi, S. et al. *Overfitting in Synthesis: Theory and Practice*. CAV 2019. https://link.springer.com/chapter/10.1007/978-3-030-25540-4_17
- Steinhöfel, D., Hähnle, R. *Schematic Program Proofs with Abstract Execution*. Journal of Automated Reasoning, 2024. https://link.springer.com/article/10.1007/s10817-023-09692-0

These sources motivate the architecture; they do not certify IThink implementation or the correctness of any future generated algorithm.
