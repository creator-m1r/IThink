# AL-AR04-599 — Unified Cognitive Formal Evidence Admission, Proof Provenance and Epistemic Claim Binding

**Identifier:** AL-AR04-599 / AL-599. **Parent:** AL-AR04-598 / PR #364 head. **Maturity:** L1 documentary architecture specification. **Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`. **Status:** specification only; no proof admission runtime, epistemic database migration or theorem prover is implemented by this stage.

## 1. Purpose

AL-599 specifies the controlled passage from a formal result produced by the existing reasoning/proof owner to a claim-specific evidence relation that the canonical epistemic owner can assess. The problem is not how to prove a theorem, how to translate natural language into logic, or how to maintain the general epistemic state. Those are existing responsibilities. The problem is how to ensure that a proof object, solver report, countermodel, model-checking result or formal verification certificate is bound to the exact theorem, exact formalization dossier, exact epistemic claim revision, exact assumptions and exact checker/toolchain that give the result its meaning.

A formally checked proof can establish a theorem relative to its formal statement, inference rules, axioms, definitions and assumptions. It does not by itself establish that the formal statement faithfully expresses the source claim, that empirical premises are true, that a model describes the physical world, that an implementation matches the verified model, or that a result is applicable to a changed configuration. AL-599 makes these boundaries explicit and auditable.

The stage is an admission and interoperability contract. It does not create a second proof engine, evidence graph, epistemic claim registry, contradiction manager, knowledge store, confidence calculator or approval authority.

## 2. Canonical ownership and non-duplication

| Existing owner | Canonical responsibility | AL-599 responsibility |
|---|---|---|
| AL-584 / 00I | Reasoning execution, theorem proving, SAT/SMT/model-checking execution, proof objects and checker results | Consume exact result artifacts and receipts; never re-run or replace the proof engine |
| AL-598 | Source-to-formalization fidelity, assumptions, model adequacy, preservation obligations and semantic-loss ledger | Bind the proof target to the exact AL-598 dossier and assurance state |
| AL-597 / 00G / 00R | Semantic interpretation and language/symbol representation | Verify lineage references only; do not reinterpret language |
| AL-435 | Unified epistemic self-model, claim identity/revisions, status, gaps, support/defeaters, confidence and claim-state transitions | Submit claim-specific evidence proposals; AL-435 alone retains epistemic-state authority |
| AL-050 | Evidence/provenance and durable knowledge consolidation lifecycle | Register proof artifacts through existing canonical evidence records; no shadow evidence graph |
| AL-588 | Governed candidate knowledge intake and promotion boundary | Submit formal lemmas/rules as candidates only; never promote |
| AL-041 | Scientific result interpretation, model adequacy, empirical conclusions and calibrated scientific claims | Supply formal result as one input; do not declare empirical conclusions |
| AL-521 | Contextual contradiction detection, conflict episodes and reconciliation | Send formal counterevidence as typed input; do not resolve conflicts |
| AL-113 / 00T-5 | Single shared World Model | Do not write world facts or canonical state |
| AL-512 / 00T-10 | Reality correspondence and grounding assurance | Require explicit grounding bridge for physical/empirical claims |
| AL-575 / AL-586 | Sole action authorization and execution governance | No result, proof, candidate or admission receipt authorizes action |

AL-599 owns only the **formal-evidence admission boundary**: artifact identity, result typing, exact claim binding, assumption/trust disclosure, support-relation typing, scope matching, dependency invalidation and owner-routed proposals.

## 3. Epistemic and formal distinctions

The following states are not synonyms and must remain separately inspectable:

1. **Artifact received** — bytes or an immutable artifact reference were obtained.
2. **Artifact integrity checked** — the digest and format match the captured artifact.
3. **Formal target identified** — the exact elaborated theorem/property is known.
4. **Proof object checked** — a declared checker accepted the proof object for that exact target under its declared environment.
5. **Solver status reported** — a solver returned SAT, UNSAT, UNKNOWN, timeout or another declared result for a pinned encoding.
6. **Formalization assurance established** — AL-598's source-to-model and semantic-preservation obligations meet the declared tier.
7. **Formal evidence linked to a claim** — the exact formal target has a typed, scoped relation to an exact AL-435 claim revision.
8. **Premises evidenced** — factual or environmental premises have their own evidence bindings and owners.
9. **Empirical/model correspondence validated** — the relevant AL-041/AL-512/AL-113 owners have supplied the required receipts.
10. **Epistemic status accepted** — AL-435 and other canonical owners have accepted the appropriate claim transition.
11. **Knowledge candidate promoted** — AL-588 has separately approved a governed candidate transition.

No earlier state implies a later state. A checked proof can remain only a formal result. An accepted evidence relation does not automatically make a claim accepted knowledge.

### 3.1 Formal result types

- `PROOF_OBJECT_CHECKED`: a proof object was accepted by the identified checker for the exact target and environment.
- `PROOF_REPORT_ONLY`: a producer reports proof success but the proof object/check receipt is unavailable.
- `CONDITIONAL_PROOF`: result depends on explicit hypotheses, axioms, parameters or external assumptions.
- `SOLVER_SAT`: a satisfying model was found for the exact encoding.
- `SOLVER_UNSAT`: the exact encoded problem was reported unsatisfiable; certificate and checker status remain separate.
- `SOLVER_UNKNOWN`: solver could not decide.
- `BOUNDED_PROPERTY_HOLDS`: property holds only within the declared finite bounds.
- `BOUNDED_COUNTEREXAMPLE`: counterexample exists within the declared bounds and must be interpreted against the source model.
- `MODEL_WITNESS_ONLY`: a witness exists in the formal model; no empirical realization is implied.
- `PROOF_SKETCH`, `HUMAN_REVIEW_ONLY`, `BENCHMARK_RESULT`, `EXECUTION_TRACE`, `INVALID_ARTIFACT` and `UNCLASSIFIED` remain distinct non-equivalent artifact/result types.

A solver's `SAT` is not a physical observation. `UNSAT` is not proof that the original natural-language statement is false. A failed proof search, timeout, tactic failure or unsupported theory is not a counterexample.

### 3.2 Typed support relations

At minimum the interface supports `PROVES_WITHIN_FORMAL_SYSTEM`, `CONDITIONALLY_PROVES`, `REFUTES_FORMAL_TARGET`, `BOUNDED_COUNTEREXAMPLE_FOR`, `MODEL_WITNESS_FOR`, `SUPPORTS_SUBCLAIM`, `REQUIRES_PREMISE`, `ILLUSTRATES_ONLY`, `CONTRADICTS_ENCODING` and `NO_SEMANTIC_LINK`. Every relation includes direction, exact endpoint revisions, assumptions, domain and validity interval. Relation similarity is not entailment.

## 4. Canonical admission dossier

Every case is versioned and references existing owner records. Minimum fields:

- admission case ID, revision, owner, creation event and requested assurance/use tier;
- producer identity, activity, authority, artifact kind and acquisition channel;
- immutable artifact locator, byte length, digest algorithm, digest and media/format version;
- theorem/property identifier, source declaration, elaborated target digest, environment and import closure;
- exact AL-435 claim ID and revision, proposition snapshot, semantic fingerprint and scope;
- exact AL-597 interpretation and AL-598 formalization dossier revisions;
- typed formal-claim relation, direction and relation semantics;
- all axioms, hypotheses, parameters, imported theorems, admitted goals, oracles and environmental assumptions;
- proof checker/kernel, solver, compiler, elaborator, plugins, libraries, build identity and relevant configuration;
- proof-object digest, checker receipt, raw solver status, certificate and independent checker results;
- trusted computing base and common-mode dependency analysis;
- scope match, boundedness envelope, applicability profile and excluded cases;
- premise evidence map and formal-versus-empirical boundary assessment;
- model-to-implementation and model-to-world bridge receipts where required;
- circularity/dependence assessment, contradiction links and unresolved defeaters;
- multidimensional support profile without universal scalar confidence;
- AL-435, AL-050, AL-588, AL-041 and AL-521 handoff receipts as applicable;
- disclosure/license/privacy restrictions, revalidation triggers, revocation and complete history.

An absent field is `UNKNOWN`, `NOT_PROVIDED` or `NOT_APPLICABLE` with rationale. It is never silently defaulted to a favorable state.

## 5. Formal proof trust and assumption contract

A proof checker can establish that a proof object is accepted under a particular formal calculus and checker. The claim that this result is trustworthy depends on the exact theorem statement, definitions, axioms, imports, proof checker, trusted code base and any external computation. AL-599 therefore records the transitive dependency closure and distinguishes:
- kernel-checked proof terms;
- proof objects accepted by an independent checker;
- proof reports without independently checkable objects;
- results depending on external oracles;
- results depending on native evaluation/compiler trust;
- results using axioms or admitted assumptions;
- results checked only within a bounded search;
- results for a model whose correspondence to source or reality remains open.

