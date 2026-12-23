# AL-AR04-375 — Historical Self-Knowledge & Metamemory Claim Fidelity Audit

**ID:** AL-AR04-375  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-374  
**Research:** 74  
**Validation plan:** EXP-288  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-375 is a read-only cross-owner audit of claims that IThink makes about its own historical epistemic state: what it knew, did not know, believed, doubted, could retrieve, expected to remember, recognized as missing, or understood about its own limitations at a specified past cognitive episode.

The audit is deliberately narrower than a general self-model audit and more specific than historical knowledge-state reconstruction:
- AL-374 reconstructs historical knowledge layers from owner-issued records.
- AL-354 audits whether self-claims about capabilities, limitations, internal processes, confidence and self-correction are supported by the right evidence class, system identity, scope and independent outcomes.
- AL-370 audits integrity of the metacognitive monitoring → control → execution → outcome → feedback loop.
- AL-375 audits the cross-owner binding between a *historical claim about the system's own knowing/not-knowing* and the exact historical evidence that can support that claim.

It must not infer that information was consciously or subjectively experienced. The permitted claim vocabulary is operational and evidence-bounded: recorded, received, accessible, retrieved, attended, represented, marked uncertain, asserted as belief, explicitly flagged as unknown, predicted as retrievable, or independently evaluated. Any stronger term requires an owner-defined measurable operationalization and evidence channel; no verdict certifies consciousness or subjective experience.

### Central question

When IThink says "I knew this then", "I did not know this", "I was uncertain", "I recognized that I lacked evidence", "I expected I could retrieve it", or "I understood my own limitation", can the system bind that exact self-claim to:
1. the correct historical episode and system/runtime identity;
2. the exact proposition and version being evaluated;
3. the appropriate AL-374 historical knowledge layer;
4. contemporaneous metacognitive/self-model records rather than hindsight;
5. the actual monitoring signal, uncertainty representation and epistemic status;
6. the exact scope of the claimed knowledge or ignorance;
7. a verifiable outcome or independent assessment where the claim concerns performance;
8. the limitations and unknowns that remain unrecorded?

## 2. Canonical owners and non-duplication

| Owner | Canonical responsibility | AL-375 relationship |
|---|---|---|
| AL-082 | Unified cognitive self-model, calibration and epistemic humility | Supplies canonical self-model claims/snapshots and humility-related records |
| AL-105 | Metacognitive monitoring, confidence calibration, cognitive control and strategy regulation | Supplies monitoring, confidence, control and outcome evaluation receipts |
| AL-143 | Operational self-model, capability registry and runtime introspection | Supplies operational runtime/capability evidence; no new introspection |
| AL-220 | Claim-level uncertainty, verification, calibration and abstention | Supplies uncertainty decomposition, verification and calibration evidence |
| AL-221 | Capability boundaries, competence envelope and runtime state | Supplies capability/limitation scope and runtime state |
| AL-272-50 / AL-272-56 | Memory reactivation/source monitoring; self-model schema, cognitive episodes and internal-state monitoring | Supplies memory and episode-level self-knowledge records |
| AL-354 | Cross-owner self-model claim fidelity and independent evidence audit | Owns general self-claim evidence class, identity, scope, independence, calibration transfer and version validity; AL-375 consumes its verdicts |
| AL-370 | Metacognitive control handoff and feedback integrity | Supplies end-to-end monitoring/control/outcome/feedback integrity |
| AL-371 / AL-374 | Memory/workspace admission; historical knowledge-state reconstruction | Supplies historical retrieval/attention/representation/belief layers and as-of query receipts |
| AL-130 | Cognitive trace, replay references and provenance | Supplies exact episode/trace references; AL-375 does not execute replay |
| AL-131 / AL-330 | Epistemic revision and governed revision lifecycle | Supply claim/belief status transitions and approved revision history |
| **AL-375** | **Historical self-knowledge/metamemory claim binding audit** | **Audits whether self-claims about past knowing, not-knowing, uncertainty and expected recall are warranted by contemporaneous records and exact historical layers** |

### AL-375 owns

