# AL-AR04-620 — External Witness Checkpoint Reconciliation and Independence Semantics

**Identifier:** AL-AR04-620 / AL-620.  
**Parent:** AL-AR04-619, stacked Draft PR #386.  
**Maturity:** L1 documentary architecture; cross-owner semantic interoperability and read-only reconciliation.  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`.  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory. No parallel mind, event ledger, witness service, key store or universal trust score.

## 1. Repository audit and exact architectural gap

AL-620 is deliberately not a generic evidence-integrity or audit subsystem. Existing owners already cover adjacent work:

- **AL-130** owns TraceEvent, provenance, TraceCompletenessReport, replay, EvidenceGraph, hash-chain/Merkle sealing and trusted-journal references. AL-130.10 checks trace completeness; AL-130.11 seals trace integrity and explicitly says a hash does not prove truth or authorship.
- **AL-145** owns EvidenceIntegrityReport for causal diagnosis, including link/hash checks, sequence monotonicity, wall-clock versus monotonic clock, sampling/dropped events, span parentage, version inconsistencies and observability boundaries.
- **AL-602** owns cross-owner verification semantics, owner-native receipts, scope and verdict preservation, composition limits and verifier-independence/reproduction receipt interoperability. It explicitly routes generic verification cases and independence assessment to AL-049.
- **AL-599** owns formal artifact integrity, proof provenance, exact theorem/claim binding, checker/toolchain trust and formal-evidence admission.
- **AL-512** owns claim–target–evidence correspondence and evidence-route qualification.
- **AL-613** owns claim-centric provenance trajectories; AL-600 owns case-centric historical reconstruction.
- **Canonical identity/key/attestation owners** retain identity, key lifecycle and attestation authority; AL-620 cannot establish who controls a key.
- **AL-619** owns accountability request and account-giving protocol, which may consume witness reconciliation results.

**Exact gap:** AL-130 can seal a producer's trace and record a trusted-journal reference; AL-602 can preserve verifier receipts. Neither defines the shared semantic contract for comparing *independent external witness domains* that attest to the existence, inclusion, temporal bound and append-only consistency of the same checkpoint. In particular, the repository needs explicit semantics for witness independence as a multidimensional relationship, common-control/correlation discovery, submission promise versus actual inclusion, split-view/equivocation evidence, cross-witness reconciliation, offline/delayed anchoring and the exact ceiling of claims supported by an external anchor.

AL-620 owns only that cross-domain witness/checkpoint reconciliation contract. It does not own trace creation, hash computation, Merkle verification, key issuance, witness operation, identity, external storage, evidence admission or legal conclusions.

## 2. Normative distinction: integrity, inclusion, consistency, witnessing and truth

These propositions MUST remain separate:

1. **Captured-byte integrity:** the examined bytes match a declared digest. This does not prove who produced them or whether they describe reality.
2. **Submission/acceptance:** a witness/log accepted a submission or issued a promise. This does not prove inclusion yet.
3. **Inclusion:** a specific digest is included in a specific named log tree/checkpoint. This does not prove completeness of the producer's original event stream.
4. **Append-only consistency:** two signed tree heads are consistent under a declared proof and verifier. This does not prove that the log included every event that should have been submitted.
5. **Witnessed existence by a time bound:** a witness receipt supports that a specific digest was submitted/observed no later than a bounded time, subject to the witness's clock, key and trust assumptions. It does not prove the underlying event occurred at that time.
6. **Independent witnessing:** multiple observations come from sufficiently separate trust domains for a declared consumer policy. Different endpoints or keys alone do not establish independence.
7. **Truth and completeness of the underlying history:** require event semantics, producer coverage, independent observation and competent evidence routes beyond a hash or transparency log.

A signed receipt proves a statement was signed under a key; identity, authority, honest observation and key custody remain separate trust questions. A cryptographically valid proof can faithfully prove inclusion of a false or incomplete record.

## 3. Canonical ownership and non-duplication

| Concern | Canonical owner | AL-620 role |
|---|---|---|
| Event trace, provenance, completeness and sealing | AL-130 | Consume SealedTraceManifest, TraceCompletenessReport and owner receipts |
| Causal-diagnostic evidence integrity | AL-145 | Consume scoped EvidenceIntegrityReport; no duplicate checks |
| Assurance receipt semantics and independent verification case | AL-602 / AL-049 | Consume exact verifier-independence and verification receipts |
| Formal artifact/proof integrity and trust base | AL-599 | Consume exact artifact/checker receipts |
| Claim-to-target evidence correspondence | AL-512 | Consume correspondence and route qualifications |
| Claim trajectory and historical case reconstruction | AL-613 / AL-600 | Consume read-only provenance and case references |
| Identity, key lifecycle, attestation | Canonical identity/key owners | Consume identity, validity and attestation references |
| Accountability request and answer-giving | AL-619 | Provide witness reconciliation as bounded evidence |
| Cross-domain external witness semantics | **AL-620** | Own witness-domain comparison, independence profile, checkpoint lifecycle correspondence and conclusion ceilings |

No owner authority is transferred. A missing owner service never authorizes a local shadow record or substitute verdict.

## 4. Core data contracts

### 4.1 WitnessDomainReference (WDR)

`WDR = (witness_id, service_instance, namespace, operator_owner, identity_ref, key_refs, software_measurement_ref, policy_revision, jurisdiction, retention_policy, trust_domain)`

WDR is a reference bundle, not a new identity registry.

### 4.2 CheckpointClaim (CC)

`CC = (claim_id, subject_ref, subject_digest, canonicalization_profile, log_namespace, witness_ref, proposition_type, scope, time_bound, proof_refs, owner_receipts, limitations)`

Allowed proposition types include `SUBMITTED_TO`, `ACCEPTED_BY`, `INCLUDED_IN_TREE`, `CONSISTENT_WITH_PRIOR_TREE`, `OBSERVED_BY_WITNESS`, `EXISTED_NO_LATER_THAN` and `UNCLASSIFIED`. Each has a separate evidentiary meaning.

### 4.3 WitnessIndependenceProfile (WIP)

`WIP = (witness_ref, legal_control, administration, operators, infrastructure, cloud_account, network, credential_custody, key_custody, software_supply_chain, funding, jurisdiction, evidence_refs, unknown_dimensions, profile_revision)`

Each dimension is `INDEPENDENT`, `SHARED`, `UNKNOWN`, `NOT_APPLICABLE` or `CONFLICTED`. No scalar trust score is produced.

### 4.4 WitnessReconciliationRecord (WRR)

`WRR = (reconciliation_id, subject_digest, proposition_type, witness_refs, checkpoint_refs, temporal_scope, independence_profiles, inclusion_states, consistency_states, conflicts, coverage_limits, consumer_policy_ref, conclusion_ceiling, owner_receipts, unresolved_frontier, revision)`

WRR stores references and derived semantic comparisons only. The canonical receipts and proof artifacts remain with their owners.

### 4.5 Evidence proposition ceiling

AL-620 can state, at most, the proposition actually supported by its receipts: digest integrity; submission accepted; inclusion in named tree; consistency of named checkpoints; digest witnessed by a time bound; or insufficient evidence. It cannot infer event truth, intent, producer honesty, complete capture, non-repudiation, legal admissibility or absence of omitted events.

## 5. Witness and checkpoint lifecycle

A witness submission can move through distinct owner-native states:
- `NOT_SUBMITTED`
- `SUBMISSION_ATTEMPTED`
- `ACCEPTED_PROMISE_ISSUED`
- `INCLUSION_PENDING`
- `INCLUSION_PROVED`
- `CONSISTENCY_PROVED`
- `DELAYED_ANCHOR`
- `WITNESS_UNAVAILABLE`
- `PROOF_UNAVAILABLE`
- `CONTESTED`
- `REVOKED_OR_COMPROMISED`
- `INDETERMINATE`

These are semantic interoperability states, not commands to a witness service. A promise/receipt, inclusion proof and consistency proof are distinct evidence artifacts. A later witness timestamp never rewrites the event time.

## 6. Independence and common-mode risk

Witness count is not witness independence. Profiles must consider administrative control, operators, infrastructure, cloud accounts, networks, credentials, signing-key custody, software supply chain, funding and jurisdiction. Unknown dimensions remain unknown. Multiple witnesses may be independent in one dimension and correlated in another. Consumer policies define required dimensions and quorum; AL-620 does not invent universal thresholds.

## 7. Completeness and omission boundary

An append-only log can establish consistency of entries already committed to that log. It cannot, without a separate submission obligation and coverage mechanism, establish that every relevant producer event was submitted. AL-620 therefore distinguishes:
- integrity of committed bytes;
- inclusion of a checkpoint;
- consistency of log growth;
- coverage of expected checkpoint obligations;
- completeness of the producer event population.

A gap can arise before submission, during offline operation, during network partition, from recorder suppression, from witness unavailability or after retention expiry. The origin may remain unknown. Absence of a witness receipt is not evidence that the underlying event did not occur.

## 8. Twenty-six detailed procedures

### AL620.01 — External witness domain and trust-boundary classification

**Purpose:** Define the external witness as a separately governed evidence source and distinguish it from the producer, recorder, storage operator, verifier and account-giver.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Classify each participant as producer, recorder, witness, log operator, storage custodian, verifier, relying party or reviewer.
2. Record organizational and technical trust boundaries and the exact claim each boundary can attest.
3. Distinguish a witness that observes a submission from a witness that independently observes the underlying event.
4. Emit a typed witness-domain manifest; do not infer independence from different names, URLs or certificates.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.02 — Checkpoint claim typing and bounded proposition definition

**Purpose:** Specify exactly what a checkpoint is claimed to establish: existence by a time bound, inclusion in a named log, append-only consistency, observation by a witness or another explicitly typed proposition.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Parse the proposed checkpoint claim into atomic propositions: digest existed by time T; witness accepted submission; entry included in log tree N; tree N is consistent with tree M; witness observed an external event; or another declared proposition.
2. Bind every proposition to a subject digest, namespace, log identity, scope, time semantics and proof type.
3. Reject untyped claims such as 'verified', 'immutable' or 'complete' unless expanded into bounded propositions.
4. Emit a checkpoint claim manifest and conclusion ceiling.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.03 — Witness identity and key-provenance reference resolution

**Purpose:** Resolve witness identity, service instance, key lineage, software/configuration identity and authority through canonical identity and attestation owners.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Resolve the witness through canonical identity and key-provenance owners.
2. Pin service identity, key ID, key validity interval, certificate/attestation chain, software measurement and relevant configuration revision.
3. Distinguish a cryptographic signature from identity assurance and authority to witness the declared subject.
4. Emit an identity-reference bundle; unresolved identity remains UNKNOWN.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.04 — Witness independence dimension decomposition

**Purpose:** Decompose independence into administrative, operational, infrastructure, credential, software, jurisdictional, funding and control dimensions without a scalar trust score.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Assess independence separately across legal entity, administration, operators, infrastructure, cloud/account, network, credentials, key custody, software supply chain, funding and jurisdiction.
2. Mark each dimension INDEPENDENT, SHARED, UNKNOWN, NOT_APPLICABLE or CONFLICTED with source evidence.
3. Preserve independence as a vector; do not compute a universal trust score.
4. Emit a witness-independence profile for downstream policy evaluation.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.05 — Witness relationship and common-control dependency mapping

**Purpose:** Identify common operators, shared credentials, shared cloud/control planes, common software and correlated failure modes among nominally distinct witnesses.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Compare witness profiles for common parent organization, administrators, privileged accounts, cloud control plane, network provider, key custodian, software build and update channel.
2. Identify common-mode compromise and correlated outage paths.
3. Distinguish organizational independence from technical diversity and operational separation.
4. Emit dependency edges and unresolved correlations; do not count correlated witnesses as independent merely because they are separate services.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.06 — Checkpoint submission and receipt semantic correspondence

**Purpose:** Bind a submitted checkpoint to the exact receipt returned by the witness and preserve promise, acceptance, inclusion and proof-availability as separate states.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Resolve submission request, signed promise/acceptance receipt, subsequent inclusion receipt and proof availability as separate owner records.
2. Match exact digest, canonical serialization, namespace, log identity and submitted metadata.
3. Record maximum merge delay or equivalent service commitment only when declared by the witness policy.
4. Emit lifecycle correspondence; a promise to include is not proof of inclusion.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.07 — Timestamp and temporal-attestation interpretation

**Purpose:** Interpret witness time claims, clock source, uncertainty interval, receipt time and publication time without treating a timestamp as proof of event time.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Preserve event time, local record time, submission time, witness receipt time, tree-head timestamp, publication time and retrieval time independently.
2. Capture clock source, synchronization evidence, uncertainty interval, timezone and monotonic/sequence counters.
3. Compare time claims only within their declared accuracy and authority.
4. Emit temporal-attestation interpretation; never equate witness timestamp with exact event occurrence time.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.08 — Append-only consistency proof correspondence

**Purpose:** Consume append-only consistency proofs and compare tree heads without implementing a Merkle algorithm or assuming a log is honest.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Resolve the log's signed tree heads and the proof relating earlier and later tree sizes.
2. Verify that the proof was evaluated by the canonical verifier owner and pin its exact receipt and algorithm/version.
3. Preserve log identity, old/new tree sizes, roots and proof references.
4. Emit APPEND_ONLY_CONSISTENT, INCONSISTENT, NOT_CHECKED or INDETERMINATE from the owner receipt; do not implement hash-tree verification here.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.09 — Checkpoint inclusion and record-membership correspondence

**Purpose:** Consume inclusion proofs to determine whether a specific checkpoint digest appears in a specific witnessed log state.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Resolve the exact checkpoint digest and inclusion proof against a specific signed tree head and log namespace.
2. Pin leaf index, tree size, root digest, log identity and verifier receipt.
3. Distinguish inclusion in one witnessed tree from completeness of the producer's event history.
4. Emit INCLUSION_CONFIRMED, NOT_INCLUDED, NOT_CHECKED or INDETERMINATE within the proof's exact scope.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.10 — Cross-witness observation reconciliation

**Purpose:** Compare observations from distinct witnesses and preserve agreement, partial overlap, incompatible views and missing observations.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Collect witness observations for the same checkpoint proposition and comparable time/scope.
2. Align only fields whose semantic types and canonicalization rules are compatible.
3. Classify agreement, partial agreement, incomparable scope, delayed observation, contradiction and missing observation.
4. Emit a cross-witness reconciliation matrix without selecting a preferred witness absent a declared policy.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.11 — Equivocation and split-view detection semantics

**Purpose:** Represent incompatible signed checkpoints or divergent histories as possible equivocation/fork evidence without prematurely asserting malicious intent.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Detect incompatible signed tree heads, same log identity with conflicting roots for equivalent tree size/time, rollback, inconsistent sequence or divergent histories.
2. Preserve each signed statement and acquisition provenance.
3. Distinguish possible equivocation, benign fork, split view, stale cache, key compromise and unresolved protocol fault as hypotheses.
4. Emit an equivocation alert with evidence and competing explanations; do not declare intent or maliciousness.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.12 — Witness coverage and omission-detection limits

**Purpose:** State what periods, event classes, subjects and boundaries are covered, and what omissions cannot be detected from available witness evidence.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Bind coverage claims to a declared event population, producer boundary, time interval, event classes and submission obligations.
2. Compare expected checkpoint obligations with observed submissions, receipts, inclusion and witness continuity.
3. Identify gaps caused by uninstrumented events, producer suppression, network partition, witness outage, retention expiry or unknown obligation coverage.
4. Emit a coverage map and explicit inability-to-prove-absence statements; an internally consistent log is not proof that no entries were omitted before submission.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.13 — Quorum policy interpretation and independence constraints

**Purpose:** Interpret a consumer-declared witness quorum while preserving independence dimensions and preventing multiple correlated witnesses from masquerading as independent.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Load a consumer-defined quorum and required independence dimensions.
2. Evaluate witness count, domain separation, independence profile, proof freshness and failure correlation separately.
3. Reject double counting of multiple keys, tenants or endpoints controlled by one trust domain when policy requires independence.
4. Emit policy-specific quorum state; never invent a default threshold or universal quorum.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.14 — Offline and disconnected witness continuity

**Purpose:** Preserve offline capture, local checkpointing, deferred anchoring and later synchronization as distinct temporal facts.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Record local checkpoint creation and offline storage as local events with exact clock and sequence semantics.
2. When connectivity returns, bind later witness receipts to the original digest and actual submission/receipt times.
3. Preserve the interval during which the checkpoint had no external witness.
4. Emit OFFLINE_UNWITNESSED, SUBMITTED_LATER, ANCHORED_LATER or FAILED_TO_ANCHOR as distinct states.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.15 — Delayed anchoring and retrospective checkpoint handling

**Purpose:** Handle a checkpoint anchored after the event or after the incident without backdating or implying contemporaneous witnessing.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Compare the claimed event time with the later witness receipt and publication times.
2. State only that the digest was presented to or included by the witness no later than the supported bound.
3. Preserve any gap between event occurrence and checkpoint creation as an unwitnessed interval.
4. Emit a retrospective anchoring qualification; never backdate the witness or imply contemporaneous observation.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.16 — Witness key rotation revocation and compromise history

**Purpose:** Resolve key lifecycle events and historical validity; do not treat current key status as proof of past or present trust.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Resolve key creation, activation, rotation, expiry, suspension, revocation and compromise notices from canonical key owners.
2. Evaluate signature validity against historical key state and declared signing-time evidence.
3. Distinguish signature cryptographic validity, key identity, signer authority and compromise uncertainty.
4. Emit historical key-validity assessment with unresolved intervals; current revocation does not automatically erase historical evidence, and later compromise may weaken it.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.17 — Witness service failure and unavailable-evidence preservation

**Purpose:** Represent unavailable, partitioned, failed, censored or silent witness services without converting silence into a negative observation.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Classify witness silence as not queried, unreachable, timeout, policy refusal, partitioned, service failure, censored or unknown.
2. Preserve attempted query, endpoint, time, retry and network evidence.
3. Do not treat absence of a witness response as evidence that no event or checkpoint existed.
4. Emit availability limitation and recovery route; keep affected claims INDETERMINATE.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.18 — Anchor scope binding and subject-version correspondence

**Purpose:** Bind each witness claim to exact subject, digest, serialization, version, scope and retention boundary.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Match checkpoint digest to exact serialization profile, payload reference, schema version, subject identity and scope.
2. Check that the witness receipt identifies the same bytes or declared canonical representation.
3. Preserve redaction, encryption, compression and normalization boundaries.
4. Emit binding receipt; a digest of a transformed representation does not silently attest to a different source object.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.19 — Cross-domain checkpoint federation and namespace separation

**Purpose:** Federate multiple witness domains while preserving their namespaces, policies, log identities and incompatible semantics.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Keep witness namespaces and trust policies distinct across domains.
2. Resolve federation links, cross-logging receipts and mapping versions without merging log identities.
3. Preserve jurisdiction, retention, disclosure and policy incompatibilities.
4. Emit a federation view of references only; no central transparency log or global identity authority is created.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.20 — Privacy-preserving witness evidence disclosure

**Purpose:** Expose only the minimum witness metadata needed for verification and accountability while preserving protected payload confidentiality.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Classify witness metadata and payload references by confidentiality, personal data, privilege and security sensitivity.
2. Expose digest, log ID, checkpoint size, proof status and time bounds only as permitted.
3. Permit proof-of-existence/inclusion disclosure without revealing protected payload when the owner protocol supports it.
4. Emit a disclosure manifest; privacy redaction must not be represented as absence of the underlying record.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.21 — Conflicting witness statements and dispute preservation

**Purpose:** Preserve contradictory witness statements and route them to competent review without majority voting or silent selection.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Preserve each witness statement as a versioned, attributable owner-native claim.
2. Compare propositions, scopes, time intervals, log identities, keys and proof types.
3. Keep contradictions unresolved until the relevant witness or independent authority responds.
4. Emit a dispute dossier with competing receipts and review routes; no majority vote or silent overwrite.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.22 — Independent verifier receipt handoff and review routing

**Purpose:** Route proof checking and verification independence to canonical verifier owners and preserve their exact receipts.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Route cryptographic proof verification to the registered verification-case owner and independent verifier process.
2. Import exact verification receipt, toolchain, method, scope, reviewer independence and limitations.
3. Distinguish transport acceptance, proof syntax validation, cryptographic verification, witness identity validation and adequacy for a consumer claim.
4. Emit a handoff map; AL-620 does not run proof checkers or certify witnesses.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.23 — Historical witness-set reconstruction and temporal validity

**Purpose:** Reconstruct which witnesses, keys, policies and dependencies were valid at a historical checkpoint time.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Reconstruct witness roster, policy, key status, software identity, log namespace and independence profile valid at the historical checkpoint time.
2. Preserve valid-time and record-time separately for later-issued compromise or revocation notices.
3. Identify retroactive uncertainty and gaps in historical witness-set knowledge.
4. Emit a historical witness snapshot with exact owner revisions.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.24 — Evidence survivability and recovery-boundary reconciliation

**Purpose:** Assess whether witness evidence survives producer failure, witness failure, key compromise, storage loss and network partition, without claiming guaranteed recovery.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Map evidence survival under producer failure, recorder compromise, witness outage, key compromise, storage loss, partition and retention expiry.
2. Distinguish surviving digest/receipt, surviving payload, recoverable proof, independent copy and external timestamp.
3. Do not infer payload recoverability from a surviving hash or anchor.
4. Emit survivability boundaries and recovery dependencies; no backup, archive or recovery service is created.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.25 — Consumer-specific witness sufficiency and conclusion ceiling

**Purpose:** Determine whether available witness evidence is sufficient for a particular consumer proposition and use, with explicit conclusion ceilings.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Translate the consumer's exact question into required witness propositions and minimum independence, freshness and coverage criteria.
2. Evaluate each criterion from canonical receipts and mark unmet/unknown dimensions.
3. State the strongest conclusion supported: integrity of captured bytes, inclusion in a named tree, consistency between checkpoints, witnessed existence by a bound, or none.
4. Emit a use-specific sufficiency statement; no universal authenticity, truth, completeness or non-repudiation claim.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.

### AL620.26 — Retrospective audit reproducibility and witness-policy evolution

**Purpose:** Freeze the exact witness set, checkpoint revisions, policies and receipts needed to reproduce a past reconciliation.

**Inputs:** AL-130 SealedTraceManifest and TraceCompletenessReport references; AL-602 owner-native assurance and verifier receipts; AL-049 verification-case and independence receipts where available; AL-599 artifact-integrity/proof receipts where relevant; canonical identity/key lifecycle/attestation owner references; witness service identity and policy revisions; checkpoint digest and canonical serialization metadata; signed submission/acceptance/inclusion receipts; signed tree heads and inclusion/consistency proofs; witness observation times and clock uncertainty; log namespace and retention policies; network/offline synchronization records; AL-619 account request or incident scope when applicable.

**Operations:**
1. Freeze the witness set, checkpoint versions, policies, keys, proofs, acquisition times and verifier receipts.
2. Reconstruct each reconciliation outcome from exact owner records.
3. Record changed witness policies, new compromise information and any later divergence as subsequent revisions.
4. Emit a reproducibility receipt and preserve prior conclusions with their historical limits.

**Output:** Witness Domain Manifest; Checkpoint Claim Manifest; Witness Identity Reference Bundle; Witness Independence Profile; Common-Control Dependency Map; Submission/Acceptance/Inclusion Lifecycle Correspondence; Temporal Attestation Interpretation; Append-Only Consistency Assessment; Checkpoint Inclusion Assessment; Cross-Witness Reconciliation Matrix; Equivocation Alert and Competing Hypotheses; Witness Coverage Map; Consumer-Policy Quorum Assessment; Offline Continuity Record; Retrospective Anchoring Qualification; Historical Key-Validity Assessment; Witness Availability Limitation; Subject/Version Binding Receipt; Federation Reference View; Disclosure Manifest; Witness Dispute Dossier; Independent Verification Handoff Map; Historical Witness Snapshot; Survivability Boundary Report; Use-Specific Witness Sufficiency Statement; Reproducibility Receipt.

**Failure and recovery:** If witness identity, key lineage, namespace, checkpoint subject, canonicalization, temporal semantics, proof verification, independence or policy is missing or contradictory, retain UNKNOWN, UNVERIFIED, PARTIAL, STALE, CONTESTED, UNAVAILABLE or INDETERMINATE. Preserve raw owner references and acquisition provenance. Request clarification or missing proof from its canonical owner; route suspected equivocation to independent review. Never reconstruct a missing signature, invent a witness, treat silence as negative evidence, infer event truth from an anchor, or silently upgrade an internal hash to an external witness.

**Verification obligation:** An independent reviewer MUST reproduce the semantic reconciliation from pinned witness receipts, checkpoint claims, policy revisions, key/identity owner records and verifier receipts. Verify that every conclusion names the exact proposition, namespace, scope, time bound, independence dimensions and proof status. Confirm that no hash, signature, inclusion proof, consistency proof, timestamp, quorum or witness count is interpreted beyond its defined proposition. Confirm AL-620 created no log, witness, key store, cryptographic verifier, identity authority, archive, scheduler or action authorization. Structural completeness is not proof that a witness was honest or an underlying event occurred.


## 9. Global non-inference constraints

Forbidden unless a separate canonical owner supplies the exact evidence and decision:
- hash match → truthful content;
- signature validity → real-world identity or authority;
- acceptance promise → actual inclusion;
- inclusion → complete producer history;
- consistency → no omitted pre-submission events;
- timestamp → exact event time;
- multiple endpoints → independent witnesses;
- witness quorum → truth;
- witness silence → event absence;
- offline checkpoint later anchored → contemporaneously witnessed event;
- current key status → historically valid signer;
- surviving digest → recoverable payload;
- internally valid log → honest recorder;
- witness disagreement → proven malicious intent.

## 10. Maturity and explicit non-goals

L1 documentary architecture only. AL-620 does not create a witness service, transparency log, hash-chain/Merkle engine, cryptographic verifier, key manager, identity provider, attestation service, external archive, event ledger, evidence database, universal trust score, scheduler, agent or action authorization. It does not replace AL-130, AL-145, AL-602, AL-599, AL-512, AL-613 or AL-619. No runtime, cryptographic implementation, benchmark, legal admissibility, real-world witness honesty or empirical validation is claimed. All 104 validation scenarios begin NOT_STARTED. No CI/GitHub Actions workflow is required or invoked.