The presence of a small kernel does not eliminate the obligation to inspect theorem statements and imported assumptions. The official Lean documentation explains both kernel checking and the trust implications of axioms and native evaluation [1][2][3]. Rocq documents the distinction between tactics/elaboration and kernel-checked proof terms, while also exposing axioms and assumptions in the environment [4][5]. Isabelle's documentation warns that oracle-based external reasoners can introduce arbitrary theorems and that the user must assess their trustworthiness and translation boundary [6].

## 6. End-to-end admission cycle

1. Receive an immutable formal artifact from its registered producer.
2. Verify artifact identity and classify the artifact/result kind.
3. Resolve the exact elaborated theorem/property and its environment.
4. Bind the target to an immutable AL-435 claim revision.
5. Verify the AL-597 interpretation and AL-598 formalization dossier chain.
6. Type the formal support relation and direction.
7. Compare formal and claim scopes, quantifiers, assumptions and applicability.
8. Extract all transitive axioms, hypotheses, oracles and trusted components.
9. Verify proof-checker receipts or preserve raw solver status without overclaiming.
10. Bind empirical premises to their own evidence records and owner decisions.
11. Separate formal theorem support from model/implementation/world correspondence.
12. Detect circular dependencies, common-origin evidence and invalidated versions.
13. Assemble a multidimensional support profile and conclusion ceiling.
14. Submit a proposal to AL-435; submit canonical evidence to AL-050; submit reusable artifacts to AL-588 only as candidates.
15. Route empirical conclusions to AL-041 and contradiction episodes to AL-521.
16. Preserve every owner decision, rejection, limitation, revision, revocation and reopen trigger.

The cycle is not a single transaction across all owner stores. It uses explicit request IDs, idempotency keys, immutable receipts and pending states. A partial handoff is never reported as a completed cross-owner update. No local shadow write is allowed when an owner service is unavailable.

## 7. Assurance profile and conclusion ceiling

No universal confidence number is computed. The dossier reports independent dimensions:

- artifact integrity and producer authenticity;
- theorem-target identity;
- proof-object checking and checker diversity;
- transitive axiom/assumption/oracle exposure;
- trusted computing base completeness;
- AL-598 source/formalization preservation status;
- claim revision binding and scope match;
- factual premise evidence;
- model adequacy and implementation correspondence;
- empirical grounding and validation;
- applicability and transfer restrictions;
- contradiction, circularity and dependency state;
- owner acceptance and governance state.

The final conclusion ceiling is the strongest statement supported by every required dimension for the declared use. A strong proof with weak premises remains conditional. A strong formal model with no empirical correspondence remains model-relative. A checked source-level theorem with no binary refinement evidence remains source/model-level. A bounded property remains bounded. A candidate remains a candidate.

## 8. Invalidation, revocation and historical integrity

Changes to any of the following require impact analysis: source claim revision; AL-597 interpretation; AL-598 dossier; theorem statement or elaborated target; assumptions/axioms; imported library; checker/kernel/solver; proof object; model bounds; implementation or binary; empirical premise evidence; domain or operating configuration; reviewer decision; disclosure/license status.

Prior admission receipts remain historically true only for the exact inputs they identify. Current applicability may become `STALE`, `REQUIRES_RECHECK`, `REVOKED`, `DISPUTED` or `IMPACT_UNKNOWN`. No record is silently deleted, rewritten or upgraded. Reassessment is a new revision and owner decision.

## 9. Procedures AL599.01–AL599.36

### AL599.01 — Formal result packet intake

**Purpose and normative boundary.** A formal result arrives from AL-584 or another registered proof/solver owner. Intake must identify whether the artifact is a proof term, checker receipt, solver status, model, countermodel, proof sketch, benchmark result, or unverified assertion. Preserve the producer's exact status and do not infer a stronger one.

**Inputs.** Producer identity and revision; artifact bytes or immutable locator; source task; result type; exact theorem/property; run and toolchain references; declared scope; timestamp provenance.

**Operations.** Assign an intake ID; capture immutable bytes/digest; validate envelope completeness; classify artifact and producer authority; record missing fields; quarantine malformed or unauthenticated claims; return a receipt without modifying epistemic state.

**Output.** FormalEvidenceIntakeReceipt with exact artifact reference, producer, declared result, integrity state and missing prerequisites.

**Failure and recovery.** Malformed envelope, unavailable artifact, unknown producer, digest mismatch or missing theorem identity yields REJECTED or QUARANTINED, never inferred proof success.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.02 — Immutable proof and result artifact integrity

**Purpose and normative boundary.** Verify byte-level integrity and format identity before interpreting the result. A digest establishes identity relative to captured bytes, not authorship, correctness, semantic adequacy or trustworthiness.

**Inputs.** Artifact bytes or content-addressed locator; declared media type; digest algorithm; producer signature/attestation if any; acquisition channel and timestamp.

**Operations.** Recompute digest; compare expected digest; preserve original encoding; identify compression/container layers; record parser and format versions; distinguish cryptographic authenticity from integrity; do not normalize bytes before hashing.

**Output.** ArtifactIntegrityReceipt with digest, format, acquisition provenance, signature state and parser status.

**Failure and recovery.** Unavailable bytes, mismatch, malformed container, unsupported encoding or unverifiable signature is explicit; never silently repair or replace the artifact.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.03 — Formal artifact taxonomy and result-kind typing

**Purpose and normative boundary.** Classify the object without collapsing theorem proof, proof sketch, solver answer, model, benchmark score, execution log, certificate and human review. Result type determines what downstream claim it may support.

**Inputs.** Artifact identity; producer declaration; syntax/format metadata; attached execution and verification records.

**Operations.** Assign a controlled artifact kind; distinguish primary proof object from a report about a proof; separate solver SAT/UNSAT/UNKNOWN from proof-checker ACCEPT/REJECT; identify generated code and benchmark reports as distinct artifacts; record ambiguous classifications.

**Output.** Typed artifact descriptor with permitted and prohibited evidentiary uses.

**Failure and recovery.** Ambiguous or mixed artifacts remain MULTI_PART/UNRESOLVED; a screenshot or narrative assertion cannot be upgraded to a proof object.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.04 — Exact theorem statement and proposition identity binding

**Purpose and normative boundary.** Bind every proof result to the exact formal proposition it claims to establish, including universe parameters, implicit arguments, definitions, notation, namespace, imports and elaboration environment. A textual theorem name alone is not identity.

**Inputs.** Formal theorem statement; elaborated expression or AST; environment/import manifest; source file and revision; declaration name; universe and parameter context.

**Operations.** Capture source and elaborated forms; hash both separately; preserve binder order, implicit arguments and notation expansion; record declaration dependencies; compare claimed target with checked target; mark any unelaborated display string as non-canonical.

**Output.** TheoremStatementBinding with source text digest, elaborated proposition digest and environment reference.

**Failure and recovery.** Missing elaborated target, hidden coercion, changed implicit argument, name collision or environment mismatch blocks claim binding.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.05 — Binding formal evidence to a specific epistemic claim revision

**Purpose and normative boundary.** A formal result must support a specific immutable claim revision, not a mutable topic label or latest claim by default. Meaning-changing claim revisions require new binding assessment.

**Inputs.** AL-435 claim ID and revision; proposition snapshot; scope; semantic fingerprint; status; owner and current snapshot.

**Operations.** Resolve exact claim revision; compare formal proposition relation; retain source wording and AL-597 semantic interpretation; refuse fuzzy or name-only binding; record candidate links separately from accepted bindings.

**Output.** ClaimRevisionBinding proposal with exact claim revision, match rationale and unresolved differences.

**Failure and recovery.** No unique claim, stale revision, scope mismatch or semantic ambiguity produces UNBOUND/INDETERMINATE and a clarification request.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.06 — AL-598 dossier and translation-assurance binding

**Purpose and normative boundary.** Connect the checked proposition to the exact AL-598 formalization dossier, source fragments, interpretation revision, assumptions, loss ledger, preservation obligations and independent back-translation. This is the bridge from source intent to theorem target.

**Inputs.** AL-598 dossier ID/revision; source artifact and spans; AL-597 interpretation; symbol map; logic profile; semantic loss and assumption ledgers; preservation evidence.

**Operations.** Verify every identifier and digest; compare theorem target with dossier target; inspect unresolved semantic loss; preserve HOLD/INCONCLUSIVE; require a dossier revision when source, interpretation or encoding changes.

