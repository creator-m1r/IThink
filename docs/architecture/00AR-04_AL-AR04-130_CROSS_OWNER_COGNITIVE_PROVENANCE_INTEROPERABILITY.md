# AL-130-COI-001 — Cross-owner cognitive provenance interoperability and reconstruction continuity

**Parent owner:** AL-AR04-130 — Cognitive Trace, Provenance, Deterministic Replay and Decision Audit  
**Status:** L1 / PROPOSED / OWNER_REVIEW_REQUIRED  
**Implementation:** NOT_IMPLEMENTED_BY_THIS_PROFILE  
**Normative rule:** `ITHINK_NO_SIMPLIFICATION = TRUE`  
**Architectural identity:** one Cognitive Identity, one shared Working State, one logical Long-Term Memory and one canonical World Model.

## 1. Purpose and audited gap

IThink already has canonical owners for source provenance, cognitive execution traces, computational causality, span-level attribution, evidence dependence, formal proof admission, claim revision history, decision accountability and historical reconstruction. The gap addressed here is not a missing provenance graph. It is the **explicit, loss-aware interoperability contract** that allows one conclusion to be reconstructed across those owner boundaries without treating similarly named records as equivalent or creating a second authority.

The reconstruction path must be able to answer, for one exact conclusion and one declared historical cutoff:
- which source artifacts and exact revisions were available to IThink;
- which spans, measurements, observations or external responses were actually acquired;
- which transformations and algorithm versions produced intermediate representations;
- which operations actually read values and which control predicates selected branches;
- which evidence supported, contradicted or qualified the conclusion, and which items were dependent;
- which exact claim revision was proposed, assessed, accepted or superseded;
- which formal or empirical verification receipts applied;
- which decision, authority, policy and execution events were involved;
- which owner records are missing, inaccessible, stale, conflicting or outside scope;
- what replay mode is admissible and what it can establish;
- what the explanation can safely state and what must remain unknown.

**Accepted narrow scope:** AL-130 remains the owner of cognitive trace, trace completeness, execution manifests, replay plans/results, provenance bundles and trace-based explanations. This profile defines the exact read-only handoffs and cross-owner completeness requirements between AL-130 and existing canonical owners. It does not create a new provenance engine, graph, event ledger, claim registry, evidence store, proof system, replay engine, memory, World Model, decision authority or truth-maintenance mechanism.

## 2. Canonical owner boundary

| Concern | Canonical owner | AL-130 interoperability role |
|---|---|---|
| Source identity, provenance, immutable source/event history | AL-050 / AL-182 / AL-183 | Pin exact owner records, versions, source digests and receipts. |
| Cognitive trace, event history, execution manifest, replay, trace-based explanation | AL-130 | Primary trace owner and package assembler. |
| Computational dependency, value lineage, control flow, causal execution model, slicing and counterfactual boundaries | AL-144 | Consume exact episode/event/value/dependency and causal assessment references. |
| Composite claim span attribution, quotation, paraphrase, translation, scope and derivation integrity | AL-607 | Consume span-level attribution manifest and owner closure. |
| Evidence dependency graph interoperability and independence lineage | AL-610; canonical evidence owners AL-520/566 | Consume typed dependency mapping and case-specific independence/appraisal receipts. |
| Formalization and proof evidence admission | AL-584 / AL-598 / AL-599 | Reference exact formal statement, checker and owner-admission receipts. |
| Claim identity, revision and epistemic status | AL-435; evidence integration/revision AL-097 | Pin exact claim revision and owner decision. |
| Claim-centric longitudinal trajectory projection | AL-613 | Consume read-only trajectory manifest and owner anchors. |
| Cross-owner revision impact and historical reconstruction | AL-600 | Route corrections, revocations and dependency impact; do not revise claims locally. |
| Runtime decision trace, incident forensics and accountability | AL-072 | Bind decision, authority, execution and outcome events. |
| Safety closure and action constraints | AL-624; action governance AL-575/586 | Preserve safety/authorization references; no action permission inferred. |
| Evidence appraisal, synthesis and uncertainty | AL-479/520/566; AL-601/107 | Consume owner assessments without rescoring or replacing them. |

Owner responsibilities are not transferred by this table. If an owner document, API or receipt is unavailable, the integration status is UNKNOWN/UNAVAILABLE, not inferred from a similarly named AL-130 field.

## 3. Five reconstruction layers that must never collapse

1. **Artifact/source provenance:** where a source artifact or value originated, which revision was acquired and how it was transformed.
2. **Observed computational execution:** which runtime operation actually read or generated a value, which control predicate selected a branch and which execution version ran.
3. **Evidence support/dependence:** which evidence item supports, contradicts or qualifies a proposition and whether sources share data, models, calibration or other dependencies.
4. **Epistemic/claim history:** which proposition revision was proposed, assessed, accepted, rejected, superseded or valid at a historical cutoff.
5. **Decision/authority history:** which proposal was selected, which authority permitted it, whether execution occurred and whether the intended outcome was verified.

