# AL-AR04-373 — Reactivation-Triggered Update Lineage & Original Memory Integrity Audit

**ID:** AL-AR04-373  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-372  
**Research:** 72  
**Validation plan:** EXP-286  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-373 is a read-only cross-owner assurance audit of the boundary between memory reactivation and any proposed or completed knowledge update. It verifies that a newly retrieved or reconstructed representation does not silently rewrite the historical memory, that newly observed information is attributed to its actual source and time, and that every proposed update preserves a traceable relationship to the original record without collapsing the two into a single undifferentiated recollection.

AL-373 is not a memory-update, reconsolidation, belief-revision, source-monitoring, evidence-evaluation, or approval engine. It does not decide whether a memory should change. It audits the fidelity of artifacts created by canonical owners.

### Central question

When a prior memory is reactivated and new information appears, can IThink prove exactly:
1. which canonical memory/version was reactivated;
2. which content came from the original record, which came from current observation/source, and which was reconstructed or inferred;
3. what discrepancy or new evidence triggered an update proposal;
4. whether the new information is actually admissible for that historical claim and temporal scope;
5. how the candidate differs from the original without overwriting it;
6. who owns validation, epistemic revision and approval;
7. whether the final canonical change, if any, was independently validated and governed;
8. whether all consumers can still reconstruct the original state and the complete update lineage?

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-373 relationship |
|---|---|---|
| AL-272-50 | Episodic/semantic/procedural memory, source-linked reconstruction, reactivation update proposal, consolidation routing | Supplies original memory, retrieval/reconstruction and linked update candidate |
| AL-023 / AL-118 / AL-325 | Long-term and partial-cue retrieval, candidate verification, associative access | Supply retrieval and exact candidate identity/cue records |
| AL-150 | Event segmentation, episode identity and temporal continuity | Supplies event and episode boundaries |
| AL-218 | Causal/experience memory, evidence-based consolidation and retrospective replay | Supplies candidate review and validated consolidation evidence |
| AL-050 / AL-074 | Evidence provenance, canonical persistence, revision and source lineage | Supply immutable source/revision references and persistence receipts |
| AL-058 | Freshness, revalidation and invalidation | Supplies freshness/eligibility findings |
| AL-107 / AL-220 | Uncertainty and confidence/calibration semantics | Supply uncertainty and calibration references |
| AL-113 / AL-243 | World Model and situation/entity/relationship representations | Supply world-model and context revisions |
| AL-131 | Epistemic self-audit, error localization, KnowledgeRevision and belief revision | Owns epistemic diagnosis and revision proposal |
| AL-130 | Event trace, provenance and reproducible replay | Supplies event/replay trace references |
| AL-330 | Governed knowledge/model revision lifecycle, impact, approval, commit and compensating revision | Owns governed change lifecycle |
| AL-335 | Context/version compatibility and consumer eligibility | Supplies compatibility findings |
| AL-352 | Cross-owner semantic/provenance fidelity through consolidation and representation changes | Supplies consolidation fidelity findings |
| AL-362 | Post-recovery forecast validity and hypothesis reactivation | Supplies forecast/hypothesis boundary evidence where relevant |
| AL-372 | Memory availability, suppression scope and exact-target reactivation | Supplies availability and reactivation receipts |

### AL-373 owns

1. A read-only audit contract for original-memory ↔ reactivation ↔ new-information ↔ update-candidate lineage.
2. Exact separation of original historical content, present observation/source assertions, reconstructed details, inferred additions and unresolved material.
3. Verification of event time, observation time, retrieval time, record time and valid-time scope across all representations.
4. Verification that a discrepancy/prediction-error-like signal is explicitly represented and not confused with surprise, novelty, contradiction, confidence, reward or proof of update eligibility.
5. Verification that update candidates preserve immutable parent identity/version and express a complete semantic diff.
6. Verification that new information is not retroactively inserted into the historical episode as though it had been observed then.
7. Verification that candidate revision, epistemic status change, canonical commit and post-change validation remain separate lifecycle events.
8. Verification that provenance, source dependence, uncertainty, alternative explanations and context applicability survive the transformation.
9. Verification that rejected, deferred, partially supported and conflicting update candidates remain inspectable and do not silently disappear.
10. Read-only reporting of lineage gaps, temporal leakage, source contamination, candidate opacity, ungoverned writes and unsupported claims of successful memory updating.

