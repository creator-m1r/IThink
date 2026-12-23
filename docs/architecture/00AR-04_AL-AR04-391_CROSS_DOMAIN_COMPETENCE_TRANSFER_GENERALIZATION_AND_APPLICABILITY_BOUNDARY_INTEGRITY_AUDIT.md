# AL-AR04-391 — Cross-Domain Competence Transfer, Generalization & Applicability-Boundary Integrity Audit

**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Parent:** AL-AR04-390 · **Type:** read-only cross-owner transfer-warrant and competence-boundary audit  
**Research dossier:** 90 · **Validation plan:** EXP-304 (84 scenarios)  
**Maturity:** L1 specification. No transfer estimator, learning procedure, adaptation, experiment, capability admission, model update or deployment is implemented or claimed.

## 1. Purpose and central question

AL-391 audits whether a capability, algorithm, rule, procedure, representation, causal explanation, abstraction or skill supported in a source domain can be legitimately reused in a target domain, and exactly which parts of the source competence remain applicable.

Central question:

**When IThink encounters a target task that resembles a previously solved task, can it distinguish transferable structure from superficial resemblance; identify the source assumptions that do not hold in the target; preserve target-specific variables, units, causal relations, constraints and failure modes; detect negative transfer; and state the narrowest justified target competence without promoting an analogy, estimator score or source-domain success into a new universal capability?**

AL-391 audits transfer claims and evidence. It does not decide transferability scores, estimate domain distance, learn, adapt, execute target tasks, design experiments, admit knowledge or update capability registries.

## 2. Canonical owner boundaries and non-duplication

| Owner | Canonical responsibility | AL-391 relationship |
|---|---|---|
| AL-143 | Operational capability registry, capability states and evidence | Consumes source/target capability records and evidence; does not create/update capability |
| AL-221 | Competence envelope, uncertainty, task-capability match and abstention | Consumes source/target envelope and task-match receipts; does not calculate canonical match |
| AL-249 | Causal mechanism transfer, transportability, domain shifts, invariance and transfer certificate | Consumes causal transportability assessment; does not re-evaluate causal transportability |
| AL-250 | Transferability estimator meta-evaluation, calibration, ranking, negative-transfer estimator quality and abstention | Consumes estimator evaluation/calibration receipts; does not score or calibrate estimators |
| AL-243 | Source acquisition, knowledge extraction, candidate formation, validation/admission and world-model projection | Receives a transfer audit dossier as supporting evidence; AL-391 does not learn/admit |
| AL-330 | Governed knowledge/model revision, change impact, compatibility and commit authorization | Owns any proposed revision/adaptation lifecycle |
| AL-247 | World-model representation, prediction and counterfactual simulation | Supplies versioned model/rollout evidence; AL-391 does not simulate target futures |
| AL-248 | Causal active experiment design and hypothesis discrimination | Owns experiment proposals/design; AL-391 does not select or execute experiments |
| AL-249 / AL-165 / AL-135 | Causal mechanism transfer, mechanism invariance and multilevel causal reasoning | Canonical owners of causal transfer and mechanistic structure |
| AL-231 / AL-263 | Competing hypotheses and evidence adapter | Supplies competing explanations and evidence records |
| AL-380 | Mechanism feature-level evidence quality and confirmation integrity | Supplies feature-level mechanistic evidence warrant |
| AL-366 / AL-369 | Invariant claim coverage and inference-path verifiability | Supplies claim coverage and evidence-to-inference traceability |
| AL-390 | Cross-version component lineage and capability continuity | Supplies version identity and capability continuity receipts |
| AL-130 / AL-182 / AL-050 / AL-053 / AL-054 / AL-074 | Immutable provenance, event history, evidence validation, dependence and synthesis | Canonical evidence/provenance lifecycle |

**Legacy-owner caution:** AL-250 documents legacy AL-034 as a possible transfer/model-update owner if still active. Before any future implementation, the current algorithm/owner registry must be inspected. AL-391 does not silently reassign AL-034 or any legacy responsibility.

### AL-391 owns only

