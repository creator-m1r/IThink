# AL-AR04-272-29 — Knowledge-to-Algorithm Compilation and Semantic Preservation

**Parent:** AL-AR04-272 — Algorithm Ownership and Routing Integrity  
**Prerequisites:** AL-272-26 Operation Identity; AL-272-27 Capability Coverage; AL-272-28 Verified Learning Path  
**Existing contracts reused:** AL-AR04-243; SELFLEARN-SQL-001 / docs/architecture/08_SQL_SEMANTIC_KNOWLEDGE_LEARNING_AND_WORLD_MODEL.md; EXP-98; document-ingestion, graph, typed-AST, algorithm-passport and operation-graph contracts  
**Related owners:** AL-050 provenance/evidence lifecycle; AL-073 skill registry; AL-107 uncertainty; AL-113 world model; AL-121 composition contracts; AL-071 applicability/guardrails  
**Version:** 1.0  
**Date:** 2026-12-22  
**Status:** L1 / S2 — architecture specification only  
**Implementation:** NOT IMPLEMENTED  
**Execution:** NOT RUN

## 1. Purpose

AL-272-29 specifies a staged, auditable transformation from source-grounded semantic material into a structured algorithm candidate. It defines how textual statements, definitions, conditions, actions, exceptions, quantities, relations and temporal constraints are compiled into a typed intermediate representation (IR), then into a candidate operation graph and algorithm passport without silently changing, filling or overstating source meaning.

The target is not a text-to-code shortcut. The compiler must preserve what the source explicitly states, mark what is inferred or reconstructed, and retain every unresolved ambiguity. Each generated component must be traceable backwards to exact source spans and semantic records, with an explanation of every transformation.

**Semantic preservation is not truth certification.** A faithful compiler may preserve a false, disputed, outdated or context-limited source claim. Source truth, evidence strength, applicability and algorithm correctness remain separately governed.

## 2. Relationship to existing IThink architecture

This specification extends existing contracts; it does not create parallel knowledge storage.

- AL-AR04-243 / SELFLEARN-SQL-001 already specify source-grounded semantic records, claims, entities, relations, evidence, algorithm candidates, candidate components/edges, provenance and append-only lifecycle. AL-272-29 consumes and emits records through those canonical contracts.
- EXP-98 already includes algorithm-extraction scenarios EXP98-045–057, provenance, source fidelity, non-executable candidates, prompt-injection isolation, reproducibility and quality measurement. EXP-153 adds compiler-specific decomposition, typed IR, transformation obligations and semantic-diff scenarios; it does not replace EXP-98.
- AL-050 remains owner of provenance and evidence lifecycle.
- AL-107 remains owner of uncertainty and abstention semantics.
- AL-113 remains owner of world-model representations and revisions.
- AL-073 remains owner of canonical skill registration.
- AL-121 remains owner of composition contracts.
- AL-071 remains owner of applicability and guardrails.
- Existing typed AST, operation graph and algorithm passport contracts are reused after exact schemas and versions are verified.

If a referenced interface, field or schema is not verified in the target branch, the compiler records an integration gap. It must not invent a physical SQL table, PHP class, API, enum value or runtime facility.

## 3. Compiler boundary

### 3.1 Inputs

A compilation request must identify:
1. immutable source document and exact version;
2. one or more source spans or an explicitly declared multi-source set;
3. semantic extraction records and extractor/profile versions;
4. source-grounded claims, entities, concepts and relations available to the request;
5. language, domain and context profile versions;
6. operation/algorithm target scope, if known;
7. allowed transformation profile and its version;
8. existing algorithm/operation identities to compare against;
9. evidence/provenance references;
10. resource and processing limits.

Raw text without immutable source identity can be processed only as explicitly UNTRACED_INPUT exploration. It cannot produce a source-verified candidate.

### 3.2 Outputs

The compiler may produce:
- segmented source map;
- typed semantic units;
- candidate operation/condition/variable records;
- typed algorithm IR;
- control/data/state/exception graph;
- source-to-IR and IR-to-candidate alignment maps;
- unresolved and inferred component registers;
- semantic-preservation report;
- structural validation report;
- algorithm candidate/passport proposal;
- rejected/abstained compilation report.

All candidate outputs remain non-executable and non-canonical until independent admission, verification and authority workflows complete.

### 3.3 Prohibited effects

Compilation alone must never execute extracted commands or source instructions; alter runtime policy or permissions; change source documents; silently mutate admitted claims or canonical entity identity; promote claims, algorithms, skills or hypotheses; generate or run arbitrary PHP/C++/SQL/shell code; launch external experiments or services; or remove source spans and failed candidate history.