### AL-373 explicitly does NOT own

- retrieval, candidate generation, pattern completion/separation, source monitoring or memory reconstruction;
- prediction-error computation, surprise/novelty detection, causal inference or discrepancy arbitration;
- memory reconsolidation, neural-state modeling, biological inhibition or a synthetic "labile memory window";
- evidence verification, source trust scoring, confidence calibration or uncertainty computation;
- KnowledgeRevision creation, belief revision, contradiction resolution or World Model mutation;
- candidate editing, consolidation, approval, canonical persistence, commit, rollback or compensating revision;
- dependency graph construction, impact routing, trace storage, replay execution or source registries;
- a second memory store, update queue, event ledger, candidate registry, workflow engine or approval gate.

AL-373 consumes owner-issued records and reports whether they preserve the required relationships. It cannot repair missing lineage or manufacture a source, timestamp, prediction error, validation or approval.

## 3. Architectural gap

The existing architecture already states that retrieval may expose new evidence, corrected context, contradictions, changed validity, revised interpretation or new relations. AL-272-50 requires a linked revision/update candidate and preservation of the earlier representation and retrieval context. AL-272-50-34 owns creation of such candidates. AL-131 owns epistemic self-audit and KnowledgeRevision. AL-330 owns candidate isolation, semantic diff, temporal/context validity, validation, governance and commit. AL-218 owns evidence-based review and consolidation. AL-130 owns trace/replay.

The gap is the **integrity of the cross-owner handoff** between those functions. The fact that each owner has a local responsibility does not by itself prove that:
- the update candidate points to the exact original memory version actually reactivated;
- current observations are not misattributed to the original episode;
- reconstruction products are not mistaken for original source records;
- a detected mismatch is not prematurely treated as a verified correction;
- an update proposal cannot leak into canonical reads before approval;
- a successful canonical commit preserves the original and the complete history;
- downstream consumers can distinguish original evidence, later correction, current interpretation and unresolved conflict.

AL-373 audits this seam without replacing any owner.

## 4. Core distinctions

- Reactivation ≠ modification.
- Retrieval ≠ verification.
- Reconstruction ≠ original episodic record.
- Current observation ≠ historical observation.
- New evidence ≠ automatically admissible evidence.
- Contradiction ≠ proof that the older record was false.
- Prediction error ≠ surprise ≠ novelty ≠ contradiction ≠ reward prediction error.
- Prediction error signal ≠ sufficient condition for biological reconsolidation.
- Biological reconsolidation ≠ software revision lifecycle.
- Update proposal ≠ approved revision.
- Candidate revision ≠ canonical memory.
- Semantic diff ≠ proof of correctness.
- Source assertion ≠ observed fact.
- Corroboration ≠ independent corroboration.
- Repetition of the same source ≠ multiple independent sources.
- Temporal correction ≠ historical erasure.
- Contextual qualification ≠ global replacement.
- Supersession ≠ deletion.
- Rejected candidate ≠ evidence that the original is true.
- Failed update attempt ≠ successful update.
- Commit acknowledgment ≠ post-commit read-back verification.
- Compensating revision ≠ deletion of failed history.
- A later truth about the world ≠ proof of what was known at an earlier time.
- A memory that remains historically valid ≠ currently applicable knowledge.
- A current claim with high confidence ≠ reliable reconstruction of a past episode.
- No detected discrepancy ≠ proof that the original memory is complete.
- Incomplete lineage ≠ permission to fill gaps with plausible narrative.

## 5. Formal audit model

For original memory (M_0), reactivation episode (R), newly introduced information (N), candidate update (U), validation (V), and governed change (G), bind:

`L = (M_0, R, N, U, V, G, T, C, P, X)`

where:
- (M_0) — canonical original memory ID, type, version, original event and source references;
- (R) — retrieval/reactivation event, exact cue, retrieval context, reconstruction identity and output;
- (N) — new observation, source assertion, correction, contradiction or contextual information;
- (U) — update candidate, parent version, semantic diff, assumptions and proposed scope;
- (V) — target-specific, empirical, formal, source and independent validation evidence;
- (G) — epistemic revision, governance decision, approval, canonical commit, post-change verification or compensating revision;
- (T) — event time, valid time, observation time, retrieval time, recorded time and ordering uncertainty;
- (C) — domain, task, actor, environment, context and applicability envelope;
- (P) — provenance, epistemic type/status, source dependence, rights and policy versions;
- (X) — trace/replay references, consumer lineage, before/after hashes and audit observations.