Causal influence is a further owner-governed assessment, not a synonym for any of the five layers. A source may be present in a bundle without having been read; a value may be read without affecting a branch; evidence may support a claim without being used in a specific decision; a claim may be accepted without being formally proved; a decision may be selected without authorization; an authorized action may not execute.

## 4. Canonical artifacts and read-only handoff contract

The profile reuses owner-native artifacts rather than defining replacements:
- AL-130: CognitiveTrace, TraceEvent, TraceEntity, ExecutionManifest, EvidenceLink, TraceCompletenessReport, SealedTraceManifest, ReplayPlan, ReplayResult, ReplayDivergenceReport, DecisionRecord, TraceBasedExplanation and ProvenanceBundle.
- AL-144: ExecutionEpisode, ExecutionEvent, ValueVersion, DependencyEdge, causal model, dynamic/static slices, ExplanationClaim and replay/causal receipts.
- AL-607: AttributionAuditHeader, SpanBinding, SourceRoleBinding, DerivationEdge, AttributionChain, SpanScopeDelta, AttributionManifest and AttributionClosureReceipt.
- AL-610: InteropHeader, OwnerGraphPin, NodeIdentityMap, EdgeSemanticMap, LineageBundle, DependenceCoverageMatrix, UnmappedFrontier and InteropReceipt.
- AL-613: trajectory query contract, owner anchor manifest, Trajectory Projection Manifest (TPM), event/link projections, completeness vector and projection replay package.
- AL-599: formalization dossier, proof obligation, checker receipt, independent checker, witness/counterexample, proof provenance, reproduction bundle and owner adjudication.
- AL-600: revision case, owner snapshots, dependency impact, revalidation requests/receipts, historical cutoff reconstruction and closeout.
- AL-072: runtime decision trace, incident case, authority/accountability ledger, replay boundary and outcome evidence.
- AL-050/182/183: canonical source provenance, append-only event history and provenance lifecycle.

The crosswalk is an interoperability contract only. It must not mint owner-native IDs, copy full payloads into a second store, or make local mappings canonical. Exact references, schema versions, owner receipts, digests and scope remain attached to every handoff.

## 5. Historical availability and time semantics

A reconstruction query MUST declare:
- target conclusion and exact AL-435 claim/revision identity;
- task, trace, execution episode and decision identity where applicable;
- cutoff semantics and temporal interpretation;
- intended question: source origin, actual use, derivation, evidence support, claim revision, decision basis or replay;
- owner coverage and permitted access;
- requested reconstruction depth and completeness acceptance criteria.

Preserve independently:
- world/event occurrence time;
- source publication time;
- acquisition/receipt time;
- time the source became available to the relevant cognitive task;
- evidence assessment time;
- claim proposal/owner acceptance/publication time;
- decision and authorization time;
- runtime execution time;
- record/ingestion time;
- logical/causal ordering and owner sequence/watermark.

No later-acquired evidence may be inserted into an earlier system-knowledge snapshot. Temporal precedence is not causal influence. Incomparable events remain partially ordered. Clock skew, uncertainty and interval-valued time are preserved.

## 6. Status and missingness preservation

Every owner response retains its native status and is mapped only through an explicit, versioned correspondence. At minimum distinguish:
- PRESENT_AND_PINNED;
- PRESENT_BUT_STALE;
- OWNER_UNAVAILABLE;
- RECORD_NOT_FOUND;
- ACCESS_DENIED;
- LAWFULLY_DELETED;
- NOT_INDEXED;
- NOT_REPORTED;
- NOT_ASSESSED;
- NOT_EXECUTED;
- UNMAPPED;
- CONFLICTED;
- CORRUPTED;
- NOT_APPLICABLE_WITH_SCOPE_RATIONALE.

These conditions are not interchangeable. In particular, NOT_REPORTED is not a negative finding, NOT_ASSESSED is not a failed assessment, NOT_EXECUTED is not a successful dry run, and ACCESS_DENIED is not evidence of absence.

## 7. Replay and reconstruction classes

AL-130 retains the canonical replay vocabulary. Cross-owner reconstruction adds no stronger replay mode:
- EXACT_REPLAY: exact required artifacts, algorithms, configuration, environment, deterministic state and recorded external inputs are pinned.
- SEMANTIC_REPLAY: a predeclared semantic contract is evaluated against replay outputs.
- STRUCTURAL_REPLAY: the operation/dependency structure is reconstructed, but value identity is not claimed.
- FORENSIC_RECONSTRUCTION: known remnants and explicit assumptions support a bounded historical reconstruction.
- PROJECTION_REPLAY: an AL-613 read-only trajectory projection is regenerated from exact owner snapshots and mapping versions; this is not execution replay.
- NON_REPRODUCIBLE / BLOCKED / INCONCLUSIVE: prerequisites or owner snapshots are insufficient.

A successful projection replay does not prove that the original computation was correct. A successful execution replay does not prove source truth or claim validity. A formal proof reproduction does not establish that the proved statement was the proposition actually used by a historical decision unless exact claim and decision bindings are present. External effects remain disabled by default.

## 8. Sixteen detailed procedures

### AL130.COI.01 — Resolve canonical owner and responsibility boundary

**Purpose:** Resolve canonical owner and responsibility boundary.