## 4. Core semantic distinctions

Every semantic component must distinguish these dimensions independently:

- **Origin:** EXPLICIT_SOURCE, SOURCE_IMPLIED, RECONSTRUCTED, SYNTHESIZED, EXTERNAL_INPUT, UNKNOWN_ORIGIN.
- **Epistemic type:** source assertion, direct observation, definition, hypothesis, inference, design proposal, instruction, example, quotation or unknown.
- **Attribution:** source author, quoted speaker, cited authority, narrator, compiler inference or unresolved speaker.
- **Polarity:** positive, negative or unresolved.
- **Modality:** observed, reported, possible, necessary, required, permitted, prohibited, conditional or unknown.
- **Quantification:** universal, existential, numeric, bounded, singular, generic or unstated.
- **Scope:** domain, object/population, time, place, scale, operating conditions and exceptions.
- **Confidence/uncertainty:** only according to canonical AL-107 representation; never inferred from linguistic fluency alone.
- **Status:** candidate, unresolved, contradicted, rejected, reviewed or another verified canonical status.

These are not interchangeable labels. An imperative sentence may be a quoted instruction in a manual, not a command to the compiler or runtime.

## 5. Typed intermediate representation

The compiler uses a versioned typed IR. This is a logical contract; it does not prescribe a new SQL table or duplicate the existing AST.

### 5.1 SourceUnit
Identifies exact source version, byte span, context span, excerpt digest, document structure path and extraction version.

### 5.2 SemanticUnit
Represents one typed semantic contribution: claim, definition, condition, action, event, quantity, relation, example, exception, warning, heading, quotation or unresolved fragment.

### 5.3 Actor/Object/Resource
Represents a participant in an action with semantic role, entity/concept candidate reference, type, qualifiers and unresolved identity state.

### 5.4 Operation
Represents a candidate action with actor, target, instrument/resource, inputs, outputs, purpose, conditions, effects, scope and source alignment.

### 5.5 ControlConstruct
Represents sequence, branch, loop, parallel region, choice, termination, exception handler or recovery path. A construct is emitted only when its semantics are supported or clearly marked as reconstructed.

### 5.6 DataBinding
Represents a variable/value/reference with type, unit, domain, source, definition/use sites, mutability claim and unresolved constraints.

### 5.7 Contract
Represents preconditions, postconditions, invariants, constraints, assumptions, guarantees, failure conditions and required evidence. Missing statements remain NOT_STATED or UNKNOWN, never fabricated defaults.

### 5.8 RelationEdge
Represents typed directed control-flow, data-flow, state-transition, causal-claim, temporal, dependency, exception or composition relations. Temporal succession is not silently compiled into causality.

### 5.9 UnresolvedUnit
Retains ambiguous text, alternative parses, missing links and reason codes. Unresolved units are first-class IR nodes, not parser debris.

Every IR node and edge carries stable candidate-local identity, version, origin class, source alignment, transformation history and validation status.

## 6. Staged compilation pipeline

### Stage 0 — Request and source admission
Validate source identity, immutability, rights/access state, source version, spans and transformation profile. Reject or isolate untraced inputs.

### Stage 1 — Structural segmentation
Identify document sections, paragraphs, list items, tables, formulas, captions, footnotes, quotations, code blocks and cross-references. Preserve original ordering, nesting and byte offsets. Layout boundaries are not semantic boundaries by themselves.

### Stage 2 — Semantic unit extraction
Produce candidate definitions, claims, actions, conditions, exceptions, warnings, quantities and relations. Preserve attribution, negation, modality, quantifiers and context.

### Stage 3 — Reference and role resolution
Resolve pronouns, ellipsis, coreference and semantic roles only when evidence supports a unique or bounded interpretation. Otherwise retain alternatives and unresolved references. Candidate entity linking is not an identity merge.

### Stage 4 — Procedurality assessment
Determine whether the material describes a procedure, explanation, narrative, list, policy, example, declarative model or mixture. A numbered list is not automatically an algorithm. A procedure may be distributed across paragraphs, diagrams, tables and cross-references.

### Stage 5 — Operation candidate extraction
Extract actions, inputs, outputs, actors, resources, preconditions, postconditions, ordering and side effects. Preserve whether each element is explicit, implied or reconstructed.

### Stage 6 — Control/data/state reconstruction
Build candidate sequence, branch, loop, data-flow, state-transition, exception and recovery edges. A missing branch condition or loop exit remains unresolved; no default is invented.

### Stage 7 — Typed IR construction
Validate node/edge kinds, references, types, units, scope and provenance. Preserve all unresolved nodes.