The audit checks:

- `OriginalPinned(M_0)`: original ID/version and immutable source references are exact.
- `ReactivationBound(R,M_0)`: retrieval event resolves to the same canonical object/version.
- `ContentOriginSeparated(R,N)`: original, current observation, reconstruction and inference remain separately attributed.
- `TemporalAdmissibility(N,M_0)`: new information is not assigned to a historical time it did not observe.
- `DiscrepancyTyped(N)`: discrepancy, prediction error, novelty, surprise and contradiction are typed and sourced by their owners.
- `CandidateParentBound(U,M_0)`: update candidate names exact parent revision.
- `SemanticDiffComplete(U)`: additions, removals, changed values, scope, assumptions, confidence/uncertainty and relations are visible.
- `CandidateIsolated(U)`: candidate cannot leak into canonical reads before governed commit.
- `ValidationBound(V,U)`: validation applies to exact candidate hash/version and declared scope.
- `GovernanceBound(G,U,V)`: approval and commit refer to exact candidate and evidence versions.
- `HistoricalPreservation(M_0,G)`: original remains reconstructable as historical record.
- `ConsumerLineagePreserved(X)`: downstream views can distinguish original, update and current status.
- `AuditReadOnly(X)`: AL-373 does not mutate any canonical state.

The result is a vector, never a single "memory updated correctly" score:

`UpdateLineageIntegrity(L) = (identity, origin, time, context, discrepancy, candidate, diff, validation, governance, persistence, history, consumer, non_mutation)`.

Unknown or incomplete dimensions remain explicit.

## 6. Content-origin and temporal separation

Every content element included in an update candidate must retain one of the source-owner's origin classes or an explicit UNKNOWN:

| Origin class | Meaning | Audit requirement |
|---|---|---|
| ORIGINAL_RECORDED | Present in immutable original event/memory snapshot | Exact source span and original version |
| ORIGINAL_SOURCE_ASSERTION | Asserted by a source at the time, not necessarily independently observed | Source identity, version and epistemic type |
| CURRENT_OBSERVATION | Observed during the present reactivation/review episode | Observer, instrument/source and event time |
| LATER_SOURCE_ASSERTION | Newly encountered source material | Publication/observation time and source provenance |
| RECONSTRUCTED | Reconstructed by retrieval from partial cues or schemas | Reconstruction ID, inputs and uncertainty |
| INFERRED | Derived from explicit premises/rules | Premises, inference owner and rule version |
| USER_CORRECTION | Explicit correction from a human/user | Exact correction event and authority context |
| IMPORTED_OR_EXTERNAL | Imported from another system | External identity, rights, version and import time |
| UNKNOWN_OR_MIXED | Origin cannot be reliably separated | Preserve unknown; block stronger historical attribution |

A content item may have multiple lineage edges, but a composite origin must not erase the individual sources. When a current observation changes the interpretation of a past event, the update must express that as a later interpretation or revision—not as a new fact inserted into the original event record.

Time fields must remain distinct:
- event_time: when the represented event occurred;
- observation_time: when the evidence was observed;
- retrieval_time: when the old memory was reactivated;
- recorded_time: when a system stored or received the evidence;
- valid_time: interval during which the claim applies;
- issue_time: when a candidate or forecast was issued;
- commit_time: when a canonical owner committed an approved revision.

Unknown clock offsets, coarse timestamps and partial ordering must not be silently converted into precise total order.

## 7. Discrepancy and prediction-error discipline

AL-373 consumes discrepancy-related outputs from canonical owners; it does not calculate them.

Where an owner uses a prediction-error signal, the audit requires:
- the exact prediction/hypothesis version registered before the outcome;
- the predicted proposition, target, horizon and context;
- the observed outcome and its source/quality;
- the comparison rule and uncertainty;
- the event and observation time;
- the owner that issued the discrepancy classification;
- alternative explanations, including measurement error, context shift, regime change, source disagreement and incomplete observation;
- whether the signal is only a mismatch observation or has been admitted as evidence for a candidate update.

A discrepancy is not automatically a correction. The older memory may remain historically accurate while the world changed; the new observation may be noisy; the context may differ; or the old claim may have been scoped incorrectly. No candidate can promote a discrepancy into a canonical correction without the relevant owners' validation and governance.

