# AL-AR04-272-69 — Derived Insight Dossier Validation

**Parent:** AL-272 — Algorithm Ownership and Routing Integrity  
**Predecessors:** AL-272-67 (explanatory integration and governance), AL-272-68 (atomic DID persistence)  
**Implementation owner:** `IThink\AgiPhp\Analysis\DerivedInsightDossierValidator`  
**Version:** 1.0.0  
**Date:** 2026-12-22  
**Status:** source added; verification pending  
**Fixtures:** NOT_STARTED  
**Tests:** NOT_RUN  
**PHP lint:** NOT_RUN  
**CI:** NOT_INVOKED

## 1. Purpose and boundary

AL-272-69 defines a deterministic, side-effect-free structural gate for a Derived Insight Dossier (DID). It turns the AL-272-67 envelope and AL-272-68 persistence constraints into executable, explainable checks. It is not a scientific evaluator, owner resolver, proof checker, inference engine, canonical knowledge store or lifecycle authority.

The validator answers four separate questions:

1. Is the envelope structurally well-formed under the supported schema?
2. Are dossier-local identities, exact references, graph endpoints and derivation dependencies internally consistent?
3. Are required reasoning obligations present, or explicitly recorded as incomplete?
4. Is the envelope within configured resource budgets and safe to pass to the next persistence gate?

It MUST NOT answer whether a claim is true, whether an explanation is the best one, whether evidence is independent, whether a causal effect is identified, whether a proof is valid, whether a prediction has succeeded, or whether the candidate should become canonical knowledge.

## 2. Canonical ownership boundaries

| Responsibility | Canonical owner | AL-272-69 behavior |
|---|---|---|
| Source identity, provenance and source evidence | AL-050 | Validate declared shape only; do not resolve or authenticate sources |
| Canonical entities and relations | AL-113 / AL-272-41 | Do not create or promote entities/relations |
| Uncertainty representation | AL-107 | Require declared fields; do not calculate or collapse uncertainty |
| Hypothesis lifecycle | AL-131 | Preserve candidate state; route obligations, do not approve |
| Memory records and exact revisions | AL-272-50 / Memory Core | Check ObjectRef shape only; AL-272-68 resolves exact rows and hashes |
| Formal proof and deductive validity | AL-272-42 | Require exact owner validation reference for FORMAL_RESULT |
| Causal inference and mechanism identification | AL-272-38 | Require canonical owner for CAUSAL inference |
| Evidence synthesis and statistical analysis | AL-272-40 | Require canonical owner for STATISTICAL inference |
| Explanatory integration and DID semantics | AL-272-67 | Validate the declared dossier graph; do not replace integration logic |
| Atomic persistence and immutable versions | AL-272-68 / MemoryRepository | Return a report; never write to the database |

No second graph store, new SQL table, migration, projection registry or duplicate canonical fact store is permitted.

## 3. Input contract

Public entry point:

```php
$report = (new DerivedInsightDossierValidator())->validate($dossier, $limits);
```

- `$dossier` is an associative PHP array representing one complete versioned envelope.
- `$limits` is an optional map of integer ceilings. Unknown, non-integer, zero, negative or above-absolute-limit values are rejected.
- The method is pure with respect to external state: no PDO, filesystem, network, clock, random generator, global state, model call or mutable singleton.
- The input array is not modified.
- The same semantic envelope produces the same sorted issue lists, metrics, status and canonical hash.

Supported envelope schema is `dossier_schema_version=1.0.0`. Required top-level fields:

`dossier_schema_version, dossier_id, dossier_revision, question, target_claim, knowledge_snapshot, inputs, nodes, edges, derivation_steps, assumptions, alternatives, residuals, scope, predictions, falsifiers, owner_reviews, uncertainty, limitations, lifecycle_status, content_hash_algorithm`.

The hash algorithm must be `sha256`. Unknown top-level, node, edge, step, input and ObjectRef fields are rejected and separately reported. A field is not silently discarded. Schema evolution requires a deliberate version change and corresponding validator/test update; no permissive catch-all is introduced.

## 4. Exact ObjectRef contract

Every persisted input ObjectRef must contain exactly:

- `owner_id`: non-empty owner identifier;
- `object_type`: non-empty type owned by that owner;
- `stable_id`: non-empty stable identity;
- `revision_id`: positive integer exact revision.

