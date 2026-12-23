# AL-AR04-365 — Cross-Context Knowledge Transfer Fidelity Audit

**ID:** AL-AR04-365  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Predecessor:** AL-AR04-364  
**Research:** 64  
**Validation plan:** EXP-278  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

## 1. Назначение

AL-365 is a read-only, cross-owner audit of whether knowledge originating in one context/domain (source) is legitimately applicable to another context/domain (target), and whether each transferred claim, relation, procedure, constraint, parameter, skill or causal explanation preserves its meaning and validity conditions.

It answers: **What exactly is being transferred, through which correspondence, under which assumptions and boundary conditions, with what adaptations, and what target evidence could validate or falsify the transfer?**

It distinguishes:
- universal or explicitly domain-general principle;
- context-bounded regularity;
- structurally supported analogy;
- surface resemblance;
- candidate inference;
- validated target-domain knowledge;
- unsupported extrapolation;
- negative transfer (import worsens target reasoning/performance);
- unknown applicability due insufficient target evidence.

AL-365 audits transfer fidelity. It does not retrieve source knowledge, create mappings, generate analogies, infer new facts, rewrite concepts, adapt procedures, execute skills, change beliefs or approve deployment.

## 2. Existing architecture and non-duplication

AL-365 is an assurance boundary, not a second knowledge system. It must consume canonical objects and owner receipts from existing IThink subsystems. Relevant owners include:
- AL-130/131 — provenance, epistemic audit and belief revision;
- AL-234 — knowledge-gap/question identity and priority;
- AL-272-63 — scientific discovery and acquisition;
- AL-353 — knowledge-gap evidence adequacy;
- AL-363 — research episode/protocol continuity;
- AL-364 — research action selection fidelity;
- canonical entity, relation, concept, context, skill, procedure, source and evidence owners already present in the repository.

Before implementation, owner review must identify exact canonical schema/API contracts. Names in this specification are logical references, not claims that a particular runtime table or API already exists.

AL-365 MUST NOT create:
- another knowledge graph, entity/relation registry, concept ontology or context registry;
- another analogy retrieval or structure-mapping engine;
- another abstraction/generalization learner;
- another transfer-learning or domain-adaptation trainer;
- another causal inference engine;
- another procedure/skill executor;
- another evidence repository, provenance engine or belief updater;
- another validation, approval or safety authority.

If an upstream canonical owner does not expose a required field, AL-365 reports an interface gap and routes it to that owner. It does not silently create a parallel field or shadow store.

## 3. Architectural gap

A knowledge item may be valid in its source context and still be invalid in a target context. Typical failures:
1. Same word, different concept or operational definition.
2. Same relation label, different causal/mechanical semantics.
3. Similar surface features but incompatible relational structure.
4. A source-domain relation is transferred while its preconditions are omitted.
5. A physical law is generalized outside its stated regime or approximation.
6. Units, coordinate frames, sign conventions, scales or reference systems differ.
7. A procedure is transferred to equipment with different geometry, tolerances, hazards or actuator semantics.
8. A causal explanation is transferred despite changed confounders, interventions or mechanism.
9. A source model's invariance does not hold under target distribution shift.
10. A successful analogy is mistaken for empirical confirmation.
11. A candidate inference is written as an established target fact.
12. The transferred item improves one metric while degrading safety, robustness or another objective.
13. Negative evidence is ignored because the source knowledge is authoritative.
14. A prior transfer is recursively reused as if it were independent source evidence.
15. A domain-general principle is asserted from too few contexts.
16. A target context changes after validation, invalidating a prior transfer receipt.

The missing mechanism is an explicit audit trail from source knowledge to target use, including correspondence, scope, adaptation, evidence and residual uncertainty.

## 4. Core distinctions

- Shared vocabulary ≠ shared meaning.
- Feature similarity ≠ relational equivalence.
- Relational analogy ≠ causal identity.
- Candidate inference ≠ target-domain fact.
- Reusable principle ≠ universally valid law.
- Source validity ≠ target validity.
- Transferability ≠ deployment permission.
- Domain adaptation ≠ proof of mechanism invariance.
- Correlation preservation ≠ causal transportability.
- Same numeric value ≠ same quantity, unit or coordinate frame.
- Failed transfer ≠ source knowledge disproved.
- No target evidence ≠ successful transfer.
- Repeated descendants of one source ≠ independent validation.
- A mapping score ≠ scientific truth.
- A successful narrow transfer ≠ universal generalization.

