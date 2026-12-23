# AL-AR04-616 — Unified Cognitive Result Semantics, Partial-State Preservation and Reasoning Handoff Continuity

**Identifier:** AL-AR04-616 / AL-616  
**Parent:** AL-AR04-615, stacked Draft PR #382.  
**Maturity:** L1 documentary architecture; semantic handoff contract only.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.

## 1. Repository audit and exact gap

The proposed broad topic of intermediate results and Working State is already partly owned and MUST NOT be recreated:

- AL-556 owns reasoning modes, branch comparison, conclusion calibration, explanation reconstruction, governed knowledge feedback and reasoning trace semantics.
- AL-559 owns attention, temporary Working Memory, working-context provenance, interruption/recovery, resource allocation and cross-owner handoff/closure.
- AL-560 owns cognitive-cycle coordination, checkpoints, iteration, termination status, explanation packaging, failure containment and canonical update routing.
- AL-588 owns governed knowledge/skill candidate promotion; AL-538 owns canonical Long-Term Memory lifecycle.
- AL-602 owns verification/assurance receipt semantic interoperability; AL-603 owns argument construction and justification; AL-604 owns reasoning artifact interchange and derivation-preserving handoff.
- AL-615 owns operation-scoped immutable binding of exact input revisions and input-use states.
- AL-050/182/183 retain provenance; AL-435 epistemic claim identity/status; AL-520/521 evidence synthesis and contradiction; AL-601 uncertainty semantics; AL-612 lifecycle correspondence; AL-613 claim-centric trajectory projection; AL-614 context snapshot consistency.

**Narrow AL-616 gap:** a produced artifact may be handed to another cognitive operation while its production completion, epistemic kind, verification status, scope, modality, uncertainty, branch status, dependencies or limitations are interpreted incorrectly. Existing artifact interchange preserves structure and lineage; AL-602 preserves assurance semantics; AL-560 coordinates the cycle. AL-616 defines only the consumer-facing semantic contract that prevents a partial or provisional output from being treated as a stronger or more complete result than its canonical producer actually declared.

AL-616 does NOT create or manage the Working State, a blackboard repository, artifact store, result registry, scheduler, cycle controller, inference engine, proof checker, truth evaluator, memory, knowledge promotion mechanism or global event ledger. The shared Working State remains owned by AL-559; cycle orchestration remains AL-560; canonical artifacts and verdicts remain with their current owners.

## 2. Boundary with adjacent stages

- AL-604 answers how reasoning artifacts are structurally interchanged without losing derivation semantics. AL-616 answers whether the receiving operation can interpret the artifact's native result semantics for its declared purpose.
- AL-602 preserves what a verification/assurance receipt establishes. AL-616 references that receipt and does not reinterpret or issue assurance.
- AL-615 records which exact inputs a producer operation consumed. AL-616 references that RIB as lineage and does not reconstruct input use.
- AL-556 creates and evaluates reasoning results. AL-616 does not perform reasoning or calibrate conclusions.
- AL-559 manages the temporary active Working State and its resource lifecycle. AL-616 does not store, schedule, evict or prioritize its contents.
- AL-560 coordinates cycle transitions, checkpoint recovery and termination. AL-616 emits semantic handoff receipts to it; it does not coordinate cycles.
- AL-588/538 retain all knowledge/skill promotion and durable memory authority. AL-616 can route a candidate receipt but cannot promote or persist it.

## 3. Normative semantic model

A **Cognitive Result Artifact (CRA)** is an owner-native output, intermediate object, observation, hypothesis, estimate, argument, proof candidate, computation result, simulation, model update proposal, decision proposal or explanation. AL-616 does not create a second canonical CRA registry; it references the canonical artifact identity and revision.

A **Result Semantic Envelope (RSE)** is a read-only semantic description assembled from the producer's native declarations and canonical owner receipts. It contains independent dimensions and does not replace native schemas.

A **Result Handoff Receipt (RHR)** is an immutable, consumer-specific assessment that states which dimensions were preserved, which consumer requirements were met, which limitations remain and whether the artifact is usable for that named operation.

A **Consumer Interpretation Receipt (CIR)** records how the receiving operation interpreted the handed-off artifact: accepted as-is, accepted with restrictions, deferred, rejected, or treated as unknown. Producer intent and consumer interpretation are never conflated.

