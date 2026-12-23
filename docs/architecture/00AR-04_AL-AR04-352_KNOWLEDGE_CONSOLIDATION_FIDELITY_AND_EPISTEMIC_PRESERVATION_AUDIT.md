# AL-AR04-352 — Knowledge Consolidation Fidelity & Epistemic Preservation Audit

**ID:** AL-AR04-352  
**Status:** SPECIFICATION_DRAFT / RESEARCH_GROUNDED / OWNER_REVIEW_REQUIRED  
**Maturity:** L1 — architecture specification and validation plan only  
**Base dependency:** AL-AR04-351  
**Research:** 51  
**Validation:** EXP-264  
**Normative invariant:** `ITHINK_NO_SIMPLIFICATION = TRUE`

---

## 1. Назначение

AL-352 — read-only cross-owner audit of whether knowledge survives transformations across IThink's consolidation, synthesis, concept formation, graph construction, memory binding, representation conversion and revision subsystems without silent semantic or epistemic loss.

**Central question:** «Когда несколько подсистем объединяют, нормализуют, обобщают, связывают или сокращают знания, сохранились ли смысл каждого утверждения, его область применимости, происхождение, временной контекст, неопределённость, исключения и альтернативные объяснения?»

AL-352 does not perform consolidation. It checks the fidelity of already completed owner operations and the compatibility of their receipts.

## 2. Why a new audit layer is needed — and what already exists

Repository inspection found extensive existing capabilities:

| Existing owner | Existing responsibility | AL-352 boundary |
|---|---|---|
| AL-050 | Evidence-grounded knowledge consolidation, provenance, lifecycle, promotion and controlled policy evolution | Consumes consolidation case, KnowledgeItem, provenance and lifecycle receipts; does not consolidate again |
| AL-054 | Evidence synthesis, contradiction classification, confidence calibration and knowledge promotion gate | Consumes evidence synthesis/conflict verdicts; does not pool evidence or adjudicate |
| AL-098 | Concept formation, invariant discovery, counterexamples and cross-context generalization | Consumes concept/generalization evidence; does not form concepts |
| AL-237 | Information contradictions, dependency and systemic anomaly analysis | Consumes conflict/dependency findings; does not diagnose conflicts again |
| AL-243 / AL-272-41 | Canonical World Model and knowledge-graph construction, entity/relation identity and admission | Consumes canonical graph refs and admission receipts; does not merge graphs |
| AL-272-65 | Scientific concept/theory identity binding, versioned snapshots, dependency closure and reconstruction | Consumes immutable binding/snapshot refs; does not create memory bindings |
| AL-209 | Task-dependent representation selection and semantic-preserving conversion | Consumes transformation contracts and validation results; does not convert representations |
| AL-339 | Contextual retrieval, semantic disambiguation, applicability and reconstruction integrity | Consumes retrieval/reconstruction receipts; does not retrieve knowledge |
| AL-330 | Governed revision lifecycle, impact, approval, rollback and post-change monitoring | Consumes exact revision/supersession events; does not revise knowledge |
| AL-107 | Typed uncertainty and abstention | Consumes uncertainty semantics; does not redefine them |

These systems perform the substantive work. AL-352 fills a separate assurance gap: **whether their composed outputs preserve the required information across owner boundaries.**

An AL-050 consolidation may complete its declared workflow, while a downstream AL-272-65 snapshot may bind only a subset of its source dependencies. An AL-098 concept may be well-formed within its declared scope, while a later summary drops a counterexample. An AL-054 synthesis may preserve a conflict, while a graph integration accidentally collapses the competing claims into one edge. AL-352 checks such cross-owner preservation failures without replacing the owners.

## 3. Scope and non-goals

### In scope
- exact source/output version pinning;
- transformation and derivation chain reconstruction;
- source-set closure and declared completeness boundary;
- joint versus alternative derivation preservation;
- original versus normalized claim linkage;
- claim type, polarity, modality, quantifier and relation preservation;
- entity identity and context boundary preservation;
- temporal, unit, uncertainty and applicability preservation;
- exceptions, counterexamples and unresolved unknowns;
- evidence roles and source dependence;
- contradiction coexistence and non-explosive containment receipts;
- summary/abstraction loss disclosure;
- representation conversion and round-trip contract receipts;
- cross-owner schema/version/scope compatibility;
- historical revision and supersession preservation;
- read-only non-mutation and deterministic audit receipts.