**Inputs:** AL-130 trace ID and task; owner-native IDs and exact interface revisions from AL-050/182/183, AL-144, AL-607, AL-610, AL-613, AL-599, AL-600 and AL-072.

**Operations:** Resolve each artifact to exactly one canonical owner for its semantics; record producer/consumer roles, read-only operation, authority, revision and receipt contract. Distinguish shared identifiers from shared ownership. Where two owners both reference a concept, retain their separate views and explicit handoff.

**Output:** Owner responsibility and interface binding matrix.

**Failure and recovery:** Missing or conflicting owner declarations remain OWNER_UNRESOLVED; no inferred ownership.

**Verification obligation:** Every mapped semantic field has a single authoritative owner and explicit consumer.

### AL130.COI.02 — Pin trace, execution and claim identities

**Purpose:** Pin trace, execution and claim identities.

**Inputs:** CognitiveTrace, TraceEvent, ExecutionEpisode, DecisionRecord, AL-435 ClaimRevision, task and Working State snapshot.

**Operations:** Pin trace_id, event IDs, execution episode, exact target entity/value version, claim identity and revision family, decision ID and relevant state snapshot. Preserve identity-resolution receipts; never join by text similarity, timestamps or branch labels alone.

**Output:** Pinned reconstruction subject manifest.

**Failure and recovery:** Ambiguous identity remains separate candidate branches; no fuzzy merge.

**Verification obligation:** All subsequent projections refer to the same pinned subject and cutoff.

### AL130.COI.03 — Bind immutable source artifacts and retrieval history

**Purpose:** Bind immutable source artifacts and retrieval history.

**Inputs:** AL-050/182/183 source provenance, AL-613 owner anchor manifest, source snapshots, acquisition receipts and access decisions.

**Operations:** Bind exact artifact revision, content digest where permitted, native locator, retrieval/acquisition time, publication time, source status, access/retention state and transformation lineage. Distinguish what existed, what was published, what IThink acquired and what was available at decision time.

**Output:** Source anchor references attached to trace provenance.

**Failure and recovery:** Missing or legally deleted content is represented as unavailable; no reconstruction is mislabeled exact.

**Verification obligation:** Source identity and historical availability are independently preserved.

### AL130.COI.04 — Map execution trace to computational dependency evidence

**Purpose:** Map execution trace to computational dependency evidence.

**Inputs:** AL-130 TraceEvent/ExecutionManifest and AL-144 ExecutionEpisode/ExecutionEvent/ValueVersion/DependencyEdge.

**Operations:** Map AL-130 event and entity references to AL-144 episode and value versions using explicit interface receipts. Preserve data-read, data-write, control, call, resource, permission, temporal and causal-candidate edge classes separately. Distinguish static potential dependency from observed dynamic use.

**Output:** AL-130↔AL-144 execution crosswalk.

**Failure and recovery:** A missing event-to-value mapping remains a trace gap; no inferred runtime event is created.

**Verification obligation:** Every claimed computation dependency is tied to actual trace evidence or labeled potential/unknown.

### AL130.COI.05 — Preserve source-span attribution across transformations

**Purpose:** Preserve source-span attribution across transformations.

**Inputs:** AL-607 AttributionManifest, SpanBinding, SourceRoleBinding, DerivationEdge, SpanScopeDelta and owner receipts.

**Operations:** Attach exact source/output spans and native locators to the transformation entities in the trace. Preserve quote, paraphrase, translation, OCR, transcription, summary, synthesis, inference and generated connective roles. Keep speaker, scope, polarity, modality, quantifier and caveat deltas.

**Output:** Span-level attribution references and unresolved frontier.

**Failure and recovery:** Paragraph-level citation cannot close a missing span mapping; unsupported connective text remains uncovered.

**Verification obligation:** Every output clause represented as source-bearing or explicitly generated/inferred/unknown.

### AL130.COI.06 — Bind evidence dependence and independence lineage

**Purpose:** Bind evidence dependence and independence lineage.

**Inputs:** AL-610 owner graph pins, relation maps, AL-520 EDG and AL-566 EIG receipts, AL-479/520 synthesis references.

**Operations:** Map support/refutation/qualification separately from derivation ancestry and computational dependency. Preserve shared data, samples, instruments, calibration, models, code, protocol, funding, personnel and source overlap dimensions. Never treat missing edges as independence or multiple reports as independent evidence.

**Output:** Evidence dependence and provenance references.

**Failure and recovery:** Unmapped or unavailable dependence remains UNKNOWN/PARTIAL and is routed to AL-610/AL-566/AL-520.

**Verification obligation:** Evidence count and strength are not inflated by duplicated or dependent sources.

### AL130.COI.07 — Bind epistemic claim identity and revision history

**Purpose:** Bind epistemic claim identity and revision history.

**Inputs:** AL-435 claim IDs/revisions and assessments; AL-613 trajectory subject manifest; AL-600 revision case and owner receipts.

**Operations:** Bind each reasoning result to the exact claim revision it proposed, assessed, accepted, superseded or left unresolved. Distinguish generated candidate, owner-reviewed proposal, published revision and current status. Use AL-613 only as a read-only longitudinal projection.