**Output.** FormalizationBindingReceipt referencing exact AL-598 dossier and its assurance status.

**Failure and recovery.** Missing dossier, changed source, unreviewed translation, unsupported operator or unresolved loss blocks stronger support.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.07 — Typed relation between formal result and claim

**Purpose and normative boundary.** Describe exactly how a proof artifact relates to a claim. A theorem may entail a formal proposition, conditionally entail it, refute a formal target, provide a bounded counterexample, or merely illustrate a model; these relations are not interchangeable.

**Inputs.** Claim revision; theorem proposition; formalization dossier; result artifact and status; declared relation semantics.

**Operations.** Select a typed relation such as PROVES_WITHIN_FORMAL_SYSTEM, CONDITIONALLY_PROVES, REFUTES_FORMAL_TARGET, BOUNDED_COUNTEREXAMPLE_FOR, MODEL_WITNESS_FOR, SUPPORTS_SUBCLAIM or NO_SEMANTIC_LINK; state direction and premises.

**Output.** Typed FormalClaimRelation with direction, exact endpoints, assumptions and status.

**Failure and recovery.** If relation semantics or direction are unclear, retain UNRESOLVED_LINK; never convert similarity into entailment.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.08 — Formal evidence scope and applicability matching

**Purpose and normative boundary.** Compare the theorem's domain, parameters, quantifiers, temporal and spatial scope, population, configuration, units, operating assumptions and excluded cases with the epistemic claim. A theorem is never broader than its actual formal statement.

**Inputs.** Claim scope; theorem quantifiers and sorts; dossier scope; imported definitions; assumptions; implementation/model domain.

**Operations.** Compute explicit scope intersections and differences; distinguish narrower, equal, broader, incomparable and unknown; require an explicit generalization argument for wider claims; preserve vacuity and empty-domain conditions.

**Output.** ScopeMatchAssessment with dimensions, relation, uncovered regions and conclusion ceiling.

**Failure and recovery.** Unknown or incomparable scope blocks unrestricted support; vacuous truth is surfaced.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.09 — Axiom, hypothesis and premise dependency extraction

**Purpose and normative boundary.** Extract every assumption on which the checked result depends: explicit hypotheses, axioms, parameters, imported assumptions, admitted goals, oracles, external computations, environmental contracts and model premises. Do not treat all assumptions as defects; expose them accurately.

**Inputs.** Proof dependency graph; theorem environment; axiom/hypothesis report; imports; oracle and external tool manifests; AL-598 assumption ledger.

**Operations.** Enumerate transitive dependencies; classify logical axiom versus environmental hypothesis versus definition versus imported theorem; identify unresolved or admitted obligations; map each dependency to claim premise or explicit limitation.

**Output.** AssumptionDependencyManifest with complete transitive dependency inventory and provenance.

**Failure and recovery.** Incomplete dependency closure, hidden axiom, admitted goal or unknown oracle yields CONDITIONAL/INCOMPLETE, not unconditional proof status.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.10 — Trusted computing base and oracle inventory

**Purpose and normative boundary.** Determine which components must be trusted for the result: kernel, checker, compiler, elaborator, proof exporter, parser, imported libraries, oracle, native evaluator, plugins, hardware and human transformations. A small kernel does not eliminate trust in theorem statements or imports.

**Inputs.** Toolchain manifest; kernel/checker identity; dependency graph; proof method; oracle list; compiler/native evaluation declarations; external certificates.

**Operations.** Build transitive trust inventory; classify checked versus assumed components; distinguish proof-producing automation from proof checking; record independent checker coverage and known exclusions; include theorem statement interpretation as a human/model obligation.

**Output.** TrustedBaseProfile with component versions, trust roles, known vulnerabilities and residual obligations.

**Failure and recovery.** Unknown trust dependencies or opaque oracle use blocks any assurance tier requiring a bounded trusted base.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.11 — Proof checker and kernel identity verification

**Purpose and normative boundary.** Verify the identity, version, configuration and provenance of the component that actually accepted the proof. A solver's own 'valid' message is not a kernel-check receipt unless the checker contract says so.

**Inputs.** Checker binary/source digest; version; build provenance; configuration; proof format; invocation log; host environment; checker authority.

**Operations.** Resolve exact checker identity; distinguish official kernel from external checker; record build/reproducibility status; capture checker input/output; identify whether proof object was independently replayed or merely accepted by producer.

**Output.** CheckerIdentityReceipt with exact checker and execution identity.

**Failure and recovery.** Unverifiable binary, missing log, incompatible proof format or checker not actually run yields UNVERIFIED.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.12 — Proof object acceptance receipt verification

**Purpose and normative boundary.** Consume the AL-584 proof-check result without re-running or replacing the proof engine. Confirm that the reported checker accepted the exact proof object against the exact theorem target and environment.

**Inputs.** Proof object digest; theorem target digest; checker receipt; checker version; environment digest; check result and exit details.

**Operations.** Verify receipt/artifact linkage; inspect acceptance scope; distinguish proof construction success from kernel acceptance; preserve warnings and unresolved dependencies; request AL-584 recheck if evidence is incomplete.

**Output.** ProofObjectCheckAssessment bound to exact proof, target and checker receipt.

**Failure and recovery.** Missing proof object, target mismatch, incomplete check, background/in-progress result or producer-only assertion remains UNVERIFIED.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.13 — Independent proof checker comparison

**Purpose and normative boundary.** Assess whether a second checker or kernel independently validates the same proof object and theorem statement. Independence must be measured by implementation, specification, compiler, library and environment overlap.

**Inputs.** Primary and secondary checker identities; proof format; theorem target; shared dependencies; independent run records.

**Operations.** Compare checker outcomes; map common-mode dependencies; record whether checkers share code or axioms; distinguish independent implementation from a second invocation of the same binary; preserve disagreement as a first-class failure.

**Output.** IndependentCheckerAssessment with dependency-overlap matrix and result.

**Failure and recovery.** No second checker is not a failure if not required, but independence must not be claimed; disagreement blocks highest assurance.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.14 — SAT, UNSAT, UNKNOWN and solver-status interpretation

**Purpose and normative boundary.** Interpret solver status exactly under the selected logic, encoding and options. SAT supplies a model for the encoding; UNSAT supplies unsatisfiability relative to the encoded problem and solver trust; UNKNOWN is not a negative result.

**Inputs.** Solver identity/version; input digest; logic/theory; options; result status; proof certificate if any; resource limits; exit log.

**Operations.** Separate raw solver status from certificate-checked status; verify result matches input digest; capture timeout/unknown/unsupported; never treat SAT as real-world observation or UNSAT as source falsity.

**Output.** SolverResultAssessment with raw status, certificate state and formal scope.

**Failure and recovery.** Timeout, UNKNOWN, unsupported theory or missing input binding remains INCONCLUSIVE/UNVERIFIED.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.15 — Model and witness interpretation

**Purpose and normative boundary.** Bind a satisfying model, witness or countermodel to the exact formal encoding and interpret each symbol under the declared domain. Do not claim physical realization without a grounding bridge.

**Inputs.** Solver model/countermodel; encoding; symbol map; domain declarations; AL-598 dossier; AL-113/00T-10 grounding references if applicable.

**Operations.** Validate model against encoding; decode symbols; preserve uninterpreted elements; distinguish mathematical witness from observed entity; assess realizability and abstraction artifacts; report witness scope.

**Output.** ModelWitnessBinding with decoded witness, assumptions and realizability status.

**Failure and recovery.** Undecodable symbols, model mismatch, abstraction artifact or absent grounding remains FORMAL_MODEL_ONLY.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.16 — Bounded checking and completeness envelope

**Purpose and normative boundary.** Record all finite bounds, search depths, state limits, quantifier restrictions, loop bounds, timeouts and reductions. A result over a bounded search cannot be generalized without a completeness argument.

**Inputs.** Model-checker/solver settings; domain bounds; transition system; property; completeness threshold; reduction assumptions.

**Operations.** Capture each bound and its source; identify completeness thresholds; distinguish exhaustive finite-domain proof from bounded sample; state which counterexample is real and which property remains unproven beyond bounds.

**Output.** BoundednessEnvelope with exact bounds and conclusion ceiling.

**Failure and recovery.** Missing bound metadata or unjustified unbounded language forces BOUNDED/UNKNOWN status.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.17 — Formal consequence versus empirical truth separation

**Purpose and normative boundary.** Determine whether the target claim is mathematical/formal, a statement about a model, a statement about an implementation, or an empirical statement about the world. Formal proof alone cannot establish unmeasured premises or model-to-world correspondence.

