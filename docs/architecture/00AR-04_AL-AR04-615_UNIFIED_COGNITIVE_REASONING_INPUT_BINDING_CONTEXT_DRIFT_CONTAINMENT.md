# AL-AR04-615 — Unified Cognitive Reasoning Input Binding and Context Drift Containment

**Identifier:** AL-AR04-615 / AL-615  
**Parent:** AL-AR04-614, stacked Draft PR #381.  
**Maturity:** L1 documentary architecture; consumer-side immutable input binding and continuity control.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.

## 1. Repository audit and exact gap

The broad areas of retrieval, working memory, consistency, provenance and reasoning are already owned and MUST NOT be recreated:

- AL-525 / AL-538 own memory formation, retrieval, lifecycle, retention, access and deletion.
- AL-559 owns attention, active working context, interruption and resource allocation.
- AL-560 coordinates the cognitive cycle and internal skill handoff.
- AL-568 owns contextual retrieval, candidate selection, source restoration, evidence admission, answerability and answer grounding.
- AL-600 owns revision coordination, dependency impact, owner snapshots, revalidation routing and historical reconstruction.
- AL-612 owns cross-owner lifecycle semantic correspondence; AL-613 owns claim-centric longitudinal trajectory projections; AL-614 owns task-scoped cross-owner context snapshot consistency.
- AL-050/182/183 retain canonical provenance; AL-113 the canonical World Model; AL-435 epistemic state; AL-520 evidence synthesis; AL-521 contradiction; AL-595 temporal semantics; AL-601 uncertainty; AL-607 attribution; AL-610 evidence dependence; AL-144 execution/decision lineage.

**Narrow AL-615 gap:** after AL-614 has assessed and assembled a task-scoped context, an individual reasoning operation must remain bound to the exact input revisions it actually consumed. A coherent context envelope alone does not prove which items entered a particular inference, intermediate representation, comparison, explanation or generated artifact. Nor does it prevent an operation from accidentally mixing two valid envelopes, importing late-arriving information into an earlier branch, or continuing after a relevant owner invalidation.

AL-615 defines only the consumer-side binding contract and its read-only continuity receipts. It does NOT implement retrieval, memory storage, context assembly, global consistency, inference, truth evaluation, evidence appraisal, belief revision, dependency coordination, telemetry, authorization or execution. Canonical owners retain all records, policies and decisions.

## 2. Boundary with AL-614 and downstream owners

AL-614 answers: "Can these owner snapshots be treated as a permitted task-scoped context under the declared consistency contract?" AL-615 answers: "Which exact members of that assessed context did this reasoning operation consume, in what roles and revisions, under which constraints, and what changed before or during use?"

The distinction is mandatory:

- CCE/CCA/CAS are AL-614 outputs; RIB is a consumer-side manifest referencing them, not a replacement context store.
- AL-568 finds and grounds candidates; AL-615 does not search, rank or admit candidates.
- AL-559 owns active working-set management; AL-615 records the exact input binding of an operation and does not manage attention.
- AL-560 owns cycle scheduling and handoff; AL-615 returns continuity receipts to it and does not become a second cycle coordinator.
- AL-600 owns revision-case impact and historical reconstruction; AL-615 reports affected bindings and accepts owner/AL-600 receipts without reconstructing revision cases.
- AL-613 explains claim-centric historical trajectories; AL-615 links a reasoning input to exact trajectory references but does not generate another biography or provenance graph.

## 3. Normative concepts

**Reasoning Input Binding (RIB):** immutable operation-scoped manifest that identifies the exact AL-614 envelope and the exact canonical owner objects/revisions actually made available to a reasoning operation, with roles, scope, time, permissions, provenance and limitations.

**Consumer Operation Receipt (COR):** identity and version receipt for one internal procedure invocation, including Cognitive Identity, cycle, procedure revision, operation instance and execution environment. Internal workers are execution instances, not separate minds.