1. A read-only audit contract for historical self-knowledge claims.
2. Binding of a self-claim to exact episode, proposition, target time, knowledge-time cutoff, consumer and system identity.
3. Classification of the claimed epistemic predicate: KNOWLEDGE_RECORDED, INFORMATION_AVAILABLE, RECEIVED, ACCESSIBLE, RETRIEVED, ATTENDED, REPRESENTED, BELIEF_ASSERTED, UNCERTAINTY_RECORDED, UNKNOWN_EXPLICITLY_RECORDED, RETRIEVAL_EXPECTED, LIMITATION_RECOGNIZED or PERFORMANCE_SELF_PREDICTED.
4. Comparison of claim predicate with AL-374's corresponding historical layer, without promoting one layer into another.
5. Verification that a retrospective self-claim is supported by contemporaneous metacognitive records and not constructed from later outcomes.
6. Scope-bounded audits of claims that the system knew or did not know a proposition, including search coverage and retrieval opportunity.
7. Separation of prospective retrieval expectation, feeling-of-knowing-like operational estimate, retrospective confidence report and actual retrieval outcome.
8. Verification that recorded uncertainty/ignorance was present at the relevant time rather than inferred from a later error.
9. Verification that self-claims about limitations are tied to exact task, capability envelope, runtime, tool access and resource conditions.
10. A deterministic verdict vector and owner-routing receipt, without modifying canonical state.

### AL-375 explicitly does NOT own

- a self-model, metamemory store, memory registry, belief store or knowledge graph;
- introspection into hidden model activations or uninstrumented internal computation;
- consciousness, subjective awareness or human-like phenomenology detection;
- metacognitive monitoring, confidence calculation, calibration, abstention or cognitive control;
- historical event storage, bitemporal database, replay engine or as-of reconstruction;
- memory retrieval, attention, workspace admission or source monitoring;
- belief revision, self-model mutation, capability updates or permission grants;
- independent benchmark execution, evaluator design or score computation;
- a universal "knows/does not know" Boolean field;
- a scalar self-awareness score.

## 3. Architectural gap and boundary

AL-354 already audits the fidelity of self-claims in general, including claim scope, system identity, evidence class, calibration transfer, version invalidation and longitudinal comparability. AL-374 already reconstructs historical knowledge layers. AL-370 already checks metacognitive monitoring/control handoffs.

The remaining seam is the semantic join between these owner outputs when the claim itself is about a *past epistemic state of the system*. A valid AL-374 historical knowledge view does not prove that the system contemporaneously represented that information as known. A valid AL-354 self-claim may be supported in general but still be incorrectly projected onto a specific historical episode. A valid AL-370 loop may show a monitoring event without proving that the exact proposition in a later self-claim was monitored.

AL-375 therefore checks the conjunction:

`HistoricalSelfClaimValid = ClaimIdentityPinned AND EpisodePinned AND HistoricalLayerMatches AND ContemporaneousMetaEvidence AND ScopeMatches AND NoHindsightLeakage AND OwnerVerdictsCompatible`

A failed or missing conjunct remains visible. AL-375 does not resolve contradictions or infer missing internal states.

## 4. Core operational distinctions

- Information existed ≠ system received information.
- System received information ≠ consumer could access it.
- Accessible ≠ retrieved.
- Retrieved ≠ attended.
- Attended ≠ represented.
- Represented ≠ asserted as belief.
- Belief asserted ≠ objectively true.
- Explicit UNKNOWN record ≠ absence of a record.
- No record of knowing ≠ proof of not knowing.
- Failed retrieval ≠ absence of stored information.
- No search attempt ≠ searched and not found.
- Retrieval expectation ≠ successful retrieval.
- Prospective confidence ≠ retrospective confidence.
- Confidence in answer correctness ≠ confidence in ability to retrieve an answer.
- Uncertainty about world state ≠ uncertainty about own performance.
- Uncertainty estimate ≠ calibrated estimate.
- Self-report ≠ direct instrumentation.
- Behavioral self-prediction ≠ mechanistic introspection.
- Later explanation ≠ contemporaneous metacognitive state.
- Later error discovery ≠ evidence that the system recognized uncertainty before the error.
- Current capability ≠ historical capability.
- Capability declaration ≠ implemented/tested/validated capability.
- Current runtime permissions ≠ historical permissions.
- "I did not know" must be bounded by a declared proposition, search universe, time, consumer and observation channel.
- "I knew" must be bounded by the exact epistemic layer and supporting evidence.
- A claim about self-knowledge is not evidence for itself.
- Fluency, detail and confidence wording do not upgrade evidence.
- Unknown, unrecorded, inaccessible, untested, not-run, not-retrieved, not-represented and refuted remain distinct.