**Inputs.** Claim kind; theorem target; formalization dossier; premise evidence; AL-041/AL-113/AL-512 validation references.

**Operations.** Classify target layer; identify bridge premises; map empirical premises to AL-041 evidence; map model-to-reality correspondence to AL-512/00T-10; prevent formal entailment from crossing an unverified bridge.

**Output.** FormalEmpiricalBoundaryAssessment with explicit inferential ceiling.

**Failure and recovery.** No empirical bridge leaves empirical claim unsupported even if the theorem is checked.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.18 — Evidence binding for theorem premises

**Purpose and normative boundary.** Resolve evidence for factual, environmental or engineering premises used in a proof. Mathematical axioms, definitions and observed premises have different epistemic roles and must not be conflated.

**Inputs.** Assumption manifest; premise claim revisions; source/evidence references; domain owner; AL-041 result package where relevant.

**Operations.** Classify each premise as definition, mathematical axiom, environmental assumption, measurement, empirical finding, contract or owner-provided fact; link exact revisions; report unsupported premises and their downstream conclusions.

**Output.** PremiseEvidenceMap with premise type, claim revision, evidence references and support state.

**Failure and recovery.** Unmapped material premise creates CONDITIONAL_SUPPORT or PREMISE_UNRESOLVED.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.19 — Semantic bridge from source claim to formal theorem

**Purpose and normative boundary.** Check the end-to-end relation from original wording through AL-597 interpretation and AL-598 formalization to the theorem statement. This does not re-run semantic interpretation; it checks that the chain of exact versions is intact.

**Inputs.** Original source; AL-597 semantic interpretation; AL-598 dossier; theorem statement and digests; back-translation and review records.

**Operations.** Traverse immutable references; compare source spans and semantic nodes; inspect unresolved ambiguity and loss; ensure each bridge has a named owner and assurance receipt; stop at any unverified edge.

**Output.** SemanticBridgeAudit with complete chain and broken-edge list.

**Failure and recovery.** Missing or stale link, unresolved ambiguity or semantic loss affecting theorem conclusion yields BRIDGE_INCOMPLETE.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.20 — Formal evidence applicability profile

**Purpose and normative boundary.** Define where a formal result may be reused: exact model, theorem family, software version, parameter region, hardware assumptions, domain, context and use class. Do not silently transfer proof across changed implementation or assumptions.

**Inputs.** Claim revision; theorem and model; configuration; target use; environment; AL-413 applicability profile if present.

**Operations.** Construct an applicability envelope; compare target context; identify invariants and non-transferable assumptions; route transfer proposals through AL-413 and target-domain evidence.

**Output.** FormalApplicabilityProfile with allowed scope, exclusions and transfer prerequisites.

**Failure and recovery.** Out-of-scope use or unverified transfer remains NOT_APPLICABLE/TRANSFER_UNVERIFIED.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.21 — Formal counterproof and contradictory evidence binding

**Purpose and normative boundary.** Represent a formal counterexample or proof of a negated proposition as a scoped relation to the exact claim revision. Do not collapse it with empirical contradiction episodes owned by AL-521.

**Inputs.** Claim revision; theorem target; counterexample/proof artifact; scope; assumptions; AL-521 conflict case if relevant.

**Operations.** Classify formal refutation, countermodel, counterexample trace, model inconsistency or proof failure; bind exact conditions; hand off candidate conflict to AL-521 without deciding factual truth.

**Output.** FormalConflictEvidenceLink with formal scope and AL-521 handoff receipt.

**Failure and recovery.** A failed proof attempt is not a counterexample; a solver timeout is not refutation.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.22 — Circular proof, evidence and authority dependency audit

**Purpose and normative boundary.** Detect when a proof's premises, imported lemma, theorem statement, source evidence or approval depends circularly on the very claim it is used to support. Distinguish legitimate mutually recursive definitions with a sound formal guard from epistemic circularity.

**Inputs.** Proof dependency graph; claim/evidence lineage; theorem imports; approval chain; source derivation graph.

**Operations.** Traverse transitive dependencies; detect cycles; classify guarded formal recursion versus circular evidentiary justification; expose common-origin sources and self-generated evidence; require independent anchor for external claims.

**Output.** CircularityAssessment with cycle path, classification and remediation.

**Failure and recovery.** Unresolved circularity blocks claim support; a DAG is not required if well-founded cycles are formally justified.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.23 — Non-scalar formal support profile

**Purpose and normative boundary.** Describe the quality and limits of formal evidence without converting it into a universal confidence score. Keep proof status, assumptions, checker diversity, semantic bridge, scope match, empirical premise support and model adequacy as separate dimensions.

**Inputs.** Proof check receipt; trust profile; assumptions; scope match; semantic bridge; premise evidence; AL-435 epistemic assessment.

**Operations.** Produce a multidimensional profile; state which dimensions are unknown/not required/not met; prohibit arithmetic averaging across incomparable dimensions; never auto-promote a claim.

**Output.** FormalSupportProfile with per-dimension evidence and ceiling.

**Failure and recovery.** Missing dimensions stay UNKNOWN/NOT_ASSESSED; no default confidence is assigned.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.24 — Claim-level epistemic update proposal to AL-435

**Purpose and normative boundary.** Prepare a typed proposal for AL-435, the canonical owner of epistemic state. The proposal is evidence input, not a status transition. Only AL-435 and relevant owners may accept, qualify, dispute or supersede claim state.

**Inputs.** Formal support profile; claim revision; source chain; proof artifacts; owner policy; current AL-435 snapshot revision.

**Operations.** Prepare proposed relation and limitations; identify required review; request AL-435 receipt; preserve current state; include alternative and dissenting evidence; record decision event when returned.

**Output.** EpistemicUpdateProposal and owner decision receipt reference.

**Failure and recovery.** No owner receipt or missing policy remains PROPOSED/PENDING; no direct write to epistemic state.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.25 — Evidence lifecycle handoff to AL-050

**Purpose and normative boundary.** Submit the formal artifact and its provenance as an evidence object to AL-050's canonical evidence/memory lifecycle. Do not create a second evidence graph or store claim facts in this interface.

**Inputs.** Immutable artifact references; provenance bundle; formal relation; source and toolchain versions; integrity and privacy metadata.

**Operations.** Use existing canonical evidence IDs; submit append-only receipt; link producer activity and derived artifacts; distinguish source artifact, proof object, checker report and interpretation; preserve rejected evidence.

**Output.** AL-050 EvidenceHandoffReceipt with canonical evidence IDs and lifecycle status.

**Failure and recovery.** Unavailable AL-050 service yields HANDOFF_PENDING; no local shadow evidence store is created.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.26 — Governed candidate knowledge handoff to AL-588

**Purpose and normative boundary.** Prepare reusable formal rules, verified lemmas, constraints or proof procedures as candidates only. A proof artifact is not a promotion authorization or a general fact.

**Inputs.** Formal evidence dossier; applicability profile; owner receipts; candidate rule/model content; dependencies and licensing.

**Operations.** Package candidate with exact formal scope, assumptions, tests, limitations and source licenses; route to AL-588; retain candidate state; require separate review and explicit promotion.

**Output.** KnowledgeCandidateHandoffReceipt with AL-588 candidate ID and approval state.

**Failure and recovery.** No candidate ID or approval leaves content as a proposal; never write active knowledge directly.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.27 — Scientific and engineering conclusion handoff to AL-041

**Purpose and normative boundary.** When a formal result is used in a research or engineering conclusion, send its exact formal evidence package to AL-041 for model adequacy, empirical evidence, applicability and scientific conclusion assessment. AL-041 retains its authority.

**Inputs.** Formal result; premise evidence; model mapping; validation records; experiment/model context; uncertainty and risk.

**Operations.** Separate theorem correctness from measured premise support; supply proof and trust bundle; identify validation needed; keep formal and empirical statuses side by side.

**Output.** AL-041 ScientificConclusionInput with formal evidence and explicit limitations.

**Failure and recovery.** No experimental/model evidence or AL-041 review means no empirical conclusion promotion.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.28 — Implementation and executable artifact correspondence

**Purpose and normative boundary.** Determine whether the checked proposition actually describes the exact implementation, compiled binary, hardware configuration or deployed artifact being discussed. This is a separate refinement and provenance question.

**Inputs.** Implementation digest; build/compiler/toolchain; source-to-binary mapping; refinement proof; deployment config; theorem/model binding.

**Operations.** Verify artifact identity; bind refinement mapping; distinguish source-level proof from binary-level proof; identify compiler assumptions; hand off gaps to AL-598 and domain owner.