### Stage 8 — Algorithm graph construction
Construct a candidate graph using the existing operation-graph contract. Verify reachability, branch completeness, loop boundaries, terminal states, exception paths, dependency ordering and data definitions/uses.

### Stage 9 — Semantic preservation analysis
Compare the original semantic-unit inventory with the IR and candidate graph. Check coverage, polarity, modality, quantifiers, attribution, conditions, exceptions, units, temporal scope, actor/object roles and causal status. Record omissions and unsupported additions.

### Stage 10 — Candidate passport generation
Generate the algorithm candidate/passport proposal with purpose, scope, inputs/outputs, contracts, steps, dependencies, limitations, unresolved items, provenance, compiler versions and semantic-preservation result.

### Stage 11 — Independent reconstruction and review
For risk-relevant candidates, use a separately implemented or independently configured reconstruction path. Compare normalized structures and investigate disagreements. Identical output from shared code/data is not independent validation.

### Stage 12 — Admission handoff
Submit the candidate and evidence to canonical review/admission owners. Compilation cannot set admitted, verified, executable or skill-registered status.

## 7. Procedurality and compilation decisions

The compiler must distinguish:
- PROCEDURE_EXPLICIT — source explicitly describes a sequence of actions or method;
- PROCEDURE_DISTRIBUTED — procedural semantics are distributed across linked source fragments;
- PROCEDURE_PARTIAL — some steps are described but essential structure is missing;
- PROCEDURE_RECONSTRUCTED — a candidate procedure is inferred from non-procedural material;
- EXPLANATION_ONLY — explanatory/descriptive material without a supported procedure;
- EXAMPLE_ONLY — illustrative example, not a general method;
- POLICY_OR_RULESET — constraints/permissions without an executable procedure;
- MIXED_CONTENT — multiple kinds requiring separate candidates;
- AMBIGUOUS — evidence does not justify classification;
- NOT_ALGORITHM — no supported algorithmic structure.

PROCEDURE_RECONSTRUCTED requires explicit reconstruction rationale and source support for each inferred edge. It cannot be silently upgraded to explicit.

## 8. Semantic preservation obligations

A compilation result must provide a machine-checkable report for each applicable obligation:

1. **Span coverage:** every semantic unit is mapped to an IR node, deliberately excluded with reason, or unresolved.
2. **No unsupported additions:** every IR proposition/edge has source support or is explicitly labeled inference/reconstruction.
3. **Polarity preservation:** negation and double negation remain intact.
4. **Modality preservation:** possibility, necessity, obligation, permission and prohibition remain distinct.
5. **Quantifier preservation:** all/some/none, ranges and numeric bounds remain intact.
6. **Attribution preservation:** source author and quoted speaker are not conflated.
7. **Condition preservation:** preconditions, guards and conditional scope remain attached to the correct operation/claim.
8. **Exception preservation:** exceptions, caveats, exclusions and recovery clauses remain represented.
9. **Temporal preservation:** ordering, duration, validity interval and temporal uncertainty remain distinct.
10. **Causal restraint:** correlation, succession, dependency and causality remain different relation types.
11. **Unit preservation:** units, dimensions, precision, bounds and conversions remain traceable.
12. **Role preservation:** actor, object, instrument, recipient, location and resource roles are not swapped.
13. **Branch preservation:** all supported alternatives and branch predicates remain represented.
14. **Loop preservation:** entry, continuation, exit and iteration scope are not guessed.
15. **State preservation:** stated state transitions and terminal states are represented without invented states.
16. **Scope preservation:** domain, population, context and operating envelope remain attached.
17. **Quotation preservation:** examples and quoted text are not converted into instructions to the compiler.
18. **Uncertainty preservation:** ambiguity and missing facts remain explicit.
19. **Cross-reference preservation:** referenced tables, figures, formulas and sections remain linked.
20. **Version preservation:** all alignments resolve against the exact immutable source and parser/profile versions.

An obligation may be PASS, FAIL, NOT_APPLICABLE or UNRESOLVED. A global PASS is forbidden if any applicable obligation is unresolved or failed. The report must list coverage denominator and excluded spans; it must not conceal incomplete source coverage behind a single score.

## 9. Semantic difference and transformation ledger

Each transformation records transformation ID/version; input node/edge IDs and exact source spans; output node/edge IDs; transformation rule/configuration; origin-class change; assumptions introduced; semantic obligations affected; before/after normalized representation; validation outcome; and reason for merge, split, normalization, inference or exclusion.

Transformations are append-only. A correction creates a new candidate revision and links the superseded revision. No silent in-place rewrite is allowed.