### Explicitly out of scope
- source truth adjudication;
- source reliability estimation or confidence calibration;
- statistical meta-analysis or evidence weighting;
- entity resolution, ontology alignment or graph construction;
- concept formation, category learning or transfer estimation;
- contradiction diagnosis or conflict adjudication;
- canonical knowledge consolidation, promotion or deletion;
- memory retrieval or answer construction;
- belief revision, policy mutation or autonomous learning;
- physical SQL migrations, schema creation or implementation before owner inspection.

## 4. Research basis and limits

Research 51 grounds six design constraints:
1. Provenance models should connect entities, activities, agents, derivations and collections; output identity alone is not enough.
2. Derived results can have joint dependencies and alternative derivation paths; flattening provenance can destroy meaningful structure.
3. Knowledge-graph quality is multidimensional; completeness, accuracy, timeliness, provenance and fitness-for-use must not be reduced to one universal score.
4. Completeness requires a declared reference universe and scope; an open-world graph cannot prove universal absence.
5. Contradictory information must remain bounded and explicit; a contradiction must not make unrelated conclusions derivable.
6. Revision history distinguishes the historical evidence base from the currently endorsed belief state.

These are methodological foundations, not proof that any IThink subsystem currently preserves these properties.

## 5. Термины

- **Source assertion:** exact claim or datum as present in its originating source object.
- **Normalized claim:** owner-produced canonicalized form with a retained link to its source assertion.
- **Derived artifact:** claim, summary, concept, graph projection or memory view produced by a transformation.
- **Joint dependency:** all listed source components are required for the derivation.
- **Alternative derivation:** one of multiple distinct paths that can independently support a result.
- **Semantic property:** meaning-bearing feature such as polarity, modality, quantifier, relation, unit, context or time.
- **Applicability boundary:** conditions and scope in which a claim is asserted or usable.
- **Information loss:** source property omitted, weakened, generalized, merged or made unrecoverable by a transformation.
- **Epistemic conflict:** concurrent incompatible claims with preserved scope and provenance; not synonymous with falsehood.
- **Completeness universe:** explicitly declared set/population/time/source boundary against which coverage can be assessed.
- **Fidelity:** preservation of the task-required source properties through the pinned transformation chain; not truth certification.
- **Historical belief state:** what was endorsed or available at a particular revision/time, separate from the current state.

## 6. Input contract

Every audit request pins:
1. Consolidation case ID, owner, task contract, intended consumer and evidence cutoff.
2. Exact source object IDs, versions, digests and access/licensing constraints.
3. Exact derived output IDs, versions, digests and owner-issued transformation receipts.
4. Source/processed/excluded/unavailable/unresolved manifests.
5. Normalization, extraction, synthesis, abstraction, graph mapping, representation conversion and memory-binding versions.
6. Claim semantics: type, polarity, modality, quantifiers, units, relation roles and exact source spans.
7. Domain, task, population, place, scale, assumptions, exceptions and applicability scope.
8. Valid time, observation/publication time, transaction time and supersession references.
9. Evidence role, source-dependence, uncertainty, missingness and contradiction-group references.
10. AL-050/054/098/237/243/272-41/272-65/209/339/330 owner receipts when relevant.
11. Declared required-property set and completeness reference universe.
12. Before/after canonical state hashes for read-only non-mutation verification.

Missing owner receipts remain UNKNOWN or INCOMPLETE. AL-352 does not reconstruct missing canonical records from text snippets.

## 7. Required semantic preservation dimensions

| Dimension | Required check |
|---|---|
| Provenance | Exact source objects, transformations, responsible components and derivation paths |
| Claim identity | Original claim and normalized claim remain separately addressable |
| Type | Observation, assertion, definition, hypothesis, inference, rule, instruction and unknown origin remain distinct |
| Polarity/modality | Negation, possibility, necessity, obligation, permission and conditionality preserved |
| Quantification | All/some/none, counts, ranges and quantifier scope preserved |
| Identity | Entity merge/split decisions come from canonical identity owner |
| Relations | Direction, argument roles, relation kind and causal/correlational distinction |
| Context | Domain, task, population, place, scale, operating conditions and exclusions |
| Time | Valid time, observation time, publication time, transaction time and revision time |
| Measurement | Units, dimensions, precision, uncertainty and aggregation |
| Exceptions | Boundary cases, counterexamples and negative cases retained |
| Uncertainty | Unknown, missing, unobserved, disputed, censored and not applicable remain distinct |
| Evidence | Support, contradiction, qualification, background and derivation roles retained |
| Dependence | Shared source ancestry and alternative derivations remain explicit |
| Conflict | Competing claims coexist until owner adjudication |
| Loss disclosure | Every task-relevant dropped or weakened property is declared |
| Completeness | Coverage assessed only against a declared reference universe |