**Output.** ImplementationCorrespondenceAssessment with exact artifact and refinement scope.

**Failure and recovery.** Source-only proof cannot be advertised as deployed-binary proof without the required correspondence evidence.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.29 — Dependency change and proof-evidence invalidation

**Purpose and normative boundary.** Any change to claim revision, semantic interpretation, formalization, theorem statement, axioms, libraries, checker, solver, implementation, premise evidence or scope may invalidate downstream support. Preserve historical receipt and append a new invalidation event.

**Inputs.** Dependency graph; change event; prior binding receipts; current claim and dossier versions; affected outputs.

**Operations.** Compute transitive impact; classify invalidation as automatic stale, conditional review, no impact with rationale or unresolved; notify AL-435, AL-050, AL-588, AL-041 and AL-521 as applicable.

**Output.** EvidenceInvalidationEvent with affected nodes, reason and required revalidation.

**Failure and recovery.** Incomplete dependency graph yields IMPACT_UNKNOWN and blocks current-validity claims.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.30 — Toolchain, library and checker revision lifecycle

**Purpose and normative boundary.** Track changes to prover versions, libraries, axioms, parser/elaborator, compiler, plugins, proof formats and checker implementations. A newer version does not automatically invalidate or validate an old proof.

**Inputs.** Toolchain and dependency manifests; release notes; artifact compatibility; previous check receipt; recheck policy.

**Operations.** Pin old and new toolchains; compare imported assumptions and semantics; require recheck when checker or format changes; retain old receipt; classify compatibility separately from revalidation.

**Output.** ToolchainRevisionAssessment with old/new manifests and recheck disposition.

**Failure and recovery.** Unpinned or unknown dependencies keep current assurance status UNKNOWN.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.31 — Evidence rejection, revocation and retraction

**Purpose and normative boundary.** Handle a proof result later found invalid, compromised, misattributed, incorrectly translated or based on withdrawn assumptions. Revocation of evidence is not silent deletion of the historical artifact or automatic truth retraction of every related claim.

**Inputs.** Prior evidence ID; defect or revocation notice; scope; affected claims and candidates; owner decisions.

**Operations.** Append revocation event; preserve artifact and prior acceptance; mark downstream evidence links as affected; request AL-435 reassessment and AL-588 candidate suspension; do not decide claim truth directly.

**Output.** FormalEvidenceRevocationEvent with affected scope and owner notifications.

**Failure and recovery.** No authorized revocation basis leaves evidence DISPUTED/UNDER_REVIEW, not deleted.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.32 — Reproducible proof-evidence bundle assembly

**Purpose and normative boundary.** Assemble the minimum complete package for another authorized reviewer to reconstruct the exact evidence chain without relying on a narrative summary or hidden process state.

**Inputs.** All source, claim, dossier, theorem, proof, checker, trust, premise, scope, dependency and owner receipt IDs.

**Operations.** Freeze manifest; include hashes, versions, exact commands/options where permitted, environment and output logs; separate unavailable artifacts; preserve licensing/privacy restrictions; verify bundle completeness.

**Output.** FormalEvidenceReproductionBundle with manifest and missing-item report.

**Failure and recovery.** Missing source or non-redistributable artifact is declared; no fabricated reproducibility claim.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.33 — Privacy, licensing and security constraints on formal evidence

**Purpose and normative boundary.** Ensure that proof artifacts, source documents, theorem libraries, user data, proprietary designs and security-sensitive specifications may be retained and shared only under their actual access and license conditions.

**Inputs.** Artifact/source licenses; confidentiality classification; personal data tags; export restrictions; access policy; security sensitivity.

**Operations.** Classify artifact components separately; preserve source license; minimize exposure without destroying evidence lineage; redact only through a linked derivative; prevent unauthorized candidate publication.

**Output.** DisclosureAssessment with permitted audience, redactions and restrictions.

**Failure and recovery.** Unknown rights or classification blocks public/candidate handoff but does not erase the private evidence record.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.34 — Owner review, dispute and adjudication routing

**Purpose and normative boundary.** Route technical and epistemic decisions to the correct owner. The formal evidence admission layer must not become a universal approval committee or overwrite owner-specific judgment.

**Inputs.** Assessment package; unresolved obligations; owner map; review policy; requested assurance level.

**Operations.** Identify required reviewers: AL-584 for proof execution/checking; AL-598 for translation assurance; AL-435 for epistemic state; AL-050 for evidence lifecycle; AL-588 for candidate promotion; AL-041 for empirical conclusions; AL-521 for conflicts.

**Output.** OwnerReviewMatrix and decision receipt references.

**Failure and recovery.** Missing owner or conflicting jurisdiction yields BLOCKED/OWNERSHIP_UNRESOLVED.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.35 — Human-readable explanation of formal evidence limits

**Purpose and normative boundary.** Generate an explanation that distinguishes what was checked, what follows formally, which assumptions are required, which source-to-model bridges remain unverified and what the result cannot justify.

**Inputs.** Final support profile; theorem target; premise map; trust profile; scope match; unresolved obligations.

**Operations.** Explain claim-specific relation; identify exact theorem and proof status; expose assumptions and checker limits; state empirical/physical transfer limits; distinguish checked proof from proof sketch or solver report.

**Output.** FormalEvidenceExplanation with references to exact artifacts and limitation statements.

**Failure and recovery.** If evidence is incomplete, explanation must say so; fluent narrative cannot upgrade status.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

### AL599.36 — Formal evidence admission case closeout

**Purpose and normative boundary.** Close an admission case only when all required owner handoffs, unresolved obligations, review outcomes, invalidation triggers and retention rules are recorded. Closing a case does not mean accepting the epistemic claim.

**Inputs.** Case inventory; all receipts; owner decisions; open defects; retention/disclosure policies; closure criteria.

**Operations.** Verify completeness; classify final case as ACCEPTED_AS_EVIDENCE, QUALIFIED, CONDITIONAL, REJECTED, DISPUTED, BLOCKED or OPEN; preserve unresolved issues; schedule revalidation triggers.

**Output.** Versioned FormalEvidenceAdmissionDossier and closure event.

**Failure and recovery.** Unresolved critical obligation prevents accepted closure; preserve case as OPEN/BLOCKED.

**Verification obligation.** The procedure must be testable from pinned inputs and immutable receipts; the reviewer must be able to reproduce its disposition and distinguish NOT_RUN, PASS, FAIL, INCONCLUSIVE, INVALID and BLOCKED without inferring completion from artifact presence.

## 10. Normative invariants INV-599-001–360