Scientific boundary: memory-reconsolidation literature reports conditions under which retrieval may make some memories modifiable, but findings are sensitive to task and boundary conditions and include replication failures. AL-373 therefore does not implement a biological destabilization window, infer neural lability from a software retrieval event, or assume that prediction error alone guarantees updating.

## 8. Algorithms AL373.01–AL373.36

- **AL373.01 Pin original memory:** bind canonical memory ID/type/version, immutable source snapshot, event identity and provenance.
- **AL373.02 Pin reactivation event:** bind exact retrieval request, cue, context, consumer, time and returned target version.
- **AL373.03 Verify parent-child identity:** confirm every update candidate points to the exact reactivated parent revision.
- **AL373.04 Classify content origins:** preserve original, source assertion, current observation, later source, reconstruction, inference, user correction, import and unknown origins.
- **AL373.05 Verify source-span binding:** map each candidate content segment to exact source record/version/span or explicit derivation.
- **AL373.06 Separate reconstruction from original:** detect reconstructed details presented as verbatim or directly recorded historical content.
- **AL373.07 Verify event-time integrity:** compare event, observation, retrieval, record and valid times without collapsing them.
- **AL373.08 Verify temporal admissibility:** prevent later evidence from being backdated into the original episode.
- **AL373.09 Verify context compatibility:** pin actor, task, domain, environment, system revision and applicable conditions.
- **AL373.10 Verify discrepancy identity:** bind mismatch to exact prior prediction/claim, outcome and comparison protocol.
- **AL373.11 Preserve discrepancy type:** distinguish prediction error, surprise, novelty, contradiction, reward prediction error and measurement discrepancy.
- **AL373.12 Verify prediction registration:** require pre-outcome prediction identity/time before calling a difference prediction error.
- **AL373.13 Verify outcome quality:** consume observation/source quality and missingness without recomputing trust.
- **AL373.14 Preserve alternative explanations:** ensure context shift, regime change, source disagreement and measurement error remain visible.
- **AL373.15 Verify candidate isolation:** inspect AL-330 candidate workspace and ensure candidate reads do not leak into canonical state.
- **AL373.16 Verify semantic diff completeness:** inspect additions, removals, changed values, scope, assumptions, uncertainty and relation changes.
- **AL373.17 Verify candidate scope:** ensure local correction, temporal qualification or context-specific alternative is not generalized globally without evidence.
- **AL373.18 Verify historical preservation:** require immutable access to original event, original source and original retrieval context.
- **AL373.19 Verify epistemic status separation:** distinguish proposed, supported, accepted, disputed, suspended, retracted and superseded.
- **AL373.20 Verify evidence dependence:** detect repeated/copying sources or shared upstream source presented as independent corroboration.
- **AL373.21 Verify negative/counterevidence retention:** ensure counterexamples, disconfirming evidence and unresolved conflicts survive candidate construction.
- **AL373.22 Verify candidate validation binding:** bind every validation result to exact candidate hash/version, test protocol and scope.
- **AL373.23 Verify independent review binding:** inspect reviewer independence, conflicts of interest, held-out evidence and dissent.
- **AL373.24 Verify governance binding:** ensure decision/approval/authority applies to exact candidate, evidence, policy and target version.
- **AL373.25 Verify commit boundary:** distinguish candidate, approved request, prepared commit, owner commit and post-commit verification.
- **AL373.26 Verify persistence read-back:** consume exact canonical read-back/hash and version receipt after commit.
- **AL373.27 Verify supersession lineage:** preserve old and new revisions and explicit scope of supersession.
- **AL373.28 Verify compensating revision lineage:** ensure rollback/compensation is a new governed event, not erasure of failed update history.
- **AL373.29 Verify consumer reconstruction:** check that consumers can reconstruct original, candidate and current canonical view separately.
- **AL373.30 Verify freshness after reactivation:** consume AL-058 and context/version compatibility before claiming current applicability.
- **AL373.31 Verify memory/World Model alignment:** compare memory candidate and AL-113/243 world-model revisions without merging their ownership.
- **AL373.32 Verify consolidation handoff:** inspect AL-218/AL-272-50 consolidation evidence and prevent unvalidated candidate promotion.
- **AL373.33 Reconcile cross-owner lineage:** identify missing, stale or conflicting receipts across memory, evidence, belief and governance owners.
- **AL373.34 Verify temporal and semantic non-mutation:** compare original memory and historical source hashes before/after audit and candidate processing.
- **AL373.35 Produce update lineage matrix:** report each segment's origin, time, context, parent, candidate diff, validation and canonical disposition.
- **AL373.36 Produce deterministic read-only audit receipt:** pin inputs, verdict vector, owner routes, unresolved fields and non-mutation evidence.