**Output:** Claim-revision references in the provenance bundle.

**Failure and recovery:** No automatic promotion or status change follows from a trace or replay.

**Verification obligation:** A conclusion can be reconstructed as known/available/accepted at a declared historical cutoff.

### AL130.COI.08 — Bind formal proof and verification evidence

**Purpose:** Bind formal proof and verification evidence.

**Inputs:** AL-599 formal evidence admission, AL-584/598 formalization, proof/checker receipts, AL-041 scientific conclusion adequacy and owner scope.

**Operations:** Link formal statement, formalization version, trusted base, axioms, assumptions, checker/tool, witness/counterexample, independent checker, verification scope and owner admission. Keep proof evidence separate from runtime trace, empirical evidence and natural-language rationale.

**Output:** Formal verification references and boundary declaration.

**Failure and recovery:** A trace event or model output cannot be promoted into a proof receipt; missing checker evidence stays NOT_ADMITTED/UNKNOWN.

**Verification obligation:** Formal status is consumed from canonical proof owners without reinterpretation.

### AL130.COI.09 — Bind decision accountability and action boundary

**Purpose:** Bind decision accountability and action boundary.

**Inputs:** AL-072 DecisionRecord, AL-575/586 action governance, AL-624 safety closure and AL-130 local decision references.

**Operations:** Bind proposal, deliberation, selection, authorization, execution, observed outcome and verification as distinct lifecycle events. Preserve decision maker, reviewer, approver, authority scope, policy revision, reversibility and side-effect receipt. No execution is inferred from selection.

**Output:** Decision and action-boundary crosswalk.

**Failure and recovery:** Authorization without execution and execution without outcome evidence remain separate incomplete states.

**Verification obligation:** No trace or replay artifact grants action authority.

### AL130.COI.10 — Reconcile temporal and causal semantics

**Purpose:** Reconcile temporal and causal semantics.

**Inputs:** AL-595 temporal semantics; AL-144 causal graph; AL-613 event roles/cutoffs; AL-600 historical snapshots.

**Operations:** Preserve event time, valid time, publication time, acquisition time, assessment time, decision time, record time, logical order and owner sequence separately. Temporal precedence, information use, computational dependence and causal influence remain distinct relations.

**Output:** Temporal and causal correspondence report.

**Failure and recovery:** Clock uncertainty or incomparable events remain partial order; no timestamp-only causal edge.

**Verification obligation:** All causal claims have AL-144/domain-owner evidence and explicit assumptions.

### AL130.COI.11 — Check provenance-of-provenance and nested derivations

**Purpose:** Check provenance-of-provenance and nested derivations.

**Inputs:** AL-130 ProvenanceBundle; AL-607 nested quotation chains; AL-610 LineageBundle; AL-050/182/183 provenance records.

**Operations:** Trace the provenance record itself: who created/imported/normalized/validated it, from which owner receipt and schema version, with which transformation and digest. Preserve nested source chains and avoid circular self-attestation. An importer may attest to receipt integrity, not truth of the imported assertion.

**Output:** Nested provenance closure and self-attestation findings.

**Failure and recovery:** Circular provenance or unverified upstream receipt remains OPEN/UNVERIFIED.

**Verification obligation:** Every material handoff has source and receiver provenance without circularly certifying itself.

### AL130.COI.12 — Assess completeness across owner boundaries

**Purpose:** Assess completeness across owner boundaries.

**Inputs:** AL-130 TraceCompletenessReport and owner-specific completeness/watermark/coverage receipts.

**Operations:** Compute a vector of coverage dimensions: trace events, source anchors, transformations, value dependencies, span attribution, evidence dependence, claim revisions, formal verification, decision accountability, time/cause and access. Keep owner unavailability, missing, denied, deleted, corrupt, stale, not indexed, not assessed and not applicable distinct.

**Output:** Cross-owner completeness vector and gap ledger.

**Failure and recovery:** A high aggregate percentage cannot hide a missing mandatory dimension; no scalar completeness score.

**Verification obligation:** Completeness claims are scoped to declared owners, artifacts, cutoff and purpose.

### AL130.COI.13 — Determine replay and reconstruction eligibility

**Purpose:** Determine replay and reconstruction eligibility.

**Inputs:** AL-130 ExecutionManifest/ReplayPlan; AL-144 determinism envelope; AL-613 projection replay manifest; AL-599 proof reproduction bundle.

**Operations:** Classify the target as exact, semantic, structural, forensic, projection-only or non-reproducible. Pin code, data, environment, toolchain, random state, owner snapshots, mapping versions and external recorded responses. Separate replaying computation from replaying a projection and from re-running a proof checker.

**Output:** Replay eligibility and boundary assessment attached to existing AL-130 replay artifacts.

**Failure and recovery:** Missing prerequisites downgrade or block replay; no live external effect by default.

**Verification obligation:** Replay mode is selected before execution and never overstated.

### AL130.COI.14 — Compare replay outputs without rewriting history

**Purpose:** Compare replay outputs without rewriting history.

**Inputs:** Original sealed trace, new replay trace, exact input manifest, semantic contract, tolerances fixed before comparison.