- **INV-599-001 — Formal result packet intake / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-002 — Formal result packet intake / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-003 — Formal result packet intake / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-004 — Formal result packet intake / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-005 — Formal result packet intake / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-006 — Formal result packet intake / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-007 — Formal result packet intake / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-008 — Formal result packet intake / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-009 — Formal result packet intake / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-010 — Formal result packet intake / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-011 — Immutable proof and result artifact integrity / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-012 — Immutable proof and result artifact integrity / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-013 — Immutable proof and result artifact integrity / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-014 — Immutable proof and result artifact integrity / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-015 — Immutable proof and result artifact integrity / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-016 — Immutable proof and result artifact integrity / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-017 — Immutable proof and result artifact integrity / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-018 — Immutable proof and result artifact integrity / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-019 — Immutable proof and result artifact integrity / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-020 — Immutable proof and result artifact integrity / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-021 — Formal artifact taxonomy and result-kind typing / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-022 — Formal artifact taxonomy and result-kind typing / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-023 — Formal artifact taxonomy and result-kind typing / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-024 — Formal artifact taxonomy and result-kind typing / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-025 — Formal artifact taxonomy and result-kind typing / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-026 — Formal artifact taxonomy and result-kind typing / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-027 — Formal artifact taxonomy and result-kind typing / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-028 — Formal artifact taxonomy and result-kind typing / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-029 — Formal artifact taxonomy and result-kind typing / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-030 — Formal artifact taxonomy and result-kind typing / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-031 — Exact theorem statement and proposition identity binding / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-032 — Exact theorem statement and proposition identity binding / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-033 — Exact theorem statement and proposition identity binding / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-034 — Exact theorem statement and proposition identity binding / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-035 — Exact theorem statement and proposition identity binding / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-036 — Exact theorem statement and proposition identity binding / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-037 — Exact theorem statement and proposition identity binding / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-038 — Exact theorem statement and proposition identity binding / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-039 — Exact theorem statement and proposition identity binding / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-040 — Exact theorem statement and proposition identity binding / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-041 — Binding formal evidence to a specific epistemic claim revision / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-042 — Binding formal evidence to a specific epistemic claim revision / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-043 — Binding formal evidence to a specific epistemic claim revision / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-044 — Binding formal evidence to a specific epistemic claim revision / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-045 — Binding formal evidence to a specific epistemic claim revision / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-046 — Binding formal evidence to a specific epistemic claim revision / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-047 — Binding formal evidence to a specific epistemic claim revision / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-048 — Binding formal evidence to a specific epistemic claim revision / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-049 — Binding formal evidence to a specific epistemic claim revision / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-050 — Binding formal evidence to a specific epistemic claim revision / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-051 — AL-598 dossier and translation-assurance binding / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-052 — AL-598 dossier and translation-assurance binding / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-053 — AL-598 dossier and translation-assurance binding / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-054 — AL-598 dossier and translation-assurance binding / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-055 — AL-598 dossier and translation-assurance binding / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-056 — AL-598 dossier and translation-assurance binding / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-057 — AL-598 dossier and translation-assurance binding / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-058 — AL-598 dossier and translation-assurance binding / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-059 — AL-598 dossier and translation-assurance binding / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-060 — AL-598 dossier and translation-assurance binding / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-061 — Typed relation between formal result and claim / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-062 — Typed relation between formal result and claim / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-063 — Typed relation between formal result and claim / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-064 — Typed relation between formal result and claim / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-065 — Typed relation between formal result and claim / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-066 — Typed relation between formal result and claim / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-067 — Typed relation between formal result and claim / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-068 — Typed relation between formal result and claim / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-069 — Typed relation between formal result and claim / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-070 — Typed relation between formal result and claim / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-071 — Formal evidence scope and applicability matching / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-072 — Formal evidence scope and applicability matching / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-073 — Formal evidence scope and applicability matching / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-074 — Formal evidence scope and applicability matching / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-075 — Formal evidence scope and applicability matching / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-076 — Formal evidence scope and applicability matching / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-077 — Formal evidence scope and applicability matching / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-078 — Formal evidence scope and applicability matching / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-079 — Formal evidence scope and applicability matching / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-080 — Formal evidence scope and applicability matching / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-081 — Axiom, hypothesis and premise dependency extraction / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-082 — Axiom, hypothesis and premise dependency extraction / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-083 — Axiom, hypothesis and premise dependency extraction / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-084 — Axiom, hypothesis and premise dependency extraction / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-085 — Axiom, hypothesis and premise dependency extraction / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-086 — Axiom, hypothesis and premise dependency extraction / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-087 — Axiom, hypothesis and premise dependency extraction / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-088 — Axiom, hypothesis and premise dependency extraction / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-089 — Axiom, hypothesis and premise dependency extraction / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-090 — Axiom, hypothesis and premise dependency extraction / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-091 — Trusted computing base and oracle inventory / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-092 — Trusted computing base and oracle inventory / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-093 — Trusted computing base and oracle inventory / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-094 — Trusted computing base and oracle inventory / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-095 — Trusted computing base and oracle inventory / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-096 — Trusted computing base and oracle inventory / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-097 — Trusted computing base and oracle inventory / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-098 — Trusted computing base and oracle inventory / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-099 — Trusted computing base and oracle inventory / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-100 — Trusted computing base and oracle inventory / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-101 — Proof checker and kernel identity verification / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-102 — Proof checker and kernel identity verification / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-103 — Proof checker and kernel identity verification / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-104 — Proof checker and kernel identity verification / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-105 — Proof checker and kernel identity verification / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-106 — Proof checker and kernel identity verification / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-107 — Proof checker and kernel identity verification / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-108 — Proof checker and kernel identity verification / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-109 — Proof checker and kernel identity verification / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-110 — Proof checker and kernel identity verification / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-111 — Proof object acceptance receipt verification / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-112 — Proof object acceptance receipt verification / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-113 — Proof object acceptance receipt verification / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-114 — Proof object acceptance receipt verification / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-115 — Proof object acceptance receipt verification / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-116 — Proof object acceptance receipt verification / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-117 — Proof object acceptance receipt verification / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-118 — Proof object acceptance receipt verification / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-119 — Proof object acceptance receipt verification / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-120 — Proof object acceptance receipt verification / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-121 — Independent proof checker comparison / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-122 — Independent proof checker comparison / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-123 — Independent proof checker comparison / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-124 — Independent proof checker comparison / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-125 — Independent proof checker comparison / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-126 — Independent proof checker comparison / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-127 — Independent proof checker comparison / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-128 — Independent proof checker comparison / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-129 — Independent proof checker comparison / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-130 — Independent proof checker comparison / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-131 — SAT, UNSAT, UNKNOWN and solver-status interpretation / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-132 — SAT, UNSAT, UNKNOWN and solver-status interpretation / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-133 — SAT, UNSAT, UNKNOWN and solver-status interpretation / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-134 — SAT, UNSAT, UNKNOWN and solver-status interpretation / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-135 — SAT, UNSAT, UNKNOWN and solver-status interpretation / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-136 — SAT, UNSAT, UNKNOWN and solver-status interpretation / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-137 — SAT, UNSAT, UNKNOWN and solver-status interpretation / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-138 — SAT, UNSAT, UNKNOWN and solver-status interpretation / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-139 — SAT, UNSAT, UNKNOWN and solver-status interpretation / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-140 — SAT, UNSAT, UNKNOWN and solver-status interpretation / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-141 — Model and witness interpretation / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-142 — Model and witness interpretation / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-143 — Model and witness interpretation / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-144 — Model and witness interpretation / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-145 — Model and witness interpretation / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-146 — Model and witness interpretation / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-147 — Model and witness interpretation / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-148 — Model and witness interpretation / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-149 — Model and witness interpretation / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-150 — Model and witness interpretation / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-151 — Bounded checking and completeness envelope / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-152 — Bounded checking and completeness envelope / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-153 — Bounded checking and completeness envelope / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-154 — Bounded checking and completeness envelope / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-155 — Bounded checking and completeness envelope / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-156 — Bounded checking and completeness envelope / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-157 — Bounded checking and completeness envelope / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-158 — Bounded checking and completeness envelope / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-159 — Bounded checking and completeness envelope / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-160 — Bounded checking and completeness envelope / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-161 — Formal consequence versus empirical truth separation / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-162 — Formal consequence versus empirical truth separation / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-163 — Formal consequence versus empirical truth separation / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-164 — Formal consequence versus empirical truth separation / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-165 — Formal consequence versus empirical truth separation / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-166 — Formal consequence versus empirical truth separation / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-167 — Formal consequence versus empirical truth separation / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-168 — Formal consequence versus empirical truth separation / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-169 — Formal consequence versus empirical truth separation / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-170 — Formal consequence versus empirical truth separation / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-171 — Evidence binding for theorem premises / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-172 — Evidence binding for theorem premises / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-173 — Evidence binding for theorem premises / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-174 — Evidence binding for theorem premises / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-175 — Evidence binding for theorem premises / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-176 — Evidence binding for theorem premises / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-177 — Evidence binding for theorem premises / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-178 — Evidence binding for theorem premises / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-179 — Evidence binding for theorem premises / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-180 — Evidence binding for theorem premises / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-181 — Semantic bridge from source claim to formal theorem / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-182 — Semantic bridge from source claim to formal theorem / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-183 — Semantic bridge from source claim to formal theorem / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-184 — Semantic bridge from source claim to formal theorem / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-185 — Semantic bridge from source claim to formal theorem / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-186 — Semantic bridge from source claim to formal theorem / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-187 — Semantic bridge from source claim to formal theorem / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-188 — Semantic bridge from source claim to formal theorem / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-189 — Semantic bridge from source claim to formal theorem / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-190 — Semantic bridge from source claim to formal theorem / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-191 — Formal evidence applicability profile / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-192 — Formal evidence applicability profile / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-193 — Formal evidence applicability profile / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-194 — Formal evidence applicability profile / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-195 — Formal evidence applicability profile / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-196 — Formal evidence applicability profile / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-197 — Formal evidence applicability profile / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-198 — Formal evidence applicability profile / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-199 — Formal evidence applicability profile / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-200 — Formal evidence applicability profile / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-201 — Formal counterproof and contradictory evidence binding / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-202 — Formal counterproof and contradictory evidence binding / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-203 — Formal counterproof and contradictory evidence binding / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-204 — Formal counterproof and contradictory evidence binding / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-205 — Formal counterproof and contradictory evidence binding / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-206 — Formal counterproof and contradictory evidence binding / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-207 — Formal counterproof and contradictory evidence binding / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-208 — Formal counterproof and contradictory evidence binding / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-209 — Formal counterproof and contradictory evidence binding / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-210 — Formal counterproof and contradictory evidence binding / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-211 — Circular proof, evidence and authority dependency audit / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-212 — Circular proof, evidence and authority dependency audit / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-213 — Circular proof, evidence and authority dependency audit / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-214 — Circular proof, evidence and authority dependency audit / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-215 — Circular proof, evidence and authority dependency audit / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-216 — Circular proof, evidence and authority dependency audit / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-217 — Circular proof, evidence and authority dependency audit / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-218 — Circular proof, evidence and authority dependency audit / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-219 — Circular proof, evidence and authority dependency audit / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-220 — Circular proof, evidence and authority dependency audit / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-221 — Non-scalar formal support profile / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-222 — Non-scalar formal support profile / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-223 — Non-scalar formal support profile / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-224 — Non-scalar formal support profile / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-225 — Non-scalar formal support profile / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-226 — Non-scalar formal support profile / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-227 — Non-scalar formal support profile / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-228 — Non-scalar formal support profile / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-229 — Non-scalar formal support profile / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-230 — Non-scalar formal support profile / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-231 — Claim-level epistemic update proposal to AL-435 / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-232 — Claim-level epistemic update proposal to AL-435 / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-233 — Claim-level epistemic update proposal to AL-435 / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-234 — Claim-level epistemic update proposal to AL-435 / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-235 — Claim-level epistemic update proposal to AL-435 / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-236 — Claim-level epistemic update proposal to AL-435 / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-237 — Claim-level epistemic update proposal to AL-435 / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-238 — Claim-level epistemic update proposal to AL-435 / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-239 — Claim-level epistemic update proposal to AL-435 / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-240 — Claim-level epistemic update proposal to AL-435 / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-241 — Evidence lifecycle handoff to AL-050 / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-242 — Evidence lifecycle handoff to AL-050 / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-243 — Evidence lifecycle handoff to AL-050 / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-244 — Evidence lifecycle handoff to AL-050 / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-245 — Evidence lifecycle handoff to AL-050 / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-246 — Evidence lifecycle handoff to AL-050 / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-247 — Evidence lifecycle handoff to AL-050 / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-248 — Evidence lifecycle handoff to AL-050 / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-249 — Evidence lifecycle handoff to AL-050 / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-250 — Evidence lifecycle handoff to AL-050 / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-251 — Governed candidate knowledge handoff to AL-588 / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-252 — Governed candidate knowledge handoff to AL-588 / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-253 — Governed candidate knowledge handoff to AL-588 / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-254 — Governed candidate knowledge handoff to AL-588 / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-255 — Governed candidate knowledge handoff to AL-588 / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-256 — Governed candidate knowledge handoff to AL-588 / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-257 — Governed candidate knowledge handoff to AL-588 / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-258 — Governed candidate knowledge handoff to AL-588 / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-259 — Governed candidate knowledge handoff to AL-588 / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-260 — Governed candidate knowledge handoff to AL-588 / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-261 — Scientific and engineering conclusion handoff to AL-041 / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-262 — Scientific and engineering conclusion handoff to AL-041 / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-263 — Scientific and engineering conclusion handoff to AL-041 / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-264 — Scientific and engineering conclusion handoff to AL-041 / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-265 — Scientific and engineering conclusion handoff to AL-041 / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-266 — Scientific and engineering conclusion handoff to AL-041 / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-267 — Scientific and engineering conclusion handoff to AL-041 / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-268 — Scientific and engineering conclusion handoff to AL-041 / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-269 — Scientific and engineering conclusion handoff to AL-041 / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-270 — Scientific and engineering conclusion handoff to AL-041 / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-271 — Implementation and executable artifact correspondence / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-272 — Implementation and executable artifact correspondence / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-273 — Implementation and executable artifact correspondence / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-274 — Implementation and executable artifact correspondence / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-275 — Implementation and executable artifact correspondence / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-276 — Implementation and executable artifact correspondence / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-277 — Implementation and executable artifact correspondence / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-278 — Implementation and executable artifact correspondence / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-279 — Implementation and executable artifact correspondence / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-280 — Implementation and executable artifact correspondence / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-281 — Dependency change and proof-evidence invalidation / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-282 — Dependency change and proof-evidence invalidation / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-283 — Dependency change and proof-evidence invalidation / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-284 — Dependency change and proof-evidence invalidation / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-285 — Dependency change and proof-evidence invalidation / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-286 — Dependency change and proof-evidence invalidation / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-287 — Dependency change and proof-evidence invalidation / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-288 — Dependency change and proof-evidence invalidation / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-289 — Dependency change and proof-evidence invalidation / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-290 — Dependency change and proof-evidence invalidation / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-291 — Toolchain, library and checker revision lifecycle / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-292 — Toolchain, library and checker revision lifecycle / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-293 — Toolchain, library and checker revision lifecycle / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-294 — Toolchain, library and checker revision lifecycle / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-295 — Toolchain, library and checker revision lifecycle / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-296 — Toolchain, library and checker revision lifecycle / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-297 — Toolchain, library and checker revision lifecycle / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-298 — Toolchain, library and checker revision lifecycle / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-299 — Toolchain, library and checker revision lifecycle / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-300 — Toolchain, library and checker revision lifecycle / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-301 — Evidence rejection, revocation and retraction / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-302 — Evidence rejection, revocation and retraction / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-303 — Evidence rejection, revocation and retraction / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-304 — Evidence rejection, revocation and retraction / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-305 — Evidence rejection, revocation and retraction / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-306 — Evidence rejection, revocation and retraction / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-307 — Evidence rejection, revocation and retraction / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-308 — Evidence rejection, revocation and retraction / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-309 — Evidence rejection, revocation and retraction / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-310 — Evidence rejection, revocation and retraction / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-311 — Reproducible proof-evidence bundle assembly / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-312 — Reproducible proof-evidence bundle assembly / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-313 — Reproducible proof-evidence bundle assembly / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-314 — Reproducible proof-evidence bundle assembly / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-315 — Reproducible proof-evidence bundle assembly / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-316 — Reproducible proof-evidence bundle assembly / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-317 — Reproducible proof-evidence bundle assembly / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-318 — Reproducible proof-evidence bundle assembly / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-319 — Reproducible proof-evidence bundle assembly / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-320 — Reproducible proof-evidence bundle assembly / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-321 — Privacy, licensing and security constraints on formal evidence / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-322 — Privacy, licensing and security constraints on formal evidence / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-323 — Privacy, licensing and security constraints on formal evidence / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-324 — Privacy, licensing and security constraints on formal evidence / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-325 — Privacy, licensing and security constraints on formal evidence / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-326 — Privacy, licensing and security constraints on formal evidence / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-327 — Privacy, licensing and security constraints on formal evidence / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-328 — Privacy, licensing and security constraints on formal evidence / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-329 — Privacy, licensing and security constraints on formal evidence / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-330 — Privacy, licensing and security constraints on formal evidence / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-331 — Owner review, dispute and adjudication routing / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-332 — Owner review, dispute and adjudication routing / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-333 — Owner review, dispute and adjudication routing / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-334 — Owner review, dispute and adjudication routing / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-335 — Owner review, dispute and adjudication routing / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-336 — Owner review, dispute and adjudication routing / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-337 — Owner review, dispute and adjudication routing / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-338 — Owner review, dispute and adjudication routing / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-339 — Owner review, dispute and adjudication routing / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-340 — Owner review, dispute and adjudication routing / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-341 — Human-readable explanation of formal evidence limits / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-342 — Human-readable explanation of formal evidence limits / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-343 — Human-readable explanation of formal evidence limits / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-344 — Human-readable explanation of formal evidence limits / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-345 — Human-readable explanation of formal evidence limits / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-346 — Human-readable explanation of formal evidence limits / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-347 — Human-readable explanation of formal evidence limits / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-348 — Human-readable explanation of formal evidence limits / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-349 — Human-readable explanation of formal evidence limits / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-350 — Human-readable explanation of formal evidence limits / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-351 — Formal evidence admission case closeout / identity:** The exact object, revision and canonical identifier are mandatory; names or mutable aliases are insufficient. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-352 — Formal evidence admission case closeout / immutability:** Original bytes, theorem targets and prior receipts remain immutable; corrections create linked revisions or events. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-353 — Formal evidence admission case closeout / provenance:** Producer, activity, acquisition path, transformations and all upstream references remain resolvable or explicitly unavailable. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-354 — Formal evidence admission case closeout / scope:** The relation is limited to declared proposition, domain, assumptions, parameters, time, configuration and intended use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-355 — Formal evidence admission case closeout / trust:** Checker, kernel, libraries, axioms, oracles, compilers and other trusted components are enumerated to the assurance level claimed. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-356 — Formal evidence admission case closeout / evidence semantics:** Formal derivability, solver status, empirical support, model adequacy and factual truth remain distinct typed outcomes. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-357 — Formal evidence admission case closeout / uncertainty:** Missing, ambiguous, bounded, conditional, disputed and unknown conditions remain explicit; they are not silently upgraded. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-358 — Formal evidence admission case closeout / independence:** Repeated runs, shared tools, copied proofs and common-origin sources are not misrepresented as independent verification. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-359 — Formal evidence admission case closeout / governance:** Only the canonical owner may accept a status transition, promote knowledge, revise claims or authorize downstream use. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.
- **INV-599-360 — Formal evidence admission case closeout / history:** Every decision, invalidation, rejection, recheck, supersession and reopening retains an append-only, reconstructible history. This requirement is mandatory for the procedure's exact input/output relation; violation blocks the affected admission status and all stronger downstream claims.