- audit of a specific source-to-target competence-transfer claim;
- decomposition of source competence into transferable and non-transferable elements;
- explicit mapping of source and target task/domain semantics;
- identification of hidden assumptions and structural mismatches;
- distinction between structural, relational, procedural, representational, causal, statistical and policy transfer claims;
- audit of target-specific boundary conditions, units, resources, permissions and constraints;
- audit of positive, negative, null and inconclusive transfer evidence supplied by owners;
- audit of target-side evidence coverage and baseline comparability;
- audit of transfer scope, residual uncertainty, abstention and prohibited extrapolation;
- audit of whether a target capability claim is stronger than its evidence.

### Explicit exclusions

AL-391 does not:
- estimate transfer probability, domain similarity, transfer gain, expected risk or calibration;
- implement transfer learning, domain adaptation, meta-learning or parameter sharing;
- generate or select source domains or target tasks;
- perform causal transportability or invariance analysis owned by AL-249;
- discover causal mechanisms or validate their feature evidence;
- create analogies as an independent reasoning engine;
- run experiments, benchmarks, target tests, simulations or interventions;
- generate target labels or synthesize missing observations;
- create/admit knowledge, update World Model, capability registry or competence envelope;
- modify source/target algorithms, parameters, policies, memory or permissions;
- grant authorization or state that transfer is safe merely because a similarity score is high.

## 3. Foundational distinctions

1. **Similarity vs transfer warrant:** two domains may look alike while their governing relations differ.
2. **Structural correspondence vs causal equivalence:** a relational mapping does not prove that the same causal mechanism operates.
3. **Source competence vs target competence:** successful source performance remains source-scoped until target evidence warrants expansion.
4. **Transfer candidate vs transferred operation:** a candidate mapping is not an executable target capability.
5. **Transferability prediction vs observed transfer outcome:** forecast scores and measured target outcomes are different records.
6. **Positive vs negative vs null vs inconclusive transfer:** no result is not evidence of no effect; a negative effect is not merely uncertainty.
7. **Task transfer vs domain generalization:** reusing a skill for a new task differs from generalizing across unseen environments/domains.
8. **Domain adaptation vs domain generalization:** adaptation may use target-domain information; generalization claims must respect whether target data were seen during development.
9. **Feature reuse vs relation reuse vs procedure reuse:** each has different invariance requirements.
10. **Representation alignment vs semantic alignment:** matching vectors, labels or schemas does not prove equal meaning.
11. **Analogy vs identity:** analogical roles are provisional correspondences, not identical entities.
12. **Abstraction vs over-abstraction:** removing details can reveal common structure but may remove a constraint that determines success.
13. **Invariant vs environment-dependent relation:** apparent stability in sampled domains does not establish universal invariance.
14. **Known mismatch vs unknown mismatch:** explicit mismatch can be managed; missing domain knowledge cannot be treated as compatibility.
15. **Transfer evidence vs independent target validation:** source-derived evidence is not independent confirmation in target.
16. **Local adaptation vs global competence expansion:** a narrow target-specific exception does not broaden the general capability envelope.
17. **Safe abstention vs failure:** refusing unsupported transfer is a valid outcome.
18. **Transfer success vs transfer utility:** improved metric does not necessarily improve task utility, safety, cost or downstream decisions.
19. **Source provenance vs target evidence provenance:** target outcomes must retain their own origin and cannot be relabeled as source evidence.
20. **Competence transfer vs subjective learning:** a documented capability relation does not prove human-like understanding or consciousness.

## 4. Formal model

A transfer audit case:

`T = (transfer_case_id, source_domain, target_domain, source_task, target_task, transfer_object, intended_use, evidence_cutoff, owner_refs)`

A transfer object:

`K = (kind, version, semantics, inputs, outputs, relations, preconditions, postconditions, assumptions, constraints, dependencies, permissions, resource_bounds, failure_modes, provenance)`

A domain profile:

`D = (entities, ontology, variables, units, environment, task_distribution, causal_structure, operating_regime, constraints, resources, policies, measurement_process, missingness, temporal_scope, evidence)`

A mapping candidate:

`M = (source_elements, target_elements, relation_type, semantic_mapping, cardinality, evidence, unmatched_elements, uncertainty)`

An audit does not calculate a transfer score. It evaluates whether a supplied transfer claim has sufficient owner-provided evidence and explicit scope. The audit verdict is not a probability and must not be interpreted as one.

## 5. Transfer object taxonomy

Each case must identify exactly which object is claimed to transfer. Multiple types may be registered, but each requires its own mapping and warrant:

- **CONCEPT:** meaning, category or conceptual distinction;
- **ENTITY_SCHEMA:** entity types, attributes and relations;
- **RELATIONAL_STRUCTURE:** abstract relations and role bindings;
- **ALGORITHM:** ordered operations, branches, termination and error handling;
- **PROCEDURE:** operational workflow, preconditions and postconditions;
- **HEURISTIC:** defeasible rule with applicability and exceptions;
- **MATHEMATICAL_RELATION:** equation, dimensional assumptions and domain;
- **REPRESENTATION:** data structure, coordinates, encoding or feature space;
- **CAUSAL_MECHANISM:** routed exclusively through AL-249 and mechanism owners;
- **STATISTICAL_MODEL:** distribution, estimator, calibration and validity envelope;
- **POLICY_OR_DECISION_RULE:** objective, constraints, utility and authority;
- **RESOURCE_MODEL:** time, energy, memory, compute, material or capacity assumptions;
- **FAILURE_MODEL:** failure modes, detection and recovery behavior;
- **COMPOSITE_SKILL:** explicit composition of independently scoped elements.

A transfer dossier must not label a composite skill as one indivisible object when some of its elements are transferable and others are target-specific.

## 6. Domain and task mapping

### 6.1 Source and target domain contracts

Both source and target descriptions must state:
- domain and task identity, version and owner;
- entities, categories and ontology version;
- variable definitions, units, coordinate frames and measurement method;
- environment and operating regime;
- input/output distributions where known;
- causal assumptions and known confounders, with causal claims routed to AL-249;
- operating constraints, safety boundaries and prohibited states;
- dependencies, resources, permissions and human authority;
- failure modes and recovery procedures;
- sampling, missingness, selection and data quality;
- temporal horizon and known drift;
- evidence provenance and coverage limitations.

Unknown dimensions remain UNKNOWN. Similar names or natural-language descriptions cannot fill missing domain contracts.

### 6.2 Mapping cardinality and semantics

For every mapping, identify:
- one-to-one, one-to-many, many-to-one, many-to-many or no correspondence;
- whether mapping is semantic, structural, functional, procedural or merely lexical;
- source and target definitions;
- preserved and changed relations;
- unmatched source/target elements;
- incompatible units, ontologies, scales, granularity or coordinate frames;
- target-specific exceptions;
- mapping author/owner and evidence provenance.

An ambiguous mapping cannot be silently resolved by selecting the closest label.

### 6.3 Assumption ledger

Every source assumption must be classified:
- **PRESERVED_IN_TARGET** — target evidence confirms it;
- **TRANSFORMED_WITH_MAPPING** — explicit justified transformation exists;
- **TARGET_SPECIFIC_REPLACEMENT** — target has a different assumption and a governed replacement;
- **VIOLATED** — target evidence contradicts it;
- **UNKNOWN** — insufficient evidence;
- **NOT_APPLICABLE** — demonstrably irrelevant to the transfer object.

Assumptions include stationarity, independence, linearity, monotonicity, continuity, scale, units, boundary conditions, distributional support, resource availability, permission, timing, ordering, object identity, failure behavior and measurement reliability.

## 7. Transfer warrant and target evidence

AL-391 consumes, but does not calculate, the following evidence:
- source competence evidence and its validity envelope;
- target-domain specification and evidence inventory;
- transfer object and mapping contract;
- owner-provided domain-shift profile;
- AL-249 transportability receipt for causal transfer;
- AL-250 estimator evaluation/calibration receipt if a transfer estimator was used;
- target-local baseline and comparator results where relevant;
- target-specific tests/field/replication evidence;
- independent validation and provenance;
- adverse outcomes, counterexamples, abstention and failed-transfer records.

The audit checks:
1. source and target task identity are explicit;
2. transfer object is atomically decomposed;
3. source competence evidence is valid and relevant;
4. every essential source assumption is mapped;
5. every target-specific condition is represented;
6. mapping preserves required semantics and relational constraints;
7. target evidence is not leaked into training/calibration where prohibited by protocol;
8. baseline comparisons are fair and task-aligned;
9. positive, negative, null and inconclusive outcomes remain distinct;
10. the conclusion is no broader than the evidence;
11. independent evidence is genuinely independent;
12. all unresolved assumptions and exclusions are visible.

### 7.1 Negative transfer