## 5. Formal audit model

Pin immutable references for:
- source context (C_s) and target context (C_t);
- source knowledge item (K_s), its version and provenance;
- target task/goal (G_t);
- mapping/alignment proposal (M), including entity, relation, role and constraint correspondences;
- transfer claim (T), with exact scope and intended effect;
- preconditions, assumptions, boundary conditions and exceptions (B);
- representation semantics (R): definitions, units, types, coordinate frames, temporal/spatial scale and sign conventions;
- adaptation record (A), if any;
- target evidence (E_t), evaluation protocol and outcome;
- owner receipts, approvals and safety constraints where applicable.

Return:
`TRANSFER_FIDELITY ∈ {SUPPORTED_WITHIN_SCOPE, PLAUSIBLE_UNVERIFIED, PARTIAL_MAPPING, CONTEXT_MISMATCH, CONTRADICTED_IN_TARGET, NEGATIVE_TRANSFER_SIGNAL, INSUFFICIENT_EVIDENCE, STATE_UNKNOWN, OWNER_REVIEW_REQUIRED, NOT_APPLICABLE}`

The report is scoped to the pinned source/target versions. It does not assert universal truth or authorize execution.

## 6. Required audit sequence

1. Pin Cognitive Identity, runtime epoch, target task and source/target context versions.
2. Resolve canonical source knowledge item and full provenance lineage.
3. Resolve target concepts, entities, relations, goals and operational definitions.
4. Verify source/target concepts are semantically compatible, not merely lexically similar.
5. Inspect mapping proposal and identify unmapped, many-to-one, one-to-many and conflicting correspondences.
6. Verify relational structure, role consistency and higher-order constraints.
7. Separate object/feature matches from relation matches.
8. Identify causal, mathematical, functional and temporal relations separately.
9. Verify assumptions, preconditions, boundary conditions, exceptions and regime of validity.
10. Reconcile units, dimensions, coordinate frames, scales, reference points and temporal conventions.
11. Identify source-specific mechanisms that do not map to the target.
12. Classify each projected inference as candidate, supported, contradicted, unknown or not testable.
13. Inspect adaptation transformations and preserve original source statement.
14. Verify that adaptation does not silently alter meaning, causal direction or quantitative semantics.
15. Check target-domain evidence and its independence from source evidence.
16. Inspect validation protocol, baselines, metrics, distribution coverage and negative controls.
17. Detect distribution shift, confounding changes, selection effects and non-invariant mechanisms.
18. Inspect negative transfer signals and trade-offs across target objectives.
19. Verify recursive transfer lineage and avoid double-counting descendants as independent evidence.
20. Verify approval/authority only through canonical owner receipts when transfer leads to consequential action.
21. Produce findings, limitations, unresolved mappings and owner routes.
22. Prove non-mutation of all canonical source and target records.

## 7. Transfer classes and confidence discipline

A transfer report must preserve the epistemic class of each item:
- **EXPLICIT_GENERAL_RULE:** source owner explicitly states a domain-general scope; audit still checks target preconditions.
- **SOURCE_BOUNDED_RULE:** validity is bounded to a declared source regime.
- **STRUCTURAL_ANALOGY:** relational correspondence supports candidate inferences, not automatic factual import.
- **EMPIRICAL_TARGET_SUPPORT:** target evidence supports the specified claim under a specified protocol.
- **ADAPTED_PROCEDURE:** a source procedure has been transformed for target constraints; adaptation and verification are mandatory.
- **CANDIDATE_ABSTRACTION:** common structure abstracted across examples, still requiring scope tests.
- **UNSUPPORTED_EXTRAPOLATION:** transfer exceeds available mapping/evidence.
- **UNKNOWN:** missing or conflicting context prevents classification.

No single similarity or confidence score may collapse these classes. Scores, if supplied by an owner, retain their original semantics, calibration, units, version and provenance. AL-365 does not invent a universal transfer probability.

## 8. Structural correspondence and mapping integrity