## 8. Formal model

Let:
- (S) — pinned source assertions and data objects;
- (A) — activities/agents and transformation versions;
- (D) — derivation graph, including joint and alternative paths;
- (C) — normalized/atomic claims;
- (K) — semantic properties required by the task contract;
- (X) — context, applicability and temporal scope;
- (E) — evidence roles, uncertainty and source dependence;
- (G) — competing claims and conflict groups;
- (M) — summaries, concepts, graph artifacts and memory bindings;
- (R) — owner revision/supersession records.

AL-352 evaluates:

[
F = AuditConsolidationFidelity(S,A,D,C,K,X,E,G,M,R)
]

For each required property (k in K), the audit records one of:
- PRESERVED;
- PRESERVED_WITH_TRANSFORMATION;
- OMITTED_WITH_APPROVED_SCOPE_LIMIT;
- LOST_OR_WEAKENED;
- UNKNOWN;
- NOT_APPLICABLE_WITH_EVIDENCE.

No scalar average may turn LOST_OR_WEAKENED or UNKNOWN into a passing verdict for a mandatory property.

## 9. Verdict classes

- **FIDELITY_SUPPORTED_WITHIN_SCOPE:** required properties and derivation lineage are preserved for the pinned task and source set.
- **SUPPORTED_WITH_DECLARED_LOSS:** loss exists but is explicitly disclosed and permitted by the owner-approved task contract.
- **PROVENANCE_GAP:** exact source or transformation lineage is incomplete.
- **SOURCE_SET_INCOMPLETE:** required inputs are omitted, inaccessible or unaccounted for.
- **SEMANTIC_LOSS:** one or more required meaning-bearing properties were changed or dropped.
- **SCOPE_OR_TIME_LOSS:** applicability, context or temporal semantics were lost.
- **CONFLICT_ERASURE:** contradictory claims or conflict status were collapsed or removed without owner adjudication.
- **IDENTITY_OR_RELATION_LOSS:** canonical entity identity, relation direction or roles were altered without owner evidence.
- **UNCERTAINTY_COLLAPSE:** unknown, missing, disputed or censored states were collapsed.
- **FALSE_COMPLETENESS:** completeness is claimed without a declared reference universe or sufficient coverage evidence.
- **HISTORY_ERASURE:** historical source/revision/belief state cannot be reconstructed.
- **OWNER_RECEIPT_CONFLICT:** owner receipts disagree on version, scope, schema or input digest.
- **UNKNOWN:** mandatory information is missing or cannot be reconciled.

These statuses describe fidelity only. They do not establish truth, source credibility, causal validity or promotion eligibility.

## 10. Алгоритмы AL352.01–AL352.36

### AL352.01 — Pin consolidation audit request

Resolve exact consolidation case, output artifact, task contract, evidence cutoff, expected consumer and all relevant owner receipts.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.02 — Resolve canonical owners

Map every input and output reference to AL-050, AL-054, AL-098, AL-237, AL-243/272-41, AL-272-65, AL-209, AL-339 and AL-330.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.03 — Pin source and output versions

Capture immutable IDs, versions, digests, valid-time and transaction-time references for every source and derived artifact.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.04 — Reconstruct transformation chain

Consume owner-issued transformation receipts and assemble source → normalization → extraction → synthesis → concept/graph → memory binding derivation paths.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.05 — Verify source-set closure

Compare declared inputs, processed inputs, excluded inputs, unavailable inputs and unresolved inputs; never infer completeness from a successful job status.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.06 — Verify derivation alternatives

Check that alternative derivation paths remain distinguishable from joint source dependencies and are not flattened into an ambiguous list.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.07 — Verify transformation responsibility