Negative transfer is an observed degradation attributable to reuse of source knowledge relative to a defensible target-local or other prespecified baseline. AL-391 consumes the outcome and attribution receipt from its canonical evaluator; it does not calculate causal attribution or the estimator score.

Potential causes to preserve:
- source/target domain divergence;
- poor or biased source evidence;
- poor or nonrepresentative target evidence;
- incorrect task correspondence;
- invalid shared hypothesis;
- spurious feature correlation;
- label/measurement/selection shift;
- target-specific constraints omitted;
- incorrect transfer algorithm or hyperparameters;
- poisoning, backdoor or provenance compromise;
- overgeneralized abstraction;
- incompatible units, coordinate frames or ontologies;
- policy/objective mismatch.

### 7.2 Baseline integrity

When results are supplied, check that comparisons use:
- same target task definition and evaluation horizon;
- compatible data access and leakage constraints;
- comparable resource and compute budgets;
- identical safety/permission envelope;
- prespecified metrics and decision thresholds;
- representative and independently sourced target cases;
- uncertainty intervals and sample limitations;
- target-local, no-transfer or other appropriate baseline as defined by evaluator owner.

A higher score on a mismatched benchmark does not establish positive transfer.

## 8. Transfer scope and verdict vocabulary

Every verdict is scoped to a transfer object, source/target pair, task, environment, version and evidence cutoff.

Transfer warrant:
- `SUPPORTED_FOR_EXACT_SCOPE`
- `SUPPORTED_WITH_EXPLICIT_ADAPTATION`
- `CANDIDATE_ONLY`
- `INSUFFICIENT_TARGET_EVIDENCE`
- `UNSUPPORTED_MAPPING`
- `SOURCE_ASSUMPTIONS_VIOLATED`
- `NEGATIVE_TRANSFER_OBSERVED`
- `NULL_TRANSFER_OBSERVED`
- `INCONCLUSIVE_TRANSFER`
- `OUT_OF_SCOPE`
- `ABSTAIN_REQUIRED`
- `CONFLICTED_EVIDENCE`
- `NOT_ASSESSABLE`

Mapping status:
- `MAPPING_VALIDATED`
- `MAPPING_PARTIAL`
- `MAPPING_AMBIGUOUS`
- `MAPPING_CONTRADICTED`
- `MAPPING_MISSING`

Capability consequence (recommendation only, not a registry update):
- `NO_TARGET_CAPABILITY_CLAIM`
- `TARGET_CANDIDATE_REQUIRES_VALIDATION`
- `NARROW_TARGET_SCOPE_ONLY`
- `REQUEST_OWNER_REVIEW`
- `REVALIDATION_REQUIRED`
- `ROUTE_TO_CANONICAL_ADMISSION`

Never collapse NOT_ASSESSABLE, INCONCLUSIVE, NULL and NEGATIVE into a single "failed" category.

## 9. Algorithms AL391.01–AL391.36

### AL391.01 — Pin transfer audit case
Bind immutable case ID/version, initiator, source/target owners, transfer purpose, exact evidence cutoff and requested use. Reject floating "latest" inputs.

### AL391.02 — Resolve canonical transfer object owner
Classify the object and route causal mechanism, estimator, knowledge admission, capability registry, model revision and execution evidence to their canonical owners.

### AL391.03 — Identify source and target task contracts
Bind exact task identity, version, objective, success criteria, operating conditions, constraints and evaluation horizon.

### AL391.04 — Validate source competence evidence
Consume source capability/evidence from AL-143/221; check maturity, scope, validity interval, independence, artifact and environment identity.

### AL391.05 — Validate target domain profile completeness
Check ontology, variables, units, measurement process, environment, constraints, resources, permissions, failure modes, data coverage and unknowns.

### AL391.06 — Decompose composite skill into atomic transfer objects
Separate concepts, relations, procedures, algorithms, heuristics, representations, resource assumptions and policy rules. Preserve composition links.

### AL391.07 — Construct typed source-target mapping inventory
Consume owner-provided mapping candidates and classify correspondence cardinality and semantic type. Do not invent mappings.

### AL391.08 — Check entity and ontology alignment
Compare definitions, category boundaries, identity criteria, relation cardinalities and ontology versions; detect lexical matches with semantic mismatch.

### AL391.09 — Check variable, unit and coordinate alignment
Compare dimensions, units, reference frames, sign conventions, scales, precision, calibration and transformations.