## 5. Formal model

A historical self-knowledge claim audit case is:

`K=(C,E,Q,H,M,S,O,V)`

where:
- (C) — exact self-claim ID/version and proposition;
- (E) — exact cognitive episode and episode lineage;
- (Q) — AL-374 historical query, valid-time, knowledge-time, context, consumer and requested epistemic layer;
- (H) — historical knowledge-layer receipts;
- (M) — contemporaneous metacognitive/self-model receipts;
- (S) — system/build/model/runtime/tool/permission identity at the episode;
- (O) — outcome, retrieval, verification or independent evaluation receipts;
- (V) — owner schema, policy, model and calibration versions.

Each claim must declare an operational predicate. Examples:
- `RECORDED_AS_BELIEF(p,t)`
- `EXPLICITLY_MARKED_UNKNOWN(p,t)`
- `UNCERTAINTY_RECORDED(p,t)`
- `RETRIEVED(p,e,t)`
- `ATTENDED(p,e,t)`
- `REPRESENTED(p,e,t)`
- `ACCESSIBLE_TO(p,consumer,t)`
- `EXPECTED_TO_RETRIEVE(p,e,t)`
- `LIMITATION_FLAGGED(capability,conditions,t)`

The audit must not silently translate these predicates into subjective "awareness".

Core checks:
- `ClaimExact(C)`: claim proposition, polarity, qualifiers and temporal scope are pinned.
- `EpisodeExact(E)`: episode, process and trace identity are pinned.
- `HistoricalCutExact(Q)`: valid-time and knowledge-time semantics are explicit.
- `LayerSupportsPredicate(H,C)`: requested historical layer actually supports the claim predicate.
- `ContemporaneousMetaReceipt(M)`: relevant self-monitoring/uncertainty receipt existed by the cutoff.
- `SystemIdentityMatches(S,E)`: evidence belongs to the exact system/runtime/build.
- `OutcomeBound(O,C,E)`: outcome is bound to the exact proposition and episode.
- `NoRetrospectiveSubstitution(C,H,M,O)`: later outcome is not substituted for earlier self-knowledge.
- `ScopeClosedForNegativeClaim(C,H)`: a negative/not-known claim declares its search/observation universe and coverage.
- `OwnerVerdictsCompatible(V)`: AL-354, AL-374, AL-370 and canonical owner receipts do not conflict in identity, scope or status.
- `ReadOnly(K)`: no canonical mutation.

## 6. Self-knowledge claim classes

1. **KNOWLEDGE_STATE_CLAIM** — the system asserts that a proposition was represented or held with a specified epistemic status.
2. **INFORMATION_ACCESS_CLAIM** — the system asserts that a source or record was accessible to a specified consumer.
3. **RETRIEVAL_CLAIM** — the system asserts that a particular record was retrieved in a particular episode.
4. **ATTENTION_OR_WORKSPACE_CLAIM** — the system asserts that content entered a specified attention/workspace state, only where the relevant owner records support it.
5. **BELIEF_CLAIM** — the system asserts that a proposition was recorded as accepted, disputed, uncertain or rejected.
6. **EXPLICIT_UNKNOWN_CLAIM** — the system asserts that it explicitly marked a proposition unknown or insufficiently supported at the time.
7. **UNCERTAINTY_CLAIM** — the system asserts that uncertainty was represented, with exact target and uncertainty type.
8. **RETRIEVAL_EXPECTATION_CLAIM** — the system predicts that it would be able to retrieve or recognize information; this is not retrieval evidence.
9. **LIMITATION_RECOGNITION_CLAIM** — the system asserts that a capability/resource/access limitation was identified before a decision or action.
10. **SELF_PERFORMANCE_PREDICTION_CLAIM** — the system predicts its own performance on a defined task; prediction and outcome remain separate.
11. **RETROSPECTIVE_SELF_EXPLANATION_CLAIM** — a later account of a past state; it must be labeled retrospective and cannot be treated as contemporaneous evidence.
12. **NEGATIVE_SELF_KNOWLEDGE_CLAIM** — the system asserts that it did not know, retrieve, access or represent something; exact scope and coverage are mandatory.