## 4. Orthogonal status dimensions — no universal result status

At minimum, preserve these axes independently:

1. **Production state:** NOT_STARTED, RUNNING, PAUSED, PARTIAL, PRODUCED, FAILED, CANCELLED. Owner-native extensions remain opaque and losslessly referenced.
2. **Epistemic kind/state:** observation, source report, claim, hypothesis, assumption, estimate, prediction, inference, model output, proposal, unknown or other owner-native type/status. AL-435 and relevant owners remain authoritative.
3. **Verification/assurance:** NOT_CHECKED, INSPECTED, TESTED, VERIFIED, VALIDATED, FORMALLY_PROVED, CALIBRATED, REPRODUCED, INCONCLUSIVE or owner-native status. These are not a linear ladder and are not interchangeable.
4. **Consumer readiness:** READY_FOR_DECLARED_CONSUMER, READY_WITH_RESTRICTIONS, DEFERRED, BLOCKED, INCOMPATIBLE, UNKNOWN. Readiness is evaluated for a named operation and contract only.
5. **Lifecycle relation:** CURRENT, SUPERSEDED, WITHDRAWN, REVOKED, EXPIRED, ARCHIVED, ACCESS_RESTRICTED or owner-native lifecycle status. No lifecycle state implies falsity.

The axes may coexist in any combination permitted by their canonical owners. A produced artifact may be epistemically hypothetical, unverified, partially scoped and ready only for a hypothesis-comparison operation. A formally proved proposition may still be outside a downstream consumer's domain or scope. A failed computation does not refute its target proposition. A cancelled operation may leave valid partial artifacts.

## 5. Partial-state and result-strength preservation

Every partial output MUST identify completed portions, incomplete portions, remaining obligations, blocking dependencies, cutoff, producer status and conditions under which continuation is valid. Partial is not synonymous with failed, false, useless or complete. A result may be incrementally refined; each revision is immutable and linked to its predecessor.

Consumers MUST NOT infer completion from the existence of an artifact, successful serialization, a non-empty output, an API success response or the end of a tool call. They MUST inspect the producer's declared production state and completion criteria.

## 6. Semantic compatibility and non-strengthening transformations

A handoff is compatible only if the receiving operation can preserve the artifact's type, modality, scope, assumptions, units, temporal applicability, uncertainty, assurance, branch identity and limitations under its declared input contract. A conversion that drops a qualifier, widens scope, changes units without a valid conversion, turns a possibility into a fact, turns a hypothesis into an observation, treats unverified as verified, or removes a material dependency is lossy or strengthening and MUST be rejected or explicitly restricted.

String similarity, common labels, schema shape, serialization success, equal hashes or successful parsing do not establish semantic equivalence. Unknown mandatory semantics block typed use; optional unknown semantics remain explicit.

## 7. Branches, alternatives, concurrency and aggregation

Alternative hypotheses, counterfactual branches, model outputs and competing arguments retain their branch IDs, input bindings and derivation lineage. A consumer cannot merge branch-specific results without an explicit merge contract specifying compatible scope, semantics, dependencies, conflict handling and preservation of dissent. Parallel outputs remain partially ordered by declared dependencies; wall-clock timestamps alone do not establish causal order.

Aggregation and summarization MUST preserve material qualifiers, negative/inconclusive results, uncertainty, dissent, unresolved dependencies and exclusions. If compression omits details, the receipt identifies what was omitted, why, by whom/which policy, and whether the omission affects consumer readiness.

## 8. Revision, invalidation and consumer continuity

A new result revision supersedes or relates to prior versions without rewriting them. Owner-originated changes are evaluated against exact dependencies and routed to AL-600/canonical owners as appropriate. Only affected consumers are marked for re-evaluation when dependency evidence supports that scope; uncertain impact remains UNKNOWN. A prior consumer interpretation remains historically bound to the exact artifact revision it received.

## 9. Shared Working State integration without duplicate storage

AL-616 emits RHR/CIR references for AL-559 Working State and AL-560 cycle coordination. The Working State stores or references canonical owner artifacts according to AL-559's own policy; AL-616 does not copy artifact payloads into a new store. A receiving operation obtains the exact artifact revision and RHR, then creates its own AL-615 input binding before reasoning. The sequence is semantic handoff → consumer-specific readiness → AL-615 exact input binding → operation. The sequence does not imply an automatic scheduler or execution trigger.