Floating references such as `current`, omitted revision, null, zero, negative or numeric strings are invalid. The validator checks shape and internal equality only. It cannot prove the referenced row exists, that the owner is authoritative, or that its content hash matches the database. Those checks belong to the AL-272-68 repository adapter and the canonical owner.

Each input descriptor carries `object_ref`, SHA-256 `content_hash`, `epistemic_type` and `role`. An optional `input_id` is unique. Duplicate exact ObjectRefs are rejected. Each input must be represented by at least one persisted graph node. A persisted node must pin the exact same ObjectRef, preserve the input hash and preserve the input epistemic type.

## 5. Node, edge and derivation contracts

### 5.1 Nodes

A node has unique non-empty `node_id`, non-empty `node_type`, supported `epistemic_type`, `schema_version`, and exactly one origin:

- persisted: exact `object_ref` matching an input descriptor, with matching `content_hash`;
- task-local: `candidate_local=true`, with no ObjectRef.

A task-local candidate cannot self-assert `VALIDATED_RESULT`. A node declares `scope_ref`, `scope` or `scope_status=UNKNOWN`.

Supported epistemic vocabulary is inherited from AL-272-67:
`OBSERVATION, SOURCE_ASSERTION, VALIDATED_RESULT, SYNTHESIS_RESULT, REPLICATION_RESULT, ANALYTICAL_RESULT, FORMAL_RESULT, CAUSAL_RESULT, ASSUMPTION, ANALOGY_MAPPING, INFERENCE_STEP, DERIVED_INSIGHT_CANDIDATE, UNKNOWN`.

The vocabulary is descriptive metadata, not a truth ranking. The validator does not infer a type from text.

### 5.2 Edges

Every edge has unique `edge_id`, existing `from_node_id` and `to_node_id`, supported `edge_type`, supported `epistemic_type`, a list of `supporting_refs`, schema version, and context or scope. An optional `derivation_step_id` must resolve to a step in the same dossier.

Edge vocabulary:
`SUPPORTS, CONTRADICTS, QUALIFIES, DERIVED_FROM, REQUIRES_ASSUMPTION, ANALOGOUS_TO, PREDICTS, TESTED_BY, FALSIFIED_BY, BOUNDED_BY, REVIEWED_BY`.

Graph cycles are not universally forbidden: contradiction, review and temporal/semantic relationships can legitimately form cycles. The validator checks cycles only in the derivation dependency graph.

### 5.3 Derivation steps

Each step has a unique `step_id`, inference kind, ordered non-empty premise node IDs, output node ID, assumption references, and the declared procedure, version, transformation, preconditions, scope, validation owner/state, uncertainty propagation, expected invariants, known failure modes and required test.

Inference vocabulary:
`DEDUCTIVE, INDUCTIVE, ABDUCTIVE, ANALOGICAL, STATISTICAL, CAUSAL, HEURISTIC`.

Canonical routing constraints:
- DEDUCTIVE → AL-272-42;
- STATISTICAL → AL-272-40;
- CAUSAL → AL-272-38.

Other inference kinds still require an explicit validation owner, but AL-272-69 does not invent an owner where the architecture has not assigned one.

The derivation dependency graph is constructed by connecting a step to the step that produces each of its premise nodes. A cycle is rejected because a derivation cannot depend on its own downstream output. Cycle detection uses iterative Kahn topological elimination, not recursive traversal, so the graph budget does not become PHP call-stack depth. This rule does not apply to the wider explanatory graph.

### 5.4 Epistemic status preservation

- Persisted input nodes preserve the input's exact declared epistemic type.
- A task-local candidate cannot self-assert a validated result.
- `FORMAL_RESULT` requires a DEDUCTIVE step, AL-272-42, `VALIDATED_BY_OWNER` and a validation reference.
- `VALIDATED_RESULT, CAUSAL_RESULT, SYNTHESIS_RESULT, REPLICATION_RESULT, ANALYTICAL_RESULT` require explicit owner validation state and reference.
- A non-deductive step cannot claim formal proof.
- No generic numeric confidence score or universal epistemic rank is created. A pending owner review is represented as PENDING/REQUESTED without a fabricated review reference; once a review is marked RECEIVED, APPROVED, REJECTED or INCONCLUSIVE, an exact review ObjectRef is mandatory. An untested alternative may have an empty evidence_refs list while remaining explicitly marked UNTESTED; the validator must not invent supporting evidence.