**Operations:** Compare source and owner snapshot digests, event partial order, value versions, transformation outputs, claim/attribution mappings and decision evidence. Localize first divergence and classify cause. Replay creates a new trace and does not modify original evidence, claim status or memory.

**Output:** Replay divergence report with cross-owner affected references.

**Failure and recovery:** Post-hoc tolerance, missing snapshots or semantic mismatch yields INCONCLUSIVE/DIVERGED.

**Verification obligation:** Original and replay histories remain immutable and separately attributable.

### AL130.COI.15 — Coordinate revision, correction and invalidation

**Purpose:** Coordinate revision, correction and invalidation.

**Inputs:** AL-600 case, AL-071 applicability/revocation, AL-097/435 epistemic revision, AL-607 corrections/retractions and AL-610 dependency changes.

**Operations:** When a source, claim, mapping, rule, owner schema, proof model or execution trace is corrected/revoked, submit exact owner-pinned impact references to AL-600 and relevant canonical owners. Preserve old trajectory, new trajectory, affected conclusions and revalidation receipts. Do not independently mutate owner state.

**Output:** Revision-coordination handoff references.

**Failure and recovery:** No automatic cascade rewrite; owner unavailable leaves affected use unresolved/stale according to canonical owner.

**Verification obligation:** Every correction has explicit affected scope and owner disposition.

### AL130.COI.16 — Publish evidence-bounded explanation and close integration

**Purpose:** Publish evidence-bounded explanation and close integration.

**Inputs:** All owner receipts, trace completeness, replay and divergence results, AL-613 projection manifest, access and retention decisions.

**Operations:** Generate a read-only explanation whose clauses link to exact event/entity/claim/source span/evidence/proof/decision references. Display unknown frontier, unavailable owners, temporal cutoff, replay class, semantic losses, conflicts and non-claims. Retain the package and mapping revisions under existing AL-130 lifecycle; no new graph store or truth record.

**Output:** Cross-owner explanation and integration closeout references in ProvenanceBundle.

**Failure and recovery:** Any missing mandatory receipt, unresolved conflict, access restriction or stale owner snapshot prevents complete closure.

**Verification obligation:** A reviewer can follow every material sentence to canonical records and see what is not known.

## 9. Normative interoperability invariants