The mapping audit checks:
- one-to-one correspondences where required by the mapping formalism;
- explicit many-to-one or one-to-many mappings where justified;
- preservation of relation arity and argument roles;
- directionality, sign, order, temporal sequence and causal polarity;
- higher-order constraints and connected relational structure;
- unmapped elements and alignable differences;
- contradictory correspondences;
- target elements with no source counterpart;
- source elements whose target counterpart is only metaphorical;
- whether the mapping was generated from a pinned representation and algorithm version.

A structurally consistent mapping is necessary for many analogical transfers but is not sufficient to establish target truth.

## 9. Context and validity envelope

Context is not an unstructured label. The audit checks relevant dimensions, where supplied by canonical owners:
- physical environment and operating regime;
- material, geometry, topology and boundary conditions;
- scale, units, measurement system and tolerances;
- population, task, language, institution or social setting;
- temporal horizon, sequence and process phase;
- instruments, sensors, actuators and calibration;
- assumptions, interventions, confounders and selection mechanisms;
- legal, ethical, safety and rights constraints;
- resource envelope and failure consequences.

Missing dimensions remain UNKNOWN; they are not silently assumed equal.

## 10. Causal and scientific transfer

A source association or predictive relation cannot automatically be transferred as a causal mechanism. Audit records must distinguish:
- observational association;
- predictive regularity;
- mechanistic explanation;
- intervention effect;
- structural causal model;
- mathematical identity;
- analogy-based conjecture.

Causal transport requires explicit assumptions about mechanisms and relevant differences between source and target populations/environments. The audit checks whether those assumptions are stated and evidenced by the relevant owner; it does not calculate causal effects or perform identification.

## 11. Negative transfer and target evaluation

A transfer may reduce target performance or reliability. The audit requires:
- target-specific baseline and comparison protocol;
- metric definitions and directionality;
- target distribution and coverage;
- subgroup/context-stratified results where appropriate;
- uncertainty and measurement limitations;
- safety/robustness constraints;
- known failure cases and negative controls;
- provenance of source and target evaluation data.

A negative-transfer signal is not automatically proof that the source item is false. It may indicate incorrect mapping, missing adaptation, context mismatch, measurement error, distribution shift or a target-specific limitation.

## 12. Algorithms AL365.01–AL365.36

- **AL365.01 Pin transfer episode:** bind one Cognitive Identity, runtime epoch, target task and immutable source/target context versions.
- **AL365.02 Resolve source item:** retrieve canonical source item reference, version, status and provenance receipt without copying it into a new store.
- **AL365.03 Resolve target context:** pin target domain, operating regime, task and canonical context dimensions.
- **AL365.04 Resolve target goal:** consume canonical target goal and constraints; do not generate or reprioritize goals.
- **AL365.05 Verify semantic identity:** compare definitions, intended referents and operational semantics; flag lexical collisions.
- **AL365.06 Verify type compatibility:** inspect entity/relation/value types, arity, roles and allowed transformations.
- **AL365.07 Inspect mapping lineage:** pin mapping engine/version, input representations, correspondence set and generation provenance.
- **AL365.08 Audit entity correspondences:** inspect one-to-one, one-to-many, many-to-one, unmapped and conflicting correspondences.
- **AL365.09 Audit relation correspondences:** verify relation meaning, arity, direction, argument roles and polarity.
- **AL365.10 Audit higher-order structure:** inspect connected causal, mathematical, temporal and functional constraints.
- **AL365.11 Separate surface from structure:** identify feature resemblance that lacks relational support.
- **AL365.12 Identify candidate inferences:** list each projected proposition and classify it as conjecture, supported, contradicted, unknown or untestable.
- **AL365.13 Verify source scope:** resolve explicit source-domain validity envelope, exceptions and known limitations.
- **AL365.14 Verify target scope:** compare target context dimensions against the source validity envelope.
- **AL365.15 Audit boundary conditions:** inspect preconditions, thresholds, approximations, operating regimes and failure boundaries.
- **AL365.16 Audit units and dimensions:** verify dimensional consistency, conversions and quantity semantics.
- **AL365.17 Audit frames and scales:** verify coordinate frames, reference systems, sign conventions, scale and temporal horizon.
- **AL365.18 Detect mechanism mismatch:** distinguish shared outcome/structure from shared causal mechanism.
- **AL365.19 Audit causal transport assumptions:** consume causal-owner receipts and report missing invariance/selection assumptions.
- **AL365.20 Audit procedure adaptation:** inspect changed steps, tools, tolerances, interfaces, hazards and preserved intent.
- **AL365.21 Preserve source semantics:** verify the source item remains immutable and adaptations are separately versioned.
- **AL365.22 Audit target evidence:** resolve target observations, protocol, provenance, coverage and measurement quality.
- **AL365.23 Verify evidence independence:** detect shared source data, derived documents, common instruments and duplicated transformations.
- **AL365.24 Verify validation design:** inspect baseline, comparator, metrics, negative controls and target coverage.
- **AL365.25 Detect distribution/context shift:** compare declared source and target distributions and relevant context changes.
- **AL365.26 Detect negative transfer:** consume target outcome records and flag degradation without asserting its cause.
- **AL365.27 Audit trade-offs:** inspect whether gains in one metric conceal loss in safety, robustness or another target objective.
- **AL365.28 Audit abstraction scope:** distinguish invariant candidate from regularity observed in a limited set of contexts.
- **AL365.29 Audit recursive transfer lineage:** trace transferred descendants to original evidence and prevent false independence.
- **AL365.30 Verify falsifiability:** identify target observations that could contradict the transferred claim and whether the protocol can observe them.
- **AL365.31 Verify temporal validity:** detect changed context, expired calibration, model version or conditions since validation.
- **AL365.32 Verify authority boundary:** consume canonical safety, rights, consent and approval receipts; never grant permission.
- **AL365.33 Classify transfer status:** assign one permitted status per claim with reasons and unresolved unknowns.
- **AL365.34 Route owner findings:** route semantic, mapping, causal, evidence, procedure and safety issues to canonical owners.
- **AL365.35 Emit transfer fidelity report:** produce pinned claim-level lineage, findings, limitations and validation requirements.
- **AL365.36 Prove non-mutation:** compare before/after hashes and verify no source/target knowledge, mapping, belief, skill or permission was changed.