## 6. Complete versus explicitly incomplete dossiers

A complete step is expected to declare procedure reference/version, transformation, preconditions, assumptions list, scope, required validation owner/state, uncertainty propagation, expected invariants, known failure modes and required test.

Missing derivation obligations are reported individually with JSON-like paths. They are not silently filled with defaults.

- If any obligation is missing, lifecycle must be `INCOMPLETE_CANDIDATE_STORED`.
- A safe incomplete candidate can be structurally valid and persistable as an explicitly incomplete candidate, subject to AL-272-68 and human governance.
- `GRAPH_VALIDATED_STRUCTURALLY` and `CANDIDATE_STORED` cannot be used when obligations are missing.
- `INCOMPLETE_CANDIDATE_STORED` with no missing obligations is inconsistent.
- `REJECTED_BEFORE_PERSISTENCE` and `SUPERSEDED_BY_NEW_DOSSIER_REVISION` are not persistence-admission states.
- `ACCEPTED, VERIFIED, CANONICAL, PROMOTED, EXECUTABLE` and unknown states are forbidden.

Invalid references, malformed graph identity, unknown vocabularies, hash-format errors, unsupported schema and resource-budget violations are hard failures, not incomplete warnings.

## 7. Resource safety

Default limits:
| Limit | Default | Absolute ceiling |
|---|---:|---:|
| Canonical payload bytes | 1 MiB | 8 MiB |
| Nesting depth | 48 | 96 |
| Total traversed values | 100,000 | 500,000 |
| Inputs | 2,500 | 10,000 |
| Nodes | 5,000 | 20,000 |
| Edges | 10,000 | 40,000 |
| Derivation steps | 2,500 | 10,000 |

The validator performs bounded traversal before canonical JSON serialization. It then measures the actual canonical byte length before returning a hash. The report distinguishes estimated preflight budget from exact canonical byte count. Invalid UTF-8, recursive PHP arrays, unsupported values, excessive nesting, oversized collections and payload overflow must fail closed.

The configured limits may be lowered or raised only up to the absolute ceilings. A caller cannot disable resource checks by supplying zero, null, an unknown limit or an excessive number.

## 8. Deterministic validation report

Report fields:
- `report_schema_version`, `validator_id`;
- `status`: `REJECTED | STRUCTURALLY_VALID | STRUCTURALLY_INCOMPLETE`;
- `valid`, `persistable`, `structurally_complete`;
- `scientific_validation=NOT_PERFORMED`;
- `canonical_promotion=NOT_PROMOTED`;
- `execution_authorization=NOT_AUTHORIZED`;
- `canonical_sha256` only when there are no hard violations and canonical serialization succeeds;
- metrics, effective limits, sorted `violations`, `unknown_fields`, and `incomplete_obligations`.

ObjectRef fields are checked for valid UTF-8. Procedure and owner-validation references represented as objects must themselves be exact ObjectRefs. Edge context/scope must be non-empty, and each supporting reference must be non-empty text or an exact ObjectRef.

Every issue has a stable code, path and human-readable explanation. Lists are sorted by path, code and message. The validator must never report success merely because it did not understand a field.

`valid` means the structural contract passed. `persistable` means the structure passed and lifecycle is not rejected or superseded. It does not bypass the AL-272-68 transaction gate, namespace provisioning, exact external ObjectRef resolution or human approval.

## 9. Algorithm

1. Validate caller-supplied limits against the supported names and absolute ceilings.
2. Reject a non-object envelope.
3. Check required and unknown top-level fields.
4. Perform bounded iterative traversal to enforce depth, total-value and estimated-byte budgets.
5. Check collection shape and per-collection counts.
6. Validate envelope scalar fields, schema version, hash algorithm and lifecycle vocabulary.
7. Build an exact ObjectRef index from inputs; validate IDs, hashes, epistemic types and roles.
8. Build the node index; validate unique identity, origin, exact input binding, hash/type preservation and scope declaration.
9. Validate assumption IDs and their epistemic type.
10. Build the derivation-step index; validate ordered premises, output nodes, inference vocabulary, specialist routing, assumption references and required obligations.
11. Build derivation dependencies and detect cycles.
12. Validate edge identity, endpoints, vocabulary, step references, supporting-ref list and context/scope.
13. Validate complete/incomplete lifecycle consistency.
14. If no hard violations remain, produce recursively key-sorted canonical JSON; reject serialization failure or actual byte overflow.
15. Calculate SHA-256 over the canonical envelope bytes.
16. Sort all report collections deterministically and return the report.