- **COI-INV-001 (identity-and-ownership):** Each semantic artifact is resolved to its canonical owner before interpretation.
- **COI-INV-002 (identity-and-ownership):** Owner identity, artifact identity and consumer identity remain distinct.
- **COI-INV-003 (identity-and-ownership):** Every owner reference pins exact record ID, revision and schema version.
- **COI-INV-004 (identity-and-ownership):** A matching label or URI does not establish semantic identity.
- **COI-INV-005 (identity-and-ownership):** Cross-owner mapping records source and receiver roles explicitly.
- **COI-INV-006 (identity-and-ownership):** Read-only projections do not become canonical owner records.
- **COI-INV-007 (identity-and-ownership):** No second provenance, causal, evidence, claim or memory registry is created.
- **COI-INV-008 (identity-and-ownership):** Conflicting owner definitions remain unresolved until canonical adjudication.
- **COI-INV-009 (identity-and-ownership):** Owner unavailability is not interpreted as absence of data.
- **COI-INV-010 (identity-and-ownership):** A local adapter cannot silently assume owner authority.
- **COI-INV-011 (identity-and-ownership):** Imported owner receipts retain original issuer identity and scope.
- **COI-INV-012 (identity-and-ownership):** A receiver's transport receipt does not attest to source truth.
- **COI-INV-013 (identity-and-ownership):** One cognitive identity is preserved across internal workers and skills.
- **COI-INV-014 (identity-and-ownership):** External people, models and services remain distinct agents/actors.
- **COI-INV-015 (identity-and-ownership):** A specification is not runtime evidence.
- **COI-INV-016 (identity-and-ownership):** All mapping rules and interface revisions are version-pinned.
- **COI-INV-017 (source-and-transformation-lineage):** Source artifact revision and content digest are pinned where lawful and available.
- **COI-INV-018 (source-and-transformation-lineage):** Publication time and system acquisition time are distinct.
- **COI-INV-019 (source-and-transformation-lineage):** Acquisition time and actual decision availability time are distinct.
- **COI-INV-020 (source-and-transformation-lineage):** A source correction creates a new version or owner event; history is not overwritten.
- **COI-INV-021 (source-and-transformation-lineage):** Every transformation identifies inputs, outputs, algorithm/rule version and actor/tool.
- **COI-INV-022 (source-and-transformation-lineage):** Multi-input transformations preserve every parent input.
- **COI-INV-023 (source-and-transformation-lineage):** Transformation loss, assumptions and uncertainty changes remain explicit.
- **COI-INV-024 (source-and-transformation-lineage):** A transformed artifact is not silently treated as a primary source.
- **COI-INV-025 (source-and-transformation-lineage):** Nested quotation and citation chains preserve each hop.
- **COI-INV-026 (source-and-transformation-lineage):** A summary is not evidence that the primary source was inspected.
- **COI-INV-027 (source-and-transformation-lineage):** OCR/transcription uncertainty remains attached to derived text.
- **COI-INV-028 (source-and-transformation-lineage):** Missing source payloads remain unavailable, not reconstructed by guess.
- **COI-INV-029 (source-and-transformation-lineage):** Rights, license, privacy and retention restrictions survive every handoff.
- **COI-INV-030 (source-and-transformation-lineage):** Provenance of provenance is independently traceable.
- **COI-INV-031 (source-and-transformation-lineage):** Circular self-attestation cannot close source authenticity.
- **COI-INV-032 (source-and-transformation-lineage):** A content hash proves byte fixity only under its digest assumptions, not truth.
- **COI-INV-033 (execution-and-computation-lineage):** AL-130 remains the owner of cognitive trace and replay artifacts.
- **COI-INV-034 (execution-and-computation-lineage):** AL-144 remains the owner of computational dependency and causal execution analysis.
- **COI-INV-035 (execution-and-computation-lineage):** An AL-130 event maps to an AL-144 event only through an explicit pinned receipt or crosswalk.
- **COI-INV-036 (execution-and-computation-lineage):** Actual data reads are distinct from static potential dependencies.
- **COI-INV-037 (execution-and-computation-lineage):** Control dependencies preserve the predicate and branch outcome.
- **COI-INV-038 (execution-and-computation-lineage):** Resource and permission dependencies are not collapsed into data dependencies.
- **COI-INV-039 (execution-and-computation-lineage):** A value version identifies its producing event and exact inputs.
- **COI-INV-040 (execution-and-computation-lineage):** Missing instrumentation is represented as a trace gap.
- **COI-INV-041 (execution-and-computation-lineage):** A read event does not automatically imply material influence on the final result.
- **COI-INV-042 (execution-and-computation-lineage):** A dependency edge does not automatically prove counterfactual causation.
- **COI-INV-043 (execution-and-computation-lineage):** Causal claims require AL-144/domain-owner admissibility and assumptions.
- **COI-INV-044 (execution-and-computation-lineage):** Temporal precedence is never upgraded to causal influence.
- **COI-INV-045 (execution-and-computation-lineage):** The first replay divergence is located without rewriting the original trace.
- **COI-INV-046 (execution-and-computation-lineage):** Replay results are new episodes and new immutable trace records.
- **COI-INV-047 (execution-and-computation-lineage):** Exact replay requires exact inputs, algorithms, environment and deterministic state.
- **COI-INV-048 (execution-and-computation-lineage):** No replay repeats external effects without separately authorized sandbox semantics.
- **COI-INV-049 (claim-attribution-and-evidence):** AL-607 remains the owner of span-level attribution and derivation audit.
- **COI-INV-050 (claim-attribution-and-evidence):** Each output clause is bound to an exact span or marked generated/inferred/unknown.
- **COI-INV-051 (claim-attribution-and-evidence):** Citation on a paragraph does not imply support for every proposition in it.
- **COI-INV-052 (claim-attribution-and-evidence):** Quote, paraphrase, translation, OCR, summary, synthesis and inference remain distinct roles.
- **COI-INV-053 (claim-attribution-and-evidence):** Speaker identity is distinct from author and quoting narrator.
- **COI-INV-054 (claim-attribution-and-evidence):** Polarity, modality, quantifier, scope, time and caveats survive transformations.
- **COI-INV-055 (claim-attribution-and-evidence):** Attribution gaps remain explicit and block claims of full traceability.
- **COI-INV-056 (claim-attribution-and-evidence):** AL-610 remains the owner of evidence dependency interoperability and independence lineage.
- **COI-INV-057 (claim-attribution-and-evidence):** Support, contradiction, qualification, citation and derivation are distinct relations.
- **COI-INV-058 (claim-attribution-and-evidence):** Shared source/data/model/calibration dependencies are preserved as separate dimensions.
- **COI-INV-059 (claim-attribution-and-evidence):** Absence of a dependency edge does not prove independence.
- **COI-INV-060 (claim-attribution-and-evidence):** Duplicate reports do not become independent evidence units.
- **COI-INV-061 (claim-attribution-and-evidence):** Evidence appraisal and synthesis remain with AL-479/520/566 owners.
- **COI-INV-062 (claim-attribution-and-evidence):** AL-599 remains the owner of formal evidence admission and proof provenance.
- **COI-INV-063 (claim-attribution-and-evidence):** A reasoning narrative or replay success is not a formal proof.
- **COI-INV-064 (epistemic-and-temporal-continuity):** AL-435 remains the canonical claim identity and epistemic state owner.
- **COI-INV-065 (epistemic-and-temporal-continuity):** AL-613 is a read-only longitudinal claim trajectory projection.
- **COI-INV-066 (epistemic-and-temporal-continuity):** Claim proposal, owner review, acceptance, publication and supersession are distinct events.
- **COI-INV-067 (epistemic-and-temporal-continuity):** Historical cutoff distinguishes world occurrence from what IThink had acquired or known.
- **COI-INV-068 (epistemic-and-temporal-continuity):** Later evidence cannot be inserted into an earlier knowledge state.
- **COI-INV-069 (epistemic-and-temporal-continuity):** AL-600 remains the owner of cross-owner revision coordination and historical consistency.
- **COI-INV-070 (epistemic-and-temporal-continuity):** Source correction or revocation triggers owner-routed impact, not local rewriting.
- **COI-INV-071 (epistemic-and-temporal-continuity):** Old and new claim revisions remain separately addressable.
- **COI-INV-072 (epistemic-and-temporal-continuity):** Temporal intervals, logical order and wall-clock timestamps remain distinct.
- **COI-INV-073 (epistemic-and-temporal-continuity):** Concurrent/incomparable events are not forced into a total order.
- **COI-INV-074 (epistemic-and-temporal-continuity):** Unknown, inaccessible, deleted, not indexed and not assessed remain separate missingness states.
- **COI-INV-075 (epistemic-and-temporal-continuity):** Trajectory projection cannot promote, demote or edit canonical claims.
- **COI-INV-076 (epistemic-and-temporal-continuity):** Evidence validity is evaluated by canonical applicability/revocation owners.
- **COI-INV-077 (epistemic-and-temporal-continuity):** Stale owner snapshots prevent current-completeness claims.
- **COI-INV-078 (epistemic-and-temporal-continuity):** Uncertainty is preserved at every handoff.
- **COI-INV-079 (epistemic-and-temporal-continuity):** A complete provenance chain does not establish truth or correctness.
- **COI-INV-080 (decision-proof-and-governance):** AL-072 remains the owner of runtime decision trace and accountability ledger.
- **COI-INV-081 (decision-proof-and-governance):** Proposal, selection, authorization, execution and outcome verification are separate.
- **COI-INV-082 (decision-proof-and-governance):** Policy version and authorization scope are pinned to each consequential decision.
- **COI-INV-083 (decision-proof-and-governance):** AL-624 safety obligations cannot be discharged by provenance completeness.
- **COI-INV-084 (decision-proof-and-governance):** A trace does not grant permission to act or replay.
- **COI-INV-085 (decision-proof-and-governance):** Formal checker identity, trusted base and proof scope are pinned to proof receipts.
- **COI-INV-086 (decision-proof-and-governance):** Proof admission remains owner-authenticated and cannot be self-issued by AL-130.
- **COI-INV-087 (decision-proof-and-governance):** Independent verification is distinguished from producer self-report.
- **COI-INV-088 (decision-proof-and-governance):** Conflicting owner receipts remain CONFLICTED, not majority-voted.
- **COI-INV-089 (decision-proof-and-governance):** Access-denied or legally deleted content is not disclosed in explanation output.
- **COI-INV-090 (decision-proof-and-governance):** Retention and deletion use existing canonical owners and policies.
- **COI-INV-091 (decision-proof-and-governance):** Replay and explanation respect resource budgets and data minimization.
- **COI-INV-092 (decision-proof-and-governance):** Unresolved mandatory owner coverage blocks COMPLETE_FOR_CROSS_OWNER_RECONSTRUCTION.
- **COI-INV-093 (decision-proof-and-governance):** No scalar score may conceal a missing critical owner dimension.
- **COI-INV-094 (decision-proof-and-governance):** A successful structural mapping is not semantic compatibility or runtime interoperability.
- **COI-INV-095 (decision-proof-and-governance):** The architecture does not claim subjective consciousness or complete introspective access.
- **COI-INV-096 (validation-and-audit):** Each mapping is checked for relation type, direction, cardinality, scope and status loss.
- **COI-INV-097 (validation-and-audit):** Unknown owner-native relation types remain opaque/unmapped.
- **COI-INV-098 (validation-and-audit):** Every projection records source watermark, revision and retrieval time.
- **COI-INV-099 (validation-and-audit):** The assessment cutoff and intended purpose are immutable for a given result.
- **COI-INV-100 (validation-and-audit):** Completeness is a vector over declared dimensions, not a single percentage.
- **COI-INV-101 (validation-and-audit):** A non-applicable dimension requires an explicit scope rationale.
- **COI-INV-102 (validation-and-audit):** A failed replay cannot repair the original trace.
- **COI-INV-103 (validation-and-audit):** A successful replay cannot upgrade source credibility or claim truth.
- **COI-INV-104 (validation-and-audit):** Semantic replay contract and tolerances are fixed before comparison.
- **COI-INV-105 (validation-and-audit):** A replay package preserves nondeterministic inputs and external recorded responses.
- **COI-INV-106 (validation-and-audit):** Every explanation clause retains exact canonical references.
- **COI-INV-107 (validation-and-audit):** No explanation adds a causal edge absent from owner evidence.
- **COI-INV-108 (validation-and-audit):** Cross-owner status mapping preserves native statuses and does not strengthen them.
- **COI-INV-109 (validation-and-audit):** A mapping revision creates a new projection, never rewrites historical receipts.
- **COI-INV-110 (validation-and-audit):** Audit records preserve dissent, unresolved frontier and owner failures.
- **COI-INV-111 (validation-and-audit):** L1 documentation does not imply runtime implementation or validation.