**Input Use Record (IUR):** typed reference recording whether an item was merely present, inspected, selected, used as a premise, used as a constraint, rejected, or explicitly excluded. These states MUST NOT be collapsed.

**Context Drift Notice (CDN):** owner-originated or AL-600-coordinated notice that a bound object, dependency, access condition, mapping or index state has changed. A notice is not itself a truth verdict or automatic invalidation policy.

**Binding Continuity Receipt (BCR):** read-only result that states whether a particular RIB remains usable for a declared operation, requires scoped revalidation, is restricted, superseded or blocked.

**Reasoning Input Manifest (RIM):** exportable immutable view of the RIB and IUR set. It is not a new memory tier, evidence ledger or canonical source registry.

## 4. Input-use states and distinctions

Every referenced item MUST distinguish at least: discovered; returned by retrieval; present in the envelope; accessible to the consumer; inspected; selected; admitted by its canonical owner; used as premise; used as constraint; transformed; rejected; excluded; unavailable; and unknown. A system may record additional owner-native states, but may not collapse these into one generic "used" flag.

The fact that an item is in a CAS does not prove that the reasoning operation inspected it. Inspection does not prove that it supported a conclusion. A selected item may be rejected after evaluation. A source may be admitted for one purpose and disallowed for another. An output citation does not prove that the cited content was actually consumed unless an IUR or equivalent execution receipt supports that assertion.

## 5. Immutable binding and context cutoff

A RIB MUST pin the AL-614 envelope revision, assembly attempt, task contract, cutoff semantics and every exact input reference. Any change to the selected input set, owner revision, role, scope, policy, procedure version or cutoff creates a new binding revision. A late-arriving item cannot be inserted into a closed binding. It may be used only in a new binding or a separately declared branch with its own continuity receipt.

The RIB records the difference between "available at cutoff" and "actually consumed by the operation". It also records rejected and excluded items when they materially affect completeness, bias, alternative coverage or explanation obligations.

## 6. Context drift and invalidation semantics

A CDN is evaluated against the exact dependencies of the binding. A change to an unrelated owner object does not automatically invalidate every operation. A relevant revision, access revocation, retention event, dependency change, semantic mapping change, index invalidation or task-purpose change may require revalidation, restriction, supersession or blocking according to the owner policy and task contract.

AL-615 MUST NOT independently decide whether a changed claim is true, whether an evidence revision overturns a conclusion, or whether a prior decision should be reversed. It identifies affected input bindings and routes the question to AL-600 and the relevant canonical owners. Earlier reasoning remains historically bound to the inputs it actually consumed.

## 7. Branches, interruption and parallel internal execution

Alternative, counterfactual and exploratory branches inherit a parent binding only through an explicit immutable lineage reference. Branch-specific additions or exclusions create child bindings; they never mutate the parent. A resumed operation MUST verify whether its original binding remains permitted. If it has drifted, the system either resumes under the old still-valid binding with a visible limitation or creates a new binding and records the discontinuity.

Parallel workers may receive the same RIB or scoped child RIB. Each execution records its own COR and IUR while returning into the shared Working State. Parallelism does not create independent Cognitive Identities, goals or long-term memories. External models and services remain external participants; only the explicitly authorized minimum context may cross that boundary.

## 8. Provenance, privacy and observability boundaries

Input lineage uses canonical owner references and exact transformation records. Trace IDs, span IDs, correlation IDs and telemetry baggage may correlate execution records but are not evidence, source authority, semantic identity, causal proof or permission. Access labels and purpose restrictions survive every internal handoff. Exported manifests MUST redact or omit payloads that the recipient is not authorized to receive while preserving an explicit redaction/omission record.

## 9. Required failure semantics