## 11. Read-only audit projections

### VIEW-599-01 — case_overview

Case identity, exact target claim revision, formal result type, requested assurance tier, current case state and owner map.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-02 — artifact_integrity

Immutable bytes, digests, format, acquisition path, producer, signature state and integrity verification receipts.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-03 — artifact_taxonomy

Proof object, proof report, solver result, model, certificate, benchmark, execution log and human assertion classifications.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-04 — theorem_statement

Source declaration, elaborated target, proposition digest, namespace, parameters, universes, imports and environment.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-05 — claim_revision_binding

Exact AL-435 claim ID/revision, semantic fingerprint, source wording, match relation, mismatch and owner receipt.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-06 — formalization_dossier

AL-598 dossier version, AL-597 interpretation, source spans, loss ledger, assumptions and preservation obligations.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-07 — support_relation

Typed direction from formal result to claim, relation semantics, premises, conditions and unresolved relation.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-08 — scope_match

Domain, quantifier, time, population, configuration, units, excluded cases and conclusion ceiling.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-09 — assumption_dependencies

Axioms, hypotheses, parameters, imported lemmas, environmental assumptions, oracles and transitive dependencies.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-10 — trusted_base

Kernel, checker, elaborator, compiler, plugins, libraries, external tools, hardware and human trusted steps.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-11 — checker_receipts