## 10. Read-only projections

1. OwnerResponsibilityMatrix
2. PinnedReconstructionSubject
3. SourceAcquisitionAndAvailabilityTimeline
4. TraceToExecutionEventCrosswalk
5. ValueAndControlDependencyProjection
6. SpanAttributionCoverage
7. NestedQuotationAndDerivationChain
8. EvidenceDependenceCoverage
9. ClaimRevisionTrajectoryAnchors
10. FormalProofAndVerificationBindings
11. DecisionAuthorityAndExecutionBoundary
12. TemporalAndCausalRelationSeparation
13. ProvenanceOfProvenanceClosure
14. CrossOwnerCompletenessVector
15. ReplayEligibilityAndBoundary
16. ReplayDivergenceAndAffectedConclusionMap
17. RevisionAndRevocationHandoff
18. ExplanationClauseToCanonicalRecordMap

These are derived views over exact owner references and AL-130 trace artifacts. They are not new authoritative stores or mutable owner records.

## 11. Integration with AL-130 core procedures

The profile extends, but does not replace, AL-130-01…AL-130-20:
- AL-130-03/06 acquire source and transformation lineage; AL130.COI.03/05/11 add exact owner pins, span-level mappings and provenance-of-provenance checks.
- AL-130-04/07/09 bind causal ordering, reasoning steps and evidence graphs; AL130.COI.04/06/10 preserve AL-144 computation dependencies, AL-610 evidence dependence and formal proof boundaries.
- AL-130-10 validates local trace completeness; AL130.COI.12 adds cross-owner coverage vectors and explicit missingness.
- AL-130-12…16 control replay and forensic reconstruction; AL130.COI.13/14 bind owner snapshots, replay class, divergence and non-mutation.
- AL-130-17/18 build decision records and explanations; AL130.COI.08/09/15/16 preserve claim revision, authority, owner receipts and clause-level explanation references.
- AL-130-19/20 compare decisions and manage retention/access; AL130.COI.16 preserves correction, privacy and final reconstruction boundaries.