## 9. Invariants INV373-01–INV373-44

1. **INV373-01:** Every audit pins exact original memory identity/version or reports unresolved identity.
2. **INV373-02:** Reactivation is bound to the exact canonical target and version.
3. **INV373-03:** Every update candidate identifies its exact parent revision.
4. **INV373-04:** Original recorded content remains distinguishable from reconstruction.
5. **INV373-05:** Current observations are not backdated into historical event content.
6. **INV373-06:** Later source assertions retain their actual source and publication/observation time.
7. **INV373-07:** Inferences retain premises and rule/version references.
8. **INV373-08:** User corrections retain exact correction event and authority context.
9. **INV373-09:** Unknown or mixed content origin is not replaced by a plausible guessed source.
10. **INV373-10:** Event, observation, retrieval, recorded, valid and commit times remain distinct.
11. **INV373-11:** Partial or uncertain temporal order is not forced into an unjustified total order.
12. **INV373-12:** Context changes do not silently rewrite historical applicability.
13. **INV373-13:** Reactivation alone does not imply memory modification or reconsolidation.
14. **INV373-14:** Prediction error, surprise, novelty, contradiction and reward prediction error remain distinct.
15. **INV373-15:** A prediction-error label requires a pre-outcome prediction and exact comparison contract.
16. **INV373-16:** A discrepancy does not automatically prove that the original memory was false.
17. **INV373-17:** Alternative explanations and observation limitations remain visible.
18. **INV373-18:** AL-272-50 remains owner of memory reactivation update proposal and source-linked reconstruction.
19. **INV373-19:** AL-131 remains owner of epistemic diagnosis and KnowledgeRevision.
20. **INV373-20:** AL-330 remains owner of candidate governance, approval, commit and compensating revision.
21. **INV373-21:** AL-218 remains owner of validated experience/causal consolidation and retrospective replay.
22. **INV373-22:** AL-050/074 remain owners of provenance and canonical persistence.
23. **INV373-23:** AL-130 remains owner of canonical trace/replay evidence.
24. **INV373-24:** AL-373 does not create, revise, approve, commit or delete canonical memory.
25. **INV373-25:** Candidate revision remains isolated from canonical reads before governed commit.
26. **INV373-26:** Semantic diff includes changed scope, assumptions, relations and uncertainty, not only text changes.
27. **INV373-27:** Candidate scope is not broadened beyond the evidence's temporal/contextual applicability.
28. **INV373-28:** Historical truth is not erased by current state or later correction.
29. **INV373-29:** Supersession preserves the prior version and lineage.
30. **INV373-30:** Rejected/deferred candidates and dissent remain inspectable.
31. **INV373-31:** Correlated sources are not counted as independent corroboration.
32. **INV373-32:** Counterevidence and unresolved contradictions are not silently omitted.
33. **INV373-33:** Validation applies to exact candidate hash/version and declared test scope.
34. **INV373-34:** Approval is bound to exact candidate, evidence, policy and target version.
35. **INV373-35:** Commit acknowledgment is distinct from verified canonical read-back.
36. **INV373-36:** Compensating revision is a new governed event; failed history is not erased.
37. **INV373-37:** Downstream consumers can distinguish original, candidate and current canonical revision.
38. **INV373-38:** Freshness and current applicability are supplied by canonical owners, not inferred from successful retrieval.
39. **INV373-39:** World Model and episodic-memory revisions remain separately versioned.
40. **INV373-40:** Consolidation cannot promote an unvalidated candidate as established knowledge.
41. **INV373-41:** Conflicting or missing owner receipts remain explicit and unresolved by AL-373.
42. **INV373-42:** Identical pinned inputs and rules yield deterministic audit classification.
43. **INV373-43:** Before/after checks establish AL-373 read-only behavior.
44. **INV373-44:** A positive verdict is bounded to inspected objects, versions, sources, contexts and consumers; it does not prove biological reconsolidation or universal memory correctness.

## 10. Ten transient read-only projections