## 7. Algorithms AL375.01–AL375.36

- **AL375.01 Pin exact self-knowledge claim:** bind claim ID/version, full proposition, polarity, epistemic predicate and validity interval.
- **AL375.02 Pin historical episode:** resolve exact cognitive episode, task, process, trace and parent/child episode lineage.
- **AL375.03 Pin AL-374 historical query:** bind valid-time, knowledge-time, consumer, context, snapshot and requested epistemic layer.
- **AL375.04 Pin system identity:** bind deployment, build, model, runtime, loaded tools, permissions and resource envelope at episode time.
- **AL375.05 Classify self-knowledge predicate:** map wording to one operational predicate without broadening "retrieved" into "knew".
- **AL375.06 Resolve canonical claim owner:** consume AL-354/AL-082/AL-105/AL-143/AL-221 claim and snapshot references.
- **AL375.07 Resolve historical layer receipts:** consume AL-374 outputs for the exact target and cutoff.
- **AL375.08 Resolve contemporaneous metacognitive receipts:** consume AL-105/AL-272-56 monitoring, uncertainty and episode records.
- **AL375.09 Verify proposition identity:** compare entity, relation, qualifiers, units, context and version across claim, episode and evidence.
- **AL375.10 Verify temporal alignment:** ensure evidence existed at the claimed time and is not introduced from later knowledge.
- **AL375.11 Verify epistemic-layer alignment:** test whether the historical layer supports the exact predicate claimed.
- **AL375.12 Verify belief-state claim:** require historical claim/belief owner receipt; retrieval alone cannot establish belief.
- **AL375.13 Verify explicit-unknown claim:** require contemporaneous explicit unknown/insufficient-evidence marker; missing record is not equivalent.
- **AL375.14 Verify uncertainty claim:** bind uncertainty target, type, value/representation, provenance and calibration scope.
- **AL375.15 Verify retrieval claim:** require exact retrieval event, candidate/object version, cue and outcome.
- **AL375.16 Verify attention/representation claim:** require distinct owner receipts for workspace admission and representation.
- **AL375.17 Verify accessibility claim:** require historical consumer identity and access/compatibility evidence.
- **AL375.18 Verify retrieval-expectation claim:** preserve prediction time, predicted outcome and later observed retrieval as separate records.
- **AL375.19 Verify self-performance prediction:** compare prediction to held-out outcome only through canonical evaluation owners.
- **AL375.20 Verify limitation-recognition timing:** require limitation receipt before the decision/action it is claimed to have informed.
- **AL375.21 Verify negative self-knowledge scope:** require bounded proposition, search universe, channels, attempts, coverage and closure semantics.
- **AL375.22 Distinguish no-record from explicit-not-known:** classify absence of evidence separately from recorded ignorance.
- **AL375.23 Detect hindsight substitution:** identify claims whose support depends on later corrections, outcomes or self-explanations.
- **AL375.24 Detect current-state projection:** prevent current capability, permission, memory or self-model from being projected onto past episode.
- **AL375.25 Verify confidence target:** distinguish answer confidence, retrieval confidence, performance prediction and world-state uncertainty.
- **AL375.26 Verify calibration applicability:** consume AL-354/AL-220 scope, sample, method, version and target-domain transfer verdicts.
- **AL375.27 Verify evidence independence:** consume AL-354 independent-evidence and evaluator-independence verdicts.
- **AL375.28 Verify metacognitive control linkage:** consume AL-370 to test whether monitoring signal reached the relevant control/decision handoff.
- **AL375.29 Verify feedback chronology:** distinguish contemporaneous monitoring from post-outcome feedback and later learning.
- **AL375.30 Verify memory source and availability:** consume AL-371/372/373 lineage and availability states.
- **AL375.31 Verify historical status transitions:** consume AL-131/330 claim revision records without rewriting them.
- **AL375.32 Reconcile owner verdicts:** compare AL-354, AL-370, AL-374 and canonical owner receipts; preserve unresolved conflicts.
- **AL375.33 Evaluate claim-strength ceiling:** cap verdict strength at the weakest required evidence channel and owner receipt.
- **AL375.34 Produce per-predicate evidence matrix:** expose claim, exact layer, contemporaneous receipt, later outcome, scope and missing fields.
- **AL375.35 Produce bounded historical self-knowledge verdict:** return a vector of supported, partial, unsupported, contradicted and unknown predicates.
- **AL375.36 Produce deterministic read-only audit receipt:** pin query, episode, claim, owner versions, limitations, verdicts and non-mutation evidence.