## 13. Invariants INV365-01–INV365-44

1. **INV365-01:** Every audit pins an immutable transfer episode and exact versions.
2. **INV365-02:** Source and target contexts are distinct explicit references.
3. **INV365-03:** Canonical source knowledge is referenced, not duplicated into a shadow registry.
4. **INV365-04:** Target context is resolved through its canonical owner.
5. **INV365-05:** AL-365 does not retrieve, rank or generate source analogies.
6. **INV365-06:** AL-365 does not create or alter entity, relation, concept or context registries.
7. **INV365-07:** Semantic identity is not inferred from matching labels alone.
8. **INV365-08:** Mapping provenance and version are mandatory for mapping-based claims.
9. **INV365-09:** Unmapped correspondences remain explicit.
10. **INV365-10:** Many-to-one mappings cannot masquerade as one-to-one mappings.
11. **INV365-11:** Relation arity, role, direction and polarity are preserved or flagged.
12. **INV365-12:** Structural consistency does not prove target truth.
13. **INV365-13:** Surface similarity alone cannot validate a transfer.
14. **INV365-14:** Candidate inferences remain distinguishable from established facts.
15. **INV365-15:** Source validity does not imply target validity.
16. **INV365-16:** Source validity envelope and exceptions remain attached to transfer claims.
17. **INV365-17:** Missing target context dimensions remain UNKNOWN.
18. **INV365-18:** Preconditions and boundary conditions cannot be silently dropped.
19. **INV365-19:** Units and dimensions must be compatible or explicitly converted.
20. **INV365-20:** Coordinate frames, reference systems and sign conventions remain explicit.
21. **INV365-21:** Scale and temporal horizon mismatches are reported.
22. **INV365-22:** Correlation/prediction is not silently relabeled as causation.
23. **INV365-23:** Causal transport assumptions require canonical causal-owner evidence.
24. **INV365-24:** Adaptation never overwrites the original source item.
25. **INV365-25:** Every adaptation step is traceable and versioned.
26. **INV365-26:** Target evidence is required for empirical target-support status.
27. **INV365-27:** Source-derived evidence is not counted as independent target validation.
28. **INV365-28:** Shared provenance and common measurement sources are disclosed.
29. **INV365-29:** Validation protocol, baseline and metric semantics are preserved.
30. **INV365-30:** Target coverage limitations remain visible.
31. **INV365-31:** Distribution shift is not silently treated as invariance.
32. **INV365-32:** Negative transfer is reported without assuming a unique cause.
33. **INV365-33:** Multi-objective degradation is not hidden by a single aggregate score.
34. **INV365-34:** Abstraction scope is limited to tested or explicitly justified contexts.
35. **INV365-35:** Recursive transfer descendants retain original lineage.
36. **INV365-36:** Falsifying observations and observability limitations are explicit.
37. **INV365-37:** A transfer receipt expires or requires re-audit when material context changes.
38. **INV365-38:** Unknown and conflicting owner states remain visible.
39. **INV365-39:** Transfer status is not deployment approval.
40. **INV365-40:** Safety, rights, consent and authority remain with canonical owners.
41. **INV365-41:** No universal transfer confidence score is invented.
42. **INV365-42:** Findings include exact source, mapping, target and evidence lineage.
43. **INV365-43:** Audit does not mutate canonical knowledge, beliefs, skills or permissions.
44. **INV365-44:** Before/after integrity proof is mandatory.