| Condition | Required result |
|---|---|
| Missing or unverifiable AL-614 envelope | BLOCKED or UNVERIFIABLE; no free-standing context assumption |
| Mixed envelope revisions in one operation | INCOHERENT_BINDING unless explicit branch contract permits separation |
| Unknown canonical identity or revision | UNRESOLVED; no text/embedding-based substitution |
| Late-arriving input after cutoff | NEW_BINDING_REQUIRED |
| Relevant owner invalidation | REVALIDATION_REQUIRED, RESTRICTED or BLOCKED per owner policy |
| Unrelated owner update | Preserve binding if dependency analysis proves no impact; otherwise UNKNOWN |
| Access revoked or purpose changed | BLOCKED for affected use; preserve only permitted metadata |
| Missing input-use receipt | Presence may be known; actual use remains UNKNOWN |
| Parallel worker context mismatch | Reject or isolate worker result; do not merge silently |
| Provenance/hash mismatch | Reject affected manifest and preserve integrity alert |

## 10. Twenty-six detailed procedures

### AL615.01 — Declare reasoning-input binding contract

**Purpose:** Define the exact relationship between one reasoning operation and the immutable AL-614 context envelope it consumes.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.02 — Resolve the canonical context envelope

**Purpose:** Resolve CCE, CCA and CAS identifiers to exact owner-issued revisions and immutable assembly attempt.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.03 — Register consumer operation identity

**Purpose:** Identify the reasoning operation, procedure revision, cognitive cycle and output artifact without creating a separate agent identity.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.04 — Bind input references to exact revisions

**Purpose:** Bind each premise, evidence item, model state and memory reference to the exact revision supplied by the envelope.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.05 — Preserve input role and epistemic type

**Purpose:** Preserve whether each input is observation, source, claim, hypothesis, rule, assumption, model output, uncertainty or unresolved item.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.06 — Record transformation and derivation lineage

**Purpose:** Record which bound inputs and declared operations produced each intermediate reasoning artifact.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.07 — Validate task-purpose and access scope

**Purpose:** Check that the consumer's declared purpose, access scope and retention conditions permit use of each bound item.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.08 — Enforce context completeness obligations

**Purpose:** Determine which reasoning obligations are supported, unsupported, optional or blocked by envelope coverage gaps.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.09 — Apply admissibility rules without truth promotion

**Purpose:** Apply owner-provided qualification and use permissions without turning availability or admission into truth.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.10 — Detect mixed-envelope and cross-cycle contamination

**Purpose:** Detect inputs combined from different CCE revisions, attempts or cognitive cycles without an explicit bridge.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.11 — Control late-arriving information

**Purpose:** Keep information acquired after the binding cutoff outside the existing reasoning input set unless a new binding is created.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.12 — Handle owner revision and invalidation notices

**Purpose:** Receive owner-originated revision/invalidation receipts and classify affected bindings without rewriting prior reasoning.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.13 — Assess staleness at point of use

**Purpose:** Recheck relevant owner/index freshness immediately before use when the contract requires it.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.14 — Revalidate only affected reasoning dependencies

**Purpose:** Identify impacted input bindings and route revalidation to canonical owners without recomputing unrelated work.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.15 — Preserve branch-specific reasoning context

**Purpose:** Ensure alternative and counterfactual branches retain separate exact input bindings and do not leak premises.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.16 — Maintain context across interruption and resume

**Purpose:** Resume a paused operation only with its original binding or an explicit new binding and continuity record.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.17 — Coordinate parallel internal executions

**Purpose:** Propagate the same authorized binding to internal workers while preserving one Cognitive Identity and distinct execution receipts.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.18 — Handle partial and unavailable inputs

**Purpose:** Constrain conclusions when bound inputs become inaccessible, unavailable or incomplete; preserve unknown states.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.19 — Separate context propagation from telemetry

**Purpose:** Use correlation identifiers for diagnostics without treating trace metadata as cognitive evidence or authority.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.20 — Protect sensitive context during handoff

**Purpose:** Minimize propagated payloads, preserve access labels and prevent unauthorized context disclosure to external participants.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.21 — Verify derived artifact support coverage