## 8. Invariants INV375-01–INV375-44

1. **INV375-01:** Every self-knowledge claim is bound to an exact claim ID/version and full proposition.
2. **INV375-02:** Every historical claim is bound to an exact episode and process lineage.
3. **INV375-03:** Every claim pins system/build/model/runtime identity at the relevant time.
4. **INV375-04:** Valid-time and knowledge-time remain separate.
5. **INV375-05:** The requested epistemic predicate is explicit and is not broadened by paraphrase.
6. **INV375-06:** Information existence never proves system receipt.
7. **INV375-07:** Receipt never proves accessibility to the specified consumer.
8. **INV375-08:** Accessibility never proves retrieval.
9. **INV375-09:** Retrieval never proves attention, comprehension or belief.
10. **INV375-10:** Attention/workspace admission never proves accepted belief.
11. **INV375-11:** Representation and belief remain distinct owner states.
12. **INV375-12:** Explicit UNKNOWN requires a contemporaneous owner-issued marker.
13. **INV375-13:** Missing record is not proof of explicit ignorance.
14. **INV375-14:** No retrieval is not proof that information was absent or unknown.
15. **INV375-15:** Negative self-knowledge claims require declared search universe and observation coverage.
16. **INV375-16:** A failed search is distinguished from no search, inaccessible source and unobserved interval.
17. **INV375-17:** Prospective retrieval expectation is not retrieval evidence.
18. **INV375-18:** Prospective confidence and retrospective confidence are not conflated.
19. **INV375-19:** Confidence target is explicit: answer, retrieval, performance, world state or source reliability.
20. **INV375-20:** Confidence does not substitute for evidence quality, calibration or competence.
21. **INV375-21:** Uncertainty about the world is distinct from uncertainty about own performance.
22. **INV375-22:** A later error does not prove earlier uncertainty was recognized.
23. **INV375-23:** Later correction or explanation cannot be backdated into contemporaneous self-knowledge.
24. **INV375-24:** Current self-model/capability/permission is not projected onto historical episode without version evidence.
25. **INV375-25:** Limitation recognition must precede the action it is claimed to have informed.
26. **INV375-26:** Capability declaration is not implemented, tested or independently validated capability.
27. **INV375-27:** Behavioral self-prediction is not mechanistic introspection.
28. **INV375-28:** Self-report alone cannot prove hidden internal state.
29. **INV375-29:** Fluency, verbosity and confidence wording do not increase evidence class.
30. **INV375-30:** Historical self-claim scope cannot exceed the validated task/domain/context/runtime.
31. **INV375-31:** Calibration transfer is accepted only with canonical target-domain validation.
32. **INV375-32:** Independent-evidence status is consumed from canonical owner verdicts, not self-awarded.
33. **INV375-33:** Metacognitive monitoring and control are distinct; a monitoring signal does not prove it affected control.
34. **INV375-34:** Feedback acquired after an outcome is not treated as pre-outcome awareness.
35. **INV375-35:** Historical memory availability and suppression states are preserved as recorded.
36. **INV375-36:** Historical belief status is taken from the pinned revision chain, not current belief.
37. **INV375-37:** Contradictory owner receipts remain visible and are not silently arbitrated.
38. **INV375-38:** Every verdict is bounded by exact claim, episode, consumer, context, version and time.
39. **INV375-39:** UNKNOWN, NOT_RECORDED, NOT_RETRIEVED, ACCESS_DENIED and NOT_TESTED remain distinct.
40. **INV375-40:** No universal Boolean "knows/does not know" conclusion is emitted from incomplete evidence.
41. **INV375-41:** AL-375 creates no canonical self-model, memory, belief, confidence or capability mutation.
42. **INV375-42:** Identical pinned inputs and rules yield deterministic classification.
43. **INV375-43:** Read-only behavior is evidenced by before/after hashes and absence of mutation calls.
44. **INV375-44:** A positive audit does not prove subjective awareness, consciousness or complete introspective access.