### AL391.10 — Check relational and structural correspondence
Audit role bindings, dependency relations, ordering, hierarchy and constraints. Similar surface features alone do not establish structural correspondence.

### AL391.11 — Check procedural correspondence
Compare operation sequence, branching, termination, preconditions, postconditions, side effects, error handling and recovery.

### AL391.12 — Extract and classify source assumptions
Consume the explicit assumption ledger; identify implicit assumptions reported by canonical analysis. Preserve unknown assumptions as unknown.

### AL391.13 — Verify target assumption disposition
Require each material assumption to be preserved, transformed, replaced, violated, unknown or not applicable with evidence and rationale.

### AL391.14 — Detect spurious and shortcut correspondences
Audit whether mapping relies on superficial correlates, naming, formatting, dataset artifacts, convenience features or environment-specific cues.

### AL391.15 — Audit distribution and population shift evidence
Consume domain-shift receipts for covariate, label, concept, prevalence, selection, support and measurement shifts. Do not estimate shift magnitude.

### AL391.16 — Audit task and objective alignment
Check that source and target optimize compatible outcomes and constraints. Detect metric substitution, reward mismatch and incompatible definitions of success.

### AL391.17 — Audit causal transfer routing
If a claim depends on causal mechanism invariance or transportability, require AL-249 and mechanism-owner receipts; do not infer causal validity from analogy.

### AL391.18 — Audit estimator provenance and calibration
If a transfer score is used, require estimator version, calibration scope and AL-250 meta-evaluation receipt. Do not recompute or reinterpret score as certainty.

### AL391.19 — Audit target evidence independence
Distinguish source evidence, target development data, target calibration data, locked evaluation data, field evidence and independent replication. Detect reuse/leakage.

### AL391.20 — Audit baseline comparability
Consume baseline protocol and results; check target task, sample, resource, metric, threshold and evaluation-horizon comparability.

### AL391.21 — Audit positive transfer evidence
Check whether reported target improvement is supported by target evidence, uncertainty, scope and relevant baseline, without confusing score improvement with capability admission.

### AL391.22 — Audit negative transfer evidence
Consume negative-transfer diagnosis and adverse outcomes; preserve source/target pair, baseline, affected task, magnitude and causal-attribution limits.

### AL391.23 — Preserve null and inconclusive outcomes
Distinguish evidence of no material effect from low power, missing target evidence, conflicting results and non-comparable evaluations.

### AL391.24 — Audit adaptation boundary
If source knowledge was adapted, require exact changes, target-specific parameters, owner and version receipts, and separation of source baseline from adapted candidate.

### AL391.25 — Audit transfer-induced capability interactions
Check whether transferred element changes other skills, dependencies, memory, policy, permissions, resource usage or failure modes; route impact to AL-330/367.

### AL391.26 — Audit safety and authority envelope
Check target permissions, physical/digital action scope, prohibited states, human oversight and failure recovery. Transfer of knowledge never transfers authority.

### AL391.27 — Audit target coverage and extrapolation distance claims
Consume coverage analysis and held-out scope; identify unsupported extrapolation beyond observed tasks, environments, populations, time or operating regimes.

### AL391.28 — Audit counterexamples and boundary cases
Consume known failures, adversarial cases, exceptions and near-boundary examples; verify they remain attached to the transfer claim and scope.

### AL391.29 — Audit composition of multiple transferred skills
Check interactions, order dependencies, interface contracts and combined failure modes. Individual transfer warrants do not automatically validate the composed system.

### AL391.30 — Audit transfer decay and temporal validity
Check timestamps, drift triggers, environment changes and evidence expiry. Route changed source/target conditions to revalidation owners.

### AL391.31 — Audit cross-domain explanation fidelity
Require explanation of what transferred, what did not, why each mapping is supported, what assumptions changed and where abstention is required.

### AL391.32 — Audit claim strength and capability-envelope boundary
Compare target competence claims against exact target evidence and AL-221 envelope; flag universal or broader claims unsupported by local validation.

### AL391.33 — Route learning/admission and governed revision
Prepare a read-only evidence package for AL-243/330/143/221 owners. Do not admit knowledge or update capability state.