Bind each transformation to exact activity, component/agent, algorithm version, configuration and execution context.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.08 — Compare original and normalized claims

Verify that normalized claims retain a pointer to the exact original wording/data and record normalization operations.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.09 — Verify claim-type preservation

Check assertion, definition, observation, hypothesis, inference, rule, value judgment, instruction and unknown-origin distinctions.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.10 — Verify polarity and modality preservation

Check negation, possibility, necessity, obligation, permission, conditionality and reported-vs-endorsed status.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.11 — Verify quantifier and cardinality preservation

Check all/some/none, at-least/at-most, exact counts, ranges, existential claims and scope of quantification.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.12 — Verify entity identity boundaries

Consume canonical entity-resolution receipts; detect accidental merging of distinct referents or splitting of one referent.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.13 — Verify relation and role preservation

Check subject/object direction, relation type, argument roles, causal-vs-correlational relation and role cardinality.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.14 — Verify context and applicability preservation

Check domain, task, population, place, scale, operating conditions, assumptions, exclusions and applicability limits.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.15 — Verify temporal preservation

Check valid time, observation time, publication time, transaction time, event order, duration and supersession semantics.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.16 — Verify units and measurement semantics

Check units, dimensions, reference frame, precision, uncertainty interval, aggregation and conversion provenance.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.17 — Verify exceptions and counterexamples

Compare source exceptions, boundary cases, negative cases and counterexamples against integrated output and omission ledger.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.18 — Verify unknown and uncertainty preservation

Ensure unknown, not observed, not applicable, disputed, estimated, censored and unresolved remain distinct.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.19 — Verify evidence-role preservation

Check support, contradiction, qualification, context, background, derivation and merely-cited roles remain typed.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.20 — Verify source-independence structure

Consume AL-054/owner assessments; ensure shared ancestry and dependent sources are not represented as independent corroboration.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.21 — Verify contradiction coexistence

Check that incompatible claims remain concurrently represented with source, scope and conflict-group references until owner adjudication.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.22 — Verify conflict-state preservation

Ensure unresolved, partially resolved, context-dependent, temporally reconciled and owner-adjudicated states are not collapsed.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.23 — Verify non-explosive conflict containment

Check downstream integration receipts do not derive arbitrary unrelated claims from inconsistent premises; consume the actual logic-owner verdict.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.24 — Verify summary loss disclosure

Compare source properties with summary properties and require an explicit loss/omission report for every task-relevant dropped property.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.25 — Verify abstraction boundary

Check that concept generalization retains invariant candidates, counterexamples, context boundaries and held-out transfer evidence from AL-098.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.26 — Verify representation conversion fidelity

Consume AL-209 transformation/round-trip results and verify that required semantic properties match the task contract.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.27 — Verify ontology and graph alignment

Consume AL-243/272-41 identity, relation, ontology and admission receipts; do not perform a second graph merge.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.28 — Verify scientific memory binding

Consume AL-272-65 snapshots and dependency closure; verify concepts, definitions, theories and evidence are pinned to exact versions.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.29 — Verify revision and supersession history

Consume AL-330 lifecycle events; ensure old and new states remain historically reconstructable and no source is overwritten.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.30 — Verify completeness claim scope

Check declared reference universe, expected coverage, excluded regions and open-world limitations; do not equate no known gaps with complete knowledge.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.31 — Verify cross-owner receipt compatibility

Compare owner verdicts, schema versions, time cutoffs, scope and input digests; preserve incompatible receipts as conflict.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.32 — Classify fidelity discrepancy

Return SOURCE_OMISSION, PROVENANCE_GAP, SEMANTIC_LOSS, SCOPE_LOSS, TEMPORAL_LOSS, IDENTITY_COLLISION, RELATION_LOSS, CONFLICT_ERASURE, UNCERTAINTY_COLLAPSE, FALSE_COMPLETENESS, HISTORY_ERASURE, OWNER_RECEIPT_CONFLICT or UNKNOWN.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.33 — Build required-property coverage matrix

Map every task-required property to source presence, transformation steps, integrated output, loss disclosure, validator and owner receipt.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.34 — Route discrepancies to canonical owners

Route evidence synthesis to AL-054, concept/generalization to AL-098, conflict/anomaly to AL-237, graph/World Model to AL-243/272-41, binding to AL-272-65, representation to AL-209, retrieval to AL-339 and revision to AL-330.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.35 — Verify read-only non-mutation