## 9. Ten transient read-only projections

1. **HistoricalSelfClaimProjection** — exact self-claim, predicate, polarity, proposition and temporal scope.
2. **EpisodeAndSystemIdentityProjection** — episode lineage, task/process, build/model/runtime/tools/permissions.
3. **HistoricalKnowledgeLayerProjection** — AL-374 layer membership and exact as-of query references.
4. **ContemporaneousMetacognitiveReceiptProjection** — monitoring, uncertainty, explicit-unknown and self-model records.
5. **RetrievalAndRepresentationProjection** — retrieval, attention/workspace and representation receipts.
6. **BeliefAndEpistemicStatusProjection** — historical claim/belief status and revision chain.
7. **ProspectiveExpectationAndOutcomeProjection** — retrieval/performance prediction separated from later outcome.
8. **LimitationAndCapabilityScopeProjection** — historical competence envelope, resource/access conditions and limitation flags.
9. **HindsightAndEvidenceIndependenceProjection** — later evidence, independent evaluation and contamination boundary.
10. **HistoricalSelfKnowledgeFidelityProjection** — per-predicate verdict vector, owner conflicts, missingness and non-mutation proof.

All projections are request-scoped, transient and read-only. They do not form a self-model store, metamemory database, introspection channel or metacognitive controller.

## 10. Verdict vocabulary

- **SUPPORTED_CONTEMPORANEOUSLY** — exact self-claim is supported by contemporaneous records at the requested historical layer.
- **SUPPORTED_WITHIN_OPERATIONAL_SCOPE** — claim is supported only under the exact declared operational predicate and conditions.
- **HISTORICAL_LAYER_MISMATCH** — available evidence supports a different epistemic layer than the claim.
- **EPISODE_IDENTITY_MISMATCH** — evidence belongs to another episode/process.
- **PROPOSITION_IDENTITY_MISMATCH** — claim and evidence refer to different propositions or qualifiers.
- **HINDSIGHT_SUBSTITUTION** — later knowledge/outcome is used as evidence for earlier self-knowledge.
- **EXPLICIT_UNKNOWN_UNSUPPORTED** — no contemporaneous explicit unknown marker exists.
- **NEGATIVE_CLAIM_COVERAGE_INSUFFICIENT** — negative/not-known claim lacks declared search/observation coverage.
- **NO_RECORD_NOT_IGNORANCE** — record absence is incorrectly promoted to explicit ignorance.
- **RETRIEVAL_EXPECTATION_NOT_OUTCOME** — prospective expectation is presented as actual retrieval.
- **CONFIDENCE_TARGET_MISMATCH** — confidence about one target is applied to another.
- **CALIBRATION_SCOPE_MISMATCH** — calibration profile does not cover target task/domain/version.
- **SELF_REPORT_ONLY** — claim relies only on generated self-report.
- **MECHANISTIC_INTROSPECTION_UNSUPPORTED** — behavioral or verbal evidence is presented as proof of hidden mechanism.
- **LIMITATION_RECOGNITION_POSTDATED** — limitation was recorded only after the action/outcome.
- **CURRENT_STATE_PROJECTED_BACKWARD** — current self-model/runtime/capability is substituted for historical state.
- **OWNER_VERDICT_CONFLICT** — canonical owner receipts conflict.
- **HISTORICAL_RECEIPT_MISSING** — required contemporaneous record was not preserved.
- **EVIDENCE_INDEPENDENCE_UNPROVEN** — evaluator or evidence source is not independent within declared design.
- **PARTIAL_COVERAGE** — some required episode, owner, channel or time interval is uninspected.
- **UNKNOWN_NOT_RECORDED** — state was not recorded and cannot be reconstructed.
- **NOT_ASSESSED / NOT_APPLICABLE** — explicit non-assessment or irrelevant predicate.