No step calls a model, performs statistical computation, executes a proof, queries a database, resolves external records or mutates state.

## 10. Failure and trust semantics

The validator report is a structural gate, not a certificate. It must not be interpreted as:
- evidence verification;
- source authenticity verification;
- owner review completion unless a separate owner contract has supplied and verified that record;
- logical proof;
- statistical significance or causal identification;
- analogy validity;
- novelty certification;
- successful experiment;
- permission to execute a plan, physical operation or code;
- authorization to promote canonical knowledge.

The caller must preserve the complete envelope and report. It must not rewrite the dossier to make it pass, drop unknown fields, replace missing refs with current refs or upgrade lifecycle state.

## 11. Implementation checkpoint — 2026-12-22

Source added:
- `AGI_php/src/Analysis/DerivedInsightDossierValidator.php`
- `AGI_php/tests/al272_69_derived_insight_dossier_validator.php`

The focused test source contains 67 authored assertions. The validator is source-added, but tests and PHP lint have NOT been run. EXP-193 scenarios are defined separately and remain NOT_STARTED. No schema migration, SQL table, Memory Core mutation, GitHub Actions run or CI invocation was performed.

The current implementation is a pure first validator. It does not yet resolve external ObjectRefs, validate owner review signatures, perform scientific checks or integrate a dossier assembly service. These are explicit non-goals, not implied capabilities.

## 12. Invariants