Compare canonical hashes/versions before and after audit for sources, claims, concepts, graph, memory, conflict groups and revision history.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

### AL352.36 — Produce deterministic consolidation-fidelity receipt

Emit bounded verdict, source/output manifests, derivation paths, property coverage, disclosed loss, unresolved conflicts, owner routing and downstream restrictions.

**Выход:** read-only fidelity finding with exact source/output references, property-level evidence, limitations and canonical owner route.

## 11. Инварианты INV352-01–INV352-44

- **INV352-01:** AL-352 audits consolidation fidelity and does not perform canonical knowledge consolidation owned by AL-050.
- **INV352-02:** AL-352 does not perform evidence synthesis, statistical pooling or confidence calibration owned by AL-054.
- **INV352-03:** AL-352 does not form concepts or generalize categories owned by AL-098.
- **INV352-04:** AL-352 does not independently diagnose or adjudicate contradictions owned by AL-237 and AL-054.
- **INV352-05:** AL-352 does not create, merge or admit canonical World Model/knowledge-graph entities and relations owned by AL-243/AL-272-41.
- **INV352-06:** AL-352 does not create scientific memory bindings or snapshots owned by AL-272-65.
- **INV352-07:** AL-352 does not select or transform concept representations owned by AL-209.
- **INV352-08:** AL-352 does not retrieve or semantically disambiguate knowledge at query time owned by AL-339.
- **INV352-09:** AL-352 does not revise, approve, supersede or roll back knowledge owned by AL-330 and its authority owners.
- **INV352-10:** AL-352 creates no canonical knowledge, claim, entity, ontology, evidence, conflict, memory or provenance registry.
- **INV352-11:** Every integrated artifact is pinned to exact source and output versions.
- **INV352-12:** Every derived artifact has an owner-issued transformation receipt or an explicit provenance gap.
- **INV352-13:** Joint derivation dependencies remain distinct from alternative derivation paths.
- **INV352-14:** Source claims and normalized claims remain separately addressable.
- **INV352-15:** Normalization never silently changes polarity, modality, quantifiers or claim type.
- **INV352-16:** Entity identity merges require canonical owner-issued identity evidence.
- **INV352-17:** Relation direction, roles and relation type remain explicit through integration.
- **INV352-18:** Domain, task, population, place, scale and operating-condition scope are preserved.
- **INV352-19:** Valid time and transaction time remain distinct where the source contract distinguishes them.
- **INV352-20:** Units, dimensions, precision and uncertainty survive conversion or are explicitly reported as lost.
- **INV352-21:** Exceptions and counterexamples are not silently dropped during summarization or abstraction.
- **INV352-22:** Unknown, missing, unobserved, disputed, censored and not-applicable states remain distinct.
- **INV352-23:** Evidence roles are not collapsed into generic support.
- **INV352-24:** Dependent sources are not counted as independent corroboration.
- **INV352-25:** Contradictory claims remain concurrently represented until canonical owner adjudication.
- **INV352-26:** Unresolved conflict is not silently converted to a winner or to absence.
- **INV352-27:** Contradiction does not license unrelated inferences through explosion.
- **INV352-28:** Summary and compressed views disclose task-relevant information loss.
- **INV352-29:** Concept generalization preserves applicability boundaries and counterexamples.
- **INV352-30:** Representation conversion is judged only against its declared semantic-preservation contract.
- **INV352-31:** Knowledge-graph and ontology compatibility verdicts are consumed from canonical owners.
- **INV352-32:** Scientific memory bindings retain exact concept, definition, theory and evidence revisions.
- **INV352-33:** Revision history remains reconstructable; new state does not rewrite historical state.
- **INV352-34:** Completeness claims require a declared reference universe and coverage boundary.
- **INV352-35:** Missing or incompatible owner receipts remain visible and block unsupported claims.
- **INV352-36:** No aggregate fidelity score can override a required-property loss or provenance gap.
- **INV352-37:** An internally consistent integrated artifact may still be incomplete, stale or semantically lossy.
- **INV352-38:** A faithful transformation does not certify that the source claim is true.
- **INV352-39:** AL-352 does not infer a conflict resolution, source reliability score or truth probability.
- **INV352-40:** All discrepancy findings route to the canonical owner with exact evidence references.
- **INV352-41:** Identical pinned inputs, owner receipts and audit policy produce deterministic output.
- **INV352-42:** AL-352 does not mutate canonical records, memory, graph, evidence or revision state.
- **INV352-43:** Downstream consumers receive explicit scope, omissions, unresolved conflicts and restrictions.
- **INV352-44:** Audit verdict certifies only fidelity to the pinned source set and declared task contract.