## 10. Privacy, licensing and external participants

Purpose limitation, access labels, licensing, retention and redaction survive every handoff. External tools/models are external participants; only authorized payloads and metadata cross the boundary. A result handoff receipt cannot grant access, change a license, authorize an action or override AL-575/AL-586.

## 11. Required failure semantics

| Condition | Required result |
|---|---|
| Missing producer artifact identity/revision | UNRESOLVED; no text-based substitute |
| Production state unknown | UNKNOWN; no assumption of completion |
| Partial output missing completion obligations | PARTIAL / BLOCKED for consumers requiring completion |
| Epistemic kind or modality lost | INCOMPATIBLE or RESTRICTED |
| Verification type collapsed into generic PASS | REJECT semantic mapping; preserve native receipt |
| Scope, units or assumptions incompatible | INCOMPATIBLE unless owner-approved transformation exists |
| Unknown mandatory consumer field | BLOCKED / UNKNOWN |
| Branch identity lost or branches mixed | INCOHERENT_HANDOFF |
| Dependency changed or artifact superseded | REVALIDATION_REQUIRED / SUPERSEDED per owner receipt |
| Access/license/purpose disallows transfer | BLOCKED; preserve only permitted metadata |
| Consumer interpretation absent | Producer declaration remains known; consumer acceptance UNKNOWN |
| Summary drops material uncertainty or dissent | LOSSY; restricted or rejected for affected consumer |

## 12. Twenty-six detailed procedures

### AL616.01 — Define cognitive result semantic envelope

**Purpose:** Define the minimal envelope that preserves the meaning and limits of an output when it leaves its producing operation.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.02 — Separate production completion from epistemic status

**Purpose:** Represent whether production finished independently from whether the content is a fact, hypothesis, estimate, observation, proof candidate or unknown.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.03 — Represent partial and incremental results

**Purpose:** Describe partial outputs, remaining work, unresolved fields and completion conditions without implying failure or completion.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.04 — Preserve modality and assertion force

**Purpose:** Preserve possibility, necessity, probability, negation, conditionality, approximation, quantification and other modality without strengthening them.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.05 — Preserve scope and applicability conditions

**Purpose:** Carry domain, population, context, assumptions, boundary conditions, time interval, units and exclusions with the result.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.06 — Preserve uncertainty and unknown structure

**Purpose:** Carry uncertainty dimensions and unknown states without flattening them into one confidence score or converting missing to false.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.07 — Preserve verification and assurance semantics

**Purpose:** Distinguish unchecked, inspected, tested, verified, validated, formally proved, calibrated and independently reproduced results.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.08 — Represent competing and alternative results

**Purpose:** Keep alternatives, branch identity, disagreement and incomparable outcomes separate without premature winner selection.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.09 — Represent negative and inconclusive outcomes

**Purpose:** Distinguish refuted, not supported, not observed, not measured, inaccessible, failed, null and inconclusive outcomes.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.10 — Preserve derivation and transformation lineage

**Purpose:** Link each result to producer operation, exact AL-615 input binding, transformations, parameters and upstream artifacts.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.11 — Bind result to producer identity and version

**Purpose:** Identify the exact procedure, implementation, model, configuration and execution instance that produced the artifact.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.12 — Declare result dependencies and prerequisites

**Purpose:** Record required and optional dependencies, unmet prerequisites, blockers and conditional validity.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.13 — Determine consumer readiness by declared contract

**Purpose:** Assess whether a result is suitable for a specific next operation without inventing universal readiness.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.14 — Check semantic compatibility at handoff

**Purpose:** Compare producer and consumer types, units, scope, modality, schema and assumptions; reject lossy or strengthening conversions.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.15 — Preserve consumer interpretation receipt

**Purpose:** Record how the receiving operation interpreted, accepted, restricted or declined the handed-off result.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.16 — Handle result revision and supersession

**Purpose:** Represent new versions and supersession links without overwriting prior outputs or rewriting past consumer interpretations.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.17 — Propagate invalidation and changed dependencies

**Purpose:** Route owner-originated changes to affected result consumers and mark only the affected scope for re-evaluation.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.18 — Isolate branch-specific result lineages

**Purpose:** Keep alternatives and counterfactual branches isolated; require explicit merge contracts for combining results.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.19 — Preserve concurrency and partial-order semantics