1. Validator has no database dependency.
2. Validator has no filesystem or network dependency.
3. Validator does not read the current clock.
4. Validator does not use randomness.
5. Validator does not call an LLM.
6. Validator does not mutate the input envelope.
7. Validator does not mutate Memory Core.
8. Validator does not create namespaces.
9. Validator does not create a canonical graph store.
10. Validator does not promote knowledge.
11. Supported schema version is explicit.
12. Required top-level fields are checked.
13. Unknown top-level fields are rejected.
14. Unknown node fields are rejected.
15. Unknown edge fields are rejected.
16. Unknown derivation-step fields are rejected.
17. Unknown ObjectRef fields are rejected.
18. ObjectRef owner is non-empty.
19. ObjectRef type is non-empty.
20. ObjectRef stable ID is non-empty.
21. ObjectRef revision is a positive integer.
22. Floating ObjectRefs are rejected.
23. Input content hash must be SHA-256 syntax.
24. Input epistemic type must be supported.
25. Input role must be explicit.
26. Duplicate exact ObjectRefs are rejected.
27. Each input is represented by a persisted node.
28. Node IDs are unique.
29. Node type is declared.
30. Node epistemic type is supported.
31. Node schema version is declared.
32. Node has exactly one origin.
33. Persisted node ObjectRef matches a dossier input.
34. Persisted node hash matches its input descriptor.
35. Persisted node epistemic type is preserved.
36. Task-local candidates are explicitly marked.
37. Task-local candidate cannot self-assert validated status.
38. Node scope is declared or UNKNOWN.
39. Edge IDs are unique.
40. Edge source endpoint exists.
41. Edge target endpoint exists.
42. Edge type is supported.
43. Edge epistemic type is supported.
44. Edge supporting references are represented as a list.
45. Edge derivation-step reference resolves.
46. Edge context or scope is declared.
47. Derivation-step IDs are unique.
48. Inference kind is supported.
49. Premise list is ordered and non-empty.
50. Every premise node exists.
51. Every output node exists.
52. Step assumptions are represented as a list.
53. Every step assumption resolves.
54. Procedure reference is required for completeness.
55. Procedure version is required for completeness.
56. Transformation is required for completeness.
57. Preconditions are required for completeness.
58. Scope is required for completeness.
59. Validation owner and state are required for completeness.
60. Uncertainty propagation is required for completeness.
61. Expected invariants are required for completeness.
62. Known failure modes are required for completeness.
63. Required test is required for completeness.
64. Deductive work routes to AL-272-42.
65. Statistical work routes to AL-272-40.
66. Causal work routes to AL-272-38.
67. Formal result requires deductive inference.
68. Formal result requires AL-272-42 validation reference.
69. Validated/specialist result requires owner validation reference.
70. Non-deductive inference cannot claim formal proof.
71. Derivation dependency cycles are rejected.
72. Wider explanatory graph cycles are not universally rejected.
73. Missing obligations are reported individually.
74. Incomplete obligations require explicit incomplete lifecycle.
75. Complete lifecycle cannot conceal missing obligations.
76. Incomplete lifecycle cannot be declared without missing obligations.
77. Rejected-before-persistence lifecycle cannot be admitted.
78. Superseded lifecycle cannot be admitted for persistence.
79. Accepted lifecycle is forbidden.
80. Canonical/promoted lifecycle is forbidden.
81. Executable lifecycle is forbidden.
82. Collection shape is validated.
83. Input count limit is enforced.
84. Node count limit is enforced.
85. Edge count limit is enforced.
86. Derivation-step count limit is enforced.
87. Nesting depth limit is enforced.
88. Total value traversal limit is enforced.
89. Estimated payload limit is enforced before serialization.
90. Actual canonical byte limit is enforced.
91. Invalid UTF-8 is rejected.
92. Recursive arrays are bounded and rejected.
93. Unsupported PHP values are rejected.
94. Caller cannot set zero or unbounded limits.
95. Absolute resource ceilings cannot be exceeded.
96. Canonical associative keys are recursively sorted.
97. List order is preserved.
98. Canonical hash is SHA-256.
99. Canonical hash is absent on hard validation failure.
100. Issue order is deterministic.
101. Issue paths identify the failing envelope location.
102. Unknown fields are separately reported.
103. Structural validity is distinct from scientific validity.
104. Persistability is distinct from scientific validity.
105. Canonical promotion remains NOT_PROMOTED.
106. Execution authorization remains NOT_AUTHORIZED.
107. No owner review is inferred from a missing record.
108. No external ObjectRef existence is inferred from syntactic validity.
109. No external content hash match is inferred from syntactic validity.
110. AL-272-68 remains the atomic persistence boundary.
111. The complete envelope is not rewritten by the validator.
112. Unknown fields are not silently discarded.
113. No migration is introduced.
114. No duplicate repository is introduced.
115. No parallel canonical knowledge store is introduced.
116. Test and runtime status are reported honestly.
117. ObjectRef text fields must be valid UTF-8.
118. Procedure ObjectRef values must pin an exact revision.
119. Owner-validation references must pin an exact revision.
120. Edge context or scope cannot be an empty placeholder.
121. Derivation-cycle detection is iterative and does not recurse over graph depth.
122. All alternative producers of a premise node participate in cycle detection.
123. Invalid node ObjectRefs are not re-canonicalized during input coverage checks.
124. Knowledge snapshot identity is non-empty.
125. Knowledge snapshot revision is exact and positive.
126. Knowledge snapshot content hash uses SHA-256 syntax.
127. Unknown knowledge snapshot fields are rejected.
128. Alternative, residual, prediction, falsifier and limitation records have typed unique identities.
129. Owner review references pin exact revisions.
130. Assumptions declare ASSUMPTION epistemic type explicitly.
131. Pending owner reviews do not require a fabricated review reference.
132. Completed owner reviews require an exact review reference.
133. Untested alternatives may carry an empty evidence-reference list without invented support.

## 13. Next steps

1. Review the validator source against this contract.
2. Execute focused PHP lint and the 45-assertion test harness in an environment with PHP 8.1+.
3. Fix any runtime/syntax discrepancies without invoking CI after partial steps.
4. Expand EXP-193 fixture coverage and record observed outcomes.
5. Integrate the validator as a mandatory precondition to AL-272-68 persistence only after the pure validator and tests are verified.
6. Then implement the separate DID assembly service. Do not mix owner resolution, scientific reasoning, validation, persistence and promotion into one class.