## 12. Десять временных read-only projections

### 1. `ConsolidationCaseProjection`

case ID, task contract, owner, consumer, cutoff and declared completeness universe. Временная read-only projection; не canonical store.

### 2. `SourceOutputManifestProjection`

exact source/output IDs, versions, digests, valid time and transaction time. Временная read-only projection; не canonical store.

### 3. `TransformationDerivationProjection`

activities, agents/components, algorithms, configurations, joint dependencies and alternative derivation paths. Временная read-only projection; не canonical store.

### 4. `ClaimSemanticsProjection`

original/normalized claim, type, polarity, modality, quantifiers, units, entity and relation bindings. Временная read-only projection; не canonical store.

### 5. `ContextAndTemporalScopeProjection`

domain, task, population, place, scale, assumptions, exclusions, valid time and temporal qualifiers. Временная read-only projection; не canonical store.

### 6. `EvidenceAndUncertaintyProjection`

evidence roles, source dependence, confidence/uncertainty, unknowns, censoring and missingness. Временная read-only projection; не canonical store.

### 7. `ConflictPreservationProjection`

competing claims, conflict group, overlap scope, owner verdict and unresolved state. Временная read-only projection; не canonical store.

### 8. `InformationLossProjection`

required properties, dropped/changed properties, omissions, exceptions, counterexamples and loss disclosure. Временная read-only projection; не canonical store.

### 9. `CrossOwnerCompatibilityProjection`

AL-050/054/098/237/243/272-41/272-65/209/339/330 receipts, schema versions and verdict conflicts. Временная read-only projection; не canonical store.

### 10. `ConsolidationFidelityAudit`

bounded verdict, property coverage matrix, discrepancy routing, downstream restrictions and non-mutation proof. Временная read-only projection; не canonical store.

## 13. Audit lifecycle

`REQUESTED → OWNER_AND_SCOPE_RESOLUTION → SOURCE_OUTPUT_PINNING → TRANSFORMATION_CHAIN_RECONSTRUCTION → SOURCE_SET_CLOSURE → CLAIM_AND_RELATION_SEMANTIC_COMPARISON → CONTEXT_AND_TIME_CHECK → EVIDENCE_AND_UNCERTAINTY_CHECK → CONFLICT_PRESERVATION_CHECK → SUMMARY_AND_ABSTRACTION_LOSS_CHECK → MEMORY_AND_REVISION_COMPATIBILITY → FIDELITY_VERDICT → OWNER_ROUTING → NON_MUTATION_PROOF → RECEIPT_READY`.

## 14. Downstream handoff

- **AL-050:** receives source-set/provenance/lifecycle gaps for canonical consolidation owner review.
- **AL-054:** receives evidence-role, source-dependence and conflict-preservation discrepancies.
- **AL-098:** receives concept-boundary, invariant, exception and counterexample preservation discrepancies.
- **AL-237:** receives conflict/dependency integrity discrepancies.
- **AL-243 / AL-272-41:** receives entity/relation/ontology/graph identity discrepancies.
- **AL-272-65:** receives scientific memory binding, snapshot dependency and revision reconstruction discrepancies.
- **AL-209:** receives representation-conversion and semantic-preservation contract discrepancies.
- **AL-339:** receives retrieval/reconstruction compatibility discrepancies.
- **AL-330:** receives historical revision/supersession and post-change preservation discrepancies.
- **AL-107:** receives uncertainty-type preservation discrepancies.

Each owner retains authority to investigate, repair, adjudicate or reject the finding. AL-352 cannot force a correction or update.

## 15. Output contract