Exact checker identity, version, proof input digest, target digest, environment digest, acceptance and warnings.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-12 — independent_checker

Distinct checker implementations, common-mode dependencies, comparison results and residual trust.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-13 — solver_results

SAT/UNSAT/UNKNOWN, raw logs, certificates, input digest, theory, options, timeout and proof-check state.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-14 — model_witnesses

Model/countermodel, decoded symbols, formal interpretation, witness validity and real-world realizability status.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-15 — boundedness

Search bounds, completeness thresholds, finite domains, reductions, resource limits and unboundedness prohibition.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-16 — formal_empirical_boundary

Formal theorem, model proposition, implementation property, empirical proposition and missing bridge obligations.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-17 — premise_evidence

Every factual/environmental premise, evidence revision, AL-041 package, support status and missing premise.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-18 — semantic_bridge

Original source → AL-597 interpretation → AL-598 dossier → theorem target with exact versions and broken links.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-19 — applicability

Approved scope, configuration, environment, exclusions, transfer conditions and expiry.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-20 — formal_conflicts

Counterproof, counterexample, model inconsistency, failed attempt, empirical conflict and AL-521 handoff.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-21 — circularity

Dependency cycles, self-support, common-origin evidence, guarded recursion and unresolved circular justification.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-22 — support_profile

Separate dimensions for proof, trust, scope, assumptions, semantic bridge, premise evidence and model adequacy.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-23 — epistemic_proposal

Proposed AL-435 claim update, current state, rationale, owner decision, dissent and no-write boundary.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-24 — evidence_handoff

AL-050 canonical evidence IDs, provenance receipt, lifecycle state, retry events and availability.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-25 — candidate_handoff

AL-588 candidate identity, applicability, review state, promotion authority and exact approval event.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-26 — scientific_handoff

AL-041 conclusion input, empirical validation, model adequacy, uncertainty, risk and scope.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-27 — implementation_binding

Source/binary/build/deployment identity, refinement map, compiler and implementation correspondence.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-28 — invalidation_graph

Changed dependency, affected descendants, invalidation class, revalidation requests and historical receipts.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-29 — toolchain_history

Old/new prover, kernel, checker, libraries, plugins, format, compatibility and recheck disposition.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-30 — revocation_history

Revocation event, basis, affected claims, preserved artifact, owner notifications and reassessment.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-31 — reproduction_bundle

Pinned manifest, commands/options, exact inputs, toolchain, logs, missing artifacts and reviewer reproduction.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-32 — disclosure_controls

License, privacy, confidentiality, export, redaction derivatives and permitted audience.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-33 — owner_adjudication

Required owner, decision authority, submitted package, receipt, unresolved jurisdiction and escalation.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-34 — explanation

Plain-language conclusion, proof target, assumptions, trust boundary, limitations and forbidden extrapolations.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-35 — closeout

Final case status, outstanding obligations, handoffs, retention, expiry, reopen triggers and audit history.

**Read-only contract:** expose exact immutable IDs and revisions, evidence provenance, scope, assumptions, trust dependencies, result semantics, unresolved limitations, owner receipts and invalidation history. The view cannot mutate AL-435 epistemic state, AL-050 evidence records, AL-113 World Model, AL-588 promotion state or AL-575/586 action state.

### VIEW-599-36 — cross_owner_event_ledger

Request IDs, idempotency keys, owner event IDs, pending/acknowledged/rejected handoffs, retry attempts, partial completion, causal order and immutable receipts across AL-435, AL-050, AL-588, AL-041 and AL-521.

**Read-only contract:** display each owner event as a separate fact, distinguish submitted from acknowledged and accepted, preserve partial failures, and never infer global atomic commit from local success.

## 12. Failure vocabulary

- `RECEIVED`: artifact has an immutable intake record; no validity is implied.
- `INTEGRITY_CHECKED`: captured bytes match the declared digest.
- `TARGET_BOUND`: exact formal theorem/property and environment are identified.
- `PROOF_CHECKED`: identified checker accepted the exact proof object for the exact target.
- `CONDITIONAL`: result depends on explicit assumptions or axioms.
- `FORMAL_ONLY`: formal relation exists but empirical/world bridge is absent.
- `BOUNDED_ONLY`: result is limited to declared finite bounds.
- `CLAIM_LINK_PROPOSED`: typed claim relation awaits AL-435 owner decision.
- `EVIDENCE_REGISTERED`: canonical AL-050 evidence receipt exists.
- `CANDIDATE_SUBMITTED`: AL-588 candidate receipt exists; promotion is separate.
- `QUALIFIED`, `DISPUTED`, `REJECTED`, `REVOKED`, `STALE`, `INCONCLUSIVE`, `BLOCKED`, `UNAVAILABLE` and `OPEN` are explicit outcomes, not silent fallbacks.

A procedure failure must preserve its diagnostic record, input revisions and recovery path. Retrying creates a new attempt event; it does not overwrite the failed attempt.

## 13. Acceptance criteria for this documentary stage

- All 36 procedures specify purpose, inputs, operations, outputs, failure/recovery and verification obligations.
- All 360 invariants are unique, contiguous and mapped to a procedure.
- All 36 read-only projections expose the relevant source IDs, owner receipts and conclusion limits.
- All 144 validation scenarios are registered as NOT_STARTED until actually executed.
- Formal result types and support relations are distinct and typed.
- Proof target, AL-435 claim revision, AL-598 dossier and premise evidence are bound by immutable revisions.
- Trust dependencies, axioms, assumptions, oracles and checker identity are explicitly represented.
- No proof result can directly mutate AL-435, AL-050, AL-113 or AL-588.
- Empirical, physical and implementation claims require their own owner evidence.
- All prior results remain tied to exact historical inputs and can be invalidated/reassessed without deletion.
- README and research index registrations are present.
- No GitHub Actions workflow is added or invoked.

## 14. Maturity and implementation boundary

**L1 documentary specification only.** This stage does not implement a proof checker, theorem prover, SAT/SMT solver, certificate verifier, formal evidence database, epistemic claim store, provenance graph, SQL migration, cross-owner event broker, automated promotion service or physical/empirical validation. All validation scenarios remain NOT_STARTED until locally executed. The existence of this document, procedures, invariants, projections or test plans is not evidence that any runtime capability exists.

## 15. Research dossier

See Research 187. Research sources inform the formal trust and proof-evidence contract; they do not establish that IThink has adopted or implemented any external prover, checker or proof format.