### AL391.34 — Assemble transfer discrepancy and remediation dossier
Classify mapping conflict, assumption violation, negative transfer, evidence leakage, baseline mismatch, scope overclaim, safety mismatch and unresolved target coverage.

### AL391.35 — Preserve immutable transfer audit history
Bind each verdict to immutable case, mapping, evidence, owner receipts and audit version. New evidence creates a new verdict, never overwrites prior results.

### AL391.36 — Emit bounded cross-domain competence-transfer verdict
Produce read-only dossier: source competence, target task/domain, object decomposition, mapping, assumption ledger, evidence provenance, transfer outcomes, target boundaries, unknowns, owner routes and exact permitted claim scope.

## 10. Invariants INV391-01–INV391-44

- **INV391-01:** Every transfer audit pins immutable source/target domains, tasks, object versions and evidence cutoff.
- **INV391-02:** Source competence remains source-scoped until target evidence warrants expansion.
- **INV391-03:** Every transfer case names the exact object claimed to transfer.
- **INV391-04:** Composite skills are decomposed; partial transfer is represented explicitly.
- **INV391-05:** Causal mechanism transfer is routed to AL-249.
- **INV391-06:** Transfer estimator scoring/calibration is routed to AL-250.
- **INV391-07:** Knowledge admission and learning remain owned by AL-243 and AL-330.
- **INV391-08:** Capability registry and competence envelope remain owned by AL-143/221.
- **INV391-09:** Similarity does not independently establish transferability.
- **INV391-10:** Lexical, visual or vector similarity does not establish semantic identity.
- **INV391-11:** Every material mapping has typed relation, cardinality, provenance and evidence.
- **INV391-12:** Unmatched source and target elements remain visible.
- **INV391-13:** Ambiguous mapping is never silently resolved by nearest label.
- **INV391-14:** Units, dimensions, scales and coordinate frames are explicit.
- **INV391-15:** Procedural transfer preserves ordering, branches, termination and failure semantics or documents changes.
- **INV391-16:** Every material source assumption has an explicit target disposition.
- **INV391-17:** UNKNOWN assumptions cannot be treated as preserved.
- **INV391-18:** Target-specific constraints and operating regimes are explicit.
- **INV391-19:** Source success does not prove target competence.
- **INV391-20:** Target evidence provenance remains distinct from source evidence.
- **INV391-21:** Development, calibration, locked evaluation and independent replication data remain distinct.
- **INV391-22:** Baseline comparison is task-, resource-, metric- and horizon-compatible.
- **INV391-23:** Positive, negative, null and inconclusive transfer outcomes remain distinct.
- **INV391-24:** Negative transfer cannot be hidden by aggregate gains or favorable subgroup selection.
- **INV391-25:** Missing evidence is not interpreted as null transfer.
- **INV391-26:** A transfer prediction is not an observed transfer outcome.
- **INV391-27:** Estimator scores are not probabilities unless calibrated by the canonical estimator owner for the exact scope.
- **INV391-28:** Causal transportability is not inferred from analogical or statistical similarity.
- **INV391-29:** Adaptation changes are versioned and separated from the source baseline.
- **INV391-30:** Transfer of knowledge never transfers permissions, authority or execution authorization.
- **INV391-31:** Safety and failure envelopes are re-evaluated for the target scope.
- **INV391-32:** Target coverage and extrapolation limitations remain explicit.
- **INV391-33:** Counterexamples and boundary cases remain linked to the transfer claim.
- **INV391-34:** Individually supported skills do not imply a validated composite skill.
- **INV391-35:** Temporal drift and evidence expiry trigger revalidation, not silent continuation.
- **INV391-36:** Explanations identify transferred and non-transferred elements and unresolved assumptions.
- **INV391-37:** Target capability claims cannot exceed AL-221 competence-envelope evidence.
- **INV391-38:** AL-391 is read-only and cannot run tests, experiments, adaptation or transfer learning.
- **INV391-39:** AL-391 cannot update knowledge, World Model, capability registry or permissions.
- **INV391-40:** AL-248 remains the owner of active experiment design.
- **INV391-41:** AL-380 remains the owner of feature-level mechanistic evidence quality.
- **INV391-42:** Evidence/provenance history remains with canonical AL-050/053/054/074/130/182 owners.
- **INV391-43:** UNKNOWN, PARTIAL, CONFLICTED and NOT_ASSESSABLE cannot become PASS through narrative or missing data.
- **INV391-44:** Every verdict is bounded to exact object, domain pair, task, environment, version and evidence cutoff.