Read-only Knowledge Consolidation Fidelity Receipt:
- audit request and task contract;
- exact source/output manifests and digests;
- source/processed/excluded/unavailable/unresolved set accounting;
- transformation activities, responsible components and algorithm versions;
- joint dependency and alternative derivation graph;
- original and normalized claim links;
- claim type, polarity, modality, quantifier, relation, unit and identity comparisons;
- applicability/context and temporal comparisons;
- exceptions, counterexamples, unknowns and uncertainty states;
- evidence roles, source dependence and conflict-group references;
- task-required property coverage matrix;
- disclosed loss/omission/generalization report;
- completeness universe and coverage boundary;
- owner receipt compatibility and unresolved disagreements;
- fidelity verdict, limitations and downstream restrictions;
- canonical owner discrepancy routing;
- deterministic input snapshot digest and non-mutation proof.

No new canonical knowledge, claim, graph, memory, conflict or provenance record is created or modified.

## 16. Acceptance criteria

- Every output artifact resolves to exact source and transformation versions.
- Every derivation chain distinguishes joint dependencies from alternative paths.
- Original and normalized claims remain separately addressable.
- Required semantic properties are compared at claim/property level.
- Polarity, modality, quantifier, identity, relation and units remain intact or have explicit loss disclosure.
- Context, applicability and temporal semantics remain intact.
- Exceptions, counterexamples and unknowns are not silently dropped.
- Evidence roles and source dependence remain explicit.
- Contradictory claims coexist until canonical owner adjudication.
- Contradictions do not generate unrelated conclusions.
- Summaries disclose task-relevant loss and are not presented as full source replacements.
- Completeness claims have a declared reference universe.
- Memory snapshots and revisions preserve historical reconstructability.
- Cross-owner schema/version/scope disagreements remain visible.
- No aggregate score overrides a mandatory property failure.
- No source, claim, graph, memory or revision is mutated.
- Identical pinned inputs and owner receipts produce deterministic receipts.

## 17. EXP-264 — 84 scenarios

Полный набор T264-001–T264-084 находится в `docs/experiments/264_AL352_KNOWLEDGE_CONSOLIDATION_FIDELITY_VALIDATION_PLAN.md`.

## 18. Maturity and implementation boundary

**L1 — current:** Research 51, architecture specification, 36 algorithms, 44 invariants, 10 transient read-only projections and EXP-264 plan.

**L2 — before implementation:**
1. Owner review by AL-050, AL-054, AL-098, AL-237, AL-243/272-41, AL-272-65, AL-209, AL-339 and AL-330.
2. Inspect real SQL tables, PHP services, event/claim/graph/memory schemas and existing receipts.
3. Define task-specific required-property contract using existing canonical owner structures.
4. Identify canonical derivation/provenance representation and whether it preserves joint/alternative lineage.
5. Create fixtures for semantic loss, context loss, conflict erasure, uncertainty collapse, false completeness and history erasure.
6. Implement read-only adapters only after owners approve contracts.
7. No GitHub Actions/CI during intermediate steps.

**L3 — independent validation:** property-level preservation, source closure, provenance path reconstruction, contradiction coexistence, open-world completeness limits, historical replay and non-mutation.

**L4:** domain-specific fidelity thresholds only after independent validation. No universal completeness, truth or fidelity guarantee is implied.

## 19. Open questions

1. Which canonical owner schema exposes a task-specific required-property set?
2. Which provenance representation distinguishes joint dependencies from alternative derivation paths?
3. Which owner maintains the reference universe for completeness in open-world knowledge domains?
4. How are conflict groups referenced from memory snapshots without copying claims?
5. How is semantic loss measured where source statements are ambiguous or underspecified?
6. Which transformations can be round-tripped, and what equivalence scope is valid?
7. How do derived artifacts inherit source licensing, access controls and redaction restrictions?
8. Which exact APIs can provide immutable source/output digests without materializing full payloads?

## 20. Итоговый архитектурный контракт

AL-352 отвечает на вопрос:

**«После объединения знаний единый цифровой мозг всё ещё знает то же самое, что ему сообщили источники, и может ли он показать, что именно было сохранено, преобразовано, обобщено, опущено или осталось противоречивым?»**

Главный принцип: интеграция не должна незаметно превращаться в потерю смысла. Сжатое представление не заменяет исходное свидетельство; согласованность не доказывает полноту; отсутствие конфликта не доказывает истинность; текущая версия знаний не должна стирать историю её формирования.

Мозг должен уметь строить единую картину мира, не уничтожая различия, благодаря которым эта картина остаётся проверяемой.
