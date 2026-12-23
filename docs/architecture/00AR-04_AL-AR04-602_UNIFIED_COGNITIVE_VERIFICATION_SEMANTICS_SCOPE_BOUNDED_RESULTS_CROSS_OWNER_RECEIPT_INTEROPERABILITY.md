# AL-AR04-602 — Unified Cognitive Verification Semantics, Scope-Bounded Results and Cross-Owner Receipt Interoperability

**Stage:** AL-AR04-602  
**Series:** AL-AR04-600 → AL-AR04-601 → AL-AR04-602  
**Repository:** creator-m1r/IThink  
**Status:** L1 documentary architecture specification; no runtime behavior is claimed.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`. This specification is additive and does not replace, shorten or rewrite canonical owner specifications.

## 1. Architectural purpose

The unified cognitive system consumes assurance results produced by different scientific, engineering, formal, measurement, software, learning and operational owners. Those results are not semantically interchangeable. A checked formal proof, a passing software test, a calibrated instrument, a validated physical model, a reproduced experiment, an inspection report and an intended-use qualification each establish different propositions under different conditions.

AL-602 specifies the narrow interoperability layer that preserves those distinctions when multiple owner-native receipts are presented together to one Cognitive Identity and its downstream reasoning functions. It answers:

- What exact claim, requirement, target and revision does each receipt address?
- What kind of assurance was actually performed?
- Which canonical owner issued the result and which owner retains authority?
- Which criteria, method, environment, scope, assumptions and exclusions were covered?
- Which native verdict and uncertainty semantics must remain visible?
- Can multiple receipts be composed for one declared requirement without inventing a global verdict?
- Which results are stale, revoked, conflicting, incomplete, out of scope or not comparable?
- What can a downstream consumer safely infer, and what remains explicitly unestablished?

**Central rule:** a verification receipt is a bounded, owner-issued statement about a specific subject, criterion, method, scope, configuration, evidence set and time. Transporting or composing receipts does not make the underlying claim true, does not increase evidence independence, does not promote knowledge, and does not authorize an action.

## 2. Scope and strict non-goals

AL-602 owns:
- a version-pinned interoperability request and owner-routing record;
- preservation of owner-native verification meanings, schemas and verdicts;
- typed mapping between non-equivalent assurance vocabularies;
- criterion, target, configuration, scope, method and temporal binding;
- read-only compatibility and composite receipt projections;
- explicit unknown, partial, conflict, stale, revoked and not-comparable states;
- scoped receipt handoffs to existing decision, epistemic, evidence, memory and learning owners;
- auditability of mappings and protection against status inflation.

AL-602 does **not** own or implement:
- a generic verification case, verifier independence assessor, independent reproduction engine or verification dossier — AL-049;
- scientific result interpretation, statistical analysis, model adequacy, scientific conclusion calibration or CCP — AL-041;
- claim-to-reality correspondence or evidence-route qualification — AL-512;
- formal proof execution, theorem proving, SAT/SMT, proof checking or solver trust — AL-584;
- source-to-formalization fidelity — AL-598;
- formal evidence admission and proof provenance — AL-599;
- cumulative study appraisal, evidence dependency graph or synthesis — AL-520;
- evidence accumulation, reliability appraisal and belief revision — AL-479 / AL-097;
- contradiction episodes and contextual reconciliation — AL-521;
- epistemic claim identity and status — AL-435;
- evidence provenance and memory consolidation — AL-050 / AL-182 / AL-183;
- uncertainty, risk or abstention calculation — AL-107 / AL-601;
- forecast/outcome attribution or calibration — AL-507;
- candidate knowledge or skill promotion — AL-588;
- global planning or runtime orchestration — AL-101 / AL-028;
- physical action authorization or execution — AL-575 / AL-586.

If an owner specification changes, AL-602 records a new mapping revision and requests owner review. It does not redefine the owner's algorithm or silently become its substitute.

## 3. Canonical owner matrix

| Assurance dimension | Canonical owner | AL-602 responsibility |
|---|---|---|
| Verification-case lifecycle, verifier independence, reproduction, coverage and dossier | AL-049 | Import exact owner receipt and limitations |
| Scientific interpretation, statistical validity, model adequacy, replication and calibrated conclusions | AL-041 | Preserve CCP semantics and scope |
| Claim-to-reality correspondence and evidence-route qualification | AL-512 | Preserve correspondence decision receipt |
| Formal proof execution and checker result | AL-584 | Carry proof result only as owner-native evidence |
| Source-to-formalization fidelity and semantic-loss record | AL-598 | Preserve assumptions and fidelity limitations |
| Formal evidence admission and proof provenance | AL-599 | Carry admission proposal/result without promotion |
| Cumulative evidence synthesis and study appraisal | AL-520 | Preserve synthesis dossier and certainty qualification |
| Evidence accumulation and source-dependence assessment | AL-479 / AL-097 | Preserve evidence assessment and dependence |
| Contradiction episodes | AL-521 | Route conflicting receipts; no local resolution |
| Epistemic claim identity/status | AL-435 | Submit references only |
| Evidence provenance and knowledge lifecycle | AL-050 / AL-182 / AL-183 | Reuse canonical lineage and lifecycle references |
| Uncertainty, risk and restraint | AL-107 / AL-601 | Carry native uncertainty and risk references |
| Forecast/outcome calibration | AL-507 | Preserve cohort, evaluator and calibration receipts |
| Knowledge/skill candidate promotion | AL-588 | Submit candidates only |
| Planning/runtime | AL-101 / AL-028 | Provide read-only premise packet |
| Action authorization/execution | AL-575 / AL-586 | Never authorize or execute |

The owner matrix is a routing contract, not a transfer of authority. An owner may issue a receipt only within its declared scope and delegated authority. A downstream consumer cannot reinterpret a receipt to expand that authority.

## 4. Normative distinctions

### 4.1 Verification is not validation

Verification establishes whether a specified requirement or specification was met by the examined subject using the declared method. Validation addresses whether the subject satisfies the intended use and stakeholder need in the relevant environment. A passing verification result cannot be promoted to validation without the corresponding owner evidence.

### 4.2 Calibration is not independent validation

Calibration establishes a relationship to references or outcomes under a specified procedure. It does not, by itself, establish suitability for every intended use, independent predictive validity or correctness of the underlying theory.

### 4.3 Formal proof is conditional

A checked proof establishes a formal proposition relative to its formal statement, assumptions, axioms, definitions, checker and trusted computing base. It does not establish empirical premise truth, source fidelity, model adequacy or physical-world correspondence.

### 4.4 Replication, reproduction and reanalysis differ

Replication uses new evidence or a new evidence-generating run to assess whether a result recurs. Reproduction re-executes a specified analysis using the original data and method. Reanalysis changes a method or assumptions and must be recorded as such. A rerun of the same cached output is none of these.

### 4.5 Inspection, demonstration and test are method classes

Each can support a bounded verification or validation claim. The method name alone does not establish coverage, independence, validity or adequacy. The criterion and evidence must show what the method actually assessed.

### 4.6 Qualification is use-specific

Qualification means that an owner-approved set of entry criteria was met for a declared use and configuration. It is not a universal certification of the object or a permission to deploy, operate or act.

### 4.7 Receipt acceptance is not claim acceptance

AL-602 may accept a receipt as a correctly routed, version-pinned and semantically preserved transport artifact. The underlying claim's epistemic status remains with AL-435 and the relevant evidence/knowledge owners.

## 5. Data and contract model

All records are append-only and version-pinned. A changed interpretation creates a new revision with an explicit predecessor; it never mutates a prior owner verdict.

### 5.1 VerificationInteroperabilityRequest (VIR)

`request_id, request_revision, requester, requester_authority_ref, intended_consumer, intended_use, target_claim_ref, target_ref, required_assurance_dimensions[], expected_owner_routes[], requested_scope, requested_at, access_policy_ref, correlation_id, status, supersedes`.

### 5.2 PinnedClaimTargetBinding (PCTB)

`binding_id, claim_id, claim_revision, target_id, target_revision, target_type, semantic_proposition, canonical_owner, identity_receipts[], unresolved_identity_alternatives[], correspondence_scope, binding_status`.

### 5.3 TypedVerificationMeaning (TVM)

`meaning_id, native_type, native_definition_ref, owner_id, owner_schema_version, method_class, criterion_class, requested_type, compatibility_relation, mapping_policy_revision, rationale, unclassified_components[]`.

### 5.4 OwnerNativeReceipt (ONR)

`receipt_id, issuer_owner, issuer_identity, native_schema_id, native_schema_version, native_status, native_verdict_text, native_findings[], criterion_refs[], subject_baseline_ref, scope_ref, method_ref, environment_ref, evidence_manifest_ref, evaluator_independence_ref, uncertainty_refs[], assumptions[], exclusions[], limitations[], residual_risk_refs[], issued_at, valid_from, valid_until, source_revision, integrity_ref, revocation_ref, supersedes_ref`.

The complete native owner record remains authoritative. AL-602 stores references and the minimum immutable snapshot required by approved access and retention policies; it does not become a second evidence store.

### 5.5 ScopeVector (SV)

`scope_id, target_revision, claim_scope, population_or_instance, environment, operating_mode, time_interval, data_domain, method_domain, intended_use, excluded_conditions[], dimension_evidence[], unknown_dimensions[], scope_revision`.

### 5.6 StatusMappingRecord (SMR)

`mapping_id, owner_schema_version, native_status, consumer_status, mapping_relation, semantic_preservation_rationale, prohibited_inferences[], information_loss[], approval_ref, mapping_revision, effective_interval`.

Allowed mapping relations include EXACT_SEMANTIC_VIEW, NARROWER_VIEW, QUALIFIED_VIEW, NO_MAPPING and NOT_COMPARABLE. A mapping may not widen the source claim.

### 5.7 CriterionCoverageProjection (CCP)

`coverage_id, criterion_ref, owner_native_state, coverage_state, evidence_refs[], exclusions[], scope_ref, unresolved_reason, owner_receipt_ref`.

### 5.8 CompositeVerificationReceiptSet (CVRS)

`composite_id, request_ref, child_receipt_refs[], owner_routes[], type_compatibility_matrix, scope_compatibility_matrix, criterion_coverage_refs[], conflicts[], stale_or_revoked_refs[], unresolved_dimensions[], composition_contract_ref, scoped_completion_state, created_at, revision`.

The composite has no global truth score, no generic confidence field and no universal PASS. It is a read-only view over independently owned receipts.

### 5.9 ReceiptLifecycleEvent (RLE)

`event_id, receipt_ref, event_type, issuer, reason, event_time, ingest_time, prior_revision, successor_revision, affected_composite_refs[], provenance_ref, replay_ref`.

### 5.10 VerificationInteroperabilityEnvelope (VIE)

`envelope_id, request_ref, pinned_claim_target_binding, native_receipts[], semantic_mappings[], scope_assessments[], criterion_coverage[], uncertainty_refs[], residual_risk_refs[], conflicts[], owner_response_ledger, composite_receipt_set, explanation_ref, downstream_handoff_refs[], unresolved_frontier[], closure_record_ref, envelope_revision`.

VIE is a transport and audit envelope only. It cannot issue or change a native verdict, claim status, scientific conclusion, proof result, calibration result, knowledge item or action permission.

## 6. Status model and non-equivalence

### 6.1 Receipt transport status

`RECEIVED, UNREADABLE, SCHEMA_UNRESOLVED, IDENTITY_UNRESOLVED, MAPPING_PENDING, MAPPED, PARTIAL, WAITING_OWNER, TIMED_OUT, ACCESS_RESTRICTED, QUARANTINED, SUPERSEDED, REVOKED, REPLAY_BLOCKED`.

### 6.2 Native verdict status

The native status is preserved verbatim. It is not replaced by AL-602's transport status.

### 6.3 Scope and compatibility status

`EXACT_MATCH, REQUESTED_SCOPE_SUBSET, QUALIFIED_OVERLAP, TRANSFER_UNASSESSED, OUT_OF_SCOPE, NOT_COMPARABLE, SCOPE_INCOMPLETE, SCOPE_CONFLICT`.

### 6.4 Requirement-scoped completion

A consumer may request a completion state only when a predeclared requirement contract identifies all required owner receipts and a valid logical relation. A conjunctive requirement is complete only if every required criterion is satisfied within compatible scope. A failed or unknown hard criterion cannot be offset by unrelated passing criteria.

### 6.5 Prohibited global statuses

AL-602 does not emit `UNIVERSALLY_VERIFIED`, `TRUE`, `SAFE`, `CERTIFIED_FOR_ALL_USES`, `FULLY_VALIDATED` or `ACTION_AUTHORIZED`. Such labels are semantically unbounded and outside the authority of this stage.

## 7. End-to-end interoperability protocol

1. Register the intended use and requester authority before inspecting verdicts.
2. Pin the exact claim, target, revisions and canonical owner.
3. Classify each requested assurance dimension.
4. Resolve the owner-native schema and status vocabulary.
5. Bind target baseline, criterion, method, environment and scope.
6. Import the owner-native receipt without rewriting its meaning.
7. Import independence, provenance, uncertainty, assumptions, exclusions and residual risk as owner references.
8. Map the native status through a versioned, reviewed, non-strengthening mapping.
9. Compare requested and verified scopes dimension by dimension.
10. Detect category errors between verification, validation, calibration, proof, replication, reproduction and qualification.
11. Compose receipts only under a declared consumer requirement contract.
12. Route contradictions, revocations and stale dependencies to their canonical owners.
13. Publish a read-only composite projection and unresolved frontier.
14. Hand off only the exact owner receipts and limitations to the downstream consumer.
15. Preserve request, mapping, replay, owner response and closure history.

## 8. Failure taxonomy and recovery

- **TYPE_MISMATCH:** requested assurance differs from native result; retain both and route to the proper owner.
- **STATUS_INFLATION:** mapping strengthens native semantics; reject mapping and restore prior approved version.
- **SCOPE_LEAKAGE:** receipt reused outside its verified scope; block broader use and request owner assessment.
- **BASELINE_DRIFT:** target changed; preserve old receipt and request new owner evaluation.
- **CRITERION_SUBSTITUTION:** acceptance criterion changed after result; create a new criterion revision and AL-600 impact case.
- **OWNER_AMBIGUITY:** multiple or missing owners; stop routing and request architecture resolution.
- **EVIDENCE_GAP:** source is inaccessible, revoked or incomplete; preserve the gap and do not reconstruct from summaries.
- **UNCERTAINTY_LOSS:** uncertainty fields or assumptions are dropped; reject mapping and restore AL-601 references.
- **RECEIPT_CONFLICT:** owner receipts disagree; create AL-521 conflict handoff without local adjudication.
- **STALE_RECEIPT:** target, method, calibration, schema or validity trigger changed; mark stale and request owner revalidation.
- **DUPLICATE_DELIVERY:** exact same owner event arrives again; idempotently link delivery, do not increase evidence count.
- **LATE_RESPONSE:** delayed receipt arrives after request revision changed; preserve as historical and require current owner mapping.
- **ACCESS_RESTRICTION:** source data cannot be disclosed; expose only permitted metadata and explain unavailable fields.
- **REPLAY_FAILURE:** pinned source/schema/mapping unavailable; preserve incomplete history and block deterministic replay.
- **COMPOSITE_INCOMPLETENESS:** one or more required owner receipts missing; do not publish a complete requirement result.
- **UNAUTHORIZED_HANDOFF:** consumer lacks permission or attempts to use receipt as action authority; deny and log the attempt.

## 9. Security, governance and authority

Receipt contents, documents, logs, tool outputs and owner attestations are untrusted data until the canonical owner has qualified them. They cannot alter system policy or instructions. The receipt may contain malicious prompt text or injected instructions; such content is treated as evidence payload, never executable instruction.

Access control, privacy, licensing, confidentiality, retention and deletion obligations are inherited from the source owner. AL-602 must not duplicate restricted evidence into a less protected store. Every query and export records requester, purpose, fields disclosed, policy revision and source receipt references.

No composite receipt may bypass:
- AL-435 for epistemic claim state;
- AL-050 for durable knowledge consolidation;
- AL-521 for contradiction resolution;
- AL-588 for candidate knowledge/skill promotion;
- AL-107 for risk and abstention;
- AL-101 for planning;
- AL-575 for action authorization;
- AL-586 for execution governance.

## 10. Required read-only projections

The companion invariant/view register defines 37 projections. Every projection is read-only, pinned to a request and owner revision, and must display its unknown frontier. No projection writes to a canonical owner.

## 11. Validation programme

The companion validation plan defines 148 scenarios across type confusion, status inflation, scope mismatch, stale/revoked receipts, cross-owner composition, concurrency, privacy, security, downstream handoff and recovery. Every scenario remains NOT_STARTED until actual execution evidence is recorded.

## 12. Research basis and limits

Research 190 draws on NASA systems engineering distinctions between verification and validation; NASA-STD-7009B model/simulation credibility lifecycle; FDA's risk-informed credibility framework for computational modeling and simulation; ASME V&V 40; ISO/IEC 17025 competence, impartiality and consistent laboratory operation; NASA IV&V independence dimensions; NIST AI RMF testing and independent review; and NIST systems security engineering traceability and objective evidence.

These sources are context-specific standards and guidance, not a universal ontology or proof that IThink implements the referenced practices. Their definitions and frameworks must be applied only within their declared domains and versions. AL-602 is an architectural interoperability specification, not a conformity assessment or certification.

## 13. Maturity and implementation boundary

**Maturity: L1 documentary specification.** This stage defines contracts, owner boundaries, procedures, invariants, projections and validation scenarios. It does not implement a runtime receipt broker, verifier, test runner, evidence graph, cryptographic trust service, database, SQL migration, API, scheduler, model, calibration service, theorem prover, risk engine or actuator integration. It does not execute any empirical, scientific, formal, laboratory or engineering verification.

No GitHub Actions workflow is added or invoked. No CI result is claimed.

## 14. Procedure register

### AL602.01 — Register a verification-interoperability request

**Purpose.** Open a bounded request to consume one or more already-issued owner-native verification receipts. The request asks what those receipts establish for a named downstream purpose; it does not initiate a new verification campaign.

**Inputs.** requester identity and authority; intended consumer and purpose; exact claim or requirement; known owner receipt references; requested time horizon; privacy and access classification; parent case and correlation identifiers.

**Operations.**
1. Validate requester permissions.
2. Create an immutable request ID.
3. Record the purpose before inspecting verdicts.
4. Enumerate required owner domains.
5. Identify whether the request is exploratory, engineering, scientific, formal, learning or decision-support.
6. Reject any instruction to turn receipt aggregation into automatic truth or action authorization..

**Output.** VerificationInteroperabilityRequest with request revision, intended-use statement, required domains, access policy, initial unresolved fields and correlation IDs.

**Failure and recovery.** Unauthorized or underspecified requests are BLOCKED; preserve the attempted request and missing fields; request the minimum additional authorization or scope definition; do not infer intended use from a receipt title.

**Verification obligation.** A second operator can reconstruct why the interoperability request exists, who requested it, which purpose and scope were pinned, and which owner receipts were known at creation.

### AL602.02 — Identify the exact claim and target under assessment

**Purpose.** Bind the requested verification meaning to one exact claim revision, artifact, system, model, method, process, physical instance or proposition. Similar names and mutable aliases are insufficient.

**Inputs.** claim ID and revision; target ID and revision; owner identity; target type; semantic proposition; intended-use context; identity and correspondence receipts where required.

**Operations.**
1. Resolve canonical identity through the owning registry.
2. Distinguish claim identity from artifact identity and physical instance identity.
3. Bind composite claims to their declared children.
4. Preserve unresolved identity alternatives.
5. Request AL-435 claim identity, AL-512 correspondence or AL-513 representation correspondence where applicable..

**Output.** PinnedClaimTargetBinding with exact revisions, identity evidence, unresolved alternatives and canonical owner.

**Failure and recovery.** Alias collision, missing revision, ambiguous referent or unresolved composite target yields NOT_RESOLVED; do not select a latest alias or infer identity from text similarity; request canonical owner resolution.

**Verification obligation.** The binding points to immutable identities and revisions; all alternatives and unresolved references remain visible.

### AL602.03 — Classify the native verification semantic type

**Purpose.** Determine what kind of assurance statement the source receipt actually makes, without mapping it to a generic PASS.

**Inputs.** owner receipt type; native method; target and claim; criterion; intended use; source owner schema; evidence method description.

**Operations.**
1. Classify as requirement verification, intended-use validation, calibration, qualification, formal proof checking, empirical replication, computational reproduction, inspection, demonstration, measurement traceability, source authenticity, semantic fidelity, model credibility or another explicitly registered type.
2. Allow multiple orthogonal types.
3. Mark unknown types UNKNOWN and incompatible types NOT_COMPARABLE..

**Output.** TypedVerificationMeaning with source-native vocabulary, classification rationale, type version and unclassified remainder.

**Failure and recovery.** Ambiguous or mixed semantics remain UNCLASSIFIED or MULTI_TYPE_PENDING; do not choose a type from words such as verified, validated, certified or proven alone; ask the canonical owner.

**Verification obligation.** A reviewer can trace every assigned type to owner-defined meaning and source evidence; type inference never silently changes a native label.

### AL602.04 — Resolve the canonical owner and authority for each type

**Purpose.** Route every verification meaning to the component that owns the underlying method, result and decision authority.

**Inputs.** typed verification meaning; claim type; target domain; owner registry snapshot; source receipt issuer; integration contract versions.

**Operations.**
1. Resolve the owner for the specific verification dimension.
2. Distinguish receipt issuer, method operator, claim owner, evidence owner, reviewer and downstream consumer.
3. Record delegated authority and limits.
4. If multiple dimensions exist, create separate owner routes rather than inventing a super-owner..

**Output.** OwnerRoutingMap with one route per assurance dimension, owner revision, receipt issuer, required response and authority limitations.

**Failure and recovery.** Unknown owner, overlapping ownership or unrecognized delegated authority is BLOCKED and escalated to architecture governance; never self-assign the owner or substitute AL-602 for it.

**Verification obligation.** Every assurance dimension has a canonical owner or an explicit unresolved owner; no receipt is accepted under an inferred authority.

### AL602.05 — Pin the owner-native receipt schema and version

**Purpose.** Preserve the exact schema under which the source owner issued its receipt, including enumerations and semantics that may later change.

**Inputs.** owner ID; receipt ID; schema identifier and version; schema registry reference; issue time; source revision; owner signature or attestation reference if provided.

**Operations.**
1. Resolve the exact schema version.
2. Preserve native field names and status values.
3. Record schema migration lineage separately.
4. Prohibit coercion into the newest schema without a versioned mapping.
5. Retain raw owner receipt reference and integrity digest..

**Output.** PinnedOwnerReceiptSchema with schema version, native status vocabulary, mapping version and unresolved fields.

**Failure and recovery.** Missing schema version, unknown enum, unsupported field or incompatible migration makes the receipt SCHEMA_UNRESOLVED; preserve raw content and request owner clarification.

**Verification obligation.** Replay with the pinned schema yields the same interpretation; a future schema update cannot silently rewrite the old receipt.

### AL602.06 — Pin the verified subject and configuration baseline

**Purpose.** Establish which exact subject version the owner examined; a result for one revision cannot silently transfer to a changed artifact or model.

**Inputs.** target revision; commit/build/model/dataset/configuration IDs; hardware and environment references; owner-native baseline; supersession and change events.

**Operations.**
1. Bind every subject component that can affect the result.
2. Distinguish immutable artifact hash from runtime identity.
3. Include dependencies, firmware, weights, data snapshot, parameter configuration, feature flags and physical configuration as applicable.
4. Preserve partial baselines and unknown dependencies..

**Output.** SubjectBaselineBinding with exact revision set, hashes or owner references, configuration closure and unresolved dependencies.

**Failure and recovery.** Incomplete or moving baseline is BASELINE_INCOMPLETE; prohibit a current-version claim; request a fresh owner receipt or narrow the conclusion to the pinned historical subject.

**Verification obligation.** A reviewer can reconstruct the exact subject examined without relying on a mutable branch, tag or product name.

### AL602.07 — Bind each receipt to an explicit requirement or criterion

**Purpose.** Ensure a verdict answers a defined criterion rather than being treated as an unrestricted quality label.

**Inputs.** requirement ID and revision; acceptance criterion; threshold and unit where applicable; verification method; criterion owner and approval; exceptions and waiver references.

**Operations.**
1. Preserve the criterion's wording and semantic type.
2. Distinguish normative requirement, empirical target, statistical criterion, proof obligation, calibration acceptance and intended-use expectation.
3. Verify that the receipt actually addresses it.
4. Map one receipt to many criteria only with explicit coverage evidence..

**Output.** CriterionBinding with criterion identity, exact wording, type, scope, evidence links and coverage status.

**Failure and recovery.** Missing criterion, changed criterion, ambiguous wording or post-result criterion substitution yields CRITERION_UNBOUND; retain historical criterion and route changes through AL-600.

**Verification obligation.** Every verdict is traceable to a criterion fixed by its owner; no success label floats free of a requirement.

### AL602.08 — Construct the scope vector for every receipt

**Purpose.** Make the bounded meaning of the result explicit across target, population, context, environment, operating conditions, time and use.

**Inputs.** claim scope; target configuration; population or sample; environment; operational mode; time interval; model and data domain; intended use; excluded cases.

**Operations.**
1. Create a typed scope vector.
2. Distinguish tested scope from intended scope.
3. Record units, geography, population, operating envelope, software/hardware revisions, environmental conditions and temporal horizon.
4. Identify unsupported extrapolation.
5. Preserve scope components that the owner marks unknown..

**Output.** ScopeVector with dimension-level values, evidence, uncertainty, exclusions and scope completeness.

**Failure and recovery.** Missing or contradictory scope dimensions produce SCOPE_INCOMPLETE or SCOPE_CONFLICT; do not widen scope by analogy or treat an empty scope as universal.

**Verification obligation.** The receipt can be queried for a narrower or broader use without silently changing its declared scope.

### AL602.09 — Record the method identity and method status

**Purpose.** Bind the result to the method actually used, including version, implementation, deviations and method limitations.

**Inputs.** method ID and revision; protocol; standard or procedure; implementation; toolchain; parameters; deviations; method validation status.

**Operations.**
1. Record method family, exact revision, execution parameters, deviations, method suitability and owner-native method approval.
2. Distinguish method identity from method correctness.
3. Preserve alternative methods and failed method attempts..

**Output.** MethodBinding with method identity, protocol version, implementation references, parameter set, deviations and owner qualification.

**Failure and recovery.** Unknown method version, undocumented deviation or method not approved for intended scope is METHOD_UNRESOLVED; preserve result as historical evidence only.

**Verification obligation.** An independent consumer can identify what method was used and whether it was qualified for the stated purpose.

### AL602.10 — Bind the execution environment and configuration

**Purpose.** Preserve environmental conditions necessary to interpret, reproduce or limit the result.

**Inputs.** environment fingerprint; operating system; runtime; hardware; instruments; calibration state; dependencies; network/service dependencies; randomization and nondeterminism declarations.

**Operations.**
1. Bind environment components by immutable IDs or owner references.
2. Record clock/time basis, hardware variability, instrument status, dependency versions, external services and known nondeterminism.
3. Distinguish environment equivalence from environment similarity..

**Output.** EnvironmentBinding with fingerprint, configuration closure, time basis, external dependencies and nondeterminism profile.

**Failure and recovery.** Missing environment details are explicitly UNKNOWN; exact reproducibility must not be claimed; request owner-scoped reproduction or qualify the result as environment-limited.

**Verification obligation.** The environment record is sufficient to explain which differences may invalidate transfer of the result.

### AL602.11 — Import evaluator independence as an owner-native qualification

**Purpose.** Carry independence information from the canonical verification owner without inventing a second independence assessor.

**Inputs.** verifier identity and role; developer/operator identity; organizational and technical relationships; access path; conflict disclosures; AL-049 VerificationCase reference when applicable.

**Operations.**
1. Import technical, managerial, financial, organizational and informational independence dimensions as supplied by AL-049 or relevant domain owner.
2. Preserve SELF_CHECK_ONLY, LIMITED_INDEPENDENCE and unknown states.
3. Never infer independence from different usernames, teams or models..

**Output.** EvaluatorIndependenceReference with native assessment, owner, dimensions, conflict declarations and limitations.

**Failure and recovery.** Missing or unresolved independence remains UNKNOWN; do not upgrade a self-check or limited review to independent verification; route assessment to AL-049 or domain owner.

**Verification obligation.** The imported independence status is exactly the owner-issued status and retains its limitations.

### AL602.12 — Attach source evidence and provenance references

**Purpose.** Connect the receipt to the evidence it cites without copying, reappraising or creating a second provenance store.

**Inputs.** source evidence IDs; owner evidence manifest; hashes; provenance and lineage references; capture timestamps; retention/access classifications.

**Operations.**
1. Preserve exact source IDs and immutable revisions.
2. Request AL-050/AL-182/AL-183/AL-512 lineage references.
3. Distinguish primary evidence from summaries, derived reports and attestations.
4. Retain inaccessible or expired evidence as explicit gaps..

**Output.** EvidenceReferenceSet with native owner references, lineage closure status, integrity references and access limitations.

**Failure and recovery.** Dangling, inaccessible, revoked or incomplete provenance produces EVIDENCE_REFERENCE_GAP; do not reconstruct missing source material from a summary or repeated citation.

**Verification obligation.** Each receipt statement can be traced to owner evidence without duplicating source storage.

### AL602.13 — Attach uncertainty and limitation references without recalculation

**Purpose.** Carry uncertainty semantics into the verification receipt while leaving uncertainty classification, calibration and risk assessment to their owners.

**Inputs.** AL-601 uncertainty envelope references; AL-107 uncertainty assessment; AL-507 calibration packet; method-specific uncertainty report; scope and limitations.

**Operations.**
1. Bind the exact uncertainty-envelope revisions.
2. Preserve native uncertainty types, assumptions, dependencies, units and missingness.
3. Separate uncertainty in the measurement, method, model, evaluator and scope.
4. Do not average or recalculate uncertainty..

**Output.** UncertaintyReferenceSet with exact owner revisions and unassessed dimensions.

**Failure and recovery.** Missing uncertainty references remain NOT_ASSESSED; incompatible envelopes remain NOT_COMPARABLE; request AL-601/AL-107/AL-507 owner response where required.

**Verification obligation.** No uncertainty type, value or qualification is lost, strengthened or recalculated by the interoperability layer.

### AL602.14 — Capture the native owner verdict without reinterpretation

**Purpose.** Store the original owner verdict and its rationale before any mapping or composition occurs.

**Inputs.** raw receipt; owner status; verdict rationale; findings; exception list; scope; criteria; evidence and reviewer references.

**Operations.**
1. Capture exact native status, text, structured findings, decision timestamp and owner revision.
2. Preserve signed or attested source as a reference.
3. Store an immutable raw snapshot or owner-provided digest.
4. Separate transport receipt from substantive verdict..

**Output.** NativeVerdictSnapshot with raw status, rationale, findings, exceptions, owner revision and integrity reference.

**Failure and recovery.** Malformed, partial or inaccessible native receipt is RECEIPT_UNREADABLE; do not infer a verdict from comments, color, filename or HTTP success.

**Verification obligation.** Round-trip display reproduces the owner-native verdict and all substantive qualifiers exactly.

### AL602.15 — Map native statuses through a versioned non-equivalence table

**Purpose.** Translate owner statuses only for a named consumer and purpose, while preserving the original status and proving that no stronger semantics are introduced.

**Inputs.** native status vocabulary; schema version; consumer vocabulary; mapping policy; intended use; owner-approved mapping constraints.

**Operations.**
1. Create an explicit mapping entry per native status.
2. Allow one-to-many or no mapping.
3. Distinguish PASS, PASS_WITH_LIMITATIONS, PARTIAL, FAIL, BLOCKED, INCONCLUSIVE, NOT_ASSESSED, NOT_APPLICABLE, REVOKED and SUPERSEDED only where source owner semantics support them.
4. Preserve native status alongside mapped status.
5. Require review for unknown labels..

**Output.** StatusMappingRecord with native value, mapped view, mapping version, rationale, loss profile and approval state.

**Failure and recovery.** No valid mapping yields UNMAPPED_NATIVE_STATUS; retain the raw status and prevent downstream systems from interpreting it as PASS; never use lexical similarity as equivalence.

**Verification obligation.** A reviewer can prove the mapping does not strengthen the native claim; every mapping is versioned and reversible to the source label.

### AL602.16 — Map criterion coverage without manufacturing completeness

**Purpose.** Represent exactly which acceptance criteria were covered and which remain untested, partially tested or out of scope.

**Inputs.** criterion list; owner coverage matrix; evidence references; exclusions; required/advisory classification; scope vector.

**Operations.**
1. Import criterion-level coverage.
2. Preserve HARD/REQUIRED/ADVISORY or owner-native priority semantics.
3. Distinguish no evidence from evidence of failure.
4. Identify shared evidence and gaps.
5. Calculate no aggregate completeness unless owner contract defines the operation..

**Output.** CriterionCoverageProjection with criterion-level states and explicit unknown frontier.

**Failure and recovery.** Missing criterion coverage is COVERAGE_UNKNOWN; a missing row cannot be treated as PASS or NOT_APPLICABLE; request corrected owner coverage matrix.

**Verification obligation.** Every required criterion remains visible and the projection never upgrades partial coverage to complete coverage.

### AL602.17 — Preserve assumptions, exclusions and limitations

**Purpose.** Ensure the result cannot be detached from assumptions that condition its validity.

**Inputs.** assumption set; applicability contract; exclusions; limitations; waiver and exception references; AL-598 formalization assumptions where relevant.

**Operations.**
1. Bind assumptions to exact revisions.
2. Distinguish assumptions used by the method from assumptions of the claim and assumptions of the intended use.
3. Preserve negative conditions, known blind spots and scope exclusions.
4. Route changed assumptions through AL-600 impact analysis..

**Output.** AssumptionLimitationBinding with exact references, dependency class and applicability status.

**Failure and recovery.** Missing assumptions or undocumented waiver produces ASSUMPTION_GAP; preserve prior owner receipt and request clarification; do not infer that omitted assumptions are absent.

**Verification obligation.** A downstream consumer can enumerate all declared assumptions and distinguish them from unrecorded unknowns.

### AL602.18 — Import residual risk and uncertainty qualifications as separate dimensions

**Purpose.** Keep verification result, residual risk, uncertainty and accepted exception distinct.

**Inputs.** owner residual-risk assessment; AL-107 risk receipt; exception register; uncertainty references; intended-use context; approver identity.

**Operations.**
1. Display residual risk separately from conformity verdict.
2. Preserve owner, acceptance authority, time limit and scope.
3. Distinguish risk accepted, risk estimated, risk unknown and risk not assessed.
4. Route decisions to AL-107 and authorized owner..

**Output.** ResidualRiskQualification with native owner records, acceptance limits, expiry and unresolved items.

**Failure and recovery.** Missing or unauthorized risk acceptance remains UNACCEPTED or UNKNOWN; a PASS cannot substitute for risk acceptance or action permission.

**Verification obligation.** No risk value or exception is inferred from a verification status; accepted risk remains owner- and scope-specific.

### AL602.19 — Assess temporal validity and freshness

**Purpose.** Determine whether a receipt remains relevant to the requested point in time and configuration without changing its historical truth.

**Inputs.** issue time; valid-from/to; observation time; receipt revision; target changes; standards changes; calibration and expiry records; supersession events.

**Operations.**
1. Separate issue time, evidence time, valid time, receipt ingestion time and consumer evaluation time.
2. Apply owner-declared expiry and change triggers.
3. Compare pinned target and criterion revisions.
4. Mark stale when required, not by arbitrary age alone..

**Output.** TemporalValidityAssessment with exact time basis, validity interval, trigger events and freshness state.

**Failure and recovery.** Unknown clock, missing validity or changed target yields TEMPORAL_VALIDITY_UNKNOWN or STALE; request owner revalidation; never silently refresh a receipt.

**Verification obligation.** A point-in-time query reconstructs what receipt was valid and known at that moment.

### AL602.20 — Check compatibility between requested and verified scopes

**Purpose.** Establish whether the requested use is contained in the owner-verified scope or requires a new owner assessment.

**Inputs.** requested scope vector; receipt scope vector; target correspondence; domain transfer evidence; AL-518/AL-513 owner records where relevant.

**Operations.**
1. Compare each scope dimension.
2. Classify EXACT_MATCH, REQUESTED_SCOPE_SUBSET, QUALIFIED_OVERLAP, TRANSFER_UNASSESSED, OUT_OF_SCOPE or NOT_COMPARABLE.
3. Preserve dimensional mismatches and evidence.
4. Require owner approval for any transfer claim..

**Output.** ScopeCompatibilityAssessment with dimension-level comparisons and owner references.

**Failure and recovery.** Scope mismatch, unknown mapping or unsupported extrapolation blocks broad use; allow only the explicitly contained sub-scope with all other criteria satisfied.

**Verification obligation.** The comparison identifies each dimension that permits or blocks reuse; no broadening by similarity is permitted.

### AL602.21 — Detect verification-type mismatch and category errors

**Purpose.** Prevent one kind of assurance from being used as evidence for another kind of claim.

**Inputs.** native verification type; requested assurance type; target and criterion; owner type registry; method semantics.

**Operations.**
1. Check common category errors: code verification versus model validation.
2. Calibration versus independent validation.
3. Proof checking versus empirical premise truth.
4. Inspection versus intended-use validation.
5. Simulation credibility versus physical confirmation.
6. Peer review versus independent replication.
7. Test execution versus requirement coverage..

**Output.** VerificationTypeCompatibilityReport with accepted, rejected and unresolved type relations.

**Failure and recovery.** Any unsupported substitution is TYPE_MISMATCH; retain both source and requested type and route to the relevant owner; do not translate via generic quality score.

**Verification obligation.** A negative test suite demonstrates that known non-equivalent types cannot satisfy each other's required criteria.

### AL602.22 — Compose multiple owner receipts without creating a global verdict

**Purpose.** Provide a read-only composite view of multiple owner-native receipts while preserving each independent authority and result.

**Inputs.** receipt set; owner routes; type and scope compatibility; criterion coverage; source dependencies; revision and temporal validity; requested consumer purpose.

**Operations.**
1. Create a composite receipt set with separate owner sections.
2. Preserve incompatible, contradictory and incomplete dimensions.
3. Allow a conjunctive requirement status only where a predeclared requirement contract specifies all necessary receipts and the logical composition.
4. Prohibit averaging scores or majority voting.
5. Do not create a universal truth verdict..

**Output.** CompositeVerificationReceiptSet with child receipt references, compatibility matrix, unresolved dimensions and optional requirement-scoped completion state.

**Failure and recovery.** Missing, conflicting, stale or incompatible child receipts leave the composite INCOMPLETE or NOT_COMPARABLE; do not choose a majority or strongest child result.

**Verification obligation.** The composite can be decomposed into its exact owner receipts; no source verdict or authority is overwritten.

### AL602.23 — Evaluate conjunctions of required criteria under a declared contract

**Purpose.** Determine whether a specified set of mandatory criteria is jointly covered, without treating this as truth or deployment approval.

**Inputs.** predeclared requirement contract; criterion coverage; owner-native statuses; scope compatibility; exclusions; approved logic and version.

**Operations.**
1. Apply only the declared logical relation.
2. For conjunction, every required child criterion must be satisfied within compatible scope.
3. Advisory criteria remain separate.
4. Unresolved required children prevent completion.
5. Never use weighted averages to offset a failed hard requirement..

**Output.** RequirementScopedCompletion with explicit formula, required child receipts, result and unresolved frontier.

**Failure and recovery.** Any missing, failed, blocked, stale or non-comparable required child yields NOT_COMPLETE or BLOCKED; no hidden waiver or score compensation.

**Verification obligation.** Re-evaluation from the same pinned child receipts and contract yields the same scoped completion state.

### AL602.24 — Route contradictory owner receipts without reconciling them locally

**Purpose.** Preserve disagreement among owners as a typed conflict and route it to the canonical contradiction and domain owners.

**Inputs.** contradictory receipt pair; exact claims; scope and time; methods; evidence lineage; owner status and revisions.

**Operations.**
1. Classify apparent conflict as same claim/same scope, different scope, different target revision, different method, different time, incompatible type or genuine unresolved disagreement.
2. Create a conflict reference for AL-521.
3. Request AL-435/AL-512/AL-041/AL-520 owner review as appropriate.
4. Retain both receipts..

**Output.** ReceiptConflictHandoff with conflicting revisions, comparison dimensions and owner routing.

**Failure and recovery.** Unresolved conflict remains CONFLICT_OPEN; never average, silently prefer newer, choose prestigious issuer or overwrite one receipt.

**Verification obligation.** Both original receipts and all conflict dimensions remain accessible; conflict closure requires canonical owner receipt.

### AL602.25 — Handle revocation, correction and supersession events

**Purpose.** Ensure a receipt withdrawn or corrected by its issuer cannot continue to appear current.

**Inputs.** owner revocation/correction event; receipt ID/revision; reason; successor receipt; affected target and scope; timestamp and signature reference.

**Operations.**
1. Verify that event references the exact issuer and receipt.
2. Append a new lifecycle event.
3. Preserve old receipt as historical.
4. Mark affected composites and downstream views as needing refresh.
5. Invoke AL-600 impact coordination for affected dependent claims.
6. Request AL-435/AL-050/AL-520 owner response..

**Output.** ReceiptLifecycleEvent with prior and successor revisions, reason, event provenance and affected-view references.

**Failure and recovery.** Unverifiable revocation event is QUARANTINED; unavailable successor leaves the receipt REVOKED or SUPERSEDED with unresolved successor; never delete or silently replace.

**Verification obligation.** A point-in-time query returns the prior receipt and later lifecycle event in order; dependent views show the invalidation.

### AL602.26 — Deduplicate delivery without merging distinct verification events

**Purpose.** Prevent retries or replicated transport messages from creating false independent assurance.

**Inputs.** issuer ID; receipt ID; receipt revision; event ID; idempotency key; content digest; delivery metadata.

**Operations.**
1. Deduplicate only exact owner event identity.
2. Distinguish retransmission from a new execution, new evaluator, new data snapshot or new revision.
3. Retain transport attempts.
4. Do not infer independent replication from multiple deliveries..

**Output.** ReceiptDeliveryIdentity with duplicate relation, original event and all delivery attempts.

**Failure and recovery.** Conflicting payloads under one event identity trigger IDENTITY_COLLISION and quarantine; similar payloads with distinct event IDs remain separate pending owner resolution.

**Verification obligation.** Repeated delivery is idempotent and never increases evidence count or independence.

### AL602.27 — Handle partial, asynchronous and delayed owner responses

**Purpose.** Support cross-owner integration without pretending that independent services form one atomic transaction.

**Inputs.** owner request IDs; expected receipt types; deadlines; delivery status; partial payloads; correlation IDs; owner availability.

**Operations.**
1. Track each owner response independently.
2. Preserve PARTIAL, WAITING_OWNER, TIMED_OUT, BLOCKED and COMPLETE states.
3. Accept late responses only against matching request and target revisions.
4. Do not close the whole request because one owner responds.
5. Allow safe retry under idempotency rules..

**Output.** OwnerResponseLedger with per-owner state, timestamps, retry lineage and outstanding obligations.

**Failure and recovery.** Timeout is not FAIL or PASS; missing owner response remains UNKNOWN; stale late response is preserved historically but cannot satisfy a current request.

**Verification obligation.** The request can be resumed after interruption without duplicate owner events or loss of partial responses.

### AL602.28 — Recover failed handoffs and replay interpretation deterministically

**Purpose.** Make receipt interpretation reproducible after transport errors, schema changes or consumer restarts.

**Inputs.** request snapshot; raw receipt references; schema and mapping versions; idempotency keys; prior diagnostics; owner receipts.

**Operations.**
1. Replay from immutable inputs and pinned mapping versions.
2. Distinguish transport retry from semantic remapping.
3. Preserve previous projection and error.
4. If mapping changes, create a new interpretation revision and compare it with prior output.
5. Do not mutate source receipt..

**Output.** ReceiptReplayRecord with inputs, versions, outputs, errors, replay relation and reviewer disposition.

**Failure and recovery.** Unavailable source, schema or mapping prevents replay and yields REPLAY_BLOCKED; retain the incomplete state and exact missing dependency.

**Verification obligation.** Identical pinned inputs and mapping versions reproduce identical interoperability projections.

### AL602.29 — Qualify authenticity and integrity claims as issuer-provided evidence

**Purpose.** Expose what is known about receipt integrity without pretending that a hash or signature proves the underlying claim.

**Inputs.** issuer identity; signature or attestation; trust root; content digest; capture record; owner security statement; revocation status.

**Operations.**
1. Display issuer authentication, signature verification and content integrity as separate fields.
2. Use only the issuer's verified security receipt or approved cryptographic verifier.
3. Record trust-root version and revocation status.
4. State explicitly that authenticity does not establish truth, relevance or completeness..

**Output.** ReceiptAuthenticityQualification with issuer, trust root, integrity state, owner evidence and limitation.

**Failure and recovery.** Unknown trust root, revoked key or digest mismatch yields AUTHENTICITY_UNRESOLVED or INTEGRITY_FAIL; quarantine interpretation; never equate valid signature with truthful content.

**Verification obligation.** Every authenticity statement is tied to a specific verifier and trust-root revision; no cryptographic result is promoted into epistemic truth.

### AL602.30 — Preserve traceability from claim to criterion to receipt to evidence

**Purpose.** Provide an inspectable chain so downstream reasoning can see exactly what a receipt supports.

**Inputs.** claim binding; criterion binding; receipt IDs; evidence references; method; owner; target; scope; transformation mappings.

**Operations.**
1. Construct a read-only trace chain.
2. Label direct, derived, summarized, transformed and asserted links.
3. Preserve missing edges and owner boundaries.
4. Use AL-050/AL-182/AL-183/AL-512 provenance as canonical.
5. Never create a second evidence graph..

**Output.** ClaimCriterionReceiptTrace with typed edges and unresolved links.

**Failure and recovery.** Broken or cyclic support paths are TRACE_INCOMPLETE; preserve cycle and dangling-reference diagnostics; route graph correction to canonical owner.

**Verification obligation.** A reviewer can traverse from any displayed result back to its exact claim, criterion, subject, method, issuer and source evidence.

### AL602.31 — Explain the exact meaning and limits of a composite receipt

**Purpose.** Generate a human-readable explanation that does not overstate what the receipts establish.

**Inputs.** composite receipt set; native statuses; type and scope compatibility; limitations; uncertainties; unresolved obligations; intended audience.

**Operations.**
1. Compose explanation from owner-native fields.
2. Separate verified facts, mapped labels, assumptions, unknowns, conflicts and prohibited inferences.
3. Show why a broad PASS is unavailable where relevant.
4. Preserve citations and links to source receipts.
5. Generate audience variants without semantic change..

**Output.** ReceiptExplanation with claim boundary, evidence basis, scope, limitations, unresolved items and source links.

**Failure and recovery.** If explanation cannot preserve exact semantics, return structured fields only and request human review; do not produce a confident narrative from missing receipts.

**Verification obligation.** Independent reader can reconstruct the same bounded conclusion from the explanation and its linked owner receipts.

### AL602.32 — Provide a read-only query interface for downstream consumers

**Purpose.** Expose scoped receipt information to reasoning, memory and planning components without allowing them to alter source results.

**Inputs.** consumer identity; purpose; claim/target; required assurance types; requested scope; access policy; query version.

**Operations.**
1. Return only authorized owner receipt references and compatibility projections.
2. Distinguish current, historical, stale, revoked, incomplete and not-assessed results.
3. Expose unknown frontier.
4. Prohibit write-back to owners.
5. Log the exact query and snapshot..

**Output.** ReadOnlyReceiptQueryResult with snapshot revision, source receipts, mapped fields and query audit reference.

**Failure and recovery.** Unauthorized fields are withheld with explicit access status; partial query results remain partial; no consumer may infer omitted fields are false or absent.

**Verification obligation.** Repeated query with the same snapshot and access policy returns the same projection.

### AL602.33 — Hand off scoped verification information to planning and decision owners

**Purpose.** Ensure decision systems consume the correct kind and scope of assurance while preserving their own authority.

**Inputs.** read-only receipt query result; plan premise IDs; decision context; risk/uncertainty refs; intended-use and action boundary.

**Operations.**
1. Provide AL-101/AL-107/AL-527 with exact receipts and limitations.
2. Distinguish evidence of requirement compliance from evidence of expected outcome.
3. Include residual risk and unresolved obligations.
4. Do not select a plan, set risk acceptance or authorize action..

**Output.** DecisionEvidenceHandoff with exact premise links, owner receipt refs, scope and unresolved obligations.

**Failure and recovery.** Missing safety-critical receipt blocks the requested handoff or marks it incomplete; no receipt can bypass AL-575 or AL-586; no inference of action permission.

**Verification obligation.** The decision owner receives a version-pinned evidence packet and retains sole decision authority.

### AL602.34 — Hand off scoped verification information to knowledge and learning owners

**Purpose.** Ensure that receipt results enter candidate knowledge only through canonical governance.

**Inputs.** receipt set; claim binding; evidence trace; owner mapping; uncertainty references; AL-588 candidate request; AL-050 memory lifecycle policy.

**Operations.**
1. Provide a candidate evidence package to AL-435, AL-050, AL-520 or AL-588 as appropriate.
2. Preserve the distinction between verification result, epistemic claim status, synthesized evidence and learning candidate.
3. Require owner acceptance and human approval under existing governance..

**Output.** KnowledgeEvidenceHandoff with proposed use, receipt references, scope, owner routing and acceptance obligations.

**Failure and recovery.** No automatic memory write, claim mutation, knowledge promotion or skill promotion; missing owner receipt remains pending; route correction through AL-600 and AL-588.

**Verification obligation.** No handoff can be mistaken for an accepted claim or promoted knowledge item.

### AL602.35 — Audit mapping policy changes and semantic drift

**Purpose.** Ensure that changes to receipt mappings do not retroactively alter the meaning of historical owner verdicts.

**Inputs.** mapping policy revisions; owner schema changes; consumer schema changes; historical receipt set; change approval; compatibility test results.

**Operations.**
1. Version every mapping policy.
2. Compare old and new mappings across representative receipts.
3. Identify status widening, narrowing, type coercion and scope loss.
4. Preserve historical projections.
5. Require explicit owner review for semantic changes.
6. Link impact cases to AL-600..

**Output.** MappingPolicyRevision with semantic delta, affected receipt IDs, approval and replay results.

**Failure and recovery.** Unreviewed or meaning-strengthening mapping is REJECTED; prior mapping remains active for historical interpretation; no silent backfill.

**Verification obligation.** Historical queries remain stable under the original mapping version; revised queries show a distinct interpretation revision.

### AL602.36 — Detect unsupported aggregation, score laundering and status inflation

**Purpose.** Prevent an apparently strong composite label from concealing failed, incomplete or incomparable components.

**Inputs.** composite receipt; child statuses; metric values; mapping history; required criteria; source dependence; scope differences.

**Operations.**
1. Check for majority vote, average of unlike scores, strongest-child substitution, pass-rate laundering, missing denominator, hidden failures, mixed validation and verification, or proof-to-reality inflation.
2. Flag every unsupported aggregation..

**Output.** AggregationIntegrityReport with detected pattern, affected fields, severity and remediation route.

**Failure and recovery.** Any semantic inflation yields AGGREGATION_BLOCKED; preserve original values and require canonical owner correction; no local normalization can erase the defect.

**Verification obligation.** Seeded inflation patterns are detected without changing any native owner status.

### AL602.37 — Maintain access, privacy, licensing and retention boundaries

**Purpose.** Ensure receipt interoperation does not disclose protected evidence or outlive owner retention constraints.

**Inputs.** source classifications; access-control receipts; license and retention metadata; privacy and confidentiality restrictions; requester permissions.

**Operations.**
1. Inherit source restrictions.
2. Perform access checks at query, export and explanation time.
3. Minimize copied content.
4. Use references instead of payload duplication.
5. Propagate deletion, revocation and legal hold events according to canonical storage owner.
6. Preserve non-sensitive audit metadata where permitted..

**Output.** ReceiptAccessDecision with allowed fields, restrictions, legal basis references and retention obligations.

**Failure and recovery.** Denied access returns ACCESS_RESTRICTED without leaking protected content; expired or deleted source becomes unavailable and cannot be reconstructed from summaries.

**Verification obligation.** A reviewer can prove that each displayed field was authorized under the exact policy revision.

### AL602.38 — Close an interoperability request with explicit unresolved obligations

**Purpose.** Determine whether the requested interoperability task is complete without upgrading the underlying evidence or claim.

**Inputs.** request snapshot; all expected owner responses; mapping and compatibility results; outstanding issues; reviewer and requester receipts.

**Operations.**
1. Check that each expected owner dimension is received, mapped or explicitly NOT_APPLICABLE with rationale.
2. List pending, stale, incompatible and conflicting receipts.
3. Issue a closure classification.
4. Preserve reopen triggers and expiry.
5. No universal confidence or truth score is produced..

**Output.** InteroperabilityClosureRecord with closure state, completed dimensions, unresolved obligations, owner receipts and reopen triggers.

**Failure and recovery.** Incomplete closure is PARTIAL, BLOCKED or OPEN; do not label it COMPLETE because all currently available owners responded; preserve missing expected owners.

**Verification obligation.** An independent reviewer can determine whether closure criteria were met and what remains unverified.

## 15. Exit criteria

The documentary stage is structurally complete only when:
- all 37 procedures retain purpose, inputs, operations, output, failure/recovery and verification obligation;
- all 370 invariants are unique and contiguous;
- all 37 read-only views are unique and contiguous;
- all 148 scenarios are unique, contiguous and NOT_STARTED;
- Research 190 sources and limits are registered;
- canonical owner boundaries and integration links are explicit;
- no generic truth, safety, validation, certification or action verdict is introduced;
- README and source index are updated;
- branch and Draft PR state are verified without merging.

Structural completeness is not empirical validation, owner acceptance, implementation readiness or proof of correctness.