## 11. Ten transient read-only projections

1. **TransferCaseIdentityProjection:** case ID, source/target task/domain, object versions, purpose, cutoff and owners.
2. **SourceCompetenceEvidenceProjection:** source capability contract, maturity, validity envelope, evidence, limitations and provenance.
3. **TargetDomainProfileProjection:** target ontology, entities, variables, units, environment, constraints, resources, permissions and unknowns.
4. **TransferObjectDecompositionProjection:** atomic concepts, relations, procedures, algorithms, representations, policies and dependencies.
5. **SourceTargetMappingGraphProjection:** typed correspondences, cardinality, unmatched elements, ambiguity and mapping evidence.
6. **AssumptionDispositionLedgerProjection:** source assumptions and preserved/transformed/replaced/violated/unknown/not-applicable states.
7. **DomainShiftAndBoundaryProjection:** supplied shift classes, target operating regimes, coverage limits and extrapolation boundaries.
8. **TransferOutcomeEvidenceProjection:** target outcomes, baseline comparability, positive/negative/null/inconclusive results and independent evidence.
9. **SafetyAndOwnerRoutingProjection:** permissions, authority boundaries, causal/estimator/admission/revision owner receipts and unresolved obligations.
10. **CrossDomainCompetenceTransferDossierProjection:** bounded warrant, claim scope, limitations, abstention and target validation requirements.

All projections are transient, read-only views. They do not create transfer registries, estimator stores, experiment schedulers or capability records.

## 12. Failure and abstention semantics

Abstention is mandatory when:
- source competence has no valid evidence or unknown provenance;
- target task/domain cannot be defined sufficiently;
- essential mapping is ambiguous or contradictory;
- material source assumptions remain unknown;
- target-specific safety/permission constraints are missing;
- only source-domain evidence exists;
- target baseline is not comparable where required;
- negative transfer is observed and no accepted mitigation evidence exists;
- causal transfer is claimed without AL-249 receipts;
- estimator output is used outside AL-250 calibration scope;
- target result depends on unvalidated adaptation;
- evidence is conflicted, leaked, stale or not independently attributable.

Abstention is not a failure of reasoning. It is an explicit statement that the evidence does not warrant the requested competence claim.

## 13. Research-derived principles and limitations

- Negative transfer research demonstrates that using source-domain knowledge can reduce target performance; source quality, domain divergence, target quality and method suitability all matter.
- Domain-generalization research treats out-of-distribution performance as a difficult problem and distinguishes it from domain adaptation and ordinary transfer learning.
- Structure-mapping and analogical reasoning research separates retrieval, structural mapping, inference projection and evaluation; correspondences must be evaluated rather than assumed.
- Analogical inference research emphasizes relational structure and systematicity, while still requiring consistency checks and conflict checks against target knowledge.
- None of these research areas provides a universal score that guarantees safe transfer across all knowledge types or domains.
- Statistical/domain similarity does not establish causal transportability; AL-249 remains the canonical causal owner.
- A transfer audit verdict does not prove human-like understanding, general intelligence, consciousness or universal competence.

## 14. Acceptance criteria

1. Exact source/target domain, task, object and evidence versions are pinned.
2. Composite competence is decomposed into atomic transfer objects.
3. Mapping is typed, evidence-backed and preserves unmatched elements.
4. Source assumptions are explicitly reconciled with target conditions.
5. Lexical/surface similarity is not treated as semantic or causal equivalence.
6. Target evidence is independent where required and distinct from source evidence.
7. Negative, null and inconclusive transfer remain distinguishable.
8. Baselines and outcomes are scoped to compatible tasks and environments.
9. Permissions, safety and execution authority do not transfer with knowledge.
10. Capability claims remain within target-specific evidence and AL-221 boundaries.
11. Canonical owners retain estimator, causal transportability, learning, experiment and capability-update functions.
12. AL-391 remains read-only.

## 15. Status

Owner review: NOT_STARTED. Runtime API/schema inspection: NOT_STARTED. Implementation: NOT_IMPLEMENTED. Fixtures: NOT_CREATED. Tests/benchmarks: NOT_RUN. Independent validation: NOT_STARTED. GitHub Actions/CI: NOT_RUN by repository rule.