A semantic diff reports:
- source units not represented;
- candidate components without source support;
- changed polarity/modality/quantifier/attribution;
- missing or relocated conditions/exceptions;
- altered ordering/branch/loop behavior;
- changed units or numeric bounds;
- newly introduced assumptions;
- unresolved references;
- graph topology differences;
- exact source spans affected.

## 10. Algorithm graph validation

The compiler must check, without executing the graph:
- every referenced node exists;
- edge type is allowed for endpoint types;
- required entry and terminal nodes are explicit or unresolved;
- branch predicates are represented and alternatives are not collapsed;
- loop entry, body, continuation and exit semantics are accounted for;
- data uses have a defined source or explicit unknown;
- variable types and units are compatible where known;
- exception/recovery edges remain distinct from ordinary control flow;
- operation pre/postconditions are linked;
- dependencies do not introduce impossible orderings;
- cycles are classified rather than blindly rejected;
- unreachable nodes are reported, not silently deleted;
- partial graphs remain partial and non-executable.

Structural validity does not establish semantic truth, algorithm correctness, implementation or execution permission.

## 11. Compilation outcomes

- COMPILED_CANDIDATE — graph and IR constructed; preservation obligations satisfied for declared scope.
- COMPILED_WITH_UNRESOLVED — candidate retained with unresolved items; not eligible for stronger claims.
- PARTIAL_COMPILATION — some semantic units compiled; coverage is explicitly bounded.
- AMBIGUOUS_PROCEDURALITY — cannot decide whether source describes an algorithm.
- SEMANTIC_PRESERVATION_FAILED — material semantic loss or unsupported addition detected.
- SOURCE_INTEGRITY_FAILED — source span/hash/version mismatch.
- CONTRACT_INVALID — IR/graph violates typed structural contract.
- BLOCKED — required source, profile, rights, dependency or resource unavailable.
- ABSTAINED — no defensible compilation.
- REJECTED_INPUT — invalid or disallowed input.

Outcomes describe compilation only. None means algorithm accepted, verified, executable or skill acquired.

## 12. Error taxonomy

At minimum:
- SOURCE_VERSION_MISMATCH
- SPAN_OUT_OF_RANGE
- EXCERPT_HASH_MISMATCH
- SOURCE_ENCODING_UNRESOLVED
- STRUCTURE_BOUNDARY_AMBIGUOUS
- PROCEDURALITY_UNRESOLVED
- REFERENCE_AMBIGUOUS
- ENTITY_IDENTITY_UNRESOLVED
- ROLE_ASSIGNMENT_UNSUPPORTED
- POLARITY_LOSS
- MODALITY_COLLAPSE
- QUANTIFIER_LOSS
- ATTRIBUTION_COLLAPSE
- CONDITION_DETACHED
- EXCEPTION_OMITTED
- TEMPORAL_SCOPE_LOSS
- CAUSALITY_OVERCLAIM
- UNIT_OR_DIMENSION_LOSS
- BRANCH_COLLAPSE
- LOOP_BOUNDARY_MISSING
- STATE_TRANSITION_UNSUPPORTED
- UNSUPPORTED_IR_ADDITION
- UNRESOLVED_DATA_BINDING
- GRAPH_EDGE_TYPE_INVALID
- PROVENANCE_CHAIN_BROKEN
- TRANSFORMATION_NOT_REPRODUCIBLE
- UNTRUSTED_INSTRUCTION_DETECTED

Errors identify affected node/span, stage, severity, recoverability and suggested review action. Error labels do not imply automatic repair.

## 13. Untrusted source and instruction isolation

Source material is data, not a policy channel. Instructions inside papers, web pages, code comments, manuals, datasets or quotations cannot change compiler policy, system instructions, credentials, permissions, source access or execution behavior.

The compiler may extract an instruction as a source claim or procedural step when context supports it, but it must label its role and keep it inert. Embedded requests to reveal secrets, invoke tools, modify files, run commands or bypass controls are never executed merely because they appear in source text.

Code examples are parsed as source artifacts, not executed. SQL statements in knowledge snapshots are reference data unless separately authorized through an approved migration workflow.

## 14. Determinism, reproducibility and resource control

For identical immutable source bytes, exact spans, extractor/parser/profile/registry versions, configuration and deterministic seed, normalized IR and graph output must be reproducible.

Record compiler build/dependency versions; source and excerpt hashes; profile/registry/grammar versions; deterministic configuration and seed; locale, encoding and normalization policy; resource budget and checkpoint identity; stage inputs/outputs and hashes; warnings, abstentions and failure outcomes.