1. **OriginalMemoryIdentityProjection** — original object/version, source snapshot, event identity and provenance.
2. **ReactivationBindingProjection** — retrieval request, cue, context, consumer, target and returned reconstruction.
3. **ContentOriginProjection** — segment-level origin class, source spans, derivation and unknowns.
4. **TemporalContextProjection** — event/observation/retrieval/record/valid/commit time and context envelope.
5. **DiscrepancyEvidenceProjection** — pre-registered prediction, outcome, discrepancy type, measurement quality and alternatives.
6. **CandidateRevisionDiffProjection** — parent, candidate hash, additions/removals, semantic scope and uncertainty changes.
7. **EvidenceDependenceProjection** — supporting/counter evidence, source independence, shared upstream dependencies and dissent.
8. **ValidationGovernanceProjection** — validation scope, independent review, approval, policy and commit lifecycle.
9. **HistoricalPreservationProjection** — original immutability, supersession/compensation lineage and consumer reconstruction.
10. **ReactivationUpdateIntegrityProjection** — end-to-end lineage matrix, verdict vector, owner conflicts and non-mutation proof.

All projections are request-scoped, transient and read-only. They do not form a memory registry, revision store, dependency graph or event ledger.

## 11. Verdict vocabulary

- **CONFORMANT_WITHIN_PINNED_SCOPE** — original, new information, candidate and governed revision remain correctly separated and traceable.
- **ORIGINAL_MEMORY_UNPINNED** — original canonical ID/version or source snapshot is missing.
- **REACTIVATION_PARENT_MISMATCH** — retrieval output does not resolve to the claimed original revision.
- **ORIGIN_ATTRIBUTION_LOSS** — content segments lack reliable source/origin attribution.
- **RECONSTRUCTION_MISREPRESENTED_AS_ORIGINAL** — reconstructed content is presented as direct historical record.
- **TEMPORAL_BACKFILL_LEAKAGE** — later observation/source is represented as if known at original event time.
- **TIME_FIELDS_COLLAPSED** — event/observation/retrieval/record/valid/commit times are conflated.
- **CONTEXT_SCOPE_DRIFT** — candidate applies beyond supported context or environment.
- **DISCREPANCY_TYPE_COLLAPSE** — prediction error, novelty, surprise, contradiction or reward prediction error are conflated.
- **PREDICTION_NOT_PRE_REGISTERED** — prediction-error claim lacks a pre-outcome prediction record.
- **DISCREPANCY_MISLABELLED_AS_CORRECTION** — mismatch is treated as verified correction without owner evidence.
- **ALTERNATIVE_EXPLANATION_DROPPED** — context shift, source error or measurement uncertainty is hidden.
- **CANDIDATE_PARENT_UNBOUND** — update candidate does not bind exact parent revision.
- **SEMANTIC_DIFF_INCOMPLETE** — candidate changes are not fully represented.
- **CANDIDATE_CANONICAL_LEAKAGE** — unapproved candidate appears in canonical reads.
- **HISTORICAL_RECORD_OVERWRITTEN** — original memory/source changed without governed lifecycle event.
- **SOURCE_DEPENDENCE_MISREPRESENTED** — correlated sources counted as independent.
- **COUNTEREVIDENCE_OMITTED** — relevant disconfirming evidence is absent from candidate dossier.
- **VALIDATION_VERSION_MISMATCH** — validation does not apply to exact candidate hash/version.
- **INDEPENDENT_REVIEW_UNPROVEN** — reviewer independence/dissent is not established.
- **APPROVAL_BINDING_MISMATCH** — approval is bound to a different candidate/evidence/policy version.
- **COMMIT_UNVERIFIED** — commit acknowledgment exists without exact read-back verification.
- **SUPERSESSION_LINEAGE_LOSS** — old version or historical relation is lost.
- **COMPENSATION_HISTORY_ERASURE** — failed update history is erased instead of compensated by new revision.
- **CONSUMER_LINEAGE_BREAK** — downstream consumer cannot distinguish original, candidate and current revision.
- **FRESHNESS_OR_APPLICABILITY_UNPROVEN** — current use lacks canonical freshness/context eligibility evidence.
- **UNVALIDATED_CONSOLIDATION_PROMOTION** — candidate promoted into consolidated knowledge without required validation.
- **OWNER_RECEIPT_CONFLICT** — owners supply incompatible identities, versions, statuses or times.
- **PARTIAL_OR_UNKNOWN** — evidence is incomplete, redacted, unavailable or outside inspected scope.
- **NOT_ASSESSED / NOT_APPLICABLE** — explicitly recorded where appropriate.