## 12. Failure vocabulary and stop conditions

The integration MUST return a bounded partial result when safe, but MUST NOT claim complete reconstruction when a mandatory owner is unavailable, a source revision is unresolved, an attribution span is missing, a material dependency is unmapped, a proof receipt is stale, a claim identity is ambiguous, a temporal cutoff cannot be interpreted, an owner snapshot is inconsistent, an access decision blocks a required artifact or a decision-authority link is unresolved.

Failure codes include OWNER_UNRESOLVED, OWNER_UNAVAILABLE, IDENTITY_UNRESOLVED, REVISION_UNPINNED, SOURCE_NOT_ACQUIRED, HISTORICAL_AVAILABILITY_UNKNOWN, TRACE_GAP, VALUE_LINEAGE_GAP, SPAN_ATTRIBUTION_GAP, DEPENDENCE_UNMAPPED, CLAIM_REVISION_UNRESOLVED, PROOF_RECEIPT_NOT_ADMITTED, DECISION_AUTHORITY_GAP, TEMPORAL_ORDER_UNRESOLVED, SNAPSHOT_INCONSISTENT, PROVENANCE_CYCLE, SELF_ATTESTATION_CYCLE, REPLAY_PREREQUISITE_MISSING, REPLAY_BOUNDARY_VIOLATION, ACCESS_DENIED, LAWFULLY_DELETED, OWNER_STATUS_UNMAPPED and CROSS_OWNER_CONFLICT.

A failure does not erase the known portion. It narrows the claim and preserves the unresolved frontier.

## 13. Maturity, verification and explicit non-claims

This is L1 documentary interoperability architecture. It defines exact responsibilities, owner references, mappings, procedures and prospective validation scenarios; it does not implement a cross-owner query engine, graph database, event broker, runtime instrumentation, proof checker, replay executor, identity resolver or owner API.

The companion plan contains 80 prospective scenarios COI-001…COI-080, all NOT_STARTED. No tests, CI, GitHub Actions, builds, migrations, database operations, deployments, replay execution, owner API mutations, memory writes, claim promotion or decision/action execution are authorized or performed by this document.

A complete provenance chain does not establish truth, correctness, causality, proof validity, source credibility, consciousness or authority to act. Any such claim remains with the corresponding canonical owner and evidence standard.

## 14. Research and standards basis

- W3C PROV-DM distinguishes entities, activities, agents, use, generation, derivation and provenance bundles. It provides a domain-independent provenance model and a foundation for explicit owner-to-owner provenance exchange: https://www.w3.org/TR/prov-dm/
- W3C PROV Constraints defines consistency constraints for provenance descriptions; syntactic graph connectivity alone is not enough to call a provenance description valid: https://www.w3.org/TR/prov-constraints/
- W3C PROV Primer explains entities, activities, agents, roles, time, derivation and provenance use: https://www.w3.org/TR/prov-primer/
- W3C PROV-O provides an ontology for expressing provenance terms and qualified relations: https://www.w3.org/TR/prov-o/

These standards describe provenance representation and constraints. They do not define epistemic truth, software runtime correctness, causal identification, independent evidence or proof admission; IThink retains those distinctions and canonical owners.