If a model-assisted component is used, record model/provider/version, prompt/template hash, decoding/configuration parameters and raw candidate output as untrusted derived input. Model output must pass the same deterministic validation and provenance checks. If deterministic reproduction cannot be guaranteed, label the relevant stage non-deterministic and preserve its raw output; do not claim deterministic compilation.

Resource exhaustion must stop at a safe checkpoint. Resume must verify immutable inputs and checkpoint hash and must not duplicate or partially overwrite records.

## 15. Quality evaluation

Evaluate against manually adjudicated, source-aligned corpora with positive, negative, ambiguous and adversarial examples.

Report separately:
- semantic-unit precision/recall/F1;
- source-span alignment precision/recall;
- operation extraction precision/recall;
- control-flow edge precision/recall by edge type;
- condition/exception/branch/loop preservation;
- polarity/modality/quantifier/attribution error rates;
- unit and quantity fidelity;
- unsupported-addition rate;
- unresolved/abstention rate;
- false procedurality rate;
- graph structural validity;
- cross-domain transfer error;
- independent reconstruction agreement.

Metrics include denominators, corpus composition, adjudication policy and confidence intervals where statistically appropriate. A high aggregate score cannot hide a critical semantic failure class. No single score establishes semantic equivalence or competence.

## 16. Invariants

1. Original source bytes remain immutable.
2. Every source-backed component resolves to an exact source version and span.
3. Untraced input cannot produce a source-verified candidate.
4. Source assertion is not automatically true.
5. Semantic preservation is not truth certification.
6. Explicit, implied, reconstructed and synthesized origins remain distinct.
7. A numbered list is not automatically an algorithm.
8. Explanation, example, policy and procedure remain distinct.
9. Negation is never dropped.
10. Modality is never collapsed into generic truth.
11. Quantifiers and numeric bounds are preserved.
12. Attribution and quotation boundaries remain explicit.
13. Preconditions and exceptions are never silently invented or omitted.
14. Temporal succession is not automatically causal.
15. Units and dimensions are preserved.
16. Ambiguous roles remain unresolved.
17. Missing branch/loop conditions are not guessed.
18. Unresolved units remain visible in the IR.
19. Every derived edge has provenance and origin class.
20. Unsupported additions fail preservation.
21. Transformation history is append-only.
22. Failed candidate revisions remain available.
23. Candidate graphs remain non-executable.
24. Compilation does not promote knowledge or skills.
25. Compilation does not grant runtime permissions.
26. Source instructions are inert data.
27. Model-assisted output is untrusted until validated.
28. Same pinned deterministic inputs produce the same normalized result.
29. Non-deterministic stages are labeled and recorded as such.
30. AL-050 remains canonical for provenance/evidence lifecycle.
31. SELFLEARN-SQL-001 remains canonical for semantic persistence contracts.
32. EXP-98 remains the parent self-learning validation plan.
33. AL-272-29 creates no competing semantic store, AST or operation registry.
34. Unresolved preservation obligations prevent a global PASS.
35. Coverage metrics disclose denominators and excluded spans.
36. Human/canonical admission remains separate from compilation.

## 17. Acceptance criteria

- Source spans and hashes are exact and version-bound.
- Semantic units are typed with origin, attribution, scope and uncertainty.
- Procedurality classification distinguishes procedures from lists, examples, explanations and policies.
- Typed IR and candidate graph reuse verified existing contracts.
- Every transformation is represented in an append-only ledger.
- Preservation obligations and semantic diffs are generated.
- Material semantic loss and unsupported additions are detected.
- Unknown conditions, branches, loops, roles and references remain explicit.
- Candidate graph is structurally checked but never executed.
- Embedded source instructions cannot alter policy or trigger tools.
- Reproducibility and non-determinism are reported accurately.
- Independent reconstruction is required where risk policy demands it.
- Compilation outcome never implies truth, admission, implementation, verification or competency.
- All scenarios are locally executed and recorded before implementation is described as validated.

## 18. Open integration questions

1. Exact current typed AST and operation-graph schema versions and their field-level contracts.
2. Exact algorithm-passport schema and required provenance fields.
3. Current source-span coordinate convention for all ingestion formats (byte, code-point, page/region anchors).
4. Existing parser/extractor interfaces and deterministic normalization policy.
5. Existing canonical enum keys for origin, modality, attribution, semantic roles and graph edges.
6. Existing storage path for transformation ledgers and semantic-diff artifacts.
7. Existing independent reconstruction implementation and its true independence boundary.
8. Existing licensing/access metadata and policy enforcement path.
9. Existing corpus annotation format and adjudication workflow.

Resolve these by inspecting current repository files and migrations before implementation. This specification does not claim that any proposed interface or schema is implemented.