**Purpose:** Represent parallel outputs and causal dependencies without imposing false total order from timestamps.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.20 — Support interruption and resumable production

**Purpose:** Preserve checkpoints, partial output, remaining obligations and exact continuation conditions for paused operations.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.21 — Constrain aggregation and summarization

**Purpose:** Ensure summaries retain qualifiers, dissent, uncertainty, negative results, provenance and material omissions.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.22 — Package result explanations and limitations

**Purpose:** Produce a bounded explanation of what was produced, under which inputs and methods, and what remains unresolved.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.23 — Route canonical publication and learning proposals

**Purpose:** Send candidate knowledge or skills to their existing owners without promoting, storing or publishing them locally.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.24 — Protect access, privacy and licensing at handoff

**Purpose:** Preserve access labels, purpose limitation, licensing and redaction requirements through every result transfer.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.25 — Audit handoff integrity and semantic loss

**Purpose:** Verify hashes, schema versions, mandatory fields and transformations, and report any semantic loss or unsupported mapping.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.

### AL616.26 — Close result handoff and preserve continuity

**Purpose:** Close, reject, defer or supersede a handoff while preserving immutable producer and consumer receipts.

**Inputs:** Producer operation receipt; output artifact identity and exact revision; AL-615 Reasoning Input Binding reference where applicable; producer procedure/model/configuration version; artifact-native type and schema; scope and modality declarations; uncertainty and assurance receipts from canonical owners; dependency and transformation references; receiving consumer contract; access, purpose and license constraints; prior handoff/revision receipts.

**Operations:**
1. Resolve the producer artifact and operation to exact canonical identities, revisions, schemas and immutable provenance; reject ambiguous identifiers and implicit version substitution.
2. Extract and preserve native semantic dimensions: production state, epistemic kind, modality, scope, temporal applicability, uncertainty, assurance type, branch, dependencies, limitations and access restrictions. Do not normalize distinct axes into one status.
3. Evaluate the declared consumer contract against required fields, types, units, scope, prerequisites, admissibility and permitted transformations. Mark each requirement SATISFIED, PARTIAL, UNSATISFIED, UNKNOWN or NOT_APPLICABLE with supporting owner receipts.
4. Emit a versioned Result Handoff Receipt (RHR) that references, but does not copy or own, the canonical artifact; include semantic preservation/loss report, consumer-specific readiness, unresolved obligations and routing instructions.

**Output:** Immutable RHR; typed semantic envelope; producer/consumer identity references; orthogonal status vector; scope/modality/uncertainty/assurance map; dependency and derivation references; compatibility assessment; limitations and loss report; explicit readiness and unresolved frontier.

**Failure and recovery:** Missing producer identity, incompatible schema, absent mandatory qualifier, ambiguous units, scope mismatch, unsupported modality conversion, unknown dependency state, revoked access, branch mixing, provenance mismatch or semantic strengthening MUST produce a typed failure or downgrade. Preserve the failed attempt and receipts. Recovery obtains canonical owner clarification or creates a new artifact revision/handoff attempt; never patch an earlier receipt or silently reinterpret the artifact.

**Verification obligation:** An independent checker MUST reconstruct the producer artifact and consumer contract from pinned references; verify all semantic dimensions, exact revisions, provenance, dependency and access constraints; compare source and target representations for semantic loss/strengthening; and confirm that readiness is limited to the named consumer operation. Structural success is not proof of truth, correctness, completeness or action authorization.


## 13. Architectural non-goals

No second Working State, blackboard, memory, artifact store, event ledger, result registry, scheduler, global cycle controller, inference engine, proof checker, truth evaluator, assurance issuer, knowledge promotion mechanism, access-control authority or autonomous action mechanism is created. AL-616 is a semantic contract and read-only handoff projection only. It does not claim that a well-typed artifact is true, that a complete computation is correct, or that a result ready for one consumer is ready for all consumers.

## 14. Maturity and verification boundary

**L1 — documentary architecture.** Structural checks may verify procedure coverage, unique invariant IDs, views, scenarios and source index. All validation scenarios remain NOT_STARTED until manually executed. No runtime service, database migration, API, scheduler, artifact registry, Working State implementation, inference instrumentation, benchmark, empirical validation, GitHub Actions or CI run is implemented or claimed.