## 14. Read-only projections

1. **SourceTargetContextView** — pinned source/target contexts and relevant dimensions.
2. **KnowledgeLineageView** — source item, versions, provenance and recursive transfer ancestry.
3. **SemanticCorrespondenceView** — definitions, types, entity/relation correspondences and unmapped items.
4. **StructuralAlignmentView** — relation graph alignment, roles, direction and higher-order constraints.
5. **ValidityEnvelopeView** — preconditions, assumptions, boundaries, exceptions and regime.
6. **RepresentationCompatibilityView** — units, dimensions, frames, scales and temporal conventions.
7. **CandidateInferenceView** — projected claims, epistemic class and target testability.
8. **AdaptationTraceView** — source-preserving adaptation steps and their versions.
9. **TargetValidationView** — evidence, baseline, metrics, coverage and negative-transfer signals.
10. **TransferDecisionBoundaryView** — status, unresolved owners, authority boundaries and re-audit triggers.

These are transient projections, not registries or persistent stores.

## 15. Output contract

`CrossContextKnowledgeTransferFidelityReport = {audit_id, transfer_episode_id, cognitive_identity, runtime_epoch, target_goal_ref, source_context_ref, target_context_ref, source_knowledge_ref, source_provenance_refs[], mapping_ref, transfer_claim_refs[], validity_envelope_ref, representation_semantics_refs[], adaptation_refs[], target_evidence_refs[], validation_protocol_ref, owner_receipts[], status, claim_level_findings[], unresolved_correspondences[], unknown_context_dimensions[], negative_transfer_signals[], limitations[], owner_routes[], re_audit_triggers[], before_hashes, after_hashes, created_at, specification_version, audit_scope}`

Each claim has its own status. A single episode-level status must not conceal mixed claim outcomes. Report is scoped to pinned versions and does not establish universal applicability.

## 16. Owner handoff

- Source knowledge, entity and relation identity → canonical knowledge owners.
- Context dimensions and domain definitions → canonical context/concept owners.
- Mapping generation and analogy retrieval → existing mapping/analogy owner, if present.
- Provenance and belief status → AL-130/131.
- Scientific target evidence and acquisition → AL-272-63, AL-353 and AL-364.
- Causal assumptions → canonical causal reasoning owner.
- Procedures/skills and adaptation → canonical skill/procedure owner.
- Safety, rights, consent and deployment permission → designated human/governance owner.

Handoff is a finding, not an automated write, correction or approval.

## 17. Validation status and limitations

- Architecture specification: WRITTEN.
- Research 64: WRITTEN.
- EXP-278: 84 scenarios documented, NOT_STARTED.
- Owner review: NOT_STARTED.
- Runtime API/schema inspection: PARTIAL; exact canonical contracts require owner review.
- Implementation: NOT_IMPLEMENTED.
- Fixtures: NOT_CREATED.
- Tests/benchmarks: NOT_RUN.
- Independent validation: NOT_STARTED.
- GitHub Actions/CI: NOT RUN by project rule.

A passing audit applies only to pinned source/target contexts, claims, mappings and evidence. It does not prove universal law, causal transportability, completeness of the domain model, or permission to deploy a transferred procedure.