**Purpose:** Check each output claim or intermediate artifact against exact supporting input and transformation references.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.22 — Freeze and export reasoning input manifest

**Purpose:** Produce an immutable manifest of the exact inputs, revisions, roles, permissions and lineage used by the operation.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.23 — Explain context-dependent reasoning limits

**Purpose:** Generate a bounded explanation of what the operation did and did not have available at its cutoff.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.24 — Close or supersede a reasoning binding

**Purpose:** Close a binding explicitly or supersede it with a new binding while preserving the original record.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.25 — Audit binding integrity and replayability

**Purpose:** Verify references, hashes, transformation order and deterministic replay conditions without claiming identical conclusions from nondeterministic tools.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.

### AL615.26 — Publish consumer continuity receipt

**Purpose:** Publish a read-only receipt to AL-560/AL-600 and relevant owners describing binding status, impact and unresolved frontiers.

**Inputs:** Task and cognitive-cycle identifiers; exact AL-614 Context Consistency Envelope (CCE), Context Coherence Assessment (CCA) and Context Assembly Snapshot (CAS) references; canonical owner IDs and revisions; AL-612 semantic mapping versions; AL-613 trajectory references where applicable; consumer procedure/version; access-purpose and retention contract; owner invalidation/revision receipts; prior binding receipts; unresolved coverage and uncertainty declarations.

**Operations:**
1. Resolve and pin every input reference to its canonical owner namespace, exact object identity, revision, schema and originating AL-614 assembly attempt; reject ambiguous aliases and never substitute a newer revision silently.
2. Classify the input's role, epistemic type, scope, temporal applicability, access label, admissibility status and known limitations using owner-native declarations; preserve UNKNOWN, PARTIAL, DENIED and NOT_APPLICABLE as distinct values.
3. Evaluate the operation-specific binding rules, dependency coverage and context continuity conditions; record each check with its exact receipt, result, affected input and reason; do not infer missing facts or promote availability into truth.
4. Emit an immutable operation-bound manifest or continuity result; link intermediate and output artifacts to the exact inputs and transformations; route owner-specific questions to their canonical authorities and preserve prior attempts.

**Output:** Versioned procedure result; immutable Reasoning Input Binding (RIB) or binding assessment; exact input manifest; typed role/scope map; coverage and limitation record; source/owner receipts; affected-dependency list; explicit status and unresolved frontier.

**Failure and recovery:** Missing CCE/CCA/CAS, unresolved identity, hash mismatch, changed owner revision, denied access, stale index, cross-cycle mixing, missing provenance, incomplete scope or incompatible schema MUST produce a typed failure or downgrade. Preserve the failed attempt and its receipts. Recovery obtains fresh owner evidence or a new AL-614 envelope and creates a new RIB revision; never patch the prior manifest, fetch-and-substitute silently, or erase the earlier reasoning record.

**Verification obligation:** An independent checker MUST reconstruct the binding from the pinned receipts and declared policy version; verify every reference, revision, role, access decision, dependency and transformation edge; prove that no unbound or post-cutoff input entered the operation; and report every unverifiable condition. Structural success is not proof of truth, soundness, completeness, causal validity or action authorization.


## 11. Architectural non-goals

AL-615 creates no second memory, context cache, retrieval index, knowledge graph, evidence registry, event ledger, global dependency graph, inference engine, belief revision operator, telemetry backend, access-control authority, action gate or self-modification mechanism. It specifies documentary contracts only. It does not claim that a manifest proves the correctness of a reasoning process or that exact input provenance makes a conclusion true.

## 12. Maturity and verification boundary

**L1 — documentary architecture.** Structural checks may verify procedure coverage, unique invariant IDs, view definitions, scenario registration and source indexing. All 104 scenarios remain NOT_STARTED until manually executed. No runtime binding registry, SQL migration, API, scheduler, context propagator, invalidation service, inference instrumentation, benchmark, empirical validation, GitHub Actions or CI run is implemented or claimed.