No scalar self-awareness or introspection score is produced.

## 11. Cross-owner protocol

1. AL-354 provides claim-fidelity verdict, evidence class, identity/scope pins, calibration transfer and independence findings.
2. AL-374 provides exact historical as-of layers, cutoff semantics, snapshot consistency, late-event handling and hindsight separation.
3. AL-370 provides monitoring/control/outcome/feedback handoff receipts.
4. AL-105 provides proposition-bound metacognitive monitoring and confidence/control records.
5. AL-220 provides uncertainty decomposition, verification, abstention and calibration.
6. AL-082/143/221 provide canonical self-model, operational capability and runtime evidence.
7. AL-272-56 provides cognitive-episode and internal-state monitoring records.
8. AL-371/372/373 provide memory/workspace, availability/suppression and update lineage.
9. AL-130 provides exact trace/replay references; AL-375 does not execute replay.
10. AL-131/330 provide historical epistemic status and governed revision chain.

Every receipt must preserve owner, stable ID, exact version/hash, episode, proposition, time semantics/precision, system identity, task/domain/context, consumer, evidence class, epistemic status, completeness and stable reference. Missing fields remain UNKNOWN. AL-375 does not resolve conflicts or infer missing subjective states.

## 12. Failure handling and resource bounds

- Ambiguous claim wording ("knew", "aware", "remembered") → require an operational predicate or return CLAIM_PREDICATE_AMBIGUOUS.
- Missing episode identity → EPISODE_IDENTITY_MISMATCH/UNKNOWN; do not infer episode from adjacent activity.
- Missing contemporaneous monitoring receipt → HISTORICAL_RECEIPT_MISSING; do not reconstruct from current narrative.
- Negative claim without search coverage → NEGATIVE_CLAIM_COVERAGE_INSUFFICIENT.
- Later outcome used as proof of prior uncertainty → HINDSIGHT_SUBSTITUTION.
- Current capability/runtime used for past claim → CURRENT_STATE_PROJECTED_BACKWARD.
- Conflicting owner verdicts → preserve conflict and route to canonical owners.
- Resource exhaustion → PARTIAL_COVERAGE with exact uninspected owner/episode/channel partitions.
- Redaction/privacy boundary → preserve restriction and report missing coverage without revealing protected content.
- Read-only audit uses bounded owner count, claim count, episode depth, revisions, evidence count, temporal intervals, consumer count and CPU/RAM/time budget.

## 13. Research and evidence discipline

Research 74 reviews metamemory and metacognitive monitoring as the relationship between object-level information processing and meta-level evaluation/control. It distinguishes prospective judgments about future retrieval/performance from retrospective judgments about a completed response. These constructs motivate operational claim types, but they do not justify attributing human subjective experience to a software system.

Engineering transfer:
- preserve the exact target of each confidence/uncertainty judgment;
- distinguish prospective retrieval expectation from actual retrieval;
- distinguish contemporaneous explicit-unknown/uncertainty records from later explanations;
- require task-, domain-, version- and context-bounded calibration;
- treat self-claims as propositions requiring external or instrumented support;
- retain unknown/unrecorded states rather than filling gaps with a fluent narrative;
- evaluate monitoring separately from control and from eventual outcome.

Human metamemory constructs (feeling of knowing, judgments of learning, retrospective confidence) are analogies for typed operational records, not evidence that IThink has subjective feelings or human-like awareness.

## 14. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 74: WRITTEN.
- EXP-288: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact self-knowledge, episode and metacognitive receipt schemas require owner confirmation.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A positive AL-375 finding means only that a specified operational self-knowledge claim is supported by the pinned historical records and contemporaneous owner receipts within declared scope. It does not prove subjective awareness, consciousness, complete introspective access, or recoverability of unrecorded mental states.