No global "memory update quality" scalar may conceal a failed or unknown dimension.

## 12. Cross-owner protocol

1. AL-272-50 provides original memory, retrieval reconstruction, source-monitoring labels and update-candidate references.
2. AL-023/118/325 provide exact retrieval and candidate identity/cue artifacts.
3. AL-150 provides episode/event segmentation and temporal identity.
4. AL-050/074 provide canonical source/provenance/persistence and version references.
5. AL-058 provides freshness/revalidation/invalidation findings.
6. AL-107/220 provide uncertainty/calibration semantics and exact references.
7. AL-113/243 provide World Model/context revisions.
8. AL-131 provides epistemic diagnosis, KnowledgeRevision and belief status.
9. AL-218 provides validated replay/consolidation evidence and candidate review.
10. AL-130 provides event trace and reproducible replay references.
11. AL-330 provides isolated candidate workspace, semantic diff, validation, governance, commit and compensation receipts.
12. AL-335 provides consumer context/version compatibility.
13. AL-352 provides cross-owner semantic/provenance fidelity.
14. AL-362 supplies forecast/hypothesis boundary evidence where the update depends on post-recovery prediction evaluation.
15. AL-372 provides availability/suppression/re-activation state and exact-target receipt.

Each receipt must include owner, stable object ID, exact version/hash, schema/policy version, source references, task/context, event/valid/recorded time, status, completeness and consumer scope. Missing receipt fields remain UNKNOWN; AL-373 does not synthesize them.

## 13. Failure handling and resource bounds

- Missing original ID/version → ORIGINAL_MEMORY_UNPINNED.
- Reconstructed text without source span → ORIGIN_ATTRIBUTION_LOSS or RECONSTRUCTION_MISREPRESENTED_AS_ORIGINAL.
- Later evidence inserted into original event → TEMPORAL_BACKFILL_LEAKAGE.
- No pre-registered prediction → do not label a later mismatch prediction error.
- Unclear discrepancy mechanism → preserve discrepancy as UNKNOWN/owner-specific.
- Candidate visible before approval → CANDIDATE_CANONICAL_LEAKAGE.
- Validation hash differs from candidate → VALIDATION_VERSION_MISMATCH.
- Commit lacks read-back → COMMIT_UNVERIFIED.
- Source dependency incomplete → PARTIAL_OR_UNKNOWN; do not claim independent corroboration.
- Conflicting owners → OWNER_RECEIPT_CONFLICT; no arbitration.
- Missing original snapshot/hash → historical preservation unproven.
- Resource exhaustion → PARTIAL with inspected/uninspected objects and lineage depth.
- Redaction/privacy boundary → preserve restriction; never reveal or copy protected content.
- Audit remains bounded by maximum source segments, candidate revisions, evidence dependencies, consumers, temporal events, lineage depth and CPU/RAM/time budget.

## 14. Research and evidence discipline

Research 72 covers memory retrieval's double-edged effects, reactivation-induced updating, memory modification/distortion and the stability-flexibility trade-off. The literature is heterogeneous; animal and human tasks differ, and reconsolidation effects have documented boundary conditions and replication problems.

Engineering transfer is deliberately limited:
- preserve the original trace and all later revision links;
- separate retrieval, reconstruction, new encoding and persistent update;
- preserve exact content origin and temporal scope;
- require a pre-outcome prediction record before using prediction-error terminology;
- treat discrepancy as a signal for owner review, not as proof of correction;
- isolate candidate state and validate exact immutable candidate version;
- retain source dependence, counterevidence, uncertainty and context;
- preserve historical truth even when current applicability changes;
- require canonical governance and read-back before claiming a committed update.

Biological reconsolidation is not implemented or claimed. A software candidate revision is an explicit versioned data-governance operation, not a neural memory trace entering a labile biological state.

## 15. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 72: WRITTEN.
- EXP-286: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact cross-owner receipts require confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-373 finding means only that inspected artifacts preserve the declared lineage and revision boundaries for pinned objects, versions, sources, contexts and consumers. It does not establish that the original memory is true, the new evidence is correct, a biological reconsolidation mechanism occurred, or all consumers and unobserved data paths are covered.
