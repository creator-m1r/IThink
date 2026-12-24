# AL-148 Extension Profile — Deterministic Semantic Normal Form and Canonicalization

**Profile ID:** AL148-SEM-NF-001  
**Status:** PROPOSED / OWNER_REVIEW_REQUIRED / L1 specification  
**Parent:** Existing AL-148 Unified Semantic Intermediate Representation and Verified Translation (experiment dossier 41); existing AL-148 hierarchical World Model architecture remains unchanged.  
**Primary canonicalization owner:** AL-148 existing semantic IR and verified transformation contract.  
**Cognitive meaning-construction owner:** AL-436.  
**Language interpretation owner:** AL-414.  
**Canonical concept/entity/typed-relation owner:** AL-055.  
**Representation portfolio, selection and switching owner:** AL-209.  
**Cross-representation identity/invariance assurance owner:** AL-513.  
**Related:** AL-073 unified cognitive runtime and constitution; AL-103 language grounding/shared reference; AL-113 World Model synchronization; AL-116 persistent entity correspondence; AL-120 typed binding and constraints; AL-148 IR; AL-055 ontology/versioned meaning; AL-209 representation selection; AL-414 contextual semantics; AL-436 meaning integration; AL-513 cross-representation assurance; AL-530 compositional contracts.

**Normative invariant:** \`ITHINK_NO_SIMPLIFICATION = TRUE\`.

> This is a subordinate extension profile of existing owners. It does not create a new AL stage, independent semantic authority, second ontology, second entity registry, second World Model, second memory store, new Cognitive Identity, or autonomous canonicalization agent.

## 1. Purpose

Define a deterministic, versioned and inspectable procedure for constructing a canonical semantic normal form from one or more interpretation candidates while preserving the exact distinctions that determine meaning.

The profile addresses five connected questions:

1. Under what declared conditions do different formulations express the same proposition, relation, event, definition, constraint or procedure?
2. Which transformations are safe normalizations, and which change the represented meaning?
3. How can semantically equivalent structures be compared without confusing lexical similarity, graph-shape similarity, identity, truth or task usefulness?
4. How can the system retain and expose every material difference, ambiguity, assumption, source span and information loss?
5. What can be reconstructed from a normal form, and what can only be recovered from retained original source material?

The target is not a single universal graph into which all knowledge is flattened. The target is a typed, profile-governed family of canonical semantic records that share a stable envelope and preserve specialized payloads.

A canonical form is canonical only relative to:
- a semantic profile and its exact version;
- a typed schema and its exact version;
- a context snapshot and its exact revision;
- canonical concept/entity/relation references available from their owners;
- a declared interpretation and equivalence scope;
- a fixed set of rewrite rules and their exact versions;
- a deterministic serialization profile.

Without these bindings, the result is an interpretation candidate, not a canonical normal form.

## 2. Architectural ownership and non-duplication

| Existing owner | Canonical responsibility | This profile consumes or constrains |
|---|---|---|
| AL-148 | Unified semantic IR, representation schemas, transform contracts, normalization/canonicalization, equivalence and verified translation | Extends the existing 260-step procedure and 74 invariants; defines semantic normal-form envelope, deterministic rewrite discipline and equality levels |
| AL-436 | Task-conditioned meaning integration, semantic composition, coherence, IntegratedSituationModel and operational understanding tests | Consumes normal forms as version-pinned inputs; composes them into task-scoped integration episodes; does not become a second canonicalizer |
| AL-414 | Natural-language contextual meaning, proposition construction, discourse, scope, pragmatic and epistemic interpretation | Produces source-grounded interpretation candidates and alternatives; does not decide canonical entity identity or universal equivalence |
| AL-055 | Canonical concepts, semantic entities, typed relations, ontology consistency, mappings and versioned meaning | Issues canonical IDs, typed vocabulary and scoped mapping receipts; this profile cannot mint or merge canonical concept/entity IDs |
| AL-209 | Representation portfolio, suitability, selection, switching and semantic-preserving representation transformation | Selects a task-suitable representation using AL-148 transform/preservation receipts; it does not define the canonical meaning |
| AL-513 | Cross-representation correspondence, identity distinctions, invariant/loss profiles and scoped correspondence decisions | Assures declared correspondence/equivalence claims; it does not canonicalize or promote identity |
| AL-073 / unified constitution | One Cognitive Identity, shared Working State, unified cognitive loop and memory governance | All steps remain functions of the same cognitive identity and shared state |
| AL-113 / World Model owners | Canonical world-state and temporal synchronization | Receives owner-routed, evidence-backed deltas; no direct World Model mutation here |

### 2.1 Exact boundary

- AL-414 interprets linguistic evidence into one or more proposition/meaning candidates.
- AL-055 resolves canonical concept, entity, sense and relation references under its own ontology and identity governance.
- AL-148 canonicalizes a typed semantic representation under a pinned profile and checks transformations.
- AL-513 decides whether a particular cross-representation correspondence/equivalence claim is supported within its declared scope.
- AL-209 chooses which representation is suitable for a task and when to switch.
- AL-436 composes canonical-owner outputs into a coherent, task-scoped integrated understanding and tests that understanding.

A component may call another owner's procedure but may not silently take over its authority. Similarity scores, embeddings, language-model votes, normalized hashes and deterministic serialization do not grant canonical identity or truth.

## 3. Core distinctions

The following terms are non-interchangeable:

1. **Source expression:** immutable original text, signal, image, structured record or other source artifact.
2. **Interpretation candidate:** a versioned, evidence-linked possible interpretation of source material.
3. **Semantic structure:** typed representation of proposition, event, state, relation, concept definition, constraint, mathematical object, algorithm or other semantic object.
4. **Canonical semantic record:** an owner-governed, versioned semantic record or reference to one; not a new identity registry.
5. **Normal form candidate:** deterministic normalized serialization of a semantic structure under a named profile; it may remain unresolved or unapproved.
6. **Accepted normal form:** a normal form whose schema, provenance, scope and required owner receipts satisfy the applicable admission contract.
7. **Canonical entity/concept identity:** identity assigned only by AL-055 or the relevant canonical owner.
8. **Representation identity:** identity of a particular serialized, graph, symbolic, mathematical, linguistic or executable artifact.
9. **Referent identity:** whether two expressions/representations refer to the same entity/event, determined through the appropriate owner evidence.
10. **Structural equivalence:** equivalence of typed structures under a stated structural comparison.
11. **Alpha-equivalence:** equivalence after capture-avoiding renaming of bound variables.
12. **Semantic equivalence:** equivalence under an explicit formal semantics, context and scope.
13. **Observational equivalence:** equivalence under a named observation model and observation set.
14. **Task adequacy:** suitability for a task; it is not an equivalence relation.
15. **Canonical serialization:** deterministic byte encoding of a specific normal form record; it does not prove semantic equivalence.
16. **Content fingerprint:** digest of a specific byte sequence or canonical payload; it is not an entity identifier or proof of truth.
17. **Reconstruction:** recovery of a specified target: source bytes, source structure, proposition content, semantic graph or task projection. These targets have different guarantees.
18. **Information loss:** source or representation detail that the target cannot recover under the declared transformation contract.

## 4. Canonical normal-form envelope

A normal-form record MUST contain, or reference through immutable owner records, all applicable fields below. A field may be NOT_APPLICABLE only with a reason; absence is not interpreted as not applicable.

### 4.1 Identity and version fields

- normalFormId: identity of this normal-form artifact, not the identity of the referent;
- normalFormRevision;
- semanticObjectRef: canonical owner reference where one exists, otherwise a candidate-local reference explicitly marked non-canonical;
- semanticObjectKind;
- representationId and representationVersion;
- schemaId and schemaVersion;
- semanticProfileId and semanticProfileVersion;
- canonicalizationProfileId and canonicalizationProfileVersion;
- rewriteRuleSetId and rewriteRuleSetVersion;
- serializerProfileId and serializerProfileVersion;
- parser/interpretation version references;
- ontology, vocabulary and unit-registry revisions;
- contextSnapshotRef and exact context revision;
- sourceSnapshotRef and source revision/digest.

### 4.2 Semantic payload fields

- typed root node and typed child nodes;
- predicate/operator identity and version;
- typed arguments, role bindings and variable bindings;
- polarity and negation scope;
- quantifier type, order, binding and scope;
- modality and deontic/epistemic status;
- tense, aspect, event/reference/speech time and temporal scope;
- spatial frame, units and coordinate references where applicable;
- conditions, exceptions, guards and side conditions;
- qualifiers, cardinality, numeric ranges and precision;
- attribution, speaker/source and commitment status;
- presuppositions, pragmatic function and discourse relations where relevant;
- causal, temporal, spatial, functional and part-whole relations as distinct typed relations;
- uncertainty, unknowns, alternatives and unresolved references;
- epistemic status and evidence references;
- applicability scope, domain and validity interval.

### 4.3 Lineage and verification fields

- exact source artifact references and source spans;
- original source text/image/binary references or immutable locators;
- interpretation candidate references and parse alternatives;
- canonical owner receipts and their exact revisions;
- transformation chain and each intermediate artifact reference;
- rewrite trace with rule ID, version, input node, output node and side-condition result;
- normalization proof/validation obligations and status;
- semantic preservation assessment and declared equivalence scope;
- information-loss profile;
- reconstruction obligations and achieved reconstruction level;
- canonical serialization bytes or immutable content reference;
- digest algorithm and digest value;
- deterministic replay inputs and environment declaration;
- unresolved obligations and explicit blockers;
- admission state and authority decision references.

## 5. Typed semantic object model

The common envelope MUST NOT flatten different semantic kinds into an untyped subject-predicate-object triple. Specialized payloads remain typed.

### 5.1 Proposition

A proposition structure includes predicate, argument list, semantic roles, polarity, operator tree, quantifier bindings, modality, tense/aspect, event time, attribution, presupposition, context, evidence, source spans and interpretation version.

### 5.2 Event and state

An event/state structure includes event or state type, participants and roles, temporal extent, spatial extent, state transitions, conditions, initiating/terminating relations, factuality, observation/inference status, source lineage and uncertainty. Event identity is not inferred from matching event labels.

### 5.3 Relation

A relation structure includes relation type, direction, arity, argument positions, domain/range constraints, qualifiers, context, temporal validity, modality, evidence and owner vocabulary reference. Inverse relations are not substituted unless the vocabulary explicitly defines the inverse mapping.

### 5.4 Concept and definition

A concept definition includes AL-055 concept/sense reference, language-specific terms, definition branch, domain, scope, necessary/sufficient conditions where specified, examples, counterexamples, exclusions, relations, provenance and version. A label is not a definition; lexical synonymy is not concept identity.

### 5.5 Mathematical and quantitative object

A mathematical object includes symbol bindings, type, domain, units/dimensions, exactness/precision, assumptions, boundary conditions, quantifier scope and formal semantics. Exact rational/integer values must not silently become rounded floating-point values.

### 5.6 Constraint and requirement

A constraint/requirement includes modality, actor, action, object, preconditions, postconditions, scope, applicability, exceptions, numeric/temporal bounds, logical dependencies, evidence obligations and parent/child decomposition. This profile consumes the AL083 requirement interpretation output; it does not create a second requirement registry.

### 5.7 Algorithm and executable object

An algorithmic object includes typed operations, control flow, data flow, state transitions, pre/postconditions, effects, exceptions, termination obligations, memory model, observable behavior, source maps and execution authorization. Semantic equivalence of code requires the AL-148 transform/observation contracts and is not inferred from matching output on one example.

## 6. Semantic profiles and context

A normal form MUST declare the semantics under which it is interpreted.

A semantic profile defines:
- object kinds and permitted node types;
- predicate/operator signatures and arity;
- type and role constraints;
- logical semantics, including treatment of UNKNOWN;
- quantifier and variable-binding rules;
- modality and attribution semantics;
- temporal and spatial interpretation;
- numeric/unit semantics;
- contextual dependencies;
- permitted rewrite rules and side conditions;
- equivalence relations and observation model;
- unsupported constructs and required failure behavior.

Context is not an informal comment. It is a versioned dependency that can change truth conditions or interpretation. It may include speaker, addressee, task, domain, language, locale, time zone, calendar, geography, participant set, discourse history, world-model snapshot, ontology version, active assumptions and validity interval.

Two structures MUST NOT be declared equivalent merely because their payloads match if their context snapshots or semantic profiles differ in a meaning-relevant way. Context can be excluded only by an explicit, justified profile rule.

## 7. Canonicalization classes

The canonicalizer MUST classify each operation before applying it.

### 7.1 Safe representational normalization

Examples, subject to declared schema semantics:
- deterministic serialization of maps/records;
- stable ordering of fields where field order is semantically irrelevant;
- Unicode normalization only where the profile declares the normalization form and preserves original bytes;
- whitespace/indentation normalization in a syntax layer that does not alter tokenization or quoted literals;
- alpha-renaming of bound variables with capture avoidance;
- canonical ordering of set-valued arguments when the relation/operator declares them unordered;
- normalization of equivalent unit expressions using exact conversion factors and retained source units;
- normalization of aliases to canonical IDs only with exact AL-055 mapping receipts.

### 7.2 Semantics-preserving structural rewrite

A rewrite is allowed only when:
- the rewrite rule is registered and version-pinned;
- its source and target node types are declared;
- preconditions and side conditions are checked;
- its semantic preservation claim has a defined scope;
- its result remains traceable to exact source and input nodes;
- all applicable owner receipts are available;
- the rewrite does not collapse an unresolved alternative.

Examples:
- active/passive voice transformation when role bindings and argument identity are preserved;
- commutative operand ordering when the operator's formal semantics are commutative;
- associative regrouping when the operator is associative under the declared semantics and no scope/evaluation-order effect is lost;
- exact unit conversion with dimensions and source unit retained;
- canonical variable naming under alpha-equivalence.

### 7.3 Lossy or meaning-changing transformation

Examples:
- removing qualifiers, exceptions, conditions or presuppositions;
- changing universal quantification to existential or vice versa;
- changing negation scope;
- replacing MAY with MUST, MUST with SHOULD or other modality changes;
- converting a range to a point estimate;
- rounding or dropping units;
- flattening n-ary relations into ambiguous binary edges;
- replacing causal relations with temporal succession;
- collapsing source-attributed belief into author assertion;
- replacing a set of alternatives with a single selected interpretation without discriminating evidence;
- dropping context, temporal validity or uncertainty.

These operations MUST be rejected as canonicalization rewrites or explicitly represented as lossy transformations with a LossProfile and owner-approved scope. A lossy output is not equivalent to its source merely because a downstream task can still use it.

## 8. Rewrite-system determinism

### 8.1 Rule record

Each rewrite rule MUST declare:
- stable rule ID and immutable version;
- source/target semantic profiles and node types;
- exact pattern and replacement;
- preconditions and side conditions;
- preserved properties and permitted variation;
- forbidden changes;
- rule priority or a partial-order relation when justified;
- termination argument or bounded rewrite budget;
- confluence/critical-pair analysis status where applicable;
- inverse rule or explicit non-invertibility;
- counterexample set;
- independent validation method;
- owner and approval status;
- deprecation and compatibility policy.

### 8.2 Deterministic execution

For a fixed input snapshot, semantic profile, schema, rewrite set, context, owner receipts and execution configuration, the canonicalizer MUST:
1. enumerate applicable rules deterministically;
2. resolve rule ordering only through declared rule priority/partial order;
3. apply a rewrite only after all side conditions pass;
4. record every before/after node and rule decision;
5. detect repeated states and rewrite cycles;
6. enforce explicit step/time/resource budgets;
7. preserve branches when critical pairs are non-confluent;
8. stop as INCOMPLETE when a budget is exhausted;
9. serialize the resulting candidate deterministically;
10. produce the same result under deterministic replay of the same frozen inputs.

If two applicable rules have unresolved precedence or produce materially different normal forms, the system MUST preserve alternatives and return NON_CONFLUENT or REVIEW_REQUIRED. It MUST NOT select the first rule based on incidental iteration order.

### 8.3 Termination and confluence

Termination may be established by a well-founded measure, a rule-specific proof, a finite-state bound or an explicit bounded procedure. A bounded procedure that stops at its limit is INCOMPLETE, not terminating in the mathematical sense.

Confluence is not assumed. For overlapping rewrite rules, critical pairs must be enumerated or explicitly marked unanalysed. If both rewrite paths cannot be shown to converge to an equivalent form, preserve both branches. A deterministic tie-breaker may make output repeatable, but it does not establish semantic correctness or confluence.

## 9. Equality and correspondence ladder

The system MUST name the exact relation it has established. These relations are not a single universal total order.

| Level | Relation | What it establishes | What it does not establish |
|---|---|---|---|
| E0 | Byte identity | Exact serialized bytes match | Meaning, identity or truth |
| E1 | Syntax-normalized identity | Same tokens/record after declared syntax normalization | Same parse or meaning |
| E2 | Typed structural equivalence | Same typed structure under a structural profile | Same denotation under all contexts |
| E3 | Alpha-equivalence | Same binding structure after capture-avoiding renaming | Equivalence of free variables or external references |
| E4 | Profile-scoped semantic equivalence | Equivalent denotation/truth conditions under exact semantic profile and context | Referent identity or real-world truth |
| E5 | Observation-scoped equivalence | Indistinguishable under a named observation model and observation set | Stronger unobserved equivalence |
| E6 | Task adequacy | Sufficient for a declared task contract | Semantic equivalence |

Referent identity is a separate AL-055/AL-116/AL-513 question. Two representations may be semantically equivalent but refer to different entities; one entity may have multiple non-equivalent representations.

A similarity score, vector distance, matching label, graph edit distance, shared digest or successful task outcome MUST NOT be promoted to E4/E5 without the required formal semantics and evidence.

## 10. Operator and scope preservation

Canonicalization MUST preserve the complete operator tree and variable binding structure.

At minimum, distinguish:
- AND, OR, XOR, IMPLIES, IFF;
- NOT and negative polarity;
- FOR_ALL, EXISTS, EXACTLY, AT_LEAST, AT_MOST;
- IF, ONLY_IF, IF_AND_ONLY_IF, UNLESS, EXCEPT;
- BEFORE, AFTER, DURING, OVERLAPS, STARTS, FINISHES, CONTAINS;
- CAUSES, ENABLES, PREVENTS, CORRELATES_WITH, PRECEDES;
- MAY, MUST, SHOULD, CAN, POSSIBLE, NECESSARY, PROHIBITED;
- ASSERTED, REPORTED, QUOTED, PRESUPPOSED, HYPOTHETICAL, INFERRED;
- comparison, measurement, aggregation and approximation operators.

Commutativity and associativity are properties of a typed operator under a named semantics profile, not formatting conveniences. For example, a conjunction of independent propositions may permit canonical operand ordering; an ordered sequence, subtraction, function composition, causal chain or effectful program may not.

Quantifier scope, variable binding, negation scope and modality scope are preserved as explicit tree structure. A parser that cannot decide scope produces multiple alternatives or UNKNOWN; it does not canonicalize by guessing.

## 11. Numeric, unit, temporal and spatial canonicalization

### 11.1 Numbers and quantities

- Preserve integer versus rational versus decimal versus floating-point semantics.
- Preserve exact source lexical form and original unit/precision.
- Normalize exact values only with exact conversion factors.
- Retain uncertainty, tolerance, significant figures, measurement method and calibration.
- Never round silently.
- Never treat a numeric string as a number without a typed parse receipt.
- Preserve intervals, open/closed bounds, inclusive/exclusive endpoints and dimensional constraints.
- Distinguish scalar value, vector, matrix, tensor, probability, frequency, ratio and count.

### 11.2 Time

- Preserve calendar, time zone, local wall-clock meaning, UTC instant, clock source, precision and uncertainty.
- A date without time is not silently assigned midnight.
- A duration is not an absolute timestamp.
- Recurrence rules are not expanded into finite event lists without an explicit horizon.
- BEFORE/AFTER and causal order remain distinct.
- Valid time, observation time, assertion time, event time and record time remain distinct.

### 11.3 Space and geometry

- Preserve coordinate reference system, axis order, handedness, units, origin, transform lineage, precision and uncertainty.
- Geometric similarity is not semantic or referent identity.
- Topological, geometric, functional and manufacturing equivalence remain distinct.
- A transform with rounding, simplification or tolerance must declare its loss and scope.

## 12. Context, attribution and epistemic semantics

Canonicalization preserves:
- who asserted or reported a proposition;
- whose belief or intention is represented;
- whether a statement is quoted, hypothetical, fictional, presupposed or asserted;
- whether a value is observed, measured, inferred, assumed or unknown;
- evidence and dependence lineage;
- temporal validity and context;
- uncertainty and calibration status;
- domain and applicability restrictions.

A first-person pronoun in a quotation remains attributed to the quoted speaker. A hypothetical proposition is not a world-state fact. A question containing a proposition does not automatically assert that proposition. A source's confidence wording is not converted into a numeric probability unless a valid mapping is declared.

## 13. Deterministic canonical serialization and digest separation

The serializer MUST define:
- character encoding;
- Unicode normalization policy;
- field ordering;
- object/map ordering;
- number serialization;
- string escaping;
- null/missing/empty semantics;
- array ordering semantics;
- timestamp and timezone encoding;
- binary/reference encoding;
- schema/profile version inclusion;
- deterministic handling of optional and extension fields.

Separate digests MUST be maintained for distinct objects:
1. raw source bytes/artifact digest;
2. source-span digest;
3. interpretation-candidate digest;
4. typed semantic payload digest;
5. canonical serialized normal-form digest;
6. transformation-receipt digest;
7. evidence/owner-receipt bundle digest.

A digest establishes integrity of the exact bytes under a named digest algorithm. It does not establish entity identity, semantic equivalence, authority, correctness, source authenticity or truth.

A canonical digest MUST include the semantic profile/schema/rewrite/serializer versions and exact context references that affect meaning. A digest over only the payload is insufficient when meaning depends on external vocabularies or context.

## 14. Reconstruction contract

Three reconstruction guarantees MUST be reported separately.

### R1 — Exact source reconstruction

Possible only when original source bytes or an immutable source reference remains available and accessible. The normal form alone cannot recreate exact punctuation, wording, layout, image pixels, acoustic signal or original serialization.

### R2 — Source-aligned structural reconstruction

Reconstructs the parse/semantic structure and its source-span alignment from the immutable source plus interpretation trace and pinned parser/resources. This may reproduce the same structure deterministically without reproducing the exact original parser execution environment unless that environment is retained.

### R3 — Proposition/semantic reconstruction

Produces a faithful semantic restatement from the normal form. It must preserve roles, polarity, operators, quantifier/modality scope, context, attribution, time, units, uncertainty and unresolved alternatives. Generated wording is a new paraphrase, not the original source.

A round-trip claim MUST name R1, R2 or R3. A system MUST NOT claim exact round-trip when only R3 is available. If source spans or source artifacts are missing, the corresponding reconstruction level is UNKNOWN or UNAVAILABLE.

## 15. Canonicalization algorithm — ordered procedure

The algorithm below is deterministic only under frozen inputs and pinned resources. It is a procedure of one Cognitive Identity; phases are not independent minds or competing agents.

### Phase 0 — Request and scope admission

1. Receive the requested canonicalization operation and its caller.
2. Identify the semantic object kind and requested output form.
3. Determine whether the caller asks for syntax normalization, typed structural normalization, semantic equivalence assessment, canonical serialization or task-specific projection.
4. Reject any request that conflates these operations without an explicit contract.
5. Resolve the intended equivalence level and target reconstruction level.
6. Record task, domain, risk and consequence of false equivalence.
7. Set hard constraints and prohibited transformations.
8. Determine the canonical owner for each referenced object.
9. Reject unauthorized mutation or canonical identity creation.
10. Freeze the request scope and create an immutable operation context.

### Phase 1 — Snapshot and lineage freeze

11. Resolve exact source artifacts, revisions and digests.
12. Resolve interpretation candidate IDs and parser versions.
13. Resolve semantic profile and schema revisions.
14. Resolve canonical concept/entity/relation IDs and AL-055 receipts.
15. Resolve context, World Model, temporal and domain snapshots.
16. Resolve rewrite rule set, serializer and unit/temporal registries.
17. Record unavailable, stale, revoked, inaccessible and conflicting inputs distinctly.
18. Establish a consistent snapshot or report CONFLICT/UNKNOWN.
19. Freeze the exact input manifest.
20. Verify all later reads use the frozen manifest.

### Phase 2 — Input validation and interpretation boundary

21. Validate the source and candidate structure without rewriting it.
22. Verify source span coverage and interpretation provenance.
23. Verify typed schema and version compatibility.
24. Preserve parser alternatives and unresolved references.
25. Verify the source's original language, encoding and locale.
26. Separate explicit source content from inferred and owner-interpreted content.
27. Distinguish asserted, quoted, reported, hypothetical, fictional, presupposed and unknown propositions.
28. Verify that every required external vocabulary has an owner and revision.
29. Retain unsupported fields as explicit extension/gap records.
30. Stop if a critical semantic field is missing or its source lineage is broken.

### Phase 3 — Typed semantic graph construction

31. Build typed nodes for semantic objects and their components.
32. Build typed edges/relations with direction, arity and argument position.
33. Represent n-ary relations using explicit argument structures.
34. Preserve variable and binder nodes.
35. Preserve operator AST and scope-bearing relations.
36. Preserve role bindings and entity/concept references.
37. Preserve context, time, modality, attribution and epistemic state.
38. Preserve numeric values, units, ranges, tolerances and uncertainty.
39. Preserve causal, temporal, spatial, functional and part-whole relation types separately.
40. Validate domain/range, type, arity, cardinality and profile constraints.

### Phase 4 — Canonical reference resolution

41. Submit unresolved term/sense/concept candidates to AL-055.
42. Consume only version-pinned canonical owner receipts.
43. Resolve entity correspondence through AL-116/AL-513 where relevant.
44. Preserve lexical aliases and multilingual labels as labels, not identity keys.
45. Distinguish exact synonym, contextual synonym, broader, narrower, related, disjoint and unresolved mappings.
46. Require mapping direction, domain, scope, temporal validity and provenance.
47. Preserve multiple senses when the context does not discriminate.
48. Do not merge concepts because of equal names, embeddings or hashes.
49. Retain candidate-local references where no canonical owner decision exists.
50. Mark canonical reference resolution PARTIAL when any required mapping remains unresolved.

### Phase 5 — Safe syntax normalization

51. Normalize only syntax elements declared non-semantic by the schema.
52. Preserve raw source bytes and original source text.
53. Apply Unicode normalization only under a declared profile and preserve original code-point sequence.
54. Normalize whitespace only outside quoted, code, formula and whitespace-sensitive regions.
55. Normalize serialization field order according to the schema.
56. Preserve order for lists, sequences, arguments, event timelines and effectful operations.
57. Canonicalize set-valued collections only when their semantics declare order irrelevant.
58. Record each syntax rewrite and source mapping.
59. Detect parser/tokenization changes that affect interpretation.
60. Emit a distinct syntax-normalized artifact without claiming semantic equivalence.

### Phase 6 — Typed semantic normalization

61. Apply canonical vocabulary IDs only from owner-approved mappings.
62. Normalize relation direction only through explicit inverse-relation definitions.
63. Normalize active/passive voice through role-preserving mappings.
64. Normalize bound variables using capture-avoiding alpha-renaming.
65. Preserve free variables and external references exactly.
66. Normalize commutative operands only for operators formally declared commutative.
67. Normalize associative grouping only when the semantics and side conditions permit it.
68. Preserve evaluation order, sequence, temporal order and causal order where observable.
69. Normalize exact units using dimensionally valid exact conversions.
70. Preserve approximation and rounding as explicit transformation loss.

### Phase 7 — Scope and operator normalization

71. Preserve complete negation and polarity scope.
72. Preserve quantifier order, binding and scope.
73. Preserve conditional antecedent/consequent roles.
74. Preserve ONLY_IF versus IF and necessary versus sufficient conditions.
75. Preserve UNLESS and EXCEPT semantics, including the scope of exceptions.
76. Preserve modality and deontic force.
77. Preserve tense, aspect, event time and temporal reference.
78. Preserve attribution and speaker commitment.
79. Preserve presupposition and pragmatic function where relevant.
80. Retain alternative scope trees when interpretation is ambiguous.

### Phase 8 — Numeric, temporal and spatial normalization

81. Normalize numbers only after typed numeric interpretation is verified.
82. Retain exact integer/rational/decimal semantics and floating-point model.
83. Validate units, dimensions and conversion factors.
84. Preserve measurement uncertainty, tolerances and significant figures.
85. Normalize temporal instants only with explicit timezone/calendar/clock semantics.
86. Keep durations, dates, instants, intervals and recurrence rules distinct.
87. Preserve coordinate reference frames and transform provenance.
88. Preserve geometry/topology/function as different equivalence dimensions.
89. Record every precision reduction or approximation.
90. Block normalization when units, frame or temporal semantics are incompatible.

### Phase 9 — Rewrite scheduling and execution

91. Enumerate applicable registered rewrite rules in stable rule-ID order.
92. Check source/target type compatibility.
93. Evaluate every precondition and side condition.
94. Resolve ordering only through declared rule priorities or partial-order dependencies.
95. Detect overlapping rule patterns and critical pairs.
96. Apply one permitted rewrite and record before/after nodes.
97. Recompute affected local invariants.
98. Detect cycles, repeated states and non-terminating rewrite sequences.
99. Preserve divergent branches when rules are non-confluent.
100. Stop as INCOMPLETE when rewrite budget or resource limits are exhausted.

### Phase 10 — Semantic equivalence and difference analysis

101. Select the declared equivalence relation and its formal semantics.
102. Compare type signatures and node/edge correspondences.
103. Compare canonical concept/entity references and owner receipts.
104. Compare roles, arguments and referents.
105. Compare polarity, negation and quantifier scope.
106. Compare modality, attribution and epistemic status.
107. Compare context, domain, time and applicability.
108. Compare units, dimensions, numeric ranges and uncertainty.
109. Compare causal, temporal, spatial, functional and part-whole relations.
110. Report every difference as preserved, permitted variation, omitted, changed, unknown or not applicable.

### Phase 11 — Confluence, termination and deterministic replay

111. Verify rule-set version and exact ordering configuration.
112. Verify termination evidence or explicit bounded execution status.
113. Verify confluence status for overlapping rules or preserve critical-pair branches.
114. Replay using the same frozen input and pinned resources.
115. Compare normal-form payloads and serialization bytes.
116. Identify nondeterministic dependencies, environment leakage or unstable ordering.
117. Return NON_DETERMINISTIC if identical frozen inputs produce different outputs.
118. Return NON_CONFLUENT when distinct rewrite paths produce unresolved different forms.
119. Return INCOMPLETE when budgets prevent closure.
120. Never turn repeatability into a semantic correctness claim.

### Phase 12 — Reconstruction and preservation verification

121. Verify source artifact availability for R1.
122. Verify source-span and parse-trace availability for R2.
123. Verify proposition structure completeness for R3.
124. Reconstruct the proposition/event/constraint from the normal form.
125. Compare reconstructed semantic structure with the pre-normalized interpretation.
126. Verify roles, polarity, operators, scope, context, attribution and epistemic status.
127. Verify source-to-normal-form and normal-form-to-source-span mappings.
128. Report non-recoverable information and loss profile.
129. Verify no source artifact was overwritten.
130. Report reconstruction levels independently.

### Phase 13 — Owner assurance and scoped decision

131. Send concept/entity mapping questions to AL-055.
132. Send meaning interpretation and context questions to AL-414.
133. Send integrated composition questions to AL-436.
134. Send representation suitability/switching questions to AL-209.
135. Send cross-representation correspondence/equivalence claims to AL-513.
136. Send formal transform/IR validation obligations to AL-148.
137. Require exact owner receipts and revisions; do not infer approval from a successful API response.
138. Preserve disagreement as CONFLICT/REVIEW_REQUIRED.
139. Produce a per-dimension decision, not an unexplained aggregate score.
140. Keep the candidate non-canonical until all required owner decisions are present.

### Phase 14 — Serialization and publication

141. Serialize with the pinned deterministic serializer profile.
142. Compute separate raw-source, semantic-payload, canonical-byte and receipt digests.
143. Bind schema, semantic profile, context and rewrite versions into the record.
144. Verify stable byte output under deterministic replay.
145. Persist only through the authorized owner-controlled storage interface.
146. Publish a read-only normal-form reference to AL-436 and other consumers.
147. Preserve source, alternatives, intermediate artifacts and transformation trace.
148. Mark derived caches and projections as non-canonical.
149. Record invalidation dependencies and revalidation triggers.
150. Return COMPLETE, PARTIAL, AMBIGUOUS, NON_CONFLUENT, CONFLICT, BLOCKED or UNKNOWN with explanations.

## 16. Required difference vectors

Every comparison MUST return a dimension vector. At minimum:

- identity/reference;
- lexical sense and canonical concept;
- predicate/operator;
- argument count and argument identity;
- semantic roles;
- relation type, direction and arity;
- polarity and negation scope;
- quantifier type, order, binding and scope;
- modality/deontic force;
- tense/aspect/event time;
- speaker/source attribution;
- presupposition and pragmatic function;
- domain/context/applicability;
- numeric value, unit, dimension, range and precision;
- temporal and spatial frame;
- causal/functional/part-whole structure;
- epistemic status and uncertainty;
- evidence and provenance;
- source coverage and reconstruction level;
- transformation loss;
- unresolved alternatives.

A single scalar similarity or equivalence score may be displayed as a non-authoritative diagnostic only if its construction, calibration and scope are declared. It cannot replace dimension results or override a critical mismatch.

## 17. Worked semantic discriminators

The following are acceptance fixtures, not a claim that the system has already passed them.

### 17.1 Active/passive voice

- “The operator opened the valve.”
- “The valve was opened by the operator.”

Potential equivalence requires the same operator and valve references, event identity or event-variable mapping, polarity, tense/aspect, modality, time and context. If agent identity is omitted in the passive formulation, it is not automatically inferred.

### 17.2 Necessary versus sufficient condition

- “The valve must not open unless pressure is low.”
- “The valve must open only when pressure is low.”

Both can encode a necessary condition on opening, depending on the declared deontic semantics. Neither entails that the valve must open whenever pressure is low.

- “The valve must open when pressure is low.”

This adds an obligation under the low-pressure condition and is not equivalent to the first two without further assumptions.

### 17.3 Quantifier scope

- “Every engineer did not inspect the machine.”
- “No engineer inspected the machine.”
- “Not every engineer inspected the machine.”

These do not share one canonical proposition. Preserve alternative scope parses where the first is ambiguous; distinguish universal negation from negated universal quantification.

### 17.4 Negation placement

- “The sensor did not report that the motor stopped.”
- “The sensor reported that the motor did not stop.”

The first negates the reporting event/proposition commitment; the second negates the motor-stopping proposition. They must produce different operator trees.

### 17.5 Causation versus temporal order

- “A occurred before B.”
- “A caused B.”

Temporal precedence does not entail causation. The relation types remain different and require different owner evidence.

### 17.6 Direction and inverse relation

- “The pump supplies the tank.”
- “The tank is supplied by the pump.”

A role-preserving voice transformation may be equivalent. It must not reverse the relation's semantic direction or treat the two strings as independent unrelated facts.

### 17.7 Cardinality

- “At least three components are installed.”
- “Exactly three components are installed.”
- “Three components are installed.”

The third may be underspecified depending on language/context; it cannot be normalized to EXACTLY_THREE without a licensed interpretation.

### 17.8 Units and precision

- “0.5 m” and “50 cm” may denote the same exact length under exact unit conversion.
- “0.50 m” may carry measurement precision not present in “0.5 m”.
- “about 0.5 m” includes approximation.
- “0.5” without a unit is not interchangeable with a length.

### 17.9 Attribution

- “Maria believes that the pump is defective.”
- “The pump is defective.”

The first asserts a belief attributed to Maria; it does not assert the embedded proposition as fact.

### 17.10 Task projection

A compact label such as “pump” may be adequate for a retrieval task but not semantically equivalent to a full description containing model, state, pressure rating, location and temporal validity. Task adequacy must not be reported as equivalence.

## 18. Failure and status model

The canonicalizer returns one primary status plus a set of dimension-specific statuses and blockers.

- COMPLETE: all required semantic, provenance, schema, deterministic replay and owner obligations for the declared scope are closed.
- PARTIAL: some dimensions are closed but required non-critical or explicitly scoped portions remain unavailable.
- AMBIGUOUS: multiple materially different interpretations remain.
- NON_CONFLUENT: permitted rewrite paths do not converge to one justified equivalence class.
- NON_DETERMINISTIC: frozen identical inputs produce different output bytes or structures.
- CONFLICT: owner records, contexts, semantic constraints or evidence conflict.
- BLOCKED: an authorization, required owner receipt, source, resource or critical obligation is missing.
- UNKNOWN: available evidence cannot determine the relevant status.
- STALE: one or more frozen dependencies changed after assessment.
- REVOKED: a relied-upon owner receipt or source authorization was revoked.
- NOT_APPLICABLE_WITH_REASON: the dimension genuinely does not apply within the declared scope.

Failure codes include:
- PROFILE_VERSION_MISSING;
- SCHEMA_VERSION_MISMATCH;
- CONTEXT_SNAPSHOT_MISMATCH;
- OWNER_RECEIPT_MISSING;
- CANONICAL_REFERENCE_UNRESOLVED;
- SOURCE_LINEAGE_GAP;
- OPERATOR_SCOPE_COLLAPSE;
- ROLE_BINDING_CHANGED;
- ATTRIBUTION_COLLAPSE;
- UNIT_OR_DIMENSION_MISMATCH;
- TEMPORAL_FRAME_MISMATCH;
- REWRITE_SIDE_CONDITION_FAILED;
- REWRITE_CYCLE_DETECTED;
- CRITICAL_PAIR_UNRESOLVED;
- NON_CONFLUENT_REWRITE_PATHS;
- REPLAY_OUTPUT_MISMATCH;
- LOSS_PROFILE_MISSING;
- RECONSTRUCTION_LEVEL_UNSUPPORTED;
- EQUIVALENCE_SCOPE_UNDECLARED;
- SEMANTIC_PROFILE_UNSUPPORTED;
- OWNER_AUTHORITY_UNRESOLVED;
- BUDGET_EXHAUSTED;
- SOURCE_OR_CONTEXT_STALE.

A failure does not authorize the system to delete the affected branch, invent a missing mapping or choose a more convenient interpretation.

## 19. Invalidation and change propagation

Any change to a meaning-relevant dependency invalidates the dependent normal form or its relevant claims:
- source bytes, source span or source revision;
- interpretation candidate or parse alternative;
- parser, grammar, lexicon, semantic profile or disambiguation resources;
- canonical concept/entity/relation mapping or ontology revision;
- context snapshot, domain, time, locale or applicability;
- schema, rewrite rule, rule priority, serializer or numeric/time/unit registry;
- transform implementation, proof/validation method or owner receipt;
- observation model or equivalence scope.

Invalidation is dependency-aware. Unaffected source records remain immutable. A new candidate revision is created; previous revisions remain reproducible. Compatibility reuse requires an explicit owner-approved compatibility receipt; a version number match or a successful parse is insufficient.

## 20. Governance and safety boundaries

1. No autonomous promotion of normal-form candidates into canonical ontology, memory, World Model, policy or executable algorithm.
2. No automatic concept/entity merge.
3. No self-approval of rewrite rules, semantic profiles, canonical owner mappings or equivalence claims.
4. No replacement of original source with a normalized form.
5. No hidden semantic mutation inside serialization or cache layers.
6. No conversion of UNKNOWN into FALSE, MISSING into EMPTY, NOT_OBSERVED into NONEXISTENT, or PARTIAL into COMPLETE.
7. No treating deterministic output as proof of semantic correctness.
8. No treating semantic equivalence as referent identity, truth or task adequacy.
9. No action authorization from canonicalization output.
10. One Cognitive Identity and one shared cognitive cycle remain in force.
11. Owner authority, approval and lifecycle remain with existing canonical owners.
12. No external service, model or plugin may be silently introduced as a required semantic authority.

## 21. Read-only projections

The profile defines read-only projections, not new authoritative stores:

1. NormalFormOverviewProjection.
2. SemanticNodeAndTypeProjection.
3. OperatorScopeTreeProjection.
4. RoleAndArgumentBindingProjection.
5. CanonicalReferenceResolutionProjection.
6. ContextAndApplicabilityProjection.
7. EpistemicAttributionProjection.
8. TemporalSpatialAndUnitProjection.
9. RewriteTraceProjection.
10. CriticalPairAndConfluenceProjection.
11. EquivalenceDimensionVectorProjection.
12. InformationLossProjection.
13. SourceAndTransformationLineageProjection.
14. ReconstructionCapabilityProjection.
15. InvalidationDependencyProjection.
16. OwnerReceiptAndAuthorityProjection.
17. DeterministicReplayProjection.
18. UnresolvedAlternativeProjection.

Every projection binds exact normal-form revision, source snapshot, semantic profile, schema, rewrite set and context revision. Projection generation does not mutate canonical records.

## 22. Invariants

- **INV-SNF-001:** The canonical normal form is profile-, schema-, context- and rewrite-version-specific.
- **INV-SNF-002:** The source artifact is immutable and never replaced by a normalized derivative.
- **INV-SNF-003:** Entity identity and representation identity are distinct.
- **INV-SNF-004:** Referent identity is not inferred from a semantic digest.
- **INV-SNF-005:** Canonical concept/entity IDs are issued only by their existing owners.
- **INV-SNF-006:** The common envelope does not flatten specialized semantic payloads into untyped triples.
- **INV-SNF-007:** Every node and relation has a declared type and semantic profile.
- **INV-SNF-008:** Every relation preserves direction, arity and argument positions.
- **INV-SNF-009:** N-ary relations retain explicit argument structure.
- **INV-SNF-010:** Every normalized node retains source and transformation lineage.
- **INV-SNF-011:** A normal form cannot omit unresolved parse alternatives.
- **INV-SNF-012:** Ambiguous scope remains multiple alternatives or UNKNOWN.
- **INV-SNF-013:** Negation scope is preserved exactly.
- **INV-SNF-014:** Quantifier type, order, binding and scope are preserved.
- **INV-SNF-015:** Modality and deontic force are preserved.
- **INV-SNF-016:** Tense, aspect, event time and temporal reference remain distinct.
- **INV-SNF-017:** Speaker attribution and epistemic status are preserved.
- **INV-SNF-018:** Assertion, quotation, report, hypothesis and inference are distinct.
- **INV-SNF-019:** Presupposition and pragmatic force are not silently discarded.
- **INV-SNF-020:** Causal, temporal, spatial, functional and part-whole relations remain distinct.
- **INV-SNF-021:** Operator commutativity is used only when declared by formal semantics.
- **INV-SNF-022:** Associative regrouping requires a declared semantics and side conditions.
- **INV-SNF-023:** Ordered sequences are never sorted as sets.
- **INV-SNF-024:** Variable renaming is capture-avoiding and applies only to bound variables.
- **INV-SNF-025:** Free variables and external references remain stable.
- **INV-SNF-026:** Numeric type and exactness are preserved.
- **INV-SNF-027:** Unit conversions are dimensionally valid and exact unless loss is declared.
- **INV-SNF-028:** Rounding and approximation are explicit loss events.
- **INV-SNF-029:** Temporal normalization preserves calendar, timezone, precision and clock semantics.
- **INV-SNF-030:** Spatial normalization preserves coordinate frames and transform lineage.
- **INV-SNF-031:** Context revisions that affect meaning invalidate dependent forms.
- **INV-SNF-032:** Rewrite rules are immutable and version-pinned.
- **INV-SNF-033:** Every rewrite checks preconditions and side conditions.
- **INV-SNF-034:** Rewrite ordering is explicit and deterministic.
- **INV-SNF-035:** Unresolved rule precedence does not fall back to incidental iteration order.
- **INV-SNF-036:** Rewrite cycles are detected and bounded.
- **INV-SNF-037:** Bounded execution exhaustion returns INCOMPLETE.
- **INV-SNF-038:** Confluence is not assumed.
- **INV-SNF-039:** Unresolved critical pairs preserve alternative branches.
- **INV-SNF-040:** Deterministic tie-breaking does not prove semantic correctness.
- **INV-SNF-041:** Canonical serialization is deterministic under frozen inputs and pinned versions.
- **INV-SNF-042:** Byte identity is not semantic equivalence.
- **INV-SNF-043:** Semantic equivalence is always scoped to a profile and context.
- **INV-SNF-044:** Observational equivalence is scoped to an observation model.
- **INV-SNF-045:** Task adequacy is not an equivalence relation.
- **INV-SNF-046:** Similarity, embedding distance and label match cannot establish E4/E5 equivalence.
- **INV-SNF-047:** A semantic digest is not a canonical entity identifier.
- **INV-SNF-048:** Digests for source, interpretation, semantic payload, serialization and receipts remain separate.
- **INV-SNF-049:** Reconstruction claims name R1, R2 or R3.
- **INV-SNF-050:** Exact source reconstruction requires retained original source bytes or immutable reference.
- **INV-SNF-051:** Generated paraphrase is not presented as original wording.
- **INV-SNF-052:** Loss profiles disclose every declared non-recoverable property.
- **INV-SNF-053:** Every equivalence decision has a dimension vector and counterexample route.
- **INV-SNF-054:** Owner receipts are exact, version-pinned and authority-qualified.
- **INV-SNF-055:** A missing owner receipt cannot be inferred from local model confidence.
- **INV-SNF-056:** Canonicalization never changes truth or epistemic status.
- **INV-SNF-057:** Conflicting semantic branches are not automatically merged.
- **INV-SNF-058:** A canonical form does not replace the original representation portfolio.
- **INV-SNF-059:** AL-209 owns task-specific representation selection and switching.
- **INV-SNF-060:** AL-513 owns cross-representation correspondence/invariance assurance.
- **INV-SNF-061:** AL-055 owns canonical concept/entity/typed-relation identity and ontology.
- **INV-SNF-062:** AL-414 owns natural-language contextual interpretation.
- **INV-SNF-063:** AL-436 owns task-conditioned integrated meaning and understanding tests.
- **INV-SNF-064:** AL-148 owns the existing IR and transformation/canonicalization contract.
- **INV-SNF-065:** The profile creates no second ontology, entity registry, World Model or memory.
- **INV-SNF-066:** All procedures remain within one Cognitive Identity and shared cognitive cycle.
- **INV-SNF-067:** Normal-form publication is read-only until the canonical owner admits it.
- **INV-SNF-068:** No canonicalization result authorizes execution or external action.
- **INV-SNF-069:** Source, schema, profile, context or rewrite drift invalidates dependent claims.
- **INV-SNF-070:** Specification maturity is not implementation, runtime validation or proof.

## 23. Acceptance criteria and validation boundary

The profile is suitable for owner review when:
- the canonicalization target and semantic profile are explicit;
- every input is snapshot-pinned;
- typed semantic nodes and operator scope are preserved;
- every canonical reference has a relevant owner receipt;
- every rewrite is versioned, deterministic and side-condition checked;
- non-confluent and ambiguous results remain explicit;
- equality level and observation model are declared;
- numeric, temporal, spatial, epistemic and contextual distinctions survive;
- reconstruction levels are separated;
- deterministic replay and source lineage are specified;
- all unresolved obligations remain visible;
- no owner boundary or single-Cognitive-Identity rule is violated.

No runtime canonicalizer, semantic parser, rewrite engine, serializer, equivalence prover, proof checker, identity resolver or persistence service is claimed by this document.

## 24. Maturity and non-claims

**Maturity:** L1 documentary specification / PROPOSED / OWNER_REVIEW_REQUIRED.

The profile does not claim:
- that all natural-language expressions can be assigned one unique formal interpretation;
- that one normal form captures every possible meaning independent of context;
- that different expressions with similar wording are equivalent;
- that every pair of semantic structures is decidable for equivalence;
- that a deterministic algorithm guarantees a correct interpretation;
- that canonicalization proves the original source is true;
- that an unavailable original source can be recreated exactly from a paraphrase;
- that a digest proves identity, authority or semantic correctness;
- that all rewrite systems are terminating or confluent;
- that runtime implementation or validation has occurred;
- that IThink has achieved AGI, consciousness or human-equivalent understanding.

**Relationship to AL-148:** This profile extends the existing AL-148 semantic IR and verified translation dossier. It does not create a new AL stage. The existing AL-148 procedure is extended from 260 to 320 steps and from 74 to 104 invariants by a subordinate section in the parent dossier. This profile supplies the detailed 150-step canonicalization contract, 70 invariants and 18 read-only projections; it does not replace or truncate the existing procedures.

**Relationship to the unified digital brain:** Canonicalization is one deterministic capability inside the shared cognitive architecture. It does not become a second mind, memory, ontology, semantic authority or autonomous executive process.
